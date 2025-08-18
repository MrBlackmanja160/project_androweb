


<div class="banner carousel slide" id="recommended-item-carousel" data-ride="carousel">
  <div class="slides carousel-inner">
    <?php 
       echo getSlider();
    ?>
   
  </div>
  <a class="left recommended-item-control" href="#recommended-item-carousel" data-slide="prev">
    <img src="<?php echo $master["folder_assets"]; ?>img/home/slider/prev.png">
    </a>
  <a class="right recommended-item-control" href="#recommended-item-carousel" data-slide="next">
    <img src="<?php echo $master["folder_assets"]; ?>img/home/slider//next.png">
  </a>
</div><!--end banner-->



<div class="mainContent clearfix">
  <div class="container">
    <div class="row clearfix">

      <div class="col-sm-8 col-xs-12">
        <div class="videoNine clearfix">
          <div class="videoArea clearfix">
            <h3>Selamat Datang di <?php echo getInstansi(); ?></h3>
            <div class="row">
              <?php
                  $sekilas = $this->db->query("select * from menustatis where id='sekilas-info'")->row_array();
                  $contentgambar = $sekilas["contentgambar"];
                  $textcontent = $sekilas["textcontent"];
                  $urlgambar = base_url()."assets/images/lampiran/".$contentgambar; 
                  $content = substr(strip_tags(html_entity_decode($textcontent)),0,320);
                  $urlsekilas = base_url()."profil/sekilas-info";
              ?>
              <div class="col-lg-8 col-md-7 col-xs-12 videoLeft">
              <img src="<?php echo $urlgambar ?>" >
              </div><!-- videoLeft -->
              <div class="col-lg-4 col-md-5 col-xs-12 videoRight">
              <p><?php echo $content; ?></p>
              <a href="<?php echo $urlsekilas; ?>" class="btn btn-block learnBtn">Selengkapnya</a>
              </div><!-- videoRight -->
            </div><!-- row -->
          </div><!-- videoArea -->

          <div class="related_post_sec single_post">
            <h3>PENGUMUMAN</h3>
             <?php echo getPengumuman(); ?>
            
          </div><!--related_post_sec-->

      </div><!--videoNine-->
      </div><!-- col-sm-8 col-xs-12 -->

     

   