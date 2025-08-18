<?php
$CI = & get_instance();
$username=$CI->session->userdata('username');
$pd=$CI->db->query("select a.*,b.jabatan as jabatan,b.level as level from m_user a 
                    left join jabatan b on a.idjabatan=b.id 
                    where a.user='$username'");
$dt=$pd->row_array();
$judul      = getJudul();
$singkat    = getNamaWeb();

//cek hasil itungan.

//
?>
<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if !IE]><!-->
<html lang="en">
<!--<![endif]-->
<head>
	<meta charset="utf-8" />
	<title>Citra Utama</title>
	<link rel="shortcut icon" href="<?php echo base_url();?>/img/slim7.png">
	<meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
	<meta content="" name="description" />
	<meta content="" name="author" />
	<style>
		.cancel{
			background : "red"
		}
		.bootstrap-select-searchbox > input[type="text"]:focus,input,input[type="text"]:hover {
		color : black;
		border:1px solid #ced4da;color:black
		}
		.no-results {
		color : red;
		}

		#dialog-popup .modal-dialog {
			width: 95%;
			}

		</style>

	
	<!-- ================== BEGIN BASE CSS STYLE ================== -->
	<link href="<?php echo base_url();?>assets_new/plugins/jquery-ui/jquery-ui.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap/4.1.0/css/bootstrap.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/font-awesome/5.0/css/fontawesome-all.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/animate/animate.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/css/transparent/style.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/css/transparent/style-responsive.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/css/transparent/theme/default.css" rel="stylesheet" id="theme" />
<!-- ================== END BASE CSS STYLE ================== -->

<!-- ================== BEGIN PAGE LEVEL CSS STYLE ================== -->
<link href="<?php echo base_url();?>assets_new/plugins/jquery-jvectormap/jquery-jvectormap.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap-calendar/css/bootstrap_calendar.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/nvd3/build/nv.d3.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/css/default/invoice-print.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap3-editable/css/bootstrap-editable.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap3-editable/inputs-ext/address/address.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap3-editable/inputs-ext/bootstrap-datepicker/css/datepicker.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap3-editable/inputs-ext/bootstrap-datepicker/css/datepicker3.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap3-editable/inputs-ext/bootstrap-datetimepicker/css/datetimepicker.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap3-editable/inputs-ext/bootstrap-wysihtml5/src/bootstrap-wysihtml5.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap3-editable/inputs-ext/select2/select2.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap3-editable/inputs-ext/typeaheadjs/lib/typeahead.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap-colorpalette/css/bootstrap-colorpalette.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap-combobox/css/bootstrap-combobox.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap-datepicker/css/bootstrap-datepicker.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap-eonasdan-datetimepicker/build/css/bootstrap-datetimepicker.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap-select/bootstrap-select.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap-social/bootstrap-social.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap-wysihtml5/dist/bootstrap3-wysihtml5.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap-wysihtml5/src/bootstrap3-wysihtml5.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/DataTables/extensions/AutoFill/css/autoFill.bootstrap.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/DataTables/extensions/Buttons/css/buttons.bootstrap.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/DataTables/extensions/ColReorder/css/colReorder.bootstrap.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/DataTables/extensions/FixedColumns/css/fixedColumns.bootstrap.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/DataTables/extensions/FixedHeader/css/fixedHeader.bootstrap.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/DataTables/extensions/KeyTable/css/keyTable.bootstrap.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/DataTables/extensions/Responsive/css/responsive.bootstrap.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/DataTables/extensions/RowReorder/css/rowReorder.bootstrap.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/DataTables/extensions/Scroller/css/scroller.bootstrap.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/DataTables/extensions/Select/css/select.bootstrap.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/DataTables/media/css/dataTables.bootstrap.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/dropzone/min/dropzone.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/flag-icon/css/flag-icon.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/fullcalendar/fullcalendar.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/fullcalendar/fullcalendar.print.css" rel="stylesheet" media='print' />
<link href="<?php echo base_url();?>assets_new/plugins/gritter/css/jquery.gritter.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/intro-js/introjs.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/ionicons/css/ionicons.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/ionRangeSlider/css/ion.rangeSlider.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/ionRangeSlider/css/ion.rangeSlider.skinNice.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/isotope/isotope.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/jquery.countdown/jquery.countdown.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/jquery-file-upload/blueimp-gallery/blueimp-gallery.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/jquery-file-upload/css/jquery.fileupload.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/jquery-file-upload/css/jquery.fileupload-ui.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/jquery-simplecolorpicker/jquery.simplecolorpicker.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/jquery-simplecolorpicker/jquery.simplecolorpicker-fontawesome.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/jquery-simplecolorpicker/jquery.simplecolorpicker-glyphicons.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/jquery-smart-wizard/src/css/smart_wizard.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/jquery-tag-it/css/jquery.tagit.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/jstree/dist/themes/default/style.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/lightbox/css/lightbox.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/lity/dist/lity.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/morris/morris.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/parsley/src/parsley.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/password-indicator/css/password-indicator.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/powerange/powerange.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/select2/dist/css/select2.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/simple-line-icons/css/simple-line-icons.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/summernote/summernote.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/superbox/css/superbox.min.css" rel="stylesheet" />
<link href="<?php echo base_url();?>assets_new/plugins/superbox/css/superbox.min.css" rel="stylesheet" id="theme" />
<link href="<?php echo base_url();?>assets_new/plugins/switchery/switchery.min.css" rel="stylesheet" />
<script src="<?php echo base_url();?>assets_new/plugins/bootstrap-sweetalert/sweetalert2.min.js"></script> -->
<script src="<?php echo base_url();?>assets_new/plugins/bootstrap-sweetalert/sweetalert2.all.min.js"></script>
<link href="<?php echo base_url();?>assets_new/plugins/bootstrap-sweetalert/sweetalert2.min.css" rel="stylesheet" />


	<!-- ================== END PAGE LEVEL CSS STYLE ================== -->
	
	<!-- ================== BEGIN BASE JS ================== -->
	<script src="<?php echo base_url();?>assets_new/plugins/pace/pace.min.js"></script>
	
	<!-- ================== END BASE JS ================== -->
