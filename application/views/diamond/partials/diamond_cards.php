<?php if (!isset($GLOBALS['diamond_tint_css'])): $GLOBALS['diamond_tint_css'] = true; ?>
<style>
.diamond-tint-wrap{display:block;line-height:0;}
.diamond-tint-wrap.is-stock{background:var(--tint);}
.diamond-tint-wrap.is-stock img{mix-blend-mode:multiply;}
</style>
<?php endif; ?>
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

        // Stones without their own photo show the stock white diamond. Tint that picture with the
        // stone's real fancy color (pink stone = pink picture) so a Colored tab never looks white.
        $tintMap = [
            'yellow' => '#f2cf1d', 'pink' => '#f08ab4', 'purple' => '#b56bd1', 'blue' => '#6fa8dc',
            'green' => '#6fbf73', 'orange' => '#f0a03c', 'brown' => '#a8693f', 'black' => '#4a4a4a',
            'red' => '#d9434e', 'violet' => '#9a6bd1', 'gray' => '#9a9a9a', 'grey' => '#9a9a9a',
        ];
        $tintName = strtolower(trim((string) (!empty($diamond->fancy_color) ? $diamond->fancy_color : '')));
        if ($tintName === '' && !empty($diamond->color) && strlen(trim((string) $diamond->color)) > 2) {
            $tintName = strtolower(trim((string) $diamond->color));
        }
        $tint = '';
        foreach ($tintMap as $word => $hex) {
            if ($tintName !== '' && strpos($tintName, $word) !== false) { $tint = $hex; break; }
        }
        $hasOwnPhoto = !empty($diamond->image);

        $detailUrl = base_url('diamonds/diamond-detail/' . $diamond->id)
            . '?diamond=' . $diamond->table_source
            . '?qs=' . $diamond->quality_score;
    ?>
    <div class="col-md-6 col-lg-3 infinite-diamond-card">
      <div class="diamond-card position-relative p-0 border-0 px-3">
          <!--<span class="collection-badge"><?= $diamond->collection ?? 'Essential Shine (1/4)' ?></span>-->
        <a href="<?= $detailUrl ?>" class="diamond-image-link" style="display: contents;" aria-label="View <?= ucfirst($diamond->shape) ?> diamond details">
          <span class="diamond-tint-wrap<?= ($tint !== '' && !$hasOwnPhoto) ? ' is-stock' : '' ?>"<?= $tint !== '' ? ' data-tint="' . $tint . '" style="--tint:' . $tint . ';"' : '' ?>>
          <img
            src="<?= $hasOwnPhoto ? $diamond->image : base_url('images/shapes_images/' . strtolower($diamond->shape) . '.jpg') ?>"
            onerror="this.onerror=null; this.src='<?= base_url('images/shapes_images/' . strtolower($diamond->shape) . '.jpg') ?>'; if (this.parentNode.getAttribute('data-tint')) { this.parentNode.className += ' is-stock'; }"
            alt="<?= ucfirst($diamond->shape) ?> diamond"
            class="diamond-image mx-auto d-block">
          </span>
        </a>
        <a href="<?= $detailUrl ?>" class="btn explore-btn mt-3">
          Explore This Sparkle
        </a>
        <div class="row mt-2 mb-1">
          <h6 class="col-md-9"><a href="<?= $detailUrl ?>" style="color:inherit;text-decoration:none;"><?= ucfirst($diamond->shape) ?> Diamond (<?= $diamond->carat ?> Carat)</a></h6>
          <div class="col-md-3 d-flex align-items-center justify-content-end">
            <img src="<?= base_url('assets_new_home/img/icone/fiv-heart.svg') ?>" alt="Fav">
          </div>
        </div>
        <div><strong>SKU:</strong>
            #<?= !empty($diamond->SerialNumber) ? $diamond->SerialNumber : $diamond->stock_id ?>
        </div>
        <div class="mt-1">
          <div class="price-tag">$<?= number_format($diamond->total_price, 0) ?></div>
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
