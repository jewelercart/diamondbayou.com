<?php 
$host = 'localhost';  

$user = 'diabayou_diamonds';  

$pass = 'WIk2(;Puh-0~';  

$dbname = 'diabayou_diamonds';  

$conn = mysqli_connect($host, $user, $pass,$dbname);  

if(!$conn){  

  die('Could not connect: '.mysqli_connect_error());  

}


$array = [
    'product_link'=>'https://www.costarimports.com/catalog/costar/r15146/','titles'=>'Floating Diamond Halo Engagement Ring','description'=>'TWT 0.55 CT.','stock'=>'Stock Size: 6Center Stone Not Included','product_detail'=>'Stock Number: R15146, Department: Bridal & Engagement, Type: Engagement Ring, Metals: 14K White Gold, 14K Yellow Gold,Center Stone Weight: 1.50 CT., Center Stone Dimensions: 8.00X6.00 MM, Crown Type: CASTEDHEAD, Default Ring Size:','Price'=>'3,000','Sku'=>'R15146','img1'=>'https://us-east-1.linodeobjects.com/jewelfeed/catalog/items/d3e1d41a-ec05-4d93-8d4d-af19061fd39f.jpg.800x800_q85_background.jpg','img2'=>'https://us-east-1.linodeobjects.com/jewelfeed/catalog/items/a477efed-2ee4-4fae-bc7c-a50554b3fa7c.jpg.800x800_q85_background.jpg','img3'=>'https://us-east-1.linodeobjects.com/jewelfeed/catalog/items/393521c9-9139-4cf5-9b7b-b8eb76b9ae2d.jpg.800x800_q85_background.jpg','img4'=>'https://us-east-1.linodeobjects.com/jewelfeed/catalog/items/e52b2370-1bdf-4655-b173-148d03db7e23.jpg.800x800_q85_background.jpg','img5'=>'https://us-east-1.linodeobjects.com/jewelfeed/catalog/items/5dbb2dfc-f088-459a-8496-3859d82877c5.jpg.800x800_q85_background.jpg','img6'=>'https://us-east-1.linodeobjects.com/jewelfeed/catalog/items/31dbb2ec-5717-4443-884a-72fad5e564b8.jpg.800x800_q85_background.jpg','img7'=>'https://us-east-1.linodeobjects.com/jewelfeed/catalog/items/e43988b8-466b-4130-9ed9-382c67221509.jpg.800x800_q85_background.jpg','img8'=>'https://us-east-1.linodeobjects.com/jewelfeed/catalog/items/656c65d7-5111-4e84-a1a5-0134726b548d.jpg.800x800_q85_background.jpg','img9'=>'https://us-east-1.linodeobjects.com/jewelfeed/catalog/items/ad7af689-5a81-49b1-9666-927bd7c06885.jpg.800x800_q85_background.jpg','img10'=>'https://us-east-1.linodeobjects.com/jewelfeed/catalog/items/0b4a5807-4684-4d88-a71c-b879161f88eb.jpg.800x800_q85_background.jpg','img11'=>'https://us-east-1.linodeobjects.com/jewelfeed/catalog/items/d2266e79-7ef2-4d58-84d3-68a72450dcff.jpg.800x800_q85_background.jpg','img12'=>'https://us-east-1.linodeobjects.com/jewelfeed/catalog/items/a92e7a7f-02bd-4666-95ef-adcdce55395b.jpg.800x800_q85_background.jpg'
];


print_r($array);


?>