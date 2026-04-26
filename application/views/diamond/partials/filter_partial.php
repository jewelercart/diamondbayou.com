<style>
    .clarity-labels {
      display: flex;
      justify-content: space-between;
      position: relative;
      margin-top: 10px;
      margin-bottom: 0;
      font-size: 14px;
      color: #222;
    }
    
    .clarity-labels span {
      flex: 1 1 0;
      text-align: center;
      position: relative;
      z-index: 2;
    }

    .gemstone-dividers {
      position: absolute;
      left: 0; right: 0; top: 0; bottom: 0;
      height: 8px;
      z-index: 2;
      pointer-events: none;
    }
    
    .gemstone-dividers .divider {
      position: absolute;
      top: 0;
      width: 15px;
      height: 100%;
      background: #fff;
      box-shadow: 0 0 1px #bbb;
    }
    
    #gemstone_slider .noUi-connect {
      background: #E5EDEF !important;
      height: 3px !important;
      top: 2px;
    }
</style>

<div class="offcanvas offcanvas-end w-40" tabindex="-1" id="filterSidebar" aria-labelledby="filterSidebarLabel">
  <div class="offcanvas-header border-bottom">
    <button type="button" class="btn" data-bs-dismiss="offcanvas" aria-label="Close">
      <svg width="48" height="45" viewBox="0 0 48 45" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect x="0.5" width="46.5789" height="45" rx="22.5" fill="white"/>
        <rect x="0.894737" y="0.394737" width="45.7895" height="44.2105" rx="22.1053" stroke="#0C4C7F" stroke-opacity="0.11" stroke-width="0.789474"/>
        <path d="M33.6587 12.6316L13.9219 32.3684M13.9219 12.6316L33.6587 32.3684" stroke="#080908" stroke-width="2.36842" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </button>
    <h5 class="offcanvas-title mx-auto" id="filterSidebarLabel">FILTERS</h5>
    <!-- Empty space to balance header -->
    <span style="width: 1.5rem;"></span>
  </div>
  <div class="offcanvas-body px-5">

    <!-- Diamond Type Label -->
    <div class="mb-3">
      <label class="form-label fw-semibold mb-3">Diamonds</label>

      <!-- Custom Tabs for Diamond Types -->
      <div class="d-flex border rounded-0 overflow-hidden mb-5">
        <button class="btn flex-fill py-2 fw-medium text-white bg-dark border-end py-3 rounded-0" id="btn-natural">Natural</button>
        <button class="btn flex-fill py-2 fw-medium text-dark bg-gray border-end py-3 rounded-0" id="btn-lab">Lab Grown</button>
      </div>
    </div>

    <div class="mb-4">
      <label class="form-label fw-semibold d-flex justify-content-between align-items-center">
        Custom Price
      </label>
    
      <div class="d-flex justify-content-between mb-3">
        <div class="w-45">
          <label class="form-label small">Min Price</label>
          <input type="text" class="form-control price-input w-75" id="price-min" value="$0">
        </div>
        <div class="w-45">
          <label class="form-label small">Max Price</label>
          <input type="text" class="form-control price-input w-75" id="price-max" value="$50000">
        </div>
      </div>
    
      <div id="price_slider"></div>
      
      <div class="mt-4">
        <label class="form-label fw-semibold">Select From Range</label>
        <div class="row gy-3 text-dark">
          <div class="col-md-4">
            <div class="form-check form-check-custom">
              <input class="form-check-input price-range p-6" type="checkbox" id="range1" data-min="0" data-max="1000">
              <label class="form-check-label" for="range1">Under $1000</label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-check form-check-custom">
              <input class="form-check-input price-range p-6" type="checkbox" id="range2" data-min="1000" data-max="2000">
              <label class="form-check-label" for="range2">$1000 - $2000</label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-check form-check-custom">
              <input class="form-check-input price-range p-6" type="checkbox" id="range3" data-min="2000" data-max="3000">
              <label class="form-check-label" for="range3">$2000 - $3000</label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-check form-check-custom">
              <input class="form-check-input price-range p-6" type="checkbox" id="range4" data-min="3000" data-max="5000">
              <label class="form-check-label" for="range4">$3000 - $5000</label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-check form-check-custom">
              <input class="form-check-input price-range p-6" type="checkbox" id="range5" data-min="5000" data-max="10000">
              <label class="form-check-label" for="range5">$5000 - $10,000</label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-check form-check-custom">
              <input class="form-check-input price-range p-6" type="checkbox" id="range6" data-min="10000" data-max="50000">
              <label class="form-check-label" for="range6">Above $10,000</label>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="mb-4 mt-5 border-bottom">
      <label class="form-label fw-semibold">Width</label>
      <div class="d-flex justify-content-between mb-3">
        <div class="w-45">
          <label for="width-min" class="form-label small">Min (mm)</label>
          <input type="text" id="width-min" class="form-control text-center w-75" value="1">
        </div>
        <div class="w-45">
          <label for="width-max" class="form-label small">Max (mm)</label>
          <input type="text" id="width-max" class="form-control text-center w-75" value="20">
        </div>
      </div>
    
      <div id="width-slider" class="mb-3"></div>
    
      <label class="form-label fw-semibold mt-3">Select From Range</label>
      <div class="form-check form-check-custom mb-2 text-dark">
        <input class="form-check-input width-range custom-p-2" type="checkbox" id="w1" data-min="0" data-max="2">
        <label class="form-check-label" for="w1">Under 3mm</label>
      </div>
      <div class="form-check form-check-custom mb-2 text-dark">
        <input class="form-check-input width-range custom-p-2" type="checkbox" id="w2" data-min="10" data-max="15">
        <label class="form-check-label" for="w2">10-15mm</label>
      </div>
      <div class="form-check form-check-custom mb-2 text-dark">
        <input class="form-check-input width-range custom-p-2" type="checkbox" id="w3" data-min="15" data-max="20">
        <label class="form-check-label" for="w3">15-20mm</label>
      </div>
      <div class="form-check form-check-custom mb-2 text-dark">
        <input class="form-check-input width-range custom-p-2" type="checkbox" id="w4" data-min="20" data-max="50">
        <label class="form-check-label" for="w4">Above 20mm</label>
      </div>
    </div>
    
    <div class="mb-4 mt-5 border-bottom pb-3">
      <label class="form-label fw-semibold">Length</label>
      <div class="d-flex justify-content-between mb-3">
        <div class="w-45">
          <label for="length-min" class="form-label small">Min (mm)</label>
          <input type="text" id="length-min" class="form-control text-center w-75" value="1">
        </div>
        <div class="w-45">
          <label for="length-max" class="form-label small">Max (mm)</label>
          <input type="text" id="length-max" class="form-control text-center w-75" value="20">
        </div>
      </div>
    
      <div id="length-slider"></div>
    </div>
    
    <div class="mb-4 mt-5 border-bottom">
      <div class="d-flex justify-content-between align-items-center">
        <label class="form-label fw-semibold">Gender</label>
        <button class="btn p-0 border-0 bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#genderFilter">
          <i class="bi bi-chevron-down"></i>
        </button>
      </div>
    
      <div class="collapse show text-dark" id="genderFilter">
        <div class="form-check form-check-custom my-2">
          <input class="form-check-input custom-p-2" type="checkbox" id="genderMen">
          <label class="form-check-label" for="genderMen">Men</label>
        </div>
        <div class="form-check form-check-custom my-2">
          <input class="form-check-input custom-p-2" type="checkbox" id="genderWomen">
          <label class="form-check-label" for="genderWomen">Women</label>
        </div>
        <div class="form-check form-check-custom my-2">
          <input class="form-check-input custom-p-2" type="checkbox" id="genderUnisex">
          <label class="form-check-label" for="genderUnisex">Unisex</label>
        </div>
      </div>
    </div>
    
    <div class="mb-4 mt-5">
      <div class="col-md-12 mt-3">
        <label class="form-label fw-semibold">Metal</label>
      </div>
      <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-3">
    
        <!-- Silver -->
        <div class="col metal-item silver">
            <label class="text-center cursor-pointer">
              <input type="radio" name="metal" value="silver" class="d-none" />
              <div class="rounded-circle metal-option" style="width: 40px; height: 40px; background: linear-gradient(135deg, silver 0%, white 50%, silver 100%);"></div>
              <div class="small mt-1">Silver</div>
            </label>
        </div>
    
        <!-- Sterling Silver -->
        <div class="col metal-item sterling_silver">
            <label class="text-center cursor-pointer">
              <input type="radio" name="metal" value="sterling_silver" class="d-none" />
              <div class="rounded-circle metal-option" style="width: 40px; height: 40px; background: linear-gradient(135deg, #6262623B 50%, #C8C8C8 100%);"></div>
              <div class="small mt-1">Sterling Silver</div>
            </label>
        </div>
    
        <!-- Gold -->
        <div class="col metal-item gold">
            <label class="text-center cursor-pointer">
              <input type="radio" name="metal" value="gold" class="d-none" />
              <div class="rounded-circle metal-option" style="width: 40px; height: 40px; background: linear-gradient(135deg, #C8AB6E 0%, #EBA54266 50%, #C8AB6E 100%);"></div>
              <div class="small mt-1">Gold</div>
            </label>
        </div>
        
        <!-- Rose Gold -->
        <div class="col metal-item rose_gold">
            <label class="text-center cursor-pointer">
              <input type="radio" name="metal" value="rose_gold" class="d-none" />
              <div class="rounded-circle metal-option" style="width: 40px; height: 40px; background: linear-gradient(135deg, #f4c2c2 0%, #FF9C6766 50%, #ffaaaa 100%);"></div>
              <div class="small mt-1">Rose Gold</div>
            </label>
        </div>
    
        <!-- Platinum -->
        <div class="col metal-item platinum">
            <label class="text-center cursor-pointer">
              <input type="radio" name="metal" value="platinum" class="d-none" />
              <div class="rounded-circle metal-option" style="width: 40px; height: 40px; background: linear-gradient(135deg, #d9d9d9 0%, #E2D8D5A1 50%, #e6e6e6 100%);"></div>
              <div class="small mt-1">Platinum</div>
            </label>
        </div>
        
        <!-- 18K Yellow -->
        <div class="col metal-item k_yellow">
            <label class="text-center cursor-pointer">
              <input type="radio" name="metal" value="yellow_gold" class="d-none" />
              <div class="rounded-circle metal-option" style="width: 40px; height: 40px; background: linear-gradient(135deg, #EDDCAE 0%, #FFCF6766 50%, #EDDCAE 100%);"></div>
              <div class="small mt-1">18K Yellow</div>
            </label>
        </div>
        
        <!-- 18K White -->
        <div class="col metal-item k_white">
            <label class="text-center cursor-pointer">
              <input type="radio" name="metal" value="white_gold" class="d-none" />
              <div class="rounded-circle metal-option" style="width: 40px; height: 40px; background: linear-gradient(135deg, #E9EDEC 0%, #C1BEBDA1 50%, #E9EDEC 100%);"></div>
              <div class="small mt-1">18K White</div>
            </label>
        </div>
        
        <!-- 14K White -->
        <div class="col metal-item k_white">
            <label class="text-center cursor-pointer">
              <input type="radio" name="metal" value="white_gold" class="d-none" />
              <div class="rounded-circle metal-option" style="width: 40px; height: 40px; background: linear-gradient(135deg, #DED6C7 0%, #B9AF9CA1 50%, #DED6C7 100%);"></div>
              <div class="small mt-1">14K White</div>
            </label>
        </div>
      </div>
    </div>
    
    <div class="mb-4 mt-5">
      <div class="col-md-12 mt-3">
        <label class="form-label fw-semibold">Gemstone Shape</label>
      </div>
      <div class="d-flex flex-row flex-wrap pb-2 border-bottom mb-4 gap-3 text-dark">
    
        <!-- Baquet -->
        <label class="text-center cursor-pointer">
          <input type="radio" name="gemstone_shape" value="Baguette" class="d-none" />
          <img src="https://www.diamondbayou.com/assets/newone/images/emerald.png"
               class="img-fluid rounded-circle shape-option"
               style="width: 80px; height: auto;">
          <div class="small">Baquet</div>
        </label>
    
        <!-- Round -->
        <label class="text-center cursor-pointer">
          <input type="radio" name="gemstone_shape" value="round" class="d-none" />
          <img src="https://www.diamondbayou.com/assets/newone/images/round.png"
               class="img-fluid rounded-circle shape-option"
               style="width: 80px; height: auto;">
          <div class="small">Round</div>
        </label>
    
      </div>
    </div>
    
    <div class="mb-4 mt-5 border-bottom">
      <div class="d-flex justify-content-between align-items-center">
        <label class="form-label fw-semibold">Pendant Type</label>
        <button class="btn p-0 border-0 bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#pendantTypeFilter">
          <i class="bi bi-chevron-down"></i>
        </button>
      </div>
    
      <div class="collapse text-dark show" id="pendantTypeFilter">
        <?php
            if (($key = array_search('Jesus Pendants', $subcategories)) !== false) {
                unset($subcategories[$key]);                          // Hapus dulu dari posisi lama
                array_unshift($subcategories, 'Jesus Pendants');      // Masukkan ke paling atas
            }
        ?>
        <?php foreach ($subcategories as $subcategory): ?>
          <div class="form-check form-check-custom my-2">
            <input class="form-check-input custom-p-2 category-filter" type="checkbox" id="sub_<?= strtolower(str_replace(' ', '_', $subcategory)) ?>" data-type="subcategory" value="<?= htmlspecialchars($subcategory) ?>">
            <label class="form-check-label" for="sub_<?= strtolower(str_replace(' ', '_', $subcategory)) ?>"><?= htmlspecialchars($subcategory) ?></label>
          </div>
        <?php endforeach; ?>

        <?php foreach ($categories as $category): ?>
          <div class="form-check form-check-custom my-2">
            <input class="form-check-input custom-p-2 category-filter" type="checkbox" id="cat_<?= strtolower(str_replace(' ', '_', $category)) ?>" data-type="category" value="<?= htmlspecialchars($category) ?>">
            <label class="form-check-label" for="cat_<?= strtolower(str_replace(' ', '_', $category)) ?>"><?= htmlspecialchars($category) ?></label>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    
    <div class="mb-4 mt-5">
      <div class="d-flex justify-content-between align-items-center">
        <label class="form-label fw-semibold">Carat Weight</label>
        <button class="btn p-0 border-0 bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#caratWeightFilter">
          <i class="bi bi-chevron-down"></i>
        </button>
      </div>
    
      <div class="collapse show" id="caratWeightFilter">
        <div class="d-flex justify-content-between mb-4">
          <div class="w-45">
            <label for="carat-min" class="form-label small">Min Carat</label>
            <input type="text" id="carat-min" class="form-control text-center w-75 h-75" value="0">
          </div>
          <div class="w-45">
            <label for="carat-max" class="form-label small">Max Carat</label>
            <input type="text" id="carat-max" class="form-control text-center w-75 h-75" value="50.00">
          </div>
        </div>
    
        <div id="carat-slider" class="mb-3"></div>
    
        <label class="form-label fw-semibold mt-3">Select From Range</label>
        <div class="form-check form-check-custom mb-2 text-dark">
          <input class="form-check-input carat-range custom-p-2" type="checkbox" id="c1" data-min="0" data-max="1">
          <label class="form-check-label" for="c1">Under 1 Carat</label>
        </div>
        <div class="form-check form-check-custom mb-2 text-dark">
          <input class="form-check-input carat-range custom-p-2" type="checkbox" id="c2" data-min="1" data-max="4">
          <label class="form-check-label" for="c2">1-4 Carats</label>
        </div>
        <div class="form-check form-check-custom mb-2 text-dark">
          <input class="form-check-input carat-range custom-p-2" type="checkbox" id="c3" data-min="4" data-max="6">
          <label class="form-check-label" for="c3">4-6 Carats</label>
        </div>
        <div class="form-check form-check-custom mb-2 text-dark">
          <input class="form-check-input carat-range custom-p-2" type="checkbox" id="c4" data-min="6" data-max="8">
          <label class="form-check-label" for="c4">6-8 Carats</label>
        </div>
        <div class="form-check form-check-custom mb-2 text-dark">
          <input class="form-check-input carat-range custom-p-2" type="checkbox" id="c5" data-min="8" data-max="12">
          <label class="form-check-label" for="c5">8-12 Carats</label>
        </div>
        <div class="form-check form-check-custom mb-2 text-dark">
          <input class="form-check-input carat-range custom-p-2" type="checkbox" id="c6" data-min="12" data-max="100">
          <label class="form-check-label" for="c6">Above 12 Carats</label>
        </div>
      </div>
    </div>
    
    <div class="mt-5 mb-4">
        <div class="col-md-12">
          <div class="d-flex justify-content-between align-items-center">
            <label class="form-label fw-semibold">Gemstone Clarity</label>
            <button class="btn p-0 border-0 bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#pendantTypeFilter">
              <i class="bi bi-chevron-down"></i>
            </button>
          </div>
          
          <center>
              <div class="col-md-5">
                  <div class="clarity-labels text-dark" id="clarity-labels">
                    <span>SI1</span>
                    <span>SI3</span>
                    <span>SI2</span>
                  </div>
                  <div class="slider-wrapper" style="position:relative;">
                    <div id="gemstone_slider"></div>
                    <div class="gemstone-dividers custom-dividers" id="gemstone-dividers"></div>
                  </div>
              </div>
          </center>
        </div>
        <input type="hidden" id="min_clarity" name="min_clarity" value="">
        <input type="hidden" id="max_clarity" name="max_clarity" value="">
        
        <hr class="mt-4 border border-bottom border-dark">
    </div>

    <div class="mt-5">
        <div class="row">
            <div class="col-md-6">
                <button class="btn btn-light px-4 py-3 col-md-12">Clear Filters</button>
            </div>
            
            <div class="col-md-6">
                <button class="btn btn-primary bg-light px-3 py-3 col-md-12 border border-1 border-dark text-dark" id="apply_filters">Apply Filters</button>
            </div>
        </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const priceSlider = document.getElementById('price_slider');
  const inputMin = document.getElementById('price-min');
  const inputMax = document.getElementById('price-max');
  const checkboxes = document.querySelectorAll('.price-range');

  function formatCurrency(value) {
    return '$' + Number(value).toLocaleString();
  }

  function parseCurrency(value) {
    return Number(value.replace(/[^0-9.-]+/g, ""));
  }

  if (priceSlider && typeof noUiSlider !== 'undefined') {
    noUiSlider.create(priceSlider, {
      start: [0, 50000],
      connect: true,
      range: {
        min: 0,
        max: 50000
      },
      step: 100,
      behaviour: 'tap-drag',
      tooltips: false,
    });

    priceSlider.noUiSlider.on('update', function (values) {
      inputMin.value = formatCurrency(values[0]);
      inputMax.value = formatCurrency(values[1]);
    });

    inputMin.addEventListener('change', function () {
      const val = parseCurrency(this.value);
      priceSlider.noUiSlider.set([val, null]);
      uncheckAll(); // reset checkboxes if manual input
    });

    inputMax.addEventListener('change', function () {
      const val = parseCurrency(this.value);
      priceSlider.noUiSlider.set([null, val]);
      uncheckAll();
    });

    checkboxes.forEach(cb => {
      cb.addEventListener('change', function () {
        if (this.checked) {
          // Uncheck all others
          checkboxes.forEach(other => {
            if (other !== this) other.checked = false;
          });

          const min = parseInt(this.dataset.min);
          const max = parseInt(this.dataset.max);
          priceSlider.noUiSlider.set([min, max]);
        }
      });
    });

    function uncheckAll() {
      checkboxes.forEach(cb => cb.checked = false);
    }
  }
});

