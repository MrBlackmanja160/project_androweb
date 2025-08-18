<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo getInstansi();?></title>
  <link rel="shortcut icon" href="<?php echo getLogo(); ?>">

  
<meta name="description" content="Home">  <!-- Nanti Setiap Halaman -->
<meta name="keywords" content="ff"  /> <!-- Nanti Setiap Halaman-->
<meta name="robots" content="index, follow">
<meta name="author" content="<?php echo getInstansi(); ?>">

  <!-- PLUGINS CSS STYLE -->
  <link href="<?php echo $master["folder_assets"]; ?>plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo $master["folder_assets"]; ?>plugins/selectbox/select_option1.css">
  <link rel="stylesheet" href="<?php echo $master["folder_assets"]; ?>plugins/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="<?php echo $master["folder_assets"]; ?>plugins/flexslider/flexslider.css" type="text/css" media="screen" />
  <link rel="stylesheet" href="<?php echo $master["folder_assets"]; ?>plugins/calender/fullcalendar.min.css">
  <link rel="stylesheet" href="<?php echo $master["folder_assets"]; ?>plugins/animate.css">
  <link rel="stylesheet" href="<?php echo $master["folder_assets"]; ?>plugins/pop-up/magnific-popup.css">
  <link rel="stylesheet" type="text/css" href="<?php echo $master["folder_assets"]; ?>plugins/rs-plugin/css/settings.css" media="screen">
  <link rel="stylesheet" type="text/css" href="<?php echo $master["folder_assets"]; ?>plugins/owl-carousel/owl.carousel.css" media="screen">

  <!-- GOOGLE FONT -->
  <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,600italic,400italic,700' rel='stylesheet' type='text/css'>
  <link href='https://fonts.googleapis.com/css?family=Roboto+Slab:400,700' rel='stylesheet' type='text/css'>

  <!-- CUSTOM CSS -->
  <link rel="stylesheet" href="<?php echo $master["folder_assets"]; ?>css/style.css">
  <link rel="stylesheet" href="<?php echo $master["folder_assets"]; ?>css/default.css" id="option_color">

  <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
  <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo getIdentity("googleanalityc"); ?>"></script>
    <script>
    
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', '<?php echo getIdentity("googleanalityc"); ?>');
    </script>


</head>
<body class="body-wrapper">
<div class="main_wrapper">

<header class="header-wrapper">
  <div class="topbar clearfix">
    <div class="container">
      <ul class="topbar-left">
        <li class="phoneNo"><i class="fa fa-phone"></i><?php echo getNoTelp(); ?></li>
        <li class="email-id hidden-xs hidden-sm"><i class="fa fa-envelope"></i>
          <a href="mailto:<?php echo getIdentity("email"); ?>"><?php echo getIdentity("email"); ?></a>
        </li>
      </ul>
      <ul class="topbar-right">
        <li class="hidden-xs"><a href="<?php echo getIdentity("twitter"); ?>"><i class="fa fa-twitter"></i></a></li>
        <li class="hidden-xs"><a href="<?php echo getIdentity("facebook"); ?>"><i class="fa fa-facebook"></i></a></li>
        <li class="hidden-xs"><a href="<?php echo getIdentity("google"); ?>"><i class="fa fa-google-plus"></i></a></li>
        <li class="hidden-xs"><a href="<?php echo getIdentity("youtube"); ?>"><i class="fa fa-youtube-play"></i></a></li>
        <li class="hidden-xs"><a href="<?php echo getIdentity("rss"); ?>"><i class="fa fa-rss"></i></a></li>
        <li class="top-search list-inline">
          <a data-toogle='tooltip' data-title='Login' href="<?php echo base_url()."Auth"; ?>"><i class="fa fa-sign-in"></i></a>
          <!-- <ul class="dropdown-menu dropdown-menu-right">
            <li>
              <span class="input-group">
                <input type="text" class="form-control" placeholder="Course Name">
                <button type="submit" class="btn btn-default commonBtn">Search</button>
              </span>
            </li>
          </ul> -->
        </li>
        <!-- <li class="dropdown language">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
          <i class="fa fa-globe"></i>EN
          <i class="fa fa-caret-down"></i>
          </a>
          <ul class="dropdown-menu">
            <li class="active">
                  <a href="#">English </a>
            </li>
            <li><a href="#">Spanish</a></li>
            <li><a href="#">Russian</a></li>
            <li><a href="#">German</a></li>
          </ul>
        </li> -->
      </ul>
    </div>
  </div>
  <div class="row">
    <div class="col-md-12" style='padding-top:20px'>
    <a class='text-center' href="index.html"><img src="<?php echo base_url(); ?>img/logomanado.png" alt="" class="img-responsive" /></a>
    </div>
  </div>

  <div class="header clearfix">
    <nav class="navbar navbar-main navbar-default">
      <div class="container" style='width:100%!important'>
        <div class="row">
          <div class="col-xs-12">
            <div class="header_inner">

              <!-- Brand and toggle get grouped for better mobile display -->
              <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#main-nav" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                </button>
              
              </div>

              <!-- Collect the nav links, forms, and other content for toggling -->
              <div class="collapse navbar-collapse" id="main-nav">
                <ul class="nav navbar-nav navbar-right" style='margin-left:0px!important;margin-right:0px;text-align:center;margin:0px auto'>
                  <?php
                    echo menuwebsite(); 
                  ?>
                  <!-- <li class="apply_now"><a href="<?php echo base_url()."Auth"; ?>">LOGIN</a></li> -->
                </ul>
              </div><!-- navbar-collapse -->

            </div>
          </div>
        </div>
      </div><!-- /.container -->
    </nav><!-- navbar -->
  </div>
</header>


