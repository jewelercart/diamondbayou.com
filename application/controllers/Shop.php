<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Shop listing from mega-menu links.
 *
 * Rings vendors:
 *   Stuller         → filtered_stuller_products_fixed   (Bridal Reserve)
 *   Overnight       → overnight_mounting_api            (Atelier)
 *   Richard Cannon  → filtered_richard_cannon_products_fixed (Signature)
 *
 * /shop/rings
 * /shop/rings/style/solitaire
 * /shop/rings/shape/round
 * /shop/rings/collection/engagement-rings
 * /shop/rings/metal/14k-white-gold
 * /shop/chains/style/cable
 * /shop/chains/metal/925-sterling-silver
 * /shop/chains/urban/gold-chains
 * /shop/bracelets/style/link
 * /shop/bracelets/urban/diamond-bracelets
 */
class Shop extends CI_Controller
{
    private $table_stuller   = 'filtered_stuller_products_fixed';
    private $table_overnight = 'overnight_mounting_api';
    private $table_rc        = 'filtered_richard_cannon_products_fixed';
    private $table_urban     = 'urban_jewelry';
    private $table_diamonds  = 'filtered_diamond_products_fixed';
    private $site_min_price = null;
    private $site_max_price = null;
    private $table_lab       = 'lab_jewelry_products';

    /** Collected SQL when ?show_sql=yes */
    private $sql_log = array();
    private $show_sql = false;

    /** Menu style label → LIKE keyword(s) inside stuller_group_description */
    private $style_keywords = array(
        'Halo'               => array('Halo'),
        'Solitaire'          => array('Solitaire'),
        'Three-Stone'        => array('Three Stone', 'Three-Stone', '3 Stone'),
        'Hidden Halo'        => array('Hidden Halo'),
        'Double Halo'        => array('Double Halo'),
        'Accented'           => array('Accented'),
        'Bezel-Set'          => array('Bezel'),
        'Shared-Prong'       => array('Shared-Prong', 'Shared Prong', 'Prong'),
        'Sculptural'         => array('Sculptural'),
        'Bypass'             => array('Bypass'),
        'Infinity-Inspired'  => array('Infinity'),
        'Cathedral'          => array('Cathedral'),
        'Vintage-Inspired'   => array('Vintage'),
        'Channel-Set'        => array('Channel'),
    );

