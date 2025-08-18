 <!-- Sidenav Black Overlay-->
 <div class="sidenav-black-overlay"></div>
    <!-- Side Nav Wrapper-->
    <div class="suha-sidenav-wrapper" id="sidenavWrapper">
      <!-- Sidenav Profile-->
      <div class="sidenav-profile">
        <div class="user-profile"><img src="<?php echo $master["folder_assets"]; ?>img/bg-img/9.jpg" alt=""></div>
        <div class="user-info">
          <h6 class="user-name mb-0"><?php echo $namamember ?></h6>
          <p class="available-balance">Balance <span>$<span class="counter">523.98</span></span></p>
        </div>
      </div>
      <!-- Sidenav Nav-->
      <ul class="sidenav-nav ps-0">
        <li><a href="<?php echo $master["folder_assets"]; ?>profile.html"><i class="lni lni-user"></i>My Profile</a></li>
        <li><a href="<?php echo $master["folder_assets"]; ?>notifications.html"><i class="lni lni-alarm lni-tada-effect"></i>Notifications<span class="ms-3 badge badge-warning">3</span></a></li>
        <li class="suha-dropdown-menu"><a href="<?php echo $master["folder_assets"]; ?>#"><i class="lni lni-cart"></i>Shop Pages</a>
          <ul>
            <li><a href="<?php echo $master["folder_assets"]; ?>shop-grid.html">- Shop Grid</a></li>
            <li><a href="<?php echo $master["folder_assets"]; ?>shop-list.html">- Shop List</a></li>
            <li><a href="<?php echo $master["folder_assets"]; ?>single-product.html">- Product Details</a></li>
            <li><a href="<?php echo $master["folder_assets"]; ?>featured-products.html">- Featured Products</a></li>
            <li><a href="<?php echo $master["folder_assets"]; ?>flash-sale.html">- Flash Sale</a></li>
          </ul>
        </li>
        <li><a href="<?php echo $master["folder_assets"]; ?>pages.html"><i class="lni lni-empty-file"></i>All Pages</a></li>
        <li class="suha-dropdown-menu"><a href="<?php echo $master["folder_assets"]; ?>wishlist-grid.html"><i class="lni lni-heart"></i>My Wishlist</a>
          <ul>
            <li><a href="<?php echo $master["folder_assets"]; ?>wishlist-grid.html">- Wishlist Grid</a></li>
            <li><a href="<?php echo $master["folder_assets"]; ?>wishlist-list.html">- Wishlist List</a></li>
          </ul>
        </li>
        <li><a href="<?php echo $master["folder_assets"]; ?>settings.html"><i class="lni lni-cog"></i>Settings</a></li>
        <li><a href="<?php echo base_url() . 'Homeajarbakul/logout'; ?>"><i class="lni lni-power-switch"></i>Sign Out</a></li>
      </ul>
      <!-- Go Back Button-->
      <div class="go-home-btn" id="goHomeBtn"><i class="lni lni-arrow-left"></i></div>
    </div>