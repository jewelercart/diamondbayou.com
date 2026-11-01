<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Workbook-approved Overnight mountings used by both ring builders.
 * Product media and sellable variants stay authoritative in
 * overnight_mounting_api; this table only controls eligibility, shape and
 * the four client-supplied builder prices.
 */
class Ringbuildermodel extends CI_Model
{
    private $map_table = 'ring_builder_mountings';
    private $product_table = 'overnight_mounting_api';

    public function isReady()
    {
        return $this->db->table_exists($this->map_table)
            && $this->db->table_exists($this->product_table);
    }

    public function getMountings($threeStone = false, $shape = 'all', $style = '', $limit = 15, $offset = 0, $metal = '')
    {
        if (!$this->isReady()) return array('count' => 0, 'result' => array());

        // Three Stone is one of the regular builder's selectable styles, while
        // the dedicated three-stone builder must never include another style.
        $styleIsThreeStone = (string) $style === '56';
        $where = array('m.is_three_stone = ?');
        $binds = array(($threeStone || $styleIsThreeStone) ? 1 : 0);
        $includeUniversal = false;
        if ($shape !== '' && strtolower($shape) !== 'all' && strtolower($shape) !== 'undefined') {
            $shape = $this->shapeName($shape);
            // A cushion-halo setting is not a plain Round result, even when
            // the supplier labels its sample center stone as round.
            if ($shape === 'Round') {
                $where[] = "UPPER(m.product_name) NOT LIKE '%CUSHION HALO%'";
            }
            if ($shape === 'Solitaire / Multi-Shape Compatible') {
                $where[] = $this->effectiveShapeSql('m', 'o') . " IN ('Solitaire / Multi-Shape Compatible','Peg Head (Universal / Any Shape)')";
            } elseif (!$threeStone && !$styleIsThreeStone && in_array($shape,
                array('Round','Princess','Asscher','Cushion','Emerald','Marquise','Oval','Pear','Radiant','Heart'), true)) {
                // Both approved universal families support the chosen center
                // shape. Product photos may show a different sample stone.
                $includeUniversal = true;
                $where[] = '(' . $this->effectiveShapeSql('m', 'o')
                    . " = ? OR " . $this->effectiveShapeSql('m', 'o')
                    . " IN ('Solitaire / Multi-Shape Compatible','Peg Head (Universal / Any Shape)'))";
                $binds[] = $shape;
            } else {
                $where[] = $this->effectiveShapeSql('m', 'o') . ' = ?';
                $binds[] = $shape;
            }
        }
        $keyword = $styleIsThreeStone ? '' : $this->styleKeyword($style);
        if ($keyword !== '') {
            $where[] = $includeUniversal
                ? '(m.category LIKE ? OR m.product_name LIKE ? OR '
                    . $this->effectiveShapeSql('m', 'o')
                    . " IN ('Solitaire / Multi-Shape Compatible','Peg Head (Universal / Any Shape)'))"
                : '(m.category LIKE ? OR m.product_name LIKE ?)';
            $binds[] = '%' . $keyword . '%';
            $binds[] = '%' . $keyword . '%';
        }

        $whereSql = ' WHERE ' . implode(' AND ', $where);
        $familyWhereSql = str_replace(array('m.', 'o.'), array('m0.', 'o0.'), $whereSql);
        $familySql = "SELECT MIN(m0.id) AS map_id FROM `{$this->map_table}` m0"
                   . " INNER JOIN `{$this->product_table}` o0 ON o0.id = m0.overnight_id"
                   . $familyWhereSql
                   . " GROUP BY CASE WHEN m0.sku_family_prefix REGEXP '^[0-9]+-[0-9]'"
                   . " THEN SUBSTRING_INDEX(UPPER(TRIM(m0.sku_family_prefix)), '-', 1)"
                   . " WHEN o0.family_key IS NOT NULL AND o0.family_key <> ''"
                   . " THEN UPPER(TRIM(o0.family_key))"
                   . " WHEN m0.sku_family_prefix IS NOT NULL AND m0.sku_family_prefix <> ''"
                   . " THEN UPPER(TRIM(m0.sku_family_prefix))"
                   . " ELSE CONCAT('overnight-id-', o0.id) END";
        $count = $this->db->query('SELECT COUNT(*) AS cnt FROM (' . $familySql . ') approved_families', $binds)->row_array();

        $join = ' FROM (' . $familySql . ") approved_families"
              . " INNER JOIN `{$this->map_table}` m ON m.id = approved_families.map_id"
              . " INNER JOIN `{$this->product_table}` o ON o.id = m.overnight_id";

        $priceColumn = $this->priceColumn($metal);
        $sql = "SELECT o.*, " . $this->effectiveShapeSql('m', 'o') . " AS supported_shape, m.sku_family_prefix, m.product_name AS builder_product_name,"
             . " m.category AS builder_category, m.size_variants, m.price_10k, m.price_14k,"
             . " m.price_18k, m.price_platinum, m.is_three_stone, m.`{$priceColumn}` AS builder_price"
             . $join
             . " ORDER BY CASE WHEN m.supported_shape = 'Peg Head (Universal / Any Shape)' THEN 0 ELSE 1 END,"
             . ' m.supported_shape ASC, m.product_name ASC, m.sku_family_prefix ASC LIMIT '
             . (int) $offset . ',' . (int) $limit;
        $rows = $this->db->query($sql, $binds)->result_array();
        foreach ($rows as &$row) $row = $this->normalize($row);
        unset($row);

        // Show universal peg-head settings alongside the selected shape,
        // instead of presenting a long peg-head-only block first.
        if ($includeUniversal && count($rows) > 2) {
            $specific = array();
            $universal = array();
            foreach ($rows as $row) {
                if ($row['supported_shape'] === 'Peg Head (Universal / Any Shape)'
                    || $row['supported_shape'] === 'Solitaire / Multi-Shape Compatible') {
                    $universal[] = $row;
                } else {
                    $specific[] = $row;
                }
            }
            if ($specific && $universal) {
                $rows = array();
                while ($specific || $universal) {
                    for ($i = 0; $i < 2 && $specific; $i++) $rows[] = array_shift($specific);
                    if ($universal) $rows[] = array_shift($universal);
                }
            }
        }

        return array('count' => isset($count['cnt']) ? (int) $count['cnt'] : 0, 'result' => $rows);
    }

