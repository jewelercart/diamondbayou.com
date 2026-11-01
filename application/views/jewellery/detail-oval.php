<!DOCTYPE html>

<html lang="en">
    <head>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
        <?php $this->load->view('cover_pages/include/head'); ?>
        
        <link href='//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css' rel='stylesheet' type='text/css'>
        <!-- jQuery Library -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
        <!-- Datatable JS -->
        <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
        <link href='https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.3/css/lightslider.min.css' rel='stylesheet' type='text/css'>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.3/js/lightslider.min.js"></script>
        <script type="text/javascript" src="<?= SITE_URL ?>js/assets/search_product_with_infinite_scroll.min.js"></script>
        <link href="<?= SITE_URL ?>css/assets/global-mini01.css" rel="stylesheet">
        <link href="<?= SITE_URL ?>css/assets/cyo.css" rel="stylesheet">
        <link href="<?= SITE_URL ?>css/assets/listing-mini.css" rel="stylesheet">
        <link href="<?= SITE_URL ?>css/assets/listing-custom.css" rel="stylesheet">
        <link href="<?= SITE_URL ?>assets_new_home/css/custom-style.css" rel="stylesheet">
        <link href="<?= SITE_URL ?>assets_new_home/css/custom.css" rel="stylesheet">
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
        <style>
            
        </style>
    </head>

    <body>
        <div style="position: sticky; top: 0; z-index: 999; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <?php $this->load->view('cover_pages/include/header'); ?>
        
            <div class="ms-5 mt-3 mb-3 pb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small" style="font-size: 1.2rem; padding: 0; margin: 0; background: none;">
                        <li class="breadcrumb-item d-inline">
                            <a href="/" class="text-decoration-none">Home</a>
                        </li>
                        <li class="breadcrumb-item d-inline">
                            <a href="/engagement-rings/" class="text-decoration-none">Engagement Ring</a>
                        </li>
                        <li class="breadcrumb-item d-inline active" aria-current="page">Hidden Halo</li>
                    </ol>
                </nav>
            </div>
        </div>
        
        <div style="display:flex;width:100%;position:relative" class="my-5">
			<div data-qa="style-filter" class="single-button-container--3t7nn <?php if($srchShape == 'halo' || $srchShape == 'halo-style' || $srchShape == 'halo-rings'){ echo 'filteractive'; } ?>">
				<div class="single-image--12J3l icon-halo font-competability"></div>
				<span class="label--3ytQP">Halo</span>
				<input type="hidden" class="setting_style" id="setting_style" value="Halo-Style" <?php if($srchShape == 'halo' || $srchShape == 'halo-style' || $srchShape == 'halo-rings'){ echo 'checked="checked"'; } ?>>
			</div>
			<div data-qa="style-filter" class="single-button-container--3t7nn <?php if($srchShape == 'accented' || $srchShape == 'accented-style' || $srchShape == 'accented-rings'){ echo 'filteractive'; } ?>">
				<div class="single-image--12J3l icon-side-stone font-competability"></div>
				<span class="label--3ytQP">Accented</span>
				<input type="hidden" class="setting_style" id="setting_style" value="Accented" <?php if($srchShape == 'accented' || $srchShape == 'accented-style' || $srchShape == 'accented-rings'){ echo 'checked="checked"'; } ?>>
			</div>
			<div data-qa="style-filter" class="single-button-container--3t7nn <?php if($srchShape == 'three-stone' || $srchShape == 'three-stone-style' || $srchShape == 'three-stone-rings'){ echo 'filteractive'; } ?>">
				<div class="single-image--12J3l icon-tree-stone font-competability"></div>
				<span class="label--3ytQP">Three-Stone</span>
				<input type="hidden" class="setting_style" id="setting_style" value="Three-Stone" <?php if($srchShape == 'three-stone' || $srchShape == 'three-stone-style' || $srchShape == 'three-stone-rings'){ echo 'checked="checked"'; } ?>>
			</div>
			<div data-qa="style-filter" class="single-button-container--3t7nn <?php if($srchShape == 'solitaire' || $srchShape == 'solitaire-style' || $srchShape == 'solitaire-rings'){ echo 'filteractive'; } ?>">
				<div class="single-image--12J3l icon-solitaire font-competability"></div>
				<span class="label--3ytQP">Solitaire</span>
				<input type="hidden" class="setting_style" id="setting_style" value="Solitaire" <?php if($srchShape == 'solitaire' || $srchShape == 'solitaire-style' || $srchShape == 'solitaire-rings'){ echo 'checked="checked"'; } ?>>
			</div>
			<div data-qa="style-filter" class="single-button-container--3t7nn <?php if($srchShape == 'sculptural' || $srchShape == 'sculptural-style' || $srchShape == 'sculptural-rings'){ echo 'filteractive'; } ?>">
				<div class="single-image--12J3l icon-tension font-competability"></div>
				<span class="label--3ytQP">Sculptural</span>
				<input type="hidden" class="setting_style" id="setting_style" value="Sculptural" <?php if($srchShape == 'sculptural' || $srchShape == 'sculptural-style' || $srchShape == 'sculptural-rings'){ echo 'checked="checked"'; } ?>>
			</div>
			<div data-qa="style-filter" class="single-button-container--3t7nn <?php if($srchShape == 'vintage' || $srchShape == 'vintage-style' || $srchShape == 'vintage-rings'){ echo 'filteractive'; } ?>">
				<div class="single-image--12J3l icon-vintage font-competability"></div>
				<span class="label--3ytQP">Vintage</span>
				<input type="hidden" class="setting_style" id="setting_style" value="Vintage" <?php if($srchShape == 'vintage' || $srchShape == 'vintage-style' || $srchShape == 'vintage-rings'){ echo 'checked="checked"'; } ?>>
			</div>
		</div>
        
        <div class="mx-4 mt-3">
            <div class="row mx-5">
                <div class="col-md-8">
                    <div class="row">
                        <img src="https://meteor.stullercloud.com/das/35084622" class="col-md-6 p-5 mb-2" style="height:400px;">
                        <img src="https://meteor.stullercloud.com/das/35084622" class="col-md-6 p-5 mb-2" style="height:400px;">
                        <img src="https://meteor.stullercloud.com/das/35084622" class="col-md-6 p-5 mb-2" style="height:400px;">
                        <img src="https://meteor.stullercloud.com/das/35084622" class="col-md-6 p-5 mb-2" style="height:400px;">
                        <img src="https://meteor.stullercloud.com/das/35084622" class="col-md-6 p-5 mb-2" style="height:400px;">
                        <img src="https://meteor.stullercloud.com/das/35084622" class="col-md-6 p-5 mb-2" style="height:400px;">
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="row">
                        <div class="col-md-6 text-start">Rings</div>
                        <div class="col-md-6 text-end"><?php include('assets_new_home/img/icone/stars.svg'); ?> 5.0(100)</div>
                    </div>
                    <div class="row">
                        <div class="col-md-9 text-start h3">Signature Oval Engagement Ring</div>
                        <div class="col-md-3 d-flex align-items-center justify-content-end"><?php include('assets_new_home/img/icone/fiv-heart.svg'); ?></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 d-flex align-items-center text-start"><p class="h3">$281.32</p><span class="muted">(setting price only)</span></div>
                        <div class="col-md-6 d-flex align-items-center justify-content-end">SKU: 51158-E-6</div>
                    </div>
                
                    <hr>
                    
                    <div class="col-md-12"><b>Shape:</b> <span class="text-muted">Princess Cut Center</span></div>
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
                    
                    <div class="col-md-12 mt-3"><b>Metal Type:</b> <span class="text-muted">14KT Gold with White Color</span></div>
                    <div class="d-flex gap-3 ms-4 my-4">
                      <div class="rounded-circle" style="width: 40px; height: 40px; background-color: #6c757d;"></div>
                      <div class="rounded-circle" style="width: 40px; height: 40px; background: linear-gradient(135deg, silver 0%, white 50%, silver 100%);"></div>
                      <div class="rounded-circle" style="width: 40px; height: 40px; background-color: #d2b48c;"></div>
                      <div class="rounded-circle" style="width: 40px; height: 40px; background: linear-gradient(135deg, black, white);"></div>
                      <div class="rounded-circle" style="width: 40px; height: 40px; background-color: #d8a7b1;"></div>
                    </div>
                    
                    <div class="col-md-12 mt-5 mb-3">Ring Size</div>
                    <select class="form-control col-md-12 mb-4 fs-4" style="height:40px;">
                      <option value="9" selected>9</option>
                      <option value="10">10</option>
                      <option value="11">11</option>
                      <option value="12">12</option>
                      <option value="13">13</option>
                      <option value="14">14</option>
                      <option value="15">15</option>
                    </select>
                    
                    <button class="btn btn-dark col-md-12 cart-button"><?php include('assets_new_home/img/icone/cart.svg'); ?> <span class="ms-3">Add To Cart</span></button>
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

                    <button class="btn p-0 mb-2 mt-5 fs-5 col-md-12 text-start" type="button"
                      onclick="toggleRingDetails()"
                      aria-expanded="false" aria-controls="ringDetailsCollapse">
                      Details about This Ring
                    </button>

                    <div class="collapse" id="ringDetailsCollapse">
                      <div class="card card-body border-0 ps-0">
                        <div class="mb-2 text-muted" style="font-size: 0.95em;">
                          Sustainable, eco-friendly lab created diamond grown from natural diamond seed.
                        </div>
                        <div><b>Metal Type:</b> <span class="text-muted">14KT White Gold</span></div>
                        <div><b>Finish:</b> <span class="text-muted">Semi-mount (no center)</span></div>
                        <div><b>Center Shape:</b> <span class="text-muted">Square</span></div>
                        <div><b>Diamond Quality:</b> <span class="text-muted">SI1–SI2, G–H</span></div>
                        <div><b>Side Diamonds:</b> <span class="text-muted">16 stones</span></div>
                        <div><b>Total Diamond Weight:</b> <span class="text-muted">1.048 ct tw</span></div>
                        <div><b>Semimount Diamond Weight:</b> <span class="text-muted">1/20 ct tw</span></div>
                        <div><b>Metal Weight:</b> <span class="text-muted">1.65 dwt</span></div>
                        <div><b>Finger Size:</b> <span class="text-muted">07</span></div>
                      </div>
                    </div>
                    <hr class="border-top border-1 border-dark p-0 m-0">
                    
                    <button class="btn p-0 mb-2 mt-4 fs-5 col-md-12 text-start" type="button"
                      onclick="togglePriceSpesifications()"
                      aria-expanded="false" aria-controls="priceSpesificationsCollapse">
                      Price Spesifications
                    </button>

                    <div class="collapse" id="priceSpesificationsCollapse">
                      <div class="card card-body border-0 ps-0">
                        <div class="mb-2 text-muted" style="font-size: 0.95em;">
                          Sustainable, eco-friendly lab created diamond grown from natural diamond seed.
                        </div>
                        <div><b>Gold Price (Reference): </b> <span class="text-muted">$1,950</span></div>
                        <div><b>Other Metal References:</b></div>
                        <div class="text-muted">-Silver $40</div>
                        <div class="text-muted">-Platinum $1,050</div>
                        <div class="text-muted">-Palladium: $2,900</div>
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
                            At Godstone Diamonds we`ve set a new standard in diamond sourcing Beyond Conflict Free.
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
                            Godstone Diamonds gives back to help build a brighter future in mining communities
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
                        <div class="col-md-5 position-relative p-3">
                            <div class="position-relative rounded w-100" style="background-image: url('https://meteor.stullercloud.com/das/35084622'); 
                                        background-size: contain; background-repeat:no-repeat; background-position: center; height: 400px;">
                                <span class="badge bg-light text-dark position-absolute top-0 end-0 m-2 px-5 py-4 rounded-pill border border-success">
                                    Engagement Ring
                                </span>
                              <div class="position-absolute bottom-0 start-0 d-flex gap-2 p-2 ms-5">
                                <img src="https://meteor.stullercloud.com/das/35084622" class="img-thumbnail" style="width:90px; height:90px; object-fit: cover;">
                                <img src="https://meteor.stullercloud.com/das/35084622" class="img-thumbnail" style="width:90px; height:90px; object-fit: cover;">
                                <img src="https://meteor.stullercloud.com/das/35084622" class="img-thumbnail" style="width:90px; height:90px; object-fit: cover;">
                              </div>
                            </div>
                        </div>
    
                        <div class="col-md-7 px-5 py-2 d-flex flex-column justify-content-between" style="background:#f8f8f8;">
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
                              <p class="text-muted">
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
                        <div class="col-md-5 position-relative p-3">
                            <div class="position-relative rounded w-100" style="background-image: url('https://meteor.stullercloud.com/das/35084622'); 
                                        background-size: contain; background-repeat:no-repeat; background-position: center; height: 400px;">
                                <span class="badge bg-light text-dark position-absolute top-0 end-0 m-2 px-5 py-4 rounded-pill border border-success">
                                    Engagement Ring
                                </span>
                              <div class="position-absolute bottom-0 start-0 d-flex gap-2 p-2 ms-5">
                                <img src="https://meteor.stullercloud.com/das/35084622" class="img-thumbnail" style="width:90px; height:90px; object-fit: cover;">
                                <img src="https://meteor.stullercloud.com/das/35084622" class="img-thumbnail" style="width:90px; height:90px; object-fit: cover;">
                                <img src="https://meteor.stullercloud.com/das/35084622" class="img-thumbnail" style="width:90px; height:90px; object-fit: cover;">
                              </div>
                            </div>
                        </div>
    
                        <div class="col-md-7 px-5 py-2 d-flex flex-column justify-content-between" style="background:#f8f8f8;">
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
                              <p class="text-muted">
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
                        <div class="col-md-5 position-relative p-3">
                            <div class="position-relative rounded w-100" style="background-image: url('https://meteor.stullercloud.com/das/35084622'); 
                                        background-size: contain; background-repeat:no-repeat; background-position: center; height: 400px;">
                                <span class="badge bg-light text-dark position-absolute top-0 end-0 m-2 px-5 py-4 rounded-pill border border-success">
                                    Engagement Ring
                                </span>
                              <div class="position-absolute bottom-0 start-0 d-flex gap-2 p-2 ms-5">
                                <img src="https://meteor.stullercloud.com/das/35084622" class="img-thumbnail" style="width:90px; height:90px; object-fit: cover;">
                                <img src="https://meteor.stullercloud.com/das/35084622" class="img-thumbnail" style="width:90px; height:90px; object-fit: cover;">
                                <img src="https://meteor.stullercloud.com/das/35084622" class="img-thumbnail" style="width:90px; height:90px; object-fit: cover;">
                              </div>
                            </div>
                        </div>
    
                        <div class="col-md-7 px-5 py-2 d-flex flex-column justify-content-between" style="background:#f8f8f8;">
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
                              <p class="text-muted">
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
              <div class="col-12 col-sm-6 col-md-3">
                <div class="card border-0 bg-white align-items-center">
                  <img src="<?=base_url()?>assets_new_home/img/test-ring1.JPG" alt="Ring 1" class="img-fluid w-100">
                  <div class="card-body p-0 w-100">
                    <div class="fw-medium my-3 h3">Petite Solitaire Engagement Ring In 14k White Gold</div>
                    <div>
                      <span class="fw-semibold h2">$530</span>
                      <span class="text-secondary ms-2 h3">Setting Price</span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12 col-sm-6 col-md-3">
                <div class="card border-0 bg-white align-items-center">
                  <img src="<?=base_url()?>assets_new_home/img/test-ring2.JPG" alt="Ring 2" class="img-fluid w-100">
                  <div class="card-body p-0 w-100">
                    <div class="fw-medium my-3 h3">Petite Solitaire Engagement Ring In 14k White Gold</div>
                    <div>
                      <span class="fw-semibold h2">$530</span>
                      <span class="text-secondary ms-2 h3">Setting Price</span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12 col-sm-6 col-md-3">
                <div class="card border-0 bg-white align-items-center">
                  <img src="<?=base_url()?>assets_new_home/img/test-ring3.JPG" alt="Ring 3" class="img-fluid w-100">
                  <div class="card-body p-0 w-100">
                    <div class="fw-medium my-3 h3">Petite Solitaire Engagement Ring In 14k White Gold</div>
                    <div>
                      <span class="fw-semibold h2">$530</span>
                      <span class="text-secondary ms-2 h3">Setting Price</span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12 col-sm-6 col-md-3">
                <div class="card border-0 bg-white align-items-center">
                  <img src="<?=base_url()?>assets_new_home/img/test-ring4.JPG" alt="Ring 4" class="img-fluid w-100">
                  <div class="card-body p-0 w-100">
                    <div class="fw-medium my-3 h3">Petite Solitaire Engagement Ring In 14k White Gold</div>
                    <div>
                      <span class="fw-semibold h2">$530</span>
                      <span class="text-secondary ms-2 h3">Setting Price</span>
                    </div>
                  </div>
                </div>
              </div>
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
    </script>
</html>