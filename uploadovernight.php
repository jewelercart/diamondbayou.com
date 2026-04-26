<?php

ini_set('memory_limit','-1');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$mysqli = new mysqli("localhost", "goddev_diamonds", "Vb9pxPFJx=^Q", "goddev_diamonds");

$csvFilePath = "/home/goddev/public_html/allcategory_overnightmounting.csv";
 $file = fopen($csvFilePath, 'r', '"');
  $header = fgetcsv($file);
 while ( $row = fgetcsv($file, 3000, ",") ) {
	 
	 $data = array();
        $data = array_combine($header, $row);
		$category_name= $data['Categories'];
		$category= (explode(",",$category_name));
		foreach($category As $cat){
		$category_n= (explode("/",$cat));
		
		
		
			
		}
	$cattt= end($category_n);
	
 echo "SELECT * FROM `dev_overnight_cate_new` WHERE `cate_name`='$cattt'";
 
 $sql = "SELECT * FROM `dev_overnight_cate_new` WHERE `cate_name`='$cattt'";
$result = $mysqli -> query($sql);

// Numeric array
$cat_exits = $result -> fetch_array(MYSQLI_ASSOC);
echo count($cat_exits);
if(count($cat_exits) > 0){
	$catid=$cat_exits['id'];
}
else
{
	$cat = mysqli_query($mysqli,"INSERT INTO `dev_overnight_cate_new` (`id`, `sub_cateid`, `cate_name`, `full_cate_name`, `sort_colmn`) VALUES (NULL, '1', '$cattt', '$category_name', '0');")or die(mysqli_error($mysqli));
	


$catid=mysqli_insert_id($mysqli);
}
	//$category= 'Engagement Rings';
	$category_id= $catid;
	$catalog_suplement=$data['Catalog/supplement'];
		$item_id=$data['Item #'];
    $page_no= $data['Page #'];
	$default_metal= $data['Default Metal'];
	$default_color= $data['Default Color'];
	$categories_name= $data['Categories'];
	
	$approxi_semi_mount=$data['Approx Semi-mount dwt'];
    $pc_casting= $data['# Pc casting'];
	$stone_breakdown= $data['Stone Breakdown'];
	$diamond_cctw_provided= $data['Diamond CTTW provided'];
	$diamond_quality= $data['Diamond quality that prices are based at'];
	$gold_polished_1300=$data['Gold Polished $1300'];
	$gold_complete_1300=$data['Gold Complete $1300'];
    $gold_semimount_1300= $data['Gold Semi-mount $1300'];
	$gold_polished_1700= $data['Gold Polished $1700'];
	$gold_complete_1700= $data['Gold Complete $1700'];
	$gold_semimount_1700= $data['Gold Semi-mount $1700'];
	
	$silver_polished_40= $data['Silver Polished $40'];
	$silver_complete_40=$data['Silver Complete $40'];
	$silver_semimount_40=$data['Silver Semi-mount $40'];
    $silver_polished_60= $data['Silver Polished $60'];
	$silver_complete_60= $data['Silver Complete $60'];
	$silver_semimount_60= $data['Silver Semi-mount $60'];
	$platinum_polished_1200= $data['Platinum Polished  $1200'];
	
	$platinum_complete_1200= $data['Platinum Complete $1200'];
	$platinum_semimount_1200=$data['Platinum Semi-mount $1200'];
	$platinum_polished_1600=$data['Platinum Polished  $1600'];
    $platinum_complete_1600= $data['Platinum Complete $1600'];
	$platinum_semimount_1600= $data['Platinum Semi-mount $1600'];
	
	
	
	

	
	

	
	echo "<br>";
 $stmt = mysqli_query($mysqli,"INSERT INTO `dev_overnight_new`( `category_id`, `item_id`, `catalog_suplement`, `page_no`, `default_metal`, `default_color`, `categories_name`, `approxi_semi_mount`, `pc_casting`, `stone_breakdown`, `diamond_cctw_provided`, `diamond_quality`, `gold_polished_1300`, `gold_complete_1300`, `gold_semimount_1300`, `gold_polished_1700`, `gold_complete_1700`, `gold_semimount_1700`, `silver_polished_40`, `silver_complete_40`, `silver_semimount_40`, `silver_polished_60`, `silver_complete_60`, `silver_semimount_60`, `platinum_polished_1200`, `platinum_complete_1200`, `platinum_semimount_1200`, `platinum_polished_1600`, `platinum_complete_1600`, `platinum_semimount_1600`) VALUES ('$category_id','$item_id','$catalog_suplement','$page_no','$default_metal','$default_color','$categories_name','$approxi_semi_mount','$pc_casting','$stone_breakdown','$diamond_cctw_provided','$diamond_quality','$gold_polished_1300','$gold_complete_1300','$gold_semimount_1300','$gold_polished_1700','$gold_complete_1700','$gold_semimount_1700','$silver_polished_40','$silver_complete_40','$silver_semimount_40','$silver_polished_60','$silver_complete_60','$silver_semimount_60','$platinum_polished_1200','$platinum_complete_1200','$platinum_semimount_1200','$platinum_polished_1600','$platinum_complete_1600','$platinum_semimount_1600')")or die(mysqli_error($mysqli));
    
  
}
?>