</head>
<body>
	<!-- begin page-cover -->
	<div class="page-cover"></div>
	<!-- end page-cover -->
	
	<!-- begin #page-loader -->
	<div id="page-loader" class="fade show"><span class="spinner"></span></div>
	<!-- end #page-loader -->
	
	<!-- begin #page-container -->
	<div id="page-container" class="fade page-sidebar-fixed page-header-fixed">
		<!-- begin #header -->
		<div id="header" class="header navbar-default">
			<!-- begin navbar-header -->
			<div class="navbar-header">
				<a href="index" class="navbar-brand"> <b>7Smarts</b> Software</a>
				<button type="button" class="navbar-toggle" data-click="sidebar-toggled">
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</button>
			</div>
			<!-- end navbar-header -->
			
			<!-- begin header-nav -->
			<ul class="navbar-nav navbar-right">
				<li>
					<form class="navbar-form">
						<div class="form-group">
							<input type="text" class="form-control" placeholder="Enter keyword" />
							<button type="submit" class="btn btn-search"><i class="fa fa-search"></i></button>
						</div>
					</form>
				</li>
				<li class="dropdown">
					<a href="javascript:;" data-toggle="dropdown" class="dropdown-toggle f-s-14">
						<i class="fa fa-bell"></i>
						<span class="label">5</span>
					</a>
					<ul class="dropdown-menu media-list dropdown-menu-right">
						<li class="dropdown-header">NOTIFICATIONS (5)</li>
						<li class="media">
							<a href="javascript:;">
								<div class="media-left">
									<i class="fa fa-bug media-object bg-silver-darker"></i>
								</div>
								<div class="media-body">
									<h6 class="media-heading">Server Error Reports <i class="fa fa-exclamation-circle text-danger"></i></h6>
									<div class="text-muted f-s-11">3 minutes ago</div>
								</div>
							</a>
						</li>
						<li class="media">
							<a href="javascript:;">
								<div class="media-left">
									<img src="<?php echo base_url();?>assets_new/img/user/user-1.jpg" class="media-object" alt="" />
									<i class="fab fa-facebook-messenger text-primary media-object-icon"></i>
								</div>
								<div class="media-body">
									<h6 class="media-heading">John Smith</h6>
									<p>Quisque pulvinar tellus sit amet sem scelerisque tincidunt.</p>
									<div class="text-muted f-s-11">25 minutes ago</div>
								</div>
							</a>
						</li>
						<li class="media">
							<a href="javascript:;">
								<div class="media-left">
									<img src="<?php echo base_url();?>assets_new/img/user/user-2.jpg" class="media-object" alt="" />
									<i class="fab fa-facebook-messenger text-primary media-object-icon"></i>
								</div>
								<div class="media-body">
									<h6 class="media-heading">Olivia</h6>
									<p>Quisque pulvinar tellus sit amet sem scelerisque tincidunt.</p>
									<div class="text-muted f-s-11">35 minutes ago</div>
								</div>
							</a>
						</li>
						<li class="media">
							<a href="javascript:;">
								<div class="media-left">
									<i class="fa fa-plus media-object bg-silver-darker"></i>
								</div>
								<div class="media-body">
									<h6 class="media-heading"> New User Registered</h6>
									<div class="text-muted f-s-11">1 hour ago</div>
								</div>
							</a>
						</li>
						<li class="media">
							<a href="javascript:;">
								<div class="media-left">
									<i class="fa fa-envelope media-object bg-silver-darker"></i>
									<i class="fab fa-google text-warning media-object-icon f-s-14"></i>
								</div>
								<div class="media-body">
									<h6 class="media-heading"> New Email From John</h6>
									<div class="text-muted f-s-11">2 hour ago</div>
								</div>
							</a>
						</li>
						<li class="dropdown-footer text-center">
							<a href="javascript:;">View more</a>
						</li>
					</ul>
				</li>
				<li class="dropdown navbar-user">
					<a href="javascript:;" class="dropdown-toggle" data-toggle="dropdown">
						<img src="<?php echo base_url();?>img/mygirlwo.jpg" alt="" /> 
						<span class="d-none d-md-inline">7Smarts Team</span> <b class="caret"></b>
					</a>
					<div class="dropdown-menu dropdown-menu-right">
						<a href="javascript:;" class="dropdown-item">Edit Profile</a>
						<a href="javascript:;" class="dropdown-item"><span class="badge badge-danger pull-right">2</span> Inbox</a>
						<a href="javascript:;" class="dropdown-item">Calendar</a>
						<a href="javascript:;" class="dropdown-item">Setting</a>
						<div class="dropdown-divider"></div>
						<a href="javascript:;" class="dropdown-item">Log Out</a>
					</div>
				</li>
			</ul>
			<!-- end header navigation right -->
		</div>
		<!-- end #header -->
		
		<!-- begin #sidebar -->
		<div id="sidebar" class="sidebar">
			<!-- begin sidebar scrollbar -->
			<div data-scrollbar="true" data-height="100%">
				<!-- begin sidebar user -->
				<ul class="nav">
					<li class="nav-profile">
						<a href="javascript:;" data-toggle="nav-profile">
							<div class="image">
								<img src="<?php echo base_url();?>/img/mygirlwo.jpg" alt="" />
							</div>
							<div class="info">
								<b class="caret pull-right"></b>
								7Smarts
								<small>Do something for a big thing</small>
							</div>
						</a>
					</li>
					<li>
						<ul class="nav nav-profile">
                            <li><a class="menuk" href="<?php echo base_url(); ?>Examples/javascript:;"><i class="fa fa-cog"></i> Settings</a></li>
                            <li><a class="menuk" href="<?php echo base_url(); ?>Examples/javascript:;"><i class="fa fa-pencil-alt"></i> Send Feedback</a></li>
                            <li><a class="menuk" href="<?php echo base_url(); ?>Examples/javascript:;"><i class="fa fa-question-circle"></i> Helps</a></li>
                        </ul>
					</li>
				</ul>
				<!-- end sidebar user -->
				<!-- begin sidebar nav -->
				<?php
				  $menu1 = $this->session->userdata("menu1");
				  $menu2 = $this->session->userdata("menu2");
				  $menu3 = $this->session->userdata("menu3");
				  $active = "active";

				?>
				 <ul class="nav">
                 <li class="nav-header">Menu</li>    
                    <?php
                  $level        = $dt['level'];
                  $param        = array('level'=>$level);
                  $menuaktif    = $this->session->userdata("menuaktif");
                  $submenuaktif = $this->session->userdata("submenuaktif");
                  if($level == '99'){
                      $tabelmenu  = 'menu';
                  }elseif($level == '2'){
                      $tabelmenu  = 'menu2';
                  }elseif($level == '3'){
                      $tabelmenu  = 'menu2';
                  }
                  $menu=$CI->db->query("select * from $tabelmenu where level=1 order by urutlev1 asc");
                  foreach ($menu->result_array() as $m)
                  {
                    $menu      = $m['menu'];
                    $mactive   = ($menu==$menuaktif ? 'active':'');
                    $icon      = $m['icon'];
                    $knotif    = $m['notif'];
                    $punyasub  = $m['punyaSub'];
                   
                    $tanda     = ($knotif=="Y") ? "":"<b class='caret pull-right'></b>"; 
                    $ytsub     = ($punyasub == 'Y') ? $tanda : "";
                    $href2     = ($punyasub == 'Y') ? "<a href='javascript:;'>" : "<a href='$menu'>";
                     echo "<li class='has-sub $mactive'>
                            $href2
                              $ytsub
                                <i class='$icon'></i>
                                <span>$menu</span>
                            </a>
                             <ul class='sub-menu'>";
                           //cek sub menu nya.
                           $parent = $m['urutlev1'];
                           $ceksub = $this->db->query("select * from $tabelmenu where parent=$parent and level=2 order by urutlev2 asc");
                           foreach ($ceksub->result_array() as $c) {
                              $menu2     = $c['menu'];
                              $anc       = $c['anc'];
                              $parent    = $c['parent'];
                              $smactive  = ($menu2==$submenuaktif ? 'active':'');
                              $punyasub  = $c['punyaSub'];
                              $urutlev2  = $c['urutlev2'];

                              if($punyasub=="T"){
                                 echo "<li class='$smactive'><a href='$anc'>$menu2</a></li>";    
                              }elseif($punyasub=="Y"){

                                echo "<li class='has-sub'>
                                        <a href='javascript:;'>
                                                <b class='caret pull-right'></b>
                                                $menu2
                                            </a>
                                        <ul class='sub-menu'>";
                                        $ceksub2 = $this->db->query("select * from $tabelmenu where level=3 and parent=$urutlev2 order by urutlev3 asc")->result_array();
                                         foreach ($ceksub2 as $cj) {
                                           $menu3 = $cj['menu'];
                                           $anc3  = $cj['anc'];
                                           echo "<li><a href='$anc3'>$menu3</a></li>";
                                         }

                                echo  "</ul>
                                      </li>";  
                                               
                              }
                           }
                     echo " </ul>
                          </li>
                          ";       
                  }            
                 ?>

                    <li class="has-sub">
                        <a href="Auth/logout">
                            <i class="fa fa-sign-out bg-gradient-red"></i>
                            <span>Keluar</span>
                        </a>
                    </li>
					<li><a href="javascript:;" class="sidebar-minify-btn" data-click="sidebar-minify"><i class="fa fa-angle-double-left"></i></a></li>
                </ul>
			</div>
			<!-- end sidebar scrollbar -->
		</div>
		<div class="sidebar-bg"></div>
		<!-- end #sidebar -->
		
		<!-- begin #content -->
			<!-- begin breadcrumb -->
			<?php echo $contents; ?>