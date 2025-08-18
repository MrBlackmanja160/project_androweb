var getTabel = function(base_url,aksi,idbarangx,iduserx) {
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
        orientation : "bottom",
        onSelect : function(dateText){

           
        }
    }).on("change", function() {
        var idbarang = $("#idbarang").val();
        mulai++;

        if(idbarang!=""){
            var bulan = $(this).val();
            var iduser = $("#iduser").val();
            console.log("aksi "+aksi);
            if(mulai>1){
                loaddetailbarang("cari",idbarang,bulan,iduser);
            }
            if(idbarang!="" && aksi!="detail" && aksi!="normal" ){
                console.log("hai b");
                // loaddetailbukubesar("cari",idakun,bulan);
            }
        }



        // alert(aksi);
        
            // if(idbarang!=""){
            //     var bulan = $("#bulan").val();
            //     // alert(bulan);
            //     // loaddetailbarang("cari",idbarang,bulan);
            //     if(idbarang!="" && aksi!="detail"){
            //         console.log("ini masuk "+bulan);

            //         loaddetailbarang("cari",idbarang,bulan);
            //     }
            // }
    });;

    $("#bulan").datepicker().datepicker("setDate", new Date());

    var bulan = $("#bulan").val();
    // alert(aksi);
    if(aksi=="normal"){
        var idbarangselect = $("#getbarang").val();
        var iduser = $("#iduser").val();
        loaddetailbarang("awal",idbarangselect,bulan,iduser);
    }else if(aksi=="detail"){
        loaddetailbarang("detail",idbarangx,bulan,iduserx);
    }

    

    $("#getbarang").on("change",function(e){
        var idbarang = $(this).val();
        var bulan = $("#bulan").val();
        var iduser = $("#iduser").val();
        if(idbarang!=""){
            loaddetailbarang("cari",idbarang,bulan,iduser);
        }
    })

    $("#iduser").on("change",function(e){
        var idbarang = $("#getbarang").val();
        var bulan = $("#bulan").val();
        var iduser = $(this).val();
        if(idbarang!=""){
            loaddetailbarang("cari",idbarang,bulan,iduser);
        }
    })

    function loaddetailbarang(mode,idbarang,bulan,iduser){
        // alert("woyo");
        showloading("show");
        $.ajax({
			url: base_url + "" + scope + "/Detailproduk/loaddata",
			cache: false,
			type: "post",
			data: { mode: mode, idbarang: idbarang, bulan:bulan,iduser:iduser},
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
                                targets: [0,1,3,4,5,6], // your case first column
                                className: "text-center"
                            }
                        ],
                        processing: true, //Feature control the processing indicator.
                        serverSide: true, //Feature control DataTables' server-side processing mode.
                        order: [], //Initial no order.
            
                        // Load data for the table's content from an Ajax source
                        ajax: {
                            url: base_url + scope + "/" + controller  +"/ajax_list/"+idbarang+"/"+bulan+"/"+iduser,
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