<?php
function getDiamondMarkerLeft($carat) {
    $map = [
        '0.25' => 5,
        '0.3'  => 9.8,
        '0.4'  => 14.5,
        '0.5'  => 19.5,
        '0.52' => 20,
        '0.56' => 20.71,
        '0.6'  => 22.5,
        '0.65' => 26,
        '0.7'  => 28.5,
        '0.75' => 33,
        '1.0'  => 58,
        '1.25' => 72,
        '1.5'  => 82,
        '1.75' => 91,
        '2.0'  => 100,
    ];

    $carats = array_keys($map);
    for ($i = 0; $i < count($carats) - 1; $i++) {
        $c1 = (float)$carats[$i];
        $c2 = (float)$carats[$i + 1];

        if ($carat >= $c1 && $carat <= $c2) {
            $p1 = $map[(string)$c1];
            $p2 = $map[(string)$c2];

            $left = $p1 + ($carat - $c1) / ($c2 - $c1) * ($p2 - $p1);
            return round($left, 2);
        }
    }

    return ($carat > 2.0) ? 100 : 0;
}

$raw_carat = trim($row_detail['carat']);
$carat_cleaned = (float)str_replace(',', '.', $raw_carat);

$diamondLeft = getDiamondMarkerLeft($carat_cleaned);

$cutLabels = [
    'EX' => 'Excellent',
    'VG' => 'Very Good',
    'GD' => 'Good',
    'FR' => 'Fair',
    'FACETED' => 'Fair'
];

// Normalisasi dan ubah ke label
$cutCode = strtoupper(trim($row_detail['cut'] ?? ''));
$row_detail['cut'] = $cutLabels[$cutCode] ?? $row_detail['cut'];

$colorScale = ['J', 'I', 'H', 'G', 'F', 'E', 'D'];
$currentColor = strtoupper($row_detail['color'] ?? 'J');

// Tentukan posisi tengah array (misal: 3 jika panjang 7)
$middleIndex = floor(count($colorScale) / 2);

// Cari posisi warna aktif saat ini
$currentIndex = array_search($currentColor, $colorScale);

// Geser array agar warna saat ini berada di tengah
$shift = $middleIndex - $currentIndex;

// Fungsi rotasi array kiri-kanan
function shift_array($array, $shift) {
    $count = count($array);
    $shift = $shift % $count;
    if ($shift > 0) {
        return array_merge(array_slice($array, -$shift), array_slice($array, 0, $count - $shift));
    } elseif ($shift < 0) {
        $shift = abs($shift);
        return array_merge(array_slice($array, $shift), array_slice($array, 0, $shift));
    }
    return $array;
}

$reorderedScale = shift_array($colorScale, $shift);

?>
    
    <style>
    .fs-15{
        font-size: 15px;
    }
    
    .fs-14{
        font-size: 14px;
    }
    
    .fs-12{
        font-size: 12px;
    }
    
    .accordion-button:not(.collapsed)::before{
        content: '' !important;
    }
    
    .accordion-button::before{
        content: '' !important;
    }
  
    .accordion-button:not(.collapsed) .toggle-icon {
      transform: rotate(180deg);
    }
    
    .quality-badge{
        color: #007C00;
        background: #50E5221F;
    }
    
    .testimonial-card{
        border: 1px solid #0C4C7F !important;
        border-radius: 0px !important;
    }
    
    .bg-dark-blue{
        background: #192F5D;
    }
    
    .text-dark-blue{
        color: #192F5D;
    }
    
    .diamond-img-design {
      background: #f8f9fa;
    }

    .diamond-img-wrapper {
      background: conic-gradient(
        from 180deg,
        #1589E500,
        #8BC4F21C,
        #C2E0F821,
        #FFFFFF00
      );
      border: 1px solid #0C4C7F;
      min-height: 400px;
    }
    
    .diamond-img-wrapper img:hover {
      transform: scale(1.02);
    }
    
    .zoom-controls button {
      width: 32px;
      height: 32px;
      font-size: 18px;
      padding: 0;
      line-height: 1;
    }
    
    .diamond-diagram-wrapper {
      background: conic-gradient(
        from 180deg,
        #1589E500,
        #8BC4F21C,
        #C2E0F821,
        #FFFFFF00
      );
      border: 1px solid #0C4C7F;
      min-height: 400px;
    }
    
  .diagram-overlay {
    position: relative;
    display: inline-block;
  }

  .diagram-overlay .line {
    position: absolute;
    background-color: #0C4C7F;
  }

  .line-horizontal {
    height: 1px;
    width: 45%;
  }

  .line-vertical {
    width: 1px;
    height: 26%;
  }

  .label {
    position: absolute;
    background: white;
    font-size: 12px;
    padding: 2px 6px;
    border-radius: 2px;
    border: 1px solid #ccc;
    white-space: nowrap;
  }
    
    .side-panel {
      background: #fff;
      border-radius: 10px;
      padding: 24px;
    }
    .diamond-title {
      font-size: 1.3rem;
      font-weight: 600;
    }
    .diamond-price {
      font-size: 1.5rem;
      color: #1a73e8;
      font-weight: 700;
    }
    .btn-primary {
      width: 100%;
      margin-bottom: 10px;
    }
    .diamond-params {
      font-size: 0.95rem;
      margin-bottom: 10px;
    }
    .diamond-params span {
      display: inline-block;
      min-width: 80px;
      font-weight: 500;
    }
    .tab-content {
      margin-top: 15px;
    }
    .nav-tabs .nav-link.active {
      font-weight: 600;
    }
    
    .custom-tabs .nav-link {
      border: none;
      color: #444;
      font-weight: 500;
      margin: 0 10px;
    }
    .custom-tabs .nav-link.active {
      border-bottom: 2px solid #1a73e8;
      color: #1a73e8;
      font-weight: 600;
      background: none;
    }
    .tab-content img {
      max-width: 100%;
      height: auto;
    }
    
  .measurement-box {
    position: relative;
    display: inline-block;
    border: 1px solid #ddd;
    padding: 10px;
    background-color: #fff;
  }
  .measurement-box img {
    max-width: 100%;
    height: auto;
    display: block;
  }

  /* Measurement text in top-left of image */
  .measurement-info {
    position: absolute;
    top: 5px;
    left: 8px;
    font-size: 12px;
    color: #000;
    font-weight: 500;
    background-color: #fff;
    padding: 2px 6px;
    border-radius: 3px;
  }

  /* Measurement lines */
  .line-length,
  .line-width {
    position: absolute;
    background-color: #0C4C7F;
  }

  .line-length {
    width: 2px;
    height: 175px;
    left: 25px;
    top: 50%;
    transform: translateY(-50%);
  }

  .line-width {
    height: 2px;
    width: 175px;
    bottom: 25px;
    left: 50%;
    transform: translateX(-50%);
  }

  .measurement-label {
    position: absolute;
    background-color: #fff;
    border: 1px solid #ccc;
    font-size: 12px;
    padding: 2px 6px;
    border-radius: 4px;
    font-weight: 500;
    text-align: center;
  }

  .length-label {
    left: 5px;
    top: 50%;
    transform: translateY(-50%);
  }

  .width-label {
    bottom: 6px;
    left: 50%;
    transform: translateX(-50%);
  }

  .text-dim-label {
    font-size: 11px;
    color: #888;
  }
  
  
.color-scale {
  border-top: 1px solid transparent;
  border-bottom: 1px solid transparent;
  padding-bottom: 6px;
}

.scale-item {
  flex: 1;
  text-align: center;
  font-size: 0.9rem;
  font-weight: 500;
  padding-bottom: 3px;
  color: #999;
  border-bottom: 2px solid transparent;
}

.scale-item.active {
  border-bottom: 2px solid #5daae0; /* soft blue */
  color: #000;
}

.scale-item.selected {
  font-weight: 600;
}

.color-label {
  font-size: 0.85rem;
}


    .comparison-table {
      border-collapse: collapse;
    }

    .comparison-table th,
    .comparison-table td {
      vertical-align: middle;
      text-align: center;
      padding: 20px 10px;
      border-bottom: 1px solid #dee2e6;
      color: #080908CF;
      font-size: 20px;
    }

    .comparison-table thead th {
      font-weight: 500;
      border-bottom: 2px solid #000;
      font-size: 20px;
    }

    .highlighted {
      background: #C7E6FF3D;
    }
    
    .highlighted-header {
      background: #0C4C7F;
      color: #fff;
    }

    .badge-premium {
      position: absolute;
      top: -10px;
      right: -10%;
      background-color: #A97361;
      color: white;
      font-size: 14px;
      border-radius: 12px;
    }

    .view-button:hover {
      background-color: #f0f0f0;
    }

    .cert-icon {
      height: 52px;
    }
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
        .carat-box {
      border: 1px solid #dee2e6;
      padding: 20px;
      border-radius: 8px;
      background-color: #fff;
    }

    .carat-header {
      font-weight: 500;
      font-size: 16px;
    }

    .learn-more {
      font-size: 14px;
      color: #007bff;
      text-decoration: none;
    }

    .carat-desc {
      font-size: 16px;
      color: #080908F7;
      font-weight: 400;
    }

    .carat-line {
      height: 1px;
      background-color: #ccc;
      margin-top: 15px;
      margin-bottom: 5px;
    }

  .your-diamond-container {
    position: relative;
    text-align: center;
    margin: 30px 0;
  }

  .your-diamond-label {
    font-size: 12px;
  }

  .diamond-line {
    display: flex;
    justify-content: space-between;
    position: relative;
    z-index: 1;
    margin: 20px auto;
    max-width: 100%;
    padding: 0 5%;
  }

  .diamond-line span {
    flex: 1;
    height: 2px;
    background-color: #144C76;
    margin: 0 4px;
    max-width: 9%;
  }

  .diamond-marker {
    position: absolute;
    transform: translateX(-50%);
    background: white;
    color: #144C76;
    border-radius: 12px;
    padding: 6px 10px;
    font-weight: bold;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    z-index: 2;
    border-top: 6px solid #144C76;
    font-size: 14px;
    line-height: 1.2;
    top: 30px;
  }

  .diamond-container {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    text-align: center;
    gap: 0px;
    width: 100%;
    max-width: 100%;
    padding: 10px 0;
  }

  .diamond-step {
    flex: 1;
  }

  .diamond-step img {
    display: block;
    margin: 0 auto 6px auto;
    max-width: 100%;
    height: auto;
    transform-origin: bottom center;
  }

  .diamond-label {
    font-size: 0.85rem;
    color: #666;
  }
  
  
  
  
  
  
.letter-group {
  display: flex;
  gap: 10px;
  justify-content: center;
}

.letter {
  position: relative;
  font-size: 16px;
  color: #333;
  padding-bottom: 5px;
}

.letter-label {
  font-size: 10px;
}

.letter::after {
  content: "";
  display: block;
  height: 2px;
  width: 40px;
  background-color: #ccc; /* default abu-abu */
  margin: 4px auto 0;
}

.letter.active-letter::after {
  background-color: #0056b3; /* biru hanya untuk huruf aktif */
}

