//Jairosolutions - Added and modified by Fritz from previous implementation

var imgPreLoad = new Image();
//imgPreLoad.src = '../images/img-wait.gif';
imgPreLoad.src = '/media/img-wait.gif';

jQuery.noConflict(); // causes conflicts if there are no conflicts
jQuery(document).ready(function() {
    //Popups.initialize();
    //HoverPopups.initialize(); //added by Mahipal on 25-Jan-2012
	//Paging.initialize('paging_1');
});

var Popups =
{
    initialize: function() {
        jQuery("div.category-list-product-picture").hover(
		function(event) {
			// hide all popups first (just in case they were still visible)
		    jQuery(".category-list-product-picture-large").hide();

		    var popupContainer = jQuery(this).children(".category-list-product-picture-large");
		    popupContainer.hide();
		    var productId = this.id.substr(("product-picture-").length);
			
			//alert("itemId=>"+productId);
			//jQuery("#product_additional_data_"+productId).html("11111111111111");
			getProductAdditionalData(productId);
			
			// check first the popup contents was already created
		    if (popupContainer.find('img').length == 0)
			{
		        var childNode = this.childNodes[1];
		        var prgID = popupContainer.children(".popup-progress")[0].id;
				insertPopupImage(popupContainer, prgID, productId);
		    }

		    // hide all popups first (just in case they were still visible)
		    jQuery(".category-list-product-picture-large").hide();
			
		    popupContainer.css({ "position": "absolute" }).fadeIn("fast");
			//popupContainer.css({"position" : "absolute"}).fadeIn("slow");
		},
		function(event) {
		    jQuery(this).children(".category-list-product-picture-large").hide();
		}
	);

        jQuery("div.category-list-product-picture").mousemove(
		function(event) {
			var popupContainer = jQuery(this).children(".category-list-product-picture-large");

		    // JAIROSOLUTIONS: reposition the popup control			
		    // Date: 2008.08.01
		    // Author: Dealdiane Din

		    // --------- CODE START ----------------                                    
		    var pos = getXY(event, this.childNodes[1]);
		    popupContainer.css({ "top": pos.Y, "left": pos.X });
		    // --------- CODE END ----------------
		}
	);


		function getXY(event, baseElement)
		{
			var browserHeight = document.documentElement.clientHeight;
            var browserWidth = document.documentElement.clientWidth;
            var scrollTop = document.documentElement.scrollTop | document.body.scrollTop;

            // var srcElement = event.target ? event.target : event.srcElement;
            var top = event.pageY;
            var left = event.pageX;

            // get the location where most part of the image can be displayed if not all
            top = (((browserHeight / 2) - 100) + scrollTop - 320) + 'px';

           
			
            if (event.clientX > (browserWidth / 2))
			{
				left = left - (1050-(1366-parseInt(screen.width))/2);
				//left = left - 300;
			}
            else
			{
				left = left - (380-(1366-parseInt(screen.width))/2) + 35;
				//left = left - 580;
			}		
			return { X: left, Y: top };
        }
        
        function insertPopupImage(popupContainer, progressID, pID)
		{
            //alert("popupContainer=>"+popupContainer+" progressID=>"+progressID+" pID=>"+pID);
			if (!window.adjustPosition)
			{
                window.adjustPosition = function(e)
				{
                    var y = e.offsetHeight;
                    if (y < 400)
					{
                        e.style.position = 'relative';
                        e.style.top = (e.parentNode.offsetHeight / 2) - (y / 2) + 'px';
                    }
                }
            }
            popupContainer.html(popupContainer.html() +'');
        }
    }
}

var Paging =
{
    initialize: function(dropDownId) {
        if (Paging.DropDown) return;

        Paging.DropDown = jQuery('#' + dropDownId);
        Paging.DropDown.change(Paging.moveTo);
    },
    moveTo: function() {
        window.location.href = Paging.DropDown.children('option:selected').val();
    }
}

