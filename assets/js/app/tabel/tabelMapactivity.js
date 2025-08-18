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

    // $(document).on("click", "#labarugi", function() {
    //     awal = "tidak";
    //     labarugi();
    // });

    function gotabel(filter) {
        awal = "tidak";
        console.log(filter);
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
                    { extend: 'print', className: 'btn-sm' }
                ],
                pageLength: 100,
                responsive: false,
                autoFill: true,
                colReorder: false,
                keys: false,
                rowReorder: false,
                select: true,
                // columnDefs: [
                //     {
                //         targets: [9, 10], // your case first column
                //         className: "text-right"
                //     },
                //     {
                //         targets: [0, 5, 6, 7, 8], // your case first column
                //         className: "text-center"
                //     }
                // ],
                processing: true, //Feature control the processing indicator.
                serverSide: true, //Feature control DataTables' server-side processing mode.
                order: [], //Initial no order.

                // Load data for the table's content from an Ajax source
                ajax: {
                    url: base_url + scope + "/" + controller + "/ajax_list",
                    type: "POST",
                    cache: true,
                    data: filter,
                },
                "initComplete": function (settings, json) {
                    $.LoadingOverlay("hide");
                    // call your function here
                }
            });
        }

    }


    function goExcel() {
        // var idcabang = $("#pilihcabang").val();
        var form = $("#formcinta");
        // 	$("<input />")
        // 	.attr("type", "hidden")
        // 	.attr("name", "idcabang")
        // 	.attr("value", idcabang)
        // 	.appendTo(form);
        var bulan = $("#bulan").val();
        form.attr("action", base_url + scope + "/" + controller + "/printData/" + bulan);
        form.attr("method", "POST");
        form.submit();
    }


    $(document).on("click", "#goexcel", function (e) {
        goExcel();
    });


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