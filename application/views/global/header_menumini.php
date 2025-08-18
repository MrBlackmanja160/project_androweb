<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if !IE]><!-->
<html lang="en">
<!--<![endif]-->

<head>
    <meta charset="utf-8" />
    <title><?php echo strtoupper($master["scope"]);  ?> | Dashboard</title>
    <link rel="shortcut icon" href="<?php echo getLogo(); ?>">
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
    <meta content="" name="description" />
    <meta content="" name="author" />
   



    <link
        href="https://fonts.googleapis.com/css?family=Roboto:100,100italic,300,300italic,400,400italic,500,500italic,700,700italic,900,900italic"
        rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/plugins/jquery-ui/jquery-ui.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/plugins/bootstrap/4.1.0/css/bootstrap.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/plugins/font-awesome/5.0/css/fontawesome-all.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/plugins/animate/animate.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/css/material/style.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/css/material/style-responsive.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/plugins/summernote/summernote.css" rel="stylesheet" />
    
    <?php
       $color = ["black","blue","default","green","indigo","lime","orange","pink","purple","red","teal","yellow"];
       $jml = count($color)-1;
       $rand = rand(0,$jml);
       $theme = $color[$rand];
        
    ?>

    <link href="<?php echo base_url();?>assets/css/material/theme/<?php echo $theme; ?>.css" rel="stylesheet"
        id="theme" />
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
    .adddinamis,
    #addM7,
    #adddata,
    #divbuttondetail {
        display: inline-block;

        float: left;
        margin-right: 30px;
        z-index: 1011;
        position: relative;

    }

    /* Untuk width tabel */

    

    .width-200 {
        width: 200px;
    }

    .width-100 {
        width: 100px;
    }

    .width-50 {
        width: 50px;
    }

    .width-25 {
        width: 25px;
    }

    /* Untuk Checkbox Dropdown */
    .checkbox-menu li label {
        display: block;
        padding: 3px 10px;
        clear: both;
        font-weight: normal;
        line-height: 1.42857143;
        color: #333;
        white-space: nowrap;
        margin: 0;
        transition: background-color .4s ease;
    }

    .checkbox-menu li input {
        margin: 0px 5px;
        top: 2px;
        position: relative;
    }

    .checkbox-menu li.active label {
        background-color: #cbcbff;
        font-weight: bold;
    }

    .checkbox-menu li label:hover,
    .checkbox-menu li label:focus {
        background-color: #f5f5f5;
    }

    .checkbox-menu li.active label:hover,
    .checkbox-menu li.active label:focus {
        background-color: #b8b8ff;
    }

    /* End Checkbox dropdown */
    </style>
</head>

<body>
   
           
                <?php 
                    $menuaktif = $this->session->userdata("menuaktif") ;
                    $submenuaktif    = $this->session->userdata("submenuaktif") ; //""; // $this->session->userdata->("idmenu");
                           
                    ?>
           
            <!-- end breadcrumb -->
            <!-- begin page-header -->
           
            <!-- end page-header -->