    /**
     * Return one representative mounting for each customer-facing shape.
     * The shape chooser is intentionally separate from product-family results:
     * customers choose a shape first, then getMountings() keeps one SKU per
     * approved family for that shape.
     */
    public function getShapeCards($threeStone = false, $style = '')
    {
        $shapes = array(
            'B'  => 'Round',
            'PR' => 'Princess',
            'AS' => 'Asscher',
            'C'  => 'Cushion',
            'E'  => 'Emerald',
            'M'  => 'Marquise',
            'O'  => 'Oval',
            'P'  => 'Pear',
            'R'  => 'Radiant',
            'H'  => 'Heart',
        );
        if (!$this->isReady()) return array();

        // The chooser only needs one representative image per shape. Calling
        // getMountings() for every card also performs eight expensive family
        // count queries, which made the page appear empty for ~30 seconds.
        $styleIsThreeStone = (string) $style === '56';
        $where = array('m0.is_three_stone = ?');
        $binds = array(($threeStone || $styleIsThreeStone) ? 1 : 0);
        $keyword = $styleIsThreeStone ? '' : $this->styleKeyword($style);
        if ($keyword !== '') {
            $where[] = '(m0.category LIKE ? OR m0.product_name LIKE ?)';
            $binds[] = '%' . $keyword . '%';
            $binds[] = '%' . $keyword . '%';
        }

        $effectiveShape = $this->effectiveShapeSql('m0', 'o0');
        $representatives = "SELECT MIN(m0.id) AS map_id, {$effectiveShape} AS card_shape"
            . " FROM `{$this->map_table}` m0"
            . " INNER JOIN `{$this->product_table}` o0 ON o0.id = m0.overnight_id"
            . ' WHERE ' . implode(' AND ', $where)
            . " GROUP BY {$effectiveShape}";
        $sql = "SELECT o.*, shape_cards.card_shape AS supported_shape, m.sku_family_prefix,"
            . " m.product_name AS builder_product_name, m.category AS builder_category,"
            . " m.size_variants, m.price_10k, m.price_14k, m.price_18k, m.price_platinum,"
            . " m.is_three_stone, m.price_14k AS builder_price"
            . " FROM ({$representatives}) shape_cards"
            . " INNER JOIN `{$this->map_table}` m ON m.id = shape_cards.map_id"
            . " INNER JOIN `{$this->product_table}` o ON o.id = m.overnight_id";

        $rowsByShape = array();
        foreach ($this->db->query($sql, $binds)->result_array() as $row) {
            $rowsByShape[$row['supported_shape']] = $this->normalize($row);
        }

        $cards = array();
        foreach ($shapes as $code => $label) {
            $shapeName = $this->shapeName($code);
            if (isset($rowsByShape[$shapeName]) || isset($rowsByShape['Peg Head (Universal / Any Shape)'])) {
                $cards[] = array(
                    'code'  => $code,
                    'label' => $label,
                    'count' => 0,
                    'peg_head_only' => !isset($rowsByShape[$shapeName]),
                    'row'   => isset($rowsByShape[$shapeName]) ? $rowsByShape[$shapeName]
                        : $rowsByShape['Peg Head (Universal / Any Shape)'],
                );
            }
        }
        return $cards;
    }