.diamond-color-label{
    font-size: 10px;
}
    
    
  </style>
  <form name="form1" id="form1" method="post" action="<?php echo htmlspecialchars(SITE_URL.'jewelleries/addtoshoppingcart'); ?>">
    <input type="hidden" name="price" value="<?php echo intval(number_format($row_detail['price'],0,'.',''))?>,normal">
	<input type="hidden" name="item_rsize" id="item_rsize" value="<?php echo $row_detail['Meas']; ?>">
	<input type="hidden" name="txt_rstyle" id="txt_rstyle" value="<?php echo $row_detail['Make']; ?>">
	<input type="hidden" name="3ez_price" value="<?= isset($ez3)?intval(number_format($ez3,0,'.','')):''; ?>">
	<input type="hidden" name="5ez_price" value="<?= isset($ez5)?intval(number_format($ez5,0,'.','')):''; ?>">
	<input type="hidden" name="main_price" value="<?php echo intval(number_format($row_detail['price'],0,'.','')); ?>">
	<input type="hidden" name="vender" value="unique">
	<input type="hidden" name="url" value="<?php echo $row_detail['image'] ?>">
	<input type="hidden" name="prodname" value="<?php echo $row_detail['owner'] ?>">
	<input type="hidden" name="prid" value="<?php echo $row_detail['id'];?>">
	<input type="hidden" name="item_type" value="diamond" />
	<input type="hidden" name="txt_addoption" value="addjewelry" />
	<input type="hidden" name="vendors_name" value="<?php echo $row_detail['supplier'] ?>, <?php if($row_detail['State'] != ''){ echo $row_detail['State'].', '; } ?> <?php echo $row_detail['Country'] ?>" />
	<input type="hidden" name="vendor_number" value="<?php echo $row_detail['Phone'] ?>" />
	<input type="hidden" name="table_name" value="dev_natural_diamonds" />
	<input type="hidden" name="item_title" value="<?php echo _nf($row_detail['carat'], 2) . '-Carat ' .$row_detail['shape']. ' Diamond' ?>" />
	<input type="hidden" name="item_url" value="<?php echo $actual_link = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>" />
	<input type="hidden" name="product_type" value="Diamonds" />
  </form>
  
  <div class="container-fluid py-4 diamond-img-design">
    <div class="row">
      <div class="col-lg-7 mb-5">
        <!--<center>-->
        <!--  <div id="quality-score-img" class="overflow-hidden p-0 col-md-10 ms-5 h-100">-->
        <!--    <div class="bg-white">-->
        <!--      <img src="<?= base_url() ?>assets_new_home/img/qual.png" alt="Diamond Square"-->
        <!--      class="img-fluid w-100"-->
        <!--      style="transition: transform 0.3s ease;" />-->
        <!--    </div>-->
        <!--  </div>-->
        <!--</center>-->
          
        <center>
          <div id="gia-certificate" class="overflow-hidden p-0 col-md-10 ms-5 mt-5 pt-5 h-100">
            <div class="col-md-12 row mt-3 mb-3">
                <span class="col-md-6 text-start">
                    <img src="<?= base_url() ?>assets_new_home/img/gia-emblem.png" style="width:32px; height:32px;">
                    Certified by <strong>GIA</strong>
                </span>
                <span class="col-md-6 text-end">
                    <a href="<?= $row_detail['certificate_link'] ?>" class="text-decoration-none" target="_blank">Download Certificate</a>
                    <svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5 5C5 5 7.1958 2.28386 8.4044 1.23889C8.5987 1.0709 8.8169 0.991517 9.0337 1.00072C9.2282 1.00897 9.4215 1.08844 9.5958 1.23912C10.8041 2.28428 13 5 13 5M9.0337 2V13M5 9C3.59987 9 2.8998 9 2.36502 9.2725C1.89462 9.5122 1.51217 9.8946 1.27248 10.365C1 10.8998 1 11.5999 1 13V14C1 16.357 1 17.5355 1.73223 18.2678C2.46447 19 3.64298 19 6 19H12C14.357 19 15.5355 19 16.2678 18.2678C17 17.5355 17 16.357 17 14V13C17 11.5999 17 10.8998 16.7275 10.365C16.4878 9.8946 16.1054 9.5122 15.635 9.2725C15.1002 9 14.4001 9 13 9" stroke="#080908" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
            <div class="bg-white py-5 px-3">
              <iframe 
                  src="https://www.gia.edu/report-check?locale=en_US&reportno=<?= $row_detail['certificate_no'] ?>" 
                  width="100%" 
                  height="600" 
                  style="border: none;" 
                  loading="lazy" 
                  allowfullscreen>
              </iframe>
            </div>
          </div>
        </center>
        
<center>
  <div id="main-diamond-wrapper" class="diamond-img-wrapper d-flex flex-column align-items-center mb-4 position-relative rounded-0 shadow-sm overflow-hidden p-0 col-md-10 ms-5 mt-2 h-50">

    <!-- Zoom Controls -->
    <div class="zoom-controls position-absolute start-0 translate-middle-y ps-2 d-flex flex-column align-items-center" style="top:15%;">
      <button class="btn btn-sm btn-light border mb-2" title="Zoom">
        <i class="bi bi-search"></i>
      </button>
      <button class="btn btn-sm btn-light border mb-1">+</button>
      <div class="zoom-bar my-1 bg-secondary" style="width: 2px; height: 40px; opacity: 0.4;"></div>
      <button class="btn btn-sm btn-light border">−</button>
    </div>

    <!-- 360 Button -->
    <div class="position-absolute top-0 end-0 p-2">
      <button class="btn btn-sm btn-light border rounded-circle shadow-sm">360°</button>
    </div>

    <!-- Carousel -->
    <div id="diamondCarousel" class="carousel slide w-100 d-flex justify-content-center" data-bs-ride="carousel">
      <div class="carousel-inner text-center">

        <!-- Slide 1: Actual Image -->
        <div class="carousel-item active">
          <div class="mb-2 display-5 text-uppercase" style="margin-top: 4rem;">Actual</div>
          <img
            src="<?= $row_detail['image'] ?>"
            class="img-fluid"
            style="max-height: 500px; min-width: 500px; max-width: 700px; transition: transform 0.3s ease;"
            onerror="this.onerror=null; this.src='<?= base_url('images/shapes_images/' . strtolower($row_detail['shape']) . '.jpg') ?>';"
            alt="Diamond Image"
          />
        </div>

        <!-- Slide 2: Sample Image -->
        <div class="carousel-item">
          <div class="mb-2 display-5 text-uppercase" style="margin-top: 4rem;">Sample</div>
          <img
            src="<?= base_url('images/shapes_images/' . strtolower($row_detail['shape']) . '.jpg') ?>"
            class="img-fluid"
            style="max-height: 500px; min-width: 500px; max-width: 700px; transition: transform 0.3s ease;"
            alt="Shape Image"
          />
        </div>
      </div>

      <!-- Carousel Indicators (Dots) -->
      <div class="carousel-indicators mt-3">
        <button type="button" data-bs-target="#diamondCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Actual"></button>
        <button type="button" data-bs-target="#diamondCarousel" data-bs-slide-to="1" aria-label="Sample"></button>
      </div>
    </div>

  </div>
