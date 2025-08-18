<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if !IE]><!-->
<html lang="en">
<!--<![endif]-->
<head>
	<meta charset="utf-8" />
	<title><?php echo getNamaWeb(); ?></title>
	<link rel="shortcut icon" href="<?php echo getLogo(); ?>">
	<meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
	<meta content="" name="description" />
	<meta content="" name="author" />
	
	<!-- ================== BEGIN BASE CSS STYLE ================== -->
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
	<link href="<?php echo base_url() ?>assetsfront/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
	<link href="<?php echo base_url() ?>assetsfront/plugins/font-awesome/css/all.min.css" rel="stylesheet" />
	<link href="<?php echo base_url() ?>assetsfront/plugins/animate/animate.min.css" rel="stylesheet" />
	<link href="<?php echo base_url() ?>assetsfront/css/one-page-parallax/style.min.css" rel="stylesheet" />
	<link href="<?php echo base_url() ?>assetsfront/css/one-page-parallax/style-responsive.min.css" rel="stylesheet" />
	<link href="<?php echo base_url() ?>assetsfront/css/one-page-parallax/theme/default.css" id="theme" rel="stylesheet" />
	<!-- ================== END BASE CSS STYLE ================== -->
	
	<!-- ================== BEGIN BASE JS ================== -->
	<script src="<?php echo base_url() ?>assetsfront/plugins/pace/pace.min.js"></script>
	<!-- ================== END BASE JS ================== -->
</head>
<body data-spy="scroll" data-target="#header" data-offset="51">
	<!-- begin #page-container -->
	<div id="page-container" class="fade">
		<!-- begin #header -->
		<div id="header" class="header navbar navbar-transparent navbar-fixed-top">
			<!-- begin container -->
			<div class="container">
				<!-- begin navbar-header -->
				<div class="navbar-header">
					<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#header-navbar">
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</button>
					<a href="index.html" class="navbar-brand">
						<span class="brand-text">
							<span class="text-theme"><?php echo getJudul(); ?></span> <?php echo getAlamat(); ?>
						</span>
					</a>
				</div>
				<!-- end navbar-header -->
				<!-- begin navbar-collapse -->
				<!-- <div class="collapse navbar-collapse" id="header-navbar">
					<ul class="nav navbar-nav navbar-right">
						<li class="nav-item dropdown">
							<a class="nav-link active" href="#home" data-click="scroll-to-target" data-scroll-target="#home" data-toggle="dropdown">HOME <b class="caret"></b></a>
							<div class="dropdown-menu dropdown-menu-left animated fadeInDown">
								<a class="dropdown-item" href="index.html">Page with Transparent Header</a>
								<a class="dropdown-item" href="index_inverse_header.html">Page with Inverse Header</a>
								<a class="dropdown-item" href="index_default_header.html">Page with White Header</a>
								<a class="dropdown-item" href="extra_element.html">Extra Element</a>
							</div>
						</li>
						<li class="nav-item"><a class="nav-link" href="#about" data-click="scroll-to-target">ABOUT</a></li>
						<li class="nav-item"><a class="nav-link" href="#team" data-click="scroll-to-target">TEAM</a></li>
						<li class="nav-item"><a class="nav-link" href="#service" data-click="scroll-to-target">SERVICES</a></li>
						<li class="nav-item"><a class="nav-link" href="#work" data-click="scroll-to-target">WORK</a></li>
						<li class="nav-item"><a class="nav-link" href="#client" data-click="scroll-to-target">CLIENT</a></li>
						<li class="nav-item"><a class="nav-link" href="#pricing" data-click="scroll-to-target">PRICING</a></li>
						<li class="nav-item"><a class="nav-link" href="#contact" data-click="scroll-to-target">CONTACT</a></li>
					</ul>
				</div> -->
				<!-- end navbar-collapse -->
			</div>
			<!-- end container -->
		</div>
		<!-- end #header -->
		
		<!-- begin #home -->
		<div id="home" class="content has-bg home">
			<!-- begin content-bg -->
			<div class="content-bg" style="background-image: url(<?php echo base_url() ?>assetsfront/img/bg/bg-home.jpg);" 
				data-paroller="true" 
				data-paroller-factor="0.5"
				data-paroller-factor-xs="0.25">
			</div>
			<!-- end content-bg -->
			<!-- begin container -->
			<div class="container home-content">
				<h1>Selamat Datang</h1>
				<h3>Pencari Kerja</h3>
				<p>
					Silakan Klik Tombol dibawah ini untuk melakukan Input Data Baru atau Updating data Pencari Kerja Anda.<br />
					Terima Kasih .
				</p>
				<a href="<?php echo base_url("Authpenta") ?>" class="btn btn-theme">INPUT FORM PENCARI KERJA</a><br />
				<br />
				
			</div>
			<!-- end container -->
		</div>
		<!-- end #home -->
		
	
		
		
		
		
	</div>
	<!-- end #page-container -->
	
	<!-- ================== BEGIN BASE JS ================== -->
	<script src="<?php echo base_url() ?>assetsfront/plugins/jquery/jquery-3.3.1.min.js"></script>
	<script src="<?php echo base_url() ?>assetsfront/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
	<!--[if lt IE 9]>
		<script src="<?php echo base_url() ?>assetsfront/crossbrowserjs/html5shiv.js"></script>
		<script src="<?php echo base_url() ?>assetsfront/crossbrowserjs/respond.min.js"></script>
		<script src="<?php echo base_url() ?>assetsfront/crossbrowserjs/excanvas.min.js"></script>
	<![endif]-->
	<script src="<?php echo base_url() ?>assetsfront/plugins/js-cookie/js.cookie.js"></script>
	<script src="<?php echo base_url() ?>assetsfront/plugins/scrollMonitor/scrollMonitor.js"></script>
	<script src="<?php echo base_url() ?>assetsfront/plugins/paroller/jquery.paroller.min.js"></script>
	<script src="<?php echo base_url() ?>assetsfront/js/one-page-parallax/apps.min.js"></script>
	<!-- ================== END BASE JS ================== -->
	
	<script>    
		$(document).ready(function() {
			App.init();
		});
	</script>
</body>
</html>