    public function getFingerSizes()
    {
        if (!$this->db->table_exists('dev_fingersize_temp')) return array();
        $query = $this->db->select('ring_size')
            ->where('ring_size <>', 'STK')
            ->where('ring_size_value >=', 3)
            ->where('ring_size_value <=', 13)
            ->order_by('ring_size_value', 'ASC')
            ->get('dev_fingersize_temp');
        if (!$query) return array();
        $sizes = array();
        foreach ($query->result_array() as $row) {
            if (!empty($row['ring_size'])) $sizes[] = trim((string) $row['ring_size']);
        }
        return $sizes;
    }

    public function normalizeFingerSize($size)
    {
        $size = strtoupper(trim((string) $size));
        if (preg_match('/^0?([1-9]|1[0-3])H$/', $size, $match)) return ((int) $match[1]) . ' 1/2';
        if (preg_match('/^0?([1-9]|1[0-3])$/', $size, $match)) return (string) ((int) $match[1]);
        return '';
    }

    public function getByOvernightId($id)
    {
        if (!$this->isReady()) return false;
        $sql = "SELECT o.*, " . $this->effectiveShapeSql('m', 'o') . " AS supported_shape, m.sku_family_prefix, m.product_name AS builder_product_name,"
             . " m.category AS builder_category, m.size_variants, m.price_10k, m.price_14k,"
             . " m.price_18k, m.price_platinum, m.is_three_stone, m.price_14k AS builder_price"
             . " FROM `{$this->product_table}` o"
             . " INNER JOIN `{$this->product_table}` representative"
             . " ON ((COALESCE(o.family_key, '') <> '' AND representative.family_key = o.family_key)"
             . " OR (COALESCE(o.family_key, '') = '' AND representative.id = o.id))"
             . " INNER JOIN `{$this->map_table}` m ON m.overnight_id = representative.id"
             . ' WHERE o.id = ? ORDER BY m.id ASC LIMIT 1';
        $row = $this->db->query($sql, array((int) $id))->row_array();
        return $row ? $this->normalize($row) : false;
    }