function showQuickView(productId)
{
	//alert("productId=>"+productId);
	//var quickViewId = "quickview"+productId;
	//document.getElementById(quickViewId).style.display = "block";
	
	var quickViewDivId = "box-detail-over-"+productId;
	document.getElementById(quickViewDivId).style.display = "block";
	
	//fill product additional data DIV
	var additionalDivContainer = "#product_additional_data_"+productId;
	getProductAdditionalData(productId, additionalDivContainer);
}

function showQuickViewWatches(productId)
{
	//alert("productId=>"+productId);
	//var quickViewId = "quickview"+productId;
	//document.getElementById(quickViewId).style.display = "block";
	
	var quickViewDivId = "box-detail-over-"+productId;
	document.getElementById(quickViewDivId).style.display = "block";
	
	//fill product additional data DIV
	var additionalDivContainer = "#product_additional_data_"+productId;
	getProductAdditionalDataWatches(productId, additionalDivContainer);
}

function hideQuickView(productId)
{
	//var quickViewId = "quickview"+productId;
	//document.getElementById(quickViewId).style.display = "none";
	
	var quickViewDivId = "box-detail-over-"+productId;
	document.getElementById(quickViewDivId).style.display = "none";
}

function getProductAdditionalDataWatches(productId, additionalDivContainer)
{
	var divInnerHTML = jQuery(additionalDivContainer).html();
        var listclass = jQuery('#liting_class').val();
        var clasname = ( listclass != '' ? listclass : 'testengagementrings' );
	//alert("divInnerHTML=="+divInnerHTML);return false;
	//check if already loaded data from DB using AJAX
//	if(divInnerHTML=="Product additional data goes here" || divInnerHTML=="")
//	{
		jQuery(additionalDivContainer).html("<div class='product_additional_data set_loader_img'><img src='"+base_link+"demo_retail/retaildemo_img/loader.gif' width='32' height='32' /></div>");
		var url = base_link + clasname + "/listingdetail_watches/"+productId;
		
		if(productId!="")
		{
                    
			jQuery.ajax({
			   type: "POST",
			   url: url,
			   data: "productId="+productId+"&rand="+Math.random(),
			   success: function(msg)
			   {
					//jQuery("#product_additional_data_"+productId).css("visibility","hidden");
					jQuery(additionalDivContainer).html(msg);
			   }
			 });
		}
	//}	
}



function getProductAdditionalData(productId, additionalDivContainer)
{
	var divInnerHTML = jQuery(additionalDivContainer).html();
        var listclass = jQuery('#liting_class').val();
        var clasname = ( listclass != '' ? listclass : 'testengagementrings' );
	//alert("divInnerHTML=="+divInnerHTML);return false;
	//check if already loaded data from DB using AJAX
//	if(divInnerHTML=="Product additional data goes here" || divInnerHTML=="")
//	{
		jQuery(additionalDivContainer).html("<div class='product_additional_data set_loader_img'><img src='"+base_link+"demo_retail/retaildemo_img/loader.gif' width='32' height='32' /></div>");
		var url = base_link + clasname + "/listingdetail/"+productId;
		
		if(productId!="")
		{
                    
			jQuery.ajax({
			   type: "POST",
			   url: url,
			   data: "productId="+productId+"&rand="+Math.random(),
			   success: function(msg)
			   {
					//jQuery("#product_additional_data_"+productId).css("visibility","hidden");
					jQuery(additionalDivContainer).html(msg);
			   }
			 });
		}
	//}	
}

/**************************************** QuickView script for TopSeller *******************/
function showTopQuickView(productId)
{
	var quickViewId = "top-quickview"+productId;
	document.getElementById(quickViewId).style.display = "block";
	
	var quickViewDivId = "top-box-detail-over-"+productId;
	document.getElementById(quickViewDivId).style.display = "block";
	
	//fill product additional data DIV
	var additionalDivContainer = "#top-product_additional_data_"+productId;
	getProductAdditionalData(productId, additionalDivContainer);
}

