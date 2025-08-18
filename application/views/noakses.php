<div class="error">
			<div class="error-code m-b-10">500</div>
			<div class="error-content">
				<div class="error-message">User ditolak</div>
				<div class="error-desc m-b-30">
					Halaman ini tidak bisa anda akses<br />
					Gunakan User Cabang.
				</div>
				<div>
				<!--	<a href="index.html" class="btn btn-success p-l-20 p-r-20">Go Home</a> -->
				</div>
			</div>
		</div>




<!-- begin scroll to top btn -->
<a href="javascript:;" class="btn btn-icon btn-circle btn-success btn-scroll-to-top fade" data-click="scroll-top"><i
        class="fa fa-angle-up"></i></a>
<!-- end scroll to top btn -->
</div>

<div class="modal fade" id="modalM7">
    <div class="modal-dialog">
        <div class="modal-content">



        </div>
    </div>
</div>


<!-- end page container -->

<!-- ================== BEGIN BASE JS ================== -->
<!--<script src="<?php echo base_url(); ?>assets/plugins/jquery/jquery-3.3.1.min.js"></script> -->
<script src="<?php echo base_url(); ?>assets/plugins/jquery/jquery-1.9.1.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/jquery-ui/jquery-ui.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/js-cookie/js.cookie.js"></script>
<script src="<?php echo base_url(); ?>assets/js/theme/default.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/apps.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/page/inputtransaksi.js"></script>
<!-- ================== END BASE JS ================== -->

<!-- ================== END PAGE LEVEL JS ================== -->

<!-- ================== OWN 7SMARTS LEVEL JS ================== -->
<script src="<?php echo base_url();?>assets/plugins/select2/dist/js/select2.min.js"></script>
<script src="<?php echo base_url();?>assets/plugins/bootstrap-sweetalert/sweetalert.min.js"></script>
<script src="<?php echo base_url();?>assets/loading/src/loadingoverlay.min.js"></script>
<script src="<?php echo base_url();?>assets/js/jquery.mask.min.js"></script>

<script src="<?php echo base_url();?>assets/js/jqueryhotkey/jquery.hotkeys.js"></script>

<script>
var Master;
$(document).ready(function() {
    App.init();
    // TableManageButtons.init();
    Master = <?php echo json_encode($master); ?>;
    var base_url = "<?php echo base_url(); ?>";
    document.title = "<?php echo $this->session->userdata("judul");  ?>";

});
</script>
</body>

</html>