<style>
    .custom-p-2{
        padding: 1.5%;
    }

    .p-6{
        padding: 5.5%;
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
</style>

<div class="container">
    <center>
        <h3 class="fw-semibold text-uppercase mb-5">Custom Gold & Diamond Chains, <br>
            Pendants & Necklaces
        </h3>
        <span class="fs-20 my-4">Iced-out pendants, Cuban chains, and rings — crafted to shine. Luxury made personal</span>
        <div>
            <button class="btn btn-outline-secondary col-md-2 py-3 rounded-0 text-dark mt-5">
                Shop Collection
            </button>
        </div>
        <div class="row mt-5" id="product-filters">
            <div class="col-md-1 me-3"></div>
            <div class="col-md-3 ms-5 filter-item" data-filter="necklace">
                <img src="<?= base_url() ?>assets_new_home/img/necklaces.jpg" class="collection-image">
                <span class="fs-24">NeckLaces</span>
            </div>
            <div class="col-md-3 filter-item" data-filter="pendant">
                <img src="<?= base_url() ?>assets_new_home/img/pendant-chains.jpg" class="collection-image collection-image-selected">
                <span class="fs-24">Pendants & Chains</span>
            </div>
            <div class="col-md-3 filter-item" data-filter="emoji">
                <img src="<?= base_url() ?>assets_new_home/img/emoji-pendant.jpg" class="collection-image">
                <span class="fs-24">Emoji Pendants</span>
            </div>
        </div>
    </center>
</div>

<div class="row align-items-center justify-content-between mt-5 px-5">
    <div class="col-auto d-flex align-items-center">
      <div class="border rounded px-5 py-3 mr-4 d-flex align-items-center me-5 rounded-0" style="background:#fff;">
        <span class="text-uppercase me-2" style="font-size:14px; color:#888;">PRICE RANGE: </span>
        <select id="price-filter" class="form-select border-0 p-0 m-0"
        style="font-size:14px; font-weight:600; background:transparent; width:auto; min-width:120px;">
          <option value="expensive" selected>HIGHEST</option>
          <option value="cheap">LOWEST</option>
        </select>
      </div>
      <div class="border rounded px-5 py-3 d-flex align-items-center rounded-0" style="background:#fff;">
        <span id="filter-label" class="text-uppercase me-2" style="font-size:14px; color:#888;">PENDANTS: </span>
        <select id="subcategory-select" class="form-select border-0 p-0 m-0 text-uppercase" style="font-size:14px; font-weight:600; background:transparent; width:auto; min-width:120px;">
            <option selected>JESUS PENDANTS</option>
            <option>ANGEL PENDANTS</option>
            <option>HAMSA PENDANTS</option>
            <option>MEDALLION</option>
            <option>PENDANT SETS</option>
            <option>PILLOW PENDANTS</option>
            <option>CROSS PENDANTS</option>
            <option>ALLAH PENDANTS</option>
            <option>SIGNS & SYMBOLS</option>
            <option>PRAYING HANDS PENDANT</option>
        </select>
      </div>
    </div>
    <div class="col-md-6">
      <div class="d-flex justify-content-end w-100" style="min-width:270px;">
        <input type="text" class="form-control me-2 rounded-0 w-50" id="sku-search" placeholder="Search by SKU, no, name......" style="border-radius:6px 0 0 6px;">
        <button class="btn btn-outline-secondary no-hover d-flex align-items-center gap-1 px-5 py-3 rounded-0 col-md-3"
          data-bs-toggle="offcanvas" data-bs-target="#filterSidebar">
          <svg width="20" height="19" viewBox="0 0 20 19" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M1 3.61023C0.585786 3.61023 0.25 3.94602 0.25 4.36023C0.25 4.77444 0.585786 5.11023 1 5.11023V3.61023ZM1 13.6102C0.585786 13.6102 0.25 13.946 0.25 14.3602C0.25 14.7744 0.585786 15.1102 1 15.1102V13.6102ZM7 15.1102C7.41421 15.1102 7.75 14.7744 7.75 14.3602C7.75 13.946 7.41421 13.6102 7 13.6102V15.1102ZM19 15.1102C19.4142 15.1102 19.75 14.7744 19.75 14.3602C19.75 13.946 19.4142 13.6102 19 13.6102V15.1102ZM13 3.61023C12.5858 3.61023 12.25 3.94602 12.25 4.36023C12.25 4.77444 12.5858 5.11023 13 5.11023V3.61023ZM19 5.11023C19.4142 5.11023 19.75 4.77444 19.75 4.36023C19.75 3.94602 19.4142 3.61023 19 3.61023V5.11023ZM4.15224 2.59486L3.45933 2.30784L3.45933 2.30785L4.15224 2.59486ZM5.23463 1.51247L4.94762 0.819557L4.94761 0.819562L5.23463 1.51247ZM8.7654 1.51247L9.05244 0.819572L9.05237 0.819543L8.7654 1.51247ZM9.8478 2.59486L10.5407 2.30792L10.5407 2.30783L9.8478 2.59486ZM9.8478 6.1256L10.5407 6.41263L10.5407 6.41254L9.8478 6.1256ZM8.7654 7.20799L9.05237 7.90092L9.05244 7.90089L8.7654 7.20799ZM5.23463 7.20799L4.94761 7.9009L4.94762 7.9009L5.23463 7.20799ZM4.15224 6.1256L3.45933 6.41261L3.45933 6.41262L4.15224 6.1256ZM10.1522 12.5948L9.45931 12.3078L9.45925 12.3079L10.1522 12.5948ZM11.2346 11.5124L10.9477 10.8195L10.9475 10.8195L11.2346 11.5124ZM14.7654 11.5124L15.0525 10.8195L15.0523 10.8195L14.7654 11.5124ZM15.8478 12.5948L16.5408 12.3079L16.5407 12.3078L15.8478 12.5948ZM15.8478 16.1256L16.5407 16.4127L16.5408 16.4125L15.8478 16.1256ZM14.7654 17.208L15.0523 17.901L15.0525 17.9009L14.7654 17.208ZM11.2346 17.208L10.9475 17.9009L10.9477 17.901L11.2346 17.208ZM10.1522 16.1256L9.45925 16.4125L9.45931 16.4127L10.1522 16.1256ZM1 4.36023V5.11023H4V4.36023V3.61023H1V4.36023ZM1 14.3602V15.1102H7V14.3602V13.6102H1V14.3602ZM16 14.3602V15.1102H19V14.3602V13.6102H16V14.3602ZM13 4.36023V5.11023H19V4.36023V3.61023H13V4.36023ZM4 4.36023H4.75C4.75 3.88403 4.75041 3.56444 4.76729 3.31697C4.78371 3.07625 4.81319 2.95903 4.84515 2.88187L4.15224 2.59486L3.45933 2.30785C3.33905 2.59824 3.2924 2.89777 3.27077 3.21487C3.24959 3.52523 3.25 3.90455 3.25 4.36023H4ZM4.15224 2.59486L4.84515 2.88188C4.97202 2.57559 5.21536 2.33225 5.52165 2.20538L5.23463 1.51247L4.94761 0.819562C4.2738 1.09867 3.73844 1.63402 3.45933 2.30784L4.15224 2.59486ZM5.23463 1.51247L5.52164 2.20538C5.5988 2.17342 5.71602 2.14394 5.95674 2.12752C6.20421 2.11064 6.5238 2.11023 7 2.11023V1.36023V0.610229C6.54432 0.610229 6.165 0.609823 5.85464 0.630999C5.53754 0.652634 5.23801 0.699277 4.94762 0.819557L5.23463 1.51247ZM7 1.36023V2.11023C7.4762 2.11023 7.79579 2.11064 8.04325 2.12752C8.28397 2.14394 8.40122 2.17342 8.47843 2.2054L8.7654 1.51247L9.05237 0.819543C8.76198 0.699278 8.46247 0.652635 8.14536 0.630999C7.83499 0.609823 7.45568 0.610229 7 0.610229V1.36023ZM8.7654 1.51247L8.47836 2.20537C8.78464 2.33225 9.02803 2.57562 9.1549 2.88189L9.8478 2.59486L10.5407 2.30783C10.2616 1.634 9.72616 1.09867 9.05244 0.819572L8.7654 1.51247ZM9.8478 2.59486L9.15486 2.8818C9.18682 2.95898 9.21629 3.07622 9.23271 3.31696C9.24959 3.56443 9.25 3.88403 9.25 4.36023H10H10.75C10.75 3.90455 10.7504 3.52524 10.7292 3.21488C10.7076 2.89779 10.661 2.59829 10.5407 2.30792L9.8478 2.59486ZM10 4.36023H9.25C9.25 4.83643 9.24959 5.15603 9.23271 5.4035C9.21629 5.64424 9.18682 5.76148 9.15486 5.83866L9.8478 6.1256L10.5407 6.41254C10.661 6.12217 10.7076 5.82267 10.7292 5.50558C10.7504 5.19522 10.75 4.81591 10.75 4.36023H10ZM9.8478 6.1256L9.1549 5.83857C9.02803 6.14484 8.78464 6.38821 8.47836 6.51509L8.7654 7.20799L9.05244 7.90089C9.72616 7.62179 10.2616 7.08646 10.5407 6.41263L9.8478 6.1256ZM8.7654 7.20799L8.47843 6.51506C8.40122 6.54704 8.28397 6.57652 8.04325 6.59294C7.79579 6.60982 7.4762 6.61023 7 6.61023V7.36023V8.11023C7.45568 8.11023 7.83499 8.11064 8.14536 8.08946C8.46247 8.06782 8.76198 8.02118 9.05237 7.90092L8.7654 7.20799ZM7 7.36023V6.61023C6.5238 6.61023 6.20421 6.60982 5.95674 6.59294C5.71602 6.57651 5.5988 6.54704 5.52164 6.51508L5.23463 7.20799L4.94762 7.9009C5.23801 8.02118 5.53754 8.06782 5.85464 8.08946C6.165 8.11064 6.54432 8.11023 7 8.11023V7.36023ZM5.23463 7.20799L5.52165 6.51508C5.21536 6.38821 4.97202 6.14486 4.84515 5.83858L4.15224 6.1256L3.45933 6.41262C3.73844 7.08643 4.2738 7.62179 4.94761 7.9009L5.23463 7.20799ZM4.15224 6.1256L4.84515 5.83859C4.81319 5.76143 4.78371 5.64421 4.76729 5.40349C4.75041 5.15602 4.75 4.83643 4.75 4.36023H4H3.25C3.25 4.81591 3.24959 5.19523 3.27077 5.50559C3.2924 5.82269 3.33905 6.12222 3.45933 6.41261L4.15224 6.1256ZM10 14.3602H10.75C10.75 13.884 10.7504 13.5644 10.7673 13.317C10.7837 13.0762 10.8132 12.959 10.8452 12.8817L10.1522 12.5948L9.45925 12.3079C9.33902 12.5983 9.29239 12.8978 9.27076 13.2149C9.24959 13.5252 9.25 13.9045 9.25 14.3602H10ZM10.1522 12.5948L10.8451 12.8819C10.972 12.5756 11.2154 12.3322 11.5217 12.2053L11.2346 11.5124L10.9475 10.8195C10.2738 11.0987 9.73843 11.634 9.45931 12.3078L10.1522 12.5948ZM11.2346 11.5124L11.5215 12.2054C11.5987 12.1734 11.716 12.1439 11.9567 12.1275C12.2042 12.1106 12.5238 12.1102 13 12.1102V11.3602V10.6102C12.5443 10.6102 12.165 10.6098 11.8546 10.631C11.5376 10.6526 11.2381 10.6993 10.9477 10.8195L11.2346 11.5124ZM13 11.3602V12.1102C13.4762 12.1102 13.7958 12.1106 14.0433 12.1275C14.284 12.1439 14.4013 12.1734 14.4785 12.2054L14.7654 11.5124L15.0523 10.8195C14.7619 10.6993 14.4624 10.6526 14.1454 10.631C13.835 10.6098 13.4557 10.6102 13 10.6102V11.3602ZM14.7654 11.5124L14.4783 12.2053C14.7846 12.3322 15.028 12.5756 15.1549 12.8819L15.8478 12.5948L16.5407 12.3078C16.2616 11.634 15.7262 11.0987 15.0525 10.8195L14.7654 11.5124ZM15.8478 12.5948L15.1548 12.8817C15.1868 12.959 15.2163 13.0762 15.2327 13.317C15.2496 13.5644 15.25 13.884 15.25 14.3602H16H16.75C16.75 13.9045 16.7504 13.5252 16.7292 13.2149C16.7076 12.8978 16.661 12.5983 16.5408 12.3079L15.8478 12.5948ZM16 14.3602H15.25C15.25 14.8364 15.2496 15.156 15.2327 15.4035C15.2163 15.6442 15.1868 15.7615 15.1548 15.8387L15.8478 16.1256L16.5408 16.4125C16.661 16.1222 16.7076 15.8227 16.7292 15.5056C16.7504 15.1952 16.75 14.8159 16.75 14.3602H16ZM15.8478 16.1256L15.1549 15.8386C15.028 16.1448 14.7846 16.3883 14.4783 16.5151L14.7654 17.208L15.0525 17.9009C15.7262 17.6218 16.2616 17.0864 16.5407 16.4127L15.8478 16.1256ZM14.7654 17.208L14.4785 16.5151C14.4013 16.5471 14.284 16.5765 14.0433 16.5929C13.7958 16.6098 13.4762 16.6102 13 16.6102V17.3602V18.1102C13.4557 18.1102 13.835 18.1106 14.1454 18.0895C14.4625 18.0678 14.7619 18.0212 15.0523 17.901L14.7654 17.208ZM13 17.3602V16.6102C12.5238 16.6102 12.2042 16.6098 11.9567 16.5929C11.716 16.5765 11.5987 16.5471 11.5215 16.5151L11.2346 17.208L10.9477 17.901C11.2381 18.0212 11.5375 18.0678 11.8546 18.0895C12.165 18.1106 12.5443 18.1102 13 18.1102V17.3602ZM11.2346 17.208L11.5217 16.5151C11.2154 16.3883 10.972 16.1448 10.8451 15.8386L10.1522 16.1256L9.45931 16.4127C9.73843 17.0864 10.2738 17.6218 10.9475 17.9009L11.2346 17.208ZM10.1522 16.1256L10.8452 15.8387C10.8132 15.7615 10.7837 15.6442 10.7673 15.4035C10.7504 15.156 10.75 14.8364 10.75 14.3602H10H9.25C9.25 14.8159 9.24959 15.1952 9.27076 15.5056C9.29239 15.8227 9.33902 16.1222 9.45925 16.4125L10.1522 16.1256Z" fill="#141B34"/>
          </svg>
          <span>More Filter</span>
        </button>
      </div>
    </div>
</div>
<span class="ms-5" style="font-size:14px;"><b>352,062</b> Natural Diamonds Found</span>

<div class="px-5 mt-5">
  <div id="product-container" class="row g-4">
    <?php $i = 0; ?>
    <?php foreach($products as $product): ?>
        <?php
          $is_position_end = false;
        
          if ($i % 3 == 2 || $i == 4 || $i == 5) {
            $is_position_end = true;
          }
        ?>
        <?php if ($i != 3 && $i != 4 && $i != 5): ?>
            <div class="col-md-4 p-4">
              <?php $this->load->view('diamond/partials/pendant_card', ['product' => $product, 'position_end' => $is_position_end]); ?>
            </div>
        <?php elseif ($i == 3): ?>
            <div class="row g-1">
                <!-- Left side large image -->
                <div class="col-lg-8 p-4">
                  <div class="product-main h-100 rounded-0">
                    <img src="<?= base_url() ?>assets_new_home/img/static-image.png" alt="Main Product" class="w-100 h-100">
                    <span class="badge bg-light text-dark mb-2 position-absolute top-0 mt-5 ms-4">Best Seller</span>
                    <div class="icons">
                      <button class="icon-button mt-2"><i class="bi bi-heart border border-1 border-muted rounded-circle p-2 bg-light"></i></button>
                      <br>
                      <button class="icon-button mt-4"><i class="bi bi-share border border-1 border-muted rounded-circle p-2 bg-light"></i></button>
                    </div>
                    <div class="product-info-overlay text-dark mb-5">
                      <p>Icebox - Jesus Of Nazareth Diamond Pendant 14k Solid Gold 22.25ctw</p>
                      <p>SKU: PND-8209</p>
                      <p class="mt-4"> $1,061.96 <span class="" style="font-size: 0.8rem;">Retail Price</span></p>
                    </div>
                  </div>
                </div>
            
                <div class="col-lg-4 d-flex flex-column gap-4 p-4">
        <?php elseif ($i == 4 || $i == 5): ?>
                  <?php $this->load->view('diamond/partials/pendant_card', ['product' => $product, 'position_end' => $is_position_end]); ?>
            <?php if ($i == 5): ?>
                  </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

    <?php $i++; ?>
    <?php endforeach; ?>
  </div>
  
  <center>
        <div>
            <button id="load-more-btn" class="btn btn-outline-secondary col-md-4 py-3 rounded-0 text-dark mt-5 mb-5">
                Show More
            </button>
        </div>
  </center>
</div>

<section style="background-color: #F7FBFE;" class="py-5">
  <div class="container">
    <div class="row align-items-center">
      <!-- Left Content -->
      <div class="col-lg-7">
        <h3 class="mb-3">LEGENDARY SERVICE, 30-DAY RETURNS & MORE</h3>
        <p class="text-muted mb-4" style="font-size: 1.1rem;">
          We're here <strong>24/7</strong> at your convenience with secure deliveries,
          <strong>30-day returns</strong> and our famous diamond price-match guarantee.
        </p>

        <!-- Virtual Appointment Button -->
        <div class="mb-3">
          <a href="#!" class="btn btn-outline-secondary w-100 py-3 d-flex align-items-center justify-content-center rounded-0">
            <svg width="20" height="23" viewBox="0 0 20 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M18.6476 19.1417L19.4683 19.5111L19.4683 19.511L18.6476 19.1417ZM16.6417 21.1476L17.011 21.9683L17.0111 21.9683L16.6417 21.1476ZM10 20.6C9.50294 20.6 9.1 21.0029 9.1 21.5C9.1 21.9971 9.50294 22.4 10 22.4V20.6ZM13 11.5H13.9C13.9 10.8925 14.3925 10.4 15 10.4V9.5V8.6C13.3983 8.6 12.1 9.89834 12.1 11.5H13ZM15 9.5V10.4C16.712 10.4 18.1 11.788 18.1 13.5H19H19.9C19.9 10.7938 17.7062 8.6 15 8.6V9.5ZM19 13.5H18.1C18.1 15.212 16.712 16.6 15 16.6V17.5V18.4C17.7062 18.4 19.9 16.2062 19.9 13.5H19ZM15 17.5V16.6C14.3925 16.6 13.9 16.1075 13.9 15.5H13H12.1C12.1 17.1017 13.3983 18.4 15 18.4V17.5ZM13 15.5H13.9V11.5H13H12.1V15.5H13ZM7 11.5H7.9C7.9 9.89834 6.60162 8.6 5 8.6V9.5V10.4C5.60752 10.4 6.1 10.8925 6.1 11.5H7ZM5 9.5V8.6C2.2938 8.6 0.1 10.7938 0.1 13.5H1H1.9C1.9 11.788 3.28792 10.4 5 10.4V9.5ZM1 13.5H0.1C0.1 16.2062 2.2938 18.4 5 18.4V17.5V16.6C3.28792 16.6 1.9 15.212 1.9 13.5H1ZM5 17.5V18.4C6.60162 18.4 7.9 17.1017 7.9 15.5H7H6.1C6.1 16.1075 5.60752 16.6 5 16.6V17.5ZM7 15.5H7.9V11.5H7H6.1V15.5H7ZM1 13.5H1.9V10.5H1H0.1V13.5H1ZM1 10.5H1.9C1.9 6.0265 5.5265 2.4 10 2.4V1.5V0.6C4.53238 0.6 0.1 5.03238 0.1 10.5H1ZM10 1.5V2.4C14.4735 2.4 18.1 6.02649 18.1 10.5H19H19.9C19.9 5.03239 15.4677 0.6 10 0.6V1.5ZM19 10.5H18.1V15.3462H19H19.9V10.5H19ZM19 15.3462H18.1C18.1 16.3636 18.0994 17.0781 18.0584 17.6375C18.018 18.1879 17.9419 18.5168 17.8269 18.7724L18.6476 19.1417L19.4683 19.511C19.7057 18.9835 19.8058 18.4188 19.8535 17.7693C19.9006 17.1288 19.9 16.3371 19.9 15.3462H19ZM18.6476 19.1417L17.8269 18.7723C17.516 19.463 16.963 20.016 16.2723 20.3269L16.6417 21.1476L17.0111 21.9683C18.1028 21.477 18.977 20.6028 19.4683 19.5111L18.6476 19.1417ZM16.6417 21.1476L16.2724 20.3269C16.0168 20.4419 15.6879 20.518 15.1375 20.5584C14.5781 20.5994 13.8636 20.6 12.8462 20.6V21.5V22.4C13.8371 22.4 14.6288 22.4006 15.2693 22.3535C15.9188 22.3058 16.4835 22.2057 17.011 21.9683L16.6417 21.1476ZM12.8462 21.5V20.6H10V21.5V22.4H12.8462V21.5Z" fill="#0C4C7F"/>
            </svg>
            <span class="ms-2 text-dark-blue">Book Virtual Appointment</span>
          </a>
        </div>

        <!-- CTA Buttons -->
        <div class="d-flex flex-wrap">
          <div class="w-50 pe-2">
              <a href="#!" class="btn btn-primary py-4 rounded-0 w-100">SHOP NATURAL DIAMONDS</a>
          </div>
          <div class="w-50 ps-2">
              <a href="#!" class="btn btn-brown py-4 text-white rounded-0 w-100" style="background-color: #9C6B5C;">SHOP LAB DIAMONDS</a>
          </div>
        </div>
      </div>

      <!-- Right Content -->
      <div class="col-lg-5 text-center mt-5 mt-lg-0 position-relative">
        <div class="d-flex justify-content-center align-items-center flex-wrap">
          <img src="<?= base_url() ?>assets_new_home/img/several-diamond-1.png" alt="Diamond 1" class="img-fluid me-2 mb-3">
          <img src="<?= base_url() ?>assets_new_home/img/several-diamond-2.png" alt="Diamond 2" class="img-fluid ms-2 mb-3 position-absolute" style="top: 37%; right: 22%;">
        </div>
      </div>
    </div>
  </div>
</section>

<?php $this->load->view('diamond/partials/filter_partial'); ?>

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
      
const subcategories = {
  pendant: [
    "Jesus Pendants",
    "Angel Pendants",
    "Hamsa Pendants",
    "Medallion",
    "Pendant Sets",
    "Pillow Pendants",
    "Cross Pendants",
    "Allah Pendants",
    "Signs & Symbols",
    "Praying Hands Pendant"
  ],
  emoji: ['Emoji'],
  necklace: ['Necklaces']
};

function updateSubcategoryUI(filter) {
  const label = document.getElementById('filter-label');
  const select = document.getElementById('subcategory-select');

  // Ubah label
  label.textContent = filter.toUpperCase() + ':';

  select.innerHTML = '';

  if (subcategories[filter]) {
    subcategories[filter].forEach(sub => {
      const option = document.createElement('option');
      option.textContent = sub;
      select.appendChild(option);
    });
  } else {

    const option = document.createElement('option');
    option.textContent = 'No options';
    select.appendChild(option);
  }
}
  
  
let offset = 0;
let isLoading = false;
let allDataLoaded = false;
let currentFilter = '';
let currentPriceOrder = 'expensive';
let currentSubcategory = '';
let clear_scroll_down = true;

function loadProducts(reset = false, customLimit = 12) {
    if (isLoading) return;

    isLoading = true;

    const params = new URLSearchParams();
    params.append('offset', offset);
    params.append('filter', currentFilter);
    params.append('price_order', currentPriceOrder);
    params.append('limit', customLimit);
    params.append('product_sub_category', currentSubcategory);

    fetch("<?= base_url('diamonds/load_more_products') ?>", {
        method: "POST",
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: params.toString()
    })
    .then(response => response.text())
    .then(html => {
        if (reset) {
            document.querySelector('.row.g-4').innerHTML = html;
            offset = 0;
            allDataLoaded = false;
        } else {
            document.querySelector('.row.g-4').insertAdjacentHTML('beforeend', html);
        }
        
        if (currentFilter === 'necklace') {
            document.querySelectorAll('.product-main img').forEach(img => {
                img.src = '<?= base_url() ?>assets_new_home/img/static-image-2.jpg?' + Date.now();
            });
        } else{
            document.querySelectorAll('.product-main img').forEach(img => {
                img.src = '<?= base_url() ?>assets_new_home/img/static-image.png?' + Date.now();
            });
        }

        bindProductCardHoverEvents();
        const itemCount = (html.match(/class="col-md-4|class="product-main/g) || []).length;


if (itemCount < customLimit || html.trim() === '' || clear_scroll_down == false) {
    allDataLoaded = true;
    document.getElementById('load-more-btn').style.display = 'none';
} else {
    allDataLoaded = false;
    document.getElementById('load-more-btn').style.display = 'inline-block';
}
        offset += customLimit;
        isLoading = false;
    });
}

document.getElementById('load-more-btn').addEventListener('click', () => {
    loadProducts(false);
});

window.addEventListener('scroll', function () {
    const container = document.getElementById('product-container');
    if (!container) return;

    const containerBottom = container.getBoundingClientRect().bottom;
    const windowHeight = window.innerHeight;

    if (containerBottom - 300 <= windowHeight && !isLoading && clear_scroll_down) {
        console.log('Scrolled near bottom of product container');
        loadProducts(false);
    }
});


const metalFilterMap = {
  necklace: ['silver', 'sterling_silver', 'gold', 'rose_gold', 'platinum', 'k_yellow', 'k_white', 'k_white'],
  pendant: ['silver', 'sterling_silver', 'gold'],
  emoji: ['silver', 'sterling_silver', 'gold'],
};

function updateMetalFilterOptions(currentFilter) {
    const allowedMetals = metalFilterMap[currentFilter] || [];

    document.querySelectorAll('.metal-item').forEach(el => {
        el.style.display = 'none';
    });

    allowedMetals.forEach(metal => {
        const selector = `.metal-item.${metal}`;
        document.querySelectorAll(selector).forEach(el => {
            el.style.display = 'inline-block';
        });
    });

    document.querySelectorAll('input[name="metal"]').forEach(input => {
        input.checked = false;
    });
}

const necklaceCategories = [
  'Gold Chains',
  'Diamond Chains',
  'Franco Diamond Chains',
  'Necklaces Landing Page',
  'Cuban Chains',
  'Tennis Chains',
  'Rosary Necklaces',
  'Ladies Designer Necklaces'
];
const defaultPendantHTML = document.getElementById('pendantTypeFilter').innerHTML;
const defaultPendantLabel = document.querySelector('label.form-label').textContent;

function updatePendantType(title, categories) {
  document.querySelector('label.form-label').textContent = title;

  const container = document.getElementById('pendantTypeFilter');

  container.innerHTML = '';

  categories.forEach(cat => {
    const id = 'cat_' + cat.toLowerCase().replace(/\s+/g, '_');
    const checkbox = `
      <div class="form-check form-check-custom my-2">
        <input class="form-check-input custom-p-2 category-filter" type="checkbox" id="${id}" data-type="subcategory" value="${cat}">
        <label class="form-check-label" for="${id}">${cat}</label>
      </div>
    `;
    container.insertAdjacentHTML('beforeend', checkbox);
  });
}

function restoreDefaultPendantType() {
  document.querySelector('label.form-label').textContent = defaultPendantLabel;
  document.getElementById('pendantTypeFilter').innerHTML = defaultPendantHTML;
}

document.querySelectorAll('.filter-item').forEach(item => {
    item.addEventListener('click', function () {
        document.querySelectorAll('.filter-item img').forEach(img => {
            img.classList.remove('collection-image-selected');
        });
        this.querySelector('img').classList.add('collection-image-selected');

        currentSubcategory = '';
        currentFilter = this.dataset.filter;
        clear_scroll_down = true;

        updateMetalFilterOptions(currentFilter);

        if (currentFilter === 'necklace') {
          updatePendantType('Necklace', necklaceCategories);
        } else {
          restoreDefaultPendantType();
        }

        updateSubcategoryUI(currentFilter);
        offset = 0;
        allDataLoaded = false;
        loadProducts(true);
    });
});

document.getElementById('subcategory-select').addEventListener('change', function () {
    currentSubcategory = this.value;
    offset = 0;
    allDataLoaded = false;
    loadProducts(true);
});

document.getElementById('price-filter').addEventListener('change', function () {
    currentPriceOrder = this.value;
    offset = 0;
    allDataLoaded = false;
    loadProducts(true);
});

loadProducts(true);
</script>