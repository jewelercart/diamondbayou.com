<link href="<?php echo SITE_URL; ?>css/diamond_search_style.css?v=0.4" type="text/css" rel="stylesheet" />
<style type="text/css">
<?php
if(strcmp('toearring', $addoption) === 0) {
	echo '.cols_box:nth-of-type(2):after{content: url("'.SITE_URL.'img/page_img/side_sticon.png"); width:75px; height:35px;position: absolute;right: 32px;top: 5px;}';
}
$tothre_stone = array('tothreestone', 'tothree_stone');
if(in_array($addoption, $tothre_stone)) {
	echo '.cols_box:nth-of-type(4):after{content: url("'.SITE_URL.'img/page_img/engage_ring.jpg"); width:39px; height:39px;position: absolute;right: 3px;top: 0px;}';
}
$contacts_info = get_site_title('contact_info');
?>
</style>
<?php if($this->uri->segment(2) == 'search') : ?>
<style>
#con {margin: 28px 0 0 -86px!important;}
<?php if (in_array($addoption, array('toearring', 'addpendantsetings'), true)) : ?>
/* The compacted builder content must sit above the header's empty overlay.
   Keep the real navigation above it only while the customer uses the menu. */
#builder-diamond-search-start,
#builder-diamond-search-start + div {position:relative;z-index:100;}
.main-header:has(.drodwon-list:hover),.main-header:focus-within {z-index:101;}
<?php endif; ?>
</style>
<?php endif; ?>
<script>        
function checkPriceValue(fieldid) {
	var val = document.getElementById(fieldid).value;
}
function isPositiveInteger(s){
	var i = +s; // convert to a number
	if (i < 0) return false; // make sure it's positive
	if (i != ~~i) return false; // make sure there's no decimal part
	return true;
}