document.addEventListener('DOMContentLoaded', function () {
  const widthSlider = document.getElementById('width-slider');
  const minInput = document.getElementById('width-min');
  const maxInput = document.getElementById('width-max');
  const widthCheckboxes = document.querySelectorAll('.width-range');

  if (widthSlider && typeof noUiSlider !== 'undefined') {
    noUiSlider.create(widthSlider, {
      start: [1, 20],
      connect: true,
      step: 1,
      range: {
        min: 1,
        max: 20
      },
      format: {
        to: value => parseInt(value),
        from: value => parseInt(value)
      }
    });

    widthSlider.noUiSlider.on('update', function (values) {
      minInput.value = values[0];
      maxInput.value = values[1];
    });

    minInput.addEventListener('change', function () {
      widthSlider.noUiSlider.set([this.value, null]);
      clearCheckboxes();
    });

    maxInput.addEventListener('change', function () {
      widthSlider.noUiSlider.set([null, this.value]);
      clearCheckboxes();
    });

    widthCheckboxes.forEach(checkbox => {
      checkbox.addEventListener('change', function () {
        if (this.checked) {
          // Uncheck all other checkboxes
          widthCheckboxes.forEach(cb => {
            if (cb !== this) cb.checked = false;
          });

          const min = parseInt(this.dataset.min);
          const max = parseInt(this.dataset.max);
          widthSlider.noUiSlider.set([min, max]);
        } else {
          // Reset slider to default if unchecked
          widthSlider.noUiSlider.set([3, 20]);
        }
      });
    });

    function clearCheckboxes() {
      widthCheckboxes.forEach(cb => cb.checked = false);
    }
  }
});

