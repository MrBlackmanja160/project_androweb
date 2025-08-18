/*
Template Name: Color Admin - Responsive Admin Dashboard Template build with Twitter Bootstrap 4
Version: 4.3.0
Author: Sean Ngu
Website: http://www.seantheme.com/color-admin-v4.3/admin/
*/

var handleSystem = function(base_url) {
    
    var addbtn = String(Master.addbtn);
    var edtbtn = String(Master.edtbtn);
    var hpsbtn = String(Master.hpsbtn);

    

    var edtbtntransaksi = String(Master.edtbtntransaksi);
    var tbl = String(Master.tbl);
    var scope = String(Master.scope);
    var controller = String(Master.controller);
    var control2 = String(Master.control2);
    var body = String(Master.body);
    var modal = String(Master.modal);
    var btnSubmitID = String(Master.btnSubmitID);
    var btnsubmit_detail = String(Master.btnsubmit_detail);
    var firstcolumn = String(Master.firstcolumn);
    var modal = String(Master.modal);
    var id_form = String(Master.id_form);
    var con_save = String(Master.con_save);
    var judul = String(Master.judul);
    var con_hapus = String(Master.con_hapus);
    var con_detail = String(Master.con_detail);
    var con_det_ajax = String(Master.con_det_ajax);
    var use_map = String(Master.use_map);
    var panelBody = String(Master.panelBody);

    var yAdd = String(Master.yAdd);
    var yEdit = String(Master.yEdit);
    var yDelete = String(Master.yDelete);
    var yPrint = String(Master.yPrint);

    console.log("ini yAdd "+yAdd);

    var form_master = String(Master.form_master);
    var form_detail = String(Master.form_detail);
    var btnsubmit_master = String(Master.btnsubmit_master);
    var btnsubmit_detail = String(Master.btnsubmit_detail);

    var save_master = String(Master.save_master);
    var save_detail = String(Master.save_detail);
    var idTabelDet  = String(Master.idTabelDet);

    var tampiltotal = Master.tampiltotal;
    TampilTotal(tampiltotal);

 
    

    var onIe = false;
    var onData = true;
    var submitstatus = null;
    var script_arr = [
        base_url +"assets/js/apps.js",
        base_url +"assets/js/bootstrap-filestyle.min.js" ,
        base_url +"assets/plugins/bootstrap-sweetalert/sweetalert.min.js" ,
        base_url +"assets/plugins/select2/dist/js/select2.min.js",
        base_url +"assets/js/select2-tab-fix.min.js",
        base_url +"assets/js/bootstrap-select.min.js",
        base_url +"assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js",
        base_url +"assets/plugins/moment/moment.min.js",
        base_url +"assets/plugins/moment/moment-with-locales.min.js",
        base_url +"assets/js/daterangepicker.js",
        base_url +"assets/dropzone/dist/dropzone.js",
        base_url +"assets/js/jquery.simplecolorpicker.js",
        base_url +"assets/js/bootstrap-colorpicker.min.js",
        base_url +"assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js",
        base_url +"assets/plugins/highlight/highlight.common.js",
        base_url +"assets/js/demo/render.highlight.js",
    ];

    

    $('.combobox').combobox();

   
    function getScripts ( scripts, callback ) {
    //	callback = (typeof callback != 'undefined') ? callback : {};
        var progress = 0;
        scripts.forEach(function(script) { 
            console.log(script);
            $.ajax({
                type: "GET",
                url: script,
                dataType: "script",
                cache: true
            });    
            if (++progress == scripts.length) callback();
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
                    $("#"+id).attr("disabled",true);
                }else{
                    console.log("masuk sini gess");
                    $("#"+id).removeAttr("disabled");
                    $("#"+id).attr("disabled",false);
                }
                console.log("idnya "+id+", enablenya "+enable);

              });
        }
    }

    $(document).on("click", "#returbukti", function (e) {
		var temp_id = $(this).data("temp_id");
		var item = $(this).data("item");
		e.preventDefault();
        e.stopImmediatePropagation();
        
        var status = $("#status").val();
        var leveluser = String(Master.leveluser);
       
        if(status!="C" && status!="I"){
            swal("Gagal","Status Bukan C","warning");
        }else if(leveluser!="SUPER ADMIN"){
            swal("Gagal","Level User anda bukan SUPER ADMIN tidak bisa melakukan Retur Penjualan","warning");
        }else{
            swal({
                title: "Batalkan Transaksi?",
                text: " ?!",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    returTransaksiKeuangan(temp_id);
                  //  hapusdata(id);
                } else {
                    swal("Data Anda Aman");
                }
            });

        }

		
    });

    function returTransaksiKeuangan(temp_id) {
        //showloading("show");
        showloading("show");
		$.ajax({
			type: "POST",
			url: base_url + "" + scope +"/"+ controller + "/retur",
			cache: false,
			data: { temp_id: temp_id },
			success: function (msg) {
				var Sukses  = msg.Sukses;
                var Pesan   = msg.Pesan;
                var temp_idretur = msg.temp_idretur;
                if(Sukses=="T"){
                    swal("Gagal",Pesan,"warning");
                    showloading("hide");
                }else{
                  window.location.href =  base_url + "" + scope +"/"+ controller;
                }
				
			}
		});
    }


    

    $(document).on("submit","#formaksesmenu",function(e){
		e.preventDefault();
		var datanya = $("#formaksesmenu").serialize();
        console.log(datanya);
        showloading("show");
		$.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/saveAkses",
			data: datanya,
			success: function(msg) {
				var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                
                showloading("hide");

				if (Sukses == "Y") {
					$("#"+modal).modal("hide");
				
				} else {
					$.LoadingOverlay("hide");
					swal("Gagal", Pesan, "warning");
				}
			}
		});

		return false;

    });

    $(document).on("submit","#formSetHJual",function(e){
		e.preventDefault();
		var datanya = $("#formSetHJual").serialize();
        console.log(datanya);
        showloading("show");
		$.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/savehargajual",
			data: datanya,
			success: function(msg) {
				var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                
                showloading("hide");

				if (Sukses == "Y") {
                    $("#"+modal).modal("hide");
                    $("#" + idTabel).DataTable().ajax.reload(null, false);
 				} else {
					$.LoadingOverlay("hide");
					swal("Gagal", Pesan, "warning");
				}
			}
		});

		return false;

    });

    $(document).on("submit","#formSetHSatuan",function(e){
		e.preventDefault();
		var datanya = $("#formSetHSatuan").serialize();
        console.log(datanya);
        showloading("show");
		$.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/savesatuanjual",
			data: datanya,
			success: function(msg) {
				var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                
                showloading("hide");

				if (Sukses == "Y") {
                    $("#"+modal).modal("hide");
                    $("#" + idTabel).DataTable().ajax.reload(null, false);
 				} else {
					$.LoadingOverlay("hide");
					swal("Gagal", Pesan, "warning");
				}
			}
		});

		return false;

    });

    function TampilTotal(data){
        $("#sumtotal").html("<b>"+data.total+"</b>");
        $("#sumpajak").html("<b>"+data.pajak+"</b>");
        $("#sumgt").html("<b>"+data.grandtotal+"</b>");
        $("#sumsdhbayar").html("<b>"+data.sdhbayar+"</b>");
        $("#sumblmbayar").html("<b>"+data.blmbayar+"</b>");
    }

    $(document).on("click", ".hapusdetail" , function (e) {
		var id = $(this).data("id");
        var item = $(this).data("item");
        var status = $("#status").val();
        var temp_id = $(this).data("temp_id");

		e.preventDefault();
        e.stopImmediatePropagation();
        if(status=="O"){
            swal({
                title: "Anda Yakin?",
                text: "Hapus " + item + " ?!",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    hapusdatadetail(id,temp_id);
                } else {
                    swal("Data Anda Aman");
                }
            });

        }else{
            tampilpesan("Status Bukan O","warning");
        }
		
    });
    
    function hapusdatadetail(id,temp_id) {
		showloading("show");
		$.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/hapusdetail",
			cache: false,
			data: { id: id ,temp_id:temp_id},
			success: function (msg) {
                showloading("hide");
				var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                console.log(msg);
				if (Sukses === "Y") {
                    var data = msg.data;
                    TampilTotal(data);
                    var disablemaster = msg.disablemaster;
                        disableOnLoad(disablemaster);
					
					$("#" + idTabelDet)
						.DataTable()
						.ajax.reload(function(){
						});
					
				} else if (Sukses == "T") {
					swal(Pesan, {
						icon: "warning"
					});
				}
			}
		});
    }
    
    $(document).on("click", ".godetailsuplier", function(e) {
        var scope = $(this).data("scope");
        var id = $(this).data("id");
        var idmenu = $(this).data("idmenu");
        var cfd = $(this).data("cfd");

        $.ajax({
            url: base_url + "Auth/setMenu",
            type: "POST",
            data: { idmenu: idmenu,cfd:cfd,action:"add"},
            success: function(msg) {
              //  location.href = href;
                location.href = base_url + scope +"/Detailsuplier/detb/"+id;
            }
        });

    });

    
    $(document).on("click", ".godetailbarang", function(e) {
        var scope = $(this).data("scope");
        var id = $(this).data("id");
        var idmenu = $(this).data("idmenu");
        var cfd = $(this).data("cfd");

        $.ajax({
            url: base_url + "Auth/setMenu",
            type: "POST",
            data: { idmenu: idmenu,cfd:cfd,action:"add"},
            success: function(msg) {
              //  location.href = href;
                location.href = base_url + scope +"/Detailbarang/detb/"+id;
            }
        });

    });

    $(document).on("change","#ytpajak",function(e){
        var checked = "";
        var status  = $("#status").val();
        if(status == ""){
            if(this.checked != true){
                checked = "T";
            }else{
                checked = "Y";
            }

        }else if(status=="O"){
            if(this.checked != true){
                checked = "T";
            }else{
                checked = "Y";
            }
            var temp_id = $("#temp_id").val();
            showloading("show");
            $.ajax({
                type: "POST",
                url: base_url + "" + scope + "/" + controller + "/ytpajak",
                data: {temp_id:temp_id,ytpajak:checked},
                success: function (msg) {
                    showloading("hide");
                    var data = msg.data;
                    TampilTotal(data);
                    
                }
            })

        }else{
            tampilpesan("Status Bukan O","warning");
            if(this.checked != true){
                $(this).attr("checked", true);
            }else{
                $(this).attr("checked", false);
            }
        }

    })
 

    $(document).on("submit", "#" + form_detail, function (e) {
		e.preventDefault();
		e.stopImmediatePropagation();
		$("#" + btnsubmit_detail).attr("disabled", true);
		var datanya = $("#" + form_detail).serialize();
		showloading("show");
		$.ajax({
			type: "POST",
            url: base_url + "" + scope + "/" + controller + "/savedetail",
			data: datanya,
			success: function (msg) {
				var Sukses = msg.Sukses;
				var Pesan  = msg.Pesan;

				if (Sukses == "Y") {
                    showloading("hide");
                    var data = msg.data;
                    TampilTotal(data);
                    var disablemaster = msg.disablemaster;
                        disableOnLoad(disablemaster);
                    
					
					$("#" + idTabelDet)
						.DataTable()
						.ajax.reload(function(){
						});
					$("#" + modal).modal("hide");


				} else {
					$("#" + btnsubmit_detail).attr("disabled", false);
					$.LoadingOverlay("hide");
					swal("Gagal", Pesan, "warning");
				}
			}
		});

		return false;
	});

    $(document).on("submit","#formdisableaksesbb",function(e){
		e.preventDefault();
		var datanya = $("#formdisableaksesbb").serialize();
        console.log(datanya);
        showloading("show");
		$.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/saveDisAksesBB",
			data: datanya,
			success: function(msg) {
				var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                
                showloading("hide");

				if (Sukses == "Y") {
					$("#"+modal).modal("hide");
				
				} else {
					$.LoadingOverlay("hide");
					swal("Gagal", Pesan, "warning");
				}
			}
		});

		return false;

    });
    
    

    $(document).on("click", ".aksesbb", function(e) {
		e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        showloading("show");
		//$("#mainpanel").hide(); //.animate({ width: "toggle" }, 350);
        var id = $(this).data("id");
		//console.log(id);
		$.ajax({
			url: base_url + "" + scope + "/" + controller + "/aksesbb",
			cache: false,
			type: "post",
			data: { idakun: id },
			success: function(msg) {
                showloading("hide");
				$("#" + body).html(msg);

				$("#" + modal).modal({
					backdrop: "static",
					keyboard: false // to prevent closing with Esc button (if you want this too)
                });
                
              
			}
		});
    });
    
    

    $(document).on("click", ".sethargajual", function(e) {
		e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        showloading("show");
		//$("#mainpanel").hide(); //.animate({ width: "toggle" }, 350);
        var id = $(this).data("id");
		//console.log(id);
		$.ajax({
			url: base_url + "" + scope + "/Barang/sethargajual",
			cache: false,
			type: "post",
			data: { id: id },
			success: function(msg) {
                showloading("hide");
				$("#" + body).html(msg);

				$("#" + modal).modal({
					backdrop: "static",
					keyboard: false // to prevent closing with Esc button (if you want this too)
                });
                
                /*
				$("#" + body).html(msg);
				onData = false;
				onIe = true;
                $("#mainform").show("slide", { direction: "left" }, 350);
                */
			}
		});
    });
    
    $(document).on("click", ".setsatuanjual", function(e) {
		e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        showloading("show");
		//$("#mainpanel").hide(); //.animate({ width: "toggle" }, 350);
        var id = $(this).data("id");
		//console.log(id);
		$.ajax({
			url: base_url + "" + scope + "/Barang/setsatuanjual",
			cache: false,
			type: "post",
			data: { id: id },
			success: function(msg) {
                showloading("hide");
				$("#" + body).html(msg);

				$("#" + modal).modal({
					backdrop: "static",
					keyboard: false // to prevent closing with Esc button (if you want this too)
                });
                
                /*
				$("#" + body).html(msg);
				onData = false;
				onIe = true;
                $("#mainform").show("slide", { direction: "left" }, 350);
                */
			}
		});
	});


    $(document).on("click", ".aksesmenu", function(e) {
		e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        showloading("show");
		//$("#mainpanel").hide(); //.animate({ width: "toggle" }, 350);
        var id = $(this).data("id");
        var akses = $(this).data("akses");
		//console.log(id);
		$.ajax({
			url: base_url + "" + scope + "/" + controller + "/aksesmenu",
			cache: false,
			type: "post",
			data: { id: id ,akses:akses},
			success: function(msg) {
                showloading("hide");
				$("#" + body).html(msg);

				$("#" + modal).modal({
					backdrop: "static",
					keyboard: false // to prevent closing with Esc button (if you want this too)
                });
                
                /*
				$("#" + body).html(msg);
				onData = false;
				onIe = true;
                $("#mainform").show("slide", { direction: "left" }, 350);
                */
			}
		});
	});

    $(document).on("submit", "#" + id_form, function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        $("#" + btnSubmitID).attr("disabled", true);
        var datanya = $("#" + id_form).serialize();
        sendsubmit(datanya,"simpan");

    });

    function sendsubmit(datanya,mode){
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope +"/"+ controller + "/" + con_save ,
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                if (Sukses == "Y") {
                    showloading("hide");
                    $("#" + idTabel)
					.DataTable()
                    .ajax.reload(null, false);
                    $("#" + modal).modal("hide");
                    
                    
                } else {
                    $("#" + btnSubmitID).attr("disabled", false);
                    showloading("hide");
                    tampilpesan(Pesan,"warning");
                }
            }
        });
        return false;
    }
    
    $(document).on("change","#updatephoto",function(e){
        var ext = $('#updatephoto').val().split('.').pop().toLowerCase();
        var size = this.files[0].size;
        var ukuran = Number(size);
        if (ukuran > 20000000) {
            swal('Gagal', 'Max File Size adalah 2Mb', 'warning');
            $("#updatephoto").filestyle('clear');
        } else if ($.inArray(ext, ['gif', 'png', 'jpg', 'jpeg', 'bmp']) == -1) {
            sweetAlert({
                title: 'Warning!',
                text: 'Bukan File Gambar',
                type: 'warning'
            });
            $("#updatephoto").filestyle('clear');
        } else {
            var file_data = $('#updatephoto').attr('files')[0];
            var form_data = new FormData();
            form_data.append('file', file_data);
            $.ajax({
                url: base_url + "" + scope + "/" + controller + "/do_upload",
                dataType: 'text', // what to expect back from the PHP script, if anything
                cache: false,
                contentType: false,
                processData: false,
                data: form_data,
                type: 'post',
                success: function(msg) {
                    console.log(msg);
                    d = new Date();
                    var kopet = JSON.parse(msg);
                    var ukuran = kopet.ukuran;
                    var namafile = kopet.nama;
                    $("#gbprofil").attr("src", base_url+"img/profil/" + namafile +
                        "?" + d.getTime());
                    $("#namafile").val(namafile);
                }
            });
        }
    });

    $(".datetanggal").datepicker({
		todayHighlight: true,
		autoclose: true,
		format: "dd/mm/yyyy",
        orientation : "bottom"
    });

    $(document).on("click", "#simpan", function (e) {
        submitstatus = "simpan";
    });
    $(document).on("click", "#reload", function (e) {
        submitstatus = "reload";
    });

    $(document).on("click", "#posting", function (e) {
        submitstatus = "posting";
    });

    $(document).on("click", "#kirimemail", function (e) {
        submitstatus = "kirimemail";
    });

    
    $(document).on("submit", "#" + form_master, function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        $("#" + btnsubmit_master).attr("disabled", true);
        var datanya = $("#" + form_master).serialize();
        if(submitstatus=="simpan"){
            gosimpan(datanya);
        }else if(submitstatus=="posting"){
            goposting(datanya);
        }else if(submitstatus=="reload"){
            goreload(datanya);
        }else if(submitstatus=="kirimemail"){
            gokirimemail(datanya);
        }

        return false;
    });

    function gosimpan(datanya){
        sendsubmittransaksi(datanya,"simpan");
    }
    function goreload(datanya){
        sendsubmittransaksi(datanya,"reload");
    }
    function gokirimemail(datanya){
        swal({
            title: "Kirim Email",
            text: "Pastikan Data sudah Betul, Data akan di emailkan ke perusahaan ?!",
            icon: "warning",
            buttons: true,
            dangerMode: true
        }).then(willDelete => {
            if (willDelete) {
                sendsubmittransaksi(datanya,"posting");
            } else {
                swal("Batal Posting", {
                    icon: "warning"
                });
               
            }
        });
    }

    function goposting(datanya){
        swal({
            title: "Posting Data?",
            text: "Pastikan Data sudah Betul, setelah Posting data tidak bisa diedit ?!",
            icon: "warning",
            buttons: true,
            dangerMode: true
        }).then(willDelete => {
            if (willDelete) {
                sendsubmittransaksi(datanya,"posting");
            } else {
                swal("Batal Posting", {
                    icon: "warning"
                });
               
            }
        });
    }

    function sendsubmittransaksi(datanya,mode){
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url +  "" + scope + "/" + controller + "/" + save_master + "/"+mode,
            data: datanya,
            success: function (msg) {
                console.log(msg);
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                var adadetail = msg.adadetail;
                console.log("adadetail "+adadetail);
                if(adadetail!="0"){
                    console.log("masuk sini");
                   // $("#idsuplier").attr("disable",true);
                //    $("#idsuplier").combobox("disabled");
                    $('#idsuplier').attr('disabled', true);
                }

                if (Sukses == "Y") {
                    showloading("hide");
                  
                    var Mode = msg.Mode;
                    console.log(Mode);
                    var status = msg.Status;
                    if(Mode == "simpan" || Mode== "reload"){
                        var nobukti = msg.Nobukti;
                        var data = msg.data;
                        TampilTotal(data);
                  
                        
                        $("#nobukti").val(nobukti);
                        
                        $("#adddetail").attr("disabled", false);
                        $("#posting").attr("disabled", false);

                        $("#" + idTabelDet)
                            .DataTable()
                            .ajax.reload(function(){
						});
                        //
                    }else{
                        $("#adddetail").attr("disabled", true);
                        $("#simpan").attr("disabled", true);
                        $("#posting").attr("disabled", true);
                        $(".editdetail").attr("disabled", true);
                        $(".hapusdetail").attr("disabled", true);
                        $("#hapusdetailcentang").attr("disabled", true);

                    }
                    $("#status").val(status);
                    
                } else {
                    $("#" + btnsubmit_master).attr("disabled", false);
                    
                    showloading("hide");
                    swal(Pesan, {
                        icon: "warning"
                    });
                  
                }
            }
        });
    }

    
    


    $(document).on("click", "#" + addbtn, function (e) {
		e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
		addM7();
    });

    $(document).on("click", "." + edtbtn, function (e) {
		e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        showloading("show");
		var temp_id = $("#temp_id").val();
		var id = $(this).data("id");
		$.ajax({
			url: base_url + "" + scope + "/" + controller + "/" + control2,
			cache: false,
			type: "post",
			data: { action: "edit", id: id, temp_id: temp_id },
			success: function (msg) {

                getScripts(script_arr, function () {
                    // do something...
                    Highlight.init();
                });
                

                showloading("hide");
				$("#" + body).html(msg);

				$("#" + modal).modal({
					backdrop: "static",
					keyboard: false // to prevent closing with Esc button (if you want this too)
				});
			}
        });
        
        return false;
    });
    
    $(document).on("click", "." + hpsbtn, function (e) {
		var id = $(this).data("id");
		var item = $(this).data("item");
		e.preventDefault();
		e.stopImmediatePropagation();

		swal({
			title: "Anda Yakin?",
			text: "Hapus " + item + " ?!",
			icon: "warning",
			buttons: true,
			dangerMode: true
		}).then(willDelete => {
			if (willDelete) {
				hapusdata(id);
			} else {
				swal("Data Anda Aman");
			}
		});
    });
    
    function hapusdata(id) {
        //showloading("show");
        showloading("show");
		$.ajax({
			type: "POST",
			url: base_url + "" + scope +"/"+ controller + "/" + con_hapus,
			cache: false,
			data: { id: id },
			success: function (msg) {
				var Sukses = msg.Sukses;
				var Pesan = msg.Pesan;
				if (Sukses === "Y") {
                    showloading("hide");
					$("#" + idTabel)
						.DataTable()
						.ajax.reload(function(){
							console.log("masuk add detail reload");
						});
				} else if (Sukses === "T") {
                    showloading("hide");
					swal(Pesan, {
						icon: "warning"
					});
				}
			}
		});
    }
    
    $(document).on("click","#adddata",function(e){
        e.preventDefault();
        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/cektempid",
            type : "post",
            success : function(msg){
                $.LoadingOverlay("hide");
                var temp_id = msg.temp_id;
                var linkadd = base_url+scope + "/" +controller+"/explore/"+temp_id;
                window.location.href = linkadd;

            }
        })
    })

    $(document).on("click","#exportcsv",function(e){
        e.preventDefault();
        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/exportcsv",
            type : "post",
            success : function(msg){
                showloading("hide");
                $("#" + idTabel).DataTable().ajax.reload(null, false);
            }
        })
    })

    $(document).on("click",".downloadcsv",function(e){
        e.preventDefault();
        var temp_id = $(this).data("temp_id");
        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/downloadcsv",
            type : "post",
            data : {temp_id:temp_id},
            success : function(msg){
              //  showloading("hide");
              //  $("#" + idTabel).DataTable().ajax.reload(null, false);
            }
        })
    })

    
    $(document).on("click", "#adddetail", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        iEAddDetail("add","");
    });

    $(document).on("click", ".editdetail", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        var iddetail = $(this).data("id");
        iEAddDetail("edit",iddetail);
    });

    function iEAddDetail(action,id) {
		//	$("#mainpanel").hide();//.animate({ width: "toggle" }, 350);
		showloading("show");
		var temp_id = $("#temp_id").val();
		$.ajax({
            url: base_url+scope + "/" +controller + "/iEAddDetail" ,
			cache: false,
			type: "post",
			data: { action: action, id:id, temp_id: temp_id },
			success: function (msg) {
                showloading("hide");
                getScripts(script_arr, function () {
                    // do something...
                    Highlight.init();
				});
				$("#" + body).html(msg);

				$("#" + modal).modal({
					backdrop: "static",
					keyboard: false // to prevent closing with Esc button (if you want this too)
				});
			}
		});
	}

    $(document).on("click","."+edtbtntransaksi,function(e){
        e.preventDefault();
        showloading("show");
        var temp_id = $(this).data("temp_id");
        var linkedit = base_url+scope + "/" +controller+"/explore/"+temp_id;
        window.location.href = linkedit;

    })

    $(document).on("click",".realisasiorder",function(e){
        e.preventDefault();
        showloading("show");
        var temp_id = $(this).data("temp_id");
        var nobuktiorder = $(this).data("nobukti");
        
        $.ajax({
			url: base_url + "" + scope + "/" + controller + "/getRealisasi",
			cache: false,
			type: "post",
			data: { nobuktiorder: nobuktiorder , temp_id:temp_id},
			success: function (msg) {
                var sukses = msg.Sukses;
                var pesan  = msg.Pesan;
                if(sukses=="Y"){
                    var temp_idhasil = msg.temp_id;
                    var linkedit = base_url+scope + "/Realisasi/explore/"+temp_idhasil;
                    window.location.href = linkedit;

                }else if(sukses=="T"){
                   showloading("hide");
                   tampilpesan(pesan);
                }
			}
        });
    })

    
    function addM7() {
		//	$("#mainpanel").hide();//.animate({ width: "toggle" }, 350);
      
        showloading("show");
		var temp_id = $("#temp_id").val();
		$.ajax({
			url: base_url + "" + scope + "/" + controller + "/" + control2,
			cache: false,
			type: "post",
			data: { action: "add", id: "", temp_id: temp_id },
			success: function (msg) {

                getScripts(script_arr, function () {
                    // do something...
                    Highlight.init();
				});

				showloading("hide");
				$("#" + body).html(msg);

				$("#" + modal).modal({
					backdrop: "static",
					keyboard: false // to prevent closing with Esc button (if you want this too)
				});
			}
        });
        
        return false;
	}

    //------------------------------



    



	$(document).on('click', '[data-click="change-bg"]', function(e) {
		e.preventDefault();
		var targetImage = '[data-id="login-cover-image"]';
		var targetImageSrc = 'url(' + $(this).attr('data-img') +')';

		$(targetImage).css('background-image', targetImageSrc);
		$('[data-click="change-bg"]').closest('li').removeClass('active');
		$(this).closest('li').addClass('active');	
    });

    $('#loginform').attr('autocomplete', 'off');

    $(document).on("click", ".setmenu", function(e) {
        var idmenu = $(this).data("id");
        var href = $(this).data("href");
        var cfd   = $(this).data("cfd");
    
        $.ajax({
            url: base_url + "Auth/setMenu",
            type: "POST",
            data: { idmenu: idmenu,cfd:cfd,action:"add"},
            success: function(msg) {
                location.href = href;
            }
        });
    });

    $(document).on("click","#shpassword",function(e){
        e.preventDefault();
        e.stopPropagation();
        var attrnya = $("#password").attr("type");
        if(attrnya=="password"){
            $("#password").attr("type","text");
        }else{
            $("#password").attr("type","password");
        }

    })
  

    $(document).on("click","#checklogin",function(e){
        e.preventDefault();
        e.stopPropagation();
        var pass = $("#password").val();
        var user = $("#username").val();
        if(user==""){
            tampilpesan("Username tidak boleh Kosong","error");
        }else if(pass==""){
            tampilpesan("Password tidak boleh Kosong","error");
        }else{
            $("#password").val("");
            $("#password_entry").val(pass);
            loadingOnKomponen("show","checklogin");
            $.ajax({
                url : base_url+"Auth/login",
                type : "POST",
                data : {username:user,password:pass},
                cache : false,
                success : function(result){
                    console.log(result);
                    loadingOnKomponen("hide","checklogin");
                    loginAction(result);
                }
            })
        }
        
    })

    $(document).on("keypress", ".go", function(e) {
		if (e.which == 13) {
			e.preventDefault();
			var akhir = $(this).data("akhir");
			if (akhir === "T") {
				naikturun(this.tabIndex, "turun");
			} else if (akhir === "Y") {
                if($("#" + btnSubmitID).length>0){
                    $("#" + btnSubmitID).trigger("click");
                }else{
                    $("#" + btnsubmit_detail).trigger("click");
                }
				
			}
		}
    });

    $(document).on("keypress","#password",function(e){
        if (e.which == 13) {
            $("#checklogin").trigger("click");
        }
       
    });
    
    function naikturun(tabindex, aksi) {
		if (aksi == "turun") {
			var $next = $("[tabIndex=" + (+tabindex + 1) + "]");
		} else if (aksi == "naik") {
			var $next = $("[tabIndex=" + (+tabindex - 1) + "]");
		}
		if (!$next.length) {
			$next = $("[tabIndex=1]");
		}
		$next.focus();
	}

    $(document).on("click",".selscope",function(e){
        e.preventDefault();
        e.stopPropagation();
        var Scope = $(this).data("scope");
        goScope(Scope,"");

    })
    //pilihstore
    $(document).on("change","#pilihstore",function(e){
        e.preventDefault();
        e.stopPropagation();
        var Scope = "store";
        var iddivisi = $(this).val();
        goScope(Scope,iddivisi);

    })

    function loginAction(result){
        var Sukses = result.Sukses;
        var Pesan  = result.Pesan;
        if(Sukses=="T"){
            tampilpesan(Pesan,"error");
        }else if(Sukses=="Y"){
            var PilihScope = result.PilihScope;
            var Scope      = result.Scope;

            if(PilihScope=="Y"){
                showScopeOpsi();
                $("#scopehq").attr("tabindex",-1).focus();
            }else{
                var IdDivisi = result.IdDivisi;
                goScope(Scope,IdDivisi);
            }
        }
    }
    $("#uploadbarang").filestyle();

    $('#uploadbarang').on("change", function() {
        showloading("show");
        var ext = $('#uploadbarang').val().split('.').pop().toLowerCase();
        var size = this.files[0].size;
        var ukuran = Number(size);
        if (ukuran > 200000) {
            swal('Gagal', 'Max File Size adalah 200Kb', 'warning');
            $("#uploadbarang").filestyle('clear');
            showloading("hide");
        } else if ($.inArray(ext, ['txt']) == -1) {
            sweetAlert({
                title: 'Warning!',
                text: 'Bukan File CSV Stok',
                type: 'warning'
            });
            $("#uploadbarang").filestyle('clear');
            showloading("hide");
        } else {
            var file_data = $('#uploadbarang').attr('files')[0];
            var form_data = new FormData();
            form_data.append('file', file_data);
            $.ajax({
                url: base_url  + "hq/Barang/uploadcsv",
                dataType: 'text', // what to expect back from the PHP script, if anything
                cache: false,
                contentType: false,
                processData: false,
                data: form_data,
                type: 'post',
                success: function(msg) {
                    var hasil = JSON.parse(msg);
                    var Sukses = hasil.Sukses;
                    var Pesan  = hasil.Pesan;
                    showloading("hide");
                    $("#uploadbarang").filestyle('clear');
                    $("#" + idTabel).DataTable().ajax.reload(null, false);

                    sweetAlert({
                        title: 'Informasi',
                        text: Pesan,
                        type: Sukses == "Y" ? 'success' : "warning"
                    });
                   
                }
            });
        }
    });

    function loadingOnKomponen(action,id){
        $("#"+id).LoadingOverlay(action);
    }

    function showloading(action){
        $.LoadingOverlay(action, {
            image       : "",
            fontawesome : "fa fa-cog fa-spin"
        });
    }

    $(document).on("click","#pindahdivisi",function(e){
        e.preventDefault();
        showScopeOpsi();

    })

    function showScopeOpsi(){
        console.log("show divisi opsi");
        $("#opsiscope").modal({
            backdrop: "static",
            keyboard: false // to prevent closing with Esc button (if you want this too)
        });
    }

    function goScope(Scope,iddivisi){
      //HQ
      //HS
      // store + i
      if(Scope=="hq" || Scope=="hs"){
        $.ajax({
            url : base_url + "Auth/sessionscope",
            type : "POST",
            data : {scope:Scope},
            success : function(result){
                if(result.Sukses){
                    window.location.href= base_url +""+Scope+"/Home";
                } 
            }
        })
         
      }else if(Scope=="store"){
          $.ajax({
              url : base_url + "Auth/sessiondivisi",
              type : "POST",
              data : {iddivisi:iddivisi},
              success : function(result){
                  if(result.Sukses){
                    window.location.href= base_url +"store/Home";
                  } 
              }
          })
       
      }

       
    }
    $('.selectpicker').selectpicker('render');

    $(function () {
        $("[rel='tooltip']").tooltip();
    });

    $("body").tooltip({ selector: '[data-toggle=tooltip]' });
    

    function tampilpesan(text,style){
        swal({
			title: 'Information',
			text: text,
			icon: style
		});
    }

    $(document).on("click", ".info", function (e) {
		e.stopImmediatePropagation();
		var id = $(this).data("id");
        var info = $(this).data("info");
        showloading("show");
		$.ajax({
            url: base_url + "" + scope + "/" + controller + "/getinfo",
			data: { id: id , action:"edit"},
			type: "post",
			success: function (msg) {
				showloading("hide");
				$("#" + body).html(msg);

				$("#" + modal).modal({
					backdrop: "static",
					keyboard: false // to prevent closing with Esc button (if you want this too)
				});
			}
		});
	});

   
};

var Sevensmarts = function () {
	"use strict";
	return {
		//main function
		init: function (base_url) {
			handleSystem(base_url);
		}
	};
}();

