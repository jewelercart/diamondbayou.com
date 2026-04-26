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
          <input type="text" class="form-control price-input w-75" id="price-max" value="$100000">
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
          <div class="col-md-8">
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
          <div class="col-md-8">
            <div class="form-check form-check-custom">
              <input class="form-check-input price-range p-6" type="checkbox" id="range4" data-min="3000" data-max="5000">
              <label class="form-check-label" for="range4">$3000 - $5000</label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-check form-check-custom">
              <input class="form-check-input price-range p-6" type="checkbox" id="range5" data-min="10000" data-max="50000">
              <label class="form-check-label" for="range5">$10,000 - $50,000</label>
            </div>
          </div>
          <div class="col-md-8">
            <div class="form-check form-check-custom">
              <input class="form-check-input price-range p-6" type="checkbox" id="range6" data-min="10000" data-max="100000">
              <label class="form-check-label" for="range6">Above $100,000</label>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="mb-4 mt-5 border-bottom">
      <div class="d-flex justify-content-between align-items-center">
        <label class="form-label fw-semibold">Diamonds</label>
        <button class="btn p-0 border-0 bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#diamond">
          <i class="bi bi-chevron-down"></i>
        </button>
      </div>
      
      <div class="row gy-3 text-dark" id="diamond">
        <div class="col-md-12">
          <div class="form-check form-check-custom">
              <input class="form-check-input p-6 setting-style" type="checkbox" id="styleAll" value="All">
              <label class="form-check-label" for="styleAll">All</label>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-check form-check-custom">
              <input class="form-check-input p-6 setting-style" type="checkbox" id="styleNatural" value="natural">
              <label class="form-check-label" for="styleNatural">Natural</label>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-check form-check-custom">
              <input class="form-check-input p-6 setting-style" type="checkbox" id="styleLabGrown" value="lab">
              <label class="form-check-label" for="styleLabGrown">Lab-Grown</label>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-check form-check-custom">
          <input class="form-check-input p-6 setting-style" type="checkbox" id="styleColoredDiamond" value="colored">
          <label class="form-check-label" for="styleColoredDiamond">Colored Diamond</label>
          </div>
        </div>
      </div>
    </div>
    
    <div class="mb-4 mt-5 border-bottom">
      <div class="d-flex justify-content-between align-items-center">
        <label class="form-label fw-semibold">Pearl</label>
        <button class="btn p-0 border-0 bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#pearl">
          <i class="bi bi-chevron-down"></i>
        </button>
      </div>
      
      <div class="row gy-3 text-dark" id="pearl">
        <div class="col-md-12">
          <div class="form-check form-check-custom">
              <input class="form-check-input p-6 setting-style" type="checkbox" id="styleAll" value="All">
              <label class="form-check-label" for="styleAll">All</label>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-check form-check-custom">
              <input class="form-check-input p-6 setting-style" type="checkbox" id="styleFreshwaterPearl" value="Freshwater">
              <label class="form-check-label" for="styleFreshwaterPearl">Freshwater Pearl</label>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-check form-check-custom">
              <input class="form-check-input p-6 setting-style" type="checkbox" id="styleTahtianPearl" value="Tahtian">
              <label class="form-check-label" for="styleTahtianPearl">Tahtian Pearl</label>
          </div>
        </div>
      </div>
    </div>

    <div class="mb-4 mt-5 border-bottom">
      <div class="d-flex justify-content-between align-items-center">
        <label class="form-label fw-semibold">Gemstone</label>
        <button class="btn p-0 border-0 bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#gemstone">
          <i class="bi bi-chevron-down"></i>
        </button>
      </div>
        <?php
        $gemstones = [
          'All',
          'Garnet',
          'Tanzanite',
          'Amethyst',
          'Morganite',
          'Emerald',
          'Aquamarine',
          'Opal',
          'White Topaz',
          'Blue Sapphire',
          'Peridot',
          'Multi Sapphire',
          'Blue Topaz',
          'Pink Sapphire',
          'Citrine',
          'Ruby'
        ];
        ?>
      <div class="row gy-3 text-dark" id="gemstone">
        <?php foreach ($gemstones as $gemstone): 
          $id = 'gemstone' . preg_replace('/\s+/', '', $gemstone);
        ?>
          <div class="col-md-3">
            <div class="form-check form-check-custom">
              <input class="form-check-input p-6 setting-style" type="checkbox" id="<?= $id ?>" value="<?= $gemstone ?>">
              <label class="form-check-label" for="<?= $id ?>"><?= $gemstone ?></label>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    
    <div class="mb-4 mt-5 border-bottom">
      <div class="d-flex justify-content-between align-items-center">
        <label class="form-label fw-semibold">Birthstone</label>
        <button class="btn p-0 border-0 bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#birthstone">
          <i class="bi bi-chevron-down"></i>
        </button>
      </div>
    
      <?php
        $birthstones = [
          'All' => 'All',
          'july-ruby' => 'Ruby',
          'jan-garnet' => 'Garnet',
          'aug-peridot' => 'Peridot',
          'feb-amethyst' => 'Amethyst',
          'sep-blue sapphire' => 'Blue Sapphire',
          'mar-aquamarine' => 'Aquamarine',
          'oct-opal' => 'Opal',
          'april-diamond' => 'Diamond',
          'nov-citrine' => 'Citrine',
          'may-emerald' => 'Emerald',
          'dec-blue topaz' => 'Blue Topaz',
          'june-pearl' => 'Pearl'
        ];
      ?>
    
      <div class="row gy-3 text-dark collapse show" id="birthstone">
        <?php foreach ($birthstones as $label => $value): 
          $id = 'gemstone' . preg_replace('/\s+/', '', $label);
        ?>
          <div class="col-md-3">
            <div class="form-check form-check-custom">
              <input class="form-check-input p-6 setting-style" type="checkbox" id="<?= $id ?>" value="<?= $value ?>">
              <label class="form-check-label" for="<?= $id ?>"><?= ucfirst($label) ?></label>
            </div>
          </div>
        <?php endforeach; ?>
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
    
        <!-- Gold -->
        <div class="col metal-item gold">
            <label class="text-center cursor-pointer">
              <input type="radio" name="metal" value="gold" class="d-none" />
              <div class="rounded-circle metal-option" style="width: 40px; height: 40px; background: linear-gradient(135deg, #C8AB6E 0%, #EBA54266 50%, #C8AB6E 100%);"></div>
              <div class="small mt-1">Gold</div>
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
        
        <!-- Rose Gold -->
        <div class="col metal-item rose_gold">
            <label class="text-center cursor-pointer">
              <input type="radio" name="metal" value="rose_gold" class="d-none" />
              <div class="rounded-circle metal-option" style="width: 40px; height: 40px; background: linear-gradient(135deg, #f4c2c2 0%, #FF9C6766 50%, #ffaaaa 100%);"></div>
              <div class="small mt-1">Rose Gold</div>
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

    <div class="mb-4 mt-5 border-bottom pb-3">
      <label class="form-label fw-semibold">Width</label>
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
      
      <div class="mt-4">
          <label class="form-label fw-semibold">Select From Range</label>
          <div class="row gy-3 text-dark">
            <div class="col-md-4">
              <div class="form-check form-check-custom">
                <input class="form-check-input p-6 length-range" type="checkbox" id="range-all" data-min="1" data-max="20">
                <label class="form-check-label" for="range-all">All (1 - 20 mm)</label>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-check form-check-custom">
                <input class="form-check-input p-6 length-range" type="checkbox" id="range-10-14" data-min="10" data-max="14">
                <label class="form-check-label" for="range-10-14">10 - 14 mm</label>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-check form-check-custom">
                <input class="form-check-input p-6 length-range" type="checkbox" id="range-1-6" data-min="1" data-max="6">
                <label class="form-check-label" for="range-1-6">1 - 6 mm</label>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-check form-check-custom">
                <input class="form-check-input p-6 length-range" type="checkbox" id="range-6-7" data-min="6" data-max="7">
                <label class="form-check-label" for="range-6-7">6 - 7 mm</label>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-check form-check-custom">
                <input class="form-check-input p-6 length-range" type="checkbox" id="range-7-8" data-min="7" data-max="8">
                <label class="form-check-label" for="range-7-8">7 - 8 mm</label>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-check form-check-custom">
                <input class="form-check-input p-6 length-range" type="checkbox" id="range-8-9" data-min="8" data-max="9">
                <label class="form-check-label" for="range-8-9">8 - 9 mm</label>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-check form-check-custom">
                <input class="form-check-input p-6 length-range" type="checkbox" id="range-9-10" data-min="9" data-max="10">
                <label class="form-check-label" for="range-9-10">9 - 10 mm</label>
              </div>
            </div>
          </div>
        </div>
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
      start: [0, 100000],
      connect: true,
      range: {
        min: 0,
        max: 100000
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
      uncheckAll();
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
  const lengthSlider = document.getElementById('length-slider');
  const minInput = document.getElementById('length-min');
  const maxInput = document.getElementById('length-max');
  const rangeCheckboxes = document.querySelectorAll('.length-range');

  rangeCheckboxes.forEach(checkbox => {
    checkbox.addEventListener('change', function () {
      if (this.checked) {
        // Uncheck all others
        rangeCheckboxes.forEach(cb => {
          if (cb !== this) cb.checked = false;
        });
 
        const min = parseInt(this.getAttribute('data-min'));
        const max = parseInt(this.getAttribute('data-max'));
  
        if (lengthSlider.noUiSlider) {
          lengthSlider.noUiSlider.set([min, max]);
        }
      } else {
        this.checked = true;
      }
    });
  });
  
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
  
</script>
