</div>
<!-- end #content -->


<!-- begin scroll to top btn -->
<a href="javascript:;" class="btn btn-icon btn-circle btn-success btn-scroll-to-top fade" data-click="scroll-top"><i class="fa fa-angle-up"></i></a>
<!-- end scroll to top btn -->
</div>
<!-- end page container -->


<!-- ================== BEGIN BASE JS ================== -->
<script src="<?php echo base_url(); ?>assets/plugins/jquery/jquery-3.2.1.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/jquery-ui/jquery-ui.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/bootstrap/4.1.0/js/bootstrap.bundle.min.js"></script>
<!--[if lt IE 9]>
		<script src="<?php echo base_url(); ?>assets/crossbrowserjs/html5shiv.js"></script>
		<script src="<?php echo base_url(); ?>assets/crossbrowserjs/respond.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/crossbrowserjs/excanvas.min.js"></script>
	<![endif]-->
<script src="<?php echo base_url(); ?>assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/js-cookie/js.cookie.js"></script>
<script src="<?php echo base_url(); ?>assets/js/theme/default.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/apps.min.js"></script>
<!-- ================== END BASE JS ================== -->
<?php
$base_url = base_url();
foreach ($jspagelevel as $js) {
	$linkjs = "<script src='$base_url" . $js . "'></script>
					  ";
	echo $linkjs;
}
?>
<script>
	var Master;
	var table;
	var idTabel;
	$(document).ready(function() {
		App.init();
		Master = <?php echo json_encode($master); ?>;
		var base_url = "<?php echo base_url(); ?>";
		<?php echo $customscript;

		$menuaktif = $this->session->userdata("menuaktif");
		$submenuaktif    = $this->session->userdata("submenuaktif");
		$judul = $idt["juduldepan"];
		$k = scopeInfo($scope);
		$kopjudul = $submenuaktif . " | " . $judul . " | " . $k;

		?>

		function showloading(action) {
			$.LoadingOverlay(action, {
				image: "",
				fontawesome: "fa fa-cog fa-spin"
			});
		}

		let tree = {
			1: {
				2: '',
				3: {
					6: '',
					7: '',
				},
				4: '',
				5: ''
			}
		};

		let treeParams = {
			1: {
				trad: 'JavaScript'
			},
			2: {
				trad: 'jQuery'
			},
			3: {
				trad: 'React'
			},
			4: {
				trad: 'Angular'
			},
			5: {
				trad: 'Vue.js'
			},
			6: {
				trad: 'ReactJS'
			},
			7: {
				trad: 'React Native'
			}
		};

		// treeMaker(tree, {
		//   id: 'myTree',
		//   treeParams: treeParams
		// });

		treeMaker(tree, {
			id: 'myTree',
			treeParams: treeParams,
			card_click: function(element) {
				console.log(element);
			}
		});





		$('#using_json_2').jstree({
			'core': {
				'data': [{
						"id": "ajson1",
						"parent": "#",
						"text": "Simple root node"
					},
					{
						"id": "ajson2",
						"parent": "#",
						"text": "Root node 2",
						"state": {
							"opened": true
						},
					},
					{
						"id": "ajson3",
						"parent": "ajson2",
						"text": "Child 1",
						"state": {
							"opened": true
						},
					},
					{
						"id": "ajson4",
						"parent": "ajson2",
						"text": "Child 2"
					},
				]
			}
		});









	});
</script>
</body>

</html>