<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js">
<!--<![endif]-->

<head>
    <meta charset="utf-8">

    <title>HIPENTA - Diskopnaker Boyolali</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" type="image/png" href="assets/images/logoboyolali.png">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/plugins/jquery-ui/jquery-ui.min.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/plugins/bootstrap/4.1.0/css/bootstrap.min.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/plugins/font-awesome/5.0/css/fontawesome-all.min.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/plugins/animate/animate.min.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/css/material/style.min.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/css/material/style-responsive.min.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/plugins/summernote/summernote.css" rel="stylesheet" />

    <?php
    $color = ["black", "blue", "default", "green", "indigo", "lime", "orange", "pink", "purple", "red", "teal", "yellow"];
    $jml = count($color) - 1;
    $rand = rand(0, $jml);
    $theme = $color[$rand];

    $base_url = base_url();
    foreach ($csspagelevel as $css) {

        $linkcss = "<link href='$base_url" . $css . "' rel='stylesheet' type='text/css' media='all'/>
							";
        echo $linkcss;
    }


    ?>
    <link href="<?php echo base_url(); ?>assets/css/material/theme/<?php echo $theme; ?>.css" rel="stylesheet" id="theme" />
    <link href="<?php echo base_url(); ?>assets/plugins/gritter/css/jquery.gritter.css" rel="stylesheet" />

    <link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,400,300,600,700%7CRaleway:700' rel='stylesheet' type='text/css'>
    <script src="<?php echo base_url() . '/assets/frontendpenta/'; ?>js/modernizr-2.6.2-respond-1.1.0.min.js"></script>
    <style>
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

        .text-wrap {
            white-space: normal;
        }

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
    <div class="loader">
        <div class="spinner">
            <div class="double-bounce1"></div>
            <div class="double-bounce2"></div>
        </div>
    </div>
    <div class="loader" style="opacity: 0; display: none;">
    		<div class="spinner">
			  <div class="double-bounce1"></div>
			  <div class="double-bounce2"></div>
			</div>
    	</div>
    <div class="nav-container">
        <nav class="top-bar overlay-bar offscreen-menu">
            <div class="container">

                <div style="padding-top: 20px" class="row nav-menu clearfix">
                    <div class="col-sm-6 col-xs-6">
                        <a href="index.html">
                            <h3 class="text-dark"><strong>DISKOPNAKER</strong> Boyolali</h3>
                        </a>
                    </div>

                    <div class="col-sm-6 text-right pull-right col-xs-6">
                        <div class="offscreen-toggle">
                            <i class="icon icon_menu text-white"></i>
                        </div>
                    </div>
                </div>
                <!--end of row-->

               
                <!--end of row-->

            </div>
            <!--end of container-->

            <div class="offscreen-container">
                <img style="width: 400px;" alt="logo" class="logo" src="<?php echo base_url() . '/assets/frontendpenta/wall/dinaskop-dark.png'; ?>"><br><br>
                <ul class="menu">
                    <li><a href="#menu1" class="inner-link" target="default">Penyebaran Pencari Kerja di Boyolali Berdasarkan Kecamatan dan Gender</a></li>
                    <li><a href="#menu2" class="inner-link" target="default">Penyebaran Gender Pekerja Berdasarkan Kategori Perusahaan</a></li>
                    <li><a href="#menu3" class="inner-link" target="default">Penyebaran Pekerja Berdasarkan Kecamatan</a></li>
                    <li><a href="#menu4" class="inner-link" target="default">GRAFIK PENCARI KERJA DI BOYOLALI</a></li>
                    <li><a href="#menu5" class="inner-link" target="default">Penyebaran Pekerja Berdasarkan Kecamatan</a></li>
                    <li><a href="#menu6" class="inner-link" target="default">GRAFIK PENCARI KERJA DI BOYOLALI</a></li>
                    <li><a href="#menu7" class="inner-link" target="default">Penyebaran Pencari Kerja Berdasarkan Usia</a></li>
                    <li><a href="#menu8" class="inner-link" target="default">Penyebaran Pencari Kerja di Boyolali Berdasarkan Kecamatan dan Gender</a></li>
                </ul>
                <ul class="social-icons">
                    <li>
                        <a href="#">
                            <i class="icon social_twitter"></i>
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <i class="icon social_facebook"></i>
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <i class="icon social_instagram"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>


    </div>