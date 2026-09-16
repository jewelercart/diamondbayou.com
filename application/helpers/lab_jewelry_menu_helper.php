<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * "Lab Jwelery" nav menu — single source of truth for both the header
 * dropdown (loops the headings/items) and Diamonds::lab_jewelry() (looks a
 * slug up to get its filters). Table: lab_jwelery.
 */
if (!function_exists('lab_jewelry_menu')) {
    function lab_jewelry_menu()
    {
        return array(
            'Shop Rings by Style' => array(
                array('label' => 'Solitaire',     'slug' => 'rings-solitaire',     'filters' => array('category' => 'Rings', 'style' => 'Solitaire')),
                array('label' => 'Three Stone',   'slug' => 'rings-three-stone',   'filters' => array('category' => 'Rings', 'style' => 'Three Stone')),
                array('label' => 'Hidden Halo',   'slug' => 'rings-hidden-halo',   'filters' => array('category' => 'Rings', 'style' => 'Hidden Halo')),
                array('label' => 'Side Stone',    'slug' => 'rings-side-stone',    'filters' => array('category' => 'Rings', 'style' => 'Side Stone')),
                array('label' => 'Fashion',       'slug' => 'rings-fashion',       'filters' => array('category' => 'Rings', 'style' => 'Fashion')),
                array('label' => 'High Jewelry',  'slug' => 'rings-high-jewelry',  'filters' => array('category' => 'Rings', 'style' => 'High Jewelry')),
                array('label' => 'Channel',       'slug' => 'rings-channel',       'filters' => array('category' => 'Rings', 'style' => 'Channel')),
                array('label' => 'Halo',          'slug' => 'rings-halo',          'filters' => array('category' => 'Rings', 'style' => 'Halo')),
                array('label' => 'Prong',         'slug' => 'rings-prong',         'filters' => array('category' => 'Rings', 'style' => 'Prong')),
                array('label' => 'Fancy Shape',   'slug' => 'rings-fancy-shape',   'filters' => array('category' => 'Rings', 'style' => 'Fancy Shape')),
                array('label' => 'Vintage',       'slug' => 'rings-vintage',       'filters' => array('category' => 'Rings', 'style' => 'Vintage')),
                array('label' => 'Bezel',         'slug' => 'rings-bezel',         'filters' => array('category' => 'Rings', 'style' => 'Bezel')),
                array('label' => 'Fancy',         'slug' => 'rings-fancy',         'filters' => array('category' => 'Rings', 'style' => 'Fancy')),
                array('label' => 'Curve',         'slug' => 'rings-curve',         'filters' => array('category' => 'Rings', 'style' => 'Curve')),
                array('label' => 'Eternity',      'slug' => 'rings-eternity',      'filters' => array('category' => 'Rings', 'style' => 'Eternity')),
                array('label' => 'Anniversary',   'slug' => 'rings-anniversary',   'filters' => array('category' => 'Rings', 'style' => 'Anniversary')),
                array('label' => 'Stackable',     'slug' => 'rings-stackable',     'filters' => array('category' => 'Rings', 'style' => 'Stackable')),
                array('label' => 'Half Bezel',    'slug' => 'rings-half-bezel',    'filters' => array('category' => 'Rings', 'style' => 'Half Bezel')),
                array('label' => 'Five Stone',    'slug' => 'rings-five-stone',    'filters' => array('category' => 'Rings', 'style' => 'Five Stone')),
                array('label' => 'Seven Stone',   'slug' => 'rings-seven-stone',   'filters' => array('category' => 'Rings', 'style' => 'Seven Stone')),
            ),
            'Shop Bracelets by Style' => array(
                array('label' => 'Tennis',        'slug' => 'bracelets-tennis',        'filters' => array('category' => 'Bracelets', 'style' => 'Tennis')),
                array('label' => 'Fashion',       'slug' => 'bracelets-fashion',       'filters' => array('category' => 'Bracelets', 'style' => 'Fashion')),
                array('label' => 'Bezel',         'slug' => 'bracelets-bezel',         'filters' => array('category' => 'Bracelets', 'style' => 'Bezel')),
                array('label' => 'Chain',         'slug' => 'bracelets-chain',         'filters' => array('category' => 'Bracelets', 'style' => 'Chain')),
                array('label' => 'High Jewelry',  'slug' => 'bracelets-high-jewelry',  'filters' => array('category' => 'Bracelets', 'style' => 'High Jewelry')),
                array('label' => 'Fancy Shape',   'slug' => 'bracelets-fancy-shape',   'filters' => array('category' => 'Bracelets', 'style' => 'Fancy Shape')),
                array('label' => 'Cluster',       'slug' => 'bracelets-cluster',       'filters' => array('category' => 'Bracelets', 'style' => 'Cluster')),
                array('label' => 'Paper Clip',    'slug' => 'bracelets-paper-clip',    'filters' => array('category' => 'Bracelets', 'style' => 'Paper Clip')),
                array('label' => 'Color Stone',   'slug' => 'bracelets-color-stone',   'filters' => array('category' => 'Bracelets', 'style' => 'Color Stone')),
                array('label' => 'Bangle',        'slug' => 'bracelets-bangle',        'filters' => array('category' => 'Bracelets', 'style' => 'Bangle')),
            ),
            'Shop Pendants by Style' => array(
                array('label' => 'Bezel',         'slug' => 'pendants-bezel',         'filters' => array('category' => 'Pendants', 'style' => 'Bezel')),
                array('label' => 'Fashion',       'slug' => 'pendants-fashion',       'filters' => array('category' => 'Pendants', 'style' => 'Fashion')),
                array('label' => 'Solitaire',     'slug' => 'pendants-solitaire',     'filters' => array('category' => 'Pendants', 'style' => 'Solitaire')),
                array('label' => 'Cross',         'slug' => 'pendants-cross',         'filters' => array('category' => 'Pendants', 'style' => 'Cross')),
                array('label' => 'Fancy Shape',   'slug' => 'pendants-fancy-shape',   'filters' => array('category' => 'Pendants', 'style' => 'Fancy Shape')),
                array('label' => 'Three Stone',   'slug' => 'pendants-three-stone',   'filters' => array('category' => 'Pendants', 'style' => 'Three Stone')),
                array('label' => 'Circle',        'slug' => 'pendants-circle',        'filters' => array('category' => 'Pendants', 'style' => 'Circle')),
                array('label' => 'Cluster',       'slug' => 'pendants-cluster',       'filters' => array('category' => 'Pendants', 'style' => 'Cluster')),
                array('label' => 'High Jewelry',  'slug' => 'pendants-high-jewelry',  'filters' => array('category' => 'Pendants', 'style' => 'High Jewelry')),
                array('label' => 'Halo',          'slug' => 'pendants-halo',          'filters' => array('category' => 'Pendants', 'style' => 'Halo')),
                array('label' => 'Heart',         'slug' => 'pendants-heart',         'filters' => array('category' => 'Pendants', 'style' => 'Heart')),
                array('label' => 'Toi et Moi',    'slug' => 'pendants-toi-et-moi',    'filters' => array('category' => 'Pendants', 'style' => 'Toi et Moi')),
                array('label' => 'Fancy Color',   'slug' => 'pendants-fancy-color',   'filters' => array('category' => 'Pendants', 'style' => 'Fancy Color')),
            ),
            'Shop Earrings by Style' => array(
                array('label' => 'Fashion',       'slug' => 'earrings-fashion',       'filters' => array('category' => 'Earrings', 'style' => 'Fashion')),
                array('label' => 'Solitaire',     'slug' => 'earrings-solitaire',     'filters' => array('category' => 'Earrings', 'style' => 'Solitaire')),
                array('label' => 'Fancy Shape',   'slug' => 'earrings-fancy-shape',   'filters' => array('category' => 'Earrings', 'style' => 'Fancy Shape')),
                array('label' => 'Hoops',         'slug' => 'earrings-hoops',         'filters' => array('category' => 'Earrings', 'style' => 'Hoops')),
                array('label' => 'Long',          'slug' => 'earrings-long',          'filters' => array('category' => 'Earrings', 'style' => 'Long')),
                array('label' => 'High Jewelry',  'slug' => 'earrings-high-jewelry',  'filters' => array('category' => 'Earrings', 'style' => 'High Jewelry')),
                array('label' => 'Drop',          'slug' => 'earrings-drop',          'filters' => array('category' => 'Earrings', 'style' => 'Drop')),
                array('label' => 'Half Bezel',    'slug' => 'earrings-half-bezel',    'filters' => array('category' => 'Earrings', 'style' => 'Half Bezel')),
                array('label' => 'Halo',          'slug' => 'earrings-halo',          'filters' => array('category' => 'Earrings', 'style' => 'Halo')),
                array('label' => 'Toi et Moi',    'slug' => 'earrings-toi-et-moi',    'filters' => array('category' => 'Earrings', 'style' => 'Toi et Moi')),
                array('label' => 'Cluster',       'slug' => 'earrings-cluster',       'filters' => array('category' => 'Earrings', 'style' => 'Cluster')),
                array('label' => 'Bezel',         'slug' => 'earrings-bezel',         'filters' => array('category' => 'Earrings', 'style' => 'Bezel')),
                array('label' => 'Fancy Color',   'slug' => 'earrings-fancy-color',   'filters' => array('category' => 'Earrings', 'style' => 'Fancy Color')),
            ),
            'Shop Chains by Style' => array(
                array('label' => 'Fashion',          'slug' => 'chains-fashion',          'filters' => array('category' => 'Chains', 'style' => 'Fashion')),
                array('label' => 'Tennis',           'slug' => 'chains-tennis',           'filters' => array('category' => 'Chains', 'style' => 'Tennis')),
                array('label' => 'High Jewelry',     'slug' => 'chains-high-jewelry',     'filters' => array('category' => 'Chains', 'style' => 'High Jewelry')),
                array('label' => 'Choker',           'slug' => 'chains-choker',           'filters' => array('category' => 'Chains', 'style' => 'Choker')),
                array('label' => 'Layered',          'slug' => 'chains-layered',          'filters' => array('category' => 'Chains', 'style' => 'Layered')),
                array('label' => 'Diamond by Yard',  'slug' => 'chains-diamond-by-yard',  'filters' => array('category' => 'Chains', 'style' => 'Diamond by Yard')),
                array('label' => 'Fancy Color',      'slug' => 'chains-fancy-color',      'filters' => array('category' => 'Chains', 'style' => 'Fancy Color')),
                array('label' => 'Fancy Shape',      'slug' => 'chains-fancy-shape',      'filters' => array('category' => 'Chains', 'style' => 'Fancy Shape')),
                array('label' => 'Paper Clip',       'slug' => 'chains-paper-clip',       'filters' => array('category' => 'Chains', 'style' => 'Paper Clip')),
                array('label' => 'Bezel',            'slug' => 'chains-bezel',            'filters' => array('category' => 'Chains', 'style' => 'Bezel')),
                array('label' => 'Drilled Diamond',  'slug' => 'chains-drilled-diamond',  'filters' => array('category' => 'Chains', 'style' => 'Drilled Diamond')),
            ),
            'Shop Other' => array(
                array('label' => 'Eternity',      'slug' => 'other-eternity',      'filters' => array('category' => 'Other', 'style' => 'Eternity')),
                array('label' => 'Anniversary',   'slug' => 'other-anniversary',   'filters' => array('category' => 'Other', 'style' => 'Anniversary')),
                array('label' => 'Toi et Moi',    'slug' => 'other-toi-et-moi',    'filters' => array('category' => 'Other', 'style' => 'Toi et Moi')),
                array('label' => 'Solitaire',     'slug' => 'other-solitaire',     'filters' => array('category' => 'Other', 'style' => 'Solitaire')),
                array('label' => "Men's Jewelry",  'slug' => 'other-mens-jewelry',  'filters' => array('category' => 'Other', 'style' => "Men's Jewelry")),
                array('label' => 'Stackable',     'slug' => 'other-stackable',     'filters' => array('category' => 'Other', 'style' => 'Stackable')),
                array('label' => 'Fashion',       'slug' => 'other-fashion',       'filters' => array('category' => 'Other', 'style' => 'Fashion')),
                array('label' => 'Curve',         'slug' => 'other-curve',         'filters' => array('category' => 'Other', 'style' => 'Curve')),
                array('label' => 'Five Stone',    'slug' => 'other-five-stone',    'filters' => array('category' => 'Other', 'style' => 'Five Stone')),
                array('label' => 'Hidden Halo',   'slug' => 'other-hidden-halo',   'filters' => array('category' => 'Other', 'style' => 'Hidden Halo')),
                array('label' => 'Side Stone',    'slug' => 'other-side-stone',    'filters' => array('category' => 'Other', 'style' => 'Side Stone')),
            ),
            'Shop by Diamond Type' => array(
                array('label' => 'Lab Grown', 'slug' => 'diamond-type-lab-grown', 'filters' => array('diamond_type' => 'Lab Grown')),
                array('label' => 'Natural',   'slug' => 'diamond-type-natural',   'filters' => array('diamond_type' => 'Natural')),
            ),
            'Shop by Metal' => array(
                array('label' => '10K / 14K / 18K White, Yellow & Rose Gold', 'slug' => 'metal-gold',     'filters' => array('metal_like' => 'Gold')),
                array('label' => 'Platinum',                                  'slug' => 'metal-platinum', 'filters' => array('metal' => 'Platinum')),
            ),
            'Shop All' => array(
                array('label' => 'All Lab Jewelry',               'slug' => 'all-lab-jewelry',                'filters' => array()),
                // No comparison content page exists yet — routes to the same
                // unfiltered listing until that content is built separately.
                array('label' => 'Buy vs. Manufacture Comparison', 'slug' => 'buy-vs-manufacture-comparison', 'filters' => array()),
            ),
        );
    }
}

if (!function_exists('lab_jewelry_menu_item_by_slug')) {
    function lab_jewelry_menu_item_by_slug($slug)
    {
        foreach (lab_jewelry_menu() as $heading => $items) {
            foreach ($items as $item) {
                if ($item['slug'] === $slug) {
                    $item['heading'] = $heading;
                    return $item;
                }
            }
        }
        return null;
    }
}
