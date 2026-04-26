<?php 
class Cartmodel extends CI_Model {

 	function __construct(){
		parent::__construct();
 	}

	function addloosediamond($lot,$addoption,$price,$dsize){
	    $user = $this->session->userdata('user');
        $user_id = isset($user->id) ? $user->id : 0;
		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE lot = '".$lot."' AND user_id = '".$user_id."'";
 		$result = 	$this->db->query($qry);
 		$isexist = $result->result_array();	

 		if(sizeof($isexist) < 1){ 
			$isinsert = $this->db->insert($this->config->item('table_perfix').'cart',array('sessionid' => $this->session->session_data['session_id'],'lot' => $lot,'addoption' => $addoption,'price' => $price,'totalprice'=> $price,'dsize'=> $dsize));

	 		if($isinsert) $return =  'success';
	 		else $return = 'fail';
 		}
 		else $return = 'exist';

 		return $return;
 	}

	function adddiamondpendant($lot,$settings,$addoption,$price,$dsize,$chsize){
	    $user = $this->session->userdata('user');
        $user_id = isset($user->id) ? $user->id : 0;
		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE lot = '".$lot."' AND user_id = '".$user_id."' AND pendantsetting = '".$settings."'";
		$result = 	$this->db->query($qry);
		$isexist = $result->result_array();	

		if(sizeof($isexist) < 1){ 
			$isinsert = $this->db->insert($this->config->item('table_perfix').'cart',array('sessionid' => $this->session->session_data['session_id'],'lot'=> $lot,'pendantsetting' => $settings,'addoption' => $addoption,'price'=> $price,'totalprice'=> $price,'dsize'=> $dsize,'chain_size'=> $chsize));
	 		if($isinsert) $return =  'success';
	 		else $return = 'fail';
		}
 		else $return = 'exist';

 		return $return;
 	}

	/* get diamond detail */
	function getrapnet_diamond_detail($id) {
		$sql = "SELECT * FROM ".$this->config->item('table_perfix')."rapproduct WHERE lot = '".$id."' limit 1";
		$qry = 	$this->db->query($sql);
		$result = $qry->result_array();

		return $result;
	}

	function add3stonediamondpendant($lot,$sidestone1,$sidestone2,$settings,$addoption,$price,$size,$chain_size){
	    $user = $this->session->userdata('user');
        $user_id = isset($user->id) ? $user->id : 0;
		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE lot = '".$lot."' AND pendantsetting = '".$settings."' AND sidestone1 = '".$sidestone1."' AND sidestone2 = '".$sidestone2."' AND user_id = '".$user_id."'";
		$result = 	$this->db->query($qry);
		$isexist = $result->result_array();
		$vendorname = $this->session->userdata('vendorname');
		$vendorsname =  ( !empty($vendorname) ? $vendorname : '' );

		if(sizeof($isexist) < 1){
			$isinsert = $this->db->insert($this->config->item('table_perfix').'cart',
				array(
				'sessionid' => $this->session->session_data['session_id'],
            	'user_id'    => $user_id,
				'lot' 		=> $lot,
				'sidestone1'=> $sidestone1,
				'sidestone2'=> $sidestone2,
				'pendantsetting' => $settings,
				'addoption' => $addoption,
				'price'		=> $price,
				'totalprice'=> $price,
				'chain_size'=> $chain_size,
				'vendorname'=> $vendorsname,
				'dsize'=> $dsize
				)
			);
	 		if($isinsert) $return =  'success';
	 		else $return = 'fail';
 		}
 		else $return = 'exist';

 		return $return;
 	}

 	function addring($lot,$stockno,$addoption,$price,$dsize,$item_metal,$image_url,$sett_price){
	    $user = $this->session->userdata('user');
        $user_id = isset($user->id) ? $user->id : 0;
		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE lot = '".$lot."' AND ringsetting = '".$stockno."' AND user_id = '".$user_id."'";
 		$result = 	$this->db->query($qry);
 		$isexist = $result->result_array();
 		$vendorname = $this->session->userdata('vendorname');
		$vendor_name = ( !empty($vendorname) ? $vendorname : '' );

 		if(sizeof($isexist) < 1){
			$isinsert = $this->db->insert($this->config->item('table_perfix').'cart',
				array(
				'sessionid' => $this->session->session_data['session_id'],
            	'user_id'    => $user_id,
				'lot' 		=> $lot,
				'ringsetting' => $stockno,
				'addoption' => $addoption,
				'price'		=> $price,
				'setting_price'	=> $sett_price,
				'totalprice'=> $price,
				'dsize'=> $dsize,
				'vendorname'=> $vendor_name,
				'item_metal'=> $item_metal,
				'image_url'=> $image_url
				)
			);
	 		if($isinsert) $return =  'success';
	 		else $return = 'fail';
 		}
 		else $return = 'exist';

 		return $return;
 	}

