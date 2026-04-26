(function() {
    "use strict";

    // custom scrollbar

   jQuery("html").niceScroll({styler:"fb",cursorcolor:"#F2B33F", cursorwidth: '6', cursorborderradius: '10px', background: '#424f63', spacebarenabled:false, cursorborder: '0',  zindex: '1000'});

   jQuery(".scrollbar1").niceScroll({styler:"fb",cursorcolor:"rgba(97, 100, 193, 0.78)", cursorwidth: '6', cursorborderradius: '0',autohidemode: 'false', background: '#F1F1F1', spacebarenabled:false, cursorborder: '0'});

	
	
   jQuery(".scrollbar1").getNiceScroll();
    if (jQuery('body').hasClass('scrollbar1-collapsed')) {
        jQuery(".scrollbar1").getNiceScroll().hide();
    }

})(jQuery);

                     
     
  