<style>
    p, .mk-box-icon-2-content {
        font-size: 16px;
        color: #777777;
        line-height: 1.66em;
    }
    .mk-contact-form-wrapper .text-input,
    .mk-contact-form-wrapper .mk-textarea {
        box-sizing: border-box;
        width: 100%;
        margin-bottom: 10px;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 3px;
        font-family: inherit;
        font-size: 14px;
        color: #333;
        background-color: #fff;
    }
    .mk-contact-form-wrapper .mk-form-row .text-input.half {
        width: 49.7%;
    }
    .mk-contact-form-wrapper .mk-textarea {
        height: 80px;
        resize: vertical;
    }
</style>

<div id="theme-page" role="main" itemprop="mainContentOfPage">
    <div class="mk-main-wrapper-holder">
        <iframe src="https://maps.google.com/maps?width=100%25&amp;height=600&amp;hl=en&amp;q=260%20Peachtree%20Street%20Northeast%20Atlanta%20Georgia%2030303+(Diamond%20Bayou)&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed" width="100%" height="400" frameborder="0" style="border:0" allowfullscreen></iframe>
        <div id="mk-page-id-4758" class="theme-page-wrapper mk-main-wrapper full-layout no-padding mk-grid vc_row-fluid">
            <div class="theme-content no-padding" itemprop="mainContentOfPage">
            </div>
        </div>
        <br>
    </div>
    <div class="mk-main-wrapper-holder">
        <div class="theme-page-wrapper full-layout mk-grid vc_row-fluid no-padding">
            <div class="theme-content no-padding">
                <div class="clearboth"></div>
            </div>
        </div>
    </div>
    <div id="mk-page-section-5b6c830f101d1" data-intro-effect="false" class="full-width-5b6c830f101d1  full-height-false mk-page-section self-hosted mk-blur-parent mk-shortcode  ">
        <div class="mk-video-color-mask"></div>
        <div class="background-clipper"></div>
        <div class="mk-grid vc_row-fluid page-section-content">
            <div class="mk-padding-wrapper">
                <div style="" class="vc_col-sm-12 wpb_column column_container ">
                    <h2 style="font-size: 20px;text-align:center;color: #3b3b3b;font-style:inherit;font-weight:bold;padding-top:0px;padding-bottom:0px; text-transform:initial;letter-spacing:3px;" id="fancy-title-5b6c830f10c53" class="mk-shortcode mk-fancy-title fancy-title-align-center simple-style "><span style="">We’d love to hear from you!</span></h2>
                    <div class="clearboth"></div>
                </div>
            </div>
            <div class="clearboth"></div>
        </div>
        <div class="clearboth"></div>
    </div>
    <div class="mk-main-wrapper-holder">
        <div class="theme-page-wrapper no-padding full-layout mk-grid vc_row-fluid row-fluid">
            <div class="theme-content no-padding">
                <div class="wpb_row vc_row  vc_row-fluid  mk-fullwidth-false  attched-false vc_row-fluid">
                    <div style="" class="vc_col-sm-4 wpb_column column_container ">
                        <h2 style="font-size: 16px;text-align:left;color: #3d3d3d;font-style:inherit;font-weight:bold;padding-top:0px;padding-bottom:0px; text-transform:initial;letter-spacing:1px;" id="fancy-title-5b6c830f11813" class="mk-shortcode mk-fancy-title fancy-title-align-left simple-style "><span style="">Our location</span></h2>
                        <div class="clearboth"></div>
                        <div style="padding: 15px 0 20px; width: 15px " class="mk-divider mk-shortcode custom-width left thin_solid ">
                            <div class="divider-inner" style="border-top-color:#363636;border-top-width:2px;"></div>
                        </div>
                        <div class="clearboth"></div>
                        <div style="text-align: left;" class="mk-text-block true">
                            <p>Diamond Bayou
                                <br> 260 Peachtree Street Northeast
                                <br> Atlanta, Georgia 30303
                                <br> United States
                                <br> Email: <a href="mailto:help@diamondbayou.com">help@diamondbayou.com</a>
                                <br> Phone: <a href="tel:+14044424876">+1 404 442 4876</a>
                            </p>
                            <div class="clearboth"></div>
                        </div>
                        <div class="clearboth"></div>
                        <div class="mk-shortcode mk-padding-shortcode" style="height:60px"></div>
                        <div class="clearboth"></div>
                    </div>
                    <div style="" class="vc_col-sm-8 wpb_column column_container ">
                        
                        <?php if ($msg_notify == 0){
                          // nothing
                        }else if ($msg_notify == 1){ ?>
                          <div class="alert alert-success alert-dismissable">
                              <a class="close" href="#" data-dismiss="alert" aria-label="close">&times;</a>    
                                <?= $msg ?>
                            </div>
                            <hr>
                        <?php 
                        }else if ($msg_notify == 2){ ?>
                          <div class="alert alert-danger alert-dismissable">
                              <a class="close" href="#" data-dismiss="alert" aria-label="close">&times;</a>    
                                <?= $msg ?>
                            </div>
                            <hr>
                        <?php
                        } 
                            ?>
                        <div class="mk-contact-form-wrapper mk-shortcode contact-dark outline-style ">
                            <form class="mk-contact-form" method="post" enctype="multipart/form-data">
                                <div class="mk-form-row">
                                    <input placeholder="Your Name" required="required" name="cont_fname" class="text-input half" value=""  type="text">
                                    <input placeholder="Your Email" required="required" name="cont_email" class="text-input half" value=""  type="email">
                                </div>
                                <div class="mk-form-row">
                                    <input placeholder="Phone" required="required" name="cont_pno" class="text-input half" value=""  type="text">
                                    <input placeholder="How did you hear about us?" required="required" name="cont_hear" class="text-input half" value=""  type="text">
                                </div>
                                <div class="mk-form-row">
                                    <textarea required="required" placeholder="Your message*" name="cont_desc" class="mk-textarea" ></textarea>
                                </div>
                                <div class="mk-form-row">
                                    <button type="submit" class="mk-progress-button contact-outline-submit outline-btn-dark" data-style="move-up">
                                        <span class="mk-progress-button-content">Submit</span>
                                        <span class="mk-progress">
										<span class="mk-progress-inner"></span>
                                        </span>
                                        <span class="state-success"><i class="mk-moon-checkmark"></i></span>
                                        <span class="state-error"><i class="mk-moon-close"></i></span>
                                    </button>
                                </div>
                            </form>
                            <div class="clearboth"></div>
                        </div>
                        <div class="clearboth"></div>
                        <div class="mk-shortcode mk-padding-shortcode" style="height:60px"></div>
                        <div class="clearboth"></div>
                    </div>
                </div>
                <div class="wpb_row vc_row  vc_row-fluid  mk-fullwidth-false  attched-false vc_row-fluid">
                    <div style="" class="vc_col-sm-12 wpb_column column_container ">

                    </div>
                </div>
                <div class="clearboth"></div>
            </div>

            <div class="clearboth"></div>
        </div>
        <div class="clearboth"></div>
    </div>
</div>
<script type='text/javascript' src='<?php echo SITE_URL; ?>wnydiamonds/wp-content/themes/jupiter/js/min/scripts-vendors-ck5010.js?ver=4.9.8'></script>