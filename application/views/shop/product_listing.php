<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Shared product grid for shop mega-menu listings (rings, chains, …).
 */
$placeholder = base_url('product-image-unavailable.svg');
$fallback_title = !empty($category_label) ? $category_label : 'Product';
$base_path = !empty($listing_path) ? $listing_path : 'shop/' . rawurlencode($category);
if (empty($listing_path) && !empty($filter_type) && !empty($filter_slug)) {
    $base_path .= '/' . rawurlencode($filter_type) . '/' . rawurlencode($filter_slug);
}
$is_urban_bracelets = !empty($is_urban_bracelets);
$q_search = isset($q) ? (string) $q : '';
$urban_filters = isset($urban_filters) ? $urban_filters : array();
$urban_genders_sel = isset($urban_genders_sel) ? $urban_genders_sel : array();
$urban_filter_options = isset($urban_filter_options) ? $urban_filter_options : array();
$urban_multi_filters = isset($urban_multi_filters) ? $urban_multi_filters : array();
$urban_price_buckets_js = isset($urban_price_buckets_js) ? $urban_price_buckets_js : array();
$listing_query = isset($listing_query) && is_array($listing_query) ? $listing_query : array();
// Site search: every page link and filter must carry the search words and use the /search URL.
if (isset($category) && $category === 'search' && !empty($search_term)) {
    $listing_query['search_field'] = $search_term;
    $base_path = 'search';
}
$site_min_price = isset($site_min_price) ? $site_min_price : $this->input->get('min_price');
$site_max_price = isset($site_max_price) ? $site_max_price : $this->input->get('max_price');
if ($site_min_price !== null && $site_min_price !== '') { $listing_query['min_price'] = $site_min_price; }
if ($site_max_price !== null && $site_max_price !== '') { $listing_query['max_price'] = $site_max_price; }
$is_lab_catalog = isset($category) && $category === 'lab-jewelry';
$site_filter_categories = array(
    'engagement' => 'Engagement', 'rings' => 'Rings', 'wedding-bands' => 'Wedding Bands',
    'necklaces' => 'Necklaces', 'earrings' => 'Earrings', 'pendants' => 'Pendants',
    'chains' => 'Chains', 'bracelets' => 'Bracelets', 'lab-jewelry' => 'Lab Jewelry',
    'urban-jewelry' => 'Urban Jewelry', 'diamonds' => 'Diamonds', 'clearance' => 'Clearance',
);
$lab_filter_categories = array(
    '' => 'All categories', 'rings' => 'Rings', 'bracelets' => 'Bracelets',
    'pendants' => 'Pendants', 'earrings' => 'Earrings', 'necklaces' => 'Necklaces',
    'chains' => 'Chains', 'other' => 'Other',
);
$lab_selected_category = '';
if ($is_lab_catalog) {
    if (isset($filter_type) && $filter_type === 'category') {
        $lab_selected_category = strtolower((string) $filter_slug);
    } else {
        $lab_style_category_map = array(
            'rings-style' => 'rings', 'bracelets-style' => 'bracelets',
            'pendants-style' => 'pendants', 'earrings-style' => 'earrings',
            'necklaces-style' => 'necklaces', 'chains-style' => 'chains',
            'other-style' => 'other',
        );
        if (isset($filter_type, $lab_style_category_map[$filter_type])) {
            $lab_selected_category = $lab_style_category_map[$filter_type];
        }
    }
}
$context_filter_categories = array();
$context_selected_category = '';
if (isset($category) && $category === 'engagement') {
    $context_filter_categories = array(
        '' => array('All categories', site_url('shop/engagement')),
        'solitaire' => array('Solitaire', site_url('shop/engagement/natural-style/solitaire')),
        'halo' => array('Halo', site_url('shop/engagement/natural-style/halo')),
        'vintage' => array('Vintage', site_url('shop/engagement/natural-style/vintage')),
        'three-stone' => array('Three Stone', site_url('shop/engagement/natural-style/three-stone')),
        'bezel-set' => array('Bezel Set', site_url('shop/engagement/natural-style/bezel-set')),
        'eternity' => array('Eternity', site_url('shop/engagement/natural-style/eternity')),
    );
    $context_selected_category = isset($filter_type) && $filter_type === 'natural-style' ? (string) $filter_slug : '';
} elseif (isset($category, $filter_type) && $category === 'our-collections') {
    if ($filter_type === 'fine' || strpos((string) $filter_type, 'fine-') === 0) {
        $context_filter_categories = array(
            '' => array('All categories', site_url('shop/our-collections')),
            'rings' => array('Rings', site_url('shop/our-collections/fine/rings')),
            'earrings' => array('Earrings', site_url('shop/our-collections/fine/earrings')),
            'necklaces' => array('Necklaces', site_url('shop/our-collections/fine/necklaces')),
            'pendants' => array('Pendants', site_url('shop/our-collections/fine/pendants')),
            'bracelets' => array('Bracelets', site_url('shop/our-collections/fine/bracelets')),
            'chains' => array('Chains', site_url('shop/our-collections/fine/chains')),
        );
        if ($filter_type === 'fine') {
            $context_selected_category = (string) $filter_slug;
        } elseif (preg_match('/^fine-(ring|earring|necklace|pendant|bracelet|chain)-/', (string) $filter_type, $category_match)) {
            $context_selected_category = $category_match[1] . ($category_match[1] === 'jewelry' ? '' : 's');
        }
    } elseif ($filter_type === 'urban') {
        $context_filter_categories = array(
            '' => array('All categories', site_url('shop/our-collections')),
            'religious-pendants' => array('Religious Pendants', site_url('shop/our-collections/urban/religious-pendants')),
            'jesus-pendants' => array('Jesus Pendants', site_url('shop/our-collections/urban/jesus-pendants')),
            'cross-pendants' => array('Cross Pendants', site_url('shop/our-collections/urban/cross-pendants')),
            'cuban-chains' => array('Cuban Chains', site_url('shop/our-collections/urban/cuban-chains')),
            'diamond-chains' => array('Diamond Chains', site_url('shop/our-collections/urban/diamond-chains')),
        );
        $context_selected_category = (string) $filter_slug;
    } elseif ($filter_type === 'mountings') {
        $context_filter_categories = array(
            '' => array('All categories', site_url('shop/our-collections')),
            'engagement-rings' => array('Engagement Rings', site_url('shop/our-collections/mountings/engagement-rings')),
            'wedding-bands' => array('Wedding Bands', site_url('shop/our-collections/mountings/wedding-bands')),
            'complete-bands' => array('Complete Bands', site_url('shop/our-collections/mountings/complete-bands')),
            'two-stone-jewelry' => array('Two-Stone Jewelry', site_url('shop/our-collections/mountings/two-stone-jewelry')),
        );
        $context_selected_category = (string) $filter_slug;
    }
}

