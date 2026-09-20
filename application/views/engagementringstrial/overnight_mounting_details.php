<head>
    <link href="<?= SITE_URL ?>css/assets/global-mini01.css" rel="stylesheet">
    <style>
        .zoom-img {
            transition: transform 0.3s ease;
            cursor: pointer;
        }
    
        .zoom-img:hover {
            transform: scale(1.05);
        }
    
        /* Modal style */
        .image-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.8);
        }
    
        .image-modal-content {
            display: block;
            margin: 5% auto;
            max-width: 90%;
            max-height: 90%;
            border-radius: 10px;
            box-shadow: 0 0 20px #000;
        }
    
        .image-modal-close {
            position: absolute;
            top: 20px;
            right: 30px;
            color: #fff;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
            z-index: 10000;
        }
    </style>
    
    <script>
        window.addcartsubmit = function(pageURL){
            const form = document.getElementById('form1');
            if(form){
                form.action = pageURL;
                form.submit();
            } else {
                window.location.href = pageURL;
            }
        }
    </script>
</head>
        <div style="background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <div class="ms-5 mt-3 mb-3 pb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small" style="font-size: 1.2rem; padding: 0; margin: 0; background: none;">
                        <li class="breadcrumb-item d-inline">
                            <a href="/" class="text-decoration-none">Home</a>
                        </li>
                        <li class="breadcrumb-item d-inline">
                            <a href="/engagement-rings/" class="text-decoration-none"><?= explode('/', explode(',', $rowsring['categoryvalue'])[0])[0] ?></a>
                        </li>
                        <!--<li class="breadcrumb-item d-inline active" aria-current="page">Hidden Halo</li>-->
                    </ol>
                </nav>
            </div>
        </div>
        
        <div class="mx-4 mt-3">
            <div class="row mx-5">
                <div class="col-md-8">
                    <div class="row">
                        <?php
                        $base_images = [];
                        for ($i = 1; $i <= 2; $i++) {
                            $img_field = 'image' . $i;
                            if (!empty($rowsring[$img_field])) {
                                $base_images[] = str_replace("xlarge", "standard", trim($rowsring[$img_field]));
                            }
                        }
                        if (!$base_images && !empty($rowsring['default_image_url'])) {
                            $base_images[] = trim($rowsring['default_image_url']);
                        }
                        if (!$base_images) {
                            $base_images[] = SITE_URL . 'images/no-image.png';
                        }
                
                        $initial_images = [];
                        for ($i = 1; $i <= 6; $i++) {
                            $img_field = 'image' . $i;
                            if (!empty($rowsring[$img_field])) {
                                $initial_images[] = str_replace("xlarge", "standard", trim($rowsring[$img_field]));
                            } else {
                                if ($i >= 3 && count($base_images) > 0) {
                                    $initial_images[] = $base_images[($i - 3) % count($base_images)];
                                }
                            }
                        }
                
                        $total = count($initial_images);
                        for ($i = 0; $i < 8; $i++) {
                            $img_url = $initial_images[$i % count($initial_images)];
                            ?>
                            <div class="col-md-6 mb-3 px-2">
                                <img src="<?= htmlspecialchars($img_url, ENT_QUOTES, 'UTF-8') ?>"
                                     class="col-md-12 zoom-img"
                                     style="height:400px;"
                                     onerror="this.onerror=null;this.src='<?= htmlspecialchars(SITE_URL . 'images/no-image.png', ENT_QUOTES, 'UTF-8') ?>';"
                                     onclick="openImageModal('<?= $img_url ?>')">
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
                
                <form name="form1" id="form1" method="post" action="<?php echo htmlspecialchars(SITE_URL.'jewelleries/addtoshoppingcart'); ?>" style="display:none;">
                        <input type="hidden" name="price" value="<?php echo intval(number_format( $rowsring['CostPrice'],0,'.',''))?>,normal">
                    	<input type="hidden" name="item_rsize" id="item_rsize" value="<?= !empty($rowsring['Size']) ? $rowsring['FingerSize'] : 4 ?>">
                    	<input type="hidden" name="txt_rstyle" id="txt_rstyle" value="">
                    	<input type="hidden" name="3ez_price" value="">
                    	<input type="hidden" name="5ez_price" value="">
                    	<input type="hidden" name="main_price" value="<?php echo intval(number_format( $rowsring['CostPrice'],0,'.','')); ?>">
                    	<input type="hidden" name="vender" value="unique">
                    	<input type="hidden" name="url" value="<?php echo $rowsring['image1'] ?>">
                    	<input type="hidden" name="prodname" value="<?php echo str_replace("Godstonediamonds","Diamondbayou.com",get_site_contact_info('dashboard_title')).' '.$rowsring['name'].' '.$rowsring['category_value']; ?>">
                    	<input type="hidden" name="prid" value="<?php echo $rowsring['id']?>">
                    	<input type="hidden" name="item_type" value="<?= $rowsring['categoryvalue'] ?>" />
                    	<input type="hidden" name="txt_addoption" value="addjewelry" />
                    	<input type="hidden" name="vendors_name" value="" />
                    	<input type="hidden" name="vendor_number" value="" />
                    	<input type="hidden" name="table_name" value="overnight_mounting_api" />
                    	<input type="hidden" name="item_title" value="<?php str_replace("Godstonediamonds","Diamondbayou.com",get_site_contact_info('dashboard_title')).' '.$rowsring['name'].' '.$rowsring['category_value']; ?>" />
                    	<input type="hidden" name="item_url" value="<?php echo $actual_link = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>" />
                    	<input type="hidden" name="product_type" value="<?= $rowsring['categoryvalue'] ?>" />
                </form>
                
                <!-- Modal Preview -->
                <div id="imageModal" class="image-modal" onclick="closeImageModal()">
                    <span class="image-modal-close">&times;</span>
                    <img class="image-modal-content" id="modalImage">
                </div>
                
                <div class="col-md-4">
                    <div class="row">
                        <div class="col-md-6 text-start"><?= explode('/', explode(',', $rowsring['categoryvalue'])[0])[0] ?></div>
                        <div class="col-md-6 text-end"><?php include('assets_new_home/img/icone/stars.svg'); ?> 5.0(187)</div>
                    </div>
                    <div class="row">
                        <div class="col-md-9 text-start h3">
                            <?php echo str_replace("Godstonediamonds","Diamondbayou.com",get_site_contact_info('dashboard_title')).' '.$rowsring['name'].' '.$rowsring['category_value']; ?>
                        </div>
                        <div class="col-md-3 d-flex align-items-center justify-content-end"><?php include('assets_new_home/img/icone/fiv-heart.svg'); ?></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 d-flex align-items-center text-start"><p class="h3">$ <?= $rowsring['CostPrice'] ?></p><span class="muted">(setting price only)</span></div>
                        <div class="col-md-6 d-flex align-items-center justify-content-end">SKU: <?= $rowsring['sku']; ?></div>
                    </div>
                
                    <hr>
                    
                    <div class="col-md-12"><b>Shape:</b> <span class="text-muted"><?= $rowsring['CenterShape'] ?></span></div>
                    <div class="d-flex flex-row flex-wrap">
                      <img src="https://www.diamondbayou.com/assets/newone/images/cushions.png" class="img-fluid me-1" style="width: 60px; height: auto;">
                      <img src="https://www.diamondbayou.com/assets/newone/images/pear-1.png" class="img-fluid me-1" style="width: 60px; height: auto;">
                      <img src="https://www.diamondbayou.com/assets/newone/images/Marquise.png" class="img-fluid me-1" style="width: 60px; height: auto;">
                      <img src="https://www.diamondbayou.com/assets/newone/images/heart.png" class="img-fluid me-1" style="width: 60px; height: auto;">
                      <img src="https://www.diamondbayou.com/assets/newone/images/oval.png" class="img-fluid me-1" style="width: 60px; height: auto;">
                      <img src="https://www.diamondbayou.com/assets/newone/images/round.png" class="img-fluid me-1" style="width: 60px; height: auto;">
                      <img src="https://www.diamondbayou.com/assets/newone/images/radiant.png" class="img-fluid me-1" style="width: 60px; height: auto;">
                      <img src="https://www.diamondbayou.com/assets/newone/images/emerald.png" class="img-fluid" style="width: 60px; height: auto;">
                    </div>
                    
                    <!--<div class="col-md-12 mt-3"><b>Setting Style:</b> <span class="text-muted"><?= $rowsring['setting_style'] ?></span></div>-->
                    <!--<div class="d-flex gap-3 ms-4 my-4">-->
                    <!--  <div class="rounded-circle" style="width: 64px; height: 64px; background-color: #f9f9f9;">-->
                    <!--      <img src="<?=base_url()?>assets_new_home/img/setting-style1.png">-->
                    <!--  </div>-->
                    <!--  <div class="rounded-circle ms-3" style="width: 64px; height: 64px; background-color: #f9f9f9;">-->
                    <!--      <img src="<?=base_url()?>assets_new_home/img/setting-style2.png">-->
                    <!--  </div>-->
                    <!--</div>-->
                    
                    <div class="col-md-12 mt-3"><b>Metal Type:</b> <span class="text-muted"><?php echo $rowsring['metalType'] . ' with ' . $rowsring['metalColor'] . ' Color ' ?></span></div>
                    <div class="d-flex gap-3 ms-4 my-4">
                      <div class="rounded-circle" style="width: 40px; height: 40px; background-color: #6c757d;"></div>
                      <div class="rounded-circle" style="width: 40px; height: 40px; background: linear-gradient(135deg, silver 0%, white 50%, silver 100%);"></div>
                      <div class="rounded-circle" style="width: 40px; height: 40px; background-color: #d2b48c;"></div>
                      <div class="rounded-circle" style="width: 40px; height: 40px; background: linear-gradient(135deg, black, white);"></div>
                      <div class="rounded-circle" style="width: 40px; height: 40px; background-color: #d8a7b1;"></div>
                    </div>
                    
                    <div class="col-md-12 mt-5 mb-3"><?= explode('/', explode(',', $rowsring['categoryvalue'])[0])[0] ?> Size</div>
                    <!--<select class="form-control col-md-12 mb-4 fs-4" style="height:40px;">-->
                    <!--  <option value="9" selected>9</option>-->
                    <!--  <option value="10">10</option>-->
                    <!--  <option value="11">11</option>-->
                    <!--  <option value="12">12</option>-->
                    <!--  <option value="13">13</option>-->
                    <!--  <option value="14">14</option>-->
                    <!--  <option value="15">15</option>-->
                    <!--</select>-->
                    <input class="form-control col-md-12 mb-4 fs-4 bg-white" style="height:40px;" value="<?= !empty($rowsring['Size']) ? $rowsring['FingerSize'] : 4 ?>" readonly="true">
                    
                    <a class="btn btn-dark col-md-12 cart-button" href="#javascript" rel="nofollow" onclick="addcartsubmit('<?php echo $buynow_link; ?>')" id="addtoshopping"><?php include('assets_new_home/img/icone/cart.svg'); ?> <span class="ms-3">Add To Cart</span></a>
                    <div class="col-md-12 mt-4 p-0 m-0 row">
                        <div class="col-md-6 ps-1"><button class="btn btn-secondary col-md-12 text-dark"><i class="iconfont iconfont-mail"></i> Email Us</button></div>
                        <div class="col-md-6 pe-1"><button class="btn btn-secondary col-md-12 text-dark"><i class="iconfont iconfont-tel3"></i> +1 404 442 4876</button></div>
                    </div>
                    
                    <div class="col-md-12 my-5">
                        <p class="text-primary"><img width="25" src="https://image.brilliantearth.com/static/img/icon/svg/calendar-icon.svg" alt="Processing the data, please give it a few seconds..." data-acsb-alt-candidate="Calendar icon"> To receive by 10th June 2025, order in the next 11 hours 55mins 26sec</p>
                    </div>
                    
                    <div class="col-md-12 mt-5">
                        <p class="text-dark mb-3"><i class="bi bi-shield-check me-2"></i> Lifetime waranty & Value Guarantee</p>
                        <p class="text-dark mb-3"><i class="bi bi-truck me-2"></i> Free Shipping</p>
                        <p class="text-dark mb-3"><i class="bi bi-arrow-repeat me-2"></i> Fully Insured, with 30 days returns </p>
                        <p class="text-dark mb-3"><i class="bi bi-headset me-2"></i>24/7 Support</p>
                    </div>
                    
                    <div class="col-md-12 mt-5">
                        <span class="fs-2">Need more time to think ?</span>
                        <p class="text-dark">Email this piece to yourself or drop a hint</p>
                    </div>
                    
                    <div class="col-md-12 row mt-5">
                        <div class="col-md-9 p-0"><input type="text" class="form-control border-0 border-bottom pb-5 pt-3 fs-4 custom-input" placeholder="Enter your email"></div>
                        <div class="col-md-3 p-0"><input type="button" class="btn btn-primary" value="Sign Up"></div>
                    </div>

                    <div class="p-0 mb-2 mt-5 col-md-12 text-start"
                      onclick="toggleRingDetails()"
                      aria-expanded="false" aria-controls="ringDetailsCollapse">
                      <span style="font-weight:500;">Details about This <?= explode('/', explode(',', $rowsring['categoryvalue'])[0])[0] ?></span>
                    </div>

                    <div class="collapse lh-lg" id="ringDetailsCollapse">
                      <div class="card card-body border-0 ps-0">
                        <div class="mb-2 text-muted">
                          Sustainable, eco-friendly lab created diamond grown from natural diamond seed.
                        </div>
                        <div><span style="font-weight:500;">Metal Type:</span> <span class="text-muted"><?php echo $rowsring['metalType'] . ' with ' . $rowsring['metalColor'] . ' Color ' ?></span></div>
                        <div><span style="font-weight:500;">Finish:</span> <span class="text-muted"><?= !empty($rowsring['Finish']) ? $rowsring['Finish'] : 'Finish' ?></span></div>
                        <div><span style="font-weight:500;">Shape:</span> <span class="text-muted"><?= $rowsring['shape'] ?? 'ROUND' ?></span></div>
                        <div><span style="font-weight:500;">Width:</span> <span class="text-muted"><?= $rowsring['width'] ?? '2.8' ?> ct tw</span></div>
                        <div><span style="font-weight:500;">Product SKU:</span> <span class="text-muted"><?= $rowsring['sku'] ?></span></div>
                        <div><span style="font-weight:500;">Size:</span> <span class="text-muted"><?= !empty($rowsring['Size']) ? $rowsring['Size'] : 4 ?></span></div>
                        <div><span style="font-weight:500;">Category:</span> <span class="text-muted"><?= $rowsring['categoryvalue'] ?? '-' ?></span></div>
                        <div><span style="font-weight:500;">Finish Level:</span> <span class="text-muted"><?= $rowsring['finishLevel'] ?? '-' ?></span></div>
                        <div><span style="font-weight:500;">Diamond Quality:</span> <span class="text-muted"><?= $rowsring['diamondQuality'] ?? '-' ?></span></div>
                        <div><span style="font-weight:500;">Side Diamond Number:</span> <span class="text-muted"><?= $rowsring['SideDiamondNumber'] ?? '0' ?></span></div>
                        <div><span style="font-weight:500;">Shipping Day:</span> <span class="text-muted"><?= $rowsring['shippingDay'] ?? '-' ?> Days</span></div>
                        <div><span style="font-weight:500;">Base Metal Type:</span> <span class="text-muted"><?= $rowsring['BaseMetalType'] ?? '-' ?></span></div>
                        <div><span style="font-weight:500;">Product Class:</span> <span class="text-muted"><?= $rowsring['ProductClass'] ?? '-' ?></span></div>
                      </div>
                    </div>
                    <hr class="border-top border-1 border-dark p-0 m-0">
                    
                    <div class="p-0 mb-2 mt-4 col-md-12 text-start"
                      onclick="togglePriceSpesifications()"
                      aria-expanded="false" aria-controls="priceSpesificationsCollapse">
                      <span style="font-weight:500;">Price Specifications</span>
                    </div>

                    <div class="collapse lh-lg" id="priceSpesificationsCollapse">
                      <div class="card card-body border-0 ps-0">
                        <div><span style="font-weight:500;">Gold Price (Reference): </span> <span class="text-muted">$<?php echo $rowsring['goldprice']; ?></span></div>
                        <div><span style="font-weight:500;">Other Metal References:</span></div>
                        <div class="text-muted">-Silver $<?php echo $rowsring['silverprice']; ?></div>
                        <div class="text-muted">-Platinum $<?php echo $rowsring['platinumprice']; ?></div>
                        <div class="text-muted">-Palladium: $<?php echo $rowsring['palladiumprice']; ?></div>
                      </div>
                    </div>
                    <hr class="border-top border-1 border-dark p-0 m-0">
                </div>
            </div>
        </div>
        
        <section class="main-section create-own-ring mt-5" style="background-image: url(<?=base_url()?>assets_new_home/img/create-your-own-ring.png);">
            <div class="container">
                <div class="hadding-card h-left">
                    <div class="hl-left">
                        <p>25% off on quick delivery</p>
                        <h3>Create Your Own Ring</h3>
                        <p>Bring your love to life with a handcrafted design that perfectly suits your relationship, budget
                            and style. Our expert artisans will pour their passion into every detail of your beautiful
                            custom engagement ring.</p>
                        <div class="btn-box">
                            <a href="https://www.diamondbayou.com/engagement/engagement_ring_settings/0/addtoring#paginat_st" class="btn-theme1">Shop Setting </a>
                            <a href="https://www.diamondbayou.com/loose-diamonds.html" class="btn-theme">shop diamond </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="main-section">
            <div class="container">
                <div class="hadding-card">
                    <h3>DIAMOND BAYOU <b>MISSION</b></h3>
                    <h4>See what our customers have to say! Google us to see over 100 more reviews on Trust Pilot, Arrivala, and other platforms</h4>
                </div>

                <div class="row align-items-center">
                    <div class="col-md-7">
                        <img src="<?=base_url()?>assets_new_home/img/mission1.JPG" class="col-md-11 h-100">
                    </div>
                    <div class="col-md-5">
                        <h1>BEYOND CONFLICT FREE</h1>
                        <h4 class="text-primary">SETTING A HIGHER ETHICAL STANDARD</h4>
                        <br><br>
                        <span class="lh-lg w-75 fs-2 mt-5 fw-normal">
                            At Diamond Bayou we`ve set a new standard in diamond sourcing Beyond Conflict Free.
                            We only accept diamonds from spesific mine operations and countries that follow internationally recognized
                            labor, trade, and enviromental standards. While the Kimberly Process has made advanceents in reducing
                            conflict diamonds. It remains flawed and still leaves diamonds tainted by human rights abuses and enviromental
                            degradation in the supply chain.
                        </span>
                    </div>
                </div>
                
                <div class="row mt-2 align-items-center">
                    <div class="col-md-5 text-end">
                        <h1>RECYCLED PRECIOUS METALS</h1>
                        <h4 class="text-primary">HIGH QUALITY AND RESPONSIBLY SOURCED</h4>
                        <br><br>
                        <span class="lh-lg w-75 fs-2 mt-5 fw-normal">
                            Our metals are created from existing gold jewelry and excess production metal, 
                            sourced from refiners that have been audited by the Responsible Jewellery Council, 
                            Responsible Mining initiative, and London Bullian Market Association.
                        </span>
                    </div>
                    <div class="col-md-7 d-flex justify-content-end align-items-center">
                        <img src="<?=base_url()?>assets_new_home/img/mission2.JPG" class="col-md-10 h-100">
                    </div>
                </div>
                
                <div class="row mt-2 align-items-center">
                    <div class="col-md-7">
                        <img src="<?=base_url()?>assets_new_home/img/mission3.JPG" class="col-md-11 h-100">
                    </div>
                    <div class="col-md-5">
                        <h1>GIVING BACK</h1>
                        <h4 class="text-primary">SUPPORT FOR CAUSES THAT MATTER</h4>
                        <br><br>
                        <span class="lh-lg w-75 fs-2 mt-5 fw-normal">
                            Diamond Bayou gives back to help build a brighter future in mining communities
                            and in the communities we operate. We also donate to programs that are dedicated to
                            improving human rights and enviromental practices in our industry, including
                            Feeding America, the Rainforest Alliance, and the NAACP Legal Defense and Educational
                            Fund.
                        </span>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="main-section sparkle-happen-section">
            <div class="container">
                <div class="hadding-card">
                    <img src="<?=base_url()?>assets_new_home/img/icone/title-logo.svg" alt="">
                    <h3>PEOPLE CHOICE</h3>
                    <p>
                        See what our customers have to say! Google us to see over 100 more reviews on 
                        Trust Pilot. Arrivala, and other platforms
                    </p>
                </div>

                <section class="container my-5">
                  <div class="row justify-content-center">
                    <div class="col-md-10">
                      <div class="row bg-white shadow rounded overflow-hidden">
                        <div class="col-md-5 position-relative p-0">
                            <div class="position-relative rounded w-100" style="background-image: url('<?=base_url()?>assets_new_home/img/people-choice1-1.png'); 
                                        background-size: 100% auto; background-repeat:no-repeat; background-position: center; height: 490px;">
                                <span class="position-absolute top-0 end-0 m-2 px-5 py-4 rounded-pill border border-light"
                                      style="color: white; background-color: transparent;">
                                  Engagement Ring
                                </span>
                              <div class="position-absolute bottom-0 start-0 d-flex gap-2 p-2 ms-5">
                                <img src="<?=base_url()?>assets_new_home/img/people-choice1-2.jpg" class="img-thumbnail p-0" style="width:90px; height:90px; object-fit: cover;">
                                <img src="<?=base_url()?>assets_new_home/img/people-choice1-3.png" class="img-thumbnail p-0" style="width:90px; height:90px; object-fit: cover;">
                                <img src="<?=base_url()?>assets_new_home/img/people-choice1-1.png" class="img-thumbnail p-0" style="width:90px; height:90px; object-fit: cover;">
                              </div>
                            </div>
                        </div>
    
                        <div class="col-md-7 px-5 py-2 d-flex flex-column justify-content-between" style="background:#f9f9f9;">
                          <div>
                            <div class="d-flex align-items-center mb-2">
                              <div class="profile-image me-3">
                                <img class="img-fluid profile-circle" src="https://www.diamondbayou.com/assets/testimonials/client_icon.png">
                              </div>
                              <div>
                                <strong>Emily & Robert</strong><br>
                                <small class="text-muted">United States Of America</small><br>
                                <div style="color:#0000ff;" class="h2 mt-2">
                                  ★★★★★
                                </div>
                              </div>
                              <div class="ms-auto text-end">
                                <small class="text-muted">28/5/2024</small>
                              </div>
                            </div>
    
                            <div class="review-container col-md-10 ms-5">
                              <span class="corner top-right">
                                <span class="line horizontal1"></span>
                                <span class="line horizontal2"></span>
                              </span>
                              <span class="corner bottom-left">
                                <span class="line horizontal1"></span>
                                <span class="line horizontal2"></span>
                              </span>
                              <p class="text-muted fs-3 lh-lg">
                                  The customer service was exceptional, and the engagement 
                                  ring exceeded out expectations. It`s perfect in every way
                              </p>
                            </div>
                          </div>

                          <div class="text-end mb-3">
                            <a href="#" class="text-muted text-decoration-none">
                              <i class="bi bi-share"></i> Share
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>
                
                <section class="container my-5">
                  <div class="row justify-content-center">
                    <div class="col-md-10">
                      <div class="row bg-white shadow rounded overflow-hidden">
                        <div class="col-md-5 position-relative p-0">
                            <div class="position-relative rounded w-100" style="background-image: url('<?=base_url()?>assets_new_home/img/people-choice2-1.jpg'); 
                                        background-size: 100% auto; background-repeat:no-repeat; background-position: center; height: 490px;">
                                <span class="position-absolute top-0 end-0 m-2 px-5 py-4 rounded-pill border border-light"
                                      style="color: white; background-color: transparent;">
                                  Engagement Ring
                                </span>
                              <div class="position-absolute bottom-0 start-0 d-flex gap-2 p-2 ms-5">
                                <img src="<?=base_url()?>assets_new_home/img/people-choice2-2.jpg" class="img-thumbnail p-0" style="width:90px; height:90px; object-fit: cover;">
                                <img src="<?=base_url()?>assets_new_home/img/people-choice2-3.png" class="img-thumbnail p-0" style="width:90px; height:90px; object-fit: cover;">
                                <img src="<?=base_url()?>assets_new_home/img/people-choice2-1.jpg" class="img-thumbnail p-0" style="width:90px; height:90px; object-fit: cover;">
                              </div>
                            </div>
                        </div>
    
                        <div class="col-md-7 px-5 py-2 d-flex flex-column justify-content-between" style="background:#f9f9f9;">
                          <div>
                            <div class="d-flex align-items-center mb-2">
                              <div class="profile-image me-3">
                                <img class="img-fluid profile-circle" src="https://www.diamondbayou.com/assets/testimonials/client_icon.png">
                              </div>
                              <div>
                                <strong>Emily & Robert</strong><br>
                                <small class="text-muted">United States Of America</small><br>
                                <div style="color:#0000ff;" class="h2 mt-2">
                                  ★★★★★
                                </div>
                              </div>
                              <div class="ms-auto text-end">
                                <small class="text-muted">28/5/2024</small>
                              </div>
                            </div>
    
                            <div class="review-container col-md-10 ms-5">
                              <span class="corner top-right">
                                <span class="line horizontal1"></span>
                                <span class="line horizontal2"></span>
                              </span>
                              <span class="corner bottom-left">
                                <span class="line horizontal1"></span>
                                <span class="line horizontal2"></span>
                              </span>
                              <p class="text-muted fs-3 lh-lg">
                                  My fiancé proposed with the most stunning engagement ring from here! 
                                  The quality and brilliance of the diamond are unmatched. We couldn't be happier.
                              </p>
                            </div>
                          </div>

                          <div class="text-end mb-3">
                            <a href="#" class="text-muted text-decoration-none">
                              <i class="bi bi-share"></i> Share
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>
                
                <section class="container my-5">
                  <div class="row justify-content-center">
                    <div class="col-md-10">
                      <div class="row bg-white shadow rounded overflow-hidden">
                        <div class="col-md-5 position-relative p-0">
                            <div class="position-relative rounded w-100" style="background-image: url('<?=base_url()?>assets_new_home/img/people-choice3-1.jpg'); 
                                        background-size: 100% auto; background-repeat:no-repeat; background-position: center; height: 490px;">
                                <span class="position-absolute top-0 end-0 m-2 px-5 py-4 rounded-pill border border-light"
                                      style="color: white; background-color: transparent;">
                                  Engagement Ring
                                </span>
                              <div class="position-absolute bottom-0 start-0 d-flex gap-2 p-2 ms-5">
                                <img src="<?=base_url()?>assets_new_home/img/people-choice3-2.jpg" class="img-thumbnail p-0" style="width:90px; height:90px; object-fit: cover;">
                                <img src="<?=base_url()?>assets_new_home/img/people-choice3-3.png" class="img-thumbnail p-0" style="width:90px; height:90px; object-fit: cover;">
                                <img src="<?=base_url()?>assets_new_home/img/people-choice3-1.jpg" class="img-thumbnail p-0" style="width:90px; height:90px; object-fit: cover;">
                              </div>
                            </div>
                        </div>
    
                        <div class="col-md-7 px-5 py-2 d-flex flex-column justify-content-between" style="background:#f9f9f9;">
                          <div>
                            <div class="d-flex align-items-center mb-2">
                              <div class="profile-image me-3">
                                <img class="img-fluid profile-circle" src="https://www.diamondbayou.com/assets/testimonials/client_icon.png">
                              </div>
                              <div>
                                <strong>Emily & Robert</strong><br>
                                <small class="text-muted">United States Of America</small><br>
                                <div style="color:#0000ff;" class="h2 mt-2">
                                  ★★★★★
                                </div>
                              </div>
                              <div class="ms-auto text-end">
                                <small class="text-muted">28/5/2024</small>
                              </div>
                            </div>
    
                            <div class="review-container col-md-10 ms-5">
                              <span class="corner top-right">
                                <span class="line horizontal1"></span>
                                <span class="line horizontal2"></span>
                              </span>
                              <span class="corner bottom-left">
                                <span class="line horizontal1"></span>
                                <span class="line horizontal2"></span>
                              </span>
                              <p class="text-muted fs-3 lh-lg">
                                  We found the perfect engagement ring that fit our budget and style. 
                                  The sparkle is incredible, and we get compliments all the time
                              </p>
                            </div>
                          </div>

                          <div class="text-end mb-3">
                            <a href="#" class="text-muted text-decoration-none">
                              <i class="bi bi-share"></i> Share
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>
            </div>
        </section>
        
        
        <section class="container py-4">
            <div class="hadding-card">
                <h3>CREATE A PERFECT PAIR</h3>
                <p>
                    See what our customers have to say! Google us to see over 100 more reviews on 
                    Trust Pilot. Arrivala, and other platforms
                </p>
            </div>

            <div class="row g-4">
                <?php log_message('debug', 'isi dari randomize data =' . print_r($randomize_data, true)) ?>
                <?php if (!empty($randomize_data)): ?>
                  <?php foreach ($randomize_data as $item): ?>
                    <div class="col-12 col-sm-6 col-md-3">
                      <div class="card border-0 bg-white align-items-center">
                        <img 
                          src="<?= !empty($item['image1']) ? $item['image1'] : $item['image2'] ?>" 
                          alt="<?= htmlspecialchars($item['ItemTitle']) ?>" 
                          class="img-fluid w-100"
                        >
                        <div class="card-body p-0 w-100">
                          <div class="fw-medium my-3 h3"><?= htmlspecialchars($item['ItemTitle']) ?></div>
                          <div>
                            <span class="fw-semibold h2">$<?= number_format($item['CostPrice'], 0) ?></span>
                            <span class="text-secondary ms-2 h3">Setting Price</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
        
        <section class="main-section sparkle-happen-section">
            <div class="container">
                <div class="hadding-card">
                    <img src="<?=base_url()?>assets_new_home/img/icone/title-logo.svg" alt="">
                    <h3>SPARKLE OR IT DIDN’T HAPPEN!</h3>
                    <p>View our customers’ engagement moments from around the world.</p>
                    <div class="h-shadow">Bling</div>
                </div>

                <div class="image-sul">
                    <ul class="u-list-img">
                        <li>
                            <img src="<?=base_url()?>assets_new_home/img/sparkle-happen01.png" alt="">
                            <img src="<?=base_url()?>assets_new_home/img/sparkle-happen02.png" alt="">
                        </li>

                        <li>
                            <img src="<?=base_url()?>assets_new_home/img/sparkle-happen03.png" alt="">
                            <img src="<?=base_url()?>assets_new_home/img/sparkle-happen04.png" alt="">
                        </li>

                        <li>
                            <img src="<?=base_url()?>assets_new_home/img/sparkle-happen05.png" alt="">
                            <img src="<?=base_url()?>assets_new_home/img/sparkle-happen06.png" alt="">
                        </li>

                        <li>
                            <img src="<?=base_url()?>assets_new_home/img/sparkle-happen07.png" alt="">
                            <img src="<?=base_url()?>assets_new_home/img/sparkle-happen08.png" alt="">
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        
        <section class="main-section experience-diamond-section">
            <div class="container">
                <div class="hadding-card">
                    <h3>Experience diamond bayou</h3>
                    <p>Diamond Bayou offers personalized service to ensure you find the perfect piece of jewelry.</p>
                </div>

                <div class="edcards">
                    <div class="edcards-body">
                        <div class="edcb-items">
                            <div class="icone">
                                <?php include('assets_new_home/img/icone/express-delivery1.svg');?>
                            </div>
                            <h5>Free Delivery</h5>
                        </div>

                        <div class="edcb-items">
                            <div class="icone">
                                <?php include('assets_new_home/img/icone/life-time-warranty.svg');?>
                            </div>
                            <h5>Life time warranty</h5>
                        </div>

                        <div class="edcb-items">
                            <div class="icone">
                                <?php include('assets_new_home/img/icone/express-delivery-ring.svg');?>
                            </div>
                            <h5>100% correct ring size</h5>
                        </div>

                        <div class="edcb-items">
                            <div class="icone">
                                <?php include('assets_new_home/img/icone/certified.svg');?>
                            </div>
                            <h5>Certified by GIA</h5>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <div class="mt-5">
            <?php $this->load->view('cover_pages/include/footer'); ?>
        </div>
    </body>
    
    <script>
      function toggleRingDetails() {
        var $target = $('#ringDetailsCollapse');
        if ($target.hasClass('show')) {
          $target.collapse('hide');
        } else {
          $target.collapse('show');
        }
      }
      
      function togglePriceSpesifications() {
        var $target = $('#priceSpesificationsCollapse');
        if ($target.hasClass('show')) {
          $target.collapse('hide');
        } else {
          $target.collapse('show');
        }
      }
      
      function openImageModal(src) {
          const modal = document.getElementById("imageModal");
          const modalImg = document.getElementById("modalImage");
          modal.style.display = "block";
          modalImg.src = src;
      }
  
      function closeImageModal() {
          document.getElementById("imageModal").style.display = "none";
      }
  

      document.getElementById("imageModal").addEventListener("click", function (e) {
          if (e.target.id === "imageModal" || e.target.classList.contains("image-modal-close")) {
              closeImageModal();
          }
      });
    </script>
