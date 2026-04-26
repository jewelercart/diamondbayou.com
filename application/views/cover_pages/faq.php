<!doctype html>
<html lang="en">
<link rel="stylesheet" href="<?=base_url()?>/assets_new_home/css/faq-style.css">
<body id="home" class="catalog-category-view categorypath-diamond-engagement-rings-aspx category-diamond-engagement-rings home_page">

<script data-cfasync="false" type="text/javascript" language="javascript">

		function search_items_result() {

			var s_field = $("#search_field").val();

			$.ajax({

				type: "POST",

				url: base_url + 'engagement/search_item_result/?search_field='+s_field,

				success: function(response) {

					if(response){

						$("#search_autocomplete").show();

						$("#search_autocomplete ul").html(response);

					}else{

						$("#search_autocomplete").hide();

						$("#search_autocomplete ul").html('');

					}

				},

				error: function(){

				}

			});

		}

		function ch_men(ch_id){

			$('.d_sub_menu').hide();

			$('#'+ch_id).show();

		}

		</script>

<?php echo html_entity_decode($content->section_content); ?>

<!-- latest jquery-->
<script src="assets/js/jquery-3.3.1.min.js"></script>
<!-- popper js-->
<script src="assets/js/popper.min.js"></script>
<script data-cfasync="false" type="text/javascript" language="javascript">

		$(document).ready(function(){

			$("#Diamonds").mouseover(function(){

				$(this).addClass(' hover');

				$('#Diamonds li.level0.submenu').css({ 'opacity': '1', 'visibility': 'visible' });

			});

			$("#Womens").mouseover(function(){

				$(this).addClass(' hover');

				$('#Womens li.level0.submenu').css({ 'opacity': '1', 'visibility': 'visible' });

			});

			$("#Engagement_Rings").mouseover(function(){

				$(this).addClass(' hover');

				$('#Engagement_Rings li.level0.submenu').css({ 'opacity': '1', 'visibility': 'visible' });

			});

			$("#Wedding_Bands").mouseover(function(){

				$(this).addClass(' hover');

				$('#Wedding_Bands li.level0.submenu').css({ 'opacity': '1', 'visibility': 'visible' });

			});

			$(".wsmenu").mouseover(function(){

				$(".wsmegamenu.halfdiv").show();

			});

			$(".wsmenu").mouseleave(function(){

				$(".wsmegamenu.halfdiv").hide();

			});

		});



		$(document).ready(function(){

			var val = 1;

			$("#menubtn, .menucbtn").click(function(){

				if(val == 1){

					$("nav#showmblemenu").animate({

						'left' : '0'

					});

					val = 0;

				}else{

					val = 1;

					$("nav#showmblemenu").animate({

						'left' : '-100%'

					});

				}

				return false;

			});



			$('.sub-menus').click(function(e){

				var _this = $(this);

				if($(e.target).next('.children').length > 0){

					$(e.target).next('.children').addClass('tempOpen');

					$('.sub-menus .children:not(.tempOpen)').slideUp();

					$(e.target).next('.children').removeClass('tempOpen').slideToggle();

				}

				else if($(e.target).next('.innerchildren').length > 0){

					$(e.target).next('.innerchildren').addClass('tempOpen');

					$(_this).find('.innerchildren:not(.tempOpen)').slideUp();

					$(e.target).next('.innerchildren').removeClass('tempOpen').slideToggle();

				}

				setTimeout(function(){

					$(_this).find('.dropdown-backdrop').remove();

				},500);

			});

		});

		</script>
<script src="//code.tidio.co/ke6kylzbwoyplfmfzxdlmob1menrsa9v.js" async></script>
<script>
document.querySelectorAll('.panel--2fs7Y').forEach(panel => {
  const header = panel.querySelector('.rootRippleButton--37j3Y');
  const inner = panel.querySelector('.generalPanelInner--i70gj');

  header.addEventListener('click', () => {
    const isOpen = panel.getAttribute('aria-expanded') === 'true';

    // Close all panels
    document.querySelectorAll('.panel--2fs7Y').forEach(p => {
      p.setAttribute('aria-expanded', 'false');
      p.querySelector('.generalPanelInner--i70gj').style.height = '0px';
    });

    // Open current panel if it was closed
    if (!isOpen) {
      panel.setAttribute('aria-expanded', 'true');
      inner.style.height = `${inner.scrollHeight}px`;
    }
  });
});

</script>
</body>
</html>