// Build secondary shop filters from the same canonical mega-menu data used
// by the header. Each selection points to an existing controller-supported
// route, so Engagement, Shop by Style, Our Collections and other shop menus
// stay synchronized without maintaining another hard-coded option list.
$shop_menu_filter_groups = array();
if (isset($category) && $category !== '' && empty($manufacturer_slug)) {
    $this->config->load('mega_menu', true);
    $shop_menu_config = $this->config->item('mega_menu', 'mega_menu');
    if (!empty($shop_menu_config[$category]['columns'])) {
        $current_shop_route = trim('shop/' . $category
            . (!empty($filter_type) ? '/' . $filter_type : '')
            . (!empty($filter_slug) ? '/' . $filter_slug : ''), '/');
        foreach ($shop_menu_config[$category]['columns'] as $group_label => $group_items) {
            $group_options = array();
            foreach ((array) $group_items as $group_item) {
                $item_path = isset($group_item['url']) ? trim((string) $group_item['url'], '/') : '';
                if ($item_path === '' || strpos($item_path, 'shop/') !== 0) { continue; }
                $group_options[] = array(
                    'label' => isset($group_item['label']) ? $group_item['label'] : menu_unslug(basename($item_path)),
                    'url' => site_url($item_path),
                    'selected' => $item_path === $current_shop_route,
                );
            }
            if (count($group_options) >= 2) {
                $shop_menu_filter_groups[] = array('label' => $group_label, 'options' => $group_options);
            }
        }
    }
}

$urban_facet_labels = array(
    'karat'         => 'Karat / Purity',
    'stone_type'    => 'Stone Type',
    'stone_shape'   => 'Stone Shape',
    'stone_color'   => 'Stone Color',
    'stone_clarity' => 'Stone Clarity',
);

