
            <?php
                $images = array();
                $diamond_images = isset($product['diamond']) && is_array($product['diamond'])
                    ? $product['diamond'] : array();

                // Vendor feeds may store one URL per image field or several
                // URLs separated by semicolons in image1. Normalize both
                // formats before rendering the shared product carousel.
                for ($n = 1; $n <= 12; $n++) {
                    $field = 'image' . $n;
                    if (empty($diamond_images[$field])) {
                        continue;
                    }
                    foreach (preg_split('/\s*;\s*/', (string) $diamond_images[$field]) as $image_url) {
                        $image_url = trim($image_url);
                        if ($image_url === '') {
                            continue;
                        }
                        $image_url = preg_replace('#^http://#i', 'https://', $image_url);
                        $images[$image_url] = $image_url;
                    }
                }
                $images = array_values($images);

                // Overnight's legacy gemfind image URLs now return 404. Use
                // a site-owned product image when the supplier asset has
                // disappeared instead of leaving a broken image element.
                $fallback_image = SITE_URL . 'assets_new_home/img/lab-diamond-ring.png';
                $main_image = !empty($product['view1_shapeimage'])
                    ? preg_replace('#^http://#i', 'https://', trim((string) $product['view1_shapeimage']))
                    : (isset($images[0]) ? $images[0] : $fallback_image);
                if (empty($images) && $main_image !== '') {
                    $images[] = $main_image;
                }

                $carousel_id = 'carousel-' . uniqid();
                $image_alt = !empty($product['ringName']) ? $product['ringName'] : 'Product Image';
            ?>
            
            <div class="product-card rounded-0 pb-5">
              <div class="icons z-3">
                <button class="icon-button mt-2"><i class="bi bi-heart border border-1 border-muted rounded-circle p-2"></i></button>
                <br>
                <button class="icon-button mt-4"><i class="bi bi-share border border-1 border-muted rounded-circle p-2"></i></button>
              </div>
                <?php if (!empty($images)): ?>
                  <div id="<?= $carousel_id ?>" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                      <?php foreach ($images as $index => $image_url): ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                          <img 
                            src="<?= htmlspecialchars(trim($image_url), ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($image_alt, ENT_QUOTES, 'UTF-8') ?>"
                            class="d-block w-100 w-75"
                            onerror="this.onerror=null;this.src='<?= htmlspecialchars($fallback_image, ENT_QUOTES, 'UTF-8') ?>';"
                          >
                        </div>
                      <?php endforeach; ?>
                    </div>
                
                    <?php if (count($images) > 1): ?>
                      <div class="carousel-indicators position-absolute">
                        <?php foreach ($images as $index => $image_url): ?>
                          <button type="button" data-bs-target="#<?= $carousel_id ?>" data-bs-slide-to="<?= $index ?>" class="<?= $index === 0 ? 'active' : '' ?>" aria-current="<?= $index === 0 ? 'true' : 'false' ?>" aria-label="Slide <?= $index + 1 ?>"></button>
                        <?php endforeach; ?>
                      </div>
                    <?php endif; ?>
                  </div>
                <?php else: ?>
                  <!-- Optional fallback image if gallery is empty -->
                  <div class="product-image">
                    <img src="<?= htmlspecialchars($main_image, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($image_alt, ENT_QUOTES, 'UTF-8') ?>">
                  </div>
                <?php endif; ?>
              <div class="product-title text-start mt-4"><?= $product['diamond']['name'] ?></div>
              <div class="product-sku text-start"><span class="text-dark">SKU:</span> <?= $product['diamond']['sku'] ?></div>
              <div class="row">
                  <div class="product-price text-start col-md-6 mt-4">
                      $<?= number_format(ceil($product['diamond']['price']), 0, '.', ','); ?>
                      <span class="text-muted" style="font-size: 0.75rem;">Retail Price</span>
                    </div>
              </div>

              <?php $positionClass = (!empty($position_end) && $position_end) ? 'end-75' : 'start-75';?>
              <div class="product-details col-md-12 position-absolute top-0 <?= $positionClass ?> h-100 z-3" style="background: #fff;">
                <div class="container py-4 border" style="background: #fff;">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="d-flex justify-content-start close-icon" style="cursor: pointer;">
                        <svg width="48" height="45" viewBox="0 0 48 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <rect x="0.5" width="46.5789" height="45" rx="22.5" fill="white"/>
                          <rect x="0.894737" y="0.394737" width="45.7895" height="44.2105" rx="22.1053" stroke="#0C4C7F" stroke-opacity="0.11" stroke-width="0.789474"/>
                          <path d="M33.6587 12.6316L13.9219 32.3684M13.9219 12.6316L33.6587 32.3684" stroke="#080908" stroke-width="2.36842" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                      </div>

                      <div class="row g-2 mb-3 mt-2">
                          <div class="col-lg-8 h-100">
                            <img 
                              src="<?= !empty($product['diamond']['image1']) ? htmlspecialchars($product['diamond']['image1'], ENT_QUOTES, 'UTF-8') : htmlspecialchars($fallback_image, ENT_QUOTES, 'UTF-8') ?>"
                              class="img-fluid border rounded" 
                              alt="Thumb 1"
                              onerror="this.onerror=null;this.src='<?= htmlspecialchars($fallback_image, ENT_QUOTES, 'UTF-8') ?>';"
                            >
                          </div>
                          <div class="col-lg-4 d-flex flex-column gap-2">
                            <img 
                              src="<?= !empty($product['diamond']['image2']) ? htmlspecialchars($product['diamond']['image2'], ENT_QUOTES, 'UTF-8') : htmlspecialchars($fallback_image, ENT_QUOTES, 'UTF-8') ?>"
                              class="img-fluid border rounded" 
                              alt="Thumb 2"
                              onerror="this.onerror=null;this.src='<?= htmlspecialchars($fallback_image, ENT_QUOTES, 'UTF-8') ?>';"
                            >
                            <img 
                              src="<?= !empty($product['diamond']['image3']) ? htmlspecialchars($product['diamond']['image3'], ENT_QUOTES, 'UTF-8') : htmlspecialchars($fallback_image, ENT_QUOTES, 'UTF-8') ?>"
                              class="img-fluid border rounded" 
                              alt="Thumb 3"
                              onerror="this.onerror=null;this.src='<?= htmlspecialchars($fallback_image, ENT_QUOTES, 'UTF-8') ?>';"
                            >
                          </div>
                        </div>
                    </div>
                    
                    <div class="col-md-12">
                      <div class="d-flex align-items-center gap-2 pe-3">
                        <div class="col-md-10 pe-4">
                            <a href="<?= $product['url'] ?>" target="_blank" class="btn btn-primary bg-dark-blue flex-fill py-2 col-md-12 rounded-0 text-white">
                                View More Details
                            </a>
                        </div>
                        <div class="col-md-2 pe-2">
                            <button class="btn btn-dark flex-fill fw-bold py-2 col-md-12 rounded-0">
                                <svg width="23" height="24" viewBox="0 0 23 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <path fill-rule="evenodd" clip-rule="evenodd" d="M11.5003 0.000244141C8.70208 0.000244141 6.4337 2.26863 6.4337 5.06682V5.53161C6.02768 5.61175 5.65239 5.72617 5.29197 5.8914C4.21953 6.38303 3.31164 7.17354 2.67714 8.16816C2.2931 8.77016 2.06523 9.44358 1.88622 10.2651C1.71083 11.07 1.57147 12.0734 1.39417 13.35L1.38435 13.4207C1.15619 15.0634 0.977827 16.3476 0.923653 17.382C0.868648 18.4322 0.935188 19.3074 1.25113 20.1109C1.76752 21.4242 2.72098 22.5192 3.95073 23.2114C4.70313 23.6349 5.56086 23.8212 6.60869 23.9112C7.6407 23.9998 8.9372 23.9998 10.5957 23.9998H12.4048C14.0633 23.9998 15.3598 23.9998 16.3919 23.9112C17.4397 23.8212 18.2974 23.6349 19.0498 23.2114C20.2796 22.5192 21.233 21.4242 21.7494 20.1109C22.0654 19.3074 22.1319 18.4322 22.0769 17.382C22.0227 16.3476 21.8443 15.0633 21.6162 13.4205L21.6064 13.3499C21.4291 12.0734 21.2897 11.0699 21.1143 10.2651C20.9353 9.44358 20.7074 8.77016 20.3234 8.16816C19.6889 7.17354 18.781 6.38303 17.7086 5.8914C17.3481 5.72617 16.9729 5.61175 16.5668 5.53161V5.06682C16.5668 2.26863 14.2985 0.000244141 11.5003 0.000244141ZM7.23368 11.2C6.79186 11.2 6.4337 10.8419 6.4337 10.4V7.17411C6.25996 7.22226 6.10422 7.27912 5.95872 7.34582C5.16604 7.7092 4.49499 8.2935 4.02601 9.02865C3.78393 9.40813 3.60817 9.87759 3.4495 10.6057C3.2887 11.3437 3.15722 12.2864 2.97438 13.6028C2.73983 15.2916 2.57159 16.5079 2.52143 17.4657C2.47169 18.4155 2.54458 19.0281 2.74013 19.5254C3.12181 20.4961 3.82654 21.3055 4.73548 21.8171C5.20117 22.0792 5.79796 22.2357 6.74561 22.3171C7.70113 22.3991 8.92902 22.3998 10.6341 22.3998H12.3665C14.0715 22.3998 15.2994 22.3991 16.2549 22.3171C17.2026 22.2357 17.7994 22.0792 18.2651 21.8171C19.174 21.3055 19.8787 20.4961 20.2604 19.5254C20.456 19.0281 20.5289 18.4155 20.4791 17.4657C20.4289 16.5079 20.2607 15.2916 20.0262 13.6028C19.8433 12.2864 19.7118 11.3437 19.551 10.6057C19.3924 9.87759 19.2166 9.40813 18.9745 9.02865C18.5055 8.2935 17.8345 7.7092 17.0418 7.34582C16.8963 7.27912 16.7406 7.22226 16.5668 7.17411V10.4C16.5668 10.8419 16.2087 11.2 15.7669 11.2C15.325 11.2 14.9669 10.8419 14.9669 10.4V6.96543C14.2908 6.93399 13.4563 6.93345 12.3665 6.93345H10.634C9.5442 6.93345 8.70976 6.93399 8.03367 6.96543V10.4C8.03367 10.8419 7.6755 11.2 7.23368 11.2ZM12.4148 5.33348C13.4173 5.33347 14.2545 5.33346 14.9669 5.36404V5.06682C14.9669 3.15226 13.4148 1.60021 11.5003 1.60021C9.58572 1.60021 8.03367 3.15226 8.03367 5.06682V5.36404C8.74606 5.33346 9.58325 5.33347 10.5857 5.33348H12.4148Z" fill="white"/>
                                </svg>
                            </button>
                        </div>
                      </div>
              
                      <div class="row text-center pe-3">
                        <div class="col-6">
                          <div class="border rounded py-2 bg-gray rounded-0">
                            <a href="mailto:support@godstonediamonds.com">
                                <svg width="22" height="20" viewBox="0 0 22 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <path d="M0.757812 4L7.67083 7.91697C10.2194 9.361 11.2962 9.361 13.8448 7.91697L20.7578 4M0.773583 11.4756C0.838953 14.5412 0.871643 16.0739 2.00277 17.2094C3.13389 18.3448 4.70814 18.3843 7.85664 18.4634C9.79711 18.5122 11.7185 18.5122 13.659 18.4634C16.8075 18.3843 18.3817 18.3448 19.5129 17.2094C20.644 16.0739 20.6767 14.5412 20.742 11.4756C20.7631 10.4899 20.7631 9.5101 20.742 8.5244C20.6767 5.45886 20.644 3.92609 19.5129 2.79066C18.3817 1.65523 16.8075 1.61568 13.659 1.53657C11.7185 1.48781 9.79711 1.48781 7.85663 1.53656C4.70814 1.61566 3.13389 1.65521 2.00276 2.79065C0.871633 3.92608 0.838952 5.45885 0.773572 8.5244C0.752552 9.5101 0.752563 10.4899 0.773583 11.4756Z" stroke="#141B34" stroke-width="1.5" stroke-linejoin="round"/>
                                </svg>
                                Email Us
                            </a>
                          </div>
                        </div>
                        <div class="col-6">
                          <div class="border rounded py-2 bg-gray rounded-0">
                            <a href="tel:+14044424876" >
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <path d="M7.41607 3.71223L7.01341 2.80625C6.75013 2.21388 6.61849 1.91768 6.42162 1.69101C6.17489 1.40694 5.85328 1.19794 5.49349 1.08785C5.2064 1 4.88227 1 4.23402 1C3.28572 1 2.81157 1 2.41354 1.18229C1.94468 1.39702 1.52125 1.86328 1.35254 2.3506C1.20932 2.76429 1.25035 3.18943 1.33239 4.0397C2.20572 13.0902 7.16763 18.0521 16.2181 18.9254C17.0684 19.0075 17.4936 19.0485 17.9072 18.9053C18.3946 18.7366 18.8608 18.3131 19.0756 17.8443C19.2578 17.4462 19.2578 16.9721 19.2578 16.0238C19.2578 15.3755 19.2578 15.0514 19.17 14.7643C19.0599 14.4045 18.8509 14.0829 18.5668 13.8362C18.3402 13.6393 18.044 13.5077 17.4516 13.2444L16.5456 12.8417C15.9041 12.5566 15.5833 12.4141 15.2574 12.3831C14.9454 12.3534 14.6309 12.3972 14.3389 12.5109C14.0338 12.6297 13.7642 12.8544 13.2248 13.3038C12.688 13.7512 12.4196 13.9749 12.0916 14.0947C11.8008 14.2009 11.4164 14.2403 11.1102 14.1951C10.7647 14.1442 10.5002 14.0029 9.97107 13.7201C8.32507 12.8405 7.41734 11.9328 6.53768 10.2867C6.25495 9.7577 6.11359 9.4931 6.06268 9.1477C6.01755 8.8414 6.05689 8.457 6.16311 8.1663C6.28293 7.83828 6.50662 7.56986 6.954 7.033C7.40343 6.49368 7.62815 6.22402 7.74696 5.91891C7.86066 5.62694 7.90443 5.3124 7.87476 5.00048C7.84375 4.67452 7.70119 4.35376 7.41607 3.71223Z" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"/>
                                </svg>
                                +1 404 442 4876
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <?php
                    $collapseId = 'productDetailCollapse-' . uniqid();
                  ?>
                  <div class="mt-4 text-start accordion" id="accordion-<?= $collapseId ?>">
                    <button class="btn col-md-12 text-start border-bottom"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#<?= $collapseId ?>"
                            aria-expanded="false"
                            aria-controls="<?= $collapseId ?>">
                      Product Details
                    </button>
                      <div class="collapse px-2" id="<?= $collapseId ?>" data-bs-parent="#accordion-<?= $collapseId ?>">
                      <div class="container py-3 lh-lg">
                        <?php
                        $diamond = $product['diamond'] ?? [];
                        
                        $specs = [];
                        
                        if (!empty($diamond)) {
                            if ($product['diamond']['is_jwellery_men'] == 'true'){
    
                                $productDetail = $product['diamond']['Product_Detail'] ?? '';
                                $information   = $product['diamond']['Information'] ?? '';
                        
                                $combined = $productDetail . ', ' . $information;
                        
                                $pairs = explode(',', $combined);
                        
                                foreach ($pairs as $pair) {
                                    $parts = explode(':', $pair, 2);
                        
                                    if (count($parts) == 2) {
                                        $label = trim($parts[0]);
                                        $value = trim($parts[1]);
                                        $specs[] = [
                                            'label' => $label,
                                            'value' => $value
                                        ];
                                    }
                                }
                            } elseif ($product['diamond']['is_engagement_rings'] == 'true'){
    
                                $details = explode(" / ", $diamonds['descriptionNdetails']);
                                
                                $specs = [
                                    ['label' => 'Item Number', 'value' => $details['0'] ?? '-'],
                                    ['label' => 'Type', 'value' => $details['1'] ?? '-'],
                                    ['label' => 'Metal', 'value' => $details['2'] ?? '-'],
                                    ['label' => 'Shape', 'value' => $details['3'] ?? '-'],
                                    ['label' => 'Width', 'value' => $details['4'] ?? '-'],
                                    ['label' => 'Category', 'value' => $details['5'] ?? '-'],
                                    ['label' => 'Setting Type', 'value' => '$' . $details['6'] ?? '-']
                                ];
                                
                            } else {
                                $specs = [
                                    ['label' => 'SKU', 'value' => $diamond['sku'] ?? '-'],
                                    ['label' => 'Metal Type', 'value' => $diamond['metal_type'] ?? '-'],
                                    ['label' => 'Metal Color', 'value' => $diamond['metal_color'] ?? '-'],
                                    ['label' => 'Metal Type Color', 'value' => $diamond['metal_type_color'] ?? '-'],
                                    ['label' => 'Carat', 'value' => $diamond['carat'] ?? '-'],
                                    ['label' => 'Shape', 'value' => $diamond['shape'] ?? '-'],
                                    ['label' => 'Price', 'value' => '$' . number_format($diamond['price'] ?? 0, 2)],
                                    ['label' => 'Category', 'value' => $diamond['category'] ?? '-'],
                                    ['label' => 'Type', 'value' => $diamond['type'] ?? '-']
                                ];
                            }
                        }
                        
                        if (!empty($specs)) {
                            echo '<div class="row">';
                            foreach ($specs as $spec) {
                                echo '<div class="col-md-6 mb-4">';
                                echo '<div class="text-uppercase fw-semibold fs-12">' . htmlspecialchars($spec['label']) . ' :</div>';
                                echo '<div class="text-muted fs-12">' . htmlspecialchars($spec['value']) . '</div>';
                                echo '</div>';
                            }
                            echo '</div>';
                        }
                        ?>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
