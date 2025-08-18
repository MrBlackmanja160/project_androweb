<div class="footer-nav-area" id="footerNav">
<div class="wabutton"></div>
      <div class="container h-100 px-0">
        <div class="suha-footer-nav h-100">
          <ul class="h-100 d-flex align-items-center justify-content-between ps-0">
            <li class="active"><a href="<?php echo base_url() ?>"><i class="lni lni-home"></i>Home</a></li>
         
            <li><a href="<?php base_url()?>"><i class="lni lni-shopping-basket"></i>Cart</a></li>
           
            <li><a href="<?php base_url()?>"><i class="lni lni-cog"></i>Settings</a></li>
          </ul>
        </div>
      </div>
     
    </div>
    <!-- arif bikull -->
    <!-- All JavaScript Files-->
    <script src="<?php echo $master["folder_assets"]; ?>js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo $master["folder_assets"]; ?>js/jquery.min.js"></script>
    <script src="<?php echo $master["folder_assets"]; ?>js/waypoints.min.js"></script>
    <script src="<?php echo $master["folder_assets"]; ?>js/jquery.easing.min.js"></script>
    <script src="<?php echo $master["folder_assets"]; ?>js/owl.carousel.min.js"></script>
    <script src="<?php echo $master["folder_assets"]; ?>js/jquery.counterup.min.js"></script>
    <script src="<?php echo $master["folder_assets"]; ?>js/jquery.countdown.min.js"></script>
    <script src="<?php echo $master["folder_assets"]; ?>js/default/jquery.passwordstrength.js"></script>
    <script src="<?php echo $master["folder_assets"]; ?>js/default/dark-mode-switch.js"></script>
    <script src="<?php echo $master["folder_assets"]; ?>js/default/no-internet.js"></script>
    <script src="<?php echo $master["folder_assets"]; ?>js/default/active.js"></script>
    <script src="<?php echo $master["folder_assets"]; ?>js/pwa.js"></script>


    <script src="<?php echo base_url(); ?>assets/plugins/whatsapp/floating-wpp.min.js"></script>

    <?php
      $base_url = base_url();
      foreach($jspagelevel as $js){
        $linkjs = "<script src='$base_url".$js."'></script>
              ";
        echo $linkjs;
        } 
  	?>

    <script>
      var Nowa;

      $(document).ready(function(){
          Nowa = <?php echo getNoWaIdentitas()?>;
         $(function () {
         $('.wabutton').floatingWhatsApp({
            phone: Nowa,
            popupMessage: 'Selamat Datang',
            showPopup: true,
            message: 'Halo, saya ingin bertanya',
            position: 'right', 
            headerTitle: 'Ajar Bakul',
            zIndex: 10000,
            size: '50px',
         });
         });


      })
   </script>
  </body>
</html>