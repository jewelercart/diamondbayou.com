<?php 
			//$this->load->helper('t');

			
	   		$diamondprice =  round($sidestone1['price']) + round($sidestone2['price']);
			$totalprice = round($settingsdetails['price']) + $diamondprice;//number_format(($settingsdetails['price'] + $diamondprice),',');	
			$earringStones = array($sidestone1, $sidestone2);
			$earringShapes = array('B'=>'Round','PR'=>'Princess','AS'=>'Asscher','R'=>'Radiant','E'=>'Emerald','C'=>'Cushion','O'=>'Oval','P'=>'Pear','M'=>'Marquise','H'=>'Heart');
			$earringDetails = array('Stock No.'=>'lot','Price'=>'price','Carat weight'=>'carat','Shape'=>'shape','Cut'=>'cut','Color'=>'color','Clarity'=>'clarity','Depth %'=>'Depth','Table %'=>'TablePercent','Polish'=>'Polish','Symmetry'=>'Sym','Girdle'=>'Girdle','Culet'=>'Culet','Fluorescence'=>'Flour','Measurements'=>'Meas');
		/*
		 $totalprice = number_format(($settingsdetails['price'] + $diamondprice),',');
		  if(empty($totalprice))
		  {
			  $totalprice = 0;
			
		  }
		  if(empty($diamondprice))
		  {
			  $diamondprice = 0;
			
		  }
		*/
