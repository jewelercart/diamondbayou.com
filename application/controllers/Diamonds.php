<?php  
defined('BASEPATH') OR exit('No direct script access allowed');
class Diamonds extends CI_Controller {
	public $sign_upform = '';
	function __construct() {
	     
	    
		parent::__construct();
		header('Access-Control-Allow-Origin: *');
    header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
		$this->sign_upform = signup_form();
		$this->load->helper('diamond_section');
		$this->load->model('Commonmodel');
		$this->load->model('Diamondmodel');
		$this->load->model('Catemodel');
		$this->load->model('Jewelleriesmodel');
		$this->load->model('Sitepaging');
		$this->load->model('Adminmodel');
		$this->load->model('Cartmodel');
		$this->load->model('Wishlistmodel');
		$this->load->model('Qualitymodel');
		$this->load->model('Catemodel');
		$this->load->model('Jewelrymodel');
		
	    $this->load->library('pagination');
		$this->session->unset_userdata('whsale_section');
	
	}
    	function index() {
    	    
    	  
        $data['top_bar_option']             = 1;
        $data['bottom_bar_option']          = 1;
        $data['image_background_option']    = 1;
		$data['page'] = 'home';
		$this->load->model('Coverpagemodel');
		$data['get_overnight_categories']=$this->Coverpagemodel->get_overnight_categories();
		$data['content'] = $this->Coverpagemodel->make_content_page_return('home');
		
		
		$data ['loginlink'] = $this->User->loginhtml();
	
        // $output = $this->load->view($this->config->item('template') . 'header_demo', $data, true);
        $output	.= $this->load->view('cover_pages/copy', $data, true);
        // $output .= $this->load->view($this->config->item('template') . 'footer_demo', $data, true);
        $this->output->set_output($output);
		$this->output->cache(5);
    }
    
    function about() {
        
          $data['top_bar_option']             = 1;
        $data['bottom_bar_option']          = 1;
        $data['image_background_option']    = 1;
		$data['page'] = 'about';
		
	    $output	.= $this->load->view('cover_pages/copy', $data, true);
        $this->output->set_output($output);
		$this->output->cache(5);
		
        
    }
    
    function index_new_view() {
        $data['top_bar_option']             = 1;
        $data['bottom_bar_option']          = 1;
        $data['image_background_option']    = 1;
		$data['page'] = 'home';
		$this->load->model('Coverpagemodel');
		$data['get_overnight_categories']=$this->Coverpagemodel->get_overnight_categories();
		$data['content'] = $this->Coverpagemodel->make_content_page_return('home');
		
		
		$data ['loginlink'] = $this->User->loginhtml();
		$allitems = $this->Cartmodel->getitemsbysessionid();
        $data['mycartitems'] = $allitems;
		if($this->session->isLoggedin()){	
			//echo $this->session->userdata('user')->id;
			$wishlist_record = $this->Wishlistmodel->getWishListRecord();
			
			if(count($wishlist_record) > 0) {
				$vwishList	=	'';
					foreach($wishlist_record as $rowishlist) {
						if( $rowishlist['addoption'] == 'stullerings' ) {
							$stuller = $this->Qualitymodel->stullerRingsDetail( $rowishlist['lot'] );
							$seting_type = $stuller['Description'];
							$productID   = $stuller['Sku'];
							$prodPrice   = $stuller['Price'];
							$prodLink = SITE_URL.'qualitystuller/stullerringsdetail/'.$rowishlist['lot'].'?cate=1';
						}elseif($rowishlist['addoption'] == 'qualityrings'){
							$quality = $this->Qualitymodel->qualityProductDetail($rowishlist['lot']);
							$seting_type = $quality['title'];
							$productID   = $quality['style'];
							$prodPrice   = _nf($quality['price'],2);
							$prodLink = SITE_URL.'qualitygold/quality_detail/'.$rowishlist['lot'];
						}elseif($rowishlist['addoption'] == 'addjewelry') {
							$rowrings = $this->Catemodel->getRingsDetailViaId($rowishlist['lot'], '', '');
							$seting_type = $rowrings['category_name'];
							$productID   = $rowrings['style_group'];
							$prodPrice   = _nf($rowrings['priceRetail'],2);
							$prodLink = SITE_URL.'site/engagementRingDetail/'.$rowrings['catid'].'/'.$rowrings['ring_id'];
						} elseif($rowishlist['addoption'] == 'addwatch') {
							$rowrings = $this->Jewelrymodel->getWatchByStock($rowishlist['lot']);
							$seting_type = $rowrings['productName'].' '.getWatchIdType($rowrings['id_type']).' '.$rowrings['case_diameter'];
							$productID   = $rowrings['upc'];
							$prodPrice   = _nf($rowrings['price1'],2);
							$prodLink = SITE_URL.'watches/watches_detail/'.$rowrings['productID'];
						} else {
							$rapnet = $this->Diamondmodel->getDetailsByLot($rowishlist['lot']);
							$seting_type = 'This -cut '.$rapnet['cut'].', '.$rapnet['color'].'-color and '.$rapnet['clarity'].'-clarity diamond comes accompanied by a diamond grading report from the '.$rapnet['Cert'].'.';
							$productID   = $rapnet['Stock_n'];
							$prodPrice   = _nf($rapnet['price'],2);
							$prodLink = SITE_URL.'diamonds/diamond_detail/'.$rowishlist['lot'].'/'.$rowishlist['addoption'].'/'.$rowishlist['cateid'];
						}
						$vwishList .= '<div class="row">
                            <div class="col-md-7" style="text-align:left !important;">
                            	<a href="'.$prodLink.'">'.substr($seting_type,0,15).'</a>
                            </div>
                            
                            <div class="col-md-5 text-warning text-end" style="font-size:14px;text-align:right;">
                            	&#36; '.$prodPrice.'
                            </div>
                        </div>
                        <hr />';
						
						
					}
				}
			
			$data['wishlist_record'] = $vwishList;
		}else{
			$data['wishlist_record'] = '';
		}
		//print_r($data['mycartitems']);
        // $output = $this->load->view($this->config->item('template') . 'header_demo', $data, true);
        $output	.= $this->load->view('cover_pages/copy_new_view', $data, true);
        // $output .= $this->load->view($this->config->item('template') . 'footer_demo', $data, true);
        $this->output->set_output($output);
		$this->output->cache(5);
    }
    
    
    
	function index112() {
        $data['top_bar_option']             = 1;
        $data['bottom_bar_option']          = 1;
        $data['image_background_option']    = 1;
		$data['page'] = 'home';
		$this->load->model('Coverpagemodel');
		$data['content'] = $this->Coverpagemodel->make_content_page_return('home');
		
		
		$data ['loginlink'] = $this->User->loginhtml();
	
        $output = $this->load->view($this->config->item('template') . 'header_demo', $data, true);
        $output	.= $this->load->view('cover_pages/home_cover', $data, true);
        $output .= $this->load->view($this->config->item('template') . 'footer_demo', $data, true);
        $this->output->set_output($output);
		$this->output->cache(5);
    }
	function test() {
        $data['top_bar_option']             = 1;
        $data['bottom_bar_option']          = 1;
        $data['image_background_option']    = 1;
		$data['page'] = 'home';
		$this->load->model('Coverpagemodel');
		$data['content'] = $this->Coverpagemodel->make_content_page_return('home');
		
		
		$data ['loginlink'] = $this->User->loginhtml();
	
        // $output = $this->load->view($this->config->item('template') . 'header_demo', $data, true);
        $output	.= $this->load->view('cover_pages/test', $data, true);
        // $output .= $this->load->view($this->config->item('template') . 'footer_demo', $data, true);
        $this->output->set_output($output);
		$this->output->cache(5);
    }
    
    	function copy() {
        $data['top_bar_option']             = 1;
        $data['bottom_bar_option']          = 1;
        $data['image_background_option']    = 1;
		$data['page'] = 'home';
		$this->load->model('Coverpagemodel');
		$data['content'] = $this->Coverpagemodel->make_content_page_return('home');
		
		
		$data ['loginlink'] = $this->User->loginhtml();
	
        // $output = $this->load->view($this->config->item('template') . 'header_demo', $data, true);
        $output	.= $this->load->view('cover_pages/copy', $data, true);
        // $output .= $this->load->view($this->config->item('template') . 'footer_demo', $data, true);
        $this->output->set_output($output);
		$this->output->cache(5);
    }
    
    
	function new_home_page() {
		$data = $this->getCommonData();
        reset_diamond_filters();
        $data['title'] = "Diamond Engagement & Wedding Rings";
        $output = $this->load->view('diamond/heart_home_page', $data, true);
        $this->output($output, $data, true);
		$this->output->cache(60);
	}
	function diamonds_search($page_name='',$page2='') {
	    if($page_name == ''){
			$data['diamond_page_name'] = 'clarity-enhanced-diamonds';
        }else{
			$data['diamond_page_name'] = $page_name;
        }
        $data['title'] = "Diamond Engagement & Wedding Rings";
		if($page_name == 'asscher-ldcut' || $page_name == 'cushion-ldcut' || $page_name == 'emerald-ldcut' || $page_name == 'heart-ldshaped' || $page_name == 'marquise-ldcut' || $page_name == 'oval-ldcut' || $page_name == 'pear-ldshaped' || $page_name == 'radiant-ldcut' || $page_name == 'round-ldcut' || $page_name == 'princess-ldcut'){
			$output = $this->load->view('diamond/lab_diamonds_search', $data, true);
		}else{
			
			$output = $this->load->view('diamond/diamonds_search', $data, true);
		}
        $this->output($output, $data, true);
		$this->output->cache(120);
    }
    
    function jwellery1_search($page_name='',$page2='') {
		if($page_name == ''){
			$data['diamond_page_name'] = 'clarity-enhanced-diamonds';
        }else{
			$data['diamond_page_name'] = $page_name;
        }
        $data['title'] = "Diamond Engagement & Wedding Rings";
        
        
        
		if($page_name == 'asscher-ldcut' || $page_name == 'cushion-ldcut' || $page_name == 'emerald-ldcut' || $page_name == 'heart-ldshaped' || $page_name == 'marquise-ldcut' || $page_name == 'oval-ldcut' || $page_name == 'pear-ldshaped' || $page_name == 'radiant-ldcut' || $page_name == 'round-ldcut' || $page_name == 'princess-ldcut'){
			
			$output = $this->load->view('diamond/jwellery1_search', $data, true);
		}else{
			$output = $this->load->view('diamond/jwellery1_search', $data, true);
		}
        $this->output($output, $data, true);
		$this->output->cache(120);
    }
    
    
    function jwellery_women($page_name='',$page2='') {
		if($page_name == ''){
			$data['diamond_page_name'] = 'clarity-enhanced-diamonds';
        }else{
			$data['diamond_page_name'] = $page_name;
        }
        $data['title'] = "Diamond Engagement & Wedding Rings";
        
        
        
		if($page_name == 'asscher-ldcut' || $page_name == 'cushion-ldcut' || $page_name == 'emerald-ldcut' || $page_name == 'heart-ldshaped' || $page_name == 'marquise-ldcut' || $page_name == 'oval-ldcut' || $page_name == 'pear-ldshaped' || $page_name == 'radiant-ldcut' || $page_name == 'round-ldcut' || $page_name == 'princess-ldcut'){
			
			$output = $this->load->view('diamond/jwellery_women', $data, true);
		}else{
			$output = $this->load->view('diamond/jwellery_women', $data, true);
		}
        $this->output($output, $data, true);
		$this->output->cache(120);
    }
    
    function jwellery_men($page_name='',$page2='') {
		if($page_name == ''){
			$data['diamond_page_name'] = 'clarity-enhanced-diamonds';
        }else{
			$data['diamond_page_name'] = $page_name;
        }
        $data['title'] = "Men's Jewelry | Diamond Bayou";
        
        
        
		if($page_name == 'asscher-ldcut' || $page_name == 'cushion-ldcut' || $page_name == 'emerald-ldcut' || $page_name == 'heart-ldshaped' || $page_name == 'marquise-ldcut' || $page_name == 'oval-ldcut' || $page_name == 'pear-ldshaped' || $page_name == 'radiant-ldcut' || $page_name == 'round-ldcut' || $page_name == 'princess-ldcut'){
			
			$output = $this->load->view('diamond/jwellery_men', $data, true);
		}else{
			$output = $this->load->view('diamond/jwellery_men', $data, true);
		}
        $this->updated_output($output, $data, true);
		$this->output->cache(120);
    }
    
    
    function jwellery_search_pecision($page_name='',$page2='') {
		if($page_name == ''){
			$data['diamond_page_name'] = 'clarity-enhanced-diamonds';
        }else{
			$data['diamond_page_name'] = $page_name;
        }
        $data['title'] = "Diamond Engagement & Wedding Rings";
        
        
        
		if($page_name == 'asscher-ldcut' || $page_name == 'cushion-ldcut' || $page_name == 'emerald-ldcut' || $page_name == 'heart-ldshaped' || $page_name == 'marquise-ldcut' || $page_name == 'oval-ldcut' || $page_name == 'pear-ldshaped' || $page_name == 'radiant-ldcut' || $page_name == 'round-ldcut' || $page_name == 'princess-ldcut'){
			
			$output = $this->load->view('diamond/jwellery_search_pecision', $data, true);
		}else{
			$output = $this->load->view('diamond/jwellery_search_pecision', $data, true);
		}
        $this->output($output, $data, true);
		$this->output->cache(120);
		
    }
    
    
    function jwellery_search_realtime($page_name=''){
        
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start']; 
		}else{
			$limit  = 21;
			$offset = 0;
		}
		
		
// 		$query = "SELECT * FROM jwellery";
// 		$get_data =  $this->Diamondmodel->query($query);
		
// 		foreach($get_data as $key=>$value){
// 		    $get_exact_price = explode('$',$value['Price']);
// 		    $this->Diamondmodel->update('jwellery',['id'=>$value['id']],['price'=>$get_exact_price[1]]);
// 		}
		
		
// 		//print_r($_POST);
		
// 		exit();
        $where_diamonds =  array('Price >=' => 1);
        
        if($_POST['amount_min']!='' && $_POST['amount_max']!=''){
            
            if($_POST['amount_max'] == '9999'){
                $where_diamonds = array('Price >=' => $_POST['amount_min'],'Price<='=>999999999);
                
            }else{
                $where_diamonds = array('Price >=' => $_POST['amount_min'],'Price<='=>$_POST['amount_max']);
            }
        }
        
// 		$sqlClr = "SELECT shape FROM dev_index_gemstones WHERE fcolor_value = '' AND shape != '' GROUP BY shape ORDER BY shape";
// 		$queryClr = $this->db->query($sqlClr);
// 		$resultClr = $queryClr->result_array();
		$wherein1 = array();
// 		foreach($resultClr as $colr){
// 			$shp = str_replace(' ', '_', $colr['shape']);
// 			if(isset($_POST['shape_'.$shp]) AND !empty($_POST['shape_'.$shp])){
// 				$wherein1[] = str_replace('_', ' ', $_POST['shape_'.$shp]);
// 			}
// 		}
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('skus LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'price';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'Price';
			$sortby = 'ASC';
		}else{
			$sort = 'Price';
			$sortby = 'DESC';
		}
        $get_toal_data =  $this->Diamondmodel->count_gemstones_table2($where_diamonds, $wherein1, 'jwellery');
        
		$get_diamond_list =  $this->Diamondmodel->getdata_gemstones2('jwellery', $where_diamonds, $wherein1, $limit, $offset, $sort, $sortby);
		
		$nameArr = array();
        $row2 = array('lot' => '');
        foreach($get_diamond_list as $diamonds){
			if($diamonds['img1'] != ''){
				$view_shapeimage = $diamonds['img1'];
				$diamond_shape      = $diamonds['shape'];
			}else{
				if($diamonds['shape'] == 'Round'){
					$view_shapeimage = "". SITE_URL ."resize.php/actual-dime.jpg?width=240&height=183&image=/images/shapes_images/actual-dime.jpg";
					$diamond_shape      = 'Round';
				}else if($diamonds['shape'] == 'Princess'){
					$view_shapeimage = "". SITE_URL ."resize.php/princess.jpg?width=240&height=183&image=/images/shapes_images/princess.jpg";
					$diamond_shape      = 'Princess';
				}else if($diamonds['shape'] == 'Cushion'){
					$view_shapeimage = "". SITE_URL ."resize.php/cushion_cut_diamond.jpg?width=240&height=183&image=/images/shapes_images/cushion_cut_diamond.jpg";
					$diamond_shape      = 'Cushion';
				}else if($diamonds['shape'] == 'Radiant'){
					$view_shapeimage = "". SITE_URL ."resize.php/radiant.jpg?width=240&height=183&image=/images/shapes_images/radiant.jpg";
					$diamond_shape      = 'Radiant';
				}else if($diamonds['shape'] == 'Emerald'){
					$view_shapeimage = "". SITE_URL ."resize.php/emerald.jpg?width=240&height=183&image=/images/shapes_images/emerald.jpg";
					$diamond_shape      = 'Emerald';
				}else if($diamonds['shape'] == 'Pear'){
					$view_shapeimage = "". SITE_URL ."resize.php/pear.jpg?width=240&height=183&image=/images/shapes_images/pear.jpg";
					$diamond_shape      = 'Pear';
				}else if($diamonds['shape'] == 'Oval'){
					$view_shapeimage = "". SITE_URL ."resize.php/oval.jpg?width=240&height=183&image=/images/shapes_images/oval.jpg";
					$diamond_shape      = 'Oval';
				}else if($diamonds['shape'] == 'Asscher'){
					$view_shapeimage = "". SITE_URL ."resize.php/asscher.jpg?width=240&height=183&image=/images/shapes_images/asscher.jpg";
					$diamond_shape      = 'Asscher';
				}else if($diamonds['shape'] == 'Marquise'){
					$view_shapeimage = "". SITE_URL ."resize.php/marquise.jpg?width=240&height=183&image=/images/shapes_images/marquise.jpg";
					$diamond_shape      = 'Marquise';
				}else if($diamonds['shape'] == 'Heart'){
					$view_shapeimage = "". SITE_URL ."resize.php/heart.jpg?width=240&height=183&image=/images/shapes_images/heart.jpg";
					$diamond_shape      = 'Heart';
				}else{
					$view_shapeimage = "". SITE_URL ."resize.php/dm_noimage.jpg?width=240&height=183&image=/img/diamond_shapes/dm_noimage.jpg";
					$diamond_shape      = '';
				}
			}
			$crts = !empty($diamonds['carat'])?$diamonds['carat']:'0.00';
            $make_html	= '<div class="diamond_result_content">
				<div class="col-sm-12 hover-jewelery-img-area" id="hover'.$diamonds['id'].'">
					<a href="'.SITE_URL.'selection/jwellery1_detail/'.$diamonds['skus'].'/false">
						<img src="'.$view_shapeimage.'" alt="'.$diamonds['Skus'].' Gemstone" class="detl-img1" />
						<img src="'.$view_shapeimage.'" alt="'.$diamonds['Skus'].' Gemstone" class="detl-img2" />
					</a>
				</div>
				<script>
				$(document).ready(function() {
					$("#hover'.$diamonds['id'].'").on("mouseenter", function() {
						$("#hover'.$diamonds['id'].' img.detl-img2").css("display", "inline-block");
						$("#hover'.$diamonds['id'].' img.detl-img1").css("display", "none");
					}).on("mouseleave", function() {
						$("#hover'.$diamonds['id'].' img.detl-img1").css("display", "inherit");
						$("#hover'.$diamonds['id'].' img.detl-img2").css("display", "none");
					});
				});
				</script>
				<div class="col-sm-12" style="padding:0px 10px;text-align:center;">
					<div style="line-height: 16px;"><a href="'.SITE_URL.'selection/jwellery1_detail/'.$diamonds['Skus'].'/false" style="color: #0a2b49;"><b>'.$diamonds['Titles'].'</b></a></div>
					<div style="line-height: 16px;">';
				// 		if($diamonds['cut'] != ''){
				// 			$nameArr[] = $diamonds['cut'];
				// 		}
				// 		if($diamonds['clarity'] != ''){
				// 			$nameArr[] = $diamonds['clarity'];
				// 		}
				// 		if($diamonds['color'] != ''){
				// 			$nameArr[] = $diamonds['color'];
				// 		}
				// 		if(!empty($nameArr)){
				// 			$make_html	.= implode(", ",$nameArr);
				// 		}
					$make_html	.= '</div>
					<div style="line-height: 16px;"><b>SKU:</b> <a href="'.SITE_URL.'selection/jwellery1_detail/'.$diamonds['Skus'].'/false" style="color: #0a2b49;"> '.$diamonds['Skus'].'</a></div>
					<div class="add_tocart_btn">
						<span class="main_item_price">$'.($diamonds['Price']).'</span>
						<span><a href="'.SITE_URL.'selection/jwellery1_detail/'.$diamonds['Skus'].'/false" class="addToCartBtn">View Details</a></span>
					</div>
					<div class="clear"></div>
				</div>
				<div class="clear"></div>
			</div>';
			$make_array  = array(
				'0'	=> $make_html
			); 
			$data[] = $make_array;
			$nameArr = array();
        }
		$json_data = array(
			"draw"            => isset($params['draw'])?intval($params['draw']):'',
			"recordsTotal"    => intval($get_toal_data),
			"recordsFiltered" => intval($get_toal_data),
			"data"            => $data
		);
	    echo json_encode($json_data);
    }
    
    
    function jwellery_search_realtime1($page_name=''){
        
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start']; 
		}else{
			$limit  = 21;
			$offset = 0;
		}
		
		
// 		$query = "SELECT * FROM jwellery";
// 		$get_data =  $this->Diamondmodel->query($query);
		
// 		foreach($get_data as $key=>$value){
// 		    $get_exact_price = explode('$',$value['Price']);
// 		    $this->Diamondmodel->update('jwellery',['id'=>$value['id']],['price'=>$get_exact_price[1]]);
// 		}
		
		
// 		//print_r($_POST);
		
// 		exit();
        //$where_diamonds =  array('Price >=' => 1);
        
        $where_diamonds =  array();
        
        if($_POST['amount_min']!='' && $_POST['amount_max']!=''){
            
            // if($_POST['amount_max'] == '9999'){
            //     $where_diamonds = array('Price >=' => $_POST['amount_min'],'Price<='=>999999999);
                
            // }else{
            //     $where_diamonds = array('Price >=' => $_POST['amount_min'],'Price<='=>$_POST['amount_max']);
            // }
        }
        
// 		$sqlClr = "SELECT shape FROM dev_index_gemstones WHERE fcolor_value = '' AND shape != '' GROUP BY shape ORDER BY shape";
// 		$queryClr = $this->db->query($sqlClr);
// 		$resultClr = $queryClr->result_array();
		$wherein1 = array();
// 		foreach($resultClr as $colr){
// 			$shp = str_replace(' ', '_', $colr['shape']);
// 			if(isset($_POST['shape_'.$shp]) AND !empty($_POST['shape_'.$shp])){
// 				$wherein1[] = str_replace('_', ' ', $_POST['shape_'.$shp]);
// 			}
// 		}
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('skus LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'price';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'Price';
			$sortby = 'ASC';
		}else{
			$sort = 'Price';
			$sortby = 'DESC';
		}
        $get_toal_data =  $this->Diamondmodel->count_gemstones_table3($where_diamonds, $wherein1, 'jwellery11');
        
		$get_diamond_list =  $this->Diamondmodel->getdata_gemstones3('jwellery11', $where_diamonds, $wherein1, $limit, $offset, $sort, $sortby);
		
		$nameArr = array();
        foreach($get_diamond_list as $diamonds){
			if($diamonds['img1'] != ''){
				$view_shapeimage = $diamonds['img1'];
				$diamond_shape      = $diamonds['shape'];
			}else{
				if($diamonds['shape'] == 'Round'){
					$view_shapeimage = "". SITE_URL ."resize.php/actual-dime.jpg?width=240&height=183&image=/images/shapes_images/actual-dime.jpg";
					$diamond_shape      = 'Round';
				}else if($diamonds['shape'] == 'Princess'){
					$view_shapeimage = "". SITE_URL ."resize.php/princess.jpg?width=240&height=183&image=/images/shapes_images/princess.jpg";
					$diamond_shape      = 'Princess';
				}else if($diamonds['shape'] == 'Cushion'){
					$view_shapeimage = "". SITE_URL ."resize.php/cushion_cut_diamond.jpg?width=240&height=183&image=/images/shapes_images/cushion_cut_diamond.jpg";
					$diamond_shape      = 'Cushion';
				}else if($diamonds['shape'] == 'Radiant'){
					$view_shapeimage = "". SITE_URL ."resize.php/radiant.jpg?width=240&height=183&image=/images/shapes_images/radiant.jpg";
					$diamond_shape      = 'Radiant';
				}else if($diamonds['shape'] == 'Emerald'){
					$view_shapeimage = "". SITE_URL ."resize.php/emerald.jpg?width=240&height=183&image=/images/shapes_images/emerald.jpg";
					$diamond_shape      = 'Emerald';
				}else if($diamonds['shape'] == 'Pear'){
					$view_shapeimage = "". SITE_URL ."resize.php/pear.jpg?width=240&height=183&image=/images/shapes_images/pear.jpg";
					$diamond_shape      = 'Pear';
				}else if($diamonds['shape'] == 'Oval'){
					$view_shapeimage = "". SITE_URL ."resize.php/oval.jpg?width=240&height=183&image=/images/shapes_images/oval.jpg";
					$diamond_shape      = 'Oval';
				}else if($diamonds['shape'] == 'Asscher'){
					$view_shapeimage = "". SITE_URL ."resize.php/asscher.jpg?width=240&height=183&image=/images/shapes_images/asscher.jpg";
					$diamond_shape      = 'Asscher';
				}else if($diamonds['shape'] == 'Marquise'){
					$view_shapeimage = "". SITE_URL ."resize.php/marquise.jpg?width=240&height=183&image=/images/shapes_images/marquise.jpg";
					$diamond_shape      = 'Marquise';
				}else if($diamonds['shape'] == 'Heart'){
					$view_shapeimage = "". SITE_URL ."resize.php/heart.jpg?width=240&height=183&image=/images/shapes_images/heart.jpg";
					$diamond_shape      = 'Heart';
				}else{
					$view_shapeimage = "". SITE_URL ."resize.php/dm_noimage.jpg?width=240&height=183&image=/img/diamond_shapes/dm_noimage.jpg";
					$diamond_shape      = '';
				}
			}
			$crts = !empty($diamonds['carat'])?$diamonds['carat']:'0.00';
            $make_html	= '<div class="diamond_result_content">
				<div class="col-sm-12 hover-jewelery-img-area" id="hover'.$diamonds['id'].'">
					<a href="'.SITE_URL.'selection/jwellery_pecision_detail/'.$diamonds['id'].'/false">
						<img src="'.$view_shapeimage.'" alt="'.$diamonds['item_no'].' Gemstone" class="detl-img1" />
						<img src="'.$view_shapeimage.'" alt="'.$diamonds['item_no'].' Gemstone" class="detl-img2" />
					</a>
				</div>
				<script>
				$(document).ready(function() {
					$("#hover'.$diamonds['id'].'").on("mouseenter", function() {
						$("#hover'.$diamonds['id'].' img.detl-img2").css("display", "inline-block");
						$("#hover'.$diamonds['id'].' img.detl-img1").css("display", "none");
					}).on("mouseleave", function() {
						$("#hover'.$diamonds['id'].' img.detl-img1").css("display", "inherit");
						$("#hover'.$diamonds['id'].' img.detl-img2").css("display", "none");
					});
				});
				</script>
				<div class="col-sm-12" style="padding:0px 10px;text-align:center;">
					<div style="line-height: 16px;"><a href="'.SITE_URL.'selection/jwellery_pecision_detail/'.$diamonds['id'].'/false" style="color: #0a2b49;"><b>'.$diamonds['Collection'].'</b></a></div>
					<div style="line-height: 16px;">';
				// 		if($diamonds['cut'] != ''){
				// 			$nameArr[] = $diamonds['cut'];
				// 		}
				// 		if($diamonds['clarity'] != ''){
				// 			$nameArr[] = $diamonds['clarity'];
				// 		}
				// 		if($diamonds['color'] != ''){
				// 			$nameArr[] = $diamonds['color'];
				// 		}
				// 		if(!empty($nameArr)){
				// 			$make_html	.= implode(", ",$nameArr);
				// 		}
					$make_html	.= '</div>
					<div style="line-height: 16px;"><b>SKU:</b> <a href="'.SITE_URL.'selection/jwellery_pecision_detail/'.$diamonds['id'].'/false" style="color: #0a2b49;"> '.$diamonds['item_no'].'</a></div>
					<div class="add_tocart_btn">
						<span class="main_item_price">$'.($diamonds['Price']).'</span>
						<span><a href="'.SITE_URL.'selection/jwellery_pecision_detail/'.$diamonds['id'].'/false" class="addToCartBtn">View Details</a></span>
					</div>
					<div class="clear"></div>
				</div>
				<div class="clear"></div>
			</div>';
			$make_array  = array(
				'0'	=> $make_html
			); 
			$data[] = $make_array;
			$nameArr = array();
        }
		$json_data = array(
			"draw"            => isset($params['draw'])?intval($params['draw']):'',
			"recordsTotal"    => intval($get_toal_data),
			"recordsFiltered" => intval($get_toal_data),
			"data"            => $data
		);
	    echo json_encode($json_data);
    }
    
    
    function jwellery_search_realtime2($page_name=''){
        
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start']; 
		}else{
			$limit  = 21;
			$offset = 0;
		}
		
		
// 		$query = "SELECT * FROM jwellery_women";
// 		$get_data =  $this->Diamondmodel->query($query);
		
// 		foreach($get_data as $key=>$value){
// 		    $get_exact_price = explode('$',$value['Price']);
		    
// 		    $get_exact_price1 = explode(',',$get_exact_price[1]);
		    
// 		    echo $final_price = $get_exact_price1[0].$get_exact_price1[1];
// 		    echo "<br>";
		    
// 		    $this->Diamondmodel->update('jwellery_women',['id'=>$value['id']],['price'=>$final_price]);
// 		}
		
        $where_diamonds =  array('Price >=' => 1);
        
        if($_POST['amount_min']!='' && $_POST['amount_max']!=''){
            
            if($_POST['amount_max'] == '9999'){
                $where_diamonds = array('Price >=' => $_POST['amount_min'],'Price<='=>999999999);
                
            }else{
                $where_diamonds = array('Price >=' => $_POST['amount_min'],'Price<='=>$_POST['amount_max']);
            }
        }
        
// 		$sqlClr = "SELECT shape FROM dev_index_gemstones WHERE fcolor_value = '' AND shape != '' GROUP BY shape ORDER BY shape";
// 		$queryClr = $this->db->query($sqlClr);
// 		$resultClr = $queryClr->result_array();
		$wherein1 = array();
// 		foreach($resultClr as $colr){
// 			$shp = str_replace(' ', '_', $colr['shape']);
// 			if(isset($_POST['shape_'.$shp]) AND !empty($_POST['shape_'.$shp])){
// 				$wherein1[] = str_replace('_', ' ', $_POST['shape_'.$shp]);
// 			}
// 		}
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('skus LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'price';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'Price';
			$sortby = 'ASC';
		}else{
			$sort = 'Price';
			$sortby = 'DESC';
		}
        $get_toal_data =  $this->Diamondmodel->count_gemstones_table2($where_diamonds, $wherein1, 'jwellery_women');
        
		$get_diamond_list =  $this->Diamondmodel->getdata_gemstones2('jwellery_women', $where_diamonds, $wherein1, $limit, $offset, $sort, $sortby);
		
		$nameArr = array();
        foreach($get_diamond_list as $diamonds){
			if($diamonds['img1'] != ''){
				$view_shapeimage = $diamonds['img1'];
				$diamond_shape      = $diamonds['shape'];
			}else{
				if($diamonds['shape'] == 'Round'){
					$view_shapeimage = "". SITE_URL ."resize.php/actual-dime.jpg?width=240&height=183&image=/images/shapes_images/actual-dime.jpg";
					$diamond_shape      = 'Round';
				}else if($diamonds['shape'] == 'Princess'){
					$view_shapeimage = "". SITE_URL ."resize.php/princess.jpg?width=240&height=183&image=/images/shapes_images/princess.jpg";
					$diamond_shape      = 'Princess';
				}else if($diamonds['shape'] == 'Cushion'){
					$view_shapeimage = "". SITE_URL ."resize.php/cushion_cut_diamond.jpg?width=240&height=183&image=/images/shapes_images/cushion_cut_diamond.jpg";
					$diamond_shape      = 'Cushion';
				}else if($diamonds['shape'] == 'Radiant'){
					$view_shapeimage = "". SITE_URL ."resize.php/radiant.jpg?width=240&height=183&image=/images/shapes_images/radiant.jpg";
					$diamond_shape      = 'Radiant';
				}else if($diamonds['shape'] == 'Emerald'){
					$view_shapeimage = "". SITE_URL ."resize.php/emerald.jpg?width=240&height=183&image=/images/shapes_images/emerald.jpg";
					$diamond_shape      = 'Emerald';
				}else if($diamonds['shape'] == 'Pear'){
					$view_shapeimage = "". SITE_URL ."resize.php/pear.jpg?width=240&height=183&image=/images/shapes_images/pear.jpg";
					$diamond_shape      = 'Pear';
				}else if($diamonds['shape'] == 'Oval'){
					$view_shapeimage = "". SITE_URL ."resize.php/oval.jpg?width=240&height=183&image=/images/shapes_images/oval.jpg";
					$diamond_shape      = 'Oval';
				}else if($diamonds['shape'] == 'Asscher'){
					$view_shapeimage = "". SITE_URL ."resize.php/asscher.jpg?width=240&height=183&image=/images/shapes_images/asscher.jpg";
					$diamond_shape      = 'Asscher';
				}else if($diamonds['shape'] == 'Marquise'){
					$view_shapeimage = "". SITE_URL ."resize.php/marquise.jpg?width=240&height=183&image=/images/shapes_images/marquise.jpg";
					$diamond_shape      = 'Marquise';
				}else if($diamonds['shape'] == 'Heart'){
					$view_shapeimage = "". SITE_URL ."resize.php/heart.jpg?width=240&height=183&image=/images/shapes_images/heart.jpg";
					$diamond_shape      = 'Heart';
				}else{
					$view_shapeimage = "". SITE_URL ."resize.php/dm_noimage.jpg?width=240&height=183&image=/img/diamond_shapes/dm_noimage.jpg";
					$diamond_shape      = '';
				}
			}
			$crts = !empty($diamonds['carat'])?$diamonds['carat']:'0.00';
            $make_html	= '<div class="diamond_result_content">
				<div class="col-sm-12 hover-jewelery-img-area" id="hover'.$diamonds['id'].'">
					<a href="'.SITE_URL.'selection/jwellery_women_detail/'.$diamonds['id'].'/false">
						<img src="'.$view_shapeimage.'" alt="'.$diamonds['Skus'].' Gemstone" class="detl-img1" />
						<img src="'.$view_shapeimage.'" alt="'.$diamonds['Skus'].' Gemstone" class="detl-img2" />
					</a>
				</div>
				<script>
				$(document).ready(function() {
					$("#hover'.$diamonds['id'].'").on("mouseenter", function() {
						$("#hover'.$diamonds['id'].' img.detl-img2").css("display", "inline-block");
						$("#hover'.$diamonds['id'].' img.detl-img1").css("display", "none");
					}).on("mouseleave", function() {
						$("#hover'.$diamonds['id'].' img.detl-img1").css("display", "inherit");
						$("#hover'.$diamonds['id'].' img.detl-img2").css("display", "none");
					});
				});
				</script>
				<div class="col-sm-12" style="padding:0px 10px;text-align:center;">
					<div style="line-height: 16px;"><a href="'.SITE_URL.'selection/jwellery_women_detail/'.$diamonds['id'].'/false" style="color: #0a2b49;"><b>'.$diamonds['Titles'].'</b></a></div>
					<div style="line-height: 16px;">';
				// 		if($diamonds['cut'] != ''){
				// 			$nameArr[] = $diamonds['cut'];
				// 		}
				// 		if($diamonds['clarity'] != ''){
				// 			$nameArr[] = $diamonds['clarity'];
				// 		}
				// 		if($diamonds['color'] != ''){
				// 			$nameArr[] = $diamonds['color'];
				// 		}
				// 		if(!empty($nameArr)){
				// 			$make_html	.= implode(", ",$nameArr);
				// 		}
					$make_html	.= '</div>
					<div style="line-height: 16px;"><b>SKU:</b> <a href="'.SITE_URL.'selection/jwellery_women_detail/'.$diamonds['id'].'/false" style="color: #0a2b49;"> '.$diamonds['Skus'].'</a></div>
					<div class="add_tocart_btn">
						<span class="main_item_price">$'.($diamonds['Price']).'</span>
						<span><a href="'.SITE_URL.'selection/jwellery_women_detail/'.$diamonds['id'].'/false" class="addToCartBtn">View Details</a></span>
					</div>
					<div class="clear"></div>
				</div>
				<div class="clear"></div>
			</div>';
			$make_array  = array(
				'0'	=> $make_html
			); 
			$data[] = $make_array;
			$nameArr = array();
        }
		$json_data = array(
			"draw"            => isset($params['draw'])?intval($params['draw']):'',
			"recordsTotal"    => intval($get_toal_data),
			"recordsFiltered" => intval($get_toal_data),
			"data"            => $data
		);
	    echo json_encode($json_data);
    }
    
    
    function jwellery_search_realtime3($page_name=''){
        
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) && isset($params['length'])){
        	$limit 	= intval($params['length']);
        	$offset = intval($params['start']);
        
        	if ($limit < 0) {
        		$limit = 120; 
        	}
        } else {
        	$limit = 21;
        	$offset = 0;
        }
		
		
		$query = "SELECT * FROM jwellery_men";
		$get_data =  $this->Diamondmodel->query($query);
		
// 		foreach($get_data as $key=>$value){
// 		    $get_exact_price = explode('$',$value['Price']);
		    
// 		    $get_exact_price1 = explode(',',$get_exact_price[1]);
		    
// 		    echo $final_price = $get_exact_price1[0].$get_exact_price1[1];
// 		    echo "<br>";
		    
// 		    $this->Diamondmodel->update('jwellery_men',['id'=>$value['id']],['price'=>$final_price]);
// 		}
		
// 		exit();
		
        $where_diamonds =  array('Price >=' => 1);
        
        if($_POST['amount_min']!='' && $_POST['amount_max']!=''){
            
            if($_POST['amount_max'] == '9999'){
                $where_diamonds = array('Price >=' => $_POST['amount_min'],'Price<='=>999999999);
                
            }else{
                $where_diamonds = array('Price >=' => $_POST['amount_min'],'Price<='=>$_POST['amount_max']);
            }
        }
        
// 		$sqlClr = "SELECT shape FROM dev_index_gemstones WHERE fcolor_value = '' AND shape != '' GROUP BY shape ORDER BY shape";
// 		$queryClr = $this->db->query($sqlClr);
// 		$resultClr = $queryClr->result_array();
		$wherein1 = array();
// 		foreach($resultClr as $colr){
// 			$shp = str_replace(' ', '_', $colr['shape']);
// 			if(isset($_POST['shape_'.$shp]) AND !empty($_POST['shape_'.$shp])){
// 				$wherein1[] = str_replace('_', ' ', $_POST['shape_'.$shp]);
// 			}
// 		}
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('skus LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'price';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'Price';
			$sortby = 'ASC';
		}else{
			$sort = 'Price';
			$sortby = 'DESC';
		}
        $get_toal_data =  $this->Diamondmodel->count_gemstones_table2($where_diamonds, $wherein1, 'jwellery_men');
        
		$get_diamond_list =  $this->Diamondmodel->getdata_gemstones2('jwellery_men', $where_diamonds, $wherein1, $limit, $offset, $sort, $sortby);
		$main_amount = 0; $offer_price = 0; $view1_shapeimage = ''; $view_shapeimage = ''; $view_shapeimagepop = '';
		$i = 0;
        $all_rows_html = '';
        $row_html = '';
        $items_per_row = 3;
        
		$nameArr = array();
        foreach($get_diamond_list as $diamonds){
			if(!empty($diamonds['img1'])){
				$images = explode(";",$diamonds['img1']);
				$view1_shapeimage = '';
				if(isset($images[0]) && $images[0] != ''){
					$view1_shapeimage = $images[0];
				}elseif(isset($images[1]) && $images[1] != ''){
					$view1_shapeimage = $images[1];
				}
				if($view1_shapeimage == ''){
					$view1_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
				$view_shapeimagepop = '';
				if(isset($diamonds['img2']) && $diamonds['img2'] != ''){
					$view_shapeimagepop = $diamonds['img1'];
				}elseif(isset($diamonds['img2']) && $diamonds['img2'] != ''){
					$view_shapeimagepop = $diamonds['img2'];
				}
				if($view_shapeimagepop == ''){
					$view_shapeimagepop = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
				$view_shapeimage = '';
				if(isset($images[2]) && $images[2] != ''){
					$view_shapeimage = $images[2];
				}elseif(isset($images[3]) && $images[3] != ''){
					$view_shapeimage = $images[3];
				}elseif(isset($images[4]) && $images[4] != ''){
					$view_shapeimage = $images[4];
				}
				if($view_shapeimage == ''){
					$view_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
			}else{
				$view1_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				$view_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				$view_shapeimagepop = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
			}
			$view1_shapeimage = str_replace("xlarge","standard",$view1_shapeimage);
			$view_shapeimage = str_replace("xlarge","standard",$view_shapeimage);
			$view_shapeimagepop = str_replace("xlarge","standard",$view_shapeimagepop);
			
			$ringName = $diamonds['Titles'];
			$crts = !empty($diamonds['carat'])?$diamonds['carat']:'0.00';
            
			$url= base_url().'selection/jwellery_men_detail/'.$diamonds['id'];  
			$diamonds['name']  = $diamonds['Titles'];
			$diamonds['price'] = $diamonds['Price'];
			$diamonds['sku']   = $diamonds['Skus'];
			$diamonds['is_jwellery_men'] = 'true';
			
			for ($i = 1; $i <= 12; $i++) {
                $diamonds['image' . $i] = $diamonds['img' . $i];
            }
			
			$view_data = [
                'diamond' => $diamonds,
                'url' => $url,
                'ringName' => $ringName,
                'product_id' => $diamonds['id'],
                'wishlist' => $wishlist ?? '',
                'view1_shapeimage' => $view1_shapeimage,
                'view_shapeimagepop' => $view_shapeimagepop,
                'in_stock_status' => $in_stock_status
            ];

            $is_position_end = false;
        
            if ($i % 3 == 2 || $i == 4 || $i == 5) {
              $is_position_end = true;
            }
            
            $make_html = $this->load->view('diamond/partials/jewelry_card', ['product' => $view_data, 'position_end' => $is_position_end], true);
            $data[] = ['0' => $make_html];
            $i++;
        }
		$json_data = array(
			"draw"            => isset($params['draw'])?intval($params['draw']):'',
			"recordsTotal"    => intval($get_toal_data),
			"recordsFiltered" => intval($get_toal_data),
			"data"            => $data
		);
	    echo json_encode($json_data);
    }
    
    
    
//     function natural_diamonds_search() {
// 		if($page_name == ''){
		    
// 			$data['diamond_page_name'] = 'clarity-enhanced-diamonds';
//         }else{
// 			$data['diamond_page_name'] = $page_name;
//         }
//         $data['title'] = "Diamond Engagement & Wedding Rings";
// 		if($page_name == 'asscher-ldcut' || $page_name == 'cushion-ldcut' || $page_name == 'emerald-ldcut' || $page_name == 'heart-ldshaped' || $page_name == 'marquise-ldcut' || $page_name == 'oval-ldcut' || $page_name == 'pear-ldshaped' || $page_name == 'radiant-ldcut' || $page_name == 'round-ldcut' || $page_name == 'princess-ldcut'){
// 			$output = $this->load->view('diamond/lab_diamonds_search', $data, true);
// 		}else{
			
// 			$output = $this->load->view('diamond/natural_diamonds_search', $data, true);
// 		}
//         $this->updated_output($output, $data, true);
// 		$this->output->cache(120);
//     }

    function natural_diamonds_search($page_name = '') {
		$page_name= $this->uri->segment(3);
        $this->load->model('Diamondmodel');

        // Default page name
        if ($page_name == '') {
            $data['diamond_page_name'] = 'clarity-enhanced-diamonds';
        } else {
            $data['diamond_page_name'] = $page_name;
        }

        // Judul halaman
        $data['title'] = "Diamond Engagement & Wedding Rings";

        // Resolve the mega-menu slug into the Finder source and its selected
        // shape/color. All four menu groups use this one Finder page.
        $finder_type = 'natural';
        $finder_shape = '';
        $finder_fancy_color = '';
        if (strpos($page_name, 'lab-shape-') === 0) {
            $finder_type = 'lab';
            $finder_shape = strtoupper(substr($page_name, strlen('lab-shape-')));
        } elseif (strpos($page_name, 'shape-') === 0) {
            $finder_shape = strtoupper(substr($page_name, strlen('shape-')));
        } elseif (strpos($page_name, 'lab-colored-') === 0) {
            $finder_type = 'labcolored';
            $finder_fancy_color = strtoupper(substr($page_name, strlen('lab-colored-')));
        } elseif (strpos($page_name, 'colored-') === 0 && $page_name !== 'colored-diamonds') {
            $finder_type = 'colored';
            $finder_fancy_color = strtoupper(substr($page_name, strlen('colored-')));
        } elseif ($page_name === 'lab-diamonds') {
            $finder_type = 'lab';
        } elseif ($page_name === 'colored-diamonds') {
            $finder_type = 'colored';
        } elseif ($page_name === 'lab-colored-diamonds') {
            $finder_type = 'labcolored';
        }

        $data['finder_type'] = $finder_type;
        $data['finder_shape'] = $finder_shape;
        $data['finder_fancy_color'] = $finder_fancy_color;

        // Load the correct source immediately so the first rendered product
        // page matches the selected menu item even before AJAX pagination.
        $limit = 12;
        $offset = 0;
        // active_tab is computed below from $page_name (e.g. "shape-round"
        // -> "ROUND") - it was only ever used to highlight the active UI
        // tab, never actually passed to the query, so every shape link
        // showed the exact same unfiltered list regardless of which shape
        // was clicked. get_diamonds()/count_all_diamonds() already support
        // a shape filter; this now actually uses it for shape-* pages.
        $finder_tables = array(
            'natural' => 'dev_natural_diamonds',
            'lab' => 'dev_lab_diamonds',
            'colored' => 'dev_color_natural_diamonds',
            'labcolored' => 'dev_color_lab_diamonds',
        );
        $finder_table = $finder_tables[$finder_type];
        $this->db->from($finder_table);
        if ($finder_table === 'dev_color_natural_diamonds') {
            $this->Diamondmodel->apply_fancy_color_names_only();
        }
        if ($finder_shape !== '') {
            $this->db->where('UPPER(shape)', $finder_shape);
        }
        if ($finder_fancy_color !== '') {
            $this->db->where('UPPER(fancy_color)', $finder_fancy_color);
        }
        $data['total'] = $this->db->count_all_results();

        $this->db->from($finder_table);
        if ($finder_table === 'dev_color_natural_diamonds') {
            $this->Diamondmodel->apply_fancy_color_names_only();
        }
        if ($finder_shape !== '') {
            $this->db->where('UPPER(shape)', $finder_shape);
        }
        if ($finder_fancy_color !== '') {
            $this->db->where('UPPER(fancy_color)', $finder_fancy_color);
        }
        $data['diamonds'] = $this->db->limit($limit, $offset)->get()->result();

        // Tambahkan active_tab berdasarkan $page_name
        switch ($page_name) {
            case 'colored-diamonds':
                $data['active_tab'] = 'colored';
                break;
            case 'lab-diamonds':
                $data['active_tab'] = 'lab';
                break;
            case 'lab-colored-diamonds':
                $data['active_tab'] = 'labcolored';
                break;
            case 'colored-yellow':
                $data['active_tab'] = 'color-yellow';
                break;
            case 'colored-black':
                $data['active_tab'] = 'color-black';
                break;
            case 'colored-champagne':
                $data['active_tab'] = 'color-champagne';
                break;
                
                
            case 'shape-round':
                $data['active_tab'] = 'ROUND';
                break;
            case 'shape-pear':
                $data['active_tab'] = 'PEAR';
                break;
            case 'shape-marquise':
                $data['active_tab'] = 'MARQUISE';
                break;
            case 'shape-heart':
                $data['active_tab'] = 'HEART';
                break;
            case 'shape-asscher':
                $data['active_tab'] = 'ASSCHER';
                break;
            case 'shape-cushion':
                $data['active_tab'] = 'CUSHION';
                break;
            case 'shape-oval':
                $data['active_tab'] = 'OVAL';
                break;
            case 'shape-princess':
                $data['active_tab'] = 'PRINCESS';
                break;
            case 'shape-emerald':
                $data['active_tab'] = 'EMERALD';
                break;
            case 'shape-radiant':
                $data['active_tab'] = 'RADIANT';
                break;
                
            case '500':
                $data['active_tab'] = '0,500';
                break;
            case '500-1000':
                $data['active_tab'] = '500,1000';
                break;
            case '1000-1500':
                $data['active_tab'] = '1000,1500';
                break;
            case '1500-2000':
                $data['active_tab'] = '1500,2000';
                break;
            case '2000-2500':
                $data['active_tab'] = '2000,2500';
                break;
            case '2500+':
                $data['active_tab'] = '2500,10000';
                break;
        
            default:
                $data['active_tab'] = $finder_type;
                break;
        }

        // New shape/color slugs always use the source tab determined above;
        // legacy switch values remain supported for old inbound URLs.
        if ($finder_type !== 'natural' || $finder_fancy_color !== '') {
            $data['active_tab'] = $finder_type;
        }
    
        // Pilih view berdasarkan bentuk page_name
        if (in_array($page_name, [
            'asscher-ldcut', 'cushion-ldcut', 'emerald-ldcut', 'heart-ldshaped',
            'marquise-ldcut', 'oval-ldcut', 'pear-ldshaped', 'radiant-ldcut',
            'round-ldcut', 'princess-ldcut'
        ])) {
            $output = $this->load->view('diamond/lab_diamonds_search', $data, true);
        } else {
            $output = $this->load->view('diamond/natural_diamonds_search', $data, true);
        }
    
        $this->updated_output($output, $data, true);
        $this->output->cache(120);
    }
    
    public function fetch_natural_diamonds()
    {
        $page = $this->input->get('page');
        $type = $this->input->get('type');
    
        $minColor = $this->input->get('min_color');
        $maxColor = $this->input->get('max_color');
        $minClarity = $this->input->get('min_clarity');
        $maxClarity = $this->input->get('max_clarity');
        $minCarat = $this->input->get('min_carat');
        $maxCarat = $this->input->get('max_carat');
        $minCut = $this->input->get('min_cut');
        $maxCut = $this->input->get('max_cut');
        $minPrice = $this->input->get('min_price');
        $maxPrice = $this->input->get('max_price');
        $shape = $this->input->get('shape');
        $fancyColor = $this->input->get('fancy_color') ?? '';
        $serialNumber = $this->input->get('serial_number') ?? '';
    
        $isFilterApplied = $this->input->get('is_filter_applied');

        if ($isFilterApplied) {
            // Hanya ambil filter jika memang apply filters diklik
            $certificate = $this->input->get('cert');
            $tableMin = $this->input->get('table_min');
            $tableMax = $this->input->get('table_max');
            $depthMin = $this->input->get('depth_min');
            $depthMax = $this->input->get('depth_max');
            $lwMin = $this->input->get('lw_min');
            $lwMax = $this->input->get('lw_max');
            $lengthMin = $this->input->get('length_min');
            $lengthMax = $this->input->get('length_max');
            $widthMin = $this->input->get('width_min');
            $widthMax = $this->input->get('width_max');
            $heightMin = $this->input->get('height_min');
            $heightMax = $this->input->get('height_max');
            $crownAngleMin = $this->input->get('crown_angle_min');
            $crownAngleMax = $this->input->get('crown_angle_max');
            $pavilionAngleMin = $this->input->get('pavilion_angle_min');
            $pavilionAngleMax = $this->input->get('pavilion_angle_max');
            $fluorescence = $this->input->get('fluorescence');
            $polish = $this->input->get('polish');
            $symmetry = $this->input->get('symmetry');
            $girdleThickness = $this->input->get('girdle_thickness');
        } else {
            $certificate = $tableMin = $tableMax = $depthMin = $depthMax = $lwMin = $lwMax = null;
            $lengthMin = $lengthMax = $widthMin = $widthMax = $heightMin = $heightMax = null;
            $crownAngleMin = $crownAngleMax = $pavilionAngleMin = $pavilionAngleMax = null;
            $fluorescence = $polish = $symmetry = $girdleThickness = null;
        }
        
        
        switch ($type) {
            case 'lab':
                $table = 'dev_lab_diamonds';
                break;
            case 'colored':
                $table = 'dev_color_natural_diamonds';
                break;
            case 'labcolored':
                $table = 'dev_color_lab_diamonds';
                break;
            default:
                $table = 'dev_natural_diamonds';
        }
    
        $this->load->model('Diamondmodel');
        $diamonds = $this->Diamondmodel->get_filtered_diamonds(
            $table, $page,
            $minColor, $maxColor,
            $minClarity, $maxClarity,
            $minCarat, $maxCarat,
            $minCut, $maxCut,
            $minPrice, $maxPrice,
            $shape, $fancyColor, $serialNumber,
            $certificate, $tableMin, $tableMax,
            $depthMin, $depthMax,
            $lwMin, $lwMax,
            $lengthMin, $lengthMax,
            $widthMin, $widthMax,
            $heightMin, $heightMax,
            $crownAngleMin, $crownAngleMax,
            $pavilionAngleMin, $pavilionAngleMax,
            $fluorescence, $polish, $symmetry, $girdleThickness
        );
    
        $data['diamonds'] = $diamonds;
        $this->load->view('diamond/partials/diamond_cards', $data);
    }
        
    public function filter_by_shape() {
      $shape = $this->input->post('shape');
      $this->load->model('Diamondmodel');
  
      $diamonds = $this->Diamondmodel->get_diamonds_by_shape($shape);
      $this->load->view('diamond/partials/diamond_cards', ['diamonds' => $diamonds]);
    }
    
    public function filter_by_price()
    {
        $min = $this->input->post('min_price');
        $max = $this->input->post('max_price');
        $this->load->model('Diamondmodel');
        $diamonds = $this->Diamondmodel->get_diamonds_by_price_range($min, $max);
    
        $data['diamonds'] = $diamonds;
        $this->load->view('diamond/partials/diamond_cards', $data);
    }
    
    public function filter_by_carat()
    {
        $min = $this->input->post('min_carat');
        $max = $this->input->post('max_carat');
    
        $this->load->model('Diamondmodel');
        $diamonds = $this->Diamondmodel->get_diamonds_by_carat_range($min, $max);
    
        $data['diamonds'] = $diamonds;
        $this->load->view('diamond/partials/diamond_cards', $data);
    }
    
    public function filter_by_color()
    {
        $min = $this->input->post('min_color');
        $max = $this->input->post('max_color');
    
        $this->load->model('Diamondmodel');
        $diamonds = $this->Diamondmodel->get_diamonds_by_color_range($min, $max);
    
        $data['diamonds'] = $diamonds;
        $this->load->view('diamond/partials/diamond_cards', $data);
    }
    
    public function filter_by_clarity()
    {
        $min = $this->input->post('min_clarity');
        $max = $this->input->post('max_clarity');
    
        $this->load->model('Diamondmodel');
        $diamonds = $this->Diamondmodel->get_diamonds_by_clarity_range($min, $max);
    
        $data['diamonds'] = $diamonds;
        $this->load->view('diamond/partials/diamond_cards', $data);
    }
    
    public function filter_by_cut()
    {
        $min = $this->input->post('min_cut');
        $max = $this->input->post('max_cut');
    
        $this->load->model('Diamondmodel');
        $diamonds = $this->Diamondmodel->get_diamonds_by_cut_range($min, $max);
    
        $data['diamonds'] = $diamonds;
        $this->load->view('diamond/partials/diamond_cards', $data);
    }
    
    public function filter()
    {
        $type = $this->input->post('type');
        $minPrice = (float)str_replace(',', '', $this->input->post('min_price'));
        $maxPrice = (float)str_replace(',', '', $this->input->post('max_price'));
        $minCarat = (float)$this->input->post('min_carat');
        $maxCarat = (float)$this->input->post('max_carat');
        $minColor = $this->input->post('min_color');
        $maxColor = $this->input->post('max_color');
        $minClarity = $this->input->post('min_clarity');
        $maxClarity = $this->input->post('max_clarity');
        $minCut = $this->input->post('min_cut');
        $maxCut = $this->input->post('max_cut');
        $shape = $this->input->post('shape');
        $fancyColor = $this->input->post('fancy_color');
        $serialNumber = $this->input->post('serial_number');
    
        // Pilih tabel berdasarkan tipe
        switch ($type) {
            case 'lab':
                $table = 'dev_lab_diamonds';
                break;
            case 'colored':
                $table = 'dev_color_natural_diamonds';
                break;
            case 'labcolored':
                $table = 'dev_color_lab_diamonds';
                break;
            default:
                $table = 'dev_natural_diamonds';
        }
    
        $this->load->model('Diamondmodel');
        $diamonds = $this->Diamondmodel->get_filtered_diamonds_by_table(
            $table,
            $minColor, $maxColor,
            $minClarity, $maxClarity,
            $minCarat, $maxCarat,
            $minCut, $maxCut,
            $minPrice, $maxPrice,
            $shape, $fancyColor, $serialNumber
        );
    
        $data['diamonds'] = $diamonds;
        $this->load->view('diamond/partials/diamond_cards', $data);
    }

    function lab_diamonds_search() {
    
		if($page_name == ''){
		    
			$data['diamond_page_name'] = 'clarity-enhanced-diamonds';
        }else{
			$data['diamond_page_name'] = $page_name;
        }
        $data['title'] = "Diamond Engagement & Wedding Rings";
		if($page_name == 'asscher-ldcut' || $page_name == 'cushion-ldcut' || $page_name == 'emerald-ldcut' || $page_name == 'heart-ldshaped' || $page_name == 'marquise-ldcut' || $page_name == 'oval-ldcut' || $page_name == 'pear-ldshaped' || $page_name == 'radiant-ldcut' || $page_name == 'round-ldcut' || $page_name == 'princess-ldcut'){
			$output = $this->load->view('diamond/lab_diamonds_search', $data, true);
		}else{
			
			$output = $this->load->view('diamond/labs_diamonds_search', $data, true);
		}
        $this->output($output, $data, true);
		$this->output->cache(120);
    }
    function diamonds_search_realtime($page_name=''){
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start']; 
		}else{
			$limit  = 21;
			$offset = 0;
		}
        $where_diamonds =  array('price >=' => 1);
		//------------------------------Shape-----------------------------------
		$sqlClr = "SELECT shape FROM dev_index WHERE fcolor_value = '' AND shape != '' GROUP BY shape ORDER BY shape";
		$queryClr = $this->db->query($sqlClr);
		$resultClr = $queryClr->result_array();
		foreach($resultClr as $colr){
			$shp = str_replace(' ', '_', $colr['shape']);
			if(isset($_POST['shape_'.$shp]) AND !empty($_POST['shape_'.$shp])){
				$where_shape	= array('shape LIKE' => str_replace('_', ' ', $_POST['shape_'.$shp]));
				$where_diamonds	= array_merge($where_diamonds, $where_shape);
			}
		}
        //------------------------------Clarity-----------------------------------
        if( isset($_POST['clarity_I1']) AND !empty($_POST['clarity_I1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_I1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_IF']) AND !empty($_POST['clarity_IF']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_IF']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_SI1']) AND !empty($_POST['clarity_SI1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_SI1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_SI2']) AND !empty($_POST['clarity_SI2']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_SI2']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_SI3']) AND !empty($_POST['clarity_SI3']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_SI3']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VS1']) AND !empty($_POST['clarity_VS1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VS1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VS2']) AND !empty($_POST['clarity_VS2']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VS2']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VVS1']) AND !empty($_POST['clarity_VVS1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VVS1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VVS2']) AND !empty($_POST['clarity_VVS2']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VVS2']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_FL']) AND !empty($_POST['clarity_FL']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_FL']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        //------------------------------Color-----------------------------------
        if( isset($_POST['color_D']) AND !empty($_POST['color_D']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_D'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_E']) AND !empty($_POST['color_E']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_E'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_F']) AND !empty($_POST['color_F']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_F'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_G']) AND !empty($_POST['color_G']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_G'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_H']) AND !empty($_POST['color_H']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_H'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_I']) AND !empty($_POST['color_I']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_I'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_J']) AND !empty($_POST['color_J']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_J'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_K']) AND !empty($_POST['color_K']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_K'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_L']) AND !empty($_POST['color_L']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_L'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_M']) AND !empty($_POST['color_M']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_M'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_N']) AND !empty($_POST['color_N']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_N'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_Z']) AND !empty($_POST['color_Z']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_Z'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_Fancy_Color']) AND !empty($_POST['color_Fancy_Color']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_Fancy_Color']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		//------------------------------Cut-----------------------------------
        if( isset($_POST['cut_Excellent']) AND !empty($_POST['cut_Excellent']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Excellent'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Very_Good']) AND !empty($_POST['cut_Very_Good']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Very_Good'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Good']) AND !empty($_POST['cut_Good']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Good'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if( isset($_POST['cut_Ideal']) AND !empty($_POST['cut_Ideal']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Ideal'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Fair']) AND !empty($_POST['cut_Fair']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Fair'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Poor']) AND !empty($_POST['cut_Poor']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Poor'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if( isset($_POST['diamond_type_V']) AND !empty($_POST['diamond_type_V']) ){
            $where_type		    = array( 'vdbapp_id =' => '99999' );
            $where_diamonds			= array_merge($where_diamonds, $where_type);
        }
        if( isset($_POST['diamond_type_S']) AND !empty($_POST['diamond_type_S']) ){
            $where_type		    = array( 'vdbapp_id !=' => '99999' );
            $where_diamonds			= array_merge($where_diamonds, $where_type);
        }
        //------------------------------Carat-----------------------------------
        if( isset($_POST['carat_min']) AND !empty($_POST['carat_min']) ){
            $where_color		    =  array( 'ABS(carat) >=' => $_POST['carat_min'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['carat_max']) AND !empty($_POST['carat_max']) ){
            $where_color		    =  array( 'ABS(carat) <=' => $_POST['carat_max'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        //------------------------------Price-----------------------------------
		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){
			$amount_min	= array('ABS(price) >' => $_POST['amount_min']);
            $where_diamonds	= array_merge($where_diamonds, $amount_min);
        }
        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){
			if($_POST['amount_max'] == 9999){
				$amount_max	=  array('ABS(price) <' => 999990);
			}else{
				$amount_max	=  array('ABS(price) <' => $_POST['amount_max']);
			}
            $where_diamonds	= array_merge($where_diamonds, $amount_max);
        }
		$claritys = array('I1','SI3','SI2','SI1','VS2','VS1','VVS2','VVS1','FL','IF');
		$clarity = '';  
		$claritymin = 0;
		$claritymax = count($claritys);
		if(isset($_POST['clarity_min']) AND !empty($_POST['clarity_min'])){
			$claritymin = $_POST['clarity_min'];
        }
		if(isset($_POST['clarity_max']) AND !empty($_POST['clarity_max'])){
			$claritymax = $_POST['clarity_max'];
        }
		if($claritymin <= $claritymax) {
			$cont = '';
			for($i= $claritymin; $i<=$claritymax; $i++){
				if($i > 0){
					if($i == 100){ $cont = 11; }else{ $cont = str_replace("0","",$i)-1; }
					if(isset($claritys[$cont]) && $claritys[$cont] != '')$clarity .= "'".$claritys[$cont]."',";
				}
				$cont--;
			}
		}
		//------------------------------Color-----------------------------------
        if( isset($_POST['color_min']) AND !empty($_POST['color_min']) ){
            $where_color		    = array( 'color <=' => $this->get_color_name($_POST['color_min']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if( isset($_POST['color_max']) AND !empty($_POST['color_max']) ){
            $where_color		    = array( 'color >=' => $this->get_color_name($_POST['color_max']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('Stock_n LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'price';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'price';
			$sortby = 'ASC';
		}else{
			$sort = 'cut';
			$sortby = 'DESC';
		}
        
        //print_r($where_diamonds);exit();
        $get_toal_data	=  $this->Diamondmodel->count_white_diamonds_table($where_diamonds, $clarity, 'dev_index');
		$get_diamond_list	=  $this->Diamondmodel->getdata_white_diamonds('dev_index', $where_diamonds, $clarity, $limit, $offset, $sort, $sortby);
		
		$nameArr = array();
        foreach($get_diamond_list as $diamonds){
			// dev_index identifies these cards by Stock_n, not an id column.
			$detail_url = SITE_URL.'diamonds/diamond_detail/'.rawurlencode((string)$diamonds['Stock_n']).'/false?diamond=dev_index';
// 			if($diamonds['image_url'] != ''){
// 				$view_shapeimage = $diamonds['image_url'];
// 				$diamond_shape      = $diamonds['shape'];
// 			}else{
				if($diamonds['shape'] == 'Round'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/actual-dime.jpg";
					$diamond_shape      = 'Round';
				}else if($diamonds['shape'] == 'Princess'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/princess.jpg";
					$diamond_shape      = 'Princess';
				}else if($diamonds['shape'] == 'Cushion'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/cushion_cut_diamond.jpg";
					$diamond_shape      = 'Cushion';
				}else if($diamonds['shape'] == 'Radiant'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/radiant.jpg";
					$diamond_shape      = 'Radiant';
				}else if($diamonds['shape'] == 'Emerald'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/emerald.jpg";
					$diamond_shape      = 'Emerald';
				}else if($diamonds['shape'] == 'Pear'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/pear.jpg";
					$diamond_shape      = 'Pear';
				}else if($diamonds['shape'] == 'Oval'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/oval.jpg";
					$diamond_shape      = 'Oval';
				}else if($diamonds['shape'] == 'Asscher'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/asscher.jpg";
					$diamond_shape      = 'Asscher';
				}else if($diamonds['shape'] == 'Marquise'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/marquise.jpg";
					$diamond_shape      = 'Marquise';
				}else if($diamonds['shape'] == 'Heart'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/heart.jpg";
					$diamond_shape      = 'Heart';
				}else{
					$view_shapeimage = "". SITE_URL ."img/diamond_shapes/dm_noimage.jpg";
					$diamond_shape      = '';
				}
// 			}
			$crts = !empty($diamonds['carat'])?$diamonds['carat']:'0.00';
            $make_html	= '<div class="diamond_result_content">
				<div class="col-sm-12 hover-jewelery-img-area" id="hover'.$diamonds['uid'].'">
					<a href="'.$detail_url.'">
						<img src="'.$view_shapeimage.'" alt="'.$diamonds['lot'].' Diamond" class="detl-img1" />
						<img src="'.$view_shapeimage.'" alt="'.$diamonds['lot'].' Diamond" class="detl-img2" />
					</a>
				</div>
				<script>
				$(document).ready(function() {
					$("#hover'.$diamonds['uid'].'").on("mouseenter", function() {
						$("#hover'.$diamonds['uid'].' img.detl-img2").css("display", "inline-block");
						$("#hover'.$diamonds['uid'].' img.detl-img1").css("display", "none");
					}).on("mouseleave", function() {
						$("#hover'.$diamonds['uid'].' img.detl-img1").css("display", "inherit");
						$("#hover'.$diamonds['uid'].' img.detl-img2").css("display", "none");
					});
				});
				</script>
				<div class="col-sm-12" style="padding:0px 10px;text-align:center;">
					<div style="line-height: 16px;"><a href="'.$detail_url.'" style="color: #0a2b49;"><b>'. $crts .'-Carat '.$diamonds['shape'].' Diamond</b></a></div>
					<div style="line-height: 16px;">';
						if($diamonds['cut'] != ''){
							$nameArr[] = $diamonds['cut'];
						}
						if($diamonds['clarity'] != ''){
							$nameArr[] = $diamonds['clarity'];
						}
						if($diamonds['color'] != ''){
							$nameArr[] = $diamonds['color'];
						}
						if(!empty($nameArr)){
							$make_html	.= implode(", ",$nameArr);
						}
					$make_html	.= '</div>
					<div style="line-height: 16px;"><b>SKU:</b> <a href="'.$detail_url.'" style="color: #0a2b49;"> '.$diamonds['lot'].'</a></div>
					<div class="add_tocart_btn">
						<span class="main_item_price">$'._nf($diamonds['price']).'</span>
						<span><a href="'.$detail_url.'" class="addToCartBtn">View Details</a></span>
					</div>
					<div class="clear"></div>
				</div>
				<div class="clear"></div>
			</div>';
			$make_array  = array(
				'0'	=> $make_html
			); 
			$data[] = $make_array;
			$nameArr = array();
        }
		$json_data = array(
			"draw"            => isset($params['draw'])?intval($params['draw']):'',
			"recordsTotal"    => intval($get_toal_data),
			"recordsFiltered" => intval($get_toal_data),
			"data"            => $data
		);
	    echo json_encode($json_data);
    }
    
    
    function diamonds_search_realtime1($page_name=''){
        
       
         
        $params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start']; 
		}else{
			$limit  = 21;
			$offset = 0;
		}
        $fixedDiamondTable = 'filtered_diamond_products_fixed';
        $where_diamonds = array('retail_price >=' => 0);
        
        //print_r($_POST);
        if($_POST['amount_min']!='' && $_POST['amount_max']!=''){
            
            if($_POST['amount_max'] == '9999'){
                $where_diamonds = array('retail_price >=' => $_POST['amount_min'],'retail_price <='=>999999999);
                
            }else{
                $where_diamonds = array('retail_price >=' => $_POST['amount_min'],'retail_price <='=>$_POST['amount_max']);
            }
        }
		$sqlClr = "SELECT shape FROM `{$fixedDiamondTable}` WHERE shape != '' GROUP BY shape ORDER BY shape";
		$queryClr = $this->db->query($sqlClr);
		$resultClr = $queryClr->result_array();
		$wherein1 = array();
		$resultClr[]= ['shape' => 'ASSCHER'];
        $resultClr[]= ['shape' => 'CUSHION'];
        $resultClr[]= ['shape' => 'CUSHION_MODIFIED'];
        $resultClr[]= ['shape' => 'EMERALD'];
        $resultClr[]= ['shape' => 'HEART'];
        $resultClr[]= ['shape' => 'MARQUISE'];
        $resultClr[]= ['shape' => 'OVAL'];
        $resultClr[]= ['shape' => 'PEAR'];
        $resultClr[]= ['shape' => 'PRINCESS'];
        $resultClr[]= ['shape' => 'RADIANT'];
        $resultClr[]= ['shape' => 'ROUND'];
        $resultClr[]= ['shape' => 'SQUARE'];
        $resultClr[]= ['shape' => 'SQUARE_RA.DIANT'];
        $resultClr[]= ['shape' => 'TRILLIANT'];
		 $resultClr = array_map("unserialize", array_unique(array_map("serialize", $resultClr)));
		
		foreach($resultClr as $colr){
			$shp = $colr['shape']; //str_replace(' ', '_', $colr['shape']);
			if(isset($_POST['shape_'.$shp]) AND !empty($_POST['shape_'.$shp])){
				$wherein1[] = str_replace('_', ' ', $_POST['shape_'.$shp]);
			}
		}

		// In the ring-builder flow the selected mounting controls which center
		// diamond shapes can physically fit. Do not allow posted filters to widen
		// a shape-specific setting. Universal/interchangeable settings remain open.
		$selectedRingId = (string) $this->session->userdata('ringID');
		$postedSetting = isset($_POST['builder_setting']) ? trim((string) $_POST['builder_setting']) : '';
		$postedShape = isset($_POST['builder_shape']) ? strtoupper(trim((string) $_POST['builder_shape'])) : '';
		$validBuilderShapes = array('B','PR','C','R','E','P','O','AS','M','H');
		$postedBuilderShape = $postedSetting !== '' && strpos($postedSetting, 'overnight-') === 0
			&& in_array($postedShape, $validBuilderShapes, true) ? $postedShape : '';
		if ($postedBuilderShape !== '') $selectedRingId = $postedSetting;
		if ($selectedRingId !== '') {
			$isOvernightRing = strpos($selectedRingId, 'overnight-') === 0;
			$ringFields = $this->session->userdata('rqring_fields');
			$builderShape = $postedBuilderShape !== '' ? $postedBuilderShape : ($isOvernightRing
				? trim((string) $this->session->userdata($page_name === 'tothreestone' ? 'three_stone_selected_shape' : 'shape')) : '');
			$requiredShape = $builderShape !== '' ? $builderShape : (is_array($ringFields) && !empty($ringFields['rings_shape'])
				? trim((string) $ringFields['rings_shape'])
				: ($isOvernightRing ? trim((string) $this->session->userdata('shape')) : ''));
			$shapeRule = strtolower($requiredShape);
			$isInterchangeable = strpos($shapeRule, 'universal') !== false
				|| strpos($shapeRule, 'any shape') !== false
				|| strpos($shapeRule, 'multi-shape') !== false
				|| strpos($shapeRule, 'interchange') !== false;
			if ($requiredShape !== '' && !$isInterchangeable) {
				$shapeAliases = array(
					'B' => 'ROUND', 'PR' => 'PRINCESS', 'AS' => 'ASSCHER',
					'C' => 'CUSHION', 'E' => 'EMERALD', 'M' => 'MARQUISE',
					'O' => 'OVAL', 'P' => 'PEAR', 'H' => 'HEART', 'R' => 'RADIANT'
				);
				$lockedShapes = array();
				foreach (preg_split('/[.,\/]+/', $requiredShape) as $shapePart) {
					$shapeKey = strtoupper(trim($shapePart));
					if ($shapeKey === '' || $shapeKey === 'FALSE') continue;
					$lockedShapes[] = isset($shapeAliases[$shapeKey]) ? $shapeAliases[$shapeKey] : $shapeKey;
				}
				// Supplier names for the same center outline vary by inventory feed.
				if (in_array('RADIANT', $lockedShapes, true)) {
					$lockedShapes = array_merge($lockedShapes, array('SQUARE RADIANT', 'SQUARE_RA.DIANT'));
				}
				if (in_array('CUSHION', $lockedShapes, true)) {
					$lockedShapes = array_merge($lockedShapes, array('CUSHION MODIFIED', 'CUSHION_MODIFIED'));
				}
				if (!empty($lockedShapes)) $wherein1 = array_values(array_unique($lockedShapes));
			}
		}
		$sqlClr = "SELECT color FROM `{$fixedDiamondTable}` WHERE color != '' GROUP BY color ORDER BY color";
		$queryClr = $this->db->query($sqlClr);
		$resultClr = $queryClr->result_array();
		$wherein2 = array();
		foreach($resultClr as $colr){
			$shp =  $colr['color'];
			if(isset($_POST['color_'.$shp]) AND !empty($_POST['color_'.$shp])){
				$wherein2[] = str_replace('_', ' ', $_POST['color_'.$shp]);
			}
		}
		
	
		
		$wherein3 = array();
		$wherein4 = array();
		// Workbench sliders post the selected color/clarity range as explicit
		// comma separated grades (the legacy per-grade fields can only hold one).
		foreach (array('color_list' => 'wherein2', 'clarity_list' => 'wherein3') as $listField => $listVar) {
			$listValue = isset($_POST[$listField]) ? (string) $_POST[$listField] : '';
			if ($listValue === '') continue;
			foreach (explode(',', $listValue) as $grade) {
				$grade = strtoupper(trim($grade));
				if ($grade !== '' && preg_match('/^[A-Z0-9]{1,5}$/', $grade)) ${$listVar}[] = $grade;
			}
		}
		
		if($_POST['diamond_type_V']!=''){
		    $wherein4[] = 'dbnd';
		}
		
		if($_POST['diamond_type_S']!=''){
		    $wherein4[] = 'dbns';
		}
		
		
		
		 //------------------------------Clarity-----------------------------------
        if( isset($_POST['clarity_I1']) AND !empty($_POST['clarity_I1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_I1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_IF']) AND !empty($_POST['clarity_IF']) ){
          
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_IF']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_SI1']) AND !empty($_POST['clarity_SI1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_SI1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_SI2']) AND !empty($_POST['clarity_SI2']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_SI2']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_SI3']) AND !empty($_POST['clarity_SI3']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_SI3']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VS1']) AND !empty($_POST['clarity_VS1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VS1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VS2']) AND !empty($_POST['clarity_VS2']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VS2']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VVS1']) AND !empty($_POST['clarity_VVS1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VVS1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VVS2']) AND !empty($_POST['clarity_VVS2']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VVS2']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_FL']) AND !empty($_POST['clarity_FL']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_FL']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        //------------------------------Color-----------------------------------
        if( isset($_POST['color_D']) AND !empty($_POST['color_D']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_D'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_E']) AND !empty($_POST['color_E']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_E'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_F']) AND !empty($_POST['color_F']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_F'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_G']) AND !empty($_POST['color_G']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_G'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_H']) AND !empty($_POST['color_H']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_H'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_I']) AND !empty($_POST['color_I']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_I'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_J']) AND !empty($_POST['color_J']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_J'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_K']) AND !empty($_POST['color_K']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_K'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_L']) AND !empty($_POST['color_L']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_L'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_M']) AND !empty($_POST['color_M']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_M'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_N']) AND !empty($_POST['color_N']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_N'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_Z']) AND !empty($_POST['color_Z']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_Z'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_Fancy_Color']) AND !empty($_POST['color_Fancy_Color']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_Fancy_Color']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		//------------------------------Cut-----------------------------------
        if( isset($_POST['cut_Excellent']) AND !empty($_POST['cut_Excellent']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Excellent'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Very_Good']) AND !empty($_POST['cut_Very_Good']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Very_Good'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Good']) AND !empty($_POST['cut_Good']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Good'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if( isset($_POST['cut_Ideal']) AND !empty($_POST['cut_Ideal']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Ideal'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Fair']) AND !empty($_POST['cut_Fair']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Fair'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Poor']) AND !empty($_POST['cut_Poor']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Poor'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if( isset($_POST['diamond_type_V']) AND !empty($_POST['diamond_type_V']) ){
            $where_type		    = array( 'diamond_type =' => 'dbnd' );
            $where_diamonds			= array_merge($where_diamonds, $where_type);
        }
        if( isset($_POST['diamond_type_S']) AND !empty($_POST['diamond_type_S']) ){
            $where_type		    = array( 'diamond_type =' => 'dbns' );
            $where_diamonds			= array_merge($where_diamonds, $where_type);
        }
        //------------------------------Carat-----------------------------------
        if( isset($_POST['carat_min']) AND !empty($_POST['carat_min']) ){
            $where_color		    =  array( 'ABS(carat) >=' => $_POST['carat_min'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['carat_max']) AND !empty($_POST['carat_max']) ){
            $where_color		    =  array( 'ABS(carat) <=' => $_POST['carat_max'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        
          
        //------------------------------Price-----------------------------------
		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){
			$amount_min	= array('ABS(retail_price) >' => $_POST['amount_min']);
            $where_diamonds	= array_merge($where_diamonds, $amount_min);
        }
        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){
			if($_POST['amount_max'] == 9999){
				$amount_max	=  array('ABS(retail_price) <' => 999990);
			}else{
				$amount_max	=  array('ABS(retail_price) <' => $_POST['amount_max']);
			}
            $where_diamonds	= array_merge($where_diamonds, $amount_max);
        }
		$claritys = array('I1','SI3','SI2','SI1','VS2','VS1','VVS2','VVS1','FL','IF');
		$clarity = '';  
		$claritymin = 0;
		$claritymax = count($claritys);
		if(isset($_POST['clarity_min']) AND !empty($_POST['clarity_min'])){
			$claritymin = $_POST['clarity_min'];
        }
		if(isset($_POST['clarity_max']) AND !empty($_POST['clarity_max'])){
			$claritymax = $_POST['clarity_max'];
        }
		if($claritymin <= $claritymax) {
			$cont = '';
			for($i= $claritymin; $i<=$claritymax; $i++){
				if($i > 0){
					if($i == 100){ $cont = 11; }else{ $cont = str_replace("0","",$i)-1; }
					if(isset($claritys[$cont]) && $claritys[$cont] != '')$clarity .= "'".$claritys[$cont]."',";
				}
				$cont--;
			}
		}
		//------------------------------Color-----------------------------------
        if( isset($_POST['color_min']) AND !empty($_POST['color_min']) ){
            $where_color		    = array( 'color <=' => $this->get_color_name($_POST['color_min']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if( isset($_POST['color_max']) AND !empty($_POST['color_max']) ){
            $where_color		    = array( 'color >=' => $this->get_color_name($_POST['color_max']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('id LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
       
		// A ring-builder search always begins at 0.50 ct. Keep a higher
		// customer-selected minimum when the carat slider is moved.
		$hasBuilderSetting = trim((string) $this->session->userdata('ringID')) !== '';
		if ($hasBuilderSetting) {
			$requestedCaratMin = isset($_POST['carat_min']) ? (float) $_POST['carat_min'] : 0;
			$where_diamonds['ABS(carat) >='] = max(0.50, $requestedCaratMin);
		}
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'retail_price';
			$sortby = $_POST['sort_by'];
        }elseif($hasBuilderSetting){
            $sort = 'carat';
            $sortby = 'ASC';
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'retail_price';
			$sortby = 'ASC';
		}else{
			$sort = 'cut';
			$sortby = 'DESC';
		}
        // Cut slider on the ring-builder page posts the chosen range as names (GOOD,VERY GOOD,EXCELLENT,IDEAL)
        if (strpos((string) $this->session->userdata('ringID'), 'overnight-') !== 0 && !empty($_POST['cut_list'])) {
            $cutCodes = array(
                'GOOD' => array('G', 'GD', 'Good'),
                'VERY GOOD' => array('VG', 'Very Good'),
                'EXCELLENT' => array('EX', 'Excellent', 'Excell')
            );
            $cutIn = array();
            foreach (explode(',', (string) $_POST['cut_list']) as $cutName) {
                $cutName = strtoupper(trim($cutName));
                if (isset($cutCodes[$cutName])) $cutIn = array_merge($cutIn, $cutCodes[$cutName]);
            }
            if (!empty($cutIn)) $where_diamonds['__cut_in'] = $cutIn;
        }
        $get_toal_data = $this->Diamondmodel->count_fixed_diamond_products(
            $where_diamonds, $wherein1, $wherein2, $wherein3
        );
        $get_diamond_list = $this->Diamondmodel->get_fixed_diamond_products(
            $where_diamonds, $wherein1, $wherein2, $wherein3,
            $limit, $offset, $sort, $sortby
        );

//  		echo "<br>";
//  		echo $this->db->last_query();
 
		$nameArr = array();
        foreach($get_diamond_list as $diamonds){
			if($diamonds['image_url'] != ''){
				$view_shapeimage = $diamonds['image_url'];
				$diamond_shape      = $diamonds['shape'];
				if($diamonds['diamond_type'] == 'dbdl'){
			        $view_shapeimage = $diamonds['image_url'];
    				$diamond_shape      = $diamonds['shape'];
			        if (preg_match('~(\.png|gif|jpe?g|bmp)$', $diamonds['image_url'])) {
                        $view_shapeimage = $diamonds['image_url'];
				        $diamond_shape      = $diamonds['shape'];
                    }
                    else {
                        if($diamond_shape    ==  'Asscher'){
                            $view_shapeimage = 'https://meteor.stullercloud.com/das/126005804?$geminfo$';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        else if($diamond_shape    ==  'CUSHION'){
                            $view_shapeimage = 'https://viw-us.s3.amazonaws.com/2044037-017/still.jpg';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        else if($diamond_shape    ==  'ROUND'){
                            $view_shapeimage = 'https://videos.gem360.in/imaged/1605241732-E34A-864D/still.jpg';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        
                        else if($diamond_shape    ==  'EMERALD'){
                            $view_shapeimage = 'https://v360.in/V360Images.aspx?cid=RAH&d=23LA-0063';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        
                        else if($diamond_shape    ==  'HEART'){
                            $view_shapeimage = 'https://meteor.stullercloud.com/das/131339337?$geminfo$';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        
                        else if($diamonds['shape'] == 'Marquise'){
                            $view_shapeimage = "https://view.gem360.in/gem360/2605220454-10678/thumb.jpg";
                            $diamond_shape      = $diamonds['shape'];
                        }
                        
                        else if($diamonds['shape'] == 'OVAL'){
                            $view_shapeimage = "https://v360.diamonds/c/48cd6dcb-2aeb-4b10-84f7-f1ac2f104a73?m=t&a=618495033";
                            $diamond_shape      = $diamonds['shape'];
                        }
                        else if($diamonds['shape'] == 'TRILLIANT'){
        					$view_shapeimage = "https://v360.diamonds/c/32ab57a5-3653-4005-ae11-b58ca8cc9c0f?m=t&a=Ngx-15-1105-B";
        					$diamond_shape      = 'TRILLIANT';
        				}
                    }
			    }else{
			        $view_shapeimage = $diamonds['image_url'];
				    $diamond_shape      = $diamonds['shape'];
			    }
			}else{
				if($diamonds['shape'] == 'Round'){
					$view_shapeimage = "https://videos.gem360.in/imaged/1605241732-E34A-864D/still.jpg";
					$diamond_shape      = 'Round';
				}else if($diamonds['shape'] == 'Princess'){
					$view_shapeimage = "https://ctsurat.in/imaged/LG633499623/still.jpg";
					$diamond_shape      = 'Princess';
				}else if($diamonds['shape'] == 'Cushion'){
				    
					$view_shapeimage = 'https://meteor.stullercloud.com/das/130191399?$geminfo$';
					$diamond_shape      = 'Cushion';
				}else if($diamonds['shape'] == 'Radiant'){
					$view_shapeimage = "". SITE_URL ."resize.php/radiant.jpg?width=240&height=183&image=/images/shapes_images/radiant.jpg";
					$diamond_shape      = 'Radiant';
				}else if($diamonds['shape'] == 'Emerald'){
					$view_shapeimage = "https://meteor.stullercloud.com/das/131127681?$geminfo$";
					$diamond_shape      = 'Emerald';
				}else if($diamonds['shape'] == 'Pear'){
					$view_shapeimage = "https://meteor.stullercloud.com/das/116519565?$geminfo$";
					$diamond_shape      = 'Pear';
				}else if($diamonds['shape'] == 'Oval'){
					$view_shapeimage = "https://v360.diamonds/c/48cd6dcb-2aeb-4b10-84f7-f1ac2f104a73?m=t&a=618495033";
					$diamond_shape      = 'Oval';
				}else if($diamonds['shape'] == 'Asscher'){
					//$view_shapeimage = "". SITE_URL ."resize.php/asscher.jpg?width=240&height=183&image=/images/shapes_images/asscher.jpg";
					$view_shapeimage = 'https://meteor.stullercloud.com/das/126005804?$geminfo$';
					$diamond_shape      = 'Asscher';
				}else if($diamonds['shape'] == 'Marquise'){
					$view_shapeimage = "https://view.gem360.in/gem360/2605220454-10678/thumb.jpg";
					$diamond_shape      = 'Marquise';
				}else if($diamonds['shape'] == 'Heart'){
					$view_shapeimage = "https://meteor.stullercloud.com/das/131339337?$geminfo$";
					$diamond_shape      = 'Heart';
				}
				
				else if($diamonds['shape'] == 'TRILLIANT'){
					$view_shapeimage = "https://v360.diamonds/c/32ab57a5-3653-4005-ae11-b58ca8cc9c0f?m=t&a=Ngx-15-1105-B";
					$diamond_shape      = 'TRILLIANT';
				}else{
				// 	$view_shapeimage = "". SITE_URL ."resize.php/dm_noimage.jpg?width=240&height=183&image=/img/diamond_shapes/dm_noimage.jpg";
				        // if($diamond_shape    ==  'Asscher'){
            //                 $view_shapeimage = 'https://meteor.stullercloud.com/das/126005804?$geminfo$';
            //                 //$diamond_shape      = $diamonds['shape'];
            //             }
            //             else if($diamond_shape    ==  'CUSHION'){
            //                 $view_shapeimage = 'https://meteor.stullercloud.com/das/130191399?$geminfo$';
            //                 //$diamond_shape      = $diamonds['shape'];
            //             }
				    $view_shapeimage = 'https://meteor.stullercloud.com/das/126005804?$geminfo$';
					$diamond_shape      = '';
				}
			}
            // Stock picture for the stone's shape. The shape comes in any capitalisation (ROUND, Round), and some
            // supplier pictures do not load - those fall back to this picture instead of a broken icon.
            $shapeKey = strtolower(str_replace(array(' ', '_', '-'), '', (string) $diamonds['shape']));
            $shapeKey = array('cushionmodified' => 'cushion', 'squareradiant' => 'radiant', 'square' => 'princess', 'trilliant' => 'pear')[$shapeKey] ?? $shapeKey;
            $stockShapes = array('round', 'princess', 'cushion', 'radiant', 'emerald', 'pear', 'oval', 'asscher', 'marquise', 'heart');
            $stockImage = in_array($shapeKey, $stockShapes, true) ? SITE_URL . 'images/shapes_images/' . $shapeKey . '.jpg' : '';
            if ($stockImage !== '' && trim((string) $diamonds['image_url']) === '') {
                $view_shapeimage = $stockImage;
                $diamond_shape = $diamonds['shape'];
            }
            $imgOnError = $stockImage !== '' ? ' onerror="this.onerror=null;this.src=&quot;' . $stockImage . '&quot;;"' : '';
            $row['lot'] = $diamonds['lot'];
            $addoption = 'addtoring';
            // Keep the selected builder setting in the AJAX route.  Leaving this
            // segment empty produced a double slash and shifted the detail URL
            // parameters on some web-server configurations.
            $settingsid = (string) $this->session->userdata('ringID');
			$crts = !empty($diamonds['carat'])?$diamonds['carat']:'0.00';
			$detailHandler = 'viewPendantDiamondDetail('
				. json_encode('diamondslist') . ','
				. json_encode((string) $row['lot']) . ','
				. json_encode($addoption) . ','
				. json_encode($view_shapeimage) . ','
				. json_encode($settingsid) . ','
				. json_encode(isset($row2['lot']) ? (string) $row2['lot'] : '') . ','
				. json_encode((string) $diamonds['shape'])
				. '); return false;';
			$detailHandlerAttr = htmlspecialchars($detailHandler, ENT_QUOTES, 'UTF-8');
			$detailPageUrl = SITE_URL . 'diamondslist/diamond_detail/'
				. rawurlencode((string) $row['lot']) . '/addtoring/' . rawurlencode($settingsid)
				. '?diamond_shape=' . rawurlencode((string) $diamonds['shape'])
				. '&diamond_image=' . rawurlencode((string) $view_shapeimage);
			$detailPageUrlAttr = htmlspecialchars($detailPageUrl, ENT_QUOTES, 'UTF-8');
            $make_html	= '<div class="diamond_result_content">
				<div class="col-sm-12 hover-jewelery-img-area" id="hover'.$diamonds['id'].'">
					<a href="#vdiamond_detail" onclick="'.$detailHandlerAttr.'">
						<img src="'.$view_shapeimage.'" alt="'.$diamonds['id'].' Gemstone" class="detl-img1"'.$imgOnError.' />
						<img src="'.$view_shapeimage.'" alt="'.$diamonds['id'].' Gemstone" class="detl-img2"'.$imgOnError.' />
					</a>
				</div>
				<script>
				$(document).ready(function() {
					$("#hover'.$diamonds['id'].'").on("mouseenter", function() {
						$("#hover'.$diamonds['id'].' img.detl-img2").css("display", "inline-block");
						$("#hover'.$diamonds['id'].' img.detl-img1").css("display", "none");
					}).on("mouseleave", function() {
						$("#hover'.$diamonds['id'].' img.detl-img1").css("display", "inherit");
						$("#hover'.$diamonds['id'].' img.detl-img2").css("display", "none");
					});
				});
				</script>
				<div class="col-sm-12" style="padding:0px 10px;text-align:center;">
					<div style="line-height: 16px;"><a href="'.$detailPageUrlAttr.'" style="color: #0a2b49;"><b>'. $crts .'-Carat '.$diamonds['shape'].' Diamond</b></a></div>
					<div style="line-height: 16px;">';
						if($diamonds['cut'] != ''){
							$nameArr[] = $diamonds['cut'];
						}
						if($diamonds['clarity'] != ''){
							$nameArr[] = $diamonds['clarity'];
						}
						if($diamonds['color'] != ''){
							$nameArr[] = $diamonds['color'];
						}
						if(!empty($nameArr)){
							$make_html	.= implode(", ",$nameArr);
						}
					$make_html	.= '</div>
					<div style="line-height: 16px;"><b>SKU:</b> <a href="'.$detailPageUrlAttr.'" style="color: #0a2b49;"> '.$diamonds['lot'].'</a></div>
					<div class="add_tocart_btn">
						<span class="main_item_price">$'._nf($diamonds['price']).'</span>
						<span>
						<a href="#vdiamond_detail" class="addToCartBtn" onclick="'.$detailHandlerAttr.'">View Details</a>
                    </span>
					</div>
					<div class="clear"></div>
				</div>
				<div class="clear"></div>
			</div>';
			$make_array  = array(
				'0'	=> $make_html
			); 
			$data[] = $make_array;
			$nameArr = array();
        }
        
		$json_data = array(
			"draw"            => isset($params['draw'])?intval($params['draw']):'',
			"recordsTotal"    => intval($get_toal_data),
			"recordsFiltered" => intval($get_toal_data),
			"data"            => $data
		);
	    echo json_encode($json_data);
	    
	           
	    
	    exit();
        
        
        
        
        
        
        
        
        
        
        
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start']; 
		}else{
			$limit  = 21;
			$offset = 0;
		}
        $where_diamonds =  array('total_price >=' => 0);
        $where_diamonds11=[]; 
		//------------------------------Shape-----------------------------------
		$sqlClr = "SELECT shape FROM dev_natural_diamonds WHERE shape != '' GROUP BY shape ORDER BY shape";
		$queryClr = $this->db->query($sqlClr);
		$resultClr = $queryClr->result_array();
		foreach($resultClr as $colr){
			$shp = str_replace(' ', '_', $colr['shape']);
			if(isset($_POST['shape_'.$shp]) AND !empty($_POST['shape_'.$shp])){
				$where_shape	= array('shape LIKE' => str_replace('_', ' ', $_POST['shape_'.$shp]));
				$where_diamonds	= array_merge($where_diamonds, $where_shape);
				print_r($where_diamonds);
				array_push($where_diamonds11,array('shape LIKE' => str_replace('_', ' ', $_POST['shape_'.$shp])));
			}
		}
		
		
		echo "<pre>";
		echo "where_diamonds";
		print_r($where_diamonds);
		echo "where_diamonds11";
		foreach($where_diamonds11 as $key=>$value){
		$where_diamonds	= array_merge($where_diamonds,$value);
		}
		print_r($where_diamonds);
		print_r($where_diamonds11);
		exit();
        //------------------------------Clarity-----------------------------------
        if( isset($_POST['clarity_I1']) AND !empty($_POST['clarity_I1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_I1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_IF']) AND !empty($_POST['clarity_IF']) ){
            die("its inside");
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_IF']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_SI1']) AND !empty($_POST['clarity_SI1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_SI1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_SI2']) AND !empty($_POST['clarity_SI2']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_SI2']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_SI3']) AND !empty($_POST['clarity_SI3']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_SI3']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VS1']) AND !empty($_POST['clarity_VS1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VS1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VS2']) AND !empty($_POST['clarity_VS2']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VS2']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VVS1']) AND !empty($_POST['clarity_VVS1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VVS1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VVS2']) AND !empty($_POST['clarity_VVS2']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VVS2']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_FL']) AND !empty($_POST['clarity_FL']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_FL']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        //------------------------------Color-----------------------------------
        if( isset($_POST['color_D']) AND !empty($_POST['color_D']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_D']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_E']) AND !empty($_POST['color_E']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_E']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_F']) AND !empty($_POST['color_F']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_F']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_G']) AND !empty($_POST['color_G']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_G']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_H']) AND !empty($_POST['color_H']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_H']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_I']) AND !empty($_POST['color_I']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_I']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_J']) AND !empty($_POST['color_J']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_J']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_K']) AND !empty($_POST['color_K']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_K']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_L']) AND !empty($_POST['color_L']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_L']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_M']) AND !empty($_POST['color_M']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_M']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_N']) AND !empty($_POST['color_N']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_N']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_Z']) AND !empty($_POST['color_Z']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_Z']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_Fancy_Color']) AND !empty($_POST['color_Fancy_Color']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_Fancy_Color']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		//------------------------------Cut-----------------------------------
        if( isset($_POST['cut_Excellent']) AND !empty($_POST['cut_Excellent']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Excellent'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Very_Good']) AND !empty($_POST['cut_Very_Good']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Very_Good'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Good']) AND !empty($_POST['cut_Good']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Good'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if( isset($_POST['cut_Ideal']) AND !empty($_POST['cut_Ideal']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Ideal'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Fair']) AND !empty($_POST['cut_Fair']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Fair'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Poor']) AND !empty($_POST['cut_Poor']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Poor'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if( isset($_POST['diamond_type_V']) AND !empty($_POST['diamond_type_V']) ){
            $where_type		    = array( 'diamond_type =' => 'dbnd' );
            $where_diamonds			= array_merge($where_diamonds, $where_type);
        }
        if( isset($_POST['diamond_type_S']) AND !empty($_POST['diamond_type_S']) ){
            $where_type		    = array( 'diamond_type =' => 'dbns' );
            $where_diamonds			= array_merge($where_diamonds, $where_type);
        }
        //------------------------------Carat-----------------------------------
        if( isset($_POST['carat_min']) AND !empty($_POST['carat_min']) ){
            $where_color		    =  array( 'ABS(carat) >=' => $_POST['carat_min'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['carat_max']) AND !empty($_POST['carat_max']) ){
            $where_color		    =  array( 'ABS(carat) <=' => $_POST['carat_max'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        //------------------------------Price-----------------------------------
		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){
			$amount_min	= array('ABS(total_price) >' => $_POST['amount_min']);
            $where_diamonds	= array_merge($where_diamonds, $amount_min);
        }
        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){
			if($_POST['amount_max'] == 9999){
				$amount_max	=  array('ABS(total_price) <' => 999990);
			}else{
				$amount_max	=  array('ABS(total_price) <' => $_POST['amount_max']);
			}
            $where_diamonds	= array_merge($where_diamonds, $amount_max);
        }
		$claritys = array('I1','SI3','SI2','SI1','VS2','VS1','VVS2','VVS1','FL','IF');
		$clarity = '';  
		$claritymin = 0;
		$claritymax = count($claritys);
		if(isset($_POST['clarity_min']) AND !empty($_POST['clarity_min'])){
			$claritymin = $_POST['clarity_min'];
        }
		if(isset($_POST['clarity_max']) AND !empty($_POST['clarity_max'])){
			$claritymax = $_POST['clarity_max'];
        }
		if($claritymin <= $claritymax) {
			$cont = '';
			for($i= $claritymin; $i<=$claritymax; $i++){
				if($i > 0){
					if($i == 100){ $cont = 11; }else{ $cont = str_replace("0","",$i)-1; }
					if(isset($claritys[$cont]) && $claritys[$cont] != '')$clarity .= "'".$claritys[$cont]."',";
				}
				$cont--;
			}
		}
		//------------------------------Color-----------------------------------
        if( isset($_POST['color_min']) AND !empty($_POST['color_min']) ){
            $where_color		    = array( 'color <=' => $this->get_color_name($_POST['color_min']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if( isset($_POST['color_max']) AND !empty($_POST['color_max']) ){
            $where_color		    = array( 'color >=' => $this->get_color_name($_POST['color_max']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('Stock_n LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'total_price';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'total_price';
			$sortby = 'ASC';
		}else{
			$sort = 'cut';
			$sortby = 'DESC';
		}
        $get_toal_data	=  $this->Diamondmodel->count_white_diamonds_table1($where_diamonds, $clarity, 'dev_natural_diamonds');
		$get_diamond_list	=  $this->Diamondmodel->getdata_white_diamonds1('dev_natural_diamonds', $where_diamonds, $clarity, $limit, $offset, $sort, $sortby);
		$nameArr = array();
        foreach($get_diamond_list as $diamonds){
// 			if($diamonds['image_url'] != ''){
// 				$view_shapeimage = $diamonds['image_url'];
// 				$diamond_shape      = $diamonds['shape'];
// 			}else{
				if($diamonds['shape'] == 'Round'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/actual-dime.jpg";
					$diamond_shape      = 'Round';
				}else if($diamonds['shape'] == 'Princess'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/princess.jpg";
					$diamond_shape      = 'Princess';
				}else if($diamonds['shape'] == 'Cushion'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/cushion_cut_diamond.jpg";
					$diamond_shape      = 'Cushion';
				}else if($diamonds['shape'] == 'Radiant'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/radiant.jpg";
					$diamond_shape      = 'Radiant';
				}else if($diamonds['shape'] == 'Emerald'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/emerald.jpg";
					$diamond_shape      = 'Emerald';
				}else if($diamonds['shape'] == 'Pear'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/pear.jpg";
					$diamond_shape      = 'Pear';
				}else if($diamonds['shape'] == 'Oval'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/oval.jpg";
					$diamond_shape      = 'Oval';
				}else if($diamonds['shape'] == 'Asscher'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/asscher.jpg";
					$diamond_shape      = 'Asscher';
				}else if($diamonds['shape'] == 'Marquise'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/marquise.jpg";
					$diamond_shape      = 'Marquise';
				}else if($diamonds['shape'] == 'Heart'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/heart.jpg";
					$diamond_shape      = 'Heart';
				}else{
					$view_shapeimage = "". SITE_URL ."img/diamond_shapes/dm_noimage.jpg";
					$diamond_shape      = '';
				}
// 			}
			$crts = !empty($diamonds['carat'])?$diamonds['carat']:'0.00';
            $make_html	= '<div class="diamond_result_content">
				<div class="col-sm-12 hover-jewelery-img-area" id="hover'.$diamonds['id'].'">
					<a href="'.SITE_URL.'diamonds/diamond_detail/'.$diamonds['id'].'/false">
						<img src="'.$view_shapeimage.'" alt="'.$diamonds['serialNumber'].' Diamond" class="detl-img1" />
						<img src="'.$view_shapeimage.'" alt="'.$diamonds['serialNumber'].' Diamond" class="detl-img2" />
					</a>
				</div>
				<script>
				$(document).ready(function() {
					$("#hover'.$diamonds['id'].'").on("mouseenter", function() {
						$("#hover'.$diamonds['id'].' img.detl-img2").css("display", "inline-block");
						$("#hover'.$diamonds['id'].' img.detl-img1").css("display", "none");
					}).on("mouseleave", function() {
						$("#hover'.$diamonds['id'].' img.detl-img1").css("display", "inherit");
						$("#hover'.$diamonds['id'].' img.detl-img2").css("display", "none");
					});
				});
				</script>
				<div class="col-sm-12" style="padding:0px 10px;text-align:center;">
					<div style="line-height: 16px;"><a href="'.SITE_URL.'diamonds/diamond_detail/'.$diamonds['id'].'/false" style="color: #0a2b49;"><b>'. $crts .'-Carat '.$diamonds['shape'].' Diamond</b></a></div>
					<div style="line-height: 16px;">';
						if($diamonds['cut'] != ''){
							$nameArr[] = $diamonds['cut'];
						}
						if($diamonds['clarity'] != ''){
							$nameArr[] = $diamonds['clarity'];
						}
						if($diamonds['color'] != ''){
							$nameArr[] = $diamonds['color'];
						}
						if(!empty($nameArr)){
							$make_html	.= implode(", ",$nameArr);
						}
					$make_html	.= '</div>
					<div style="line-height: 16px;"><b>SKU:</b> <a href="'.SITE_URL.'diamonds/diamond_detail/'.$diamonds['id'].'/false" style="color: #0a2b49;"> '.$diamonds['serialNumber'].'</a></div>
					<div class="add_tocart_btn">
						<span class="main_item_price">$'._nf($diamonds['total_price']).'</span>
						<span><a href="'.SITE_URL.'diamonds/diamond_detail/'.$diamonds['id'].'/false" class="addToCartBtn">View Details</a></span>
					</div>
					<div class="clear"></div>
				</div>
				<div class="clear"></div>
			</div>';
			$make_array  = array(
				'0'	=> $make_html
			); 
			$data[] = $make_array;
			$nameArr = array();
        }
		$json_data = array(
			"draw"            => isset($params['draw'])?intval($params['draw']):'',
			"recordsTotal"    => intval($get_toal_data),
			"recordsFiltered" => intval($get_toal_data),
			"data"            => $data
		);
	    echo json_encode($json_data);
    }
    
    
    function diamonds_search_realtime2($page_name=''){
        $params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start']; 
		}else{
			$limit  = 21;
			$offset = 0;
		}
        $where_diamonds =  array('total_price >=' => 0);
        
        //print_r($_POST);
        if($_POST['amount_min']!='' && $_POST['amount_max']!=''){
            if($_POST['amount_max'] == '9999'){
                $where_diamonds = array('total_price >=' => $_POST['amount_min'],'total_price<='=>999999999);
            }else{
                $where_diamonds = array('total_price >=' => $_POST['amount_min'],'total_price<='=>$_POST['amount_max']);
            }
        }
		$sqlClr = "SELECT shape FROM dev_lab_diamonds WHERE shape != '' GROUP BY shape ORDER BY shape";
		$queryClr = $this->db->query($sqlClr);
		$resultClr = $queryClr->result_array();
		$wherein1 = array();
		foreach($resultClr as $colr){
			$shp = str_replace(' ', '_', $colr['shape']);
			if(isset($_POST['shape_'.$shp]) AND !empty($_POST['shape_'.$shp])){
				$wherein1[] = str_replace('_', ' ', $_POST['shape_'.$shp]);
			}
		}
		
		
		$sqlClr = "SELECT color FROM dev_lab_diamonds WHERE color != '' GROUP BY color ORDER BY color";
		$queryClr = $this->db->query($sqlClr);
		$resultClr = $queryClr->result_array();
		$wherein2 = array();
		foreach($resultClr as $colr){
			$shp = str_replace(' ', '_', $colr['color']);
			if(isset($_POST['color_'.$shp]) AND !empty($_POST['color_'.$shp])){
				$wherein2[] = str_replace('_', ' ', $_POST['color_'.$shp]);
			}
		}
		
		if( isset($_POST['color_J']) AND !empty($_POST['color_J']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_J']);
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_K']) AND !empty($_POST['color_K']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_K']);
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_L']) AND !empty($_POST['color_L']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_L']);
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_M']) AND !empty($_POST['color_M']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_M']);
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_N']) AND !empty($_POST['color_N']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_N']);
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_Z']) AND !empty($_POST['color_Z']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_Z']);
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		//------------------------------Cut-----------------------------------
        if( isset($_POST['cut_Excellent']) AND !empty($_POST['cut_Excellent']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Excellent'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Very_Good']) AND !empty($_POST['cut_Very_Good']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Very_Good'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Good']) AND !empty($_POST['cut_Good']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Good'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if( isset($_POST['cut_Ideal']) AND !empty($_POST['cut_Ideal']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Ideal'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Fair']) AND !empty($_POST['cut_Fair']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Fair'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Poor']) AND !empty($_POST['cut_Poor']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Poor'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		
		$sqlClr = "SELECT clarity FROM dev_lab_diamonds WHERE clarity != '' GROUP BY clarity ORDER BY clarity";
		$queryClr = $this->db->query($sqlClr);
		$resultClr = $queryClr->result_array();
		$wherein3 = array();
		$resultClr[] = ['clarity' => 'IF'];
        $resultClr[] = ['clarity' => 'FL'];
        $resultClr[] = ['clarity' => 'VVS1'];
        $resultClr[] = ['clarity' => 'VVS2'];
        $resultClr[] = ['clarity' => 'VS1'];
        $resultClr[] = ['clarity' => 'VS2'];
        $resultClr[] = ['clarity' => 'SI1'];
        $resultClr[] = ['clarity' => 'SI2'];
        $resultClr[] = ['clarity' => 'SI3'];
        $resultClr[] = ['clarity' => 'I1'];
        
		  $resultClr = array_map("unserialize", array_unique(array_map("serialize", $resultClr)));
        
	
		foreach($resultClr as $colr){
			$shp = $colr['clarity']; //str_replace(' ', '_', $colr['color']);
			if(isset($_POST['clarity_'.$shp]) AND !empty($_POST['clarity_'.$shp])){
				$wherein3[] = str_replace('_', ' ', $colr['clarity']);
			}
		}
		
		
		$wherein4 = array();
		
		if($_POST['diamond_type_V']!=''){
		    $wherein4[] = 'dbdl';
		}
		
		if($_POST['diamond_type_S']!=''){
		    $wherein4[] = 'dbsl';
		}
		
		
			//------------------------------Color-----------------------------------
        if( isset($_POST['color_min']) AND !empty($_POST['color_min']) ){
            $where_color		    = array( 'color <=' => $this->get_color_name($_POST['color_min']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if( isset($_POST['color_max']) AND !empty($_POST['color_max']) ){
            $where_color		    = array( 'color >=' => $this->get_color_name($_POST['color_max']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        
        
        	$claritys = array('I1','SI3','SI2','SI1','VS2','VS1','VVS2','VVS1','FL','IF');
		$clarity = [];  
		$claritymin = 0;
		$claritymax = count($claritys);
		if(isset($_POST['clarity_min']) AND !empty($_POST['clarity_min'])){
			$claritymin = $_POST['clarity_min'];
        }
		if(isset($_POST['clarity_max']) AND !empty($_POST['clarity_max'])){
			$claritymax = $_POST['clarity_max'];
        }
		if($claritymin AND $claritymax) {
			$cont = '';
			for($i= $claritymin; $i<=$claritymax; $i++){
				if($i > 0){
					if($i == 100){ $cont = 9; }else{ $cont = str_replace("0","",$i)-1; }
					if(isset($claritys[$cont]) && $claritys[$cont] != '')$wherein3[] = $claritys[$cont];
				}
				$cont--;
			}
		}
		
		
		
        
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('id LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
        
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'total_price';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'total_price';
			$sortby = 'ASC';
		}else{
			$sort = 'cut';
			$sortby = 'DESC';
		}
        $get_toal_data =  $this->Diamondmodel->count_gemstones_table1($where_diamonds, $wherein1, $wherein2,$wherein3,$wherein4, 'dev_lab_diamonds');
         //echo $this->db->last_query();
        
		$get_diamond_list =  $this->Diamondmodel->getdata_gemstones1('dev_lab_diamonds', $where_diamonds, $wherein1, $wherein2,$wherein3,$wherein4, $limit, $offset, $sort, $sortby);
//  		echo "<br>";
//  		echo $this->db->last_query();
		$nameArr = array();
        foreach($get_diamond_list as $diamonds){
			if($diamonds['image'] != ''){
			    if($diamonds['diamond_type'] == 'dbdl'){
			        $view_shapeimage = $diamonds['image'];
    				$diamond_shape      = $diamonds['shape'];
			        if (preg_match('~(\.png|gif|jpe?g|bmp)$', $diamonds['image'])) {
                        $view_shapeimage = $diamonds['image'];
				        $diamond_shape      = $diamonds['shape'];
                    }
                    else {
                        if($diamond_shape    ==  'Asscher'){
                            $view_shapeimage = 'https://meteor.stullercloud.com/das/126005804?$geminfo$';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        else if($diamond_shape    ==  'CUSHION'){
                            $view_shapeimage = 'https://viw-us.s3.amazonaws.com/2044037-017/still.jpg';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        else if($diamond_shape    ==  'ROUND'){
                            $view_shapeimage = 'https://videos.gem360.in/imaged/1605241732-E34A-864D/still.jpg';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        
                        else if($diamond_shape    ==  'EMERALD'){
                            $view_shapeimage = 'https://v360.in/V360Images.aspx?cid=RAH&d=23LA-0063';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        
                        else if($diamond_shape    ==  'HEART'){
                            $view_shapeimage = 'https://meteor.stullercloud.com/das/131339337?$geminfo$';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        
                        else if($diamonds['shape'] == 'Marquise'){
                            $view_shapeimage = "https://view.gem360.in/gem360/2605220454-10678/thumb.jpg";
                            $diamond_shape      = $diamonds['shape'];
                        }
                        
                        else if($diamonds['shape'] == 'OVAL'){
                            $view_shapeimage = "https://v360.diamonds/c/48cd6dcb-2aeb-4b10-84f7-f1ac2f104a73?m=t&a=618495033";
                            $diamond_shape      = $diamonds['shape'];
                        }
                        else if($diamonds['shape'] == 'TRILLIANT'){
        					$view_shapeimage = "https://v360.diamonds/c/32ab57a5-3653-4005-ae11-b58ca8cc9c0f?m=t&a=Ngx-15-1105-B";
        					$diamond_shape      = 'TRILLIANT';
        				}
                    }
			    }else{
			        $view_shapeimage = $diamonds['image'];
				    $diamond_shape      = $diamonds['shape'];
			    }
                
			}else{
				if($diamonds['shape'] == 'Round'){
					$view_shapeimage = "https://videos.gem360.in/imaged/1605241732-E34A-864D/still.jpg";
					$diamond_shape      = 'Round';
				}else if($diamonds['shape'] == 'Princess'){
					$view_shapeimage = "https://ctsurat.in/imaged/LG633499623/still.jpg";
					$diamond_shape      = 'Princess';
				}else if($diamonds['shape'] == 'Cushion'){
				    
					$view_shapeimage = 'https://meteor.stullercloud.com/das/130191399?$geminfo$';
					$diamond_shape      = 'Cushion';
				}else if($diamonds['shape'] == 'Radiant'){
					$view_shapeimage = "". SITE_URL ."resize.php/radiant.jpg?width=240&height=183&image=/images/shapes_images/radiant.jpg";
					$diamond_shape      = 'Radiant';
				}else if($diamonds['shape'] == 'Emerald'){
					$view_shapeimage = "https://meteor.stullercloud.com/das/131127681?$geminfo$";
					$diamond_shape      = 'Emerald';
				}else if($diamonds['shape'] == 'Pear'){
					$view_shapeimage = "https://meteor.stullercloud.com/das/116519565?$geminfo$";
					$diamond_shape      = 'Pear';
				}else if($diamonds['shape'] == 'Oval'){
					$view_shapeimage = "https://v360.diamonds/c/48cd6dcb-2aeb-4b10-84f7-f1ac2f104a73?m=t&a=618495033";
					$diamond_shape      = 'Oval';
				}else if($diamonds['shape'] == 'Asscher'){
					//$view_shapeimage = "". SITE_URL ."resize.php/asscher.jpg?width=240&height=183&image=/images/shapes_images/asscher.jpg";
					$view_shapeimage = 'https://meteor.stullercloud.com/das/126005804?$geminfo$';
					$diamond_shape      = 'Asscher';
				}else if($diamonds['shape'] == 'Marquise'){
					$view_shapeimage = "https://view.gem360.in/gem360/2605220454-10678/thumb.jpg";
					$diamond_shape      = 'Marquise';
				}else if($diamonds['shape'] == 'Heart'){
					$view_shapeimage = "https://meteor.stullercloud.com/das/131339337?$geminfo$";
					$diamond_shape      = 'Heart';
				}
				
				else if($diamonds['shape'] == 'TRILLIANT'){
					$view_shapeimage = "https://v360.diamonds/c/32ab57a5-3653-4005-ae11-b58ca8cc9c0f?m=t&a=Ngx-15-1105-B";
					$diamond_shape      = 'TRILLIANT';
				}else{
				// 	$view_shapeimage = "". SITE_URL ."resize.php/dm_noimage.jpg?width=240&height=183&image=/img/diamond_shapes/dm_noimage.jpg";
				        // if($diamond_shape    ==  'Asscher'){
            //                 $view_shapeimage = 'https://meteor.stullercloud.com/das/126005804?$geminfo$';
            //                 //$diamond_shape      = $diamonds['shape'];
            //             }
            //             else if($diamond_shape    ==  'CUSHION'){
            //                 $view_shapeimage = 'https://meteor.stullercloud.com/das/130191399?$geminfo$';
            //                 //$diamond_shape      = $diamonds['shape'];
            //             }
				    $view_shapeimage = 'https://meteor.stullercloud.com/das/126005804?$geminfo$';
					$diamond_shape      = '';
				}
			}
			$crts = !empty($diamonds['carat'])?$diamonds['carat']:'0.00';
            $make_html	= '<div class="diamond_result_content">
            <div class="col-sm-12 hover-jewelery-img-area" id="hover'.$diamonds['id'].'">
					<a href="'.SITE_URL.'diamonds/lab_diamond_detail/'.$diamonds['id'].'/false">
						<img src="'.$view_shapeimage.'" alt="'.$diamonds['id'].' Gemstone" class="detl-img1" />
						<img src="'.$view_shapeimage.'" alt="'.$diamonds['id'].' Gemstone" class="detl-img2" />
					</a>
				</div>
				<script>
				$(document).ready(function() {
					$("#hover'.$diamonds['id'].'").on("mouseenter", function() {
						$("#hover'.$diamonds['id'].' img.detl-img2").css("display", "inline-block");
						$("#hover'.$diamonds['id'].' img.detl-img1").css("display", "none");
					}).on("mouseleave", function() {
						$("#hover'.$diamonds['id'].' img.detl-img1").css("display", "inherit");
						$("#hover'.$diamonds['id'].' img.detl-img2").css("display", "none");
					});
				});
				</script>
				<div class="col-sm-12" style="padding:0px 10px;text-align:center;">
					<div style="line-height: 16px;"><a href="'.SITE_URL.'diamonds/lab_diamond_detail/'.$diamonds['id'].'/false" style="color: #0a2b49;"><b>'. $crts .'-Carat '.$diamonds['shape'].' Diamond</b></a></div>
					<div style="line-height: 16px;">';
						if($diamonds['cut'] != ''){
							$nameArr[] = $diamonds['cut'];
						}
						if($diamonds['clarity'] != ''){
							$nameArr[] = $diamonds['clarity'];
						}
						if($diamonds['color'] != ''){
							$nameArr[] = $diamonds['color'];
						}
						if(!empty($nameArr)){
							$make_html	.= implode(", ",$nameArr);
						}
					$make_html	.= '</div>
					<div style="line-height: 16px;"><b>SKU:</b> <a href="'.SITE_URL.'diamonds/lab_diamond_detail/'.$diamonds['id'].'/false" style="color: #0a2b49;"> '.$diamonds['id'].'</a></div>
					<div class="add_tocart_btn">
						<span class="main_item_price">$'._nf($diamonds['total_price']).'</span>
						<span><a href="'.SITE_URL.'diamonds/lab_diamond_detail/'.$diamonds['id'].'/false" class="addToCartBtn">View Details</a></span>
					</div>
					<div class="clear"></div>
				</div>
				<div class="clear"></div>
			</div>';
			$make_array  = array(
				'0'	=> $make_html
			); 
			$data[] = $make_array;
			$nameArr = array();
        }
		$json_data = array(
			"draw"            => isset($params['draw'])?intval($params['draw']):'',
			"recordsTotal"    => intval($get_toal_data),
			"recordsFiltered" => intval($get_toal_data),
			"data"            => $data
		);
	    echo json_encode($json_data);
	    
	    
	    
	    exit();
        
        
        
        
        
        
        
        
        
        
        
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start']; 
		}else{
			$limit  = 21;
			$offset = 0;
		}
        $where_diamonds =  array('total_price >=' => 0);
        $where_diamonds11=[]; 
		//------------------------------Shape-----------------------------------
		$sqlClr = "SELECT shape FROM dev_natural_diamonds WHERE shape != '' GROUP BY shape ORDER BY shape";
		$queryClr = $this->db->query($sqlClr);
		$resultClr = $queryClr->result_array();
		foreach($resultClr as $colr){
			$shp = str_replace(' ', '_', $colr['shape']);
			if(isset($_POST['shape_'.$shp]) AND !empty($_POST['shape_'.$shp])){
				$where_shape	= array('shape LIKE' => str_replace('_', ' ', $_POST['shape_'.$shp]));
				$where_diamonds	= array_merge($where_diamonds, $where_shape);
				print_r($where_diamonds);
				array_push($where_diamonds11,array('shape LIKE' => str_replace('_', ' ', $_POST['shape_'.$shp])));
			}
		}
		
		
		echo "<pre>";
		echo "where_diamonds";
		print_r($where_diamonds);
		echo "where_diamonds11";
		foreach($where_diamonds11 as $key=>$value){
		$where_diamonds	= array_merge($where_diamonds,$value);
		}
		print_r($where_diamonds);
		print_r($where_diamonds11);
		exit();
        //------------------------------Clarity-----------------------------------
        if( isset($_POST['clarity_I1']) AND !empty($_POST['clarity_I1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_I1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_IF']) AND !empty($_POST['clarity_IF']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_IF']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_SI1']) AND !empty($_POST['clarity_SI1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_SI1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_SI2']) AND !empty($_POST['clarity_SI2']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_SI2']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_SI3']) AND !empty($_POST['clarity_SI3']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_SI3']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VS1']) AND !empty($_POST['clarity_VS1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VS1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VS2']) AND !empty($_POST['clarity_VS2']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VS2']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VVS1']) AND !empty($_POST['clarity_VVS1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VVS1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VVS2']) AND !empty($_POST['clarity_VVS2']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VVS2']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_FL']) AND !empty($_POST['clarity_FL']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_FL']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        //------------------------------Color-----------------------------------
        if( isset($_POST['color_D']) AND !empty($_POST['color_D']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_D']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_E']) AND !empty($_POST['color_E']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_E']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_F']) AND !empty($_POST['color_F']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_F']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_G']) AND !empty($_POST['color_G']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_G']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_H']) AND !empty($_POST['color_H']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_H']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_I']) AND !empty($_POST['color_I']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_I']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_J']) AND !empty($_POST['color_J']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_J']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_K']) AND !empty($_POST['color_K']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_K']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_L']) AND !empty($_POST['color_L']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_L']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_M']) AND !empty($_POST['color_M']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_M']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_N']) AND !empty($_POST['color_N']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_N']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_Z']) AND !empty($_POST['color_Z']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_Z']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_Fancy_Color']) AND !empty($_POST['color_Fancy_Color']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_Fancy_Color']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		//------------------------------Cut-----------------------------------
        if( isset($_POST['cut_Excellent']) AND !empty($_POST['cut_Excellent']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Excellent'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Very_Good']) AND !empty($_POST['cut_Very_Good']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Very_Good'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Good']) AND !empty($_POST['cut_Good']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Good'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if( isset($_POST['cut_Ideal']) AND !empty($_POST['cut_Ideal']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Ideal'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Fair']) AND !empty($_POST['cut_Fair']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Fair'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Poor']) AND !empty($_POST['cut_Poor']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Poor'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if( isset($_POST['diamond_type_V']) AND !empty($_POST['diamond_type_V']) ){
            $where_type		    = array( 'vdbapp_id =' => '99999' );
            $where_diamonds			= array_merge($where_diamonds, $where_type);
        }
        if( isset($_POST['diamond_type_S']) AND !empty($_POST['diamond_type_S']) ){
            $where_type		    = array( 'vdbapp_id !=' => '99999' );
            $where_diamonds			= array_merge($where_diamonds, $where_type);
        }
        //------------------------------Carat-----------------------------------
        if( isset($_POST['carat_min']) AND !empty($_POST['carat_min']) ){
            $where_color		    =  array( 'ABS(carat) >=' => $_POST['carat_min'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['carat_max']) AND !empty($_POST['carat_max']) ){
            $where_color		    =  array( 'ABS(carat) <=' => $_POST['carat_max'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        //------------------------------Price-----------------------------------
		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){
			$amount_min	= array('ABS(total_price) >' => $_POST['amount_min']);
            $where_diamonds	= array_merge($where_diamonds, $amount_min);
        }
        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){
			if($_POST['amount_max'] == 9999){
				$amount_max	=  array('ABS(total_price) <' => 999990);
			}else{
				$amount_max	=  array('ABS(total_price) <' => $_POST['amount_max']);
			}
            $where_diamonds	= array_merge($where_diamonds, $amount_max);
        }
		$claritys = array('I1','SI3','SI2','SI1','VS2','VS1','VVS2','VVS1','FL','IF');
		$clarity = '';  
		$claritymin = 0;
		$claritymax = count($claritys);
		if(isset($_POST['clarity_min']) AND !empty($_POST['clarity_min'])){
			$claritymin = $_POST['clarity_min'];
        }
		if(isset($_POST['clarity_max']) AND !empty($_POST['clarity_max'])){
			$claritymax = $_POST['clarity_max'];
        }
		if($claritymin <= $claritymax) {
			$cont = '';
			for($i= $claritymin; $i<=$claritymax; $i++){
				if($i > 0){
					if($i == 100){ $cont = 11; }else{ $cont = str_replace("0","",$i)-1; }
					if(isset($claritys[$cont]) && $claritys[$cont] != '')$clarity .= "'".$claritys[$cont]."',";
				}
				$cont--;
			}
		}
		//------------------------------Color-----------------------------------
        if( isset($_POST['color_min']) AND !empty($_POST['color_min']) ){
            $where_color		    = array( 'color <=' => $this->get_color_name($_POST['color_min']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if( isset($_POST['color_max']) AND !empty($_POST['color_max']) ){
            $where_color		    = array( 'color >=' => $this->get_color_name($_POST['color_max']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('Stock_n LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'total_price';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'total_price';
			$sortby = 'ASC';
		}else{
			$sort = 'cut';
			$sortby = 'DESC';
		}
        $get_toal_data	=  $this->Diamondmodel->count_white_diamonds_table1($where_diamonds, $clarity, 'dev_natural_diamonds');
		$get_diamond_list	=  $this->Diamondmodel->getdata_white_diamonds1('dev_natural_diamonds', $where_diamonds, $clarity, $limit, $offset, $sort, $sortby);
		$nameArr = array();
        foreach($get_diamond_list as $diamonds){
// 			if($diamonds['image_url'] != ''){
// 				$view_shapeimage = $diamonds['image_url'];
// 				$diamond_shape      = $diamonds['shape'];
// 			}else{
				if($diamonds['shape'] == 'Round'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/actual-dime.jpg";
					$diamond_shape      = 'Round';
				}else if($diamonds['shape'] == 'Princess'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/princess.jpg";
					$diamond_shape      = 'Princess';
				}else if($diamonds['shape'] == 'Cushion'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/cushion_cut_diamond.jpg";
					$diamond_shape      = 'Cushion';
				}else if($diamonds['shape'] == 'Radiant'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/radiant.jpg";
					$diamond_shape      = 'Radiant';
				}else if($diamonds['shape'] == 'Emerald'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/emerald.jpg";
					$diamond_shape      = 'Emerald';
				}else if($diamonds['shape'] == 'Pear'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/pear.jpg";
					$diamond_shape      = 'Pear';
				}else if($diamonds['shape'] == 'Oval'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/oval.jpg";
					$diamond_shape      = 'Oval';
				}else if($diamonds['shape'] == 'Asscher'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/asscher.jpg";
					$diamond_shape      = 'Asscher';
				}else if($diamonds['shape'] == 'Marquise'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/marquise.jpg";
					$diamond_shape      = 'Marquise';
				}else if($diamonds['shape'] == 'Heart'){
					$view_shapeimage = "". SITE_URL ."images/shapes_images/heart.jpg";
					$diamond_shape      = 'Heart';
				}else{
					$view_shapeimage = "". SITE_URL ."img/diamond_shapes/dm_noimage.jpg";
					$diamond_shape      = '';
				}
// 			}
			$crts = !empty($diamonds['carat'])?$diamonds['carat']:'0.00';
            $make_html	= '<div class="diamond_result_content">
				<div class="col-sm-12 hover-jewelery-img-area" id="hover'.$diamonds['id'].'">
					<a href="'.SITE_URL.'diamonds/diamond_detail/'.$diamonds['id'].'/false">
						<img src="'.$view_shapeimage.'" alt="'.$diamonds['serialNumber'].' Diamond" class="detl-img1" />
						<img src="'.$view_shapeimage.'" alt="'.$diamonds['serialNumber'].' Diamond" class="detl-img2" />
					</a>
				</div>
				<script>
				$(document).ready(function() {
					$("#hover'.$diamonds['id'].'").on("mouseenter", function() {
						$("#hover'.$diamonds['id'].' img.detl-img2").css("display", "inline-block");
						$("#hover'.$diamonds['id'].' img.detl-img1").css("display", "none");
					}).on("mouseleave", function() {
						$("#hover'.$diamonds['id'].' img.detl-img1").css("display", "inherit");
						$("#hover'.$diamonds['id'].' img.detl-img2").css("display", "none");
					});
				});
				</script>
				<div class="col-sm-12" style="padding:0px 10px;text-align:center;">
					<div style="line-height: 16px;"><a href="'.SITE_URL.'diamonds/diamond_detail/'.$diamonds['id'].'/false" style="color: #0a2b49;"><b>'. $crts .'-Carat '.$diamonds['shape'].' Diamond</b></a></div>
					<div style="line-height: 16px;">';
						if($diamonds['cut'] != ''){
							$nameArr[] = $diamonds['cut'];
						}
						if($diamonds['clarity'] != ''){
							$nameArr[] = $diamonds['clarity'];
						}
						if($diamonds['color'] != ''){
							$nameArr[] = $diamonds['color'];
						}
						if(!empty($nameArr)){
							$make_html	.= implode(", ",$nameArr);
						}
					$make_html	.= '</div>
					<div style="line-height: 16px;"><b>SKU:</b> <a href="'.SITE_URL.'diamonds/diamond_detail/'.$diamonds['id'].'/false" style="color: #0a2b49;"> '.$diamonds['serialNumber'].'</a></div>
					<div class="add_tocart_btn">
						<span class="main_item_price">$'._nf($diamonds['total_price']).'</span>
						<span><a href="'.SITE_URL.'diamonds/diamond_detail/'.$diamonds['id'].'/false" class="addToCartBtn">View Details</a></span>
					</div>
					<div class="clear"></div>
				</div>
				<div class="clear"></div>
			</div>';
			$make_array  = array(
				'0'	=> $make_html
			); 
			$data[] = $make_array;
			$nameArr = array();
        }
		$json_data = array(
			"draw"            => isset($params['draw'])?intval($params['draw']):'',
			"recordsTotal"    => intval($get_toal_data),
			"recordsFiltered" => intval($get_toal_data),
			"data"            => $data
		);
	    echo json_encode($json_data);
    }
    

	function lab_diamonds_search_realtime($page_name=''){
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start']; 
		}else{
			$limit  = 21;
			$offset = 0;
		}
        $where_diamonds =  array('is_lab_diamond =' => '1','price >=' => 1);
		//------------------------------Shape-----------------------------------
		$sqlClr = "SELECT shape FROM dev_index WHERE is_lab_diamond = '1' AND fcolor_value = '' AND shape != '' GROUP BY shape ORDER BY shape";
		$queryClr = $this->db->query($sqlClr);
		$resultClr = $queryClr->result_array();
		foreach($resultClr as $colr){
			$shp = str_replace(' ', '_', $colr['shape']);
			if(isset($_POST['shape_'.$shp]) AND !empty($_POST['shape_'.$shp])){
				$where_shape	= array('shape LIKE' => str_replace('_', ' ', $_POST['shape_'.$shp]));
				$where_diamonds	= array_merge($where_diamonds, $where_shape);
			}
		}
        //------------------------------Clarity-----------------------------------
        if( isset($_POST['clarity_I1']) AND !empty($_POST['clarity_I1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $_POST['clarity_I1']);
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_IF']) AND !empty($_POST['clarity_IF']) ){
            $where_clarity		    = array( 'clarity LIKE' => $_POST['clarity_IF']);
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_SI1']) AND !empty($_POST['clarity_SI1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $_POST['clarity_SI1']);
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_SI2']) AND !empty($_POST['clarity_SI2']) ){
            $where_clarity		    = array( 'clarity LIKE' => $_POST['clarity_SI2']);
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_SI3']) AND !empty($_POST['clarity_SI3']) ){
            $where_clarity		    = array( 'clarity LIKE' => $_POST['clarity_SI3']);
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VS1']) AND !empty($_POST['clarity_VS1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $_POST['clarity_VS1']);
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VS2']) AND !empty($_POST['clarity_VS2']) ){
            $where_clarity		    = array( 'clarity LIKE' => $_POST['clarity_VS2']);
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VVS1']) AND !empty($_POST['clarity_VVS1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $_POST['clarity_VVS1']);
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VVS2']) AND !empty($_POST['clarity_VVS2']) ){
            $where_clarity		    = array( 'clarity LIKE' => $_POST['clarity_VVS2']);
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_FL']) AND !empty($_POST['clarity_FL']) ){
            $where_clarity		    = array( 'clarity LIKE' => $_POST['clarity_FL']);
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
		//------------------------------Color-----------------------------------
        if( isset($_POST['color_D']) AND !empty($_POST['color_D']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_D']);
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_E']) AND !empty($_POST['color_E']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_E']);
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_F']) AND !empty($_POST['color_F']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_F']);
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_G']) AND !empty($_POST['color_G']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_G']);
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_H']) AND !empty($_POST['color_H']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_H']);
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_I']) AND !empty($_POST['color_I']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_I']);
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_J']) AND !empty($_POST['color_J']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_J']);
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_K']) AND !empty($_POST['color_K']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_K']);
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_L']) AND !empty($_POST['color_L']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_L']);
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_M']) AND !empty($_POST['color_M']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_M']);
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_N']) AND !empty($_POST['color_N']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_N']);
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_Z']) AND !empty($_POST['color_Z']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_Z']);
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		//------------------------------Cut-----------------------------------
        if( isset($_POST['cut_Excellent']) AND !empty($_POST['cut_Excellent']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Excellent'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Very_Good']) AND !empty($_POST['cut_Very_Good']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Very_Good'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Good']) AND !empty($_POST['cut_Good']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Good'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if( isset($_POST['cut_Ideal']) AND !empty($_POST['cut_Ideal']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Ideal'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Fair']) AND !empty($_POST['cut_Fair']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Fair'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Poor']) AND !empty($_POST['cut_Poor']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Poor'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        //------------------------------Carat-----------------------------------
        if( isset($_POST['carat_min']) AND !empty($_POST['carat_min']) ){
            $where_color		    =  array( 'ABS(carat) >=' => $_POST['carat_min'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['carat_max']) AND !empty($_POST['carat_max']) ){
            $where_color		    =  array( 'ABS(carat) <=' => $_POST['carat_max'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        //------------------------------Price-----------------------------------
		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){
			$amount_min	= array('ABS(price) >' => $_POST['amount_min']);
            $where_diamonds	= array_merge($where_diamonds, $amount_min);
        }
        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){
			if($_POST['amount_max'] == 9999){
				$amount_max	=  array('ABS(price) <' => 999990);
			}else{
				$amount_max	=  array('ABS(price) <' => $_POST['amount_max']);
			}
            $where_diamonds	= array_merge($where_diamonds, $amount_max);
        }
        //------------------------------Clarity-----------------------------------
		$claritys = array('I1','SI3','SI2','SI1','VS2','VS1','VVS2','VVS1','FL','IF');
		$clarity = '';  
		$claritymin = 0;
		$claritymax = count($claritys);
		if(isset($_POST['clarity_min']) AND !empty($_POST['clarity_min'])){
			$claritymin = $_POST['clarity_min'];
        }
		if(isset($_POST['clarity_max']) AND !empty($_POST['clarity_max'])){
			$claritymax = $_POST['clarity_max'];
        }
		if($claritymin <= $claritymax) {
			$cont = '';
			for($i= $claritymin; $i<=$claritymax; $i++){
				if($i > 0){
					if($i == 100){ $cont = 11; }else{ $cont = str_replace("0","",$i)-1; }
					if(isset($claritys[$cont]) && $claritys[$cont] != '')$clarity .= "'".$claritys[$cont]."',";
				}
				$cont--;
			}
		}
		//------------------------------Color-----------------------------------
        if( isset($_POST['color_min']) AND !empty($_POST['color_min']) ){
            $where_color		    = array( 'color <=' => $this->get_color_name($_POST['color_min']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if( isset($_POST['color_max']) AND !empty($_POST['color_max']) ){
            $where_color		    = array( 'color >=' => $this->get_color_name($_POST['color_max']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('Stock_n LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'price';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'price';
			$sortby = 'ASC';
		}else{
			$sort = 'rand()';
			$sortby = '';
		}
        $get_toal_data	=  $this->Diamondmodel->count_white_diamonds_table($where_diamonds, $clarity, 'dev_index');
		$get_diamond_list	=  $this->Diamondmodel->getdata_white_diamonds('dev_index', $where_diamonds, $clarity, $limit, $offset, $sort, $sortby);
		$nameArr = array();
        foreach($get_diamond_list as $diamonds){
			if($diamonds['image_url'] != ''){
				$view_shapeimage	= $diamonds['image_url'];
				$diamond_shape      = $diamonds['shape'];
			}else{
				$view_shapeimage = "". SITE_URL ."resize.php/dm_noimage.jpg?width=180&height=180&image=/img/diamond_shapes/dm_noimage.jpg";
				//$view_shapeimage    = ''.SITE_URL.'img/diamond_shapes/dm_noimage.jpg';
				$diamond_shape      = '';
			}
			$crts = !empty($diamonds['carat'])?$diamonds['carat']:'0.00';
            $make_html	= '<div class="diamond_result_content">
				<div class="col-sm-12 hover-jewelery-img-area">
					<a href="'.SITE_URL.'diamonds/diamond_detail/'.$diamonds['Stock_n'].'/false">
						<img src="'.$view_shapeimage.'" alt="Lab Diamonds" style="width:176px;height: 182px;" />
						<img src="'.$view_shapeimage.'" alt="Lab Diamonds" class="detl-img2" />
					</a>
				</div>
				<div class="col-sm-12" style="padding:0px 10px;text-align:center;">
					<div style="line-height: 16px;"><b><a href="'.SITE_URL.'diamonds/diamond_detail/'.$diamonds['Stock_n'].'/false" style="color: #0a2b49;">'. $crts .'-Carat '.$diamonds['shape'].' Diamond</a></b></div>
					<div style="line-height: 16px;">';
						if($diamonds['cut'] != ''){
							$nameArr[] = $diamonds['cut'];
						}
				if($diamonds['clarity'] != ''){
							$nameArr[] = $diamonds['clarity'];
						}
						if($diamonds['color'] != ''){
							$nameArr[] = $diamonds['color'];
						}
						if(!empty($nameArr)){
							$make_html	.= implode(", ",$nameArr);
						}
					$make_html	.= '</div>
					<div style="line-height: 16px;"><b>SKU:</b> <a href="'.SITE_URL.'diamonds/diamond_detail/'.$diamonds['Stock_n'].'/false" style="color: #0a2b49;">'.$diamonds['lot'].'</a></div>
					<div class="add_tocart_btn">
						<span class="main_item_price">$'._nf($diamonds['price']).'</span>
						<span><a href="'.SITE_URL.'diamonds/diamond_detail/'.$diamonds['Stock_n'].'/false" class="addToCartBtn">View Details</a></span>
					</div>
					<div class="clear"></div>
				</div>
				<div class="clear"></div>
			</div>';
			$make_array  = array(
				'0'	=> $make_html
			); 
			$data[] = $make_array;
			$nameArr = array();
        }
		$json_data = array(
			"draw"            => intval($params['draw']),   
			"recordsTotal"    => intval($get_toal_data),  
			"recordsFiltered" => intval($get_toal_data),
			"data"            => $data
		);
	    echo json_encode($json_data);
    }
    
    
    function color_diamonds_search($page_name='') {
        if($page_name == ''){
            $data['diamond_page_name']          = 'color-diamonds-search';
        }else{
            $data['diamond_page_name']          = $page_name;
        }
        $data['title'] = "Color Diamond Engagement & Wedding Rings";
        $output = $this->load->view('diamond/color_diamonds_search', $data, true);
        $this->output($output, $data, true);
		$this->output->cache(120);
    }
    
    
    function color_diamond_detail($lot, $add_option='', $setting_id='') {
        //$lot		= urldecode($lot);
        //$setting_id	= urldecode($setting_id);
        $data['lot'] 	= $lot;
        $data['addoption']  = $add_option;
        $data['settingsid'] = $setting_id;
        $data['suplied_stone_link'] = '';
        
        if( !empty($setting_id) ) {
            $rowrings = $this->Catemodel->getRingsDetailViaId($setting_id);
            if( !empty($rowrings['supplied_stones']) ) {
                $data['suplied_stone_link'] = SITE_URL . 'jewelry/build_three_supplied_stone_ring/'.$lot.'/'.$add_option.'/'.$setting_id;
            }            
        }
       
        $row_detail = $this->Diamondmodel->getDetailsByLot3($lot);
		if(empty($row_detail)){
			redirect(base_url().'diamonds/diamonds-search');
		}
        $data['row_detail'] = $row_detail;
        
        
        $data['row_sdiamond'] = $this->Diamondmodel->getNewSimilarcolornatDiamonds($row_detail);
        
        $data['buynow_link'] = htmlspecialchars(SITE_URL.'jewelleries/addtoshoppingcart/');
        $addoption_arlist = array('addpendantsetings3stone','tothreestone');
        $data['shipping_row'] = $this->Commonmodel->getCompanyInfoRow('shipping-policy');             
        $data['finance_row']  = $this->Commonmodel->getCompanyInfoRow('finance-policy');             
        
        
        if( in_array($add_option,$addoption_arlist)) {
			$this->session->set_userdata('ctcart_value', $row_detail['carat']);
			$this->session->set_userdata('center_dmid', $row_detail['lot']);
			$this->session->set_userdata('shape', $row_detail['shape']);
        }
        $image_path = config_item('base_url').'images/shapes_images/';
        $coloredm_imgpath = config_item('base_url').'img/diamond_shapes/';
        $data['diamond_shape'] = view_shape_value($view_diamondimg, $row_detail['shape']);
        
        $image_dmshape = strtolower($data['diamond_shape']);
        $image_cltype = getDiamondColr($row_detail['fcolor_value']);
        // if($row_detail['fcolor_value'] != '' && $setting_id === 'fancy_color') {
        //         $data['diamond_type'] = 'Colored Diamond';
        //         $shape_image = $coloredm_imgpath.$image_cltype.'_'.$image_dmshape.'.jpg'; //echo $shape_image;exit;
        //         $data['view_shapeimage'] = ( getimagesize($shape_image) ? $shape_image : $coloredm_imgpath.'dm_noimage.jpg' );
        // } else {
                $data['diamond_type'] = 'White Diamond';
                $data['view_shapeimage'] = $image_path.$view_diamondimg;
        // }
        //// save setting id
        if(isset($setting_id) && !empty($setting_id)) {
                $this->session->set_userdata('setings_id', $setting_id);
        }		
        $data ['extraheader'] = '<link type="text/css" href="' . config_item('base_url') . 'css/tabs_style.css" rel="stylesheet" />';
        $data ['extraheader'] .= '<link type="text/css" href="' . config_item('base_url') . 'css/nanoscroller.css" rel="stylesheet" />';
        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/organictabs.jquery.js" type="text/javascript"></script>';
        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/jquery.nanoscroller.js" type="text/javascript"></script>';
        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/angular.min.js" type="text/javascript"></script>';
        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/common_function.js" type="text/javascript"></script>';
        $arpendant_option = array('addpendantsetings3stone','tothreestone');
        
        if(in_array($add_option, $arpendant_option)) {
        $data ['pendanType'] = 'threestone';
        $data ['pendanStep'] = 2;
        $this->session->set_userdata('diamond_view', current_url());
        } else {
        $data ['pendanType'] = $this->session->userdata('pendant_option');
        $data ['pendanStep'] = 2;
        }
        
        //$data ['listComparedDimaond'] = $this->viewCompareListBySesion('return', $add_option, $setting_id);
        
        $this->session->set_userdata('diamnd_id', $lot);
        $data['setting_ring_id']   = $this->session->userdata('ringID');
        $ring_cate_id   = $this->session->userdata('ring_cate_id');
		$ringrq_fields = $this->session->userdata('rqring_fields');
        if(isset($ringrq_fields['image_vurl']) && !empty($ringrq_fields['image_vurl'])) {
            $data['setting_image'] = $ringrq_fields['image_vurl'];
        } else {
            $data['setting_image'] = SITE_URL.'img/page_img/no_image.jpg';
        }
		if(isset($ringrq_fields['ring_price']) && !empty($ringrq_fields['ring_price']) ) {
            $data['setting_price'] = _nf($ringrq_fields['ring_price'], 2);
        } else {
            $data['setting_price'] = '0.00';
        }
        $hearts_collection = $this->session->userdata('hearts_collection');
        if(isset($hearts_collection) && !empty($hearts_collection) ) {
            $data['view_link'] = SITE_URL . 'heartdiamond/collection_ring_detail/'.$data['setting_ring_id'];
        } else {
            $data['view_link'] = SITE_URL . 'site/engagementRingDetail/'.$ring_cate_id.'/'.$data['setting_ring_id'];
        }
        if( $add_option == 'addtoring' ) {
            $this->session->set_userdata('build_ring', 'addtoring');
        }
		$query4 = $this->db->query("SELECT id,name,image,image_path,price,description,costar_id,overnight_id,dev_us_id,stuller_id FROM `dev_engagement_rings` WHERE price >= 1 ORDER BY RAND() LIMIT 3");
		$data['section3']  = $query4->result_array();
        $output = $this->load->view('diamond/viewcolordiamond_detail', $data, true);
        $this->output($output, $data);
		$this->output->cache(120);
    }
    
    function color_lab_diamond_detail($lot, $add_option='', $setting_id='') {
        //$lot		= urldecode($lot);
        //$setting_id	= urldecode($setting_id);
        $data['lot'] 	= $lot;
        $data['addoption']  = $add_option;
        $data['settingsid'] = $setting_id;
        $data['suplied_stone_link'] = '';
        
        if( !empty($setting_id) ) {
            $rowrings = $this->Catemodel->getRingsDetailViaId($setting_id);
            if( !empty($rowrings['supplied_stones']) ) {
                $data['suplied_stone_link'] = SITE_URL . 'jewelry/build_three_supplied_stone_ring/'.$lot.'/'.$add_option.'/'.$setting_id;
            }            
        }
       
        $row_detail = $this->Diamondmodel->getDetailsByLot4($lot);
		if(empty($row_detail)){
			redirect(base_url().'diamonds/diamonds-search');
		}
        $data['row_detail'] = $row_detail;
        
        
        $data['row_sdiamond'] = $this->Diamondmodel->getNewSimilarcolorlabDiamonds($row_detail);
        
        $data['buynow_link'] = htmlspecialchars(SITE_URL.'jewelleries/addtoshoppingcart/');
        $addoption_arlist = array('addpendantsetings3stone','tothreestone');
        $data['shipping_row'] = $this->Commonmodel->getCompanyInfoRow('shipping-policy');             
        $data['finance_row']  = $this->Commonmodel->getCompanyInfoRow('finance-policy');             
        
        
        if( in_array($add_option,$addoption_arlist)) {
			$this->session->set_userdata('ctcart_value', $row_detail['carat']);
			$this->session->set_userdata('center_dmid', $row_detail['lot']);
			$this->session->set_userdata('shape', $row_detail['shape']);
        }
        $image_path = config_item('base_url').'images/shapes_images/';
        $coloredm_imgpath = config_item('base_url').'img/diamond_shapes/';
        $data['diamond_shape'] = view_shape_value($view_diamondimg, $row_detail['shape']);
        
        $image_dmshape = strtolower($data['diamond_shape']);
        $image_cltype = getDiamondColr($row_detail['fcolor_value']);
        // if($row_detail['fcolor_value'] != '' && $setting_id === 'fancy_color') {
        //         $data['diamond_type'] = 'Colored Diamond';
        //         $shape_image = $coloredm_imgpath.$image_cltype.'_'.$image_dmshape.'.jpg'; //echo $shape_image;exit;
        //         $data['view_shapeimage'] = ( getimagesize($shape_image) ? $shape_image : $coloredm_imgpath.'dm_noimage.jpg' );
        // } else {
                $data['diamond_type'] = 'White Diamond';
                $data['view_shapeimage'] = $image_path.$view_diamondimg;
        // }
        //// save setting id
        if(isset($setting_id) && !empty($setting_id)) {
                $this->session->set_userdata('setings_id', $setting_id);
        }		
        $data ['extraheader'] = '<link type="text/css" href="' . config_item('base_url') . 'css/tabs_style.css" rel="stylesheet" />';
        $data ['extraheader'] .= '<link type="text/css" href="' . config_item('base_url') . 'css/nanoscroller.css" rel="stylesheet" />';
        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/organictabs.jquery.js" type="text/javascript"></script>';
        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/jquery.nanoscroller.js" type="text/javascript"></script>';
        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/angular.min.js" type="text/javascript"></script>';
        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/common_function.js" type="text/javascript"></script>';
        $arpendant_option = array('addpendantsetings3stone','tothreestone');
        
        if(in_array($add_option, $arpendant_option)) {
        $data ['pendanType'] = 'threestone';
        $data ['pendanStep'] = 2;
        $this->session->set_userdata('diamond_view', current_url());
        } else {
        $data ['pendanType'] = $this->session->userdata('pendant_option');
        $data ['pendanStep'] = 2;
        }
        
        //$data ['listComparedDimaond'] = $this->viewCompareListBySesion('return', $add_option, $setting_id);
        
        $this->session->set_userdata('diamnd_id', $lot);
        $data['setting_ring_id']   = $this->session->userdata('ringID');
        $ring_cate_id   = $this->session->userdata('ring_cate_id');
		$ringrq_fields = $this->session->userdata('rqring_fields');
        if(isset($ringrq_fields['image_vurl']) && !empty($ringrq_fields['image_vurl'])) {
            $data['setting_image'] = $ringrq_fields['image_vurl'];
        } else {
            $data['setting_image'] = SITE_URL.'img/page_img/no_image.jpg';
        }
		if(isset($ringrq_fields['ring_price']) && !empty($ringrq_fields['ring_price']) ) {
            $data['setting_price'] = _nf($ringrq_fields['ring_price'], 2);
        } else {
            $data['setting_price'] = '0.00';
        }
        $hearts_collection = $this->session->userdata('hearts_collection');
        if(isset($hearts_collection) && !empty($hearts_collection) ) {
            $data['view_link'] = SITE_URL . 'heartdiamond/collection_ring_detail/'.$data['setting_ring_id'];
        } else {
            $data['view_link'] = SITE_URL . 'site/engagementRingDetail/'.$ring_cate_id.'/'.$data['setting_ring_id'];
        }
        if( $add_option == 'addtoring' ) {
            $this->session->set_userdata('build_ring', 'addtoring');
        }
		$query4 = $this->db->query("SELECT id,name,image,image_path,price,description,costar_id,overnight_id,dev_us_id,stuller_id FROM `dev_engagement_rings` WHERE price >= 1 ORDER BY RAND() LIMIT 3");
		$data['section3']  = $query4->result_array();
        $output = $this->load->view('diamond/viewcolorlabdiamond_detail', $data, true);
        $this->output($output, $data);
		$this->output->cache(120);
    }
    
    function color_labs_diamonds_search($page_name='') {
        if($page_name == ''){
            $data['diamond_page_name']          = 'color-diamonds-search';
        }else{
            $data['diamond_page_name']          = $page_name;
        }
        $data['title'] = "Color Diamond Engagement & Wedding Rings";
        $output = $this->load->view('diamond/color_lab_diamonds_search1', $data, true);
        $this->output($output, $data, true);
		$this->output->cache(120);
    }
    
    function color_diamonds_search_realtime(){
        
        $params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start']; 
		}else{
			$limit  = 21;
			$offset = 0;
		}
        $where_diamonds =  array('total_price >=' => 0);
        
        //print_r($_POST);
        if($_POST['amount_min']!='' && $_POST['amount_max']!=''){
            
            if($_POST['amount_max'] == '9999'){
                $where_diamonds = array('total_price >=' => $_POST['amount_min'],'total_price<='=>999999999);
                
            }else{
                $where_diamonds = array('total_price >=' => $_POST['amount_min'],'total_price<='=>$_POST['amount_max']);
            }
        }
		$sqlClr = "SELECT shape FROM dev_color_natural_diamonds WHERE shape != '' GROUP BY shape ORDER BY shape";
		$queryClr = $this->db->query($sqlClr);
		$resultClr = $queryClr->result_array();
		$wherein1 = array();
			$resultClr[]= ['shape' => 'ASSCHER'];
$resultClr[]= ['shape' => 'CUSHION'];
$resultClr[]= ['shape' => 'CUSHION_MODIFIED'];
$resultClr[]= ['shape' => 'EMERALD'];
$resultClr[]= ['shape' => 'HEART'];
$resultClr[]= ['shape' => 'MARQUISE'];
$resultClr[]= ['shape' => 'OVAL'];
$resultClr[]= ['shape' => 'PEAR'];
$resultClr[]= ['shape' => 'PRINCESS'];
$resultClr[]= ['shape' => 'RADIANT'];
$resultClr[]= ['shape' => 'ROUND'];
$resultClr[]= ['shape' => 'SQUARE'];
$resultClr[]= ['shape' => 'SQUARE_RA.DIANT'];
$resultClr[]= ['shape' => 'TRILLIANT'];
		 $resultClr = array_map("unserialize", array_unique(array_map("serialize", $resultClr)));
		 
		foreach($resultClr as $colr){
			$shp = $colr['shape']; //str_replace(' ', '_', $colr['shape']);
			if(isset($_POST['shape_'.$shp]) AND !empty($_POST['shape_'.$shp])){
				$wherein1[] = str_replace('_', ' ', $_POST['shape_'.$shp]);
			}
		}
		
		
		$sqlClr = "SELECT fancy_color FROM dev_color_natural_diamonds WHERE fancy_color != '' GROUP BY fancy_color ORDER BY fancy_color";
		$queryClr = $this->db->query($sqlClr);
		$resultClr = $queryClr->result_array();
		$wherein2 = array();
		
		$resultClr[] = ['fancy_color' => 'GRAY'];
$resultClr[] = ['fancy_color' => 'WHITE'];
$resultClr[] = ['fancy_color' => 'BROWN'];
$resultClr[] = ['fancy_color' => 'BLACK'];
$resultClr[] = ['fancy_color' => 'YELLOW'];
$resultClr[] = ['fancy_color' => 'GREEN'];
$resultClr[] = ['fancy_color' => 'ORANGE'];
$resultClr[] = ['fancy_color' => 'PINK'];
$resultClr[] = ['fancy_color' => 'COGNAC'];
$resultClr[] = ['fancy_color' => 'PURPLE'];
$resultClr[] = ['fancy_color' => 'RED'];
$resultClr[] = ['fancy_color' => 'CHAMPAGNE'];
 $resultClr = array_map("unserialize", array_unique(array_map("serialize", $resultClr)));
		foreach($resultClr as $colr){
			$shp = ucfirst(strtolower($colr['fancy_color'])); //str_replace(' ', '_', $colr['fancy_color']);
			if(isset($_POST['color_'.$shp]) AND !empty($_POST['color_'.$shp])){
				$wherein2[] = str_replace('_', ' ', $_POST['color_'.$shp]);
			}
		}
		
		$sqlClr = "SELECT clarity FROM dev_color_natural_diamonds WHERE clarity != '' GROUP BY clarity ORDER BY clarity";
		$queryClr = $this->db->query($sqlClr);
		$resultClr = $queryClr->result_array();
		$wherein3 = array();
		foreach($resultClr as $colr){
			$shp = str_replace(' ', '_', $colr['clarity']);
			if(isset($_POST['clarity_'.$shp]) AND !empty($_POST['clarity_'.$shp])){
				$wherein3[] = str_replace('_', ' ', $colr['clarity']);
			}
		}
		
		//------------------------------Cut-----------------------------------
        if( isset($_POST['cut_Excellent']) AND !empty($_POST['cut_Excellent']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Excellent'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Very_Good']) AND !empty($_POST['cut_Very_Good']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Very_Good'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Good']) AND !empty($_POST['cut_Good']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Good'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if( isset($_POST['cut_Ideal']) AND !empty($_POST['cut_Ideal']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Ideal'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Fair']) AND !empty($_POST['cut_Fair']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Fair'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Poor']) AND !empty($_POST['cut_Poor']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Poor'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		
		$wherein4 = array();
		
		
		if($_POST['diamond_type_V']!=''){
		    $wherein4[] = 'dbnd';
		}
		
		if($_POST['diamond_type_S']!=''){
		    $wherein4[] = 'dbns';
		}
        $sqlClr = "SELECT fancy_color FROM dev_color_natural_diamonds WHERE fancy_color != '' GROUP BY fancy_color ORDER BY fancy_color";
		$queryClr = $this->db->query($sqlClr);
		$resultClr = $queryClr->result_array();
		$wherein5 = array();
		foreach($resultClr as $colr){
			$shp = str_replace(' ', '_', $colr['fancy_color']);
			
			if(isset($_POST['color_'.$shp]) AND !empty($_POST['color_'.$shp])){
				$wherein5[] = str_replace('_', ' ',$_POST['color_'.$shp]);
				
			}
		}
		
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('id LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
        
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'total_price';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'total_price';
			$sortby = 'ASC';
		}else{
			$sort = 'cut';
			$sortby = 'DESC';
		}
        $get_toal_data =  $this->Diamondmodel->count_gemstones_table4($where_diamonds, $wherein1, $wherein2,$wherein3,$wherein4,$wherein5, 'dev_color_natural_diamonds');
        
		$get_diamond_list =  $this->Diamondmodel->getdata_gemstones4('dev_color_natural_diamonds', $where_diamonds, $wherein1, $wherein2,$wherein3,$wherein4,$wherein5, $limit, $offset, $sort, $sortby);
 	
		$nameArr = array();
        foreach($get_diamond_list as $diamonds){
			if($diamonds['image'] != ''){
				$view_shapeimage = $diamonds['image'];
				$diamond_shape      = $diamonds['shape'];
				if($diamonds['diamond_type'] == 'dbdl'){
			        $view_shapeimage = $diamonds['image'];
    				$diamond_shape      = $diamonds['shape'];
			        if (preg_match('~(\.png|gif|jpe?g|bmp)$', $diamonds['image'])) {
                        $view_shapeimage = $diamonds['image'];
				        $diamond_shape      = $diamonds['shape'];
                    }
                    else {
                        if($diamond_shape    ==  'Asscher'){
                            $view_shapeimage = 'https://meteor.stullercloud.com/das/126005804?$geminfo$';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        else if($diamond_shape    ==  'CUSHION'){
                            $view_shapeimage = 'https://viw-us.s3.amazonaws.com/2044037-017/still.jpg';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        else if($diamond_shape    ==  'ROUND'){
                            $view_shapeimage = 'https://videos.gem360.in/imaged/1605241732-E34A-864D/still.jpg';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        
                        else if($diamond_shape    ==  'EMERALD'){
                            $view_shapeimage = 'https://v360.in/V360Images.aspx?cid=RAH&d=23LA-0063';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        
                        else if($diamond_shape    ==  'HEART'){
                            $view_shapeimage = 'https://meteor.stullercloud.com/das/131339337?$geminfo$';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        
                        else if($diamonds['shape'] == 'Marquise'){
                            $view_shapeimage = "https://view.gem360.in/gem360/2605220454-10678/thumb.jpg";
                            $diamond_shape      = $diamonds['shape'];
                        }
                        
                        else if($diamonds['shape'] == 'OVAL'){
                            $view_shapeimage = "https://v360.diamonds/c/48cd6dcb-2aeb-4b10-84f7-f1ac2f104a73?m=t&a=618495033";
                            $diamond_shape      = $diamonds['shape'];
                        }
                        else if($diamonds['shape'] == 'TRILLIANT'){
        					$view_shapeimage = "https://v360.diamonds/c/32ab57a5-3653-4005-ae11-b58ca8cc9c0f?m=t&a=Ngx-15-1105-B";
        					$diamond_shape      = 'TRILLIANT';
        				}
                    }
			    }else{
			        $view_shapeimage = $diamonds['image'];
				    $diamond_shape      = $diamonds['shape'];
			    }
			}else{
				if($diamonds['shape'] == 'Round'){
					$view_shapeimage = "https://videos.gem360.in/imaged/1605241732-E34A-864D/still.jpg";
					$diamond_shape      = 'Round';
				}else if($diamonds['shape'] == 'Princess'){
					$view_shapeimage = "https://ctsurat.in/imaged/LG633499623/still.jpg";
					$diamond_shape      = 'Princess';
				}else if($diamonds['shape'] == 'Cushion'){
				    
					$view_shapeimage = 'https://meteor.stullercloud.com/das/130191399?$geminfo$';
					$diamond_shape      = 'Cushion';
				}else if($diamonds['shape'] == 'Radiant'){
					$view_shapeimage = "". SITE_URL ."resize.php/radiant.jpg?width=240&height=183&image=/images/shapes_images/radiant.jpg";
					$diamond_shape      = 'Radiant';
				}else if($diamonds['shape'] == 'Emerald'){
					$view_shapeimage = "https://meteor.stullercloud.com/das/131127681?$geminfo$";
					$diamond_shape      = 'Emerald';
				}else if($diamonds['shape'] == 'Pear'){
					$view_shapeimage = "https://meteor.stullercloud.com/das/116519565?$geminfo$";
					$diamond_shape      = 'Pear';
				}else if($diamonds['shape'] == 'Oval'){
					$view_shapeimage = "https://v360.diamonds/c/48cd6dcb-2aeb-4b10-84f7-f1ac2f104a73?m=t&a=618495033";
					$diamond_shape      = 'Oval';
				}else if($diamonds['shape'] == 'Asscher'){
					//$view_shapeimage = "". SITE_URL ."resize.php/asscher.jpg?width=240&height=183&image=/images/shapes_images/asscher.jpg";
					$view_shapeimage = 'https://meteor.stullercloud.com/das/126005804?$geminfo$';
					$diamond_shape      = 'Asscher';
				}else if($diamonds['shape'] == 'Marquise'){
					$view_shapeimage = "https://view.gem360.in/gem360/2605220454-10678/thumb.jpg";
					$diamond_shape      = 'Marquise';
				}else if($diamonds['shape'] == 'Heart'){
					$view_shapeimage = "https://meteor.stullercloud.com/das/131339337?$geminfo$";
					$diamond_shape      = 'Heart';
				}
				
				else if($diamonds['shape'] == 'TRILLIANT'){
					$view_shapeimage = "https://v360.diamonds/c/32ab57a5-3653-4005-ae11-b58ca8cc9c0f?m=t&a=Ngx-15-1105-B";
					$diamond_shape      = 'TRILLIANT';
				}else{
				// 	$view_shapeimage = "". SITE_URL ."resize.php/dm_noimage.jpg?width=240&height=183&image=/img/diamond_shapes/dm_noimage.jpg";
				        // if($diamond_shape    ==  'Asscher'){
            //                 $view_shapeimage = 'https://meteor.stullercloud.com/das/126005804?$geminfo$';
            //                 //$diamond_shape      = $diamonds['shape'];
            //             }
            //             else if($diamond_shape    ==  'CUSHION'){
            //                 $view_shapeimage = 'https://meteor.stullercloud.com/das/130191399?$geminfo$';
            //                 //$diamond_shape      = $diamonds['shape'];
            //             }
				    $view_shapeimage = 'https://meteor.stullercloud.com/das/126005804?$geminfo$';
					$diamond_shape      = '';
				}
			}
			$crts = !empty($diamonds['carat'])?$diamonds['carat']:'0.00';
            $make_html	= '<div class="diamond_result_content">
					<div class="col-sm-12 hover-jewelery-img-area">
						<a href="'.SITE_URL.'diamonds/color_diamond_detail/'.$diamonds['stock_id'].'/false">
							<img src="'.$view_shapeimage.'" alt="Engagement Ring" style="width:176px;border:solid 1px #ECECEC;height: 182px;" />
							<img src="'.$view_shapeimage.'" alt="Engagement Ring" class="detl-img2" />
						</a>
					</div>
					<div class="col-sm-12" style="padding:0px 10px;text-align:center;">
						<div><b><a href="'.SITE_URL.'diamonds/color_diamond_detail/'.$diamonds['stock_id'].'/false" style="color: #0a2b49;">'. $crts .'-Carat '.$diamonds['shape'].' Diamond</a></b></div>
						<div>';
							if($diamonds['cut'] != ''){
								$nameArr[] = $diamonds['cut'];
							}
							if($diamonds['clarity'] != ''){
								$nameArr[] = $diamonds['clarity'];
							}
							if($diamonds['fancy_color'] != ''){
								$nameArr[] = $diamonds['fancy_color'];
							}
							if(!empty($nameArr)){
								$make_html	.= implode(", ",$nameArr);
							}
							
						$make_html	.= '</div>
						<div style="line-height: 16px;"><b>SKU:</b> <a href="'.SITE_URL.'diamonds/color_diamond_detail/'.$diamonds['stock_id'].'/false" style="color: #0a2b49;">'.$diamonds['stock_id'].'</a></div>
						<div class="add_tocart_btn">
							<span class="main_item_price">$'._nf($diamonds['total_price']).'</span>
							<span><a href="'.SITE_URL.'diamonds/color_diamond_detail/'.$diamonds['stock_id'].'/false" class="addToCartBtn">View Details</a></span>
						</div>
						<div class="clear"></div>
					</div>
					<div class="clear"></div>
				</div>';
				$make_array  = array(
					'0'	=> $make_html
				); 
				$data[] = $make_array;
				$nameArr = array();
        }
		$json_data = array(
			"draw"            => isset($params['draw'])?intval($params['draw']):'',
			"recordsTotal"    => intval($get_toal_data),
			"recordsFiltered" => intval($get_toal_data),
			"data"            => $data
		);
	    echo json_encode($json_data);
	    
    }
    
    function color_diamonds_search_realtime1(){
        $params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start']; 
		}else{
			$limit  = 21;
			$offset = 0;
		}
        $where_diamonds =  array('total_price >=' => 0);
        
        //print_r($_POST);
        if($_POST['amount_min']!='' && $_POST['amount_max']!=''){
            
            if($_POST['amount_max'] == '9999'){
                $where_diamonds = array('total_price >=' => $_POST['amount_min'],'total_price<='=>999999999);
                
            }else{
                $where_diamonds = array('total_price >=' => $_POST['amount_min'],'total_price<='=>$_POST['amount_max']);
            }
        }
		$sqlClr = "SELECT shape FROM dev_color_natural_diamonds WHERE shape != '' GROUP BY shape ORDER BY shape";
		$queryClr = $this->db->query($sqlClr);
		$resultClr = $queryClr->result_array();
		$wherein1 = array();
		
		$resultClr[]= ['shape' => 'ASSCHER'];
$resultClr[]= ['shape' => 'CUSHION'];
$resultClr[]= ['shape' => 'CUSHION_MODIFIED'];
$resultClr[]= ['shape' => 'EMERALD'];
$resultClr[]= ['shape' => 'HEART'];
$resultClr[]= ['shape' => 'MARQUISE'];
$resultClr[]= ['shape' => 'OVAL'];
$resultClr[]= ['shape' => 'PEAR'];
$resultClr[]= ['shape' => 'PRINCESS'];
$resultClr[]= ['shape' => 'RADIANT'];
$resultClr[]= ['shape' => 'ROUND'];
$resultClr[]= ['shape' => 'SQUARE'];
$resultClr[]= ['shape' => 'SQUARE_RADIANT'];
$resultClr[]= ['shape' => 'TRILLIANT'];
$resultClr = array_map("unserialize", array_unique(array_map("serialize", $resultClr)));
		foreach($resultClr as $colr){
			$shp =  $colr['shape'];
			if(isset($_POST['shape_'.$shp]) AND !empty($_POST['shape_'.$shp])){
				$wherein1[] = str_replace('_', ' ', $_POST['shape_'.$shp]);
			}
		}
		
		
	
		
		$sqlClr = "SELECT clarity FROM dev_color_natural_diamonds WHERE clarity != '' GROUP BY clarity ORDER BY clarity";
		$queryClr = $this->db->query($sqlClr);
		$resultClr = $queryClr->result_array();
		$wherein3 = array();
		foreach($resultClr as $colr){
			$shp = str_replace(' ', '_', $colr['clarity']);
			if(isset($_POST['clarity_'.$shp]) AND !empty($_POST['clarity_'.$shp])){
				$wherein3[] = str_replace('_', ' ', $colr['clarity']);
			}
		}
		
		
		$wherein4 = array();
		
// 		if($_POST['diamond_type_V']!=''){
// 		    $wherein4[] = 'dbnd';
// 		}
		
// 		if($_POST['diamond_type_S']!=''){
// 		    $wherein4[] = 'dbns';
// 		}
        $sqlClr = "SELECT fancy_color FROM dev_color_natural_diamonds WHERE fancy_color != '' GROUP BY fancy_color ORDER BY fancy_color";
		$queryClr = $this->db->query($sqlClr);
		$resultClr = $queryClr->result_array();
		$wherein5 = array();
		
		$resultClr[] = ['fancy_color' => 'GRAY'];
$resultClr[] = ['fancy_color' => 'WHITE'];
$resultClr[] = ['fancy_color' => 'BROWN'];
$resultClr[] = ['fancy_color' => 'BLACK'];
$resultClr[] = ['fancy_color' => 'YELLOW'];
$resultClr[] = ['fancy_color' => 'GREEN'];
$resultClr[] = ['fancy_color' => 'ORANGE'];
$resultClr[] = ['fancy_color' => 'PINK'];
$resultClr[] = ['fancy_color' => 'COGNAC'];
$resultClr[] = ['fancy_color' => 'PURPLE'];
$resultClr[] = ['fancy_color' => 'RED'];
$resultClr[] = ['fancy_color' => 'CHAMPAGNE'];
 $resultClr = array_map("unserialize", array_unique(array_map("serialize", $resultClr)));
		foreach($resultClr as $colr){
			$shp = ucfirst(strtolower($colr['fancy_color'])); //str_replace(' ', '_', $colr['fancy_color']);
			
			if(isset($_POST['color_'.$shp]) AND !empty($_POST['color_'.$shp])){
				$wherein5[] = str_replace('_', ' ',$_POST['color_'.$shp]);
				
			}
		}
		
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('id LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
        
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'total_price';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'total_price';
			$sortby = 'ASC';
		}else{
			$sort = 'cut';
			$sortby = 'DESC';
		}
		
		
		 $where_diamonds =  array('total_price >=' => 1);
		//------------------------------Shape-----------------------------------
		$sqlClr = "SELECT shape FROM dev_index WHERE fcolor_value = '' AND shape != '' GROUP BY shape ORDER BY shape";
		$queryClr = $this->db->query($sqlClr);
		$resultClr = $queryClr->result_array();
		foreach($resultClr as $colr){
			$shp = str_replace(' ', '_', $colr['shape']);
			if(isset($_POST['shape_'.$shp]) AND !empty($_POST['shape_'.$shp])){
				$where_shape	= array('shape LIKE' => str_replace('_', ' ', $_POST['shape_'.$shp]));
				$where_diamonds	= array_merge($where_diamonds, $where_shape);
			}
		}
        //------------------------------Clarity-----------------------------------
        if( isset($_POST['clarity_I1']) AND !empty($_POST['clarity_I1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_I1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_IF']) AND !empty($_POST['clarity_IF']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_IF']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_SI1']) AND !empty($_POST['clarity_SI1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_SI1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_SI2']) AND !empty($_POST['clarity_SI2']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_SI2']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_SI3']) AND !empty($_POST['clarity_SI3']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_SI3']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VS1']) AND !empty($_POST['clarity_VS1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VS1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VS2']) AND !empty($_POST['clarity_VS2']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VS2']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VVS1']) AND !empty($_POST['clarity_VVS1']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VVS1']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_VVS2']) AND !empty($_POST['clarity_VVS2']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_VVS2']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        if( isset($_POST['clarity_FL']) AND !empty($_POST['clarity_FL']) ){
            $where_clarity		    = array( 'clarity LIKE' => $this->get_clarity_name($_POST['clarity_FL']) );
            $where_diamonds			= array_merge($where_diamonds, $where_clarity);
        }
        //------------------------------Color-----------------------------------
        if( isset($_POST['color_D']) AND !empty($_POST['color_D']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_D'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_E']) AND !empty($_POST['color_E']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_E'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_F']) AND !empty($_POST['color_F']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_F'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_G']) AND !empty($_POST['color_G']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_G'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_H']) AND !empty($_POST['color_H']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_H'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_I']) AND !empty($_POST['color_I']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_I'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_J']) AND !empty($_POST['color_J']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_J'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_K']) AND !empty($_POST['color_K']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_K'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_L']) AND !empty($_POST['color_L']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_L'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_M']) AND !empty($_POST['color_M']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_M'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_N']) AND !empty($_POST['color_N']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_N'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_Z']) AND !empty($_POST['color_Z']) ){
            $where_color		    = array( 'color LIKE' => $_POST['color_Z'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['color_Fancy_Color']) AND !empty($_POST['color_Fancy_Color']) ){
            $where_color		    = array( 'color LIKE' => $this->get_color_name($_POST['color_Fancy_Color']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		//------------------------------Cut-----------------------------------
        if( isset($_POST['cut_Excellent']) AND !empty($_POST['cut_Excellent']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Excellent'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Very_Good']) AND !empty($_POST['cut_Very_Good']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Very_Good'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Good']) AND !empty($_POST['cut_Good']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Good'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if( isset($_POST['cut_Ideal']) AND !empty($_POST['cut_Ideal']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Ideal'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Fair']) AND !empty($_POST['cut_Fair']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Fair'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['cut_Poor']) AND !empty($_POST['cut_Poor']) ){
            $where_color		    = array( 'cut LIKE' => $_POST['cut_Poor'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        //------------------------------Carat-----------------------------------
        if( isset($_POST['carat_min']) AND !empty($_POST['carat_min']) ){
            $where_color		    =  array( 'ABS(carat) >=' => $_POST['carat_min'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        if( isset($_POST['carat_max']) AND !empty($_POST['carat_max']) ){
            $where_color		    =  array( 'ABS(carat) <=' => $_POST['carat_max'] );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
        //------------------------------Price-----------------------------------
		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){
			$amount_min	= array('ABS(total_price) >' => $_POST['amount_min']);
            $where_diamonds	= array_merge($where_diamonds, $amount_min);
        }
        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){
			if($_POST['amount_max'] == 9999){
				$amount_max	=  array('ABS(total_price) <' => 999990);
			}else{
				$amount_max	=  array('ABS(total_price) <' => $_POST['amount_max']);
			}
            $where_diamonds	= array_merge($where_diamonds, $amount_max);
        }
		$claritys = array('I1','SI3','SI2','SI1','VS2','VS1','VVS2','VVS1','FL','IF');
		$clarity = '';  
		$claritymin = 0;
		$claritymax = count($claritys);
		if(isset($_POST['clarity_min']) AND !empty($_POST['clarity_min'])){
			$claritymin = $_POST['clarity_min'];
        }
		if(isset($_POST['clarity_max']) AND !empty($_POST['clarity_max'])){
			$claritymax = $_POST['clarity_max'];
        }
		if($claritymin <= $claritymax) {
			$cont = '';
			for($i= $claritymin; $i<=$claritymax; $i++){
				if($i > 0){
					if($i == 100){ $cont = 11; }else{ $cont = str_replace("0","",$i)-1; }
					if(isset($claritys[$cont]) && $claritys[$cont] != '')$clarity .= "'".$claritys[$cont]."',";
				}
				$cont--;
			}
		}
		//------------------------------Color-----------------------------------
        if( isset($_POST['color_min']) AND !empty($_POST['color_min']) ){
            $where_color		    = array( 'color <=' => $this->get_color_name($_POST['color_min']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if( isset($_POST['color_max']) AND !empty($_POST['color_max']) ){
            $where_color		    = array( 'color >=' => $this->get_color_name($_POST['color_max']) );
            $where_diamonds			= array_merge($where_diamonds, $where_color);
        }
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('Stock_n LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'total_price';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'total_price';
			$sortby = 'ASC';
		}else{
			$sort = 'cut';
			$sortby = 'DESC';
		}
        
     
        $get_toal_data =  $this->Diamondmodel->count_gemstones_table4($where_diamonds, $wherein1, $wherein2,$wherein3,$wherein4,$wherein5, 'dev_color_lab_diamonds');
        
		$get_diamond_list =  $this->Diamondmodel->getdata_gemstones4('dev_color_lab_diamonds', $where_diamonds, $wherein1, $wherein2,$wherein3,$wherein4,$wherein5, $limit, $offset, $sort, $sortby);
//  		echo "<br>";
//  		echo $this->db->last_query();
 		
//  		exit();
		$nameArr = array();
        foreach($get_diamond_list as $diamonds){
			if($diamonds['image'] != ''){
				$view_shapeimage = $diamonds['image'];
				$diamond_shape      = $diamonds['shape'];
				if($diamonds['diamond_type'] == 'dbdl'){
			        $view_shapeimage = $diamonds['image'];
    				$diamond_shape      = $diamonds['shape'];
			        if (preg_match('~(\.png|gif|jpe?g|bmp)$', $diamonds['image'])) {
                        $view_shapeimage = $diamonds['image'];
				        $diamond_shape      = $diamonds['shape'];
                    }
                    else {
                        if($diamond_shape    ==  'Asscher'){
                            $view_shapeimage = 'https://meteor.stullercloud.com/das/126005804?$geminfo$';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        else if($diamond_shape    ==  'CUSHION'){
                            $view_shapeimage = 'https://viw-us.s3.amazonaws.com/2044037-017/still.jpg';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        else if($diamond_shape    ==  'ROUND'){
                            $view_shapeimage = 'https://videos.gem360.in/imaged/1605241732-E34A-864D/still.jpg';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        
                        else if($diamond_shape    ==  'EMERALD'){
                            $view_shapeimage = 'https://v360.in/V360Images.aspx?cid=RAH&d=23LA-0063';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        
                        else if($diamond_shape    ==  'HEART'){
                            $view_shapeimage = 'https://meteor.stullercloud.com/das/131339337?$geminfo$';
                            $diamond_shape      = $diamonds['shape'];
                        }
                        
                        else if($diamonds['shape'] == 'Marquise'){
                            $view_shapeimage = "https://view.gem360.in/gem360/2605220454-10678/thumb.jpg";
                            $diamond_shape      = $diamonds['shape'];
                        }
                        
                        else if($diamonds['shape'] == 'OVAL'){
                            $view_shapeimage = "https://v360.diamonds/c/48cd6dcb-2aeb-4b10-84f7-f1ac2f104a73?m=t&a=618495033";
                            $diamond_shape      = $diamonds['shape'];
                        }
                        else if($diamonds['shape'] == 'TRILLIANT'){
        					$view_shapeimage = "https://v360.diamonds/c/32ab57a5-3653-4005-ae11-b58ca8cc9c0f?m=t&a=Ngx-15-1105-B";
        					$diamond_shape      = 'TRILLIANT';
        				}
                    }
			    }else{
			        $view_shapeimage = $diamonds['image'];
				    $diamond_shape      = $diamonds['shape'];
			    }
			}else{
				if($diamonds['shape'] == 'Round'){
					$view_shapeimage = "https://videos.gem360.in/imaged/1605241732-E34A-864D/still.jpg";
					$diamond_shape      = 'Round';
				}else if($diamonds['shape'] == 'Princess'){
					$view_shapeimage = "https://ctsurat.in/imaged/LG633499623/still.jpg";
					$diamond_shape      = 'Princess';
				}else if($diamonds['shape'] == 'Cushion'){
				    
					$view_shapeimage = 'https://meteor.stullercloud.com/das/130191399?$geminfo$';
					$diamond_shape      = 'Cushion';
				}else if($diamonds['shape'] == 'Radiant'){
					$view_shapeimage = "". SITE_URL ."resize.php/radiant.jpg?width=240&height=183&image=/images/shapes_images/radiant.jpg";
					$diamond_shape      = 'Radiant';
				}else if($diamonds['shape'] == 'Emerald'){
					$view_shapeimage = "https://meteor.stullercloud.com/das/131127681?$geminfo$";
					$diamond_shape      = 'Emerald';
				}else if($diamonds['shape'] == 'Pear'){
					$view_shapeimage = "https://meteor.stullercloud.com/das/116519565?$geminfo$";
					$diamond_shape      = 'Pear';
				}else if($diamonds['shape'] == 'Oval'){
					$view_shapeimage = "https://v360.diamonds/c/48cd6dcb-2aeb-4b10-84f7-f1ac2f104a73?m=t&a=618495033";
					$diamond_shape      = 'Oval';
				}else if($diamonds['shape'] == 'Asscher'){
					//$view_shapeimage = "". SITE_URL ."resize.php/asscher.jpg?width=240&height=183&image=/images/shapes_images/asscher.jpg";
					$view_shapeimage = 'https://meteor.stullercloud.com/das/126005804?$geminfo$';
					$diamond_shape      = 'Asscher';
				}else if($diamonds['shape'] == 'Marquise'){
					$view_shapeimage = "https://view.gem360.in/gem360/2605220454-10678/thumb.jpg";
					$diamond_shape      = 'Marquise';
				}else if($diamonds['shape'] == 'Heart'){
					$view_shapeimage = "https://meteor.stullercloud.com/das/131339337?$geminfo$";
					$diamond_shape      = 'Heart';
				}
				
				else if($diamonds['shape'] == 'TRILLIANT'){
					$view_shapeimage = "https://v360.diamonds/c/32ab57a5-3653-4005-ae11-b58ca8cc9c0f?m=t&a=Ngx-15-1105-B";
					$diamond_shape      = 'TRILLIANT';
				}else{
				// 	$view_shapeimage = "". SITE_URL ."resize.php/dm_noimage.jpg?width=240&height=183&image=/img/diamond_shapes/dm_noimage.jpg";
				        // if($diamond_shape    ==  'Asscher'){
            //                 $view_shapeimage = 'https://meteor.stullercloud.com/das/126005804?$geminfo$';
            //                 //$diamond_shape      = $diamonds['shape'];
            //             }
            //             else if($diamond_shape    ==  'CUSHION'){
            //                 $view_shapeimage = 'https://meteor.stullercloud.com/das/130191399?$geminfo$';
            //                 //$diamond_shape      = $diamonds['shape'];
            //             }
				    $view_shapeimage = 'https://meteor.stullercloud.com/das/126005804?$geminfo$';
					$diamond_shape      = '';
				}
			}
			$crts = !empty($diamonds['carat'])?$diamonds['carat']:'0.00';
            $make_html	= '<div class="diamond_result_content">
					<div class="col-sm-12 hover-jewelery-img-area">
						<a href="'.SITE_URL.'diamonds/color_lab_diamond_detail/'.$diamonds['stock_id'].'/false">
							<img src="'.$view_shapeimage.'" alt="Engagement Ring" style="width:176px;border:solid 1px #ECECEC;height: 182px;" />
							<img src="'.$view_shapeimage.'" alt="Engagement Ring" class="detl-img2" />
						</a>
					</div>
					<div class="col-sm-12" style="padding:0px 10px;text-align:center;">
						<div><b><a href="'.SITE_URL.'diamonds/color_lab_diamond_detail/'.$diamonds['stock_id'].'/false" style="color: #0a2b49;">'. $crts .'-Carat '.$diamonds['shape'].' Diamond</a></b></div>
						<div>';
							if($diamonds['cut'] != ''){
								$nameArr[] = $diamonds['cut'];
							}
							if($diamonds['clarity'] != ''){
								$nameArr[] = $diamonds['clarity'];
							}
							if($diamonds['color'] != ''){
								$nameArr[] = $diamonds['color'];
							}
							if(!empty($nameArr)){
								$make_html	.= implode(", ",$nameArr);
							}
							
						$make_html	.= '</div>
						<div style="line-height: 16px;"><b>SKU:</b> <a href="'.SITE_URL.'diamonds/color_lab_diamond_detail/'.$diamonds['stock_id'].'/false" style="color: #0a2b49;">'.$diamonds['stock_id'].'</a></div>
						<div class="add_tocart_btn">
							<span class="main_item_price">$'._nf($diamonds['total_price']).'</span>
							<span><a href="'.SITE_URL.'diamonds/color_lab_diamond_detail/'.$diamonds['stock_id'].'/false" class="addToCartBtn">View Details</a></span>
						</div>
						<div class="clear"></div>
					</div>
					<div class="clear"></div>
				</div>';
				$make_array  = array(
					'0'	=> $make_html
				); 
				$data[] = $make_array;
				$nameArr = array();
        }
		$json_data = array(
			"draw"            => isset($params['draw'])?intval($params['draw']):'',
			"recordsTotal"    => intval($get_toal_data),
			"recordsFiltered" => intval($get_toal_data),
			"data"            => $data
		);
	    echo json_encode($json_data);
	    
    }
    
    
	function gemstones_search($page_name='',$page2=''){
		if($page_name == ''){
			$data['diamond_page_name'] = 'clarity-enhanced-diamonds';
        }else{
			$data['diamond_page_name'] = $page_name;
        }
        $data['title'] = "Gemstones";
		$output = $this->load->view('diamond/gemstones_search', $data, true);
        $this->output($output, $data, true);
		$this->output->cache(120);
    }
    function gemstones_search_realtime($page_name=''){
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start']; 
		}else{
			$limit  = 21;
			$offset = 0;
		}
        $where_diamonds =  array('price >=' => 1);
		$sqlClr = "SELECT shape FROM dev_index_gemstones WHERE fcolor_value = '' AND shape != '' GROUP BY shape ORDER BY shape";
		$queryClr = $this->db->query($sqlClr);
		$resultClr = $queryClr->result_array();
		$wherein1 = array();
		foreach($resultClr as $colr){
			$shp = str_replace(' ', '_', $colr['shape']);
			if(isset($_POST['shape_'.$shp]) AND !empty($_POST['shape_'.$shp])){
				$wherein1[] = str_replace('_', ' ', $_POST['shape_'.$shp]);
			}
		}
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('Stock_n LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'price';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'price';
			$sortby = 'ASC';
		}else{
			$sort = 'cut';
			$sortby = 'DESC';
		}
        $get_toal_data =  $this->Diamondmodel->count_gemstones_table($where_diamonds, $wherein1, 'dev_index_gemstones');
		$get_diamond_list =  $this->Diamondmodel->getdata_gemstones('dev_index_gemstones', $where_diamonds, $wherein1, $limit, $offset, $sort, $sortby);
		$nameArr = array();
        foreach($get_diamond_list as $diamonds){
			if($diamonds['image_url'] != ''){
				$view_shapeimage = $diamonds['image_url'];
				$diamond_shape      = $diamonds['shape'];
			}else{
				if($diamonds['shape'] == 'Round'){
					$view_shapeimage = "". SITE_URL ."resize.php/actual-dime.jpg?width=240&height=183&image=/images/shapes_images/actual-dime.jpg";
					$diamond_shape      = 'Round';
				}else if($diamonds['shape'] == 'Princess'){
					$view_shapeimage = "". SITE_URL ."resize.php/princess.jpg?width=240&height=183&image=/images/shapes_images/princess.jpg";
					$diamond_shape      = 'Princess';
				}else if($diamonds['shape'] == 'Cushion'){
					$view_shapeimage = "". SITE_URL ."resize.php/cushion_cut_diamond.jpg?width=240&height=183&image=/images/shapes_images/cushion_cut_diamond.jpg";
					$diamond_shape      = 'Cushion';
				}else if($diamonds['shape'] == 'Radiant'){
					$view_shapeimage = "". SITE_URL ."resize.php/radiant.jpg?width=240&height=183&image=/images/shapes_images/radiant.jpg";
					$diamond_shape      = 'Radiant';
				}else if($diamonds['shape'] == 'Emerald'){
					$view_shapeimage = "". SITE_URL ."resize.php/emerald.jpg?width=240&height=183&image=/images/shapes_images/emerald.jpg";
					$diamond_shape      = 'Emerald';
				}else if($diamonds['shape'] == 'Pear'){
					$view_shapeimage = "". SITE_URL ."resize.php/pear.jpg?width=240&height=183&image=/images/shapes_images/pear.jpg";
					$diamond_shape      = 'Pear';
				}else if($diamonds['shape'] == 'Oval'){
					$view_shapeimage = "". SITE_URL ."resize.php/oval.jpg?width=240&height=183&image=/images/shapes_images/oval.jpg";
					$diamond_shape      = 'Oval';
				}else if($diamonds['shape'] == 'Asscher'){
					$view_shapeimage = "". SITE_URL ."resize.php/asscher.jpg?width=240&height=183&image=/images/shapes_images/asscher.jpg";
					$diamond_shape      = 'Asscher';
				}else if($diamonds['shape'] == 'Marquise'){
					$view_shapeimage = "". SITE_URL ."resize.php/marquise.jpg?width=240&height=183&image=/images/shapes_images/marquise.jpg";
					$diamond_shape      = 'Marquise';
				}else if($diamonds['shape'] == 'Heart'){
					$view_shapeimage = "". SITE_URL ."resize.php/heart.jpg?width=240&height=183&image=/images/shapes_images/heart.jpg";
					$diamond_shape      = 'Heart';
				}else{
					$view_shapeimage = "". SITE_URL ."resize.php/dm_noimage.jpg?width=240&height=183&image=/img/diamond_shapes/dm_noimage.jpg";
					$diamond_shape      = '';
				}
			}
			$crts = !empty($diamonds['carat'])?$diamonds['carat']:'0.00';
            $make_html	= '<div class="diamond_result_content">
				<div class="col-sm-12 hover-jewelery-img-area" id="hover'.$diamonds['uid'].'">
					<a href="'.SITE_URL.'diamonds/gemstone_detail/'.$diamonds['Stock_n'].'/false">
						<img src="'.$view_shapeimage.'" alt="'.$diamonds['lot'].' Gemstone" class="detl-img1" />
						<img src="'.$view_shapeimage.'" alt="'.$diamonds['lot'].' Gemstone" class="detl-img2" />
					</a>
				</div>
				<script>
				$(document).ready(function() {
					$("#hover'.$diamonds['uid'].'").on("mouseenter", function() {
						$("#hover'.$diamonds['uid'].' img.detl-img2").css("display", "inline-block");
						$("#hover'.$diamonds['uid'].' img.detl-img1").css("display", "none");
					}).on("mouseleave", function() {
						$("#hover'.$diamonds['uid'].' img.detl-img1").css("display", "inherit");
						$("#hover'.$diamonds['uid'].' img.detl-img2").css("display", "none");
					});
				});
				</script>
				<div class="col-sm-12" style="padding:0px 10px;text-align:center;">
					<div style="line-height: 16px;"><a href="'.SITE_URL.'diamonds/gemstone_detail/'.$diamonds['Stock_n'].'/false" style="color: #0a2b49;"><b>'. $crts .'-Carat '.$diamonds['shape'].' Gemstone</b></a></div>
					<div style="line-height: 16px;">';
						if($diamonds['cut'] != ''){
							$nameArr[] = $diamonds['cut'];
						}
						if($diamonds['clarity'] != ''){
							$nameArr[] = $diamonds['clarity'];
						}
						if($diamonds['color'] != ''){
							$nameArr[] = $diamonds['color'];
						}
						if(!empty($nameArr)){
							$make_html	.= implode(", ",$nameArr);
						}
					$make_html	.= '</div>
					<div style="line-height: 16px;"><b>SKU:</b> <a href="'.SITE_URL.'diamonds/gemstone_detail/'.$diamonds['Stock_n'].'/false" style="color: #0a2b49;"> '.$diamonds['lot'].'</a></div>
					<div class="add_tocart_btn">
						<span class="main_item_price">$'._nf($diamonds['price']).'</span>
						<span><a href="'.SITE_URL.'diamonds/gemstone_detail/'.$diamonds['Stock_n'].'/false" class="addToCartBtn">View Details</a></span>
					</div>
					<div class="clear"></div>
				</div>
				<div class="clear"></div>
			</div>';
			$make_array  = array(
				'0'	=> $make_html
			); 
			$data[] = $make_array;
			$nameArr = array();
        }
		$json_data = array(
			"draw"            => isset($params['draw'])?intval($params['draw']):'',
			"recordsTotal"    => intval($get_toal_data),
			"recordsFiltered" => intval($get_toal_data),
			"data"            => $data
		);
	    echo json_encode($json_data);
    }
    
    function richard_cannon($page_name='') {
        $data['diamond_page_name'] = 'engagement-rings';
        $data['title'] = "Engagement Rings";
		
		if($page_name == 'bridal-shanksNsettings' || $page_name == 'everNever' || $page_name == 'platinum-styles'){
		
		$output = $this->load->view('diamond/engagement-ring-style', $data, true);
		}else{
		$output = $this->load->view('diamond/engagement-rings', $data, true);
		}
        $this->updated_output($output, $data, true);
		$this->output->cache(120);
    }
    
    function richard_cannon_realtime($page_name='') {
		
		$in_stock_status = "Yes";
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start'];
		}else{
			$limit  = 20;
			$offset = 0;
		}
		$where_diamonds	=  array('ABS(id) >' => 0);
		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){
			$amount_min	= array('ABS(price) >' => $_POST['amount_min']);
            $where_diamonds	= array_merge($where_diamonds, $amount_min);
        }
        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){
			if($_POST['amount_max'] == 9999){
				$amount_max	=  array('ABS(price) <' => 999990);
			}else{
				$amount_max	=  array('ABS(price) <' => $_POST['amount_max']);
			}
            $where_diamonds	= array_merge($where_diamonds, $amount_max);
        }
		if(isset($_POST['categoryArr']) && !empty($_POST['categoryArr']) ){
            $wherein1 = $_POST['categoryArr'];
        }else{
			$wherein1 = array();
		}
		if(isset($_POST['stoneShapeArr']) && !empty($_POST['stoneShapeArr']) ){
            $wherein2 = $_POST['stoneShapeArr'];
        }else{
			$wherein2 = array();
		}
		if(isset($_POST['metalArr']) && !empty($_POST['metalArr']) ){
            $wherein3 = $_POST['metalArr'];
        }else{
			$wherein3 = array();
		}
		if(isset($_POST['settingStyleArr']) && !empty($_POST['settingStyleArr']) ){
            $wherein4 = $_POST['settingStyleArr'];
        }else{
			$wherein4 = array();
		}
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('item_number LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'price';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'price';
			$sortby = 'ASC';
		}else{
			$sort = 'rand()';
			$sortby = '';
		}
        $get_toal_data =  $this->Diamondmodel->countengagedring($where_diamonds, $wherein1, $wherein2, $wherein3, $wherein4, 'dev_engagement_rings', 'id');
		$get_diamond_list =  $this->Diamondmodel->getengagedringData('dev_engagement_rings', $where_diamonds, $wherein1, $wherein2, $wherein3, $wherein4, $limit, $offset, $sort, $sortby);
		$main_amount = 0; $offer_price = 0; $view1_shapeimage = ''; $view_shapeimage = ''; $view_shapeimagepop = '';
		$i = 0;
        $all_rows_html = '';
        $row_html = '';
        $items_per_row = 3;
        
        foreach($get_diamond_list as $diamonds){
			$ringName = !empty($diamonds['description'])?$diamonds['description']:$diamonds['name'];
			
			if(!empty($diamonds['image'])){
				$images = explode(";",$diamonds['image']);
				$view1_shapeimage = '';
				if(isset($images[0]) && $images[0] != ''){
					$view1_shapeimage = $images[0];
				}elseif(isset($images[1]) && $images[1] != ''){
					$view1_shapeimage = $images[1];
				}
				if($view1_shapeimage == ''){
					$view1_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
				$view_shapeimagepop = '';
				if(isset($images[1]) && $images[1] != ''){
					$view_shapeimagepop = $images[1];
				}elseif(isset($images[2]) && $images[2] != ''){
					$view_shapeimagepop = $images[2];
				}
				if($view_shapeimagepop == ''){
					$view_shapeimagepop = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
				$view_shapeimage = '';
				if(isset($images[2]) && $images[2] != ''){
					$view_shapeimage = $images[2];
				}elseif(isset($images[3]) && $images[3] != ''){
					$view_shapeimage = $images[3];
				}elseif(isset($images[4]) && $images[4] != ''){
					$view_shapeimage = $images[4];
				}
				if($view_shapeimage == ''){
					$view_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
			}else{
				$view1_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				$view_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				$view_shapeimagepop = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
			}
			$view1_shapeimage = str_replace("xlarge","standard",$view1_shapeimage);
			$view_shapeimage = str_replace("xlarge","standard",$view_shapeimage);
			$view_shapeimagepop = str_replace("xlarge","standard",$view_shapeimagepop);
			if($diamonds['dev_us_id'] > 0){
				$sqlClr = "SELECT metal_weight,supplied_stones FROM dev_us WHERE name LIKE '".$diamonds['name']."' AND id = '".$diamonds['dev_us_id']."' ";
				$queryClr = $this->db->query($sqlClr);
				$resultClr = $queryClr->row();
				$cur_stones1 = explode(',',$resultClr->supplied_stones);
				$req_tot = 0;
				if(!empty($cur_stones1)){
					foreach($cur_stones1 as $cur_stone1){
						$req_data = explode('-',$cur_stone1);
						$req_tot = $req_tot + (int)$req_data[0];
					}
					$req_tot = $req_tot +1;
				}
				$weightigrm = str_replace(" grams","",$resultClr->metal_weight);
				$metalprc = 70*$weightigrm;
				$stonprc = 14*$req_tot;
				$semiMountprce = $metalprc+$stonprc;
				$finalsemiMountprce = $semiMountprce*1.5;
				$main_amount = $finalsemiMountprce;
				$offer_price = $main_amount+225;
			}else{
				$main_amount = $diamonds['price'];
				$offer_price = $diamonds['price'];
			}
			
			$ringName = $diamonds['name'];
			$crts = !empty($diamonds['carat'])?$diamonds['carat']:'0.00';
			$url= base_url().'selection/engagement-rings-detail/'.$diamonds['id'];  
			$diamonds['name']  = $diamonds['name'];
			$diamonds['price'] = $diamonds['price'];
			$diamonds['sku']   = $diamonds['item_number'];
			$diamonds['is_engagement_rings'] = 'true';
			
			for ($f = 0; $f < 12; $f++) {
                $index = $f + 1;
                $diamonds['image' . $index] = isset($images[$f]) && $images[$f] != '' ? $images[$f] : '';
            }
			
			$view_data = [
                'diamond' => $diamonds,
                'url' => $url,
                'ringName' => $ringName,
                'product_id' => $diamonds['id'],
                'wishlist' => $wishlist ?? '',
                'view1_shapeimage' => $view1_shapeimage,
                'view_shapeimagepop' => $view_shapeimagepop,
                'in_stock_status' => $in_stock_status
            ];

            $is_position_end = false;
        
            if ($i % 3 == 2 || $i == 4 || $i == 5) {
              $is_position_end = true;
            }
            
            $make_html = $this->load->view('diamond/partials/jewelry_card', ['product' => $view_data, 'position_end' => $is_position_end], true);
            $data[] = ['0' => $make_html];
            $i++;
        }
		$json_data = array(
			"draw"				=> intval($params['draw']),
			"recordsTotal"		=> intval($get_toal_data),
			"recordsFiltered"	=> intval($get_toal_data),
			"data"				=> $data
		);
	    echo json_encode($json_data);
    }
    
    
	function engagement_rings($page_name='') {
        $data['diamond_page_name'] = 'engagement-rings';
        $data['title'] = "Engagement Rings";
		
		if($page_name == 'bridal-shanksNsettings' || $page_name == 'everNever' || $page_name == 'platinum-styles'){
		
		$output = $this->load->view('diamond/engagement-ring-style', $data, true);
		}else{
		$output = $this->load->view('diamond/engagement-rings', $data, true);
		}
        $this->updated_output($output, $data, true);
		$this->output->cache(120);
    }
    
    function all_jewelry($page_name='') {
		
        $data['diamond_page_name'] = 'engagement-rings';
        $data['title'] = "Engagement Rings";
		
		if($page_name == 'bridal-shanksNsettings' || $page_name == 'everNever' || $page_name == 'platinum-styles'){
		
		$output = $this->load->view('diamond/engagement-ring-style', $data, true);
		}else{
		$output = $this->load->view('diamond/all_jewelry', $data, true);
		}
        $this->updated_output($output, $data, true);
		$this->output->cache(120);
    }
    
	 function all_jewelry_realtime_70_percentage($page_name='') {

		
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start'];
		}else{
			$limit  = 20;
			$offset = 0;
		}
		$where_diamonds	=  array('ABS(id) >' => 0);
		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){
			$amount_min	= array('ABS(price) >' => $_POST['amount_min']);
            $where_diamonds	= array_merge($where_diamonds, $amount_min);
        }
        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){
			if($_POST['amount_max'] == 9999){
				$amount_max	=  array('ABS(price) <' => 999990);
			}else{
				$amount_max	=  array('ABS(price) <' => $_POST['amount_max']);
			}
            $where_diamonds	= array_merge($where_diamonds, $amount_max);
        }
		if(isset($_POST['categoryArr']) && !empty($_POST['categoryArr']) ){
            $wherein1 = $_POST['categoryArr'];
        }else{
			$wherein1 = array();
		}
		if(isset($_POST['stoneShapeArr']) && !empty($_POST['stoneShapeArr']) ){
            $wherein2 = $_POST['stoneShapeArr'];
        }else{
			$wherein2 = array();
		}
		if(isset($_POST['metalArr']) && !empty($_POST['metalArr']) ){
            $wherein3 = $_POST['metalArr'];
        }else{
			$wherein3 = array();
		}
		if(isset($_POST['settingStyleArr']) && !empty($_POST['settingStyleArr']) ){
            $wherein4 = $_POST['settingStyleArr'];
        }else{
			$wherein4 = array();
		}
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('sku LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'price';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'price';
			$sortby = 'ASC';
		}else{
			$sort = 'rand()';
			$sortby = '';
		}
        // print_r($_POST);
        
        // EXIT();
        
        $get_toal_data =  $this->Diamondmodel->countengagedring1($where_diamonds, $wherein1, $wherein2, $wherein3, $wherein4,$_POST['cat_name'], 'all_type_jwellery', 'id');
// 		echo $this->db->last_query();
		
// 		print_r($get_toal_data);
// 		exit();
		$get_diamond_list =  $this->Diamondmodel->getengagedringData1('all_type_jwellery', $where_diamonds, $wherein1, $wherein2, $wherein3, $wherein4,$_POST['cat_name'], $limit, $offset, $sort, $sortby);
// 		echo $this->db->last_query();
//  		exit();
		
		$main_amount = 0; $offer_price = 0; $view1_shapeimage = ''; $view_shapeimage = ''; $view_shapeimagepop = '';
        foreach($get_diamond_list as $diamonds){
            
            $url = '';
            
            if($diamonds['type'] == 'RC Inventory'){
                $sql = "SELECT StockNo FROM rc_inventory WHERE productSKU='".$diamonds['sku']."'";
                $get_data = $this->Diamondmodel->query($sql);
                $url= base_url().'collection/collection_detail_inventory/'.$get_data[0]['StockNo'];   
            }
            
            if($diamonds['type'] == 'Overnight Mounting'){
                $sql = "SELECT id FROM overnight_mounting_api WHERE sku='".$diamonds['sku']."'";
                $get_data = $this->Diamondmodel->query($sql);
                $url= base_url().'collection/overnight_mounting_details/'.$get_data[0]['id']; 
                
            }
            
            if($diamonds['type'] == 'Natural Diamond'){
                // $sql = "SELECT id FROM overnight_mounting_api WHERE sku='".$diamonds['sku']."'";
                // $get_data = $this->Diamondmodel->query($sql);
                $url= base_url().'diamonds/natural_diamond_detail/'.$diamonds['sku'];   
            }
            
            if($diamonds['type'] == 'Lab Diamond'){
                // $sql = "SELECT id FROM overnight_mounting_api WHERE sku='".$diamonds['sku']."'";
                // $get_data = $this->Diamondmodel->query($sql);
                $url= base_url().'diamonds/lab_diamond_detail'.$diamonds['sku'];   
            }
            
            
            
            
			$ringName = $diamonds['name'];
			
			if(!empty($diamonds['image1'])){
				$images = explode(";",$diamonds['image1']);
				$view1_shapeimage = '';
				if(isset($images[0]) && $images[0] != ''){
					$view1_shapeimage = $images[0];
				}elseif(isset($images[1]) && $images[1] != ''){
					$view1_shapeimage = $images[1];
				}
				if($view1_shapeimage == ''){
					$view1_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
				$view_shapeimagepop = '';
				if(isset($diamonds['image2']) && $diamonds['image2'] != ''){
					$view_shapeimagepop = $diamonds['image1'];
				}elseif(isset($diamonds['image2']) && $diamonds['image2'] != ''){
					$view_shapeimagepop = $diamonds['image2'];
				}
				if($view_shapeimagepop == ''){
					$view_shapeimagepop = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
				$view_shapeimage = '';
				if(isset($images[2]) && $images[2] != ''){
					$view_shapeimage = $images[2];
				}elseif(isset($images[3]) && $images[3] != ''){
					$view_shapeimage = $images[3];
				}elseif(isset($images[4]) && $images[4] != ''){
					$view_shapeimage = $images[4];
				}
				if($view_shapeimage == ''){
					$view_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
			}else{
				$view1_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				$view_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				$view_shapeimagepop = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
			}
			$view1_shapeimage = str_replace("xlarge","standard",$view1_shapeimage);
			$view_shapeimage = str_replace("xlarge","standard",$view_shapeimage);
			$view_shapeimagepop = str_replace("xlarge","standard",$view_shapeimagepop);
// 			if($diamonds['dev_us_id'] > 0){
// 				$sqlClr = "SELECT metal_weight,supplied_stones FROM dev_us WHERE name LIKE '".$diamonds['name']."' AND id = '".$diamonds['dev_us_id']."' ";
// 				$queryClr = $this->db->query($sqlClr);
// 				$resultClr = $queryClr->row();
// 				$cur_stones1 = explode(',',$resultClr->supplied_stones);
// 				$req_tot = 0;
// 				if(!empty($cur_stones1)){
// 					foreach($cur_stones1 as $cur_stone1){
// 						$req_data = explode('-',$cur_stone1);
// 						$req_tot = $req_tot + (int)$req_data[0];
// 					}
// 					$req_tot = $req_tot +1;
// 				}
// 				$weightigrm = str_replace(" grams","",$resultClr->metal_weight);
// 				$metalprc = 70*$weightigrm;
// 				$stonprc = 14*$req_tot;
// 				$semiMountprce = $metalprc+$stonprc;
// 				$finalsemiMountprce = $semiMountprce*1.5;
// 				$main_amount = $finalsemiMountprce;
// 				$offer_price = $main_amount+225;
// 			}else{
// 				$main_amount = $diamonds['price'];
// 				$offer_price = $diamonds['price'];
// 			}
			$make_html	= '<div class="per-product" onmouseover="showoverlayin('.$diamonds['id'].')" onmouseout="showoverlayout('.$diamonds['id'].')">
				<div class="thumbnail-out had-matchheight" data-pid="'.$diamonds['id'].'" style="height: 430px;">
					<div class="thumbnail" id="thumbnail_'.$diamonds['id'].'">
						<div class="ir218-snippet-property google-event-tracker review-star clk_through" data-toggle="review-star" data-category="Listing Page" data-action="Click" data-label="Click Review Stars">
							<span class="ir218-snippet-stars">
								<a href="'.$url.'" style="background-position:left -130px;" class="ir218-stars ir218-stars-small" aria-label="Review"></a>
							</span>
						</div>
						<span class="heart niwl" onclick="addwhishlist('.$diamonds['id'].','.$diamonds['price'].')" data-toggle="wishlist" data-product="'.$diamonds['id'].'" data-remove-related="true">
							<span class="iconfont iconfont-heart"></span><span class="txt">want</span>
						</span>
						<span></span>
						<div class="item-dis">
							<div class="gl-jCarouselLite5">
								<div class="custom-container widget nonCircular">
									<div class="mid">
										<a href="'.$url.'" class="clk_through top_lg pdp_url" data-image="https://diamondbayou.com/scrapper/imgs/'.$view1_shapeimage.'" data-side-image="https://diamondbayou.com/scrapper/imgs/'.$view1_shapeimage.'" data-category="Listing Page" data-action="Click" data-label="Engagement Ring|Click to PDP">
											<span class="modal-product-superposition load-sync load-overlay load-base" onmouseover="bigImg(\''.$view_shapeimagepop.'\',\''.$diamonds['id'].'\')" onmouseout="normalImg(\''.$view1_shapeimage.'\',\''.$diamonds['id'].'\')">
												<img alt="'.$ringName.'" data-original="https://diamondbayou.com/scrapper/imgs/'.$view1_shapeimage.'" src="'.$view1_shapeimage.'" width="250" height="250" class="img-responsive center-block lazyload loaded" style="width:250px;height:250px; display: block; opacity: 1;" data-load="load-base">
												<img alt="'.$ringName.'" id="img_'.$diamonds['id'].'" class="img-responsive upper lazyload loaded" style="width:250px;height:250px;" data-original="https://diamondbayou.com/scrapper/imgs/'.$view1_shapeimage.'" src="'.$view1_shapeimage.'" data-load="load-overlay">
											</span>
										</a>
									</div>
								</div>
							</div>
							<div class="caption" style="padding:0 10px;">
								<a href="'.$url.'" class="clk_through">
									<small class="firstline"></small>
									<div class="limit">
										<span class="h3 title1">'.$ringName.'</span>
										<small class="old_splite">Engagement Ring <span class="metal">('.$diamonds['diamond_weight'].')</span> </small>
										<div style="line-height: 16px;"><b>SKU:</b> <a href="'.$url.'" style="color: #0a2b49;">'.$diamonds['sku'].'</a></div>
									</div>
								</a>
								<span class="money">Retail Price : <s>$'.number_format(($diamonds['price']*1.7),2).'</s></span>
								<span class="money">Sale Price : $'.number_format($diamonds['price'],2).'</span>
								
								<div class="in-stock">
                                    <b>In Stock:</b> '.$in_stock_status.'
                                </div>
							</div>
						</div>
					</div>
				</div>
			</div>';
			$make_array  = array(
				'0'	=> $make_html
			); 
	        $data[] = $make_array;	
        }
		$json_data = array(
			"draw"				=> intval($params['draw']),
			"recordsTotal"		=> intval($get_toal_data),
			"recordsFiltered"	=> intval($get_toal_data),
			"data"				=> $data
		);
	    echo json_encode($json_data);
    }
    
    function all_jewelry_realtime($page_name='') {
// 		$sql = "SELECT * FROM jwellery_men";
// 		$get_data = $this->Diamondmodel->query($sql);
// 		foreach($get_data as $key=>$value){
// 		    $data = [
// 		        'name'=>$value['Titles'],
// 		        'sku'=>$value['Skus'],
// 		        'metal_type'=>'',
// 		        'metal_color'=>'',
// 		        'metal_type_color'=>'',
// 		        'carat'=>'',
// 		        'shape'=>'',
// 		        'price'=>$value['Price'],
// 		        'image1'=>$value['img1'],
// 		        'image2'=>$value['img2'],
// 		        'image3'=>$value['img3'],
// 		        'image4'=>$value['img4'],
// 		        'image5'=>$value['img5'],
// 		        'image6'=>$value['img6'],
// 		        'category'=>'',
// 		        'type'=>'jewelery men',
// 		        ];
		        
// 		        $this->Diamondmodel->insert('all_type_jwellery',$data);
// 		}
		
		
// 		exit();
		$in_stock_status = "Yes";
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) && isset($params['length'])){
        	$limit 	= intval($params['length']);
        	$offset = intval($params['start']);
        
        	if ($limit < 0) {
        		$limit = 120; 
        	}
        } else {
        	$limit = 20;
        	$offset = 0;
        }
		$where_diamonds	=  array('ABS(id) >' => 0);
		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){
			$amount_min	= array('ABS(price) >' => $_POST['amount_min']);
            $where_diamonds	= array_merge($where_diamonds, $amount_min);
        }
        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){
			if($_POST['amount_max'] == 9999){
				$amount_max	=  array('ABS(price) <' => 999990);
			}else{
				$amount_max	=  array('ABS(price) <' => $_POST['amount_max']);
			}
            $where_diamonds	= array_merge($where_diamonds, $amount_max);
        }
        if (!empty($_POST['keyword'])) {
            $keyword = trim($_POST['keyword']);
                $this->db->group_start();
                $this->db->like('name', $keyword);
                $this->db->or_like('sku', $keyword);
                $this->db->or_like('shape', $keyword);
                $this->db->group_end();
        }
		if(isset($_POST['categoryArr']) && !empty($_POST['categoryArr']) ){
            $wherein1 = $_POST['categoryArr'];
        }else{
			$wherein1 = array();
		}
		if(isset($_POST['stoneShapeArr']) && !empty($_POST['stoneShapeArr']) ){
            $wherein2 = $_POST['stoneShapeArr'];
        }else{
			$wherein2 = array();
		}
		if(isset($_POST['metalArr']) && !empty($_POST['metalArr']) ){
            $wherein3 = $_POST['metalArr'];
        }else{
			$wherein3 = array();
		}
		if(isset($_POST['settingStyleArr']) && !empty($_POST['settingStyleArr']) ){
            $wherein4 = $_POST['settingStyleArr'];
        }else{
			$wherein4 = array();
		}
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('sku LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'price';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'price';
			$sortby = 'ASC';
		}else{
			// Was 'rand()': ORDER BY RAND() forces a full unindexed table scan
			// + filesort on every request, and reshuffles results on every
			// page click (so "next page" wasn't really the next page). Sort
			// by the primary key instead - indexed, stable across pages.
			$sort = 'id';
			$sortby = 'DESC';
		}
        // print_r($_POST);

        // EXIT();

        $get_toal_data =  $this->Diamondmodel->countengagedring1($where_diamonds, $wherein1, $wherein2, $wherein3, $wherein4,$_POST['cat_name'], 'all_type_jwellery', 'id');
// 		echo $this->db->last_query();

// 		print_r($get_toal_data);
// 		exit();
		$get_diamond_list =  $this->Diamondmodel->getengagedringData1('all_type_jwellery', $where_diamonds, $wherein1, $wherein2, $wherein3, $wherein4,$_POST['cat_name'], $limit, $offset, $sort, $sortby);
// 		echo $this->db->last_query();
//  		exit();

		// Batch-resolve detail-page IDs for RC Inventory / Overnight Mounting
		// rows in a single query per type instead of one query per row -
		// the per-row version was issuing up to ~20 extra round-trips to the
		// remote DB per page load (each one a full table scan on
		// rc_inventory, which previously had no index on productSKU).
		$rc_sku_map = array();
		$overnight_sku_map = array();
		$rc_skus = array();
		$overnight_skus = array();
		foreach ($get_diamond_list as $diamonds) {
			if ($diamonds['type'] == 'RC Inventory' && !empty($diamonds['sku'])) {
				$rc_skus[] = $diamonds['sku'];
			} elseif ($diamonds['type'] == 'Overnight Mounting' && !empty($diamonds['sku'])) {
				$overnight_skus[] = $diamonds['sku'];
			}
		}
		if (!empty($rc_skus)) {
			$in = "'" . implode("','", array_map(array($this->db, 'escape_str'), array_unique($rc_skus))) . "'";
			$sql = "SELECT productSKU, StockNo FROM rc_inventory WHERE productSKU IN ($in)";
			foreach ($this->Diamondmodel->query($sql) as $row) {
				$rc_sku_map[$row['productSKU']] = $row['StockNo'];
			}
		}
		if (!empty($overnight_skus)) {
			$in = "'" . implode("','", array_map(array($this->db, 'escape_str'), array_unique($overnight_skus))) . "'";
			$sql = "SELECT sku, id FROM overnight_mounting_api WHERE sku IN ($in)";
			foreach ($this->Diamondmodel->query($sql) as $row) {
				$overnight_sku_map[$row['sku']] = $row['id'];
			}
		}

		$main_amount = 0; $offer_price = 0; $view1_shapeimage = ''; $view_shapeimage = ''; $view_shapeimagepop = '';
		$i = 0;
        $all_rows_html = '';
        $row_html = '';
        $items_per_row = 3;
        foreach($get_diamond_list as $diamonds){

            // Some vendor image URLs (e.g. jewelryimg.com) are stored as
            // http:// in the DB; force https:// on every image field here so
            // both this loop's own image vars and the jewelry_card partial
            // (which reads $diamonds['image1'..6] directly) render secure
            // URLs and don't trigger mixed-content warnings on the HTTPS site.
            foreach (array('image1', 'image2', 'image3', 'image4', 'image5', 'image6') as $img_field) {
                if (!empty($diamonds[$img_field])) {
                    $diamonds[$img_field] = preg_replace('#http://#i', 'https://', $diamonds[$img_field]);
                }
            }

            $url = '';
            $wishlist	=	'dev_engagement_rings';
            if($diamonds['type'] == 'RC Inventory'){
                $stock_no = isset($rc_sku_map[$diamonds['sku']]) ? $rc_sku_map[$diamonds['sku']] : '';
                $url= base_url().'collection/collection_detail_inventory/'.$stock_no;
				$product_id	=	$stock_no;
            }

            if($diamonds['type'] == 'Overnight Mounting'){
                $overnight_id = isset($overnight_sku_map[$diamonds['sku']]) ? $overnight_sku_map[$diamonds['sku']] : '';
                $url= base_url().'collection/overnight_mounting_details/'.$overnight_id;
                $wishlist	=	'overnight_mounting_api';
				$product_id	=	$overnight_id;
            }
            
            if($diamonds['type'] == 'Natural Diamond'){
                // $sql = "SELECT id FROM overnight_mounting_api WHERE sku='".$diamonds['sku']."'";
                // $get_data = $this->Diamondmodel->query($sql);
                $url= base_url().'diamonds/natural_diamond_detail/'.$diamonds['sku'];   
				$product_id	=	$diamonds['sku'];  
            }
            
            if($diamonds['type'] == 'Lab Diamond'){
                // $sql = "SELECT id FROM overnight_mounting_api WHERE sku='".$diamonds['sku']."'";
                // $get_data = $this->Diamondmodel->query($sql);
                $url= base_url().'diamonds/lab_diamond_detail'.$diamonds['sku'];   
				$product_id	=	$diamonds['sku'];  
            }
            
            
            
            
			$ringName = $diamonds['name'];
			
			if(!empty($diamonds['image1'])){
				$images = explode(";",$diamonds['image1']);
				$view1_shapeimage = '';
				if(isset($images[0]) && $images[0] != ''){
					$view1_shapeimage = $images[0];
				}elseif(isset($images[1]) && $images[1] != ''){
					$view1_shapeimage = $images[1];
				}
				if($view1_shapeimage == ''){
					$view1_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
				$view_shapeimagepop = '';
				if(isset($diamonds['image2']) && $diamonds['image2'] != ''){
					$view_shapeimagepop = $diamonds['image1'];
				}elseif(isset($diamonds['image2']) && $diamonds['image2'] != ''){
					$view_shapeimagepop = $diamonds['image2'];
				}
				if($view_shapeimagepop == ''){
					$view_shapeimagepop = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
				$view_shapeimage = '';
				if(isset($images[2]) && $images[2] != ''){
					$view_shapeimage = $images[2];
				}elseif(isset($images[3]) && $images[3] != ''){
					$view_shapeimage = $images[3];
				}elseif(isset($images[4]) && $images[4] != ''){
					$view_shapeimage = $images[4];
				}
				if($view_shapeimage == ''){
					$view_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
			}else{
				$view1_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				$view_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				$view_shapeimagepop = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
			}
			$view1_shapeimage = str_replace("xlarge","standard",$view1_shapeimage);
			$view_shapeimage = str_replace("xlarge","standard",$view_shapeimage);
			$view_shapeimagepop = str_replace("xlarge","standard",$view_shapeimagepop);
			// Vendor-supplied image URLs (e.g. jewelryimg.com) are stored as
			// http:// in the DB; force https:// on output only so the HTTPS
			// page does not trigger mixed-content warnings.
			$view1_shapeimage = preg_replace("#^http://#i", "https://", $view1_shapeimage);
			$view_shapeimage = preg_replace("#^http://#i", "https://", $view_shapeimage);
			$view_shapeimagepop = preg_replace("#^http://#i", "https://", $view_shapeimagepop);
// 			if($diamonds['dev_us_id'] > 0){
// 				$sqlClr = "SELECT metal_weight,supplied_stones FROM dev_us WHERE name LIKE '".$diamonds['name']."' AND id = '".$diamonds['dev_us_id']."' ";
// 				$queryClr = $this->db->query($sqlClr);
// 				$resultClr = $queryClr->row();
// 				$cur_stones1 = explode(',',$resultClr->supplied_stones);
// 				$req_tot = 0;
// 				if(!empty($cur_stones1)){
// 					foreach($cur_stones1 as $cur_stone1){
// 						$req_data = explode('-',$cur_stone1);
// 						$req_tot = $req_tot + (int)$req_data[0];
// 					}
// 					$req_tot = $req_tot +1;
// 				}
// 				$weightigrm = str_replace(" grams","",$resultClr->metal_weight);
// 				$metalprc = 70*$weightigrm;
// 				$stonprc = 14*$req_tot;
// 				$semiMountprce = $metalprc+$stonprc;
// 				$finalsemiMountprce = $semiMountprce*1.5;
// 				$main_amount = $finalsemiMountprce;
// 				$offer_price = $main_amount+225;
// 			}else{
// 				$main_amount = $diamonds['price'];
// 				$offer_price = $diamonds['price'];
// 			}
            $view_data = [
                'diamond' => $diamonds,
                'url' => $url,
                'ringName' => $ringName,
                'product_id' => $product_id,
                'wishlist' => $wishlist ?? '',
                'view1_shapeimage' => $view1_shapeimage,
                'view_shapeimagepop' => $view_shapeimagepop,
                'in_stock_status' => $in_stock_status
            ];

            $is_position_end = false;
        
            if ($i % 3 == 2 || $i == 4 || $i == 5) {
              $is_position_end = true;
            }
            
            $make_html = $this->load->view('diamond/partials/jewelry_card', ['product' => $view_data, 'position_end' => $is_position_end], true);
            $data[] = ['0' => $make_html];
            $i++;
        }
        
        $json_data = [
            "draw" => intval($params['draw']),
            "recordsTotal" => intval($get_toal_data),
            "recordsFiltered" => intval($get_toal_data),
            "data" => $data
        ];
        
        echo json_encode($json_data);
    }

    function engagement_rings_realtime($page_name='') {
		
		$in_stock_status = "Yes";
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start'];
		}else{
			$limit  = 20;
			$offset = 0;
		}
		$where_diamonds	=  array('ABS(id) >' => 0);
		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){
			$amount_min	= array('ABS(price) >' => $_POST['amount_min']);
            $where_diamonds	= array_merge($where_diamonds, $amount_min);
        }
        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){
			if($_POST['amount_max'] == 9999){
				$amount_max	=  array('ABS(price) <' => 999990);
			}else{
				$amount_max	=  array('ABS(price) <' => $_POST['amount_max']);
			}
            $where_diamonds	= array_merge($where_diamonds, $amount_max);
        }
		if(isset($_POST['categoryArr']) && !empty($_POST['categoryArr']) ){
            $wherein1 = $_POST['categoryArr'];
        }else{
			$wherein1 = array();
		}
		if(isset($_POST['stoneShapeArr']) && !empty($_POST['stoneShapeArr']) ){
            $wherein2 = $_POST['stoneShapeArr'];
        }else{
			$wherein2 = array();
		}
		if(isset($_POST['metalArr']) && !empty($_POST['metalArr']) ){
            $wherein3 = $_POST['metalArr'];
        }else{
			$wherein3 = array();
		}
		if(isset($_POST['settingStyleArr']) && !empty($_POST['settingStyleArr']) ){
            $wherein4 = $_POST['settingStyleArr'];
        }else{
			$wherein4 = array();
		}
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('item_number LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'price';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'price';
			$sortby = 'ASC';
		}else{
			$sort = 'rand()';
			$sortby = '';
		}
        $get_toal_data =  $this->Diamondmodel->countengagedring($where_diamonds, $wherein1, $wherein2, $wherein3, $wherein4, 'dev_engagement_rings', 'id');
		$get_diamond_list =  $this->Diamondmodel->getengagedringData('dev_engagement_rings', $where_diamonds, $wherein1, $wherein2, $wherein3, $wherein4, $limit, $offset, $sort, $sortby);
		$main_amount = 0; $offer_price = 0; $view1_shapeimage = ''; $view_shapeimage = ''; $view_shapeimagepop = '';
		$i = 0;
        $all_rows_html = '';
        $row_html = '';
        $items_per_row = 3;
        
        foreach($get_diamond_list as $diamonds){
			$ringName = !empty($diamonds['description'])?$diamonds['description']:$diamonds['name'];
			
			if(!empty($diamonds['image'])){
				$images = explode(";",$diamonds['image']);
				$view1_shapeimage = '';
				if(isset($images[0]) && $images[0] != ''){
					$view1_shapeimage = $images[0];
				}elseif(isset($images[1]) && $images[1] != ''){
					$view1_shapeimage = $images[1];
				}
				if($view1_shapeimage == ''){
					$view1_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
				$view_shapeimagepop = '';
				if(isset($images[1]) && $images[1] != ''){
					$view_shapeimagepop = $images[1];
				}elseif(isset($images[2]) && $images[2] != ''){
					$view_shapeimagepop = $images[2];
				}
				if($view_shapeimagepop == ''){
					$view_shapeimagepop = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
				$view_shapeimage = '';
				if(isset($images[2]) && $images[2] != ''){
					$view_shapeimage = $images[2];
				}elseif(isset($images[3]) && $images[3] != ''){
					$view_shapeimage = $images[3];
				}elseif(isset($images[4]) && $images[4] != ''){
					$view_shapeimage = $images[4];
				}
				if($view_shapeimage == ''){
					$view_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
			}else{
				$view1_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				$view_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				$view_shapeimagepop = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
			}
			$view1_shapeimage = str_replace("xlarge","standard",$view1_shapeimage);
			$view_shapeimage = str_replace("xlarge","standard",$view_shapeimage);
			$view_shapeimagepop = str_replace("xlarge","standard",$view_shapeimagepop);
			if($diamonds['dev_us_id'] > 0){
				$sqlClr = "SELECT metal_weight,supplied_stones FROM dev_us WHERE name LIKE '".$diamonds['name']."' AND id = '".$diamonds['dev_us_id']."' ";
				$queryClr = $this->db->query($sqlClr);
				$resultClr = $queryClr->row();
				$cur_stones1 = explode(',',$resultClr->supplied_stones);
				$req_tot = 0;
				if(!empty($cur_stones1)){
					foreach($cur_stones1 as $cur_stone1){
						$req_data = explode('-',$cur_stone1);
						$req_tot = $req_tot + (int)$req_data[0];
					}
					$req_tot = $req_tot +1;
				}
				$weightigrm = str_replace(" grams","",$resultClr->metal_weight);
				$metalprc = 70*$weightigrm;
				$stonprc = 14*$req_tot;
				$semiMountprce = $metalprc+$stonprc;
				$finalsemiMountprce = $semiMountprce*1.5;
				$main_amount = $finalsemiMountprce;
				$offer_price = $main_amount+225;
			}else{
				$main_amount = $diamonds['price'];
				$offer_price = $diamonds['price'];
			}
			
			$ringName = $diamonds['name'];
			$crts = !empty($diamonds['carat'])?$diamonds['carat']:'0.00';
			$url= base_url().'selection/engagement-rings-detail/'.$diamonds['id'];  
			$diamonds['name']  = $diamonds['name'];
			$diamonds['price'] = $diamonds['price'];
			$diamonds['sku']   = $diamonds['item_number'];
			$diamonds['is_engagement_rings'] = 'true';
			
			for ($f = 0; $f < 12; $f++) {
                $index = $f + 1;
                $diamonds['image' . $index] = isset($images[$f]) && $images[$f] != '' ? $images[$f] : '';
            }
			
			$view_data = [
                'diamond' => $diamonds,
                'url' => $url,
                'ringName' => $ringName,
                'product_id' => $diamonds['id'],
                'wishlist' => $wishlist ?? '',
                'view1_shapeimage' => $view1_shapeimage,
                'view_shapeimagepop' => $view_shapeimagepop,
                'in_stock_status' => $in_stock_status
            ];

            $is_position_end = false;
        
            if ($i % 3 == 2 || $i == 4 || $i == 5) {
              $is_position_end = true;
            }
            
            $make_html = $this->load->view('diamond/partials/jewelry_card', ['product' => $view_data, 'position_end' => $is_position_end], true);
            $data[] = ['0' => $make_html];
            $i++;
        }
		$json_data = array(
			"draw"				=> intval($params['draw']),
			"recordsTotal"		=> intval($get_toal_data),
			"recordsFiltered"	=> intval($get_toal_data),
			"data"				=> $data
		);
	    echo json_encode($json_data);
    }
    
    function engagement_ring_style_realtime($page_name='') {
        $in_stock_status = "Yes";
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start'];
		}else{
			$limit  = 20;
			$offset = 0;
		}
        $where_diamonds	=  array('ABS(id) >' => 0);
		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){
			$amount_min	= array('ABS(price) >' => $_POST['amount_min']);
            $where_diamonds	= array_merge($where_diamonds, $amount_min);
        }
        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){
			if($_POST['amount_max'] == 9999){
				$amount_max	=  array('ABS(price) <' => 999990);
			}else{
				$amount_max	=  array('ABS(price) <' => $_POST['amount_max']);
			}
            $where_diamonds	= array_merge($where_diamonds, $amount_max);
        }
		if(isset($_POST['categoryArr']) && !empty($_POST['categoryArr']) ){
            $wherein1 = $_POST['categoryArr'];
        }else{
			$wherein1 = array();
		}
		if(isset($_POST['stoneShapeArr']) && !empty($_POST['stoneShapeArr']) ){
            $wherein2 = $_POST['stoneShapeArr'];
        }else{
			$wherein2 = array();
		}
		if(isset($_POST['metalArr']) && !empty($_POST['metalArr']) ){
            $wherein3 = $_POST['metalArr'];
        }else{
			$wherein3 = array();
		}
		if(isset($_POST['settingStyleArr']) && !empty($_POST['settingStyleArr']) ){
            $wherein4 = $_POST['settingStyleArr'];
        }else{
			$wherein4 = array();
		}
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('item_number LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'price';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'price';
			$sortby = 'ASC';
		}else{
			$sort = 'rand()';
			$sortby = '';
		}
        $get_toal_data =  $this->Diamondmodel->countengagedringStyle($where_diamonds, $wherein1, $wherein2, $wherein3, $wherein4, 'dev_engagement_rings', 'id');
		$get_diamond_list =  $this->Diamondmodel->getengagedringDataStyle('dev_engagement_rings', $where_diamonds, $wherein1, $wherein2, $wherein3, $wherein4, $limit, $offset, $sort, $sortby);
		$offer_price = 0; $view1_shapeimage = ''; $view_shapeimage = ''; $view_shapeimagepop = '';
        foreach($get_diamond_list as $diamonds){
			$ringName = !empty($diamonds['description'])?$diamonds['description']:$diamonds['name'];
			if(!empty($diamonds['image'])){
				$images = explode(";",$diamonds['image']);
			
				$view1_shapeimage = '';
				if(isset($images[0]) && $images[0] != ''){
					$view1_shapeimage = $images[0];
				}elseif(isset($images[1]) && $images[1] != ''){
					$view1_shapeimage = $images[1];
				}
				if($view1_shapeimage == ''){
					$view1_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
				$view_shapeimagepop = '';
				if(isset($images[1]) && $images[1] != ''){
					$view_shapeimagepop = $images[1];
				}elseif(isset($images[2]) && $images[2] != ''){
					$view_shapeimagepop = $images[2];
				}
				if($view_shapeimagepop == ''){
					$view_shapeimagepop = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
				$view_shapeimage = '';
				if(isset($images[2]) && $images[2] != ''){
					$view_shapeimage = $images[2];
				}elseif(isset($images[3]) && $images[3] != ''){
					$view_shapeimage = $images[3];
				}
				if($view_shapeimage == ''){
					$view_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
			}else{
				$view1_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				$view_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				$view_shapeimagepop = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
			}
			$view1_shapeimage = str_replace("xlarge","standard",$view1_shapeimage);
			$view_shapeimage = str_replace("xlarge","standard",$view_shapeimage);
			$view_shapeimagepop = str_replace("xlarge","standard",$view_shapeimagepop);
			$offer_price = $diamonds['price'];
 echo "%%%%%%%%%%%".$view1_shapeimage;
			$make_html	= '<div class="per-product" onmouseover="showoverlayin('.$diamonds['id'].')" onmouseout="showoverlayout('.$diamonds['id'].')">
				<div class="thumbnail-out had-matchheight" data-pid="'.$diamonds['id'].'" style="height: 394px;">
					<div class="thumbnail" id="thumbnail_'.$diamonds['id'].'">
						<div class="ir218-snippet-property google-event-tracker review-star clk_through" data-toggle="review-star" data-category="Listing Page" data-action="Click" data-label="Click Review Stars">
							<span class="ir218-snippet-stars">
								<a href="'.SITE_URL.'selection/wedding-band-detail/'.$diamonds['id'].'" style="background-position:left -130px;" class="ir218-stars ir218-stars-small" aria-label="Review"></a>
							</span>
						</div>
						<span class="heart niwl" data-toggle="wishlist" data-product="'.$diamonds['id'].'" data-remove-related="true">
							<span class="iconfont iconfont-heart"></span><span class="txt">want</span>
						</span>
						<span></span>
						<div class="item-dis">
							<div class="gl-jCarouselLite6">
								<div class="custom-container widget nonCircular">
									<div class="mid">
										<a href="'.SITE_URL.'selection/wedding-band-detail/'.$diamonds['id'].'" class="clk_through top_lg pdp_url" data-image="'.$view1_shapeimage.'" data-side-image="'.$view1_shapeimage.'" data-category="Listing Page" data-action="Click" data-label="Engagement Ring|Click to PDP">
											<span class="modal-product-superposition load-sync load-overlay load-base" onmouseover="bigImg(\''.$view_shapeimagepop.'\',\''.$diamonds['id'].'\')" onmouseout="normalImg(\''.$view1_shapeimage.'\',\''.$diamonds['id'].'\')">
												<img alt="'.$ringName.'" data-original="'.$view1_shapeimage.'" src="'.$view1_shapeimage.'" width="250" height="250" class="img-responsive center-block lazyload loaded" style="width:250px;height:250px; display: block; opacity: 1;" data-load="load-base">
												<img alt="'.$ringName.'" id="img_'.$diamonds['id'].'" class="img-responsive upper lazyload loaded" style="width:250px;height:250px;" data-original="'.$view1_shapeimage.'" src="'.$view1_shapeimage.'" data-load="load-overlay">
											</span>
										</a>
									</div>
								</div>
							</div>
							<div class="caption">
								<a href="'.SITE_URL.'selection/wedding-band-detail/'.$diamonds['id'].'" class="clk_through">
									<small class="firstline"></small>
									<div class="limit">
										<span class="h3 title1">'.$ringName.'</span>
										<div style="line-height: 16px;"><b>SKU:</b> <a href="'. SITE_URL .'selection/wedding-band-detail/'.$diamonds['id'].'" style="color: #0a2b49;">'.$diamonds['item_number'].'</a></div>
									</div>
								</a>
								<span class="money">$'._nf($offer_price).'</span>
								<div class="in-stock">
                                    <b>In Stock:</b> '.$in_stock_status.'
                                </div>
							</div>
						</div>
					</div>
				</div>
			</div>';
			$make_array  = array(
				'0'	=> $make_html
			); 
	        $data[] = $make_array;	
        }
		$json_data = array(
			"draw"				=> intval($params['draw']),
			"recordsTotal"		=> intval($get_toal_data),
			"recordsFiltered"	=> intval($get_toal_data),
			"data"				=> $data
		);
	    echo json_encode($json_data);
    }
	function setFilters(){
        if(isset($_POST)){
            $temp = [];
            if(array_key_exists('variant',$_POST) && $_POST['variant'] != Null){
                $temp['variation'] = $_POST['variant'];
            }
            if(array_key_exists('metal_type',$_POST) && $_POST['metal_type'] != Null){
                $temp['metal_type'] = $_POST['metal_type'];
            }
            if(array_key_exists('metal_color',$_POST) && $_POST['metal_color'] != Null){
                $temp['metal_color'] = $_POST['metal_color'];
            }
			if(array_key_exists('finish_level',$_POST) && $_POST['finish_level'] != Null){
                $temp['finish_level'] = $_POST['finish_level'];
            }
			if(array_key_exists('diamond_quality',$_POST) && $_POST['diamond_quality'] != Null){
                $temp['diamond_quality'] = $_POST['diamond_quality'];
            }
            
            $product_id = $_POST['product_id'];
            $ht =''; $ht1 ='';
            $i=0;
            foreach($temp as $k=>$v){
				if($k == 'finish_level'){
					$ht .= "( a.finish = '".trim($v)."')";
				}elseif($k == 'diamond_quality'){
					$ht .= "( a.quality = '".trim($v)."')";
				}else{
					if($k != 'variation'){
						$ht .= "( a.".$k." = '".trim($v)."')";
					}
				}
                $ht1 .= "( a.".$k." = '".trim($v)."')";
                if($i<count($temp)-1){
                    $ht .=" and ";
					$ht1 .=" and ";
                }
                $i++;
            }
			
			$this->db->select('a.price_website');
            $this->db->from('dev_jewelries_new a');
            $this->db->where($ht);
            $this->db->where('a.stock_real_number LIKE',$product_id);
            $resulted = $this->db->get()->row();
			if(!empty($resulted)){
				$retailPrice = $resulted->price_website;
				$data = array();
				$data['retail_price'] = _nf($retailPrice,0);
				$data['price'] = _nf($retailPrice,0);
				$data['price'] =  ($data['price']==null)?0:$data['price'];
				$ezvalue_row = $this->Commonmodel->getEzOptionValues();
				$first_ez_value = $ezvalue_row[0]['ezvalue'];
				$second_ez_value = $ezvalue_row[1]['ezvalue'];
				$data['3ez'] = _nf($retailPrice/$first_ez_value, 2);
				$data['5ez'] = _nf($retailPrice/$second_ez_value, 2);
				echo json_encode(['type'=>'success','tez'=> $data['3ez'],'fez'=>$data['5ez'],'msg'=>$data,'price'=> str_replace(",","",$data['price']),'retail_price'=>$data['retail_price']]);
			}else{
				$this->db->select('a.retail_pricing');
				$this->db->from('dev_overnight_variant a');
				$this->db->where($ht1);
				$this->db->where('a.product_id LIKE',$product_id);
				$result = $this->db->get()->row();
				$retailPrices = str_replace("$","",$result->retail_pricing);
				$retailPrice = $retailPrices/2;
				$data = array();
				$data['retail_price'] = _nf($retailPrice,0);
				$data['price'] = _nf($retailPrice,0);
				$data['price'] =  ($data['price']==null)?0:$data['price'];
				$ezvalue_row = $this->Commonmodel->getEzOptionValues();
				$first_ez_value = $ezvalue_row[0]['ezvalue'];
				$second_ez_value = $ezvalue_row[1]['ezvalue'];
				$data['3ez'] = _nf($retailPrice/$first_ez_value, 2);
				$data['5ez'] = _nf($retailPrice/$second_ez_value, 2);
				echo json_encode(['type'=>'success','tez'=> $data['3ez'],'fez'=>$data['5ez'],'msg'=>$data,'price'=> str_replace(",","",$data['price']),'retail_price'=>$data['retail_price']]);
			}
		}else{
			echo json_encode(['type'=>'success','msg'=>'value set']);
		}
	}
	function star_collection($page_name='') {
        $data['diamond_page_name'] = 'star-collection';
        $data['title'] = "The Star Collection";
        $output = $this->load->view('diamond/star-collection', $data, true);
        $this->output($output, $data, true);
		$this->output->cache(120);
    }
	function star_collection_realtime($page_name=''){
	    $in_stock_status = "Yes";
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start'];
		}else{
			$limit  = 21;
			$offset = 0;
		}
        $where_diamonds	=  array('ABS(ur.final_price) >' => 0);
		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){
			$amount_min	= array('ABS(ur.final_price) >' => $_POST['amount_min']);
            $where_diamonds	= array_merge($where_diamonds, $amount_min);
        }
        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){
			if($_POST['amount_max'] == 9999){
				$amount_max	=  array('ABS(ur.final_price) <' => 999990);
			}else{
				$amount_max	=  array('ABS(ur.final_price) <' => $_POST['amount_max']);
			}
            $where_diamonds	= array_merge($where_diamonds, $amount_max);
        }
		$wherein0 = $this->uri->segment(3);
		if(isset($_POST['categoryArr']) && !empty($_POST['categoryArr']) ){
            $wherein1 = $_POST['categoryArr'];
        }else{
			$wherein1 = array();
		}
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('p.product LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'ur.final_price';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'ur.final_price';
			$sortby = 'ASC';
		}else{
			$sort = 'rand()';
			$sortby = '';
		}
        $get_toal_data =  $this->Diamondmodel->countStarCollection($where_diamonds, $wherein0, $wherein1, 'us_product', 'id');
		$get_diamond_list =  $this->Diamondmodel->getStarCollectionData('us_product', $where_diamonds, $wherein0, $wherein1, $limit, $offset, $sort, $sortby);
        foreach($get_diamond_list as $diamonds){
			$getImages =  $this->Diamondmodel->getStarCollectionImages($diamonds['product']);
			if(!empty($getImages)){
				if(!empty($getImages[0]->ImagePath) && file_exists('scrapper/imgs/'. $getImages[0]->ImagePath.'')){
					$view1_shapeimage = get_image_path($getImages[0]->ImagePath);
				}elseif(!empty($getImages[1]->ImagePath) && file_exists('scrapper/imgs/'. $getImages[1]->ImagePath.'')){
					$view1_shapeimage = get_image_path($getImages[1]->ImagePath);
				}else{
					$view1_shapeimage = SITE_URL.'images/no_image.jpeg';
				}
				if(!empty($getImages[1]->ImagePath) && file_exists('scrapper/imgs/'. $getImages[1]->ImagePath .'')){
					$view_shapeimage = get_image_path($getImages[1]->ImagePath);
				}elseif(!empty($getImages[2]->ImagePath) && file_exists('scrapper/imgs/'. $getImages[2]->ImagePath.'')){
					$view_shapeimage = get_image_path($getImages[2]->ImagePath);
				}else{
					$view_shapeimage = SITE_URL.'images/no_image.jpeg';
				}
				if(!empty($getImages[2]->ImagePath) && file_exists('scrapper/imgs/'. $getImages[2]->ImagePath .'')){
					$view_shapeimagepop = get_image_path($getImages[2]->ImagePath);
				}elseif(!empty($getImages[3]->ImagePath) && file_exists('scrapper/imgs/'. $getImages[3]->ImagePath.'')){
					$view_shapeimagepop = get_image_path($getImages[3]->ImagePath);
				}else{
					$view_shapeimagepop = SITE_URL.'images/no_image.jpeg';
				}
			}else{
				$view_shapeimage = SITE_URL.'images/no_image.jpeg';
				$view1_shapeimage = SITE_URL.'images/no_image.jpeg';
				$view_shapeimagepop = SITE_URL.'images/no_image.jpeg';
			}
			$make_html	= '<div class="per-product" onmouseover="showoverlayin('.$diamonds['id'].')" onmouseout="showoverlayout('.$diamonds['id'].')">
				<div class="thumbnail-out had-matchheight" data-pid="'.$diamonds['id'].'" style="height: 394px;">
					<div class="thumbnail" id="thumbnail_'.$diamonds['id'].'">
						<div class="ir218-snippet-property google-event-tracker review-star clk_through" data-toggle="review-star" data-category="Listing Page" data-action="Click" data-label="Click Review Stars">
							<span class="ir218-snippet-stars">
								<a href="'.SITE_URL.'selection/star-collection-detail/'.$diamonds['id'].'" style="background-position:left -130px;" class="ir218-stars ir218-stars-small" aria-label="Review"></a>
							</span>
						</div>
						<span class="heart niwl" data-toggle="wishlist" data-product="'.$diamonds['id'].'" data-remove-related="true">
							<span class="iconfont iconfont-heart"></span><span class="txt">want</span>
						</span>
						<span></span>
						<div class="item-dis">
							<div class="gl-jCarouselLite7">
								<div class="custom-container widget nonCircular">
									<div class="mid">
										<a href="'.SITE_URL.'selection/star-collection-detail/'.$diamonds['id'].'" class="clk_through top_lg pdp_url" data-image="'.$view1_shapeimage.'" data-side-image="'.$view1_shapeimage.'" data-category="Listing Page" data-action="Click" data-label="Engagement Ring|Click to PDP">
											<span class="modal-product-superposition load-sync load-overlay load-base" onmouseover="bigImg(\''.$view_shapeimagepop.'\',\''.$diamonds['id'].'\')" onmouseout="normalImg(\''.$view1_shapeimage.'\',\''.$diamonds['id'].'\')">
												<img alt="Twisted Engagement Ring" data-original="'.$view1_shapeimage.'" src="'.$view1_shapeimage.'" width="250" height="250" class="img-responsive center-block lazyload loaded" style="width:250px;height:250px; display: block; opacity: 1;" data-load="load-base">
												<img alt="Twisted Engagement Ring" class="img-responsive upper lazyload loaded" style="width:250px;height:250px;" data-original="'.$view_shapeimage.'" src="'.$view_shapeimage.'" data-load="load-overlay">
											</span>
										</a>
									</div>
								</div>
							</div>
							<div class="caption">
								<a href="'.SITE_URL.'selection/star-collection-detail/'.$diamonds['id'].'" class="clk_through">
									<small class="firstline"></small>
									<div class="limit">
										<span class="h3 title1">'.$diamonds['product'].'</span>
										<small class="old_splite">Diamond Ring <span class="metal">('.$diamonds['side_stone_total_weight'].')</span> </small>
									</div>
								</a>
								<span class="money">$'._nf($diamonds['final_price']).'</span>
								<div class="in-stock">
                                    <b>In Stock:</b> '.$in_stock_status.'
                                </div>
							</div>
						</div>
					</div>
				</div>
			</div>';
			$make_array  = array(
				'0'	=> $make_html
			); 
	        $data[] = $make_array;
        }
		$json_data = array(
			"draw"				=> intval($params['draw']),
			"recordsTotal"		=> intval($get_toal_data),
			"recordsFiltered"	=> intval($get_toal_data),
			"data"				=> $data
		);
	    echo json_encode($json_data);
    }
	function setStarCollectionFilters(){
        if(isset($_POST)){
			$product_id = $_POST['product_id'];
			$sqlring = "SELECT id FROM us_configuration WHERE 1 = 1";
            if(array_key_exists('metal_type',$_POST) && $_POST['metal_type'] != Null){
				$sqlring .= ' AND metal_type LIKE "'.$_POST['metal_type'].'"';
            }
            if(array_key_exists('metal_color',$_POST) && $_POST['metal_color'] != Null){
                $sqlring .= ' AND metal_color LIKE "'.$_POST['metal_color'].'"';
            }
			if(array_key_exists('finish_level',$_POST) && $_POST['finish_level'] != Null){
                $sqlring .= ' AND finish_option LIKE "'.$_POST['finish_level'].'"';
            }
			if(array_key_exists('diamond_quality',$_POST) && $_POST['diamond_quality'] != Null){
                $sqlring .= ' AND quality LIKE "'.$_POST['diamond_quality'].'"';
            }
			$rsring = $this->db->query($sqlring);
			$resut = $rsring->result_array();
			$results = count($resut[0]);
			if($results > 0){
				$this->db->select('final_price');
				$this->db->from('us_price');
				$this->db->where('id_config',$resut[0]['id']);
				$this->db->where('id_item',$product_id);
				$resulted = $this->db->get()->row();
				$retailPrice = $resulted->final_price*1.5;
				$wirePrice = $retailPrice*0.03;
				$wirePrices =  _nf($retailPrice-$wirePrice, 0);
				$data['retail_price'] = _nf($retailPrice,0);
				$data['3ez'] = _nf($retailPrice/3, 2);
				$data['5ez'] = _nf($retailPrice/5, 2);
				echo json_encode(['type'=>'success','msg'=>'New Value','tez'=> $data['3ez'],'fez'=>$data['5ez'],'price' => $retailPrice,'retail_price'=>$data['retail_price'],'wire_price'=>$wirePrices]);
			}else{
				echo json_encode(['type'=>'success','msg'=>'Value set']);
			}
		}else{
			echo json_encode(['type'=>'success','msg'=>'Value set']);
		}
	}
	function wedding_bands($page_name='') {
        $data['diamond_page_name'] = 'wedding-bands';
        $data['title'] = "Wedding Bands";
        $output = $this->load->view('diamond/wedding-bands', $data, true);
        $this->output($output, $data, true);
		$this->output->cache(120);
    }
    function wedding_bands_realtime($page_name='') {
        $in_stock_status = "Yes";
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start'];
		}else{
			$limit  = 20;
			$offset = 0;
		}
        $where_diamonds	=  array('ABS(ud.id) >' => 0); $where_diamondc	=  array('ABS(ud.id) >' => 0);
		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){
			$amount_min	= array('ABS(ur.priceRetail) >' => $_POST['amount_min']);
            $where_diamonds	= array_merge($where_diamonds, $amount_min);
        }
        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){
			if($_POST['amount_max'] == 9999){
				$amount_max	=  array('ABS(ur.priceRetail) <' => 999990);
			}else{
				$amount_max	=  array('ABS(ur.priceRetail) <' => $_POST['amount_max']);
			}
            $where_diamonds	= array_merge($where_diamonds, $amount_max);
        }
		if(isset($_POST['categoryArr']) && !empty($_POST['categoryArr']) ){
            $wherein1 = $_POST['categoryArr'];
        }else{
			$wherein1 = array();
		}
		if(isset($_POST['stoneShapeArr']) && !empty($_POST['stoneShapeArr']) ){
            $wherein2 = $_POST['stoneShapeArr'];
        }else{
			$wherein2 = array();
		}
		if(isset($_POST['metalArr']) && !empty($_POST['metalArr']) ){
            $wherein3 = $_POST['metalArr'];
        }else{
			$wherein3 = array();
		}
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('ud.product_id_set LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
			$where_diamondc	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'ur.priceRetail';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'ur.priceRetail';
			$sortby = 'ASC';
		}else{
			$sort = 'rand()';
			$sortby = '';
		}
		$get_diamond_list =  $this->Diamondmodel->getWeddingbandsData('dev_us', $where_diamonds, $wherein1, $wherein2, $wherein3, $limit, $offset, $sort, $sortby);
		$main_amount = 0; $offer_price = 0; $count = 0;
        foreach($get_diamond_list as $diamonds){
			$ringName = !empty($diamonds['description'])?$diamonds['description']:$diamonds['name'];
			$sqlthumb = "SELECT ImagePath, ImagePathThumb FROM images WHERE ItemNumber LIKE '".$diamonds['name']."' ORDER BY `SortOrder` DESC";
			$resulthumb = $this->db->query($sqlthumb);
			$arthumb = $resulthumb->result_array();
			$imgArr = array();
			foreach($arthumb as $imgs){
				$imgArr[] = $imgs['ImagePath'];
			}
			if(!empty($imgArr)){
				$images = $imgArr;
				if(isset($images[0]) && $images[0] != ''){
					$view1_shapeimage = $images[0];
				}elseif(isset($images[1]) && $images[1] != ''){
					$view1_shapeimage = $images[1];
				}elseif(isset($images[2]) && $images[2] != ''){
					$view1_shapeimage = $images[2];
				}
				if($view1_shapeimage == ''){
					$view1_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
				if(isset($images[1]) && $images[1] != ''){
					$view_shapeimagepop = $images[1];
				}elseif(isset($images[2]) && $images[2] != ''){
					$view_shapeimagepop = $images[2];
				}elseif(isset($images[3]) && $images[3] != ''){
					$view_shapeimagepop = $images[3];
				}
				if($view_shapeimagepop == ''){
					$view_shapeimagepop = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
				if(isset($images[2]) && $images[2] != ''){
					$view_shapeimage = $images[2];
				}elseif(isset($images[3]) && $images[3] != ''){
					$view_shapeimage = $images[3];
				}elseif(isset($images[4]) && $images[4] != ''){
					$view_shapeimage = $images[4];
				}
				if($view_shapeimage == ''){
					$view_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				}
			}else{
				$view1_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				$view_shapeimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
				$view_shapeimagepop = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";
			}
			$view1_shapeimage = str_replace("xlarge","standard",$view1_shapeimage);
			$view_shapeimage = str_replace("xlarge","standard",$view_shapeimage);
			$view_shapeimagepop = str_replace("xlarge","standard",$view_shapeimagepop);
			$main_amount = $diamonds['priceRetail'];
			$offer_price = $diamonds['priceRetail'];
			if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){ $amountmin = $_POST['amount_min']; }else{ $amountmin = 1; }
			if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){
				if($_POST['amount_max'] == 9999){ $amountmax = 999990; }else{ $amountmax = $_POST['amount_max']; }
			}else{ $amountmax = 999990; }
			if($offer_price >= $amountmin && $offer_price <= $amountmax){
				$make_html	= '<div class="per-product" onmouseover="showoverlayin('.$diamonds['ring_id'].')" onmouseout="showoverlayout('.$diamonds['ring_id'].')">
					<div class="thumbnail-out had-matchheight" data-pid="'.$diamonds['ring_id'].'" style="height: 394px;">
						<div class="thumbnail" id="thumbnail_'.$diamonds['ring_id'].'">
							<div class="ir218-snippet-property google-event-tracker review-star clk_through" data-toggle="review-star" data-category="Listing Page" data-action="Click" data-label="Click Review Stars">
								<span class="ir218-snippet-stars">
									<a href="'.SITE_URL.'selection/wedding-bands-detail/'.$diamonds['ring_id'].'" style="background-position:left -130px;" class="ir218-stars ir218-stars-small" aria-label="Review"></a>
								</span>
							</div>
							<span class="heart niwl" data-toggle="wishlist" data-product="'.$diamonds['ring_id'].'" data-remove-related="true">
								<span class="iconfont iconfont-heart"></span><span class="txt">want</span>
							</span>
							<span></span>
							<div class="item-dis">
								<div class="gl-jCarouselLite8">
									<div class="custom-container widget nonCircular">
										<div class="mid">
											<a href="'.SITE_URL.'selection/wedding-bands-detail/'.$diamonds['ring_id'].'" class="clk_through top_lg pdp_url" data-image="'.$view1_shapeimage.'" data-side-image="'.$view1_shapeimage.'" data-category="Listing Page" data-action="Click" data-label="Engagement Ring|Click to PDP">
												<span class="modal-product-superposition load-sync load-overlay load-base" onmouseover="bigImg(\''.$view_shapeimagepop.'\',\''.$diamonds['id'].'\')" onmouseout="normalImg(\''.$view1_shapeimage.'\',\''.$diamonds['id'].'\')">
													<img alt="'.$ringName.'" data-original="'.$view1_shapeimage.'" src="'.$view1_shapeimage.'" width="250" height="250" class="img-responsive center-block lazyload loaded" style="width:250px;height:250px; display: block; opacity: 1;" data-load="load-base">
													<img alt="'.$ringName.'" id="img_'.$diamonds['ring_id'].'" class="img-responsive upper lazyload loaded" style="width:250px;height:250px;" data-original="'.$view1_shapeimage.'" src="'.$view1_shapeimage.'" data-load="load-overlay">
												</span>
											</a>
										</div>
									</div>
								</div>
								<div class="caption">
									<a href="'.SITE_URL.'selection/wedding-bands-detail/'.$diamonds['ring_id'].'" class="clk_through">
										<small class="firstline"></small>
										<div class="limit">
											<span class="h3 title1">'.$ringName.'</span>
											<small class="old_splite">Wedding Ring <span class="metal">('.$diamonds['stone_weight'].')</span> </small>
										</div>
									</a>
									<span class="money">$'._nf($offer_price).'</span>
									<div class="in-stock">
                                        <b>In Stock:</b> '.$in_stock_status.'
                                    </div>
								</div>
							</div>
						</div>
					</div>
				</div>';
				$make_array  = array('0'=> $make_html); 
				$data[] = $make_array;
				$count++;
			}
        }
		$get_toal_data =  $this->Diamondmodel->countWeddingbands($where_diamondc, $wherein1, $wherein2, 'dev_us', 'ud.id');
		$json_data = array(
			"draw"				=> intval($params['draw']),
			"recordsTotal"		=> intval($count),
			"recordsFiltered"	=> intval($get_toal_data),
			"data"				=> $data
		);
	    echo json_encode($json_data);
    }
	function fine_jewelry($page_name='') {


        if($page_name == ''){
            $data['diamond_page_name']	= 'fine-jewelry';
        }else{
            $data['diamond_page_name']	= $page_name;
        }
        $data['title'] = "Fine Jewelry";
		$output = $this->load->view('diamond/fine_jewelry_stuller', $data, true);
		$this->output($output, $data, true);
		$this->output->cache(5);
    }

    /**
     * "Lab Jwelery" nav — table lab_jwelery. Its column names aren't
     * confirmed on this checkout (table only exists on production), so
     * filters resolve against candidate column names via SHOW COLUMNS
     * rather than assuming exact names, same approach as Lab_jewelry_admin.
     */
    function lab_jewelry($slug = '') {
        $this->load->helper('lab_jewelry_menu');
        $menu_item = lab_jewelry_menu_item_by_slug($slug);
        $filters = $menu_item ? $menu_item['filters'] : array();

        $table = 'lab_jwelery';
        $columns = array();
        $colq = $this->db->query('SHOW COLUMNS FROM `' . $table . '`');
        if ($colq && $colq->num_rows() > 0) {
            foreach ($colq->result_array() as $r) {
                $columns[] = $r['Field'];
            }
        }

        $resolve_col = function ($candidates) use ($columns) {
            $lower = array();
            foreach ($columns as $c) {
                $lower[strtolower($c)] = $c;
            }
            foreach ($candidates as $name) {
                if (isset($lower[strtolower($name)])) {
                    return $lower[strtolower($name)];
                }
            }
            return '';
        };

        $col_category     = $resolve_col(array('category', 'Category', 'jewelry_category', 'menu_category'));
        $col_style        = $resolve_col(array('style', 'Style', 'style_sub_type', 'sub_style'));
        $col_diamond_type = $resolve_col(array('diamond_type', 'Diamond_Type', 'stone_type'));
        $col_metal        = $resolve_col(array('metal', 'Metal', 'metal_color', 'metal_type'));

        $where = '1=1';
        $binds = array();
        if (!empty($filters['category']) && $col_category !== '') {
            $where .= ' AND `' . $col_category . '` = ?';
            $binds[] = $filters['category'];
        }
        if (!empty($filters['style']) && $col_style !== '') {
            $where .= ' AND `' . $col_style . '` = ?';
            $binds[] = $filters['style'];
        }
        if (!empty($filters['diamond_type']) && $col_diamond_type !== '') {
            $where .= ' AND `' . $col_diamond_type . '` = ?';
            $binds[] = $filters['diamond_type'];
        }
        if (!empty($filters['metal']) && $col_metal !== '') {
            $where .= ' AND `' . $col_metal . '` = ?';
            $binds[] = $filters['metal'];
        } elseif (!empty($filters['metal_like']) && $col_metal !== '') {
            $esc = $this->db->escape_like_str($filters['metal_like']);
            $where .= " AND `{$col_metal}` LIKE '%{$esc}%'";
        }

        $page   = max(1, (int) $this->input->get('page'));
        $limit  = 24;
        $offset = ($page - 1) * $limit;

        $rows  = array();
        $total = 0;
        if (!empty($columns)) {
            $count_q = $this->db->query("SELECT COUNT(*) AS cnt FROM `{$table}` WHERE {$where}", $binds);
            $total = ($count_q && $count_q->num_rows()) ? (int) $count_q->row()->cnt : 0;

            $order_col = in_array('id', $columns, true) ? 'id' : $columns[0];
            $sql = "SELECT * FROM `{$table}` WHERE {$where} ORDER BY `{$order_col}` DESC LIMIT " . (int) $offset . ', ' . (int) $limit;
            $q = $this->db->query($sql, $binds);
            $rows = $q ? $q->result_array() : array();
        }

        $data['title']             = $menu_item ? $menu_item['label'] . ' - Lab Jewelry' : 'Lab Jewelry';
        $data['lab_jewelry_label'] = $menu_item ? $menu_item['label'] : 'All Lab Jewelry';
        $data['rows']              = $rows;
        $data['total']             = $total;
        $data['page']              = $page;
        $data['limit']             = $limit;
        $data['total_pages']       = $limit > 0 ? (int) ceil($total / $limit) : 1;
        $data['slug']              = $slug;
        $data['table_missing']     = empty($columns);
        $data['name_col']  = $resolve_col(array('name', 'Name', 'title', 'product_name'));
        $data['price_col'] = $resolve_col(array('price', 'sale_price', 'Sale_Price', 'list_price'));
        $data['image_col'] = $resolve_col(array('image_url', 'Image_URL', 'image', 'main_image', 'image_1'));
        $data['video_col'] = $resolve_col(array('video_url', 'Video_Link', 'video', 'video_1'));

        $output = $this->load->view('diamond/lab_jewelry_listing', $data, true);
        $this->output($output, $data, true);
    }

    function rc_inventory($page_name='') {
        if($page_name == ''){
            $data['diamond_page_name']	= 'fine-jewelry';
        }else{
            $data['diamond_page_name']	= $page_name;
        }
        $data['title'] = "Fine Jewelry";
		$output = $this->load->view('diamond/rc_inventory', $data, true);
		$this->output($output, $data, true);
		$this->output->cache(5);
    }
    
    function overnight_mounting($page_name='') {
        if($page_name == ''){
            $data['diamond_page_name']	= 'fine-jewelry';
        }else{
            $data['diamond_page_name']	= $page_name;
        }
        $data['title'] = "Fine Jewelry";
		$output = $this->load->view('diamond/overnight_mounting', $data, true);
		$this->output($output, $data, true);
		$this->output->cache(5);
    }
    
    function overnight_mounting_realtime($page_name='') {
        $in_stock_status = "Yes";
        // $sql = "SELECT * FROM overnight_mounting_api";
        // $all_details = $this->Diamondmodel->query($sql);
        
        // //print_r($all_details);
        
        // foreach($all_details as $key=>$value){
        //     $default_metal = explode('KT',$value['metalType']);
            
        //     $colors = explode('/',$value['metalColor']);
            
        //     $default_metal_color = [];
        //     $final = '';
        //     if($colors != []){
        //         foreach($colors as $key1=>$value1){
        //             if($value1 == 'All White'){
        //                 $value1 = "White";
        //             }
        //              array_push($default_metal_color,$default_metal[0].'K '.$value1.$default_metal[1]);
        //         }
            
            
        //         $final  = implode(' ',$default_metal_color);
        //     }
        //     $this->Diamondmodel->update('overnight_mounting_api',['id'=>$value['id']],['metaltypecolor'=>$final]);
            
        // }
        
        // exit();
        
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
    	
    // 	print_r($_POST);
    	
    // 	exit();
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start'];
		}else{
			$limit  = 20;
			$offset = 0;
		}
        //$where_diamonds	=  array('CostPrice >' => 0);
        $where_diamonds	= array();
        //------------------------------Price-----------------------------------
// 		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){
// 			$amount_min	= array('ABS(CostPrice) >' => $_POST['amount_min']);
//             $where_diamonds	= array_merge($where_diamonds, $amount_min);
//         }
//         if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){
// 			if($_POST['amount_max'] == 9999){
// 				$amount_max	=  array('ABS(CostPrice) <' => 999990);
// 			}else{
// 				$amount_max	=  array('ABS(CostPrice) <' => $_POST['amount_max']);
// 			}
//             $where_diamonds	= array_merge($where_diamonds, $amount_max);
//         }
		if(isset($_POST['categoryArr']) && !empty($_POST['categoryArr']) ){
            $wherein1 = $_POST['categoryArr'];
        }else{
			$wherein1 = array();
		}
		if(isset($_POST['stoneShapeArr']) && !empty($_POST['stoneShapeArr']) ){
            $wherein2 = $_POST['stoneShapeArr'];
        }else{
			$wherein2 = array();
		}
		if(isset($_POST['stoneMetalArr']) && !empty($_POST['stoneMetalArr']) ){
            $wherein3 = $_POST['stoneMetalArr'];
        }else{
			$wherein3 = array();
		}
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('stock_real_number LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'id';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'id';
			$sortby = 'ASC';
		}else{
			$sort = 'rand()';
			$sortby = '';
		}
		$get_toal_data = $this->Diamondmodel->countfinejewelar2($where_diamonds, $wherein1, $wherein2, $wherein3, 'overnight_mounting_api');
 		//echo $this->db->last_query(); exit();
		
        $get_diamond_list = $this->Diamondmodel->getfinejewelarData2('overnight_mounting_api', $where_diamonds, $wherein1, $wherein2, $wherein3, $limit, $offset, $sort, $sortby);
		//echo $this->db->last_query();exit();
		//print_r($get_diamond_list);exit();
		$img = '';
        foreach($get_diamond_list as $diamonds){
			if($diamonds['image1'] != ""){
				$view1_shapeimage = $diamonds['image1'];
			}elseif($diamonds['image2'] != ""){
				$view1_shapeimage = $diamonds['image2'];
			}elseif($diamonds['image3'] != ""){
				$view1_shapeimage = $diamonds['image3'];
			}else{
				$view1_shapeimage	= SITE_URL .'images/no_image.jpeg';
			}
			if($diamonds['image2'] != ""){
				$view_shapeimage = $diamonds['image2'];
			}elseif($diamonds['image3'] != ""){
				$view_shapeimage = $diamonds['image3'];
			}elseif($diamonds['image4'] != ""){
				$view_shapeimage = $diamonds['image4'];
			}else{
				$view_shapeimage	= SITE_URL .'images/no_image.jpeg';
			}
			if($diamonds['image3'] != ""){
				$view_shapeimagepop = $diamonds['image3'];
			}elseif($diamonds['image4'] != ""){
				$view_shapeimagepop = $diamonds['image4'];
			}elseif($diamonds['image5'] != ""){
				$view_shapeimagepop = $diamonds['image5'];
			}else{
				$view_shapeimagepop	= SITE_URL .'images/no_image.jpeg';
			}
			$view1_shapeimage = str_replace("xlarge","standard",$view1_shapeimage);
			$view_shapeimage = str_replace("xlarge","standard",$view_shapeimage);
			$view_shapeimagepop = str_replace("xlarge","standard",$view_shapeimagepop);
			
			//$view1_shapeimage = SITE_URL .'images/no_image.jpeg';
			$make_html	= '<div class="per-product" onmouseover="showoverlayin('.$diamonds['sku'].')" onmouseout="showoverlayout('.$diamonds['sku'].')">
				<div class="thumbnail-out had-matchheight" data-pid="'.$diamonds['sku'].'" style="height: 394px;">
					<div class="thumbnail" id="thumbnail_'.$diamonds['sku'].'">
						<div class="ir218-snippet-property google-event-tracker review-star clk_through" data-toggle="review-star" data-category="Listing Page" data-action="Click" data-label="Click Review Stars">
							<span class="ir218-snippet-stars">
								<a href="'.SITE_URL.'collection/overnight_mounting_details/'.$diamonds['id'].'" style="background-position:left -130px;" class="ir218-stars ir218-stars-small" aria-label="Review"></a>
							</span>
						</div>
						<span class="heart niwl" data-toggle="wishlist" data-product="'.$diamonds['sku'].'" data-remove-related="true">
							<span class="iconfont iconfont-heart"></span><span class="txt">want</span>
						</span>
						<span></span>
						<div class="item-dis">
							<div class="gl-jCarouselLite1">
								<div class="custom-container widget nonCircular">
									<div class="mid">
										<a href="'.SITE_URL.'collection/overnight_mounting_details/'.$diamonds['id'].'" class="clk_through top_lg pdp_url" data-image="'.$view1_shapeimage.'" data-side-image="'.$view1_shapeimage.'" data-category="Listing Page" data-action="Click" data-label="Engagement Ring|Click to PDP">
											<span class="modal-product-superposition load-sync load-overlay load-base" onmouseover="bigImg(\''.$view_shapeimagepop.'\',\''.$diamonds['id'].'\')" onmouseout="normalImg(\''.$view1_shapeimage.'\',\''.$diamonds['id'].'\')">
												<img alt="'.$diamonds['sku'].'" data-original="'.$view1_shapeimage.'" src="'.$view1_shapeimage.'" width="250" height="250" class="img-responsive center-block lazyload loaded" style="width:250px;height:250px; display: block; opacity: 1;" data-load="load-base">
												<img alt="'.$diamonds['sku'].'" id="img_'.$diamonds['sku'].'" class="img-responsive upper lazyload loaded" style="width:250px;height:250px;" data-original="'.$view1_shapeimage.'" src="'.$view1_shapeimage.'" data-load="load-overlay">
											</span>
										</a>
									</div>
								</div>
							</div>
							<div class="caption">
								<a href="'.SITE_URL.'collection/overnight_mounting_details/'.$diamonds['id'].'" class="clk_through">
									<small class="firstline"></small>
									<div class="limit">
										<span class="h3 title1">'.$diamonds['name'].'</span>
										<small class="old_splite">'.$diamonds['metalType'].' <span class="metal">('.$diamonds['metalColor'].')</span> </small>
										<div style="line-height: 16px;"><b>SKU:</b> <a href="'.SITE_URL.'collection/overnight_mounting_details/'.$diamonds['id'].'" style="color: #0a2b49;">'.$diamonds['sku'].'</a></div>
									</div>
								</a>
								<div class="in-stock">
                                    <b>In Stock:</b> '.$in_stock_status.'
                                </div>
							</div>
						</div>
					</div>
				</div>
			</div>';
			$make_array  = array(
				'0'	=> $make_html
			); 
			$data[] = $make_array;
        }
        $json_data = array(
			"draw"            => intval($params['draw']),   
			"recordsTotal"    => intval($get_toal_data),  
			"recordsFiltered" => intval($get_toal_data),
			"data"            => $data // total data array
		);
	    echo json_encode($json_data);  // send data as json format
    }
    
    
    function rc_inventory_realtime($page_name='') {
        $in_stock_status = "Yes";
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
    	
    // 	print_r($_POST);
    	
    // 	exit();
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start'];
		}else{
			$limit  = 20;
			$offset = 0;
		}
        $where_diamonds	=  array('CostPrice >' => 0);
        //------------------------------Price-----------------------------------
		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){
			$amount_min	= array('ABS(CostPrice) >' => $_POST['amount_min']);
            $where_diamonds	= array_merge($where_diamonds, $amount_min);
        }
        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){
			if($_POST['amount_max'] == 9999){
				$amount_max	=  array('ABS(CostPrice) <' => 999990);
			}else{
				$amount_max	=  array('ABS(CostPrice) <' => $_POST['amount_max']);
			}
            $where_diamonds	= array_merge($where_diamonds, $amount_max);
        }
		if(isset($_POST['categoryArr']) && !empty($_POST['categoryArr']) ){
            $wherein1 = $_POST['categoryArr'];
        }else{
			$wherein1 = array();
		}
		if(isset($_POST['stoneShapeArr']) && !empty($_POST['stoneShapeArr']) ){
            $wherein2 = $_POST['stoneShapeArr'];
        }else{
			$wherein2 = array();
		}
		if(isset($_POST['stoneMetalArr']) && !empty($_POST['stoneMetalArr']) ){
            $wherein3 = $_POST['stoneMetalArr'];
        }else{
			$wherein3 = array();
		}
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('stock_real_number LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'CostPrice';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'CostPrice';
			$sortby = 'ASC';
		}else{
			$sort = 'rand()';
			$sortby = '';
		}
		$get_toal_data = $this->Diamondmodel->countfinejewelar1($where_diamonds, $wherein1, $wherein2, $wherein3, 'rc_inventory');
		
        $get_diamond_list = $this->Diamondmodel->getfinejewelarData1('rc_inventory', $where_diamonds, $wherein1, $wherein2, $wherein3, $limit, $offset, $sort, $sortby);
		//echo $this->db->last_query();
		$img = '';
        foreach($get_diamond_list as $diamonds){
			if($diamonds['image1'] != ""){
				$view1_shapeimage = $diamonds['image1'];
			}elseif($diamonds['image2'] != ""){
				$view1_shapeimage = $diamonds['image2'];
			}elseif($diamonds['image3'] != ""){
				$view1_shapeimage = $diamonds['image3'];
			}else{
				$view1_shapeimage	= SITE_URL .'images/no_image.jpeg';
			}
			if($diamonds['image2'] != ""){
				$view_shapeimage = $diamonds['image2'];
			}elseif($diamonds['image3'] != ""){
				$view_shapeimage = $diamonds['image3'];
			}elseif($diamonds['image4'] != ""){
				$view_shapeimage = $diamonds['image4'];
			}else{
				$view_shapeimage	= SITE_URL .'images/no_image.jpeg';
			}
			if($diamonds['image3'] != ""){
				$view_shapeimagepop = $diamonds['image3'];
			}elseif($diamonds['image4'] != ""){
				$view_shapeimagepop = $diamonds['image4'];
			}elseif($diamonds['image5'] != ""){
				$view_shapeimagepop = $diamonds['image5'];
			}else{
				$view_shapeimagepop	= SITE_URL .'images/no_image.jpeg';
			}
			$view1_shapeimage = str_replace("xlarge","standard",$view1_shapeimage);
			$view_shapeimage = str_replace("xlarge","standard",$view_shapeimage);
			$view_shapeimagepop = str_replace("xlarge","standard",$view_shapeimagepop);
			$make_html	= '<div class="per-product" onmouseover="showoverlayin('.$diamonds['StockNo'].')" onmouseout="showoverlayout('.$diamonds['StockNo'].')">
				<div class="thumbnail-out had-matchheight" data-pid="'.$diamonds['StockNo'].'" style="height: 394px;">
					<div class="thumbnail" id="thumbnail_'.$diamonds['StockNo'].'">
						<div class="ir218-snippet-property google-event-tracker review-star clk_through" data-toggle="review-star" data-category="Listing Page" data-action="Click" data-label="Click Review Stars">
							<span class="ir218-snippet-stars">
								<a href="'.SITE_URL.'collection/collection_detail_inventory/'.$diamonds['StockNo'].'" style="background-position:left -130px;" class="ir218-stars ir218-stars-small" aria-label="Review"></a>
							</span>
						</div>
						<span class="heart niwl" data-toggle="wishlist" data-product="'.$diamonds['StockNo'].'" data-remove-related="true">
							<span class="iconfont iconfont-heart"></span><span class="txt">want</span>
						</span>
						<span></span>
						<div class="item-dis">
							<div class="gl-jCarouselLite1">
								<div class="custom-container widget nonCircular">
									<div class="mid">
										<a href="'.SITE_URL.'collection/collection_detail_inventory/'.$diamonds['StockNo'].'" class="clk_through top_lg pdp_url" data-image="'.$view1_shapeimage.'" data-side-image="'.$view1_shapeimage.'" data-category="Listing Page" data-action="Click" data-label="Engagement Ring|Click to PDP">
											<span class="modal-product-superposition load-sync load-overlay load-base" onmouseover="bigImg(\''.$view_shapeimagepop.'\',\''.$diamonds['id'].'\')" onmouseout="normalImg(\''.$view1_shapeimage.'\',\''.$diamonds['id'].'\')">
												<img alt="'.$diamonds['ItemTitle'].'" data-original="'.$view1_shapeimage.'" src="'.$view1_shapeimage.'" width="250" height="250" class="img-responsive center-block lazyload loaded" style="width:250px;height:250px; display: block; opacity: 1;" data-load="load-base">
												<img alt="'.$diamonds['ItemTitle'].'" id="img_'.$diamonds['StockNo'].'" class="img-responsive upper lazyload loaded" style="width:250px;height:250px;" data-original="'.$view1_shapeimage.'" src="'.$view1_shapeimage.'" data-load="load-overlay">
											</span>
										</a>
									</div>
								</div>
							</div>
							<div class="caption">
								<a href="'.SITE_URL.'collection/collection_detail_inventory/'.$diamonds['StockNo'].'" class="clk_through">
									<small class="firstline"></small>
									<div class="limit">
										<span class="h3 title1">'.$diamonds['ItemTitle'].'</span>
										<small class="old_splite">Fine Jewelry <span class="metal">('.$diamonds['carat_weight'].')</span> </small>
										<div style="line-height: 16px;"><b>SKU:</b> <a href="'.SITE_URL.'collection/collection_detail_inventory/'.$diamonds['StockNo'].'" style="color: #0a2b49;">'.$diamonds['productSKU'].'</a></div>
									</div>
								</a>
								<span class="money">$'._nf($diamonds['CostPrice'], 0).'</span>
								<div class="in-stock">
                                    <b>In Stock:</b> '.$in_stock_status.'
                                </div>
							</div>
						</div>
					</div>
				</div>
			</div>';
			$make_array  = array(
				'0'	=> $make_html
			); 
			$data[] = $make_array;
        }
        $json_data = array(
			"draw"            => intval($params['draw']),   
			"recordsTotal"    => intval($get_toal_data),  
			"recordsFiltered" => intval($get_toal_data),
			"data"            => $data // total data array
		);
	    echo json_encode($json_data);  // send data as json format
    }
	function fine_jewelry_stuller_realtime($page_name='') {
	    $in_stock_status = "Yes";
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start'];
		}else{
			$limit  = 20;
			$offset = 0;
		}
        $where_diamonds	=  array('price_website >' => 0);
        //------------------------------Price-----------------------------------
		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){
			$amount_min	= array('ABS(price_website) >' => $_POST['amount_min']);
            $where_diamonds	= array_merge($where_diamonds, $amount_min);
        }
        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){
			if($_POST['amount_max'] == 9999){
				$amount_max	=  array('ABS(price_website) <' => 999990);
			}else{
				$amount_max	=  array('ABS(price_website) <' => $_POST['amount_max']);
			}
            $where_diamonds	= array_merge($where_diamonds, $amount_max);
        }
		if(isset($_POST['categoryArr']) && !empty($_POST['categoryArr']) ){
            $wherein1 = $_POST['categoryArr'];
        }else{
			$wherein1 = array();
		}
		if(isset($_POST['stoneShapeArr']) && !empty($_POST['stoneShapeArr']) ){
            $wherein2 = $_POST['stoneShapeArr'];
        }else{
			$wherein2 = array();
		}
		if(isset($_POST['stoneMetalArr']) && !empty($_POST['stoneMetalArr']) ){
            $wherein3 = $_POST['stoneMetalArr'];
        }else{
			$wherein3 = array();
		}
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('stock_real_number LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'price_website';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'price_website';
			$sortby = 'ASC';
		}else{
			$sort = 'rand()';
			$sortby = '';
		}
		$get_toal_data = $this->Diamondmodel->countfinejewelar($where_diamonds, $wherein1, $wherein2, $wherein3, 'dev_jewelries_new');
        $get_diamond_list = $this->Diamondmodel->getfinejewelarData('dev_jewelries_new', $where_diamonds, $wherein1, $wherein2, $wherein3, $limit, $offset, $sort, $sortby);
		$img = '';
        foreach($get_diamond_list as $diamonds){
			if($diamonds['image1'] != ""){
				$view1_shapeimage = $diamonds['image1'];
			}elseif($diamonds['image2'] != ""){
				$view1_shapeimage = $diamonds['image2'];
			}elseif($diamonds['image3'] != ""){
				$view1_shapeimage = $diamonds['image3'];
			}else{
				$view1_shapeimage	= SITE_URL .'images/no_image.jpeg';
			}
			if($diamonds['image2'] != ""){
				$view_shapeimage = $diamonds['image2'];
			}elseif($diamonds['image3'] != ""){
				$view_shapeimage = $diamonds['image3'];
			}elseif($diamonds['image4'] != ""){
				$view_shapeimage = $diamonds['image4'];
			}else{
				$view_shapeimage	= SITE_URL .'images/no_image.jpeg';
			}
			if($diamonds['image3'] != ""){
				$view_shapeimagepop = $diamonds['image3'];
			}elseif($diamonds['image4'] != ""){
				$view_shapeimagepop = $diamonds['image4'];
			}elseif($diamonds['image5'] != ""){
				$view_shapeimagepop = $diamonds['image5'];
			}else{
				$view_shapeimagepop	= SITE_URL .'images/no_image.jpeg';
			}
			$view1_shapeimage = str_replace("xlarge","standard",$view1_shapeimage);
			$view_shapeimage = str_replace("xlarge","standard",$view_shapeimage);
			$view_shapeimagepop = str_replace("xlarge","standard",$view_shapeimagepop);
			$make_html	= '<div class="per-product" onmouseover="showoverlayin('.$diamonds['stock_number'].')" onmouseout="showoverlayout('.$diamonds['stock_number'].')">
				<div class="thumbnail-out had-matchheight" data-pid="'.$diamonds['stock_number'].'" style="height: 394px;">
					<div class="thumbnail" id="thumbnail_'.$diamonds['stock_number'].'">
						<div class="ir218-snippet-property google-event-tracker review-star clk_through" data-toggle="review-star" data-category="Listing Page" data-action="Click" data-label="Click Review Stars">
							<span class="ir218-snippet-stars">
								<a href="'.SITE_URL.'collection/collection-detail/'.$diamonds['stock_number'].'" style="background-position:left -130px;" class="ir218-stars ir218-stars-small" aria-label="Review"></a>
							</span>
						</div>
						<span class="heart niwl" data-toggle="wishlist" data-product="'.$diamonds['stock_number'].'" data-remove-related="true">
							<span class="iconfont iconfont-heart"></span><span class="txt">want</span>
						</span>
						<span></span>
						<div class="item-dis">
							<div class="gl-jCarouselLite1">
								<div class="custom-container widget nonCircular">
									<div class="mid">
										<a href="'.SITE_URL.'collection/collection-detail/'.$diamonds['stock_number'].'" class="clk_through top_lg pdp_url" data-image="'.$view1_shapeimage.'" data-side-image="'.$view1_shapeimage.'" data-category="Listing Page" data-action="Click" data-label="Engagement Ring|Click to PDP">
											<span class="modal-product-superposition load-sync load-overlay load-base" onmouseover="bigImg(\''.$view_shapeimagepop.'\',\''.$diamonds['id'].'\')" onmouseout="normalImg(\''.$view1_shapeimage.'\',\''.$diamonds['id'].'\')">
												<img alt="'.$diamonds['item_title'].'" data-original="'.$view1_shapeimage.'" src="'.$view1_shapeimage.'" width="250" height="250" class="img-responsive center-block lazyload loaded" style="width:250px;height:250px; display: block; opacity: 1;" data-load="load-base">
												<img alt="'.$diamonds['item_title'].'" id="img_'.$diamonds['stock_number'].'" class="img-responsive upper lazyload loaded" style="width:250px;height:250px;" data-original="'.$view1_shapeimage.'" src="'.$view1_shapeimage.'" data-load="load-overlay">
											</span>
										</a>
									</div>
								</div>
							</div>
							<div class="caption">
								<a href="'.SITE_URL.'collection/collection-detail/'.$diamonds['stock_number'].'" class="clk_through">
									<small class="firstline"></small>
									<div class="limit">
										<span class="h3 title1">'.$diamonds['item_title'].'</span>
										<small class="old_splite">Fine Jewelry <span class="metal">('.$diamonds['carat_weight'].')</span> </small>
										<div style="line-height: 16px;"><b>SKU:</b> <a href="'.SITE_URL.'collection/collection-detail/'.$diamonds['stock_number'].'" style="color: #0a2b49;">'.$diamonds['item_sku'].'</a></div>
									</div>
								</a>
								<div class="product-block__pricing">
                                    <div class="old-pricing">$' . _nf($diamonds['price_website'] * 1.25) . '</div>
                                    <div class="money">$' . _nf($diamonds['price_website'], 0) . ' <small>(25% off)</small></div>
                                </div>
                                <div class="in-stock">
                                    <b>In Stock:</b> '.$in_stock_status.'
                                </div>
							</div>
						</div>
					</div>
				</div>
			</div>';
			$make_array  = array(
				'0'	=> $make_html
			); 
			$data[] = $make_array;
        }
        $json_data = array(
			"draw"            => intval($params['draw']),   
			"recordsTotal"    => intval($get_toal_data),  
			"recordsFiltered" => intval($get_toal_data),
			"data"            => $data // total data array
		);
	    echo json_encode($json_data);  // send data as json format
    }
	function fine_jewelry_carol_realtime($page_name='') {
	    $in_stock_status = "Yes";
    	$params = $columns = $totalRecords = $data = array();
    	$params = $_REQUEST;
        if(isset($params['start']) AND isset($params['length'])){
			$limit 	= $params['length'];
			$offset = $params['start'];
		}else{
			$limit  = 20;
			$offset = 0;
		}
        $where_diamonds	=  array('price_website >' => 0);
        //------------------------------Price-----------------------------------
		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){
			$amount_min	= array('ABS(price_website) >' => $_POST['amount_min']);
            $where_diamonds	= array_merge($where_diamonds, $amount_min);
        }
        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){
			if($_POST['amount_max'] == 9999){
				$amount_max	=  array('ABS(price_website) <' => 999990);
			}else{
				$amount_max	=  array('ABS(price_website) <' => $_POST['amount_max']);
			}
            $where_diamonds	= array_merge($where_diamonds, $amount_max);
        }
		if(isset($_POST['categoryArr']) && !empty($_POST['categoryArr']) ){
            $wherein1 = $_POST['categoryArr'];
        }else{
			$wherein1 = array();
		}
		if(isset($_POST['caratWeightArr']) && !empty($_POST['caratWeightArr']) ){
            $wherein2 = $_POST['caratWeightArr'];
        }else{
			$wherein2 = array();
		}
		if(isset($_POST['stoneShapeArr']) && !empty($_POST['stoneShapeArr']) ){
            $wherein3 = $_POST['stoneShapeArr'];
        }else{
			$wherein3 = array();
		}
		if(isset($_POST['stoneSizeArr']) && !empty($_POST['stoneSizeArr']) ){
            $wherein4 = $_POST['stoneSizeArr'];
        }else{
			$wherein4 = array();
		}
		if(isset($_POST['subCategoryArr']) && !empty($_POST['subCategoryArr']) ){
            $wherein5 = $_POST['subCategoryArr'];
        }else{
			$wherein5 = array();
		}
		if(isset($params['search']) && $params['search']['value'] != ""){
			$search	= array('stock_real_number LIKE' => $params['search']['value']);
            $where_diamonds	= array_merge($where_diamonds, $search);
        }
		$sort = '';$sortby = '';
		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){
			$sort = 'price_website';
			$sortby = $_POST['sort_by'];
        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){
			$sort = 'price_website';
			$sortby = 'ASC';
		}else{
			$sort = 'rand()';
			$sortby = '';
		}
		$get_toal_data = $this->Diamondmodel->countCarolfinejewelar($where_diamonds, $wherein1, $wherein2, $wherein3, $wherein4, $wherein5, 'dev_jewelries_new');

        $get_diamond_list = $this->Diamondmodel->getCarolfinejewelarData('dev_jewelries_new', $where_diamonds, $wherein1, $wherein2, $wherein3, $wherein4, $wherein5, $limit, $offset, $sort, $sortby);

		$img = '';

        foreach($get_diamond_list as $diamonds){

			if($diamonds['image1'] != "" && file_exists($diamonds['image1'])){

				$view1_shapeimage = "". SITE_URL ."resize.php/".$diamonds['image1']."?width=220&height=220&image=/". $diamonds['image1'] ."";

			}elseif($diamonds['image2'] != "" && file_exists($diamonds['image2'])){

				$view1_shapeimage = "". SITE_URL ."resize.php/".$diamonds['image2']."?width=220&height=220&image=/". $diamonds['image2'] ."";

			}elseif($diamonds['image3'] != "" && file_exists($diamonds['image3'])){

				$view1_shapeimage = "". SITE_URL ."resize.php/".$diamonds['image3']."?width=220&height=220&image=/". $diamonds['image3'] ."";

			}else{

				$view1_shapeimage	= "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";

			}



			if($diamonds['image2'] != "" && file_exists($diamonds['image2'])){

				$view_shapeimage = "". SITE_URL ."resize.php/".$diamonds['image2']."?width=220&height=220&image=/". $diamonds['image2'] ."";

			}elseif($diamonds['image3'] != "" && file_exists($diamonds['image3'])){

				$view_shapeimage = "". SITE_URL ."resize.php/".$diamonds['image3']."?width=220&height=220&image=/". $diamonds['image3'] ."";

			}elseif($diamonds['image4'] != "" && file_exists($diamonds['image4'])){

				$view_shapeimage = "". SITE_URL ."resize.php/".$diamonds['image4']."?width=220&height=220&image=/". $diamonds['image4'] ."";

			}else{

				$view_shapeimage	= "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";

			}



			if($diamonds['image3'] != "" && file_exists($diamonds['image3'])){

				$view_shapeimagepop = "". SITE_URL ."resize.php/".$diamonds['image3']."?width=220&height=220&image=/". $diamonds['image3'] ."";

			}elseif($diamonds['image4'] != "" && file_exists($diamonds['image4'])){

				$view_shapeimagepop = "". SITE_URL ."resize.php/".$diamonds['image4']."?width=220&height=220&image=/". $diamonds['image4'] ."";

			}elseif($diamonds['image5'] != "" && file_exists($diamonds['image5'])){

				$view_shapeimagepop = "". SITE_URL ."resize.php/".$diamonds['image5']."?width=220&height=220&image=/". $diamonds['image5'] ."";

			}else{

				$view_shapeimagepop	= "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";

			}



			$make_html	= '<div class="per-product" onmouseover="showoverlayin('.$diamonds['stock_number'].')" onmouseout="showoverlayout('.$diamonds['stock_number'].')">

				<div class="thumbnail-out had-matchheight" data-pid="'.$diamonds['stock_number'].'" style="height: 394px;">

					<div class="thumbnail" id="thumbnail_'.$diamonds['stock_number'].'">

						<div class="ir218-snippet-property google-event-tracker review-star clk_through" data-toggle="review-star" data-category="Listing Page" data-action="Click" data-label="Click Review Stars">

							<span class="ir218-snippet-stars">

								<a href="'.SITE_URL.'collection/collection-detail/'.$diamonds['stock_number'].'" style="background-position:left -130px;" class="ir218-stars ir218-stars-small" aria-label="Review"></a>

							</span>

						</div>

						<span class="heart niwl" data-toggle="wishlist" data-product="'.$diamonds['stock_number'].'" data-remove-related="true">

							<span class="iconfont iconfont-heart"></span><span class="txt">want</span>

						</span>

						<span></span>

						<div class="item-dis">

							<div class="gl-jCarouselLite2">

								<div class="custom-container widget nonCircular">

									<div class="mid">

										<a href="'.SITE_URL.'collection/collection-detail/'.$diamonds['stock_number'].'" class="clk_through top_lg pdp_url" data-image="'.$view1_shapeimage.'" data-side-image="'.$view1_shapeimage.'" data-category="Listing Page" data-action="Click" data-label="Fine Jewelry">

											<span class="modal-product-superposition load-sync load-overlay load-base" onmouseover="bigImg(\''.$view_shapeimagepop.'\',\''.$diamonds['id'].'\')" onmouseout="normalImg(\''.$view1_shapeimage.'\',\''.$diamonds['id'].'\')">

												<img alt="Fine Jewelry" data-original="'.$view1_shapeimage.'" src="'.$view1_shapeimage.'" width="250" height="250" class="img-responsive center-block lazyload loaded" style="width:250px;height:250px; display: block; opacity: 1;" data-load="load-base">

												<img alt="Fine Jewelry" class="img-responsive upper lazyload loaded" style="width:250px;height:250px;" data-original="'.$view1_shapeimage.'" src="'.$view1_shapeimage.'" data-load="load-overlay">

											</span>

										</a>

									</div>

								</div>

							</div>

							<div class="caption">

								<a href="'.SITE_URL.'collection/collection-detail/'.$diamonds['stock_number'].'" class="clk_through">

									<small class="firstline"></small>

									<div class="limit">

										<span class="h3 title1">'.$diamonds['item_title'].'</span>

										<small class="old_splite">Fine Jewelry <span class="metal">('.$diamonds['carat_weight'].')</span> </small>

									</div>

								</a>

								<span class="money">$'. number_format($diamonds['price_website'], 2).'</span>
								<div class="in-stock">
                                    <b>In Stock:</b> '.$in_stock_status.'
                                </div>

							</div>

						</div>

					</div>

				</div>

			</div>';



			$make_array  = array(

				'0'	=> $make_html

			); 

			$data[] = $make_array;

        }



        $json_data = array(

			"draw"            => intval($params['draw']),   

			"recordsTotal"    => intval($get_toal_data),  

			"recordsFiltered" => intval($get_toal_data),

			"data"            => $data // total data array

		);

	    echo json_encode($json_data);  // send data as json format

    }



	function fine_jewelry_oneil_realtime($page_name='') {
	    $in_stock_status = "Yes";

    	$params = $columns = $totalRecords = $data = array();

    	$params = $_REQUEST;

        if(isset($params['start']) AND isset($params['length'])){

			$limit 	= $params['length'];

			$offset = $params['start'];

		}else{

			$limit  = 20;

			$offset = 0;

		}

        $where_diamonds	=  array('price_website >' => 0);

        //------------------------------Price-----------------------------------

		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){

			$amount_min	= array('ABS(price_website) >' => $_POST['amount_min']);

            $where_diamonds	= array_merge($where_diamonds, $amount_min);

        }

        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){

			if($_POST['amount_max'] == 9999){

				$amount_max	=  array('ABS(price_website) <' => 999990);

			}else{

				$amount_max	=  array('ABS(price_website) <' => $_POST['amount_max']);

			}

            $where_diamonds	= array_merge($where_diamonds, $amount_max);

        }



		if(isset($_POST['categoryArr']) && !empty($_POST['categoryArr']) ){

            $wherein1 = $_POST['categoryArr'];

        }else{

			$wherein1 = array();

		}

		if(isset($_POST['caratWeightArr']) && !empty($_POST['caratWeightArr']) ){

            $wherein2 = $_POST['caratWeightArr'];

        }else{

			$wherein2 = array();

		}

		if(isset($_POST['stoneShapeArr']) && !empty($_POST['stoneShapeArr']) ){

            $wherein3 = $_POST['stoneShapeArr'];

        }else{

			$wherein3 = array();

		}

		if(isset($_POST['stoneSizeArr']) && !empty($_POST['stoneSizeArr']) ){

            $wherein4 = $_POST['stoneSizeArr'];

        }else{

			$wherein4 = array();

		}

		if(isset($_POST['subCategoryArr']) && !empty($_POST['subCategoryArr']) ){

            $wherein5 = $_POST['subCategoryArr'];

        }else{

			$wherein5 = array();

		}



		if(isset($params['search']) && $params['search']['value'] != ""){

			$search	= array('stock_real_number LIKE' => $params['search']['value']);

            $where_diamonds	= array_merge($where_diamonds, $search);

        }



		$sort = '';$sortby = '';

		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){

			$sort = 'price_website';

			$sortby = $_POST['sort_by'];

        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){

			$sort = 'price_website';

			$sortby = 'ASC';

		}else{

			$sort = 'rand()';

			$sortby = '';

		}



		$get_toal_data = $this->Diamondmodel->countOneiljewelar($where_diamonds, $wherein1, $wherein2, $wherein3, $wherein4, $wherein5, 'dev_jewelries_new');

        $get_diamond_list = $this->Diamondmodel->getOneiljewelarData('dev_jewelries_new', $where_diamonds, $wherein1, $wherein2, $wherein3, $wherein4, $wherein5, $limit, $offset, $sort, $sortby);

		$img = '';

        foreach($get_diamond_list as $diamonds){

			if(file_exists(str_replace("THUMBNAIL/","",$diamonds['image1']))){

				$view1_shapeimage = "". SITE_URL ."resize.php/".str_replace("THUMBNAIL/","",$diamonds['image1'])."?width=220&height=220&image=/". str_replace("THUMBNAIL/","",$diamonds['image1']) ."";

			}elseif(file_exists(str_replace("THUMBNAIL/","",$diamonds['image2']))){

				$view1_shapeimage = "". SITE_URL ."resize.php/".str_replace("THUMBNAIL/","",$diamonds['image2'])."?width=220&height=220&image=/". str_replace("THUMBNAIL/","",$diamonds['image2']) ."";

			}elseif(file_exists(str_replace("THUMBNAIL/","",$diamonds['image3']))){

				$view1_shapeimage = "". SITE_URL ."resize.php/".str_replace("THUMBNAIL/","",$diamonds['image3'])."?width=220&height=220&image=/". str_replace("THUMBNAIL/","",$diamonds['image3']) ."";

			}else{

				$view1_shapeimage	= '';

			}



			if(file_exists(str_replace("THUMBNAIL/","",$diamonds['image2']))){

				$view_shapeimage = "". SITE_URL ."resize.php/".str_replace("THUMBNAIL/","",$diamonds['image2'])."?width=220&height=220&image=/". str_replace("THUMBNAIL/","",$diamonds['image2']) ."";

			}elseif(file_exists(str_replace("THUMBNAIL/","",$diamonds['image3']))){

				$view_shapeimage = "". SITE_URL ."resize.php/".str_replace("THUMBNAIL/","",$diamonds['image3'])."?width=220&height=220&image=/". str_replace("THUMBNAIL/","",$diamonds['image3']) ."";

			}elseif(file_exists(str_replace("THUMBNAIL/","",$diamonds['image4']))){

				$view_shapeimage = "". SITE_URL ."resize.php/".str_replace("THUMBNAIL/","",$diamonds['image4'])."?width=220&height=220&image=/". str_replace("THUMBNAIL/","",$diamonds['image4']) ."";

			}else{

				$view_shapeimage	= '';

			}



			if(file_exists(str_replace("THUMBNAIL/","",$diamonds['image3']))){

				$view_shapeimagepop = "". SITE_URL ."resize.php/".str_replace("THUMBNAIL/","",$diamonds['image3'])."?width=220&height=220&image=/". str_replace("THUMBNAIL/","",$diamonds['image3']) ."";

			}elseif(file_exists(str_replace("THUMBNAIL/","",$diamonds['image4']))){

				$view_shapeimagepop = "". SITE_URL ."resize.php/".str_replace("THUMBNAIL/","",$diamonds['image4'])."?width=220&height=220&image=/". str_replace("THUMBNAIL/","",$diamonds['image4']) ."";

			}elseif(file_exists(str_replace("THUMBNAIL/","",$diamonds['image5']))){

				$view_shapeimagepop = "". SITE_URL ."resize.php/".str_replace("THUMBNAIL/","",$diamonds['image5'])."?width=220&height=220&image=/". str_replace("THUMBNAIL/","",$diamonds['image5']) ."";

			}else{

				$view_shapeimagepop	= '';

			}



			$make_html	= '<div class="per-product" onmouseover="showoverlayin('.$diamonds['stock_number'].')" onmouseout="showoverlayout('.$diamonds['stock_number'].')">

				<div class="thumbnail-out had-matchheight" data-pid="'.$diamonds['stock_number'].'" style="height: 394px;">

					<div class="thumbnail" id="thumbnail_'.$diamonds['stock_number'].'">

						<div class="ir218-snippet-property google-event-tracker review-star clk_through" data-toggle="review-star" data-category="Listing Page" data-action="Click" data-label="Click Review Stars">

							<span class="ir218-snippet-stars">

								<a href="'.SITE_URL.'collection/collection-detail/'.$diamonds['stock_number'].'" style="background-position:left -130px;" class="ir218-stars ir218-stars-small" aria-label="Review"></a>

							</span>

						</div>

						<span class="heart niwl" data-toggle="wishlist" data-product="'.$diamonds['stock_number'].'" data-remove-related="true">

							<span class="iconfont iconfont-heart"></span><span class="txt">want</span>

						</span>

						<span></span>

						<div class="item-dis">

							<div class="gl-jCarouselLite3">

								<div class="custom-container widget nonCircular">

									<div class="mid">

										<a href="'.SITE_URL.'collection/collection-detail/'.$diamonds['stock_number'].'" class="clk_through top_lg pdp_url" data-image="'.$view1_shapeimage.'" data-side-image="'.$view1_shapeimage.'" data-category="Listing Page" data-action="Click" data-label="Fine Jewelry">

											<span class="modal-product-superposition load-sync load-overlay load-base" onmouseover="bigImg(\''.$view_shapeimagepop.'\',\''.$diamonds['id'].'\')" onmouseout="normalImg(\''.$view1_shapeimage.'\',\''.$diamonds['id'].'\')">

												<img alt="Fine Jewelry" data-original="'.$view1_shapeimage.'" src="'.$view1_shapeimage.'" width="250" height="250" class="img-responsive center-block lazyload loaded" style="width:250px;height:250px; display: block; opacity: 1;" data-load="load-base">

												<img alt="Fine Jewelry" class="img-responsive upper lazyload loaded" style="width:250px;height:250px;" data-original="'.$view1_shapeimage.'" src="'.$view1_shapeimage.'" data-load="load-overlay">

											</span>

										</a>

									</div>

								</div>

							</div>

							<div class="caption">

								<a href="'.SITE_URL.'collection/collection-detail/'.$diamonds['stock_number'].'" class="clk_through">

									<small class="firstline"></small>

									<div class="limit">

										<span class="h3 title1">'.$diamonds['item_title'].'</span>

										<small class="old_splite">Fine Jewelry <span class="metal">('.$diamonds['carat_weight'].')</span> </small>

									</div>

								</a>

								<span class="money">$'._nf($diamonds['price_website'], 2).'</span>
								<div class="in-stock">
                                    <b>In Stock:</b> '.$in_stock_status.'
                                </div>

							</div>

						</div>

					</div>

				</div>

			</div>';



			$make_array  = array(

				'0'	=> $make_html

			); 

			$data[] = $make_array;

        }



        $json_data = array(

			"draw"            => intval($params['draw']),   

			"recordsTotal"    => intval($get_toal_data),  

			"recordsFiltered" => intval($get_toal_data),

			"data"            => $data // total data array

		);

	    echo json_encode($json_data);  // send data as json format

    }



	function fine_jewelry_cannon_realtime($page_name='') {
	    $in_stock_status = "Yes";

    	$params = $columns = $totalRecords = $data = array();

    	$params = $_REQUEST;

        if(isset($params['start']) AND isset($params['length'])){

			$limit 	= $params['length'];

			$offset = $params['start'];

		}else{

			$limit  = 20;

			$offset = 0;

		}

        $where_diamonds	=  array('price_website >' => 0);

        //------------------------------Price-----------------------------------

		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){

			$amount_min	= array('ABS(price_website) >' => $_POST['amount_min']);

            $where_diamonds	= array_merge($where_diamonds, $amount_min);

        }

        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){

			if($_POST['amount_max'] == 9999){

				$amount_max	=  array('ABS(price_website) <' => 999990);

			}else{

				$amount_max	=  array('ABS(price_website) <' => $_POST['amount_max']);

			}

            $where_diamonds	= array_merge($where_diamonds, $amount_max);

        }



		if(isset($_POST['categoryArr']) && !empty($_POST['categoryArr']) ){

            $wherein1 = $_POST['categoryArr'];

        }else{

			$wherein1 = array();

		}

		if(isset($_POST['caratWeightArr']) && !empty($_POST['caratWeightArr']) ){

            $wherein2 = $_POST['caratWeightArr'];

        }else{

			$wherein2 = array();

		}

		if(isset($_POST['stoneShapeArr']) && !empty($_POST['stoneShapeArr']) ){

            $wherein3 = $_POST['stoneShapeArr'];

        }else{

			$wherein3 = array();

		}

		if(isset($_POST['stoneSizeArr']) && !empty($_POST['stoneSizeArr']) ){

            $wherein4 = $_POST['stoneSizeArr'];

        }else{

			$wherein4 = array();

		}

		if(isset($_POST['subCategoryArr']) && !empty($_POST['subCategoryArr']) ){

            $wherein5 = $_POST['subCategoryArr'];

        }else{

			$wherein5 = array();

		}



		if(isset($params['search']) && $params['search']['value'] != ""){

			$search	= array('stock_real_number LIKE' => $params['search']['value']);

            $where_diamonds	= array_merge($where_diamonds, $search);

        }



		$sort = '';$sortby = '';

		if(isset($_POST['sort_by']) && !empty($_POST['sort_by'])){

			$sort = 'price_website';

			$sortby = $_POST['sort_by'];

        }elseif(isset($_POST['amount_min']) && $_POST['amount_min'] > 0){

			$sort = 'price_website';

			$sortby = 'ASC';

		}else{

			$sort = 'rand()';

			$sortby = '';

		}



		$get_toal_data = $this->Diamondmodel->countCannonfinejewelar($where_diamonds, $wherein1, $wherein2, $wherein3, $wherein4, $wherein5, 'dev_jewelries_new');

        $get_diamond_list = $this->Diamondmodel->getCannonfinejewelarData('dev_jewelries_new', $where_diamonds, $wherein1, $wherein2, $wherein3, $wherein4, $wherein5, $limit, $offset, $sort, $sortby);

		$img = '';

        foreach($get_diamond_list as $diamonds){

			if($diamonds['image1'] != ""){

				$view1_shapeimage = $diamonds['image1'];

			}elseif($diamonds['image2'] != ""){

				$view1_shapeimage = $diamonds['image2'];

			}elseif($diamonds['image3'] != ""){

				$view1_shapeimage = $diamonds['image3'];

			}else{

				$view1_shapeimage	= SITE_URL .'images/no_image.jpeg';

			}



			if($diamonds['image2'] != ""){

				$view_shapeimage = $diamonds['image2'];

			}elseif($diamonds['image3'] != ""){

				$view_shapeimage = $diamonds['image3'];

			}elseif($diamonds['image4'] != ""){

				$view_shapeimage = $diamonds['image4'];

			}else{

				$view_shapeimage	= SITE_URL .'images/no_image.jpeg';

			}

			

			if($diamonds['image3'] != ""){

				$view_shapeimagepop = $diamonds['image3'];

			}elseif($diamonds['image4'] != ""){

				$view_shapeimagepop = $diamonds['image4'];

			}elseif($diamonds['image5'] != ""){

				$view_shapeimagepop = $diamonds['image5'];

			}else{

				$view_shapeimagepop	= SITE_URL .'images/no_image.jpeg';

			}

			$make_html	= '<div class="per-product" onmouseover="showoverlayin('.$diamonds['stock_number'].')" onmouseout="showoverlayout('.$diamonds['stock_number'].')">

				<div class="thumbnail-out had-matchheight" data-pid="'.$diamonds['stock_number'].'" style="height: 394px;">

					<div class="thumbnail" id="thumbnail_'.$diamonds['stock_number'].'">

						<div class="ir218-snippet-property google-event-tracker review-star clk_through" data-toggle="review-star" data-category="Listing Page" data-action="Click" data-label="Click Review Stars">

							<span class="ir218-snippet-stars">

								<a href="'.SITE_URL.'collection/collection-detail/'.$diamonds['stock_number'].'" style="background-position:left -130px;" class="ir218-stars ir218-stars-small" aria-label="Review"></a>

							</span>

						</div>

						<span class="heart niwl" data-toggle="wishlist" data-product="'.$diamonds['stock_number'].'" data-remove-related="true">

							<span class="iconfont iconfont-heart"></span><span class="txt">want</span>

						</span>

						<span></span>

						<div class="item-dis">

							<div class="gl-jCarouselLite4">

								<div class="custom-container widget nonCircular">

									<div class="mid">

										<a href="'.SITE_URL.'collection/collection-detail/'.$diamonds['stock_number'].'" class="clk_through top_lg pdp_url" data-image="'.$view1_shapeimage.'" data-side-image="'.$view1_shapeimage.'" data-category="Listing Page" data-action="Click" data-label="Fine Jewelry">

											<span class="modal-product-superposition load-sync load-overlay load-base" onmouseover="bigImg(\''.$view_shapeimagepop.'\',\''.$diamonds['id'].'\')" onmouseout="normalImg(\''.$view1_shapeimage.'\',\''.$diamonds['id'].'\')">

												<img alt="Fine Jewelry" data-original="'.$view1_shapeimage.'" src="'.$view1_shapeimage.'" width="250" height="250" class="img-responsive center-block lazyload loaded" style="width:250px;height:250px; display: block; opacity: 1;" data-load="load-base">

												<img alt="Fine Jewelry" class="img-responsive upper lazyload loaded" style="width:250px;height:250px;" data-original="'.$view1_shapeimage.'" src="'.$view1_shapeimage.'" data-load="load-overlay">

											</span>

										</a>

									</div>

								</div>

							</div>

							<div class="caption">

								<a href="'.SITE_URL.'collection/collection-detail/'.$diamonds['stock_number'].'" class="clk_through">

									<small class="firstline"></small>

									<div class="limit">

										<span class="h3 title1">'.$diamonds['item_title'].'</span>

										<small class="old_splite">Fine Jewelry <span class="metal">('.$diamonds['carat_weight'].')</span> </small>

									</div>

								</a>

								<span class="money">$'._nf($diamonds['price_website'], 2).'</span>
								<div class="in-stock">
                                    <b>In Stock:</b> '.$in_stock_status.'
                                </div>

							</div>

						</div>

					</div>

				</div>

			</div>';



			$make_array  = array(

				'0'	=> $make_html

			); 

			$data[] = $make_array;

        }



        $json_data = array(

			"draw"            => intval($params['draw']),   

			"recordsTotal"    => intval($get_toal_data),  

			"recordsFiltered" => intval($get_toal_data),

			"data"            => $data // total data array

		);

	    echo json_encode($json_data);  // send data as json format

	}



	function refine_search() {

		$data['title'] = "Shop Diamond Engagement Rings and More Styles | ". SITES_NAME ."";

		$data['page'] = 'search';

		$searchField = $this->input->get('search_field');

		$search_field = trim(urldecode($searchField));

		$data['searchField'] = $search_field;

		$data['getAllShaped'] = $this->getAllShaped();

		$data['getAllStyle'] = $this->getAllStyle($search_field);

		$output = $this->load->view('diamond/refine_search', $data, true);

        $this->updated_output($output, $data, true);

		$this->output->cache(5);

    }



	function getrefinesearchresult(){

		$params = $columns = $totalRecords = $data = array();

    	$params = $_REQUEST;

        if(isset($params['start']) AND isset($params['length'])){

			$limit 	= $params['length'];

			$offset = $params['start']; 

		}else{

			$limit  = 21;

			$offset = 0;

		}

		if(isset($_POST['sort_by']) && $_POST['sort_by'] == 'nowPriceValue_usd_double_Ascending'){

            $sortbyindex = 'price ASC';

			$sortbyus = 'ur.priceRetail ASC';

			$sortbyjew = 'price_website ASC';

			$sortbyring = 'price ASC';

        }elseif(isset($_POST['sort_by']) && $_POST['sort_by'] == 'nowPriceValue_usd_double_Descending'){

            $sortbyindex = 'price DESC';

			$sortbyus = 'ur.priceRetail DESC';

			$sortbyjew = 'price_website DESC';

			$sortbyring = 'price DESC';

        }else{

			$sortbyindex = 'RAND()';

			$sortbyus = 'RAND()';

			$sortbyjew = 'RAND()';

			$sortbyring = 'RAND()';

		}



		$search_field = $_POST['searchField'];

		$greaterThan_price = isset($_POST['amount_min']) ? $_POST['amount_min'] : '';

		$lessThan_price = isset($_POST['amount_max']) ? $_POST['amount_max'] : '';

		if(isset($_POST['shapeArr']) && !empty($_POST['shapeArr'])){

            $stone_shape = $_POST['shapeArr'];

        }else{

			$stone_shape = array();

		}

		if(isset($_POST['caratArr']) && !empty($_POST['caratArr'])){

            $carat = $_POST['caratArr'];

        }else{

			$carat = array();

		}

		if(isset($_POST['typeArr']) && !empty($_POST['typeArr'])){

            $style = $_POST['typeArr'];

        }else{

			$style = array();

		}



        

		if(!empty($search_field)){

			$totalCount1 = 0; $totalCount2 = 0; $totalCount3 = 0;

			

			if(!empty($style) && !in_array("Enagagement_rings", $style) && !in_array("Bracelets", $style) && !in_array("Earrings", $style) && !in_array("Necklaces", $style) && !in_array("Wedding Bands", $style) && !in_array("Color Fashion", $style) && !in_array("Diamond Fashion", $style) && !in_array("Bridal Completes", $style) && !in_array("New Arrivals", $style) && in_array("Diamonds", $style)){

				

				$resultrowb = $this->Catemodel->getSearchResultForDev_Index($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style,$limit,$offset,$sortbyindex);

				$totalCountb = count($resultrowb);

				// print_r($resultrowb);

				// die;

				if(!empty($resultrowb)){

					foreach($resultrowb as $rowb){
					    
					    $rowb['shape'] = ucfirst(strtolower($rowb['shape']));
						if($rowb['is_lab_diamond'] == 1){

							$view_shapeimage	= $rowb['image'];

						}elseif($rowb['image'] != ''){

							$view_shapeimage	= $rowb['image'];

						}else{

							if($rowb['shape'] == 'B' || $rowb['shape'] == 'Round'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/actual-dime.jpg';

							}else if($rowb['shape'] == 'PR' || $rowb['shape'] == 'Princess'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/princess.jpg';

							}else if($rowb['shape'] == 'C' || $rowb['shape'] == 'Cushion'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/cushion_cut_diamond.jpg';

							}else if($rowb['shape'] == 'R' || $rowb['shape'] == 'Radiant'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/radiant.jpg';

							}else if($rowb['shape'] == 'E' || $rowb['shape'] == 'Emerald'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/emerald.jpg';

							}else if($rowb['shape'] == 'P' || $rowb['shape'] == 'Pear'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/pear.jpg';

							}else if($rowb['shape'] == 'P' || $rowb['shape'] == 'Oval'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/oval.jpg';

							}else if($rowb['shape'] == 'AS' || $rowb['shape'] == 'Asscher'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/asscher.jpg';

							}else if($rowb['shape'] == 'M' || $rowb['shape'] == 'Marquise'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/marquise.jpg';

							}else if($rowb['shape'] == 'H' || $rowb['shape'] == 'Heart'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/heart.jpg';

							}else{

								$view_shapeimage    = ''.SITE_URL.'img/diamond_shapes/dm_noimage.jpg';

							}

						}

						$proname = $rowb['carat'].'-Carat '.$rowb['shape'].' Diamond';

						$detaillinkb = SITE_URL . 'diamonds/diamond-detail/' . $rowb['id'] . '?diamond=' . $rowb['source_table'];
						
						$serial_number = !empty($rowb['SerialNumber']) ? $rowb['SerialNumber'] : $rowb['stock_id'];

						$make_html = '<div class="product-block OnlyB">

							<span class="product-block__badge" style="display:none;"><img src="'.SITE_URL .'images/CyberWeekSale.png" alt="Black Friday Sale" /></span>

							<a href="'.$detaillinkb.'" class="product-block__img"><img src="'.$view_shapeimage.'" alt="'.$proname.'" /></a>

							<div class="product-block__pricing">

								<div class="old-pricing">$'. _nf($rowb['total_price']* 1.25) .'</div>

								<div class="sale-pricing">$'. _nf($rowb['total_price']) .' <small>(25% off)</small></div>

								<p><b>Stock Number:</b> '.$serial_number.'</p>

							</div>

							<h3 class="product-block__heading"><a href="'.$detaillinkb.'">'.$proname.'</a></h3>

							<div class="product-block__stock product-in-stock">Online Only</div>

							<div class="product-block__ratings">

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

							</div>

						</div>';

						$make_array  = array('0' => $make_html);

						$data[] = $make_array;

					}

				}



				$resultrow1 = $this->Catemodel->countSearchResultForDev_Index($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style);

				$totalCount1 = count($resultrow1);

				$totalCount = $totalCount1;

			}elseif(!empty($style) && !in_array("Diamonds", $style) && !in_array("Bracelets", $style) && !in_array("Earrings", $style) && !in_array("Necklaces", $style) && !in_array("Wedding Bands", $style) && !in_array("Color Fashion", $style) && !in_array("Diamond Fashion", $style) && !in_array("Bridal Completes", $style) && !in_array("New Arrivals", $style) && in_array("Enagagement_rings", $style)){

				$resultrowd = $this->Catemodel->getSearchResultForEngagementRings($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style,$limit,$offset,$sortbyring);

				$totalCountd = count($resultrowd);

				if(!empty($resultrowd)){

					foreach($resultrowd as $rowd){

						if(!empty($rowd['image'])){

							$images = explode(";",$rowd['image']);

							if(isset($images[0]) && $images[0] != ''){

								$ringimage = $images[0];

							}elseif(isset($images[1]) && $images[1] != ''){

								$ringimage = $images[1];

							}elseif(isset($images[2]) && $images[2] != ''){

								$ringimage = $images[2];

							}elseif(isset($images[3]) && $images[3] != ''){

								$ringimage = $images[3];

							}

						}else{

							$ringimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";

						}

						$offer_price = $rowd['price'];

						$ringName = !empty($rowd['description'])?$rowd['description']:$rowd['name'];

						$detaillinkd = SITE_URL . 'selection/engagement-rings-detail/'.$rowd['id'];

						$make_html = '<div class="product-block OnlyD">

							<span class="product-block__badge" style="display:none;"><img src="'.SITE_URL .'images/CyberWeekSale.png" alt="Black Friday Sale" /></span>

							<a href="'.$detaillinkd.'" class="product-block__img"><img src="'.$ringimage.'" alt="'.$ringName.'" /></a>

							<div class="product-block__pricing">

								<div class="old-pricing">$'. _nf($offer_price* 1.25) .'</div>

								<div class="sale-pricing">$'. _nf($offer_price) .' <small>(25% off)</small></div>

								<div>Setting price</div>

								<p><b>Stock Number:</b> '.$rowd['item_number'].'</p>

							</div>

							<h3 class="product-block__heading"><a href="'.$detaillinkd.'">'.$ringName.'</a></h3>

							<div class="product-block__stock product-in-stock">Online Only</div>

							<div class="product-block__ratings">

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

							</div>

						</div>';

						$make_array  = array('0' => $make_html);

						$data[] = $make_array;

					}

				}



				$resultrow1 = $this->Catemodel->countSearchResultForEngagementRings($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style);

				$totalCount1 = count($resultrow1);

				$totalCount = $totalCount1;

			}elseif(!empty($style) && !in_array("Enagagement_rings", $style) && !in_array("Diamonds", $style) && !in_array("Wedding Bands", $style) && (in_array("Bracelets", $style) || in_array("Earrings", $style) || in_array("Necklaces", $style) || in_array("Color Fashion", $style) || in_array("Diamond Fashion", $style) || in_array("Bridal Completes", $style) || in_array("New Arrivals", $style))){

				$resultrowc = $this->Catemodel->getSearchResultForJewelries($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style,$limit,$offset,$sortbyjew);

				$totalCountc = count($resultrowc);

				if(!empty($resultrowc)){

					foreach($resultrowc as $rowc){

						if($rowc['product_main_img'] != ""){

							$imgPath = $rowc['product_main_img'];
						}else{

							$imgPath = SITE_URL ."img/no_image_found.jpg";

						}

						$proname = $rowc['product_name'];
						$detaillinkc = SITE_URL . 'diamonds/dev_page_detail/'.$rowc['id'].'?table='.$source_table;

						$make_html = '<div class="product-block OnlyC">

							<span class="product-block__badge" style="display:none;"><img src="'.SITE_URL .'images/CyberWeekSale.png" alt="Black Friday Sale" /></span>

							<a href="'.$detaillinkc.'" class="product-block__img"><img src="'.$imgPath.'" alt="'.$proname.'" /></a>

							<div class="product-block__pricing">

								<div class="old-pricing">$'. _nf($rowc['[product_price]']*1.25) .'</div>

								<div class="sale-pricing">$'. _nf($rowc['product_price']) .' <small>(25% off)</small></div>

								<p><b>Stock Number:</b> '.$rowc['product_sku'].'</p>

							</div>

							<h3 class="product-block__heading"><a href="'.$detaillinkc.'">'.$proname.'</a></h3>

							<div class="product-block__stock product-in-stock">Online Only</div>

							<div class="product-block__ratings">

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

							</div>

						</div>';

						$make_array  = array('0' => $make_html);

						$data[] = $make_array;

					}

				}



				$resultrows1 = $this->Catemodel->countSearchResultForJewelries($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style);

				$totalCounts1 = count($resultrows1);

				$totalCount = $totalCounts1;

			}elseif(!empty($style) && !in_array("Diamonds", $style) && !in_array("Bracelets", $style) && !in_array("Earrings", $style) && !in_array("Necklaces", $style) && !in_array("Color Fashion", $style) && !in_array("Diamond Fashion", $style) && !in_array("Bridal Completes", $style) && !in_array("New Arrivals", $style) && !in_array("Enagagement_rings", $style) && in_array("Wedding Bands", $style)){

				$resultrowa = $this->Catemodel->getSearchResultForDev_US($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$limit,$offset,$sortbyus);

				if(!empty($resultrowa)){

					foreach($resultrowa as $rowa){

						$sql = "SELECT ImagePath FROM images WHERE ItemNumber LIKE '".$rowa['name']."' LIMIT 0,1";

						$rsring = $this->db->query($sql);

						$imgrsult = $rsring->row();

						$imgurl = '';

						if($imgrsult->ImagePath != ""){

							$imgurl = $imgrsult->ImagePath;

						}else{

							$imgurl = SITE_URL ."img/no_image_found.jpg";

						}

						$offer_price = $rowa['priceRetail'];

						$detaillinka = SITE_URL . 'selection/wedding-bands-detail/'.$rowa['ring_id'];

						$make_htmlf = '<div class="product-block OnlyA">

							<span class="product-block__badge" style="display:none;"><img src="'.SITE_URL .'images/CyberWeekSale.png" alt="Black Friday Sale" /></span>

							<a href="'.$detaillinka.'" class="product-block__img"><img src="'.$imgurl.'" alt="'.$rowa['name'].'" /></a>

							<div class="product-block__pricing">

								<div class="old-pricing">$'. _nf($offer_price*1.25) .'</div>

								<div class="sale-pricing">$'. _nf($offer_price) .' <small>(25% off)</small></div>

								<p><b>Stock Number:</b> '.$rowa['name'].'</p>

							</div>

							<h3 class="product-block__heading"><a href="'.$detaillinka.'">'. get_site_contact_info('dashboard_title').' #'.$rowa['name'].'</a></h3>

							<div class="product-block__stock product-in-stock">Online Only</div>

							<div class="product-block__ratings">

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

							</div>

						</div>';

						$make_array  = array('0' => $make_htmlf);

						$data[] = $make_array;

					}

				}

				$resultrow1 = $this->Catemodel->countSearchResultForDev_US($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape);

				$totalCount1 = count($resultrow1);

				$totalCount = $totalCount1;

			}else{
				if($search_field == 'ring' || $search_field == 'rings' || $search_field == 'engagement' || $search_field == 'engagement ring' || $search_field == 'engagement rings'){

					$searchfields = '';

					$resultrowd = $this->Catemodel->getSearchResultForEngagementRings($searchfields,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style,$limit,$offset,$sortbyring);

					$totalCountd = count($resultrowd);

					if(!empty($resultrowd)){

						foreach($resultrowd as $rowd){

							if(!empty($rowd['image'])){

								$images = explode(";",$rowd['image']);

								if($images[0] != ""){

									$ringimage = $images[0];

								}elseif($images[1] != ""){

									$ringimage = $images[1];

								}elseif($images[2] != ""){

									$ringimage = $images[2];

								}elseif($images[3] != ""){

									$ringimage = $images[3];

								}elseif($images[4] != ""){

									$ringimage = $images[4];

								}else{

									$ringimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";

								}

							}else{

								$ringimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";

							}

							if($rowd['dev_us_id'] > 0){

								$sqlClr = "SELECT metal_weight,supplied_stones FROM dev_us WHERE name LIKE '".$rowd['name']."' AND id = '".$rowd['dev_us_id']."' ";

								$queryClr = $this->db->query($sqlClr);

								$resultClr = $queryClr->row();

								$cur_stones1 = explode(',',$resultClr->supplied_stones);

								$req_tot = 0;

								if(!empty($cur_stones1)){

									foreach($cur_stones1 as $cur_stone1){

										$req_data = explode('-',$cur_stone1);

										$req_tot = $req_tot + (int)$req_data[0];

									}

									$req_tot = $req_tot +1;

								}

								$weightigrm = str_replace(" grams","",$resultClr->metal_weight);

								$metalprc = 70*$weightigrm;

								$stonprc = 14*$req_tot;

								$semiMountprce = $metalprc+$stonprc;

								$finalsemiMountprce = $semiMountprce*1.5;

								$offer_price = $finalsemiMountprce+225;

							}else{

								$offer_price = $rowd['price'];

							}

							$ringName = !empty($rowd['description'])?$rowd['description']:$rowd['name'];

							$detaillinkd = SITE_URL . 'selection/engagement-rings-detail/'.$rowd['id'];

							$make_html = '<div class="product-block OnlyD">

								<span class="product-block__badge" style="display:none;"><img src="'.SITE_URL .'images/CyberWeekSale.png" alt="Black Friday Sale" /></span>

								<a href="'.$detaillinkd.'" class="product-block__img"><img src="'.$ringimage.'" alt="'.$ringName.'" /></a>

								<div class="product-block__pricing">

									<div class="old-pricing">$'. _nf($offer_price*1.25) .'</div>

									<div class="sale-pricing">$'. _nf($offer_price) .' <small>(25% off)</small></div>

									<div>Setting price</div>

									<p><b>Stock Number:</b> '.$rowd['item_number'].'</p>

								</div>

								<h3 class="product-block__heading"><a href="'.$detaillinkd.'">'.$ringName.'</a></h3>

								<div class="product-block__stock product-in-stock">Online Only</div>

								<div class="product-block__ratings">

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

								</div>

							</div>';

							$make_array  = array('0' => $make_html);

							$data[] = $make_array;

						}

					}



					$resultrow1 = $this->Catemodel->countSearchResultForEngagementRings($searchfields,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style);

					$totalCount1 = count($resultrow1);

					$totalCount = $totalCount1;

				}elseif($search_field == 'wedding' || $search_field == 'bands' || $search_field == 'band' || $search_field == 'wedding bands' || $search_field == 'Wedding Bands'){

					$searchfields = '';

					$resultrowa = $this->Catemodel->getSearchResultForDev_US($searchfields,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$limit,$offset,$sortbyus);

					if(!empty($resultrowa)){

						foreach($resultrowa as $rowa){

							$sql = "SELECT ImagePath FROM images WHERE ItemNumber LIKE '".$rowa['name']."' LIMIT 0,1";

							$rsring = $this->db->query($sql);

							$imgrsult = $rsring->row();

							$imgurl = '';

							if($imgrsult->ImagePath != ""){

								$imgurl = $imgrsult->ImagePath;

							}else{

								$imgurl = SITE_URL ."img/no_image_found.jpg";

							}

							$offer_price = $rowa['priceRetail'];

							$detaillinka = SITE_URL . 'selection/wedding-bands-detail/'.$rowa['id'];

							$make_htmlf = '<div class="product-block OnlyA">

								<span class="product-block__badge" style="display:none;"><img src="'.SITE_URL .'images/CyberWeekSale.png" alt="Black Friday Sale" /></span>

								<a href="'.$detaillinka.'" class="product-block__img"><img src="'.$imgurl.'" alt="'.$rowa['name'].'" /></a>

								<div class="product-block__pricing">

									<div class="old-pricing">$'. _nf($offer_price*1.25) .'</div>

									<div class="sale-pricing">$'. _nf($offer_price) .' <small>(25% off)</small></div>

									<p><b>Stock Number:</b> '.$rowa['name'].'</p>

								</div>

								<h3 class="product-block__heading"><a href="'.$detaillinka.'">'. get_site_contact_info('dashboard_title').' #'.$rowa['name'].'</a></h3>

								<div class="product-block__stock product-in-stock">Online Only</div>

								<div class="product-block__ratings">

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

								</div>

							</div>';

							$make_array  = array('0' => $make_htmlf);

							$data[] = $make_array;

						}

					}

					$resultrow1 = $this->Catemodel->countSearchResultForDev_US($searchfields,$carat,$greaterThan_price,$lessThan_price,$stone_shape);

					$totalCount1 = count($resultrow1);

					$totalCount = $totalCount1;

				}elseif($search_field == 'diamond' || $search_field == 'diamonds'){

					$searchfields = '';

					$resultrowb = $this->Catemodel->getSearchResultForDev_Index($searchfields,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style,$limit,$offset,$sortbyindex);

					$totalCountb = count($resultrowb);

					if(!empty($resultrowb)){

						foreach($resultrowb as $rowb){

					        $rowb['shape'] = ucfirst(strtolower($rowb['shape']));
							if($rowb['is_lab_diamond'] == 1){

								$view_shapeimage	= $rowb['image'];

							}elseif($rowb['image'] != ''){

								$view_shapeimage	= $rowb['image'];

							}else{

								if($rowb['shape'] == 'B' || $rowb['shape'] == 'Round'){

									$view_shapeimage    = ''.SITE_URL.'images/shapes_images/actual-dime.jpg';

								}else if($rowb['shape'] == 'PR' || $rowb['shape'] == 'Princess'){

									$view_shapeimage    = ''.SITE_URL.'images/shapes_images/princess.jpg';

								}else if($rowb['shape'] == 'C' || $rowb['shape'] == 'Cushion'){

									$view_shapeimage    = ''.SITE_URL.'images/shapes_images/cushion_cut_diamond.jpg';

								}else if($rowb['shape'] == 'R' || $rowb['shape'] == 'Radiant'){

									$view_shapeimage    = ''.SITE_URL.'images/shapes_images/radiant.jpg';

								}else if($rowb['shape'] == 'E' || $rowb['shape'] == 'Emerald'){

									$view_shapeimage    = ''.SITE_URL.'images/shapes_images/emerald.jpg';

								}else if($rowb['shape'] == 'P' || $rowb['shape'] == 'Pear'){

									$view_shapeimage    = ''.SITE_URL.'images/shapes_images/pear.jpg';

								}else if($rowb['shape'] == 'P' || $rowb['shape'] == 'Oval'){

									$view_shapeimage    = ''.SITE_URL.'images/shapes_images/oval.jpg';

								}else if($rowb['shape'] == 'AS' || $rowb['shape'] == 'Asscher'){

									$view_shapeimage    = ''.SITE_URL.'images/shapes_images/asscher.jpg';

								}else if($rowb['shape'] == 'M' || $rowb['shape'] == 'Marquise'){

									$view_shapeimage    = ''.SITE_URL.'images/shapes_images/marquise.jpg';

								}else if($rowb['shape'] == 'H' || $rowb['shape'] == 'Heart'){

									$view_shapeimage    = ''.SITE_URL.'images/shapes_images/heart.jpg';

								}else{

									$view_shapeimage    = ''.SITE_URL.'img/diamond_shapes/dm_noimage.jpg';

								}

							}

							$proname = $rowb['carat'].'-Carat '.$rowb['shape'].' Diamond';
							$detaillinkb = SITE_URL . 'diamonds/diamond-detail/' . $rowb['id'] . '?diamond=' . $rowb['source_table'];
						    
						    $serial_number = !empty($rowb['SerialNumber']) ? $rowb['SerialNumber'] : $rowb['stock_id'];

							$make_html = '<div class="product-block OnlyB">

								<span class="product-block__badge" style="display:none;"><img src="'.SITE_URL .'images/CyberWeekSale.png" alt="Black Friday Sale" /></span>

								<a href="'.$detaillinkb.'" class="product-block__img"><img src="'.$view_shapeimage.'" alt="'.$proname.'" /></a>

								<div class="product-block__pricing">

									<div class="old-pricing">$'. _nf($rowb['total_price']* 1.25) .'</div>

									<div class="sale-pricing">$'. _nf($rowb['total_price']) .' <small>(25% off)</small></div>

									<p><b>Stock Number:</b> '.$serial_number.'</p>

								</div>

								<h3 class="product-block__heading"><a href="'.$detaillinkb.'">'.$proname.'</a></h3>

								<div class="product-block__stock product-in-stock">Online Only</div>

								<div class="product-block__ratings">

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

								</div>

							</div>';

							$make_array  = array('0' => $make_html);

							$data[] = $make_array;

						}

					}



					$resultrow1 = $this->Catemodel->countSearchResultForDev_Index($searchfields,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style);

					$totalCount1 = count($resultrow1);

					$totalCount = $totalCount1;

				}elseif($search_field == 'men ring' || $search_field == 'mens ring' || $search_field == 'men' || $search_field == 'mens'){
				    $resultrowd = $this->Catemodel->getSearchResultForMensRing($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style,$limit,$offset,$sortbyring);

					$totalCountd = count($resultrowd);

					if(!empty($resultrowd)){

						foreach($resultrowd as $rowd){

							if(!empty($rowd['img1'])){


								if($rowd['img1'] != ""){

									$ringimage = $rowd['img1'];

								}elseif($rowd['img2'] != ""){

									$ringimage = $rowd['img2'];

								}elseif($rowd['img3'] != ""){

									$ringimage = $rowd['img3'];

								}elseif($rowd['img4'] != ""){

									$ringimage = $rowd['img4'];

								}elseif($rowd['img5'] != ""){

									$ringimage = $rowd['img5'];

								}else{

									$ringimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";

								}

							}else{

								$ringimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";

							}

							$offer_price = $rowd['Price'];

							$ringName = $rowd['Titles'];

							$detaillinkd = SITE_URL . 'collection/collection-detail/'.$rowd['id'];
							
							$productDetail = $rowd['Product_Detail'];
                            $itemCode = null;
                            
                            if (preg_match('/Item Code:\s*([0-9]+)/i', $productDetail, $matches)) {
                                $itemCode = $matches[1];
                            }

							$make_html = '<div class="product-block D">

								<span class="product-block__badge" style="display:none;"><img src="'.SITE_URL .'images/CyberWeekSale.png" alt="Black Friday Sale" /></span>

								<a href="'.$detaillinkd.'" class="product-block__img"><img src="'.$ringimage.'" alt="'.$ringName.'" /></a>

								<div class="product-block__pricing">

									<div class="old-pricing">$'. _nf($offer_price*1.25) .'</div>

									<div class="sale-pricing">$'. _nf($offer_price) .' <small>(25% off)</small></div>

									<div>Setting price</div>

									<p><b>Stock Number:</b> '.$itemCode.'</p>

								</div>

								<h3 class="product-block__heading"><a href="'.$detaillinkd.'">'.$ringName.'</a></h3>

								<div class="product-block__stock product-in-stock">Online Only</div>

								<div class="product-block__ratings">

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

								</div>

							</div>';

							$make_array  = array('0' => $make_html);

							$data[] = $make_array;

						}

					}
				}elseif($search_field == 'women ring' || $search_field == 'womens ring' || $search_field == 'women' || $search_field == 'womens'){
				    $resultrowd = $this->Catemodel->getSearchResultForWomensRing($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style,$limit,$offset,$sortbyring);

					$totalCountd = count($resultrowd);

					if(!empty($resultrowd)){

						foreach($resultrowd as $rowd){

							if(!empty($rowd['img1'])){


								if($rowd['img1'] != ""){

									$ringimage = $rowd['img1'];

								}elseif($rowd['img2'] != ""){

									$ringimage = $rowd['img2'];

								}elseif($rowd['img3'] != ""){

									$ringimage = $rowd['img3'];

								}elseif($rowd['img4'] != ""){

									$ringimage = $rowd['img4'];

								}elseif($rowd['img5'] != ""){

									$ringimage = $rowd['img5'];

								}else{

									$ringimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";

								}

							}else{

								$ringimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";

							}

							$offer_price = $rowd['Price'];

							$ringName = $rowd['Titles'];

							$detaillinkd = SITE_URL . 'collection/collection-detail/'.$rowd['id'];
							
							$productDetail = $rowd['Product_Detail'];
                            $itemCode = null;
                            
                            if (preg_match('/Item Code:\s*([0-9]+)/i', $productDetail, $matches)) {
                                $itemCode = $matches[1];
                            }

							$make_html = '<div class="product-block D">

								<span class="product-block__badge" style="display:none;"><img src="'.SITE_URL .'images/CyberWeekSale.png" alt="Black Friday Sale" /></span>

								<a href="'.$detaillinkd.'" class="product-block__img"><img src="'.$ringimage.'" alt="'.$ringName.'" /></a>

								<div class="product-block__pricing">

									<div class="old-pricing">$'. _nf($offer_price*1.25) .'</div>

									<div class="sale-pricing">$'. _nf($offer_price) .' <small>(25% off)</small></div>

									<div>Setting price</div>

									<p><b>Stock Number:</b> '.$itemCode.'</p>

								</div>

								<h3 class="product-block__heading"><a href="'.$detaillinkd.'">'.$ringName.'</a></h3>

								<div class="product-block__stock product-in-stock">Online Only</div>

								<div class="product-block__ratings">

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

								</div>

							</div>';

							$make_array  = array('0' => $make_html);

							$data[] = $make_array;

						}

					}
				}else{

					$resultrowd = $this->Catemodel->getSearchResultForEngagementRings($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style,$limit,$offset,$sortbyring);

					$totalCountd = count($resultrowd);

					if(!empty($resultrowd)){

						foreach($resultrowd as $rowd){

							if(!empty($rowd['image'])){

								$images = explode(";",$rowd['image']);

								if($images[0] != ""){

									$ringimage = $images[0];

								}elseif($images[1] != ""){

									$ringimage = $images[1];

								}elseif($images[2] != ""){

									$ringimage = $images[2];

								}elseif($images[3] != ""){

									$ringimage = $images[3];

								}elseif($images[4] != ""){

									$ringimage = $images[4];

								}else{

									$ringimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";

								}

							}else{

								$ringimage = "". SITE_URL ."resize.php/images/no_image.jpeg?width=220&height=220&image=/images/no_image.jpeg";

							}

							$offer_price = $rowd['price'];

							$ringName = !empty($rowd['description'])?$rowd['description']:$rowd['name'];

							$detaillinkd = SITE_URL . 'selection/engagement-rings-detail/'.$rowd['id'];

							$make_html = '<div class="product-block D">

								<span class="product-block__badge" style="display:none;"><img src="'.SITE_URL .'images/CyberWeekSale.png" alt="Black Friday Sale" /></span>

								<a href="'.$detaillinkd.'" class="product-block__img"><img src="'.$ringimage.'" alt="'.$ringName.'" /></a>

								<div class="product-block__pricing">

									<div class="old-pricing">$'. _nf($offer_price*1.25) .'</div>

									<div class="sale-pricing">$'. _nf($offer_price) .' <small>(25% off)</small></div>

									<div>Setting price</div>

									<p><b>Stock Number:</b> '.$rowd['item_number'].'</p>

								</div>

								<h3 class="product-block__heading"><a href="'.$detaillinkd.'">'.$ringName.'</a></h3>

								<div class="product-block__stock product-in-stock">Online Only</div>

								<div class="product-block__ratings">

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

									<div class="product-rating-star is--filled">

										<div></div>

									</div>

								</div>

							</div>';

							$make_array  = array('0' => $make_html);

							$data[] = $make_array;

						}

					}

					if($totalCountd < 22){

						$resultrowb = $this->Catemodel->getSearchResultForDev_Index($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style,$limit,$offset,$sortbyindex);

						$totalCountb = count($resultrowb);

						if(!empty($resultrowb)){

							foreach($resultrowb as $rowb){

					            $rowb['shape'] = ucfirst(strtolower($rowb['shape']));
								if($rowb['is_lab_diamond'] == 1){

									$view_shapeimage	= $rowb['image'];

								}elseif($rowb['image'] != ''){

									$view_shapeimage	= $rowb['image'];

								}else{

									if($rowb['shape'] == 'B' || $rowb['shape'] == 'Round'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/actual-dime.jpg';

									}else if($rowb['shape'] == 'PR' || $rowb['shape'] == 'Princess'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/princess.jpg';

									}else if($rowb['shape'] == 'C' || $rowb['shape'] == 'Cushion'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/cushion_cut_diamond.jpg';

									}else if($rowb['shape'] == 'R' || $rowb['shape'] == 'Radiant'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/radiant.jpg';

									}else if($rowb['shape'] == 'E' || $rowb['shape'] == 'Emerald'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/emerald.jpg';

									}else if($rowb['shape'] == 'P' || $rowb['shape'] == 'Pear'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/pear.jpg';

									}else if($rowb['shape'] == 'P' || $rowb['shape'] == 'Oval'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/oval.jpg';

									}else if($rowb['shape'] == 'AS' || $rowb['shape'] == 'Asscher'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/asscher.jpg';

									}else if($rowb['shape'] == 'M' || $rowb['shape'] == 'Marquise'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/marquise.jpg';

									}else if($rowb['shape'] == 'H' || $rowb['shape'] == 'Heart'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/heart.jpg';

									}else{

										$view_shapeimage    = ''.SITE_URL.'img/diamond_shapes/dm_noimage.jpg';

									}

								}

								$proname = $rowb['carat'].'-Carat '.$rowb['shape'].' Diamond';

								$detaillinkb = SITE_URL . 'diamonds/diamond-detail/' . $rowb['id'] . '?diamond=' . $rowb['source_table'];
								
						        $serial_number = !empty($rowb['SerialNumber']) ? $rowb['SerialNumber'] : $rowb['stock_id'];

								$make_html = '<div class="product-block B">

									<span class="product-block__badge" style="display:none;"><img src="'.SITE_URL .'images/CyberWeekSale.png" alt="Black Friday Sale" /></span>

									<a href="'.$detaillinkb.'" class="product-block__img"><img src="'.$view_shapeimage.'" alt="'.$proname.'" /></a>

									<div class="product-block__pricing">

										<div class="old-pricing">$'. _nf($rowb['total_price']* 1.25) .'</div>

										<div class="sale-pricing">$'. _nf($rowb['total_price']) .' <small>(25% off)</small></div>

										<p><b>Stock Number:</b> '.$serial_number.'</p>

									</div>

									<h3 class="product-block__heading"><a href="'.$detaillinkb.'">'.$proname.'</a></h3>

									<div class="product-block__stock product-in-stock">Online Only</div>

									<div class="product-block__ratings">

										<div class="product-rating-star is--filled">

											<div></div>

										</div>

										<div class="product-rating-star is--filled">

											<div></div>

										</div>

										<div class="product-rating-star is--filled">

											<div></div>

										</div>

										<div class="product-rating-star is--filled">

											<div></div>

										</div>

										<div class="product-rating-star is--filled">

											<div></div>

										</div>

									</div>

								</div>';

								$make_array  = array('0' => $make_html);

								$data[] = $make_array;

							}

						}

					}

					if($totalCountb < 22){

						$resultrowc = $this->Catemodel->getSearchResultForJewelries($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style,$limit,$offset,$sortbyjew);

						$totalCountc = count($resultrowc);

						if(!empty($resultrowc)){

							foreach($resultrowc as $rowc){

								if($rowc['product_main_img'] != ""){

									$imgPath = $rowc['product_main_img'];

								}else{

									$imgPath = SITE_URL ."img/no_image_found.jpg";

								}

								$proname = '#'.$rowc['product_name'];

								$detaillinkc = SITE_URL . 'diamonds/dev_page_detail/'.$rowc['id'].'?table='.$source_table;

								$make_html = '<div class="product-block C">

									<span class="product-block__badge" style="display:none;"><img src="'.SITE_URL .'images/CyberWeekSale.png" alt="Black Friday Sale" /></span>

									<a href="'.$detaillinkc.'" class="product-block__img"><img src="'.$imgPath.'" alt="'.$proname.'" /></a>

									<div class="product-block__pricing">

										<div class="old-pricing">$'. _nf($rowc['product_price']*1.25) .'</div>

										<div class="sale-pricing">$'. _nf($rowc['product_price']) .' <small>(25% off)</small></div>

										<p><b>Stock Number:</b> '.$rowc['product_sku'].'</p>

									</div>

									<h3 class="product-block__heading"><a href="'.$detaillinkc.'">'.$proname.'</a></h3>

									<div class="product-block__stock product-in-stock">Online Only</div>

									<div class="product-block__ratings">

										<div class="product-rating-star is--filled">

											<div></div>

										</div>

										<div class="product-rating-star is--filled">

											<div></div>

										</div>

										<div class="product-rating-star is--filled">

											<div></div>

										</div>

										<div class="product-rating-star is--filled">

											<div></div>

										</div>

										<div class="product-rating-star is--filled">

											<div></div>

										</div>

									</div>

								</div>';

								$make_array  = array('0' => $make_html);

								$data[] = $make_array;

							}

						}

					}

					$resultrow1 = $this->Catemodel->countSearchResultForEngagementRings($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style);

					$totalCount1 = count($resultrow1);

					$resultrow2 = $this->Catemodel->countSearchResultForJewelries($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style);

					$totalCount2 = count($resultrow2);

					$resultrow3 = $this->Catemodel->countSearchResultForDev_Index($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style);

					$totalCount3 = count($resultrow3);

					$totalCount = (!empty($totalCount1)?$totalCount1:0)+(!empty($totalCount2)?$totalCount2:0)+(!empty($totalCount3)?$totalCount3:0);

					

					if(empty($totalCount)){

						$resultrowz = $this->Catemodel->getSearchResultForDevIndex($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style,$limit,$offset,$sortbyindex);

						if(!empty($resultrowz)){

							foreach($resultrowz as $rowb){

								if($rowb['is_lab_diamond'] == 1){

									$view_shapeimage	= $rowb['image_url'];

								}elseif($rowb['image_url'] != ''){

									$view_shapeimage	= $rowb['image_url'];

								}else{

									if($rowb['shape'] == 'B' || $rowb['shape'] == 'Round'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/actual-dime.jpg';

									}else if($rowb['shape'] == 'PR' || $rowb['shape'] == 'Princess'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/princess.jpg';

									}else if($rowb['shape'] == 'C' || $rowb['shape'] == 'Cushion'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/cushion_cut_diamond.jpg';

									}else if($rowb['shape'] == 'R' || $rowb['shape'] == 'Radiant'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/radiant.jpg';

									}else if($rowb['shape'] == 'E' || $rowb['shape'] == 'Emerald'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/emerald.jpg';

									}else if($rowb['shape'] == 'P' || $rowb['shape'] == 'Pear'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/pear.jpg';

									}else if($rowb['shape'] == 'P' || $rowb['shape'] == 'Oval'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/oval.jpg';

									}else if($rowb['shape'] == 'AS' || $rowb['shape'] == 'Asscher'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/asscher.jpg';

									}else if($rowb['shape'] == 'M' || $rowb['shape'] == 'Marquise'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/marquise.jpg';

									}else if($rowb['shape'] == 'H' || $rowb['shape'] == 'Heart'){

										$view_shapeimage    = ''.SITE_URL.'images/shapes_images/heart.jpg';

									}else{

										$view_shapeimage    = ''.SITE_URL.'img/diamond_shapes/dm_noimage.jpg';

									}

								}

								$proname = $rowb['carat'].'-Carat '.$rowb['shape'].' Diamond';

								$detaillinkb = SITE_URL . 'diamonds/diamond_detail/'.$rowb['lot'];

								$make_html = '<div class="product-block B">

									<span class="product-block__badge" style="display:none;"><img src="'.SITE_URL .'images/CyberWeekSale.png" alt="Black Friday Sale" /></span>

									<a href="'.$detaillinkb.'" class="product-block__img"><img src="'.$view_shapeimage.'" alt="'.$proname.'" /></a>

									<div class="product-block__pricing">

										<div class="old-pricing">$'. _nf($rowb['price']* 1.25) .'</div>

										<div class="sale-pricing">$'. _nf($rowb['price']) .' <small>(25% off)</small></div>

										<p><b>Stock Number:</b> '.$rowb['lot'].'</p>

									</div>

									<h3 class="product-block__heading"><a href="'.$detaillinkb.'">'.$proname.'</a></h3>

									<div class="product-block__stock product-in-stock">Online Only</div>

									<div class="product-block__ratings">

										<div class="product-rating-star is--filled">

											<div></div>

										</div>

										<div class="product-rating-star is--filled">

											<div></div>

										</div>

										<div class="product-rating-star is--filled">

											<div></div>

										</div>

										<div class="product-rating-star is--filled">

											<div></div>

										</div>

										<div class="product-rating-star is--filled">

											<div></div>

										</div>

									</div>

								</div>';

								$make_array  = array('0' => $make_html);

								$data[] = $make_array;

							}

						}

						

						$resultrowsz = $this->Catemodel->countSearchResultForDevIndex($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style);

						$totalCount = count($resultrowsz);

					}

				}

			}

		}

		else{

		    

		  //  if search field is empty
		  $resultrowb = $this->Catemodel->getSearchResultForDev_Index($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style,$limit,$offset,$sortbyindex);

				$totalCountb = count($resultrowb);

				// echo $totalCountb;

				// $resultrowc = $this->Catemodel->getSearchResultForEngagementRings($search_field,$carat,$greaterThan_price,$lessThan_price,$stone_shape,$style,$limit,$offset,$sortbyring);

				// echo count($resultrowb);

				// die;

				if(!empty($resultrowb)){

					foreach($resultrowb as $rowb){

					    $rowb['shape'] = ucfirst(strtolower($rowb['shape']));
						if($rowb['is_lab_diamond'] == 1){

							$view_shapeimage	= $rowb['image'];

						}elseif($rowb['image'] != ''){

							$view_shapeimage	= $rowb['image'];

						}else{

							if($rowb['shape'] == 'B' || $rowb['shape'] == 'Round'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/actual-dime.jpg';

							}else if($rowb['shape'] == 'PR' || $rowb['shape'] == 'Princess'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/princess.jpg';

							}else if($rowb['shape'] == 'C' || $rowb['shape'] == 'Cushion'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/cushion_cut_diamond.jpg';

							}else if($rowb['shape'] == 'R' || $rowb['shape'] == 'Radiant'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/radiant.jpg';

							}else if($rowb['shape'] == 'E' || $rowb['shape'] == 'Emerald'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/emerald.jpg';

							}else if($rowb['shape'] == 'P' || $rowb['shape'] == 'Pear'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/pear.jpg';

							}else if($rowb['shape'] == 'P' || $rowb['shape'] == 'Oval'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/oval.jpg';

							}else if($rowb['shape'] == 'AS' || $rowb['shape'] == 'Asscher'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/asscher.jpg';

							}else if($rowb['shape'] == 'M' || $rowb['shape'] == 'Marquise'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/marquise.jpg';

							}else if($rowb['shape'] == 'H' || $rowb['shape'] == 'Heart'){

								$view_shapeimage    = ''.SITE_URL.'images/shapes_images/heart.jpg';

							}else{

								$view_shapeimage    = ''.SITE_URL.'img/diamond_shapes/dm_noimage.jpg';

							}

						}

						$proname = $rowb['carat'].'-Carat '.$rowb['shape'].' Diamond';

						$detaillinkb = SITE_URL . 'diamonds/diamond-detail/' . $rowb['id'] . '?diamond=' . $rowb['source_table'];
								
						 $serial_number = !empty($rowb['SerialNumber']) ? $rowb['SerialNumber'] : $rowb['stock_id'];

						$make_html = '<div class="product-block OnlyB">

							<span class="product-block__badge" style="display:none;"><img src="'.SITE_URL .'images/CyberWeekSale.png" alt="Black Friday Sale" /></span>

							<a href="'.$detaillinkb.'" class="product-block__img"><img src="'.$view_shapeimage.'" alt="'.$proname.'" /></a>

							<div class="product-block__pricing">

								<div class="old-pricing">$'. _nf($rowb['total_price']* 1.25) .'</div>

								<div class="sale-pricing">$'. _nf($rowb['total_price']) .' <small>(25% off)</small></div>

								<p><b>Stock Number:</b> '.$serial_number.'</p>

							</div>

							<h3 class="product-block__heading"><a href="'.$detaillinkb.'">'.$proname.'</a></h3>

							<div class="product-block__stock product-in-stock">Online Only</div>

							<div class="product-block__ratings">

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

								<div class="product-rating-star is--filled">

									<div></div>

								</div>

							</div>

						</div>';

						$make_array  = array('0' => $make_html);

						$data[] = $make_array;

					}

				}



				$resultrow1 = $this->Catemodel->countSearchResultForDev_Index('','','','','','');

				$totalCount1 = count($resultrow1);

				$totalCount = $totalCount1;

		}



        $json_data = array(

			"sort"            => $_POST['sort_by'],

			"draw"            => intval($params['draw']),

			"recordsTotal"    => intval($totalCount),

			"recordsFiltered" => intval($totalCount),

			"data"            => $data

		);

	    echo json_encode($json_data);

	}



	function getAllShaped() {

		$resultshpa = $this->Catemodel->getshapeForDev_Index();

		$resultshpb = $this->Catemodel->getshapeForJewelries();

		$resultshpc = $this->Catemodel->getshapeForEngagementRings();

		$allshpe = array_merge($resultshpa,$resultshpb,$resultshpc);

		$shapeArr = array();

		foreach($allshpe as $shped){

			foreach($shped as $row){

				if(!in_array($row, $shapeArr)){

					$shapeArr[] = $row;

				}

			}

		}

		return $shapeArr;

	}



	function getAllStyle($search_field) {

		$resultshpb = $this->Catemodel->getstyleForEngagementRings($search_field);

		$resultshpc = $this->Catemodel->getstyleForJewelries($search_field);

		$allstl = array_merge($resultshpb,$resultshpc);

		$styleArr = array();

		foreach($allstl as $style){

			foreach($style as $rows){

				if(!in_array($rows, $styleArr)){

					$styleArr[] = $rows;

				}

			}

		}

		return $styleArr;

	}



	function engagement_ring_settings($page_name='') {

        $data['diamond_page_name'] = 'engagement-ring-settings';

        $data['title'] = "Engagement Rings";



        $output = $this->load->view('diamond/engagement-ring-settings', $data, true);

        $this->output($output, $data, true);

		$this->output->cache(120);

    }



	function engagement_ring_details($page_name='') {

        $data['diamond_page_name'] = 'engagement-ring-details';

        $data['title'] = "Engagement Ring Detail";



        $output = $this->load->view('diamond/engagement-ring-details', $data, true);

        $this->output($output, $data, true);

		$this->output->cache(120);

    }



	function diamond_detail($lot, $add_option='', $setting_id='') {
        if ($lot === '' || $lot === 'false') {
            redirect(base_url().'diamonds/diamonds-search');
            return;
        }
        //$lot		= urldecode($lot);

        //$setting_id	= urldecode($setting_id);

        $data['lot'] 	= $lot;

        $data['addoption']  = $add_option;

        $data['settingsid'] = $setting_id;

        $data['suplied_stone_link'] = '';

        

        if( !empty($setting_id) ) {

            $rowrings = $this->Catemodel->getRingsDetailViaId($setting_id);

            if( !empty($rowrings['supplied_stones']) ) {

                $data['suplied_stone_link'] = SITE_URL . 'jewelry/build_three_supplied_stone_ring/'.$lot.'/'.$add_option.'/'.$setting_id;

            }            

        }
        
        
        $rawTable = $this->input->get('diamond');
        $table = explode('?', $rawTable)[0];

        $category = '';
        $queryPart = explode('?', $rawTable)[1] ?? '';
        $categoryRaw = explode('=', $queryPart)[1] ?? '';
        
        switch (strtolower($categoryRaw)) {
            case 'signature':
                $category = 'Signature Collection';
                break;
            case 'luxury':
                $category = 'Luxury Line';
                break;
            case 'everyday':
                $category = 'Everyday Sparkle';
                break;
            case 'essential':
                $category = 'Essential Shine';
                break;
            default:
                $category = '';
                break;
        }
        
        $badgeLabel = '';
        if (!empty($table)) {
            $clean = preg_replace('/^dev_/', '', $table);
            $clean = str_replace('_', ' ', $clean);
            $badgeLabel = ucwords($clean);
        }
        $data['current_table'] = $badgeLabel;
        if (empty($table)){
            $table = "dev_natural_diamonds";
        }
        
        $data['actual_table'] = $table;
        $row_detail = $this->Diamondmodel->getDetailsById($lot, $table);
		if (empty($row_detail)) {
			redirect(base_url().'diamonds/diamonds-search');
			return;
		}
        
        $cutValue = trim($row_detail['cut']);
        $caratValue = floatval(trim($row_detail['carat']));
        $identifierColumn = ($table === 'dev_index') ? 'Stock_n' : 'id';
        $currentId = $row_detail[$identifierColumn];
        if ($table === 'dev_index') {
            // The detail template uses id for its cart form and related-card URLs.
            $row_detail['id'] = $currentId;
            if (empty($row_detail['image'])) {
                $row_detail['image'] = !empty($row_detail['image_url'])
                    ? $row_detail['image_url']
                    : SITE_URL.'images/shapes_images/'.strtolower($row_detail['shape']).'.jpg';
            }
        }
        $currentClarity = strtolower(trim($row_detail['clarity']));
        $currentColor = strtolower(trim($row_detail['color']));
        $currentShape = strtolower(trim($row_detail['shape']));
        
        // Urutan clarity dan color
        $clarity_hierarchy = ['fl', 'if', 'vvs1', 'vvs2', 'vs1', 'vs2', 'sl1', 'sl2', 'i1', 'i2', 'i3'];
        $color_hierarchy   = ['d', 'e', 'f', 'g', 'h', 'i', 'j', 'k'];
        
        // Cari clarity ±1
        $clarityOptions = [];
        $currentClarityIndex = array_search($currentClarity, $clarity_hierarchy);
        if ($currentClarityIndex !== false) {
            if (isset($clarity_hierarchy[$currentClarityIndex - 1])) {
                $clarityOptions[] = $clarity_hierarchy[$currentClarityIndex - 1];
            }
            if (isset($clarity_hierarchy[$currentClarityIndex + 1])) {
                $clarityOptions[] = $clarity_hierarchy[$currentClarityIndex + 1];
            }
        }
        
        // Cari color ±1
        $colorOptions = [];
        $currentColorIndex = array_search($currentColor, $color_hierarchy);
        if ($currentColorIndex !== false) {
            if (isset($color_hierarchy[$currentColorIndex - 1])) {
                $colorOptions[] = $color_hierarchy[$currentColorIndex - 1];
            }
            if (isset($color_hierarchy[$currentColorIndex + 1])) {
                $colorOptions[] = $color_hierarchy[$currentColorIndex + 1];
            }
        }
        
        // --- Pencarian utama ---
        $this->db->from($table);
        
        if ($cutValue === '' || is_null($cutValue)) {
            $this->db->where("(cut IS NULL OR TRIM(cut) = '')", null, false);
        } else {
            $this->db->where('cut', $cutValue);
        }
        
        $this->db->where("ABS(CAST(carat AS DECIMAL(10,2)) - {$caratValue}) <= 0.1", null, false);
        $this->db->where($identifierColumn.' !=', $currentId);
        $this->db->where('LOWER(shape)', $currentShape);
        
        if (!empty($clarityOptions)) {
            $this->db->where_in('LOWER(clarity)', $clarityOptions);
        }
        if (!empty($colorOptions)) {
            $this->db->where_in('LOWER(color)', $colorOptions);
        }
        
        $this->db->limit(2);
        $similar_query = $this->db->get();
        $similar_diamonds = $similar_query->result_array();
        
        // --- Fallback 1: clarity & color sama ---
        if (count($similar_diamonds) < 2) {
            $this->db->reset_query();
        
            $this->db->from($table);
        
            if ($cutValue === '' || is_null($cutValue)) {
                $this->db->where("(cut IS NULL OR TRIM(cut) = '')", null, false);
            } else {
                $this->db->where('cut', $cutValue);
            }
        
            $this->db->where("ABS(CAST(carat AS DECIMAL(10,2)) - {$caratValue}) <= 0.1", null, false);
            $this->db->where($identifierColumn.' !=', $currentId);
            $this->db->where('LOWER(clarity)', $currentClarity);
            $this->db->where('LOWER(color)', $currentColor);
            $this->db->where('LOWER(shape)', $currentShape);
        
            $this->db->limit(2);
            $fallback_query = $this->db->get();
            $similar_diamonds = $fallback_query->result_array();
        }
        
        // --- Fallback 2: jika hanya 1 hasil, isi "none" ---
        if (count($similar_diamonds) < 2) {
            $data['similar_diamond1'] = null;
            $data['similar_diamond2'] = null;
        } else {
            if ($table === 'dev_index') {
                foreach ($similar_diamonds as &$similar_diamond) {
                    $similar_diamond['id'] = $similar_diamond['Stock_n'];
                    if (empty($similar_diamond['image'])) {
                        $similar_diamond['image'] = !empty($similar_diamond['image_url'])
                            ? $similar_diamond['image_url']
                            : SITE_URL.'images/shapes_images/'.strtolower($similar_diamond['shape']).'.jpg';
                    }
                }
                unset($similar_diamond);
            }
            $data['similar_diamond1'] = $similar_diamonds[0];
            $data['similar_diamond2'] = $similar_diamonds[1];
        }

		if(empty($row_detail)){

			redirect(base_url().'diamonds/diamonds-search');

		}

        $data['row_detail'] = $row_detail;
        
        $data['quality_score'] = $category;
        
        $data['quality_score_raw'] = strtolower($categoryRaw);

        $data['row_sdiamond'] = $this->Diamondmodel->getNewSimilarDiamonds($row_detail);
        if ($table === 'dev_index') {
            foreach ($data['row_sdiamond'] as &$similar_diamond) {
                $similar_diamond['id'] = $similar_diamond['Stock_n'];
            }
            unset($similar_diamond);
        }

        $data['buynow_link'] = htmlspecialchars(SITE_URL.'jewelleries/addtoshoppingcart/');

        $addoption_arlist = array('addpendantsetings3stone','tothreestone');

        $data['shipping_row'] = $this->Commonmodel->getCompanyInfoRow('shipping-policy');             

        $data['finance_row']  = $this->Commonmodel->getCompanyInfoRow('finance-policy');             



        if( in_array($add_option,$addoption_arlist)) {

			$this->session->set_userdata('ctcart_value', $row_detail['carat']);

			$this->session->set_userdata('center_dmid', $row_detail['lot']);

			$this->session->set_userdata('shape', $row_detail['shape']);

        }

        $image_path = config_item('base_url').'images/shapes_images/';

        $coloredm_imgpath = config_item('base_url').'img/diamond_shapes/';

        $data['diamond_shape'] = view_shape_value($view_diamondimg, $row_detail['shape']);



        $image_dmshape = strtolower($data['diamond_shape']);

        $image_cltype = getDiamondColr($row_detail['fcolor_value']);



        if($row_detail['fcolor_value'] != '' && $setting_id === 'fancy_color') {

                $data['diamond_type'] = 'Colored Diamond';

                $shape_image = $coloredm_imgpath.$image_cltype.'_'.$image_dmshape.'.jpg'; //echo $shape_image;exit;

                $data['view_shapeimage'] = ( getimagesize($shape_image) ? $shape_image : $coloredm_imgpath.'dm_noimage.jpg' );



        } else {

                $data['diamond_type'] = 'White Diamond';

                $data['view_shapeimage'] = $image_path.$view_diamondimg;

        }

        //// save setting id

        if(isset($setting_id) && !empty($setting_id)) {

                $this->session->set_userdata('setings_id', $setting_id);

        }		

        $data ['extraheader'] = '<link type="text/css" href="' . config_item('base_url') . 'css/tabs_style.css" rel="stylesheet" />';

        $data ['extraheader'] .= '<link type="text/css" href="' . config_item('base_url') . 'css/nanoscroller.css" rel="stylesheet" />';

        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/organictabs.jquery.js" type="text/javascript"></script>';

        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/jquery.nanoscroller.js" type="text/javascript"></script>';

        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/angular.min.js" type="text/javascript"></script>';

        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/common_function.js" type="text/javascript"></script>';



        $arpendant_option = array('addpendantsetings3stone','tothreestone');



        if(in_array($add_option, $arpendant_option)) {

        $data ['pendanType'] = 'threestone';

        $data ['pendanStep'] = 2;

        $this->session->set_userdata('diamond_view', current_url());

        } else {

        $data ['pendanType'] = $this->session->userdata('pendant_option');

        $data ['pendanStep'] = 2;

        }		



        //$data ['listComparedDimaond'] = $this->viewCompareListBySesion('return', $add_option, $setting_id);

        $this->session->set_userdata('diamnd_id', $lot);

        $data['setting_ring_id']   = $this->session->userdata('ringID');

        $ring_cate_id   = $this->session->userdata('ring_cate_id');

		$ringrq_fields = $this->session->userdata('rqring_fields');

        if(isset($ringrq_fields['image_vurl']) && !empty($ringrq_fields['image_vurl'])) {

            $data['setting_image'] = $ringrq_fields['image_vurl'];

        } else {

            $data['setting_image'] = SITE_URL.'img/page_img/no_image.jpg';

        }

		if(isset($ringrq_fields['ring_price']) && !empty($ringrq_fields['ring_price']) ) {

            $data['setting_price'] = _nf($ringrq_fields['ring_price'], 2);

        } else {

            $data['setting_price'] = '0.00';

        }

        $hearts_collection = $this->session->userdata('hearts_collection');

        if(isset($hearts_collection) && !empty($hearts_collection) ) {

            $data['view_link'] = SITE_URL . 'heartdiamond/collection_ring_detail/'.$data['setting_ring_id'];

        } else {

            $data['view_link'] = SITE_URL . 'site/engagementRingDetail/'.$ring_cate_id.'/'.$data['setting_ring_id'];

        }

        if( $add_option == 'addtoring' ) {

            $this->session->set_userdata('build_ring', 'addtoring');

        }



		$query4 = $this->db->query("SELECT id,name,image,image_path,price,description,costar_id,overnight_id,dev_us_id,stuller_id FROM `dev_engagement_rings` WHERE price >= 1 ORDER BY RAND() LIMIT 3");

		$data['section3']  = $query4->result_array();

        $this->load->database();
        $this->db->limit(4);
        $diamonds = $this->db->get($table);
        
        $data['diamonds'] = $diamonds->result_array();
        if ($table === 'dev_index') {
            foreach ($data['diamonds'] as &$diamond) {
                $diamond['id'] = $diamond['Stock_n'];
            }
            unset($diamond);
        }
        
        // if ($row_detail['id'] == 3249 || $row_detail['id'] == 5 || $row_detail['id'] == 19 || $row_detail['id'] == 40 || $row_detail['id'] == 653 || $row_detail['id'] == 773 || $row_detail['id'] == 764 || $row_detail['id'] == 18 || $row_detail['id'] == 139 || strtolower($row_detail['shape']) == 'princess' ) {
        //     $output = $this->load->view('diamond/shape/round_detail', $data, true);
        // } 
        // else {
        //     $output = $this->load->view('diamond/viewdiamond_detail', $data, true);
        // }

        $output = $this->load->view('diamond/shape/round_detail', $data, true);

        $this->updated_output($output, $data);

		$this->output->cache(120);

    }

    

    

    function lab_diamond_detail($lot, $add_option='', $setting_id='') {

        //$lot		= urldecode($lot);

        //$setting_id	= urldecode($setting_id);

        $data['lot'] 	= $lot;

        $data['addoption']  = $add_option;

        $data['settingsid'] = $setting_id;

        $data['suplied_stone_link'] = '';

        

        if( !empty($setting_id) ) {

            $rowrings = $this->Catemodel->getRingsDetailViaId($setting_id);

            if( !empty($rowrings['supplied_stones']) ) {

                $data['suplied_stone_link'] = SITE_URL . 'jewelry/build_three_supplied_stone_ring/'.$lot.'/'.$add_option.'/'.$setting_id;

            }            

        }

       

        $row_detail = $this->Diamondmodel->getDetailsByLot1($lot);

		if(empty($row_detail)){

			redirect(base_url().'diamonds/lab-diamonds-search/');

		}

        $data['row_detail'] = $row_detail;

        //echo "<pre>";

        $data['row_sdiamond'] = $this->Diamondmodel->getNewSimilarlabDiamonds($row_detail);

        

        $data['buynow_link'] = htmlspecialchars(SITE_URL.'jewelleries/addtoshoppingcart/');

        $addoption_arlist = array('addpendantsetings3stone','tothreestone');

        $data['shipping_row'] = $this->Commonmodel->getCompanyInfoRow('shipping-policy');             

        $data['finance_row']  = $this->Commonmodel->getCompanyInfoRow('finance-policy');             

        

        if( in_array($add_option,$addoption_arlist)) {

			$this->session->set_userdata('ctcart_value', $row_detail['carat']);

			$this->session->set_userdata('center_dmid', $row_detail['id']);

			$this->session->set_userdata('shape', $row_detail['shape']);

        }

        $image_path = config_item('base_url').'images/shapes_images/';

        

        $coloredm_imgpath = config_item('base_url').'img/diamond_shapes/';

        

        $data['diamond_shape'] = view_shape_value($view_diamondimg, $row_detail['shape']);



        $image_dmshape = strtolower($data['diamond_shape']);

        $image_cltype = getDiamondColr($row_detail['fcolor_value']);



        // if($row_detail['fcolor_value'] != '' && $setting_id === 'fancy_color') {

        //         $data['diamond_type'] = 'Colored Diamond';

        //         $shape_image = $coloredm_imgpath.$image_cltype.'_'.$image_dmshape.'.jpg'; //echo $shape_image;exit;

        //         $data['view_shapeimage'] = ( getimagesize($shape_image) ? $shape_image : $coloredm_imgpath.'dm_noimage.jpg' );



        // } else {

                $data['diamond_type'] = 'White Diamond';

                $data['view_shapeimage'] = $image_path.$view_diamondimg;

        //}

        //// save setting id

        

        if(isset($setting_id) && !empty($setting_id)) {

                $this->session->set_userdata('setings_id', $setting_id);

        }		

        $data ['extraheader'] = '<link type="text/css" href="' . config_item('base_url') . 'css/tabs_style.css" rel="stylesheet" />';

        $data ['extraheader'] .= '<link type="text/css" href="' . config_item('base_url') . 'css/nanoscroller.css" rel="stylesheet" />';

        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/organictabs.jquery.js" type="text/javascript"></script>';

        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/jquery.nanoscroller.js" type="text/javascript"></script>';

        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/angular.min.js" type="text/javascript"></script>';

        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/common_function.js" type="text/javascript"></script>';



        $arpendant_option = array('addpendantsetings3stone','tothreestone');



        if(in_array($add_option, $arpendant_option)) {

        $data ['pendanType'] = 'threestone';

        $data ['pendanStep'] = 2;

        $this->session->set_userdata('diamond_view', current_url());

        } else {

        $data ['pendanType'] = $this->session->userdata('pendant_option');

        $data ['pendanStep'] = 2;

        }		



        //$data ['listComparedDimaond'] = $this->viewCompareListBySesion('return', $add_option, $setting_id);

        

        $this->session->set_userdata('diamnd_id', $lot);

        $data['setting_ring_id']   = $this->session->userdata('ringID');

        $ring_cate_id   = $this->session->userdata('ring_cate_id');

		$ringrq_fields = $this->session->userdata('rqring_fields');

		

		

        if(isset($ringrq_fields['image_vurl']) && !empty($ringrq_fields['image_vurl'])) {

            $data['setting_image'] = $ringrq_fields['image_vurl'];

        } else {

            $data['setting_image'] = SITE_URL.'img/page_img/no_image.jpg';

        }

		if(isset($ringrq_fields['ring_price']) && !empty($ringrq_fields['ring_price']) ) {

            $data['setting_price'] = _nf($ringrq_fields['ring_price'], 2);

        } else {

            $data['setting_price'] = '0.00';

        }

        

        $hearts_collection = $this->session->userdata('hearts_collection');

        if(isset($hearts_collection) && !empty($hearts_collection) ) {

            $data['view_link'] = SITE_URL . 'heartdiamond/collection_ring_detail/'.$data['setting_ring_id'];

        } else {

            $data['view_link'] = SITE_URL . 'site/engagementRingDetail/'.$ring_cate_id.'/'.$data['setting_ring_id'];

        }

        if( $add_option == 'addtoring' ) {

            $this->session->set_userdata('build_ring', 'addtoring');

        }



		$query4 = $this->db->query("SELECT id,name,image,image_path,price,description,costar_id,overnight_id,dev_us_id,stuller_id FROM `dev_engagement_rings` WHERE price >= 1 ORDER BY RAND() LIMIT 3");

		$data['section3']  = $query4->result_array();

        $data['row_detail'];

        $output = $this->load->view('diamond/viewlabdiamond_detail', $data, true);

        $this->output($output, $data);

		$this->output->cache(120);

    }

    

    

    function natural_diamond_detail($lot, $add_option='', $setting_id='') {

        //$lot		= urldecode($lot);

        //$setting_id	= urldecode($setting_id);

        $data['lot'] 	= $lot;

        $data['addoption']  = $add_option;

        $data['settingsid'] = $setting_id;

        $data['suplied_stone_link'] = '';

        

        if( !empty($setting_id) ) {

            $rowrings = $this->Catemodel->getRingsDetailViaId($setting_id);

            if( !empty($rowrings['supplied_stones']) ) {

                $data['suplied_stone_link'] = SITE_URL . 'jewelry/build_three_supplied_stone_ring/'.$lot.'/'.$add_option.'/'.$setting_id;

            }            

        }

       

        $row_detail = $this->Diamondmodel->getDetailsByLot2($lot);

		if(empty($row_detail)){

			redirect(base_url().'diamonds/natural-diamonds-search/');

		}

        $data['row_detail'] = $row_detail;

        //echo "<pre>";

        $data['row_sdiamond'] = $this->Diamondmodel->getNewSimilarnatDiamonds($row_detail);

        

        $data['buynow_link'] = htmlspecialchars(SITE_URL.'jewelleries/addtoshoppingcart/');

        $addoption_arlist = array('addpendantsetings3stone','tothreestone');

        $data['shipping_row'] = $this->Commonmodel->getCompanyInfoRow('shipping-policy');             

        $data['finance_row']  = $this->Commonmodel->getCompanyInfoRow('finance-policy');             

        

        if( in_array($add_option,$addoption_arlist)) {

			$this->session->set_userdata('ctcart_value', $row_detail['carat']);

			$this->session->set_userdata('center_dmid', $row_detail['id']);

			$this->session->set_userdata('shape', $row_detail['shape']);

        }

        $image_path = config_item('base_url').'images/shapes_images/';

        

        $coloredm_imgpath = config_item('base_url').'img/diamond_shapes/';

        

        $data['diamond_shape'] = view_shape_value($view_diamondimg, $row_detail['shape']);



        $image_dmshape = strtolower($data['diamond_shape']);

        $image_cltype = getDiamondColr($row_detail['fcolor_value']);



        // if($row_detail['fcolor_value'] != '' && $setting_id === 'fancy_color') {

        //         $data['diamond_type'] = 'Colored Diamond';

        //         $shape_image = $coloredm_imgpath.$image_cltype.'_'.$image_dmshape.'.jpg'; //echo $shape_image;exit;

        //         $data['view_shapeimage'] = ( getimagesize($shape_image) ? $shape_image : $coloredm_imgpath.'dm_noimage.jpg' );



        // } else {

                $data['diamond_type'] = 'White Diamond';

                $data['view_shapeimage'] = $image_path.$view_diamondimg;

        //}

        //// save setting id

        

        if(isset($setting_id) && !empty($setting_id)) {

                $this->session->set_userdata('setings_id', $setting_id);

        }		

        $data ['extraheader'] = '<link type="text/css" href="' . config_item('base_url') . 'css/tabs_style.css" rel="stylesheet" />';

        $data ['extraheader'] .= '<link type="text/css" href="' . config_item('base_url') . 'css/nanoscroller.css" rel="stylesheet" />';

        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/organictabs.jquery.js" type="text/javascript"></script>';

        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/jquery.nanoscroller.js" type="text/javascript"></script>';

        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/angular.min.js" type="text/javascript"></script>';

        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/common_function.js" type="text/javascript"></script>';



        $arpendant_option = array('addpendantsetings3stone','tothreestone');



        if(in_array($add_option, $arpendant_option)) {

        $data ['pendanType'] = 'threestone';

        $data ['pendanStep'] = 2;

        $this->session->set_userdata('diamond_view', current_url());

        } else {

        $data ['pendanType'] = $this->session->userdata('pendant_option');

        $data ['pendanStep'] = 2;

        }		



        //$data ['listComparedDimaond'] = $this->viewCompareListBySesion('return', $add_option, $setting_id);

        

        $this->session->set_userdata('diamnd_id', $lot);

        $data['setting_ring_id']   = $this->session->userdata('ringID');

        $ring_cate_id   = $this->session->userdata('ring_cate_id');

		$ringrq_fields = $this->session->userdata('rqring_fields');

		

		

        if(isset($ringrq_fields['image_vurl']) && !empty($ringrq_fields['image_vurl'])) {

            $data['setting_image'] = $ringrq_fields['image_vurl'];

        } else {

            $data['setting_image'] = SITE_URL.'img/page_img/no_image.jpg';

        }

		if(isset($ringrq_fields['ring_price']) && !empty($ringrq_fields['ring_price']) ) {

            $data['setting_price'] = _nf($ringrq_fields['ring_price'], 2);

        } else {

            $data['setting_price'] = '0.00';

        }

        

        $hearts_collection = $this->session->userdata('hearts_collection');

        if(isset($hearts_collection) && !empty($hearts_collection) ) {

            $data['view_link'] = SITE_URL . 'heartdiamond/collection_ring_detail/'.$data['setting_ring_id'];

        } else {

            $data['view_link'] = SITE_URL . 'site/engagementRingDetail/'.$ring_cate_id.'/'.$data['setting_ring_id'];

        }

        if( $add_option == 'addtoring' ) {

            $this->session->set_userdata('build_ring', 'addtoring');

        }



		$query4 = $this->db->query("SELECT id,name,image,image_path,price,description,costar_id,overnight_id,dev_us_id,stuller_id FROM `dev_engagement_rings` WHERE price >= 1 ORDER BY RAND() LIMIT 3");

		$data['section3']  = $query4->result_array();

        $data['row_detail'];

        $output = $this->load->view('diamond/viewnaturaldiamond_detail', $data, true);

        $this->output($output, $data);

		$this->output->cache(120);

    }



	function gemstone_detail($lot, $add_option='', $setting_id='') {

		$lot		= urldecode($lot);

		$setting_id	= urldecode($setting_id);

		$data['lot'] 	= $lot;

		$data['addoption']  = $add_option;

		$data['settingsid'] = $setting_id;

		$data['suplied_stone_link'] = '';

        if( !empty($setting_id) ) {

            $rowrings = $this->Catemodel->getRingsDetailViaId($setting_id);

            if( !empty($rowrings['supplied_stones']) ) {

                $data['suplied_stone_link'] = SITE_URL . 'jewelry/build_three_supplied_stone_ring/'.$lot.'/'.$add_option.'/'.$setting_id;

            }            

        }



        $row_detail = $this->Diamondmodel->getGemstoneDetailsByLot($lot);

		if(empty($row_detail)){

			redirect(base_url().'diamonds/gemstones-search');

		}

        $data['row_detail'] = $row_detail;

        $data['row_sdiamond'] = $this->Diamondmodel->getNewSimilarGemstones($row_detail);

        $data['buynow_link'] = htmlspecialchars(SITE_URL.'jewelleries/addtoshoppingcart/');

        $addoption_arlist = array('addpendantsetings3stone','tothreestone');

        $data['shipping_row'] = $this->Commonmodel->getCompanyInfoRow('shipping-policy');             

        $data['finance_row']  = $this->Commonmodel->getCompanyInfoRow('finance-policy');             



        if( in_array($add_option,$addoption_arlist)) {

			$this->session->set_userdata('ctcart_value', $row_detail['carat']);

			$this->session->set_userdata('center_dmid', $row_detail['lot']);

			$this->session->set_userdata('shape', $row_detail['shape']);

        }

        $image_path = config_item('base_url').'images/shapes_images/';

        $coloredm_imgpath = config_item('base_url').'img/diamond_shapes/';

        $data['diamond_shape'] = view_shape_value($view_diamondimg, $row_detail['shape']);



        $image_dmshape = strtolower($data['diamond_shape']);

        $image_cltype = getDiamondColr($row_detail['fcolor_value']);



        if($row_detail['fcolor_value'] != '' && $setting_id === 'fancy_color') {

                $data['diamond_type'] = 'Colored Diamond';

                $shape_image = $coloredm_imgpath.$image_cltype.'_'.$image_dmshape.'.jpg'; //echo $shape_image;exit;

                $data['view_shapeimage'] = ( getimagesize($shape_image) ? $shape_image : $coloredm_imgpath.'dm_noimage.jpg' );



        } else {

                $data['diamond_type'] = 'White Diamond';

                $data['view_shapeimage'] = $image_path.$view_diamondimg;

        }

        //// save setting id

        if(isset($setting_id) && !empty($setting_id)) {

                $this->session->set_userdata('setings_id', $setting_id);

        }		

        $data ['extraheader'] = '<link type="text/css" href="' . config_item('base_url') . 'css/tabs_style.css" rel="stylesheet" />';

        $data ['extraheader'] .= '<link type="text/css" href="' . config_item('base_url') . 'css/nanoscroller.css" rel="stylesheet" />';

        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/organictabs.jquery.js" type="text/javascript"></script>';

        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/jquery.nanoscroller.js" type="text/javascript"></script>';

        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/angular.min.js" type="text/javascript"></script>';

        $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/common_function.js" type="text/javascript"></script>';



        $arpendant_option = array('addpendantsetings3stone','tothreestone');



        if(in_array($add_option, $arpendant_option)) {

        $data ['pendanType'] = 'threestone';

        $data ['pendanStep'] = 2;

        $this->session->set_userdata('diamond_view', current_url());

        } else {

        $data ['pendanType'] = $this->session->userdata('pendant_option');

        $data ['pendanStep'] = 2;

        }		



       // $data ['listComparedDimaond'] = $this->viewCompareListBySesion('return', $add_option, $setting_id);

        $this->session->set_userdata('diamnd_id', $lot);

        $data['setting_ring_id']   = $this->session->userdata('ringID');

        $ring_cate_id   = $this->session->userdata('ring_cate_id');

		$ringrq_fields = $this->session->userdata('rqring_fields');

        if(isset($ringrq_fields['image_vurl']) && !empty($ringrq_fields['image_vurl'])) {

            $data['setting_image'] = $ringrq_fields['image_vurl'];

        } else {

            $data['setting_image'] = SITE_URL.'img/page_img/no_image.jpg';

        }

		if(isset($ringrq_fields['ring_price']) && !empty($ringrq_fields['ring_price']) ) {

            $data['setting_price'] = _nf($ringrq_fields['ring_price'], 2);

        } else {

            $data['setting_price'] = '0.00';

        }

        $hearts_collection = $this->session->userdata('hearts_collection');

        if(isset($hearts_collection) && !empty($hearts_collection) ) {

            $data['view_link'] = SITE_URL . 'heartdiamond/collection_ring_detail/'.$data['setting_ring_id'];

        } else {

            $data['view_link'] = SITE_URL . 'site/engagementRingDetail/'.$ring_cate_id.'/'.$data['setting_ring_id'];

        }

        if( $add_option == 'addtoring' ) {

            $this->session->set_userdata('build_ring', 'addtoring');

        }



		$query4 = $this->db->query("SELECT id,name,image,image_path,price,description,costar_id,overnight_id,dev_us_id,stuller_id FROM `dev_engagement_rings` WHERE price >= 1 ORDER BY RAND() LIMIT 3");

		$data['section3']  = $query4->result_array();



        $output = $this->load->view('diamond/viewgemstone_detail', $data, true);

        $this->output($output, $data);

		$this->output->cache(120);

    }



	function deleteDuplicateentry() {

		exit;

		$sqls = "SELECT * FROM `dev_jewelries_new` WHERE `category` LIKE 'Wedding Bands'";

		$queryvar = $this->db->query($sqls);

		$resultVar = $queryvar->result_array();

		$maincatid = 0; $catid = 0;

		foreach($resultVar as $diamond){

			if($diamond['is_carol'] == 1){

				$maincatid = 63;

				$catid = 335;

			}else{

				$maincatid = 63;

				$catid = 336;

			}

			$isinsert = $this->db->insert('dev_us', array(

				'ezstatus' => '0',

				'main_catid' => $maincatid,

				'catid' => $catid,

				'name' => !empty($diamond['name'])?$diamond['name']:'',

				'style_group' => !empty($diamond['stock_real_number'])?$diamond['stock_real_number']:'',

				'metal_weight' => '',

				'stone_weight' => !empty($diamond['carat'])?$diamond['carat'].' CT.':'',

				'supplied_stones' => '',

				'additional_stones' => '',

				'top_width' => '',

				'bottom_width' => '',

				'top_height' => '',

				'bottom_height' => '',

				'ring_size' => !empty($diamond['ring_size'])?$diamond['ring_size']:'',

				'availblesize' => !empty($diamond['available_size'])?$diamond['available_size']:'',

				'measurements' => !empty($diamond['measurements'])?$diamond['measurements']:'',

				'product_id_set' => !empty($diamond['stock_real_number'])?$diamond['stock_real_number']:'',

				'metal_weight_bk' => '',

				'stone_weight_bk' => !empty($diamond['carat'])?$diamond['carat']:'',

				'supplied_stones_shape' => !empty($diamond['shape'])?$diamond['shape']:'',

				'product_name_id' => !empty($diamond['stock_real_number'])?$diamond['stock_real_number']:'',

				'found_diamond' => 'Y',

			));

			$isinsert = $this->db->insert('dev_us_prices', array(

				'product_id' => '0',

				'productId' => !empty($diamond['stock_real_number'])?$diamond['stock_real_number']:'',

				'matalType' => !empty($diamond['metal_type'])?$diamond['metal_type']:'',

				'ringSize' => !empty($diamond['ring_size'])?$diamond['ring_size']:'',

				'price' => !empty($diamond['price'])?$diamond['price']:'',

				'polishOn' => '1',

				'priceRetail' => !empty($diamond['price_website'])?$diamond['price_website']:'',

				'product_id_set' => !empty($diamond['stock_real_number'])?$diamond['stock_real_number']:'',

			));



			if (strpos($diamond['image1'], '.jpg') !== false) {

				$isinsert = $this->db->insert('images', array(

					'ItemNumber' => !empty($diamond['stock_real_number'])?$diamond['stock_real_number']:'',

					'ImagePath' => !empty($diamond['image1'])?$diamond['image1']:'',

				));

			}

			if (strpos($diamond['image2'], '.jpg') !== false) {

				$isinsert = $this->db->insert('images', array(

					'ItemNumber' => !empty($diamond['stock_real_number'])?$diamond['stock_real_number']:'',

					'ImagePath' => !empty($diamond['image2'])?$diamond['image2']:'',

				));

			}

			if (strpos($diamond['image3'], '.jpg') !== false) {

				$isinsert = $this->db->insert('images', array(

					'ItemNumber' => !empty($diamond['stock_real_number'])?$diamond['stock_real_number']:'',

					'ImagePath' => !empty($diamond['image3'])?$diamond['image3']:'',

				));

			}

			if (strpos($diamond['image4'], '.jpg') !== false) {

				$isinsert = $this->db->insert('images', array(

					'ItemNumber' => !empty($diamond['stock_real_number'])?$diamond['stock_real_number']:'',

					'ImagePath' => !empty($diamond['image4'])?$diamond['image4']:'',

				));

			}

			if (strpos($diamond['image5'], '.jpg') !== false) {

				$isinsert = $this->db->insert('images', array(

					'ItemNumber' => !empty($diamond['stock_real_number'])?$diamond['stock_real_number']:'',

					'ImagePath' => !empty($diamond['image5'])?$diamond['image5']:'',

				));

			}

			if (strpos($diamond['image6'], '.jpg') !== false) {

				$isinsert = $this->db->insert('images', array(

					'ItemNumber' => !empty($diamond['stock_real_number'])?$diamond['stock_real_number']:'',

					'ImagePath' => !empty($diamond['image6'])?$diamond['image6']:'',

				));

			}

		}

		echo 'FINISHED';

		exit;

	}



	function updatesdaimondsPrice() {

		exit;

		$getdiamonds =  $this->Diamondmodel->getallDaimonds('dev_jewelries_new');

		$newpricect = 0;

		foreach($getdiamonds as $diamond){

			$newpricect = $diamond->price/2;

			$update_query = 'UPDATE dev_jewelries_new SET `price_website` = "'. $newpricect .'" WHERE stock_number = "'. $diamond->stock_number .'"';

			$this->db->query($update_query);

		}

		echo 'FINISHED';

		exit;

	}



	/* reset diamond filters */

	function resetDiamondFilter($search='') {

		$array_items = array(

			'depthmin' => '',

			'shape' => '',

			'depthmax' => '',

			'tablemin' => '',

			'tablemax' => '',

			'cutmin' => '',

			'cutmax' => '',

			'colormin' => '',

			'colormax' => '',

			'fluromin' => '',

			'fluromax' => '',

			'polismin' => '',

			'polismax' => '',

			'symmetmin' => '',

			'symmetmax' => '',

			'pricePerCaratmin' => '',

			'pricePerCaratmax' => '',

			'caratmin' => '',

			'caratmax' => '',

			'claritymin' => '',

			'claritymax' => '',

			'mydiamond' => '',

			'searchminprice' => '',

			'searchmaxprice' => '',

			'length' => '',

			'width' => '',

			'backs_page' => '',

			'last_pgno' => '',

			'diamnd_listid' => '',

			'curr_pageno' => '',

			'grid_pageno' => '',

			'filter_page' => '',

			'ringcarat' => '',

			'cut_value' => '',

			'clarity_value' => '',

			'color_value' => '',

			'polish_value' => '',

			'symtry_value' => '',

			'flour_name' => '',

			'ispremium' => false

		);

		$this->session->unset_userdata($array_items);



		if(empty($search)){

			header('Location:'.SITE_URL.'diamonds/search/true');

		} else {

			return true;

		}

    }



	function viewCenterStone($ring_id=0) {

		$data['stones_list'] = $this->getCenterStoneList( $ring_id );

		$this->load->view('engagementringstrial/view_center_stone_list', $data);

    }



	function ViewDiamondResult($ring_id=0) {

		$data['stones_list'] = $this->getCenterStoneList( $ring_id );

		$data['row_detail'] = $data['stones_list'][0];



		$this->load->view('engagementringstrial/view_diamond_result_list', $data);

    }



	function getDiamondResultDetail($ring_id=0, $type='ring') {

		$data['stones_list'] = $this->getCenterStoneList( $ring_id );

		if( $type === 'diamond' ) {

			$lotid = urldecode($ring_id);

			$lot_id = str_replace('_slash_', '/', $lotid);



			$data['row_detail'] = $this->Diamondmodel->getDetailsByLot($lot_id);

		} else {

			$data['row_detail'] = $data['stones_list'][0];

		}        



		$this->load->view('engagementringstrial/view_diamond_result_detail', $data);

    }



	/* Get the ring diamond detail */

    function getDiamondListDetail($lot_id=0) {

        $lot_id = urldecode($lot_id);

        $lot_id = str_replace('_slash_', '/', $lot_id);

        $data['row_detail'] = $this->Diamondmodel->getDetailsByLot($lot_id);



        $this->load->view('engagementringstrial/ring_diamond_detail', $data);

    }



	function videos($page_name='') {

		$data = $this->getCommonData();

        $data['diamond_page_name'] = 'videos';

		$data['title'] = "Videos";



        $output = $this->load->view('diamond/engagement-videos', $data, true);

        $this->output($output, $data, true);

	}



	function engagement_videos_realtime($page_name='') {

		$params = $_REQUEST; $data = array();

        if(isset($params['start']) && isset($params['length'])){

			$limit 	= intval($params['start'])+$params['length'];

			$offset = $params['start'];

		}else{

			$limit  = 10;

			$offset = 0;

		}



		$youtubeurl = 'https://www.googleapis.com/youtube/v3/search?part=id&channelId=UCYeXz9iE_lkICG2JqXTuiMw&maxResults='.$limit.'&order=date&key=AIzaSyDnw23D--GJ1VgCEYGuosC_FSGfyrg_1Pw';



		$curl = curl_init($youtubeurl);

		curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

		$return = curl_exec($curl);

		curl_close($curl);

		$getlist = json_decode($return, true);

		$get_toal_data = $getlist['pageInfo']['totalResults']-1;



		$i=1;

		foreach($getlist['items'] as $video){

			if(!empty($video['id']['videoId'])){

				if($offset < $i){

					$response = $this->get_youtube_title($video['id']['videoId']);

					$make_html = '<div class="diamond_result_content"><div class="col-sm-6" style="padding:0px;"><iframe width="350" height="350" src="https://www.youtube.com/embed/'.$video['id']['videoId'].'" frameborder="0" allowfullscreen></iframe></div><div class="col-sm-6"><h4 style="text-align:center;">Make an Offer</h4><div  id="offerblock_'.$i.'"><form id="make_offer_'.$i.'"><div class="form-group"><input type="email" class="form-control" id="email_address_'.$i.'" name="email_address" placeholder="Email: " required="required"></div><div class="form-group"><input type="text" class="form-control" id="price_'.$i.'" name="price" placeholder="Offer Price:" required="required"></div><div class="form-group"><select class="form-control" id="color_'.$i.'" name="color" required="required"><option value="">Select Color</option><option value="d">D</option><option value="e">E</option><option value="f">F</option><option value="g">G</option><option value="h">H</option><option value="i">I</option><option value="j">J</option></select></div><div class="form-group"><select class="form-control" id="cut_'.$i.'" name="cut" required="required"><option value="">Select Cut</option><option value="Excellent">Excellent</option><option value="Very Good">Very Good</option><option value="Good">Good</option><option value="Fair">Fair</option></select></div><div class="form-group"><select class="form-control" id="clairty_'.$i.'" name="clairty" required="required"><option value="">Select Clairty</option><option value="IF">IF</option><option value="FL">FL</option><option value="VVS1">VVS1</option><option value="VVS2">VVS2</option><option value="VS1">VS1</option><option value="VS2">VS2</option><option value="SI">SI</option><option value="SI2">SI2</option><option value="I1">I1</option><option value="I2">I2</option><option value="I3">I3</option></select></div><div class="form-group"><textarea class="form-control" rows="3" id="message_'.$i.'" name="message" placeholder="Message:"></textarea></div><input type="hidden" id="video_id_'.$i.'" name="video_id" value="'.$video['id']['videoId'].'"><input type="hidden" id="video_name_'.$i.'" name="video_name" value="'.$response.'"><button type="button" class="btn btn-default" onclick="sendOffer('.$i.')">Send</button></form></div><div class="offer-message" id="viewmessage_'.$i.'"></div></div><div class="clear"></div>';



					$make_array  = array(

						'0'	=> $make_html

					); 

					$data[] = $make_array;

				}

				$i++;

			}

		}



		$json_data = array(

			"draw"				=> intval($params['draw']),

			"recordsTotal"		=> intval($get_toal_data),  

			"recordsFiltered"	=> intval($get_toal_data),

			"data"				=> $data

		);

	    echo json_encode($json_data);

    }



	function get_youtube_title($video_id){

		$html = 'https://www.googleapis.com/youtube/v3/videos?id='.$video_id.'&key=AIzaSyDnw23D--GJ1VgCEYGuosC_FSGfyrg_1Pw&part=snippet';

		$response = file_get_contents($html);

		$decoded = json_decode($response, true);

		foreach ($decoded['items'] as $items) {

			$title= $items['snippet']['title'];

			return $title;

		}

	}



	function get_diamond_shape_image($diamond_shape, $diamond_color, $default_shapeimage){    

        $where_shape		= array( 'diamondshape' => $diamond_shape);

        $get_diamond_shape	= $this->Diamondmodel->getdata_any_table_limit_order_where('dev_pictures_new', $where_shape, 1, 0, 'pic_id');



        if($diamond_color == 'White'){

            $view_shapeimage    = $this->checkShpapeImage_Controller($get_diamond_shape[0]['White'], $default_shapeimage);

        }else if($diamond_color == 'Yellow'){

            $view_shapeimage    = $this->checkShpapeImage_Controller($get_diamond_shape[0]['Yellow'], $default_shapeimage);

        }else if($diamond_color == 'Purple'){

            $view_shapeimage    = $this->checkShpapeImage_Controller($get_diamond_shape[0]['Purple'], $default_shapeimage);

        }else if($diamond_color == 'Green'){

            $view_shapeimage    = $this->checkShpapeImage_Controller($get_diamond_shape[0]['Green'], $default_shapeimage);

        }else if($diamond_color == 'Orange'){

            $view_shapeimage    = $this->checkShpapeImage_Controller($get_diamond_shape[0]['Orange'], $default_shapeimage);

        }else if($diamond_color == 'Blue'){

            $view_shapeimage    = $this->checkShpapeImage_Controller($get_diamond_shape[0]['Blue'], $default_shapeimage);

        }else if($diamond_color == 'Black'){

            $view_shapeimage    = $this->checkShpapeImage_Controller($get_diamond_shape[0]['Black'], $default_shapeimage);

        }else if($diamond_color == 'Gray'){

            $view_shapeimage    = $this->checkShpapeImage_Controller($get_diamond_shape[0]['Gray'], $default_shapeimage);

        }else if($diamond_color == 'Pink'){

            $view_shapeimage    = $this->checkShpapeImage_Controller($get_diamond_shape[0]['Pink'], $default_shapeimage);

        }else if($diamond_color == 'Brown'){

            $view_shapeimage    = $this->checkShpapeImage_Controller($get_diamond_shape[0]['Brown'], $default_shapeimage);

        }else{

            $view_shapeimage    = $default_shapeimage;

        }



        return $view_shapeimage;

    }



	function checkShpapeImage_Controller($getV1, $default_shapeimage){

		if( isset($getV1) ){

			if (strpos($getV1, 'heartsanddiamonds') !== false) {

				$change_img_url = str_replace('heartsanddiamonds', 'diamondbayou', $getV1);

                $noShapeImge = $change_img_url;

            }else{

                $noShapeImge = SITE_URL.$getV1;

            }

        }else{

            $noShapeImge = $default_shapeimage;

        }

        return $noShapeImge;

    }



	function men_diamond_rings($page_name='') {

        $data = $this->getCommonData();

        if($page_name == ''){

            $data['diamond_page_name']	= 'men-diamond-rings';

        }else{

            $data['diamond_page_name']	= $page_name;

        }



        $data['title'] = "Men Diamond Rings";

        $output = $this->load->view('diamond/men_products', $data, true);

        $this->output($output, $data, true);

    }



	function men_diamond_realtime($page_name='') {

    	$params = $columns = $totalRecords = $data = array();

    	$params = $_REQUEST;

        if(isset($params['start']) AND isset($params['length'])){

			$limit 	= $params['length'];

			$offset = $params['start'];

		}else{

			$limit  = 32;

			$offset = 0;

		}

        $where_diamonds	=  array('product_price_off !=' => '','product_price_off >=' => 500,'product_category NOT LIKE' => 'Mens Sterling Silver Rings');

        //------------------------------Price-----------------------------------

		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){

			$amount_min	= array('ABS(product_price_off) >' => $_POST['amount_min']);

            $where_diamonds	= array_merge($where_diamonds, $amount_min);

        }

        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){

			if($_POST['amount_max'] == 9999){

				$amount_max	=  array('ABS(product_price_off) <' => 999990);

			}else{

				$amount_max	=  array('ABS(product_price_off) <' => $_POST['amount_max']);

			}

            $where_diamonds	= array_merge($where_diamonds, $amount_max);

        }



        $wh_like = array();

		if(isset($_POST)){

			$i1 = 0;

			foreach($_POST as $key => $value){

			    if($key !='amount_max' && $key!='amount_min'){

    				$key1 = explode('M1_',$key);

    				$key2 = explode('M2_',$key);

    				if(!empty($key1[1]) && !empty($value) && empty($key2[1])){

						$where_diamonds =    $this->get_post_data_array_1($where_diamonds,$key);

    				}

    				if(!empty($key2[1]) && !empty($value)){

						$wh_like[$i1] = $value;

						$i1++;

			    	}

			    }

			}

		}



		$get_toal_data		=  $this->Diamondmodel->count_men_table($where_diamonds,$wh_like, 'itshot_products');

        $get_diamond_list	=  $this->Diamondmodel->getdata_men_table_limit_order_where('itshot_products', $where_diamonds,$wh_like, $limit, $offset, 'rand()');

        foreach($get_diamond_list as $diamonds){

            $more_imgs = ''; $view1_shapeimage = $diamonds['product_main_img'];

            if(!empty($diamonds['product_gallery_imges'])){

            	$gallery_imgs = explode("||",$diamonds['product_gallery_imges']);

            	$gal_id  = "'p_".$diamonds['product_sku']."'";

            	if(!empty($gallery_imgs)){

            		foreach($gallery_imgs as $gallery_img1){

						$org_img = explode('56x',$gallery_img1);

            			$gal_org1 = $org_img[0].$org_img[1];

            			$gal_org = "'".$gal_org1."'";

            			$more_imgs .= '<li><a href="javscript:void(0)" onclick="get_img('.$gal_id.','.$gal_org.')"><img src="'.$gal_org1.'" style="width:55px;height:55px;" alt="'.$diamonds['product_name'].'" /></li></a>';

            		}

					$view1_shapeimage = !empty($gallery_imgs[2])?$gallery_imgs[2]:(!empty($gallery_imgs[1])?$gallery_imgs[1]:$gallery_imgs[0]);

            	}else{

					$org_img = explode('56x',$diamonds['product_gallery_imges']);

					$gal_org1 = $org_img[0].$org_img[1];

					$gal_org = "'".$gal_org1."'";

            		$more_imgs .= '<li><a href="javscript:void(0)" onclick="get_img('.$gal_id.','.$gal_org.')"><img src="'.$gal_org1.'" style="width:55px;height:55px;" alt="'.$diamonds['product_name'].'" /></li></a>';

            	}

            }

            if($diamonds['item_chart'] != ''){ 

                $req_item = '';

                $rs_strins = explode('<td class="data">',$diamonds['item_chart']);

                $rs_strins_lab = explode('<th class="label">',$diamonds['item_chart']);

                if(!empty($rs_strins)){

                    $i1 = 0;

                    foreach($rs_strins as $rs_sting_1){

                        $rs_string_2 = explode('</th>',$rs_strins_lab[$i1]);

                        if(!empty($rs_sting_1) && $i1!=0){

							$rs_string_1 = explode('</td>',$rs_sting_1);

                            $req_item .= $this->get_single_item_name_table($rs_string_1[0],$rs_string_2[0]);

                        }

                        $i1++;

                    }

                }

            } 

            $offer_price = $diamonds['product_price_off'];



            $make_html = '<div class="diamond_result_content">

				<div class="col-sm-12 hover-jewelery-img-area">

					<a href="javascript:void(0);">

						<img src="'.str_replace("56x/","",$view1_shapeimage).'" alt="Mens Diamonds" style="width:180px;border:solid 1px #ECECEC;height:150px" />

						<img src="'.$diamonds['product_main_img'].'" alt="Engagement Ring" class="detl-img2" />

					</a>

					<div class="overlay-quick-view-show overlay-quick-view quickViewModal-'.$diamonds['id'].'">Quick View</div>

					<div class="overlay-quick-view-show overlay-details-view"><a href="'.base_url().'collection/collection_men_detail/'.$diamonds['id'].'">View Details</a></div>

					<div class="overlay-quick-view-show overlay-more-details-view" style="display:none;">

						<h4>'.$diamonds['product_name'].'</h4>

						<div class="hover-price">

							<div class="popup-prices">

								<p class="old-price-qv" style="margin-bottom:0px;line-height: 15px;">

									<span class="price-label-qv">Retail Price:</span>

									<span class="price-qv">$'.number_format($offer_price,2).'</span>

								</p>    

								<p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;">    

									<span class="price-label-qv">OUR PRICE:</span>

									<span class="new-price-qv">$'.number_format($diamonds['product_price_old'],2).'</span>

									<span class="special-price-label-qv">(Savings: 41.18%)</span>

								</p>

							</div>

						</div>    

						<b>Item Information</b>

						<table id="more-details-view" width="100%">

							<tr><td width="40%" style="color:#ff0000;font-weight:bold;border-right: 1px solid #c4c1bc !important;">Sku</td><td width="60%" style="color:#ff0000;font-weight:bold;">'.$diamonds['product_sku'].'</td></tr>

							'.$this->get_single_item_name_table($diamonds['product_gender'], 'Type').$req_item.'

						</table>

					</div>

					<style>

					.viewModal-'.$diamonds['id'].' {

						position: absolute;

						z-index: 10000; /* 1 */

						top: 0;

						left: 0;

						visibility: hidden;

						width: 100%;

						height: 100%;

					}

					.viewModal-'.$diamonds['id'].'.is-visible {

						visibility: visible;

					}

					.viewModal-'.$diamonds['id'].'.is-visible .modal-overlay {

						opacity: 1;

						visibility: visible;

						transition-delay: 0s;

					}

					.viewModal-'.$diamonds['id'].'.is-visible .modal-transition {

						transform: translateY(0);

						opacity: 1;

					}

					#lightSlider'.$diamonds['id'].'{

						height:350px !important;

					}

					</style>

					<div class="viewModal-'.$diamonds['id'].'">

						<div class="modal-overlay modal-toggle"></div>

						<div class="modal-wrapper modal-transition">

							<div class="modal-header">

								<button class="modal-close modal-close-'.$diamonds['id'].' modal-toggle">X</button>

								<h4>'.$diamonds['product_name'].'</h4>

							</div>

							<div class="view-diamond-modal-body">

								<div class="view-diamond-modal-content">

									<div id="diamond-slider-box" class="col-sm-6" style="height: 450px;">

										<div id="diamond-slider-area">

											<ul id="lightSlider'.$diamonds['stock_number'].'">

												'.$this->get_diamond_image_slider_1($diamonds['product_main_img'],'p_'.$diamonds['product_sku']).$more_imgs.'

											</ul>

										</div>

									</div>

                                    <script type="text/javascript">

									$(document).ready(function() {

										$("#lightSlider'.$diamonds['id'].'").lightSlider({

											gallery: true,

                                            item: 1,

                                            loop:true,

                                            slideMargin: 0

										});

									});

									</script>

                                    <div class="col-sm-6 pull-right">

                                        <p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;font-size:13px;">    

                                            <span class="price-label-qv">Sku:</span>

                                            <span class="new-price-qv">'.$diamonds['product_sku'].'</span>

                                            <span class="special-price-label-qv">(Savings: 41.18%)</span>

                                        </p>

                                        <p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;font-size:13px;">    

                                            <span class="price-label-qv">Retail Price:</span>

                                            <span class="new-price-qv">$'.number_format($offer_price,2).'</span>

                                        </p>

                                        <p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;font-size:13px;">    

                                            <span class="price-label-qv">Our Price:</span>

                                            <span class="new-price-qv">$'.number_format($diamonds['product_price_old'],2).'</span>

                                            <span class="special-price-label-qv">(Savings: 41.18%)</span>

                                        </p>

                                        <form id="form_'.$diamonds['id'].'" action="'.SITE_URL.'jewelleries/addtoshoppingcart/" method="">

											<div class="col-sm-6">

												<label for="qty">QUANTITY:</label>

												<input type="number" name="qty" id="qty" maxlength="12" value="1" title="Qty" class="input-text qty required-entry">

												<div class="product-options-bottom">

													<div class="add-to-cart-1">

														<input type="hidden" name="txt_rstyle" id="txt_rstyle" value="">

														<input type="hidden" name="3ez_price" value="$'.number_format($offer_price,2).'">

														<input type="hidden" name="5ez_price" value="$'.number_format($offer_price,2).'">

														<input type="hidden" name="main_price" value="$'.number_format($diamonds['product_price_old'],2).'">

														<input type="hidden" name="price" value="$'.number_format($diamonds['product_price_old'],2).'">

														<input type="hidden" name="vender" value="Yadegar Diamonds">

														<input type="hidden" name="url" value="'.$diamonds['product_main_img'].'">

														<input type="hidden" name="prodname" value="'.$diamonds['product_name'].'">

														<input type="hidden" name="diamnd_count" value="">

														<input type="hidden" name="ring_shape" value="">

														<input type="hidden" name="ring_carat" value="">

														<input type="hidden" name="prid" id="prid" value="'.$diamonds['product_sku'].'">

														<input type="hidden" name="stock_number" id="stock_number" value="'.$diamonds['product_sku'].'">

														<input type="hidden" name="txt_ringtype" value="generic_ring">

														<input type="hidden" name="txt_ringsize" value="">

														<input type="hidden" name="txt_metal" value="Sterling Silver">

														<input type="hidden" name="metals_weight" value="">

														<input type="hidden" name="vendors_name" value="Quality Gold">

														<input type="hidden" name="vendor_number" value="800.354.9833">

														<input type="hidden" name="table_name" value="dev_jewelries">

														<input type="hidden" name="item_title" value="'.$diamonds['product_name'].'">

														<input type="hidden" name="item_url" value="">

														<input type="hidden" name="product_type" value="Serpentine">

														<input type="hidden" name="txt_addoption" value="diamond_agency_jewelers_collection">

														<input type="hidden" name="center_stone_id" id="center_stone_id">

														<input type="hidden" name="txt_qty" value="1">

														<table><thead><tr>

														<th><input type="submit" class="add_to_cart_btn_new" value="Add To Cart"></th>

														<th><a href="javascript:void(0);"><input type="button" class="add_to_cart_btn_new" value="Add to wishlist"></a></th>

														<th><a href="javascript:void(0);"><input type="button" class="add_to_cart_btn_new" value="More Details"></a></th>

														<th><a href="mailto:"><input type="button" class="add_to_cart_btn_new" value="Email to a Friend"></a></th>

														</tr></thead></table>

													</div>

												</div>

											</div>

										</form>

										<div style="display: inline-block;width:100%;"><b>Item Information</b></div>

                                        <table id="more-details-view" width="100%" style="margin-bottom:30px;">

											<tr><td width="40%" style="color:#ff0000;font-weight:bold;border-right: 1px solid #c4c1bc !important;">Sku</td><td width="60%" style="color:#ff0000;font-weight:bold;">'.$diamonds['product_sku'].'</td></tr>

                                            '.$this->get_single_item_name_table($diamonds['product_category'], 'Type').$req_item.'

                					    </table>

                                    </div>

								</div>

							</div>

						</div>

					</div>

					<script>

					$(document).ready(function(){

						$(".quickViewModal-'.$diamonds['id'].'").on("click", function(e) {

							e.preventDefault();

							$(".viewModal-'.$diamonds['id'].'").toggleClass("is-visible");

						});

						$(".modal-close-'.$diamonds['id'].'").on("click", function(e) {

							e.preventDefault();

							$(".viewModal-'.$diamonds['id'].'").toggleClass("is-visible");

						});

					});    

					</script>

				</div>

				<div class="col-sm-12" style="padding:0px 10px;text-align: center;">

					<h4>'.$diamonds['product_name'].'</h4>

					<div class="add_tocart_btn">

						<span class="main_item_price">$'.number_format($offer_price,2).'</span>

						<span><a href="'.base_url().'collection/collection_men_detail/'.$diamonds['id'].'" class="addToCartBtn">View Details</a></span>

					</div>

				</div>    

				<div class="col-sm-12">    

					<div class="col-sm-12"></div>

					<div class="clear"></div>

				</div>

				<div class="clear"></div>

					<!-- Modal -->

					<div id="quickViewModal'.$diamonds['product_sku'].'" class="modal fade" role="dialog">

						<div class="modal-dialog">

							<!-- Modal content-->

							<div class="modal-content">

								<div class="modal-header">

									<button type="button" class="close" data-dismiss="modal">&times;</button>

									<h4 class="modal-title">Modal Header</h4>

								</div>

								<div class="modal-body">

									<p>Some text in the modal.</p>

								</div>

								<div class="modal-footer">

									<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

								</div>

							</div>

						</div>

					</div>

				</div>

			</div>'; 

			$make_array  = array(

				'0'	=> $make_html

			); 

			$data[] = $make_array;

		}



		$json_data = array(

			"draw"            => intval($params['draw']),   

			"recordsTotal"    => intval($get_toal_data),  

			"recordsFiltered" => intval($get_toal_data),

			"data"            => $data

		);

	    echo json_encode($json_data);

	}



	function hip_hop_jewelry($page_name='') {

		$data = $this->getCommonData();

		if($page_name == ''){

			$data['diamond_page_name']	= 'Jewelry';

		}else{

			$data['diamond_page_name']	= $page_name;

        }



        $data['title'] = "Jewelry";

        $output = $this->load->view('diamond/women_products', $data, true);

        $this->output($output, $data, true);

    }
    
    function jewelry_pendant($page_name='') {

		$data = $this->getCommonData();

		if($page_name == ''){

			$data['diamond_page_name']	= 'Jewelry';

		}else{

			$data['diamond_page_name']	= $page_name;

        }



        $data['title'] = "Jewelry";

        $output = $this->load->view('diamond/jewelry_pendant', $data, true);

        $this->output($output, $data, true);

    }

    public function load_more_products() {
        $offset = $this->input->post('offset');
        $filter = $this->input->post('filter');
        $price_order = $this->input->post('price_order');
        $limit = $this->input->post('limit');
        $subcategory = $this->input->post('product_sub_category');
    
        $min_clarity = $this->input->post('min_clarity');
        $max_clarity = $this->input->post('max_clarity');
        
        $min_carat = $this->input->post('min_carat');
        $max_carat = $this->input->post('max_carat');
        
        $categories = $this->input->post('categories') ?? [];
        $subcategories = $this->input->post('subcategories') ?? [];
        
        $gemstone_shape = $this->input->post('gemstone_shape');
        $metal = $this->input->post('metal');
        $genders = $this->input->post('genders');
        $min_length = $this->input->post('min_length');
        $max_length = $this->input->post('max_length');
        $min_width = $this->input->post('min_width');
        $max_width = $this->input->post('max_width');
        $price_min = floatval(preg_replace('/[^0-9.]/', '', $this->input->post('min_price')));
        $price_max = floatval(preg_replace('/[^0-9.]/', '', $this->input->post('max_price')));
    
        if ($limit === null || $limit === '') {
            $limit = 12;
        }
    
        $table_source = ($filter == 'necklace') ? 'jewelry_unlimited_products' : 'jewelry_unlimited_products_2';
    
        $this->load->model('Jewelrymodel');
        $products = $this->Jewelrymodel->get_filtered_products(
            $limit,
            $offset,
            $filter,
            $price_order,
            $subcategory,
            $min_clarity,
            $max_clarity,
            $min_carat,
            $max_carat,
            $categories,
            $subcategories,
            $gemstone_shape,
            $metal,
            $genders,
            $min_length,
            $max_length,
            $min_width,
            $max_width,
            $price_min,
            $price_max
        );
    
        $data = [
            'products' => $products,
            'start_index' => $offset,
            'source_table' => $table_source
        ];
    
        $this->load->view('diamond/partials/product_cards', $data);
    }

    public function dev_page($page_name = '') {
        $this->load->model('Jewelrymodel');
    
        $data = $this->getCommonData();
    
        $data['diamond_page_name'] = ($page_name == '') ? 'Jewelry' : $page_name;
        $data['title'] = "Jewelry";
    
        $data['products'] = $this->Jewelrymodel->get_limited_products();

        $data['categories'] = $this->Jewelrymodel->get_unique_categories();
        $data['subcategories'] = $this->Jewelrymodel->get_unique_subcategories();
        $data['buynow_link'] = htmlspecialchars(SITE_URL.'jewelleries/addtoshoppingcart/');
    
        $output = $this->load->view('diamond/dev_page', $data, true);
        $this->updated_output($output, $data, true);
    }
    
    public function dev_page_detail($id = '') {
        $this->load->model('Jewelrymodel');
    
        $table = $this->input->get('table') ?: 'jewelry_unlimited_products_2';
        $product = $this->Jewelrymodel->get_product_by_id($id, $table);
    
        if (!$product) {
            show_404();
            return;
        }
    
        $data['product'] = $product;
        $data['pendants'] = $this->Jewelrymodel->get_limited_products(3);
        $data['buynow_link'] = htmlspecialchars(SITE_URL.'jewelleries/addtoshoppingcart/');
        $data['database_table'] = $table;
    
        $output = $this->load->view('diamond/dev_page_detail', $data, true);
        $this->updated_output($output, true);
    }

	function women_diamond_realtime($page_name='') {

        // initilize all variable

        

        

    	$params = $columns = $totalRecords = $data = array();

    

    	$params = $_REQUEST;

    	

        

        if(isset($params['start']) AND isset($params['length'])){

			$limit 	= $params['length'];

			$offset = $params['start'];

		}else{

			$limit  = 32;

			$offset = 0;

		}

		

        //$where_diamonds	=  array('product_sub_category NOT LIKE' => 'Sterling Silver Chains','product_price >=' => 500);

        

       

        

        $where_diamonds	= " product_sub_category NOT LIKE 'Sterling Silver Chains' AND (ABS(`product_price`) >= 500) ";

        

        if(isset($_POST['amount_min']) && isset($_POST['amount_max'])){

            if($_POST['amount_max'] == 9999){

                $where_diamonds	= " product_sub_category NOT LIKE 'Sterling Silver Chains' AND (ABS(`product_price`) >= ".$_POST['amount_min']." AND ABS(product_price) < 999990) ";

            }else{

                $where_diamonds	= " product_sub_category NOT LIKE 'Sterling Silver Chains' AND (ABS(`product_price`) >= ".$_POST['amount_min']." AND ABS(product_price) < ".$_POST['amount_max'].") ";

            }

        }

        //------------------------------Price-----------------------------------

		//if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){

// 			$amount_min	= array('ABS(product_price) >' => $_POST['amount_min']);

//             $where_diamonds	= array_merge($where_diamonds, $amount_min);

            

       // }

        //if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){

// 			if($_POST['amount_max'] == 9999){

// 				$amount_max	=  array('ABS(product_price) <' => 999990);

// 			}else{

// 				$amount_max	=  array('ABS(product_price) <' => $_POST['amount_max']);

// 			}

//             $where_diamonds	= array_merge($where_diamonds, $amount_max);

        //}

        

        //$where_diamonds	= " product_sub_category NOT LIKE 'Sterling Silver Chains' AND (ABS(`product_price`) >= 500 AND ABS(product_price) < 999990) ";

        



		$wh_like = array();

		if(isset($_POST)){

		   $i1 = 0; 

			foreach($_POST as $key => $value){

			 //   echo $key."<br>";

			 //   if(strpos($key, '__') !== false){

			 //       echo $new_key=str_replace("__","_&_",$key);

			 //       echo "<br><br>";

    //             }

                

                

			    if($key !='amount_max' && $key!='amount_min'){

			        if(strpos($key, '__') !== false){

    			        $key=str_replace("__","_&_",$key);

                    }

    				$key1 = explode('M',$key);

    				$key2 = explode('_',$key1[1]);

    				// if(!empty($key2[1]) && !empty($value) && $value!='Jesus Pendants'){

    				// 	 $where_diamonds =    $this->get_post_data_array_3($where_diamonds,$key);

    				// }

    				if(!empty($value) && $value=='Jesus Pendants'){

				    	 //$where_diamonds =    $this->get_post_data_array_2($where_diamonds,$key);

				    	 $wh_like[$i1] = 'jesus';

				    	 //$wh_like[$i1] = $value;

					     $i1++;

			    	}

			    	if(!empty($value) && isset($key2[1])){

				    	 //$where_diamonds =    $this->get_post_data_array_2($where_diamonds,$key);

				    	 //$wh_like[$i1] = 'jesus';

				    	 if($value !='Jesus Pendants'){

    				    	 $wh_like[$i1] = $value;

    					     $i1++;

				    	 }

			    	}

			    }

			}

		}



		$get_toal_data =  $this->Diamondmodel->count_any_table_22($where_diamonds,$wh_like, 'jewelry_unlimited_products');

		

		

		$get_diamond_list =  $this->Diamondmodel->getdata_any_table_limit_order_where_22('jewelry_unlimited_products', $where_diamonds,$wh_like, $limit, $offset, 'rand()');

        //echo $this->db->last_query();exit();

        

        foreach($get_diamond_list as $diamonds){

            

            // if($diamonds['product_main_img'] ='https://diamondbayou.com/jewelryimages/CHN-13119_1.jpg'){

            //     echo "<br>";

                

            //     echo base_url().'collection/collection_women_detail/'.$diamonds['id'];

            // }

            

            if($diamonds['product_specification'] != ''){ 

                $rs_strins_labs = explode('<th class="col label" scope="row">',$diamonds['product_specification']);

                 if(!empty($rs_strins_labs)){

                     $i1 = 0;

                     $req_item = '';

                     foreach($rs_strins_labs as $rs_strins_lab_1){

                        $rs_string_2 = explode('</th>',$rs_strins_lab_1);

						$rs_sting_1 = explode('<td class="col data" data-th="'.$rs_string_2[0].'">',$diamonds['product_specification']);

                        if(!empty($rs_sting_1)){

                            $rs_string_1 = explode('</td>',$rs_sting_1[1]);

                            $req_out1 = $rs_string_1[0];

                            $req_item .= $this->get_single_item_name_table($req_out1,$rs_string_2[0]);

                        }

                        $i1++;

                    }

                }

            }



            $offer_price = $diamonds['product_price'];

            $more_imgs   = ''; $view1_shapeimage = $diamonds['product_main_img'];

            if(!empty($diamonds['product_gallery_imges'])){

				$gallery_imgs = explode("||",$diamonds['product_gallery_imges']);

				$gal_id  = "'".$diamonds['product_sku']."'";

				if(!empty($gallery_imgs)){

					foreach($gallery_imgs as $gallery_img1){

					    $gal_org = "'".$gallery_img1."'";

				    	$more_imgs .= '<li><a href="javscript:void(0)" onclick="get_img('.$gal_id.','.$gal_org.')"><img src="'.$gallery_img1.'" style="width:55px;height:55px;" alt="'.$diamonds['product_name'].'" /></li></a>';

					}

					$view1_shapeimage = (count($gallery_imgs) > 2) ? $gallery_imgs[2] : $gallery_imgs[1];

				}else{

					$more_imgs .= '<li><a href="javscript:void(0)" onclick="get_img('.$gal_id.','.$gal_org.')"><img src="'.$diamonds['product_gallery_imges'].'" style="width:55px;height:55px;" alt="'.$diamonds['product_name'].'" /></li></a>';

				}

			}



            $make_html	= '<div class="diamond_result_content">

				<div class="col-sm-12 hover-jewelery-img-area">

					<a href="javascript:void(0);">

						<img src="'.$view1_shapeimage.'" alt="Mens Diamonds" style="width:180px;border:solid 1px #ECECEC;height:150px" />

						<img src="'.$diamonds['product_main_img'].'" alt="Engagement Ring" class="detl-img2" />

					</a>

					<div class="overlay-quick-view-show overlay-quick-view quickViewModal-'.$diamonds['id'].'">Quick View</div>

					<div class="overlay-quick-view-show overlay-details-view"><a href="'.base_url().'collection/collection_women_detail/'.$diamonds['id'].'">View Details</a></div>

					<div class="overlay-quick-view-show overlay-more-details-view" style="display:none;">

						<h4>'.$diamonds['product_name'].'</h4>

						<div class="hover-price">

							<div class="popup-prices">

								<p class="old-price-qv" style="margin-bottom:0px;line-height: 15px;">

									<span class="price-label-qv">Retail Price:</span>

									<span class="price-qv">$'.number_format($offer_price,2).'</span>

								</p> 

							</div>

						</div>    

						<b>Item Information</b>

						<table id="more-details-view" width="100%">

							<tr><td width="40%" style="color:#ff0000;font-weight:bold;border-right: 1px solid #c4c1bc !important;">Sku</td><td width="60%" style="color:#ff0000;font-weight:bold;">'.$diamonds['product_sku'].'</td></tr>

							'.$this->get_single_item_name_table($diamonds['product_sub_category'], 'Type').'

							'.$this->get_single_item_name_table($diamonds['product_brand'], 'Brand').'

							'.$this->get_single_item_name_table($diamonds['product_gender'], 'Gender').$req_item.'

						</table>

					</div>

					<style>

					.viewModal-'.$diamonds['id'].' {

						position: absolute;

						z-index: 10000;

						top: 0;

						left: 0;

						visibility: hidden;

						width: 100%;

						height: 100%;

					}

					.viewModal-'.$diamonds['id'].'.is-visible {

						visibility: visible;

					}

					.viewModal-'.$diamonds['id'].'.is-visible .modal-overlay {

					  opacity: 1;

					  visibility: visible;

					  transition-delay: 0s;

					}

					.viewModal-'.$diamonds['id'].'.is-visible .modal-transition {

					  transform: translateY(0);

					  opacity: 1;

					}

					#lightSlider'.$diamonds['id'].'{

						height:350px !important;

					}

                    </style>

					<div class="viewModal-'.$diamonds['id'].'">

						<div class="modal-overlay modal-toggle"></div>

						<div class="modal-wrapper modal-transition">

							<div class="modal-header">

								<button class="modal-close modal-close-'.$diamonds['id'].' modal-toggle">X</button>

								<h4>'.$diamonds['product_name'].'</h4>

							</div>

							<div class="view-diamond-modal-body">

                                <div class="view-diamond-modal-content">

                                    <div id="diamond-slider-box" class="col-sm-6" style="height: 450px;">

                                        <div id="diamond-slider-area">

                                            <ul id="lightSlider'.$diamonds['product_sku'].'">

                                                '.$this->get_diamond_image_slider_1($diamonds['product_main_img'],$diamonds['product_sku']).$more_imgs.'

                                                

                                            </ul>

                                        </div>

                                    </div>

                                    <script type="text/javascript">

                                      $(document).ready(function() {

                                        $("#lightSlider'.$diamonds['id'].'").lightSlider({

                                            gallery: true,

                                            item: 1,

                                            loop:true,

                                            slideMargin: 0

                                        });

                                      });

                                    </script>

                                    

                                    <div class="col-sm-6 pull-right">

                                        <p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;font-size:13px;">    

                                            <span class="price-label-qv">Sku:</span>

                                            <span class="new-price-qv">'.$diamonds['product_sku'].'</span>

                                            <span class="special-price-label-qv">(Savings: 41.18%)</span>

                                        </p>

                                        <p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;font-size:13px;">    

                                            <span class="price-label-qv">Retail Price:</span>

                                            <span class="new-price-qv">$'.number_format($offer_price,2).'</span>

                                        </p>

                                        <form id="form_'.$diamonds['id'].'" action="'.SITE_URL.'jewelleries/addtoshoppingcart/" method="">

                                            <div class="col-sm-6">

                                              <label for="qty">QUANTITY:</label>

                                              <input type="number" name="qty" id="qty" maxlength="12" value="1" title="Qty" class="input-text qty required-entry">

                                              <div class="product-options-bottom">

                                                <div class="add-to-cart-1">

                                                    <input type="hidden" name="txt_rstyle" id="txt_rstyle" value="">

                                                    <input type="hidden" name="3ez_price" value="$'.number_format($offer_price,2).'">

                                                    <input type="hidden" name="5ez_price" value="$'.number_format($offer_price,2).'">

                                                    <input type="hidden" name="main_price" value="$'.number_format($offer_price,2).'">

                                                    <input type="hidden" name="price" value="$'.number_format($diamonds['product_price'],2).'">

                                                    <input type="hidden" name="vender" value="Yadegar Diamonds">

                                                    <input type="hidden" name="url" value="'.$diamonds['product_main_img'].'">

                                                    <input type="hidden" name="prodname" value="'.$diamonds['product_name'].'">

                                                    <input type="hidden" name="diamnd_count" value="">

                                                    <input type="hidden" name="ring_shape" value="">

                                                    <input type="hidden" name="ring_carat" value="">

                                                    <input type="hidden" name="prid" id="prid" value="'.$diamonds['sku'].'">

                                                    <input type="hidden" name="stock_number" id="stock_number" value="'.$diamonds['product_sku'].'">

                                                    <input type="hidden" name="txt_ringtype" value="generic_ring">

                                                    <input type="hidden" name="txt_ringsize" value="">

                                                    <input type="hidden" name="txt_metal" value="Sterling Silver">

                                                    <input type="hidden" name="metals_weight" value="">

                                                    <input type="hidden" name="vendors_name" value="Quality Gold">

                                                    <input type="hidden" name="vendor_number" value="800.354.9833">

                                                    <input type="hidden" name="table_name" value="dev_jewelries">

                                                    <input type="hidden" name="item_title" value="'.$diamonds['product_name'].'">

                                                    <input type="hidden" name="item_url" value="">

                                                    <input type="hidden" name="product_type" value="Serpentine">

                                                    <input type="hidden" name="txt_addoption" value="diamond_agency_jewelers_collection">

                                                    <input type="hidden" name="center_stone_id" id="center_stone_id">

                                                    <input type="hidden" name="txt_qty" value="1">

                                                    <table><thead><tr>

                                                    <th><input type="submit" class="add_to_cart_btn_new" value="Add To Cart"></th>

                                                    <th><a href="javascript:void(0);"><input type="button" class="add_to_cart_btn_new" value="Add to wishlist"></a></th>

                                                    <th><a href="javascript:void(0);"><input type="button" class="add_to_cart_btn_new" value="More Details"></a></th>

                                                    <th><a href="mailto:"><input type="button" class="add_to_cart_btn_new" value="Email to a Friend"></a></th>

                                                    </tr></thead></table>

                                                </div>

											</div>

										</div>

									</form>

									<div style="display: inline-block;width:100%;"><b>Item Information</b></div>

                                        <table id="more-details-view" width="100%" style="margin-bottom:30px;">

											<tr><td width="40%" style="color:#ff0000;font-weight:bold;border-right: 1px solid #c4c1bc !important;">Sku</td><td width="60%" style="color:#ff0000;font-weight:bold;">'.$diamonds['product_sku'].'</td></tr>

                                            '.$this->get_single_item_name_table($diamonds['product_category'], 'Type').$req_item.'

										</table>

                                    </div>

                                </div>

							</div>

						</div>

					</div>

					<script>

					$(document).ready(function(){

						$(".quickViewModal-'.$diamonds['id'].'").on("click", function(e) {

						  e.preventDefault();

						  $(".viewModal-'.$diamonds['id'].'").toggleClass("is-visible");

						});

						

						$(".modal-close-'.$diamonds['id'].'").on("click", function(e) {

						  e.preventDefault();

						  $(".viewModal-'.$diamonds['id'].'").toggleClass("is-visible");

						});

					});

					</script>

				</div>

                <div class="col-sm-12" style="padding:0px 10px;text-align: center;">

					<h4>'.$diamonds['product_name'].'</h4>

					<div class="add_tocart_btn">

						<span class="main_item_price">$'.number_format($offer_price,2).'</span>

						<span><a href="'.base_url().'collection/collection_women_detail/'.$diamonds['id'].'" class="addToCartBtn">View Details</a></span>

					</div>

				</div>    

				<div class="col-sm-12">    

					<div class="col-sm-12">

						'.$this->get_single_item_name($diamonds['sku'], 'Sku').'

					</div>

					<div class="clear"></div>

				</div>

				<div class="clear"></div>

				<!-- Modal -->

				<div id="quickViewModal'.$diamonds['sku'].'" class="modal fade" role="dialog">

					<div class="modal-dialog">

						<!-- Modal content-->

						<div class="modal-content">

							<div class="modal-header">

								<button type="button" class="close" data-dismiss="modal">&times;</button>

								<h4 class="modal-title">Modal Header</h4>

							</div>

							<div class="modal-body">

								<p>Some text in the modal.</p>

							</div>

							<div class="modal-footer">

								<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

							</div>

						</div>

					</div>

				</div>

			</div>'; 

			$make_array  = array(

				'0'	=> $make_html

			); 



			$data[] = $make_array;	

        }



        $json_data = array(

			"draw"            => intval($params['draw']),   

			"recordsTotal"    => intval($get_toal_data),  

			"recordsFiltered" => intval($get_toal_data),

			"data"            => $data // total data array

		);



	    echo json_encode($json_data);  // send data as json format

    }

function jewelry_pendant_list($page_name='') {

    	$params = $columns = $totalRecords = $data = array();


    	$params = $_REQUEST;


        if(isset($params['start']) AND isset($params['length'])){

			$limit 	= $params['length'];

			$offset = $params['start'];

		}else{

			$limit  = 32;

			$offset = 0;

		}

        $where_conditions = [];

        $where_conditions[] = "product_sub_category NOT LIKE 'Sterling Silver Chains'";

        if (!empty($_POST['product_category']) && is_array($_POST['product_category'])) {
            $escaped_categories = array_map(function($cat) {
                return $this->db->escape_str($cat);
            }, $_POST['product_category']);
        
            $escaped_in = "'" . implode("','", $escaped_categories) . "'";
            $where_conditions[] = "product_category IN ($escaped_in)";
        }
        
        if (!empty($_POST['clarity'])) {
            $clarities = $_POST['clarity'];
        
            if (is_array($clarities)) {
                $escaped_clarities = array_map([$this->db, 'escape_str'], $clarities);
                $escaped_in = "'" . implode("','", $escaped_clarities) . "'";
                $where_conditions[] = "product_sub_category IN ($escaped_in)";
            } else {
                $escaped = $this->db->escape_str($clarities);
                $where_conditions[] = "product_sub_category = '$escaped'";
            }
        }

        if (isset($_POST['amount_min']) && isset($_POST['amount_max'])) {
            $min = (int)$_POST['amount_min'];
            $max = (int)$_POST['amount_max'];

            if ($max == 9999) {
                $where_conditions[] = "ABS(product_price) >= $min AND ABS(product_price) < 999990";
            } else {
                $where_conditions[] = "ABS(product_price) >= $min AND ABS(product_price) < $max";
            }
        }
        
        $where_diamonds = implode(" AND ", $where_conditions);

		$wh_like = array();

		if(isset($_POST)){

		   $i1 = 0; 

			foreach($_POST as $key => $value){
			    if($key !='amount_max' && $key!='amount_min'){

			        if(strpos($key, '__') !== false){

    			        $key=str_replace("__","_&_",$key);

                    }

    				$key1 = explode('M',$key);

    				$key2 = explode('_',$key1[1]);


                    if (!empty($value) && isset($key2[1])) {
                        if ($value == 'Jesus Pendants') {
                            $only_jesus = true;
                            foreach ($_POST as $k => $v) {
                                if ($k != 'amount_min' && $k != 'amount_max' && $v != '' && $v != 'Jesus Pendants') {
                                    $only_jesus = false;
                                    break;
                                }
                            }
                            if ($only_jesus) {
                                $wh_like[$i1] = 'jesus';
                                $i1++;
                            }
                        } else {
                            $wh_like[$i1] = $value;
                            $i1++;
                        }
                    }

			    }

			}

		}

		$get_toal_data =  $this->Diamondmodel->count_any_table_22($where_diamonds,$wh_like, 'jewelry_unlimited_products_2');
		$get_diamond_list =  $this->Diamondmodel->getdata_any_table_limit_order_where_22('jewelry_unlimited_products_2', $where_diamonds,$wh_like, $limit, $offset, 'rand()');

        foreach($get_diamond_list as $diamonds){

            if($diamonds['product_specification'] != ''){ 

                $rs_strins_labs = explode('<th class="col label" scope="row">',$diamonds['product_specification']);

                 if(!empty($rs_strins_labs)){

                     $i1 = 0;

                     $req_item = '';

                     foreach($rs_strins_labs as $rs_strins_lab_1){

                        $rs_string_2 = explode('</th>',$rs_strins_lab_1);

						$rs_sting_1 = explode('<td class="col data" data-th="'.$rs_string_2[0].'">',$diamonds['product_specification']);

                        if(!empty($rs_sting_1)){

                            $rs_string_1 = explode('</td>',$rs_sting_1[1]);

                            $req_out1 = $rs_string_1[0];

                            $req_item .= $this->get_single_item_name_table($req_out1,$rs_string_2[0]);

                        }

                        $i1++;

                    }

                }

            }



            $offer_price = $diamonds['product_price'];

            $more_imgs   = ''; $view1_shapeimage = $diamonds['product_main_img'];

            if(!empty($diamonds['product_gallery_imges'])){

				$gallery_imgs = explode("||",$diamonds['product_gallery_imges']);

				$gal_id  = "'".$diamonds['product_sku']."'";

				if(!empty($gallery_imgs)){

					foreach($gallery_imgs as $gallery_img1){

					    $gal_org = "'".$gallery_img1."'";

				    	$more_imgs .= '<li><a href="javscript:void(0)" onclick="get_img('.$gal_id.','.$gal_org.')"><img src="'.$gallery_img1.'" style="width:55px;height:55px;" alt="'.$diamonds['product_name'].'" /></li></a>';

					}

					$view1_shapeimage = (count($gallery_imgs) > 2) ? $gallery_imgs[2] : $gallery_imgs[1];

				}else{

					$more_imgs .= '<li><a href="javscript:void(0)" onclick="get_img('.$gal_id.','.$gal_org.')"><img src="'.$diamonds['product_gallery_imges'].'" style="width:55px;height:55px;" alt="'.$diamonds['product_name'].'" /></li></a>';

				}

			}



            $make_html	= '<div class="diamond_result_content">

				<div class="col-sm-12 hover-jewelery-img-area">

					<a href="javascript:void(0);">

						<img src="'.$view1_shapeimage.'" alt="Mens Diamonds" style="width:180px;border:solid 1px #ECECEC;height:150px" />

						<img src="'.$diamonds['product_main_img'].'" alt="Engagement Ring" class="detl-img2" />

					</a>

					<div class="overlay-quick-view-show overlay-quick-view quickViewModal-'.$diamonds['id'].'">Quick View</div>

					<div class="overlay-quick-view-show overlay-details-view"><a href="'.base_url().'collection/jewelry_pendant_detail/'.$diamonds['id'].'">View Details</a></div>

					<div class="overlay-quick-view-show overlay-more-details-view" style="display:none;">

						<h4>'.$diamonds['product_name'].'</h4>

						<div class="hover-price">

							<div class="popup-prices">

								<p class="old-price-qv" style="margin-bottom:0px;line-height: 15px;">

									<span class="price-label-qv">Retail Price:</span>

									<span class="price-qv">$'.number_format($offer_price,2).'</span>

								</p> 

							</div>

						</div>    

						<b>Item Information</b>

						<table id="more-details-view" width="100%">

							<tr><td width="40%" style="color:#ff0000;font-weight:bold;border-right: 1px solid #c4c1bc !important;">Sku</td><td width="60%" style="color:#ff0000;font-weight:bold;">'.$diamonds['product_sku'].'</td></tr>

							'.$this->get_single_item_name_table($diamonds['product_sub_category'], 'Type').'

							'.$this->get_single_item_name_table($diamonds['product_brand'], 'Brand').'

							'.$this->get_single_item_name_table($diamonds['product_gender'], 'Gender').$req_item.'

						</table>

					</div>

					<style>

					.viewModal-'.$diamonds['id'].' {

						position: absolute;

						z-index: 10000;

						top: 0;

						left: 0;

						visibility: hidden;

						width: 100%;

						height: 100%;

					}

					.viewModal-'.$diamonds['id'].'.is-visible {

						visibility: visible;

					}

					.viewModal-'.$diamonds['id'].'.is-visible .modal-overlay {

					  opacity: 1;

					  visibility: visible;

					  transition-delay: 0s;

					}

					.viewModal-'.$diamonds['id'].'.is-visible .modal-transition {

					  transform: translateY(0);

					  opacity: 1;

					}

					#lightSlider'.$diamonds['id'].'{

						height:350px !important;

					}

                    </style>

					<div class="viewModal-'.$diamonds['id'].'">

						<div class="modal-overlay modal-toggle"></div>

						<div class="modal-wrapper modal-transition">

							<div class="modal-header">

								<button class="modal-close modal-close-'.$diamonds['id'].' modal-toggle">X</button>

								<h4>'.$diamonds['product_name'].'</h4>

							</div>

							<div class="view-diamond-modal-body">

                                <div class="view-diamond-modal-content">

                                    <div id="diamond-slider-box" class="col-sm-6" style="height: 450px;">

                                        <div id="diamond-slider-area">

                                            <ul id="lightSlider'.$diamonds['product_sku'].'">

                                                '.$this->get_diamond_image_slider_1($diamonds['product_main_img'],$diamonds['product_sku']).$more_imgs.'

                                                

                                            </ul>

                                        </div>

                                    </div>

                                    <script type="text/javascript">

                                      $(document).ready(function() {

                                        $("#lightSlider'.$diamonds['id'].'").lightSlider({

                                            gallery: true,

                                            item: 1,

                                            loop:true,

                                            slideMargin: 0

                                        });

                                      });

                                    </script>

                                    

                                    <div class="col-sm-6 pull-right">

                                        <p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;font-size:13px;">    

                                            <span class="price-label-qv">Sku:</span>

                                            <span class="new-price-qv">'.$diamonds['product_sku'].'</span>

                                            <span class="special-price-label-qv">(Savings: 41.18%)</span>

                                        </p>

                                        <p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;font-size:13px;">    

                                            <span class="price-label-qv">Retail Price:</span>

                                            <span class="new-price-qv">$'.number_format($offer_price,2).'</span>

                                        </p>

                                        <form id="form_'.$diamonds['id'].'" action="'.SITE_URL.'jewelleries/addtoshoppingcart/" method="">

                                            <div class="col-sm-6">

                                              <label for="qty">QUANTITY:</label>

                                              <input type="number" name="qty" id="qty" maxlength="12" value="1" title="Qty" class="input-text qty required-entry">

                                              <div class="product-options-bottom">

                                                <div class="add-to-cart-1">

                                                    <input type="hidden" name="txt_rstyle" id="txt_rstyle" value="">

                                                    <input type="hidden" name="3ez_price" value="$'.number_format($offer_price,2).'">

                                                    <input type="hidden" name="5ez_price" value="$'.number_format($offer_price,2).'">

                                                    <input type="hidden" name="main_price" value="$'.number_format($offer_price,2).'">

                                                    <input type="hidden" name="price" value="$'.number_format($diamonds['product_price'],2).'">

                                                    <input type="hidden" name="vender" value="Yadegar Diamonds">

                                                    <input type="hidden" name="url" value="'.$diamonds['product_main_img'].'">

                                                    <input type="hidden" name="prodname" value="'.$diamonds['product_name'].'">

                                                    <input type="hidden" name="diamnd_count" value="">

                                                    <input type="hidden" name="ring_shape" value="">

                                                    <input type="hidden" name="ring_carat" value="">

                                                    <input type="hidden" name="prid" id="prid" value="'.$diamonds['sku'].'">

                                                    <input type="hidden" name="stock_number" id="stock_number" value="'.$diamonds['product_sku'].'">

                                                    <input type="hidden" name="txt_ringtype" value="generic_ring">

                                                    <input type="hidden" name="txt_ringsize" value="">

                                                    <input type="hidden" name="txt_metal" value="Sterling Silver">

                                                    <input type="hidden" name="metals_weight" value="">

                                                    <input type="hidden" name="vendors_name" value="Quality Gold">

                                                    <input type="hidden" name="vendor_number" value="800.354.9833">

                                                    <input type="hidden" name="table_name" value="dev_jewelries">

                                                    <input type="hidden" name="item_title" value="'.$diamonds['product_name'].'">

                                                    <input type="hidden" name="item_url" value="">

                                                    <input type="hidden" name="product_type" value="Serpentine">

                                                    <input type="hidden" name="txt_addoption" value="diamond_agency_jewelers_collection">

                                                    <input type="hidden" name="center_stone_id" id="center_stone_id">

                                                    <input type="hidden" name="txt_qty" value="1">

                                                    <table><thead><tr>

                                                    <th><input type="submit" class="add_to_cart_btn_new" value="Add To Cart"></th>

                                                    <th><a href="javascript:void(0);"><input type="button" class="add_to_cart_btn_new" value="Add to wishlist"></a></th>

                                                    <th><a href="javascript:void(0);"><input type="button" class="add_to_cart_btn_new" value="More Details"></a></th>

                                                    <th><a href="mailto:"><input type="button" class="add_to_cart_btn_new" value="Email to a Friend"></a></th>

                                                    </tr></thead></table>

                                                </div>

											</div>

										</div>

									</form>

									<div style="display: inline-block;width:100%;"><b>Item Information</b></div>

                                        <table id="more-details-view" width="100%" style="margin-bottom:30px;">

											<tr><td width="40%" style="color:#ff0000;font-weight:bold;border-right: 1px solid #c4c1bc !important;">Sku</td><td width="60%" style="color:#ff0000;font-weight:bold;">'.$diamonds['product_sku'].'</td></tr>

                                            '.$this->get_single_item_name_table($diamonds['product_category'], 'Type').$req_item.'

										</table>

                                    </div>

                                </div>

							</div>

						</div>

					</div>

					<script>

					$(document).ready(function(){

						$(".quickViewModal-'.$diamonds['id'].'").on("click", function(e) {

						  e.preventDefault();

						  $(".viewModal-'.$diamonds['id'].'").toggleClass("is-visible");

						});

						

						$(".modal-close-'.$diamonds['id'].'").on("click", function(e) {

						  e.preventDefault();

						  $(".viewModal-'.$diamonds['id'].'").toggleClass("is-visible");

						});

					});

					</script>

				</div>

                <div class="col-sm-12" style="padding:0px 10px;text-align: center;">

					<h4>'.$diamonds['product_name'].'</h4>

					<div class="add_tocart_btn">

						<span class="main_item_price">$'.number_format($offer_price,2).'</span>

						<span><a href="'.base_url().'collection/jewelry_pendant_detail/'.$diamonds['id'].'" class="addToCartBtn">View Details</a></span>

					</div>

				</div>    

				<div class="col-sm-12">    

					<div class="col-sm-12">

						'.$this->get_single_item_name($diamonds['sku'], 'Sku').'

					</div>

					<div class="clear"></div>

				</div>

				<div class="clear"></div>

				<!-- Modal -->

				<div id="quickViewModal'.$diamonds['sku'].'" class="modal fade" role="dialog">

					<div class="modal-dialog">

						<!-- Modal content-->

						<div class="modal-content">

							<div class="modal-header">

								<button type="button" class="close" data-dismiss="modal">&times;</button>

								<h4 class="modal-title">Modal Header</h4>

							</div>

							<div class="modal-body">

								<p>Some text in the modal.</p>

							</div>

							<div class="modal-footer">

								<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

							</div>

						</div>

					</div>

				</div>

			</div>'; 

			$make_array  = array(

				'0'	=> $make_html

			); 



			$data[] = $make_array;	

        }



        $json_data = array(

			"draw"            => intval($params['draw']),   

			"recordsTotal"    => intval($get_toal_data),  

			"recordsFiltered" => intval($get_toal_data),

			"data"            => $data // total data array

		);



	    echo json_encode($json_data);  // send data as json format

    }

	function pre_owned_luxury_diamond_timepieces($page_name='') {

        $data = $this->getCommonData();

        if($page_name == ''){

            $data['diamond_page_name']          = 'Watches';

        }else{

            $data['diamond_page_name']          = $page_name;

        }



        $data['title'] = "Watches";

        $output = $this->load->view('diamond/watch_products', $data, true);

        $this->output($output, $data, true);

    }



    function watch_diamond_realtime($page_name='') {

        // initilize all variable

    	$params = $columns = $totalRecords = $data = array();

    	$params = $_REQUEST;



        if(isset($params['start']) AND isset($params['length'])){

			$limit 	= $params['length'];

			$offset = $params['start'];

		}else{

			$limit  = 10;

			$offset = 0;

		}



        $where_diamonds =  array('product_category' => 'Watches','product_price >=' => 0);

		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){

			$amount_min	= array('ABS(product_price) >' => $_POST['amount_min']);

            $where_diamonds	= array_merge($where_diamonds, $amount_min);

        }

        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){

			if($_POST['amount_max'] == 9999){

				$amount_max	=  array('ABS(product_price) <' => 999990);

			}else{

				$amount_max	=  array('ABS(product_price) <' => $_POST['amount_max']);

			}

            $where_diamonds	= array_merge($where_diamonds, $amount_max);

        }



		if(isset($_POST)){

			foreach($_POST as $key => $value){

			    if($key !='amount_max' && $key!='amount_min'){

    				$key1 = explode('M',$key);

    				$key2 = explode('_',$key1[1]);

    				if(!empty($key2[1]) && !empty($value)){

    					 $where_diamonds =    $this->get_post_data_array_3($where_diamonds,$key);

    				}

			    }

			}

		}

        $get_toal_data		=  $this->Diamondmodel->count_any_table($where_diamonds, 'mall_elady_products');

        $get_diamond_list	=  $this->Diamondmodel->getdata_any_table_limit_order_where('mall_elady_products', $where_diamonds, $limit, $offset, 'product_price');

        foreach($get_diamond_list as $diamonds){

            $more_imgs   = '';

            if(!empty($diamonds['product_gallery_imges'])){

    			$gallery_imgs = explode(",",$diamonds['product_gallery_imges']);

    			$gal_id  = "'".$diamonds['sku']."'";

    			if(!empty($gallery_imgs)){

    				foreach($gallery_imgs as $gallery_img1){

    				    $gal_org = "'".$gallery_img1."'";

    			    	$more_imgs .= '<li><a href="javscript:void(0)" onclick="get_img('.$gal_id.','.$gal_org.')"><img src="'.$gallery_img1.'" style="width:55px;height:55px;" alt="'.$diamonds['product_name'].'" /></li></a>';

    				}

    			}

    			else{

    			    $gal_org = "'".$diamonds['product_gallery_imges']."'";

    				$more_imgs .= '<li><a href="javscript:void(0)" onclick="get_img('.$gal_id.','.$gal_org.')"><img src="'.$diamonds['product_gallery_imges'].'" style="width:55px;height:55px;" alt="'.$diamonds['product_name'].'" /></li></a>';

    		    }

    		 }

    		 $req_item = '';

                if($diamonds['information'] != ''){ 

                	$rs_strins_labs = explode('<td class="y">',$diamonds['information']);

                	 if(!empty($rs_strins_labs)){

                		 $i1 = 0;

                		 foreach($rs_strins_labs as $rs_strins_lab_1){

                			$rs_string_2 = explode('</td>',$rs_strins_lab_1);

                			$rs_sting_1 = explode('<td class="y">'.$rs_string_2[0].'</td>        <td class="x" height="30">',$diamonds['information']);

                			if(!empty($rs_sting_1)){

                				$rs_string_1 = explode('</td>',$rs_sting_1[1]);

                				$req_out1 = $rs_string_1[0];

                				$req_item .= $this->get_single_item_name_table($req_out1,$rs_string_2[0]);

                			}

                			$i1++;

                		}

                	}

                }

                

                if($diamonds['additional_info'] != ''){ 

                	$rs_strins_labs = explode('<td class="y">',$diamonds['additional_info']);

                	 if(!empty($rs_strins_labs11)){

                		 $i1 = 0;

                		 foreach($rs_strins_labs11 as $rs_strins_lab_12){

                			$rs_string_21 = explode('</td>',$rs_strins_lab_12);

                			$rs_sting_11 = explode('<td class="y">'.$rs_string_21[0].'</td>        <td class="x" height="30">',$diamonds['additional_info']);

                			if(!empty($rs_sting_11)){

                				$rs_string_1 = explode('</td>',$rs_sting_11[1]);

                				$req_out1 = $rs_string_11[0];

                				$req_item .= $this->get_single_item_name_table($req_out1,$rs_string_21[0]);

                			}

                			$i1++;

                		}

                	}

                }

            $offer_price = $diamonds['product_price'];

            

            $make_html	= '

				<div class="diamond_result_content">

					<div class="col-sm-5 hover-jewelery-img-area" style="padding: 0px 10px 10px 15px;">

					    <a href="javascript:void(0);">

					    <img src="'.$diamonds['product_main_img'].'" alt="Mens Diamonds" style="width:290px;border:solid 1px #ECECEC;" />

					    </a>

					    <div class="overlay-quick-view-show overlay-quick-view quickViewModal-'.$diamonds['id'].'">Quick View</div>

					    <div class="overlay-quick-view-show overlay-details-view"><a href="'.base_url().'collection/collection_watch_detail/'.$diamonds['id'].'">View Details</a></div>

					    <div class="overlay-quick-view-show overlay-more-details-view">

					        <h4>'.$diamonds['product_name'].'</h4>

					        <div class="hover-price">

                                <div class="popup-prices">

                                    <p class="old-price-qv" style="margin-bottom:0px;line-height: 15px;">

                                        <span class="price-label-qv">Retail Price:</span>

                                        <span class="price-qv">'.$offer_price.'</span>

                                    </p> 

                                </div>

                            </div>    

                            <b>Item Information</b>

    					    <table id="more-details-view" width="100%">

    					        <tr><td width="40%" style="color:#ff0000;font-weight:bold;

            border-right: 1px solid #c4c1bc !important;">Sku</td><td width="60%" style="color:#ff0000;font-weight:bold;">'.$diamonds['sku'].'</td></tr>

                                '.$this->get_single_item_name_table($diamonds['product_sub_category'], 'Type').$req_item.'

    					    </table>

					    </div>

					    

					    <style>

					    /**

                         * Modals ($modals)

                         */

                        .viewModal-'.$diamonds['id'].' {

                            position: absolute;

                            z-index: 10000; /* 1 */

                            top: 0;

                            left: 0;

                            visibility: hidden;

                            width: 100%;

                            height: 100%;

                        }

                        .viewModal-'.$diamonds['id'].'.is-visible {

                            visibility: visible;

                        }

                        .viewModal-'.$diamonds['id'].'.is-visible .modal-overlay {

                          opacity: 1;

                          visibility: visible;

                          transition-delay: 0s;

                        }

                        .viewModal-'.$diamonds['id'].'.is-visible .modal-transition {

                          transform: translateY(0);

                          opacity: 1;

                        }

                        #lightSlider'.$diamonds['id'].'{

                            height:350px !important;

                        }

                    </style>

                    

                        <div class="viewModal-'.$diamonds['id'].'">

                            <div class="modal-overlay modal-toggle"></div>

                            <div class="modal-wrapper modal-transition">

                              <div class="modal-header">

                                <button class="modal-close modal-close-'.$diamonds['id'].' modal-toggle">X</button>

                                <h4>'.$diamonds['product_name'].'</h4>

                              </div>

                              

                              <div class="view-diamond-modal-body">

                                <div class="view-diamond-modal-content">

                                    

                                    <div id="diamond-slider-box" class="col-sm-6" style="height: 450px;">

                                        <div id="diamond-slider-area">

                                            <ul id="lightSlider'.$diamonds['sku'].'">

                                                '.$this->get_diamond_image_slider($diamonds['product_main_img'],$diamonds['sku']).$more_imgs.'

                                            </ul>

                                        </div>

                                    </div>

                                    <script type="text/javascript">

                                      $(document).ready(function() {

                                        $("#lightSlider'.$diamonds['id'].'").lightSlider({

                                            gallery: true,

                                            item: 1,

                                            loop:true,

                                            slideMargin: 0

                                        });

                                      });

                                    </script>

                                    

                                    <div class="col-sm-6 pull-right">

                                        <p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;font-size:13px;">    

                                            <span class="price-label-qv">Sku:</span>

                                            <span class="new-price-qv">'.$diamonds['product_sku'].'</span>

                                            <span class="special-price-label-qv">(Savings: 41.18%)</span>

                                        </p>

                                        <p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;font-size:13px;">    

                                            <span class="price-label-qv">Retail Price:</span>

                                            <span class="new-price-qv">'.$offer_price.'</span>

                                        </p>

                                        <form id="form_'.$diamonds['id'].'" action="'.SITE_URL.'jewelleries/addtoshoppingcart/" method="">

                                            <div class="col-sm-6">

                                              <label for="qty">QUANTITY:</label>

                                              <input type="number" name="qty" id="qty" maxlength="12" value="1" title="Qty" class="input-text qty required-entry">

                                              <div class="product-options-bottom">

                                                <div class="add-to-cart-1">

                                                    <input type="hidden" name="txt_rstyle" id="txt_rstyle" value="">

                                                    <input type="hidden" name="3ez_price" value="'.$offer_price.'">

                                                    <input type="hidden" name="5ez_price" value="'.$offer_price.'">

                                                    <input type="hidden" name="main_price" value="'.$offer_price.'">

                                                    <input type="hidden" name="price" value="'.$diamonds['product_price'].'">

                                                    <input type="hidden" name="vender" value="Yadegar Diamonds">

                                                    <input type="hidden" name="url" value="'.$diamonds['product_main_img'].'">

                                                    <input type="hidden" name="prodname" value="'.$diamonds['product_name'].'">

                                                    <input type="hidden" name="diamnd_count" value="">

                                                    <input type="hidden" name="ring_shape" value="">

                                                    <input type="hidden" name="ring_carat" value="">

                                                    <input type="hidden" name="prid" id="prid" value="'.$diamonds['sku'].'">

                                                    <input type="hidden" name="stock_number" id="stock_number" value="'.$diamonds['sku'].'">

                                                    <input type="hidden" name="txt_ringtype" value="generic_ring">

                                                    <input type="hidden" name="txt_ringsize" value="">

                                                    <input type="hidden" name="txt_metal" value="Sterling Silver">

                                                    <input type="hidden" name="metals_weight" value="">

                                                    

                                                    <input type="hidden" name="vendors_name" value="Quality Gold">

                                                    <input type="hidden" name="vendor_number" value="800.354.9833">

                                                    <input type="hidden" name="table_name" value="dev_jewelries">

                                                    <input type="hidden" name="item_title" value="'.$diamonds['product_name'].'">

                                                    <input type="hidden" name="item_url" value="">

                                                    <input type="hidden" name="product_type" value="Serpentine">

                                                    

                                                    <input type="hidden" name="txt_addoption" value="diamond_agency_jewelers_collection">

                                                    <input type="hidden" name="center_stone_id" id="center_stone_id">

                                                    <input type="hidden" name="txt_qty" value="1">

                                                    

                                                    <table><tr>

                                                    <td><input type="submit" class="add_to_cart_btn_new" value="Add To Cart"></td>

                                                    <td><a href="javascript:void(0);"><input type="button" class="add_to_cart_btn_new" value="Add to wishlist"></a></td>

                                                    <td><a href="javascript:void(0);"><input type="button" class="add_to_cart_btn_new" value="More Details"></a></td>

                                                    <td><a href="mailto:"><input type="button" class="add_to_cart_btn_new" value="Email to a Friend"></a></td>

                                                    <tr></table>

                                                              

                                                </div>

                                              </div>

                                            </div>

                                        </form>

                                        

                                        <div style="display: inline-block;width:100%;"><b>Item Information</b></div>

                                        <table id="more-details-view" width="100%" style="margin-bottom:30px;">

                					        <tr><td width="40%" style="color:#ff0000;font-weight:bold;

                        border-right: 1px solid #c4c1bc !important;">Sku</td><td width="60%" style="color:#ff0000;font-weight:bold;">'.$diamonds['product_sku'].'</td></tr>

                                            '.$this->get_single_item_name_table($diamonds['product_category'], 'Type').$req_item.'

                					    </table>

                                        

                                    </div>

                                    

                                </div>

                              </div>

                            </div>

                        </div>

                      

					    <script>

					        $(document).ready(function(){

    					        $(".quickViewModal-'.$diamonds['id'].'").on("click", function(e) {

                                  e.preventDefault();

                                  $(".viewModal-'.$diamonds['id'].'").toggleClass("is-visible");

                                });

                                

                                $(".modal-close-'.$diamonds['id'].'").on("click", function(e) {

                                  e.preventDefault();

                                  $(".viewModal-'.$diamonds['id'].'").toggleClass("is-visible");

                                });

					        });    

					    </script>

					    

					</div>

                    <div class="col-sm-7 pull-right">

                        <h4>'.$diamonds['product_name'].'</h4>

                        <div class="add_tocart_btn text-right">

                            <span class="main_item_price">'.$offer_price.'</span>

                            <span><a href="'.base_url().'collection/collection_watch_detail/'.$diamonds['id'].'" class="addToCartBtn">View Details</a></span>

                        </div>

                        

                        './*$this->get_single_item_name($diamonds['sku'], 'Sku').'

                        '.$this->get_single_item_name($diamonds['product_category'], 'Category').'

                        '.$this->get_single_item_name($diamonds['product_sub_category'], 'Sub Category').*/'

                    </div>    

                    

                    <div class="col-sm-12">    

                        <div class="col-sm-12">

                            '/*.$this->get_single_item_name($diamonds['sku'], 'Sku')*/.'

                        </div>

                                        

                        <div class="clear"></div>

                    </div>

                        <div class="clear"></div>

                        <!-- Modal -->

                        <div id="quickViewModal'.$diamonds['sku'].'" class="modal fade" role="dialog">

                          <div class="modal-dialog">

                        

                            <!-- Modal content-->

                            <div class="modal-content">

                              <div class="modal-header">

                                <button type="button" class="close" data-dismiss="modal">&times;</button>

                                <h4 class="modal-title">Modal Header</h4>

                              </div>

                              <div class="modal-body">

                                <p>Some text in the modal.</p>

                              </div>

                              <div class="modal-footer">

                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                              </div>

                            </div>

                        

                          </div>

                        </div>

				</div>

					'; 

					

				$make_array  = array(

						'0'	=> $make_html

					); 



		        $data[] = $make_array;	

            

        }

        

        $json_data = array(

			"draw"            => intval($params['draw']),   

			"recordsTotal"    => intval($get_toal_data),  

			"recordsFiltered" => intval($get_toal_data),

			"data"            => $data // total data array

			);



	    echo json_encode($json_data);  // send data as json format

	

        

    }



	function pre_owned_luxury_bag_diamond($page_name='') {

        $data = $this->getCommonData();

        if($page_name == ''){

            $data['diamond_page_name']          = 'Bags';

        }else{

            $data['diamond_page_name']          = $page_name;

        }



        if(isset($params['start']) AND isset($params['length'])){

			$limit 	= $params['length'];

			$offset = $params['start'];

		}else{

			$limit  = 10;

			$offset = 0;

		}

        $where_diamonds				        =  array();

		$get_diamond_list			        =  $this->Diamondmodel->getdata_any_table_limit_order_where('mall_elady_products', $where_diamonds, $limit, $offset, 'created_on');



        $data['title'] = "Bags";

        $output = $this->load->view('diamond/bag_products', $data, true);

        $this->output($output, $data, true);

        

    }



    function bag_diamond_realtime($page_name='') {

        // initilize all variable

    	$params = $columns = $totalRecords = $data = array();

    	$params = $_REQUEST;

        if(isset($params['start']) AND isset($params['length'])){

			$limit 	= $params['length'];

			$offset = $params['start'];

		}else{

			$limit  = 10;

			$offset = 0;

		}



        $where_diamonds	=  array('product_category' => 'Bags','product_price >=' => 0);

        if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){

			$amount_min	= array('ABS(product_price) >' => $_POST['amount_min']);

            $where_diamonds	= array_merge($where_diamonds, $amount_min);

        }

        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){

			if($_POST['amount_max'] == 9999){

				$amount_max	=  array('ABS(product_price) <' => 999990);

			}else{

				$amount_max	=  array('ABS(product_price) <' => $_POST['amount_max']);

			}

            $where_diamonds	= array_merge($where_diamonds, $amount_max);

        }

		if(isset($_POST)){

			foreach($_POST as $key => $value){

			    if($key !='amount_max' && $key!='amount_min'){

    				$key1 = explode('M',$key);

    				$key2 = explode('_',$key1[1]);

    				if(!empty($key1[1]) && !empty($value)){

    					 $where_diamonds =    $this->get_post_data_array_3($where_diamonds,$key);

    				}

			    }

			}

		}

        $get_toal_data		=  $this->Diamondmodel->count_any_table($where_diamonds, 'mall_elady_products');

        $get_diamond_list	=  $this->Diamondmodel->getdata_any_table_limit_order_where('mall_elady_products', $where_diamonds, $limit, $offset, 'product_price');

        foreach($get_diamond_list as $diamonds){

            $more_imgs   = '';

            if(!empty($diamonds['product_gallery_imges'])){

    			$gallery_imgs = explode(",",$diamonds['product_gallery_imges']);

    			$gal_id  = "'".$diamonds['sku']."'";

    			if(!empty($gallery_imgs)){

    				foreach($gallery_imgs as $gallery_img1){

    				    $gal_org = "'".$gallery_img1."'";

    			    	$more_imgs .= '<li><a href="javscript:void(0)" onclick="get_img('.$gal_id.','.$gal_org.')"><img src="'.$gallery_img1.'" style="width:55px;height:55px;" alt="'.$diamonds['product_name'].'" /></li></a>';

    				}

    			}

    			else{

    				$more_imgs .= '<li><a href="javscript:void(0)" onclick="get_img('.$gal_id.','.$gal_org.')"><img src="'.$diamonds['product_gallery_imges'].'" style="width:55px;height:55px;" alt="'.$diamonds['product_name'].'" /></li></a>';

    		    }

    		 }

    		 $req_item = '';

                if($diamonds['information'] != ''){ 

                	$rs_strins_labs = explode('<td class="y">',$diamonds['information']);

                	 if(!empty($rs_strins_labs)){

                		 $i1 = 0;

                		 foreach($rs_strins_labs as $rs_strins_lab_1){

                			$rs_string_2 = explode('</td>',$rs_strins_lab_1);

                			$rs_sting_1 = explode('<td class="y">'.$rs_string_2[0].'</td>        <td class="x" height="30">',$diamonds['information']);

                			if(!empty($rs_sting_1)){

                				$rs_string_1 = explode('</td>',$rs_sting_1[1]);

                				$req_out1 = $rs_string_1[0];

                				$req_item .= $this->get_single_item_name_table($req_out1,$rs_string_2[0]);

                			}

                			$i1++;

                		}

                	}

                }

                

                if($diamonds['additional_info'] != ''){ 

                	$rs_strins_labs = explode('<td class="y">',$diamonds['additional_info']);

                	 if(!empty($rs_strins_labs11)){

                		 $i1 = 0;

                		 foreach($rs_strins_labs11 as $rs_strins_lab_12){

                			$rs_string_21 = explode('</td>',$rs_strins_lab_12);

                			$rs_sting_11 = explode('<td class="y">'.$rs_string_21[0].'</td>        <td class="x" height="30">',$diamonds['additional_info']);

                			if(!empty($rs_sting_11)){

                				$rs_string_1 = explode('</td>',$rs_sting_11[1]);

                				$req_out1 = $rs_string_11[0];

                				$req_item .= $this->get_single_item_name_table($req_out1,$rs_string_21[0]);

                			}

                			$i1++;

                		}

                	}

                }

            $offer_price = $diamonds['product_price'];

            

            $make_html	= '

				<div class="diamond_result_content">

					<div class="col-sm-5 hover-jewelery-img-area" style="padding: 0px 10px 10px 15px;">

					    <a href="javascript:void(0);">

					    <img src="'.$diamonds['product_main_img'].'" alt="Bags" style="width:290px;border:solid 1px #ECECEC;" />

					    </a>

					    <div class="overlay-quick-view-show overlay-quick-view quickViewModal-'.$diamonds['id'].'">Quick View</div>

					    <div class="overlay-quick-view-show overlay-details-view"><a href="'.base_url().'collection/collection_bag_detail/'.$diamonds['id'].'">View Details</a></div>

					    <div class="overlay-quick-view-show overlay-more-details-view">

					        <h4>'.$diamonds['product_name'].'</h4>

					        <div class="hover-price">

                                <div class="popup-prices">

                                    <p class="old-price-qv" style="margin-bottom:0px;line-height: 15px;">

                                        <span class="price-label-qv">Retail Price:</span>

                                        <span class="price-qv">'.$offer_price.'</span>

                                    </p> 

                                </div>

                            </div>    

                            <b>Item Information</b>

    					    <table id="more-details-view" width="100%">

    					        <tr><td width="40%" style="color:#ff0000;font-weight:bold;

            border-right: 1px solid #c4c1bc !important;">Sku</td><td width="60%" style="color:#ff0000;font-weight:bold;">'.$diamonds['sku'].'</td></tr>

                                '.$this->get_single_item_name_table($diamonds['product_sub_category'], 'Type').$req_item.'

    					    </table>

					    </div>

					    

					    <style>

					    /**

                         * Modals ($modals)

                         */

                        .viewModal-'.$diamonds['id'].' {

                            position: absolute;

                            z-index: 10000; /* 1 */

                            top: 0;

                            left: 0;

                            visibility: hidden;

                            width: 100%;

                            height: 100%;

                        }

                        .viewModal-'.$diamonds['id'].'.is-visible {

                            visibility: visible;

                        }

                        .viewModal-'.$diamonds['id'].'.is-visible .modal-overlay {

                          opacity: 1;

                          visibility: visible;

                          transition-delay: 0s;

                        }

                        .viewModal-'.$diamonds['id'].'.is-visible .modal-transition {

                          transform: translateY(0);

                          opacity: 1;

                        }

                        #lightSlider'.$diamonds['id'].'{

                            height:350px !important;

                        }

                    </style>

                    

                        <div class="viewModal-'.$diamonds['id'].'">

                            <div class="modal-overlay modal-toggle"></div>

                            <div class="modal-wrapper modal-transition">

                              <div class="modal-header">

                                <button class="modal-close modal-close-'.$diamonds['id'].' modal-toggle">X</button>

                                <h4>'.$diamonds['product_name'].'</h4>

                              </div>

                              

                              <div class="view-diamond-modal-body">

                                <div class="view-diamond-modal-content">

                                    

                                    <div id="diamond-slider-box" class="col-sm-6" style="height: 450px;">

                                        <div id="diamond-slider-area">

                                            <ul id="lightSlider'.$diamonds['sku'].'">

                                                '.$this->get_diamond_image_slider_1($diamonds['product_main_img'],$diamonds['sku']).$more_imgs.'

                                            </ul>

                                        </div>

                                    </div>

                                    <script type="text/javascript">

                                      $(document).ready(function() {

                                        $("#lightSlider'.$diamonds['id'].'").lightSlider({

                                            gallery: true,

                                            item: 1,

                                            loop:true,

                                            slideMargin: 0

                                        });

                                      });

                                    </script>

                                    

                                    <div class="col-sm-6 pull-right">

                                        <p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;font-size:13px;">    

                                            <span class="price-label-qv">Sku:</span>

                                            <span class="new-price-qv">'.$diamonds['product_sku'].'</span>

                                            <span class="special-price-label-qv">(Savings: 41.18%)</span>

                                        </p>

                                        <p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;font-size:13px;">    

                                            <span class="price-label-qv">Retail Price:</span>

                                            <span class="new-price-qv">'.$offer_price.'</span>

                                        </p>

                                        <form id="form_'.$diamonds['id'].'" action="'.SITE_URL.'jewelleries/addtoshoppingcart/" method="">

                                            <div class="col-sm-6">

                                              <label for="qty">QUANTITY:</label>

                                              <input type="number" name="qty" id="qty" maxlength="12" value="1" title="Qty" class="input-text qty required-entry">

                                              <div class="product-options-bottom">

                                                <div class="add-to-cart-1">

                                                    <input type="hidden" name="txt_rstyle" id="txt_rstyle" value="">

                                                    <input type="hidden" name="3ez_price" value="'.$offer_price.'">

                                                    <input type="hidden" name="5ez_price" value="'.$offer_price.'">

                                                    <input type="hidden" name="main_price" value="'.$offer_price.'">

                                                    <input type="hidden" name="price" value="'.$diamonds['product_price'].'">

                                                    <input type="hidden" name="vender" value="Yadegar Diamonds">

                                                    <input type="hidden" name="url" value="'.$diamonds['product_main_img'].'">

                                                    <input type="hidden" name="prodname" value="'.$diamonds['product_name'].'">

                                                    <input type="hidden" name="diamnd_count" value="">

                                                    <input type="hidden" name="ring_shape" value="">

                                                    <input type="hidden" name="ring_carat" value="">

                                                    <input type="hidden" name="prid" id="prid" value="'.$diamonds['sku'].'">

                                                    <input type="hidden" name="stock_number" id="stock_number" value="'.$diamonds['sku'].'">

                                                    <input type="hidden" name="txt_ringtype" value="generic_ring">

                                                    <input type="hidden" name="txt_ringsize" value="">

                                                    <input type="hidden" name="txt_metal" value="Sterling Silver">

                                                    <input type="hidden" name="metals_weight" value="">

                                                    

                                                    <input type="hidden" name="vendors_name" value="Quality Gold">

                                                    <input type="hidden" name="vendor_number" value="800.354.9833">

                                                    <input type="hidden" name="table_name" value="dev_jewelries">

                                                    <input type="hidden" name="item_title" value="'.$diamonds['product_name'].'">

                                                    <input type="hidden" name="item_url" value="">

                                                    <input type="hidden" name="product_type" value="Serpentine">

                                                    

                                                    <input type="hidden" name="txt_addoption" value="diamond_agency_jewelers_collection">

                                                    <input type="hidden" name="center_stone_id" id="center_stone_id">

                                                    <input type="hidden" name="txt_qty" value="1">

                                                    

                                                    <table><tr>

                                                    <td><input type="submit" class="add_to_cart_btn_new" value="Add To Cart"></td>

                                                    <td><a href="javascript:void(0);"><input type="button" class="add_to_cart_btn_new" value="Add to wishlist"></a></td>

                                                    <td><a href="javascript:void(0);"><input type="button" class="add_to_cart_btn_new" value="More Details"></a></td>

                                                    <td><a href="mailto:"><input type="button" class="add_to_cart_btn_new" value="Email to a Friend"></a></td>

                                                    <tr></table>

                                                              

                                                </div>

                                              </div>

                                            </div>

                                        </form>

                                        

                                        <div style="display: inline-block;width:100%;"><b>Item Information</b></div>

                                        <table id="more-details-view" width="100%" style="margin-bottom:30px;">

                					        <tr><td width="40%" style="color:#ff0000;font-weight:bold;

                        border-right: 1px solid #c4c1bc !important;">Sku</td><td width="60%" style="color:#ff0000;font-weight:bold;">'.$diamonds['product_sku'].'</td></tr>

                                            '.$this->get_single_item_name_table($diamonds['product_category'], 'Type').$req_item.'

                					    </table>

                                        

                                    </div>

                                    

                                </div>

                              </div>

                            </div>

                        </div>

                      

					    <script>

					        $(document).ready(function(){

    					        $(".quickViewModal-'.$diamonds['id'].'").on("click", function(e) {

                                  e.preventDefault();

                                  $(".viewModal-'.$diamonds['id'].'").toggleClass("is-visible");

                                });

                                

                                $(".modal-close-'.$diamonds['id'].'").on("click", function(e) {

                                  e.preventDefault();

                                  $(".viewModal-'.$diamonds['id'].'").toggleClass("is-visible");

                                });

					        });    

					    </script>

					    

					</div>

                    <div class="col-sm-7 pull-right">

                        <h4>'.$diamonds['product_name'].'</h4>

                        <div class="add_tocart_btn text-right">

                            <span class="main_item_price">'.$offer_price.'</span>

                            <span><a href="'.base_url().'collection/collection_bag_detail/'.$diamonds['id'].'" class="addToCartBtn">View Details</a></span>

                        </div>

                        

                        './*$this->get_single_item_name($diamonds['sku'], 'Sku').'

                        '.$this->get_single_item_name($diamonds['product_category'], 'Category').'

                        '.$this->get_single_item_name($diamonds['product_sub_category'], 'Sub Category').*/'

                    </div>    

                    

                    <div class="col-sm-12">    

                        <div class="col-sm-12">

                            './*$this->get_single_item_name($diamonds['sku'], 'Sku').*/'

                        </div>

                                        

                        <div class="clear"></div>

                    </div>

                        <div class="clear"></div>

                        <!-- Modal -->

                        <div id="quickViewModal'.$diamonds['sku'].'" class="modal fade" role="dialog">

                          <div class="modal-dialog">

                        

                            <!-- Modal content-->

                            <div class="modal-content">

                              <div class="modal-header">

                                <button type="button" class="close" data-dismiss="modal">&times;</button>

                                <h4 class="modal-title">Modal Header</h4>

                              </div>

                              <div class="modal-body">

                                <p>Some text in the modal.</p>

                              </div>

                              <div class="modal-footer">

                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                              </div>

                            </div>

                        

                          </div>

                        </div>

				</div>

					'; 

					

				$make_array  = array(

						'0'	=> $make_html

					); 



		        $data[] = $make_array;	

            

        }

        

        $json_data = array(

			"draw"            => intval($params['draw']),   

			"recordsTotal"    => intval($get_toal_data),  

			"recordsFiltered" => intval($get_toal_data),

			"data"            => $data // total data array

		);

		echo json_encode($json_data);  // send data as json format

	}



	function getSubcategory(){

		$this->db->select('subcategory');

		$this->db->from('dev_jewelries_new');

		$this->db->where('category LIKE',$this->input->get('cName'));

		$this->db->where('is_carol',1);

		$this->db->group_by('subcategory');

        $query = $this->db->get();

		$results = $query->result();



		$catgry = strtolower(str_replace(" ","-",$this->input->get('cName')));

		$html = '';

		if(!empty($results)){

			foreach ($results as $value){

				$count = $this->getCountResult('dev_jewelries_new', 'subcategory', $value->subcategory);

				$html .= '<div class="fiter_item_row '.$catgry.' sub_filter">

					<label><span><input class="sub_category" type="checkbox" id="sub_category" value="'.$value->subcategory.'" /></span><span><b>'.$value->subcategory.'</b> ('. $count .')</span></label>

				</div>';

			}

		}else{

			$html .= '<div class="fiter_item_row '.$catgry.' sub_filter"></div>';

		}

		$data['allProducts'] = $html;



		echo json_encode($data);

	}



	function getCountResult($getTable,$fieldName,$value){

		$qfinal = "SELECT DISTINCT(stock_number) FROM ".$getTable." WHERE ".$fieldName." LIKE '".$value."'";

		$result = $this->db->query($qfinal);

		return $result->num_rows();

	}



    function quality_gold($page_name='') {

        $data = $this->getCommonData();

        if($page_name == ''){

            $data['diamond_page_name']          = 'quality-gold';

        }else{

            $data['diamond_page_name']          = $page_name;

        }



        if(isset($params['start']) AND isset($params['length'])){

			$limit 	= $params['length'];

			$offset = $params['start'];

		}else{

			$limit  = 10;

			$offset = 0;

		}



        $where_diamonds				        =  array('ABS(stock_number) >' => 0);

		$get_diamond_list			        =  $this->Diamondmodel->getdata_any_table_limit_order_where('dev_jewelries', $where_diamonds, $limit, $offset, 'price');

        $data['title'] = "Quality Gold";

        $output = $this->load->view('diamond/quality_gold', $data, true);

        $this->output($output, $data, true);

    }



    function quality_gold_realtime($page_name='') {

    	$params = $columns = $totalRecords = $data = array();

    	$params = $_REQUEST;

        if(isset($params['start']) AND isset($params['length'])){

			$limit 	= $params['length'];

			$offset = $params['start'];

		}else{

			$limit  = 10;

			$offset = 0;

		}



        $where_diamonds				=  array('ABS(price_website) >' => 0);

        $where_vendor_name		    =  array( 'vendor_name' => 'Quality Gold' );

        $where_diamonds			    = array_merge($where_diamonds, $where_vendor_name);



        //------------------------------Price-----------------------------------

		if(isset($_POST['amount_min']) && !empty($_POST['amount_min'])){

			$amount_min	= array('ABS(price_website) >' => $_POST['amount_min']);

            $where_diamonds	= array_merge($where_diamonds, $amount_min);

        }

        if(isset($_POST['amount_max']) && !empty($_POST['amount_max'])){

			if($_POST['amount_max'] == 9999){

				$amount_max	=  array('ABS(price_website) <' => 999990);

			}else{

				$amount_max	=  array('ABS(price_website) <' => $_POST['amount_max']);

			}

            $where_diamonds	= array_merge($where_diamonds, $amount_max);

        }



        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'White Gold', 'M1_Bracelets');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'White Gold', 'M1_Earrings');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'White Gold', 'M1_Chains');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'White Gold', 'M1_Necklaces');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'White Gold', 'M1_Rings');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'White Gold', 'M1_Pendants');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'White Gold', 'M1_Bangles');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'White Gold', 'M1_Anklets');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'White Gold', 'M1_Toe_Rings');

        

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Rose Gold', 'M2_Pendants');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Rose Gold', 'M2_Chains');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Rose Gold', 'M2_Bangles');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Rose Gold', 'M2_Necklaces');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Rose Gold', 'M2_Earrings');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Rose Gold', 'M2_Bracelets');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Rose Gold', 'M2_Rings');

        

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Sterling Silver', 'M3_Necklaces');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Sterling Silver', 'M3_Bracelets');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Sterling Silver', 'M3_Pendants');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Sterling Silver', 'M3_Earrings');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Sterling Silver', 'M3_Toe_Rings');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Sterling Silver', 'M3_Bangles');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Sterling Silver', 'M3_Chains');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Sterling Silver', 'M3_Rings');

        

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Yellow Gold', 'M4_Necklaces');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Yellow Gold', 'M4_Earrings');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Yellow Gold', 'M4_Chains');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Yellow Gold', 'M4_Bracelets');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Yellow Gold', 'M4_Bangles');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Yellow Gold', 'M4_Pendants');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Yellow Gold', 'M4_Anklets');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Yellow Gold', 'M4_Rings');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Yellow Gold', 'M4_Toe_Rings');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Yellow Gold', 'M4_Charms');

        

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Two-Tone Gold', 'M5_Bracelets');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Two-Tone Gold', 'M5_Earrings');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Two-Tone Gold', 'M5_Pendants');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Two-Tone Gold', 'M5_Necklaces');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Two-Tone Gold', 'M5_Rings');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Two-Tone Gold', 'M5_Toe_Rings');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Two-Tone Gold', 'M5_Bangles');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Two-Tone Gold', 'M5_Chains');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Two-Tone Gold', 'M5_Anklets');

        

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Yellow Gold & Sterling Silver', 'M6_Earrings');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Yellow Gold & Sterling Silver', 'M6_Rings');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Yellow Gold & Sterling Silver', 'M6_Bangles');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Yellow Gold & Sterling Silver', 'M6_Bracelets');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Yellow Gold & Sterling Silver', 'M6_Pendants');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Yellow Gold & Sterling Silver', 'M6_Necklaces');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Yellow Gold & Sterling Silver', 'M6_Anklets');

        

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Brass', 'M7_Bangles');

        

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Tri-Color Gold', 'M8_Anklets');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Tri-Color Gold', 'M8_Bracelets');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Tri-Color Gold', 'M8_Earrings');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Tri-Color Gold', 'M8_Pendants');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Tri-Color Gold', 'M8_Necklaces');

        

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Stainless Steel', 'M9_Bangles');

        

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'White & Rose Gold', 'M10_Rings');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'White & Rose Gold', 'M10_Necklaces');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'White & Rose Gold', 'M10_Earrings');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'White & Rose Gold', 'M10_Anklets');

        

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Rose Gold Plated Silver', 'M11_Earrings');

        $where_diamonds			    =    $this->get_post_data_array($where_diamonds, 'Rose Gold & Sterling Silver', 'M12_Bracelets');

        

        

        $get_toal_data 	            =  $this->Diamondmodel->count_any_table($where_diamonds, 'dev_jewelries');

        $get_diamond_list			=  $this->Diamondmodel->getdata_any_table_limit_order_where('dev_jewelries', $where_diamonds, $limit, $offset, 'price');

        

        

        // category => Fine bracelets = 740520211, fine chains = 740520129, fine necklace = 740520272, Fine Pendant = 740520271

        

        foreach($get_diamond_list as $diamonds){

            

            $offer_price = $diamonds['price_website']+60;

            

            if($diamonds['category'] == '740520211' OR $diamonds['category'] == '740520129' OR $diamonds['category'] == '740520272' OR $diamonds['category'] == '740520271'){

            }

            

            $make_html	= '

				<div class="diamond_result_content">

					<div class="col-sm-5 hover-jewelery-img-area" style="padding: 0px 10px 10px 15px;">

					    <a href="'.SITE_URL.'collection/collection-detail/'.$diamonds['stock_number'].'/">

					    <img src="'.SITE_URL.'images/'.$diamonds['image1'].'" alt="Fine Jewelry" style="width:290px;border:solid 1px #ECECEC;" />

					    </a>

					    <div class="overlay-quick-view-show overlay-quick-view quickViewModal-'.$diamonds['stock_number'].'">Quick View</div>

					    <div class="overlay-quick-view-show overlay-details-view"><a href="'.SITE_URL.'collection/collection-detail/'.$diamonds['stock_number'].'/">View Details</a></div>

					    <div class="overlay-quick-view-show overlay-more-details-view">

					        <h4>'.$diamonds['item_title'].'</h4>

					        <div class="hover-price">

                                <div class="popup-prices">

                                    <p class="old-price-qv" style="margin-bottom:0px;line-height: 15px;">

                                        <span class="price-label-qv">Retail Price:</span>

                                        <span class="price-qv">$'.$offer_price.'</span>

                                    </p>    

                                     <p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;">    

                                        <span class="price-label-qv">OUR PRICE:</span>

                                        <span class="new-price-qv">$'.$diamonds['price_website'].'</span>

                                        <span class="special-price-label-qv">(Savings: 41.18%)</span>

                                    </p>

                                </div>

                            </div>    

                            <b>Item Information</b>

    					    <table id="more-details-view" width="100%">

    					        <tr><td width="40%" style="color:#ff0000;font-weight:bold;

            border-right: 1px solid #c4c1bc !important;">Stock Number</td><td width="60%" style="color:#ff0000;font-weight:bold;">'.$diamonds['stock_real_number'].'</td></tr>

                                '.$this->get_single_item_name_table($diamonds['category_type'], 'Type').'

                                '.$this->get_single_item_name_table($diamonds['shape'], 'Shape').'

                                '.$this->get_single_item_name_table($diamonds['style'], 'Style').'

                                '.$this->get_single_item_name_table($diamonds['carat'], 'Carat').'

                                '.$this->get_single_item_name_table($diamonds['metal'], 'Metal').'

                                '.$this->get_single_item_name_table($diamonds['category'], 'Category').'

                                '.$this->get_single_item_name_table($diamonds['productSKU'], 'Product SKU').'

                                '.$this->get_single_item_name_table($diamonds['metal_type'], 'Metal Type').'

                                '.$this->get_single_item_name_table($diamonds['metal_color'], 'Metal Color').'

                                '.$this->get_single_item_name_table($diamonds['ring_size'], 'Size').'

                                '.$this->get_single_item_name_table($diamonds['width'], 'Width').'

                                '.$this->get_single_item_name_table($diamonds['chain_type'], 'Chain Type').'

                                '.$this->get_single_item_name_table($diamonds['clasp_type'], 'Clasp Type').'

                                '.$this->get_single_item_name_table($diamonds['RhodiumPolish'], 'Polish').'

                                '.$this->get_single_item_name_table($diamonds['clarity'], 'Clarity').'

                                '.$this->get_single_item_name_table($diamonds['setting_type'], 'Setting Type').'

    					    </table>

					    </div>

					    

					    <style>

					    /**

                         * Modals ($modals)

                         */

                        .viewModal-'.$diamonds['stock_number'].' {

                            position: absolute;

                            z-index: 10000; /* 1 */

                            top: 0;

                            left: 0;

                            visibility: hidden;

                            width: 100%;

                            height: 100%;

                        }

                        .viewModal-'.$diamonds['stock_number'].'.is-visible {

                            visibility: visible;

                        }

                        .viewModal-'.$diamonds['stock_number'].'.is-visible .modal-overlay {

                          opacity: 1;

                          visibility: visible;

                          transition-delay: 0s;

                        }

                        .viewModal-'.$diamonds['stock_number'].'.is-visible .modal-transition {

                          transform: translateY(0);

                          opacity: 1;

                        }

                        #lightSlider'.$diamonds['stock_number'].'{

                            height:350px !important;

                        }

                    </style>

                    

                        <div class="viewModal-'.$diamonds['stock_number'].'">

                            <div class="modal-overlay modal-toggle"></div>

                            <div class="modal-wrapper modal-transition">

                              <div class="modal-header">

                                <button class="modal-close modal-close-'.$diamonds['stock_number'].' modal-toggle">X</button>

                                <h4>'.$diamonds['item_title'].'</h4>

                              </div>

                              

                              <div class="view-diamond-modal-body">

                                <div class="view-diamond-modal-content">

                                    

                                    <div id="diamond-slider-box" class="col-sm-6" style="height: 450px;">

                                        <div id="diamond-slider-area">

                                            <ul id="lightSlider'.$diamonds['stock_number'].'">

                                                '.$this->get_diamond_image_qg_slider($diamonds['image1']).'

                                                '.$this->get_diamond_image_qg_slider($diamonds['image2']).'

                                                '.$this->get_diamond_image_qg_slider($diamonds['image3']).'

                                                '.$this->get_diamond_image_qg_slider($diamonds['image4']).'

                                                '.$this->get_diamond_image_qg_slider($diamonds['image5']).'

                                                '.$this->get_diamond_image_qg_slider($diamonds['image6']).'

                                            </ul>

                                        </div>

                                    </div>

                                    <script type="text/javascript">

                                      $(document).ready(function() {

                                        $("#lightSlider'.$diamonds['stock_number'].'").lightSlider({

                                            gallery: true,

                                            item: 1,

                                            loop:true,

                                            slideMargin: 0

                                        });

                                      });

                                    </script>

                                    

                                    <div class="col-sm-6 pull-right">

                                        <p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;font-size:13px;">    

                                            <span class="price-label-qv">Item Code:</span>

                                            <span class="new-price-qv">'.$diamonds['stock_real_number'].'</span>

                                            <span class="special-price-label-qv">(Savings: 41.18%)</span>

                                        </p>

                                        <p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;font-size:13px;">    

                                            <span class="price-label-qv">Retail Price:</span>

                                            <span class="new-price-qv">$'.$offer_price.'</span>

                                        </p>

                                        <p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;font-size:13px;">    

                                            <span class="price-label-qv">Our Price:</span>

                                            <span class="new-price-qv">$'.$diamonds['price_website'].'</span>

                                            <span class="special-price-label-qv">(Savings: 41.18%)</span>

                                        </p>

                                        <form id="form_'.$diamonds['stock_number'].'" action="'.SITE_URL.'jewelleries/addtoshoppingcart/" method="">

                                            <div class="col-sm-6">

                                              <label for="qty">QUANTITY:</label>

                                              <input type="number" name="qty" id="qty" maxlength="12" value="1" title="Qty" class="input-text qty required-entry">

                                              <div class="product-options-bottom">

                                                <div class="add-to-cart-1">

                                                    <input type="hidden" name="txt_rstyle" id="txt_rstyle" value="">

                                                    <input type="hidden" name="3ez_price" value="">

                                                    <input type="hidden" name="5ez_price" value="">

                                                    <input type="hidden" name="main_price" value="'.$diamonds['price_website'].'">

                                                    <input type="hidden" name="price" value="'.$diamonds['price_website'].'">

                                                    <input type="hidden" name="vender" value="Yadegar Diamonds">

                                                    <input type="hidden" name="url" value="'.$diamonds['image1'].'">

                                                    <input type="hidden" name="prodname" value="'.$diamonds['item_title'].'">

                                                    <input type="hidden" name="diamnd_count" value="">

                                                    <input type="hidden" name="ring_shape" value="">

                                                    <input type="hidden" name="ring_carat" value="">

                                                    <input type="hidden" name="prid" id="prid" value="'.$diamonds['stock_number'].'">

                                                    <input type="hidden" name="stock_number" id="stock_number" value="'.$diamonds['stock_real_number'].'">

                                                    <input type="hidden" name="txt_ringtype" value="generic_ring">

                                                    <input type="hidden" name="txt_ringsize" value="">

                                                    <input type="hidden" name="txt_metal" value="Sterling Silver">

                                                    <input type="hidden" name="metals_weight" value="">

                                                    

                                                    <input type="hidden" name="vendors_name" value="Quality Gold">

                                                    <input type="hidden" name="vendor_number" value="800.354.9833">

                                                    <input type="hidden" name="table_name" value="dev_jewelries">

                                                    <input type="hidden" name="item_title" value="'.$diamonds['item_title'].'">

                                                    <input type="hidden" name="item_url" value="'.SITE_URL.'collection/collection-detail/'.$diamonds['stock_number'].'/">

                                                    <input type="hidden" name="product_type" value="Serpentine">

                                                    

                                                    <input type="hidden" name="txt_addoption" value="diamond_agency_jewelers_collection">

                                                    <input type="hidden" name="center_stone_id" id="center_stone_id">

                                                    <input type="hidden" name="txt_qty" value="1">

                                                    

                                                    <table><tr>

                                                    <td><input type="submit" class="add_to_cart_btn_new" value="Add To Cart"></td>

                                                    <td><a href="'.SITE_URL.'account/account_wishlist/'.$diamonds['stock_number'].'/add/dev_jewelries_new"><input type="button" class="add_to_cart_btn_new" value="Add to wishlist"></a></td>

                                                    <td><a href="'.SITE_URL.'collection/collection-detail/'.$diamonds['stock_number'].'/"><input type="button" class="add_to_cart_btn_new" value="More Details"></a></td>

                                                    <td><a href="mailto:"><input type="button" class="add_to_cart_btn_new" value="Email to a Friend"></a></td>

                                                    <tr></table>

                                                              

                                                </div>

                                              </div>

                                            </div>

                                        </form>

                                        

                                        <div style="display: inline-block;width:100%;"><b>Item Information</b></div>

                                        <table id="more-details-view" width="100%" style="margin-bottom:30px;">

                					        <tr><td width="40%" style="color:#ff0000;font-weight:bold;

                        border-right: 1px solid #c4c1bc !important;">Stock Number</td><td width="60%" style="color:#ff0000;font-weight:bold;">'.$diamonds['stock_real_number'].'</td></tr>

                                            '.$this->get_single_item_name_table($diamonds['category_type'], 'Type').'

                                            '.$this->get_single_item_name_table($diamonds['shape'], 'Shape').'

                                            '.$this->get_single_item_name_table($diamonds['style'], 'Style').'

                                            '.$this->get_single_item_name_table($diamonds['carat'], 'Carat').'

                                            '.$this->get_single_item_name_table($diamonds['metal'], 'Metal').'

                                            '.$this->get_single_item_name_table($diamonds['category'], 'Category').'

                                            '.$this->get_single_item_name_table($diamonds['productSKU'], 'Product SKU').'

                                            '.$this->get_single_item_name_table($diamonds['metal_type'], 'Metal Type').'

                                            '.$this->get_single_item_name_table($diamonds['metal_color'], 'Metal Color').'

                                            '.$this->get_single_item_name_table($diamonds['ring_size'], 'Size').'

                                            '.$this->get_single_item_name_table($diamonds['width'], 'Width').'

                                            '.$this->get_single_item_name_table($diamonds['chain_type'], 'Chain Type').'

                                            '.$this->get_single_item_name_table($diamonds['clasp_type'], 'Clasp Type').'

                                            '.$this->get_single_item_name_table($diamonds['RhodiumPolish'], 'Polish').'

                                            '.$this->get_single_item_name_table($diamonds['clarity'], 'Clarity').'

                                            '.$this->get_single_item_name_table($diamonds['setting_type'], 'Setting Type').'

                					    </table>

                                        

                                    </div>

                                    

                                </div>

                              </div>

                            </div>

                        </div>

                      

					    <script>

					        $(document).ready(function(){

    					        $(".quickViewModal-'.$diamonds['stock_number'].'").on("click", function(e) {

                                  e.preventDefault();

                                  $(".viewModal-'.$diamonds['stock_number'].'").toggleClass("is-visible");

                                });

                                

                                $(".modal-close-'.$diamonds['stock_number'].'").on("click", function(e) {

                                  e.preventDefault();

                                  $(".viewModal-'.$diamonds['stock_number'].'").toggleClass("is-visible");

                                });

					        });    

					    </script>

					    

					</div>

                    <div class="col-sm-7 pull-right">

                        <h4>'.$diamonds['item_title'].'</h4>

                        <div class="add_tocart_btn text-right">

                            <span class="main_item_price">$'._nf($diamonds['price_website'], 2).'</span>

                            <span><a href="'.SITE_URL.'collection/collection-detail/'.$diamonds['stock_number'].'/" class="addToCartBtn">View Details</a></span>

                        </div>

                        

                        '.$this->get_single_item_name($diamonds['stock_real_number'], 'Stock Number').'

                        '.$this->get_single_item_name($diamonds['category_type'], 'Type').'

                        '.$this->get_single_item_name($diamonds['shape'], 'Shape').'

                    </div>    

                    

                    <div class="col-sm-12">    

                        <div class="col-sm-7">

                            '.$this->get_single_item_name($diamonds['style'], 'Style').'

                            '.$this->get_single_item_name($diamonds['carat'], 'Carat').'

                            '.$this->get_single_item_name($diamonds['metal'], 'Metal').'

                            '.$this->get_single_item_name($diamonds['category'], 'Category').'

                            '.$this->get_single_item_name($diamonds['productSKU'], 'Product SKU').'

                            '.$this->get_single_item_name($diamonds['metal_type'], 'Metal Type').'

                            '.$this->get_single_item_name($diamonds['metal_color'], 'Metal Color').'

                        </div>

                        

                        <div class="col-sm-5 pull-right">

                            '.$this->get_single_item_name($diamonds['ring_size'], 'Size').'

                            '.$this->get_single_item_name($diamonds['width'], 'Width').'

                            '.$this->get_single_item_name($diamonds['chain_type'], 'Chain Type').'

                            '.$this->get_single_item_name($diamonds['clasp_type'], 'Clasp Type').'

                            '.$this->get_single_item_name($diamonds['RhodiumPolish'], 'Polish').'

                            '.$this->get_single_item_name($diamonds['clarity'], 'Clarity').'

                            '.$this->get_single_item_name($diamonds['setting_type'], 'Setting Type').'

                        </div>

                    

                        <div class="clear"></div>

                    </div>

                        <div class="clear"></div>

                        <!-- Modal -->

                        <div id="quickViewModal'.$diamonds['stock_number'].'" class="modal fade" role="dialog">

                          <div class="modal-dialog">

                        

                            <!-- Modal content-->

                            <div class="modal-content">

                              <div class="modal-header">

                                <button type="button" class="close" data-dismiss="modal">&times;</button>

                                <h4 class="modal-title">Modal Header</h4>

                              </div>

                              <div class="modal-body">

                                <p>Some text in the modal.</p>

                              </div>

                              <div class="modal-footer">

                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                              </div>

                            </div>

                        

                          </div>

                        </div>

				</div>

					'; 

					

            

            

				$make_array  = array(

						'0'	=> $make_html

					); 



		        $data[] = $make_array;	

            

        }

        

        $json_data = array(

			"draw"            => intval($params['draw']),   

			"recordsTotal"    => intval($get_toal_data),  

			"recordsFiltered" => intval($get_toal_data),

			"data"            => $data // total data array

			);

	    echo json_encode($json_data);  // send data as json format

    }



    function get_diamond_image_qg_slider($data){

        if($data){ 

            $return_data = '<li data-thumb="'.$data.'">

				<img src="'.SITE_URL.'images/'.$data.'" alt="Fine Jewelry" />

			</li>';

        }else{

            $return_data = '';

        }



        return $return_data;

    }



	function get_diamond_image_slider($data){

        if($data AND $data != "http://www.jewelryimg.com/productimages/original/0080801.jpg"){ 

            $return_data = '<li data-thumb="'.$data.'">

				<img src="'.$data.'" alt="Fine Jewelry" />

			</li>';

        }else{

            $return_data = '';

        }



        return $return_data;

    }



	function get_diamond_image_slider_1($data,$cur_id){

        if($data AND $data != "http://www.jewelryimg.com/productimages/original/0080801.jpg"){ 

            $return_data = '<li data-thumb="'.$data.'">

				<img src="'.$data.'" alt="Fine Jewelry" id="'.$cur_id.'"/>

			</li>';

        }else{

            $return_data = '';

        }



        return $return_data;

    }



    function get_single_item_name_table($data, $title){

        if($data){ 

            $return_data = '<tr><td style="border-right: 1px solid #c4c1bc !important;">'.$title.'</td><td>'.$data.'</td></tr>';

        }else{

            $return_data = '';

        }

        

        return $return_data;

    }



    function get_post_data_array($where_diamonds, $metal, $field){

        if( isset($_POST[$field]) AND !empty($_POST[$field]) ){

        	$where_data		        = array( 'metal' => $metal, 'category' => $_POST[$field] );

        	$where_diamonds			= array_merge($where_diamonds, $where_data);

        }

        

        return $where_diamonds;

    }



	function get_post_data_array_1($where_diamonds,$field){

        

        if( isset($_POST[$field]) AND !empty($_POST[$field]) ){

        	$where_data		        = array('product_category' => $_POST[$field] );

        	$where_diamonds			= array_merge($where_diamonds, $where_data);

        }

        

        return $where_diamonds;

    }



    function get_post_data_array_3($where_diamonds,$field){

        

        if( isset($_POST[$field]) AND !empty($_POST[$field]) ){

        	$where_data		        = array('product_sub_category' => $_POST[$field] );

        	$where_diamonds			= array_merge($where_diamonds, $where_data);

        }

        

        return $where_diamonds;

    }



    function get_post_data_array_2($where_diamonds,$field){

        if( isset($_POST[$field]) AND !empty($_POST[$field]) ){

        	$where_data		        = array('gold_color' => $_POST[$field] );

        	$where_diamonds			= array_merge($where_diamonds, $where_data);

        }

        return $where_diamonds;

    }



    function get_single_item_name($data, $title){

        if($data){ 

            $return_data = '<div class="item_detail_row" style="overflow-wrap:break-word;"><div class="col-sm-6"> '.$title.' :</div><div class="col-sm-6"> '.$data.' </div><div class="clear"></div></div>';

        }else{

            $return_data = '';

        }

        

        return $return_data;

    }



	function get_color_name($color){

		if($color == '10'){

            $color_val    = 'L';

        }else if($color == '20'){

            $color_val    = 'K';

        }else if($color == '30'){

            $color_val    = 'J';

        }else if($color == '40'){

            $color_val    = 'I';

        }else if($color == '50'){

            $color_val    = 'H';

        }else if($color == '60'){

            $color_val    = 'G';

        }else if($color == '70'){

            $color_val    = 'F';

        }else if($color == '80'){

            $color_val    = 'E';

        }else if($color == '90'){

            $color_val    = 'D';

        }



        return $color_val;

    }



    function get_clarity_name($clarity){

		if($clarity == '10'){

            $clarity_val    = 'I1';

        }else if($clarity == '20'){

            $clarity_val    = 'IF';

        }else if($clarity == '30'){

            $clarity_val    = 'SI1';

        }else if($clarity == '40'){

            $clarity_val    = 'SI2';

        }else if($clarity == '50'){

            $clarity_val    = 'SI3';

        }else if($clarity == '60'){

            $clarity_val    = 'VS1';

        }else if($clarity == '70'){

            $clarity_val    = 'VS2';

        }else if($clarity == '80'){

            $clarity_val    = 'VVS1';

        }else if($clarity == '90'){

            $clarity_val    = 'VVS2';

        }else if($clarity == '100'){

            $clarity_val    = 'FL';

        }



        return $clarity_val;

    }



    function solitaires_and_halos($page_name='') {

        $data = $this->getCommonData();



        $data['diamond_page_name'] = 'solitaires-and-halos';

        if(isset($_GET['limit']) AND isset($_GET['offset'])){

			$limit 	= $_GET['limit'];

			$offset = $_GET['offset'];

		}else{

			$limit  = 1000;

			$offset = 0;

		}



        if( isset($_GET['clarity']) AND !empty($_GET['clarity']) ){

            $clarity                = $_GET['clarity'];

            if($clarity == '10'){

                $clarity_val    = 'I1';

            }else if($clarity == '20'){

                $clarity_val    = 'SI3';

            }else if($clarity == '30'){

                $clarity_val    = 'SI2';

            }else if($clarity == '40'){

                $clarity_val    = 'SI1';

            }else if($clarity == '50'){

                $clarity_val    = 'VS2';

            }else if($clarity == '60'){

                $clarity_val    = 'VS1';

            }else if($clarity == '70'){

                $clarity_val    = 'VVS2';

            }else if($clarity == '80'){

                $clarity_val    = 'VVS1';

            }else if($clarity == '90'){

                $clarity_val    = 'FL';

            }else if($clarity == '100'){

                $clarity_val    = 'IF';

            }

            $where_clarity		    = array( 'clarity' => $clarity_val);

            $where_diamonds			= array_merge($where_diamonds, $where_clarity);

        }



        if( isset($_GET['shape']) AND !empty($_GET['shape']) ){

            $where_shape		    =  array( 'shape' => $_GET['shape'] );

            $where_diamonds			= array_merge($where_diamonds, $where_shape);

        }



        if( isset($_GET['color']) AND !empty($_GET['color']) ){

            $where_color		    =  array( 'color' => $_GET['color'] );

            $where_diamonds			= array_merge($where_diamonds, $where_color);

        }



        if( isset($_GET['carat']) AND !empty($_GET['carat']) ){

            $where_color		    =  array( 'ABS(carat) >' => $_GET['carat'] );

            $where_diamonds			= array_merge($where_diamonds, $where_color);

        }



        if( isset($_GET['price']) AND !empty($_GET['price']) ){

            $where_color		    = array( 'ABS(price) >' => $_GET['price'] );

            $where_diamonds			= array_merge($where_diamonds, $where_color);

        }



        $category_ids         = array(103);

		$get_all_diamond_list       = array();

		foreach($category_ids as $category){

		    $where_diamonds			= array();

		    $get_diamond_list		= $this->Diamondmodel->getdata_any_table_limit_order_where('itshot_products', $where_diamonds, $limit, $offset, 'product_price_off'); 

		    $get_all_diamond_list	= array_merge($get_all_diamond_list, $get_diamond_list);

		}



        $data['diamonds_results'] = $get_all_diamond_list;

        $data['title'] = "Solitaires and Halos & Wedding Rings";



        $output = $this->load->view('diamond/solitaires-and-halos', $data, true);

        $this->output($output, $data, true);

        

    }



    function solitaires_and_halos_realtime($page_name='') {

    	$params = $columns = $totalRecords = $data = array();

    	$params = $_REQUEST;

        if(isset($params['start']) AND isset($params['length'])){

			$limit 	= $params['length'];

			$offset = $params['start'];

		}else{

			$limit  = 10;

			$offset = 0;

		}

		

        $where_diamonds				=  array('ABS(id) >' => 0);



        $amount_min                 = 0;

        $amount_max                 = 999990;



        if( isset($_POST['amount_min']) AND !empty($_POST['amount_min']) ){

            $amount_min		        = $_POST['amount_min'];

        }

        if( isset($_POST['amount_max']) AND !empty($_POST['amount_max']) ){

            $amount_max		        = $_POST['amount_max'];

        }

        if( isset($_POST['settings_52']) AND !empty($_POST['settings_52']) ){

            $where_data		        = array( 'main_catid' => $_POST['settings_52'] );

            $where_diamonds			= array_merge($where_diamonds, $where_data);

        }

        if( isset($_POST['settings_8']) AND !empty($_POST['settings_8']) ){

            $where_data		        = array( 'catid' => $_POST['settings_8'] );

            $where_diamonds			= array_merge($where_diamonds, $where_data);

        }

        if( isset($_POST['settings_40']) AND !empty($_POST['settings_40']) ){

            $where_data		        = array( 'main_catid' => $_POST['settings_40'] );

            $where_diamonds			= array_merge($where_diamonds, $where_data);

        }

        if( isset($_POST['settings_39']) AND !empty($_POST['settings_39']) ){

            $where_data		        = array( 'catid' => $_POST['settings_39'] );

            $where_diamonds			= array_merge($where_diamonds, $where_data);

        }

        if( isset($_POST['settings_179']) AND !empty($_POST['settings_179']) ){

            $where_data		        = array( 'main_catid' => $_POST['settings_179'] );

            $where_diamonds			= array_merge($where_diamonds, $where_data);

        }

        if( isset($_POST['settings_9']) AND !empty($_POST['settings_9']) ){

            $where_data		        = array( 'main_catid' => $_POST['settings_9'] );

            $where_diamonds			= array_merge($where_diamonds, $where_data);

        }

        if( isset($_POST['ring_size_1']) AND !empty($_POST['ring_size_1']) ){

            $where_data		        = array( 'ring_size' => $_POST['ring_size_1'] );

            $where_diamonds			= array_merge($where_diamonds, $where_data);

        }

        if( isset($_POST['ring_size_2']) AND !empty($_POST['ring_size_2']) ){

            $where_data		        = array( 'ring_size' => $_POST['ring_size_2'] );

            $where_diamonds			= array_merge($where_diamonds, $where_data);

        }

        if( isset($_POST['ring_size_3']) AND !empty($_POST['ring_size_3']) ){

            $where_data		        = array( 'ring_size' => $_POST['ring_size_3'] );

            $where_diamonds			= array_merge($where_diamonds, $where_data);

        }

        if( isset($_POST['ring_size_4']) AND !empty($_POST['ring_size_4']) ){

            $where_data		        = array( 'ring_size' => $_POST['ring_size_4'] );

            $where_diamonds			= array_merge($where_diamonds, $where_data);

        }

        if( isset($_POST['ring_size_5']) AND !empty($_POST['ring_size_5']) ){

            $where_data		        = array( 'ring_size' => $_POST['ring_size_5'] );

            $where_diamonds			= array_merge($where_diamonds, $where_data);

        }

        if( isset($_POST['ring_size_6']) AND !empty($_POST['ring_size_6']) ){

            $where_data		        = array( 'ring_size' => $_POST['ring_size_6'] );

            $where_diamonds			= array_merge($where_diamonds, $where_data);

        }

        if( isset($_POST['ring_size_7']) AND !empty($_POST['ring_size_7']) ){

            $where_data		        = array( 'ring_size' => $_POST['ring_size_7'] );

            $where_diamonds			= array_merge($where_diamonds, $where_data);

        }

        if( isset($_POST['ring_size_8']) AND !empty($_POST['ring_size_8']) ){

            $where_data		        = array( 'ring_size' => $_POST['ring_size_8'] );

            $where_diamonds			= array_merge($where_diamonds, $where_data);

        }

        if( isset($_POST['ring_size_9']) AND !empty($_POST['ring_size_9']) ){

            $where_data		        = array( 'ring_size' => $_POST['ring_size_9'] );

            $where_diamonds			= array_merge($where_diamonds, $where_data);

        }



        $get_toal_data 	            =  $this->Diamondmodel->count_any_table_distinct($where_diamonds, 'dev_us', 'style_group');

        $get_diamond_list			=  $this->Diamondmodel->getdata_any_table_limit_order_where_distinct('dev_us', $where_diamonds, $limit, $offset, 'id', 'style_group');

        foreach($get_diamond_list as $diamonds){

            $where_ItemNumber	=  array('ItemNumber' => $diamonds['name']);

            $get_images_list	=  $this->Diamondmodel->getdata_any_table_where_orderby_desc('images', $where_ItemNumber, 'id');

            $view_shapeimage    = get_image_path($get_images_list[1]->ImagePath);

            $where_productId	=  array('productId' => $diamonds['name'], 'ABS(priceRetail) >' => 100);

            $get_prices_list	=  $this->Diamondmodel->getdata_any_table_where_orderby_asc('dev_us_prices', $where_productId, 'priceRetail');

            $main_amount        = $get_prices_list['0']->priceRetail*1.7;

            if($main_amount > $amount_min AND $main_amount < $amount_max){

                $offer_price = $main_amount+60;

                $make_html	= '

    				<div class="diamond_result_content">

    					<div class="col-sm-5 hover-jewelery-img-area" style="padding: 0px 10px 10px 15px;">

    					    <a href="'.SITE_URL.'selection/engagement-ring-detail/'.$diamonds['id'].'/">

    					    <img src="'.$view_shapeimage.'" alt="Fine Jewelry" style="width:290px;border:solid 1px #ECECEC;" />

    					    </a>

    					    

    					    <div class="overlay-quick-view-show overlay-quick-view quickViewModal-'.$diamonds['id'].'">Quick View</div>

					        <div class="overlay-quick-view-show overlay-details-view"><a href="'.SITE_URL.'selection/engagement-ring-detail/'.$diamonds['id'].'/">View Details</a></div>

					        

					        <div class="overlay-quick-view-show overlay-more-details-view">

    					        <h4>'.$diamonds['name'].'</h4>

    					        <div class="hover-price">

                                    <div class="popup-prices">

                                        <p class="old-price-qv" style="margin-bottom:0px;line-height: 15px;">

                                            <span class="price-label-qv">Retail Price:</span>

                                            <span class="price-qv">$'.$offer_price.'</span>

                                        </p>    

                                         <p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;">    

                                            <span class="price-label-qv">OUR PRICE:</span>

                                            <span class="new-price-qv">$'.$main_amount.'</span>

                                            <span class="special-price-label-qv">(Savings: 41.18%)</span>

                                        </p>

                                    </div>

                                </div>    

                                <b>Item Information</b>

        					    <table id="more-details-view" width="100%">

        					        <tr><td width="40%" style="color:#ff0000;font-weight:bold; 

        					        border-right: 1px solid #c4c1bc !important;">Stock Number</td><td width="60%" style="color:#ff0000;font-weight:bold;">'.$diamonds['style_group'].'</td></tr>

                                    '.$this->get_single_item_name_table($diamonds['stone_weight'], 'Stone Weight').'

                                    '.$this->get_single_item_name_table($diamonds['supplied_stones'], 'Supplied Stones').'

                                    '.$this->get_single_item_name_table($diamonds['additional_stones'], 'Additional Stones').'

                                    '.$this->get_single_item_name_table($diamonds['top_width'], 'Top Width').'

                                    '.$this->get_single_item_name_table($diamonds['bottom_width'], 'Bottom Width').'

                                    '.$this->get_single_item_name_table($diamonds['top_height'], 'Top Height').'

                                    '.$this->get_single_item_name_table($diamonds['bottom_height'], 'Bottom Height').'

                                    '.$this->get_single_item_name_table($diamonds['ring_size'], 'Size').'

                                    '.$this->get_single_item_name_table($diamonds['product_id_set'], 'Product Set').'

                                    '.$this->get_single_item_name_table($diamonds['metal_weight_bk'], 'Metal Weight').'

                                    '.$this->get_single_item_name_table($diamonds['found_diamond'], 'Found Diamond').'

                                    '.$this->get_single_item_name_table($diamonds['Flour'], 'Flourescence').'

                                    '.$this->get_single_item_name_table($diamonds['Meas'], 'Measurements').'

                                    '.$this->get_single_item_name_table($diamonds['crown_angle'], 'Crown Angle').'

                                    '.$this->get_single_item_name_table($diamonds['pavilion_angle'], 'Pavilion Depth').'

                                    '.$this->get_single_item_name_table($diamonds['Hearts'], 'Hearts').'

        					    </table>

    					    </div>

    					    

					        <style>

        					    /**

                                 * Modals ($modals)

                                 */

                                .viewModal-'.$diamonds['id'].' {

                                    position: absolute;

                                    z-index: 10000; /* 1 */

                                    top: 0;

                                    left: 0;

                                    visibility: hidden;

                                    width: 100%;

                                    height: 100%;

                                }

                                .viewModal-'.$diamonds['id'].'.is-visible {

                                    visibility: visible;

                                }

                                .viewModal-'.$diamonds['id'].'.is-visible .modal-overlay {

                                  opacity: 1;

                                  visibility: visible;

                                  transition-delay: 0s;

                                }

                                .viewModal-'.$diamonds['id'].'.is-visible .modal-transition {

                                  transform: translateY(0);

                                  opacity: 1;

                                }

                                #lightSlider'.$diamonds['id'].'{

                                    height:350px !important;

                                }

                            </style>

                            

                            <div class="viewModal-'.$diamonds['id'].'">

                                <div class="modal-overlay modal-toggle"></div>

                                <div class="modal-wrapper modal-transition">

                                  <div class="modal-header">

                                    <button class="modal-close modal-close-'.$diamonds['id'].' modal-toggle">X</button>

                                    <h4>'.$diamonds['name'].'</h4>

                                  </div>

                                  

                                  <div class="view-diamond-modal-body">

                                    <div class="view-diamond-modal-content">

                                        

                                        <div id="diamond-slider-box" class="col-sm-6" style="height: 450px;">

                                            <div id="diamond-slider-area">

                                                <ul id="lightSlider'.$diamonds['id'].'">

                                                    '.$this->get_diamond_image_slider($view_shapeimage).'

                                                </ul>

                                            </div>

                                        </div>

                                        <script type="text/javascript">

                                          $(document).ready(function() {

                                            $("#lightSlider'.$diamonds['id'].'").lightSlider({

                                                gallery: true,

                                                item: 1,

                                                loop:true,

                                                slideMargin: 0

                                            });

                                          });

                                        </script>

                                        

                                        <div class="col-sm-6 pull-right">

                                            <p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;font-size:13px;">    

                                                <span class="price-label-qv">Item Code:</span>

                                                <span class="new-price-qv">'.$diamonds['id'].'</span>

                                                <span class="special-price-label-qv">(Savings: 41.18%)</span>

                                            </p>

                                            <p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;font-size:13px;">    

                                                <span class="price-label-qv">Retail Price:</span>

                                                <span class="new-price-qv">$'.$offer_price.'</span>

                                            </p>

                                            <p class="old-price-qv" style="margin-bottom:5px;line-height: 15px;font-size:13px;">    

                                                <span class="price-label-qv">Our Price:</span>

                                                <span class="new-price-qv">$'.$main_amount.'</span>

                                                <span class="special-price-label-qv">(Savings: 41.18%)</span>

                                            </p>

                                            <form id="form_'.$diamonds['id'].'" action="'.SITE_URL.'jewelleries/addtoshoppingcart/" method="">

                                                <div class="col-sm-6">

                                                  <label for="qty">QUANTITY:</label>

                                                  <input type="number" name="qty" id="qty" maxlength="12" value="1" title="Qty" class="input-text qty required-entry">

                                                  <div class="product-options-bottom">

                                                    <div class="add-to-cart-1">

                                                        <input type="hidden" name="txt_rstyle" id="txt_rstyle" value="">

                                                        <input type="hidden" name="3ez_price" value="">

                                                        <input type="hidden" name="5ez_price" value="">

                                                        <input type="hidden" name="main_price" value="'.$main_amount.'">

                                                        <input type="hidden" name="price" value="'.$main_amount.'">

                                                        <input type="hidden" name="vender" value="Yadegar Diamonds">

                                                        <input type="hidden" name="url" value="'.$view_shapeimage.'">

                                                        <input type="hidden" name="prodname" value="'.$diamonds['name'].'">

                                                        <input type="hidden" name="diamnd_count" value="">

                                                        <input type="hidden" name="ring_shape" value="">

                                                        <input type="hidden" name="ring_carat" value="">

                                                        <input type="hidden" name="prid" id="prid" value="'.$diamonds['id'].'">

                                                        <input type="hidden" name="stock_number" id="stock_number" value="'.$diamonds['style_group'].'">

                                                        <input type="hidden" name="txt_ringtype" value="generic_ring">

                                                        <input type="hidden" name="txt_ringsize" value="">

                                                        <input type="hidden" name="txt_metal" value="Sterling Silver">

                                                        <input type="hidden" name="metals_weight" value="">

                                                        

                                                        <input type="hidden" name="vendors_name" value="Quality Gold">

                                                        <input type="hidden" name="vendor_number" value="800.354.9833">

                                                        <input type="hidden" name="table_name" value="dev_jewelries">

                                                        <input type="hidden" name="item_title" value="'.$diamonds['name'].'">

                                                        <input type="hidden" name="item_url" value="'.SITE_URL.'selection/engagement-ring-detail/'.$diamonds['id'].'/">

                                                        <input type="hidden" name="product_type" value="Serpentine">

                                                        

                                                        <input type="hidden" name="txt_addoption" value="diamond_agency_jewelers_collection">

                                                        <input type="hidden" name="center_stone_id" id="center_stone_id">

                                                        <input type="hidden" name="txt_qty" value="1">

                                                        

                                                        <table><tr>

                                                        <td><input type="submit" class="add_to_cart_btn_new" value="Add To Cart"></td>

                                                        <td><a href="'.SITE_URL.'account/account_wishlist/'.$diamonds['id'].'/add/dev_us"><input type="button" class="add_to_cart_btn_new" value="Add to wishlist"></a></td>

                                                        <td><a href="'.SITE_URL.'selection/engagement-ring-detail/'.$diamonds['id'].'/"><input type="button" class="add_to_cart_btn_new" value="More Details"></a></td>

                                                        <td><a href="mailto:"><input type="button" class="add_to_cart_btn_new" value="Email to a Friend"></a></td>

                                                        <tr></table>

                                                                  

                                                    </div>

                                                  </div>

                                                </div>

                                            </form>

                                            

                                            <div style="display: inline-block;width:100%;"><b>Item Information</b></div>

                                            <table id="more-details-view" width="100%" style="margin-bottom:30px;">

                    					        <tr><td width="40%" style="color:#ff0000;font-weight:bold; 

                    					        border-right: 1px solid #c4c1bc !important;">Stock Number</td><td width="60%" style="color:#ff0000;font-weight:bold;">'.$diamonds['style_group'].'</td></tr>

                                                '.$this->get_single_item_name_table($diamonds['stone_weight'], 'Stone Weight').'

                                                '.$this->get_single_item_name_table($diamonds['supplied_stones'], 'Supplied Stones').'

                                                '.$this->get_single_item_name_table($diamonds['additional_stones'], 'Additional Stones').'

                                                '.$this->get_single_item_name_table($diamonds['top_width'], 'Top Width').'

                                                '.$this->get_single_item_name_table($diamonds['bottom_width'], 'Bottom Width').'

                                                '.$this->get_single_item_name_table($diamonds['top_height'], 'Top Height').'

                                                '.$this->get_single_item_name_table($diamonds['bottom_height'], 'Bottom Height').'

                                                '.$this->get_single_item_name_table($diamonds['ring_size'], 'Size').'

                                                '.$this->get_single_item_name_table($diamonds['product_id_set'], 'Product Set').'

                                                '.$this->get_single_item_name_table($diamonds['metal_weight_bk'], 'Metal Weight').'

                                                '.$this->get_single_item_name_table($diamonds['found_diamond'], 'Found Diamond').'

                                                '.$this->get_single_item_name_table($diamonds['Flour'], 'Flourescence').'

                                                '.$this->get_single_item_name_table($diamonds['Meas'], 'Measurements').'

                                                '.$this->get_single_item_name_table($diamonds['crown_angle'], 'Crown Angle').'

                                                '.$this->get_single_item_name_table($diamonds['pavilion_angle'], 'Pavilion Depth').'

                                                '.$this->get_single_item_name_table($diamonds['Hearts'], 'Hearts').'

                    					    </table>

                                            

                                        </div>

                                        

                                    </div>

                                  </div>

                                </div>

                            </div>

                          

    					    <script>

    					        $(document).ready(function(){

        					        $(".quickViewModal-'.$diamonds['id'].'").on("click", function(e) {

                                      e.preventDefault();

                                      $(".viewModal-'.$diamonds['id'].'").toggleClass("is-visible");

                                    });

                                    

                                    $(".modal-close-'.$diamonds['id'].'").on("click", function(e) {

                                      e.preventDefault();

                                      $(".viewModal-'.$diamonds['id'].'").toggleClass("is-visible");

                                    });

    					        });    

    					    </script>

    					    

    					    

					    

    					</div>

    					

    					

                        <div class="col-sm-7 pull-right">

                            <h4>'.$diamonds['name'].'</h4>

                            <div class="add_tocart_btn text-right">

                                <span class="main_item_price">$'._nf($get_prices_list['0']->priceRetail*1.7).'</span>

                                <span><a href="'.SITE_URL.'selection/engagement-ring-detail/'.$diamonds['id'].'/" class="addToCartBtn">View Details</a></span>

                            </div>

                            

                            '.$this->get_single_item_name($diamonds['style_group'], 'Stock Number').'

                            '.$this->get_single_item_name($diamonds['stone_weight'], 'Stone Weight').'

                            '.$this->get_single_item_name($diamonds['supplied_stones'], 'Supplied Stones').'

                            '.$this->get_single_item_name($diamonds['additional_stones'], 'Additional Stones').'

                        </div>    

                        

                        <div class="col-sm-12">    

                            <div class="col-sm-7">

                                '.$this->get_single_item_name($diamonds['top_width'], 'Top Width').'

                                '.$this->get_single_item_name($diamonds['bottom_width'], 'Bottom Width').'

                                '.$this->get_single_item_name($diamonds['top_height'], 'Top Height').'

                                '.$this->get_single_item_name($diamonds['bottom_height'], 'Bottom Height').'

                                '.$this->get_single_item_name($diamonds['ring_size'], 'Size').'

                                '.$this->get_single_item_name($diamonds['product_id_set'], 'Product Set').'

                            </div>

                            

                            <div class="col-sm-5 pull-right">

                                '.$this->get_single_item_name($diamonds['metal_weight_bk'], 'Metal Weight').'

                                '.$this->get_single_item_name($diamonds['found_diamond'], 'Found Diamond').'

                                '.$this->get_single_item_name($diamonds['Flour'], 'Flourescence').'

                                '.$this->get_single_item_name($diamonds['Meas'], 'Measurements').'

                                '.$this->get_single_item_name($diamonds['crown_angle'], 'Crown Angle').'

                                '.$this->get_single_item_name($diamonds['pavilion_angle'], 'Pavilion Depth').'

                                '.$this->get_single_item_name($diamonds['Hearts'], 'Hearts').'

                            </div>

                        

                            <div class="clear"></div>

                        </div>

                        <div class="clear"></div>

    				</div>

					'; 

            }		

			$make_array  = array(

					'0'	=> $make_html

				); 



	        $data[] = $make_array;	

        }   

        

        $json_data = array(

			"draw"            => intval($params['draw']),   

			"recordsTotal"    => intval($get_toal_data),  

			"recordsFiltered" => intval($get_toal_data),

			"data"            => $data

		);



	    echo json_encode($json_data);

    }



	function merge_costar_engagement_rings() {

		exit;

		$getrings =  $this->Diamondmodel->getengRingData('dev_costar_diamonds');

		foreach($getrings as $ring){

			preg_match_all('/(\d+.?\d+)/',$ring->carat_weight,$carats);

			$isinsert = $this->db->insert('dev_jewelries_new', array(

				'stock_real_number' => !empty($ring->stock_number)?$ring->stock_number:'',

				'ebayid' => '',

				'seller_id' => 0,

				'company_id' => 0,

				'price_amazon' => !empty($ring->price)?$ring->price:'',

				'price_ebay' => !empty($ring->price)?$ring->price:'',

				'price_website' => !empty($ring->price)?$ring->price:'',

				'price' => !empty($ring->price)?$ring->price:'',

				'carat' => !empty($carats[1][0])?$carats[1][0]:'',

				'carat_weight' => !empty($ring->carat_weight)?$ring->carat_weight:'',

				'shape' => !empty($ring->center_stone_shape)?$ring->center_stone_shape:'',

				'metal' => str_replace("Collection","",str_replace(",","",$ring->subcategory)),

				'finger_size' => '',

				'diamond_count' => '',

				'diamond_size' => '',

				'total_carats' => '',

				'description' => !empty($ring->desc)?$ring->desc:'',

				'description2' => !empty($ring->sdesc)?$ring->sdesc:'',

				'style' => '',

				'white_gold_price' => 0,

				'yellow_gold_price' => 0,

				'platinum_price' => 0,

				'name' => !empty($ring->stock_number)?$ring->stock_number:'',

				'ringtype' => '',

				'category' => !empty($ring->category)?$ring->category:'',

				'subcategory' => !empty($ring->subcategory)?$ring->subcategory:'',

				'subcategory2' => !empty($ring->subcategory2)?$ring->subcategory2:'',

				'metal_purity' => '',

				'item_title' => !empty($ring->stock_number)?$ring->stock_number:'',

				'vendor_name' => 'Carol',

				'vendor_sku' => 1,

				'item_sku' => !empty($ring->stock_number)?$ring->stock_number .'||'.$ring->id:'',

				'productSKU' => '',

				'quantity' => 0,

				'metal_type' => !empty($ring->metal_type)?$ring->metal_type:'',

				'metal_color' => '',

				'finish' => '',

				'category_type' => 'Gold',

				'ring_size' => '',

				'ring_style' => '',

				'available_size' => '',

				'measurements' => '',

				'weight' => '',

				'length' => '',

				'width' => '',

				'chain_type' => '',

				'back_type' => '',

				'hoop_diameter' => '',

				'chain_style' => '',

				'chain_length' => '',

				'chain_purity' => '',

				'chain_weight' => '',

				'stone' => '',

				'gemstone_type' => '',

				'image1' => !empty($ring->image1)?$ring->image1:'',

				'image2' => !empty($ring->image2)?$ring->image2:'',

				'image3' => !empty($ring->image3)?$ring->image3:'',

				'image4' => !empty($ring->image4)?$ring->image4:'',

				'image5' => !empty($ring->image5)?$ring->image5:'',

				'image6' => !empty($ring->image6)?$ring->image6:'',

				'diamond_number' => '',

				'made_in' => '',

				'quality' => !empty($ring->side_stone_quality)?$ring->side_stone_quality:'',

				'ring_model' => '',

				'heart_width' => '',

				'ring_height' => '',

				'head_dimensions' => !empty($ring->center_stone_dimension)?$ring->center_stone_dimension:'',

				'center_stone_sizes' => !empty($ring->center_stone_size)?$ring->center_stone_size:'',

				'have_img' => 'N',

				'jm_ebay_id' => '',

				'RhodiumPolish' => '',

				'clarity' => '',

				'cut' => '',

				'setting_type' => '',

				'heart_height' => '',

				'chain_metal' => '',

				'chain_width' => '',

				'item_width' => '',

				'item_height' => '',

				'color' => '',

				'date' => date('Y-m-d H:i:s'),

			));

		}

	}



	function merge_overnight_variant() {

		exit;

		$tableName = 'engagement_rings_vintage';

		$getrings =  $this->Diamondmodel->getengRingData2($tableName);

		foreach($getrings as $ring){

			$isinsert = $this->db->insert('dev_overnight_variant', array(

				'product_id' => !empty($ring->style)?preg_replace('/\s+/', '', $ring->style):'',

				'variation' => !empty($ring->variation)?$ring->variation:'',

				'retail_pricing' => !empty($ring->retail_pricing)? str_replace("$","",$ring->retail_pricing):'',

				'metal_type' => !empty($ring->metal_type)?$ring->metal_type:'',

				'metal_color' => !empty($ring->metal_color)?$ring->metal_color:'',

				'finish_level' => !empty($ring->finish_level)?$ring->finish_level:'',

				'diamond_quality' => !empty($ring->diamond_quality)?$ring->diamond_quality:'',

				'category' => !empty($ring->category)?$ring->category:'',

				'subcategory' => !empty($ring->sub_category_1)?$ring->sub_category_1:'',

				'subcategory2' => !empty($ring->sub_category_2)?$ring->sub_category_2:'',

			));

		}

		echo 'FINISHED'.$tableName;

		exit;

	}



	function merge_overnight_data() {

		exit;

		$tableName = 'engagement_rings_vintage';

		$imagePath = 'overnightmount/engagement-rings/vintage';

		$allowed_ext = array('.jpg', '.jpeg', 'gif', 'png');

		$getrings =  $this->Diamondmodel->getengRingData($tableName);

		$part2 = ''; $image = ''; $img1 = ''; $img2 = ''; $img3 = ''; $img4 = ''; $img5 = ''; $img6 = ''; $img7 = ''; $img8 = ''; $img9 = ''; $img10 = ''; $img11 = ''; $img12 = ''; $img13 = ''; $img14 = ''; $img15 = ''; $img16 = ''; $img17 = ''; $img18 = ''; $img19 = ''; $img20 = ''; $video = ''; $video1 = ''; $video2 = ''; $video3 = '';

		foreach($getrings as $ring){

			if(!empty($ring->sub_category_2) && $ring->sub_category_2 != 'Null'){

				$part2 = $ring->sub_category_2;

			}else{

				$part2 = $ring->id;

			}

			$isinsert = $this->db->insert('dev_jewelries', array(

				'ebayid' => '-2',

				'seller_id' => 0,

				'company_id' => 0,

				'category' => !empty($ring->category)?$ring->category:'',

				'subcategory' => !empty($ring->sub_category_1)?$ring->sub_category_1:'',

				'subcategory2' => !empty($ring->sub_category_2)?$ring->sub_category_2:'',

				'item_title' => !empty($ring->style)?preg_replace('/\s+/', '', $ring->style):'',

				'vendor_name' => 'Overnight Mountings',

				'vendor_sku' => '990991',

				'item_sku' => !empty($ring->style)?preg_replace('/\s+/', '', $ring->style).'||'.$part2:'',

				'price_amazon' => !empty($ring->retail_pricing)? str_replace("$","",$ring->retail_pricing):'',

				'price_ebay' => !empty($ring->retail_pricing)? str_replace("$","",$ring->retail_pricing):'',

				'price_website' => !empty($ring->retail_pricing)? str_replace("$","",$ring->retail_pricing):'',

				'category_type' => !empty($ring->category)?$ring->category:'',

				'image1' => !empty($ring->images1)?$imagePath.$ring->images1:'',

				'image2' => !empty($ring->images2)?$imagePath.$ring->images2:'',

				'image3' => !empty($ring->images3)?$imagePath.$ring->images3:'',

				'image4' => !empty($ring->images4)?$imagePath.$ring->images4:'',

				'image5' => !empty($ring->images5)?$imagePath.$ring->images5:'',

				'image6' => !empty($ring->images6)?$imagePath.$ring->images6:'',

				'metal_type' => !empty($ring->metal_type)?$ring->metal_type:'',

				'metal_color' => !empty($ring->metal_color)?$ring->metal_color:'',

				'finish' => !empty($ring->finish_level)?$ring->finish_level:'',

				'quality' => !empty($ring->diamond_quality)?$ring->diamond_quality:'',

				'total_carats' => !empty($ring->total_weight)?$ring->total_weight:'',

				'description' => !empty($ring->product_description)?$ring->product_description:'',

				'approximate_polished_dwt' => !empty($ring->approximate_polished_dwt)?$ring->approximate_polished_dwt:'',

				'components_qty_quality' => !empty($ring->components_qty_quality)?$ring->components_qty_quality:'',

				'semi_mounted' => !empty($ring->total_weight_of_diamonds)?$ring->total_weight_of_diamonds:'',

				'video1' => !empty($ring->videos1)?$ring->videos1:'',

				'video2' => !empty($ring->videos2)?$ring->videos2:'',

				'video3' => !empty($ring->videos3)?$ring->videos3:'',

				'add_date' => date('Y-m-d'),

			));



			if(in_array(strtolower(strrchr($ring->images1,'.')), $allowed_ext)){ $img1 = $ring->images1; }

			if(in_array(strtolower(strrchr($ring->images2,'.')), $allowed_ext)){ $img2 = ';'.$ring->images2; }

			if(in_array(strtolower(strrchr($ring->images3,'.')), $allowed_ext)){ $img3 = ';'.$ring->images3; }

			if(in_array(strtolower(strrchr($ring->images4,'.')), $allowed_ext)){ $img4 = ';'.$ring->images4; }

			if(in_array(strtolower(strrchr($ring->images5,'.')), $allowed_ext)){ $img5 = ';'.$ring->images5; }

			if(in_array(strtolower(strrchr($ring->images6,'.')), $allowed_ext)){ $img6 = ';'.$ring->images6; }

			if(in_array(strtolower(strrchr($ring->images7,'.')), $allowed_ext)){ $img7 = ';'.$ring->images7; }

			if(in_array(strtolower(strrchr($ring->images8,'.')), $allowed_ext)){ $img8 = ';'.$ring->images8; }

			if(in_array(strtolower(strrchr($ring->images9,'.')), $allowed_ext)){ $img9 = ';'.$ring->images9; }

			if(in_array(strtolower(strrchr($ring->images10,'.')), $allowed_ext)){ $img10 = ';'.$ring->images10; }

			if(in_array(strtolower(strrchr($ring->images11,'.')), $allowed_ext)){ $img11 = ';'.$ring->images11; }

			if(in_array(strtolower(strrchr($ring->images12,'.')), $allowed_ext)){ $img12 = ';'.$ring->images12; }

			if(in_array(strtolower(strrchr($ring->images13,'.')), $allowed_ext)){ $img13 = ';'.$ring->images13; }

			if(in_array(strtolower(strrchr($ring->images14,'.')), $allowed_ext)){ $img14 = ';'.$ring->images14; }

			if(in_array(strtolower(strrchr($ring->images15,'.')), $allowed_ext)){ $img15 = ';'.$ring->images15; }

			if(in_array(strtolower(strrchr($ring->images16,'.')), $allowed_ext)){ $img16 = ';'.$ring->images16; }

			if(in_array(strtolower(strrchr($ring->images17,'.')), $allowed_ext)){ $img17 = ';'.$ring->images17; }

			if(in_array(strtolower(strrchr($ring->images18,'.')), $allowed_ext)){ $img18 = ';'.$ring->images18; }

			if(in_array(strtolower(strrchr($ring->images19,'.')), $allowed_ext)){ $img19 = ';'.$ring->images19; }

			if(in_array(strtolower(strrchr($ring->images20,'.')), $allowed_ext)){ $img20 = ';'.$ring->images20; }

			$image = $img1.$img2.$img3.$img4.$img5.$img6.$img7.$img8.$img9.$img10.$img11.$img12.$img13.$img14.$img15.$img16.$img17.$img18.$img19.$img20;

			if(in_array(strtolower(strrchr($ring->videos1,'.')), $allowed_ext)){ $video1 = $ring->videos1; }

			if(in_array(strtolower(strrchr($ring->videos2,'.')), $allowed_ext)){ $video2 = ';'.$ring->videos2; }

			if(in_array(strtolower(strrchr($ring->videos3,'.')), $allowed_ext)){ $video3 = ';'.$ring->videos3; }

			$video = $video1.$video2.$video3;

			if($ring->sub_category_1 == '3 stone'){ $category = 'Three Stone'; }elseif($ring->sub_category_1 == 'MultiRow'){ $category = 'Multi Row'; }else{ $category = $ring->sub_category_1; }



			$isinsert = $this->db->insert('dev_engagement_rings', array(

				'category' => !empty($category)?$category:'',

				'sub_category' => !empty($ring->sub_category_2)?$ring->sub_category_2:'',

				'name' => !empty($ring->product_description)?$ring->product_description .' #'.$ring->style:'',

				'image' => $image,

				'image_path' => $imagePath,

				'video_link' => $video,

				'price' => !empty($ring->retail_pricing)? str_replace("$","",$ring->retail_pricing):'',

				'price_temp' => !empty($ring->retail_pricing)? str_replace("$","",$ring->retail_pricing):'',

				'retail_price' => !empty($ring->retail_pricing)? str_replace("$","",$ring->retail_pricing):'',

				'ring_size' => !empty($ring->ring_size)?$ring->ring_size:'',

				'description' => !empty($ring->product_description)?$ring->product_description .' #'.$ring->style:'',

				'descriptionNdetails' => !empty($ring->product_description)?$ring->product_description .' #'.$ring->style:'',

				'diamond_weight' => !empty($ring->total_weight)?$ring->total_weight:'',

				'diamond_weight_temp' => !empty($ring->total_weight)?$ring->total_weight:'',

				'stone_shape' => !empty($ring->finish_level)?$ring->finish_level:'',

				'side_stone_weight' => '',

				'metal' => !empty($ring->metal_type)?$ring->metal_type:'',

				'setting' => '',

				'item_number' => !empty($ring->style)?$ring->style:'',

				'stone' => 'Diamond',

				'stone_number' => '',

				'diamond_quality' => !empty($ring->components_qty_quality)?$ring->components_qty_quality:'',

				'clarity' => !empty($ring->components_qty_quality)?$ring->components_qty_quality:'',

				'color' => !empty($ring->metal_color)?$ring->metal_color:'',

				'status' => 1,

				'overnight_id' => !empty($ring->style)?$ring->style:'',

				'created_date' => date('Y-m-d H:i:s'),

			));



			$sql = "DELETE FROM ".$tableName." WHERE id = '". $ring->id ."'";

            $this->db->query($sql);

		}

		echo 'FINISHED'.$tableName;

		exit;

	}



	function addvideo_overnight_engagement_rings() {

		exit;

		$image = ''; $img1 = ''; $img2 = ''; $img3 = '';

		$getrings =  $this->Diamondmodel->getengRingData('dev_jewelries');

		foreach($getrings as $ring){

			if(!empty($ring->video1)){ $img1 = $ring->video1; }

			if(!empty($ring->video2)){ $img2 = ';'.$ring->video2; }

			if(!empty($ring->video3)){ $img3 = ';'.$ring->video3; }

			$image = $img1.$img2.$img3;



			$update_query = 'UPDATE dev_engagement_rings SET `video_link` = "'. $image .'" WHERE overnight_id = "'. $ring->stock_number .'"';

			$this->db->query($update_query);

		}

		exit;

	}



	function merge_Unique_Settings_engagement_rings() {

		exit;

		$imagePath = 'scrapper/imgs/'; 

		$image = '';

		$getrings =  $this->Diamondmodel->getuniqueengRingData('dev_us');

		foreach($getrings as $ring){

			print_r($ring);

			if($ring->main_catid == 8){ $category = 'Fancy Shape'; }elseif($ring->main_catid == 9){ $category = 'Semi Mount'; }elseif($ring->main_catid == 39){ $category = 'Antique'; }elseif($ring->main_catid == 40){ $category = 'Halo'; }elseif($ring->main_catid == 52){ $category = 'Solitaire'; }elseif($ring->main_catid == 179){ $category = 'Petite'; }else{ $category = ''; }



			$getcats =  $this->Diamondmodel->getuniqueCatData($ring->main_catid,$ring->catid);

			$getimges =  $this->Diamondmodel->getuniqueImgData(trim($ring->name));

			if(!empty($getimges)){

				$imgArr = array();

				foreach($getimges as $imgs){

					$imgArr[] = $imgs->ImagePath;

				}

				$image = implode(";",$imgArr);

			}

			$getprices =  $this->Diamondmodel->getuniquepriceData(trim($ring->name));

			$isinsert = $this->db->insert('dev_engagement_rings', array(

				'category' => !empty($category)?$category:'',

				'sub_category' => !empty($getcats->catname)?$getcats->catname:'',

				'name' => !empty($ring->name)?trim($ring->name):'',

				'image' => $image,

				'image_path' => $imagePath,

				'price' => !empty($getprices->price)?$getprices->price:'0.00',

				'price_temp' => !empty($getprices->price)?$getprices->price:'0.00',

				'retail_price' => !empty($getprices->priceRetail)?$getprices->priceRetail:'0.00',

				'ring_size' => !empty($ring->ring_size)?$ring->ring_size:'',

				'description' => !empty($ring->name)?trim($ring->name):'',

				'descriptionNdetails' => '',

				'diamond_weight' => '',

				'diamond_weight_temp' => '',

				'stone_shape' => '',

				'side_stone_weight' => !empty($ring->stone_weight)?str_replace(" CT.","",$ring->stone_weight):'',

				'metal' => !empty($ring->metal_weight)?$ring->metal_weight:'',

				'setting' => '',

				'item_number' => !empty($ring->name)?trim($ring->name):'',

				'stone' => 'Diamond',

				'stone_number' => '',

				'diamond_quality' => '',

				'clarity' => '',

				'status' => 1,

				'dev_us_id' => !empty($ring->id)?$ring->id:'',

				'created_date' => date('Y-m-d H:i:s'),

			));

		}

	}



    function inner_page() {

        $data = $this->getCommonData();

   

        $data ['extraheader'] = '<script src="' . config_item('base_url') . 'js/swfobject.js" type="text/javascript"></script>';

        

        reset_diamond_filters();

        

        $data['home_products'] = file_get_contents(SITE_URL . 'hdering_collections/newArrivalHomeProducts');

        

        $data['page'] = 'home';

        if (strpos($_SERVER["REQUEST_URI"], "diamonds")) {

            //$data['title'] = "Engagement Rings|Diamond|Gold Diamond|Princess|Pink|Blue|Antique Diamond Rings of Engagement";



            $data['meta_tags'] = '

<meta name="title" content="Engagement Rings|Diamond|Gold Diamond|Princess|Pink|Blue|Antique Diamond Rings of Engagement">

<meta name="ROBOTS" content="INDEX,FOLLOW">

<meta name="description" content="Discover the perfect wedding rings & diamond engagement rings for your partner and family at Hearts And Diamonds. Order online or visit us in store today!">

<meta name="abstract" content="Diamond Rings, Wholesale Diamonds, Estate Jewelry, Custom Engagement Rings, New York, Chicago, California, Boston, Las Vegas, Columbia, Montgomery">

<meta name="keywords" content="antique diamond engagement rings, White, Yellow, Pink, Blue diamond engagement rings, emerald cut rings, pave diamond rings, princess cut engagement rings

white gold rings, yellow diamond engagement rings, gold diamond engagement ring, white gold diamond engagement ring">

<meta name="author" content="Heartsanddiamonds">

<meta name="publisher" content="Heartsanddiamonds">

<meta name="copyright" content="Heartsanddiamonds">

<meta http-equiv="Reply-to" content="">

<meta name="creation_Date" content="12/12/2008">

<meta name="expires" content="">

<meta name="revisit-after" content="7 days">

';

        } else {

            //$data['title'] = " Buy Diamond Ring|Earrings|Pendant|Three Stone Ring|Online Jewellary Store|Jewellary Ring Online";

            $data['title'] = "Diamond Engagement & Wedding Rings";



            $data['meta_tags'] = '

<meta name="title" content="Diamond Engagement & Wedding Rings | Hearts And Diamonds">

<meta name="ROBOTS" content="INDEX,FOLLOW">

<meta name="description" content="Discover the perfect wedding rings & diamond engagement rings for your partner and family at Hearts And Diamonds. Order online or visit us in store today!">

<meta name="abstract" content="Diamond Rings, Wholesale Diamonds, Estate Jewelry, Custom Engagement Rings, New York, Chicago, California, Boston, Las Vegas, Columbia, Montgomery">

<meta name="keywords" content="Engagement Rings, diamond rings for women, online wedding rings, diamond rings online, diamond engagement rings online, Mens diamond Rings, Mens diamond wedding Rings, diamond wedding rings, 

diamond engagement rings, jewelry stores">

<meta name="author" content="Heartsanddiamonds">

<meta name="publisher" content="Heartsanddiamonds">

<meta name="copyright" content="Heartsanddiamonds">

<meta http-equiv="Reply-to" content="">

<meta name="creation_Date" content="12/12/2008">

<meta name="expires" content="">

<meta name="revisit-after" content="7 days">

';

        }

		

        $page = isset($_POST['page']) ? $_POST['page'] : 1;

        $sortname = isset($_POST['sortname']) ? $_POST['sortname'] : 'testimonial_id';

        $sortorder = isset($_POST['sortorder']) ? $_POST['sortorder'] : 'desc';

        $query = isset($_POST['query']) ? $_POST['query'] : '';

        $qtype = isset($_POST['qtype']) ? $_POST['qtype'] : '';



        $data['results'] = $this->Adminmodel->gettestimonials($page, 2, $sortname, $sortorder, $query, $qtype);

        $rings_cate                 = $this->category_cols_list_view(40);

        $data['ring_categoies']     = $rings_cate['cate_list_view'];



        $perpage_no = $this->input->get('per_page');

        $metal_value = ( !empty($metal_val) ? urldecode($metal_val) : '' );

        $sort_option =  ( ( isset($sort) && !empty($sort) ) ? $sort : 'ASC' );

        $config["per_page"] = ( $perpage > 0 ? $perpage : 10 );     

        $startFrom = ( $perpage_no > 0 ? ( ( $perpage_no - 1 ) * $config["per_page"] ) : 0 );





        $ringresults = $this->Catemodel->getRingsByCateory(39, $startFrom, 10, '', $metal_value, $sort_option); //print_ar($ringresults);

        

        $ring_result = $this->get_unique_ring_listing($ringresults['results']);

        

        $data['ring_listings'] = '<ul class="products-grid prduct-list first last odd">'.$ring_result['ring_listing'].'</ul>';

        

		

        //$output = $this->load->view('diamond/index', $data, true);

        //$output = $this->load->view('diamond/home_page_view', $data, true);

        $output = $this->load->view('diamond/inner_page', $data, true);

        $this->output($output, $data, true);

    }



    function getDiamondCount() {

        $tt_diamond =  $this->session->userdata('total_diamonds');

        echo _nf($tt_diamond);

    }



    ///// get rings listings view according to the category id

    function get_unique_ring_listing( $results = array()) {

        $ringlistings = '';

        

        if( count($results) == 0 ) {

            $ringlistings .= '<div>NO Ring List Found!</div>';

            

            return $ringlistings;

        }

        $total_records  = count( $results );

        $i              = 1;

        $popup_block    = '';

        

        foreach( $results as $rowrings ) {



            $ringlistings .= $this->rings_block( $rowrings );



            $i++;

        }



        $return['ring_listing'] = $ringlistings;

        

        return $return;

    }



    //// rings block

    function rings_block($rowrings=array()) {

        $ringDetail = SITE_URL . 'selection/engagement_ring_detail/' . $rowrings['ring_id'];

        $ringsImg = get_image_path($rowrings['ImagePath']);



        $priceMargin = $this->Commonmodel->inventoryPriceMargin($rowrings['catid'], UNIQUE_OPTION);

        $rowrings['priceRetail'] = $rowrings['priceRetail'] * $priceMargin;

        $retailPrice = _nf($rowrings['priceRetail'] * PRICE_PERCENT, 2);

        $ourPrice = _nf($rowrings['priceRetail'], 2);

        $rid = $rowrings['ring_id'];

        $saving_percent = calc_save_percent( $rowrings['priceRetail'] );

        $cate = $this->getCateName( $rowrings['catid'] );

        $ringTitle = $rowrings['matalType'].' '.$cate['main_cname'] . ' ' . $rowrings['stone_weight'] . ' ' . $cate['sub_cname'] . ' Style';

        //$ringTitle = $this->getRingTitle($rowrings);

        $popupLink = SITE_URL . 'selection/product_popup_detail/' . $rid . '/?keepThis=true&TB_iframe=true&width=850&height=600&modal=false';

        $results['item_thumbs'] = $this->Catemodel->getRingThumbs( $rowrings['name'] );

        $product_circle = $this->getProductThumb( $results, 'listing', $rowrings['name'], $ringTitle);

            

                

        $ringlistings = '<li>

                <div class="agile_events_top_grid"> 

                    <div class="w3_agileits_evets_text_img">

                        <a href="#" class="lsb-preview" data-lsb-group="header">

                            <div class="view view-eighth">

                                <a href="'.$ringDetail.'" title="'.$ringTitle.'">

                                    '.$product_circle['thumb_image'].'

                                </a>    

                            </div>

                        </a>

                    </div>

                    <div class="agileits_w3layouts_events_text port_info_agile">

                        <h3><br><a href="'.$ringDetail.'" title="'.$ringTitle.'"> <span>' .  $ringTitle . '</span></a></h3> 

                        <p><br>$ ' . _nf($rowrings['priceRetail'], 2) . '<p>

                    </div>

                </div>

            </li>';

            

        return $ringlistings;

    }



	///// get category name

    function getCateName( $cid=0 ) {

        $catevalue = array();



        $subparent = $this->Catemodel->getparentCateID( $cid );

        $parent_cid = $this->Catemodel->get_unique_main_cate_id( $cid );

        $catevalue['main_cname'] = $this->Catemodel->getRingCategoryName( $cid );

        $catevalue['sub_cname'] = $this->Catemodel->getRingCategoryName($subparent);        

        $catevalue['main_cid'] = $cid;

        

        $catevalue['sub_cid']  = $subparent;

        if( $cid == 40 || $subparent == 40 ) {

            $catevalue['main_cate_name'] = 'Engagement Rings';

            $catevalue['main_cate_id'] = 40;

        } else if( $cid == 57 || $subparent == 57 ) {

            $catevalue['main_cate_name'] = 'Necklace and Pendants';

            $catevalue['main_cate_id'] = 57;

        } else if( $parent_cid == 63 ) {

            $catevalue['main_cate_name'] = 'Bands';

            $catevalue['main_cate_id'] = 63;

        } else if( $parent_cid == 7 ) {

            $catevalue['main_cate_name'] = 'Engagement Rings';

            $catevalue['main_cate_id'] = 7;

        } else {

            $catevalue['main_cate_name'] = '';

            $catevalue['main_cate_id'] = 0;

        }

        $catevalue['parent_cid'] = $parent_cid;

        //print_ar($catevalue);

        

        return $catevalue;

    }



	/// get product thumb

    function getProductThumb($rowaray=array(), $popup='', $item_id='', $item_title='', $width=215, $height=215, $detail='') {

        $getRingsThumb  = '';

        $check_thumb    = array();

        $ring_title     = $this->getRingTitle( $rowaray );

        $i              = 1;

        $itemID         = trim( $item_id );

        $set_ring_thumb = '';

        $set_popup_thumb = '';

        

        if( count($rowaray['item_thumbs']) > 0 ) {

            foreach( $rowaray['item_thumbs'] as $rng_thumb ) {

                $unique_id = 'bk_'.$i.'_'.$item_id;

                $ringsThumb = get_image_path($rng_thumb['ImagePathThumb']);

                $ringsView = get_image_path($rng_thumb['ImagePath']);

                

                if( !in_array($rng_thumb['ImagePathThumb'], $check_thumb) ) {

                                

                    $active_class = ( $i == 1 ? 'active_view' : 'hide_imgbk' );

                    

                    if( empty($detail) ) { //// check unique detail page

                       $set_ring_thumb = '<img src="'.$ringsView.'" class="img-responsive" alt="'.$item_title.'" />';     

                    } else {

                        $set_ring_thumb = '<img src="'.$ringsView.'" class="img-responsive" alt="'.$item_title.'" />';

                        

                        if( $i == 1 ) {

                            $set_popup_thumb .= '<a href="'.$ringsView.'"><img src="'.SITE_URL.'img/search_plus_ic.png" alt="" width="28" /></a>';

                        } else {

                            $set_popup_thumb .= '<a href="'.$ringsView.'"></a>';

                        }

                    }

                                

                }

                        

                $check_thumb[] = $rng_thumb['ImagePathThumb'];

                            

                $i++;

            }

        } else {

         $getRingsThumb .= '';

        }

        

        $return['thumb_circle'] = $getRingsThumb;

        $return['thumb_image']  = $set_ring_thumb;

        $return['thumbs_popup'] = $set_popup_thumb;

        

        return $return;

    }



	//// get ring title

	function getRingTitle($rowring=array(), $similar='') {

		$cate   = $this->getCateName( $rowring['catid'] ); 

		if( empty($similar) ) {

			$rtitle = $rowring['matalType'].' '.$cate['main_cname'].' Cut Diamond Unique Engagement Ring '.$rowring['stone_weight'].' '.$cate['sub_cname'] .' Style';

		} else {

		  $rtitle = $rowring['matalType'].' '.$cate['main_cname'].' Cut Diamond Unique <br>Engagement Ring '.$rowring['stone_weight'].' '.$cate['sub_cname'] .' Style';

		}   

	   return $rtitle;

	}



	function category_cols_list_view($cid=0) {

        

        $ringresults = $this->Catemodel->getSubCategory($cid);

        //print_ar($ringresults);

        

        $catelist_view = '';

        $cateID = array();

        

        if( count($ringresults) > 0 ) {

            foreach( $ringresults as $rowcate ) {

                $cateImgLink = $this->unique_cate_image( $rowcate['image'] );

                //$detaiLink = SITE_URL.'selection/engagement_ring_listings/'.$rowcate['id']; <img src="'.$cateImgLink.'" alt="'.$ringTitle.'" class="img-responsive" />

                

                $detaiLink = SITE_URL.'selection/engagementrings/'.$rowcate['id'];

                $ringTitle = $rowcate['catname'] . ' Diamond Engagement Rings';

                //$cateImgLink = SITE_URL.'uploads/111_sitelg_6b95b216-059b-43de-9e23-f3f38cf5d086.jpg';

                

                $catelist_view .= '<li>

                    <div class="agile_events_top_grid">

                        <div class="w3_agileits_evets_text_img">

                            <a href="#" class="lsb-preview" data-lsb-group="header">

                                <div class="view view-eighth">

                                    <center>

                                        <a href="'.$detaiLink.'" class="img_block">

                                            <img src="'.$cateImgLink.'" alt="'.$ringTitle.'" class="img-responsive" />

                                        </a>

                                    </center>

                                    <a href="'.$detaiLink.'" class="img_block">

                                        <div class="mask">

                                            <i class="fa fa-eye" aria-hidden="true"></i>

                                        </div>

                                    </a>    

                                </div>

                            </a>

                        </div>

                        <div class="agileits_w3layouts_events_text">

                            <h3>'.$ringTitle.'</h3>

                            <p>ENGAGEMENT RINGS</p>

                        </div>

                    </div>

                </li>';



                $cateID[] = $rowcate['id'];

            }

        } else {

            $catelist_view .= 'false';

        }

        

        $catelist['cate_list_view'] = $catelist_view;

        $catelist['cateid'] = $cateID;

                

        return $catelist;

    }



    function unique_cate_image($ring_image='') {

        $cate_img_link = RINGS_IMAGE.'crone/'.$ring_image;

        if( !empty($ring_image) ) {

            $cateImgLink = ( getimagesize($cate_img_link) ? $cate_img_link : SITE_URL.'images/no_img_found.jpg' );

        } else {

            $cateImgLink = SITE_URL.'images/no_img_found.jpg';

        }

        return $cateImgLink;

    }



    function get_diamond_shape() {

        $shape = $this->session->userdata('shape');

        $shapes_list = explode(".", $shape);

        $shape_list = array_filter($shapes_list);

        

        if( is_array($shape_list) ) {

            foreach ( $shape_list as $sh ) {

                $shape_ar[] = view_shape_value($img, $sh);

            }

            $shapes_ar = array_unique($shape_ar);            

            $shape_name = implode(", ", $shapes_ar);

        } else {

            $shape_name = $shape_list;

        }

        echo $shape_name . ' Shape Diamond';

    }

    

    //// get total diamond number

    function get_total_diamond_count() {

        $total_diamond = $this->session->userdata( 'total_diamond_count');

        

        echo _nf($total_diamond) . ' Diamonds';

    }



	//// set new home page

	function homepage() {

	   $data['title'] = 'Welcome to hearts and diamond Fine Jewelry';

		

	   $this->load->view('erd/header_new', $data);

	   $this->load->view('diamond/home_page_view', $data);

	   $this->load->view('erd/footer_new', $data);

	   

	}

	

	function retailer_version() {

		$data['title'] = 'Retailer View';

		

		$this->load->view('diamond/wholsaler_view');	

	}

	

	////// diamond menu page

	function heart_arrow() {



		$data['sign_upform'] = $this->sign_upform;

		$output = $this->load->view('diamond/heart_arrowview', $data, true);

		$this->output($output, $data, true);

	}

	

	/////////////	

    function update() {

        $data = "";

        $output = $this->load->view('diamond/update', $data, true);

        $this->output($output, $data, true);

    }



    function Dlsearchdddddddddddd($details = false, $shape = '', $option = '', $ispremium = false, $settingsid = '') {

        $data = $this->getCommonData();

        $data ['title'] = 'Diamonds';

        $shapearray = array(

            'B',

            'H',

            'M',

            'AS',

            'PR',

            'P',

            'E',

            'C',

            'R',

            'O');



        if (in_array($shape, $shapearray)) {

            $this->session->set_userdata('shape', $shape);

            $this->session->set_userdata('cutmin', 0);

            $this->session->set_userdata('cutmax', 3);

        }

        if ($ispremium)

            $this->session->set_userdata('ispremium', true);

        else

            $this->session->set_userdata('ispremium', false);



        $minprice = 250; //$this->Diamondmodel->getMinPrice();

        $maxprice = 1000000; //$this->Diamondmodel->getMaxPrice();	





        switch ($option) {

            case 'tothreestone' :

				if (strpos((string) $settingsid, 'overnight-') !== 0) {
                    $this->session->set_userdata('caratmin', .5);
                    $this->session->set_userdata('caratmax', 3.50);
				}

                $minprice = (($this->session->userdata('searchminprice')) ? $this->session->userdata('searchminprice') : 250);

                $maxprice = (($this->session->userdata('searchmaxprice')) ? $this->session->userdata('searchmaxprice') : 1000000);



                $caratminmax = array(

                    'min' => $this->session->userdata('caratmin'),

                    'max' => $this->session->userdata('caratmax'));

                break;

            case 'addpendantsetings3stone' :

                $this->session->set_userdata('caratmin', .5);

                $this->session->set_userdata('caratmax', 3.50);

                $caratminmax = array(

                    'min' => 0.5,

                    'max' => '3.50');

                break;

            case 'toearring' :

                $this->session->set_userdata('caratmin', 0);

                $this->session->set_userdata('caratmax', 3.5);

                $caratminmax = array(

                    'min' => 0,

                    'max' => 3.5);

                $minprice = (($this->session->userdata('searchminprice')) ? $this->session->userdata('searchminprice') : 250);

                $maxprice = (($this->session->userdata('searchmaxprice')) ? $this->session->userdata('searchmaxprice') : 1000000);



                break;

            default :

                $caratminmax = $this->Diamondmodel->getMinMaxCaratDiamond();

                $this->session->set_userdata('caratmin', $caratminmax['min']);

                $this->session->set_userdata('caratmax', $caratminmax['max']);

                $minprice = (($this->session->userdata('searchminprice')) ? $this->session->userdata('searchminprice') : 250);

                $maxprice = (($this->session->userdata('searchmaxprice')) ? $this->session->userdata('searchmaxprice') : 1000000);

                break;

        }



        $data ['caratminmax'] = $caratminmax;

        $data ['option'] = $option;

        $data ['addoption'] = $option;

        $data ['settingsid'] = $settingsid;



        $depthminmax = $this->getDepthMinMax();

        $data ['depthmin'] = $depthminmax [0];

        $data ['depthmax'] = $depthminmax [1];



        $tableminmax = $this->getTableMinMax();

        $data ['tablemin'] = $tableminmax [0];

        $data ['tablemax'] = $tableminmax [1];





        if (strcmp($option, 'tothreestone') === 0) {

            $minpricepercrt = .5;

            $maxpricepercrt = 3.5; //$this->Diamondmodel->getMaxPricePerCarat ();

        } else {

            $minpricepercrt = $this->Diamondmodel->getMinPricePerCaratDiamond();

            $maxpricepercrt = $this->Diamondmodel->getMaxPricePerCaratDiamond();

        }

        $data ['totaldiamond'] = $this->Diamondmodel->getCountDiamondBomi($minprice, $maxprice);



        if (isset($_POST ['resumesearch'])) {

            $details = true;

        }



        if ($details == 'true') {



            /* $minprice =  $this->Diamondmodel->getMinPrice();

              $maxprice =  $this->Diamondmodel->getMaxPrice();



              $minpricepercrt =  $this->Diamondmodel->getMinPricePerCarat();

              $maxpricepercrt =  $this->Diamondmodel->getMaxPricePerCarat(); */



            if (isset($_POST ['searchdiamonds'])) {



                $this->session->set_userdata('searchminprice', $minprice);

                $this->session->set_userdata('searchmaxprice', $maxprice);



                $array_items = array(

                    'depthmin' => '',

                    'depthmax' => '',

                    'tablemin' => '',

                    'tablemax' => '',

                    'cutmin' => '',

                    'cutmax' => '',

                    'colormin' => '',

                    'colormax' => '',

                    'fluromin' => '',

                    'fluromax' => '',

                    'polismin' => '',

                    'polismax' => '',

                    'symmetmin' => '',

                    'symmetmax' => '',

                    'pricePerCaratmin' => '',

                    'pricePerCaratmax' => '',

                    'claritymin' => '',

                    'claritymax' => '',

                    'mydiamond' => '',

                    'ispremium' => false);

                $this->session->unset_userdata($array_items);

            }



            $minprice = ($this->session->userdata('searchminprice') && ($this->session->userdata('searchminprice') > $minprice) && ($this->session->userdata('searchminprice') < $maxprice)) ? ($this->session->userdata('searchminprice')) : $minprice;

            $maxprice = ($this->session->userdata('searchmaxprice') && ($this->session->userdata('searchmaxprice') < $maxprice) && ($this->session->userdata('searchmaxprice') > $minprice)) ? ($this->session->userdata('searchmaxprice')) : $maxprice;



            $minpricepercrt = ($this->session->userdata('caratmin') && ($this->session->userdata('caratmin') > $minpricepercrt) && ($this->session->userdata('caratmin') < $maxpricepercrt)) ? ($this->session->userdata('caratmin')) : $minpricepercrt;

            $maxpricepercrt = ($this->session->userdata('caratmax') && ($this->session->userdata('caratmax') < $maxpricepercrt) && ($this->session->userdata('caratmax') > $minpricepercrt)) ? ($this->session->userdata('caratmax')) : $maxpricepercrt;



            $data ['minprice'] = $minprice;

            $data ['maxprice'] = $maxprice;

            $data ['minpricepercrt'] = $minpricepercrt;

            $data ['maxpricepercrt'] = $maxpricepercrt;

        } else {



            /* $minprice =  $this->Diamondmodel->getMinPrice();

              $maxprice =  $this->Diamondmodel->getMaxPrice(); */

            $data ['minprice'] = $minprice;

            $data ['maxprice'] = $maxprice;

            /* $data['totaldiamond'] = $this->Diamondmodel->getCountDiamond($minprice,$maxprice); */



            $lastsearchMin = $this->session->userdata('searchminprice');

            $lastsearchMax = $this->session->userdata('searchmaxprice');

            $this->session->set_userdata('lastsearchMin', $lastsearchMin);

            $this->session->set_userdata('lastsearchMax', $lastsearchMax);



            $data ['lastminpr'] = ($lastsearchMin == '') ? $data ['minprice'] : $lastsearchMin;

            $data ['lastmaxpr'] = ($lastsearchMax == '') ? $data ['maxprice'] : $lastsearchMax;



            $data ['diashape'] = $this->session->userdata('shape');

            $data ['shapename'] = $this->getShapeName($data ['diashape']);

        }







        $url = '';

        if ($option != '' && $settingsid != '') {

            $url = config_item('base_url') . "index.php/diamonds/getsearchresultBomi/" . $option . "/" . $settingsid;

        } elseif ($option != '') {

            $url = config_item('base_url') . "index.php/diamonds/getsearchresultBomi/" . $option;

        } else {

            $url = config_item('base_url') . "index.php/diamonds/getsearchresultBomi";

        }



        //echo $url;





        if ($details && $details == 'true') {



            $data ['onloadextraheader'] = "

			$('body').append('<div id=\"slideblocker\">&nbsp;</div>');

			$(\"#chkD\").click(function(){

											alert(\"test\");		

													

										couplemodifyresult('colormin', parseInt($('this').val()),'colormax', parseInt($('this').val()));

														 

														 });





			

			$('#pricerange').slider({ steps: 100, range: true, minValue : 1,slide :function(e,ui) { 

			if($('#pricerange').slider('value',0) <= 30) {

				val = ($('#pricerange').slider('value',0)*25+(" . $minprice . "));

				$('#pricerange1').val(val);

			}

			else if($('#pricerange').slider('value',0) > 30 && $('#pricerange').slider('value',0) <= 50) {

				val = ($('#pricerange').slider('value',0)*75+(" . $minprice . "));

     			$('#pricerange1').val(val);

			}

			else if($('#pricerange').slider('value',0) > 50 && $('#pricerange').slider('value',0) <= 70) {

				val = ($('#pricerange').slider('value',0)*250+(" . $minprice . "));

				$('#pricerange1').val(val);

			}

			else if($('#pricerange').slider('value',0) > 70 && $('#pricerange').slider('value',0) <= 80) {																																                val = ($('#pricerange').slider('value',0)*1000+(" . $minprice . "));

				$('#pricerange1').val(val);

			}

			else if($('#pricerange').slider('value',0) > 80 && $('#pricerange').slider('value',0) <= 90) {

				val = ($('#pricerange').slider('value',0)*10000+(" . $minprice . "));

	 			$('#pricerange1').val(val);

   		    }

			else if($('#pricerange').slider('value',0) > 90 && $('#pricerange').slider('value',0) < 98) {

				val = ($('#pricerange').slider('value',0)*20000+(" . $minprice . "));

				$('#pricerange1').val(val);

			}

			else {

				$('#pricerange1').val(" . $minprice . ");

			}

								 									 																						            // pricerange2

	 									 																if($('#pricerange').slider('value',1) <= 30 && $('#pricerange').slider('value',1) >1)

									 									 																{

									 									 																	val = ((-1)*$('#pricerange').slider('value',1)*25+(" . $maxprice . "));

									 									 																	$('#pricerange2').val(val);

									 									 																}

									 									 																else if($('#pricerange').slider('value',1) > 30 && $('#pricerange').slider('value',1) <= 50)

									 									 																{

									 									 																	val = ((-1)*$('#pricerange').slider('value',1)*75+(" . $maxprice . "));

									 									 																	$('#pricerange2').val(val);

									 									 																}

									 									 																else if($('#pricerange').slider('value',1) > 50 && $('#pricerange').slider('value',1) <= 70)

									 									 																{

									 									 																	val = ((-1)*$('#pricerange').slider('value',1)*250+(" . $maxprice . "));

									 									 																	$('#pricerange2').val(val);

									 									 																}

									 									 																else if($('#pricerange').slider('value',1) > 70 && $('#pricerange').slider('value',1) <= 80)

									 									 																{

									 									 																	val = ((-1)*$('#pricerange').slider('value',1)*1000+(" . $maxprice . "));

									 									 																	$('#pricerange2').val(val);

									 									 																}

									 									 																else if($('#pricerange').slider('value',1) > 80 && $('#pricerange').slider('value',1) <= 90)

									 									 																{

									 									 																	val = ((-1)*$('#pricerange').slider('value',1)*10000+(" . $maxprice . "));

									 									 																	$('#pricerange2').val(val);

									 									 																}

									 									 																else if($('#pricerange').slider('value',1) > 90 && $('#pricerange').slider('value',1) < 98)

									 									 																{

									 									 																	val = ((-1)*$('#pricerange').slider('value',1)*20000+(" . $maxprice . "));

									 									 																	$('#pricerange2').val(val);

									 									 																}

									 									 																else if($('#pricerange').slider('value',1)==1)

									 									 																{

									 									 																	$('#pricerange2').val(" . $minprice . ");

									 									 																}

									 									 																else

									 									 																{

									 									 																	$('#pricerange2').val(" . $maxprice . ");

									 									 																}





																																	},



								 									 																change: function(e,ui) { 

								 									 																	

								 									 																	

																																		

								 									 																	//modifyresult('searchminprice',parseInt($('#pricerange1').val()));



								 									 																	//modifyresult('searchmaxprice',parseInt($('#pricerange2').val()));



								 									 																	//searchdiamonds();







								 									 																	globalsortname = 'price';

								 									 																	couplemodifyresult('searchminprice',parseInt($('#pricerange1').val()),'searchmaxprice',parseInt($('#pricerange2').val())); 	

															} });

					 									$('#depth').slider({ min:4000,max:9000, range: true, slide : function(e,ui) { 

							 									 																	$('#depthmin').val((parseInt($('#depth').slider('value', 0)))/100);

								 									 																$('#depthmax').val(parseInt($('#depth').slider('value', 1))/100);

					 									}, change: function(e,ui) { 

							 									 																	$('#depthmin').val((parseInt($('#depth').slider('value', 0)))/100);

								 									 																$('#depthmax').val(parseInt($('#depth').slider('value', 1))/100);

								 									 																	//modifyresult('depthmin',parseInt($('#depthmin').val()));

								 									 																	//modifyresult('depthmax',parseInt($('#depthmax').val()));

								 									 																	//searchdiamonds();

								 									 																	couplemodifyresult('depthmin',parseInt($('#depthmin').val()),'depthmax',parseInt($('#depthmax').val()));

					 									 } });

					 									 

					 									 $('#tablerange').slider({  min:4800,max:9000, range: true, slide : function(e,ui) { $('#tablemin').val((parseInt($('#tablerange').slider('value', 0)))/100);

								 									 																$('#tablemax').val(parseInt($('#tablerange').slider('value', 1))/100);

								 									 																},change: function(e,ui) { 

							 									 																	$('#tablemin').val((parseInt($('#tablerange').slider('value', 0)))/100);

								 									 																$('#tablemax').val(parseInt($('#tablerange').slider('value', 1))/100);

								 									 																	//modifyresult('tablemin',parseInt($('#tablemin').val()));

								 									 																	//modifyresult('tablemax',parseInt($('#tablemax').val()));

								 									 																	//searchdiamonds();

								 									 																	couplemodifyresult('tablemin',parseInt($('#valuemin').val()),'tablemax',parseInt($('#tablemax').val()));

					 									 } });

														 

					 									 

										 	 $('#carat').slider({ steps: " . ceil($caratminmax['max'] * 1000) . ", min:0, max:" . ceil($caratminmax['max'] * 100) . ", range: true, slide : function(e,ui) { value = $('#caratmin').val($('#carat').slider('value', 0)/100);

										 						 																$('#caratmax').val($('#carat').slider('value', 1)/100);

										 						 																}, change: function(e,ui) { 

										 					 																	$('#caratmin').val($('#carat').slider('value', 0)/100);

										 						 																$('#caratmax').val($('#carat').slider('value', 1)/100);

										 						 																	//modifyresult('caratmin', ($('#caratmin').val()));

										 						 																	//modifyresult('caratmax', ($('#caratmax').val()));

										 						 																	//searchdiamonds();

										 						 																	globalsortname = 'carat';

										 						 																	couplemodifyresult('caratmin', ($('#caratmin').val()),'caratmax', ($('#caratmax').val()));									

																																	 } });	

					 									 

					 									 $('#cut').slider({ steps: 3, range: true, slide : function(e,ui) { $('#cutmin').val((parseInt(($('#cut').slider('value', 0)))* ((3)/100)));

								 									 																$('#cutmax').val((parseInt(($('#cut').slider('value', 1)))* ((3)/100)));

								 									 																}, change: function(e,ui) { 

							 									 																	$('#cutmin').val((parseInt(($('#cut').slider('value', 0)))* ((3)/100)));

								 									 																$('#cutmax').val((parseInt(($('#cut').slider('value', 1)))* ((3)/100)));

								 									 																	//modifyresult('cutmin',($('#cutmin').val()));

								 									 																	//modifyresult('cutmax',($('#cutmax').val()));

								 									 																	//searchdiamonds();

								 									 																	globalsortname = 'cut';

								 									 																	couplemodifyresult('cutmin',($('#cutmin').val()),'cutmax',($('#cutmax').val()));

					 									 } });

														 

					 								

														 

			 $('#color').slider({ steps: 8, range: true,minValue: 0, maxValue: 8,  slide : function(e,ui) { $('#colormin').val(parseInt(parseInt($('#color').slider('value', 0))*(0.08)));

								 									 																$('#colormax').val((parseInt((($('#color').slider('value', 1)))* ((8)/100))));

								 									 																 },change: function(e,ui) { 

							 									 																	$('#colormin').val(parseInt(parseInt($('#color').slider('value', 0))*(0.08)));

								 									 																$('#colormax').val((parseInt((($('#color').slider('value', 1)))* ((8)/100))));

								 									 																	//modifyresult('colormin', parseInt($('#colormin').val()));

								 									 																	//modifyresult('colormax', parseInt($('#colormax').val()));

								 									 																	//searchdiamonds();

								 									 																	globalsortname = 'color';

								 									 																	couplemodifyresult('colormin', parseInt($('#colormin').val()),'colormax', parseInt($('#colormax').val()));

					 									 } });

														 

					 									 

					 									 $('#clarity').slider({ steps: 7, range: true,minValue: 0, maxValue: 7, slide : function(e,ui) { $('#claritymin').val(parseInt(parseInt($('#clarity').slider('value', 0))*(0.08)));

								 									 																$('#claritymax').val((parseInt((($('#clarity').slider('value', 1)))* ((8)/100))));

								 									 																}, change: function(e,ui) { 

							 									 																	$('#claritymin').val(parseInt(parseInt($('#clarity').slider('value', 0))*(0.08)));

								 									 																$('#claritymax').val((parseInt((($('#clarity').slider('value', 1)))* ((8)/100))));

								 									 																	//modifyresult('claritymin', parseInt($('#claritymin').val()));

								 									 																	//modifyresult('claritymax', parseInt($('#claritymax').val()));

								 									 																	//searchdiamonds();

								 									 																	globalsortname = 'clarity';

								 									 																	couplemodifyresult('claritymin', parseInt($('#claritymin').val()),'claritymax', parseInt($('#claritymax').val()));

					 									 } });

					 									 

					 									 					 									 

					 									 $('#fluro').slider({ steps: 5, range: true, slide : function(e,ui) { $('#fluromin').val((parseInt(($('#fluro').slider('value', 0)))* ((5)/100)));

								 									 																$('#fluromax').val((parseInt(($('#fluro').slider('value', 1)))* ((5)/100)));

								 									 																}, change: function(e,ui) { 

							 									 																	$('#fluromin').val((parseInt(($('#fluro').slider('value', 0)))* ((5)/100)));

								 									 																$('#fluromax').val((parseInt(($('#fluro').slider('value', 1)))* ((5)/100)));

								 									 																	//modifyresult('fluromin', parseInt($('#fluromin').val()));

								 									 																	//modifyresult('fluromax', parseInt($('#fluromax').val()));

		  									 																							//searchdiamonds();

		  									 																							couplemodifyresult('fluromin', parseInt($('#fluromin').val()),'fluromax', parseInt($('#fluromax').val()));

					 									 } });

					 									 

					 									  $('#polis').slider({ steps: 4, range: true, slide : function(e,ui) { $('#polismin').val((parseInt(($('#polis').slider('value', 0)))* ((4)/100)));

								 									 																$('#polismax').val((parseInt(($('#polis').slider('value', 1)))* ((4)/100)));

								 									 																}, change: function(e,ui) { 

							 									 																	$('#polismin').val((parseInt(($('#polis').slider('value', 0)))* ((4)/100)));

								 									 																$('#polismax').val((parseInt(($('#polis').slider('value', 1)))* ((4)/100)));

								 									 																	//modifyresult('polismin', parseInt($('#polismin').val()));

								 									 																	//modifyresult('polismax', parseInt($('#polismax').val()));

								 									 																	//searchdiamonds();

								 									 																	couplemodifyresult('polismin', parseInt($('#polismin').val()),'polismax', parseInt($('#polismax').val()));

					 									 } });

					 									 

					 									 $('#symmet').slider({ steps: 4, range: true, slide : function(e,ui) { $('#symmetmin').val((parseInt(($('#symmet').slider('value', 0)))* ((4)/100)));

								 									 																$('#symmetmax').val((parseInt(($('#symmet').slider('value', 1)))* ((4)/100)));

								 									 																}, change: function(e,ui) { 

							 									 																	$('#symmetmin').val((parseInt(($('#symmet').slider('value', 0)))* ((4)/100)));

								 									 																$('#symmetmax').val((parseInt(($('#symmet').slider('value', 1)))* ((4)/100)));

								 									 																	//modifyresult('symmetmin', parseInt($('#symmetmin').val()));

								 									 																	//modifyresult('symmetmax', parseInt($('#symmetmax').val()));

								 									 																	//searchdiamonds();

								 									 																	couplemodifyresult('symmetmin', parseInt($('#symmetmin').val()),'symmetmax', parseInt($('#symmetmax').val()));

					 									 } });

					 									 

					 									 $('#pricePerCaratRange').slider({ steps: 100, range: true, minValue : 1, slide : function(e,ui) { $('#pricePerCaratmin').val((parseInt($('#pricePerCaratRange').slider('value', 0)))* ((" . $maxpricepercrt . "-" . $minpricepercrt . ")/100));

								 									 																$('#pricePerCaratmax').val(parseInt($('#pricePerCaratRange').slider('value', 1)) * ((" . $maxpricepercrt . "-" . $minpricepercrt . ")/100));

								 									 																}, change: function(e,ui) { 

																																	$('#pricePerCaratmin').val((parseInt($('#pricePerCaratRange').slider('value', 0)))* ((" . $maxpricepercrt . "-" . $minpricepercrt . ")/100));

								 									 																$('#pricePerCaratmax').val(parseInt($('#pricePerCaratRange').slider('value', 1)) * ((" . $maxpricepercrt . "-" . $minpricepercrt . ")/100));

								 									 																	//modifyresult('pricePerCaratmin',parseInt($('#pricePerCaratmin').val()));

								 									 																	//modifyresult('pricePerCaratmax',parseInt($('#pricePerCaratmax').val()));

								 									 																	//searchdiamonds();

								 									 																	couplemodifyresult('pricePerCaratmin',parseInt($('#pricePerCaratmin').val()),'pricePerCaratmax',parseInt($('#pricePerCaratmax').val()));

														 } });

					 									 

					 									 

					 									 

														$(\"#searchresult\").flexigrid

																	(

																	{   	 							

																	url: '" . $url . "',

																	dataType: 'json',

																	colModel : [

																		{display: 'Lot', name : 'lot', width : 110, sortable : false, align: 'left'},

																		{display: 'Shape', name : 'shape', width : 70, sortable : true, align: 'center'},

																		{display: 'Carat', name : 'carat', width : 55, sortable : true, align: 'center'},

																		{display: 'Color', name : 'color', width : 55, sortable : true, align: 'center'},

																		{display: 'Clarity', name : 'clarity', width : 55, sortable : true, align: 'center'},

																		{display: 'Price', name : 'price', width : 90, sortable : true, align: 'center'},

																		

																		{display: 'Ratio', name : 'ratio', width : 30, sortable : true, align: 'center'},

																		{display: 'Cut', name : 'cut', width : 70, sortable : true, align: 'center'},																		

																		{display: 'Depth', name : 'Depth', width : 45, sortable : true, align: 'center',hide: true},

																		{display: 'Polish', name : 'Polish', width : 45, sortable : true, align: 'center',hide: true},

																		{display: 'Table%', name : 'TablePercent', width : 45, sortable : true, align: 'center',hide: true},

																		{display: 'Flurosence', name : 'Flour', width : 50, sortable : true, align: 'center',hide: true},

																		{display: 'Culet', name : 'Culet', width : 45, sortable : true, align: 'center'},

																		{display: 'Cert', name : 'Cert', width : 45, sortable : true, align: 'center'},

																		{display: 'Symmetry', name : 'Sym', width : 40, sortable : false, align: 'center',hide: true},

																		{display: 'Price/Carat', name : 'pricepercrt', width : 50, sortable : false, align: 'center',hide: true}

																		],

																	 		

																	sortname: \"price\",

																	sortorder: \"asc\",

																	usepager: true,

																	title: '<h1 class=\"pageheader\">Diamonds Search Result</h1>',

																	useRp: true,

																	rp: 25,

																	showTableToggleBtn: false,

																	striped:false,

																	width: 770,

																	height: \"auto\"

																	}

																	);

														 

																$(\".flexigrid .bDiv\").height(418);

																$(\".flexigrid .nDiv\").height(418);

																$(\".flexigrid .hGrip\").height(418);			

														 

														 ";



            $data ['extraheader'] = '';

            $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/jquery.ui.js" type="text/javascript"></script>';

            $data ['extraheader'] .= '<script src="' . config_item('base_url') . 'third_party/flexigrid/flexigrid.js"></script>';

            $data ['extraheader'] .= '<link type="text/css" href="' . config_item('base_url') . 'third_party/flexigrid/css/flexigrid/flexigrid.css" rel="stylesheet" /> ';



            $data ['bodyonload'] = 'initialize()';

            $data ['bodyonunload'] = 'GUnload()';

            $data ['usetips'] = true;

            $data['title'] = "diamond anniversary band|diamond bridal sets|diamond solitaire pendant| blue diamond jewelry";

            $data['meta_tags'] = '

	<meta name="title" content="diamond anniversary band|diamond bridal sets|diamond solitaire pendant| blue diamond jewelry">

	<meta name="ROBOTS" content="INDEX,FOLLOW">

	<meta name="description" content="Buy online fair trade diamond, loose gia diamond, wholesale certified diamonds, 

diamond anniversary band, diamond bridal sets, diamond solitaire pendant, blue diamond jewelry. Purchase discounted rate diamond anniversary band, diamond bridal sets, diamond solitaire pendant,  blue diamond jewelry">

	<meta name="abstract" content="Diamond Rings, Wholesale Diamonds, Estate Jewelry, Custom Engagement Rings, New York, Chicago, California, Boston, Las Vegas, Columbia, Montgomery">

	<meta name="keywords" content="fair trade diamond, loose gia diamond, wholesale certified diamonds, 

diamond anniversary band, diamond bridal sets, diamond solitaire pendant, blue diamond jewelry. Purchase discounted rate diamond anniversary band, diamond bridal sets, diamond solitaire pendant,  blue diamond jewelry">

	<meta name="author" content="Heartsanddiamonds">

	<meta name="publisher" content="Heartsanddiamonds">

	<meta name="copyright" content="Heartsanddiamonds">

	<meta http-equiv="Reply-to" content="">

	<meta name="creation_Date" content="12/12/2008">

	<meta name="expires" content="">

	<meta name="revisit-after" content="7 days">

	';

	    $data['radomprodects'] = $this->Jewelleriesmodel->getrandomproduct($settingsid);//for random product display on right

            $output = $this->load->view('diamond/bomiadvancesearch-new', $data, true);

            $this->output($output, $data, false, false);

        } else {

            $data['title'] = "diamond anniversary band|diamond bridal sets|diamond solitaire pendant| blue diamond jewelry";

            $data['meta_tags'] = '

	<meta name="title" content="diamond anniversary band|diamond bridal sets|diamond solitaire pendant| blue diamond jewelry">

	<meta name="ROBOTS" content="INDEX,FOLLOW">

	<meta name="description" content="Buy online fair trade diamond, loose gia diamond, wholesale certified diamonds, 

diamond anniversary band, diamond bridal sets, diamond solitaire pendant, blue diamond jewelry. Purchase discounted rate diamond anniversary band, diamond bridal sets, diamond solitaire pendant,  blue diamond jewelry">

	<meta name="abstract" content="Diamond Rings, Wholesale Diamonds, Estate Jewelry, Custom Engagement Rings, New York, Chicago, California, Boston, Las Vegas, Columbia, Montgomery">

	<meta name="keywords" content="fair trade diamond, loose gia diamond, wholesale certified diamonds, 

diamond anniversary band, diamond bridal sets, diamond solitaire pendant, blue diamond jewelry. Purchase discounted rate diamond anniversary band, diamond bridal sets, diamond solitaire pendant,  blue diamond jewelry">

	<meta name="author" content="Heartsanddiamonds">

	<meta name="publisher" content="Heartsanddiamonds">

	<meta name="copyright" content="Heartsanddiamonds">

	<meta http-equiv="Reply-to" content="">

	<meta name="creation_Date" content="12/12/2008">

	<meta name="expires" content="">

	<meta name="revisit-after" content="7 days">

	';



            $output = $this->load->view('diamond/bomisearch', $data, true);

            $this->output($output, $data);

        }

    }
	private $papillonGrid = false;

	private function builderLengthWidthRatio($row) {
		$ratio = isset($row['ratio']) ? trim((string) $row['ratio']) : '';
		if (is_numeric($ratio) && (float) $ratio > 0) return $ratio;

		$length = isset($row['length']) ? (float) $row['length'] : 0;
		$width = isset($row['width']) ? (float) $row['width'] : 0;
		if (($length <= 0 || $width <= 0) && !empty($row['Meas']) &&
			preg_match('/^\s*(\d+(?:\.\d+)?)\s*[xX×]\s*(\d+(?:\.\d+)?)/u', (string) $row['Meas'], $matches)) {
			$length = (float) $matches[1];
			$width = (float) $matches[2];
		}
		if ($length <= 0 || $width <= 0) return '';
		return number_format(max($length, $width) / min($length, $width), 2, '.', '');
	}

	function getsearchresult($addoption = '', $settingsid = '') {
		$this->papillonGrid = true; // js/papillon.js grid: columns come in its own order
		return $this->getsearchresultBomi($addoption, $settingsid);
	}




    function getsearchresultBomi($addoption = '', $settingsid = '') {
        $page = isset($_POST ['page']) ? (int)$_POST ['page'] : 1;
        $rp = isset($_POST ['rp']) ? (int)$_POST ['rp'] : 15;
        // Formatted JSON is not cached here: the key could not include the session-held
        // filters, so one visitor's (or an earlier empty) result was served to everyone.
        // Diamondmodel::getSearchBomi caches the query with the filters in its key.

        $sortname = isset($_POST ['sortname']) ? $_POST ['sortname'] : 'price';
        $sortorder = isset($_POST ['sortorder']) ? $_POST ['sortorder'] : 'desc';
        $query = isset($_POST ['query']) ? $_POST ['query'] : '';
        $qtype = isset($_POST ['qtype']) ? $_POST ['qtype'] : 'title';





        $results = $this->Diamondmodel->getSearchBomi($page, $rp, $sortname, $sortorder, $query, $qtype, '', $addoption);

        /* echo '<pre>';

          print_r($results);

          echo '</pre>'; */        header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
        header("Last-Modified: " . gmdate("D, d M Y H:i:s") . "GMT");
        header("Cache-Control: no-cache, must-revalidate");
        header("Pragma: no-cache");
        header("Content-type: application/json");

        $output_json = array(
            'page' => $page,
            'sortname' => 'carat',
            'total' => $results['count'],
            'rows' => array()
        );

        if (strcmp($addoption, 'toearring') === 0) {
            foreach ($results ['result'] as $row) {
                // Map the pre-fetched match data from the JOIN query
                $row2 = array(
                    'lot' => $row['lot2'],
                    'carat' => $row['carat2'],
                    'color' => $row['color2'],
                    'clarity' => $row['clarity2'],
                    'price' => $row['price2'],
                    'ratio' => $row['ratio2'],
                    'cut' => $row['cut2'],
                    'Depth' => $row['Depth2'],
                    'Polish' => $row['Polish2'],
                    'TablePercent' => $row['TablePercent2'],
                    'Flour' => $row['Flour2'],
                    'Culet' => $row['Culet2'],
                    'Cert' => $row['Cert2'],
                    'Sym' => $row['Sym2'],
                    'pricepercrt' => $row['pricepercrt2'],
                    'certimage' => $row['certimage2'],
                    'length' => $row['length2'],
                    'width' => $row['width2']
                );

                $shape = $this->getShape($row['shape']);
                $settingsid = ($settingsid != '') ? $settingsid : 'false';

                $cell = array();
                $detailClick = strcmp($addoption, 'toearring') === 0
                    ? "return viewEarringPairDetails('" . addslashes($row['lot']) . "','" . addslashes($row2['lot']) . "','" . addslashes($settingsid) . "','toearring')"
                    : "viewDiamondDetails('" . addslashes($row['lot']) . "','" . addslashes($addoption) . "','" . addslashes($settingsid) . "','" . addslashes($row2['lot']) . "'); return false";
                $cell[] = '<input type=\'checkbox\' name=\'products[]\' value=\'' . $row['lot'] . '\'><a href="#vdiamond_detail" onclick="' . htmlspecialchars($detailClick, ENT_QUOTES, 'UTF-8') . '" >View Details</a>';
                $cell[] = $shape;
                $cell[] = ($row['carat'] + $row2['carat']);
                $cell[] = $row['color'] . '<br>' . $row2['color'];
                $cell[] = $row['clarity'] . '<br>' . $row2['clarity'];
                $cell[] = '$' . number_format((float) $row['price'] + (float) $row2['price'], 0); // price of the pair
                $cell[] = $this->builderLengthWidthRatio($row) . '<br>' . $this->builderLengthWidthRatio($row2);
                $cell[] = $row['cut'] . '<br>' . $row2['cut'];
                $cell[] = $row['Depth'] . '<br>' . $row2['Depth'];
                $cell[] = $row['Polish'] . '<br>' . $row2['Polish'];
                $cell[] = $row['TablePercent'] . '<br>' . $row2['TablePercent'];
                $cell[] = $row['Flour'] . '<br>' . $row2['Flour'];
                $cell[] = $row['Culet'] . '<br>' . $row2['Culet'];

                $cimage = trim($row['certimage']);
                $cimage2 = trim($row2['certimage']);

                if (isset($cimage) && $cimage != '') {
                    $c = '<a class="blue" onclick="viewChart(\'' . $row['lot'] . '\')" href="#" >' . $row['Cert'] . '</a>';
                } else {
                    $c = $row['Cert'];
                }

                if (isset($cimage2) && $cimage2 != '') {
                    $c2 = '<a class="blue" onclick="viewChart(\'' . $row2['lot'] . '\')" href="#" >' . $row2['Cert'] . '</a>';
                } else {
                    $c2 = $row2['Cert'];
                }

                $cell[] = $c . '<br>' . $c2;
                $cell[] = $row['Sym'] . '<br>' . $row2['Sym'];
                $cell[] = $row['pricepercrt'] . '<br>' . $row2['pricepercrt'];
                $cell[] = '';

                if ($this->papillonGrid) {
                    // Lot, Shape, Carat, Color, Clarity, Ratio, Cut, Cert, Polish, Sym, Depth, Table, Fluor, $/crt, Price, View, Stock, Atlas ID
                    // the checkbox stays in the narrow Lot column; the "View Details" link goes in the View column
                    $lotParts = preg_split('/(?=<a )/i', (string) $cell[0], 2);
                    $lotBox = $lotParts[0];
                    $viewLink = isset($lotParts[1]) ? str_replace('>View Details<', '>View<', $lotParts[1]) : '';
                    $viewLink = str_replace('>View<', ' aria-label="View diamond pair details"><svg aria-hidden="true" width="18" height="12" viewBox="0 0 24 16" fill="none"><path d="M1 8s4-7 11-7 11 7 11 7-4 7-11 7S1 8 1 8Z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="8" r="3" fill="currentColor"/></svg><span class="sr-only">View</span><', $viewLink);
                    $cell = array($lotBox, $cell[1], $cell[2], $cell[3], $cell[4], $cell[6], $cell[7], $cell[13], $cell[9], $cell[14],
                        $cell[8], $cell[10], $cell[11], $cell[15], $cell[5], $viewLink, '', '');
                }
                $output_json['rows'][] = array(
                    'lot' => $row['lot'],
                    'cell' => $cell
                );
            }
        } else {
            foreach ($results['result'] as $row) {
                $shape = '';
                switch ($row['shape']) {
                    case 'B': $shape = 'Round'; break;
                    case 'PR': $shape = 'Princess'; break;
                    case 'R': $shape = 'Radiant'; break;
                    case 'E': $shape = 'Emerald'; break;
                    case 'AS': $shape = 'Ascher'; break;
                    case 'O': $shape = 'Oval'; break;
                    case 'M': $shape = 'Marquise'; break;
                    case 'P': $shape = 'Pear shape'; break;
                    case 'H': $shape = 'Heart'; break;
                    case 'C': $shape = 'Cushion'; break;
                    default: $shape = $row['shape']; break;
                }

                $settingsid = ($settingsid != '') ? $settingsid : 'false';

                $cell = array();
                $cell[] = '<input type=\'checkbox\' name=\'products[]\' value=\'' . $row['lot'] . '\'><a href="#vdiamond_detail" onclick="return viewDiamondDetails(\'' . $row['lot'] . '\',\'' . $addoption . '\',\'' . addslashes($settingsid) . '\')" >View Details</a>';
                $cell[] = $shape;
                $cell[] = $row['carat'];
                $cell[] = $row['color'];
                $cell[] = $row['clarity'];
                $cell[] = '$' . number_format((float) $row['price'], 0);
                $cell[] = $this->builderLengthWidthRatio($row);
                $cutGrade = trim((string)$row['cut']);
                if (preg_match('/^(?:N\\/A|NA|NONE|NULL|0|-)$/i', $cutGrade)) $cutGrade = '';
                $cell[] = $cutGrade !== ''
                    ? htmlspecialchars($cutGrade, ENT_QUOTES, 'UTF-8')
                    : '<span title="The supplier did not provide a Cut value">N/A</span>';
                $cell[] = $row['Depth'];
                $cell[] = $row['Polish'];
                $cell[] = $row['TablePercent'];
                $cell[] = $row['Flour'];
                $cell[] = $row['Culet'];

                $cimage = trim($row['certimage']);
                if (isset($cimage) && $cimage != '') {
                    $c = '<a class="blue" onclick="viewChart(\'' . $row['lot'] . '\')" href="#" >' . $row['Cert'] . '</a>';
                } else {
                    $c = $row['Cert'];
                }

                $cell[] = $c;
                $cell[] = $row['Sym'];
                $cell[] = $row['pricepercrt'];
                $cell[] = '';

                if ($this->papillonGrid) {
                    // Lot, Shape, Carat, Color, Clarity, Ratio, Cut, Cert, Polish, Sym, Depth, Table, Fluor, $/crt, Price, View, Stock, Atlas ID
                    // the checkbox stays in the narrow Lot column; the "View Details" link goes in the View column
                    $lotParts = preg_split('/(?=<a )/i', (string) $cell[0], 2);
                    $lotBox = $lotParts[0];
                    $viewLink = isset($lotParts[1]) ? str_replace('>View Details<', '>View<', $lotParts[1]) : '';
                    if ($addoption === 'addpendantsetings') {
                        $viewLink = str_replace('>View<', ' aria-label="View diamond details"><svg aria-hidden="true" width="18" height="12" viewBox="0 0 24 16" fill="none"><path d="M1 8s4-7 11-7 11 7 11 7-4 7-11 7S1 8 1 8Z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="8" r="3" fill="currentColor"/></svg><span class="sr-only">View</span><', $viewLink);
                    }
                    if ($addoption === 'tothreestone' && strpos((string) $settingsid, 'overnight-') === 0) {
                        $viewLink = str_replace('>View<', ' aria-label="View diamond details"><svg aria-hidden="true" width="18" height="12" viewBox="0 0 24 16" fill="none"><path d="M1 8s4-7 11-7 11 7 11 7-4 7-11 7S1 8 1 8Z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="8" r="3" fill="currentColor"/></svg><span class="sr-only">View</span><', $viewLink);
                        foreach (array(3, 4, 6, 7, 9, 14, 11) as $specIndex) {
                            if (trim((string) $cell[$specIndex]) === '') $cell[$specIndex] = '<span title="Not supplied by diamond source">&mdash;</span>';
                        }
                    }
                    $cell = array($lotBox, $cell[1], $cell[2], $cell[3], $cell[4], $cell[6], $cell[7], $cell[13], $cell[9], $cell[14],
                        $cell[8], $cell[10], $cell[11], $cell[15], $cell[5], $viewLink, '', '');
                }
                $output_json['rows'][] = array(
                    'lot' => $row['lot'],
                    'cell' => $cell
                );
            }
        }

        $final_json = json_encode($output_json);
        echo $final_json;
    }



    private function getCommonData($banner = '') {

        $data = array();

        $data = $this->Commonmodel->getPageCommonData();



        return $data;

    }



    function get_fancy($color){

        $all_pro = $this->Commonmodel->select_where('*','dev_index',array('Fancy_Color'=>$color));

        print $all_pro; exit;

    }

    function output($layout = null, $data = array(), $isleft = false, $isright = true) {

        $data ['loginlink'] = $this->User->loginhtml();

        $output = $this->load->view($this->config->item('template') . 'head', $data, true);

        $output .= $this->load->view($this->config->item('template') . 'header', $data, true);

        if ($isleft)

            $output .= $this->load->view($this->config->item('template') . 'left', $data, true);

        $output .= $layout;

        if ($isright)

            $output .= $this->load->view($this->config->item('template') . 'right', $data, true);

        $output .= $this->load->view($this->config->item('template') . 'footer', $data, true);

        $this->output->set_output($output);

		//$this->output->cache(120);

    }
    
    function updated_output($layout = null, $data = array(), $isleft = false, $isright = true) {

        $data ['loginlink'] = $this->User->loginhtml();

        $output = $this->load->view('cover_pages/include/head', $data, true);

        $output .= $this->load->view('cover_pages/include/header', $data, true);

        if ($isleft)

            $output .= $this->load->view($this->config->item('template') . 'left', $data, true);

        $output .= $layout;

        if ($isright)

            $output .= $this->load->view($this->config->item('template') . 'right', $data, true);

        $output .= $this->load->view('cover_pages/include/footer', $data, true);

        $this->output->set_output($output);

		//$this->output->cache(120);

    }



    private function getShapeName($shapelist) {

        $shapename = '';

        $shapestr = '';

        if (($this->session->userdata('shape'))) {



            $shapes = $this->session->userdata('shape');

            $shapelist = explode('.', $shapes);

			if (isset($shapelist) && !empty($shapelist)) {

                foreach ($shapelist as $val) {

                    if ($val != '') {

                        switch ($val) {

                            case 'B' :

                                $shapename = 'Round';

                                break;

                            case 'PR' :

                                $shapename = 'Princess';

                                break;

                            case 'R' :

                                $shapename = 'Radiant';

                                break;

                            case 'E' :

                                $shapename = 'Emerald';

                                break;

                            case 'AS' :

                                $shapename = 'Ascher';

                                break;

                            case 'O' :

                                $shapename = 'Oval';

                                break;

                            case 'M' :

                                $shapename = 'Marquise';

                                break;

                            case 'P' :

                                $shapename = 'Pear shape';

                                break;

                            case 'H' :

                                $shapename = 'Heart';

                                break;

                            case 'C' :

                                $shapename = 'Cushion';

                                break;

                            default :

                                $shapename = '';

                                break;

                        }

                        $shapestr .= $shapename . ", ";

                    }

                }

                $shapestr = substr($shapestr, 0, (strlen($shapestr) - 2));

            }

        }

        return $shapestr;

    }



    function getDepthMinMax($shapelist = '') {

        $shapemax = '';

        $shapemin = '';

        $min = 100;

        $max = 0;

        if (($this->session->userdata('shape'))) {



            $shapes = $this->session->userdata('shape');

            $shapelist = explode('.', $shapes);



            if (isset($shapelist) && !empty($shapelist)) {

                foreach ($shapelist as $val) {

                    if ($val != '') {

                        switch ($val) {

                            case 'B' :

                                $shapemin = '56.5';

                                $shapemax = '67';

                                break;

                            case 'PR' :

                                $shapemin = '55';

                                $shapemax = '86';

                                break;

                            case 'R' :

                                $shapemin = '55';

                                $shapemax = '86';

                                break;

                            case 'E' :

                                $shapemin = '54';

                                $shapemax = '79';

                                break;

                            case 'AS' :

                                $shapemin = '54';

                                $shapemax = '79';

                                break;

                            case 'O' :

                                $shapemin = '50';

                                $shapemax = '74';

                                break;

                            case 'M' :

                                $shapemin = '50';

                                $shapemax = '74';

                                break;

                            case 'P' :

                                $shapemin = '50';

                                $shapemax = '74';

                                break;

                            case 'H' :

                                $shapemin = '45';

                                $shapemax = '65';

                                break;

                            case 'C' :

                                $shapemin = '54';

                                $shapemax = '73';

                                break;

                            default :

                                $shapemin = '10';

                                $shapemax = '100';

                                break;

                        }

                        if ($shapemin < $min)

                            $min = $shapemin;

                        if ($shapemax > $max)

                            $max = $shapemax;

                    }

                }

            } else {

                $min = '10';

                $max = '100';

            }

        } else {

            $min = '10';

            $max = '100';

        }

        return array(

            $min,

            $max);

    }



    function getTableMinMax($shapelist = '') {

        $shapemax = '';

        $shapemin = '';

        $min = 100;

        $max = 0;

        if (($this->session->userdata('shape'))) {



            $shapes = $this->session->userdata('shape');

            $shapelist = explode('.', $shapes);

			if (isset($shapelist) && !empty($shapelist)) {

                foreach ($shapelist as $val) {

                    if ($val != '') {

                        switch ($val) {

                            case 'B' :

                                $shapemin = '50';

                                $shapemax = '67';

                                break;

                            case 'PR' :

                                $shapemin = '51';

                                $shapemax = '89';

                                break;

                            case 'R' :

                                $shapemin = '51';

                                $shapemax = '89';

                                break;

                            case 'E' :

                                $shapemin = '51';

                                $shapemax = '79';

                                break;

                            case 'AS' :

                                $shapemin = '51';

                                $shapemax = '79';

                                break;

                            case 'O' :

                                $shapemin = '50';

                                $shapemax = '71';

                                break;

                            case 'M' :

                                $shapemin = '50';

                                $shapemax = '71';

                                break;

                            case 'P' :

                                $shapemin = '50';

                                $shapemax = '71';

                                break;

                            case 'H' :

                                $shapemin = '51';

                                $shapemax = '70';

                                break;

                            case 'C' :

                                $shapemin = '49';

                                $shapemax = '71';

                                break;

                            default :

                                $shapemin = '10';

                                $shapemax = '100';

                                break;

                        }

                        if ($shapemin < $min)

                            $min = $shapemin;

                        if ($shapemax > $max)

                            $max = $shapemax;

                    }

                }

            } else {

                $min = '10';

                $max = '100';

            }

        } else {

            $min = '10';

            $max = '100';

        }

        return array(

            $min,

            $max);

    }

    

    function getMinMaxVal($dbcols='price', $addoption='') {

        if( $dbcols == 'price' ) 

        {

            $minsField = "floor(min(price))";

            $maxsField = "ceil(max($dbcols))";

        } 

        elseif( $dbcols == 'carat' ) 

        {

            $minsField = "min(carat)";

            $maxsField = "max(carat)";

        } 

        else 

        {

           $minsField = "floor(min($dbcols))";

           $maxsField = "ceil(max($dbcols))";

        }

        $mc = $this->session->userdata('caratmin');

        

       $query = "SELECT $minsField mins, $maxsField maxs FROM dev_index WHERE price <> 0 AND fcolor_value = '' AND shape in ('PR','AS','E','R','O','M','P','H','B','C','CMB', '') AND cut in ('G','VG','EX','ID', '') AND color in ('D','E','F','G','H','I','J','K','L', '') AND clarity in ('IF','FL','VVS1','VVS2','VS1','VS2','SI1','SI2','SI3','I1', '') AND Flour in ('N','F','M','S','VS', '') AND Polish IN ('ID','EX','VG','G','F', '') AND Sym in ('ID','EX','VG','G','F', '')";

       $pairedOptions = array('tothree_stone', 'addpendantsetings_3stone', 'toearring');

       

       // $option is the adoption/build context passed into getMinMaxVal()
       if( $mc > 0 &&  $option != 'toearring' ) {

           $minCarat = ( in_array($option, $pairedOptions) ? $mc / 2 : $mc );

           $query .= " AND carat >= '{$minCarat}'";

       }

        $sql = $this->db->query($query);

        $result = $sql->result_array();

        return $result[0];

    }



	function search($details = false, $shape = '', $option = '', $ispremium = true, $settingsid = '') {
		$includedSidesForSetting = false;
		if ($option === 'tothreestone' && strpos((string)$settingsid, 'overnight-') === 0) {
			$this->load->model('Ringbuildermodel');
			$selectedSetting = $this->Ringbuildermodel->getByOvernightId((int)substr((string)$settingsid, strlen('overnight-')));
			$includedSidesForSetting = $selectedSetting ? $this->Ringbuildermodel->includedSideDiamonds($selectedSetting) : false;
			$this->session->set_userdata('three_stone_included_sides', $includedSidesForSetting ?: array());
			$this->session->set_userdata('ringID', $settingsid);
		}
		// Pendant builders should open the usable diamond finder directly. The
		// legacy "false" landing view has no results and leaves a large ad gap.
		if ($option === 'addpendantsetings' && $details === 'false') {
			$details = 'true';
		}
		if ($option === 'tothreestone' && strpos((string) $settingsid, 'overnight-') === 0) {
			$ringFields = $this->session->userdata('rqring_fields');
			$selectedShape = $includedSidesForSetting && !empty($includedSidesForSetting['shape'])
				? $includedSidesForSetting['shape'] : $this->session->userdata('three_stone_selected_shape');
			if (!$selectedShape && is_array($ringFields) && !empty($ringFields['rings_shape'])) $selectedShape = $ringFields['rings_shape'];
			$shapeCodes = array('round'=>'B','princess'=>'PR','cushion'=>'C','radiant'=>'R','emerald'=>'E','pear'=>'P','oval'=>'O','asscher'=>'AS','marquise'=>'M','heart'=>'H');
			$shapeKey = strtolower(trim((string) $selectedShape));
			if (isset($shapeCodes[$shapeKey])) $shape = $shapeCodes[$shapeKey];
		}

		$this->session->unset_userdata('diamonds_type');

		$this->session->set_userdata('claritymax', 9);

		if( $details === 'signature_diamonds' ) {

            $details = 'true';

            $this->session->set_userdata('diamonds_type', 'signature_diamonds');

        }



        $diamnd_search = check_empty($this->input->post('diamnd_search', true), '');

        if( !empty($diamnd_search) ) {

            $this->session->set_userdata('diamnd_search', $diamnd_search);

        } else {

            $this->session->unset_userdata('diamnd_search');

        }        



		$this->session->unset_userdata('setfancy_colr');

		if( strcmp( 'tothreestone', $option ) !== 0 ) {

			$this->session->unset_userdata('length');

			$this->session->unset_userdata('width');

			$this->session->unset_userdata('carat');

		}



		$backs_page = $this->session->userdata('backs_page');

		if( empty($shape) && empty($backs_page) ) {

			$this->resetDiamondFilter('search');

		}

        $data = $this->getCommonData();

        $this->session->unset_userdata('clarity_list');

        $this->session->unset_userdata('colrs_valist');

        $this->session->unset_userdata('advanced_search');

        $carat_min = $this->session->userdata('caratmin');

        $carat_max = $this->session->userdata('caratmax');

        $mins_price = $this->session->userdata('searchminprice');

        $maxs_price = $this->session->userdata('searchmaxprice');

        $cuts_min = round($this->session->userdata('cutmin'));

        $cuts_max = round($this->session->userdata('cutmax'));

        $colrs_min = $this->session->userdata('colormin');

        $colrs_max = $this->session->userdata('colormax');

        $clarity_min = $this->session->userdata('claritymin');

        $clarity_max = $this->session->userdata('claritymax');

        $pairedOptions = array('tothree_stone', 'addpendantsetings_3stone', 'toearring');



        $depthCol = $this->getMinMaxVal('Depth', $option);

        $caratCol = $this->getMinMaxVal('carat', $option);

        $priceCol = $this->getMinMaxVal('price', $option);

        $tablePrce = $this->getMinMaxVal('TablePercent', $option);

        $data['min_depth'] = 49;

        $data['max_depth'] = 89;

        $data['min_carat'] = ($option === 'tothreestone' && strpos((string) $settingsid, 'overnight-') === 0)
            ? 1.00 : (!empty($caratCol['mins']) ? $caratCol['mins'] : 0.07 );

        $data['max_carat'] = 15; //$caratCol['maxs']; //80;

        $data['min_table'] = (!empty($tablePrce['mins']) ? $tablePrce['mins'] : 0 );

        $data['max_table'] = (!empty($tablePrce['maxs']) ? $tablePrce['maxs'] : 83 );

        $data['minm_price']  = 150; //$priceCol['mins'];

        $data['maxim_price'] = 999999; //1000000; //$priceCol['maxs'];

        $adoptionSet = array('toearring','addpendantsetings_3stone', 'tothree_stone');

        $ringcarat = $this->session->userdata('ringcarat');

        if( $option == 'toearring' ) {

            $data['carat_mstart'] = 0.36;

        } elseif( $option == 'tothreestone' ) {

            $data['carat_mstart'] = ( $ringcarat > 0 ? $ringcarat : 0.36 );
			if ($includedSidesForSetting && $includedSidesForSetting['center_min'] !== null) $data['carat_mstart'] = $includedSidesForSetting['center_min'];

        } elseif(in_array ($option, $adoptionSet) ) {

            $data['carat_mstart'] = 0.46;

        } else {

            $data['carat_mstart'] = ( !empty($carat_min) ? $carat_min : $caratCol['mins'] );

        }        

        $data['carat_mend']  = $includedSidesForSetting && $includedSidesForSetting['center_max'] !== null
            ? $includedSidesForSetting['center_max'] : ( !empty($carat_max) ? $carat_max : $caratCol['maxs'] );
        $data['included_side_diamonds'] = $includedSidesForSetting;

        $price_start = ( !empty($mins_price) ? $mins_price : $priceCol['mins'] );

        if( in_array ($option, $adoptionSet) ) { /// 3 stone rings paired seting

            $data['price_start'] = $priceCol['mins'];

        } elseif( in_array($option, $pairedOptions) ) {

            $data['price_start'] = $price_start / 3;

        } else {

            $data['price_start'] = $price_start;

        }

        $data['price_start'] = 150;

        $data['price_end']   = 1000000;
		if ($option === 'tothreestone' && strpos((string) $settingsid, 'overnight-') === 0) {
			$data['price_start'] = $mins_price !== false && is_numeric($mins_price) ? max(150, min(1000000, (float) $mins_price)) : 150;
			$data['price_end'] = $maxs_price !== false && is_numeric($maxs_price) ? max($data['price_start'], min(1000000, (float) $maxs_price)) : 1000000;
		}

        $data['cut_start']   = ( !empty($cuts_min) ? $cuts_min : 0 );

        $data['cut_end']     = ( !empty($cuts_max) ? $cuts_max : 3 );

        $data['color_start'] = ( !empty($colrs_min) ? $colrs_min : 0 );

        $data['color_end']   = ( !empty($colrs_max) ? $colrs_max : 8 );

        $data['clarity_start'] = ( !empty($clarity_min) ? $clarity_min : 0 );

        $data['clarity_end']   = ( !empty($clarity_max) ? $clarity_max : 9 );

        $data['grid_pageno']   = $this->session->userdata('grid_pageno');

        $data['shape_value'] = $shape;

        $data ['diamonds_shape'] = view_shape_value($diamondimg, $shape);

        $data ['details_search'] = ( $details == 'false' ? '' : 'true' );

        $data ['title'] = 'Diamonds';

		$data ['dm_shape'] = ( $shape == 'SG' ? 'checked' : '' );

		$data ['rd_checked'] = ( $shape == 'B' ? 'checked' : '' );

		$data['signup_form'] = $this->sign_upform;

		$pendant3Stone = str_replace('_', '', $option);

		$curr_urlink = current_url();

		$stepNo = ( $settingsid == '' ? 2 : 3);

		$data['pendanType'] = $this->session->userdata('pendant_option');

		//// pendant link

		$arpendant_link = array('addpendantsetings','addpendantsetings3stone','tothreestone');

		$sidestone_option = array('toearring','tothree_stone','addpendantsetings_3stone');

		$url_position = strpos($curr_urlink, 'inner_Diamonds_10');

		$curent_link = ( ( $url_position === false ) ? $curr_urlink : '' );

		

		$setingID = ( is_numeric($settingsid) ? $settingsid : 'HELLO' );

		

		if( is_numeric($settingsid) ) {

			//echo 'true';

			if(in_array($option, $sidestone_option )) {

				$this->session->set_userdata('sidestone_diamond',$curr_urlink);

			}

			if(in_array($option, $arpendant_link )) {

				$this->session->set_userdata('change_diamond',$curr_urlink);

			}

		}

		$options_ar = array('addpendantsetings_3stone', 'addpendantsetings3stone');

		$tothre_stone = array('tothreestone', 'tothree_stone');

		if($option != '') {

			$step_no = ( ( $option == 'addpendantsetings3stone' || $option == 'tothreestone' ) ? 2 : 3 );

			if(in_array($pendant3Stone, $options_ar)) {

				$data['pendan_stepsbar'] = '<br>' . stepsRowBuildPendant($step_no, 'threestone');

			} else if(in_array($option, $tothre_stone)) {

				$data['pendan_stepsbar'] = '<br>' . stepsBuildToThrestone($step_no, 'tothreestone', $settingsid);

			} else {

				$solitair = ( $option == 'toearring' ? 'toearring' : 'solitaire' );

				$data['pendan_stepsbar'] = '<br>' . stepsRowBuildPendant(2, $solitair);

			}

		}



		$dmin_price = $this->input->post('minprice',TRUE);

		$dmax_price = $this->input->post('maxprice',TRUE);

		$dmin_price = ( !empty($dmin_price) ? $dmin_price : 0.5 );

		$dmin_price = ( !empty($dmax_price) ? $dmax_price : 3.5 );

        if($details == false && $option !== 'tothreestone') {

            $this->session->unset_userdata('shape');

        }

        $shapearray = array(

            'B',

            'H',

            'M',

            'AS',

            'PR',

            'P',

            'E',

            'C',

            'R',

			'SG',

            'O');



        if (in_array($shape, $shapearray)) {

            $this->session->set_userdata('shape', $shape);

            $this->session->set_userdata('cutmin', 0);

            $this->session->set_userdata('cutmax', 4);

        }

        if ($ispremium)

            $this->session->set_userdata('ispremium', true);

        else

            $this->session->set_userdata('ispremium', false);



        $minprice = 250; //$this->Diamondmodel->getMinPrice();

        $maxprice = 1000000; //$this->Diamondmodel->getMaxPrice();



        $page_file_name = 'bomiadvancesearch-new';

        switch ($option) {

            case 'tothreestone' :

                $threeStoneMinimum = $includedSidesForSetting && $includedSidesForSetting['center_min'] !== null
                    ? $includedSidesForSetting['center_min'] : .5;
                $this->session->set_userdata('caratmin', $threeStoneMinimum);
				$threeStoneMaximum = $includedSidesForSetting && $includedSidesForSetting['center_max'] !== null
					? $includedSidesForSetting['center_max'] : 15;
                $this->session->set_userdata('caratmax', $threeStoneMaximum);

                $minprice = (($this->session->userdata('searchminprice')) ? $this->session->userdata('searchminprice') : 250);

                $maxprice = (($this->session->userdata('searchmaxprice')) ? $this->session->userdata('searchmaxprice') : 1000000);

                $page_file_name = 'diamond_search_new_page';



                $caratminmax = array(

                    'min' => $threeStoneMinimum,

                    'max' => $threeStoneMaximum);

                break;

            case 'addpendantsetings3stone' :

                $this->session->set_userdata('caratmin', $dmin_price);

                $this->session->set_userdata('caratmax', $dmin_price);

                $caratminmax = array(

                    'min' => $dmin_price,

                    'max' => $dmin_price);

                break;

            case 'toearring' :

                $this->session->set_userdata('caratmin', 0);

                $this->session->set_userdata('caratmax', 3.5);

                $caratminmax = array(

                    'min' => 0,

                    'max' => 3.5);

                $minprice = (($this->session->userdata('searchminprice')) ? $this->session->userdata('searchminprice') : 250);

                $maxprice = (($this->session->userdata('searchmaxprice')) ? $this->session->userdata('searchmaxprice') : 1000000);



                break;

            default :

                $caratminmax = $this->Diamondmodel->getMinMaxCarat();

                $this->session->set_userdata('caratmin', $caratminmax['min']);

                $this->session->set_userdata('caratmax', $caratminmax['max']);

                $minprice = (($this->session->userdata('searchminprice')) ? $this->session->userdata('searchminprice') : 250);

                $maxprice = (($this->session->userdata('searchmaxprice')) ? $this->session->userdata('searchmaxprice') : 1000000);

                break;

        }

        $data ['caratminmax'] = $caratminmax;

        $data ['option'] = $option;

        $data ['addoption'] = $option;

        $data ['settingsid'] = $settingsid;

        $depthminmax = $this->getDepthMinMax();

        $data ['depthmin'] = $depthminmax [0];

        $data ['depthmax'] = $depthminmax [1];

        $tableminmax = $this->getTableMinMax();

        $data ['tablemin'] = $tableminmax [0];

        $data ['tablemax'] = $tableminmax [1];



        if (strcmp($option, 'tothreestone') === 0) {

            $minpricepercrt = .5;

            $maxpricepercrt = 3.5; //$this->Diamondmodel->getMaxPricePerCarat ();

        } else {

            $minpricepercrt = $this->Diamondmodel->getMinPricePerCarat();

            $maxpricepercrt = $this->Diamondmodel->getMaxPricePerCarat();

        }



        $data ['totaldiamond'] = $this->Diamondmodel->getCountDiamond($minprice, $maxprice);

        if (isset($_POST ['resumesearch'])) {

            $details = true;

        }



        if ($details == 'true') {



            if (isset($_POST ['searchdiamonds'])) {

                $this->session->set_userdata('searchminprice', $minprice);

                $this->session->set_userdata('searchmaxprice', $maxprice);

                $array_items = array(

                    'depthmin' => '',

                    'depthmax' => '',

                    'tablemin' => '',

                    'tablemax' => '',

                    'cutmin' => '',

                    'cutmax' => '',

                    'colormin' => '',

                    'colormax' => '',

                    'fluromin' => '',

                    'fluromax' => '',

                    'polismin' => '',

                    'polismax' => '',

                    'symmetmin' => '',

                    'symmetmax' => '',

                    'pricePerCaratmin' => '',

                    'pricePerCaratmax' => '',

                    'claritymin' => '',

                    'claritymax' => '',

                    'mydiamond' => '',

                    'ispremium' => false);

                $this->session->unset_userdata($array_items);

            } else {

                $array_items = array(

                    'depthmin' => '',

                    'depthmax' => '',

                    'tablemin' => '',

                    'tablemax' => '',

                    'cutmin' => '',

                    'cutmax' => '',

                    'colormin' => '',

                    'colormax' => '',

                    'fluromin' => '',

                    'fluromax' => '',

                    'polismin' => '',

                    'polismax' => '',

                    'symmetmin' => '',

                    'symmetmax' => '',

                    'pricePerCaratmin' => '',

                    'pricePerCaratmax' => '',

                    'claritymin' => '',

                    'claritymax' => '',

                    'mydiamond' => '',

                    'ispremium' => false);

                $this->session->unset_userdata($array_items);

            }



            $minprice = ($this->session->userdata('searchminprice') && ($this->session->userdata('searchminprice') > $minprice) && ($this->session->userdata('searchminprice') < $maxprice)) ? ($this->session->userdata('searchminprice')) : $minprice;

            $maxprice = ($this->session->userdata('searchmaxprice') && ($this->session->userdata('searchmaxprice') < $maxprice) && ($this->session->userdata('searchmaxprice') > $minprice)) ? ($this->session->userdata('searchmaxprice')) : $maxprice;



            $minpricepercrt = ($this->session->userdata('caratmin') && ($this->session->userdata('caratmin') > $minpricepercrt) && ($this->session->userdata('caratmin') < $maxpricepercrt)) ? ($this->session->userdata('caratmin')) : $minpricepercrt;

            $maxpricepercrt = ($this->session->userdata('caratmax') && ($this->session->userdata('caratmax') < $maxpricepercrt) && ($this->session->userdata('caratmax') > $minpricepercrt)) ? ($this->session->userdata('caratmax')) : $maxpricepercrt;



            $data ['minprice'] = $minprice;

            $data ['maxprice'] = $maxprice;

            $data ['minpricepercrt'] = $minpricepercrt;

            $data ['maxpricepercrt'] = $maxpricepercrt;

        } else {

            $data ['minprice'] = $minprice;

            $data ['maxprice'] = $maxprice;

            $lastsearchMin = $this->session->userdata('searchminprice');

            $lastsearchMax = $this->session->userdata('searchmaxprice');

            $this->session->set_userdata('lastsearchMin', $lastsearchMin);

            $this->session->set_userdata('lastsearchMax', $lastsearchMax);



            $data ['lastminpr'] = ($lastsearchMin == '') ? $data ['minprice'] : $lastsearchMin;

            $data ['lastmaxpr'] = ($lastsearchMax == '') ? $data ['maxprice'] : $lastsearchMax;

            $data ['diashape'] = $this->session->userdata('shape');

            $data ['shapename'] = $this->getShapeName($data ['diashape']);

        }



        $url = '';

        if ($option != '' && $settingsid != '') {

            $url = config_item('base_url') . "diamonds/getsearchresult/" . $option . "/" . $settingsid;

        } elseif ($option != '') {

            $url = config_item('base_url') . "diamonds/getsearchresult/" . $option;

        } else {

            $url = config_item('base_url') . "diamonds/getsearchresult";

        }

        

        $set_page_title = $this->session->userdata('set_page_title');

        $pageTitle = "Diamond Anniversary Band";

        $data['title'] = ( !empty($set_page_title) ? $set_page_title : $pageTitle );

        $metaTags = diamond_set_meta_tags($shape); // diamond section helper

        if ($details && $details == 'true') {

	    	$data ['onloadextraheader'] = "";

            $data ['extraheader'] = '';

            $data ['extraheader'] .= '<link type="text/css" href="' . SITE_URL . 'css/diamondsearch.css" rel="stylesheet" />';

            $data ['extraheader'] .= '<link type="text/css" href="' . SITE_URL . 'css/bootstrap-switch.css" rel="stylesheet" />';

            $data ['extraheader'] .= '<link type="text/css" href="' . SITE_URL . 'css/papillon.css" rel="stylesheet" />';

            $data ['extraheader'] .= '<script language="javascript" type="text/javascript">var qipurl = "' . $url . '";</script>';

            $data ['extraheader'] .= '<script language="javascript" type="text/javascript" src="' . config_item('base_url') . 'js/jquery.cookies.2.2.0.min.js"></script>';

            $data ['extraheader'] .= '<script language="javascript" type="text/javascript" src="' . config_item('base_url') . 'js/papillon.js"></script>';

		    $data ['extraheader'] .= '<script language="javascript" type="text/javascript" src="' . config_item('base_url') . 'js/common_function.js"></script>';



            $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/jquery.ui.js" type="text/javascript"></script>';

            $data ['extraheader'] .= '<script src="' . SITE_URL . 'third_party/flexigrid/flexigrid.js"></script>';

            $data ['extraheader'] .= '<link type="text/css" href="' . SITE_URL . 'third_party/flexigrid/css/flexigrid/flexigrid.css" rel="stylesheet" />';

            $data ['bodyonload'] = 'initialize()';

            $data ['bodyonunload'] = 'GUnload()';

            $data ['usetips'] = true;



			$data['meta_tags'] = '<meta http-equiv="Content-Type" content="text/html; iso-8859-1">

			<meta name="title" content="diamond anniversary band|diamond bridal sets|diamond solitaire pendant| blue diamond jewelry">

			<meta name="ROBOTS" content="INDEX,FOLLOW">

			'.$metaTags.'

			<meta name="abstract" content="Diamond Rings, Wholesale Diamonds, Estate Jewelry, Custom Engagement Rings, New York, Chicago, California, Boston, Las Vegas, Columbia, Montgomery">

			<meta name="keywords" content="fair trade diamond, loose gia diamond, wholesale certified diamonds, 

			diamond anniversary band, diamond bridal sets, diamond solitaire pendant, blue diamond jewelry. Purchase discounted rate diamond anniversary band, diamond bridal sets, diamond solitaire pendant,  blue diamond jewelry">

			<meta name="author" content="Heartsanddiamonds">

			<meta name="publisher" content="Heartsanddiamonds">

			<meta name="copyright" content="Heartsanddiamonds">

			<meta http-equiv="Reply-to" content="">

			<meta name="creation_Date" content="12/12/2008">

			<meta name="expires" content="">

			<meta name="revisit-after" content="7 days">

			<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">';

			$data['radomprodects'] = $this->Jewelleriesmodel->getrandomproduct($settingsid);

			if(strcmp($option, 'addpendantsetings') === 0 || strcmp($option, 'addpendantsetings3stone') === 0) {

				$this->session->set_userdata('pendant_diamond',$curr_urlink);

			}

		//	$data ['listComparedDimaond'] = $this->viewCompareListBySesion('search', $option, $settingsid);

            $output = $this->load->view('diamond/'.$page_file_name, $data, true);

            $this->output($output, $data, false, false);

        } else {

			$data['meta_tags'] = '<meta http-equiv="Content-Type" content="text/html; iso-8859-1">

			<meta name="title" content="diamond anniversary band|diamond bridal sets|diamond solitaire pendant| blue diamond jewelry">

			<meta name="ROBOTS" content="INDEX,FOLLOW">

			<meta name="description" content="Buy online fair trade diamond, loose gia diamond, wholesale certified diamonds,

			diamond anniversary band, diamond bridal sets, diamond solitaire pendant, blue diamond jewelry. Purchase discounted rate diamond anniversary band, diamond bridal sets, diamond solitaire pendant, blue diamond jewelry">

			<meta name="abstract" content="Diamond Rings, Wholesale Diamonds, Estate Jewelry, Custom Engagement Rings, New York, Chicago, California, Boston, Las Vegas, Columbia, Montgomery">

			<meta name="keywords" content="fair trade diamond, loose gia diamond, wholesale certified diamonds,

			diamond anniversary band, diamond bridal sets, diamond solitaire pendant, blue diamond jewelry. Purchase discounted rate diamond anniversary band, diamond bridal sets, diamond solitaire pendant,  blue diamond jewelry">

			<meta name="author" content="Heartsanddiamonds">

			<meta name="publisher" content="Heartsanddiamonds">

			<meta name="copyright" content="Heartsanddiamonds">

			<meta http-equiv="Reply-to" content="">

			<meta name="creation_Date" content="12/12/2008">

			<meta name="expires" content="">

			<meta name="revisit-after" content="7 days">

			<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">';

            $output = $this->load->view('diamond/search', $data, true);

            $this->output($output, $data);

        }

    }



	/* view diamond pendant details */

	function viewPendantsDiamondDetail($lot='',$add_option='',$setting_id='', $lot2='') {

		$lot 				= urldecode($lot);

		$lot2 				= urldecode($lot2);

		$data['lot'] 		= $lot;

		$data['addoption']  = $add_option;

		$data['settingsid'] = $setting_id;

		$row_detail = $this->Diamondmodel->getDetailsByLot($lot);

		$data['row_detail'] = $row_detail;

		/* $data['row_sdiamond'] = $this->Diamondmodel->getSimilarDiamonds($lot,$row_detail['shape'],$row_detail['clarity'],$row_detail['Cert']); */

		$data['row_sdiamond'] = $this->Diamondmodel->getSimilarDiamonds($row_detail);

		$image_path = config_item('base_url').'images/shapes_images/';

		$coloredm_imgpath = config_item('base_url').'img/diamond_shapes/';

		$data['diamond_shape'] = view_shape_value($view_diamondimg, $row_detail['shape']);

		$image_dmshape = strtolower($data['diamond_shape']);

		$image_cltype = getDiamondColr($row_detail['fcolor_value']);



		if($row_detail['fcolor_value'] != '' && $setting_id === 'fancy_color') {

			$data['diamond_type'] = 'Colored Diamond';

			$shape_image = $coloredm_imgpath.$image_cltype.'_'.$image_dmshape.'.jpg';

			$data['view_shapeimage'] = ( getimagesize($shape_image) ? $shape_image : $coloredm_imgpath.'dm_noimage.jpg' );

		} else {

			$data['diamond_type'] = 'White Diamond';

			if($row_detail['is_lab_diamond'] == 1){

				$data['view_shapeimage']	= $row_detail['image_url'];

				$data['diamond_shape'] = $row_detail['shape'];

			}elseif($row_detail['image_url'] != ''){

				$data['view_shapeimage']	= $row_detail['image_url'];

				$data['diamond_shape'] = $row_detail['shape'];

			}else{

				if($row_detail['shape'] == 'Round'){

					$data['view_shapeimage']	= $image_path.'actual-dime.jpg';

					$data['diamond_shape'] = $row_detail['shape'];

				}else if($row_detail['shape'] == 'Princess'){

					$data['view_shapeimage']	= $image_path.'princess.jpg';

					$data['diamond_shape'] = $row_detail['shape'];

				}else if($row_detail['shape'] == 'Cushion'){

					$data['view_shapeimage']	= $image_path.'cushion_cut_diamond.jpg';

					$data['diamond_shape'] = $row_detail['shape'];

				}else if($row_detail['shape'] == 'Radiant'){

					$data['view_shapeimage']	= $image_path.'radiant.jpg';

					$data['diamond_shape'] = $row_detail['shape'];

				}else if($row_detail['shape'] == 'Emerald'){

					$data['view_shapeimage']	= $image_path.'emerald.jpg';

					$data['diamond_shape'] = $row_detail['shape'];

				}else if($row_detail['shape'] == 'Pear'){

					$data['view_shapeimage']	= $image_path.'pear.jpg';

					$data['diamond_shape'] = $row_detail['shape'];

				}else if($row_detail['shape'] == 'Oval'){

					$data['view_shapeimage']	= $image_path.'pear.jpg';

					$data['diamond_shape'] = $row_detail['shape'];

				}else if($row_detail['shape'] == 'Asscher'){

					$data['view_shapeimage']	= $image_path.'asscher.jpg';

					$data['diamond_shape'] = $row_detail['shape'];

				}else if($row_detail['shape'] == 'Marquise'){

					$data['view_shapeimage']	= $image_path.'marquise.jpg';

					$data['diamond_shape'] = $row_detail['shape'];

				}else if($row_detail['shape'] == 'Heart'){

					$data['view_shapeimage']	= $image_path.'heart.jpg';

					$data['diamond_shape'] = $row_detail['shape'];

				}else{

					$data['view_shapeimage']	= $image_path.'dm_noimage.jpg';

					$data['diamond_shape'] = $row_detail['shape'];

				}

			}

		}



		if($lot2 != '') {

			$data['row_detail2'] = $this->Diamondmodel->getDetailsByLot($lot2);

			$data['bothdm_price'] = '$'._nf( $data['row_detail']['price'] + $data['row_detail2']['price'] );

			$option_setting = resetOptionValue($add_option);

			$data['moredt_link'] = config_item('base_url').'diamonds/diamondpair_moredetail/'.$lot.'/'.$option_setting.'/'.$setting_id.'/'.$lot2;

			$data['moredt_link2'] = config_item('base_url').'diamonds/diamondpair_moredetail/'.$lot.'/'.$option_setting.'/'.$setting_id.'/'.$lot2;

			//$data['diamond_shape2'] = view_shape_value($view_diamondimg, $data['row_detail2']['shape']);

			if($data['row_detail2']['is_lab_diamond'] == 1){

				$data['view_shapeimage2']	= $data['row_detail2']['image_url'];

				$data['diamond_shape2'] = $data['row_detail2']['shape'];

			}elseif($data['row_detail2']['image_url'] != '' && file_exists($data['row_detail2']['image_url'])){

				$data['view_shapeimage2']	= SITE_URL . $data['row_detail2']['image_url'];

				$data['diamond_shape2'] = $data['row_detail2']['shape'];

			}else{

				if($data['row_detail2']['shape'] == 'Round'){

					$data['view_shapeimage2']	= $image_path.'actual-dime.jpg';

					$data['diamond_shape2'] = $data['row_detail2']['shape'];

				}else if($data['row_detail2']['shape'] == 'Princess'){

					$data['view_shapeimage2']	= $image_path.'princess.jpg';

					$data['diamond_shape2'] = $data['row_detail2']['shape'];

				}else if($data['row_detail2']['shape'] == 'Cushion'){

					$data['view_shapeimage2']	= $image_path.'cushion_cut_diamond.jpg';

					$data['diamond_shape2'] = $data['row_detail2']['shape'];

				}else if($data['row_detail2']['shape'] == 'Radiant'){

					$data['view_shapeimage2']	= $image_path.'radiant.jpg';

					$data['diamond_shape2'] = $data['row_detail2']['shape'];

				}else if($data['row_detail2']['shape'] == 'Emerald'){

					$data['view_shapeimage2']	= $image_path.'emerald.jpg';

					$data['diamond_shape2'] = $data['row_detail2']['shape'];

				}else if($data['row_detail2']['shape'] == 'Pear'){

					$data['view_shapeimage2']	= $image_path.'pear.jpg';

					$data['diamond_shape2'] = $data['row_detail2']['shape'];

				}else if($data['row_detail2']['shape'] == 'Oval'){

					$data['view_shapeimage2']	= $image_path.'pear.jpg';

					$data['diamond_shape2'] = $data['row_detail2']['shape'];

				}else if($data['row_detail2']['shape'] == 'Asscher'){

					$data['view_shapeimage2']	= $image_path.'asscher.jpg';

					$data['diamond_shape2'] = $data['row_detail2']['shape'];

				}else if($data['row_detail2']['shape'] == 'Marquise'){

					$data['view_shapeimage2']	= $image_path.'marquise.jpg';

					$data['diamond_shape2'] = $data['row_detail2']['shape'];

				}else if($data['row_detail2']['shape'] == 'Heart'){

					$data['view_shapeimage2']	= $image_path.'heart.jpg';

					$data['diamond_shape2'] = $data['row_detail2']['shape'];

				}else{

					$data['view_shapeimage2']	= $image_path.'dm_noimage.jpg';

					$data['diamond_shape2'] = $data['row_detail2']['shape'];

				}

			}

			$data['sidestone_carat'] = $row_detail['carat'] + $data['row_detail2']['carat'];

			$page_filename = 'view3stone_pendantdetail';

		} else {

			$settings_ar = array('','fancy_color','addtoring','addpendantsetings3stone','tothreestone');

			$pagerdLink = ( ( in_array($setting_id,$settings_ar) || in_array($add_option,$settings_ar)) ? 'diamonds/diamond_detail/' : 'jewelry/build_owndiamond_pendant/');

			$data['detail_pglink'] = config_item('base_url').$pagerdLink.$row_detail['lot'].'/'.$add_option.'/'.$setting_id;

			$data['addto_dmlink']  = $data['detail_pglink'];

			$page_filename = 'viewpendants_detail';

		}

		$output = $this->load->view('diamond/'.$page_filename, $data, true);

        $this->output->set_output($output);

	}



	////// diamond paire more detail page

	function diamondpair_moredetail($lot='', $addoption='', $settingid='', $lot2='') {

		//$data = $this->getCommonData();	

		$lot 				= urldecode($lot);

		$lot2 				= urldecode($lot2);

		$settingid			= urldecode($settingid);

		$data['dmrow_detail'] = $this->Diamondmodel->getDetailsByLot($lot);

		$data['dmrow_detail2'] = $this->Diamondmodel->getDetailsByLot($lot2);

		$image_path = config_item('base_url').'images/shapes_images/';

		$data['diamond1_detail'] = getCutValue($data['dmrow_detail']['cut']).' CUT . '.$data['dmrow_detail']['color'].' COLOR . '.$data['dmrow_detail']['clarity'].' CLARITY';

		$data['diamond2_detail'] = getCutValue($data['dmrow_detail2']['cut']).' CUT . '.$data['dmrow_detail2']['color'].' COLOR . '.$data['dmrow_detail2']['clarity'].' CLARITY';

		$data['total_dmprice'] = '$ '._nf($data['dmrow_detail']['price'] + $data['dmrow_detail2']['price']);

		$data['next_date'] = nextDate();

		if($data['dmrow_detail']['shape'] == 'Round'){

			$data['pair_image']	= $image_path.'actual-dime.jpg';

			$data['diamond1_shape'] = $data['dmrow_detail']['shape'];

		}else if($data['dmrow_detail']['shape'] == 'Princess'){

			$data['pair_image']	= $image_path.'princess.jpg';

			$data['diamond1_shape'] = $data['dmrow_detail']['shape'];

		}else if($data['dmrow_detail']['shape'] == 'Cushion'){

			$data['pair_image']	= $image_path.'cushion_cut_diamond.jpg';

			$data['diamond1_shape'] = $data['dmrow_detail']['shape'];

		}else if($data['dmrow_detail']['shape'] == 'Radiant'){

			$data['pair_image']	= $image_path.'radiant.jpg';

			$data['diamond1_shape'] = $data['dmrow_detail']['shape'];

		}else if($data['dmrow_detail']['shape'] == 'Emerald'){

			$data['pair_image']	= $image_path.'emerald.jpg';

			$data['diamond1_shape'] = $data['dmrow_detail']['shape'];

		}else if($data['dmrow_detail']['shape'] == 'Pear'){

			$data['pair_image']	= $image_path.'pear.jpg';

			$data['diamond1_shape'] = $data['dmrow_detail']['shape'];

		}else if($data['dmrow_detail']['shape'] == 'Oval'){

			$data['pair_image']	= $image_path.'pear.jpg';

			$data['diamond1_shape'] = $data['dmrow_detail']['shape'];

		}else if($data['dmrow_detail']['shape'] == 'Asscher'){

			$data['pair_image']	= $image_path.'asscher.jpg';

			$data['diamond1_shape'] = $data['dmrow_detail']['shape'];

		}else if($data['dmrow_detail']['shape'] == 'Marquise'){

			$data['pair_image']	= $image_path.'marquise.jpg';

			$data['diamond1_shape'] = $data['dmrow_detail']['shape'];

		}else if($data['dmrow_detail']['shape'] == 'Heart'){

			$data['pair_image']	= $image_path.'heart.jpg';

			$data['diamond1_shape'] = $data['dmrow_detail']['shape'];

		}else{

			$data['pair_image']	= $image_path.'dm_noimage.jpg';

			$data['diamond1_shape'] = $row_detail['shape'];

		}

		//$data['diamond1_shape'] = view_shape_value($view_diamondimg, $data['dmrow_detail']['shape']);

		$data['diamond2_shape'] = $data['dmrow_detail2']['shape'];

		$data['clarity_box'] = $this->clarityBox($data['dmrow_detail']['clarity']);

		$data['clarity2_box'] = $this->clarityBox($data['dmrow_detail2']['clarity']);

		$data['color_box'] = $this->setColor($data['dmrow_detail']['color']);

		$data['color2_box'] = $this->setColor($data['dmrow_detail2']['color']);

		$data['cut_box'] = $this->cutBox($data['dmrow_detail']['cut']);

		$data['cut2_box'] = $this->cutBox($data['dmrow_detail2']['cut']);

		//$data['pair_image'] = config_item('base_url').pair_shape_value($data['dmrow_detail']['shape']);

		$data['total_carat'] = $data['dmrow_detail']['carat'] + $data['dmrow_detail2']['carat'];

		$data['addoption'] = $addoption;

		

		if(strcmp($addoption,'toearring') === 0) {

			$choose_dmlink = 'jewelry/search/'.$settingid.'/'.$lot.'/'.$lot2.'/'.$addoption;

			//$choose_dmlink = 'jewelry/complete_earings/'.$settingid.'/'.$lot.'/'.$lot2.'/'.$addoption;

		} else {

			$setings_id = $this->session->userdata('setings_id');

			$choose_dmlink = 'jewelry/build_owndiamond_pendant/'.$lot.'/'.$addoption.'/'.$setings_id.'/'.$settingid.'/'.$lot2;	

		}

		

		if( $settingid != 'images' && $lot2 != 'inner_Diamonds_14.jpg' ) {

			$this->session->set_userdata('sidestone_dtview', current_url());

		}

		$data['choose_dmlink'] = config_item('base_url').$choose_dmlink;

		$data['title'] = 'Diamond Pair More Detail';

		$pendanType = $this->session->userdata('pendant_option');

		$options_ar = array('addpendantsetings_3stone', 'addpendantsetings3stone');

		if(in_array($addoption, $options_ar)) {

			$data['pendan_stepsbar'] = '<br>' . stepsRowBuildPendant(3, 'threestone');

		} else if(strcmp($addoption,'tothreestone') === 0) {

			$data['pendan_stepsbar'] = '<br>' . stepsBuildToThrestone(3, 'tothreestone', $settingid, 0, $lot, $settingid, $lot2);

		} else {

			$solitair = ( $addoption == 'toearring' ? 'toearring' : 'solitaire' );

			$data['pendan_stepsbar'] = '<br>' . stepsRowBuildPendant(3, $solitair);

		}

		

		$data ['extraheader'] = '<script src="' . config_item('base_url') . 'js/jquery.min.js" type="text/javascript"></script>';

		$data ['extraheader'] = '<script src="' . config_item('base_url') . 'js/accordian_tabsjs.js" type="text/javascript"></script>';

		$data ['extraheader'] .= '<link type="text/css" href="' . config_item('base_url') . 'css/tabs_style.css" rel="stylesheet" />';

		

		$data ['extraheader'] .= '<link type="text/css" href="' . config_item('base_url') . 'css/jquery.popup.css" rel="stylesheet" />';

		$data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/jquery.popup.js" type="text/javascript"></script>';	

		

		//$data['simlars_diamondpair'] = getSimilarDiamondsListRows($lot, $lot2, $addoption, $settingid, 'diamond');

        $output = $this->load->view('diamond/diamondpair_moredetail' , $data , true);

		$this->output($output , $data);

	}



	/// set cut box

	function cutBox($cutvalue) {

		$cutvl_ar = array('EX','Fair','GD',$cutvalue, 'ID','Poor','VG');

			

		$view_cut = $this->boxSetting($cutvalue, $cutvl_ar, 5, 'cut');

		

		return $view_cut;

	}



	/// set clarity box

	function clarityBox($clarity) {

		$clarity_ar = array('FL','IF','VVS1',$clarity, 'VVS2','VS1','VS2','S11','S12','SI3','I1','I2','I3');

			

		$view_clarity = $this->boxSetting($clarity, $clarity_ar, 8);

		

		return $view_clarity;

	}



	//// set color box

	function setColor($color) {

		$color_ar = array('D','E','F',$color,'G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');

				

		$view_rs = $this->boxSetting($color, $color_ar, 7);

		

		return $view_rs;

	}



	//// view box funciton

	/// $column : column value, $array_rt : set array, $br: limit to break array loop

	function boxSetting($column, $array_rt, $br, $cut='') {

		$color_ar = array_unique ( $array_rt );

		

		$cl = 1;

		$arcolor = array();

		foreach($color_ar as $colr) {

			$arcolor[] = $colr;

		

		if($cl==$br) {

			break;

		}

		$cl++;	

		}

		asort( $arcolor );

		$view_result = '';

		foreach($arcolor as $clor) {

			$selecBg = ( $clor == $column ? 'extrabg' : '' );

			$boxValue = ( $cut != '' ? getCutValue($clor) : $clor);

			$view_result .= '<div class="boxTable_cols '.$selecBg.'">'.$boxValue.'</div>';

		}

		return $view_result;

	}



	////// diamond fancy color page

	function fancy_colors($details = true, $fcolor='', $shape = false, $option = 'addtoring', $ispremium = true, $settingsid = '') {

		 /*

          echo($details."&nbsp;<br />");

          echo($shape."&nbsp;testshape<br />");

          echo($option."&nbsp;option<br />");

          echo($ispremium."&nbsp;premium<br />");

          echo($settingsid);

         */

		 //echo current_url();

		 

		 $current_link = explode( '/', current_url() );

			 if( !in_array('images', $current_link) ) {

				$this->session->set_userdata('diamond_pageurl', current_url());

			 }

		 

        $data = $this->getCommonData();

        $this->session->set_userdata('setfancy_colr','colormin');

        //	exit();

        //	print_r($data);

        $data ['title'] = 'Diamonds';

        if($shape == false && $fcolor == '') {

            $this->session->unset_userdata('shape');

        }

        $shapearray = array(

            'B',

            'H',

            'M',

            'AS',

            'PR',

            'P',

            'E',

            'C',

            'R',

            'O');



        if (in_array($shape, $shapearray)) {

            $this->session->set_userdata('shape', $shape);

            $this->session->set_userdata('cutmin', 0);

            $this->session->set_userdata('cutmax', 4);

        }

        if ($ispremium)

            $this->session->set_userdata('ispremium', true);

        else

            $this->session->set_userdata('ispremium', false);



        $minprice = 250; //$this->Diamondmodel->getMinPrice();

        $maxprice = 1000000; //$this->Diamondmodel->getMaxPrice();





        switch ($option) {

            case 'tothreestone' :

                $this->session->set_userdata('caratmin', .5);

                $this->session->set_userdata('caratmax', 3.50);

                $minprice = (($this->session->userdata('searchminprice')) ? $this->session->userdata('searchminprice') : 250);

                $maxprice = (($this->session->userdata('searchmaxprice')) ? $this->session->userdata('searchmaxprice') : 1000000);



                $caratminmax = array(

                    'min' => 0.5,

                    'max' => '3.50');

                break;

            case 'addpendantsetings3stone' :

                $this->session->set_userdata('caratmin', .5);

                $this->session->set_userdata('caratmax', 3.50);

                $caratminmax = array(

                    'min' => 0.5,

                    'max' => '3.50');

                break;

            case 'toearring' :

                $this->session->set_userdata('caratmin', 0);

                $this->session->set_userdata('caratmax', 3.5);

                $caratminmax = array(

                    'min' => 0,

                    'max' => 3.5);

                $minprice = (($this->session->userdata('searchminprice')) ? $this->session->userdata('searchminprice') : 250);

                $maxprice = (($this->session->userdata('searchmaxprice')) ? $this->session->userdata('searchmaxprice') : 1000000);



                break;

            default :

                $caratminmax = $this->Diamondmodel->getMinMaxCarat();

                $this->session->set_userdata('caratmin', $caratminmax['min']);

                $this->session->set_userdata('caratmax', $caratminmax['max']);

                $minprice = (($this->session->userdata('searchminprice')) ? $this->session->userdata('searchminprice') : 250);

                $maxprice = (($this->session->userdata('searchmaxprice')) ? $this->session->userdata('searchmaxprice') : 1000000);

                break;

        }



        $data ['caratminmax'] = $caratminmax;

        $data ['option'] = $option;

        $data ['addoption'] = $option;

        $data ['settingsid'] = $settingsid;



        $depthminmax = $this->getDepthMinMax();

        $data ['depthmin'] = $depthminmax [0];

        $data ['depthmax'] = $depthminmax [1];



        $tableminmax = $this->getTableMinMax();

        $data ['tablemin'] = $tableminmax [0];

        $data ['tablemax'] = $tableminmax [1];





        if (strcmp($option, 'tothreestone') === 0) {

            $minpricepercrt = .5;

            $maxpricepercrt = 3.5; //$this->Diamondmodel->getMaxPricePerCarat ();

        } else {

            $minpricepercrt = $this->Diamondmodel->getMinPricePerCarat();

            $maxpricepercrt = $this->Diamondmodel->getMaxPricePerCarat();

        }

        

        $data ['totaldiamond'] = $this->Diamondmodel->getCountDiamond($minprice, $maxprice);



        if (isset($_POST ['resumesearch'])) {

            $details = true;

        }



        if ($details == 'true') {



            /* $minprice =  $this->Diamondmodel->getMinPrice();

              $maxprice =  $this->Diamondmodel->getMaxPrice();



              $minpricepercrt =  $this->Diamondmodel->getMinPricePerCarat();

              $maxpricepercrt =  $this->Diamondmodel->getMaxPricePerCarat(); */



            if (isset($_POST ['searchdiamonds'])) {



		//echo("in here");



                $this->session->set_userdata('searchminprice', $minprice);

                $this->session->set_userdata('searchmaxprice', $maxprice);



                $array_items = array(

		    //'shape' => '',

                    'depthmin' => '',

                    'depthmax' => '',

                    'tablemin' => '',

                    'tablemax' => '',

                    'cutmin' => '',

                    'cutmax' => '',

                    'colormin' => '',

                    'colormax' => '',

                    'fluromin' => '',

                    'fluromax' => '',

                    'polismin' => '',

                    'polismax' => '',

                    'symmetmin' => '',

                    'symmetmax' => '',

                    'pricePerCaratmin' => '',

                    'pricePerCaratmax' => '',

                    'claritymin' => '',

                    'claritymax' => '',

                    'mydiamond' => '',

                    'ispremium' => false);

                $this->session->unset_userdata($array_items);

            } else {

            

                //$this->session->set_userdata ( 'searchminprice', $minprice );

                //$this->session->set_userdata ( 'searchmaxprice', $maxprice );



                $array_items = array(

		    //'shape' => '',

                    'depthmin' => '',

                    'depthmax' => '',

                    'tablemin' => '',

                    'tablemax' => '',

                    'cutmin' => '',

                    'cutmax' => '',

                    'colormin' => '',

                    'colormax' => '',

                    'fluromin' => '',

                    'fluromax' => '',

                    'polismin' => '',

                    'polismax' => '',

                    'symmetmin' => '',

                    'symmetmax' => '',

                    'pricePerCaratmin' => '',

                    'pricePerCaratmax' => '',

                    'claritymin' => '',

                    'claritymax' => '',

                    'mydiamond' => '',

                    'ispremium' => false);

                $this->session->unset_userdata($array_items);

            }



            $minprice = ($this->session->userdata('searchminprice') && ($this->session->userdata('searchminprice') > $minprice) && ($this->session->userdata('searchminprice') < $maxprice)) ? ($this->session->userdata('searchminprice')) : $minprice;

            $maxprice = ($this->session->userdata('searchmaxprice') && ($this->session->userdata('searchmaxprice') < $maxprice) && ($this->session->userdata('searchmaxprice') > $minprice)) ? ($this->session->userdata('searchmaxprice')) : $maxprice;



            $minpricepercrt = ($this->session->userdata('caratmin') && ($this->session->userdata('caratmin') > $minpricepercrt) && ($this->session->userdata('caratmin') < $maxpricepercrt)) ? ($this->session->userdata('caratmin')) : $minpricepercrt;

            $maxpricepercrt = ($this->session->userdata('caratmax') && ($this->session->userdata('caratmax') < $maxpricepercrt) && ($this->session->userdata('caratmax') > $minpricepercrt)) ? ($this->session->userdata('caratmax')) : $maxpricepercrt;



            $data ['minprice'] = $minprice;

            $data ['maxprice'] = $maxprice;



            $data ['minpricepercrt'] = $minpricepercrt;

            $data ['maxpricepercrt'] = $maxpricepercrt;

        } else {



            /* $minprice =  $this->Diamondmodel->getMinPrice();

              $maxprice =  $this->Diamondmodel->getMaxPrice(); */

            $data ['minprice'] = $minprice;

            $data ['maxprice'] = $maxprice;

            /* $data['totaldiamond'] = $this->Diamondmodel->getCountDiamond($minprice,$maxprice); */



            $lastsearchMin = $this->session->userdata('searchminprice');

            $lastsearchMax = $this->session->userdata('searchmaxprice');

            $this->session->set_userdata('lastsearchMin', $lastsearchMin);

            $this->session->set_userdata('lastsearchMax', $lastsearchMax);



            $data ['lastminpr'] = ($lastsearchMin == '') ? $data ['minprice'] : $lastsearchMin;

            $data ['lastmaxpr'] = ($lastsearchMax == '') ? $data ['maxprice'] : $lastsearchMax;



            $data ['diashape'] = $this->session->userdata('shape');

            $data ['shapename'] = $this->getShapeName($data ['diashape']);

        }







        $url = '';

        if ($option != '' && $settingsid != '') {

            $url = config_item('base_url') . "diamonds/getsearchresult/" . $option . "/" . $settingsid;

        } elseif ($option != '') {

            $url = config_item('base_url') . "diamonds/getsearchresult/" . $option. "/fancy_color/".$fcolor;

        } else {

            $url = config_item('base_url') . "diamonds/getsearchresult";

        }



        //echo $url;



        if ($details && $details == 'true') {

        

	    $data ['onloadextraheader'] = "";

            $data ['extraheader'] = '';

            $data ['extraheader'] .= '<link type="text/css" href="' . config_item('base_url') . 'css/diamondsearch.css" rel="stylesheet" />';

            $data ['extraheader'] .= '<link type="text/css" href="' . config_item('base_url') . 'css/papillon.css" rel="stylesheet" />';

            $data ['extraheader'] .= '<script language="javascript" type="text/javascript">var qipurl = "' . $url . '";</script>';

            $data ['extraheader'] .= '<script language="javascript" type="text/javascript" src="' . config_item('base_url') . 'js/jquery.cookies.2.2.0.min.js"></script>';

           $data ['extraheader'] .= '<script language="javascript" type="text/javascript" src="' . config_item('base_url') . 'js/fancy_papillon.js"></script>';

		   $data ['extraheader'] .= '<script language="javascript" type="text/javascript" src="' . config_item('base_url') . 'js/common_function.js"></script>';



            $data ['extraheader'] .= '<script language="javascript" src="' . config_item('base_url') . 'js/jquery.ui.js" type="text/javascript"></script>';

            $data ['extraheader'] .= '<script src="' . config_item('base_url') . 'third_party/flexigrid/flexigrid.js"></script>';

            $data ['extraheader'] .= '<link type="text/css" href="' . config_item('base_url') . 'third_party/flexigrid/css/flexigrid/fancy_flexigrid.css" rel="stylesheet" />';

            $data ['bodyonload'] = 'initialize()';

            $data ['bodyonunload'] = 'GUnload()';

            $data ['usetips'] = true;

            $data['title'] = "diamond anniversary band|diamond bridal sets|diamond solitaire pendant| blue diamond jewelry";

            $data['meta_tags'] = '

	<meta name="title" content="diamond anniversary band|diamond bridal sets|diamond solitaire pendant| blue diamond jewelry">

	<meta name="ROBOTS" content="INDEX,FOLLOW">

	<meta name="description" content="Buy online fair trade diamond, loose gia diamond, wholesale certified diamonds, 

diamond anniversary band, diamond bridal sets, diamond solitaire pendant, blue diamond jewelry. Purchase discounted rate diamond anniversary band, diamond bridal sets, diamond solitaire pendant,  blue diamond jewelry">

	<meta name="abstract" content="Diamond Rings, Wholesale Diamonds, Estate Jewelry, Custom Engagement Rings, New York, Chicago, California, Boston, Las Vegas, Columbia, Montgomery">

	<meta name="keywords" content="fair trade diamond, loose gia diamond, wholesale certified diamonds, 

diamond anniversary band, diamond bridal sets, diamond solitaire pendant, blue diamond jewelry. Purchase discounted rate diamond anniversary band, diamond bridal sets, diamond solitaire pendant,  blue diamond jewelry">

	<meta name="author" content="Heartsanddiamonds">

	<meta name="publisher" content="Heartsanddiamonds">

	<meta name="copyright" content="Heartsanddiamonds">

	<meta http-equiv="Reply-to" content="">

	<meta name="creation_Date" content="12/12/2008">

	<meta name="expires" content="">

	<meta name="revisit-after" content="7 days">

	';

	    $data['radomprodects'] = $this->Jewelleriesmodel->getrandomproduct($settingsid);//for random product display on right

		$fancyColorOverTone = $this->Jewelleriesmodel->getRappnetColumnValue('fancy_color_ot');

		$fancy_colorIntens = $this->Jewelleriesmodel->getRappnetColumnValue('fancy_color_intens');

		$fancy_color_list = $this->Jewelleriesmodel->getRappnetColumnValue('fcolor_value');

		

		$shapes_array = array('B'=>'round.jpg', 'C'=>'cushion.jpg', 'PR'=>'princess.jpg', 'AS'=>'asscher.jpg', 'E'=>'emerald.jpg', 'R'=>'radiant.jpg', 'O'=>'oval.jpg', 'P'=>'pear.jpg', 'M'=>'marquise.jpg', 'H'=>'heart.jpg');

		$shape_imglink = config_item('base_url').'img/page_img/';

		/// C=CU, E = EC, R=RA, O=OV, P=PS M=MQ

		//print_ar($fancycl_shapes);

		

		$fancy_colist = $this->getRapnetColAray($fancy_color_list, 'fcolor_value');

		

		$vfancy_shlist = '';

		$fcolor_shapeList = '';

		$fcolor_listinten = '';

		if( !empty($fcolor) ) {

			$fcolor_shapeList = $this->Jewelleriesmodel->getRappnetShapesValue('shape', array('fcolor_value',$fcolor), 'true');

			$fancycl_shapes = $this->getRapnetColAray($fcolor_shapeList, 'shape');   /// store all shapes value into single array

			

			foreach($shapes_array as $sh_key => $sh_image) {

			if( in_array($sh_key, $fancycl_shapes))	{

				

				$shape_keys = $this->getShapeValue($sh_key);

				$shape_image_view = ( !empty($fcolor) ? strtolower($fcolor).'_'.$sh_image : $sh_image );

				$shapes_image_view = SHAPES_PATH.$sh_image;

				$imageShapeName = explode( ' ',  trim( $this->getShape($sh_key) ) );

				

				$vfancy_shlist .= '<li>

									<span data-shapeid="'.$shape_keys.'" id="'.$shape_keys.'_icon" class="sprite_byo_shape_icon sprite-but_byo_shape_'.$shape_keys.'_OFF">

									<img src="'.$shapes_image_view.'" alt="" /><br>

									<span class="shview_title">'.$imageShapeName[0].'</span>

									<input type="hidden" value="http://icejeweler.seowebdirect.com/images/diamonds/'.$sh_image.'" id="'.$shape_keys.'">

									</span>

									</li>';

				}

			}

			$fcolor_listinten = $this->Jewelleriesmodel->getRappnetShapesValue('fancy_color_intens', array('fcolor_value',$fcolor));

			

			$fancy_color_intens = ( count($fcolor_listinten) > 0 ? $fcolor_listinten : $fancy_colorIntens );

			$data['check_triplex'] = $this->Jewelleriesmodel->checkTripleXCut($fcolor);

		} else {

			$fancy_color_intens = $fancy_colorIntens;

			$data['check_triplex'] = 'NA';

		}

		//// manage fancy colors

		$fancy_colors_ar = array('Brown'=>'brown_ic.jpg', 

						'Champagne'=>'champagne_ic.jpg',

						'Yellow'=>'yellow_ic.jpg',

						'Orange'=>'orange_ic.jpg',

						'Pink'=>'pink_ic.jpg',

						'Argyle'=>'argyle_ic.jpg',

						'Red'=>'red_ic.jpg',

						'Blue'=>'blue_ic.jpg',

						'Green'=>'green_ic.jpg',

						'Black'=>'black_ic.jpg',

						'Chameleon'=>'chamelon_ic.jpg',

						'Fancy White'=>'fancy_white.jpg'

							);

							

		$viewfancy_colrs = '';

		$colorimg_link = config_item('base_url').'img/page_img/';

		$fcolor_link = config_item('base_url').'diamonds/fancy_colors/true/';

		

		foreach($fancy_colors_ar as $color_name => $color_image) {

			

			if( in_array($color_name, $fancy_colist) ) {

				$viewfancy_colrs .= '<li>

					<a href="'.SITE_URL.'diamonds/fancy_colors/true/'.$color_name.'"><img src="'.$colorimg_link.$color_image.'" alt="" /><br />

					<span>'.$color_name.'</span>

					</a>

					</li>';

			}

		}

		

		$diamond_intensity = $this->session->userdata('diamond_intensity');

		$diamond_overtone  = $this->session->userdata('diamond_overtone');

		

		$listFancyColorOT = '<option value="">Select Overtone</option>';

		if(count($fancyColorOverTone) > 0) {

			foreach($fancyColorOverTone as $row_ot) {

				$listFancyColorOT .= '<option value="'.$row_ot['fancy_color_ot'].'" '.selectedOption($row_ot['fancy_color_ot'],$diamond_overtone).'>'.$row_ot['fancy_color_ot'].'</option>';

			}

		} else {

			$listFancyColorOT .= '<option value="">No Overtone Found</option>';

		}		

		$listFancyColorIntens = '<option value="">Select Intensity</option>';

		if(count($fancy_color_intens) > 0) {

			foreach($fancy_color_intens as $row_intens) {

				if(!empty($row_intens['fancy_color_intens']))

				$listFancyColorIntens .= '<option value="'.$row_intens['fancy_color_intens'].'" '.selectedOption($row_intens['fancy_color_intens'],$diamond_intensity).'>'.$row_intens['fancy_color_intens'].'</option>';

			}

		}

		$data['listFancyColorOT'] = $listFancyColorOT;

		$data['viewfancy_colrs']  = $viewfancy_colrs;

		$data['listFancyColorIntens'] = $listFancyColorIntens;

		$data['vfancy_shlist'] = $vfancy_shlist;

		$data['signup_form'] = $this->sign_upform;

		

            $output = $this->load->view('diamond/fancy_colorview', $data, true);

            $this->output($output, $data, false, false);

        } else {

            $data['title'] = "diamond anniversary band|diamond bridal sets|diamond solitaire pendant| blue diamond jewelry";

            $data['meta_tags'] = '

	<meta name="title" content="diamond anniversary band|diamond bridal sets|diamond solitaire pendant| blue diamond jewelry">

	<meta name="ROBOTS" content="INDEX,FOLLOW">

	<meta name="description" content="Buy online fair trade diamond, loose gia diamond, wholesale certified diamonds,

diamond anniversary band, diamond bridal sets, diamond solitaire pendant, blue diamond jewelry. Purchase discounted rate diamond anniversary band, diamond bridal sets, diamond solitaire pendant,  blue diamond jewelry">

	<meta name="abstract" content="Diamond Rings, Wholesale Diamonds, Estate Jewelry, Custom Engagement Rings, New York, Chicago, California, Boston, Las Vegas, Columbia, Montgomery">

	<meta name="keywords" content="fair trade diamond, loose gia diamond, wholesale certified diamonds,

diamond anniversary band, diamond bridal sets, diamond solitaire pendant, blue diamond jewelry. Purchase discounted rate diamond anniversary band, diamond bridal sets, diamond solitaire pendant,  blue diamond jewelry">

	<meta name="author" content="Heartsanddiamonds">

	<meta name="publisher" content="Heartsanddiamonds">

	<meta name="copyright" content="Heartsanddiamonds">

	<meta http-equiv="Reply-to" content="">

	<meta name="creation_Date" content="12/12/2008">

	<meta name="expires" content="">

	<meta name="revisit-after" content="7 days">

	';



            $output = $this->load->view('diamond/search', $data, true);

            $this->output($output, $data);

        }

	}



	///// redirect page after select intensity

	function selectIntensityOptions($intensity=false, $overtone=false, $colr_name=false) {

		$redirectLink = $this->session->userdata('diamond_pageurl');

		$inten_sity = urldecode( trim($intensity));

		$over_tone = urldecode( trim($overtone));

		$colrName = urldecode( trim($colr_name));

		$inten_sity = ( $inten_sity === 'false' ? '' : $inten_sity );

		$over_tone  = ( $over_tone === 'false' ? '' : $over_tone );

		

		$this->session->set_userdata('diamond_intensity', $inten_sity);	

		$this->session->set_userdata('diamond_overtone', $over_tone);

		if( !empty($colrName) ) {		

			$this->session->set_userdata('diamond_colrname', $colrName);

			$this->session->set_userdata('diamond_intensity', '');	

			$this->session->set_userdata('diamond_overtone', '');

		}

		//echo 'intes:'.$this->session->userdata('diamond_intensity').' : overtone:'.$over_tone.' : color : '.$colrName;

		

		$rdLink = explode('demo.jewelercart.com',$redirectLink);

		

		echo str_replace('/?', '', $rdLink[1]);

		//redirect($rdLink[1], 'refresh');

	}

	

	function getRapnetColAray($column_ar, $field) {

		$fancy_colist = array();

		if(count($column_ar) > 0) {

			foreach($column_ar as $row_clist) {

					$fancy_colist[] = $row_clist[$field];

				}

		}

		return $fancy_colist;

	}



	function getShapeValue($sh) {

		

		switch($sh) {

			case 'C' :

				$fcol_sh = 'CU';

			break;

			case 'B' :

				$fcol_sh = 'RD';

			break;

			case 'E' :

				$fcol_sh = 'EC';

			break;

			case 'R' :

				$fcol_sh = 'RA';

			break;

			case 'O' :

				$fcol_sh = 'OV';

			break;

			case 'P' :

				$fcol_sh = 'PS';

			break;

			case 'M' :

				$fcol_sh = 'MQ';

			break;

			default :

				$fcol_sh = $sh;

			break;

		}

		return $fcol_sh;

	}



	function getShape($row) {
        $shape = '';
        switch ($row) {
            case 'B' :
                $shape = 'Round';
                break;
            case 'PR' :
                $shape = 'Princess';
                break;
            case 'R' :
                $shape = 'Radiant';
                break;
            case 'E' :
                $shape = 'Emerald';
                break;
            case 'AS' :
                $shape = 'Ascher';
                break;
            case 'O' :
                $shape = 'Oval';
                break;
            case 'M' :
                $shape = 'Marquise';
                break;
            case 'P' :
                $shape = 'Pear shape';
                break;
            case 'H' :
                $shape = 'Heart';
                break;
            case 'C' :
                $shape = 'Cushion';
                break;
            default :
                $shape = $row;
                break;
        }
        return $shape;
	}
	
    function grab_it_fast($page_name='') {
        // This legacy storefront has been retired. Keep old search-engine and
        // bookmarked URLs useful without exposing its ordering experience.
        redirect('fine-jewelry.html', 'location', 301);
        return;

        $data['diamond_page_name'] = 'engagement-rings';
        $data['title'] = "Grab It Fast!";
		
		if($page_name == 'bridal-shanksNsettings' || $page_name == 'everNever' || $page_name == 'platinum-styles'){
		
		$output = $this->load->view('diamond/engagement-ring-style', $data, true);
		}else{
		$output = $this->load->view('diamond/grab_it_fast', $data, true);
		}
        $this->output($output, $data, true);
		$this->output->cache(120);
    }		
		function search_shape(){	
		$shape =$this->uri->segment(3);    
		$this->load->model('Diamondmodel');  
		$diamonds = $this->Diamondmodel->get_diamonds_by_shape($shape);  
		
		$this->load->view('diamond/diamond_cards', ['diamonds' => $diamonds]);     	}	





		function lab_grown_diamonds(){		$table ='dev_lab_diamonds';      $this->load->model('Diamondmodel'); $diamonds = $this->Diamondmodel->get_filtered_diamonds(            $table, $page,            $minColor, $maxColor,            $minClarity, $maxClarity,            $minCarat, $maxCarat,            $minCut, $maxCut,            $minPrice, $maxPrice,            $shape, $fancyColor, $serialNumber,            $certificate, $tableMin, $tableMax,            $depthMin, $depthMax,            $lwMin, $lwMax,            $lengthMin, $lengthMax,            $widthMin, $widthMax,            $heightMin, $heightMax,            $crownAngleMin, $crownAngleMax,            $pavilionAngleMin, $pavilionAngleMax,            $fluorescence, $polish, $symmetry, $girdleThickness        );            $data['diamonds'] = $diamonds;        $this->load->view('diamond/diamond_cards', $data);          	}
		
		function colored_diamonds(){		$table ='dev_color_natural_diamonds';      $this->load->model('Diamondmodel'); $diamonds = $this->Diamondmodel->get_filtered_diamonds(            $table, $page,            $minColor, $maxColor,            $minClarity, $maxClarity,            $minCarat, $maxCarat,            $minCut, $maxCut,            $minPrice, $maxPrice,            $shape, $fancyColor, $serialNumber,            $certificate, $tableMin, $tableMax,            $depthMin, $depthMax,            $lwMin, $lwMax,            $lengthMin, $lengthMax,            $widthMin, $widthMax,            $heightMin, $heightMax,            $crownAngleMin, $crownAngleMax,            $pavilionAngleMin, $pavilionAngleMax,            $fluorescence, $polish, $symmetry, $girdleThickness        );            $data['diamonds'] = $diamonds;        $this->load->view('diamond/diamond_cards', $data);          	}		function lab_colored_diamonds(){		$table ='dev_color_lab_diamonds';      $this->load->model('Diamondmodel'); $diamonds = $this->Diamondmodel->get_filtered_diamonds(            $table, $page,            $minColor, $maxColor,            $minClarity, $maxClarity,            $minCarat, $maxCarat,            $minCut, $maxCut,            $minPrice, $maxPrice,            $shape, $fancyColor, $serialNumber,            $certificate, $tableMin, $tableMax,            $depthMin, $depthMax,            $lwMin, $lwMax,            $lengthMin, $lengthMax,            $widthMin, $widthMax,            $heightMin, $heightMax,            $crownAngleMin, $crownAngleMax,            $pavilionAngleMin, $pavilionAngleMax,            $fluorescence, $polish, $symmetry, $girdleThickness        );            $data['diamonds'] = $diamonds;        $this->load->view('diamond/diamond_cards', $data);          	}
		
	
	public function getCollectionListings($action = 'view', $view_type = 'HD', $filterID = 0, $cate_id = '', $sub_cate_id = '')
{
    // Load model
    $this->load->model('jcartfashionmodel');

    // Get URI params
    $cate_id     = $this->uri->segment(3);
    $sub_cate_id = $this->uri->segment(4);

    // Get POST params safely
    $page      = (int) $this->input->post('page') ?: 1;
    $rp        = (int) $this->input->post('rp') ?: 10;
    $sortname  = $this->input->post('sortname') ?: 'stock_number';
    $sortorder = $this->input->post('sortorder') ?: 'desc';
    $query     = $this->input->post('query', TRUE);
    $qtype     = $this->input->post('qtype') ?: 'stock_number';

    // Fetch data from model
    $results = $this->jcartfashionmodel->getStullerItemOvermountingRows(
        $view_type,
        $filterID,
        $cate_id,
        $page,
        $rp,
        $sortname,
        $sortorder,
        $query,
        $qtype,
        $sub_cate_id
    );

    // Prepare response
    $response = [
        'page'  => $page,
        'total' => isset($results['count']) ? (int)$results['count'] : 0,
        'rows'  => []
    ];

    if (!empty($results['result'])) {
        foreach ($results['result'] as $row) {

            // Image handling
            $items_image = stuller_fashionjew_imgs($row['Images']);
            $item_image  = $items_image[0];

            if (!empty($row['jew_image_url'])) {
                $item_image = $row['jew_image_url'];
            } elseif (!empty($row['image1'])) {
                $item_image = SITE_URL . 'images/' . $row['image1'];
            } elseif (file_exists('images/uploads/' . $row['item_sku'] . '.jpg')) {
                $item_image = SITE_URL . 'images/uploads/' . $row['item_sku'] . '.jpg';
            } else {
                $item_image = SITE_URL . 'images/noimage_found_2.jpg';
            }

            // Links
            $detail_link = SITE_URL . "jcart_fashion_jewelry/stuller_items_detail_edit/" . $row['stock_number'];
            $etsy_link   = SITE_URL . "jcart_fashion_jewelry/stuller_items_detail/" . $row['stock_number'] . "?sendTo=etsy";

            // Price calculation
            $price = (float) $row['price_website'];
            $final_price = ($row['category'] == '740520120')
                ? $price - ($price / 2.5)
                : $price - ($price / 3);

            // Build cells (Flexigrid format)
            $cell = [];

            // Column 1: ID + actions
            $cell[] = '
                <input type="checkbox" class="bookid" value="' . $row['stock_number'] . '" />
                ID #: ' . $row['stock_number'] . '<br>
                <a href="' . $detail_link . '" style="color:red;font-weight:bold;">Send to eBay</a><br>
                <a href="' . $etsy_link . '" style="color:red;font-weight:bold;">Send to Etsy</a><br>
                <a href="' . $detail_link . '/view" target="_blank">Edit</a>
            ';

            // Column 2: Title
            $cell[] = htmlspecialchars($row['item_title']);

            // Column 3: Category
            $cell[] = htmlspecialchars($row['category']);

            // Column 4: Image
            $cell[] = '<img src="' . $item_image . '"  />';

            // Column 5: Description + price input
            $cell[] = '
                ' . htmlspecialchars($row['Description']) . '<br>
                
            ';

            // Column 6: Final Price
            $cell[] = '$' . number_format($final_price, 2);

            // Optional columns (based on action)
            if ($action == 'photogallery' || $action == 'amazongallery') {
                $imgrow = $this->jcartfashionmodel->getMoreItemImgList($row['stock_number']);

                $cell[] = '<img src="' . $item_image . '"  />';
                $cell[] = '<input type="file" name="img2_' . $row['stock_number'] . '" />';
                $cell[] = '<input type="file" name="img3_' . $row['stock_number'] . '" />';
            }

            // Push row
            $response['rows'][] = [
                'id'   => $row['stock_number'],
                'cell' => $cell
            ];
        }
    }

    // Output JSON
    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($response));
}
		
			function getCollectionListings222($action='view', $view_type='HD', $filterID=0, $cate_id='', $sub_cate_id='') {
		
			$this->load->model('jcartfashionmodel');
 $cate_id= $this->uri->segment(3);
$sub_cate_id= $this->uri->segment(4);
		$page = isset($_POST['page']) ? $_POST['page'] : 0;

		$rp = isset($_POST['rp']) ? $_POST['rp'] : 10;

		$sortname = isset($_POST['sortname']) ? $_POST['sortname'] : 'stock_number';

		$sortorder = isset($_POST['sortorder']) ? $_POST['sortorder'] : 'desc';

		$query = isset($_POST['query']) ? $_POST['query'] : '';

		$qtype = isset($_POST['qtype']) ? $_POST['qtype'] : 'stock_number';

		$results = $this->jcartfashionmodel->getStullerItemOvermountingRows($view_type, $filterID, $cate_id, $page, $rp, $sortname, $sortorder, $query, $qtype, $sub_cate_id);

		$delink_url = SITE_URL.'admin/deleteShapeLink/';



	/*	header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");

		header("Last-Modified: " . gmdate("D, d M Y H:i:s") . "GMT");

		header("Cache-Control: no-cache, must-revalidate");

		header("Pragma: no-cache");

		header("Content-type: text/x-json");*/

		$json = "";

		$json .= "{\n";

		$json .= "page: $page,\n";

		$json .= "total: " . $results['count'] . ",\n";

		$json .= "rows: [";

		$rc = false;

		$i = 0;



		foreach ($results['result'] as $row) {

			$items_image = stuller_fashionjew_imgs( $row['Images'] );   /// item jewelry section helper

			$item_image = $items_image[0];



			if( !empty($row['jew_image_url']) ) {

				$jewelry_img = addslashes($row['jew_image_url']);

				$image_file_name = $row['jew_image_url'];

			} else {

				if( $row['image1'] != '' ) {

					$jewelry_img = SITE_URL . 'images/' . addslashes($row['image1']);

					$image_file_name = $row['image1'];

				} else {

					if( file_exists('images/uploads/'.$row['item_sku'].'.jpg') ) {

						$jewelry_img = SITE_URL.'images/uploads/'.addslashes($row['item_sku'].'.jpg');

						$image_file_name = $row['item_sku'].'.jpg';

					} else {

						$jewelry_img = SITE_URL.'images/noimage_found_2.jpg';

						$image_file_name = '';

					}

				}

			}

			$item_image = $jewelry_img;

			$prod_name = $row['Description'];

			$item_shape = '';

			$detail_link = SITE_URL . "jcart_fashion_jewelry/stuller_items_detail_edit/" . $row['stock_number'];

			$etsy_detail_link = SITE_URL . 'jcart_fashion_jewelry/stuller_items_detail/'.$row['stock_number'].'?sendTo=etsy';

			$newTotalCarat = '';

			$new_center_carat = '';

			$oldCertView = '';

			$newCertView = '';

			if( $row['ebayid'] != '-2' ) {

				$ebayLink = 'http://cgi.ebay.com/ws/eBayISAPI.dll?ViewItem&item='.$row['ebayid'];

			} else {

				$ebayLink = '#';

			}

			$imgrow = $this->jcartfashionmodel->getMoreItemImgList($row['stock_number']);

			$item_profit = '';

			//$diamond_row = $this->jcartfashionmodel->getIndexDiamondDetail($row['diamond_lot_id'], 'lot');

			$pk_id = $row['stock_number'];

			$ebay_id   = 'ebay_'.$row['stock_number'];

			$amazon_id = 'amazon_'.$row['stock_number'];

			$sears_id  = 'sears_'.$row['stock_number'];

			$esty_id   = 'etsy_'.$row['stock_number'];

			$lst_id    = 'lst_'.$row['stock_number'];

			$ebay_h = 'ebay_h_'.$row['stock_number'];

			$ebay_c = 'ebay_c_'.$row['stock_number'];

			$amazon_h = 'amazon_h_'.$row['stock_number'];

			$amazon_c = 'amazon_c_'.$row['stock_number'];

			$sears_h = 'sears_h_'.$row['stock_number'];

			$sears_c = 'sears_c_'.$row['stock_number'];

			$esty_h = 'esty_h_'.$row['stock_number'];

			$esty_c = 'esty_c_'.$row['stock_number'];

			$lstdibbs_h = 'lstdibbs_h_'.$row['stock_number'];

			$lstdibbs_c = 'lstdibbs_c_'.$row['stock_number'];

			$check_box_class = 'class=\"bookid\"';



			if ($rc )

				$json .= ",";

				$json .= "\n {";



            $json .= "id:'" . $row['stock_number'] . "',";

            $json .= "cell:['<input type=\"checkbox\" ".$check_box_class." name=\"bookid[]\" value=\"".$row['stock_number']."\" />ID #: " . $row['stock_number'] . "<br /><a href=\'" .  $detail_link . "\'  class=\"edit\" style=\"color:red; font-weight:bold;\">Send to eBay</a><br /><a href=\'" .  $etsy_detail_link . "\'  class=\"edit\" style=\"color:red; font-weight:bold;\">Send to Etsy</a><br /><a href=\'" . $detail_link . "/view\' target=\"_blank\" class=\"edit\" style=\"font-weight:bold;\">Edit Details</a><br>". "<table class=\"set_ckbox_table\">". "</table>'";



			if($action == 'photogallery') {

				$json .= ",'<img src=\'" . addslashes($item_image) . "\' width=\'80\'><br />'";    

				$json .= ",'<img src=\'" . addslashes($item_image) . "\' width=\'80\'><br />'";  

				$json .= ",'" . addslashes( getMarketMoreImgView($imgrow['ebay_img2']) . '<input type="file" name="eb2_'.$pk_id.'" />' ) . "'";

				$json .= ",'" . addslashes( getMarketMoreImgView($imgrow['ebay_img3']) . '<input type="file" name="eb3_'.$pk_id.'" />' ) . "'";

				$json .= ",'" . addslashes( getMarketMoreImgView($imgrow['ebay_img4']) . '<input type="file" name="eb4_'.$pk_id.'" />' ) . "'";

				$json .= ",'" . addslashes( getMarketMoreImgView($imgrow['ebay_img5']) . '<input type="file" name="eb5_'.$pk_id.'" />' ) . "'";

				$json .= ",'" . addslashes( getMarketMoreImgView($imgrow['ebay_img6']) . '<input type="file" name="eb6_'.$pk_id.'" />' ) . "'";

			} else if($action == 'amazongallery') {

				$json .= ",'<img src=\'" . addslashes($item_image) . "\' width=\'80\'><br />'";

				$json .= ",'<img src=\'" . addslashes($item_image) . "\' width=\'80\'><br />'";

				$json .= ",'" . addslashes( getMarketMoreImgView($imgrow['amazon_img2']) . '<input type="file" name="amazon2_'.$pk_id.'" />' ) . "'";

				$json .= ",'" . addslashes( getMarketMoreImgView($imgrow['amazon_img3']) . '<input type="file" name="amazon3_'.$pk_id.'" />' ) . "'";

				$json .= ",'" . addslashes( getMarketMoreImgView($imgrow['amazon_img4']) . '<input type="file" name="amazon4_'.$pk_id.'" />' ) . "'";

				$json .= ",'" . addslashes( getMarketMoreImgView($imgrow['amazon_img5']) . '<input type="file" name="amazon5_'.$pk_id.'" />' ) . "'";

				$json .= ",'" . addslashes( getMarketMoreImgView($imgrow['amazon_img6']) . '<input type="file" name="amazon6_'.$pk_id.'" />' ) . "'";

			} else {

				$ringPrice = $row['price_website'];

				$check_cate = strchr($cate_id, 'Cross');

				if( empty($check_cate) ) {

					$semi_label = '';

				} else {

					$semi_label = 'Semi ';

				}



				$total_ring_diamond_price = $ringPrice;

				$center_carat_weight = $row['Weight'];



				$diamond_detail = '';

				$update_center_diamond = '';

				$where_dev_ebaycategories_cat	= array('category_id' => $row['subcategory']);

				$dev_ebaycategories_data		= $this->Catemodel->getdata_any_table_where($where_dev_ebaycategories_cat, 'dev_ebaycategories');



                $json .= ",'" . addslashes($row['item_title']) . " '";

                $json .= ",'" . addslashes($row['category']) . " '";

                $json .= ",'" . addslashes($row['item_title']) . " '";

                $json .= ",'<img src=\'" . addslashes($item_image) . "\' width=\'80\'><br /> " . ''.  "<a href=\"#javascript\" data-toggle=\"modal\" data-target=\"#jewelryimg_".$row['stock_number']."\">View Image</a>". "<br><a href=\"#javascript\" data-toggle=\"modal\" data-target=\"#videomodel_".$row['stock_number']."\">View Video</a>'";

                $json .= ",'" . addslashes($prod_name) . "<br><div class=\"text-center\"><b>".urldecode($cate_id)."<br> Price</b></div>". "<input type=\"text\" name=\"jitem_price\" id=\"over_mounting_price_".$row['stock_number']."\" onkeyup=\"updateJitemPriceMW(\'".$row['stock_number']."\')\" class=\"set_carat_field\" value=\"".$total_ring_diamond_price."\" />'";

                if($row['category'] == '740520120'){

                    $json .= ",'$" . addslashes(number_format($total_ring_diamond_price - ($total_ring_diamond_price/2.5) , 2)) . " '";

                }else{

                    $json .= ",'$" . addslashes(number_format($total_ring_diamond_price - ($total_ring_diamond_price/3) , 2)) . " '";

                }



				$json .= ",'". addslashes($row['total_carats']) ." <div class=\"modal fade jewitem_model\" style=\"width: 100% !important;\" id=\"jewelryimg_".$row['stock_number']."\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\"><div class=\"modal-dialog\"><div class=\"modal-content\"><div class=\"modal-header\" style=\"width: 100% !important;\"><button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button><h4 class=\"modal-title ringProdTitle\" id=\"myModalLabel\" style=\"text-align:left;\">Item: ".$prod_name."</h4></div><div class=\"modal-body\"><div class=\"vide_view_block set_imgview\"><img src=\'".$item_image."\' alt=\'".$prod_name."\' /></div><br></div></div></div></div>'";



                $json .= ",'" . addslashes($row['center_stone_sizes']) . " '";

                $json .= ",'" . addslashes($row['metal_type']) . " '";

			}

			$json .= "]";

			$json .= "}";

			$rc = true;

			$i = $i + 1;

		}

		$json .= "]\n";

		$json .= "}";

		echo $json;

	}

		
	function getCollectionListings11($action='view', $view_type='HD', $filterID=0, $cate_id='', $sub_cate_id='') {
		
			$this->load->model('jcartfashionmodel');
 $cate_id= $this->uri->segment(3);
$sub_cate_id= $this->uri->segment(4);

		/*$page = isset($_POST['page']) ? $_POST['page'] : 0;

		$rp = isset($_POST['rp']) ? $_POST['rp'] : 10;

		$sortname = isset($_POST['sortname']) ? $_POST['sortname'] : 'stock_number';

		$sortorder = isset($_POST['sortorder']) ? $_POST['sortorder'] : 'desc';

		$query = isset($_POST['query']) ? $_POST['query'] : '';*/

		$qtype = isset($_POST['qtype']) ? $_POST['qtype'] : 'stock_number';

		 $results = $this->jcartfashionmodel->getStullerItemOvermountingRows($view_type, $filterID, $cate_id, $page, $rp, $sortname, $sortorder, $query, $qtype, $sub_cate_id);
		 
		 
		echo "<pre>";
		print_r($results);
		exit;
		 
		 
		    $this->load->view('diamond/partials/jewelry_card', ['product' => $results, 'position_end' => $is_position_end], true);
		
		

		
	}

		function filterovernight(){
			
			 $data['cate_id']= $this->uri->segment(3);
$data['sub_cate_id']= $this->uri->segment(4);

			 $this->load->view('diamond/overnight',$data);
			
			
		}
} 

?>
