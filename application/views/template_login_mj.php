<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if !IE]><!-->
<html lang="en">
<!--<![endif]-->

<head>
    <meta charset="utf-8" />
    <title>Citra Utama</title>
    <link rel="shortcut icon" href="<?php echo base_url();?>/img/mjlogosm.png">
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
    <meta content="" name="description" />
    <meta content="" name="author" />

    <!-- ================== BEGIN BASE CSS STYLE ================== -->
    <link href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/plugins/jquery-ui/jquery-ui.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/plugins/bootstrap/4.1.0/css/bootstrap.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/plugins/font-awesome/5.0/css/fontawesome-all.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/plugins/animate/animate.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/css/default/style.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/css/default/style-responsive.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/css/default/theme/default.css" rel="stylesheet" id="theme" />
    <!-- ================== END BASE CSS STYLE ================== -->

    <!-- ================== BEGIN BASE JS ================== -->
    <script src="<?php echo base_url();?>assets/plugins/pace/pace.min.js"></script>
    <!-- ================== END BASE JS ================== -->

    <?php
	  $base_url = base_url();
	  foreach($csspagelevel as $css){
		
		  $linkcss = "<link href='$base_url".$css."' rel='stylesheet' />
					  ";
	      echo $linkcss;				  
	  } 

	?>
</head>

<body class="pace-top">
    <!-- begin #page-loader -->
    <div id="page-loader" class="fade show"><span class="spinner"></span></div>
    <!-- end #page-loader -->

    <div class="login-cover">
        <div class="login-cover-image"
            style="background-image: url(<?php echo base_url();?>assets/img/login-bg/login-bg-17.jpg)"
            data-id="login-cover-image"></div>
        <div class="login-cover-bg"></div>
    </div>
    <!-- begin #page-container -->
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
                <form id="loginform" method="POST" class="margin-bottom-0">
                    <?php 
				

$ml = $this->db->query("select id from m_level where level='MANAGER'")->row_array();
$levelmanajer = $ml["id"];
$m2 = $this->db->query("select id from m_level where level='ADMIN HQ'")->row_array();     
$leveladminhq = $m2["id"];

$m2 = $this->db->query("select id from m_level where level='OPERATOR STORE'")->row_array();     
$levelopstore = $m2["id"];

$m2 = $this->db->query("select id from m_level where level='OPERATOR HOLDING STORE'")->row_array();     
$levelophsstore = $m2["id"];


$d = array(
    array(
        "user"      => "MANAGER",
        'password'  => password_hash("manager", PASSWORD_DEFAULT, $options),
        'idlevel'   => $levelmanajer,
        "isdeleted" => "0",
        "iddivisi"  => ""
    ),
    array(
        "user"      => "ADMIN HQ",
        'password'  => password_hash("admin", PASSWORD_DEFAULT, $options),
        'idlevel'   => $leveladminhq,
        "isdeleted" => "0",
        "iddivisi"  => ""
    ),
    
    array(
        "user"      => "OP HOLDINGSTORE",
        'password'  => password_hash("admin", PASSWORD_DEFAULT, $options),
        'idlevel'   => $levelophsstore,
        "isdeleted" => "0",
        "iddivisi"  => ""
    ),
    array(
        "user"      => "OP MRANGGEN",
        'password'  => password_hash("admin", PASSWORD_DEFAULT, $options),
        'idlevel'   => $levelopstore,
        "isdeleted" => "0",
        "iddivisi"  => "f190326c-ccf2-11e9-b602-4cedfb2c8d58"
    ),
    array(
        "user"      => "OP KARANGAYU",
        'password'  => password_hash("admin", PASSWORD_DEFAULT, $options),
        'idlevel'   => $levelopstore,
        "isdeleted" => "0",
        "iddivisi"  => "fa022ea1-ccf2-11e9-b602-4cedfb2c8d58"
    ),
    array(
        "user"      => "OP JATINGALEH",
        'password'  => password_hash("admin", PASSWORD_DEFAULT, $options),
        'idlevel'   => $levelopstore,
        "isdeleted" => "0",
        "iddivisi"  => "fff03bb2-ccf2-11e9-b602-4cedfb2c8d58"
    ),

);

foreach($d as $k){
	
	$this->db->set('id', 'UUID()', FALSE);

//insert all together
//$this->db->insert('m_user',$K);

}

/*
 
$data = array(
    'category' => 'HS',
    'kode' => 'HS',
	'name' => 'Holding Store',
	'address' => 'Jl.Majapahit No.218 A',
	'city' => 'Semarang',
	'postal_code' => '50184',
	'fax_no' => '-',
	'phone_no' => '-',
	'owner_name' => 'Bambang Santoso',
	'isdeleted' => '0',
);

//set id column value as UUID
$this->db->set('id', 'UUID()', FALSE);

//insert all together
$this->db->insert('divisi',$data);
*/


