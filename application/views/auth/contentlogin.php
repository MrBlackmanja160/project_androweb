<div id="page-container" class="fade">
        <!-- begin login -->
        <div class="login login-v2" data-pageload-addclass="animated fadeIn">
            <!-- begin brand -->
            <div class="login-header">
                <div class="brand">
                    <b><?php echo $idt["juduldepan"]; ?></b> <?php echo $idt["head"]; ?>
                    <small><?php echo $idt["judul"]; ?></small>
                </div>
                <div class="icon">
                    <i class="fa fa-lock"></i>
                </div>
            </div>
            <!-- end brand -->
            <!-- begin login-content -->
            <div class="login-content">
                    <div class="form-group m-b-20">
                        <input tabindex="1" name="username" id="username" required type="text" class="form-control form-control-lg go" data-akhir='T'
                            placeholder="Username" required autocomplete="off" />
                    </div>
                    <div class="form-group m-b-20">

                        <input tabindex="2" name="password" id="password" required type="password"
                            class="form-control form-control-lg" placeholder="Password" required 
                            autocomplete="off" readonly onfocus="$(this).removeAttr('readonly');" />
                            <input name="password_entry" id="password_entry" required type="hidden" />    
                        <span id="shpassword"
                            style="position:relative;margin-top:-30px;float:right;margin-right:10px;cursor:pointer"
                            toggle="#password" class="fa fa-eye fa-lg toggle-password pull-right"></span>
                    </div>

                    <div class="login-buttons">
                        <button id="checklogin" type="button" class="btn btn-success btn-block btn-lg">Log in</button>
                    </div>

            </div>
            <!-- end login-content -->
        </div>
        <!-- end login -->

       


    </div>

   
    <!-- end page container -->