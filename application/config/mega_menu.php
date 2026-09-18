<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Mega menu -- all categories. URLs -> Shop controller:
 *   shop/{category}
 *   shop/{category}/{filter_type}/{slug}
 */

if (!function_exists('_mm_slug')) {
    function _mm_slug($label)
    {
        $s = strtolower(trim((string) $label));
        $s = preg_replace('/[^a-z0-9]+/', '-', $s);
        return trim($s, '-');
    }
}

if (!function_exists('_mm_items')) {
    function _mm_items($category, $filter_type, $labels)
    {
        $out = array();
        foreach ($labels as $s) {
            $out[] = array(
                'label' => $s,
                'url'   => 'shop/' . $category . '/' . $filter_type . '/' . _mm_slug($s),
            );
        }
        return $out;
    }
}

if (!function_exists('_mm_links')) {
    /** Custom absolute-ish paths (still relative to base_url) */
    function _mm_links($pairs)
    {
        // $pairs = array( array('Label', 'shop/...'), ... )
        $out = array();
        foreach ($pairs as $p) {
            $out[] = array('label' => $p[0], 'url' => $p[1]);
        }
        return $out;
    }
}

$config['mega_menu'] = array(

    /* ---------- RINGS ---------- */
    'rings' => array(
        'label' => 'Rings',
        'url'   => 'fine-jewelry.html',
        'two_col' => array('Shop by Style', 'Shop by Shape'),
        'cards' => array(
            array('Shop by Style', 'Shop by Shape'),
            array('Shop by Collection', 'Shop by Metal', 'Shop All'),
        ),
        'promo' => array(
            array('img' => 'https://www.diamondbayou.com/images/women.jpeg', 'cap' => 'Women'),
            array('img' => 'https://www.diamondbayou.com/images/men.jpeg', 'cap' => 'Men'),
        ),
        'columns' => array(
            'Shop by Style' => _mm_items('rings', 'style', array(
                'Halo', 'Solitaire', 'Three-Stone', 'Hidden Halo', 'Double Halo', 'Accented',
                'Bezel-Set', 'Shared-Prong', 'Sculptural', 'Bypass', 'Infinity-Inspired',
                'Cathedral', 'Vintage-Inspired', 'Channel-Set',
            )),
            'Shop by Shape' => _mm_items('rings', 'shape', array(
                'Round', 'Princess', 'Cushion', 'Oval', 'Emerald', 'Pear',
                'Asscher', 'Heart', 'Radiant', 'Marquise', 'Square', 'Trillion',
            )),
            'Shop by Collection' => _mm_items('rings', 'collection', array(
                'Engagement Rings', 'Fashion Rings', 'Color Rings', 'Halo Collection',
                'Gents Rings', 'Two-Stone Jewelry', 'Diamond Fashion Rings', 'Personalized Jewelry',
            )),
            'Shop by Metal' => _mm_items('rings', 'metal', array(
                '10K White Gold', '14K White Gold', '18K White Gold',
                '14K Yellow Gold', '14K Rose Gold', 'Platinum', '925 Sterling Silver',
            )),
            'Shop All' => _mm_links(array(
                array('All Rings', 'shop/rings'),
                array('Best Selling Rings', 'shop/rings'),
                array('Ring Size Guide', 'page/ring-size-guide'),
                array('Design Your Own Ring', 'shop/rings'),
            )),
        ),
    ),

    /* ---------- WEDDING BANDS ---------- */
    'wedding-bands' => array(
        'label' => 'Wedding Bands',
        // Top-level nav destination per client direction - confirmed this
        // page exists and works on demo's own domain too, not just prod.
        'url'   => 'wedding-rings.html',
        'two_col' => array('Shop by Style', 'Shop by Fit'),
        'cards' => array(
            array('Shop by Style', 'Shop by Metal'),
            array('Shop by Fit', 'Shop All'),
        ),
        'promo' => array(
            array('img' => 'https://www.diamondbayou.com/images/Engagement_big.0e61d.jpg', 'cap' => 'Wedding Bands'),
            array('img' => 'https://www.diamondbayou.com/images/CreativeStudio_big.6130a.jpg', 'cap' => 'Best Selling Bands'),
        ),
        'columns' => array(
            'Shop by Style' => _mm_items('wedding-bands', 'style', array(
                'Eternity Bands', 'Anniversary Bands', 'Comfort-Fit Bands', 'Flat Bands', 'Half Round Bands',
                'Milgrain Bands', 'Channel-Set Bands', 'Bezel-Set Bands', 'Infinity-Inspired Bands',
                'Three-Stone Bands', 'Sculptural Bands',
            )),
            'Shop by Metal' => _mm_items('wedding-bands', 'metal', array(
                '10K / 14K / 18K White, Yellow & Rose Gold', 'Platinum', '925 Sterling Silver',
            )),
            'Shop by Fit' => _mm_items('wedding-bands', 'fit', array(
                'Comfort-Fit', 'Knife Edge', 'Stepped-Edge', 'Beveled-Edge', 'Lightweight', 'Ultra-Lightweight',
            )),
            'Shop All' => _mm_links(array(
                array('All Wedding Bands', 'shop/wedding-bands'),
                array('Best Selling Bands', 'shop/wedding-bands'),
            )),
        ),
    ),

    /* ---------- NECKLACES ---------- */
    'necklaces' => array(
        'label' => 'Necklaces',
        'url'   => 'fine-jewelry.html',
        'two_col' => array('Shop by Chain Style', 'Shop by Length'),
        'cards' => array(
            array('Shop by Chain Style', 'Shop by Length'),
            array('Shop by Gemstone', 'Shop All'),
        ),
        'promo' => array(
            array('img' => 'https://ecommo--ion.bluenile.com/bn-main/DiamondEss_big.1ee51.jpg', 'cap' => 'INITIALS COLLECTION'),
            array('img' => 'https://ecommo--ion.bluenile.com/bn-main/InitialCollection_big.2500c.jpg', 'cap' => 'DIAMOND ESSENTIALS'),
        ),
        'columns' => array(
            'Shop by Chain Style' => _mm_items('necklaces', 'style', array(
                'Link', 'Cable', 'Omega', 'Rope', 'Bead', 'Byzantine', 'Rolo', 'Figaro', 'Snake', 'Singapore', 'Popcorn', 'Adjustable',
            )),
            'Shop by Length' => _mm_items('necklaces', 'length', array(
                '14"', '16"', '17"', '18"', '20"', '22"', '24"', '26"', '30"',
            )),
            'Shop by Gemstone' => _mm_items('necklaces', 'gemstone', array(
                'Diamond', 'Citrine', 'Blue Topaz', 'White Topaz', 'Onyx', 'Amethyst', 'Peridot', 'Garnet',
            )),
            'Shop All' => _mm_links(array(
                array('All Necklaces', 'shop/necklaces'),
                array('Necklace Chain Components', 'shop/necklaces/components/all'),
            )),
        ),
    ),

    /* ---------- EARRINGS ---------- */
    'earrings' => array(
        'label' => 'Earrings',
        'url'   => 'fine-jewelry.html',
        'two_col' => array('Shop by Shape'),
        'cards' => array(
            array('Shop by Type', 'Shop by Shape'),
            array('Shop by Collection', 'Shop by Metal', 'Shop All'),
        ),
        'promo' => array(
            array('img' => 'https://ecommo--ion.bluenile.com/bn-main/DYOEarrings_big.100e6.jpg', 'cap' => 'Design Your Own Earrings'),
            array('img' => 'https://ecommo--ion.bluenile.com/bn-main/DiamondHoops_big.33898.jpg', 'cap' => 'Diamond Hoops'),
        ),
        'columns' => array(
            'Shop by Type' => _mm_items('earrings', 'type', array(
                'Stud Earrings (Screw Back / Push Back / Snap Lock)',
                'Hoop Earrings (Endless Hoop)',
                'Drop & Dangle Earrings (French Wire / Lever Back)',
                'Clip-On Earrings (Omega Back)',
            )),
            'Shop by Shape' => _mm_items('earrings', 'shape', array(
                'Round', 'Cushion', 'Oval', 'Pear', 'Emerald', 'Square', 'Marquise', 'Trillion', 'Heart', 'Pearl',
            )),
            'Shop by Collection' => _mm_items('earrings', 'collection', array(
                'Inside Out Hoops', 'Halo', 'Journey',
            )),
            'Shop by Metal' => _mm_items('earrings', 'metal', array(
                '10K / 14K / 18K Gold', '925 Sterling Silver',
            )),
            'Shop All' => _mm_links(array(
                array('All Earrings', 'shop/earrings'),
                array('Best Selling Earrings', 'shop/earrings'),
            )),
        ),
    ),

    /* ---------- PENDANTS ---------- */
    'pendants' => array(
        'label' => 'Pendants',
        'url'   => 'fine-jewelry.html',
        'two_col' => array('Shop by Shape', 'Shop by Collection: Urban Jewelry'),
        'cards' => array(
            array('Shop by Shape', 'Shop by Collection', 'Shop by Metal', 'Shop All'),
            array('Shop by Collection: Urban Jewelry'),
        ),
        'promo' => array(
            array('img' => 'https://www.diamondbayou.com/images/pendents.jpeg', 'cap' => 'New Arrivals'),
            array('img' => 'https://www.diamondbayou.com/images/p2.jpeg', 'cap' => 'Custom Pieces'),
        ),
        'columns' => array(
            'Shop by Shape' => _mm_items('pendants', 'shape', array(
                'Round', 'Cushion', 'Oval', 'Pear', 'Emerald', 'Square', 'Marquise', 'Trillion', 'Heart', 'Pearl',
            )),
            'Shop by Collection' => _mm_items('pendants', 'collection', array(
                'Two-Stone Jewelry', 'Journey',
            )),
            'Shop by Metal' => _mm_items('pendants', 'metal', array(
                '10K / 14K Gold', '925 Sterling Silver', 'Stainless Steel',
            )),
            'Shop All' => _mm_links(array(
                array('All Pendants', 'shop/pendants'),
                array('Design Your Own Pendant', 'shop/pendants'),
            )),
            'Shop by Collection: Urban Jewelry' => _mm_items('pendants', 'urban', array(
                'Religious', 'Cross', 'Initial Diamond', 'Memory', 'Cartoon & Emoji', 'Egyptian', 'Jesus',
                'Hamsa', 'Lion', 'Dog Tags', 'Allah', 'Praying Hands', 'Coin & Bar', 'Designer',
            )),
        ),
    ),

    /* ---------- CHAINS ---------- */
    'chains' => array(
        'label' => 'Chains',
        'url'   => 'fine-jewelry.html',
        'two_col' => array('Shop by Style', 'Shop by Length'),
        'cards' => array(
            array('Shop by Style', 'Shop by Length', 'Shop by Metal'),
            array('Shop by Collection: Urban Jewelry', 'Shop All'),
        ),
        'promo' => array(
            array('img' => 'https://www.diamondbayou.com/images/chain1.jpeg', 'cap' => 'Oval Cable Link Chain'),
            array('img' => 'https://www.diamondbayou.com/images/chain2.jpeg', 'cap' => 'Diamond Tennis Necklace'),
        ),
        'columns' => array(
            'Shop by Style' => _mm_items('chains', 'style', array(
                'Cable', 'Box', 'Rope', 'Curb', 'Wheat', 'Link', 'Figaro', 'Miami Cuban', 'Singapore', 'Mariner', 'Bead', 'Franco',
            )),
            'Shop by Length' => _mm_items('chains', 'length', array(
                '16"', '18"', '20"', '22"', '24"', '26"', '28"', '30"',
            )),
            'Shop by Metal' => _mm_items('chains', 'metal', array(
                '10K / 14K / 18K Gold', '925 Sterling Silver',
            )),
            'Shop by Collection: Urban Jewelry' => _mm_items('chains', 'urban', array(
                'Gold Chains', 'Diamond Chains', 'Franco Diamond Chains', 'Cuban Chains',
                'Tennis Chains', 'Ladies Designer Necklaces', 'Rosary Necklaces',
            )),
            'Shop All' => _mm_links(array(
                array('All Chains', 'shop/chains'),
                array('Clasps & Findings', 'shop/chains/clasps/all'),
            )),
        ),
    ),

    /* ---------- BRACELETS ---------- */
    'bracelets' => array(
        'label' => 'Bracelets',
        'url'   => 'fine-jewelry.html',
        'two_col' => array('Shop by Style'),
        'cards' => array(
            array('Shop by Style', 'Shop by Collection', 'Shop by Metal'),
            array('Shop by Collection: Urban Jewelry', 'Shop All'),
        ),
        'promo' => array(
            array('img' => 'https://ecommo--ion.bluenile.com/bn-main/BangleBracelets_big.576d2.jpg', 'cap' => 'Bangle Bracelets'),
            array('img' => 'https://ecommo--ion.bluenile.com/bn-main/MiniTennis_big.db0c2.jpg', 'cap' => 'Mini Half Tennis Bracelet'),
        ),
        'columns' => array(
            'Shop by Style' => _mm_items('bracelets', 'style', array(
                'Link', 'Curb', 'Rope', 'Figaro', 'Mariner', 'Cable', 'Rolo', 'Wheat', 'Byzantine', 'Herringbone', 'Bangle',
            )),
            'Shop by Collection' => _mm_items('bracelets', 'collection', array(
                'Couture', 'Fashion', 'Prong Set',
            )),
            'Shop by Metal' => _mm_items('bracelets', 'metal', array(
                '10K / 14K Gold', '925 Sterling Silver',
            )),
            'Shop by Collection: Urban Jewelry' => _mm_items('bracelets', 'urban', array(
                'Diamond Bracelets', 'Ladies Designer Bracelet', 'Gold Bracelets (w/o Diamond)',
            )),
            'Shop All' => _mm_links(array(
                array('All Bracelets', 'shop/bracelets'),
                array('Bangles', 'shop/bracelets/style/bangle'),
            )),
        ),
    ),

    /* ---------- URBAN JEWELRY ---------- */
    'urban-jewelry' => array(
        'label' => 'Urban Jewelry',
        'url'   => 'fine-jewelry.html',
        'two_col' => array('Shop by Style'),
        'cards' => array(
            array('Shop by Style', 'Shop Chains'),
            array('Shop Bracelets', 'Shop by Metal', 'Shop by Gender', 'Shop All'),
        ),
        'promo' => array(
            array('img' => 'https://www.diamondbayou.com/images/p2.jpeg', 'cap' => 'Custom Pieces'),
            array('img' => 'https://www.diamondbayou.com/images/chain2.jpeg', 'cap' => 'Diamond Tennis Necklace'),
        ),
        'columns' => array(
            'Shop by Style' => _mm_items('urban-jewelry', 'style', array(
                'Religious Pendants', 'Cross Pendants', 'Jesus Pendants', 'Hamsa Pendants', 'Allah Pendants',
                'Egyptian Pendants', 'Lion Pendants', 'Praying Hands', 'Dog Tags', 'Initial Diamond Pendants',
                'Memory Pendants', 'Cartoon & Emoji Pendants', 'Coin & Bar', 'Designer Pendants',
            )),
            'Shop Chains' => _mm_items('urban-jewelry', 'chains', array(
                'Gold Chains', 'Diamond Chains', 'Franco Diamond Chains', 'Cuban Chains',
                'Tennis Chains', 'Ladies Designer Necklaces', 'Rosary Necklaces',
            )),
            'Shop Bracelets' => _mm_items('urban-jewelry', 'bracelets', array(
                'Diamond Bracelets', 'Ladies Designer Bracelet', 'Gold Bracelets (w/o Diamond)',
            )),
            'Shop by Metal' => _mm_items('urban-jewelry', 'metal', array(
                'Yellow Gold', 'White Gold', 'Rose Gold', 'Multi-Tone Gold',
                'Sterling Silver', 'Stainless Steel', 'Rhodium Finish over Brass',
            )),
            'Shop by Gender' => _mm_items('urban-jewelry', 'gender', array('Men', 'Women', 'Unisex')),
            'Shop All' => _mm_links(array(
                array('All Urban Jewelry', 'shop/urban-jewelry'),
                array('Diamond Bayou Originals', 'shop/urban-jewelry/brand/diamond-bayou'),
            )),
        ),
    ),

    /* ---------- LAB JEWELRY ----------
     * Source: filtered_lab_jewelry_products_fixed. Layout is a 2 x 4 grid
     * (two card columns, four sections each). Sections with no items are
     * skipped by the renderer; only Rings by Style is live so far.
     */
    'lab-jewelry' => array(
        'label' => 'Lab Jewelry',
        'url'   => 'shop/lab-jewelry',
        'two_col' => array('Shop Rings by Style', 'Shop Bracelets by Style', 'Shop Pendants by Style', 'Shop Earrings by Style', 'Shop Chains by Style', 'Shop Other'),
        'cards' => array(
            array('Shop Rings by Style', 'Shop Pendants by Style', 'Shop Chains by Style', 'Shop by Diamond Type'),
            array('Shop Bracelets by Style', 'Shop Earrings by Style', 'Shop Other', 'Shop by Metal', 'Shop All'),
        ),
        'promo' => array(
            array('img' => 'https://webassests.s3.us-east-1.amazonaws.com/images/zoom/SJR62874OV/SJR62874OV-W-1.jpg', 'cap' => 'Lab Grown Rings'),
            array('img' => 'https://webassests.s3.us-east-1.amazonaws.com/images/zoom/SJE32206/SJE32206-W-1.jpg', 'cap' => 'Lab Grown Earrings'),
        ),
        'columns' => array(
            'Shop Rings by Style' => _mm_items('lab-jewelry', 'rings-style', array(
                'Solitaire', 'Three Stone', 'Hidden Halo', 'Side Stone', 'Fashion', 'High Jewelry',
                'Channel', 'Halo', 'Prong', 'Fancy Shape', 'Vintage', 'Bezel', 'Fancy', 'Curve',
                'Eternity', 'Anniversary', 'Stackable', 'Half Bezel', 'Five Stone', 'Seven Stone',
            )),
            'Shop Bracelets by Style' => _mm_items('lab-jewelry', 'bracelets-style', array(
                'Tennis', 'Fashion', 'Bezel', 'Chain', 'High Jewelry', 'Fancy Shape', 'Cluster', 'Paper Clip', 'Color Stone', 'Bangle',
            )),
            'Shop Pendants by Style' => _mm_items('lab-jewelry', 'pendants-style', array(
                'Bezel', 'Fashion', 'Solitaire', 'Cross', 'Fancy Shape', 'Three Stone', 'Circle', 'Cluster',
                'High Jewelry', 'Halo', 'Heart', 'Toi et Moi', 'Fancy Color',
            )),
            'Shop Earrings by Style' => _mm_items('lab-jewelry', 'earrings-style', array(
                'Fashion', 'Solitaire', 'Fancy Shape', 'Hoops', 'Long', 'High Jewelry', 'Drop', 'Half Bezel',
                'Halo', 'Toi et Moi', 'Cluster', 'Bezel', 'Fancy Color',
            )),
            'Shop Chains by Style' => _mm_items('lab-jewelry', 'chains-style', array(
                'Fashion', 'Tennis', 'High Jewelry', 'Choker', 'Layered', 'Diamond by Yard', 'Fancy Color',
                'Fancy Shape', 'Paper Clip', 'Bezel', 'Drilled Diamond',
            )),
            'Shop Other' => _mm_items('lab-jewelry', 'other-style', array(
                'Eternity', 'Anniversary', 'Toi et Moi', 'Solitaire', 'Mens Jewelry', 'Stackable',
                'Fashion', 'Curve', 'Five Stone', 'Hidden Halo', 'Side Stone',
            )),
            'Shop by Diamond Type' => _mm_items('lab-jewelry', 'diamond-type', array('Lab Grown')),
            'Shop by Metal' => _mm_items('lab-jewelry', 'metal', array('10K / 14K / 18K White, Yellow & Rose Gold')),
            'Shop All' => _mm_links(array(
                array('All Lab Jewelry', 'shop/lab-jewelry'),
            )),
        ),
    ),

    /* ---------- CLEARANCE ---------- */
    'clearance' => array(
        'label' => 'Clearance',
        'url'   => 'fine-jewelry.html',
        'layout' => 'clearance',
        'two_col' => array('Shop Clearance'),
        'cards' => array(
            array('Shop Clearance'),
            array('Clearance Rule', 'Shop All'),
        ),
        'promo' => array(
            array('img' => 'https://www.diamondbayou.com/images/DYOEngagement_big.459d4.jpg', 'cap' => 'Under $1,500'),
            array('img' => 'https://www.diamondbayou.com/images/GIADiamonds_big.c1294.jpg', 'cap' => 'Shop All Clearance'),
        ),
        'columns' => array(
            'Shop Clearance' => array(
                array('label' => 'Rings', 'note' => '1,666 Signature - 21,911 Atelier - 921,569 Bridal Reserve', 'url' => 'shop/clearance/category/rings'),
                array('label' => 'Wedding Bands', 'note' => '678,005 of 962,980 under $1,500', 'url' => 'shop/clearance/category/wedding-bands'),
                array('label' => 'Earrings', 'note' => '503 Signature - 2,026 Atelier', 'url' => 'shop/clearance/category/earrings'),
                array('label' => 'Pendants', 'note' => '64 Signature - 4,290 Atelier - 2,609 Diamond Bayou Originals', 'url' => 'shop/clearance/category/pendants'),
                array('label' => 'Necklaces', 'note' => '131 Signature - 114 Atelier', 'url' => 'shop/clearance/category/necklaces'),
                array('label' => 'Chains', 'note' => '1,221 Signature - 5,503 Bridal Reserve - 326 Diamond Bayou Originals', 'url' => 'shop/clearance/category/chains'),
                array('label' => 'Bracelets', 'note' => '253 Signature - 436 Atelier - 281 Diamond Bayou Originals', 'url' => 'shop/clearance/category/bracelets'),
                array('label' => 'Bangles / Anklets', 'note' => '57 Bangles - 50 Anklets (Signature Collection)', 'url' => 'shop/clearance/category/bangles-anklets'),
                array('label' => 'Diamonds (Loose)', 'note' => '748,852 Color - 1,179 Color Lab - 828 Bridal Reserve', 'url' => 'shop/clearance/category/diamonds'),
                array('label' => 'Urban Jewelry', 'note' => '2,609 Pendants - 326 Chains - 281 Bracelets = 3,216 of 4,779 under $1,500', 'url' => 'shop/clearance/category/urban-jewelry'),
            ),
            'Clearance Rule' => array(
                array(
                    'label' => 'ALL items priced under $1,500 (list price), across every source and category.',
                    'url'   => 'shop/clearance',
                    'text_only' => true,
                ),
            ),
            'Shop All' => array(
                array('label' => 'Shop All Clearance', 'note' => 'Everything above, combined into one filtered results page.', 'url' => 'shop/clearance'),
            ),
        ),
    ),

    /* ---------- DIAMONDS ----------
     * Matches production's diamondbayou.com collapsed layout: one "Shop by
     * Shape" column (10 shapes + 3 plain category links), not the fully
     * expanded 4-column version. The color/shape sub-filter routes
     * (shop/diamonds/color, /lab-shape, /lab-color) still work identically
     * server-side - only the menu presentation changed, to match what's
     * live on production.
     */
    'diamonds' => array(
        'label' => 'Diamonds',
        // Matches production's top-level nav destination - confirmed this
        // page exists and works on demo's own domain too, not just prod.
        'url'   => 'loose-diamonds.html',
        'two_col' => array('Shop by Shape'),
        'cards' => array(
            array('Shop by Shape'),
            array('Diamond Essentials', 'Design Your Own', 'Education'),
        ),
        'promo' => array(
            array('img' => 'https://www.diamondbayou.com/images/DYOEngagement_big.459d4.jpg', 'cap' => 'Design Your Own'),
            array('img' => 'https://www.diamondbayou.com/images/GIADiamonds_big.c1294.jpg', 'cap' => 'GIA Diamonds'),
        ),
        'columns' => array(
            // Routed to the legacy Diamonds::natural_diamonds_search page
            // (confirmed live and working on demo's own domain) instead of
            // the newer Shop::diamonds system, to match production's exact
            // destination pages - production links to the same URL pattern,
            // just on its own domain.
            'Shop by Shape' => array_merge(
                _mm_links(array_map(function ($shape) {
                    return array($shape, 'diamonds/natural-diamonds-search/shape-' . _mm_slug($shape));
                }, array('Round', 'Princess', 'Cushion', 'Oval', 'Emerald', 'Pear', 'Asscher', 'Heart', 'Radiant', 'Marquise'))),
                _mm_links(array(
                    array('Colored Diamonds', 'diamonds/natural-diamonds-search/colored-diamonds'),
                    array('Lab-Grown Diamonds', 'diamonds/natural-diamonds-search/lab-diamonds'),
                    array('Lab-Grown Colored Diamonds', 'diamonds/natural-diamonds-search/lab-colored-diamonds'),
                ))
            ),
            // Confirmed these builder pages exist and work on demo's own
            // domain too (engagement/search, jewelry/build_earings, etc.) -
            // link locally instead of sending visitors to production.
            'Diamond Essentials' => _mm_links(array(
                array('Build Your Own Diamond Engagement Ring', 'engagement/search'),
                array('Build Your Own Diamond Earrings', 'jewelry/build_earings'),
                array('Build Your Own Diamond Pendant', 'jewelry/buildiamond_pendant'),
                array('Build Your Own Diamond Three Stone Ring', 'jewelry/buildthree_stonesring'),
            )),
            'Design Your Own' => _mm_links(array(
                array('Start With A Diamond', 'shop/diamonds'),
                array('Start With A Setting', 'shop/diamonds'),
            )),
            'Education' => _mm_links(array(
                array('Diamond Guide', 'page/diamond-guide'),
            )),
        ),
    ),

);
