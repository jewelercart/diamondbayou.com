<?php

ini_set('memory_limit','-1');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$mysqli = new mysqli("localhost", "goddev_diamonds", "Vb9pxPFJx=^Q", "goddev_diamonds");

$csvFilePath = "/home/goddev/public_html/dev_jewelries_new.csv";
 $file = fopen($csvFilePath, 'r', '"');
  $header = fgetcsv($file);
 while ( $row = fgetcsv($file, 3000, ",") ) {
	 
	 $data = array();
        $data = array_combine($header, $row);
	
	//$category= 'Engagement Rings';
	$category= $data['category'];
	$title=addslashes($data['item_title']);
		$item_sku=$data['item_sku'];
    $price= $data['price'];
	$image= $data['image1'];
	$image_path= $data['image_path'];
	$description= $data['description'];
	if($sub_category=='Three Stone'){
	$setting_style='Three-Stone';
	}
	else if($sub_category=='Halo'){
	$setting_style='Halo-Style';
	}
	else if($sub_category=='Vintage'){
	$setting_style='Vintage';
	}
	else if($sub_category=='Side Stone'){
	$setting_style='Accented';
	}
	
	
	
	$status=1;
	
	

	
	echo "<br>";
   $stmt = mysqli_query($mysqli,"INSERT INTO dev_jewelries_new (category, sub_category, name,image,image_path ,price,retail_price,description,item_number,setting_style,status) VALUES ('$category','$sub_category','$title','$image','$image_path','$price','$price','$description','$item_sku','$setting_style',$status)")or die(mysqli_error($mysqli));
    
   
}
?>