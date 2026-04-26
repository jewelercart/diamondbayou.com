jQuery(window).load(function() {
	var fix;
	var left_nav,
	currentHeight = jQuery('.contentpanel').outerHeight(),
	displayheight = jQuery( window ).height();
	//***********************************to do list *****************************
	jQuery('.task-finish').click(function()	{
		if(jQuery(this).is(':checked'))	{
			jQuery(this).parent().parent().addClass('selected');					
		}
		else	{
			jQuery(this).parent().parent().removeClass('selected');
		}
	});
	//***********************************End to do list *****************************
	
	//***********************************Delete to do list*****************************
	jQuery('.task-del').click(function()	{			
		var activeList = jQuery(this).parent().parent();

		activeList.addClass('removed');
				
		setTimeout(function() {
			activeList.remove();
		}, 1000);
			
		return false;
	});
	//***********************************End Delete to do list *****************************
	
	
	//***********************************navigation menu toggle*****************************
	jQuery(".menutoggle").click(function () {
		if (jQuery('body').hasClass('left_nav_hide')) {
			if(fix==1) jQuery('body').addClass('left_nav_fixed');
			jQuery('body').removeClass('left_nav_hide');
		} 
		else {
			if(jQuery('body').hasClass('left_nav_fixed')){fix=1;jQuery('body').removeClass('left_nav_fixed');}
			else fix=0;
			jQuery('body').addClass('left_nav_hide');
			calculateHeight();
		} 
	});
	//***********************************End navigation menu toggle*****************************

	//***********************************Responsive change on navigation menu*****************************
	jQuery(window).resize(function() {
	  var windowsize = jQuery(window).width();
	  displayheight = jQuery( window ).height();
	  if (windowsize < 960) {
		if (!jQuery('body').hasClass('left_nav_hide')) {
			jQuery('body').addClass('left_nav_hide');
			if(jQuery('body').hasClass('left_nav_fixed')){
				jQuery('body').removeClass('left_nav_fixed');
				left_nav=1;
			}
			calculateHeight();
		} 
	  }
	  else
	  {
		if (jQuery('body').hasClass('left_nav_hide')) {
			jQuery('body').removeClass('left_nav_hide');
			if(left_nav==1) jQuery('body').addClass('left_nav_fixed');
		}
	  }
		jQuery('.slimScrollDiv').css('height',displayheight-80);
		jQuery('.left_nav_slidebar').css('height',displayheight-80);
	});
	//***********************************End Responsive change on navigation menu*****************************
	function equalHeight(group) {
		tallest = 0;
		group.each(function () {
			thisHeight = jQuery(this).height();
			if (thisHeight > tallest) {
				tallest = thisHeight;
			}
		});
		group.height(tallest);
	}
	
	//***********************************Add Effect*****************************
	jQuery(".btn-mini").click(function(){
		var jQuerytd=jQuery(this).closest('tr').children('td');
		if(jQuery(this).hasClass('btn-primary')){
			jQuery('body').addClass(jQuerytd.eq(1).text());
			jQuery(this).removeClass('btn-primary').addClass('btn-danger');
			jQuery(this).text('No');
		}
		else if(jQuery(this).hasClass('btn-danger')){
			jQuery('body').removeClass(jQuerytd.eq(1).text());
			jQuery(this).removeClass('btn-danger').addClass('btn-primary');
			jQuery(this).text('Yes');
		}
	});
	//***********************************End Add Effect*****************************
	
	//***********************************Theme Change*********************************//
	jQuery('.btn-lg').click(function(){
		var style=(jQuery(this).parent().children('h4').eq(1).text()).split(':'),
		code=style[1].split(";"),
		bodyclass=jQuery('body').attr('class').split(" "),
		themeclass=bodyclass[bodyclass.length-1];
		applyTheme(themeclass,code[0]);
		
	});
	//***********************************end Theme Change*********************************//
	
	//***********************************Smooth Sliding menu *****************************
	jQuery('.left_nav_slidebar ul li').on('click',function(e){ 
		e.stopPropagation(); 
		if(jQuery(this).has('ul').length) {
			var current_class = jQuery('ul', this).attr("class");
			if(current_class!='opened'){
				jQuery(this).find('ul:visible').slideToggle("normal");
				jQuery(this).find('ul:visible').removeClass("opened");
			}
			if(current_class == 'opened')
			{
				jQuery('ul', this).removeClass("opened");
				jQuery('ul', this).parent().removeClass('left_nav_active theme_border');
			}
			else
			{
				jQuery('.left_nav_slidebar ul li').find('ul:visible').parent().removeClass('left_nav_active theme_border');
				jQuery('.left_nav_slidebar ul li').find('ul:visible').slideToggle("normal");
				jQuery('.left_nav_slidebar ul li').find('ul:visible').removeClass("opened");
				jQuery('ul', this).addClass("opened");
				jQuery('ul', this).parent().addClass('left_nav_active theme_border');
			}
			jQuery('ul', this).slideToggle("normal");
		} 
	});
	//***********************************End Smooth Sliding menu ***************************** 
	
	//***********************************Layout Option************************************//
	jQuery("#demo-setting").click(function () {
		jQuery(".demo").toggleClass("activate");
	}),
	jQuery('input[type="checkbox"]#smart-fixed-header').click(function () {
		jQuery(this).is(":checked") ? jQuery('body').addClass("fixed_header") : jQuery('body').removeClass("fixed_header") ;
	}),
	jQuery('input[type="checkbox"]#smart-fixed-navigation').click(function () {
		jQuery(this).is(":checked") ? jQuery('body').addClass("left_nav_fixed") : jQuery('body').removeClass("left_nav_fixed") ;
	}),
	jQuery('input[type="checkbox"]#smart-rigth-navigation').click(function () {
		jQuery(this).is(":checked") ? jQuery('body').addClass("right_nav") : jQuery('body').removeClass("right_nav") ;
	}),
	jQuery('input[type="checkbox"]#smart-boxed-layout').click(function () {
		jQuery(this).is(":checked") ? jQuery('body').addClass("boxed_layout") : jQuery('body').removeClass("boxed_layout") ;	
	})	
	
	
	jQuery("#smart-styles > a").on("click", function () {
		bodyclass=jQuery('body').attr('class').split(" "),
		themeclass=bodyclass[bodyclass.length-1];
		applyTheme(themeclass,jQuery(this).attr("id"));
		if(jQuery(this).attr("id")=='light_theme') jQuery('body').css('background','#ffffff');else  jQuery('body').css('background','#262a33');
	
		jQuery("#smart-styles > a #skin-checked").remove(),
		jQuery(this).prepend("<i class='fa fa-check fa-fw' id='skin-checked'></i>")
	});
	//***********************************End Layout Option************************************//
	
	//***********************************Slim scroller *****************************
	jQuery('.left_nav_slidebar').each(function () {
		jQuery(this).slimScroll({
		size: '5px',
		color: '#a1b2bd',
		height: displayheight-80,
		alwaysVisible: (jQuery(this).attr("data-always-visible") == "1" ? true : false),
		railVisible: (jQuery(this).attr("data-rail-visible") == "1" ? true : false),
		disableFadeOut: true
		});
	}); 
	//***********************************End Slimscroller *****************************

	//***********************************custom bar chart *****************************
    if (jQuery(".custom-bar-chart")) {
        jQuery(".bar").each(function () {
            var i = jQuery(this).find(".value").html();
            jQuery(this).find(".value").html("");
            jQuery(this).find(".value").animate({
                height: i
            }, 2000)
        })
    }
	//*********************************** End custom bar chart *****************************
// Tooltip
   jQuery('.tooltips').tooltip({ container: 'body'});

   // Popover
   jQuery('.popovers').popover();
   
   // Form Toggles
   jQuery('.toggle').toggles({on: true});
   
   jQuery('.toggle-chat1').toggles({on: false});

	function calculateHeight(){ 
		var contentHeight = parseInt(jQuery('.contentpanel').height(), 10);
		if (911 > contentHeight) {
		console.log("Small");
		}
	}
	function applyTheme (themeclass,applyClass) {
		if(themeclass=='blue_thm' || themeclass=='red_thm' || themeclass=='magento_thm' || themeclass=='green_thm' || themeclass=='light_theme' || themeclass=='dark_theme'){
			if(jQuery('body').hasClass('light_theme') && jQuery.trim(applyClass)=="dark_theme")
				jQuery('body').removeClass('light_theme');
			if(jQuery('body').hasClass('dark_theme') && jQuery.trim(applyClass)=="light_theme")
				jQuery('body').removeClass('dark_theme');
			if((themeclass == 'dark_theme' && jQuery.trim(applyClass)!="light_theme") || (themeclass == 'light_theme' && jQuery.trim(applyClass)!="dark_theme"))
				themeclass = '';
			jQuery('body').removeClass(themeclass);
		}
		if(jQuery('body').hasClass('light_theme') && jQuery.trim(applyClass) == 'dark_theme'){
			jQuery('body').removeClass('light_theme');
		}	
		jQuery('body').addClass(applyClass);
		
	}	
   
 });