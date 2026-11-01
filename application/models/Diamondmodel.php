<?php 
class Diamondmodel extends CI_Model {
    private $builderFixedSource = null;

    // Cut is optional in the supplier feed. Keep this legacy helper harmless
    // for all natural, lab, colored and builder listing callers.
    private function requireCutValue($column = 'cut') {
        return;
    }

    private function applyCutRange($minimum, $maximum) {
        $grades = array('Poor', 'Fair', 'Good', 'Very Good', 'Excellent', 'Ideal');
        $aliases = array(
            'Poor' => array('P', 'POOR'),
            'Fair' => array('F', 'FR', 'FAIR', 'FACETED'),
            'Good' => array('G', 'GD', 'GOOD'),
            'Very Good' => array('VG', 'VERY GOOD', 'VERYGOOD'),
            'Excellent' => array('E', 'EX', 'EXC', 'EXCELL', 'EXCELLENT'),
            'Ideal' => array('ID', 'IDEAL')
        );
        $first = array_search($minimum, $grades, true);
        $last = array_search($maximum, $grades, true);
        if ($first === false || $last === false) return;
        $values = array();
        foreach (array_slice($grades, min($first, $last), abs($last - $first) + 1) as $grade) {
            $values = array_merge($values, $aliases[$grade]);
        }
        $quoted = array_map(array($this->db, 'escape'), array_unique($values));
        $this->db->where('UPPER(TRIM(cut)) IN ('.implode(',', $quoted).')', null, false);
    }

    // Present the approved loose-diamond feed under the legacy field names
    // consumed by all four builder screens. Never invent a lab grade.
    private function builderFixedSource(){
        if ($this->builderFixedSource !== null) return $this->builderFixedSource;
        $table = 'filtered_diamond_products_fixed';
        $fields = array();
        foreach ($this->db->list_fields($table) as $field) $fields[strtolower($field)] = $field;
        $column = function ($names, $fallback = "''") use ($fields) {
            foreach ($names as $name) {
                if (isset($fields[strtolower($name)])) return '`'.str_replace('`', '``', $fields[strtolower($name)]).'`';
            }
            return $fallback;
        };
        $sku = $column(array('sku', 'default_code', 'stock_number', 'id'));
        $carat = $column(array('x_carat', 'carat'), '0');
        // Some imports create retail_price but populate list_price instead.
        // Choose the first positive amount on each row, not the first column
        // that happens to exist in the schema.
        $priceCandidates = array();
        foreach (array('retail_price', 'list_price', 'price', 'x_price') as $priceField) {
            $candidate = $column(array($priceField), '');
            if ($candidate !== '') {
                $priceCandidates[] = 'NULLIF(CAST(REPLACE(REPLACE('.$candidate.', ",", ""), "$", "") AS DECIMAL(12,2)), 0)';
            }
        }
        $price = $priceCandidates ? 'COALESCE('.implode(', ', $priceCandidates).', 0)' : '0';
		// The builder list filters/displays `shape`; x_shape can be stale.
		$shapeRaw = $column(array('shape', 'x_shape'));
        $shapeCases = array();
        foreach (array('ROUND'=>'Round', 'PRINCESS'=>'Princess', 'CUSHION'=>'Cushion',
            'RADIANT'=>'Radiant', 'EMERALD'=>'Emerald', 'PEAR'=>'Pear',
            'OVAL'=>'Oval', 'ASSCHER'=>'Asscher', 'MARQUISE'=>'Marquise',
            'HEART'=>'Heart') as $prefix => $label) {
            $shapeCases[] = 'WHEN UPPER(TRIM('.$shapeRaw.')) LIKE '.$this->db->escape($prefix.'%').
                ' THEN '.$this->db->escape($label);
        }
        $shape = '(CASE '.implode(' ', $shapeCases).' ELSE '.$shapeRaw.' END)';
        $color = $column(array('x_color_metal', 'color'));
        $clarity = $column(array('x_clarity', 'clarity'));
        $cut = $column(array('x_cut', 'cut'));
        $polish = $column(array('x_polish', 'polish'));
        $symmetry = $column(array('x_symmetry', 'symmetry'));
        $fluorescence = $column(array('x_fluorescence', 'fluorescence'));
        $labCandidates = array();
        foreach (array('x_lab', 'lab', 'cert', 'certificate_lab', 'grading_lab') as $labField) {
            $candidate = $column(array($labField), '');
            if ($candidate !== '') $labCandidates[] = 'NULLIF(TRIM('.$candidate.'), "")';
        }
        $lab = $labCandidates ? 'COALESCE('.implode(', ', $labCandidates).', "")' : "''";
        $length = $column(array('x_length', 'length'), '0');
        $width = $column(array('x_width', 'width'), '0');
        $measurements = $column(array('x_measurements', 'x_measurement', 'measurements', 'Meas'));
        $select = array(
            $column(array('id'), '0').' AS id', "$sku AS lot", "$sku AS Stock_n",
            "$shape AS shape", "$carat AS carat", "$color AS color", "$clarity AS clarity",
            "$price AS price", "$price AS total_price",
            "($price / NULLIF($carat, 0)) AS pricepercrt", "$cut AS cut",
            "$polish AS Polish", "$symmetry AS Sym", "$fluorescence AS Flour",
            "$lab AS Cert", $column(array('x_certificate_no', 'certificate_number', 'Cert_n')).' AS Cert_n',
            "$length AS length", "$width AS width", "$measurements AS Meas",
            $column(array('x_depth', 'depth', 'DepthPercent')).' AS Depth',
            $column(array('x_table', 'table_percent', 'TablePercent')).' AS TablePercent',
            $column(array('x_ratio', 'ratio'), '0').' AS ratio',
            $column(array('x_culet', 'culet')).' AS Culet',
			$column(array('image_url', 'x_image_url', 'Image_URL')).' AS image_url',
			$column(array('image_url', 'x_image_url', 'Image_URL')).' AS image',
            $column(array('x_video_url', 'video_url')).' AS video_url',
            $column(array('x_certificate_url', 'certimage')).' AS certimage',
            $column(array('x_crown', 'crown')).' AS crown',
            $column(array('x_crown_angle', 'crown_angle')).' AS crown_angle',
            $column(array('x_pavilion', 'pavilion')).' AS pavilion',
            $column(array('x_pavilion_angle', 'pavilion_angle')).' AS pavilion_angle',
            $column(array('x_girdle', 'girdle')).' AS Girdle',
            $column(array('x_make', 'Make')).' AS Make',
            "'' AS owner", "$lab AS lab", "'fixed' AS diamond_type",
            "0 AS is_lab_diamond"
        );
        $category = $column(array('category_name'));
        // The supplier put many ordinary D-N graded stones in its Color
        // Diamonds bucket. They are valid builder stones, unlike fancy colors.
        $where = $category !== "''" ? " WHERE $category IN ('Natural Diamonds', 'Color Diamonds')" : '';
        $this->builderFixedSource = '(SELECT '.implode(', ', $select).' FROM `'.$table.'`'.$where.')';
        return $this->builderFixedSource;
    }
    function __construct(){
        parent::__construct();
        $this->load->helper('ringsection');
    }
    
    
    public function query($query)
	{
		return $this->db->query($query)->result_array();
	}
	
	public function update($table,$condition,$data)
	{
	    
		return $this->db->where($condition)->update($table, $data);
	}
	
	public function insert($table,$data)
	{
		return $this->db->insert($table,$data);
	}
	
	public function select_where($table,$condition)
	{
		return $this->db->where($condition)->get($table)->result_array();
	}
	
	
	function getRingReuslts(){
        $qry = "SELECT id,descriptionNdetails FROM dev_engagement_rings";
        $result = $this->db->query($qry);
        $results = $result->result_array();
        return $results;
    }
	 
	function getSearchBomi( $page =1 , $rp = 10 ,$sortname = 'title' ,$sortorder = 'desc' ,$query= '' , $qtype = 'title' , $oid = '', $searchtype = ''){
		  $threeStoneSearch = $searchtype === 'tothreestone' && strpos((string) $this->session->userdata('ringID'), 'overnight-') === 0;
		  if ($threeStoneSearch) {
			  $sortname = 'CAST(dev_index.carat AS DECIMAL(10,3))';
			  $sortorder = 'asc';
		  }
			$results = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
		  if(strcmp($searchtype,'toearring')===0)
		  {
			// $sort = " ORDER BY price, cut, carat, color, clarity  ASC";
			 $sort = " ORDER BY  price ASC";
		  }
		  else
		  {
			$sort = "ORDER BY $sortname $sortorder";
		  }	
		  if ($threeStoneSearch) {
			// Keep the requested ascending carat order, but show diamonds with
			// an actual supplier cut grade before ungraded stones of equal weight.
			$sort = "ORDER BY CAST(dev_index.carat AS DECIMAL(10,3)) ASC, "
				. "CASE WHEN TRIM(COALESCE(dev_index.cut, '')) IN ('', '0') THEN 1 ELSE 0 END ASC, "
				. "dev_index.price ASC, dev_index.lot ASC";
		  }
			$start = (($page-1) * $rp);
			
			$limit = "LIMIT $start, $rp";
			 
			$qwhere = "";
			// stones without a real price (zero / negative values in the supplier file) are not listed
			$qwhere .= " AND dev_index.price > 0 ";
			// Missing Cut must not exclude an otherwise matching diamond.
			if ($threeStoneSearch) {
				// This builder uses loose diamonds for the center only. The setting
				// supplies its side stones; its weight and shape lock the result set.
				$includedSides = $this->session->userdata('three_stone_included_sides');
				if (!empty($includedSides['center_min']) && !empty($includedSides['center_max'])) {
					$qwhere .= ' AND CAST(dev_index.carat AS DECIMAL(10,3)) BETWEEN '
						. (float) $includedSides['center_min'] . ' AND ' . (float) $includedSides['center_max'];
				}
				$builderShapeCodes = array('round'=>'B','princess'=>'PR','cushion'=>'C','radiant'=>'R','emerald'=>'E','pear'=>'P','oval'=>'O','asscher'=>'AS','marquise'=>'M','heart'=>'H');
				$builderShape = isset($includedSides['shape']) ? strtolower(trim((string)$includedSides['shape'])) : '';
				if (isset($builderShapeCodes[$builderShape])) {
					// dev_index stores full shape names for most rows, not only UI codes.
					$qwhere .= " AND UPPER(TRIM(dev_index.shape)) IN ('" . strtoupper($builderShape) . "','" . $builderShapeCodes[$builderShape] . "')";
				}
				$qwhere .= " AND UPPER(TRIM(dev_index.Cert)) = 'GIA'";
				if ($this->session->userdata('three_stone_quality') === 'vs1_vs2') {
					$qwhere .= " AND UPPER(TRIM(dev_index.color)) IN ('F','G')";
					$qwhere .= " AND UPPER(TRIM(dev_index.clarity)) IN ('VVS2','VS1','VS2')";
				} else {
					$qwhere .= " AND UPPER(TRIM(dev_index.color)) IN ('G','H')";
					$qwhere .= " AND UPPER(TRIM(dev_index.clarity)) IN ('VS2','SI1')";
				}
			}
			if ($query && !empty($qtype)) $qwhere .= " AND dev_index.$qtype LIKE '%$query%' ";
			if($oid != '') $qwhere .= " AND dev_index.id = $oid";
		
			if(($this->session->userdata('searchminprice'))!=null) $qwhere .= " AND dev_index.price >= ". str_replace(array('$', ',', '&#36;'), "", $this->session->userdata('searchminprice'));
			if(($this->session->userdata('searchmaxprice'))!=null) $qwhere .= " AND dev_index.price <= ". str_replace(array('$', ',', '&#36;'), "", $this->session->userdata('searchmaxprice'));
			if(($this->session->userdata('depthmin'))!=null) $qwhere .= " AND dev_index.Depth >= ". $this->session->userdata('depthmin');
			if(($this->session->userdata('depthmax'))!=null) $qwhere .= " AND dev_index.Depth <= ". $this->session->userdata('depthmax');
			if(($this->session->userdata('caratmin'))!=null) $qwhere .= " AND dev_index.carat >= ". $this->session->userdata('caratmin');
			if(($this->session->userdata('caratmax'))!=null) $qwhere .= " AND dev_index.carat <= ". $this->session->userdata('caratmax');
			// file_put_contents("somefile.sql.txt",$searchtype,FILE_APPEND);
			
			// --- SHAPE FILTER ---
			// Shape codes from the UI map to full names in the DB
			$shape = '';
			if(($this->session->userdata('shape'))!=null) $shape = $this->session->userdata('shape');
			if ($searchtype === 'tothreestone' && strpos((string) $this->session->userdata('ringID'), 'overnight-') === 0) {
				$includedSides = $this->session->userdata('three_stone_included_sides');
				$selectedShape = !empty($includedSides['shape'])
					? strtolower(trim((string)$includedSides['shape']))
					: strtolower(trim((string) $this->session->userdata('three_stone_selected_shape')));
				$builderShapes = array('round'=>'B','princess'=>'PR','cushion'=>'C','radiant'=>'R','emerald'=>'E','pear'=>'P','oval'=>'O','asscher'=>'AS','marquise'=>'M','heart'=>'H');
				if (isset($builderShapes[$selectedShape])) $shape = $builderShapes[$selectedShape];
			}
			$shape_map = array(
				'B'  => 'Round',
				'PR' => 'Princess',
				'R'  => 'Radiant',
				'E'  => 'Emerald',
				'AS' => 'Asscher',
				'O'  => 'Oval',
				'M'  => 'Marquise',
				'P'  => 'Pear',
				'H'  => 'Heart',
				'C'  => 'Cushion'
			);
			$shapestr = '';
			$shapes_raw = array_filter(explode('.', strtoupper((string) $shape)));
			foreach ($shapes_raw as $val) {
				if ($val != '') {
					$mapped = isset($shape_map[$val]) ? $shape_map[$val] : $val;
					$shapestr .= "'" . $mapped . "','" . $val . "',";
				}
			}
			$shapestr = rtrim($shapestr, ',');
			// Only add shape filter if user actually selected a shape
			if ($shapestr != '') {
				$qwhere .= " AND dev_index.shape in ($shapestr)";
			}

			// --- CUT FILTER ---
			// Only filter if user has moved slider away from default full range (0–3)
			// Cut is not a search restriction; supplier records may have no grade.

			// --- COLOR FILTER ---
			// DB values: D E F G H I J K L M N O P Q R S T U V W X Y Z
			// Only filter if user has narrowed (default range 0–8 = D through L)
			$colormin = 0;
			$colormax = 8;
			if ($this->session->userdata('colormin') !== null && $this->session->userdata('colormin') !== false) $colormin = $this->session->userdata('colormin');
			if ($this->session->userdata('colormax') !== null && $this->session->userdata('colormax') !== false) $colormax = $this->session->userdata('colormax');
			if ($colormin > 0 || $colormax < 8) {
				$colors = $threeStoneSearch ? array('L','K','J','I','H','G','F','E','D') : array(0=>'D',1=>'E',2=>'F',3=>'G',4=>'H',5=>'I',6=>'J',7=>'K',8=>'L',9=>'M',10=>'N',11=>'O',12=>'P',13=>'Q',14=>'R',15=>'S',16=>'T',17=>'U');
				$colorvals = '';
				for ($i = $colormin; $i <= $colormax; $i++) {
					if (isset($colors[$i])) $colorvals .= "'" . $colors[$i] . "',";
				}
				$colorvals = rtrim($colorvals, ',');
				if ($colorvals != '') $qwhere .= " AND dev_index.color in ($colorvals)";
			}

			// --- CLARITY FILTER ---
			// DB values: FL IF VVS1 VVS2 VS1 VS2 SI1 SI2 SI3 I1 I2 I3
			// Only filter if user has narrowed (default 0–7 = FL through SI2)
			$claritymin = 0;
			$claritymax = $threeStoneSearch ? 9 : 7;
			if ($this->session->userdata('claritymin') !== null && $this->session->userdata('claritymin') !== false) $claritymin = $this->session->userdata('claritymin');
			if ($this->session->userdata('claritymax') !== null && $this->session->userdata('claritymax') !== false) $claritymax = $this->session->userdata('claritymax');
			if ($claritymin > 0 || $claritymax < ($threeStoneSearch ? 9 : 7)) {
				$claritys = $threeStoneSearch ? array('I1','SI3','SI2','SI1','VS2','VS1','VVS2','VVS1','FL','IF') : array(0=>'FL',1=>'IF',2=>'VVS1',3=>'VVS2',4=>'VS1',5=>'VS2',6=>'SI1',7=>'SI2',8=>'SI3',9=>'I1',10=>'I2',11=>'I3');
				$clarityvals = '';
				for ($i = $claritymin; $i <= $claritymax; $i++) {
					if (isset($claritys[$i])) $clarityvals .= "'" . $claritys[$i] . "',";
				}
				$clarityvals = rtrim($clarityvals, ',');
				if ($clarityvals != '') $qwhere .= " AND dev_index.clarity in ($clarityvals)";
			}

			// --- FLUORESCENCE FILTER ---
			// DB values: NONE, F, N, S, M, VS, Medium, Faint, Strong, Very Strong, Slight, ''
			// Only filter if not at default full range (0–4)
			$fluromin = 0;
			$fluromax = 4;
			if ($this->session->userdata('fluromin') !== null && $this->session->userdata('fluromin') !== false) $fluromin = $this->session->userdata('fluromin');
			if ($this->session->userdata('fluromax') !== null && $this->session->userdata('fluromax') !== false) $fluromax = $this->session->userdata('fluromax');
			if ($fluromin > 0 || $fluromax < 4) {
				$fluroarray = $threeStoneSearch ? array(0=>'Very Strong',1=>'Strong',2=>'Medium',3=>'Faint',4=>'None') : array(0=>'None',1=>'Faint',2=>'Slight',3=>'Medium',4=>'Strong',5=>'Very Strong');
				$flurovals = '';
				for ($i = $fluromin; $i <= $fluromax; $i++) {
					if (isset($fluroarray[$i])) $flurovals .= "'" . $fluroarray[$i] . "',";
				}
				$flurovals = rtrim($flurovals, ',');
				if ($threeStoneSearch) {
					$fluroCodes = array(0=>'VS',1=>'S',2=>'M',3=>'F',4=>'N');
					for ($i = $fluromin; $i <= $fluromax; $i++) if (isset($fluroCodes[$i])) $flurovals .= ",'".$fluroCodes[$i]."'";
				}
				if ($flurovals != '') $qwhere .= " AND dev_index.Flour in ($flurovals)";
			}

			// --- POLISH FILTER ---
			// DB values: Very Good, Excellent, Good, G, VG, EX, F, Poor, ID
			// Only filter if not at default full range (0–4)
			$polismin = 0;
			$polismax = $threeStoneSearch ? 3 : 4;
			if ($this->session->userdata('polismin') !== null && $this->session->userdata('polismin') !== false) $polismin = $this->session->userdata('polismin');
			if ($this->session->userdata('polismax') !== null && $this->session->userdata('polismax') !== false) $polismax = $this->session->userdata('polismax');
			if ($polismin > 0 || $polismax < ($threeStoneSearch ? 3 : 4)) {
				$polisarray = $threeStoneSearch ? array(0=>'Good',1=>'Very Good',2=>'Excellent',3=>'Ideal') : array(0=>'Fair',1=>'Good',2=>'Very Good',3=>'Excellent',4=>'Ideal');
				$polisvals = '';
				for ($i = $polismin; $i <= $polismax; $i++) {
					if (isset($polisarray[$i])) $polisvals .= "'" . $polisarray[$i] . "',";
				}
				$polisvals = rtrim($polisvals, ',');
				if ($threeStoneSearch) {
					$polishCodes = array(0=>'G',1=>'VG',2=>'EX',3=>'ID');
					for ($i = $polismin; $i <= $polismax; $i++) if (isset($polishCodes[$i])) $polisvals .= ",'".$polishCodes[$i]."'";
				}
				if ($polisvals != '') $qwhere .= " AND dev_index.Polish in ($polisvals)";
			}

			// --- SYMMETRY FILTER ---
			// DB values: Very Good, Excellent, Good, Fair, VG, F, G, EX, Poor, ID
			// Only filter if not at default full range (0–4)
			$symmetmin = 0;
			$symmetmax = $threeStoneSearch ? 3 : 4;
			if ($this->session->userdata('symmetmin') !== null && $this->session->userdata('symmetmin') !== false) $symmetmin = $this->session->userdata('symmetmin');
			if ($this->session->userdata('symmetmax') !== null && $this->session->userdata('symmetmax') !== false) $symmetmax = $this->session->userdata('symmetmax');
			if ($symmetmin > 0 || $symmetmax < ($threeStoneSearch ? 3 : 4)) {
				$symmetarray = $threeStoneSearch ? array(0=>'Good',1=>'Very Good',2=>'Excellent',3=>'Ideal') : array(0=>'Fair',1=>'Good',2=>'Very Good',3=>'Excellent',4=>'Ideal');
				$symmetvals = '';
				for ($i = $symmetmin; $i <= $symmetmax; $i++) {
					if (isset($symmetarray[$i])) $symmetvals .= "'" . $symmetarray[$i] . "',";
				}
				$symmetvals = rtrim($symmetvals, ',');
				if ($threeStoneSearch) {
					$symmetryCodes = array(0=>'G',1=>'VG',2=>'EX',3=>'ID');
					for ($i = $symmetmin; $i <= $symmetmax; $i++) if (isset($symmetryCodes[$i])) $symmetvals .= ",'".$symmetryCodes[$i]."'";
				}
				if ($symmetvals != '') $qwhere .= " AND dev_index.Sym in ($symmetvals)";
			}
			
			if(($this->session->userdata('tablemin'))!=null) $qwhere .= " AND dev_index.TablePercent >= ". $this->session->userdata('tablemin');
			if(($this->session->userdata('tablemax'))!=null) $qwhere .= " AND dev_index.TablePercent <= ". $this->session->userdata('tablemax');
			if(($this->session->userdata('pricePerCaratmin'))!=null) $qwhere .= " AND dev_index.pricepercrt >= ". $this->session->userdata('pricePerCaratmin');
			if(($this->session->userdata('pricePerCaratmax'))!=null) $qwhere .= " AND dev_index.pricepercrt <= ". $this->session->userdata('pricePerCaratmax');
			
			$source = config_item('table_perfix').'index';
			$cache_key = 'dev_builder_cut_optional_v5_' . md5($qwhere . $sort . $limit . $searchtype);
			if ($cached_res = $this->cache->get($cache_key)) {
				return $cached_res;
			}

			if (strcmp($searchtype, 'toearring') === 0) {
				// JOIN based pairing is much faster and allows correct pagination of pairs
				$sql = "SELECT d1.*, d2.lot as lot2, d2.carat as carat2, d2.color as color2, d2.clarity as clarity2, d2.price as price2, d2.ratio as ratio2, d2.cut as cut2, d2.Depth as Depth2, d2.Polish as Polish2, d2.TablePercent as TablePercent2, d2.Flour as Flour2, d2.Culet as Culet2, d2.Cert as Cert2, d2.Sym as Sym2, d2.pricepercrt as pricepercrt2, d2.certimage as certimage2, d2.length as length2, d2.width as width2 
						FROM $source d1
						INNER JOIN $source d2 ON d1.shape = d2.shape AND d1.Cert = d2.Cert
						  AND d2.length BETWEEN d1.length - 0.1 AND d1.length + 0.1 
						  AND d2.width BETWEEN d1.width - 0.1 AND d1.width + 0.1 
						  AND d1.lot < d2.lot AND d2.price > 0
						WHERE 1=1 " . str_replace('dev_index.', 'd1.', $qwhere) . " 
						ORDER BY d1.price ASC " . $limit;
				
				$sql_count = "SELECT COUNT(*) as cnt FROM $source d1 WHERE 1=1 " . str_replace('dev_index.', 'd1.', $qwhere);
			} else {
				$sql = 'SELECT lot, shape, carat, color, clarity, price, ratio, cut, Depth, Polish, TablePercent, Flour, Culet, Cert, Sym, pricepercrt, certimage, Meas, length, width FROM '.$source.' dev_index where 1=1 '. $qwhere . ' ' . $sort . ' '. $limit;
				$sql_count = 'SELECT COUNT(*) as cnt FROM '.$source.' dev_index where 1=1 '. $qwhere;
			}
			 
	 	$result = $this->db->query($sql);
		$results['query']  = $sql;
		$results['result']  = $result->result_array();	
		
		$result2 = $this->db->query($sql_count);
		$count_row = $result2->row_array();
    	$results['count']  = $count_row['cnt'];
	
			$this->cache->save($cache_key, $results, 3600);

    	return $results;
	}

	function getMaxPricePerCaratDiamond(){
		$qry = "SELECT max( pricepercrt ) AS max FROM ".config_item('table_perfix')."diamondproduct";
		$result = 	$this->db->query($qry);
		$price = $result->result_array();	
		return $price[0]['max'];
	}
	
	function get_dev_index_data(){
		$sql_qr = 'SELECT  * FROM  '. $this->config->item('table_perfix').'index LIMIT 15';
		$result = $this->db->query($sql_qr);
		$results = $result->result_array();
		
		return $results;
	}

	private function apply_fixed_diamond_filters($where, $shapes, $colors, $clarities)
	{
		// This table contains the approved natural-diamond feed only and has no
		// legacy diamond_type column. Ignore that old UI filter for this source.
		foreach ($where as $key => $value) {
			if (stripos((string) $key, 'diamond_type') === 0) unset($where[$key]);
		}
		$cutIn = array();
		if (isset($where['__cut_in'])) { // cut range chosen with the Cut slider
			$cutIn = (array) $where['__cut_in'];
			unset($where['__cut_in']);
		}
		$this->db->where($where);
		if (!empty($cutIn)) $this->db->where_in('cut', $cutIn);
		if (!empty($shapes)) $this->db->where_in('shape', $shapes);
		if (!empty($colors)) $this->db->where_in('color', $colors);
		if (!empty($clarities)) $this->db->where_in('clarity', $clarities);
	}

	function count_fixed_diamond_products($where = array(), $shapes = array(), $colors = array(), $clarities = array())
	{
		$this->db->from('filtered_diamond_products_fixed');
		$this->apply_fixed_diamond_filters($where, $shapes, $colors, $clarities);
		return (int) $this->db->count_all_results();
	}

	function get_fixed_diamond_products($where = array(), $shapes = array(), $colors = array(), $clarities = array(), $limit = 21, $offset = 0, $sort = 'retail_price', $sortDirection = 'ASC')
	{
		$allowedSorts = array('id', 'sku', 'carat', 'color', 'clarity', 'shape', 'cut', 'retail_price');
		if (!in_array($sort, $allowedSorts, true)) $sort = 'retail_price';
		$sortDirection = strtoupper($sortDirection) === 'DESC' ? 'DESC' : 'ASC';

		$this->db->select("id, sku AS lot, sku AS Stock_n, carat, color, clarity, shape, cut,
			polish AS Polish, symmetry AS Sym, fluorescence AS Flour,
			certificate_number AS Cert_n, '' AS Cert,
			retail_price AS price, retail_price AS total_price,
			(retail_price / NULLIF(carat, 0)) AS pricepercrt,
			image_url, video_url, 'fixed' AS diamond_type,
			0 AS ratio, '' AS Depth, '' AS Culet, '' AS TablePercent,
			'' AS fancy_color, '' AS fancy_color_ot, '' AS fancy_color_intens,
			'' AS fcolor_value, '' AS certimage", false);
		$this->db->from('filtered_diamond_products_fixed');
		$this->apply_fixed_diamond_filters($where, $shapes, $colors, $clarities);
		$this->db->order_by($sort, $sortDirection);
		if ($sort === 'carat' && $sortDirection === 'ASC') {
			$this->db->order_by('retail_price', 'ASC');
		}
		$this->db->limit(max(1, (int) $limit), max(0, (int) $offset));
		return $this->db->get()->result_array();
	}

	private function get_fixed_diamond_details($lot, $requiredShape = '')
	{
		// Resolve against the same unfiltered SKU feed as the builder cards.
		// The enriched source excludes some categories, which previously caused
		// a fallback to a different legacy Round diamond with the same numeric SKU.
		$shapeNames = array('B'=>'ROUND', 'PR'=>'PRINCESS', 'C'=>'CUSHION', 'R'=>'RADIANT',
			'E'=>'EMERALD', 'P'=>'PEAR', 'O'=>'OVAL', 'AS'=>'ASSCHER', 'M'=>'MARQUISE', 'H'=>'HEART');
		$shape = strtoupper(trim((string) $requiredShape));
		$shape = isset($shapeNames[$shape]) ? $shapeNames[$shape] : $shape;
		$shapes = $shape !== '' ? array($shape) : array();
		if ($shape === 'CUSHION') $shapes[] = 'CUSHION MODIFIED';
		if ($shape === 'RADIANT') $shapes[] = 'SQUARE RADIANT';
		$cardRows = $this->get_fixed_diamond_products(array('sku' => $lot), $shapes, array(), array(), 1, 0);
		if (empty($cardRows)) {
			log_message('error', 'Builder diamond SKU missing from fixed inventory: '.(string) $lot);
			return false;
		}
		$details = $this->db->query('SELECT * FROM '.$this->builderFixedSource().' fixed WHERE fixed.lot = ? LIMIT 1', array($lot))->row_array();
		if ($details && strcasecmp(trim((string) $details['shape']), trim((string) $cardRows[0]['shape'])) !== 0) {
			$details = false;
		}
		if (!$details) {
			$details = array_fill_keys(array('Meas', 'Make', 'owner', 'Cert', 'Cert_n', 'lab',
				'crown', 'crown_angle', 'pavilion', 'pavilion_angle', 'Girdle', 'Depth',
				'TablePercent', 'ratio', 'Culet', 'Flour', 'Polish', 'Sym'), '');
		}
		// Builder cards use the canonical fixed-feed columns. Keep the detail
		// page on that exact SKU/shape instead of a conflicting x_shape alias.
		foreach ($cardRows[0] as $field => $value) {
			if ($field === 'Cert' && $value === '' && !empty($details['Cert'])) continue;
			$details[$field] = $value;
		}
		return $details;
	}

    function getDiamondReuslts(){
        $qry = "SELECT * FROM ".config_item('table_perfix')."rapproduct ORDER BY Stock_n DESC";
        $result = $this->db->query($qry);
        $results = $result->result_array();	
        return $results;
    }
	function getCountDiamondBomi($minPrice,$maxPrice,$shape=''){
		$qry = "SELECT count(lot) as cnt FROM ".config_item('table_perfix')."diamondproduct where  carat >= 0.54 AND carat <= 4.12 AND cut in ('Good','Very Good','Ideal','Premium','Excellent') AND color in ('D','E','F','G','H','I','J') AND clarity in ('IF','VVS1','VVS2','VS1','VS2','SI1','SI2') AND Flour in ('NO','FB','MB','MED','ST BLUE','VST BLUE') AND Polish in ('ID','EX','VG','GD','F') AND Sym in ('ID','EX','VG','GD','F')";
		if($minPrice!='' && $maxPrice!=''){
			//$qry .= " WHERE price >=".$minPrice." and price <=".$maxPrice;
		}				
		$result = 	$this->db->query($qry);
		$price = $result->result_array();	
		return $price[0]['cnt'];
	}
    function get_uniqueitem_row($id=0) {
        $qry = "SELECT * FROM dev_us WHERE id = '{$id}'";
        $result = $this->db->query($qry);
        $rows = $result->result_array();
        
        return isset($rows[0])?$rows[0]:array();
    }
    
    function get_uniqueitem_results() {
        $qry = "SELECT * FROM dev_us ORDER BY id DESC";
        $result = $this->db->query($qry);
        $rows = $result->result_array();
        
        return $rows;
    }
    
    function get_idex_diamond_id($unique_id=0) {
        $search_filter = $this->unique_set_values( $unique_id );

        $sql = "SELECT lot FROM dev_index WHERE 1 = 1";
        if( !empty($search_filter['diamond_shape']) ) {
            $sql .= " AND `shape` = '{$search_filter['diamond_shape']}'";
        }
        if( !empty($search_filter['unique_meas']) ) {
            $sql .= " AND `Meas` LIKE '%{$search_filter['unique_meas']}%'";
        }
        if( !empty($search_filter['unique_carat']) ) {
            $sql .= " AND `carat` = {$search_filter['unique_carat']}";
        }
        $sql .= " ORDER BY lot DESC LIMIT 1";
        //echo $sql . '<br>';
        $query = $this->db->query($sql);
        $diamonds = $query->result_array();
        
        if( !empty($diamonds[0]['lot']) ) {
            $this->db->query("UPDATE dev_us set found_diamond = 'Y' WHERE id = '{$unique_id}'");
        }        
        
        return $diamonds[0]['lot'];
    }
    
    function unique_set_values($id='') {
        $rowunique = $this->get_uniqueitem_row($id);
		if(isset($rowunique['additional_stones']) && !empty($rowunique['additional_stones'])){
			$str = explode('/', $rowunique['additional_stones']);
			$str1 = explode('-', $str[0]);
			$unique_meas = isset($str1[1])?strchr($str1[1], 'x'):'';
			if( !empty($unique_meas) ) {
				$returns['unique_meas'] = $str1[1];
				$returns['unique_carat'] = '';
			} else {
				$returns['unique_carat'] = isset($str1[1])?check_empty($str1[1], ''):'';
				$returns['unique_meas'] = '';
			}
			$returns['diamond_shape'] = get_unique_ring_diamond_shape( $rowunique['additional_stones'] );
			return $returns;
		}else{
			$returns['unique_meas'] = '';
			$returns['unique_carat'] = '';
			$returns['diamond_shape'] = '';
			return $returns;
		}
    }

	function getSearchRak( $page =1 , $rp = 10 ,$sortname = 'price' ,$sortorder = 'desc', $setting_id='', $query= '' , $qtype = 'title' , $oid = '', $searchtype = '', $pageName='search', $fclor='' ){
		$unique_values = $this->unique_set_values($setting_id);
		$results = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
		if(strcmp($searchtype,'toearring')===0){
			$sort = " ORDER BY ABS(price) DESC";
		}else{
			$sort = "ORDER BY CAST(price as SIGNED INTEGER) ASC";
		}
		$start = (($page-1) * $rp);
		$limit = "LIMIT $start, $rp";
		$qwhere = "";
		$diamIntensity = $this->session->userdata('diamond_intensity');
		$diamOverTone  = $this->session->userdata('diamond_overtone');
		$diamColor = $this->session->userdata('diamond_colrname');

		/* filters values */
		$cut_value     = $this->session->userdata('cut_value');
		$clarity_value = $this->session->userdata('clarity_value');
		$color_value   = $this->session->userdata('color_value');
		$polish_value  = $this->session->userdata('polish_value');
		$symtry_value  = $this->session->userdata('symtry_value');
		$flour_name    = $this->session->userdata('flour_name');

		/* get above filters values */
		$cutfield_value = getFilterValues($cut_value);
		$clarity_field  = getFilterValues($clarity_value);
		$color_field    = getFilterValues($color_value);
		$polish_field   = getFilterValues($polish_value);
		$symtry_field   = getFilterValues($symtry_value);
		$flour_field    = getFilterValues($flour_name);

		if ($query) $qwhere .= " AND $qtype LIKE '%$query%' ";
		if($oid != '') $qwhere .= " AND id = $oid";
		if( !empty($fclor) ) $qwhere .= " AND fcolor_value = '". $fclor."'";
		if(($this->session->userdata('searchminprice'))!=null) {
			$qwhere .= " AND CAST(price as SIGNED INTEGER) >= '". str_replace(array('$', ',', '&#36;'), "", $this->session->userdata('searchminprice') )."'";
		}
		if(($this->session->userdata('searchmaxprice'))!=null) {
			$qwhere .= " AND CAST(price as SIGNED INTEGER) <= '". str_replace(array('$', ',', '&#36;'), "", $this->session->userdata('searchmaxprice') )."'";
		}

		$ctcart_value = '';
		$pairing_options = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
		$diamond_pairoption = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );

		$carat_min = $this->session->userdata('caratmin');
		$carat_max = $this->session->userdata('caratmax');
		$earmin_carat = setCarat($carat_min);
		$earmax_carat = setCarat($carat_max, 0.60);

		$center_dmid = $this->session->userdata('center_dmid');
		$rowcenter_dmid = $this->getDetailsByLot($center_dmid);
		$dmCarat = $rowcenter_dmid['carat'];

		$min_carat = ( ( $dmCarat / 100 ) * 25 );
		$max_carat = ( ($dmCarat / 100 ) * 30 );
		$minimum_carat = ( $min_carat <= $earmin_carat ? $min_carat : $earmin_carat );
		$maximum_carat = ( $max_carat <= $earmax_carat ? $max_carat : $earmax_carat );

		$ringcarat = $this->session->userdata('ringcarat');
		$ringlength = $this->session->userdata('length');
		$ringwidth = $this->session->userdata('width');
		$carat_qwhere = '';
		if(in_array($searchtype, $diamond_pairoption)) {
			/* get center diamond details */
			$center_dmid = $this->session->userdata('center_dmid');
			$rowcenter_dmid = $this->getDetailsByLot($center_dmid);
			$dmCarat = $rowcenter_dmid['carat'];

			$min_carat = ( ( $dmCarat / 100 ) * 25 );
			$max_carat = ( ($dmCarat / 100 ) * 30 ); //( ($this->session->userdata('ctcart_value') / 100 ) * 30 );
			$minimum_dmcarat = ( $earmin_carat <= $min_carat ? $earmin_carat : $min_carat );
			$maximum_dmcarat = ( $earmax_carat <= $max_carat ? $earmax_carat : $max_carat );

			$carat_qwhere .= " AND ABS(carat) >= '". $minimum_dmcarat."'";
			$carat_qwhere .= " AND ABS(carat) <= '". $maximum_dmcarat ."'";
		} else if(in_array($searchtype, $pairing_options)) {
			$mc = $this->session->userdata('caratmin');
			$maxc = $this->session->userdata('caratmax');
			$mnear_carat  = ( ( $mc / 100 ) * 50 );
			$maxear_carat = ( ($maxc / 100 ) * 50 );
			$carat_qwhere .= " AND carat BETWEEN '". $mnear_carat ."' AND '". $maxear_carat ."'";
		} else {
			if(($this->session->userdata('caratmin'))!=null) { $carat_qwhere .= " AND ABS(carat) >= {$carat_min}"; }
			if(($this->session->userdata('caratmax'))!=null) { $carat_qwhere .= " AND ABS(carat) <= {$carat_max}"; }
		}

		if( !empty($setting_id) && !empty($unique_values['unique_carat']) ) {
			$qwhere .= " AND ABS(carat) = {$unique_values['unique_carat']}";
		} else if( !empty($ringcarat) ) {
			$qwhere .= " AND ABS(carat) = {$ringcarat}";
		} else {
			$qwhere .= $carat_qwhere;
		}
		$qwhere .=  " AND Cert IN ('GIA')";
		$shape = '';
		$shapearray_dm = array(
			'B',
			'H',
			'M',
			'AS',
			'PR',
			'P',
			'E',
			'C',
			'R',
			'O'
		);
		if(($this->session->userdata('shape'))!=null) $shape =  $this->session->userdata('shape');
		$shapestr = '';
		if(strlen(str_replace(' ', '', $shape))>0) {
			$shap_dm = explode('.' , $shape);
			$shapes = array_diff($shap_dm, array("SG"));
			$ck_value = '';
			foreach ($shapes as $val){
				if($val == 'SG') {
					$ck_value = 'SG';
				}
				if($val != '') $shapestr .= "'".$val."',"; 
			}
			$ck='';
			if(count(array_filter($shapes)) > 0) {
				$qwhere .=  " AND shape in ( " . substr($shapestr  , 0 , (strlen($shapestr) -1)) . ")";
			} 
		}else {
			$qwhere .=  " AND shape in ('PR','AS','E','R','O','M','P','H','B','C','CMB')";
		}

		$cutstr = '';
		$cutmin = 0;
		$cutmax = 4;
		if(($this->session->userdata('cutmin'))!=null) $cutmin = round($this->session->userdata('cutmin'));
		if(($this->session->userdata('cutmax'))!=null) $cutmax = round($this->session->userdata('cutmax'));
		$cutarray = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
		$fancycolor = '';
		if (($this->session->userdata('fancycolor')) != null)
		$fancycolor = $this->session->userdata('fancycolor');
		$fancystr = '';
		if (strlen(str_replace(' ', '', $fancycolor)) > 0) {
			$fancycolors = explode('.', $fancycolor);
			foreach ($fancycolors as $val) {
				if ($val != '')
				$fancystr .= "'" . $val . "',";
			}
			$qwhere .= " AND fancy_color in ( " . substr($fancystr, 0, (strlen($fancystr) - 1)) . ")";
		}

		$fancycolor_ot = '';
		if (($this->session->userdata('fancycolor_ot')) != null)
		$fancycolor_ot = $this->session->userdata('fancycolor_ot');
		$fancystr_ot = '';
		if (strlen(str_replace(' ', '', $fancycolor_ot)) > 0) {
			$fancycolor_ots = explode('.', $fancycolor_ot);
			foreach ($fancycolor_ots as $val) {
				if ($val != '')
				$fancystr_ot .= "'" . $val . "',";
			}
			$qwhere .= " AND Comment in ( " . substr($fancystr_ot, 0, (strlen($fancystr_ot) - 1)) . ")";
		}

		if($fancycolor ){
			$qwhere .=  " AND color in ('')";
		}else{
			if($this->session->userdata('colormin') != '' && $this->session->userdata('colormax') != '' ) {
				$colors = array('0' => 'D', '1' => 'E', '2' => 'F', '3' => 'G', '4' => 'H', '5' => 'I', '6' => 'J', '7' => 'K', '8' => 'L');
				$color = '';  
				$colormin = 0;
				$colormax = count($colors);
				if(($this->session->userdata('colormin'))!=null) $colormin =  $this->session->userdata('colormin');
				if(($this->session->userdata('colormax'))!=null) $colormax =  $this->session->userdata('colormax');
				if($colormin <= $colormax && $colormax < count($colors)) {
					for($i= $colormin; $i<=$colormax; $i++)
					if($colors[$i] != '')$color .= "'".$colors[$i]."',";
					$color = substr($color , 0 , (strlen($color) -1));
				}
				$setfancy_colr = $this->session->userdata('setfancy_colr');
				if( $setfancy_colr == '' ) {
					$qwhere .=  " AND color in ($color, '')";
				}
			}
		}

		$claritys = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
		$clarity = '';  
		$claritymin = 0;
		$claritymax = count($claritys);

		if(($this->session->userdata('claritymin'))!=null) $claritymin =  $this->session->userdata('claritymin');
		if(($this->session->userdata('claritymax'))!=null) $claritymax =  $this->session->userdata('claritymax');

		if($claritymin <= $claritymax && $claritymax < count($claritys)) {
			for($i= $claritymin; $i<=$claritymax; $i++)
			if($claritys[$i] != '')$clarity .= "'".$claritys[$i]."',";
			$clarity = substr($clarity , 0 , (strlen($clarity) -1));
		}
		if($clarity != '') { $qwhere .=  " AND clarity in ($clarity)"; }

		$fluroarray = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );	
		$flurostr = '';  
		$fluromin = 0;
		$fluromax = count($fluroarray);
		if(($this->session->userdata('fluro_mins'))!=null) $fluromin =  $this->session->userdata('fluro_mins');
		if(($this->session->userdata('fluro_maxs'))!=null) $fluromax =  $this->session->userdata('fluro_maxs');