function hideTopQuickView(productId)
{
	var quickViewId = "top-quickview"+productId;
	document.getElementById(quickViewId).style.display = "none";
	
	var quickViewDivId = "top-box-detail-over-"+productId;
	document.getElementById(quickViewDivId).style.display = "none";
}

/**************************************** Script for catalog search result *******************/

function getSearchTopSeller(additionalDivContainer)
{
	var curWinUrl	= window.location.href;
	var queryStr	= curWinUrl.split("?");
	var queryString	= queryStr[1];
	
	var additionalDivContainer = "#"+additionalDivContainer;
	var divInnerHTML = jQuery(additionalDivContainer).html();
	var url = "/catalogsearch/result/searchtopseller/";
	
	jQuery(additionalDivContainer).html("<div class='product_additional_data' style='text-align:center;'><img src='/js/ecommerceteam/loadinfo.gif'></div>");
	
	if(queryString!="")
	{
		jQuery.ajax({
		   type: "GET",
		   url: url,
		   //data: queryString+"&rand="+Math.random(),
		   data: queryString,
		   success: function(msg)
		   {
				//jQuery("#product_additional_data_"+productId).css("visibility","hidden");
				jQuery(additionalDivContainer).html(msg);
		   }
		 });
	}	
}

function getSearchShoppingOptions(additionalDivContainer)
{
	var curWinUrl	= window.location.href;
	var queryStr	= curWinUrl.split("?");
	var queryString	= queryStr[1];
	
	var additionalDivContainer = "#"+additionalDivContainer;
	var divInnerHTML = jQuery(additionalDivContainer).html();
	var url = "/catalogsearch/result/shoppingoptions/?"+queryString;
	
	jQuery(additionalDivContainer).html("<div class='product_additional_data' style='text-align:center;'><img src='/js/ecommerceteam/loadinfo.gif'></div>");
	//alert("queryString=>"+queryString);
	if(queryString!="")
	{
		jQuery.ajax({
		   type: "POST",
		   url: url,
		   //data: queryString+"&rand="+Math.random(),
		   data: "queryString="+escape(queryString),
		   success: function(msg)
		   {
				jQuery(additionalDivContainer).html(msg);
		   }
		 });
	}	
}

function admin_executeProductFeed(baseUrl)
{
	if(confirm("Are you sure to perform this action?"))
	{
		jQuery("#download_button_txt").hide();
		jQuery("#feed_text_response").show();
		
		jQuery("#feed_text_response").html("<img src='/js/ecommerceteam/loadinfo.gif'> Please wait......!");
		
		if(baseUrl=="http://www.itshot.com/")
		{
			var url = "http://23.23.236.138/feeds/itshot2.php";
		}
		else
		{	
			var url = baseUrl+"feeds/itshot2.php";
		}
		
		if(url!="")
		{
			jQuery.ajax({
			   type: "POST",
			   url: url,
			   crossDomain: true,
			   data: "ajax=1&rand="+Math.random(),		   
			   success: function(msg)
			   {
					jQuery("#download_button_txt").show();
					jQuery("#feed_text_response").html(msg);
			   },
			   error: function (msg)
			   {
				  alert('Error occured');
			   }
			 });
		}
	}	
}

function admin_executeSitemapFeed(baseUrl)
{
	if(confirm("Are you sure to perform this action?"))
	{
		jQuery("#download_button_sitemap").hide();
		jQuery("#feed_sitemap_response").show();	
		jQuery("#feed_sitemap_response").html("<img src='/js/ecommerceteam/loadinfo.gif'> Please wait......!");
		
		//var url = "http://107.21.218.234/feeds/generate_sitemap.php";
		if(baseUrl=="http://www.itshot.com/")
		{
			var url = "http://23.23.236.138/feeds/generate_sitemap.php";
		}
		else
		{	
			var url = baseUrl+"feeds/generate_sitemap.php";
		}
		if(url!="")
		{
			
				jQuery.ajax({
				   type: "POST",
				   url: url,
				   crossDomain: true,
				   data: "ajax=1&rand="+Math.random(),		   
				   success: function(msg)
				   {
						jQuery("#download_button_sitemap").show();
						jQuery("#feed_sitemap_response").html(msg);
				   },
				   error: function (msg)
				   {
					  alert('Error occured');
				   }
				 });
		}
	}	
}

