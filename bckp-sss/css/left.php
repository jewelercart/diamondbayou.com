<?php if($title != 'Shopping Basket' || $this->uri->uri_string() == '') { ?>
<div class="cbg pad5 roundcorner w195px floatl minh500px"  style=" margin-left:12px; background-color:#000000;font-style=Verdana, Arial, Helvetica, sans-serif;">
<?php } ?>

	<?php if($title != 'Shopping Basket') { ?>
		<div class="dbr"></div>
							
		<?php echo isset($tleftmenu) ? $tleftmenu : '';?>
		
		<div class="dbr"></div>
		 <div class="boxdiv"> 
		  <h1>Company Information</h1>
			  <ul>
				<li><a href="<?php echo config_item('base_url') ?>site/page/aboutus">About Us</a></li>
			  </ul>	
		</div>
		<div class="dbr"></div>

	<? } ?>   	      

	<?php if($this->uri->uri_string() == ''): ?>
		<div class="dbr"></div>
		
		<link type="text/css" href="<?php echo config_item('base_url') ?>css/leftmenu.css" rel="stylesheet" />
		
		<div id="MenuLeft">
			<ul class="lst-menu-left">
				<li>
					<a href="">Education</a>
					<ul class="submenu">						
						<li class="firstLevelChildren">
							<a href="http://gia4cs.gia.edu" style="display:inline">GIA</a> 
							<span style="display:inline">|</span> 
							<a href="http://www.gia.edu" style="display:inline">GIA</a>
						</li>
						<li class="firstLevelChildren">
							<a style="color:#000000;" href="http://www.cpaa.org">Cultured Pearl Assoc.</a> 
						</li>
						<li class="firstLevelChildren"> 
							<a style="color:#000000;" href="http://www.addmorecolortoyourlife.com">American Gem Trade Assoc.</a> 
						</li>
					</ul>
				</li>
				
				<li><a href="">Bridal</a></li>
				<li><a href="">Ladies</a></li>
				<li><a href="">Mens</a></li>
				<li><a href="">Childrens</a></li>
				<li><a href="">Estate</a></li>
				<li><a href="">Watches</a></li>
				<li><a href="">Designers</a></li>
				<li><a href="">Religious</a></li>
				<li><a href="">Charms</a></li>
				<li><a href="">Clearance</a></li>
				<li><a href="">Services</a></li>
				<li><a href="">Colored Gemstones</a></li>
			</ul>
			<script type="text/javascript">
				$(document).ready(function(){
					$("ul.lst-menu-left").hover(function(){
						$(this+" ul.submenu").css("display","block");
					});
				});
			</script>
		</div>

	<?php endif; ?>

<?php if($title != 'Shopping Basket' || $this->uri->uri_string() == '') { ?>
</div>
<?php } ?>