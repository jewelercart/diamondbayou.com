<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Plaid Identity Verification (ID + selfie check) for high-value card orders.
 *
 * Switched OFF until application/config/plaid_keys.php exists on the server (see plaid_keys.php.example),
 * so nothing here runs, and nothing can break checkout, before Plaid has approved the account.
 *
 *   enabled()                  - true only when the keys file is present, valid and enabled
 *   create_session()           - makes a verification session and returns the link to email the buyer
 *   get_session()              - reads a session (status + the legal name on the ID)
 *   verify_webhook()           - proves a webhook really came from Plaid (signed JWT, ES256)
 *   names_match()              - checks the name on the ID against the name on the card / order
 */
class Plaid_idv
{
    private $cfg = null;

    public function __construct()
    {
        $file = APPPATH . 'config/plaid_keys.php';
        if (is_file($file)) {
            $cfg = include $file;
            if (is_array($cfg)) {
                $this->cfg = $cfg;
            }
        }
    }

    public function enabled()
    {
        return is_array($this->cfg) && !empty($this->cfg['enabled'])
            && !empty($this->cfg['client_id']) && !empty($this->cfg['secret']) && !empty($this->cfg['template_id'])
            && in_array(isset($this->cfg['env']) ? $this->cfg['env'] : '', array('sandbox', 'production'), true);
    }

    public function env()
    {
        return $this->enabled() ? $this->cfg['env'] : '';
    }

    private function base()
    {
        if (!empty($this->cfg['base_url'])) {
            return rtrim($this->cfg['base_url'], '/'); // only for local testing against a fake Plaid
        }
        return $this->cfg['env'] === 'production' ? 'https://production.plaid.com' : 'https://sandbox.plaid.com';
    }

