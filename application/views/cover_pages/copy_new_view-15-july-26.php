<!DOCTYPE html>

<html lang="en">



<head>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>



    <?php include('include/head.php');?>

</head>



<body>

    <!-- header section -->

    <?php include('include/header.php');?>

    <!-- header section -->



    <!-- home-slider-section -->

    <main class="mainsection">

        <!-- home-slider-section -->

       <!--<section class="home-slider-section">-->

        <!--    <div class="hs-slider owl-carousel owl-theme">-->

        <!--        <?//php for($i=1; $i<=5; $i++){?>-->

        <!--        <div class="contant" style="--databgcolor:#<?//php switch($i){-->

        // <!--            case 1 :echo 'F8F2E6'; break;-->

        // <!--            case 2 :echo 'EAF3FB'; break;-->

        // <!--            case 3 :echo 'FDF3F0'; break;-->

        // <!--            case 4 :echo 'E4F2E8'; break;-->

        // <!--            case 5 :echo 'ECF6FB'; break;-->

        // <!--        //}?//>; background-image:url('<?=base_url()?>assets_new_home/img/banner.png')">-->

        <!--            <div class="container">-->

        <!--                <div class="text">-->

        <!--                    <h3>say <span> “yes “<small>to eternal</small></span>sparkle & love</h3>-->

        <!--                    <a href="https://diamondbayou.com/diamonds/engagement-rings/halo-style" class="btn-theme">shop engagement ring</a>-->

        <!--                </div>-->

        <!--            </div>-->

        <!--        </div>-->

        <!--        <?//php } ?>-->

        <!--    </div>-->

        <!--</section>-->

          <section class="home-slider-section testst" style="display:none;">

            <div class="hs-slider owl-carousel owl-theme">

                <?php for($i=1; $i<=4; $i++){?>

                <div class="contant <?php switch($i){

                    case 3 :echo ''; break;

                }?>" style="--databgcolor:#<?php switch($i){

                    case 1 :echo 'F8F2E6'; break;

                    case 2 :echo 'EAF3FB'; break;

                    case 3 :echo 'FDF3F0'; break;

                    case 4 :echo 'E4F2E8'; break;

                }?>; <?php switch($i){

                    case 2 :echo 'background-image:url('. base_url() .'assets_new_home/img/banner1.png);'; break;

                    case 3 :echo 'background-image:url('. base_url() .'assets_new_home/img/banner2.png);'; break;

                    case 4 :echo 'background-image:url('. base_url() .'assets_new_home/img/banner3.png);'; break;

                }?>">

                    <?php switch($i){

                    case 1 :echo '<video autoplay muted loop autoplay  id="myVideo">

                        <source src="'. base_url() .'assets_new_home/img/banner-video.mp4" type="video/mp4">

                        </video>'; break;

                }?>



                    <?php switch($i){

                            case 1 : echo '<div class="container"><div class="text">

                            <h3>say <span> “yes “<small>to eternal</small></span>sparkle & love</h3>

                            <a href="https://diamondbayou.com/diamonds/engagement-rings/halo-style" class="btn-theme">shop engagement ring</a>

                        </div></div>'; break;

                        }?>

                    <?php switch($i){

                            case 2 : echo '<div class="container text-lefts"><div class="text ">

                            <h6>BLING FOR A CAUSE</h6>

                            <h3>Bring the change with every purchase !</h3>

                            <p>We donate a valuable ( % ) of every purchase you made from our store to make someone’s life better </p>

                            <div class="btn-box">

                                <a href="https://diamondbayou.com/diamonds/engagement-rings/halo-style" class="btn-theme1">Shop Engagement  ring</a>



                            </div>

                        </div></div>'; break;

                        }?>

                    <?php switch($i){

                            case 3 : echo '<div class="container text-center"><div class="text ">

                            <img src="'. base_url() .'assets_new_home/img/icone/title-logo.svg" alt="logo" />

                            <h3>She finally said <b>yes !</b></h3>

                            <p>Cheers to a lifetime togetherness, my dear friends .</p>

                            <div class="btn-box">

                                <a href="https://diamondbayou.com/diamonds/engagement-rings/halo-style" class="btn-theme">Shop wedding ring</a>

                            </div>

                        </div></div>'; break;

                        }?>

                    <?php switch($i){

                            case 4 : echo '<div class="container text-lefts1"><div class="text ">

                            <h5>70 % OFF</h5>

                            <h3>Save big !</h3>

                            <p>Up to 70% Off High Street Prices + <b>Extra 25% Off!*</b></p>

                            <div class="btn-box">

                                <a href="#">Cyber week sale</a>

                            </div>

                        </div></div>'; break;

                        }?>





                </div>

                <?php } ?>

                

            </div>

                 <div class="styky-links">

                <ul>

                    <li><a href="https://www.diamondbayou.com/engagement/engagement_ring_settings/0/addtoring#paginat_st"><img src="<?=base_url()?>assets_new_home/img/link1.png" alt=""><span>Ring

                                builder</span></a></li>

                    <li><a href="https://www.diamondbayou.com/loose-diamonds.html"><img src="<?=base_url()?>assets_new_home/img/link2.png" alt=""><span>Diamond

                                finder</span></a></li>

                    <li><a href="https://diamondbayou.com/jewelry/build_earings"><img src="<?=base_url()?>assets_new_home/img/link3.png" alt=""><span>Earring

                                builder</span></a></li>

                    <li><a href="https://www.diamondbayou.com/jewelry/buildiamond_pendant"><img src="<?=base_url()?>assets_new_home/img/link4.png" alt=""><span>Pendant</span></a>

                    </li>

                    <li><a href="https://diamondbayou.com/jewelry/buildthree_stonesring"><img src="<?=base_url()?>assets_new_home/img/link5.png" alt=""><span>3 Stone

                                Builder</span></a></li>

                </ul>

            </div>

        </section>

        <!-- home-slider-section -->

        <!-- forever-section -->

        <section class="main-section forever-section">

            <div class="container">

                <div class="row align-items-center">

                    <div class="col-sm-7">

                        <div class="image myCideoCovrPoster">

                            <video muted="" autoplay playsinline="" loop="" id="myVideo">

                                <source src="<?=base_url()?>assets_new_home/img/video.mp4" type="video/mp4">

                            </video>

                            <img src="<?=base_url()?>assets_new_home//img/forever-starts-here.png" alt="">

                        </div>

                    </div>

                    <div class="col-sm-5">

                        <div class="content text-center">

                            <h3>Forever Starts Here !</h3>

                            <p>Shop exquisite diamond wedding rings today</p>

                            <p>

                                <a href="<?php echo SITE_URL; ?>diamonds/engagement-rings/halo-style" class="btn-theme">shop wedding ring</a>

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>



