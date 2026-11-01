  <style>

    .bg-dark-blue{

        background: #192F5D;

    }

  

    .text-dark-blue{

        color: #0C4C7F;

    }

  

    .checkout-sidebar .total-section {

      font-size: 18px;

      font-weight: bold;

    }



    .checkout-sidebar .btn-checkout {

      background-color: #0a1e3d;

      color: #fff;

      width: 100%;

      margin-top: 10px;

    }



    .checkout-sidebar .paypal {

      width: 100%;

      margin: 10px 0;

      padding: 8px;

      border: 1px solid #ccc;

      text-align: center;

      border-radius: 6px;

      font-weight: 500;

    }



    .engraving-btn, .gift-note {

      background-color: #f3f6fb;

      border: 1px solid #cbd5e1;

      padding: 6px 12px;

      border-radius: 8px;

      font-size: 13px;

      cursor: pointer;

    }



    .chat-contact {

      display: flex;

      justify-content: space-between;

      gap: 10px;

      margin-top: 16px;

    }



    .chat-contact .btn {

      flex: 1;

      font-size: 13px;

      border-radius: 8px;

    }



    .payment-icons img {

      height: 24px;

      margin: 0 5px;

    }

    .builder-components {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 12px;
      margin-top: 14px;
      width: 100%;
      min-width: 0;
    }

    .builder-component {
      display: flex;
      gap: 12px;
      padding: 12px;
      border: 1px solid #d9dee6;
      background: #fff;
      min-width: 0;
    }
    .builder-component > div {
      flex: 1 1 auto;
      min-width: 0;
      overflow-wrap: anywhere;
    }

    .builder-component img {
      width: 72px;
      height: 72px;
      flex: 0 0 72px;
      object-fit: contain;
      background: #fff;
    }

    .builder-component-title {
      color: #0C4C7F;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .02em;
    }

    .builder-component-price {
      margin-top: 4px;
      color: #111;
      font-weight: 700;
    }
    .basket-earring-pair{display:flex;align-items:center;justify-content:center;gap:5px;width:100%;height:100%;}
    .basket-earring-pair img{width:calc(50% - 3px);height:100%;object-fit:contain;}

    @media (max-width: 767px) {
      .builder-components { grid-template-columns: 1fr; }
    }

    

    

  </style>

  

  

