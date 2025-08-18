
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
        <!-- Back Button-->
        <div class="back-button"><a href="">
            <!-- <svg class="bi bi-arrow-left" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
              <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"></path>
            </svg> -->
            </a></div>
        <!-- Page Title-->
        <div class="page-heading">
       
          <h6 class="mb-0"><?php echo $dtmerk["merk"] ?></h6>
        </div>
        <!-- Filter Option-->
        <!-- <div class="filter-option" id="suhaNavbarToggler"><i class="lni lni-cog"></i></div> -->
        <div class="filter-option" id="#"></i></div>
      </div>
    </div>
    <!-- Sidenav Black Overlay-->
    <div class="sidenav-black-overlay"></div>
    <!-- Side Nav Wrapper-->
    <div class="suha-sidenav-wrapper filter-nav" id="sidenavWrapper">
      <!-- Catagory Sidebar Area-->
      
      <!-- Go Back Button-->
      <div class="go-home-btn" id="goHomeBtn"><i class="lni lni-arrow-left"></i></div>
    </div>
    <div class="page-content-wrapper">
      <!-- Catagory Single Image-->
      <div class="pt-3">
        <div class="container">
        <?php
        $linkgambar = base_url()."assets/images/lampiran/".$dtmerk["contentgambar"];
        ?>
          <div class="catagory-single-img" style="background-image: url('<?php echo $linkgambar ?>')"></div>
        </div>
      </div>

      <div class="top-products-area py-3">
        <div class="container">
              <div class="user-info">
                <p class="mb-0">Jumlah Produk</p>
                <h5 class="mb-0">1</h5>
              </div>
        </div>
      </div>

      <div class="product-description pb-3">
        <!-- Product Title & Meta Data-->
      <div class="product-title pb-1 mb-1 py-1">
        
          <!-- Ratings-->
          <div class="product-ratings">
            <div class="text-center">
              <div class="ratings">
                <span class="ps-1">Anda dapat berbelanja di Ajarbakul dengan harga grosir!</span>
              </div>
            </div>

            <div class="text-center">
              <div class="ratings">
                <span class="ps-1">Harga Terbaik ✔ | 100% Asli ✔ | Pengiriman Terjamin ✔</span>
              </div>
            </div>

          </div>
          
        </div>
        
        </div>


      <!-- Top Products-->
      <div class="top-products-area py-3">
        <div class="container">
          <div class="section-heading d-flex align-items-center justify-content-between">
            <h6>Semua Produk</h6>
          </div>
            <?php echo getSubbrand($dtmerk["id"]); ?>
        </div>
      </div>
    </div>
    <!-- Internet Connection Status-->
    <div class="internet-connection-status" id="internetStatus"></div>
   