<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('lab_jewelry_filter_definitions')) {
    /** Shared Lab Jewelry labels and schema candidates for admin and retail. */
    function lab_jewelry_filter_definitions($include_admin_only = false)
    {
        $filters = array(
            'sub_type' => array('label' => 'Style / Sub-Type', 'columns' => array('sub_type', 'style_sub_type', 'Style / Sub-Type')),
            'metal_karat' => array('label' => 'Metal Karat', 'columns' => array('karat', 'metal_karat', 'Metal Karat')),
            'metal_color' => array('label' => 'Metal Color', 'columns' => array('metal', 'metal_color', 'Metal Color')),
            'default_price' => array('label' => 'Default Price (real, use for site pricing)', 'columns' => array('default_price_incl_shipping_cad', 'default_price', 'Default Price', 'base_price', 'price'), 'range' => true),
            'list_web_price' => array('label' => 'List Web Price (THE site price)', 'columns' => array('list_web_price', 'List Web Price'), 'range' => true),
        );
        if ($include_admin_only) {
            $filters['mfg_cost'] = array('label' => 'Our Mfg Cost / Cheaper Source (admin only)',
                'columns' => array('manufacturer_cost_raw', 'our_mfg_cost', 'Our Mfg Cost / Cheaper Source', 'cheaper_source', 'mfg_cost', 'manufacturing_cost', 'cost'),
                'range' => true, 'admin_only' => true);
        }
        $filters['diamond_type'] = array('label' => 'Diamond Type', 'columns' => array('stone_type', 'diamond_type', 'Diamond Type'));
        $filters['carat_weight'] = array('label' => 'Carat Weight',
            'columns' => array('stone_weight', 'carat_weight', 'Carat Weight', 'total_carat_weight', 'diamond_weight_ct', 'ctw'), 'range' => true);
        return $filters;
    }
}

if (!function_exists('lab_jewelry_category_options')) {
    function lab_jewelry_category_options()
    {
        return array('Rings', 'Bracelets', 'Pendants', 'Earrings', 'Necklaces', 'Chains', 'Other');
    }
}

if (!function_exists('lab_jewelry_filter_buckets')) {
    function lab_jewelry_filter_buckets($key)
    {
        if ($key === 'carat_weight') {
            return array(
                'Under 0.25ct' => array(null, 0.25),
                '0.25 - 0.49ct' => array(0.25, 0.50),
                '0.50 - 0.99ct' => array(0.50, 1.00),
                '1.00 - 1.99ct' => array(1.00, 2.00),
                '2.00 - 4.99ct' => array(2.00, 5.00),
                '5.00ct & Up' => array(5.00, null),
            );
        }
        return array(
            'Under $250' => array(null, 250),
            '$250 - $499' => array(250, 500),
            '$500 - $999' => array(500, 1000),
            '$1,000 - $1,999' => array(1000, 2000),
            '$2,000 - $3,999' => array(2000, 4000),
            '$4,000 - $7,999' => array(4000, 8000),
            '$8,000 & Up' => array(8000, null),
        );
    }
}

if (!function_exists('lab_jewelry_numeric_expression')) {
    function lab_jewelry_numeric_expression($column)
    {
        return "CAST(REPLACE(REPLACE(`" . str_replace('`', '``', $column) . "`, ',', ''), '$', '') AS DECIMAL(12,2))";
    }
}
