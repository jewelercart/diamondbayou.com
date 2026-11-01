<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Site-wide SEO clean-up applied to every finished HTML page (Semrush audit fixes).
 *
 * It only ever ADDS or REPLACES generic values and never touches page layout:
 *  - unique <title> when the page has none, the shared "Diamond Bayou", or a keyword-stuffed list
 *  - unique <meta name="description"> when missing or still the site-wide default
 *  - <link rel="canonical"> when missing
 *  - lang="en" on <html> when missing (no doctype is added: that could change layout)
 *  - one visually hidden <h1> when the page has none
 *  - alt text on <img> tags that have no alt attribute (script blocks are never edited)
 * Any problem returns the original output unchanged.
 */
class MY_Output extends CI_Output
{
    const SITE_NAME = 'Diamond Bayou';

    public function _display($output = '')
    {
        if ($output === '' || $output === NULL) {
            $output = $this->get_output();
        }
        try {
            $output = $this->seo_cleanup($output);
        } catch (Exception $e) {
            // keep the original output
        }
        parent::_display($output);
    }

    /**
     * Saved page copies are switched off for the whole site: a file you upload is live on the very next
     * page load, and no visitor can be shown a copy that was saved for another visitor.
     * (Controllers still call $this->output->cache(N); it is ignored here.)
     */
    public function cache($time)
    {
        $this->cache_expiration = 0;
        return $this;
    }

    public function _write_cache($output)
    {
        return;
    }

    public function _display_cache(&$CFG, &$URI)
    {
        return FALSE;
    }