function admin_executeSwiProductImport(baseUrl)
{
	if(confirm("Are you sure to perform this action?"))
	{
		jQuery("#import_button_swi").hide();
		jQuery("#import_swi_response").show();	
		jQuery("#import_swi_response").html("<img src='/js/ecommerceteam/loadinfo.gif'> Please wait......!");
		
		//var url = "http://107.21.218.234/feeds/import-swi-products.php";
		if(baseUrl=="http://www.itshot.com/")
		{
			var url = "http://23.23.236.138/feeds/import-swi-products.php";
		}
		else
		{	
			var url = baseUrl+"feeds/import-swi-products.php";
		}
		if(url!="")
		{
			jQuery.ajax({
			   type: "POST",
			   url: url,
			   crossDomain: true,
			   data: "ajax=1&rand="+Math.random(),		   
			   success: function(msg)
			   {
					jQuery("#import_button_swi").show();
					jQuery("#import_swi_response").html(msg);
			   },
			   error: function (msg)
			   {
				  alert('Error occured');
			   }
			 });
		}
	}	
}

function admin_executeClearCache(baseUrl, flush)
{
	if(confirm("Are you sure to perform this action?"))
	{
		//jQuery("#import_button_swi").hide();
		jQuery("#flush_home_cache_response").show();	
		jQuery("#flush_home_cache").html("<img src='/js/ecommerceteam/loadinfo.gif'> Please wait......!");
		
		if(baseUrl=="http://www.itshot.com/")
		{
			var url = "http://23.23.236.138/feeds/clear-cache.php";
		}
		else
		{	
			var url = baseUrl+"feeds/clear-cache.php";
		}	
		//var url = "http://107.21.218.234/feeds/clear-cache.php";
		if(url!="")
		{
			jQuery.ajax({
			   type: "POST",
			   url: url,
			   crossDomain: true,
			   data: "ajax=1&flush="+flush+"&rand="+Math.random(),
			   success: function(msg)
			   {
					//jQuery("#import_button_swi").show();
					jQuery("#flush_home_cache").html(msg);
			   },
			   error: function (msg)
			   {
				  alert('Error occured');
			   }
			 });
		}
	}	
}

function admin_generateNavigationCache(baseUrl)
{
	if(confirm("Are you sure to perform this action?"))
	{
		jQuery("#generate_navigation_cache").show();	
		jQuery("#generate_navigation_cache_response").html("<img src='/js/ecommerceteam/loadinfo.gif'> Please wait......!");
		
		//var url = "http://107.21.218.234/feeds/generate-navigation.php";
		if(baseUrl=="http://www.itshot.com/")
		{
			var url = "http://23.23.236.138/feeds/generate-navigation.php";
		}
		else
		{	
			var url = baseUrl+"feeds/generate-navigation.php";
		}
		if(url!="")
		{
			jQuery.ajax({
			   type: "POST",
			   url: url,
			   crossDomain: true,
			   data: "ajax=1&rand="+Math.random(),
			   success: function(msg)
			   {
					jQuery("#generate_navigation_cache_response").html(msg);
			   },
			   error: function (msg)
			   {
				  alert('Error occured');
			   }
			 });
		}
	}	
}

