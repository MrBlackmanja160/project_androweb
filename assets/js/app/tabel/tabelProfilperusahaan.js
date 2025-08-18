var getTabel = function(base_url) {
    var yAdd       = String(Master.yAdd);
    var scope      = String(Master.scope);
    var controller =  String(Master.controller);

    function showloading(action){
        $.LoadingOverlay(action, {
            image       : "",
            fontawesome : "fa fa-cog fa-spin"
        });
    }

    var bulan = $("#bulan").val();
    loaddetailbukubesar("awal","",bulan);

    $("#bulan").datepicker({
		todayHighlight: true,
		autoclose: true,
        format: "yyyy-mm",
        viewMode: "months", 
        minViewMode: "months",
        onSelect : function(dateText){

            var idakun = $("#idakun").val();
            if(idakun!=""){
                var bulan = dateText;
                if(idakun!=""){
                    loaddetailbukubesar("cari",idakun,bulan);
                }
            }
        }
    }).on("change", function() {
        var idakun = $("#idakun").val();
            if(idakun!=""){
                var bulan = $(this).val();
                if(idakun!=""){
                    loaddetailbukubesar("cari",idakun,bulan);
                }
            }
    });;

    $("#bulan").datepicker().datepicker("setDate", new Date());

    $("#getbukubesar").on("change",function(e){
        var idakun = $(this).val();
        if(idakun!=""){
            var bulan = $("#bulan").val();
            if(idakun!=""){
                loaddetailbukubesar("cari",idakun,bulan);
            }
        }
        
        
    })

    function loaddetailbukubesar(mode,idakun,bulan){
        showloading("show");
        $.ajax({
			url: base_url + "" + scope + "/Detailbukubesar/loaddata/"+bulan,
			cache: false,
			type: "post",
			data: { mode: mode, idakun: idakun, bulan:bulan},
			success: function (msg) {
                showloading("hide");
                $("#infobukubesar").html(msg);

                var idakun = $("#idakun").val();
                
                idTabel = String(Master.idTabel);
                console.log(idTabel);
                if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
                    var table = $("#" + idTabel).DataTable({
                        dom: yAdd == "Y" ? '<"#add">Bfrtip' : 'frtip' ,
                        paging : false,
                        buttons: [
                            { extend: 'copy', className: 'btn-sm' },
                            { extend: 'csv', className: 'btn-sm' },
                            { extend: 'excel', className: 'btn-sm' },
                            { extend: 'excel', className: 'btn-sm',exportOptions:{columns:[0,2,3,4,5]} },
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
                                targets: [1,3], // your case first column
                                className: "text-center"
                            },
                            {
                                targets: [4,5], // your case first column
                                className: "text-right"
                            }
                        ],
                        processing: true, //Feature control the processing indicator.
                        serverSide: true, //Feature control DataTables' server-side processing mode.
                        order: [], //Initial no order.
            
                        // Load data for the table's content from an Ajax source
                        ajax: {
                            url: base_url + scope + "/" + controller  +"/ajax_list/"+idakun+"/"+bulan,
                            type: "POST",
                            cache: true
                        },
                    });
                }
               
                /*
                getScripts(script_arr, function () {
                    // do something...
                    Highlight.init();
                });
                */
				
			}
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