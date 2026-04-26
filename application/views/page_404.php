<style>
    .banner-bottom  .col-md-6{
    padding-right: 0px;
    padding-left: 0px;
    }
    .first-bottom{
        padding-top: 5em
    }
    .last-bottom{
        padding-bottom: 5em
    }
    
    .first_bottom_right{
        padding-top: 5em;
    }

    .first_bottom_right p {
        padding: 2em 0 0em 0;
        font-size: 17px;
        line-height: 23px;
    }
    
    .first_bottom_right a{
        color: #222222;
        text-transform: uppercase;
        display: inline-block;
        border: solid 1px #999999;
        padding:10px 50px;
        font-size: 12px;
        border-bottom: solid 2px #999999;
    }
    
    html, body, div, span, applet, object, iframe, h1, h2, h3, h4, h5, h6, p, blockquote, pre, a, abbr, acronym, address, big, cite, code, del, dfn, em, font, img, ins, kbd, q, s, samp, small, strike, strong, sub, sup, tt, var, b, u, i, center, dl, dt, dd, ol, ul, li, fieldset, form, label, legend, table, caption, tbody, tfoot, thead, tr, th, td{background:none repeat scroll 0 0 rgba(0, 0, 0, 0);border:0 none;margin:0;padding:0;vertical-align:calc();}
</style>

<div class="banner-bottom first-bottom">
    <center>
        <div class="container row" aria-hidden="false">
        <div class="col-md-6 agileits_banner_bottom_left">
            <img src="<?= SITE_URL ?>images/jewelercart_images/image1.jpg" alt="image1" class="img-responsive">
        </div>
        <div class="col-md-6 first_bottom_right">
            <h1 style="font-size:80px;">404</h1>
            <h1>This Page Not Found!</h1>
            <p>
                <?php
                $link_last_seg  = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
                echo '<h4>Requested URL:<br> '.$link_last_seg.' </h4>';
                ?>
                </p> 
                 <a href="<?= SITE_URL ?>">Back To Home</a> OR
                <a href="<?= SITE_URL ?>diamonds/search/true">Design Your Own</a> 
                </p>
        </div>
        <div class="clearfix"> </div>
    </div>
    </center>
</div>