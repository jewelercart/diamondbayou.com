<?php

//echo "hii";
// ini_set('max_execution_time', '2700');
// error_reporting(0);
$host = 'localhost';  

$user = 'diabayou_diamonds';  

$pass = 'WIk2(;Puh-0~';  

$dbname = 'diabayou_diamonds';  

$conn = mysqli_connect($host, $user, $pass,$dbname);  

if(!$conn){  

  die('Could not connect: '.mysqli_connect_error());  

}

$curl = curl_init();

$post = array(
'stock_id'=>'',
'shape'=>'Round,Radiant,Princess,Pear,Oval,Marquise,Heart,Emerald,Cushion,Asscher,Square Radiant,Trilliant,Cushion Modified,Triangle',
'color'=>'D,E,F,G,H,I,J,K,L,M,N',
'clarity'=>'FL,IF,VVS1,VVS2,VS1,VS2,SI1,SI2,I1,I2',
'carat'=>'0.18-20',
'cut'=>'EX,VG,GD,FR,ID',
'polish'=>'EX,VG,GD,FR',
'symmetry'=>'EX,VG,GD,FR',
'fluorescence'=>'NON,MED,FNT,SLT,STG,VSLT,VST',
'lab'=>'IGI,GIA,HRD,GCAL',
'shade'=>'',
'milky'=>'',
'eye_clean'=>'',
'pricepercts_min'=>'',
'pricepercts_max'=>'',
'totalprice_min'=>'',
'totalprice_max'=>'',
'table_per_from'=>'',
'table_per_to'=>'',
'depth_per_from'=>'',
'depth_per_to'=>'',
'length_min'=>'',
'length_max'=>'',
'width_min'=>'',
'width_max'=>'',
'depth_min'=>'',
'depth_max'=>'',
'image_video'=>'2',
'fancy_color_diamond'=>'YES',
'fancy_color'=>'Yellow,Pink,Purple,Red,Blue,Green,Orange,Brown,Black,Grey',
'fancy_intensity'=>'Faint,Very Light,Light,Fancy,Intense,Vivid,Deep,Dark',
'fancy_overtone'=>'',
'sort_field'=>'totalprice',
'sort_order'=>'desc',
'availability'=>'available,hold,memo',
'currency'=>'USD',
'perpage'=>10000);


curl_setopt_array($curl, array(
	CURLOPT_URL => 'https://integrations.thediamondport.com/feed/naturaldiamond-page',
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_ENCODING => '',
	CURLOPT_MAXREDIRS => 10,
	CURLOPT_TIMEOUT => 0,
	CURLOPT_FOLLOWLOCATION => true,
	CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	CURLOPT_CUSTOMREQUEST => 'POST',
	CURLOPT_POSTFIELDS=>$post,
	CURLOPT_HTTPHEADER => array(
	    'Accept: application/json',
	    'Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIxIiwianRpIjoiOGY1ZmE4NjkyODU5MWI2ZTU2YTgwYzM4M2UxMjNhMGU4OGYxMjVkYmQxZjA5NWQyNDlkY2I1NWJmYmJhZjFjY2UwNDI5Y2IxNGEyOGJhNmUiLCJpYXQiOjE3MTU4Nzg3NDguMDk5ODg1LCJuYmYiOjE3MTU4Nzg3NDguMDk5ODg3LCJleHAiOjE3NDc0MTQ3NDguMDk4NTM1LCJzdWIiOiI0MTQxIiwic2NvcGVzIjpbXX0.1sCIElsNVia2aKCpXtV3XDZLBasRjh4rx-BN88kOh45GsnK4tN3pwXpSgAFyWI6G_DIiCDxzIP3F2-3uRkt6OhZumg-ne7wk88nq2yTNFCH-dtGY4NO5VMXh2wxzGte4o_wFEcHIETEnlCwiUHZREFl3llziGX1yBycSHpKNu_MahtdrOZMeJIG8GiXfQeQScmh8-HgShyOhBgClLG30qww-0AXHtxlZjSmu2XYCUNwyCC5dYG6gveyZJeook0xVwlbVhWHYkDjrDOIaRtDyxShSti_Kn3lRjUn0wUJ_Jg7e_DeJjtCZS1UjQaayJ0pHx16UdeLMxNEDl-UajqIbqkFc0tPfataGapkfNsEp5wbq8Pm6twvQVE9Ab09Iiaj50hlDhkrmgN7AEvfve-4wmkMqURvakikjhDkKunhO0prTNpbGvSLGfgK9QhtR-1G6KpJH8AcjZgh6Mj9T8cFNmIdsPfOvCjFPh65N_DmolsFgo3W8hdygRm9EMi_AAOAAxLaok9ZuD5dooxuKG_qCNaBOtBZwXiVsLZbcnWHjfibvfn8ojR5vFDhMC5Yu5DjCTeNqyjLlaSqoXPqx42IkxMyyfcEgo6BA3ya9OHAHubSoLxAErPdEqbSu7hPO73dlSClxuIi-fzMZQZE9ZAeKaXYWUDybQITyYtKQC3Qg6YQ',
	),
));
$response = curl_exec($curl);

