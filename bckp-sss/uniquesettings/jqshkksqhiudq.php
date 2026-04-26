<?php
    set_time_limit(20000);
    include('simple_html_dom.php');

    mkdir('images');

    function OpenCon() {
        $dbhost = "168.119.4.62";
        $dbuser = "demo1_n";
        $dbpass = "G5?=sDFmy&D0";
        $db = "demo1_uniquedatabase";
        $conn = new mysqli($dbhost, $dbuser, $dbpass,$db);// or die("Connect failed: %s\n". $conn -> error);

        return $conn;
    }
 
    function CloseCon($conn) {
        $conn -> close();
    }

    $conn = OpenCon();


    function Prices($id_item, $arr, $config, $sku) {
        global $conn;
        $url = 'https://www.uniquesettings.com/ItemView/FindItemCode';
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        $payload = json_encode($arr);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
        $output = curl_exec($ch);
        $json_page = json_decode($output, true);
        $stoneColorQuality = $json_page['StoneColorClarity'];
        $gramWeight = $json_page['GramWeight'];
        $finalPrice = $json_page['FinalPrice'];
        $sql = "INSERT INTO price VALUES($config, $id_item, '$sku', '$stoneColorQuality', '$gramWeight', '$finalPrice')";
        mysqli_query($conn, $sql);
    }

    function DownloadImages($name, $rotate) {
        if (!is_dir("images/$name")) {
            mkdir("images/$name");

            $all_sides = array("TOP", "ANGLE", "SIDE");
            $colors = array('W', 'Y', 'P');
            foreach($colors as &$color) {
                foreach($all_sides as &$side) {
                    $url = "https://www.uniquesettings.com/Images/Catalog/$name-$color-$side.jpg";
                    $ch = curl_init($url);
                    $fp = fopen("images/$name/$side-$color.jpg", 'wb');
                    curl_setopt($ch, CURLOPT_FILE, $fp);
                    curl_setopt($ch, CURLOPT_HEADER, 0);
                    curl_exec($ch);
                    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    curl_close($ch);
                    fclose($fp);
                    if ($httpcode != 200) {
                        unlink("images/$name/$side-$color.jpg");
                    }
                }
            }

            if ($rotate) {
                $colors = array('W', 'Y', 'R');
                foreach($colors as &$color) {
                    mkdir("images/$name/360-$color");
                    for ($i=1; $i<=360; $i++) {
                        $nb = sprintf("%03d", $i);
                        $url = "https://www.uniquesettings.com/Images/360images/$name-$color-$nb.jpg";
                        $ch = curl_init($url);
                        $fp = fopen("images/$name/360-$color/$nb.jpg", 'wb');
                        curl_setopt($ch, CURLOPT_FILE, $fp);
                        curl_setopt($ch, CURLOPT_HEADER, 0);
                        curl_exec($ch);
                        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                        curl_close($ch);
                        fclose($fp);
                        if ($httpcode != 200) {
                            unlink("images/$name/360-$color/$nb.jpg");
                        }
                    }
                }
            }
        }
    }

    function ScrapItem($id, $sku) {
        global $conn;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://www.uniquesettings.com/ItemView?sku=$sku");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $output = curl_exec($ch);
        curl_close($ch); 
        $html = str_get_html($output);
        $availableRingSize = $html->find('input[id=InsideCode]')[0]->value;
        $recommendedDiamondShapes = $html->find('input[id=sRecommendeddiamondShapes]')[0]->value;
        $sideStoneTotalWeight = $html->find('input[id=CaratTotalWeight]')[0]->value;
        $numberOfSidestones = $html->find('input[id=NumberofSidestones]')[0]->value;
        $suppliedSideStones = $html->find('textarea[id=Diamonds]')[0]->innertext;
        $additionalStones = $html->find('textarea[id=AdditionalStones]')[0]->innertext;
        $headWidth = $html->find('input[id=HeadWidthCode]')[0]->value;
        $topWidth = $html->find('input[id=TopWidthCode]')[0]->value;
        $bottomWidth = $html->find('input[id=BottomWidthCode]')[0]->value;
        $topHeight = $html->find('input[id=TopHeightCode]')[0]->value;
        $bottomHeight = $html->find('input[id=BottomHeightCode]')[0]->value;
        $sql = "INSERT INTO item_basic VALUES ($id, '$availableRingSize', '$recommendedDiamondShapes', '$sideStoneTotalWeight', '$numberOfSidestones', '$suppliedSideStones', '$additionalStones', '$headWidth', '$topWidth', '$bottomWidth', '$topHeight', '$bottomHeight');";
        mysqli_query($conn, $sql);
        mysqli_query($conn, "DELETE FROM price WHERE id_item=$id");

        $data1 = $html->find('input[id=ItemStyleCode]')[0]->value;
        $data2 = array('c6e40aa5-e32c-459c-9035-b3190e3b43f6', 'c43bc675-f2d1-4c03-8955-2b41df49b589', '7a138edd-6772-4113-8e35-1682ac84fb2c', 'a3a07c7f-e640-4c76-8751-0e798b26fbcf');
        $data3 = 'ed8c5cde-3fa7-4477-b385-be660f7c0c11';
        $data4 = array('1', '2', '3');
        $data5 = 'd40321d8-385b-4ed8-8b71-66aec477ddc4';
        $data6 = '1ebabae4-dbdc-4f9c-82d8-b258e0ad9f9c';
        $data7 = array('0dbcd541-9d10-4c31-9445-bad36ce0be3f', '81efc592-0813-4859-b74f-c820abfc2fd2');
        $data8 = '1';
        $data9 = array('WHITE GOLD', 'YELLOW GOLD', 'PINK GOLD', 'TWO-TONE', 'TRI-COLOR');
        $data10 = 'False';
        $config = 1;
        for($i=0; $i<4; $i++) {
            $data_array = array();
            $data_array['Data1'] = $data1;
            $data_array['Data3'] = $data3;
            $data_array['Data5'] = $data5;
            $data_array['Data6'] = $data6;
            $data_array['Data8'] = $data8;
            $data_array['Data10'] = $data10;

            $data_array['Data2'] = $data2[$i];
            if ($i < 2) {
                for($j=0; $j<5; $j++) {
                    $data_array['Data9'] = $data9[$j];
                    for ($k=0; $k<3; $k++) {
                        $data_array['Data4'] = $data4[$k];
                        if ($k < 2) {
                            $data_array['Data7'] = '';
                            Prices($id, $data_array, $config, $sku);
                            $config += 1;
                        } else {
                            for($l=0; $l<2; $l++) {
                                $data_array['Data7'] = $data7[$l];
                                Prices($id, $data_array, $config, $sku);
                                $config += 1;
                            }
                        }
                    }
                }
            } else {
                $data_array['Data9'] = '';
                for ($k=0; $k<3; $k++) {
                    $data_array['Data4'] = $data4[$k];
                    if ($k < 2) {
                        $data_array['Data7'] = '';
                        Prices($id, $data_array, $config, $sku);
                        $config += 1;
                    } else {
                        for($l=0; $l<2; $l++) {
                            $data_array['Data7'] = $data7[$l];
                            Prices($id, $data_array, $config, $sku);
                            $config += 1;
                        }
                    }
                }
            }
        }

        $name = str_replace('-W-TOP.jpg', '', explode('/', $html->find('img[id=IDImageMain]')[0]->src)[3]);
        $rotate = count($html->find('a[id=IDRotatingImage]'));
        DownloadImages($name, $rotate);
    }

    function ScrapPages($idSubCategory) {
        global $conn;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://www.uniquesettings.com/shopdisplayproducts.asp?id=$idSubCategory");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $output = curl_exec($ch);
        curl_close($ch); 
        $html = str_get_html($output);
        $ret = $html->find('.nailthumbva');
        $nb_pages = count($html->find('li[class=page-item]'));
        foreach ($ret as &$value) {
            $html = str_get_html($value);
            $e = $html->find('a')[0];
            $href = $e->href;
            $data = explode('&', explode('?', $href)[1]);
            $id = explode('=', $data[0])[1];
            $product = explode('=', $data[1])[1];
            $sku = explode('=', $data[2])[1];
            $sql = 'INSERT INTO product VALUES ("'.$id.'", "'.$product.'", "'.$sku.'", "'.$idSubCategory.'");';
            mysqli_query($conn, $sql);
            ScrapItem($id, $sku);
        }

        for($i = 2; $i<$nb_pages; $i++) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://www.uniquesettings.com/shopdisplayproducts.asp?id=$idSubCategory&page=$i");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            $output = curl_exec($ch);
            curl_close($ch); 
            $html = str_get_html($output);
            $ret = $html->find('.nailthumbva');
            foreach ($ret as &$value) {
                $html = str_get_html($value);
                $e = $html->find('a')[0];
                $href = $e->href;
                $data = explode('&', explode('?', $href)[1]);
                $id = explode('=', $data[0])[1];
                $product = explode('=', $data[1])[1];
                $sku = explode('=', $data[2])[1];
                $sql = 'INSERT INTO product VALUES ("'.$id.'", "'.$product.'", "'.$sku.'", "'.$idSubCategory.'");';
                mysqli_query($conn, $sql);
                ScrapItem($id, $sku);
            }
        }
    }

    function ScrapSubCategories($idCategory) {
        global $conn;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://www.uniquesettings.com/shopdisplaycategories.asp?id=$idCategory");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $output = curl_exec($ch);
        curl_close($ch); 
        $html = str_get_html($output);
        $ret = $html->find('.cattitle');
        foreach ($ret as &$value) {
            $html = str_get_html($value);
            $e = $html->find('a')[0];
            $href = $e->href;
            $data = explode('&amp;', explode('?', $href)[1]);
            $id = explode('=', $data[0])[1];
            $name = str_replace('%27', "'", str_replace('+', ' ', explode('=', $data[1])[1]));
            $sql = 'INSERT INTO sub_category VALUES ("'.$id.'", "'.$name.'", "'.$idCategory.'");';
            mysqli_query($conn, $sql);
            ScrapPages($id);
        }
    }

    function ScrapCategories() {
        global $conn;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://www.uniquesettings.com/shopdisplaycategories.asp");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $output = curl_exec($ch);
        curl_close($ch); 
        $html = str_get_html($output);
        $ret = $html->find('.cattitle');
        foreach ($ret as &$value) {
            $html = str_get_html($value);
            $e = $html->find('a')[0];
            $href = $e->href;
            $data = explode('&amp;', explode('?', $href)[1]);
            $id = explode('=', $data[0])[1];
            $name = str_replace('%27', "'", str_replace('+', ' ', explode('=', $data[1])[1]));
            $sql = 'INSERT INTO category VALUES ("'.$id.'", "'.$name.'");';
            mysqli_query($conn, $sql);
            //ScrapSubCategories($id);
        }
        $cats = array('3042', '3000', '3149', '3148', '3085', '2942', '2932', '2886', '2946', '3230', '2955');
        foreach ($cats as &$cat) {
            ScrapSubCategories($cat);
        }
    }

    function ScrapMain() {
        ScrapCategories();
    }
    echo "Started<br>";
    ScrapMain();
    CloseCon($conn);
    echo "finished";
