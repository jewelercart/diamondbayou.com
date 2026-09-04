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