curl_close($curl);
$res = json_decode($response);

$res1=json_decode(json_encode($res), true);
echo "<pre>";
print_r($res1);


$deleterecords = "TRUNCATE TABLE dev_color_natural_diamonds"; //empty the table of its current records
mysqli_query( $conn, $deleterecords );

foreach($res1['data'] as $key=>$value){
    echo $sql = 'INSERT INTO `dev_color_natural_diamonds`(`supplier_name`, `availability`, `tdp_supplier_ref`, `stock_id`, `shape`, `carat`, `color`, `fancy_color`, `fancy_intensity`, `fancy_overtone`, `clarity`, `cut`, `polish`, `symmetry`, `fluorescence`, `lab`, `certificate_no`, `certificate_link`, `width`, `length`, `depth`, `depth_per`, `table_per`, `crownangle`, `crownheight`, `pavilionheight`, `pavilionangle`, `price_per_cts`, `total_price`, `shade`, `milky`, `eye_clean`, `country`, `culet`, `girdle`, `girdle_condition`, `key_to_symbol`, `ratio`, `image`, `actual_image`, `video`, `heart_image`, `arrow_image`, `asset_image`, `treatment`, `returnable`,`diamond_type`) VALUES ("'.$value['SUPPLIER_NAME'].'","'.$value['AVAILABILITY'].'","'.$value['TDP_SUPPLIER_REF'].'","'.$value['STOCK_ID'].'","'.$value['SHAPE'].'","'.$value['CARAT'].'","'.$value['COLOR'].'","'.$value['FANCY_COLOR'].'","'.$value['FANCY_INTENSITY'].'","'.$value['FANCY_OVERTONE'].'","'.$value['CLARITY'].'","'.$value['CUT'].'","'.$value['POLISH'].'","'.$value['SYMMETRY'].'","'.$value['FLUORESCENCE'].'","'.$value['LAB'].'","'.$value['CERTIFICATE_NO'].'","'.$value['CERTIFICATE_LINK'].'","'.$value['WIDTH'].'","'.$value['LENGTH'].'","'.$value['DEPTH'].'","'.$value['DEPTH_PER'].'","'.$value['TABLE_PER'].'","'.$value['CROWNANGLE'].'","'.$value['CROWNHEIGHT'].'","'.$value['PAVILIONHEIGHT'].'","'.$value['PAVILIONANGLE'].'","'.$value['PRICE_PER_CTS'].'","'.$value['TOTAL_PRICE'].'","'.$value['SHADE'].'","'.$value['MILKY'].'","'.$value['EYE_CLEAN'].'","'.$value['COUNTRY'].'","'.$value['CULET'].'","'.$value['GIRDLE'].'","'.$value['GIRDLE_CONDITION'].'","'.$value['KEY_TO_SYMBOL'].'","'.$value['RATIO'].'","'.$value['IMAGE'].'","'.$value['ACTUAL_IMAGE'].'","'.$value['VIDEO'].'","'.$value['HEART_IMAGE'].'","'.$value['ARROW_IMAGE'].'","'.$value['ASSET_IMAGE'].'","'.$value['TREATMENT'].'","'.$value['RETURNABLE'].'","dbnd")';
        //echo "<br>";
        if(mysqli_query($conn, $sql)){  

         //echo "Record inserted successfully";  
        
        }else{  
        
        //echo "Could not insert record: ". mysqli_error($conn);  
        
        } 

}








?>