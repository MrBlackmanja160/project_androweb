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

    loadDetailpelanggan("awal","");

    $("#getpelanggan").on("change",function(e){
        var idpelanggan = $(this).val();
        if(idpelanggan!=""){
            loadDetailpelanggan("cari",idpelanggan);
        }
    })

    function loadDetailpelanggan(mode,idpelanggan){
        showloading("show");
        $.ajax({
			url: base_url + "" + scope + "/Detailpelanggan/loaddata",
			cache: false,
			type: "post",
			data: { mode: mode, idpelanggan: idpelanggan, },
			success: function (msg) {
                console.log(msg);
                showloading("hide");
                $("#infopelanggan").html(msg);

                var idpelanggan = $("#idpelanggan").val();
                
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
                        "paging":false,
                        autoFill: true,
                        colReorder: false,
                        keys: false,
                        rowReorder: false,
                        select: true,
                        columnDefs: [
                            {
                                targets: [1,2,3], // your case first column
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
                            url: base_url + scope + "/" + controller  +"/ajax_list/"+idpelanggan,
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