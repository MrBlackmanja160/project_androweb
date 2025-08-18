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
    <link href="<?php echo base_url();?>assets/plugins/jquery-ui/jquery-ui.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/plugins/bootstrap/4.1.0/css/bootstrap.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/plugins/font-awesome/5.0/css/fontawesome-all.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/plugins/animate/animate.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/css/default/style.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/css/default/style-responsive.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/css/default/theme/default.css" rel="stylesheet" id="theme" />
    <link href="<?php echo base_url();?>assets/plugins/summernote/summernote.css" rel="stylesheet" />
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
    <?php
       $idaplikasi = getIdAplikasi(COMPANY_ID);
       $ra = $this->db->query("select wallpaper from wall where isdeleted=0 and idaplikasi='$idaplikasi'");
       if($ra->num_rows()==0){
           $gb = "undercontruction.jpg";
       }else{
        $jmlwall = $ra->num_rows()-1;
       
        $dtwall = $ra->result_array();
        $rand = rand(0,$jmlwall);
        $gb = $dtwall[$rand]["wallpaper"];

       }
        
    ?>
        <div class="login-cover-image"
            style="background-image: url('<?php echo base_url().'assets/images/lampiran/'.$gb;?>')"
            data-id="login-cover-image"></div>
        <div class="login-cover-bg"></div>
    </div>
    <!-- begin #page-container -->

    <?php
    /*
     $d = $this->db->query("select * from menu where scope='hq' and level=2")->result_array();
   //  $d = $this->db->query("select * from menu where scope='hq' and level=1")->result_array();
     foreach($d as $k){
        $options = [
            'cost' => 10,
        ];
        
        
        $parent = $k["parent"];
        $j = $this->db->query("select id,menu from menu where id='$parent'")->row_array();
        $menu = $j["menu"];

        $y = $this->db->query("select id from menu where menu='$menu' and scope='store'")->row_array();
        

        $u["scope"]="store";
        $u["menu"] = $k["menu"];
        $u["level"] = $k["level"];
        $u["punyaSub"] = $k["punyaSub"];
        $u["anc"] = $k["anc"];
        $u["icon"] = $k["icon"];
        $u["urutlev1"] = $k["urutlev1"];
        $u["urutlev2"] = $k["urutlev2"];
        $u["parent"]   = $y["id"];

        print_r($u);
        
        $this->db->set('id', 'UUID()', FALSE);
    
    //insert all together
//    $this->db->insert('menu',$u);
    
    } 
    */
    ?>