		if($fluromin <= $fluromax && $fluromax <= count($fluroarray)) {
			for($i= $fluromin; $i <= $fluromax; $i++)
			if($fluroarray[$i] != '')$flurostr .= "'".$fluroarray[$i]."',";
		}
		$flurostrs = substr($flurostr , 0 , (strlen($flurostr) -1));
		$polisarray = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
		$polisstr = '';  
		$polismin = 0;
		$polismax = count($polisarray);

		if(($this->session->userdata('polismin_mins'))!=null) $polismin =  $this->session->userdata('polismin_mins');
		if(($this->session->userdata('polismax_maxs'))!=null) $polismax =  $this->session->userdata('polismax_maxs');

		if($polismin <= $polismax && $polismax < count($polisarray)) {
			for($i= $polismin; $i<=$polismax; $i++)
			if($polisarray[$i] != '')$polisstr .= "'".$polisarray[$i]."',";
			$polisstr = substr($polisstr , 0 , (strlen($polisstr) -1));
		}
		$symmetarray = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );		
		$symmetstr = '';  
		$symmetmin = 0;
		$symmetmax = count($symmetarray);
		if(($this->session->userdata('symmet_mins'))!=null) $symmetmin =  $this->session->userdata('symmet_mins');
		if(($this->session->userdata('symmet_maxs'))!=null) $symmetmax =  $this->session->userdata('symmet_maxs');

		if($symmetmin <= $symmetmax && $symmetmax < count($symmetarray)) {
			for($i= $symmetmin; $i<=$symmetmax; $i++)
			if($symmetarray[$i] != '')$symmetstr .= "'".$symmetarray[$i]."',";
			$symmetstr = substr($symmetstr , 0 , (strlen($symmetstr) -1));
		}

		if(($this->session->userdata('table_mins'))!=null) $qwhere .= " AND ABS(TablePercent) >= '". $this->session->userdata('table_mins')."'";
		if(($this->session->userdata('table_maxs'))!=null) $qwhere .= " AND ABS(TablePercent) <= '". $this->session->userdata('table_maxs')."'";
		if(($this->session->userdata('pricePerCaratmin'))!=null) $qwhere .= " AND ABS(pricepercrt) >= '". $this->session->userdata('pricePerCaratmin')."'";
		if(($this->session->userdata('pricePerCaratmax'))!=null) $qwhere .= " AND ABS(pricepercrt) <= '". $this->session->userdata('pricePerCaratmax')."'";
		$minpricefilter = floatval($this->commonmodel->db_config('minpricefilter'));
		$diamnd_search = check_empty($this->session->userdata('diamnd_search'), '');
		$diamonds_type = check_empty( str_replace( '.', '_', $this->session->userdata('diamonds_type') ), '');
		if( !empty($diamnd_search) ) {
			$qwhere .= " AND Cert_n = '{$diamnd_search}' OR lot = '{$diamnd_search}' OR Stock_n = '{$diamnd_search}'";
		}
		if( !empty($diamonds_type) ) {
			$qwhere .= " AND diamond_type = '{$diamonds_type}'";
		}
		if($searchtype != 'tothreestone' && $searchtype != 'addpendantsetings3stone') {				 
			$sql_qr = 'SELECT  * FROM  '. $this->config->item('table_perfix').'index where ABS(price) > '.$minpricefilter.' '. $qwhere;
		}else {
			$sql_qr = 'SELECT  * FROM  ' . $this->config->item('table_perfix') . 'index where ABS(price) > ' . $minpricefilter . ' ' . $qwhere;
		}
		$sql_id = $sql_qr . ' ' . $sort . " LIMIT 1";
		$resulte_dmid = $this->db->query($sql_id);
		$rowdm_id = $resulte_dmid->result_array();
		$sql = $sql_qr . ' ' . $sort . ' ' . $limit;
		file_put_contents("sqlrrr", $sql);

		$resultminmax = $this->db->query("SELECT ROUND(min(price)) dbminprice, ROUND(max(price)) dbmaxprice, min(carat) dbmincarat, max(carat) dbmaxcarat FROM " . $this->config->item('table_perfix') . "index");
		$qipresult = $resultminmax->result_array();
		$this->session->set_userdata ( 'dbminprice', $qipresult[0]["dbminprice"] );
		$this->session->set_userdata ( 'dbmaxprice', $qipresult[0]["dbmaxprice"] );
		$this->session->set_userdata ( 'dbmincarat', $qipresult[0]["dbmincarat"] );
		$this->session->set_userdata ( 'dbmaxcarat', $qipresult[0]["dbmaxcarat"] );
		$this->session->set_userdata ( 'getShapeQuery', $sql_qr );
		$this->session->set_userdata ( 'getsort_qry', $sql_id );
		$this->session->set_userdata ( 'sort_dmid', $rowdm_id[0]['lot'] );
		$this->session->set_userdata ( 'overtoneQuery', $sql_qr);

		$result = $this->db->query($sql);
		$results['query']  = $sql;
		$results['result']  = $result->result_array();	
		$sql2 = 'SELECT lot FROM '. $this->config->item('table_perfix').'index  where 1=1 '. $qwhere;	

		$result2 = $this->db->query($sql2);
		$results['count']  = $result2->num_rows();
		$this->session->set_userdata ( 'total_diamond_count', $results['count'] );

		return $results;
	}

	/* function getSearch( $page =1 , $rp = 10 ,$sortname = 'price' ,$sortorder = 'desc', $setting_id='', $query= '' , $qtype = 'title' , $oid = '', $searchtype = '', $pageName='search', $fclor='' ){
		$unique_values = $this->unique_set_values($setting_id);
		$results = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
		if(strcmp($searchtype,'toearring')===0){
			$sort = " ORDER BY price ASC";
		}else{
			$sort = "ORDER BY CAST(price as SIGNED INTEGER) ASC";
		}
		$start = (($page-1) * $rp);
		$limit = "LIMIT $start, $rp";

		$qwhere = "";
		$diamIntensity = $this->session->userdata('diamond_intensity');
		$diamOverTone  = $this->session->userdata('diamond_overtone');
		$diamColor = $this->session->userdata('diamond_colrname');

		////// filters values
		$cut_value     = $this->session->userdata('cut_value');
		$clarity_value = $this->session->userdata('clarity_value');
		$color_value   = $this->session->userdata('color_value');
		$polish_value  = $this->session->userdata('polish_value');
		$symtry_value  = $this->session->userdata('symtry_value');
		$flour_name    = $this->session->userdata('flour_name');

		///// get above filters values
		$cutfield_value = getFilterValues($cut_value);
		$clarity_field  = getFilterValues($clarity_value);
		$color_field    = getFilterValues($color_value);
		$polish_field   = getFilterValues($polish_value);
		$symtry_field   = getFilterValues($symtry_value);
		$flour_field    = getFilterValues($flour_name);
		if ($query) $qwhere .= " AND $qtype LIKE '%$query%' ";
		if($oid != '') $qwhere .= " AND id = $oid";

		if( !empty($fclor) ) $qwhere .= " AND fcolor_value = '". $fclor."'"; ///// get fancy colored diamond
		if(($this->session->userdata('searchminprice'))!=null) {
			$qwhere .= " AND `price` >= ". str_replace(array('$', ',', '&#36;'), "", $this->session->userdata('searchminprice') )."";
		}
		if(($this->session->userdata('searchmaxprice'))!=null) {
			$qwhere .= " AND `price` <= ". str_replace(array('$', ',', '&#36;'), "", $this->session->userdata('searchmaxprice') )."";
		}

		$ctcart_value = '';
		$pairing_options = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
		$diamond_pairoption = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );

		$carat_min = $this->session->userdata('caratmin');
		$carat_max = $this->session->userdata('caratmax');
		$earmin_carat = setCarat($carat_min);
		$earmax_carat = setCarat($carat_max, 0.60);

		$center_dmid = $this->session->userdata('center_dmid');
		$rowcenter_dmid = $this->getDetailsByLot($center_dmid);
		$dmCarat = isset($rowcenter_dmid['carat'])?$rowcenter_dmid['carat']:0;

		$min_carat = ( ( $dmCarat / 100 ) * 25 );
		$max_carat = ( ($dmCarat / 100 ) * 30 );
		$minimum_carat = ( $min_carat <= $earmin_carat ? $min_carat : $earmin_carat );
		$maximum_carat = ( $max_carat <= $earmax_carat ? $max_carat : $earmax_carat );

		$ringcarat = $this->session->userdata('ringcarat');
		$ringlength = $this->session->userdata('length');
		$ringwidth = $this->session->userdata('width');

		$carat_qwhere = '';
		if(in_array($searchtype, $diamond_pairoption)) {
			/// get center diamond details
			$center_dmid = $this->session->userdata('center_dmid');
			$rowcenter_dmid = $this->getDetailsByLot($center_dmid);
			$dmCarat = $rowcenter_dmid['carat'];

			$min_carat = ( ( $dmCarat / 100 ) * 25 );
			$max_carat = ( ($dmCarat / 100 ) * 30 ); //( ($this->session->userdata('ctcart_value') / 100 ) * 30 );
			$minimum_dmcarat = ( $earmin_carat <= $min_carat ? $earmin_carat : $min_carat );
			$maximum_dmcarat = ( $earmax_carat <= $max_carat ? $earmax_carat : $max_carat );

			$carat_qwhere .= " AND ABS(carat) >= '". $minimum_dmcarat."'";
			$carat_qwhere .= " AND ABS(carat) <= '". $maximum_dmcarat ."'";
		} else if(in_array($searchtype, $pairing_options)) {
			$mc = $this->session->userdata('caratmin');
			$maxc = $this->session->userdata('caratmax');
			$mnear_carat  = ( ( $mc / 100 ) * 50 );
			$maxear_carat = ( ($maxc / 100 ) * 50 );
			$carat_qwhere .= " AND carat BETWEEN '". $mnear_carat ."' AND '". $maxear_carat ."'";
		} else {
			if(($this->session->userdata('caratmin'))!=null) { $carat_qwhere .= " AND ABS(carat) >= {$carat_min}"; }
			if(($this->session->userdata('caratmax'))!=null) { $carat_qwhere .= " AND ABS(carat) <= {$carat_max}"; }
		}

		if( !empty($setting_id) && !empty($unique_values['unique_carat']) ) {
			$qwhere .= " AND ABS(carat) <= ". str_replace("mm","",$unique_values['unique_carat'])."";
		} else if( !empty($ringcarat) ) {
			$qwhere .= " AND ABS(carat) <= ". str_replace("mm","",$ringcarat)."";
		} else {
			$qwhere .= $carat_qwhere;
		}

		$qwhere .=  " AND Cert IN ('GIA')";
		$shape = '';
		$shapearray_dm = array(
			'B',
			'H',
			'M',
			'AS',
			'PR',
			'P',
			'E',
			'C',
			'R',
			'O'
		);
		if(($this->session->userdata('shape'))!=null) $shape =  $this->session->userdata('shape');

		$shapestr = '';
		if(strlen(str_replace(' ', '', $shape))>0) {
			$shap_dm = explode('.' , $shape);
			$shapes = array_diff($shap_dm, array("SG"));
			$ck_value = ''; $valnm = '';
			foreach ($shapes as $val){
				if($val == 'SG') {
					$ck_value = 'SG';
				}
				if($val != '') {
					if($val == "B"){
						$valnm = 'Round';
					}elseif($val == "PR"){
						$valnm = 'Princess';
					}elseif($val == "C"){
						$valnm = 'Cushion';
					}elseif($val == "R"){
						$valnm = 'Radiant';
					}elseif($val == "E"){
						$valnm = 'Emerald';
					}elseif($val == "P"){
						$valnm = 'Pear';
					}elseif($val == "O"){
						$valnm = 'Oval';
					}elseif($val == "AS"){
						$valnm = 'Asscher';
					}elseif($val == "M"){
						$valnm = 'Marquise';
					}elseif($val == "H"){
						$valnm = 'Heart';
					}
					$shapestr .= "'".$valnm."',"; 
				}
			}
			$ck='';
			if(count(array_filter($shapes)) > 0) {
				$qwhere .=  " AND shape in ( " . substr($shapestr  , 0 , (strlen($shapestr) -1)) . ")";
			}
		}else {
			$qwhere .=  " AND shape in ('PR','AS','E','R','O','M','P','H','B','C','CMB','Princess','Asscher','Emerald','Radiant','Oval','Marquise','Pear','Heart','Baguette','Cushion','Cushion Modified Brilliant')";
		}

		$cutstr = '';  
		$cutmin = 0;
		$cutmax = 4;
		if(($this->session->userdata('cutmin'))!=null) $cutmin = round($this->session->userdata('cutmin'));
		if(($this->session->userdata('cutmax'))!=null) $cutmax = round($this->session->userdata('cutmax'));
		$cutarray = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
	
			$fancycolor = '';
                        if (($this->session->userdata('fancycolor')) != null)
                            $fancycolor = $this->session->userdata('fancycolor');
                        $fancystr = '';
                        if (strlen(str_replace(' ', '', $fancycolor)) > 0) {
                            $fancycolors = explode('.', $fancycolor);
                            foreach ($fancycolors as $val) {
                                if ($val != '')
                                    $fancystr .= "'" . $val . "',";
                            }

                            $qwhere .= " AND fancy_color in ( " . substr($fancystr, 0, (strlen($fancystr) - 1)) . ")";
                        }
                        
                        $fancycolor_ot = '';
                        if (($this->session->userdata('fancycolor_ot')) != null)
                            $fancycolor_ot = $this->session->userdata('fancycolor_ot');
                        $fancystr_ot = '';
                        if (strlen(str_replace(' ', '', $fancycolor_ot)) > 0) {
                            $fancycolor_ots = explode('.', $fancycolor_ot);
                            foreach ($fancycolor_ots as $val) {
                                if ($val != '')
                                    $fancystr_ot .= "'" . $val . "',";
                            }

                            //$qwhere .= " AND match(Comment) against ( " . substr($fancystr_ot, 0, (strlen($fancystr_ot) - 1)) . ")";
                            $qwhere .= " AND Comment in ( " . substr($fancystr_ot, 0, (strlen($fancystr_ot) - 1)) . ")";
                        }
			
			if($fancycolor ){
			    $qwhere .=  " AND color in ('')";
			}else{
			
			    if($this->session->userdata('colormin') != '' && $this->session->userdata('colormax') != '' ) {
				$colors = array('0' => 'D', '1' => 'E', '2' => 'F', '3' => 'G', '4' => 'H', '5' => 'I', '6' => 'J', '7' => 'K', '8' => 'L');
				$color = '';  
				$colormin = 0;
				$colormax = count($colors);
				
				if(($this->session->userdata('colormin'))!=null) $colormin =  $this->session->userdata('colormin');
				if(($this->session->userdata('colormax'))!=null) $colormax =  $this->session->userdata('colormax');			

				if($colormin <= $colormax && $colormax < count($colors)) {
					for($i= $colormin; $i<=$colormax; $i++)
					if($colors[$i] != '')$color .= "'".$colors[$i]."',";
					$color = substr($color , 0 , (strlen($color) -1));
				}
                                
                                $setfancy_colr = $this->session->userdata('setfancy_colr');
                                
				//if(!empty($color_field) && $setfancy_colr == '') {
				if( $setfancy_colr == '' ) {
                                    //$qwhere .=  " AND color in ($color_field)";
                                    $qwhere .=  " AND color in ($color, '')";
                                    
                                } else {
                              //$qwhere .=  " AND color in ('D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','')";
                                }
			  }else{
			    //$qwhere .=  " AND color in ('D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','')";
			  }
			}
                        
                        //if(!empty($color_field) && $setfancy_colr == '') {
//                        if( $setfancy_colr == '' ) {
//                                //$qwhere .=  " AND color in ($color_field)";
//                                $qwhere .=  " AND color in ($color)";
//                                    
//                        } else {
//                           $qwhere .=  " AND color in ('D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','')"; 
//                        }
                        
			$claritys = array('0' => 'IF', '1' => 'VVS1', '2' => 'VVS2', '3' => 'VS1', '4' => 'VS2', '5' => 'SI1', '6' => 'SI2', '7' => 'I1');
			$clarity = '';  
			$claritymin = 0;
			$claritymax = count($claritys);
			 
			if(($this->session->userdata('claritymin'))!=null) $claritymin =  $this->session->userdata('claritymin');
			if(($this->session->userdata('claritymax'))!=null) $claritymax =  $this->session->userdata('claritymax');

			if($claritymin <= $claritymax && $claritymax < count($claritys)) {
				for($i= $claritymin; $i<=$claritymax; $i++)
				if($claritys[$i] != '')$clarity .= "'".$claritys[$i]."',";
				$clarity = substr($clarity , 0 , (strlen($clarity) -1));
			} 	
			
//			if( !empty($clarity_field) ) {
//                            $qwhere .=  " AND clarity in ($clarity_field)";
//                        } else {
//                            //if($clarity != '') $qwhere .=  " AND clarity in ($clarity, 'I1')";			
//                        }	
                        if($clarity != '') { $qwhere .=  " AND clarity in ($clarity)"; }
                        
			$fluroarray = array('0' => 'None', '1' => 'Faint', '2' => 'Medium', '3' => 'Strong', '4' => 'Very Strong');
	
			$flurostr = '';  
			$fluromin = 0;
			$fluromax = count($fluroarray);
			if(($this->session->userdata('fluro_mins'))!=null) $fluromin =  $this->session->userdata('fluro_mins');
			if(($this->session->userdata('fluro_maxs'))!=null) $fluromax =  $this->session->userdata('fluro_maxs');

			if($fluromin <= $fluromax && $fluromax <= count($fluroarray)) {
				for($i= $fluromin; $i <= $fluromax; $i++)
				if(isset( $fluroarray[$i]) && $fluroarray[$i] != '')$flurostr .= "'".$fluroarray[$i]."',";
			}
                        
                        $flurostrs = substr($flurostr , 0 , (strlen($flurostr) -1));
			
//                        if( !empty($flour_field) ) {
//                            $qwhere .=  " AND Flour in ($flour_field)";
//                        } else {
//                            //if($flurostr != '') $qwhere .=  " AND Flour in ($flurostr)";
//                        }
                        if($flurostrs != '') { 
                            //$qwhere .=  " AND Flour in ($flurostrs, '')"; 
                            
                        }
			
                        //$polisarray = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
                        $polisarray = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
			$polisstr = '';  
			$polismin = 0;
			$polismax = count($polisarray);
			
			if(($this->session->userdata('polismin_mins'))!=null) $polismin =  $this->session->userdata('polismin_mins');
			if(($this->session->userdata('polismax_maxs'))!=null) $polismax =  $this->session->userdata('polismax_maxs');

			if($polismin <= $polismax && $polismax < count($polisarray)) {
				for($i= $polismin; $i<=$polismax; $i++)
				if($polisarray[$i] != '')$polisstr .= "'".$polisarray[$i]."',";
				$polisstr = substr($polisstr , 0 , (strlen($polisstr) -1));
			} 	
			
//			if( !empty($polish_field) ) {
//                            $qwhere .=  " AND Polish IN ($polish_field)";
//                        } else {
//                            //if($polisstr != '') $qwhere .=  " AND Polish IN ($polisstr)";
//                        }
                        if($polisstr != '') {
                            //$qwhere .=  " AND Polish IN ($polisstr, '')";
                            }
			
			//$symmetarray = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );		
			$symmetarray = array('0' => 'Fair', '1' => 'Good', '2' => 'Very Good', '3' => 'Excellent', '4' => 'Ideal');
		
			$symmetstr = '';  
			$symmetmin = 0;
			$symmetmax = count($symmetarray);
			if(($this->session->userdata('symmet_mins'))!=null) $symmetmin =  $this->session->userdata('symmet_mins');
			if(($this->session->userdata('symmet_maxs'))!=null) $symmetmax =  $this->session->userdata('symmet_maxs');
			
			if($symmetmin <= $symmetmax && $symmetmax < count($symmetarray)) {
				for($i= $symmetmin; $i<=$symmetmax; $i++)
				if($symmetarray[$i] != '')$symmetstr .= "'".$symmetarray[$i]."',";
				$symmetstr = substr($symmetstr , 0 , (strlen($symmetstr) -1));
			} 	
			
//                        if( !empty($symtry_field) ) {
//                            $qwhere .=  " AND Sym in ($symtry_field)";
//                        } else {
//                            //if($symmetstr != '') $qwhere .=  " AND Sym in ($symmetstr)";
//                        }
                        if($symmetstr != '') { 
                            //$qwhere .=  " AND Sym in ($symmetstr, '')"; 
                            
                        }
			
			if(($this->session->userdata('table_mins'))!=null) $qwhere .= " AND ABS(TablePercent) >= '". $this->session->userdata('table_mins')."'";
			if(($this->session->userdata('table_maxs'))!=null) $qwhere .= " AND ABS(TablePercent) <= '". $this->session->userdata('table_maxs')."'";
			if(($this->session->userdata('pricePerCaratmin'))!=null) $qwhere .= " AND ABS(pricepercrt) >= '". $this->session->userdata('pricePerCaratmin')."'";
			if(($this->session->userdata('pricePerCaratmax'))!=null) $qwhere .= " AND ABS(pricepercrt) <= '". $this->session->userdata('pricePerCaratmax')."'";
			
			$minpricefilter = floatval($this->Commonmodel->db_config('minpricefilter'));

// PAPILLON UPDATE 20120411
		//$sql = 'SELECT  * FROM  '. $this->config->item('table_perfix').'products where price > '.$minpricefilter.' '. $qwhere . ' ' . $sort . ' '. $limit;
		//$qwhere .=  " AND cert IN ('GIA','AGS')";                        
                $diamnd_search = check_empty($this->session->userdata('diamnd_search'), '');
                $diamonds_type = check_empty( str_replace( '.', '_', $this->session->userdata('diamonds_type') ), '');
                
                if( !empty($diamnd_search) ) {
                    $qwhere .= " AND Cert_n = '{$diamnd_search}' OR lot = '{$diamnd_search}' OR Stock_n = '{$diamnd_search}'";
                }
                
                if( !empty($diamonds_type) ) {
                    $qwhere .= " AND diamond_type = '{$diamonds_type}'";
                } else {
                    //$qwhere .= " AND diamond_type = ''";
                }
                
		if($searchtype != 'tothreestone' && $searchtype != 'addpendantsetings3stone') {				 
				$sql_qr = 'SELECT  * FROM  '. $this->config->item('table_perfix').'index where ABS(price) > '.$minpricefilter.' '. $qwhere;
		}else {
			$sql_qr = 'SELECT  * FROM  ' . $this->config->item('table_perfix') . 'index where ABS(price) > ' . $minpricefilter . ' ' . $qwhere;
				//$sql = 'SELECT ' . $this->config->item('table_perfix') . 'products.* FROM icejewel_db.' . $this->config->item('table_perfix') . 'threestones t, ' . $this->config->item('table_perfix') . 'products where threestoneslot = ' . $this->config->item('table_perfix') . 'products.lot AND price > ' . $minpricefilter. ' ' . $qwhere . ' ' . $sort . ' ' . $limit;
		}
		$sql_id = $sql_qr . ' ' . $sort . " LIMIT 1";
		$resulte_dmid = $this->db->query($sql_id);
		$rowdm_id = $resulte_dmid->result_array();

		$sql = $sql_qr . ' ' . $sort . ' ' . $limit;                
		//echo $sql; exit;
		//file_put_contents("sqlrrr", $sql);
		$resultminmax = $this->db->query("SELECT ROUND(min(price)) dbminprice, ROUND(max(price)) dbmaxprice, min(carat) dbmincarat, max(carat) dbmaxcarat FROM " . $this->config->item('table_perfix') . "index");
		$qipresult = $resultminmax->result_array();
		$this->session->set_userdata ( 'dbminprice', $qipresult[0]["dbminprice"] );
		$this->session->set_userdata ( 'dbmaxprice', $qipresult[0]["dbmaxprice"] );
		$this->session->set_userdata ( 'dbmincarat', $qipresult[0]["dbmincarat"] );
		$this->session->set_userdata ( 'dbmaxcarat', $qipresult[0]["dbmaxcarat"] );
		$this->session->set_userdata ( 'getShapeQuery', $sql_qr );
		$this->session->set_userdata ( 'getsort_qry', $sql_id );
		$this->session->set_userdata ( 'sort_dmid', isset($rowdm_id[0]['lot'])?$rowdm_id[0]['lot']:0 );
		$this->session->set_userdata ( 'overtoneQuery', $sql_qr);
		// END PAPILLON UPDATE 20120411
	 	$result = $this->db->query($sql);
		$results['query']  = $sql;
		$results['result']  = $result->result_array();	
		$sql2 = 'SELECT  lot FROM  '. $this->config->item('table_perfix').'index  where 1=1 '. $qwhere;	

		$result2 = $this->db->query($sql2);
		$results['count']  = $result2->num_rows();
		$this->session->set_userdata ( 'total_diamond_count', $results['count'] );
		return $results;
	} */
	
	function getSearch( $page =1 , $rp = 10 ,$sortname = 'price' ,$sortorder = 'desc', $setting_id='', $query= '' , $qtype = 'title' , $oid = '', $searchtype = '', $pageName='search', $fclor='' ){
		$unique_values = $this->unique_set_values($setting_id);
		$results = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
		if(strcmp($searchtype,'toearring')===0){
			$sort = " ORDER BY price ASC";
		}else{
			$sort = "ORDER BY CAST(price as SIGNED INTEGER) ASC";
		}
		$start = (($page-1) * $rp);
		$limit = "LIMIT $start, $rp";

		$qwhere = "";
		$diamIntensity = $this->session->userdata('diamond_intensity');
		$diamOverTone  = $this->session->userdata('diamond_overtone');
		$diamColor = $this->session->userdata('diamond_colrname');

		/* filters values */
		$cut_value     = $this->session->userdata('cut_value');
		$clarity_value = $this->session->userdata('clarity_value');
		$color_value   = $this->session->userdata('color_value');
		$polish_value  = $this->session->userdata('polish_value');
		$symtry_value  = $this->session->userdata('symtry_value');
		$flour_name    = $this->session->userdata('flour_name');

		/* get above filters values */
		$cutfield_value = getFilterValues($cut_value);
		$clarity_field  = getFilterValues($clarity_value);
		$color_field    = getFilterValues($color_value);
		$polish_field   = getFilterValues($polish_value);
		$symtry_field   = getFilterValues($symtry_value);
		$flour_field    = getFilterValues($flour_name);
		if ($query) $qwhere .= " AND $qtype LIKE '%$query%' ";
		if($oid != '') $qwhere .= " AND id = $oid";

		if( !empty($fclor) ) $qwhere .= " AND fcolor_value = '". $fclor."'"; ///// get fancy colored diamond
		if(($this->session->userdata('searchminprice'))!=null) {
			$qwhere .= " AND `price` >= ". str_replace(array('$', ',', '&#36;'), "", $this->session->userdata('searchminprice') )."";
		}
		if(($this->session->userdata('searchmaxprice'))!=null) {
			$qwhere .= " AND `price` <= ". str_replace(array('$', ',', '&#36;'), "", $this->session->userdata('searchmaxprice') )."";
		}

		$ctcart_value = '';
		$pairing_options = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
		$diamond_pairoption = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );

		$carat_min = $this->session->userdata('caratmin');
		$carat_max = $this->session->userdata('caratmax');
		$earmin_carat = setCarat($carat_min);
		$earmax_carat = setCarat($carat_max, 0.60);

		$center_dmid = $this->session->userdata('center_dmid');
		$rowcenter_dmid = $this->getDetailsByLot($center_dmid);
		$dmCarat = $rowcenter_dmid['carat'];

		$min_carat = ( ( $dmCarat / 100 ) * 25 );
		$max_carat = ( ($dmCarat / 100 ) * 30 );
		$minimum_carat = ( $min_carat <= $earmin_carat ? $min_carat : $earmin_carat );
		$maximum_carat = ( $max_carat <= $earmax_carat ? $max_carat : $earmax_carat );

		$ringcarat = $this->session->userdata('ringcarat');
		$ringlength = $this->session->userdata('length');
		$ringwidth = $this->session->userdata('width');

		$carat_qwhere = '';
		if(in_array($searchtype, $diamond_pairoption)) {
			$center_dmid = $this->session->userdata('center_dmid');
			$rowcenter_dmid = $this->getDetailsByLot($center_dmid);
			$dmCarat = $rowcenter_dmid['carat'];

			$min_carat = ( ( $dmCarat / 100 ) * 25 );
			$max_carat = ( ($dmCarat / 100 ) * 30 ); //( ($this->session->userdata('ctcart_value') / 100 ) * 30 );
			$minimum_dmcarat = ( $earmin_carat <= $min_carat ? $earmin_carat : $min_carat );
			$maximum_dmcarat = ( $earmax_carat <= $max_carat ? $earmax_carat : $max_carat );

			$carat_qwhere .= " AND ABS(carat) >= '". $minimum_dmcarat."'";
			$carat_qwhere .= " AND ABS(carat) <= '". $maximum_dmcarat ."'";
		} else if(in_array($searchtype, $pairing_options)) {
			$mc = $this->session->userdata('caratmin');
			$maxc = $this->session->userdata('caratmax');
			$mnear_carat  = ( ( $mc / 100 ) * 50 );
			$maxear_carat = ( ($maxc / 100 ) * 50 );
			$carat_qwhere .= " AND carat BETWEEN '". $mnear_carat ."' AND '". $maxear_carat ."'";
		} else {
			if(($this->session->userdata('caratmin'))!=null) { $carat_qwhere .= " AND ABS(carat) >= {$carat_min}"; }
			if(($this->session->userdata('caratmax'))!=null) { $carat_qwhere .= " AND ABS(carat) <= {$carat_max}"; }
		}

		if( !empty($setting_id) && !empty($unique_values['unique_carat']) ) {
			$qwhere .= " AND ABS(carat) = {$unique_values['unique_carat']}";
		} else if( !empty($ringcarat) ) {
			$qwhere .= " AND ABS(carat) = {$ringcarat}";
		} else {
			$qwhere .= $carat_qwhere;
		}

		$qwhere .=  " AND Cert IN ('GIA')";
		$shape = '';
		$shapearray_dm = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
		if(isset($_SESSION['rqring_fields'])){
			$selectedShape = strtoupper(trim((string)$this->session->userdata('shape')));
			$validSelectedShapes = array('B','PR','C','R','E','P','O','AS','M','H');
			// The customer's latest shape choice must win over the ring's saved
			// sample shape (especially for peg-head and multi-shape settings).
			$shaped = $searchtype === 'addtoring' && in_array($selectedShape, $validSelectedShapes, true)
				? $selectedShape
				: (isset($_SESSION['rqring_fields']['rings_shape']) ? $_SESSION['rqring_fields']['rings_shape'] : $this->session->userdata('shape'));
			$shape = '';
			if(strcasecmp(trim((string) $shaped), 'Support any shape') !== 0){
				$shapeKey = strtoupper(rawurldecode(trim((string) $shaped)));
				$shapeKey = trim(preg_replace('/\s+/', ' ', str_replace(array('-', '_'), ' ', $shapeKey)));
				$shapeMap = array(
					'ROUND' => 'B', 'BRILLIANT' => 'B', 'B' => 'B',
					'PRINCESS' => 'PR', 'PR' => 'PR',
					'CUSHION' => 'C', 'RECTANGULAR CUSHION' => 'C', 'SQUARE CUSHION' => 'C', 'C' => 'C',
					'RADIANT' => 'R', 'RECTANGULAR RADIANT' => 'R', 'SQUARE RADIANT' => 'R', 'R' => 'R',
					'EMERALD' => 'E', 'E' => 'E', 'PEAR' => 'P', 'P' => 'P',
					'OVAL' => 'O', 'OV' => 'O', 'O' => 'O', 'ASSCHER' => 'AS', 'AS' => 'AS',
					'MARQUISE' => 'M', 'M' => 'M', 'HEART' => 'H', 'H' => 'H'
				);
				$shape = isset($shapeMap[$shapeKey]) ? $shapeMap[$shapeKey] : $shaped;
			}
		}else{
			if(($this->session->userdata('shape'))!=null) $shape =  $this->session->userdata('shape');
		}

		$shapestr = '';
		if(strlen(str_replace(' ', '', $shape))>0) {
			$shap_dm = explode('.' , $shape);
			$shapes = array_diff($shap_dm, array("SG"));
			$shapeNames = array('B'=>'ROUND','PR'=>'PRINCESS','C'=>'CUSHION','R'=>'RADIANT','E'=>'EMERALD','P'=>'PEAR','O'=>'OVAL','AS'=>'ASSCHER','M'=>'MARQUISE','H'=>'HEART');
			$shapeValues = array();
			foreach ($shapes as $val){
				$code = strtoupper(trim((string)$val));
				if (!isset($shapeNames[$code])) continue;
				$shapeValues[] = "'" . $code . "'";
				$shapeValues[] = "'" . $shapeNames[$code] . "'";
			}
			if ($shapeValues) {
				$qwhere .= " AND UPPER(TRIM(shape)) IN (" . implode(',', array_unique($shapeValues)) . ")";
			} 
		}else {
			$qwhere .=  " AND shape in ('PR','AS','E','R','O','M','P','H','B','C','CMB','Princess','Asscher','Emerald','Radiant','Oval','Marquise','Pear','Heart','Baguette','Cushion','Cushion Modified Brilliant')";
		}

		$cutstr = '';  
		$cutmin = 0;
		$cutmax = 4;
		if(($this->session->userdata('cutmin'))!=null) $cutmin = round($this->session->userdata('cutmin'));
		if(($this->session->userdata('cutmax'))!=null) $cutmax = round($this->session->userdata('cutmax'));
		$cutarray = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
		$fancycolor = '';
		if (($this->session->userdata('fancycolor')) != null)
			$fancycolor = $this->session->userdata('fancycolor');

		$fancystr = '';
		if (strlen(str_replace(' ', '', $fancycolor)) > 0) {
			$fancycolors = explode('.', $fancycolor);
			foreach ($fancycolors as $val) {
				if ($val != '')
					$fancystr .= "'" . $val . "',";
			}
			$qwhere .= " AND fancy_color in ( " . substr($fancystr, 0, (strlen($fancystr) - 1)) . ")";
		}

		$fancycolor_ot = '';
		if (($this->session->userdata('fancycolor_ot')) != null)
			$fancycolor_ot = $this->session->userdata('fancycolor_ot');

		$fancystr_ot = '';
		if (strlen(str_replace(' ', '', $fancycolor_ot)) > 0) {
			$fancycolor_ots = explode('.', $fancycolor_ot);
			foreach ($fancycolor_ots as $val) {
				if ($val != '')
					$fancystr_ot .= "'" . $val . "',";
			}
			$qwhere .= " AND Comment in ( " . substr($fancystr_ot, 0, (strlen($fancystr_ot) - 1)) . ")";
		}

		if($fancycolor ){
			$qwhere .=  " AND color in ('')";
		}else{
			if($this->session->userdata('colormin') != '' && $this->session->userdata('colormax') != '' ) {
				$colors = array('0' => 'D', '1' => 'E', '2' => 'F', '3' => 'G', '4' => 'H', '5' => 'I', '6' => 'J', '7' => 'K', '8' => 'L');
				$color = '';  
				$colormin = 0;
				$colormax = count($colors);

				if(($this->session->userdata('colormin'))!=null) $colormin =  $this->session->userdata('colormin');
				if(($this->session->userdata('colormax'))!=null) $colormax =  $this->session->userdata('colormax');			
				if($colormin <= $colormax && $colormax < count($colors)) {
					for($i= $colormin; $i<=$colormax; $i++)
					if($colors[$i] != '')$color .= "'".$colors[$i]."',";
					$color = substr($color , 0 , (strlen($color) -1));
				}
				$setfancy_colr = $this->session->userdata('setfancy_colr');
				if( $setfancy_colr == '' ) {
					$qwhere .=  " AND color in ($color, '')";
				}
			}
		}

		$claritys = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
		$clarity = '';  
		$claritymin = 0;
		$claritymax = count($claritys);

		if(($this->session->userdata('claritymin'))!=null) $claritymin =  $this->session->userdata('claritymin');
		if(($this->session->userdata('claritymax'))!=null) $claritymax =  $this->session->userdata('claritymax');

		if($claritymin <= $claritymax && $claritymax < count($claritys)) {
			for($i= $claritymin; $i<=$claritymax; $i++)
			if($claritys[$i] != '')$clarity .= "'".$claritys[$i]."',";
			$clarity = substr($clarity , 0 , (strlen($clarity) -1));
		}

		if($clarity != '') { $qwhere .=  " AND clarity in ($clarity)"; }
		$fluroarray = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );	
		$flurostr = '';  
		$fluromin = 0;
		$fluromax = count($fluroarray);
		if(($this->session->userdata('fluro_mins'))!=null) $fluromin =  $this->session->userdata('fluro_mins');
		if(($this->session->userdata('fluro_maxs'))!=null) $fluromax =  $this->session->userdata('fluro_maxs');

		if($fluromin <= $fluromax && $fluromax <= count($fluroarray)) {
			for($i= $fluromin; $i <= $fluromax; $i++)
			if($fluroarray[$i] != '')$flurostr .= "'".$fluroarray[$i]."',";
		}
		$flurostrs = substr($flurostr , 0 , (strlen($flurostr) -1));
		$polisarray = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
		$polisstr = '';
		$polismin = 0;
		$polismax = count($polisarray);

		if(($this->session->userdata('polismin_mins'))!=null) $polismin =  $this->session->userdata('polismin_mins');
		if(($this->session->userdata('polismax_maxs'))!=null) $polismax =  $this->session->userdata('polismax_maxs');

		if($polismin <= $polismax && $polismax < count($polisarray)) {
			for($i= $polismin; $i<=$polismax; $i++)
			if($polisarray[$i] != '')$polisstr .= "'".$polisarray[$i]."',";
			$polisstr = substr($polisstr , 0 , (strlen($polisstr) -1));
		}

		$symmetarray = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
		$symmetstr = '';
		$symmetmin = 0;
		$symmetmax = count($symmetarray);
		if(($this->session->userdata('symmet_mins'))!=null) $symmetmin =  $this->session->userdata('symmet_mins');
		if(($this->session->userdata('symmet_maxs'))!=null) $symmetmax =  $this->session->userdata('symmet_maxs');

		if($symmetmin <= $symmetmax && $symmetmax < count($symmetarray)) {
			for($i= $symmetmin; $i<=$symmetmax; $i++)
			if($symmetarray[$i] != '')$symmetstr .= "'".$symmetarray[$i]."',";
			$symmetstr = substr($symmetstr , 0 , (strlen($symmetstr) -1));
		} 	

		if(($this->session->userdata('table_mins'))!=null) $qwhere .= " AND ABS(TablePercent) >= '". $this->session->userdata('table_mins')."'";
		if(($this->session->userdata('table_maxs'))!=null) $qwhere .= " AND ABS(TablePercent) <= '". $this->session->userdata('table_maxs')."'";
		if(($this->session->userdata('pricePerCaratmin'))!=null) $qwhere .= " AND ABS(pricepercrt) >= '". $this->session->userdata('pricePerCaratmin')."'";
		if(($this->session->userdata('pricePerCaratmax'))!=null) $qwhere .= " AND ABS(pricepercrt) <= '". $this->session->userdata('pricePerCaratmax')."'";

		$minpricefilter = floatval($this->Commonmodel->db_config('minpricefilter'));
		$diamnd_search = check_empty($this->session->userdata('diamnd_search'), '');
		$diamonds_type = check_empty( str_replace( '.', '_', $this->session->userdata('diamonds_type') ), '');
		if( !empty($diamnd_search) ) {
			$qwhere .= " AND Cert_n = '{$diamnd_search}' OR lot = '{$diamnd_search}' OR Stock_n = '{$diamnd_search}'";
		}

		if( !empty($diamonds_type) ) {
			$qwhere .= " AND diamond_type = '{$diamonds_type}'";
		}

		if($searchtype != 'tothreestone' && $searchtype != 'addpendantsetings3stone') {				 
			$sql_qr = 'SELECT  * FROM  '. $this->config->item('table_perfix').'index where ABS(price) > '.$minpricefilter.' '. $qwhere;
		}else {
			$sql_qr = 'SELECT  * FROM  ' . $this->config->item('table_perfix') . 'index where ABS(price) > ' . $minpricefilter . ' ' . $qwhere;
		}
		$sql_id = $sql_qr . ' ' . $sort . " LIMIT 1";
		$resulte_dmid = $this->db->query($sql_id);
		$rowdm_id = $resulte_dmid->result_array();
		$sql = $sql_qr . ' ' . $sort . ' ' . $limit;                
		//echo $sql; exit;
		$resultminmax = $this->db->query("SELECT ROUND(min(price)) dbminprice, ROUND(max(price)) dbmaxprice, min(carat) dbmincarat, max(carat) dbmaxcarat FROM " . $this->config->item('table_perfix') . "index");
		$qipresult = $resultminmax->result_array();
		$this->session->set_userdata ( 'dbminprice', $qipresult[0]["dbminprice"] );
		$this->session->set_userdata ( 'dbmaxprice', $qipresult[0]["dbmaxprice"] );
		$this->session->set_userdata ( 'dbmincarat', $qipresult[0]["dbmincarat"] );
		$this->session->set_userdata ( 'dbmaxcarat', $qipresult[0]["dbmaxcarat"] );
		$this->session->set_userdata ( 'getShapeQuery', $sql_qr );
		$this->session->set_userdata ( 'getsort_qry', $sql_id );
		$this->session->set_userdata ( 'sort_dmid', $rowdm_id[0]['lot'] );
		$this->session->set_userdata ( 'overtoneQuery', $sql_qr);

	 	$result = $this->db->query($sql);
		$results['query']  = $sql;
		$results['result']  = $result->result_array();	
		$sql2 = 'SELECT  lot FROM  '. $this->config->item('table_perfix').'index  where 1=1 '. $qwhere;	

		$result2 = $this->db->query($sql2);
		$results['count']  = $result2->num_rows();
		$this->session->set_userdata ( 'total_diamond_count', $results['count'] );

		return $results;
	}

	function getNewSearch( $page =1 , $rp = 10 ,$sortname = 'price' ,$sortorder = 'desc', $setting_id='', $query= '' , $qtype = 'title' , $oid = '', $searchtype = '', $pageName='search', $fclor='' ){
		$start      = (($page-1) * $rp);
		$qwhere     = "";
		$results    = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
		$sort       = " ORDER BY ABS(price) DESC";
		$limit      = "LIMIT $start, $rp";

		$minpricefilter = floatval($this->commonmodel->db_config('minpricefilter'));
		$minprice   = 0;
		$sql_qr	= 'SELECT  * FROM  '. $this->config->item('table_perfix').'index where ABS(price) > '.$minprice.' '. $qwhere;
		$sql                    = $sql_qr . ' ' . $sort . ' ' . $limit;  
	 	$result                 = $this->db->query($sql);
		$results['query']       = $sql;
		$results['result']      = $result->result_array();	
		$sql2                   = 'SELECT  lot FROM  '. $this->config->item('table_perfix').'index  where 1=1 '. $qwhere;	
		$result2                = $this->db->query($sql2);
        $results['count']       = $result2->num_rows();

        return $results;
	}

	// Data get from without where any table
	function getdata_any_table_limit_order_where($table_name, $where, $limit, $offset, $order){
		$this->db->select('*');
		$this->db->where($where);  
		$this->db->from($table_name);
		$this->db->limit($limit, $offset);
		$this->db->order_by($order, 'ASC');
		$query = $this->db->get();
	    if ( $query->num_rows() > 0 ){
	        return $query->result_array();
	    }
	}

	function getdata_any_table_limit_order_where_diamonds($table_name, $where, $limit, $offset, $order, $sort){
		$this->db->select('*');
		$this->db->where($where);  
		$this->db->from($table_name);
		$this->db->limit($limit, $offset);
		$this->db->order_by($order, $sort);
		$query = $this->db->get();
	    if ( $query->num_rows() > 0 ){
	        return $query->result_array();
	    }
	}

	function count_gemstones_table($where, $wherein1, $table_name){
		$sql = 'SELECT DISTINCT(uid) FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' \''.$value.'\'';
			}else{
				$sql .= ' AND '.$key.' \''.$value.'\'';
			}
			$i++;
		}
		if(!empty($wherein1)){
			$sql .= ' AND shape IN (\''.implode("','",$wherein1).'\')';
		}
		$sql .= ' AND fcolor_value = \'\'';
		$result = $this->db->query($sql);
		return $result->num_rows();
	}
	
	function count_gemstones_table1($where, $wherein1, $wherein2, $wherein3, $wherein4, $table_name){
		$sql = 'SELECT DISTINCT(id) FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' \''.$value.'\'';
			}else{
				$sql .= ' AND '.$key.' \''.$value.'\'';
			}
			$i++;
		}
		if(!empty($wherein1)){
			$sql .= ' AND shape IN (\''.implode("','",$wherein1).'\')';
		}
		
		if(!empty($wherein2)){
			$sql .= ' AND color IN (\''.implode("','",$wherein2).'\')';
		}
		
		if(!empty($wherein3)){
			$sql .= ' AND clarity IN (\''.implode("','",$wherein3).'\')';
		}
		if(!empty($wherein4)){
			$sql .= ' AND diamond_type IN (\''.implode("','",$wherein4).'\')';
		}
	
		//$sql .= ' AND fcolor_value = \'\'';
		$result = $this->db->query($sql);
		return $result->num_rows();
	}
	
	
	function count_gemstones_table2($where, $wherein1, $table_name){
		$sql = 'SELECT DISTINCT(id) FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' \''.$value.'\'';
			}else{
				$sql .= ' AND '.$key.' \''.$value.'\'';
			}
			$i++;
		}
