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

$stullerCatid= '5276';
$sitecatID	= '339';
$sitecat	= 'Anniversary &amp; Eternity Bands';

$nextPage = "";
$totalReq = "";
$totalRec = "";

$curl = curl_init();
curl_setopt_array($curl, array(
	CURLOPT_URL => 'https://api.stuller.com/v2/products?CategoryIds='.$stullerCatid.'&Include=All&Filter=Finished&PageSize=50',
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_ENCODING => '',
	CURLOPT_MAXREDIRS => 10,
	CURLOPT_TIMEOUT => 0,
	CURLOPT_FOLLOWLOCATION => true,
	CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	CURLOPT_CUSTOMREQUEST => 'GET',
	CURLOPT_HTTPHEADER => array(
		'Authorization: Basic R29kc3RvbmVkaWFtb25kczpBZ0BwZTIwMjE=',
		'Cookie: AWSALB=O3WMGbvTCBdKb2h+qp7DWdkygSVKtV+2I34WD8CXRu6NGnUKmd/blV5QPx9hC16GXc9V2VRgyl31Vv6Ri2OgL3qjwvyUxyY+Yl2P+IPvffSrcgzcha5q2Rpch0SU; AWSALBCORS=O3WMGbvTCBdKb2h+qp7DWdkygSVKtV+2I34WD8CXRu6NGnUKmd/blV5QPx9hC16GXc9V2VRgyl31Vv6Ri2OgL3qjwvyUxyY+Yl2P+IPvffSrcgzcha5q2Rpch0SU'
	),
));

