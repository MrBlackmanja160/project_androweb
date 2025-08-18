var getTabel = function (base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller = String(Master.controller);
    var rightkolom = Master.rightkolom;
    console.log(rightkolom);
    var awal = "ya";

    $("#bulan").datepicker({
        todayHighlight: true,
        autoclose: true,
        format: "yyyy-mm",
        viewMode: "months",
        minViewMode: "months",
        orientation: "bottom",
        onSelect: function (dateText) {

        }
    }).on("change", function () {
        if (awal == "tidak") {

            hutang();
        }

    });

    $("#bulan").datepicker().datepicker("setDate", new Date());

    hutang();

    $(document).on("change", "#lokasinya", function (e) {

    })

    function getDetailHutang(jenis) {
        var bulan = $("#bulan").val();
        var iddivisi = $("#lokasinya").val();
        showloading("show");

        $.ajax({
            type: "POST",
            url: base_url + "" + scope + "/" + controller + "/getDetailHutang",
            data: { bulan: bulan, iddivisi: iddivisi, jenis: jenis },
            success: function (msg) {
                if(jenis=="produksi"){
                    $("#namaakun").val(msg.namaakun);
                    $("#s_awalhut").val(msg.s_awalhut);
                    $("#h_masuk").val(msg.h_masuk);
                    $("#h_keluar").val(msg.h_keluar);
                    $("#s_akhirhut").val(msg.s_akhirhut);
                }else{
                    $("#namaakun2").val(msg.namaakun);
                    $("#s_awalhut2").val(msg.s_awalhut);
                    $("#h_masuk2").val(msg.h_masuk);
                    $("#h_keluar2").val(msg.h_keluar);
                    $("#s_akhirhut2").val(msg.s_akhirhut);
                }
                showloading("hide");
                //load tabel 
                tampilDetailTabel(jenis);

            }
        });

    }

    function tampilDetailTabel(jenis){
        var tabelMasuk = "";
        var tabelKeluar = "";
        var bulan = $("#bulan").val();
        var lokasi = $("#lokasinya").val();

        if(jenis=="produksi"){
             tabelMasuk = "tabelProduksiHutangMasuk";
             tabelKeluar = "tabelProduksiBayarHutangMasuk";
        }else{
             tabelMasuk = "tabelNonProduksiHutangMasuk";
             tabelKeluar = "tabelNonProduksiBayarHutangMasuk";
        }

        if ($.fn.DataTable.isDataTable("#" + tabelMasuk)) {
            $("#" + tabelMasuk).DataTable().destroy();
        }

        if (!$.fn.DataTable.isDataTable("#" + tabelMasuk)) {
            var table = $("#" + tabelMasuk).DataTable({
                dom: yAdd == "Y" ? '<"#add">frtp' : 'frtp',
                buttons: [
                    { extend: 'copy', className: 'btn-sm' },
                    { extend: 'csv', className: 'btn-sm' },
                    { extend: 'excel', className: 'btn-sm' },
                    { extend: 'pdf', className: 'btn-sm' },
                    { extend: 'print', className: 'btn-sm' }
                ],
                "paging": false,
                // responsive: true,
                autoFill: true,
                colReorder: false,
                keys: false,
                rowReorder: false,
                select: true,
                columnDefs: [

                    {
                        targets: [0], // your case first column
                        className: "text-center"
                    },
                    {
                        targets: [4,5], // your case first column
                        className: "text-right"
                    }
                ],
                processing: true, //Feature control the processing indicator.
                serverSide: true, //Feature control DataTables' server-side processing mode.
                order: [], //Initial no order.

                // Load data for the table's content from an Ajax source
                ajax: {
                    url: base_url + scope + "/Hutangoutletmasuk/ajax_list/" + bulan + "/" + lokasi+ "/" + jenis,
                    type: "POST",
                    cache: true
                },
                "initComplete": function (settings, json) {
                    showloading("hide");

                    // var tot_hutproduksi = json.tot_hutproduksi;
                    // var tot_hutnonproduksi = json.tot_hutnonproduksi;

                    // $("#tot_hutproduksi").html("<b>" + tot_hutproduksi + "</b>");
                    // $("#tot_hutnonproduksi").html("<b>" + tot_hutnonproduksi + "</b>");
                    // getDetailHutang("produksi");
                    // call your function here
                }
            });
        }

        if ($.fn.DataTable.isDataTable("#" + tabelKeluar)) {
            $("#" + tabelKeluar).DataTable().destroy();
        }

        if (!$.fn.DataTable.isDataTable("#" + tabelKeluar)) {
            var table = $("#" + tabelKeluar).DataTable({
                dom: yAdd == "Y" ? '<"#add">frtp' : 'frtp',
                buttons: [
                    { extend: 'copy', className: 'btn-sm' },
                    { extend: 'csv', className: 'btn-sm' },
                    { extend: 'excel', className: 'btn-sm' },
                    { extend: 'pdf', className: 'btn-sm' },
                    { extend: 'print', className: 'btn-sm' }
                ],
                "paging": false,
                // responsive: true,
                autoFill: true,
                colReorder: false,
                keys: false,
                rowReorder: false,
                select: true,
                columnDefs: [

                    {
                        targets: [0], // your case first column
                        className: "text-center"
                    },
                    {
                        targets: [4,5], // your case first column
                        className: "text-right"
                    }
                ],
                processing: true, //Feature control the processing indicator.
                serverSide: true, //Feature control DataTables' server-side processing mode.
                order: [], //Initial no order.

                // Load data for the table's content from an Ajax source
                ajax: {
                    url: base_url + scope + "/Hutangoutletkeluar/ajax_list/" + bulan + "/" + lokasi+ "/" + jenis,
                    type: "POST",
                    cache: true
                },
                "initComplete": function (settings, json) {
                    showloading("hide");

                    // var tot_hutproduksi = json.tot_hutproduksi;
                    // var tot_hutnonproduksi = json.tot_hutnonproduksi;

                    // $("#tot_hutproduksi").html("<b>" + tot_hutproduksi + "</b>");
                    // $("#tot_hutnonproduksi").html("<b>" + tot_hutnonproduksi + "</b>");
                    // getDetailHutang("produksi");
                    // call your function here
                }
            });
        }

    }

    $(document).on("change","#lokasinya",function(e){
        getDetailHutang("produksi");
        getDetailHutang("nonproduksi");
    })

    function hutang() {
        showloading("show");
        awal = "tidak";
        idTabel = String(Master.idTabel);
        var bulan = $("#bulan").val();
        console.log(idTabel);

        if ($.fn.DataTable.isDataTable("#" + idTabel)) {
            $("#" + idTabel).DataTable().destroy();
        }

        if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
            var table = $("#" + idTabel).DataTable({
                dom: yAdd == "Y" ? '<"#add">frtp' : 'frtp',
                buttons: [
                    { extend: 'copy', className: 'btn-sm' },
                    { extend: 'csv', className: 'btn-sm' },
                    { extend: 'excel', className: 'btn-sm' },
                    { extend: 'pdf', className: 'btn-sm' },
                    { extend: 'print', className: 'btn-sm' }
                ],
                "paging": false,
                // responsive: true,
                autoFill: true,
                colReorder: false,
                keys: false,
                rowReorder: false,
                select: true,
                columnDefs: [

                    {
                        targets: [0], // your case first column
                        className: "text-center"
                    },
                    {
                        targets: [2, 3], // your case first column
                        className: "text-right"
                    }
                ],
                processing: true, //Feature control the processing indicator.
                serverSide: true, //Feature control DataTables' server-side processing mode.
                order: [], //Initial no order.

                // Load data for the table's content from an Ajax source
                ajax: {
                    url: base_url + scope + "/" + controller + "/ajax_list/" + bulan,
                    type: "POST",
                    cache: true
                },
                "initComplete": function (settings, json) {
                    showloading("hide");

                    var tot_hutproduksi = json.tot_hutproduksi;
                    var tot_hutnonproduksi = json.tot_hutnonproduksi;

                    $("#tot_hutproduksi").html("<b>" + tot_hutproduksi + "</b>");
                    $("#tot_hutnonproduksi").html("<b>" + tot_hutnonproduksi + "</b>");
                    getDetailHutang("produksi");
                    getDetailHutang("nonproduksi");
                    // call your function here
                }
            });
        }

    }

    function showloading(action) {
        $.LoadingOverlay(action, {
            image: "",
            fontawesome: "fa fa-cog fa-spin"
        });
    }




}



var Tabel = function () {
    "use strict";
    return {
        //main function
        init: function (base_url) {
            getTabel(base_url);
        }
    };
}();