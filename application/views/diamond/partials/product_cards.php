<?php $i = isset($start_index) ? $start_index : 0; ?>
<?php $is_first_load = ($i == 0); ?>

<?php foreach($products as $product): ?>
    <?php
      $is_position_end = ($i % 3 == 2 || $i == 4 || $i == 5);
    ?>

    <?php if ($is_first_load && $i == 3): ?>
        <!-- Big layout section -->
        <div class="row g-1">
            <div class="col-lg-8 p-4">
                <!-- Static image -->
                <div class="product-main h-100 rounded-0">
                    <img src="<?= base_url() ?>assets_new_home/img/static-image.png" alt="Main Product" class="w-100 h-100">
                    <span class="badge bg-light text-dark mb-2 position-absolute top-0 mt-5 ms-4">Best Seller</span>
                    <div class="icons">
                        <button class="icon-button mt-2"><i class="bi bi-heart border border-1 border-muted rounded-circle p-2 bg-light"></i></button>
                        <br>
                        <button class="icon-button mt-4"><i class="bi bi-share border border-1 border-muted rounded-circle p-2 bg-light"></i></button>
                    </div>
                    <div class="product-info-overlay text-dark mb-5">
                        <p><?= $product->product_name ?></p>
                        <p>SKU: <?= $product->product_sku ?></p>
                        <p class="mt-4">$<?= $product->product_price ?> <span style="font-size: 0.8rem;">Retail Price</span></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 d-flex flex-column gap-4 p-4">
    <?php elseif ($is_first_load && ($i == 4 || $i == 5)): ?>
        <?php $this->load->view('diamond/partials/pendant_card', ['product' => $product, 'position_end' => $is_position_end]); ?>
        <?php if ($i == 5): ?>
            </div>
        </div>
        <?php endif; ?>
    <?php else: ?>
        <!-- Normal grid layout -->
        <div class="col-md-4 p-4">
            <?php $this->load->view('diamond/partials/pendant_card', ['product' => $product, 'position_end' => $is_position_end]); ?>
        </div>
    <?php endif; ?>

<?php $i++; ?>
<?php endforeach; ?>