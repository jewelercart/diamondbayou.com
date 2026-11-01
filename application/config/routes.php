<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES 
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/

$route['default_controller']	= "diamonds/index_new_view";
$route['sitemap\.xml'] = 'sitemapxml/index';
$route['diamonds/diamonddetailsajax/(:any)/tothreestone/(:any)'] = 'diamondslist/diamonddetailsajax/$1/tothreestone/$2';
$route['diamonds/diamonddetailsajax/(:any)/addpendantsetings/(:any)'] = 'diamondslist/diamonddetailsajax/$1/addpendantsetings/$2';
$route['diamonds/tothrestone/(:any)/tothreestone/(:any)'] = 'diamondslist/tothrestone/$1/tothreestone/$2';
$route['diamonds/getsidestoneresult/(:any)/(:any)/(:any)/tothreestone'] = 'diamondslist/getsidestoneresult/$1/$2/$3/tothreestone';
$route['diamonds/sidestonedetailsajax/(:any)/(:any)/tothreestone/(:any)/(:any)'] = 'diamondslist/sidestonedetailsajax/$1/$2/tothreestone/$3/$4';
$route['about'] = "diamonds/about";
$route['test.html']	= "diamonds/test";
$route['test.html']	= "diamonds/copy";
$route['scaffolding_trigger']	= "";
$route['pagination/(:any']		= "pagination";
$route['404_override']			= 'page_404';
$route['women']					= "collections/women";
$route['men']					= "collections/men";
$route['weddings']				= "collections/weddings";

$route['page/(:any)'] = "Content_pages/dynamicPage/$1";


