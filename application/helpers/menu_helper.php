<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Mega-menu URL helpers
 * Halo → halo, 14K White Gold → 14k-white-gold
 */
if (!function_exists('menu_slug')) {
    function menu_slug($label)
    {
        $s = strtolower(trim((string) $label));
        $s = preg_replace('/[^a-z0-9]+/', '-', $s);
        return trim($s, '-');
    }
}

if (!function_exists('menu_unslug')) {
    /**
     * Best-effort reverse: halo → Halo (title case).
     * Prefer looking up the original label from mega_menu config.
     */
    function menu_unslug($slug)
    {
        $slug = strtolower(trim((string) $slug));
        $slug = str_replace('-', ' ', $slug);
        return ucwords($slug);
    }
}

if (!function_exists('diamond_menu_icon')) {
    /** Small faceted-outline icons used by both desktop navigation systems. */
    function diamond_menu_icon($key)
    {
        $key = strtolower(trim((string) $key));
        $shape = preg_replace('/^(?:shape|color)-/', '', $key);
        $colors = array(
            'yellow' => '#E7C91F', 'pink' => '#EF76A8', 'purple' => '#C86ACF',
            'blue' => '#79A9B8', 'green' => '#72A86B', 'orange' => '#E7A43D',
            'brown' => '#A66F59', 'black' => '#55585D',
        );
        $colorShapes = array(
            'yellow' => 'round', 'pink' => 'marquise', 'purple' => 'heart',
            'blue' => 'oval', 'green' => 'princess', 'orange' => 'radiant',
            'brown' => 'emerald', 'black' => 'pear',
        );
        $color = '#7A7D82';
        if (strpos($key, 'color-') === 0 && isset($colors[$shape])) {
            $color = $colors[$shape];
            $shape = $colorShapes[$shape];
        }

        $paths = array(
            'round' => '<circle cx="12" cy="12" r="9"/><path d="M5.7 5.7l12.6 12.6M18.3 5.7L5.7 18.3M12 3v18M3 12h18M7 7l5-2 5 2 2 5-2 5-5 2-5-2-2-5z"/>',
            'oval' => '<ellipse cx="12" cy="12" rx="7" ry="10"/><ellipse cx="12" cy="12" rx="4" ry="7"/><path d="M12 2v20M5 12h14M7 5l10 14M17 5L7 19"/>',
            'princess' => '<rect x="4" y="4" width="16" height="16"/><path d="M4 4l8 4 8-4-4 8 4 8-8-4-8 4 4-8zM8 8h8v8H8z"/>',
            'radiant' => '<path d="M7 3h10l4 4v10l-4 4H7l-4-4V7z"/><path d="M7 3l2 6-6-2m14-4-2 6 6-2m0 10-6-2 2 6M3 17l6-2-2 6M9 9h6v6H9z"/>',
            'asscher' => '<path d="M7 3h10l4 4v10l-4 4H7l-4-4V7z"/><path d="M8 6h8l2 2v8l-2 2H8l-2-2V8zM9 9h6v6H9z"/>',
            'cushion' => '<rect x="3" y="3" width="18" height="18" rx="5"/><rect x="7" y="7" width="10" height="10" rx="3"/><path d="M7 7L3 3m14 4 4-4m-4 14 4 4M7 17l-4 4"/>',
            'emerald' => '<path d="M7 2h10l4 5v10l-4 5H7l-4-5V7z"/><path d="M8 6h8l2 3v6l-2 3H8l-2-3V9zM6 9h12M6 15h12"/>',
            'marquise' => '<path d="M12 2C18 6 21 12 12 22 3 12 6 6 12 2z"/><path d="M12 2v20M7 8l5 3 5-3M7 16l5-3 5 3"/>',
            'pear' => '<path d="M12 2C9 7 4 11 5 16a7 7 0 0014 0c1-5-4-9-7-14z"/><path d="M12 2v19M7 11l5 3 5-3M6 17h12"/>',
            'heart' => '<path d="M12 21C4 15 2 10 5 6c2-3 6-2 7 1 1-3 5-4 7-1 3 4 1 9-7 15z"/><path d="M5 7l7 7 7-7M12 7v7M7 16l5-2 5 2"/>',
        );
        if (!isset($paths[$shape])) return '';
        return '<svg class="diamond-menu-icon" width="23" height="23" viewBox="0 0 24 24" aria-hidden="true" focusable="false" style="display:inline-block!important;width:23px!important;height:23px!important;flex:0 0 23px;margin:0 9px 0 0;color:'
            . $color . '"><g fill="none" stroke="currentColor" stroke-width="1.15" stroke-linecap="round" stroke-linejoin="round">'
            . $paths[$shape] . '</g></svg>';
    }
}