<div class="">

    <div class="container">

        <div class="col-md-12 mt-5 text-center">

            <h3 class="text-center">YOUR CART</h3>

        </div>

        <div class="row mt-5">

          <div class="col-md-7 pe-5 mt-5">

            <?php $subtotal = 0; ?>

            <?php foreach ($mycartitems as $myCartIndex => $item){ 
              
              $cart_item_id = $item['id'];
              ?>

                <div class="row pb-3 my-4 align-items-start pe-5">

                  <div class="col-4 col-md-3 position-relative">

                    <?php

                      $builder = null;
                      if (empty($item['table_name'])) {
                          $builder = !empty($item['builder_details']) ? $item['builder_details'] : null;
                          if (!$builder) {
                              $builder = array(
                                  'name' => 'Diamond Jewelry',
                                  'sku' => !empty($item['lot']) ? 'Lot ' . $item['lot'] : 'Custom Item',
                                  'image' => !empty($item['image_url']) ? $item['image_url'] : '',
                                  'lines' => array(),
                                  'diamond' => array(),
                                  'setting' => array(),
                                  'diamond_component' => array(),
                              );
                          }
                      }
                      $isStuller = strpos($item['table_name'], 'filtered_stuller_products_fixed') !== false;
                      $details = array_fill_keys(array(
                          'finalprice', 'SerialNumber', 'stock_id', 'item_number', 'productSKU',
                          'style_no', 'Internal Reference', 'Internal_Reference', 'sku', 'id',
                          'CostPrice', 'Price', 'price', 'list_web_price', 'Sale Price',
                          'Sale_Price', 'total_price', 'product_price', 'shape', 'cut', 'color',
                          'depth', 'clarity', 'metal', 'category', 'Size', 'metalType',
                          'metalColor', 'diamondQuality', 'FingerSize', 'weight', 'chain_type',
                          'ring_size', 'Information', 'product_details', 'karat', 'metal_color',
                          'stone_type', 'menu_category', 'metal_weight', 'MerchandisingCategory4',
                          'product_type'
                      ), '');
                      if ($builder) {
                          $details = array_merge($details, $builder['diamond']);
                      } else {
                          // A cart is an order snapshot: render it from the
                          // saved row instead of re-querying a vendor catalog
                          // for every item. Those per-item lookups made the
                          // response stream for minutes and end in a 504.
                          $details['id'] = $item['lot'];
                          $details['sku'] = !empty($item['stock_number']) ? $item['stock_number'] : $item['lot'];
                          $details['metal'] = !empty($item['item_metal']) && $item['item_metal'] !== 'NA' ? $item['item_metal'] : '';
                          $details['product_type'] = !empty($item['product_type']) ? $item['product_type'] : '';
                      }

                    

                      $isDiamond = strpos($item['table_name'], 'diamonds') !== false;

                      $isBracelet = strpos($item['table_name'], 'dev_jewelries_new') !== false;

                      $isJwelMen = strpos($item['table_name'], 'jwellery_men') !== false;

                      $isJwelUnlimited = strpos($item['table_name'], 'jewelry_unlimited') !== false;

                      $isRcInventory = strpos($item['table_name'], 'rc_inventory') !== false;

                      $isOvernightMounting = strpos($item['table_name'], 'overnight_mounting_api') !== false;

                      $isUrbanJewelry = strpos($item['table_name'], 'urban_jewelry') !== false;



                      $url = "";

                    

                      $savedImage = trim((string)(isset($item['image_url']) ? $item['image_url'] : ''));
                      $missingImage = base_url('product-image-unavailable.svg');
                      if (preg_match('#^https?://#i', $savedImage)) {
                          $imageSrc = $savedImage;
                      } elseif (strpos($savedImage, '//') === 0) {
                          $imageSrc = 'https:' . $savedImage;
                      } elseif ($savedImage === '') {
                          $imageSrc = $missingImage;
                      } elseif (strpos($savedImage, '/') !== false) {
                          $imageSrc = base_url(ltrim($savedImage, '/'));
                      } else {
                          $imageSrc = base_url('selection/engagement-rings-detail/' . $savedImage);
                      }

                      

                      if ($item['table_name'] == 'dev_natural_diamonds') {

                          $url = base_url('/diamonds/diamond-detail/'. $item['lot'] .'?diamond=dev_natural_diamonds?qs=');

                      } elseif ($item['table_name'] == 'dev_lab_diamonds'){

                          $url = base_url('/diamonds/diamond-detail/'. $item['lot'] .'?diamond=dev_lab_diamonds?qs=');

                      } elseif ($item['table_name'] == 'dev_color_natural_diamonds'){

                          $url = base_url('/diamonds/diamond-detail/'. $item['lot'] .'?diamond=dev_color_natural_diamonds?qs=');

                      } elseif ($item['table_name'] == 'dev_color_lab_diamonds'){

                          $url = base_url('/diamonds/diamond-detail/'. $item['lot'] .'?diamond=dev_color_lab_diamonds?qs=');

                      } else {

                          $url = $item['item_url'];

                      }

                      

                        if (!empty($details['finalprice'])) {

                            $priceObj = json_decode($details['finalprice']);
                            if (!$priceObj) {
                                $priceObj = json_decode(str_replace("'", '"', $details['finalprice']));
                            }

                            

                            if ($priceObj && is_object($priceObj)) {

                                $arrayPrice = (array)$priceObj;

                                $firstPrice = reset($arrayPrice); // nilai pertama

                        

                                // masukkan ke CostPrice

                                $details['CostPrice'] = $firstPrice;

                            }

                        }

                    

                      $sku = $details['SerialNumber']
                            ?? $details['stock_id']
                            ?? $details['item_number']
                            ?? $details['productSKU']
                            ?? $details['style_no']
                            ?? $details['Internal Reference']
                            ?? $details['Internal_Reference']
                            ?? $details['sku']
                            ?? $details['id']
                            ?? 'N/A';

                      // The cart's stored price is the selected checkout price.
                      // Vendor tables use different column names, so only fall
                      // back to source prices for older cart rows without one.
                      $price = isset($item['price']) ? (float) $item['price'] : 0;
                      if ($price <= 0) {
                          foreach (['CostPrice', 'Price', 'price', 'list_web_price', 'Sale Price', 'Sale_Price', 'total_price', 'product_price'] as $price_key) {
                              if (isset($details[$price_key]) && (float) $details[$price_key] > 0) {
                                  $price = (float) $details[$price_key];
                                  break;
                              }
                          }
                      }

                      if ($builder) {
                          $sku = $builder['sku'];
                          if ($builder['image'] !== '') { $imageSrc = $builder['image']; }
                      }
                      $shapeKey = strtolower(preg_replace('/[^a-z0-9]/i', '', isset($details['shape']) ? $details['shape'] : ''));
                      $shapeFiles = array('b'=>'round','pr'=>'princess','as'=>'asscher','r'=>'radiant','e'=>'emerald','c'=>'cushion','o'=>'oval','p'=>'pear','m'=>'marquise','h'=>'heart');
                      $shapeName = isset($shapeFiles[$shapeKey]) ? $shapeFiles[$shapeKey] : $shapeKey;
                      $mainFallback = in_array($shapeName, array('round','princess','asscher','radiant','emerald','cushion','oval','pear','marquise','heart'), true)
                          ? base_url('img/david_home/' . $shapeName . '_sh.jpg') : $missingImage;
                      $roundedPrice = number_format($price, 2, '.', ',');

                      $subtotal += $price;

                    ?>

                    <div class="ratio ratio-1x1">

                      <?php if ($builder && !empty($builder['pair_components'])) { ?>
                      <div class="basket-earring-pair">
                        <?php foreach ($builder['pair_components'] as $pairStone) {
                          $pairShapeKey = strtolower(preg_replace('/[^a-z0-9]/i', '', isset($pairStone['shape']) ? $pairStone['shape'] : ''));
                          $pairShape = isset($shapeFiles[$pairShapeKey]) ? $shapeFiles[$pairShapeKey] : $pairShapeKey;
                          if (!in_array($pairShape, array('round','princess','asscher','radiant','emerald','cushion','oval','pear','marquise','heart'), true)) $pairShape = 'round';
                          $pairFallback = base_url('img/david_home/' . $pairShape . '_sh.jpg');
                          $pairImage = trim((string)$pairStone['image']);
                          if (strpos($pairImage, '//') === 0) $pairImage = 'https:' . $pairImage;
                          elseif ($pairImage !== '' && !preg_match('#^https?://#i', $pairImage)) $pairImage = base_url(ltrim($pairImage, '/'));
                          if ($pairImage === '') $pairImage = $pairFallback;
                        ?>
                        <img src="<?= htmlspecialchars($pairImage, ENT_QUOTES, 'UTF-8') ?>" alt="Diamond <?= htmlspecialchars($pairStone['lot'], ENT_QUOTES, 'UTF-8') ?>" onerror="this.onerror=null;this.src='<?= htmlspecialchars($pairFallback, ENT_QUOTES, 'UTF-8') ?>';">
                        <?php } ?>
                      </div>
                      <?php } else { ?><img 

                        src="<?= htmlspecialchars($imageSrc, ENT_QUOTES, 'UTF-8') ?>" 

                        alt="Ring Image" 

                        class="img-fluid" 

                        onerror="this.onerror=null; this.src='<?= htmlspecialchars($mainFallback, ENT_QUOTES, 'UTF-8') ?>';"

                        style="object-fit: contain;"><?php } ?>

                    </div>

                    <!-- Link View di atas gambar -->

                    <a href="<?= $url ?>" class="position-absolute bottom-0 end-0 w-100 text-end text-decoration-none small py-1 me-3" target="_blank">

                      View

                    </a>

                  </div>

                

                  <div class="col-8 col-md-9 d-flex flex-column flex-md-row justify-content-between">

                    <!-- Detail -->

                    <div class="pe-md-3 flex-grow-1" style="min-width:0;">

                      <span class="mb-1" style="font-size: 20px; font-weight: 500;"><?= $builder ? $builder['name'] : $item['name'] ?></span>

                      <div class="small text-muted">

                        <div><strong class="text-dark fw-bold">SKU:</strong> <?= $sku ?></div>

                        <div class="lh-base" style="font-size: 14px;">

                            <?php if($builder && !empty($builder['setting']) && !empty($builder['diamond_component'])) {
                                $settingComponent = $builder['setting'];
                                $diamondComponent = $builder['diamond_component'];
                                $missingImage = base_url('product-image-unavailable.svg');
                                $diamondShapeKey = strtolower(preg_replace('/[^a-z0-9]/i', '', isset($diamondComponent['shape']) ? $diamondComponent['shape'] : ''));
                                $diamondShapeFiles = array(
                                  'b' => 'round.jpg', 'round' => 'round.jpg', 'roundbrilliant' => 'round.jpg',
                                  'pr' => 'princess.jpg', 'princess' => 'princess.jpg',
                                  'c' => 'cushion.jpg', 'cushion' => 'cushion.jpg', 'cushionmodified' => 'cushion.jpg',
                                  'r' => 'radiant.jpg', 'radiant' => 'radiant.jpg',
                                  'e' => 'emerald.jpg', 'emerald' => 'emerald.jpg',
                                  'as' => 'asscher.jpg', 'asscher' => 'asscher.jpg', 'ascher' => 'asscher.jpg',
                                  'o' => 'oval.jpg', 'oval' => 'oval.jpg',
                                  'm' => 'marquise.jpg', 'marquise' => 'marquise.jpg',
                                  'p' => 'pear.jpg', 'pear' => 'pear.jpg', 'pearshape' => 'pear.jpg',
                                  'h' => 'heart.jpg', 'heart' => 'heart.jpg'
                                );
                                $diamondShapeImage = isset($diamondShapeFiles[$diamondShapeKey]) ? $diamondShapeFiles[$diamondShapeKey] : 'round.jpg';
                                $diamondFallback = base_url('img/david_home/' . pathinfo($diamondShapeImage, PATHINFO_FILENAME) . '_sh.jpg');
                            ?>
                                <div class="builder-components">
                                  <div class="builder-component">
                                    <img src="<?= htmlspecialchars($settingComponent['image'] ?: $missingImage, ENT_QUOTES, 'UTF-8') ?>" alt="Selected ring setting" onerror="this.onerror=null;this.src='<?= $missingImage ?>';">
                                    <div>
                                      <div class="builder-component-title">Ring Setting</div>
                                      <div><strong>Ring #:</strong> <?= htmlspecialchars($settingComponent['id'], ENT_QUOTES, 'UTF-8') ?></div>
                                      <?php if ($settingComponent['metal'] !== '') { ?><div><strong>Metal:</strong> <?= htmlspecialchars($settingComponent['metal'], ENT_QUOTES, 'UTF-8') ?></div><?php } ?>
                                      <?php if ($settingComponent['size'] !== '') { ?><div><strong>Size:</strong> <?= htmlspecialchars($settingComponent['size'], ENT_QUOTES, 'UTF-8') ?></div><?php } ?>
                                      <div class="builder-component-price">$<?= number_format((float) $settingComponent['price'], 2) ?></div>
                                    </div>
                                  </div>
                                  <div class="builder-component">
                                    <img src="<?= htmlspecialchars($diamondComponent['image'] ?: $diamondFallback, ENT_QUOTES, 'UTF-8') ?>" alt="Selected center diamond" onerror="this.onerror=null;this.src='<?= htmlspecialchars($diamondFallback, ENT_QUOTES, 'UTF-8') ?>';">
                                    <div>
                                      <div class="builder-component-title">Center Diamond</div>
                                      <div><strong>Lot #:</strong> <?= htmlspecialchars($diamondComponent['lot'], ENT_QUOTES, 'UTF-8') ?></div>
                                      <?php if ($diamondComponent['shape'] !== '') { ?><div><strong>Shape:</strong> <?= htmlspecialchars(ucwords(strtolower($diamondComponent['shape'])), ENT_QUOTES, 'UTF-8') ?></div><?php } ?>
                                      <?php if ($diamondComponent['carat'] !== '') { ?><div><strong>Carat:</strong> <?= htmlspecialchars($diamondComponent['carat'], ENT_QUOTES, 'UTF-8') ?></div><?php } ?>
                                      <?php if ($diamondComponent['color'] !== '') { ?><div><strong>Color:</strong> <?= htmlspecialchars($diamondComponent['color'], ENT_QUOTES, 'UTF-8') ?></div><?php } ?>
                                      <?php if ($diamondComponent['clarity'] !== '') { ?><div><strong>Clarity:</strong> <?= htmlspecialchars($diamondComponent['clarity'], ENT_QUOTES, 'UTF-8') ?></div><?php } ?>
                                      <?php if ($diamondComponent['cut'] !== '') { ?><div><strong>Cut:</strong> <?= htmlspecialchars($diamondComponent['cut'], ENT_QUOTES, 'UTF-8') ?></div><?php } ?>
                                      <?php if ($diamondComponent['certificate'] !== '') { ?><div><strong>Certificate:</strong> <?= htmlspecialchars($diamondComponent['certificate'], ENT_QUOTES, 'UTF-8') ?></div><?php } ?>
                                      <div class="builder-component-price">$<?= number_format((float) $diamondComponent['price'], 2) ?></div>
                                    </div>
                                  </div>
                                  <?php if (!empty($builder['side_components'])) { foreach ($builder['side_components'] as $sideIndex => $sideComponent) {
                                      $sideShapeKey = strtolower(preg_replace('/[^a-z0-9]/i', '', isset($sideComponent['shape']) ? $sideComponent['shape'] : ''));
                                      $sideShapeImage = isset($diamondShapeFiles[$sideShapeKey]) ? $diamondShapeFiles[$sideShapeKey] : 'round.jpg';
                                      $sideFallback = base_url('img/david_home/' . pathinfo($sideShapeImage, PATHINFO_FILENAME) . '_sh.jpg');
                                  ?>
                                  <div class="builder-component">
                                    <img src="<?= htmlspecialchars($sideComponent['image'] ?: $sideFallback, ENT_QUOTES, 'UTF-8') ?>" alt="Side diamond <?= $sideIndex + 1 ?>" onerror="this.onerror=null;this.src='<?= htmlspecialchars($sideFallback, ENT_QUOTES, 'UTF-8') ?>';">
                                    <div>
                                      <div class="builder-component-title">Side Diamond <?= $sideIndex + 1 ?></div>
                                      <div><strong>Lot #:</strong> <?= htmlspecialchars($sideComponent['lot'], ENT_QUOTES, 'UTF-8') ?></div>
                                      <?php foreach (array('shape' => 'Shape', 'carat' => 'Carat', 'color' => 'Color', 'clarity' => 'Clarity', 'cut' => 'Cut', 'report' => 'Report', 'certificate' => 'Certificate', 'measurements' => 'Measurements') as $sideKey => $sideLabel) {
                                          if (isset($sideComponent[$sideKey]) && trim((string) $sideComponent[$sideKey]) !== '') { ?>
                                          <div><strong><?= $sideLabel ?>:</strong> <?= htmlspecialchars((string) $sideComponent[$sideKey], ENT_QUOTES, 'UTF-8') ?></div>
                                      <?php } } ?>
                                      <?php if ($sideComponent['price'] !== null && $sideComponent['price'] > 0) { ?><div class="builder-component-price">$<?= number_format((float) $sideComponent['price'], 2) ?></div><?php } ?>
                                    </div>
                                  </div>
                                  <?php } } ?>
                                  <?php if (!empty($builder['included_sides'])) { ?>
                                  <div class="builder-component">
                                    <img src="<?= htmlspecialchars($settingComponent['image'] ?: $diamondFallback, ENT_QUOTES, 'UTF-8') ?>" alt="Side diamonds included in setting" onerror="this.onerror=null;this.src='<?= htmlspecialchars($diamondFallback, ENT_QUOTES, 'UTF-8') ?>';">
                                    <div>
                                      <div class="builder-component-title"><?= (int)$builder['included_sides']['count'] ?> Side Diamonds Included</div>
                                      <?php if ($builder['included_sides']['total'] > 0) { ?><div><strong>Total weight:</strong> <?= number_format((float) $builder['included_sides']['total'], 3) ?> ct</div><?php } ?>
                                      <?php if ($builder['included_sides']['each'] !== null) { ?><div><strong>Each side:</strong> approximately <?= number_format((float) $builder['included_sides']['each'], 3) ?> ct</div><?php } ?>
                                      <div>Included in the setting price</div>
                                    </div>
                                  </div>
                                  <?php } ?>
                                </div>
                            <?php } else if($builder) { ?>
                                <?php $first_line = true; foreach ($builder['lines'] as $bl_label => $bl_value) { ?>
                                    <div<?= $first_line ? ' class="mt-3"' : '' ?>><span><?= htmlspecialchars($bl_label) ?>: </span> <span class="text-dark"><?= htmlspecialchars($bl_value) ?></span></div>
                                <?php $first_line = false; } ?>
                            <?php } else if($isDiamond) { ?>

                                <div class="mt-3"><span>cut: </span> <span class="text-dark"><?= $details['cut'] ?></span></div>

                                <div><span>shape: </span> <span class="text-dark"><?= $details['shape'] ?></span> </div>

                                <div><span>color: </span> <span class="text-dark"><?= $details['color'] ?></span> </div>

                                <div><span>depth: </span> <span class="text-dark"><?= $details['depth'] ?></span> </div>

                                <div><span>clarity: </span> <span class="text-dark"><?= $details['clarity'] ?></span></div>

                            <?php } else if($isRcInventory){ ?>

                                <div class="mt-3"><span>Metal: </span> <span class="text-dark"><?= $details['metal'] ?></span></div>

                                <div><span>Category: </span>  <span class="text-dark"><?= $details['category'] ?></span></div>

                                <div><span>Shape: </span> <span class="text-dark"><?= $details['shape'] ?></span></div>

                                <div><span>Size: </span> <span class="text-dark"> <?= $details['Size'] ?></span></div>

                            <?php } else if($isOvernightMounting){ ?>

                                <div class="mt-3"><span>Metal Type: </span> <span class="text-dark"><?= $details['metalType'] ?></span></div>

                                <div><span>Metal Color: </span>  <span class="text-dark"><?= $details['metalColor'] ?></span></div>

                                <div><span>Diamond Quality: </span> <span class="text-dark"><?= $details['diamondQuality'] ?></span></div>

                                <div><span>Size: </span> <span class="text-dark"> <?= $details['FingerSize'] ?></span></div>

                            <?php } else if($isBracelet){ ?>

                                <div class="mt-3"><span>Metal: </span> <span class="text-dark"><?= $details['metal'] ?></span></div>

                                <div><span>Weight: </span>  <span class="text-dark"><?= $details['weight'] ?></span></div>

                                <div><span>Chain Type: </span> <span class="text-dark"><?= $details['chain_type'] ?></span></div>

                                <div><span>Size: </span> <span class="text-dark"> <?= $details['ring_size'] ?></span></div>

                            <?php } else if($isJwelMen){ ?>

                                

                                <?php

                                    $info_raw = $details['Information'] ?? '';

                                    $info_pairs = [];

                                

                                    if (!empty($info_raw)) {

                                        $items = explode(',', $info_raw);

                                        foreach ($items as $item) {

                                            $parts = explode(':', $item, 2);

                                            if (count($parts) == 2) {

                                                $label = trim($parts[0]);

                                                $value = trim($parts[1]);

                                                $info_pairs[] = ['label' => $label, 'value' => $value];

                                            }

                                        }

                                    }

                                

                                    $first_four = array_slice($info_pairs, 0, 4);

                                    ?>

                                

                                    <?php if (!empty($first_four)) { ?>

                                        <?php foreach ($first_four as $info) { ?>

                                            <div>

                                                <span><?= $info['label'] ?>: </span>

                                                <span class="text-dark"><?= $info['value'] ?></span>

                                            </div>

                                        <?php } ?>

                                    <?php } ?>

                                    

                           <?php } else if($isJwelUnlimited){ ?>

                        

                            <?php

                            $info_raw = $details['product_details'] ?? '';

                            $info_pairs = [];

                        

                            if (!empty($info_raw)) {

                                // pecah berdasarkan koma

                                $items = explode(',', $info_raw);

                        

                                foreach ($items as $item) {

                                    $clean = trim($item);

                                    if ($clean !== '') {

                                        $info_pairs[] = $clean;

                                    }

                                }

                            }

                        

                            // Ambil 4 item pertama

                            $first_four = array_slice($info_pairs, 0, 4);

                            ?>

                        

                            <?php if (!empty($first_four)) { ?>

                                <?php foreach ($first_four as $text) { ?>

                                    <div>

                                        <span class="text-dark"><?= $text ?></span>

                                    </div>

                                <?php } ?>

                            <?php } ?>

                                

                            <?php } else if($isUrbanJewelry){ ?>

                                <div class="mt-3"><span>Karat: </span> <span class="text-dark"><?= $details['karat'] ?></span></div>

                                <div><span>Metal Color: </span>  <span class="text-dark"><?= $details['metal_color'] ?></span></div>

                                <div><span>Stone Type: </span> <span class="text-dark"><?= $details['stone_type'] ?></span></div>

                                <div><span>Category: </span> <span class="text-dark"> <?= $details['menu_category'] ?></span></div>

                            <?php } else if($isStuller){ ?>

                                <?php if (!empty($details['metal'])) { ?><div class="mt-3"><span>Metal: </span> <span class="text-dark"><?= htmlspecialchars($details['metal']) ?></span></div><?php } ?>

                                <?php if (!empty($details['product_type'])) { ?><div><span>Category: </span> <span class="text-dark"><?= htmlspecialchars($details['product_type']) ?></span></div><?php } ?>

                            <?php } else{ ?>

                                <div class="mt-3"><span>Metal: </span> <span class="text-dark"><?= $details['metal'] ?></span></div>

                                <div><span>Band Width: </span>  <span class="text-dark"><?= $details['metal_weight'] ?></span></div>

                                <div><span>Band: </span> <span class="text-dark"><?= $details['MerchandisingCategory4'] ?></span></div>

                                <div><span>Ring Size: </span> <span class="text-dark"> <?= $details['ring_size'] ?></span></div>

                            <?php } ?>

                            

                            

                        </div>

                      </div>

                      <div class="mt-3">

                        <a href="#" class="text-danger small me-2 btn-remove-item" data-id="<?= $cart_item_id ?>">Remove</a>

                        <a href="<?= $url ?>" class="text-primary small">Change</a>

                      </div>

                    </div>

                

                    <div class="text-md-end text-start mt-3 mt-md-0" style="min-width: 100px; font-size: 20px; font-weight: 500;">

                      $<?= $roundedPrice ?>

                    </div>

                  </div>

                </div>

            <?php } ?>

          </div>

          <div class="col-md-5">

              <div class="border rounded-5 bg-white col-md-12 p-4 shadow lh-lg">

                <div class="d-flex justify-content-between">

                  <span>Sub Total</span>

                  <span style="font-size: 20px;">$<?= number_format(ceil($subtotal), 0, '.', ','); ?></span>

                </div>

                <div class="d-flex justify-content-between">

                  <span>USPS Registered Mail</span>

                  <span style="font-size: 20px;">Free</span>

                </div>

                <div class="d-flex justify-content-between">

                  <span>Sales Tax <span data-bs-toggle="tooltip" title="Tax based on delivery address.">ⓘ</span></span>

                  <span style="font-size: 20px;">Free</span>

                </div>

                

                <div class="d-flex justify-content-between align-items-center pb-2 cursor-pointer" id="promoToggle" style="cursor: pointer;">

                  <span>Promo Code</span>

                  <span class="text-primary"><i class="bi bi-chevron-right"></i></span>

                </div>

            

                <div id="promoInput" class="my-2 d-none">

                  <input type="text" class="form-control" placeholder="Enter Promo Code">

                </div>

                

                <div class="border-bottom"></div>

            

                <div class="d-flex justify-content-between total-section fs-5 mt-4">

                  <span>Total</span>

                  <span class="fw-semibold">$<?= number_format(ceil($subtotal), 0, '.', ','); ?></span>

                </div>

            

                <div class="text-dark-blue mb-3" style="font-size: 13px; line-height: 1.4;"><?= htmlspecialchars(delivery_window_text(), ENT_QUOTES, 'UTF-8'); ?></div>

            

                <div class="d-flex justify-content-end gap-2 mb-3">

                  <button class="btn btn-light d-flex align-items-center px-3 py-2 border-0 rounded-0 me-3" id="toggle_engraving_notes" style="background-color: #f6fafd;">

                    <svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">

                        <path d="M5.2 0.500061H1V0.850061C1 1.62326 1.6268 2.25006 2.4 2.25006H5.2V0.500061ZM5.2 0.500061H10.8M5.2 0.500061V6.10006M10.8 0.500061H15V0.850061C15 1.62326 14.3732 2.25006 13.6 2.25006H10.8V0.500061ZM10.8 0.500061V6.10006M5.2 6.10006H10.8M5.2 6.10006L6.95 8.20006M10.8 6.10006L9.05 8.20006M9.05 8.20006H6.95M9.05 8.20006V9.43024C9.05 9.98716 8.82873 10.5213 8.43491 10.9152L8 11.3501L7.56509 10.9152C7.17127 10.5213 6.95 9.98716 6.95 9.43024V8.20006M1 14.5001H6.6C7.37322 14.5001 8 13.8733 8 13.1001M9.4 2.60006V2.60706M9.4 4.35006V4.35706" stroke="#080908" stroke-linecap="round" stroke-linejoin="round"/>

                    </svg>

                    Add Free Engraving

                  </button>



                  <button class="btn d-flex align-items-center px-3 py-2 border-bottom rounded-0" id="toggle_gift_notes" style="background-color: #fff;">

                    <svg width="19" height="15" viewBox="0 0 19 15" fill="none" xmlns="http://www.w3.org/2000/svg">

                        <path d="M9.5 8.31256C9.5 5.86706 4.4 2.10496 4.4 5.7973C4.4 7.06935 5.04872 8.31256 6.525 8.31256H9.5ZM9.5 8.31256C9.5 5.86706 14.6 2.10496 14.6 5.7973C14.6 7.06935 13.9513 8.31256 12.475 8.31256H9.5ZM9.5 8.31256L12.05 10.7501M9.5 8.31256L6.95 10.7501M9.5 1.00006V14.0001M1 8.31256H18M1 5.87506C1 3.57696 1 2.42792 1.74688 1.71399C2.49376 1.00006 3.69583 1.00006 6.1 1.00006H12.9C15.3041 1.00006 16.5062 1.00006 17.2531 1.71399C18 2.42792 18 3.57696 18 5.87506V9.12506C18 11.4231 18 12.5722 17.2531 13.2861C16.5062 14.0001 15.3041 14.0001 12.9 14.0001H6.1C3.69583 14.0001 2.49376 14.0001 1.74688 13.2861C1 12.5722 1 11.4231 1 9.12506V5.87506Z" stroke="#080908" stroke-linecap="round" stroke-linejoin="round"/>

                    </svg>

                    Add Gift Note

                  </button>

                  

                </div>

            

                <form method="post" action="">

                  <div <?php if ($this->session->userdata('checkout_gift_notes')) { ?> <?php }else{?> class="d-none" <?php }?> id="gift_note_section">

                      <textarea class="form-control" id="gift_notes" name="gift_notes" placeholder="Gift Notes"><?php if ($this->session->userdata('checkout_gift_notes')) {

  echo  $this->session->userdata('checkout_gift_notes');} ?></textarea>

                  </div>

                  <div <?php if ($this->session->userdata('checkout_engraving_notes')) { ?> <?php }else{?> class="d-none" <?php }?> id="engraving_note_section">

                      <textarea class="form-control mt-2" id="engraving_notes" name="engraving_notes" placeholder="Engraving Notes"><?php if ($this->session->userdata('checkout_engraving_notes')) {

  echo  $this->session->userdata('checkout_engraving_notes');} ?></textarea>

                  </div>

                  <?php $this->load->view('shoppingbasket/cause_picker', array('cause_subtotal' => $subtotal)); ?>

                  <?php $this->load->view('shoppingbasket/partials/secure_fulfillment_notice'); ?>
                  <button type="submit" name="checkout" value="1" class="btn btn-primary col-md-12 rounded-0 bg-dark-blue py-2 mt-2 border-0">

                    Checkout

                  </button>

                </form>

                <!--<div class="col-md-12 my-3 text-center">OR</div>-->

                <!--<div class="stripe col-md-12">-->

                <!--  <button type="button" class="btn btn-outline-primary w-100 py-2 d-flex justify-content-center align-items-center rounded-0">-->

                <!--    <img src="https://stripe.com/img/v3/home/twitter.png" alt="Stripe" style="height: 30px;" class="me-2">-->

                <!--    <span class="fw-semibold">Pay with Stripe</span>-->

                <!--  </button>-->

                <!--</div>-->

            

                <div class="mb-2 p-2 text-dark-blue" style="background: #8BC4F21C; font-size: 13px;"><strong>Shipping:</strong> We will mail your order via USPS Registered Mail to your nearest USPS post office, where you pick it up with your photo ID.</div>

            

                <div class="chat-contact">

                  <a href="#" class="btn btn-light border-0 py-3 rounded-0"> 

                    <svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">

                        <path d="M11.2494 11.2744H11.2584M15.2449 11.2744H15.2539M7.25391 11.2744H7.26288M21.2539 10.8411C21.2539 16.1243 16.7761 20.4078 11.2539 20.4078C10.6046 20.4087 9.95711 20.3486 9.31931 20.2289C8.86024 20.1426 8.63069 20.0995 8.47044 20.124C8.31018 20.1485 8.08309 20.2692 7.6289 20.5108C6.34405 21.1941 4.84586 21.4354 3.40502 21.1674C3.95265 20.4938 4.32666 19.6856 4.49169 18.8192C4.59169 18.2892 4.34391 17.7744 3.9728 17.3975C2.28724 15.6859 1.25391 13.3795 1.25391 10.8411C1.25391 5.55792 5.73169 1.27435 11.2539 1.27435C16.7761 1.27435 21.2539 5.55792 21.2539 10.8411Z" stroke="#080908" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>

                    </svg>

                    Chat with Us

                  </a>

                  <a href="tel:4709493349" class="btn btn-light border-0 py-3 rounded-0"> 

                    <svg width="20" height="21" viewBox="0 0 20 21" fill="none" xmlns="http://www.w3.org/2000/svg">

                        <path d="M6.91216 3.98658L6.5095 3.0806C6.24622 2.48823 6.11458 2.19203 5.91771 1.96536C5.67098 1.68129 5.34937 1.47229 4.98958 1.3622C4.70249 1.27435 4.37836 1.27435 3.73011 1.27435C2.78181 1.27435 2.30766 1.27435 1.90963 1.45664C1.44077 1.67137 1.01734 2.13763 0.848633 2.62495C0.705413 3.03864 0.746443 3.46378 0.828483 4.31405C1.70181 13.3646 6.66372 18.3265 15.7142 19.1998C16.5645 19.2819 16.9897 19.3229 17.4033 19.1797C17.8907 19.011 18.3569 18.5875 18.5717 18.1187C18.7539 17.7206 18.7539 17.2465 18.7539 16.2982C18.7539 15.6499 18.7539 15.3258 18.6661 15.0387C18.556 14.6789 18.347 14.3573 18.0629 14.1106C17.8363 13.9137 17.5401 13.7821 16.9477 13.5188L16.0417 13.1161C15.4002 12.831 15.0794 12.6885 14.7535 12.6575C14.4415 12.6278 14.127 12.6716 13.835 12.7853C13.5299 12.9041 13.2603 13.1288 12.7209 13.5782C12.1841 14.0256 11.9157 14.2493 11.5877 14.3691C11.2969 14.4753 10.9125 14.5147 10.6063 14.4695C10.2608 14.4186 9.99626 14.2773 9.46716 13.9945C7.82116 13.1149 6.91343 12.2072 6.03377 10.5611C5.75104 10.0321 5.60968 9.76745 5.55877 9.42205C5.51364 9.11575 5.55298 8.73135 5.6592 8.44065C5.77902 8.11263 6.00271 7.84421 6.45009 7.30735C6.89952 6.76803 7.12424 6.49837 7.24305 6.19326C7.35675 5.90129 7.40052 5.58675 7.37085 5.27483C7.33984 4.94887 7.19728 4.62811 6.91216 3.98658Z" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"/>

                    </svg>

                    470-949-3349

                  </a>

                </div>

            

                <div class="mt-4">

                  <small class="text-muted">Safe & Secure, and Certified Payment</small>

                  <div class="payment-icons mt-2 d-flex flex-wrap align-items-center gap-4">

                    <svg width="35" height="25" viewBox="0 0 35 25" fill="none" xmlns="http://www.w3.org/2000/svg">

                      <rect x="0.5" y="0.774353" width="34" height="23" rx="3.5" fill="white" stroke="#D9D9D9"/>

                      <path fill-rule="evenodd" clip-rule="evenodd" d="M10.6253 16.5326H8.50494L6.91495 10.4667C6.83949 10.1877 6.67925 9.94102 6.44354 9.82476C5.85531 9.53258 5.20712 9.30006 4.5 9.18278V8.94925H7.91567C8.38708 8.94925 8.74064 9.30006 8.79957 9.70748L9.62454 14.083L11.7438 8.94925H13.8052L10.6253 16.5326ZM14.9838 16.5326H12.9813L14.6302 8.94925H16.6327L14.9838 16.5326ZM19.2234 11.0501C19.2823 10.6416 19.6359 10.4081 20.0483 10.4081C20.6965 10.3495 21.4026 10.4667 21.9919 10.7579L22.3454 9.12516C21.7562 8.89163 21.108 8.77435 20.5198 8.77435C18.5762 8.77435 17.162 9.82476 17.162 11.2826C17.162 12.3916 18.1637 12.974 18.8708 13.3248C19.6359 13.6746 19.9305 13.9081 19.8716 14.2579C19.8716 14.7826 19.2823 15.0161 18.6941 15.0161C17.9869 15.0161 17.2798 14.8412 16.6327 14.5491L16.2791 16.1828C16.9862 16.474 17.7512 16.5912 18.4584 16.5912C20.6376 16.6489 21.9919 15.5995 21.9919 14.0244C21.9919 12.0408 19.2234 11.9246 19.2234 11.0501ZM29 16.5326L27.41 8.94925H25.7022C25.3486 8.94925 24.9951 9.18278 24.8772 9.53258L21.9329 16.5326H23.9943L24.4058 15.4246H26.9386L27.1743 16.5326H29ZM25.9968 10.9914L26.585 13.8495H24.9361L25.9968 10.9914Z" fill="#172B85"/>

                    </svg>



                    <svg width="36" height="25" viewBox="0 0 36 25" fill="none" xmlns="http://www.w3.org/2000/svg">

                      <rect x="0.609375" y="0.774353" width="34" height="23" rx="3.5" fill="#1F72CD" stroke="#D9D9D9"/>

                      <path d="M10.4629 9.62592V8.77435H14.2627L15.0967 10.6445L15.9111 8.77435H25.3945L26.3564 9.87885L27.3877 8.77435H31.7959L28.6055 12.4179L31.7959 16.0302L27.3184 16.0214L26.3262 14.8954L25.2656 16.0214H16.5479V15.121L16.1748 16.0214H14.0059L13.6328 15.1396V16.0214H9.44141L8.96875 14.8661H7.88965L7.41797 16.0214H3.60938L6.79004 8.77435H10.04L10.4629 9.62592ZM5.29688 15.0029H6.65332L7.13281 13.8378H9.72656L10.207 15.0038H12.7402V10.9286L14.5449 15.0038H15.6465L17.4414 10.9286L17.4512 15.0038H18.6826V9.80365H16.6592L15.1572 13.3271L13.5273 9.80365H11.4941V14.7177L9.38379 9.80365H7.52734C7.51086 9.84206 5.29688 15.0029 5.29688 15.0029ZM19.8086 14.9999H24.7373L26.3262 13.2783L27.8574 14.9999H29.458L27.1309 12.4169L29.458 9.80365H27.9268L26.3457 11.5058L24.8145 9.80365H19.8086V14.9999ZM25.5312 12.3974L24.1084 13.9238H21.0449V12.8876H23.7764V11.829H21.0449V10.8788H24.1689L25.5312 12.3974ZM9.28418 12.7597H7.57617L8.43066 10.6835L9.28418 12.7597Z" fill="white"/>

                    </svg>

                    

                    <svg width="36" height="25" viewBox="0 0 36 25" fill="none" xmlns="http://www.w3.org/2000/svg">

                      <rect x="1.16797" y="0.774353" width="34" height="23" rx="3.5" fill="white" stroke="#D9D9D9"/>

                      <path d="M15.668 23.2744L34.668 17.5244V20.2744C34.668 21.9312 33.3248 23.2744 31.668 23.2744H15.668Z" fill="#FD6020"/>

                      <path d="M15.8525 9.38523C16.2184 9.38523 16.6366 9.43889 16.9502 9.65378V10.728C16.6889 10.4058 16.2706 10.1909 15.8525 10.1909C15.0163 10.2447 14.3374 10.9973 14.3896 11.8569V11.9643C14.3898 12.8238 15.0691 13.4682 15.9053 13.4682C16.3232 13.4681 16.689 13.2534 16.9502 12.9311V14.0053C16.5845 14.1665 16.2187 14.2738 15.8008 14.2739C14.4943 14.2739 13.4484 13.1463 13.4482 11.8032C13.4482 10.4063 14.4937 9.27783 15.8525 9.38523ZM24.0586 12.6089L25.3125 9.38523H26.2529L24.3193 14.2739H23.8486L21.915 9.38523H22.8564L24.0586 12.6089ZM11.6719 9.27781C12.1421 9.27794 12.6128 9.49266 12.9785 9.81492L12.5078 10.4594C12.2989 10.2447 12.0375 10.0836 11.7764 10.0835C11.4629 10.0298 11.2008 10.2983 11.1484 10.6206C11.1484 10.8892 11.3055 10.9975 11.8281 11.2124C12.8734 11.6422 13.1352 11.9642 13.1875 12.6089V12.77C13.1352 13.6296 12.4554 14.2739 11.6191 14.2202C10.992 14.2202 10.3644 13.8981 10.0508 13.3071L10.626 12.7163C10.7828 13.0924 11.1493 13.3608 11.5674 13.3608H11.6191C11.9327 13.3608 12.2461 13.0387 12.2461 12.6626C12.2461 12.4478 12.142 12.2866 11.9854 12.1792C11.7763 12.0717 11.5665 11.9643 11.3574 11.9106C10.5214 11.642 10.2607 11.2652 10.2607 10.6206V10.5669C10.3132 9.81487 10.9403 9.22409 11.6719 9.27781ZM6.23633 9.38523C7.49048 9.43918 8.48292 10.5139 8.43066 11.8032C8.43058 12.5015 8.11724 13.1459 7.59473 13.6294C7.12435 14.0055 6.54952 14.2202 5.97461 14.1665H4.66797V9.38523H6.23633ZM9.68555 14.1665H8.79688V9.38523H9.68555V14.1665ZM29.1797 10.1909H27.5596V11.2661H29.1279V12.0718H27.5596V13.3608H29.1797V14.1665H26.6719V9.38523H29.1797V10.1909ZM31.0615 9.38523C32.1066 9.38524 32.6815 9.86863 32.6816 10.7817C32.7339 11.4801 32.2638 12.0716 31.6367 12.1792L33.0479 14.1665H31.9502L30.748 12.2329H30.6436V14.1665H29.7549V9.38523H31.0615ZM5.81738 10.1909H5.55664V13.3608H5.81738C6.23543 13.4145 6.70594 13.2534 7.01953 12.9848C7.33305 12.6625 7.49017 12.2329 7.49023 11.7495C7.49023 11.3197 7.33312 10.8892 7.01953 10.5669C6.70594 10.2984 6.23534 10.1372 5.81738 10.1909ZM30.6436 11.5884H30.9043C31.4792 11.5884 31.7412 11.319 31.7412 10.8354C31.741 10.4059 31.479 10.1372 30.9043 10.1372H30.6436V11.5884Z" fill="black"/>

                      <path fill-rule="evenodd" clip-rule="evenodd" d="M19.6151 9.27435C18.3085 9.27435 17.2109 10.3489 17.2109 11.7458C17.2109 13.089 18.2562 14.2172 19.6151 14.271C20.974 14.3247 22.0193 13.1964 22.0716 11.7995C22.0193 10.4026 20.974 9.27435 19.6151 9.27435V9.27435Z" fill="#FD6020"/>

                    </svg>

                    

                    <svg width="36" height="25" viewBox="0 0 36 25" fill="none" xmlns="http://www.w3.org/2000/svg">

                      <rect x="0.722656" y="0.774353" width="34" height="23" rx="3.5" fill="white" stroke="#D9D9D9"/>

                      <path d="M22.3984 5.27435C26.1671 5.27435 29.2227 8.36526 29.2227 12.1777C29.2225 15.9899 26.167 19.08 22.3984 19.08C20.709 19.0799 19.1643 18.4575 17.9727 17.4286C16.781 18.4575 15.2363 19.0799 13.5469 19.08C9.77832 19.08 6.72284 15.9899 6.72266 12.1777C6.72266 8.36526 9.77821 5.27435 13.5469 5.27435C15.236 5.27446 16.7811 5.89621 17.9727 6.92474C19.1642 5.89621 20.7093 5.27446 22.3984 5.27435Z" fill="#ED0006"/>

                      <path d="M22.3984 5.27435C26.1671 5.27435 29.2227 8.36526 29.2227 12.1777C29.2225 15.9899 26.167 19.08 22.3984 19.08C20.709 19.0799 19.1643 18.4575 17.9727 17.4286C19.439 16.1626 20.37 14.2807 20.3701 12.1777C20.3701 10.0742 19.4395 8.19087 17.9727 6.92474C19.1642 5.89621 20.7093 5.27446 22.3984 5.27435Z" fill="#F9A000"/>

                      <path d="M17.9717 6.92535C19.4383 8.19148 20.3691 10.074 20.3691 12.1773C20.3691 14.2804 19.438 16.1622 17.9717 17.4283C16.5054 16.1622 15.5742 14.2804 15.5742 12.1773C15.5742 10.074 16.5051 8.19148 17.9717 6.92535Z" fill="#FF5E00"/>

                    </svg>

                    

                    <svg width="36" height="25" viewBox="0 0 36 25" fill="none" xmlns="http://www.w3.org/2000/svg">

                      <rect x="1.39062" y="0.774353" width="34" height="23" rx="3.5" fill="white" stroke="#D9D9D9"/>

                      <path d="M28.3319 14.5497H28.3564L29.7519 9.98529H30.9569L28.8759 15.8935C28.401 17.2464 27.8573 17.6922 26.7021 17.6923C26.6139 17.6923 26.3194 17.6828 26.2509 17.663V16.7363C26.3242 16.7462 26.5054 16.7558 26.5985 16.7558C27.1224 16.7558 27.4164 16.5327 27.5976 15.9531L27.705 15.6113L25.6982 9.98529H26.9364L28.3319 14.5497ZM10.8964 9.3017C11.1607 9.32152 11.9243 9.40064 12.414 10.1337C12.374 10.1639 11.5087 10.6703 11.5185 11.7304C11.5284 12.993 12.6052 13.4159 12.6249 13.4296C12.6151 13.4594 12.4531 14.0294 12.0566 14.6142C11.709 15.1296 11.352 15.6354 10.7841 15.6454C10.2357 15.6554 10.0544 15.3134 9.42276 15.3134C8.79604 15.3134 8.5902 15.6354 8.0712 15.6552C7.52295 15.6749 7.10725 15.11 6.75968 14.5947C6.04972 13.5538 5.50571 11.6605 6.24014 10.3818C6.59759 9.74248 7.24901 9.34091 7.94913 9.33099C8.48766 9.32115 8.98244 9.6933 9.31046 9.6933C9.63365 9.69302 10.2161 9.26212 10.8964 9.3017ZM22.9999 9.91107C24.3562 9.91107 25.2382 10.6299 25.2382 11.7451V15.5908H24.1405V14.664H24.1161C23.8028 15.2685 23.1131 15.6502 22.3691 15.6503C21.2674 15.6503 20.498 14.9864 20.498 13.9853C20.498 12.9941 21.2424 12.4241 22.6181 12.3398L24.0966 12.2509V11.8242C24.0966 11.1947 23.6904 10.8525 22.9657 10.8525C22.3686 10.8525 21.9329 11.1649 21.8446 11.6406H20.7773C20.8117 10.6396 21.7418 9.91118 22.9999 9.91107ZM17.6923 7.8642C19.1708 7.8642 20.2038 8.89485 20.204 10.4013C20.204 11.908 19.1515 12.9492 17.6532 12.9492H16.0136V15.5908H14.828V7.8642H17.6923ZM22.7802 13.1425C22.0411 13.1871 21.6535 13.4696 21.6532 13.955C21.6532 14.4258 22.055 14.7332 22.6864 14.7333C23.4894 14.7333 24.0966 14.2177 24.0966 13.4941V13.0585L22.7802 13.1425ZM16.0126 11.9433H17.3739C18.4069 11.9433 18.9949 11.3833 18.995 10.4072C18.995 9.43077 18.407 8.87494 17.3788 8.87494H16.0126V11.9433ZM10.9013 7.27435C10.9502 7.76987 10.7594 8.25534 10.4706 8.61713C10.1769 8.96891 9.70711 9.24641 9.23722 9.20697C9.17859 8.73127 9.40842 8.22619 9.67764 7.914C9.97138 7.55225 10.4851 7.29425 10.9013 7.27435Z" fill="black"/>

                    </svg>



                  </div>

                </div>

              </div>

          </div>

        </div>

        

        <div class="text-center my-5">

          <h4 class="mb-5" style="font-size: 40px;">WHY DIAMOND BAYOU ?</h4>

          <div class="row justify-content-center h-25">

            

            <div class="col-6 col-md-2 border-end">

              <div class="mt-5 mb-4 h-25">

                <i class="bi bi-shield-check" style="font-size: 1.5rem;"></i>

              </div>

              <small>Lifetime warranty</small>

            </div>

        

            <div class="col-6 col-md-2 border-end">

              <div class="mt-5 mb-4 h-25">

                <svg width="22" height="21" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg">

                    <path d="M14.5 13.5L16.5 15.5M14 20C15.8623 20 16.7935 20 17.5391 19.7286C18.789 19.2737 19.7737 18.289 20.2286 17.0391C20.5 16.2935 20.5 15.3623 20.5 13.5M8 20C6.13769 20 5.20653 20 4.46091 19.7286C3.21096 19.2737 2.22633 18.289 1.77138 17.0391C1.5 16.2935 1.5 15.3623 1.5 13.5M8 1C6.13769 1 5.20653 1 4.46091 1.27138C3.21096 1.72632 2.22633 2.71096 1.77138 3.96091C1.5 4.70653 1.5 5.63768 1.5 7.5M14 1C15.8623 1 16.7935 1 17.5391 1.27138C18.789 1.72632 19.7737 2.71096 20.2286 3.96091C20.5 4.70653 20.5 5.63768 20.5 7.5M15.5 9.99999C15.5 7.51472 13.4853 5.5 11 5.5C8.51472 5.5 6.5 7.51472 6.5 9.99999C6.5 12.4853 8.51472 14.5 11 14.5C13.4853 14.5 15.5 12.4853 15.5 9.99999Z" stroke="#141B34" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>

                </svg>

              </div>

              <small>Authenticity inspection</small>

            </div>

        

            <div class="col-6 col-md-2 border-end mt-4 mt-md-0">

              <div class="mt-5 mb-4 h-25">

                <svg width="18" height="15" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg">

                    <path d="M8 1.5H12.5C14.9853 1.5 17 3.51472 17 6C17 8.4853 14.9853 10.5 12.5 10.5H1M1 10.5C1.00001 9.7095 3.99998 7.5 3.99998 7.5M1 10.5C0.99999 11.2906 4 13.5 4 13.5" stroke="#080908" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>

                </svg>

              </div>

              <small>30 days Returns</small>

            </div>

        

            <div class="col-6 col-md-2 border-end mt-4 mt-md-0">

              <div class="mt-5 mb-4 h-25">

                <i class="bi bi-truck" style="font-size: 1.5rem;"></i>

              </div>

              <small>Free Insured Shipping</small>

            </div>

        

            <div class="col-6 col-md-2 mt-4 mt-md-0">

              <div class="mt-5 mb-4 h-25">

                <svg width="23" height="19" viewBox="0 0 23 19" fill="none" xmlns="http://www.w3.org/2000/svg">

                    <path d="M21.5 8V2.92705C21.5 2.35889 21.1756 1.84452 20.6329 1.67632C19.6903 1.38421 17.9794 1 15.5 1C10.9209 1 9.6967 2.67747 3.37798 1.42361C2.42079 1.23366 1.5 1.94531 1.5 2.92116V12.9382C1.5 13.6265 1.97265 14.231 2.6448 14.3792C8.21199 15.6069 10.0572 14.6995 13 14.2859M1.5 5C3.45133 5 5.20483 3.40507 5.42901 1.75417M18.0005 1.5C18.0005 3.53964 19.7655 5.46899 21.5 5.46899M5.50049 14.4961C5.50049 12.287 3.70963 10.4961 1.50049 10.4961M15.5 13C15.5 12.4477 15.9477 12 16.5 12H21.5L20 10M21.5 15C21.5 15.5523 21.0523 16 20.5 16H15.5L17 18M13.9998 8C13.9998 9.3807 12.8805 10.5 11.4998 10.5C10.119 10.5 8.99976 9.3807 8.99976 8C8.99976 6.61929 10.119 5.5 11.4998 5.5C12.8805 5.5 13.9998 6.61929 13.9998 8Z" stroke="#141B34" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>

                </svg>

              </div>

              <small>100% Money-Back Guarantee</small>

            </div>

        

          </div>

        </div>

    </div>