$(document).ready(function () {
	var seconds = 3000;
	$('#diamondList').submit(function() {
	return false;
	});
	$("[name='my-checkbox']").bootstrapSwitch();
	setTimeout(get_diamond_shape, 3000);
	<?php if (in_array($addoption, array('toearring', 'addpendantsetings'), true)) { ?>
	// The legacy header reserves hidden menu height on this route. Remove only
	// the measured empty gap; do not alter the diamond filters or step bar.
	function compactBuilderSearchTopGap() {
		var content = document.getElementById('builder-diamond-search-start');
		var nav = document.querySelector('.main-header .nav-col');
		if (!content || !nav) return;
		content.style.marginTop = '0px';
		var gap = content.getBoundingClientRect().top - nav.getBoundingClientRect().bottom;
		if (gap > 80) content.style.marginTop = '-' + Math.round(gap - 12) + 'px';
	}
	compactBuilderSearchTopGap();
	$(window).on('load resize', compactBuilderSearchTopGap);
	<?php } ?>
	<?php if (strcmp('toearring', $addoption) === 0) { ?>

	// Earring results are diamond pairs. Load the clicked pair into the page's
	// right detail column instead of the legacy Facebox popup.
	window.viewEarringPairDetails = function(lot, lot2, settingsid, addoption) {
		var detail = $('#vdiamond_detail');
		var url = base_url + 'jewelry/earringdiamondsajax/'
			+ encodeURIComponent(lot) + '/'
			+ encodeURIComponent(lot2) + '/'
			+ encodeURIComponent(settingsid || 'false') + '/'
			+ encodeURIComponent(addoption || 'toearring');

		detail.addClass('earring-pair-detail').html('<div class="loading_text">Loading.....</div>');
		$.ajax({
			type: 'POST',
			url: url,
			success: function(response) {
				detail.html(response);
			},
			error: function() {
				detail.html('<div class="rgHead">Unable to load diamond details.</div>');
			}
		});
		return false;
	};
	<?php } ?>
	<?php if (strcmp('addpendantsetings', $addoption) === 0) { ?>
	window.viewDiamondDetails = function(lot, addoption, settingsid) {
		var detail = $('#vdiamond_detail');
		var url = base_url + 'diamonds/diamonddetailsajax/'
			+ encodeURIComponent(lot) + '/'
			+ encodeURIComponent(addoption || 'addpendantsetings') + '/'
			+ encodeURIComponent(settingsid || 'false') + '?inline=1';
		detail.addClass('pendant-diamond-detail').html('<div class="loading_text">Loading diamond details...</div>');
		$.ajax({
			type: 'POST',
			url: url,
			success: function(response) { detail.html(response); },
			error: function() { detail.html('<div class="rgHead">Unable to load diamond details. Please try again.</div>'); }
		});
		return false;
	};
	<?php } ?>
});
</script>
<style>
#searchresult tr:hover #ds_details_tip12{display: none !important;}
<?php if (strcmp('addpendantsetings', $addoption) === 0) { ?>
#vdiamond_detail.pendant-diamond-detail{min-height:300px;overflow-wrap:anywhere;}
#vdiamond_detail.pendant-diamond-detail .dbx-popup{width:100%;max-width:100%;padding:10px;overflow:visible;}
#vdiamond_detail.pendant-diamond-detail .dbx-popup img{max-width:100%;height:auto;}
<?php } ?>
<?php if (strcmp('toearring', $addoption) === 0) { ?>
#vdiamond_detail.earring-pair-detail .dbx-popup{width:100%;max-width:100%;padding:8px;overflow-wrap:anywhere;}
#vdiamond_detail.earring-pair-detail .dbx-popup .floatl,
#vdiamond_detail.earring-pair-detail .dbx-popup .column{float:none!important;width:100%!important;}
#vdiamond_detail.earring-pair-detail .dbx-popup table{width:100%!important;table-layout:auto;font-size:13px;border-collapse:collapse!important;}
#vdiamond_detail.earring-pair-detail .dbx-popup td{padding:7px 8px;word-break:normal;border-bottom:1px solid #ddd;vertical-align:top;}
#vdiamond_detail.earring-pair-detail .dbx-popup img{max-width:100%;height:auto;}
#vdiamond_detail.earring-pair-detail .dbx-popup p{margin:0 0 12px;line-height:1.55;text-align:left;}
#vdiamond_detail.earring-pair-detail .dbx-popup .newtileheader{font-size:18px;font-weight:600;}
#vdiamond_detail.earring-pair-detail .blurleft,
#vdiamond_detail.earring-pair-detail .blueright,
#vdiamond_detail.earring-pair-detail .brownleft,
#vdiamond_detail.earring-pair-detail .brownright{display:none!important;}
#vdiamond_detail.earring-pair-detail .bluemiddle,
#vdiamond_detail.earring-pair-detail .brownmiddle{display:inline-block!important;width:auto!important;margin:10px 8px 16px 0;padding:9px 15px;background:#17385f!important;}
#vdiamond_detail.earring-pair-detail .brownmiddle{background:#555!important;}
#vdiamond_detail.earring-pair-detail .bluemiddle a,
#vdiamond_detail.earring-pair-detail .brownmiddle a{color:#fff!important;text-decoration:none;}
#vdiamond_detail.earring-pair-detail .tablaheader{background:#17385f;}
#vdiamond_detail.earring-pair-detail .tablaheader td{color:#fff;font-weight:600;}
#defaults_button{display:none;}

@media (min-width: 1300px){
	.searchBox.row-fluid{width:calc(100vw - 30px);max-width:1500px;display:flex;align-items:flex-start;gap:24px;}
	.searchBox.row-fluid>.diamondbg_block{width:860px;flex:0 0 860px;}
	.searchBox.row-fluid>.col-sm-3{width:auto;flex:1;min-width:340px;padding:0 12px;}
}
@media (min-width: 992px) and (max-width: 1299px){
	.searchBox.row-fluid{width:calc(100vw - 30px);display:block;}
	.searchBox.row-fluid>.diamondbg_block{width:100%;}
	.searchBox.row-fluid>.col-sm-3{width:100%;padding:20px 12px;}
}
<?php } ?>
</style>
<?php 
$shapes = array();
if(($this->session->userdata('shape'))) $shapes = explode('.' , strtoupper($this->session->userdata('shape')));

$dbminprice = ($this->session->userdata('dbminprice')!=null)?($this->session->userdata('dbminprice')):0;
$dbmaxprice = ($this->session->userdata('dbmaxprice')!=null)?($this->session->userdata('dbmaxprice')):2130000;
$dbmincarat = ($this->session->userdata('dbmincarat')!=null)?($this->session->userdata('dbmincarat')):0;
$dbmincarat = ($this->session->userdata('dbmaxcarat')!=null)?($this->session->userdata('dbmaxcarat')):9.99;

