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




    <link href="https://fonts.googleapis.com/css?family=Roboto:100,100italic,300,300italic,400,400italic,500,500italic,700,700italic,900,900italic" rel="stylesheet" type="text/css" />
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

    ?>

    <link href="<?php echo base_url(); ?>assets/css/material/theme/<?php echo $theme; ?>.css" rel="stylesheet" id="theme" />
    <link href="<?php echo base_url(); ?>assets/plugins/gritter/css/jquery.gritter.css" rel="stylesheet" />


    <!-- ================== BEGIN BASE JS ================== -->

    <!-- ================== END BASE JS ================== -->
    <?php

    $base_url = base_url();
    foreach ($csspagelevel as $css) {

        $linkcss = "<link href='$base_url" . $css . "' rel='stylesheet' />
					  ";
        echo $linkcss;
    }

    echo "<link href='$base_url" . $css . "' rel='stylesheet' />";

    $js = "assets/leafletmap/js/map.js?version=" . getLastVersion();
    echo "<script src='$base_url" . $js . "'></script>
      ";




    ?>
    <style>
        /* .croppie-container .cr-image{
        display : none;
    } */

        ul.nav-menu li {
            transition: all 0.3s;
        }

        ul.nav-menu li:hover {
            background: #485b64;
            color: white;
        }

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

        .datetanggal {
            z-index: 999 !important;
        }

        #divbuttondetail {
            z-index: 900 !important;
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

        /* Lightbox over map */
        /* Leaflet map z-index is at 99999 */
        .lightboxOverlay,
        .lightbox {
            z-index: 999999;
        }

        /* Linear Progress Indicator */
        @keyframes loadinganim {
            0% {
                margin-left: 0%;
                width: 0%;
            }

            50% {
                margin-left: 0%;
                width: 100%;
            }

            100% {
                margin-left: 100%;
                width: 100%;
            }
        }

        .linear-progress-indicator {
            height: 5px;
            background-color: #e7e7e7;
            border-radius: 5px;
            overflow: hidden;
        }

        .linear-progress-indicator>div {
            height: 100%;
            width: 0%;
            background-color: orange;
            border-radius: 5px;
            margin-left: 10%;
            animation: loadinganim 2s infinite;
        }
    </style>

    <script>
        BASE_URL = "<?= base_url() ?>";
    </script>
    <script>
       
    </script>
</head>

