var getTabel = function(base_url,aksi,idakunx,$iduserx) {
    var yAdd       = String(Master.yAdd);
    var scope      = String(Master.scope);
    var controller =  String(Master.controller);

    function showloading(action){

        $.LoadingOverlay(action, {
            image       : "",
            fontawesome : "fa fa-cog fa-spin"
        });

    }
    
    
    
    var mulai = 0;

    $("#bulan").datepicker({
		todayHighlight: true,
		autoclose: true,
        format: "yyyy-mm",
        viewMode: "months", 
        minViewMode: "months",

    }).on("change", function() {
        mulai++;
        console.log("ini masuk mulai "+mulai);
        var idakun = $("#idakun").val();
            if(idakun!=""){
                var bulan = $(this).val();
                console.log("aksi "+aksi);
                if(mulai>1){
                    loaddetailbukubesar("cari",idakun,bulan);
                }
                if(idakun!="" && aksi!="detail" && aksi!="normal" ){
                    console.log("hai b");
                    // loaddetailbukubesar("cari",idakun,bulan);
                }
            }
    });;

    $("#bulan").datepicker().datepicker("setDate", new Date());

    console.log("aksi awal "+aksi);

    var bulan = $("#bulan").val();
    var iduser = $("#iduser").val();
    if(aksi!="detail"){
        console.log("masuk sini");
        console.log("ini idakunnya "+idakunx);
       
        loaddetailbukubesar("awal",idakunx,bulan,iduser);
    }else{
        var iduser = $("#iduser").val();
        console.log("masuk sana");
        alert("ini bulan "+bulan);
        loaddetailbukubesar("detail",idakunx,bulan,iduser);
    }

    mulai++; //hanya sebagai indikator saja

    $("#getbukubesar").on("change",function(e){
        var idakun = $(this).val();
        if(idakun!=""){
            var bulan = $("#bulan").val();
            var iduser = $("#iduser").val();
            if(idakun!=""){
                loaddetailbukubesar("cari",idakun,bulan,iduser);
            }
        }
        
        
    })
    $("#iduser").on("change",function(e){
        var iduser = $(this).val();
        if(iduser!=""){
            var bulan = $("#bulan").val();
            var idakun = $("#getbukubesar").val();
            if(iduser!=""){
                loaddetailbukubesar("cari",idakun,bulan,iduser);
            }
        }
        
        
    })

    function loaddetailbukubesar(mode,idakun,bulan,iduser){
       
        console.log("disini pun muncul idakun "+idakun);
        showloading("show");
        $.ajax({
			url: base_url + "" + scope + "/Detailuangmasuk/loaddata/"+bulan,
			cache: false,
			type: "post",
			data: { mode: mode, idakun: idakun, bulan:bulan,iduser:iduser},
			success: function (msg) {
                showloading("hide");
                $("#infobukubesar").html(msg);

                idTabel = String(Master.idTabel);
                console.log(idTabel);
                if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
                    var table = $("#" + idTabel).DataTable({
                        dom: 'Bfrtip',
                        paging : false,
                        buttons: [
                            { extend: 'copy', className: 'btn-sm' },
                            { extend: 'csv', className: 'btn-sm' },
                            { extend: 'excel', className: 'btn-sm' },
                            { extend: 'excel', className: 'btn-sm',exportOptions:{columns:[0,2,3,4,5,6]} },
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
                            url: base_url + scope + "/" + controller  +"/ajax_list/"+idakun+"/"+bulan+"/"+iduser,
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
            init: function (base_url,aksi,idakun) {
                getTabel(base_url,aksi,idakun);
            }
        };
    }();