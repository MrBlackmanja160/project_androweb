var getTabel = function(base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller =  String(Master.controller);
    var status_check_in =  String(Master.status_check_in);
    var temp_idcheckin =  String(Master.temp_idcheckin);
    var typeToko =  String(Master.typeToko);
    console.log(status_check_in);
    console.log(typeToko);
    
    idTabel = String(Master.idTabel);
    console.log(idTabel);
	if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
		var table = $("#" + idTabel).DataTable({
            dom: yAdd == "Y" ? '<"#add">Bfrtip' : 'frtip' ,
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
					targets: [], // your case first column
					className: "text-right"
                },
                {
					targets: [0,1,2], // your case first column
					className: "text-center"
				}
			],
			processing: true, //Feature control the processing indicator.
			serverSide: true, //Feature control DataTables' server-side processing mode.
			order: [], //Initial no order.

			// Load data for the table's content from an Ajax source
			ajax: {
				url: base_url + scope + "/" + controller  +"/ajax_list",
				type: "POST",
				cache: true
			},
        });
    }
    var button = "";
    if(status_check_in=="Y" && typeToko=="TOKO"){
        button = "<button id='adddatabarangdatang' data-temp_idcheckin='"+temp_idcheckin+"' type='button' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i></button>";
    }else if(status_check_in=="T"){
        button = "<button id='' type='button' class='btn btn-danger btn-md'>Belum Check In</button>";
    }else if(typeToko=="DISTRIBUTOR"){
        button = "<button id='' type='button' class='btn btn-danger btn-md'>ANDA CHECK-IN DISTRIBUTOR</button>";
    }

    $("#add").append(
        button
    );

    function showloading(action){
        $.LoadingOverlay(action, {
            image       : "",
            fontawesome : "fa fa-cog fa-spin"
        });
    }

  


}



    var Tabel = function () {
        "use strict";
        return {
            //main function
            init: function (base_url) {
                getTabel(base_url);
            }
        };
    }();