$page_url = function ($p) use ($base_path, $limit, $show_sql, $q_search, $is_urban_bracelets, $urban_filters, $urban_multi_filters, $urban_genders_sel, $urban_facet_labels, $listing_query) {
    $qs = array_merge($listing_query, array('page' => (int) $p));
    if (!empty($limit) && (int) $limit !== 24) {
        $qs['limit'] = (int) $limit;
    }
    if (!empty($show_sql)) {
        $qs['show_sql'] = 'yes';
    }
    if ($q_search !== '') {
        $qs['q'] = $q_search;
    }
    if ($is_urban_bracelets) {
        foreach ($urban_filters as $fk => $fv) {
            if ($fv !== '') {
                $qs[$fk] = $fv;
            }
        }
    }
    $url = site_url($base_path) . '?' . http_build_query($qs);
    foreach ($urban_genders_sel as $g) {
        $url .= '&gender[]=' . rawurlencode($g);
    }
    if ($is_urban_bracelets) {
        foreach (array_keys($urban_facet_labels) as $fk) {
            if (!empty($urban_multi_filters[$fk])) {
                foreach ($urban_multi_filters[$fk] as $v) {
                    $url .= '&' . $fk . '[]=' . rawurlencode($v);
                }
            }
        }
    }
    return $url;
};
$total_pages = isset($total_pages) ? (int) $total_pages : 1;
$curr = isset($page) ? (int) $page : 1;
?>
<style>
.shop-pl-wrap {
  --ink: #0D1627;
  --muted: rgba(8, 9, 8, 0.62);
  --line: rgba(13, 22, 39, 0.14);
  --card: #ffffff;
  --pad: clamp(16px, 3vw, 28px);
  padding: 8px 0 48px;
  background: #F5EFE8;
}
.shop-pl-head { padding: 20px var(--pad) 12px; }
.shop-pl-head h1 {
  font-size: clamp(22px, 2.4vw, 30px);
  margin: 0 0 6px;
  color: var(--ink);
  font-weight: 600;
  letter-spacing: -0.02em;
}
.shop-pl-head .sub { color: var(--muted); font-size: 14px; margin: 0; }
.shop-catalog-tabs { display:flex; flex-wrap:wrap; gap:10px; margin:0 var(--pad) 18px; }
.shop-catalog-tabs a { color:var(--ink); border:1px solid rgba(13, 22, 39, 0.14); border-radius:999px; padding:10px 18px; text-decoration:none; white-space:nowrap; }
.shop-catalog-tabs a[aria-current="page"] { background:var(--ink); border-color:var(--ink); color:#fff; }
.shop-site-filters { margin:0 var(--pad) 20px; padding:18px; border:1px solid rgba(13, 22, 39, 0.14); background:#fff; }
.shop-site-filters h2 { margin:0 0 14px; color:var(--ink); font-size:20px; font-weight:600; }
.shop-site-filters__fields { display:flex; flex-wrap:wrap; gap:10px; align-items:flex-end; }
.shop-site-filters label { display:grid; gap:5px; color:var(--ink); font-size:12px; font-weight:600; }
.shop-site-filters input,.shop-site-filters select { min-width:150px; padding:10px 14px; border:1px solid rgba(13, 22, 39, 0.28); border-radius:999px; background:#fff; }
.shop-site-filters button,.shop-site-filters .reset { padding:11px 18px; border:0; border-radius:999px; background:var(--ink); color:#fff; text-decoration:none; cursor:pointer; font-size:14px; }
@media (max-width:600px) { .shop-site-filters label,.shop-site-filters input,.shop-site-filters select { width:100%; } }

.shop-sql-debug {
  margin: 0 var(--pad) 20px;
  background: #111827;
  color: #e5e7eb;
  border-radius: 8px;
  padding: 14px 16px;
  overflow: auto;
}
.shop-sql-debug h3 {
  margin: 0 0 10px;
  font-size: 13px;
  font-weight: 600;
  color: #93c5fd;
  text-transform: uppercase;
  letter-spacing: .04em;
}
.shop-sql-debug .sql-item {
  margin: 0 0 12px;
  padding-bottom: 12px;
  border-bottom: 1px solid #374151;
}
.shop-sql-debug .sql-item:last-child {
  margin-bottom: 0;
  padding-bottom: 0;
  border-bottom: 0;
}
.shop-sql-debug .sql-meta {
  font-size: 11px;
  color: #9ca3af;
  margin-bottom: 4px;
}
.shop-sql-debug pre {
  margin: 0;
  white-space: pre-wrap;
  word-break: break-word;
  font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
  font-size: 12px;
  line-height: 1.45;
  color: #f9fafb;
}

.shop-pl-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 20px;
  padding: 0 var(--pad) 24px;
  list-style: none;
  margin: 0;
}

.sr-card {
  display: flex;
  flex-direction: column;
  height: 100%;
  background: var(--card);
  border: 1px solid var(--line);
  border-radius: 0;
  overflow: hidden;
  transition: box-shadow .2s ease, transform .2s ease;
  position: relative;
}
.sr-card:hover {
  box-shadow: 0 10px 28px rgba(13, 22, 39, 0.1);
  transform: translateY(-2px);
}

/* Hover-detail overlay (Urban Jewelry cards) — same feature as the
   diamonds/all-jewelry reference page's card popup: image gallery, View
   More Details, Email/Call us, and a Product Details accordion. Shown via
   JS on hover (see script below), as a full-card overlay rather than the
   reference's flyout positioning, which doesn't behave predictably inside
   a responsive CSS grid. */
.sr-card__icons {
  position: absolute; top: 10px; right: 10px; z-index: 3;
  display: flex; flex-direction: column; gap: 6px;
}
.sr-icon-btn {
  width: 30px; height: 30px; border-radius: 50%; border: 1px solid var(--line);
  background: #fff; color: rgba(8, 9, 8, 0.62); display: flex; align-items: center; justify-content: center;
  cursor: pointer; padding: 0;
}
.sr-icon-btn.is-active { color: #A97361; border-color: #A97361; }
.sr-card__overlay {
  display: none;
  position: absolute; inset: 0; z-index: 4;
  background: #fff; border: 1px solid var(--line);
  padding: 16px; overflow-y: auto;
  text-align: left;
}
.sr-card--hoverable:hover .sr-card__overlay,
.sr-card__overlay.is-open {
  display: block;
}
.sr-card__overlay.force-hidden { display: none !important; }
.sr-card__link { display: block; color: inherit; text-decoration: none; }
.sr-card__title a { color: inherit; text-decoration: none; }
/* Phones and tablets: tapping the picture or the name opens the product page straight away.
   The hover panel (gallery + details) is for a mouse; on touch screens it covered the card and hid the link. */
@media (hover: none), (pointer: coarse), (max-width: 768px) {
  .sr-card--hoverable:hover .sr-card__overlay { display: none; }
  .sr-card__overlay.is-open { display: block; }
}
.sr-overlay-close {
  border: none; background: none; cursor: pointer; padding: 0; margin-bottom: 8px;
}
.sr-overlay-gallery {
  display: grid; grid-template-columns: minmax(0, 2fr) minmax(90px, 1fr);
  grid-template-rows: repeat(3, minmax(72px, 1fr));
  gap: 6px; margin-bottom: 12px; min-height: 270px;
}
.sr-overlay-gallery__main {
  grid-row: 1 / span 3; width: 100%; height: 100%; min-height: 270px;
  object-fit: contain; border: 1px solid var(--line); background: #fff;
}
iframe.sr-overlay-gallery__main { border: 1px solid var(--line); }
.sr-overlay-gallery__thumb {
  width: 100%; height: 100%; min-height: 72px; object-fit: contain;
  border: 1px solid var(--line); background: #fff;
}
.sr-overlay-actions { margin-bottom: 10px; }
.sr-overlay-btn {
  display: block; text-align: center; padding: 10px; font-size: 13px; font-weight: 600;
  text-decoration: none; border: 1px solid var(--ink);
}
.sr-overlay-btn--primary { background: var(--ink); color: #fff; }
.sr-overlay-contact {
  display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 12px;
}
.sr-overlay-contact__item {
  display: flex; align-items: center; justify-content: center; gap: 6px;
  border: 1px solid var(--line); background: #F5EFE8; padding: 8px 6px;
  font-size: 12px; color: var(--ink); text-decoration: none;
}
.sr-overlay-details__toggle {
  width: 100%; text-align: left; padding: 8px 0; border: none; border-top: 1px solid var(--line);
  border-bottom: 1px solid var(--line); background: none; font-size: 13px; font-weight: 600;
  color: var(--ink); cursor: pointer;
}
.sr-overlay-details__toggle::after { content:'▾'; float:right; }
.sr-overlay-details__toggle[aria-expanded="false"]::after { content:'▸'; }
.sr-overlay-details__grid {
  display: grid; grid-template-columns: 1fr 1fr; gap: 8px 12px; padding: 10px 0; font-size: 12px;
}
.sr-overlay-details__grid span { display: block; text-transform: uppercase; font-size: 10px; color: var(--muted); font-weight: 600; }

.sr-card__media {
  position: relative;
  width: 100%;
  aspect-ratio: 1 / 1;
  background: #fff;
  border-bottom: 1px solid var(--line);
  flex: 0 0 auto;
}
.sr-card__media img {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: contain;
  object-position: center;
  padding: 18px;
  display: block;
}

.sr-card__body {
  display: flex;
  flex-direction: column;
  flex: 1 1 auto;
  padding: 16px 16px 18px;
  text-align: left;
  min-height: 148px;
}

.sr-card__title {
  font-family: var(--font-family);
  margin: 0 0 8px;
  font-size: 15px;
  font-weight: 600;
  color: #080908;
  line-height: 1.35;
  height: 2.7em;
  overflow: hidden;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
}

.sr-card__sku {
  margin: 0 0 12px;
  font-size: 13px;
  color: var(--muted);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.sr-card__sku span { color: #080908; }

.sr-card__meta {
  margin-top: auto;
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 10px;
}

.sr-card__price {
  font-family: var(--font-family);
  font-size: 17px;
  font-weight: 700;
  color: #080908;
  line-height: 1.2;
}
.sr-card__price small {
  display: block;
  font-size: 11px;
  font-weight: 500;
  color: var(--muted);
  margin-top: 2px;
}
.sr-card__source {
  font-size: 10px;
  text-transform: uppercase;
  letter-spacing: .06em;
  color: #104F81;
  font-weight: 600;
  text-align: right;
  max-width: 45%;
}

.shop-pagination {
  display: flex; justify-content: center; align-items: center; flex-wrap: wrap;
  gap: 6px; padding: 8px var(--pad) 20px;
}
.shop-pagination a, .shop-pagination span {
  display: inline-block; min-width: 40px; padding: 8px 12px;
  border: 1px solid rgba(13, 22, 39, 0.14); text-align: center; text-decoration: none;
  color: var(--ink); background: #fff; font-size: 14px;
}
.shop-pagination a:hover { background: #F5EFE8; }
.shop-pagination .active {
  background: var(--ink); color: #fff; border-color: var(--ink);
}
.shop-pagination .disabled { color: rgba(8, 9, 8, 0.4); pointer-events: none; }
.shop-empty { padding: 48px var(--pad); color: var(--muted); }

.shop-pl-tools {
  padding: 0 var(--pad) 16px;
  display: flex; flex-wrap: wrap; gap: 10px; align-items: center;
  justify-content: flex-end;
}
.shop-pl-search {
  display: flex; flex: 0 1 320px;
}
.shop-pl-search input[type=text] {
  flex: 1 1 auto; padding: 10px 14px; border: 1px solid rgba(13, 22, 39, 0.14); border-right: none;
  font-size: 14px; color: var(--ink);
}
.shop-pl-search button {
  padding: 10px 16px; border: 1px solid var(--ink); background: var(--ink); color: #fff;
  font-size: 13px; cursor: pointer;
}
.shop-pl-more-filters summary {
  list-style: none; cursor: pointer; padding: 10px 16px; border: 1px solid rgba(13, 22, 39, 0.14);
  font-size: 13px; font-weight: 600; color: var(--ink); user-select: none;
}
.shop-pl-more-filters summary::-webkit-details-marker { display: none; }
.shop-pl-more-filters summary::after { content: ' ▾'; }
.shop-pl-more-filters[open] summary::after { content: ' ▴'; }
.shop-pl-filter-panel {
  padding: 16px var(--pad) 20px;
  margin: 0 var(--pad) 16px;
  background: #fff; border: 1px solid var(--line);
}
.shop-pl-filter-panel form {
  display: flex; flex-wrap: wrap; gap: 14px; align-items: flex-end;
}
.shop-pl-filter-panel .fld label {
  display: block; font-size: 11px; font-weight: 600; color: var(--muted);
  text-transform: uppercase; letter-spacing: .03em; margin-bottom: 4px;
}
.shop-pl-filter-panel select {
  padding: 7px 10px; min-width: 150px; max-width: 210px; border: 1px solid rgba(13, 22, 39, 0.14); font-size: 13px;
}
.shop-pl-filter-panel select[multiple] { min-height: 76px; }
.shop-pl-filter-panel button {
  padding: 8px 18px; border: 1px solid var(--ink); background: var(--ink); color: #fff;
  font-size: 13px; cursor: pointer;
}
.shop-pl-filter-panel a.clear {
  font-size: 12px; color: var(--muted); text-decoration: underline; margin-left: 4px;
}
.shop-pl-active {
  padding: 0 var(--pad) 4px; display: flex; flex-wrap: wrap; gap: 6px;
}
.shop-pl-active .chip {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 4px 10px; background: #F5EFE8; border: 1px solid var(--line);
  font-size: 12px; color: var(--ink);
}
.shop-pl-active .chip a { color: #A97361; text-decoration: none; font-weight: 700; }

/* FILTERS offcanvas — self-contained styles (not relying on production-only
   classes like .form-check-custom / .w-40 / .w-45 that aren't defined
   anywhere in this checkout, so they'd otherwise silently fall back to
   unstyled defaults). */
#filterSidebar { width: 480px; max-width: 92vw; }
#filterSidebar .w-45 { width: 45%; }
#filterSidebar .form-check-custom {
  display: flex; align-items: center; gap: 8px; min-height: 28px;
}
#filterSidebar .form-check-custom .form-check-input {
  width: 18px; height: 18px; margin: 0; flex-shrink: 0; cursor: pointer;
}
#filterSidebar .form-check-custom .form-check-label {
  font-size: 13px; color: #080908; cursor: pointer; margin: 0;
}
#filterSidebar .form-label.fw-semibold { font-size: 14px; color: #0D1627; }
#filterSidebar .form-label.small { font-size: 11px; color: rgba(8, 9, 8, 0.62); }
#filterSidebar #uj-price-slider, #filterSidebar .noUi-target {
  margin: 10px 4px 6px;
}
.uj-metal-option { transition: outline 0.15s ease; }
.metal-item label { display: block; }

@media (max-width: 992px) {
  .shop-pl-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
}
@media (max-width: 520px) {
  .shop-catalog-tabs { flex-wrap:nowrap; overflow-x:auto; padding-bottom:4px; scrollbar-width:thin; }
  .shop-pl-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
  .sr-card__media img { padding: 10px; }
  .sr-card__body { padding: 12px; min-height: 132px; }
  .sr-card__title { font-size: 13px; }
  .sr-card__price { font-size: 15px; }
}
</style>

<div class="shop-pl-wrap">
  <?php if (empty($manufacturer_slug)) { ?>
  <?php
    $catalog_tabs = array(
      '' => array('All types', site_url('affiliate')),
      'overnight' => array('Diamond Jewelry', site_url('affiliate/manufacturer/diamond-jewelry')),
      'lab-jewelry' => array('Lab Jewelry', site_url('affiliate/manufacturer/lab-jewelry')),
      'urban-jewelry' => array('Urban Jewelry', site_url('affiliate/manufacturer/urban-jewelry')),
      'richard-cannon' => array('Jewelry', site_url('affiliate/manufacturer/jewelry')),
    );
    $active_catalog_tab = in_array(isset($category) ? $category : '', array('lab-jewelry', 'urban-jewelry'), true)
      ? $category
      : '';
  ?>
  <nav class="shop-catalog-tabs" aria-label="Product catalogs">
    <?php foreach ($catalog_tabs as $tab_slug => $tab) { ?>
      <a href="<?php echo htmlspecialchars($tab[1], ENT_QUOTES, 'UTF-8'); ?>"<?php echo $active_catalog_tab === $tab_slug ? ' aria-current="page"' : ''; ?>><?php echo htmlspecialchars($tab[0], ENT_QUOTES, 'UTF-8'); ?></a>
    <?php } ?>
  </nav>
  <section class="shop-site-filters" aria-label="Product filters">
    <h2>Filter <?php echo htmlspecialchars(isset($category_label) ? $category_label : 'Products', ENT_QUOTES, 'UTF-8'); ?></h2>
    <form method="get" action="<?php echo htmlspecialchars(site_url($base_path), ENT_QUOTES, 'UTF-8'); ?>" id="sitewideShopFilters">
    <?php if (!empty($listing_query['search_field'])) { ?><input type="hidden" name="search_field" value="<?php echo htmlspecialchars($listing_query['search_field'], ENT_QUOTES, 'UTF-8'); ?>"><?php } ?>
      <div class="shop-site-filters__fields">
        <label>Category
          <select id="sitewideCategory">
            <?php if ($is_lab_catalog) { foreach ($lab_filter_categories as $slug => $label) {
                $lab_category_url = $slug === '' ? site_url('shop/lab-jewelry') : site_url('shop/lab-jewelry/category/' . $slug);
            ?>
              <option value="<?php echo htmlspecialchars($lab_category_url, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $lab_selected_category === $slug ? ' selected' : ''; ?>><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></option>
            <?php } } elseif (!empty($context_filter_categories)) { foreach ($context_filter_categories as $slug => $context_option) { ?>
              <option value="<?php echo htmlspecialchars($context_option[1], ENT_QUOTES, 'UTF-8'); ?>"<?php echo $context_selected_category === $slug ? ' selected' : ''; ?>><?php echo htmlspecialchars($context_option[0], ENT_QUOTES, 'UTF-8'); ?></option>
            <?php } } else { foreach ($site_filter_categories as $slug => $label) { ?>
              <option value="<?php echo htmlspecialchars(site_url('shop/' . $slug), ENT_QUOTES, 'UTF-8'); ?>"<?php echo isset($category) && $category === $slug ? ' selected' : ''; ?>><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></option>
            <?php } } ?>
          </select>
        </label>
        <?php foreach ($shop_menu_filter_groups as $menu_group) { ?>
          <label><?php echo htmlspecialchars($menu_group['label'], ENT_QUOTES, 'UTF-8'); ?>
            <select class="shop-context-filter">
              <option value="">All</option>
              <?php foreach ($menu_group['options'] as $menu_option) { ?>
                <option value="<?php echo htmlspecialchars($menu_option['url'], ENT_QUOTES, 'UTF-8'); ?>"<?php echo !empty($menu_option['selected']) ? ' selected' : ''; ?>><?php echo htmlspecialchars($menu_option['label'], ENT_QUOTES, 'UTF-8'); ?></option>
              <?php } ?>
            </select>
          </label>
        <?php } ?>
        <label>Min price ($)<input type="number" name="min_price" min="0" step="1" value="<?php echo ($site_min_price !== null && $site_min_price !== '') ? htmlspecialchars((string) $site_min_price, ENT_QUOTES, 'UTF-8') : ''; ?>"></label>
        <label>Max price ($)<input type="number" name="max_price" min="0" step="1" value="<?php echo ($site_max_price !== null && $site_max_price !== '') ? htmlspecialchars((string) $site_max_price, ENT_QUOTES, 'UTF-8') : ''; ?>"></label>
        <button type="submit">Apply filters</button>
        <a class="reset" href="<?php echo htmlspecialchars(site_url($base_path), ENT_QUOTES, 'UTF-8'); ?>">Reset</a>
      </div>
    </form>
  </section>
  <script>
  (function(){
    var form=document.getElementById('sitewideShopFilters');
    var category=document.getElementById('sitewideCategory');
    if(!form||!category){return;}
    var contextFilters=form.querySelectorAll('.shop-context-filter');
    contextFilters.forEach(function(select){
      select.addEventListener('change',function(){
        if(!select.value){return;}
        form.dataset.contextTarget=select.value;
        contextFilters.forEach(function(other){if(other!==select){other.selectedIndex=0;}});
      });
    });
    category.addEventListener('change',function(){
      delete form.dataset.contextTarget;
      contextFilters.forEach(function(select){select.selectedIndex=0;});
    });
    form.addEventListener('submit',function(event){
      event.preventDefault();
      var params=new URLSearchParams(new FormData(form));
      var selectedContext=form.querySelector('.shop-context-filter option:checked:not([value=""])');
      var target=form.dataset.contextTarget||(selectedContext?selectedContext.value:category.value);
      var query=params.toString();
      window.location.href=target+(query?'?'+query:'');
    });
  })();
  </script>
  <?php } ?>
  <div class="shop-pl-head">
    <h1><?php echo htmlspecialchars(isset($page_title) ? $page_title : $fallback_title, ENT_QUOTES, 'UTF-8'); ?></h1>
    <div class="sub">
      <?php echo number_format((int) (isset($total) ? $total : 0)); ?> products
      <?php if (!empty($source_counts)) {
          $bits = array();
          foreach ($source_counts as $src => $cnt) {
              if ((int) $cnt > 0) {
                  $bits[] = shop_source_label($src) . ': ' . number_format((int) $cnt);
              }
          }
          if ($bits) {
              echo ' · ' . htmlspecialchars(implode(' · ', $bits), ENT_QUOTES, 'UTF-8');
          }
      } ?>
    </div>
  </div>

  <?php if ($is_urban_bracelets) {
      $urban_multi_filters = isset($urban_multi_filters) ? $urban_multi_filters : array();
      // Metal Color swatch → CSS gradient, matching the reference page's
      // visual style. Falls back to a neutral grey for anything unmapped.
      $metal_swatch_css = array(
          'Yellow Gold'                  => 'linear-gradient(135deg,#EDDCAE 0%,#FFCF6766 50%,#EDDCAE 100%)',
          'White Gold'                   => 'linear-gradient(135deg,#E9EDEC 0%,#C1BEBDA1 50%,#E9EDEC 100%)',
          'Rose Gold'                    => 'linear-gradient(135deg,#f4c2c2 0%,#FF9C6766 50%,#ffaaaa 100%)',
          'Sterling Silver'               => 'linear-gradient(135deg,silver 0%,white 50%,silver 100%)',
          'Stainless Steel'               => 'linear-gradient(135deg,#c9cdd1 0%,#e9ebed 50%,#c9cdd1 100%)',
          'Multi-Tone Gold'               => 'linear-gradient(135deg,#EDDCAE 0%,#f4c2c2 33%,#E9EDEC 66%,#EDDCAE 100%)',
          'Rhodium Finish over Brass'     => 'linear-gradient(135deg,#d9d9d9 0%,#f3f3f3 50%,#d9d9d9 100%)',
          'Yellow Gold Finish over Brass' => 'linear-gradient(135deg,#C8AB6E 0%,#EBA54266 50%,#C8AB6E 100%)',
      );
      $default_swatch = 'linear-gradient(135deg,#cfcfcf 0%,#eaeaea 50%,#cfcfcf 100%)';
  ?>
  <div class="shop-pl-tools">
    <form class="shop-pl-search" method="get" action="<?php echo htmlspecialchars(site_url($base_path), ENT_QUOTES, 'UTF-8'); ?>">
    <?php if (!empty($listing_query['search_field'])) { ?><input type="hidden" name="search_field" value="<?php echo htmlspecialchars($listing_query['search_field'], ENT_QUOTES, 'UTF-8'); ?>"><?php } ?>
      <input type="text" name="q" id="shopSearchInput" value="<?php echo htmlspecialchars($q_search, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Search by SKU or name..." />
      <button type="submit">Search</button>
    </form>
    <button type="button" class="btn" data-bs-toggle="offcanvas" data-bs-target="#filterSidebar" style="border:1px solid rgba(13, 22, 39, 0.14);background:#fff;padding:10px 18px;font-size:13px;cursor:pointer;">FILTERS</button>
  </div>

  <?php
  $active_chips = array();
  if ($urban_filters['metal_color'] !== '') {
      $active_chips[] = 'Metal Color: ' . $urban_filters['metal_color'];
  }
  foreach ($urban_facet_labels as $fk => $flabel) {
      if (!empty($urban_multi_filters[$fk])) {
          $active_chips[] = $flabel . ': ' . implode(', ', $urban_multi_filters[$fk]);
      }
  }
  if (!empty($urban_filters['price'])) {
      $active_chips[] = 'Price: ' . $urban_filters['price'];
  }
  foreach ($urban_genders_sel as $g) {
      $active_chips[] = 'Gender: ' . $g;
  }
  if ($q_search !== '') {
      $active_chips[] = 'Search: "' . $q_search . '"';
  }
  ?>
  <?php if (!empty($active_chips)) { ?>
  <div class="shop-pl-active">
    <?php foreach ($active_chips as $chip) { ?>
      <span class="chip"><?php echo htmlspecialchars($chip, ENT_QUOTES, 'UTF-8'); ?></span>
    <?php } ?>
    <a class="clear" style="align-self:center;" href="<?php echo htmlspecialchars(site_url($base_path), ENT_QUOTES, 'UTF-8'); ?>">Clear all</a>
  </div>
  <?php } ?>

  <!-- FILTERS offcanvas — same layout/style as the diamonds/all-jewelry
       reference page's bracelet filter panel (Bootstrap 5 offcanvas +
       noUiSlider), content adapted to Urban Jewelry's real facets. -->
  <div class="offcanvas offcanvas-end w-40" tabindex="-1" id="filterSidebar" aria-labelledby="filterSidebarLabel">
    <div class="offcanvas-header border-bottom">
      <button type="button" class="btn" data-bs-dismiss="offcanvas" aria-label="Close">
        <svg width="28" height="26" viewBox="0 0 48 45" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect x="0.5" width="46.5789" height="45" rx="22.5" fill="white"/>
          <rect x="0.894737" y="0.394737" width="45.7895" height="44.2105" rx="22.1053" stroke="#104F81" stroke-opacity="0.11" stroke-width="0.789474"/>
          <path d="M33.6587 12.6316L13.9219 32.3684M13.9219 12.6316L33.6587 32.3684" stroke="#080908" stroke-width="2.36842" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </button>
      <h5 class="offcanvas-title mx-auto" id="filterSidebarLabel">FILTERS</h5>
      <span style="width: 1.5rem;"></span>
    </div>
    <div class="offcanvas-body px-4">

      <div class="mb-4">
        <label class="form-label fw-semibold">Custom Price</label>
        <div class="d-flex justify-content-between mb-3">
          <div class="w-45">
            <label class="form-label small">Min Price</label>
            <input type="text" class="form-control" id="uj-price-min" value="$0" readonly>
          </div>
          <div class="w-45">
            <label class="form-label small">Max Price</label>
            <input type="text" class="form-control" id="uj-price-max" value="$1000" readonly>
          </div>
        </div>
        <div id="uj-price-slider"></div>

        <div class="mt-4">
          <label class="form-label fw-semibold">Select From Range</label>
          <div class="row gy-3 text-dark">
            <?php $price_opts = isset($urban_filter_options['price']) ? $urban_filter_options['price'] : array();
            $price_selected = $urban_filters['price'];
            foreach ($price_opts as $i => $opt) {
                list($pmin, $pmax) = isset($urban_price_buckets_js[$opt]) ? $urban_price_buckets_js[$opt] : array(0, 1000);
            ?>
              <div class="col-md-4">
                <div class="form-check form-check-custom">
                  <input class="form-check-input uj-price-range" type="checkbox" id="ujPrice<?php echo $i; ?>"
                         data-bucket="<?php echo htmlspecialchars($opt, ENT_QUOTES, 'UTF-8'); ?>"
                         <?php echo ($price_selected === $opt) ? 'checked' : ''; ?>>
                  <label class="form-check-label" for="ujPrice<?php echo $i; ?>"><?php echo htmlspecialchars($opt, ENT_QUOTES, 'UTF-8'); ?></label>
                </div>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>

      <div class="mb-4 mt-5">
        <div class="col-md-12 mt-3">
          <label class="form-label fw-semibold">Metal Color</label>
        </div>
        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-3">
          <?php $metal_opts = isset($urban_filter_options['metal_color']) ? $urban_filter_options['metal_color'] : array();
          foreach ($metal_opts as $mi => $mopt) {
              $grad = isset($metal_swatch_css[$mopt]) ? $metal_swatch_css[$mopt] : $default_swatch;
              $checked = ($urban_filters['metal_color'] === $mopt);
          ?>
            <div class="col metal-item">
              <label class="text-center" style="cursor:pointer;">
                <input type="radio" name="uj_metal_color" value="<?php echo htmlspecialchars($mopt, ENT_QUOTES, 'UTF-8'); ?>" class="d-none" <?php echo $checked ? 'checked' : ''; ?> />
                <div class="rounded-circle uj-metal-option" style="width:40px;height:40px;background:<?php echo $grad; ?>;<?php echo $checked ? 'outline:2px solid #0D1627;outline-offset:2px;' : ''; ?>"></div>
                <div class="small mt-1"><?php echo htmlspecialchars($mopt, ENT_QUOTES, 'UTF-8'); ?></div>
              </label>
            </div>
          <?php } ?>
        </div>
      </div>

      <?php foreach ($urban_facet_labels as $fk => $flabel) {
          $opts = isset($urban_filter_options[$fk]) ? $urban_filter_options[$fk] : array();
          $selected_vals = isset($urban_multi_filters[$fk]) ? $urban_multi_filters[$fk] : array();
          if (empty($opts)) { continue; }
      ?>
        <div class="mb-4 mt-5 border-bottom pb-3">
          <div class="d-flex justify-content-between align-items-center">
            <label class="form-label fw-semibold"><?php echo htmlspecialchars($flabel, ENT_QUOTES, 'UTF-8'); ?></label>
            <button class="btn p-0 border-0 bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#ujFacet_<?php echo $fk; ?>">
              <i class="bi bi-chevron-down"></i>
            </button>
          </div>
          <div class="row gy-3 text-dark collapse show" id="ujFacet_<?php echo $fk; ?>">
            <?php foreach ($opts as $oi => $opt) {
                $cbid = 'uj_' . $fk . '_' . $oi;
            ?>
              <div class="col-md-4">
                <div class="form-check form-check-custom">
                  <input class="form-check-input uj-multi-facet" type="checkbox" id="<?php echo $cbid; ?>"
                         data-facet="<?php echo $fk; ?>" value="<?php echo htmlspecialchars($opt, ENT_QUOTES, 'UTF-8'); ?>"
                         <?php echo in_array($opt, $selected_vals, true) ? 'checked' : ''; ?>>
                  <label class="form-check-label" for="<?php echo $cbid; ?>"><?php echo htmlspecialchars($opt, ENT_QUOTES, 'UTF-8'); ?></label>
                </div>
              </div>
            <?php } ?>
          </div>
        </div>
      <?php } ?>

      <div class="mb-4 mt-5 border-bottom pb-3">
        <label class="form-label fw-semibold">Gender</label>
        <div class="row gy-3 text-dark">
          <?php $gender_opts = isset($urban_filter_options['gender']) ? $urban_filter_options['gender'] : array();
          foreach ($gender_opts as $gi => $gopt) { ?>
            <div class="col-md-4">
              <div class="form-check form-check-custom">
                <input class="form-check-input uj-multi-facet" type="checkbox" id="uj_gender_<?php echo $gi; ?>"
                       data-facet="gender" value="<?php echo htmlspecialchars($gopt, ENT_QUOTES, 'UTF-8'); ?>"
                       <?php echo in_array($gopt, $urban_genders_sel, true) ? 'checked' : ''; ?>>
                <label class="form-check-label" for="uj_gender_<?php echo $gi; ?>"><?php echo htmlspecialchars($gopt, ENT_QUOTES, 'UTF-8'); ?></label>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>

      <div class="mt-5">
        <div class="row">
          <div class="col-md-6">
            <a class="btn btn-light px-4 py-3 col-md-12" href="<?php echo htmlspecialchars(site_url($base_path), ENT_QUOTES, 'UTF-8'); ?>">Clear Filters</a>
          </div>
          <div class="col-md-6">
            <button type="button" class="btn btn-primary bg-light px-3 py-3 col-md-12 border border-1 border-dark text-dark" id="ujApplyFilters">Apply Filters</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
  document.addEventListener('DOMContentLoaded', function () {
    var slider = document.getElementById('uj-price-slider');
    var minInput = document.getElementById('uj-price-min');
    var maxInput = document.getElementById('uj-price-max');
    var priceChecks = document.querySelectorAll('.uj-price-range');
    var priceBucketRanges = <?php echo json_encode($urban_price_buckets_js); ?>;

    if (slider && typeof noUiSlider !== 'undefined') {
      var startMin = 0, startMax = 1000;
      priceChecks.forEach(function (cb) {
        if (cb.checked && priceBucketRanges[cb.dataset.bucket]) {
          startMin = priceBucketRanges[cb.dataset.bucket][0];
          startMax = priceBucketRanges[cb.dataset.bucket][1];
        }
      });
      noUiSlider.create(slider, {
        start: [startMin, startMax],
        connect: true,
        range: { min: 0, max: 1000 },
        step: 10,
        behaviour: 'tap-drag',
        tooltips: false
      });
      slider.noUiSlider.on('update', function (values) {
        minInput.value = '$' + Math.round(values[0]).toLocaleString();
        maxInput.value = '$' + Math.round(values[1]).toLocaleString();
      });
      priceChecks.forEach(function (cb) {
        cb.addEventListener('change', function () {
          if (this.checked) {
            priceChecks.forEach(function (other) { if (other !== cb) other.checked = false; });
            var r = priceBucketRanges[this.dataset.bucket];
            if (r) { slider.noUiSlider.set(r); }
          }
        });
      });
    }

    document.querySelectorAll('input[name="uj_metal_color"]').forEach(function (input) {
      input.addEventListener('change', function () {
        document.querySelectorAll('.uj-metal-option').forEach(function (el) {
          el.style.outline = '';
        });
        if (this.checked) {
          this.nextElementSibling.style.outline = '2px solid #0D1627';
          this.nextElementSibling.style.outlineOffset = '2px';
        }
      });
    });

    document.getElementById('ujApplyFilters').addEventListener('click', function () {
      var params = new URLSearchParams();

      var q = document.getElementById('shopSearchInput');
      if (q && q.value.trim() !== '') { params.set('q', q.value.trim()); }

      var metal = document.querySelector('input[name="uj_metal_color"]:checked');
      if (metal) { params.set('metal_color', metal.value); }

      var checkedPrice = document.querySelector('.uj-price-range:checked');
      if (checkedPrice) { params.set('price', checkedPrice.dataset.bucket); }

      document.querySelectorAll('.uj-multi-facet:checked').forEach(function (cb) {
        params.append(cb.dataset.facet + '[]', cb.value);
      });

      window.location.href = '<?php echo site_url($base_path); ?>' + '?' + params.toString();
    });
  });
  </script>
  <?php } ?>

  <?php if (!empty($show_sql) && !empty($debug_sql)) { ?>
  <div class="shop-sql-debug">
    <h3>SQL debug (show_sql=yes)</h3>
    <?php foreach ($debug_sql as $i => $row) { ?>
      <div class="sql-item">
        <div class="sql-meta">#<?php echo (int) ($i + 1); ?> · <?php echo htmlspecialchars($row['type'], ENT_QUOTES, 'UTF-8'); ?> · <?php echo htmlspecialchars($row['table'], ENT_QUOTES, 'UTF-8'); ?></div>
        <pre><?php echo htmlspecialchars($row['sql'], ENT_QUOTES, 'UTF-8'); ?></pre>
      </div>
    <?php } ?>
  </div>
  <?php } ?>

  <?php if (!empty($products)) { ?>
  <ul class="shop-pl-grid" id="shopPlGrid">
    <?php include APPPATH . 'views/shop/product_cards.php'; ?>
  </ul>
  <?php } else { ?>
    <div class="shop-empty">No products matched this filter.</div>
  <?php } ?>

  <script>
  (function () {
    var grid = document.getElementById('shopPlGrid');
    if (!grid) { return; }

    grid.addEventListener('click', function (e) {
      var closeBtn = e.target.closest('.sr-overlay-close');
      if (closeBtn) {
        var closeOverlay = closeBtn.closest('.sr-card__overlay');
        if (closeOverlay) { closeOverlay.classList.add('force-hidden'); }
        return;
      }

      var detailsBtn = e.target.closest('.sr-overlay-details__toggle');
      if (detailsBtn) {
        var details = detailsBtn.closest('.sr-overlay-details');
        var overlay = detailsBtn.closest('.sr-card__overlay');
        var body = document.getElementById(detailsBtn.getAttribute('aria-controls'));
        if (!body) { return; }
        var opening = body.hidden;
        body.hidden = !opening;
        detailsBtn.setAttribute('aria-expanded', opening ? 'true' : 'false');
        if (opening && details && overlay) {
          window.requestAnimationFrame(function () {
            overlay.scrollTo({ top: Math.max(0, details.offsetTop - 8), behavior: 'smooth' });
          });
        }
      }
    });

    grid.addEventListener('mouseleave', function (e) {
      var card = e.target.matches && e.target.matches('.sr-card--hoverable') ? e.target : null;
      if (card) {
        var overlay = card.querySelector('.sr-card__overlay');
        if (overlay) {
          overlay.classList.remove('force-hidden');
          overlay.scrollTop = 0;
        }
        card.querySelectorAll('video').forEach(function (video) { video.pause(); });
      }
    }, true);

    grid.addEventListener('mouseover', function (e) {
      var card = e.target.closest ? e.target.closest('.sr-card--hoverable') : null;
      if (!card) { return; }
      var video = card.querySelector('.sr-card__overlay video');
      if (video) {
        var play = video.play();
        if (play && play.catch) { play.catch(function () {}); }
      }
    });
  })();
  </script>

  <?php if ($total_pages > 1) { ?>
  <nav class="shop-pagination" aria-label="Shop pagination">
    <?php if ($curr > 1) { ?>
      <a href="<?php echo htmlspecialchars($page_url($curr - 1), ENT_QUOTES, 'UTF-8'); ?>">Prev</a>
    <?php } else { ?>
      <span class="disabled">Prev</span>
    <?php } ?>

    <?php
    $window = 2;
    $start = max(1, $curr - $window);
    $end = min($total_pages, $curr + $window);
    if ($start > 1) {
        echo '<a href="' . htmlspecialchars($page_url(1), ENT_QUOTES, 'UTF-8') . '">1</a>';
        if ($start > 2) {
            echo '<span class="disabled">…</span>';
        }
    }
    for ($i = $start; $i <= $end; $i++) {
        if ($i === $curr) {
            echo '<span class="active">' . $i . '</span>';
        } else {
            echo '<a href="' . htmlspecialchars($page_url($i), ENT_QUOTES, 'UTF-8') . '">' . $i . '</a>';
        }
    }
    if ($end < $total_pages) {
        if ($end < $total_pages - 1) {
            echo '<span class="disabled">…</span>';
        }
        echo '<a href="' . htmlspecialchars($page_url($total_pages), ENT_QUOTES, 'UTF-8') . '">' . $total_pages . '</a>';
    }
    ?>

    <?php if ($curr < $total_pages) { ?>
      <a href="<?php echo htmlspecialchars($page_url($curr + 1), ENT_QUOTES, 'UTF-8'); ?>">Next</a>
    <?php } else { ?>
      <span class="disabled">Next</span>
    <?php } ?>
  </nav>
  <?php } ?>
</div>
