<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if !IE]><!-->
<html lang="en">
<!--<![endif]-->

<head>
    <meta charset="utf-8" />
    <title><?php echo strtoupper($master["scope"]); ?> | Dashboard</title>
    <link rel="shortcut icon" href="<?php echo getLogo(); ?>">
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
    <meta content="" name="description" />
    <meta content="" name="author" />



    <link href="https://fonts.googleapis.com/css?family=Roboto:100,100italic,300,300italic,400,400italic,500,500italic,700,700italic,900,900italic" rel="stylesheet" type="text/css" />
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/plugins/jquery-ui/jquery-ui.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/plugins/bootstrap/4.1.0/css/bootstrap.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/plugins/font-awesome/5.0/css/fontawesome-all.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/plugins/animate/animate.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/css/material/style.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/css/material/style-responsive.min.css" rel="stylesheet" />
    <?php
       $color = ["black","blue","default","green","indigo","lime","orange","pink","purple","red","teal","yellow"];
       $jml = count($color)-1;
       $rand = rand(0,$jml);
       $theme = $color[$rand];
        
    ?>

    <link href="<?php echo base_url();?>assets/css/material/theme/<?php echo $theme; ?>.css" rel="stylesheet" id="theme" />
    <link href="<?php echo base_url();?>assets/plugins/gritter/css/jquery.gritter.css" rel="stylesheet" />


    <!-- ================== BEGIN BASE JS ================== -->
  
    <!-- ================== END BASE JS ================== -->
    <?php
    
	  $base_url = base_url();
	  foreach($csspagelevel as $css){
		
		  $linkcss = "<link href='$base_url".$css."' rel='stylesheet' />
					  ";
	      echo $linkcss;				  
      } 

     
	?>
    <style>
    /* .croppie-container .cr-image{
        display : none;
    } */
    #addM7,#adddata,#divbuttondetail {
    display: inline-block;
  
    float: left;
    margin-right: 30px;
    z-index : 1011;
    position :relative;
}
    </style>
</head>

<body>
    <!-- begin #page-loader -->
    <div id="page-loader" class="fade show"><span class="spinner"></span></div>
    <!-- end #page-loader -->

    <!-- begin #page-container -->
    <?php
    //fade page-without-sidebar page-header-fixed show
      $adasidebar = true;
       if(isset($master["minified"])){
           //fade page-sidebar-minified page-sidebar-fixed page-header-fixed show
           $classheader = "fade page-sidebar-minified page-sidebar-fixed page-header-fixed show";
       }else{
           $classheader = "fade page-sidebar-fixed page-header-fixed show";
       }

       if(isset($master["sidebar"])){
           $sidebar = $master["sidebar"];
           if(!$sidebar){
               $adasidebar = false;
               $classheader = "fade page-without-sidebar page-header-fixed show";
           }
        
        }

    ?>
    <div id="page-container" class="<?php echo $classheader ?>">
        <!-- begin #header -->
        <div id="header" class="header navbar-default">
            <!-- begin navbar-header -->
            <div class="navbar-header">
             <?php 
               $linknewtab = base_url().$scope."/Home";
             ?>
                <a target="_blank" href="#" class="navbar-brand"></span> <b><?php echo $idt["juduldepan"]; ?></b>
                    <?php echo $idt["head"];;  ?></a>
               
            </div>
            <!-- end navbar-header -->

           
            <!-- end header navigation right -->
        </div>
        <!-- end #header -->

        
        <?php
           if($adasidebar){
               ?> 
               <!-- begin #sidebar -->
        <div id="sidebar" class="sidebar">
            <!-- begin sidebar scrollbar -->
            <div data-scrollbar="true" data-height="100%">
                <!-- begin sidebar user -->
                <ul class="nav">
                    <li class="nav-profile">
                        <a href="javascript:;" data-toggle="nav-profile">
                            <div class="cover with-shadow"></div>
                            <div class="image">
                                <img src="<?php echo base_url().'img/profil/'.$user['namafile'];?>" alt="" />
                            </div>
                            <div class="info">
                                <b class="caret pull-right"></b>
                                <?php echo $user["user"]; ?>
                                <small><?php echo $this->session->userdata("level"); ?></small>
                            </div>
                        </a>
                    </li>
                    <li>
                        <ul class="nav nav-profile">
                            <li><a href="javascript:;"><i class="fa fa-cog"></i> Settings</a></li>
                        </ul>
                    </li>
                </ul>
                <!-- end sidebar user -->
                <ul class="nav">
                    <li class="nav-header">Navigation</li>
                    <?php
				   echo getMenu();
				 ?>
                    <li><a href="javascript:;" class="sidebar-minify-btn" data-click="sidebar-minify"><i
                                class="fa fa-angle-double-left"></i></a></li>
                </ul>
                <!-- end sidebar nav -->
            </div>
            <!-- end sidebar scrollbar -->
        </div>
        <div class="sidebar-bg"></div>
        <!-- end #sidebar -->
               <?php
           } 
        ?>
        

        <!-- begin #content -->
        <div id="content" class="content">
            <!-- begin breadcrumb -->
            <ol class="breadcrumb pull-right">
                <?php 
      $menuaktif = $this->session->userdata("menuaktif") ;
      $submenuaktif    = $this->session->userdata("submenuaktif") ; //""; // $this->session->userdata->("idmenu");
      echo "<li class='breadcrumb-item'>
             <a href='javascript:;'>".$menuaktif."</a>
            </li>
			<li class='breadcrumb-item active'>".$submenuaktif."</li>";

    			
    ?>
            </ol>
            <!-- end breadcrumb -->
            <!-- begin page-header -->
            <h1 class="page-header" style="margin-top:30px"><?php echo $submenuaktif ?> <small><?php echo getNamaWeb(); ?></small></h1>
            <!-- end page-header -->


      