document.addEventListener('DOMContentLoaded', function () {
  const lengthSlider = document.getElementById('length-slider');
  const minInput = document.getElementById('length-min');
  const maxInput = document.getElementById('length-max');

  if (lengthSlider && typeof noUiSlider !== 'undefined') {
    noUiSlider.create(lengthSlider, {
      start: [1, 20],
      connect: true,
      step: 1,
      range: {
        min: 1,
        max: 20
      },
      format: {
        to: value => parseInt(value),
        from: value => parseInt(value)
      }
    });

    lengthSlider.noUiSlider.on('update', function (values) {
      minInput.value = values[0];
      maxInput.value = values[1];
    });

    minInput.addEventListener('change', function () {
      lengthSlider.noUiSlider.set([this.value, null]);
    });

    maxInput.addEventListener('change', function () {
      lengthSlider.noUiSlider.set([null, this.value]);
    });
  }
});

document.addEventListener('DOMContentLoaded', function () {
  const caratSlider = document.getElementById('carat-slider');
  const minInput = document.getElementById('carat-min');
  const maxInput = document.getElementById('carat-max');
  const caratCheckboxes = document.querySelectorAll('.carat-range');

  if (caratSlider && typeof noUiSlider !== 'undefined') {
    noUiSlider.create(caratSlider, {
      start: [0, 50.00],
      connect: true,
      step: 0.01,
      range: {
        min: 0,
        max: 50
      },
      format: {
        to: value => parseFloat(value).toFixed(2),
        from: value => parseFloat(value)
      }
    });

    caratSlider.noUiSlider.on('update', function (values) {
      minInput.value = values[0];
      maxInput.value = values[1];
    });

    minInput.addEventListener('change', function () {
      caratSlider.noUiSlider.set([this.value, null]);
      clearCheckboxes();
    });

    maxInput.addEventListener('change', function () {
      caratSlider.noUiSlider.set([null, this.value]);
      clearCheckboxes();
    });

    caratCheckboxes.forEach(checkbox => {
      checkbox.addEventListener('change', function () {
        if (this.checked) {
          // Uncheck all others
          caratCheckboxes.forEach(cb => {
            if (cb !== this) cb.checked = false;
          });

          const min = parseFloat(this.dataset.min);
          const max = parseFloat(this.dataset.max);
          caratSlider.noUiSlider.set([min, max]);
        } else {
          // Reset if unchecked
          caratSlider.noUiSlider.set([0, 50.00]);
        }
      });
    });

    function clearCheckboxes() {
      caratCheckboxes.forEach(cb => cb.checked = false);
    }
  }
});