<body>
    <!-- begin #page-loader -->
    <div id="page-loader" class="fade show"><span class="spinner"></span></div>
    <!-- end #page-loader -->

    <!-- begin #page-container -->
    <?php
    //fade page-without-sidebar page-header-fixed show
    $adasidebar = true;
    $minified = (isset($master["minified"])) ? $master["minified"] : false;

    if ($minified) {
        //fade page-sidebar-minified page-sidebar-fixed page-header-fixed show
        $classheader = "fade page-sidebar-minified page-sidebar-fixed page-header-fixed show";
    } else {
        $classheader = "fade page-sidebar-fixed page-header-fixed show";
    }

    if (isset($master["sidebar"])) {
        $sidebar = $master["sidebar"];
        if (!$sidebar) {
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
                $linknewtab = base_url() . $scope . "/Home";
                ?>
                <a target="_blank" href="<?php echo $linknewtab; ?>" class="navbar-brand"></span>
                    <b><?php echo !empty($idt) ? $idt["juduldepan"] : ""; ?></b>
                    <?php echo isset($idt["head"]) ? $idt["head"] : "";  ?></a>
                <button type="button" class="navbar-toggle" data-click="sidebar-toggled">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
            </div>
            <!-- end navbar-header -->
            <input type='hidden' id='nourut' value='112211221122' />
            <input type='hidden' id='nisn' value='1811' />

            <!-- begin header-nav -->
            <ul class="navbar-nav navbar-right">
                <?php
                if (KELOMPOKAPLIKASI == "PENJUALAN") {
                ?>
                    <!-- <li>
                    <a id='addinputpenjualantop' class="btn btn-default btn-md" data-toggle='tooltip'
                        title='Input Penjualan'>
                        <i class="fa fa-plus-square text-success"></i>
                    </a>
                </li>
                <li>
                    <a id='showdatapenjualan' class="btn btn-default btn-md" data-toggle='tooltip'
                        title='Data Penjualan'>
                        <i class="fa fa-database text-warning"></i>
                    </a>
                </li> -->
                <?php
                } elseif (KELOMPOKAPLIKASI == "KONTRUKSI") {
                ?>
                    <li>
                        <a id='showdataproyek' class="btn btn-default btn-md" data-toggle='tooltip' title='Data Proyek'>
                            <i class="fa fa-database text-warning"></i>
                        </a>
                    </li>
                <?php
                }
                ?>

                <!-- <li>
                    <form class="navbar-form">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Enter keyword" />
                            <button type="submit" class="btn btn-search"><i class="fa fa-search"></i></button>
                        </div>
                    </form>
                </li> -->
                <!-- <li class="dropdown">
					<a href="javascript:;" data-toggle="dropdown" class="dropdown-toggle f-s-14" id="detailnotifikasi">
						<i class="fa fa-bell"></i>
						<span id="jmlnotifikasi" class="label"></span>
					</a>
					<ul class="dropdown-menu media-list dropdown-menu-right" id="isinotifikasi">
						<li class="dropdown-footer text-center">
							<a href="javascript:;">Selengkapnya</a>
						</li>
					</ul>
				</li> -->

                <li class="dropdown navbar-user">
                    <a href="javascript:;" class="dropdown-toggle" data-toggle="dropdown">
                        <img src="<?php echo base_url() . 'img/profil/' . $user['photo']; ?>" alt="" />
                        <span class="d-none d-md-inline"><?php echo $user["user"]; ?></span> <b class="caret"></b>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <?php
                        $idlevel = $this->session->userdata("idlevel");
                        $ax = $this->db->query("select pindahdivisi from m_level where id='$idlevel'")->row_array();
                        $pindah = $ax["pindahdivisi"];
                        if ($pindah == "1") {
                            //  echo "<a id='pindahdivisi' href='javascript:void(0)' class='dropdown-item'>Pindah Divisi</a>";
                        }
                        ?>
                        <?php
                        if (COMPANY_ID == "HIPENTA") {
                        ?>
                            <a href="<?php echo base_url() . 'Homepenta'; ?>" class="dropdown-item">Log Out</a>
                        <?php
                        } else {
                        ?>
                            <a href="<?php echo base_url() . 'Auth/logout'; ?>" class="dropdown-item">Log Out</a>
                        <?php
                        }

                        ?>

                    </div>
                </li>
            </ul>
            <!-- end header navigation right -->
        </div>
        <!-- end #header -->


        <?php
        if ($adasidebar) {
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
                                    <img src="<?php echo base_url() . 'img/profil/' . $user['photo']; ?>" alt="" />
                                </div>
                                <div class="info">
                                    <?php echo $user["user"]; ?>
                                    <?php
                                    $idlevel = getIdLevel("ADMIN PERUSAHAAN");
                                    $idlevellpk = getIdLevel("ADMIN LEMBAGA PELATIHAN");
                                    $idlevelsession = $this->session->userdata("idlevel");
                                    if (COMPANY_ID == "HIPENTA" && ($idlevel == $idlevelsession)) {
                                        $idperusahaan = $this->session->userdata("idperusahaan");
                                        $nama = getNamaPerusahaan($idperusahaan);
                                    ?>
                                        <small><?php echo $nama; ?></small>
                                    <?php
                                    } elseif (COMPANY_ID == "HIPENTA" && ($idlevellpk == $idlevelsession)) {
                                        $idperusahaan = $this->session->userdata("idperusahaan");
                                        $nama = getNamaLembaga($idperusahaan);
                                    ?>
                                        <small><?php echo $nama; ?></small>
                                    <?php
                                    } else {
                                    ?>
                                        <small><?php echo $this->session->userdata("level"); ?></small>
                                    <?php
                                    }
                                    ?>

                                </div>
                            </a>
                        </li>
                        <li>
                            <ul class="nav nav-profile">
                                <li><a href="javascript:;"><i class="fa fa-cog"></i> User Profil</a></li>
                            </ul>
                        </li>
                    </ul>
                    <!-- end sidebar user -->
                    <ul class="nav">
                        <li class="nav-header">Navigation</li>
                        <?php
                        $idmenu = $master["idmenu"];
                        echo getMenu($idmenu);
                        ?>
                        <li><a href="javascript:;" class="sidebar-minify-btn" data-click="sidebar-minify"><i class="fa fa-angle-double-left"></i></a></li>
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
                $menuaktif = $this->session->userdata("menuaktif");
                $submenuaktif    = $this->session->userdata("submenuaktif"); //""; // $this->session->userdata->("idmenu");
                echo "<li class='breadcrumb-item'>
                            <a href='javascript:;'>" . $menuaktif . "</a>
                            </li>
                            <li class='breadcrumb-item active'>" . $submenuaktif . "</li>";


                ?>
            </ol>
            <!-- end breadcrumb -->
            <!-- begin page-header -->
            <h1 class="page-header" style="margin-top:30px"><?php echo $submenuaktif ?>
                <?php
                $idlevelkeg = getIdLevel("ADMIN KEGIATAN");
                if (COMPANY_ID == "HIPENTA" && ($idlevel == $idlevelsession)) {
                    $idperusahaan = $this->session->userdata("idperusahaan");
                    $nama = getNamaPerusahaan($idperusahaan);
                ?>
                    <small><?php echo $nama; ?></small>
                <?php
                } elseif (COMPANY_ID == "DASHBOARD DPUPR PROV BANTEN" && ($idlevelkeg == $idlevelsession)) {
                    $idkegiatan = $this->session->userdata("idkegiatan");
                    $namakegiatan = $this->session->userdata("kegiatan");
                    $idprogram = getParentProgram($idkegiatan);
                    $na = $this->db->query("select nama from m_bidangprogram where id=$idprogram")->row_array();
                    $program = $na["nama"];

                ?>
                    <small><?php echo $program . " - " . $namakegiatan; ?></small>
                <?php


                } else {
                ?>
                    <small><?php echo getNamaDivisi(); ?></small>
                <?php
                }
                ?>

            </h1>
            <!-- end page-header -->