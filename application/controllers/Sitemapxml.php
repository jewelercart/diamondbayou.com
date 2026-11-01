<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * /sitemap.xml  (route: sitemap\.xml -> sitemapxml/index)
 *
 * Lists the site's main pages plus every category link in the mega menu
 * (application/config/mega_menu.php). Individual products are not listed:
 * they are reached through those category pages.
 */
class Sitemapxml extends CI_Controller
{
    public function index()
    {
        $this->load->helper('url');
        $this->config->load('mega_menu', true);

        $paths = array(
            '', 'about-us.html', 'loose-diamonds.html', 'fine-jewelry.html', 'engagement-ring.html',
            'wedding-rings.html', 'learn.html', 'faq.html', 'custom-jewelry', 'design-your-dream-piece',
            'giving-back', 'giving-back/impact', 'giving-back/pick-your-stand', 'testimonials', 'contact',
            'engagement/search', 'jewelry/build_earings', 'jewelry/buildthree_stonesring', 'jewelry/buildiamond_pendant',
            'privacy-cookies', 'terms-and-conditions', 'faqs', 'shipping-services', 'return-and-exchanges',
            'promotions', 'history', 'site-map', 'shop',
        );

        $menus = $this->config->item('mega_menu', 'mega_menu');
        if (is_array($menus)) {
            foreach ($menus as $menu) {
                if (!empty($menu['url'])) {
                    $paths[] = $menu['url'];
                }
                if (empty($menu['columns']) || !is_array($menu['columns'])) {
                    continue;
                }
                foreach ($menu['columns'] as $items) {
                    foreach ((array) $items as $item) {
                        if (is_array($item) && !empty($item['url'])) {
                            $paths[] = $item['url'];
                        }
                    }
                }
            }
        }

        $seen = array();
        $urls = array();
        foreach ($paths as $path) {
            $path = (string) $path;
            if (preg_match('#^https?://#i', $path)) {
                continue;
            }
            $path = trim(preg_replace('/#.*$/', '', $path), '/ ');
            if (isset($seen[$path])) {
                continue;
            }
            $seen[$path] = true;
            $urls[] = rtrim(base_url($path), '/') . ($path === '' ? '/' : '');
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= '  <url><loc>' . htmlspecialchars($u, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc></url>' . "\n";
        }
        $xml .= '</urlset>' . "\n";

        $this->output->set_content_type('application/xml', 'UTF-8');
        $this->output->set_output($xml);
    }
}
