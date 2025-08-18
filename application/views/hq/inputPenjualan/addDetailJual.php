<?php
// $act                   = $this->input->post("action");
// $id                    = ($act=="edit")? $this->input->post("id"):"";
// $master['id_item']     = $id;
// $master["act"]         = $act;
$firstcolumn           = "search";
// $master['firstcolumn'] = $firstcolumn;
$modal = $master["modal"];

// //$showie = iemaster($master,$items,"1","7"); // ie($master,$items);
// $showie = iedetail($master,$items,"1","7",$temp_id,"pluspajak"); 
// echo "<input type='hidden' id='harga' value=''\>";
// echo $showie;

if($jenis=="room"){
  $tampilkolom = $master["dtroom"]["tampilkolom"];
  $judul       = $master["dtroom"]["judul"];
}elseif($jenis=="itemcafe"){
  $tampilkolom = $master["dtcafe"]["tampilkolom"];
  $judul       = $master["dtcafe"]["judul"];
}elseif($jenis=="itemkitchen"){
  $tampilkolom = $master["dtkitchen"]["tampilkolom"];
  $judul       = $master["dtkitchen"]["judul"];
}elseif($jenis=="paket"){
  $tampilkolom = $master["dtpaket"]["tampilkolom"];
  $judul       = $master["dtpaket"]["judul"];
}

?>

<div class="col-md-12 ui-sortable">
        <div class="panel panel-<?php echo getPanelColorTheme(); ?>">
            <!-- begin panel-heading -->
            <div class="panel-heading ui-sortable-handle">
                <div class="panel-heading-btn">
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
                    <a href="javascript:;" data-dismiss='modal' class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>
                </div>
                <h4 class="panel-title"><?php echo $judul; ?></h4>
            </div>
            <!-- end panel-heading -->
            <!-- begin panel-body -->
            <div class="panel-body">
            <table id="<?php echo $master['idTabelSearch'];?>" class="table table-striped table-bordered" style="width: 100%">
                    <thead>
                        <tr>
                          <?php 
                                  foreach ($tampilkolom as $k) {
                                  echo "<th>$k</th>";
                                  }
                          ?>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
             
            </div>
            <!-- end panel-body -->
        </div>
    </div>

<script>
$.fn.modal.Constructor.prototype._enforceFocus = function() {};


$('body').on('keydown', { keys: 'esc' }, event => { 
        $("#modalM7").modal("hide");  
      });


$("#<?php echo $modal; ?>").on("shown.bs.modal", function() {
		setTimeout(function() {
			$("#<?php echo $firstcolumn; ?>").focus();
		}, 200);
	});

  $('.selectpicker').selectpicker();
  $('.selectpicker').on( 'hide.bs.select', function ( ) {
    $(this).trigger("focusout");
  });

  var idTabel = "<?php echo $master["idTabelSearch"] ?>";
  var jenis   = "<?php echo $jenis; ?>";

  if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
		var table = $("#" + idTabel).DataTable({
            dom: yAdd == "Y" ? 'frtip' : 'frtip' ,
            responsive: true,
            autoFill: true,
            colReorder: false,
            keys: false,
            rowReorder: false,
            select: true,
			columnDefs: [
				{
					targets: [6,7,8], // your case first column
					className: "text-right"
                },
                {
					targets: [9], // your case first column
					className: "text-center"
				}
			],
			processing: true, //Feature control the processing indicator.
			serverSide: true, //Feature control DataTables' server-side processing mode.
			order: [], //Initial no order.

			// Load data for the table's content from an Ajax source
			ajax: {
				url: base_url + scope + "/" + controller  +"/ajax_listDet/"+jenis,
				type: "POST",
				cache: true
			},
        });
    }


</script>