    public function includedSideDiamonds($row)
    {
        $count = isset($row['SideDiamondNumber']) ? (int) $row['SideDiamondNumber'] : 0;
        $weight = isset($row['TotalDiamondWeight'])
            ? (float) preg_replace('/[^0-9.]/', '', (string) $row['TotalDiamondWeight']) : 0;
        if ($count <= 0) return false;
        // Semi-mount TotalDiamondWeight sometimes includes its unsupplied
        // nominal center. Use the two included stones, not that combined value.
        $gemCount = isset($row['NoOfGemstones']) ? (int) $row['NoOfGemstones'] : 0;
        $gemCarat = isset($row['GemstoneCaratWeight'])
            ? (float) preg_replace('/[^0-9.]/', '', (string) $row['GemstoneCaratWeight']) : 0;
        if ($count === 2) {
            $stoneTotal = $gemCount === 2 && isset($row['GemstoneType'])
                && strcasecmp(trim((string) $row['GemstoneType']), 'diamond') === 0
                ? round($gemCount * $gemCarat, 3) : 0;
            $nominalCenter = $this->parseCaratWeight(isset($row['fractioncenter']) ? $row['fractioncenter'] : '');
            if ($stoneTotal > 0 && abs($weight - $stoneTotal) <= 0.02) {
                $weight = $stoneTotal; // The feed already stores side weight only.
            } elseif ($nominalCenter > 0 && $weight > $nominalCenter) {
                $includedWeight = round($weight - $nominalCenter, 3);
                if ($stoneTotal > 0 && abs($stoneTotal - $includedWeight) <= 0.02) {
                    $weight = $stoneTotal;
                } else {
                    $approximateSides = $this->parseCaratWeight(isset($row['fractionsemimount']) ? $row['fractionsemimount'] : '');
                    if ($approximateSides > 0 && abs($includedWeight - $approximateSides) <= 0.15) {
                        $weight = $includedWeight;
                    }
                }
            }
        }
        $each = $count === 2 && $weight > 0 ? $weight / 2 : null;
        $supplierIndividualWeight = $count === 2 && $gemCount === 2 && $gemCarat > 0
            && isset($row['GemstoneType']) && strcasecmp(trim((string) $row['GemstoneType']), 'diamond') === 0
            ? $gemCarat : null;
        return array('count' => $count, 'display_count' => min(2, $count), 'total' => $weight,
            'total_label' => rtrim(rtrim(number_format($weight, 3, '.', ''), '0'), '.'), 'each' => $each,
            'supplier_individual_weight' => $supplierIndividualWeight,
            'shape' => isset($row['supported_shape']) ? strtolower(trim((string) $row['supported_shape'])) : '',
            // The agreed builder proportion compares the combined side-stone
            // weight with the center: 2.21 ct sides => 3.68–4.42 ct center.
            'center_min' => $each !== null ? round($weight / 0.60, 2) : null,
            'center_max' => $each !== null ? round($weight / 0.50, 2) : null);
    }

    private function parseCaratWeight($value)
    {
        $value = trim((string) $value);
        if (preg_match('/^(?:(\d+)\s+)?(\d+)\/(\d+)/', $value, $match) && (int) $match[3] > 0) {
            return (isset($match[1]) && $match[1] !== '' ? (float) $match[1] : 0)
                + (float) $match[2] / (float) $match[3];
        }
        return preg_match('/^(\d+(?:\.\d+)?)/', $value, $match) ? (float) $match[1] : 0;
    }

