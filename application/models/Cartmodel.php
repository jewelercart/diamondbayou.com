<?php 
class Cartmodel extends CI_Model {

 	function __construct(){
		parent::__construct();
 	}

	function addloosediamond($lot,$addoption,$price,$dsize){
	    $user = $this->session->userdata('user');
        $user_id = isset($user->id) ? $user->id : 0;
		$sessionid = $this->session->session_data['session_id'];
		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE lot = ? AND ".($user_id ? "user_id = ?" : "sessionid = ?");
 		$result = 	$this->db->query($qry, array($lot, $user_id ? $user_id : $sessionid));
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
		$sessionid = $this->session->session_data['session_id'];
		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE lot = ? AND pendantsetting = ? AND ".($user_id ? "user_id = ?" : "sessionid = ?");
		$result = 	$this->db->query($qry, array($lot, $settings, $user_id ? $user_id : $sessionid));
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
		$sessionid = $this->session->session_data['session_id'];
		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE lot = ? AND pendantsetting = ? AND sidestone1 = ? AND sidestone2 = ? AND ".($user_id ? "user_id = ?" : "sessionid = ?");
		$result = 	$this->db->query($qry, array($lot, $settings, $sidestone1, $sidestone2, $user_id ? $user_id : $sessionid));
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
		$sessionid = $this->session->session_data['session_id'];
		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE lot = ? AND ringsetting = ? AND ".($user_id ? "user_id = ?" : "sessionid = ?");
		$result = 	$this->db->query($qry, array($lot, $stockno, $user_id ? $user_id : $sessionid));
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
 		$sessionid = $this->session->session_data['session_id'];
 		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE lot = ? AND ".($user_id ? "user_id = ?" : "sessionid = ?");
 		$result = 	$this->db->query($qry, array($lot, $user_id ? $user_id : $sessionid));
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
		$sessionid = $this->session->session_data['session_id'];
		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE lot = ? AND sidestone1 = ? AND sidestone2 = ? AND earringsetting = ? AND ".($user_id ? "user_id = ?" : "sessionid = ?");
		$result = 	$this->db->query($qry, array($lot, $sidestone1, $sidestone2, $stockno, $user_id ? $user_id : $sessionid));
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
 		$sessionid = $this->session->session_data['session_id'];
 		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE studearring = ? AND ".($user_id ? "user_id = ?" : "sessionid = ?");
 		$result = 	$this->db->query($qry, array($stockno, $user_id ? $user_id : $sessionid));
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
		$sessionid = $this->session->session_data['session_id'];
		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE lot = ? AND ringsetting = ? AND sidestone1 = ? AND sidestone2 = ? AND ".($user_id ? "user_id = ?" : "sessionid = ?");
		$result = 	$this->db->query($qry, array($lot, $stockno, $sidestoen1, $sidestone2, $user_id ? $user_id : $sessionid));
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

    function getitemsbysessionid($confirm = '', $order_type = null) {
        $sessionid = isset($this->session->session_data['session_id']) ? $this->session->session_data['session_id'] : session_id();
        $item_status = (!empty($confirm) ? 'B' : 'C');
        $table_prefix = config_item('table_perfix');
        $table = $table_prefix . "cart";

        // A logged-in user may have years of abandoned/test rows. Loading
        // every unfinished row by user_id made checkout render thousands of
        // products and eventually fail with a database error/504. The cart
        // is created under the active session before and after sign-in, so
        // checkout must read only that browser session's rows.
        $qry = "SELECT * FROM {$table} WHERE sessionid = ? AND buy_status = ?";
        $params = [$sessionid, $item_status];

        // Wholesale (affiliate) items are explicitly tagged order_type = 'W'.
        // Builder/retail items leave order_type NULL. Keep the two carts apart
        // for the same guest/user session instead of merging them.
        if ($order_type === 'W') {
            $qry .= " AND order_type = ?";
            $params[] = 'W';
        } else {
            $qry .= " AND (order_type IS NULL OR order_type != 'W')";
        }

        $qry .= " ORDER BY id ASC LIMIT 100";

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
 		$sessionid = $this->session->session_data['session_id'];
 		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE watchid = ? AND ".($user_id ? "user_id = ?" : "sessionid = ?");
 		$result = 	$this->db->query($qry, array($stockno, $user_id ? $user_id : $sessionid));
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
 		$sessionid = $this->session->session_data['session_id'];
 		$qry = "SELECT * FROM ".$this->config->item('table_perfix')."cart WHERE jeweleryid = ? AND ".($user_id ? "user_id = ?" : "sessionid = ?");
 		$result = 	$this->db->query($qry, array($stockno, $user_id ? $user_id : $sessionid));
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
	
    /**
     * Builder items (ring, earring, three-stone, pendant) are saved without a
     * table_name, so the basket cannot describe them from a product table.
     * Build the display fields from the chosen setting and diamond(s) instead.
     * Returns null for any other cart row.
     */
    function describeBuilderItem($item)
    {
        if (!empty($item['table_name'])) {
            return null;
        }
        $get = function ($table, $col, $val) {
            $q = $this->db->from($table)->where($col, $val)->limit(1)->get();
            $r = $q ? $q->row_array() : array();
            return $r ? $r : array();
        };

        $lot     = isset($item['lot']) ? $item['lot'] : '';
        $diamond = $lot !== '' ? $get('dev_index', 'lot', $lot) : array();
        $out     = array('name' => '', 'sku' => '', 'image' => '', 'url' => '', 'lines' => array(), 'diamond' => $diamond);
        $carat   = !empty($diamond['carat']) ? rtrim(rtrim(number_format((float) $diamond['carat'], 2), '0'), '.') . '-Carat ' : '';
        $shape   = !empty($diamond['shape']) ? strtoupper($diamond['shape']) . ' ' : '';

        if (!empty($item['pendantsetting'])) {
            $set = $get('dev_pendantsettings', 'id', $item['pendantsetting']);
            $out['name'] = trim($carat . $shape . 'Diamond Pendant');
            $out['sku']  = 'Pendant ' . (isset($set['stock_number']) ? $set['stock_number'] : $item['pendantsetting']) . ' / Lot ' . $lot;
            $out['image'] = !empty($set['small_image']) ? base_url($set['small_image']) : '';
            $out['lines']['Setting'] = isset($set['description']) ? $set['description'] : '';
            $out['lines']['Metal']   = isset($set['metal']) ? ucfirst($set['metal']) : '';
            if (!empty($item['chain_size']) && $item['chain_size'] !== 'undefined') {
                $out['lines']['Chain'] = $item['chain_size'];
            }
        } elseif (!empty($item['earringsetting'])) {
            $set = $get('dev_earringsettings', 'id', $item['earringsetting']);
            $out['name'] = trim($carat . $shape . 'Diamond Earrings');
            $pair = array_values(array_unique(array_filter(array($lot, isset($item['sidestone1']) ? $item['sidestone1'] : '', isset($item['sidestone2']) ? $item['sidestone2'] : ''))));
            $out['sku']  = 'Earring ' . $item['earringsetting'] . ' / Lots ' . implode(' & ', $pair);
            $out['image'] = !empty($set['small_image']) ? base_url($set['small_image']) : '';
            $out['lines']['Style'] = isset($set['style']) ? ucfirst($set['style']) : '';
            $out['lines']['Metal'] = isset($set['metal']) ? ucfirst($set['metal']) : '';
        } elseif (!empty($item['ringsetting'])) {
            if (isset($item['addoption']) && $item['addoption'] === 'tothreestone') {
                $set = $get('dev_rings', 'stock_number', $item['ringsetting']);
            } elseif (is_numeric($item['ringsetting'])) {
                $set = $get('dev_engagement_rings', 'id', $item['ringsetting']);
            } else {
                // The ring builder saves the ring's first image filename (often cut off) instead of its id.
                $q   = $this->db->from('dev_engagement_rings')->like('image', $item['ringsetting'], 'after')->limit(1)->get();
                $set = $q ? $q->row_array() : array();
                $set = $set ? $set : array();
            }
            $three = !empty($item['sidestone1']) || !empty($item['sidestone2']);
            $base  = !empty($set['name']) ? $set['name'] : (!empty($set['description']) ? $set['description'] : 'Ring');
            $out['name'] = trim($base . ($three ? ' - Three Stone' : '') . ($carat !== '' ? ' with ' . trim($carat, '- ') . ' ' . trim($shape) . ' Diamond' : ''));
            $out['sku']  = (!empty($set['item_number']) ? $set['item_number'] : 'Ring ' . $item['ringsetting']) . ' / Lot ' . $lot;
            $out['image'] = (!empty($item['image_url']) && preg_match('#^https?://#', $item['image_url'])) ? $item['image_url'] : '';
            if (isset($item['addoption']) && $item['addoption'] === 'tothreestone') {
                $ringImage = !empty($set['big_image']) ? $set['big_image'] : (!empty($set['image']) ? $set['image'] : '');
                $ringPath = 'images/rings/' . ltrim($ringImage, '/');
                if ($ringImage !== '' && is_file(FCPATH . $ringPath)) {
                    $out['image'] = base_url($ringPath);
                } elseif ($out['image'] === '') {
                    $out['image'] = base_url('img/threstone/rw2_noimg.jpg');
                }
            }
            $out['lines']['Metal'] = !empty($item['item_metal']) && $item['item_metal'] !== 'undefined' ? $item['item_metal'] : (!empty($set['metal']) ? $set['metal'] : '');
            if ($three) {
                $out['lines']['Side stones'] = trim($item['sidestone1'] . ' ' . $item['sidestone2']);
            }
        } elseif (isset($item['addoption']) && $item['addoption'] === 'addloosediamond') {
            $out['name'] = trim($carat . $shape . 'Loose Diamond');
            $out['sku']  = 'Lot ' . $lot;
        } elseif (isset($item['addoption']) && $item['addoption'] === 'addtoproduct') {
            $out['name'] = 'Product ' . $lot;
            $out['sku']  = (string) $lot;
        } else {
            return null;
        }

        $out['lines'] = array_filter($out['lines'], 'strlen');
        $labels = array('shape' => 'shape', 'carat' => 'carat', 'color' => 'color', 'clarity' => 'clarity', 'cut' => 'cut');
        foreach ($labels as $k => $label) {
            if (isset($diamond[$k]) && $diamond[$k] !== '') {
                $out['lines']['Diamond ' . $label] = trim((string) $diamond[$k]);
            }
        }
        return $out;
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
            'dev_jewelries_new'          => 'stock_number',
            'dev_jewelries'              => 'stock_number',
            'dev_stuller'                => 'stuller_id',
        ];

        if (isset($primaryKeys[$tableName])) {
            $pk = $primaryKeys[$tableName];
        } elseif ($this->db->field_exists('id', $tableName)) {
            // Vendor import tables vary in schema across environments; only
            // trust the 'id' guess if the table actually has that column,
            // otherwise fall back to the table's real primary key.
            $pk = 'id';
        } else {
            $fields = $this->db->field_data($tableName);
            $pk = 'id';
            foreach ($fields as $field) {
                if (!empty($field->primary_key)) {
                    $pk = $field->name;
                    break;
                }
            }
        }

        $this->db->where($pk, $id);
        $this->db->order_by($pk, 'DESC');
        $this->db->limit(1);
    
        $query = $this->db->get($tableName);
        $result = $query->row_array();
    
        return !empty($result) ? $result : false;
    }

}
?>
