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

        /*
        let filter = {
            datefrom: $("#date-from").val(),
            dateto: $("#date-to").val(),
            idregional: FilterRegional.val(),
            idarea: FilterArea.val(),
            idteamleader: FilterTeamLeader.val(),
            idsales: FilterSales.val(),
            opsitampil : OpsiTampil,
            idprovinsi : FilterProvinsi.val(),
            idkabupaten : FilterKabupaten.val(),
            idkecamatan : FilterKecamatan.val(),
            idkelurahan : FilterKelurahan.val()
        };


        */
        var form = $("#formcinta");
                    $("<input />")
                                .attr("type", "hidden")
                                .attr("name", "datefrom")
                                .attr("value", $("#date-from").val())
                                .appendTo(form);
                    $("<input />")
                                .attr("type", "hidden")
                                .attr("name", "dateto")
                                .attr("value", $("#date-to").val())
                                .appendTo(form);
                    $("<input />")
                                .attr("type", "hidden")
                                .attr("name", "idregional")
                                .attr("value", FilterRegional.val())
                                .appendTo(form);
                    $("<input />")
                                .attr("type", "hidden")
                                .attr("name", "idarea")
                                .attr("value", FilterArea.val())
                                .appendTo(form);
                    $("<input />")
                                .attr("type", "hidden")
                                .attr("name", "idteamleader")
                                .attr("value", FilterTeamLeader.val())
                                .appendTo(form);
                    $("<input />")
                                .attr("type", "hidden")
                                .attr("name", "idsales")
                                .attr("value", FilterSales.val())
                                .appendTo(form);
                    $("<input />")
                                .attr("type", "hidden")
                                .attr("name", "opsi")
                                .attr("value", "team")
                                .appendTo(form);




        var bulan = $("#bulan").val();
        form.attr("action", base_url + scope + "/" + controller + "/printData/" );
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

    // ------------------
    // BOKI
    // ------------------
    // Get DOMs
    let dateInitialized = false;
   
    let FilterDateFrom = $("#date-from");
    let FilterDateTo = $("#date-to");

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
        if (!dateInitialized) {
            return;
        }
        // FilterRegional.empty();
        // FilterArea.empty();
        // FilterTeamLeader.empty();
        // FilterSales.empty();
        filter();
    });

    FilterDateTo.datepicker({
        todayHighlight: true,
        autoclose: true,
        format: "yyyy-mm-dd",
    }).on("changeDate", function (e) {
        if (!dateInitialized) {
            return;
        }
        // FilterRegional.empty();
        // FilterArea.empty();
        // FilterTeamLeader.empty();
        // FilterSales.empty();
        filter();
    });

    // var d = new Date();
    // var currMonth = d.getMonth();
    // var currYear = d.getFullYear();
    // var startDate = new Date(currYear, currMonth, 1);
    $("#contentWilayah").css("visibility","hidden");

    $(function() {
        $('input:radio[name="opsitampil"]').change(function() {
            if ($(this).val() == '1') {
                $("#contentTeam").css("visibility","visible");
                $("#contentWilayah").css("visibility","hidden");
            } else {
                $("#contentTeam").css("visibility","hidden");
                $("#contentWilayah").css("visibility","visible");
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

                // Query parameters will be ?search=[term]&type=public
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

                // Query parameters will be ?search=[term]&type=public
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

                // Query parameters will be ?search=[term]&type=public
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

                // Query parameters will be ?search=[term]&type=public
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
        ajax: {
            method: "POST",
            url: base_url  + "Tools" + "/getProvinsi",
            dataType: "json",
            delay: 250,
            data: function (params) {
                var query = {
                    q: params.term,
                }
                // Query parameters will be ?search=[term]&type=public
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
        // alert("here");
        filter();
    });

    FilterKabupaten.select2({
        ajax: {
            method: "POST",
            url: base_url  + "Tools" + "/getKabupaten",
            dataType: "json",
            delay: 250,
            data: function (params) {
                var query = {
                    q: params.term,
                    idprovinsi: FilterProvinsi.val() ? FilterProvinsi.val() : "none",
                }

                // Query parameters will be ?search=[term]&type=public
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
        ajax: {
            method: "POST",
            url: base_url  + "Tools" + "/getKecamatan",
            dataType: "json",
            delay: 250,
            data: function (params) {
                var query = {
                    q: params.term,
                    idkabupaten: FilterKabupaten.val() ? FilterKabupaten.val() : "none",
                }

                // Query parameters will be ?search=[term]&type=public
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
        ajax: {
            method: "POST",
            url: base_url  + "Tools" + "/getKelurahan",
            dataType: "json",
            delay: 250,
            data: function (params) {
                var query = {
                    q: params.term,
                    idkecamatan: FilterKecamatan.val() ? FilterKecamatan.val() : "none",
                }

                // Query parameters will be ?search=[term]&type=public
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






    // Initial load
    gotabel({
        datefrom: $("#date-from").val(),
        dateto: $("#date-to").val(),
        idregional: FilterRegional.val(),
        idarea: FilterArea.val(),
        idteamleader: FilterTeamLeader.val(),
        idsales: FilterSales.val(),
    });

    // Resolve filters
    function filter() {
        // alert("masuk sini");
        let filter = {
            datefrom: $("#date-from").val(),
            dateto: $("#date-to").val(),
            idregional: FilterRegional.val(),
            idarea: FilterArea.val(),
            idteamleader: FilterTeamLeader.val(),
            idsales: FilterSales.val(),
            opsitampil : OpsiTampil,
            idprovinsi : FilterProvinsi.val(),
            idkabupaten : FilterKabupaten.val(),
            idkecamatan : FilterKecamatan.val(),
            idkelurahan : FilterKelurahan.val()
        };

        console.log(filter);
        gotabel(filter);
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