    public function centerFitsIncludedSides($setting, $center)
    {
        $sides = $this->includedSideDiamonds($setting);
        if (!$sides || empty($center) || !isset($center['carat'])) return false;
        $carat = (float) $center['carat'];
        if ($carat <= 0) return false;
        if ($sides['center_min'] !== null && ($carat < $sides['center_min'] - 0.0001
            || $carat > $sides['center_max'] + 0.0001)) return false;
        $shape = strtolower(trim(isset($center['shape']) ? (string) $center['shape'] : ''));
        $codes = array('b'=>'round','pr'=>'princess','c'=>'cushion','r'=>'radiant','e'=>'emerald',
            'p'=>'pear','o'=>'oval','as'=>'asscher','m'=>'marquise','h'=>'heart');
        if (isset($codes[$shape])) $shape = $codes[$shape];
        $required = strtolower(trim(isset($setting['supported_shape']) ? (string) $setting['supported_shape'] : ''));
        if (in_array($required, array('round','princess','cushion','radiant','emerald','pear','oval','asscher','marquise','heart'), true)
            && $shape !== $required) return false;
        $quality = (string) $this->session->userdata('three_stone_quality');
        if ($quality !== 'vs1_vs2' && $quality !== 'si1_si2') $quality = 'si1_si2';
        $clarity = strtoupper(trim(isset($center['clarity']) ? (string)$center['clarity'] : ''));
        $color = strtoupper(trim(isset($center['color']) ? (string)$center['color'] : ''));
        if ($quality === 'vs1_vs2') {
            if (!in_array($clarity, array('VVS2','VS1','VS2'), true) || !in_array($color, array('F','G'), true)) return false;
        } elseif (!in_array($clarity, array('VS2','SI1'), true) || !in_array($color, array('G','H'), true)) return false;
        return true;
    }

    /** Resolve a selected SKU while retaining the card's approved family map. */
    public function getVariantForMounting($mountingId, $variantId, $shape = '')
    {
        if (!$this->isReady()) return false;
        $sql = "SELECT selected_product.*, " . $this->effectiveShapeSql('m', 'selected_product') . " AS supported_shape, m.sku_family_prefix,"
             . " m.product_name AS builder_product_name, m.category AS builder_category,"
             . " m.size_variants, m.price_10k, m.price_14k, m.price_18k, m.price_platinum,"
             . " m.is_three_stone, m.price_14k AS builder_price"
             . " FROM `{$this->map_table}` m"
             . " INNER JOIN `{$this->product_table}` representative ON representative.id = m.overnight_id"
             . " INNER JOIN `{$this->product_table}` selected_product"
             . " ON selected_product.id = ? AND ((COALESCE(representative.family_key, '') <> ''"
             . " AND selected_product.family_key = representative.family_key)"
             . " OR (COALESCE(representative.family_key, '') = '' AND selected_product.id = representative.id))"
             . ' WHERE representative.id = ?';
        $binds = array((int) $variantId, (int) $mountingId);
        if ($shape !== '') {
            $shapeName = $this->shapeName($shape);
            $sql .= ' AND ' . $this->effectiveShapeSql('m', 'selected_product')
                . " IN (?, 'Solitaire / Multi-Shape Compatible', 'Peg Head (Universal / Any Shape)')";
            $binds[] = $shapeName;
            $sql .= ' ORDER BY CASE WHEN ' . $this->effectiveShapeSql('m', 'selected_product') . ' = ? THEN 0 ELSE 1 END, m.id ASC LIMIT 1';
            $binds[] = $shapeName;
        } else {
            $sql .= ' ORDER BY m.id ASC LIMIT 1';
        }
        $row = $this->db->query($sql, $binds)->row_array();
        return $row ? $this->normalize($row) : false;
    }

    private function normalize($row)
    {
        $row['name'] = !empty($row['builder_product_name']) ? $row['builder_product_name'] : (isset($row['name']) ? $row['name'] : 'Ring setting');
        $row['price'] = isset($row['builder_price']) ? (float) $row['builder_price'] : 0;
        $row['stock_number'] = 'overnight-' . (int) $row['id'];
        $row['description'] = !empty($row['description']) ? $row['description'] : $row['name'];
        $row['style'] = !empty($row['is_three_stone']) ? 'Three Stones' : 'Engagement Ring';
        $row['shape'] = isset($row['supported_shape']) ? $row['supported_shape'] : '';
        $row['metal'] = '14K Gold';
        $row['white_gold_price'] = $row['price_14k'];
        $row['yellow_gold_price'] = $row['price_14k'];
        $row['platinum_price'] = $row['price_platinum'];
        $row['small_image'] = $this->firstMedia($row, array('default_image_url','image1','image2','image3','image4'));
        $row['big_image'] = $row['small_image'];
        $row['builder_url'] = SITE_URL . 'shop/product_details/overnight/' . (int) $row['id'];
        return $row;
    }