    /** POST JSON to Plaid. Returns the decoded array, or throws on any error. */
    private function call($path, array $payload)
    {
        $payload = array_merge(array('client_id' => $this->cfg['client_id'], 'secret' => $this->cfg['secret']), $payload);
        $ch = curl_init($this->base() . $path);
        curl_setopt_array($ch, array(
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
        ));
        $body = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);
        if ($body === false) {
            throw new Exception('Plaid request failed: ' . $err);
        }
        $json = json_decode($body, true);
        if ($code < 200 || $code >= 300 || !is_array($json)) {
            $msg = is_array($json) && isset($json['error_message']) ? $json['error_message'] : substr((string) $body, 0, 200);
            throw new Exception('Plaid error (' . $code . '): ' . $msg);
        }
        return $json;
    }

    /**
     * Start an ID check. Returns array('id' => session id, 'url' => link for the buyer, 'status' => ...).
     * $user: first, last, email, phone (optional, any format), address (optional array: street, city, region, postal_code)
     */
    public function create_session($clientUserId, array $user)
    {
        $plaidUser = array();
        if (!empty($user['email'])) { $plaidUser['email_address'] = $user['email']; }
        if (!empty($user['first']) || !empty($user['last'])) {
            $plaidUser['name'] = array('given_name' => (string) $user['first'], 'family_name' => (string) $user['last']);
        }
        $digits = preg_replace('/\D+/', '', isset($user['phone']) ? $user['phone'] : '');
        if (strlen($digits) === 10) {
            $plaidUser['phone_number'] = '+1' . $digits;
        } elseif (strlen($digits) === 11 && $digits[0] === '1') {
            $plaidUser['phone_number'] = '+' . $digits;
        }
        $res = $this->call('/identity_verification/create', array(
            'is_shareable' => true,
            'template_id' => $this->cfg['template_id'],
            'gave_consent' => false, // Plaid shows its own consent screen (needed for the selfie / ID scan)
            'client_user_id' => (string) $clientUserId,
            'is_idempotent' => true, // an existing session for this buyer is returned instead of an error
            'user' => $plaidUser,
        ));
        if (empty($res['id']) || empty($res['shareable_url'])) {
            throw new Exception('Plaid did not return a verification link.');
        }
        return array('id' => $res['id'], 'url' => $res['shareable_url'], 'status' => isset($res['status']) ? $res['status'] : 'active');
    }

    /**
     * The link to email a buyer, whatever state their check is in:
     *   no session yet            -> create one
     *   session still waiting     -> the SAME link again (resend)
     *   failed / expired / cancelled -> Plaid "retry": a fresh session for the same buyer
     *   already passed / in manual review -> no link (url is null)
     * Returns array('id', 'url' (or null), 'status').
     */
    public function link_for_buyer($clientUserId, array $user, $existingSessionId = '')
    {
        if ($existingSessionId === '' || $existingSessionId === null) {
            return $this->create_session($clientUserId, $user);
        }
        $s = $this->get_session($existingSessionId);
        $status = $s['status'];
        $url = isset($s['raw']['shareable_url']) ? $s['raw']['shareable_url'] : '';
        if ($status === 'active') {
            if ($url !== '') {
                return array('id' => $existingSessionId, 'url' => $url, 'status' => $status);
            }
            return $this->create_session($clientUserId, $user); // idempotent: returns the existing session with its link
        }
        if (in_array($status, array('failed', 'expired', 'canceled'), true)) {
            $res = $this->call('/identity_verification/retry', array(
                'template_id' => $this->cfg['template_id'],
                'client_user_id' => (string) $clientUserId,
                'strategy' => 'reset',
            ));
            if (empty($res['id'])) {
                throw new Exception('Plaid did not return a new session for the retry.');
            }
            $newUrl = isset($res['shareable_url']) ? $res['shareable_url'] : '';
            if ($newUrl === '') {
                $again = $this->get_session($res['id']);
                $newUrl = isset($again['raw']['shareable_url']) ? $again['raw']['shareable_url'] : '';
            }
            if ($newUrl === '') {
                throw new Exception('Plaid retry returned no link.');
            }
            return array('id' => $res['id'], 'url' => $newUrl, 'status' => isset($res['status']) ? $res['status'] : 'active');
        }
        return array('id' => $existingSessionId, 'url' => null, 'status' => $status); // success / pending_review: nothing to send
    }

    /** Read a session. Returns array('status' => ..., 'first' => ..., 'last' => ..., 'raw' => full response). */
    public function get_session($sessionId)
    {
        $res = $this->call('/identity_verification/get', array('identity_verification_id' => $sessionId));
        return array(
            'status' => isset($res['status']) ? $res['status'] : '',
            'first' => isset($res['user']['name']['given_name']) ? (string) $res['user']['name']['given_name'] : '',
            'last' => isset($res['user']['name']['family_name']) ? (string) $res['user']['name']['family_name'] : '',
            'raw' => $res,
        );
    }

    /**
     * Prove a webhook came from Plaid: signed JWT in the Plaid-Verification header (ES256), issued within the
     * last 5 minutes, carrying the SHA-256 of the exact request body.
     * $keyFetcher (optional) lets tests supply a JWK instead of calling Plaid.
     */
    public function verify_webhook($rawBody, $jwt, $keyFetcher = null)
    {
        $parts = explode('.', (string) $jwt);
        if (count($parts) !== 3) {
            return false;
        }
        $header = json_decode(self::b64url_decode($parts[0]), true);
        $claims = json_decode(self::b64url_decode($parts[1]), true);
        if (!is_array($header) || !is_array($claims) || ($header['alg'] ?? '') !== 'ES256' || empty($header['kid'])) {
            return false;
        }
        try {
            $jwk = $keyFetcher ? call_user_func($keyFetcher, $header['kid']) : $this->fetch_key($header['kid']);
        } catch (Exception $e) {
            return false;
        }
        $pem = self::jwk_to_pem($jwk);
        if ($pem === null) {
            return false;
        }
        $raw = self::b64url_decode($parts[2]);
        if (strlen($raw) !== 64) {
            return false;
        }
        $ok = openssl_verify($parts[0] . '.' . $parts[1], self::ecdsa_raw_to_der($raw), $pem, OPENSSL_ALGO_SHA256);
        if ($ok !== 1) {
            return false;
        }
        if (empty($claims['iat']) || abs(time() - (int) $claims['iat']) > 300) {
            return false;
        }
        return !empty($claims['request_body_sha256']) && hash_equals((string) $claims['request_body_sha256'], hash('sha256', (string) $rawBody));
    }

    private function fetch_key($kid)
    {
        $res = $this->call('/webhook_verification_key/get', array('key_id' => $kid));
        if (empty($res['key'])) {
            throw new Exception('No verification key returned.');
        }
        return $res['key'];
    }

    /**
     * Does the name on the ID match the name the buyer paid under?
     * Case, accents, punctuation, middle names and suffixes (Jr, III...) are ignored. First and last name must agree.
     * A nickname (Bill / William) does NOT match - that goes to a person to review.
     */
    public function names_match($idFirst, $idLast, array $expectedFullNames)
    {
        $id = self::name_parts($idFirst . ' ' . $idLast);
        if (!$id['first'] || !$id['last']) {
            return false;
        }
        foreach ($expectedFullNames as $full) {
            $p = self::name_parts($full);
            if ($p['first'] && $p['last'] && $p['first'] === $id['first'] && $p['last'] === $id['last']) {
                return true;
            }
        }
        return false;
    }

    public static function name_parts($full)
    {
        $s = trim((string) $full);
        // Accents: an explicit table, because iconv/intl behave differently from server to server.
        $s = strtr($s, array(
            'á'=>'a','à'=>'a','â'=>'a','ä'=>'a','ã'=>'a','å'=>'a','ā'=>'a','Á'=>'A','À'=>'A','Â'=>'A','Ä'=>'A','Ã'=>'A','Å'=>'A',
            'é'=>'e','è'=>'e','ê'=>'e','ë'=>'e','ē'=>'e','É'=>'E','È'=>'E','Ê'=>'E','Ë'=>'E',
            'í'=>'i','ì'=>'i','î'=>'i','ï'=>'i','Í'=>'I','Ì'=>'I','Î'=>'I','Ï'=>'I',
            'ó'=>'o','ò'=>'o','ô'=>'o','ö'=>'o','õ'=>'o','ø'=>'o','Ó'=>'O','Ò'=>'O','Ô'=>'O','Ö'=>'O','Õ'=>'O','Ø'=>'O',
            'ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u','Ú'=>'U','Ù'=>'U','Û'=>'U','Ü'=>'U',
            'ñ'=>'n','Ñ'=>'N','ç'=>'c','Ç'=>'C','ß'=>'ss','ý'=>'y','ÿ'=>'y','š'=>'s','Š'=>'S','ž'=>'z','Ž'=>'Z','č'=>'c','Č'=>'C',
        ));
        $s = strtolower($s);
        $s = preg_replace("/[^a-z\\s'-]/", ' ', $s);
        $s = str_replace(array("'", '-'), '', $s);
        $words = array_values(array_filter(preg_split('/\s+/', $s), function ($w) {
            return $w !== '' && !in_array($w, array('jr', 'sr', 'ii', 'iii', 'iv', 'mr', 'mrs', 'ms', 'dr'), true);
        }));
        if (!$words) {
            return array('first' => '', 'last' => '');
        }
        return array('first' => $words[0], 'last' => $words[count($words) - 1]);
    }

    // ---- small crypto helpers -------------------------------------------------------------------

    public static function b64url_decode($s)
    {
        $s = strtr((string) $s, '-_', '+/');
        $pad = strlen($s) % 4;
        if ($pad) {
            $s .= str_repeat('=', 4 - $pad);
        }
        return (string) base64_decode($s);
    }

    /** EC P-256 public key from a JWK to PEM. Null when it is not a usable P-256 key. */
    public static function jwk_to_pem($jwk)
    {
        if (!is_array($jwk) || ($jwk['kty'] ?? '') !== 'EC' || ($jwk['crv'] ?? '') !== 'P-256' || empty($jwk['x']) || empty($jwk['y'])) {
            return null;
        }
        $x = self::b64url_decode($jwk['x']);
        $y = self::b64url_decode($jwk['y']);
        if (strlen($x) !== 32 || strlen($y) !== 32) {
            return null;
        }
        $der = hex2bin('3059301306072a8648ce3d020106082a8648ce3d030107034200') . "\x04" . $x . $y;
        return "-----BEGIN PUBLIC KEY-----\n" . chunk_split(base64_encode($der), 64, "\n") . "-----END PUBLIC KEY-----\n";
    }

    /** JWT signatures are raw R||S; OpenSSL wants DER. */
    public static function ecdsa_raw_to_der($raw)
    {
        $enc = function ($int) {
            $int = ltrim($int, "\x00");
            if ($int === '' || (ord($int[0]) & 0x80)) {
                $int = "\x00" . $int;
            }
            return "\x02" . chr(strlen($int)) . $int;
        };
        $body = $enc(substr($raw, 0, 32)) . $enc(substr($raw, 32, 32));
        return "\x30" . chr(strlen($body)) . $body;
    }
}