document.addEventListener('DOMContentLoaded', function () {
  const gemstoneSlider = document.getElementById('gemstone_slider');
  const gemstoneOptions = ['SI1', 'SI3', 'SI2']; // Susun sesuai urutan pentingmu
  const gemstoneDividerContainer = document.getElementById('gemstone-dividers');

  const labelCount = gemstoneOptions.length;
  const centerIndex = 1;

  const dividerLeft = document.createElement('div');
  dividerLeft.className = 'divider';
  dividerLeft.style.left = (centerIndex * 100 / (labelCount - 1)) - 16 + '%';
  gemstoneDividerContainer.appendChild(dividerLeft);

  const dividerRight = document.createElement('div');
  dividerRight.className = 'divider';
  dividerRight.style.left = (centerIndex * 100 / (labelCount - 1)) + 16 + '%';
  gemstoneDividerContainer.appendChild(dividerRight);

  if (gemstoneSlider && typeof noUiSlider !== 'undefined') {
    noUiSlider.create(gemstoneSlider, {
      start: [0, gemstoneOptions.length - 1],
      connect: true,
      step: 1,
      range: {
        min: 0,
        max: gemstoneOptions.length - 1
      },
      format: {
        to: value => Math.round(value),
        from: value => Number(value)
      }
    });

    gemstoneSlider.noUiSlider.on('change', function (values) {
      const minClarity = gemstoneOptions[values[0]];
      const maxClarity = gemstoneOptions[values[1]];

      // Simpan ke hidden input
      document.getElementById('min_clarity').value = minClarity;
      document.getElementById('max_clarity').value = maxClarity;
    });
  }
});

