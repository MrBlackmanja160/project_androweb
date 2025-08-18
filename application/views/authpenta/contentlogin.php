<div id="page-container" class="fade">
    <!-- begin login -->
    <div class="login " data-pageload-addclass="animated fadeIn">
        <!-- begin brand -->
        <div class="login-header">
            <div class="brand">
                <!-- <b><?php echo $idt["juduldepan"]; ?></b> <?php echo $idt["head"]; ?>
                    <small><?php echo $idt["judul"]; ?></small> -->
            </div>
            <!-- <div class="icon">
                    <i class="fa fa-lock"></i>
                </div> -->
        </div>
        <!-- end brand -->
        <!-- begin login-content -->
        <style>
        body {
            background-color: #fafafa;
        }

        .container {
            margin: 150px auto;
        }

        .captcha-box {
            border-radius: 5px;
            border: 2px solid;
            padding: 2rem;
            max-width: 400px;
            margin: 20px 0;
        }

        #canvas {
            width: 200px;
            height: 60px;
        }

        ::placeholder {
            color: white;
            opacity: 1; /* Firefox */
            }

            :-ms-input-placeholder { /* Internet Explorer 10-11 */
            color: white;
            }

            ::-ms-input-placeholder { /* Microsoft Edge */
            color: white;
            }
        </style>
        <div class="login-content">
            <div class="card card-inverse bg-gradient-white text-center col-md-12" style="font-size:60px;">
                <div class="card-block">
                <div class="form-group m-b-20">
                <input onkeypress='return isNumber(event)' name="niklogin" id="niklogin" maxlength="16" required type="text" style='font-color:white' class="form-control form-control-lg"
                     placeholder="Isikan NIK Anda" required  />
            </div>
                    <div class="captcha-box">
                        <canvas id="canvas"></canvas>
                        <input placeholder="Isikan Kode Captcha" name="code" class="form-control form-control-lg">
                        <br>
                        <div class="login-buttons">
                        <button id="valid" type="button" class="btn btn-warning btn-block btn-lg">Masuk</button>
                    </div>
                    </div>
                </div>
            </div>




          

        </div>
        <!-- end login-content -->
    </div>
    <!-- end login -->

    <ul class="login-bg-list clearfix">
        <li class="active"><a href="javascript:;" data-click="change-bg"
                data-img="<?php echo base_url();?>assets/img/login-bg/login-bg-13.jpg"
                style="background-image: url(<?php echo base_url().'assets/img/login-bg/login-bg-12.jpg';?>)"></a></li>
    </ul>


</div>


<!-- end page container -->

<script>
    function isNumber(evt) {
        evt = (evt) ? evt : window.event;
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        var allow = "ya";
        console.log(charCode);
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            allow = "tidak";
        }
    
        if(charCode==46){
            allow = "ya";
        }
    
        if(allow=="tidak"){
            return false;
        }
        return true;
    }
</script>