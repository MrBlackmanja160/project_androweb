  <style>
    .single-product-slide{
      height: 480px;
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
        <!-- Back Button-->
        <div class="back-button"><a href="">
            <!-- <svg class="bi bi-arrow-left" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
              <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"></path>
            </svg> -->
            </a></div>
        <!-- Page Title-->
        <div class="page-heading">
          <h6 class="mb-0">Product Details</h6>
        </div>
        <!-- Navbar Toggler-->
        <div class="suha-navbar-toggler d-flex justify-content-between flex-wrap" id=""></div>
      </div>
    </div>

    
    <div class="page-content-wrapper">
    <div class="container">
        <div class="pt-3">
          <!-- Hero Slides-->
          <div class="hero-slides owl-carousel">
            <?php echo getDetslider_a($dtalbumbarang); ?>
          </div>
        </div>
      </div>

      
      
      <div class="product-description pb-3">
        <!-- Product Title & Meta Data-->
        <div class="product-title pb-1 mb-1 py-1"> </div>
        <div class="product-title bg-white pb-3 mb-3 py-3">
          <div class="container d-flex justify-content-between">
            <div class="p-title-price">
              <h6 class="mb-1"><?php echo $content["nama"]; ?></h6>
              <p class="sale-price mb-0">Rp. <?php echo getHargaJualEcommerce($content["id"]) ?></p>
            </div>
            <div class="p-wishlist-share"></div>
          </div>
          <!-- Ratings-->
          <div class="product-ratings">
            <div class="container d-flex align-items-center justify-content-between">
              <div class="ratings">
                <?php echo getRatingEcommerce($idbarang)?>
                <span class="ps-1"> ratings | 4 terjual</span>
              </div>
            
              
              <div class="total-result-of-ratings"><span>5.0</span><span>Very Good                                </span></div>
            </div>
          </div>
          
        </div>

        <div class="cart-form-wrapper bg-white mb-3 py-3">
          <div class="container">
          <h6>Link</h6>
          <div class="cart-form" >

          <?php 
          $btn = "";
          $linkshopee   = getLinkShopeeEcommerce($idbarang);
          $linklazada   = getLinkLazadaEcommerce($idbarang);
          $linkbklapak  = getLinkBukalapakEcommerce($idbarang);
          $linktokped   = getLinkTokopediaEcommerce($idbarang);
          $linkblibli   = getLinkBlibliEcommerce($idbarang);
          $linkjd       = getLinkJDEcommerce($idbarang);
         
          $btnshoppe    = ($linkshopee=="")? "hidden" : "";
          $btnlazada    = ($linklazada=="")? "hidden" : "";
          $btnbklapak   = ($linkbklapak=="")? "hidden" : "";
          $btntokped    = ($linktokped=="")? "hidden" : "";
          $btnblibli    = ($linkblibli=="")? "hidden" : "";
          $btnjd        = ($linkjd=="")? "hidden" : "";
          
          ?>
          <a href='<?php echo $linkshopee ?>'><button <?php echo $btnshoppe ?> class="btn btn-warning ms-1 addterjual" type="button">Shoppe</button></a>
          <a href='<?php echo $linklazada ?>'><button <?php echo $btnlazada ?> class="btn btn-primary ms-1 addterjual" type="button">Lazada</button></a>
          <a href='<?php echo $linkbklapak ?>'><button <?php echo $btnbklapak ?> class="btn btn-danger ms-1 addterjual" type="button">Buka Lapak</button></a>
          <a href='<?php echo $linktokped ?>'><button <?php echo $btntokped ?> class="btn btn-success ms-1 addterjual" type="button">Tokopedia</button></a>
          <a href='<?php echo $linkblibli ?>'><button <?php echo $btnblibli ?> class="btn btn-info ms-1 addterjual" type="button">Blibli</button></a>
          <a href='<?php echo  $linkjd ?>'><button <?php echo $btnjd ?> class="btn btn-danger ms-1 addterjual" type="button">JD.id</button></a>
          
          </div>
          </div>
        </div>
      
        <!-- Product Specification-->
        <div class="p-specification bg-white mb-3 py-3">
          <div class="container">
            <h6>Specifications</h6>
            <p><?php echo $content["textcontent"] ?></p>
          </div>
        </div>
        <!-- Rating & Review Wrapper-->
        
       

      </div>
    </div>
    <!-- Internet Connection Status-->
    <div class="internet-connection-status" id="internetStatus"></div>
   