$route['collections/wedding-bands']		= "collections/wedding_bands";
$route['collections/featured-jewels']	= "collections/featured_jewels";
$route['collections/diamond-earring']	= "collections/diamond_earring";
$route['collections/bracelets']			= "collections/bracelets";
$route['collections/necklaces']			= "collections/necklaces";
$route['collections/pendants']			= "collections/pendants";
$route['collections/pearls']			= "collections/pearls";
$route['collections/gemstones']			= "collections/gemstones";
$route['collections/mens-rings']		= "collections/mens_rings";
$route['collections/mens-bracelets']	= "collections/mens_bracelets";
$route['collections/mens-studs']		= "collections/mens_studs";
$route['collections/mens-chains']		= "collections/mens_chains";
$route['collections/cufflinks']			= "collections/cufflinks";
$route['collections/engagement-rings']	= "collections/engagement_rings";
$route['collections/bands-for-him']		= "collections/bands_for_him";
$route['pages/newsletter']				= "site/page/education-guidance";
$route['pages/the-moijey-philosophy']	= "site/page/education-guidance";
$route['pages/on-the-red-carpet']		= "site/page/education-guidance";
$route['pages/in-the-news']				= "site/page/education-guidance";
$route['pages/how-do-you-say-moijey']	= "site/page/education-guidance";
$route['pages/news']					= "site/page/education-guidance";
$route['pages/pick-bling']				= "site/pick_bling";
$route['pages/pick-cause']				= "site/pick_cause";
$route['pages/purchase-help']			= "site/purchase_help";
$route['carrolls-collections']			= "category_list/carrolls_collections";
$route['create-diamonds-rings']			= "category_list/create_diamonds_rings";
$route['diamonds-rings']				= "category_list/diamonds_rings";
$route['estate-rings']					= "category_list/estate_rings";
$route['fine-jewelry']					= "category_list/fine_jewelry";
$route['baby-items']					= "category_list/baby_items";
$route['bridal-rings']					= "category_list/bridal_rings";
$route['gift-items']					= "category_list/gift_items";
$route['about-items']					= "category_list/about_items";
$route['item-details']					= "category_list/item_details";
$route['site-map']						= "content_pages/site_map";
$route['about-carolls']					= "content_pages/about_carolls";
$route['jewelry']						= "content_pages/jewelry";
$route['find-your-right-size']			= "content_pages/find_your_right_size";
$route['watches']						= "content_pages/watches";
$route['payment-billing']				= "content_pages/media_partners";
$route['custom-jewelry']                 = 'custom_quote/landing';
$route['design-your-dream-piece']        = 'custom_quote/index';
$route['design-your-dream-piece/submit'] = 'custom_quote/submit';
$route['giving-back']                 = 'giving_back/page1';
$route['giving-back/impact']          = 'giving_back/page2';
$route['giving-back/pick-your-stand'] = 'giving_back/page3';
$route['bling-for-a-cause']           = 'giving_back/page1';
$route['history']						= "content_pages/history";
$route['privacy-cookies']				= "content_pages/privacy_cookies";
$route['terms-and-conditions']			= "content_pages/terms_and_conditions";
$route['faqs']							= "content_pages/faqs";
$route['shipping-services']				= "content_pages/shipping_services";
$route['return-and-exchanges']			= "content_pages/return_and_exchanges";
$route['promotions']					= "content_pages/association";
$route['affiliations']					= "content_pages/affiliations";
$route['blog']							= "content_pages/blog";
$route['events']						= "content_pages/events";
$route['services']						= "content_pages/services";
$route['holiday_gifts']					= "content_pages/landingpage";
$route['addtocart']						= "shoppingbasket/mybasket";
$route['addtocart2']					= "shoppingbasket/mybasket2";
$route['checkout']						= "shoppingbasket/orderinformation";
$route['checkout2']						= "shoppingbasket/orderinformation2";
$route['wishlist']						= "account/account_wishlist";
$route['wishlist/(:any)/(:any)']		= "account/account_wishlist/$1/$2";
$route['registration']					= "account/register";
$route['diamondsandcheese']				= "content_pages/diamondsandcheese";
$route['blackfriday']					= "content_pages/blackfriday";
$route['thanksgivingspromotion']		= "content_pages/thanksgivingspromotion";
$route['subscribe']						= "site/page/newsletter";
$route['search']						= "shop/index/search";
$route['ref/:any']						= 'Affiliate/affiliatepage';
$route['admin/affiliate-tracking'] = 'admin/affiliate_tracking';
$route['admin/affiliate-tracking/(:num)'] = 'admin/affiliate_tracking/$1';
$route['loose-diamonds.html']			= "Coverpage/loose_diamonds";
$route['engagement-ring.html']			= "Coverpage/engagement_ring";
$route['wedding-rings.html']			= "Coverpage/wedding_rings";
$route['fine-jewelry.html']				= "Coverpage/fine_jewelry";
$route['learn.html']					= "Coverpage/learn";
$route['faq.html']						= "Coverpage/faq";
$route['about-us.html']					= "Coverpage/about_us";
$route['about']						= "Coverpage/about_us";
$route['coverpage.html']				= "Coverpage/home_cover";
$route['home_cover']				    = "Coverpage/home_cover";

$route['diamonds/natural-diamonds-search'] = 'diamonds/natural_diamonds_search';
$route['diamonds/natural-diamonds-search/(:any)'] = 'diamonds/natural_diamonds_search/$1';
$route['diamond/fetch_natural_diamonds'] = 'diamonds/fetch_natural_diamonds';
$route['diamond/filter_by_shape'] = 'diamonds/filter_by_shape';
$route['diamond/filter_by_price'] = 'diamonds/filter_by_price';
$route['diamond/filter_by_carat'] = 'diamonds/filter_by_carat';
$route['diamond/filter_by_color'] = 'diamonds/filter_by_color';
$route['diamond/filter_by_clarity'] = 'diamonds/filter_by_clarity';
$route['diamond/filter_by_cut'] = 'diamonds/filter_by_cut';
$route['diamond/filter'] = 'diamonds/filter';


