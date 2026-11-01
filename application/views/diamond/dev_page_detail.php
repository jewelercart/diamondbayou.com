<head>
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

<?php
$html = $product->product_specification;

$dom = new DOMDocument();
libxml_use_internal_errors(true);
$dom->loadHTML($html);
libxml_clear_errors();

$xpath = new DOMXPath($dom);
$rows = $xpath->query('//table//tr');

$metal = '';
$diamond_type = '';
$stone_weight = '';
$stone_color = '';
$stone_shape = '';
$stone_clarity = '';
$stone_cut = '';
$dimensions = '';

foreach ($rows as $row) {
    $label = trim($row->getElementsByTagName('th')[0]->nodeValue);
    $value = trim($row->getElementsByTagName('td')[0]->nodeValue);

    if ($label === 'METAL' || $label === 'Metal') {
        $metal = $value;
    }

    if ($label === 'STONE SETTING(S)' || $label === 'Stone Setting(s)') {
        $diamond_type = $value;
    }
    
    if ($label === 'PRODUCT WEIGHT' || $label === 'Product Weight') {
        $product_weight = $value;
    }
    
    if ($label === 'STONE WEIGHT (CT.)' || $label === 'Stone Weight (ct.)') {
        $stone_weight = $value;
    }
    
    if ($label === 'STONE COLOR' || $label === 'Stone Color') {
        $stone_color = $value;
    }
    
    if ($label === 'STONE SHAPE' || $label === 'Stone Shape') {
        $stone_shape = $value;
    }
    
    if ($label === 'STONE CLARITY' || $label === 'Stone Clarity') {
        $stone_clarity = $value;
    }
    
    if ($label === 'STONE CUT' || $label === 'Stone Cut') {
        $stone_cut = $value;
    }
    
    if ($label === 'DIMENSION(S)' || $label === 'Product Weight') {
        $dimensions = $value;
    }
}

$gallery_raw = isset($product->product_gallery_imges) ? $product->product_gallery_imges : '';
$main_img = isset($product->product_main_img) ? $product->product_main_img : '';

$gallery_images = array_map('trim', explode('||', $gallery_raw));

$image1 = $image2 = $image3 = $image4 = $image5 = $main_img;


for ($i = 0; $i < 5; $i++) {
    if (!empty($gallery_images[$i])) {
        ${'image' . ($i + 1)} = $gallery_images[$i];
    }
}
?>
        
        <link href='//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css' rel='stylesheet' type='text/css'>
        <!-- jQuery Library -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
        <!-- Datatable JS -->
        <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
        <link href='https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.3/css/lightslider.min.css' rel='stylesheet' type='text/css'>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.3/js/lightslider.min.js"></script>
        <link href="<?= SITE_URL ?>assets_new_home/css/custom-style.css" rel="stylesheet">
        <link href="<?= SITE_URL ?>assets_new_home/css/custom.css" rel="stylesheet">
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
        
