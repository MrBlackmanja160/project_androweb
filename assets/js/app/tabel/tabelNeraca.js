var getTabel = function(base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller =  String(Master.controller);
    var awal = "ya";

    $("#bulan").datepicker({
		todayHighlight: true,
		autoclose: true,
        format: "yyyy-mm",
        viewMode: "months", 
        minViewMode: "months",
        orientation : "bottom",
        onSelect : function(dateText){
           
        }
    }).on("change", function() {
        if(awal=="tidak"){
            neraca();
        }
        
    });

    $("#bulan").datepicker().datepicker("setDate", new Date());
    var bulan = $("#bulan").val();

    $(document).on("click","#neraca",function(e){
        neraca();
    });

    function neraca(){
        awal = "tidak";
        var bulan = $("#bulan").val();
        var lokasi = $("#lokasinya").val();
		
		var link = base_url + "" + scope + "/" + controller + "/neraca/"+bulan+"/"+lokasi;
		// alert(id);
		$("#myModalLabel").html("Cetak Laporan Neraca");
		$.LoadingOverlay("show");
		$("#MyModalBody").html(
			'<iframe src="' +
				link +
				'" frameborder="no" width="100%" height="500"></iframe>'
		);
		$("#dialog-popup").modal("show");
		$.LoadingOverlay("hide");

    }

    
    idTabel = String(Master.idTabel);
    console.log(idTabel);
	if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
		var table = $("#" + idTabel).DataTable({
            dom: yAdd == "Y" ? '<"#add">frtip' : 'frtip' ,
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
					className: "text-right"
                },
                {
					targets: [1], // your case first column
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
        "<button id='adddata' type='button' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i></button>"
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