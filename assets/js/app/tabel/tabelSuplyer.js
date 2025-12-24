var getTabel = function (base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller = String(Master.controller);

    idTabel = String(Master.idTabel);
    console.log("idTabel =", idTabel);

    var $tbl = $("#" + idTabel);

    // =========================================================
    // PENGAMAN: sembunyikan DT Buttons DARI AWAL (anti flicker)
    // - Tombol tetap ada di config (buttons: [...])
    // - Tapi UI tidak akan pernah terlihat (tidak sempat muncul)
    // =========================================================
    (function ensureHideButtonsCSS() {
        var styleId = "hide-dt-buttons-" + idTabel;
        if (document.getElementById(styleId)) return;

        var css = ""
            + "#" + idTabel + "_wrapper .dt-buttons{display:none !important; visibility:hidden !important; height:0 !important; overflow:hidden !important;}"
            + "#" + idTabel + "_wrapper .dt-buttons *{display:none !important;}"
            + "#" + idTabel + "_wrapper .dt-button{display:none !important;}";
        var st = document.createElement("style");
        st.id = styleId;
        st.type = "text/css";
        st.appendChild(document.createTextNode(css));
        document.head.appendChild(st);
    })();

    // =========================================================
    // FIX UTAMA:
    // - kalau DT sudah pernah kebentuk versi lama (kolom beda),
    //   HARUS destroy dulu biar tidak nyangkut.
    // =========================================================
    if ($.fn.DataTable.isDataTable($tbl)) {
        try {
            $tbl.DataTable().clear().destroy(true);
        } catch (e) {
            try { $tbl.DataTable().destroy(true); } catch (e2) {}
        }
        $tbl.find("tbody").empty();
    }

    // =========================================================
    // VALIDASI JUMLAH HEADER
    // Harus 11 kolom (index 0..10):
    // 0=#, 1=Action, 2=Kode Supplier, 3=Nama Supplier,
    // 4=Kategori, 5=Sub Kategori, 6=Alamat, 7=Kondisi Pengiriman,
    // 8=Foto, 9=Contact Person, 10=Keterangan
    // =========================================================
    var thCount = $tbl.find("thead th").length;
    if (thCount !== 11) {
        console.warn(
            "Jumlah <th> terdeteksi =", thCount,
            " -> seharusnya 11. Pastikan master['tampilkolom'] dan <thead> sudah tanpa 'Kode Supplier PT'."
        );
    }

    // =========================================================
    // KUNCI JUMLAH KOLOM DATA = 11
    // + defaultContent untuk cegah warning bila ada null/undefined
    // =========================================================
    var columnsFix = [];
    for (var i = 0; i < 11; i++) {
        columnsFix.push({ data: i, defaultContent: "" });
    }

    var table = $tbl.DataTable({
        // =========================================================
        // PENTING:
        // - HILANGKAN HURUF "B" DARI dom supaya tombol Buttons tidak dirender di UI
        // - tapi opsi buttons tetap disiapkan (tidak dihapus)
        // =========================================================
        dom: (yAdd === "Y") ? '<"#add">frtip' : 'frtip',

        // Buttons tetap ADA (sesuai permintaan), hanya tidak ditampilkan di UI
        buttons: [
            { extend: 'copy',  className: 'btn-sm' },
            { extend: 'csv',   className: 'btn-sm' },
            { extend: 'excel', className: 'btn-sm' },
            { extend: 'pdf',   className: 'btn-sm' },
            { extend: 'print', className: 'btn-sm' }
        ],

        scrollX: false,
        scrollCollapse: false,
        autoWidth: false,

        // ==== RESPONSIVE AKTIF (tombol + abu-abu) ====
        responsive: {
            details: {
                type: 'inline',
                target: 0
            }
        },

        // MATIKAN fitur-fitur yang bikin interaksi aneh
        autoFill: false,
        colReorder: false,
        keys: false,
        rowReorder: false,
        select: false,
        pageLength: 1000,

        serverSide: true,
        order: [],

        // FIX: kunci mapping kolom agar DT tidak salah baca index
        columns: columnsFix,

        // FIX tambahan: defaultContent untuk semua kolom (anti warning)
        columnDefs: [
            { targets: "_all", defaultContent: "" },

            {
                // kolom # jadi kontrol responsive (+ abu-abu)
                targets: 0,
                className: "text-center dtr-control all",
                orderable: false,
                responsivePriority: 1
            },
            {
                // Action tetap center dan selalu tampil
                targets: 1,
                className: "text-center all",
                responsivePriority: 2
            },
            {
                // Foto Produk center dan tetap tampil di baris utama
                targets: 8,
                className: "text-center all",
                responsivePriority: 3,
                orderable: false
            },
            {
                // kolom utama lainnya dipaksa tetap tampil (tidak masuk child row)
                targets: [2, 3, 4, 5, 6, 7],
                className: "all",
                responsivePriority: 4
            },
            {
                // pastikan kolom teks panjang tetap kiri
                targets: [6, 7],
                className: "text-left all"
            },
            {
                // =========================================================
                // HANYA KOLOM INI YANG MASUK KE TANDA + (CHILD ROW):
                // Contact Person, Keterangan
                // =========================================================
                targets: [9, 10],
                className: "none",
                responsivePriority: 100
            }
        ],

        // ==== TONJOLAN PUTIH DARI "Processing..." DIMATIKAN ====
        processing: false,
        language: { processing: "" },

        ajax: {
            url: base_url + scope + "/" + controller + "/ajax_list",
            type: "POST",
            cache: false
        },

        initComplete: function () {
            var api = this.api();

            // JAGA-JAGA: kalau plugin sempat bikin container Buttons, paksa hilang
            try {
                $(api.table().container()).find(".dt-buttons").hide();
            } catch (e) {}

            setTimeout(function () {
                api.columns.adjust();
                if (api.responsive) api.responsive.recalc();

                // setelah recalc pun, pastikan dt-buttons tetap hidden
                try {
                    $(api.table().container()).find(".dt-buttons").hide();
                } catch (e) {}
            }, 0);
        },

        drawCallback: function () {
            var api = this.api();

            // Paksa hidden setiap draw (anti “kedip” saat redraw)
            try {
                $(api.table().container()).find(".dt-buttons").hide();
            } catch (e) {}

            api.columns.adjust();
            if (api.responsive) api.responsive.recalc();
        }
    });

    // event saat user klik + / - (expand/collapse child row)
    $tbl.off('responsive-display.dt.suplyer').on('responsive-display.dt.suplyer', function () {
        try {
            table.columns.adjust();
            if (table.responsive) table.responsive.recalc();
        } catch (err) {}
    });

    // JAGA-JAGA: kalau masih ada elemen processing bawaan, sembunyikan
    $tbl.closest('.dataTables_wrapper')
        .find('.dataTables_processing')
        .css('display', 'none');

    // saat window resize, rapikan lagi
    $(window).off('resize.suplyerDT').on('resize.suplyerDT', function () {
        try {
            table.columns.adjust();
            if (table.responsive) table.responsive.recalc();
        } catch (err) {}
    });

    var href  = base_url + scope + "/" + controller + "/downloadTemplate";
    var href2 = base_url + scope + "/" + controller + "/printData";

    // cegah dobel toolbar
    if ($("#add").length && $("#add").data("suplyer-toolbar") !== "1") {
        $("#add").data("suplyer-toolbar", "1");

        $("#add").append(
            "<div class='btn-group'>" +
                "<button id='addM7' type='button' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i></button>" +
                "<a href='" + href + "' class='btn btn-success btn-md'><i class='fa fa-download'></i> Download Template</a>" +
                "<input type='file' style='display:none' data-input='false' data-buttonText='Upload CSV PNS' id='uploadexcel' name='uploadexcel'>" +
                "<button type='button' id='klikupload' class='btn btn-warning btn-md'><i class='fa fa-upload'></i> Upload Excel</button>" +
                "<a href='" + href2 + "' class='btn btn-primary btn-md'><i class='fa fa-download'></i> Download Data</a>" +
            "</div>"
        );
    }

    function showloading(action) {
        $.LoadingOverlay(action, {
            image: "",
            fontawesome: "fa fa-cog fa-spin"
        });
    }

    // ============================================================
    // PREVIEW FOTO
    // ============================================================
    $tbl.off("click.previewFotoSuplyer").on("click.previewFotoSuplyer", ".klikimage", function (e) {
        e.preventDefault();
        var src = $(this).data("link") || $(this).attr("src");
        if (!src) return;
        $("#imgPreviewSuplyer").attr("src", src);
        $("#modalPreviewSuplyer").modal("show");
    });

    // ============================================================
    // TOGGLE STATUS (kalau tombolnya memang ada di grid)
    // ============================================================
    var urlToggleStatus = base_url + scope + "/" + controller + "/ubah_status_suplyer";

    $tbl.off("click.btnStatusSuplyer").on("click.btnStatusSuplyer", ".btn-status-suplyer", function (e) {
        e.preventDefault();

        var $btn = $(this);
        var id = $btn.data("id");
        var status = $btn.data("status");

        if (!id) return;

        showloading("show");

        $.ajax({
            url: urlToggleStatus,
            type: "POST",
            dataType: "json",
            data: { id: id, status: status },
            success: function (res) {
                showloading("hide");

                if (res && res.Sukses === "Y") {
                    var baru = (res.status_baru || "").toString();
                    var lower = baru.toLowerCase();

                    $btn.data("status", baru);

                    if (lower.indexOf("non") !== -1) {
                        $btn.removeClass("btn-success").addClass("btn-danger").text("Non-Aktif");
                    } else {
                        $btn.removeClass("btn-danger").addClass("btn-success").text("Aktif");
                    }

                    try { swal("Sukses", res.Pesan || "Berhasil ubah status", "success"); } catch (e) {}
                } else {
                    var pesan = (res && res.Pesan) ? res.Pesan : "Gagal ubah status";
                    try { swal("Gagal", pesan, "error"); } catch (e) { alert(pesan); }
                }
            },
            error: function () {
                showloading("hide");
                try { swal("Error", "Terjadi kesalahan koneksi ke server", "error"); } catch (e) {
                    alert("Terjadi kesalahan koneksi ke server");
                }
            }
        });
    });

    // ============================================================
    // SET HARGA JUAL
    // ============================================================
    $tbl.off("click.sethargajualSuplyer").on("click.sethargajualSuplyer", ".sethargajual", function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();

        var id = $(this).data("id");
        if (!id) return;

        showloading("show");

        $.ajax({
            url: base_url + scope + "/" + controller + "/sethargajual",
            type: "POST",
            data: { id: id },
            success: function (html) {
                showloading("hide");
                var $modal = $("#modalwidth");
                var $body = $modal.find("#modalwidth-body");
                if (!$body.length) $body = $modal.find(".modal-body").first();
                $body.html(html);
                $modal.modal("show");
            },
            error: function () {
                showloading("hide");
                try { swal("Error", "Gagal membuka form Set Harga Jual", "error"); } catch (e) {
                    alert("Gagal membuka form Set Harga Jual");
                }
            }
        });
    });

    // ============================================================
    // SET SATUAN JUAL
    // ============================================================
    $tbl.off("click.setsatuanjualSuplyer").on("click.setsatuanjualSuplyer", ".setsatuanjual", function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();

        var id = $(this).data("id");
        if (!id) return;

        showloading("show");

        $.ajax({
            url: base_url + scope + "/" + controller + "/setsatuanjual",
            type: "POST",
            data: { id: id },
            success: function (html) {
                showloading("hide");
                var $modal = $("#modalwidth");
                var $body = $modal.find("#modalwidth-body");
                if (!$body.length) $body = $modal.find(".modal-body").first();
                $body.html(html);
                $modal.modal("show");
            },
            error: function () {
                showloading("hide");
                try { swal("Error", "Gagal membuka form Set Satuan Jual", "error"); } catch (e) {
                    alert("Gagal membuka form Set Satuan Jual");
                }
            }
        });
    });
};

