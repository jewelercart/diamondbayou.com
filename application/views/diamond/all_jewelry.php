<?php
header('Access-Control-Allow-Origin: *');
$segment = explode("/",$_SERVER['REQUEST_URI']);
if(!empty($segment)){
    log_message('debug', 'isi dari segment = ' . $segment[4]);
	if(isset($segment[4]) && !empty($segment[4])){
		$srchShape = $segment[4];
	}else{
		$srchShape = isset($segment[3])?$segment[3]:'';
	}
}else{
	$srchShape = '';
}
?>
<input type="hidden" class="category" id="category" value="Bridal Shanks & Settings" <?php if($srchShape == 'bridal-shanksNsettings'){ echo 'checked="checked"'; } ?>>
<input type="hidden" class="category" id="category" value="Engagement Rings" <?php if($srchShape == 'bridal-rings' || $srchShape == 'asscher' || $srchShape == 'cushion' || $srchShape == 'emerald' || $srchShape == 'oval' || $srchShape == 'pear' || $srchShape == 'round' || $srchShape == 'square' || $srchShape == 'all-shapes'){ echo 'checked="checked"'; } ?>>
<input type="hidden" class="category" id="category" value="Ever & Ever" <?php if($srchShape == 'everNever'){ echo 'checked="checked"'; } ?>>
<input type="hidden" class="category" id="category" value="New Products" <?php if($srchShape == 'new-products'){ echo 'checked="checked"'; } ?>>
<input type="hidden" class="category" id="category" value="Platinum Styles" <?php if($srchShape == 'platinum-styles'){ echo 'checked="checked"'; } ?>>
<input type="hidden" class="stone_shape" id="stone_shape" value="N/A" <?php if($srchShape == 'all-shapes' || $srchShape == 'all-shapes-cut' || $srchShape == 'all-shapes-cut-rings'){ echo 'checked="checked"'; } ?>>
<input type="hidden" class="stone_shape" id="stone_shape" value="N/A" <?php if($srchShape == 'n-a' || $srchShape == 'n-a-cut' || $srchShape == 'n-a-cut-rings'){ echo 'checked="checked"'; } ?>>
<input type="hidden" class="stone_shape" id="stone_shape" value="Straight Baguette" <?php if($srchShape == 'straight-baguette' || $srchShape == 'straight-baguette-cut' || $srchShape == 'straight-baguette-cut-rings'){ echo 'checked="checked"'; } ?>>
<input type="hidden" class="stone_shape" id="stone_shape" value="Tapered Baguette" <?php if($srchShape == 'tapered-baguette' || $srchShape == 'tapered-baguette-cut' || $srchShape == 'tapered-baguette-cut-rings'){ echo 'checked="checked"'; } ?>>
<input type="hidden" class="stone_shape" id="stone_shape" value="Triangle" <?php if($srchShape == 'triangle' || $srchShape == 'triangle-cut' || $srchShape == 'triangle-cut-rings'){ echo 'checked="checked"'; } ?>>
<input type="hidden" class="stone_shape" id="stone_shape" value="Radiant" <?php if($srchShape == 'radiant' || $srchShape == 'radiant-cut' || $srchShape == 'radiant-cut-rings'){ echo 'checked="checked"'; } ?>>
<!-- Datatable CSS -->
<link href='//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css' rel='stylesheet' type='text/css'>
<!-- jQuery Library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<!-- Datatable JS -->
<script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<link href='https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.3/css/lightslider.min.css' rel='stylesheet' type='text/css'>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.3/js/lightslider.min.js"></script>
<script type="text/javascript" src="<?= SITE_URL ?>js/assets/search_product_with_infinite_scroll.min.js"></script>
<link href="<?= SITE_URL ?>css/assets/cyo.css" rel="stylesheet">
<link href="<?= SITE_URL ?>css/assets/listing-mini.css" rel="stylesheet">
<link href="<?= SITE_URL ?>css/assets/listing-custom.css" rel="stylesheet">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<style>
.loadingplease{background:none repeat scroll 0 0 #fff;display:block;height:380px;opacity:.7;position:absolute;text-align:center;width:400px;z-index:99999}
.filteractive{border:1px solid #8e1010!important}
.filteractive .single-image--12J3l{color:#8e1010}
.filteractive .label--3ytQP{color:#8e1010}
.ui-slider.ui-slider-horizontal .ui-slider-handle{width:22px;background:url(https://ion.r2net.com/Images/JewelGallery/slider-handle-new.png) center center no-repeat;overflow:hidden;position:absolute;top:-4px;border:1px solid #d6d6d6;margin-left:-13px;height:22px!important;border-radius:50%!important}
#ring_grid{margin-bottom:30px}
#ring_grid_length{display:none}
#sort_by{display:none}
#ring_grid_filter{display:none}
#ring_grid_paginate{text-align:center;float:none;margin:20px auto}
#ring_grid_info{text-align:center;float:none}
table#ring_grid {
  width: 100%;
  border-collapse: collapse;
}

table#ring_grid tbody {
  display: flex;
  flex-wrap: wrap;
  padding-left: 1.7rem !important;
  padding-right: 1.7rem !important;
}

table#ring_grid thead {
  display: none;
}

table#ring_grid tbody tr {
  display: block;
  width: 33.3333%;
  padding: 0;
  margin: 0;
  margin-top: 1rem;
  background: none;
}

table#ring_grid tr {
  padding: 1.5rem !important;
  border: none;
}

table#ring_grid tbody tr td {
  background: none;
  padding: 0;
  margin: 0;
  border: none;
}
.single-button-container--3t7nn .single-image--12J3l{font-size:48px}
@media only screen and (device-width: 768px) {
table#ring_grid tbody tr{width:50%}
}
@media only screen and (min-device-width: 481px) and (max-device-width: 1024px) and (orientation:portrait) {
.result_page_right{width:100%}
table#ring_grid tbody tr{width:50%}
}
@media only screen and (min-device-width: 481px) and (max-device-width: 1024px) and (orientation:landscape) {
.result_page_right{width:100%}
table#ring_grid tbody tr{width:50%}
}
@media (max-width: 767px) {
.result_page_right{width:100%}
table#ring_grid tbody tr{width:50%}
.listpage-lists-v2 .thumbnail,.listpage-lists-v2 .thumbnail-out .thumbnail{padding:0 15px;min-height:310px;max-height:310px;height:100%}
.cell--2wUTj.style-icon-style--nVX2r .cell-icon--q1gZD {
    font-size: 26px;
    line-height: unset;
    padding-top: 12px;
}
}

    .carousel-indicators [data-bs-target] {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background-color: #ccc;
      border: none;
      opacity: 1;
    }

    .carousel-indicators .active {
      background-color: #A97361;
    }
  
    .custom-p-2{
        padding: 1.5%;
    }

    .p-6{
        padding: 0.7rem !important;
    }

    .w-40{
        width: 40% !important;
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
    
    .border-dark-blue{
        border: 1px solid #0C4C7F;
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
    
    

    .product-card .carousel-inner {
      aspect-ratio: 4 / 3; /* proporsi gambar responsif */
      width: 100%;
      overflow: hidden;
    }
    
    .product-card .carousel-inner img {
      width: 100%;
      height: 100%;
    }

    table#ring_grid td {
      vertical-align: top;
      height: 100%;
      padding: 0;
    }

    .product-card {
      border: 1px solid #eee;
      border-radius: 12px;
      padding: 20px;
      text-align: center;
      background-color: #F9F9F9;
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
      position: relative;
    }
    
    /* Responsive untuk tablet */
    @media (max-width: 992px) {
      .product-card {
        height: 480px;
      }
    }
    
    /* Responsive untuk HP */
    @media (max-width: 768px) {
      .product-card {
        height: 440px;
      }
    }
    
    /* Responsive untuk layar kecil (HP kecil) */
    @media (max-width: 576px) {
      .product-card {
        height: 400px;
      }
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
      margin: 10px 0;
    }

    .dot {
      height: 11px;
      width: 11px;
      margin: 0 2px;
      background-color: #bbb;
      border-radius: 50%;
      display: inline-block;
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
    
    .product-details-image{
        height: 300px;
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


    #filterSidebar .btn {
      border-radius: 0 !important;
      transition: background-color 0.3s ease, color 0.3s ease;
    }
    
    #filterSidebar .btn:hover {
      background-color: #f1f1f1;
    }
    
    #filterSidebar .btn.active {
      background-color: #000;
      color: #fff;
    }
    
    .form-check-custom {
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .form-check-custom .form-check-input {
      width: 18px;
      height: 18px;
      border-radius: 6px;
      border: 1px solid #ccc;
      cursor: pointer;
      margin-top: 0;
    }
    
    .form-check-custom .form-check-input:checked {
      background-color: #004080;
      border-color: #004080;
    }
    
    .form-check-custom .form-check-label {
      font-size: 14px;
      color: #333;
      cursor: pointer;
    }
    
    .offcanvas-body {
      overflow-y: auto;
      max-height: 110%; /* atau height: 100%; jika parentnya fix */
    }
</style>
<div class="row align-items-center justify-content-between mt-5 px-5">
    <div class="col-auto d-flex align-items-center">
      <!--<div class="border rounded px-5 py-3 mr-4 d-flex align-items-center me-5 rounded-0" style="background:#fff;">-->
      <!--  <span class="text-uppercase me-2" style="font-size:14px; color:#888;">PRICE RANGE: </span>-->
      <!--  <select id="price-filter" class="form-select border-0 p-0 m-0"-->
      <!--  style="font-size:14px; font-weight:600; background:transparent; width:auto; min-width:120px;">-->
      <!--    <option value="expensive" selected>HIGHEST</option>-->
      <!--    <option value="cheap">LOWEST</option>-->
      <!--  </select>-->
      <!--</div>-->
      <!--<div class="border rounded px-5 py-3 d-flex align-items-center rounded-0" style="background:#fff;">-->
      <!--  <span id="filter-label" class="text-uppercase me-2" style="font-size:14px; color:#888;">PENDANTS: </span>-->
      <!--  <select id="subcategory-select" class="form-select border-0 p-0 m-0 text-uppercase" style="font-size:14px; font-weight:600; background:transparent; width:auto; min-width:120px;">-->
      <!--      <option selected>JESUS PENDANTS</option>-->
      <!--      <option>ANGEL PENDANTS</option>-->
      <!--      <option>HAMSA PENDANTS</option>-->
      <!--      <option>MEDALLION</option>-->
      <!--      <option>PENDANT SETS</option>-->
      <!--      <option>PILLOW PENDANTS</option>-->
      <!--      <option>CROSS PENDANTS</option>-->
      <!--      <option>ALLAH PENDANTS</option>-->
      <!--      <option>SIGNS & SYMBOLS</option>-->
      <!--      <option>PRAYING HANDS PENDANT</option>-->
      <!--  </select>-->
      <!--</div>-->
    </div>
    <div class="col-md-6">
      <div class="d-flex justify-content-end w-100" style="min-width:270px;">
        <input type="text" id="keyword_search" placeholder="Search by SKU, no, name......"  class="ps-4 me-2 rounded-0 w-50 keyword_search border border-muted"  style="border-radius:6px 0 0 6px;"/>
        <button class="btn btn-outline-secondary no-hover d-flex align-items-center gap-1 px-5 py-3 rounded-0 col-md-3"
          data-bs-toggle="offcanvas" data-bs-target="#filterSidebar">
          <svg width="20" height="19" viewBox="0 0 20 19" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M1 3.61023C0.585786 3.61023 0.25 3.94602 0.25 4.36023C0.25 4.77444 0.585786 5.11023 1 5.11023V3.61023ZM1 13.6102C0.585786 13.6102 0.25 13.946 0.25 14.3602C0.25 14.7744 0.585786 15.1102 1 15.1102V13.6102ZM7 15.1102C7.41421 15.1102 7.75 14.7744 7.75 14.3602C7.75 13.946 7.41421 13.6102 7 13.6102V15.1102ZM19 15.1102C19.4142 15.1102 19.75 14.7744 19.75 14.3602C19.75 13.946 19.4142 13.6102 19 13.6102V15.1102ZM13 3.61023C12.5858 3.61023 12.25 3.94602 12.25 4.36023C12.25 4.77444 12.5858 5.11023 13 5.11023V3.61023ZM19 5.11023C19.4142 5.11023 19.75 4.77444 19.75 4.36023C19.75 3.94602 19.4142 3.61023 19 3.61023V5.11023ZM4.15224 2.59486L3.45933 2.30784L3.45933 2.30785L4.15224 2.59486ZM5.23463 1.51247L4.94762 0.819557L4.94761 0.819562L5.23463 1.51247ZM8.7654 1.51247L9.05244 0.819572L9.05237 0.819543L8.7654 1.51247ZM9.8478 2.59486L10.5407 2.30792L10.5407 2.30783L9.8478 2.59486ZM9.8478 6.1256L10.5407 6.41263L10.5407 6.41254L9.8478 6.1256ZM8.7654 7.20799L9.05237 7.90092L9.05244 7.90089L8.7654 7.20799ZM5.23463 7.20799L4.94761 7.9009L4.94762 7.9009L5.23463 7.20799ZM4.15224 6.1256L3.45933 6.41261L3.45933 6.41262L4.15224 6.1256ZM10.1522 12.5948L9.45931 12.3078L9.45925 12.3079L10.1522 12.5948ZM11.2346 11.5124L10.9477 10.8195L10.9475 10.8195L11.2346 11.5124ZM14.7654 11.5124L15.0525 10.8195L15.0523 10.8195L14.7654 11.5124ZM15.8478 12.5948L16.5408 12.3079L16.5407 12.3078L15.8478 12.5948ZM15.8478 16.1256L16.5407 16.4127L16.5408 16.4125L15.8478 16.1256ZM14.7654 17.208L15.0523 17.901L15.0525 17.9009L14.7654 17.208ZM11.2346 17.208L10.9475 17.9009L10.9477 17.901L11.2346 17.208ZM10.1522 16.1256L9.45925 16.4125L9.45931 16.4127L10.1522 16.1256ZM1 4.36023V5.11023H4V4.36023V3.61023H1V4.36023ZM1 14.3602V15.1102H7V14.3602V13.6102H1V14.3602ZM16 14.3602V15.1102H19V14.3602V13.6102H16V14.3602ZM13 4.36023V5.11023H19V4.36023V3.61023H13V4.36023ZM4 4.36023H4.75C4.75 3.88403 4.75041 3.56444 4.76729 3.31697C4.78371 3.07625 4.81319 2.95903 4.84515 2.88187L4.15224 2.59486L3.45933 2.30785C3.33905 2.59824 3.2924 2.89777 3.27077 3.21487C3.24959 3.52523 3.25 3.90455 3.25 4.36023H4ZM4.15224 2.59486L4.84515 2.88188C4.97202 2.57559 5.21536 2.33225 5.52165 2.20538L5.23463 1.51247L4.94761 0.819562C4.2738 1.09867 3.73844 1.63402 3.45933 2.30784L4.15224 2.59486ZM5.23463 1.51247L5.52164 2.20538C5.5988 2.17342 5.71602 2.14394 5.95674 2.12752C6.20421 2.11064 6.5238 2.11023 7 2.11023V1.36023V0.610229C6.54432 0.610229 6.165 0.609823 5.85464 0.630999C5.53754 0.652634 5.23801 0.699277 4.94762 0.819557L5.23463 1.51247ZM7 1.36023V2.11023C7.4762 2.11023 7.79579 2.11064 8.04325 2.12752C8.28397 2.14394 8.40122 2.17342 8.47843 2.2054L8.7654 1.51247L9.05237 0.819543C8.76198 0.699278 8.46247 0.652635 8.14536 0.630999C7.83499 0.609823 7.45568 0.610229 7 0.610229V1.36023ZM8.7654 1.51247L8.47836 2.20537C8.78464 2.33225 9.02803 2.57562 9.1549 2.88189L9.8478 2.59486L10.5407 2.30783C10.2616 1.634 9.72616 1.09867 9.05244 0.819572L8.7654 1.51247ZM9.8478 2.59486L9.15486 2.8818C9.18682 2.95898 9.21629 3.07622 9.23271 3.31696C9.24959 3.56443 9.25 3.88403 9.25 4.36023H10H10.75C10.75 3.90455 10.7504 3.52524 10.7292 3.21488C10.7076 2.89779 10.661 2.59829 10.5407 2.30792L9.8478 2.59486ZM10 4.36023H9.25C9.25 4.83643 9.24959 5.15603 9.23271 5.4035C9.21629 5.64424 9.18682 5.76148 9.15486 5.83866L9.8478 6.1256L10.5407 6.41254C10.661 6.12217 10.7076 5.82267 10.7292 5.50558C10.7504 5.19522 10.75 4.81591 10.75 4.36023H10ZM9.8478 6.1256L9.1549 5.83857C9.02803 6.14484 8.78464 6.38821 8.47836 6.51509L8.7654 7.20799L9.05244 7.90089C9.72616 7.62179 10.2616 7.08646 10.5407 6.41263L9.8478 6.1256ZM8.7654 7.20799L8.47843 6.51506C8.40122 6.54704 8.28397 6.57652 8.04325 6.59294C7.79579 6.60982 7.4762 6.61023 7 6.61023V7.36023V8.11023C7.45568 8.11023 7.83499 8.11064 8.14536 8.08946C8.46247 8.06782 8.76198 8.02118 9.05237 7.90092L8.7654 7.20799ZM7 7.36023V6.61023C6.5238 6.61023 6.20421 6.60982 5.95674 6.59294C5.71602 6.57651 5.5988 6.54704 5.52164 6.51508L5.23463 7.20799L4.94762 7.9009C5.23801 8.02118 5.53754 8.06782 5.85464 8.08946C6.165 8.11064 6.54432 8.11023 7 8.11023V7.36023ZM5.23463 7.20799L5.52165 6.51508C5.21536 6.38821 4.97202 6.14486 4.84515 5.83858L4.15224 6.1256L3.45933 6.41262C3.73844 7.08643 4.2738 7.62179 4.94761 7.9009L5.23463 7.20799ZM4.15224 6.1256L4.84515 5.83859C4.81319 5.76143 4.78371 5.64421 4.76729 5.40349C4.75041 5.15602 4.75 4.83643 4.75 4.36023H4H3.25C3.25 4.81591 3.24959 5.19523 3.27077 5.50559C3.2924 5.82269 3.33905 6.12222 3.45933 6.41261L4.15224 6.1256ZM10 14.3602H10.75C10.75 13.884 10.7504 13.5644 10.7673 13.317C10.7837 13.0762 10.8132 12.959 10.8452 12.8817L10.1522 12.5948L9.45925 12.3079C9.33902 12.5983 9.29239 12.8978 9.27076 13.2149C9.24959 13.5252 9.25 13.9045 9.25 14.3602H10ZM10.1522 12.5948L10.8451 12.8819C10.972 12.5756 11.2154 12.3322 11.5217 12.2053L11.2346 11.5124L10.9475 10.8195C10.2738 11.0987 9.73843 11.634 9.45931 12.3078L10.1522 12.5948ZM11.2346 11.5124L11.5215 12.2054C11.5987 12.1734 11.716 12.1439 11.9567 12.1275C12.2042 12.1106 12.5238 12.1102 13 12.1102V11.3602V10.6102C12.5443 10.6102 12.165 10.6098 11.8546 10.631C11.5376 10.6526 11.2381 10.6993 10.9477 10.8195L11.2346 11.5124ZM13 11.3602V12.1102C13.4762 12.1102 13.7958 12.1106 14.0433 12.1275C14.284 12.1439 14.4013 12.1734 14.4785 12.2054L14.7654 11.5124L15.0523 10.8195C14.7619 10.6993 14.4624 10.6526 14.1454 10.631C13.835 10.6098 13.4557 10.6102 13 10.6102V11.3602ZM14.7654 11.5124L14.4783 12.2053C14.7846 12.3322 15.028 12.5756 15.1549 12.8819L15.8478 12.5948L16.5407 12.3078C16.2616 11.634 15.7262 11.0987 15.0525 10.8195L14.7654 11.5124ZM15.8478 12.5948L15.1548 12.8817C15.1868 12.959 15.2163 13.0762 15.2327 13.317C15.2496 13.5644 15.25 13.884 15.25 14.3602H16H16.75C16.75 13.9045 16.7504 13.5252 16.7292 13.2149C16.7076 12.8978 16.661 12.5983 16.5408 12.3079L15.8478 12.5948ZM16 14.3602H15.25C15.25 14.8364 15.2496 15.156 15.2327 15.4035C15.2163 15.6442 15.1868 15.7615 15.1548 15.8387L15.8478 16.1256L16.5408 16.4125C16.661 16.1222 16.7076 15.8227 16.7292 15.5056C16.7504 15.1952 16.75 14.8159 16.75 14.3602H16ZM15.8478 16.1256L15.1549 15.8386C15.028 16.1448 14.7846 16.3883 14.4783 16.5151L14.7654 17.208L15.0525 17.9009C15.7262 17.6218 16.2616 17.0864 16.5407 16.4127L15.8478 16.1256ZM14.7654 17.208L14.4785 16.5151C14.4013 16.5471 14.284 16.5765 14.0433 16.5929C13.7958 16.6098 13.4762 16.6102 13 16.6102V17.3602V18.1102C13.4557 18.1102 13.835 18.1106 14.1454 18.0895C14.4625 18.0678 14.7619 18.0212 15.0523 17.901L14.7654 17.208ZM13 17.3602V16.6102C12.5238 16.6102 12.2042 16.6098 11.9567 16.5929C11.716 16.5765 11.5987 16.5471 11.5215 16.5151L11.2346 17.208L10.9477 17.901C11.2381 18.0212 11.5375 18.0678 11.8546 18.0895C12.165 18.1106 12.5443 18.1102 13 18.1102V17.3602ZM11.2346 17.208L11.5217 16.5151C11.2154 16.3883 10.972 16.1448 10.8451 15.8386L10.1522 16.1256L9.45931 16.4127C9.73843 17.0864 10.2738 17.6218 10.9475 17.9009L11.2346 17.208ZM10.1522 16.1256L10.8452 15.8387C10.8132 15.7615 10.7837 15.6442 10.7673 15.4035C10.7504 15.156 10.75 14.8364 10.75 14.3602H10H9.25C9.25 14.8159 9.24959 15.1952 9.27076 15.5056C9.29239 15.8227 9.33902 16.1222 9.45925 16.4125L10.1522 16.1256Z" fill="#141B34"/>
          </svg>
          <span>More Filter</span>
        </button>
        <input type="hidden" value="<?=$this->uri->segment(4)?>" id="cat_name">
      </div>
    </div>
</div>
<div class="settings-filters">
	<div class="control-panel-container">
		<div style="height: 70px;">
			<div class="gallery-filters">
				<div class="buttons-container" style="max-width:286px">
					<div class="button-wrapper">
						<div id="galleryPage_styleFilter" class="filter-button--wapdu" data-bottom-modal="true">
							<div class="hor-abs filter-name--3izko">Style</div>
							<div class="hor-abs filter-cut--3_FOA">All</div>
						</div>
					</div>
					<div class="button-wrapper">
						<div id="galleryPage_metaltypeFilter" class="filter-button--wapdu" data-bottom-modal="true">
							<div class="hor-abs filter-name--3izko">Metal</div>
							<div class="hor-abs filter-cut--3_FOA">All</div>
						</div>
					</div>
					<div class="button-wrapper">
						<div id="galleryPage_priceFilter" class="filter-button--wapdu" data-bottom-modal="true">
							<div class="hor-abs filter-name--3izko">Price</div>
							<div class="hor-abs filter-cut--3_FOA">All</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="gallery-modals"></div>
</div>
<div id="product_results" class="xs-noapace listpage-lists-v2-wrap mt-xs-20">
	<div class="listpage-lists-v2 listpage-lists-v2-plus">
		<div class="row cs-row">
			<div class="col-sm-12 result_page_right">
				
				<div class="row">
					<div class="col-sm-5 set_page_subhead"></div>
					<div class="col-sm-5 offset-sm-2 pull-right text-right"></div>
				</div>

				<div class="clear"></div>

				<table id="ring_grid" class="table w-100">
					<thead><tr><th>Products</th></tr></thead>
				</table>

			</div>
		</div>
	</div>
</div>
<script>
$( document ).ready(function() {
var currentPage = 0;
var isLoading = false;
var lastPageReached = false;
var apply_filter    = false;

function parsePrice(str) {
  return parseFloat(str.replace(/[$,]/g, '')) || 0;
}

var dataTable = $('#ring_grid').DataTable({
  "serverSide": true,
  "processing": true,
  "lengthMenu": [[10, 20, 30, 40, 50, 100, 200], [10, 20, 30, 40, 50, 100, 200]],
  "pageLength": 20,
  "paging": true,
  "info": true,
  'oLanguage': {
      "sSearch": "Enter Sku Number:",
      sProcessing: ''
    },
  "ajax": {
    url: "<?php echo SITE_URL; ?>diamonds/all_jewelry_realtime/",
    type: "post",
    data: function (data) {
      // data.start / data.length are already correctly set by DataTables
      // itself based on which page was clicked — they were previously
      // being overwritten here with a "currentPage" variable that's only
      // ever incremented by an already-commented-out infinite-scroll
      // handler below, so every request silently re-fetched page 1
      // regardless of which page the user clicked. That's why paging had
      // to be disabled; removing the override lets real pagination work.

				/* Amount */
				var amount_min      = $('#amount').val();
				var amount_max      = $('#amount2').val();
				/* Append to data */
				data.amount_min     = amount_min;
				data.amount_max     = amount_max;
                data.keyword        = $('#keyword_search').val();
                
                
                
				var categoryArr = []
				$("input:hidden[id=category]:checked").each(function(){
					categoryArr.push($(this).val());
				});
				var stoneShapeArr = []
				$("input:hidden[id=stone_shape]:checked").each(function(){
					stoneShapeArr.push($(this).val());
				});
				var settingStyleArr = []
				$("input:hidden[id=setting_style]:checked").each(function(){
					settingStyleArr.push($(this).val());
				});
				
				if(settingStyleArr == []){
				    settingStyleArr.push(<?=$this->uri->segment(4)?>);
				}
				
				var metalArr = []
				$("input:hidden[id=metal]:checked").each(function(){
					metalArr.push($(this).val());
				});
				var sort_by	= '';
				if ($("#sort_by option:selected").val() != ""){ sort_by = $('#sort_by').val(); }
				
				
				var cat_name = '';
                if($('#cat_name').val() != ""){
                    cat_name =$('#cat_name').val();
                }
				if(apply_filter){
                    data.amount_min = parsePrice($('#price-min').val());
                    data.amount_max = parsePrice($('#price-max').val());
                    $(".setting-style:checked").each(function(){
                    	settingStyleArr.push($(this).val());
                    });
                    $('input[name="metal"]:checked').each(function () {
                      metalArr.push($(this).val());
                    });
                    
                    if (apply_filter) {
                    data.amount_min = parsePrice($('#price-min').val());
                    data.amount_max = parsePrice($('#price-max').val());
                
                    $(".setting-style:checked").each(function () {
                        settingStyleArr.push($(this).val());
                    });
                
                    $('input[name="metal"]:checked').each(function () {
                        metalArr.push($(this).val());
                    });
                
                    // ✅ CEK jika elemen panjang ada dulu
                    const minLengthEl = document.getElementById('length-min');
                    const maxLengthEl = document.getElementById('length-max');
                
                    if (minLengthEl && maxLengthEl) {
                        const minLength = parseInt(minLengthEl.value);
                        const maxLength = parseInt(maxLengthEl.value);
                
                        if (!isNaN(minLength) && minLength !== 1) {
                            settingStyleArr.push(`${minLength}mm`);
                        }
                
                        if (!isNaN(maxLength) && maxLength !== 20) {
                            settingStyleArr.push(`${maxLength}mm`);
                        }
                    }
                
                    const closeBtn = document.querySelector('[data-bs-dismiss="offcanvas"]');
                    if (closeBtn) closeBtn.click();
                }
                    
                    const closeBtn = document.querySelector('[data-bs-dismiss="offcanvas"]');
                    if (closeBtn) closeBtn.click();
                }
                
				data.categoryArr	= categoryArr;
				data.stoneShapeArr	= stoneShapeArr;
				data.settingStyleArr= settingStyleArr;
				data.metalArr		= metalArr;
				data.sort_by		= sort_by;
				data.cat_name = cat_name;
    },
    dataSrc: function (json) {
      if (!json.data || json.data.length === 0) {
        lastPageReached = true;
      }

      if (currentPage > 0) {
        json.data.forEach(item => {
          dataTable.row.add(item); // ← append manual
        });
        dataTable.draw(false);
        return []; // ← kosongkan agar DataTables tidak render ulang
      }

      return json.data; // untuk page pertama tetap biarkan datatables yang render
    },
    error: function () {
      $("#diamond_grid_processing").css("display", "none");
    }
  }
});
// $(window).on('scroll', function () {
//   if (isLoading || lastPageReached) return;

//   const scrollTop = $(window).scrollTop(); // scroll posisi sekarang
//   const windowHeight = window.innerHeight; // tinggi viewport
//   const scrollHeight = $(document).height(); // tinggi dokumen total

//   // Cek jika sudah dekat dengan bawah (misalnya 100px dari bawah)
//   if (scrollTop + windowHeight >= scrollHeight - 100) {
//     isLoading = true;
//     currentPage++;
//     dataTable.ajax.reload(() => {
//       isLoading = false;
//     }, false); // false = tetap di posisi paging sekarang
//   }
// });
    $('#apply_filters').on('click', function () {
        apply_filter = true;
		dataTable.draw(); 
    });
    $('#ring_grid').on('draw.dt', function () {
      bindProductCardHoverEvents();
    });
    $('#btn-reload').on('click', function(){
    	dataTable.ajax.reload();
    });
	$(".category").on('change', function(){
		dataTable.draw(); 
	});
	$(".stone_shape").on('change', function(){
		if($(this).is(":checked")) {
            $(this).attr('checked','checked');
        }else{
			$(this).removeAttr('checked');
		}
		dataTable.draw(); 
	});
	$(".setting_style").on('change', function(){
		if($(this).is(":checked")) {
            $(this).attr('checked','checked');
        }else{
			$(this).removeAttr('checked');
		}
		dataTable.draw(); 
	});
	$(".metal").on('change', function(){
		if($(this).is(":checked")) {
            $(this).attr('checked','checked');
        }else{
			$(this).removeAttr('checked');
		}
		dataTable.draw(); 
	});
	$('#price_from').keyup(function(){  
		var price_from = $('#price_from').val();
		$('#amount').val(price_from);
		$('#amount').attr('value',price_from);
		dataTable.draw(); 
	});
	$('#price_to').keyup(function(){  
		var price_to = $('#price_to').val();
		$('#amount2').val(price_to);
		$('#amount2').attr('value',price_to);
		dataTable.draw();
	});
	$('#amount').keyup(function(){ 
		var amount = $('#amount').val();
		$('#price_from').val(amount);
		$('#price_from').attr('value',amount);
		dataTable.draw(); 
	});
	$('#amount2').keyup(function(){ 
		var amount2 = $('#amount2').val();
		$('#price_to').val(amount2);
		$('#price_to').attr('value',amount2);
		dataTable.draw(); 
	});
	$(".keyword_search").keyup(function() {
		dataTable.draw();
	});
	$("#sort_by").change(function() {
		dataTable.draw();
	});
	$(".amount").change(function() {
		$("#price_slider_range").slider('values',0,$(this).val());
		dataTable.draw();
	});
	$(".amount2").change(function() {
		$("#price_slider_range").slider('values',1,$(this).val());
		dataTable.draw();
	});
	$(".keyword_search").change(function() {
		dataTable.draw();
	});
	$(".single-button-container--3t7nn").click(function(){
		if($(this).attr('data-qa') == 'metal-filter'){
			if ($(this).find("input#metal").prop('checked')==true){ 
				$(this).find("input#metal").removeAttr('checked');
				$(this).removeClass(" filteractive");
			}else{
				$(this).find("input#metal").attr('checked','checked');
				$(this).addClass(" filteractive");
			}
		}else if($(this).attr('data-qa') == 'style-filter'){	
			if ($(this).find("input#setting_style").prop('checked')==true){ 
				$(this).find("input#setting_style").removeAttr('checked');
				$(this).removeClass(" filteractive");
			}else{
				$(this).find("input#setting_style").attr('checked','checked');
				$(this).addClass(" filteractive");
			}
		}else{
			if ($(this).find("input#stone_shape").prop('checked')==true){ 
				$(this).find("input#stone_shape").removeAttr('checked');
				$(this).removeClass(" filteractive");
			}else{
				$(this).find("input#stone_shape").attr('checked','checked');
				$(this).addClass(" filteractive");
			}
		}
		dataTable.draw();
	});
	$(".cell--2wUTj").click(function(){
		if($(this).attr('data-qa') == 'metal-filter'){
			if ($(this).find("input#metal").prop('checked')==true){ 
				$(this).find("input#metal").removeAttr('checked');
				$(this).removeClass(" filteractive");
			}else{
				$(this).find("input#metal").attr('checked','checked');
				$(this).addClass(" filteractive");
			}
		}else{
			if ($(this).find("input#stone_shape").prop('checked')==true){ 
				$(this).find("input#stone_shape").removeAttr('checked');
				$(this).removeClass(" filteractive");
			}else{
				$(this).find("input#stone_shape").attr('checked','checked');
				$(this).addClass(" filteractive");
			}
		}
		dataTable.draw();
	});
	$( "#price_slider_range" ).slider({
		range: true,
		min: 0,
		max: 9999,
		values: [ <?php if(isset($_GET['price']) && $_GET['price']){ echo $_GET['price']; }else{ echo 0; } ?>, 9999 ],
		step: 200,
		start: function( event, ui ) {
			$(ui.handle).find('.ui-slider-tooltip').fadeIn();
		},
		slide: function( event, ui ) {
			$(".amount").val(ui.values[0]);
			$(".amount2").val(ui.values[1]);
			$('.amount').attr('value',ui.values[0]);
			$('.amount2').attr('value',ui.values[1]);
			if(ui.values[0] > 0){
				dataTable.draw();
			}
		}
	});
	$( "#price_slider_range2" ).slider({
		range: true,
		min: 0,
		max: 9999,
		values: [ <?php if(isset($_GET['price']) && $_GET['price']){ echo $_GET['price']; }else{ echo 0; } ?>, 9999 ],
		step: 200,
		start: function( event, ui ) {
			$(ui.handle).find('.ui-slider-tooltip').fadeIn();
		},
		slide: function( event, ui ) {
			$(".amount").val(ui.values[0]);
			$(".amount2").val(ui.values[1]);
			$('.amount').attr('value',ui.values[0]);
			$('.amount2').attr('value',ui.values[1]);
			if(ui.values[0] > 0){
				dataTable.draw();
			}
		}
	});
});
function sortFunction(){
	$( "#btn-reload" ).trigger( "click" );
}
function showoverlayin(id){
	$("#thumbnail_"+id).addClass(" active active2");
}
function showoverlayout(id){
	$("#thumbnail_"+id).removeClass(" active active2");
}
function searchDiamondFunc(key, value){
	if(key == 'price'){ 
		$( "#btn-reload" ).trigger( "click" );
	}
}
function bigImg(img,did) {
	$('#img_'+did).attr('src',img);
}
function normalImg(img,did) {
	$('#img_'+did).attr('src',img);
}
function addwhishlist(did,wishlist) {
	window.location.href = '<?php echo SITE_URL; ?>account/account_wishlist/'+did+'/add/'+wishlist+'/0';
}
</script>
<div class="bm-container--1ejdV" id="style_model" data-qa="bottom-modal" style="position: fixed; bottom: 0px; left: 0px; right: 0px; border-radius: 10px; background-color: rgb(255, 255, 255); font-family: &quot;Nunito Sans&quot;; box-shadow: rgba(11, 11, 11, 0.25) 0px -10px 20px 0px; overflow: hidden; z-index: 1900; width: 100%; max-height: 100%; box-sizing: border-box;">
	<div style="padding: 0px 10px 10px;">
		<div style="padding-top: 10px;">
			<div class="justify-align ">
				<div class="close-button--2iqUq">
					<a data-qa="close-filters" class="icon-close close-icon--JjGdQ"><span>Close</span></a>
				</div>
				<div data-qa="galleryFilter_resetButton" class="reset-button--5qpIS">
					<a class="icon-reset reset-icon2--1yFZl"><span>Reset</span></a>
				</div>
			</div>
		</div>
		<div class="filter-text--3TADO"><span>Style</span></div>
		<div class="touch scroll-flex">
			<div style="position: relative;">
				<div data-qa="Asscher" class="cell--2wUTj style-icon-style--nVX2r <?php if($srchShape == 'asscher'){ echo 'filteractive'; } ?>">
					<div>
						<div class="icon-asscher cell-icon--q1gZD"></div>
						<div data-qa="12_select_shape_popup" class="cell-text--2iwl8">Asscher</div>
						<input type="hidden" class="stone_shape" id="stone_shape" value="Asscher" <?php if($srchShape == 'asscher'){ echo 'checked="checked"'; } ?>>
					</div>
				</div>
				<div data-qa="Cushion" class="cell--2wUTj style-icon-style--nVX2r <?php if($srchShape == 'cushion' || $srchShape == 'cushion-cut' || $srchShape == 'cushion-cut-rings'){ echo 'filteractive'; } ?>">
					<div>
						<div class="icon-cushion cell-icon--q1gZD"></div>
						<div data-qa="263_select_shape_popup" class="cell-text--2iwl8">Cushion</div>
						<input type="hidden" class="stone_shape" id="stone_shape" value="Cushion" <?php if($srchShape == 'cushion' || $srchShape == 'cushion-cut' || $srchShape == 'cushion-cut-rings'){ echo 'checked="checked"'; } ?>>
					</div>
				</div>
				<div data-qa="Emerald" class="cell--2wUTj style-icon-style--nVX2r <?php if($srchShape == 'emerald' || $srchShape == 'emerald-cut' || $srchShape == 'emerald-cut-rings'){ echo 'filteractive'; } ?>">
					<div>
						<div class="icon-emerald cell-icon--q1gZD"></div>
						<div data-qa="265_select_shape_popup" class="cell-text--2iwl8">Emerald</div>
						<input type="hidden" class="stone_shape" id="stone_shape" value="Emerald" <?php if($srchShape == 'emerald' || $srchShape == 'emerald-cut' || $srchShape == 'emerald-cut-rings'){ echo 'checked="checked"'; } ?>>
					</div>
				</div>
				<div data-qa="Heart" class="cell--2wUTj style-icon-style--nVX2r <?php if($srchShape == 'heart' || $srchShape == 'heart-cut' || $srchShape == 'heart-cut-rings'){ echo 'filteractive'; } ?>">
					<div>
						<div class="icon-heart2 cell-icon--q1gZD"></div>
						<div data-qa="13_select_shape_popup" class="cell-text--2iwl8">Heart</div>
						<input type="hidden" class="stone_shape" id="stone_shape" value="Heart" <?php if($srchShape == 'heart' || $srchShape == 'heart-cut' || $srchShape == 'heart-cut-rings'){ echo 'checked="checked"'; } ?>>
					</div>
				</div>
				<div data-qa="Marquise" class="cell--2wUTj style-icon-style--nVX2r <?php if($srchShape == 'marquise' || $srchShape == 'marquise-cut' || $srchShape == 'marquise-cut-rings'){ echo 'filteractive'; } ?>">
					<div>
						<div class="icon-marquise cell-icon--q1gZD"></div>
						<div data-qa="345_select_shape_popup" class="cell-text--2iwl8">Marquise</div>
						<input type="hidden" class="stone_shape" id="stone_shape" value="Marquise" <?php if($srchShape == 'marquise' || $srchShape == 'marquise-cut' || $srchShape == 'marquise-cut-rings'){ echo 'checked="checked"'; } ?>>
					</div>
				</div>
				<div data-qa="Oval" class="cell--2wUTj style-icon-style--nVX2r <?php if($srchShape == 'oval' || $srchShape == 'oval-cut' || $srchShape == 'oval-cut-rings'){ echo 'filteractive'; } ?>">
					<div>
						<div class="icon-oval cell-icon--q1gZD"></div>
						<div data-qa="122_select_shape_popup" class="cell-text--2iwl8">Oval</div>
						<input type="hidden" class="stone_shape" id="stone_shape" value="Oval" <?php if($srchShape == 'oval' || $srchShape == 'oval-cut' || $srchShape == 'oval-cut-rings'){ echo 'checked="checked"'; } ?>>
					</div>
				</div>
				<div data-qa="Pear" class="cell--2wUTj style-icon-style--nVX2r <?php if($srchShape == 'pear' || $srchShape == 'pear-cut' || $srchShape == 'pear-cut-rings'){ echo 'filteractive'; } ?>">
					<div>
						<div class="icon-pear cell-icon--q1gZD"></div>
						<div data-qa="491_select_shape_popup" class="cell-text--2iwl8">Pear</div>
						<input type="hidden" class="stone_shape" id="stone_shape" value="Pear" <?php if($srchShape == 'pear' || $srchShape == 'pear-cut' || $srchShape == 'pear-cut-rings'){ echo 'checked="checked"'; } ?>>
					</div>
				</div>
				<div data-qa="Round" class="cell--2wUTj style-icon-style--nVX2r <?php if($srchShape == 'round' || $srchShape == 'round-cut' || $srchShape == 'round-cut-rings'){ echo 'filteractive'; } ?>">
					<div>
						<div class="icon-round cell-icon--q1gZD"></div>
						<div data-qa="492_select_shape_popup" class="cell-text--2iwl8">Round</div>
						<input type="hidden" class="stone_shape" id="stone_shape" value="Round" <?php if($srchShape == 'round' || $srchShape == 'round-cut' || $srchShape == 'round-cut-rings'){ echo 'checked="checked"'; } ?>>
					</div>
				</div>
				<div data-qa="Princess" class="cell--2wUTj style-icon-style--nVX2r <?php if($srchShape == 'square' || $srchShape == 'square-cut' || $srchShape == 'square-cut-rings' || $srchShape == 'princess' || $srchShape == 'princess-cut' || $srchShape == 'princess-cut-rings'){ echo 'filteractive'; } ?>">
					<div>
						<div class="icon-princess cell-icon--q1gZD"></div>
						<div data-qa="492_select_shape_popup" class="cell-text--2iwl8">Princess</div>
						<input type="hidden" class="stone_shape" id="stone_shape" value="Square" <?php if($srchShape == 'square' || $srchShape == 'square-cut' || $srchShape == 'square-cut-rings' || $srchShape == 'princess' || $srchShape == 'princess-cut' || $srchShape == 'princess-cut-rings'){ echo 'checked="checked"'; } ?>>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="bm-container--1ejdV" id="metal_model" data-qa="bottom-modal" style="position: fixed; bottom: 0px; left: 0px; right: 0px; border-radius: 10px; background-color: rgb(255, 255, 255); font-family: &quot;Nunito Sans&quot;; box-shadow: rgba(11, 11, 11, 0.25) 0px -10px 20px 0px; overflow: hidden; z-index: 1900; width: 100%; max-height: 100%; box-sizing: border-box;">
	<div style="padding: 10px;">
		<div class="justify-align ">
			<div class="close-button--2iqUq">
				<a data-qa="close-filters" class="icon-close close-icon--JjGdQ"><span>Close</span></a>
			</div>
			<div data-qa="galleryFilter_resetButton" class="reset-button--5qpIS">
				<a class="icon-reset reset-icon2--1yFZl"><span>Reset</span></a>
			</div>
		</div>
		<div class="filter-text--3TADO"><span>Metal</span></div>
		<div class="flex-style--2kyhW">
			<div style="position: relative;">
				<div data-qa="metal-filter" class="cell--2wUTj metaltype-icon-style--39YUT">
					<div>
						<div class="cell-icon--q1gZD bg-metal-14k-white--3Yr3o"></div>
						<div data-qa="wg14_select_shape_popup" class="cell-text--2iwl8">14K White</div>
						<input type="hidden" class="metal" id="metal" value="14KW">
					</div>
				</div>
				<div data-qa="metal-filter" class="cell--2wUTj metaltype-icon-style--39YUT">
					<div>
						<div class="cell-icon--q1gZD bg-metal-18k-white--p50JW"></div>
						<div data-qa="wg18_select_shape_popup" class="cell-text--2iwl8">18K White</div>
						<input type="hidden" class="metal" id="metal" value="18KW">
					</div>
				</div>
				<div data-qa="metal-filter" class="cell--2wUTj metaltype-icon-style--39YUT">
					<div>
						<div class="cell-icon--q1gZD bg-metal-14k-yellow--Q_Od6"></div>
						<div data-qa="y14_select_shape_popup" class="cell-text--2iwl8">14K Yellow</div>
						<input type="hidden" class="metal" id="metal" value="14KY">
					</div>
				</div>
				<div data-qa="metal-filter" class="cell--2wUTj metaltype-icon-style--39YUT">
					<div>
						<div class="cell-icon--q1gZD bg-metal-18k-yellow--3TmCQ"></div>
						<div data-qa="y_select_shape_popup" class="cell-text--2iwl8">18K Yellow</div>
						<input type="hidden" class="metal" id="metal" value="18KY">
					</div>
				</div>
				<div data-qa="metal-filter" class="cell--2wUTj metaltype-icon-style--39YUT">
					<div>
						<div class="cell-icon--q1gZD bg-metal-platinum--3SaPb"></div>
						<div data-qa="p_select_shape_popup" class="cell-text--2iwl8">Platinum</div>
						<input type="hidden" class="metal" id="metal" value="PLAT">
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="bm-container--1ejdV" id="price_model" data-qa="bottom-modal" style="position: fixed; bottom: 0px; left: 0px; right: 0px; border-radius: 10px; background-color: rgb(255, 255, 255); font-family: &quot;Nunito Sans&quot;; box-shadow: rgba(11, 11, 11, 0.25) 0px -10px 20px 0px; overflow: hidden; z-index: 1900; width: 100%; max-height: 100%; box-sizing: border-box;">
	<div style="padding: 10px;">
		<div class="justify-align ">
			<div class="close-button--2iqUq">
				<a data-qa="close-filters" class="icon-close close-icon--JjGdQ"><span>Close</span></a>
			</div>
			<div data-qa="galleryFilter_resetButton" class="reset-button--5qpIS"><a class="icon-reset reset-icon2--1yFZl"><span>Reset</span></a></div>
		</div>
		<div class="filter-text--3TADO"><span>Setting Price</span></div>
		<div class="filter-padding">
			<div>
				<div class="sliderContainer">
					<div class="sliderInputsHolder ">
						<span class="inputContainer notNumberType"><input type="tel" id="amount" class="min-input amount" value="<?php if(isset($_GET['price']) && $_GET['price']){ echo $_GET['price']; }else{ echo 0; } ?>" step="0.01" min="100" max="10000"></span>
						<span class="inputContainer notNumberType"><input type="tel" class="max-input amount2" id="amount2" step="0.01" min="100" max="10000" value="9999"></span>
					</div>
					<div id="price_slider_range2"></div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php
 if($segment[4] == 'Earrings'){
    $this->load->view('diamond/partials/earing_filter');
 } elseif($segment[4] == 'Bracelets'){
    $this->load->view('diamond/partials/bracelet_filter');
 } elseif($segment[4] == 'Rings'){
    $this->load->view('diamond/partials/ring_filter');
 }
?>

<script>

function bindProductCardHoverEvents() {
  const productCards = document.querySelectorAll('.product-card');
  productCards.forEach(function (card) {
    const details = card.querySelector('.product-details');

    if (!details) return;

    card.addEventListener('mouseenter', function () {
      details.style.display = 'block';
    });

    card.addEventListener('mouseleave', function () {
      details.style.display = 'none';
    });

    const closeIcon = card.querySelector('.close-icon');
    if (closeIcon) {
      closeIcon.addEventListener('click', function (e) {
        e.stopPropagation();
        details.style.display = 'none';
      });
    }
  });
}

function equalizeProductCardHeight() {
  let maxHeight = 0;
  const $cards = $('#ring_grid td .product-card');
  
  // Reset height dulu agar ukur ulang valid
  $cards.css('height', 'auto');

  // Ambil tinggi maksimum
  $cards.each(function() {
    let h = $(this).outerHeight();
    if (h > maxHeight) maxHeight = h;
  });

  // Set semua tinggi ke max
  $cards.height(maxHeight);
}

// Jalankan saat halaman siap
$(document).ready(function () {
  equalizeProductCardHeight();
});

// Jalankan ulang saat datatables mengganti isi
$('#ring_grid').on('draw.dt', function () {
  equalizeProductCardHeight();
});

$(document).ready(function(){
    
	$("#galleryPage_styleFilter").click(function(){
		$("#metal_model").css("display", "none");
		$("#price_model").css("display", "none");
		if($("#style_model").css("display") == "none") { 
			$("#style_model").css("display", "block");
		}else{
			$("#style_model").css("display", "none");
		}
	});
	$("#galleryPage_metaltypeFilter").click(function(){
		$("#price_model").css("display", "none");
		$("#style_model").css("display", "none");
		if($("#metal_model").css("display") == "none") { 
			$("#metal_model").css("display", "block");
		}else{
			$("#metal_model").css("display", "none");
		}
	});
	$("#galleryPage_priceFilter").click(function(){
		$("#metal_model").css("display", "none");
		$("#style_model").css("display", "none");
		if($("#price_model").css("display") == "none") { 
			$("#price_model").css("display", "block");
		}else{
			$("#price_model").css("display", "none");
		}
	});
	$(".close-button--2iqUq").click(function(){
		$("#metal_model").css("display", "none");
		$("#style_model").css("display", "none");
		$("#price_model").css("display", "none");
	});
});
</script>