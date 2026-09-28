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
