var getTabel = function(base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller =  String(Master.controller);
    var awal = "ya";
    
    idTabel = String(Master.idTabel);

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


    

    $(document).on("click", "#labarugi", function() {
        awal = "tidak";
        labarugi();
    });

    // gotabel();


    // function gotabel(){
    //     awal = "tidak";
    //     var bulan = $("#bulan").val();
    //     $.LoadingOverlay("show");

    //     if ($.fn.DataTable.isDataTable("#" + idTabel)) {
    //         $("#" + idTabel).DataTable().destroy();
    //       }


    //     if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
    //         var table = $("#" + idTabel).DataTable({
    //             dom: yAdd == "Y" ? 'Bfrtip' : 'frtip' ,
    //             "paging" : false,
    //             buttons: [
    //                 { extend: 'copy', className: 'btn-sm' },
    //                 { extend: 'csv', className: 'btn-sm' },
    //                 { extend: 'excel', className: 'btn-sm' },
    //                 { extend: 'pdf', className: 'btn-sm' },
    //                 { extend: 'print', className: 'btn-sm' }
    //             ],
    //             // responsive: true,
    //             autoFill: true,
    //             colReorder: false,
    //             keys: false,
    //             rowReorder: false,
    //             select: true,
    //             columnDefs: [
    //                 {
    //                     targets: [0], // your case first column
    //                     className: "text-right"
    //                 },
    //                 {
    //                     targets: [0,1], // your case first column
    //                     className: "text-center"
    //                 }
    //             ],
    //             processing: true, //Feature control the processing indicator.
    //             serverSide: true, //Feature control DataTables' server-side processing mode.
    //             order: [], //Initial no order.
    
    //             // Load data for the table's content from an Ajax source
    //             ajax: {
    //                 url: base_url + scope + "/" + controller  +"/ajax_list/"+bulan,
    //                 type: "POST",
    //                 cache: true
    //             },
    //             "initComplete":function( settings, json){
    //                 $.LoadingOverlay("hide");
    //                 // call your function here
    //             }
    //         });
    //     }

    // }
	

    function goExcel(){
		// var idcabang = $("#pilihcabang").val();
		 var form = $("#formcinta");
		// 	$("<input />")
		// 	.attr("type", "hidden")
		// 	.attr("name", "idcabang")
		// 	.attr("value", idcabang)
        // 	.appendTo(form);
        var bulan = $("#bulan").val();
		form.attr("action", base_url + scope + "/" + controller+ "/printData/"+bulan);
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