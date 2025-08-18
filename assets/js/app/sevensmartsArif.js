/*
Template Name: Color Admin - Responsive Admin Dashboard Template build with Twitter Bootstrap 4
Version: 4.3.0
Author: Sean Ngu
Website: http://www.seantheme.com/color-admin-v4.3/admin/
*/

var handleSystemArif = function (base_url) {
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
        base_url + "assets/dropzone/dist/dropzone.js",
        base_url + "assets/js/jquery.simplecolorpicker.js",
        base_url + "assets/js/bootstrap-colorpicker.min.js",
        base_url + "assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js",

        base_url + "assets/js/demo/render.highlight.js",
    ];

    $(document).on("click",".btnapprove",function(e){
        e.preventDefault();
       
        var id = $(this).data("id");
        // var idmember = $(this).data("idmember");
        swal({
            title: "Proses Approved ?",
            text: "Lanjutkan?!",
            icon: "warning",
            buttons: true,
            dangerMode: true
        }).then(goApproved => {
            if (goApproved) {
                 // showloading("show");
                $.ajax({
                    url: base_url + "" + scope + "/" + controller + "/aksiApprove",
                    type: "post",
                    data : {idorder : id},
                    success: function (msg) {
                        showloading("show");
                        // var linkedit = base_url+"" + scope + "/" +controller;
                        // window.location.href = linkedit;
                    }
                })
            } else {
                swal("Data Belum di Approve");
            }
        });
    });

    $(document).on("submit", "#" + id_form, function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        $("#" + btnSubmitID).prop("disabled", true);
        var datanya = $("#" + id_form).serialize();
        sendsubmit(datanya, "simpan");
        // alert("ini "+datanya);

    });

    function sendsubmit(datanya, mode) {
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + controller + "/" + con_save,
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                if (Sukses == "Y") {

                    showloading("hide");
                    // swal("Sucess", Pesan, "success");
                    $.LoadingOverlay("hide");
                    // var temp_id = msg.temp_id;
                    var linkotp = base_url + "verifiotp";
                    window.location.href = linkotp;


                } else {

                    $("#" + btnSubmitID).prop("disabled", false);
                    showloading("hide");
                    tampilpesan(Pesan, "warning");
                }
            }
        });
        return false;
    }


    $('#satu,#dua,#tiga,#empat').keyup(function (e) {
        if ($(this).val().length == $(this).attr('maxlength'))
            $(this).next(':input').focus()
    });

    $(document).on("submit", "#formOtp", function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        $("#btnOtp").prop("disabled", true);
        var datanya = $("#formOtp").serialize();
        var idbrand = $("#idbrand").val();
        // sendsubmit(datanya,"simpan");
        // alert("ini "+email);
        showloading("show");
        $.ajax({
            type: "POST",
            url: base_url + controller + "/verifikasiKode",
            data: datanya,
            success: function (msg) {
                var Sukses = msg.Sukses;
                var Pesan = msg.Pesan;

                if (Sukses == "Y") {

                    showloading("hide");
                    // swal("Sucess", Pesan, "success");
                    $.LoadingOverlay("hide");
                   
                    var linkotp = base_url;
                    window.location.href = linkotp;


                } else {

                    $("#" + btnSubmitID).prop("disabled", false);
                    showloading("hide");
                    tampilpesan(Pesan, "warning");
                }
            }
        });
        return false;

    });


    $(document).on("click",".detailbarangecommerce",function(e){
        var idbarang = $(this).data("idbarang");
        var mode = "daribarang";
        var control = $(this).data("control");

        window.open(base_url + "hq" + "/"+control+"/detailbarang/"+idbarang,"_blank"); 

    })

    $(document).on("click","#btnLogin",function(e){
        e.preventDefault();
        e.stopPropagation();
        // alert("masuk");
        var pass = $("#password").val();
        var user = $("#username").val();
        if(user==""){
            tampilpesan("Username tidak boleh Kosong","error");
        }else if(pass==""){
            tampilpesan("Password tidak boleh Kosong","error");
        }else{
            $("#password").val("");
            $("#password_entry").val(pass);
            loadingOnKomponen("show","btnLogin");
            $.ajax({
                url : base_url+controller+"/authlogin",
                type : "POST",
                data : {username:user,password:pass},
                cache : false,
                success : function(msg){
                    var Sukses = msg.Sukses;
                    var Pesan = msg.Pesan;
                    if (Sukses == "Y") {

                        showloading("hide");
                        // swal("Sucess", Pesan, "success");
                        $.LoadingOverlay("hide");
                       
                        var linkotp = base_url;
                        window.location.href = linkotp;
    
    
                    } else {
    
                        loadingOnKomponen("hide","btnLogin");
                        tampilpesan(Pesan, "warning");
                        // showloading("hide");
                    }
                }
            })
        }

    });

    $(document).on("click", ".sethargajualecommerce", function(e) {
		e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        showloading("show");
		//$("#mainpanel").hide(); //.animate({ width: "toggle" }, 350);
        var id = $(this).data("id");
		//console.log(id);
		$.ajax({
			url: base_url + "" + scope + "/Databarangecommerce/sethargajual",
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
    
    $(document).on("click", ".setsatuanjualeccomerce", function(e) {
		e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        showloading("show");
		//$("#mainpanel").hide(); //.animate({ width: "toggle" }, 350);
        var id = $(this).data("id");
		//console.log(id);
		$.ajax({
			url: base_url + "" + scope + "/Databarangecommerce/setsatuanjual",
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

    function loginAction(result) {
        var Sukses = result.Sukses;
        var Pesan = result.Pesan;
        if (Sukses == "T") {
            tampilpesan(Pesan, "error");
        } else if (Sukses == "Y") {
            var PilihScope = result.PilihScope;
            var Scope = result.Scope;

            if (PilihScope == "Y") {
                showScopeOpsi();
                $("#scopehq").attr("tabindex", -1).focus();
            } else {
                var IdDivisi = result.IdDivisi;
                goScope(Scope, IdDivisi);
            }
        }
    }

    function loadingOnKomponen(action, id) {
        $("#" + id).LoadingOverlay(action);
    }

    function showloading(action) {
        $.LoadingOverlay(action, {
            image: "",
            fontawesome: "fa fa-cog fa-spin"
        });
    }

    function tampilpesan(text, style) {
        swal({
            title: 'Information',
            text: text,
            icon: style
        });
    }



};

var SevensmartsArif = function () {
    "use strict";
    return {
        //main function
        init: function (base_url) {
            handleSystemArif(base_url);
        }
    };
}();

