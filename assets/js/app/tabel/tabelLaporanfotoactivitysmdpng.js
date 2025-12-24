// tabelLaporanfotoactivitysmdpng.js
// Khusus eksport PNG untuk Laporan Foto Activity SMD
// Butuh: jQuery, DataTables (+ Buttons), dan global Master (scope, controller, idTabel)

(function (window, $) {
    "use strict";

    // --------------------
    // HELPER: Loading Overlay khusus PNG
    // --------------------
    function showloadingPNG(action) {
        if ($.LoadingOverlay) {
            $.LoadingOverlay(action, {
                image: "",
                fontawesome: "fa fa-cog fa-spin"
            });
        }
    }

    // --------------------
    // HELPER: base64 → Blob
    // --------------------
    function base64ToBlob(base64, contentType) {
        contentType = contentType || "image/png";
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

    // --------------------
    // DOWNLOAD PNG dari base64 (multi page)
    // --------------------
    function downloadPngFromBase64Pages(pages, baseName) {
        if (!Array.isArray(pages) || !pages.length) return;

        for (let i = 0; i < pages.length; i++) {
            var p = pages[i];
            if (!p || !p.base64) continue;

            var blob = base64ToBlob(p.base64, "image/png");
            var url  = URL.createObjectURL(blob);

            var a = document.createElement("a");
            a.href = url;
            var suffix = pages.length > 1 ? "_" + (i + 1) + "_of_" + pages.length : "";
            a.download = baseName + suffix + ".png";
            a.style.display = "none";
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

    // --------------------
    // URL (relatif → absolute terhadap base_url)
    // --------------------
    function normalizeUrl(u, base_url) {
        if (!u) return u;

        var appBase = base_url.replace(/\/+$/, "") + "/";

        if (/^https?:\/\//i.test(u)) {
            if (u.indexOf(appBase) === 0) return u;
            var path = u.replace(/^https?:\/\/[^\/]+/, "");
            return appBase + path.replace(/^\/+/, "");
        }

        return appBase + u.replace(/^\/+/, "");
    }

    // --------------------
    // DOWNLOAD PNG dari URL (multi file)
    // --------------------
    function downloadMultiPng(urls, baseName, base_url) {
        if (!Array.isArray(urls) || !urls.length) return;

        for (var i = 0; i < urls.length; i++) {
            var raw = urls[i];
            if (!raw) continue;

            var u = normalizeUrl(raw, base_url);

            var a = document.createElement("a");
            a.href = u;
            var suffix = urls.length > 1 ? "_" + (i + 1) + "_of_" + urls.length : "";
            a.download = baseName + suffix + ".png";
            a.style.display = "none";
            document.body.appendChild(a);
            a.click();

            setTimeout((function (el) {
                return function () {
                    document.body.removeChild(el);
                };
            })(a), 500);
        }
    }

    // --------------------
    // OBJEK EKSPOR PNG (GLOBAL)
    // --------------------
    var ExportPNG = {
        base_url: null,

        // dipanggil dari tabelLaporanfotoactivitysmd.js (getTabel)
        init: function (baseUrl) {
            this.base_url = baseUrl;
        },

        // ----------------
        // FUNGSI UTAMA EXPORT PNG
        // ----------------
        goPNG: function (dtInstance) {
            var self = this;

            // ambil base_url
            var base_url = self.base_url || (window.base_url || "");
            if (!base_url) {
                alert("Base URL tidak diketahui untuk export PNG.");
                return;
            }

            // loading khusus PNG
            showloadingPNG("show");

            // --- AMBIL STATE DATATABLE (SEARCH + ORDER) ---
            var dt = dtInstance;
            if (!dt && $.fn.DataTable) {
                var tableId = (window.idTabel || (window.Master && Master.idTabel)) || "";
                if (tableId) {
                    dt = $("#" + tableId).DataTable();
                }
            }

            var searchValue = "";
            var orderInfo   = [];

            if (dt) {
                searchValue = dt.search() || "";
                orderInfo   = dt.order() || [];
            }

            // scope & controller ambil dari global Master
            var scope      = (window.Master && Master.scope)      ? String(Master.scope)      : "";
            var controller = (window.Master && Master.controller) ? String(Master.controller) : "";

            // --- SIAPKAN FILTER (SAMA DENGAN JS UTAMA) ---
            var filter = {
                datefrom:    $("#date-from").val(),
                dateto:      $("#date-to").val(),
                idregional:  $("#regional").val(),
                idarea:      $("#area").val(),
                idteamleader:$("#team-leader").val(),
                idsales:     $("#sales").val(),
                opsitampil:  $("input:radio[name='opsitampil']:checked").val() === "2" ? "wilayah" : "team",
                idprovinsi:  $("#idprovinsi").val(),
                idkabupaten: $("#idkabupaten").val(),
                idkecamatan: $("#idkecamatan").val(),
                idkelurahan: $("#idkelurahan").val(),
                idjenisphoto:$("#jenis-photo").val(),
                mode: "json",
                _: Date.now()
            };

            filter["search[value]"] = searchValue;
            filter["search[regex]"] = false;

            if (orderInfo.length > 0) {
                var ord0   = orderInfo[0];
                var colIdx = ord0[0];
                var dir    = ord0[1];

                filter["order[0][column]"] = colIdx;
                filter["order[0][dir]"]    = dir;
            }

            $.ajax({
                url: base_url + scope + "/" + controller + "/print_png",
                method: "POST",
                data: filter,
                dataType: "json",
                timeout: 600000
            })
            .done(function (resp) {
                console.log("print_png resp:", resp);

                if (!resp || !resp.ok) {
                    alert("Gagal membuat PNG: " + (resp && resp.error ? resp.error : "unknown"));
                    return;
                }

                if (resp.rows_info && typeof resp.rows_info.total === "number" &&
                    resp.rows_info.total === 0) {
                    alert("Tidak ada data untuk periode/filter ini.");
                    return;
                }

                // Nama dasar file
                var tgl = $("#date-to").val() || $("#date-from").val() || "";
                if (!tgl) {
                    var d  = new Date();
                    var yy = d.getFullYear();
                    var mm = String(d.getMonth() + 1).padStart(2, "0");
                    var dd = String(d.getDate()).padStart(2, "0");
                    tgl = yy + "-" + mm + "-" + dd;
                }
                var serverBase = (resp.filename && typeof resp.filename === "string")
                    ? resp.filename.replace(/\.png$/i, "")
                    : ("laporan_fotoactivity_smd_" + tgl);

                // 1) MODE BARU: pages base64
                if (Array.isArray(resp.pages) && resp.pages.length &&
                    resp.pages[0] && resp.pages[0].base64) {

                    downloadPngFromBase64Pages(resp.pages, serverBase);
                    return;
                }

                // 2) MODE LAMA: file_urls/http_urls
                var urls = [];
                if (Array.isArray(resp.http_urls))      urls = resp.http_urls;
                else if (Array.isArray(resp.file_urls)) urls = resp.file_urls;
                else {
                    if (resp.http_url) urls.push(resp.http_url);
                    if (resp.file_url) urls.push(resp.file_url);
                }
                urls = urls.filter(function (u) { return !!u; });

                if (!urls.length) {
                    alert("Server tidak mengembalikan data halaman PNG maupun URL file.");
                    return;
                }

                downloadMultiPng(urls, serverBase, base_url);
            })
            .fail(function (jqXHR, textStatus, errorThrown) {
                try {
                    var ctype = jqXHR && jqXHR.getResponseHeader
                        ? jqXHR.getResponseHeader("Content-Type")
                        : "";
                    var isPngResponse = ctype && /image\/png/i.test(ctype);
                    var looksLikePng  = jqXHR && jqXHR.responseText &&
                                        jqXHR.responseText.substr(0, 4) === "\x89PNG";
                    if (isPngResponse || looksLikePng || textStatus === "parsererror") {

                        var q = {
                            datefrom:    $("#date-from").val(),
                            dateto:      $("#date-to").val(),
                            idregional:  $("#regional").val(),
                            idarea:      $("#area").val(),
                            idteamleader:$("#team-leader").val(),
                            idsales:     $("#sales").val(),
                            opsitampil:  $("input:radio[name='opsitampil']:checked").val() === "2" ? "wilayah" : "team",
                            idprovinsi:  $("#idprovinsi").val(),
                            idkabupaten: $("#idkabupaten").val(),
                            idkecamatan: $("#idkecamatan").val(),
                            idkelurahan: $("#idkelurahan").val(),
                            idjenisphoto:$("#jenis-photo").val(),
                            _: Date.now()
                        };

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
                alert("Terjadi kesalahan saat menghubungi server: " + textStatus);
            })
            .always(function () {
                showloadingPNG("hide");
            });
        }
    };

    // expose ke global
    window.LaporanfotoactivitysmdPNG = ExportPNG;

})(window, jQuery);
