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
    
    idTabelDet = String(Master.idTabelDet);
	if (!$.fn.DataTable.isDataTable("#" + idTabelDet)) {
		var table = $("#" + idTabelDet).DataTable({
            dom          : yAdd == "Y" ? '<"#divbuttondetail">frt' : 'frt' ,
            "paging"     : false,
            "searching"  : false,
            buttons      : [
                { extend : 'copy', className: 'btn-sm' },
                { extend : 'csv', className: 'btn-sm' },
                { extend : 'excel', className: 'btn-sm' },
                { extend : 'pdf', className: 'btn-sm' },
                { extend : 'print', className: 'btn-sm' }
            ],
            responsive   : true,
            autoFill     : true,
            colReorder   : false,
            keys         : false,
            rowReorder   : false,
                            'select'     : {
                                'style'  : 'multi'
                            },
			columnDefs   : [
                {
                    'targets': 2,
                    'checkboxes': {
                       'selectRow': true
                     }
                 },
				{
					targets: [8], // your case first column
					className: "text-right"
                },
                {
					targets: [0,1,5,6,7], // your case first column
					className: "text-center"
				}
			],
			processing : true, //Feature control the processing indicator.
			serverSide : true, //Feature control DataTables' server-side processing mode.
			order      : [], //Initial no order.
			ajax       : {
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
        var returDis     = (yDelete == "Y" && status != "O") ? "" : "disabled";

		$("#divbuttondetail").append(
            "<div class='btn-group'>" +
            "<button  " + addDis + " type='button'  data-xray='simpan' id='hapusdetailcentang' class='btn btn-danger btn-md'><i class='fa fa-trash'></i> Hapus</button>" +
            "<button  " + addDis + " type='submit' id='reload' data-xray='reload' data-xray='simpan' class='btn btn-warning btn-md'><i class='fa fa-refresh'></i> Load Detail</button>" +
			"<button  " + addDis + " type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'><i class='fa fa-save'></i> Save</button>" +
			"<button  " + addDetDis + " type='submit' id='posting' data-xray='posting' class='btn btn-danger btn-md'>Post</button>" +
            // "<button  " + printDis + " type='button' id='cetaknota' class='btn btn-warning btn-md'><i class='fa fa-print'></i></button>" +
            "<button  " + returDis + " data-temp_id='"+temp_id+"' data-toogle='tooltip' title='Batal Transaksi' type='button' id='returbukti'  class='btn btn-warning btn-md '><i class='fa fa-undo-alt'></i> Batal</button>" +
			"<button id='adddata' type='button' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i> Tambah Transaksi</button>"+
            "</div>"
        );

        $(document).on("click","#hapusdetailcentang",function(e){
            var status = $("#status").val();
            if(status=="O"){
                e.preventDefault();
                $("#formhapus").submit();
            }else{
                tampilpesan("Status sdh bukan O","warning");
            }
            
        });

        $(document).on("submit","#formhapus",function(e){
            var form = $("#formhapus");
            var rows_selected = table.column(2).checkboxes.selected();
            console.log(rows_selected);
           // Iterate over all selected checkboxes
             $.each(rows_selected, function(index, rowId){
                 // Create a hidden element
                 $(form).append(
                     $('<input>')
                         .attr('type', 'hidden')
                         .attr('name', 'id[]')
                         .val(rowId)
                 );
             });
     
             var datanya = $(form).serialize();
             console.log(datanya);
             
             showloading("show");
             $.ajax({
                 type: "POST",
                 url: base_url + "" + scope + "/"+controller+"/hapusdetailcentang",
                 data: datanya,
                 success: function(msg) {
                    showloading("hide");
                    $("#" + idTabelDet)
                    .DataTable()
                    .ajax.reload(function(){
                    });
                 }
             });
     
             return false;
        })
    
        
        $(document).on("change","#idjenissuplier",function(e){
            e.preventDefault();
            var idjenissuplier = $(this).val();
            var status  = $("#status").val();
            if(idjenissuplier!=""){
                if(status=="O"){
                    var temp_id = $("#temp_id").val();
                    showloading("show");
                    $.ajax({
                        type: "POST",
                        url: base_url + scope + "/" + controller  +"/setidsuplier",
                        data: {temp_id:temp_id,idjenissuplier:idjenissuplier},
                        success: function (msg) {
                            showloading("hide");
                        }
                    })
            
                }else{
                    tampilpesan("Status Bukan O","warning");
                }
            }
            return false;
            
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