	function addproduct($lot,$stockno,$addoption,$price,$dsize){
	    $user = $this->session->userdata('user');
        $user_id = isset($user->id) ? $user->id : 0;
 		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE lot = '".$lot."' AND user_id = '".$user_id."'";
 		$result = 	$this->db->query($qry);
 		$isexist = $result->result_array();

 		if(sizeof($isexist) < 1){
            $isinsert = $this->db->insert($this->config->item('table_perfix').'cart',
            	array(
            		'sessionid'  => $this->session->session_data['session_id'],
            		'user_id'    => $user_id,
            		'lot'        => $lot,
            		'addoption'  => $addoption,
            		'price'      => $price,
            		'totalprice' => $price,
            		'dsize'      => $dsize
            	)
            );
			if($isinsert) $return =  'success';
	 		else $return = 'fail';
 		}
 		else $return = 'exist';

 		return $return;
 	}

	function addearring($lot,$stockno,$addoption,$price,$sidestone1,$sidestone2,$dsize){
	    $user = $this->session->userdata('user');
        $user_id = isset($user->id) ? $user->id : 0;
 		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE lot = '".$lot."' AND sidestone1 = '".$sidestone1."' AND sidestone2 = '".$sidestone2."' AND earringsetting = '".$stockno."' AND user_id = '".$user_id."'";
 		$result = 	$this->db->query($qry);
 		$isexist = $result->result_array();

		$uniqu_finding = $this->session->userdata('unique_finding');
		$unique_finding = ( !empty($uniqu_finding) ? $uniqu_finding : '' );
 		if(sizeof($isexist) < 1){
			$isinsert = $this->db->insert($this->config->item('table_perfix').'cart',
				array(
					'sessionid' => $this->session->session_data['session_id'],
            	    'user_id'    => $user_id,
					'lot' 		=> $lot,
					'earringsetting' => $stockno,
					'addoption' => $addoption,
					'price'		=> $price,
					'totalprice'=> $price,
					'sidestone1'=> $sidestone1,
					'sidestone2'=> $sidestone2,
					'dsize'=> $dsize,
					'earing_type'=> $unique_finding
				)
			);
	 		if($isinsert) $return =  'success';
	 		else $return = 'fail';
 		}
 		else $return = 'exist';

 		return $return;
 	}

	function adddiamondstudearring($stockno,$addoption,$price,$dsize){
	    $user = $this->session->userdata('user');
        $user_id = isset($user->id) ? $user->id : 0;
 		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE studearring = ".$stockno." AND user_id = '".$user_id."'";
 		$result = 	$this->db->query($qry);
 		$isexist = $result->result_array();

 		if(sizeof($isexist) < 1){
			$isinsert = $this->db->insert($this->config->item('table_perfix').'cart',
				array(
					'sessionid' => $this->session->session_data['session_id'],
            	    'user_id'    => $user_id,
					'studearring' => $stockno,
					'addoption' => $addoption,
					'price'		=> $price,
					'totalprice'=> $price,
					'dsize'=> $dsize
				)
			);
	 		if($isinsert) $return =  'success';
	 		else $return = 'fail';
 		}
 		else $return = 'exist';

 		return $return;
	}

	function add3stonering($lot, $sidestoen1, $sidestone2, $stockno,$addoption,$price,$dsize,$imgURL,$iteMetal,$chsize){
	    $user = $this->session->userdata('user');
        $user_id = isset($user->id) ? $user->id : 0;
		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE lot = '".$lot."' AND ringsetting = '".$stockno."' AND sidestone1 = '".$sidestoen1."' AND sidestone2 = '".$sidestone2."' AND user_id = '".$user_id."'";
 		$result = 	$this->db->query($qry);
 		$isexist = $result->result_array();
		$build_3stone = $this->session->userdata('build_3stone');
		$stoneType = ( !empty($build_3stone) ? $build_3stone : '3D' );
		$vendorname = $this->session->userdata('vendorname');
		$vendorsname =  ( !empty($vendorname) ? $vendorname : '' );

 		if(sizeof($isexist) < 1){
			$isinsert = $this->db->insert($this->config->item('table_perfix').'cart',
				array(
				'sessionid' => $this->session->session_data['session_id'],
            	'user_id'    => $user_id,
				'lot' 		=> $lot,
				'sidestone1'=> $sidestoen1,
				'sidestone2'=> $sidestone2,
				'ringsetting'=> $stockno,
				'addoption' => $addoption,
				'price'		=> $price,
				'totalprice'=> $price,
				'image_url'=> $imgURL,
				'item_metal'=> $iteMetal,
				'item_type'=> '',
				'chain_size'=> $chsize,
				'dsize'=> $dsize,
				'stone_type'=> $stoneType,
				'vendorname'=> $vendorsname,
				'default_metal'=> $this->session->userdata('default_metal'),
				'default_ringsize'=> $this->session->userdata('default_ringsize')
				)
			);
			$this->session->unset_userdata('build_3stone');
			$this->session->unset_userdata('default_metal');
			$this->session->unset_userdata('default_ringsize');

	 		if($isinsert) $return =  'success';
	 		else $return = 'fail';
 		}
 		else $return = 'exist';

 		return $return;
	}