if (!function_exists('mega_menu_find_label')) {
    /**
     * Find original label from config by category + filter type + slug.
     */
    function mega_menu_find_label($category, $filter_type, $slug)
    {
        $CI =& get_instance();
        $CI->config->load('mega_menu', true);
        $menu = $CI->config->item('mega_menu', 'mega_menu');
        $category = strtolower((string) $category);
        if (empty($menu[$category]['columns'])) {
            return menu_unslug($slug);
        }

        // Match any column whose items use this filter_type in URL, or scan all
        foreach ($menu[$category]['columns'] as $col_title => $items) {
            if (!is_array($items)) {
                continue;
            }
            foreach ($items as $item) {
                if (empty($item['label'])) {
                    continue;
                }
                if (menu_slug($item['label']) === $slug) {
                    return $item['label'];
                }
                // Also match last URL segment
                if (!empty($item['url'])) {
                    $parts = explode('/', trim($item['url'], '/'));
                    $last = end($parts);
                    if ($last === $slug) {
                        return $item['label'];
                    }
                }
            }
        }
        return menu_unslug($slug);
    }
}

if (!function_exists('engagement_lab_menu_html')) {
    /**
     * Update the legacy Engagement mega-menu's Shop by Style list without
     * replacing its existing SVG artwork.  The product routes use the same
     * Lab Jewelry filter contract as the main Lab Jewelry mega-menu.
     */
    function engagement_lab_menu_html($html)
    {
        $items = array(
            'Solitaire' => array('Solitaire (Lab)', 'shop/lab-jewelry/rings-style/solitaire'),
            'Halo'      => array('Halo (Lab)', 'shop/lab-jewelry/rings-style/halo'),
            'Vintage'   => array('Vintage (Lab)', 'shop/lab-jewelry/rings-style/vintage'),
            'Sidestone' => array('Side Stone (Lab)', 'shop/lab-jewelry/rings-style/side-stone'),
            'ThreeStone' => array('Three Stone (Lab)', 'shop/lab-jewelry/rings-style/three-stone'),
        );

        foreach ($items as $icon_alt => $item) {
            $pattern = '~(<a\b[^>]*href=")[^"]*("[^>]*>\s*<span>\s*<svg\b[^>]*\balt="'
                . preg_quote($icon_alt, '~')
                . '"[^>]*>.*?</svg>\s*)[^<]*(\s*</span>\s*</a>)~si';
            $replacement = '$1'
                . htmlspecialchars(base_url($item[1]), ENT_QUOTES, 'UTF-8')
                . '$2'
                . htmlspecialchars($item[0], ENT_QUOTES, 'UTF-8')
                . '$3';
            $html = preg_replace($pattern, $replacement, $html, 1);
        }

        // These legacy choices have no reliable source in the approved feeds.
        foreach (array('Gemstone', 'Men_ER') as $icon_alt) {
            $pattern = '~\s*<li>\s*<a\b[^>]*>\s*<span>\s*<svg\b[^>]*\balt="'
                . preg_quote($icon_alt, '~')
                . '"[^>]*>.*?</svg>.*?</span>\s*</a>\s*</li>~si';
            $html = preg_replace($pattern, '', $html, 1);
        }

        $natural_items = array(
            'Solitaire' => array('Solitaire (Natural)', 'shop/engagement/natural-style/solitaire'),
            'Halo' => array('Halo (Natural)', 'shop/engagement/natural-style/halo'),
            'Vintage' => array('Vintage (Natural)', 'shop/engagement/natural-style/vintage'),
            'Sidestone' => array('Side Stone (Natural)', 'shop/engagement/natural-style/side-stone'),
            'ThreeStone' => array('Three Stone (Natural)', 'shop/engagement/natural-style/three-stone'),
        );
        $natural_html = '';
        foreach ($natural_items as $icon_alt => $item) {
            $pattern = '~<li>\s*<a\b[^>]*>\s*<span>\s*<svg\b[^>]*\balt="'
                . preg_quote($icon_alt, '~')
                . '"[^>]*>.*?</svg>.*?</span>\s*</a>\s*</li>~si';
            if (preg_match($pattern, $html, $match)) {
                $copy = preg_replace('~href="[^"]*"~', 'href="' . htmlspecialchars(base_url($item[1]), ENT_QUOTES, 'UTF-8') . '"', $match[0], 1);
                $copy = preg_replace('~(</svg>)\s*[^<]*(</span>)~si', '$1' . htmlspecialchars($item[0], ENT_QUOTES, 'UTF-8') . '$2', $copy, 1);
                $natural_html .= $copy;
            }
        }
        if ($natural_html !== '') {
            $three_pattern = '~(<li>\s*<a\b[^>]*>\s*<span>\s*<svg\b[^>]*\balt="ThreeStone"[^>]*>.*?</svg>.*?</span>\s*</a>\s*</li>)~si';
            $html = preg_replace_callback($three_pattern, function ($match) use ($natural_html) {
                return $match[1] . $natural_html;
            }, $html, 1);
        }

        $all_url = htmlspecialchars(base_url('shop/engagement'), ENT_QUOTES, 'UTF-8');
        $best_url = htmlspecialchars(base_url('shop/engagement/best-selling/rings'), ENT_QUOTES, 'UTF-8');
        $shop_all_pattern = '~<li>\s*<a\s+href="[^"]*">\s*<span>\s*Best Selling Rings\s*</span>\s*</a>\s*</li>\s*<li>\s*<a\s+href="[^"]*">\s*<span>\s*Designer Engagement Rings\s*</span>\s*</a>\s*</li>~si';
        $shop_all_html = '<li><a href="' . $all_url . '"><span>All Engagement Rings</span></a></li>'
            . '<li><a href="' . $best_url . '"><span>Best Selling Rings</span></a></li>';
        $html = preg_replace($shop_all_pattern, $shop_all_html, $html, 1);

        return $html;
    }
}

