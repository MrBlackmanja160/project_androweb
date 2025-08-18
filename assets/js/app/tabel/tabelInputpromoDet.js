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
    var adadetail = disablemaster.content.enable;

    var status_check_in =  String(Master.status_check_in);
    var typeToko =  String(Master.typeToko);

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
            // responsive: true,
            autoFill: true,
            colReorder: false,
            keys: false,
            rowReorder: false,
            // select: true,
			columnDefs: [
                // {
                //     "targets": 0,
                //     "className": 'details-control',
                //     "orderable": false,
                //     "data": null,
                //     "defaultContent": ''
                // },
                // {
                //     targets: [1,2], // your case first column
                //     className: "sembunyi"
                // },
				{
                    
					targets: [], // your case first column
					className: "text-right"
                },
                {
					targets: [], // your case first column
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

        $("#" + idTabelDet + " tbody").on('click', 'td.details-control', function () {
            var tr = $(this).closest('tr');
            var row = table.row(tr);
            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            } else {
                // Open this row
                console.log(table.row(this).data());
                var data = table.row(this).data();
                row.child(formatPaket(row.data(), base_url, scope, controller)).show();
                tr.addClass('shown');
            } //jika dibuka
        });

        function formatPaket(d, base_url, scope, controller) {
            var div = document.createElement("div");
            div.className = 'inTable';
            var idjenisphoto = d[1];
            var temp_id = d[2];

            $.ajax({
                type: "POST",
                // url: base_url + "" + scope + "/" + controller + "/detailpricelist",
                url: base_url + "" + scope + "/" + controller + "/tabelsubdetail",
                data: {
                    idjenisphoto: idjenisphoto,
                    temp_id : temp_id,
                },
                cache: true,
                success: function (msg) {
                    div.innerHTML = msg;
                    //disini scripting
                    div.id = 'subdetail' + idjenisphoto;
                    // var tabeldetailpricelist = $('#detailpricelist_' + id).DataTable({
                    var tabelsubdetail = $('#tabelsubdetail_' + idjenisphoto).DataTable({
                        "columnDefs": [],
                        processing: true, //Feature control the processing indicator.
                        serverSide: true, //Feature control DataTables' server-side processing mode.
                        ajax: {
                            url: base_url + scope + "/" + controller + "/ajax_listDetSub",
                            type: "POST",
                            cache: true,
                            data: { 
                                idjenisphoto: idjenisphoto,
                                temp_id : temp_id }
                        },
                        "bLengthChange": false,
                        "order": [
                            [1, "asc"]
                        ],
                        dom: '<"#divsubdetail_' + idjenisphoto + '">frtp'
                    });

                    $("#divsubdetail_" + idjenisphoto).append(
                        "<div class='btn-group'>" +
                        "<button  " + addDetDis + " data-idjenisphoto='"+idjenisphoto+"'  type='button' id='adddetailsub' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i></button>" +
                        "</div>"
                    );

                    

                }
            });

            return div;

            // $.ajax({
            //     type: "POST",
            //     url: 'http://sijj.dpupr.org/Inputkondisi/getLatLng/',
            //     data: {
            //         justid: id
            //     },
            //     cache: true,
            //     success: function(msg) {
            //     }
            // })
        }

    }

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

        /*
         "<button  " + printDis + " data-temp_id='"+temp_id+"' type='button' id='returbeli'  class='btn btn-danger btn-md '><i class='fa fa-undo-alt'></i></button>" +

        */
        if(status_check_in=="Y" && typeToko=="TOKO"){
            button = "<div class='btn-group'>" +
                    "<button  " + addDis + " type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'><i class='fa fa-save'></i> Save</button>" +
                    // "<button  " + addDetDis + " type='button' id='loaddetail' class='btn btn-success btn-md'><i class='fa fa-refresh'></i> Load Detail</button>" +
                    
                    "<button  " + addDetDis + " type='submit' id='posting' data-xray='posting' class='btn btn-danger btn-md'>Post</button>" +
                    "<button  " + printDis + " data-temp_id='"+temp_id+"' type='button' data-status='"+status+"'  class='btn btn-warning btn-md cetaknota'><i class='fa fa-print'></i></button>" +
                   
                    "<button id='adddata' type='button' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i> Tambah Transaksi</button>"+
                    "</div>";
        }else if(status_check_in=="T"){
            button = "<button id='' type='button' class='btn btn-danger btn-md'>ANDA BELUM CHECK IN</button>";
        }else if(typeToko=="TOKO"){
            button = "<button id='' type='button' class='btn btn-danger btn-md'>ANDA CHECK-IN TOKO</button>";
        }

		$("#divbuttondetail").append(
			button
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