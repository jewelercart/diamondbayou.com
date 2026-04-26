<?php 
$curl = curl_init();
$username = 'diamondbayou';
$password='Markthanks24@@';


$curl = curl_init();
curl_setopt_array($curl, array(
	CURLOPT_URL => 'https://api.stuller.com/v2/gem/diamonds',
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_ENCODING => '',
	CURLOPT_MAXREDIRS => 10,
	CURLOPT_TIMEOUT => 0,
	CURLOPT_FOLLOWLOCATION => true,
	CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	CURLOPT_CUSTOMREQUEST => 'GET',
	//CURLOPT_USERPWD, $username . ":" . $password,
	CURLOPT_HTTPHEADER => array(
	    'Accept: application/json',
		'Authorization: Basic '. base64_encode("diamondbayou:Markthanks24@@"),
		'Content-Type: application/json',
		//'Cookie: AWSALB=p1GGl9Crrd+kjlFU4n08o60i6EgzmyNERum9LvqG8046Gf86VXuFdZNWcZItBlMutrfJUzNV27WOl0ywGIx544hCmf8Af/mbogBo8LbLdgFTLvPzWDAOZ3a0zKZK; AWSALBCORS=p1GGl9Crrd+kjlFU4n08o60i6EgzmyNERum9LvqG8046Gf86VXuFdZNWcZItBlMutrfJUzNV27WOl0ywGIx544hCmf8Af/mbogBo8LbLdgFTLvPzWDAOZ3a0zKZK'
	),
));

$response = curl_exec($curl);
curl_close($curl);
$res = json_decode($response);
$res1=json_decode(json_encode($res), true);
echo "<pre>";
print_r($res1);

echo count($res1['Diamonds']);
?>
