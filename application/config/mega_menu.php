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
            $out[] = array(
                'label' => $p[0],
                'url' => $p[1],
                'icon' => isset($p[2]) ? $p[2] : '',
            );
        }
        return $out;
    }
}

$config['mega_menu'] = array(

    /* ---------- ENGAGEMENT ----------
     * The visible menu is legacy markup, but this entry provides canonical
     * labels for Shop controller routes used by that menu.
     */
    'engagement' => array(
        'label' => 'Engagement Rings',
        'url'   => 'engagement-ring.html',
        'columns' => array(
            'Build Your Own' => _mm_links(array(
                array('Build Your Own Ring', 'engagement/search'),
                array('Build Your Own Earring', 'jewelry/build_earings'),
                array('Build Your Own Three Stone Ring', 'jewelry/buildthree_stonesring'),
                array('Build Your Own Pendant', 'jewelry/buildiamond_pendant'),
            )),
            'Shop by Style' => _mm_items('engagement', 'natural-style', array(
                'Solitaire', 'Halo', 'Vintage', 'Three Stone', 'Bezel Set', 'Eternity',
            )),
            'Shop by Shape' => _mm_items('diamonds', 'shape', array(
                'Round', 'Oval', 'Emerald', 'Pear', 'Marquise', 'Cushion', 'Radiant', 'Princess',
            )),
            'Wedding & Bands' => _mm_links(array(
                array('Wedding Bands', 'shop/our-collections/mountings/wedding-bands'),
                array('Complete Bands', 'shop/our-collections/mountings/complete-bands'),
                array('Anniversary - Lab', 'shop/lab-jewelry/rings-style/anniversary'),
                array('Eternity - Lab', 'shop/lab-jewelry/rings-style/eternity'),
                array('Stackable - Lab', 'shop/lab-jewelry/rings-style/stackable'),
            )),
        ),
    ),

    /* ---------- SHOP BY STYLE ---------- */
    'shop-by-style' => array(
        'label' => 'Shop by Style',
        'url'   => 'fine-jewelry.html',
        'mega_left_3' => true,
        'cards' => array(
            array('Rings', 'Earrings'),
            array('Necklaces', 'Pendants'),
            array('Bracelets', 'Chains'),
        ),
        'promo' => array(
            array(
                'img' => 'https://ecommo--ion.bluenile.com/bn-main/BangleBracelets_big.576d2.jpg',
                'cap' => 'Bangle Bracelets',
                'url' => 'shop/bracelets/style/bangle',
            ),
            array(
                'img' => 'https://ecommo--ion.bluenile.com/bn-main/MiniTennis_big.db0c2.jpg',
                'cap' => 'Mini Half Tennis Bracelet',
                'url' => 'shop/bracelets/style/tennis',
            ),
        ),
        'columns' => array(
            'Rings' => _mm_links(array(
                array('Diamond Rings', 'shop/our-collections/fine/rings'),
                array('Round Rings', 'shop/our-collections/fine-ring-shape/round'),
                array('Princess Rings', 'shop/our-collections/fine-ring-shape/princess'),
                array('Prong Set Rings', 'shop/our-collections/fine-ring-setting/prong'),
                array('Bezel Set Rings', 'shop/our-collections/fine-ring-setting/bezel'),
            )),
            'Earrings' => _mm_links(array(
                array('All Earrings', 'shop/our-collections/fine/earrings'),
                array('Round Earrings', 'shop/our-collections/fine-earring-shape/round'),
                array('Oval Earrings', 'shop/our-collections/fine-earring-shape/oval'),
                array('Hoops', 'shop/our-collections/fine-earring-backing/endless-hoop'),
                array('Screw Back', 'shop/our-collections/fine-earring-backing/screw-back'),
            )),
            'Necklaces' => _mm_links(array(
                array('All Necklaces', 'shop/our-collections/fine/necklaces'),
                array('Cable Necklaces', 'shop/our-collections/fine-necklace-chain/cable'),
                array('Rope Necklaces', 'shop/our-collections/fine-necklace-chain/rope'),
            )),
            'Pendants' => _mm_links(array(
                array('All Pendants', 'shop/our-collections/fine/pendants'),
                array('Round Pendants', 'shop/our-collections/fine-pendant-shape/round'),
            )),
            'Bracelets' => _mm_links(array(
                array('All Bracelets', 'shop/our-collections/fine/bracelets'),
                array('Curb Bracelets', 'shop/our-collections/fine-bracelet-chain/curb'),
                array('Rope Bracelets', 'shop/our-collections/fine-bracelet-chain/rope'),
            )),
            'Chains' => _mm_links(array(
                array('All Chains', 'shop/our-collections/fine/chains'),
                array('Miami Cuban', 'shop/our-collections/fine-chain-style/miami-cuban'),
                array('Figaro', 'shop/our-collections/fine-chain-style/figaro'),
            )),
        ),
    ),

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
        'url'   => 'shop/wedding-bands',
        'two_col' => array('Shop by Style'),
        'cards' => array(
            array('Shop by Style', 'Shop Wedding Bands'),
            array('Shop by Metal', 'Shop All'),
        ),
        'promo' => array(
            array('img' => 'https://www.diamondbayou.com/images/Engagement_big.0e61d.jpg', 'cap' => 'Wedding Bands'),
            array('img' => 'https://www.diamondbayou.com/images/CreativeStudio_big.6130a.jpg', 'cap' => 'Best Selling Bands'),
        ),
        'columns' => array(
            'Shop by Style' => _mm_items('wedding-bands', 'style', array(
                'Eternity Bands', 'Anniversary Bands', 'Channel-Set Bands',
            )),
            'Shop Wedding Bands' => _mm_links(array(
                array('Diamond Wedding Bands', 'stuller_new_rings/wedding_bands_diamond'),
                array('Ladies Wedding Bands', 'stuller_new_rings/wedding_bands_ladies'),
                array("Men's Wedding Bands", 'stuller_new_rings/wedding_bands_mens'),
            )),
            'Shop by Metal' => _mm_links(array(
                array('Platinum Wedding Bands', 'stuller_new_rings/wedding_bands_platinum'),
            )),
            'Shop All' => _mm_links(array(
                array('All Wedding Bands', 'shop/wedding-bands'),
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
        'url'   => 'shop/earrings',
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
        'url'   => 'shop/pendants',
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
        'url'   => 'shop/chains',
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
        'url'   => 'shop/bracelets',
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
        'url'   => 'shop/urban-jewelry',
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
     * Source: lab_jewelry_products, shared with Lab Jewelry Admin.
     * Category + Sub-Type values follow the implementation map.
     */
    'lab-jewelry' => array(
        'label' => 'Lab Jewelry',
        'url'   => 'shop/lab-jewelry',
        'mega_left_4' => true,
        'two_col' => array('Lab Bracelets & Necklaces'),
        'cards' => array(
            array('Lab Rings'),
            array('Lab Earrings'),
            array('Lab Pendants'),
            array('Lab Bracelets & Necklaces'),
        ),
        'promo' => array(
            array('img' => 'https://webassests.s3.us-east-1.amazonaws.com/images/zoom/SJR60347EMPE-W-1.jpg', 'cap' => 'Lab Grown Rings'),
            array('img' => 'https://webassests.s3.us-east-1.amazonaws.com/images/zoom/SJE32206/SJE32206-W-1.jpg', 'cap' => 'Lab Grown Earrings'),
        ),
        'columns' => array(
            'Lab Rings' => array_merge(
                _mm_links(array(array('All Lab Rings', 'shop/lab-jewelry/category/rings'))),
                _mm_items('lab-jewelry', 'rings-style', array('Solitaire', 'Three Stone', 'Hidden Halo', 'Side Stone', 'Toi Et Moi'))
            ),
            'Lab Earrings' => array_merge(
                _mm_links(array(array('All Lab Earrings', 'shop/lab-jewelry/category/earrings'))),
                _mm_items('lab-jewelry', 'earrings-style', array('Solitaire', 'Fancy Shape', 'Hoops', 'Drop', 'Cluster'))
            ),
            'Lab Pendants' => array_merge(
                _mm_links(array(array('All Lab Pendants', 'shop/lab-jewelry/category/pendants'))),
                _mm_items('lab-jewelry', 'pendants-style', array('Solitaire', 'Cross', 'Fancy Shape', 'Heart'))
            ),
            'Lab Bracelets & Necklaces' => array_merge(
                _mm_links(array(array('All Lab Bracelets', 'shop/lab-jewelry/category/bracelets'))),
                _mm_items('lab-jewelry', 'bracelets-style', array('Tennis', 'Paper Clip')),
                _mm_links(array(array('All Lab Necklaces', 'shop/lab-jewelry/category/chains'))),
                _mm_items('lab-jewelry', 'necklaces-style', array('Tennis', 'Diamond By Yard'))
            ),
        ),
    ),

    /* ---------- OUR COLLECTIONS ----------
     * Each group is tied to the production source named in the client map.
     */
    'our-collections' => array(
        'label' => 'Our Collections',
        'url'   => 'wedding-rings.html',
        'cards' => array(
            array('Urban Jewelry'),
            array('Fine Jewelry'),
            array('Mountings & Settings'),
        ),
        'promo' => array(
            array('img' => 'images/pendents.jpeg', 'cap' => 'New Arrivals', 'url' => 'shop/our-collections'),
            array('img' => 'images/p2.jpeg', 'cap' => 'Custom Pieces', 'url' => 'custom-jewelry'),
        ),
        'columns' => array(
            'Urban Jewelry' => array_merge(
                _mm_items('our-collections', 'urban', array(
                    'Religious Pendants', 'Jesus Pendants', 'Cross Pendants',
                    'Cuban Chains', 'Diamond Chains',
                )),
                _mm_links(array(array("Men's Diamond Rings", 'diamonds/jwellery_men')))
            ),
            'Fine Jewelry' => _mm_items('our-collections', 'fine', array(
                'Rings', 'Earrings', 'Necklaces', 'Pendants', 'Bracelets', 'Chains',
            )),
            'Mountings & Settings' => _mm_items('our-collections', 'mountings', array(
                'Engagement Rings', 'Wedding Bands', 'Complete Bands', 'Two-Stone Jewelry',
            )),
        ),
    ),

    /* ---------- GIVING BACK ---------- */
    'giving-back' => array(
        'label' => 'Giving Back',
        'url'   => 'giving-back',
        'cards' => array(
            array('Giving Back'),
            array('Our Causes'),
        ),
        'promo' => array(
            array(
                'img' => 'images/giving-back-menu-1-bling-for-a-cause.jpg',
                'cap' => 'Bling for a Cause',
                'url' => 'giving-back',
            ),
            array(
                'img' => 'images/giving-back-menu-2-pick-your-stand.jpg',
                'cap' => 'Pick Your Stand',
                'url' => 'giving-back/pick-your-stand',
            ),
        ),
        'columns' => array(
            'Giving Back' => _mm_links(array(
                array('Bling for a Cause', 'giving-back'),
                array('Our Impact', 'giving-back/impact'),
                array('Pick Your Stand', 'giving-back/pick-your-stand'),
            )),
            'Our Causes' => _mm_links(array(
                array('Clean Water', 'giving-back/pick-your-stand#clean-water'),
                array('Clean Air', 'giving-back/pick-your-stand#clean-air'),
                array('Education', 'giving-back/pick-your-stand#education'),
                array('Poverty', 'giving-back/pick-your-stand#poverty'),
                array('Hunger', 'giving-back/pick-your-stand#hunger'),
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

    /* ---------- LOOSE DIAMONDS ----------
     * Source buckets and fields match the implementation map exactly.
     */
    'diamonds' => array(
        'label' => 'Loose Diamonds',
        'url'   => 'loose-diamonds.html',
        'cards' => array(
            array('Natural Diamonds'),
            array('Lab Diamonds'),
            array('Fancy Color Diamonds'),
            array('Lab Fancy Color'),
        ),
        'promo' => array(
            array('img' => 'images/DYOEngagement_big.459d4.jpg', 'cap' => 'Design Your Own', 'url' => 'engagement-ring.html'),
            array('img' => 'images/GIADiamonds_big.c1294.jpg', 'cap' => 'Loose Diamonds', 'url' => 'diamonds/natural-diamonds-search/'),
        ),
        'columns' => array(
            'Natural Diamonds' => _mm_links(array(
                array('Round', 'diamonds/natural-diamonds-search/shape-round', 'shape-round'),
                array('Princess', 'diamonds/natural-diamonds-search/shape-princess', 'shape-princess'),
                array('Cushion', 'diamonds/natural-diamonds-search/shape-cushion', 'shape-cushion'),
                array('Emerald', 'diamonds/natural-diamonds-search/shape-emerald', 'shape-emerald'),
                array('Pear', 'diamonds/natural-diamonds-search/shape-pear', 'shape-pear'),
                array('Oval', 'diamonds/natural-diamonds-search/shape-oval', 'shape-oval'),
                array('Radiant', 'diamonds/natural-diamonds-search/shape-radiant', 'shape-radiant'),
                array('Asscher', 'diamonds/natural-diamonds-search/shape-asscher', 'shape-asscher'),
                array('Marquise', 'diamonds/natural-diamonds-search/shape-marquise', 'shape-marquise'),
                array('Heart', 'diamonds/natural-diamonds-search/shape-heart', 'shape-heart'),
            )),
            'Lab Diamonds' => _mm_links(array(
                array('Round', 'diamonds/natural-diamonds-search/lab-shape-round', 'shape-round'),
                array('Princess', 'diamonds/natural-diamonds-search/lab-shape-princess', 'shape-princess'),
                array('Cushion', 'diamonds/natural-diamonds-search/lab-shape-cushion', 'shape-cushion'),
                array('Emerald', 'diamonds/natural-diamonds-search/lab-shape-emerald', 'shape-emerald'),
                array('Pear', 'diamonds/natural-diamonds-search/lab-shape-pear', 'shape-pear'),
                array('Oval', 'diamonds/natural-diamonds-search/lab-shape-oval', 'shape-oval'),
                array('Radiant', 'diamonds/natural-diamonds-search/lab-shape-radiant', 'shape-radiant'),
                array('Asscher', 'diamonds/natural-diamonds-search/lab-shape-asscher', 'shape-asscher'),
                array('Marquise', 'diamonds/natural-diamonds-search/lab-shape-marquise', 'shape-marquise'),
                array('Heart', 'diamonds/natural-diamonds-search/lab-shape-heart', 'shape-heart'),
            )),
            'Fancy Color Diamonds' => _mm_links(array(
                array('Yellow', 'diamonds/natural-diamonds-search/colored-yellow', 'color-yellow'),
                array('Pink', 'diamonds/natural-diamonds-search/colored-pink', 'color-pink'),
                array('Purple', 'diamonds/natural-diamonds-search/colored-purple', 'color-purple'),
                array('Blue', 'diamonds/natural-diamonds-search/colored-blue', 'color-blue'),
                array('Green', 'diamonds/natural-diamonds-search/colored-green', 'color-green'),
                array('Orange', 'diamonds/natural-diamonds-search/colored-orange', 'color-orange'),
                array('Brown', 'diamonds/natural-diamonds-search/colored-brown', 'color-brown'),
                array('Black', 'diamonds/natural-diamonds-search/colored-black', 'color-black'),
            )),
            'Lab Fancy Color' => _mm_links(array(
                array('Yellow', 'diamonds/natural-diamonds-search/lab-colored-yellow', 'color-yellow'),
                array('Pink', 'diamonds/natural-diamonds-search/lab-colored-pink', 'color-pink'),
                array('Purple', 'diamonds/natural-diamonds-search/lab-colored-purple', 'color-purple'),
                array('Blue', 'diamonds/natural-diamonds-search/lab-colored-blue', 'color-blue'),
                array('Green', 'diamonds/natural-diamonds-search/lab-colored-green', 'color-green'),
                array('Orange', 'diamonds/natural-diamonds-search/lab-colored-orange', 'color-orange'),
                array('Brown', 'diamonds/natural-diamonds-search/lab-colored-brown', 'color-brown'),
                array('Black', 'diamonds/natural-diamonds-search/lab-colored-black', 'color-black'),
            )),
        ),
    ),

);

// Franco chains and diamond bracelets open the catalog pages that carry their full product list.
$_mm_redirect_urls = array(
    'shop/urban-jewelry/chains/franco-diamond-chains' => 'shop/chains/urban/franco-diamond-chains',
    'shop/urban-jewelry/bracelets/diamond-bracelets'  => 'shop/bracelets/urban/diamond-bracelets',
);
foreach ($config['mega_menu'] as $_mm_key => $_mm_menu) {
    if (empty($_mm_menu['columns']) || !is_array($_mm_menu['columns'])) {
        continue;
    }
    foreach ($_mm_menu['columns'] as $_mm_col => $_mm_items_list) {
        foreach ((array) $_mm_items_list as $_mm_i => $_mm_item) {
            if (is_array($_mm_item) && isset($_mm_item['url'], $_mm_redirect_urls[$_mm_item['url']])) {
                $config['mega_menu'][$_mm_key]['columns'][$_mm_col][$_mm_i]['url'] = $_mm_redirect_urls[$_mm_item['url']];
            }
        }
    }
}
unset($_mm_redirect_urls, $_mm_key, $_mm_menu, $_mm_col, $_mm_items_list, $_mm_i, $_mm_item);
