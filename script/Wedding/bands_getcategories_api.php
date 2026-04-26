<?php
ini_set('max_execution_time', '2700');
error_reporting(1);

define('DB_HOST', 'localhost'); 
define('DB_USERNAME', 'goddev_diamonds'); 
define('DB_PASSWORD', 'Vb9pxPFJx=^Q'); 
define('DB_NAME', 'goddev_diamonds');
$db = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($db->connect_errno) {
	printf("Connect failed: %s\n", $db->connect_error);
	exit();
}

$sqls	= "SELECT id,style_group,supplied_stones_shape FROM dev_us WHERE `id` > 39352 ORDER BY id ASC";
$result = mysqli_query($db, $sqls);
$stullerSKU = ''; $description = ''; $shortDescription = ''; $groupDescription = ''; $merchandisingCategory1 = ''; $merchandisingCategory2 = ''; $merchandisingCategory3 = ''; $merchandisingCategory4 = ''; $merchandisingCategory5 = ''; $specifications = array(); $ring_size = ''; $stone_count = ''; $style = ''; $supplied_stones_shape = ''; $top_width = ''; $bottom_width = ''; $top_height = '';
while($band = mysqli_fetch_array($result, MYSQLI_ASSOC)){
	$stullerSKU = $band['style_group'];
	if($stullerSKU != ''){
		$curl = curl_init();
		curl_setopt_array($curl, array(
			CURLOPT_URL => 'https://api.stuller.com/v2/products?Include=All&SKU='.$stullerSKU.'',
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'GET',
			CURLOPT_HTTPHEADER => array(
				'Authorization: Basic R29kc3RvbmVkaWFtb25kczpBZ0BwZTIwMjE=',
				'Cookie: AWSALB=lC/1ktCLwQyXpFJ2FTp9afyvRCN75gIDxp1mt7BM4RskB76VwcsRWqPWzddtTRcsq0DIW+fqf48oN70MP7uCz4rD9kXhJPuvNjyJVkSezOL2HmRKKgyGes8wsOGP; AWSALBCORS=lC/1ktCLwQyXpFJ2FTp9afyvRCN75gIDxp1mt7BM4RskB76VwcsRWqPWzddtTRcsq0DIW+fqf48oN70MP7uCz4rD9kXhJPuvNjyJVkSezOL2HmRKKgyGes8wsOGP'
			),
		));

		$response = curl_exec($curl);
		curl_close($curl);
		$res = json_decode($response);
		if(!empty($res)){
			$description = ''; $shortDescription = ''; $groupDescription = ''; $merchandisingCategory1 = ''; $merchandisingCategory2 = ''; $merchandisingCategory3 = ''; $merchandisingCategory4 = ''; $merchandisingCategory5 = ''; $specifications = array(); $ring_size = ''; $stone_count = ''; $style = ''; $supplied_stones_shape = ''; $top_width = ''; $bottom_width = ''; $top_height = '';
			foreach($res->Products as $row){
				$description = !empty($row->Description)?$row->Description:'';
				$shortDescription = !empty($row->ShortDescription)?$row->ShortDescription:'';
				$groupDescription = !empty($row->GroupDescription)?$row->GroupDescription:'';
				$merchandisingCategory1 = !empty($row->MerchandisingCategory1)?$row->MerchandisingCategory1:'';
				$merchandisingCategory2 = !empty($row->MerchandisingCategory2)?$row->MerchandisingCategory2:'';
				$merchandisingCategory3 = !empty($row->MerchandisingCategory3)?$row->MerchandisingCategory3:'';
				$merchandisingCategory4 = !empty($row->MerchandisingCategory4)?$row->MerchandisingCategory4:'';
				$merchandisingCategory5 = !empty($row->MerchandisingCategory5)?$row->MerchandisingCategory5:'';
				$specifications = !empty($row->Specifications)?$row->Specifications:array();
				if(!empty($specifications)){
					$ring_size = ''; $stone_count = ''; $style = ''; $supplied_stones_shape = ''; $top_width = ''; $bottom_width = ''; $top_height = '';
					foreach($specifications as $row1){
						if($row1->Name == 'Approx. Finger Size'){
							$ring_size = $row1->Value;
						}
						if($row1->Name == 'Primary Stone Count'){
							$stone_count = str_replace("-stone","",$row1->Value);
						}
						if($row1->Name == 'Style'){
							$style = $row1->Value;
						}
						if($row1->Name == 'Primary Stone Shape'){
							$supplied_stones_shape = $row1->Value;
						}
						if($row1->Name == 'Approx. Shank Base Thickness'){
							$bottom_width =str_replace(" mm","",$row1->Value);
						}
						if($row1->Name == 'Approx. Shank Base Width'){
							$top_width = str_replace(" mm","",$row1->Value);
						}
						if($row1->Name == 'Approx. Top Dimensions'){
							$top_height = str_replace(" mm","",$row1->Value);
						}
					}
				}
			}
			$supplied_stones_shape = !empty($supplied_stones_shape)?$supplied_stones_shape:$band['supplied_stones_shape'];
			$sqlins1 = 'UPDATE dev_us SET merchandisingCategory1 = "'.$merchandisingCategory1.'", merchandisingCategory2 = "'.$merchandisingCategory2.'", merchandisingCategory3 = "'.$merchandisingCategory3.'", merchandisingCategory4 = "'.$merchandisingCategory4.'", merchandisingCategory5 = "'.$merchandisingCategory5.'", description = "'.$description.'", shortDescription = "'.$shortDescription.'", groupDescription = "'.$groupDescription.'", stone_count = "'.$stone_count.'", style = "'.$style.'", supplied_stones_shape = "'.$supplied_stones_shape.'", top_width = "'.$top_width.'", bottom_width = "'.$bottom_width.'", top_height = "'.$top_height.'" WHERE id = "'.$band['id'].'" AND style_group = "'.$band['style_group'].'"';
			$db->query($sqlins1);
		}
	}
}