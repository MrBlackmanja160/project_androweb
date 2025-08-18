var getTabel = function(base_url,temp_id) {
    var yAdd       = String(Master.yAdd);
    var scope      = String(Master.scope);
    var controller =  String(Master.controller);
    var yAdd       = String(Master.yAdd);
    var jenisaplikasi = String(Master.jenisaplikasi);
	var yEdit      = String(Master.yEdit);
	var yDelete    = String(Master.yDelete);
    var yPrint     = String(Master.yPrint);
    var status     = String(Master.status);
    var modal      = String(Master.modal);
    var company_id     = String(Master.company_id);
    var statusadddetail  = String(Master.statusadddetail);
    var disablemaster = Master.disablemaster;
    disableOnLoad(disablemaster);
    /*
    a PPN TIDAK
    b = pilihan bank edc
    c = add cafe
    d = pilih edc
    e = pilih pelanggan
    f
    g
    h
    i = pilih kredit
    j
    k = add kitchen
    l = add lc
    m
    n = idpelanggan
    o
    p = add paket
    q
    r = add room
    s
    t = pilih tunai
    u
    v
    w
    x
    y PPN YA
    z


    */

   $('body').on('keydown', { keys: 'alt-1' }, event => {  
    //   alert("yeah");
 });


   $('body').on('keydown', { keys: 'esc' }, event => {  
       $("#"+modal).modal("hide"); 
    });
  

   $('body').on('keydown', { keys: 'alt-a' }, event => {  
      $("#label_id_ytpajak_1").click();  
    });

   $('body').on('keydown', { keys: 'alt-e' }, event => {  
      $("#addpelanggan").click();  
    });
   $('body').on('keydown', { keys: 'alt-E' }, event => {  
      $("#addpelanggan").click();  
    });

   $('body').on('keydown', { keys: 'alt-b' }, event => {  
       $("#idakun_edc").select2("open");   
    });

    if(company_id=="BLESSCAFE"){
        $('body').on('keydown', { keys: 'alt-c' }, event => {  
            $("#addcafe").click();  
          });
      
          $('body').on('keydown', { keys: 'alt-C' }, event => {  
            $("#addcafe").click();  
          });
      
    }else{
        console.log("disini");
        $('body').on('keydown', { keys: 'alt-c' }, event => {  
            // alert("ok");
            $("#adddetail").click();  
          });
      
          $('body').on('keydown', { keys: 'alt-C' }, event => {  
            $("#adddetail").click();  
          });

    }
   
   $('body').on('keydown', { keys: 'alt-d' }, event => {  
      $("#label_id_idbayar_3").click();  
    });
   $('body').on('keydown', { keys: 'alt-e' }, event => {  
      
    });
   $('body').on('keydown', { keys: 'alt-f' }, event => {  
      
    });
   $('body').on('keydown', { keys: 'alt-g' }, event => {  
      
    });
   $('body').on('keydown', { keys: 'alt-h' }, event => {  
      
    });

   $('body').on('keydown', { keys: 'alt-i' }, event => {  
      $("#label_id_idbayar_2").click(); 
    });

   $('body').on('keydown', { keys: 'alt-j' }, event => {  
      
    });

   $('body').on('keydown', { keys: 'alt-k' }, event => {  
       $("#addkitchen").click();
    });

   $('body').on('keydown', { keys: 'alt-l' }, event => {  
      $("#addlc").click();
    });

   $('body').on('keydown', { keys: 'alt-m' }, event => {  
      
    });

   $('body').on('keydown', { keys: 'alt-n' }, event => {  
    $("#idpelanggan").select2("open"); 
    });

   $('body').on('keydown', { keys: 'alt-o' }, event => {  
      
    });

   $('body').on('keydown', { keys: 'alt-p' }, event => {  
    $("#addpaket").click();
    });

   $('body').on('keydown', { keys: 'alt-q' }, event => {  
    setTimeout(function() {
                  $("#inputqr").focus();
              }, 100);
    });

   $('body').on('keydown', { keys: 'alt-r' }, event => {  
      $("#addroom").click(); 
    });
   $('body').on('keydown', { keys: 'alt-R' }, event => {  
      $("#addroom").click(); 
    });

   $('body').on('keydown', { keys: 'alt-s' }, event => {  
      
    });

   $('body').on('keydown', { keys: 'alt-t' }, event => {  
      $("#label_id_idbayar_1").click();  
    });

   $('body').on('keydown', { keys: 'alt-u' }, event => {  
      
    });

   $('body').on('keydown', { keys: 'alt-v' }, event => {  
      
    });
   $('body').on('keydown', { keys: 'alt-w' }, event => {  
      
    });
   $('body').on('keydown', { keys: 'alt-x' }, event => {  
      
    });
   $('body').on('keydown', { keys: 'alt-y' }, event => {  
      $("#label_id_ytpajak_2").click();  
    });
  
    $('body').on('keydown', { keys: 'alt-z' }, event => {  
      
    });
    $('body').on('keydown', { keys: 'f2' }, event => {  
        var status = $("#status").val();
        if(status=="O"){
            $("#simpan").click();    
        }else{
            tampilpesan("Status Bukan O, Sudah Tidak Bisa Simpan","warning")
        }
        
    });

    

    $('body').on('keydown', { keys: 'f8' }, event => {  
        $("#cetakthermal").click();    
        
    });


//     $('body').on('keydown', { keys: 'alt-n' }, event => {  //l
//         $("#idpelanggan").select2("open");  
//     });

//     $('body').on('keydown', { keys: 'alt-d' }, event => {  //d
//         $("#idakun_edc").select2("open");  
//     });

//     $('body').on('keydown', { keys: 'alt-u' }, event => {  //u
//         $("#ket").focus();  
//     });

//     $('body').on('keydown', { keys: 'alt-t' }, event => {  //t
//         $("#label_id_idbayar_1").click();  
//     });
//     $('body').on('keydown', { keys: 'alt-k' }, event => {  //k
//         $("#label_id_idbayar_2").click();  
//     });
    
//     $('body').on('keydown', { keys: 'alt-c' }, event => {  //c
//         $("#label_id_idbayar_3").click();  
//     });

//     $('body').on('keydown', { keys: 'alt-y' }, event => {  //c
//         $("#label_id_ytpajak_1").click();  
//     });

//     $('body').on('keydown', { keys: 'alt-i' }, event => {  //c
//         $("#label_id_ytpajak_2").click();  
//     });

//     $('body').on('keydown', { keys: 'alt-s' }, event => {  //s
//         $("#simpan").click();  
//     });

//     $('body').on('keydown', { keys: 'alt-t' }, event => {  //t
//         // if(status=="O"){
//         //     $("#posting").click();  
//         // }else{
//         //     tampilpesan("Status Bukan O, Tidak Bisa Posting","warning")
//         // }
       
//     });


   

//     $('body').on('keydown', { keys: 'alt-p' }, event => { 
//         $("#addpaket").click();  
//    });
   

//    $('body').on('keydown', { keys: 'alt-r' }, event => { 
//      $("#addroom").click();  
//    });

//    $('body').on('keydown', { keys: 'alt-c' }, event => { 
//      $("#addcafe").click();  
//    });

//    $('body').on('keydown', { keys: 'alt-k' }, event => { 
//      $("#addkitchen").click();  
//    });

//    $('body').on('keydown', { keys: 'alt-q' }, event => { 
//       setTimeout(function() {
//          $("#inputqr").focus();
//      }, 100);
//    });

   $(document).on("change","#idpelanggan",function(e){
       var idpelanggan = $(this).val();
       var status      = $("#status").val();
       var temp_id     = $("#temp_id").val();
       if(status=="O"){
            $.ajax({
                type: "POST",
                url: base_url + "" + scope + "/" + controller + "/getTypeHarga",
                data: {idpelanggan:idpelanggan,temp_id:temp_id},
                success: function(msg) {
                    var Sukses = msg.Sukses;
                    var Pesan = msg.Pesan;

                    $("#jenispelanggan").val(Pesan);
                    
                    // showloading("hide");

                   
                }
            });
       }else{
        tampilpesan("Status Bukan O, Tidak Bisa Ubah Pelanggan","warning");
       }
   });

   $(document).on("change","#idbarang",function(e){
    var idbarang = $(this).val();
    var temp_id = $("#temp_id").val();
    e.preventDefault();


    if(company_id=="PUTRA CITRA UTAMA" || company_id=="CITRA UTAMA" || company_id=="STASIUN IKAN"){
        $.ajax({
            url : base_url+scope+"/"+controller+"/loadsatuan",
            data : {idbarang:idbarang,temp_id:temp_id},
            type : "POST",
            success : function(msg){
                console.log(msg);
                $("#idsatuan").html(msg);
            }
        })

    }

    
    return false;
})


    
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
            select: true,
			columnDefs: [
				{
					targets: [5], // your case first column
					className: "text-right"
                },
                {
					targets: (jenisaplikasi=="PENJUALANBARANGJASA") ? [] : [], // your case first column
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
            "fnInitComplete": function(oSettings, json) {
                $(".select2").select2();
                $(".select2tag").select2({
                    tags: true,
                    createTag: function (params) {
                    return {
                        id: params.term,
                        text: params.term,
                        newOption: true
                    }
                    }
                });
              }
        });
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