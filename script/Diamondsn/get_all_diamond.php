<?php 
$host = 'localhost';  

$user = 'diabayou_diamonds';  

$pass = 'WIk2(;Puh-0~';  

$dbname = 'diabayou_diamonds';  

$conn = mysqli_connect($host, $user, $pass,$dbname);  

if(!$conn){  

  die('Could not connect: '.mysqli_connect_error());  

}
$curl = curl_init();
$username = 'diamondbayou';
$password='Markthanks24@@';


$curl = curl_init();
curl_setopt_array($curl, array(
	CURLOPT_URL => 'https://api.stuller.com/v2/gem/diamonds?page='.$_GET['page'],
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

//$deleterecords = "TRUNCATE TABLE dev_natural_diamonds"; //empty the table of its current records
//mysqli_query( $conn, $deleterecords );

echo "<pre>";

print_r($res1);

die("end here");

$percentage = 35;
foreach($res1['Diamonds'] as $key=>$value){
    $carat_price = $value['PricePerCarat']['Value'];
    $showcase_price = $value['ShowcasePrice']['Value'];
    
    $showcase_price = $showcase_price * ($percentage/100);
    
    
    // echo $sql = 'UPDATE `dev_natural_diamonds` SET `price_per_cts`='.$carat_price.',`total_price`='.$showcase_price.' WHERE `SerialNumber` = '.$value['SerialNumber'];
    //  echo "<br>";
    //dev_natural_diamonds
    //dev_lab_diamonds
    //dev_color_natural_diamonds
    //dev_color_lab_diamonds
        echo $sql = 'INSERT INTO `dev_color_natural_diamonds`(`supplier_name`, `availability`, `tdp_supplier_ref`, `stock_id`,`SerialNumber`, `shape`, `carat`, `color`, `fancy_color`, `fancy_intensity`, `fancy_overtone`, `clarity`, `cut`, `polish`, `symmetry`, `fluorescence`, `lab`, `certificate_no`, `certificate_link`, `width`, `length`, `depth`, `depth_per`, `table_per`, `crownangle`, `crownheight`, `pavilionheight`, `pavilionangle`, `price_per_cts`, `total_price`, `shade`, `milky`, `eye_clean`, `country`, `culet`, `girdle`, `girdle_condition`, `key_to_symbol`, `ratio`, `image`, `actual_image`, `video`, `heart_image`, `arrow_image`, `asset_image`, `treatment`, `returnable`, `diamond_type`) VALUES ("","","","","'.$value['SerialNumber'].'","'.$value['Shape'].'","'.$value['CaratWeight'].'","'.$value['Color'].'","","","","'.$value['Clarity'].'","'.$value['Cut'].'","'.$value['Polish'].'","'.$value['Symmetry'].'","'.$value['Fluorescence'].'","'.$value['Certification'].'","'.$value['CertificationNumber'].'","'.$value['CertificatePath'].'","'.$value['Width'].'","'.$value['Length'].'","'.$value['Depth'].'","'.$value['TotalDepth'].'","'.$value['Table'].'","'.$value['Crown'].'","","","'.$value['Pavillion'].'","'.round($carat_price,2).'","'.round($showcase_price,2).'","","","","","'.$value['Culet'].'","'.$value['Girdle'].'","","","","'.$value['Images'][0]['ThumbnailUrl'].'","'.$value['Images'][0]['FullUrl'].'","'.$value['Videos'][0]['Url'].'","","","","","", "dbns")';
        if(mysqli_query($conn, $sql)){ 

         echo "Record inserted successfully";  
        
        }else{  
        
        echo "Could not insert record: ". mysqli_error($conn);  
        
        } 

}

?>
