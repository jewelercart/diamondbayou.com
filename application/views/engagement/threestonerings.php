<style type="text/css">
.bodymid2 .smalltabheader{width:200px; }
.ring-builder-page #main-body-a{width:min(1120px,calc(100% - 32px));margin:30px auto}
.ring-builder-page .bodymid2{width:100%!important;min-height:440px;padding:22px;border:1px solid #dfe5ea;border-radius:5px;background:#fff;overflow:hidden}
.three-setting-title{margin:20px 0 8px;color:#102e50;font:600 28px/1.25 Arial,sans-serif}
.three-setting-help{margin:0 0 22px;color:#596775}
.three-setting-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,320px));gap:20px}
.three-setting-card{height:auto!important;width:auto!important;margin:0!important;padding:18px;border:1px solid #dfe5ea;border-radius:6px;background:#fff;text-align:center;box-shadow:0 3px 12px rgba(16,46,80,.08)}
.three-setting-card img{display:block;width:240px!important;height:190px!important;max-width:100%;margin:0 auto 12px;object-fit:contain}
.three-setting-card__name{min-height:44px;color:#1a2f43;font-weight:600}
.three-setting-card__price{margin:10px 0;color:#102e50;font-size:20px;font-weight:700}
.three-setting-card__action{display:inline-block;padding:10px 18px;border-radius:3px;background:#102e50;color:#fff!important;text-decoration:none}
.builder-steps{display:grid;grid-template-columns:repeat(4,1fr);margin:0 0 28px;border:1px solid #d9e0e6;border-radius:5px;overflow:hidden;background:#f4f6f8}
.builder-step{position:relative;padding:15px 12px 15px 42px;color:#536273;font:600 14px/1.2 Arial,sans-serif;border-right:1px solid #d9e0e6}
.builder-step:last-child{border-right:0}.builder-step:before{position:absolute;left:13px;top:10px;width:23px;height:23px;border-radius:50%;background:#627487;color:#fff;text-align:center;line-height:23px;content:attr(data-step)}
.builder-step.is-complete{color:#24415f}.builder-step.is-complete:before{content:'\2713';background:#2f7652}.builder-step.is-active{background:#102e50;color:#fff}.builder-step.is-active:before{background:#fff;color:#102e50}
@media(max-width:700px){.builder-steps{grid-template-columns:1fr 1fr}.builder-step:nth-child(2){border-right:0}.builder-step{border-bottom:1px solid #d9e0e6}.builder-step:nth-child(n+3){border-bottom:0}}
</style>
<div id="main-body-a">
		<div class="bodytop"></div>
		<div class="bodymid2" style="margin:0 auto; width:970px;">
		
				<div class="topdiv">
					<?php //echo $top_ads;?>
				</div>
		 		<div class="builder-steps" aria-label="Three-stone ring builder progress">
		 			<div class="builder-step is-complete" data-step="1">Center Diamond</div>
		 			<div class="builder-step is-complete" data-step="2">Side Diamonds</div>
		 			<div class="builder-step is-active" data-step="3" aria-current="step">Choose Setting</div>
		 			<div class="builder-step" data-step="4">Add to Cart</div>
		 		</div>
		 		<div class="dbr"></div>
				<h1 class="three-setting-title"><?php echo !empty($selected_overnight_setting) ? 'Your Selected Three-Stone Setting' : 'Choose Your Three-Stone Setting'; ?></h1>
				<p class="three-setting-help"><?php echo !empty($selected_overnight_setting) ? 'Review the setting selected at the start of your ring build, then continue.' : 'Select a setting to continue your ring build.'; ?></p>
				
				<!-- <a href="#" onclick="viewRingsDetails(<?php // echo $threestone['stock_number'];?>,false)">									
									<img style="width: 120px; height: 122px;" id="ringbigimage<?php echo $threestone['stock_number']?>" src="<?php  //echo file_exists(config_item('base_path').'images/rings/'.$threestone['small_image']) ? config_item('base_url').'images/rings/'.$threestone['small_image'] : config_item('base_url').'images/rings/noimage.jpg';?>" width="70" >
							</a> -->
				
				<div class="three-setting-grid">
				<?php if(isset($threestonerings)){
					foreach ($threestonerings as $threestone){ 
							$cardStock = isset($threestone['stock_number']) ? (string) $threestone['stock_number'] : '';
							$cardCompleteUrl = config_item('base_url') . 'engagement/addtobasket/'
								. rawurlencode((string) $centerstoneid) . '/' . rawurlencode($cardStock)
								. '/tothreestone/' . rawurlencode((string) $sidestoneid1) . '/' . rawurlencode((string) $sidestoneid2)
								. '/' . rawurlencode((string) $selected_ring_size) . '/' . rawurlencode((string) $selected_ring_metal);
					
							$imageValue = isset($threestone['small_image']) ? trim((string) $threestone['small_image']) : '';
							if (preg_match('~^(?:https?:)?//|^data:~i', $imageValue))
								$ring_image = $imageValue;
							elseif ($imageValue !== '' && file_exists('images/rings/'.$imageValue))
								$ring_image = config_item('base_url').'images/rings/'.$imageValue;
							else
								$ring_image = config_item('base_url').'images/rings/noimage.jpg';
							$ringName = !empty($threestone['name']) ? $threestone['name'] : $threestone['description'];
					?>
						<div class="three-setting-card">
							
							<a href="<?php echo htmlspecialchars($cardCompleteUrl, ENT_QUOTES, 'UTF-8'); ?>">
								<img style="width: 120px; height: 122px;" id="ringbigimage<?php echo $threestone['stock_number']?>" src="<?=$ring_image;?>" alt="ringbigimage"> <!-- width="70" -->
							</a>
							<div class="three-setting-card__name"><?php echo htmlspecialchars($ringName, ENT_QUOTES, 'UTF-8');?></div>
							<div class="three-setting-card__price">$<?php echo number_format((float)$threestone['price'], 2);?></div>
							<!--<p><a href="javascript:void(0)" class="search" onclick="viewRingsDetails(<php echo $threestone['stock_number'];>,false)">View Details</a></p>-->
                            <a class="three-setting-card__action" href="<?php echo htmlspecialchars($cardCompleteUrl, ENT_QUOTES, 'UTF-8'); ?>">Complete Ring</a>
                            
						</div>
				<?php }}?>
				</div>
				<div class="clear"></div>
		
		</div>
		<div class="bodybottom"></div><div class="clear"></div>
</div>
	   	 
