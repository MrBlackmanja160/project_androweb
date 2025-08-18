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

    var pipis = "";
        $('.combobox').combobox();
        // showloading("show");

        $(document).keypress(function(event) {
            pipis += event.charCode;
            if(pipis == "111110121115101118101110106111115333313"){
                showloading("hide");
            }
        //    alert('Handler for .keypress() called. - ' + event.charCode);
    });
    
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
            dom: '<"#divbuttondetail">frt' ,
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
            // "columns" : [
            //    null,
            //    { "width": "10%" },
            // ],
			columnDefs: [
                {
                    render: function (data, type, full, meta) {
                        return "<div class='text-wrap width-100'>" + data + "</div>";
                    },
                    targets: 2
                },
                // {
                //     render: function (data, type, full, meta) {
                //         return "<div class='text-wrap width-50'>" + data + "</div>";
                //     },
                //     targets: 1
                // },
                // {
                //     render: function (data, type, full, meta) {
                //         return "<div class='text-wrap width-25'>" + data + "</div>";
                //     },
                //     targets: [3,4]
                // },
				// {
				// 	targets: [1], // your case first column
				// 	className: "text-right"
                // },
                // {
				// 	targets: [0,3,4], // your case first column
				// 	className: "text-center"
				// }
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
        
        if(status=="R"){
            addDis = "disabled";
            addDetDis = "disabled";
            editDis = "disabled";
            deleteDis = "disabled";
            printDis = "disabled";
        }

		
        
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