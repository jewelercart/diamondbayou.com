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

$stullerCatid = '25568';
$sitecat	= 'Bridal Shanks &amp; Settings';
$nextPage	= "";
$totalReq	= "";
$totalRec	= "";

$curl = curl_init();
curl_setopt_array($curl, array(
	CURLOPT_URL => 'https://api.stuller.com/v2/products?CategoryIds='.$stullerCatid.'&Include=All&Filter=Finished,OnPriceList&PageSize=50',
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_ENCODING => '',
	CURLOPT_MAXREDIRS => 10,
	CURLOPT_TIMEOUT => 0,
	CURLOPT_FOLLOWLOCATION => true,
	CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	CURLOPT_CUSTOMREQUEST => 'GET',
	CURLOPT_HTTPHEADER => array(
		'Authorization: Basic R29kc3RvbmVkaWFtb25kczpBZ0BwZTIwMjE=',
		'Cookie: AWSALB=IT8BVXn1R3nYt3x9px3VybB81bSe9UaLQBTkKGVgCmh0wcX9x/fhgR75lWwLBq7DNe0ZZfZdoRY2JFjgzj9xnq+9nblY2gi0VeURLRcbPJoytOoYlkG4Xw51g/+y; AWSALBCORS=IT8BVXn1R3nYt3x9px3VybB81bSe9UaLQBTkKGVgCmh0wcX9x/fhgR75lWwLBq7DNe0ZZfZdoRY2JFjgzj9xnq+9nblY2gi0VeURLRcbPJoytOoYlkG4Xw51g/+y'
	),
));
$response = curl_exec($curl);
curl_close($curl);
$res = json_decode($response);
if(!empty($res)){
	$id = ''; $category = ''; $sub_category = ''; $name = ''; $image = ''; $image_path = ''; $video_link = ''; $price = ''; $price_temp = ''; $retail_price = ''; $ring_size = ''; $description = ''; $descriptionNdetails = ''; $diamond_weight = ''; $diamond_weight_temp = ''; $stone_shape = ''; $side_stone_weight = ''; $side_carats_temp = ''; $diamond_quality = ''; $UK_hallmarked = ''; $conflict_free_diamonds = ''; $metal = ''; $setting = ''; $UK_handcrafted = ''; $free_insurance_valuation = ''; $item_number = ''; $stone = ''; $stone_number = ''; $cut = ''; $color = ''; $clarity = ''; $metal_weight = ''; $setting_style = ''; $status = ''; $created_date = ''; $costar_id = ''; $overnight_id = ''; $dev_us_id = ''; $stuller_id = ''; $MerchandisingCategory1 = ''; $MerchandisingCategory2 = ''; $MerchandisingCategory3 = ''; $MerchandisingCategory4 = ''; $MerchandisingCategory5 = ''; $MerchandisingCategory6 = ''; $MerchandisingCategory7 = ''; $MerchandisingCategory8 = ''; $groupImages = array(); $groupimages1 = array(); $FullySetImages = array(); $fullimages1 = array(); $images = array(); $images1 = array(); $finalimages1 = array(); $videos = array(); $fullvideos = array(); $quryArr = array();
	foreach($res->Products as $row){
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
		$groupImages = !empty($row->GroupImages)?$row->GroupImages:array();
		if(!empty($groupImages)){
			$groupimages1 = array();
			foreach($groupImages as $row1){
				$groupimages1[] = $row1->ZoomUrl;
			}
		}
		$fullySetImages = !empty($row->FullySetImages)?$row->FullySetImages:array();
		if(!empty($fullySetImages)){
			$fullimages1 = array();
			foreach($fullySetImages as $row2){
				$fullimages1[] = $row2->ZoomUrl;
			}
		}
		$images = !empty($row->Images)?$row->Images:array();
		if(!empty($images)){
			$images1 = array();
			foreach($images as $row3){
				$images1[] = $row3->ZoomUrl;
			}
		}
		$finalimages1 = array_merge($groupimages1,$fullimages1,$images1);
		$videos = !empty($row->Videos)?$row->Videos:array();
		if(!empty($videos)){
			$fullvideos = array();
			foreach($videos as $row4){
				$fullvideos[] = $row4->DownloadUrl;
			}
		}
		$stone_shape = '';
		if(!empty($row->CenterStoneShape) && $row->CenterStoneShape != "N/A"){
			$stone_shape = !empty($row->CenterStoneShape)?$row->CenterStoneShape:'';
		}else{
			$shortDescription = !empty($row->ShortDescription)?explode(" / ",$row->ShortDescription):'';
			if(!empty($shortDescription)){
				if (in_array("Asscher", $shortDescription)){
					$stone_shape = 'Asscher';
				}elseif (in_array("Cushion", $shortDescription)){
					$stone_shape = 'Cushion';
				}elseif (in_array("Emerald", $shortDescription)){
					$stone_shape = 'Emerald';
				}elseif (in_array("Heart", $shortDescription)){
					$stone_shape = 'Heart';
				}elseif (in_array("Marquise", $shortDescription)){
					$stone_shape = 'Marquise';
				}elseif (in_array("Oval", $shortDescription)){
					$stone_shape = 'Oval';
				}elseif (in_array("Pear", $shortDescription)){
					$stone_shape = 'Pear';
				}elseif (in_array("Round", $shortDescription)){
					$stone_shape = 'Round';
				}elseif (in_array("Square", $shortDescription)){
					$stone_shape = 'Square';
				}elseif (in_array("Straight Baguette", $shortDescription)){
					$stone_shape = 'Straight Baguette';
				}elseif (in_array("Tapered Baguette", $shortDescription)){
					$stone_shape = 'Tapered Baguette';
				}elseif (in_array("Triangle", $shortDescription)){
					$stone_shape = 'Triangle';
				}
			}
		}
		$setting_style = '';
		if(!empty($row->GroupDescription)){
			$GroupDescription = !empty($row->GroupDescription)?explode(" ",$row->GroupDescription):'';
			if(strpos($GroupDescription[0], 'Accented') !== false){
				$setting_style = 'Accented';
			}elseif(strpos($GroupDescription[0], 'Bypass') !== false){
				$setting_style = 'Bypass';
			}elseif(strpos($GroupDescription[0], 'Classic') !== false){
				$setting_style = 'Classic';
			}elseif(strpos($GroupDescription[0], 'Emerald') !== false){
				$setting_style = 'Emerald';
			}elseif(strpos($GroupDescription[0], 'Halo-Style') !== false){
				$setting_style = 'Halo-Style';
			}elseif(strpos($GroupDescription[0], 'Heart') !== false){
				$setting_style = 'Heart';
			}elseif(strpos($GroupDescription[0], 'Infinity') !== false){
				$setting_style = 'Infinity';
			}elseif(strpos($GroupDescription[0], 'Marquise') !== false){
				$setting_style = 'Marquise';
			}elseif(strpos($GroupDescription[0], 'Oval') !== false){
				$setting_style = 'Oval';
			}elseif(strpos($GroupDescription[0], 'Pave') !== false){
				$setting_style = 'Pave';
			}elseif(strpos($GroupDescription[0], 'Pear') !== false){
				$setting_style = 'Pear';
			}elseif(strpos($GroupDescription[0], 'Sculptural') !== false){
				$setting_style = 'Sculptural';
			}elseif(strpos($GroupDescription[0], 'Solitaire') !== false){
				$setting_style = 'Solitaire';
			}elseif(strpos($GroupDescription[0], 'Split Shank') !== false){
				$setting_style = 'Split Shank';
			}elseif(strpos($GroupDescription[0], 'Stackable') !== false){
				$setting_style = 'Stackable';
			}elseif(strpos($GroupDescription[0], 'Three-Stone') !== false){
				$setting_style = 'Three-Stone';
			}elseif(strpos($GroupDescription[0], 'Vintage') !== false){
				$setting_style = 'Vintage';
			}else{
				if(strpos($row->GroupDescription, 'Accented') !== false){
					$setting_style = 'Accented';
				}elseif(strpos($row->GroupDescription, 'Bypass') !== false){
					$setting_style = 'Bypass';
				}elseif(strpos($row->GroupDescription, 'Classic') !== false){
					$setting_style = 'Classic';
				}elseif(strpos($row->GroupDescription, 'Emerald') !== false){
					$setting_style = 'Emerald';
				}elseif(strpos($row->GroupDescription, 'Halo-Style') !== false){
					$setting_style = 'Halo-Style';
				}elseif(strpos($row->GroupDescription, 'Heart') !== false){
					$setting_style = 'Heart';
				}elseif(strpos($row->GroupDescription, 'Infinity') !== false){
					$setting_style = 'Infinity';
				}elseif(strpos($row->GroupDescription, 'Marquise') !== false){
					$setting_style = 'Marquise';
				}elseif(strpos($row->GroupDescription, 'Oval') !== false){
					$setting_style = 'Oval';
				}elseif(strpos($row->GroupDescription, 'Pave') !== false){
					$setting_style = 'Pave';
				}elseif(strpos($row->GroupDescription, 'Pear') !== false){
					$setting_style = 'Pear';
				}elseif(strpos($row->GroupDescription, 'Sculptural') !== false){
					$setting_style = 'Sculptural';
				}elseif(strpos($row->GroupDescription, 'Solitaire') !== false){
					$setting_style = 'Solitaire';
				}elseif(strpos($row->GroupDescription, 'Split Shank') !== false){
					$setting_style = 'Split Shank';
				}elseif(strpos($row->GroupDescription, 'Stackable') !== false){
					$setting_style = 'Stackable';
				}elseif(strpos($row->GroupDescription, 'Three-Stone') !== false){
					$setting_style = 'Three-Stone';
				}elseif(strpos($row->GroupDescription, 'Vintage') !== false){
					$setting_style = 'Vintage';
				}
			}
		}
		$id = !empty($row->Id)?$row->Id:'';
		$category = $sitecat;
		$sub_category = !empty($row->ProductType)?$row->ProductType:$row->MerchandisingCategory3;
		$name = !empty($row->Description)?$row->Description:'';
		$image = !empty($finalimages1)?implode(";",$finalimages1):'';
		$image_path = '';
		$video_link = !empty($fullvideos)?implode(";",$fullvideos):'';
		$price = !empty($row->ShowcasePrice->Value)?$row->ShowcasePrice->Value:0;
		$price_temp = !empty($row->Price->Value)?$row->Price->Value:0;
		$retail_price = !empty($row->ShowcasePrice->Value)?$row->ShowcasePrice->Value:0;
		$ring_size = !empty($row->RingSize)?$row->RingSize:6;
		$description = !empty($row->Description)?$row->Description:'';
		$descriptionNdetails = !empty($row->ShortDescription)?$row->ShortDescription:'';
		$diamond_weight = !empty($row->GramWeight)?$row->GramWeight:'';
		$diamond_weight_temp = !empty($row->GramWeight)?$row->GramWeight:'';
		$side_stone_weight = !empty($row->Weight)?$row->Weight .' '. $row->WeightUnitOfMeasure:'';
		$side_carats_temp = !empty($row->Weight)?$row->Weight:'';
		$diamond_quality = '';
		$UK_hallmarked = '';
		$conflict_free_diamonds = '';
		$metal = $metal;
		$setting = '';
		$UK_handcrafted = '';
		$free_insurance_valuation = '';
		$item_number = !empty($row->SKU)?$row->SKU:$id;
		$stone = 'Diamond';
		$stone_number = (!empty($row->AGTA) && ($row->AGTA != "N/A"))?$row->AGTA:'';
		$cut = '';
		$color = 'White';
		$clarity = '';
		$metal_weight = !empty($row->GramWeight)?$row->GramWeight:'';
		$status = 0;
		$created_date = date('Y-m-d h:i:s');
		$MerchandisingCategory1 = !empty($row->MerchandisingCategory1)?$row->MerchandisingCategory1:'';
		$MerchandisingCategory2 = !empty($row->MerchandisingCategory2)?$row->MerchandisingCategory2:'';
		$MerchandisingCategory3 = !empty($row->MerchandisingCategory3)?$row->MerchandisingCategory3:'';
		$MerchandisingCategory4 = !empty($row->MerchandisingCategory4)?$row->MerchandisingCategory4:'';
		$MerchandisingCategory5 = !empty($row->MerchandisingCategory5)?$row->MerchandisingCategory5:'';
		$MerchandisingCategory6 = !empty($row->MerchandisingCategory6)?$row->MerchandisingCategory6:'';
		$MerchandisingCategory7 = !empty($row->MerchandisingCategory7)?$row->MerchandisingCategory7:'';
		$MerchandisingCategory8 = !empty($row->MerchandisingCategory8)?$row->MerchandisingCategory8:'';
		$costar_id = 0;
		$overnight_id = 0;
		$dev_us_id = 0;
		$stuller_id = $id;

		//if($MerchandisingCategory1 == 'Engagement' && $MerchandisingCategory2 == 'Finished'){
			$sqls	= "SELECT stuller_id FROM dev_engagement_rings WHERE stuller_id = '". $id ."'";
			$result	= mysqli_query($db, $sqls);
			$counts	= mysqli_num_rows($result);
			if($counts == 0){
				$quryArr[] = "('". $category ."', '". $sub_category ."', '". $name ."', '". $image ."', '". $image_path ."', '". $video_link ."', '". $price ."', '". $price_temp ."', '". $retail_price ."', '". $ring_size ."', '". $description ."', '". $descriptionNdetails ."', '". $diamond_weight ."', '". $diamond_weight_temp ."', '". $stone_shape ."', '". $side_stone_weight ."', '". $side_carats_temp ."', '". $diamond_quality ."', '". $UK_hallmarked ."', '". $conflict_free_diamonds ."', '". $metal ."', '". $setting ."', '". $UK_handcrafted ."', '". $free_insurance_valuation ."', '". $item_number ."', '". $stone ."', '". $stone_number ."', '". $cut ."', '". $color ."', '". $clarity ."', '". $metal_weight ."', '". $setting_style ."', '". $status ."', '". $created_date ."', '". $MerchandisingCategory1 ."', '". $MerchandisingCategory2 ."', '". $MerchandisingCategory3 ."', '". $MerchandisingCategory4 ."', '". $MerchandisingCategory5 ."', '". $MerchandisingCategory6 ."', '". $MerchandisingCategory7 ."', '". $MerchandisingCategory8 ."', '". $costar_id ."', '". $overnight_id ."', '". $dev_us_id ."', '". $stuller_id ."')";
			}
		//}
	}

	if(!empty($quryArr)){
		$sqlins1 = "INSERT INTO dev_engagement_rings (`category`, `sub_category`, `name`, `image`, `image_path`, `video_link`, `price`, `price_temp`, `retail_price`, `ring_size`, `description`, `descriptionNdetails`, `diamond_weight`, `diamond_weight_temp`, `stone_shape`, `side_stone_weight`, `side_carats_temp`, `diamond_quality`, `UK_hallmarked`, `conflict_free_diamonds`, `metal`, `setting`, `UK_handcrafted`, `free_insurance_valuation`, `item_number`, `stone`, `stone_number`, `cut`, `color`, `clarity`, `metal_weight`, `setting_style`, `status`, `created_date`, `MerchandisingCategory1`, `MerchandisingCategory2`, `MerchandisingCategory3`, `MerchandisingCategory4`, `MerchandisingCategory5`, `MerchandisingCategory6`, `MerchandisingCategory7`, `MerchandisingCategory8`, `costar_id`, `overnight_id`, `dev_us_id`, `stuller_id`) VALUES ".implode(",",$quryArr)."";
		$db->query($sqlins1);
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
		CURLOPT_POSTFIELDS =>'{"CategoryIds":'.$stullerCatid.', "Include":"All", "Filter":"Finished,OnPriceList","PageSize": 50, "NextPage":"'.$nextPage.'"}',
		CURLOPT_HTTPHEADER => array(
			'Authorization: Basic R29kc3RvbmVkaWFtb25kczpBZ0BwZTIwMjE=',
			'Content-Type: application/json',
			'Cookie: AWSALB=IT8BVXn1R3nYt3x9px3VybB81bSe9UaLQBTkKGVgCmh0wcX9x/fhgR75lWwLBq7DNe0ZZfZdoRY2JFjgzj9xnq+9nblY2gi0VeURLRcbPJoytOoYlkG4Xw51g/+y; AWSALBCORS=IT8BVXn1R3nYt3x9px3VybB81bSe9UaLQBTkKGVgCmh0wcX9x/fhgR75lWwLBq7DNe0ZZfZdoRY2JFjgzj9xnq+9nblY2gi0VeURLRcbPJoytOoYlkG4Xw51g/+y'
		),
	));
	$response2 = curl_exec($curl2);
	curl_close($curl2);
	$resp = json_decode($response2);
	if(!empty($resp)){
		$id = ''; $category = ''; $sub_category = ''; $name = ''; $image = ''; $image_path = ''; $video_link = ''; $price = ''; $price_temp = ''; $retail_price = ''; $ring_size = ''; $description = ''; $descriptionNdetails = ''; $diamond_weight = ''; $diamond_weight_temp = ''; $stone_shape = ''; $side_stone_weight = ''; $side_carats_temp = ''; $diamond_quality = ''; $UK_hallmarked = ''; $conflict_free_diamonds = ''; $metal = ''; $setting = ''; $UK_handcrafted = ''; $free_insurance_valuation = ''; $item_number = ''; $stone = ''; $stone_number = ''; $cut = ''; $color = ''; $clarity = ''; $metal_weight = ''; $setting_style = ''; $status = ''; $created_date = ''; $costar_id = ''; $overnight_id = ''; $dev_us_id = ''; $stuller_id = ''; $MerchandisingCategory1 = ''; $MerchandisingCategory2 = ''; $MerchandisingCategory3 = ''; $MerchandisingCategory4 = ''; $MerchandisingCategory5 = ''; $MerchandisingCategory6 = ''; $MerchandisingCategory7 = ''; $MerchandisingCategory8 = ''; $groupImages = array(); $groupimages1 = array(); $FullySetImages = array(); $fullimages1 = array(); $images = array(); $images1 = array(); $finalimages1 = array(); $videos = array(); $fullvideos = array(); $quryArr = array();
		foreach($resp->Products as $row){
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
			$groupImages = !empty($row->GroupImages)?$row->GroupImages:array();
			if(!empty($groupImages)){
				$groupimages1 = array();
				foreach($groupImages as $row1){
					$groupimages1[] = $row1->ZoomUrl;
				}
			}
			$fullySetImages = !empty($row->FullySetImages)?$row->FullySetImages:array();
			if(!empty($fullySetImages)){
				$fullimages1 = array();
				foreach($fullySetImages as $row2){
					$fullimages1[] = $row2->ZoomUrl;
				}
			}
			$images = !empty($row->Images)?$row->Images:array();
			if(!empty($images)){
				$images1 = array();
				foreach($images as $row3){
					$images1[] = $row3->ZoomUrl;
				}
			}
			$finalimages1 = array_merge($groupimages1,$fullimages1,$images1);
			$videos = !empty($row->Videos)?$row->Videos:array();
			if(!empty($videos)){
				$fullvideos = array();
				foreach($videos as $row4){
					$fullvideos[] = $row4->DownloadUrl;
				}
			}

			$stone_shape = '';
			if(!empty($row->CenterStoneShape) && $row->CenterStoneShape != "N/A"){
				$stone_shape = !empty($row->CenterStoneShape)?$row->CenterStoneShape:'';
			}else{
				$shortDescription = !empty($row->ShortDescription)?explode(" / ",$row->ShortDescription):'';
				if(!empty($shortDescription)){
					if (in_array("Asscher", $shortDescription)){
						$stone_shape = 'Asscher';
					}elseif (in_array("Cushion", $shortDescription)){
						$stone_shape = 'Cushion';
					}elseif (in_array("Emerald", $shortDescription)){
						$stone_shape = 'Emerald';
					}elseif (in_array("Heart", $shortDescription)){
						$stone_shape = 'Heart';
					}elseif (in_array("Marquise", $shortDescription)){
						$stone_shape = 'Marquise';
					}elseif (in_array("Oval", $shortDescription)){
						$stone_shape = 'Oval';
					}elseif (in_array("Pear", $shortDescription)){
						$stone_shape = 'Pear';
					}elseif (in_array("Round", $shortDescription)){
						$stone_shape = 'Round';
					}elseif (in_array("Square", $shortDescription)){
						$stone_shape = 'Square';
					}elseif (in_array("Straight Baguette", $shortDescription)){
						$stone_shape = 'Straight Baguette';
					}elseif (in_array("Tapered Baguette", $shortDescription)){
						$stone_shape = 'Tapered Baguette';
					}elseif (in_array("Triangle", $shortDescription)){
						$stone_shape = 'Triangle';
					}
				}
			}
			$setting_style = '';
			if(!empty($row->GroupDescription)){
				$GroupDescription = !empty($row->GroupDescription)?explode(" ",$row->GroupDescription):'';
				if(strpos($GroupDescription[0], 'Accented') !== false){
					$setting_style = 'Accented';
				}elseif(strpos($GroupDescription[0], 'Bypass') !== false){
					$setting_style = 'Bypass';
				}elseif(strpos($GroupDescription[0], 'Classic') !== false){
					$setting_style = 'Classic';
				}elseif(strpos($GroupDescription[0], 'Emerald') !== false){
					$setting_style = 'Emerald';
				}elseif(strpos($GroupDescription[0], 'Halo-Style') !== false){
					$setting_style = 'Halo-Style';
				}elseif(strpos($GroupDescription[0], 'Heart') !== false){
					$setting_style = 'Heart';
				}elseif(strpos($GroupDescription[0], 'Infinity') !== false){
					$setting_style = 'Infinity';
				}elseif(strpos($GroupDescription[0], 'Marquise') !== false){
					$setting_style = 'Marquise';
				}elseif(strpos($GroupDescription[0], 'Oval') !== false){
					$setting_style = 'Oval';
				}elseif(strpos($GroupDescription[0], 'Pave') !== false){
					$setting_style = 'Pave';
				}elseif(strpos($GroupDescription[0], 'Pear') !== false){
					$setting_style = 'Pear';
				}elseif(strpos($GroupDescription[0], 'Sculptural') !== false){
					$setting_style = 'Sculptural';
				}elseif(strpos($GroupDescription[0], 'Solitaire') !== false){
					$setting_style = 'Solitaire';
				}elseif(strpos($GroupDescription[0], 'Split Shank') !== false){
					$setting_style = 'Split Shank';
				}elseif(strpos($GroupDescription[0], 'Stackable') !== false){
					$setting_style = 'Stackable';
				}elseif(strpos($GroupDescription[0], 'Three-Stone') !== false){
					$setting_style = 'Three-Stone';
				}elseif(strpos($GroupDescription[0], 'Vintage') !== false){
					$setting_style = 'Vintage';
				}else{
					if(strpos($row->GroupDescription, 'Accented') !== false){
						$setting_style = 'Accented';
					}elseif(strpos($row->GroupDescription, 'Bypass') !== false){
						$setting_style = 'Bypass';
					}elseif(strpos($row->GroupDescription, 'Classic') !== false){
						$setting_style = 'Classic';
					}elseif(strpos($row->GroupDescription, 'Emerald') !== false){
						$setting_style = 'Emerald';
					}elseif(strpos($row->GroupDescription, 'Halo-Style') !== false){
						$setting_style = 'Halo-Style';
					}elseif(strpos($row->GroupDescription, 'Heart') !== false){
						$setting_style = 'Heart';
					}elseif(strpos($row->GroupDescription, 'Infinity') !== false){
						$setting_style = 'Infinity';
					}elseif(strpos($row->GroupDescription, 'Marquise') !== false){
						$setting_style = 'Marquise';
					}elseif(strpos($row->GroupDescription, 'Oval') !== false){
						$setting_style = 'Oval';
					}elseif(strpos($row->GroupDescription, 'Pave') !== false){
						$setting_style = 'Pave';
					}elseif(strpos($row->GroupDescription, 'Pear') !== false){
						$setting_style = 'Pear';
					}elseif(strpos($row->GroupDescription, 'Sculptural') !== false){
						$setting_style = 'Sculptural';
					}elseif(strpos($row->GroupDescription, 'Solitaire') !== false){
						$setting_style = 'Solitaire';
					}elseif(strpos($row->GroupDescription, 'Split Shank') !== false){
						$setting_style = 'Split Shank';
					}elseif(strpos($row->GroupDescription, 'Stackable') !== false){
						$setting_style = 'Stackable';
					}elseif(strpos($row->GroupDescription, 'Three-Stone') !== false){
						$setting_style = 'Three-Stone';
					}elseif(strpos($row->GroupDescription, 'Vintage') !== false){
						$setting_style = 'Vintage';
					}
				}
			}

			$id = !empty($row->Id)?$row->Id:'';
			$category = $sitecat;
			$sub_category = !empty($row->ProductType)?$row->ProductType:$row->MerchandisingCategory3;
			$name = !empty($row->Description)?$row->Description:'';
			$image = !empty($finalimages1)?implode(";",$finalimages1):'';
			$image_path = '';
			$video_link = !empty($fullvideos)?implode(";",$fullvideos):'';
			$price = !empty($row->ShowcasePrice->Value)?$row->ShowcasePrice->Value:0;
			$price_temp = !empty($row->Price->Value)?$row->Price->Value:0;
			$retail_price = !empty($row->ShowcasePrice->Value)?$row->ShowcasePrice->Value:0;
			$ring_size = !empty($row->RingSize)?$row->RingSize:6;
			$description = !empty($row->Description)?$row->Description:'';
			$descriptionNdetails = !empty($row->ShortDescription)?$row->ShortDescription:'';
			$diamond_weight = !empty($row->GramWeight)?$row->GramWeight:'';
			$diamond_weight_temp = !empty($row->GramWeight)?$row->GramWeight:'';
			$side_stone_weight = !empty($row->Weight)?$row->Weight .' '. $row->WeightUnitOfMeasure:'';
			$side_carats_temp = !empty($row->Weight)?$row->Weight:'';
			$diamond_quality = '';
			$UK_hallmarked = '';
			$conflict_free_diamonds = '';
			$metal = $metal;
			$setting = '';
			$UK_handcrafted = '';
			$free_insurance_valuation = '';
			$item_number = !empty($row->SKU)?$row->SKU:$id;
			$stone = 'Diamond';
			$stone_number = (!empty($row->AGTA) && ($row->AGTA != "N/A"))?$row->AGTA:'';
			$cut = '';
			$color = 'White';
			$clarity = '';
			$metal_weight = !empty($row->GramWeight)?$row->GramWeight:'';
			$status = '0';
			$created_date = date('Y-m-d h:i:s');
			$MerchandisingCategory1 = !empty($row->MerchandisingCategory1)?$row->MerchandisingCategory1:'';
			$MerchandisingCategory2 = !empty($row->MerchandisingCategory2)?$row->MerchandisingCategory2:'';
			$MerchandisingCategory3 = !empty($row->MerchandisingCategory3)?$row->MerchandisingCategory3:'';
			$MerchandisingCategory4 = !empty($row->MerchandisingCategory4)?$row->MerchandisingCategory4:'';
			$MerchandisingCategory5 = !empty($row->MerchandisingCategory5)?$row->MerchandisingCategory5:'';
			$MerchandisingCategory6 = !empty($row->MerchandisingCategory6)?$row->MerchandisingCategory6:'';
			$MerchandisingCategory7 = !empty($row->MerchandisingCategory7)?$row->MerchandisingCategory7:'';
			$MerchandisingCategory8 = !empty($row->MerchandisingCategory8)?$row->MerchandisingCategory8:'';
			$costar_id = '0';
			$overnight_id = '0';
			$dev_us_id = '0';
			$stuller_id = $id;

			//if($MerchandisingCategory1 == 'Engagement' && $MerchandisingCategory2 == 'Finished'){
				$sqls	= "SELECT stuller_id FROM dev_engagement_rings WHERE stuller_id = '". $id ."'";
				$result	= mysqli_query($db, $sqls);
				$counts	= mysqli_num_rows($result);
				if($counts == 0){
					$quryArr[] = "('". $category ."', '". $sub_category ."', '". $name ."', '". $image ."', '". $image_path ."', '". $video_link ."', '". $price ."', '". $price_temp ."', '". $retail_price ."', '". $ring_size ."', '". $description ."', '". $descriptionNdetails ."', '". $diamond_weight ."', '". $diamond_weight_temp ."', '". $stone_shape ."', '". $side_stone_weight ."', '". $side_carats_temp ."', '". $diamond_quality ."', '". $UK_hallmarked ."', '". $conflict_free_diamonds ."', '". $metal ."', '". $setting ."', '". $UK_handcrafted ."', '". $free_insurance_valuation ."', '". $item_number ."', '". $stone ."', '". $stone_number ."', '". $cut ."', '". $color ."', '". $clarity ."', '". $metal_weight ."', '". $setting_style ."', '". $status ."', '". $created_date ."', '". $MerchandisingCategory1 ."', '". $MerchandisingCategory2 ."', '". $MerchandisingCategory3 ."', '". $MerchandisingCategory4 ."', '". $MerchandisingCategory5 ."', '". $MerchandisingCategory6 ."', '". $MerchandisingCategory7 ."', '". $MerchandisingCategory8 ."', '". $costar_id ."', '". $overnight_id ."', '". $dev_us_id ."', '". $stuller_id ."')";
				}
			//}
		}

		if(!empty($quryArr)){
			$sqlins1 = "INSERT INTO dev_engagement_rings (`category`, `sub_category`, `name`, `image`, `image_path`, `video_link`, `price`, `price_temp`, `retail_price`, `ring_size`, `description`, `descriptionNdetails`, `diamond_weight`, `diamond_weight_temp`, `stone_shape`, `side_stone_weight`, `side_carats_temp`, `diamond_quality`, `UK_hallmarked`, `conflict_free_diamonds`, `metal`, `setting`, `UK_handcrafted`, `free_insurance_valuation`, `item_number`, `stone`, `stone_number`, `cut`, `color`, `clarity`, `metal_weight`, `setting_style`, `status`, `created_date`, `MerchandisingCategory1`, `MerchandisingCategory2`, `MerchandisingCategory3`, `MerchandisingCategory4`, `MerchandisingCategory5`, `MerchandisingCategory6`, `MerchandisingCategory7`, `MerchandisingCategory8`, `costar_id`, `overnight_id`, `dev_us_id`, `stuller_id`) VALUES ".implode(",",$quryArr)."";
			$db->query($sqlins1);
		}
	}

	$sqlins4 = "INSERT INTO stuller_NextPage (sitecat,stullercat_id,page_no,token) VALUES ('". $sitecat ."','". $stullerCatid ."','".$i."','". $resp->NextPage ."')";
	$db->query($sqlins4);

	$nextPage = $resp->NextPage;
}