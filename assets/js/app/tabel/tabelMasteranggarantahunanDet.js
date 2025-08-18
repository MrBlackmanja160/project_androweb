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
        
    }
    
    idTabelDet = String(Master.idTabelDet);
	if (!$.fn.DataTable.isDataTable("#" + idTabelDet)) {
		var table = $("#" + idTabelDet).DataTable({
            dom: yAdd == "Y" ? '<"#divbuttondetail">frt' : 'frt' ,
            "searching": false,
            "paging": false,
            buttons: [
                { extend: 'copy', className: 'btn-sm' },
                { extend: 'csv', className: 'btn-sm' },
                { extend: 'excel', className: 'btn-sm' },
                { extend: 'pdf', className: 'btn-sm' },
                { extend: 'print', className: 'btn-sm' }
            ],
            // responsive: true,
            autoFill: true,
			columnDefs: [
                {
					targets: [1,2,3], // your case first column
					className: "text-right"
                },
                {
					targets: [4], // your case first column
					className: "text-center"
				}
                // {
                //     render: function (data, type, full, meta) {
                //         return "<div class=' width-200'>" + data + "</div>";
                //     },
                //     targets: 1
                // },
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

        // table
        // .one( 'draw', function () {
        //     table.columns.adjust();
        // } )
        // .ajax.reload(null,false);
    }

    

    $("#" + idTabelDet).css('white-space','initial');

        var addDis = (yAdd == "Y" && status == "O") ? "" : "disabled";
		var addDetDis = (yAdd == "Y" && statusadddetail == "Y") ? "" : "disabled";
		var editDis = (yEdit == "Y" && status == "O") ? "" : "disabled";
		var deleteDis = (yDelete == "Y" && status == "O") ? "" : "disabled";
        var printDis = yPrint == "Y" ? "" : "disabled";
        
        if(status=="R"){
            addDis = "disabled";
            addDetDis = "disabled";
            editDis = "disabled";
            deleteDis = "disabled";
            printDis = "disabled";
        }

		$("#divbuttondetail").append(
            "<div class='btn-group'>" +
            "<button  " + addDis + " type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'><i class='fa fa-save'></i> Save</button>" +
            "<button  " + addDis + " type='submit' id='reload' data-xray='reload' data-xray='simpan' class='btn btn-warning btn-md'><i class='fa fa-refresh'></i> Reload Detail</button>" +
            // "<button  " + addDis + " type='button'  data-xray='simpan' id='hapusdetailcentang' class='btn btn-danger btn-md'><i class='fa fa-trash'></i> Hapus</button>" +
			// "<button  " + addDetDis + " type='button' id='adddetail' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i></button>" +
            // "<button  " + addDetDis + " type='submit' id='kirimemailujicoba' data-xray='simpan' class='btn btn-warning btn-md'><i class='fa fa-save'></i> Kirim Email Uji Coba</button>" +
            "<button  " + addDetDis + " type='submit' id='posting' data-xray='posting' class='btn btn-danger btn-md'>Posting</button>" +
			// "<button  " + addDis + " type='button' id='sendemail' data-xray='simpan' class='btn btn-warning btn-md'><i class='fa fa-email'></i> Kirim email</button>" +
            "</div>"
        );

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

        $(document).on("click","#hapusdetailcentang",function(e){
            e.preventDefault();
            $("#formhapus").submit();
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