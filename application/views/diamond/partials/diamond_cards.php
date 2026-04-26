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
    
        if (empty($cutLabel)) {
            $cutLabel = 'Excellent';
        } else if (strtolower($cutLabel) == 'faceted'){
            $cutLabel = 'Fair';
        }
    ?>
    <div class="col-md-6 col-lg-3 infinite-diamond-card">
      <div class="diamond-card position-relative p-0 border-0 px-3">
          <!--<span class="collection-badge"><?= $diamond->collection ?? 'Essential Shine (1/4)' ?></span>-->
        <img 
          src="<?= !empty($diamond->image) ? $diamond->image : base_url('images/shapes_images/' . strtolower($diamond->shape) . '.jpg') ?>" 
          onerror="this.onerror=null; this.src='<?= base_url('images/shapes_images/' . strtolower($diamond->shape) . '.jpg') ?>';"
          alt="Diamond" 
          class="diamond-image mx-auto d-block">
        <div class="row mt-3 mb-1">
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
        <a href="<?= base_url('diamonds/diamond-detail/' . $diamond->id) ?>?diamond=<?= $diamond->table_source ?>?qs=<?= $diamond->quality_score ?>" class="btn explore-btn mt-3">
          Explore This Sparkle
        </a>
      </div>
    </div>

  <?php endforeach; ?>
<?php else: ?>
  <div class="col-12 text-center text-muted">No diamonds found.</div>
<?php endif; ?>