<style>
    .custom-input::placeholder {
        font-size: 14px;
    }

    .text-dark-blue{
        color: #0C4C7F;
    }
    
    .bg-dark-blue{
        background: #0C4C7F;
    }
    
    .bg-gray{
        background: #D9D9D940;
    }
    
    .start-75{
        left: 75% !important;
    }
    
    .end-75{
        right: 75% !important;
    }
    
    .fs-12{
        font-size: 12px;
    }
    
    .fs-14{
        font-size: 14px;
    }
    
    .fs-20{
        font-size: 20px;
    }
    
    .fs-24{
        font-size: 24px;
        font-weight: 400;
    }
    
    .collection-image{
        width: 308px;
        height: 308px;
        margin-bottom: 1rem;
    }
    
    .collection-image-selected{
        border: 5px solid #0C4C7F;
    }
    
    
    
    .product-card {
      border: 1px solid #eee;
      border-radius: 12px;
      padding: 20px;
      text-align: center;
      background-color: #F9F9F9;
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
      position: relative;
      height: 100%;
    }
    
    .product-details{
        display: none;
    }
    
    .product-card:hover + .product-details{
        display: block;
    }

    .product-image img {
      max-width: 100%;
      height: auto;
    }

    .product-title {
      font-weight: 500;
      font-size: 16px;
      margin: 10px 0 4px;
    }

    .product-sku {
      font-size: 14px;
      color: #888;
    }

    .product-price {
      font-size: 16px;
      font-weight: bold;
      color: #000;
    }

    .product-savings {
      font-size: 15px;
      color: #007bff;
    }

    .icons {
      position: absolute;
      right: 10px;
      top: 10px;
    }

    .icon-button {
      background: none;
      border: none;
      padding: 3px;
      color: #666;
      font-size: 1.1rem;
    }

    .pagination-dots {
      margin: 10px 0 !important;
    }

    .dot {
      height: 11px !important;
      width: 11px !important;
      margin: 0 2px !important;
      background-color: #bbb !important;
      border-radius: 50% !important;
      display: inline-block !important;
    }

    .dot.active {
      background-color: #444;
    }
    
        .product-main {
      position: relative;
      border-radius: 12px;
      overflow: hidden;
    }

    .product-main img {
      width: 100%;
      height: auto;
      object-fit: cover;
      display: block;
    }

    .product-info-overlay {
      position: absolute;
      bottom: 20px;
      left: 20px;
    }

    .product-info-overlay h5 {
      font-weight: bold;
      margin-bottom: 5px;
      color: #fff !important;
    }

    .product-info-overlay p {
      margin-bottom: 2px;
      font-size: 0.9rem;
      color: #fff !important;
    }
    
        .zoomable-image {
        cursor: zoom-in;
        transition: transform 0.3s ease;
      }
    
      .zoomable-image:hover {
        transform: scale(1.02);
      }