/**
 * Dropdown kategori HANYA parent–child dari master,
 * TANPA lagi tombol "+ Tambah Kategori Baru..."
 */
function initKategoriDropdownTambah() {
    var $rawKat = $('#kategori');
    if (!$rawKat.length) $rawKat = $('select[name="kategori"]');
    if (!$rawKat.length) return;

    if ($rawKat.data('enhanced-kategori') === '1') return;
    $rawKat.data('enhanced-kategori', '1');

    var existingVal = $.trim($rawKat.val() || '');

    try {
        if ($rawKat.data('select2')) $rawKat.select2('destroy');
    } catch (e) {}

    var kategoriMap = {};
    var parentList = [];

    $rawKat.find('option').each(function () {
        var val = $.trim($(this).val());
        var txt = $.trim($(this).text());
        if (!val) return;

        if (txt.toLowerCase().indexOf('tambah kategori') === 0) return;

        var parts = val.split(' - ');
        var parent = '';
        var childFull = null;

        if (parts.length > 1) {
            parent = $.trim(parts[0]);
            childFull = val;
        } else {
            parent = val;
            childFull = null;
        }

        if (!kategoriMap.hasOwnProperty(parent)) {
            kategoriMap[parent] = null;
            parentList.push(parent);
        }
        if (childFull) {
            if (kategoriMap[parent] === null) kategoriMap[parent] = [];
            kategoriMap[parent].push(childFull);
        }
    });

    parentList.sort(function (a, b) { return a.localeCompare(b); });

    var $parent = $('<select class="form-control" id="kategori_parent"></select>');
    var $child  = $('<select class="form-control" id="kategori_child" style="margin-top:5px; display:none;"></select>');

    $rawKat.after($child).after($parent).hide();

    $parent.append($('<option></option>').val('').text('Pilih Kategori'));

    $.each(parentList, function (i, p) {
        $parent.append($('<option></option>').val(p).text(p));
    });

    function fillChild(parent, selectedChild) {
        var childs = kategoriMap[parent] || null;
        $child.empty();

        if (childs && childs.length) {
            $child.show();
            $child.append($('<option></option>').val('').text('Pilih Subkategori'));
            $.each(childs, function (i, fullVal) {
                var opt = $('<option></option>').val(fullVal).text(fullVal);
                if (fullVal === selectedChild) opt.prop('selected', true);
                $child.append(opt);
            });
        } else {
            $child.hide();
        }
    }

    function syncFromExisting() {
        if (!existingVal) return;

        var parentSelected = '';
        var childSelected = '';

        var parts = existingVal.split(' - ');
        if (parts.length > 1) {
            parentSelected = $.trim(parts[0]);
            childSelected = existingVal;
        } else {
            parentSelected = existingVal;
            childSelected = '';
        }

        if (kategoriMap.hasOwnProperty(parentSelected)) {
            $parent.val(parentSelected);
            fillChild(parentSelected, childSelected);

            if (childSelected) $rawKat.val(childSelected).trigger('change');
            else $rawKat.val(parentSelected).trigger('change');
        }
    }

    $parent.on('change', function () {
        var v = $(this).val();
        if (!v) {
            $child.hide().empty();
            $rawKat.val('').trigger('change');
            return;
        }

        var childs = kategoriMap[v] || null;
        if (childs && childs.length) {
            fillChild(v, '');
            $rawKat.val('').trigger('change');
        } else {
            fillChild(v, '');
            $rawKat.val(v).trigger('change');
        }
    });

    $child.on('change', function () {
        var v = $(this).val();
        if (v) $rawKat.val(v).trigger('change');
    });

    syncFromExisting();
}