</center>
      
        <center>
          <div id="diamond-diagram-wrapper" class="diamond-diagram-wrapper d-flex justify-content-center align-items-center mb-4 shadow-sm overflow-hidden p-0 col-md-10 ms-5 h-50">
        
            <div class="diagram-overlay">
              <img src="<?= base_url() ?>assets_new_home/img/diamond-design-<?= strtolower($row_detail['shape']) ?>.png" alt="Diamond Diagram"
                class="img-fluid" style="max-height: 640px; min-width: 640px;" />
        
              <!-- TABLE -->
              <div class="line line-horizontal" style="top: 18%; left: 50%; transform: translateX(-50%);"></div>
              <div class="label" style="top: 17%; left: 50%; transform: translateX(-50%);">TABLE: <?= $row_detail['table_per'] ?>%</div>
        
              <!-- DEPTH -->
              <div class="line line-vertical" style="top: 34%; right: 21%;"></div>
              <div class="label" style="top: 60%; right: 13%;">DEPTH: <?= !empty($row_detail['depth']) ? $row_detail['depth'] . '%' : 'N/A' ?></div>
        
              <!-- RATIO -->
              <?php if (strtolower($row_detail['shape']) == 'round') { ?>
                <div class="label" style="top: 44%; left: 50%; transform: translateX(-50%);">RATIO: <?= !empty($row_detail['ratio']) ? $row_detail['ratio'] : '1.0' ?></div>
              <?php } ?>
              <!-- GIRDLE -->
              <div class="line line-vertical" style="top: 37%; left: 12%;"></div>
              <div class="label" style="top: 63%; left: 0%;">GIRDLE: <?= !empty($row_detail['girdle']) ? $row_detail['girdle'] : 'N/A' ?></div>
        
              <!-- CULET -->
              <div class="label" style="bottom: 20%; left: 50%; transform: translateX(-50%);">CULETS: <?= !empty($row_detail['culet']) ? $row_detail['culet'] : 'None' ?></div>
            </div>
        
          </div>
        </center>
      </div>
      <div class="col-lg-5 pe-0 me-0">
          <div class="side-panel rounded-0">
                <div class="container mt-4">
                  <!-- Top row -->
                  <div class="d-flex justify-content-between align-items-start mb-3">
                    <a href="#" class="text-decoration-none text-dark">< Back To Diamonds</a>
                    <div class="text-start">
                      <div class="small"><span class="fw-bold">SKU:</span> <span class="text-muted"><?= !empty($row_detail['SerialNumber']) ? $row_detail['SerialNumber'] : substr($row_detail['certificate_no'], 0, 6) ?></span></div>
                      <span class="badge bg-dark-blue me-4"><?= $current_table ?></span>
                    </div>
                  </div>

                  <div class="text-center mb-3 lh-lg">
                    <span style="font-weight: 400; font-size: 32px;"><?= $row_detail['lab'] . ' ' . $row_detail['carat'] . " Carat " . $row_detail['shape'] . ' ' . "Cut Diamond" ?></span>
                    <div style="font-weight: 400; font-size: 28px;">$<?= number_format(round($row_detail['total_price'])) ?></div>
                  </div>

                  <div class="d-flex justify-content-between text-muted small">
                    <div>Cut: <span class="fw-semibold text-dark"><?= $row_detail['cut'] ?></span></div>
                    <div class="text-center w-75">Clarity: <span class="fw-semibold text-dark"><?= $row_detail['clarity'] ?></span></div>
                    <div class="text-end">Color: <span class="fw-semibold text-dark"><?= !empty($row_detail['color']) ? $row_detail['color'] : 'J' ?></span></div>
                  </div>
                </div>
              <hr>

              <ul class="nav nav-tabs justify-content-center custom-tabs mb-4" id="diamondTabs" role="tablist">
                <li class="nav-item me-5" role="presentation">
                  <button class="nav-link active" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs" type="button" role="tab">Specs</button>
                </li>
                <li class="nav-item me-5" role="presentation">
                  <button class="nav-link" id="certificate-tab" data-bs-toggle="tab" data-bs-target="#certificate" type="button" role="tab">Certificate</button>
                </li>
                <li class="nav-item me-5" role="presentation">
                  <button class="nav-link" id="culet-tab" data-bs-toggle="tab" data-bs-target="#culet" type="button" role="tab">Guarantee</button>
                </li>
                <!--<li class="nav-item" role="presentation">-->
                <!--  <button class="nav-link" id="quality-tab" data-bs-toggle="tab" data-bs-target="#quality" type="button" role="tab">Quality Score ( <?= $quality_score ?> )</button>-->
                <!--</li>-->
              </ul>
            
              <div class="tab-content" id="diamondTabContent">
                <!-- Specs Tab -->
                <div class="tab-pane fade show active" id="specs" role="tabpanel">
                  <div class="row g-3">
                    <div class="col-md-6">
                      <div class="measurement-box">
                        <div class="measurement-info">
                          <span style="font-size:14px;">MESUREMENTS:</span>
                          <br>
                          <span class="text-muted" style="font-size:14px;"><?= $row_detail['length'] ?? '4.68' ?> x <?= $row_detail['width'] ?? '4.68' ?> x <?= $row_detail['depth_mm'] ?? '3.49' ?> mm</span>
                        </div>
                    
                        <img src="<?= base_url() ?>assets_new_home/img/<?= strtolower($row_detail['shape']) ?>-shape.png" alt="Measurements" class="img-fluid mt-3" />

                        <div class="line-length"></div>
                        <div class="line-width"></div>

                        <div class="measurement-label length-label">
                          <?= $row_detail['length'] ?? '4.68' ?><br><span class="text-dim-label">Length</span>
                        </div>
                        <div class="measurement-label width-label">
                          <?= $row_detail['width'] ?? '4.68' ?><br><span class="text-dim-label">Width</span>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6 border border-1 p-3 rounded-0 shadow-sm">
                      <!-- COLOR TITLE -->
                      <div class="fw-medium small text-uppercase text-muted">Color</div>
                      <div class="fs-6 fw-semibold mb-2"><?= $row_detail['color'] ?? 'J' ?></div>
                    
                      <!-- IMAGE -->
                      <div class="text-center mb-3">
                        <img 
                          src="<?= $row_detail['image'] ?>"
                          alt="Diamond View"
                          class="img-fluid rounded shadow-sm"
                          style="max-height: 130px;"
                          onerror="this.onerror=null; this.src='<?= base_url('images/shapes_images/' . strtolower($row_detail['shape']) . '.jpg') ?>';" />
                      </div>
                    
                      <!-- COLOR SCALE BAR -->
                      <div class="color-scale-wrapper text-center position-relative mt-5">
                          <div class="d-flex justify-content-between text-muted color-scale">
                            <?php foreach ($reorderedScale as $color): ?>
                              <span class="scale-item 
                                <?= ($color === $currentColor) ? 'active selected' : ((array_search($color, $colorScale) < array_search($currentColor, $colorScale)) ? '' : '') ?>">
                                <?= $color ?>
                              </span>
                            <?php endforeach; ?>
                          </div>
                      
                        <!-- COLOR LABEL (centered below) -->
                        <div class="color-label text-muted mt-1 d-flex justify-content-center align-items-center">
                          <span>Near Colorless</span>
                          <i class="bi bi-info-circle ms-1"></i>
                        </div>
                      </div>
                    </div>
                  </div>
            
                  <div class="row text-center mt-4">
                    <div class="<?= (strtolower($row_detail['shape']) != 'round') ? 'col-6' : 'col-4' ?> mb-3">
                      <div class="border p-2 text-center">
                        <div class="fw-medium small">TABLE</div>
                        <div class="text-muted small"><?= $row_detail['table_per'] ?>%</div>
                        <?php if (strtolower($row_detail['shape']) == 'round') { ?>
                            <img src="<?= base_url() ?>assets_new_home/img/diamond-design-table.JPG" class="img-fluid mb-1" alt="TABLE">
                        <?php } else { ?>
                            <img src="<?= base_url() ?>assets_new_home/img/diamond-design-<?= strtolower($row_detail['shape']) ?>.png" class="img-fluid mb-1" alt="TABLE" style="max-width: 80px;">
                        <?php } ?>
                      </div>
                    </div>

                    <div class="<?= (strtolower($row_detail['shape']) != 'round') ? 'col-6' : 'col-4' ?> mb-3">
                      <div class="border rounded text-center p-2">
                        <div class="fw-medium small">DEPTH</div>
                        <div class="text-muted small"><?= !empty($row_detail['depth']) ? $row_detail['depth'] . '%' : 'N/A' ?></div>
                        <?php if (strtolower($row_detail['shape']) == 'round') { ?>
                            <img src="<?= base_url() ?>assets_new_home/img/diamond-design-depth.JPG" class="img-fluid mb-1" alt="DEPTH">
                        <?php } else { ?>
                            <img src="<?= base_url() ?>assets_new_home/img/diamond-design-<?= strtolower($row_detail['shape']) ?>.png" class="img-fluid mb-1" alt="TABLE" style="max-width: 80px;">
                        <?php } ?>
                      </div>
                    </div>
                    
                    <?php if (strtolower($row_detail['shape']) == 'round') { ?>
                        <div class="col-4 mb-3">
                          <div class="border rounded text-center p-2">
                            <div class="fw-medium small">RATIO</div>
                            <div class="text-muted small"><?= !empty($row_detail['ratio']) ? $row_detail['ratio'] : '1.0' ?></div>
                            <img src="<?= base_url() ?>assets_new_home/img/diamond-design-ratio-<?= strtolower($row_detail['shape']) ?>.png" class="img-fluid mb-1" alt="RATIO" style="max-width: 80px;">
                          </div>
                        </div>
                    <?php } ?>
                    
                    <div class="col-4 mb-3">
                      <div class="border rounded text-center p-2">
                        <div class="fw-medium small">GIRDLE</div>
                        <div class="text-muted small"><?= !empty($row_detail['girdle']) ? $row_detail['girdle'] : 'N/A' ?></div>
                        <?php if (strtolower($row_detail['shape']) == 'round') { ?>
                            <img src="<?= base_url() ?>assets_new_home/img/diamond-design-girdle.JPG" class="img-fluid mb-1" alt="GIRDLE">
                        <?php } else { ?>
                            <img src="<?= base_url() ?>assets_new_home/img/diamond-design-<?= strtolower($row_detail['shape']) ?>.png" class="img-fluid mb-1" alt="TABLE" style="max-width: 80px;">
                        <?php } ?>
                      </div>
                    </div>
                    
                    <div class="col-4 mb-3">
                      <div class="border rounded text-center p-2">
                        <div class="fw-medium small">CULET</div>
                        <div class="text-muted small"><?= !empty($row_detail['culet']) ? $row_detail['culet'] : 'None' ?></div>
                        <?php if (strtolower($row_detail['shape']) == 'round') { ?>
                            <img src="<?= base_url() ?>assets_new_home/img/diamond-design-culet.JPG" class="img-fluid mb-1" alt="CULET">
                        <?php } else { ?>
                            <img src="<?= base_url() ?>assets_new_home/img/diamond-design-<?= strtolower($row_detail['shape']) ?>.png" class="img-fluid mb-1" alt="TABLE" style="max-width: 80px;">
                        <?php } ?>
                      </div>
                    </div>
                    
                    <div class="col-4 mb-3">
                      <div class="border rounded text-center p-2">
                        <div class="fw-medium small">CLARITY</div>
                        <div class="text-muted small"><?= !empty($row_detail['clarity']) ? $row_detail['clarity'] : 'N/A' ?></div>
                        <?php if (strtolower($row_detail['shape']) == 'round') { ?>
                            <img src="<?= base_url() ?>assets_new_home/img/diamond-design-clarity.JPG" class="img-fluid mb-1" alt="CLARITY">
                        <?php } else { ?>
                            <img src="<?= base_url() ?>assets_new_home/img/diamond-design-<?= strtolower($row_detail['shape']) ?>.png" class="img-fluid mb-1" alt="TABLE" style="max-width: 80px;">
                        <?php } ?>
                      </div>
                    </div>
                  </div>
                  
                    <div class="container mt-4">
                      <div class="text-center mb-3">
                        <button class="btn btn-primary bg-dark-blue w-100 py-3 rounded-0" onclick="submitPostForm('form1')">
                          Select This Diamond
                        </button>
                      </div>
                    
                      <!-- Consult an Expert -->
                      <div class="text-center mb-3">
                        <button class="btn btn-outline-secondary w-100 py-3 rounded-0 text-dark">
                          <i class="bi bi-calendar-event me-2"></i>Consult an Expert
                        </button>
                      </div>
                    
                      <!-- Email & Phone Row -->
                      <div class="row text-center mb-3">
                        <div class="col-6">
                          <button class="btn btn-light w-100 border rounded-0"><i class="bi bi-envelope me-2"></i>Email Us</button>
                        </div>
                        <div class="col-6">
                          <button class="btn btn-light w-100 border rounded-0"><i class="bi bi-telephone me-2"></i>+1 404 442 4876</button>
                        </div>
                      </div>
                    
                      <!-- Shipping Notice -->
                      <div class="small mb-3">
                        <svg width="19" height="23" viewBox="0 0 19 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13 1.5V5.5M5 1.5V5.5M0 9.5H18M6 16C6 16 7.5 16.5 8 18C8 18 10.1765 14 13 13M10 3.5H8C4.22876 3.5 2.34315 3.5 1.17157 4.67157C-1.19209e-07 5.84315 0 7.72876 0 11.5V13.5C0 17.2712 -1.19209e-07 19.1569 1.17157 20.3284C2.34315 21.5 4.22876 21.5 8 21.5H10C13.7712 21.5 15.6569 21.5 16.8284 20.3284C18 19.1569 18 17.2712 18 13.5V11.5C18 7.72876 18 5.84315 16.8284 4.67157C15.6569 3.5 13.7712 3.5 10 3.5Z" stroke="#104F81" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span class="ms-1" style="color:#0C4C7F;">Free insured shipping by Monday, May 5 if you order in the next 13 hours.</span>
                        <a href="#" class="text-decoration-none">Need it sooner?</a>
                      </div>
                    
                      <!-- Benefit Icons -->
                    <div class="d-flex justify-content-center text-center text-dark small mb-3 pt-3">
                      <div class="px-3">
                        <i class="bi bi-shield-check fs-4 d-block mb-1"></i>
                        <div>Lifetime warranty &<br>Guarantee</div>
                      </div>
                      <div class="px-3 border-start">
                        <i class="bi bi-patch-check fs-4 d-block mb-1"></i>
                        <div>Authenticity<br>inspection</div>
                      </div>
                      <div class="px-3 border-start">
                        <i class="bi bi-arrow-counterclockwise fs-4 d-block mb-1"></i>
                        <div>30 days<br>Returns</div>
                      </div>
                      <div class="px-3 border-start">
                        <i class="bi bi-box-seam fs-4 d-block mb-1"></i>
                        <div>Free Insured<br>Shipping</div>
                      </div>
                      <div class="px-3 border-start">
                        <i class="bi bi-globe2 fs-4 d-block mb-1"></i>
                        <div>Carbon<br>Emission</div>
                      </div>
                    </div>
                    
                      <!-- Guarantee Text -->
                      <div class="small border-bottom pb-2 mt-5">
                        <span class="ms-2">100% money back guarantee</span>
                      </div>
                      
                      <div class="small border-bottom pb-2 mt-5">
                        <span class="ms-2">Free 30-day returns and resizing</span>
                      </div>
                    </div>
                </div>
                
                    
            
                <!-- Certificate Tab -->
                <div class="tab-pane fade" id="certificate" role="tabpanel">
                  <div class="row">
                    <!-- Info Table -->
                    <div class="col-md-12 border border-1 py-3">
                      <p class="text-muted mb-4" style="font-size: 14px;">
                        This is the report which documents the specific characteristics of a diamond, issued by <br>
                        the GIA, which is among the most respected organizations in the diamond industry.
                      </p>
                      <div class="row">
                        <div class="col-md-12 mb-4 row">
                          <span class="col-md-6 text-start"><strong>STOCK NUMBER:</strong></span> 
                          <span class="col-md-6 text-end"><?= !empty($row_detail['stock_id']) ? $row_detail['stock_id'] : $row_detail['SerialNumber'] ?></span>
                        </div>

                        <div class="col-md-12 mb-4 row">
                          <span class="col-md-6 text-start"><strong>GIA REPORT NUMBER:</strong></span> 
                          <span class="col-md-6 text-end"><?= $row_detail['certificate_no'] ?></span>
                        </div>

                        <div class="col-md-12 mb-4 row">
                          <span class="col-md-6 text-start"><strong>SHAPE:</strong></span>
                          <span class="col-md-6 text-end"><?= !empty($row_detail['shape']) ? $row_detail['shape'] : 'N/A' ?></span>
                        </div>

                        <div class="col-md-12 mb-4 row">
                          <span class="col-md-6 text-start"><strong>CUT:</strong></span>
                          <span class="col-md-6 text-end"><?= !empty($row_detail['cut']) ? $row_detail['cut'] : $row_detail['polish'] ?></span>
                        </div>

                        <div class="col-md-12 mb-4 row">
                          <span class="col-md-6 text-start"><strong>COLOR:</strong> </span>
                          <span class="col-md-6 text-end"><?= !empty($row_detail['color']) ? $row_detail['color'] : $row_detail['fancy_color'] ?></span>
                        </div>

                        <div class="col-md-12 mb-4 row">
                          <span class="col-md-6 text-start"><strong>CARAT WEIGHT:</strong></span>
                          <span class="col-md-6 text-end"><?= $row_detail['carat'] ?? '1.00' ?></span>
                        </div>

                        <div class="col-md-12 mb-4 row">
                          <span class="col-md-6 text-start"><strong>GIRDLE:</strong> </span>
                          <span class="col-md-6 text-end"><?= !empty($row_detail['girdle']) ? $row_detail['girdle'] : '-' ?> To Very Thick</span>
                        </div>

                        <div class="col-md-12 mb-4 row">
                          <span class="col-md-6 text-start"><strong>DEPTH:</strong></span>
                          <span class="col-md-6 text-end"><?= !empty($row_detail['depth_per']) ? round($row_detail['depth']) : '-' ?>%</span>
                        </div>

                        <div class="col-md-12 mb-4 row">
                          <span class="col-md-6 text-start"><strong>CLARITY:</strong> </span>
                          <span class="col-md-6 text-end"><?= $row_detail['clarity'] ?></span>
                        </div>

                      </div>
                    </div>
                   </div>
                   <div class="container mt-4">
                      <div class="text-center mb-3">
                        <button class="btn btn-primary bg-dark-blue w-100 py-3 rounded-0" onclick="submitPostForm('form1')">
                          Select This Diamond
                        </button>
                      </div>
                    
                      <!-- Consult an Expert -->
                      <div class="text-center mb-3">
                        <button class="btn btn-outline-secondary w-100 py-3 rounded-0 text-dark">
                          <i class="bi bi-calendar-event me-2"></i>Consult an Expert
                        </button>
                      </div>
                    </div>
                </div>
            
                <!-- Culet Tab -->
                <div class="tab-pane fade" id="culet" role="tabpanel">
                  <div class="container py-4">
                    
                    <!-- Item 1 -->
                    <div class="d-flex mb-5 lh-base">
                      <div class="me-3">
                        <svg width="22" height="18" viewBox="0 0 22 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M14.0001 14.6366C14.0001 14.6366 14.2336 16.2506 15.7336 16.8262C17.2336 17.4018 18.5001 16.3634 18.5001 16.3634C18.5001 16.3634 18.2666 14.7494 16.7666 14.1738C15.2666 13.5982 14.0001 14.6366 14.0001 14.6366ZM14.0001 14.6366C15.4052 13.4358 17.0007 11.0564 17.0007 8.7273C17.0007 7.7628 16.8458 6.84221 16.5645 6M8.00012 14.6366C8.00012 14.6366 7.76663 16.2506 6.26663 16.8262C4.76663 17.4018 3.50012 16.3634 3.50012 16.3634C3.50012 16.3634 3.73361 14.7494 5.23361 14.1738C6.73361 13.5982 8.00012 14.6366 8.00012 14.6366ZM8.00012 14.6366C6.59501 13.4358 5.00012 11.0564 5.00012 8.7273C5.00012 7.7628 5.155 6.84221 5.43626 6M10.0001 7L11.0001 6.5V11.5M12.0001 11.5H10.0001M17.5202 3.22967C17.8121 4.89634 16.5004 6 16.5004 6C16.5004 6 14.8969 5.437 14.605 3.77033C14.3131 2.10366 15.6248 1 15.6248 1C15.6248 1 17.2283 1.56301 17.5202 3.22967ZM19.9271 10.5887C18.5822 11.7178 16.9369 11.0892 16.9369 11.0892C16.9369 11.0892 16.6366 9.3314 17.9815 8.2023C19.3263 7.0732 20.9716 7.7019 20.9716 7.7019C20.9716 7.7019 21.2719 9.4596 19.9271 10.5887ZM4.47999 3.22967C4.18811 4.89634 5.4998 6 5.4998 6C5.4998 6 7.10337 5.437 7.39525 3.77033C7.68713 2.10366 6.37544 1 6.37544 1C6.37544 1 4.77187 1.56301 4.47999 3.22967ZM2.07316 10.5887C3.41804 11.7178 5.06328 11.0892 5.06328 11.0892C5.06328 11.0892 5.36364 9.3314 4.01876 8.2023C2.67387 7.0732 1.02863 7.7019 1.02863 7.7019C1.02863 7.7019 0.728281 9.4596 2.07316 10.5887Z" stroke="#0C4C7F" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                      </div>
                      <div>
                        <span class="mb-1 fw-bold" style="font-size: 14px;">Diamond Bayou Certifies</span>
                        <p class="text-muted mb-0 mt-2">
                          Traditional diamond labs like GIA and IGI rely on visual grading, leading to inconsistent and subjective results — and they don't guarantee their grades. We do things differently.
                        </p>
                      </div>
                    </div>
                
                    <!-- Item 2 -->
                    <div class="d-flex mb-5 lh-base">
                      <div class="me-3">
                        <svg width="17" height="22" viewBox="0 0 17 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4.51562 1H12.4751M2.0332 10.1481C2.0332 10.1481 5.0332 9.22223 7.53322 11.9997M15.0332 10.611C15.0332 10.611 14.4216 11.5902 13.5332 11.9999M6.53322 17.0019L6.54192 16.9995M10.5332 13.0019L10.5419 12.9995M6.02693 1.21289V5.25549C6.02693 5.91745 5.67519 6.48823 5.09404 6.79968C2.10885 8.39949 -0.695049 12.932 2.24609 17.5773C2.9044 18.7168 5.07684 20.9959 8.50012 20.9959C11.9233 20.9959 14.0957 18.7168 14.754 17.5773C17.6952 12.932 14.8913 8.39949 11.9061 6.79968C11.3249 6.48823 10.9725 5.91745 10.9725 5.25549V1.26167" stroke="#0C4C7F" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                      </div>
                      <div>
                        <span class="mb-1 fw-bold" style="font-size: 14px;">Graded with Scientific Precision</span>
                        <p class="text-muted mb-0 mt-2">
                          Using advanced technology and data-driven accuracy, we grade each diamond on the 4Cs with unmatched consistency, all aligned with the GIA scale. Our process is so precise, we stand behind it with full warranties and guarantees.
                        </p>
                      </div>
                    </div>
                
                    <!-- Item 3 -->
                    <div class="d-flex mb-5 lh-base">
                      <div class="me-3">
                        <svg width="20" height="22" viewBox="0 0 20 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 13H10.009M5 21H15M1.51819 9.3058C1.13013 8.23176 0.936097 7.69476 1.01884 7.35065C1.10933 6.97427 1.377 6.68084 1.71913 6.58296C2.03193 6.49346 2.51853 6.70973 3.49173 7.14227C4.35253 7.52486 4.78293 7.71615 5.18732 7.70551C5.63257 7.69379 6.06088 7.51524 6.4016 7.19931C6.71105 6.91237 6.91861 6.45513 7.33373 5.54064L8.2486 3.52525C9.0128 1.84175 9.3949 1 10 1C10.6051 1 10.9872 1.84175 11.7514 3.52525L12.6663 5.54064C13.0814 6.45513 13.289 6.91237 13.5984 7.19931C13.9391 7.51524 14.3674 7.69379 14.8127 7.70551C15.2171 7.71615 15.6475 7.52486 16.5083 7.14227C17.4815 6.70973 17.9681 6.49346 18.2809 6.58296C18.623 6.68084 18.8907 6.97427 18.9812 7.35065C19.0639 7.69476 18.8699 8.23176 18.4818 9.3057L16.8138 13.9222C16.1002 15.897 15.7435 16.8844 14.9968 17.4422C14.2502 18 13.2854 18 11.3558 18H8.6442C6.71459 18 5.74977 18 5.00315 17.4422C4.25654 16.8844 3.89977 15.897 3.18622 13.9222L1.51819 9.3058Z" stroke="#0C4C7F" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                      </div>
                      <div>
                        <span class="mb-1 fw-bold" style="font-size: 14px;">100% Guaranteed Diamond Value</span>
                        <p class="text-muted mb-0 mt-2">
                          Your Diamond Bayou created diamond is more than just a purchase — it’s a lifetime investment. If you ever decide to return it, you’ll receive a full credit equal to the original purchase price.
                        </p>
                      </div>
                    </div>
                
                  </div>
                  
                  <div class="d-flex justify-content-center text-center text-dark small mb-3 pt-3">
                      <div class="px-3">
                        <i class="bi bi-shield-check fs-4 d-block mb-1"></i>
                        <div>Lifetime warranty &<br>Guarantee</div>
                      </div>
                      <div class="px-3 border-start">
                        <i class="bi bi-patch-check fs-4 d-block mb-1"></i>
                        <div>Authenticity<br>inspection</div>
                      </div>
                      <div class="px-3 border-start">
                        <i class="bi bi-arrow-counterclockwise fs-4 d-block mb-1"></i>
                        <div>30 days<br>Returns</div>
                      </div>
                      <div class="px-3 border-start">
                        <i class="bi bi-box-seam fs-4 d-block mb-1"></i>
                        <div>Free Insured<br>Shipping</div>
                      </div>
                      <div class="px-3 border-start">
                        <i class="bi bi-globe2 fs-4 d-block mb-1"></i>
                        <div>Carbon<br>Emission</div>
                      </div>
                   </div>
                   
                   <div class="container mt-4">
                      <div class="text-center mb-3">
                        <button class="btn btn-primary bg-dark-blue w-100 py-3 rounded-0" onclick="submitPostForm('form1')">
                          Select This Diamond
                        </button>
                      </div>
                    
                      <!-- Consult an Expert -->
                      <div class="text-center mb-3">
                        <button class="btn btn-outline-secondary w-100 py-3 rounded-0 text-dark">
                          <i class="bi bi-calendar-event me-2"></i>Consult an Expert
                        </button>
                      </div>
                   </div>
                </div>
            
                <!-- Quality Score Tab -->
                <!--<div class="tab-pane fade" id="quality" role="tabpanel">-->
                <!--  <div class="container py-4">-->
                
                    <!-- Accordion -->
                <!--    <div class="accordion mb-4" id="qualityAccordion">-->
                      
                      <!-- Signature Collection -->
                <!--      <div class="accordion-item mb-2">-->
                <!--        <span class="accordion-header">-->
                <!--          <button class="accordion-button d-flex justify-content-between align-items-center collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSignature">-->
                <!--            <div>-->
                <!--              <span class="fs-15"><strong>Signature Collection</strong></span>-->
                <!--              <i class="bi bi-chevron-down toggle-icon"></i><br>-->
                <!--              <span class="fs-12">The Pinnacle of Perfection</span>-->
                <!--            </div>-->
                <!--            <span class="badge quality-badge ms-auto fs-14">Level 1</span>-->
                <!--          </button>-->
                <!--        </span>-->
                <!--        <div id="collapseSignature" class="accordion-collapse collapse" data-bs-parent="#qualityAccordion">-->
                <!--          <div class="accordion-body lh-base">-->
                <!--            The Signature Collection features only GIA-certified Triple Exclent diamonds - achieving an Excellent grade in Cut, Polish and Symmetry. These diamonds represent-->
                <!--            the highest standard of precision, craftsmanship, and brilliance <br>-->
                <!--            Colorless and free of visible inclusions under 10x magnification, each Signature diamond embodies perfection for those seeking the finest available in the world market-->
                <!--            <center>-->
                <!--                <div class="mt-4 border border-1 py-1">-->
                <!--                    <img src="<?= base_url() ?>assets_new_home/img/gia-emblem.png" style="width: 40px; height: 40px;">-->
                <!--                    <span class="text-uppercase"><strong>triple excellent (cut,polish,symmetry)</strong></span>-->
                <!--                </div>-->
                <!--            </center>-->
                <!--          </div>-->
                <!--        </div>-->
                <!--      </div>-->
                
                      <!-- Luxury Line -->
                <!--      <div class="accordion-item mb-2">-->
                <!--        <span class="accordion-header">-->
                <!--          <button class="accordion-button d-flex justify-content-between align-items-center collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLuxury">-->
                <!--            <div>-->
                <!--              <span class="fs-15"><strong>Luxury Line</strong></span>-->
                <!--              <i class="bi bi-chevron-down toggle-icon"></i><br>-->
                <!--              <span class="fs-12">Superior Near-Colorless Diamonds</span>-->
                <!--            </div>-->
                <!--            <span class="badge quality-badge ms-auto fs-14">Level 2</span>-->
                <!--          </button>-->
                <!--        </span>-->
                <!--        <div id="collapseLuxury" class="accordion-collapse collapse" data-bs-parent="#qualityAccordion">-->
                <!--          <div class="accordion-body lh-base">-->
                <!--            The Luxury Line consists of CIA-certified diamonds with excellent briliance and minimal inclusions, ideal for those seeking high-quality diamonds with superior-->
                <!--            value. Stones may have Excellent or Very Good grades in Cut, Polish, and Symmetry-->
                <!--            <center>-->
                <!--                <div class="mt-4 border border-1 py-1">-->
                <!--                    <img src="<?= base_url() ?>assets_new_home/img/gia-emblem.png" style="width: 40px; height: 40px;">-->
                <!--                </div>-->
                <!--            </center>-->
                <!--          </div>-->
                <!--        </div>-->
                <!--      </div>-->
                
                      <!-- Everyday Sparkle -->
                <!--      <div class="accordion-item mb-3">-->
                <!--        <span class="accordion-header">-->
                <!--          <button class="accordion-button d-flex justify-content-between align-items-center collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEveryday">-->
                <!--            <div>-->
                <!--              <span class="fs-15"><strong>Everyday Sparkle</strong></span>-->
                <!--              <i class="bi bi-chevron-down toggle-icon"></i><br>-->
                <!--              <span class="fs-12">High-Value Commercial Quality Diamonds</span>-->
                <!--            </div>-->
                <!--            <span class="badge quality-badge ms-auto fs-14">Level 3</span>-->
                <!--          </button>-->
                <!--        </span>-->
                <!--        <div id="collapseEveryday" class="accordion-collapse collapse" data-bs-parent="#qualityAccordion">-->
                <!--          <div class="accordion-body lh-base">-->
                <!--            Everyday Sparkle diamonds are GIA-certified, offering great brilliance and value. These diamonds may display slight traces of color and contain-->
                <!--            inclusions visible under magnification, providing and excellent balance between beauty and afforability-->
                <!--            <center>-->
                <!--                <div class="mt-4 border border-1 py-1">-->
                <!--                    <img src="<?= base_url() ?>assets_new_home/img/gia-emblem.png" style="width: 40px; height: 40px;">-->
                <!--                </div>-->
                <!--            </center>-->
                <!--          </div>-->
                <!--        </div>-->
                <!--      </div>-->
                <!--    </div>-->
                
                    <!-- Badge -->
                <!--    <div class="text-center mt-4">-->
                <!--      <img src="<?= base_url() ?>assets_new_home/img/premium-badge.jpg" alt="Premium Badge" style="max-width: 100px;">-->
                <!--    </div>-->
                
                    <!-- Section Title -->
                <!--    <h5 class="text-center fw-bold mb-4">How Our Quality Tiers Differ</h5>-->
                
                    <!-- 4 Box Grid -->
                <!--    <center>-->
                <!--        <div class="row text-center col-md-10 lh-base">-->
                <!--          <div class="col-md-6 mb-4">-->
                <!--            <div class="border p-3 h-100">-->
                <!--              <h6 class="fw-bold">SIGNATURE COLLECTION</h6>-->
                <!--              <p class="text-muted small mb-0">Best of the best. Investment-grade perfection. Highest brilliance, highest price.</p>-->
                <!--            </div>-->
                <!--          </div>-->
                <!--          <div class="col-md-6 mb-4">-->
                <!--            <div class="border p-3 h-100">-->
                <!--              <h6 class="fw-bold">LUXURY LINE</h6>-->
                <!--              <p class="text-muted small mb-0">Near-perfect beauty at a more accessible price. Most popular for engagement rings.</p>-->
                <!--            </div>-->
                <!--          </div>-->
                <!--          <div class="col-md-6 mb-4">-->
                <!--            <div class="border p-3 h-100">-->
                <!--              <h6 class="fw-bold">EVERYDAY SPARKLE</h6>-->
                <!--              <p class="text-muted small mb-0">Great quality for everyday jewelry or first-time diamond buyers. Fantastic balance between cost and beauty.</p>-->
                <!--            </div>-->
                <!--          </div>-->
                <!--          <div class="col-md-6 mb-4">-->
                <!--            <div class="border p-3 h-100">-->
                <!--              <h6 class="fw-bold">ESSENTIAL SHINE</h6>-->
                <!--              <p class="text-muted small mb-0">Affordable luxury. More inclusions and color warmth, but still full of life and sparkle.</p>-->
                <!--            </div>-->
                <!--          </div>-->
                <!--        </div>-->
                <!--    </center>-->
                <!--  </div>-->
                  
                <!--  <div class="container mt-4">-->
                <!--      <div class="text-center mb-3">-->
                <!--        <button class="btn btn-primary bg-dark-blue w-100 py-3 rounded-0" onclick="submitPostForm('form1')">-->
                <!--          Select This Diamond-->
                <!--        </button>-->
                <!--      </div>-->
                    
                      <!-- Consult an Expert -->
                <!--      <div class="text-center mb-3">-->
                <!--        <button class="btn btn-outline-secondary w-100 py-3 rounded-0 text-dark">-->
                <!--          <i class="bi bi-calendar-event me-2"></i>Consult an Expert-->
                <!--        </button>-->
                <!--      </div>-->
                <!--   </div>-->
                <!--</div>-->
              </div>
          </div>
      </div>
    </div>
    
    <div class="tab-pane fade show active w-100 p-5 rounded-0 bg-white" id="specs" role="tabpanel">
        <center>
            <h3>SIGNATURE DIAMOND CRITERIA FOR FANCY SHAPES</h3>
            <br>
            <span class="text-muted" style="font-size:20px;">Excellence in fancy shapes design ( Other than Round brilliant )</span>
        </center>
        
        <div class="container my-5">
          <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <div class="col px-4">
              <div class="card h-100 p-3 rounded-0">
                <div class="card-body">
                  <div class="mb-3">
                    <img src="<?= base_url() ?>assets_new_home/img/oval.JPG" alt="Oval" class="mb-2">
                    <h6 class="fw-bold text-uppercase mb-1">Oval</h6>
                    <div class="text-muted small">Critical parameters</div>
                  </div>
                  <div class="mb-3 d-flex flex-wrap gap-2">
                    <span class="badge bg-light text-dark border rounded-pill">Length To Width Ratio</span>
                    <span class="badge bg-light text-dark border rounded-pill">Bow-Tie Effect</span>
                    <span class="badge bg-light text-dark border rounded-pill">Symmetry</span>
                    <span class="badge bg-light text-dark border rounded-pill">Polish</span>
                  </div>
                  <div class="small">
                    <div class="fw-semibold mb-2 text-muted">Ideal Target</div>
                    <div class="row">
                      <div class="col-4"><span class="text-muted">L/W Ratio:</span> 1.35-1.90%</div>
                      <div class="col-4"><span class="text-muted">Bow-Tie:</span> Minimal</div>
                      <div class="col-4"><span class="text-muted">Symmetry:</span> Excellent</div>
                      <div class="col-4"><span class="text-muted">Polish:</span> Excellent</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="col px-4">
              <div class="card h-100 p-3 rounded-0">
                <div class="card-body">
                  <div class="mb-3">
                    <img src="<?= base_url() ?>assets_new_home/img/cushion.JPG" alt="Oval" class="mb-2">
                    <h6 class="fw-bold text-uppercase mb-1">Cushion</h6>
                    <div class="text-muted small">Critical parameters</div>
                  </div>
                  <div class="mb-3 d-flex flex-wrap gap-2">
                    <span class="badge bg-light text-dark border rounded-pill">Depth %</span>
                    <span class="badge bg-light text-dark border rounded-pill">Symmetry</span>
                    <span class="badge bg-light text-dark border rounded-pill">Table %</span>
                    <span class="badge bg-light text-dark border rounded-pill">Polish</span>
                    <span class="badge bg-light text-dark border rounded-pill">Shape Appeal</span>
                  </div>
                  <div class="small">
                    <div class="fw-semibold mb-2 text-muted">Ideal Target</div>
                    <div class="row">
                      <div class="col-4"><span class="text-muted">Depth:</span> 61–67%</div>
                      <div class="col-4"><span class="text-muted">Table:</span> 58–66%</div>
                      <div class="col-4"><span class="text-muted">Symmetry:</span> Excellent</div>
                      <div class="col-4"><span class="text-muted">Polish:</span> Excellent</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="col px-4">
              <div class="card h-100 p-3 rounded-0">
                <div class="card-body">
                  <div class="mb-3">
                    <img src="<?= base_url() ?>assets_new_home/img/princess.JPG" alt="Oval" class="mb-2">
                    <h6 class="fw-bold text-uppercase mb-1">Princess</h6>
                    <div class="text-muted small">Critical parameters</div>
                  </div>
                  <div class="mb-3 d-flex flex-wrap gap-2">
                    <span class="badge bg-light text-dark border rounded-pill">Depth %</span>
                    <span class="badge bg-light text-dark border rounded-pill">Table %</span>
                    <span class="badge bg-light text-dark border rounded-pill">Corner Durability</span>
                    <span class="badge bg-light text-dark border rounded-pill">Symmetry</span>
                    <span class="badge bg-light text-dark border rounded-pill">Polish</span>
                  </div>
                  <div class="small">
                    <div class="fw-semibold mb-2 text-muted">Ideal Target</div>
                    <div class="row">
                      <div class="col-4"><span class="text-muted">Depth:</span> 66–75%</div>
                      <div class="col-4"><span class="text-muted">Table:</span> 64–72%</div>
                      <div class="col-4"><span class="text-muted">Symmetry:</span> Excellent</div>
                      <div class="col-4"><span class="text-muted">Polish:</span> Excellent</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="col px-4 mt-5">
              <div class="card h-100 p-3 rounded-0">
                <div class="card-body">
                  <div class="mb-3">
                    <img src="<?= base_url() ?>assets_new_home/img/emerald.JPG" alt="Oval" class="mb-2">
                    <h6 class="fw-bold text-uppercase mb-1">Emerald</h6>
                    <div class="text-muted small">Critical parameters</div>
                  </div>
                  <div class="mb-3 d-flex flex-wrap gap-2">
                    <span class="badge bg-light text-dark border rounded-pill">Depth %</span>
                    <span class="badge bg-light text-dark border rounded-pill">Table %</span>
                    <span class="badge bg-light text-dark border rounded-pill">Clarity Visibility</span>
                    <span class="badge bg-light text-dark border rounded-pill">Symmetry</span>
                    <span class="badge bg-light text-dark border rounded-pill">Polish</span>
                  </div>
                  <div class="small">
                    <div class="fw-semibold mb-2 text-muted">Ideal Target</div>
                    <div class="row">
                      <div class="col-4"><span class="text-muted">Depth:</span> 61–66%</div>
                      <div class="col-4"><span class="text-muted">Table:</span> 60–68%</div>
                      <div class="col-4"><span class="text-muted">Symmetry:</span> Excellent</div>
                      <div class="col-4"><span class="text-muted">Polish:</span> Excellent</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="col px-4 mt-5">
              <div class="card h-100 p-3 rounded-0">
                <div class="card-body">
                  <div class="mb-3">
                    <img src="<?= base_url() ?>assets_new_home/img/radiant.JPG" alt="Oval" class="mb-2">
                    <h6 class="fw-bold text-uppercase mb-1">Radiant</h6>
                    <div class="text-muted small">Critical parameters</div>
                  </div>
                  <div class="mb-3 d-flex flex-wrap gap-2">
                    <span class="badge bg-light text-dark border rounded-pill">Depth %</span>
                    <span class="badge bg-light text-dark border rounded-pill">Symmetry</span>
                    <span class="badge bg-light text-dark border rounded-pill">Table %</span>
                    <span class="badge bg-light text-dark border rounded-pill">Polish</span>
                    <span class="badge bg-light text-dark border rounded-pill">Shape Appeal</span>
                  </div>
                  <div class="small">
                    <div class="fw-semibold mb-2 text-muted">Ideal Target</div>
                    <div class="row">
                      <div class="col-4"><span class="text-muted">Depth:</span> 61–69%</div>
                      <div class="col-4"><span class="text-muted">Table:</span> 61-69%</div>
                      <div class="col-4"><span class="text-muted">Symmetry:</span> Excellent</div>
                      <div class="col-4"><span class="text-muted">Polish:</span> Excellent</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="col px-4 mt-5">
              <div class="card h-100 p-3 rounded-0">
                <div class="card-body">
                  <div class="mb-3">
                    <img src="<?= base_url() ?>assets_new_home/img/pear.JPG" alt="Oval" class="mb-2">
                    <h6 class="fw-bold text-uppercase mb-1">Pear</h6>
                    <div class="text-muted small">Critical parameters</div>
                  </div>
                  <div class="mb-3 d-flex flex-wrap gap-2">
                    <span class="badge bg-light text-dark border rounded-pill">Length To Width Ratio</span>
                    <span class="badge bg-light text-dark border rounded-pill">Bow-Tie Effect</span>
                    <span class="badge bg-light text-dark border rounded-pill">Symmetry</span>
                    <span class="badge bg-light text-dark border rounded-pill">Polish</span>
                  </div>
                  <div class="small">
                    <div class="fw-semibold mb-2 text-muted">Ideal Target</div>
                    <div class="row">
                      <div class="col-4"><span class="text-muted">L/W Ratio:</span> 1.45-1.75%</div>
                      <div class="col-4"><span class="text-muted">Table:</span> Minimal</div>
                      <div class="col-4"><span class="text-muted">Symmetry:</span> Excellent</div>
                      <div class="col-4"><span class="text-muted">Polish:</span> Excellent</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
          
          <div class="row justify-content-center mt-5">
                <div class="col-md-4 px-4">
                  <div class="card h-100 p-3 rounded-0">
                    <div class="card-body">
                      <div class="mb-3">
                        <img src="<?= base_url() ?>assets_new_home/img/marquise.JPG" alt="Oval" class="mb-2">
                        <h6 class="fw-bold text-uppercase mb-1">Marquise</h6>
                        <div class="text-muted small">Critical parameters</div>
                      </div>
                      <div class="mb-3 d-flex flex-wrap gap-2">
                        <span class="badge bg-light text-dark border rounded-pill">Length To Width Ratio</span>
                        <span class="badge bg-light text-dark border rounded-pill">Bow-Tie Effect</span>
                        <span class="badge bg-light text-dark border rounded-pill">Symmetry</span>
                        <span class="badge bg-light text-dark border rounded-pill">Polish</span>
                      </div>
                      <div class="small">
                        <div class="fw-semibold mb-2 text-muted">Ideal Target</div>
                        <div class="row">
                          <div class="col-4"><span class="text-muted">L/W Ratio:</span> 1.75-2.15</div>
                          <div class="col-4"><span class="text-muted">Bow Tie:</span> Minimal</div>
                          <div class="col-4"><span class="text-muted">Symmetry:</span> Excellent</div>
                          <div class="col-4"><span class="text-muted">Polish:</span> Excellent</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                
                <div class="col-md-4 px-4">
                  <div class="card h-100 p-3 rounded-0">
                    <div class="card-body">
                      <div class="mb-3">
                        <img src="<?= base_url() ?>assets_new_home/img/asscher.JPG" alt="Oval" class="mb-2">
                        <h6 class="fw-bold text-uppercase mb-1">Asscher</h6>
                        <div class="text-muted small">Critical parameters</div>
                      </div>
                      <div class="mb-3 d-flex flex-wrap gap-2">
                        <span class="badge bg-light text-dark border rounded-pill">Depth %</span>
                        <span class="badge bg-light text-dark border rounded-pill">Table %</span>
                        <span class="badge bg-light text-dark border rounded-pill">Patern Sharpness</span>
                        <span class="badge bg-light text-dark border rounded-pill">Symmetry</span>
                        <span class="badge bg-light text-dark border rounded-pill">Polish</span>
                      </div>
                      <div class="small">
                        <div class="fw-semibold mb-2 text-muted">Ideal Target</div>
                        <div class="row">
                          <div class="col-4"><span class="text-muted">Depth:</span> 61–68%</div>
                          <div class="col-4"><span class="text-muted">Table:</span> 58–65%</div>
                          <div class="col-4"><span class="text-muted">Symmetry:</span> Excellent</div>
                          <div class="col-4"><span class="text-muted">Polish:</span> Excellent</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container my-5">
         <div class="row">
            
            <div class="carat-box col-md-5 rounded-0 lh-base ms-5">
                <div class="d-flex justify-content-between align-items-center">
                  <div class="carat-header">DIAMOND CARAT: <span class="fw-normal"><?= $row_detail['carat'] ?> Carat</span></div>
                  <a href="#" class="learn-more">Learn More</a>
                </div>
                <p class="carat-desc mt-3">
                  The carat is the unit of weight of a diamond. Carat is often confused with size even though it is actually a measure of weight. One carat equals 200 milligrams or 0.2 grams. The scale below illustrates the typical size relationship between diamonds of increasing carat weights. Remember that while the measurements below are typical, every diamond is unique.
                </p>
            
                <div class="your-diamond-container">
                  <div class="your-diamond-label pe-5">Your Diamond</div>
                
                  <div class="diamond-line">
                    <span></span><span></span><span></span><span></span>
                    <span></span><span></span><span></span><span></span>
                  </div>
                
                  <div class="diamond-marker" style="left: <?= $diamondLeft ?>%;"><?= $row_detail['carat'] ?><br>CT</div>
                </div>
            
                <div class="d-flex justify-content-between align-items-end text-center">
                    <div class="diamond-container">
                      <div class="diamond-step">
                        <img src="<?= base_url() ?>assets_new_home/img/small-diamond.png" alt=".25ct" style="transform: scale(0.5); margin-bottom: -20%;">
                        <div>.25 CT<br><span class="diamond-label">(4.1 mm)</span></div>
                      </div>
                      <div class="diamond-step">
                        <img src="<?= base_url() ?>assets_new_home/img/small-diamond.png" alt=".5ct" style="transform: scale(0.65); margin-bottom: -25%;">
                        <div>.5 CT<br><span class="diamond-label">(5.1 mm)</span></div>
                      </div>
                      <div class="diamond-step">
                        <img src="<?= base_url() ?>assets_new_home/img/small-diamond.png" alt=".75ct" style="transform: scale(0.75); margin-bottom: -25%;">
                        <div>.75 CT<br><span class="diamond-label">(5.8 mm)</span></div>
                      </div>
                      <div class="diamond-step">
                        <img src="<?= base_url() ?>assets_new_home/img/small-diamond.png" alt="1ct" style="transform: scale(0.85); margin-bottom: -30%;">
                        <div>1 CT<br><span class="diamond-label">(6.4 mm)</span></div>
                      </div>
                      <div class="diamond-step">
                        <img src="<?= base_url() ?>assets_new_home/img/small-diamond.png" alt="1.25ct" style="transform: scale(0.95); margin-bottom: -35%;">
                        <div>1.25 CT<br><span class="diamond-label">(6.9 mm)</span></div>
                      </div>
                      <div class="diamond-step">
                        <img src="<?= base_url() ?>assets_new_home/img/small-diamond.png" alt="1.5ct" style="transform: scale(1.05); margin-bottom: -38%;">
                        <div>1.5 CT<br><span class="diamond-label">(7.4 mm)</span></div>
                      </div>
                      <div class="diamond-step">
                        <img src="<?= base_url() ?>assets_new_home/img/small-diamond.png" alt="1.75ct" style="transform: scale(1.15); margin-bottom: -40%;">
                        <div>1.75 CT<br><span class="diamond-label">(7.8 mm)</span></div>
                      </div>
                      <div class="diamond-step">
                        <img src="<?= base_url() ?>assets_new_home/img/small-diamond.png" alt="2ct" style="transform: scale(1.25); margin-bottom: -40%;">
                        <div>2 CT+<br><span class="diamond-label">(8.1 mm)</span></div>
                      </div>
                    </div>
                </div>
            </div>
              
            <div class="col-md-1"></div>
              
            <div class="carat-box col-md-5 rounded-0 lh-base">
                <div class="d-flex justify-content-between align-items-center">
                  <div class="carat-header">COLOR: <span class="fw-normal"><?= $row_detail['color'] ?></span></div>
                  <a href="#" class="learn-more">Learn More</a>
                </div>
            
                <p class="color-description mt-3">
                  Color is the natural color visible in a diamond and does not change over time.
                  Colorless diamonds allow more light to pass through than a colored diamond,
                  releasing more sparkle and fire. Acting as a prism, a diamond divides light
                  into a spectrum of colors and reflects this light as colorful flashes called fire.
                </p>
            
                <button class="btn btn-light btn-sm mb-2 mt-3">Your Selection</button>
            
                  <div class="row text-center mt-2 mb-5">
                    <!-- D E F -->
                    <div class="col-md-4">
                      <div class="letter-group">
                        <span class="letter <?= $row_detail['color'] === 'D' ? 'active-letter' : '' ?>">D</span>
                        <span class="letter <?= $row_detail['color'] === 'E' ? 'active-letter' : '' ?>">E</span>
                        <span class="letter <?= $row_detail['color'] === 'F' ? 'active-letter' : '' ?>">F</span>
                      </div>
                    </div>
                
                    <!-- G H I J -->
                    <div class="col-md-4">
                      <div class="letter-group">
                        <span class="letter <?= $row_detail['color'] === 'G' ? 'active-letter' : '' ?>">G</span>
                        <span class="letter <?= $row_detail['color'] === 'H' ? 'active-letter' : '' ?>">H</span>
                        <span class="letter <?= $row_detail['color'] === 'I' ? 'active-letter' : '' ?>">I</span>
                        <span class="letter <?= $row_detail['color'] === 'J' ? 'active-letter' : '' ?>">J</span>
                      </div>
                    </div>
                    
                    <!-- K L -->
                    <div class="col-md-4">
                      <div class="letter-group">
                        <span class="letter <?= $row_detail['color'] === 'K' ? 'active-letter' : '' ?>">K</span>
                        <span class="letter <?= $row_detail['color'] === 'L' ? 'active-letter' : '' ?>">L</span>
                      </div>
                    </div>
                  </div>
            
                <div class="row text-center pt-4">
                  <!-- D E F -->
                  <div class="col">
                    <div class="diamond-box">
                      <img src="<?= base_url() ?>assets_new_home/img/diamond-color-1.JPG" alt="DEF">
                      <div class="letter-label letter">D E F</div>
                      <div class="diamond-color-label text-dark">Colorless</div>
                    </div>
                  </div>
            
                  <!-- G H I J (Selected group with divider) -->
                  <div class="col">
                    <div class="divider-line"></div>
                    <div class="diamond-box">
                      <img src="<?= base_url() ?>assets_new_home/img/diamond-color-2.JPG" alt="GHIJ">
                      <div class="letter-label letter">G H I J</div>
                      <div class="diamond-color-label text-dark">Near Colorless</div>
                    </div>
                    <div class="divider-line"></div>
                  </div>
            
                  <!-- K L -->
                  <div class="col">
                    <div class="diamond-box active">
                      <img src="<?= base_url() ?>assets_new_home/img/diamond-color-3.JPG" alt="KL">
                      <div class="letter-label letter">K L M</div>
                      <div class="diamond-color-label text-dark">Faint Yellow</div>
                    </div>
                  </div>
            
                  <!-- N O P Q R -->
                  <div class="col">
                    <div class="diamond-box">
                      <img src="<?= base_url() ?>assets_new_home/img/diamond-color-4.JPG" alt="NOPQR">
                      <div class="letter-label letter">N O P Q R</div>
                      <div class="diamond-color-label text-dark">Very Light Yellow</div>
                    </div>
                  </div>
            
                  <!-- S T U V W X -->
                  <div class="col">
                    <div class="diamond-box">
                      <img src="<?= base_url() ?>assets_new_home/img/diamond-color-5.JPG" alt="STUVWX">
                      <div class="letter-label letter">S T U V W X</div>
                      <div class="diamond-color-label text-dark">Light Yellow</div>
                    </div>
                  </div>
                </div>
            </div>
         </div>
    </div>

        <section style="background-color: #F7FBFE;" class="py-5">
          <div class="container">
            <div class="row align-items-center">
              <!-- Left Content -->
              <div class="col-md-6 mb-4 mb-md-0">
                <h3 class="mb-4 px-3">A THOUGHTFULLY DESIGNED EXPERIENCE</h3>
                <p class="text-muted px-3" style="font-size:20px;">
                  From selection to delivery, we ensure your journey with Diamond Bayou is smooth, secure, and elegant.
                  Each piece is delivered in our signature Diamond Bayou packaging. Engagement rings are nestled in a premium
                  ring box, perfect for a heartfelt proposal. Your order will also include any necessary certifications or
                  grading reports, carefully secured for safekeeping.
                </p>
                <ul class="list-unstyled mt-4 text-muted lh-base px-3">
                  <li class="mb-3">
                    <strong style="font-size:20px;">Discreet Delivery & Convenient Pickup</strong><br>
                    <small class="text-muted" style="font-size:17px;">Enjoy secure, discreet packaging with flexible pickup options to fit your lifestyle</small>
                  </li>
                  <li class="mb-3">
                    <strong style="font-size:20px;">Free, Insured Shipping</strong><br>
                    <small class="text-muted" style="font-size:17px;">Enjoy secure, discreet packaging with flexible pickup options to fit your lifestyle</small>
                  </li>
                  <li class="mb-3">
                    <strong style="font-size:20px;">250+ Verified Reviews</strong><br>
                    <small class="text-muted" style="font-size:17px;">Our customers say it best — over 250 trusted reviews reflect our commitment to quality and satisfaction.</small>
                  </li>
                  <li class="mb-3">
                    <strong style="font-size:20px;">Human Expertise</strong><br>
                    <small class="text-muted" style="font-size:17px;">Each piece is backed for life and supported by real, unbiased experts to guide your jewelry journey.</small>
                  </li>
                  <li>
                    <strong style="font-size:20px;">GIA Certificate</strong><br>
                    <small class="text-muted" style="font-size:17px;">Digital GIA Certificate</small>
                  </li>
                </ul>
              </div>
        
              <!-- Right Content -->
              <div class="col-md-6 text-center">
                <img src="<?= $row_detail['image'] ?>" alt="Diamonds" class="img-fluid mb-4" onerror="this.onerror=null; this.src='<?= base_url('images/shapes_images/' . strtolower($row_detail['shape']) . '.jpg') ?>';" style="min-width: 500px; max-width:700px;" />
                <a href="#!" class="btn btn-outline-dark col-md-11 py-3 rounded-0 text-dark-blue mt-5">
                  <svg width="20" height="22" viewBox="0 0 20 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M18.6476 18.6417L19.4683 19.0111L19.4683 19.011L18.6476 18.6417ZM16.6417 20.6476L17.011 21.4683L17.0111 21.4683L16.6417 20.6476ZM10 20.1C9.50294 20.1 9.1 20.5029 9.1 21C9.1 21.4971 9.50294 21.9 10 21.9V20.1ZM13 11H13.9C13.9 10.3925 14.3925 9.9 15 9.9V9V8.1C13.3983 8.1 12.1 9.39834 12.1 11H13ZM15 9V9.9C16.712 9.9 18.1 11.288 18.1 13H19H19.9C19.9 10.2938 17.7062 8.1 15 8.1V9ZM19 13H18.1C18.1 14.712 16.712 16.1 15 16.1V17V17.9C17.7062 17.9 19.9 15.7062 19.9 13H19ZM15 17V16.1C14.3925 16.1 13.9 15.6075 13.9 15H13H12.1C12.1 16.6017 13.3983 17.9 15 17.9V17ZM13 15H13.9V11H13H12.1V15H13ZM7 11H7.9C7.9 9.39834 6.60162 8.1 5 8.1V9V9.9C5.60752 9.9 6.1 10.3925 6.1 11H7ZM5 9V8.1C2.2938 8.1 0.1 10.2938 0.1 13H1H1.9C1.9 11.288 3.28792 9.9 5 9.9V9ZM1 13H0.1C0.1 15.7062 2.2938 17.9 5 17.9V17V16.1C3.28792 16.1 1.9 14.712 1.9 13H1ZM5 17V17.9C6.60162 17.9 7.9 16.6017 7.9 15H7H6.1C6.1 15.6075 5.60752 16.1 5 16.1V17ZM7 15H7.9V11H7H6.1V15H7ZM1 13H1.9V10H1H0.1V13H1ZM1 10H1.9C1.9 5.5265 5.5265 1.9 10 1.9V1V0.1C4.53238 0.1 0.1 4.53238 0.1 10H1ZM10 1V1.9C14.4735 1.9 18.1 5.52649 18.1 10H19H19.9C19.9 4.53239 15.4677 0.1 10 0.1V1ZM19 10H18.1V14.8462H19H19.9V10H19ZM19 14.8462H18.1C18.1 15.8636 18.0994 16.5781 18.0584 17.1375C18.018 17.6879 17.9419 18.0168 17.8269 18.2724L18.6476 18.6417L19.4683 19.011C19.7057 18.4835 19.8058 17.9188 19.8535 17.2693C19.9006 16.6288 19.9 15.8371 19.9 14.8462H19ZM18.6476 18.6417L17.8269 18.2723C17.516 18.963 16.963 19.516 16.2723 19.8269L16.6417 20.6476L17.0111 21.4683C18.1028 20.977 18.977 20.1028 19.4683 19.0111L18.6476 18.6417ZM16.6417 20.6476L16.2724 19.8269C16.0168 19.9419 15.6879 20.018 15.1375 20.0584C14.5781 20.0994 13.8636 20.1 12.8462 20.1V21V21.9C13.8371 21.9 14.6288 21.9006 15.2693 21.8535C15.9188 21.8058 16.4835 21.7057 17.011 21.4683L16.6417 20.6476ZM12.8462 21V20.1H10V21V21.9H12.8462V21Z" fill="#0C4C7F"/>
                  </svg>
                  Talk to an Expert today
                </a>
              </div>
            </div>
          </div>
        </section>
        
      <div>
        <center class="mt-5 mb-5">
            <h3>COMPARE SMART FEATURES</h3>
            <span class="text-muted" style="font-size:20px;">Compare to get better understanding</span>
        </center>
        <div class="container mt-5 pt-5">
            <?php $quality_score = 'Signature Collection' ?>
            <?php
                $cut = strtoupper(trim($row_detail['cut'] ?? ''));
                
                if ($cut === 'EX' || $cut === '') {
                    $cut = 'EXCELLENT';
                }
            ?>

            <table class="comparison-table w-75 mx-auto">
                <thead>
                  <tr>
                    <th>FEATURES</th>
                    <th class="<?= ($quality_score === 'Signature Collection') ? 'highlighted-header text-white' : '' ?>">YOUR DIAMOND</th>
                    <?php if (is_array($similar_diamond1) && !empty($similar_diamond1)) { ?>
                        <th class="<?= ($quality_score === 'Luxury Line') ? 'highlighted-header text-white' : '' ?>">SIMILAR DIAMOND 1</th>
                        <th class="<?= ($quality_score === 'Everyday Sparkle') ? 'highlighted-header' : '' ?> position-relative rounded-top-5">
                          <span class="<?= ($quality_score === 'Everyday Sparkle') ? 'text-white' : '' ?>">SIMILAR DIAMOND 2</span>
                          <!--<span class="badge-premium fw-normal p-1">-->
                          <!--    <svg width="15" height="16" viewBox="0 0 15 16" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                          <!--      <path d="M8.88204 2.52236C8.18682 1.82711 7.83921 1.47949 7.40723 1.47949C6.97524 1.47949 6.62763 1.82711 5.93239 2.52236C5.51518 2.93956 5.10175 3.13326 4.50696 3.13326C3.98761 3.13326 3.24873 3.03253 2.84287 3.4418C2.44022 3.84783 2.5405 4.58368 2.5405 5.09972C2.5405 5.69453 2.34679 6.10796 1.92958 6.52517C1.23434 7.22041 0.886725 7.56802 0.886719 8C0.886732 8.43192 1.23435 8.77959 1.9296 9.47481C2.39697 9.9422 2.5405 10.244 2.5405 10.9003C2.5405 11.4196 2.43978 12.1585 2.84906 12.5644C3.25508 12.967 3.99092 12.8667 4.50694 12.8667C5.14037 12.8667 5.44539 12.9906 5.89745 13.4427C6.28237 13.8276 6.79841 14.5205 7.40723 14.5205C8.01605 14.5205 8.53208 13.8276 8.91699 13.4427C9.36905 12.9906 9.67408 12.8667 10.3075 12.8667C10.8235 12.8667 11.5594 12.967 11.9654 12.5644M11.9654 12.5644C12.3747 12.1585 12.2739 11.4196 12.2739 10.9003C12.2739 10.244 12.4175 9.9422 12.8848 9.47481C13.5801 8.77959 13.9277 8.43192 13.9277 8C13.9277 7.56802 13.5801 7.22041 12.8848 6.52517M11.9654 12.5644H11.9716M4.79902 6.89653C4.79902 6.89653 6.26614 6.6959 7.40723 9.3041C7.40723 9.3041 10.7058 2.78359 13.9277 1.47949" stroke="#F9F9F9" stroke-width="1.30139" stroke-linecap="round" stroke-linejoin="round"/>-->
                          <!--    </svg>-->
                          <!--    PREMIUM QUALITY-->
                          <!--</span>-->
                        </th>
                    <?php } ?>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="text-start fw-semibold pt-5 fs-6">Image</td>
                    <td class="<?= ($quality_score === 'Signature Collection') ? 'highlighted' : '' ?>">
                        <img 
                          src="<?= $row_detail['image'] ?>"
                          alt="Diamond View"
                          class="img-fluid rounded shadow-sm"
                          style="max-height: 130px;"
                          onerror="this.onerror=null; this.src='<?= base_url('images/shapes_images/' . strtolower($row_detail['shape']) . '.jpg') ?>';" />
                    </td>
                    <?php if (is_array($similar_diamond1) && !empty($similar_diamond1)) { ?>
                        <td class="<?= ($quality_score === 'Luxury Line') ? 'highlighted' : '' ?>">
                            <img 
                              src="<?= $similar_diamond1['image'] ?>"
                              alt="Diamond View"
                              class="img-fluid rounded shadow-sm"
                              style="max-height: 130px;"
                              onerror="this.onerror=null; this.src='<?= base_url('images/shapes_images/' . strtolower($similar_diamond1['shape']) . '.jpg') ?>';" />
                        </td>
                        <td class="<?= ($quality_score === 'Everyday Sparkle') ? 'highlighted' : '' ?>">
                            <img 
                              src="<?= $similar_diamond2['image'] ?>"
                              alt="Diamond View"
                              class="img-fluid rounded shadow-sm"
                              style="max-height: 130px;"
                              onerror="this.onerror=null; this.src='<?= base_url('images/shapes_images/' . strtolower($similar_diamond2['shape']) . '.jpg') ?>';" />
                        </td>
                    <?php } ?>
                  </tr>
                  <tr>
                    <td class="text-start fw-semibold pt-5 fs-6">SKU</td>
                    <td class="<?= ($quality_score === 'Signature Collection') ? 'highlighted' : '' ?>">#<?= !empty($row_detail['SerialNumber']) ? $row_detail['SerialNumber'] : substr($row_detail['certificate_no'], 0, 6) ?></td>
                    <?php if (is_array($similar_diamond1) && !empty($similar_diamond1)) { ?>
                        <td class="<?= ($quality_score === 'Luxury Line') ? 'highlighted' : '' ?>">#<?= !empty($similar_diamond1['SerialNumber']) ? $similar_diamond1['SerialNumber'] : substr($similar_diamond1['certificate_no'], 0, 6) ?></td>
                        <td class="<?= ($quality_score === 'Everyday Sparkle') ? 'highlighted' : '' ?>">#<?= !empty($similar_diamond2['SerialNumber']) ? $similar_diamond2['SerialNumber'] : substr($similar_diamond2['certificate_no'], 0, 6) ?></td>
                    <?php } ?>
                  </tr>
                  <tr>
                    <td class="text-start fw-semibold pt-5 fs-6">Cut Grade</td>
                    <td class="<?= ($quality_score === 'Signature Collection') ? 'highlighted' : '' ?>"><?= $cut ?></td>
                    <?php if (is_array($similar_diamond1) && !empty($similar_diamond1)) { ?>
                        <td class="<?= ($quality_score === 'Luxury Line') ? 'highlighted' : '' ?>"><?= $cut ?></td>
                        <td class="<?= ($quality_score === 'Everyday Sparkle') ? 'highlighted' : '' ?>"><?= $cut ?></td>
                    <?php } ?>
                  </tr>
                  <tr>
                    <td class="text-start fw-semibold pt-5 fs-6">Color Grade</td>
                    <td class="<?= ($quality_score === 'Signature Collection') ? 'highlighted' : '' ?>"><?= !empty($row_detail['color']) ? $row_detail['color'] : 'J' ?></td>
                    <?php if (is_array($similar_diamond1) && !empty($similar_diamond1)) { ?>
                        <td class="<?= ($quality_score === 'Luxury Line') ? 'highlighted' : '' ?>"><?= !empty( $similar_diamond1['color']) ?  $similar_diamond1['color'] : 'J' ?></td>
                        <td class="<?= ($quality_score === 'Everyday Sparkle') ? 'highlighted' : '' ?>"><?= !empty( $similar_diamond2['color']) ?  $similar_diamond2['color'] : 'J' ?></td>
                    <?php } ?>
                  </tr>
                  <tr>
                    <td class="text-start fw-semibold pt-5 fs-6">Clarity</td>
                    <td class="<?= ($quality_score === 'Signature Collection') ? 'highlighted' : '' ?>"><?= !empty($row_detail['clarity']) ? $row_detail['clarity'] : 'IF' ?></td>
                    <?php if (is_array($similar_diamond1) && !empty($similar_diamond1)) { ?>
                        <td class="<?= ($quality_score === 'Luxury Line') ? 'highlighted' : '' ?>"><?= !empty($similar_diamond1['clarity']) ? $similar_diamond1['clarity'] : 'IF' ?></td>
                        <td class="<?= ($quality_score === 'Everyday Sparkle') ? 'highlighted' : '' ?>"><?= !empty($similar_diamond2['clarity']) ? $similar_diamond2['clarity'] : 'IF' ?></td>
                    <?php } ?>
                  </tr>
                  <tr>
                    <td class="text-start fw-semibold pt-5 fs-6">Carat</td>
                    <td class="<?= ($quality_score === 'Signature Collection') ? 'highlighted' : '' ?>"><?= !empty($row_detail['carat']) ? $row_detail['carat'] : '1.00' ?></td>
                    <?php if (is_array($similar_diamond1) && !empty($similar_diamond1)) { ?>
                        <td class="<?= ($quality_score === 'Luxury Line') ? 'highlighted' : '' ?>"><?= !empty($similar_diamond1['carat']) ? $similar_diamond1['carat'] : '1.00' ?></td>
                        <td class="<?= ($quality_score === 'Everyday Sparkle') ? 'highlighted' : '' ?>"><?= !empty($similar_diamond2['carat']) ? $similar_diamond2['carat'] : '1.00' ?></td>
                    <?php } ?>
                  </tr>
                  <tr>
                    <td class="text-start fw-semibold pt-5 fs-6">Certification</td>
                    <td class="<?= ($quality_score === 'Signature Collection') ? 'highlighted' : '' ?>">
                      <div class="d-flex align-items-center justify-content-center gap-2">
                        <img src="<?= base_url() ?>assets_new_home/img/gia-certified.png" alt="GIA Certified" class="cert-icon">
                        <span>CERTIFIED BY GIA</span>
                      </div>
                    </td>
                    <?php if (is_array($similar_diamond1) && !empty($similar_diamond1)) { ?>
                        <td class="<?= ($quality_score === 'Luxury Line') ? 'highlighted' : '' ?>">
                          <div class="d-flex align-items-center justify-content-center gap-2">
                            <img src="<?= base_url() ?>assets_new_home/img/gia-certified.png" alt="GIA Certified" class="cert-icon">
                            <span>CERTIFIED BY GIA</span>
                          </div>
                        </td>
                        <td class="<?= ($quality_score === 'Everyday Sparkle') ? 'highlighted' : '' ?>">
                          <div class="d-flex align-items-center justify-content-center gap-2">
                            <img src="<?= base_url() ?>assets_new_home/img/gia-certified.png" alt="GIA Certified" class="cert-icon">
                            <span>CERTIFIED BY GIA</span>
                          </div>
                        </td>
                    <?php } ?>
                  </tr>
                  <tr>
                    <td class="text-start fw-semibold pt-5 fs-6">Price</td>
                    <td class="<?= ($quality_score === 'Signature Collection') ? 'highlighted' : '' ?>">$<?= number_format(round($row_detail['total_price'])) ?></td>
                    <?php if (is_array($similar_diamond1) && !empty($similar_diamond1)) { ?>
                        <td class="<?= ($quality_score === 'Luxury Line') ? 'highlighted' : '' ?>">$<?= number_format(round($similar_diamond1['total_price'])) ?></td>
                        <td class="<?= ($quality_score === 'Everyday Sparkle') ? 'highlighted' : '' ?>">$<?= number_format(round($similar_diamond2['total_price'])) ?></td>
                    <?php } ?>
                  </tr>
                  <tr>
                    <td></td>
                    <td class="<?= ($quality_score === 'Signature Collection') ? 'highlighted' : '' ?>"><button class="view-button btn py-3 border border-1 border-dark rounded-0 w-100 fw-semibold m-0" onclick="submitPostForm('form1')">Buy Now</button></td>
                    <?php if (is_array($similar_diamond1) && !empty($similar_diamond1)) { ?>    
                        <td class="<?= ($quality_score === 'Luxury Line') ? 'highlighted' : '' ?>">
                            <a href="<?= base_url('diamonds/diamond-detail/' . $similar_diamond1['id']) ?>?diamond=<?= $actual_table ?>&qs=<?= $quality_score_raw ?>" 
                               class="view-button btn py-3 border border-1 border-dark rounded-0 w-100 fw-semibold m-0">
                                View Collection
                            </a>
                        </td>
                        <td class="<?= ($quality_score === 'Everyday Sparkle') ? 'highlighted' : '' ?>">
                            <a href="<?= base_url('diamonds/diamond-detail/' . $similar_diamond2['id']) ?>?diamond=<?= $actual_table ?>&qs=<?= $quality_score_raw ?>" 
                               class="view-button btn py-3 border border-1 border-dark rounded-0 w-100 fw-semibold m-0">
                                View Collection
                            </a>
                        </td>
                    <?php } ?>
                  </tr>
                </tbody>
              </table>
        </div>
      </div>    
    
    
      <div class="bg-white">
        <center class="mt-5">
            <h3>RECENTLY VIEWED</h3>
            <br>
            <span class="text-muted" style="font-size:20px;">See what our customers have to say! Google us to see over 100 more reviews on Trust Pilot, Arrivala, and other platforms</span>
        </center>
        <div class="container py-4">
          <div class="row g-4" id="diamond-container">
              <?php foreach ($diamonds as $diamond): ?>
              
                  <?php
                    $cutDiamondCode = strtoupper(trim($diamond['cut'] ?? ''));
                    $diamond['cut'] = $cutLabels[$cutDiamondCode] ?? $diamond['cut'];
                  
                  ?>
              
                  <div class="col-md-6 col-lg-3 infinite-diamond-card">
                    <div class="diamond-card position-relative p-0 border-0 px-3">
                      <!--<span class="collection-badge"><?= $diamond['polish'] ?> (<?= $diamond['table_per'] ?>)</span>-->
                        <img 
                          src="<?= !empty($diamond['image']) ? $diamond['image'] : base_url('images/shapes_images/' . strtolower($diamond['shape']) . '.jpg') ?>" 
                          alt="Diamond" 
                          class="diamond-image mx-auto d-block"
                          onerror="this.onerror=null; this.src='<?= base_url('images/shapes_images/' . strtolower($diamond['shape']) . '.jpg') ?>';" />
                      <div class="row mt-3 mb-1">
                        <h6 class="col-md-9"><?= ucfirst($diamond['shape']) ?> Diamond (<?= $diamond['carat'] ?> Carat)</h6>
                        <div class="col-md-3 d-flex align-items-center justify-content-end">
                          <img src="<?= base_url('assets_new_home/img/icone/fiv-heart.svg') ?>" alt="Fav">
                        </div>
                      </div>
                      <div><strong>SKU:</strong> #<?= !empty($diamond['SerialNumber']) ? $diamond['SerialNumber'] : substr($diamond['certificate_no'], 0, 6) ?></div>
                      <div class="d-flex justify-content-between align-items-center mt-1">
                       <div>
                         $<?= number_format($diamond['total_price'], 0) ?><br>
                         <span class="text-muted" style="font-size: 0.75rem;">Wire Price</span>
                       </div>
                       <div class="price-tag">$<?= number_format($diamond['price_per_cts'] * $diamond['carat'], 0) ?></div>
                     </div>
                      <hr class="p-0 m-0 mt-2">
                      <div class="specs mt-2 text-muted">
                        <small>
                            Cut: <strong><?= $diamond['cut'] ?></strong> &nbsp; 
                            Clarity: <strong><?= $diamond['clarity'] ?></strong> &nbsp; 
                            Color: <strong><?= $diamond['color'] ?></strong> &nbsp; 
                            Cert: <strong><?= $diamond['lab'] ?></strong>
                        </small>
                      </div>
                      <a href="<?= base_url('diamonds/diamond-detail/' . $diamond['id']) ?>" class="btn explore-btn mt-3">
                        Explore This Sparkle
                      </a>
                    </div>
                  </div>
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
    
  </div>
  
