<?php 
	$overnightPair = $addoption === 'tothreestone' && strpos((string) $pendantsettingsid, 'overnight-') === 0;

	$shape = '';
	switch ($diamond['shape']){
	  	case 'B':
	  		$shape = 'Round';
	  		break;
	  	case 'PR':
	  		$shape = 'Princess';
	  		break;
	  	case 'R':
	  		$shape = 'Radiant';
	  		break;
	  	case 'E':
	  		$shape = 'Emerald';
	  		break;
	  	case 'AS':
	  		$shape = 'Ascher';
	  		break;
	  	case 'O':
	  		$shape = 'Oval';
	  		break;
	  	case 'M':
	  		$shape = 'Marquise';
	  		break;
	  	case 'P':
	  		$shape = 'Pear shape';
	  		break;
	  	case 'H':
	  		$shape = 'Heart';
	  		break;
	  	case 'C':
	  		$shape = 'Cushion';
	  		break;								  	
	  	default:
	  		$shape = isset($diamond['shape']) ? $diamond['shape'] : '';
	  		break;
	  }		
?>

<style>

.floatmy{
    color: #162a3d;
    float: left;
    font-family: verdana;
    font-size: 12px;
}
.bigcontainerL {
    width: 195px;
    padding:0px!important;
}
.w85px{width: 125px !important;margin: 0px !important;padding-left: 10px;font-size: 13px; color:#fff;}
.tabsBg .smalltabheader {
width: 215px !important;
font-size: 13px !important;
}
.smalltabselected{width:194px !important;}
.diamond-detail-page #main-body-a{width:min(1180px,calc(100% - 32px));margin:28px auto;background:#fff}
.diamond-detail-page .bodymid2{min-height:420px;padding:22px;border:1px solid #dfe5ea;border-radius:5px;background:#fff;overflow:hidden}
.diamond-detail-page .mainPageHeading{background:#fff!important;border:0!important;padding:0!important}
.diamond-detail-page .mainPageHeading h2{margin:0 0 18px;color:#102e50;font:600 28px/1.25 Arial,sans-serif}
.diamond-detail-page .column{width:100%;max-width:430px;background:#f6f8fa;border:1px solid #dfe5ea;padding:14px;border-radius:4px}
.diamond-detail-page .brownback{display:flex;margin:0!important;padding:8px 4px;border-bottom:1px solid #dde3e8;background:transparent}
.diamond-detail-page .brownback .w50px{width:110px;flex:0 0 110px}
.diamond-detail-page .brownback .bigcontainerL{width:auto;flex:1}
.diamond-detail-page .floatmy a{color:#153b63}
.diamond-detail-page .floatmy,.diamond-detail-page .floatmy *,.diamond-detail-page .brownback,.diamond-detail-page .brownback *{color:#162a3d!important}
.diamond-detail-page #sidestoneresult{clear:both;margin-top:14px;overflow-x:auto;color:#162a3d}
.diamond-detail-page #sidestoneresult table{width:100%!important;min-width:720px;border-collapse:collapse}
.diamond-detail-page #sidestoneresult td{padding:9px;border:1px solid #dfe5ea}
.diamond-detail-page .tablaheader{background:#102e50;color:#fff}
.diamond-detail-page .tablaheader td{color:#fff!important}
.diamond-detail-page .no-side-stones{padding:22px!important;text-align:center;color:#6a3740!important;background:#fff7f7}
.diamond-detail-page .side-pair-select{display:inline-block;padding:7px 11px;background:#102e50;color:#fff!important;border-radius:3px;text-decoration:none!important;white-space:nowrap;font-weight:700}
.diamond-detail-page .side-pair-select:hover{background:#a51f2c}
.diamond-detail-page .pair-steps{display:grid;grid-template-columns:repeat(4,1fr);border:1px solid #dbe2e8;border-radius:4px;overflow:hidden;margin:0 0 18px}
.diamond-detail-page .pair-steps span{padding:10px;background:#f4f7fa;color:#39506a;border-right:1px solid #dbe2e8;font-weight:600}
.diamond-detail-page .pair-steps span:last-child{border-right:0}
.diamond-detail-page .pair-steps span:nth-child(2){background:#102e50;color:#fff}
.diamond-detail-page .pair-intro{font-size:15px;color:#526272;margin:0 0 20px}
.diamond-detail-page .pair-summary{display:flex;gap:18px;align-items:flex-start;margin:0 0 22px}
.diamond-detail-page .pair-summary .column{max-width:460px}
.diamond-detail-page .center-stone-image{display:block;width:100%;max-width:220px;height:180px;object-fit:contain;margin:10px auto 15px;background:#fff;border:1px solid #dfe5ea}
.diamond-detail-page .side-pair-images{display:flex;justify-content:center;gap:8px;margin:0 0 8px}
.diamond-detail-page .side-pair-images figure{width:72px;margin:0}
.diamond-detail-page .side-pair-images img{display:block;width:72px;height:72px;object-fit:contain;background:#fff;border:1px solid #dfe5ea}
.diamond-detail-page .side-pair-images figcaption{font-size:11px;line-height:1.3;color:#39506a}
.diamond-detail-page #sidestoneresult table{min-width:680px}
.diamond-detail-page #sidestoneresult tr:not(.tablaheader):nth-child(even){background:#f7f9fb}
.diamond-detail-page #sidestoneresult tr:not(.tablaheader):hover{background:#edf4f9}
@media(max-width:700px){.diamond-detail-page .pair-steps{grid-template-columns:repeat(2,1fr)}.diamond-detail-page .pair-summary{display:block}}
</style>
<div id="main-body-a">
<div class="bodytop"></div>
<div class="mainPageHeading"><h2><?php echo $overnightPair ? 'Choose Matching Side Stones' : 'Build Your Own Three-Stone Ring (Diamond Jewelry)'; ?></h2></div>

		<div class="bodymid2">
		
				<div class="topdiv">
					<?php //echo $top_ads;?>
				</div>	
				<?php if ($overnightPair) { ?><div class="pair-steps" aria-label="Ring builder steps"><span>1. Center Diamond</span><span>2. Side Stones</span><span>3. Ring Setting</span><span>4. Add to Cart</span></div><?php } else { ?><div class="tabsBg"><?php echo $tabhtml;?></div><?php } ?>
                <p class="pair-intro">Choose two matching side diamonds. Their combined weight is 50–60% of the center stone; each has GIA certification and color and clarity within one grade of the center. The side stones' length and width must match within 0.1 mm (depth too, when supplied).</p>
                            <div class="clear"></div>
				<div class="dbr"></div><br><br>
				<div class="pair-summary"><div class="floatmy column">
						<p class="infobox01">Your Center Stone details</p>
						<?php if (!empty($center_image)) { ?><img class="center-stone-image" src="<?php echo htmlspecialchars($center_image['src'], ENT_QUOTES, 'UTF-8'); ?>" onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($center_image['fallback'], ENT_QUOTES, 'UTF-8'); ?>';" alt="Center diamond"><?php } ?>
						<div class="brownback ml4">
								<div class="w50px floatmy">
									<a href="#" class="underline">Shape :</a>
								</div>
								<div class="floatmy bigcontainerL">
									<?php echo $shape; ?>
								</div>
								<div class="clear"></div>
						</div>
						<div class="brownback ml4">
								<div class="w50px floatmy">
									<a href="#" class="underline">Price:</a>
								</div>
								<div class="floatmy bigcontainerL">$
					<?php echo number_format((float)$diamond['price'], 2); ?>
								</div>
								<div class="clear"></div>								
						</div>
						<div class="brownback ml4">
								<div class="w50px floatmy">
									<a href="#" class="underline">Cut:</a>
								</div>
								<div class="floatmy bigcontainerL">
					<?php echo !empty($diamond['cut']) ? htmlspecialchars((string)$diamond['cut'], ENT_QUOTES, 'UTF-8') : '-';?> 
								</div>
								<div class="clear"></div>								
							
						</div>
						<div class="brownback ml4">
								<div class="w50px floatmy">
									<a href="#" class="underline">Color:</a>
								</div>
								<div class="floatmy bigcontainerL">
					<?php echo !empty($diamond['color']) ? htmlspecialchars((string)$diamond['color'], ENT_QUOTES, 'UTF-8') : '-';?>
								</div>
								<div class="clear"></div>
						</div>
						<div class="brownback ml4">
								<div class="w50px floatmy">
									<a href="#" class="underline">Clarity:</a>
								</div>
								<div class="floatmy bigcontainerL">
					<?php echo !empty($diamond['clarity']) ? htmlspecialchars((string)$diamond['clarity'], ENT_QUOTES, 'UTF-8') : '-';?>
								</div>
								<div class="clear"></div>							
						</div>
						<div class="brownback ml4">
								<div class="w50px floatmy">
									<a href="#" class="underline">Carat:</a>
								</div>
								<div class="floatmy bigcontainerL">
									<?php echo $diamond['carat']
									?>
								</div>
								<div class="clear"></div>														
						</div>
						<div class="brownback ml4">
								<div class="w50px floatmy">
									<a href="#" class="underline">Report:</a>
								</div>
								<div class="floatmy bigcontainerL">
									<?php echo $diamond['Cert']
									?>
								</div>
								<div class="clear"></div>														
						</div>
				</div>
				
				<div class="clearfix"></div>
				<div class="floatmy column">
						<p class="pad10">To speak to an experienced jewelry professional, please call <b><?php echo htmlspecialchars($this->config->item('site_owner_number'), ENT_QUOTES, 'UTF-8'); ?></b></p>
				
				</div>
				</div><div class="clear"></div>
				<div class="hr"></div>
				<div class="dbr"></div>
				<p>Your search result</p>
				
				<input type="hidden" id="hlot" value="<?php echo $hlot;?>">
				<input type="hidden" id="hsettings" value="<?php echo $pendantsettingsid;?>">
				<input type="hidden" id="haddoption" value="<?php echo $addoption;?>">
				
				<div id="sidestoneresult">
					 
				</div>
				
			
		</div>
		<div class="bodybottom"></div><div class="clearfix"></div>

</div>
