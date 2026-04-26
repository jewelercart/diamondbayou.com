<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

class DB
{
    //database info
    const HOST    =  "localhost";
    const USER    =  "diabayou_diamonds";
    const PWD     =  "WIk2(;Puh-0~";
    const DBNAME  =  "diabayou_diamonds";
}

$base_path = '/home2/diabayou/public_html/jewelryimages/';
$base_url = 'https://diamondbayou.com/jewelryimages/';

$conn = new mysqli(DB::HOST, DB::USER, DB::PWD, DB::DBNAME);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$query = "SELECT * FROM jewelry_unlimited_products ORDER BY id";
$result = $conn->query($query);

if(($result != FALSE)&&($result->num_rows > 0)) {
    while($row = $result->fetch_assoc()) {
        $files = explode("\n", shell_exec("ls ".$base_path.$row['product_sku']."*"));
        // $files = explode("\n", shell_exec("ls ".$base_path."CHN-13119*"));
        $images = array();
        foreach($files as $file) {
            if(trim($file) == '')
                continue;
                
            $image_url = str_replace($base_path, $base_url, $file);
            $images[] = $image_url;
            // echo $image_url."\n";
        }
        
        if (count($images) > 0) {
            // echo join('||', $images);
            if (count($images) == 1)
                $str_images = ''; //$images[0]."||".$images[0];
            else 
                $str_images = join('||', $images);
                
            $query = "UPDATE jewelry_unlimited_products SET product_main_img = '".$images[0]."', product_gallery_imges = '".$str_images."' WHERE id=".$row['id'];
            $conn->query($query);            
        }
    }
}

$conn->close();
echo "Completed!";
?>