if (!function_exists('mobile_menu_accordion_item')) {
    /**
     * One <li> of the mobile nav. When the mega-menu config has sub-categories for
     * $mm_key the row expands to show them (tap again to close) and the landing
     * page stays reachable through the "View all" link; otherwise it is a plain link.
     */
    function mobile_menu_accordion_item($label, $mm_key, $landing_url)
    {
        $CI =& get_instance();
        $CI->config->load('mega_menu', true);
        $all  = $CI->config->item('mega_menu', 'mega_menu');
        $menu = (is_array($all) && !empty($all[$mm_key]['columns'])) ? $all[$mm_key] : null;
        $esc  = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
        $href = function ($u) {
            $u = (string) $u;
            return preg_match('#^https?://#i', $u) ? $u : base_url(ltrim($u, '/'));
        };
        if (!$menu) {
            return '<li><a href="' . $esc($landing_url) . '">' . $esc($label) . '</a></li>';
        }

        $groups = '';
        foreach ($menu['columns'] as $col_title => $items) {
            $links = '';
            foreach ((array) $items as $item) {
                if (!is_array($item) || empty($item['label']) || empty($item['url']) || !empty($item['text_only'])) {
                    continue;
                }
                $links .= '<li><a href="' . $esc($href($item['url'])) . '">' . $esc($item['label']) . '</a></li>';
            }
            if ($links !== '') {
                $groups .= '<div class="m-acc-group"><div class="m-acc-title">' . $esc($col_title) . '</div><ul>' . $links . '</ul></div>';
            }
        }
        if ($groups === '') {
            return '<li><a href="' . $esc($landing_url) . '">' . $esc($label) . '</a></li>';
        }

        $id = 'm-acc-' . preg_replace('/[^a-z0-9]+/', '-', strtolower($mm_key));
        return '<li class="m-acc">'
            . '<a href="' . $esc($landing_url) . '"' . ($landing_url === '#' ? ' onclick="return false;"' : '') . ' class="m-acc-toggle" aria-expanded="false" aria-controls="' . $id . '">'
            . '<span>' . $esc($label) . '</span><i class="m-acc-caret" aria-hidden="true"></i></a>'
            . '<div class="m-acc-panel" id="' . $id . '" hidden>'
            . ($landing_url === '#' ? '' : '<a class="m-acc-all" href="' . $esc($landing_url) . '">View all ' . $esc($label) . '</a>')
            . $groups . '</div></li>';
    }
}

if (!function_exists('shop_source_label')) {
    /** Customer-facing name for a catalog source key. Never shows a supplier's name. */
    function shop_source_label($key)
    {
        $map = array(
            'lab' => 'Lab Jewelry', 'overnight' => 'Diamond Jewelry', 'richard_cannon' => 'Jewelry',
            'richard-cannon' => 'Jewelry', 'urban' => 'Urban Jewelry', 'stuller' => 'Bridal Jewelry',
            'diamonds' => 'Diamonds',
        );
        return isset($map[$key]) ? $map[$key] : ucfirst(str_replace(array('_', '-'), ' ', (string) $key));
    }
}