/**
 * Ubah input status_aktif jadi tombol "Aktif / Non-Aktif" DI FORM
 */
function initStatusToggle() {
    var $status = $('#status_aktif');
    if (!$status.length) $status = $('input[name="status_aktif"], select[name="status_aktif"]');
    if (!$status.length) return;

    if (!$status.val()) $status.val('Aktif');

    var $oldWrapper = $status.data('status-wrapper');
    if ($oldWrapper) $oldWrapper.remove();

    var current = $.trim(($status.val() || '').toString());
    var $btnGroup = $('<div class="btn-group" role="group"></div>');

    function makeBtn(value, text, type) {
        var active = current.toLowerCase() === value.toLowerCase();
        return $('<button type="button" class="btn btn-sm btn-' + type + (active ? ' active' : '') + '"></button>')
            .text(text)
            .attr('data-value', value);
    }

    var $btnAktif = makeBtn('Aktif', 'Aktif', 'success');
    var $btnNon   = makeBtn('Non-Aktif', 'Non-Aktif', 'secondary');

    $btnGroup.append($btnAktif).append($btnNon);

    $btnGroup.on('click', 'button', function () {
        var val = $(this).data('value');
        $status.val(val);
        $btnGroup.find('button').removeClass('active');
        $(this).addClass('active');
    });

    $status.hide();
    $status.after($btnGroup);
    $status.data('status-wrapper', $btnGroup);
}

// setiap kali modal Tambah/Edit Supplier muncul
$(document).off('shown.bs.modal.suplyerM7').on('shown.bs.modal.suplyerM7', '#modalM7', function () {
    initKategoriDropdownTambah();
    initStatusToggle();
});

var Tabel = function () {
    "use strict";
    return {
        init: function (base_url) {
            getTabel(base_url);
        }
    };
}();
