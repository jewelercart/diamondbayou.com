<section class="main-section">
    <div class="container">
        <div class="mb-5">
            <h3 class="fw-bold display-2">KNOW ABOUT DIAMOND BAYOU</h3>
            <div class="col-md-12 border border-0 border-black border-bottom pb-3 mt-4">
                <span class="fw-base mb-5" style="font-size: 20px;">Where innovation meets elegance, and every diamond tells a story</span>
            </div>
        </div>
    </div>
    <div class="row align-items-center">
        <div class="col-md-6">
            <img src="<?=base_url()?>assets_new_home/img/about-us-1.png" class="col-md-12 h-100" style="min-height: 650px;">
        </div>
        <div class="col-md-5 ps-5">
            <span style="font-size: 47px; font-weight: 300;" class="text-uppercase">Bayou created diamonds are unmatched</span>
            <br><br>
            <span class="lh-lg w-75 fs-6 mt-5 fw-normal">
                At Diamond Bayou, we believe luxury should be accessible, personal, and transformative. We are a global e-commerce platform that brings fine diamond jewelry directly from the
                world's top manufacturers to you — eliminating the middleman and delivering exceptional quality at extraordinary value. Every purchase you make not only brings you brilliance,
                but also makes a real difference: a portion of every sale is donated to a local charity, empowering communities and spreading hope worldwide
            </span>
        </div>
    </div>
    
    <div class="row align-items-center">
        <div class="col-md-6 text-start row">
            <div class="col-md-1"></div>
            <div class="col-md-9 ps-5">
                <span style="font-size: 47px; font-weight: 300;" class="text-uppercase">Where Innovation Meets Trust</span>
                <br><br>
                <span class="lh-lg w-75 fs-6 mt-5 fw-normal">
                    As we evolve into a 100% diamond jewelry brand, we are leading the future of fine jewelry through innovation. Powered by cutting-edge Artificial Intelligence, Diamond
                    Bayou uses sophisticated natural language processing (NLP) chat technology to create seamless, personalized shopping experiences. Our state-of-the-art ERP system tracks
                    every piece of jewelry with precision — from creation to delivery — ensuring complete transparency and authenticity
                </span>
            </div>
        </div>
        <div class="col-md-6 d-flex justify-content-end align-items-center">
            <img src="<?=base_url()?>assets_new_home/img/about-us-2.png" class="col-md-12 h-100" style="max-height: 650px;">
        </div>
    </div>
    
    <div class="row align-items-center">
        <div class="col-md-6">
            <img src="<?=base_url()?>assets_new_home/img/about-us-3.png" class="col-md-12 h-100">
        </div>
        <div class="col-md-5 ps-5">
            <span style="font-size: 47px; font-weight: 300;" class="text-uppercase">Every Diamond Gives Back</span>
            <br><br>
            <span class="lh-lg w-75 fs-5 mt-5 fw-normal">
                A portion of every sale supports local charities, turning your purchase into a force for good. Whether you're celebrating a milestone or treating yourself, Diamond Bayou
                offers a seamless, elevated experience — where innovation, elegance, and social impact come together in every brilliant stone.
            </span>
        </div>
    </div>
</section>

<section class="position-relative text-white" style="height: 950px; background: url('assets_new_home/img/about-us-bg.jpg') center center / cover no-repeat;">
  <div class="container h-100 d-flex align-items-center justify-content-end">
    <div class="text-dark p-4 p-md-5 shadow rounded-0 col-md-6 me-5 mt-5" style="background-color: rgba(255, 255, 255, 0.8);">
      <h3>CERTIFICATION</h3>
      <span style="font-size: 20px;" class="text-muted">
        Diamond Bayou diamonds are independently verified for quality characteristics and origin.
        A diamond certificate or grading report provides an expert opinion on the quality of the diamond and is
        provided by an independent gemology lab. Trained gemologists with specialized equipment measure and
        document each diamond’s cut, color, and clarity. Our diamonds are either verified by the world's most
        respected gem grading labs including GIA, IGI, HRD, and GCAL. Please contact us to request an electronic
        copy of a diamond's lab certificate.
      </span>
      <ul class="list-unstyled mt-3" style="font-size: 20px;">
        <li><strong>Discreet Delivery & Convenient Pickup</strong><br><span class="text-muted">Enjoy secure, discreet packaging with flexible pickup options to fit your lifestyle.</span></li>
        <li class="mt-3"><strong>Free, Insured Shipping</strong><br><span class="text-muted">Enjoy insured, discreet packaging with flexible pickup options to fit your lifestyle.</span></li>
        <li class="mt-3"><strong>250+ Verified Reviews</strong><br><span class="text-muted">Our customers say it best — over 250 trusted reviews reflect our commitment to quality and satisfaction.</span></li>
        <li class="mt-3"><strong>Human Expertise</strong><br><span class="text-muted">Each piece is backed for life and supported by real, unbiased experts to guide your jewelry journey.</span></li>
        <li class="mt-3"><strong>GIA Certificate</strong><br><span class="text-muted">Digital GIA Certificate, IGI Certificate, GCAL Certificate</span></li>
      </ul>
    </div>
  </div>
</section>

