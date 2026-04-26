<?php
ini_set('max_execution_time', '2700');
ini_set('upload_max_filesize', '20M');
ini_set('post_max_size', '20M');
ini_set('max_file_uploads', '180');

$overwriteFiles = false;
$keepFilesSeperator = "-"; 
$keepFilesAddonType = "random"; 
$keepFilesNumberStart = 1; 
$keepFilesRandomLength = 4; 
$basePath = "/home/goddev/public_html/assets/images/";
$baseUrl = "https://www.godstonediamonds.jbetadev.com/assets/images/";

$funcNum = 1;
$langCode = 'en-gb';
$url = '';
$message = '';
if (isset($_FILES['upload'])) {
	$name = $_FILES['upload']['name'];
    if(!$overwriteFiles) {
        $ext = ".".pathinfo($name, PATHINFO_EXTENSION);
		if(file_exists($basePath.$name)) {
			if($keepFilesAddonType == "number") {
				$operator = $keepFilesNumberStart;
            } else if($keepFilesAddonType == "random") {
				$operator = bin2hex(openssl_random_pseudo_bytes($keepFilesRandomLength/2));
            }
            while(file_exists($basePath.$name.$keepFilesSeperator.$operator)) {
                if($keepFilesAddonType == "number") {
                    $operator++;
                } else if($keepFilesAddonType == "random") {
                    $operator = bin2hex(openssl_random_pseudo_bytes($keepFilesRandomLength/2));
                }
            }
            $name = rtrim($name, $ext).$keepFilesSeperator.$operator.$ext;
        }
    }
    move_uploaded_file($_FILES["upload"]["tmp_name"], $basePath . $name);
    $url = $baseUrl . $name ;
	$returnArr = array("fileName"=>$name, "uploaded"=>1, "url"=>$url);
}else{
	$message = 'No file has been sent';
	$returnArr = array("number"=>203, "message"=>$message);
}

echo json_encode($returnArr);
?>