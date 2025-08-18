<div class="row">
    <div class="col-md-12">
        <div class="panel panel-<?php echo getPanelColorTheme(); ?>">
            <!-- begin panel-heading -->
            <div class="panel-heading">
                <div class="panel-heading-btn">
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default"
                        data-click="panel-expand"><i class="fa fa-expand"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success"
                        data-click="panel-reload"><i class="fa fa-redo"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning"
                        data-click="panel-collapse"><i class="fa fa-minus"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger"
                        data-click="panel-remove" id='tutuphistorirealisasi'><i class="fa fa-times"></i></a>
                </div>
                <h4 class="panel-title">Data Paket dan Realisasi</h4>
            </div>
            <!-- end panel-heading -->
            <!-- begin panel-body -->
            <div class="panel-body">
              <?php 

               $show  = infopaketrealisasi($idpaket,$idsubkegiatan);
               echo $show;

              ?>
            
            <div class='row' style='padding:20px'>
            <div class='col-md-12'>
            <div class='table-responsive'>
            <table id="tabeldata" class="table table-striped table-bordered" style="width: 100%;padding:20px">
                    <thead>
                        <tr>
                           <td>#</td>       
                           <td>Action</td>       
                           <td>Input</td>       
                           <!-- <td>Tanggal</td>        -->
                           <td>Keterangan</td>       
                           <td>Volume</td>       
                           <td>Harga</td>       
                           <td>Total</td>       
                           <td>Realisasi Fisik</td>       
                           <td>Aprrove</td>       
                           <!-- <td>Real Fis</td>        -->
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            
            </div>
            
            </div>
                
            </div>
            <!-- end panel-body -->
        </div>
    </div>
</div>

<script>

var yAdd = String(Master.yAdd);
var scope = String(Master.scope);
var controller =  String(Master.controller);

var base_url = "<?php echo base_url(); ?>";
var idpaket  = "<?php echo $idpaket; ?>";

idTabel = "tabeldata";
    console.log(idTabel);
	if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
		var table = $("#" + idTabel).DataTable({
            dom: yAdd == "Y" ? '<"#add">frtip' : 'frtip' ,
            buttons: [
                { extend: 'copy', className: 'btn-sm' },
                { extend: 'csv', className: 'btn-sm' },
                { extend: 'excel', className: 'btn-sm',exportOptions:{columns:[0,2,3,4,5,6,7,8,9,10,11,12]} },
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
					targets: [6,7], // your case first column
					className: "text-right"
                },
                {
					targets: [0,1,2,3,5,8], // your case first column
					className: "text-center"
				}
			],
			processing: true, //Feature control the processing indicator.
			serverSide: true, //Feature control DataTables' server-side processing mode.
			order: [], //Initial no order.

			// Load data for the table's content from an Ajax source
			ajax: {
				url: base_url + scope + "/" + controller  +"/ajax_list/" + idpaket,
				type: "POST",
				cache: true
			},
        });
    }
    $("#add").append(
        "<button data-idpaket='<?php echo $idpaket; ?>' id='add_iepaket' type='button' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i> Input Realisasi</button>"
    );

    


</script>