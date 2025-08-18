  <style>
.text-white {
    color: #000 !important;
}
  </style>
  <body>
    <!-- Preloader-->
    <div class="preloader" id="preloader">
      <div class="spinner-grow text-secondary" role="status">
        <div class="sr-only">Loading...</div>
      </div>
    </div>
    <!-- Header Area-->
    <div class="header-area" id="headerArea">
      <div class="container h-100 d-flex align-items-center justify-content-between">
        <!-- Logo Wrapper-->
        <div class="logo-wrapper"><a href="<?php echo $master["folder_assets"]; ?>home.html"><img src="<?php echo $master["folder_assets"]; ?>img/core-img/logo-small.png" alt=""></a></div>
        <!-- Search Form-->
        <div class="top-search-form">
          <form action="" method="">
            <input class="form-control" type="search" placeholder="Enter your keyword">
            <button type="submit"><i class="fa fa-search"></i></button>
          </form>
        </div>
        <!-- Navbar Toggler-->
        <?php 
         if($statusmember =="oke"){?>
          <div class="suha-navbar-toggler d-flex flex-wrap" id="suhaNavbarToggler"><span></span><span></span><span></span></div>
         <?php }else{?>
          <div class="suha-navbar-toggler d-flex flex-wrap" id=""><a style="color:black;font-size:12px" href="<?php echo base_url()?>login ">Masuk</a> </div>
          <div class="suha-navbar-toggler d-flex flex-wrap" id=""><a style="color:black;font-size:12px" href="<?php echo base_url()?>register ">Daftar</a> </div>
        <?php }
        
        ?>
        
      </div>
    </div>



    <!-- PWA Install Alert-->
    <!-- <div class="toast pwa-install-alert shadow bg-white" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000" data-bs-autohide="true">
      <div class="toast-body">
        <div class="content d-flex align-items-center mb-2"><img src="<?php //echo $master["folder_assets"]; ?>img/icons/icon-72x72.png" alt="">
          <h6 class="mb-0">Add to Home Screen</h6>
          <button class="btn-close ms-auto" type="button" data-bs-dismiss="toast" aria-label="Close"></button>
        </div><span class="mb-0 d-block">Add Suha on your mobile home screen. Click the<strong class="mx-1">"Add to Home Screen"</strong>button &amp; enjoy it like a regular app.</span>
      </div>
    </div> -->

    <div class="page-content-wrapper">
      <div class="container">
        <div class="pt-3">
          <!-- Hero Slides-->
          <div class="hero-slides owl-carousel">

            <!-- Single Hero Slide-->
            <?php echo getSliderPromo_a() ?>

          </div>
        </div>
      </div>

      <!-- Product Catagories-->

      <div class="product-catagories-wrapper py-3">
        <!-- <div class="container">
          <div class="section-heading">
            <h6>Product Categories</h6>
          </div>
          <div class="product-catagory-wrap">
            <div class="row g-3">
            <?php //echo getKategoriProduk() ?>
            </div>
          </div>
        </div> -->
      </div>

        <!-- Flash Sale Slide-->
        <div class="flash-sale-wrapper">
        <div class="container">
          <div class="section-heading d-flex align-items-center justify-content-between">
          <h6>Brand Pilihan</h6><a class="btn btn-danger btn-sm" href="allbrand">View All</a>
            <!-- Please use event time this format: YYYY/MM/DD hh:mm:ss-->
            
          </div>
          <!-- Flash Sale Slide-->
          <div class="flash-sale-slide owl-carousel">
          <?php echo getBrandPilihan_a() ?>
           
          </div>
        </div>
        <div class="container">
          <!--.text-center.mt-3-->
          <!--a.btn.btn-warning.btn-sm(href="flash-sale.html") View All-->
        </div>
      </div>
 
      <!-- Top Products-->
      <div class="top-products-area clearfix py-3">
        <div class="container">
          <div class="section-heading d-flex align-items-center justify-content-between">
            <h6>Produk Terbaru</h6><a class="btn btn-success btn-sm" href="allproduk">View All</a>
          </div>
          <div class="row g-3">
              <?php echo getProduct_a(); ?>
          </div>
        </div>
      </div>

      <div class="page-content-wrapper">
      <div class="container">
        <!-- Profile Wrapper-->
        <div class="profile-wrapper-area py-3">
          <!-- User Information-->
          

            <div class="post-content py-3 mb-3">
              <div class="container">
                <h6>Ajar Bakul</h6>
                <?php echo getProfilEcommerce() ?>
              
              </div>
            </div>


            <div class="card billing-information-title-card bg-success">
              <div class="card-body">
                <h6 class="text-center mb-0 text-white">Hubungi Kami</h6>
              </div>
            </div>
          <!-- User Meta Data-->
          <div class="card user-data-card">
              <div class="card-body">                                   
                <div class="single-profile-data d-flex align-items-center justify-content-between">
                  <div class="title d-flex align-items-center"><i class="lni lni-whatsapp"></i><span>cs</span></div>
                  <div class="data-content"><?php echo getNoWaIdentitas() ?></div>
                </div>
                <div class="single-profile-data d-flex align-items-center justify-content-between">
                  <div class="title d-flex align-items-center"><i class="lni lni-whatsapp"></i><span>sales</span></div>
                  <div class="data-content"><?php echo getNoWaIdentitas() ?></div>
                </div>
                <div class="single-profile-data d-flex align-items-center justify-content-between">
                  <div class="title d-flex align-items-center"><i class="lni lni-phone"></i><span>phone</span></div>
                  <div class="data-content"><?php echo getNoTelp() ?></div>
                </div>
                <div class="single-profile-data d-flex align-items-center">
                  <div class="title d-flex align-items-center"><i class="lni lni-envelope"></i><span>email</span></div>
                  <div class="data-content"><?php echo getEmail() ?></div>
                </div>
              </div>
            </div>

        </div>
      </div>
    </div>

     
    <!-- Internet Connection Status-->
    <div class="internet-connection-status" id="internetStatus"></div>
    <!-- Footer Nav-->
   