?>
<style>
.earring-detail-page{width:calc(100% - 32px);max-width:1180px;margin:24px auto 50px;color:#17243b;}
.earring-detail-page #main-body-a{width:100%;}
.earring-detail-page .bodytop,.earring-detail-page .bodybottom,.earring-detail-page .dbr{display:none;}
.earring-detail-page .mainPageHeading{background:none!important;border-bottom:1px solid #d8dee8;padding:0 0 14px;margin-bottom:24px;}
.earring-detail-page .mainPageHeading h2{margin:0;color:#17243b!important;font-size:30px;font-weight:500;}
.earring-detail-page .bodymid2{float:none;width:100%;padding:0!important;margin:0;box-sizing:border-box;}
.earring-detail-page .bodymid2>.column{box-sizing:border-box;}
.earring-detail-page .bodymid2>.column:first-of-type{float:left;width:calc(100% - 290px);padding:20px 30px 10px 0;}
.earring-detail-page .jewelry_img{float:right!important;width:260px!important;text-align:center;padding:10px;}
.earring-detail-page .jewelry_img img{max-width:220px;height:auto;}
.earring-detail-page .newtileheader{font-size:22px;font-weight:600;line-height:1.35;margin:0 0 12px;}
.earring-detail-page p{font-size:15px;line-height:1.65;margin:0 0 10px;}
.earring-detail-page .buttons_block{display:flex;gap:12px;margin:22px 0 20px;}
.earring-detail-page .button_link{border:0!important;padding:0!important;margin:0!important;width:auto!important;}
.earring-detail-page .button_link a{float:none;display:inline-block;min-width:155px;min-height:0;margin:0;padding:11px 18px;background:#17385f;color:#fff!important;font-size:15px;font-weight:600;text-transform:uppercase;border-radius:2px;}
.earring-detail-page .button_link:first-child a{background:#596270;}
.earring-detail-page .dmjewelry_table{width:100%;max-width:900px;border-collapse:collapse;font-size:15px;margin-top:12px;}
.earring-detail-page .dmjewelry_table td{padding:11px 14px;border-bottom:1px solid #d8dee8;text-align:left;}
.earring-detail-page .dmjewelry_table .tablaheader td{background:#17385f;color:#fff;font-weight:600;border-color:#17385f;}
.earring-detail-page .dmjewelry_table td:first-child{width:32%;font-weight:600;}
.earring-detail-page .bodymid2>.column,.earring-detail-page .dmjewelry_table{display:none;}
.earring-detail-page .earring-pair{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:24px;max-width:900px;}
.earring-detail-page .earring-stone{min-width:0;border:1px solid #d8dee8;background:#fff;}
.earring-detail-page .earring-stone h3{margin:0;padding:12px 16px;background:#17385f;color:#fff;font-size:19px;}
.earring-detail-page .earring-stone-visual{display:flex;align-items:center;justify-content:center;height:215px;padding:18px;background:#f6f8fa;}
.earring-detail-page .earring-stone-visual img{display:block;max-width:100%;max-height:180px;object-fit:contain;}
.earring-detail-page .earring-stone-shape{margin:0;padding:9px 16px;color:#17385f;font-weight:600;text-align:center;}
.earring-detail-page .earring-stone dl{margin:0;padding:4px 16px 12px;}
.earring-detail-page .earring-stone dl div{display:flex;justify-content:space-between;gap:16px;padding:8px 0;border-bottom:1px solid #d8dee8;}
.earring-detail-page .earring-stone dt{font-weight:600;}
.earring-detail-page .earring-stone dd{margin:0;text-align:right;overflow-wrap:anywhere;}
@media(max-width:700px){
	.earring-detail-page .earring-pair{grid-template-columns:1fr;}
	.earring-detail-page .bodymid2>.column:first-of-type,.earring-detail-page .jewelry_img{float:none!important;width:100%!important;padding:10px 0;}
	.earring-detail-page .buttons_block{flex-direction:column;}
	.earring-detail-page .button_link a{display:block;text-align:center;}
	.earring-detail-page .dmjewelry_table{font-size:13px;}
	.earring-detail-page .dmjewelry_table td{padding:8px 5px;}
}
</style>
<article class="container_12s earring-detail-page">
<div class="auto-height" id="main-body-a">
  <div class="bodytop"></div>
  <div class="mainPageHeading"><h2>Diamond Jewelry Detail</h2></div>
  <div class="earring-pair" aria-label="Selected earring diamonds">
    <?php foreach ($earringStones as $stoneIndex => $stone):
      $rawShape = strtoupper(trim(isset($stone['shape']) ? (string)$stone['shape'] : ''));
      $shapeName = isset($earringShapes[$rawShape]) ? $earringShapes[$rawShape] : ucfirst(strtolower($rawShape));
      $fallbackShape = strtolower($shapeName);
      if (!in_array($fallbackShape, array('round','princess','asscher','radiant','emerald','cushion','oval','pear','marquise','heart'), true)) $fallbackShape = 'round';
      $fallbackImage = config_item('base_url') . 'img/david_home/' . $fallbackShape . '_sh.jpg';
      $stoneImage = $fallbackImage;
      foreach (array('image_url','actual_image','image') as $imageField) {
        if (empty($stone[$imageField])) continue;
        $candidate = trim((string)$stone[$imageField]);
        if (preg_match('#^https?://#i', $candidate)) $stoneImage = $candidate;
        elseif (strpos($candidate, '//') === 0) $stoneImage = 'https:' . $candidate;
        elseif (strpos($candidate, '/') === 0) $stoneImage = rtrim(config_item('base_url'), '/') . $candidate;
        elseif (preg_match('#^[a-z0-9.-]+\.[a-z]{2,}/#i', $candidate)) $stoneImage = 'https://' . $candidate;
        break;
      }
    ?>
    <section class="earring-stone">
      <h3>Diamond <?php echo $stoneIndex + 1; ?></h3>
      <div class="earring-stone-visual"><img src="<?php echo htmlspecialchars($stoneImage, ENT_QUOTES, 'UTF-8'); ?>" onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($fallbackImage, ENT_QUOTES, 'UTF-8'); ?>';" alt="<?php echo htmlspecialchars($shapeName, ENT_QUOTES, 'UTF-8'); ?> diamond <?php echo $stoneIndex + 1; ?>"></div>
      <p class="earring-stone-shape"><?php echo htmlspecialchars($shapeName, ENT_QUOTES, 'UTF-8'); ?> shape</p>
      <dl>
        <?php foreach ($earringDetails as $label => $field):
          $value = $field === 'shape' ? $shapeName : (isset($stone[$field]) ? trim((string)$stone[$field]) : '');
          if ($field === 'price' && $value !== '') $value = '$' . number_format((float)$value, 2);
          if ($field === 'Meas' && $value !== '') $value .= ' mm';
        ?>
        <div><dt><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></dt><dd><?php echo htmlspecialchars($value !== '' ? $value : 'N/A', ENT_QUOTES, 'UTF-8'); ?></dd></div>
        <?php endforeach; ?>
      </dl>
    </section>
    <?php endforeach; ?>
  </div>
  <div class="bodymid2">
	  	
	  			
	  		 
		  			<div class="column floatl">
			  				<p class="newtileheader">Your Diamond Pair has a Total Carat Weight of [<?=($sidestone1['carat'] + $sidestone2['carat']) ?>] Carat</p><br>
			  				<p>These carefully selected diamonds work well together because of their near-identical cut, color, clarity and size. To compare the specific diamond details, see the charts and information below.</p><br>
			  			<!--	<p><b>Settings Price:</b> $<?php // echo $settingsdetails['price'];?></p> -->
			  		<!--		<p><b>Total Price:</b> $</p> -->
		  			</div>
		  			<div class="column floatl jewelry_img">
			  				<img src="<?php echo config_item('base_url');?>images/tamal/choose_02.jpg" />
			  				<!--<div class="floatl">
			  	      				<div class="floatl blurleft"></div>
			  	      				<div class="floatl bluemiddle"></div>
			  	      				<div class="floatl blueright"></div>
			  	      				<div class="clear"></div>
		  	      			</div>-->		
		  	      			<!--<div class="floatla">
		  	      				<div class="brownleft" style="float:left;"></div>
	      	      				<div class="brownmiddle" style="float:left;"></div>
	      	      				<div class="brownright" style="float:left;"></div>
	      	      				<div class="clear"></div>
		  	      			</div>-->
		  	      			<div class="clear"></div>
		  			</div>
		  			<div class="clear"></div>
		  			<div class="dbr"></div>
		  				<div class="buttons_block">
                                <div class="button_link"><a href="<?php echo config_item('base_url');?>jewelry/search" onclick="$.facebox.close()">Back to search</a></div>
                                <div class="button_link"><a href="#" onclick="addtocart(<?php echo "'".$addoption."'";?>,'<?php echo $lot;?>','<?php echo $sidestone1['lot'];?>','<?php echo (empty($sidestone2['lot']) ? "false" : $sidestone2['lot']) ;?>',<?php echo $settingsid;?>,'<?php echo $totalprice;?>')">Add to basket</a></div>
                            </div>
                    	<div class="clear"></div><br><br>
                        <div><b>Diamond Price:</b>$<?php echo number_format($diamondprice,0);?>(<small><i>including both diamonds</i></small>)</div><br>
                        
		  			<div>
		  			
		  				
		  				<table class="dmjewelry_table">
		  				 	<tr class="tablaheader">
		  						<td>Details</td>
		  						<td>Diamond 1</td>
		  						<td>Diamond 2</td>
		  					</tr>
		  					
		  					
		  					<tr class="brownback">
		  						<td>Stock No.</td>
		  						<td><?php echo $sidestone1['lot']?></td>
		  						<td><?php echo $sidestone2['lot']?></td>
		  					</tr>
		  					<tr class="brownback">
		  						<td>Price</td>
		  						<td>$<?php echo number_format($sidestone1['price'],2)?></td>
		  						<td>$<?php echo number_format($sidestone2['price'],2)?></td>
		  					</tr>
		  					<tr class="brownback" style="display:none;">
		  						<td>Price per carat:</td>
		  						<td><?php echo $sidestone1['pricepercrt']?></td>
		  						<td><?php echo $sidestone2['pricepercrt']?></td>
		  					</tr>
		  					<tr class="brownback">
		  						<td>Carat weight:</td>
		  						<td><?php echo $sidestone1['carat']?></td>
		  						<td><?php echo $sidestone2['carat']?></td>
		  					</tr>
		  					<tr class="brownback">
		  						<td>Cut:</td>
		  						<td><?php echo $sidestone1['cut']?></td>
		  						<td><?php echo $sidestone2['cut']?></td>
		  					</tr>
		  					<tr class="brownback">
		  						<td>Color:</td>
		  						<td><?php echo $sidestone1['color']?></td>
		  						<td><?php echo $sidestone2['color']?></td>
		  					</tr>
		  					<tr class="brownback">
		  						<td>Clarity:</td>
		  						<td><?php echo $sidestone1['clarity']?></td>
		  						<td><?php echo $sidestone2['clarity']?></td>
		  					</tr>
		  					<tr><td colspan="3"><br></td> </tr>
		  					<tr class="brownback">
		  						<td>Depth %:</td>
		  						<td><?php echo $sidestone1['Depth']?></td>
		  						<td><?php echo $sidestone2['Depth']?></td>
		  					</tr>
		  					<tr class="brownback">
		  						<td>Table %:</td>
		  						<td><?php echo $sidestone1['TablePercent']?></td>
		  						<td><?php echo $sidestone2['TablePercent']?></td>
		  					</tr>		  					
		  					<tr class="brownback">
		  						<td>Polish:</td>
		  						<td><?php echo $sidestone1['Polish']?></td>
		  						<td><?php echo $sidestone2['Polish']?></td>
		  					</tr>
		  					<tr class="brownback">
		  						<td>Symmetry:</td>
		  						<td><?php echo $sidestone1['Sym']?></td>
		  						<td><?php echo $sidestone2['Sym']?></td>
		  					</tr>
		  					<tr class="brownback">
		  						<td>Girdle:</td>
		  						<td><?php echo $sidestone1['Girdle']?></td>
		  						<td><?php echo $sidestone2['Girdle']?></td>
		  					</tr>
		  					<tr class="brownback">
		  						<td>Culet:</td>
		  						<td><?php echo $sidestone1['Culet']?></td>
		  						<td><?php echo $sidestone2['Culet']?></td>
		  					</tr>
		  					<tr class="brownback">
		  						<td>Fluorescence:</td>
		  						<td><?php echo $sidestone1['Flour']?></td>
		  						<td><?php echo $sidestone2['Flour']?></td>
		  					</tr>
		  					<tr class="brownback">
		  						<td>Measurements:</td>
		  						<td><?php echo $sidestone1['Meas']?> mm</td>
		  						<td><?php echo $sidestone2['Meas']?> mm</td>
		  					</tr>
		  					
		  				</table>		  			
		  			</div>
			   
	  	
	  	</div>
   <div class="clear"></div>
 <div class="bodybottom"></div>
</div>
</article>
<div class="clear"></div>
