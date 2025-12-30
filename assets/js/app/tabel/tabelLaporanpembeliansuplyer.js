var getTabel = function (base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller = String(Master.controller);
    var awal = "ya";

    idTabel = String(Master.idTabel);

    // LEGACY (aman): hanya jalankan jika element ada
    if ($("#bulan").length) {
        $("#bulan").datepicker().datepicker("setDate", new Date());
    }

    $(document).ready(function () {
        // LEGACY: dropdown lama (jika masih ada di view)
        if ($("#idsales_asdivisi").length) {
            $("#idsales_asdivisi").select2();
        }
    });

    // LEGACY: jika masih pakai #idsales_asdivisi, jangan panggil gotabel() dengan string
    // karena gotabel() butuh object filter. Kita override idsales dan panggil ulang.
    $(document).on("change", "#idsales_asdivisi", function (e) {
        if (!$("#idsales_asdivisi").length) return;

        var idsales_asdivisi = $("#idsales_asdivisi").val();
        var f = collectFilter(false);

        // map ke parameter server yang dipakai controller: idsales
        f.idsales = idsales_asdivisi;

        gotabel(f);
    });

    // Helper kecil agar aman kalau element tidak ada
    function safeVal($el) {
        if (!$el || !$el.length) return "";
        var v = $el.val();
        if (v === null || typeof v === "undefined") return "";
        return v;
    }

    // Helper: kumpulkan filter dari UI (satu sumber)
    function collectFilter(includeExcelFoto) {
        var f = {
            datefrom: $("#date-from").val(),
            dateto: $("#date-to").val(),

            // NEW: filter kode supplier
            kode_supplier: safeVal(FilterKodeSupplier),

            idregional: safeVal(FilterRegional),
            idarea: safeVal(FilterArea),
            idteamleader: safeVal(FilterTeamLeader),
            idsales: safeVal(FilterSales),

            opsitampil: OpsiTampil,
            idprovinsi: safeVal(FilterProvinsi),
            idkabupaten: safeVal(FilterKabupaten),
            idkecamatan: safeVal(FilterKecamatan),
            idkelurahan: safeVal(FilterKelurahan),

            idjenisphoto: safeVal(FilterJenisPhoto)
        };

        if (includeExcelFoto === true) {
            f.excelfoto = $("#excel-foto").is(":checked");
        }

        return f;
    }

    function buildQueryString(obj) {
        var q = {};
        for (var k in obj) {
            if (!obj.hasOwnProperty(k)) continue;
            var v = obj[k];

            // select2 bisa null / undefined
            if (v === null || typeof v === "undefined") continue;

            // jika array kosong
            if (Array.isArray(v) && v.length === 0) continue;

            // string kosong
            if (String(v).trim() === "") continue;

            q[k] = v;
        }
        return $.param(q, true);
    }

    // Helper PNG: dibuat inline (tidak tergantung file tabelLaporanpembeliansuplyerpng.js)
    var pngHelperReady = false;

    function ensurePngHelper(callback) {
        // Jika helper sudah ada & siap
        if (
            window.LaporanpembeliansuplyerPNG &&
            typeof window.LaporanpembeliansuplyerPNG.goPNG === "function"
        ) {
            if (typeof window.LaporanpembeliansuplyerPNG.init === "function") {
                window.LaporanpembeliansuplyerPNG.init(base_url, scope, controller, collectFilter, buildQueryString);
            }
            pngHelperReady = true;
            callback();
            return;
        }

        // Buat helper langsung (modular)
        window.LaporanpembeliansuplyerPNG = {
            _baseUrl: "",
            _scope: "",
            _controller: "",
            _collectFilter: null,
            _buildQS: null,

            init: function (pBaseUrl, pScope, pController, fnCollectFilter, fnBuildQS) {
                this._baseUrl = (pBaseUrl || "").replace(/\/+$/, "") + "/";
                this._scope = String(pScope || "");
                this._controller = String(pController || "");
                this._collectFilter = fnCollectFilter;
                this._buildQS = fnBuildQS;
                return true;
            },

            // dt optional (kalau nanti mau ambil search/order dari datatables)
            goPNG: function (dt) {
                if (!this._baseUrl || !this._scope || !this._controller) {
                    alert("Konfigurasi PNG belum siap (base_url/scope/controller).");
                    return;
                }

                // sumber filter sama seperti grid/excel
                var filter = (typeof this._collectFilter === "function")
                    ? this._collectFilter(false)
                    : {};

                var qs = (typeof this._buildQS === "function") ? this._buildQS(filter) : "";
                var url = this._baseUrl + this._scope + "/" + this._controller + "/print_png" + (qs ? ("?" + qs) : "");

                window.location.href = url;
            }
        };

        window.LaporanpembeliansuplyerPNG.init(base_url, scope, controller, collectFilter, buildQueryString);
        pngHelperReady = true;
        callback();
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
                dom: yAdd == "Y" ? "Bfrtip" : "Bfrtip",
                paging: true,
                buttons: [
                    { extend: "copy", className: "btn-sm" },
                    { extend: "csv", className: "btn-sm" },
                    { extend: "excel", className: "btn-sm" },
                    { extend: "pdf", className: "btn-sm" },
                    {
                        text: "PNG",
                        className: "btn-sm",
                        action: function (e, dt, node, config) {
                            ensurePngHelper(function () {
                                if (window.LaporanpembeliansuplyerPNG &&
                                    typeof window.LaporanpembeliansuplyerPNG.goPNG === "function") {
                                    window.LaporanpembeliansuplyerPNG.goPNG(dt);
                                } else {
                                    alert("Export PNG belum siap.");
                                }
                            });
                        }
                    },
                    { extend: "print", className: "btn-sm" }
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
                    data: filter
                },
                initComplete: function (settings, json) {
                    $.LoadingOverlay("hide");

                    var api = this.api();
                    var excelBtn = api.button(".buttons-excel");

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

    function submitHiddenForm(actionUrl, payload) {
        var form = $("#formcinta");
        form.attr("action", actionUrl);
        form.attr("method", "POST");

        form.off("submit._export");
        form.html("");

        for (var key in payload) {
            if (!payload.hasOwnProperty(key)) continue;

            $("<input />")
                .attr("type", "hidden")
                .attr("name", key)
                .attr("value", payload[key])
                .appendTo(form);
        }

        form.on("submit._export", function () {
            return true;
        });

        form.trigger("submit");
    }

    function goExcel() {
        var filter = collectFilter(true);
        submitHiddenForm(base_url + scope + "/" + controller + "/printData/", filter);
    }

    function goExcelGrid() {
        var filter = collectFilter(false);
        submitHiddenForm(base_url + scope + "/" + controller + "/printDataExcel", filter);
    }

    $(document).on("click", "#goexcel", function (e) {
        e.preventDefault();
        goExcel(); // tombol lama tetap ke printData()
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

    // NEW: Kode Supplier (id element bisa berbeda antar view)
    function resolveKodeSupplierEl() {
        var $el = $("#kode-supplier");
        if ($el.length) return $el;

        $el = $("#kode_supplier");
        if ($el.length) return $el;

        $el = $("#kodesupplier");
        if ($el.length) return $el;

        return $(); // empty jQuery object
    }
    let FilterKodeSupplier = resolveKodeSupplierEl();

    // Datepickers
    FilterDateFrom.datepicker({
        todayHighlight: true,
        autoclose: true,
        format: "yyyy-mm-dd"
    }).on("changeDate", function (e) {
        if (!dateInitialized) return;
        filter();
    });

    FilterDateTo.datepicker({
        todayHighlight: true,
        autoclose: true,
        format: "yyyy-mm-dd"
    }).on("changeDate", function (e) {
        if (!dateInitialized) return;
        filter();
    });

    $(function () {
        $('input:radio[name="opsitampil"]').change(function () {
            if ($(this).val() == "1") {
                $("#contentTeam").css("display", "flex");
                $("#contentWilayah").css("display", "none");
                OpsiTampil = "team";
            } else {
                $("#contentTeam").css("display", "none");
                $("#contentWilayah").css("display", "flex");
                OpsiTampil = "wilayah";
            }
            filter();
        });
    });

    let initialDateFrom = new Date();
    initialDateFrom.setMonth(initialDateFrom.getMonth());
    initialDateFrom.setDate("1");

    FilterDateFrom.datepicker("setDate", initialDateFrom);
    FilterDateTo.datepicker("setDate", new Date());
    dateInitialized = true;

    // NEW: Select2 Kode Supplier (text = kode saja, tanpa nama)
    if (FilterKodeSupplier && FilterKodeSupplier.length) {
        FilterKodeSupplier.select2({
            width: "100%",
            ajax: {
                method: "POST",
                url: base_url + scope + "/" + controller + "/getKodeSupplier",
                dataType: "json",
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        datefrom: FilterDateFrom.val(),
                        dateto: FilterDateTo.val()
                    };
                }
            },
            placeholder: "Cari Kode Supplier",
            allowClear: true,
            templateResult: function (item) {
                // hanya tampilkan kode (text)
                if (!item) return "";
                return item.text || item.id || "";
            },
            templateSelection: function (item) {
                // hanya tampilkan kode (text)
                if (!item) return "";
                return item.text || item.id || "";
            }
        }).change(function () {
            filter();
        });
    }

    FilterRegional.select2({
        width: "100%",
        ajax: {
            method: "POST",
            url: base_url + scope + "/" + controller + "/getRegional",
            dataType: "json",
            delay: 250,
            data: function (params) {
                return {
                    q: params.term,
                    datefrom: FilterDateFrom.val(),
                    dateto: FilterDateTo.val()
                };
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
                return {
                    q: params.term,
                    datefrom: FilterDateFrom.val(),
                    dateto: FilterDateTo.val(),
                    idregional: FilterRegional.val() ? FilterRegional.val() : "none"
                };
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
                return {
                    q: params.term,
                    datefrom: FilterDateFrom.val(),
                    dateto: FilterDateTo.val(),
                    idarea: FilterArea.val() ? FilterArea.val() : "none"
                };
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
                return {
                    q: params.term,
                    datefrom: FilterDateFrom.val(),
                    dateto: FilterDateTo.val(),
                    idteamleader: FilterTeamLeader.val() ? FilterTeamLeader.val() : "none"
                };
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
                return { q: params.term };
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
                return {
                    q: params.term,
                    idprovinsi: FilterProvinsi.val() ? FilterProvinsi.val() : "none"
                };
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
                return {
                    q: params.term,
                    idkabupaten: FilterKabupaten.val() ? FilterKabupaten.val() : "none"
                };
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
                return {
                    q: params.term,
                    idkecamatan: FilterKecamatan.val() ? FilterKecamatan.val() : "none"
                };
            }
        },
        placeholder: "Cari Kecamatan",
        allowClear: true
    }).change(function () {
        OpsiTampil = "wilayah";
        // FIX: jangan empty() dirinya sendiri, nanti pilihan hilang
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
                return { q: params.term };
            }
        },
        placeholder: "Cari Jenis Foto",
        allowClear: true
    }).change(function () {
        filter();
    });

    // Initial load (gunakan 1 sumber filter supaya konsisten)
    gotabel(collectFilter(false));

    function filter() {
        var f = collectFilter(false);
        console.log(f);
        gotabel(f);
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