</style>
        
        
        <div class="mx-4 mt-3">
            <div class="row mx-5">
                <div class="col-md-8">
                  <div class="row">
                    <div class="col-md-6 mb-3 px-2">
                      <img src="<?= $image1 ?>" class="col-md-12 bg-light-gray zoomable-image" style="height:400px; object-fit:cover;"
                           onerror="this.onerror=null;this.src='<?= $product->product_main_img ?>';">
                    </div>
                    <div class="col-md-6 mb-3 px-2">
                      <img src="<?= $image2 ?>" class="col-md-12 bg-light-gray zoomable-image" style="height:400px; object-fit:cover;"
                           onerror="this.onerror=null;this.src='<?= $product->product_main_img ?>';">
                    </div>
                    <div class="col-md-6 mb-3 px-2">
                      <img src="<?= $image3 ?>" class="col-md-12 bg-light-gray zoomable-image" style="height:400px; object-fit:cover;"
                           onerror="this.onerror=null;this.src='<?= $product->product_main_img ?>';">
                    </div>
                    <div class="col-md-6 mb-3 px-2">
                      <img src="<?= $image4 ?>" class="col-md-12 bg-light-gray zoomable-image" style="height:400px; object-fit:cover;"
                           onerror="this.onerror=null;this.src='<?= $product->product_main_img ?>';">
                    </div>
                    <div class="col-md-6 mb-3 px-2">
                      <img src="<?= $image2 ?>" class="col-md-12 bg-light-gray zoomable-image" style="height:400px; object-fit:cover;"
                           onerror="this.onerror=null;this.src='<?= $product->product_main_img ?>';">
                    </div>
                    <div class="col-md-6 mb-3 px-2">
                      <img src="<?= $product->product_main_img ?>" class="col-md-12 bg-light-gray zoomable-image" style="height:400px; object-fit:cover;"
                           onerror="this.onerror=null;this.src='<?= $product->product_main_img ?>';">
                    </div>
                  </div>
                </div>
                
                    <form name="form1" id="form1" method="post" action="<?php echo htmlspecialchars(SITE_URL.'jewelleries/addtoshoppingcart'); ?>" style="display:none;">
                        <input type="hidden" name="price" value="<?php echo intval(number_format($product->product_price,0,'.',''))?>,normal">
                    	<input type="hidden" name="item_rsize" id="item_rsize" value="">
                    	<input type="hidden" name="txt_rstyle" id="txt_rstyle" value="">
                    	<input type="hidden" name="3ez_price" value="">
                    	<input type="hidden" name="5ez_price" value="">
                    	<input type="hidden" name="main_price" value="<?php echo intval(number_format($product->product_price,0,'.','')); ?>">
                    	<input type="hidden" name="vender" value="unique">
                    	<input type="hidden" name="url" value="<?php echo $product->product_main_img ?>">
                    	<input type="hidden" name="prodname" value="<?php echo $product->product_name ?>">
                    	<input type="hidden" name="prid" value="<?php echo $product->id;?>">
                    	<input type="hidden" name="item_type" value="<?= $product->product_category; ?>" />
                    	<input type="hidden" name="txt_addoption" value="addjewelry" />
                    	<input type="hidden" name="vendors_name" value="" />
                    	<input type="hidden" name="vendor_number" value="" />
                    	<input type="hidden" name="table_name" value="<?php echo $database_table ?>" />
                    	<input type="hidden" name="item_title" value="<?php echo $product->product_name ?>" />
                    	<input type="hidden" name="item_url" value="<?php echo $actual_link = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>" />
                    	<input type="hidden" name="product_type" value="<?= $product->product_category; ?>" />
                    </form>
                
                <div class="col-md-4">
                    <div class="row">
                        <div class="col-md-6 text-start"><?= $product->product_category; ?></div>
                        <div class="col-md-6 text-end"><?php include('assets_new_home/img/icone/stars.svg'); ?> 5.0(100)</div>
                    </div>
                    <div class="row">
                        <div class="col-md-9 text-start h3"><?= $product->product_name; ?></div>
                        <div class="col-md-3 d-flex align-items-center justify-content-end"><?php include('assets_new_home/img/icone/fiv-heart.svg'); ?></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 d-flex align-items-center text-start">
                          <p class="h3">
                            $<?= number_format(ceil($product->product_price), 0, '.', ','); ?>
                          </p>
                          <span class="muted">(Retail Price)</span>
                        </div>
                        <div class="col-md-6 d-flex align-items-center justify-content-end text-muted"><span class="fw-bold text-dark">SKU: </span> <?= $product->product_sku; ?></div>
                    </div>
                
                    <hr>
                    
                    <div class="col-md-12 mt-3">Metal Type: <span class="text-muted"><?= $metal ?></span></div>
                    <div class="d-flex gap-3 ms-4 my-4 pb-2 border-bottom">
                      <div class="text-center">
                        <div class="rounded-circle mx-auto" style="width: 40px; height: 40px; background: linear-gradient(135deg, silver 0%, white 50%, silver 100%);"></div>
                        <div class="small mt-1">Silver</div>
                      </div>
                      
                      <div class="text-center">
                        <div class="rounded-circle mx-auto" style="width: 40px; height: 40px; background: linear-gradient(135deg, #6262623B 50%, #C8C8C8 100%);"></div>
                        <div class="small mt-1">Sterling Silver</div>
                      </div>
                      
                      <div class="text-center">
                        <div class="rounded-circle mx-auto" style="width: 40px; height: 40px; background: linear-gradient(135deg, #C8AB6E 0%, #EBA54266 50%, #C8AB6E 100%);"></div>
                        <div class="small mt-1">Gold</div>
                      </div>
                    </div>
                    
                    <div class="col-md-12">Gemstone Shape: <span class="text-muted"><?= $diamond_type ?></span></div>
                    <div class="d-flex flex-row flex-wrap ms-2 pb-2 border-bottom mb-4 gap-3">
                      <div class="text-center">
                        <img src="https://www.diamondbayou.com/assets/newone/images/emerald.png" class="img-fluid" style="width: 80px; height: auto;">
                        <div class="small">Baquet</div>
                      </div>
                    
                      <div class="text-center">
                        <img src="https://www.diamondbayou.com/assets/newone/images/round.png" class="img-fluid" style="width: 80px; height: auto;">
                        <div class="small">Round</div>
                      </div>
                    </div>
                    
                    <button onclick="addcartsubmit('<?php echo $buynow_link; ?>')" id="addtoshopping" class="btn btn-dark col-md-12 cart-button"><?php include('assets_new_home/img/icone/cart.svg'); ?> <span class="ms-3">Add To Cart</span></button>
                    <div class="col-md-12 mt-4 p-0 m-0 row">
                        <div class="col-md-6 ps-1"><button class="btn btn-secondary col-md-12 text-dark rounded-0 border-0" style="background: #D9D9D940;">
                            <svg width="22" height="20" viewBox="0 0 22 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M1.00781 4.08191L7.92083 7.99888C10.4694 9.44291 11.5462 9.44291 14.0948 7.99888L21.0078 4.08191M1.02358 11.5575C1.08895 14.6231 1.12164 16.1558 2.25277 17.2913C3.38389 18.4267 4.95814 18.4662 8.10664 18.5453C10.0471 18.5941 11.9685 18.5941 13.909 18.5453C17.0575 18.4662 18.6317 18.4267 19.7629 17.2913C20.894 16.1558 20.9267 14.6231 20.992 11.5575C21.0131 10.5718 21.0131 9.59201 20.992 8.60631C20.9267 5.54077 20.894 4.008 19.7629 2.87257C18.6317 1.73714 17.0575 1.69759 13.909 1.61848C11.9685 1.56972 10.0471 1.56972 8.10663 1.61847C4.95814 1.69757 3.38389 1.73712 2.25276 2.87256C1.12163 4.00799 1.08895 5.54076 1.02357 8.60631C1.00255 9.59201 1.00256 10.5718 1.02358 11.5575Z" stroke="#141B34" stroke-width="1.5" stroke-linejoin="round"/>
                            </svg>
                            Email Us
                        </button></div>
                        <div class="col-md-6 pe-1"><button class="btn btn-secondary col-md-12 text-dark rounded-0 border-0" style="background: #D9D9D940;"><i class="iconfont iconfont-tel3"></i>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M7.16607 3.79414L6.76341 2.88816C6.50013 2.29579 6.36849 1.99959 6.17162 1.77292C5.92489 1.48885 5.60328 1.27985 5.24349 1.16976C4.9564 1.08191 4.63227 1.08191 3.98402 1.08191C3.03572 1.08191 2.56157 1.08191 2.16354 1.2642C1.69468 1.47893 1.27125 1.94519 1.10254 2.43251C0.95932 2.8462 1.00035 3.27134 1.08239 4.12161C1.95572 13.1721 6.91763 18.134 15.9681 19.0073C16.8184 19.0894 17.2436 19.1304 17.6572 18.9872C18.1446 18.8185 18.6108 18.395 18.8256 17.9262C19.0078 17.5281 19.0078 17.054 19.0078 16.1057C19.0078 15.4574 19.0078 15.1333 18.92 14.8462C18.8099 14.4864 18.6009 14.1648 18.3168 13.9181C18.0902 13.7212 17.794 13.5896 17.2016 13.3263L16.2956 12.9236C15.6541 12.6385 15.3333 12.496 15.0074 12.465C14.6954 12.4353 14.3809 12.4791 14.0889 12.5928C13.7838 12.7116 13.5142 12.9363 12.9748 13.3857C12.438 13.8331 12.1696 14.0568 11.8416 14.1766C11.5508 14.2828 11.1664 14.3222 10.8602 14.277C10.5147 14.2261 10.2502 14.0848 9.72107 13.802C8.07507 12.9224 7.16734 12.0147 6.28768 10.3686C6.00495 9.83961 5.86359 9.57501 5.81268 9.22961C5.76755 8.92331 5.80689 8.53891 5.91311 8.24821C6.03293 7.92019 6.25662 7.65177 6.704 7.11491C7.15343 6.57559 7.37815 6.30593 7.49696 6.00082C7.61066 5.70885 7.65443 5.39431 7.62476 5.08239C7.59375 4.75643 7.45119 4.43567 7.16607 3.79414Z" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                            +1 404 442 4876
                        </button></div>
                    </div>
                    
                    <div class="col-md-12 my-5">
                        <p class="text-dark-blue fs-14">
                            <svg width="20" height="22" viewBox="0 0 20 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M14 1.08191V5.08191M6 1.08191V5.08191M1 9.08191H19M7 15.5819C7 15.5819 8.5 16.0819 9 17.5819C9 17.5819 11.1765 13.5819 14 12.5819M11 3.08191H9C5.22876 3.08191 3.34315 3.08191 2.17157 4.25348C1 5.42506 1 7.31067 1 11.0819V13.0819C1 16.8531 1 18.7388 2.17157 19.9103C3.34315 21.0819 5.22876 21.0819 9 21.0819H11C14.7712 21.0819 16.6569 21.0819 17.8284 19.9103C19 18.7388 19 16.8531 19 13.0819V11.0819C19 7.31067 19 5.42506 17.8284 4.25348C16.6569 3.08191 14.7712 3.08191 11 3.08191Z" stroke="#104F81" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            To receive by 10th June 2025, order in the next 11 hours 55mins 26sec
                        </p>
                    </div>
                    
                    <div class="col-md-12 mt-5">
                        <p class="text-dark mb-3"><i class="bi bi-shield-check me-2"></i> Lifetime waranty & Value Guarantee</p>
                        <p class="text-dark mb-3"><i class="bi bi-truck me-2"></i> Free Shipping</p>
                        <p class="text-dark mb-3"><i class="bi bi-arrow-repeat me-2"></i> Fully Insured, with 30 days returns </p>
                        <p class="text-dark mb-3"><i class="bi bi-headset me-2"></i>24/7 Support</p>
                    </div>
                    
                    <div class="col-md-12 mt-5">
                        <span class="fs-4">Need more time to think ?</span>
                        <p class="text-dark">Email this piece to yourself or drop a hint</p>
                    </div>
                    
                    <div class="col-md-12 row mt-5">
                        <div class="col-md-9 p-0"><input type="text" class="form-control border-0 border-bottom fs-14 custom-input rounded-0" placeholder="Enter your email"></div>
                        <div class="col-md-3 p-0"><input type="button" class="btn btn-primary rounded-0 bg-dark-blue border-0" value="Sign Up"></div>
                    </div>

                    <div class="p-0 mb-2 mt-5 col-md-12 text-start fs-14"
                      onclick="toggleRingDetails()"
                      aria-expanded="false" aria-controls="ringDetailsCollapse">
                      <span style="font-weight:500;">About Chain</span>
                    </div>

                    <div class="collapse lh-lg fs-14" id="ringDetailsCollapse">
                      <div class="card card-body border-0 ps-0">
                        <div><span style="font-weight:500;">Metal Type:</span> <span class="text-muted"><?= $metal ?></span></div>
                        <div><span style="font-weight:500;">Pendant Weight</span> <span class="text-muted"><?= $product_weight ?></span></div>
                        <div><span style="font-weight:500;">Pendant Type:</span> <span class="text-muted"><?= $product->product_category ?></span></div>
                        <div><span style="font-weight:500;">Width:</span> <span class="text-muted"><?= $dimensions ?></span></div>
                        <div><span style="font-weight:500;">Length:</span> <span class="text-muted"><?= $dimensions ?></span></div>
                      </div>
                    </div>
                    <hr class="border-top border-1 border-dark p-0 m-0">
                    
                    <div class="p-0 mb-2 mt-4 col-md-12 text-start fs-14"
                      onclick="togglePriceSpesifications()"
                      aria-expanded="false" aria-controls="priceSpesificationsCollapse">
                      <span style="font-weight:500;">Diamond Details</span>
                    </div>

                    <div class="collapse lh-lg fs-14" id="priceSpesificationsCollapse">
                      <div class="card card-body border-0 ps-0">
                        <div><span style="font-weight:500;">Carat Weight:</span> <span class="text-muted"><?= $stone_weight ?> ct</span></div>
                        <div><span style="font-weight:500;">Types of Diamond:</span> <span class="text-muted"><?= $diamond_type ?></span></div>
                        <div><span style="font-weight:500;">Color:</span> <span class="text-muted"><?= $stone_color ?></span></div>
                        <div><span style="font-weight:500;">Diamond Shape:</span> <span class="text-muted"><?= $stone_shape ?></span></div>
                        <div><span style="font-weight:500;">Stone Clarity:</span> <span class="text-muted"><?= $stone_clarity ?></span></div>
                        <div><span style="font-weight:500;">Stone Cut:</span> <span class="text-muted"><?= $stone_cut ?></span></div>
                      </div>
                    </div>
                    <hr class="border-top border-1 border-dark p-0 m-0">
                </div>
            </div>
        </div>
        
        <div class="bg-white">
            <center class="mt-5">
                <div class="col-md-6">
                    <h3>RECENTLY VIEWED</h3>
                    <br>
                    <span class="text-muted" style="font-size:20px;">See what our customers have to say! Google us to see over 100 more reviews on Trust Pilot, Arrivala, and other platforms</span>
                </div>
            </center>
            <div class="container py-4">
              <div class="row g-4" id="diamond-container">
                <?php $i = 0; ?>
                <?php foreach ($pendants as $pendant): ?>
                  <?php
                    $is_position_end = ($i % 3 == 2 || $i == 4 || $i == 5);
                  ?>
                  <div class="col-md-4 p-4">
                    <?php $this->load->view('diamond/partials/pendant_card', ['product' => $pendant, 'position_end' => $is_position_end]); ?>
                  </div>
                  <?php $i++; ?>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        
        <div class="bg-white">
          <div class="container">
              <div class="row mt-5">
                <div class="col-md-6">
                  <h3 class="mb-2">REVIEWS</h3>
                  <p class="fs-5 text-muted col-md-11">
                    Our clients love the unparalleled beauty and craftsmanship of our diamond and gold jewelry.
                  </p>
                  <div class="mb-5">
                    <div style="color:#F59802;">★★★★★</div>
                    <span class="mb-5">5.0(100) <span class="ms-2">Based on </span> <span style="color:#0C4C7F; font-weight:bold;">6157 reviews</span> </span>
                  </div>
                </div>
              
                <div class="col-md-6 d-flex flex-column align-items-md-end align-items-start">
                  <div class="d-flex align-items-center mt-5">
                    <a href="#" class="fs-5 text-muted me-2">See more</a>
                    <i class="bi bi-arrow-up-right-circle fs-1"></i>
                  </div>
                  <hr class="mt-3 mb-0" style="width: 20%; border-top: 1px solid #999;">
                </div>
              </div>    
              <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                  <!-- Slide 1 -->
                  <div class="carousel-item active">
                    <div class="row">
                      <div class="col-md-4">
                        <div class="testimonial-card p-5">
                          <div class="testimonial-title">Absolutely Stunning !</div>
                          <span>The diamond earrings I bought are absolutely stunning.</span>
                          <span>They’re the perfect size and sparkle beautifully.</span>
                          <div class="review-source mt-5">
                            <div class="client-info">
                              <img src="<?= base_url() ?>assets_new_home/img/laura.jpg" alt="Laura">
                              <div><div>Laura</div><small>Today</small></div>
                            </div>
                            <div class="text-end">
                              <img src="<?= base_url() ?>assets_new_home/img/google.JPG" class="w-25">
                              <small>Google Reviews</small><br>
                              <div class="review-stars">★★★★★</div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="testimonial-card p-5">
                          <div class="testimonial-title">Absolutely Stunning !</div>
                          <span>The diamond earrings I bought are absolutely stunning.</span>
                          <span>They’re the perfect size and sparkle beautifully.</span>
                          <div class="review-source mt-5">
                            <div class="client-info">
                              <img src="<?= base_url() ?>assets_new_home/img/laura.jpg" alt="Laura">
                              <div><div>Laura</div><small>Yesterday</small></div>
                            </div>
                            <div class="text-end">
                              <img src="<?= base_url() ?>assets_new_home/img/trustpilot.JPG" class="w-50">
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="testimonial-card p-5">
                          <div class="testimonial-title">Looks Brilliant !</div>
                          <span>The diamond pendant I bought for my wife is stunning.</span>
                          <span>She wears it every day, and it still looks as brilliant as the...</span>
                          <div class="review-source mt-5">
                            <div class="client-info">
                              <div><div>John</div><small>24/04/2024</small></div>
                            </div>
                            <div class="text-end">
                              <div class="review-stars">★★★★★</div>
                              <small>28/05/2024</small>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
          </div>
      </div>
        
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
        
        <div class="modal fade" id="imageZoomModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-transparent border-0">
              <div class="modal-body p-0">
                <img src="" id="zoomedImage" class="img-fluid rounded w-100" alt="Zoomed Image">
              </div>
            </div>
          </div>
        </div>
    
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
      
      document.addEventListener('DOMContentLoaded', function () {
        const productCards = document.querySelectorAll('.product-card');
    
        productCards.forEach(function (card) {
          const details = card.querySelector('.product-details');
    
          card.addEventListener('mouseenter', function () {
            details.style.display = 'block';
          });
    
          card.addEventListener('mouseleave', function () {
            details.style.display = 'none';
          });
        });
      });
      
        document.addEventListener("DOMContentLoaded", function () {
            const images = document.querySelectorAll('.zoomable-image');
            const zoomedImage = document.getElementById('zoomedImage');
            const modal = new bootstrap.Modal(document.getElementById('imageZoomModal'));
        
            images.forEach(img => {
              img.addEventListener('click', () => {
                zoomedImage.src = img.src;
                modal.show();
              });
            });
          });
    </script>
    
    
</html>