<script>
  function submitPostForm(formId) {
    const form = document.getElementById(formId);
    if (form) {
      form.submit();
    } else {
      console.error('Form dengan ID ' + formId + ' not found.');
    }
  }

  document.addEventListener("DOMContentLoaded", function () {
    const mainWrapper = document.getElementById("main-diamond-wrapper");
    const diagramWrapper = document.getElementById("diamond-diagram-wrapper");
    const giaCertificate = document.getElementById("gia-certificate");
    const qualityScoreImg = document.getElementById("quality-score-img");

    if (!mainWrapper || !diagramWrapper || !giaCertificate) {
      console.error("Element missing");
      return;
    }

    const tabButtons = document.querySelectorAll('[data-bs-toggle="tab"]');

    tabButtons.forEach(function (btn) {
      btn.addEventListener("shown.bs.tab", function (event) {
        const target = event.target.getAttribute("data-bs-target");

        if (target === "#certificate") {
          mainWrapper.classList.add("d-none");
          diagramWrapper.classList.add("d-none");
          giaCertificate.classList.remove("d-none");
          qualityScoreImg.classList.add("d-none");
        }
        else if(target === "#culet"){
          mainWrapper.classList.add("d-none");
          diagramWrapper.classList.remove("d-none");
          diagramWrapper.classList.remove("h-50");
          diagramWrapper.classList.add("h-75");
          giaCertificate.classList.add("d-none");
          qualityScoreImg.classList.add("d-none");
        }
        else if(target === "#quality"){
          mainWrapper.classList.add("d-none");
          diagramWrapper.classList.add("d-none");
          diagramWrapper.classList.remove("h-50");
          diagramWrapper.classList.add("h-75");
          giaCertificate.classList.add("d-none");
          qualityScoreImg.classList.remove("d-none");
        }
        else {
          mainWrapper.classList.remove("d-none");
          diagramWrapper.classList.remove("d-none");
          giaCertificate.classList.add("d-none");
          diagramWrapper.classList.remove("h-75");
          diagramWrapper.classList.add("h-50");
          qualityScoreImg.classList.add("d-none");
        }
      });
    });

    const isCertificateActive = document.querySelector('[data-bs-target="#certificate"]')?.classList.contains("active");

    if (!isCertificateActive) {
      giaCertificate.classList.add("d-none");
      qualityScoreImg.classList.add("d-none");
    } else {
      mainWrapper.classList.add("d-none");
      diagramWrapper.classList.add("d-none");
    }
  });
</script>