$response = curl_exec($curl);
curl_close($curl);
$res = json_decode($response);
if(!empty($res)){
	$ezstatus = ''; $main_catid = ''; $catid = ''; $name = ''; $image = ''; $style_group = ''; $metal_weight = ''; $bail_info = ''; $stone_weight = ''; $supplied_stones = ''; $additional_stones = ''; $top_width = ''; $bottom_width = ''; $top_height = ''; $bottom_height = ''; $ring_size = ''; $availblesize = ''; $measurements = ''; $product_id_set = ''; $metal_weight_bk = ''; $stone_weight_bk = ''; $supplied_stones_shape = ''; $product_name_id = ''; $found_diamond = ''; $shortDescription = ''; $metal = ''; $product_id = ''; $productId = ''; $matalType = ''; $ringSize = ''; $price = ''; $polishOn = ''; $tumbleOn = ''; $priceRetail = ''; $ringprice = 0;
	foreach($res->Products as $row){
		$sqls	= "SELECT name FROM dev_us WHERE name LIKE '". $row->Id ."'";
		$result	= mysqli_query($db, $sqls);
		$counts	= mysqli_num_rows($result);
		if($counts == 0){
			$shortDescription = !empty($row->ShortDescription)?explode(" / ",$row->ShortDescription):'';
			if(!empty($shortDescription)){
				if (in_array("10K Rose", $shortDescription)){
					$metal = '10KR';
				}elseif (in_array("10K White", $shortDescription)){
					$metal = '10KW';
				}elseif (in_array("10K X1 White", $shortDescription)){
					$metal = '10KX1';
				}elseif (in_array("10K Yellow", $shortDescription)){
					$metal = '10KY';
				}elseif (in_array("10K Palladium White", $shortDescription)){
					$metal = '10PW';
				}elseif (in_array("14K Rose", $shortDescription)){
					$metal = '14KR';
				}elseif (in_array("14K White", $shortDescription)){
					$metal = '14KW';
				}elseif (in_array("14K X1 White", $shortDescription)){
					$metal = '14KX1';
				}elseif (in_array("14K Yellow", $shortDescription)){
					$metal = '14KY';
				}elseif (in_array("14K Palladium White", $shortDescription)){
					$metal = '14PW';
				}elseif (in_array("18K Rose", $shortDescription)){
					$metal = '18KR';
				}elseif (in_array("18K White", $shortDescription)){
					$metal = '18KW';
				}elseif (in_array("18K X1 White", $shortDescription)){
					$metal = '18KX1';
				}elseif (in_array("18K Yellow", $shortDescription)){
					$metal = '18KY';
				}elseif (in_array("18K Palladium White", $shortDescription)){
					$metal = '18PW';
				}elseif (in_array("Continuum Sterling Silver", $shortDescription)){
					$metal = 'CONTSTER';
				}elseif (in_array("Platinum", $shortDescription)){
					$metal = 'PLAT';
				}elseif (in_array("Sterling Silver", $shortDescription)){
					$metal = 'STER';
				}
			}
			$ezstatus = '0';
			$main_catid = '63';
			$catid = $sitecatID;
			$name = !empty($row->Id)?$row->Id:'';
			$image = '';
			$style_group = !empty($row->SKU)?$row->SKU:'';
			$metal_weight = !empty($row->GramWeight)?$row->GramWeight:'';
			$bail_info = '';
			$stone_weight = !empty($row->Weight)?$row->Weight:'';
			$supplied_stones = '';
			$additional_stones = '';
			$top_width = '';
			$bottom_width = '';
			$top_height = '';
			$bottom_height = '';
			$ring_size = !empty($row->RingSize)?$row->RingSize:6;
			$availblesize = '';
			$measurements = '';
			$product_id_set = !empty($row->Id)?$row->Id:'';
			$metal_weight_bk = !empty($row->GramWeight)?$row->GramWeight:'';
			$stone_weight_bk = !empty($row->Weight)?$row->Weight:'';
			$supplied_stones_shape = !empty($shortDescription[1])?$shortDescription[1]:'';
			$product_name_id = !empty($row->Id)?$row->Id:'';
			$found_diamond = 'N';
			$product_id = '0';
			$productId = !empty($row->Id)?$row->Id:'';
			$matalType = $metal;
			$ringSize = !empty($row->RingSize)?$row->RingSize:6;
			$price = !empty($row->Price->Value)?$row->Price->Value:'0.00';
			$polishOn = '1';
			$tumbleOn = '';
			$priceRetail = !empty($row->ShowcasePrice->Value)?$row->ShowcasePrice->Value:'0.00';

			$sqlins1 = 'INSERT INTO `dev_us` (`ezstatus`, `main_catid`, `catid`, `name`, `image`, `style_group`, `metal_weight`, `bail_info`, `stone_weight`, `supplied_stones`, `additional_stones`, `top_width`, `bottom_width`, `top_height`, `bottom_height`, `ring_size`, `availblesize`, `measurements`, `product_id_set`, `metal_weight_bk`, `stone_weight_bk`, `supplied_stones_shape`, `product_name_id`, `found_diamond`) VALUES ("'. $ezstatus.'", "'.$main_catid.'", "'.$catid.'", "'.$name.'", "'.$image.'", "'.$style_group.'", "'.$metal_weight.'", "'.$bail_info.'", "'.$stone_weight.'", "'.$supplied_stones.'", "'.$additional_stones.'", "'.$top_width.'", "'.$bottom_width.'", "'.$top_height.'", "'.$bottom_height.'", "'.$ring_size.'", "'.$availblesize.'", "'.$measurements.'", "'.$product_id_set.'", "'.$metal_weight_bk.'", "'.$stone_weight_bk.'", "'.$supplied_stones_shape.'", "'.$product_name_id.'", "'.$found_diamond.'")';
			$db->query($sqlins1);

			if(!empty($row->ConfigurationModel->RingSizeOptions)){
				foreach($row->ConfigurationModel->RingSizeOptions as $option){
					$ringprice = $priceRetail+$option->Price->Value;
					$sqlins2 = 'INSERT INTO dev_us_prices (`product_id`, `productId`, `matalType`, `ringSize`, `price`, `polishOn`, `tumbleOn`, `priceRetail`, `product_id_set`) VALUES ("'.$product_id.'", "'.$productId.'", "'.$matalType.'", "'. $option->Size .'", "'.$priceRetail.'", "'.$polishOn.'", "'.$tumbleOn.'", "'.$ringprice.'", "'.$product_id_set.'")';
					$db->query($sqlins2);
				}
			}else{
				$sqlins2 = 'INSERT INTO dev_us_prices (`product_id`, `productId`, `matalType`, `ringSize`, `price`, `polishOn`, `tumbleOn`, `priceRetail`, `product_id_set`) VALUES ("'.$product_id.'", "'.$productId.'", "'.$matalType.'", "'.$ringSize.'", "'.$price.'", "'.$polishOn.'", "'.$tumbleOn.'", "'.$priceRetail.'", "'.$product_id_set.'")';
				$db->query($sqlins2);
			}

			$x = 0;
			foreach($row->Images as $image){
				$sqlins3 = "INSERT INTO images (ItemNumber,ImagePath,ImagePathThumb,ImageFile,SortOrder) VALUES ('".$product_id_set ."','".$image->ZoomUrl ."','".$image->ThumbnailUrl ."','','".$x."')";
				$db->query($sqlins3);
				$x++;
			}
		}
	}

	$totalRec = $res->TotalNumberOfProducts;
	if($totalRec > 0){
		$totalReq = ceil($totalRec/50);
		$nextPage = $res->NextPage;
	}
}

