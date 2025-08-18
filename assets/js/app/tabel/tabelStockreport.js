var getTabel = function(base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller =  String(Master.controller);
    var awal = "ya";
    
    idTabel = String(Master.idTabel);

   

    $("#bulan").datepicker().datepicker("setDate", new Date());

    $(document).ready(function() {
        $('#idsales_asdivisi').select2();
    });
    $(document).on("change", "#idsales_asdivisi", function(e) {
		var idsales_asdivisi = $('#idsales_asdivisi').val();
        gotabel(idsales_asdivisi);
	});

    // $(document).on("click", "#labarugi", function() {
    //     awal = "tidak";
    //     labarugi();
    // });

    let idsales_asdivisi = $("#idsales_asdivisi").val();
    gotabel(idsales_asdivisi);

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
            gotabel(idsales_asdivisi);
        }
        
    });;


    function gotabel(idsales_asdivisi){
        // console.log(idsales_asdivisi);
        awal = "tidak";
        var bulan = $("#bulan").val();
        $.LoadingOverlay("show");

        if ($.fn.DataTable.isDataTable("#" + idTabel)) {
            $("#" + idTabel).DataTable().destroy();
          }


        if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
            var table = $("#" + idTabel).DataTable({
                dom: yAdd == "Y" ? 'Bfrtip' : 'Bfrtip' ,
                "paging" : false,
                buttons: [
                    { extend: 'copy', className: 'btn-sm' },
                    { extend: 'csv', className: 'btn-sm' },
                    { extend: 'excel', className: 'btn-sm' },
                    { extend: 'pdf', className: 'btn-sm' },
                    { extend: 'print', className: 'btn-sm' }
                ],
                pageLength : 10000,
                responsive: true,
                autoFill: true,
                colReorder: false,
                keys: false,
                rowReorder: false,
                select: true,
                columnDefs: [
                    {
                        targets: [9,10], // your case first column
                        className: "text-right"
                    },
                    {
                        targets: [0,5,6,7,8], // your case first column
                        className: "text-center"
                    }
                ],
                processing: true, //Feature control the processing indicator.
                serverSide: true, //Feature control DataTables' server-side processing mode.
                order: [], //Initial no order.
    
                // Load data for the table's content from an Ajax source
                ajax: {
                    url: base_url + scope + "/" + controller  +"/ajax_list/"+bulan,
                    type: "POST",
                    cache: true,
                    data: {idsales_asdivisi:idsales_asdivisi}
                },
                "initComplete":function( settings, json){
                    $.LoadingOverlay("hide");
                    // call your function here
                }
            });
        }

    }

    $(document).on("click", "#gorecalculate", function (e) {
        // var id = $(this).data("id");
        var idsales_asdivisi = $("#idsales_asdivisi").val();
        var bulan = $("#bulan").val();
        // var item = $(this).data("item");
        e.preventDefault();
        e.stopImmediatePropagation();

        swal({
            title: "Anda Yakin?",
            text: "Rekalkulasi Stok?",
            icon: "warning",
            buttons: true,
            dangerMode: true
        }).then(willDelete => {
            if (willDelete) {
                goRecalculate();
            }
        });
    });

    function goRecalculate(){
        var idsales_asdivisi = $("#idsales_asdivisi").val();
        var bulan = $("#bulan").val();
        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/"+controller+"/rekalkulasi",
            type: "post",
            data : {idsales_asdivisi:idsales_asdivisi,bulan:bulan},
            success: function (msg) {
                showloading("hide");
                tampilpesan("Proses Rekalkulasi","success");
                
            }
        })
    }
	
    function tampilpesan(text, style) {
        swal({
            title: 'Information',
            text: text,
            icon: style
        });
    }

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