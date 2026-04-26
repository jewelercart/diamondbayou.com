<style>
  .divider {
    position: relative;
    height: 100%;
    border-left: 1px solid #ccc;
  }
  .divider span {
    position: absolute;
    top: 50%;
    left: -12px;
    transform: translate(-50%, -50%);
    background-color: #fff;
    padding: 0 10px;
    font-weight: bold;
    color: #888;
  }
  
  .custom-checkbox {
    width: 1.5rem;
    height: 1.5rem;
    cursor: pointer;
  }

  .custom-checkbox:checked {
    background-color: #000;
    border-color: #000;
  }

  .custom-checkbox:checked:after {
    content: "";
    display: block;
    width: 0.4rem;
    height: 0.8rem;
    border: solid #fff;
    border-width: 0 0.2rem 0.2rem 0;
    transform: rotate(45deg);
    position: relative;
    top: 0.1rem;
    left: 0.45rem;
  }

  @media (max-width: 768px) {
    .divider {
      display: none;
    }
  }
</style>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="row">
        <!-- Sign Up Section -->
        <div class="col-md-5 mb-5 mb-md-0 me-5">
          <h3 class="text-center mb-2">SIGN UP</h3>
          <span class="text-center mb-4 ms-5" style="font-weight:400; font-size:20px;">Sign up for your Diamond Bayou Account</span>
          <a href="<?= base_url('account/googlelogin') ?>" class="btn btn-white border border-black w-100 btn-lg my-4 mt-5 rounded-0 fs-6 py-3 text-black">
            <img src="https://developers.google.com/identity/images/g-logo.png" width="20" class="me-2">
            Continue with Google
          </a>

          <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

          <form method="post" action="<?= base_url('account/register') ?>">
            <div class="mb-3">
              <label class="mb-3 mt-4">First Name</label>
              <input type="text" name="fname" class="form-control form-control-lg py-3 rounded-0" placeholder="John" value="<?= set_value('fname') ?>" required>
            </div>
            <div class="mb-3">
              <label class="mb-3 mt-4">Last Name</label>
              <input type="text" name="lname" class="form-control form-control-lg py-3 rounded-0" placeholder="Daniel" value="<?= set_value('lname') ?>" required>
            </div>
            <div class="mb-3">
              <label class="mb-3 mt-4">Email</label>
              <input type="email" name="e_mail" class="form-control form-control-lg py-3 rounded-0" placeholder="johndoe@gmail.com" value="<?= set_value('e_mail') ?>" required>
            </div>
            <div class="mb-3">
              <label class="mb-3 mt-4">Password</label>
              <input type="password" name="password" class="form-control form-control-lg py-3 mb-1 rounded-0" required>
              <span class="text-muted" style="font-size:14px;">Password are case sensitive and must be at least 6 characters long</span>
            </div>
            <div class="mb-3">
              <label class="mb-3 mt-4">Confirm Password</label>
              <input type="password" name="cnf_password" class="form-control form-control-lg py-3 rounded-0" required>
            </div>
            <div class="form-check mb-3">
              <input class="form-check-input custom-checkbox" type="checkbox" required>
              <label class="form-check-label small ms-3">
                <span class="text-muted" style="font-size: 15px;">
                  Your privacy is important to us. By Clicking "Create Account", you agree to our 
                  <a href="#" style="color: #000; text-decoration: underline;">Terms</a> and 
                  <a href="<?php echo config_item('base_url') ?>site/page/privacypolicy" style="color: #000; text-decoration: underline;">Privacy Policy</a>
                </span>
              </label>
            </div>
            <button type="submit" class="btn btn-primary w-100 btn-lg rounded-0 fs-6 py-3" style="background:#0C4C7F;">Create Account</button>
            <button type="submit" class="btn btn-white border border-black w-100 btn-lg my-4 rounded-0 fs-6 py-3 text-black">Continue as guest</button>
            <div class="text-center mt-2 small">
              ALREADY HAVE AN ACCOUNT? <a href="#" class="text-primary">SIGN IN HERE</a>
            </div>
          </form>
        </div>

        <!-- Divider -->
        <div class="col-md-1 d-none d-md-flex justify-content-center">
          <div class="divider w-50"><span class="ms-3">OR</span></div>
        </div>

        <!-- Sign In Section -->
        <div class="col-md-5">
          <h3 class="text-center mb-2">SIGN IN</h3>
           <span class="d-block text-center mb-4" style="font-weight:400; font-size:20px;">If you have a Diamond Bayou customer account, please sign in.</span>

          <a href="<?= base_url('account/googlelogin') ?>" class="btn btn-white border border-black w-100 btn-lg my-4 mt-5 rounded-0 fs-6 py-3 text-black">
            <img src="https://developers.google.com/identity/images/g-logo.png" width="20" class="me-2">
            Continue with Google
          </a>

          <?php if (!empty($loginerror)) : ?>
            <div class="alert alert-danger"><?= $loginerror ?></div>
          <?php endif; ?>

          <form action="<?= site_url('account/membersignin2') ?>" method="post">
            <div class="mb-3">
              <label class="mb-3 mt-4">Email</label>
              <input type="email" name="username" class="form-control form-control-lg py-3 rounded-0" placeholder="johndoe@gmail.com" value="<?= set_value('username') ?>" required>
            </div>
            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-3 mt-4">
                <label class="mb-0">Password</label>
                <a href="<?php echo config_item('base_url') ?>account/forgetpass" class="small">Forgot Password?</a>
              </div>
              <input type="password" name="password" class="form-control form-control-lg py-3 rounded-0" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 btn-lg rounded-0 fs-6 py-3 mt-3" style="background:#0C4C7F;">Sign In</button>
          </form>

          <div class="text-center mt-3 small">
            DON'T HAVE AN ACCOUNT? <a href="#" class="text-primary">CREATE ACCOUNT</a>
          </div>
        </div>
      </div>

      <!-- Bottom Benefits Section -->
      <div class="row mt-5 lh-lg">
        <p class="text-muted">Enjoy the benefits of a Diamond Bayou account</p>
        <ul class="list-unstyled">
          <li>
              <strong>✓ Easy access</strong>  <br> 
              <span class="text-muted ms-3">Save products and find them easily</span>
          </li>
          <li>
              <strong>✓ Faster checkout</strong> <br>
              <span class="text-muted ms-3">Save your shipping info</span>
          </li>
          <li>
              <strong>✓ Exclusive offers</strong> <br> 
              <span class="text-muted ms-3">Receive email discounts & shopping upgrades</span>
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>