$this->session->set_userdata('caratmin', isset($_COOKIE['caratmin'])?$_COOKIE['caratmin']:0.17);
$this->session->set_userdata('caratmax', isset($_COOKIE['caratmax'])?$_COOKIE['caratmax']:9.99);
$this->session->set_userdata('cutmin', isset($_COOKIE['cutmin'])?$_COOKIE['cutmin']:0);
$this->session->set_userdata('cutmax', isset($_COOKIE['cutmax'])?$_COOKIE['cutmax']:3);
$this->session->set_userdata('colormin', isset($_COOKIE['colormin'])?$_COOKIE['colormin']:0);
$this->session->set_userdata('colormax', isset($_COOKIE['colormax'])?$_COOKIE['colormax']:6);
$this->session->set_userdata('claritymin', isset($_COOKIE['claritymin'])?$_COOKIE['claritymin']:0);
$this->session->set_userdata('claritymax', isset($_COOKIE['claritymax'])?$_COOKIE['claritymax']:8);
?>
<div id="builder-diamond-search-start">
	<ul class="bread_crumb_list">
		<li><a href="<?php echo SITE_URL; ?>">Home</a></li> >
		<li><a href="#">Diamond</a></li>
	</ul>
</div>
<div>
	<?= isset($pendan_stepsbar)?$pendan_stepsbar:''; ?>
	<div class="mainwrap">
		<div class="inner_container">
			<div class="shapes_section diamond-shape">
				<ul class="diamond_shapes">
					<?php
					$shapes_list = array(
						'B'=>array('one','round', 'round_sic', 'round_sh'),
						'PR'=>array('two','princess', 'princes_sic', 'princess_sh'),
						'C'=>array('ten','cushion', 'cushion_sic', 'cushion_sh'),
						'R'=>array('seven','radiant', 'radiant_sic', 'radiant_sh'),
						'E'=>array('three','emerald', 'emearld_sic', 'emerald_sh'),
						'P'=>array('eight','pear', 'pear_sic', 'pear_sh'),
						'O'=>array('six','oval', 'oval_sic', 'oval_sh'),
						'AS'=>array('four','asscher', 'asscher_sic', 'asscher_sh'),
						'M'=>array('five','marquise', 'marquise_sic', 'marquise_sh'),
						'H'=>array('nine','heart', 'heart_sic', 'heart_sh')
					);
					$ahpeview = '';
					$i = 1;
					foreach( $shapes_list as $shkey => $keyvalue) {
						$diamond_shape = view_shape_value($shapeimg, $shkey);
						$imgeOverIcon = str_replace('_sic', '_sic_ov', $keyvalue[2]);
						$active_class = ( $i == 1 ? 'class=""' : '' );
						$ahpeview .= '<li id="'.$shkey.'" '.$active_class.' onclick="setDiamdShape(\''.$shkey.'\', \''.$keyvalue[2].'.jpg\', \''.$imgeOverIcon.'.jpg\')">
							<div><a href="#javascript"><img src="'.SITE_URL.'img/david_home/'.$keyvalue[3].'.jpg" alt="'.$diamond_shape.'" /></a></div>
							<div><a href="#javascript">'.$diamond_shape.'</a></div>                    
						</li>';
						$i++;
					}
                    echo $ahpeview;
					?>
				</ul>
			</div>

			<div class="sliderFilters row-fluid">
				<div class="filterCols col-sm-4">
					<div class="pull-left"><label>Shape</label><img src="<?php echo UNITED_IMGSV; ?>quest_mark.jpg" alt="quest_mark"></div>
					<div class="pull-right" id="view_diamond_shape"><?php echo $diamonds_shape; ?> Shape Diamond</div>
					<div class="clear"></div>
					<div class="smalShapes">
						<ul id="shape"> 
							<?php
							$smallShape = array(
								'B' => 'round_sic.jpg',
								'PR' => 'princes_sic.jpg',
								'C' => 'cushion_sic.jpg',
								'R' => 'radiant_sic.jpg',
								'E' => 'emearld_sic.jpg',
								'P' => 'pear_sic.jpg',
								'O' => 'oval_sic.jpg',
								'AS' => 'asscher_sic.jpg',
								'M' => 'marquise_sic.jpg',
								'H' => 'heart_sic.jpg'
							);
							$smalShapeList = '';
							foreach($smallShape as $sshap => $shimage){
								$imgOverIcon = str_replace('_sic', '_sic_ov', $shimage);
								if( $shape_value === $sshap ) {
									$setShapeImage = $imgOverIcon;
									$active_class = 'class="'.str_replace('.jpg', '', $shimage).'"';
								} else {
									$setShapeImage = $shimage;
									$active_class = '';
								}
								$smalShapeList .= '<li id="'.$sshap.'" '.$active_class.'><a class="'.$keyvalue[0].'" href="#javascript;" onclick="setDiamdShape(\''.$sshap.'\', \''.$shimage.'\', \''.$imgOverIcon.'\')" title="'.view_shape_value($dmShape, $sshap).'"><img src="'.UNITED_IMGSV.$setShapeImage.'" alt="setShapeImage" /></a></li>';
							}
							echo $smalShapeList;
							?>
						</ul>
					</div>
					<div style="display:none" aria-hidden="true"><div class="setlabelst"><label>Cut</label> <img src="<?php echo UNITED_IMGSV; ?>quest_mark.jpg" alt="quest_mark"></div>
					<div class="setSliderBlock">
						<table id="CutLabels">
							<tr>
								<td>Good</td>
								<td>Very Good</td>
								<td>Excellent</td>
								<td>Signature <br>Ideal</td>
							</tr>
						</table>
					</div>
					<ul class="cutslider_lines">
						<li class="set_cut_margin"></li>
						<li></li>
						<li></li>
					</ul>
					<div id="cutv_slider"></div></div>
				</div>
				<div class="filterCols col-sm-4">
					<div class="sliderSetRow">
						<div><label>Price</label> <img src="<?php echo UNITED_IMGSV; ?>quest_mark.jpg" alt="quest_mark"> <small>Press Enter After Typing Price.</small> </div>
						<table class="optionList">
							<tr>
								<td colspan="2">
									<div class="minPr">
										<input type="text" value="$<?php echo $price_start; ?>"  id="searchminprice" name="pricerange1" class="priceRange"/>
									</div>
									<div class="maxCt max_price_cols">
										<input type="text" value="$<?php echo $price_end; ?>"  id="searchmaxprice" class="priceRange" name="pricerange2" />
									</div>
								</td>
							</tr>
						</table>
						<div id="pricesv_slder"></div>
					</div> <br>
					<div class="sliderSetRow">
						<label>Color</label> <img src="<?php echo UNITED_IMGSV; ?>quest_mark.jpg" alt="quest_mark">
						<div>
							<div class="color_set_list">
								<ul>
									<li>L</li>
									<li>K</li>
									<li>J</li>
									<li>I</li>
									<li>H</li>
									<li>G</li>
									<li>F</li>
									<li>E</li>
									<li>D</li>
								</ul>
							</div>
							<input type="hidden" value="<?php echo $grid_pageno; ?>" id="grid_pageno" />
							<input type="hidden" value="1" id="setgrid_page" />
							<input type="hidden" value="<?php echo $color_start; ?>" id="colormin" class="w50px" onchange="modifyresult('colormin',this.value)">
							<input type="hidden" value="<?php echo $color_end; ?>" id="colormax" class="w50px" onchange="modifyresult('colormax',this.value)">  
						</div>
						<ul class="cutslider_lines colorslide_lines">
							<li></li>
							<li></li>
							<li></li>
							<li></li>
							<li></li>
							<li></li>
							<li></li>
							<li></li>
						</ul>
						<div id="colrs_slider"></div>
					</div>
				</div>
				<div class="filterCols col-sm-4">
					<div class="sliderSetRow">
						<div><label>Carat</label> <img src="<?php echo UNITED_IMGSV; ?>quest_mark.jpg" alt="quest_mark"> <small>Press Enter After Typing Carat.</small> </div>
						<div>
							<table class="optionList">
								<tr>
									<td colspan="2">
										<div class="minPr">
											<?php echo '<input type="text" value="0.07" name="caratmin" id="caratmin" class="carat_max" />'; ?>
										</div>
										<div class="maxCt">
											<?php echo '<input type="text" value="15" name="caratmax" id="caratmax" class="carat_max" />'; ?>
										</div>
										<div class="clear"></div>
									</td>
								</tr>
							</table>
						</div>
						<div id="carat_vslider"></div>
					</div><br>
					<div class="sliderSetRow">
						<div><label>Clarity</label> <img src="<?php echo UNITED_IMGSV; ?>quest_mark.jpg" alt="quest_mark"></div>
						<div>
							<table class="clrTb">
								<tr>
									<td>I1</td>
									<td>SI3</td>
									<td>SI2</td>
									<td>SI1</td>
									<td>VS2</td>
									<td>VS1</td>
									<td>VVS2</td>
									<td>VVS1</td>
									<td>FL</td>
									<td>IF</td>
								</tr>
								<tr>
									<td align="left"><input type="hidden" value="<?php echo $clarity_start; ?>" id="claritymin" class="w50px" onchange="modifyresult('claritymin',this.value)"></td>
									<td align="right"><input type="hidden" value="<?php echo $clarity_end; ?>" id="claritymax" class="w50px" onchange="modifyresult('claritymax',this.value)"></td>
								</tr>
							</table>
						</div>
						<ul class="cutslider_lines clarityslide_lines">
							<li></li>
							<li></li>
							<li></li>
							<li></li>
							<li></li>
							<li></li>
							<li></li>
							<li></li>
							<li></li>
						</ul>
						<div id="sliders"></div>
					</div>
				</div>
				<div class="clear"></div>
			</div>

			<div class="filter_blocs">
				<div class="clear"></div><br>
				<div id="advanced_search">
					<div class="viewadvance_options">
						<div id="advancesearch">
							<div id="polishrow" class="filterCols col-sm-4 set_filter_margin hide_block">
								<div>
									<table>
										<tr>
											<td colspan="2">
												<span class="advance_filter_lable">Polish</span>
												<div class="toggle_box_bk">
													<div class="toggle btn btn-default off polish_slider on_off_size" onclick="show_on_off('polish_slider'); remove_slider_bgclass('polish_slider'); show_diamond_cols('8')" data-toggle="toggle">
														<div class="toggle btn btn-danger on_off_size" data-toggle="toggle">
															<input type="checkbox" checked="" onclick="showhiderow('polish','polishrow', 'polis',0,4,8)" data-toggle="toggle" data-width="40" data-height="20px" data-onstyle="danger">
															<div class="toggle-group">
																<label class="btn btn-danger toggle-on">On</label><label class="btn btn-default active toggle-off">Off</label>
																<span class="toggle-handle btn btn-default"></span>
															</div>
														</div>
														<div class="toggle-group">
															<label class="btn btn-danger toggle-on">On</label><label class="btn btn-default active toggle-off">Off</label>
															<span class="toggle-handle btn btn-default"></span>
														</div>
													</div>
													<div class="toggle btn btn-danger polish_slider on_off_size hide_block" onclick="show_on_off('polish_slider');  add_slider_bgclass('polish_slider'); hide_diamond_cols('polis',0,4,'hide')" data-toggle="toggle">
														<div class="toggle btn btn-danger on_off_size" data-toggle="toggle">
															<input type="checkbox" checked="" data-toggle="toggle" onclick="showhiderow('polish','polishrow', 'polis',0,4,8)" data-width="40" data-height="20px" data-onstyle="danger">
															<div class="toggle-group">
																<label class="btn btn-danger toggle-on">On</label><label class="btn btn-default active toggle-off">Off</label>
																<span class="toggle-handle btn btn-default"></span>
															</div>
														</div>
														<div class="toggle-group">
															<label class="btn btn-danger toggle-on">On</label><label class="btn btn-default active toggle-off">Off</label>
															<span class="toggle-handle btn btn-default"></span>
														</div>
													</div>
												</div>
												<div class="clear"></div>
											</td>
										</tr>              
										<tr>
											<td colspan="2">
												<table class="setValueTable">
													<tr align="center">
														<td>G</td>
														<td>VG</td>	
														<td>EX</td>
														<td>ID</td>
													</tr>
												</table>
											</td>
										</tr>
										<tr>
											<td colspan="2">
												<ul class="cutslider_lines">
													<li></li>
													<li></li>
													<li></li>
												</ul>
												<div id="polish_slider"></div>
											</td>
										</tr>
										<tr>
											<td align="left"><input type="hidden" maxlength="1" value="0" id="polismin" class="w50px" onchange="modifyresult('polismin',this.value)"></td>
											<td align="right"><input type="hidden" maxlength="1" value="4" id="polismax" class="w50px" onchange="modifyresult('polismax',this.value)"></td>
										</tr>
									</table>
								</div>
							</div>
							<div id="symmetryrow" class="filterCols col-sm-4 set_filter_margin hide_block">
								<div>
									<table>
										<tr>
											<td colspan="2">
												<span class="advance_filter_lable">Symmetry</span>
												<?php echo on_off_features('symtry_slider', 'symmet',0,4,9); ?>
											</td>
										</tr>              
										<tr>
											<td colspan="2">
												<table class="setValueTable">
													<tr align="center">
														<td>G</td>
														<td>VG</td>
														<td>EX</td>
														<td>ID</td>
													</tr>
												</table>
											</td>
										</tr>
										<tr>
											<td colspan="2">
												<ul class="cutslider_lines">
													<li></li>
													<li></li>
													<li></li>
												</ul>
												<div id="symtry_slider"></div>
											</td>
										</tr>
										<tr>
											<td align="left"><input type="hidden" maxlength="1" value="10" id="symmetmin" class="w50px" onchange="modifyresult('symmetmin',this.value)"></td>
											<td align="right"><input type="hidden" maxlength="1" value="100" id="symmetmax" class="w50px" onchange="modifyresult('symmetmax',this.value)"></td>
										</tr>
									</table>
								</div>
							</div>
							<div id="depthrow" class="filterCols col-sm-4 set_filter_margin hide_block">
								<div>
									<table>
										<tr>
											<td colspan="2">
												<span class="advance_filter_lable set_filter_label">Depth</span>
												<?php echo on_off_features('depth_vslider','depth',0,100,10); ?>
											</td>
										</tr>
										<tr>
											<td align="left">
												<input type="text" value="<?php echo $min_depth?>" id="depth_minx" class="w50px left_min" >
											</td>
											<td align="right">
												<input type="text" value="<?php echo $max_depth?>" id="depth_maxs" class="w50px right_max" >
											</td>
										</tr>
										<tr>
											<td colspan="2">
												<div id="depth_vslider"></div>
											</td>
										</tr>
									</table>
								</div>
							</div>
							<div id="tablerow" class="filterCols col-sm-4 set_filter_margin hide_block">
								<div>
									<table>
										<tr>
											<td colspan="2">
												<span class="advance_filter_lable set_filter_label">Table</span>
												<?php echo on_off_features('table_vslider','table',0,100,11); ?>
											</td>
										</tr>
										<tr>
											<td align="left">
												<input type="text" value="<?php echo $min_table?>" id="table_mins" class="w50px left_min" >
											</td>
											<td align="right">
												<input type="text" value="<?php echo $max_table?>" id="table_maxs" class="w50px right_max">
											</td>
										</tr>
										<tr>
											<td colspan="2">
												<div id="table_vslider"></div>
											</td>
										</tr>
									</table>
								</div>
							</div>
							<div id="flurorow" class="filterCols col-sm-4 set_filter_margin hide_block">
								<div>
									<table class="slideUprTable">
										<tr>
											<td colspan="2">
												<span class="advance_filter_lable">Fluorescence</span>
												<?php echo on_off_features('floursence_slider','fluro',0,4,15); ?>
											</td>
										</tr>
										<tr>
											<td colspan="2">
												<table class="flourValueTable">
													<tr align="center">
														<td>V. Strong</td>
														<td>Strong</td>
														<td>Medium</td>
														<td>Faint</td>
														<td>None</td>
													</tr>
												</table>
											</td>
										</tr>
										<tr>
											<td colspan="2">
												<ul class="cutslider_lines flourslider_lines">
													<li></li>
													<li></li>
													<li></li>
													<li></li>
												</ul>
												<div id="floursence_slider"></div>
											</td>
										</tr>
										<tr>
											<td align="left"><input type="hidden" value="0" id="fluromin" class="w50px" onchange="modifyresult('fluromin',this.value)"></td>
											<td align="right"><input type="hidden" value="5" id="fluromax" class="w50px" onchange="modifyresult('fluromax',this.value)"></td>
										</tr>
									</table>
								</div>
							</div>
							<div class="clearfix"></div>
						</div>
						<div class="clear"></div>
						<div class="adOption">
							<a href="#javascript;" id="viewAvanceOption">View Advanced Search</a>
						</div>
						<div class="advancedOptions hide_block">
							<div>
								<div class="chksty">
									<span>
										<input type="checkbox" name="polish" id="polish" onclick="showhiderow('polish','polishrow', 'polis',0,4,8)" />
										<label for="polish">Polish</label>
									</span>
									<span>
										<input type="checkbox" name="symmetry" id="symmetry" onclick="showhiderow('symmetry','symmetryrow','symmet',0,4,9)" />
										<label for="symmetry">Symmetry</label>
									</span> <br>
								</div>
								<div class="chksty">
									<span>
										<input type="checkbox" name="depthx" id="depthx" onclick="showhiderow('depthx','depthrow','depth',0,100,10)" />
										<label for="depthx">Depth</label>
									</span>
									<span>
										<input type="checkbox" name="tablex" id="tablex" onclick="showhiderow('tablex','tablerow','table',0,100,11)" />
										<label for="tablex">Table</label>
									</span> <br>
								</div>
								<div class="chksty">
									<span>
										<input type="checkbox" name="fluorescence" id="fluorescence" onclick="showhiderow('fluorescence','flurorow','fluro',0,4,15)" />
										<label for="fluorescence">Fluorescence</label>
									</span> <br>
								</div>
							</div>
							<a href="" onclick="clearsessions()"><span class="cler_filter">Clear Filter</span></a>
						</div>
						<div class="clear"></div>
					</div>
				</div>
				<div class="clear"></div>
			</div>
		</div>
		<div class="clear"></div>
	</div>

	<div class="clear"></div>
	<div class="searchBox row-fluid">
		<div class="col-sm-9 diamondbg_block">
			<div class="dlHead" id="total_diamond_count"> DIAMONDS</div>
			<div class="diamond_search">
				<input type="text" name="diamnd_search" id="diamnd_search" placeholder="Search" />
				<input type="image" src="<?php echo SITE_URL; ?>img/david_home/diamond_search/search_filter_ic.jpg" onclick="search_diamond_via_id()" />
			</div>
			<div class="clear"></div>
			<br />
			<form name="diamondList" id="diamondList" method="post">
				<div>
					<td valign="top">
						<table id="searchresult" class="set_diamond_table"></table>
					</td>
				</div>
			</form>
			<div class="clear"></div>
			<br><br>
			<div class="compare_section">
				<div class="dlHead">Diamond Comparison</div>
				<form name="comprForm" id="comprForm" method="post" action="">
					<div class="rmall_st">
						<label for="remov_all">Remove ALL &nbsp;</label>
						<input type="checkbox" id="remov_all" name="remov_all" onclick="emptyCompareList()" value="Y">
					</div>
				</form>
				<div class="comparList">
					<table>
						<thead>
							<tr>
								<th width="8%"><a href="">Type</a></th>
								<th width="11%"><a href="">Shape</a></th>
								<th width="9%"><a href="">Carat</a></th>
								<th width="9%"><a href="">Color</a></th>
								<th width="10%"><a href="">Clarity</a></th>
								<th width="8%"><a href="">Lab</a></th>
								<th width="11%"><a href="">Cut</a></th>
								<th width="12%"><a href="">Price</a></th>
								<th width="13%"><a href="">Wire</a></th>
								<th width="9%"><a href="">Details</a></th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td colspan="10">
									<div>
										<table width="100%" id="comparedResult">
											<?php 
											if( !empty($listComparedDimaond) ) {
												echo $listComparedDimaond;  
											} else {
												echo '<tr> <td><div class="compmesg_view">
												<h3>Choose a diamond to Compare</h3></div></td></tr>';
											}
											?>
										</table>
									</div>
								</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
		<div class="col-sm-3">
			<div id="vdiamond_detail"> 
				<div id="sorting_box">
					<div class="quest_icon"><img src="<?php echo config_item('base_url')?>img/page_img/no-info50x50.png" alt="no-info50x50"/></div>
					<div class="rgHead">Hover over and click diamond details to see further details and shipping information.</div>
				</div>
			</div>
			<div class="clear"></div>
			<div id="defaults_button" class="hide_block">
				<div class="quest_icon"><img src="<?php echo config_item('base_url')?>img/page_img/no-info50x50.png" alt="no-info50x50"/></div>
				<div class="rgHead">Hover over and click diamond details to see further details and shipping information.</div>
				<div class="clear"></div>
			</div>
		</div>
		<div class="clear"></div>
		<br /><br />
	</div>
	<div class="clear"></div>
	<script src="<?php echo SITE_URL; ?>js/noslider_js_function123767.js?v=0.2"></script>
	<script>
	window.onload = function() {
		getRangeClaritSliderView1('sliders', 'claritymin', 'claritymax', 0, 20);
		getRangecolorSliderView('colrs_slider', 'colormin', 'colormax', 0, 17, <?php echo $color_start; ?>, <?php echo $color_end; ?>);
		getRangecutSliderView('cutv_slider', 'cutmin', 'cutmax', 0, 5);
		getPriceRangeSliderView('pricesv_slder', 'searchminprice', 'searchmaxprice', <?php echo $minm_price; ?>, <?php echo $maxim_price; ?>);
		getCaratRangeDecimalValue('carat_vslider', 'caratmin', 'caratmax', <?php echo $min_carat; ?>, <?php echo $max_carat; ?>);
		disable_toggle_btn('toggle_box');
		getRangeSliderViewPolish('polish_slider', 'polismin_mins', 'polismax_maxs', 0, 5);
		getRangeSliderViewFluorescence('floursence_slider', 'fluro_mins', 'fluro_maxs', 0, 9);
		getRangeSliderViewSymetry('symtry_slider', 'symmet_mins', 'symmet_maxs', 0, 5);
		getRangeDecimalValue('depth_vslider', 'depth_minx', 'depth_maxs', <?php echo $min_depth; ?>, <?php echo $max_depth; ?>);
		getRangeDecimalValueTable('table_vslider', 'table_mins', 'table_maxs', <?php echo $min_table; ?>, <?php echo $max_table; ?>);
	};
	</script>
	<script src="<?php echo SITE_URL; ?>js/bootstrap-switch.js"></script>
	<div class="clear"></div>
	<!-- POPUP DETAIL DIAMOND -->
	<div id="ds_details_tip12" class="set_diamond_dtabs">
		<div id="ds_details_content" class="ds_details_content">
			<div>
				<h5 class="ds_details_header"><b>DIAMOND DETAILS</b></h5>
				<div id="detail_sku" class="ds_detail_item">
					<span class="label">Stock Number: </span><br />
					<span class="value" id="dstkn">1333776403</span>
				</div>
				<div id="detail_depth" class="ds_detail_item"><span class="label">Shape: </span><span class="value" id="dshape">Marquise</span></div>
				<div id="detail_table" class="ds_detail_item"><span class="label">Carat: </span><span class="value" id="dcarat">0.43</span></div>
				<div id="detail_girdle" class="ds_detail_item"><span class="label">Color: </span><span class="value" id="dcolor">M</span></div>
				<div id="detail_symmetry" class="ds_detail_item"><span class="label">Clarity: </span><span class="value" id="dslarity">I1</span></div>
				<div id="detail_price" class="ds_detail_item"><span class="label">Price: </span><span class="value" id="dprice">$193</span></div>
				<div id="detail_culet" class="ds_detail_item"><span class="label">Ratio: </span><span class="value" id="dratio">1.66</span></div>
				<div id="detail_fluorescence" class="ds_detail_item"><span class="label">Cut: </span><span class="value" id="dcut">Good</span></div>
				<div id="detail_measurements" class="ds_detail_item"><span class="label">Fluorescence: </span><span class="value OneLinkNoTx" id="dculet">53.4</span></div>
				<div id="detail_lxw" class="ds_detail_item"><span class="label">Lab: </span><span class="value OneLinkNoTx" id="dcert">Good</span></div>
			</div>
			<div id="detail_certlab" class="ds_detail_report_container"> <span class="value" id="cert-file-not-available"></span> </div>
			<div class="ds_detail_shipping_container">
				<div class="ds_detail_item" id="detail_shippingloose"> <span class="label">Loose diamond: </span><span id="detail_shippingloose_value" class="value">Call</span> </div>
				<div class="ds_detail_item" id="detail_shippingjewelry"><span class="label">Set in jewelry: </span> <span id="detail_shippingjewelry_value" class="value">Call</span> </div>
				<div class="set_contact_info"><?php  echo $contacts_info ?></div>
			</div>
		</div>
	</div>
	<div class="clear"></div>
</div>