<div class="dual-banner">
  
  <!-- LEFT ITEM -->
  <div class="banner-item">
    <img src="<?php echo SITE_URL; ?>images/PuzzleWeb_SlidersPDP_Step2_DT.webp" alt="Charms">
    <div class="banner-content">
      <h2>ADD YOUR FIRST CHARM</h2>
      <a href="#">SHOP CHARMS</a>
    </div>
  </div>

  <!-- RIGHT ITEM -->
  <div class="banner-item">
    <img src="<?php echo SITE_URL; ?>images/PuzzleWeb_PuzzleCollectionPLP_STL2_DT.webp" alt="Rings">
    <div class="banner-content">
      <h2>MIX AND MATCH</h2>
      <a href="#">SHOP STACKABLE RINGS</a>
    </div>
  </div>

</div>


    <!-- forever-section -->

    <section class="main-section shop-style" style="display:none;">

        <div class="container">

            <div class="hadding-card">

                <img src="<?=base_url()?>assets_new_home/img/icone/title-logo.svg" alt="">

                <h3>Shop By style</h3>

                <p>Explore our selection of classic styles to wear with everything.</p>

            </div>

            <div class="ss-cards">

                <div class="ssc-slider owl-carousel owl-theme">

                    <?php for($i=1; $i<=4; $i++){?>

                    <div class="ssc-s-times">

                        <?php switch($i){

                                    case 1 : $link ="https://diamondbayou.com/engagement-ring.html"; break;

                                    case 2 : $link ="https://diamondbayou.com/diamonds/jwellery_men"; break;

                                    case 3 : $link ="https://diamondbayou.com/diamonds/engagement-rings/halo-style"; break;

                                    case 4 : $link ="https://diamondbayou.com/diamonds/jwellery_men"; break;

                                    

                                }?>

                        <a href="<?=$link?>">

                            <div class="image">

                                <img src="<?=base_url()?>assets_new_home/img/shop-by-style<?= $i ?>.png" alt="">

                                <span class="icone">

                                    <?php include('assets_new_home/img/icone/right-up.svg');?>

                                </span>

                            </div>

                            <div class="content">

                                <h4><?php switch($i){

                                    case 1 : echo "Colored Engagement Rings"; break;

                                    case 2 : echo "Men’s Rings"; break;

                                    case 3 : echo "Engagement Rings"; break;

                                    case 4 : echo "Men’s Rings"; break;

                                    

                                }?></h4>

                            </div>

                        </a>

                    </div>

                    <?php } ?>

                </div>

            </div>

        </div>

    </section>

    <!-- trending-now -->



    <section class="main-section trending-now">

        <div class="container">

            <div class="hadding-card h-left">

                <div class="hl-left">

                    <h3>Trending now</h3>

                    <p>Our diamond and gemstone fine jewelry collection offers hand-crafted pieces of unforgettable

                        luxury

                        that are perfect for any occasion..</p>

                </div>

                <div class="hl-right">

                    <a href="#!" class="btn-theme-icone">

                        <span>Explore</span>

                        <span class="icone">

                            <?php include('assets_new_home/img/icone/right-up.svg');?>

                        </span>

                    </a>

                </div>

                <div class="h-shadow">Bling for a cause</div>

            </div>

            <div class="grid-cards">

                <?php for($i=1; $i<=5; $i++){?>

                <div class="gridc-card">

                    

                        

                            <?php switch($i){

                                case 1 : echo '<a href="https://diamondbayou.com/diamonds/dev_page" target="_blank">

                                        <div class="gcc-items" style="background-image:url(' . base_url() . 'assets_new_home/img/trending-now0' . $i . '.png);"><div class="gcci-content">

                                                <h4>Custom diamond Pendant & gold diamond chain</h4>

                                                <p>The epitome of luxury with our custom diamond and gold chains.</p>

                                            </div></div>

                                        </a>';

                                break; 

                               case 2:

                                        ob_start();

                                        include(base_url()."assets_new_home/img/icone/express-delivery1.svg");

                                        $iconContent = ob_get_clean();



                                        echo '<a href="https://diamondbayou.com/diamonds/rc_inventory/">

                                        <div class="gcc-items" style="background-image:url(' . base_url() . 'assets_new_home/img/trending-now0' . $i . '.png);"><div class="gcci-content">

                                                <h5>Get upto </h5>

                                                <h3>25% off</h3>

                                                <h6>' . $iconContent . ' On Quick Delivery</h6>

                                            </div></div>

                                        </a>';

                                        break;

                                case 3 : echo '<a href="https://diamondbayou.com/diamonds/overnight-mounting">

                                        <div class="gcc-items" style="background-image:url(' . base_url() . 'assets_new_home/img/trending-now0' . $i . '.png);"><div class="gcci-content">

                                                <h4>Radiant Reflections Collection</h4>

                                                <p>Experience timeless elegance with stones that sparkle brilliantly from every angle.</p>

                                            </div></div>

                                        </a>';

                                break; 

                                case 4 : echo '<a href="https://www.diamondbayou.com/fine-jewelry.html">

                                        <div class="gcc-items" style="background-image:url(' . base_url() . 'assets_new_home/img/trending-now0' . $i . '.png);"><div class="gcci-content">

                                                <h4>Timeless Treasures Collection</h4>

                                                <p>Cherish every moment with diamonds that symbolize everlasting love and elegance.</p>

                                            </div></div>

                                        </a>';

                                break; 

                                case 5 : echo '<a href="https://diamondbayou.com/diamonds/overnight-mounting">

                                        <div class="gcc-items" style="background-image:url(' . base_url() . 'assets_new_home/img/trending-now0' . $i . '.png);"><div class="gcci-content">

                                                <h4>Eternal Elegance Collection </h4>

                                                <p>Meticulously crafted, every piece in this collection exudes luxury and grace, perfect for those who appreciate enduring beauty.</p>

                                            </div>

                                        </div>

                                        </a>';

                                break; 

                             

                            }?>

                        

                    

                </div>

                <?php } ?>

            </div>

        </div>

    </section>

    <!-- trending-now -->

      <!-- fine-jewelry -->

    <section class="main-section fine-jewelry">

        <div class="container">

            <div class="hadding-card h-left">

                <div class="hl-left">

                    <h3>Fine jewelry</h3>

                </div>

                <div class="hl-right">

                    <a href="#!" class="btn-theme-icone">

                        <span>Shop now</span>

                        <span class="icones">

                            <span class="icone-naves prev-arrow"><i class="bi bi-chevron-left"></i></span>

                            <span class="icone-naves next-arrow"><i class="bi bi-chevron-right"></i></span>

                        </span>

                    </a>

                </div>

            </div>

            <div class="nevtebBar-box">

                <div class="nevtebBar-tebs">

                    <?php for($i=1; $i<=6; $i++){?>

                    

                    <?php switch($i){

                            case 1 : $price = "250"; break;

                            case 2 : $price = "500"; break;

                            case 3 : $price = "1000"; break;

                            case 4 : $price = "2000"; break;

                            case 5 : $price = "2500"; break;

                            case 6 : $price = "5000"; break;

                        }?>

                    <a href="<?=base_url('diamonds/all-jewelry/').$price?>"><div class="tebHendlers <?php switch($i){case 1 : echo "active"; break;}?>"

                        tebdataid="Offerings<?= $i ?>">

                        <h4>under $<?php switch($i){

                            case 1 : echo "250"; break;

                            case 2 : echo "500"; break;

                            case 3 : echo "1000"; break;

                            case 4 : echo "2000"; break;

                            case 5 : echo "2500"; break;

                            case 6 : echo "5000"; break;

                        }?></h4>

                    </div></a>

                    <?php } ?>

                </div>

                <div class="fj-sliders">

                    <div class="fj-cards fj-slider owl-carousel owl-theme">

                        <?php for($j=1; $j<=7; $j++){?>

                        <?php switch($j){

                                    case 1 : $cat = "Necklaces"; break;

                                    case 2 : $cat = "Earrings"; break;

                                    case 3 : $cat = "Bracelets"; break;

                                    case 4 : $cat = "Rings"; break;

                                    case 5 : $cat = "Bands"; break;
                                    
                                    case 6 : $cat = "Urban Jewelry"; break;
                                    
                                    case 7 : $cat = "Chains"; break;

                                    

                                }?>

                        <div class="fj-times">

                            <a href="<?=base_url('diamonds/all-jewelry/9999/').$cat?>">

                                <div class="image">

                                    <img src="<?=base_url()?>assets_new_home/img/fine-jewelry<?= $j ?>.png?v-1" alt="">

                                    <h3 class="hover"><?php switch($j){

                                    case 1 : echo "Necklaces"; break;

                                    case 2 : echo "Earrings"; break;

                                    case 3 : echo "Bracelets"; break;

                                    case 4 : echo "Rings"; break;

                                    case 5 : echo "Wedding bands"; break;
                                    
                                    case 6 : echo "Urban Jewelry"; break;
                                    
                                    case 7 : echo "Chains"; break;

                                    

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
                                    
                                    case 6 : echo "Urban Jewelry"; break;
                                    
                                    case 7 : echo "Chains"; break;

                                    

                                }?></h4>

                                    <span class="icone">

                                        <?php include('assets_new_home/img/icone/right-up.svg');?>

                                    </span>

                                </div>

                            </a>

                        </div>

                        <?php } ?>

                        <?php /* ?><div class="fj-times more-view">

                            <a href="<?=base_url('diamonds/all-jewelry/9999/')?>">

                                <div class="image">

                                    <img src="<?=base_url()?>assets_new_home/img/fine-jewelry6.png" alt="">

                                </div>

                                <div class="content">

                                    <h4>Urban Jewelry <span>under $5000</span></h4>



                                    <span class="icone">

                                        <?php include('./assets/img/icone/right-up.svg')?>

                                    </span>

                                </div>

                            </a>

                        </div>
                        <?php */ ?>

                    </div>

                </div>

            </div>



        </div>

    </section>

    <!-- fine-jewelry -->



    <section class="main-section create-own-ring" style="background-image: url(<?=base_url()?>assets_new_home/img/create-your-own-ring.png);">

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
    <!--
    <section class="main-section stand-for-tomorrow"

        style="background-image: url(<?=base_url()?>assets_new_home/img/stand-for-tomorrow.png);">

        <div class="container">

            <div class="hadding-card ">

                <div class="h-shadow">Bling for a cause</div>

                <h3>Create Your Own Ring</h3>

                <p>We want our customers to have a say in how your purchase creates change. <b>“Pick your style. Pick

                        your stand.”</b> is another way for you to be involved with giving at diamond bayou. When you

                    purchase a diamond bayou product, you can also pick an issue area that you stand for, and your

                    purchase helps direct our giving to the issue area you choose.</p>

            </div>

            <div class="sft-slider-caeds">

                <div class="sfts-slider owl-carousel owl-theme">

                    <?php for($i=1; $i<=6; $i++){?>

                    <div class="sftss-itmes">

                        <div class="sftssi-cards">

                            <a href="#!">

                                <div class="image">

                                    <img src="<?=base_url()?>assets_new_home/img/stand-for-tomorrow-s<?= $i?>.png" alt="">

                                    <div class="content">

                                        <h5><?php switch($i){

                                            case 1 :echo "Bling for stop hunger"; break;

                                            case 2 :echo "Bling for mental health"; break;

                                            case 3 :echo "Bling for stop domestic violence"; break;

                                            case 4 :echo "Bling for College ScholarShips"; break;

                                            case 5 :echo "Bling for clean air"; break;

                                        }?></h5>

                                        <span class="icone">

                                            <?php include('assets_new_home/img/icone/right-up.svg');?>

                                        </span>

                                    </div>

                                </div>

                            </a>

                        </div>

                    </div>

                    <?php } ?>

                </div>

                <div class="nav-bax">

                    <span class="icones">

                        <span class="icone-naves sfts-prev-arrow slick-arrow" style="" aria-disabled="false"><i

                                class="bi bi-chevron-left"></i></span>

                        <span class="icone-naves sfts-next-arrow slick-arrow " style="" aria-disabled="true"><i

                                class="bi bi-chevron-right"></i></span>

                    </span>

                </div>

            </div>

            <div class="sft-pys-sec">

                <div class="sftps-card">

                    <div class="h-hading">Pick your stand</div>

                    <ul class="sftps-lists">

                        <?php for($i=1; $i<=3; $i++){?>

                        <li>

                            <div class="content">

                                <div class="image">

                                    <?php include('assets_new_home/img/pick-your-stand' . $i . '.svg');?>

                                </div>

                                <div class="atext">

                                    <h6><?php switch($i){

                                            case 1 : echo 'Save water'; break;

                                            case 2 : echo 'Justice'; break;

                                            case 3 : echo 'Equality'; break;

                                        }?></h6>

                                    <p><?php switch($i){

                                            case 1 : echo "780 Million people don't have access to safe water."; break;

                                            case 2 : echo 'Promote fairness and justice to build a more equitable future.'; break;

                                            case 3 : echo 'Celebrate differences and champion equal rights for everyone.'; break;

                                        }?></p>

                                </div>

                            </div>

                        </li>

                        <?php } ?>

                    </ul>

                </div>

            </div>

        </div>

    </section> -->

       <section class="main-section create-own-ring diamond-revolution"

            style="background-image: url(<?=base_url()?>assets_new_home/img/diamond-revolution.png);">

            <div class="container">

                <div class="hadding-card h-left">

                    <div class="hl-left">

                        <p>Spark your imagination</p>

                        <h3>Diamond revolution</h3>

                        <p>Our collection is responsibly sourced and offers scintillating fire and exceptional quality.

                        </p>

                        <div class="btn-box">

                            <a href="https://www.diamondbayou.com/diamonds/natural-diamonds-search/" class="btn-theme1">Shop Natural diamonds </a>

                            <a href="https://www.diamondbayou.com/diamonds/lab-diamonds-search/" class="btn-theme">Shop lab diamonds </a>

                        </div>

                        <div class="btn-box1">

                            <a href="https://diamondbayou.com/diamonds/color-diamonds-search" class=""><img src="<?=base_url()?>assets_new_home/img/colored diamond icon.png" alt=""> Shop

                                Colored diamonds </a>

                            <a href="https://diamondbayou.com/diamonds/color-labs-diamonds-search" class=""><img src="<?=base_url()?>assets_new_home/img/colored diamond icon1.png" alt="">

                                Shop lab Colored diamonds </a>

                        </div>

                    </div>



                </div>

            </div>

        </section>



        <section class="main-section design-dreams-section pb-0">

            <div class="container">

                <div class="row">

                    <div class="col-md-12 col-lg-4">

                        <div class="design-dreams">

                            <div class="main-hadding">

                                <h4>Design</h4>

                                <h2>The Ring</h2>

                                <h4>Of Their Dreams</h4>

                            </div>

                            <p>Create a custom engagement ring, even if you’re not sure what you want.</p>

                            <ul>

                                <li>One-on-one advice from experts</li>

                                <li>Hand-selected diamonds or gems</li>

                                <li>Step-by-step guided design process</li>

                                <li>A unique ring that fits your budget</li>

                            </ul>

                            <a href="https://www.diamondbayou.com/engagement/engagement_ring_settings/0/addtoring#paginat_st" class="btn-theme1">Create my ring</a>

                            <div class="checkd-s"><?php include('./assets_new_home/img/icone/check-mark.svg');?> Your

                                satisfaction is

                                guaranteed</div>

                        </div>

                    </div>

                    <div class="col-md-12 col-lg-8">

                        <div class="image-sul">

                            <ul class="u-list-img">

                                <?php for($i=1; $i<=6; $i++){?>

                                <li><img src="<?=base_url()?>assets_new_home/img/design-ring<?= $i ?>.png" alt=""></li>

                                <?php } ?>

                            </ul>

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

        <?php /* ?>
        <section class="main-section new-now-section" >

            <div class="container">

                <div class="hadding-card">

                    <h3>New & Now</h3>

                    <p>Stay up to date on the latest styles & newest additions to the Diamond bayou Collection</p>

                </div>

                <div class="new-now">

                    <div class="new-now-body">

                        <div class="nn-items">

                            <a href="https://diamondbayou.com/diamonds/jwellery_men">

                                <div class="images">

                                    <img src="<?=base_url()?>assets_new_home/img/new-now-2.png" alt="">

                                    <h5>Mens</h5>

                                </div>

                            </a>

                        </div>

                        <div class="nn-items">

                            <a href="https://diamondbayou.com/diamonds/jwellery_women">

                                <div class="images">

                                    <img src="<?=base_url()?>assets_new_home/img/new-now-1.png" alt="">

                                    <h5>Women</h5>

                                </div>

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </section>
<?php */ ?>
          <section class="main-section client-words-section">

            <div class="container">

                <div class="hadding-card h-left">

                    <div class="hl-left">

                        <h3>Client’s Words</h3>

                        <p>Our clients love the unparalleled beauty and craftsmanship of our diamond and gold jewelry.

                        </p>

                    </div>

                    <div class="hl-right">

                        <a href="<?= base_url() ?>testimonials" class="btn-theme-icone">

                            <span>See more</span>

                            <span class="icone">

                                <?php include('./assets_new_home/img/icone/right-up.svg')?>

                            </span>

                        </a>

                    </div>

                </div>

                <div class="cw-cards">

                    <div class="client-words-slider owl-carousel owl-theme">

                        <?php for($i=1; $i<=5; $i++){?>

                        <div class="cwcb-items">

                            <div class="cwc-body">

                                <div class="cwcb-content">

                                    <h4><?= $i ?>absolutely stunning !</h4>

                                    <p>The diamond earrings I bought are absolutely stunning. They're the perfect size

                                        and

                                        sparkle beautifully.</p>

                                </div>

                                <div class="cwcdi-auther">

                                    <div class="name-dis">

                                        <h6>Laura</h6>

                                        <p>United states of america</p>

                                    </div>

                                    <div class="ratingall">

                                        <div class="rating" style="--dataVals: 8<?= $i?>%;">

                                            <span></span>

                                        </div>

                                        <i class="bi bi-patch-check-fill"></i>

                                        <p>28/5/2024</p>

                                    </div>

                                </div>

                            </div>

                        </div>



                        <?php } ?>





                    </div>

                </div>

            </div>

        </section>

        </main>

    <!-- footer section -->

    <?php include('include/footer.php');?>

    <!-- footer section -->

    <script>

        $(document).ready(function(){

            setInterval(function () {

                $('.owl-next').trigger('click');

            }, 5000);

        })

        

        

    </script>
<style>


.dual-banner {
  display: flex;
  width: 100%;
}

.banner-item {
  position: relative;
  width: 50%;
  overflow: hidden;
}

.banner-item img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

/* TEXT OVERLAY */
.banner-content {
  position: absolute;
  bottom: 40px;
  left: 40px;
  color: #000;
}

.banner-content h2 {
  font-size: 28px;
  letter-spacing: 2px;
  margin-bottom: 10px;
}

.banner-content a {
  font-size: 14px;
  text-decoration: underline;
  color: #000;
}

/* OPTIONAL HOVER EFFECT */
.banner-item:hover img {
  transform: scale(1.05);
  transition: 0.4s ease;
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .dual-banner {
    flex-direction: column;
  }

  .banner-item {
    width: 100%;
  }
}
</style>


</body>



</html>