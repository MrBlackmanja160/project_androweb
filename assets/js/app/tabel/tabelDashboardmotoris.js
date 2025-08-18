var getTabel = function (base_url) {
    let yAdd = String(Master.yAdd);
    let scope = String(Master.scope);
    let controller = String(Master.controller);

    var awal = "ya";

    idTabel = String(Master.idTabel);

    let optionsBar = {
        chart: {
            height: 350,
            type: 'bar',
        },
        colors: [
            '#FF9900',
            '#F96F13',
            '#FF009D',
            '#9900FF',
            '#00CCFF',
        ],
        plotOptions: {
            bar: {
                horizontal: true,
                distributed: true,
            }
        },
        dataLabels: {
            enabled: true,
            formatter: function (value) {
                return formatNumber(value, 0);
            }
        },
        tooltip: {
            y: {
                formatter: function (value) {
                    return "Rp " + formatNumber(value, 0);
                }
            }
        },
        series: [],
        noData: {
            text: 'Tidak ada data'
        },
        xaxis: {
            labels: {
                formatter: function (value) {
                    return formatNumber(value, 0);
                }
            },
        },
        legend: {
            show: false,
        }
    }

    let optionsLine = {
        chart: {
            height: 350,
            type: 'line',
        },
        stroke: {
            curve: 'smooth',
        },
        colors: [
            '#FF9900',
            '#F96F13',
            '#FF009D',
            '#9900FF',
            '#00CCFF',
        ],
        dataLabels: {
            enabled: false,
            formatter: function (value) {
                return formatNumber(value, 0);
            }
        },
        series: [],
        noData: {
            text: 'Tidak ada data'
        },
        yaxis: {
            labels: {
                formatter: function (value) {
                    return formatNumber(value, 0);
                }
            },
        },
    }

    // ------------------
    // Filters
    // ------------------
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

    let FilterProduk = $("#produk");

    // Charts    
    let chartRankingByCheckin = $("#chart-ranking-by-checkin").length ? new ApexCharts(document.querySelector("#chart-ranking-by-checkin"), optionsBar) : null;

    let chartPenjualanByQty = $("#chart-penjualan-by-qty").length ? new ApexCharts(document.querySelector("#chart-penjualan-by-qty"), optionsLine) : null;
    let chartPenjualanByNominal = $("#chart-penjualan-by-nominal").length ? new ApexCharts(document.querySelector("#chart-penjualan-by-nominal"), optionsLine) : null;

    let chartRankingByProduk = $("#chart-ranking-by-produk").length ? new ApexCharts(document.querySelector("#chart-ranking-by-produk"), optionsBar) : null;
    let chartPenjualanProdukByQty = $("#chart-penjualan-produk-by-qty").length ? new ApexCharts(document.querySelector("#chart-penjualan-produk-by-qty"), optionsLine) : null;
    let chartPenjualanProdukByNominal = $("#chart-penjualan-produk-by-nominal").length ? new ApexCharts(document.querySelector("#chart-penjualan-produk-by-nominal"), optionsLine) : null;

    let chartPenjualanQtySalesPerProduk = $("#chart-penjualan-qty-sales-per-produk").length ? new ApexCharts(document.querySelector("#chart-penjualan-qty-sales-per-produk"), optionsLine) : null;
    let chartPenjualanNominalSalesPerProduk = $("#chart-penjualan-nominal-sales-per-produk").length ? new ApexCharts(document.querySelector("#chart-penjualan-nominal-sales-per-produk"), optionsLine) : null;

    let containerDistribusi = $("#container-distribusi");

    if (chartRankingByCheckin) {
        chartRankingByCheckin.render();
    }

    if (chartPenjualanByQty) {
        chartPenjualanByQty.render();
    }
    if (chartPenjualanByNominal) {
        chartPenjualanByNominal.render();
    }

    if (chartRankingByProduk) {
        chartRankingByProduk.render();
    }
    if (chartPenjualanProdukByQty) {
        chartPenjualanProdukByQty.render();
    }
    if (chartPenjualanProdukByNominal) {
        chartPenjualanProdukByNominal.render();
    }

    if (chartPenjualanQtySalesPerProduk) {
        chartPenjualanQtySalesPerProduk.render();
    }
    if (chartPenjualanNominalSalesPerProduk) {
        chartPenjualanNominalSalesPerProduk.render();
    }

    // Chart summary
    let loadingRankingByCheckin = $("#loading-ranking-by-checkin");
    let labelTotalRankingByCheckin = $("#label-total-ranking-by-checkin");

    let labelTotalPenjualanByQty = $("#label-total-penjualan-by-qty");
    let labelTotalPenjualanByNominal = $("#label-total-penjualan-by-nominal");

    let labelTotalRankingByProduk = $("#label-total-ranking-by-produk");
    let labelTotalPenjualanProdukByQty = $("#label-total-penjualan-produk-by-qty");
    let labelTotalPenjualanProdukByNominal = $("#label-total-penjualan-produk-by-nominal");

    let labelTotalPenjualanQtySalesPerProduk = $("#label-total-penjualan-qty-sales-per-produk");
    let labelTotalPenjualanNominalSalesPerProduk = $("#label-total-penjualan-nominal-sales-per-produk");
    let tableTotalPenjualanQtySalesPerProduk = $("#table-penjualan-qty-sales-per-produk");
    let tableTotalPenjualanNominalSalesPerProduk = $("#table-penjualan-nominal-sales-per-produk");

    // Loading bars
    let loadingPenjualanByQty = $("#loading-penjualan-by-qty");
    let loadingPenjualanByNominal = $("#loading-penjualan-by-nominal");

    let loadingRankingByProduk = $("#loading-ranking-by-produk");
    let loadingPenjualanProdukByQty = $("#loading-penjualan-produk-by-qty");
    let loadingPenjualanProdukByNominal = $("#loading-penjualan-produk-by-nominal");

    let loadingPenjualanQtySalesPerProduk = $("#loading-penjualan-qty-sales-per-produk");
    let loadingPenjualanNominalSalesPerProduk = $("#loading-penjualan-nominal-sales-per-produk");

    let loadingDistribusi = $("#loading-distribusi");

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

    // Radio 
    $("#filter-wilayah").hide();
    $("input:radio[name='opsitampil']").change(function () {
        let id = $(this).attr("id");
        switch (id) {
            case "radio-wilayah":
                $("#filter-team").hide();
                $("#filter-wilayah").show();
                break;
            default:
                $("#filter-team").show();
                $("#filter-wilayah").hide();
                break;
        }
    });

    let initialDateFrom = new Date();
    initialDateFrom.setMonth(initialDateFrom.getMonth());
    initialDateFrom.setDate("1");

    // FilterDateFrom.datepicker("setDate", initialDateFrom);
    FilterDateFrom.datepicker("setDate", new Date());
    FilterDateTo.datepicker("setDate", new Date());
    dateInitialized = true;

    // ------------------
    // Select2
    // ------------------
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
        resetLabelPenjualanSalesPerProduk();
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
        resetLabelPenjualanSalesPerProduk();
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

                // Query parameters will be ?search=[term]&type=public
                return query;
            }
        },
        placeholder: "Cari Team Leader",
        allowClear: true
    }).change(function () {
        OpsiTampil = "team";
        FilterSales.empty();
        resetLabelPenjualanSalesPerProduk();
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
        width: "100%",
        ajax: {
            method: "POST",
            url: base_url + "Tools" + "/getProvinsi",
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

                // Query parameters will be ?search=[term]&type=public
                return query;
            }
        },
        placeholder: "Cari Kecamatan",
        allowClear: true
    }).change(function () {
        OpsiTampil = "wilayah";
        filter();
    });

    FilterProduk.select2({
        width: "100%",
        ajax: {
            method: "POST",
            url: base_url + scope + "/" + controller + "/getProduk",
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
        placeholder: "Cari Produk",
        allowClear: false,
    }).change(function () {
        filter();
    });

    // Initial value filter produk
    // $.ajax({
    //     method: "POST",
    //     url: base_url + scope + "/" + controller + "/getProduk",
    //     data: {
    //         datefrom: FilterDateFrom.val(),
    //         dateto: FilterDateTo.val(),
    //     },
    //     success: function (response) {
    //         if (response.results.length) {
    //             let initVal = response.results[0];

    //             FilterProduk.html(`<option value="` + initVal.id + `">` + initVal.text + `</option>`);
    //             FilterProduk.val(initVal.id);

    //             FilterProduk.trigger("change");
    //         }
    //     }
    // });

    // ------------------
    // Resolve filters
    // ------------------
    function filter() {
        let filter = {
            datefrom: FilterDateFrom.val(),
            dateto: FilterDateTo.val(),
            idregional: FilterRegional.val(),
            idarea: FilterArea.val(),
            idteamleader: FilterTeamLeader.val(),
            idsales: FilterSales.val(),
            // opsitampil: OpsiTampil,
            // idprovinsi: FilterProvinsi.val(),
            // idkabupaten: FilterKabupaten.val(),
            // idkecamatan: FilterKecamatan.val(),
            // idkelurahan: FilterKelurahan.val()
        };

        getRankingCheckinBySales(filter);
        gotabel(filter);

        // getPenjualanNasionalByQty(filter);
        // getPenjualanNasionalByNominal(filter);

        // // Produk
        // getRankingPenjualanByProduk(filter);

        // filter.idbarang = FilterProduk.val();
        // getPenjualanProdukByQty(filter);
        // getPenjualanProdukByNominal(filter);

        // getPenjualanSalesQtyPerProduk(filter);
        // getPenjualanSalesNominalPerProduk(filter);

        // if (OpsiTampil != "team") {
        //     resetLabelPenjualanSalesPerProduk();
        // }

        // getDistribusi(filter);
    }

    filter();

    function getPenjualanNasionalByQty(filter) {
        if (!chartPenjualanByQty) {
            return;
        }

        loadingPenjualanByQty.show();

        // Request
        $.ajax({
            method: "POST",
            url: base_url + scope + "/" + controller + "/getPenjualanNasionalByQty",
            data: filter,
            success: function (response) {
                let median = calculateMedian(response);
                chartPenjualanByQty.updateOptions({
                    annotations: {
                        yaxis: [
                            {
                                y: median,
                                borderColor: '#9900FF',
                                label: {
                                    borderColor: '#9900FF',
                                    style: {
                                        color: '#fff',
                                        background: '#9900FF'
                                    },
                                    text: 'Rata-rata : ' + formatNumber(median, 1)
                                }
                            }
                        ]
                    }
                });

                chartPenjualanByQty.updateSeries([{
                    name: 'Qty',
                    data: response,
                }]);

                // Summary
                let total = 0;
                response.forEach(e => {
                    total += parseFloat(e.y);
                });
                labelTotalPenjualanByQty.html(formatNumber(total));

                loadingPenjualanByQty.hide();
            }
        });
    }

    function getPenjualanNasionalByNominal(filter) {
        if (!chartPenjualanByNominal) {
            return;
        }

        loadingPenjualanByNominal.show();

        // Request
        $.ajax({
            method: "POST",
            url: base_url + scope + "/" + controller + "/getPenjualanNasionalByNominal",
            data: filter,
            success: function (response) {
                let median = calculateMedian(response);
                chartPenjualanByNominal.updateOptions({
                    colors: [
                        '#FF009D',
                    ],
                    tooltip: {
                        y: {
                            formatter: function (value) {
                                return "Rp " + formatNumber(value, 0);
                            }
                        }
                    },
                    annotations: {
                        yaxis: [
                            {
                                y: median,
                                borderColor: '#00CCFF',
                                label: {
                                    borderColor: '#00CCFF',
                                    style: {
                                        color: '#fff',
                                        background: '#00CCFF'
                                    },
                                    text: 'Rata-rata : ' + formatNumber(median, 1)
                                }
                            }
                        ]
                    }
                });

                chartPenjualanByNominal.updateSeries([{
                    name: 'Nominal',
                    data: response,
                }]);

                // Summary
                let total = 0;
                response.forEach(e => {
                    total += parseFloat(e.y);
                });
                labelTotalPenjualanByNominal.html(formatNumber(total));

                loadingPenjualanByNominal.hide();
            }
        });
    }

    // ------------------

    // function getRankingPenjualanByProduk(filter) {
    function getRankingCheckinBySales(filter) {
        if (!chartRankingByCheckin) {
            return;
        }

        loadingRankingByCheckin.show();

        // Request
        $.ajax({
            method: "POST",
            url: base_url + scope + "/" + controller + "/getRankingCheckinPerSales",
            data: filter,
            success: function (response) {
                let median = calculateMedian(response);
                chartRankingByCheckin.updateOptions({
                    chart: {
                        height: 120 + (response.length * 20),
                    },
                    annotations: {
                        xaxis: [
                            {
                                x: median,
                                borderColor: '#00CCFF',
                                label: {
                                    borderColor: '#00CCFF',
                                    style: {
                                        color: '#fff',
                                        background: '#00CCFF'
                                    },
                                    text: 'Rata-rata : ' + formatNumber(median, 1)
                                }
                            }
                        ]
                    }
                });

                chartRankingByCheckin.updateSeries([{
                    name: 'Jumlah Visit',
                    data: response,
                }]);

                // Summary
                let total = 0;
                response.forEach(e => {
                    total += parseFloat(e.y);
                });
                labelTotalRankingByCheckin.html(formatNumber(total));

                loadingRankingByCheckin.hide();
            }
        });
    }

    function getPenjualanProdukByQty(filter) {
        if (!chartPenjualanProdukByQty) {
            return;
        }

        loadingPenjualanProdukByQty.show();

        // Label
        let select2 = FilterProduk.select2("data");
        if (select2.length) {
            $("#label-penjualan-produk-by-qty").html("Penjualan Produk '" + select2[0].text + "' by Qty");
        }

        // Request
        $.ajax({
            method: "POST",
            url: base_url + scope + "/" + controller + "/getPenjualanProdukByQty",
            data: filter,
            success: function (response) {
                let median = calculateMedian(response);
                chartPenjualanProdukByQty.updateOptions({
                    colors: [
                        '#9900FF',
                    ],
                    annotations: {
                        yaxis: [
                            {
                                y: median,
                                borderColor: '#FF9900',
                                label: {
                                    borderColor: '#FF9900',
                                    style: {
                                        color: '#fff',
                                        background: '#FF9900'
                                    },
                                    text: 'Rata-rata : ' + formatNumber(median, 1)
                                }
                            }
                        ]
                    }
                });

                chartPenjualanProdukByQty.updateSeries([{
                    name: 'Qty',
                    data: response,
                }]);

                // Summary
                let total = 0;
                response.forEach(e => {
                    total += parseFloat(e.y);
                });
                labelTotalPenjualanProdukByQty.html(formatNumber(total));

                loadingPenjualanProdukByQty.hide();
            }
        });
    }

    function getPenjualanProdukByNominal(filter) {
        if (!chartPenjualanProdukByNominal) {
            return;
        }

        loadingPenjualanProdukByNominal.show();

        // Label
        let select2 = FilterProduk.select2("data");
        if (select2.length) {
            $("#label-penjualan-produk-by-nominal").html("Penjualan Produk " + select2[0].text + "' by Nominal");
        }
        // Request
        $.ajax({
            method: "POST",
            url: base_url + scope + "/" + controller + "/getPenjualanProdukByNominal",
            data: filter,
            success: function (response) {
                let median = calculateMedian(response);
                chartPenjualanProdukByNominal.updateOptions({
                    colors: [
                        '#00CCFF',
                    ],
                    tooltip: {
                        y: {
                            formatter: function (value) {
                                return "Rp " + formatNumber(value, 0);
                            }
                        }
                    },
                    annotations: {
                        yaxis: [
                            {
                                y: median,
                                borderColor: '#FF009D',
                                label: {
                                    borderColor: '#FF009D',
                                    style: {
                                        color: '#fff',
                                        background: '#FF009D'
                                    },
                                    text: 'Rata-rata : ' + formatNumber(median, 1)
                                }
                            }
                        ]
                    },
                });

                chartPenjualanProdukByNominal.updateSeries([{
                    name: 'Nominal',
                    data: response,
                }]);

                // Summary
                let total = 0;
                response.forEach(e => {
                    total += parseFloat(e.y);
                });
                labelTotalPenjualanProdukByNominal.html(formatNumber(total));

                loadingPenjualanProdukByNominal.hide();
            }
        });
    }

    // ------------------

    function getPenjualanSalesQtyPerProduk(filter) {
        if (!chartPenjualanQtySalesPerProduk) {
            return;
        }

        loadingPenjualanQtySalesPerProduk.show();

        // Label
        let select2 = FilterSales.select2("data");
        if (select2.length) {
            $("#label-penjualan-qty-sales-per-produk").html("Penjualan Qty Sales '" + select2[0].text + "' per Produk");
        }
        // Request
        $.ajax({
            method: "POST",
            url: base_url + scope + "/" + controller + "/getPenjualanSalesQtyPerProduk",
            data: filter,
            success: function (response) {
                let colors = new BokiColor().distinctMaterialColors(response.length);
                chartPenjualanQtySalesPerProduk.updateOptions({
                    colors: colors,
                    tooltip: {
                        y: {
                            formatter: function (value) {
                                return value ? formatNumber(value) : 0;
                            }
                        }
                    },
                    xaxis: {
                        labels: {
                            formatter: function (value) {
                                let date = new Date(value);
                                return formatDate(date);
                            }
                        }
                    }
                });

                chartPenjualanQtySalesPerProduk.updateSeries(rebuildPerProdukSeries(response));

                // Summary
                let total = 0;
                response.forEach(e => {
                    e.data.forEach(d => {
                        total += parseFloat(d.y);
                    });
                });
                labelTotalPenjualanQtySalesPerProduk.html(formatNumber(total));

                // Summary table
                fillSummaryTable(tableTotalPenjualanQtySalesPerProduk, response);

                loadingPenjualanQtySalesPerProduk.hide();
            }
        });
    }

    function getPenjualanSalesNominalPerProduk(filter) {
        if (!chartPenjualanNominalSalesPerProduk) {
            return;
        }

        loadingPenjualanNominalSalesPerProduk.show();

        // Label
        let select2 = FilterSales.select2("data");
        if (select2.length) {
            $("#label-penjualan-nominal-sales-per-produk").html("Penjualan Nominal Sales '" + select2[0].text + "' per Produk");
        }
        // Request
        $.ajax({
            method: "POST",
            url: base_url + scope + "/" + controller + "/getPenjualanSalesNominalPerProduk",
            data: filter,
            success: function (response) {
                let colors = new BokiColor().distinctMaterialColors(response.length);
                chartPenjualanNominalSalesPerProduk.updateOptions({
                    colors: colors,
                    tooltip: {
                        y: {
                            formatter: function (value) {
                                return "Rp " + (value ? formatNumber(value) : 0);
                            }
                        }
                    },
                    xaxis: {
                        labels: {
                            formatter: function (value) {
                                let date = new Date(value);
                                return formatDate(date);
                            }
                        }
                    }
                });

                chartPenjualanNominalSalesPerProduk.updateSeries(rebuildPerProdukSeries(response));

                // Summary
                let total = 0;
                response.forEach(e => {
                    e.data.forEach(d => {
                        total += parseFloat(d.y);
                    });
                });
                labelTotalPenjualanNominalSalesPerProduk.html(formatNumber(total));

                // Summary table
                fillSummaryTable(tableTotalPenjualanNominalSalesPerProduk, response);

                loadingPenjualanNominalSalesPerProduk.hide();
            }
        });
    }

    function getDistribusi(filter) {
        // Clear container
        containerDistribusi.html('');
        loadingDistribusi.show();

        // Request
        $.ajax({
            method: "POST",
            url: base_url + scope + "/" + controller + "/getDistribusi",
            data: filter,
            success: function (response) {
                loadingDistribusi.hide();

                // No data
                if (!response.length) {
                    containerDistribusi.append(`
                        <div class="col text-center py-3">
                            <i class="fas fa-info-circle"></i> Tidak ada data <b>distribusi</b>
                        </div>
                    `);
                    return;
                }

                response.forEach((r) => {
                    let series = [
                        parseInt(r["check_prod"]),
                        // parseInt(r["check_comp1"]),
                        // parseInt(r["check_comp2"]),
                        // parseInt(r["check_comp3"]),
                        // parseInt(r["check_comp4"]),
                        // parseInt(r["check_comp5"]),
                    ];
                    let labels = [
                        r["nama"],
                        // r["competitor1"],
                        // r["competitor2"],
                        // r["competitor3"],
                        // r["competitor4"],
                        // r["competitor5"],
                    ];

                    let allItemsExist = parseInt(r["check_prod"]);
                    for (let i = 1; i <= 5; i++) {
                        let s = r["check_comp" + i];
                        let l = r["competitor" + i];
                        if (l) {
                            series.push(parseInt(s));
                            labels.push(l);
                            allItemsExist = true;
                        }
                    }

                    if (!allItemsExist) {
                        return;
                    }

                    // Label
                    let label = "";
                    let select2 = FilterArea.select2("data");
                    if (select2.length) {
                        label = `<i class="fas fa-map-marker-alt"></i> ` + select2[0].text;
                    }

                    // Create DOMs
                    containerDistribusi.append(`
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="p-10 m-b-40 text-center">
                                <h4>Distribusi ${r.nama}</h4>
                                ${label}
                                <div id="chart-distribusi-${r.idbarang}"></div>
                            </div>
                        </div>
                    `);

                    // Pie chart options
                    let optionsPie = {
                        colors: [
                            '#FF9900',
                            '#F96F13',
                            '#FF009D',
                            '#9900FF',
                            '#00CCFF',
                            '#0077FF',
                        ],
                        series: series,
                        chart: {
                            width: "100%",
                            type: 'donut',
                        },
                        legend: {
                            position: 'bottom'
                        },
                        labels: labels,
                        noData: {
                            text: 'Tidak ada data'
                        },
                    };

                    // Create chart
                    let chartDistribusi = $(`#chart-distribusi-${r.idbarang}`).length ? new ApexCharts(document.querySelector(`#chart-distribusi-${r.idbarang}`), optionsPie) : null;
                    if (chartDistribusi) {
                        chartDistribusi.render();
                    }
                });
            }
        });

    }

    // ------------------
    // Helpers
    // ------------------

    function calculateMedian(responseData) {
        let median = 0;
        responseData.forEach(element => {
            median += parseInt(element.y);
        });
        median /= responseData.length;
        return median;
    }

    function formatNumber(num, fixed) {
        var decimalPart;

        var array = Math.floor(num).toString().split('');
        var index = -3;
        while (array.length + index > 0) {
            array.splice(index, 0, '.');
            index -= 4;
        }

        if (fixed > 0) {
            decimalPart = num.toFixed(fixed).split(".")[1];
            return array.join('') + "," + decimalPart;
        }
        return array.join('');
    };

    function rebuildPerProdukSeries(response) {
        // Collect dates
        // Dates may only occur once, use set instead of array
        let dates = new Set();
        response.forEach((r) => {
            r.data.forEach((d) => {
                dates.add(d.x);
            });
        });
        dates = [...dates];
        dates.sort();

        // Build new series with same data length & indexes for every series
        let series = [];
        response.forEach((r) => {
            let tempData = [];

            dates.forEach((date) => {
                let found = r.data.find((singleData) => {
                    return singleData.x == date;
                });

                if (found) {
                    tempData.push(found);
                } else {
                    tempData.push({
                        x: date,
                        y: 0,
                    });
                }
            });
            series.push({
                name: r.name,
                data: tempData,
            })
        });
        return series;
    }

    function fillSummaryTable(table, response) {
        let tbody = table.find("tbody");
        tbody.html('');
        response.forEach(r => {
            let name = r.name;
            let total = 0;
            r.data.forEach(d => {
                total += parseFloat(d.y);
            });

            tbody.append(`
                <tr>
                    <td>${name}</td>
                    <td class="text-right">${formatNumber(total)}</td>
                </tr>
            `);
        });

        table.DataTable();
    }

    function resetLabelPenjualanSalesPerProduk() {
        $("#label-penjualan-qty-sales-per-produk").html("Penjualan Qty Sales # per Produk");
        $("#label-penjualan-nominal-sales-per-produk").html("Penjualan Nominal Sales # per Produk");
    }

    function formatDate(value) {
        let d = String(value.getDate()).padStart(2, "0");
        let month = value.getMonth();
        let y = String(value.getFullYear()).substring(2);

        switch (month) {
            case 0: m = "Jan"; break;
            case 1: m = "Feb"; break;
            case 2: m = "Mar"; break;
            case 3: m = "Apr"; break;
            case 4: m = "May"; break;
            case 5: m = "Jun"; break;
            case 6: m = "Jul"; break;
            case 7: m = "Aug"; break;
            case 8: m = "Sep"; break;
            case 9: m = "Oct"; break;
            case 10: m = "Nov"; break;
            case 11: m = "Des"; break;
        }

        return `${d} ${m} ${y}`;
    }

    function showloading(action) {
        $.LoadingOverlay(action, {
            image: "",
            fontawesome: "fa fa-cog fa-spin"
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
                    { extend: 'print', className: 'btn-sm' }
                ],
                pageLength: 100,
                responsive: false,
                autoFill: true,
                colReorder: false,
                keys: false,
                rowReorder: false,
                select: true,
                columnDefs: [
                    // {
                    //     targets: [9, 10], // your case first column
                    //     className: "text-right"
                    // },
                    {
                        targets: [0, 3, 4, 5], // your case first column
                        className: "text-center"
                    }
                ],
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