document.addEventListener('DOMContentLoaded', function () {
  document.querySelector('#apply_filters').addEventListener('click', function () {
    const minClarity = document.getElementById('min_clarity').value;
    const maxClarity = document.getElementById('max_clarity').value;
    const minCarat = document.getElementById('carat-min').value;
    const maxCarat = document.getElementById('carat-max').value;
    const minLength = document.getElementById('length-min').value;
    const maxLength = document.getElementById('length-max').value;
    const minWidth = document.getElementById('width-min').value;
    const maxWidth = document.getElementById('width-max').value;
    const minPrice = document.getElementById('price-min').value;
    const maxPrice = document.getElementById('price-max').value;

    const checkedCategory = [];
    const checkedSubcategory = [];
    const gemstoneShape = document.querySelector('input[name="gemstone_shape"]:checked')?.value || '';
    const metal = document.querySelector('input[name="metal"]:checked')?.value || '';
    
    const genderValues = [];
    if (document.getElementById('genderMen').checked) genderValues.push('Men');
    if (document.getElementById('genderWomen').checked) genderValues.push('Women');
    if (document.getElementById('genderUnisex').checked) genderValues.push('Unisex');

    document.querySelectorAll('.category-filter:checked').forEach(cb => {
      const type = cb.getAttribute('data-type');
      if (type === 'category') {
        checkedCategory.push(cb.value);
      } else if (type === 'subcategory') {
        checkedSubcategory.push(cb.value);
      }
    });
    
    const params = new URLSearchParams();
    params.append("offset", offset);
    params.append("limit", '240');
    params.append('filter', currentFilter);
    params.append("price_order", currentPriceOrder);
    params.append("product_sub_category", currentSubcategory);
    params.append("min_clarity", minClarity);
    params.append("max_clarity", maxClarity);
    params.append("min_carat", minCarat);
    params.append("max_carat", maxCarat);
    params.append("gemstone_shape", gemstoneShape);
    params.append("metal", metal);
    params.append("min_length", minLength);
    params.append("max_length", maxLength);
    params.append("min_width", minWidth);
    params.append("max_width", maxWidth);
    params.append("min_price", minPrice);
    params.append("max_price", maxPrice);

    genderValues.forEach(gender => params.append('genders[]', gender));

    checkedCategory.forEach(cat => params.append('categories[]', cat));
    checkedSubcategory.forEach(subcat => params.append('subcategories[]', subcat));

    fetch("<?= base_url('diamonds/load_more_products') ?>", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: params.toString()
    })
    .then(response => response.text())
    .then(html => {
      document.querySelector('.row.g-4').innerHTML = html;
      offset = 0;
      allDataLoaded = false;
      clear_scroll_down = false;
      bindProductCardHoverEvents();
      const closeBtn = document.querySelector('[data-bs-dismiss="offcanvas"]');
      if (closeBtn) closeBtn.click();
    })
    .catch(error => {
      console.error("Filter fetch error:", error);
    });
  });
});

const metalOptions = document.querySelectorAll('input[name="metal"]');
metalOptions.forEach((input) => {
  input.addEventListener('change', function () {
    document.querySelectorAll('.metal-option').forEach(el => {
      el.classList.remove('border-dark-blue');
    });

    if (this.checked) {
      this.nextElementSibling.classList.add('border-dark-blue');
    }
  });
});

const shapeInputs = document.querySelectorAll('input[name="gemstone_shape"]');
shapeInputs.forEach((input) => {
  input.addEventListener('change', function () {
    document.querySelectorAll('.shape-option').forEach(img => {
      img.classList.remove('border-dark-blue');
    });

    if (this.checked) {
      this.nextElementSibling.classList.add('border-dark-blue');
    }
  });
});
  
</script>