// 		if(!empty($wherein1)){
// 			$sql .= ' AND shape IN (\''.implode("','",$wherein1).'\')';
// 		}
// 		$sql .= ' AND fcolor_value = \'\'';
		$result = $this->db->query($sql);
		return $result->num_rows();
	}
	
	function count_gemstones_table3($where, $wherein1, $table_name){
		$sql = 'SELECT DISTINCT(id) FROM '.$table_name;
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' \''.$value.'\'';
			}else{
				$sql .= ' AND '.$key.' \''.$value.'\'';
			}
			$i++;
		}
// 		if(!empty($wherein1)){
// 			$sql .= ' AND shape IN (\''.implode("','",$wherein1).'\')';
// 		}
// 		$sql .= ' AND fcolor_value = \'\'';
		$result = $this->db->query($sql);
		return $result->num_rows();
	}
	
	function count_gemstones_table4($where, $wherein1, $wherein2, $wherein3, $wherein4,$wherein5, $table_name){
		$sql = 'SELECT DISTINCT(id) FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' \''.$value.'\'';
			}else{
				$sql .= ' AND '.$key.' \''.$value.'\'';
			}
			$i++;
		}
		if(!empty($wherein1)){
			$sql .= ' AND shape IN (\''.implode("','",$wherein1).'\')';
		}
		
		if(!empty($wherein2)){
			$sql .= ' AND fancy_color IN (\''.implode("','",$wherein2).'\')';
		}
		
		if(!empty($wherein3)){
			$sql .= ' AND clarity IN (\''.implode("','",$wherein3).'\')';
		}
		if(!empty($wherein4)){
			$sql .= ' AND diamond_type IN (\''.implode("','",$wherein4).'\')';
		}
		if(!empty($wherein5)){
			$sql .= ' AND fancy_color IN (\''.implode("','",$wherein5).'\')';
		}
		//$sql .= ' AND fcolor_value = \'\'';
		$result = $this->db->query($sql);
		return $result->num_rows();
	}
	
	function getdata_gemstones1($table_name, $where, $wherein1, $wherein2, $wherein3, $wherein4, $limit, $offset, $order, $sort){
		$sql = 'SELECT * FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' \''.$value.'\'';
			}else{
				$sql .= ' AND '.$key.' \''.$value.'\'';
			}
			$i++;
		}
		if(!empty($wherein1)){
			$sql .= ' AND shape IN (\''.implode("','",$wherein1).'\')';
		}
		if(!empty($wherein2)){
		    
			$sql .= ' AND color IN (\''.implode("','",$wherein2).'\')';
		}
		
		if(!empty($wherein3)){
			$sql .= ' AND clarity IN (\''.implode("','",$wherein3).'\')';
		}
		
		if(!empty($wherein4)){
			$sql .= ' AND diamond_type IN (\''.implode("','",$wherein4).'\')';
		}
		//$sql .= ' AND fcolor_value = \'\'';
		$sql .= ' ORDER BY '.$order.' '.$sort.'';
		$sql .= ' LIMIT '.$offset.','.$limit.'';
		$result = $this->db->query($sql);

		return $results = $result->result_array();
	}
	
	function getdata_gemstones4($table_name, $where, $wherein1, $wherein2, $wherein3, $wherein4,$wherein5, $limit, $offset, $order, $sort){
		
		$sql = 'SELECT * FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' \''.$value.'\'';
			}else{
				$sql .= ' AND '.$key.' \''.$value.'\'';
			}
			$i++;
		}
		if(!empty($wherein1)){
			$sql .= ' AND shape IN (\''.implode("','",$wherein1).'\')';
		}
		if(!empty($wherein2)){
		    
			$sql .= ' AND fancy_color IN (\''.implode("','",$wherein2).'\')';
		}
		
		if(!empty($wherein3)){
			$sql .= ' AND clarity IN (\''.implode("','",$wherein3).'\')';
		}
		
		if(!empty($wherein4)){
			$sql .= ' AND diamond_type IN (\''.implode("','",$wherein4).'\')';
		}
		
		if(!empty($wherein5)){
		    
			$sql .= ' AND fancy_color IN (\''.implode("','",$wherein5).'\')';
		}
		//$sql .= ' AND fcolor_value = \'\'';
		$sql .= ' ORDER BY '.$order.' '.$sort.'';
		$sql .= ' LIMIT '.$offset.','.$limit.'';
		$result = $this->db->query($sql);

		return $results = $result->result_array();
	}

	function getdata_gemstones($table_name, $where, $wherein1, $limit, $offset, $order, $sort){
		$sql = 'SELECT * FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' \''.$value.'\'';
			}else{
				$sql .= ' AND '.$key.' \''.$value.'\'';
			}
			$i++;
		}
		if(!empty($wherein1)){
			$sql .= ' AND shape IN (\''.implode("','",$wherein1).'\')';
		}
		$sql .= ' AND fcolor_value = \'\'';
		$sql .= ' ORDER BY '.$order.' '.$sort.'';
		$sql .= ' LIMIT '.$offset.','.$limit.'';
		$result = $this->db->query($sql);

		return $results = $result->result_array();
	}
	
	function getdata_gemstones2($table_name, $where, $wherein1, $limit, $offset, $order, $sort){
		$sql = 'SELECT * FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' \''.$value.'\'';
			}else{
				$sql .= ' AND '.$key.' \''.$value.'\'';
			}
			$i++;
		}
// 		if(!empty($wherein1)){
// 			$sql .= ' AND shape IN (\''.implode("','",$wherein1).'\')';
// 		}
		//$sql .= ' AND fcolor_value = \'\'';
		$sql .= ' ORDER BY '.$order.' '.$sort.'';
		if ($limit > 0) {
            $sql .= ' LIMIT '.$offset.','.$limit;
        }
		$result = $this->db->query($sql);
		

		return $results = $result->result_array();
	}
	
	function getdata_gemstones3($table_name, $where, $wherein1, $limit, $offset, $order, $sort){
		$sql = 'SELECT * FROM '.$table_name;
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' \''.$value.'\'';
			}else{
				$sql .= ' AND '.$key.' \''.$value.'\'';
			}
			$i++;
		}
