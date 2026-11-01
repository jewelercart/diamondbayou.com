<link href="<?php echo SITE_URL; ?>css/steps_bar_section.css" type="text/css" rel="stylesheet" />
<!-- Datatable CSS -->
<link href='//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css' rel='stylesheet' type='text/css'>
<!-- The page header already loads jQuery 1.11.3 plus the site plugins ($.cookies, $.ui, flexigrid).
     Loading another jQuery here replaced them and broke the workbench sliders. -->
<!-- Datatable JS -->
<script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<style>
.txtsmall{color:#000;font-weight:700}
.search{color:#000;font-weight:700}
.ringbox a{color:#000;font-weight:700}
.ui-slider{height:25px}
.maxCt{margin:0 -62px 5px 0}
.minPr{margin:0 0 0 -10px}
.sliderSetRow label{margin-bottom:15px}
.clrTb{width:100%;margin:20px 0 20px 0px;position:static}
.w50px{border:1px solid #ccc;padding:2px;text-align:center}
.flexigrid div.bDiv table.autoht{width:840px!important}
#advancesearch table{width:100%}
#polishrow,#symmetryrow,#depthrow,#tablerow,#flurorow{float:left;width:30%;margin:0 28px 10px 0;height:100px}
.set_filter_margin{margin:0 39px 0 6px !important}
.setValueTable tbody tr td{width:100px;display:inline-block}
.setValueTable{font-size:12px;margin:6px -10px 8px -11px}
.setValueTable tbody tr td:first-child{text-align:left;width:12px;float:left;margin-left:7px}
.setValueTable tbody tr td:last-child{text-align:right;width:12px;float:right;margin-right:-16px}
.left_min{margin:-4px 0 10px -6px}
.right_max{margin:0 -9px 3px 0}
.flourValueTable{font-size:12px;margin:0 0 4px -18px}
.flourValueTable tr td{padding:0 6px 6px 2px;text-align:left}
.flourValueTable tbody tr td:last-child{text-align:right;width:12px;float:right;margin-right:-6px}
.flourValueTable tbody tr td:first-child{display:inline-block;margin:-7px 0 0}
.toggle_box_bk{float:right;width:50%;text-align:right;margin:-10px -10px 0 0}
.slider_handle_bg{background:#ccc!important}
.set_slider_bg{background:transparent!important}
.cutslider_lines{z-index:999;position:absolute}
.cutslider_lines li{display:inline-block;border-right:1px solid #F9999B;width:1px;height:8px;margin:0 40px 7px}
.colorslide_lines li{margin:0px 12px 5px 14px !important}
.clarity_slide_lines li{margin:0 12px 5px 10px !important}
.flourslider_lines li{margin:0 24px -3px 38px !important}
.flourslider_lines{margin:-8px 0 0 -5px}
.carat_max{border:1px solid #ccc}
.sliderSetRow .clrTb tr td{padding:0 12px 0 0}
.sliderSetRow .clrTb tr td:nth-of-type(4){padding:0 9px 0 0}
.sliderSetRow .clrTb tr td:nth-of-type(5){padding:0 7px 0 0}
.sliderSetRow .clrTb tr td:nth-of-type(6){padding:0 4px 0 0}
.sliderSetRow .clrTb tr td:nth-of-type(7){padding:0 4px 0 0}
.sliderSetRow .clrTb tr td:nth-of-type(8){padding:0 8px 0 0}
.choose_dmbody .sliderSetRow {width: 32%;margin: 0 5px 0 5px;}
.setColrTable {width: 100%;margin: 19px 0px 19px 0px;}
#sliders {margin-top: 0px;}
.steps_img {border: 1px solid #cccccc;width: 45px;height: 45px;}
/* Keep each filter row independent. Legacy floated columns previously collapsed and
   caused Price/Cut to overlap Color/Clarity. */
.chooseblock_left .slideBlock{display:flex;flex-wrap:wrap;align-items:flex-start;gap:28px;clear:both;width:100%;padding:20px 10px 22px;box-sizing:border-box}
.chooseblock_left .slideBlock .sliderSetRow{float:none;width:calc((100% - 56px)/3);margin:0;box-sizing:border-box;position:relative;min-height:110px}
.chooseblock_left #dbExtraFilters{padding-top:14px}
.chooseblock_left #dbExtraFilters .sliderSetRow{width:calc((100% - 56px)/3)}
.chooseblock_left .sliderSetRow label{display:inline-block;margin:0 0 15px!important}
.chooseblock_left .optionList,.chooseblock_left .clrTb,.chooseblock_left .setColrTable{width:100%;max-width:none;margin-left:0}
.chooseblock_left .minPr{float:left;width:auto;margin:0}
.chooseblock_left .maxCt{float:right;width:auto;margin:0}
.chooseblock_left .carat_max{width:74px;box-sizing:border-box;padding:4px 5px}
.chooseblock_left #carat_vslider,.chooseblock_left #colrs_slider1,.chooseblock_left #sliders,
.chooseblock_left #db_price_slider,.chooseblock_left #db_cut_slider{width:100%;margin:8px 0 0;touch-action:none;pointer-events:auto;cursor:pointer}
.chooseblock_left .noUi-base,.chooseblock_left .noUi-origin,.chooseblock_left .noUi-handle{pointer-events:auto}
#main-body-a.choose_dmbody{position:relative;z-index:2147483000;isolation:isolate}
.main-header:hover{position:relative;z-index:2147483647}
.chooseblock_left .slideBlock,.chooseblock_left .sliderSetRow{position:relative;z-index:2}
.chooseblock_left .db-range-base,.chooseblock_left .db-range-handle{-webkit-user-select:none;user-select:none;touch-action:none;pointer-events:auto}
.db-range-base{position:relative;width:100%;height:8px;background:#d9e0e6;cursor:pointer}
.db-range-connect{position:absolute;top:0;height:8px;background:#f5a0a3}
.db-range-handle{position:absolute;top:50%;width:15px;height:15px;transform:translate(-50%,-50%);border:3px solid #075486;border-radius:4px;background:#fff;cursor:ew-resize;z-index:3;touch-action:none}
.chooseblock_left .cutslider_lines{left:0;width:100%;margin-left:0;padding-left:0;pointer-events:none}
@media (max-width:767px){
	.chooseblock_left .slideBlock{display:block;padding-left:15px;padding-right:15px}
	.chooseblock_left .slideBlock .sliderSetRow,.chooseblock_left #dbExtraFilters .sliderSetRow{width:100%;margin:0 0 28px}
}
</style>
<?php
$shape = view_shape_value($img, isset($details['shape'])?$details['shape']:'');
// Exclude invalid supplier outliers from the customer-facing carat filter.
$ui_carat_min = isset($option) && $option === 'addtoring' ? 0.50 : 0.07;
$ui_carat_max = 15.00;
$ui_carat_start = max($ui_carat_min, min($ui_carat_max, (float) $carat_mstart));
$ui_carat_end = max($ui_carat_start, min($ui_carat_max, (float) $carat_mend));
?>
<script>
$(document).ready(function () {
	// These advanced-option inputs are not on every version of this page; a missing one
	// would throw here and stop the diamond grid below from initialising.
	if($('#depth_minx').length && $('#depth_maxs').length) set_input_fields_value('depth_minx', 'depth_maxs');
	if($('#table_mins').length && $('#table_maxs').length) set_input_fields_value('table_mins', 'table_maxs');

	// Legacy header/menu styles can reserve the hidden mega-menu height above this page.
	// Pull the builder directly below the visible desktop navigation only when that gap exists.
	function compactBuilderTopGap() {
		var main = document.getElementById('main-body-a');
		var nav = document.querySelector('.main-header .nav-col');
		if (!main || !nav) return;
		main.style.marginTop = '0px';
		var gap = main.getBoundingClientRect().top - nav.getBoundingClientRect().bottom;
		if (gap > 80) main.style.marginTop = '-' + Math.round(gap - 12) + 'px';
	}
	compactBuilderTopGap();
	$(window).on('load resize', compactBuilderTopGap);
});
</script>
<div id="main-body-a" class="choose_dmbody">
	<div class="diamond_block">
		<?php if(!empty($setting_ring_id)){ ?>
			<br>
			<div id="Filters">
				<div id="Funnel">
					<ul class="funnel-container" data-share-link="">
						<li class="funnel-step">
							<div class="funnel-step-container">
								<span class="funnel-step-content">1<span class="title_1"><a id="SettingFunnel" style="text-decoration:none;cursor:pointer" container="#WidePane" href="#"><span style="padding-left:0px !important">CHOOSE A</span><br>SETTING</a></span>
								<span class="edit_1"></span>
								<span class="img_1">
								<a href="<?php echo $view_link; ?>" id="SettingFunnel_ImageView" beforeprocessfn="JamesAllen.Engagement.DeletePagePosition" container="#WidePane">
								<img class="steps_img" src="<?php echo $setting_image; ?>" alt="setting_image" onerror="this.onerror=null;var s=document.querySelector('.setting_bk .leftimg img');this.src=(s&&s.src&&s.src!==this.src)?s.src:'<?php echo SITE_URL; ?>img/page_img/no_image.jpg';"></a>
								</span>
								<span class="price_1"><span class="">$<?php echo $setting_price; ?></span></span>
								<span class="change_1"><span style=""><a id="SettingFunnel_View" class="viewchange" href="<?php echo $view_link; ?>" beforeprocessfn="JamesAllen.Engagement.DeletePagePosition" container="#WidePane">View</a> | <a id="SettingFunnel_Remove" href="<?php echo SITE_URL; ?>engagement/remove_unique_setting" class="viewchange"container="#WidePane">Remove</a></span></span></span>
							</div>
						</li>
						<li data-shipping-date="" class="funnel-step">
							<div class="funnel-step-container"><span class="funnel-step-content">2<span class="title_2"><a id="DiamondFunnel" beforeprocessfn="JamesAllen.Engagement.DeletePagePosition" container="#WidePane" href="#"><span style="padding-left:0px !important">CHOOSE A</span><br>
							DIAMOND</a></span><span class="nodiamond2"></span></span></div>
						</li>
						<li class="funnel-step">
							<div class="funnel-step-container"><span class="funnel-step-content">3</span><span onClick="JSite.Hijax.Manager.Load('/complete-ring/');" class="complete-ring completeFunnel"></span><span class="title_3"><a id="CompleteFunnel" container="#WidePane" style="cursor:default"><span style="padding-left:0px !important">REVIEW</span><br>
							COMPLETE RING </a></span><span class="img_3"></span><span class="price_3"></span></div>
						</li>
					</ul>
				</div>
			</div>
			<br><br>
		<?php } ?>
		<div class="leftdm_box chooseblock_left">
			<div class="breadcrumb_list">
				<span></span><a href="<?php echo SITE_URL; ?>">Home</a>
				<span></span><a href="#">Diamonds</a>
				<span></span><a href="<?php echo SITE_URL; ?>engagement/search">Build Your Own Ring</a>
				<span></span><a href="#">Choose a Diamond</a>
				<div class="clear"></div>        
			</div>
			<div class="clear"></div>
			<div class="leftbox_content">
				<div class="leftbox_heading">My Workbench</div>
				<div class="clear"></div>
				<div class="slideBlock">
					<div class="sliderSetRow col-sm-4">
						<div style="padding-bottom: 20px;"><label>Carat</label> <img src="<?php echo UNITED_IMGSV; ?>quest_mark.jpg" alt="quest_mark"></div>
						<div>
							<table class="optionList">
								<tr>
									<td colspan="2">
										<div class="minPr">
											<input type="text" value="<?php echo number_format($ui_carat_start, 2, '.', ''); ?>" id="caratmin" class="carat_max" onchange="dbCaratInputChanged()" />
										</div>
										<div class="maxCt">
											<input type="text" value="<?php echo number_format($ui_carat_end, 2, '.', ''); ?>" id="caratmax" class="carat_max" onchange="dbCaratInputChanged()">
										</div>
										<div class="clear"></div>
									</td>
								</tr>
							</table>
						</div>
						<div id="carat_vslider"></div>
					</div>
					<div class="sliderSetRow col-sm-4">
						<label>Color</label> <img src="<?php echo UNITED_IMGSV; ?>quest_mark.jpg" alt="quest_mark">
						<div>
							<table class="setColrTable">
								<tr>
									<td>L</td>
									<td>K</td>
									<td>J</td>
									<td>I</td>
									<td>H</td>
									<td>G</td>
									<td>F</td>
									<td>E</td>
									<td>D</td>
								</tr>
							</table>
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
						<div id="colrs_slider1"></div>
					</div>
					<div class="sliderSetRow col-sm-4">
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
						<ul class="cutslider_lines clarity_slide_lines">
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
				<div class="slideBlock" id="dbExtraFilters">
					<div class="sliderSetRow col-sm-4">
						<div style="padding-bottom: 20px;"><label>Price</label></div>
						<div>
							<table class="optionList">
								<tr>
									<td colspan="2">
										<div class="minPr"><input type="text" id="dbPriceMin" class="carat_max" value="$150" /></div>
										<div class="maxCt"><input type="text" id="dbPriceMax" class="carat_max" value="$999,999" /></div>
										<div class="clear"></div>
									</td>
								</tr>
							</table>
						</div>
						<div id="db_price_slider"></div>
					</div>
				</div>
				<div class="clear"></div><br><br>
				<div id="advanced_search">
					<div class="viewadvance_options">
						<div id="advancesearch">
							<div class="clearfix"></div>
						</div>
						<div class="clear"></div>
						<div class="adOption">
							<a href="#javascript;" id="viewAvanceOption">View Advanced Options</a>
						</div>
						<div class="clear"></div>
					</div>
				</div>
				<div class="clear"></div>
			</div>
			<div class="clear"></div>
		</div>
		<div class="rightdm_box">
			<div class="rightbox_head">Workbench</div>
			<?php echo $work_bench; ?> <br>
			<div style="float:left; padding-left:18px; display:none; font-size:" class="left_select_ring_menu">
				<?php if(isset($details) && $details){ ?>
					<div>
						<h4 class="textcenter"><font class="bgblue">Your Diamond</font></h4>
					</div>
					<div>
						<table width="220" cellpadding="0" cellspacing="0" style="border: 1px solid #e9e9e9;">
							<tbody>
								<tr>
									<td width="60"><img src="<?php echo config_item('base_url')?>images/diamonds/<?php echo strtolower($shape);?>.jpg"></td>
									<td width="160">
										<table cellpadding="0" cellspacing="0" border="0" width="100%">
											<tbody>
												<tr class=" font9px">
													<td align="right">Lot #: </td>
													<td align="left">&nbsp;<?php echo $details['lot'] ;?></td>
												</tr>
												<tr class=" font9px">
													<td align="right">Shape : </td>
													<td align="left">&nbsp;<?php echo $shape; ?></td>
												</tr>
												<tr class=" font9px">
													<td align="right">Carat : </td>
													<td align="left">&nbsp;<?php echo $details['carat']; ?></td>
												</tr>
												<tr class=" font9px">
													<td align="right">Price : </td>
													<td align="left">&nbsp;<?php echo $details['price']; ?></td>
												</tr>
											</tbody>
										</table>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					<div class="dbr"></div>
				<?php } ?>
				<div style=" padding-bottom: 20px;  font-size: 15px;"  class="textcenter font12 "><font style="    float: left; font-size: 22px;padding-bottom: 20px;padding-top: 10px;text-decoration: underline; color:#FFFFFF;" >Select Your Ring:</font></div>
				<div class="dbr"></div>
				<div class="bigcontainerL marginauto">
					<div class="floatmy Pave">
						<input id="marktchk" type="checkbox" onclick="getringresults();viewZkorStyle()" >
						<label for="marktchk"><a class="hiddendiv" ></a></label>
					</div>
					<div class="clear"></div>
					<div class="floatmy w60px textcenter">
						<label for="marktchk">Zkor Collection </label>
					</div>
					<div class="clear"></div>
					<div class="clear"></div>
				</div>
				<div class="bigcontainerL marginauto">
					<div class="floatmy Pave">
						<input id="markUnchk" type="checkbox" onclick="getringresults();viewZkorStyle()" />
						<label for="markUnchk"><a class="hiddendiv" ></a></label>
					</div>
					<div class="clear"></div>
					<div class="floatmy w60px textcenter">
						<label for="markUnchk">Unique Collection </label>
					</div>
					<div class="clear"></div>
					<div class="clear"></div>
				</div>
				<style>
				.floatmy{color:#FFF;float:left;font-family:verdana;font-size:12px;padding-left:0}
				</style>
				<div class="dbr"></div>
				<div style="padding-bottom: 20px; font-size: 15px; padding-top: 10px;" class="textcenter font12 "><font style="float:left; font-size:16px; padding-bottom:10px;"  class="bgblue1">Select setting style(s)</font></div>
				<div class="dbr"></div>
				<div id="zkrCollection" class="bigcontainerL marginauto">
					<div class="floatmy Pave">
						<input id="pavsechk" type="checkbox" onclick="getringresults()" checked >
						<label for="pavsechk"><a class="hiddendiv" ></a></label>
					</div>
					<div id="solitaire" class="floatmy solitaire">
						<input id="solitairechk" type="checkbox" onclick="getringresults()" checked>
						<label for="solitairechk"><a class="hiddendiv" ></a></label>
					</div>
					<div id="sidestones" class="floatmy sidestones">
						<input id="sidestoneschk" type="checkbox" onclick="getringresults()" checked>
						<label for="sidestoneschk"><a class="hiddendiv" ></a></label>
					</div>
					<div class="clear"></div>
					<div class="floatmy w60px textcenter">
						<label for="pavsechk">Pave</label>
					</div>
					<div class="floatmy w60px textcenter">
						<label for="solitairechk">Solitaire</label>
					</div>
					<div class="floatmy w60px textcenter">
						<label for="sidestoneschk">Sidestone</label>
					</div>
					<div class="clear"></div>
					<div class="floatmy Threestone">
						<input id="threestonechk" type="checkbox" onclick="getringresults()" checked >
						<label for="threestonechk"><a class="hiddendiv" ></a></label>
					</div>
					<div id="halo" class="floatmy halo">
						<input id="halochk" type="checkbox" onclick="getringresults()" checked>
						<label for="halochk"><a class="hiddendiv" ></a></label>
					</div>
					<div id="mathing" class="floatmy mathing">
						<input id="mathingchk" type="checkbox" onclick="getringresults()" checked="checked">
						<label for="mathingchk"><a class="hiddendiv" ></a></label>
					</div>
					<div class="clear"></div>
					<div style=" color:#666666" class="floatmy w60px textcenter">
						<label for="threestonechk">Three Stone Rings</label>
					</div>
					<div class="floatmy w60px textcenter">
						<label for="halochk">Halo</label>
					</div>
					<div class="floatmy w60px textcenter">
						<label for="mathingchk">Matching Sets</label>
					</div>
					<div class="clear"></div>
					<div class="floatmy halo">
						<input id="anniversarychk" type="checkbox" onclick="getringresults()" checked >
						<label for="anniversarychk"><a class="hiddendiv" ></a></label>
					</div>
					<div class="floatmy weddingband">
						<input id="weddingbandchk" type="checkbox" onclick="getringresults()" checked >
						<label for="weddingbandchk"><a class="hiddendiv" ></a></label>
					</div>
					<div class="clear"></div>
					<div class="floatmy w60px textcenter">
						<label for="anniversarychk">Annive-<br />
						rsary</label>
					</div>
					<div class="floatmy w60px textcenter">
						<label for="weddingbandchk">Wedding Band</label>
					</div>
					<div class="clear"></div>
				</div>
				<div id="uniqueCollection" class="bigcontainerL marginauto" style="display:none;">
					<div class="floatmy Pave">
						<input id="classick" type="checkbox" onclick="getringresults()" checked >
						<label for="classick"><a class="hiddendiv" ></a></label>
					</div>
					<div id="solitaire" class="floatmy sidestones">
						<input id="sidestck" type="checkbox" onclick="getringresults()" checked>
						<label for="sidestck"><a class="hiddendiv" ></a></label>
					</div>
					<div id="sidestones" class="floatmy sidestones">
						<input id="petite" type="checkbox" onclick="getringresults()" checked>
						<label for="petite"><a class="hiddendiv" ></a></label>
					</div>
					<div class="clear"></div>
					<div class="floatmy w60px textcenter">
						<label for="classick">Classic</label>
					</div>
					<div class="floatmy w60px textcenter">
						<label for="sidestck">Sidestone</label>
					</div>
					<div class="floatmy w60px textcenter">
						<label for="petite">Petite</label>
					</div>
					<div class="clear"></div>
					<div class="floatmy halo">
						<input id="halock" type="checkbox" onclick="getringresults()" checked >
						<label for="halock"><a class="hiddendiv" ></a></label>
					</div>
					<div id="halo" class="floatmy Threestone">
						<input id="thstoneck" type="checkbox" onclick="getringresults()" checked>
						<label for="thstoneck"><a class="hiddendiv" ></a></label>
					</div>
					<div id="mathing" class="floatmy mathing">
						<input id="bridalck" type="checkbox" onclick="getringresults()" checked="checked">
						<label for="bridalck"><a class="hiddendiv" ></a></label>
					</div>
					<div class="clear"></div>
					<div style=" color:#666666" class="floatmy w60px textcenter">
						<label for="halock">Halo</label>
					</div>
					<div class="floatmy w60px textcenter">
						<label for="thstoneck">Three Stone</label>
					</div>
					<div class="floatmy w60px textcenter">
						<label for="bridalck">Bridal</label>
					</div>
					<div class="clear"></div>
					<div class="floatmy solitaire">
						<input id="solitairck" type="checkbox" onclick="getringresults()" checked >
						<label for="solitairck"><a class="hiddendiv" ></a></label>
					</div>
					<div id="halo" class="floatmy halo">
						<input id="antiquck" type="checkbox" onclick="getringresults()" checked>
						<label for="antiquck"><a class="hiddendiv" ></a></label>
					</div>
					<div id="mathing" class="floatmy mathing">
						<input id="colorstck" type="checkbox" onclick="getringresults()" checked="checked">
						<label for="colorstck"><a class="hiddendiv" ></a></label>
					</div>
					<div class="clear"></div>
					<div style=" color:#666666" class="floatmy w60px textcenter">
						<label for="solitairck">Solitaire</label>
					</div>
					<div class="floatmy w60px textcenter">
						<label for="antiquck">Antique</label>
					</div>
					<div class="floatmy w60px textcenter">
						<label for="colorstck">Color Stones</label>
					</div>
					<div class="clear"></div>
					<div class="floatmy Threestone">
						<input id="fancyck" type="checkbox" onclick="getringresults()" checked >
						<label for="fancyck"><a class="hiddendiv" ></a></label>
					</div>
					<div id="halo" class="floatmy halo">
						<input id="semimountck" type="checkbox" onclick="getringresults()" checked>
						<label for="semimountck"><a class="hiddendiv" ></a></label>
					</div>
					<div id="mathing" class="floatmy mathing">
						<input id="engragck" type="checkbox" onclick="getringresults()" checked="checked">
						<label for="engragck"><a class="hiddendiv" ></a></label>
					</div>
					<div class="clear"></div>
					<div style=" color:#666666" class="floatmy w60px textcenter">
						<label for="fancyck">Fancy</label>
					</div>
					<div class="floatmy w60px textcenter">
						<label for="semimountck">Semi Mount</label>
					</div>
					<div class="floatmy w60px textcenter">
						<label for="engragck">Engraved</label>
					</div>
					<div class="clear"></div>
					<div class="clear"></div>
					<div class="clear"></div>
				</div>
				<br>
				<div class="textcenter font12 "><font style="float:left; font-size:16px; padding-bottom:10px; color:#000000" class="bgblue1">Select Metal Type(s)</font></div>
				<div><br></div>
				<div class="bigcontainerL marginauto">
					<div class="floatmy patinum">
						<input id="patinumchk" type="checkbox"  onclick="getringresults()" checked >
						<label for="patinumchk"><a class="hiddendiv" ></a></label>
					</div>
					<div id="gold" class="floatmy goldring">
						<input id="goldchk" type="checkbox"  onclick="getringresults()">
						<label for="goldchk"><a class="hiddendiv" ></a></label>
					</div>
					<div id="whitegold" class="floatmy whitegold">
						<input id="whitegoldchk" type="checkbox"  onclick="getringresults()" checked>
						<label for="whitegoldchk"><a class="hiddendiv" ></a></label>
					</div>
					<div class="clear"></div>
					<div class="floatmy w60px textcenter">
						<label for="patinumchk">Platinum</label>
					</div>
					<div class="floatmy w60px textcenter">
						<label for="goldchk">Gold</label>
					</div>
					<div class="floatmy w60px textcenter">
						<label for="whitegoldchk">White Gold</label>
					</div>
					<div class="clear"></div>
				</div>
				<br>
				<div class="textcenter font12 "><font class="bgblue1">Setting Price</font></div>
				<br>
				<div class="bigcontainerL marginauto">
					<table>
						<tr>
							<td colspan="2"><div id='pricerange' class='ui-slider-2'>
							<div class='ui-slider-handle'></div>
							<div class='ui-slider-handle' style="left: 168px;"></div>
							</div></td>
						</tr>
						<tr>
							<td align="left"><small>Min</small>
							<input type="text" value="<?php echo $minprice;?>" id="pricerange1" name="pricerange1" class="w50px price"></td>
							<td align="right"><small>Max</small>
							<input type="text" value="<?php echo $maxprice;?>" id="pricerange2" name="pricerange2" class="w50px price"></td>
						</tr>
					</table>
				</div>
				<br>
				<div style="color:#FFFFFF" class=""> Select Shape
					<select name="shape" id="ringshape" onchange="getringresults()">
						<option value="all" selected>All Shapes</option>
						<option value="Round">Round</option>
						<option value="Princess">Princess</option>
						<option value="Radiant">Radiant</option>
						<option value="Emerald">Emerald</option>
						<option value="Ascher">Ascher</option>
						<option value="Oval">Oval</option>
						<option value="Marquise">Marquise</option>
						<option value="Pear shape">Pear shape</option>
						<option value="Heart">Heart</option>
						<option value="Cushion">Cushion</option>
					</select>
				</div>
			</div>
		</div>
		<div class="clear"></div>
		<div class="col-sm-9">
			<div class="searchBox">
				<div class="compare_section leftBox">
					<div class="dlHead">Diamond Comparison</div>
					<div class="rmall_st">Remove ALL &nbsp;
						<input type="checkbox" id="remov_all" name="remov_all" value="Y">
					</div>
					<ul id="compList">
						<li><a href="">Type</a></li>
						<li><a href="">Shape</a></li>
						<li><a href="">Carat</a></li>
						<li><a href="">Color</a></li>
						<li><a href="">Clarity</a></li>
						<li><a href="">Lab Cut Grade</a></li>
						<li><a href="">Price</a></li>
						<li><a href="">Wire</a></li>
						<li><a href="">Details</a></li>
						<li><a href="">Compare</a></li>
					</ul>
					<div class="clear"></div>
					<div class="chDiamond">Choose Diamonds to Compare</div>
				
				
					<style>
		table#diamond_grid tbody tr{width:33.33%;float:left;min-height:350px;height:100%;max-height:350px;background:#fff}
		table#diamond_grid .diamond_result_content{padding:0;margin:5px}
		table#diamond_grid .diamond_result_content h4{font-size:12px;padding:5px 0;height:65px}
		table#diamond_grid tbody tr{background-color:transparent}
		table.dataTable.stripe tbody tr.odd,table.dataTable.display tbody tr.odd{background-color:transparent}
		table.dataTable.display tbody tr.odd>.sorting_1,table.dataTable.order-column.stripe tbody tr.odd>.sorting_1{background-color:#fff}
		.overlay-quick-view{left:30%;font-size:12px}
		.overlay-details-view{left:20%;font-size:12px;font-weight:700;padding:15px 5px}
		.hover-jewelery-img-area{padding:5px 0;text-align:center;min-height:193px}
		table.dataTable.row-border tbody th,table.dataTable.row-border tbody td,table.dataTable.display tbody th,table.dataTable.display tbody td{border-top:none}
		img.detl-img1{width:190px;height:183px}
		img.detl-img2{width:190px;height:183px;display:none}
		table#diamond_grid .modal-header h4{font-size:initial;padding:initial;height:auto}
		table#diamond_grid .add-to-cart-1 table thead tr{width:initial;float:none;height:unset}
		table#diamond_grid .add_tocart_btn{padding:5px 10px}
		.main_item_price{padding:10px}
		@media only screen and (device-width: 768px) {
		.result_page_right{width:100%}
		table#diamond_grid tbody tr{width:50%;min-height:100%;height:100%;max-height:100%}
		img.detl-img2{width:182px;border:solid 1px #ECECEC;opacity:0;position:absolute;top:0;left:0}
		img.detl-img2:hover{width:182px;border:solid 1px #ECECEC;opacity:1;position:absolute;top:0;left:0;height:182px}
		table#diamond_grid .modal-header h4{font-size:initial;padding:initial;height:auto}
		table#diamond_grid .add-to-cart-1 table thead tr{width:initial;float:none;height:unset}
		}
		@media only screen and (min-device-width: 481px) and (max-device-width: 1024px) and (orientation:portrait) {
		.result_page_right{width:100%}
		table#diamond_grid tbody tr{width:50%;min-height:100%;height:100%;max-height:100%}
		img.detl-img2:hover{width:182px;border:solid 1px #ECECEC;opacity:1;position:absolute;top:0;left:0;height:182px}
		table#diamond_grid .modal-header h4{font-size:initial;padding:initial;height:auto}
		table#diamond_grid .add-to-cart-1 table thead tr{width:initial;float:none;height:unset}
		}
		@media only screen and (min-device-width: 481px) and (max-device-width: 1024px) and (orientation:landscape) {
		.result_page_right{width:100%}
		table#diamond_grid tbody tr{width:50%;min-height:100%;height:100%;max-height:100%}
		img.detl-img2:hover{width:182px;border:solid 1px #ECECEC;opacity:1;position:absolute;top:0;left:0;height:182px}
		table#diamond_grid .modal-header h4{font-size:initial;padding:initial;height:auto}
		table#diamond_grid .add-to-cart-1 table thead tr{width:initial;float:none;height:unset}
		}
		@media (max-width: 767px) {
		table#diamond_grid .diamond_result_content{border:1px solid #cacc0c}
		.result_page_right{width:100%}
		table#diamond_grid tbody tr{width:100%;float:none;min-height:auto;height:auto;max-height:auto;background:#fff}
		img.detl-img2:hover{width:182px;border:solid 1px #ECECEC;opacity:1;position:absolute;top:0;left:0;height:182px}
		table#diamond_grid .modal-header h4{font-size:initial;padding:initial;height:auto}
		table#diamond_grid .add-to-cart-1 table thead tr{width:initial;float:none;height:unset}
		}
		</style>
		<div class="col-sm-12 ">
			<div class="col-sm-5 set_page_subhead"></div>
			<div class="col-sm-5 pull-right text-right"></div>
			<div class="clear"></div>
			<table id="diamond_grid" class="display" style="width:100%">
				<thead>
					<tr>
						<th width="100%" style="display:none;">Details</th>
					</tr>
				</thead>
				<tfoot>
					<tr>
						<th style="display:none;">Details</th>
					</tr>
				</tfoot>
			</table>
		</div>
			
				</div>
				<div class="clear"></div>
			</div>
			<div class="clear"></div>
			<div>
				<div id="diamond_grid_legacy"></div>
			</div>
		</div>
		<div class="col-sm-3">
			<div class="detaildmBk"><br>
				<div id="vdiamond_detail" class="fancycolorBk"> 
					<div id="sorting_box"> <?php echo defaultView(); ?></div>
				</div>
				<div class="clear"></div>
				<div id="defaults_button" style="display:none;">
					<?php echo defaultView(); ?>
					<div class="clear"></div>
				</div>
			</div>
		</div>
		<div class="clear"></div>
	</div>
	<div style="margin:0 auto; width:970px;">
		<div style="float:left; padding-left:03px;" id="line_3"></div>
		<div id="free_left"></div>
		<div id="free_right"></div>
		<input type="hidden" id="hlot" name="hlot" value="<?php echo isset($lot) ? $lot : 0 ;?>"/>
		<div class="clear"></div>
	</div>
	<script src="<?php echo SITE_URL; ?>js/noslider_js_function.js?v=0.5"></script>
	<script>
	
	
	// The sliders (noslider_js_function.js) call slidersearchdiamondslist(), which only knows the
	// legacy flexigrid. This page lists diamonds in a DataTable, so reload that instead.
	var dbSliderMoved = false, dbReloadTimer = null;
	var dbColorGrades   = ['L','K','J','I','H','G','F','E','D'];
	var dbClarityGrades = ['I1','SI3','SI2','SI1','VS2','VS1','VVS2','VVS1','FL','IF'];
	function dbSliderGrades(sliderId, grades){
		var el = document.getElementById(sliderId);
		if(!el || !el.noUiSlider) return '';
		var v = el.noUiSlider.get(), last = grades.length - 1;
		var lo = Math.round(parseFloat(v[0]) / 2);
		var hi = parseFloat(v[1]) >= 17.5 ? last : Math.round(parseFloat(v[1]) / 2) - 1;
		lo = Math.max(0, Math.min(last, lo));
		hi = Math.max(lo, Math.min(last, hi));
		return (lo === 0 && hi === last) ? '' : grades.slice(lo, hi + 1).join(',');
	}
	window.slidersearchdiamondslist = function(){
		if(!dbSliderMoved) return;
		clearTimeout(dbReloadTimer);
		dbReloadTimer = setTimeout(function(){
			if($.fn.DataTable.isDataTable('#diamond_grid')) $('#diamond_grid').DataTable().ajax.reload();
		}, 300);
	};
	// Typing in the carat boxes moves the slider and reloads the diamonds.
	function dbCaratInputChanged(){
		var el = document.getElementById('carat_vslider');
		if(!el || !el.noUiSlider) return;
		var lo = parseFloat($('#caratmin').val()), hi = parseFloat($('#caratmax').val());
		var cur = el.noUiSlider.get(), rangeMin = parseFloat(cur[0]), rangeMax = parseFloat(cur[1]);
		if(isNaN(lo)) lo = rangeMin;
		if(isNaN(hi)) hi = rangeMax;
		if(lo > hi){ var tmp = lo; lo = hi; hi = tmp; }
		el.noUiSlider.set([lo, hi]);
		dbSliderMoved = true;
		window.slidersearchdiamondslist();
	}
	function dbBindCoreSliders(){
		['carat_vslider','colrs_slider1','sliders'].forEach(function(id){
			var el = document.getElementById(id);
			if(el && el.noUiSlider) el.noUiSlider.on('change', function(){ dbSliderMoved = true; window.slidersearchdiamondslist(); });
		});
	}

	// ---- Price and Cut sliders (same filters as the earring / three-stone diamond search) ----
	var dbPriceMoved = false, dbCutMoved = false;
	var dbCutNames = ['GOOD', 'VERY GOOD', 'EXCELLENT'];
	function dbMoney(n){ return '$' + Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ','); }
	function dbMoneyNumber(v){ return parseFloat(String(v).replace(/[^0-9.]/g, '')); }
	function dbCreateRange(el, start, min, max, step){
		if(!el || el.noUiSlider) return;
		el.innerHTML = '<div class="db-range-base"><div class="db-range-connect"></div><button type="button" class="db-range-handle db-lower" aria-label="Minimum"></button><button type="button" class="db-range-handle db-upper" aria-label="Maximum"></button></div>';
		var base = el.firstChild, connect = base.children[0], handles = [base.children[1], base.children[2]];
		var startMin = Number(start[0]), startMax = Number(start[1]);
		if(!isFinite(startMin)) startMin = min;
		if(!isFinite(startMax)) startMax = max;
		var values = [startMin, startMax], events = {update:[], change:[]}, dragging = null;
		function clamp(v, index){
			v = Math.max(min, Math.min(max, Number(v)));
			v = Math.round((v - min) / step) * step + min;
			if(index === 0) v = Math.min(v, values[1]);
			if(index === 1) v = Math.max(v, values[0]);
			return Number(v.toFixed(step < 1 ? 2 : 0));
		}
		function percent(v){ return ((v - min) / (max - min)) * 100; }
		function render(fireChange){
			var lo = percent(values[0]), hi = percent(values[1]);
			handles[0].style.left = lo + '%'; handles[1].style.left = hi + '%';
			connect.style.left = lo + '%'; connect.style.width = (hi - lo) + '%';
			events.update.forEach(function(fn){ fn([String(values[0]), String(values[1])]); });
			if(fireChange) events.change.forEach(function(fn){ fn([String(values[0]), String(values[1])]); });
		}
		function valueAt(clientX){
			var rect = base.getBoundingClientRect();
			return min + Math.max(0, Math.min(1, (clientX - rect.left) / rect.width)) * (max - min);
		}
		function move(clientX){ values[dragging] = clamp(valueAt(clientX), dragging); render(false); }
		function beginDrag(index, clientX){ dragging = index; move(clientX); }
		function endDrag(clientX){
			if(dragging === null) return;
			if(clientX !== undefined) move(clientX);
			dragging = null; render(true);
		}
		function moveNearest(clientX){
			var v = valueAt(clientX), index = Math.abs(v-values[0]) <= Math.abs(v-values[1]) ? 0 : 1;
			values[index] = clamp(v, index); render(true);
		}
		if(window.PointerEvent){
			handles.forEach(function(handle, index){
				handle.addEventListener('pointerdown', function(e){
					handle.setPointerCapture(e.pointerId);
					beginDrag(index, e.clientX);
					e.preventDefault(); e.stopPropagation();
				});
				handle.addEventListener('pointermove', function(e){ if(dragging === index){ move(e.clientX); e.preventDefault(); } });
				handle.addEventListener('pointerup', function(e){ if(dragging === index){ endDrag(e.clientX); e.preventDefault(); } });
				handle.addEventListener('pointercancel', function(e){ if(dragging === index) endDrag(); });
			});
			base.addEventListener('pointerdown', function(e){
				if(e.target !== base && e.target !== connect) return;
				moveNearest(e.clientX); e.preventDefault(); e.stopPropagation();
			});
		}else{
			handles.forEach(function(handle, index){
				handle.addEventListener('mousedown', function(e){ beginDrag(index, e.clientX); e.preventDefault(); e.stopPropagation(); });
				handle.addEventListener('touchstart', function(e){ beginDrag(index, e.touches[0].clientX); e.preventDefault(); e.stopPropagation(); }, {passive:false});
			});
			document.addEventListener('mousemove', function(e){ if(dragging !== null){ move(e.clientX); e.preventDefault(); } });
			document.addEventListener('mouseup', function(e){ endDrag(e.clientX); });
			document.addEventListener('touchmove', function(e){ if(dragging !== null){ move(e.touches[0].clientX); e.preventDefault(); } }, {passive:false});
			document.addEventListener('touchend', function(e){ endDrag(e.changedTouches.length ? e.changedTouches[0].clientX : undefined); });
			base.addEventListener('mousedown', function(e){
				if(e.target !== base && e.target !== connect) return;
				moveNearest(e.clientX); e.preventDefault(); e.stopPropagation();
			});
		}
		el.noUiSlider = {
			get:function(){ return [String(values[0]), String(values[1])]; },
			set:function(pair){
				if(pair[0] !== null && pair[0] !== undefined) values[0] = clamp(pair[0], 0);
				if(pair[1] !== null && pair[1] !== undefined) values[1] = clamp(pair[1], 1);
				render(false);
			},
			on:function(name, fn){ events[name].push(fn); if(name === 'update') fn([String(values[0]), String(values[1])]); }
		};
		render(false);
	}
	function dbInitExtraSliders(){
		var priceEl = document.getElementById('db_price_slider');
		if(priceEl && !priceEl.noUiSlider){
			dbCreateRange(priceEl, [150, 1000000], 150, 1000000, 50);
			priceEl.noUiSlider.on('update', function(v){
				$('#dbPriceMin').val(dbMoney(v[0]));
				$('#dbPriceMax').val(dbMoney(v[1]));
			});
			priceEl.noUiSlider.on('change', function(){
				dbPriceMoved = true; dbSliderMoved = true; window.slidersearchdiamondslist();
			});
			$('#dbPriceMin, #dbPriceMax').on('change', function(){
				var lo = dbMoneyNumber($('#dbPriceMin').val()), hi = dbMoneyNumber($('#dbPriceMax').val());
				priceEl.noUiSlider.set([isNaN(lo) ? 150 : lo, isNaN(hi) ? 1000000 : hi]);
				dbPriceMoved = true; dbSliderMoved = true; window.slidersearchdiamondslist();
			});
		}
		var cutEl = document.getElementById('db_cut_slider');
		if(cutEl && !cutEl.noUiSlider){
			dbCreateRange(cutEl, [0, 2], 0, 2, 1);
			cutEl.noUiSlider.on('change', function(){
				dbCutMoved = true; dbSliderMoved = true; window.slidersearchdiamondslist();
			});
		}
	}

	function dbInitCoreSliders(){
		var clarityEl = document.getElementById('sliders');
		if(clarityEl && !clarityEl.noUiSlider){
			dbCreateRange(clarityEl, [<?php echo $clarity_start; ?>, <?php echo $clarity_end; ?>], 0, 18, 2);
			clarityEl.noUiSlider.on('update', function(v){ $('#claritymin').val(Math.round(v[0])); $('#claritymax').val(Math.round(v[1])); });
		}
		var colorEl = document.getElementById('colrs_slider1');
		if(colorEl && !colorEl.noUiSlider){
			dbCreateRange(colorEl, [<?php echo $color_start; ?>, <?php echo $color_end; ?>], 0, 18, 2);
			colorEl.noUiSlider.on('update', function(v){ $('#colormin').val(Math.round(v[0])); $('#colormax').val(Math.round(v[1])); });
		}
		var caratEl = document.getElementById('carat_vslider');
		if(caratEl && !caratEl.noUiSlider){
			dbCreateRange(caratEl, [<?php echo $ui_carat_start; ?>, <?php echo $ui_carat_end; ?>], <?php echo $ui_carat_min; ?>, <?php echo $ui_carat_max; ?>, 0.01);
			caratEl.noUiSlider.on('update', function(v){ $('#caratmin').val(parseFloat(v[0]).toFixed(2)); $('#caratmax').val(parseFloat(v[1]).toFixed(2)); });
		}
		dbBindCoreSliders();
	}

	$(function(){
		dbInitCoreSliders();
		dbInitExtraSliders();
	});
	function dbCutList(){
		var el = document.getElementById('db_cut_slider');
		if(!el || !el.noUiSlider) return dbCutNames.join(',');
		var v = el.noUiSlider.get(), lo = Math.round(parseFloat(v[0])), hi = Math.round(parseFloat(v[1]));
		return dbCutNames.slice(lo, hi + 1).join(',');
	}
	function dbPriceValue(which){
		var el = document.getElementById('db_price_slider');
		if(!dbPriceMoved || !el || !el.noUiSlider) return '';
		return Math.round(parseFloat(el.noUiSlider.get()[which]));
	}

	var cut_Excellent    = '';
	var cut_Very_Good    = '';
	var cut_Good         = '';
	var cut_Ideal        = '';
	var cut_Fair         = '';
	var cut_Poor         = '';
	
	
$( document ).ready(function() {
	var dataTable = $('#diamond_grid').DataTable({
		"serverSide": true,
		'processing': true,
		"lengthMenu": [[15, 21, 30, 32, 50, 100, 200], [15, 21, 30, 32, 50, 100, 200]],
		"pageLength": 21,
		'oLanguage': {"sSearch": "Enter Sku Number:", sProcessing: '<div class="loadingplease" id="loadingplease" style="position: fixed;width: 100vw;height: 100vh;top: 0;left: 0;background-color: rgba(255, 255, 255, 0.9);justify-content: center;align-items: center;"> <img src="<?php echo config_item('base_url')?>assets/images/loading.gif" style="padding-top: 90px;max-width: 100%;"></div>'},
		"ajax":{
		    
			url :"<?php echo SITE_URL; ?>diamonds/diamonds_search_realtime1/",
			type: "post",
			'data' : function(data){
				// Bind every AJAX page to the shape in this builder URL, even if
				// another tab changes the session's active ring/shape.
				data.builder_shape = <?php echo json_encode(isset($diashape) ? (string) $diashape : ''); ?>;
				data.builder_setting = <?php echo json_encode(isset($settingsid) ? (string) $settingsid : ''); ?>;
				<?php foreach($resultClr as $colr){ ?>console.log('<?php echo $colr['shape']?>');
				var shape_<?php echo str_replace(' ', '_', $colr['shape']);?>	= '';
				if ($("#shape_<?php echo str_replace(' ', '_', $colr['shape']);?>").is(":checked")){ shape_<?php echo str_replace(' ', '_', $colr['shape']);?> = $("#shape_<?php echo str_replace(' ', '_', $colr['shape']);?>").val(); }
				<?php } ?>
				//------------------------------Clarity-----------------------------------
				var clarity_I1         = '';
				if ($('#clarity_I1').is(":checked")){ clarity_I1 = $('#clarity_I1').val(); }
				var clarity_IF         = '';
				if ($('#clarity_IF').is(":checked")){ clarity_IF = $('#clarity_IF').val(); }
				var clarity_SI1         = '';
				if ($('#clarity_SI1').is(":checked")){ clarity_SI1 = $('#clarity_SI1').val(); }
				var clarity_SI2         = '';
				if ($('#clarity_SI2').is(":checked")){ clarity_SI2 = $('#clarity_SI2').val(); }
				var clarity_SI3         = '';
				if ($('#clarity_SI3').is(":checked")){ clarity_SI3 = $('#clarity_SI3').val(); }
				var clarity_VS1         = '';
				if ($('#clarity_VS1').is(":checked")){ clarity_VS1 = $('#clarity_VS1').val(); }
				var clarity_VS2         = '';
				if ($('#clarity_VS2').is(":checked")){ clarity_VS2 = $('#clarity_VS2').val(); }
				var clarity_VVS1         = '';
				if ($('#clarity_VVS1').is(":checked")){ clarity_VVS1 = $('#clarity_VVS1').val(); }
				var clarity_VVS2         = '';
				if ($('#clarity_VVS2').is(":checked")){ clarity_VVS2 = $('#clarity_VVS2').val(); }
				var clarity_FL         = '';
				if ($('#clarity_FL').is(":checked")){ clarity_FL = $('#clarity_FL').val(); }
				//------------------------------Color-----------------------------------
				var color_D         = '';
				if ($('#color_D').is(":checked")){ color_D = $('#color_D').val(); }
				var color_E         = '';
				if ($('#color_E').is(":checked")){ color_E = $('#color_E').val(); }
				var color_F         = '';
				if ($('#color_F').is(":checked")){ color_F = $('#color_F').val(); }
				var color_G         = '';
				if ($('#color_G').is(":checked")){ color_G = $('#color_G').val(); }
				var color_H         = '';
				if ($('#color_H').is(":checked")){ color_H = $('#color_H').val(); }
				var color_I         = '';
				if ($('#color_I').is(":checked")){ color_I = $('#color_I').val(); }
				var color_J         = '';
				if ($('#color_J').is(":checked")){ color_J = $('#color_J').val(); }
				var color_K         = '';
				if ($('#color_K').is(":checked")){ color_K = $('#color_K').val(); }
				var color_L         = '';
				if ($('#color_L').is(":checked")){ color_L = $('#color_L').val(); }
				var color_M         = '';
				if ($('#color_M').is(":checked")){ color_M = $('#color_M').val(); }
				var color_N         = '';
				if ($('#color_N').is(":checked")){ color_N = $('#color_N').val(); }
				var color_Z         = '';
				if ($('#color_Z').is(":checked")){ color_Z = $('#color_Z').val(); }
				var color_Fancy_Color         = '';
				if ($('#color_Fancy_Color').is(":checked")){ color_Fancy_Color = $('#color_Fancy_Color').val(); }
				//------------------------------Cut-----------------------------------
			/*	var cut_Excellent         = '';
				if ($('#cut_Excellent').is(":checked")){ cut_Excellent = $('#cut_Excellent').val(); }
				var cut_Very_Good         = '';
				if ($('#cut_Very_Good').is(":checked")){ cut_Very_Good = $('#cut_Very_Good').val(); }
				var cut_Good         = '';
				if ($('#cut_Good').is(":checked")){ cut_Good = $('#cut_Good').val(); }
				var cut_Ideal         = '';
				if ($('#cut_Ideal').is(":checked")){ cut_Ideal = $('#cut_Ideal').val(); }
				var cut_Fair         = '';
				if ($('#cut_Fair').is(":checked")){ cut_Fair = $('#cut_Fair').val(); }
				var cut_Poor         = '';
				if ($('#cut_Poor').is(":checked")){ cut_Poor = $('#cut_Poor').val(); }*/
				var diamond_type_V	= '';
				if ($('#diamond_type_V').is(":checked")){ diamond_type_V = $('#diamond_type_V').val(); }
				var diamond_type_S	= '';
				if ($('#diamond_type_S').is(":checked")){ diamond_type_S = $('#diamond_type_S').val(); }
				var sort_by         = '';
				if ($("#sort_by option:selected").val() != ""){ sort_by = $('#sort_by').val(); }
				var carat_min       = $('#caratmin').val();
				var carat_max       = $('#caratmax').val();
				var amount_min      = $('.amount').val();
				var amount_max      = $('.amount2').val();
				var clarity_min     = $('#clarity_min').val();
				var clarity_max     = $('#clarity_max').val();
				
				var color_min     = $('#color_min').val();
				var color_max     = $('#color_max').val();
				// Append to data
				//------------------------------Carat-----------------------------------
				data.carat_min      = carat_min;
				data.color_list     = dbSliderMoved ? dbSliderGrades('colrs_slider1', dbColorGrades) : '';
				data.clarity_list   = dbSliderMoved ? dbSliderGrades('sliders', dbClarityGrades) : '';
				data.carat_max      = carat_max;
				//------------------------------Amount-----------------------------------
				data.amount_min     = dbPriceMoved ? dbPriceValue(0) : amount_min;
				data.amount_max     = dbPriceMoved ? dbPriceValue(1) : amount_max;
				// Fancy shapes are frequently ungraded for Cut; do not exclude them.
				data.cut_list       = '';
				//------------------------------Clarity-----------------------------------
				data.clarity_min    = clarity_min;
				data.clarity_max    = clarity_max;
				//------------------------------Sort by-----------------------------------
				data.sort_by		= sort_by;
				//------------------------------Color-----------------------------------
				data.color_min      = color_min;
				data.color_max      = color_max;
				data.color_D        = color_D;
				data.color_E        = color_E;
				data.color_F        = color_F;
				data.color_G        = color_G;
				data.color_H        = color_H;
				data.color_I        = color_I;
				data.color_J        = color_J;
				data.color_K        = color_K;
				data.color_L        = color_L;
				data.color_M        = color_M;
				data.color_N        = color_N;
				data.color_Z        = color_Z;
				data.color_Fancy_Color	= color_Fancy_Color;
				//------------------------------Cut-----------------------------------
				data.cut_Excellent   = cut_Excellent;
				data.cut_Very_Good   = cut_Very_Good;
				data.cut_Good        = cut_Good;
				data.cut_Ideal		 = cut_Ideal
				data.cut_Fair        = cut_Fair;
				data.cut_Poor        = cut_Poor;
				data.diamond_type_V	 = diamond_type_V;
				data.diamond_type_S	 = diamond_type_S;
				//------------------------------Shape-----------------------------------
				<?php foreach($resultClr as $colr){ ?>
				data.shape_<?php echo str_replace(' ', '_', $colr['shape']);?>	= shape_<?php echo str_replace(' ', '_', $colr['shape']);?>;
				<?php } ?>
				//------------------------------Clarity-----------------------------------
				data.clarity_I1     = clarity_I1;
				data.clarity_IF     = clarity_IF;
				data.clarity_SI1    = clarity_SI1;
				data.clarity_SI2    = clarity_SI2;
				data.clarity_SI3    = clarity_SI3;
				data.clarity_VS1    = clarity_VS1;
				data.clarity_VS2    = clarity_VS2;
				data.clarity_VVS1   = clarity_VVS1;
				data.clarity_VVS2   = clarity_VVS2;
				data.clarity_FL     = clarity_FL;
			},
			error: function(){
				$("#diamond_grid_processing").css("display","none");
			}
		}
	});
	
});
	</script>
</div>