 	function clearinvalidcart(){
 		//delete FROM `dev_cart` WHERE `sessionid` NOT IN (select session_id from dev_sessions)
 		//$this->db->delete
 	}

    function getitemsbysessionid($confirm = '') {
        $sessionid = session_id();
        $item_status = (!empty($confirm) ? 'B' : 'C');
        $user = $this->session->userdata('user');
        $user_id = isset($user->id) ? $user->id : 0;

        $table_prefix = config_item('table_perfix');
        $table = $table_prefix . "cart";

        if ($user_id == 0) {
            $qry = "SELECT * FROM {$table} WHERE sessionid = ? AND buy_status = ?";
            $params = [$sessionid, $item_status];
        } else {
            $qry = "SELECT * FROM {$table} WHERE user_id = ? AND buy_status = ?";
            $params = [$user_id, $item_status];
        }

        $return = $this->db->query($qry, $params);
        $result = $return->result_array();
    
        return !empty($result) ? $result : false;
    }
	
    function clearCartBySession() {
        $user = $this->session->userdata('user');
        $user_id = isset($user->id) ? $user->id : 0;
    
        if ($user_id > 0) {
            $this->db->where('user_id', $user_id);
            $this->db->delete('dev_cart');
        }
    }

	function update_cart_status() {
		$sessionid = $this->session->session_data['session_id'];
	    $user = $this->session->userdata('user');
        $user_id = isset($user->id) ? $user->id : 0;

		$this->db->query( "UPDATE dev_cart SET buy_status = 'B' WHERE user_id = '{$user_id}'" );
	}

	function updatecartbyid($id,$price,$qty,$dsize=''){ 
 		$this->db->where('id',$id);
		if( !empty($dsize) ) {
			$update_array = array('totalprice'=> $price, 'quantity' => $qty, 'dsize'=> $dsize);
		} else {
			$update_array = array('quantity' => $qty);
		}
		$success = $this->db->update($this->config->item('table_perfix').'cart',$update_array);
		if($success){
			return true;
		}else {
			return false;
		}
 	}

 	function deletcartitembyid($id){
		$qry = "DELETE FROM ".$this->config->item('table_perfix')."cart WHERE id = ".$id;
		$result = $this->db->query($qry);
		return $result;
 	}

	function addwatch($stockno,$addoption,$price,$dsize){
	    $user = $this->session->userdata('user');
        $user_id = isset($user->id) ? $user->id : 0;
 		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE watchid = ".$stockno." AND user_id = '".$user_id."'";
 		$result = 	$this->db->query($qry);
 		$isexist = $result->result_array();

 		if(sizeof($isexist) < 1){
			$isinsert = $this->db->insert($this->config->item('table_perfix').'cart',
				array(
				'sessionid' => $this->session->session_data['session_id'],
            	'user_id'    => $user_id,
				'watchid' => $stockno,
				'addoption' => $addoption,
				'price'		=> $price,
				'totalprice'=> $price,
				'dsize'=> $dsize
				)
			);
	 		if($isinsert) $return =  'success';
	 		else $return = 'fail';
 		}
 		else $return = 'exist';

 		return $return;
	}

	/** 23-09-2013**/
	function addjewellery($stockno,$addoption,$price,$dsize){
	    $user = $this->session->userdata('user');
        $user_id = isset($user->id) ? $user->id : 0;
 		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE jeweleryid = ".$stockno." AND user_id = '".$user_id."'";
 		$result = 	$this->db->query($qry);
 		$isexist = $result->result_array();

 		if(sizeof($isexist) < 1){
			$isinsert = $this->db->insert($this->config->item('table_perfix').'cart',
				array(
				'sessionid' => $this->session->session_data['session_id'],
            	'user_id'    => $user_id,
				'jeweleryid' => $stockno,
				'addoption' => $addoption,
				'price'		=> $price,
				'totalprice'=> $price,
				'dsize'=> $dsize
				)
			);
	 		if($isinsert) $return =  'success';
	 		else $return = 'fail';
 		}
 		else $return = 'exist';

 		return $return;
	}
	
    function getTableData($id = 0, $tableName = 'dev_engagement_rings')
    {
        if (empty($tableName)) {
            $tableName = 'dev_engagement_rings';
        }
    
        $primaryKeys = [
            'dev_engagement_rings'       => 'id',
            'dev_lab_diamonds'           => 'id',
            'dev_natural_diamonds'       => 'id',
            'dev_color_lab_diamonds'     => 'id',
            'dev_color_natural_diamonds' => 'id',
            'dev_index' => 'uid', 
            'dev_jewelries_new'          => 'stock_number'
        ];
    
        $pk = isset($primaryKeys[$tableName]) ? $primaryKeys[$tableName] : 'id';
    
        $this->db->where($pk, $id);
        $this->db->order_by($pk, 'DESC');
        $this->db->limit(1);
    
        $query = $this->db->get($tableName);
        $result = $query->row_array();
    
        return !empty($result) ? $result : false;
    }

}
?>