function admin_updateProductVideoImages(baseUrl)
{
	if(confirm("Are you sure to perform this action?"))
	{
		jQuery("#update_product_video").show();	
		jQuery("#update_product_video_response").html("<img src='/js/ecommerceteam/loadinfo.gif'> Please wait......!");
		
		//var url = "http://23.23.236.138/db/update_product_video_images.php";	
		if(baseUrl=="http://www.itshot.com/")
		{
			var url = "http://23.23.236.138/db/update_product_video_images.php";
		}
		else
		{	
			var url = baseUrl+"db/update_product_video_images.php";
		}
		if(url!="")
		{
			jQuery.ajax({
			   type: "POST",
			   url: url,
			   crossDomain: true,
			   data: "ajax=1&rand="+Math.random(),
			   success: function(msg)
			   {
					jQuery("#update_product_video_response").html(msg);
			   },
			   error: function (msg)
			   {
				  alert('Error occured');
			   }
			 });
		}
	}	
}

/* -----------------Added by Ankush on 04 nov 2015--------------------------   */

function admin_disableRedirectProductItem(baseUrl)
{
	if(confirm("Are you sure to perform this action?"))
	{
		jQuery("#disable_redirect_product_item").show();	
		jQuery("#disable_redirect_product_item_response").html("<img src='/js/ecommerceteam/loadinfo.gif'> Please wait......!");
		
		//var url = "http://23.23.236.138/db/update_product_video_images.php";	
		if(baseUrl=="http://www.itshot.com/")
		{
			var url = "http://23.23.236.138/feeds/disable-items-redirect/update_product_disable_redirect_status.php";
		}
		else
		{	
			var url = baseUrl+"feeds/disable-items-redirect/update_product_disable_redirect_status.php";
		}
		if(url!="")
		{
			jQuery.ajax({
			   type: "POST",
			   url: url,
			   crossDomain: true,
			   data: "ajax=1&rand="+Math.random(),
			   success: function(msg)
			   {     //alert(msg); exit();
					jQuery("#disable_redirect_product_item_response").html(msg);
			   },
			   error: function (msg)
			   {
				  alert('Error occured');
			   }
			 });
		}
	}	
}


function admin_enableProductItem(baseUrl)
{
	if(confirm("Are you sure to perform this action?"))
	{
		jQuery("#enable_product_item").show();	
		jQuery("#enable_product_item_response").html("<img src='/js/ecommerceteam/loadinfo.gif'> Please wait......!");
		
		//var url = "http://23.23.236.138/db/update_product_video_images.php";	
		if(baseUrl=="http://www.itshot.com/")
		{
			var url = "http://23.23.236.138/feeds/disable-items-redirect/update_product_enable_status.php";
		}
		else
		{	
			var url = baseUrl+"feeds/disable-items-redirect/update_product_enable_status.php";
		}
		if(url!="")
		{
			jQuery.ajax({
			   type: "POST",
			   url: url,
			   crossDomain: true,
			   data: "ajax=1&rand="+Math.random(),
			   success: function(msg)
			   {       //alert(msg); exit(); 
					jQuery("#enable_product_item_response").html(msg);
			   },
			   error: function (msg)
			   {
				  alert('Error occured');
			   }
			 });
		}
	}	
}

/* -------------------------------------------   */

function getSearchShoppingOptionsSolr(additionalDivContainer)
{
	var curWinUrl	= window.location.href;
	var queryStr	= curWinUrl.split("?");
	var queryString	= queryStr[1];
	
	var additionalDivContainer = "#"+additionalDivContainer;
	var divInnerHTML = jQuery(additionalDivContainer).html();
	var url = "/catalogsearch/result/shoppingoptionsSolr/?"+queryString;
	
	jQuery(additionalDivContainer).html("<div class='product_additional_data' style='text-align:center;'><img src='/js/ecommerceteam/loadinfo.gif'></div>");
	//alert("queryString=>"+queryString);
	if(queryString!="")
	{
		jQuery.ajax({
		   type: "POST",
		   url: url,
		   //data: queryString+"&rand="+Math.random(),
		   data: "queryString="+escape(queryString),
		   success: function(msg)
		   {
				jQuery(additionalDivContainer).html(msg);
		   }
		 });
	}	
}