for($i=1;$i<=$totalReq;$i++){
	$curl2 = curl_init();
	curl_setopt_array($curl2, array(
		CURLOPT_URL => 'https://api.stuller.com/v2/products',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS =>'{"CategoryIds":'.$stullerCatid.', "Include":"All", "Filter":"Finished","PageSize": 50, "NextPage":"'.$nextPage.'"}',
		CURLOPT_HTTPHEADER => array(
			'Authorization: Basic R29kc3RvbmVkaWFtb25kczpBZ0BwZTIwMjE=',
			'Content-Type: application/json',
			'Cookie: AWSALB=O3WMGbvTCBdKb2h+qp7DWdkygSVKtV+2I34WD8CXRu6NGnUKmd/blV5QPx9hC16GXc9V2VRgyl31Vv6Ri2OgL3qjwvyUxyY+Yl2P+IPvffSrcgzcha5q2Rpch0SU; AWSALBCORS=O3WMGbvTCBdKb2h+qp7DWdkygSVKtV+2I34WD8CXRu6NGnUKmd/blV5QPx9hC16GXc9V2VRgyl31Vv6Ri2OgL3qjwvyUxyY+Yl2P+IPvffSrcgzcha5q2Rpch0SU'
		),
	));
	$response2 = curl_exec($curl2);
	curl_close($curl2);
	$resp = json_decode($response2);

	if(!empty($resp)){
		$ezstatus = ''; $main_catid = ''; $catid = ''; $name = ''; $image = ''; $style_group = ''; $metal_weight = ''; $bail_info = ''; $stone_weight = ''; $supplied_stones = ''; $additional_stones = ''; $top_width = ''; $bottom_width = ''; $top_height = ''; $bottom_height = ''; $ring_size = ''; $availblesize = ''; $measurements = ''; $product_id_set = ''; $metal_weight_bk = ''; $stone_weight_bk = ''; $supplied_stones_shape = ''; $product_name_id = ''; $found_diamond = ''; $shortDescription = ''; $metal = ''; $product_id = ''; $productId = ''; $matalType = ''; $ringSize = ''; $price = ''; $polishOn = ''; $tumbleOn = ''; $priceRetail = ''; $ringprice = 0;
		foreach($resp->Products as $row){
			$sqls	= "SELECT name FROM dev_us WHERE name LIKE '". $row->Id ."'";
			$result	= mysqli_query($db, $sqls);
			$counts	= mysqli_num_rows($result);
			if($counts == 0){
				$shortDescription = !empty($row->ShortDescription)?explode(" / ",$row->ShortDescription):'';
				if(!empty($shortDescription)){
					if (in_array("10K Rose", $shortDescription)){
						$metal = '10KR';
					}elseif (in_array("10K White", $shortDescription)){
						$metal = '10KW';
					}elseif (in_array("10K X1 White", $shortDescription)){
						$metal = '10KX1';
					}elseif (in_array("10K Yellow", $shortDescription)){
						$metal = '10KY';
					}elseif (in_array("10K Palladium White", $shortDescription)){
						$metal = '10PW';
					}elseif (in_array("14K Rose", $shortDescription)){
						$metal = '14KR';
					}elseif (in_array("14K White", $shortDescription)){
						$metal = '14KW';
					}elseif (in_array("14K X1 White", $shortDescription)){
						$metal = '14KX1';
					}elseif (in_array("14K Yellow", $shortDescription)){
						$metal = '14KY';
					}elseif (in_array("14K Palladium White", $shortDescription)){
						$metal = '14PW';
					}elseif (in_array("18K Rose", $shortDescription)){
						$metal = '18KR';
					}elseif (in_array("18K White", $shortDescription)){
						$metal = '18KW';
					}elseif (in_array("18K X1 White", $shortDescription)){
						$metal = '18KX1';
					}elseif (in_array("18K Yellow", $shortDescription)){
						$metal = '18KY';
					}elseif (in_array("18K Palladium White", $shortDescription)){
						$metal = '18PW';
					}elseif (in_array("Continuum Sterling Silver", $shortDescription)){
						$metal = 'CONTSTER';
					}elseif (in_array("Platinum", $shortDescription)){
						$metal = 'PLAT';
					}elseif (in_array("Sterling Silver", $shortDescription)){
						$metal = 'STER';
					}
				}
				$ezstatus = '0';
				$main_catid = '63';
				$catid = $sitecatID;
				$name = !empty($row->Id)?$row->Id:'';
				$image = '';
				$style_group = !empty($row->SKU)?$row->SKU:'';
				$metal_weight = !empty($row->GramWeight)?$row->GramWeight:'';
				$bail_info = '';
				$stone_weight = !empty($row->Weight)?$row->Weight:'';
				$supplied_stones = '';
				$additional_stones = '';
				$top_width = '';
				$bottom_width = '';
				$top_height = '';
				$bottom_height = '';
				$ring_size = !empty($row->RingSize)?$row->RingSize:6;
				$availblesize = '';
				$measurements = '';
				$product_id_set = !empty($row->Id)?$row->Id:'';
				$metal_weight_bk = !empty($row->GramWeight)?$row->GramWeight:'';
				$stone_weight_bk = !empty($row->Weight)?$row->Weight:'';
				$supplied_stones_shape = !empty($shortDescription[1])?$shortDescription[1]:'';
				$product_name_id = !empty($row->Id)?$row->Id:'';
				$found_diamond = 'N';
				$product_id = '0';
				$productId = !empty($row->Id)?$row->Id:'';
				$matalType = $metal;
				$ringSize = !empty($row->RingSize)?$row->RingSize:6;
				$price = !empty($row->Price->Value)?$row->Price->Value:'0.00';
				$polishOn = '1';
				$tumbleOn = '';
				$priceRetail = !empty($row->ShowcasePrice->Value)?$row->ShowcasePrice->Value:'0.00';

				$sqlins1 = 'INSERT INTO `dev_us` (`ezstatus`, `main_catid`, `catid`, `name`, `image`, `style_group`, `metal_weight`, `bail_info`, `stone_weight`, `supplied_stones`, `additional_stones`, `top_width`, `bottom_width`, `top_height`, `bottom_height`, `ring_size`, `availblesize`, `measurements`, `product_id_set`, `metal_weight_bk`, `stone_weight_bk`, `supplied_stones_shape`, `product_name_id`, `found_diamond`) VALUES ("'. $ezstatus.'", "'.$main_catid.'", "'.$catid.'", "'.$name.'", "'.$image.'", "'.$style_group.'", "'.$metal_weight.'", "'.$bail_info.'", "'.$stone_weight.'", "'.$supplied_stones.'", "'.$additional_stones.'", "'.$top_width.'", "'.$bottom_width.'", "'.$top_height.'", "'.$bottom_height.'", "'.$ring_size.'", "'.$availblesize.'", "'.$measurements.'", "'.$product_id_set.'", "'.$metal_weight_bk.'", "'.$stone_weight_bk.'", "'.$supplied_stones_shape.'", "'.$product_name_id.'", "'.$found_diamond.'")';
				$db->query($sqlins1);

				if(!empty($row->ConfigurationModel->RingSizeOptions)){
					foreach($row->ConfigurationModel->RingSizeOptions as $option){
						$ringprice = $priceRetail+$option->Price->Value;
						$sqlins2 = 'INSERT INTO dev_us_prices (`product_id`, `productId`, `matalType`, `ringSize`, `price`, `polishOn`, `tumbleOn`, `priceRetail`, `product_id_set`) VALUES ("'.$product_id.'", "'.$productId.'", "'.$matalType.'", "'. $option->Size .'", "'.$priceRetail.'", "'.$polishOn.'", "'.$tumbleOn.'", "'.$ringprice.'", "'.$product_id_set.'")';
						$db->query($sqlins2);
					}
				}else{
					$sqlins2 = 'INSERT INTO dev_us_prices (`product_id`, `productId`, `matalType`, `ringSize`, `price`, `polishOn`, `tumbleOn`, `priceRetail`, `product_id_set`) VALUES ("'.$product_id.'", "'.$productId.'", "'.$matalType.'", "'.$ringSize.'", "'.$price.'", "'.$polishOn.'", "'.$tumbleOn.'", "'.$priceRetail.'", "'.$product_id_set.'")';
					$db->query($sqlins2);
				}

				$x = 0;
				foreach($row->Images as $image){
					$sqlins3 = "INSERT INTO images (ItemNumber,ImagePath,ImagePathThumb,ImageFile,SortOrder) VALUES ('".$product_id_set ."','".$image->ZoomUrl ."','".$image->ThumbnailUrl ."','','".$x."')";
					$db->query($sqlins3);
					$x++;
				}
			}
		}
	}

	$sqlins4 = "INSERT INTO stuller_NextPage (sitecat,stullercat_id,page_no,token) VALUES ('". $sitecat ."','". $stullerCatid ."','".$i."','". $resp->NextPage ."')";
	$db->query($sqlins4);

	$nextPage = $resp->NextPage;
}