// 		if(!empty($wherein1)){
// 			$sql .= ' AND shape IN (\''.implode("','",$wherein1).'\')';
// 		}
		//$sql .= ' AND fcolor_value = \'\'';
		$sql .= ' ORDER BY '.$order.' '.$sort.'';
		$sql .= ' LIMIT '.$offset.','.$limit.'';
		$result = $this->db->query($sql);
		

		return $results = $result->result_array();
	}

	function count_white_diamonds_table($where, $where1, $table_name){
		$sql = 'SELECT DISTINCT(uid) FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' \''.$value.'\'';
			}else{
				$sql .= ' AND '.$key.' \''.$value.'\'';
			}
			$i++;
		}
		if(!empty($where1)){
			$sql .= ' AND clarity IN ('.substr($where1, 0, -1).')';
		}
		$sql .= ' AND fcolor_value = \'\'';
		$result = $this->db->query($sql);
		return $result->num_rows();
	}
	
	function count_white_diamonds_table1($where, $where1, $table_name){
		$sql = 'SELECT DISTINCT(id) FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' \''.$value.'\'';
			}else{
				$sql .= ' AND '.$key.' \''.$value.'\'';
			}
			$i++;
		}
		if(!empty($where1)){
			$sql .= ' AND clarity IN ('.substr($where1, 0, -1).')';
		}
		//$sql .= ' AND fcolor_value = \'\'';
		$result = $this->db->query($sql);
		
		return $result->num_rows();
	}

	function getdata_white_diamonds($table_name, $where, $where1, $limit, $offset, $order, $sort){
		$sql = 'SELECT * FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' \''.$value.'\'';
			}else{
				$sql .= ' AND '.$key.' \''.$value.'\'';
			}
			$i++;
		}
		if(!empty($where1)){
			$sql .= ' AND clarity IN ('.substr($where1, 0, -1).')';
			
		}
		$sql .= ' AND fcolor_value = \'\'';
		$sql .= ' ORDER BY '.$order.' '.$sort.'';
		$sql .= ' LIMIT '.$offset.','.$limit.'';
		$result = $this->db->query($sql);

		return $results = $result->result_array();
	}
	
	
	function getdata_white_diamonds1($table_name, $where, $where1, $limit, $offset, $order, $sort){
		$sql = 'SELECT * FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' \''.$value.'\'';
			}else{
				$sql .= ' AND '.$key.' \''.$value.'\'';
			}
			$i++;
		}
		if(!empty($where1)){
			$sql .= ' AND clarity IN ('.substr($where1, 0, -1).')';
			
		}
		//$sql .= ' AND fcolor_value = \'\'';
		
		$sql .= ' ORDER BY '.$order.' '.$sort.'';
		$sql .= ' LIMIT '.$offset.','.$limit.'';
		$result = $this->db->query($sql);

		return $results = $result->result_array();
	}

	function getdata_any_table_limit_order_where_1($table_name, $where,$wh_likes, $limit, $offset, $order){
		$this->db->select('*');
		$this->db->where($where);  

		$this->db->from($table_name);
		if(!empty($wh_likes)){
			foreach($wh_likes as $wh_like){
				$this->db->like('item_chart',$wh_like,'both');
			}
		}
		$this->db->limit($limit, $offset);
		$this->db->order_by($order, 'ASC');
		$query = $this->db->get();
		
	    if ( $query->num_rows() > 0 ){
	        return $query->result_array();
	    }

	}

	function getdata_any_table_limit_order_where_2($table_name, $where,$wh_likes, $limit, $offset, $order){
		$this->db->select('*');
		$this->db->where($where);
		$this->db->from($table_name);
		if(!empty($wh_likes)){
			foreach($wh_likes as $wh_like){
				$this->db->like('product_name',$wh_like,'both');
			}
		}
		$this->db->limit($limit, $offset);
		$this->db->order_by($order, 'ASC');
		$query = $this->db->get();
	    if ( $query->num_rows() > 0 ){
	        return $query->result_array();
	    }
	}
	
	function getdata_any_table_limit_order_where_22($table_name, $where,$wh_likes, $limit, $offset, $order){
		$this->db->select('*');
		$this->db->where($where);
		$this->db->from($table_name);
		if(!empty($wh_likes)){
		    $i=1;
			foreach($wh_likes as $key=>$wh_like){
			    if($i==1){
			        if($wh_like != 'jesus'){
			           $this->db->where('product_sub_category',$wh_like);
			        }
			    }else{
			        if($wh_like != 'jesus'){
			           $this->db->or_where('product_sub_category',$wh_like);
			        }
			    }
			    
			    if($wh_like == 'jesus'){
			        if(count($wh_likes)==1){
			            $this->db->like('product_name',$wh_like,'both');
			        }else{
			            $this->db->or_like('product_name',$wh_like,'both');
			        }
			    }
			    
			    $i++;
				
			}
		}
		$this->db->limit($limit, $offset);
		$this->db->order_by($order, 'ASC');
		$query = $this->db->get();
	    if ( $query->num_rows() > 0 ){
	        return $query->result_array();
	    }
	}

	function count_men_table($where,$wh_likes, $table_name){
		$this->db->where($where);
		if(!empty($wh_likes)){
			foreach($wh_likes as $wh_like){
				$this->db->like('item_chart',$wh_like,'both');
			}
		}
	    $this->db->from($table_name);

	    return $this->db->count_all_results();
	}

	function getdata_men_table_limit_order_where($table_name, $where,$wh_likes, $limit, $offset, $order){
		$this->db->select('*');
		$this->db->where($where);  
		$this->db->from($table_name);
		if(!empty($wh_likes)){
			foreach($wh_likes as $wh_like){
				$this->db->like('item_chart',$wh_like,'both');
			}
		}
		$this->db->limit($limit, $offset);
		$this->db->order_by($order, 'ASC');
		$query = $this->db->get();
	    if ( $query->num_rows() > 0 ){
	        return $query->result_array();
	    }
	}

	// Data count from any table
	function count_any_table_2($where,$wh_likes, $table_name){
		$this->db->where($where);
		if(!empty($wh_likes)){
			foreach($wh_likes as $wh_like){
				$this->db->or_like('product_name',$wh_like,'both');
			}
		}
	    $this->db->from($table_name);

	    return $this->db->count_all_results();
	}
	
	function count_any_table_22($where,$wh_likes, $table_name){
	    
		$this->db->where($where);
		
		if(!empty($wh_likes)){
			$i=1;
			foreach($wh_likes as $key=>$wh_like){
			    
			    if($i==1){
			        if($wh_like != 'jesus'){
			           $this->db->where('product_sub_category',$wh_like);
			        }
			    }else{
			        if($wh_like != 'jesus'){
			           $this->db->or_where('product_sub_category',$wh_like);
			        }
			    }
			    
			    if($wh_like == 'jesus'){
			        if(count($wh_likes)==1){
			            $this->db->like('product_name',$wh_like,'both');
			        }else{
			            $this->db->or_like('product_name',$wh_like,'both');
			        }
			    }
			    
			    $i++;
				
			}
		}
	    $this->db->from($table_name);

	    return $this->db->count_all_results();
	}

	function count_any_table_3($where,$wh_likes, $table_name){
		$this->db->where($where);
		if(!empty($wh_likes)){
			foreach($wh_likes as $wh_like){
				$this->db->like('item_chart',$wh_like,'both');
			}
		}
	    $this->db->from($table_name);

	    return $this->db->count_all_results();
	}

	function getdata_any_table_limit_order_where_distinct($table_name, $where, $limit, $offset, $order, $field){

		$this->db->select('*');
		$this->db->group_by($field);
		$this->db->where($where);  

		$this->db->from($table_name);
		$this->db->limit($limit, $offset);
		$this->db->order_by($order, 'ASC');
		$query = $this->db->get();
		
	    if ( $query->num_rows() > 0 ){
	        return $query->result_array();
	    }

	}

	// Data get from without where any table
	function getdata_any_table_distinct_order_where($table_name, $where, $field, $order){
		$this->db->select('DISTINCT('.$field.' )');
		$this->db->where($where);  
		$this->db->from($table_name);
		$this->db->order_by($order, 'ASC');
		$query = $this->db->get();

	    if ( $query->num_rows() > 0 ){
	        return $query->result_array();
	    }
	}

	function getdata_cannon_table_distinct_order_where($table_name, $where, $field, $order){
		$this->db->select('DISTINCT('.$field.' )');
		$this->db->where($where);  
		$this->db->from($table_name);
		$this->db->order_by($order, 'ASC');
		$query = $this->db->get();
	    if ( $query->num_rows() > 0 ){
	        return $query->result_array();
	    }
	}

	// Data count from any table
	function count_any_table($where, $table_name){
		$this->db->where($where);
	    $this->db->from($table_name);

	    return $this->db->count_all_results();
	}

	function count_any_table_distinct($where, $table_name, $field){
	    
	    $this->db->select('DISTINCT('.$field.' )');
		$this->db->where($where);
	    $this->db->from($table_name);

	    return $this->db->count_all_results();
	}

	function getdata_any_table_orderby_desc($table_name, $order){
		$this->db->select('*');
		$this->db->from($table_name);
		$this->db->order_by($order, 'DESC');
		$query = $this->db->get();

	    if ( $query->num_rows() > 0 ){
	        return $query->result();
	    }
	}

	// Data get from without where any table
	function getdata_any_table_where_orderby_desc($table_name, $where, $order){
		$this->db->select('*');
		$this->db->where($where);
		$this->db->from($table_name);
		$this->db->order_by($order, 'DESC');
		$query = $this->db->get();

	    if ( $query->num_rows() > 0 ){
	        return $query->result();
	    }
	}

	// Data get from without where any table
	function getdata_any_table_where_orderby_asc($table_name, $where, $order){
		$this->db->select('*');
		$this->db->where($where);
		$this->db->from($table_name);
		$this->db->order_by($order, 'ASC');
		$query = $this->db->get();

	    if ( $query->num_rows() > 0 ){
	        return $query->result();
	    }
	}

	//// save diamond comparison
	function save_diamond_comparison($idlist='') {
		$userID = $this->session->userdata('userid');
		
		if( !empty($userID) && count($idlist) > 0 ) 
		{
			$data = array(
					   'diamond_compare' => json_encode($idlist)
					);
			$this->db->where('id', $userID);
			$this->db->update($this->config->item('table_perfix')."customerinfo", $data);
		}
		
	}

	////// list down the similar diamonds 
	function listPairSimilarDiamonds($lot1, $lot2) {
		$lot1 = urldecode($lot1);
		$lot2 = urldecode($lot2);
		
		$getShapeQuery = $this->session->userdata( 'getShapeQuery' );
		if (!is_string($getShapeQuery) || trim($getShapeQuery) === '') {
			$diamond = $this->getDetailsByLot($lot1);
			if (empty($diamond['shape'])) return array();
			return $this->db->from(config_item('table_perfix').'index')
				->where('shape', $diamond['shape'])->where('price >', 0)
				->where_not_in('lot', array($lot1, $lot2))
				->order_by('price', 'DESC')->limit(10)->get()->result_array();
		}
		$getShapeQuery .= " AND lot NOT IN ('".$lot1."', '".$lot2."')";
		$getShapeQuery .= " ORDER BY price DESC";
		
		$result = $this->db->query($getShapeQuery);
		$results = $result->result_array();	
		return $results;
	}

	function getMinMaxCaratDiamond(){
		$qry = "SELECT min(carat) as min, max(carat) as max FROM ".config_item('table_perfix')."diamondproduct";
		$return = 	$this->db->query($qry);
		$result = $return->result_array();	
		return $result[0];
	}

	function getMinPricePerCaratDiamond(){
			$qry = "SELECT min( pricepercrt ) AS min FROM ".config_item('table_perfix')."diamondproduct";
		$result = 	$this->db->query($qry);
		$price = $result->result_array();	
		return $price[0]['min'];
	}
	
	function getRatio($price) {
		$qry = "SELECT rate FROM ".$this->config->item('table_perfix')."helix_prices WHERE (pricefrom <= ".$price." AND priceto >= ".$price.")";
		$result = 	$this->db->query($qry);
		$return = $result->result_array();	
		return isset($return[0]) ? $return[0]['rate'] : false;
	}

	function getMaxPrice(){
		$qry = "SELECT max( price ) AS max FROM ".config_item('table_perfix')."index";
		$result = 	$this->db->query($qry);
		$price = $result->result_array();	
		return $price[0]['max'];
	}

	function getMinPrice(){
		$qry = "SELECT min( price ) AS min FROM ".config_item('table_perfix')."index";
		$result = 	$this->db->query($qry);
		$price = $result->result_array();	
		return $price[0]['min'];
	}
	
	function getDetailsById($id, $table_name='dev_natural_diamonds'){
		if ($table_name === 'dev_index') {
			return $this->db->where('Stock_n', $id)->limit(1)->get('dev_index')->row_array() ?: false;
		}
		$sql = "SELECT * FROM ". $table_name ." WHERE id LIKE '{$id}' ORDER BY id DESC LIMIT 1";
		$query = $this->db->query($sql);
        $results = $query->result_array();
		return isset($results[0]) ? $results[0] : false;
	}

	function getDetailsByLot($lot, $preferFixed = false, $requiredShape = ''){
		if ($preferFixed) {
			// A builder card's SKU belongs to the fixed feed. Never silently
			// substitute a legacy dev_index row with the same numeric identifier.
			return $this->get_fixed_diamond_details($lot, $requiredShape);
		}

		$this->db->from(config_item('table_perfix').'index');
		$this->db->group_start()->where('lot', $lot)->or_where('Stock_n', $lot)->group_end();
		$legacy = $this->db->order_by('lot', 'DESC')->limit(1)->get()->row_array();
		if ($legacy) return $legacy;

		// The affiliate detail page can be opened directly, without the builder
		// session.  Fall back to the approved fixed inventory by SKU in that case.
		return $this->get_fixed_diamond_details($lot);
	}

	function getBuilderDiamondByLot($lot){
		return $this->db->from(config_item('table_perfix').'index')
			->group_start()->where('lot', $lot)->or_where('Stock_n', $lot)->group_end()
			->limit(1)->get()->row_array() ?: false;
	}
	
	function getDetailsByLot1($lot){
		$sql = "SELECT * FROM ".config_item('table_perfix')."lab_diamonds WHERE 1=1 AND id=".$lot." ORDER BY id DESC LIMIT 1";
		$query = $this->db->query($sql);
        $results = $query->result_array();
		return isset($results[0]) ? $results[0] : false;
	}
	
	function getDetailsByLot2($lot){
		$sql = "SELECT * FROM ".config_item('table_perfix')."natural_diamonds WHERE 1=1 AND id=".$lot." ORDER BY id DESC LIMIT 1";
		$query = $this->db->query($sql);
        $results = $query->result_array();
		return isset($results[0]) ? $results[0] : false;
	}
	
	
	function getDetailsByLot3($lot){
		$sql = "SELECT * FROM ".config_item('table_perfix')."color_natural_diamonds WHERE 1=1 AND stock_id=".$lot." ORDER BY id DESC LIMIT 1";
		$query = $this->db->query($sql);
        $results = $query->result_array();
		return isset($results[0]) ? $results[0] : false;
	}
	
	function getDetailsByLot4($lot){
		$sql = "SELECT * FROM ".config_item('table_perfix')."color_lab_diamonds WHERE 1=1 AND stock_id=".$lot." ORDER BY id DESC LIMIT 1";
		$query = $this->db->query($sql);
        $results = $query->result_array();
		return isset($results[0]) ? $results[0] : false;
	}

	function getGemstoneDetailsByLot($lot){
		$sql = "SELECT * FROM ".config_item('table_perfix')."index_gemstones WHERE 1=1 AND lot LIKE '{$lot}' OR Stock_n LIKE '{$lot}' ORDER BY lot DESC LIMIT 1";
		$query = $this->db->query($sql);
        $results = $query->result_array();
		return isset($results[0]) ? $results[0] : false;
	}

	function getRingDetailsByLot($lot){
		$qry = "SELECT * FROM ".config_item('table_perfix')."engagement_rings WHERE 1=1";
		$qry .= " AND id = '{$lot}' ORDER BY id DESC LIMIT 1";
		$result = 	$this->db->query($qry);
		$return = $result->result();

		return isset($return[0]) ? $return[0] : false;
	}

	function checkRingType($pid) {
		$sql = "SELECT costar_id,overnight_id FROM `dev_engagement_rings` WHERE id = '".$pid."'";        
		$query = $this->db->query($sql);
		$results = $query->row();

		return $results;
	}

	/* Get similar diaonds */
	function getSimilarDiamonds($rowrepnet) {
		$field = explode('x', isset($rowrepnet['Meas'])?$rowrepnet['Meas']:'');
		$width  = (isset($field[0])?$field[0]:0)-(0.10);
		$width1 = (isset($field[0])?$field[0]:0)+(0.10);
		$height  = (isset($field[1])?$field[1]:0)-(0.10);
		$height1 = (isset($field[1])?$field[1]:0)+(0.10);
		$maxcarat = explode('.', $rowrepnet['carat']);
		$maxim_carat = $maxcarat[0].'.99';

		$minmeas = _nf($width,2).' x '._nf($height,2).' x '.isset($field[2])?$field[2]:'';
		$maxmeas = _nf($width1,2).' x '._nf($height1,2).' x '.isset($field[2])?$field[2]:'';
		$dmcolor = colorClarityValues($rowrepnet['color']);
		$dmclarity = colorClarityValues($rowrepnet['clarity'], 'clarity');
        if($rowrepnet['fcolor_value']){
            $qry = "SELECT * FROM ".config_item('table_perfix')."index WHERE lot != '".$rowrepnet['lot']."' AND fcolor_value = '".$rowrepnet['fcolor_value']."' AND shape = '".$rowrepnet['shape']."' AND Cert = '".$rowrepnet['Cert']."' AND carat BETWEEN '".$rowrepnet['carat']."' AND '".$maxim_carat."' AND Meas BETWEEN '".$minmeas."' AND '".$maxmeas."'";
        }else{
            $qry = "SELECT * FROM ".config_item('table_perfix')."index WHERE lot != '".$rowrepnet['lot']."' AND shape = '".$rowrepnet['shape']."' AND Cert = '".$rowrepnet['Cert']."' AND carat BETWEEN '".$rowrepnet['carat']."' AND '".$maxim_carat."' AND Meas BETWEEN '".$minmeas."' AND '".$maxmeas."'";
        }
		$qry .= " ORDER BY lot DESC LIMIT 6";
		//echo $qry;
		$result = 	$this->db->query($qry);
		$return = $result->result_array();	
		return $return;
	}

	function getNewSimilarDiamonds($rowrepnet) {
		$field = explode('x', $rowrepnet['Meas']);
		$width  = $field[0] - 0.10;
		$width1 = $field[0] + 0.10;
		$height  = $field[1] - 0.10;
		$height1 = $field[1] + 0.10;
		$maxcarat = explode('.', $rowrepnet['carat']);
		$maxim_carat = $maxcarat[0].'.99';

		$minmeas = _nf($width,2).' x '._nf($height,2).' x '.$field[2];
		$maxmeas = _nf($width1,2).' x '._nf($height1,2).' x '.$field[2];
		$dmcolor = colorClarityValues($rowrepnet['color']);
		$dmclarity = colorClarityValues($rowrepnet['clarity'], 'clarity');
        if($rowrepnet['fcolor_value']){
            $qry = "SELECT * FROM ".config_item('table_perfix')."index WHERE lot != '".$rowrepnet['lot']."' AND fcolor_value = '".$rowrepnet['fcolor_value']."' AND shape = '".$rowrepnet['shape']."' AND Cert = '".$rowrepnet['Cert']."' AND carat BETWEEN '".$rowrepnet['carat']."' AND '".$maxim_carat."' AND Meas BETWEEN '".$minmeas."' AND '".$maxmeas."'";
        }else{
            $qry = "SELECT * FROM ".config_item('table_perfix')."index WHERE lot != '".$rowrepnet['lot']."' AND shape = '".$rowrepnet['shape']."' AND carat = '".$rowrepnet['carat']."' AND color = '".$rowrepnet['color']."' AND clarity = '".$rowrepnet['clarity']."' AND Cert = '".$rowrepnet['Cert']."'";
        }
		$qry .= " ORDER BY lot DESC LIMIT 6";
		//echo $qry;
		$result = 	$this->db->query($qry);
		$return = $result->result_array();	
		return $return;
	}
	
	function getNewSimilarlabDiamonds($rowrepnet) {
// 		$field = explode('x', $rowrepnet['Meas']);
// 		$width  = $field[0] - 0.10;
// 		$width1 = $field[0] + 0.10;
// 		$height  = $field[1] - 0.10;
// 		$height1 = $field[1] + 0.10;
// 		$maxcarat = explode('.', $rowrepnet['carat']);
// 		$maxim_carat = $maxcarat[0].'.99';

// 		$minmeas = _nf($width,2).' x '._nf($height,2).' x '.$field[2];
// 		$maxmeas = _nf($width1,2).' x '._nf($height1,2).' x '.$field[2];
		$dmcolor = colorClarityValues($rowrepnet['color']);
		$dmclarity = colorClarityValues($rowrepnet['clarity'], 'clarity');
        
        $qry = "SELECT * FROM ".config_item('table_perfix')."lab_diamonds WHERE id != '".$rowrepnet['id']."' AND shape = '".$rowrepnet['shape']."'";
		$qry .= " ORDER BY id ASC LIMIT 6";
		//echo $qry;
		$result = 	$this->db->query($qry);
		$return = $result->result_array();	
		return $return;
	}
	
	function getNewSimilarcolornatDiamonds($rowrepnet) {
// 		$field = explode('x', $rowrepnet['Meas']);
// 		$width  = $field[0] - 0.10;
// 		$width1 = $field[0] + 0.10;
// 		$height  = $field[1] - 0.10;
// 		$height1 = $field[1] + 0.10;
// 		$maxcarat = explode('.', $rowrepnet['carat']);
// 		$maxim_carat = $maxcarat[0].'.99';

// 		$minmeas = _nf($width,2).' x '._nf($height,2).' x '.$field[2];
// 		$maxmeas = _nf($width1,2).' x '._nf($height1,2).' x '.$field[2];
		$dmcolor = colorClarityValues($rowrepnet['color']);
		$dmclarity = colorClarityValues($rowrepnet['clarity'], 'clarity');
        
        $qry = "SELECT * FROM ".config_item('table_perfix')."color_natural_diamonds WHERE id != '".$rowrepnet['id']."' AND shape = '".$rowrepnet['shape']."'";
		$qry .= " ORDER BY id ASC LIMIT 6";
		//echo $qry;
		$result = 	$this->db->query($qry);
		$return = $result->result_array();	
		return $return;
	}
	
	function getNewSimilarcolorlabDiamonds($rowrepnet) {
// 		$field = explode('x', $rowrepnet['Meas']);
// 		$width  = $field[0] - 0.10;
// 		$width1 = $field[0] + 0.10;
// 		$height  = $field[1] - 0.10;
// 		$height1 = $field[1] + 0.10;
// 		$maxcarat = explode('.', $rowrepnet['carat']);
// 		$maxim_carat = $maxcarat[0].'.99';

// 		$minmeas = _nf($width,2).' x '._nf($height,2).' x '.$field[2];
// 		$maxmeas = _nf($width1,2).' x '._nf($height1,2).' x '.$field[2];
		$dmcolor = colorClarityValues($rowrepnet['color']);
		$dmclarity = colorClarityValues($rowrepnet['clarity'], 'clarity');
        
        $qry = "SELECT * FROM ".config_item('table_perfix')."color_lab_diamonds WHERE id != '".$rowrepnet['id']."' AND shape = '".$rowrepnet['shape']."'";
		$qry .= " ORDER BY id ASC LIMIT 6";
		//echo $qry;
		$result = 	$this->db->query($qry);
		$return = $result->result_array();	
		return $return;
	}
	
	
	function getNewSimilarnatDiamonds($rowrepnet) {
// 		$field = explode('x', $rowrepnet['Meas']);
// 		$width  = $field[0] - 0.10;
// 		$width1 = $field[0] + 0.10;
// 		$height  = $field[1] - 0.10;
// 		$height1 = $field[1] + 0.10;
// 		$maxcarat = explode('.', $rowrepnet['carat']);
// 		$maxim_carat = $maxcarat[0].'.99';

// 		$minmeas = _nf($width,2).' x '._nf($height,2).' x '.$field[2];
// 		$maxmeas = _nf($width1,2).' x '._nf($height1,2).' x '.$field[2];
		$dmcolor = colorClarityValues($rowrepnet['color']);
		$dmclarity = colorClarityValues($rowrepnet['clarity'], 'clarity');
        
        $qry = "SELECT * FROM ".config_item('table_perfix')."natural_diamonds WHERE id != '".$rowrepnet['id']."' AND shape = '".$rowrepnet['shape']."'";
		$qry .= " ORDER BY id ASC LIMIT 6";
		//echo $qry;
		$result = 	$this->db->query($qry);
		$return = $result->result_array();	
		return $return;
	}

	function getNewSimilarGemstones($rowrepnet) {
		$field = explode('x', $rowrepnet['Meas']);
		$width  = $field[0] - 0.10;
		$width1 = $field[0] + 0.10;
		$height  = $field[1] - 0.10;
		$height1 = $field[1] + 0.10;
		$maxcarat = explode('.', $rowrepnet['carat']);
		$maxim_carat = $maxcarat[0].'.99';

		$minmeas = _nf($width,2).' x '._nf($height,2).' x '.$field[2];
		$maxmeas = _nf($width1,2).' x '._nf($height1,2).' x '.$field[2];
		$dmcolor = colorClarityValues($rowrepnet['color']);
		$dmclarity = colorClarityValues($rowrepnet['clarity'], 'clarity');
        if($rowrepnet['fcolor_value']){
            $qry = "SELECT * FROM ".config_item('table_perfix')."index_gemstones WHERE lot != '".$rowrepnet['lot']."' AND fcolor_value = '".$rowrepnet['fcolor_value']."' AND shape = '".$rowrepnet['shape']."' AND Cert = '".$rowrepnet['Cert']."' AND carat BETWEEN '".$rowrepnet['carat']."' AND '".$maxim_carat."' AND Meas BETWEEN '".$minmeas."' AND '".$maxmeas."'";
        }else{
            $qry = "SELECT * FROM ".config_item('table_perfix')."index_gemstones WHERE lot != '".$rowrepnet['lot']."' AND shape = '".$rowrepnet['shape']."' AND carat = '".$rowrepnet['carat']."' AND color = '".$rowrepnet['color']."' AND clarity = '".$rowrepnet['clarity']."' AND Cert = '".$rowrepnet['Cert']."'";
        }
		$qry .= " ORDER BY lot DESC LIMIT 6";
		//echo $qry;
		$result = 	$this->db->query($qry);
		$return = $result->result_array();	
		return $return;
	}

	function getDetailsByLotproduct($lot){
		$qry = "SELECT * FROM products WHERE lot = '".$lot."'";
		$result = 	$this->db->query($qry);
		$return = $result->result_array();	
		return isset($return[0]) ? $return[0] : false;
	}
	
	function getMinPricePerCarat(){
		$qry = "SELECT min( pricepercrt ) AS min FROM ".config_item('table_perfix')."index";
		$result = 	$this->db->query($qry);
		$price = $result->result_array();	
		return $price[0]['min'];
	}
	
	function getMaxPricePerCarat(){
		$qry = "SELECT max( pricepercrt ) AS max FROM ".config_item('table_perfix')."index";
		$result = 	$this->db->query($qry);
		$price = $result->result_array();	
		return $price[0]['max'];
	}
	
	function getCountDiamond($minPrice,$maxPrice,$shape=''){
		$qry = "SELECT count(lot) as cnt FROM ".config_item('table_perfix')."index";
		if($minPrice!='' && $maxPrice!=''){
			$qry .= " WHERE price >=".$minPrice." and price <=".$maxPrice;
		}				
		$result = 	$this->db->query($qry);
		$price = $result->result_array();	
		return $price[0]['cnt'];
	}
	
	function getMinMaxCarat(){		
		$qry = "SELECT min(carat) as min, max(carat) as max FROM ".config_item('table_perfix')."index";
		$return = 	$this->db->query($qry);
		$result = $return->result_array();	
		return $result[0];
	}
	
	function sidestonecondition($diamond){
			/*if($diamond['carat'] >= 0.5 && $diamond['carat'] <= 0.69){$carat = 'carat >= 0.25 and carat <= 0.30';}
			elseif ($diamond['carat'] >= 0.70 && $diamond['carat'] <= 0.99){$carat = 'carat >= 0.31 and carat <= 0.40';}
			elseif ($diamond['carat'] >= 1 && $diamond['carat'] <= 1.50){$carat = 'carat >= 0.41 and carat <= 0.55';}
			elseif ($diamond['carat'] >= 1.51 && $diamond['carat'] <= 2){$carat = 'carat >= 0.56 and carat <= 0.75';}
			elseif ($diamond['carat'] >= 2 && $diamond['carat'] <= 3.50){$carat = 'carat >= 0.75 and carat <= 0.90';}			
			else $carat='carat >= 0.50 and carat <= 3.50';*/

			/*if($diamond['carat'] >= 0.50 && $diamond['carat'] <= 0.69 ){$carat = 'carat >= 0.25 and carat <= 0.30';}
			elseif ($diamond['carat'] >= 0.70 && $diamond['carat'] <= 0.99){$carat = 'carat >= 0.30 and carat <= 0.50';}
			elseif ($diamond['carat'] >= 1 && $diamond['carat'] <= 1.50){$carat = 'carat >= 0.45 and carat <= 0.60';}
			elseif ($diamond['carat'] >= 1.51 && $diamond['carat'] <= 2){$carat = 'carat >= 0.60 and carat <= 1';}
			elseif ($diamond['carat'] >= 2 && $diamond['carat'] <= 3.50){$carat = 'carat >= 0.75 and carat <= 1.50';}			
			else $carat='carat >= 0.50 and carat <= 3.50';*/
			//PRINT_R($diamond);
			$colorary = array(
							'D' => "color in ('D','E')",
							'E' => "color in ('D','E','F')",
							'F' => "color in ('E','F','G')",
							'G' => "color in ('F','G','H')",
							'H' => "color in ('G','H','I')",
							'I' => "color in ('H','I','J')",
							'J' => "color in ('I','J')"
						);
			$color = $colorary[$diamond['color']];
						
			$clarityary = array(
								'IF' 	=> "clarity in ('IF','VVS1')",
								'VVS1' 	=> "clarity in ('IF','VVS1','VVS2')",
								'VVS2' 	=> "clarity in ('VVS1','VVS2','VS1')",
								'VS1' 	=> "clarity in ('VVS2','VS1','VS2')",
								'VS2' 	=> "clarity in ('VS1','VS2','SI1')",
								'SI1' 	=> "clarity in ('VS2','SI1','SI2')",
								'SI2' 	=> "clarity in ('SI1','SI2','SI3')",
								'SI3' 	=> "clarity in ('SI2','SI3','I1')",
								'I1' 	=> "clarity in ('SI3','I1','I2')",
								'I2' 	=> "clarity in ('I1','I2','I3')",
								'I3' 	=> "clarity in ('I2','I3')"
							);
			 $clarity = $clarityary[$diamond['clarity']];
			
			if($diamond['Cert'] != '')
			{
			  $certificate = " Cert = '".$diamond['Cert']."' ";
			}
			
			$lower_depth = (((100-3)/100) * $diamond['Depth']);		

			$upper_depth = (((100+3)/100) * $diamond['Depth']);	

			$depth = " Depth >= '".$lower_depth."' and Depth <='".$upper_depth."' ";

			$lower_table = (((100-3)/100) * $diamond['TablePercent']);		

			$upper_table = (((100+3)/100) * $diamond['TablePercent']);	

			$tablePercent =  " TablePercent >= '".$lower_table."' and TablePercent <='".$upper_table."' ";

			$length = $diamond['length'];
			$lower_length = $length - 0.10;	
			$upper_length = $length + 0.10;	
			$length_cond = " length >= '".$lower_length."' and length <='".$upper_length."' ";
			$width = $diamond['width'];
			$lower_width = $width - 0.10;	
			$upper_width = $width + 0.10;
			$width_cond = " width >= '".$lower_width."' and width <='".$upper_width."' ";
			
			$condition='';

			/*if($carat!='' && isset($carat)) 
			{
			  $condition.=  $carat .' and ';
			}*/
			if($color!='')
			{
			  $condition.=$color.' and ';
			}
			if($certificate!='')
			{
			  $condition.=$certificate.' and ';
			}

			if($tablePercent!='')
			{
			  $condition.=$tablePercent.' and ';
			}

			if($depth!='')
			{
				$condition.=$depth.' and ';
			}
			
			//$condition .= '1=1';
			/*
			if($length_cond!='')
			{
			  $condition.=$length_cond.' and ';
			}
			if($width_cond!='')
			{			
				if($clarity!='')
				{
				  $condition.=$width_cond.' and ';
				}
				else
				{
				  $condition.=$width_cond.' ';
				}
			}
			*/
			$condition.=$clarity;

//print_r($diamond);
//echo($condition);
//exit();
			return  $condition;
	}
	
	function getSidestoneByCenterLot($diamond = ''){
		$condition =  $this->sidestonecondition($diamond);		
		$qry = "SELECT * FROM ".config_item('table_perfix')."index WHERE ".$condition;
		//print_r($diamond);
		//die($qry);
		$result = $this->db->query($qry);	
		$return = $result->result_array(); 
		return isset($return) ? $return : false;
	}
	
	function getAllSideStones($diamond = '',$start = 0){
		$results = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
		$condition =  $this->sidestonecondition($diamond);		
		$qry = "SELECT * FROM ".config_item('table_perfix')."index WHERE ".$condition . " limit ".$start." ,10";
		$result = 	$this->db->query($qry);
		$results['result'] = $result->result_array();
		$qry2 = "SELECT * FROM ".config_item('table_perfix')."index WHERE ".$condition;
		$result2 = 	$this->db->query($qry2);
		$results['count'] = $result2->num_rows();
		return $results;		
	}
	
	function get2sidestone($tablemin,$tablemax,$depthmin,$depthmax,$sidelot){
		$diamond = $this->getDetailsByLot($sidelot);				
		//$condition =  $this->sidestonecondition($diamond);
		$qry = "SELECT * FROM ".config_item('table_perfix')."index WHERE carat < ".$diamond['carat']." and TablePercent >=".$tablemin." and TablePercent <=".$tablemax."  and Depth >=".$depthmin." and Depth <=".$depthmax." order by carat DESC";				
		$result = 	$this->db->query($qry);
		$return = $result->result_array();
		return isset($return) ? $return : false;
	}	
	
	function getPairSidestone($carat, $color, $clarity, $tablecondition, $depthcondition){
		$qry = "SELECT * 	FROM ".config_item('table_perfix')."index WHERE carat = ".$carat." and color = '".$color."' and clarity = '".$clarity."' and ".$tablecondition." and ".$depthcondition;		
		$result = 	$this->db->query($qry);
		$return = $result->result_array(); 		
		return isset($return) ? $return : false;
	}

    function getEarRingSideStone($diamond = ''){
		$condition =  $this->Earringsidestonecondition($diamond);
		//$meas = get_earing_measurement( $diamond['Meas'] );
		$meas = explode('x', $diamond['Meas']);
        $min_width = $meas[0] - 0.10;
        $max_width = $meas[0] + 0.10;
        $min_length = $meas[1] - 0.10;
        $max_length = $meas[1] + 0.10;

        $minpricefilter = floatval($this->Commonmodel->db_config('minpricefilter'));
        $qry = "SELECT * FROM ".config_item('table_perfix')."index WHERE ".$condition. " AND Cert IN ('".$diamond['Cert']."') AND (length >= ".$min_width." AND length <= ".$max_width.") AND (width >= ".$min_length." AND width <= ".$max_length.") AND price > $minpricefilter ORDER BY price ASC LIMIT 1";
        $result = $this->db->query($qry);
        return $result->row_array(); 
    }

	function Earringsidestonecondition($diamond){			
		$colorary = array(
			'D' => "color in ('D','E')",
			'E' => "color in ('D','E','F')",
			'F' => "color in ('E','F','G')",
			'G' => "color in ('F','G','H')",
			'H' => "color in ('G','H','I')",
			'I' => "color in ('H','I','J')",
			'J' => "color in ('I','J','K')",
			'K' => "color in ('J','K','L')",
			'L' => "color in ('K','L','M')",
			'M' => "color in ('L','M','N')",
			'N' => "color in ('M','N','O')",
			'O' => "color in ('N','O','P')",
			'P' => "color in ('O','P','Q')",
			'Q' => "color in ('P','Q','R')",
			'R' => "color in ('Q','R','S')",
			'S' => "color in ('R','S','T')",
			'T' => "color in ('S','T','U')",
			'U' => "color in ('T','U','V')",
			'V' => "color in ('U','V','W')",
			'W' => "color in ('V','W','X')",
			'X' => "color in ('W','X','Y')",
			'Y' => "color in ('X','Y','Z')",
			'Z' => "color in ('Y','Z')"
		);
		$color = $colorary[$diamond['color']];
		$clarityary = array(
			'IF' 	=> "clarity in ('IF','VVS1')",
			'VVS1' 	=> "clarity in ('IF','VVS1','VVS2')",
			'VVS2' 	=> "clarity in ('VVS1','VVS2','VS1')",
			'VS1' 	=> "clarity in ('VVS2','VS1','VS2')",
			'VS2' 	=> "clarity in ('VS1','VS2','SI1')",
			'SI1' 	=> "clarity in ('VS2','SI1','SI2')",
			'SI2' 	=> "clarity in ('SI1','SI2','SI3')",
			'SI3' 	=> "clarity in ('SI2','SI3','I1')",
			'I1' 	=> "clarity in ('SI3','I1','I2')",
			'I2' 	=> "clarity in ('I1','I2','I3')",
			'I3' 	=> "clarity in ('I2','I3')"
		);
		if($diamond['clarity']!=""){
			$clarity = $clarityary[$diamond['clarity']];
		}

		$condition='';
		if($color!=''){
			$condition.=$color.' and ';
		}
		if($clarity!=''){
			$condition.=$clarity.' and ';
		}
		if($condition !='') 	$condition .= " shape  = '".$diamond['shape']."'"; 
		else $condition .= " shape  = '".$diamond['shape']."'";

		if($condition !='') 	$condition .= " and lot  != '".$diamond['lot']."'"; 
		else $condition .= " lot  != '".$diamond['lot']."'";

		return  $condition;
	}

	function getStudBySKU($sku = ''){
		$qry = "SELECT * FROM ".config_item('table_perfix')."diamondstudearring WHERE stock_number = '".$sku."'";
		$return = 	$this->db->query($qry);
		$result = $return->result_array();	
		return isset($result[0]) ? $result[0] : false;
	}

	function getRoundStoreCategoryID($carat) {
		if($carat == 0.10) {
			$storeCatID = 621585010;
		} else if($carat == 0.17) {
			$storeCatID = 621586010;
		} else if($carat == 0.25) {
			$storeCatID = 621587010;
		} else if($carat == 0.33) {
			$storeCatID = 621588010;
		} else if($carat == 0.50) {
			$storeCatID = 621589010;

		} else if($carat == 0.67) {
			$storeCatID = 621590010;
		} else if($carat == 0.75) {
			$storeCatID = 621591010;
		} else if($carat == 1.00) {
			$storeCatID = 621592010;
		} else if($carat == 1.25) {
			$storeCatID = 621593010;
		} else if($carat == 1.50) {
			$storeCatID = 621594010;
		} else if($carat == 1.75) {
			$storeCatID = 621595010;
		} else if($carat == 2.00) {
			$storeCatID = 621596010;
		} else if($carat == 3.00) {
			$storeCatID = 621597010;
		} else if($carat == 4.00) {
			$storeCatID = 621598010;
		} else {
			$storeCatID = 621599010;
		}
		return $storeCatID;
	}

	function getPrincessStoreCategoryID($carat) {
		if($carat == 0.10) {
			$storeCatID = 621646010;
		} else if($carat == 0.17) {
			$storeCatID = 621647010;
		} else if($carat == 0.25) {
			$storeCatID = 621648010;
		} else if($carat == 0.33) {
			$storeCatID = 621649010;
		} else if($carat == 0.50) {
			$storeCatID = 621650010;
		} else if($carat == 0.67) {
			$storeCatID = 621651010;
		} else if($carat == 0.75) {
			$storeCatID = 621652010;
		} else if($carat == 1.00) {
			$storeCatID = 621653010;
		} else if($carat == 1.25) {
			$storeCatID = 621654010;
		} else if($carat == 1.50) {
			$storeCatID = 621655010;
		} else if($carat == 1.75) {
			$storeCatID = 621656010;
		} else if($carat == 2.00) {
			$storeCatID = 621657010;
		} else if($carat == 3.00) {
			$storeCatID = 621658010;
		} else if($carat == 4.00) {
			$storeCatID = 621659010;
		} else {
			$storeCatID = 621660010;
		}
		return $storeCatID;
	}
	 
	function addStudtoEbay($detail, $action='Add'){
		$requestArray['listingType'] = 'StoresFixedPrice';
		$requestArray['primaryCategory'] = '164320';
        $requestArray['itemTitle']       = $detail['carat'].' Carat '.str_replace('Four- Prong', '', str_replace('18k','14k', $detail['collection'])).' H-VS2';
		$requestArray['productID']       = $detail['stock_number'];
		$storeImage = config_item('base_url').'images/upperbar02.jpg';
		$colorImage = config_item('base_url').'images/Color_Profile.jpg';

		/*if(file_exists(config_item('base_path').'images/'.$detail['big_image']) && $detail['big_image'] !='' ) {
			$watchImage = config_item('base_url').'images/'.$detail['big_image'];
		}*/

		switch ($detail['shape']){
			case 'B':
				$watchImage = config_item('base_url').'images/Round-stud.jpg';
			break;
			case 'PR':
				$watchImage = config_item('base_url').'images/Princess-stud.jpg';
			break;
			default:
				$watchImage = config_item('base_url').'images/'.$detail['big_image'];
				break;
		 }

	
		switch ($detail['shape']){
			case 'B':
				$shape = 'Round';
				$storeCategoryId = $this->getRoundStoreCategoryID($detail['carat']);
			break;
			case 'PR':
				$shape = 'Princess';
				$storeCategoryId = $this->getPrincessStoreCategoryID($detail['carat']);
			break;
			case 'R':
				$shape = 'Radiant';
				$storeCategoryId = 621481010;
				break;
			case 'E':
				$shape = 'Emerald';
				$storeCategoryId = 621482010;
				break;
			case 'AS':
				$shape = 'Asscher';
				$storeCategoryId = 621480010;
				break;
			case 'O':
				$shape = 'Oval';
				$storeCategoryId = 621485010;
				break;
			case 'P':
				$shape = 'Pear';
				$storeCategoryId = 621484010;
				break;
			case 'H':
				$shape = 'Heart';
				$storeCategoryId = 621483010;
				break;
			default:
				$storeCategoryId = 621483010;
				break;
		 }
		/*if($detail['ebay_cat_id'] != $storeCategoryId) {

		}*/
		$price = round(($detail['price'] + 70.00) * 1.15);
		$retailPrice = round($price * 4.5);
		$studDetail .= '<div><p align="justify">'.$detail['description'].'</p></div>';
		/*$studDetail .= '<div>
			<TABLE width=598 align=center border=0>
			<TBODY>
			<TR>
			<TD align=middle width=626>
			<MARQUEE><FONT face=Verdana size=5><B>WELCOME TO ALAN G, YOUR SOURCE FOR CERTIFIED GIA &amp; EGL DIAMONDS </B></FONT></MARQUEE>
			<P>
			<MARQUEE><FONT face=Verdana size=3><B>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; (877)425-2645 / (213)623-1456</B></FONT></MARQUEE>
			<MARQUEE><A href="mailto:alangjewelers@aol.com?subject=ebay auction">alangjewelers@aol.com</A></MARQUEE><BR></P>&nbsp;</TD></TR>
			<TR>
			<TD align=middle width=626><IMG height=99 src="'.$storeImage.'" width=900 border=0></TD></TR>

			<TR>
			<TD vAlign=top width=626 height=2309>
			<DIV align=center>
			<TABLE height=2479 width="99%" border=0>
			<TBODY>
			<TR>
			<TD vAlign=top align=right width="99%" height=1457>
			<TABLE height=560 width=625 align=center border=0>
			<TBODY>
			<TR vAlign=top align=left>
			<TD width=252 height=853>
			<TABLE height=236 cellSpacing=1 cellPadding=1 width=513 border=0>
			<TBODY>
			<TR>
			<TD align=middle width=509 bgColor=black height=17><B><FONT face="Georgia, Times New Roman, Times, serif" color=#ffffff size=2>Information</FONT></B></TD></TR>
			<TR>
			<TD width=509 height=18>&nbsp;ITEM Name:&nbsp;'.$detail['collection'].'</TD></TR>
			<TR>
			<TD width=509 bgColor=silver height=18>&nbsp;TOTAL WEIGHT:&nbsp;'.$detail['carat'].'</TD></TR>
			<TR>
			<TD width=509 height=22>&nbsp;ITEM DETAIL:&nbsp;'.$detail['description'].'</TD></TR>
			<TR>
			<TD width=509 bgColor=yellow height=18>Our Price:<B> </B><FONT color=#ff0000>$'.$price.'</FONT>&nbsp; &amp;&nbsp; No Reserve <FONT face=Arial size=2><A href="http://members.ebay.com/aboutme/alan-g-jewelers/" target=_blank><IMG height=8 src="http://pics.ebaystatic.com/aw/pics/aboutme-small.gif" width=23 border=0> </A></FONT></TD></TR></TBODY></TABLE>';

			<TD width=365 height=853>
			<TABLE height=670 cellSpacing=1 cellPadding=1 width=389 align=center border=0>
			<TBODY>
			<TR bgColor=#000000>
			<TD width=414 height=212><IMG height=262 src="'.$watchImage.'" width=535 border=0></TD></TR>
			<TR>
			<TD vAlign=center width=348 bgColor=black height=20>
			<P align=center><B><FONT face="Georgia, Times New Roman, Times, serif" color=white size=2>Your Free Gift</FONT></B></P></TD></TR>
			<TR>
			<TD vAlign=top width=348 height=454>
			<UL>

			<LI><FONT face=Verdana size=2>Jewelry Box </FONT></LI>
			<LI><FONT face=Verdana size=2>Guaranteed to be 100% genuine diamond</FONT></LI>
			<LI><FONT face=Verdana size=2>Guaranteed to be 100% genuine 14kt gold</FONT></LI>
			<LI><FONT face=Verdana size=2>Free appraisal for the estimated retail value of the item with every purchase. </FONT></LI>
			<LI><FONT face=Verdana,Arial color=#000000 size=2>Items will be shipped 5-7 days as payment is received.&nbsp; (shipping cut off time is 1:00 PM pacific standard time)</FONT> 
			<P>Alan G. Jewelers has been dedicated to excellent customer satisfaction and lowest prices in the jewelry business for nearly 20 years. We are a direct diamond importer and all of our diamonds and gemstones are guaranteed to appraise for twice the amount of purchase price. Our merchandise is being offered on EBAY in order to provide the same exceptional quality and value to the general public. <FONT color=#ff0000>These diamonds are all guaranteed to be natural, with no enhancements or treatments.</FONT> Our goal is to reach the highest customer satisfaction rate possible. We welcome the opportunity to serve you.<BR></FONT></B></FONT></P>

			<P></P>
			<P><FONT face=Verdana color=#ff0000 size=4>Please review our feedback for your Confidence.&nbsp; Lay away plan is available, please click here for additional information </FONT>&nbsp;<FONT face=Arial size=2><A href="http://members.ebay.com/aboutme/alan-g-jewelers/" target=_blank><IMG height=8 src="http://pics.ebaystatic.com/aw/pics/aboutme-small.gif" width=23 border=0> </A></FONT></P></LI></UL>
			<P>&nbsp;</P></TD></TR>
			<TR>
			<TD width=414 height=124></TD></TR>
			<TR>
			<TD width=414 height=259>
			<P align=center><FONT face="Arial, Helvetica, sans-serif" color=#000033 size=3><BR></FONT><FONT face=Verdana>BID WITH CONFIDENCE!</FONT> </P>

			<P dir=rtl align=center><FONT face=Verdana size=2><FONT color=#800000>Alan G Jewelers Guarantees all our <BR>diamonds to be 100% natural <BR></FONT></P></FONT></TD></TR></TBODY></TABLE></TD>

			<TR vAlign=top align=left>
			<TD width=617 colSpan=2 height=243>

			<P>&nbsp;<U><B><FONT face=Verdana size=3>About us</FONT></B></U> </P>
			<P class=text><FONT face=Verdana size=2>We invite you to read our <A href="http://members.ebay.com/aboutme/alan-g-jewelers/" target=_blank><IMG height=8 src="http://pics.ebaystatic.com/aw/pics/aboutme-small.gif" width=23 border=0> </A></FONT>page to obtain information on: 
			<UL type=circle>
			<LI>
			<P class=text>Alan G Jewelers</P></LI>
			<LI>
			<P class=text>Store Policy</P></LI>

			<LI>
			<P class=text>Shipping </P></LI>
			<LI>
			<P class=text>Return Policy</P></LI></UL>
			<P class=fontblack><U><B><FONT face=Verdana size=3>Payment Information </FONT></B></U></P>
			<P align=justify><FONT face=Verdana size=2>We accept ELECTRONIC BANK <FONT color=red>Wire Transfer</FONT> and <FONT color=red>PAYPAL.</FONT></FONT></P>
			<P align=justify><FONT face=Verdana size=2><IMG height=34 src="http://images.andale.com/f2/103/108/10035456/1054817181174_creditcard.jpg" width=379 border=0></FONT> <IMG height=24 src="http://pics.ebaystatic.com/aw/pics/paypal/iconEcheck.gif" width=50 border=0></P>
			<P align=justify></P>

			<P></P></TD>
			<TR vAlign=top align=left>
			<TD width=617 colSpan=2 height=369>&nbsp;<U><B><FONT face=Verdana size=3>Helpful Information </FONT></B></U>
			<P class=text><FONT face=Verdana size=2>GIA stands for Gemological Institute of America and EGL stands for European Gemological Laboratory. GIA and EGL certification are prepared by a third independent party not affiliated to Alan G Jewelers for your protection. The certifications state the color and clarity of diamonds greater than .50cts. They are both well respected in the jewelry industry. If you need any more information regarding these laboratories, you may visit EGL at <A href="http://www.eglusa.com/customerlogin.html">www.eglusa.com</A> </FONT>
			<P class=text><U><B><FONT face=Verdana>Satisfied Client</FONT><FONT face=Verdana size=3>\'s Letter </FONT></B></U>
			<P class=text> 
			<DIV>dated July 13, 2004: 
			<P>"Alan,</P></DIV>
			<DIV>&nbsp;</DIV>
			<DIV>I received your diamond and its a beauty.&nbsp; Thank you so much for your patience and help, you were a dream come true and I know my future wife will appreciate the care you took.</DIV>

			<DIV><BR>&nbsp;<BR>Jeffery Ned"</DIV><FONT face=Verdana size=2>
			<P class=fontblack><U><B><FONT face=Verdana size=3>Clarity </FONT></B></U></P>
			<P align=justify><FONT face=Verdana size=2>The following table explains the diamond clarity (inside the diamond):<BR>
			<P>
			<TABLE width="80%" border=1>
			<TBODY>
			<TR>
			<TD align=middle><FONT face=Arial color=#586479 size=1>IF</FONT> </TD>
			<TD align=middle><FONT face=Arial color=#586479 size=1>VVS1</FONT> </TD>
			<TD align=middle><FONT face=Arial color=#586479 size=1>VVS2</FONT> </TD>

			<TD align=middle><FONT face=Arial color=#586479 size=1>VS1</FONT> </TD>
			<TD align=middle><FONT face=Arial color=#586479 size=1>VS2</FONT> </TD>
			<TD align=middle><FONT face=Arial color=#586479 size=1>SI1</FONT> </TD>
			<TD align=middle><FONT face=Arial color=#586479 size=1>SI2</FONT> </TD>
			<TD align=middle><FONT face=Arial color=#586479 size=1>SI3</FONT> </TD>
			<TD align=middle><FONT face=Arial color=#586479 size=1>I1</FONT> </TD>

			<TD align=middle><FONT face=Arial color=#586479 size=1>I2</FONT> </TD>
			<TD align=middle><FONT face=Arial color=#586479 size=1>I3</FONT> </TD></TR>
			<TR>
			<TD align=middle><FONT face=Arial color=#586479 size=1>FLAWLESS</FONT> </TD>
			<TD align=middle colSpan=2><FONT face=Arial color=#586479 size=1>EXTREMELY DIFFICULT TO SEE INCLUSIONS UNDER 10x MAGNIFICATION</FONT> </TD>
			<TD align=middle colSpan=2><FONT face=Arial color=#586479 size=1>DIFFICULT TO SEE INCLUSIONS UNDER 10x MAGNIFICATION</FONT> </TD>
			<TD align=middle colSpan=3><FONT face=Arial color=#586479 size=1>INCLUSIONS VISIBLE UNDER 10X MAGNIFICATION </FONT></TD>

			<TD align=middle colSpan=3><FONT face=Arial color=#586479 size=1>INCLUSIONS VISIBLE TO NAKED EYE</FONT> </TD></TR></TBODY></TABLE>
			<P>
			<P class=fontblack><U><B><FONT face=Verdana size=3>Color </FONT></B></U></P>
			<P align=justify><FONT face=Verdana size=2></FONT></P></FONT></FONT>
			<TR>
			<TD class=basic10 colSpan=2 height=394>While many diamonds appear colorless, or white, they may actually have subtle yellow or brown tones that can be detected when comparing diamonds side by side. Diamonds were formed under intense heat and pressure, and traces of other elements may have been incorporated into their atomic structure accounting for the variances in color. <BR><BR>Diamond color grades start at D and continue down through the alphabet. Colorless diamonds, graded D, are extremely rare and very valuable. The closer a diamond is to being colorless, the more valuable and rare it is. <BR><BR>The color of a diamond is graded with the diamond upside down before it is set in a mounting. The first three colors D, E, F are often called collection color. The subtle changes in collection color are so minute that it is difficult to identify them in the smaller sizes. Although the presence of color makes a diamond less rare and valuable, some diamonds come out of the ground in vivid "fancy" colors - well defined reds, blues, pinks, greens, and bright yellows. These are highly priced and extremely rare.<BR><BR>
			<DIV align=center><IMG height=200 src="'.$colorImage.'" width=600> </DIV></TD></TR></TBODY></TABLE>
			<DIV></DIV></TD></TR></TBODY></TABLE></DIV>
	</div>';*/

/*	$studDetail = '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<META content="Microsoft FrontPage 4.0" name=GENERATOR>
<META content=FrontPage.Editor.Document name=ProgId> </head>

<TABLE CELLSPACING="28" CELLPADDING="0" WIDTH="100%">
<TR>
<TD VALIGN="top">

<!-- Begin Description -->
<TABLE width=598 align=center border=0>
<TBODY>
<TR>
<TD align=middle width=626>
<MARQUEE><FONT face=Verdana size=5><B>WELCOME TO ALAN G, YOUR SOURCE FOR 
CERTIFIED GIA & EGL DIAMONDS </B></FONT></MARQUEE>
<P>
<MARQUEE><FONT face=Verdana 
size=3><B>           
                   (877)425-2645 / 
(213)623-1456</B></FONT></MARQUEE>
<MARQUEE><A href="_mailto:alangjewelers@aol.com?subject=ebay_ 
(mailto:alangjewelers@aol.com?subject=ebay) 
auction">alangjewelers@aol.com</A></MARQUEE><BR></P> </TD></TR>
<TR>
<TD align=middle width=626><IMG height=99 
src="'.$storeImage.'" width=900 border=0></TD></TR>
<TR>
<TD vAlign=top width=626 height=2309>
<DIV align=center>
<TABLE height=2479 width="99%" border=0>
<TBODY>
<TR>
<TD vAlign=top align=right width="99%" height=1457>
<TABLE height=1 width=625 align=center border=0>
<TBODY>
<TR vAlign=top align=left>
<TD width=252 height=1>
<TABLE height=220 cellSpacing=1 cellPadding=1 width=364 border=0>
<TBODY>
<TR>
<TD align=middle width=360 bgColor=black height=17><B><FONT face="Georgia, 
Times New Roman, Times, serif" color=#ffffff 
size=2>Information</FONT></B></TD></TR>
<TR>
<TD width=360 height=18> ITEM NUMBER: '.$detail['stock_number'].' </TD></TR>
<TR>
<TD width=360 bgColor=silver height=1> METAL:   14KT WHITE 
GOLD</TD></TR>
<TR>
<TD width=360 bgColor=aqua height=15> ITEM INFO:   
CERTIFICATE 
APPRAISAL               </TD></TR>

<TR>
<TD width=360 height=18> WEIGHT OF DIAMOND:  '.$detail['carat'].' Carats</TD></TR>
<TR>
<TD width=360 bgColor=silver height=18> CLARITY:   
(NATURAL CLARITY)</TD></TR>
<TR>
<TD width=360 height=21> COLOR:    (NATURAL 
COLOR)</TD></TR>
<TR>
<TD width=360 bgColor=silver height=18> POLISH: EXCELLENT TO VERY 
GOOD</TD></TR>
<TR>
<TD width=360 height=21> SYMMETRY: EXCELLENT TO VERY GOOD</TD></TR>

<TR>
<TD width=360 bgColor=silver height=18> CUT:  EXCELLENT TO VERY 
GOOD</TD></TR>
<TR>
<TD width=360 height=19> NUMBER OF DIAMONDS:  2  
INDIVIDUAL</TD></TR>
<TR>
<TD width=360 bgColor=silver height=18> DIAMOND SETTING:   
4 PRONG</TD></TR>
<TR>
<TD width=360 bgColor=#ffffff height=18> CONDITION:  100% BRAND 
NEW</TD></TR>
<TR>
<TD width=360 bgColor=silver height=18> ESTIMATED RETAIL VALUE : 
$'.$retailPrice.'</TD></TR>
<TR>
<TD width=360 bgColor=yellow height=18> OUR PRICE: <FONT 
color=#ff0000>$'.$price.'</FONT>  &  
NO RESERVE <FONT face=Arial size=2><A 
href="_http://members.ebay.com/aboutme/alan-g-jewelers/_ (http://members.ebay.com/aboutme/alan-g-jewelers/) " 
target=_blank><IMG height=8 
src="_http://pics.ebaystatic.com/aw/pics/aboutme-small.gif_ (http://pics.ebaystatic.com/aw/pics/aboutme-small.gif) " 
width=23 border=0> </A></FONT></TD></TR></TBODY></TABLE>
<DIV style="WIDTH: 338px; HEIGHT: 521px" align=center>
<TABLE height=1 width=365 border=0>
<TBODY>
<TR>
<TD style="FONT-SIZE: 11px; FONT-FAMILY: Verdana, Arial, Helvetica, 
sans-serif" vAlign=top width=359 height=18><FONT 
color=black> *************************************************</FONT><FONT face=Verdana 
size=2> </FONT></TD></TR>
<TR>
<TD vAlign=top width=359 height=778><FONT 
color=#0000ff> </FONT>*<FONT color=#0000ff>*Diamond Stud Earring**  </FONT>
<p><FONT face=Verdana size=2>This auction is for a <FONT 
color=#008080><B><I>BRAND NEW
</I></B></FONT>DIAMOND 
STUD EARRING.  </FONT></p>
<P align=justify><FONT face=Verdana size=2>We use <B><U><FONT 
color=#008080>14kt white gold</FONT></U></B>
for all our diamond studs.  Diamond Studs are also available in 
yellow gold at no additional charge.  </FONT></P>
<P align=justify><FONT face=Verdana size=2>The diamond has an excellent 
polish 
and symmetry and is simply incredible.  It is clear and bright with 
exceptional brilliance and fire.  The clarity is truly amazing, and 
this 
diamond sparkles immensely, the shape and cut are perfect.  The 
diamond is 
gauged and measured for the best fit in this solitaire pendant.</FONT></P>
<P align=justify><FONT face=Verdana size=2>Please email us with your 
questions or
comments before you bid on an item.  The highest bidder will win this 
beauty.  Bid with full confidence. </FONT></P>
<P><FONT color=#ff0000>These diamonds are all guaranteed to be 100% 
natural, with no enhancements or treatments.  The gemstones are  
guaranteed to be 100% natural, with no enhancements or treatments.  All 
items have been examined by a GIA gemologist.</FONT></P>
<P><font face="Arial" size="3"><FONT color=black>Descriptions of quality 
are inherently subjective. The quality descriptions we provide, are to the 
best of our certified gemologists ability, and are her 
honest opinion. Disagreements with quality descriptions may occur.  
 </FONT>Appraisal value is given at high retail value for insurance purposes 
only.  Appraisal value is subjective and may vary from one gemologist 
to another. 
<FONT color=black>Diamond grading is subjective and may vary greatly. If 
the lowest color or clarity grades we specify are determined to be more than 
one grade lower than indicated. you may return the item for a full refund 
less shipping and insurance. 
All diamonds are set perfectly, buyer is responsible for lost diamonds or 
gems.</FONT></font></P></TD></TR>
<TR>
<TD vAlign=top width=359 height=33><center>
<p>
 </p>
</center> </TD></TR></TBODY></TABLE></DIV></TD>
<TD width=365 height=1>
<TABLE height=587 cellSpacing=1 cellPadding=1 width=389 align=center 
border=0>
<TBODY>
<TR>
<TD width=414 height=212><IMG height=325 src="'.$watchImage.'" width=400></TD></TR>
<TR>
<TD width=414 height=259>
<FONT face=Verdana size=2>
<TABLE cellSpacing=0 cellPadding=0 width="100%" border=0>
<FORM name=orderform 
action=http://www.ewebcart.com/cgi-bin/cart.pl?add_items=1 method=post>
<TBODY>
<TR>
<TD style="FONT-SIZE: 11px; FONT-FAMILY: Verdana, Arial, Helvetica, 
sans-serif" vAlign=top width="100%"><FONT 
color=#0000ff>**************************************************</FONT><FONT face=Verdana 
size=2> </FONT></TD></TR></FORM></TBODY></TABLE></FONT>
<TABLE height=482 width=354 align=center border=0>
<TBODY>
<TR>
<TD vAlign=center width=348 background=topbk.jpg bgColor=black height=20>
<P align=center><B><FONT face="Georgia, Times New Roman, Times, serif" 
color=white size=2>Your Free Gift</FONT></B></P></TD></TR>
<TR>
<TD vAlign=top width=348 height=454>
<UL>
<LI><FONT face=Verdana size=2>Jewelry Box </FONT></LI>
<LI><FONT face=Verdana size=2>guaranteed to be 100% genuine 
diamond</FONT></LI>
<LI><FONT face=Verdana size=2>guaranteed to be 100% genuine 14kt 
GOLD</FONT></LI>
<LI><FONT face=Verdana size=2>Free appraisal for the estimated retail 
value of the item with every purchase. </FONT></LI>
<LI><FONT face=Verdana,Arial color=#000000 size=2>Items will be shipped 
the same day as payment received.  (shipping cut off time is 12:00 PM 
pacific standard time)</FONT> 
<P>Alan G. Jewelers has been dedicated to excellent customer satisfaction 
and lowest prices in the jewelry business for nearly 20 years. We are a 
direct diamond importer and all of our diamonds and gemstones are guaranteed 
to appraise for twice the amount of purchase price. Our merchandise is being 
offered on EBAY in order to provide the same exceptional quality and value 
to the general public. <FONT color=#ff0000>These diamonds are all 
guaranteed to be natural, with no enhancements or treatments.</FONT> Our goal is to 
reach the highest customer satisfaction rate possible. We welcome the 
opportunity to serve you.<BR></FONT></B></FONT></P>
<P></P>
<P><FONT face=Verdana color=#ff0000 size=4>Please review our feedback for 
your Confidence.  </FONT></P><P><font face="Verdana" 
color="#ff0000" size="4">We
guarantee all our items to appraise higher than your purchase price. 
</font> <FONT face=Arial size=2><A 
href="_http://members.ebay.com/aboutme/alan-g-jewelers/_ (http://members.ebay.com/aboutme/alan-g-jewelers/) " 
target=_blank><IMG height=8 
src="_http://pics.ebaystatic.com/aw/pics/aboutme-small.gif_ (http://pics.ebaystatic.com/aw/pics/aboutme-small.gif) " width=23 
border=0> </A></FONT></P></LI></UL>
<P> </P></TD></TR></TBODY></TABLE></TD></TR>
<TR>
<TD width=414 height=259>
<P align=center><FONT face="Arial, Helvetica, sans-serif" color=#000033 
size=3><BR></FONT><FONT face=Verdana>BID WITH CONFIDENCE!</FONT> </P>
<P dir=rtl align=center><font color="#800000" face="Verdana" size="4">Alan 
G Jewelers Guarantees all our <BR>diamonds to be 100% natural</font><FONT 
face=Verdana size=2><FONT color=#800000> <BR></FONT></P></FONT>
<p> </TD></TR>
<TR>
<TD width=414 height=88>
<center>
<p>
 </p>
</center>
<p> </TD></TR></TBODY></TABLE></TD>


<TR vAlign=top align=left>
<TD width=617 colSpan=2 height=369> 

<P> <U><B><FONT face=Verdana size=3>About us</FONT></B></U> </P>
<P class=text><FONT face=Verdana size=2>We invite you to read our <A 
href="_http://members.ebay.com/aboutme/alan-g-jewelers/_ 
(http://members.ebay.com/aboutme/alan-g-jewelers/) " target=_blank><IMG height=8 
src="_http://pics.ebaystatic.com/aw/pics/aboutme-small.gif_ 
(http://pics.ebaystatic.com/aw/pics/aboutme-small.gif) " width=23 border=0> </A></FONT>page to obtain 
information on: 
<UL type=circle>
<LI>
<P class=text>Alan G Jewelers</P></LI>
<LI>
<P class=text>Store Policy</P></LI>
<LI>
<P class=text>Shipping </P></LI>
<LI>
<P class=text>Return Policy</P></LI></UL>
<P class=fontblack><U><B><FONT face=Verdana size=3>Payment Information 
</FONT></B></U></P>
<P align=justify><FONT face=Verdana size=2>We accept <FONT 
color=red>ELECTRONIC 
BANK Wire Transfer,</FONT> and <FONT color=red>PAYPAL.</FONT></FONT></P>
<P align=justify><FONT face=Verdana size=2><IMG height=34 
src="_http://images.andale.com/f2/103/108/10035456/1054817181174_creditcard.jpg_ 
(http://images.andale.com/f2/103/108/10035456/1054817181174_creditcard.jpg) " 
width=379 border=0></FONT> <IMG height=24 
src="_http://pics.ebaystatic.com/aw/pics/paypal/iconEcheck.gif_ 
(http://pics.ebaystatic.com/aw/pics/paypal/iconEcheck.gif) " width=50 border=0></P>

<p> <U><B><FONT face=Verdana size=3>Helpful Information 
</FONT></B></U>
</p>
<P class=text><FONT face=Verdana size=2>GIA stands for Gemological 
Institute of America and EGL stands for European Gemological Laboratory. GIA and 
EGL certification are prepared by a third independent party not affiliated 
to Alan G Jewelers for your protection. The certifications state the color 
and clarity of diamonds greater than .50cts. They are both well respected in 
the jewelry industry. If you need any more information regarding these 
laboratories, you may visit EGL at <A 
href="_http://www.eglusa.com/customerlogin.html">www.eglusa.com</a> </FONT>
<P class=text><U><B><FONT face=Verdana>Satisfied Client</FONT></B></U><P 
class=text>We
strive for the highest customer satisfaction in our industry.  Our
feedback proves that to you.  If you have any questions, please ask
before you bid.<FONT face=Verdana size=2>
<P class=fontblack><U><B><FONT face=Verdana size=3>Clarity 
</FONT></B></U></P>
<P align=justify><FONT face=Verdana size=2>The following table explains 
the diamond clarity (inside the diamond):<BR>
<P>
<TABLE width="80%" border=1>
<TBODY>
<TR>
<TD align=middle><FONT face=Arial color=#586479 size=1>IF</FONT> </TD>
<TD align=middle><FONT face=Arial color=#586479 size=1>VVS1</FONT> </TD>
<TD align=middle><FONT face=Arial color=#586479 size=1>VVS2</FONT> </TD>
<TD align=middle><FONT face=Arial color=#586479 size=1>VS1</FONT> </TD>
<TD align=middle><FONT face=Arial color=#586479 size=1>VS2</FONT> </TD>
<TD align=middle><FONT face=Arial color=#586479 size=1>SI1</FONT> </TD>
<TD align=middle><FONT face=Arial color=#586479 size=1>SI2</FONT> </TD>
<TD align=middle><FONT face=Arial color=#586479 size=1>SI3</FONT> </TD>
<TD align=middle><FONT face=Arial color=#586479 size=1>I1</FONT> </TD>
<TD align=middle><FONT face=Arial color=#586479 size=1>I2</FONT> </TD>
<TD align=middle><FONT face=Arial color=#586479 size=1>I3</FONT> </TD></TR>
<TR>
<TD align=middle><FONT face=Arial color=#586479 size=1>FLAWLESS</FONT> 
</TD>
<TD align=middle colSpan=2><FONT face=Arial color=#586479 size=1>EXTREMELY 
DIFFICULT TO SEE INCLUSIONS UNDER 10x MAGNIFICATION</FONT> </TD>
<TD align=middle colSpan=2><FONT face=Arial color=#586479 size=1>DIFFICULT 
TO SEE INCLUSIONS UNDER 10x MAGNIFICATION</FONT> </TD>
<TD align=middle colSpan=3><FONT face=Arial color=#586479 
size=1>INCLUSIONS VISIBLE UNDER 10X MAGNIFICATION </FONT></TD>
<TD align=middle colSpan=3><FONT face=Arial color=#586479 
size=1>INCLUSIONS VISIBLE TO NAKED EYE</FONT> </TD></TR></TBODY></TABLE>
<P>
<P class=fontblack><U><B><FONT face=Verdana size=3>Color 
</FONT></B></U></P>
<P align=justify><FONT face=Verdana size=2></FONT></P></FONT></FONT>
<TR>
<TD class=basic10 colSpan=2 height=394>While many diamonds appear 
colorless, or white, they may actually have subtle yellow or brown tones that can 
be detected when comparing diamonds side by side. Diamonds were formed under 
intense heat and pressure, and traces of other elements may have been 
incorporated into their atomic structure accounting for the variances in color. 
<BR><BR>Diamond color grades start at D and continue down through the 
alphabet. Colorless diamonds, graded D, are extremely rare and very valuable. 
The closer a diamond is to being colorless, the more valuable and rare it 
is. <BR><BR>The color of a diamond is graded with the diamond upside down 
before it is set in a mounting. The first three colors D, E, F are often 
called collection color. The subtle changes in collection color are so minute 
that it is difficult to identify them in the smaller sizes. Although the 
presence of color makes a diamond less rare and valuable, some diamonds come 
out of the ground in vivid "fancy" colors - well defined reds, blues, pinks, 
greens, and bright yellows. These are highly priced and extremely 
rare.<BR><BR>
<DIV align=center><IMG height=200 
src="'.$colorImage.'" width=600> </DIV></TD></TR></TBODY></TABLE>
<DIV></DIV></TD></TR></TBODY></TABLE><!-- End Description 
--></DIV></TD></TR></TBODY></TABLE></TD></TR></TABLE>
<CENTER>
 </CENTER>
</DIV>
<DIV> </DIV>
<DIV> </DIV></FONT></BODY></HTML>';*/

$studDetail = '<!-- Begin Description -->
<table cellpadding="0" cellspacing="28" width="100%">
<tbody>
<tr>
<td valign="top"><!-- Begin Description -->
<table align="center" border="0" width="598"> <tbody>
<tr> <td align="middle" width="626">
<marquee><font face="Verdana" size="5"><b>WELCOME TO
ALAN G, YOUR SOURCE FOR CERTIFIED GIA & EGL
DIAMONDS</b></font></marquee>
<p>
<marquee><font face="Verdana" size="3"><b>
/ (213)623-1456</b></font></marquee>
<marquee><a href="http://vi.ebaydesc.com/ws/_mailto:alangjewelers@aol.com?subject=ebay_%20%28mailto:alangjewelers@aol.com?subject=ebay%29%20auction"&gt;alangjewelers@aol.com&lt;/a&gt;&lt;/marquee&gt;
<br>
</p>
</td>
</tr>
<tr>
<td align="middle" width="626"><img src="http://www.directloosediamonds.com/images/upperbar02.jpg" border="0" width="900" height="99"></td>
</tr>
<tr>
<td valign="top" width="626" height="2309">
<div align="center">
<table border="0" width="99%" height="2479">
<tbody>
<tr>
<td align="right" valign="top" width="99%" height="1457">
<table align="center" border="0" width="625" height="1">
<tbody>
<tr align="left" valign="top">
<td width="252" height="1">
<table border="0" cellpadding="1" cellspacing="1" width="364" height="220">
<tbody>
<tr>
<td align="middle" bgcolor="black" width="360" height="17"><b><font color="#ffffff" face="Georgia,
Times New Roman, Times, serif" size="2">Information</font></b></td>
</tr>
<tr>
<td width="360" height="18">ITEM
NUMBER: '.$detail['stock_number'].'</td>
</tr>
<tr>
<td bgcolor="silver" width="360" height="1">METAL:
14KT WHITE GOLD</td>
</tr>
<tr>
<td bgcolor="aqua" width="360" height="15">ITEM
INFO: CERTIFICATE APPRAISAL</td>
</tr>
<tr>
<td width="360" height="18">WEIGHT
OF DIAMOND: '.$detail['carat'].' CARATS</td>
</tr>
<tr>
<td bgcolor="silver" width="360" height="18">CLARITY:
VS2-SI1 (NATURAL CLARITY)</td>
</tr>
<tr>
<td width="360" height="21">COLOR:
H-I (NATURAL COLOR)</td>
</tr>
<tr>
<td bgcolor="silver" width="360" height="18">POLISH:
EXCELLENT TO GOOD</td>
</tr>
<tr>
<td width="360" height="21">SYMMETRY:
EXCELLENT TO GOOD</td>
</tr>
<tr>
<td bgcolor="silver" width="360" height="18">CUT:
EXCELLENT TO GOOD</td>
</tr>
<tr>
<td width="360" height="19">NUMBER
OF DIAMONDS: 2 INDIVIDUAL</td>
</tr>
<tr>
<td bgcolor="silver" width="360" height="18">DIAMOND
SETTING: 4 PRONG</td>
</tr>
<tr>
<td bgcolor="#ffffff" width="360" height="18">CONDITION:
100% BRAND NEW</td>
</tr>
<tr>
<td bgcolor="silver" width="360" height="18">ESTIMATED
RETAIL VALUE : $'.$retailPrice.'</td>
</tr>
<tr>
<td bgcolor="yellow" width="360" height="18">OUR
PRICE: <font color="#ff0000">$'.$price.'</font>
& NO RESERVE <font face="Arial" size="2"><a href="http://vi.ebaydesc.com/ws/_http://members.ebay.com/aboutme/alan-g-jewelers/_%20(http://members.ebay.com/aboutme/alan-g-jewelers/)" target="_blank"><img src="http://vi.ebaydesc.com/ws/_http://pics.ebaystatic.com/aw/pics/aboutme-small.gif_%20(http://pics.ebaystatic.com/aw/pics/aboutme-small.gif)" border="0" width="23" height="8"></a></font></td>
</tr>
</tbody>
</table>
<div style="width: 365; height: 945" align="center">
<table border="0" width="365" height="1">
<tbody>
<tr>
<td style="font-size: 11px; font-family:
Verdana,Arial,Helvetica,sans-serif;" valign="top" width="359" height="18"><font color="black">*************************************************</font></td>
</tr>
<tr>
<td valign="top" width="359" height="778">*<font color="#000000">*Diamond
Stud Earring**</font>
<p><font face="Verdana" size="2">This
auction is for a <font color="#008080"><b><i>BRAND
NEW </i></b></font>DIAMOND
STUD EARRING.</font></p>
<p align="justify"><font face="Verdana" size="2">We
use <b><u><font color="#008080">14kt
white gold</font></u></b>
for all our diamond studs.
Diamond Studs are also
available in yellow gold
at no additional charge.</font></p>
<p align="justify"><font face="Verdana" size="2">Our
diamonds have an excellent
polish and symmetry and are
simply incredible. They are
clear and bright with
exceptional brilliance and
fire. The clarity is truly
amazing, and this diamond
sparkles immensely, the
shape and cut are perfect.
They are gauged and

measured for the best fit.</font></p>
<p align="justify"><font face="Verdana" size="2">Please
email us with your
questions or comments
before you bid on an item.
The highest bidder will
win this beauty. Bid with
full confidence.</font></p>
<p><font color="#ff0000">These
diamonds are all
guaranteed to be 100%
natural, with no
enhancements or
treatments. The gemstones
are guaranteed to be 100%
natural, with no
enhancements or
treatments. All items have
been examined by a GIA
gemologist.</font></p>
<p><font face="Arial" size="3"><font color="black">Descriptions
of quality are inherently
subjective. The quality
descriptions we provide,
are to the best of our
certified gemologists
ability, and are her
honest opinion.
Disagreements with quality
descriptions may occur. </font>Appraisal
value is given at high
retail value for insurance
purposes only. Appraisal
value is subjective and
may vary from one
gemologist to another. <font color="black">Diamond
grading is subjective and
may vary greatly. If the
lowest color or clarity
grades we specify are
determined to be more than
one grade lower than
indicated. you may return
the item for a full refund
less shipping and
insurance. All diamonds
are set perfectly, buyer
is responsible for lost
diamonds or gems.</font></font></p>
</td>
</tr>
<tr>
<td valign="top" width="359" height="33"><center>
<p> </p>
<p> </p>
<p> </p>
<p> </p>
</center></td>
</tr>
</tbody>
</table>
</div>
</td>
<td width="365" height="1">
<table align="center" border="0" cellpadding="1" cellspacing="1" width="389" height="538">
<tbody>
<tr>
<td width="414" height="212"><img src="'.$watchImage.'" width="400" height="325"></td>
</tr>
<tr>
<td width="414" height="259"><font face="Verdana" size="2">
<table border="0" cellpadding="0" cellspacing="0" width="100%">
<form target="_blank" name="orderform" action="http://www.ewebcart.com/cgi-bin/cart.pl?add_items=1" method="post">
</form>
<tbody>
<tr>
<td style="font-size: 11px; font-family:
Verdana,Arial,Helvetica,sans-serif;" valign="top" width="100%"><font color="#0000ff">**************************************************</font></td>
</tr>
</tbody>
</table>
</font>
<table align="center" border="0" width="354" height="482">
<tbody>
<tr>
<td background="http://vi.ebaydesc.com/ws/topbk.jpg" bgcolor="black" valign="center" width="348" height="20">
<p align="center"><b><font color="white" face="Georgia, Times New Roman,
Times, serif" size="2">Your Free Gift</font></b></p>
</td>
</tr>
<tr>
<td valign="top" width="348" height="454">
<ul>
<li><font face="Verdana" size="2">Jewelry
Box</font></li>
<li><font face="Verdana" size="2">guaranteed
to be 100%
genuine diamond</font></li>
<li><font face="Verdana" size="2">guaranteed
to be 100%
genuine 14kt
GOLD</font></li>
<li><font face="Verdana" size="2">Free
appraisal for
the estimated
retail value of
the item with
every purchase.</font></li>
<li><font color="#000000" face="Verdana,Arial" size="2">Items
will be shipped
the same day as
payment
received.
(shipping cut
off time is
12:00 PM pacific
standard time)</font>
<p>Alan G.
Jewelers has
been dedicated
to excellent
customer
satisfaction and
lowest prices in
the jewelry
business for
nearly 20 years.
We are a direct
diamond importer
and all of our
diamonds and
gemstones are
guaranteed to
appraise for
twice the amount
of purchase
price. Our
merchandise is
being offered on
EBAY in order to
provide the same
exceptional
quality and
value to the

general public. <font color="#ff0000">These
diamonds are all
guaranteed to be
natural, with no
enhancements or
treatments.</font>
Our goal is to
reach the
highest customer
satisfaction
rate possible.
We welcome the
opportunity to
serve you.<br>
</p>
<p> </p>
<p><font color="#ff0000" face="Verdana" size="4">Please
review our
feedback for
your Confidence.</font></p>
<p><font color="#ff0000" face="Verdana" size="4">We
guarantee all
our items to
appraise higher
than your
purchase price. </font><font face="Arial" size="2"><a href="http://vi.ebaydesc.com/ws/_http://members.ebay.com/aboutme/alan-g-jewelers/_%20(http://members.ebay.com/aboutme/alan-g-jewelers/)" target="_blank"><img src="http://vi.ebaydesc.com/ws/_http://pics.ebaystatic.com/aw/pics/aboutme-small.gif_%20(http://pics.ebaystatic.com/aw/pics/aboutme-small.gif)" border="0" width="23" height="8"></a></font></p>
</li>
</ul>
<p> </p>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
<tr>
<td width="414" height="259">
<p align="center"><font color="#000033" face="Arial, Helvetica,
sans-serif" size="3"><br>
</font><font face="Verdana">BID
WITH CONFIDENCE!</font></p>
<p dir="rtl" align="center"><font color="#800000" face="Verdana" size="4">Alan
G Jewelers Guarantees all
our<br>
diamonds to be 100% natural</font><font color="#800000" face="Verdana" size="2"><br>
</font></p>
<p> </p>
</td>
</tr>
<tr>
<td width="414" height="39"></td>
</tr>
</tbody>
</table>
</td>
</tr>
<tr align="left" valign="top">
<td colspan="2" width="617" height="369">
<p><u><b><font face="Verdana" size="3">About
us</font></b></u></p>
<p class="text"><font face="Verdana" size="2">We
invite you to read our <a href="http://vi.ebaydesc.com/ws/_http://members.ebay.com/aboutme/alan-g-jewelers/_%20(http://members.ebay.com/aboutme/alan-g-jewelers/)" target="_blank"><img src="http://vi.ebaydesc.com/ws/_http://pics.ebaystatic.com/aw/pics/aboutme-small.gif_%20(http://pics.ebaystatic.com/aw/pics/aboutme-small.gif)" border="0" width="23" height="8">
</a></font>page to obtain
information on:</p>
<ul type="circle">
<li>
<p class="text">Alan G Jewelers</p>
</li>
<li>
<p class="text">Store Policy</p>
</li>
<li>
<p class="text">Shipping</p>
</li>
<li>
<p class="text">Return Policy</p>
</li>
</ul>
<p class="fontblack"><u><b><font face="Verdana" size="3">Payment
Information</font></b></u></p>
<p align="justify"><font face="Verdana" size="2">We
accept <font color="red">ELECTRONIC
BANK Wire Transfer, VISA,
MASTERCARD, DISCOVER, AMEX </font>and
<font color="red">PAYPAL.</font></font></p>
<p align="justify"> </p>
<p><u><b><font face="Verdana" size="3">Helpful
Information</font></b></u></p>
<p class="text"><font face="Verdana" size="2">GIA
stands for Gemological Institute of
America and EGL stands for European
Gemological Laboratory. GIA and EGL
certification are prepared by a
third independent party not
affiliated to Alan G Jewelers for
your protection. The certifications
state the color and clarity of
diamonds greater than .50cts. They
are both well respected in the
jewelry industry. If you need any
more information regarding these
laboratories, you may visit EGL at <a href="http://vi.ebaydesc.com/ws/_http://www.eglusa.com/customerlogin.html">www.eglusa.com</a></font></p>;
<p class="text"><u><b><font face="Verdana">Satisfied
Client</font></b></u></p>
<p class="text">We aim for the
highest customer satisfaction in our
industry. Our feedback speaks for
itself. If you have any
questions, please ask before you
bid. </p>
<p class="fontblack"><font face="Verdana" size="2"><u><b><font face="Verdana" size="3">Clarity</font></b></u></font></p>
<p align="justify"><font face="Verdana" size="2">The
following table explains the diamond
clarity (inside the diamond):<br>
</font></p>
<p>
<table border="1" width="80%">
<tbody>
<tr>
<td align="middle"><font color="#586479" face="Arial" size="1">IF</font></td>
<td align="middle"><font color="#586479" face="Arial" size="1">VVS1</font></td>
<td align="middle"><font color="#586479" face="Arial" size="1">VVS2</font></td>
<td align="middle"><font color="#586479" face="Arial" size="1">VS1</font></td>
<td align="middle"><font color="#586479" face="Arial" size="1">VS2</font></td>
<td align="middle"><font color="#586479" face="Arial" size="1">SI1</font></td>
<td align="middle"><font color="#586479" face="Arial" size="1">SI2</font></td>
<td align="middle"><font color="#586479" face="Arial" size="1">SI3</font></td>
<td align="middle"><font color="#586479" face="Arial" size="1">I1</font></td>
<td align="middle"><font color="#586479" face="Arial" size="1">I2</font></td>
<td align="middle"><font color="#586479" face="Arial" size="1">I3</font></td>
</tr>
<tr>
<td align="middle"><font color="#586479" face="Arial" size="1">FLAWLESS</font></td>
<td colspan="2" align="middle"><font color="#586479" face="Arial" size="1">EXTREMELY
DIFFICULT TO SEE INCLUSIONS
UNDER 10x MAGNIFICATION</font></td>
<td colspan="2" align="middle"><font color="#586479" face="Arial" size="1">DIFFICULT
TO SEE INCLUSIONS UNDER 10x
MAGNIFICATION</font></td>
<td colspan="3" align="middle"><font color="#586479" face="Arial" size="1">INCLUSIONS
VISIBLE UNDER 10X
MAGNIFICATION</font></td>
<td colspan="3" align="middle"><font color="#586479" face="Arial" size="1">INCLUSIONS
VISIBLE TO NAKED EYE</font></td>
</tr>
</tbody>
</table>
<p> </p>
<p class="fontblack"><font face="Verdana" size="2"><u><b><font face="Verdana" size="3">Color</font></b></u></font></p>
<p align="justify"> </p>
</td>
</tr>
<tr>
<td class="basic10" colspan="2" height="394">While
many diamonds appear colorless, or
white, they may actually have subtle
yellow or brown tones that can be
detected when comparing diamonds
side by side. Diamonds were formed
under intense heat and pressure, and
traces of other elements may have
been incorporated into their atomic
structure accounting for the
variances in color.<br>
<br>
Diamond color grades start at D and
continue down through the alphabet.
Colorless diamonds, graded D, are
extremely rare and very valuable.
The closer a diamond is to being
colorless, the more valuable and
rare it is.<br>
<br>
The color of a diamond is graded
with the diamond upside down before
it is set in a mounting. The first
three colors D, E, F are often
called collection color. The subtle
changes in collection color are so
minute that it is difficult to
identify them in the smaller sizes.
Although the presence of color makes
a diamond less rare and valuable,
some diamonds come out of the ground
in vivid "fancy" colors -
well defined reds, blues, pinks,
greens, and bright yellows. These
are highly priced and extremely
rare.<br>
<br>
<div align="center">
<img src="http://www.directloosediamonds.com/images/Color_Profile.jpg" width="600" height="200">
</div>
</td>
</tr>
</tbody>
</table>
<div>
</div>
</td>
</tr>
</tbody>
</table>
<!-- End Description
-->
</div>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
<div>
</div>
<div>
</div>
';

	//echo $studDetail;
	//die('ppt');
		if(get_magic_quotes_gpc()) {
            // print "stripslashes!!! <br>\n";
            $requestArray['itemDescription'] = stripslashes($studDetail);
        } else {
            $requestArray['itemDescription'] = $studDetail;
        }
		
		$requestArray['storeCategoryId'] = $storeCategoryId;
		

		$requestArray['listingDuration'] = 'Days_7';
        $requestArray['startPrice']      = $price;//$detail['price'];
        $requestArray['buyItNowPrice']   = '0.0';
        //$requestArray['quantity']        = $detail['quantity'];
		$requestArray['quantity']        = '1';
		$requestArray['ItemSpecification'] = $this->getItemStudSpecification($detail);
		$requestArray['dispatchTime'] = '3';
		$requestArray['packageDepth'] = 3;
		$requestArray['packageLength'] = 12;
		$requestArray['packageWidth'] = 10;
		$requestArray['weightMajor'] = 1;
		$requestArray['weightMinor'] = 2;
		/*if ($requestArray['listingType'] == 'StoresFixedPrice') {
          $requestArray['buyItNowPrice'] = 0.0;   // don't have BuyItNow for SIF
          $requestArray['listingDuration'] = 'GTC';
        }
        
        if ($listingType == 'Dutch') {
          $requestArray['buyItNowPrice'] = 0.0;   // don't have BuyItNow for Dutch
        }*/

		$requestArray['itemID'] = $detail['ebayid'];
		//if(file_exists(config_item('base_path').'images/'.$detail['big_image']) && $detail['big_image'] !='' ) {
			$requestArray['image'] = $watchImage;//config_item('base_url').'images/'.$detail['big_image'];
		//}
		
		//print_R($requestArray);
		//$CI = & get_instance();
		//$CI->load->model('watchesmodel');
//die('tt');
		//if($action=='Add') {
		
		/*echo '<pre>';
		print_r($requestArray);
		echo '</pre>';
		*/
		if($detail['ebayid']=='' || $detail['ebayid']==0) {	
			$itemID = $this->sendRequestEbay($requestArray, 'diamondStud');
		} else {
			//$itemID = $this->updateEbayItem($requestArray, 'diamondStud');
			$itemID = $this->updateRequestEbay($requestArray, 'diamondStud');
		}
		
		exit();
		return $itemID;
	}

	function getAllStuds(){
		$qry = "SELECT *
				FROM ".config_item('table_perfix')."diamondstudearring
				";
		$return = 	$this->db->query($qry);
		$result = $return->result_array();	
		return isset($result) ? $result : false;
	}

	function getItemStudSpecification($detail){
		
		$remArr = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
		$total_carats = str_replace($remArr, "", $detail['total_carats']);

		$specification = '<ItemSpecifics> 
					  <NameValueList> 
						<Name>Style</Name> 
						<Value>Stud</Value>
					  </NameValueList> 
					  <NameValueList> 
						<Name>Main Stone</Name> 
						<Value>Diamond</Value> 
					  </NameValueList> 
					  <NameValueList> 
						<Name>Metal</Name> 
						<Value>White Gold</Value> 
					  </NameValueList> 
					  <NameValueList> 
						<Name>Main Stone Color</Name> 
						<Value>White</Value> 
					  </NameValueList>
					<NameValueList>
						  <Name>Metal Purity</Name> 
						  <Value>14k (Solid, Unplated)</Value> 
					  </NameValueList>
					  <NameValueList> 
						<Name>Main Stone Treatment</Name> 
						<Value>Not Enhanced</Value> 
					  </NameValueList> 
					  <NameValueList> 
						<Name>Carat Total Weight</Name> 
						<Value>'.$this->getEbayCarat($detail['carat']).'</Value> 
					  </NameValueList> 
				</ItemSpecifics>';

		$specification .= '<ConditionID>1000</ConditionID>';			  

		return $specification;

	}
	function getEbayCarat($carat) {
		if($carat <= '.29') {
			$value = '0.29 &amp; Under';
		} else if($carat >= 0.30 && $carat < 0.46) {
			$value = '0.30 - 0.45';
		} else if($carat >= 0.46 && $carat < 0.70) {
			$value = '0.46 - 0.69';
		} else if($carat >= .70 && $carat < .90) {
			$value = '0.70 - 0.89';
		} else if($carat >= .90 && $carat < 1.40) {
			$value = '0.90 - 1.39';
		} else if($carat >= 1.40 && $carat < 1.80) {
			$value = '1.40 - 1.79';
		} else if($carat >= 1.80 && $carat < 2.80) {
			$value = '1.80 - 2.79';
		} else if($carat >= 2.80 && $carat < 3.80) {
			$value = '2.80 - 3.79';
		} else if($carat >= 3.80 && $carat <= 6 ) {
			$value = '3.80 - 6.00';
		} else  {
			$value =$carat;
		}
		
		return $value;
	}
	function sendRequestEbay($requestArray, $section='watches') {
	
		global $userToken, $devID, $appID, $certID, $serverUrl, $compatabilityLevel;
		include_once(config_item('base_path').'system/application/helpers/eBaySession.php');
		include_once(config_item('base_path').'system/application/helpers/keys.php');
		//SiteID must also be set in the Request's XML
		//SiteID = 0  (US) - UK = 3, Canada = 2, Australia = 15, ....
		//SiteID Indicates the eBay site to associate the call with
		$siteID = 0;
		//the call being made:
		$verb = 'AddItem';
		//echo 'devid'.$devID;
		///Build the request Xml string
		$requestXmlBody  = '<?xml version="1.0" encoding="utf-8" ?>';
		$requestXmlBody .= '<AddItemRequest xmlns="urn:ebay:apis:eBLBaseComponents">';
		$requestXmlBody .= "<RequesterCredentials><eBayAuthToken>$userToken</eBayAuthToken></RequesterCredentials>";
		$requestXmlBody .= '<DetailLevel>ReturnAll</DetailLevel>';
		$requestXmlBody .= '<ErrorLanguage>en_US</ErrorLanguage>';
		$requestXmlBody .= "<Version>$compatabilityLevel</Version>";
		$requestXmlBody .= '<Item>';
		$requestXmlBody .= '<Site>US</Site>';
		$requestXmlBody .= '<PrimaryCategory>';
		$requestXmlBody .= "<CategoryID>".$requestArray['primaryCategory']."</CategoryID>";
		$requestXmlBody .= '</PrimaryCategory>';
		$requestXmlBody .= '<PrivateListing>true</PrivateListing>';
		//$min = $requestArray['startPrice'] - 1;
		$min = round($requestArray['startPrice'] * .85);
		$requestXmlBody .= '<ListingDetails>
								<ConvertedBuyItNowPrice currencyID="USD">0.00</ConvertedBuyItNowPrice>
								<ConvertedStartPrice currencyID="USD">'.$requestArray['startPrice'].'</ConvertedStartPrice>
								<ConvertedReservePrice currencyID="USD">0.0</ConvertedReservePrice>
								<MinimumBestOfferPrice currencyID="USD">'.$min.'</MinimumBestOfferPrice>
							</ListingDetails>';
		//$requestXmlBody .= '<ConditionID>1000</ConditionID>';
		/*$requestXmlBody .= '<AttributeSetArray> 
							  <AttributeSet attributeSetID="1952"> 
								<Attribute attributeID="10244"> 
								  <Value> 
									<ValueID>10425</ValueID> 
								  </Value> 
								</Attribute> 
							  </AttributeSet> 
							</AttributeSetArray>';*/
		$requestXmlBody .= $requestArray['ItemSpecification'];
		$requestXmlBody .= "<BuyItNowPrice currencyID=\"USD\">0.00</BuyItNowPrice>";
		$requestXmlBody .= '<Country>US</Country>';
		$requestXmlBody .= '<Currency>USD</Currency>';
		$requestXmlBody .= "<ListingDuration>".$requestArray['listingDuration']."</ListingDuration>";
        $requestXmlBody .= "<ListingType>".$requestArray['listingType']."</ListingType>";
		$requestXmlBody .= '<Location><![CDATA[Los Angeles, CA, 90013]]></Location>';
		$requestXmlBody .= '<PaymentMethods>AmEx</PaymentMethods>';
		$requestXmlBody .= '<PaymentMethods>VisaMC</PaymentMethods>';
		$requestXmlBody .= '<PaymentMethods>Discover</PaymentMethods>';
		$requestXmlBody .= '<PaymentMethods>PayPal</PaymentMethods>';
		$requestXmlBody .= '<PayPalEmailAddress>alangjewelers@aol.com</PayPalEmailAddress>';
		$requestXmlBody .=  '<Storefront>  
								<StoreCategoryID>'.$requestArray['storeCategoryId'].'</StoreCategoryID>  
							</Storefront>';
		$requestXmlBody .= "<Quantity>".$requestArray['quantity']."</Quantity>";
		$requestXmlBody .= '<RegionID>0</RegionID>';
		$requestXmlBody .= "<StartPrice>".$requestArray['startPrice']."</StartPrice>";
		$requestXmlBody .= '<ShippingTermsInDescription>True</ShippingTermsInDescription>';
		$requestXmlBody .= "<Title>".substr($requestArray['itemTitle'],0,54)."</Title>";
		$requestXmlBody .= "<Description><![CDATA[".$requestArray['itemDescription']."]]></Description>";
		$requestXmlBody .= '<DispatchTimeMax>3</DispatchTimeMax>';
		$requestXmlBody .= '<BestOfferDetails>
								<BestOfferCount>1</BestOfferCount>
								<BestOfferEnabled>true</BestOfferEnabled>
							</BestOfferDetails>';
		/*$requestXmlBody .= '<ReturnPolicy>
								<ReturnsAcceptedOption>ReturnsAccepted</ReturnsAcceptedOption>
								<RefundOption>MoneyBack</RefundOption>
								<ReturnsWithinOption>Days_14</ReturnsWithinOption>
								<Description>If you are not satisfied, return the book for refund.</Description>
								<ShippingCostPaidByOption>Buyer</ShippingCostPaidByOption>
							</ReturnPolicy>
							<ShippingDetails>
							  <ShippingServiceOptions>
								<ShippingService>Freight</ShippingService>
								<FreeShipping>false</FreeShipping>
							  </ShippingServiceOptions>
							  <ShippingType>FreightFlat</ShippingType>
							</ShippingDetails>
							<PictureDetails> 
								<PictureURL>'.$requestArray[image].'</PictureURL>
							 </PictureDetails>'; */
		$requestXmlBody .= '<ReturnPolicy>
								<ReturnsAcceptedOption>ReturnsAccepted</ReturnsAcceptedOption>
								<RefundOption>MoneyBack</RefundOption>
								<ReturnsWithinOption>Days_14</ReturnsWithinOption>
								<Description>PLEASE VISIT OUR EBAY STORE FOR A DETAILED RETURN POLICY.</Description> 
								  <ShippingCostPaidByOption>Buyer</ShippingCostPaidByOption> 
								  <ShippingCostPaidBy>Buyer</ShippingCostPaidBy> 
							</ReturnPolicy>
							<ShippingDetails>
								<ApplyShippingDiscount>false</ApplyShippingDiscount> 
								<CalculatedShippingRate>
									  <OriginatingPostalCode>90013</OriginatingPostalCode> 
									  <PackageDepth unit="in" measurementSystem="English">'.$requestArray['packageDepth'].'</PackageDepth> 
									  <PackageLength unit="in" measurementSystem="English">'.$requestArray['packageLength'].'</PackageLength> 
									  <PackageWidth unit="in" measurementSystem="English">'.$requestArray['packageWidth'].'</PackageWidth> 
									  <PackagingHandlingCosts currencyID="USD">5.99</PackagingHandlingCosts> 
									  <ShippingIrregular>false</ShippingIrregular> 
									  <ShippingPackage>PackageThickEnvelope</ShippingPackage> 
									  <WeightMajor unit="lbs" measurementSystem="English">'.$requestArray['weightMajor'].'</WeightMajor> 
									  <WeightMinor unit="oz" measurementSystem="English">'.$requestArray['weightMinor'].'</WeightMinor> 
									  <InternationalPackagingHandlingCosts currencyID="USD">9.99</InternationalPackagingHandlingCosts> 
								</CalculatedShippingRate>
								<SalesTax>
									<SalesTaxPercent>0.0</SalesTaxPercent>
									<ShippingIncludedInTax>false</ShippingIncludedInTax>
								</SalesTax>
								 <ShippingServiceOptions>
									<ShippingService>UPSGround</ShippingService>
									<ShippingServicePriority>1</ShippingServicePriority>
									<FreeShipping>true</FreeShipping>
									<ExpeditedService>false</ExpeditedService>
									<ShippingTimeMin>1</ShippingTimeMin>
									<ShippingTimeMax>6</ShippingTimeMax>
									<FreeShipping>true</FreeShipping>
								</ShippingServiceOptions>
								<ShippingServiceOptions>
									<ShippingService>UPS3rdDay</ShippingService>
									<ShippingServicePriority>2</ShippingServicePriority>
									<ExpeditedService>false</ExpeditedService>
									<ShippingTimeMin>1</ShippingTimeMin>
									<ShippingTimeMax>3</ShippingTimeMax>
								</ShippingServiceOptions>
								<ShippingServiceOptions>
									<ShippingService>UPS2ndDay</ShippingService>
									<ShippingServicePriority>3</ShippingServicePriority>
									<ExpeditedService>false</ExpeditedService>
									<ShippingTimeMin>1</ShippingTimeMin>
									<ShippingTimeMax>2</ShippingTimeMax>
								</ShippingServiceOptions>
								<InternationalShippingServiceOption>
									<ShippingService>UPSStandardToCanada</ShippingService>
									<ShippingServicePriority>1</ShippingServicePriority>
									<ShipToLocation>CA</ShipToLocation>
								</InternationalShippingServiceOption>
								<InternationalShippingServiceOption>
									<ShippingService>UPSWorldWideExpedited</ShippingService>
									<ShippingServicePriority>2</ShippingServicePriority>
									<ShipToLocation>Europe</ShipToLocation>
									<ShipToLocation>Asia</ShipToLocation>
									<ShipToLocation>CA</ShipToLocation>
									<ShipToLocation>GB</ShipToLocation>
									<ShipToLocation>AU</ShipToLocation>
									<ShipToLocation>DE</ShipToLocation>
									<ShipToLocation>JP</ShipToLocation>
								</InternationalShippingServiceOption>
								<InternationalShippingServiceOption>
									<ShippingService>UPSWorldwideSaver</ShippingService>
									<ShippingServicePriority>3</ShippingServicePriority>
									<ShipToLocation>Europe</ShipToLocation>
									<ShipToLocation>Asia</ShipToLocation>
									<ShipToLocation>CA</ShipToLocation>
									<ShipToLocation>GB</ShipToLocation>
									<ShipToLocation>AU</ShipToLocation>
									<ShipToLocation>DE</ShipToLocation>
									<ShipToLocation>JP</ShipToLocation>
								</InternationalShippingServiceOption>
								<ShippingType>Calculated</ShippingType>
								<ThirdPartyCheckout>false</ThirdPartyCheckout>
								<TaxTable>
									<TaxJurisdiction>
										<JurisdictionID>CA</JurisdictionID>
										<SalesTaxPercent>9.75</SalesTaxPercent>
										<ShippingIncludedInTax>true</ShippingIncludedInTax>
									</TaxJurisdiction>
								</TaxTable>
						</ShippingDetails>
							<PictureDetails> 
								<PictureURL>'.$requestArray[image].'</PictureURL>
							 </PictureDetails>'; 
		$requestXmlBody .= '</Item>';
		$requestXmlBody .= '</AddItemRequest>';
		//echo $requestXmlBody;
		//die('typ');
        //Create a new eBay session with all details pulled in from included keys.php
        $session = new eBaySession($userToken, $devID, $appID, $certID, $serverUrl, $compatabilityLevel, $siteID, $verb);
		
		//send the request and get response
		$responseXml = $session->sendHttpRequest($requestXmlBody);
		if(stristr($responseXml, 'HTTP 404') || $responseXml == '')
			die('<P>Error sending request');
		

		//echo '<pre>';
		//Xml string is parsed and creates a DOM Document object
		$responseDoc = new DomDocument();
		$responseDoc->loadXML($responseXml);
		//print_R($responseXml);
		$responses = $responseDoc->getElementsByTagName("AddItemResponse");
        foreach ($responses as $response) {
           $acks = $response->getElementsByTagName("Ack");
           $ack   = $acks->item(0)->nodeValue;
          //echo "Ack = $ack <BR />\n";   // Success if successful
		}
		//get any error nodes
		$errors = $responseDoc->getElementsByTagName('Errors');
		
		//if there are error nodes
		//if($errors->length > 0)
		if($ack == 'Failure')
		{
			$status = '<P><B>eBay returned the following error(s):</B>';
			//display each error
			//Get error code, ShortMesaage and LongMessage
			$code     = $errors->item(0)->getElementsByTagName('ErrorCode');
			$shortMsg = $errors->item(0)->getElementsByTagName('ShortMessage');
			$longMsg  = $errors->item(0)->getElementsByTagName('LongMessage');
			//Display code and shortmessage
			$status .= '<P>'. $code->item(0)->nodeValue. ' : '. str_replace(">", "&gt;", str_replace("<", "&lt;", $shortMsg->item(0)->nodeValue));
			//if there is a long message (ie ErrorLevel=1), display it
			if(count($longMsg) > 0)
				$status .= '<BR>'.str_replace(">", "&gt;", str_replace("<", "&lt;", $longMsg->item(0)->nodeValue));
			echo $status;
		} else { //no errors
            
			//get results nodes
            $responses = $responseDoc->getElementsByTagName("AddItemResponse");
            foreach ($responses as $response) {
              $acks = $response->getElementsByTagName("Ack");
              $ack   = $acks->item(0)->nodeValue;
              //echo "Ack = $ack <BR />\n";   // Success if successful
              
              $endTimes  = $response->getElementsByTagName("EndTime");
              $endTime   = $endTimes->item(0)->nodeValue;
              //echo "endTime = $endTime <BR />\n";
              
              $itemIDs  = $response->getElementsByTagName("ItemID");
              $itemID   = $itemIDs->item(0)->nodeValue;
              // echo "itemID = $itemID <BR />\n";
              
              $linkBase = "http://cgi.ebay.com/ws/eBayISAPI.dll?ViewItem&item=";
              $status = "Item Added <a href=$linkBase" . $itemID . ">".$requestArray['itemTitle']."</a> <BR />";
			 
			  if($section == 'diamondStud') {
				$this->db->where('stock_number' , $requestArray['productID']);
			 		$isinsert = $this->db->update($this->config->item('table_perfix').'diamondstudearring',
			 		array(			  
			  				'ebayid'	=> $itemID,
			  				
						 ));
			  } else if($section == 'looseDiamond') {
				$this->db->where('lot' , $requestArray['lot']);
			 		$isinsert = $this->db->update($this->config->item('table_perfix').'products',
			 		array(			  
			  				'ebayid'	=> $itemID,
			  				
						 ));
			  }
		echo $linkBase;	  
              $feeNodes = $responseDoc->getElementsByTagName('Fee');
              foreach($feeNodes as $feeNode) {
                $feeNames = $feeNode->getElementsByTagName("Name");
                if ($feeNames->item(0)) {
                    $feeName = $feeNames->item(0)->nodeValue;
                    $fees = $feeNode->getElementsByTagName('Fee');  // get Fee amount nested in Fee
                    $fee = $fees->item(0)->nodeValue;
                    if ($fee > 0.0) {
                        if ($feeName == 'ListingFee') {
                          $status .= "<B>$feeName :".number_format($fee, 2, '.', '')." </B><BR>\n"; 
                        } else {
                          $status .= "$feeName :".number_format($fee, 2, '.', '')." </B><BR>\n";
                        }      
                    }  // if $fee > 0
                } // if feeName
              } // foreach $feeNode
            
            } // foreach response
            
		} // if $errors->length > 0
		echo $status;
                
	}

	function updateEbayItem($requestArray, $section='watches') {
//	echo config_item('base_path').'system/application/helpers/eBaySOAP.php';
		include config_item('base_path').'system/application/helpers/eBaySOAP.php';
	
		$config = parse_ini_file(config_item('base_path').'system/application/helpers/ebay.ini', true);

		$site = $config['settings']['site'];
		$compatibilityLevel = $config['settings']['compatibilityLevel'];

		$dev = $config[$site]['devId'];
		$app = $config[$site]['appId'];
		$cert = $config[$site]['cert'];
		$token = $config[$site]['authToken'];
		$location = $config[$site]['gatewaySOAP'];

		// Create and configure session
		$session = new eBaySession($dev, $app, $cert);
		$session->token = $token;
		$session->site = 0; // 0 = US;
		$session->location = $location;

		try {
	$client = new eBaySOAP($session);

	$PrimaryCategory = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );

	/*$Item = array('ListingType' => $requestArray['listingType']
				  'Currency' => 'USD',
				  'Country' => 'US',
				  'PaymentMethods' => 'PaymentSeeDescription',
				  'RegionID' => 0,
				  'ListingDuration' => $requestArray['listingDuration'],
				  'Title' => $requestArray['itemTitle'],
				  'SubTitle' => 'The new item subtitle',
				  'Description' => $requestArray['itemDescription'],
				  'Location' => "San Jose, CA",
				  'Quantity' => $requestArray['quantity'],
				  'StartPrice' => $requestArray['startPrice'],
				  'BuyItNowPrice' => $requestArray['buyItNowPrice'],
				  'PrimaryCategory' => $PrimaryCategory,
				 );*/

	// Get it to confirm
	$params = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
	$results = $client->GetItem($params);
	print_r($results);

	if($results->Errors->ErrorCode == '17') {
	// Revise it and change the Title and raise the BuyItNowPrice
		$status = $this->sendRequestEbay($requestArray, $section);
	} else if($results->Errors) {
			$status = '<b>'.$results->Errors->ShortMessage.'<br>'.$results->Errors->LongMessage.'</b>';
	} else {
	$Item = array('Title' => $requestArray['itemTitle'],
				  'Description' => $requestArray['itemDescription'],
				  'Quantity' => $requestArray['quantity'],
				  'StartPrice' => $requestArray['startPrice'],
				  'BuyItNowPrice' => $requestArray['buyItNowPrice'],
				  );

	 
	$params = array('Version' => $compatibilityLevel, 
	                'Item' => $Item
	               );

	$results = $client->ReviseItem($params);
		//print_r($results);
		if($results->Errors) {
			// Revise it and change the Title and raise the BuyItNowPrice
			$status = '<b>'.$results->Errors->ShortMessage.'<br>'.$results->Errors->LongMessage.'</b>';
		} else {
			$status = '<b>Item Updated Successfully!</b>';
		}
	}
		echo $status;
	} catch (SOAPFault $f) {
		print $f; // error handling
	}
	}

	
	
	
	function updateRequestEbay($requestArray, $section='watches') {
		//print_r($requestArray);
		//die('tty');
		global $userToken, $devID, $appID, $certID, $serverUrl, $compatabilityLevel;
		include_once(config_item('base_path').'system/application/helpers/eBaySession.php');
		include_once(config_item('base_path').'system/application/helpers/keys.php');
		//SiteID must also be set in the Request's XML
		//SiteID = 0  (US) - UK = 3, Canada = 2, Australia = 15, ....
		//SiteID Indicates the eBay site to associate the call with
		$siteID = 0;
		//the call being made:
		$verb = 'ReviseItem';
		//echo 'devid'.$devID;
		///Build the request Xml string
		$requestXmlBody  = '<?xml version="1.0" encoding="utf-8" ?>';
		$requestXmlBody .= '<ReviseItemRequest xmlns="urn:ebay:apis:eBLBaseComponents">';
		$requestXmlBody .= "<RequesterCredentials><eBayAuthToken>$userToken</eBayAuthToken></RequesterCredentials>";
		$requestXmlBody .= '<DetailLevel>ReturnAll</DetailLevel>';
		$requestXmlBody .= '<ErrorLanguage>en_US</ErrorLanguage>';
		$requestXmlBody .= "<Version>$compatabilityLevel</Version>";
		$requestXmlBody .= '<Item>';
		$requestXmlBody .= '<ItemID>'.$requestArray['itemID'].'</ItemID>';
		$requestXmlBody .=  '<Storefront>  
								<StoreCategoryID>'.$requestArray['storeCategoryId'].'</StoreCategoryID>  
							</Storefront>';
		//$requestXmlBody .= "<Quantity>".$requestArray['quantity']."</Quantity>";
		$requestXmlBody .= "<Title><![CDATA[".substr($requestArray['itemTitle'], 0, 54)."]]></Title>";
		$requestXmlBody .= "<Description><![CDATA[".$requestArray['itemDescription']."]]></Description>";

		$min = round($requestArray['startPrice'] * .85);
		$requestXmlBody .= '<ListingDetails>
								<ConvertedBuyItNowPrice currencyID="USD">0.00</ConvertedBuyItNowPrice>
								<ConvertedStartPrice currencyID="USD">'.$requestArray['startPrice'].'</ConvertedStartPrice>
								<ConvertedReservePrice currencyID="USD">0.0</ConvertedReservePrice>
								<MinimumBestOfferPrice currencyID="USD">'.$min.'</MinimumBestOfferPrice>
							</ListingDetails>';
		$requestXmlBody .= $requestArray['ItemSpecification'];//$requestArray['AttributeArray'];
		$requestXmlBody .= "<BuyItNowPrice currencyID=\"USD\">0.00</BuyItNowPrice>";
		$requestXmlBody .= "<StartPrice>".$requestArray['startPrice']."</StartPrice>";
		$requestXmlBody .= '<ShippingTermsInDescription>True</ShippingTermsInDescription>';
		$requestXmlBody .= '<BestOfferDetails>
								<BestOfferCount>1</BestOfferCount>
								<BestOfferEnabled>true</BestOfferEnabled>
							</BestOfferDetails>';
		$requestXmlBody .= '<ReturnPolicy>
								<ReturnsAcceptedOption>ReturnsAccepted</ReturnsAcceptedOption>
								<RefundOption>MoneyBack</RefundOption>
								<ReturnsWithinOption>Days_7</ReturnsWithinOption>
								<Description>PLEASE VISIT OUR EBAY STORE FOR A DETAILED RETURN POLICY.</Description> 
								  <ShippingCostPaidByOption>Buyer</ShippingCostPaidByOption> 
								  <ShippingCostPaidBy>Buyer</ShippingCostPaidBy> 
							</ReturnPolicy>
							<ShippingDetails>
								<ApplyShippingDiscount>false</ApplyShippingDiscount> 
								<CalculatedShippingRate>
									  <OriginatingPostalCode>90013</OriginatingPostalCode> 
									  <PackageDepth unit="in" measurementSystem="English">3</PackageDepth> 
									  <PackageLength unit="in" measurementSystem="English">12</PackageLength> 
									  <PackageWidth unit="in" measurementSystem="English">10</PackageWidth> 
									  <PackagingHandlingCosts currencyID="USD">5.99</PackagingHandlingCosts> 
									  <ShippingIrregular>false</ShippingIrregular> 
									  <ShippingPackage>PackageThickEnvelope</ShippingPackage> 
									  <WeightMajor unit="lbs" measurementSystem="English">1</WeightMajor> 
									  <WeightMinor unit="oz" measurementSystem="English">2</WeightMinor> 
									  <InternationalPackagingHandlingCosts currencyID="USD">9.99</InternationalPackagingHandlingCosts> 
								</CalculatedShippingRate>
								<SalesTax>
									<SalesTaxPercent>0.0</SalesTaxPercent>
									<ShippingIncludedInTax>false</ShippingIncludedInTax>
								</SalesTax>
								 <ShippingServiceOptions>
									<ShippingService>UPSGround</ShippingService>
									<ShippingServicePriority>1</ShippingServicePriority>
									<FreeShipping>true</FreeShipping>
									<ExpeditedService>false</ExpeditedService>
									<ShippingTimeMin>1</ShippingTimeMin>
									<ShippingTimeMax>6</ShippingTimeMax>
									<FreeShipping>true</FreeShipping>
								</ShippingServiceOptions>
								<ShippingServiceOptions>
									<ShippingService>UPS3rdDay</ShippingService>
									<ShippingServicePriority>2</ShippingServicePriority>
									<ExpeditedService>false</ExpeditedService>
									<ShippingTimeMin>1</ShippingTimeMin>
									<ShippingTimeMax>3</ShippingTimeMax>
								</ShippingServiceOptions>
								<ShippingServiceOptions>
									<ShippingService>UPS2ndDay</ShippingService>
									<ShippingServicePriority>3</ShippingServicePriority>
									<ExpeditedService>false</ExpeditedService>
									<ShippingTimeMin>1</ShippingTimeMin>
									<ShippingTimeMax>2</ShippingTimeMax>
								</ShippingServiceOptions>
								<InternationalShippingServiceOption>
									<ShippingService>UPSStandardToCanada</ShippingService>
									<ShippingServicePriority>1</ShippingServicePriority>
									<ShipToLocation>CA</ShipToLocation>
								</InternationalShippingServiceOption>
								<InternationalShippingServiceOption>
									<ShippingService>UPSWorldWideExpedited</ShippingService>
									<ShippingServicePriority>2</ShippingServicePriority>
									<ShipToLocation>Europe</ShipToLocation>
									<ShipToLocation>Asia</ShipToLocation>
									<ShipToLocation>CA</ShipToLocation>
									<ShipToLocation>GB</ShipToLocation>
									<ShipToLocation>AU</ShipToLocation>
									<ShipToLocation>DE</ShipToLocation>
									<ShipToLocation>JP</ShipToLocation>
								</InternationalShippingServiceOption>
								<InternationalShippingServiceOption>
									<ShippingService>UPSWorldwideSaver</ShippingService>
									<ShippingServicePriority>3</ShippingServicePriority>
									<ShipToLocation>Europe</ShipToLocation>
									<ShipToLocation>Asia</ShipToLocation>
									<ShipToLocation>CA</ShipToLocation>
									<ShipToLocation>GB</ShipToLocation>
									<ShipToLocation>AU</ShipToLocation>
									<ShipToLocation>DE</ShipToLocation>
									<ShipToLocation>JP</ShipToLocation>
								</InternationalShippingServiceOption>
								<ShippingType>Calculated</ShippingType>
								<ThirdPartyCheckout>false</ThirdPartyCheckout>
								<TaxTable>
									<TaxJurisdiction>
										<JurisdictionID>CA</JurisdictionID>
										<SalesTaxPercent>9.75</SalesTaxPercent>
										<ShippingIncludedInTax>true</ShippingIncludedInTax>
									</TaxJurisdiction>
								</TaxTable>
						</ShippingDetails>
							<PictureDetails> 
								<PictureURL>'.$requestArray[image].'</PictureURL>
							 </PictureDetails>'; 
		$requestXmlBody .= '</Item>';
		$requestXmlBody .= '</ReviseItemRequest>';
		
		echo $requestXmlBody;
        //Create a new eBay session with all details pulled in from included keys.php
        $session = new eBaySession($userToken, $devID, $appID, $certID, $serverUrl, $compatabilityLevel, $siteID, $verb);
		
		//send the request and get response
		$responseXml = $session->sendHttpRequest($requestXmlBody);
		//echo '<pre>';
		//print_r($responseXml);
		if(stristr($responseXml, 'HTTP 404') || $responseXml == '')
			die('<P>Error sending request');
		
		//Xml string is parsed and creates a DOM Document object
		$responseDoc = new DomDocument();
		$responseDoc->loadXML($responseXml);
		
		$responses = $responseDoc->getElementsByTagName("ReviseItemResponse");
        foreach ($responses as $response) {
           $acks = $response->getElementsByTagName("Ack");
           $ack   = $acks->item(0)->nodeValue;
          //echo "Ack = $ack <BR />\n";   // Success if successful
		}
		//get any error nodes
		$errors = $responseDoc->getElementsByTagName('Errors');
		
		//if there are error nodes

		//if($errors->length > 0)
		if($ack == 'Failure')
		{	//echo '<br>'.die('xyz');
			foreach($errors AS $error) { 
				$SeverityCode     = $error->getElementsByTagName('SeverityCode');
				//echo '<br>'.$SeverityCode->item(0)->nodeValue;
				if($SeverityCode->item(0)->nodeValue=='Error') {
					$status = '<P><B>eBay returned the following error(s) while updating an item:</B>';
					//display each error
					//Get error code, ShortMesaage and LongMessage
					$code     = $error->getElementsByTagName('ErrorCode');
					$shortMsg = $error->getElementsByTagName('ShortMessage');
					$longMsg  = $error->getElementsByTagName('LongMessage');
					$errorCode = $code->item(0)->nodeValue;
					if($errorCode == 291 || $errorCode == 17) {
						$status = $this->sendRequestEbay($requestArray, $section);
					} else {
						//Display code and shortmessage
						$status .= '<P>'. $code->item(0)->nodeValue. ' : '. str_replace(">", "&gt;", str_replace("<", "&lt;", $shortMsg->item(0)->nodeValue));
						//if there is a long message (ie ErrorLevel=1), display it
						if(count($longMsg) > 0)
							$status .= '<BR>'.str_replace(">", "&gt;", str_replace("<", "&lt;", $longMsg->item(0)->nodeValue));
					
					}
				}
			}
				echo $status;
		} else { //no errors
        
			//get results nodes
            $responses = $responseDoc->getElementsByTagName("ReviseItemResponse");
            foreach ($responses as $response) {
              $acks = $response->getElementsByTagName("Ack");
              $ack   = $acks->item(0)->nodeValue;
              //echo "Ack = $ack <BR />\n";   // Success if successful
              
              $endTimes  = $response->getElementsByTagName("EndTime");
              $endTime   = $endTimes->item(0)->nodeValue;
              //echo "endTime = $endTime <BR />\n";
              
              $itemIDs  = $response->getElementsByTagName("ItemID");
              $itemID   = $itemIDs->item(0)->nodeValue;
              // echo "itemID = $itemID <BR />\n";
              
              $linkBase = "http://cgi.ebay.com/ws/eBayISAPI.dll?ViewItem&item=";
              $status = "Item Updated <a href=$linkBase" . $requestArray['itemID'] . ">".$requestArray['itemTitle']."</a> <BR />";
			  
              $feeNodes = $responseDoc->getElementsByTagName('Fee');
              foreach($feeNodes as $feeNode) {
                $feeNames = $feeNode->getElementsByTagName("Name");
                if ($feeNames->item(0)) {
                    $feeName = $feeNames->item(0)->nodeValue;
                    $fees = $feeNode->getElementsByTagName('Fee');  // get Fee amount nested in Fee
                    $fee = $fees->item(0)->nodeValue;
                    if ($fee > 0.0) {
                        if ($feeName == 'ListingFee') {
                          $status .= "<B>$feeName :".number_format($fee, 2, '.', '')." </B><BR>\n"; 
                        } else {
                          $status .= "$feeName :".number_format($fee, 2, '.', '')." </B><BR>\n";
                        }      
                    }  // if $fee > 0
                } // if feeName
              } // foreach $feeNode
            
            } // foreach response
            
			
		} // if $errors->length > 0
		echo $status;
                
	}

	function getAllSideStonesNew($diamond = '',$start = 0){
		//echo '<pre>';
		$results = array('result' => array(), 'count' => 0);
		$newTempResults = array('result' => array());
		$condition =  $this->sidestoneconditionNew($diamond);		
		/*
		$qry = "SELECT *
				FROM ".config_item('table_perfix')."index
				WHERE ".$condition . " limit ".$start." ,10";
		$result = 	$this->db->query($qry);
		$results['result'] = $result->result_array();
		*/
		 
		$qry2 = "SELECT *
				FROM ".config_item('table_perfix')."index
				WHERE ".$condition;

		$result2 = 	$this->db->query($qry2);
		$resultTemp['result'] = 	$result2->result_array();
		$results['count'] = $result2->num_rows();
		if($results['count'] == 0) {
			$condition =  $this->sidestoneconditionNew($diamond, 1);		
			
			/*
			$qry = "SELECT *
					FROM ".config_item('table_perfix')."index
					WHERE ".$condition . " limit ".$start." ,10";
			$result = 	$this->db->query($qry);
			$results['result'] = $result->result_array();
			*/

			$qry2 = "SELECT *
					FROM ".config_item('table_perfix')."index
					WHERE ".$condition;

			$result2 = 	$this->db->query($qry2);
			$resultTemp['result'] = 	$result2->result_array();
			$results['count'] = $result2->num_rows();

		}

		//$i=0;
		//$j=1;
		if($results['count'] > 0 ) {
			for($i=0;$i<count($resultTemp['result']);$i++) {
				//echo '<br>'.$i;
				$k = $i;
				$k++;
				for($j=$k;$j<count($resultTemp['result']); $j++ ) {
					if($i >= $j) {
						continue;
					} else {
						
						$lengthDiff = $resultTemp['result'][$i]['length'] - $resultTemp['result'][$j]['length'];
						$widthDiff =  $resultTemp['result'][$i]['width'] - $resultTemp['result'][$j]['width'];
						$lengthDiff = ($lengthDiff < 0 ) ? -($lengthDiff) : $lengthDiff;
						$widthDiff = ($widthDiff < 0 ) ? -($widthDiff) : $widthDiff;
						
						if($widthDiff <= .10 && $lengthDiff  <= .10) {
							$newTempResults['result'][] = $resultTemp['result'][$i];
							$newTempResults['result'][] = $resultTemp['result'][$j];

						}

					}
				}
				//die('xyz');
			}
		}

		$end = $start + 10;
		if(count($newTempResults['result']) > 0) {
			for($i=$start; $i<$end && $i<count($newTempResults['result']);$i++) {
				$results['result'][] = $newTempResults['result'][$i];
			}
		}
		
		$results['count'] = count($newTempResults['result']);
		
		//echo '<pre>';
		//print_r($newTempResults['result']);
		 //print_r($results['result']);
		 //die('xyz');
		return $results;		
	}

	function getThreeStoneSidePairs($diamond, $start = 0){
		$empty = array('result' => array(), 'count' => 0);
		if (empty($diamond['shape']) || empty($diamond['carat']) ||
			strtoupper(trim((string)$diamond['Cert'])) !== 'GIA') return $empty;
		$centerCarat = (float)$diamond['carat'];
		$minimum = max(0.01, $centerCarat * 0.10);
		$maximum = $centerCarat * 0.50;
		if ($maximum < $minimum) return $empty;
		$centerShape = strtoupper(trim((string)$diamond['shape']));
		$shapeCodes = array('ROUND'=>'B','PRINCESS'=>'PR','CUSHION'=>'C','RADIANT'=>'R','EMERALD'=>'E','PEAR'=>'P','OVAL'=>'O','ASSCHER'=>'AS','MARQUISE'=>'M','HEART'=>'H');
		$shapeChoices = array($centerShape);
		if (isset($shapeCodes[$centerShape])) $shapeChoices[] = $shapeCodes[$centerShape];
		$colors = range('D', 'Z');
		$clarities = array('FL','IF','VVS1','VVS2','VS1','VS2','SI1','SI2','SI3','I1','I2','I3');
		$colorIndex = array_search(strtoupper(trim((string)$diamond['color'])), $colors, true);
		$clarityIndex = array_search(strtoupper(trim((string)$diamond['clarity'])), $clarities, true);
		if ($colorIndex === false || $clarityIndex === false) return $empty;
		$sideColors = array_slice($colors, max(0, $colorIndex - 1), min(3, count($colors) - max(0, $colorIndex - 1)));
		$sideClarities = array_slice($clarities, max(0, $clarityIndex - 1), min(3, count($clarities) - max(0, $clarityIndex - 1)));
		$quoted = function ($values) { return implode(',', array_map(array($this->db, 'escape'), $values)); };
		$baseSql = 'SELECT * FROM '.config_item('table_perfix').'index builder WHERE %s'
			.' AND carat BETWEEN ? AND ? AND price > 0 AND lot != ? AND UPPER(TRIM(Cert)) = ?'
			.' AND UPPER(TRIM(color)) IN ('.$quoted($sideColors).') AND UPPER(TRIM(clarity)) IN ('.$quoted($sideClarities).')'
			.' ORDER BY ABS(carat - ?) ASC LIMIT 1000';
		$pairs = array();
		$centerShapeCondition = 'UPPER(TRIM(shape)) IN ('.$quoted(array_unique($shapeChoices)).')';
		// The previous builder could pair a center with a different side shape.
		// Prefer its own shape, then use matching side stones of another shape.
		foreach (array($centerShapeCondition, 'UPPER(TRIM(shape)) NOT IN ('.$quoted(array_unique($shapeChoices)).')') as $pass => $shapeCondition) {
			$sql = sprintf($baseSql, $shapeCondition);
			$candidates = $this->db->query($sql, array($minimum, $maximum, $diamond['lot'], 'GIA', $centerCarat * 0.275))->result_array();
			foreach ($candidates as $i => $first) {
				for ($j = $i + 1, $candidateCount = count($candidates); $j < $candidateCount; $j++) {
					$second = $candidates[$j];
					if (!$this->isValidThreeStoneSidePair($diamond, $first, $second, $pass === 1)) continue;
					$pairs[] = $first;
					$pairs[] = $second;
					if (count($pairs) >= 200) break 2;
				}
			}
			if ($pairs) break;
		}
		$offset = max(0, (int)$start);
		return array('result' => array_slice($pairs, $offset, 20), 'count' => count($pairs));
	}

	function isValidThreeStoneSidePair($center, $first, $second, $allowDifferentSideShape = false){
		if (empty($center) || empty($first) || empty($second)) return false;
		if (count(array_unique(array((string)$center['lot'], (string)$first['lot'], (string)$second['lot']))) !== 3) return false;
		$centerCarat = (float)$center['carat'];
		$sideCarat = (float)$first['carat'] + (float)$second['carat'];
		if ($centerCarat <= 0 || $sideCarat + 0.00001 < $centerCarat * 0.50 || $sideCarat - 0.00001 > $centerCarat * 0.60) return false;
		$shape = strtoupper(trim((string)$center['shape']));
		$shapeCodes = array('ROUND'=>'B','PRINCESS'=>'PR','CUSHION'=>'C','RADIANT'=>'R','EMERALD'=>'E','PEAR'=>'P','OVAL'=>'O','ASSCHER'=>'AS','MARQUISE'=>'M','HEART'=>'H');
		if (isset($shapeCodes[$shape])) $shape = $shapeCodes[$shape];
		$colors = range('D', 'Z');
		$clarities = array('FL','IF','VVS1','VVS2','VS1','VS2','SI1','SI2','SI3','I1','I2','I3');
		$centerColor = array_search(strtoupper(trim((string)$center['color'])), $colors, true);
		$centerClarity = array_search(strtoupper(trim((string)$center['clarity'])), $clarities, true);
		if ($centerColor === false || $centerClarity === false) return false;
		$matchedSideShape = null;
		foreach (array($first, $second) as $side) {
			$sideShape = strtoupper(trim((string)$side['shape']));
			if (isset($shapeCodes[$sideShape])) $sideShape = $shapeCodes[$sideShape];
			if ((!$allowDifferentSideShape && $sideShape !== $shape) ||
				($matchedSideShape !== null && $sideShape !== $matchedSideShape) ||
				strtoupper(trim((string)$side['Cert'])) !== 'GIA' ||
				strtoupper(trim((string)$center['Cert'])) !== 'GIA' || (float)$side['price'] <= 0) return false;
			$matchedSideShape = $sideShape;
			$sideColor = array_search(strtoupper(trim((string)$side['color'])), $colors, true);
			$sideClarity = array_search(strtoupper(trim((string)$side['clarity'])), $clarities, true);
			if ($sideColor === false || abs($sideColor - $centerColor) > 1 ||
				$sideClarity === false || abs($sideClarity - $centerClarity) > 1) return false;
		}
		$dimensions = array();
		foreach (array($first, $second) as $side) {
			$measure = isset($side['Meas']) ? (string)$side['Meas'] : '';
			if (preg_match_all('/[0-9]+(?:\.[0-9]+)?/', $measure, $matches) >= 3) {
				$dimensions[] = array((float)$matches[0][0], (float)$matches[0][1], (float)$matches[0][2]);
			} else {
				$dimensions[] = array(isset($side['length']) ? (float)$side['length'] : 0,
					isset($side['width']) ? (float)$side['width'] : 0, 0);
			}
			// Supplier records may reverse length and width for the same shape.
			if ($dimensions[count($dimensions) - 1][0] < $dimensions[count($dimensions) - 1][1]) {
				$index = count($dimensions) - 1;
				$tmp = $dimensions[$index][0];
				$dimensions[$index][0] = $dimensions[$index][1];
				$dimensions[$index][1] = $tmp;
			}
		}
		if ($dimensions[0][0] <= 0 || $dimensions[0][1] <= 0 || $dimensions[1][0] <= 0 || $dimensions[1][1] <= 0) return false;
		for ($i = 0; $i < 2; $i++) {
			if (abs($dimensions[0][$i] - $dimensions[1][$i]) > 0.10001) return false;
		}
		if ($dimensions[0][2] > 0 && $dimensions[1][2] > 0 && abs($dimensions[0][2] - $dimensions[1][2]) > 0.10001) return false;
		return true;
	}

		function sidestoneconditionNew($diamond, $incFlag = ''){
			/*if($diamond['carat'] >= 0.5 && $diamond['carat'] <= 0.69){$carat = 'carat >= 0.25 and carat <= 0.30';}
			elseif ($diamond['carat'] >= 0.70 && $diamond['carat'] <= 0.99){$carat = 'carat >= 0.31 and carat <= 0.40';}
			elseif ($diamond['carat'] >= 1 && $diamond['carat'] <= 1.50){$carat = 'carat >= 0.41 and carat <= 0.55';}
			elseif ($diamond['carat'] >= 1.51 && $diamond['carat'] <= 2){$carat = 'carat >= 0.56 and carat <= 0.75';}
			elseif ($diamond['carat'] >= 2 && $diamond['carat'] <= 3.50){$carat = 'carat >= 0.75 and carat <= 0.90';}			
			else $carat='carat >= 0.50 and carat <= 3.50';*/

			/*if($diamond['carat'] >= 0.50 && $diamond['carat'] <= 0.69 ){$carat = 'carat >= 0.25 and carat <= 0.30';}
			elseif ($diamond['carat'] >= 0.70 && $diamond['carat'] <= 0.99){$carat = 'carat >= 0.30 and carat <= 0.50';}
			elseif ($diamond['carat'] >= 1 && $diamond['carat'] <= 1.50){$carat = 'carat >= 0.45 and carat <= 0.60';}
			elseif ($diamond['carat'] >= 1.51 && $diamond['carat'] <= 2){$carat = 'carat >= 0.60 and carat <= 1';}
			elseif ($diamond['carat'] >= 2 && $diamond['carat'] <= 3.50){$carat = 'carat >= 0.75 and carat <= 1.50';}			
			else $carat='carat >= 0.50 and carat <= 3.50';*/
			//PRINT_R($diamond);
			if($diamond['carat']) {
				$range  = floatval($diamond['carat'] /4);
				$carat = 'carat >= 0.00 and carat <= '.$range;
			}
			if($incFlag !='') {
				$range  = floatval($diamond['carat'] * 0.40);
				$carat = 'carat >= 0.00 and carat <= '.$range;
			}
			$colorary = array(
							'D' => "color in ('D','E')",
							'E' => "color in ('D','E','F')",
							'F' => "color in ('E','F','G')",
							'G' => "color in ('F','G','H')",
							'H' => "color in ('G','H','I')",
							'I' => "color in ('H','I','J')",
							'J' => "color in ('I','J','K')",
							'K' => "color in ('J','K','L')",
							'L' => "color in ('K','L','M')",
							'M' => "color in ('L','M','N')",
							'N' => "color in ('M','N','O')",
							'O' => "color in ('N','O','P')",
							'P' => "color in ('O','P','Q')",
							'Q' => "color in ('P','Q','R')",
							'R' => "color in ('Q','R','S')",
							'S' => "color in ('R','S','T')",
							'T' => "color in ('S','T','U')",
							'U' => "color in ('T','U','V')",
							'V' => "color in ('U','V','W')",
							'W' => "color in ('V','W','X')",
							'X' => "color in ('W','X','Y')",
							'Y' => "color in ('X','Y','Z')",
							'Z' => "color in ('Y','Z')"
						);
			$color = $colorary[$diamond['color']];
						
			$clarityary = array(
								'IF' 	=> "clarity in ('IF','VVS1')",
								'VVS1' 	=> "clarity in ('IF','VVS1','VVS2')",
								'VVS2' 	=> "clarity in ('VVS1','VVS2','VS1')",
								'VS1' 	=> "clarity in ('VVS2','VS1','VS2')",
								'VS2' 	=> "clarity in ('VS1','VS2','SI1')",
								'SI1' 	=> "clarity in ('VS2','SI1','SI2')",
								'SI2' 	=> "clarity in ('SI1','SI2','SI3')",
								'SI3' 	=> "clarity in ('SI2','SI3','I1')",
								'I1' 	=> "clarity in ('SI3','I1','I2')",
								'I2' 	=> "clarity in ('I1','I2','I3')",
								'I3' 	=> "clarity in ('I2','I3')"
							);
			 $clarity = $clarityary[$diamond['clarity']];
			 if(sizeof($clarity)==0) $clarity = " 1=1"; 
			
			if($diamond['Cert'] != '')
			{
			  $certificate = " Cert = '".$diamond['Cert']."' ";
			}
			
			$lower_depth = (((100-3)/100) * $diamond['Depth']);		

			$upper_depth = (((100+3)/100) * $diamond['Depth']);	

			$depth = " Depth >= '".$lower_depth."' and Depth <='".$upper_depth."' ";

			$lower_table = (((100-3)/100) * $diamond['TablePercent']);		

			$upper_table = (((100+3)/100) * $diamond['TablePercent']);	

			$tablePercent =  " TablePercent >= '".$lower_table."' and TablePercent <='".$upper_table."' ";

			$length = $diamond['length'];
			$lower_length = $length - 0.10;	
			$upper_length = $length + 0.10;	
			$length_cond = " length >= '".$lower_length."' and length <='".$upper_length."' ";
			$width = $diamond['width'];
			$lower_width = $width - 0.10;	
			$upper_width = $width + 0.10;
			$width_cond = " width >= '".$lower_width."' and width <='".$upper_width."' ";
			
			$condition='';



			if($carat!='' && isset($carat)) 
			{
			  $condition.=  $carat .' and ';
			}
			if($color!='')
			{
			  $condition.=$color.' and ';
			}
			if($certificate!='')
			{
			  $condition.=$certificate.' and ';
			}

			if($tablePercent!='')
			{
			  $condition.=$tablePercent.' and ';
			}

			if($depth!=''){
				$condition.=$depth.' and ';
			}

			$condition.=$clarity;

			return  $condition;
	}

	function getWeddingbandsData($table_name, $where, $wherein1, $wherein2, $wherein3, $limit,$offset,$order,$field){
		$sql = "SELECT *, ud.id ring_id, ur.priceRetail FROM dev_us AS ud LEFT JOIN dev_us_prices AS ur ON ud.`name` = ur.productId WHERE 1 = 1";
		foreach($where as $key=>$value){
			$sql .= ' AND '.$key.' "'.$value.'"';
		}
		if(empty($wherein1) && empty($wherein2) && empty($wherein3)){

		}else{
			$sql .= ' AND (';
			if(!empty($wherein1)){
				$sql .= ' OR ud.catid IN (\''.implode("','",$wherein1).'\')';
			}
			if(!empty($wherein2)){
				$sql .= ' OR ud.supplied_stones_shape IN (\''.implode("','",$wherein2).'\')';
			}
			if(!empty($wherein3)){
				$sql .= ' OR ur.matalType IN (\''.implode("','",$wherein3).'\')';
			}
			$sql .= ')';
		}
		//$sql .= " AND ud.catid IN (86,204,335,336,337,338,339,340,341,342,343)";
		//$sql .= ' GROUP BY ur.productId';
		$sql .= ' ORDER BY '.$order.' '.$field.'';
		$sql .= ' LIMIT '.$offset.','.$limit.'';
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);

		return $results = $result->result_array();
	}

	function countWeddingbands($where, $wherein1, $wherein2, $table_name, $field){
		$sql = "SELECT DISTINCT(".$field.") FROM dev_us AS ud WHERE 1 = 1";
        foreach($where as $key=>$value){
			$sql .= ' AND '.$key.' "'.$value.'"';
		}
		if(!empty($wherein1) || !empty($wherein2) || !empty($wherein3)){
			$sql .= ' AND (';
			if(!empty($wherein1)){
				$sql .= ' OR ud.catid IN (\''.implode("','",$wherein1).'\')';
			}
			if(!empty($wherein2)){
				$sql .= ' OR ud.supplied_stones_shape IN (\''.implode("','",$wherein2).'\')';
			}
			$sql .= ')';
		}
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);
		return $result->num_rows();
	}

	function getengagedringData($table_name, $where, $wherein1, $wherein2, $wherein3, $wherein4, $limit, $offset, $order, $field){
		$sql = 'SELECT * FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' "'.$value.'"';
			}else{
				$sql .= ' AND '.$key.' "'.$value.'"';
			}
			$i++;
		}
		if(empty($wherein1) && empty($wherein2) && empty($wherein3) && empty($wherein4)){
			$sql .= ' AND name NOT LIKE "%Band%" AND status = 1 ';
		}else{
			$sql .= ' AND name NOT LIKE "%Band%" AND status = 1';
			if(!empty($wherein1)){
				$sql .= ' AND category IN (\''.implode("','",$wherein1).'\')';
			}
			if(!empty($wherein2)){
				$sql .= ' AND stone_shape IN (\''.implode("','",$wherein2).'\')';
			}
			if(!empty($wherein3)){
				$sql .= ' AND metal IN (\''.implode("','",$wherein3).'\')';
			}
			if(!empty($wherein4)){
				$sql .= ' AND setting_style IN (\''.implode("','",$wherein4).'\')';
			}
		}
		
		if ($limit <= 0) {
            $limit = 72;
        }
		
		$sql .= ' ORDER BY '.$order.' '.$field.'';
		$sql .= ' LIMIT '.$offset.','.$limit.'';
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);
		return $results = $result->result_array();
	}
	
	
	function getengagedringData1($table_name, $where, $wherein1, $wherein2, $wherein3, $wherein4,$cat_name, $limit, $offset, $order, $field){
		$sql = 'SELECT * FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' "'.$value.'"';
			}else{
				$sql .= ' AND '.$key.' "'.$value.'"';
			}
			$i++;
		}
		
		if(empty($wherein1) && empty($wherein2) && empty($wherein3) && empty($wherein4)){
			//$sql .= ' AND name NOT LIKE "%Band%" AND status = 1 ';
		}else{
			//$sql .= ' AND name NOT LIKE "%Band%" AND status = 1';
			if(!empty($wherein1)){
				$sql .= ' AND category IN (\''.implode("','",$wherein1).'\')';
			}

            if (!empty($wherein2)) {
                $like_shape = [];
                foreach ($wherein2 as $val) {
                    $like_shape[] = "stone_shape LIKE '%" . $this->db->escape_str($val) . "%'";
                }
                $sql .= ' AND (' . implode(' OR ', $like_shape) . ')';
            }
        
            // metal_type_color - pakai LIKE
            if (!empty($wherein3)) {
                $like_metal = [];
                foreach ($wherein3 as $val) {
                    $like_metal[] = "metal_type_color LIKE '%" . $this->db->escape_str($val) . "%'";
                }
                $sql .= ' AND (' . implode(' OR ', $like_metal) . ')';
            }
            
            // name - pakai LIKE
            if (!empty($wherein4)) {
                $like_name = [];
                $mm_values = [];
            
                foreach ($wherein4 as $val) {
                    if (preg_match('/^([\d\.]+)mm$/i', trim($val), $match)) {
                        $mm_val = floatval($match[1]);
                        $mm_values[] = $mm_val;
                    } else {
                        $like = "name LIKE '%" . $this->db->escape_str($val) . "%'";
                        $like_name[] = $like;
                    }
                }
                
                if (!empty($mm_values)) {
                    $filter_by_length_min = min($mm_values);
                    $filter_by_length_max = max($mm_values);
                
                    if ($filter_by_length_min > $filter_by_length_max) {
                        return []; // atau abaikan filter
                    }
                }
            
                if (!empty($like_name)) {
                    $sql .= ' AND (' . implode(' OR ', $like_name) . ')';
                }
            }
			
// 			if(!empty($cat_name)){
// 				$sql .= ' AND category LIKE "%"'.$cat_name.'"%"';
// 			}
		}
		
		if(!empty($cat_name)){
				$sql .= ' AND category LIKE "%'.$cat_name.'%"';
			}
        $sql .= ' ORDER BY '.$order.' '.$field.'';
        $sql .= ' LIMIT '.$offset.','.$limit.'';
        
        // Optional: rapikan query
        $qfinal = str_replace("AND ( OR","AND (",$sql);
        
        // Jalankan query
        $result = $this->db->query($qfinal);
        $results = $result->result_array();

        if (!empty($mm_values)) {
            $results = array_filter($results, function($row) use ($filter_by_length_min, $filter_by_length_max) {
                if (preg_match('/([\d\.]+)\s*mm/i', $row['name'], $matches)) {
                    $val = floatval($matches[1]);
                    return $val >= $filter_by_length_min && $val <= $filter_by_length_max;
                }
                return false;
            });
        
            $results = array_values($results);
        }
        
        return $results;
	}


	function getovernightData($table_name, $where, $wherein1, $wherein2, $wherein3, $wherein4, $limit, $offset, $order, $field){
	/*	$sql = 'SELECT * FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' "'.$value.'"';
			}else{
				$sql .= ' AND '.$key.' "'.$value.'"';
			}
			$i++;
		}
		if(empty($wherein1) && empty($wherein2) && empty($wherein3) && empty($wherein4)){
			$sql .= ' AND name NOT LIKE "%Band%" AND status = 1 ';
		}else{
			$sql .= ' AND name NOT LIKE "%Band%" AND status = 1';
			if(!empty($wherein1)){
				$sql .= ' AND category IN (\''.implode("','",$wherein1).'\')';
			}
			if(!empty($wherein2)){
				$sql .= ' AND stone_shape IN (\''.implode("','",$wherein2).'\')';
			}
			if(!empty($wherein3)){
				$sql .= ' AND metal IN (\''.implode("','",$wherein3).'\')';
			}
			if(!empty($wherein4)){
				$sql .= ' AND setting_style IN (\''.implode("','",$wherein4).'\')';
			}
		}*/
		
		$sql = 'SELECT * FROM '.$table_name;
		//$sql .= ' ORDER BY '.$order.' '.$field.'';
		//$sql .= ' LIMIT '.$offset.','.$limit.'';
		//$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($sql);
		return $results = $result->result_array();
	}
	
	
	function countengagedring($where, $wherein1, $wherein2, $wherein3, $wherein4, $table_name, $field){
		$sql = 'SELECT DISTINCT('.$field.' ) FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' "'.$value.'"';
			}else{
				$sql .= ' AND '.$key.' "'.$value.'"';
			}
			$i++;
		}
		if(empty($wherein1) && empty($wherein2) && empty($wherein3) && empty($wherein4)){
			$sql .= ' AND name NOT LIKE "%Band%" AND status = 1 ';
		}else{
			$sql .= ' AND name NOT LIKE "%Band%" AND status = 1 ';
			if(!empty($wherein1)){
				$sql .= ' AND category IN (\''.implode("','",$wherein1).'\')';
			}
			if(!empty($wherein2)){
				$sql .= ' AND stone_shape IN (\''.implode("','",$wherein2).'\')';
			}
			if(!empty($wherein3)){
				$sql .= ' AND metal IN (\''.implode("','",$wherein3).'\')';
			}
			if(!empty($wherein4)){
				$sql .= ' AND setting_style IN (\''.implode("','",$wherein4).'\')';
			}
		}
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);
		return $result->num_rows();
	}
	
	
	function countengagedring1($where, $wherein1, $wherein2, $wherein3, $wherein4,$cat_name, $table_name, $field){
		$sql = 'SELECT DISTINCT('.$field.' ) FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' "'.$value.'"';
			}else{
				$sql .= ' AND '.$key.' "'.$value.'"';
			}
			$i++;
		}
		if(empty($wherein1) && empty($wherein2) && empty($wherein3) && empty($wherein4)){
			//$sql .= ' AND name NOT LIKE "%Band%" AND status = 1 ';
		}else{
			//$sql .= ' AND name NOT LIKE "%Band%" AND status = 1 ';
			if(!empty($wherein1)){
				$sql .= ' AND category IN (\''.implode("','",$wherein1).'\')';
			}
        	if(!empty($wherein1)){
				$sql .= ' AND category IN (\''.implode("','",$wherein1).'\')';
			}

            if (!empty($wherein2)) {
                $like_shape = [];
                foreach ($wherein2 as $val) {
                    $like_shape[] = "stone_shape LIKE '%" . $this->db->escape_str($val) . "%'";
                }
                $sql .= ' AND (' . implode(' OR ', $like_shape) . ')';
            }
        
            // metal_type_color - pakai LIKE
            if (!empty($wherein3)) {
                $like_metal = [];
                foreach ($wherein3 as $val) {
                    $like_metal[] = "metal_type_color LIKE '%" . $this->db->escape_str($val) . "%'";
                }
                $sql .= ' AND (' . implode(' OR ', $like_metal) . ')';
            }
            
            // name - pakai LIKE
            if (!empty($wherein4)) {
                $like_name = [];
                foreach ($wherein4 as $val) {
                    $like_name[] = "name LIKE '%" . $this->db->escape_str($val) . "%'";
                }
                $sql .= ' AND (' . implode(' OR ', $like_name) . ')';
            }
// 			if(!empty($cat_name)){
// 				$sql .= ' AND category LIKE "%"'.$cat_name.'"%"';
// 			}
		}
		
		if(!empty($cat_name)){
				$sql .= ' AND category LIKE "%'.$cat_name.'%"';
		}
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);
		return $result->num_rows();
	}

	function getengagedringDataStyle($table_name, $where, $wherein1, $wherein2, $wherein3, $wherein4, $limit, $offset, $order, $field){
		$sql = 'SELECT * FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' "'.$value.'"';
			}else{
				$sql .= ' AND '.$key.' "'.$value.'"';
			}
			$i++;
		}
		if(empty($wherein1) && empty($wherein2) && empty($wherein3) && empty($wherein4)){
			$sql .= ' AND price != 0.00 AND MerchandisingCategory4 NOT LIKE "Engagement Rings" AND name NOT LIKE "%Moissanite%" AND name NOT LIKE "%Lab-Grown%" AND name NOT LIKE "%Cubic Zirconia%" AND status = 0 ';
		}else{
			$sql .= ' AND price != 0.00 AND MerchandisingCategory4 NOT LIKE "Engagement Rings" AND name NOT LIKE "%Moissanite%" AND name NOT LIKE "%Lab-Grown%" AND name NOT LIKE "%Cubic Zirconia%" AND status = 0 ';
			if(!empty($wherein1)){
				$sql .= ' AND category IN (\''.implode("','",$wherein1).'\')';
			}
			if(!empty($wherein2)){
				$sql .= ' AND stone_shape IN (\''.implode("','",$wherein2).'\')';
			}
			if(!empty($wherein3)){
				$sql .= ' AND metal IN (\''.implode("','",$wherein3).'\')';
			}
			if(!empty($wherein4)){
				$sql .= ' AND setting_style IN (\''.implode("','",$wherein4).'\')';
			}
		}
		$sql .= ' ORDER BY '.$order.' '.$field.'';
		$sql .= ' LIMIT '.$offset.','.$limit.'';
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);
		return $results = $result->result_array();
	}

	function countengagedringStyle($where, $wherein1, $wherein2, $wherein3, $wherein4, $table_name, $field){
		$sql = 'SELECT DISTINCT('.$field.' ) FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' "'.$value.'"';
			}else{
				$sql .= ' AND '.$key.' "'.$value.'"';
			}
			$i++;
		}
		if(empty($wherein1) && empty($wherein2) && empty($wherein3) && empty($wherein4)){
			$sql .= ' AND price != 0.00 AND MerchandisingCategory4 NOT LIKE "Engagement Rings" AND name NOT LIKE "%Moissanite%" AND name NOT LIKE "%Lab-Grown%" AND name NOT LIKE "%Cubic Zirconia%" AND status = 0 ';
		}else{
			$sql .= ' AND price != 0.00 AND MerchandisingCategory4 NOT LIKE "Engagement Rings" AND name NOT LIKE "%Moissanite%" AND name NOT LIKE "%Lab-Grown%" AND name NOT LIKE "%Cubic Zirconia%" AND status = 0 ';
			if(!empty($wherein1)){
				$sql .= ' AND category IN (\''.implode("','",$wherein1).'\')';
			}
			if(!empty($wherein2)){
				$sql .= ' AND stone_shape IN (\''.implode("','",$wherein2).'\')';
			}
			if(!empty($wherein3)){
				$sql .= ' AND metal IN (\''.implode("','",$wherein3).'\')';
			}
			if(!empty($wherein4)){
				$sql .= ' AND setting_style IN (\''.implode("','",$wherein4).'\')';
			}
		}
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);
		return $result->num_rows();
	}

	function getCarolfinejewelarData($table_name, $where, $wherein1, $wherein2, $wherein3, $wherein4, $wherein5, $limit, $offset, $sort, $sortby){
		$sql = 'SELECT * FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' "'.$value.'"';
			}else{
				$sql .= ' AND '.$key.' "'.$value.'"';
			}
			$i++;
		}
		if(empty($wherein1) && empty($wherein2) && empty($wherein3) && empty($wherein4)){
			$sql .= ' AND stock_real_number != \'\' ';
		}else{
			$sql .= ' AND stock_real_number != \'\' AND (';
			if(!empty($wherein1)){
				$sql .= ' OR category IN (\''.implode("','",$wherein1).'\')';
			}
			if(!empty($wherein2)){
				$sql .= ' OR carat_weight IN (\''.implode("','",$wherein2).'\')';
			}
			if(!empty($wherein3)){
				$sql .= ' OR shape IN (\''.implode("','",$wherein3).'\')';
			}
			if(!empty($wherein4)){
				$sql .= ' OR center_stone_sizes IN (\''.implode("','",$wherein4).'\')';
			}
			$sql .= ')';
		}
		if(!empty($wherein5)){
			$sql .= ' AND subcategory IN (\''.implode("','",$wherein5).'\')';
		}
		$sql .= ' AND is_carol = 1';
		$sql .= ' ORDER BY '.$sort.' '.$sortby.'';
		$sql .= ' LIMIT '.$offset.','.$limit.'';
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);
		return $results = $result->result_array();
	}

	function countCarolfinejewelar($where, $wherein1, $wherein2, $wherein3, $wherein4, $wherein5, $table_name){
		$sql = 'SELECT DISTINCT(stock_number) FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' "'.$value.'"';
			}else{
				$sql .= ' AND '.$key.' "'.$value.'"';
			}
			$i++;
		}
		if(empty($wherein1) && empty($wherein2) && empty($wherein3)){
			$sql .= ' AND stock_real_number != \'\' ';
		}else{
			$sql .= ' AND stock_real_number != \'\' AND (';
			if(!empty($wherein1)){
				$sql .= ' OR category IN (\''.implode("','",$wherein1).'\')';
			}
			if(!empty($wherein2)){
				$sql .= ' OR carat_weight IN (\''.implode("','",$wherein2).'\')';
			}
			if(!empty($wherein3)){
				$sql .= ' OR shape IN (\''.implode("','",$wherein3).'\')';
			}
			if(!empty($wherein4)){
				$sql .= ' OR center_stone_sizes IN (\''.implode("','",$wherein4).'\')';
			}
			$sql .= ')';
		}
		if(!empty($wherein5)){
			$sql .= ' AND subcategory IN (\''.implode("','",$wherein5).'\')';
		}
		$sql .= ' AND is_carol = 1';
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);
		return $result->num_rows();
	}

	function getOneiljewelarData($table_name, $where, $wherein1, $wherein2, $wherein3, $wherein4, $wherein5, $limit, $offset,  $sort, $sortby){
		$sql = 'SELECT * FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' "'.$value.'"';
			}else{
				$sql .= ' AND '.$key.' "'.$value.'"';
			}
			$i++;
		}
		if(empty($wherein1) && empty($wherein2) && empty($wherein3) && empty($wherein4)){
			$sql .= ' AND stock_real_number != \'\' ';
		}else{
			$sql .= ' AND stock_real_number != \'\' AND (';
			if(!empty($wherein1)){
				$sql .= ' OR category IN (\''.implode("','",$wherein1).'\')';
			}
			if(!empty($wherein2)){
				$sql .= ' OR carat_weight IN (\''.implode("','",$wherein2).'\')';
			}
			if(!empty($wherein3)){
				$sql .= ' OR shape IN (\''.implode("','",$wherein3).'\')';
			}
			if(!empty($wherein4)){
				$sql .= ' OR center_stone_sizes IN (\''.implode("','",$wherein4).'\')';
			}
			$sql .= ')';
		}
		if(!empty($wherein5)){
			$sql .= ' AND subcategory IN (\''.implode("','",$wherein5).'\')';
		}
		$sql .= ' AND is_oneil = 1';
		$sql .= ' ORDER BY '.$sort.' '.$sortby.'';
		$sql .= ' LIMIT '.$offset.','.$limit.'';
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);
		return $results = $result->result_array();
	}

	function countOneiljewelar($where, $wherein1, $wherein2, $wherein3, $wherein4, $wherein5, $table_name){
		$sql = 'SELECT DISTINCT(stock_number) FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' "'.$value.'"';
			}else{
				$sql .= ' AND '.$key.' "'.$value.'"';
			}
			$i++;
		}
		if(empty($wherein1) && empty($wherein2) && empty($wherein3)){
			$sql .= ' AND stock_real_number != \'\' ';
		}else{
			$sql .= ' AND stock_real_number != \'\' AND (';
			if(!empty($wherein1)){
				$sql .= ' OR category IN (\''.implode("','",$wherein1).'\')';
			}
			if(!empty($wherein2)){
				$sql .= ' OR carat_weight IN (\''.implode("','",$wherein2).'\')';
			}
			if(!empty($wherein3)){
				$sql .= ' OR shape IN (\''.implode("','",$wherein3).'\')';
			}
			if(!empty($wherein4)){
				$sql .= ' OR center_stone_sizes IN (\''.implode("','",$wherein4).'\')';
			}
			$sql .= ')';
		}
		if(!empty($wherein5)){
			$sql .= ' AND subcategory IN (\''.implode("','",$wherein5).'\')';
		}
		$sql .= ' AND is_oneil = 1';
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);
		return $result->num_rows();
	}

	function getfinejewelarData($table_name, $where, $wherein1, $wherein2, $wherein3, $limit, $offset, $sort, $sortby){
		$sql = 'SELECT * FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' "'.$value.'"';
			}else{
				$sql .= ' AND '.$key.' "'.$value.'"';
			}
			$i++;
		}
		if(empty($wherein1) && empty($wherein2) && empty($wherein3)){
			$sql .= ' AND stock_real_number != \'\' ';
		}else{
			$sql .= ' AND stock_real_number != \'\'';
			if(!empty($wherein1)){
				$sql .= ' AND category IN (\''.implode("','",$wherein1).'\')';
			}
			if(!empty($wherein2)){
				$sql .= ' AND shape IN (\''.implode("','",$wherein2).'\')';
			}
			if(!empty($wherein3)){
				$sql .= ' AND metal_type IN (\''.implode("','",$wherein3).'\')';
			}
		}
		$sql .= ' AND is_stuller > 0';
		$sql .= ' ORDER BY '.$sort.' '.$sortby.'';
		$sql .= ' LIMIT '.$offset.','.$limit.'';
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);
		return $results = $result->result_array();
	}
	
	function getfinejewelarData1($table_name, $where, $wherein1, $wherein2, $wherein3, $limit, $offset, $sort, $sortby){
		$sql = 'SELECT * FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' "'.$value.'"';
			}else{
				$sql .= ' AND '.$key.' "'.$value.'"';
			}
			$i++;
		}
		if(empty($wherein1) && empty($wherein2) && empty($wherein3)){
			//$sql .= ' AND stock_real_number != \'\' ';
		}else{
			//$sql .= ' AND stock_real_number != \'\'';
			if(!empty($wherein1)){
				$sql .= ' AND category IN (\''.implode("','",$wherein1).'\')';
			}
			if(!empty($wherein2)){
			    foreach($wherein2 as $key=>$value){
			        $sql .= ' OR shape LIKE "%'.$value.'%"';
			    }
				//$sql .= ' AND shape IN (\''.implode("','",$wherein2).'\')';
			}
			if(!empty($wherein3)){
			    foreach($wherein3 as $key=>$value){
			        if($key == 0){
			            $sql .= ' AND ItemTitle LIKE "%'.$value.'%"';
			        }else{
			            $sql .= ' OR ItemTitle LIKE "%'.$value.'%"';
			        }
			    }
				//$sql .= ' AND metal_type IN (\''.implode("','",$wherein3).'\')';
			}
		}
		//$sql .= ' AND is_stuller > 0';
		$sql .= ' ORDER BY '.$sort.' '.$sortby.'';
		$sql .= ' LIMIT '.$offset.','.$limit.'';
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);
		return $results = $result->result_array();
	}
	
	function getfinejewelarData2($table_name, $where, $wherein1, $wherein2, $wherein3, $limit, $offset, $sort, $sortby){
		$sql = 'SELECT * FROM '.$table_name.' WHERE 1=1 ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' "'.$value.'"';
			}else{
				$sql .= ' AND '.$key.' "'.$value.'"';
			}
			$i++;
		}
		if(empty($wherein1) && empty($wherein2) && empty($wherein3)){
			//$sql .= ' AND stock_real_number != \'\' ';
		}else{
			//$sql .= ' AND stock_real_number != \'\'';
			if(!empty($wherein1)){
			    foreach($wherein1 as $key=>$value){
			        if($key == 0){
			            $sql .= ' AND 	categoryvalue LIKE "%'.$value.'%"';
			        }
			        else{
			            $sql .= ' OR categoryvalue LIKE "%'.$value.'%"';
			        }
			    }
				//$sql .= ' AND category IN (\''.implode("','",$wherein1).'\')';
			}
			if(!empty($wherein2)){
			    foreach($wherein2 as $key=>$value){
			        if($key == 0){
			            $sql .= ' AND GemstoneShape1 LIKE "%'.$value.'%"';
			        }
			        else{
			            $sql .= ' OR GemstoneShape1 LIKE "%'.$value.'%"';
			        }
			    }
				//$sql .= ' AND shape IN (\''.implode("','",$wherein2).'\')';
			}
			if(!empty($wherein3)){
			    
			    foreach($wherein3 as $key=>$value){
			        if($key == 0){
			            $sql .= ' AND metaltypecolor LIKE "%'.$value.'%"';
			        }else{
			            $sql .= ' OR metaltypecolor LIKE "%'.$value.'%"';
			        }
			    }
				//$sql .= ' AND metal_type IN (\''.implode("','",$wherein3).'\')';
			}
		}
		//$sql .= ' AND is_stuller > 0';
		$sql .= ' ORDER BY '.$sort.' '.$sortby.'';
		$sql .= ' LIMIT '.$offset.','.$limit.'';
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);
		return $results = $result->result_array();
	}

	function countfinejewelar($where, $wherein1, $wherein2, $wherein3, $table_name){
		$sql = 'SELECT DISTINCT(stock_number) FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' "'.$value.'"';
			}else{
				$sql .= ' AND '.$key.' "'.$value.'"';
			}
			$i++;
		}
		if(empty($wherein1) && empty($wherein2) && empty($wherein3)){
			$sql .= ' AND stock_real_number != \'\' ';
		}else{
			$sql .= ' AND stock_real_number != \'\'';
			if(!empty($wherein1)){
				$sql .= ' AND category IN (\''.implode("','",$wherein1).'\')';
			}
			if(!empty($wherein2)){
				$sql .= ' AND shape IN (\''.implode("','",$wherein2).'\')';
			}
			if(!empty($wherein3)){
				$sql .= ' AND metal_type IN (\''.implode("','",$wherein3).'\')';
			}
		}
		$sql .= ' AND is_stuller > 0';
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);
		return $result->num_rows();
	}
	
	
	function countfinejewelar1($where, $wherein1, $wherein2, $wherein3, $table_name){
		$sql = 'SELECT DISTINCT(StockNo) FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' "'.$value.'"';
			}else{
				$sql .= ' AND '.$key.' "'.$value.'"';
			}
			$i++;
		}
		if(empty($wherein1) && empty($wherein2) && empty($wherein3)){
			//$sql .= ' AND stock_real_number != \'\' ';
		}else{
			//$sql .= ' AND stock_real_number != \'\'';
			if(!empty($wherein1)){
				$sql .= ' AND category IN (\''.implode("','",$wherein1).'\')';
			}
			if(!empty($wherein2)){
			    foreach($wherein2 as $key=>$value){
			        if($key == 0){
			            $sql .= ' AND shape LIKE "%'.$value.'%"';
			        }
			        else{
			            $sql .= ' OR shape LIKE "%'.$value.'%"';
			        }
			    }
				//$sql .= ' AND shape IN (\''.implode("','",$wherein2).'\')';
			}
			if(!empty($wherein3)){
			    foreach($wherein3 as $key=>$value){
			        if($key == 0){
			            $sql .= ' AND ItemTitle LIKE "%'.$value.'%"';
			        }else{
			            $sql .= ' OR ItemTitle LIKE "%'.$value.'%"';
			        }
			    }
				//$sql .= ' AND metal_type IN (\''.implode("','",$wherein3).'\')';
			}
		}
		//$sql .= ' AND is_stuller > 0';
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);
		return $result->num_rows();
	}
	
	
	function countfinejewelar2($where, $wherein1, $wherein2, $wherein3, $table_name){
		$sql = 'SELECT DISTINCT(sku) FROM '.$table_name.' WHERE 1=1';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' "'.$value.'"';
			}else{
				$sql .= ' AND '.$key.' "'.$value.'"';
			}
			$i++;
		}
		if(empty($wherein1) && empty($wherein2) && empty($wherein3)){
			//$sql .= ' AND stock_real_number != \'\' ';
		}else{
			//$sql .= ' AND stock_real_number != \'\'';
			if(!empty($wherein1)){
			    foreach($wherein1 as $key=>$value){
			        if($key == 0){
			            $sql .= ' AND 	categoryvalue LIKE "%'.$value.'%"';
			        }
			        else{
			            $sql .= ' OR categoryvalue LIKE "%'.$value.'%"';
			        }
			    }
				//$sql .= ' AND category IN (\''.implode("','",$wherein1).'\')';
			}
			if(!empty($wherein2)){
			    foreach($wherein2 as $key=>$value){
			        if($key == 0){
			            $sql .= ' AND GemstoneShape1 LIKE "%'.$value.'%"';
			        }
			        else{
			            $sql .= ' OR GemstoneShape1 LIKE "%'.$value.'%"';
			        }
			    }
				//$sql .= ' AND shape IN (\''.implode("','",$wherein2).'\')';
			}
			if(!empty($wherein3)){
			    foreach($wherein3 as $key=>$value){
			        if($key == 0){
			            $sql .= ' AND metaltypecolor LIKE "%'.$value.'%"';
			        }else{
			            $sql .= ' OR metaltypecolor LIKE "%'.$value.'%"';
			        }
			    }
				//$sql .= ' AND metal_type IN (\''.implode("','",$wherein3).'\')';
			}
		}
		//$sql .= ' AND is_stuller > 0';
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);
		return $result->num_rows();
	}

	function getCannonfinejewelarData($table_name, $where, $wherein1, $wherein2, $wherein3, $wherein4, $wherein5, $limit, $offset, $sort, $sortby){
		$sql = 'SELECT * FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' "'.$value.'"';
			}else{
				$sql .= ' AND '.$key.' "'.$value.'"';
			}
			$i++;
		}
		if(empty($wherein1) && empty($wherein2) && empty($wherein3) && empty($wherein4)){
			$sql .= ' AND stock_real_number != \'\' ';
		}else{
			$sql .= ' AND stock_real_number != \'\' AND (';
			if(!empty($wherein1)){
				$sql .= ' OR category IN (\''.implode("','",$wherein1).'\')';
			}
			if(!empty($wherein2)){
				$sql .= ' OR carat_weight IN (\''.implode("','",$wherein2).'\')';
			}
			if(!empty($wherein3)){
				$sql .= ' OR shape IN (\''.implode("','",$wherein3).'\')';
			}
			if(!empty($wherein4)){
				$sql .= ' OR center_stone_sizes IN (\''.implode("','",$wherein4).'\')';
			}
			$sql .= ')';
		}
		if(!empty($wherein5)){
			$sql .= ' AND subcategory IN (\''.implode("','",$wherein5).'\')';
		}
		$sql .= ' AND is_carol = 0 AND is_oneil = 0 AND is_stuller = 0';
		$sql .= ' ORDER BY '.$sort.' '.$sortby.'';
		$sql .= ' LIMIT '.$offset.','.$limit.'';
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);
		return $results = $result->result_array();
	}

	function countCannonfinejewelar($where, $wherein1, $wherein2, $wherein3, $wherein4, $wherein5, $table_name){
		$sql = 'SELECT DISTINCT(stock_number) FROM '.$table_name.' WHERE ';
		$i = 0;
		foreach($where as $key=>$value){
			if($i == 0){
				$sql .= $key.' "'.$value.'"';
			}else{
				$sql .= ' AND '.$key.' "'.$value.'"';
			}
			$i++;
		}
		if(empty($wherein1) && empty($wherein2) && empty($wherein3)){
			$sql .= ' AND stock_real_number != \'\' ';
		}else{
			$sql .= ' AND stock_real_number != \'\' AND (';
			if(!empty($wherein1)){
				$sql .= ' OR category IN (\''.implode("','",$wherein1).'\')';
			}
			if(!empty($wherein2)){
				$sql .= ' OR carat_weight IN (\''.implode("','",$wherein2).'\')';
			}
			if(!empty($wherein3)){
				$sql .= ' OR shape IN (\''.implode("','",$wherein3).'\')';
			}
			if(!empty($wherein4)){
				$sql .= ' OR center_stone_sizes IN (\''.implode("','",$wherein4).'\')';
			}
			$sql .= ')';
		}
		if(!empty($wherein5)){
			$sql .= ' AND subcategory IN (\''.implode("','",$wherein5).'\')';
		}
		$sql .= ' AND is_carol = 0 AND is_oneil = 0 AND is_stuller = 0';
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);
		return $result->num_rows();
	}

	function getengRingData($table_name){
		$this->db->select('*');
		$this->db->from($table_name);
		$this->db->group_by('style');
		$query = $this->db->get();

	    return $query->result();
	}

	function getengRingData2($table_name){
		$this->db->select('id,style,variation,retail_pricing,metal_type,metal_color,finish_level,diamond_quality,category,sub_category_1,sub_category_2');
		$this->db->from($table_name);
		$this->db->order_by('id', 'ASC');
		$query = $this->db->get();

	    return $query->result();
	}

	function getuniqueengRingData($table_name){
		$this->db->select('*');
		$this->db->from($table_name);
		$this->db->where('main_catid IN (8,9,39,40,52,179)');
		$query = $this->db->get();

	    return $query->result();
	}

	function getuniqueCatData($catid,$subcatid){
		$this->db->select('catname');
		$this->db->from('dev_us_catagories');
		$this->db->where('id', $subcatid);
		$this->db->where('pid', $catid);
		$query = $this->db->get();

	    return $query->row();
	}
	
	function getuniqueImgData($itemNumber){
		$this->db->select('ImagePath');
		$this->db->from('images');
		$this->db->where('ItemNumber', $itemNumber);
		$query = $this->db->get();

	    return $query->result();
	}

	function getuniquepriceData($productId){
		$this->db->select('price,priceRetail');
		$this->db->from('dev_us_prices');
		$this->db->where('productId', $productId);
		$this->db->order_by('id', 'ASC');
		$query = $this->db->get();

	    return $query->row();
	}

	function getvdbappDaimonds($table_name){
		$this->db->select("*");
		$this->db->from($table_name);
		//$this->db->where('id >', 84653);
		$this->db->where("color NOT IN ('A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z')");
		$query = $this->db->get();

	    return $query->result();
	}

	function getallDaimonds($table_name){
		$this->db->select("stock_number,price");
		$this->db->from($table_name);
		$this->db->where('is_oneil', '1');
		$this->db->order_by('stock_number', 'ASC');
		$query = $this->db->get();

	    return $query->result();
	}

	function getvdbappDaimondPrice($table_name){
		$this->db->select("pricefrom,priceto,rate");
		$this->db->from($table_name);
		$this->db->order_by('rowid', 'ASC');
		$query = $this->db->get();

	    return $query->result();
	}

	function getDuplicateentry($table_name){
		$this->db->select("uid, COUNT(uid) as Total, lot");
		$this->db->from($table_name);
		$this->db->where('vdbapp_id > ', 0);
		$this->db->group_by('lot,supplier_stock_reference');
		$this->db->order_by('Total', 'DESC');
		$query = $this->db->get();

	    return $query->result();
	}

	function getStarCollectionData($table_name, $where, $wherein0, $wherein1, $limit, $offset, $order, $field){
		$sql = "SELECT *, ur.final_price*1.5 AS final_price FROM us_product AS p INNER JOIN us_price AS ur ON p.`id` = ur.id_item LEFT JOIN us_item_basic AS i ON p.`id` = i.id WHERE ur.id_config = 3";
		foreach($where as $key=>$value){
			$sql .= ' AND '.$key.' "'.$value.'"';
		}
		if(!empty($wherein1)){
			$sql .= ' AND p.id_sub_category IN (\''.implode("','",$wherein1).'\')';
		}else{
			if($wherein0 > 0){
				$sqlSCat = "SELECT id FROM us_sub_category WHERE id_cat = '".$wherein0."'";
				$querySCat = $this->db->query($sqlSCat);
				$resultSCat = $querySCat->result_array();
				$subcatArr = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
				foreach($resultSCat as $scat){
					$subcatArr[] = $scat['id'];
				}
				if(!empty($subcatArr)){
					$sql .= ' AND p.id_sub_category IN (\''.implode("','",$subcatArr).'\')';
				}
			}
		}
		$sql .= ' ORDER BY '.$order.' '.$field.'';
		$sql .= ' LIMIT '.$offset.','.$limit.'';
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);

		return $results = $result->result_array();
	}

	function countStarCollection($where, $wherein0, $wherein1, $table_name, $field){
		$sql = "SELECT DISTINCT(p.id) FROM us_product AS p INNER JOIN us_price AS ur ON p.`id` = ur.id_item WHERE ur.id_config = 3";
		foreach($where as $key=>$value){
			$sql .= ' AND '.$key.' "'.$value.'"';
		}
		if(!empty($wherein1)){
			$sql .= ' AND p.id_sub_category IN (\''.implode("','",$wherein1).'\')';
		}else{
			if($wherein0 > 0){
				$sqlSCat = "SELECT id FROM us_sub_category WHERE id_cat = '".$wherein0."'";
				$querySCat = $this->db->query($sqlSCat);
				$resultSCat = $querySCat->result_array();
				$subcatArr = array('0' => 'N', '1' => 'F', '2' => 'M', '3' => 'S', '4' => 'VS' );
				foreach($resultSCat as $scat){
					$subcatArr[] = $scat['id'];
				}
				if(!empty($subcatArr)){
					$sql .= ' AND p.id_sub_category IN (\''.implode("','",$subcatArr).'\')';
				}
			}
		}
		$qfinal = str_replace("AND ( OR","AND (",$sql);
		$result = $this->db->query($qfinal);
		return $result->num_rows();
	}

	function getStarCollectionImages($id){
		$this->db->select("ImagePath,SortOrder");
		$this->db->from("us_images");
		$this->db->where('ItemNumber LIKE', $id);
		$this->db->order_by('SortOrder', 'DESC');
		$query = $this->db->get();

	    return $query->result();
	}
	
    public function get_diamonds($limit, $offset, $filters = [])
    {
        $this->db->from('dev_natural_diamonds');
		$this->requireCutValue();
    
        if (!empty($filters['shape'])) {
            $this->db->where('shape', $filters['shape']);
        }
    
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        return $query->result();
    }

    public function count_all_diamonds($filters = [])
    {
        $this->db->from('dev_natural_diamonds');
		$this->requireCutValue();

        if (!empty($filters['shape'])) {
            $this->db->where('shape', $filters['shape']);
        }

        return $this->db->count_all_results();
    }
    
    public function get_diamonds_by_shape($shape, $limit = 12) {
	  $this->requireCutValue();
      $this->db->where('shape', $shape);
      $this->db->limit($limit);
      $query = $this->db->get('dev_natural_diamonds');
      return $query->result();
    }
    
    public function get_diamonds_by_carat_range($min, $max)
    {
		$this->requireCutValue();
        if ($min !== null && $max !== null) {
            $this->db->where('carat >=', $min);
            $this->db->where('carat <=', $max);
        }
    
        $this->db->limit(12);
        $query = $this->db->get('dev_natural_diamonds');
        return $query->result();
    }
    
    public function get_diamonds_by_price_range($min, $max)
    {
		$this->requireCutValue();
        $min = floatval(str_replace(',', '', $min));
        $max = floatval(str_replace(',', '', $max));

        if ($min !== null && $max !== null) {
            $this->db->where('total_price >=', $min);
            $this->db->where('total_price <=', $max);
        }
    
        $this->db->limit(12);
        $query = $this->db->get('dev_natural_diamonds');
        return $query->result();
    }
    
    public function get_diamonds_by_color_range($min, $max)
    {
		$this->requireCutValue();
        $colorOrder = ['K','J','I','H','G','F','E','D'];
    
        // Buat subset array dari range warna
        $minIndex = array_search($min, $colorOrder);
        $maxIndex = array_search($max, $colorOrder);
    
        if ($minIndex > $maxIndex) {
            $range = array_slice($colorOrder, $maxIndex, $minIndex - $maxIndex + 1);
        } else {
            $range = array_slice($colorOrder, $minIndex, $maxIndex - $minIndex + 1);
        }
    
        if (!empty($range)) {
            $this->db->where_in('color', $range);
        }
    
        $this->db->limit(12);
        $query = $this->db->get('dev_natural_diamonds');
        return $query->result();
    }

    public function get_diamonds_by_clarity_range($min, $max)
    {
		$this->requireCutValue();
        $clarityOrder = ['SI1', 'SI3', 'SI2', 'VS1', 'VS2', 'VVS2', 'VVS1', 'FL', 'IF'];
    
        $minIndex = array_search($min, $clarityOrder);
        $maxIndex = array_search($max, $clarityOrder);
    
        if ($minIndex === false || $maxIndex === false) {
            return [];
        }
    
        $range = $minIndex <= $maxIndex
            ? array_slice($clarityOrder, $minIndex, $maxIndex - $minIndex + 1)
            : array_slice($clarityOrder, $maxIndex, $minIndex - $maxIndex + 1);
    
        $this->db->where_in('clarity', $range);
        $this->db->limit(12);
        $query = $this->db->get('dev_natural_diamonds');
    
        return $query->result();
    }
    
    public function get_diamonds_by_cut_range($min, $max)
    {
		$this->requireCutValue();
		$this->applyCutRange($min, $max);
        $this->db->limit(12);
        $query = $this->db->get('dev_natural_diamonds');
    
        return $query->result();
    }
    
    public function get_diamonds_by_table($table, $min, $max)
    {
		$this->requireCutValue();
        if ($min !== null && $max !== null) {
            $this->db->where('total_price >=', $min);
            $this->db->where('total_price <=', $max);
        }
    
        $this->db->limit(12);
        $query = $this->db->get($table);
        return $query->result();
    }
    
    /**
     * Natural Fancy Color Diamonds are listed only when they carry a color NAME
     * (yellow, pink, black ...). Rows graded with a D-Z letter, or with no fancy
     * color at all, are not fancy color diamonds and are kept out of this list.
     */
    public function apply_fancy_color_names_only()
    {
        $this->db->where("CHAR_LENGTH(TRIM(COALESCE(fancy_color, ''))) > 1", null, false);
        $this->db->where("(color IS NULL OR TRIM(color) = '' OR CHAR_LENGTH(TRIM(color)) > 1)", null, false);
    }

   public function get_filtered_diamonds_by_table(
    $table,
    $minColor, $maxColor,
    $minClarity, $maxClarity,
    $minCarat, $maxCarat,
    $minCut, $maxCut,
    $minPrice, $maxPrice,
    $shape, $fancyColor, $serialNumber = null
) {
    if (!empty($serialNumber)) {
        $tables = [
            'dev_natural_diamonds',
            'dev_color_lab_diamonds',
            'dev_color_natural_diamonds',
            'dev_lab_diamonds'
        ];

        $results = [];
        foreach ($tables as $tbl) {
            $this->db->select('*');
            $this->db->from($tbl);
			$this->requireCutValue();
            $this->db->group_start()
                     ->where('SerialNumber', $serialNumber)
                     ->or_where('stock_id', $serialNumber)
                     ->group_end();
            $query = $this->db->get();
            $results = array_merge($results, $query->result());
        }

        return $results;
    }

    // === FILTER ===
    $this->db->select('*')->from($table);
	$this->requireCutValue();
    if ($table == 'dev_color_natural_diamonds') {
        $this->apply_fancy_color_names_only();
    }
    
    if ($minPrice !== null && $maxPrice !== null) {
        $this->db->where('total_price >=', $minPrice);
        $this->db->where('total_price <=', $maxPrice);
    }

    if ($minCarat !== null && $maxCarat !== null) {
        $this->db->where('carat >=', $minCarat);
        $this->db->where('carat <=', $maxCarat);
    }

    if (!empty($minClarity) && !empty($maxClarity)) {
        $clarityOrder = ['SI3', 'SI2', 'SI1', 'VS2', 'VS1', 'VVS2', 'VVS1', 'IF', 'FL'];
        $start = array_search($minClarity, $clarityOrder);
        $end = array_search($maxClarity, $clarityOrder);
        if ($start !== false && $end !== false) {
            $range = array_slice($clarityOrder, min($start, $end), abs($end - $start) + 1);
            $this->db->where_in('clarity', $range);
        }
    }

    if (!empty($minColor) && !empty($maxColor) && $table != 'dev_color_natural_diamonds') {
        $colorOrder = ['M', 'L', 'K', 'J', 'I', 'H', 'G', 'F', 'E', 'D'];
        $start = array_search($minColor, $colorOrder);
        $end = array_search($maxColor, $colorOrder);
        if ($start !== false && $end !== false) {
            $range = array_slice($colorOrder, min($start, $end), abs($end - $start) + 1);
            $this->db->where_in('color', $range);
        }
    }

    if (!empty($minCut) && !empty($maxCut)) $this->applyCutRange($minCut, $maxCut);

    if (!empty($shape)) {
        $this->db->where('shape', $shape);
    } else {
        $allowed_shapes = ['round', 'pear', 'marquise', 'heart', 'asscher', 'cushion', 'oval', 'princess', 'emerald', 'radiant'];
        $this->db->where_in('LOWER(shape)', $allowed_shapes);
    }

    if (!empty($fancyColor)) {
        $this->db->where('fancy_color', $fancyColor);
    }

    $query = $this->db->get();
    $allDiamonds = $query->result();

    // === KATEGORISASI ===
    $signature = [];
    $luxury = [];
    $everyday = [];
    $essential = [];

    foreach ($allDiamonds as $d) {
        $d->table_source = $table;
        
        if (strtolower($d->cut) === 'faceted') {
            $d->cut = 'FR';
        }
        
        $cut = strtolower($d->cut);
        $polish = strtolower($d->polish ?? '');
        $symmetry = strtolower($d->symmetry ?? '');
        $color = strtolower($d->color);
        $clarity = strtolower($d->clarity);
        $carat = floatval($d->carat);
        $lab = strtoupper($d->lab ?? '');

        $isSignature = in_array($cut, ['excellent', 'ex']) &&
            in_array($polish, ['excellent', 'ex']) &&
            in_array($symmetry, ['excellent', 'ex']) &&
            in_array($color, ['d', 'e', 'f']) &&
            in_array($clarity, ['flawless', 'fl', 'internally flawless', 'if', 'vvs1', 'vvs2']) &&
            $carat >= 1.00 && $lab === 'GIA';

        $isLuxury = in_array($cut, ['excellent', 'ex', 'very good']) &&
            in_array($polish, ['excellent', 'ex', 'very good']) &&
            in_array($symmetry, ['excellent', 'ex', 'very good']) &&
            in_array($color, ['g', 'h']) &&
            in_array($clarity, ['vs1', 'vs2']) &&
            $carat >= 0.50 && $carat <= 2.00 && $lab === 'GIA';

        $isEveryday = in_array($cut, ['very good', 'good']) &&
            in_array($polish, ['very good', 'good']) &&
            in_array($symmetry, ['very good', 'good']) &&
            in_array($color, ['i', 'j']) &&
            in_array($clarity, ['si1', 'si2']) &&
            $carat >= 0.30 && $carat <= 2.50 && $lab === 'GIA';

        if ($isSignature) {
            $d->collection = 'Signature Collection (4/4)';
            $d->quality_score = 'signature';
            $signature[] = $d;
        } elseif ($isLuxury) {
            $d->collection = 'Luxury Line (3/4)';
            $d->quality_score = 'luxury';
            $luxury[] = $d;
        } elseif ($isEveryday) {
            $d->collection = 'Everyday Sparkle (2/4)';
            $d->quality_score = 'everyday';
            $everyday[] = $d;
        } else {
            $d->collection = 'Essential Shine (1/4)';
            $d->quality_score = 'essential';
            $essential[] = $d;
        }
    }

shuffle($signature);
shuffle($luxury);
shuffle($everyday);
shuffle($essential);

// Selang-seling 4 data dari tiap kategori
$result = [];
$index = 0;
while (count($result) < 72 && (
    isset($signature[$index]) || isset($luxury[$index]) ||
    isset($everyday[$index]) || isset($essential[$index])
)) {
    if (isset($signature[$index])) {
        $result[] = $signature[$index];
    }
    if (isset($luxury[$index])) {
        $result[] = $luxury[$index];
    }
    if (isset($everyday[$index])) {
        $result[] = $everyday[$index];
    }
    if (isset($essential[$index])) {
        $result[] = $essential[$index];
    }
    $index++;
}

// Batasi ke 72 data (jika belum cukup, akan tetap return sesuai yang ada)
return array_slice($result, 0, 72);
}

    
public function get_filtered_diamonds(
    $table, $page = 1,
    $minColor = null, $maxColor = null,
    $minClarity = null, $maxClarity = null,
    $minCarat = null, $maxCarat = null,
    $minCut = null, $maxCut = null,
    $minPrice = 0, $maxPrice = null,
    $shape = null, $fancyColor = null,
    $serialNumber = null,
    $certificate = null, $tableMin = null, $tableMax = null,
    $depthMin = null, $depthMax = null,
    $lwMin = null, $lwMax = null,
    $lengthMin = null, $lengthMax = null,
    $widthMin = null, $widthMax = null,
    $heightMin = null, $heightMax = null,
    $crownAngleMin = null, $crownAngleMax = null,
    $pavilionAngleMin = null, $pavilionAngleMax = null,
    $fluorescence = null, $polish = null, $symmetry = null,
    $girdleThickness = null
){
    $limit = 72;
    $offset = ($page - 1) * $limit;

    if (!empty($serialNumber)) {
        $tables = [
            'dev_natural_diamonds',
            'dev_color_lab_diamonds',
            'dev_color_natural_diamonds',
            'dev_lab_diamonds'
        ];
        $results = [];
        foreach ($tables as $tbl) {
            $this->db->select('*');
            $this->db->from($tbl);
			$this->requireCutValue();
            $this->db->where('SerialNumber', $serialNumber);
            $query = $this->db->get();
            $results = array_merge($results, $query->result());
        }
        return $results;
    }

    $this->db->select('*')->from($table);
	$this->requireCutValue();
    if ($table == 'dev_color_natural_diamonds') {
        $this->apply_fancy_color_names_only();
    }
    
    if ($minColor && $maxColor && $table != 'dev_color_natural_diamonds') {
        $colorOrder = ['K','J','I','H','G','F','E','D'];
        $minIndex = array_search($minColor, $colorOrder);
        $maxIndex = array_search($maxColor, $colorOrder);
        if ($minIndex !== false && $maxIndex !== false) {
            $range = array_slice($colorOrder, $minIndex, $maxIndex - $minIndex + 1);
            $this->db->where_in('color', $range);
        }
    }

    if ($minClarity && $maxClarity) {
        $clarityOrder = ['SI1', 'SI3', 'SI2', 'VS1', 'VS2', 'VVS2', 'VVS1', 'FL', 'IF'];
        $minIndex = array_search($minClarity, $clarityOrder);
        $maxIndex = array_search($maxClarity, $clarityOrder);
        if ($minIndex !== false && $maxIndex !== false) {
            $range = array_slice($clarityOrder, $minIndex, $maxIndex - $minIndex + 1);
            $this->db->where_in('clarity', $range);
        }
    }

    if ($minCarat !== null && $maxCarat !== null) {
        $this->db->where('CAST(carat AS DECIMAL) >=', $minCarat);
        $this->db->where('CAST(carat AS DECIMAL) <=', $maxCarat);
    }

    if ($minCut && $maxCut) $this->applyCutRange($minCut, $maxCut);

    if ($minPrice !== null && $maxPrice !== null) {
        $this->db->where('total_price >=', $minPrice);
        $this->db->where('total_price <=', $maxPrice);
    }

    if (!empty($shape)) {
        $this->db->where_in('shape', $shape);
    } else {
        $allowed_shapes = ['round', 'pear', 'marquise', 'heart', 'asscher', 'cushion', 'oval', 'princess', 'emerald', 'radiant'];
        $this->db->where_in('LOWER(shape)', $allowed_shapes);
    }

    if (!empty($fancyColor)) {
        $this->db->where('fancy_color', $fancyColor);
    }
    
    if (!empty($certificate)) {
        $this->db->where('lab', $certificate);
    }
    
    $defaultMinMax = [
        'table_per'      => ['min' => 0, 'max' => 100],
        'depth'          => ['min' => 0, 'max' => 100],
        'width'          => ['min' => 0.0, 'max' => 3.0],  // untuk lwMinMax
        'length'         => ['min' => 0, 'max' => 20],
        'width_filter'   => ['min' => 3, 'max' => 20],      // untuk widthMinMax
        'depth_per'      => ['min' => 3, 'max' => 20],
        'crownangle'     => ['min' => 23, 'max' => 38],
        'pavilionangle'  => ['min' => 23, 'max' => 40],
    ];
    
    function is_custom_range($min, $max, $defaultMin, $defaultMax) {
        return $min != $defaultMin || $max != $defaultMax;
    }
    
    if ($tableMin !== null && $tableMax !== null && is_custom_range($tableMin, $tableMax, $defaultMinMax['table_per']['min'], $defaultMinMax['table_per']['max'])) {
        $this->db->where('CAST(`table_per` AS DECIMAL) >=', $this->sanitize_numeric_value($tableMin));
        $this->db->where('CAST(`table_per` AS DECIMAL) <=', $this->sanitize_numeric_value($tableMax));
    }
    
    if ($depthMin !== null && $depthMax !== null && is_custom_range($depthMin, $depthMax, $defaultMinMax['depth']['min'], $defaultMinMax['depth']['max'])) {
        $this->db->where('CAST(`depth` AS DECIMAL) >=', $this->sanitize_numeric_value($depthMin));
        $this->db->where('CAST(`depth` AS DECIMAL) <=', $this->sanitize_numeric_value($depthMax));
    }
    
    if ($lwMin !== null && $lwMax !== null && is_custom_range($lwMin, $lwMax, $defaultMinMax['width']['min'], $defaultMinMax['width']['max'])) {
        $this->db->where('CAST(`width` AS DECIMAL) >=', $this->sanitize_numeric_value($lwMin));
        $this->db->where('CAST(`width` AS DECIMAL) <=', $this->sanitize_numeric_value($lwMax));
    }
    
    if ($lengthMin !== null && $lengthMax !== null && is_custom_range($lengthMin, $lengthMax, $defaultMinMax['length']['min'], $defaultMinMax['length']['max'])) {
        $this->db->where('CAST(`length` AS DECIMAL) >=', $this->sanitize_numeric_value($lengthMin));
        $this->db->where('CAST(`length` AS DECIMAL) <=', $this->sanitize_numeric_value($lengthMax));
    }
    
    if ($widthMin !== null && $widthMax !== null && is_custom_range($widthMin, $widthMax, $defaultMinMax['width_filter']['min'], $defaultMinMax['width_filter']['max'])) {
        $this->db->where('CAST(`width` AS DECIMAL) >=', $this->sanitize_numeric_value($widthMin));
        $this->db->where('CAST(`width` AS DECIMAL) <=', $this->sanitize_numeric_value($widthMax));
    }
    
    if ($heightMin !== null && $heightMax !== null && is_custom_range($heightMin, $heightMax, $defaultMinMax['depth_per']['min'], $defaultMinMax['depth_per']['max'])) {
        $this->db->where('CAST(`depth_per` AS DECIMAL) >=', $this->sanitize_numeric_value($heightMin));
        $this->db->where('CAST(`depth_per` AS DECIMAL) <=', $this->sanitize_numeric_value($heightMax));
    }
    
    if ($crownAngleMin !== null && $crownAngleMax !== null && is_custom_range($crownAngleMin, $crownAngleMax, $defaultMinMax['crownangle']['min'], $defaultMinMax['crownangle']['max'])) {
        $this->db->where('CAST(`crownangle` AS DECIMAL) >=', $this->sanitize_numeric_value($crownAngleMin));
        $this->db->where('CAST(`crownangle` AS DECIMAL) <=', $this->sanitize_numeric_value($crownAngleMax));
    }
    
    if ($pavilionAngleMin !== null && $pavilionAngleMax !== null && is_custom_range($pavilionAngleMin, $pavilionAngleMax, $defaultMinMax['pavilionangle']['min'], $defaultMinMax['pavilionangle']['max'])) {
        $this->db->where('CAST(`pavilionangle` AS DECIMAL) >=', $this->sanitize_numeric_value($pavilionAngleMin));
        $this->db->where('CAST(`pavilionangle` AS DECIMAL) <=', $this->sanitize_numeric_value($pavilionAngleMax));
    }
    
    
    
    if (!empty($fluorescence)) {
        $this->db->where('fluorescence', $fluorescence);
    }
    if (!empty($polish)) {
        $this->db->where('polish', $polish);
    }
    if (!empty($symmetry)) {
        $this->db->where('symmetry', $symmetry);
    }
    if (!empty($girdleThickness)) {
        $this->db->where_in('girdle', $girdleThickness);
    }

    // Get all matching results
    $query = $this->db->get();
    $all = $query->result();

    $signature = $luxury = $everyday = $others = [];

    foreach ($all as $d) {
        $d->table_source = $table;
        
        if (strtolower($d->cut) === 'faceted') {
            $d->cut = 'FR';
        }
        
        $cut = strtolower($d->cut);
        $polish = strtolower($d->polish);
        $sym = strtolower($d->symmetry);
        $color = strtolower($d->color);
        $clarity = strtolower($d->clarity);
        $carat = floatval($d->carat);
        $lab = strtoupper($d->lab);

        $isSignature = in_array($cut, ['excellent', 'ex']) &&
            in_array($polish, ['excellent', 'ex']) &&
            in_array($sym, ['excellent', 'ex']) &&
            in_array($color, ['d', 'e', 'f']) &&
            in_array($clarity, ['flawless', 'fl', 'internally flawless', 'if', 'vvs1', 'vvs2']) &&
            $carat >= 1.00 && $lab === 'GIA';

        $isLuxury = in_array($cut, ['excellent', 'ex', 'very good']) &&
            in_array($polish, ['excellent', 'ex', 'very good']) &&
            in_array($sym, ['excellent', 'ex', 'very good']) &&
            in_array($color, ['g', 'h']) &&
            in_array($clarity, ['vs1', 'vs2']) &&
            $carat >= 0.50 && $carat <= 2.00 && $lab === 'GIA';

        $isEveryday = in_array($cut, ['very good', 'good']) &&
            in_array($polish, ['very good', 'good']) &&
            in_array($sym, ['very good', 'good']) &&
            in_array($color, ['i', 'j']) &&
            in_array($clarity, ['si1', 'si2']) &&
            $carat >= 0.30 && $carat <= 2.50 && $lab === 'GIA';

        if ($isSignature) {
            $d->collection = 'Signature Collection (4/4)';
            $d->quality_score = 'signature';
            $signature[] = $d;
        } elseif ($isLuxury) {
            $d->collection = 'Luxury Line (3/4)';
            $d->quality_score = 'luxury';
            $luxury[] = $d;
        } elseif ($isEveryday) {
            $d->collection = 'Everyday Sparkle (2/4)';
            $d->quality_score = 'everyday';
            $everyday[] = $d;
        } else {
            $d->collection = 'Essential Shine (1/4)';
            $d->quality_score = 'essential';
            $others[] = $d;
        }
    }
    
    
    if ($page == 1) {
        if (!empty($shape)) {
            $upperShapes = array_map('strtoupper', $shape);
    
            // Gabungkan semua koleksi jadi satu array
            $combined = array_merge($signature, $luxury, $everyday, $others);
    
            // Kelompokkan berdasarkan shape yang diinginkan
            $groupedByShape = [];
            foreach ($upperShapes as $s) {
                $groupedByShape[$s] = [];
            }
    
            foreach ($combined as $diamond) {
                $diamondShape = strtoupper($diamond->shape);
                if (isset($groupedByShape[$diamondShape])) {
                    $groupedByShape[$diamondShape][] = $diamond;
                }
            }
    
            // Selang-seling antar shape
            $interleaved = [];
            $pointer = 0;
            while (count($interleaved) < $limit) {
                $added = false;
                foreach ($upperShapes as $s) {
                    if (isset($groupedByShape[$s][$pointer])) {
                        $interleaved[] = $groupedByShape[$s][$pointer];
                        $added = true;
                        if (count($interleaved) >= $limit) break;
                    }
                }
                if (!$added) break;
                $pointer++;
            }
    
            return $interleaved;
        } else {
            // Gabungkan semua koleksi jadi satu array
            $combined = array_merge($signature, $luxury, $everyday, $others);
        
            // Kelompokkan berdasarkan shape
            $groupedByShape = [];
            foreach ($combined as $diamond) {
                $shapeKey = strtoupper($diamond->shape);
                if (!isset($groupedByShape[$shapeKey])) {
                    $groupedByShape[$shapeKey] = [];
                }
                $groupedByShape[$shapeKey][] = $diamond;
            }
        
            // Selang-seling antar shape
            $interleaved = [];
            $pointer = 0;
            $shapeKeys = array_keys($groupedByShape);
        
            while (count($interleaved) < $limit) {
                $added = false;
                foreach ($shapeKeys as $shape) {
                    if (isset($groupedByShape[$shape][$pointer])) {
                        $interleaved[] = $groupedByShape[$shape][$pointer];
                        $added = true;
                        if (count($interleaved) >= $limit) break;
                    }
                }
                if (!$added) break; // semua shape habis
                $pointer++;
            }
        
            return array_slice($interleaved, 0, $limit);
        }
    } else {
        $remaining = array_merge($signature, $luxury, $everyday, $others);
    
        if (!empty($shape)) {
            $upperShapes = array_map('strtoupper', $shape);
            $remaining = array_values(array_filter($remaining, function ($d) use ($upperShapes) {
                return in_array(strtoupper($d->shape), $upperShapes);
            }));
        }
    
        return array_slice($remaining, $offset, $limit);
    }


}

    private function sanitize_numeric_value($value) {
        // Hilangkan simbol seperti %, mm, °, 째
        return preg_replace('/[^0-9.]/', '', $value);
    }

    
    private function get_table_by_type($type)
    {
      switch ($type) {
        case 'lab': return 'dev_lab_diamonds';
        case 'color': return 'dev_color_natural_diamonds';
        case 'lab_color': return 'dev_color_lab_diamonds';
        default: return 'dev_natural_diamonds';
      }
    }
}
?>