</div>



<script>

    document.getElementById('promoToggle').addEventListener('click', function () {

      var promoInput = document.getElementById('promoInput');

      promoInput.classList.toggle('d-none');

    });

  

    document.addEventListener('DOMContentLoaded', function () {

      const removeButtons = document.querySelectorAll('.btn-remove-item');

    

      removeButtons.forEach(function (button) {

        button.addEventListener('click', function (e) {

          e.preventDefault();

          const itemId = this.getAttribute('data-id');

          const row = this.closest('.row');

    

          if (confirm('Are you sure you want to remove this item?')) {

            fetch('<?= base_url('shoppingbasket/delete_item') ?>', {

              method: 'POST',

              headers: {

                'Content-Type': 'application/x-www-form-urlencoded'

              },

              body: `id=${encodeURIComponent(itemId)}`

            })

            .then(response => response.json())

            .then(data => {

              if (data.success) {

                // Reload page after successful delete

                location.reload();

              } else {

                alert('Failed to remove item.');

              }

            })

            .catch(error => {

              console.error('Error:', error);

              alert('An error occurred.');

            });

          }

        });

      });

    });

</script>

<script>

    // To Toggle Gift Note Section

    document.getElementById('toggle_gift_notes').addEventListener('click', function () {

      var giftNotes = document.getElementById('gift_note_section');

      var giftNoteInput = document.getElementById('gift_notes');

      giftNotes.classList.toggle('d-none');

      if(hasClass(giftNotes,'d-none')){

          console.log('removeAttribute');

          giftNoteInput.removeAttribute('required');

      }else{

          giftNoteInput.setAttribute('required',true);

      }

    });

    // Toggle Engraving Note Section

    document.getElementById('toggle_engraving_notes').addEventListener('click', function () {

      var engravingNotes = document.getElementById('engraving_note_section');

      var engravingNoteInput = document.getElementById('engraving_notes');

      engravingNotes.classList.toggle('d-none');

      if(hasClass(engravingNotes,'d-none')){

          console.log('removeAttribute');

          engravingNoteInput.removeAttribute('required');

      }else{

          engravingNoteInput.setAttribute('required',true);

      }

    });

    function hasClass(element, cls) {

        return (' ' + element.className + ' ').indexOf(' ' + cls + ' ') > -1;

    }

</script>
