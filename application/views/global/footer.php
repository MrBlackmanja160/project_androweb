<form id="formkirim"></form>
</div>
        <!-- end #content -->


        <!-- begin scroll to top btn -->
        <!-- <a href="javascript:;" class="btn btn-icon btn-circle btn-success btn-scroll-to-top fade"
            data-click="scroll-top"><i class="fa fa-angle-up"></i></a> -->
        <!-- end scroll to top btn -->
    </div>
    <!-- end page container -->
	
	<!-- ================== BEGIN BASE JS ================== -->
    <script src="<?php echo base_url();?>assets/plugins/jquery/jquery-3.2.1.min.js"></script>
	<script src="<?php echo base_url();?>assets/plugins/jquery-ui/jquery-ui.min.js"></script>
	<script src="<?php echo base_url();?>assets/plugins/bootstrap/4.1.0/js/bootstrap.bundle.min.js"></script>
	<!--[if lt IE 9]>
		<script src="<?php echo base_url();?>assets/crossbrowserjs/html5shiv.js"></script>
		<script src="<?php echo base_url();?>assets/crossbrowserjs/respond.min.js"></script>
		<script src="<?php echo base_url();?>assets/crossbrowserjs/excanvas.min.js"></script>
	<![endif]-->
	<script src="<?php echo base_url();?>assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
	<script src="<?php echo base_url();?>assets/plugins/js-cookie/js.cookie.js"></script>
	<script src="<?php echo base_url();?>assets/js/theme/default.min.js"></script>
	<script src="<?php echo base_url();?>assets/plugins/gritter/js/jquery.gritter.js"></script>
	<script src="<?php echo base_url();?>assets/js/apps.min.js"></script>
	<script src="<?php echo base_url();?>assets/js/simple.money.format.js"></script>
	<script src="<?php echo base_url();?>assets/js/number-divider.js"></script>
	<script src="<?php echo base_url();?>assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js"></script>
	<script src="<?php echo base_url();?>assets/plugins/select2/dist/js/select2.min.js"></script>
	<script src="<?php echo base_url();?>assets/js/keyboard-shortcuts-keymap/jquery.keymap.js"></script>
	<script src="<?php echo base_url();?>assets/plugins/summernote/summernote.min.js"></script>


	<script src="https://cdn.jsdelivr.net/npm/recta/dist/recta.js"></script>
	
	<!-- <script src="https://www.gstatic.com/firebasejs/7.2.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/7.2.1/firebase-messaging.js"></script> -->
    <!-- For an optimal experience using Cloud Messaging, also add the Firebase SDK for Analytics. -->
    <!-- <script src="https://www.gstatic.com/firebasejs/7.2.1/firebase-analytics.js"></script> -->
	<!-- ================== END BASE JS ================== -->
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
			App.init();
			Master = <?php echo json_encode($master); ?>;
			var BASE_URL = "<?php echo base_url(); ?>";
			<?php 

			$menuaktif = $this->session->userdata("menuaktif") ;
			$submenuaktif    = $this->session->userdata("submenuaktif") ;
			$judul = isset($idt["judul"]) ? $idt["judul"] : "";
			$k = scopeInfo($scope);
			$kopjudul = $submenuaktif." | ".$judul ;//." | ".$k;
			
			?>
			document.title = "<?php echo $kopjudul ;  ?>";
			<?php echo $customscript;  ?>


			
		});

		

		
	</script>




</body>
</html>
