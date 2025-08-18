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

    var tabel1 = String(Master.tabel1);
    var tabel2 = String(Master.tabel2);
    var tabel3 = String(Master.tabel3);
    var tabel4 = String(Master.tabel4);
    var tabel5 = String(Master.tabel5);
    var tabel6 = String(Master.tabel6);
    var tabel7 = String(Master.tabel7);
    var tabel8 = String(Master.tabel8);

    if (!$.fn.DataTable.isDataTable("#" + tabel1)) {
		$("#" + tabel1).DataTable({
            dom: yAdd == "Y" ? 'frt' : 'frt' ,
         //   "searching": false,
            "paging": false,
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
					targets: [5,8], // your case first column
					className: "text-right"
                },
                {
					targets: [0,1,4,5,6,7], // your case first column
					className: "text-center"
				}
			],
			processing: true, //Feature control the processing indicator.
			serverSide: true, //Feature control DataTables' server-side processing mode.
			order: [], //Initial no order.

			// Load data for the table's content from an Ajax source
			ajax: {
				url: base_url + scope + "/" + controller  +"/ajax_listDet/" +temp_id+"/1",
				type: "POST",
				cache: true
			},
        });
    }

    if (!$.fn.DataTable.isDataTable("#" + tabel2)) {
		$("#" + tabel2).DataTable({
            dom: yAdd == "Y" ? 'frt' : 'frt' ,
         //   "searching": false,
            "paging": false,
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
					targets: [5,7], // your case first column
					className: "text-right"
                },
                {
					targets: [0,1,2,4,5,6], // your case first column
					className: "text-center"
				}
			],
			processing: true, //Feature control the processing indicator.
			serverSide: true, //Feature control DataTables' server-side processing mode.
			order: [], //Initial no order.

			// Load data for the table's content from an Ajax source
			ajax: {
				url: base_url + scope + "/" + controller  +"/ajax_listDet/" +temp_id+"/2",
				type: "POST",
				cache: true
			},
        });
    }

    if (!$.fn.DataTable.isDataTable("#" + tabel3)) {
		$("#" + tabel3).DataTable({
            dom: yAdd == "Y" ? 'frt' : 'frt' ,
         //   "searching": false,
            "paging": false,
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
					targets: [5,8], // your case first column
					className: "text-right"
                },
                {
					targets: [0,1,4,5,6,7], // your case first column
					className: "text-center"
				}
			],
			processing: true, //Feature control the processing indicator.
			serverSide: true, //Feature control DataTables' server-side processing mode.
			order: [], //Initial no order.

			// Load data for the table's content from an Ajax source
			ajax: {
				url: base_url + scope + "/" + controller  +"/ajax_listDet/" +temp_id+"/3",
				type: "POST",
				cache: true
			},
        });
    }

    if (!$.fn.DataTable.isDataTable("#" + tabel4)) {
		$("#" + tabel4).DataTable({
            dom: yAdd == "Y" ? 'frt' : 'frt' ,
         //   "searching": false,
            "paging": false,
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
					targets: [5,7], // your case first column
					className: "text-right"
                },
                {
					targets: [0,1,2,4,5,6], // your case first column
					className: "text-center"
				}
			],
			processing: true, //Feature control the processing indicator.
			serverSide: true, //Feature control DataTables' server-side processing mode.
			order: [], //Initial no order.

			// Load data for the table's content from an Ajax source
			ajax: {
				url: base_url + scope + "/" + controller  +"/ajax_listDet/" +temp_id+"/4",
				type: "POST",
				cache: true
			},
        });
    }

    if (!$.fn.DataTable.isDataTable("#" + tabel5)) {
		$("#" + tabel5).DataTable({
            dom: yAdd == "Y" ? 'frt' : 'frt' ,
         //   "searching": false,
            "paging": false,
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
					targets: [5,7], // your case first column
					className: "text-right"
                },
                {
					targets: [0,1,2,4,5,6], // your case first column
					className: "text-center"
				}
			],
			processing: true, //Feature control the processing indicator.
			serverSide: true, //Feature control DataTables' server-side processing mode.
			order: [], //Initial no order.

			// Load data for the table's content from an Ajax source
			ajax: {
				url: base_url + scope + "/" + controller  +"/ajax_listDet/" +temp_id+"/5",
				type: "POST",
				cache: true
			},
        });
    }

    if (!$.fn.DataTable.isDataTable("#" + tabel6)) {
		$("#" + tabel6).DataTable({
            dom: yAdd == "Y" ? 'frt' : 'frt' ,
         //   "searching": false,
            "paging": false,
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
					targets: [5,7], // your case first column
					className: "text-right"
                },
                {
					targets: [0,1,2,4,5,6], // your case first column
					className: "text-center"
				}
			],
			processing: true, //Feature control the processing indicator.
			serverSide: true, //Feature control DataTables' server-side processing mode.
			order: [], //Initial no order.

			// Load data for the table's content from an Ajax source
			ajax: {
				url: base_url + scope + "/" + controller  +"/ajax_listDet/" +temp_id+"/6",
				type: "POST",
				cache: true
			},
        });
    }

    if (!$.fn.DataTable.isDataTable("#" + tabel7)) {
		$("#" + tabel7).DataTable({
            dom: yAdd == "Y" ? 'frt' : 'frt' ,
         //   "searching": false,
            "paging": false,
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
					targets: [5,7], // your case first column
					className: "text-right"
                },
                {
					targets: [0,1,2,4,5,6], // your case first column
					className: "text-center"
				}
			],
			processing: true, //Feature control the processing indicator.
			serverSide: true, //Feature control DataTables' server-side processing mode.
			order: [], //Initial no order.

			// Load data for the table's content from an Ajax source
			ajax: {
				url: base_url + scope + "/" + controller  +"/ajax_listDet/" +temp_id+"/7",
				type: "POST",
				cache: true
			},
        });
    }

    if (!$.fn.DataTable.isDataTable("#" + tabel8)) {
		$("#" + tabel8).DataTable({
            dom: yAdd == "Y" ? 'frt' : 'frt' ,
         //   "searching": false,
            "paging": false,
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
					targets: [5,7], // your case first column
					className: "text-right"
                },
                {
					targets: [0,1,2,4,5,6], // your case first column
					className: "text-center"
				}
			],
			processing: true, //Feature control the processing indicator.
			serverSide: true, //Feature control DataTables' server-side processing mode.
			order: [], //Initial no order.

			// Load data for the table's content from an Ajax source
			ajax: {
				url: base_url + scope + "/" + controller  +"/ajax_listDet/" +temp_id+"/8",
				type: "POST",
				cache: true
			},
        });
    }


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
            responsive: true,
            autoFill: true,
            colReorder: false,
            keys: false,
            rowReorder: false,
            select: true,
			columnDefs: [
				{
					targets: [4,6], // your case first column
					className: "text-right"
                },
                {
					targets: [0,1,3,5], // your case first column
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
"<button  " + addDetDis + " type='button' id='adddetail' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i></button>" +
			
			"<button  " + addDetDis + " type='submit' id='posting' data-xray='posting' class='btn btn-danger btn-md'>Post</button>" +
            "<button  " + printDis + " type='button' data-temp_id='"+temp_id+"' class='btn btn-info btn-md ajukanemail'><i class='fa fa-email'></i> Ajukan</button>" +
            "<button  " + printDis + " type='button' data-temp_id='"+temp_id+"' class='btn btn-info btn-md cetaknota'><i class='fa fa-print'></i> Nota</button>" +
            "<button  " + printDis + " type='button' data-temp_id='"+temp_id+"' class='btn btn-warning btn-md cetaksj'><i class='fa fa-print'></i> SJ</button>" +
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

        $(document).on("change","#idbarang",function(e){
            var idbarang = $(this).val();
            var temp_id = $("#temp_id").val();

            e.preventDefault();
            $.ajax({
                url : base_url+scope+"/"+controller+"/loadsatuan",
                data : {idbarang:idbarang,temp_id:temp_id},
                type : "POST",
                success : function(msg){
                    console.log(msg);
                    $("#idsatuan").html(msg);
                }
            })
            return false;
        })

        $('#idsatuan').select2({
            placeholder: 'Pilih Satuan',
            dropdownParent: $('#modalM7'),
            allowClear: true
        });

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