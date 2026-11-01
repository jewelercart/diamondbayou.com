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

        // Some production databases predate the optional order_type column.
        // Only apply the retail/wholesale split when the schema supports it;
        // otherwise the session filter above remains the safe legacy behavior.
        if ($this->db->field_exists('order_type', $table)) {
            if ($order_type === 'W') {
                $qry .= " AND order_type = ?";
                $params[] = 'W';
            } else {
                $qry .= " AND (order_type IS NULL OR order_type != 'W')";
            }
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
		$id = (int) $id;
		if ($id <= 0) return false;

		$sessionid = (string) $this->session->session_data['session_id'];

		$this->db->where('id', $id);
		// The cart page itself is session-scoped, including after login. Delete
		// only a row visible in this browser's current cart.
		$this->db->where('sessionid', $sessionid);
		$this->db->delete($this->config->item('table_perfix').'cart');
		return $this->db->affected_rows() > 0;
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

        $lot = isset($item['lot']) ? trim((string) $item['lot']) : '';

        // Builder selections use the same approved inventory as builder search.
        $this->load->model('Diamondmodel');
        $diamond = $lot !== '' ? $this->Diamondmodel->getBuilderDiamondByLot($lot) : array();

        // Normalize the fixed inventory column names to the legacy names used
        // by the builder/cart templates.
        if ($diamond) {
            if (empty($diamond['lot']) && !empty($diamond['sku'])) $diamond['lot'] = $diamond['sku'];
            if (empty($diamond['price']) && isset($diamond['retail_price'])) $diamond['price'] = $diamond['retail_price'];
            if (empty($diamond['Cert_n']) && !empty($diamond['certificate_number'])) $diamond['Cert_n'] = $diamond['certificate_number'];
        }

        $out = array(
            'name' => '', 'sku' => '', 'image' => '', 'url' => '',
            'lines' => array(), 'diamond' => $diamond,
            'setting' => array(), 'diamond_component' => array(), 'side_components' => array(), 'included_sides' => false
        );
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
            $setImage = !empty($set['small_image']) ? trim((string)$set['small_image']) : '';
            $out['image'] = preg_match('#^https?://#i', $setImage) ? $setImage
                : ($setImage !== '' ? base_url(ltrim($setImage, '/')) : '');
            $out['pair_components'] = array();
            foreach (array_slice($pair, 0, 2) as $pairLot) {
                $pairStone = $this->Diamondmodel->getBuilderDiamondByLot($pairLot);
                $out['pair_components'][] = array(
                    'lot' => $pairLot,
                    'shape' => !empty($pairStone['shape']) ? $pairStone['shape'] : (!empty($diamond['shape']) ? $diamond['shape'] : ''),
                    'image' => !empty($pairStone['image_url']) ? $pairStone['image_url']
                        : (!empty($pairStone['actual_image']) ? $pairStone['actual_image'] : (!empty($pairStone['image']) ? $pairStone['image'] : ''))
                );
            }
            $out['lines']['Style'] = isset($set['style']) ? ucfirst($set['style']) : '';
            $out['lines']['Metal'] = isset($set['metal']) ? ucfirst($set['metal']) : '';
        } elseif (!empty($item['ringsetting'])) {
            $set = array();
            if (strpos((string) $item['ringsetting'], 'overnight-') === 0) {
                $overnightId = (int) substr((string) $item['ringsetting'], strlen('overnight-'));
                $set = $get('overnight_mounting_api', 'id', $overnightId);
                if ($set) {
                    $set['name'] = !empty($set['name']) ? $set['name'] : 'Overnight ring setting';
                    $set['item_number'] = !empty($set['sku']) ? $set['sku'] : $item['ringsetting'];
                }
            } elseif (isset($item['addoption']) && $item['addoption'] === 'tothreestone') {
                $set = $get('dev_rings', 'stock_number', $item['ringsetting']);
            } elseif (is_numeric($item['ringsetting'])) {
                // Unique settings are stored in dev_us; dev_engagement_rings
                // contains mapped Costar/Overnight products. Check both.
                $set = $get('dev_us', 'id', $item['ringsetting']);
                if (!$set) $set = $get('dev_engagement_rings', 'id', $item['ringsetting']);
                if (!$set) $set = $get('dev_engagement_rings', 'dev_us_id', $item['ringsetting']);
            } else {
                // Some historical rows contain the public item number instead
                // of the database id. Never expose a URL fragment as a ring id.
                if (!preg_match('#^https?:?$#i', (string) $item['ringsetting'])) {
                    $set = $get('dev_us', 'name', $item['ringsetting']);
                    if (!$set) $set = $get('dev_engagement_rings', 'item_number', $item['ringsetting']);
                }
            }
            $ringFields = $this->session->userdata('rqring_fields');
            $ringFields = is_array($ringFields) ? $ringFields : array();
            if (!$set) {
                $sessionRingId = trim((string) $this->session->userdata('ringID'));
                if ($sessionRingId !== '' && !preg_match('#^https?:?#i', $sessionRingId)) {
                    if (strpos($sessionRingId, 'overnight-') === 0) {
                        $set = $get('overnight_mounting_api', 'id', (int) substr($sessionRingId, strlen('overnight-')));
                    } elseif (is_numeric($sessionRingId)) {
                        $set = $get('dev_us', 'id', $sessionRingId);
                        if (!$set) $set = $get('dev_engagement_rings', 'id', $sessionRingId);
                    }
                }
            }
            if (!$set && !empty($ringFields['lot_id'])) {
                $set = $get('dev_us', 'id', $ringFields['lot_id']);
                if (!$set) $set = $get('dev_us', 'style_group', $ringFields['lot_id']);
                if (!$set) $set = $get('dev_us', 'name', $ringFields['lot_id']);
                if (!$set) $set = $get('dev_engagement_rings', 'id', $ringFields['lot_id']);
                if (!$set) $set = $get('dev_engagement_rings', 'dev_us_id', $ringFields['lot_id']);
                if (!$set) $set = $get('dev_engagement_rings', 'item_number', $ringFields['lot_id']);
            }
            if (!$set) {
                // Last-resort recovery for historical cart rows whose setting
                // id was replaced by an image URL. Match only the image's base
                // filename so host/protocol differences do not matter.
                $settingImages = array(
                    isset($item['image_url']) ? $item['image_url'] : '',
                    isset($ringFields['image_vurl']) ? $ringFields['image_vurl'] : '',
                    isset($item['ringsetting']) ? $item['ringsetting'] : ''
                );
                foreach ($settingImages as $settingImage) {
                    $imagePath = parse_url(urldecode((string) $settingImage), PHP_URL_PATH);
                    $imageName = basename((string) $imagePath);
                    if ($imageName === '' || $imageName === '.' || strlen($imageName) < 4) continue;

                    foreach (array(array('dev_engagement_rings', 'image'), array('dev_engagement_rings', 'image_path'), array('dev_us', 'image')) as $imageSource) {
                        $q = $this->db->from($imageSource[0])->like($imageSource[1], $imageName)->limit(1)->get();
                        $set = $q ? $q->row_array() : array();
                        if ($set) break 2;
                    }
                }
            }
            $three = !empty($item['sidestone1']) || !empty($item['sidestone2'])
                || (isset($item['addoption']) && $item['addoption'] === 'tothreestone');
            if ($three && strpos((string) $item['ringsetting'], 'overnight-') === 0) {
                $this->load->model('Ringbuildermodel');
                $out['included_sides'] = $this->Ringbuildermodel->includedSideDiamonds($set);
            }
            $base  = !empty($set['name']) ? $set['name'] : (!empty($set['description']) ? $set['description'] : 'Ring');
            $out['name'] = $three ? 'Three-Stone Diamond Ring' : 'Diamond Engagement Ring';
            $settingId = '';
            foreach (array('item_number', 'sku', 'item_sku', 'name', 'style_group', 'id') as $settingIdField) {
                if (!empty($set[$settingIdField])) {
                    $settingId = trim((string) $set[$settingIdField]);
                    break;
                }
            }
            if ($settingId === '' && !empty($ringFields['lot_id']) && !preg_match('#^https?:?#i', (string) $ringFields['lot_id'])) {
                $settingId = trim((string) $ringFields['lot_id']);
            }
            if ($settingId === '') {
                $sessionRingId = trim((string) $this->session->userdata('ringID'));
                if ($sessionRingId !== '' && !preg_match('#^https?:?#i', $sessionRingId)) $settingId = $sessionRingId;
            }
            if ($settingId === '' && !preg_match('#^https?:?#i', (string) $item['ringsetting'])) {
                $settingId = $item['ringsetting'];
            }
            $out['sku'] = ($settingId !== '' ? 'Ring ' . $settingId . ' / ' : '') . 'Lot ' . $lot;

            $storedImage = !empty($item['image_url']) ? trim((string) $item['image_url']) : '';
            if (!preg_match('#^https?://.+#i', $storedImage) && !empty($ringFields['image_vurl'])) {
                $storedImage = trim((string) $ringFields['image_vurl']);
            }
            $out['image'] = preg_match('#^https?://.+#i', $storedImage) ? $storedImage : '';
            // Some builder paths store the center diamond's photo on the cart row.
            // Never show it as the ring setting's photo.
            $diamondOwnImage = !empty($diamond['image_url']) ? trim((string) $diamond['image_url']) : '';
            $storedIsDiamondImage = $out['image'] !== '' && $diamondOwnImage !== '' && $out['image'] === $diamondOwnImage;
            if ($storedIsDiamondImage) {
                $storedDiamondImage = $out['image'];
                $out['image'] = '';
            }
            if ($out['image'] === '') {
                foreach (array('image_url', 'small_image', 'big_image', 'image', 'image_path') as $imageField) {
                    if (empty($set[$imageField])) continue;
                    $candidate = trim(explode(';', (string) $set[$imageField])[0]);
                    if ($candidate === '') continue;
                    if (preg_match('#^https?://#i', $candidate)) {
                        $out['image'] = $candidate;
                    } elseif (strpos($candidate, '/') !== false) {
                        $out['image'] = base_url(ltrim($candidate, '/'));
                    } else {
                        $out['image'] = base_url('selection/engagement-rings-detail/' . $candidate);
                    }
                    break;
                }
            }
            if (isset($item['addoption']) && $item['addoption'] === 'tothreestone') {
                $ringImage = !empty($set['big_image']) ? $set['big_image'] : (!empty($set['image']) ? $set['image'] : '');
                $ringPath = 'images/rings/' . ltrim($ringImage, '/');
                if ($ringImage !== '' && is_file(FCPATH . $ringPath)) {
                    $out['image'] = base_url($ringPath);
                } elseif ($out['image'] === '') {
                    $out['image'] = base_url('img/threstone/rw2_noimg.jpg');
                }
            }
            $out['lines']['Metal'] = !empty($item['item_metal']) && $item['item_metal'] !== 'undefined' && $item['item_metal'] !== 'metal'
                ? $item['item_metal']
                : (!empty($ringFields['metal_type']) ? str_replace('_', ' ', $ringFields['metal_type']) : (!empty($set['metal']) ? $set['metal'] : ''));
            $ringSize = !empty($item['dsize']) && $item['dsize'] !== 'undefined' && $item['dsize'] !== '0'
                ? $item['dsize']
                : (!empty($ringFields['ring_size']) ? $ringFields['ring_size'] : '');
            if ($ringSize !== '') {
                $out['lines']['Size'] = $ringSize;
            }
            if ($three) {
                if ($out['included_sides']) {
                    $out['lines']['Side stones'] = (int)$out['included_sides']['display_count'] . ' included in setting'
                        . ($out['included_sides']['total'] > 0 ? ' (' . $out['included_sides']['total_label'] . ' ct total)' : '');
                } else {
                    $out['lines']['Side stones'] = trim($item['sidestone1'] . ' ' . $item['sidestone2']);
                }
            }

            $settingPrice = isset($item['setting_price']) ? (float) $item['setting_price'] : 0;
            if ($settingPrice <= 0 && isset($ringFields['ring_price'])) {
                $settingPrice = (float) $ringFields['ring_price'];
            }
            $diamondPrice = isset($diamond['price']) ? (float) $diamond['price'] : 0;
            if ($diamondPrice <= 0 && isset($item['price'])) {
                $diamondPrice = max(0, (float) $item['price'] - $settingPrice);
            }
            $out['setting'] = array(
                'id' => $settingId !== '' ? $settingId : 'Not available',
                'name' => $base,
                'image' => $out['image'],
                'price' => $settingPrice,
                'metal' => isset($out['lines']['Metal']) ? $out['lines']['Metal'] : '',
                'size' => isset($out['lines']['Size']) ? $out['lines']['Size'] : ''
            );
            $diamondImage = !empty($diamond['image_url']) ? $diamond['image_url'] : (!empty($diamond['image']) ? $diamond['image'] : '');
            // Fall back to the photo saved on the cart row when it is not the setting's photo.
            if ($diamondImage === '' && $storedImage !== '' && preg_match('#^https?://.+#i', $storedImage) && $storedImage !== $out['image']) {
                $diamondImage = $storedImage;
            }
            $out['diamond_component'] = array(
                'lot' => !empty($diamond['lot']) ? $diamond['lot'] : $lot,
                'image' => $diamondImage,
                'price' => $diamondPrice,
                'shape' => isset($diamond['shape']) ? $diamond['shape'] : '',
                'carat' => isset($diamond['carat']) ? $diamond['carat'] : '',
                'color' => isset($diamond['color']) ? $diamond['color'] : '',
                'clarity' => isset($diamond['clarity']) ? $diamond['clarity'] : '',
                'cut' => isset($diamond['cut']) ? $diamond['cut'] : '',
                'certificate' => isset($diamond['Cert_n']) ? $diamond['Cert_n'] : ''
            );
            if ($three) {
                foreach (array('sidestone1', 'sidestone2') as $sideField) {
                    $sideLot = !empty($item[$sideField]) ? trim((string) $item[$sideField]) : '';
                    if ($sideLot === '') continue;
                    $side = $this->Diamondmodel->getBuilderDiamondByLot($sideLot);
                    $out['side_components'][] = array(
                        'lot' => $sideLot,
                        'image' => !empty($side['image_url']) ? $side['image_url'] : (!empty($side['image']) ? $side['image'] : ''),
                        'price' => isset($side['price']) ? (float) $side['price'] : null,
                        'shape' => !empty($side['shape']) ? $side['shape'] : (isset($diamond['shape']) ? $diamond['shape'] : ''),
                        'carat' => isset($side['carat']) ? $side['carat'] : '',
                        'color' => isset($side['color']) ? $side['color'] : '',
                        'clarity' => isset($side['clarity']) ? $side['clarity'] : '',
                        'cut' => isset($side['cut']) ? $side['cut'] : '',
                        'certificate' => !empty($side['Cert_n']) ? $side['Cert_n'] : (isset($side['certificate_number']) ? $side['certificate_number'] : ''),
                        'report' => isset($side['Cert']) ? $side['Cert'] : '',
                        'measurements' => isset($side['Meas']) ? $side['Meas'] : ''
                    );
                }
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