<section class="main-section fine-jewelry">
    <div class="mx-5">
        <div class="hadding-card text-center text-uppercase">
            <div class="">
                <h3>Browse Collection</h3>
            </div>
        </div>
        
        <div class="nevtebBar-box">
            <div class="fj-sliders">
                <div class="fj-cards fj-slider owl-carousel owl-theme">
                    <?php for($j=1; $j<=5; $j++){?>
                    <?php switch($j){
                                case 1 : $cat = "Necklaces"; break;
                                case 2 : $cat = "Earrings"; break;
                                case 3 : $cat = "Bracelets"; break;
                                case 4 : $cat = "Rings"; break;
                                case 5 : $cat = "Bands"; break;
                            }?>
                          
                    <div class="fj-times">
                        <a href="<?=base_url('diamonds/all-jewelry/9999/').$cat?>">
                            <div class="image">
                                <img src="<?=base_url()?>assets_new_home/img/fine-jewelry<?= $j ?>.png" alt="">
                                <h3 class="hover"><?php switch($j){
                          
                                case 1 : echo "Necklaces"; break;
                                case 2 : echo "Earrings"; break;
                                case 3 : echo "Bracelets"; break;
                                case 4 : echo "Rings"; break;
                                case 5 : echo "Wedding bands"; break;
                            }?>
           
                            </div>
                         
                            <div class="content">
            
                                </h3>
              
                                <h4><?php switch($j){
                                case 1 : echo "Necklaces"; break;
                                case 2 : echo "Earrings"; break;
                                case 3 : echo "Bracelets"; break;
                                case 4 : echo "Rings"; break;
                                case 5 : echo "Wedding bands"; break;
                            }?></h4>
                                <span class="icone">
                                    <?php include('assets_new_home/img/icone/right-up.svg');?>
                                </span>
                            </div>
                        </a>
                    </div>
                    <?php } ?>
                 
                    <div class="fj-times more-view">
                        <a href="<?=base_url('diamonds/all-jewelry/9999/')?>">
                            <div class="image">
                                <img src="<?=base_url()?>assets_new_home/img/fine-jewelry6.png" alt="">
                            </div>
                            <div class="content">
                                <h4>New arrivals <span>under $5000</span></h4>
                                <span class="icone">
                                    <?php include('./assets/img/icone/right-up.svg')?>
                                </span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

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

<section class="container py-5 my-5">
  <h3 class="text-center">THE DIAMOND FAQ</h3>
  <center>
      <span class="faq-subtitle mt-3 mb-4">Everything you need to know, beautifully answered.</span>
  </center>

  <div class="accordion" id="faqAccordion">
    <!-- FAQ 1 -->
    <div class="accordion-item py-2">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true" aria-controls="faq1">
          What are the 4C's of diamonds?
        </button>
          <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body fs-6 fw-normal text-muted">
              The 4C’s of diamonds refer to characteristics that maximize the beauty and of a diamond. The 4C’s are cut, color, clarity, and carat
            </div>
          </div>
      </h2>
    </div>

    <!-- FAQ 2 -->
    <div class="accordion-item py-2">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
          What is a diamond certification?
        </button>
          <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body fs-6 fw-normal text-muted">
              Yes, Diamond Bayou created diamonds are sustainably grown using cutting-edge technology in certified carbon-neutral labs.
              Our process ensures minimal environmental impact, using significantly less energy than traditional mining.
            </div>
          </div>
      </h2>
    </div>

    <!-- FAQ 3 -->
    <div class="accordion-item py-2">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
          Why buy a certified diamond?
        </button>
          <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body fs-6 fw-normal text-muted">
              Yes, Diamond Bayou created diamonds are sustainably grown using cutting-edge technology in certified carbon-neutral labs.
              Our process ensures minimal environmental impact, using significantly less energy than traditional mining.
            </div>
          </div>
      </h2>
    </div>
    
        <div class="accordion-item py-2">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
          Are Diamond bayou diamonds  certified?
        </button>
          <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body fs-6 fw-normal text-muted">
              Yes, Diamond Bayou created diamonds are sustainably grown using cutting-edge technology in certified carbon-neutral labs.
              Our process ensures minimal environmental impact, using significantly less energy than traditional mining.
            </div>
          </div>
      </h2>
    </div>
    
        <div class="accordion-item py-2">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">
          I love your Build Your Own Ring® feature. Can I also build my own diamond jewelry?
        </button>
          <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body fs-6 fw-normal text-muted">
              Yes, Diamond Bayou created diamonds are sustainably grown using cutting-edge technology in certified carbon-neutral labs.
              Our process ensures minimal environmental impact, using significantly less energy than traditional mining.
            </div>
          </div>
      </h2>
    </div>
    
        <div class="accordion-item py-2">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6" aria-expanded="false" aria-controls="faq6">
          Are Diamond Bayou Created Diamonds Sustainably Made?
        </button>
          <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body fs-6 fw-normal text-muted">
              Yes, Diamond Bayou created diamonds are sustainably grown using cutting-edge technology in certified carbon-neutral labs.
              Our process ensures minimal environmental impact, using significantly less energy than traditional mining.
            </div>
          </div>
      </h2>
    </div>
  </div>
</section>