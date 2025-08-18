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

    $("#id_blj2").on("change",function(e){
      var id_blj2 = $(this).val();
      changeId_blj2(id_blj2);
    })

    $("#id_blj3").on("change",function(e){
      var id_blj3 = $(this).val();
      changeId_blj3(id_blj3);
     })

    $("#id_blj4").on("change",function(e){
      var id_blj4 = $(this).val();
      changeId_blj4(id_blj4);
    })

    $("#id_blj5").on("change",function(e){
      var id_blj5 = $(this).val();
      changeId_blj5(id_blj5);
    })



    function changeId_blj2(id_blj2){
      $.LoadingOverlay("show");
      $.ajax({
        url  : base_url+'hq/Inputbelanja/getBlj2',
        type : "POST",
        data : {id_blj2:id_blj2},
        success : function(msg){
          var source = JSON.parse(msg);
          console.log(source);
          $.LoadingOverlay("hide");
          $('#id_blj3').html('').select2({data: [{id: '', text: ''}]});
          $("#id_blj3").html('').select2({
            data: source,
            
          });

          var id_blj3 = $("#id_blj3").val();
          changeId_blj3(id_blj3);
        }
      })
    }

    function changeId_blj3(id_blj3){
      $.LoadingOverlay("show");
      $.ajax({
        url  : base_url+'hq/Inputbelanja/getBlj3',
        type : "POST",
        data : {id_blj3:id_blj3},
        success : function(msg){
          var source = JSON.parse(msg);
          console.log(source);
          $.LoadingOverlay("hide");
          $('#id_blj4').html('').select2({data: [{id: '', text: ''}]});
          $("#id_blj4").html('').select2({
            data: source,
            
          });

          var id_blj4 = $("#id_blj4").val();
          changeId_blj4(id_blj4);
        }
      })

    }
    

    function changeId_blj4(id_blj4){
      $.LoadingOverlay("show");
      $.ajax({
        url  : base_url+'hq/Inputbelanja/getBlj4',
        type : "POST",
        data : {id_blj4:id_blj4},
        success : function(msg){
          var source = JSON.parse(msg);
          console.log(source);
          $.LoadingOverlay("hide");
          $('#id_blj5').html('').select2({data: [{id: '', text: ''}]});
          $("#id_blj5").html('').select2({
            data: source,
          });
          var id_blj5 = $("#id_blj5").val();
          changeId_blj5(id_blj5);
        }
      })
    }
   

    function changeId_blj5(id_blj5){
      // alert("jos");
      $.LoadingOverlay("show");
      $.ajax({
        url  : base_url+'hq/Inputbelanja/getBlj5',
        type : "POST",
        data : {id_blj5:id_blj5},
        success : function(msg){
          var source = JSON.parse(msg);
          console.log(source);
          $.LoadingOverlay("hide");
          $('#id_blj6').html('').select2({data: [{id: '', text: ''}]});
          $("#id_blj6").html('').select2({
            data: source,
            
          });
        }
      })
    }
    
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
					targets: [1,4,6], // your case first column
					className: "text-right"
                },
                {
					targets: [0,3,5], // your case first column
					className: "text-center"
        },
        {
					targets: [], // your case first column
					className: "text-left"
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
        
        if(status=="R"){
            addDis = "disabled";
            addDetDis = "disabled";
            editDis = "disabled";
            deleteDis = "disabled";
            printDis = "disabled";
        }

		$("#divbuttondetail").append(
            "<div class='btn-group'>" +
			"<button  " + addDis + " type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'><i class='fa fa-save'></i> Simpan Belanja</button>" +
			"<button  " + addDetDis + " type='button' id='adddetail' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i> Paket</button>" +
			"<button  " + addDetDis + " type='submit' id='posting' data-xray='posting' class='btn btn-danger btn-md'>Approve</button>" +
            // "<button  " + printDis + " data-temp_id='"+temp_id+"' type='button' data-status='"+status+"'  class='btn btn-warning btn-md cetaknota'><i class='fa fa-print'></i></button>" +
            // "<button  " + printDis + " data-temp_id='"+temp_id+"' type='button' id='returbeli'  class='btn btn-danger btn-md '><i class='fa fa-undo-alt'></i></button>" +
			"<button id='adddata' type='button' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i> Input Belanja Baru</button>"+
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