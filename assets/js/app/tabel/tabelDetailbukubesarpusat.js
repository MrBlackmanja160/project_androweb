var getTabel = function(base_url,aksi,idakunx,iddivisix) {
    var yAdd       = String(Master.yAdd);
    var scope      = String(Master.scope);
    var controller =  String(Master.controller);

    function showloading(action){

        $.LoadingOverlay(action, {
            image       : "",
            fontawesome : "fa fa-cog fa-spin"
        });

    }
    
    console.log("aksi awal "+aksi);

    var bulan = $("#bulan").val();
    if(aksi!="detail"){
        console.log("masuk sini");
        console.log("ini idakunnya "+idakunx+" dan lokasi "+iddivisix);
        loaddetailbukubesar("awal",idakunx,bulan,iddivisix);
    }else{
        console.log("masuk sana");
        loaddetailbukubesar("detail",idakunx,bulan,iddivisix);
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
        var iddivisi = $("#getlokasi").val();
            if(idakun!=""){
                var bulan = $(this).val();
                console.log("aksi "+aksi);
                if(mulai>1){
                    loaddetailbukubesar("cari",idakun,bulan,iddivisi);
                }
                if(idakun!="" && aksi!="detail" && aksi!="normal" ){
                    console.log("hai b");
                    // loaddetailbukubesar("cari",idakun,bulan);
                }
            }
    });;

    $("#bulan").datepicker().datepicker("setDate", new Date());

    mulai++; //hanya sebagai indikator saja

    $("#getbukubesarpusat").on("change",function(e){
        var idakun = $(this).val();
        if(idakun!=""){
            var bulan = $("#bulan").val();
            var iddivisi = $("#getlokasi").val();
            if(idakun!=""){
                loaddetailbukubesar("cari",idakun,bulan,iddivisi);
            }
        }
        
        
    })

    $("#getlokasi").on("change",function(e){
        var iddivisi = $(this).val();
        if(iddivisi!=""){
            var bulan = $("#bulan").val();
            var idakun = $("#getbukubesarpusat").val();
            if(iddivisi!=""){
                // alert(idakun+ " "+bulan+" "+iddivisi);
                loaddetailbukubesar("cari",idakun,bulan,iddivisi);
            }
        }
        
        
    })
   

    function loaddetailbukubesar(mode,idakun,bulan,iddivisi){
        console.log("disini pun muncul idakun "+idakun +" dan lokasi "+iddivisi);
        showloading("show");
        $.ajax({
			url: base_url + "" + scope + "/Detailbukubesarpusat/loaddata/"+bulan,
			cache: false,
			type: "post",
			data: { mode: mode, idakun: idakun, bulan:bulan, iddivisi:iddivisi},
			success: function (msg) {
                showloading("hide");
                $("#infobukubesarpusat").html(msg);

                if ($.fn.DataTable.isDataTable("#" + idTabel)) {
                    $("#" + idTabel).DataTable().destroy();
                    }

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
                            url: base_url + scope + "/" + controller  +"/ajax_list/"+idakun+"/"+bulan,
                            type: "POST",
                            data :{iddivisi:iddivisi},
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
            init: function (base_url,aksi,idakun,iddivisi) {
                getTabel(base_url,aksi,idakun,iddivisi);
            }
        };
    }();