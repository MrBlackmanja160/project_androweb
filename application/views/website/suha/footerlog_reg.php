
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
    <script src="<?php echo $master["folder_assets"]; ?>js/default/active.js"></script>
    <script src="<?php echo $master["folder_assets"]; ?>js/pwa.js"></script>
 

    <?php
    $base_url = base_url();
	  foreach($jspagelevel as $js){
		  $linkjs = "<script src='$base_url".$js."'></script>
					  ";
		  echo $linkjs;
      } 

	?>
	<script>
	var Master;
	var table;
	var idTabel;
	<?php
		 if(isset($scripttgl)){
			echo $scripttgl;
		 } 
		?>
		
		$(document).ready(function() {
			Master = <?php echo json_encode($master); ?>;

			<?php echo $customscript;  ?>
			
		});

		

		
	</script>
  
  </body>
</html>