    private function seo_cleanup($html)
    {
        if (!is_string($html) || strlen($html) < 300 || PHP_SAPI === 'cli') {
            return $html;
        }
        $first = ltrim(substr($html, 0, 20));
        if ($first === '' || $first[0] === '{' || $first[0] === '[') {
            return $html;
        }
        $ctype = strtolower((string) $this->get_header('Content-Type'));
        if ($ctype !== '' && strpos($ctype, 'text/html') === false) {
            return $html;
        }
        if (stripos($html, '<meta') === false && stripos($html, '<title') === false) {
            return $html;
        }
        $uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '/';
        $path = (string) parse_url($uri, PHP_URL_PATH);
        if (preg_match('#^/(admin|ajax)#i', $path)
            || (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')) {
            return $html;
        }

        $out = $html;
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 0;

        // ---- <title> -------------------------------------------------
        $title = '';
        if (preg_match('#<title[^>]*>(.*?)</title>#is', $out, $m, PREG_OFFSET_CAPTURE)) {
            $title = trim(html_entity_decode(strip_tags($m[1][0]), ENT_QUOTES, 'UTF-8'));
        }
        $base = $this->page_base_name($out, $path);
        $generic = ($title === '' || strcasecmp($title, self::SITE_NAME) === 0 || substr_count($title, '|') >= 3);
        if ($path === '/' || $path === '') {
            $newTitle = self::SITE_NAME . ' | Custom Engagement Rings, Diamonds & Fine Jewelry';
        } else {
            $newTitle = $base . ' | ' . self::SITE_NAME;
        }
        if ($generic) {
            if ($page > 1) {
                $newTitle .= ' - Page ' . $page;
            }
            $enc = htmlspecialchars($newTitle, ENT_QUOTES, 'UTF-8');
            if (isset($m[0][0])) {
                $out = substr_replace($out, '<title>' . $enc . '</title>', $m[0][1], strlen($m[0][0]));
            } else {
                $out = preg_replace('#(<meta[^>]*charset[^>]*>)#i', '$1' . "\n" . '<title>' . $this->esc_repl($enc) . '</title>', $out, 1);
            }
            $title = $newTitle;
        }
        $titleBase = ($title !== '') ? preg_replace('#\s*\|\s*' . preg_quote(self::SITE_NAME, '#') . '.*$#i', '', $title) : $base;

        // ---- meta description ------------------------------------------
        $default = 'Diamond Bayou: custom engagement rings, natural and lab-grown diamonds and fine jewelry. Atlanta based, sourced from the New York City Diamond District, with every purchase giving back.';
        $needDesc = true;
        if (preg_match('#<meta\s+name=["\']description["\']\s+content=["\']([^"\']*)["\']#i', $out, $dm)) {
            $cur = trim(html_entity_decode($dm[1], ENT_QUOTES, 'UTF-8'));
            $needDesc = ($cur === '' || $cur === $default);
        }
        if ($needDesc) {
            $desc = $titleBase . ' at Diamond Bayou: custom engagement rings, natural and lab-grown diamonds and fine jewelry. Atlanta based, sourced from the New York City Diamond District.';
            if ($page > 1) {
                $desc = 'Page ' . $page . ' of ' . $desc;
            }
            $tag = '<meta name="description" content="' . htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') . '">';
            if (isset($dm[0])) {
                $out = preg_replace('#<meta\s+name=["\']description["\']\s+content=["\'][^"\']*["\'][^>]*>#i', $this->esc_repl($tag), $out, 1);
            } else {
                $out = preg_replace('#(</title>)#i', '$1' . "\n" . $this->esc_repl($tag), $out, 1);
            }
        }

        // ---- canonical ---------------------------------------------------
        if (!preg_match('#<link[^>]+rel=["\']canonical["\']#i', $out)) {
            $keep = array();
            if ($page > 1) {
                $keep['page'] = $page;
            }
            if (isset($_GET['search_field']) && $_GET['search_field'] !== '') {
                $keep['search_field'] = (string) $_GET['search_field'];
            }
            $href = rtrim((string) config_item('base_url'), '/') . $path . ($keep ? '?' . http_build_query($keep) : '');
            $link = '<link rel="canonical" href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '">';
            $out = preg_replace('#(</title>)#i', '$1' . "\n" . $this->esc_repl($link), $out, 1);
        }

        // ---- lang ----------------------------------------------------------
        if (preg_match('#<html\b([^>]*)>#i', $out, $hm)) {
            if (stripos($hm[1], 'lang=') === false) {
                $out = preg_replace('#<html\b#i', '<html lang="en"', $out, 1);
            }
        } else {
            $out = '<html lang="en">' . "\n" . $out;
        }

        // ---- h1 ------------------------------------------------------------
        if (!preg_match('#<h1[\s>]#i', $out)) {
            // Where the visible page starts: just after <body>, else right before the first <header>/<div>.
            $pos = false;
            if (preg_match('#<body\b[^>]*>#i', $out, $bm, PREG_OFFSET_CAPTURE)) {
                $pos = $bm[0][1] + strlen($bm[0][0]);
            } elseif (preg_match('#<(header|div)\b#i', $out, $bm, PREG_OFFSET_CAPTURE)) {
                $pos = $bm[0][1];
            }
            if ($pos !== false) {
                $h1 = '<h1 style="position:absolute;width:1px;height:1px;margin:-1px;padding:0;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0">'
                    . htmlspecialchars($titleBase, ENT_QUOTES, 'UTF-8') . '</h1>';
                $out = substr($out, 0, $pos) . $h1 . substr($out, $pos);
            }
        }

        // ---- image alt text (outside <script>/<style>) ------------------
        $out = $this->add_missing_alts($out, $titleBase);

        return $out;
    }

    private function esc_repl($s)
    {
        return str_replace(array('\\', '$'), array('\\\\', '\\$'), $s);
    }

    /** Human readable name of the page: its first <h1>, else the URL. */
    private function page_base_name($html, $path)
    {
        if (preg_match('#^/engagement/choose_urdiamond(?:/|$)#i', $path)) {
            return 'Choose Your Diamond';
        }

        $name = '';
        if (preg_match('#<h1[^>]*>(.*?)</h1>#is', $html, $m)) {
            $inner = preg_replace('#<br\s*/?>#i', ' ', $m[1]);
            $inner = preg_replace('#<[^>]+>#', ' ', $inner);
            $name = trim(preg_replace('/\s+/', ' ', html_entity_decode($inner, ENT_QUOTES, 'UTF-8')));
        }
        if ($name === '' || strlen($name) < 3) {
            $skip = array('true', 'false', 'addtoring', 'tothreestone', 'index', 'undefined');
            $segs = array();
            foreach (explode('/', $path) as $seg) {
                if ($seg === '' || preg_match('/^\d+$/', $seg) || in_array(strtolower($seg), $skip, true)) {
                    continue;
                }
                $segs[] = $seg;
            }
            $segs = array_slice($segs, -2);
            $name = trim(preg_replace('/[\-_\.]+/', ' ', preg_replace('/\.(html|php)$/i', '', implode(' ', $segs))));
            $name = ucwords(strtolower($name));
            if ($name === '') {
                $name = 'Home';
            }
        }
        if (function_exists('mb_substr') && mb_strlen($name, 'UTF-8') > 55) {
            $name = rtrim(mb_substr($name, 0, 55, 'UTF-8')) . '...';
        }
        return $name;
    }

    private function add_missing_alts($html, $fallback)
    {
        if (stripos($html, '<img') === false) {
            return $html;
        }
        $out = '';
        $len = strlen($html);
        $i = 0;
        while ($i < $len) {
            // find next <script or <style block start
            $s1 = stripos($html, '<script', $i);
            $s2 = stripos($html, '<style', $i);
            $next = false;
            $closeTag = '';
            if ($s1 !== false && ($s2 === false || $s1 < $s2)) {
                $next = $s1;
                $closeTag = '</script>';
            } elseif ($s2 !== false) {
                $next = $s2;
                $closeTag = '</style>';
            }
            $chunkEnd = ($next === false) ? $len : $next;
            $out .= $this->alt_chunk(substr($html, $i, $chunkEnd - $i), $fallback);
            if ($next === false) {
                break;
            }
            $close = stripos($html, $closeTag, $next);
            if ($close === false) {
                $out .= substr($html, $next);
                break;
            }
            $close += strlen($closeTag);
            $out .= substr($html, $next, $close - $next);
            $i = $close;
        }
        return $out;
    }

    private function alt_chunk($chunk, $fallback)
    {
        if (stripos($chunk, '<img') === false) {
            return $chunk;
        }
        $res = preg_replace_callback('#<img\b(?:[^>"\']|"[^"]*"|\'[^\']*\')*>#i', function ($m) use ($fallback) {
            $tag = $m[0];
            if (preg_match('#\salt\s*=#i', $tag)) {
                return $tag;
            }
            $alt = '';
            if (preg_match('#\stitle=(["\'])(.*?)\1#is', $tag, $t)) {
                $alt = trim($t[2]);
            } elseif (preg_match('#\ssrc=(["\'])(.*?)\1#is', $tag, $s)) {
                $file = basename((string) parse_url($s[2], PHP_URL_PATH));
                $file = preg_replace('/\.(jpe?g|png|gif|webp|svg|jfif)$/i', '', $file);
                $file = trim(preg_replace('/[\-_\.\s]+/', ' ', $file));
                if (strlen($file) >= 4 && !preg_match('/^\d+$/', $file) && !preg_match('/^[0-9a-f]{8,}$/i', $file)) {
                    $alt = ucfirst($file);
                }
            }
            if ($alt === '') {
                $alt = $fallback;
            }
            $attr = ' alt="' . htmlspecialchars($alt, ENT_QUOTES, 'UTF-8') . '"';
            $done = preg_replace('#(\s*/?>)$#', $this->esc_repl($attr) . '$1', $tag, 1);
            return $done === null ? $tag : $done;
        }, $chunk);
        return $res === null ? $chunk : $res;
    }
}
