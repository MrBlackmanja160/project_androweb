var getTabel = function (base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller = String(Master.controller);
    var awal = "ya";

    idTabel = String(Master.idTabel);

    $("#bulan").datepicker().datepicker("setDate", new Date());

    $(document).ready(function () {
        $('#idsales_asdivisi').select2();
    });
    $(document).on("change", "#idsales_asdivisi", function (e) {
        var idsales_asdivisi = $('#idsales_asdivisi').val();
        gotabel(idsales_asdivisi);
    });

    // ==========================
    // HELPER: pastikan script PNG termuat
    // ==========================
    var pngHelperReady = false;

    function ensurePngHelper(callback) {
        if (pngHelperReady &&
            window.LaporanfotoactivitysmdPNG &&
            typeof window.LaporanfotoactivitysmdPNG.goPNG === "function") {

            if (typeof window.LaporanfotoactivitysmdPNG.init === "function") {
                window.LaporanfotoactivitysmdPNG.init(base_url);
            }
            callback();
            return;
        }

        var scripts = document.getElementsByTagName("script");
        var pngUrl = null;

        for (var i = 0; i < scripts.length; i++) {
            var src = scripts[i].getAttribute("src") || "";
            if (!src) continue;

            var qIndex   = src.indexOf("?");
            var cleanSrc = (qIndex === -1) ? src : src.substring(0, qIndex);
            var query    = (qIndex === -1) ? ""  : src.substring(qIndex);

            if (cleanSrc.indexOf("tabelLaporanfotoactivitysmd.js") !== -1) {
                var basePath = cleanSrc.replace("tabelLaporanfotoactivitysmd.js", "");
                pngUrl = basePath + "tabelLaporanfotoactivitysmdpng.js" + query;
                break;
            }
        }

        if (!pngUrl) {
            alert("Tidak bisa menemukan lokasi tabelLaporanfotoactivitysmdpng.js");
            return;
        }

        $.getScript(pngUrl)
            .done(function () {
                pngHelperReady = true;
                if (window.LaporanfotoactivitysmdPNG &&
                    typeof window.LaporanfotoactivitysmdPNG.init === "function") {
                    window.LaporanfotoactivitysmdPNG.init(base_url);
                }
                callback();
            })
            .fail(function () {
                alert("Gagal memuat script PNG: " + pngUrl);
            });
    }

    function gotabel(filter) {
        awal = "tidak";
        $.LoadingOverlay("show");

        if ($.fn.DataTable.isDataTable("#" + idTabel)) {
            $("#" + idTabel).DataTable().destroy();
        }

        if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
            var table = $("#" + idTabel).DataTable({
                searchDelay: 500,
                dom: yAdd == "Y" ? 'Bfrtip' : 'Bfrtip',
                paging: true,
                buttons: [
                    { extend: 'copy', className: 'btn-sm' },
                    { extend: 'csv', className: 'btn-sm' },
                    { extend: 'excel', className: 'btn-sm' }, 
                    { extend: 'pdf', className: 'btn-sm' },
                    {
                        text: 'PNG',
                        className: 'btn-sm',
                        action: function (e, dt, node, config) {
                            ensurePngHelper(function () {
                                if (window.LaporanfotoactivitysmdPNG &&
                                    typeof window.LaporanfotoactivitysmdPNG.goPNG === "function") {

                                    window.LaporanfotoactivitysmdPNG.goPNG(dt);
                                } else {
                                    alert("Export PNG belum siap.");
                                }
                            });
                        }
                    },
                    { extend: 'print', className: 'btn-sm' }
                ],
                pageLength: 100,
                responsive: false,
                autoFill: true,
                colReorder: false,
                keys: false,
                rowReorder: false,
                select: true,
                processing: true,
                serverSide: true,
                order: [],
                ajax: {
                    url: base_url + scope + "/" + controller + "/ajax_list",
                    type: "POST",
                    cache: true,
                    data: filter,
                },
                initComplete: function (settings, json) {
                    $.LoadingOverlay("hide");

                    var api = this.api();
                    var excelBtn = api.button('.buttons-excel');

                    if (excelBtn && excelBtn.length) {
                        excelBtn.action(function (e, dt, node, config) {
                            e.preventDefault();
                            goExcelGrid();
                        });
                    }
                }
            });
        }
    }

    function goExcel() {
        var form = $("#formcinta");
        form.attr("action", base_url + scope + "/" + controller + "/printData/");
        form.attr("method", "POST");

        form.html('');

        let filter = {
            datefrom: $("#date-from").val(),
            dateto: $("#date-to").val(),
            idregional: FilterRegional.val(),
            idarea: FilterArea.val(),
            idteamleader: FilterTeamLeader.val(),
            idsales: FilterSales.val(),
            opsitampil: OpsiTampil,
            idprovinsi: FilterProvinsi.val(),
            idkabupaten: FilterKabupaten.val(),
            idkecamatan: FilterKecamatan.val(),
            idkelurahan: FilterKelurahan.val(),
            idjenisphoto: FilterJenisPhoto.val(),
            excelfoto: $("#excel-foto").is(":checked"),
        };

        form.submit(function (eventObj) {
            form.html('');
            for (var key in filter) {
                $("<input />").attr("type", "hidden")
                    .attr("name", key)
                    .attr("value", filter[key])
                    .appendTo(form);
            }
            return true;
        });

        form.submit();
    }

    function goExcelGrid() {
        var form = $("#formcinta");
        form.attr("action", base_url + scope + "/" + controller + "/printDataExcel");
        form.attr("method", "POST");

        form.html('');

        let filter = {
            datefrom: $("#date-from").val(),
            dateto: $("#date-to").val(),
            idregional: FilterRegional.val(),
            idarea: FilterArea.val(),
            idteamleader: FilterTeamLeader.val(),
            idsales: FilterSales.val(),
            opsitampil: OpsiTampil,
            idprovinsi: FilterProvinsi.val(),
            idkabupaten: FilterKabupaten.val(),
            idkecamatan: FilterKecamatan.val(),
            idkelurahan: FilterKelurahan.val(),
            idjenisphoto: FilterJenisPhoto.val()
        };

        form.submit(function (eventObj) {
            form.html('');
            for (var key in filter) {
                $("<input />").attr("type", "hidden")
                    .attr("name", key)
                    .attr("value", filter[key])
                    .appendTo(form);
            }
            return true;
        });

        form.submit();
    }

    $(document).on("click", "#goexcel", function (e) {
        goExcel();      // tombol lama tetap ke printData()
    });

    function showloading(action) {
        $.LoadingOverlay(action, {
            image: "",
            fontawesome: "fa fa-cog fa-spin"
        });
    }

    // ------------------
    // BOKI
    // ------------------
    let dateInitialized = false;

    let FilterDateFrom = $("#date-from");
    let FilterDateTo = $("#date-to");
    let FilterJenisPhoto = $("#jenis-photo");

    let FilterRegional = $("#regional");
    let FilterArea = $("#area");
    let FilterTeamLeader = $("#team-leader");
    let FilterSales = $("#sales");

    let FilterProvinsi = $("#idprovinsi");
    let FilterKabupaten = $("#idkabupaten");
    let FilterKecamatan = $("#idkecamatan");
    let FilterKelurahan = $("#idkelurahan");
    let OpsiTampil = "team";

    // Datepickers
    FilterDateFrom.datepicker({
        todayHighlight: true,
        autoclose: true,
        format: "yyyy-mm-dd",
    }).on("changeDate", function (e) {
        if (!dateInitialized) return;
        filter();
    });

    FilterDateTo.datepicker({
        todayHighlight: true,
        autoclose: true,
        format: "yyyy-mm-dd",
    }).on("changeDate", function (e) {
        if (!dateInitialized) return;
        filter();
    });

    $(function () {
        $('input:radio[name="opsitampil"]').change(function () {
            if ($(this).val() == '1') {
                $("#contentTeam").css("display", "flex");
                $("#contentWilayah").css("display", "none");
                OpsiTampil = "team";
            } else {
                $("#contentTeam").css("display", "none");
                $("#contentWilayah").css("display", "flex");
                OpsiTampil = "wilayah";
            }
        });
    });

    let initialDateFrom = new Date();
    initialDateFrom.setMonth(initialDateFrom.getMonth());
    initialDateFrom.setDate("1");

    FilterDateFrom.datepicker("setDate", initialDateFrom);
    FilterDateTo.datepicker("setDate", new Date());
    dateInitialized = true;

    FilterRegional.select2({
        width: "100%",
        ajax: {
            method: "POST",
            url: base_url + scope + "/" + controller + "/getRegional",
            dataType: "json",
            delay: 250,
            data: function (params) {
                var query = {
                    q: params.term,
                    datefrom: FilterDateFrom.val(),
                    dateto: FilterDateTo.val(),
                }
                return query;
            }
        },
        placeholder: "Cari Regional",
        allowClear: true
    }).change(function () {
        OpsiTampil = "team";
        FilterArea.empty();
        FilterTeamLeader.empty();
        FilterSales.empty();
        filter();
    });

    FilterArea.select2({
        width: "100%",
        ajax: {
            method: "POST",
            url: base_url + scope + "/" + controller + "/getArea",
            dataType: "json",
            delay: 250,
            data: function (params) {
                var query = {
                    q: params.term,
                    datefrom: FilterDateFrom.val(),
                    dateto: FilterDateTo.val(),
                    idregional: FilterRegional.val() ? FilterRegional.val() : "none",
                }
                return query;
            }
        },
        placeholder: "Cari Area",
        allowClear: true
    }).change(function () {
        OpsiTampil = "team";
        FilterTeamLeader.empty();
        FilterSales.empty();
        filter();
    });

    FilterTeamLeader.select2({
        width: "100%",
        ajax: {
            method: "POST",
            url: base_url + scope + "/" + controller + "/getTeamLeader",
            dataType: "json",
            delay: 250,
            data: function (params) {
                var query = {
                    q: params.term,
                    datefrom: FilterDateFrom.val(),
                    dateto: FilterDateTo.val(),
                    idarea: FilterArea.val() ? FilterArea.val() : "none",
                }
                return query;
            }
        },
        placeholder: "Cari Team Leader",
        allowClear: true
    }).change(function () {
        OpsiTampil = "team";
        FilterSales.empty();
        filter();
    });

    FilterSales.select2({
        width: "100%",
        ajax: {
            method: "POST",
            url: base_url + scope + "/" + controller + "/getSales",
            dataType: "json",
            delay: 250,
            data: function (params) {
                var query = {
                    q: params.term,
                    datefrom: FilterDateFrom.val(),
                    dateto: FilterDateTo.val(),
                    idteamleader: FilterTeamLeader.val() ? FilterTeamLeader.val() : "none",
                }
                return query;
            }
        },
        placeholder: "Cari Sales",
        allowClear: true
    }).change(function () {
        OpsiTampil = "team";
        filter();
    });

    FilterProvinsi.select2({
        width: "100%",
        ajax: {
            method: "POST",
            url: base_url + "Tools" + "/getProvinsi",
            dataType: "json",
            delay: 250,
            data: function (params) {
                var query = { q: params.term };
                return query;
            }
        },
        placeholder: "Cari Provinsi",
        allowClear: true
    }).change(function () {
        OpsiTampil = "wilayah";
        FilterKabupaten.empty();
        FilterKecamatan.empty();
        FilterKelurahan.empty();
        filter();
    });

    FilterKabupaten.select2({
        width: "100%",
        ajax: {
            method: "POST",
            url: base_url + "Tools" + "/getKabupaten",
            dataType: "json",
            delay: 250,
            data: function (params) {
                var query = {
                    q: params.term,
                    idprovinsi: FilterProvinsi.val() ? FilterProvinsi.val() : "none",
                }
                return query;
            }
        },
        placeholder: "Cari Kabupaten",
        allowClear: true
    }).change(function () {
        OpsiTampil = "wilayah";
        FilterKecamatan.empty();
        FilterKelurahan.empty();
        filter();
    });

    FilterKecamatan.select2({
        width: "100%",
        ajax: {
            method: "POST",
            url: base_url + "Tools" + "/getKecamatan",
            dataType: "json",
            delay: 250,
            data: function (params) {
                var query = {
                    q: params.term,
                    idkabupaten: FilterKabupaten.val() ? FilterKabupaten.val() : "none",
                }
                return query;
            }
        },
        placeholder: "Cari Kecamatan",
        allowClear: true
    }).change(function () {
        OpsiTampil = "wilayah";
        FilterKelurahan.empty();
        filter();
    });

    FilterKelurahan.select2({
        width: "100%",
        ajax: {
            method: "POST",
            url: base_url + "Tools" + "/getKelurahan",
            dataType: "json",
            delay: 250,
            data: function (params) {
                var query = {
                    q: params.term,
                    idkecamatan: FilterKecamatan.val() ? FilterKecamatan.val() : "none",
                }
                return query;
            }
        },
        placeholder: "Cari Kecamatan",
        allowClear: true
    }).change(function () {
        OpsiTampil = "wilayah";
        FilterKelurahan.empty();
        filter();
    });

    FilterJenisPhoto.select2({
        width: "100%",
        ajax: {
            method: "POST",
            url: base_url + scope + "/" + controller + "/getJenisPhoto",
            dataType: "json",
            delay: 250,
            data: function (params) {
                var query = { q: params.term };
                return query;
            }
        },
        placeholder: "Cari Jenis Foto",
        allowClear: true
    }).change(function () {
        filter();
    });

    // Initial load
    gotabel({
        datefrom: $("#date-from").val(),
        dateto: $("#date-to").val(),
        idregional: FilterRegional.val(),
        idarea: FilterArea.val(),
        idteamleader: FilterTeamLeader.val(),
        idsales: FilterSales.val(),
    });

    function filter() {
        let filter = {
            datefrom: $("#date-from").val(),
            dateto: $("#date-to").val(),
            idregional: FilterRegional.val(),
            idarea: FilterArea.val(),
            idteamleader: FilterTeamLeader.val(),
            idsales: FilterSales.val(),
            opsitampil: OpsiTampil,
            idprovinsi: FilterProvinsi.val(),
            idkabupaten: FilterKabupaten.val(),
            idkecamatan: FilterKecamatan.val(),
            idkelurahan: FilterKelurahan.val(),
            idjenisphoto: FilterJenisPhoto.val(),
        };

        console.log(filter);
        gotabel(filter);
    }
};

var Tabel = function () {
    "use strict";
    return {
        init: function (base_url) {
            getTabel(base_url);
        }
    };
}();
