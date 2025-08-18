var getTabel = function(base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller =  String(Master.controller);
    
    idTabel = String(Master.idTabel);
    console.log(idTabel);
	if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
		var table = $("#" + idTabel).DataTable({
            dom: yAdd == "Y" ? '<"#add">Bfrtip' : 'frtip' ,
            buttons: [
                { extend: 'copy', className: 'btn-sm' ,exportOptions:{columns:[3,5,6,7]}},
                { extend: 'csv', className: 'btn-sm' ,exportOptions:{columns:[3,5,6,7]}},
                { extend: 'excel', className: 'btn-sm' ,exportOptions:{columns:[3,5,6,7]}},
                { extend: 'pdf', className: 'btn-sm' ,exportOptions:{columns:[3,5,6,7]}},
                { extend: 'print', className: 'btn-sm',exportOptions:{columns:[3,5,6,7]} }
            ],
            paging : false,
            responsive: true,
            autoFill: true,
            colReorder: false,
            keys: false,
            rowReorder: false,
            select: true,
			columnDefs: [
				{
					targets: [2], // your case first column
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
    $("#add").append(
        "<button id='addM7' type='button' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i></button>"
    );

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