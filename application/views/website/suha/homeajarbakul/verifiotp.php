
  <body>
    <!-- Preloader-->
    <div class="preloader" id="preloader">
      <div class="spinner-grow text-secondary" role="status">
        <div class="sr-only">Loading...</div>
      </div>
    </div>
    <!-- Login Wrapper Area-->
    <div class="login-wrapper d-flex align-items-center justify-content-center text-center">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-12 col-sm-9 col-md-7 col-lg-6 col-xl-5">
            <div class="text-start px-4">
              <h5 class="mb-1 text-white">Verify Email</h5>
              <p class="mb-9 text-white">Enter the OTP code sent to<strong class="ms-1"><?php echo $email ?></strong></p>
            </div>
            <!-- OTP Verify Form-->
            <div class="otp-verify-form mt-5 px-4">
              <form id="formOtp" method="POST">
              <input  id="idbrand" name="idbrand" type="hidden" value="<?php echo $idbrand ?>">
                <div id="inputotp" class="d-flex justify-content-between mb-5">
                

                  <input class="form-control" id="satu" name="satu" type="text" value="" placeholder="-" maxlength="1">
                  <input class="form-control" id="dua" name="dua" type="text" value="" placeholder="-" maxlength="1">
                  <input class="form-control" id="tiga" name="tiga" type="text" value="" placeholder="-" maxlength="1">
                  <input class="form-control" id="empat" name="empat" type="text" value="" placeholder="-" maxlength="1">
                </div>
                <button id="btnOtp" class="btn btn-warning btn-lg w-100" type="submit">Verify &amp; Proceed</button>
              </form>
            </div>
            <!-- Term & Privacy Info-->
            <div class="login-meta-data px-4">
              <p class="mt-3 mb-0">Don't received the OTP?<span class="otp-sec ms-1 text-white" id="resendOTP"></span></p>
            </div>
          </div>
        </div>
      </div>
    </div>
   