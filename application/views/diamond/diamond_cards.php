<!DOCTYPE html>

<html lang="en">



<head>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>



    <?php include('include/head.php');?>

</head>
<body>

    <!-- header section -->

    <?php include('include/header.php');?>

    <!-- header section -->
<div id="product_results" class="container container1260 xs-noapace listpage-lists-v2-wrap mt-xs-20">
	<div class="listpage-lists-v2 listpage-lists-v2-plus">
		<div class="row cs-row">
			<div class="col-sm-12 result_page_right ">
				<div class="col-sm-5 set_page_subhead"></div>
				<div class="col-sm-5 pull-right text-right"></div>
				<div class="clear"></div>
				<table id="ring_grid" class="display" style="width:100%">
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
	</div>
</div>
<script>
$( document ).ready(function() {
	var dataTable = $('#ring_grid').DataTable({
		"serverSide": true,
		'processing': true,
		"lengthMenu": [[10, 20, 30, 40, 50, 100, 200], [10, 20, 30, 40, 50, 100, 200]],
		"pageLength": 20,
		'oLanguage': {"sSearch": "Enter Sku Number:", sProcessing: '<div class="loadingplease" id="loadingplease" style="position: fixed;width: 100vw;height: 100vh;top: 0;left: 0;background-color: rgba(255, 255, 255, 0.9);justify-content: center;align-items: center;"> <img src="https://thumbs.gfycat.com/AnimatedImpureAmericancicada-max-1mb.gif" style="padding-top: 90px;max-width: 100%;"></div>'},
		"ajax":{
			url :"<?php echo SITE_URL; ?>diamonds/getCollectionListings/740520284/740520301",
			type: "post",
			'data' : function(data){
				console.log(data);
				debugger;
			},
			error: function(){
				$("#diamond_grid_processing").css("display","none");
			}
		}
	});
});
</script>


<div class="container py-4">

  <div class="row g-4" id="diamond-container">

<?php if (!empty($diamonds)): ?>
  <?php foreach ($diamonds as $diamond): ?>
    <?php
        $cutLabels = [
            'EX' => 'Excellent',
            'VG' => 'Very Good',
            'GD' => 'Good',
            'FR' => 'Fair'
        ];
    
        $cutKey = strtoupper($diamond->cut);
        $cutLabel = $cutLabels[$cutKey] ?? $diamond->cut;
    
        if (in_array(strtoupper(trim((string)$cutLabel)), array('', '0', 'N/A', 'NA', 'NONE', 'NULL', '-'), true)) {
            $cutLabel = 'N/A';
        } else if (strtolower($cutLabel) == 'faceted'){
            $cutLabel = 'Fair';
        }

        $detailUrl = base_url('diamonds/diamond-detail/' . $diamond->id)
            . '?diamond=' . $diamond->table_source
            . '?qs=' . $diamond->quality_score;
    ?>
    <div class="col-md-6 col-lg-3 infinite-diamond-card">
      <div class="diamond-card position-relative p-0 border-0 px-3">
          <!--<span class="collection-badge"><?= $diamond->collection ?? 'Essential Shine (1/4)' ?></span>-->
        <a href="<?= $detailUrl ?>" class="diamond-image-link" style="display: contents;" aria-label="View <?= ucfirst($diamond->shape) ?> diamond details">
          <img
            src="<?= !empty($diamond->image) ? $diamond->image : base_url('images/shapes_images/' . strtolower($diamond->shape) . '.jpg') ?>"
            onerror="this.onerror=null; this.src='<?= base_url('images/shapes_images/' . strtolower($diamond->shape) . '.jpg') ?>';"
            alt="<?= ucfirst($diamond->shape) ?> diamond"
            class="diamond-image mx-auto d-block">
        </a>
        <a href="<?= $detailUrl ?>" class="btn explore-btn mt-3">
          Explore This Sparkle
        </a>
        <div class="row mt-2 mb-1">
          <h6 class="col-md-9"><?= ucfirst($diamond->shape) ?> Diamond (<?= $diamond->carat ?> Carat)</h6>
          <div class="col-md-3 d-flex align-items-center justify-content-end">
            <img src="<?= base_url('assets_new_home/img/icone/fiv-heart.svg') ?>" alt="Fav">
          </div>
        </div>
        <div><strong>SKU:</strong>
            #<?= !empty($diamond->SerialNumber) ? $diamond->SerialNumber : $diamond->stock_id ?>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-1">
         <div>
           $<?= number_format($diamond->total_price, 0) ?><br>
           <span class="text-muted" style="font-size: 0.75rem;">Wire Price</span>
         </div>
         <div class="price-tag">$<?= number_format($diamond->price_per_cts * $diamond->carat, 0) ?></div>
       </div>
        <hr class="p-0 m-0 mt-2">
        <div class="specs mt-2 text-muted">
          <small>Cut: <strong><?= $cutLabel ?></strong> &nbsp; Clarity: <strong><?= $diamond->clarity ?></strong> &nbsp; Color: <strong><?= !empty($diamond->color) ? $diamond->color : $diamond->fancy_color ?></strong> &nbsp; Cert: <strong><?= $diamond->lab ?></strong></small>
        </div>
      </div>
    </div>

  <?php endforeach; ?>
<?php else: ?>
  <div class="col-12 text-center text-muted">No diamonds found.</div>
<?php endif; ?>
  </div>

  <div id="pagination" class="mt-3 text-center"></div>

  <div id="testimonial-placeholder"></div>

</div>
    <!-- home-slider-section -->

 <!-- footer section -->

    <?php include('include/footer.php');?>

    <!-- footer section -->
	
	
</body>



</html>
