var getTabel = function(base_url,temp_id) {
    var yAdd       = String(Master.yAdd);
    var scope      = String(Master.scope);
    var controller =  String(Master.controller);
    var yAdd       = String(Master.yAdd);
	var yEdit      = String(Master.yEdit);
	var yDelete    = String(Master.yDelete);
    var yPrint     = String(Master.yPrint);
    var status     = String(Master.status);
    var statusadddetail  = String(Master.statusadddetail);
    var disablemaster = Master.disablemaster;
    var idTabelDet = String(Master.idTabelDet);
    disableOnLoad(disablemaster);
    
    function disableOnLoad(disablemaster){
        var transaksi = disablemaster.transaksi;
        if(transaksi=="Pemesanan"){
            var content = disablemaster.content;
            $.each(content, function( index, value ) {
                var data   = value;
                var id     = data.id;
                var enable = data.enable;
                if(enable=="T"){
                    $("#"+id).prop("disabled",true);
                }else{
                    console.log("masuk sini gess");
                    $("#"+id).removeAttr("disabled");
                    $("#"+id).prop("disabled",false);
                }
                console.log("idnya "+id+", enablenya "+enable);

              });
        }
    }
    
    
	if (!$.fn.DataTable.isDataTable("#" + idTabelDet)) {
		var table = $("#" + idTabelDet).DataTable({
            dom: yAdd == "Y" ? '<"#divbuttondetail">frt' : 'frt' ,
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
					targets: [4,5,6,7], // your case first column
					className: "text-right"
                },
                {
					targets: [0,1], // your case first column
					className: "text-center"
				}
			],
			processing: true, //Feature control the processing indicator.
			serverSide: true, //Feature control DataTables' server-side processing mode.
			order: [], //Initial no order.

			// Load data for the table's content from an Ajax source
			ajax: {
				url: base_url + scope + "/" + controller  +"/ajax_listDet/" +temp_id,
				type: "POST",
				cache: true
			},
        });
    }

        var addDis = (yAdd == "Y" && status == "O") ? "" : "disabled";
		var addDetDis = (yAdd == "Y" && statusadddetail == "Y") ? "" : "disabled";
		var editDis = (yEdit == "Y" && status == "O") ? "" : "disabled";
		var deleteDis = (yDelete == "Y" && status == "O") ? "" : "disabled";
		var printDis = yPrint == "Y" ? "" : "disabled";

		$("#divbuttondetail").append(
			"<div class='btn-group'>" +
			"<button  " + addDis + " type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'><i class='fa fa-save'></i> Save</button>" +
            "<button  " + addDetDis + " type='button' id='loaddetail' class='btn btn-success btn-md'><i class='fa fa-plus-refresh'></i> Load Detail</button>" +
			
			"<button  " + addDetDis + " type='submit' id='posting' data-xray='posting' class='btn btn-danger btn-md'>Post</button>" +
			// "<button  " + printDis + " type='button' id='cetaknota' class='btn btn-warning btn-md'><i class='fa fa-print'></i></button>" +
			"<button id='adddata' type='button' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i> Tambah Transaksi</button>"+
            "</div>"
        );
        
        $(document).on("click","#loaddetail",function(e){
            e.preventDefault();
            e.stopImmediatePropagation();
            
            var temp_id = $("#temp_id").val();
           
            showloading("show");
            $.ajax({
                type: "POST",
                url: base_url + "" + scope + "/" + controller + "/loaddetail",
                data: {temp_id:temp_id},
                success: function (msg) {
                    var Sukses = msg.Sukses;
                    var Pesan  = msg.Pesan;
        
                    if (Sukses == "Y") {
                        showloading("hide");
                        var data = msg.data;
                        // TampilTotal(data);

                        var disablemaster = msg.disablemaster;
                            disableOnLoad(disablemaster);
                      
                        $("#" + idTabelDet)
                            .DataTable()
                            .ajax.reload(function(){
                            });
        
                        var data = msg.data;

                        console.log(data);

                        var totaljual = data.totaljual;
                        var totalHPProduksi = data.totalHPProduksi;
                        var totalHPPNonProduksi = data.totalHPPNonProduksi;
                        var totallaba = data.totallaba;
                        $("#totaljual").text(totaljual);
                        $("#totalHPProduksi").text(totalHPProduksi);
                        $("#totalHPPNonProduksi").text(totalHPPNonProduksi);
                        $("#totallaba").text(totallaba);
        
        
                    } else {
                        $("#" + btnsubmit_detail).attr("disabled", false);
                        $.LoadingOverlay("hide");
                        swal("Gagal", Pesan, "warning");
                    }
                }
            });
        
        })
        function showloading(action){
            $.LoadingOverlay(action, {
                image       : "",
                fontawesome : "fa fa-cog fa-spin"
            });
        }
        
        function tampilpesan(text,style){
            swal({
                title: 'Information',
                text: text,
                icon: style
            });
        }

}







    var Tabel = function () {
        "use strict";
        return {
            //main function
            init: function (base_url,temp_id) {
                getTabel(base_url,temp_id);
            }
        };
    }();