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
            gotabel();
        }
        
    });;

    $("#bulan").datepicker().datepicker("setDate", new Date());

    $("#idpelanggan").on("change",function(){
        gotabel();
    })


    gotabel();

    function gotabel(){
        awal = "tidak";
        var bulan = $("#bulan").val();
        var idpelanggan = $("#idpelanggan").val();
        $.LoadingOverlay("show");

        if ($.fn.DataTable.isDataTable("#" + idTabel)) {
            $("#" + idTabel).DataTable().destroy();
          }

          idTabel = String(Master.idTabel);
    console.log(idTabel);
	if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
		var table = $("#" + idTabel).DataTable({
            dom: yAdd == "Y" ? 'Bfrtip' : 'frtip' ,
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
				url: base_url + scope + "/" + controller  +"/ajax_list/"+bulan+"/"+idpelanggan,
				type: "POST",
				cache: true
            },
            "initComplete":function( settings, json){
                $.LoadingOverlay("hide");
                // call your function here
            }
        });
    }


        }
    
    
    $("#add").append(
        "<button id='adddata' type='button' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i></button>"
    );

    function goExcel(){
		// var idcabang = $("#pilihcabang").val();
		 var form = $("#formcinta");
		// 	$("<input />")
		// 	.attr("type", "hidden")
		// 	.attr("name", "idcabang")
		// 	.attr("value", idcabang)
        // 	.appendTo(form);
        var bulan = $("#bulan").val();
        var idpelanggan = $("#idpelanggan").val();
		form.attr("action", base_url + scope + "/" + controller+ "/printData/"+bulan+"/"+idpelanggan);
		form.attr("method", "POST");
		form.submit();
	}


	$(document).on("click", "#goexcel", function(e) {
		goExcel();
	});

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