    private function firstMedia($row, $columns)
    {
        foreach ($columns as $column) {
            if (!empty($row[$column])) return trim((string) $row[$column]);
        }
        return SITE_URL . 'images/no-image.png';
    }

    private function priceColumn($metal)
    {
        $metal = strtolower((string) $metal);
        if (strpos($metal, 'platinum') !== false) return 'price_platinum';
        if (strpos($metal, '18') !== false) return 'price_18k';
        if (strpos($metal, '10') !== false) return 'price_10k';
        return 'price_14k';
    }

    private function styleKeyword($style)
    {
        $map = array('40' => 'Halo', '39' => 'Single Row', '56' => '3 Stone', '52' => 'Solitaire', '8' => 'Pave', '179' => 'Vintage');
        return isset($map[(string) $style]) ? $map[(string) $style] : '';
    }

    /** The supplier's center-stone specification overrides an incorrect workbook label. */
    private function effectiveShapeSql($mapAlias, $productAlias)
    {
        $center = "UPPER(TRIM(COALESCE({$productAlias}.CenterShape, '')))";
        $shape = "CASE"
            . " WHEN {$center} LIKE '%PRINCESS%' THEN 'Princess'"
            . " WHEN {$center} LIKE '%CUSHION%' THEN 'Cushion'"
            . " WHEN {$center} LIKE '%ASSCHER%' THEN 'Asscher'"
            . " WHEN {$center} LIKE '%RADIANT%' THEN 'Radiant'"
            . " WHEN {$center} LIKE '%EMERALD%' THEN 'Emerald'"
            . " WHEN {$center} LIKE '%MARQUISE%' THEN 'Marquise'"
            . " WHEN {$center} LIKE '%OVAL%' THEN 'Oval'"
            . " WHEN {$center} LIKE '%PEAR%' THEN 'Pear'"
            . " WHEN {$center} LIKE '%HEART%' THEN 'Heart'"
            . " WHEN {$center} LIKE '%ROUND%' THEN 'Round'"
            . " ELSE {$mapAlias}.supported_shape END";
        return "CASE WHEN {$mapAlias}.is_three_stone = 1 THEN {$mapAlias}.supported_shape"
            . " WHEN {$mapAlias}.supported_shape IN ('Solitaire / Multi-Shape Compatible', 'Peg Head (Universal / Any Shape)')"
            . " THEN {$mapAlias}.supported_shape"
            . " WHEN {$center} LIKE '%ASSCHER%' OR {$center} LIKE '%ASCHER%'"
            . " OR UPPER({$mapAlias}.product_name) LIKE '%ASSCHER%'"
            . " OR UPPER({$mapAlias}.product_name) LIKE '%ASCHER%' THEN 'Asscher'"
            . " ELSE {$shape} END";
    }

    private function shapeName($shape)
    {
        $map = array('B'=>'Round','ROUND'=>'Round','PR'=>'Princess','PRINCESS'=>'Princess','R'=>'Radiant',
            'RADIANT'=>'Radiant','E'=>'Emerald','EMERALD'=>'Emerald','O'=>'Oval','OVAL'=>'Oval',
            'M'=>'Marquise','MARQUISE'=>'Marquise','P'=>'Pear','PEAR SHAPE'=>'Pear','PEAR'=>'Pear',
            'H'=>'Heart','HEART'=>'Heart','C'=>'Cushion','CUSHION'=>'Cushion','AS'=>'Asscher',
            'ASSCHER'=>'Asscher','ASCHER'=>'Asscher',
            'COMBINATION'=>'Solitaire / Multi-Shape Compatible');
        $key = strtoupper(trim((string) $shape));
        return isset($map[$key]) ? $map[$key] : trim((string) $shape);
    }
}
