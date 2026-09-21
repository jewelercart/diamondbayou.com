<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-BVZP6XRWLC"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-BVZP6XRWLC');
  </script>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Diamond Bayou — Reseller Application</title>
  <?php $this->load->view(AFFILIATE_CSS); ?>
</head>
<body>
 
<?php $this->load->view(AFFILIATE_HEADER); ?>
<div class="wrap">
    <?php if(isset($account_eror) && !is_null($account_eror)){ ?>
          <div class="alert danger-alert">
            <strong>Sorry!</strong>
            <div>
              <?php echo $account_eror; ?>
            </div>
            <!-- <span class="closebtn">&times;</span> -->
          </div>
          <?php } ?>
    <div class="crumbs">Home ▸ Reseller Program ▸ Application</div>
    <div class="grid">
      
      <!-- Main -->
        <section class="panel">
    <form method="POST" id="p390" action="<?php echo $account_link; ?>">
    <h1 id="stepTitle">Account Information</h1>
    <p class="muted m-0" id="stepSub=title">
        Please fill out this form to complete your affiliate application.
    </p>

    <div class="steps" aria-label="Progress">
        <div class="step active" data-step="1"><div class="dot">1</div> Step 1: Account</div>
        <div class="step" data-step="2"><div class="dot">2</div> Step 2: Account Admin</div>
        <div class="step" data-step="3"><div class="dot">3</div> Step 3: Billing &amp; Tax</div>
        <!-- <div class="step"><div class="dot">4</div> Step 4: Review</div> -->
        <!-- <div class="step"><div class="dot">5</div> Step 5: Review</div> -->
    </div>

    <div class="callout">
        If you already have an Impact account, please click the button below.
    </div>
    <div style="margin:10px 0 16px;display:flex;gap:10px;flex-wrap:wrap">
        <a class="btn btn-outline" href="<?php echo SITE_URL; ?>affiliate/account_signin">I already have an account</a>
        <!-- <button class="btn" id="previewBtn" type="button">▶ Preview Page</button> -->
    </div>

    <!-- STEP 1 FORM -->
    <div id="step1Form">
        <div class="row2">
            <div class="field">
                <label for="affiliate_language">Language</label>
                <select id="affiliate_language" name="affiliate_language" required="">
                    <option selected="selected" value="en_US">English (United States)</option>
										<option value="en_CA">English (Canada)</option>
                </select>
                <div class="help">This is a Beta feature.</div>
            </div>
            <div class="field">
                <label for="account_name">Account Display Name</label>
                <input id="account_name" name="account_name" type="text" placeholder="Your brand or full name" required="">
                <div class="help">Enter your account display name (or your name if an individual).</div>
            </div>
        </div>

        <div class="field">
            <label for="website_url">Website</label>
            <input id="website_url" name="website_url" type="url" placeholder="http://www.domain.com" pattern="https?://.+">
            <div class="help">(i.e. http://www.domain.com)</div>
        </div>

        <div class="row3">
            <div class="field">
                <label for="affiliate_country">Country</label>
                <select id="affiliate_country" name="affiliate_country" required="">
                    <option selected="selected" value="US">United States</option>
										<option value="CANADA">Canada</option>
                </select>
                <div class="help">Please select your primary country of operation.</div>
            </div>
            <div class="field">
                <label for="bankLocation">Bank Location Country</label>
                <select id="bankLocation" name="bankLocation" required="">
                    <option value="US" selected="selected">United States</option>
										<option value="CANADA">Canada</option>
                </select>
                <div class="help">
                    Determines payout currencies and financial reporting.
                </div>
            </div>
            <div class="field">
                <label for="currency">Currency</label>
                <select id="currency" name="currency" required="">
                    <option selected="selected" value="USD">USD US Dollar</option>
                    <option value="AUD">AUD Australian Dollar</option>
                    <option value="EUR">EUR Euro</option>
                    <option value="GBP">GBP Sterling</option>
                </select>
                <div class="help">
                    Payments will be sent in this currency. This setting is permanent after approval.
                </div>
            </div>
        </div>

        <div class="field">
            <label for="timeZone">Timezone</label>
            <select id="timeZone" name="timeZone" required="">
                <option selected="selected" value="America/Los_Angeles">(GMT -08:00) Pacific Time (US &amp; Canada); Tijuana</option>
                <option value="America/Guatemala">(GMT -06:00) Central America</option>
                <option value="America/Chicago">(GMT -06:00) Central Time (US &amp; Canada)</option>
                <option value="America/Mexico_City">(GMT -06:00) Guadalajara, Mexico City, Monterrey</option>
                <option value="America/New_York">(GMT -05:00) Eastern Time (US &amp; Canada)</option>
                <option value="America/Indiana/Indianapolis">(GMT -05:00) Indiana (East)</option>
            </select>
            <div class="help">
                This will be used for scheduling and reporting. WARNING: changing timezone may cause reporting offset.
            </div>
        </div>

        <div class="row2">
            <div class="field">
                <label for="street">Street Address 1</label>
                <input id="street" name="street" type="text" required="">
            </div>
            <div class="field">
                <label for="street2">Street Address 2</label>
                <input id="street2" name="street2" type="text">
            </div>
        </div>

        <div class="row3">
            <div class="field">
                <label for="city">City</label>
                <input id="city" name="city" type="text" required="">
            </div>
            <div class="field">
                <label for="state">State</label>
                <select id="state" name="state" required="">
                    <option value="ALABAMA" selected="selected">Alabama</option>
                    <option value="ALASKA">Alaska</option>
                    <option value="ARIZONA">Arizona</option>
                    <option value="ARKANSAS">Arkansas</option>
                    <option value="CALIFORNIA">California</option>
                    <option value="COLORADO">Colorado</option>
                    <option value="CONNECTICUT">Connecticut</option>
                    <option value="DELAWARE">Delaware</option>
                    <option value="DISTRICTOFCOLUMBIA">District of Columbia</option>
                    <option value="FLORIDA">Florida</option>
                    <option value="GEORGIA">Georgia</option>
                    <option value="HAWAII">Hawaii</option>
                    <option value="IDAHO">Idaho</option>
                    <option value="ILLINOIS">Illinois</option>
                    <option value="INDIANA">Indiana</option>
                    <option value="IOWA">Iowa</option>
                    <option value="KANSAS">Kansas</option>
                    <option value="KENTUCKY">Kentucky</option>
                    <option value="LOUISIANA">Louisiana</option>
                    <option value="MAINE">Maine</option>
                    <option value="MARYLAND">Maryland</option>
                    <option value="MASSACHUSETTS">Massachusetts</option>
                    <option value="MICHIGAN">Michigan</option>
                    <option value="MINNESOTA">Minnesota</option>
                    <option value="MISSISSIPPI">Mississippi</option>
                    <option value="MISSOURI">Missouri</option>
                    <option value="MONTANA">Montana</option>
                    <option value="NEBRASKA">Nebraska</option>
                    <option value="NEVADA">Nevada</option>
                    <option value="NEWHAMPSHIRE">New Hampshire</option>
                    <option value="NEWJERSEY">New Jersey</option>
                    <option value="NEWMEXICO">New Mexico</option>
                    <option value="NEWYORK">New York</option>
                    <option value="NORTHCAROLINA">North Carolina</option>
                    <option value="NORTHDAKOTA">North Dakota</option>
                    <option value="OHIO">Ohio</option>
                    <option value="OKLAHOMA">Oklahoma</option>
                    <option value="OREGON">Oregon</option>
                    <option value="PENNSYLVANIA">Pennsylvania</option>
                    <option value="RHODEISLAND">Rhode Island</option>
                    <option value="SOUTHCAROLINA">South Carolina</option>
                    <option value="SOUTHDAKOTA">South Dakota</option>
                    <option value="TENNESSEE">Tennessee</option>
                    <option value="TEXAS">Texas</option>
                    <option value="UTAH">Utah</option>
                    <option value="VERMONT">Vermont</option>
                    <option value="VIRGINISLANDS">Virgin Islands</option>
                    <option value="VIRGINIA">Virginia</option>
                    <option value="WASHINGTON">Washington</option>
                    <option value="WESTVIRGINIA">West Virginia</option>
                    <option value="WISCONSIN">Wisconsin</option>
                    <option value="WYOMING">Wyoming</option>
                    <option value="AAMILITARY">Americas Forces</option>
                    <option value="AEMILITARY">Europe, Middle East, Canada, Africa and Canada Forces</option>
                    <option value="APMILITARY">Pacific Forces</option>
                    <option value="OTHER">Other</option>
                </select>
            </div>
            <div class="field">
                <label for="postCode">Zip/Postal Code</label>
                <input id="postCode" name="postCode" type="text" required="">
            </div>
        </div>

        <div class="row2">
            <div class="field">
                <label for="companyPhone">Phone Number</label>
                <input id="companyPhone" name="companyPhone" type="tel" placeholder="(xxx) xxx-xxxx" required="">
                <div class="help">United States</div>
            </div>
            <div class="field"></div>
        </div>

        <div class="actions">
            <button class="btn btn-gold" type="submit">Continue</button>
        </div>
    </div>

    <!-- STEP 2 FORM -->
    <div id="step2Form" style="display:none">
        <div class="field">
            <label>Step 2: Account Administrator Information</label>
            <div class="help">
                This is your live preview of the HTML design.
            </div>
        </div>

        <div class="row2">
            <div class="field">
                <label for="firstName">First Name</label>
                <input id="firstName" name="firstName" type="text" required="">
            </div>
            <div class="field">
                <label for="lastName">Last Name</label>
                <input id="lastName" name="lastName" type="text" required="">
            </div>
        </div>

        <div class="row2">
            <div class="field">
                <label for="emailAddress1">Email Address</label>
                <input id="emailAddress1" name="emailAddress1" type="email" required="">
            </div>
            <div class="field">
                <label for="emailAddress2">Confirm Email Address</label>
                <input id="emailAddress2" name="emailAddress2" type="email" required="">
            </div>
        </div>

        <div class="field">
            <label for="userName">Username</label>
            <input id="userName" name="userName" type="text" minlength="6" required="">
            <div class="help">Min 6 characters.</div>
        </div>

        <div class="row2">
            <div class="field">
                <label for="password1">Password</label>
                <input id="password1" name="password1" type="password" minlength="8" required="">
                <div class="help">
                    Min 8 characters and contain at least 1 digit and 1 symbol.
                </div>
            </div>
            <div class="field">
                <label for="password2">Confirm Password</label>
                <input id="password2" name="password2" type="password" minlength="8" required="">
            </div>
        </div>

        <div class="actions">
            <button class="btn btn-outline" type="button" id="backToStep1">← Back</button>
            <button class="btn btn-gold" type="submit">Continue</button>
        </div>
    </div>

    <!-- STEP 3 FORM -->
    <div id="step3Form" style="display:none">
        <div class="field">
            <label>Step 3: Billing &amp; Tax Information</label>
            <!-- <div class="help">
                Enter your payment details and tax information. Your card will be charged <strong>$49.99/month</strong> by Diamond Bayou.
            </div> -->
        </div>

        <div class="field">
            <label>Subscription</label>
            <div class="callout">
              <strong>Diamond Bayou Reseller Program</strong><br>
              $49.99/month, billed automatically until you cancel.
            </div>
        </div>

        <div class="field">
            <label>Credit Card Information</label>
        </div>
        <div id="paymentSection">
        <div class="row2">
            <div class="field">
                <label for="name_on_card">Name on Card</label>
                <input type="text" placeholder="John Doe" maxlength="20" id="name_on_card" name="name_on_card">
            </div>
            <div class="field">
                <label for="card_number">Card Number</label>
                <input id="card_number" name="card_number" type="text" inputmode="numeric" maxlength="19" placeholder="•••• •••• •••• ••••" required="">
            </div>
        </div>

        <div class="row3" >
          <input type="hidden" name="payableAmount" value="30">
            <input type="hidden" name="card_type" id="card_type" value=""/>
						<input type="hidden" name="odrID" id="odrID" value=""/>
            <div class="field">
                <label for="expiry_month">Expiry Month</label>
                <input type="text" placeholder="MM" maxlength="5" id="expiry_month" name="expiry_month">
            </div>
            <div class="field">
                <label for="expiry_year">Expiry Month</label>
                <input type="text" placeholder="YYYY" maxlength="5" id="expiry_year" name="expiry_year">
            </div>
            <div class="field">
                <label for="cvv">CVV</label>
                <input id="cvv" name="cvv" type="text" inputmode="numeric" maxlength="4" placeholder="CVC" required="">
            </div>
            <div class="field">
                <label>&nbsp;</label>
                <div class="note">Your payment details are encrypted and processed securely.</div>
            </div>
        </div>
        </div>
        <div class="field">
            <label>Tax Information</label>
            <div class="help">
                Provide either a Tax ID (EIN) for a business or a Social Security Number for individual tax reporting.
            </div>
        </div>

        <!-- <div class="row2">
            <div class="field">
                <label for="ein">Tax ID (EIN)</label>
                <input id="ein" name="ein" type="text" placeholder="##-#######">
            </div>
            <div class="field">
                <label for="ssn">Social Security Number</label>
                <input id="ssn" name="ssn" type="text" placeholder="###-##-####">
            </div>
        </div> -->

        <div class="field">
            <label>
                <input type="checkbox" id="agree" required="" style="width:auto;display:inline-block;margin-right:6px;">
                I agree to the <a href="#">Terms &amp; Conditions</a>.
            </label>
        </div>

        <div class="actions">
            <button class="btn btn-outline" type="button" id="backToStep2">← Back</button>
            <button class="btn btn-gold" id="cardSubmitBtn" type="submit">Pay Now</button>
        </div>
    </div>
    </form>
</section>



      <!-- Aside -->
      <aside class="aside">
        <div class="card">
          <strong>Need Help?</strong>
          <p class="muted">
            Chat with our team, email
            <a href="mailto:resellers@jewelercart.com">resellers@jewelercart.com</a>,
            or call <strong><?=AFFILIATE_PHONE?></strong>.
          </p>
        </div>
        <div class="card">
          <strong>Why Join?</strong>
          <ul style="margin:8px 0 0; padding-left:18px; color:var(--muted)">
            <li>Affiliate website built for you</li>
            <li>20M+ products in catalog</li>
            <li>No inventory or shipping</li>
            <li>Weekly trainings & payouts</li>
          </ul>
        </div>
      </aside>
    </div>
  </div>

  <!-- Modal Preview -->
  <div class="modal" id="previewModal" aria-hidden="true" role="dialog">
    <div class="modal-card">
      <div class="modal-head">
        <strong>Reseller Application Preview</strong>
        <button class="btn btn-outline" id="closeModal" type="button">✕</button>
      </div>
      <div class="modal-body">
        <!-- Replace with a video/iframe as desired -->
        <div class="preview">
          This is a live preview modal. Replace with an iframe (YouTube/Loom) or keep as-is.
        </div>
      </div>
    </div>
  </div>

<?php $this->load->view(AFFILIATE_SCRIPT); ?>
</body>
</html>
