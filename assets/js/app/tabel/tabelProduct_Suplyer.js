console.log("LOADED: tabelProduct_Suplyer.js (OVERRIDE sethargajual)");
window.__PS_SET_HARGA_JUAL = true;

var getTabel = function (base_url) {
    var yAdd = String(Master.yAdd || "T");
    var scope = String(Master.scope || "hq");
    var controller = String(Master.controller || "Product_Suplyer");

    var idTabel = String(Master.idTabel || "data-table");
    console.log("ID Tabel:", idTabel);

    if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
        $("#" + idTabel).DataTable({
            dom: yAdd == "Y" ? '<"#add">frtip' : 'frtip',
            buttons: [
                { extend: 'copy', className: 'btn-sm' },
                { extend: 'csv', className: 'btn-sm' },
                { extend: 'excel', className: 'btn-sm' },
                { extend: 'pdf', className: 'btn-sm' },
                { extend: 'print', className: 'btn-sm' }
            ],
            responsive: true,
            autoFill: true,
            colReorder: false,
            keys: false,
            rowReorder: false,
            select: true,
            pageLength: 1000,
            columnDefs: [
                { targets: [7, 8], className: "text-right" },
                { targets: [0, 1, 6], className: "text-center" }
            ],
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: base_url + scope + "/" + controller + "/ajax_list",
                type: "POST",
                cache: true
            }
        });
    }

    var href = base_url + scope + "/" + controller + "/downloadTemplate";
    var href2 = base_url + scope + "/" + controller + "/printData";

    $("#add").append(
        "<div class='btn-group'>" +
        "<button id='addM7' type='button' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i></button>" +
        "<a href='" + href + "' class='btn btn-success btn-md'><i class='fa fa-download'></i> Download Template</a>" +
        "<input type='file' style='display:none' data-input='false' data-buttonText='Upload CSV PNS' id='uploadexcel' name='uploadexcel'>" +
        "<button type='button' id='klikupload' class='btn btn-warning btn-md'><i class='fa fa-upload'></i> Upload Excel</button>" +
        "<a href='" + href2 + "' class='btn btn-primary btn-md'><i class='fa fa-download'></i> Download Data</a>" +
        "</div>"
    );

    function showloading(action) {
        if (typeof $.LoadingOverlay === "function") {
            $.LoadingOverlay(action, { image: "", fontawesome: "fa fa-cog fa-spin" });
        }
    }

    /**
     * =========================================================
     * OVERRIDE: SET HARGA JUAL (PASTI MASUK Product_Suplyer)
     * =========================================================
     */
    $(document)
        .off("click.ps_sethargajual", ".sethargajual")
        .on("click.ps_sethargajual", ".sethargajual", function (e) {
            e.preventDefault();
            e.stopImmediatePropagation();

            var id = $(this).attr("data-id") || $(this).data("id") || "";
            if (!id) {
                alert("ID barang kosong");
                return;
            }

            var url = base_url + scope + "/" + controller + "/sethargajual";
            var bodyId = String(Master.body || "bodyM7");
            var modalId = String(Master.modal || "modalM7");

            showloading("show");

            $.ajax({
                url: url,
                type: "POST",
                data: { id: id },
                dataType: "html",
                cache: false
            })
            .done(function (html) {
                $("#" + bodyId).html(html);
                $("#" + modalId).modal({ backdrop: "static", keyboard: false });
            })
            .fail(function (xhr) {
                console.log(xhr.responseText);
                alert("Gagal load set harga jual. Cek console.");
            })
            .always(function () {
                showloading("hide");
            });
        });

    /**
     * =========================================================
     * SUBMIT: SAVE HARGA JUAL (AJAX) -> Product_Suplyer/savehargajual
     * =========================================================
     */
    $(document)
        .off("submit.ps_savehargajual", "#formSetHJual")
        .on("submit.ps_savehargajual", "#formSetHJual", function (e) {
            e.preventDefault();
            e.stopImmediatePropagation();

            var $form = $(this);
            var bodyId = String(Master.body || "bodyM7");

            var idbarang = $form.find("input[name='idbarang']").val() || "";
            var actionUrl = $form.attr("action");

            // Paksa action ke controller ini kalau masih nyasar
            if (!actionUrl || actionUrl.indexOf("/" + controller + "/") === -1) {
                actionUrl = base_url + scope + "/" + controller + "/savehargajual";
            }

            showloading("show");

            $.ajax({
                url: actionUrl,
                type: "POST",
                data: $form.serialize(),
                dataType: "json",
                cache: false
            })
            .done(function (res) {
                var sukses = (res && (res.Sukses === "Y" || res.sukses === "Y"));
                var pesan = (res && (res.Pesan || res.pesan)) ? (res.Pesan || res.pesan) : (sukses ? "Berhasil" : "Gagal");

                if (typeof swal === "function") {
                    swal(sukses ? "Sukses" : "Gagal", pesan, sukses ? "success" : "warning");
                } else {
                    alert(pesan);
                }

                if (sukses && idbarang) {
                    // reload modal supaya value terisi dari DB
                    var urlReload = base_url + scope + "/" + controller + "/sethargajual";
                    $.post(urlReload, { id: idbarang }, function (html) {
                        $("#" + bodyId).html(html);
                    }, "html");
                }
            })
            .fail(function (xhr) {
                console.log(xhr.responseText);
                alert("Gagal simpan. Cek console.");
            })
            .always(function () {
                showloading("hide");
            });
        });
};

var Tabel = function () {
    "use strict";
    return {
        init: function (base_url) {
            getTabel(base_url);
        }
    };
}();
