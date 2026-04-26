<?php
// example of how to use basic selector to retrieve HTML contents
include('../simple_html_dom.php');
 
// get DOM from URL or file
//$html = file_get_html('http://www.uniquesettings.com/products/engagement_rings?page=2&ref=169');
//$html = file_get_html('http://www.uniquesettings.com/products/');

// find all link
/* foreach($html->find('a') as $e) 
    echo $e->href . '<br>'; */

// find all image
$baseUrl = 'http://www.uniquesettings.com';


//file_get_html('http://www.google.com/')->plaintext;

//$html = file_get_html($baseUrl);
//echo $html->find('#p7menubar li li ', 0)->innertext . '<br>'; // result: "ok"
$a= array();
//foreach($html->find('#menuwrapper  ul') as $ul) {
//    foreach($ul->find('li') as $li)
//        //echo $li->innertext . '<br>';
//		if( $li->innertext == 'Collections' ) {
//			$a=$li;
//		}
//}

$textFound =false;
$mLinks = "";

$html = file_get_html($baseUrl);
foreach($html->find('#menuwrapper ul') as $ul) {
    foreach($ul->find('li') as $li) {
        foreach( $li->find('a') as $link ) {
            if( $link->innertext == 'Collections' ) {
                //$a = $link;
               // echo $link->first_child();
                //echo $link->innertext;echo "\n";
               // print_r($link);
$textFound =true;                

            }
            if( $textFound ) {
                foreach( $li->find('ul') as $innerUl ) {
                    //echo $innerUl->innertext;echo "\n";
                    foreach( $innerUl->find('li') as $innerLi  ) {
//                        echo $innerLi->innertext;echo "\n";
                        $mLinks.=$innerLi->innertext;
                    }
                }     
                $textFound =false;
            }
        //echo $li->innertext . '<br>'."\n";
        }
    }
}
// $mLinks;
$linksList = str_get_html($mLinks);
global $linkArray;
$linkArray =array();
foreach( $linksList->find('a') as $link ) {
    //echo $link->innertext;echo " => ". $link->href ;echo "\n"."<br>";
    if( !( strpos( $link->innertext, 'Wedding' ) ) AND  !( strpos( $link->innertext, 'Bands' ) ) ) {
        $linkArray[] = $link->href;
    }
}
//echo "<pre>";
//print_r($linkArray);
//echo "</pre>";
//
//
//
//$html = file_get_html($baseUrl . $linkArray[0] );
//
//foreach($html->find('.subpagecontent a.productlistitem') as $link) {
//    
//    echo $link->href;echo "<br>";   
//    
//}
global $products;
$products = array();

while( count($linkArray)>1 ) {
    array_pop($linkArray);
}
//print_r($linkArray);die;

//foreach( $linkArray as $key=>$value ) {
//    fetchItems( $baseUrl .$value );
//}
$k=0;
while ($linkArray) {
     fetchItems( $baseUrl .$linkArray[$k] );
    //
     $k=$k+1;
//     echo $k;print_r($linkArray);echo $linkArray[$k];
     if($k==10){break;}
}

print_r($linkArray);
print_r($products);



function fetchItems( $url )
{ global $linkArray;

    $html = file_get_html($url );
        
        foreach($html->find('.subpagecontent a.productlistitem') as $link) {
            //echo $link->href;echo "<br>";
            if( ( strpos( $link->href, "/show/" ) ) ){
                // this is item
               // die('I am Here');
                fetchItemInfo( $baseUrl . $item->href );
                echo "this is product link";echo "<br>";
            } else {
                $linkArray[] = $link->href;
                break;
            }    
        }
        

        
//        foreach($html->find('.subpagecontent a.productlistitem') as $link) {
//
//       // echo $link->href;echo "<br>";   
//        if( ( strpos( $link->href, '/products/show/' ) ) ){
//            // this is item
//        } else {
//            //this is category
//            return fetchItems( $url );
//        }
//    
//    }
    
    
}

function fetchItemInfo( $itemUrl ) {
    global $products;
    $html = file_get_html( $itemUrl );  
    $products[] = $html->find('.subpagecontent .attr_title')->innertext;
    //return $products;
    
}


//print_r($a);


//foreach($html->find('#p7menubar img') as $e) {
/*
?>
<!--<img src="<?php echo $baseUrl.$e->src ; ?>" style="margin:10px;" />-->
<?php

//}    //echo $e->src . '<br>';

// find all image with full tag
/* foreach($html->find('img') as $e)
    echo $e->outertext . '<br>'; */

// find all div tags with id=gbar
/* foreach($html->find('div#gbar') as $e)
    echo $e->innertext . '<br>';

// find all span tags with class=gb1
foreach($html->find('span.gb1') as $e)
    echo $e->outertext . '<br>';

// find all td tags with attribite align=center
foreach($html->find('td[align=center]') as $e)
    echo $e->innertext . '<br>';
    
// extract text from table
echo $html->find('td[align="center"]', 1)->plaintext.'<br><hr>'; */

// extract text from HTML
//echo $html->plaintext;




?>