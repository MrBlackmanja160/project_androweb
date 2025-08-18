var getTabel = function(base_url,aksi,idbarangx) {
    var yAdd       = String(Master.yAdd);
    var scope      = String(Master.scope);
    var controller =  String(Master.controller);

    function showloading(action){
        $.LoadingOverlay(action, {
            image       : "",
            fontawesome : "fa fa-cog fa-spin"
        });
    }

    $("#bulan").datepicker({
		todayHighlight: true,
		autoclose: true,
        format: "yyyy-mm",
        viewMode: "months", 
        minViewMode: "months",
        onSelect : function(dateText){

           
        }
    }).on("change", function() {
        var idbarang = $("#idbarang").val();
            if(idbarang!=""){
                var bulan = $("#bulan").val();
                if(idbarang!="" && aksi!="detail"){
                    console.log("ini masuk "+bulan);

                    loaddetailbarang("cari",idbarang,bulan);
                }
            }
    });;

    $("#bulan").datepicker().datepicker("setDate", new Date());

    var bulan = $("#bulan").val();
    if(aksi=="normal"){
        console.log("from normal");
        loaddetailbarang("awal","",bulan);
    }else if(aksi=="detail"){
        console.log("from detail");
        loaddetailbarang("cari",idbarangx,bulan);
    }

    

    $("#getbarang").on("change",function(e){
            var idbarang = $(this).val();
            var bulan = $("#bulan").val();
           if(idbarang!=""){
               console.log("from change");
             loaddetailbarang("cari",idbarang,bulan);
           }
    })

    function loaddetailbarang(mode,idbarang,bulan){
        showloading("show");
        $.ajax({
			url: base_url + "" + scope + "/"+controller+"/loaddata",
			cache: false,
			type: "post",
			data: { mode: mode, idbarang: idbarang, bulan:bulan},
			success: function (msg) {
                showloading("hide");
                $("#infobarang").html(msg);

                idTabel = String(Master.idTabel);
                console.log(idTabel);
                if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
                    var table = $("#" + idTabel).DataTable({
                        dom: yAdd == "Y" ? '<"#add">Bfrtip' : 'frtip' ,
                        "paging": false,
                        "searching": false,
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
                                targets: [0,1,3,4,5], // your case first column
                                className: "text-center"
                            }
                        ],
                        processing: true, //Feature control the processing indicator.
                        serverSide: true, //Feature control DataTables' server-side processing mode.
                        order: [], //Initial no order.
            
                        // Load data for the table's content from an Ajax source
                        ajax: {
                            url: base_url + scope + "/" + controller  +"/ajax_list/"+idbarang+"/"+bulan,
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
            init: function (base_url,aksi,idbarang) {
                getTabel(base_url,aksi,idbarang);
            }
        };
    }();