//echo password_hash("administrator", PASSWORD_DEFAULT, $options)."n";



				?>
                    <div class="form-group m-b-20">
                        <input name="username" id="username" required type="text" class="form-control form-control-lg"
                            placeholder="Username" required />
                    </div>
                    <div class="form-group m-b-20">

                        <input name="password" id="password" required type="password"
                            class="form-control form-control-lg" placeholder="Password" required />
                        <span id="shpassword"
                            style="position:relative;margin-top:-30px;float:right;margin-right:10px;cursor:pointer"
                            toggle="#password" class="fa fa-eye fa-lg toggle-password pull-right"></span>
                    </div>

                    <div class="login-buttons">
                        <button id="checklogin" type="submit" class="btn btn-success btn-block btn-lg">Log in</button>
                    </div>

                </form>
            </div>
            <!-- end login-content -->
        </div>
        <!-- end login -->

        <ul class="login-bg-list clearfix">
            <li class="active"><a href="javascript:;" data-click="change-bg"
                    data-img="<?php echo base_url();?>assets/img/login-bg/login-bg-17.jpg"
                    style="background-image: url(<?php echo base_url();?>assets/img/login-bg/login-bg-17.jpg)"></a></li>
            <li><a href="javascript:;" data-click="change-bg"
                    data-img="<?php echo base_url();?>assets/img/login-bg/login-bg-16.jpg"
                    style="background-image: url(<?php echo base_url();?>assets/img/login-bg/login-bg-16.jpg)"></a></li>
            <li><a href="javascript:;" data-click="change-bg"
                    data-img="<?php echo base_url();?>assets/img/login-bg/login-bg-15.jpg"
                    style="background-image: url(<?php echo base_url();?>assets/img/login-bg/login-bg-15.jpg)"></a></li>
            <li><a href="javascript:;" data-click="change-bg"
                    data-img="<?php echo base_url();?>assets/img/login-bg/login-bg-14.jpg"
                    style="background-image: url(<?php echo base_url();?>assets/img/login-bg/login-bg-14.jpg)"></a></li>
            <li><a href="javascript:;" data-click="change-bg"
                    data-img="<?php echo base_url();?>assets/img/login-bg/login-bg-13.jpg"
                    style="background-image: url(<?php echo base_url();?>assets/img/login-bg/login-bg-13.jpg)"></a></li>
            <li><a href="javascript:;" data-click="change-bg"
                    data-img="<?php echo base_url();?>assets/img/login-bg/login-bg-12.jpg"
                    style="background-image: url(<?php echo base_url();?>assets/img/login-bg/login-bg-12.jpg)"></a></li>
        </ul>


    </div>

    <div class="modal fade" id="modal-alert">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Division</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger m-b-0">
                        <h5><i class="fa fa-info-circle"></i> Alert Header</h5>
                        <p>Cras sit amet nibh libero, in gravida nulla. Nulla vel metus scelerisque ante sollicitudin
                            commodo. Cras purus odio, vestibulum in vulputate at, tempus viverra turpis. Fusce
                            condimentum nunc ac nisi vulputate fringilla. Donec lacinia congue felis in faucibus.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="javascript:;" class="btn btn-white" data-dismiss="modal">Close</a>
                    <a href="javascript:;" class="btn btn-danger" data-dismiss="modal">Action</a>
                </div>
            </div>
        </div>
    </div>
    <!-- end page container -->

    <!-- ================== BEGIN BASE JS ================== -->
    <script src="<?php echo base_url();?>assets/plugins/jquery/jquery-3.2.1.min.js"></script>
    <script src="<?php echo base_url();?>assets/plugins/jquery-ui/jquery-ui.min.js"></script>
    <script src="<?php echo base_url();?>assets/plugins/bootstrap/4.1.0/js/bootstrap.bundle.min.js"></script>
    <!--[if lt IE 9]>
		<script src="<?php echo base_url();?>assets/crossbrowserjs/html5shiv.js"></script>
		<script src="<?php echo base_url();?>assets/crossbrowserjs/respond.min.js"></script>
		<script src="<?php echo base_url();?>assets/crossbrowserjs/excanvas.min.js"></script>
	<![endif]-->
    <script src="<?php echo base_url();?>assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
    <script src="<?php echo base_url();?>assets/plugins/js-cookie/js.cookie.js"></script>
    <script src="<?php echo base_url();?>assets/js/theme/default.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/apps.min.js"></script>
    <script src="<?php echo base_url();?>assets/loading/loadingoverlay.min.js"></script>
    <!-- https://gasparesganga.com/labs/jquery-loading-overlay/#quick-demo -->
    <!-- ================== END BASE JS ================== -->

    <!-- ================== BEGIN PAGE LEVEL JS ================== -->

    <!-- ================== END PAGE LEVEL JS ================== -->
    <?php
	  foreach($jspagelevel as $js){
	
		  $linkjs = "<script src='$base_url".$js."'></script>
					  ";
		  echo $linkjs;
	  } 

	?>

    <script>
    $(document).ready(function() {
        App.init();
        Mataramjaya.init("<?php echo base_url(); ?>");
    });
    </script>
</body>

</html>