$route['collections/women-wedding-ring-gallery']	= "collections/women_wedding_ring_gallery";
$route['collections/engagement-ring-under-2-000']	= "collections/engagement_ring_under_2_000";
$route['custom-jewelry-design-for-customers']		= "content_pages/custom_jewelry_design_for_customers";
$route['custom-jewelry-design-for-business']		= "content_pages/custom_jewelry_design_for_business";
$route['four-cs-of-gemstones-and-diamonds']			= "content_pages/four_cs_of_gemstones_and_diamonds";
$route['china-giftware-and-crystal-design-and-customization']	= "content_pages/china_giftware_and_crystal_design_and_customization";
$route['translate_uri_dashes'] = TRUE;

$route['jewelleries/detail/(:num)'] = 'jewelleriesController/detail/$1';
$route['jewelleries/detail-oval/(:num)'] = 'jewelleriesController/detail_oval/$1';

$route['change-country']				= "Country/change_country";

$route['diamonds/grab-it-fast']	= "diamonds/grab_it_fast";
$route['testimonials']	= "Testimonials/testimonials";

/* Mega-menu shop URLs
 * /shop/rings
 * /shop/rings/style/solitaire
 * /shop/rings/shape/round
 */
$route['shop'] = 'shop/index';
$route['affiliate/manufacturer/(:any)'] = 'shop/manufacturer_catalog/$1';
$route['affiliate/subscription/webhook'] = 'affiliate_subscription/webhook';
$route['affiliate/subscription/checkout'] = 'affiliate_subscription/checkout';
$route['affiliate/subscription/checkout/(:num)'] = 'affiliate_subscription/checkout/$1';
$route['affiliate/subscription/success'] = 'affiliate_subscription/success';
$route['affiliate/subscription/portal'] = 'affiliate_subscription/portal';
$route['affiliate/subscription/domain'] = 'affiliate_subscription/domain';
$route['affiliate/subscription'] = 'affiliate_subscription/index';
$route['affiliate/(:num)'] = 'affiliate_store/index/$1';
$route['affiliate/manufacturer-results'] = 'shop/manufacturer_results';
$route['lab-grown-diamond-rings'] = 'shop/landing_catalog/lab-grown-diamond-rings';
$route['bezel-engagement-ring'] = 'shop/landing_catalog/bezel-engagement-ring';
$route['franco-chains'] = 'shop/landing_catalog/franco-chains';
$route['diamond-bracelet'] = 'shop/landing_catalog/diamond-bracelet';
$route['lab-grown-engagement-rings'] = 'shop/landing_catalog/lab-grown-engagement-rings';
// Must come before the generic 3-segment catch-all below, which would
// otherwise swallow this as shop/index('product_details', $source, $id).
$route['shop/product_details/(:any)/(:any)'] = 'shop/product_details/$1/$2';
// Same reason: the Urban Jewelry "View More Details" link
// (shop/urban_jewelry_details/{id}) must be routed to its own method before
// the catch-alls below swallow it as shop/index('urban_jewelry_details', $id),
// which renders the empty "category not wired yet" debug page.
$route['shop/urban_jewelry_details/(:any)'] = 'shop/urban_jewelry_details/$1';
// Most-specific routes MUST come first. CodeIgniter's (:any) token also
// consumes slashes, so placing shop/(:any) first swallowed every filtered
// mega-menu URL into the one-argument route.
$route['shop/(:any)/(:any)/(:any)'] = 'shop/index/$1/$2/$3';
// 2-segment form (category/filter_type, no value) - needed for menu links
// like "Colored Diamonds" that show the whole filter_type bucket unfiltered
// (e.g. shop/diamonds/color). Without this rule CI's default routing tried
// to call Shop::diamonds() as a method, which doesn't exist -> 404 -> site
// fell back to rendering the homepage instead of the category listing.
$route['shop/(:any)/(:any)'] = 'shop/index/$1/$2';
$route['shop/(:any)'] = 'shop/index/$1';

// FOR TESTIMONIALS
$route['admin/testimonials/listing']	= "Admin_testimonials/listing";
