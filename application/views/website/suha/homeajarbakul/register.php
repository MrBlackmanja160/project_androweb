
            <!-- Register Form-->
            <div class="register-form mt-5 px-4">
            <?php
                    // $attr = array('class' => 'form-horizontal', 'id' => 'formM7', 'autocomplete' => 'off');
                    // echo form_open('', $attr);
            ?>
              <form id="formM7" method="POST">
              <!-- <form method="post" name="frm" id="formM7"> -->
                <div class="form-group text-start mb-4"><span>Username</span>
                  <label for="username"><i class="lni lni-user"></i></label>
                  <input class="form-control" id="username" name="username" type="text" required>
                </div>
                <div class="form-group text-start mb-4"><span>Email</span>
                  <label for="email"><i class="lni lni-envelope"></i></label>
                  <input class="form-control" id="email" name="email" type="email" required>
                </div>
                <div class="form-group text-start mb-4"><span>Nama Lengkap</span>
                  <label for="namalengkap"><i class="lni lni-checkbox"></i></label>
                  <input class="form-control" id="namalengkap" name="namalengkap" type="namalengkap" required>
                </div>
                <div class="form-group text-start mb-4"><span>No Telp</span>
                  <label for="notelp"><i class="lni lni-phone"></i></label>
                  <input class="form-control" id="notelp" name="notelp" type="text" required>
                </div>
                <div class="form-group text-start mb-4"><span>Password</span>
                  <label for="password"><i class="lni lni-lock"></i></label>
                  <input class="input-psswd form-control" id="password" name="password" type="password" required>
                </div>
                <div class="form-group text-start mb-4"><span>Repassword</span>
                  <label for="repassword"><i class="lni lni-lock"></i></label>
                  <input class="input-psswd form-control" id="repassword" name="repassword" type="password" required>
                </div>
                <button id="btM7" type="submit" class="btn btn-success btn-lg w-100">Sign Up</button>
              </form>
            </div>
            <!-- Login Meta-->
            <div class="login-meta-data">
              <p class="mt-3 mb-0">Already have an account?<a class="ms-1" href="<?php echo base_url()?>login">Sign In</a></p>
            </div>
          </div>
        </div>
      </div>
    </div>
   