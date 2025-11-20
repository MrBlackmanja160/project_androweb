var getTabel = function (base_url) {
    var yAdd       = String(Master.yAdd);
    var scope      = String(Master.scope);
    var controller = String(Master.controller);
    var awal       = "ya";

    idTabel = String(Master.idTabel);

    $("#bulan").datepicker().datepicker("setDate", new Date());

    $(document).ready(function () {
        $('#idsales_asdivisi').select2();
    });
    $(document).on("change", "#idsales_asdivisi", function (e) {
        var idsales_asdivisi = $('#idsales_asdivisi').val();
        gotabel(idsales_asdivisi);
    });

    function base64ToBlob(base64, contentType) {
        contentType = contentType || 'image/png';
        const byteCharacters = atob(base64);
        const byteArrays = [];
        const chunkSize = 512;

        for (let offset = 0; offset < byteCharacters.length; offset += chunkSize) {
            const slice = byteCharacters.slice(offset, offset + chunkSize);
            const byteNumbers = new Array(slice.length);
            for (let i = 0; i < slice.length; i++) {
                byteNumbers[i] = slice.charCodeAt(i);
            }
            const byteArray = new Uint8Array(byteNumbers);
            byteArrays.push(byteArray);
        }
        return new Blob(byteArrays, { type: contentType });
    }

    function downloadPngFromBase64Pages(pages, baseName) {
        if (!Array.isArray(pages) || !pages.length) return;

        for (let i = 0; i < pages.length; i++) {
            var p = pages[i];
            if (!p || !p.base64) continue;

            var blob = base64ToBlob(p.base64, 'image/png');
            var url  = URL.createObjectURL(blob);

            var a = document.createElement('a');
            a.href = url;
            var suffix = pages.length > 1 ? '_' + (i + 1) + '_of_' + pages.length : '';
            a.download = baseName + suffix + '.png';
            a.style.display = 'none';
            document.body.appendChild(a);
            a.click();

            setTimeout((function (el, u) {
                return function () {
                    document.body.removeChild(el);
                    URL.revokeObjectURL(u);
                };
            })(a, url), 500);
        }
    }

    function normalizeUrl(u) {
        if (!u) return u;

        var appBase = base_url.replace(/\/+$/, '') + '/';

        if (/^https?:\/\//i.test(u)) {
            if (u.indexOf(appBase) === 0) return u;
            var path = u.replace(/^https?:\/\/[^\/]+/, '');
            return appBase + path.replace(/^\/+/, '');
        }

        return appBase + u.replace(/^\/+/, '');
    }

    function downloadMultiPng(urls, baseName) {
        if (!Array.isArray(urls) || !urls.length) return;

        for (var i = 0; i < urls.length; i++) {
            var raw = urls[i];
            if (!raw) continue;

            var u = normalizeUrl(raw);

            var a = document.createElement('a');
            a.href = u;
            var suffix = urls.length > 1 ? '_' + (i + 1) + '_of_' + urls.length : '';
            a.download = baseName + suffix + '.png';
            a.style.display = 'none';
            document.body.appendChild(a);
            a.click();

            setTimeout((function (el) {
                return function () {
                    document.body.removeChild(el);
                };
            })(a), 500);
        }
    }

    function showloading(action) {
        $.LoadingOverlay(action, {
            image: "",
            fontawesome: "fa fa-cog fa-spin"
        });
    }

    // ------------------
    // BOKI (FILTER & INIT)
    // ------------------
    let dateInitialized   = false;

    let FilterDateFrom    = $("#date-from");
    let FilterDateTo      = $("#date-to");
    let FilterJenisPhoto  = $("#jenis-photo");

    let FilterRegional    = $("#regional");
    let FilterArea        = $("#area");
    let FilterTeamLeader  = $("#team-leader");
    let FilterSales       = $("#sales");

    let FilterProvinsi    = $("#idprovinsi");
    let FilterKabupaten   = $("#idkabupaten");
    let FilterKecamatan   = $("#idkecamatan");
    let FilterKelurahan   = $("#idkelurahan");
    let OpsiTampil        = "team";

    // Datepickers
    FilterDateFrom.datepicker({
        todayHighlight: true,
        autoclose: true,
        format: "yyyy-mm-dd",
    }).on("changeDate", function () {
        if (!dateInitialized) return;
        filter();
    });

    FilterDateTo.datepicker({
        todayHighlight: true,
        autoclose: true,
        format: "yyyy-mm-dd",
    }).on("changeDate", function () {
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

    // Select2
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
                    dateto: FilterDateTo.val(),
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
                    idregional: FilterRegional.val() ? FilterRegional.val() : "none",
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
                    idarea: FilterArea.val() ? FilterArea.val() : "none",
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
                    idteamleader: FilterTeamLeader.val() ? FilterTeamLeader.val() : "none",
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
            url: base_url + "Tools/getProvinsi",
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
            url: base_url + "Tools/getKabupaten",
            dataType: "json",
            delay: 250,
            data: function (params) {
                return {
                    q: params.term,
                    idprovinsi: FilterProvinsi.val() ? FilterProvinsi.val() : "none",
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
            url: base_url + "Tools/getKecamatan",
            dataType: "json",
            delay: 250,
            data: function (params) {
                return {
                    q: params.term,
                    idkabupaten: FilterKabupaten.val() ? FilterKabupaten.val() : "none",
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
            url: base_url + "Tools/getKelurahan",
            dataType: "json",
            delay: 250,
            data: function (params) {
                return {
                    q: params.term,
                    idkecamatan: FilterKecamatan.val() ? FilterKecamatan.val() : "none",
                };
            }
        },
        placeholder: "Cari Kecamatan",
        allowClear: true
    }).change(function () {
        OpsiTampil = "wilayah";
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

    function gotabel(filter) {
        awal = "tidak";
        $.LoadingOverlay("show");

        if ($.fn.DataTable.isDataTable("#" + idTabel)) {
            $("#" + idTabel).DataTable().destroy();
        }

        if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
            $("#" + idTabel).DataTable({
                searchDelay: 500,
                dom: yAdd == "Y" ? 'Bfrtip' : 'Bfrtip',
                paging: true,
                buttons: [
                    { extend: 'copy',  className: 'btn-sm' },
                    { extend: 'csv',   className: 'btn-sm' },
                    { extend: 'excel', className: 'btn-sm' },
                    { extend: 'pdf',   className: 'btn-sm' },
                    {
                        text: 'PNG',
                        className: 'btn-sm',
                        action: function () {
                            goPNG();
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
                initComplete: function () {
                    $.LoadingOverlay("hide");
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
            idregional:   FilterRegional.val(),
            idarea:       FilterArea.val(),
            idteamleader: FilterTeamLeader.val(),
            idsales:      FilterSales.val(),
            opsitampil:   OpsiTampil,
            idprovinsi:   FilterProvinsi.val(),
            idkabupaten:  FilterKabupaten.val(),
            idkecamatan:  FilterKecamatan.val(),
            idkelurahan:  FilterKelurahan.val(),
            idjenisphoto: FilterJenisPhoto.val(),
            excelfoto:    $("#excel-foto").is(":checked"),
        };

        form.off("submit").on("submit", function () {
            form.html('');
            for (var key in filter) {
                $("<input />").attr("type", "hidden")
                    .attr("name", key)
                    .attr("value", filter[key])
                    .appendTo(form);
            }
            return true;
        });

        form.trigger("submit");
    }

    // EXPORT PNG (AJAX → JSON base64/URL → multi download)
    function goPNG() {
        showloading("show");

        // --- AMBIL STATE DATATABLES (SEARCH + ORDER) ---
        var dt = $("#" + idTabel).DataTable ? $("#" + idTabel).DataTable() : null;
        var searchValue = "";
        var orderInfo   = [];

        if (dt) {
            searchValue = dt.search() || "";
            orderInfo   = dt.order() || [];
        }

        // siapkan filter + opsi UI untuk library (mode=json agar server balas JSON)
        let filter = {
            datefrom: $("#date-from").val(),
            dateto: $("#date-to").val(),
            idregional:   FilterRegional.val(),
            idarea:       FilterArea.val(),
            idteamleader: FilterTeamLeader.val(),
            idsales:      FilterSales.val(),
            opsitampil:   OpsiTampil,
            idprovinsi:   FilterProvinsi.val(),
            idkabupaten:  FilterKabupaten.val(),
            idkecamatan:  FilterKecamatan.val(),
            idkelurahan:  FilterKelurahan.val(),
            idjenisphoto: FilterJenisPhoto.val(),
            mode: 'json',
            _: Date.now() // cache-buster
        };

        // --- SINKRON SEARCH DATATABLES ---
        filter["search[value]"] = searchValue;
        filter["search[regex]"] = false;

        // --- SINKRON ORDER DATATABLES ---
        if (orderInfo.length > 0) {
            var ord0 = orderInfo[0];
            var colIdx = ord0[0];
            var dir    = ord0[1];

            filter["order[0][column]"] = colIdx;
            filter["order[0][dir]"]    = dir;
        }

        $.ajax({
            url: base_url + scope + "/" + controller + "/print_png",
            method: 'POST', // pakai POST supaya terbaca $this->input->post() di model
            data: filter,
            dataType: 'json',
            timeout: 600000
        })
        .done(function (resp) {
            console.log('print_png resp:', resp);

            if (!resp || !resp.ok) {
                alert('Gagal membuat PNG: ' + (resp && resp.error ? resp.error : 'unknown'));
                return;
            }

            if (resp.rows_info && typeof resp.rows_info.total === "number" &&
                resp.rows_info.total === 0) {
                alert("Tidak ada data untuk periode/filter ini.");
                return;
            }

            // Nama dasar: gunakan filename dari server jika ada, else fallback YYYY-MM-DD
            var tgl = $("#date-to").val() || $("#date-from").val() || "";
            if (!tgl) {
                var d  = new Date();
                var yy = d.getFullYear();
                var mm = String(d.getMonth() + 1).padStart(2, '0');
                var dd = String(d.getDate()).padStart(2, '0');
                tgl = yy + '-' + mm + '-' + dd;
            }
            var serverBase = (resp.filename && typeof resp.filename === 'string')
                ? resp.filename.replace(/\.png$/i,'')
                : ('laporan_fotoactivity_smd_' + tgl);

            // 1) MODE BARU: base64 pages
            if (Array.isArray(resp.pages) && resp.pages.length &&
                resp.pages[0] && resp.pages[0].base64) {

                downloadPngFromBase64Pages(resp.pages, serverBase);
                return;
            }

            // 2) MODE LAMA: file_urls/http_urls
            var urls = [];
            if (Array.isArray(resp.http_urls)) urls = resp.http_urls;
            else if (Array.isArray(resp.file_urls)) urls = resp.file_urls;
            else {
                if (resp.http_url) urls.push(resp.http_url);
                if (resp.file_url) urls.push(resp.file_url);
            }
            urls = urls.filter(function (u) { return !!u; });

            if (!urls.length) {
                alert('Server tidak mengembalikan data halaman PNG maupun URL file.');
                return;
            }

            downloadMultiPng(urls, serverBase);
        })
        .fail(function (jqXHR, textStatus, errorThrown) {
            // Fallback cerdas: jika server mengirim PNG (bukan JSON), lakukan direct download tanpa mode=json
            try {
                var ctype = jqXHR && jqXHR.getResponseHeader ? jqXHR.getResponseHeader('Content-Type') : '';
                var isPngResponse = ctype && /image\/png/i.test(ctype);
                var looksLikePng  = jqXHR && jqXHR.responseText && jqXHR.responseText.substr(0,4) === '\x89PNG';
                if (isPngResponse || looksLikePng || textStatus === 'parsererror') {
                    // siapkan query tanpa mode=json
                    var q = {
                        datefrom: $("#date-from").val(),
                        dateto:   $("#date-to").val(),
                        idregional:   FilterRegional.val(),
                        idarea:       FilterArea.val(),
                        idteamleader: FilterTeamLeader.val(),
                        idsales:      FilterSales.val(),
                        opsitampil:   OpsiTampil,
                        idprovinsi:   FilterProvinsi.val(),
                        idkabupaten:  FilterKabupaten.val(),
                        idkecamatan:  FilterKecamatan.val(),
                        idkelurahan:  FilterKelurahan.val(),
                        idjenisphoto: FilterJenisPhoto.val(),
                        _: Date.now()
                    };

                    // tambahkan juga SEARCH & ORDER untuk direct-download biar tetap sinkron
                    q["search[value]"] = searchValue;
                    q["search[regex]"] = false;
                    if (orderInfo.length > 0) {
                        var ord0b = orderInfo[0];
                        q["order[0][column]"] = ord0b[0];
                        q["order[0][dir]"]    = ord0b[1];
                    }

                    var qs = $.param(q);
                    window.location = base_url + scope + "/" + controller + "/print_png?" + qs;
                    return;
                }
            } catch (e) { /* ignore */ }

            console.error("AJAX Error:", textStatus, errorThrown, jqXHR && jqXHR.responseText);
            alert('Terjadi kesalahan saat menghubungi server: ' + textStatus);
        })
        .always(function () {
            showloading("hide");
        });
    }

    // EVENT BUTTON luar (Go Excel)
    $(document).on("click", "#goexcel", function (e) {
        e.preventDefault();
        goExcel();
    });

    // Initial load
    gotabel({
        datefrom: $("#date-from").val(),
        dateto: $("#date-to").val(),
        idregional:   FilterRegional.val(),
        idarea:       FilterArea.val(),
        idteamleader: FilterTeamLeader.val(),
        idsales:      FilterSales.val(),
    });

    // Refresh table saat filter berubah
    function filter() {
        let filter = {
            datefrom: $("#date-from").val(),
            dateto: $("#date-to").val(),
            idregional:   FilterRegional.val(),
            idarea:       FilterArea.val(),
            idteamleader: FilterTeamLeader.val(),
            idsales:      FilterSales.val(),
            opsitampil:   OpsiTampil,
            idprovinsi:   FilterProvinsi.val(),
            idkabupaten:  FilterKabupaten.val(),
            idkecamatan:  FilterKecamatan.val(),
            idkelurahan:  FilterKelurahan.val(),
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
