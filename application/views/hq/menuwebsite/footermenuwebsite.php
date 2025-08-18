</div>
        <!-- end #content -->


        <!-- begin scroll to top btn -->
        <a href="javascript:;" class="btn btn-icon btn-circle btn-success btn-scroll-to-top fade"
            data-click="scroll-top"><i class="fa fa-angle-up"></i></a>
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
	<script src="<?php echo base_url();?>assets/js/apps.min.js"></script>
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
		$(document).ready(function() {
			App.init();
			Master = <?php echo json_encode($master); ?>;
			var base_url = "<?php echo base_url(); ?>";
			<?php echo $customscript; 

			$menuaktif = $this->session->userdata("menuaktif") ;
			$submenuaktif    = $this->session->userdata("submenuaktif") ;
			$judul = $idt["juduldepan"];
			$k = scopeInfo($scope);
			$kopjudul = $submenuaktif." | ".$judul." | ".$k;
			
			?>

            $('#idscope').select2();
			document.title = "<?php echo $kopjudul ;  ?>";

			$("#idscope").on("change",function(e){
				var scopenya = $(this).val();
				// loadmenu(scopenya);

			})


			//script menu
			var scope = $("#idscope").val();
			// loadmenu(scope);
			
			function loadmenu(valscope){
				$.ajax({
					url  : "<?php echo base_url(); ?>hq/Menuwebsite/tampilMenu",
					type : "POST",
					data : {scope:valscope},
					success : function(msg){
						// $("#isimenu").html(msg);
					}
				})
			}


	idTabel = "<?php echo $master['idTabel'];?>";
	if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
		var table = $("#" + idTabel).DataTable({
            dom: '<"#add">frtip',
			responsive: true,
			paging:false,
			buttons: [
                { extend: 'copy', className: 'btn-sm' },
                { extend: 'csv', className: 'btn-sm' },
                { extend: 'excel', className: 'btn-sm' },
                { extend: 'pdf', className: 'btn-sm' },
                { extend: 'print', className: 'btn-sm' }
            ],
            responsive: true,
            autoFill: true,
            colReorder: false,
            keys: false,
            rowReorder: false,
            select: true,
			columnDefs: [
				{
					targets: [0], // your case first column
					className: "text-center"
				},
				{
					targets: [1], // your case first column
					className: "text-right"
				}
			],
			processing: true, //Feature control the processing indicator.
			serverSide: true, //Feature control DataTables' server-side processing mode.
			order: [], //Initial no order.

			// Load data for the table's content from an Ajax source
			ajax: {
				url: base_url + "hq/Menuwebsite/ajax_list",
				type: "POST",
				cache: true
			},
        });
    }
    $("#add").append(
        "<button data-level='1' data-idparent='' type='button' class='btn btn-success btn-md addmenu'><i class='fa fa-plus-circle'></i></button>"
	);
	
	

	$(document).on("click",".editmenuwebsite",function(e){
		e.preventDefault();
		var level    = $(this).data("level");
		var idparent = $(this).data("idparent");
		var action   = "edit";
		var id       = $(this).data("id");
		addGo(level,idparent,action,id);
	});

	$(document).on("click",".olahmenu",function(e){
		e.preventDefault();
		var id       = $(this).data("id");
	    window.location.href =  base_url + "hq/Menuwebsite/olahmenu/"+id;
		
	});



	

	$(document).on("click",".addmenu",function(e){
		e.preventDefault();
		var level    = $(this).data("level");
		var idparent = $(this).data("idparent");
		var action   = "add";
		var id       = "";
		addGo(level,idparent,action,id);
	});

	

	$(document).on("submit","#formmenu",function(e){
		e.preventDefault();
		var datanya = $("#formmenu").serialize();
        console.log(datanya);
        showloading("show");
		$.ajax({
            type: "POST",
            url: base_url + "hq/Menuwebsite/saveM7",
			data: datanya,
			success: function(msg) {
				var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                
                showloading("hide");

				if (Sukses == "Y") {
					$("#modalM7").modal("hide");
					var scopenya = $("#idscope").val();
					$("#" + idTabel)
						.DataTable()
						.ajax.reload(function(){
							
						});
					// loadmenu(scopenya);
				
				} else {
					$.LoadingOverlay("hide");
					swal("Gagal", Pesan, "warning");
				}
			}
		});

		return false;

	});

	function showloading(action){
        $.LoadingOverlay(action, {
            image       : "",
            fontawesome : "fa fa-cog fa-spin"
        });
    }

	
    function addGo(level,idparent,action,id) {
		showloading("show");
	//	var scope = $("#idscope").val();
		$.ajax({
			url: base_url + "hq/Menuwebsite/ieM7",
			cache: false,
			type: "post",
			data: { action: action, id: id ,idparent:idparent,level:level},
			success: function (msg) {
				showloading("hide");
              
				$("#bodyM7").html(msg);

				$("#modalM7").modal({
					backdrop: "static",
					keyboard: false // to prevent closing with Esc button (if you want this too)
				});
			}
        });
        
        return false;
	}

	$(document).on("click", ".hpsmenuwebsite", function (e) {
		var id = $(this).data("id");
		var item = $(this).data("item");
		e.preventDefault();
		e.stopImmediatePropagation();

		swal({
			title: "Anda Yakin?",
			text: "Hapus " + item + " ?!",
			icon: "warning",
			buttons: true,
			dangerMode: true
		}).then(willDelete => {
			if (willDelete) {
				hapusdata(id);
			} else {
				swal("Data Anda Aman");
			}
		});
    });
    
    function hapusdata(id) {
        //$.LoadingOverlay("show");
        showloading("show");
		$.ajax({
			type: "POST",
			url: base_url + "hq/Menuwebsite/hpsM7",
			cache: false,
			data: { id: id },
			success: function (msg) {
				var Sukses = msg.Sukses;
				var Pesan = msg.Pesan;
				if (Sukses === "Y") {
					showloading("hide");
					$("#" + idTabel)
						.DataTable()
						.ajax.reload(function(){
							
						});
					
				} else if (Sukses === "T") {
                    showloading("hide");
					swal("Poof! Data anda telah terhapus!", {
						icon: "success"
					});
					var scopenya = $("#idscope").val();
					// loadmenu(scopenya);
				}
			}
		});
	}



		});
	</script>
</body>
</html>
