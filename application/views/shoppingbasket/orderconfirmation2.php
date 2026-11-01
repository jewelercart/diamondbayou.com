<div class="floatl pad05 body">
  <div class="bodytop"></div>
  <div class="bodymid">
  
  
    <!-- Begin page content -->
    <div class="container">
        <div class="row mt-3">
            <!-- <div class="col-sm-4"></div> -->
            <div class="col-4 mx-auto">
                <div class="card">
                    <img class="card-imgs-top" src="https://cdn.dribbble.com/users/411286/screenshots/2619563/desktop_copy.png" alt="Card image cap" width="349" height="250">
                    <div class="card-block text-dark" style="padding: 20px;">
                        <?php if (!empty($fraud_hold)) { ?>
                        <h4 class="card-title">Order Received #<?php echo $orderid; ?></h4>
                        <p class="card-text"><strong>Your card has not been charged yet.</strong> Because this is a high-value order, we verify your identity before charging your card. Our team will contact you shortly. If we cannot verify your order within 7 days, the hold on your card is released automatically.</p>
                        <p class="card-text">Your order will ship via USPS Registered Mail to your nearest post office. Please bring a government photo ID that matches the name on the order.</p>
                        <?php } else { ?>
                        <h4 class="card-title">Payment Successful #<?php echo $orderid; ?></h4>
                        <p class="card-text">We received your payment on your purchase, check your email for more information.</p>
                        <?php } ?>
                        <a href="<?php echo site_url('/'); ?>" class="btn btn-info btn-sm float-right">Go Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div> 
  
  </div>
 <div class="bodybottom"></div>
</div>