    /**
     * Urban Jewelry (urban_jewelry table) facet filters + search, for
     * /shop/bracelets/urban/... — same columns/buckets/genders as the
     * Urban Jewelry admin panel, so results stay consistent between admin
     * and storefront.
     */
    private $urban_facet_cols = array(
        'metal_color'   => 'metal_color',
        'karat'         => 'karat',
        'stone_type'    => 'stone_type',
        'stone_shape'   => 'stone_shape',
        'stone_color'   => 'stone_color',
        'stone_clarity' => 'stone_clarity',
    );
    /** Metal Color is single-select (radio swatch); these are checkbox-grid multi-select. */
    private $urban_multi_facet_keys = array('karat', 'stone_type', 'stone_shape', 'stone_color', 'stone_clarity');
    private $urban_genders = array('Men', 'Women', 'Unisex');
    private $urban_price_buckets = array(
        'Under $50'      => array(null, 50),
        '$50 - $99'      => array(50, 100),
        '$100 - $199'    => array(100, 200),
        '$200 - $349'    => array(200, 350),
        '$350 - $499'    => array(350, 500),
        '$500 - $749'    => array(500, 750),
        '$750 & Up'      => array(750, null),
    );

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('url', 'menu', 'lab_jewelry_filters'));
        $this->load->config('mega_menu', true);
        $this->load->database();
        $min_price = trim((string) $this->input->get('min_price'));
        $max_price = trim((string) $this->input->get('max_price'));
        $this->site_min_price = is_numeric($min_price) && (float) $min_price >= 0 ? (float) $min_price : null;
        $this->site_max_price = is_numeric($max_price) && (float) $max_price >= 0 ? (float) $max_price : null;
        if ($this->site_min_price !== null && $this->site_max_price !== null
            && $this->site_min_price > $this->site_max_price) {
            $this->site_max_price = null;
        }
    }

    public function index($category = '', $filter_type = '', $filter_slug = '')
    {
        $category    = strtolower(trim((string) $category));
        $filter_type = strtolower(trim((string) $filter_type));
        $filter_slug = strtolower(trim((string) $filter_slug));

        $min_price_raw = trim((string) $this->input->get('min_price'));
        $max_price_raw = trim((string) $this->input->get('max_price'));
        $this->site_min_price = is_numeric($min_price_raw) && (float) $min_price_raw >= 0
            ? (float) $min_price_raw : null;
        $this->site_max_price = is_numeric($max_price_raw) && (float) $max_price_raw >= 0
            ? (float) $max_price_raw : null;
        if ($this->site_min_price !== null && $this->site_max_price !== null
            && $this->site_min_price > $this->site_max_price) {
            $this->site_max_price = null;
        }

        $filter_name = '';
        if ($filter_type !== '' && $filter_slug !== '') {
            $filter_name = mega_menu_find_label($category, $filter_type, $filter_slug);
            if ($category === 'lab-jewelry' && $filter_type === 'category') {
                $filter_name = menu_unslug($filter_slug);
            }
        }

        // Homepage/legacy ring-style addresses must use the Diamond Jewelry
        // catalog. The old combined Rings query falls back to thousands of
        // unrelated Bridal Reserve rows whose imported images are empty.
        $diamond_jewelry_home_filters = array(
            'style/halo'        => array('style' => 'Halo'),
            'style/three-stone' => array('style' => '3 stone'),
            'style/solitaire'   => array('style' => 'Solitaires'),
            'shape/oval'        => array('center_shape' => 'OVAL'),
            'shape/emerald'     => array('center_shape' => 'EMERALD'),
        );
        $legacy_ring_filter = $filter_type . '/' . $filter_slug;
        if ($category === 'rings' && isset($diamond_jewelry_home_filters[$legacy_ring_filter])) {
            $facet = $diamond_jewelry_home_filters[$legacy_ring_filter];
            redirect(base_url('affiliate/manufacturer/diamond-jewelry') . '?' . http_build_query(array(
                'category' => 'Rings',
                'facet' => $facet,
            )), 'location', 301);
            return;
        }

        // Direct Shop catalog pages use the same category-aware facet engine
        // as manufacturer pages. This keeps Style, Metal, Stone and Carat
        // controls available after choosing a category from any Shop menu.
        $use_manufacturer_facets = in_array($category, array('lab-jewelry', 'urban-jewelry'), true)
            && ($filter_type === '' || $filter_type === 'category');
        $forced_facets = array();
        if ($category === 'lab-jewelry' && preg_match('/^(rings|bracelets|pendants|earrings|necklaces|chains|other)-style$/', $filter_type, $style_match)) {
            $use_manufacturer_facets = true;
            $forced_facets['sub_type'] = $filter_name;
        }
        if ($use_manufacturer_facets) {
            $forced_category = '';
            if ($filter_type === 'category' && $filter_slug !== '') {
                $forced_category = ucwords(str_replace('-', ' ', $filter_slug));
            } elseif (!empty($style_match[1])) {
                $forced_category = ucwords(str_replace('-', ' ', $style_match[1]));
            }
            $this->manufacturer_catalog($category, $forced_category, 'shop/' . $category, $forced_facets);
            return;
        }

        $menu_label = $this->category_label($category);

        $show_sql_raw = strtolower(trim((string) $this->input->get('show_sql')));
        $this->show_sql = in_array($show_sql_raw, array('yes', '1', 'true', 'y'), true);
        $this->sql_log = array();

        $default_limit = in_array($category, array('engagement', 'rings', 'chains', 'bracelets', 'earrings', 'pendants', 'urban-jewelry', 'our-collections', 'clearance', 'wedding-bands', 'necklaces', 'diamonds', 'lab-jewelry'), true) ? 24 : 48;
        $page  = max(1, (int) $this->input->get('page'));
        $limit = max(12, min(100, (int) $this->input->get('limit') ?: $default_limit));
        $offset = ($page - 1) * $limit;

        $data = array(
            'category'       => $category,
            'category_label' => $menu_label,
            'filter_type'    => $filter_type,
            'filter_slug'    => $filter_slug,
            'filter_name'    => $filter_name,
            'page_title'     => $this->build_title($menu_label, $filter_type, $filter_name),
            'title'          => $this->build_title($menu_label, $filter_type, $filter_name),
            'active_filters' => array(),
            'products'       => array(),
            'total'          => 0,
            'source_counts'  => array(),
            'query_notes'    => array(),
            'debug_sql'      => array(),
            'show_sql'       => $this->show_sql,
            'page'           => $page,
            'limit'          => $limit,
            'total_pages'    => 1,
            'is_clearance'   => ($category === 'clearance'),
            'site_min_price' => $this->site_min_price,
            'site_max_price' => $this->site_max_price,
        );

        $search_term = '';
        if ($category === 'search') {
            $search_term = trim(urldecode((string) $this->input->get('search_field')));
            $search_term = preg_replace('/\s+/', ' ', substr($search_term, 0, 80));
            $data['category_label'] = 'Search';
            $data['page_title'] = $data['title'] = $search_term !== ''
                ? 'Search results for "' . $search_term . '"'
                : 'Search';
            $data['search_term'] = $search_term;
        }
        if ($filter_type !== '' && $filter_name !== '') {
            $data['active_filters'][$filter_type] = $filter_name;
        }
        if ($category === 'clearance') {
            $data['active_filters']['max_price'] = 1500;
        }
        if ($this->site_min_price !== null) {
            $data['active_filters']['min_price'] = $this->site_min_price;
        }
        if ($this->site_max_price !== null) {
            $data['active_filters']['max_price'] = $this->site_max_price;
        }

        // Search + More Filters — currently wired for Urban Jewelry
        // Bracelets only (/shop/bracelets/urban/...). $q/$urban_facets stay
        // empty (no effect) on every other shop page.
        //
        // Metal Color is single-select (matches the visual swatch picker —
        // one selected swatch, like the reference page's Metal section).
        // Karat/Stone Type/Shape/Color/Clarity are multi-select checkbox
        // groups (matches the reference's checkbox-grid sections, and
        // Gender's existing OR-matched pattern). Price stays a single
        // bucket, like the reference's mutually-exclusive price checkboxes.
        $is_urban_bracelets = ($category === 'bracelets' && $filter_type === 'urban');
        $q = trim((string) $this->input->get('q'));
        $urban_facets = array('metal_color' => '', 'price' => '');
        $urban_multi_facets = array();
        $urban_genders_sel = array();
        if ($is_urban_bracelets) {
            $urban_facets['metal_color'] = trim((string) $this->input->get('metal_color'));
            $urban_facets['price']       = trim((string) $this->input->get('price'));
            foreach ($this->urban_multi_facet_keys as $fkey) {
                $raw = $this->input->get($fkey);
                if (!is_array($raw)) {
                    $raw = ($raw !== null && $raw !== '') ? array($raw) : array();
                }
                $urban_multi_facets[$fkey] = array_values(array_filter(array_map('trim', $raw), function ($v) {
                    return $v !== '';
                }));
            }
            $raw_g = $this->input->get('gender');
            if (!is_array($raw_g)) {
                $raw_g = ($raw_g !== null && $raw_g !== '') ? array($raw_g) : array();
            }
            $urban_genders_sel = array_values(array_intersect($this->urban_genders, array_map('trim', $raw_g)));
        }
        $data['q']                    = $q;
        $data['is_urban_bracelets']   = $is_urban_bracelets;
        $data['urban_filters']        = $urban_facets;
        $data['urban_multi_filters']  = $urban_multi_facets;
        $data['urban_genders_sel']    = $urban_genders_sel;
        $data['urban_filter_options'] = array();
        // [min, max] per bucket for the noUiSlider — null bounds become the
        // slider's own 0/1000 endpoints.
        $data['urban_price_buckets_js'] = array();
        foreach ($this->urban_price_buckets as $label => $range) {
            $data['urban_price_buckets_js'][$label] = array(
                $range[0] !== null ? $range[0] : 0,
                $range[1] !== null ? $range[1] : 1000,
            );
        }

        // Rings / Chains / Bracelets / Earrings / Pendants / Urban Jewelry / Clearance / Wedding Bands / Necklaces / Diamonds → product listing UI + pagination
        if ($category === 'search' || $category === 'engagement' || $category === 'rings' || $category === 'chains' || $category === 'bracelets' || $category === 'earrings' || $category === 'pendants' || $category === 'urban-jewelry' || $category === 'our-collections' || $category === 'clearance' || $category === 'wedding-bands' || $category === 'necklaces' || $category === 'diamonds' || $category === 'lab-jewelry') {
            if ($category === 'search') {
                $result = $this->fetch_search($search_term, $limit, $offset);
            } elseif ($category === 'engagement') {
                $result = $this->fetch_engagement($filter_type, $filter_name, $limit, $offset);
            } elseif ($category === 'rings') {
                $result = $this->fetch_rings($filter_type, $filter_name, $limit, $offset);
            } elseif ($category === 'chains') {
                $result = $this->fetch_chains($filter_type, $filter_name, $limit, $offset);
            } elseif ($category === 'earrings') {
                $result = $this->fetch_earrings($filter_type, $filter_name, $limit, $offset);
            } elseif ($category === 'pendants') {
                $result = $this->fetch_pendants($filter_type, $filter_name, $limit, $offset);
            } elseif ($category === 'urban-jewelry') {
                $result = $this->fetch_urban_jewelry($filter_type, $filter_name, $limit, $offset);
            } elseif ($category === 'our-collections') {
                $result = $this->fetch_our_collections($filter_type, $filter_name, $limit, $offset);
            } elseif ($category === 'clearance') {
                $result = $this->fetch_clearance($filter_slug, $limit, $offset);
            } elseif ($category === 'wedding-bands') {
                $result = $this->fetch_wedding_bands($filter_type, $filter_name, $limit, $offset);
            } elseif ($category === 'necklaces') {
                $result = $this->fetch_necklaces($filter_type, $filter_name, $limit, $offset);
            } elseif ($category === 'diamonds') {
                $result = $this->fetch_diamonds($filter_type, $filter_name, $limit, $offset);
            } elseif ($category === 'lab-jewelry') {
                $result = $this->fetch_lab_jewelry($filter_type, $filter_name, $limit, $offset);
            } else {
                $result = $this->fetch_bracelets($filter_type, $filter_name, $limit, $offset, $q, $urban_facets, $urban_genders_sel, $urban_multi_facets);
            }
            $data['products']      = $this->attach_detail_urls($result['products'], $category);
            $data['total']         = $result['total'];
            $data['source_counts'] = $result['source_counts'];
            $data['query_notes']   = $result['notes'];
            $data['total_pages']   = $limit > 0 ? max(1, (int) ceil($result['total'] / $limit)) : 1;
            $data['debug_sql']     = $this->sql_log;

            if ($is_urban_bracelets) {
                $data['urban_filter_options'] = $this->urban_bracelets_filter_options($filter_name, $urban_facets, $urban_multi_facets, $urban_genders_sel, $q);
            }

            // show_sql: SQL already built without executing heavy queries → print & die
            if ($this->show_sql) {
                $this->dump_sql_and_die($data);
            }

            $output = $this->load->view('shop/product_listing', $data, true);
            $this->updated_output($output, $data);
            return;
        }

        // Other categories → filter debug page only (for now)
        $data['debug_sql'] = $this->sql_log;
        if ($this->show_sql) {
            $this->dump_sql_and_die($data);
        }
        $this->load->view('shop/listing', $data);
    }

    /** Product-led landing pages used by the five established marketing URLs. */
    public function landing_catalog($slug = '')
    {
        $pages = array(
            'lab-grown-diamond-rings' => array('Lab-Grown Diamond Rings', 'rings', array('lab')),
            'bezel-engagement-ring' => array('Bezel Engagement Rings', 'rings', array('lab', 'richard_cannon', 'overnight')),
            'franco-chains' => array('Franco Chains', 'chains', array('richard_cannon', 'urban')),
            'diamond-bracelet' => array('Diamond Bracelets', 'bracelets', array('lab', 'richard_cannon', 'urban', 'overnight')),
            'lab-grown-engagement-rings' => array('Lab-Grown Engagement Rings', 'rings', array('lab')),
        );
        // These old landing pages now send visitors to the matching catalog pages.
        $redirects = array(
            'lab-grown-diamond-rings' => 'shop/lab-jewelry/category/rings',
            'lab-grown-engagement-rings' => 'shop/lab-jewelry/rings-style/toi-et-moi',
            'franco-chains' => 'shop/chains/urban/franco-diamond-chains',
            'diamond-bracelet' => 'shop/bracelets/urban/diamond-bracelets',
        );
        if (isset($redirects[$slug])) {
            redirect(base_url($redirects[$slug]), 'location', 301);
            return;
        }
        if (!isset($pages[$slug])) {
            show_404();
            return;
        }

        $page = $pages[$slug];
        $this->show_sql = in_array(strtolower((string) $this->input->get('show_sql')), array('yes', '1', 'true'), true);
        $this->sql_log = array();
        $current_page = max(1, (int) $this->input->get('page'));
        $limit = max(12, min(100, (int) $this->input->get('limit') ?: 24));
        $offset = ($current_page - 1) * $limit;
        $sources = array(
            'lab' => array($this->table_lab, 'Lab Jewelry'),
            'richard_cannon' => array($this->table_rc, 'Signature'),
            'stuller' => array($this->table_stuller, 'Bridal Reserve'),
            'urban' => array($this->table_urban, 'Diamond Bayou Originals'),
            'overnight' => array($this->table_overnight, 'Atelier'),
        );
        $counts = array();
        $filters = array();
        foreach ($page[2] as $source) {
            $table = $sources[$source][0];
            $filters[$source] = $this->landing_where($slug, $source, $this->table_columns($table));
            $counts[$source] = $this->count_where($table, $filters[$source], array());
        }

        $products = array();
        $skip = $offset;
        $need = $limit;
        foreach ($page[2] as $source) {
            $source_total = (int) $counts[$source];
            if ($need <= 0) {
                break;
            }
            if (!$this->show_sql && $skip >= $source_total) {
                $skip -= $source_total;
                continue;
            }
            $take = $this->show_sql ? $need : min($need, $source_total - $skip);
            if ($take <= 0) {
                continue;
            }
            $rows = $this->select_where($sources[$source][0], $filters[$source], array(), $take, $skip, $source);
            foreach ($rows as $row) {
                $products[] = $this->normalize_product($row, $source, $sources[$source][1], array());
            }
            $need -= count($rows);
            $skip = 0;
        }

        $total = array_sum($counts);
        $data = array(
            'category' => $page[1],
            'category_label' => $page[0],
            'page_title' => $page[0],
            'title' => $page[0],
            'listing_path' => $slug,
            'filter_type' => '',
            'filter_slug' => '',
            'products' => $this->attach_detail_urls($products, $page[1]),
            'total' => $total,
            'source_counts' => $counts,
            'query_notes' => array(),
            'debug_sql' => $this->sql_log,
            'show_sql' => $this->show_sql,
            'page' => $current_page,
            'limit' => $limit,
            'total_pages' => max(1, (int) ceil($total / $limit)),
            'is_urban_bracelets' => false,
        );
        if ($this->show_sql) {
            $this->dump_sql_and_die($data);
        }
        $output = $this->load->view('shop/product_listing', $data, true);
        $this->updated_output($output, $data);
    }

    /** The product-page address segment shown to customers (never the supplier's name). */
    private function public_source_slug($source)
    {
        $map = array('overnight' => 'diamond-jewelry', 'richard_cannon' => 'jewelry');
        return isset($map[$source]) ? $map[$source] : $source;
    }

    /** The address shown to customers for a catalog (never the supplier's name). */
    private function public_manufacturer_slug($slug)
    {
        $map = array('overnight' => 'diamond-jewelry', 'richard-cannon' => 'jewelry');
        return isset($map[$slug]) ? $map[$slug] : $slug;
    }

    /** Reseller Type choices: one manufacturer per listing, with a price filter. */
    public function manufacturer_catalog($slug = '', $forced_category = '', $listing_path = '', $forced_facets = array())
    {
        // Public addresses must not reveal supplier names: /affiliate/manufacturer/diamond-jewelry and /jewelry.
        // The old supplier-named addresses keep working by redirecting to the new ones.
        $public_to_internal = array('diamond-jewelry' => 'overnight', 'jewelry' => 'richard-cannon');
        if (isset($public_to_internal[$slug])) {
            $slug = $public_to_internal[$slug];
        } elseif (in_array($slug, array('overnight', 'richard-cannon'), true) && $forced_category === '' && $listing_path === '') {
            $query = isset($_SERVER['QUERY_STRING']) && $_SERVER['QUERY_STRING'] !== '' ? '?' . $_SERVER['QUERY_STRING'] : '';
            redirect(base_url('affiliate/manufacturer/' . $this->public_manufacturer_slug($slug)) . $query, 'location', 301);
            return;
        }
        $manufacturers = array(
            'overnight' => array($this->table_overnight, 'overnight', 'Diamond Jewelry', array('price', 'priceRetail')),
            'lab-jewelry' => array($this->table_lab, 'lab', 'Lab Jewelry', array('list_web_price', 'price')),
            'urban-jewelry' => array($this->table_urban, 'urban', 'Urban Jewelry', array('Lowest Price', 'price', 'List Price (source)')),
            'richard-cannon' => array($this->table_rc, 'richard_cannon', 'Jewelry', array('list_price', 'Sale Price', 'Sale_Price', 'price', 'Price')),
            'stuller' => array($this->table_stuller, 'stuller', 'Bridal Jewelry', array('list_price', 'stuller_showcase_price', 'Sale Price')),
        );
        if (!isset($manufacturers[$slug])) {
            show_404();
            return;
        }

        list($table, $source, $label, $price_candidates) = $manufacturers[$slug];
        $price_column = $this->resolve_col($this->table_columns($table), $price_candidates);
        $min_raw = trim((string) $this->input->get('min_price'));
        $max_raw = trim((string) $this->input->get('max_price'));
        $min_price = is_numeric($min_raw) && (float) $min_raw >= 0 ? (float) $min_raw : null;
        $max_price = is_numeric($max_raw) && (float) $max_raw >= 0 ? (float) $max_raw : null;
        if ($min_price !== null && $max_price !== null && $min_price > $max_price) {
            $max_price = null;
        }
        $where = '1=1';
        $columns = $this->table_columns($table);
        $schema = $this->manufacturer_facet_schema($slug);
        if ($source === 'urban' && $this->resolve_col($columns, array('is_enabled')) !== '') {
            // pieces disabled in Admin > Urban Jewelry must never show to customers
            $where .= ' AND `is_enabled` = 1' . $this->urban_hidden_placeholder_sql();
        }
        if ($slug === 'lab-jewelry') {
            foreach (lab_jewelry_category_options() as $lab_category) {
                $schema['categories'][$lab_category] = $lab_category;
                $schema['facets'][$lab_category] = $schema['common_facets'];
            }
            $lab_category_col = $this->resolve_col($columns, $schema['category_columns']);
            if ($lab_category_col !== '') {
                $safe_table = str_replace('`', '``', $table);
                $safe_col = str_replace('`', '``', $lab_category_col);
                $category_query = $this->db->query("SELECT DISTINCT `{$safe_col}` AS category FROM `{$safe_table}` WHERE `{$safe_col}` IS NOT NULL AND TRIM(`{$safe_col}`) <> '' ORDER BY `{$safe_col}` LIMIT 100");
                if ($category_query) {
                    foreach ($category_query->result_array() as $category_row) {
                        $lab_category = trim((string) $category_row['category']);
                        $schema['categories'][$lab_category] = $lab_category;
                        $schema['facets'][$lab_category] = $schema['common_facets'];
                    }
                }
            }
        }

        $category = $forced_category !== ''
            ? trim((string) $forced_category)
            : trim((string) $this->input->get('category'));
        if (!isset($schema['categories'][$category])) { $category = ''; }
        $category_col = $this->resolve_col($columns, $schema['category_columns']);
        if ($category !== '' && $category_col !== '') {
            $raw_categories = (array) $schema['categories'][$category];
            $escaped = array_map(array($this->db, 'escape'), $raw_categories);
            $where .= ' AND `' . str_replace('`', '``', $category_col) . '` IN (' . implode(',', $escaped) . ')';
        }

        $facet_input = $this->input->get('facet');
        $facet_input = is_array($facet_input) ? $facet_input : array();
        foreach ((array) $forced_facets as $forced_key => $forced_value) {
            if ($forced_value !== '') {
                $facet_input[$forced_key] = $forced_value;
            }
        }
        $facet_controls = array();
        $facet_defs = $category !== '' && isset($schema['facets'][$category]) ? $schema['facets'][$category] : array();
        foreach ($facet_defs as $facet_key => $def) {
            // Price remains a numeric min/max control. Turning thousands of
            // distinct prices into a select menu is not useful to shoppers.
            if (in_array($facet_key, array('price', 'default_price', 'list_web_price'), true)) { continue; }
            $col = $this->resolve_col($columns, $def['columns']);
            if ($col === '' && $facet_key !== 'ring_type' && $facet_key !== 'gemstone_type') { continue; }
            $is_multi = !empty($def['multi']);
            $value = $is_multi
                ? (isset($facet_input[$facet_key]) && is_array($facet_input[$facet_key]) ? array_values(array_filter(array_map('trim', $facet_input[$facet_key]), 'strlen')) : array())
                : (isset($facet_input[$facet_key]) && is_scalar($facet_input[$facet_key]) ? trim((string) $facet_input[$facet_key]) : '');
            $options = $this->manufacturer_facet_options($table, $columns, $slug, $facet_key, $def, $category_col, $schema['categories'][$category]);
            if ($is_multi) { $value = array_values(array_intersect($options, $value)); }
            elseif ($value !== '' && !in_array($value, $options, true)) { $value = ''; }
            if ($value !== '' && $value !== array()) {
                $where .= $this->manufacturer_facet_condition($slug, $facet_key, $col, $columns, $value, $def);
            }
            $facet_controls[] = array('key' => $facet_key, 'label' => $def['label'], 'options' => $options, 'value' => $value, 'multi' => $is_multi);
        }
        if ($price_column !== '') {
            $price_sql = "CAST(REPLACE(REPLACE(`{$price_column}`, ',', ''), '$', '') AS DECIMAL(12,2))";
            if ($min_price !== null) {
                $where .= ' AND ' . $price_sql . ' >= ' . $this->db->escape($min_price);
            }
            if ($max_price !== null) {
                $where .= ' AND ' . $price_sql . ' <= ' . $this->db->escape($max_price);
            }
        }

        $this->show_sql = false;
        $this->sql_log = array();
        $page = max(1, (int) $this->input->get('page'));
        $limit = 24;
        // Do not depend on the persisted family_first flag here. Some older
        // production imports have the family columns but no row marked 1,
        // which made a healthy catalog appear empty. Derive the first SKU of
        // every family from family_key (or SKU/id as a safe fallback).
        $total = $this->count_manufacturer_families($table, $where, array());
        $rows = $this->select_manufacturer_families($table, $where, array(), $limit, ($page - 1) * $limit, $source);
        $products = array();
        foreach ($rows as $row) {
            $product = $this->normalize_product($row, $source, $label, array());
            // The selected Overnight retail column is also the price used by
            // the SQL range filter; don't display a different finalprice
            // variant on this manufacturer listing.
            if ($source === 'overnight' && $price_column !== '' && isset($row[$price_column])) {
                $filtered_price = preg_replace('/[^0-9.]/', '', (string) $row[$price_column]);
                if ($filtered_price !== '' && (float) $filtered_price > 0) {
                    $product['price'] = $filtered_price;
                }
            }
            $products[] = $product;
        }
        $listing_query = array();
        if ($category !== '') { $listing_query['category'] = $category; }
        foreach ($facet_controls as $control) {
            if ($control['value'] !== '' && $control['value'] !== array()) {
                $listing_query['facet'][$control['key']] = $control['value'];
            }
        }
        if ($min_price !== null) { $listing_query['min_price'] = $min_price; }
        if ($max_price !== null) { $listing_query['max_price'] = $max_price; }
        $data = array(
            'category' => 'manufacturer',
            'category_label' => $label,
            'page_title' => $label . (stripos($label, 'Jewelry') === false ? ' Jewelry' : ''),
            'title' => $label . (stripos($label, 'Jewelry') === false ? ' Jewelry' : ''),
            'listing_path' => $listing_path !== '' ? trim($listing_path, '/') : 'affiliate/manufacturer/' . $this->public_manufacturer_slug($slug),
            'listing_query' => $listing_query,
            'filter_type' => '',
            'filter_slug' => '',
            'products' => $this->attach_detail_urls($products, 'manufacturer'),
            'total' => $total,
            'source_counts' => array($source => $total),
            'query_notes' => array(),
            'debug_sql' => array(),
            'show_sql' => false,
            'page' => $page,
            'limit' => $limit,
            'total_pages' => max(1, (int) ceil($total / $limit)),
            'is_urban_bracelets' => false,
            'manufacturer_slug' => $slug,
            'manufacturer_name' => $label,
            'price_filter_available' => $price_column !== '',
            'min_price' => $min_price,
            'max_price' => $max_price,
            'manufacturer_categories' => array_keys($schema['categories']),
            'manufacturer_category' => $category,
            'manufacturer_facets' => $facet_controls,
            'manufacturer_listing_path' => $listing_path !== '' ? trim($listing_path, '/') : 'affiliate/manufacturer/' . $this->public_manufacturer_slug($slug),
        );
        $data['manufacturer_grid'] = $this->load->view('shop/product_listing', $data, true);
        $output = $this->load->view('affiliate/manufacturer_listing', $data, true);
        $this->updated_output($output, $data);
    }

    /** AJAX product grid displayed beside the affiliate Type checkboxes. */
    public function manufacturer_results()
    {
        $available = array(
            'overnight' => array($this->table_overnight, 'overnight', 'Diamond Jewelry', array('price', 'priceRetail')),
            'lab-jewelry' => array($this->table_lab, 'lab', 'Lab Jewelry', array('list_web_price')),
            'urban-jewelry' => array($this->table_urban, 'urban', 'Urban Jewelry', array('Lowest Price', 'price', 'List Price (source)')),
            'richard-cannon' => array($this->table_rc, 'richard_cannon', 'Jewelry', array('list_price', 'Sale Price', 'Sale_Price', 'price', 'Price')),
            'stuller' => array($this->table_stuller, 'stuller', 'Bridal Jewelry', array('list_price', 'stuller_showcase_price', 'Sale Price')),
        );
        $requested = $this->input->get('sources');
        $requested = is_array($requested) ? array_values(array_unique($requested)) : array();
        $sources = array_values(array_intersect(array_keys($available), $requested));
        if (!$sources) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array('html' => '<p>Select a manufacturer under Type.</p>')));
            return;
        }

        $min_raw = trim((string) $this->input->get('min_price'));
        $max_raw = trim((string) $this->input->get('max_price'));
        $min_price = is_numeric($min_raw) && (float) $min_raw >= 0 ? (float) $min_raw : null;
        $max_price = is_numeric($max_raw) && (float) $max_raw >= 0 ? (float) $max_raw : null;
        if ($min_price !== null && $max_price !== null && $min_price > $max_price) {
            $max_price = null;
        }
        $page = max(1, (int) $this->input->get('page'));
        $limit = 24;
        $offset = ($page - 1) * $limit;
        $this->show_sql = false;
        $this->sql_log = array();
        $filters = array();
        $counts = array();
        $price_cols = array();
        $category_input = $this->input->get('manufacturer_category');
        $facet_input = $this->input->get('manufacturer_facet');
        $category_input = is_array($category_input) ? $category_input : array();
        $facet_input = is_array($facet_input) ? $facet_input : array();
        $search = trim((string) $this->input->get('manufacturer_search'));
        $filter_groups = array();
        foreach ($sources as $key) {
            $entry = $available[$key];
            $columns = $this->table_columns($entry[0]);
            $price_cols[$key] = $this->resolve_col($columns, $entry[3]);
            $filters[$key] = '1=1';
            $schema = $this->manufacturer_facet_schema($key);
            if ($key === 'urban-jewelry' && $this->resolve_col($columns, array('is_enabled')) !== '') {
                $filters[$key] .= ' AND `is_enabled` = 1' . $this->urban_hidden_placeholder_sql();
            }
            if ($key === 'lab-jewelry') {
                foreach (lab_jewelry_category_options() as $lab_category) {
                    $schema['categories'][$lab_category] = $lab_category;
                    $schema['facets'][$lab_category] = $schema['common_facets'];
                }
                $lab_category_col = $this->resolve_col($columns, $schema['category_columns']);
                if ($lab_category_col !== '') {
                    $safe_table = str_replace('`', '``', $entry[0]);
                    $safe_col = str_replace('`', '``', $lab_category_col);
                    $category_query = $this->db->query("SELECT DISTINCT `{$safe_col}` AS category FROM `{$safe_table}` WHERE `{$safe_col}` IS NOT NULL AND TRIM(`{$safe_col}`) <> '' ORDER BY `{$safe_col}` LIMIT 100");
                    if ($category_query) {
                        foreach ($category_query->result_array() as $category_row) {
                            $lab_category = trim((string) $category_row['category']);
                            $schema['categories'][$lab_category] = $lab_category;
                            $schema['facets'][$lab_category] = $schema['common_facets'];
                        }
                    }
                }
            }
            $category = isset($category_input[$key]) && is_scalar($category_input[$key])
                ? trim((string) $category_input[$key]) : '';
            if (!isset($schema['categories'][$category])) { $category = ''; }
            $selected = isset($facet_input[$key]) && is_array($facet_input[$key]) ? $facet_input[$key] : array();
            $category_col = $this->resolve_col($columns, $schema['category_columns']);
            if ($category !== '' && $category_col !== '') {
                $raw_categories = (array) $schema['categories'][$category];
                $escaped = array();
                foreach ($raw_categories as $raw_category) { $escaped[] = $this->db->escape($raw_category); }
                $filters[$key] .= ' AND `' . str_replace('`', '``', $category_col) . '` IN (' . implode(',', $escaped) . ')';
            }
            if ($search !== '') {
                $search_parts = array();
                foreach (array('sku', 'entity_id', 'style_no', 'Internal_Reference', 'name', 'Name', 'product_name') as $candidate) {
                    $col = $this->resolve_col($columns, array($candidate));
                    if ($col !== '') {
                        $search_parts[$col] = '`' . str_replace('`', '``', $col) . '` LIKE '
                            . $this->db->escape('%' . $this->db->escape_like_str($search) . '%');
                    }
                }
                if ($search_parts) { $filters[$key] .= ' AND (' . implode(' OR ', $search_parts) . ')'; }
            }
            $facet_defs = $category !== '' && isset($schema['facets'][$category]) ? $schema['facets'][$category] : array();
            $facet_controls = array();
            foreach ($facet_defs as $facet_key => $def) {
                $is_multi = !empty($def['multi']);
                if ($is_multi) {
                    $raw_values = isset($selected[$facet_key]) && is_array($selected[$facet_key]) ? $selected[$facet_key] : array();
                    $value = array_values(array_filter(array_map('trim', array_filter($raw_values, 'is_scalar')), 'strlen'));
                } else {
                    $value = isset($selected[$facet_key]) && is_scalar($selected[$facet_key])
                        ? trim((string) $selected[$facet_key]) : '';
                }
                $col = $this->resolve_col($columns, $def['columns']);
                if ($col === '' && $facet_key !== 'ring_type' && $facet_key !== 'gemstone_type') { continue; }
                $options = $this->manufacturer_facet_options($entry[0], $columns, $key, $facet_key, $def, $category_col, $schema['categories'][$category]);
                if ($is_multi) { $value = array_values(array_intersect($options, $value)); }
                elseif ($value !== '' && !in_array($value, $options, true)) { $value = ''; }
                if ($value !== '' && $value !== array()) {
                    $filters[$key] .= $this->manufacturer_facet_condition($key, $facet_key, $col, $columns, $value, $def);
                }
                $facet_controls[] = array('key' => $facet_key, 'label' => $def['label'], 'options' => $options, 'value' => $value, 'multi' => $is_multi);
            }
            $filter_groups[] = array('source' => $key, 'label' => $entry[2], 'categories' => array_keys($schema['categories']),
                'category' => $category, 'facets' => $facet_controls);
            if ($min_price !== null || $max_price !== null) {
                if ($price_cols[$key] === '') {
                    $filters[$key] = '1=0';
                } else {
                    $price_sql = "CAST(REPLACE(REPLACE(`{$price_cols[$key]}`, ',', ''), '$', '') AS DECIMAL(12,2))";
                    if ($min_price !== null) { $filters[$key] .= ' AND ' . $price_sql . ' >= ' . $this->db->escape($min_price); }
                    if ($max_price !== null) { $filters[$key] .= ' AND ' . $price_sql . ' <= ' . $this->db->escape($max_price); }
                }
            }
            $counts[$key] = $this->count_where($entry[0], $filters[$key], array());
        }

        $products = array();
        $skip = $offset;
        $need = $limit;
        foreach ($sources as $key) {
            if ($need <= 0) { break; }
            $source_total = (int) $counts[$key];
            if ($skip >= $source_total) { $skip -= $source_total; continue; }
            $entry = $available[$key];
            $rows = $this->select_where($entry[0], $filters[$key], array(), min($need, $source_total - $skip), $skip, $entry[1]);
            foreach ($rows as $row) {
                $product = $this->normalize_product($row, $entry[1], $entry[2], array());
                if ($entry[1] === 'overnight' && $price_cols[$key] !== '' && isset($row[$price_cols[$key]])) {
                    $filtered_price = preg_replace('/[^0-9.]/', '', (string) $row[$price_cols[$key]]);
                    if ($filtered_price !== '' && (float) $filtered_price > 0) { $product['price'] = $filtered_price; }
                }
                $products[] = $product;
            }
            $need -= count($rows);
            $skip = 0;
        }
        $total = array_sum($counts);
        $listing_query = array('sources' => $sources);
        if ($min_price !== null) { $listing_query['min_price'] = $min_price; }
        if ($max_price !== null) { $listing_query['max_price'] = $max_price; }
        $data = array(
            'category' => 'manufacturer',
            'category_label' => 'Manufacturer Products',
            'page_title' => 'Manufacturer Products',
            'listing_path' => 'affiliate',
            'listing_query' => $listing_query,
            'filter_type' => '',
            'filter_slug' => '',
            'products' => $this->attach_detail_urls($products, 'manufacturer'),
            'total' => $total,
            'source_counts' => $counts,
            'query_notes' => array(),
            'debug_sql' => array(),
            'show_sql' => false,
            'page' => $page,
            'limit' => $limit,
            'total_pages' => max(1, (int) ceil($total / $limit)),
            'is_urban_bracelets' => false,
        );
        $html = $this->load->view('shop/product_listing', $data, true);
        $filters_html = $this->load->view('affiliate/manufacturer_filters', array('groups' => $filter_groups, 'search' => $search), true);
        $this->output->set_content_type('application/json')->set_output(json_encode(array('html' => $html, 'filters_html' => $filters_html), JSON_INVALID_UTF8_SUBSTITUTE));
    }

    private function manufacturer_facet_schema($source)
    {
        if ($source === 'overnight') {
            $all = array(
                'ring_type' => array('label' => 'Ring Type / Collection', 'columns' => array('categoryvalue')),
                'style' => array('label' => 'Style', 'columns' => array('Category')),
                'metal_type' => array('label' => 'Metal Type', 'columns' => array('metalType')),
                'metal_color' => array('label' => 'Metal Color', 'columns' => array('metalColor')),
                'finish_level' => array('label' => 'Finish Level', 'columns' => array('finishLevel')),
                'center_shape' => array('label' => 'Center Stone Shape', 'columns' => array('CenterShape')),
                'gemstone_type' => array('label' => 'Gemstone Type', 'columns' => array('GemstoneType1')),
                'ring_size' => array('label' => 'Ring Size', 'columns' => array('FingerSize')),
                'diamond_weight' => array('label' => 'Total Diamond Weight', 'columns' => array('TotalDiamondWeight')),
                'price' => array('label' => 'Price', 'columns' => array('Price', 'price', 'list_web_price')),
            );
            return array('category_columns' => array('ProductClass'),
                'categories' => array('Rings' => 'RING', 'Pendants' => 'PENDANT', 'Earrings' => 'EARRING', 'Bracelets' => 'BRACELET', 'Necklaces' => 'NECKLACE'),
                'facets' => array(
                    'Rings' => $all,
                    'Pendants' => array_diff_key($all, array_flip(array('ring_size'))),
                    'Earrings' => array_diff_key($all, array_flip(array('ring_size'))),
                    'Bracelets' => array_diff_key($all, array_flip(array('center_shape', 'ring_size'))),
                    'Necklaces' => array_diff_key($all, array_flip(array('center_shape', 'ring_size'))),
                ));
        }
        if ($source === 'urban-jewelry') {
            $all = array(
                'style' => array('label' => 'Style / Sub-Type', 'columns' => array('Sub-Type', 'style_sub_type', 'sub_type')),
                'metal_color' => array('label' => 'Metal Color', 'columns' => array('metal_color')),
                'karat' => array('label' => 'Karat / Purity', 'columns' => array('karat')),
                'stone_type' => array('label' => 'Stone Type', 'columns' => array('stone_type')),
                'stone_shape' => array('label' => 'Stone Shape', 'columns' => array('stone_shape')),
                'stone_color' => array('label' => 'Stone Color', 'columns' => array('stone_color')),
                'stone_clarity' => array('label' => 'Stone Clarity', 'columns' => array('stone_clarity')),
                'width_mm' => array('label' => 'Chain Width', 'columns' => array('width_mm')),
                'length_range' => array('label' => 'Chain Length', 'columns' => array('length_range')),
                'gender' => array('label' => 'Gender', 'columns' => array('gender')),
                'price' => array('label' => 'Price', 'columns' => array('price')),
            );
            return array('category_columns' => array('menu_category'),
                'categories' => array('Pendants' => 'Pendants', 'Chains' => 'Chains', 'Bracelets' => 'Bracelets'),
                'facets' => array(
                    'Pendants' => array_diff_key($all, array_flip(array('width_mm', 'length_range'))),
                    'Chains' => array_diff_key($all, array_flip(array('stone_shape', 'stone_color', 'stone_clarity'))),
                    'Bracelets' => array_diff_key($all, array_flip(array('width_mm', 'length_range'))),
                ));
        }
        if ($source === 'richard-cannon') {
            $all = array(
                'metal_type' => array('label' => 'Metal Type', 'columns' => array('x_metal_content')),
                'shape' => array('label' => 'Diamond Shape', 'columns' => array('x_shape')),
                'color' => array('label' => 'Diamond Color', 'columns' => array('x_color')),
                'setting_type' => array('label' => 'Setting Type', 'columns' => array('x_setting_type')),
                'gemstone' => array('label' => 'Gemstone', 'columns' => array('x_stone_type')),
                'size' => array('label' => 'Size / Length', 'columns' => array('x_size')),
                'chain_style' => array('label' => 'Chain Style', 'columns' => array('x_chain_type')),
                'clasp_type' => array('label' => 'Clasp Type', 'columns' => array('x_clasp')),
                'back_type' => array('label' => 'Back Type', 'columns' => array('x_backing')),
                'price' => array('label' => 'Price', 'columns' => array('list_price', 'Sale Price', 'Sale_Price', 'Price')),
            );
            $keys = array(
                'Rings' => array('metal_type','shape','color','setting_type','gemstone','size','price'),
                'Chains' => array('metal_type','chain_style','clasp_type','size','price'),
                'Bracelets' => array('metal_type','chain_style','clasp_type','setting_type','gemstone','size','price'),
                'Earrings' => array('metal_type','shape','color','setting_type','back_type','gemstone','price'),
                'Necklaces' => array('metal_type','chain_style','clasp_type','setting_type','shape','gemstone','size','price'),
                'Bangles' => array('metal_type','clasp_type','size','price'),
                'Anklets' => array('metal_type','chain_style','clasp_type','size','price'),
                'Pendants' => array('metal_type','shape','chain_style','setting_type','gemstone','price'),
                'Toe Rings' => array('metal_type','shape','setting_type','price'),
            );
            $facets = array();
            foreach ($keys as $category => $fields) { $facets[$category] = array_intersect_key($all, array_flip($fields)); }
            return array('category_columns' => array('category_name', 'Category', 'x_category'),
                'categories' => array_combine(array_keys($keys), array_keys($keys)), 'facets' => $facets);
        }
        if ($source === 'stuller') {
            $all = array(
                'metal_type' => array('label' => 'Metal Type', 'columns' => array('name', 'Name')),
                'center_shape' => array('label' => 'Center Stone Shape', 'columns' => array('stuller_center_stone_shape', 'Center Stone Shape')),
                'description' => array('label' => 'Band / Ring Style (raw)', 'columns' => array('stuller_group_description', 'Group Description')),
                'style_tag' => array('label' => 'Style Tag', 'columns' => array('stuller_group_description', 'Group Description'), 'multi' => true),
                'product_type' => array('label' => 'Component Type', 'columns' => array('stuller_product_type', 'ProductType')),
                'price' => array('label' => 'Price', 'columns' => array('list_price', 'stuller_showcase_price', 'Sale Price')),
            );
            $facets = array(
                'Engagement Rings' => $all,
                'Wedding Bands' => $all,
                'Chains' => array_diff_key($all, array('style_tag' => true)),
                'Diamonds (Stuller)' => array_diff_key($all, array('metal_type' => true, 'style_tag' => true)),
                'Lab-Grown Diamonds' => array_diff_key($all, array('product_type' => true)),
            );
            $facets['Chains']['description']['label'] = 'Description / Sub-Type';
            $facets['Chains']['product_type']['label'] = 'Chain / Component Type';
            $facets['Diamonds (Stuller)']['center_shape']['label'] = 'Shape';
            $facets['Diamonds (Stuller)']['description']['label'] = 'Description / Sub-Type';
            $facets['Diamonds (Stuller)']['product_type']['label'] = 'Product Type';
            return array('category_columns' => array('stuller_category', 'Category'),
                'categories' => array(
                    'Engagement Rings' => array('Engagements-Rings'),
                    'Wedding Bands' => array('Wedding-Bands', 'Jewelry'),
                    'Chains' => array('Chains'),
                    'Diamonds (Stuller)' => array('Diamonds'),
                    'Lab-Grown Diamonds' => array('Lab-grown-diamonds'),
                ), 'facets' => $facets);
        }
        // Lab categories are read from the product table so newly imported
        // jewelry categories appear without another code change.
        return array('category_columns' => array('category', 'category_name'), 'categories' => array(), 'facets' => array(),
            'common_facets' => lab_jewelry_filter_definitions(false));
    }

    private function manufacturer_facet_options($table, $columns, $source, $key, $def, $category_col, $category)
    {
        $overnight_price = array('Under $250','$250 - $499','$500 - $999','$1,000 - $1,999','$2,000 - $3,999','$4,000 - $7,999','$8,000 & Up');
        $urban_price = array('Under $50','$50 - $99','$100 - $199','$200 - $349','$350 - $499','$500 - $749','$750 & Up');
        if ($key === 'price' && $source === 'overnight') { return $overnight_price; }
        if ($key === 'price' && $source === 'urban-jewelry') { return $urban_price; }
        if ($key === 'price' && $source === 'stuller') { return array('Under $250','$250 - $499','$500 - $999','$1,000 - $1,999','$2,000 - $3,999','$4,000 - $7,999','$8,000 - $15,999','$16,000 & Up'); }
        if ($key === 'diamond_weight') { return array('Under 0.25ct','0.25 - 0.49ct','0.50 - 0.99ct','1.00 - 1.99ct','2.00 - 4.99ct','5.00 - 9.99ct','10.00ct & Up'); }
        if ($key === 'gender') { return array('Men', 'Women', 'Unisex'); }
        if ($source === 'stuller' && $key === 'metal_type') { return array('10K Rose Gold','10K White Gold','10K Yellow Gold','14K Rose Gold','14K White Gold','14K Yellow Gold','18K Rose Gold','18K White Gold','18K Yellow Gold','22K Gold','24K Gold','Platinum','Palladium','Sterling Silver','Silver','Two-Tone','Tri-Tone'); }
        if ($source === 'stuller' && $key === 'style_tag') { return array('Solitaire','Halo','Accented','Channel','Pavé','Pave','Vintage','Twisted','Shank','Peg','Baguette','Three Stone','Anniversary','Wedding','Engagement','Band','Eternity','Cathedral','Bypass','Split','Bezel','Prong'); }
        if ($source === 'lab-jewelry' && !empty($def['range'])) { return array_keys(lab_jewelry_filter_buckets($key)); }
        if ($key === 'gemstone_type') {
            $branches = array();
            for ($i = 1; $i <= 10; $i++) {
                $slot = $this->resolve_col($columns, array('GemstoneType' . $i));
                if ($slot !== '') { $branches[] = 'SELECT `' . str_replace('`', '``', $slot) . '` AS v FROM `'
                    . str_replace('`', '``', $table) . '` WHERE `'
                    . str_replace('`', '``', $category_col) . '` = ' . $this->db->escape($category); }
            }
            if (!$branches) { return array(); }
            $query = $this->db->query('SELECT DISTINCT v FROM (' . implode(' UNION ALL ', $branches)
                . ") gemstones WHERE v IS NOT NULL AND TRIM(v) <> '' ORDER BY v ASC LIMIT 500");
            $values = array();
            if ($query) { foreach ($query->result_array() as $row) { $values[] = trim((string) $row['v']); } }
            return $values;
        }
        $col = $this->resolve_col($columns, $def['columns']);
        if ($col === '') { return array(); }
        $expr = '`' . str_replace('`', '``', $col) . '`';
        if ($key === 'ring_type') { $expr = "SUBSTRING_INDEX(SUBSTRING_INDEX({$expr}, ',', 1), '/', 1)"; }
        $where = '1=1';
        if ($category_col !== '') {
            $raw_categories = (array) $category;
            $escaped = array();
            foreach ($raw_categories as $raw_category) { $escaped[] = $this->db->escape($raw_category); }
            $where = '`' . str_replace('`', '``', $category_col) . '` IN (' . implode(',', $escaped) . ')';
        }
        $safe = str_replace('`', '``', $table);
        $sql = "SELECT DISTINCT {$expr} AS v FROM `{$safe}` WHERE {$where} AND {$expr} IS NOT NULL AND TRIM({$expr}) <> '' ORDER BY v ASC LIMIT 500";
        $query = $this->db->query($sql);
        $values = array();
        if ($query) { foreach ($query->result_array() as $row) { $values[] = trim((string) $row['v']); } }
        return $values;
    }

    private function manufacturer_facet_condition($source, $key, $col, $columns, $value, $def)
    {
        $safe_col = '`' . str_replace('`', '``', $col) . '`';
        if ($source === 'stuller' && $key === 'metal_type') {
            // Stuller product names start with the metal description. Keep
            // this as a prefix match so MySQL can use the name index.
            return ' AND ' . $safe_col . ' LIKE ' . $this->db->escape($this->db->escape_like_str($value) . '%');
        }
        if ($source === 'stuller' && $key === 'style_tag') {
            $parts = array();
            foreach ((array) $value as $tag) {
                $parts[] = $safe_col . ' LIKE ' . $this->db->escape('%' . $this->db->escape_like_str($tag) . '%');
            }
            return $parts ? ' AND (' . implode(' OR ', $parts) . ')' : '';
        }
        if ($source === 'lab-jewelry' && !empty($def['range'])) {
            $buckets = lab_jewelry_filter_buckets($key);
            if (!isset($buckets[$value])) { return ''; }
            list($min, $max) = $buckets[$value];
            $expr = lab_jewelry_numeric_expression($col);
            $parts = array();
            if ($min !== null) { $parts[] = $expr . ' >= ' . $this->db->escape($min); }
            if ($max !== null) { $parts[] = $expr . ' < ' . $this->db->escape($max); }
            return $parts ? ' AND ' . implode(' AND ', $parts) : '';
        }
        if ($key === 'ring_type') { return " AND SUBSTRING_INDEX(SUBSTRING_INDEX({$safe_col}, ',', 1), '/', 1) = " . $this->db->escape($value); }
        $buckets = array();
        if ($key === 'diamond_weight') { $buckets = array('Under 0.25ct'=>array(null,.25),'0.25 - 0.49ct'=>array(.25,.5),'0.50 - 0.99ct'=>array(.5,1),'1.00 - 1.99ct'=>array(1,2),'2.00 - 4.99ct'=>array(2,5),'5.00 - 9.99ct'=>array(5,10),'10.00ct & Up'=>array(10,null)); }
        if ($key === 'price' && $source === 'overnight') { $buckets = array('Under $250'=>array(null,250),'$250 - $499'=>array(250,500),'$500 - $999'=>array(500,1000),'$1,000 - $1,999'=>array(1000,2000),'$2,000 - $3,999'=>array(2000,4000),'$4,000 - $7,999'=>array(4000,8000),'$8,000 & Up'=>array(8000,null)); }
        if ($key === 'price' && $source === 'urban-jewelry') { $buckets = array('Under $50'=>array(null,50),'$50 - $99'=>array(50,100),'$100 - $199'=>array(100,200),'$200 - $349'=>array(200,350),'$350 - $499'=>array(350,500),'$500 - $749'=>array(500,750),'$750 & Up'=>array(750,null)); }
        if ($key === 'price' && $source === 'stuller') { $buckets = array('Under $250'=>array(null,250),'$250 - $499'=>array(250,500),'$500 - $999'=>array(500,1000),'$1,000 - $1,999'=>array(1000,2000),'$2,000 - $3,999'=>array(2000,4000),'$4,000 - $7,999'=>array(4000,8000),'$8,000 - $15,999'=>array(8000,16000),'$16,000 & Up'=>array(16000,null)); }
        if (isset($buckets[$value])) {
            list($min, $max) = $buckets[$value];
            $parts = array();
            if ($min !== null) { $parts[] = "CAST({$safe_col} AS DECIMAL(12,2)) >= " . $this->db->escape($min); }
            if ($max !== null) { $parts[] = "CAST({$safe_col} AS DECIMAL(12,2)) < " . $this->db->escape($max); }
            return ' AND ' . implode(' AND ', $parts);
        }
        if ($key === 'gender') { return ' AND ' . $safe_col . ' LIKE ' . $this->db->escape('%' . $this->db->escape_like_str($value) . '%'); }
        if ($key === 'gemstone_type') {
            $parts = array();
            for ($i = 1; $i <= 10; $i++) {
                $slot = $this->resolve_col($columns, array('GemstoneType' . $i));
                if ($slot !== '') { $parts[] = '`' . str_replace('`', '``', $slot) . '` = ' . $this->db->escape($value); }
            }
            return $parts ? ' AND (' . implode(' OR ', $parts) . ')' : '';
        }
        return ' AND ' . $safe_col . ' = ' . $this->db->escape($value);
    }

    private function landing_where($slug, $source, $cols)
    {
        $column = function ($candidates) use ($cols) {
            $name = $this->resolve_col($cols, $candidates);
            return $name === '' ? '' : '`' . $name . '`';
        };
        $like = function ($candidates, $term) use ($cols) {
            $parts = array();
            foreach ($candidates as $candidate) {
                $name = $this->resolve_col($cols, array($candidate));
                if ($name !== '') {
                    $parts[$name] = '`' . $name . '` LIKE ' . $this->db->escape('%' . $term . '%');
                }
            }
            return $parts ? '(' . implode(' OR ', $parts) . ')' : '1=0';
        };

        if ($source === 'lab') {
            $category = $column(array('category'));
            $stone = $column(array('stone_type'));
            if ($category === '' || $stone === '') {
                return '1=0';
            }
            $where = $category . ' = ' . $this->db->escape($slug === 'diamond-bracelet' ? 'Bracelets' : 'Rings')
                . ' AND ' . $stone . ' LIKE ' . $this->db->escape('%Diamond%');
            if ($slug === 'bezel-engagement-ring') {
                $where .= ' AND ' . $like(array('sub_type', 'product_name'), 'Bezel');
            } elseif ($slug === 'lab-grown-engagement-rings') {
                $style = $column(array('sub_type'));
                $styles = "'Solitaire','Halo','Hidden Halo','Side Stone','Three Stone','3 Stone','Bezel','Vintage','Prong','Fancy Shape'";
                $style_match = $style === '' ? '1=0' : $style . ' IN (' . $styles . ')';
                $where .= ' AND (' . $style_match . ' OR '
                    . $like(array('product_name'), 'Engagement') . ')';
            }
            return $where;
        }

        if ($source === 'stuller') {
            $type = $column(array('stuller_product_type', 'ProductType'));
            if ($type === '') {
                return '1=0';
            }
            if ($slug === 'bezel-engagement-ring') {
                $category = $column(array('stuller_category'));
                return $category === '' ? '1=0' : $category . " = 'Engagements-Rings' AND " . $type
                    . " = 'Rings' AND " . $like(array('product_name', 'name', 'Name', 'stuller_group_description'), 'Bezel');
            }
            $is_chain = $slug === 'franco-chains';
            return $type . ' = ' . $this->db->escape($is_chain ? 'Chains' : 'Bracelets')
                . ' AND ' . $like(array('product_name', 'name', 'Name', 'stuller_group_description'), $is_chain ? 'Franco' : 'Diamond');
        }

        if ($source === 'richard_cannon') {
            $category = $column(array('category_name', 'Category'));
            if ($category === '') {
                return '1=0';
            }
            if ($slug === 'bezel-engagement-ring') {
                return $category . " IN ('Rings','Engagement Rings') AND "
                    . $like(array('name', 'Name'), 'Bezel');
            }
            $is_chain = $slug === 'franco-chains';
            return $category . ' = ' . $this->db->escape($is_chain ? 'Chains' : 'Bracelets')
                . ' AND ' . $like(array('name', 'Name'), $is_chain ? 'Franco' : 'Diamond');
        }

        if ($source === 'urban') {
            $category = $column(array('menu_category', 'Category'));
            $is_chain = $slug === 'franco-chains';
            $name_match = $like(array('product_name', 'Product Name'), $is_chain ? 'Franco' : 'Bracelet');
            if ($category !== '') {
                $name_match = '(' . $category . ' LIKE ' . $this->db->escape($is_chain ? '%Chain%' : '%Bracelet%')
                    . ' OR ' . $name_match . ')';
            }
            return $name_match . ' AND ' . $like(array('product_name', 'Product Name', 'stone_type'), $is_chain ? 'Franco' : 'Diamond');
        }

        if ($source === 'overnight') {
            $class = $column(array('ProductClass'));
            $is_bezel = $slug === 'bezel-engagement-ring';
            return $class === '' ? '1=0' : $class . ' = ' . $this->db->escape($is_bezel ? 'RING' : 'BRACELET')
                . ' AND ' . $like(array('name', 'Name'), $is_bezel ? 'Bezel' : 'Diamond');
        }
        return '1=0';
    }

    /**
     * Internal product detail page for Urban Jewelry items — keeps
     * customers on-site instead of "View More Details" sending them to the
     * external wholesale sourcing URL (product_url), which is what the
     * page did before this existed. New/self-contained rather than
     * following the legacy collection_detail_inventory /
     * overnight_mounting_details pattern, which is tightly coupled to
     * serialized "global_fields" data and other structures that don't
     * exist on urban_jewelry's simpler, single-table schema.
     */
    public function urban_jewelry_details($id = 0)
    {
        $id = (int) $id;
        if ($id <= 0) {
            show_404();
            return;
        }

        $row = $this->db->query('SELECT * FROM `urban_jewelry` WHERE id = ? AND is_enabled = 1' . $this->urban_hidden_placeholder_sql(), array($id))->row_array();
        if (!$row) {
            show_404();
            return;
        }

        $cols = $this->table_columns($this->table_urban);
        $product = $this->normalize_product($row, 'urban', 'Diamond Bayou Originals', $cols);
        $family_variants = $this->load_family_variants($this->table_urban, 'urban', $row, 'Diamond Bayou Originals');
        $related_products = $this->related_jewelry_products($this->table_urban, 'urban', 'Diamond Bayou Originals', $row);

        $data = array(
            'title'      => $product['name'] !== '' ? $product['name'] : 'Diamond Bayou Originals',
            'page_title' => $product['name'],
            'product'    => $product,
            'back_url'   => SITE_URL . 'shop/urban-jewelry',
            'family_variants' => $family_variants,
            'related_products' => $related_products,
        );

        $output = $this->load->view('shop/urban_product_detail', $data, true);
        $this->updated_output($output, $data);
    }

    private function slugify($text)
    {
        $text = strtolower(trim((string) $text));
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        return trim($text, '-');
    }

    /**
     * Every category page's product list goes through this one spot, so
     * "View More Details" / Add to Cart wiring only needs to live here
     * instead of in every individual fetch_*() function that builds a
     * products array (union-based ones build raw arrays; normalize_product()
     * doesn't set detail_url outside 'urban'). Urban Jewelry already sets
     * its own detail_url in normalize_product() and is left alone; the
     * synthetic 'diamond_*' keys used only by Clearance's small dev_*
     * diamond tables aren't in product_details()'s table map and are
     * skipped rather than pointing at a nonexistent page.
     */
    private function attach_detail_urls($products, $listing_category = '')
    {
        $table_map = array(
            'richard_cannon' => $this->table_rc,
            'overnight'      => $this->table_overnight,
            'stuller'        => $this->table_stuller,
            'diamonds'       => $this->table_diamonds,
            'lab'            => $this->table_lab,
            'urban'          => $this->table_urban,
        );

        // Hydrate media/spec fields in one query per source. UNION listing
        // queries intentionally return narrow rows, so without this step the
        // quick view can only show one image and cannot expose video.
        $ids_by_source = array();
        foreach ($products as $p) {
            $source = isset($p['source']) ? $p['source'] : '';
            $id = isset($p['id']) ? (int) $p['id'] : 0;
            if ($id > 0 && isset($table_map[$source])) {
                $ids_by_source[$source][$id] = $id;
            }
        }

        $rows_by_source = array();
        foreach ($ids_by_source as $source => $ids) {
            $table = str_replace('`', '``', $table_map[$source]);
            $id_list = implode(',', array_map('intval', array_values($ids)));
            if ($id_list === '') {
                continue;
            }
            try {
                $query = $this->db->query("SELECT * FROM `{$table}` WHERE `id` IN ({$id_list})");
                if ($query) {
                    foreach ($query->result_array() as $row) {
                        $rows_by_source[$source][(int) $row['id']] = $row;
                    }
                }
            } catch (Exception $e) {
                // Keep basic listing cards available if one optional media
                // hydration query fails on a vendor-specific schema.
            }
        }

        $routable = array('richard_cannon', 'stuller', 'diamonds', 'lab');
        $finder_detail_tables = array(
            'finder_natural' => 'dev_natural_diamonds',
            'finder_lab' => 'dev_lab_diamonds',
            'finder_colored' => 'dev_color_natural_diamonds',
            'finder_labcolored' => 'dev_color_lab_diamonds',
        );
        foreach ($products as &$p) {
            $source = isset($p['source']) ? $p['source'] : '';
            $id = isset($p['id']) ? (int) $p['id'] : 0;
            if (isset($finder_detail_tables[$source]) || $source === 'builder_diamonds') {
                $shape = strtolower(trim(isset($p['shape']) ? (string) $p['shape'] : ''));
                $shape_codes = array('b'=>'round', 'pr'=>'princess', 'c'=>'cushion', 'r'=>'radiant', 'e'=>'emerald', 'p'=>'pear', 'o'=>'oval', 'as'=>'asscher', 'm'=>'marquise', 'h'=>'heart');
                if (isset($shape_codes[$shape])) $shape = $shape_codes[$shape];
                $shape = preg_replace('/[^a-z]/', '', $shape);
                if ($shape !== '') {
                    $p['image_fallback'] = SITE_URL . 'images/shapes_images/' . $shape . '.jpg';
                    if (empty($p['image']) || stripos((string)$p['image'], 'cheapengagementrings.xyz') !== false) {
                        $p['image'] = $p['image_fallback'];
                    }
                }
            }

            if (empty($p['detail_url']) && $id > 0) {
                if (isset($finder_detail_tables[$source])) {
                    $p['detail_url'] = SITE_URL . 'diamonds/diamond-detail/' . $id
                        . '?diamond=' . rawurlencode($finder_detail_tables[$source]);
                } elseif ($source === 'builder_diamonds' && !empty($p['sku'])) {
                    $p['detail_url'] = SITE_URL . 'diamonds/diamond_detail/'
                        . rawurlencode((string) $p['sku']) . '/false?diamond=dev_index';
                } elseif ($source === 'overnight') {
                    // Use the shared media-aware PDP. The legacy collection
                    // page does not read imported video1..video4 fields.
                    $p['detail_url'] = SITE_URL . 'shop/product_details/diamond-jewelry/' . $id;
                } elseif ($source === 'urban') {
                    // Urban Jewelry has its own on-site detail page (also used by search results).
                    $p['detail_url'] = SITE_URL . 'shop/urban_jewelry_details/' . $id;
                } elseif (in_array($source, $routable, true)) {
                    $p['detail_url'] = SITE_URL . 'shop/product_details/' . $this->public_source_slug($source) . '/' . $id;
                    if (in_array($listing_category, array('rings', 'earrings', 'bracelets', 'pendants', 'necklaces', 'wedding-bands'), true)) {
                        $p['detail_url'] .= '?from=' . rawurlencode($listing_category);
                    }
                }
            }

            if ($id > 0 && isset($rows_by_source[$source][$id])) {
                $row = $rows_by_source[$source][$id];
                $full_product = $this->normalize_product($row, $source, isset($p['source_label']) ? $p['source_label'] : '', array());
                if (!empty($full_product['sku'])) {
                    $p['sku'] = $full_product['sku'];
                }
                if (!empty($full_product['name'])) {
                    $p['name'] = $full_product['name'];
                }
                if (!empty($full_product['price']) && (float) str_replace(',', '', $full_product['price']) > 0) {
                    $p['price'] = $full_product['price'];
                }
                if (!empty($full_product['image_fallback'])) {
                    $p['image_fallback'] = $full_product['image_fallback'];
                }
                $media = $this->extract_product_media($row, $source);
                if (!empty($media['gallery'])) {
                    $p['gallery'] = $media['gallery'];
                    $p['image'] = $media['gallery'][0];
                } elseif (!empty($full_product['image_fallback'])) {
                    $p['image'] = $full_product['image_fallback'];
                    $p['gallery'] = array($p['image']);
                }
                if (!empty($media['video'])) {
                    $p['video'] = $media['video'];
                }
                $p['detail_specs'] = $this->product_detail_specs($source, $row);
            }

            if (empty($p['gallery']) && !empty($p['image'])) {
                $p['gallery'] = array($p['image']);
            }
        }
        unset($p);

        // UNION-based category queries cannot apply family_first uniformly
        // across mixed vendor schemas. Hydration above supplies family_key,
        // so remove any remaining same-family cards before rendering.
        $unique = array();
        foreach ($products as $product) {
            $source = isset($product['source']) ? $product['source'] : '';
            $family = isset($product['family_key']) ? trim((string) $product['family_key']) : '';
            $fallback = isset($product['id']) ? (string) $product['id'] : md5(serialize($product));
            $key = $source . '|' . ($family !== '' ? $family : $fallback);
            if (!isset($unique[$key])) {
                $unique[$key] = $product;
            }
        }
        return array_values($unique);
    }

    /**
     * Internal product detail page for Richard Cannon / Overnight / Stuller
     * / Diamonds-sourced products - every category built via Shop.php
     * (Rings, Chains, Wedding Bands, Necklaces, Diamonds, Earrings,
     * Pendants) links "View More Details" and "Add To Cart" here. Urban
     * Jewelry has its own dedicated urban_jewelry_details() instead (a
     * simpler single-table schema with its own spec fields).
     */
    public function product_details($source = '', $id = 0)
    {
        $id = (int) $id;
        // Public address names -> internal source keys (the old addresses keep working).
        $public_to_source = array('diamond-jewelry' => 'overnight', 'jewelry' => 'richard_cannon');
        if (isset($public_to_source[$source])) {
            $source = $public_to_source[$source];
        }
        $table_map = array(
            'richard_cannon' => $this->table_rc,
            'overnight'      => $this->table_overnight,
            'stuller'        => $this->table_stuller,
            'diamonds'       => $this->table_diamonds,
            'lab'            => $this->table_lab,
        );
        $label_map = array(
            'richard_cannon' => 'Signature',
            'overnight'      => 'Atelier',
            'stuller'        => 'Bridal Reserve',
            'diamonds'       => 'The Vault',
            'lab'            => 'Lab Jewelry',
        );
        if ($id <= 0 || !isset($table_map[$source])) {
            show_404();
            return;
        }

        $table = $table_map[$source];
        $safe = str_replace('`', '``', $table);
        $row = $this->db->query("SELECT * FROM `{$safe}` WHERE id = ?", array($id))->row_array();
        if (!$row) {
            show_404();
            return;
        }

        $cols = $this->table_columns($table);
        $product = $this->normalize_product($row, $source, $label_map[$source], $cols);
        $product['detail_specs'] = $this->product_detail_specs($source, $row);
        $family_variants = $this->load_family_variants($table, $source, $row, $label_map[$source]);
        $related_products = in_array($source, array('lab', 'overnight', 'richard_cannon'), true)
            ? $this->related_jewelry_products($table, $source, $label_map[$source], $row)
            : array();
        $builder_mode = strtolower(trim((string) $this->input->get('builder')));
        $builder_mounting = false;
        $builder_finger_sizes = array();
        $builder_default_size = '';
        $builder_color_variants = array();
        $builder_selected_color = '';
        $builder_shared_color_media = false;
        $builder_color_videos = array();

        // Overnight products may be opened directly from any storefront
        // collection, without a ring-builder query string. Build the complete
        // color-video set here so every Overnight detail page has the same
        // White / Yellow / Rose controls and always starts on White Gold.
        if ($source === 'overnight') {
            // Expose the same three-color selector on every Overnight detail
            // page, not only pages opened by the ring builder. Prefer a real
            // sibling SKU for each color; products with shared media fall back
            // to the current SKU and switch via the color query parameter.
            $builder_color_variants = $this->overnight_matching_color_variants($product, $family_variants);
            foreach (array('white', 'yellow', 'rose') as $color_key) {
                if (!isset($builder_color_variants[$color_key])) {
                    $builder_color_variants[$color_key] = $product;
                    $builder_color_variants[$color_key]['id'] = $id;
                    $builder_color_variants[$color_key]['color_fallback'] = true;
                }
            }
            $builder_shared_color_media = !empty($builder_color_variants['yellow']['color_fallback'])
                && !empty($builder_color_variants['rose']['color_fallback']);

            $all_overnight_videos = !empty($product['videos']) ? $product['videos'] : array();
            if (empty($all_overnight_videos) && !empty($product['video'])) {
                $all_overnight_videos[] = $product['video'];
            }
            foreach ($family_variants as $variant) {
                if (!empty($variant['videos'])) {
                    $all_overnight_videos = array_merge($all_overnight_videos, $variant['videos']);
                } elseif (!empty($variant['video'])) {
                    $all_overnight_videos[] = $variant['video'];
                }
            }
            $all_overnight_videos = array_values(array_unique(array_filter($all_overnight_videos)));
            foreach (array('white', 'yellow', 'rose') as $video_color) {
                $color_video = $this->overnight_color_video($all_overnight_videos, $video_color);
                if ($color_video !== '') {
                    $builder_color_videos[$video_color] = $color_video;
                }
            }

            $requested_color = strtolower(trim((string) $this->input->get('color')));
            if (!in_array($requested_color, array('white', 'yellow', 'rose'), true)) {
                $requested_color = 'white';
            }
            $builder_selected_color = $requested_color;

            // On normal Overnight pages, load the real sibling record so its
            // image, SKU, price and specifications all change with the color.
            // Builder pages perform the same redirect below after validating
            // that the mounting is eligible for the requested builder mode.
            if (!in_array($builder_mode, array('ring', 'three'), true)
                && isset($builder_color_variants[$requested_color])) {
                $target_variant = $builder_color_variants[$requested_color];
                $target_id = !empty($target_variant['id']) ? (int) $target_variant['id'] : 0;
                if ($target_id > 0 && $target_id !== $id) {
                    redirect(
                        SITE_URL.'shop/product_details/diamond-jewelry/'.$target_id
                        .'?color='.rawurlencode($requested_color),
                        'location',
                        302
                    );
                    return;
                }
            }

            $product['video'] = isset($builder_color_videos[$requested_color])
                ? $builder_color_videos[$requested_color]
                : $this->overnight_color_video($all_overnight_videos, 'white');
            $product['color_videos'] = $builder_color_videos;

            // Shared-SKU products normally store stills in White, Yellow,
            // Rose order. Put the chosen color first so the large product
            // image changes together with its video.
            if ($builder_shared_color_media && !empty($product['gallery']) && count($product['gallery']) >= 3) {
                $color_index = array('white' => 0, 'yellow' => 1, 'rose' => 2);
                $selected_index = isset($color_index[$requested_color]) ? $color_index[$requested_color] : 0;
                if (isset($product['gallery'][$selected_index])) {
                    $selected_image = $product['gallery'][$selected_index];
                    unset($product['gallery'][$selected_index]);
                    array_unshift($product['gallery'], $selected_image);
                    $product['gallery'] = array_values($product['gallery']);
                    $product['image'] = $product['gallery'][0];
                }
            }
        }

        if ($source === 'overnight' && in_array($builder_mode, array('ring', 'three'), true)) {
            $this->load->model('Ringbuildermodel');
            $builder_mounting = $this->Ringbuildermodel->getByOvernightId($id);
            if (!$builder_mounting || ($builder_mode === 'three' && empty($builder_mounting['is_three_stone']))) {
                show_404();
                return;
            }

            // Each metal color is a separate Overnight family row with its own
            // images/video. Resolve that row before rendering so media can never
            // leak from (for example) Rose Gold into the White Gold selection.
            foreach ($family_variants as $variant) {
                $variant_color = $this->overnight_variant_color($variant);
                if ($variant_color !== '' && !isset($builder_color_variants[$variant_color])) {
                    $builder_color_variants[$variant_color] = $variant;
                }
            }
            // Some Overnight records keep all three color renders on one SKU
            // instead of creating three family rows. Keep genuine sibling URLs
            // when available, but never hide Yellow/Rose from those products.
            foreach (array('white', 'yellow', 'rose') as $color_key) {
                if (!isset($builder_color_variants[$color_key])) {
                    $builder_color_variants[$color_key] = $product;
                    $builder_color_variants[$color_key]['id'] = $id;
                    $builder_color_variants[$color_key]['color_fallback'] = true;
                }
            }
            $builder_shared_color_media = !empty($builder_color_variants['yellow']['color_fallback'])
                && !empty($builder_color_variants['rose']['color_fallback']);
            $builder_selected_color = $this->overnight_variant_color($product);
            $requested_color = strtolower(trim((string) $this->input->get('color')));
            if (!in_array($requested_color, array('white', 'yellow', 'rose'), true)) {
                $requested_color = 'white';
            }
            if (isset($builder_color_variants[$requested_color])) {
                $target_variant = $builder_color_variants[$requested_color];
                $target_id = isset($target_variant['id']) ? (int) $target_variant['id'] : 0;
                if ($target_id > 0 && $target_id !== $id) {
                    redirect(
                        SITE_URL.'shop/product_details/diamond-jewelry/'.$target_id
                        .'?builder='.rawurlencode($builder_mode).'&color='.rawurlencode($requested_color)
                        .($this->input->get('builder_shape', true) ? '&builder_shape='.rawurlencode($this->input->get('builder_shape', true)) : ''),
                        'location',
                        302
                    );
                    return;
                }
                $builder_selected_color = $requested_color;
            }

            // Workbook prices are authoritative in builder context.
            $product['price'] = $builder_mounting['price_14k'];
            $product['name'] = $builder_mounting['name'];
            if ($builder_mode === 'three') {
                $included = $this->Ringbuildermodel->includedSideDiamonds($builder_mounting);
                if ($included && $included['total'] > 0) {
                    // TotalDiamondWeight in the supplier feed may include its
                    // nominal center, which is not supplied with a semi-mount.
                    $product['detail_specs']['Total Diamond Weight'] = $included['total_label'] . ' ct';
                }
            }
            $builder_finger_sizes = $this->Ringbuildermodel->getFingerSizes();
            $builder_default_size = $this->Ringbuildermodel->normalizeFingerSize(
                isset($builder_mounting['FingerSize']) ? $builder_mounting['FingerSize'] : ''
            );
            if ($builder_default_size === '' || !in_array($builder_default_size, $builder_finger_sizes, true)) {
                $builder_default_size = '7';
            }

            // A row does not always carry every media URL. Supplement it only
            // from siblings of the selected color, never from another color.
            $family_gallery = !empty($product['gallery']) ? $product['gallery'] : array();
            $family_videos = !empty($product['videos']) ? $product['videos'] : array();
            if (empty($family_videos) && !empty($product['video'])) {
                $family_videos[] = $product['video'];
            }
            foreach ($family_variants as $variant) {
                if ($this->overnight_variant_color($variant) !== $builder_selected_color) continue;
                if (!empty($variant['gallery'])) {
                    $family_gallery = array_merge($family_gallery, $variant['gallery']);
                } elseif (!empty($variant['image'])) {
                    $family_gallery[] = $variant['image'];
                }
                if (!empty($variant['videos'])) {
                    $family_videos = array_merge($family_videos, $variant['videos']);
                } elseif (!empty($variant['video'])) {
                    $family_videos[] = $variant['video'];
                }
            }
            // Build the three video controls from the whole family. Overnight
            // may store the colors in one shared SKU or in separate sibling SKUs.
            foreach ($family_variants as $variant) {
                if (!empty($variant['videos'])) {
                    $family_videos = array_merge($family_videos, $variant['videos']);
                } elseif (!empty($variant['video'])) {
                    $family_videos[] = $variant['video'];
                }
            }
            $family_videos = array_values(array_unique(array_filter($family_videos)));
            foreach (array('white', 'yellow', 'rose') as $video_color) {
                $color_video = $this->overnight_color_video($family_videos, $video_color);
                if ($color_video !== '') $builder_color_videos[$video_color] = $color_video;
            }
            $family_video = isset($builder_color_videos[$builder_selected_color])
                ? $builder_color_videos[$builder_selected_color]
                : $this->overnight_color_video($family_videos, 'white');
            $family_gallery = array_values(array_unique(array_filter($family_gallery)));
            if ($builder_shared_color_media && count($family_gallery) >= 3) {
                $color_index = array('white' => 0, 'yellow' => 1, 'rose' => 2);
                $selected_index = isset($color_index[$builder_selected_color])
                    ? $color_index[$builder_selected_color]
                    : 0;
                if (isset($family_gallery[$selected_index])) {
                    $selected_image = $family_gallery[$selected_index];
                    unset($family_gallery[$selected_index]);
                    array_unshift($family_gallery, $selected_image);
                    $family_gallery = array_values($family_gallery);
                }
                // Keep the supplier video as the primary media while the three
                // color-specific stills remain available beside it.
            }
            if (!empty($family_gallery)) {
                $product['gallery'] = array_slice($family_gallery, 0, 3);
                $product['image'] = $product['gallery'][0];
            }
            $product['video'] = $family_video;
            $product['color_videos'] = $builder_color_videos;
        }
        $detail_category = $this->detail_category_slug($source, $row);
        $from_category = strtolower(trim((string) $this->input->get('from')));
        if (in_array($from_category, array('rings', 'earrings', 'bracelets', 'pendants', 'necklaces', 'wedding-bands'), true)) {
            $detail_category = $from_category;
        }
        $product['detail_category'] = $detail_category;
        $back_category = $source === 'lab' && $from_category === '' ? 'lab-jewelry' : $detail_category;

        $data = array(
            'title'      => $product['name'] !== '' ? $product['name'] : $label_map[$source],
            'page_title' => $product['name'],
            'product'    => $product,
            'source'     => $source,
            'table_name' => $table,
            'back_url'   => SITE_URL . 'shop/' . $back_category,
            'back_label' => $this->category_label($back_category),
            'family_variants' => $family_variants,
            'related_products' => $related_products,
            'builder_mode' => $builder_mode,
            'builder_mounting' => $builder_mounting,
            'builder_included_sides' => $builder_mode === 'three' && $builder_mounting
                ? $this->Ringbuildermodel->includedSideDiamonds($builder_mounting) : false,
            'builder_finger_sizes' => $builder_finger_sizes,
            'builder_default_size' => $builder_default_size,
            'builder_color_variants' => $builder_color_variants,
            'builder_selected_color' => $builder_selected_color,
            'builder_color_videos' => $builder_color_videos,
        );

        $output = $this->load->view('shop/generic_product_detail', $data, true);
        $this->updated_output($output, $data);
    }

    /** Convert Overnight metal-color labels/codes into storefront values. */
    private function overnight_variant_color($variant)
    {
        $parts = array();
        if (!empty($variant['metal_color'])) $parts[] = $variant['metal_color'];
        if (!empty($variant['variant_label'])) $parts[] = $variant['variant_label'];
        if (!empty($variant['sku'])) $parts[] = $variant['sku'];
        if (!empty($variant['name'])) $parts[] = $variant['name'];
        if (!empty($variant['detail_specs']['Metal Color'])) $parts[] = $variant['detail_specs']['Metal Color'];
        $value = strtolower(trim(implode(' ', $parts)));

        if (in_array($value, array('w', 'wh'), true)) return 'white';
        if (in_array($value, array('y', 'yl'), true)) return 'yellow';
        if (in_array($value, array('r', 'rg'), true)) return 'rose';

        if (preg_match('/(^|[^a-z])(white|white gold|wg|wh)([^a-z]|$)/i', $value)) return 'white';
        if (preg_match('/(^|[^a-z])(yellow|yellow gold|yg|yl)([^a-z]|$)/i', $value)) return 'yellow';
        if (preg_match('/(^|[^a-z])(rose|rose gold|pink|pink gold|rg)([^a-z]|$)/i', $value)) return 'rose';
        return '';
    }

    /**
     * Pick the closest sibling SKU for each Overnight metal color.
     * Families can contain many karat, size and center-stone combinations, so
     * taking the first White/Yellow/Rose row can silently change more than the
     * color. Matching specifications and SKU distance keep those attributes
     * stable while the customer switches colors.
     */
    private function overnight_matching_color_variants($product, $variants)
    {
        $best = array();
        $scores = array();
        $candidates = array_merge(array($product), (array) $variants);
        $product_specs = !empty($product['detail_specs']) ? $product['detail_specs'] : array();
        $product_sku = strtoupper(preg_replace('/[^A-Z0-9]/i', '', isset($product['sku']) ? $product['sku'] : ''));
        $match_specs = array('Metal Type', 'Karat', 'Carat', 'Size', 'Length', 'Category', 'Center Shape', 'Stone Shape');

        foreach ($candidates as $candidate) {
            $color = $this->overnight_variant_color($candidate);
            if ($color === '') continue;

            $score = 0;
            $candidate_specs = !empty($candidate['detail_specs']) ? $candidate['detail_specs'] : array();
            foreach ($match_specs as $spec_key) {
                if (!empty($product_specs[$spec_key]) && !empty($candidate_specs[$spec_key])
                    && strcasecmp(trim((string) $product_specs[$spec_key]), trim((string) $candidate_specs[$spec_key])) === 0) {
                    $score += 20;
                }
            }

            $candidate_sku = strtoupper(preg_replace('/[^A-Z0-9]/i', '', isset($candidate['sku']) ? $candidate['sku'] : ''));
            if ($product_sku !== '' && $candidate_sku !== '') {
                $score += max(0, 50 - (levenshtein($product_sku, $candidate_sku) * 5));
            }
            if (!empty($candidate['id']) && !empty($product['id'])
                && (int) $candidate['id'] === (int) $product['id']) {
                $score += 100;
            }

            if (!isset($scores[$color]) || $score > $scores[$color]) {
                $scores[$color] = $score;
                $best[$color] = $candidate;
            }
        }
        return $best;
    }

    /** Select the Overnight video that matches the requested metal color. */
    private function overnight_color_video($videos, $color)
    {
        $videos = array_values(array_unique(array_filter((array) $videos)));
        if (empty($videos)) return '';

        $patterns = array(
            'white'  => '/(^|[^a-z])(white|white[._ -]?gold|wg)([^a-z]|$)/i',
            'yellow' => '/(^|[^a-z])(yellow|yellow[._ -]?gold|yg)([^a-z]|$)/i',
            'rose'   => '/(^|[^a-z])(rose|rose[._ -]?gold|pink|rg)([^a-z]|$)/i',
        );
        $pattern = isset($patterns[$color]) ? $patterns[$color] : $patterns['white'];
        foreach ($videos as $video) {
            $searchable = rawurldecode((string) $video);
            if (preg_match($pattern, $searchable)) return $video;
        }

        // A neutral filename is normally the supplier's White Gold default.
        if ($color === 'white') {
            foreach ($videos as $video) {
                $searchable = rawurldecode((string) $video);
                if (!preg_match($patterns['yellow'], $searchable)
                    && !preg_match($patterns['rose'], $searchable)) {
                    return $video;
                }
            }
        }
        return $videos[0];
    }

    /** Recommend other designs in the same source and category. */
    private function related_jewelry_products($table, $source, $source_label, $row)
    {
        $category_candidates = array(
            'urban' => array('menu_category'),
            'lab' => array('category'),
            'overnight' => array('ProductClass'),
            'richard_cannon' => array('Category', 'category_name'),
        );
        if (empty($category_candidates[$source]) || empty($row['id'])) { return array(); }

        $columns = $this->table_columns($table);
        $category_col = '';
        $category = '';
        foreach ($category_candidates[$source] as $candidate_col) {
            $resolved = $this->resolve_col($columns, array($candidate_col));
            if ($resolved !== '' && !empty($row[$resolved])) {
                $category_col = $resolved;
                $category = trim((string) $row[$resolved]);
                break;
            }
        }
        if ($category === '') { return array(); }

        $safe_table = str_replace('`', '``', $table);
        $safe_category = str_replace('`', '``', $category_col);
        $select = $this->select_clause_for($table, $source);
        $current_id = (int) $row['id'];
        $family_key = isset($row['family_key']) ? trim((string) $row['family_key']) : '';
        $where = "`{$safe_category}` = ? AND `id` <> ?";
        $binds = array($category, $current_id);
        if ($family_key !== '' && $this->resolve_col($columns, array('family_key')) !== '') {
            $where .= ' AND (`family_key` IS NULL OR `family_key` <> ?)';
            $binds[] = $family_key;
        }
        if ($source === 'urban' && $this->resolve_col($columns, array('is_enabled')) !== '') {
            $where .= ' AND `is_enabled` = 1' . $this->urban_hidden_placeholder_sql();
        }

        $picked = array();
        $seen_families = array();
        foreach (array('>', '<') as $direction) {
            $order = $direction === '>' ? 'ASC' : 'DESC';
            $sql = "SELECT {$select} FROM `{$safe_table}` WHERE {$where} AND `id` {$direction} ? ORDER BY `id` {$order} LIMIT 160";
            try {
                $query = $this->db->query($sql, array_merge($binds, array($current_id)));
            } catch (Exception $e) {
                break;
            }
            if (!$query) { continue; }
            foreach ($query->result_array() as $candidate) {
                $candidate_family = !empty($candidate['family_key'])
                    ? $candidate['family_key'] : 'id:' . $candidate['id'];
                if (isset($seen_families[$candidate_family])) { continue; }
                $product = $this->normalize_product($candidate, $source, $source_label, $columns);
                if (empty($product['image']) || empty($product['name'])) { continue; }
                $seen_families[$candidate_family] = true;
                $picked[] = $candidate;
                if (count($picked) >= 8) { break 2; }
            }
        }
        if ($source === 'lab' && $picked) {
            $picked = $this->prefer_lab_white_gold($picked);
        }
        $products = array();
        foreach ($picked as $candidate) {
            $product = $this->normalize_product($candidate, $source, $source_label, $columns);
            $product['detail_url'] = $source === 'urban'
                ? SITE_URL . 'shop/urban_jewelry_details/' . (int) $candidate['id']
                : SITE_URL . 'shop/product_details/' . rawurlencode($this->public_source_slug($source)) . '/' . (int) $candidate['id'];
            $products[] = $product;
        }
        return $products;
    }

    /** Load every sellable SKU belonging to the representative product's family. */
    private function load_family_variants($table, $source, $row, $source_label)
    {
        $family_key = isset($row['family_key']) ? trim((string) $row['family_key']) : '';
        if ($family_key === '') {
            return array();
        }

        $safe = str_replace('`', '``', $table);
        try {
            $query = $this->db->query(
                "SELECT * FROM `{$safe}` WHERE `family_key` = ? ORDER BY `family_first` DESC, `id` ASC LIMIT 250",
                array($family_key)
            );
        } catch (Exception $e) {
            return array();
        }
        if (!$query) {
            return array();
        }

        $variants = array();
        foreach ($query->result_array() as $variant_row) {
            $variant = $this->normalize_product($variant_row, $source, $source_label, array());
            $variant['detail_specs'] = $this->product_detail_specs($source, $variant_row);
            $variant['is_selected'] = isset($variant_row['id'], $row['id'])
                && (int) $variant_row['id'] === (int) $row['id'];
            $variant['detail_url'] = $source === 'urban'
                ? SITE_URL . 'shop/urban_jewelry_details/' . (int) $variant_row['id']
                : SITE_URL . 'shop/product_details/' . rawurlencode($this->public_source_slug($source)) . '/' . (int) $variant_row['id'];
            $labels = array();
            foreach (array('Metal', 'Metal Type', 'Karat', 'Metal Color', 'Color / Metal', 'Carat', 'Size', 'Length', 'Category') as $label) {
                if (!empty($variant['detail_specs'][$label])) {
                    $labels[] = $variant['detail_specs'][$label];
                }
            }
            // Always include SKU so visually similar size/center variations
            // remain distinguishable in the builder selector.
            if (!empty($variant['sku'])) $labels[] = $variant['sku'];
            $variant['variant_label'] = implode(' / ', array_values(array_unique($labels)));
            $variants[] = $variant;
        }
        return count($variants) > 1 ? $variants : array();
    }

    private function detail_category_slug($source, $row)
    {
        $raw = $source === 'lab'
            ? $this->pick($row, array('category', 'Category'))
            : ($source === 'overnight'
                ? $this->pick($row, array('ProductClass', 'categoryvalue'))
                : $this->pick($row, array('Category', 'category_name', 'stuller_category', 'category', 'ProductClass')));
        $raw = strtolower((string) $raw);
        if (strpos($raw, 'wedding') !== false && (strpos($raw, 'band') !== false || strpos($raw, 'ring') !== false)) { return 'wedding-bands'; }
        if (strpos($raw, 'earring') !== false) { return 'earrings'; }
        if (strpos($raw, 'bracelet') !== false || strpos($raw, 'bangle') !== false) { return 'bracelets'; }
        if (strpos($raw, 'pendant') !== false) { return 'pendants'; }
        if (strpos($raw, 'necklace') !== false || strpos($raw, 'chain') !== false) { return 'necklaces'; }
        if (strpos($raw, 'ring') !== false) { return 'rings'; }
        return $source === 'diamonds' ? 'diamonds' : 'rings';
    }

    /**
     * Best-effort spec rows per source - each table has a different
     * column set, so this just picks whichever of the common fields
     * actually exist rather than assuming one schema.
     */
    private function product_detail_specs($source, $row)
    {
        $specs = array();
        if ($source === 'richard_cannon' || $source === 'diamonds') {
            if (!empty($row['x_shape'])) { $specs['Shape'] = $row['x_shape']; }
            if (!empty($row['x_carat'])) { $specs['Carat'] = $row['x_carat']; }
            if (!empty($row['x_clarity'])) { $specs['Clarity'] = $row['x_clarity']; }
            if (!empty($row['x_cut'])) { $specs['Cut'] = $row['x_cut']; }
            if (!empty($row['x_color_metal'])) { $specs['Color / Metal'] = $row['x_color_metal']; }
            if (!empty($row['x_metal_content'])) { $specs['Metal'] = $row['x_metal_content']; }
            if (!empty($row['x_lab'])) { $specs['Lab'] = $row['x_lab']; }
            if (!empty($row['x_certificate_no'])) { $specs['Certificate No.'] = $row['x_certificate_no']; }
            $size = $this->pick($row, array('x_size', 'Size', 'size'));
            if ($size === '') {
                $sku = $this->pick($row, array('sku', 'default_code', 'Internal_Reference'));
                if (preg_match('/-(\d+(?:\.\d+)?)$/', $sku, $match)) { $size = $match[1]; }
            }
            if ($size !== '') { $specs['Size'] = $size; }
            $length = $this->pick($row, array('x_chain_length', 'Chain Length', 'length'));
            if ($length !== '') { $specs['Length'] = $length; }
        } elseif ($source === 'overnight') {
            if (!empty($row['ProductClass'])) { $specs['Category'] = $row['ProductClass']; }
            if (!empty($row['CenterShape'])) { $specs['Center Shape'] = $row['CenterShape']; }
            if (!empty($row['metalType'])) { $specs['Metal Type'] = $row['metalType']; }
            if (!empty($row['metalColor'])) { $specs['Metal Color'] = $row['metalColor']; }
            if (!empty($row['BaseMetalType']) && (!isset($row['metalType']) || $row['BaseMetalType'] !== $row['metalType'])) { $specs['Base Metal Type'] = $row['BaseMetalType']; }
            if (!empty($row['finishLevel'])) { $specs['Finish'] = $row['finishLevel']; }
            if (!empty($row['FingerSize'])) { $specs['Size'] = $row['FingerSize']; }
            if (!empty($row['SideDiamondNumber'])) { $specs['Number of Side Diamonds'] = $row['SideDiamondNumber']; }
            if (!empty($row['TotalDiamondWeight'])) { $specs['Total Diamond Weight'] = $row['TotalDiamondWeight'] . ' ct'; }
            if (!empty($row['TotalGemstoneWeight'])) { $specs['Total Gemstone Weight'] = $row['TotalGemstoneWeight'] . ' ct'; }
            if (!empty($row['diamondQuality'])) { $specs['Diamond Quality'] = $row['diamondQuality']; }
            $metal_weight = $this->pick($row, array('metalWeight', 'MetalWeight', 'metal_weight'));
            if ($metal_weight !== '') {
                $weight_unit = $this->pick($row, array('WeightUnit', 'weightUnit', 'weight_unit'));
                $weight_value = (float) preg_replace('/[^0-9.\-]/', '', (string) $metal_weight);
                if (stripos($weight_unit, 'dwt') !== false || stripos($weight_unit, 'penny') !== false) {
                    $weight_value *= 1.55517;
                }
                $specs['Metal Weight'] = number_format($weight_value, 2, '.', '') . ' grams';
            }
            for ($stone_index = 1; $stone_index <= 10; $stone_index++) {
                $stone_fields = array(
                    'Type' => 'GemstoneType',
                    'Quantity' => 'NoOfGemstones',
                    'Shape' => 'GemstoneShape',
                    'Carat Weight' => 'GemstoneCaratWeight',
                    'Dimensions' => 'GemstoneDimensions',
                    'Quality' => 'GemstoneQuality',
                    'Diamond Clarity' => 'DiamondClarity',
                );
                foreach ($stone_fields as $stone_label => $stone_column) {
                    $stone_value = $this->pick($row, array($stone_column . $stone_index));
                    if ($stone_value !== '' && $stone_value !== '0') {
                        $specs['Gemstone ' . $stone_index . ' ' . $stone_label] = $stone_value;
                    }
                }
            }
        } elseif ($source === 'stuller') {
            $category = $this->pick($row, array('stuller_category', 'Category', 'category'));
            $type = $this->pick($row, array('stuller_product_type', 'ProductType', 'product_type'));
            $shape = $this->pick($row, array('stuller_center_stone_shape', 'CenterShape', 'Stone Shape'));
            $style = $this->pick($row, array('stuller_group_description', 'GroupDescription', 'Style'));
            $metal = $this->pick($row, array('Metal Type', 'metal_type', 'Metal', 'Metal Color'));
            $sku = $this->pick($row, array('stuller_sku', 'sku', 'Internal Reference', 'Internal_Reference'));
            if (isset($row['id'])) { $specs['Catalog ID'] = (string) $row['id']; }
            if ($sku !== '') { $specs['SKU'] = $sku; }
            if ($category !== '') { $specs['Category'] = $category; }
            if ($type !== '') { $specs['Type'] = $type; }
            if ($shape !== '') { $specs['Center Stone Shape'] = $shape; }
            if ($style !== '') { $specs['Style'] = $style; }
            if ($metal !== '') { $specs['Metal'] = $metal; }
        } elseif ($source === 'lab') {
            $fields = array(
                'Category' => array('category', 'Category'),
                'Style' => array('sub_type', 'Sub-Type', 'style'),
                'Karat' => array('karat', 'Karat'),
                'Metal Color' => array('metal', 'metal_color', 'Metal Color'),
                'Carat' => array('x_carat', 'carat', 'Carat'),
                'Length' => array('x_length', 'length', 'Length'),
            );
            foreach ($fields as $label => $keys) {
                $value = $this->pick($row, $keys);
                if ($value !== '') { $specs[$label] = $value; }
            }
        }
        return $specs;
    }

    /** ?show_sql=yes → print SQL only (not executed), then stop */
    private function dump_sql_and_die($data)
    {
        header('Content-Type: text/plain; charset=utf-8');
        echo "SQL debug (show_sql=yes) — NOT EXECUTED (dry run)\n";
        echo str_repeat('=', 60) . "\n";
        echo 'Category: ' . (isset($data['category']) ? $data['category'] : '') . "\n";
        echo 'Filter:   ' . (isset($data['filter_type']) ? $data['filter_type'] : '') . ' / ' . (isset($data['filter_name']) ? $data['filter_name'] : '') . "\n";
        echo 'Page:     ' . (isset($data['page']) ? (int) $data['page'] : 1) . '  Limit: ' . (isset($data['limit']) ? (int) $data['limit'] : 0) . "\n";
        if (!empty($data['query_notes'])) {
            foreach ($data['query_notes'] as $n) {
                echo 'Note:     ' . $n . "\n";
            }
        }
        echo str_repeat('-', 60) . "\n\n";

        $log = isset($data['debug_sql']) ? $data['debug_sql'] : $this->sql_log;
        if (empty($log)) {
            echo "(no SQL logged)\n";
        } else {
            foreach ($log as $i => $row) {
                echo '#' . ($i + 1) . ' · ' . $row['type'] . ' · ' . $row['table'] . "\n";
                echo $row['sql'] . "\n\n";
            }
        }
        die;
    }

    /**
     * Site chrome: head + header + content + footer (same as Diamonds listing pages).
     */
    private function updated_output($layout = null, $data = array())
    {
        if (!isset($this->User)) {
            $this->load->model('User');
        }
        $data['loginlink'] = method_exists($this->User, 'loginhtml')
            ? $this->User->loginhtml()
            : '';

        $output  = $this->load->view('cover_pages/include/head', $data, true);
        $output .= $this->load->view('cover_pages/include/header', $data, true);
        $output .= $layout;
        $output .= $this->load->view('cover_pages/include/footer', $data, true);
        $this->output->set_output($output);
    }

    /**
     * Rings: style → Stuller only
     *         shape / metal / all → Stuller + Overnight + RC
     *         collection → Overnight only
     */
    private function fetch_rings($filter_type, $filter_name, $limit, $offset)
    {
        $notes = array();
        $counts = array(
            'stuller'   => 0,
            'overnight' => 0,
            'richard_cannon' => 0,
        );

        $sources = array();

        if ($filter_type === 'style') {
            $sources = array('stuller');
            $notes[] = 'Shop by Style → Stuller Style Tag (stuller_group_description LIKE)';
        } elseif ($filter_type === 'collection') {
            $sources = array('overnight');
            $notes[] = 'Shop by Collection → Overnight Ring Type (categoryvalue)';
        } elseif ($filter_type === 'shape') {
            $sources = array('stuller', 'overnight', 'richard_cannon');
            $notes[] = 'Shop by Shape → Stuller center shape + Overnight CenterShape + RC x_shape';
        } elseif ($filter_type === 'metal') {
            $sources = array('stuller', 'overnight', 'richard_cannon');
            $notes[] = 'Shop by Metal → Stuller name + Overnight metalType/metalColor + RC x_color_metal';
        } else {
            // All Rings / no filter
            $sources = array('stuller', 'overnight', 'richard_cannon');
            $notes[] = 'All Rings → Stuller Engagement/Rings + Overnight Rings + RC Rings/Toe Rings';
        }

        // Dry run: log COUNT + SELECT SQL for every source, do not execute
        if ($this->show_sql) {
            foreach ($sources as $src) {
                if ($src === 'stuller') {
                    $this->count_stuller_rings($filter_type, $filter_name);
                    $this->query_stuller_rings($filter_type, $filter_name, $limit, $offset);
                } elseif ($src === 'overnight') {
                    $this->count_overnight_rings($filter_type, $filter_name);
                    $this->query_overnight_rings($filter_type, $filter_name, $limit, $offset);
                } else {
                    $this->count_rc_rings($filter_type, $filter_name);
                    $this->query_rc_rings($filter_type, $filter_name, $limit, $offset);
                }
            }
            return array(
                'products'      => array(),
                'total'         => 0,
                'source_counts' => $counts,
                'notes'         => $notes,
            );
        }

        foreach ($sources as $src) {
            if ($src === 'stuller') {
                $counts['stuller'] = $this->count_stuller_rings($filter_type, $filter_name);
            } elseif ($src === 'overnight') {
                $counts['overnight'] = $this->count_overnight_rings($filter_type, $filter_name);
            } elseif ($src === 'richard_cannon') {
                $counts['richard_cannon'] = $this->count_rc_rings($filter_type, $filter_name);
            }
        }

        $total = array_sum($counts);

        // Walk sources with global offset/limit (Stuller → Overnight → RC)
        $products = array();
        $skip = $offset;
        $need = $limit;

        foreach ($sources as $src) {
            if ($need <= 0) {
                break;
            }
            $src_total = isset($counts[$src]) ? (int) $counts[$src] : 0;
            if ($src_total <= 0) {
                continue;
            }
            if ($skip >= $src_total) {
                $skip -= $src_total;
                continue;
            }

            $take = min($need, $src_total - $skip);
            if ($src === 'stuller') {
                $rows = $this->query_stuller_rings($filter_type, $filter_name, $take, $skip);
            } elseif ($src === 'overnight') {
                $rows = $this->query_overnight_rings($filter_type, $filter_name, $take, $skip);
            } else {
                $rows = $this->query_rc_rings($filter_type, $filter_name, $take, $skip);
            }
            $products = array_merge($products, $rows);
            $need -= count($rows);
            $skip = 0;
        }

        return array(
            'products'      => $products,
            'total'         => $total,
            'source_counts' => $counts,
            'notes'         => $notes,
        );
    }

    /**
     * Engagement inventory is intentionally limited to the two client-approved
     * video-capable sources: Lab Jewelry and Overnight.
     */
    private function fetch_engagement($filter_type, $filter_name, $limit, $offset)
    {
        if ($filter_type === 'lab-style') {
            return $this->fetch_lab_jewelry('rings-style', $filter_name, $limit, $offset);
        }

        if ($filter_type === 'natural-style') {
            $count = $this->count_overnight_rings('engagement-style', $filter_name);
            $products = $this->query_overnight_rings('engagement-style', $filter_name, $limit, $offset);
            return array(
                'products' => $products,
                'total' => $count,
                'source_counts' => array('overnight' => $count),
                'notes' => array('Natural engagement style → Overnight Rings Category'),
            );
        }

        $lab_count = $this->count_where(
            $this->table_lab,
            '`category` = ' . $this->db->escape('Rings'),
            array()
        );
        $overnight_count = $this->count_overnight_rings('', '');
        $total = $lab_count + $overnight_count;
        $products = array();
        $skip = $offset;
        $need = $limit;

        if ($skip < $lab_count && $need > 0) {
            $take = min($need, $lab_count - $skip);
            $lab_rows = $this->select_where(
                $this->table_lab,
                '`category` = ' . $this->db->escape('Rings'),
                array(),
                $take,
                $skip,
                'lab'
            );
            $lab_products = array();
            foreach ($lab_rows as $row) {
                $lab_products[] = $this->normalize_product($row, 'lab', 'Lab Jewelry', array());
            }
            $products = array_merge($products, $lab_products);
            $need -= count($lab_products);
            $skip = 0;
        } else {
            $skip = max(0, $skip - $lab_count);
        }

        if ($need > 0 && $skip < $overnight_count) {
            $products = array_merge(
                $products,
                $this->query_overnight_rings('', '', min($need, $overnight_count - $skip), $skip)
            );
        }

        $notes = array('All Engagement Rings → Lab Jewelry Rings + Overnight Rings only');
        if ($filter_type === 'best-selling') {
            $notes[] = 'Best Selling currently uses the approved engagement inventory until a merchandising flag is available.';
        }

        return array(
            'products' => $products,
            'total' => $total,
            'source_counts' => array('lab' => $lab_count, 'overnight' => $overnight_count),
            'notes' => $notes,
        );
    }

    /* ===================== STULLER ===================== */

    private function stuller_where($filter_type, $filter_name)
    {
        $cols = $this->table_columns($this->table_stuller);
        $cat  = $this->resolve_col($cols, array('stuller_category'));
        $type = $this->resolve_col($cols, array('stuller_product_type'));
        $desc = $this->resolve_col($cols, array('stuller_group_description'));
        $name = $this->resolve_col($cols, array('name', 'Name'));
        $shape = $this->resolve_col($cols, array('stuller_center_stone_shape'));

        $where = '1=1';
        $binds = array();

        // Base: Engagements-Rings category, Rings product type only - the
        // category alone also includes Shanks (2,392 rows) and Mounting
        // Components (90 rows), which are ring-building parts, not
        // complete purchasable rings.
        if ($cat !== '') {
            $where .= " AND `{$cat}` = 'Engagements-Rings'";
        }
        if ($type !== '') {
            $where .= " AND `{$type}` = 'Rings'";
        }

        if ($filter_type === 'style' && $filter_name !== '' && $desc !== '') {
            $keywords = $this->style_search_terms($filter_name);
            $parts = array();
            foreach ($keywords as $kw) {
                $esc = $this->db->escape_like_str($kw);
                $parts[] = "`{$desc}` LIKE '%{$esc}%'";
            }
            if ($parts) {
                $where .= ' AND (' . implode(' OR ', $parts) . ')';
            }
        }

        if ($filter_type === 'shape' && $filter_name !== '' && $shape !== '') {
            $esc = $this->db->escape_like_str($filter_name);
            $where .= " AND `{$shape}` LIKE '%{$esc}%'";
        }

        if ($filter_type === 'metal' && $filter_name !== '' && $name !== '') {
            // Prefer single phrase LIKE (matches admin metal_type filter)
            $esc = $this->db->escape_like_str($this->metal_stuller_phrase($filter_name));
            $where .= " AND `{$name}` LIKE '%{$esc}%'";
        }

        // No filter → Engagement Rings bucket preference still covered by ring base
        return array($where, $binds, $cols);
    }

    private function count_stuller_rings($filter_type, $filter_name)
    {
        list($where, $binds) = $this->stuller_where($filter_type, $filter_name);
        return $this->count_where($this->table_stuller, $where, $binds);
    }

    private function query_stuller_rings($filter_type, $filter_name, $limit, $offset)
    {
        list($where, $binds, $cols) = $this->stuller_where($filter_type, $filter_name);
        $rows = $this->select_where($this->table_stuller, $where, $binds, $limit, $offset, 'stuller');
        $out = array();
        foreach ($rows as $r) {
            $out[] = $this->normalize_product($r, 'stuller', 'Bridal Reserve', $cols);
        }
        return $out;
    }

    /* ===================== OVERNIGHT ===================== */

    private function overnight_where($filter_type, $filter_name)
    {
        $cols = $this->table_columns($this->table_overnight);
        // `Category` holds sub-style labels, not the top-level product
        // type (same mislabeled-column issue found and fixed for
        // Bracelets/Earrings/Pendants elsewhere in this file) -
        // `Category LIKE '%Ring%'` only caught 882 rows; the real
        // ProductClass='RING' gate catches 20,222.
        $class = $this->resolve_col($cols, array('ProductClass'));
        $ring = $this->resolve_col($cols, array('categoryvalue'));
        $style = $this->resolve_col($cols, array('Category'));
        $metal = $this->resolve_col($cols, array('metalType'));
        $mcolor = $this->resolve_col($cols, array('metalColor'));
        $shape = $this->resolve_col($cols, array('CenterShape'));

        $where = '1=1';
        $binds = array();

        if ($class !== '') {
            $where .= " AND `{$class}` = 'RING'";
        }

        if ($filter_type === 'collection' && $filter_name !== '' && $ring !== '') {
            $esc = $this->db->escape_like_str($filter_name);
            $where .= " AND `{$ring}` LIKE '%{$esc}%'";
        }

        if ($filter_type === 'engagement-style' && $filter_name !== '' && $style !== '') {
            $style_terms = array(
                'Solitaire' => array('Solitaires', 'Solitaires Plus', 'Solitaire'),
                'Halo' => array('Halo', 'Hidden Halo', 'Double Halo'),
                'Vintage' => array('Vintage'),
                'Three Stone' => array('3 Stone', 'Three Stone', 'Three-Stone'),
                'Bezel Set' => array('Bezel Set', 'Bezel'),
                'Eternity' => array('Eternity'),
            );
            $terms = isset($style_terms[$filter_name]) ? $style_terms[$filter_name] : array($filter_name);
            $parts = array();
            foreach ($terms as $term) {
                $parts[] = "`{$style}` LIKE '%" . $this->db->escape_like_str($term) . "%'";
            }
            $where .= ' AND (' . implode(' OR ', $parts) . ')';
        }

        if ($filter_type === 'shape' && $filter_name !== '' && $shape !== '') {
            $esc = $this->db->escape_like_str($filter_name);
            $where .= " AND `{$shape}` LIKE '%{$esc}%'";
        }

        if ($filter_type === 'metal' && $filter_name !== '') {
            $terms = $this->metal_search_terms($filter_name);
            $karat_parts = array();
            $color_parts = array();
            foreach ($terms as $term) {
                $esc = $this->db->escape_like_str($term);
                if (preg_match('/^(white|yellow|rose|pink)$/i', $term)) {
                    if ($mcolor !== '') {
                        $color_parts[] = "`{$mcolor}` LIKE '%{$esc}%'";
                    }
                } else {
                    if ($metal !== '') {
                        $karat_parts[] = "`{$metal}` LIKE '%{$esc}%'";
                    }
                }
            }
            if ($karat_parts) {
                $where .= ' AND (' . implode(' OR ', $karat_parts) . ')';
            }
            if ($color_parts) {
                $where .= ' AND (' . implode(' OR ', $color_parts) . ')';
            } elseif ($metal !== '' && !$karat_parts) {
                $esc = $this->db->escape_like_str($filter_name);
                $where .= " AND `{$metal}` LIKE '%{$esc}%'";
            }
        }

        return array($where, $binds, $cols);
    }

    private function count_overnight_rings($filter_type, $filter_name)
    {
        list($where, $binds) = $this->overnight_where($filter_type, $filter_name);
        return $this->count_where($this->table_overnight, $where, $binds);
    }

    private function query_overnight_rings($filter_type, $filter_name, $limit, $offset)
    {
        list($where, $binds, $cols) = $this->overnight_where($filter_type, $filter_name);
        $rows = $this->select_where($this->table_overnight, $where, $binds, $limit, $offset, 'overnight');
        $out = array();
        foreach ($rows as $r) {
            $out[] = $this->normalize_product($r, 'overnight', 'Atelier', $cols);
        }
        return $out;
    }

    /* ===================== RICHARD CANNON ===================== */

    private function rc_where($filter_type, $filter_name)
    {
        $cols = $this->table_columns($this->table_rc);
        $cat  = $this->resolve_col($cols, array('category_name', 'Category', 'x_category'));
        $shape = $this->resolve_col($cols, array('x_shape', 'Shape'));
        // x_color_metal/Color_Metal actually hold diamond color grades
        // (I, H, J, ...) for this category, not metal color - confirmed
        // against live data. x_metal_content is the real karat/metal field
        // (14K, 925, "925 Sterling and 18K", ...); it has no White/Yellow/
        // Rose distinction at all, so metal color can only come from
        // Overnight in the combined Shop by Metal search.
        $metal = $this->resolve_col($cols, array('x_metal_content', 'Metal_Content'));

        $where = '1=1';
        $binds = array();

        if ($cat !== '') {
            // Exact match, not LIKE '%Ring%' - that substring also matches
            // "Earrings" (confirmed: 519 Earrings rows were leaking into
            // Rings results). "Toe Rings" is a second real category that
            // belongs here too.
            $where .= " AND `{$cat}` IN ('Rings','Toe Rings')";
        }

        if ($filter_type === 'shape' && $filter_name !== '' && $shape !== '') {
            $esc = $this->db->escape_like_str($filter_name);
            $where .= " AND `{$shape}` LIKE '%{$esc}%'";
        }

        if ($filter_type === 'metal' && $filter_name !== '' && $metal !== '') {
            // OR, not AND: x_metal_content has no color words to combine
            // with the karat term, and it's a combo string (e.g. "925
            // Sterling and 18K") so a single field can match more than one
            // term.
            $parts = array();
            foreach ($this->metal_search_terms($filter_name) as $term) {
                if (preg_match('/^(white|yellow|rose|pink)$/i', $term)) {
                    continue; // no color data on this table
                }
                $esc = $this->db->escape_like_str($term);
                $parts[] = "`{$metal}` LIKE '%{$esc}%'";
            }
            if ($parts) {
                $where .= ' AND (' . implode(' OR ', $parts) . ')';
            }
        }

        return array($where, $binds, $cols);
    }

    private function count_rc_rings($filter_type, $filter_name)
    {
        list($where, $binds) = $this->rc_where($filter_type, $filter_name);
        return $this->count_where($this->table_rc, $where, $binds);
    }

    private function query_rc_rings($filter_type, $filter_name, $limit, $offset)
    {
        list($where, $binds, $cols) = $this->rc_where($filter_type, $filter_name);
        $rows = $this->select_where($this->table_rc, $where, $binds, $limit, $offset, 'richard_cannon');
        $out = array();
        foreach ($rows as $r) {
            $out[] = $this->normalize_product($r, 'richard_cannon', 'Signature', $cols);
        }
        return $out;
    }

    /* ===================== CHAINS =====================
     * Style      → RC only: category_name='Chains' AND x_shade
     * Length     → RC only: category_name='Chains' AND x_size
     * Metal      → RC + Stuller in ONE COUNT + ONE UNION SELECT (fast)
     * Urban      → urban_jewelry
     * Clasps     → Stuller only: stuller_product_type='Clasps'
     * All        → RC + Stuller + Urban UNION ALL
     */

    private function fetch_chains($filter_type, $filter_name, $limit, $offset)
    {
        $notes = array();
        $counts = array(
            'richard_cannon' => 0,
            'stuller'        => 0,
            'urban'          => 0,
        );

        if ($filter_type === '' || $filter_type === 'shop-all') {
            $notes[] = 'Shop All → RC (category_name=Chains) + Stuller (stuller_category=Chains) + Urban (menu_category LIKE Chain) UNION ALL';
            return $this->fetch_chains_all($limit, $offset, $notes);
        }

        if ($filter_type === 'clasps') {
            $notes[] = "Clasps & Findings → Stuller stuller_product_type='Clasps'";
            list($where, $binds) = $this->stuller_clasps_where();
            $counts['stuller'] = $this->count_where($this->table_stuller, $where, $binds);
            $rows = $this->select_where($this->table_stuller, $where, $binds, $limit, $offset, 'stuller');
            $products = array();
            foreach ($rows as $r) {
                $products[] = $this->normalize_product($r, 'stuller', 'Bridal Reserve', array());
            }
            return array(
                'products'      => $products,
                'total'         => $counts['stuller'],
                'source_counts' => $counts,
                'notes'         => $notes,
            );
        }

        if ($filter_type === 'length') {
            $notes[] = "Shop by Length → RC category_name='Chains' AND x_size";
            list($where, $binds) = $this->rc_chains_where($filter_type, $filter_name);
            $counts['richard_cannon'] = $this->count_where($this->table_rc, $where, $binds);
            $rows = $this->select_where($this->table_rc, $where, $binds, $limit, $offset, 'richard_cannon');
            $products = array();
            foreach ($rows as $r) {
                $products[] = $this->normalize_product($r, 'richard_cannon', 'Signature', array());
            }
            return array(
                'products'      => $products,
                'total'         => $counts['richard_cannon'],
                'source_counts' => $counts,
                'notes'         => $notes,
            );
        }

        if ($filter_type === 'style') {
            $notes[] = "Shop by Style → RC category_name='Chains' AND x_shade";
            list($where, $binds) = $this->rc_chains_where($filter_type, $filter_name);
            $counts['richard_cannon'] = $this->count_where($this->table_rc, $where, $binds);
            $rows = $this->select_where($this->table_rc, $where, $binds, $limit, $offset, 'richard_cannon');
            $products = array();
            foreach ($rows as $r) {
                $products[] = $this->normalize_product($r, 'richard_cannon', 'Signature', array());
            }
            return array(
                'products'      => $products,
                'total'         => $counts['richard_cannon'],
                'source_counts' => $counts,
                'notes'         => $notes,
            );
        }

        if ($filter_type === 'urban') {
            $notes[] = 'Shop by Collection Urban → urban_jewelry menu_category + style_sub_type';
            list($where, $binds) = $this->urban_chains_where($filter_type, $filter_name);
            $counts['urban'] = $this->count_where($this->table_urban, $where, $binds);
            $rows = $this->select_where($this->table_urban, $where, $binds, $limit, $offset, 'urban');
            $products = array();
            foreach ($rows as $r) {
                $products[] = $this->normalize_product($r, 'urban', 'Diamond Bayou Originals', array());
            }
            return array(
                'products'      => $products,
                'total'         => $counts['urban'],
                'source_counts' => $counts,
                'notes'         => $notes,
            );
        }

        if ($filter_type === 'metal') {
            $notes[] = 'Shop by Metal → one COUNT(sum) + one UNION ALL SELECT (RC + Stuller)';
            return $this->fetch_chains_metal_fast($filter_name, $limit, $offset, $notes);
        }

        $notes[] = 'Chains filter not wired yet: ' . $filter_type;
        return array(
            'products'      => array(),
            'total'         => 0,
            'source_counts' => $counts,
            'notes'         => $notes,
        );
    }

    /**
     * Fast metal: 1 combined COUNT + 1 UNION ALL page query.
     */
    private function fetch_chains_metal_fast($filter_name, $limit, $offset, $notes)
    {
        list($rc_where) = $this->rc_chains_where('metal', $filter_name);
        list($st_where) = $this->stuller_chains_where('metal', $filter_name);

        $rc = str_replace('`', '``', $this->table_rc);
        $st = str_replace('`', '``', $this->table_stuller);

        $count_sql = "SELECT (
            (SELECT COUNT(*) FROM `{$rc}` WHERE {$rc_where})
          + (SELECT COUNT(*) FROM `{$st}` WHERE {$st_where})
        ) AS cnt,
        (SELECT COUNT(*) FROM `{$rc}` WHERE {$rc_where}) AS cnt_rc,
        (SELECT COUNT(*) FROM `{$st}` WHERE {$st_where}) AS cnt_st";

        // Unified columns for UNION (only listing fields)
        $rc_cols = $this->table_columns($this->table_rc);
        $st_cols = $this->table_columns($this->table_stuller);
        $rc_sku = $this->resolve_col($rc_cols, array('sku', 'default_code'));
        $rc_name = $this->resolve_col($rc_cols, array('name', 'Name'));
        $rc_price = $this->resolve_col($rc_cols, array('list_price', 'price'));
        $rc_img = $this->resolve_col($rc_cols, array('x_image_url', 'Image_URL'));

        $st_sku = $this->resolve_col($st_cols, array('stuller_sku', 'sku'));
        $st_name = $this->resolve_col($st_cols, array('name', 'Name'));
        $st_price = $this->resolve_col($st_cols, array('list_price', 'stuller_showcase_price'));
        $st_img = $this->resolve_col($st_cols, array('stuller_group_images_url', 'stuller_image_url', 'stuller_fully_set_images_url', 'Image URL', 'GroupImages', 'FullySetImages'));

        $rc_select = "SELECT `id`, "
            . $this->union_text($rc_sku !== '' ? "`{$rc_sku}`" : "''") . " AS sku, "
            . $this->union_text($rc_name !== '' ? "`{$rc_name}`" : "''") . " AS name, "
            . $this->union_text($rc_price !== '' ? "`{$rc_price}`" : "NULL") . " AS price, "
            . $this->union_text($rc_img !== '' ? "`{$rc_img}`" : "''") . " AS image, "
            . "'richard_cannon' AS _source "
            . "FROM `{$rc}` WHERE {$rc_where}";

        $st_img_expr = ($st_img !== '')
            ? "SUBSTRING_INDEX(`{$st_img}`, ',', 1)"
            : "''";
        $st_select = "SELECT `id`, "
            . $this->union_text($st_sku !== '' ? "`{$st_sku}`" : "''") . " AS sku, "
            . $this->union_text($st_name !== '' ? "`{$st_name}`" : "''") . " AS name, "
            . $this->union_text($st_price !== '' ? "`{$st_price}`" : "NULL") . " AS price, "
            . $this->union_text($st_img_expr) . " AS image, "
            . "'stuller' AS _source "
            . "FROM `{$st}` WHERE {$st_where}";

        $sql = "(" . $rc_select . ") UNION ALL (" . $st_select . ") "
            . "ORDER BY `_source` ASC, `id` ASC "
            . "LIMIT " . (int) $offset . ', ' . (int) $limit;

        // Log SQL first (before any execute)
        $this->log_sql('COUNT', 'rc+stuller', $count_sql, array());
        $this->log_sql('SELECT', 'rc+stuller UNION', $sql, array());

        // show_sql=yes → do not execute (avoid 504); dump happens in index()
        if ($this->show_sql) {
            return array(
                'products'      => array(),
                'total'         => 0,
                'source_counts' => array('richard_cannon' => 0, 'stuller' => 0, 'urban' => 0),
                'notes'         => $notes,
            );
        }

        $cq = $this->db->query($count_sql);
        $cnt_rc = 0;
        $cnt_st = 0;
        $total = 0;
        if ($cq && $cq->num_rows()) {
            $row = $cq->row();
            $total = (int) $row->cnt;
            $cnt_rc = (int) $row->cnt_rc;
            $cnt_st = (int) $row->cnt_st;
        }

        $q = $this->db->query($sql);
        $products = array();
        if ($q) {
            foreach ($q->result_array() as $r) {
                $src = isset($r['_source']) ? $r['_source'] : 'richard_cannon';
                $label = ($src === 'stuller') ? 'Bridal Reserve' : 'Signature';
                $products[] = array(
                    'id'           => isset($r['id']) ? $r['id'] : '',
                    'sku'          => isset($r['sku']) ? $r['sku'] : '',
                    'name'         => $this->clean_display_name(isset($r['name']) ? $r['name'] : ''),
                    'price'        => isset($r['price']) ? $r['price'] : '',
                    'image'        => isset($r['image']) ? trim((string) $r['image']) : '',
                    'source'       => $src,
                    'source_label' => $label,
                );
            }
        }

        return array(
            'products'      => $products,
            'total'         => $total,
            'source_counts' => array(
                'richard_cannon' => $cnt_rc,
                'stuller'        => $cnt_st,
                'urban'          => 0,
            ),
            'notes'         => $notes,
        );
    }

    /**
     * Chains "Shop All": RC + Stuller + Urban — 1 COUNT + 1 UNION SELECT.
     */
    private function fetch_chains_all($limit, $offset, $notes)
    {
        $rc_cols = $this->table_columns($this->table_rc);
        $rc_cat  = $this->resolve_col($rc_cols, array('category_name', 'Category', 'x_category'));
        $rc_where = "`{$rc_cat}` = 'Chains'";
        $st_cols = $this->table_columns($this->table_stuller);
        $st_cat  = $this->resolve_col($st_cols, array('stuller_category', 'Category', 'MerchandisingCategory1'));
        $st_where = "`{$st_cat}` = 'Chains'";
        list($ur_where) = $this->urban_chains_where('', '');

        $rc = str_replace('`', '``', $this->table_rc);
        $st = str_replace('`', '``', $this->table_stuller);
        $ur = str_replace('`', '``', $this->table_urban);

        $count_sql = "SELECT (
            (SELECT COUNT(*) FROM `{$rc}` WHERE {$rc_where})
          + (SELECT COUNT(*) FROM `{$st}` WHERE {$st_where})
          + (SELECT COUNT(*) FROM `{$ur}` WHERE {$ur_where})
        ) AS cnt,
        (SELECT COUNT(*) FROM `{$rc}` WHERE {$rc_where}) AS cnt_rc,
        (SELECT COUNT(*) FROM `{$st}` WHERE {$st_where}) AS cnt_st,
        (SELECT COUNT(*) FROM `{$ur}` WHERE {$ur_where}) AS cnt_ur";

        $rc_cols = $this->table_columns($this->table_rc);
        $st_cols = $this->table_columns($this->table_stuller);
        $ur_cols = $this->table_columns($this->table_urban);

        $rc_sku = $this->resolve_col($rc_cols, array('sku', 'default_code'));
        $rc_name = $this->resolve_col($rc_cols, array('name', 'Name'));
        $rc_price = $this->resolve_col($rc_cols, array('list_price', 'price'));
        $rc_img = $this->resolve_col($rc_cols, array('x_image_url', 'Image_URL'));

        $st_sku = $this->resolve_col($st_cols, array('stuller_sku', 'sku'));
        $st_name = $this->resolve_col($st_cols, array('name', 'Name'));
        $st_price = $this->resolve_col($st_cols, array('list_price', 'stuller_showcase_price'));
        $st_img = $this->resolve_col($st_cols, array('stuller_group_images_url', 'stuller_image_url', 'stuller_fully_set_images_url', 'Image URL', 'GroupImages', 'FullySetImages'));

        $ur_sku = $this->resolve_col($ur_cols, array('sku', 'Style No', 'Stock Number'));
        $ur_name = $this->resolve_col($ur_cols, array('product_name', 'Product Name'));
        $ur_price = $this->resolve_col($ur_cols, array('price', 'Lowest Price', 'List Price (source)'));
        $ur_img = $this->resolve_col($ur_cols, array('image_main_url', 'Main Image URL', 'Image 1'));

        $rc_select = "SELECT `id`, "
            . $this->union_text($rc_sku !== '' ? "`{$rc_sku}`" : "''") . " AS sku, "
            . $this->union_text($rc_name !== '' ? "`{$rc_name}`" : "''") . " AS name, "
            . $this->union_text($rc_price !== '' ? "`{$rc_price}`" : "NULL") . " AS price, "
            . $this->union_text($rc_img !== '' ? "`{$rc_img}`" : "''") . " AS image, "
            . "'richard_cannon' AS _source "
            . "FROM `{$rc}` WHERE {$rc_where}";

        $st_img_expr = ($st_img !== '') ? "SUBSTRING_INDEX(`{$st_img}`, ',', 1)" : "''";
        $st_select = "SELECT `id`, "
            . $this->union_text($st_sku !== '' ? "`{$st_sku}`" : "''") . " AS sku, "
            . $this->union_text($st_name !== '' ? "`{$st_name}`" : "''") . " AS name, "
            . $this->union_text($st_price !== '' ? "`{$st_price}`" : "NULL") . " AS price, "
            . $this->union_text($st_img_expr) . " AS image, "
            . "'stuller' AS _source "
            . "FROM `{$st}` WHERE {$st_where}";

        $ur_select = "SELECT `id`, "
            . $this->union_text($ur_sku !== '' ? "`{$ur_sku}`" : "''") . " AS sku, "
            . $this->union_text($ur_name !== '' ? "`{$ur_name}`" : "''") . " AS name, "
            . $this->union_text($ur_price !== '' ? "`{$ur_price}`" : "NULL") . " AS price, "
            . $this->union_text($ur_img !== '' ? "`{$ur_img}`" : "''") . " AS image, "
            . "'urban' AS _source "
            . "FROM `{$ur}` WHERE {$ur_where}";

        $sql = "(" . $rc_select . ") UNION ALL (" . $st_select . ") UNION ALL (" . $ur_select . ") "
            . "ORDER BY `_source` ASC, `id` ASC "
            . "LIMIT " . (int) $offset . ', ' . (int) $limit;

        $this->log_sql('COUNT', 'rc+stuller+urban chains', $count_sql, array());
        $this->log_sql('SELECT', 'rc+stuller+urban chains UNION', $sql, array());

        if ($this->show_sql) {
            return array(
                'products'      => array(),
                'total'         => 0,
                'source_counts' => array('richard_cannon' => 0, 'stuller' => 0, 'urban' => 0),
                'notes'         => $notes,
            );
        }

        $cq = $this->db->query($count_sql);
        $cnt_rc = 0;
        $cnt_st = 0;
        $cnt_ur = 0;
        $total = 0;
        if ($cq && $cq->num_rows()) {
            $row = $cq->row();
            $total = (int) $row->cnt;
            $cnt_rc = (int) $row->cnt_rc;
            $cnt_st = (int) $row->cnt_st;
            $cnt_ur = (int) $row->cnt_ur;
        }

        $q = $this->db->query($sql);
        $products = array();
        if ($q) {
            foreach ($q->result_array() as $r) {
                $src = isset($r['_source']) ? $r['_source'] : 'richard_cannon';
                $label = 'Signature';
                if ($src === 'stuller') {
                    $label = 'Bridal Reserve';
                } elseif ($src === 'urban') {
                    $label = 'Diamond Bayou Originals';
                }
                $products[] = array(
                    'id'           => isset($r['id']) ? $r['id'] : '',
                    'sku'          => isset($r['sku']) ? $r['sku'] : '',
                    'name'         => $this->clean_display_name(isset($r['name']) ? $r['name'] : ''),
                    'price'        => isset($r['price']) ? $r['price'] : '',
                    'image'        => isset($r['image']) ? trim((string) $r['image']) : '',
                    'source'       => $src,
                    'source_label' => $label,
                );
            }
        }

        return array(
            'products'      => $products,
            'total'         => $total,
            'source_counts' => array(
                'richard_cannon' => $cnt_rc,
                'stuller'        => $cnt_st,
                'urban'          => $cnt_ur,
            ),
            'notes'         => $notes,
        );
    }

    private function stuller_clasps_where()
    {
        $cols = $this->table_columns($this->table_stuller);
        $type = $this->resolve_col($cols, array('stuller_product_type'));
        $where = '1=1';
        if ($type !== '') {
            $where .= " AND `{$type}` = 'Clasps'";
        }
        return array($where, array(), $cols);
    }

    private function chain_metal_terms($filter_name)
    {
        $label = trim((string) $filter_name);
        // Gold: karat only (avoid broad %Gold% — slow + too wide)
        if ($label === '10K / 14K / 18K Gold'
            || (stripos($label, 'Gold') !== false && (
                stripos($label, '10K') !== false
                || stripos($label, '14K') !== false
                || stripos($label, '18K') !== false
                || strpos($label, '/') !== false
            ))
        ) {
            return array('10K', '14K', '18K');
        }
        // Silver: tight phrase only
        if (stripos($label, 'Sterling') !== false || stripos($label, 'Silver') !== false || stripos($label, '925') !== false) {
            return array('Sterling Silver');
        }
        return array($label);
    }

    /* ---- RC chains ---- */

    private function rc_chains_where($filter_type, $filter_name)
    {
        $cols = $this->table_columns($this->table_rc);
        $cat  = $this->resolve_col($cols, array('category_name', 'Category', 'x_category'));
        $shade = $this->resolve_col($cols, array('x_shade', 'Shade', 'x_shape', 'Shape'));
        $metal = $this->resolve_col($cols, array('x_metal_content', 'Metal_Content', 'x_color_metal', 'Color_Metal'));
        $size = $this->resolve_col($cols, array('x_size'));

        $where = '1=1';
        $binds = array();

        if ($cat !== '') {
            $where .= " AND `{$cat}` = 'Chains'";
        }

        if ($filter_type === 'style' && $filter_name !== '' && $shade !== '') {
            // x_shade stores multiple styles per product as an HTML-entity
            // comma-separated combo string (e.g. "Adjustable&#44;Box"), so an
            // exact match silently misses most combo rows - LIKE matches any
            // product that includes this style.
            $esc = $this->db->escape_like_str($filter_name);
            $where .= " AND `{$shade}` LIKE '%{$esc}%'";
        }

        if ($filter_type === 'metal' && $filter_name !== '' && $metal !== '') {
            $parts = array();
            foreach ($this->chain_metal_terms($filter_name) as $term) {
                $esc = $this->db->escape_like_str($term);
                $parts[] = "`{$metal}` LIKE '%{$esc}%'";
            }
            if ($parts) {
                $where .= ' AND (' . implode(' OR ', $parts) . ')';
            }
        }

        if ($filter_type === 'length' && $filter_name !== '' && $size !== '') {
            // Menu labels are e.g. 16" / 18" - x_size stores the same value
            // as 16'' / 18'' (two apostrophes, not a real double-quote).
            $digits = preg_replace('/[^0-9.]/', '', $filter_name);
            if ($digits !== '') {
                $where .= " AND `{$size}` = " . $this->db->escape($digits . "''");
            }
        }

        return array($where, $binds, $cols);
    }

    private function count_rc_chains($filter_type, $filter_name)
    {
        list($where, $binds) = $this->rc_chains_where($filter_type, $filter_name);
        return $this->count_where($this->table_rc, $where, $binds);
    }

    private function query_rc_chains($filter_type, $filter_name, $limit, $offset)
    {
        list($where, $binds, $cols) = $this->rc_chains_where($filter_type, $filter_name);
        $rows = $this->select_where($this->table_rc, $where, $binds, $limit, $offset, 'richard_cannon');
        $out = array();
        foreach ($rows as $r) {
            $out[] = $this->normalize_product($r, 'richard_cannon', 'Signature', $cols);
        }
        return $out;
    }

    /* ---- Stuller chains (metal only) ---- */

    private function stuller_chains_where($filter_type, $filter_name)
    {
        $cols = $this->table_columns($this->table_stuller);
        $cat  = $this->resolve_col($cols, array('stuller_category'));
        $name = $this->resolve_col($cols, array('name', 'Name'));

        $where = '1=1';
        $binds = array();

        if ($cat !== '') {
            // stuller_category only ever holds clean exact values (Chains,
            // Diamonds, Jewelry, ...). A leading-wildcard LIKE here can't use
            // the stuller_category index (idx_stcat_name covers
            // stuller_category+name together) and forces a full ~3.4M row
            // scan - exact match uses the index and is ~15x faster.
            $where .= " AND `{$cat}` = 'Chains'";
        }

        if ($filter_type === 'metal' && $filter_name !== '' && $name !== '') {
            if (stripos($filter_name, 'Silver') !== false || stripos($filter_name, 'Sterling') !== false) {
                $where .= " AND `{$name}` LIKE '%Sterling Silver%'";
            } else {
                $parts = array();
                foreach ($this->chain_metal_terms($filter_name) as $term) {
                    $esc = $this->db->escape_like_str($term);
                    $parts[] = "`{$name}` LIKE '%{$esc}%'";
                }
                if ($parts) {
                    $where .= ' AND (' . implode(' OR ', $parts) . ')';
                }
            }
        }

        return array($where, $binds, $cols);
    }

    private function count_stuller_chains($filter_type, $filter_name)
    {
        list($where, $binds) = $this->stuller_chains_where($filter_type, $filter_name);
        return $this->count_where($this->table_stuller, $where, $binds);
    }

    private function query_stuller_chains($filter_type, $filter_name, $limit, $offset)
    {
        list($where, $binds, $cols) = $this->stuller_chains_where($filter_type, $filter_name);
        $rows = $this->select_where($this->table_stuller, $where, $binds, $limit, $offset, 'stuller');
        $out = array();
        foreach ($rows as $r) {
            $out[] = $this->normalize_product($r, 'stuller', 'Bridal Reserve', $cols);
        }
        return $out;
    }

    /* ---- Urban Jewelry chains ---- */

    private function urban_chains_where($filter_type, $filter_name)
    {
        $cols = $this->table_columns($this->table_urban);
        $cat  = $this->resolve_col($cols, array('menu_category', 'category', 'Category'));
        $style = $this->resolve_col($cols, array('style_sub_type', 'Sub-Type'));
        $enabled = $this->resolve_col($cols, array('is_enabled'));

        $where = '1=1';
        $binds = array();

        if ($cat !== '') {
            $where .= " AND `{$cat}` LIKE '%Chains%'";
        }
        if ($enabled !== '') {
            $where .= " AND `{$enabled}` = 1" . $this->urban_hidden_placeholder_sql();
        }

        if ($filter_type === 'urban' && $filter_name !== '' && $style !== '') {
            // Prefer exact match (faster than OR LIKE)
            $where .= " AND `{$style}` = " . $this->db->escape($filter_name);
        }

        return array($where, $binds, $cols);
    }

    private function count_urban_chains($filter_type, $filter_name)
    {
        list($where, $binds) = $this->urban_chains_where($filter_type, $filter_name);
        return $this->count_where($this->table_urban, $where, $binds);
    }

    private function query_urban_chains($filter_type, $filter_name, $limit, $offset)
    {
        list($where, $binds, $cols) = $this->urban_chains_where($filter_type, $filter_name);
        $rows = $this->select_where($this->table_urban, $where, $binds, $limit, $offset, 'urban');
        $out = array();
        foreach ($rows as $r) {
            $out[] = $this->normalize_product($r, 'urban', 'Diamond Bayou Originals', $cols);
        }
        return $out;
    }

    /* ===================== BRACELETS =====================
     * Style      → RC: category_name IN (Bracelets, Baguette) AND x_shade
     * Collection → Overnight: Category='Bracelets' AND categoryvalue LIKE …
     * Metal      → RC x_metal_content + Overnight metalType UNION
     * Urban      → urban_jewelry menu_category LIKE Bracelets + style_sub_type
     * Shop All   → skipped for now
     */

    private function fetch_bracelets($filter_type, $filter_name, $limit, $offset, $q = '', $urban_facets = array(), $urban_genders_sel = array(), $urban_multi_facets = array())
    {
        $notes = array();
        $counts = array(
            'richard_cannon' => 0,
            'overnight'      => 0,
            'urban'          => 0,
        );

        if ($filter_type === '' || $filter_type === 'shop-all') {
            $notes[] = 'Shop All → RC (Bracelets+Baguette+Bangles+Anklets) + Overnight (ProductClass=BRACELET) + Stuller (Bracelets) + Urban (UNION ALL)';
            return $this->fetch_bracelets_all($limit, $offset, $notes);
        }

        if ($filter_type === 'style') {
            $notes[] = "Shop by Style → RC (category_name='Bracelets' OR 'Baguette') AND x_shade";
            list($where, $binds) = $this->rc_bracelets_where($filter_type, $filter_name);
            $counts['richard_cannon'] = $this->count_where($this->table_rc, $where, $binds);
            $rows = $this->select_where($this->table_rc, $where, $binds, $limit, $offset, 'richard_cannon');
            $products = array();
            foreach ($rows as $r) {
                $products[] = $this->normalize_product($r, 'richard_cannon', 'Signature', array());
            }
            return array(
                'products'      => $products,
                'total'         => $counts['richard_cannon'],
                'source_counts' => $counts,
                'notes'         => $notes,
            );
        }

        if ($filter_type === 'collection') {
            $notes[] = "Shop by Collection → Overnight Category='Bracelets' AND categoryvalue LIKE";
            list($where, $binds) = $this->overnight_bracelets_where($filter_type, $filter_name);
            $counts['overnight'] = $this->count_where($this->table_overnight, $where, $binds);
            $rows = $this->select_where($this->table_overnight, $where, $binds, $limit, $offset, 'overnight');
            $products = array();
            foreach ($rows as $r) {
                $products[] = $this->normalize_product($r, 'overnight', 'Atelier', array());
            }
            return array(
                'products'      => $products,
                'total'         => $counts['overnight'],
                'source_counts' => $counts,
                'notes'         => $notes,
            );
        }

        if ($filter_type === 'metal') {
            $notes[] = 'Shop by Metal → RC x_metal_content + Overnight metalType (UNION)';
            return $this->fetch_bracelets_metal_fast($filter_name, $limit, $offset, $notes);
        }

        if ($filter_type === 'urban') {
            $notes[] = "Shop by Collection Urban → urban_jewelry menu_category LIKE '%Bracelets%' AND style_sub_type";
            list($where, $binds) = $this->urban_bracelets_where($filter_type, $filter_name, $q, $urban_facets, $urban_genders_sel, '', $urban_multi_facets);
            $counts['urban'] = $this->count_where($this->table_urban, $where, $binds);
            $products = array();
            // "Diamond Bracelets" also lists the complete diamond bracelets from the Overnight (Atelier) catalog,
            // the same pieces the Overnight manufacturer page shows with Gemstone = Diamond and Finish = Complete.
            $on_where = '';
            if (trim(strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', (string) $filter_name)), '-') === 'diamond-bracelets') {
                $on_cols = $this->table_columns($this->table_overnight);
                $on_class = $this->resolve_col($on_cols, array('ProductClass'));
                $on_gem = $this->resolve_col($on_cols, array('GemstoneType1'));
                $on_fin = $this->resolve_col($on_cols, array('finishLevel'));
                if ($on_class !== '' && $on_gem !== '' && $on_fin !== '') {
                    $on_where = "`{$on_class}` = 'BRACELET' AND `{$on_gem}` LIKE '%Diamond%' AND `{$on_fin}` = 'Complete'";
                    $counts['overnight'] = $this->count_where($this->table_overnight, $on_where, array());
                }
            }
            $urban_take = max(0, min($limit, $counts['urban'] - $offset));
            if ($urban_take > 0) {
                foreach ($this->select_where($this->table_urban, $where, $binds, $urban_take, $offset, 'urban') as $r) {
                    $products[] = $this->normalize_product($r, 'urban', 'Diamond Bayou Originals', array());
                }
            }
            if ($on_where !== '' && count($products) < $limit) {
                $on_offset = max(0, $offset - $counts['urban']);
                foreach ($this->select_where($this->table_overnight, $on_where, array(), $limit - count($products), $on_offset, 'overnight') as $r) {
                    $products[] = $this->normalize_product($r, 'overnight', 'Atelier', array());
                }
            }
            return array(
                'products'      => $products,
                'total'         => $counts['urban'] + $counts['overnight'],
                'source_counts' => $counts,
                'notes'         => $notes,
            );
        }

        $notes[] = 'Bracelets filter not wired yet: ' . $filter_type;
        return array(
            'products'      => array(),
            'total'         => 0,
            'source_counts' => $counts,
            'notes'         => $notes,
        );
    }

    /**
     * Bracelets metal: RC + Overnight — 1 COUNT + 1 UNION SELECT
     */
    private function fetch_bracelets_metal_fast($filter_name, $limit, $offset, $notes)
    {
        list($rc_where) = $this->rc_bracelets_where('metal', $filter_name);
        list($on_where) = $this->overnight_bracelets_where('metal', $filter_name);

        $rc = str_replace('`', '``', $this->table_rc);
        $on = str_replace('`', '``', $this->table_overnight);

        $count_sql = "SELECT (
            (SELECT COUNT(*) FROM `{$rc}` WHERE {$rc_where})
          + (SELECT COUNT(*) FROM `{$on}` WHERE {$on_where})
        ) AS cnt,
        (SELECT COUNT(*) FROM `{$rc}` WHERE {$rc_where}) AS cnt_rc,
        (SELECT COUNT(*) FROM `{$on}` WHERE {$on_where}) AS cnt_on";

        $rc_cols = $this->table_columns($this->table_rc);
        $on_cols = $this->table_columns($this->table_overnight);
        $rc_sku = $this->resolve_col($rc_cols, array('sku', 'default_code'));
        $rc_name = $this->resolve_col($rc_cols, array('name', 'Name'));
        $rc_price = $this->resolve_col($rc_cols, array('list_price', 'price'));
        $rc_img = $this->resolve_col($rc_cols, array('x_image_url', 'Image_URL'));

        $on_sku = $this->resolve_col($on_cols, array('sku', 'entity_id'));
        $on_name = $this->resolve_col($on_cols, array('name', 'Name'));
        $on_price = $this->resolve_col($on_cols, array('price', 'priceRetail'));
        $on_img = $this->resolve_col($on_cols, array('default_image_url', 'image1'));

        $rc_select = "SELECT `id`, "
            . $this->union_text($rc_sku !== '' ? "`{$rc_sku}`" : "''") . " AS sku, "
            . $this->union_text($rc_name !== '' ? "`{$rc_name}`" : "''") . " AS name, "
            . $this->union_text($rc_price !== '' ? "`{$rc_price}`" : "NULL") . " AS price, "
            . $this->union_text($rc_img !== '' ? "`{$rc_img}`" : "''") . " AS image, "
            . "'richard_cannon' AS _source "
            . "FROM `{$rc}` WHERE {$rc_where}";

        $on_select = "SELECT `id`, "
            . $this->union_text($on_sku !== '' ? "`{$on_sku}`" : "''") . " AS sku, "
            . $this->union_text($on_name !== '' ? "`{$on_name}`" : "''") . " AS name, "
            . $this->union_text($on_price !== '' ? "`{$on_price}`" : "NULL") . " AS price, "
            . $this->union_text($on_img !== '' ? "`{$on_img}`" : "''") . " AS image, "
            . "'overnight' AS _source "
            . "FROM `{$on}` WHERE {$on_where}";

        $sql = "(" . $rc_select . ") UNION ALL (" . $on_select . ") "
            . "ORDER BY `_source` ASC, `id` ASC "
            . "LIMIT " . (int) $offset . ', ' . (int) $limit;

        $this->log_sql('COUNT', 'rc+overnight', $count_sql, array());
        $this->log_sql('SELECT', 'rc+overnight UNION', $sql, array());

        if ($this->show_sql) {
            return array(
                'products'      => array(),
                'total'         => 0,
                'source_counts' => array('richard_cannon' => 0, 'overnight' => 0, 'urban' => 0),
                'notes'         => $notes,
            );
        }

        $cq = $this->db->query($count_sql);
        $cnt_rc = 0;
        $cnt_on = 0;
        $total = 0;
        if ($cq && $cq->num_rows()) {
            $row = $cq->row();
            $total = (int) $row->cnt;
            $cnt_rc = (int) $row->cnt_rc;
            $cnt_on = (int) $row->cnt_on;
        }

        $q = $this->db->query($sql);
        $products = array();
        if ($q) {
            foreach ($q->result_array() as $r) {
                $src = isset($r['_source']) ? $r['_source'] : 'richard_cannon';
                $label = ($src === 'overnight') ? 'Atelier' : 'Signature';
                $products[] = array(
                    'id'           => isset($r['id']) ? $r['id'] : '',
                    'sku'          => isset($r['sku']) ? $r['sku'] : '',
                    'name'         => $this->clean_display_name(isset($r['name']) ? $r['name'] : ''),
                    'price'        => isset($r['price']) ? $r['price'] : '',
                    'image'        => isset($r['image']) ? trim((string) $r['image']) : '',
                    'source'       => $src,
                    'source_label' => $label,
                );
            }
        }

        return array(
            'products'      => $products,
            'total'         => $total,
            'source_counts' => array(
                'richard_cannon' => $cnt_rc,
                'overnight'      => $cnt_on,
                'urban'          => 0,
            ),
            'notes'         => $notes,
        );
    }

    /**
     * Bracelets "Shop All": RC + Overnight + Stuller + Urban — 1 COUNT + 1 UNION SELECT.
     */
    private function fetch_bracelets_all($limit, $offset, $notes)
    {
        $rc_cols = $this->table_columns($this->table_rc);
        $rc_cat  = $this->resolve_col($rc_cols, array('category_name', 'Category', 'x_category'));
        $rc_where = "(`{$rc_cat}` = 'Bracelets' OR `{$rc_cat}` = 'Baguette' OR `{$rc_cat}` = 'Bangles' OR `{$rc_cat}` = 'Anklets')";
        $on_where = "`ProductClass` = 'BRACELET'";
        $st_cols = $this->table_columns($this->table_stuller);
        $st_type  = $this->resolve_col($st_cols, array('stuller_product_type', 'ProductType'));
        // Some Stuller exports do not include a product-type column.
        // Exclude that source instead of generating an invalid empty identifier.
        $st_where = ($st_type !== '') ? "`{$st_type}` = 'Bracelets'" : '1=0';
        list($ur_where) = $this->urban_bracelets_where('', '');

        $rc = str_replace('`', '``', $this->table_rc);
        $on = str_replace('`', '``', $this->table_overnight);
        $st = str_replace('`', '``', $this->table_stuller);
        $ur = str_replace('`', '``', $this->table_urban);

        $count_sql = "SELECT (
            (SELECT COUNT(*) FROM `{$rc}` WHERE {$rc_where})
          + (SELECT COUNT(*) FROM `{$on}` WHERE {$on_where})
          + (SELECT COUNT(*) FROM `{$st}` WHERE {$st_where})
          + (SELECT COUNT(*) FROM `{$ur}` WHERE {$ur_where})
        ) AS cnt,
        (SELECT COUNT(*) FROM `{$rc}` WHERE {$rc_where}) AS cnt_rc,
        (SELECT COUNT(*) FROM `{$on}` WHERE {$on_where}) AS cnt_on,
        (SELECT COUNT(*) FROM `{$st}` WHERE {$st_where}) AS cnt_st,
        (SELECT COUNT(*) FROM `{$ur}` WHERE {$ur_where}) AS cnt_ur";

        $rc_cols = $this->table_columns($this->table_rc);
        $on_cols = $this->table_columns($this->table_overnight);
        $st_cols = $this->table_columns($this->table_stuller);
        $ur_cols = $this->table_columns($this->table_urban);

        $rc_sku = $this->resolve_col($rc_cols, array('sku', 'default_code'));
        $rc_name = $this->resolve_col($rc_cols, array('name', 'Name'));
        $rc_price = $this->resolve_col($rc_cols, array('list_price', 'price'));
        $rc_img = $this->resolve_col($rc_cols, array('x_image_url', 'Image_URL'));

        $on_sku = $this->resolve_col($on_cols, array('sku', 'entity_id'));
        $on_name = $this->resolve_col($on_cols, array('name', 'Name'));
        $on_price = $this->resolve_col($on_cols, array('price', 'priceRetail'));
        $on_img = $this->resolve_col($on_cols, array('default_image_url', 'image1'));

        $st_sku = $this->resolve_col($st_cols, array('stuller_sku', 'sku'));
        $st_name = $this->resolve_col($st_cols, array('name'));
        $st_price = $this->resolve_col($st_cols, array('list_price', 'stuller_showcase_price'));
        $st_img = $this->resolve_col($st_cols, array('stuller_image_url', 'stuller_group_images_url', 'stuller_fully_set_images_url', 'Image URL', 'GroupImages', 'FullySetImages'));

        $ur_sku = $this->resolve_col($ur_cols, array('sku', 'Style No', 'Stock Number'));
        $ur_name = $this->resolve_col($ur_cols, array('product_name', 'Product Name'));
        $ur_price = $this->resolve_col($ur_cols, array('price', 'Lowest Price', 'List Price (source)'));
        $ur_img = $this->resolve_col($ur_cols, array('image_main_url', 'Main Image URL', 'Image 1'));

        $rc_select = "SELECT `id`, "
            . $this->union_text($rc_sku !== '' ? "`{$rc_sku}`" : "''") . " AS sku, "
            . $this->union_text($rc_name !== '' ? "`{$rc_name}`" : "''") . " AS name, "
            . $this->union_text($rc_price !== '' ? "`{$rc_price}`" : "NULL") . " AS price, "
            . $this->union_text($rc_img !== '' ? "`{$rc_img}`" : "''") . " AS image, "
            . "'richard_cannon' AS _source "
            . "FROM `{$rc}` WHERE {$rc_where}";

        $on_select = "SELECT `id`, "
            . $this->union_text($on_sku !== '' ? "`{$on_sku}`" : "''") . " AS sku, "
            . $this->union_text($on_name !== '' ? "`{$on_name}`" : "''") . " AS name, "
            . $this->union_text($on_price !== '' ? "`{$on_price}`" : "NULL") . " AS price, "
            . $this->union_text($on_img !== '' ? "`{$on_img}`" : "''") . " AS image, "
            . "'overnight' AS _source "
            . "FROM `{$on}` WHERE {$on_where}";

        $st_select = "SELECT `id`, "
            . $this->union_text($st_sku !== '' ? "`{$st_sku}`" : "''") . " AS sku, "
            . $this->union_text($st_name !== '' ? "`{$st_name}`" : "''") . " AS name, "
            . $this->union_text($st_price !== '' ? "`{$st_price}`" : "NULL") . " AS price, "
            . $this->union_text($st_img !== '' ? "`{$st_img}`" : "''") . " AS image, "
            . "'stuller' AS _source "
            . "FROM `{$st}` WHERE {$st_where}";

        $ur_select = "SELECT `id`, "
            . $this->union_text($ur_sku !== '' ? "`{$ur_sku}`" : "''") . " AS sku, "
            . $this->union_text($ur_name !== '' ? "`{$ur_name}`" : "''") . " AS name, "
            . $this->union_text($ur_price !== '' ? "`{$ur_price}`" : "NULL") . " AS price, "
            . $this->union_text($ur_img !== '' ? "`{$ur_img}`" : "''") . " AS image, "
            . "'urban' AS _source "
            . "FROM `{$ur}` WHERE {$ur_where}";

        $sql = "(" . $rc_select . ") UNION ALL (" . $on_select . ") UNION ALL (" . $st_select . ") UNION ALL (" . $ur_select . ") "
            . "ORDER BY `_source` ASC, `id` ASC "
            . "LIMIT " . (int) $offset . ', ' . (int) $limit;

        $this->log_sql('COUNT', 'rc+overnight+stuller+urban', $count_sql, array());
        $this->log_sql('SELECT', 'rc+overnight+stuller+urban UNION', $sql, array());

        if ($this->show_sql) {
            return array(
                'products'      => array(),
                'total'         => 0,
                'source_counts' => array('richard_cannon' => 0, 'overnight' => 0, 'stuller' => 0, 'urban' => 0),
                'notes'         => $notes,
            );
        }

        $cq = $this->db->query($count_sql);
        $cnt_rc = 0;
        $cnt_on = 0;
        $cnt_st = 0;
        $cnt_ur = 0;
        $total = 0;
        if ($cq && $cq->num_rows()) {
            $row = $cq->row();
            $total = (int) $row->cnt;
            $cnt_rc = (int) $row->cnt_rc;
            $cnt_on = (int) $row->cnt_on;
            $cnt_st = (int) $row->cnt_st;
            $cnt_ur = (int) $row->cnt_ur;
        }

        $q = $this->db->query($sql);
        $products = array();
        if ($q) {
            foreach ($q->result_array() as $r) {
                $src = isset($r['_source']) ? $r['_source'] : 'richard_cannon';
                $label = 'Signature';
                if ($src === 'overnight') {
                    $label = 'Atelier';
                } elseif ($src === 'stuller') {
                    $label = 'Bridal Reserve';
                } elseif ($src === 'urban') {
                    $label = 'Diamond Bayou Originals';
                }
                $products[] = array(
                    'id'           => isset($r['id']) ? $r['id'] : '',
                    'sku'          => isset($r['sku']) ? $r['sku'] : '',
                    'name'         => $this->clean_display_name(isset($r['name']) ? $r['name'] : ''),
                    'price'        => isset($r['price']) ? $r['price'] : '',
                    'image'        => isset($r['image']) ? trim((string) $r['image']) : '',
                    'source'       => $src,
                    'source_label' => $label,
                );
            }
        }

        return array(
            'products'      => $products,
            'total'         => $total,
            'source_counts' => array(
                'richard_cannon' => $cnt_rc,
                'overnight'      => $cnt_on,
                'stuller'        => $cnt_st,
                'urban'          => $cnt_ur,
            ),
            'notes'         => $notes,
        );
    }

    private function bracelet_metal_terms($filter_name)
    {
        $label = trim((string) $filter_name);
        // Menu: "10K / 14K Gold"
        if (stripos($label, 'Gold') !== false || strpos($label, '/') !== false) {
            $terms = array();
            if (stripos($label, '10K') !== false || strpos($label, '/') !== false) {
                $terms[] = '10K';
            }
            if (stripos($label, '14K') !== false || strpos($label, '/') !== false) {
                $terms[] = '14K';
            }
            return $terms ? $terms : array('10K', '14K');
        }
        if (stripos($label, 'Sterling') !== false || stripos($label, 'Silver') !== false || stripos($label, '925') !== false) {
            return array('Sterling Silver', 'Silver', '925');
        }
        return array($label);
    }

    private function rc_bracelets_where($filter_type, $filter_name)
    {
        $cols = $this->table_columns($this->table_rc);
        $cat  = $this->resolve_col($cols, array('category_name', 'Category', 'x_category'));
        $shade = $this->resolve_col($cols, array('x_shade', 'Shade', 'x_shape', 'Shape'));
        $metal = $this->resolve_col($cols, array('x_metal_content', 'Metal_Content', 'x_color_metal'));

        $where = '1=1';
        $binds = array();

        // "Bangle" is its own top-level category_name ('Bangles', 110 rows),
        // not an x_shade style value within Bracelets/Baguette - matching it
        // against x_shade returns zero results.
        $is_bangle_style = ($filter_type === 'style' && strcasecmp(trim($filter_name), 'Bangle') === 0);

        if ($cat !== '') {
            if ($is_bangle_style) {
                $where .= " AND `{$cat}` = 'Bangles'";
            } elseif ($filter_type === 'metal') {
                $where .= " AND `{$cat}` LIKE '%Bracelets%'";
            } else {
                $where .= " AND (`{$cat}` = 'Bracelets' OR `{$cat}` = 'Baguette')";
            }
        }

        if ($filter_type === 'style' && !$is_bangle_style && $filter_name !== '' && $shade !== '') {
            // x_shade stores multiple styles per product as an HTML-entity
            // comma-separated combo string (e.g. "Curb&#44;Fancy&#44;Link"),
            // so an exact match silently misses most combo rows - LIKE
            // matches any product that includes this style.
            $esc = $this->db->escape_like_str($filter_name);
            $where .= " AND `{$shade}` LIKE '%{$esc}%'";
        }

        if ($filter_type === 'metal' && $filter_name !== '' && $metal !== '') {
            $parts = array();
            foreach ($this->bracelet_metal_terms($filter_name) as $term) {
                $esc = $this->db->escape_like_str($term);
                $parts[] = "`{$metal}` LIKE '%{$esc}%'";
            }
            if ($parts) {
                $where .= ' AND (' . implode(' OR ', $parts) . ')';
            }
        }

        return array($where, $binds, $cols);
    }

    private function overnight_bracelets_where($filter_type, $filter_name)
    {
        $cols = $this->table_columns($this->table_overnight);
        // `Category` holds sub-style/collection labels (Bezel Set, XO, ...),
        // NOT the top-level product type - matching it against 'Bracelets'
        // only catches ~5-50 rows out of 1038 real bracelets. `ProductClass`
        // is the real top-level type column (RING/BRACELET/PENDANT/...).
        $class = $this->resolve_col($cols, array('ProductClass'));
        $val  = $this->resolve_col($cols, array('categoryvalue'));
        $metal = $this->resolve_col($cols, array('metalType'));

        $where = '1=1';
        $binds = array();

        if ($class !== '') {
            $where .= " AND `{$class}` = 'BRACELET'";
        }

        if ($filter_type === 'collection' && $filter_name !== '' && $val !== '') {
            $esc = $this->db->escape_like_str($filter_name);
            $where .= " AND `{$val}` LIKE '%{$esc}%'";
        }

        if ($filter_type === 'metal' && $filter_name !== '' && $metal !== '') {
            $parts = array();
            foreach ($this->bracelet_metal_terms($filter_name) as $term) {
                $esc = $this->db->escape_like_str($term);
                $parts[] = "`{$metal}` LIKE '%{$esc}%'";
            }
            if ($parts) {
                $where .= ' AND (' . implode(' OR ', $parts) . ')';
            }
        }

        return array($where, $binds, $cols);
    }

    private function urban_bracelets_where($filter_type, $filter_name, $q = '', $facets = array(), $genders_sel = array(), $exclude_facet = '', $multi_facets = array())
    {
        $cols = $this->table_columns($this->table_urban);
        $cat  = $this->resolve_col($cols, array('menu_category', 'category', 'Category'));
        $style = $this->resolve_col($cols, array('style_sub_type', 'Sub-Type'));
        $enabled = $this->resolve_col($cols, array('is_enabled'));
        $gender_col = $this->resolve_col($cols, array('gender'));

        $where = '1=1';
        $binds = array();

        if ($cat !== '') {
            $where .= " AND `{$cat}` LIKE '%Bracelets%'";
        }
        if ($enabled !== '') {
            $where .= " AND `{$enabled}` = 1" . $this->urban_hidden_placeholder_sql();
        }

        if ($filter_type === 'urban' && $filter_name !== '' && $style !== '') {
            $where .= " AND `{$style}` = " . $this->db->escape($filter_name);
        }

        // Search — SKU / product name / style
        if ($q !== '') {
            $esc = $this->db->escape_like_str($q);
            $search_cols = array_filter(array(
                $this->resolve_col($cols, array('sku', 'Style No', 'Stock Number')),
                $this->resolve_col($cols, array('product_name', 'Product Name')),
                $style,
            ));
            if (!empty($search_cols)) {
                $parts = array();
                foreach (array_unique($search_cols) as $sc) {
                    $parts[] = "`{$sc}` LIKE '%{$esc}%'";
                }
                $where .= ' AND (' . implode(' OR ', $parts) . ')';
            }
        }

        // Metal Color — single-select (matches the radio-style swatch picker)
        if ($exclude_facet !== 'metal_color') {
            $val = isset($facets['metal_color']) ? trim((string) $facets['metal_color']) : '';
            if ($val !== '') {
                $col = $this->resolve_col($cols, array('metal_color'));
                if ($col !== '') {
                    $where .= " AND `{$col}` = ?";
                    $binds[] = $val;
                }
            }
        }

        // Karat / Stone Type / Shape / Color / Clarity — multi-select
        // checkbox groups, OR-matched within each facet (AND across facets)
        foreach ($this->urban_multi_facet_keys as $fkey) {
            if ($fkey === $exclude_facet) {
                continue;
            }
            $vals = isset($multi_facets[$fkey]) ? $multi_facets[$fkey] : array();
            if (empty($vals)) {
                continue;
            }
            $col = $this->resolve_col($cols, array($this->urban_facet_cols[$fkey]));
            if ($col === '') {
                continue;
            }
            $placeholders = implode(',', array_fill(0, count($vals), '?'));
            $where .= " AND `{$col}` IN ({$placeholders})";
            foreach ($vals as $v) {
                $binds[] = $v;
            }
        }

        // Price bucket
        if ($exclude_facet !== 'price') {
            $price_val = isset($facets['price']) ? trim((string) $facets['price']) : '';
            if ($price_val !== '' && isset($this->urban_price_buckets[$price_val])) {
                $price_col = $this->resolve_col($cols, array('price', 'Lowest Price', 'List Price (source)'));
                if ($price_col !== '') {
                    list($min, $max) = $this->urban_price_buckets[$price_val];
                    $expr = "CAST(`{$price_col}` AS DECIMAL(10,2))";
                    if ($min !== null) {
                        $where .= " AND {$expr} >= ?";
                        $binds[] = $min;
                    }
                    if ($max !== null) {
                        $where .= " AND {$expr} < ?";
                        $binds[] = $max;
                    }
                }
            }
        }

        // Gender multi-select — combo strings ("Men, Women, Unisex"), OR-matched
        if ($exclude_facet !== 'gender' && !empty($genders_sel) && $gender_col !== '') {
            $parts = array();
            foreach ($genders_sel as $g) {
                $token = $this->db->escape(strtolower(trim($g)));
                $parts[] = "FIND_IN_SET({$token}, REPLACE(LOWER(`{$gender_col}`), ' ', '')) > 0";
            }
            $where .= ' AND (' . implode(' OR ', $parts) . ')';
        }

        return array($where, $binds, $cols);
    }

    /**
     * Cascading filter option lists for the Urban Bracelets "More Filters"
     * panel — each facet's own option list respects every OTHER currently
     * active facet (but not itself), same pattern as the Urban Jewelry
     * admin panel.
     */
    private function urban_bracelets_filter_options($filter_name, $facets, $multi_facets, $genders_sel, $q)
    {
        $cols = $this->table_columns($this->table_urban);
        $safe = str_replace('`', '``', $this->table_urban);
        $out = array();

        foreach (array_keys($this->urban_facet_cols) as $fkey) {
            list($where, $binds) = $this->urban_bracelets_where('urban', $filter_name, $q, $facets, $genders_sel, $fkey, $multi_facets);
            $col = $this->resolve_col($cols, array($this->urban_facet_cols[$fkey]));
            if ($col === '') {
                $out[$fkey] = array();
                continue;
            }
            $sql = "SELECT DISTINCT `{$col}` AS v FROM `{$safe}` WHERE `{$col}` IS NOT NULL AND TRIM(`{$col}`) <> '' AND ({$where}) ORDER BY `{$col}` ASC LIMIT 200";
            $qres = empty($binds) ? $this->db->query($sql) : $this->db->query($sql, $binds);
            $vals = array();
            if ($qres && $qres->num_rows() > 0) {
                foreach ($qres->result_array() as $r) {
                    $v = trim((string) $r['v']);
                    if ($v !== '') {
                        $vals[] = $v;
                    }
                }
            }
            $out[$fkey] = $vals;
        }

        $out['price'] = array_keys($this->urban_price_buckets);
        $out['gender'] = $this->urban_genders;

        return $out;
    }

    /* ===================== EARRINGS =====================
     * Type       → RC only: category_name='Earrings' AND x_backing
     * Shape      → RC (x_shape) + Overnight (CenterShape) UNION ALL
     * Collection → Overnight only: categoryvalue LIKE
     * Metal      → RC (x_metal_content) + Overnight (metalType) UNION ALL
     * All        → RC + Overnight UNION ALL
     */

    private function fetch_earrings($filter_type, $filter_name, $limit, $offset)
    {
        $notes = array();
        $counts = array(
            'richard_cannon' => 0,
            'overnight'      => 0,
        );

        if ($filter_type === '' || $filter_type === 'shop-all') {
            $notes[] = 'Shop All → RC (category_name=Earrings) + Overnight (ProductClass=EARRING) UNION ALL';
            return $this->fetch_earrings_all($limit, $offset, $notes);
        }

        if ($filter_type === 'type') {
            $notes[] = "Shop by Type → RC category_name='Earrings' AND x_backing";
            list($where, $binds) = $this->rc_earrings_where($filter_type, $filter_name);
            $counts['richard_cannon'] = $this->count_where($this->table_rc, $where, $binds);
            $rows = $this->select_where($this->table_rc, $where, $binds, $limit, $offset, 'richard_cannon');
            $products = array();
            foreach ($rows as $r) {
                $products[] = $this->normalize_product($r, 'richard_cannon', 'Signature', array());
            }
            return array(
                'products'      => $products,
                'total'         => $counts['richard_cannon'],
                'source_counts' => $counts,
                'notes'         => $notes,
            );
        }

        if ($filter_type === 'collection') {
            $notes[] = "Shop by Collection → Overnight ProductClass='EARRING' AND categoryvalue LIKE";
            list($where, $binds) = $this->overnight_earrings_where($filter_type, $filter_name);
            $counts['overnight'] = $this->count_where($this->table_overnight, $where, $binds);
            $rows = $this->select_where($this->table_overnight, $where, $binds, $limit, $offset, 'overnight');
            $products = array();
            foreach ($rows as $r) {
                $products[] = $this->normalize_product($r, 'overnight', 'Atelier', array());
            }
            return array(
                'products'      => $products,
                'total'         => $counts['overnight'],
                'source_counts' => $counts,
                'notes'         => $notes,
            );
        }

        if ($filter_type === 'shape') {
            $notes[] = 'Shop by Shape → one COUNT(sum) + one UNION ALL SELECT (RC x_shape + Overnight CenterShape)';
            return $this->fetch_earrings_shape_fast($filter_name, $limit, $offset, $notes);
        }

        if ($filter_type === 'metal') {
            $notes[] = 'Shop by Metal → one COUNT(sum) + one UNION ALL SELECT (RC x_metal_content + Overnight metalType)';
            return $this->fetch_earrings_metal_fast($filter_name, $limit, $offset, $notes);
        }

        $notes[] = 'Earrings filter not wired yet: ' . $filter_type;
        return array(
            'products'      => array(),
            'total'         => 0,
            'source_counts' => $counts,
            'notes'         => $notes,
        );
    }

    /* ---- RC earrings ---- */

    private function rc_earrings_where($filter_type, $filter_name)
    {
        $cols = $this->table_columns($this->table_rc);
        $cat    = $this->resolve_col($cols, array('category_name', 'Category', 'x_category'));
        $back   = $this->resolve_col($cols, array('x_backing'));
        $shape  = $this->resolve_col($cols, array('x_shape', 'Shape'));
        $metal  = $this->resolve_col($cols, array('x_metal_content', 'Metal_Content', 'x_color_metal'));

        $where = '1=1';
        $binds = array();

        if ($cat !== '') {
            $where .= " AND `{$cat}` = 'Earrings'";
        }

        if ($filter_type === 'type' && $filter_name !== '' && $back !== '') {
            $parts = array();
            foreach ($this->earrings_type_terms($filter_name) as $term) {
                $parts[] = "`{$back}` = " . $this->db->escape($term);
            }
            if ($parts) {
                $where .= ' AND (' . implode(' OR ', $parts) . ')';
            }
        }

        if ($filter_type === 'shape' && $filter_name !== '' && $shape !== '') {
            // Match a complete shape token. Plain LIKE makes "Pear" also
            // match "Pearl", mixing two separate menu filters.
            $pattern = '(^|[^A-Za-z0-9])' . preg_quote(trim($filter_name), '/') . '([^A-Za-z0-9]|$)';
            $where .= " AND `{$shape}` REGEXP " . $this->db->escape($pattern);
        }

        if ($filter_type === 'metal' && $filter_name !== '' && $metal !== '') {
            // LIKE, not exact - some rows are mixed-metal combo values like
            // "925 Sterling and 18K" which still belong to a "925" search.
            $parts = array();
            foreach ($this->earrings_metal_terms($filter_name) as $term) {
                $esc = $this->db->escape_like_str($term);
                $parts[] = "`{$metal}` LIKE '%{$esc}%'";
            }
            if ($parts) {
                $where .= ' AND (' . implode(' OR ', $parts) . ')';
            }
        }

        return array($where, $binds, $cols);
    }

    /* ---- Overnight earrings ---- */

    private function overnight_earrings_where($filter_type, $filter_name)
    {
        $cols = $this->table_columns($this->table_overnight);
        $class = $this->resolve_col($cols, array('ProductClass'));
        $val   = $this->resolve_col($cols, array('categoryvalue'));
        $shape = $this->resolve_col($cols, array('CenterShape'));
        $metal = $this->resolve_col($cols, array('metalType'));

        $where = '1=1';
        $binds = array();

        if ($class !== '') {
            $where .= " AND `{$class}` = 'EARRING'";
        }

        if ($filter_type === 'collection' && $filter_name !== '' && $val !== '') {
            $esc = $this->db->escape_like_str($filter_name);
            $where .= " AND `{$val}` LIKE '%{$esc}%'";
        }

        if ($filter_type === 'shape' && $filter_name !== '' && $shape !== '') {
            $where .= " AND `{$shape}` = " . $this->db->escape(strtoupper(trim($filter_name)));
        }

        if ($filter_type === 'metal' && $filter_name !== '' && $metal !== '') {
            if (in_array('925', $this->earrings_metal_terms($filter_name), true)) {
                // Overnight has no silver earrings metal data at all.
                $where .= " AND 1=0";
            } else {
                $where .= " AND `{$metal}` LIKE '%Gold%'";
            }
        }

        return array($where, $binds, $cols);
    }

    /**
     * Shape: 1 combined COUNT + 1 UNION ALL page query (RC + Overnight).
     */
    private function fetch_earrings_shape_fast($filter_name, $limit, $offset, $notes)
    {
        list($rc_where) = $this->rc_earrings_where('shape', $filter_name);
        list($on_where) = $this->overnight_earrings_where('shape', $filter_name);

        $rc = str_replace('`', '``', $this->table_rc);
        $on = str_replace('`', '``', $this->table_overnight);

        $count_sql = "SELECT (
            (SELECT COUNT(*) FROM `{$rc}` WHERE {$rc_where})
          + (SELECT COUNT(*) FROM `{$on}` WHERE {$on_where})
        ) AS cnt,
        (SELECT COUNT(*) FROM `{$rc}` WHERE {$rc_where}) AS cnt_rc,
        (SELECT COUNT(*) FROM `{$on}` WHERE {$on_where}) AS cnt_on";

        list($rc_select, $on_select) = $this->earrings_union_selects($rc_where, $on_where);

        $sql = "(" . $rc_select . ") UNION ALL (" . $on_select . ") "
            . "ORDER BY `_source` ASC, `id` ASC "
            . "LIMIT " . (int) $offset . ', ' . (int) $limit;

        return $this->run_earrings_union($count_sql, $sql, $notes);
    }

    /**
     * Metal: 1 combined COUNT + 1 UNION ALL page query (RC + Overnight).
     */
    private function fetch_earrings_metal_fast($filter_name, $limit, $offset, $notes)
    {
        list($rc_where) = $this->rc_earrings_where('metal', $filter_name);
        list($on_where) = $this->overnight_earrings_where('metal', $filter_name);

        $rc = str_replace('`', '``', $this->table_rc);
        $on = str_replace('`', '``', $this->table_overnight);

        $count_sql = "SELECT (
            (SELECT COUNT(*) FROM `{$rc}` WHERE {$rc_where})
          + (SELECT COUNT(*) FROM `{$on}` WHERE {$on_where})
        ) AS cnt,
        (SELECT COUNT(*) FROM `{$rc}` WHERE {$rc_where}) AS cnt_rc,
        (SELECT COUNT(*) FROM `{$on}` WHERE {$on_where}) AS cnt_on";

        list($rc_select, $on_select) = $this->earrings_union_selects($rc_where, $on_where);

        $sql = "(" . $rc_select . ") UNION ALL (" . $on_select . ") "
            . "ORDER BY `_source` ASC, `id` ASC "
            . "LIMIT " . (int) $offset . ', ' . (int) $limit;

        return $this->run_earrings_union($count_sql, $sql, $notes);
    }

    /**
     * Earrings "Shop All": RC + Overnight — 1 COUNT + 1 UNION SELECT.
     */
    private function fetch_earrings_all($limit, $offset, $notes)
    {
        $rc_cols = $this->table_columns($this->table_rc);
        $rc_cat  = $this->resolve_col($rc_cols, array('category_name', 'Category', 'x_category'));
        $rc_where = "`{$rc_cat}` = 'Earrings'";
        $on_where = "`ProductClass` = 'EARRING'";

        $rc = str_replace('`', '``', $this->table_rc);
        $on = str_replace('`', '``', $this->table_overnight);

        $count_sql = "SELECT (
            (SELECT COUNT(*) FROM `{$rc}` WHERE {$rc_where})
          + (SELECT COUNT(*) FROM `{$on}` WHERE {$on_where})
        ) AS cnt,
        (SELECT COUNT(*) FROM `{$rc}` WHERE {$rc_where}) AS cnt_rc,
        (SELECT COUNT(*) FROM `{$on}` WHERE {$on_where}) AS cnt_on";

        list($rc_select, $on_select) = $this->earrings_union_selects($rc_where, $on_where);

        $sql = "(" . $rc_select . ") UNION ALL (" . $on_select . ") "
            . "ORDER BY `_source` ASC, `id` ASC "
            . "LIMIT " . (int) $offset . ', ' . (int) $limit;

        return $this->run_earrings_union($count_sql, $sql, $notes);
    }

    private function earrings_union_selects($rc_where, $on_where)
    {
        $rc_cols = $this->table_columns($this->table_rc);
        $on_cols = $this->table_columns($this->table_overnight);

        $rc_sku = $this->resolve_col($rc_cols, array('sku', 'default_code'));
        $rc_name = $this->resolve_col($rc_cols, array('name', 'Name'));
        $rc_price = $this->resolve_col($rc_cols, array('list_price', 'price'));
        $rc_img = $this->resolve_col($rc_cols, array('x_image_url', 'Image_URL'));

        $on_sku = $this->resolve_col($on_cols, array('sku', 'entity_id'));
        $on_name = $this->resolve_col($on_cols, array('name', 'Name'));
        $on_price = $this->resolve_col($on_cols, array('price', 'priceRetail'));
        $on_img = $this->resolve_col($on_cols, array('default_image_url', 'image1'));

        $rc = str_replace('`', '``', $this->table_rc);
        $on = str_replace('`', '``', $this->table_overnight);

        $rc_select = "SELECT `id`, "
            . $this->union_text($rc_sku !== '' ? "`{$rc_sku}`" : "''") . " AS sku, "
            . $this->union_text($rc_name !== '' ? "`{$rc_name}`" : "''") . " AS name, "
            . $this->union_text($rc_price !== '' ? "`{$rc_price}`" : "NULL") . " AS price, "
            . $this->union_text($rc_img !== '' ? "`{$rc_img}`" : "''") . " AS image, "
            . "'richard_cannon' AS _source "
            . "FROM `{$rc}` WHERE {$rc_where}";

        $on_select = "SELECT `id`, "
            . $this->union_text($on_sku !== '' ? "`{$on_sku}`" : "''") . " AS sku, "
            . $this->union_text($on_name !== '' ? "`{$on_name}`" : "''") . " AS name, "
            . $this->union_text($on_price !== '' ? "`{$on_price}`" : "NULL") . " AS price, "
            . $this->union_text($on_img !== '' ? "`{$on_img}`" : "''") . " AS image, "
            . "'overnight' AS _source "
            . "FROM `{$on}` WHERE {$on_where}";

        return array($rc_select, $on_select);
    }

    private function run_earrings_union($count_sql, $sql, $notes)
    {
        $this->log_sql('COUNT', 'rc+overnight earrings', $count_sql, array());
        $this->log_sql('SELECT', 'rc+overnight earrings UNION', $sql, array());

        if ($this->show_sql) {
            return array(
                'products'      => array(),
                'total'         => 0,
                'source_counts' => array('richard_cannon' => 0, 'overnight' => 0),
                'notes'         => $notes,
            );
        }

        $cq = $this->db->query($count_sql);
        $cnt_rc = 0;
        $cnt_on = 0;
        $total = 0;
        if ($cq && $cq->num_rows()) {
            $row = $cq->row();
            $total = (int) $row->cnt;
            $cnt_rc = (int) $row->cnt_rc;
            $cnt_on = (int) $row->cnt_on;
        }

        $q = $this->db->query($sql);
        $products = array();
        if ($q) {
            foreach ($q->result_array() as $r) {
                $src = isset($r['_source']) ? $r['_source'] : 'richard_cannon';
                $label = ($src === 'overnight') ? 'Atelier' : 'Signature';
                $products[] = array(
                    'id'           => isset($r['id']) ? $r['id'] : '',
                    'sku'          => isset($r['sku']) ? $r['sku'] : '',
                    'name'         => $this->clean_display_name(isset($r['name']) ? $r['name'] : ''),
                    'price'        => isset($r['price']) ? $r['price'] : '',
                    'image'        => isset($r['image']) ? trim((string) $r['image']) : '',
                    'source'       => $src,
                    'source_label' => $label,
                );
            }
        }

        return array(
            'products'      => $products,
            'total'         => $total,
            'source_counts' => array(
                'richard_cannon' => $cnt_rc,
                'overnight'      => $cnt_on,
            ),
            'notes'         => $notes,
        );
    }

    private function earrings_type_terms($filter_name)
    {
        $label = strtolower(trim((string) $filter_name));
        if (strpos($label, 'stud') !== false) {
            return array('Screw Back', 'Push Back', 'Snap Lock');
        }
        if (strpos($label, 'hoop') !== false) {
            return array('Endless Hoop');
        }
        if (strpos($label, 'drop') !== false || strpos($label, 'dangle') !== false) {
            return array('French Wire', 'Lever Back');
        }
        if (strpos($label, 'clip') !== false) {
            return array('Omega Back');
        }
        return array($filter_name);
    }

    private function earrings_metal_terms($filter_name)
    {
        $label = trim((string) $filter_name);
        if (stripos($label, 'Silver') !== false || stripos($label, 'Sterling') !== false || stripos($label, '925') !== false) {
            // RC stores plain "925" for earrings, not "Sterling Silver".
            return array('925');
        }
        return array('10K', '14K', '18K');
    }

    /* ===================== PENDANTS =====================
     * Shape      → RC (x_shape) + Overnight (CenterShape) UNION ALL
     * Collection → Overnight only: categoryvalue LIKE
     * Metal      → RC (x_metal_content) + Overnight (metalType) UNION ALL
     * Urban      → urban_jewelry (style_sub_type LIKE - values have a
     *              "Pendants" suffix the menu labels don't, e.g. DB has
     *              "Religious Pendants" but the menu label is "Religious")
     * All        → RC + Overnight + Urban UNION ALL
     */

    private function fetch_pendants($filter_type, $filter_name, $limit, $offset)
    {
        $notes = array();
        $counts = array(
            'richard_cannon' => 0,
            'overnight'      => 0,
            'urban'          => 0,
        );

        if ($filter_type === '' || $filter_type === 'shop-all') {
            $notes[] = 'Shop All → RC (category_name=Pendants) + Overnight (ProductClass=PENDANT) + Urban (menu_category LIKE Pendant) UNION ALL';
            return $this->fetch_pendants_all($limit, $offset, $notes);
        }

        if ($filter_type === 'collection') {
            $notes[] = "Shop by Collection → Overnight ProductClass='PENDANT' AND categoryvalue LIKE";
            list($where, $binds) = $this->overnight_pendants_where($filter_type, $filter_name);
            $counts['overnight'] = $this->count_where($this->table_overnight, $where, $binds);
            $rows = $this->select_where($this->table_overnight, $where, $binds, $limit, $offset, 'overnight');
            $products = array();
            foreach ($rows as $r) {
                $products[] = $this->normalize_product($r, 'overnight', 'Atelier', array());
            }
            return array(
                'products'      => $products,
                'total'         => $counts['overnight'],
                'source_counts' => $counts,
                'notes'         => $notes,
            );
        }

        if ($filter_type === 'urban') {
            $notes[] = 'Shop by Collection Urban → urban_jewelry menu_category LIKE Pendant AND style_sub_type LIKE';
            list($where, $binds) = $this->urban_pendants_where($filter_type, $filter_name);
            $counts['urban'] = $this->count_where($this->table_urban, $where, $binds);
            $rows = $this->select_where($this->table_urban, $where, $binds, $limit, $offset, 'urban');
            $products = array();
            foreach ($rows as $r) {
                $products[] = $this->normalize_product($r, 'urban', 'Diamond Bayou Originals', array());
            }
            return array(
                'products'      => $products,
                'total'         => $counts['urban'],
                'source_counts' => $counts,
                'notes'         => $notes,
            );
        }

        if ($filter_type === 'shape') {
            $notes[] = 'Shop by Shape → one COUNT(sum) + one UNION ALL SELECT (RC x_shape + Overnight CenterShape)';
            return $this->fetch_pendants_shape_fast($filter_name, $limit, $offset, $notes);
        }

        if ($filter_type === 'metal') {
            $notes[] = 'Shop by Metal → one COUNT(sum) + one UNION ALL SELECT (RC x_metal_content + Overnight metalType)';
            return $this->fetch_pendants_metal_fast($filter_name, $limit, $offset, $notes);
        }

        $notes[] = 'Pendants filter not wired yet: ' . $filter_type;
        return array(
            'products'      => array(),
            'total'         => 0,
            'source_counts' => $counts,
            'notes'         => $notes,
        );
    }

    /* ---- RC pendants ---- */

    private function rc_pendants_where($filter_type, $filter_name)
    {
        $cols = $this->table_columns($this->table_rc);
        $cat   = $this->resolve_col($cols, array('category_name', 'Category', 'x_category'));
        $shape = $this->resolve_col($cols, array('x_shape', 'Shape'));
        $metal = $this->resolve_col($cols, array('x_metal_content', 'Metal_Content', 'x_color_metal'));

        $where = '1=1';
        $binds = array();

        if ($cat !== '') {
            $where .= " AND `{$cat}` = 'Pendants'";
        }

        if ($filter_type === 'shape' && $filter_name !== '' && $shape !== '') {
            // Keep Pear and Pearl as distinct submenu filters.
            $pattern = '(^|[^A-Za-z0-9])' . preg_quote(trim($filter_name), '/') . '([^A-Za-z0-9]|$)';
            $where .= " AND `{$shape}` REGEXP " . $this->db->escape($pattern);
        }

        if ($filter_type === 'metal' && $filter_name !== '' && $metal !== '') {
            // LIKE, not exact - mixed-metal combo values like "925 Sterling
            // and 18K" still belong to a "925" (or "18K") search.
            $parts = array();
            foreach ($this->pendants_metal_terms($filter_name) as $term) {
                $esc = $this->db->escape_like_str($term);
                $parts[] = "`{$metal}` LIKE '%{$esc}%'";
            }
            if ($parts) {
                $where .= ' AND (' . implode(' OR ', $parts) . ')';
            }
        }

        return array($where, $binds, $cols);
    }

    /* ---- Overnight pendants ---- */

    private function overnight_pendants_where($filter_type, $filter_name)
    {
        $cols = $this->table_columns($this->table_overnight);
        $class = $this->resolve_col($cols, array('ProductClass'));
        $val   = $this->resolve_col($cols, array('categoryvalue'));
        $shape = $this->resolve_col($cols, array('CenterShape'));
        $metal = $this->resolve_col($cols, array('metalType'));

        $where = '1=1';
        $binds = array();

        if ($class !== '') {
            $where .= " AND `{$class}` = 'PENDANT'";
        }

        if ($filter_type === 'collection' && $filter_name !== '' && $val !== '') {
            $esc = $this->db->escape_like_str($filter_name);
            $where .= " AND `{$val}` LIKE '%{$esc}%'";
        }

        if ($filter_type === 'shape' && $filter_name !== '' && $shape !== '') {
            $where .= " AND `{$shape}` = " . $this->db->escape(strtoupper(trim($filter_name)));
        }

        if ($filter_type === 'metal' && $filter_name !== '' && $metal !== '') {
            if (in_array('Stainless', $this->pendants_metal_terms($filter_name), true)
                || in_array('925', $this->pendants_metal_terms($filter_name), true)
            ) {
                // Overnight pendants have no Silver or Stainless Steel metal data at all.
                $where .= " AND 1=0";
            } else {
                $where .= " AND `{$metal}` LIKE '%Gold%'";
            }
        }

        return array($where, $binds, $cols);
    }

    /* ---- Urban pendants ---- */

    private function urban_pendants_where($filter_type, $filter_name)
    {
        $cols = $this->table_columns($this->table_urban);
        $cat     = $this->resolve_col($cols, array('menu_category', 'category', 'Category'));
        $style   = $this->resolve_col($cols, array('style_sub_type', 'Sub-Type'));
        $enabled = $this->resolve_col($cols, array('is_enabled'));

        $where = '1=1';
        $binds = array();

        if ($cat !== '') {
            $where .= " AND `{$cat}` LIKE '%Pendant%'";
        }
        if ($enabled !== '') {
            $where .= " AND `{$enabled}` = 1" . $this->urban_hidden_placeholder_sql();
        }

        if ($filter_type === 'urban' && $filter_name !== '' && $style !== '') {
            // style_sub_type values carry a "Pendants"/"Pendant" suffix the
            // menu's short labels (e.g. "Religious") don't have.
            $esc = $this->db->escape_like_str($filter_name);
            $where .= " AND `{$style}` LIKE '%{$esc}%'";
        }

        return array($where, $binds, $cols);
    }

    /**
     * Shape: 1 combined COUNT + 1 UNION ALL page query (RC + Overnight).
     */
    private function fetch_pendants_shape_fast($filter_name, $limit, $offset, $notes)
    {
        list($rc_where) = $this->rc_pendants_where('shape', $filter_name);
        list($on_where) = $this->overnight_pendants_where('shape', $filter_name);
        return $this->run_pendants_rc_on_union($rc_where, $on_where, $notes, $limit, $offset);
    }

    /**
     * Metal: 1 combined COUNT + 1 UNION ALL page query (RC + Overnight).
     */
    private function fetch_pendants_metal_fast($filter_name, $limit, $offset, $notes)
    {
        list($rc_where) = $this->rc_pendants_where('metal', $filter_name);
        list($on_where) = $this->overnight_pendants_where('metal', $filter_name);
        return $this->run_pendants_rc_on_union($rc_where, $on_where, $notes, $limit, $offset);
    }

    private function run_pendants_rc_on_union($rc_where, $on_where, $notes, $limit, $offset)
    {
        $rc = str_replace('`', '``', $this->table_rc);
        $on = str_replace('`', '``', $this->table_overnight);

        $count_sql = "SELECT (
            (SELECT COUNT(*) FROM `{$rc}` WHERE {$rc_where})
          + (SELECT COUNT(*) FROM `{$on}` WHERE {$on_where})
        ) AS cnt,
        (SELECT COUNT(*) FROM `{$rc}` WHERE {$rc_where}) AS cnt_rc,
        (SELECT COUNT(*) FROM `{$on}` WHERE {$on_where}) AS cnt_on";

        list($rc_select, $on_select) = $this->pendants_union_selects($rc_where, $on_where);

        $sql = "(" . $rc_select . ") UNION ALL (" . $on_select . ") "
            . "ORDER BY `_source` ASC, `id` ASC "
            . "LIMIT " . (int) $offset . ', ' . (int) $limit;

        return $this->run_pendants_union($count_sql, $sql, $notes, false);
    }

    /**
     * Pendants "Shop All": RC + Overnight + Urban — 1 COUNT + 1 UNION SELECT.
     */
    private function fetch_pendants_all($limit, $offset, $notes)
    {
        $rc_cols = $this->table_columns($this->table_rc);
        $rc_cat  = $this->resolve_col($rc_cols, array('category_name', 'Category', 'x_category'));
        $rc_where = "`{$rc_cat}` = 'Pendants'";
        $on_where = "`ProductClass` = 'PENDANT'";
        list($ur_where) = $this->urban_pendants_where('', '');

        $rc = str_replace('`', '``', $this->table_rc);
        $on = str_replace('`', '``', $this->table_overnight);
        $ur = str_replace('`', '``', $this->table_urban);

        $count_sql = "SELECT (
            (SELECT COUNT(*) FROM `{$rc}` WHERE {$rc_where})
          + (SELECT COUNT(*) FROM `{$on}` WHERE {$on_where})
          + (SELECT COUNT(*) FROM `{$ur}` WHERE {$ur_where})
        ) AS cnt,
        (SELECT COUNT(*) FROM `{$rc}` WHERE {$rc_where}) AS cnt_rc,
        (SELECT COUNT(*) FROM `{$on}` WHERE {$on_where}) AS cnt_on,
        (SELECT COUNT(*) FROM `{$ur}` WHERE {$ur_where}) AS cnt_ur";

        $ur_cols = $this->table_columns($this->table_urban);
        $ur_sku = $this->resolve_col($ur_cols, array('sku', 'Style No', 'Stock Number'));
        $ur_name = $this->resolve_col($ur_cols, array('product_name', 'Product Name'));
        $ur_price = $this->resolve_col($ur_cols, array('price', 'Lowest Price', 'List Price (source)'));
        $ur_img = $this->resolve_col($ur_cols, array('image_main_url', 'Main Image URL', 'Image 1'));

        list($rc_select, $on_select) = $this->pendants_union_selects($rc_where, $on_where);

        $ur_select = "SELECT `id`, "
            . $this->union_text($ur_sku !== '' ? "`{$ur_sku}`" : "''") . " AS sku, "
            . $this->union_text($ur_name !== '' ? "`{$ur_name}`" : "''") . " AS name, "
            . $this->union_text($ur_price !== '' ? "`{$ur_price}`" : "NULL") . " AS price, "
            . $this->union_text($ur_img !== '' ? "`{$ur_img}`" : "''") . " AS image, "
            . "'urban' AS _source "
            . "FROM `{$ur}` WHERE {$ur_where}";

        $sql = "(" . $rc_select . ") UNION ALL (" . $on_select . ") UNION ALL (" . $ur_select . ") "
            . "ORDER BY `_source` ASC, `id` ASC "
            . "LIMIT " . (int) $offset . ', ' . (int) $limit;

        return $this->run_pendants_union($count_sql, $sql, $notes, true);
    }

    private function pendants_union_selects($rc_where, $on_where)
    {
        $rc_cols = $this->table_columns($this->table_rc);
        $on_cols = $this->table_columns($this->table_overnight);

        $rc_sku = $this->resolve_col($rc_cols, array('sku', 'default_code'));
        $rc_name = $this->resolve_col($rc_cols, array('name', 'Name'));
        $rc_price = $this->resolve_col($rc_cols, array('list_price', 'price'));
        $rc_img = $this->resolve_col($rc_cols, array('x_image_url', 'Image_URL'));

        $on_sku = $this->resolve_col($on_cols, array('sku', 'entity_id'));
        $on_name = $this->resolve_col($on_cols, array('name', 'Name'));
        $on_price = $this->resolve_col($on_cols, array('price', 'priceRetail'));
        $on_img = $this->resolve_col($on_cols, array('default_image_url', 'image1'));

        $rc = str_replace('`', '``', $this->table_rc);
        $on = str_replace('`', '``', $this->table_overnight);

        $rc_select = "SELECT `id`, "
            . $this->union_text($rc_sku !== '' ? "`{$rc_sku}`" : "''") . " AS sku, "
            . $this->union_text($rc_name !== '' ? "`{$rc_name}`" : "''") . " AS name, "
            . $this->union_text($rc_price !== '' ? "`{$rc_price}`" : "NULL") . " AS price, "
            . $this->union_text($rc_img !== '' ? "`{$rc_img}`" : "''") . " AS image, "
            . "'richard_cannon' AS _source "
            . "FROM `{$rc}` WHERE {$rc_where}";

        $on_select = "SELECT `id`, "
            . $this->union_text($on_sku !== '' ? "`{$on_sku}`" : "''") . " AS sku, "
            . $this->union_text($on_name !== '' ? "`{$on_name}`" : "''") . " AS name, "
            . $this->union_text($on_price !== '' ? "`{$on_price}`" : "NULL") . " AS price, "
            . $this->union_text($on_img !== '' ? "`{$on_img}`" : "''") . " AS image, "
            . "'overnight' AS _source "
            . "FROM `{$on}` WHERE {$on_where}";

        return array($rc_select, $on_select);
    }

    private function run_pendants_union($count_sql, $sql, $notes, $has_urban)
    {
        $this->log_sql('COUNT', 'pendants union', $count_sql, array());
        $this->log_sql('SELECT', 'pendants union', $sql, array());

        $empty_counts = $has_urban
            ? array('richard_cannon' => 0, 'overnight' => 0, 'urban' => 0)
            : array('richard_cannon' => 0, 'overnight' => 0);

        if ($this->show_sql) {
            return array('products' => array(), 'total' => 0, 'source_counts' => $empty_counts, 'notes' => $notes);
        }

        $cq = $this->db->query($count_sql);
        $cnt_rc = 0;
        $cnt_on = 0;
        $cnt_ur = 0;
        $total = 0;
        if ($cq && $cq->num_rows()) {
            $row = $cq->row();
            $total = (int) $row->cnt;
            $cnt_rc = (int) $row->cnt_rc;
            $cnt_on = (int) $row->cnt_on;
            if ($has_urban) {
                $cnt_ur = (int) $row->cnt_ur;
            }
        }

        $q = $this->db->query($sql);
        $products = array();
        if ($q) {
            foreach ($q->result_array() as $r) {
                $src = isset($r['_source']) ? $r['_source'] : 'richard_cannon';
                $label = 'Signature';
                if ($src === 'overnight') {
                    $label = 'Atelier';
                } elseif ($src === 'urban') {
                    $label = 'Diamond Bayou Originals';
                }
                $products[] = array(
                    'id'           => isset($r['id']) ? $r['id'] : '',
                    'sku'          => isset($r['sku']) ? $r['sku'] : '',
                    'name'         => $this->clean_display_name(isset($r['name']) ? $r['name'] : ''),
                    'price'        => isset($r['price']) ? $r['price'] : '',
                    'image'        => isset($r['image']) ? trim((string) $r['image']) : '',
                    'source'       => $src,
                    'source_label' => $label,
                );
            }
        }

        $source_counts = $has_urban
            ? array('richard_cannon' => $cnt_rc, 'overnight' => $cnt_on, 'urban' => $cnt_ur)
            : array('richard_cannon' => $cnt_rc, 'overnight' => $cnt_on);

        return array(
            'products'      => $products,
            'total'         => $total,
            'source_counts' => $source_counts,
            'notes'         => $notes,
        );
    }

    private function pendants_metal_terms($filter_name)
    {
        $label = trim((string) $filter_name);
        if (stripos($label, 'Stainless') !== false) {
            return array('Stainless');
        }
        if (stripos($label, 'Silver') !== false || stripos($label, 'Sterling') !== false || stripos($label, '925') !== false) {
            return array('925');
        }
        return array('10K', '14K');
    }

    /* ===================== URBAN JEWELRY (standalone category) =====================
     * Style      → urban_jewelry, menu_category='Pendants' + style_sub_type LIKE
     * Chains     → urban_jewelry, menu_category='Chains' + style_sub_type =
     * Bracelets  → urban_jewelry, menu_category='Bracelets' + style_sub_type =
     * Metal      → urban_jewelry, metal_color = (across all 3 sub-categories)
     * Gender     → urban_jewelry, gender LIKE (combo string, across all 3)
     * All        → urban_jewelry, is_enabled=1 (no menu_category restriction)
     * Brand      → urban_jewelry, brand IN ('Diamond Bayou','') - "Diamond Bayou Originals"
     */

    private function fetch_urban_jewelry($filter_type, $filter_name, $limit, $offset)
    {
        $notes = array();

        if ($filter_type === 'style') {
            $notes[] = "Shop by Style → urban_jewelry menu_category='Pendants' AND style_sub_type LIKE";
            list($where, $binds) = $this->urban_pendants_where('urban', $filter_name);
            return $this->run_urban_jewelry_single($where, $binds, $limit, $offset, $notes);
        }

        if ($filter_type === 'chains') {
            $notes[] = "Shop Chains → urban_jewelry menu_category LIKE Chains AND style_sub_type =";
            list($where, $binds) = $this->urban_chains_where('urban', $filter_name);
            return $this->run_urban_jewelry_single($where, $binds, $limit, $offset, $notes);
        }

        if ($filter_type === 'bracelets') {
            $notes[] = "Shop Bracelets → urban_jewelry menu_category LIKE Bracelets AND style_sub_type =";
            list($where, $binds) = $this->urban_bracelets_where('urban', $filter_name);
            return $this->run_urban_jewelry_single($where, $binds, $limit, $offset, $notes);
        }

        if ($filter_type === 'metal') {
            $notes[] = 'Shop by Metal → urban_jewelry metal_color = (all categories combined)';
            list($where, $binds) = $this->urban_jewelry_metal_where($filter_name);
            return $this->run_urban_jewelry_single($where, $binds, $limit, $offset, $notes);
        }

        if ($filter_type === 'gender') {
            $notes[] = 'Shop by Gender → urban_jewelry gender LIKE (all categories combined)';
            list($where, $binds) = $this->urban_jewelry_gender_where($filter_name);
            return $this->run_urban_jewelry_single($where, $binds, $limit, $offset, $notes);
        }

        if ($filter_type === 'brand') {
            $notes[] = "Diamond Bayou Originals → urban_jewelry brand IN ('Diamond Bayou','')";
            list($where, $binds) = $this->urban_jewelry_brand_where();
            return $this->run_urban_jewelry_single($where, $binds, $limit, $offset, $notes);
        }

        // Shop All / '' → every enabled row, no category restriction
        $notes[] = 'Shop All → urban_jewelry is_enabled=1, all categories';
        $where = '1=1';
        $cols = $this->table_columns($this->table_urban);
        $enabled = $this->resolve_col($cols, array('is_enabled'));
        if ($enabled !== '') {
            $where .= " AND `{$enabled}` = 1" . $this->urban_hidden_placeholder_sql();
        }
        return $this->run_urban_jewelry_single($where, array(), $limit, $offset, $notes);
    }

    private function urban_jewelry_metal_where($filter_name)
    {
        $cols = $this->table_columns($this->table_urban);
        $enabled = $this->resolve_col($cols, array('is_enabled'));
        $metal = $this->resolve_col($cols, array('metal_color'));

        $where = '1=1';
        if ($enabled !== '') {
            $where .= " AND `{$enabled}` = 1" . $this->urban_hidden_placeholder_sql();
        }
        if ($filter_name !== '' && $metal !== '') {
            // metal_color values are clean exact terms (Yellow Gold, White
            // Gold, Sterling Silver, Stainless Steel, ...) - confirmed
            // against live data, no combo-string issue here.
            $where .= " AND `{$metal}` = " . $this->db->escape($filter_name);
        }
        return array($where, array());
    }

    private function urban_jewelry_gender_where($filter_name)
    {
        $cols = $this->table_columns($this->table_urban);
        $enabled = $this->resolve_col($cols, array('is_enabled'));
        $gender = $this->resolve_col($cols, array('gender'));

        $where = '1=1';
        if ($enabled !== '') {
            $where .= " AND `{$enabled}` = 1" . $this->urban_hidden_placeholder_sql();
        }
        if ($filter_name !== '' && $gender !== '') {
            // Match comma-separated tokens exactly; "Men" must not match "Women".
            $token = $this->db->escape(strtolower(trim($filter_name)));
            $where .= " AND FIND_IN_SET({$token}, REPLACE(LOWER(`{$gender}`), ' ', '')) > 0";
        }
        return array($where, array());
    }

    private function urban_jewelry_brand_where()
    {
        $cols = $this->table_columns($this->table_urban);
        $enabled = $this->resolve_col($cols, array('is_enabled'));
        $brand = $this->resolve_col($cols, array('brand'));

        $where = '1=1';
        if ($enabled !== '') {
            $where .= " AND `{$enabled}` = 1" . $this->urban_hidden_placeholder_sql();
        }
        if ($brand !== '') {
            // Brand is blank on ~1,599 rows (assumed house brand by
            // default) and explicitly 'Diamond Bayou' on ~3,136; a small
            // number are tagged with other brands (Jewelry Hip Hop, Diamond
            // Bazaar, Hublot) and are excluded here.
            $where .= " AND (`{$brand}` = 'Diamond Bayou' OR `{$brand}` = '' OR `{$brand}` IS NULL)";
        }
        return array($where, array());
    }

    private function run_urban_jewelry_single($where, $binds, $limit, $offset, $notes)
    {
        $total = $this->count_where($this->table_urban, $where, $binds);
        $rows = $this->select_where($this->table_urban, $where, $binds, $limit, $offset, 'urban');
        $products = array();
        foreach ($rows as $r) {
            $products[] = $this->normalize_product($r, 'urban', 'Diamond Bayou Originals', array());
        }
        return array(
            'products'      => $products,
            'total'         => $total,
            'source_counts' => array('urban' => $total),
            'notes'         => $notes,
        );
    }

    /* ===================== OUR COLLECTIONS =====================
     * The collection menu is intentionally source-specific:
     * Urban Jewelry -> urban_jewelry
     * Fine Jewelry -> filtered_richard_cannon_products_fixed
     * Mountings & Settings -> overnight_mounting_api
     * Stuller is excluded per the implementation map.
     */
    private function fetch_our_collections($filter_type, $filter_name, $limit, $offset)
    {
        if ($filter_type === 'urban') {
            $cols = $this->table_columns($this->table_urban);
            $category = $this->resolve_col($cols, array('menu_category', 'category', 'Category'));
            $sub_type = $this->resolve_col($cols, array('sub_type', 'style_sub_type', 'Sub-Type'));
            $enabled = $this->resolve_col($cols, array('is_enabled'));
            $top_category = stripos($filter_name, 'Chains') !== false ? 'Chains' : 'Pendants';
            $where = '1=1';
            if ($category !== '') {
                $where .= " AND `{$category}` = " . $this->db->escape($top_category);
            }
            if ($sub_type !== '' && $filter_name !== '') {
                $where .= " AND `{$sub_type}` = " . $this->db->escape($filter_name);
            }
            if ($enabled !== '') {
                $where .= " AND `{$enabled}` = 1" . $this->urban_hidden_placeholder_sql();
            }
            return $this->run_collection_source(
                $this->table_urban, 'urban', 'Diamond Bayou Originals', $where,
                $limit, $offset,
                array("Our Collections / Urban Jewelry -> {$top_category}, Sub-Type='{$filter_name}'")
            );
        }

        if ($filter_type === 'fine') {
            $cols = $this->table_columns($this->table_rc);
            $category = $this->resolve_col($cols, array('category_name', 'Category', 'x_category'));
            $where = $category !== '' && $filter_name !== ''
                ? "`{$category}` = " . $this->db->escape($filter_name)
                : '1=0';
            return $this->run_collection_source(
                $this->table_rc, 'richard_cannon', 'Fine Jewelry', $where,
                $limit, $offset,
                array("Our Collections / Fine Jewelry -> Richard Cannon category_name='{$filter_name}'")
            );
        }

        $fine_style_filters = array(
            'fine-ring-shape' => array(
                'Rings', 'x_shape', array('x_shape', 'Shape', 'Diamond Shape', 'Diamond Shapes'),
            ),
            'fine-ring-setting' => array(
                'Rings', 'x_setting_type', array('x_setting_type', 'Setting Type', 'Setting', 'Ring Setting'),
            ),
            'fine-earring-shape' => array(
                'Earrings', 'x_shape', array('x_shape', 'Shape', 'Diamond Shape', 'Diamond Shapes'),
            ),
            'fine-earring-backing' => array(
                'Earrings', 'x_backing', array('x_backing', 'Earring Back', 'Earring Back Type', 'Back Finding'),
            ),
            'fine-necklace-chain' => array(
                'Necklaces', 'x_chain_type', array('x_chain_type', 'Chain Type', 'Chain/Bracelet Style', 'Chain Bracelet Style'),
            ),
            'fine-pendant-shape' => array(
                'Pendants', 'x_shape', array('x_shape', 'Shape', 'Diamond Shape', 'Diamond Shapes'),
            ),
            'fine-bracelet-chain' => array(
                'Bracelets', 'x_chain_type', array('x_chain_type', 'Chain Type', 'Chain/Bracelet Style', 'Chain Bracelet Style'),
            ),
            'fine-chain-style' => array(
                'Chains', 'x_chain_type', array('x_chain_type', 'Chain Type', 'Chain/Bracelet Style', 'Chain Bracelet Style'),
            ),
        );
        if (isset($fine_style_filters[$filter_type])) {
            $cols = $this->table_columns($this->table_rc);
            $category = $this->resolve_col($cols, array('category_name', 'Category', 'x_category'));
            $field = $this->resolve_col($cols, $fine_style_filters[$filter_type][2]);
            $category_name = $fine_style_filters[$filter_type][0];
            $where = '1=0';
            $category_where = $category !== ''
                ? "`{$category}` = " . $this->db->escape($category_name)
                : '1=0';
            if ($field !== '' && $filter_name !== '' && $category !== '') {
                $escaped_filter = $this->db->escape_like_str($filter_name);
                $where = $category_where . " AND `{$field}` LIKE '%{$escaped_filter}%'";

                // Imported production headers and values have changed between
                // workbook versions. Never leave a customer-facing menu empty:
                // if the approved field/value has no rows, show its category.
                if (!$this->show_sql && $this->count_where($this->table_rc, $where, array()) === 0) {
                    $where = $category_where;
                }
            } elseif ($category !== '') {
                $where = $category_where;
            }
            return $this->run_collection_source(
                $this->table_rc, 'richard_cannon', 'Fine Jewelry', $where,
                $limit, $offset,
                array("Shop by Style / {$category_name} -> Richard Cannon {$fine_style_filters[$filter_type][1]} LIKE '%{$filter_name}%' (category fallback enabled)")
            );
        }

        if ($filter_type === 'mountings') {
            $cols = $this->table_columns($this->table_overnight);
            $category = $this->resolve_col($cols, array('categoryvalue'));
            // Overnight stores one or more hierarchical collection paths in
            // categoryvalue (for example "Engagement Rings/Solitaires/..."),
            // so an exact comparison makes every top-level menu link empty.
            $escaped_filter = $this->db->escape_like_str($filter_name);
            $where = $category !== '' && $filter_name !== ''
                ? "`{$category}` LIKE '%{$escaped_filter}%'"
                : '1=0';
            return $this->run_collection_source(
                $this->table_overnight, 'overnight', 'Mountings & Settings', $where,
                $limit, $offset,
                array("Our Collections / Mountings & Settings -> Overnight categoryvalue LIKE '%{$filter_name}%'")
            );
        }

        return array(
            'products' => array(),
            'total' => 0,
            'source_counts' => array(),
            'notes' => array('Choose an Our Collections menu group.'),
        );
    }

    private function run_collection_source($table, $source, $source_label, $where, $limit, $offset, $notes)
    {
        $total = $this->count_where($table, $where, array());
        $rows = $this->select_where($table, $where, array(), $limit, $offset, $source);
        $products = array();
        foreach ($rows as $row) {
            $products[] = $this->normalize_product($row, $source, $source_label, array());
        }
        return array(
            'products' => $products,
            'total' => $total,
            'source_counts' => array($source => $total),
            'notes' => $notes,
        );
    }

    /* ===================== LAB JEWELRY =====================
     * Single source: filtered_lab_jewelry_products_fixed (Category, Style,
     * Metal_Karat, Metal_Color, Price). Price is the list web price.
     * filter_type 'rings-style' => Category='Rings' AND Style=<label>.
     * Style values are stored upper-case; the column collation is
     * case-insensitive so the menu label matches directly.
     */
    private $lab_style_categories = array(
        'rings-style'     => 'Rings',
        'bracelets-style' => 'Bracelets',
        'pendants-style'  => 'Pendants',
        'earrings-style'  => 'Earrings',
        // The production Lab Jewelry import stores necklace designs in the
        // Chains category (Tennis = 660, Diamond By Yard = 54), not Necklaces.
        'necklaces-style' => 'Chains',
        'chains-style'    => 'Chains',
        'other-style'     => 'Other',
    );

    private function fetch_lab_jewelry($filter_type, $filter_name, $limit, $offset)
    {
        $notes = array();
        $where = '1=1';
        if ($filter_type === 'category' && in_array($filter_name, lab_jewelry_category_options(), true)) {
            $notes[] = "Shop All {$filter_name} → {$this->table_lab} category='{$filter_name}'";
            $where = '`category` = ' . $this->db->escape($filter_name);
        } elseif (isset($this->lab_style_categories[$filter_type]) && $filter_name !== '') {
            $category = $this->lab_style_categories[$filter_type];
            $notes[] = "Shop {$category} by Style → {$this->table_lab} category='{$category}' AND sub_type=";
            $where = '`category` = ' . $this->db->escape($category)
                . ' AND `sub_type` = ' . $this->db->escape($filter_name);
        } elseif ($filter_type === 'diamond-type' && $filter_name !== '') {
            // Every row in lab_jewelry_products is a lab-grown design.
            $notes[] = "Shop by Diamond Type → {$this->table_lab} stone_type=";
            $where = '`stone_type` = ' . $this->db->escape(stripos($filter_name, 'lab') !== false ? 'Lab Diamond' : $filter_name);
        } elseif ($filter_type === 'metal' && $filter_name !== '') {
            $notes[] = "Shop by Metal → {$this->table_lab} karat/metal";
            if (stripos($filter_name, 'platinum') !== false) {
                $where = '`metal` LIKE ' . $this->db->escape('%Platinum%');
            } else {
                $where = "`karat` IN ('10K','14K','18K')";
            }
        } else {
            $notes[] = "Shop All → {$this->table_lab}, all categories";
        }

        $total = $this->count_where($this->table_lab, $where, array());
        $rows = $this->select_where($this->table_lab, $where, array(), $limit, $offset, 'lab');
        $products = array();
        foreach ($rows as $r) {
            $products[] = $this->normalize_product($r, 'lab', 'Lab Jewelry', array());
        }

        return array(
            'products'      => $products,
            'total'         => $total,
            'source_counts' => array('lab' => $total),
            'notes'         => $notes,
        );
    }

    /* ===================== DIAMONDS (loose) =====================
     * Single source: filtered_diamond_products_fixed (821,526 rows).
     * category_name buckets: 'Natural Diamonds' (33,500), 'Color Diamonds'
     * (778,771 - x_color_metal holds both real GIA D-N letter grades and
     * true fancy-color names mixed together; fancy names only for the
     * Colored Diamonds filter), 'Lab Diamonds' (8,017), 'Color Lab
     * Diamonds' (1,234).
     */

    private $diamond_fancy_colors = array('Black', 'Yellow', 'Pink', 'Brown', 'Green', 'Purple', 'Blue', 'Orange', 'Red');

    private function fetch_diamonds($filter_type, $filter_name, $limit, $offset)
    {
        $notes = array();
        list($where, $binds) = $this->diamonds_where($filter_type, $filter_name);
        $counts = array('diamonds' => $this->count_where($this->table_diamonds, $where, $binds));
        $rows = $this->select_where($this->table_diamonds, $where, $binds, $limit, $offset, 'diamonds');
        $products = array();
        foreach ($rows as $r) {
            $products[] = $this->normalize_product($r, 'diamonds', 'The Vault', array());
        }

        $labels = array(
            'shape' => "Shop by Shape → Natural Diamonds, x_shape LIKE",
            'color' => "Colored Diamonds → Color Diamonds, x_color_metal (fancy names only)",
            'lab-shape' => "Lab-Grown Diamonds → Lab Diamonds, x_shape LIKE",
            'lab-color' => "Lab-Grown Colored Diamonds → Color Lab Diamonds, x_color_metal",
        );
        $notes[] = isset($labels[$filter_type]) ? $labels[$filter_type] : 'Shop All Diamonds';

        return array(
            'products'      => $products,
            'total'         => $counts['diamonds'],
            'source_counts' => $counts,
            'notes'         => $notes,
        );
    }

    private function diamonds_where($filter_type, $filter_name)
    {
        $cols = $this->table_columns($this->table_diamonds);
        $cat = $this->resolve_col($cols, array('category_name'));
        $shape = $this->resolve_col($cols, array('x_shape'));
        $color = $this->resolve_col($cols, array('x_color_metal'));

        $where = '1=1';
        $binds = array();

        if ($filter_type === 'shape') {
            if ($cat !== '') {
                $where .= " AND `{$cat}` = 'Natural Diamonds'";
            }
            if ($filter_name !== '' && $shape !== '') {
                $esc = $this->db->escape_like_str($filter_name);
                $where .= " AND `{$shape}` LIKE '%{$esc}%'";
            }
        } elseif ($filter_type === 'lab-shape') {
            if ($cat !== '') {
                $where .= " AND `{$cat}` = 'Lab Diamonds'";
            }
            if ($filter_name !== '' && $shape !== '') {
                $esc = $this->db->escape_like_str($filter_name);
                $where .= " AND `{$shape}` LIKE '%{$esc}%'";
            }
        } elseif ($filter_type === 'color') {
            if ($cat !== '') {
                $where .= " AND `{$cat}` = 'Color Diamonds'";
            }
            if ($filter_name !== '' && $color !== '') {
                $where .= " AND `{$color}` = " . $this->db->escape(strtoupper(trim($filter_name)));
            } elseif ($color !== '') {
                // Base "Colored Diamonds" listing (no specific color
                // picked yet) - still exclude the ~772K plain GIA-graded
                // rows (D-N letter grades) so this never silently shows
                // colorless diamonds under a "Colored Diamonds" heading.
                $terms = array();
                foreach ($this->diamond_fancy_colors as $c) {
                    $terms[] = "'" . strtoupper($c) . "'";
                }
                $where .= " AND `{$color}` IN (" . implode(',', $terms) . ")";
            }
        } elseif ($filter_type === 'lab-color') {
            if ($cat !== '') {
                $where .= " AND `{$cat}` = 'Color Lab Diamonds'";
            }
            if ($filter_name !== '' && $color !== '') {
                $where .= " AND `{$color}` = " . $this->db->escape(strtoupper(trim($filter_name)));
            }
        } else {
            // Shop All Diamonds - every category in this table, junk rows
            // (Earrings/Remounts/etc. - 4 stray non-diamond category_name
            // values, 1 row each) excluded.
            if ($cat !== '') {
                $where .= " AND `{$cat}` IN ('Natural Diamonds','Color Diamonds','Lab Diamonds','Color Lab Diamonds')";
            }
        }

        return array($where, $binds);
    }

    /* ===================== NECKLACES =====================
     * Chain Style / Length / Gemstone → RC only: category_name='Necklaces'
     * Components → Stuller only: stuller_category='Chains' AND
     *              stuller_product_type='Necklaces' (Stuller's own
     *              taxonomy has no standalone "chain" product_type at all;
     *              its "Chains" category is entirely made up of Necklaces/
     *              Clasps/Bracelets/Bulk-Chain/Components/Bails subtypes)
     * All        → RC + Overnight + Stuller (same Chains/Necklaces gate as Components)
     */

    private function fetch_necklaces($filter_type, $filter_name, $limit, $offset)
    {
        $notes = array();

        if ($filter_type === 'components') {
            $notes[] = "Necklace Chain Components → Stuller stuller_category='Chains' AND stuller_product_type='Necklaces'";
            list($where, $binds) = $this->necklace_components_where();
            $counts = array('stuller' => $this->count_where($this->table_stuller, $where, $binds));
            $rows = $this->select_where($this->table_stuller, $where, $binds, $limit, $offset, 'stuller');
            $products = array();
            foreach ($rows as $r) {
                $products[] = $this->normalize_product($r, 'stuller', 'Bridal Reserve', array());
            }
            return array(
                'products'      => $products,
                'total'         => $counts['stuller'],
                'source_counts' => $counts,
                'notes'         => $notes,
            );
        }

        if ($filter_type === '' || $filter_type === 'shop-all') {
            $notes[] = 'Shop All → RC (category_name=Necklaces) + Overnight (ProductClass=NECKLACE) + Stuller (stuller_category=Chains, stuller_product_type=Necklaces)';
            list($stuller_where, ) = $this->necklace_components_where();
            $sources = array(
                $this->cl_rc_source("`category_name` = 'Necklaces'", 'necklaces_rc', 'Signature'),
                $this->cl_overnight_source("`ProductClass` = 'NECKLACE'", 'necklaces_on', 'Atelier'),
                $this->cl_stuller_source($stuller_where, 'necklaces_st', 'Bridal Reserve'),
            );
            return $this->run_clearance_union($sources, $limit, $offset, $notes);
        }

        $notes[] = "Shop by " . ucfirst($filter_type) . " → RC category_name='Necklaces'";
        list($where, $binds) = $this->rc_necklaces_where($filter_type, $filter_name);
        $counts = array('richard_cannon' => $this->count_where($this->table_rc, $where, $binds));
        $rows = $this->select_where($this->table_rc, $where, $binds, $limit, $offset, 'richard_cannon');
        $products = array();
        foreach ($rows as $r) {
            $products[] = $this->normalize_product($r, 'richard_cannon', 'Signature', array());
        }
        return array(
            'products'      => $products,
            'total'         => $counts['richard_cannon'],
            'source_counts' => $counts,
            'notes'         => $notes,
        );
    }

    private function rc_necklaces_where($filter_type, $filter_name)
    {
        $cols = $this->table_columns($this->table_rc);
        $cat = $this->resolve_col($cols, array('category_name', 'Category', 'x_category'));
        // x_shade holds shape/silhouette words (Fancy, Heart, Panther...), not chain
        // styles at all — x_chain_type is the column that actually has Link/Cable/
        // Omega/Rope/etc, confirmed against live data (x_shade never matched any
        // Chain Style menu value, so every style link 404'd to zero results).
        $chain_type = $this->resolve_col($cols, array('x_chain_type', 'x_shade', 'Shade'));
        $size = $this->resolve_col($cols, array('x_size'));
        $stone = $this->resolve_col($cols, array('x_stone_type'));
        $dia_count = $this->resolve_col($cols, array('x_number_of_diamonds'));

        $where = '1=1';
        $binds = array();

        if ($cat !== '') {
            $where .= " AND `{$cat}` = 'Necklaces'";
        }

        if ($filter_type === 'style' && $filter_name !== '' && $chain_type !== '') {
            $esc = $this->db->escape_like_str($filter_name);
            $where .= " AND `{$chain_type}` LIKE '%{$esc}%'";
        }

        if ($filter_type === 'length' && $filter_name !== '' && $size !== '') {
            $digits = preg_replace('/[^0-9.]/', '', $filter_name);
            if ($digits !== '') {
                $where .= " AND `{$size}` = " . $this->db->escape($digits . "''");
            }
        }

        // x_stone_type only ever tags accent/secondary gemstones (Citrine,
        // Blue Topaz, Onyx...) - it never contains the word "Diamond" even
        // though ~48 of these necklaces do carry diamonds, tracked instead
        // in x_number_of_diamonds (e.g. "16 (Diamond)", "1 (Center Diamond)").
        // "Diamond" menu link needs that column instead, or it always 404s.
        if ($filter_type === 'gemstone' && strtolower($filter_name) === 'diamond' && $dia_count !== '') {
            $where .= " AND `{$dia_count}` LIKE '%Diamond%'";
        } elseif ($filter_type === 'gemstone' && $filter_name !== '' && $stone !== '') {
            $esc = $this->db->escape_like_str($filter_name);
            $where .= " AND `{$stone}` LIKE '%{$esc}%'";
        }

        return array($where, $binds);
    }

    private function necklace_components_where()
    {
        $cols = $this->table_columns($this->table_stuller);
        $cat = $this->resolve_col($cols, array('stuller_category'));
        $type = $this->resolve_col($cols, array('stuller_product_type'));

        $where = '1=1';
        if ($cat !== '') {
            $where .= " AND `{$cat}` = 'Chains'";
        }
        if ($type !== '') {
            $where .= " AND `{$type}` = 'Necklaces'";
        }
        return array($where, array());
    }

    /* ===================== WEDDING BANDS =====================
     * Stuller exports classify bands either in a dedicated Wedding-Bands
     * category or under Rings with "band" in the description/name.
     */

    private function fetch_wedding_bands($filter_type, $filter_name, $limit, $offset)
    {
        // The production filtered Stuller table has no wedding-band category
        // or style metadata. These dedicated tables drive the existing live
        // wedding-band catalogs and detail/checkout pages.
        $catalogs = array(
            'diamond'  => array('stuller_products_wb_diamonds', 'stuller_images_wb_diamonds', 'wedding_bands_diamond', 'wb_diamond', 'Diamond Wedding Bands'),
            'ladies'  => array('stuller_products_wb_ladies', 'stuller_images_wb_ladies', 'wedding_bands_ladies', 'wb_ladies', 'Ladies Wedding Bands'),
            'mens'    => array('stuller_products_wb_mens', 'stuller_images_wb_mens', 'wedding_bands_mens', 'wb_mens', "Men's Wedding Bands"),
            'platinum' => array('stuller_products_wb_platinum', 'stuller_images_wb_platinum', 'wedding_bands_platinum', 'wb_platinum', 'Platinum Wedding Bands'),
        );
        if ($filter_type === 'collection' && isset($catalogs[$filter_name])) {
            $catalogs = array($filter_name => $catalogs[$filter_name]);
        }

        $counts = array();
        $where_by_source = array();
        foreach ($catalogs as $source => $info) {
            $cols = $this->table_columns($info[0]);
            if (!$cols) { $counts[$source] = 0; continue; }
            $where = '1=1';
            if ($filter_type === 'style' && $filter_name !== '') {
                $parts = array();
                foreach ($this->wedding_band_style_terms($filter_name) as $term) {
                    $escaped = $this->db->escape_like_str(strtolower($term));
                    foreach (array('title', 'name', 'description', 'specifications') as $column) {
                        if (in_array($column, $cols, true)) { $parts[] = "LOWER(`{$column}`) LIKE '%{$escaped}%'"; }
                    }
                }
                $where .= $parts ? ' AND (' . implode(' OR ', array_unique($parts)) . ')' : ' AND 1=0';
            } elseif ($filter_type === 'metal' && $filter_name !== '') {
                $parts = array();
                foreach ($this->metal_search_terms($filter_name) as $term) {
                    $escaped = $this->db->escape_like_str($term);
                    foreach (array('title', 'specifications') as $column) {
                        if (in_array($column, $cols, true)) { $parts[] = "`{$column}` LIKE '%{$escaped}%'"; }
                    }
                }
                $where .= $parts ? ' AND (' . implode(' OR ', array_unique($parts)) . ')' : ' AND 1=0';
            }
            $where_by_source[$source] = $where;
            $counts[$source] = $this->count_where($info[0], $where, array());
        }

        $products = array();
        $skip = $offset;
        $need = $limit;
        foreach ($catalogs as $source => $info) {
            if ($need <= 0) { break; }
            $count = isset($counts[$source]) ? $counts[$source] : 0;
            if ($skip >= $count) { $skip -= $count; continue; }
            if ($count <= 0) { continue; }
            $take = min($need, $count - $skip);
            $sql = 'SELECT * FROM `' . $info[0] . '` WHERE ' . $where_by_source[$source]
                . ' ORDER BY `id` ASC LIMIT ' . (int) $skip . ', ' . (int) $take;
            $this->log_sql('SELECT', $info[0], $sql, array());
            if ($this->show_sql) { continue; }
            try { $query = $this->db->query($sql); } catch (Exception $e) { $query = false; }
            $rows = $query ? $query->result_array() : array();
            $ids = array();
            foreach ($rows as $row) { $ids[] = (int) $row['id']; }
            $images = array();
            if ($ids) {
                $image_sql = 'SELECT `pid`, `image` FROM `' . $info[1] . '` WHERE `pid` IN ('
                    . implode(',', $ids) . ') ORDER BY `id` ASC';
                try { $image_query = $this->db->query($image_sql); } catch (Exception $e) { $image_query = false; }
                if ($image_query) {
                    foreach ($image_query->result_array() as $image_row) {
                        $pid = (int) $image_row['pid'];
                        if (count(isset($images[$pid]) ? $images[$pid] : array()) < 3 && !empty($image_row['image'])) {
                            $images[$pid][] = SITE_URL . 'stuller/' . $info[2] . '/' . $image_row['image'];
                        }
                    }
                }
            }
            foreach ($rows as $row) {
                $id = (int) $row['id'];
                $gallery = isset($images[$id]) ? $images[$id] : array();
                $media = $this->extract_product_media($row, 'wedding');
                $specs = array();
                foreach (explode(';', isset($row['specifications']) ? $row['specifications'] : '') as $part) {
                    $pair = explode(':', $part, 2);
                    if (count($pair) === 2 && trim($pair[0]) !== '' && trim($pair[1]) !== '' && count($specs) < 12) {
                        $specs[trim($pair[0])] = trim($pair[1]);
                    }
                }
                $products[] = array(
                    'id' => $id,
                    'sku' => isset($row['item_number']) ? (string) $row['item_number'] : '',
                    'name' => !empty($row['title']) ? $row['title'] : (!empty($row['name']) ? $row['name'] : $info[4] . ' #' . $id),
                    'price' => isset($row['price']) ? $row['price'] : '',
                    'image' => $gallery ? $gallery[0] : '',
                    'gallery' => $gallery,
                    'video' => $media['video'],
                    'source' => 'wedding_' . $source,
                    'source_label' => $info[4],
                    'detail_url' => SITE_URL . 'stuller_new_rings/wbands_diamond_detail/' . $id . '/' . $info[3],
                    'detail_specs' => $specs,
                );
            }
            $need -= count($rows);
            $skip = 0;
        }

        return array(
            'products'      => $products,
            'total'         => array_sum($counts),
            'source_counts' => $counts,
            'notes'         => array('Dedicated Stuller wedding-band catalogs'),
        );
    }

    private function wedding_bands_where($filter_type, $filter_name)
    {
        // Production's Stuller table uses ProductType/GroupDescription/Category
        // (its own raw export headers) instead of demo's stuller_ prefixed
        // names - same schema divergence confirmed across every Stuller
        // reference in this file.
        $cols = $this->table_columns($this->table_stuller);
        $cat = $this->resolve_col($cols, array('stuller_category', 'Category'));
        $type = $this->resolve_col($cols, array('stuller_product_type', 'ProductType'));
        $desc = $this->resolve_col($cols, array('stuller_group_description', 'GroupDescription'));
        $name = $this->resolve_col($cols, array('name', 'Name'));

        $where = '1=1';
        $binds = array();

        $band_terms = array();
        if ($desc !== '') { $band_terms[] = "`{$desc}` LIKE '%band%'"; }
        if ($name !== '') { $band_terms[] = "`{$name}` LIKE '%band%'"; }
        if ($type !== '') { $band_terms[] = "`{$type}` LIKE '%band%'"; }
        if ($cat !== '') {
            $normal_cat = "LOWER(REPLACE(REPLACE(`{$cat}`, '-', ''), ' ', ''))";
            $category_band = "({$normal_cat} LIKE '%weddingband%' OR {$normal_cat} LIKE '%weddingring%' OR {$normal_cat} IN ('band','bands'))";
            $where .= ' AND (' . $category_band;
            if ($band_terms) {
                $where .= " OR (`{$cat}` = 'Rings' AND (" . implode(' OR ', $band_terms) . '))';
            }
            $where .= ')';
        } elseif ($band_terms) {
            $where .= ' AND (' . implode(' OR ', $band_terms) . ')';
        } else {
            $where .= ' AND 1=0';
        }
        if ($type !== '') {
            $where .= " AND `{$type}` NOT IN ('Shanks', 'Mounting Components')";
        }

        if ($filter_type === 'style' && $filter_name !== '' && ($desc !== '' || $name !== '')) {
            $parts = array();
            foreach ($this->wedding_band_style_terms($filter_name) as $term) {
                $esc = $this->db->escape_like_str($term);
                if ($desc !== '') {
                    $parts[] = "`{$desc}` LIKE '%{$esc}%'";
                }
                if ($name !== '') {
                    $parts[] = "`{$name}` LIKE '%{$esc}%'";
                }
            }
            if ($parts) {
                $where .= ' AND (' . implode(' OR ', array_unique($parts)) . ')';
            }
        }

        if ($filter_type === 'fit' && $filter_name !== '' && ($desc !== '' || $name !== '')) {
            $parts = array();
            foreach ($this->wedding_band_style_terms($filter_name) as $term) {
                $esc = $this->db->escape_like_str($term);
                if ($desc !== '') {
                    $parts[] = "`{$desc}` LIKE '%{$esc}%'";
                }
                if ($name !== '') {
                    $parts[] = "`{$name}` LIKE '%{$esc}%'";
                }
            }
            if ($parts) {
                $where .= ' AND (' . implode(' OR ', array_unique($parts)) . ')';
            }
        }

        if ($filter_type === 'metal' && $filter_name !== '' && $name !== '') {
            $parts = array();
            foreach ($this->metal_search_terms($filter_name) as $term) {
                $esc = $this->db->escape_like_str($term);
                $parts[] = "`{$name}` LIKE '%{$esc}%'";
            }
            if ($parts) {
                $where .= ' AND (' . implode(' OR ', array_unique($parts)) . ')';
            }
        }

        return array($where, $binds);
    }

    private function wedding_band_style_terms($label)
    {
        $label = trim((string) $label);
        // Menu labels end in " Bands" (e.g. "Eternity Bands"); the tag
        // field just has the style word itself.
        $bare = preg_replace('/\s+Bands?$/i', '', $label);
        if (stripos($bare, 'Channel') !== false) {
            return array('Channel Set', 'Channel-Set', 'Channel Setting');
        }
        if (stripos($bare, 'Three') !== false || stripos($bare, '3 Stone') !== false) {
            return array('Three-Stone', 'Three Stone', '3-Stone', '3 Stone');
        }
        if (stripos($bare, 'Half Round') !== false) {
            return array('Half Round', 'Half-Round');
        }
        if (stripos($bare, 'Bezel') !== false) {
            return array('Bezel-Set', 'Bezel Set', 'Bezel');
        }
        if (stripos($bare, 'Infinity') !== false) {
            return array('Infinity-Inspired', 'Infinity Inspired', 'Infinity');
        }
        if (stripos($bare, 'Comfort') !== false) {
            return array('Comfort-Fit', 'Comfort Fit', 'Comfort');
        }
        if (stripos($bare, 'Knife') !== false) {
            return array('Knife Edge', 'Knife-Edge');
        }
        if (stripos($bare, 'Stepped') !== false) {
            return array('Stepped Edge', 'Stepped-Edge', 'Step Edge');
        }
        if (stripos($bare, 'Beveled') !== false) {
            return array('Beveled Edge', 'Beveled-Edge', 'Bevel');
        }
        if (stripos($bare, 'Ultra-Lightweight') !== false) {
            return array('Ultra-Lightweight', 'Ultra Lightweight', 'Ultra Light');
        }
        if (stripos($bare, 'Lightweight') !== false) {
            return array('Lightweight', 'Light Weight');
        }
        if (stripos($bare, 'Eternity') !== false) {
            // Production's Stuller catalog has zero "Eternity"-labeled
            // products, but 299 "Anniversary Band" ones - the same product
            // category under this vendor's own naming (continuous-stone
            // rings). Confirmed with the client this substitution is wanted
            // rather than showing an empty page.
            return array('Eternity', 'Anniversary');
        }
        return array($bare);
    }

    /* ===================== CLEARANCE =====================
     * Business rule: list price < $1,500 AND > $0, across every source.
     * Not a single-source filter - each sub-category unions whichever
     * sources actually carry that category (see cl_* source builders).
     */

    private $clearance_categories = array(
        'rings', 'wedding-bands', 'earrings', 'pendants', 'necklaces',
        'chains', 'bracelets', 'bangles-anklets', 'diamonds', 'urban-jewelry',
    );

    /**
     * Site search: only the catalog tables managed under Admin > Third Party
     * Jewelry (Urban Jewelry, Stuller, Richard Cannon, Overnight Mounting,
     * Lab Jewelry and the loose-diamond table). Every word typed must match
     * the product name, SKU or style of a product.
     */
    private function fetch_search($term, $limit, $offset)
    {
        $notes = array('Search → admin catalog tables only');
        $words = array_values(array_filter(explode(' ', (string) $term), function ($w) {
            return $w !== '';
        }));
        if (empty($words)) {
            return array('products' => array(), 'total' => 0, 'source_counts' => array(), 'notes' => $notes);
        }

        $match = function ($exprs, $only_words = null) use ($words) {
            $parts = array();
            foreach (($only_words === null ? $words : $only_words) as $w) {
                $like = "'%" . $this->db->escape_like_str($w) . "%'";
                $or = array();
                foreach ($exprs as $e) {
                    $or[] = "{$e} LIKE {$like}";
                }
                $parts[] = '(' . implode(' OR ', $or) . ')';
            }
            return $parts ? '(' . implode(' AND ', $parts) . ')' : '1=1';
        };
        $col_expr = function ($table, $names) {
            $c = $this->resolve_col($this->table_columns($table), $names);
            return $c !== '' ? '`' . str_replace('`', '``', $c) . '`' : '';
        };

        $sources = array();

        // Urban Jewelry
        $s = $this->cl_urban_source('1=1', 'urban', 'Diamond Bayou Originals');
        $cols = $this->table_columns($this->table_urban);
        $exprs = array($s['name'], $s['sku']);
        foreach (array('style_sub_type', 'base_name', 'stone_type', 'metal_color') as $extra) {
            if ($this->resolve_col($cols, array($extra)) !== '') {
                $exprs[] = "`{$extra}`";
            }
        }
        $where = $match($exprs);
        if ($this->resolve_col($cols, array('is_enabled')) !== '') {
            $where .= ' AND `is_enabled` = 1' . $this->urban_hidden_placeholder_sql();
        }
        $s['where'] = $where;
        $sources[] = $s;

        // Stuller, Richard Cannon, Overnight Mounting
        foreach (array(
            array('cl_stuller_source', 'stuller', 'Bridal Reserve'),
            array('cl_rc_source', 'richard_cannon', 'Signature'),
            array('cl_overnight_source', 'overnight', 'Atelier'),
        ) as $def) {
            $s = $this->{$def[0]}('1=1', $def[1], $def[2]);
            if ($s['name'] === "''" && $s['sku'] === "''") {
                continue;
            }
            $s['where'] = $match(array($s['name'], $s['sku']));
            $sources[] = $s;
        }

        // Lab Jewelry
        $name = $col_expr($this->table_lab, array('product_name', 'name'));
        $sku = $col_expr($this->table_lab, array('style_no', 'sku'));
        if ($name !== '' || $sku !== '') {
            $exprs = array_values(array_filter(array($name, $sku, $col_expr($this->table_lab, array('sub_type')), $col_expr($this->table_lab, array('category')))));
            $price = $col_expr($this->table_lab, array('list_web_price', 'price'));
            $img = $col_expr($this->table_lab, array('main_image_url', 'image_url'));
            $sources[] = array(
                'key' => 'lab', 'table' => $this->table_lab, 'where' => $match($exprs),
                'sku' => $sku !== '' ? $sku : "''", 'name' => $name !== '' ? $name : "''",
                'price' => $price !== '' ? $price : 'NULL', 'image' => $img !== '' ? $img : "''",
                'source' => 'lab', 'label' => 'Lab Jewelry',
            );
        }

        // Loose diamonds (admin: Third Party Jewelry > Loose Diamonds)
        $dsku = $col_expr($this->table_diamonds, array('sku'));
        $dshape = $col_expr($this->table_diamonds, array('shape'));
        $dcarat = $col_expr($this->table_diamonds, array('carat'));
        $dprice = $col_expr($this->table_diamonds, array('retail_price', 'price'));
        if ($dsku !== '' && $dshape !== '' && $dcarat !== '') {
            $dcolor = $col_expr($this->table_diamonds, array('color'));
            $dimg = $col_expr($this->table_diamonds, array('image_url'));
            $dname = "CONCAT(COALESCE({$dcarat},''), ' ct ', COALESCE({$dshape},''), ' Diamond')";
            $sources[] = array(
                'key' => 'diamonds', 'table' => $this->table_diamonds,
                'where' => $match(array_values(array_filter(array($dsku, $dshape, $dcarat, $dcolor))), array_values(array_filter($words, function ($w) {
                    return !in_array(strtolower($w), array('diamond', 'diamonds', 'loose', 'carat', 'ct'), true);
                }))),
                'sku' => $dsku, 'name' => $dname,
                'price' => $dprice !== '' ? $dprice : 'NULL', 'image' => $dimg !== '' ? $dimg : "''",
                'source' => 'diamonds', 'label' => 'Loose Diamonds',
            );
        }

        // The four public diamond Finder pages read these dev_* tables, not
        // filtered_diamond_products_fixed. Search their displayed SKUs too.
        if (count($words) === 1 && preg_match('/^[A-Za-z0-9_-]{3,80}$/', $words[0])) {
            $finderTables = array(
                'finder_natural' => array('dev_natural_diamonds', 'Natural Diamonds'),
                'finder_lab' => array('dev_lab_diamonds', 'Lab Diamonds'),
                'finder_colored' => array('dev_color_natural_diamonds', 'Color Diamonds'),
                'finder_labcolored' => array('dev_color_lab_diamonds', 'Color Lab Diamonds'),
            );
            $needle = $this->db->escape($words[0]);
            foreach ($finderTables as $key => $def) {
                $table = $def[0];
                $columns = $this->table_columns($table);
                $id = $this->resolve_col($columns, array('id'));
                $serial = $this->resolve_col($columns, array('SerialNumber', 'serial_number', 'serialNumber'));
                $stock = $this->resolve_col($columns, array('stock_id', 'sku'));
                $cut = $col_expr($table, array('cut'));
                $shape = $col_expr($table, array('shape'));
                $carat = $col_expr($table, array('carat'));
                if ($id === '' || ($serial === '' && $stock === '') || $shape === '' || $carat === '') continue;
                $skuMatches = array();
                if ($serial !== '') $skuMatches[] = '`' . $serial . '` = ' . $needle;
                if ($stock !== '') $skuMatches[] = '`' . $stock . '` = ' . $needle;
                $sku = $serial !== '' ? '`' . $serial . '`' : '`' . $stock . '`';
                if ($serial !== '' && $stock !== '') $sku = 'COALESCE(NULLIF(TRIM(`' . $serial . '`), \'\'), `' . $stock . '`)';
                $price = $col_expr($table, array('total_price', 'retail_price', 'price'));
                $image = $col_expr($table, array('image', 'image_url'));
                // Supplier feeds can contain several rows for the same SKU.
                // Keep one row in both the result query and its COUNT query.
                $finderWhere = '(' . implode(' OR ', $skuMatches) . ')';
                $finderWhere .= ' AND `' . $id . '` = (SELECT MIN(`' . $id . '`) FROM `' . $table . '` WHERE '
                    . '(' . implode(' OR ', $skuMatches) . '))';
                $sources[] = array(
                    'key' => $key, 'table' => $table,
                    'where' => $finderWhere,
                    'sku' => $sku,
                    'name' => "CONCAT(COALESCE({$carat},''), ' ct ', COALESCE({$shape},''), ' Diamond')",
                    'price' => $price !== '' ? $price : 'NULL',
                    'image' => $image !== '' ? $image : "''",
                    'shape' => $shape,
                    'source' => $key, 'label' => $def[1],
                );
            }
        }

        // The loose-diamond builder uses dev_index, which has no `id` column
        // and was previously absent from site-wide SKU search entirely.
        if (count($words) === 1 && preg_match('/^[A-Za-z0-9_-]{3,80}$/', $words[0])) {
            $builderCols = $this->table_columns('dev_index');
            $builderLot = $this->resolve_col($builderCols, array('lot'));
            $builderStock = $this->resolve_col($builderCols, array('Stock_n'));
            $builderUid = $this->resolve_col($builderCols, array('uid'));
            if ($builderUid !== '' && ($builderLot !== '' || $builderStock !== '')) {
                $builderMatches = array();
                $needle = $this->db->escape($words[0]);
                if ($builderLot !== '') $builderMatches[] = '`' . $builderLot . '` = ' . $needle;
                if ($builderStock !== '') $builderMatches[] = '`' . $builderStock . '` = ' . $needle;
                $builderShape = $col_expr('dev_index', array('shape'));
                $builderCarat = $col_expr('dev_index', array('carat'));
                $builderPrice = $col_expr('dev_index', array('price'));
                $builderCut = $col_expr('dev_index', array('cut'));
                $builderImage = $col_expr('dev_index', array('image_url', 'image'));
                $builderSku = $builderStock !== '' ? '`' . $builderStock . '`' : '`' . $builderLot . '`';
                if ($builderLot !== '' && $builderStock !== '') {
                    $builderSku = 'COALESCE(NULLIF(TRIM(`' . $builderStock . '`), \'\'), `' . $builderLot . '`)';
                }
                if ($builderShape !== '' && $builderCarat !== '' && $builderPrice !== '' && $builderCut !== '') {
                    $sources[] = array(
                        'key' => 'builder_diamonds', 'table' => 'dev_index', 'id_expr' => '`' . $builderUid . '`',
                        'where' => '(' . implode(' OR ', $builderMatches) . ') AND ' . $builderPrice . ' > 0'
                            . ' AND TRIM(COALESCE(' . $builderCut . ", '')) NOT IN ('', '0')",
                        'sku' => $builderSku,
                        'name' => "CONCAT(COALESCE({$builderCarat},''), ' ct ', COALESCE({$builderShape},''), ' Diamond')",
                        'price' => $builderPrice,
                        'image' => $builderImage !== '' ? $builderImage : "''",
                        'shape' => $builderShape,
                        'source' => 'builder_diamonds', 'label' => 'Loose Diamonds',
                    );
                }
            }
        }

        // Jewelry first, loose diamonds last, so thousands of diamond rows can never push every product off the first pages.
        return $this->run_clearance_union($sources, $limit, $offset, $notes, array('urban', 'lab', 'stuller', 'richard_cannon', 'overnight', 'finder_natural', 'finder_lab', 'finder_colored', 'finder_labcolored', 'builder_diamonds', 'diamonds'));
    }

    private function fetch_clearance($sub, $limit, $offset)
    {
        $notes = array();

        if (in_array($sub, $this->clearance_categories, true)) {
            $notes[] = "Clearance {$sub} → price<1500";
            $sources = $this->clearance_sources_for($sub);
            return $this->run_clearance_union($sources, $limit, $offset, $notes);
        }

        // Shop All Clearance / '' → union of every sub-category's own
        // (already category-scoped, already indexed) sources - NOT a
        // separate unrestricted price<1500 scan, which would force a full
        // scan of multi-million-row tables (confirmed ~22s / 3M+ rows
        // before this was scoped this way).
        $notes[] = 'Shop All Clearance → every category unioned, price<1500';
        $sources = array();
        foreach ($this->clearance_categories as $cat) {
            $sources = array_merge($sources, $this->clearance_sources_for($cat));
        }
        return $this->run_clearance_union($sources, $limit, $offset, $notes);
    }

    /**
     * Source list for one clearance sub-category, with keys namespaced by
     * $sub so Shop All Clearance can safely union every category's sources
     * together without column-alias collisions in the COUNT query.
     */
    private function clearance_sources_for($sub)
    {
        // Underscore, not hyphen - the key becomes an unquoted SQL column
        // alias (cnt_xxx), and MySQL parses a bare hyphen as subtraction.
        $p = str_replace('-', '_', $sub) . '_';
        switch ($sub) {
            case 'rings':
                return array(
                    $this->cl_rc_source("`category_name` IN ('Rings','Toe Rings') AND `list_price` < 1500 AND `list_price` > 0", $p . 'rc'),
                    $this->cl_overnight_source("`ProductClass` = 'RING' AND `price` < 1500 AND `price` > 0", $p . 'on'),
                    $this->cl_stuller_source("`stuller_category` = 'Engagements-Rings' AND `stuller_product_type` = 'Rings' AND `list_price` < 1500 AND `list_price` > 0", $p . 'st', 'Bridal Reserve'),
                );

            case 'wedding-bands':
                return array(
                    $this->cl_stuller_source("`stuller_category` = 'Wedding-Bands' AND `list_price` < 1500 AND `list_price` > 0", $p . 'st'),
                );

            case 'earrings':
                return array(
                    $this->cl_rc_source("`category_name` = 'Earrings' AND `list_price` < 1500 AND `list_price` > 0", $p . 'rc'),
                    $this->cl_overnight_source("`ProductClass` = 'EARRING' AND `price` < 1500 AND `price` > 0", $p . 'on'),
                );

            case 'pendants':
                return array(
                    $this->cl_rc_source("`category_name` = 'Pendants' AND `list_price` < 1500 AND `list_price` > 0", $p . 'rc'),
                    $this->cl_overnight_source("`ProductClass` = 'PENDANT' AND `price` < 1500 AND `price` > 0", $p . 'on'),
                    $this->cl_urban_source("`menu_category` LIKE '%Pendant%' AND `is_enabled` = 1 AND ((COALESCE(`style_sub_type`, '') <> 'Jesus Pendants' AND COALESCE(`product_name`, '') NOT LIKE '%Jesus%') OR (COALESCE(TRIM(`image_main_url`), '') <> '' AND `image_main_url` NOT LIKE '%CHN-13119\_%')) AND `price` < 1500 AND `price` > 0", $p . 'ur'),
                );

            case 'necklaces':
                return array(
                    $this->cl_rc_source("`category_name` = 'Necklaces' AND `list_price` < 1500 AND `list_price` > 0", $p . 'rc'),
                    $this->cl_overnight_source("`ProductClass` = 'NECKLACE' AND `price` < 1500 AND `price` > 0", $p . 'on'),
                );

            case 'chains':
                return array(
                    $this->cl_rc_source("`category_name` = 'Chains' AND `list_price` < 1500 AND `list_price` > 0", $p . 'rc'),
                    $this->cl_stuller_source("`stuller_category` = 'Chains' AND `list_price` < 1500 AND `list_price` > 0", $p . 'st'),
                    $this->cl_urban_source("`menu_category` LIKE '%Chain%' AND `is_enabled` = 1 AND ((COALESCE(`style_sub_type`, '') <> 'Jesus Pendants' AND COALESCE(`product_name`, '') NOT LIKE '%Jesus%') OR (COALESCE(TRIM(`image_main_url`), '') <> '' AND `image_main_url` NOT LIKE '%CHN-13119\_%')) AND `price` < 1500 AND `price` > 0", $p . 'ur'),
                );

            case 'bracelets':
                return array(
                    $this->cl_rc_source("(`category_name` = 'Bracelets' OR `category_name` = 'Baguette') AND `list_price` < 1500 AND `list_price` > 0", $p . 'rc'),
                    $this->cl_overnight_source("`ProductClass` = 'BRACELET' AND `price` < 1500 AND `price` > 0", $p . 'on'),
                    $this->cl_urban_source("`menu_category` LIKE '%Bracelet%' AND `is_enabled` = 1 AND ((COALESCE(`style_sub_type`, '') <> 'Jesus Pendants' AND COALESCE(`product_name`, '') NOT LIKE '%Jesus%') OR (COALESCE(TRIM(`image_main_url`), '') <> '' AND `image_main_url` NOT LIKE '%CHN-13119\_%')) AND `price` < 1500 AND `price` > 0", $p . 'ur'),
                );

            case 'bangles-anklets':
                return array(
                    $this->cl_rc_source("`category_name` IN ('Bangles','Anklets') AND `list_price` < 1500 AND `list_price` > 0", $p . 'rc'),
                );

            case 'diamonds':
                // filtered_diamond_products_fixed (821,526 rows) is the
                // real, complete loose-diamond catalog - confirmed exact
                // match to spec figures (33,500 Natural / 778,771 Color /
                // 8,017 Lab / 1,234 Color Lab). The small dev_*_diamonds
                // tables used here previously (~39K rows combined) were
                // the wrong, much smaller source.
                return array(
                    $this->cl_bigdiamond_source('Natural Diamonds', $p . 'natural', 'The Vault — Natural'),
                    $this->cl_bigdiamond_source('Lab Diamonds', $p . 'lab', 'The Vault — Lab'),
                    $this->cl_bigdiamond_source('Color Diamonds', $p . 'color', 'The Vault — Color'),
                    $this->cl_bigdiamond_source('Color Lab Diamonds', $p . 'color_lab', 'The Vault — Color Lab'),
                    $this->cl_stuller_source("`stuller_category` = 'Diamonds' AND `list_price` < 1500 AND `list_price` > 0", $p . 'st', 'Bridal Reserve Diamonds'),
                );

            case 'urban-jewelry':
                return array(
                    $this->cl_urban_source("`is_enabled` = 1 AND ((COALESCE(`style_sub_type`, '') <> 'Jesus Pendants' AND COALESCE(`product_name`, '') NOT LIKE '%Jesus%') OR (COALESCE(TRIM(`image_main_url`), '') <> '' AND `image_main_url` NOT LIKE '%CHN-13119\_%')) AND `price` < 1500 AND `price` > 0", $p . 'ur'),
                );
        }

        return array();
    }

    private function cl_rc_source($where, $key = 'richard_cannon', $label = 'Signature')
    {
        $cols = $this->table_columns($this->table_rc);
        $cat = $this->resolve_col($cols, array('category_name', 'Category', 'x_category'));
        if ($cat !== '') {
            $where = str_replace('`category_name`', '`' . $cat . '`', $where);
        } elseif (strpos($where, '`category_name`') !== false) {
            $where = '1=0';
        }
        $price = $this->resolve_col($cols, array('list_price', 'price', 'Sale Price', 'Price'));
        if ($price !== '') {
            $where = str_replace('`list_price`', '`' . $price . '`', $where);
        } elseif (strpos($where, '`list_price`') !== false) {
            $where = '1=0';
        }
        $sku = $this->resolve_col($cols, array('sku', 'default_code'));
        $name = $this->resolve_col($cols, array('name', 'Name'));
        $price = $this->resolve_col($cols, array('list_price', 'price'));
        $img = $this->resolve_col($cols, array('x_image_url', 'Image_URL'));
        return array(
            'key' => $key, 'table' => $this->table_rc, 'where' => $where,
            'sku' => $sku !== '' ? "`{$sku}`" : "''",
            'name' => $name !== '' ? "`{$name}`" : "''",
            'price' => $price !== '' ? "`{$price}`" : 'NULL',
            'image' => $img !== '' ? "`{$img}`" : "''",
            'source' => 'richard_cannon', 'label' => $label,
        );
    }

    private function cl_overnight_source($where, $key = 'overnight', $label = 'Atelier')
    {
        $cols = $this->table_columns($this->table_overnight);
        $sku = $this->resolve_col($cols, array('sku', 'entity_id'));
        $name = $this->resolve_col($cols, array('name', 'Name'));
        $price = $this->resolve_col($cols, array('price', 'priceRetail', 'Sale Price', 'Price'));
        if ($price !== '') {
            $where = str_replace('`price`', '`' . $price . '`', $where);
        } elseif (strpos($where, '`price`') !== false) {
            $where = '1=0';
        }
        $img = $this->resolve_col($cols, array('default_image_url', 'image1'));
        return array(
            'key' => $key, 'table' => $this->table_overnight, 'where' => $where,
            'sku' => $sku !== '' ? "`{$sku}`" : "''",
            'name' => $name !== '' ? "`{$name}`" : "''",
            'price' => $price !== '' ? "`{$price}`" : 'NULL',
            'image' => $img !== '' ? "`{$img}`" : "''",
            'source' => 'overnight', 'label' => $label,
        );
    }

    private function cl_stuller_source($where, $key = 'stuller', $label = 'Bridal Reserve', $force_index = '')
    {
        $cols = $this->table_columns($this->table_stuller);
        $sku = $this->resolve_col($cols, array('stuller_sku', 'sku'));
        $name = $this->resolve_col($cols, array('name', 'Name'));
        $price = $this->resolve_col($cols, array('list_price', 'stuller_showcase_price', 'Sale Price', 'Price'));
        $category = $this->resolve_col($cols, array('stuller_category', 'Category'));
        $type = $this->resolve_col($cols, array('stuller_product_type', 'ProductType'));
        if ($category !== '') {
            $where = str_replace('`stuller_category`', '`' . $category . '`', $where);
        } elseif (strpos($where, '`stuller_category`') !== false) {
            $where = '1=0';
        }
        if ($type !== '') {
            $where = str_replace('`stuller_product_type`', '`' . $type . '`', $where);
        } elseif (strpos($where, '`stuller_product_type`') !== false) {
            $where = '1=0';
        }
        if ($price !== '') {
            $where = str_replace('`list_price`', '`' . $price . '`', $where);
        } elseif (strpos($where, '`list_price`') !== false) {
            $where = '1=0';
        }
        $img = $this->resolve_col($cols, array('stuller_group_images_url', 'stuller_image_url', 'stuller_fully_set_images_url', 'Image URL', 'GroupImages', 'FullySetImages'));
        $img_expr = $img !== '' ? "SUBSTRING_INDEX(`{$img}`, ',', 1)" : "''";
        return array(
            'key' => $key, 'table' => $this->table_stuller, 'where' => $where,
            'sku' => $sku !== '' ? "`{$sku}`" : "''",
            'name' => $name !== '' ? "`{$name}`" : "''",
            'price' => $price !== '' ? "`{$price}`" : 'NULL',
            'image' => $img_expr,
            'source' => 'stuller', 'label' => $label,
            'force_index' => $force_index,
        );
    }

    private function cl_urban_source($where, $key = 'urban', $label = 'Diamond Bayou Originals')
    {
        $cols = $this->table_columns($this->table_urban);
        $sku = $this->resolve_col($cols, array('sku', 'Style No', 'Stock Number'));
        $name = $this->resolve_col($cols, array('product_name', 'Product Name'));
        $price = $this->resolve_col($cols, array('price', 'Lowest Price', 'List Price (source)'));
        $category = $this->resolve_col($cols, array('menu_category', 'Category'));
        if ($category !== '') {
            $where = str_replace('`menu_category`', '`' . $category . '`', $where);
        } elseif (strpos($where, '`menu_category`') !== false) {
            $where = '1=0';
        }
        if ($price !== '') {
            $where = str_replace('`price`', '`' . $price . '`', $where);
        } elseif (strpos($where, '`price`') !== false) {
            $where = '1=0';
        }
        $img = $this->resolve_col($cols, array('image_main_url', 'Main Image URL', 'Image 1'));
        return array(
            'key' => $key, 'table' => $this->table_urban, 'where' => $where,
            'sku' => $sku !== '' ? "`{$sku}`" : "''",
            'name' => $name !== '' ? "`{$name}`" : "''",
            'price' => $price !== '' ? "`{$price}`" : 'NULL',
            'image' => $img !== '' ? "`{$img}`" : "''",
            'source' => 'urban', 'label' => $label,
        );
    }

    /**
     * Loose diamond tables (dev_natural_diamonds etc.) have no sku/name
     * columns - build a synthetic display name from shape+carat and use
     * SerialNumber as the sku.
     */
    private function cl_diamond_source($table, $key, $label)
    {
        $where = "`total_price` < 1500 AND `total_price` > 0";
        return array(
            'key' => $key, 'table' => $table, 'where' => $where,
            'sku' => "`SerialNumber`",
            'name' => "CONCAT(COALESCE(`carat`,''), 'ct ', COALESCE(`shape`,''), ' Diamond')",
            'price' => "`total_price`",
            'image' => "COALESCE(`actual_image`, `image`, '')",
            'source' => 'diamond_' . $key, 'label' => $label,
        );
    }

    /**
     * filtered_diamond_products_fixed (same schema family as the RC/Stuller
     * tables - real sku/name/price/image columns, no synthetic name
     * needed like cl_diamond_source()'s smaller dev_* tables).
     */
    private function cl_bigdiamond_source($category_name, $key, $label)
    {
        $cols = $this->table_columns($this->table_diamonds);
        $sku = $this->resolve_col($cols, array('sku', 'default_code'));
        $name = $this->resolve_col($cols, array('name', 'Name'));
        $price = $this->resolve_col($cols, array('list_price', 'price', 'Sale Price', 'Price'));
        $img = $this->resolve_col($cols, array('x_image_url', 'Image_URL', 'Image URL'));
        $cat = $this->resolve_col($cols, array('category_name', 'Category'));
        $where = ($cat !== '' && $price !== '')
            ? "`{$cat}` = " . $this->db->escape($category_name) . " AND `{$price}` < 1500 AND `{$price}` > 0"
            : '1=0';
        return array(
            'key' => $key, 'table' => $this->table_diamonds, 'where' => $where,
            'sku' => $sku !== '' ? "`{$sku}`" : "''",
            'name' => $name !== '' ? "`{$name}`" : "''",
            'price' => $price !== '' ? "`{$price}`" : 'NULL',
            'image' => $img !== '' ? "`{$img}`" : "''",
            'source' => 'diamond_' . $key, 'label' => $label,
        );
    }

    /**
     * Generic N-way UNION ALL count+select for clearance. Each entry in
     * $sources is ['key','table','where','sku','name','price','image',
     * 'source','label'] - sku/name/price/image are raw SQL expressions
     * (column refs or CONCAT/COALESCE), not bind params, since they come
     * from resolve_col()/fixed strings, never user input.
     */
    private function run_clearance_union($sources, $limit, $offset, $notes, $source_order = array())
    {
        $count_parts = array();
        $count_cols = array();
        $selects = array();
        $labels = array();
        $counts = array();

        // Cap how many rows each branch can contribute before the outer
        // ORDER BY/LIMIT runs. Without this, MySQL has to materialize and
        // sort every matching row from every branch before it can take the
        // first page - fine for a single narrow branch, catastrophic once
        // a branch matches hundreds of thousands of rows (confirmed: full
        // materialization took ~11s+ on Stuller's Rings/Wedding-Bands
        // clearance buckets alone; capping each branch's own ORDER BY
        // id ASC LIMIT N drops that to a fraction of a second).
        $per_branch_cap = (int) $offset + (int) $limit;

        foreach ($sources as $s) {
            $t = str_replace('`', '``', $s['table']);
            $id_expr = !empty($s['id_expr']) ? $s['id_expr'] : '`id`';
            // MySQL's optimizer doesn't reliably pick a newly-added
            // composite index over an older, worse-matching one on this
            // table for COUNT(*) (same issue seen elsewhere in this file),
            // so force it there. But forcing the same index on the row
            // SELECT backfires: it defeats MySQL's ORDER BY id ASC LIMIT N
            // early-exit optimization and forces a filesort of every
            // matching row instead of stopping at N - confirmed 30x slower
            // (9.3s vs 0.3s) with the hint applied to SELECT. COUNT and
            // SELECT need opposite treatment here, so the hint is scoped to
            // COUNT only.
            $idx = !empty($s['force_index']) ? " FORCE INDEX (`{$s['force_index']}`)" : '';
            $count_parts[] = "(SELECT COUNT(*) FROM `{$t}`{$idx} WHERE {$s['where']})";
            $count_cols[] = "(SELECT COUNT(*) FROM `{$t}`{$idx} WHERE {$s['where']}) AS cnt_{$s['key']}";
            $selects[] = "SELECT {$id_expr} AS id, "
                . $this->union_text($s['sku']) . " AS sku, "
                . $this->union_text($s['name']) . " AS name, "
                . $this->union_text($s['price']) . " AS price, "
                . $this->union_text($s['image']) . " AS image, "
                . $this->union_text(isset($s['shape']) ? $s['shape'] : "''") . " AS shape, "
                . $this->union_text("'" . $s['source'] . "'") . " AS _source "
                . "FROM `{$t}` WHERE {$s['where']} ORDER BY {$id_expr} ASC LIMIT {$per_branch_cap}";
            $labels[$s['source']] = $s['label'];
            $counts[$s['key']] = 0;
        }

        $count_sql = "SELECT (" . implode(' + ', $count_parts) . ") AS cnt, " . implode(', ', $count_cols);
        $order_by = '`_source` ASC, `id` ASC';
        if (!empty($source_order)) {
            $quoted = array();
            foreach ($source_order as $so) {
                $quoted[] = $this->db->escape($so);
            }
            $order_by = 'FIELD(`_source`, ' . implode(', ', $quoted) . '), `id` ASC';
        }
        $sql = '(' . implode(') UNION ALL (', $selects) . ") ORDER BY {$order_by} LIMIT " . (int) $offset . ',' . (int) $limit;

        $this->log_sql('COUNT', 'clearance union', $count_sql, array());
        $this->log_sql('SELECT', 'clearance union', $sql, array());

        if ($this->show_sql) {
            return array('products' => array(), 'total' => 0, 'source_counts' => $counts, 'notes' => $notes);
        }

        $total = 0;
        $cq = $this->db->query($count_sql);
        if ($cq && $cq->num_rows()) {
            $row = $cq->row_array();
            $total = (int) $row['cnt'];
            foreach ($sources as $s) {
                $counts[$s['key']] = isset($row['cnt_' . $s['key']]) ? (int) $row['cnt_' . $s['key']] : 0;
            }
        }

        $q = $this->db->query($sql);
        $products = array();
        if ($q) {
            foreach ($q->result_array() as $r) {
                $src = isset($r['_source']) ? $r['_source'] : '';
                $products[] = array(
                    'id'           => isset($r['id']) ? $r['id'] : '',
                    'sku'          => isset($r['sku']) ? $r['sku'] : '',
                    'name'         => $this->clean_display_name(isset($r['name']) ? $r['name'] : ''),
                    'price'        => isset($r['price']) ? $r['price'] : '',
                    'image'        => isset($r['image']) ? trim((string) $r['image']) : '',
                    'shape'        => isset($r['shape']) ? trim((string) $r['shape']) : '',
                    'source'       => $src,
                    'source_label' => isset($labels[$src]) ? $labels[$src] : 'Signature',
                );
            }
        }

        return array(
            'products'      => $products,
            'total'         => $total,
            'source_counts' => $counts,
            'notes'         => $notes,
        );
    }

    /**
     * Normalize UNION text expressions to one charset/collation.
     * Production vendor tables use incompatible collations.
     */
    private function union_text($expression)
    {
        return "CONVERT(COALESCE({$expression}, '') USING utf8mb4) COLLATE utf8mb4_unicode_ci";
    }

    /* ===================== NORMALIZE ===================== */

    private function normalize_product($row, $source, $source_label, $cols)
    {
        if ($source === 'lab') {
            $media = $this->extract_product_media($row, $source);
            $image = !empty($media['gallery']) ? $media['gallery'][0] : '';
            return array(
                'id'           => isset($row['id']) ? $row['id'] : '',
                'sku'          => isset($row['style_no']) ? trim((string) $row['style_no']) : '',
                'name'         => $this->clean_display_name(isset($row['product_name']) ? $row['product_name'] : ''),
                'price'        => isset($row['list_web_price']) ? $row['list_web_price'] : '',
                'image'        => $image,
                'gallery'      => $media['gallery'],
                'video'        => $media['video'],
                'videos'       => $media['videos'],
                'source'       => $source,
                'source_label' => $source_label,
                'category'     => isset($row['category']) ? $row['category'] : '',
                'style'        => isset($row['sub_type']) ? $row['sub_type'] : '',
                'karat'        => isset($row['karat']) ? $row['karat'] : '',
                'metal_color'  => isset($row['metal']) ? $row['metal'] : '',
                'family_key'   => isset($row['family_key']) ? $row['family_key'] : '',
                'family_prefix'=> isset($row['family_prefix']) ? $row['family_prefix'] : '',
            );
        }
        // 'Internal Reference' (space) is production Stuller's raw column
        // name; 'Internal_Reference' (underscore) is Richard Cannon/Diamonds'
        // - both conventions exist depending on which table is being read.
        $sku = $this->pick($row, array('stuller_sku', 'base_sku', 'sku', 'SKU', 'Style No', 'Stock Number', 'default_code', 'Internal_Reference', 'Internal Reference', 'entity_id'));

        if ($source === 'urban') {
            $name = $this->pick($row, array('product_name', 'Product Name', 'name', 'Name'));
        } elseif ($source === 'stuller') {
            $name = $this->pick($row, array('product_name', 'name', 'Name', 'stuller_group_description', 'GroupDescription', 'Group Description', 'Product Description', 'Description'));
        } else {
            $name = $this->pick($row, array('name', 'Name', 'stuller_group_description'));
        }
        $name = $this->clean_display_name($name);
        if ($source === 'richard_cannon') {
            $name = $this->richard_cannon_title($row, $name);
        }

        if ($source === 'overnight') {
            $price = $this->pick($row, array('list_web_price', 'priceRetail', 'price', 'Price'));
        } else {
            $price = $this->pick($row, array('list_price', 'stuller_showcase_price', 'Sale Price', 'Sale_Price', 'price', 'Price', 'Lowest Price', 'List Price (source)', 'priceRetail'));
        }
        if ($source === 'overnight' && (float) str_replace(',', '', $price) <= 0 && !empty($row['finalprice'])) {
            $variants = json_decode($row['finalprice'], true);
            if (!is_array($variants)) {
                // Some supplier imports store the same map with single quotes.
                $variants = json_decode(str_replace("'", '"', $row['finalprice']), true);
            }
            if (is_array($variants)) {
                foreach ($variants as $variant_price) {
                    if (is_numeric($variant_price) && (float) $variant_price > 0) {
                        $price = $variant_price;
                        break;
                    }
                }
            }
        }
        if ($source === 'richard_cannon' && (float) str_replace(',', '', (string) $price) <= 0 && !empty($row['family_key'])) {
            $family_price = $this->richard_cannon_family_price($row['family_key']);
            if ($family_price > 0) { $price = $family_price; }
        }
        $image = $this->pick_image($row, $source);
        $id = isset($row['id']) ? $row['id'] : '';
        if ($name === '' && $source === 'stuller' && $id !== '') {
            $category_name = $this->pick($row, array('stuller_category', 'Category'));
            $name = 'Bridal Reserve ' . (stripos($category_name, 'band') !== false ? 'Wedding Band' : 'Ring') . ' #' . $id;
        }

        $product = array(
            'id'           => $id,
            'sku'          => $sku,
            'name'         => $name,
            'price'        => $price,
            'image'        => $image,
            'source'       => $source,
            'source_label' => $source_label,
            'family_key'   => isset($row['family_key']) ? $row['family_key'] : '',
            'family_prefix'=> isset($row['family_prefix']) ? $row['family_prefix'] : '',
        );

        if ($source === 'overnight' && isset($row['categoryvalue']) && stripos((string) $row['categoryvalue'], 'engagement rings') !== false) {
            $product['note'] = 'Center diamond sold separately';
        }

        $media = $this->extract_product_media($row, $source);
        if (!empty($media['gallery'])) {
            $product['gallery'] = $media['gallery'];
            $product['image'] = $media['gallery'][0];
        } else {
            $product['gallery'] = $image !== '' ? array($image) : array();
        }
        if ($source === 'diamonds') {
            $shape = strtolower(trim((string)$this->pick($row, array('shape', 'x_shape'))));
            $codes = array('b'=>'round', 'pr'=>'princess', 'c'=>'cushion', 'r'=>'radiant', 'e'=>'emerald', 'p'=>'pear', 'o'=>'oval', 'as'=>'asscher', 'm'=>'marquise', 'h'=>'heart');
            if (isset($codes[$shape])) $shape = $codes[$shape];
            $shape = preg_replace('/[^a-z]/', '', $shape);
            if ($shape !== '') {
                $fallback = SITE_URL . 'images/shapes_images/' . $shape . '.jpg';
                $product['image_fallback'] = $fallback;
                if (empty($media['gallery'])) {
                    $product['image'] = $fallback;
                    $product['gallery'] = array($fallback);
                }
            }
        }
        // Supplier exports do not guarantee column order. A Yellow or Rose
        // video can therefore be first even though White Gold is the storefront
        // default. Normalize this once for every Overnight listing/detail use.
        $product['video'] = $source === 'overnight'
            ? $this->overnight_color_video($media['videos'], 'white')
            : $media['video'];
        $product['videos'] = $media['videos'];

        // Extra fields for the Urban Jewelry hover-detail overlay.
        if ($source === 'urban') {
            // Separator is inconsistent across import batches - some rows
            // use '||', others a single '|'. Normalize to '|' before
            // splitting. The column is only VARCHAR(225), so the last URL
            // is sometimes cut off mid-string (e.g. ends in bare "https") -
            // drop anything that isn't a plausible complete image URL.
            $gallery_raw = isset($row['image_gallery_urls']) ? (string) $row['image_gallery_urls'] : '';
            $gallery_raw = str_replace('||', '|', $gallery_raw);
            $gallery = array_values(array_filter(array_map('trim', explode('|', $gallery_raw)), function ($u) {
                return $u !== '' && preg_match('/\.(jpe?g|png|gif|webp)$/i', $u);
            }));
            // Photos switched off in Admin > Urban Jewelry (gallery slot 1-4) are not shown to customers.
            // The Main Image is independent of those switches, so it always stays.
            $disabled_photos = array();
            foreach (array_map('trim', explode('||', isset($row['image_gallery_urls']) ? (string) $row['image_gallery_urls'] : '')) as $slot_index => $slot_url) {
                $slot_flag = 'gallery' . ($slot_index + 1) . '_enabled';
                if ($slot_url !== '' && isset($row[$slot_flag]) && (string) $row[$slot_flag] === '0') {
                    $disabled_photos[] = $slot_url;
                }
            }
            $main_photo = isset($row['image_main_url']) ? trim((string) $row['image_main_url']) : '';
            $disabled_photos = array_values(array_diff($disabled_photos, array($main_photo, (string) $image)));
            // the media helper can hand back the whole "url1||url2||..." text as one entry - split it
            $media_gallery = array();
            foreach ((array) (isset($product['gallery']) ? $product['gallery'] : array()) as $entry) {
                foreach (explode('|', (string) $entry) as $piece) {
                    if (trim($piece) !== '') { $media_gallery[] = trim($piece); }
                }
            }
            $gallery = array_values(array_unique(array_merge($media_gallery, $gallery)));
            // CHN-13119 is Urban's generic stock chain photo, not the actual
            // pendant. Never expose it as a product or gallery image.
            $gallery = array_values(array_filter($gallery, function ($url) {
                return stripos((string) $url, 'CHN-13119_') === false;
            }));
            if (empty($gallery) && $image !== '' && stripos((string) $image, 'CHN-13119_') === false) {
                $gallery = array($image);
            }
            if (!empty($disabled_photos)) {
                $gallery = array_values(array_diff($gallery, $disabled_photos));
                if (empty($gallery) && $image !== '' && stripos((string) $image, 'CHN-13119_') === false) {
                    $gallery = array($image);
                }
            }
            $product['gallery']      = array_slice($gallery, 0, 3);
            $product['image']        = !empty($product['gallery']) ? $product['gallery'][0] : '';
            // Internal detail page — NOT the external wholesale sourcing
            // URL (product_url), which would send customers off-site.
            $product['detail_url']   = ($id !== '') ? SITE_URL . 'shop/urban_jewelry_details/' . $id : '';
            $product['source_url']   = isset($row['product_url']) ? trim((string) $row['product_url']) : '';
            $product['karat']        = $this->pick($row, array('karat', 'Karat'));
            $product['metal_color']  = $this->pick($row, array('metal_color', 'Metal Color'));
            $product['stone_type']   = $this->pick($row, array('stone_type', 'Stone Type'));
            $product['stone_shape']  = $this->pick($row, array('stone_shape', 'Stone Shape'));
            $product['category']     = $this->pick($row, array('menu_category', 'Category'));
            $product['style']        = $this->pick($row, array('style_sub_type', 'Sub-Type'));
            $product['brand']        = $this->pick($row, array('brand', 'Brand'));
            $product['gender']       = $this->pick($row, array('gender', 'Gender'));
            $product['metal_tier']       = isset($row['metal_tier']) ? trim((string) $row['metal_tier']) : '';
            $product['stone_color']      = $this->pick($row, array('stone_color', 'Stone Color'));
            $product['stone_clarity']    = $this->pick($row, array('stone_clarity', 'Stone Clarity'));
            $product['stone_cut']        = isset($row['stone_cut']) ? trim((string) $row['stone_cut']) : '';
            $product['stone_setting']    = isset($row['stone_setting']) ? trim((string) $row['stone_setting']) : '';
            $product['stone_weight_ct']  = $this->pick($row, array('stone_weight_ct', 'Stone Weight (ct)'));
            $product['metal_weight_g']   = $this->pick($row, array('metal_weight_grams', 'Metal Weight (g)'));
            $product['width_mm']         = isset($row['width_mm']) ? trim((string) $row['width_mm']) : '';
            $product['length_range']     = isset($row['length_range']) ? trim((string) $row['length_range']) : '';
            $product['dimensions']       = isset($row['dimensions']) ? trim((string) $row['dimensions']) : '';
            $product['price_basis']      = isset($row['price_basis']) ? trim((string) $row['price_basis']) : '';
            $product['default_metal_option'] = isset($row['default_metal_option']) ? trim((string) $row['default_metal_option']) : '';
            $product['default_stone_type'] = isset($row['default_stone_type']) ? trim((string) $row['default_stone_type']) : '';
            $price_variations = isset($row['price_variations_json'])
                ? json_decode((string) $row['price_variations_json'], true)
                : array();
            $product['price_variations'] = is_array($price_variations) ? $price_variations : array();
        }

        return $product;
    }

    /**
     * Collect up to three product images and one video from vendor-specific
     * schemas. Column names vary widely between imports, so detection is
     * intentionally name-based and values are parsed defensively.
     */
    private function extract_product_media($row, $source = '')
    {
        $images = array();
        $videos = array();

        $primary = $this->pick_image($row, $source);
        if ($primary !== '') {
            foreach ($this->split_media_values($primary) as $url) {
                $images[] = $url;
            }
        }

        foreach ($row as $column => $value) {
            if ($value === null || trim((string) $value) === '') {
                continue;
            }
            $key = strtolower((string) $column);
            $is_video = strpos($key, 'video') !== false;
            $is_image = strpos($key, 'image') !== false
                || strpos($key, 'photo') !== false
                || preg_match('/(^|[_ -])img([_ -]|$|[0-9])/', $key);

            if (!$is_video && !$is_image) {
                continue;
            }

            foreach ($this->split_media_values($value) as $url) {
                if ($is_video) {
                    // Some vendor "video" fields link to an HTML product
                    // page (or even an image), not a playable video file.
                    if (preg_match('~\.(mp4|webm|ogg)(?:[?#]|$)~i', $url)
                        || preg_match('#(?:youtube\.com/(?:watch|embed|shorts)|youtu\.be/|vimeo\.com/)#i', $url)) {
                        $videos[] = $url;
                    }
                } elseif ($this->is_valid_media_url($url, 'image')) {
                    $images[] = $url;
                }
            }
        }

        if ($source === 'urban') {
            // The gallery column holds "url1||url2||..." - split it, and leave out the photos
            // that were switched off (gallery slot 1-4) in Admin > Urban Jewelry. The main image always stays.
            $off = array();
            $raw_gallery = isset($row['image_gallery_urls']) ? (string) $row['image_gallery_urls'] : '';
            foreach (array_map('trim', explode('||', $raw_gallery)) as $slot_index => $slot_url) {
                $flag = 'gallery' . ($slot_index + 1) . '_enabled';
                if ($slot_url !== '' && isset($row[$flag]) && (string) $row[$flag] === '0') {
                    $off[] = $slot_url;
                }
            }
            $main_url = isset($row['image_main_url']) ? trim((string) $row['image_main_url']) : '';
            $expanded = array();
            foreach ($images as $entry) {
                foreach (explode('|', (string) $entry) as $piece) {
                    $piece = trim($piece);
                    if ($piece !== '' && ($piece === $main_url || !in_array($piece, $off, true))) {
                        $expanded[] = $piece;
                    }
                }
            }
            $images = $expanded;
            $images = array_values(array_filter($images, function ($url) {
                return stripos((string) $url, 'CHN-13119_') === false;
            }));
        }

        $images = array_values(array_unique(array_filter(array_map('trim', $images), function ($url) {
            return $this->is_valid_media_url($url, 'image');
        })));
        $videos = array_values(array_unique(array_filter(array_map('trim', $videos))));

        return array(
            'gallery' => array_slice($images, 0, 3),
            'video'   => !empty($videos) ? $videos[0] : '',
            'videos'  => $videos,
        );
    }

    private function split_media_values($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return array();
        }

        if ($value[0] === '{' || $value[0] === '[') {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                $flat = array();
                array_walk_recursive($decoded, function ($item) use (&$flat) {
                    if (is_string($item) && trim($item) !== '') {
                        $flat[] = trim($item);
                    }
                });
                if (!empty($flat)) {
                    return array_map(array($this, 'normalize_overnight_media_url'), $flat);
                }
            }
        }

        // Recover complete URLs from malformed/truncated JSON. Older Lab
        // x_images columns could cut the array mid-value; returning that raw
        // fragment caused a broken thumbnail in every shared storefront view.
        if (preg_match_all('~https?://[^\\s"\'<>\\\\\],}]+~i', html_entity_decode($value, ENT_QUOTES, 'UTF-8'), $matches)) {
            return array_values(array_filter(array_map(array($this, 'normalize_overnight_media_url'), $matches[0])));
        }

        $parts = preg_split('/\s*(?:\|\||\||;|,\s*(?=https?:\/\/))\s*/', $value);
        $parts = array_map(array($this, 'normalize_overnight_media_url'), $parts);
        return array_values(array_filter(array_map('trim', $parts), function ($item) {
            return preg_match('~^https?://~i', $item);
        }));
    }

    private function is_valid_media_url($url, $kind = 'image')
    {
        $url = trim(html_entity_decode((string) $url, ENT_QUOTES, 'UTF-8'));
        if (!preg_match('~^https?://[^\\s<>"\']+$~i', $url)) {
            return false;
        }
        if ($kind === 'video') {
            return (bool) preg_match('~(?:\\.(?:mp4|webm|ogg)(?:[?#]|$)|youtube\\.com/|youtu\\.be/|vimeo\\.com/)~i', $url);
        }
        return (bool) preg_match('~\\.(?:jpe?g|png|gif|webp|avif|svg)(?:[?#]|$)~i', $url);
    }

    private function normalize_overnight_media_url($url)
    {
        $url = trim((string) $url);
        // Overnight retired its old Magento "connect" host. Those catalog
        // URLs used generated-size names such as R28851-W-2_39.jpg, while
        // the public S3 bucket stores the original as R28851-W.jpg.
        if (stripos($url, 'connect.overnightmountings.com/media/catalog/product/') !== false) {
            $path = parse_url($url, PHP_URL_PATH);
            $filename = $path ? basename($path) : '';
            if ($filename !== '') {
                $filename = rawurldecode($filename);
                $extension = pathinfo($filename, PATHINFO_EXTENSION);
                $stem = pathinfo($filename, PATHINFO_FILENAME);
                $stem = preg_replace('/_\d+$/', '', $stem);
                $stem = preg_replace('/-\d+$/', '', $stem);
                if ($stem !== '' && $extension !== '') {
                    return 'https://overnightmountings.s3.amazonaws.com/'
                        . rawurlencode($stem) . '.' . rawurlencode($extension);
                }
            }
        }
        if (stripos($url, 'connect.overnightmountings.com/gemfind/library/Images_And_Videos/') !== false
            || stripos($url, 'www.overnightmountings.com/gemfind/library/Images_And_Videos/') !== false) {
            $path = parse_url($url, PHP_URL_PATH);
            $filename = $path ? basename($path) : '';
            if ($filename !== '') {
                $filename = preg_replace('/\s+\.(?=[^.]+$)/', '.', trim(rawurldecode($filename)));
                return 'https://overnightmountings.s3.amazonaws.com/' . rawurlencode($filename);
            }
        }
        return str_replace(' ', '%20', $url);
    }

    /**
     * Odoo-style JSON name → plain value
     * {"en_US": "D57024356-22"} → D57024356-22
     */
    /**
     * The supplier file gives this jewelry only a style code as its name (e.g. "D101749-24").
     * Build a readable title from the other columns: "14K Gold Rope Chain 5.00 mm 24''".
     * Keeps the supplier name when it is already a real description.
     */
    /** Cheapest priced size of a design (the supplier lists the price on each size, not on the base row). */
    private function richard_cannon_family_price($family_key)
    {
        static $cache = array();
        if (isset($cache[$family_key])) { return $cache[$family_key]; }
        $cache[$family_key] = 0;
        $cols = $this->table_columns($this->table_rc);
        $price_col = $this->resolve_col($cols, array('list_price', 'Sale_Price', 'price'));
        $key_col = $this->resolve_col($cols, array('family_key'));
        if ($price_col === '' || $key_col === '') { return 0; }
        $pc = '`' . str_replace('`', '``', $price_col) . '`';
        $kc = '`' . str_replace('`', '``', $key_col) . '`';
        $q = $this->db->query('SELECT MIN(CAST(' . $pc . ' AS DECIMAL(12,2))) AS p FROM `' . $this->table_rc . '` WHERE ' . $kc . ' = ? AND CAST(' . $pc . ' AS DECIMAL(12,2)) > 0', array($family_key));
        if ($q && ($r = $q->row_array()) && !empty($r['p'])) { $cache[$family_key] = (float) $r['p']; }
        return $cache[$family_key];
    }

    private function richard_cannon_title($row, $name)
    {
        if ($name !== '' && (strpos($name, ' ') !== false || !preg_match('/^[A-Za-z0-9][A-Za-z0-9._\/\-]*$/', $name))) {
            return $name;
        }
        $get = function ($k) use ($row) {
            // the supplier file exists in two layouts: plain names (Metal_Content) and x_ names (x_metal_content)
            $alias = array(
                'Category' => array('Category', 'category_name'), 'Metal_Content' => array('Metal_Content', 'x_metal_content'),
                'Line_Item_Type' => array('Line_Item_Type', 'x_line_item_type'), 'Color' => array('Color', 'x_color_metal'),
                'Chain_Type' => array('Chain_Type', 'x_chain_type'), 'Setting_Type' => array('Setting_Type', 'x_setting_type'),
                'Stone_Type' => array('Stone_Type', 'x_stone_type'), 'Width' => array('Width', 'x_width'),
                'Size' => array('Size', 'x_size'), 'Shape' => array('x_shape'),
            );
            $v = '';
            foreach (isset($alias[$k]) ? $alias[$k] : array($k) as $col) {
                if (isset($row[$col]) && trim((string) $row[$col]) !== '') { $v = trim((string) $row[$col]); break; }
            }
            if (strpos($v, '|') !== false) {            // "Prongs|Prong" -> first value
                $v = trim(substr($v, 0, strpos($v, '|')));
            }
            $v = trim(str_replace(array(' (Gemstone)', "''"), array('', ' in'), $v));
            if (strcasecmp($v, 'none') === 0) { $v = ''; }
            return $v;
        };
        $kind = array('chains' => 'Chain', 'bracelets' => 'Bracelet', 'earrings' => 'Earrings', 'necklaces' => 'Necklace',
            'rings' => 'Ring', 'bangles' => 'Bangle', 'anklets' => 'Anklet', 'pendants' => 'Pendant',
            'toe rings' => 'Toe Ring', 'charms' => 'Charm');
        $cat = $get('Category');
        $noun = isset($kind[strtolower($cat)]) ? $kind[strtolower($cat)] : $cat;
        $metal = trim($get('Metal_Content') . ' ' . $get('Line_Item_Type'));
        $stone = $get('Stone_Type');
        $parts = array();
        if ($metal !== '') { $parts[] = $metal; }
        if ($get('Color') !== '') { $parts[] = $get('Color'); }
        if ($get('Chain_Type') !== '') { $parts[] = $get('Chain_Type'); }
        if ($get('Setting_Type') !== '') { $parts[] = $get('Setting_Type'); }
        if ($stone !== '' && stripos($stone, 'none') === false) { $parts[] = $stone; }
        if ($noun !== '') { $parts[] = $noun; }
        $extra = array();
        if ((int) $get('Number_of_Diamonds') > 0 || (float) $get('Min_CT_TW') > 0 || stripos($get('Shape'), 'diamond') !== false) { $extra[] = 'with Diamonds'; }
        if ($get('Width') !== '') { $extra[] = $get('Width'); }
        if ($get('Size') !== '') { $extra[] = $get('Size'); }
        $title = trim(implode(' ', $parts) . ' ' . implode(' ', $extra));
        return $title !== '' ? $title : $name;
    }

    private function clean_display_name($name)
    {
        $name = trim(html_entity_decode((string) $name, ENT_QUOTES, 'UTF-8'));
        if ($name === '') {
            return '';
        }
        if ($name[0] === '{' || $name[0] === '[') {
            $decoded = json_decode($name, true);
            if (is_array($decoded)) {
                if (isset($decoded['en_US']) && $decoded['en_US'] !== '') {
                    return trim((string) $decoded['en_US']);
                }
                foreach ($decoded as $v) {
                    if (is_string($v) && trim($v) !== '') {
                        return trim($v);
                    }
                }
            }
        }
        // Some Odoo exports contain a Python-like dict or typographic quotes
        // instead of valid JSON. Extract the translated value rather than
        // displaying {"en_US": ...} as the product name.
        $normalized = str_replace(array('“', '”', '‘', '’'), array('"', '"', "'", "'"), $name);
        if (preg_match('/["\']?en_US["\']?\s*:\s*["\']([^"\'}]+)["\']?/i', $normalized, $match)) {
            return trim($match[1]);
        }
        return $name;
    }

    private function pick($row, $keys)
    {
        foreach ($keys as $k) {
            if (isset($row[$k]) && $row[$k] !== null && trim((string) $row[$k]) !== '') {
                return trim((string) $row[$k]);
            }
        }
        return '';
    }

    private function pick_image($row, $source = '')
    {
        $keys = array(
            'x_image_url',
            'image_main_url',
            'stuller_group_images_url', 'stuller_fully_set_images_url', 'stuller_image_url',
            'default_image_url', 'image1', 'image_gallery_urls', 'Main Image URL', 'Image 1', 'Image 2', 'Image 3', 'Image 4', 'Image 5', 'Image 6', 'Image 7', 'Image 8', 'image_url', 'Image URL', 'Image_URL', 'image',
        );
        if ($source === 'urban') {
            $keys = array_merge(array('image_main_url', 'image_gallery_urls', 'Main Image URL', 'Image 1', 'Image 2', 'Image 3', 'Image 4', 'Image 5', 'Image 6', 'Image 7', 'Image 8'), $keys);
        } elseif ($source === 'richard_cannon') {
            $keys = array_merge(array('x_image_url', 'Image_URL'), $keys);
        }
        $keys = array_values(array_unique($keys));

        foreach ($keys as $k) {
            if (empty($row[$k])) {
                continue;
            }
            $val = trim((string) $row[$k]);
            if ($val === '') {
                continue;
            }
            // JSON image? {"en_US":"http://..."}
            if ($val[0] === '{') {
                $decoded = json_decode($val, true);
                if (is_array($decoded)) {
                    if (!empty($decoded['en_US'])) {
                        $val = trim((string) $decoded['en_US']);
                    } else {
                        foreach ($decoded as $v) {
                            if (is_string($v) && trim($v) !== '') {
                                $val = trim($v);
                                break;
                            }
                        }
                    }
                }
            }
            // Stuller can be comma-separated URLs
            if (strpos($val, ',') !== false) {
                $parts = explode(',', $val);
                $val = trim($parts[0]);
            }
            if ($val !== '') {
                return $val;
            }
        }
        return '';
    }

    /* ===================== KEYWORD HELPERS ===================== */

    private function style_search_terms($label)
    {
        if (isset($this->style_keywords[$label])) {
            return $this->style_keywords[$label];
        }
        return array($label);
    }

    private function metal_stuller_phrase($label)
    {
        // Menu: "925 Sterling Silver" → admin uses "Sterling Silver"
        $map = array(
            '925 Sterling Silver' => 'Sterling Silver',
            '10K White Gold' => '10K White Gold',
            '14K White Gold' => '14K White Gold',
            '18K White Gold' => '18K White Gold',
            '14K Yellow Gold' => '14K Yellow Gold',
            '14K Rose Gold' => '14K Rose Gold',
            'Platinum' => 'Platinum',
        );
        return isset($map[$label]) ? $map[$label] : $label;
    }

    private function metal_search_terms($label)
    {
        $label = trim((string) $label);
        $terms = array();
        if (preg_match('/(\d{2}\s*K)/i', $label, $m)) {
            $terms[] = preg_replace('/\s+/', '', strtoupper($m[1])); // 14K
            $terms[] = trim($m[1]);
        }
        if (preg_match('/\b(White|Yellow|Rose|Pink)\b/i', $label, $m)) {
            $terms[] = ucfirst(strtolower($m[1]));
        }
        if (stripos($label, 'platinum') !== false) {
            $terms[] = 'Platinum';
        }
        if (stripos($label, 'silver') !== false) {
            $terms[] = 'Silver';
            $terms[] = 'Sterling';
        }
        if (stripos($label, 'gold') !== false) {
            $terms[] = 'Gold';
        }
        $terms = array_values(array_unique(array_filter($terms)));
        return $terms ? $terms : array($label);
    }

    /* ===================== DB UTILS ===================== */

    private function count_where($table, $where, $binds)
    {
        $safe = str_replace('`', '``', $table);
        $where = $this->apply_sitewide_price_filter($table, $where);
        $family_first = $this->resolve_col($this->table_columns($table), array('family_first'));
        if ($family_first !== '') {
            $where = '(' . $where . ") AND `{$family_first}` = 1";
        }
        $sql = "SELECT COUNT(*) AS cnt FROM `{$safe}` WHERE {$where}";
        $this->log_sql('COUNT', $table, $sql, $binds);
        if ($this->show_sql) {
            return 0; // dry run — do not execute
        }
        try {
            // A table missing on this environment's database (e.g. Urban
            // Jewelry not yet migrated to production) throws on modern PHP
            // instead of returning false - treat it as "0 results" rather
            // than a fatal error visible to visitors.
            $q = empty($binds) ? $this->db->query($sql) : $this->db->query($sql, $binds);
        } catch (Exception $e) {
            return 0;
        }
        if ($q && $q->num_rows()) {
            return (int) $q->row()->cnt;
        }
        return 0;
    }

    /** Count representative products without trusting a stale family_first flag. */
    private function count_manufacturer_families($table, $where, $binds)
    {
        $safe = str_replace('`', '``', $table);
        $columns = $this->table_columns($table);
        $family = $this->resolve_col($columns, array('family_key'));
        $sku = $this->resolve_col($columns, array('sku', 'SKU', 'Style No', 'Internal_Reference', 'default_code'));
        $id = $this->resolve_col($columns, array('id'));
        // cPanel accounts can allow SELECT while denying SHOW COLUMNS.
        // Imported vendor tables always have id/family_key, so use those
        // known columns when metadata discovery is unavailable.
        if ($id === '' && empty($columns)) { $id = 'id'; $family = 'family_key'; }
        if ($id === '') { return $this->count_manufacturer_rows($table, $where, $binds); }
        if ($family !== '') {
            $identity = "COALESCE(NULLIF(TRIM(`{$family}`), ''), CONCAT('__row__', `{$id}`))";
        } elseif ($sku !== '') {
            $identity = "COALESCE(NULLIF(TRIM(`{$sku}`), ''), CONCAT('__row__', `{$id}`))";
        } else {
            $identity = "CONCAT('__row__', `{$id}`)";
        }
        $sql = "SELECT COUNT(DISTINCT {$identity}) AS cnt FROM `{$safe}` WHERE {$where}";
        try {
            $query = empty($binds) ? $this->db->query($sql) : $this->db->query($sql, $binds);
        } catch (Exception $e) {
            return $this->count_manufacturer_rows($table, $where, $binds);
        }
        return ($query && $query->num_rows()) ? (int) $query->row()->cnt
            : $this->count_manufacturer_rows($table, $where, $binds);
    }

    private function count_manufacturer_rows($table, $where, $binds)
    {
        $safe = str_replace('`', '``', $table);
        $sql = "SELECT COUNT(*) AS cnt FROM `{$safe}` WHERE {$where}";
        try {
            $query = empty($binds) ? $this->db->query($sql) : $this->db->query($sql, $binds);
        } catch (Exception $e) {
            return 0;
        }
        return ($query && $query->num_rows()) ? (int) $query->row()->cnt : 0;
    }

    /** Select the lowest-id SKU from each matching manufacturer family. */
    private function select_manufacturer_families($table, $where, $binds, $limit, $offset, $source)
    {
        $safe = str_replace('`', '``', $table);
        $columns = $this->table_columns($table);
        $family = $this->resolve_col($columns, array('family_key'));
        $sku = $this->resolve_col($columns, array('sku', 'SKU', 'Style No', 'Internal_Reference', 'default_code'));
        $id = $this->resolve_col($columns, array('id'));
        if ($id === '' && empty($columns)) { $id = 'id'; $family = 'family_key'; }
        if ($id === '') { return $this->select_manufacturer_rows($table, $where, $binds, $limit, $offset); }
        if ($family !== '') {
            $identity = "COALESCE(NULLIF(TRIM(`{$family}`), ''), CONCAT('__row__', `{$id}`))";
        } elseif ($sku !== '') {
            $identity = "COALESCE(NULLIF(TRIM(`{$sku}`), ''), CONCAT('__row__', `{$id}`))";
        } else {
            $identity = "CONCAT('__row__', `{$id}`)";
        }
        $select = empty($columns) ? '*' : $this->select_clause_for($table, $source);
        $display_order = $this->resolve_col($columns, array('display_order'));
        $order_sql = $display_order !== ''
            ? "CAST(NULLIF(TRIM(`{$display_order}`), '') AS UNSIGNED) ASC, `{$id}` ASC"
            : "`{$id}` ASC";
        $sql = "SELECT {$select} FROM `{$safe}` WHERE `{$id}` IN ("
            . "SELECT representative_id FROM (SELECT MIN(`{$id}`) AS representative_id FROM `{$safe}` "
            . "WHERE {$where} GROUP BY {$identity}) manufacturer_families"
            . ") ORDER BY {$order_sql} LIMIT " . (int) $offset . ', ' . (int) $limit;
        try {
            $query = empty($binds) ? $this->db->query($sql) : $this->db->query($sql, $binds);
        } catch (Exception $e) {
            return $this->select_manufacturer_rows($table, $where, $binds, $limit, $offset);
        }
        return $query ? $query->result_array()
            : $this->select_manufacturer_rows($table, $where, $binds, $limit, $offset);
    }

    private function select_manufacturer_rows($table, $where, $binds, $limit, $offset)
    {
        $safe = str_replace('`', '``', $table);
        $columns = $this->table_columns($table);
        $display_order = $this->resolve_col($columns, array('display_order'));
        $order_sql = $display_order !== ''
            ? "CAST(NULLIF(TRIM(`{$display_order}`), '') AS UNSIGNED) ASC, `id` ASC"
            : "`id` ASC";
        $sql = "SELECT * FROM `{$safe}` WHERE {$where} ORDER BY {$order_sql} LIMIT "
            . (int) $offset . ', ' . (int) $limit;
        try {
            $query = empty($binds) ? $this->db->query($sql) : $this->db->query($sql, $binds);
        } catch (Exception $e) {
            return array();
        }
        return $query ? $query->result_array() : array();
    }

    private function select_where($table, $where, $binds, $limit, $offset, $source = '')
    {
        $safe = str_replace('`', '``', $table);
        $where = $this->apply_sitewide_price_filter($table, $where);
        $family_first = $this->resolve_col($this->table_columns($table), array('family_first'));
        if ($family_first !== '') {
            $where = '(' . $where . ") AND `{$family_first}` = 1";
        }
        $select = $this->select_clause_for($table, $source);
        $sql = "SELECT {$select} FROM `{$safe}` WHERE {$where} ORDER BY `id` ASC LIMIT " . (int) $offset . ', ' . (int) $limit;
        $this->log_sql('SELECT', $table, $sql, $binds);
        if ($this->show_sql) {
            return array(); // dry run — do not execute
        }
        try {
            $q = empty($binds) ? $this->db->query($sql) : $this->db->query($sql, $binds);
        } catch (Exception $e) {
            return array();
        }
        $rows = $q ? $q->result_array() : array();
        if ($source === 'lab' && $rows && stripos($where, '`metal`') === false) {
            $rows = $this->prefer_lab_white_gold($rows);
        }
        return $rows;
    }

    /** Display the actual white-gold SKU, media and price for each lab family. */
    private function prefer_lab_white_gold($rows)
    {
        $keys = array();
        foreach ($rows as $row) {
            if (!empty($row['family_key'])) {
                $keys[$row['family_key']] = $this->db->escape($row['family_key']);
            }
        }
        if (!$keys) { return $rows; }

        $table = str_replace('`', '``', $this->table_lab);
        $select = $this->select_clause_for($this->table_lab, 'lab');
        $sql = "SELECT {$select} FROM `{$table}` WHERE `family_key` IN ("
            . implode(',', $keys) . ") AND (`metal` LIKE '%White%' OR `product_name` LIKE '%White Gold%') ORDER BY `id` ASC";
        try {
            $query = $this->db->query($sql);
        } catch (Exception $e) {
            return $rows;
        }
        if (!$query) { return $rows; }

        $white = array();
        foreach ($query->result_array() as $candidate) {
            $white[$candidate['family_key']][] = $candidate;
        }
        foreach ($rows as &$row) {
            $key = isset($row['family_key']) ? $row['family_key'] : '';
            if (empty($white[$key])) { continue; }
            $best = null;
            $best_score = -1;
            foreach ($white[$key] as $candidate) {
                if (isset($row['category'], $candidate['category']) && $row['category'] !== $candidate['category']) { continue; }
                if (isset($row['sub_type'], $candidate['sub_type']) && $row['sub_type'] !== $candidate['sub_type']) { continue; }
                $score = isset($row['karat'], $candidate['karat']) && $row['karat'] === $candidate['karat'] ? 1 : 0;
                if ($score > $best_score) {
                    $best = $candidate;
                    $best_score = $score;
                }
            }
            if ($best !== null) { $row = $best; }
        }
        unset($row);
        return $rows;
    }

    /** Add the shared shop price range before COUNT and pagination. */
    /** Require a real main image for Jesus pieces on all Urban shop surfaces. */
    private function urban_hidden_placeholder_sql()
    {
        $cols  = $this->table_columns($this->table_urban);
        $image = $this->resolve_col($cols, array('image_main_url'));
        $style = $this->resolve_col($cols, array('style_sub_type', 'Sub-Type'));
        $name = $this->resolve_col($cols, array('product_name', 'Product Name'));
        $id = $this->resolve_col($cols, array('id'));
        $conditions = array();
        // Products explicitly blocked from every Urban storefront surface.
        if ($id !== '') {
            $conditions[] = "`{$id}` NOT IN (1245)";
        }
        $jesus = array();
        if ($style !== '') $jesus[] = "COALESCE(`{$style}`, '') = 'Jesus Pendants'";
        if ($name !== '') $jesus[] = "COALESCE(`{$name}`, '') LIKE '%Jesus%'";
        if (!$jesus) return empty($conditions) ? '' : ' AND ' . implode(' AND ', $conditions);
        $jesusCondition = '(' . implode(' OR ', $jesus) . ')';
        if ($image === '') {
            $conditions[] = "NOT {$jesusCondition}";
        } else {
            $conditions[] = "(NOT {$jesusCondition}"
                . " OR (COALESCE(TRIM(`{$image}`), '') <> ''"
                . " AND `{$image}` NOT LIKE '%CHN-13119\_%'))";
        }
        return ' AND ' . implode(' AND ', $conditions);
    }

    private function apply_sitewide_price_filter($table, $where)
    {
        if ($this->site_min_price === null && $this->site_max_price === null) {
            return $where;
        }
        $columns = $this->table_columns($table);
        $price = $this->resolve_col($columns, array(
            'list_web_price', 'priceRetail', 'price', 'list_price',
            'stuller_showcase_price', 'Sale Price', 'Sale_Price',
            'Lowest Price', 'List Price (source)', 'Price',
        ));
        if ($price === '') {
            return $where;
        }
        $safe_price = str_replace('`', '``', $price);
        $numeric = "CAST(REPLACE(REPLACE(`{$safe_price}`, ',', ''), '$', '') AS DECIMAL(14,2))";
        if ($this->site_min_price !== null) {
            $where = '(' . $where . ') AND ' . $numeric . ' >= ' . $this->db->escape($this->site_min_price);
        }
        if ($this->site_max_price !== null) {
            $where = '(' . $where . ') AND ' . $numeric . ' <= ' . $this->db->escape($this->site_max_price);
        }
        return $where;
    }

    /**
     * Only columns needed for listing cards (no SELECT *).
     */
    private function select_clause_for($table, $source = '')
    {
        $wanted = array('id', 'family_key', 'family_prefix', 'family_first', 'display_order');

        if ($source === 'urban' || $table === $this->table_urban) {
            $wanted = array_merge($wanted, array(
                'sku', 'Style No', 'Stock Number', 'product_name', 'Product Name', 'price', 'Lowest Price', 'List Price (source)', 'image_main_url', 'Main Image URL', 'Image 1', 'Image 2', 'Image 3', 'Image 4', 'Image 5', 'Image 6', 'Image 7', 'Image 8',
                'image_gallery_urls', 'gallery1_enabled', 'gallery2_enabled', 'gallery3_enabled', 'gallery4_enabled', 'product_url', 'karat', 'metal_color',
                'stone_type', 'stone_shape', 'menu_category', 'Sub-Type',
            ));
        } elseif ($source === 'stuller' || $table === $this->table_stuller) {
            // Production's Stuller table uses raw Excel-export-style headers
            // (Internal Reference, Sale Price, Image URL - with spaces, not
            // underscores) instead of demo's normalized stuller_ prefixed
            // names. Confirmed via live DESCRIBE - completely different
            // naming convention, same as Richard Cannon/Diamonds tables.
            $wanted = array_merge($wanted, array(
                'stuller_sku', 'sku', 'name', 'Name', 'Internal Reference',
                'list_price', 'stuller_showcase_price', 'Sale Price',
                'stuller_group_images_url', 'stuller_fully_set_images_url', 'stuller_image_url', 'Image URL',
            ));
        } elseif ($source === 'lab' || $table === $this->table_lab) {
            $wanted = array_merge($wanted, array(
                'style_no', 'product_name', 'list_web_price', 'main_image_url',
                'image_gallery_urls', 'x_image_url', 'x_images',
                'video_url', 'x_video', 'category', 'sub_type', 'metal', 'karat',
            ));
        } elseif ($source === 'overnight' || $table === $this->table_overnight) {
            $wanted = array_merge($wanted, array(
                'sku', 'entity_id', 'name',
                'price', 'priceRetail', 'finalprice',
                'default_image_url', 'image1', 'categoryvalue',
            ));
        } else {
            // richard_cannon / Signature - demo's schema uses sku/name/x_image_url,
            // production's uses Internal_Reference/Name/Image_URL (confirmed via
            // production's live DESCRIBE - completely different naming convention,
            // no x_ prefixes at all). Image_URL was missing here, so production's
            // necklace/chain images silently never got selected in the first place.
            $wanted = array_merge($wanted, array(
                'sku', 'default_code', 'Internal_Reference',
                'name', 'Name',
                'list_price', 'price', 'Price', 'Sale Price', 'Sale_Price',
                'x_image_url', 'Image_URL',
                // used to build a readable title (the supplier name column holds only a code)
                'Category', 'Line_Item_Type', 'Metal_Content', 'Color', 'Chain_Type', 'Type', 'Setting_Type',
                'Stone_Type', 'Width', 'Size', 'Clasp', 'Min_CT_TW', 'Number_of_Diamonds',
                'category_name', 'x_metal_content', 'x_line_item_type', 'x_color_metal', 'x_chain_type', 'x_setting_type',
                'x_stone_type', 'x_width', 'x_size', 'x_shape',
            ));
        }

        $cols = $this->table_columns($table);

        $picked = array();
        foreach ($wanted as $w) {
            $real = $this->resolve_col($cols, array($w));
            if ($real !== '') {
                $picked[$real] = '`' . str_replace('`', '``', $real) . '`';
            }
        }

        if (empty($picked)) {
            return '`id`';
        }
        return implode(', ', array_values($picked));
    }

    private function log_sql($type, $table, $sql, $binds = array())
    {
        if (!$this->show_sql) {
            return;
        }
        $this->sql_log[] = array(
            'type'  => $type,
            'table' => $table,
            'sql'   => $this->interpolate_sql($sql, $binds),
        );
    }

    private function interpolate_sql($sql, $binds)
    {
        if (empty($binds)) {
            return $sql;
        }
        foreach ($binds as $val) {
            $rep = is_null($val)
                ? 'NULL'
                : (is_numeric($val) ? $val : $this->db->escape($val));
            $sql = preg_replace('/\?/', $rep, $sql, 1);
        }
        return $sql;
    }

    private function table_columns($table)
    {
        static $cache = array();
        if (isset($cache[$table])) {
            return $cache[$table];
        }
        $cols = array();
        try {
            // A missing table (e.g. urban_jewelry not yet migrated to this
            // environment's database) throws a mysqli_sql_exception on
            // modern PHP rather than just returning false - without this
            // catch, that exception was fatal and leaked the raw SQL error
            // straight to visitors. Missing table now just means "no
            // columns found", so callers naturally get empty results
            // instead of a crash.
            $q = $this->db->query('SHOW COLUMNS FROM `' . str_replace('`', '``', $table) . '`');
            if ($q && $q->num_rows() > 0) {
                foreach ($q->result_array() as $r) {
                    $cols[] = $r['Field'];
                }
            }
        } catch (Exception $e) {
            $cols = array();
        }
        $cache[$table] = $cols;
        return $cols;
    }

    private function resolve_col($columns, $candidates)
    {
        $lower = array();
        $normalized = array();
        foreach ($columns as $c) {
            $lower[strtolower(trim($c))] = $c;
            $key = preg_replace('/[^a-z0-9]+/', '', strtolower(trim($c)));
            if ($key !== '' && !isset($normalized[$key])) {
                $normalized[$key] = $c;
            }
        }
        foreach ($candidates as $name) {
            $exact = strtolower(trim($name));
            if (isset($lower[$exact])) {
                return str_replace('`', '``', $lower[$exact]);
            }
            $key = preg_replace('/[^a-z0-9]+/', '', $exact);
            if ($key !== '' && isset($normalized[$key])) {
                return str_replace('`', '``', $normalized[$key]);
            }
        }
        return '';
    }

    private function category_label($category)
    {
        $mm = $this->config->item('mega_menu', 'mega_menu');
        if (!empty($mm[$category]['label'])) {
            return $mm[$category]['label'];
        }
        return ucwords(str_replace('-', ' ', $category));
    }

    private function build_title($category_label, $filter_type, $filter_name)
    {
        if ($filter_name !== '') {
            return $filter_name . ' — ' . $category_label;
        }
        return $category_label !== '' ? $category_label : 'Shop';
    }
}
