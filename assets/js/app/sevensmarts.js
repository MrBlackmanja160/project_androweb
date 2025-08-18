/*
Template Name: Color Admin - Responsive Admin Dashboard Template build with Twitter Bootstrap 4
Version: 4.3.0
Author: Sean Ngu
Website: http://www.seantheme.com/color-admin-v4.3/admin/
*/

var handleSystem = function (base_url) {

    var addbtn = String(Master.addbtn);
    var edtbtn = String(Master.edtbtn);
    var hpsbtn = String(Master.hpsbtn);
    var company_id = String(Master.company_id);



    var edtbtntransaksi = String(Master.edtbtntransaksi);
    var tbl = String(Master.tbl);
    var scope = String(Master.scope);
    var controller = String(Master.controller);
    var control2 = String(Master.control2);
    var body = String(Master.body);

    var btnSubmitID = String(Master.btnSubmitID);
    var btnsubmit_detail = String(Master.btnsubmit_detail);
    var firstcolumn = String(Master.firstcolumn);
    var modal = String(Master.modal);
    var id_form = String(Master.id_form);
    var id_formwizard = String(Master.id_formwizard);
    var con_save = String(Master.con_save);
    var con_saveWizard = String(Master.con_saveWizard);
    var judul = String(Master.judul);
    var con_hapus = String(Master.con_hapus);
    var con_detail = String(Master.con_detail);
    var con_det_ajax = String(Master.con_det_ajax);
    var use_map = String(Master.use_map);
    var panelBody = String(Master.panelBody);
    var ytthermal = String(Master.ytthermal);

    var yAdd = String(Master.yAdd);
    var yEdit = String(Master.yEdit);
    var yDelete = String(Master.yDelete);
    var yPrint = String(Master.yPrint);
    var statuslogin = String(Master.statuslogin);

    console.log("ini yAdd " + yAdd);
    console.log("ini yEdit " + yEdit);

    var form_master = String(Master.form_master);
    var form_detail = String(Master.form_detail);
    var btnsubmit_master = String(Master.btnsubmit_master);
    var btnsubmit_detail = String(Master.btnsubmit_detail);

    var save_master = String(Master.save_master);
    var save_detail = String(Master.save_detail);
    var idTabelDet = String(Master.idTabelDet);

    var fromqrcode = false;

    var globalkodebarcode = "";



    var onIe = false;
    var onData = true;
    var submitstatus = null;
    var script_arr = [
        base_url + "assets/js/apps.js",
        base_url + "assets/js/bootstrap-filestyle.min.js",
        base_url + "assets/plugins/bootstrap-sweetalert/sweetalert.min.js",
        base_url + "assets/plugins/select2/dist/js/select2.full.min.js",
        base_url + "assets/js/select2-tab-fix.min.js",
        base_url + "assets/js/bootstrap-select.min.js",
        base_url + "assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js",
        base_url + "assets/plugins/moment/moment.min.js",
        base_url + "assets/plugins/moment/moment-with-locales.min.js",
        base_url + "assets/js/daterangepicker.js",
        // base_url + "assets/dropzone/dist/dropzone.js",
        base_url + "assets/js/jquery.simplecolorpicker.js",
        base_url + "assets/js/bootstrap-colorpicker.min.js",
        base_url + "assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js",

        base_url + "assets/js/demo/render.highlight.js",
    ];



    $('.combobox').combobox();
    $('.select2').select2({
        allowClear: true
    });


    $(document).on("change", "#checkallotoritas", function (e) {
        check_uncheck = $(this).prop('checked');
        updateCheckMenu(check_uncheck, "menunya");
    })

    $(document).on("change", "#checkallotoritasadd", function (e) {
        check_uncheck = $(this).prop('checked');
        updateCheckMenu(check_uncheck, "add_");
    })

    $(document).on("change", "#checkallotoritasedit", function (e) {
        check_uncheck = $(this).prop('checked');
        updateCheckMenu(check_uncheck, "edit_");
    })
    $(document).on("change", "#checkallotoritasdelete", function (e) {
        check_uncheck = $(this).prop('checked');
        updateCheckMenu(check_uncheck, "delete_");
    })
    $(document).on("change", "#checkallotoritascetak", function (e) {
        check_uncheck = $(this).prop('checked');
        updateCheckMenu(check_uncheck, "print_");
    })
    $(document).on("change", "#checkallotoritasapprove", function (e) {
        // alert("wow");
        check_uncheck = $(this).prop('checked');
        updateCheckMenu(check_uncheck, "approve_");
    })

    $(document).on("click", ".klikimage", function (e) {
        var link = $(this).data("link");
        d = new Date();
        $("#gimbirnyi").attr("src", link +
            "?" + d.getTime());
        $("#modalM9").modal("show");
    })

    $(document).on("click", ".klikimagerotatesave", function (e) {
        // var linkgambar = $(this).data("linkgambar");
        var namafile = $(this).data("namafile");
        var idgambar = $(this).data("idgambar");
        var linkgambar = $(this).data("linkgambar");

        d = new Date();
        var imageshow = linkgambar+ "?" + d.getTime();
        console.log(imageshow);
        
        
        $("#namafile").val(namafile);
        $("#idgambar").val(idgambar);
        $("#linkgambar").val(linkgambar);

        $("#rotation").val("0");

        $("#pic-view").attr("src", imageshow );
        $("#modalM10").modal("show");


        var previous=0;

        $('#pic-view').click(function(){
            var s=$(this).attr('id');
            $('#pic-view').animate({'width':'800px'});
            $('#pic-view').css({'cursor':'zoom-out'});
            if($('#pic-view').width()!=400)
             {
                $('#pic-view').animate({'width':'400px'});
                $('#pic-view').css({'cursor':'zoom-in'});
             }
            previous=s;
        });

    })

    $(document).on("click","#saverotateimage",function(){
        var rotation = $("#rotation").val();
        var namafile = $("#namafile").val();
        $.LoadingOverlay("show");
        $.ajax({
            url: base_url + "Tools/saverotateimage",
            type: "post",
            data : {rotation:rotation,namafile:namafile},
            success: function (msg) {
                $.LoadingOverlay("hide");
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if(Sukses=="Y"){
                    tampilpesan(Pesan,"success");

                    var linkgambar = $("#linkgambar").val();
                    var idgambar   = $("#idgambar").val();
                    // alert(idgambar);
                    d = new Date();
                    $("#"+idgambar).attr("src", linkgambar +"?" + d.getTime());


                }else{
                    tampilpesan(Pesan,"warning");
                }
              

            }
        })

    })



   var rotation = 0;
   $("#rright").click(function() {
    rotation = (rotation -90) % 360;
    $("#pic-view").css({'transform': 'rotate('+rotation+'deg)'});
    
    if(rotation != 0){
        $("#pic-view").css({'width': '400px'});
    }else{
        $("#pic-view").css({'width': '400px'});
    }

    $('#rotation').val(rotation);
});

// if(controller=="Penjualanbyadmin"){
//     var statusadddetail = $("#statusadddetail").val();
//     alert(statusadddetail);
//     if(statusadddetail == "Y"){
//         $("#idpelanggan").attr("disabled",true);
//         $("#idsales_asdivisi").attr("disabled",true);
//     }
// }

// $(function(){
//     $('#pic-view').imageZoom();
//   });


    function updateCheckMenu(check_uncheck, kelas) {
        $("." + kelas).each(function (index) {
            $(this).prop("checked", check_uncheck);
        });
    }

    if (controller == "Penjualanbarangjasa") {
        var status = $("#status").val();
        if (status != "O") {
            disableTransaksiJasa();
        }
    }

    $(document).on("click", "#GoCek", function (e) {
        var nik = $("#nikpenta").val();

        e.preventDefault();
        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/Inputpenta/cektempid",
            type: "post",
            success: function (msg) {
                $.LoadingOverlay("hide");
                var temp_id = msg.temp_id;
                var linkadd = base_url + scope + "/Inputpenta/explore/" + temp_id + "/" + nik;
                window.location.href = linkadd;

            }
        })

    })


    // //mulai dinamis tabel

    // var ielink   = base_url+"/hq/Dinamistabel/ieDinamisTabel";
    // var savelink = base_url+"/hq/Dinamistabel/saveM7";
    // var hapuslink = base_url+"/hq/Dinamistabel/hpsM7";

    // $(document).on('click', '.adddinamis', function (e) {
    //     e.stopPropagation();
    //     e.stopImmediatePropagation();
    //     e.preventDefault();
    //     var idparent = $(this).data('idparent');
    //     var temp_idtabel = $(this).data('temp_idtabel');
    //     ieDinamisTabel('add','',idparent,temp_idtabel);
    // });

    // $(document).on('click', '.editdinamis', function (e) {
    //     e.stopPropagation();
    //     e.stopImmediatePropagation();
    //     e.preventDefault();
    //     var idparent     = $(this).data('idparent');
    //     var id           = $(this).data('id');
    //     var temp_idtabel = '';
    //     ieDinamisTabel('edit',id,idparent,temp_idtabel);
    // });

    // function ieDinamisTabel(action,id,idparent,temp_idtabel) {
    //     $.LoadingOverlay('show');
    //     var temp_id = $('#temp_id').val();
    //     $.ajax({
    //         url: ielink,
    //         cache: false,
    //         type: 'post',
    //         data: { action: action, id: id, temp_id: temp_id ,idparent:idparent,temp_idtabel:temp_idtabel},
    //         success: function (msg) {

    //             $.LoadingOverlay('hide');
    //             $('#'+body).html(msg);

    //             $('#'+modal).modal({
    //                 backdrop: 'static',
    //                 keyboard: false // to prevent closing with Esc button (if you want this too)
    //             });
    //         }
    //     });

    //     return false;
    // }



    // $(document).on('submit', '#dinamistabel', function (e) {
    //     e.preventDefault();
    //     e.stopImmediatePropagation();
    //     // $('#' + btnSubmitID).attr('disabled', true);
    //     var datanya = $('#dinamistabel').serialize();
    //     console.log(datanya);
    //     $.LoadingOverlay('show');
    //     $.ajax({
    //         type: 'POST',
    //         url: savelink ,
    //         data: datanya,
    //         success: function (msg) {
    //             console.log(msg);
    //             var Sukses = msg.Sukses;
    //             var Pesan = msg.Pesan;
    //             var idtabel = msg.idtabel;
    //             var vartabel = msg.vartabel;
    //             $.LoadingOverlay('hide');

    //             if (Sukses == 'Y') {

    //                 $('#'+modal).modal('hide');
    //                 $("#"+idtabel).ajax.reload(null, false);
    //                 // $("#"+idTabel).DataTable().ajax.reload(null, false);
    //                 // $vartabel.ajax.reload(null, false);


    //             } else {
    //                 // $('#' + btnSubmitID).attr('disabled', false);

    //                 tampilpesan(Pesan,'warning');
    //             }
    //         }
    //     });
    //     return false;
    // });

    // $(document).on('click', '.hapusdinamis', function (e) {
    //     var id = $(this).data('id');
    //     var idparent = $(this).data('idparent');
    //     e.preventDefault();
    //     e.stopImmediatePropagation();

    //     swal({
    //         title: 'Anda Yakin?',
    //         text: 'Hapus Data ?!',
    //         icon: 'warning',
    //         buttons: true,
    //         dangerMode: true
    //     }).then(willDelete => {
    //         if (willDelete) {
    //             $.LoadingOverlay('show');
    //             $.ajax({
    //                 type: 'POST',
    //                 url: hapuslink,
    //                 cache: false,
    //                 data: { id: id,idparent:idparent },
    //                 success: function (msg) {
    //                     var Sukses = msg.Sukses;
    //                     var Pesan = msg.Pesan;
    //                     var idtabel = msg.idtabel;

    //                     $.LoadingOverlay('hide');
    //                     if (Sukses === 'Y') {

    //                         $("#"+idtabel).DataTable().ajax.reload(null, false);
    //                     } else if (Sukses === 'T') {

    //                         swal(Pesan, {
    //                             icon: 'warning'
    //                         });
    //                     }
    //                 }
    //             })
    //         } else {
    //             swal('Data Anda Aman');
    //         }
    //     });
    // });

    // //selesai dinamis tabel




    //get notifikasi info
    //jmlnotifikasi

    //
    //untuk checkbox 

    $(".checkbox-menu").on("change", "input[type='checkbox']", function () {
        $(this).closest("li").toggleClass("active", this.checked);
    });

    $(document).on('click', '.allow-focus', function (e) {
        e.stopPropagation();
    });

    $("#reloadHalaman").on("click",function(e){
        window.location.reload();
    })

   


    function getScripts(scripts, callback) {
        //	callback = (typeof callback != 'undefined') ? callback : {};
        var progress = 0;
        scripts.forEach(function (script) {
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



    function disableOnLoad(disablemaster) {
        var transaksi = disablemaster.transaksi;
        if (transaksi == "Pemesanan" || transaksi == "Penjualanbyadmin") {
            var content = disablemaster.content;
            $.each(content, function (index, value) {
                var data = value;
                var id = data.id;
                var enable = data.enable;
                if (enable == "T") {
                    $("#" + id).attr("disabled", true);
                } else {
                    console.log("masuk sini gess");
                    $("#" + id).removeAttr("disabled");
                    $("#" + id).attr("disabled", false);
                }
                console.log("idnya " + id + ", enablenya " + enable);

            });
        }
    }

    $(document).on("click", ".cetakpreview", function () {
        var temp_id = $(this).data("temp_id");
        var link = base_url + "" + scope + "/" + controller + "/cetakpreview/" + temp_id;


        $.LoadingOverlay("show");
        $("#myModalLabel").html("Cetak");
        $("#MyModalBody").html(
            '<iframe src="' +
            link +
            '" frameborder="no" width="100%" height="500"></iframe>'
        );
        $("#dialog-popup").modal("show");
        $.LoadingOverlay("hide");
    });

    $(document).on("click", ".cetaknota", function () {
        var temp_id = $(this).data("temp_id");
        var link = base_url + "" + scope + "/" + controller + "/cetaknota/" + temp_id;


        $.LoadingOverlay("show");
        $("#myModalLabel").html("Cetak");
        $("#MyModalBody").html(
            '<iframe src="' +
            link +
            '" frameborder="no" width="100%" height="500"></iframe>'
        );
        $("#dialog-popup").modal("show");
        $.LoadingOverlay("hide");
    });

    $(document).on("click", "#cetakhps", function () {
        var idproyek = $("#idproyek").val();
        // alert(idproyek);
        var link = base_url + "" + scope + "/" + controller + "/cetakhps/" + idproyek;

        $.LoadingOverlay("show");
        $("#myModalLabel").html("Cetak");
        $("#MyModalBody").html(
            '<iframe src="' +
            link +
            '" frameborder="no" width="100%" height="500"></iframe>'
        );
        $("#dialog-popup").modal("show");
        $.LoadingOverlay("hide");
    });

    $(document).on("click", "#cetakdata", function () {
        var link = base_url + "" + scope + "/" + controller + "/cetakdata/alone";

        $.LoadingOverlay("show");
        $("#myModalLabel").html("Cetak");
        $("#MyModalBody").html(
            '<iframe src="' +
            link +
            '" frameborder="no" width="100%" height="500"></iframe>'
        );
        $("#dialog-popup").modal("show");
        $.LoadingOverlay("hide");
    });

    $(document).on("click", ".cetakbenih", function () {
        var id = $(this).data("id");
        var temp_idcetak = $(this).data("temp_idcetak");
        var link = base_url + "" + scope + "/" + controller + "/cetakbenih/" + id + "/" + temp_idcetak;


        $.LoadingOverlay("show");
        $("#myModalLabel").html("Cetak");
        $("#MyModalBody").html(
            '<iframe src="' +
            link +
            '" frameborder="no" width="100%" height="500"></iframe>'
        );
        $("#dialog-popup").modal("show");
        $.LoadingOverlay("hide");
    });

    $(document).on("click", "#previewdata", function () {
        // alert("masuk sini");
        var temp_id = $(this).data("temp_id");
        var link = base_url + "" + scope + "/" + controller + "/cetakpreview/" + temp_id;
        var linkcek = base_url + "" + scope + "/" + controller + "/cekstatus/" + temp_id;


        $.ajax({
            url: linkcek,
            type: "POST",
            success: function (msg) {
                console.log(msg);
                // var data = JSON.parse(msg);
                var status = msg.status;
                console.log(status);
                if (status == "" || status == "null") {
                    tampilpesan("Silakan Simpan Dulu, Kemudian Preview Data", "warning");

                } else {
                    var link = base_url + "" + scope + "/" + controller + "/cetakpreview/" + temp_id;

                    $.LoadingOverlay("show");
                    $("#myModalLabel").html("Cetak");
                    $("#MyModalBody").html(
                        '<iframe src="' +
                        link +
                        '" frameborder="no" width="100%" height="500"></iframe>'
                    );
                    $("#dialog-popup").modal("show");
                    $.LoadingOverlay("hide");

                }
            }
        })

    });

    $(document).on("click", ".cetaksj", function () {
        var temp_id = $(this).data("temp_id");
        var link = base_url + "" + scope + "/" + controller + "/cetaksj/" + temp_id;

        $.LoadingOverlay("show");
        $("#myModalLabel").html("Cetak");
        $("#MyModalBody").html(
            '<iframe src="' +
            link +
            '" frameborder="no" width="100%" height="500"></iframe>'
        );
        $("#dialog-popup").modal("show");
        $.LoadingOverlay("hide");
    });




    $(document).on("submit", "#formaksesmenu", function (e) {
        e.preventDefault();
        var datanya = $("#formaksesmenu").serialize();
        console.log(datanya);
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/saveAkses",
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                showloading("hide");

                if (Sukses == "Y") {
                    $("#" + modal).modal("hide");

                } else {
                    $.LoadingOverlay("hide");
                    swal("Gagal", Pesan, "warning");
                }
            }
        });

        return false;

    });



    $(document).on("submit", "#formaksesmenuscope", function (e) {
        e.preventDefault();
        var datanya = $("#formaksesmenuscope").serialize();
        console.log(datanya);
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/saveAksesScope",
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                showloading("hide");

                if (Sukses == "Y") {
                    $("#" + modal).modal("hide");

                } else {
                    $.LoadingOverlay("hide");
                    swal("Gagal", Pesan, "warning");
                }
            }
        });

        return false;

    });

    $(document).on("submit", "#formSetHJual", function (e) {
        e.preventDefault();
        var datanya = $("#formSetHJual").serialize();
        console.log(datanya);
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/savehargajual",
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                showloading("hide");

                if (Sukses == "Y") {
                    $("#" + modal).modal("hide");
                    $("#" + idTabel).DataTable().ajax.reload(null, false);
                } else {
                    $.LoadingOverlay("hide");
                    swal("Gagal", Pesan, "warning");
                }
            }
        });

        return false;

    });

    $(document).on("submit", "#formSetLimit", function (e) {
        e.preventDefault();
        var datanya = $("#formSetLimit").serialize();
        console.log(datanya);
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/savelimit",
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                showloading("hide");

                if (Sukses == "Y") {
                    $("#" + modal).modal("hide");
                    $("#" + idTabel).DataTable().ajax.reload(null, false);
                } else {
                    $.LoadingOverlay("hide");
                    swal("Gagal", Pesan, "warning");
                }
            }
        });

        return false;

    });

    $(document).on("submit", "#formSetHSatuan", function (e) {
        e.preventDefault();
        var datanya = $("#formSetHSatuan").serialize();
        console.log(datanya);
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/savesatuanjual",
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                showloading("hide");

                if (Sukses == "Y") {
                    $("#" + modal).modal("hide");
                    $("#" + idTabel).DataTable().ajax.reload(null, false);
                } else {
                    $.LoadingOverlay("hide");
                    swal("Gagal", Pesan, "warning");
                }
            }
        });

        return false;

    });

    $(document).on("submit", "#formRasioSatuan", function (e) {
        e.preventDefault();
        var datanya = $("#formRasioSatuan").serialize();
        console.log(datanya);
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/savesatuanjual",
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                showloading("hide");

                if (Sukses == "Y") {
                    $("#" + modal).modal("hide");
                    $("#" + idTabel).DataTable().ajax.reload(null, false);
                } else {
                    $.LoadingOverlay("hide");
                    swal("Gagal", Pesan, "warning");
                }
            }
        });

        return false;

    });

    $(document).on("click", "#backupdata", function (e) {
        var form = $("#formcinta");
        $("<input />")
            .attr("type", "hidden")
            .attr("name", "ony")
            .attr("value", "jos")
            .appendTo(form);


        form.attr("action", base_url + "" + scope + "/" + controller + "/backupdata");
        form.attr("method", "POST");
        form.submit();
    });

    $('.summernote').summernote({
        placeholder: '',
        height: 300,
        callbacks: {
            onImageUpload: function (image) {
                uploadImage(image[0]);
            },
            onMediaDelete: function (target) {
                deleteImage(target[0].src);
            }
        }
    });

    var printer

    // $('#open').click(() => {
    //   var key  = $('#nourut').val()
    //   var port = $('#nisn').val()

    //   // Initial printer with key and port from form input
    //   printer = new Recta(key, port)
    //   // Opening printer
    //   printer.open().then(() => {
    //   	// Show print button, it's hidden by default
    //     $('#print').show()
    //   }).catch((e) => {
    //   	// Show Error if get an Error
    //     $('#error').text(e)
    //   })
    // })

    // $('#print').click(() => {
    //   printer.align('center')
    //     .text('Hello World !!')
    //     .bold(true)
    //     .text('This is bold text')
    //     .bold(false)
    //     .underline(true)
    //     .text('This is underline text')
    //     .underline(false)
    //     .barcode('UPC-A', '123456789012')
    //     .cut()
    //     .print()
    // })

    if (ytthermal === "Y") {
        console.log("masuk thermal")
        var key = $('#nourut').val()
        var port = $('#nisn').val()

        console.log(key);
        console.log(port);

        printer = new Recta(key, port)
        printer.open().then(() => {
            // Show print button, it's hidden by default
            $("#cetakthermal").removeClass("btn-danger").addClass("btn-success");
            $("#cetakthermal").html("<i class='fa fa-print'></i> THERMAL <i class='fa fa-check'></i>");
            console.log("open")
        }).catch((e) => {
            // Show Error if get an Error
            $("#cetakthermal").removeClass("btn-success").addClass("btn-danger");
            $("#cetakthermal").html("<i class='fa fa-print'></i> THERMAL <i class='fa fa-times'></i>");
            console.log("error")
        })

    }


    function cetakThermal(temp_id) {
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/cetakthermal",
            cache: false,
            data: { temp_id: temp_id },
            success: function (msg) {
                console.log(msg);
                showloading("hide");
                var databukti = msg.databukti;
                var datadetail = msg.datadetail;


                var namatoko = databukti.namatoko;
                var alamat = databukti.alamat;
                var notelp = databukti.notelp;
                var pembeli = databukti.pembeli;
                var nofaktur = databukti.nofaktur;
                var tglinvoice = databukti.tglinvoice;
                var grandtotal = databukti.grandtotal;
                var service_charge = databukti.service_charge;
                var grandakhir = databukti.grandakhir;
                var ytpajak = databukti.ytpajak;
                var pajak = databukti.pajak;
                var dpp = databukti.dpp;
                var potonganpenjualan = databukti.potonganpenjualan;
                var ongkoskirim = databukti.ongkoskirim;
                var adaservice_charge = databukti.adaservice_charge;
                var adaongkir = databukti.adaongkir;
                var adapotongan = databukti.adapotongan;
                var usercetak = databukti.usercetak;
                var tglcetak = databukti.tglcetak;
                var inputbayar = databukti.inputbayar;
                var kembalian = databukti.kembalian;
                var jammasuk = databukti.jammasuk;
                var jamkeluar = databukti.jamkeluar;
                var totaljasaorang = databukti.totaljasaorang;
                var company_id = databukti.company_id;

                //feed -> jarak baris sperti Ln
                //font('A') -> besar, font('B') -> kecil


                printer
                    .align('left')
                    .font("B")
                    .underline(false)
                    .bold(true)
                    .text(namatoko)
                    .bold(false)
                    .text(alamat)
                    .text('Telp ' + notelp)
                    .text('Pembeli    : ' + pembeli)
                    .text('No Faktur  : ' + nofaktur)
                    .text('Tgl Faktur : ' + tglinvoice)

                if (company_id == "BLESSCAFE") {
                    printer
                        .text('Masuk      : ' + jammasuk)
                        .text('Keluar     : ' + jamkeluar)
                }
                printer
                    .text('------------------------------------------')
                    .text('NAMA            QTY    HARGA         TOTAL')
                    .text('------------------------------------------')

                for (let i = 0; i < datadetail.length; i++) {

                    printer.text(datadetail[i]["baris"])

                }

                printer
                    .text('------------------------------------------')
                    .text(grandtotal)

                if (adapotongan == "Y") {
                    printer
                        .text(potonganpenjualan)
                        .text(dpp)
                }

                if (ytpajak == "Y") {
                    printer
                        .text(pajak)
                }

                if (adaongkir == "Y") {
                    printer
                        .text(ongkoskirim)
                }

                if (adaservice_charge == "Y") {
                    printer
                        .align("left")
                        .text(service_charge)
                }

                if (company_id == "BLESSCAFE") {
                    printer
                        .align("left")
                        .text(totaljasaorang)
                }

                printer
                    .bold(true)
                    .text(grandakhir)
                    .bold(false)
                    .text('------------------------------------------')
                    .text('Dibayar   :  ' + inputbayar)
                    .text('Kembalian :  ' + kembalian)
                    .text('------------------------------------------')
                    .align("center")
                    .text("*** Terima Kasih Atas Kunjungan Anda ***")
                    .align("left")
                    .text('------------------------------------------')
                    .text('Tgl Cetak :  ' + tglcetak)
                    .text('Kasir     :  ' + usercetak)

                printer
                    .cut()
                    .print()

            }
        });

    }
    $(document).on("click", "#cetakthermal", function (e) {

        var temp_id = $(this).data("temp_id");

        cetakThermal(temp_id);

    }) //ini akhirnya

    function TampilTotal(data) {
        console.log(data);
        // alert("FUCK!!");
    
        // alert("masuk");

        var transaksi = data.transaksi;
        // alert(transaksi);
        //  alert(transaksi);
        if (transaksi == "storepesanbaru") {

            $("#sumtotal").html("<b>" + data.total + "</b>");
            $("#sumpajak").html("<b>" + data.pajak + "</b>");
            $("#sumgrandtotal").html("<b>" + data.grandtotal + "</b>");
            $("#sumgrandakhir").html("<b>" + data.grandakhir + "</b>");

        } else if (transaksi == "Produk") {
// alert("ada disini");
            $("#sumgrandakhir").html("<b>" + data.grandakhir + "</b>");
        } else if (transaksi == "barangjasa") {

            $("#nominaltotal").html(data.grandakhir);
            $("#idterbilang").html(data.terbilang);
            $("#total").val(data.total);
            $("#totaljasaorang").val(data.totaljasaorang);
            $("#status").val(data.status);
            $("#grandtotal").val(data.dpp);
            $("#pajak").val(data.pajak);
            $("#grandakhir").val(data.grandakhir);
            $("#service_charge").val(data.service_charge);
            $("#kembalian").val(data.kembalian);
            $("#plat").val(data.plat);
            $("#handphone").val(data.handphone);
            $("#typeharga").val(data.typeharga);

            $("#idserieskendaraan").val(data.idserieskendaraan);
            $("#idserieskendaraan").trigger("change");



            /*

             "plat" => $plat,
              "idserieskendaraan" => $idserieskendaraan,
              "handphone" => $handphone,
              "typeharga" => $typeharga,

            */

            //nopol
            //typemotor
            //hp
            //typeharga



        } else if (transaksi == "Penjualan") {
            //  alert("im here");

            $("#sumtotal").html("<b>" + data.total + "</b>");
            $("#sumdpp").html("<b>" + data.grandtotal + "</b>");
            $("#sumpajak").html("<b>" + data.pajak + "</b>");
            //  alert(data.grandakhir);
            $("#sumgrandakhir").html("<b>" + data.grandakhir + "</b>");

        } else if (transaksi == "Pembelian" || transaksi =="PembelianProduk" || transaksi =="Penjualanproduk") {
            //  alert("im here");

            $("#sumtotal").html("<b>" + data.total + "</b>");
            $("#sumdpp").html("<b>" + data.grandtotal + "</b>");
            $("#sumpajak").html("<b>" + data.pajak + "</b>");
            //  alert(data.grandakhir);
            $("#sumgrandakhir").html("<b>" + data.grandakhir + "</b>");

        } else if (transaksi == "Jualkonsumen") {
            //  alert("im here");

            $("#sumtotal").html("<b>" + data.total + "</b>");
            $("#sumdpp").html("<b>" + data.grandtotal + "</b>");
            $("#sumpajak").html("<b>" + data.pajak + "</b>");
            //  alert(data.grandakhir);
            $("#sumgrandakhir").html("<b>" + data.grandakhir + "</b>");

            $("#sumqtykirim").html("<b>" + data.qtykirim + "</b>");
            $("#sumtotalpanen").html("<b>" + data.totalpanen + "</b>");
            $("#sumqtyterima").html("<b>" + data.qtyterima + "</b>");

        } else if (transaksi == "kaskeluar") {

            $("#sumgrandtotal").html("<b>" + data.grandtotal + "</b>");

        } else if (transaksi == "jurnalmemo") {

            $("#idsumdebet").html("<b>" + data.totaldebet + "</b>");
            $("#idsumkredit").html("<b>" + data.totalkredit + "</b>");

        } else if (transaksi == "setorkas") {
            $("#kaspenjualan").val(data.grandtotal);
        }

    }

    $(document).on("click", ".hapusdetail", function (e) {
        var id = $(this).data("id");
        var item = $(this).data("item");
        var status = $("#status").val();
        var temp_id = $(this).data("temp_id");

        e.preventDefault();
        e.stopImmediatePropagation();
        if (status == "O") {
            swal({
                title: "Anda Yakin?",
                text: "Hapus " + item + " ?!",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    hapusdatadetail(id, temp_id);
                } else {
                    swal("Data Anda Aman");
                }
            });

        } else {
            tampilpesan("Status Bukan O", "warning");
        }

    });

    $(document).on("click", "#keluarpenta", function (e) {
        var temp_id = $(this).data("temp_id");

        e.preventDefault();
        e.stopImmediatePropagation();
        if (status == "O") {
            swal({
                title: "Anda Yakin?",
                text: "Hapus " + item + " ?!",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    hapusdatadetail(id, temp_id);
                } else {
                    swal("Data Anda Aman");
                }
            });

        } else {
            tampilpesan("Status Bukan O", "warning");
        }

    });

    $(document).on("click", ".hapusdetailbarangjasa", function (e) {
        var id = $(this).data("id");
        var item = $(this).data("item");
        var status = $("#status").val();
        var temp_id = $(this).data("temp_id");

        e.preventDefault();
        e.stopImmediatePropagation();
        if (status == "O") {
            swal({
                title: "Anda Yakin?",
                text: "Hapus " + item + " ?!",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    hapusdatadetailbarangjasa(id, temp_id);
                } else {
                    swal("Data Anda Aman");
                }
            });

        } else {
            tampilpesan("Status Bukan O", "warning");
        }

    });
    $(document).on("click", ".hapuspaket", function (e) {
        var id = $(this).data("idpaket");
        var item = $(this).data("item");
        var status = $("#status").val();
        var temp_id = $(this).data("temp_id");

        e.preventDefault();
        e.stopImmediatePropagation();
        if (status == "O") {
            swal({
                title: "Anda Yakin?",
                text: "Hapus Paket " + item + " ?!",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    hapuspaket(id, temp_id);
                } else {
                    swal("Data Anda Aman");
                }
            });

        } else {
            tampilpesan("Status Bukan O", "warning");
        }

    });

    $(document).on("click", ".copygroup", function (e) {
        var id = $(this).data("id");
        var item = $(this).data("item");
        var status = $("#status").val();
        var temp_id = $(this).data("temp_id");

        e.preventDefault();
        e.stopImmediatePropagation();
        if (status == "O") {
            swal({
                title: "Anda Yakin?",
                text: "Copy  ?!",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    copygroup(id, temp_id);
                } else {
                    swal("Data Anda Aman");
                }
            });

        } else {
            tampilpesan("Status Bukan O", "warning");
        }

    });

    $(document).on("click", ".copygroupsub", function (e) {
        var id = $(this).data("id");
        var item = $(this).data("item");
        var status = $("#status").val();
        var temp_id = $(this).data("temp_id");

        e.preventDefault();
        e.stopImmediatePropagation();
        if (status == "O") {
            swal({
                title: "Anda Yakin?",
                text: "Copy Column ?!",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    copygroupsub(id, temp_id);
                } else {
                    swal("Data Anda Aman");
                }
            });

        } else {
            tampilpesan("Status Bukan O", "warning");
        }

    });


    $(document).on("click", ".hapusdetailsub", function (e) {
        var id = $(this).data("id");
        var item = $(this).data("item");
        var status = $("#status").val();
        var temp_id = $(this).data("temp_id");

        e.preventDefault();
        e.stopImmediatePropagation();
        if (status == "O") {
            swal({
                title: "Anda Yakin?",
                text: "Hapus " + item + " ?!",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    hapusdatadetailsub(id, temp_id);
                } else {
                    swal("Data Anda Aman");
                }
            });

        } else {
            tampilpesan("Status Bukan O", "warning");
        }

    });
    $(document).on("click", ".hapusdetailsub2", function (e) {
        var id = $(this).data("id");
        var item = $(this).data("item");
        var status = $("#status").val();
        var temp_id = $(this).data("temp_id");
        var idjenisphoto = $(this).data("idjenisphoto");

        e.preventDefault();
        e.stopImmediatePropagation();
        if (status == "O") {
            swal({
                title: "Anda Yakin?",
                text: "Hapus " + item + " ?!",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    hapusdatadetailsub2(id, temp_id,idjenisphoto);
                } else {
                    swal("Data Anda Aman");
                }
            });

        } else {
            tampilpesan("Status Bukan O", "warning");
        }

    });

    function copygroup(id, temp_id) {
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/copygroup",
            cache: false,
            data: { id: id, temp_id: temp_id },
            success: function (msg) {
                showloading("hide");
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses === "Y") {
                    var data = msg.data;


                    $("#" + idTabelDet)
                        .DataTable()
                        .ajax.reload(function () {
                        });

                } else if (Sukses == "T") {
                    swal(Pesan, {
                        icon: "warning"
                    });
                }
            }
        });
    }

    function copygroupsub(id, temp_id) {
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/copygroupsub",
            cache: false,
            data: { id: id, temp_id: temp_id },
            success: function (msg) {
                showloading("hide");
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses === "Y") {
                    var data = msg.data;


                    $("#" + idTabelDet)
                        .DataTable()
                        .ajax.reload(function () {
                        });

                } else if (Sukses == "T") {
                    swal(Pesan, {
                        icon: "warning"
                    });
                }
            }
        });
    }

    function inputulangretur(temp_id) {
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/inputulangretur",
            cache: false,
            data: { temp_id: temp_id },
            success: function (msg) {
                var temp_idnew = msg.temp_idnew;
                window.location.href = base_url + "" + scope + "/" + controller + "/explore/" + temp_idnew;
            }
        });
    }

    function hapusdatadetail(id, temp_id) {
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/hapusdetail",
            cache: false,
            data: { id: id, temp_id: temp_id },
            success: function (msg) {
                showloading("hide");
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses === "Y") {
                    var data = msg.data;
                    TampilTotal(data);
                    var disablemaster = msg.disablemaster;
                    disableOnLoad(disablemaster);

                    $("#" + idTabelDet)
                        .DataTable()
                        .ajax.reload(function () {
                        });

                } else if (Sukses == "T") {
                    swal(Pesan, {
                        icon: "warning"
                    });
                }
            }
        });
    }

    function hapusdatadetailbarangjasa(id, temp_id) {
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/hapusdatadetailbarangjasa",
            cache: false,
            data: { id: id, temp_id: temp_id },
            success: function (msg) {
                showloading("hide");
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses === "Y") {
                    var data = msg.data;
                    TampilTotal(data);
                    var disablemaster = msg.disablemaster;
                    disableOnLoad(disablemaster);

                    $("#" + idTabelDet)
                        .DataTable()
                        .ajax.reload(function () {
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
                        });

                } else if (Sukses == "T") {
                    swal(Pesan, {
                        icon: "warning"
                    });
                }
            }
        });
    }
    function hapuspaket(id, temp_id) {
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/hapuspaket",
            cache: false,
            data: { id: id, temp_id: temp_id },
            success: function (msg) {
                showloading("hide");
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses === "Y") {
                    var data = msg.data;
                    TampilTotal(data);
                    var disablemaster = msg.disablemaster;
                    disableOnLoad(disablemaster);

                    $("#" + idTabelDet)
                        .DataTable()
                        .ajax.reload(function () {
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
                        });

                } else if (Sukses == "T") {
                    swal(Pesan, {
                        icon: "warning"
                    });
                }
            }
        });
    }

    function hapusdatadetailsub2(id, temp_id,idjenisphoto) {
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/hapusdetailsub2",
            cache: false,
            data: { id: id, temp_id: temp_id },
            success: function (msg) {
                showloading("hide");
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses === "Y") {
                    var data = msg.data;
                    TampilTotal(data);
                    var disablemaster = msg.disablemaster;
                    disableOnLoad(disablemaster);

                    var idTabelSub = "tabelsubdetail_"+idjenisphoto;

                    $("#" + idTabelSub)
                        .DataTable()
                        .ajax.reload(function () {
                        });

                } else if (Sukses == "T") {
                    swal(Pesan, {
                        icon: "warning"
                    });
                }
            }
        });
    }
    function hapusdatadetailsub(id, temp_id) {
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/hapusdetailsub",
            cache: false,
            data: { id: id, temp_id: temp_id },
            success: function (msg) {
                showloading("hide");
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses === "Y") {
                    var data = msg.data;
                    TampilTotal(data);
                    var disablemaster = msg.disablemaster;
                    disableOnLoad(disablemaster);

                    $("#" + idTabelDet)
                        .DataTable()
                        .ajax.reload(function () {
                        });

                } else if (Sukses == "T") {
                    swal(Pesan, {
                        icon: "warning"
                    });
                }
            }
        });
    }
    function hapusdatadetailsub(id, temp_id) {
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/hapusdetailsub",
            cache: false,
            data: { id: id, temp_id: temp_id },
            success: function (msg) {
                showloading("hide");
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses === "Y") {
                    var data = msg.data;
                    TampilTotal(data);
                    var disablemaster = msg.disablemaster;
                    disableOnLoad(disablemaster);

                    $("#" + idTabelDet)
                        .DataTable()
                        .ajax.reload(function () {
                        });

                } else if (Sukses == "T") {
                    swal(Pesan, {
                        icon: "warning"
                    });
                }
            }
        });
    }

    $(document).on("click", ".godetailsuplier", function (e) {
        var scope = $(this).data("scope");
        var id = $(this).data("id");
        var idmenu = $(this).data("idmenu");
        var cfd = $(this).data("cfd");

        $.ajax({
            url: base_url + "Auth/setMenu",
            type: "POST",
            data: { idmenu: idmenu, cfd: cfd, action: "add" },
            success: function (msg) {
                //  location.href = href;
                location.href = base_url + scope + "/Detailsuplier/detb/" + id;
            }
        });

    });


    $(document).on("click", ".godetailbarang", function (e) {
        var scope = $(this).data("scope");
        var id = $(this).data("id");
        var idmenu = $(this).data("idmenu");
        var cfd = $(this).data("cfd");

        $.ajax({
            url: base_url + "Auth/setMenu",
            type: "POST",
            data: { idmenu: idmenu, cfd: cfd, action: "add" },
            success: function (msg) {
                //  location.href = href;
                location.href = base_url + scope + "/Detailbarang/detb/" + id;
            }
        });

    });

    $(document).on("change", "#ytpajak", function (e) {
        if (controller == "Penjualanbarangjasa") {
            alert("yes");

        } else {
            var checked = "";
            var status = $("#status").val();
            var potongan = 0;
            var ongkoskirim = 0;

            if (controller == "Pembelian") {
                potongan = $("#potonganpembelian").val();

            } else if (controller == "Penjualan") {
                // alert("dipenjualan");
                potongan = $("#potonganpenjualan").val();
                ongkoskirim = $("#ongkoskirim").val();
            }

            if (status == "") {
                if (this.checked != true) {
                    checked = "T";
                } else {
                    checked = "Y";
                }

            } else if (status == "O") {
                if (this.checked != true) {
                    checked = "T";
                } else {
                    checked = "Y";
                }

                var temp_id = $("#temp_id").val();
                showloading("show");
                $.ajax({
                    type: "POST",
                    url: base_url + "" + scope + "/" + controller + "/ytpajak",
                    data: { temp_id: temp_id, ytpajak: checked, potongan: potongan, ongkoskirim: ongkoskirim },
                    success: function (msg) {
                        showloading("hide");
                        var data = msg.data;
                        TampilTotal(data);

                    }
                })

            } else {
                tampilpesan("Status Bukan O", "warning");
                if (this.checked != true) {
                    $(this).attr("checked", true);
                } else {
                    $(this).attr("checked", false);
                }
            }

        }


    })

    var statusubah = "on";

    $(document).on("change", ".ubahbarang", function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        var idM7 = $(this).data("id");
        var action = "edit";
        var temp_id = $("#temp_id").val();
        var jenisitem = $(this).data("jenisitem");
        var ytpaket = $(this).data("ytpaket");
        var idpaket = $(this).data("idpaket");
        var iddetailpaket = $(this).data("iddetailpaket");
        var idbarang = $(this).val();
        var idbarangsebelum = $(this).data("idbarang");
        var no = $(this).data("no");
        var qty = $("#satuan_" + no).val();
        var element = $(this);
        var bedabarcode = "manual";
        var kodebarcode = "";


        if (statusubah == "on") {
            showloading("show");
            $.ajax({
                type: "POST",
                url: base_url + "" + scope + "/" + controller + "/savedetail",
                data: { bedabarcode: bedabarcode, kodebarcode: kodebarcode, idM7: idM7, action: action, temp_id: temp_id, jenisitem: jenisitem, idbarang: idbarang, qty: qty, ytpaket: ytpaket, idpaket: idpaket, iddetailpaket: iddetailpaket },
                success: function (msg) {
                    var Sukses = msg.Sukses;
                    var Pesan = msg.Pesan;

                    if (Sukses == "Y") {
                        showloading("hide");
                        statusubah = "on";
                        var data = msg.data;
                        TampilTotal(data);
                        var disablemaster = msg.disablemaster;
                        disableOnLoad(disablemaster);

                        $("#" + idTabelDet)
                            .DataTable()
                            .ajax.reload(function () {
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
                            });

                        $("#" + modal).modal("hide");
                    } else {
                        console.log("disdisanaini");
                        $("#" + btnsubmit_detail).attr("disabled", false);
                        $.LoadingOverlay("hide");
                        swal("Gagal", Pesan, "warning");
                        $(element).val(idbarangsebelum);
                        statusubah = "off";
                        $(element).trigger("change");

                    }
                }
            });
        } else {
            statusubah = "on";
        }


        return false;
    });

    $(document).on("change", ".ubahbarangpaket", function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        var idM7 = $(this).data("id");
        var action = "edit";
        var temp_id = $("#temp_id").val();
        var jenisitem = $(this).data("jenisitem");
        var ytpaket = $(this).data("ytpaket");
        var idpaket = $(this).data("idpaket");
        var iddetailpaket = $(this).data("iddetailpaket");
        // alert("ini iddetailpaket "+iddetailpaket);

        var idkategori = $(this).data("idkategori");
        var idtype = $(this).data("idtype");
        var ytopsional = $(this).data("ytopsional");
        var harga = $(this).data("harga");

        var idbarang = $(this).val();
        var idbarangsebelum = $(this).data("idbarang");
        var no = $(this).data("no");
        var qty = $(this).data("qty");//$("#satuan_"+no).val();

        /*
         $idkategori    = $data["idkategori"];
        $idtype        = $data["idtype"];
        $ytopsional    = $data["ytopsional"];
        $qty           = $data["qty"];
        $harga         = $data["harga"];
        $action        = $data["action"];

        */
        var element = $(this);

        var send = {
            action: action,
            temp_id: temp_id,
            jenisitem: jenisitem,
            ytpaket: ytpaket,
            idpaket: idpaket,
            iddetailpaket: iddetailpaket,
            idkategori: idkategori,
            idtype: idtype,
            ytopsional: ytopsional,
            harga: harga,
            idbarang: idbarang,
            qty: qty,
            idM7: idM7,
        };

        // console.log(send);


        if (statusubah == "on") {
            showloading("show");
            $.ajax({
                type: "POST",
                url: base_url + "" + scope + "/" + controller + "/savedetailpaket",
                data: send,
                success: function (msg) {
                    var Sukses = msg.Sukses;
                    var Pesan = msg.Pesan;

                    if (Sukses == "Y") {
                        showloading("hide");
                        statusubah = "on";
                        var data = msg.data;
                        TampilTotal(data);
                        var disablemaster = msg.disablemaster;
                        disableOnLoad(disablemaster);

                        $("#" + idTabelDet)
                            .DataTable()
                            .ajax.reload(function () {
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
                            });

                        $("#" + modal).modal("hide");
                    } else {
                        console.log("disdisanaini");
                        $("#" + btnsubmit_detail).attr("disabled", false);
                        $.LoadingOverlay("hide");
                        swal("Gagal", Pesan, "warning");
                        $(element).val(idbarangsebelum);
                        statusubah = "off";
                        $(element).trigger("change");

                    }
                }
            });
        } else {
            statusubah = "on";
        }


        return false;
    });

    var jmlinput = 1;

    var statusubahqty = "on";
    $(document).on("change", ".ubahqty", function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();

        var idM7 = $(this).data("id");
        var action = "edit";
        var temp_id = $("#temp_id").val();
        var jenisitem = $(this).data("jenisitem");
        var ytpaket = $(this).data("ytpaket");
        var idpaket = $(this).data("idpaket");
        var iddetailpaket = $(this).data("iddetailpaket");
        var kodebarcode = $(this).data("kodebarcode");

        var no = $(this).data("no");

        var foridbr = "barang_" + no;
        // alert("idnya "+foridbr);
        var idbarang = $("#barang_" + no).val();
        // alert("ini idbarang "+idbarang);
        var namabarang = $("#barang_" + no).text();
        // alert(namabarang);


        var qty = $(this).val();
        var pjqty = qty.length;
        var bedabarcode = "manual";
        if (pjqty >= 10) {
            if (qty == kodebarcode) {
                var qtybefore = $(this).data("qty");
                qty = qtybefore + 1;
                kodebarcode = globalkodebarcode;
                bedabarcode = "tidak";
            } else {
                kodebarcode = qty;
                qty = 1;
                action = "add";
                idbarang = "";
                bedabarcode = "ya";
            }
        }

        var qtysebelum = $(this).data("qty");
        // var idbarang  = $(this).val();
        // var idbarangsebelum = $(this).data("idbarang");


        var element = $(this);

        if (statusubahqty == "on") {
            showloading("show");
            $.ajax({
                type: "POST",
                url: base_url + "" + scope + "/" + controller + "/savedetail",
                data: { bedabarcode: bedabarcode, kodebarcode: kodebarcode, idM7: idM7, action: action, temp_id: temp_id, jenisitem: jenisitem, idbarang: idbarang, qty: qty, ytpaket: ytpaket, idpaket: idpaket, iddetailpaket: iddetailpaket },
                success: function (msg) {
                    var Sukses = msg.Sukses;
                    var Pesan = msg.Pesan;
                    var nourut = msg.nourut;

                    if (Sukses == "Y") {
                        showloading("hide");
                        statusubahqty = "on";
                        var data = msg.data;
                        TampilTotal(data);
                        var disablemaster = msg.disablemaster;
                        disableOnLoad(disablemaster);

                        $("#" + idTabelDet)
                            .DataTable()
                            .ajax.reload(function () {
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

                                $("#satuan_" + nourut).select2("open");

                            });

                        $("#" + modal).modal("hide");
                    } else {
                        console.log("disdisanaini");
                        $("#" + btnsubmit_detail).attr("disabled", false);
                        $.LoadingOverlay("hide");
                        swal("Gagal", Pesan, "warning");
                        $(element).val(qtysebelum);
                        statusubahqty = "off";
                        $(element).trigger("change");
                        statusubahqty = "on";

                    }
                }
            });
        } else {
            statusubah = "on";
        }


        return false;
    });

    $(document).on("keypress", "#inputqr", function (e) {
        var kode = e.charCode;
        var status = $("#status").val();
        fromqrcode = true;
        if (kode == 13 && status == "O") {
            e.preventDefault();
            e.stopImmediatePropagation();
            $("#" + btnsubmit_detail).attr("disabled", true);
            var idM7 = "";
            var action = "add";
            var idparent = "";
            var tabelsimpan = "";
            var jenisitem = "barang";
            var idbarang = "";
            var ytpaket = "T";
            var kodebarcode = $(this).val();
            globalkodebarcode = kodebarcode;
            var qty = "1";
            var temp_id = $("#temp_id").val();
            bedabarcode = "ya";

            $(this).val("");

            var datanya = {
                bedabarcode: bedabarcode,
                idM7: idM7,
                action: action,
                idparent: idparent,
                tabelsimpan: tabelsimpan,
                jenisitem: jenisitem,
                idbarang: idbarang,
                kodebarcode: kodebarcode,
                temp_id: temp_id,
                ytpaket: ytpaket,
                qty: qty
            };

            console.log(datanya);
            showloading("show");
            $.ajax({
                type: "POST",
                url: base_url + "" + scope + "/" + controller + "/savedetail",
                data: datanya,
                success: function (msg) {
                    var Sukses = msg.Sukses;
                    var Pesan = msg.Pesan;
                    var nourut = msg.nourut;

                    if (Sukses == "Y") {
                        showloading("hide");
                        var data = msg.data;
                        TampilTotal(data);
                        var disablemaster = msg.disablemaster;
                        disableOnLoad(disablemaster);

                        $("#" + idTabelDet)
                            .DataTable()
                            .ajax.reload(function () {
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

                                $("#satuan_" + nourut).select2("open");
                                $("#inputqr").focus();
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

        }
    })



    $(document).on("submit", "#" + form_detail, function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        $("#" + btnsubmit_detail).attr("disabled", true);
        var datanya = $("#formM7det").serialize();
        console.log(datanya);
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/savedetail",
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                if (Sukses == "Y") {
                    showloading("hide");
                    if (controller == "Buatsketsa") {
                        $.ajax({
                            type: "POST",
                            url: base_url + "" + scope + "/" + controller + "/loaddesain",
                            data: datanya,
                            success: function (msg) {
                                $("#isidesain").html(msg);
                            }

                        })



                    } else {
                        var data = msg.data;
                        TampilTotal(data);
                        var disablemaster = msg.disablemaster;
                        disableOnLoad(disablemaster);

                        $("#" + idTabelDet)
                            .DataTable()
                            .ajax.reload(function () {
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
                            });

                        // confirmtambah();

                    }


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

    $(document).on("submit", "#savesubdetail", function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        $("#" + btnsubmit_detail).attr("disabled", true);
        var datanya = $("#savesubdetail").serialize();
        console.log(datanya);
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/savesubdetail",
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                if (Sukses == "Y") {
                    showloading("hide");
                    var data = msg.data;
                    $("#" + idTabelDet)
                        .DataTable()
                        .ajax.reload(function () {

                        });
                    // confirmtambah();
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

    $(document).on("submit", "#saveSub", function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        $("#" + btnSubmitID).attr("disabled", true);
        var datanya = $("#saveSub").serialize();
        var idjenisphoto = $("#idjenisphoto").val();

        var tabelsub = "tabelsubdetail_"+idjenisphoto;
        console.log(datanya);
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/saveSub",
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                if (Sukses == "Y") {
                    showloading("hide");
                    var data = msg.data;
                    $("#" + tabelsub)
                        .DataTable()
                        .ajax.reload(function () {

                        });
                    // confirmtambah();
                    $("#" + modal).modal("hide");
                } else {
                    $("#" + btnSubmitID).attr("disabled", false);
                    $.LoadingOverlay("hide");
                    swal("Gagal", Pesan, "warning");
                }
            }
        });
        return false;
    });

    $(document).on("submit", "#iedetailform", function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        $("#" + btnsubmit_detail).attr("disabled", true);
        var datanya = $("#iedetailform").serialize();
        console.log(datanya);
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/savedetailsub",
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                if (Sukses == "Y") {
                    showloading("hide");
                    var data = msg.data;


                    $("#" + idTabelDet)
                        .DataTable()
                        .ajax.reload(function () {
                        });
                    $("#" + modal).modal("hide");
                    //load page


                } else {
                    $("#" + btnsubmit_detail).attr("disabled", false);
                    $.LoadingOverlay("hide");
                    swal("Gagal", Pesan, "warning");
                }
            }
        });

        return false;
    });

    $(document).on("submit", "#iedetailformcroppie", function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        $("#" + btnsubmit_detail).attr("disabled", true);
        var datanya = $("#iedetailformcroppie").serialize();
        console.log(datanya);
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/savedetailsubcroppie",
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                if (Sukses == "Y") {
                    showloading("hide");
                    var data = msg.data;


                    $("#" + idTabelDet)
                        .DataTable()
                        .ajax.reload(function () {
                        });
                    $("#" + modal).modal("hide");
                    //load page


                } else {
                    $("#" + btnsubmit_detail).attr("disabled", false);
                    $.LoadingOverlay("hide");
                    swal("Gagal", Pesan, "warning");
                }
            }
        });

        return false;
    });
    $(document).on("submit", "#ielinkform", function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        $("#" + btnsubmit_detail).attr("disabled", true);
        var datanya = $("#ielinkform").serialize();
        console.log(datanya);
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/savedetaillinkform",
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                if (Sukses == "Y") {
                    showloading("hide");
                    var data = msg.data;


                    $("#" + idTabelDet)
                        .DataTable()
                        .ajax.reload(function () {
                        });
                    $("#" + modal).modal("hide");
                    //load page


                } else {
                    $("#" + btnsubmit_detail).attr("disabled", false);
                    $.LoadingOverlay("hide");
                    swal("Gagal", Pesan, "warning");
                }
            }
        });

        return false;
    });

    function confirmtambah() {
        swal({
            title: "Konfirmasi?",
            text: "Input Lagi ?",
            icon: "info",
            buttons: true,
            dangerMode: true
        }).then(willDelete => {
            if (willDelete) {
                iEAddDetail("add", "");
            }
        });
    }

    $(document).on("submit", "#formdisableaksesbb", function (e) {
        e.preventDefault();
        var datanya = $("#formdisableaksesbb").serialize();
        console.log(datanya);
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/saveDisAksesBB",
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                showloading("hide");

                if (Sukses == "Y") {
                    $("#" + modal).modal("hide");

                } else {
                    $.LoadingOverlay("hide");
                    swal("Gagal", Pesan, "warning");
                }
            }
        });

        return false;

    });

    $(document).on("click", ".aksesbb", function (e) {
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

    $(document).on("click", ".setlimitstok", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        showloading("show");
        //$("#mainpanel").hide(); //.animate({ width: "toggle" }, 350);
        var id = $(this).data("id");
        //console.log(id);
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/setlimitstok",
            cache: false,
            type: "post",
            data: { id: id },
            success: function (msg) {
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

    $(document).on("click", ".sethargajual", function (e) {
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
            success: function (msg) {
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

    $(document).on("click", ".setsatuanjual", function (e) {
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
            success: function (msg) {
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

    $(document).on("click", ".rasiosatuan", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        showloading("show");
        //$("#mainpanel").hide(); //.animate({ width: "toggle" }, 350);
        var id = $(this).data("id");
        //console.log(id);
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/rasiosatuan",
            cache: false,
            type: "post",
            data: { id: id },
            success: function (msg) {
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

    $(document).on("click", ".aksesmenu", function (e) {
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
            data: { id: id, akses: akses },
            success: function (msg) {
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

    $(document).on("click", ".aksesmenuscope", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        showloading("show");
        //$("#mainpanel").hide(); //.animate({ width: "toggle" }, 350);
        var id = $(this).data("id");
        var akses = $(this).data("akses");
        //console.log(id);
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/aksesmenuscope",
            cache: false,
            type: "post",
            data: { id: id, akses: akses },
            success: function (msg) {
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

    $(document).on("submit", "#formCheckIn", function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        $("#" + btnSubmitID).attr("disabled", true);
        var datanya = $("#formCheckIn").serialize();
  
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/saveCheckIn",
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                var Notif_id = msg.Notif_id;
                showloading("hide");
                console.log(msg);

                if (Sukses == "Y") {
                    tampilpesan(Pesan, "success");
                    setInterval(function () {
                        window.location.reload();
                    }, 200);
                } else {
                    tampilpesan(Pesan, "warning");
                }
            }
        });

        return false;

    });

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
                    TampilTotal(data);
                    var disablemaster = msg.disablemaster;
                        disableOnLoad(disablemaster);
                    
                  
                    $("#" + idTabelDet)
                        .DataTable()
                        .ajax.reload(function(){
                        });
                    $("#" + modal).modal("hide");
    
                    var data = msg.data;
                    console.log(data);
                    var grandakhir = data.grandakhir;
                    $("#sumgrandakhir").text(grandakhir);
    
    
                } else {
                    $("#" + btnsubmit_detail).attr("disabled", false);
                    $.LoadingOverlay("hide");
                    swal("Gagal", Pesan, "warning");
                }
            }
        });
    
    })
    

    $(document).on("submit", "#formCheckOut", function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        $("#" + btnSubmitID).attr("disabled", true);
        var datanya = $("#formCheckOut").serialize();
  
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/saveCheckOut",
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                var Notif_id = msg.Notif_id;
                showloading("hide");
                console.log(msg);

                if (Sukses == "Y") {
                    tampilpesan(Pesan, "success");
                    // setInterval(function () {
                    //     window.location.reload();
                    // }, 200);
                } else {
                    tampilpesan(Pesan, "warning");
                }
            }
        });

        return false;

    });


    $(document).on("submit", "#" + id_form, function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        $("#" + btnSubmitID).attr("disabled", true);
        var datanya = $("#" + id_form).serialize();
        // alert(controller);
        if (controller == "Sendmessage" || controller == "sendmessage") {
            var number = $("#nama").val();
            var message = $("#pesan").val();

            var data = {};
            data.number = number;
            data.message = message;
            showloading("show");
            $.ajax({
                type: "POST",
                contentType: 'application/json; charset=UTF-8',
                dataType: "json",
                url: "http://localhost:8000/send-message",
                data: JSON.stringify(data),
                success: function (msg) {
                    showloading("hide");
                    console.log('success');
                    console.log(JSON.stringify(msg));


                }
            });
        } else {
            sendsubmit(datanya, "simpan");

        }

        return false;

    });

    $(document).on("submit", "#" + id_form + "_parent", function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        $("#" + btnSubmitID).attr("disabled", true);
        var datanya = $("#" + id_form + "_parent").serialize();
        // alert(controller);
        sendsubmitparent(datanya, "simpan");

        return false;

    });

    function sendsubmitparent(datanya, mode) {
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/" + con_save + "_parent",
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                if (Sukses == "Y") {
                    showloading("hide");
                    window.location.reload();
                } else {
                    $("#" + btnSubmitID).attr("disabled", false);
                    showloading("hide");
                    tampilpesan(Pesan, "warning");
                }
            }
        });
        return false;
    }

    var modeinputperusahaan = "";

    $(document).on("click", ".formperusahaan", function (e) {
        var mode = $(this).data("mode");
        modeinputperusahaan = mode;
    })

    $(document).on("submit", "#" + id_formwizard, function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        $("#" + btnSubmitID).attr("disabled", true);
        var datanya = $("#" + id_formwizard).serialize();
        sendsubmitWizard(datanya, modeinputperusahaan);

    });

    $(document).on("submit", "#id_formM8", function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        $("#" + btnSubmitID).attr("disabled", true);
        var datanya = $("#id_formM8").serialize();
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/saveM8",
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
                    tampilpesan(Pesan, "warning");
                }
            }
        });
        return false;

    });

    function sendsubmitWizard(datanya, mode) {
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/" + con_saveWizard + "/" + mode,
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                if (Sukses == "Y") {
                    showloading("hide");
                    tampilpesan("Terima Kasih, Data Berhasil Disimpan", "success");

                    if (controller == "Formaktiga") {
                        //kirim email

                        var temp_id = $("#temp_id").val();
                        cetakPdfDanKirimEmail(temp_id);
                        //simpan pdf dulu -> pakai ajax 
                        //selesai kirim email

                    }
                    $("#" + btnSubmitID).attr("disabled", false);

                } else {
                    $("#" + btnSubmitID).attr("disabled", false);
                    showloading("hide");
                    tampilpesan(Pesan, "warning");
                }
            }
        });
        return false;
    }

    function cetakPdfDanKirimEmail(temp_id) {

        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/savepdf/" + temp_id,
            success: function (msg) {
                KirimEmailKePetugas(temp_id);
            }

        })

    }

    $(document).on("click","#klikuploadbuatform",function(e){
        document.getElementById("uploadbuatform").click();
    })

    $(document).on("change","#uploadbuatform",function(e){
        showloading("show");
        var ext = $('#uploadbuatform').val().split('.').pop().toLowerCase();
        var size = this.files[0].size;
        var ukuran = Number(size);
        if (ukuran > 20000000) {
            swal('Gagal', 'Max File Size adalah 20Mb', 'warning');
            showloading("hide");
        } else if ($.inArray(ext, ['json']) == -1) {
            sweetAlert({
                title: 'Warning!',
                text: 'Bukan File JSON',
                type: 'warning'
            });
            showloading("hide");
        } else {

            var file_data = e.target.files[0];//$('#uploadexcel').attr('files')[0];
            var form_data = new FormData();
            form_data.append('file', file_data);

            $.ajax({
                url: base_url  +"/Tools/uploadbuatform",
                dataType: 'text', // what to expect back from the PHP script, if anything
                cache: false,
                contentType: false,
                processData: false,
                data: form_data,
                type: 'post',
                success: function(msg) {
                    showloading("hide");
                    $("#uploadbuatform").val("");
                    console.log("masuk");
                    console.log(msg);

                    var msg2 = JSON.parse(msg);
                    console.log(msg2);

                    var Sukses = msg2.Sukses;
                    var Pesan = msg2.Pesan;

                  //  alert(controller);

                    if(controller=="hpsdata"){
                        var totalHPS = msg2.totalHPS;
                        var ppnHPS = msg2.ppnHPS;
                        var grandtotalHPS = msg2.grandtotalHPS;
                        //:    3.133.370
                        $("#totalHPS").val(":    "+totalHPS);
                        $("#ppnHPS").val(":    "+ppnHPS);
                        $("#grandtotalHPS").val(":    "+grandtotalHPS);
                    }else if(controller=="detailpekerjaan" || controller=="Detailpekerjaan"){
                        // alert(controller);
                        if(Sukses=="Y"){
                            // window.location.reload();
                        }
                       
                    }

                   
                  
                    sweetAlert({
                        title: 'Informasi',
                        text: Pesan,
                        type: Sukses == "Y" ? 'success' : "warning"
                    });

                        $("#" + idTabel)
                            .DataTable()
                            .ajax.reload(function(){
                            });
                   
                }
            });
        }
    });

    function sendsubmit(datanya, mode) {
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/" + con_save,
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

                    $("#" + btnSubmitID).attr("disabled", false);

                    if (controller == "hpsdata") {
                        var totalHPS = msg.totalHPS;
                        var ppnHPS = msg.ppnHPS;
                        var grandtotalHPS = msg.grandtotalHPS;
                        //:    3.133.370
                        $("#totalHPS").val(":    " + totalHPS);
                        $("#ppnHPS").val(":    " + ppnHPS);
                        $("#grandtotalHPS").val(":    " + grandtotalHPS);
                    } else if (controller == "Detailpekerjaan" || controller == "Survey" || controller == "survey") {
                        window.location.reload();
                    } else if (controller == "Inputsurvey" || controller == "inputsurvey") {
                        tampilpesan("Berhasil, Terima Kasih Telah Melakukan Input Survey", "success");
                    } else if (controller == "Newpassword"){
                        tampilpesan(Pesan,"success");
                        setInterval(function () {
                            window.location.href = base_url + "hq/Home";
                        }, 300);

                    }


                } else {
                    showloading("hide");

                    if (controller == "Inputsurvey" || controller == "inputsurvey") {
                        tampilpesan(Pesan, "warning");
                        var idelement = msg.id;
                        var target = $("#elemen_" + idelement);




                        // var elmnt = document.getElementById(target);
                        // elmnt.scrollIntoView();

                        var headerHeight = 50;
                        $('html, body').animate({
                            scrollTop: target.offset().top - 170
                        }, 500);

                    } else {
                        $("#" + btnSubmitID).attr("disabled", false);
                        tampilpesan(Pesan, "warning");


                    }

                }
            }
        });
        return false;
    }

    $(document).on("change", "#updatephoto", function (e) {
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
            var file_data = $('#updatephoto').prop('files')[0];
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
                success: function (msg) {
                    console.log(msg);
                    d = new Date();
                    var kopet = JSON.parse(msg);
                    var ukuran = kopet.ukuran;
                    var namafile = kopet.nama;
                    $("#gbprofil").attr("src", base_url + "assets/images/lampiran/" + namafile +
                        "?" + d.getTime());
                    $("#photo").val(namafile);
                }
            });
        }
    });

    $(".datetanggal").datepicker({
        todayHighlight: true,
        autoclose: true,
        orientation: "bottom",
        format: "dd/mm/yyyy"
    });

    $(".time").datetimepicker({
        pickDate: false,
        minuteStep: 15,
        pickerPosition: 'bottom-right',
        // showMeridian: true,
        startView: 1,
        maxView: 1,
        autoclose: true,
        use24hours: true,
        // orientation : "bottom",
        format: 'hh:ii',
    });

    $(".datetimepicker").find('thead th').remove();
    $(".datetimepicker").find('thead').append($('<th class="switch">').text('Pick Time'));
    $('.switch').css('width', '190px');

    $(".month").datepicker({
        todayHighlight: true,
        autoclose: true,
        format: "yyyy-mm",
        viewMode: "months",
        minViewMode: "months",
        orientation: "bottom",
    });

    // $(".month").datepicker().datepicker("setDate", new Date());

    $(".tahun").datepicker({
        todayHighlight: true,
        autoclose: true,
        format: "yyyy",
        viewMode: "years",
        minViewMode: "years",
        orientation: "bottom",
    });

    $(".tahun").datepicker().datepicker("setDate", new Date());

    $(document).on("click", "#simpan", function (e) {
        submitstatus = "simpan";
    });

    $(document).on("click", "#start", function (e) {
        submitstatus = "start";
    });

    $(document).on("click", "#kirimemailujicoba", function (e) {
        submitstatus = "kirimemailujicoba";
    });

    $(document).on("keypress", "#potonganpenjualan", function (e) {
        if (e.which == 13) {
            submitstatus = "simpan";
            $("#" + form_master).submit();
        }

    });

    if (controller == "Ambilpakan" || controller == "Ambilbibit") {

        $(document).on("change", "#idkolam", function (e) {
            submitstatus = "simpan";
            $("#" + form_master).submit();
        });

    }

    if (controller == "Pindahstok" || controller=="Pindahantaroutlet") {
        $(document).on("change", "#idoutlet", function (e) {
            submitstatus = "simpan";
            $("#" + form_master).submit();
        });
    }


    if (controller == "Ambilpakan" || controller == "Ambilbibit") {
        $(document).on("change", "#temp_idproduksi", function (e) {
            submitstatus = "simpan";
            $("#" + form_master).submit();

        });

    }


    $(document).on("keypress", "#inputbayar", function (e) {
        if (e.which == 13) {
            submitstatus = "simpan";
            $("#" + form_master).submit();
        }

    });
    $(document).on("change", "#idoutlet", function (e) {
        if(controller=="Kirimoutlet"){
            var status = $("#status").val();
            // alert(status);
            if (status == "O") {
                submitstatus = "simpan";
                $("#" + form_master).submit();
    
            } else if(status != "") {
                tampilpesan("Status Bukan O", "warning");
            }
    

        }
       

    });

    $(document).on("click", "#label_id_ytpajak_2", function (e) {
        submitstatus = "simpan";
        $("#" + form_master).submit();

    });

    $(document).on("click", "#label_id_ytpajak_1", function (e) {
        submitstatus = "simpan";
        $("#" + form_master).submit();

    });

    $(document).on("click", "#label_id_idbayar_1", function (e) {
        submitstatus = "simpan";
        $("#" + form_master).submit();

    });

    $(document).on("click", "#label_id_idbayar_2", function (e) {
        submitstatus = "simpan";
        $("#" + form_master).submit();

    });

    $(document).on("click", "#label_id_idbayar_3", function (e) {
        submitstatus = "simpan";
        $("#" + form_master).submit();

    });

    $(document).on("keypress", "#potonganpembelian", function (e) {
        if (e.which == 13) {
            $("#simpan").click();
        }

    });

    $(document).on("keypress", "#ongkoskirim", function (e) {
        if (e.which == 13) {
            submitstatus = "simpan";
            $("#" + form_master).submit();
        }

    });

    $(document).on("keypress", "#ongkospotong", function (e) {
        if (e.which == 13) {
            submitstatus = "simpan";
            $("#" + form_master).submit();
        }

    });


    $(document).on("click", ".approve", function (e) {
        var id = $(this).data("id");
        var idpaket = $(this).data("idpaket");

        swal({
            title: "Approve Data?",
            text: "Pastikan Data sudah Betul, ?!",
            icon: "warning",
            buttons: true,
            dangerMode: false
        }).then(willDelete => {
            if (willDelete) {
                approverealisasi("approve", id, idpaket);
            } else {
                swal("Batal Posting", {
                    icon: "warning"
                });

            }
        });



    });

    $(document).on("click", ".notapprove", function (e) {
        var id = $(this).data("id");
        var idpaket = $(this).data("idpaket");


        swal({
            title: "Batal Approve Data?",
            text: "Pastikan Data sudah Betul, ?!",
            icon: "warning",
            buttons: true,
            dangerMode: false
        }).then(willDelete => {
            if (willDelete) {
                approverealisasi("notapprove", id, idpaket);
            } else {
                swal("Batal Posting", {
                    icon: "warning"
                });

            }
        });


    });

    function approverealisasi(approve, id, idpaket) {
        // e.preventDefault();
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/approverealisasi",
            data: { approve: approve, id: id, idpaket: idpaket },
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                showloading("hide");

                if (Sukses == "Y") {
                    $("#modalRealisasi").modal("hide");
                    $("#tabeldata").DataTable().ajax.reload(null, false);

                    /*
               $hasil["realfisik"] = str_replace(",",".",convMoneyCustom($realfisik,0)) ;
               $hasil["realkeuangan"] = str_replace(",",".",convMoneyCustom($realkeuangan,0));
               $hasil["persenkeuangan"] = str_replace(",",".",convMoneyCustom($persenkeuangan,0));
               $hasil["sisauang"] = str_replace(",",".",convMoneyCustom($sisauang,0));

               */
                    var datapaket = msg.datapaket;

                    var realfisik = ":    " + datapaket.realfisik;
                    var persenkeuangan = datapaket.persenkeuangan;
                    var realkeuangan = ":    " + datapaket.realkeuangan + " (" + persenkeuangan + "%)";

                    var sisauang = ":    " + datapaket.sisauang;

                    console.log(realfisik);
                    console.log(realkeuangan);
                    console.log(sisauang);

                    //:    $value
                    $("#valrealfisik").val(realfisik);
                    $("#valrealkeu").val(realkeuangan);
                    $("#valsisauang").val(sisauang);


                } else {
                    $.LoadingOverlay("hide");
                    swal("Gagal", Pesan, "warning");
                }
            }
        });

        return false;

    }


    $(document).on("click", "#posting", function (e) {
        submitstatus = "posting";
    });

    $(document).on("click", "#reload", function (e) {
        submitstatus = "reload";
    });

    $(document).on("click", "#kirimemail", function (e) {
        submitstatus = "kirimemail";
    });






    $(document).on("submit", "#" + form_master, function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        $("#" + btnsubmit_master).attr("disabled", true);
        var datanya = $("#" + form_master).serialize();
        // alert("here");
        if (submitstatus == "simpan") {
            if (controller == "Sendmessage" || controller == "sendmessage") {


            } else {
                gosimpan(datanya);
            }

        } else if (submitstatus == "start") {
            gostart(datanya);
        } else if (submitstatus == "posting") {
            goposting(datanya);
        } else if (submitstatus == "reload") {
            goreload(datanya);
        } else if (submitstatus == "kirimemail") {
            gokirimemail(datanya);
        } else if (submitstatus == "kirimemailujicoba") {
            gokirimemailujicoba(datanya);
        }

        return false;
    });



    $(document).on("click", "#approvedata", function (e) {
        var id = $(this).data("id");
        var temp_id = $("#temp_id").val();
        swal({
            title: "Approve",
            text: "Approve Data ",
            icon: "warning",
            buttons: true,
            dangerMode: true
        }).then(willDelete => {
            if (willDelete) {
                // kirimemailwithprogress($datanya,"posting");
                showloading("show");
                $.ajax({
                    type: "POST",
                    url: base_url + "" + scope + "/" + controller + "/ApproveDanKonfirmEmail",
                    data: { id: id, temp_id: temp_id },
                    success: function (msg) {
                        showloading("hide");

                        var Sukses = msg.Sukses;
                        var Pesan = msg.Pesan;

                        if (Sukses == "Y") {
                            tampilpesan("Pesan Dikirim, Cek Status", "success");
                        } else {
                            tampilpesan(Pesan, "warning");
                        }
                    }
                });

            } else {
                swal("Batal Posting", {
                    icon: "warning"
                });

            }
        })

    })

    function gokirimemailujicoba(datanya, mode) {
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/kirimemailujicoba",
            data: datanya,
            success: function (msg) {
                showloading("hide");

            }
        });
    }

    $(document).on("click", ".kirimemailulang", function (e) {
        var id = $(this).data("id");
        var temp_id = $("#temp_id").val();
        swal({
            title: "Kirim Email",
            text: "Kirim Ulang ",
            icon: "warning",
            buttons: true,
            dangerMode: true
        }).then(willDelete => {
            if (willDelete) {
                // kirimemailwithprogress($datanya,"posting");
                showloading("show");
                $.ajax({
                    type: "POST",
                    url: base_url + "" + scope + "/" + controller + "/kirimemailulang",
                    data: { id: id, temp_id: temp_id },
                    success: function (msg) {
                        showloading("hide");

                        var Sukses = msg.Sukses;
                        var Pesan = msg.Pesan;

                        if (Sukses == "Y") {

                            tampilpesan("Pesan Dikirim, Cek Status", "success");

                            $("#" + idTabelDet)
                                .DataTable()
                                .ajax.reload(function () {
                                });

                        } else {
                            tampilpesan(Pesan, "warning");
                        }


                    }
                });


            } else {
                swal("Batal Posting", {
                    icon: "warning"
                });

            }
        })

    })


    function gosimpan(datanya) {
        sendsubmittransaksi(datanya, "simpan");
    }
    function goreload(datanya) {
        sendsubmittransaksi(datanya, "reload");
    }

    function gokirimemail(datanya) {
        swal({
            title: "Kirim Email",
            text: "Pastikan Data sudah Betul, Data akan di emailkan ke perusahaan ?!",
            icon: "warning",
            buttons: true,
            dangerMode: true
        }).then(willDelete => {
            if (willDelete) {
                // kirimemailwithprogress(datanya,"posting");
                sendsubmittransaksi(datanya, "posting");

            } else {
                swal("Batal Posting", {
                    icon: "warning"
                });

            }
        });
    }

    $(document).on("click", "#ajukanhps", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        var idproyek = $("#idproyek").val();
        swal({
            title: "Ajukan HPS",
            text: "Pastikan Data sudah Betul, setelah Posting data tidak bisa diedit ?!",
            icon: "warning",
            buttons: true,
            dangerMode: false
        }).then(willDelete => {
            if (willDelete) {

                $.ajax({
                    type: "POST",
                    url: base_url + "" + scope + "/" + controller + "/ajukanhps",
                    data: { idproyek: idproyek },
                    success: function (msg) {
                        console.log(msg);
                        var Sukses = msg.Sukses;
                        var Pesan = msg.Pesan;

                        var linkadd = base_url + scope + "/Hpsdata";
                        window.location.href = linkadd;


                    }
                    // sendsubmittransaksi(datanya,"posting");

                });
            }
        })
    });

    $(document).on("click", "#approvehps", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        var idproyek = $("#idproyek").val();
        swal({
            title: "Approve HPS",
            text: "Pastikan Data sudah Betul, setelah Posting data tidak bisa diedit ?!",
            icon: "warning",
            buttons: true,
            dangerMode: false
        }).then(willDelete => {
            if (willDelete) {

                $.ajax({
                    type: "POST",
                    url: base_url + "" + scope + "/" + controller + "/approvehps",
                    data: { idproyek: idproyek },
                    success: function (msg) {
                        console.log(msg);
                        var Sukses = msg.Sukses;
                        var Pesan = msg.Pesan;

                        var linkadd = base_url + scope + "/Hpsdata";
                        window.location.href = linkadd;


                    }
                    // sendsubmittransaksi(datanya,"posting");

                });
            }
        })
    });

    function goposting(datanya) {
        swal({
            title: "Posting Data?",
            text: "Pastikan Data sudah Betul, setelah Posting data tidak bisa diedit ?!",
            icon: "warning",
            buttons: true,
            dangerMode: false
        }).then(willDelete => {
            if (willDelete) {
                sendsubmittransaksi(datanya, "posting");
            } else {
                swal("Batal Posting", {
                    icon: "warning"
                });

            }
        });
    }

    $(document).on("click","#postingSetorBank",function(e){
        
        swal({
            title: "Posting Data?",
            text: "Pastikan Data sudah Betul, setelah Posting data tidak bisa diedit ?!",
            icon: "warning",
            buttons: true,
            dangerMode: false
        }).then(willDelete => {
            if (willDelete) {
                var datanya = $("#" + id_form).serialize();
                submitSetorBank(datanya, "posting");
            } else {
                swal("Batal Posting", {
                    icon: "warning"
                });

            }
        });
    })

    function submitSetorBank(datanya, mode) {
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/" + save_master + "/" + mode,
            data: datanya,
            success: function (msg) {
                console.log(msg);
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                showloading("hide");
                if(Sukses=="Y"){
                    tampilpesan(Pesan, "success");
                    $("#modalM7").modal("hide");

                    $("#" + idTabel)
                    .DataTable()
                    .ajax.reload(function () {
                    });
                }else{
                    tampilpesan(Pesan, "warning");
                }
                
            }
        });
    }

    function gostart(datanya) {
        swal({
            title: "Start Produksi?",
            text: "Lanjut",
            icon: "warning",
            buttons: true,
            dangerMode: false
        }).then(willDelete => {
            if (willDelete) {
                sendsubmittransaksi(datanya, "start");
            } else {
                swal("Batal Posting", {
                    icon: "warning"
                });

            }
        });
    }

    function disableTransaksiJasa() {
        $("#inputqr").attr("disabled", true);
        $("#addcafe").attr("disabled", true);
        $("#addroom").attr("disabled", true);
        $("#addkitchen").attr("disabled", true);
        $("#addlc").attr("disabled", true);
        $("#addpaket").attr("disabled", true);
        $(".hapusdetailbarangjasa").attr("disabled", true);
        $(".hapuspaket").attr("disabled", true);
        $("#addinputpenjualan").attr("disabled", false);
        $("#addjualkeoutlet").attr("disabled", false);
        $("#returjual").attr("disabled", false);

        $("#idpelanggan").attr("disabled", true);
        $("#label_id_idbayar_1").attr("disabled", true);
        $("#label_id_idbayar_2").attr("disabled", true);
        $("#label_id_idbayar_3").attr("disabled", true);
        $("#idakun_edc").attr("disabled", true);
        $("#label_id_ytpajak_1").attr("disabled", true);
        $("#label_id_ytpajak_2").attr("disabled", true);
        $("#potonganpenjualan").attr("disabled", true);
        $("#ongkoskirim").attr("disabled", true);
        $("#inputqr").attr("disabled", true);
        $("#id_idbayar_1").attr("disabled", true);
        $("#id_idbayar_2").attr("disabled", true);
        $("#id_idbayar_3").attr("disabled", true);

        $('#label_id_ytpajak_1').click(function () {
            return !$(this).hasClass('disabled');
        });

        $("#id_ytpajak_1").attr("disabled", true);
        $("#id_ytpajak_2").attr("disabled", true);
        $("#potonganpenjualan").attr("disabled", true);
        $("#ongkoskirim").attr("disabled", true);
        $("#inputqr").attr("disabled", true);

        //returjualbarangjasa
        $("#returjualbarangjasa").attr("disabled", false);
        $("#returambilpakan").attr("disabled", false);

        $('.radiobutton').click(false);
    }

    var jmlemailyangdikirim = 0;

    function sendsubmittransaksi(datanya, mode) {
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/" + save_master + "/" + mode,
            data: datanya,
            success: function (msg) {
                console.log(msg);
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                showloading("hide");

                if (Sukses == "Y") {

                    if (controller == "Masteranggarantahunan" || controller == "masteranggarantahunan") {
                        window.location.reload();
                    }


                    if (controller == "Inputrental" && statuslogin != "oke") {
                        tampilpesan("Terima Telah Mengisi Form Rental Mobil AD Tour and Transport");
                        setTimeout(function () {
                            window.location.href = base_url + "Auth/order";
                        }, 3000);
                    }

                    if (controller == "Inputnomorundian" && statuslogin != "oke") {
                        tampilpesan("Terima Kasih telah melakukan pendaftaran Undian");
                        setTimeout(function () {
                            window.location.href = base_url + "Auth/order";
                        }, 3000);
                    }

                    if (controller == "Requestdata") {
                        $("#kirimemailujicoba").attr("disabled", false);
                    }

                    if (company_id == "NABA RENT CAR") {
                        window.location.reload();
                    }

                    var status = msg.Status;
                    if (mode == "simpan" || mode == "reload") {
                        var nobukti = msg.Nobukti;
                        var status = msg.Status;

                        $("#nobukti").val(nobukti);
                        $("#status").val(status);

                        $("#adddetail").attr("disabled", false);
                        $("#posting").attr("disabled", false);
                        $("#loaddetail").attr("disabled", false);
                        $("#kirimemail").attr("disabled", false);
                        var data = msg.data;
                        TampilTotal(data);

                        $("#" + idTabelDet)
                            .DataTable()
                            .ajax.reload(function () {
                            });

                    } else {
                        $("#adddetail").attr("disabled", true);
                        $("#simpan").attr("disabled", true);
                        $("#loaddetail").attr("disabled", true);
                        $("#posting").attr("disabled", true);
                        $(".editdetail").attr("disabled", true);
                        $(".hapusdetail").attr("disabled", true);
                        $("#hapusdetailcentang").attr("disabled", true);
                        if (controller == "Penjualanbarangjasa") {
                            var temp_id = msg.temp_id;
                            if (company_id == "BLESSCAFE") {
                                if (ytthermal === "Y") {
                                    cetakThermal(temp_id);
                                }
                            }

                        }

                        if (status == "I") {
                            $("#buttonstatus").removeClass("btn-danger").addClass("btn-warning");
                            if (controller == "Produksi") {
                                $("#buttonstatus").text("Proses Produksi");
                            } else {
                                $("#buttonstatus").text("Belum Lunas");
                            }

                        } else {
                            $("#buttonstatus").removeClass("btn-danger").addClass("btn-success");
                            $("#buttonstatus").text("Close");
                        }

                        disableTransaksiJasa();
                        $("#" + idTabelDet)
                            .DataTable()
                            .ajax.reload(function () {
                            });

                        var data = msg.data;

                        if (controller == "Requestdata") {
                            //lanjutkan kirim email 
                            jmlemailyangdikirim = data.jmlemailyangdikirim;
                            jmltotalperusahaan = data.jmltotalperusahaan;
                            var temp_id = msg.temp_id;
                            kirimemailwithprogress(jmlemailyangdikirim, jmltotalperusahaan, temp_id);
                        }

                        if (controller == "Requestupdatelembaga") {
                            //lanjutkan kirim email 
                            jmlemailyangdikirim = data.jmlemailyangdikirim;
                            jmltotalperusahaan = data.jmltotalperusahaan;
                            var temp_id = msg.temp_id;
                            kirimemailwithprogress(jmlemailyangdikirim, jmltotalperusahaan, temp_id);
                        }

                        if (controller == "Inputbelanja") {
                            $("#buttonstatus").removeClass("btn-danger").addClass("btn-success");
                            $("#buttonstatus").text("Close");
                        }
                        TampilTotal(data);
                        var ytretur = msg.ytretur;
                        var temp_id = msg.temp_id;
                        if (ytretur == "YPembelian") {
                            window.location.href = base_url + "" + scope + "/Pembelian/explore/" + temp_id;
                        } else if (ytretur == "YPenjualan") {
                            window.location.href = base_url + "" + scope + "/Penjualan/explore/" + temp_id;
                        }

                    }
                    $("#status").val(status);

                } else {
                    $("#" + btnsubmit_master).attr("disabled", false);

                    showloading("hide");
                    swal(Pesan, {
                        icon: "warning"
                    });

                }

                // if (Sukses == "Y") {
                // window.location.reload();

                //     var status = msg.Status;


                // } else {
                //     $("#" + btnsubmit_master).attr("disabled", false);

                //     showloading("hide");
                //     swal(Pesan, {
                //         icon: "warning"
                //     });

                // }
            }
        });
    }


    function modalProgress() {

        // alert("show bro");
        var tinggi = $(document).height() - 150;
        $("#judulprogress").text("Kirim Email Ke Petugas");
        $("#deskripsiprogress").text("Proses");
        $("#nomorproses").text("0");

        var selisih = tinggi / 2;

        // $("#modalprogress").css("margin-top",selisih+"px");
        $("#modalprogress").modal({
            backdrop: "static",
            keyboard: false // to prevent closing with Esc button (if you want this too)
        });

    }



    function kirimemailwithprogress(jmlemailyangdikirim, jmltotalperusahaan, temp_id) {
        //cek dl jumlah yang akan dikirim sebagai data acuan total
        //setelah itu lakukan insert
        modalProgress();
        ProsesKirimEmail(temp_id);

        // clear_timer = setInterval(function(){
        //     CekYangTerkirim(temp_id);""
        //     console.log("masuk cinnn");
        //   }, 1000);

    }

    function ProsesKirimEmail(temp_id) {
        if (!window.XMLHttpRequest) {
            alert("Your browser does not support the native XMLHttpRequest object.");
            return;
        } try {
            var xhr = new XMLHttpRequest();
            xhr.previous_text = '';
            //   var data = $("#createprojects").serialize();
            var formData = new FormData(document.getElementById("formkirim"));
            var i = -1;

            xhr.onerror = function () { alert("[XHR] Fatal Error."); };
            xhr.onreadystatechange = function () {
                try {
                    if (xhr.readyState == 4) {
                        $("#modalprogress").modal("hide");
                        tampilpesan("Email Terkirim", "success");
                        //   $("#infodata").html("<div id=\"progressbar\" class=\"progress-bar bg-purple progress-bar-striped progress-bar-animated\" style=\"width: 100%\">Complete..</div>");
                    }
                    else if (xhr.readyState > 2) {
                        var new_response = xhr.responseText.substring(xhr.previous_text.length).toString();
                        var hasil = new_response.split("|");
                        i++;
                        var response = hasil[i];
                        var result = JSON.parse(response);

                        console.log(new_response);

                        // msg = JSON.parse(new_response);

                        var jmlemailyangdikirim = result.jmlemailyangdikirim;
                        var sdhdikirim = result.sdhdikirim;
                        var sdgkirim_namaperusahaan = result.sdgkirim_namaperusahaan;
                        var sdgkirim_email = result.sdgkirim_email;

                        var judul = "Email Aktif " + jmlemailyangdikirim + " dari Jumlah Perusahaan " + jmltotalperusahaan;
                        $("#judulprogress").text(judul);

                        $("#judulprogress").text("Kirim Email");
                        $("#deskripsiprogress").text("Kirim Email ke Perusahaan " + sdgkirim_namaperusahaan + ", emailtujuan = " + sdgkirim_email);

                        var width = Math.round((sdhdikirim / jmlemailyangdikirim) * 100);
                        var rasio = "(" + sdhdikirim + "/" + jmlemailyangdikirim + ")";

                        $("#nomorproses").text(rasio + " " + width + "%");
                        $('#progressbarkirimemail').css('width', width + '%');

                    }
                }
                catch (e) {
                    console.log("[XHR STATECHANGE] Exception: " + e);
                }
            };
            xhr.open("POST", base_url + "" + scope + "/" + controller + "/ProsesKirimEmail/" + temp_id, true);
            xhr.send(formData);
        }
        catch (e) {
            alert("[XHR REQUEST] Exception: " + e);
        }


    }

    function KirimEmailKePetugas(temp_id) {
        modalProgress();
        if (!window.XMLHttpRequest) {
            alert("Your browser does not support the native XMLHttpRequest object.");
            return;
        } try {
            var xhr = new XMLHttpRequest();
            xhr.previous_text = '';
            //   var data = $("#createprojects").serialize();
            var formData = new FormData(document.getElementById("formkirim"));
            var i = -1;

            xhr.onerror = function () { alert("[XHR] Fatal Error."); };
            xhr.onreadystatechange = function () {
                try {
                    if (xhr.readyState == 4) {
                        $("#modalprogress").modal("hide");
                        tampilpesan("Email Terkirim", "success");
                        //   $("#infodata").html("<div id=\"progressbar\" class=\"progress-bar bg-purple progress-bar-striped progress-bar-animated\" style=\"width: 100%\">Complete..</div>");
                    }
                    else if (xhr.readyState > 2) {
                        var new_response = xhr.responseText.substring(xhr.previous_text.length).toString();
                        var hasil = new_response.split("|");
                        i++;
                        var response = hasil[i];
                        var result = JSON.parse(response);

                        console.log(new_response);

                        // msg = JSON.parse(new_response);

                        var jmlemailyangdikirim = result.jmlemailyangdikirim;
                        var sdhdikirim = result.sdhdikirim;
                        var sdgkirim_namaperusahaan = result.sdgkirim_namaperusahaan;
                        var sdgkirim_email = result.sdgkirim_email;


                        var judul = "Kirim Email Pemberitahuan ke Petugas";
                        $("#judulprogress").text(judul);

                        $("#judulprogress").text("Kirim Email");
                        $("#deskripsiprogress").text("Kirim Email ke Petugas " + sdgkirim_namaperusahaan + ", emailtujuan = " + sdgkirim_email);

                        var width = Math.round((sdhdikirim / jmlemailyangdikirim) * 100);
                        var rasio = "(" + sdhdikirim + "/" + jmlemailyangdikirim + ")";

                        $("#nomorproses").text(rasio + " " + width + "%");
                        $('#progressbarkirimemail').css('width', width + '%');

                    }
                }
                catch (e) {
                    console.log("[XHR STATECHANGE] Exception: " + e);
                }
            };
            xhr.open("POST", base_url + "" + scope + "/" + controller + "/ProsesKirimEmail/" + temp_id, true);
            xhr.send(formData);
        }
        catch (e) {
            alert("[XHR REQUEST] Exception: " + e);
        }


    }


    //end khusus untuk progress



    $(document).on("change", "#idakun_edc", function (e) {
        submitstatus = "simpan";
        $("#" + form_master).submit();
    });

    $('body').on('keydown', { keys: 'f2' }, event => {
        submitstatus = "simpan";
        $("#" + form_master).submit();
    });
    $('body').on('keydown', { keys: 'f4' }, event => {
        submitstatus = "posting";
        $("#" + form_master).submit();
    });

    var statusubahpelanggan = "on";

    if(controller == "Penjualanbarangjasa"){
        $(document).on("change", "#idpelanggan", function (e) {
            var idpelangganbaru = $(this).val();
            var temp_id = $("#temp_id").val();
            var status = $("#status").val();
    
            var elem = $(this);
            // alert("diichange statusubah "+statusubahpelanggan);
            if (statusubahpelanggan == "on") {
                if (status == "O") {
                    showloading("show");
                    $.ajax({
                        type: "POST",
                        url: base_url + "" + scope + "/" + controller + "/updateTypeHarga",
                        data: { idpelangganbaru: idpelangganbaru, temp_id: temp_id },
                        success: function (msg) {
                            console.log(msg);
                            var Sukses = msg.Sukses;
                            var Pesan = msg.Pesan;
                            var idpelangganlama = msg.idpelangganlama;
    
                            if (Sukses == "Y") {
    
                                showloading("hide");
                                statusubahpelanggan = "on";
                                var data = msg.data;
    
                                TampilTotal(data);
                                $("#" + idTabelDet)
                                    .DataTable()
                                    .ajax.reload(function () {
    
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
    
                                    });
    
                            } else {
                                // kembali ke sebelumnya 
                                $(elem).val(idpelangganlama);
                                statusubahpelanggan = "off";
                                $(elem).trigger("change");
    
                                showloading("hide");
                                swal(Pesan, {
                                    icon: "warning"
                                });
    
                            }
                        }
                    });
    
                } else {
                    tampilpesan("Status Bukan O", "warning");
                }
    
            }
    
    
        })

    }
  

    function iEAddDetailBarangJasa(action, id, ytpaket, idpaket, iddetailpaket, jenisitem) {
        //	$("#mainpanel").hide();//.animate({ width: "toggle" }, 350);
        showloading("show");
        var temp_id = $("#temp_id").val();

        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/iEAddDetailBarangJasa",
            cache: false,
            type: "post",
            data: { action: action, id: id, temp_id: temp_id, ytpaket: ytpaket, idpaket: idpaket, iddetailpaket: iddetailpaket, jenisitem: jenisitem },
            success: function (msg) {
                showloading("hide");
                $("#" + body).html(msg);

                $("#" + modal).modal({
                    backdrop: "static",
                    keyboard: false // to prevent closing with Esc button (if you want this too)
                });
            }
        });

    }


    $(document).on("click", ".editdetailbarangjasa", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        var id = $(this).data("id");
        var ytpaket = $(this).data("ytpaket");
        var idpaket = $(this).data("idpaket");
        var iddetailpaket = $(this).data("iddetailpaket");
        var jenisitem = $(this).data("jenisitem");
        iEAddDetailBarangJasa("edit", id, ytpaket, idpaket, iddetailpaket, jenisitem);
    });




    $(document).on("click", ".addDetailJual", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        showloading("show");
        var action = "add";
        var temp_id = $("#temp_id").val();
        fromqrcode = false;
        var ytpaket = $(this).data("ytpaket");
        var idpaket = $(this).data("idpaket");
        var iddetailpaket = $(this).data("iddetailpaket");
        var jenisitem = $(this).data("jenisitem");

        iEAddDetailBarangJasa("add", "", ytpaket, idpaket, iddetailpaket, jenisitem);

    });

    $(document).on("click", "#" + addbtn, function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        addM7();
    });

    $(document).on("click", "#addM7bawah", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        addM7();
    });

    $(document).on("click", "#gocheckin", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        checkin();
    });

    $(document).on("click", "#gocheckout", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        var namadealer = $("#namadealer").val();

        swal({
            title: "Info?",
            text: "Check Out Dari " + namadealer,
            icon: "warning",
            buttons: true,
            dangerMode: true
        }).then(willDelete => {
            if (willDelete) {
                checkout();
            } else {
                swal("Data Anda Aman");
            }
        });
    });
    $(document).on("click", "#backtoopsisurvey", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        // var namadealer = $("#namadealer").val();

        swal({
            title: "Kembali Ke Halaman Survey?",
            text: "Lakukan Simpan Dahulu atau data input akan Hilang, Abaikan jika Sudah Simpan ",
            icon: "warning",
            buttons: true,
            dangerMode: true
        }).then(willDelete => {
            if (willDelete) {
                window.location.href = base_url + "hq/Survey";
            } else {
                // swal("Data Anda Aman");
            }
        });
    });

    $(document).on("click", "#kembaliundersimpan", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        // var namadealer = $("#namadealer").val();

        window.location.href = base_url + "hq/Survey";
    });

    function checkout() {
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/checkout",
            cache: false,
            type: "post",
            data: {},
            success: function (msg) {
                window.location.reload();
            }
        });

    }

    $(document).on("click", ".goinputsurvey", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        var temp_id = $(this).data("temp_id");
        var temp_idcheckin = $(this).data("temp_idcheckin");
        var link = base_url + "hq/Inputsurvey/input/" + temp_id + "/" + temp_idcheckin;
        window.location.href = link;
    });

    function checkin() {
        showloading("show");
        var temp_id = $("#temp_id").val();
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/checkin",
            cache: false,
            type: "post",
            data: { action: "add", id: "", temp_id: temp_id },
            success: function (msg) {
                getScripts(script_arr, function () {
                    // do something...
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

    $(document).on("change", "#iddealer", function (e) {
        var iddealer = $(this).val();
        $.LoadingOverlay("show");
        $.ajax({
            url: base_url + 'hq/Survey/getInfoDealer',
            type: "POST",
            data: { iddealer: iddealer },
            success: function (msg) {
                $.LoadingOverlay("hide");
                var hasil = msg.hasil;
                $("#jenisdealer").text(hasil.jenisdealer);
                $("#alamatdealer").text(hasil.alamatdealer);
                $("#kodedealer").text(hasil.kodedealer);
                $("#checkindate").text(hasil.checkindate);



            }

        })
    })




    $(document).on("click", "#addM8", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        addM8();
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

    $(document).on("click", "#addPekerjaan", function (e) {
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
            data: { action: "add", id: id, temp_id: temp_id, level: 2, idspk: 0, idtahapan: 0, iditempekerjaan: 0 },
            success: function (msg) {

                getScripts(script_arr, function () {
                    // do something...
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

    $(document).on("click", ".addTambahanPekerjaan", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();

        var id = $(this).data("id");

        var idspk = $(this).data("idspk");
        var idtahapan = $(this).data("idtahapan");
        var iditempekerjaan = $(this).data("iditempekerjaan");
        var level = $(this).data("level");

        IEPekerjaan("add", id, level, idspk, idtahapan, iditempekerjaan);
    });

    $(document).on("click", ".editPekerjaan", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();

        var id = $(this).data("id");

        var idspk = $(this).data("idspk");
        var idtahapan = $(this).data("idtahapan");
        var iditempekerjaan = $(this).data("iditempekerjaan");
        var level = $(this).data("level");

        IEPekerjaan("edit", id, level, idspk, idtahapan, iditempekerjaan);
    });


    function IEPekerjaan(action, id, level, idspk, idtahapan, iditempekerjaan) {
        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/" + control2,
            cache: false,
            type: "post",
            data: { action: action, id: id, level: level, idspk: idspk, idtahapan: idtahapan, iditempekerjaan: iditempekerjaan },
            success: function (msg) {

                getScripts(script_arr, function () {
                    // do something...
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

    $(document).on("click", ".edtM8", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        showloading("show");
        var temp_id = $("#temp_id").val();
        var id = $(this).data("id");
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/ieM8",
            cache: false,
            type: "post",
            data: { action: "edit", id: id, temp_id: temp_id },
            success: function (msg) {

                getScripts(script_arr, function () {
                    // do something...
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

    //yttampil
    // yttampiltabel

    $(document).on("click", ".yttampil", function (e) {
        var id = $(this).data("id");
        var yt = $(this).data("yt");
        var tampil = $(this).data("tampil");
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/yttampil",
            cache: false,
            data: { id: id, yt: yt, tampil: tampil },
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses === "Y") {
                    showloading("hide");
                    $("#" + idTabelDet)
                        .DataTable()
                        .ajax.reload(function () {
                            console.log("masuk add detail reload");
                        });

                    $("#" + idTabel)
                        .DataTable()
                        .ajax.reload(function () {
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
    })

    $(document).on("click", "#klikupload", function (e) {
        document.getElementById("uploadexcel").click();
    })

    $(document).on("click", "#klikuploadAll", function (e) {
        document.getElementById("uploadexcelAll").click();
    })

    $(document).on("click", "#klikuploadkodekemasan", function (e) {
        document.getElementById("uploadexcelkodekemasan").click();
    })
    $(document).on("change", "#uploadexcelkodekemasan", function (e) {
        showloading("show");
        var ext = $('#uploadexcelkodekemasan').val().split('.').pop().toLowerCase();
        var size = this.files[0].size;
        var ukuran = Number(size);
        if (ukuran > 20000000) {
            swal('Gagal', 'Max File Size adalah 20Mb', 'warning');
            showloading("hide");
        } else if ($.inArray(ext, ['xlsx']) == -1) {
            sweetAlert({
                title: 'Warning!',
                text: 'Bukan File XLSX',
                type: 'warning'
            });
            showloading("hide");
        } else {

            var file_data = e.target.files[0];//$('#uploadexcelkodekemasan').attr('files')[0];
            var form_data = new FormData();
            form_data.append('file', file_data);

            $.ajax({
                url: base_url + scope + "/" + controller + "/uploadexcelkodekemasan/",
                dataType: 'text', // what to expect back from the PHP script, if anything
                cache: false,
                contentType: false,
                processData: false,
                data: form_data,
                type: 'post',
                success: function (msg) {
                    showloading("hide");
                    $("#uploadexcelkodekemasan").val("");
                    console.log("masuk");
                    console.log(msg);

                    var msg2 = JSON.parse(msg);
                    console.log(msg2);

                    var Sukses = msg2.Sukses;
                    var Pesan = msg2.Pesan;



                    sweetAlert({
                        title: 'Informasi',
                        text: Pesan,
                        type: Sukses == "Y" ? 'success' : "warning"
                    });

                    $("#" + idTabel)
                        .DataTable()
                        .ajax.reload(function () {
                        });

                }
            });
        }
    });

    $(document).on("change", "#uploadexcel", function (e) {
        showloading("show");
        var ext = $('#uploadexcel').val().split('.').pop().toLowerCase();
        var size = this.files[0].size;
        var ukuran = Number(size);
        if (ukuran > 20000000) {
            swal('Gagal', 'Max File Size adalah 20Mb', 'warning');
            showloading("hide");
        } else if ($.inArray(ext, ['xlsx']) == -1) {
            sweetAlert({
                title: 'Warning!',
                text: 'Bukan File XLSX',
                type: 'warning'
            });
            showloading("hide");
        } else {

            var file_data = e.target.files[0];//$('#uploadexcel').attr('files')[0];
            var form_data = new FormData();
            form_data.append('file', file_data);

            $.ajax({
                url: base_url + scope + "/" + controller + "/uploadexcel/",
                dataType: 'text', // what to expect back from the PHP script, if anything
                cache: false,
                contentType: false,
                processData: false,
                data: form_data,
                type: 'post',
                success: function (msg) {
                    showloading("hide");
                    $("#uploadexcel").val("");
                    console.log("masuk");
                    console.log(msg);

                    var msg2 = JSON.parse(msg);
                    console.log(msg2);

                    var Sukses = msg2.Sukses;
                    var Pesan = msg2.Pesan;

                    //  alert(controller);

                    if (controller == "hpsdata") {
                        var totalHPS = msg2.totalHPS;
                        var ppnHPS = msg2.ppnHPS;
                        var grandtotalHPS = msg2.grandtotalHPS;
                        //:    3.133.370
                        $("#totalHPS").val(":    " + totalHPS);
                        $("#ppnHPS").val(":    " + ppnHPS);
                        $("#grandtotalHPS").val(":    " + grandtotalHPS);
                    } else if (controller == "detailpekerjaan" || controller == "Detailpekerjaan") {
                        // alert(controller);
                        if (Sukses == "Y") {
                            // window.location.reload();
                        }

                    }



                    sweetAlert({
                        title: 'Informasi',
                        text: Pesan,
                        type: Sukses == "Y" ? 'success' : "warning"
                    });

                    $("#" + idTabel)
                        .DataTable()
                        .ajax.reload(function () {
                        });

                }
            });
        }
    });
    $(document).on("change", "#uploadexcelAll", function (e) {
        showloading("show");
        var ext = $('#uploadexcelAll').val().split('.').pop().toLowerCase();
        var size = this.files[0].size;
        var ukuran = Number(size);
        if (ukuran > 20000000) {
            swal('Gagal', 'Max File Size adalah 20Mb', 'warning');
            showloading("hide");
        } else if ($.inArray(ext, ['xlsx']) == -1) {
            sweetAlert({
                title: 'Warning!',
                text: 'Bukan File XLSX',
                type: 'warning'
            });
            showloading("hide");
        } else {

            var file_data = e.target.files[0];//$('#uploadexcelAll').attr('files')[0];
            var form_data = new FormData();
            form_data.append('file', file_data);

            $.ajax({
                url: base_url + scope + "/" + controller + "/uploadexcelAll/",
                dataType: 'text', // what to expect back from the PHP script, if anything
                cache: false,
                contentType: false,
                processData: false,
                data: form_data,
                type: 'post',
                success: function (msg) {
                    showloading("hide");
                    $("#uploadexcel").val("");
                    console.log("masuk");
                    console.log(msg);

                    var msg2 = JSON.parse(msg);
                    console.log(msg2);

                    var Sukses = msg2.Sukses;
                    var Pesan = msg2.Pesan;

                    //  alert(controller);

                    if (controller == "hpsdata") {
                        var totalHPS = msg2.totalHPS;
                        var ppnHPS = msg2.ppnHPS;
                        var grandtotalHPS = msg2.grandtotalHPS;
                        //:    3.133.370
                        $("#totalHPS").val(":    " + totalHPS);
                        $("#ppnHPS").val(":    " + ppnHPS);
                        $("#grandtotalHPS").val(":    " + grandtotalHPS);
                    } else if (controller == "detailpekerjaan" || controller == "Detailpekerjaan") {
                        // alert(controller);
                        if (Sukses == "Y") {
                            // window.location.reload();
                        }

                    }



                    sweetAlert({
                        title: 'Informasi',
                        text: Pesan,
                        type: Sukses == "Y" ? 'success' : "warning"
                    });

                    $("#" + idTabel)
                        .DataTable()
                        .ajax.reload(function () {
                        });

                }
            });
        }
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


    $(document).on("click", ".resetpassword" , function (e) {
        var id = $(this).data("id");
        e.preventDefault();
        e.stopImmediatePropagation();

        swal({
            title: "Anda Yakin?",
            text: "Reset Password",
            icon: "warning",
            buttons: true,
            dangerMode: true
        }).then(willDelete => {
            if (willDelete) {
                resetpassword(id);
            } else {
                swal("Data Anda Aman");
            }
        });
    });

    $(document).on("click", "#hapusalldetail", function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();

        swal({
            title: "Anda Yakin?",
            text: "Hapus All Detail ?!",
            icon: "warning",
            buttons: true,
            dangerMode: true
        }).then(willDelete => {
            if (willDelete) {
                hapusalldetail();
            } else {
                swal("Data Anda Aman");
            }
        });
    });

    $(document).on("click", "#hapusAllDetailHPS", function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();

        var idproyek = $(this).data("idproyek");

        swal({
            title: "Anda Yakin?",
            text: "Hapus All Detail ?!",
            icon: "warning",
            buttons: true,
            dangerMode: true
        }).then(willDelete => {
            if (willDelete) {

                hapusAllDetailHPS(idproyek);
            } else {
                swal("Data Anda Aman");
            }
        });
    });

    function hapusAllDetailHPS(idproyek) {
        //showloading("show");
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/hapusAllDetailHPS",
            cache: false,
            data: { idproyek: idproyek },
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses === "Y") {
                    window.location.reload();
                } else if (Sukses === "T") {
                    showloading("hide");
                    swal(Pesan, {
                        icon: "warning"
                    });
                }
            }
        });
    }

    $(document).on("click", ".hapusdetailnew", function (e) {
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
                hapusdatanew(id);
            } else {
                swal("Data Anda Aman");
            }
        });
    });



    $(document).on("click", ".hpsM8", function (e) {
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
                hapusdataM8(id);
            } else {
                swal("Data Anda Aman");
            }
        });
    });


    $(document).on("click", "#returbeli", function (e) {
        var temp_id = $(this).data("temp_id");
        var item = $(this).data("item");
        e.preventDefault();
        e.stopImmediatePropagation();

        var status = $("#status").val();
        var leveluser = String(Master.leveluser);

        if (status != "C" && status != "I") {
            swal("Gagal", "Status Bukan C", "warning");
        } else if (leveluser != "SUPER ADMIN") {
            swal("Gagal", "User anda tidak bisa melakukan Retur Pembelian", "warning");
        } else {
            swal({
                title: "Retur Pembelian?",
                text: " ?!",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    returpembelian(temp_id);
                    //  hapusdata(id);
                } else {
                    swal("Data Anda Aman");
                }
            });

        }


    });

    $(document).on("click", "#returkirimoutlet", function (e) {
        var temp_id = $(this).data("temp_id");
        var item = $(this).data("item");
        e.preventDefault();
        e.stopImmediatePropagation();

        var status = $("#status").val();
        var leveluser = String(Master.leveluser);

        if (status != "C" && status != "I") {
            swal("Gagal", "Status Bukan C", "warning");
        } else if (leveluser != "SUPER ADMIN") {
            swal("Gagal", "Level User anda bukan SUPER ADMIN tidak bisa melakukan Retur Kirim Outlet", "warning");
        } else {
            swal({
                title: "Retur Kirim Konsumen?",
                text: "Data akan dicek terlebih dahulu",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    returkirimoutlet(temp_id);
                    //  hapusdata(id);
                } else {
                    swal("Data Anda Aman");
                }
            });

        }


    });
    function returkirimoutlet(temp_id) {
        //showloading("show");
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/returkirimoutlet",
            cache: false,
            data: { temp_id: temp_id },
            success: function (msg) {
                console.log(msg)
                showloading("hide");

                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses == "T") {
                    swal("Gagal", Pesan, "warning");
                    showloading("hide");
                } else {
                    swal({
                        title: "Retur Berhasil",
                        text: "Revisi Inputan Kirim Konsumen?",
                        icon: "warning",
                        buttons: true,
                        dangerMode: true
                    }).then(willDelete => {
                        if (willDelete) {
                            inputulangreturjualkonsumen(temp_id);
                        } else {
                            window.location.href = base_url + "" + scope + "/" + controller;
                        }
                    });

                    //   window.location.href =  base_url + "" + scope +"/Returpenjualan/explore/"+ temp_idretur;
                    //   window.location.href =  base_url + "" + scope +"/"+controller;
                }

            }
        });
    }


    $(document).on("click", "#returjualkonsumen", function (e) {
        var temp_id = $(this).data("temp_id");
        var item = $(this).data("item");
        e.preventDefault();
        e.stopImmediatePropagation();

        var status = $("#status").val();
        var leveluser = String(Master.leveluser);

        if (status != "C" && status != "I") {
            swal("Gagal", "Status Bukan C", "warning");
        } else if (leveluser != "SUPER ADMIN") {
            swal("Gagal", "Level User anda bukan SUPER ADMIN tidak bisa melakukan Retur Kirim Konsumen", "warning");
        } else {
            swal({
                title: "Retur Kirim Konsumen?",
                text: "Data akan dicek terlebih dahulu",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    returjualkonsumen(temp_id);
                    //  hapusdata(id);
                } else {
                    swal("Data Anda Aman");
                }
            });

        }


    });

    function returjualkonsumen(temp_id) {
        //showloading("show");
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/returjualkonsumen",
            cache: false,
            data: { temp_id: temp_id },
            success: function (msg) {
                console.log(msg)
                showloading("hide");

                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses == "T") {
                    swal("Gagal", Pesan, "warning");
                    showloading("hide");
                } else {
                    swal({
                        title: "Retur Berhasil",
                        text: "Revisi Inputan Kirim Konsumen?",
                        icon: "warning",
                        buttons: true,
                        dangerMode: true
                    }).then(willDelete => {
                        if (willDelete) {
                            inputulangreturjualkonsumen(temp_id);
                        } else {
                            window.location.href = base_url + "" + scope + "/" + controller;
                        }
                    });

                    //   window.location.href =  base_url + "" + scope +"/Returpenjualan/explore/"+ temp_idretur;
                    //   window.location.href =  base_url + "" + scope +"/"+controller;
                }

            }
        });
    }

    function inputulangreturjualkonsumen(temp_id) {
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/inputulangretur",
            cache: false,
            data: { temp_id: temp_id },
            success: function (msg) {
                var temp_idnew = msg.temp_idnew;
                window.location.href = base_url + "" + scope + "/" + controller + "/explore/" + temp_idnew;
            }
        });
    }



    $(document).on("click", "#returjual", function (e) {
        var temp_id = $(this).data("temp_id");
        var item = $(this).data("item");
        e.preventDefault();
        e.stopImmediatePropagation();

        var status = $("#status").val();
        var leveluser = String(Master.leveluser);

        if (status != "C" && status != "I") {
            swal("Gagal", "Status Bukan C", "warning");
        } else if (leveluser != "SUPER ADMIN") {
            swal("Gagal", "Level User anda bukan SUPER ADMIN tidak bisa melakukan Retur Penjualan", "warning");
        } else {
            swal({
                title: "Retur Penjualan?",
                text: " ?!",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    returpenjualan(temp_id);
                    //  hapusdata(id);
                } else {
                    swal("Data Anda Aman");
                }
            });

        }


    });

    $(document).on("click", "#returjualbarangjasa", function (e) {
        var temp_id = $(this).data("temp_id");
        var item = $(this).data("item");
        e.preventDefault();
        e.stopImmediatePropagation();

        var status = $("#status").val();
        var leveluser = String(Master.leveluser);

        if (status != "C" && status != "I") {
            swal("Gagal", "Status Bukan C", "warning");
        } else if (leveluser != "SUPER ADMIN") {
            swal("Gagal", "Level User anda bukan SUPER ADMIN tidak bisa melakukan Retur Penjualan", "warning");
        } else {
            swal({
                title: "Retur Penjualan?",
                text: "Data akan dicek terlebih dahulu",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    returpenjualanbarangjasa(temp_id);
                    //  hapusdata(id);
                } else {
                    swal("Data Anda Aman");
                }
            });

        }


    });

    $(document).on("click", "#returikanmati", function (e) {
        var temp_id = $(this).data("temp_id");
        var item = $(this).data("item");
        e.preventDefault();
        e.stopImmediatePropagation();

        var status = $("#status").val();
        var leveluser = String(Master.leveluser);

        if (status != "C" && status != "I") {
            swal("Gagal", "Status Bukan C", "warning");
        } else if (leveluser != "SUPER ADMIN OUTLET") {
            swal("Gagal", "Level User anda bukan SUPER ADMIN OUTLET tidak bisa melakukan Retur Ikan Mati Susut", "warning");
        } else {
            swal({
                title: "Retur Ikan Mati Susut?",
                text: "Data akan dicek terlebih dahulu",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    returikanmati(temp_id);
                    //  hapusdata(id);
                } else {
                    swal("Data Anda Aman");
                }
            });

        }


    });

    $(document).on("click", "#returambilpakan", function (e) {
        var temp_id = $(this).data("temp_id");
        var item = $(this).data("item");
        e.preventDefault();
        e.stopImmediatePropagation();

        var status = $("#status").val();
        var leveluser = String(Master.leveluser);

        if (status != "C" && status != "I") {
            swal("Gagal", "Status Bukan C atau I", "warning");
        } else if (leveluser != "SUPER ADMIN") {
            swal("Gagal", "Level User anda bukan SUPER ADMIN tidak bisa melakukan Retur Ambil Pakan", "warning");
        } else {
            swal({
                title: "Retur Ambil Pakan?",
                text: "Data akan dicek terlebih dahulu",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    returpenjualanbarangjasa(temp_id);
                    //  hapusdata(id);
                } else {
                    swal("Data Anda Aman");
                }
            });

        }


    });


    $(document).on("click", "#tutupbuku", function (e) {

        e.preventDefault();
        e.stopImmediatePropagation();
        var bulan = $("#bulan").val();
        if (bulan == "") {
            swal("Isi Bulan", {
                icon: "warning"
            });
        } else {
            swal({
                title: "Proses Tutup Buku, Pastikan Anda telah melakukan Backup Data?",
                text: "Lanjutkan?!",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    tutupbuku(bulan);
                } else {
                    swal("Data Anda Aman");
                }
            });
        }
    });

    function tutupbuku(bulan) {
        //showloading("show");

        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/tutupbuku",
            cache: false,
            data: { bulan: bulan },
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses === "Y") {
                    showloading("hide");
                    swal(Pesan, {
                        icon: "success"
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

    $(document).on("click", "#tutuptahun", function (e) {

        e.preventDefault();
        e.stopImmediatePropagation();
        var tahun = $("#tahun").val();
        if (tahun == "") {
            swal("Isi Tahun", {
                icon: "warning"
            });
        } else {
            swal({
                title: "Proses Tutup Tahun, Pastikan Anda telah melakukan Backup Data?",
                text: "Lanjutkan?!",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    tutuptahun(tahun);
                } else {
                    swal("Data Anda Aman");
                }
            });
        }
    });

    function tutuptahun(tahun) {
        //showloading("show");

        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/tutuptahun",
            cache: false,
            data: { tahun: tahun },
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses === "Y") {
                    showloading("hide");
                    swal(Pesan, {
                        icon: "success"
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

    function returpembelian(temp_id) {
        //showloading("show");
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/retur",
            cache: false,
            data: { temp_id: temp_id },
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                var temp_idretur = msg.temp_idretur;
                if (Sukses == "T") {
                    swal("Gagal", Pesan, "warning");
                    showloading("hide");
                } else {
                    window.location.href = base_url + "" + scope + "/Returpembelian/explore/" + temp_idretur;
                }

            }
        });
    }

    function returkirimkonsumen(temp_id) {
        //showloading("show");
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/retur",
            cache: false,
            data: { temp_id: temp_id },
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                var temp_idretur = msg.temp_idretur;
                if (Sukses == "T") {
                    swal("Gagal", Pesan, "warning");
                    showloading("hide");
                } else {
                    window.location.href = base_url + "" + scope + "/Returpembelian/explore/" + temp_idretur;
                }

            }
        });
    }

    function returpenjualan(temp_id) {
        //showloading("show");
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/retur",
            cache: false,
            data: { temp_id: temp_id },
            success: function (msg) {
                console.log(msg);
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                var temp_idretur = msg.temp_idretur;
                if (Sukses == "T") {
                    swal("Gagal", Pesan, "warning");
                    showloading("hide");
                } else {
                    window.location.href = base_url + "" + scope + "/Returpenjualan/explore/" + temp_idretur;
                }

            }
        });
    }

    $(document).on("click", ".lihatdetailbarang", function (e) {
        var idbarang = $(this).data("idbarang");
        var mode = "daribarang";
        var control = $(this).data("control");

        window.open(base_url + "hq" + "/" + control + "/loaddetail/" + idbarang, "_blank");

    })


    function returikanmati(temp_id) {
        //showloading("show");
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/returikanmati",
            cache: false,
            data: { temp_id: temp_id },
            success: function (msg) {
                console.log(msg)
                showloading("hide");

                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses == "T") {
                    swal("Gagal", Pesan, "warning");
                    showloading("hide");
                } else {
                    swal("Retur Ikan Susut Berhasil", Pesan, "success");
                    // swal({
                    //     title: "Retur Berhasil",
                    //     text: "Revisi Inputan?",
                    //     icon: "warning",
                    //     buttons: true,
                    //     dangerMode: true
                    // }).then(willDelete => {
                    //     if (willDelete) {
                    //         inputulangretur(temp_id);
                    //     } else {
                    //         window.location.href = base_url + "" + scope + "/" + controller;
                    //     }
                    // });

                    //   window.location.href =  base_url + "" + scope +"/Returpenjualan/explore/"+ temp_idretur;
                    //   window.location.href =  base_url + "" + scope +"/"+controller;
                }

            }
        });
    }

    function returpenjualanbarangjasa(temp_id) {
        //showloading("show");
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/returpenjualanbarangjasa",
            cache: false,
            data: { temp_id: temp_id },
            success: function (msg) {
                console.log(msg)
                showloading("hide");

                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses == "T") {
                    swal("Gagal", Pesan, "warning");
                    showloading("hide");
                } else {
                    swal({
                        title: "Retur Berhasil",
                        text: "Revisi Inputan?",
                        icon: "warning",
                        buttons: true,
                        dangerMode: true
                    }).then(willDelete => {
                        if (willDelete) {
                            inputulangretur(temp_id);
                        } else {
                            window.location.href = base_url + "" + scope + "/" + controller;
                        }
                    });

                    //   window.location.href =  base_url + "" + scope +"/Returpenjualan/explore/"+ temp_idretur;
                    //   window.location.href =  base_url + "" + scope +"/"+controller;
                }

            }
        });
    }

    function hapusdataM8(id) {
        //showloading("show");
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/hapusM8",
            cache: false,
            data: { id: id },
            success: function (msg) {
                console.log(msg);
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses === "Y") {
                    showloading("hide");
                    $("#" + idTabel)
                        .DataTable()
                        .ajax.reload(function () {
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

    function hapusalldetail(id) {
        //showloading("show");
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/hapusalldetail",
            cache: false,
            data: { id: id },
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses === "Y") {


                    window.location.reload();


                } else if (Sukses === "T") {
                    showloading("hide");
                    swal(Pesan, {
                        icon: "warning"
                    });
                }
            }
        });
    }

    function resetpassword(id) {
        //showloading("show");
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/resetpassword" ,
            cache: false,
            data: { id: id },
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses === "Y") {


                    showloading("hide");
                    $("#" + idTabel)
                        .DataTable()
                        .ajax.reload(function () {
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



    function rekalkulasi(idsales_asdivisi,bulan) {
        //showloading("show");
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/Tools/RekalkulasiStok",
            cache: false,
            data: { idsales_asdivisi: idsales_asdivisi,bulan:bulan },
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses === "Y") {

                    showloading("hide");
                    swal(Pesan, {
                        icon: "success"
                    });
            }
        }
        });
    }
    function hapusdata(id) {
        //showloading("show");
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/" + con_hapus,
            cache: false,
            data: { id: id },
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses === "Y") {


                    showloading("hide");
                    $("#" + idTabel)
                        .DataTable()
                        .ajax.reload(function () {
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
    function hapusdatanew(id) {
        //showloading("show");
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/" + con_hapus,
            cache: false,
            data: { id: id },
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses === "Y") {
                    window.location.reload();
                } else if (Sukses === "T") {
                    showloading("hide");
                    swal(Pesan, {
                        icon: "warning"
                    });
                }
            }
        });
    }

    $(document).on("click", "#adddata", function (e) {
        e.preventDefault();
        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/cektempid",
            type: "post",
            success: function (msg) {
                $.LoadingOverlay("hide");
                var temp_id = msg.temp_id;
                var linkadd = base_url + scope + "/" + controller + "/explore/" + temp_id;
                window.location.href = linkadd;

            }
        })
    })

    $(document).on("click", "#adddatastokawal", function (e) {
        var temp_idcheckin = $(this).data("temp_idcheckin");
        inputStok(temp_idcheckin,"stokawal");
        
    })

    $(document).on("click", "#adddatabarangdatang", function (e) {
        var temp_idcheckin = $(this).data("temp_idcheckin");
        inputStok(temp_idcheckin,"barangdatang");
        
    })
   
    $(document).on("click", "#addreturbarang", function (e) {
        var temp_idcheckin = $(this).data("temp_idcheckin");
        inputStok(temp_idcheckin,"returbarang");
        
    })

    $(document).on("click", "#adddsaldoakhir", function (e) {
        var temp_idcheckin = $(this).data("temp_idcheckin");
        inputStok(temp_idcheckin,"saldoakhir");
        
    })

    function inputStok(temp_idcheckin,jenis){
        showloading("show");
        $.ajax({
            url: base_url  + "/Tools/cekinputanstokawal",
            type: "post",
            data : {temp_idcheckin:temp_idcheckin,jenis:jenis},
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                var temp_id = msg.temp_id;
                showloading("hide");


                if(Sukses=="T"){
                    tampilpesan(Pesan,"warning");
                }else{
                    var linkadd = base_url + scope + "/" + controller + "/explore/" + temp_id;
                    window.location.href = linkadd;

                }

                // $.LoadingOverlay("hide");
                // var temp_id = msg.temp_id;
              
            }
        })

    }
    //addinputpenjualan

    $(document).on("click", "#adddatalistpage", function (e) {
        e.preventDefault();
        var temp_idmaster = $(this).data("temp_idmaster");
        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/cektempid",
            type: "post",
            success: function (msg) {
                $.LoadingOverlay("hide");
                var temp_id = msg.temp_id;
                var linkadd = base_url + scope + "/" + controller + "/explore/" + temp_id + "/" + temp_idmaster;
                window.location.href = linkadd;

            }
        })
    })

    $(document).on("click", "#addbarangecommerce", function (e) {
        e.preventDefault();

        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/cektempid",
            type: "post",
            success: function (msg) {
                $.LoadingOverlay("hide");
                var temp_id = msg.temp_id;
                var linkadd = base_url + scope + "/" + controller + "/explore/" + temp_id
                window.location.href = linkadd;

            }
        })
    })

    if (controller == "Penjualanbarangjasa") {

        $('body').on('keydown', { keys: 'f9' }, event => {
            addingpenjualanbarangjasa();
        });

    }

    $(document).on("click", "#addinputpenjualan", function (e) {
        e.preventDefault();
        addingpenjualanbarangjasa();
    })

    $(document).on("click", "#addinputjualoutlet", function (e) {
        e.preventDefault();
        addpenjualanoutlet();
    })
    $(document).on("click", "#addinputikanmati", function (e) {
        e.preventDefault();
        addinputikanmati();
    })

    $(document).on("click", "#addpindahstok", function (e) {
        e.preventDefault();
        addpindahstok();
    })

    $(document).on("click", "#addjualkeoutlet", function (e) {
        e.preventDefault();
        addJualKantorKeOutlet();
    })
    $(document).on("click", "#addpindahoutlet", function (e) {
        e.preventDefault();
        addpindahoutlet();
    })

    $(document).on("click", "#addinputpenjualantop", function (e) {
        e.preventDefault();
        addingpenjualanbarangjasa();

    })

    $(document).on("click", "#ambiluntukkolam", function (e) {
        e.preventDefault();
        ambiluntukkolam();
    })

    function ambiluntukkolam() {
        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/cektempid",
            type: "post",
            success: function (msg) {
                $.LoadingOverlay("hide");
                var temp_id = msg.temp_id;
                var linkadd = base_url + scope + "/" + controller + "/explore/" + temp_id;
                window.location.href = linkadd;

            }
        })

    }
    if (controller == "Ambilbibit" || controller == "Ambilpakan") {
        $(document).on("change", "#temp_idproduksi", function (e) {
            var temp_idproduksi = $(this).val();
            // alert(temp_idproduksi);
            // if(temp_idproduksi!=""){
            //     cekKolam(temp_idproduksi);
            // }

        });

    }



    function cekKolam(temp_idproduksi) {
        $.LoadingOverlay("show");
        $.ajax({
            url: base_url + 'Tools/getKolam',
            type: "POST",
            data: { temp_idproduksi: temp_idproduksi },
            success: function (msg) {
                $.LoadingOverlay("hide");
                var source = JSON.parse(msg);
                console.log(source);
                // $("#idtype").select2('data', null)
                $('#idkolam').html('').select2({ data: [{ id: '', text: '' }] });

                $("#idkolam").html('').select2({
                    data: source,
                    // dropdownParent: $('#modalM7'),
                    allowClear: true
                });

                // var idkelurahan = $("#idkelurahan").val();


            }

        })
    }

    function addingpenjualanbarangjasa() {
        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/Penjualanbarangjasa" + "/cektempid",
            type: "post",
            success: function (msg) {
                $.LoadingOverlay("hide");
                var temp_id = msg.temp_id;
                var linkadd = base_url + scope + "/Penjualanbarangjasa" + "/explore/" + temp_id;
                window.location.href = linkadd;

            }
        })

    }
    function addinputikanmati() {
        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/cektempid",
            type: "post",
            success: function (msg) {
                $.LoadingOverlay("hide");
                var temp_id = msg.temp_id;
                var linkadd = base_url + scope + "/" +controller + "/explore/" + temp_id;
                window.location.href = linkadd;

            }
        })

    }

    function addpenjualanoutlet() {
        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/Penjualanoutlet" + "/cektempid",
            type: "post",
            success: function (msg) {
                $.LoadingOverlay("hide");
                var temp_id = msg.temp_id;
                var linkadd = base_url + scope + "/Penjualanoutlet" + "/explore/" + temp_id;
                window.location.href = linkadd;

            }
        })

    }
    function addpindahstok() {
        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/Pindahstok" + "/cektempid",
            type: "post",
            success: function (msg) {
                $.LoadingOverlay("hide");
                var temp_id = msg.temp_id;
                var linkadd = base_url + scope + "/Pindahstok" + "/explore/" + temp_id;
                window.location.href = linkadd;

            }
        })

    }

    function addJualKantorKeOutlet() {
        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/Jualoutlet" + "/cektempid",
            type: "post",
            success: function (msg) {
                $.LoadingOverlay("hide");
                var temp_id = msg.temp_id;
                var linkadd = base_url + scope + "/Jualoutlet" + "/explore/" + temp_id;
                window.location.href = linkadd;

            }
        })

    }
    function addpindahoutlet() {
        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/Pindahoutlet" + "/cektempid",
            type: "post",
            success: function (msg) {
                $.LoadingOverlay("hide");
                var temp_id = msg.temp_id;
                var linkadd = base_url + scope + "/Pindahoutlet" + "/explore/" + temp_id;
                window.location.href = linkadd;

            }
        })

    }

    $(document).on("click", "#showdatapenjualan", function (e) {
        e.preventDefault();
        var linkadd = base_url + scope + "/Penjualanbarangjasa";
        window.location.href = linkadd;
    })
    $(document).on("click", "#showdataproyek", function (e) {
        e.preventDefault();
        var linkadd = base_url + scope + "/Dataproyek";
        window.location.href = linkadd;
    })

    //datahps

    $(document).on("click", ".datahps", function (e) {
        e.preventDefault();
        showloading("show");
        var idproyek = $(this).data("idproyek");
        $.ajax({
            url: base_url + "Tools/godataphs",
            type: "post",
            data: { idproyek: idproyek },
            success: function (msg) {
                $.LoadingOverlay("hide");
                var linkadd = base_url + scope + "/Hpsdata";
                window.location.href = linkadd;

            }
        })
    })
    $(document).on("click", ".godetail", function (e) {
        e.preventDefault();
        showloading("show");
        var sessionvalue = $(this).data("id");
        var temp_id_tabelchild = $(this).data("temp_id_tabelchild");
        var controller_child = $(this).data("controller_child");
        $.ajax({
            url: base_url + "Tools/godetail",
            type: "post",
            data: { sessionvalue: sessionvalue, temp_id_tabelchild: temp_id_tabelchild },
            success: function (msg) {
                $.LoadingOverlay("hide");
                var linkadd = base_url + scope + "/" + controller_child;
                window.location.href = linkadd;

            }
        })
    })


    $(document).on("click", "#adddatafromdetail", function (e) {
        e.preventDefault();
        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/cektempid",
            type: "post",
            success: function (msg) {
                $.LoadingOverlay("hide");
                var temp_id = msg.temp_id;
                var linkadd = base_url + scope + "/" + controller + "/explore/" + temp_id;
                window.location.href = linkadd;

            }
        })
    })



    //qrcodemake
    //$("#" + idTabel).DataTable().ajax.reload(null, false);

    $(document).on("click", ".qrcodemake", function (e) {
        e.preventDefault();
        var id = $(this).data("id");
        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/qrcodemake",
            type: "post",
            data: { id: id },
            success: function (msg) {
                showloading("hide");
                $("#" + idTabel).DataTable().ajax.reload(null, false);
            }
        })
    })
    $(document).on("click", "#exportcsv", function (e) {
        e.preventDefault();
        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/exportcsv",
            type: "post",
            success: function (msg) {
                showloading("hide");
                $("#" + idTabel).DataTable().ajax.reload(null, false);
            }
        })
    })

    $(document).on("click", ".downloadcsv", function (e) {
        e.preventDefault();
        var temp_id = $(this).data("temp_id");
        showloading("show");
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/downloadcsv",
            type: "post",
            data: { temp_id: temp_id },
            success: function (msg) {
                //  showloading("hide");
                //  $("#" + idTabel).DataTable().ajax.reload(null, false);
            }
        })
    })


    $(document).on("click", "#adddetail", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();

        e.preventDefault();
        showloading("show");
        var action = "add";
        var temp_id = $("#temp_id").val();
        fromqrcode = false;

        var ytpaket = $(this).data("ytpaket");
        var idpaket = $(this).data("idpaket");
        var iddetailpaket = $(this).data("iddetailpaket");
        var jenisitem = $(this).data("jenisitem");

        iEAddDetail("add", "", ytpaket, idpaket, iddetailpaket, jenisitem);
    });



    $(document).on("click", ".editdetailsub2", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();

        e.preventDefault();
        showloading("show");
        var action = "edit";
        var temp_id = $("#temp_id").val();
        var idjenisphoto = $(this).data("idjenisphoto");// $("#idjenisphoto").val();
        var id = $(this).data("id");// $("#idjenisphoto").val();
        // alert("ini idjenisphoto "+idjenisphoto);

        iEAddDetailSub2(action, id, temp_id, idjenisphoto);
    });
    $(document).on("click", ".editdetailsub", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();

        e.preventDefault();
        showloading("show");
        var action = "edit";
        var temp_id = $("#temp_id").val();
        var idjenisphoto = $(this).data("idjenisphoto");// $("#idjenisphoto").val();
        var id = $(this).data("id");// $("#idjenisphoto").val();
        // alert("ini idjenisphoto "+idjenisphoto);

        iEAddDetailSub(action, id, temp_id, idjenisphoto);
    });
    $(document).on("click", "#adddetailsub", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();

        e.preventDefault();
        showloading("show");
        var action = "add";
        var temp_id = $("#temp_id").val();
        var idjenisphoto = $(this).data("idjenisphoto");// $("#idjenisphoto").val();
        // alert("ini idjenisphoto "+idjenisphoto);

        iEAddDetailSub2("add", "", temp_id, idjenisphoto);
    });

    $(document).on("click", ".ieaddsubdetail", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();

        e.preventDefault();

        var idparent = $(this).data("idparent");
        var action = "add";
        var temp_id = $("#temp_id").val();
        var id = "";

        iEAddSubDetailPaket(action, id, idparent, temp_id);
    });

    $(document).on("click", ".editsubdetail", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();

        e.preventDefault();

        var idparent = $(this).data("idparent");
        var action = "edit";
        var temp_id = $("#temp_id").val();
        var id = $(this).data("id");;

        iEAddSubDetailPaket(action, id, idparent, temp_id);
    });

    function iEAddSubDetailPaket(action, id, idparent, temp_id) {
        //	$("#mainpanel").hide();//.animate({ width: "toggle" }, 350);
        showloading("show");

        $.ajax({
            url: base_url + scope + "/" + controller + "/iEAddSubDetailPaket",
            cache: false,
            type: "post",
            data: { action: action, id: id, temp_id: temp_id, idparent: idparent },
            success: function (msg) {
                showloading("hide");
                getScripts(script_arr, function () {
                    // do something...
                });
                $("#" + body).html(msg);


                $("#" + modal).modal({
                    backdrop: "static",
                    keyboard: false // to prevent closing with Esc button (if you want this too)
                });
            }
        });
    }


    $(document).on("click", "#adddetailX", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();

        e.preventDefault();
        showloading("show");
        var action = "add";
        var temp_id = $("#temp_id").val();
        fromqrcode = false;

        var ytpaket = $(this).data("ytpaket");
        var idpaket = $(this).data("idpaket");
        var iddetailpaket = $(this).data("iddetailpaket");
        var jenisitem = $(this).data("jenisitem");


        iEAddDetailX("add", "", ytpaket, idpaket, iddetailpaket, jenisitem);
    });

    function iEAddDetailX(action, id, ytpaket, idpaket, iddetailpaket, jenisitem) {
        //	$("#mainpanel").hide();//.animate({ width: "toggle" }, 350);
        showloading("show");
        var temp_id = $("#temp_id").val();
        $.ajax({
            url: base_url + scope + "/" + controller + "/iEAddDetail",
            cache: false,
            type: "post",
            data: { action: action, id: id, temp_id: temp_id, ytpaket: ytpaket, idpaket: idpaket, iddetailpaket: iddetailpaket, jenisitem: jenisitem },
            success: function (msg) {
                showloading("hide");
                getScripts(script_arr, function () {
                    // do something...
                });
                $("#" + body).html(msg);


                $("#" + modal).modal({
                    backdrop: "static",
                    keyboard: false // to prevent closing with Esc button (if you want this too)
                });
            }
        });
    }


    $(document).on("click", ".adddetailsub", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        var idparent = $(this).data("id");
        var sub = $(this).data("sub");
        iEAddDetailSub("add", "", idparent, sub);
    });

    $(document).on("click", ".iehps", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        var level = $(this).data("level");
        var idspk = $(this).data("idspk");
        var idtahapan = $(this).data("idtahapan");
        var iditempekerjaan = $(this).data("iditempekerjaan");
        var id = $(this).data("id");
        var idproyek = $(this).data("idproyek");

        ieHPS(level, idspk, idtahapan, iditempekerjaan, id, idproyek);
    });

    window.closeModal = function () {
        $("#modal_formini").modal("hide");
    };

    window.updateTotal = function (msg) {
        window.location.reload();
        var data = msg.data;
        statusubahpelanggan = "off";
        TampilTotal(data);
        var idpelangganbaru = msg.idpelangganbaru;
        console.log("ini idpelangganbaru " + idpelangganbaru);
        $("#idpelanggan").val(idpelangganbaru);
        $("#idpelanggan").trigger("change");

        statusubahpelanggan = "on";

        $("#" + idTabelDet)
            .DataTable()
            .ajax.reload(function () {
                // $(".select2").select2();
                // $(".select2tag").select2({
                //     tags: true,
                //     createTag: function (params) {
                //     return {
                //         id: params.term,
                //         text: params.term,
                //         newOption: true
                //     }
                //     }
                // });

            });

    }

    window.cancelUpdateTotal = function (idpelangganlama, Pesan) {

        $("#idpelanggan").val(idpelangganlama);
        statusubahpelanggan = "off";
        $("#idpelanggan").trigger("change");

        showloading("hide");
        swal(Pesan, {
            icon: "warning"
        });

    }

    $(document).on("click", ".pilihpelanggan", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        var id = $(this).data("id");
        var temp_idpenjualan = $(this).data("temp_idpenjualan");

        $.ajax({
            url: base_url + scope + "/Penjualanbarangjasa/pilihpelanggan",
            cache: false,
            type: "post",
            data: { id: id, temp_idpenjualan: temp_idpenjualan },
            success: function (msg) {
                showloading("hide");
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                var idpelangganlama = msg.idpelangganlama;
                window.parent.closeModal();
                console.log(msg);

                if (Sukses == "Y") {
                    var data = msg.data;
                    window.parent.updateTotal(msg);
                } else {
                    window.cancelUpdateTotal(idpelangganlama, Pesan);
                }

            }
        });

    });

    $(document).on("click", "#addpelanggan", function (e) {
        var temp_id = $("#temp_id").val();

        var link = base_url + scope + "/Pelanggan/indexmini/" + temp_id;
        // window.location.href = linkedit;

        $('#isiiframe').attr('src', link);
        $("#modal_formini").modal({
            backdrop: "static",
            keyboard: false // to prevent closing with Esc button (if you want this too)
        });

    })

    function ieHPS(level, idspk, idtahapan, iditempekerjaan, id, idproyek) {
        //	$("#mainpanel").hide();//.animate({ width: "toggle" }, 350);
        showloading("show");
        var temp_id = $("#temp_id").val();
        $.ajax({
            url: base_url + scope + "/" + controller + "/ieHPS",
            cache: false,
            type: "post",
            data: { level: level, idspk: idspk, idtahapan: idtahapan, iditempekerjaan: iditempekerjaan, id: id, idproyek: idproyek },
            success: function (msg) {
                showloading("hide");
                getScripts(script_arr, function () {
                    // do something...
                });

                // var lebarscreen = $( window ).width() - ($( window ).width()* (30/100));

                // var tinggiscreen = $( window ).height()-150;


                // var link = base_url+"hq/Detailpekerjaan/indexmini"; //{ini nanti linknya berubah }
                // var showdata = "<iframe height='"+tinggiscreen+"' width='"+lebarscreen+"' src='"+link+"' style='border: none;'></iframe> ";
                // $("#body_formini").html(showdata);

                $('#isiiframe').attr('src', link);


                $("#modal_formini").modal({
                    backdrop: "static",
                    keyboard: false // to prevent closing with Esc button (if you want this too)
                });
            }
        });
    }

    $(document).on("click", ".ieapp", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        var level = $(this).data("level");
        var idspk = $(this).data("idspk");
        var idtahapan = $(this).data("idtahapan");
        var iditempekerjaan = $(this).data("iditempekerjaan");
        var id = $(this).data("id");
        var idproyek = $(this).data("idproyek");

        ieApp(level, idspk, idtahapan, iditempekerjaan, id, idproyek);
    });

    function ieApp(level, idspk, idtahapan, iditempekerjaan, id, idproyek) {
        //	$("#mainpanel").hide();//.animate({ width: "toggle" }, 350);
        showloading("show");
        var temp_id = $("#temp_id").val();
        $.ajax({
            url: base_url + scope + "/" + controller + "/ieApp",
            cache: false,
            type: "post",
            data: { level: level, idspk: idspk, idtahapan: idtahapan, iditempekerjaan: iditempekerjaan, id: id, idproyek: idproyek },
            success: function (msg) {
                showloading("hide");
                getScripts(script_arr, function () {
                    // do something...
                });

                // var lebarscreen = $( window ).width() - ($( window ).width()* (30/100));

                // var tinggiscreen = $( window ).height()-150;

                var link = base_url + "hq/Detailpekerjaan/indexmini";
                // var showdata = "<iframe height='"+tinggiscreen+"' width='"+lebarscreen+"' src='"+link+"' style='border: none;'></iframe> ";
                // $("#body_formini").html(showdata);

                $('#isiiframe').attr('src', link);


                $("#modal_formini").modal({
                    backdrop: "static",
                    keyboard: false // to prevent closing with Esc button (if you want this too)
                });
            }
        });
    }

    $(document).on("click", ".addkolomtabelsub", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        var idparent = $(this).data("id");
        var sub = $(this).data("sub");
        iEAddKolomSub("add", "", idparent, sub);
    });

    $(document).on("click", ".addkolomtabelsub", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        var idparent = $(this).data("id");
        var sub = $(this).data("sub");
        iEAddKolomSub("add", "", idparent, sub);
    });

    //editdetailsub

    $(document).on("click", ".editdetailsub", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        var iddetail = $(this).data("id");
        var idparent = $(this).data("idparent");
        var sub = $(this).data("sub");
        iEAddDetailSub("edit", iddetail, idparent, sub);
    });

    $(document).on("click", ".croppiesetting", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        var iddetail = $(this).data("id");
        var idparent = $(this).data("idparent");
        var sub = $(this).data("sub");
        ieAddCroppie("edit", iddetail, idparent, sub);
    });

    $(document).on("click", ".linksetting", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        var iddetail = $(this).data("id");
        var idparent = $(this).data("idparent");
        var sub = $(this).data("sub");
        ieLinkSetting("edit", iddetail, idparent, sub);
    });

    $(document).on("click", ".linkjointabel", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        var iddetail = $(this).data("id");
        var idparent = $(this).data("idparent");
        var sub = $(this).data("sub");
        ieLinkJoin("edit", iddetail, idparent, sub);
    });

    $(document).on("click", ".editdetail", function (e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        var iddetail = $(this).data("id");
        var jenis = $(this).data("jenis");
        iEAddDetail("edit", iddetail,jenis);
    });



    //editdetailbarangjasa
    $(document).on("click", ".addrow", function () {

    })

    // function iEAddDetail(action,id,ytpaket,idpaket,iddetailpaket,jenisitem) {
    // 	//	$("#mainpanel").hide();//.animate({ width: "toggle" }, 350);
    // 	showloading("show");
    // 	var temp_id = $("#temp_id").val();
    // 	$.ajax({
    //         url: base_url+scope + "/" +controller + "/iEAddDetail" ,
    // 		cache: false,
    // 		type: "post",
    //         data: { action: action, id:id, temp_id: temp_id,ytpaket:ytpaket,idpaket:idpaket,iddetailpaket:iddetailpaket,jenisitem:jenisitem},
    // 		success: function (msg) {
    //             showloading("hide");
    //             getScripts(script_arr, function () {
    //                 // do something...
    // 			});
    //             $("#" + body).html(msg);


    // 			$("#" + modal).modal({
    // 				backdrop: "static",
    // 				keyboard: false // to prevent closing with Esc button (if you want this too)
    // 			});
    // 		}
    // 	});
    // }


    // function iEAddDetail(action, id, ytpaket, idpaket, iddetailpaket, jenisitem) {
    //     //	$("#mainpanel").hide();//.animate({ width: "toggle" }, 350);
    //     showloading("show");
    //     var temp_id = $("#temp_id").val();
    //     $.ajax({
    //         url: base_url + scope + "/" + controller + "/iEAddDetail",
    //         cache: false,
    //         type: "post",
    //         data: { action: action, id: id, temp_id: temp_id, ytpaket: ytpaket, idpaket: idpaket, iddetailpaket: iddetailpaket, jenisitem: jenisitem },
    //         success: function (msg) {
    //             showloading("hide");
    //             getScripts(script_arr, function () {
    //                 // do something...
    //             });
    //             $("#" + body).html(msg);


    //             $("#" + modal).modal({
    //                 backdrop: "static",
    //                 keyboard: false // to prevent closing with Esc button (if you want this too)
    //             });
    //         }
    //     });
    // }
    function iEAddDetail(action, id, jenis, idpaket, iddetailpaket, jenisitem) {
        //	$("#mainpanel").hide();//.animate({ width: "toggle" }, 350);
        showloading("show");
        var temp_id = $("#temp_id").val();
        $.ajax({
            url: base_url + scope + "/" + controller + "/iEAddDetail",
            cache: false,
            type: "post",
            data: { action: action, id: id, temp_id: temp_id, jenis: jenis, idpaket: idpaket, iddetailpaket: iddetailpaket, jenisitem: jenisitem },
            success: function (msg) {
                showloading("hide");
                getScripts(script_arr, function () {
                    // do something...
                });
                $("#" + body).html(msg);


                $("#" + modal).modal({
                    backdrop: "static",
                    keyboard: false // to prevent closing with Esc button (if you want this too)
                });
            }
        });
    }

    function iEAddDetailSub(action, id, idparent, sub) {
        //	$("#mainpanel").hide();//.animate({ width: "toggle" }, 350);
        showloading("show");
        var temp_id = $("#temp_id").val();
        $.ajax({
            url: base_url + scope + "/" + controller + "/iEAddDetailSub",
            cache: false,
            type: "post",
            data: { action: action, id: id, temp_id: temp_id, idparent: idparent, sub: sub },
            success: function (msg) {
                showloading("hide");
                getScripts(script_arr, function () {
                    // do something...
                });
                $("#" + body).html(msg);


                $("#" + modal).modal({
                    backdrop: "static",
                    keyboard: false // to prevent closing with Esc button (if you want this too)
                });
            }
        });
    }

    function iEAddDetailSub2(action, id, temp_id, idjenisphoto) {
        //	$("#mainpanel").hide();//.animate({ width: "toggle" }, 350);
        showloading("show");
        $.ajax({
            url: base_url + scope + "/" + controller + "/iEAddDetailSub2",
            cache: false,
            type: "post",
            data: { action: action, id: id, temp_id: temp_id, idjenisphoto: idjenisphoto },
            success: function (msg) {
                showloading("hide");
                getScripts(script_arr, function () {
                    // do something...
                });
                $("#" + body).html(msg);


                $("#" + modal).modal({
                    backdrop: "static",
                    keyboard: false // to prevent closing with Esc button (if you want this too)
                });
            }
        });
    }


    function ieAddCroppie(action, id, idparent, sub) {
        //	$("#mainpanel").hide();//.animate({ width: "toggle" }, 350);
        showloading("show");
        var temp_id = $("#temp_id").val();
        $.ajax({
            url: base_url + scope + "/" + controller + "/ieAddCroppie",
            cache: false,
            type: "post",
            data: { action: action, id: id, temp_id: temp_id, idparent: idparent, sub: sub },
            success: function (msg) {
                showloading("hide");
                getScripts(script_arr, function () {
                    // do something...
                });
                $("#" + body).html(msg);


                $("#" + modal).modal({
                    backdrop: "static",
                    keyboard: false // to prevent closing with Esc button (if you want this too)
                });
            }
        });
    }

    function ieLinkSetting(action, id, idparent, sub) {
        //	$("#mainpanel").hide();//.animate({ width: "toggle" }, 350);
        showloading("show");
        var temp_id = $("#temp_id").val();
        $.ajax({
            url: base_url + scope + "/" + controller + "/ieLinkSetting",
            cache: false,
            type: "post",
            data: { action: action, id: id, temp_id: temp_id, idparent: idparent, sub: sub },
            success: function (msg) {
                showloading("hide");
                getScripts(script_arr, function () {
                    // do something...
                });
                $("#" + body).html(msg);


                $("#" + modal).modal({
                    backdrop: "static",
                    keyboard: false // to prevent closing with Esc button (if you want this too)
                });
            }
        });
    }
    function ieLinkJoin(action, id, idparent, sub) {
        //	$("#mainpanel").hide();//.animate({ width: "toggle" }, 350);
        showloading("show");
        var temp_id = $("#temp_id").val();
        $.ajax({
            url: base_url + scope + "/" + controller + "/ieLinkJoin",
            cache: false,
            type: "post",
            data: { action: action, id: id, temp_id: temp_id, idparent: idparent, sub: sub },
            success: function (msg) {
                showloading("hide");
                getScripts(script_arr, function () {
                    // do something...
                });
                $("#" + body).html(msg);


                $("#" + modal).modal({
                    backdrop: "static",
                    keyboard: false // to prevent closing with Esc button (if you want this too)
                });
            }
        });
    }

    $(".justlabel").css("height", "30px");
    $(".justlabelnya").css("font-weight", "bold!important");



    function iEAddKolomSub(action, id, idparent, sub) {
        //	$("#mainpanel").hide();//.animate({ width: "toggle" }, 350);
        showloading("show");
        var temp_id = $("#temp_id").val();
        $.ajax({
            url: base_url + scope + "/" + controller + "/iEAddKolomSub",
            cache: false,
            type: "post",
            data: { action: action, id: id, temp_id: temp_id, idparent: idparent, sub: sub },
            success: function (msg) {
                showloading("hide");
                getScripts(script_arr, function () {
                    // do something...
                });
                $("#" + body).html(msg);


                $("#" + modal).modal({
                    backdrop: "static",
                    keyboard: false // to prevent closing with Esc button (if you want this too)
                });
            }
        });
    }

    $(document).on("click", "." + edtbtntransaksi, function (e) {
        e.preventDefault();
        showloading("show");
        var temp_id = $(this).data("temp_id");
        var linkedit = base_url + scope + "/" + controller + "/explore/" + temp_id;
        window.location.href = linkedit;

    })

    $(document).on("click", ".detteamleader", function (e) {
        e.preventDefault();
        showloading("show");
        var temp_id = $(this).data("temp_id");
        var linkedit = base_url + scope + "/Areateam/explore/" + temp_id;
        window.location.href = linkedit;

    })

    $(document).on("click", ".multihargamultisatuan", function (e) {
        e.preventDefault();
        showloading("show");
        var idbarang = $(this).data("idbarang");
        var linkedit = base_url + scope + "/" + controller + "/multihargamultisatuan/" + idbarang;
        window.location.href = linkedit;

    })

    $(document).on("click", ".editlistpage", function (e) {
        e.preventDefault();
        showloading("show");
        var temp_id = $(this).data("temp_id");
        var temp_idmaster = $(this).data("temp_idmaster");
        var linkedit = base_url + scope + "/" + controller + "/explore/" + temp_id + "/" + temp_idmaster;
        window.location.href = linkedit;

    })

    $(document).on("click", ".editbarangecommerce", function (e) {
        e.preventDefault();
        showloading("show");
        var temp_id = $(this).data("temp_id");
        var temp_idmaster = $(this).data("temp_idmaster");
        var linkedit = base_url + scope + "/" + controller + "/explore/" + temp_id;
        window.location.href = linkedit;

    })

    $(document).on("click", ".realisasiorder", function (e) {
        e.preventDefault();
        showloading("show");
        var temp_id = $(this).data("temp_id");
        var nobuktiorder = $(this).data("nobukti");

        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/getRealisasi",
            cache: false,
            type: "post",
            data: { nobuktiorder: nobuktiorder, temp_id: temp_id },
            success: function (msg) {
                var sukses = msg.Sukses;
                var pesan = msg.Pesan;
                if (sukses == "Y") {
                    var temp_idhasil = msg.temp_id;
                    var linkedit = base_url + scope + "/Realisasi/explore/" + temp_idhasil;
                    window.location.href = linkedit;

                } else if (sukses == "T") {
                    showloading("hide");
                    tampilpesan(pesan);
                }
            }
        });
    })

    $(document).on("click", ".inputrealiasasi", function (e) {
        var idpaket = $(this).data("idpaket");
        var idsubkegiatan = $(this).data("idsubkegiatan");

        showloading("show");
        // var temp_id = $("#temp_id").val();
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/inforealisasi",
            cache: false,
            type: "post",
            data: { idsubkegiatan: idsubkegiatan, idpaket: idpaket },
            success: function (msg) {

                getScripts(script_arr, function () {
                    // do something...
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

    })

    $(document).on("click", ".addbelanja", function (e) {

        var idsubkegiatan = $(this).data("idsubkegiatan");
        var action = "add";

        iebelanja(action, idsubkegiatan);
    })

    function iebelanja(action, idsubkegiatan) {
        //	$("#mainpanel").hide();//.animate({ width: "toggle" }, 350);

        showloading("show");
        // var temp_id = $("#temp_id").val();
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/iebelanja",
            cache: false,
            type: "post",
            data: { action: "add", id: "", idsubkegiatan: idsubkegiatan },
            success: function (msg) {

                getScripts(script_arr, function () {
                    // do something...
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

    $(document).on("click", "#add_iepaket", function (e) {

        var idpaket = $(this).data("idpaket");
        var action = "add";
        var id = "";

        iepaket(action, idpaket, "");
    })

    $(document).on("click", ".editrealisasi", function (e) {

        var idpaket = $(this).data("idpaket");
        var action = "edit";
        var id = $(this).data("id");
        var status = $(this).data("status");
        if (status != "O") {
            swal("Gagal", "Status Sdh Approved, Tidak Bisa Edit", "warning");
        } else {
            iepaket(action, idpaket, id);
        }


    })



    function iepaket(action, iepaket, id) {
        //	$("#mainpanel").hide();//.animate({ width: "toggle" }, 350);

        showloading("show");
        // var temp_id = $("#temp_id").val();
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/iepaket",
            cache: false,
            type: "post",
            data: { action: action, id: id, idpaket: idpaket },
            success: function (msg) {

                getScripts(script_arr, function () {
                    // do something...
                });

                showloading("hide");
                $("#bodyRealisasi").html(msg);

                $("#modalRealisasi").modal({
                    backdrop: "static",
                    keyboard: false // to prevent closing with Esc button (if you want this too)
                });
            }
        });

        return false;
    }




    $(document).on("click", "#tutuphistorirealisasi", function (e) {
        $("#data-tabledet").DataTable().ajax.reload(null, false);
        $("#modalM7").modal("hide");
    })

    $(document).on("submit", "#saverealisasi", function (e) {
        e.preventDefault();
        var datanya = $("#saverealisasi").serialize();
        console.log(datanya);
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/saverealisasi",
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;


                showloading("hide");

                if (Sukses == "Y") {
                    $("#modalRealisasi").modal("hide");
                    $("#tabeldata").DataTable().ajax.reload(null, false);


                } else {
                    $.LoadingOverlay("hide");
                    swal("Gagal", Pesan, "warning");
                }
            }
        });

        return false;

    });

    $(document).on("click", ".hapusrealisasi", function (e) {
        var id = $(this).data("id");
        var item = $(this).data("item");
        var status = $(this).data("status");

        e.preventDefault();
        e.stopImmediatePropagation();

        if (status != "O") {
            swal("Gagal", "Status Sdh Approve, Tidak Bisa Hapus", "warning");
        } else {
            swal({
                title: "Anda Yakin?",
                text: "Hapus " + item + " ?!",
                icon: "warning",
                buttons: true,
                dangerMode: true
            }).then(willDelete => {
                if (willDelete) {
                    hapusrealisasi(id);
                } else {
                    swal("Data Anda Aman");
                }
            });

        }


    });

    function hapusrealisasi(id) {
        //showloading("show");
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/hapusrealisasi",
            cache: false,
            data: { id: id },
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;
                if (Sukses === "Y") {
                    showloading("hide");
                    $("#tabeldata").DataTable().ajax.reload(null, false);
                } else if (Sukses === "T") {
                    showloading("hide");
                    swal(Pesan, {
                        icon: "warning"
                    });
                }
            }
        });
    }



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

    function addM8() {
        //	$("#mainpanel").hide();//.animate({ width: "toggle" }, 350);

        showloading("show");
        var temp_id = $("#temp_id").val();
        $.ajax({
            url: base_url + "" + scope + "/" + controller + "/ieM8",
            cache: false,
            type: "post",
            data: { action: "add", id: "", temp_id: temp_id },
            success: function (msg) {

                getScripts(script_arr, function () {
                    // do something...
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

    //idkecamatan_instruktur
    //idkelurahan_instruktur

    //idkecamatan_x idkecamatan_x

    $("#idkecamatan_x").on("change", function (e) {
        var idkecamatan = $(this).val();
        $.LoadingOverlay("show");
        $.ajax({
            url: base_url + 'hq/Inputrental/getKelurahan',
            type: "POST",
            data: { idkecamatan: idkecamatan },
            success: function (msg) {
                $.LoadingOverlay("hide");
                var source = JSON.parse(msg);
                console.log(source);
                // $("#idtype").select2('data', null)
                $('#idkelurahan_x').html('').select2({ data: [{ id: '', text: '' }] });

                $("#idkelurahan_x").html('').select2({
                    data: source,
                    // dropdownParent: $('#modalM7'),
                    allowClear: true
                });

            }

        })
    })

    if (company_id == "AD TOUR") {
        $("#idkecamatan").on("change", function (e) {
            var idkecamatan = $(this).val();
            $.LoadingOverlay("show");
            $.ajax({
                url: base_url + 'hq/Inputrental/getKelurahan',
                type: "POST",
                data: { idkecamatan: idkecamatan },
                success: function (msg) {
                    $.LoadingOverlay("hide");
                    var source = JSON.parse(msg);
                    console.log(source);
                    // $("#idtype").select2('data', null)
                    $('#idkelurahan').html('').select2({ data: [{ id: '', text: '' }] });

                    $("#idkelurahan").html('').select2({
                        data: source,
                        // dropdownParent: $('#modalM7'),
                        allowClear: true
                    });

                }

            })
        })

    }



    $(document).on("change", "#idlamapakai", function (e) {
        cekLamaHari();
    })

    $(document).on("change", "#tglsewa", function (e) {
        cekLamaHari();
    })

    // $(document).on("keydown","#nik",function(e){
    //     var pjg = $(this).val().length;
    //     var nik = $(this).val();
    //     if(pjg==16){
    //         $.LoadingOverlay("show");
    //         $.ajax({
    //         url  : base_url+'hq/Inputrental/getNIK',
    //         type : "POST",
    //         data : {nik:nik},
    //         success : function(msg){
    //             console.log(msg);
    //             $.LoadingOverlay("hide");
    //             $("#namalengkap").val(msg.namalengkap);



    //         }

    //         })

    //     }
    // })

    function cekLamaHari() {
        var idlamahari = $("#idlamapakai").val();
        var tglsewa = $("#tglsewa").val();
        if (tglsewa != "" && idlamahari != "") {

            $.LoadingOverlay("show");
            $.ajax({
                url: base_url + 'hq/Inputrental/getLamaHari',
                type: "POST",
                data: { idlamahari: idlamahari, tglsewa: tglsewa },
                success: function (msg) {
                    console.log(msg);
                    $.LoadingOverlay("hide");
                    var tanggalkembali = msg.tanggalkembali;
                    console.log(tanggalkembali);
                    $("#tglkembali").val(tanggalkembali);
                }
            })
        }
    }


    $("#idpropinsi").on("change", function (e) {
        var idpropinsi = $(this).val();
        $.LoadingOverlay("show");
        $.ajax({
            url: base_url + 'hq/Inputrental/getKabupaten',
            type: "POST",
            data: { idpropinsi: idpropinsi },
            success: function (msg) {
                $.LoadingOverlay("hide");
                var source = JSON.parse(msg);
                console.log(source);
                $('#idkabupaten').html('').select2({ data: [{ id: '', text: '' }] });
                $("#idkabupaten").html('').select2({
                    data: source,
                    allowClear: true
                });
            }
        })
    })

    if (company_id == "AD TOUR") {
        $("#idkabupaten").on("change", function (e) {
            var idkabupaten = $(this).val();
            $.LoadingOverlay("show");
            $.ajax({
                url: base_url + 'hq/Inputrental/getKecamatan',
                type: "POST",
                data: { idkabupaten: idkabupaten },
                success: function (msg) {
                    $.LoadingOverlay("hide");
                    var source = JSON.parse(msg);
                    console.log(source);
                    $('#idkecamatan').html('').select2({ data: [{ id: '', text: '' }] });
                    $("#idkecamatan").html('').select2({
                        data: source,
                        allowClear: true
                    });

                }

            })
        })

        $("#idkecamatan").on("change", function (e) {
            var idkecamatan = $(this).val();
            $.LoadingOverlay("show");
            $.ajax({
                url: base_url + 'hq/Inputrental/getKelurahan',
                type: "POST",
                data: { idkecamatan: idkecamatan },
                success: function (msg) {
                    $.LoadingOverlay("hide");
                    var source = JSON.parse(msg);
                    console.log(source);
                    // $("#idtype").select2('data', null)
                    $('#idkelurahan').html('').select2({ data: [{ id: '', text: '' }] });

                    $("#idkelurahan").html('').select2({
                        data: source,
                        // dropdownParent: $('#modalM7'),
                        allowClear: true
                    });

                }

            })
        })

    }






    $(document).on('click', '[data-click="change-bg"]', function (e) {
        e.preventDefault();
        var targetImage = '[data-id="login-cover-image"]';
        var targetImageSrc = 'url(' + $(this).attr('data-img') + ')';

        $(targetImage).css('background-image', targetImageSrc);
        $('[data-click="change-bg"]').closest('li').removeClass('active');
        $(this).closest('li').addClass('active');
    });

    $('#loginform').attr('autocomplete', 'off');

    $(document).on("click", ".setmenu", function (e) {
        var idmenu = $(this).data("id");
        var href = $(this).data("href");
        var cfd = $(this).data("cfd");

        $.ajax({
            url: base_url + "Auth/setMenu",
            type: "POST",
            data: { idmenu: idmenu, cfd: cfd, action: "add" },
            success: function (msg) {
                location.href = href;
            }
        });
    });

    $(document).on("click", "#shpassword", function (e) {
        e.preventDefault();
        e.stopPropagation();
        var attrnya = $("#password").attr("type");
        if (attrnya == "password") {
            $("#password").attr("type", "text");
        } else {
            $("#password").attr("type", "password");
        }

    })

    $(document).on("click", "#daftarundian", function (e) {
        var link = base_url + "hq/Inputnomorundian";
        window.location.href = link;

    })

    $(document).on("click", "#order", function (e) {
        e.preventDefault();
        e.stopPropagation();
        loadingOnKomponen("show", "order");
        $.ajax({
            url: base_url + "Auth/cektempid",
            type: "POST",
            data: {},
            cache: false,
            success: function (result) {
                console.log(result);
                loadingOnKomponen("hide", "order");
                var temp_id = result.temp_id;
                var link = base_url + "hq/Inputrental/explore/" + temp_id;
                window.location.href = link;

                // loginAction(result);
            }
        })

    })

    var url_home = "";

    $(document).on("click", "#checklogin", function (e) {
        e.preventDefault();
        e.stopPropagation();
        var pass = $("#password").val();
        var user = $("#username").val();
        if (user == "") {
            tampilpesan("Username tidak boleh Kosong", "error");
        } else if (pass == "") {
            tampilpesan("Password tidak boleh Kosong", "error");
        } else {
            $("#password").val("");
            $("#password_entry").val(pass);
            loadingOnKomponen("show", "checklogin");
            $.ajax({
                url: base_url + "Auth/login",
                type: "POST",
                data: { username: user, password: pass },
                cache: false,
                success: function (result) {
                    url_home = result.url_home;
                    // alert(url_home);
                    loadingOnKomponen("hide", "checklogin");
                    loginAction(result);
                }
            })
        }

    })

    $(document).on("keypress", ".go", function (e) {
        if (e.which == 13) {
            e.preventDefault();
            var akhir = $(this).data("akhir");
            if (akhir === "T") {
                naikturun(this.tabIndex, "turun");
            } else if (akhir === "Y") {
                if ($("#" + btnSubmitID).length > 0) {
                    $("#" + btnSubmitID).trigger("click");
                } else {
                    $("#" + btnsubmit_detail).trigger("click");
                }

            }
        }
    });

    $(document).on("keypress", "#password", function (e) {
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

    $(document).on("click", ".selscope", function (e) {
        e.preventDefault();
        e.stopPropagation();
        var Scope = $(this).data("scope");
        goScope(Scope, "");

    })
    //pilihstore
    $(document).on("change", "#pilihstore", function (e) {
        e.preventDefault();
        e.stopPropagation();
        var Scope = "store";
        var iddivisi = $(this).val();
        goScope(Scope, iddivisi);

    })

    function loginAction(result) {
        var Sukses = result.Sukses;
        var Pesan = result.Pesan;
        if (Sukses == "T") {
            tampilpesan(Pesan, "error");
        } else if (Sukses == "Y") {
            var PilihScope = result.PilihScope;
            var Scope = result.Scope;
            var newpassword = result.session.newpassword;

            if (PilihScope == "Y") {
                showScopeOpsi();
                $("#scopehq").attr("tabindex", -1).focus();
            } else {
                var IdDivisi = result.IdDivisi;
                goScope(Scope, IdDivisi,newpassword);
            }
        }
    }

    $("#uploadbarang").filestyle();

    $('#uploadbarang').on("change", function () {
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
                url: base_url + "hq/Barang/uploadcsv",
                dataType: 'text', // what to expect back from the PHP script, if anything
                cache: false,
                contentType: false,
                processData: false,
                data: form_data,
                type: 'post',
                success: function (msg) {
                    var hasil = JSON.parse(msg);
                    var Sukses = hasil.Sukses;
                    var Pesan = hasil.Pesan;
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

    function loadingOnKomponen(action, id) {
        $("#" + id).LoadingOverlay(action);
    }

    function showloading(action) {
        $.LoadingOverlay(action, {
            image: "",
            fontawesome: "fa fa-cog fa-spin"
        });
    }

    $(document).on("click", "#pindahdivisi", function (e) {
        e.preventDefault();
        showScopeOpsi();

    })

    // loadingWithProgress();

    function loadingWithProgress() {
        $.LoadingOverlay("show", {
            image: "",
            progress: true
        });
        var count = 0;
        var interval = setInterval(function () {
            if (count >= 100) {
                clearInterval(interval);
                $.LoadingOverlay("hide");
                return;
            }
            count += 10;
            $.LoadingOverlay("progress", count);
        }, 300);
    }

    function showScopeOpsi() {
        console.log("show divisi opsi");
        $("#opsiscope").modal({
            backdrop: "static",
            keyboard: false // to prevent closing with Esc button (if you want this too)
        });
    }

    

    function goScope(Scope, iddivisi,newpassword) {
        //HQ
        //HS
        // store + i
        if (Scope == "hq" || Scope == "hs") {
            $.ajax({
                url: base_url + "Auth/sessionscope",
                type: "POST",
                data: { scope: Scope },
                success: function (result) {
                    if (result.Sukses) {

                        if(newpassword=="Y"){
                            window.location.href = base_url + "hq/Newpassword" ;
                        }else{
                            window.location.href = base_url + "" + url_home;
                        }

                    }
                }
            })

        } else if (Scope == "store") {
            $.ajax({
                url: base_url + "Auth/sessiondivisi",
                type: "POST",
                data: { iddivisi: iddivisi },
                success: function (result) {
                    if (result.Sukses) {
                        if (company_id == "ADTOUR") {
                            window.location.href = base_url + "" + Scope + "/Inputrental";
                        } else {
                            window.location.href = base_url + "" + Scope + "/Home";
                        }
                    }
                }
            })

        }


    }
    $('.selectpicker').selectpicker('render');

    $('.formatmoney').divide({
        delimiter: '.',
        divideThousand: true,
        delimiterRegExp: /[\.\,\s]/g
    });

    $(function () {
        $("[rel='tooltip']").tooltip();
    });

    $("body").tooltip({ selector: '[data-toggle=tooltip]' });


    function tampilpesan(text, style) {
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
            data: { id: id, action: "edit" },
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

