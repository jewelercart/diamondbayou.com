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

$stullerCatid = '11992';
$category = 'Necklaces &amp; Pendants';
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
		'Cookie: AWSALB=p1GGl9Crrd+kjlFU4n08o60i6EgzmyNERum9LvqG8046Gf86VXuFdZNWcZItBlMutrfJUzNV27WOl0ywGIx544hCmf8Af/mbogBo8LbLdgFTLvPzWDAOZ3a0zKZK; AWSALBCORS=p1GGl9Crrd+kjlFU4n08o60i6EgzmyNERum9LvqG8046Gf86VXuFdZNWcZItBlMutrfJUzNV27WOl0ywGIx544hCmf8Af/mbogBo8LbLdgFTLvPzWDAOZ3a0zKZK'
	),
));

$response = curl_exec($curl);
curl_close($curl);
$res = json_decode($response);
if(!empty($res)){
	$id = ''; $sku = ''; $fullsku = ''; $metal = ''; $description = ''; $shortDescription = ''; $shortDescription2 = ''; $merchandisingCategory1 = ''; $merchandisingCategory2 = ''; $sub_category = ''; $orderable = ''; $mainPrice = ''; $retailPrice = ''; $weight = ''; $weightUnitOfMeasure = ''; $gramWeight = ''; $ringSize = ''; $ringSizeType = ''; $centerStoneShape = ''; $centerStoneSize = ''; $quantity = ''; $shape = ''; $size = ''; $settingType = ''; $onHand = ''; $images = ''; $images1 = array(); $fullySetImages = ''; $fullimages1 = array(); $groupImages = ''; $groupImages1 = array(); $finalimages = ''; $image1 = ''; $image2 = ''; $image3 = ''; $image4 = ''; $image5 = ''; $image6 = ''; $quryArr = array();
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

		$id = !empty($row->Id)?$row->Id:'';
		$sku = !empty($row->SKU)?$row->SKU:'';
		$description = !empty($row->Description)?str_replace('"',"",$row->Description):'';
		$shortDescription2 = !empty($row->ShortDescription)?str_replace('"',"",$row->ShortDescription):'';
		$merchandisingCategory1 = !empty($row->MerchandisingCategory1)?$row->MerchandisingCategory1:'';
		$sub_category = !empty($row->MerchandisingCategory3)?$row->MerchandisingCategory3:$row->GroupDescription;
		$Orderable = !empty($row->Orderable)?$row->Orderable:1;
		$mainPrice = !empty($row->ShowcasePrice->Value)?$row->ShowcasePrice->Value:0;
		$retailPrice = !empty($row->Price->Value)?$row->Price->Value:0;
		$weightUnitOfMeasure = !empty($row->WeightUnitOfMeasure)?$row->WeightUnitOfMeasure:'';
		$weight = !empty($row->Weight)?$row->Weight .' '.$weightUnitOfMeasure:'';
		$gramWeight = !empty($row->GramWeight)?$row->GramWeight:'';
		$ringSize = !empty($row->RingSize)?$row->RingSize:6;
		$ringSizeType = !empty($row->RingSizeType)?$row->RingSizeType:6;
		$centerStoneShape = !empty($row->CenterStoneShape)?$row->CenterStoneShape:'';
		$centerStoneSize = !empty($row->CenterStoneSize)?$row->CenterStoneSize:'';
		$quantity = !empty($row->CanBeSetWith[0]->Quantity)?$row->CanBeSetWith[0]->Quantity:0;
		$shape = !empty($row->CanBeSetWith[0]->Shape)?$row->CanBeSetWith[0]->Shape:'';
		$size = !empty($row->CanBeSetWith[0]->Size)?$row->CanBeSetWith[0]->Size:'';
		$settingType = !empty($row->CanBeSetWith[0]->SettingType)?$row->CanBeSetWith[0]->SettingType:'';
		$onHand = !empty($row->OnHand)?$row->OnHand:'';
		$images = !empty($row->Images)?$row->Images:array();
		if(!empty($images)){
			$images1 = array();
			foreach($images as $row1){
				$images1[] = $row1->ZoomUrl;
			}
		}
		$fullySetImages = !empty($row->FullySetImages)?$row->FullySetImages:array();
		if(!empty($fullySetImages)){
			$fullimages1 = array();
			foreach($fullySetImages as $row2){
				$fullimages1[] = $row2->ZoomUrl;
			}
		}
		$groupImages = !empty($row->GroupImages)?$row->GroupImages:array();
		if(!empty($groupImages)){
			$groupImages1 = array();
			foreach($groupImages as $row3){
				$groupImages1[] = $row3->ZoomUrl;
			}
		}
		$finalimages = array_merge($groupImages1,$fullimages1,$images1);
		$image1 = !empty($finalimages[0])?$finalimages[0]:'';
		$image2 = !empty($finalimages[1])?$finalimages[1]:'';
		$image3 = !empty($finalimages[2])?$finalimages[2]:'';
		$image4 = !empty($finalimages[3])?$finalimages[3]:'';
		$image5 = !empty($finalimages[4])?$finalimages[4]:'';
		$image6 = !empty($finalimages[5])?$finalimages[5]:'';

		$sqls	= "SELECT stock_real_number FROM dev_jewelries_new WHERE stock_real_number = '". $id ."'";
		$result	= mysqli_query($db, $sqls);
		$counts	= mysqli_num_rows($result);
		if($counts == 0){
			$sqlins1 = 'INSERT INTO `dev_jewelries_new` (`stock_real_number`, `ebayid`, `category_id`, `seller_id`, `company_id`, `ezstatus`, `section`, `collection`, `price`, `wire_price`, `cost`, `carat`, `carat_weight`, `shape`, `metal`, `finger_size`, `diamond_count`, `diamond_size`, `total_carats`, `pearl_lenght`, `pearl_mm`, `semi_mounted`, `side`, `description`, `description2`, `big_image`, `small_image`, `carat_image`, `style`, `white_gold_price`, `yellow_gold_price`, `platinum_price`, `name`, `ringtype`, `daily_special`, `dailyfrom`, `dailyto`, `gender`, `category`, `subcategory`, `subcategory2`, `metal_purity`, `item_title`, `marketplace_on_amazon`, `marketplace_on_ebay`, `marketplace_on_website`, `vendor_name`, `vendor_sku`, `item_sku`, `productSKU`, `price_amazon`, `price_ebay`, `price_website`, `quantity`, `metal_type`, `metal_color`, `finish`, `category_type`, `ring_size`, `ring_style`, `available_size`, `measurements`, `weight`, `length`, `width`, `chain_type`, `clasp_type`, `back_type`, `hoop_diameter`, `chain_style`, `chain_length`, `chain_purity`, `chain_clasp`, `chain_weight`, `gift_pkg`, `is_included`, `stone`, `gemstone_type`, `retail`, `date`, `image1`, `image2`, `image3`, `image4`, `image5`, `image6`, `diamond_number`, `global_fields`, `different_imglist`, `made_in`, `on_hand`, `on_memo`, `quality`, `ring_model`, `vendor_no`, `vend_style_no`, `vend_inv_no`, `on_handmemo_qty`, `on_travel`, `heart_width`, `ring_height`, `head_dimensions`, `center_stone_sizes`, `sizeable`, `comment`, `g14_wh_price`, `g18_wh_price`, `plat_wh_price`, `mg14_gr`, `mg14_price`, `mg18_gr`, `mg18_price`, `mplat_gr`, `mplat_price`, `jew_design`, `have_img`, `ring_style_bk`, `add_date`, `avail_size`, `jm_ebay_id`, `RhodiumPolish`, `shipping_time`, `clarity`, `cut`, `setting_type`, `heart_height`, `number_round_diamonds`, `stone_creation`, `stone_treatment`, `chain_metal`, `chain_width`, `item_width`, `item_height`, `backing`, `to_del`, `number_stones`, `minimum_color`, `minimum_clarity`, `min_size`, `tone`, `mumber_rubies`, `number_sapphires`, `number_emeralds`, `lab_created`, `adjustable_size`, `fit`, `pearl_type`, `number_pearls`, `pearl_quality`, `origin`, `stringing`, `luster`, `uniformity`, `nacre`, `surface_marking`, `pearl_size`, `color`, `is_carol`, `is_oneil`, `is_stuller`) VALUES ("'. $id .'", -2, "", 0, 0, 0, "", "", "'.$retailPrice.'", "0.00", "", "'.$gramWeight.'", "'.$weight.'", "'.$centerStoneShape.'", "", "", "", "", "'.$gramWeight.'", "", "", "", "", "'.$description.'", "'.$shortDescription2.'", "", "", "", "", 0, 0, 0, "'.$description.'", "'.$ringSizeType.'", "0", "'. date("Y-m-d") .'", "'. date("Y-m-d") .'", "", "'.$category.'", "'.$sub_category.'", "'.$merchandisingCategory1.'", "", "'.$description.'", "", "", "", "Stuller", "", "'.$sku.'", "", "'.$mainPrice.'", "'.$mainPrice.'", "'.$mainPrice.'", "'.$quantity.'", "'.$metal.'", "", "", "'.$category.'", "'.$ringSize.'", "'.$ringSizeType.'", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "'. date("Y-m-d h:i:s") .'", "'.$image1.'", "'.$image2.'", "'.$image3.'", "'.$image4.'", "'.$image5.'", "'.$image6.'", "", "", "", "", "'.$onHand.'", "", "", "", "", "", "", "", "", "", "", "", "'.$centerStoneSize.'", "", "", 0, 0, 0, "", "", "", "", "", "", "", "N", "", "'. date("Y-m-d") .'", "", "", "", "", "", "", "'.$settingType.'", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", 0, 0,1)';
			$db->query($sqlins1);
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
		CURLOPT_POSTFIELDS =>'{"CategoryIds":'.$stullerCatid.', "Include":"All", "Filter":"Finished", "PageSize": 50, "NextPage":"'.$nextPage.'"}',
		CURLOPT_HTTPHEADER => array(
			'Authorization: Basic R29kc3RvbmVkaWFtb25kczpBZ0BwZTIwMjE=',
			'Content-Type: application/json',
			'Cookie: AWSALB=p1GGl9Crrd+kjlFU4n08o60i6EgzmyNERum9LvqG8046Gf86VXuFdZNWcZItBlMutrfJUzNV27WOl0ywGIx544hCmf8Af/mbogBo8LbLdgFTLvPzWDAOZ3a0zKZK; AWSALBCORS=p1GGl9Crrd+kjlFU4n08o60i6EgzmyNERum9LvqG8046Gf86VXuFdZNWcZItBlMutrfJUzNV27WOl0ywGIx544hCmf8Af/mbogBo8LbLdgFTLvPzWDAOZ3a0zKZK'
		),
	));
	$response2 = curl_exec($curl2);
	curl_close($curl2);
	$resp = json_decode($response2);
	if(!empty($resp)){
		$id = ''; $sku = ''; $fullsku = ''; $metal = ''; $description = ''; $shortDescription = ''; $shortDescription2 = ''; $merchandisingCategory1 = ''; $merchandisingCategory2 = ''; $sub_category = ''; $orderable = ''; $mainPrice = ''; $retailPrice = ''; $weight = ''; $weightUnitOfMeasure = ''; $gramWeight = ''; $ringSize = ''; $ringSizeType = ''; $centerStoneShape = ''; $centerStoneSize = ''; $quantity = ''; $shape = ''; $size = ''; $settingType = ''; $onHand = ''; $images = ''; $images1 = array(); $fullySetImages = ''; $fullimages1 = array(); $groupImages = ''; $groupImages1 = array(); $finalimages = ''; $image1 = ''; $image2 = ''; $image3 = ''; $image4 = ''; $image5 = ''; $image6 = ''; $quryArr = array();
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

			$id = !empty($row->Id)?$row->Id:'';
			$sku = !empty($row->SKU)?$row->SKU:'';
			$description = !empty($row->Description)?str_replace('"',"",$row->Description):'';
			$shortDescription2 = !empty($row->ShortDescription)?str_replace('"',"",$row->ShortDescription):'';
			$merchandisingCategory1 = !empty($row->MerchandisingCategory1)?$row->MerchandisingCategory1:'';
			$sub_category = !empty($row->MerchandisingCategory3)?$row->MerchandisingCategory3:$row->GroupDescription;
			$Orderable = !empty($row->Orderable)?$row->Orderable:1;
			$mainPrice = !empty($row->ShowcasePrice->Value)?$row->ShowcasePrice->Value:0;
			$retailPrice = !empty($row->Price->Value)?$row->Price->Value:0;
			$weightUnitOfMeasure = !empty($row->WeightUnitOfMeasure)?$row->WeightUnitOfMeasure:'';
			$weight = !empty($row->Weight)?$row->Weight .' '.$weightUnitOfMeasure:'';
			$gramWeight = !empty($row->GramWeight)?$row->GramWeight:'';
			$ringSize = !empty($row->RingSize)?$row->RingSize:6;
			$ringSizeType = !empty($row->RingSizeType)?$row->RingSizeType:6;
			$centerStoneShape = !empty($row->CenterStoneShape)?$row->CenterStoneShape:'';
			$centerStoneSize = !empty($row->CenterStoneSize)?$row->CenterStoneSize:'';
			$quantity = !empty($row->CanBeSetWith[0]->Quantity)?$row->CanBeSetWith[0]->Quantity:0;
			$shape = !empty($row->CanBeSetWith[0]->Shape)?$row->CanBeSetWith[0]->Shape:'';
			$size = !empty($row->CanBeSetWith[0]->Size)?$row->CanBeSetWith[0]->Size:'';
			$settingType = !empty($row->CanBeSetWith[0]->SettingType)?$row->CanBeSetWith[0]->SettingType:'';
			$onHand = !empty($row->OnHand)?$row->OnHand:'';
			$images = !empty($row->Images)?$row->Images:array();
			if(!empty($images)){
				$images1 = array();
				foreach($images as $row1){
					$images1[] = $row1->ZoomUrl;
				}
			}
			$fullySetImages = !empty($row->FullySetImages)?$row->FullySetImages:array();
			if(!empty($fullySetImages)){
				$fullimages1 = array();
				foreach($fullySetImages as $row2){
					$fullimages1[] = $row2->ZoomUrl;
				}
			}
			$groupImages = !empty($row->GroupImages)?$row->GroupImages:array();
			if(!empty($groupImages)){
				$groupImages1 = array();
				foreach($groupImages as $row3){
					$groupImages1[] = $row3->ZoomUrl;
				}
			}
			$finalimages = array_merge($groupImages1,$fullimages1,$images1);
			$image1 = !empty($finalimages[0])?$finalimages[0]:'';
			$image2 = !empty($finalimages[1])?$finalimages[1]:'';
			$image3 = !empty($finalimages[2])?$finalimages[2]:'';
			$image4 = !empty($finalimages[3])?$finalimages[3]:'';
			$image5 = !empty($finalimages[4])?$finalimages[4]:'';
			$image6 = !empty($finalimages[5])?$finalimages[5]:'';

			$sqls	= "SELECT stock_real_number FROM dev_jewelries_new WHERE stock_real_number = '". $id ."'";
			$result	= mysqli_query($db, $sqls);
			$counts	= mysqli_num_rows($result);
			if($counts == 0){
				$sqlins1 = 'INSERT INTO `dev_jewelries_new` (`stock_real_number`, `ebayid`, `category_id`, `seller_id`, `company_id`, `ezstatus`, `section`, `collection`, `price`, `wire_price`, `cost`, `carat`, `carat_weight`, `shape`, `metal`, `finger_size`, `diamond_count`, `diamond_size`, `total_carats`, `pearl_lenght`, `pearl_mm`, `semi_mounted`, `side`, `description`, `description2`, `big_image`, `small_image`, `carat_image`, `style`, `white_gold_price`, `yellow_gold_price`, `platinum_price`, `name`, `ringtype`, `daily_special`, `dailyfrom`, `dailyto`, `gender`, `category`, `subcategory`, `subcategory2`, `metal_purity`, `item_title`, `marketplace_on_amazon`, `marketplace_on_ebay`, `marketplace_on_website`, `vendor_name`, `vendor_sku`, `item_sku`, `productSKU`, `price_amazon`, `price_ebay`, `price_website`, `quantity`, `metal_type`, `metal_color`, `finish`, `category_type`, `ring_size`, `ring_style`, `available_size`, `measurements`, `weight`, `length`, `width`, `chain_type`, `clasp_type`, `back_type`, `hoop_diameter`, `chain_style`, `chain_length`, `chain_purity`, `chain_clasp`, `chain_weight`, `gift_pkg`, `is_included`, `stone`, `gemstone_type`, `retail`, `date`, `image1`, `image2`, `image3`, `image4`, `image5`, `image6`, `diamond_number`, `global_fields`, `different_imglist`, `made_in`, `on_hand`, `on_memo`, `quality`, `ring_model`, `vendor_no`, `vend_style_no`, `vend_inv_no`, `on_handmemo_qty`, `on_travel`, `heart_width`, `ring_height`, `head_dimensions`, `center_stone_sizes`, `sizeable`, `comment`, `g14_wh_price`, `g18_wh_price`, `plat_wh_price`, `mg14_gr`, `mg14_price`, `mg18_gr`, `mg18_price`, `mplat_gr`, `mplat_price`, `jew_design`, `have_img`, `ring_style_bk`, `add_date`, `avail_size`, `jm_ebay_id`, `RhodiumPolish`, `shipping_time`, `clarity`, `cut`, `setting_type`, `heart_height`, `number_round_diamonds`, `stone_creation`, `stone_treatment`, `chain_metal`, `chain_width`, `item_width`, `item_height`, `backing`, `to_del`, `number_stones`, `minimum_color`, `minimum_clarity`, `min_size`, `tone`, `mumber_rubies`, `number_sapphires`, `number_emeralds`, `lab_created`, `adjustable_size`, `fit`, `pearl_type`, `number_pearls`, `pearl_quality`, `origin`, `stringing`, `luster`, `uniformity`, `nacre`, `surface_marking`, `pearl_size`, `color`, `is_carol`, `is_oneil`, `is_stuller`) VALUES ("'. $id .'", -2, "", 0, 0, 0, "", "", "'.$retailPrice.'", "0.00", "", "'.$gramWeight.'", "'.$weight.'", "'.$centerStoneShape.'", "", "", "", "", "'.$gramWeight.'", "", "", "", "", "'.$description.'", "'.$shortDescription2.'", "", "", "", "", 0, 0, 0, "'.$description.'", "'.$ringSizeType.'", "0", "'. date("Y-m-d") .'", "'. date("Y-m-d") .'", "", "'.$category.'", "'.$sub_category.'", "'.$merchandisingCategory1.'", "", "'.$description.'", "", "", "", "Stuller", "", "'.$sku.'", "", "'.$mainPrice.'", "'.$mainPrice.'", "'.$mainPrice.'", "'.$quantity.'", "'.$metal.'", "", "", "'.$category.'", "'.$ringSize.'", "'.$ringSizeType.'", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "'. date("Y-m-d h:i:s") .'", "'.$image1.'", "'.$image2.'", "'.$image3.'", "'.$image4.'", "'.$image5.'", "'.$image6.'", "", "", "", "", "'.$onHand.'", "", "", "", "", "", "", "", "", "", "", "", "'.$centerStoneSize.'", "", "", 0, 0, 0, "", "", "", "", "", "", "", "N", "", "'. date("Y-m-d") .'", "", "", "", "", "", "", "'.$settingType.'", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", "", 0, 0,1)';
			$db->query($sqlins1);
			}
		}
	}

	$sqlins4 = "INSERT INTO stuller_NextPage (sitecat,stullercat_id,page_no,token) VALUES ('". $category ."','". $stullerCatid ."','".$i."','". $resp->NextPage ."')";
	$db->query($sqlins4);

	$nextPage = $resp->NextPage;
}