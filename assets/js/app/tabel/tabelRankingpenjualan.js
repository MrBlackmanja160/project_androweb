var getTabel = function (base_url) {
    let yAdd = String(Master.yAdd);
    let scope = String(Master.scope);
    let controller = String(Master.controller);

    let options = {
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
    }

    // Filters
    let dateInitialized = false;

    let FilterDateFrom = $("#date-from");
    let FilterDateTo = $("#date-to");

    let FilterRegional = $("#regional");
    let FilterArea = $("#area");
    let FilterTeamLeader = $("#team-leader");

    let LimitNasional = $("#limit-nasional");
    let LimitRegional = $("#limit-regional");
    let LimitArea = $("#limit-area");
    let LimitTeamLeader = $("#limit-team-leader");
    let LimitAllSalesNasional = $("#limit-all-sales-nasional");

    let labelTotalNasional = $("#label-total-nasional");
    let labelTotalRegional = $("#label-total-regional");
    let labelTotalArea = $("#label-total-area");
    let labelTotalTeamLeader = $("#label-total-team-leader");
    let labelTotalAllSalesNasional = $("#label-total-all-sales-nasional");

    let loadingNasional = $("#loading-nasional");
    let loadingRegional = $("#loading-regional");
    let loadingArea = $("#loading-area");
    let loadingTeamLeader = $("#loading-team-leader");
    let loadingAllSalesNasional = $("#loading-all-sales-nasional");

    // Charts    
    let chartNasional = $("#chart-nasional").length ? new ApexCharts(document.querySelector("#chart-nasional"), options) : null;
    let chartRegional = $("#chart-regional").length ? new ApexCharts(document.querySelector("#chart-regional"), options) : null;
    let chartArea = $("#chart-area").length ? new ApexCharts(document.querySelector("#chart-area"), options) : null;
    let chartTeamLeader = $("#chart-team-leader").length ? new ApexCharts(document.querySelector("#chart-team-leader"), options) : null;
    let chartAllSalesNasional = $("#chart-all-sales-nasional").length ? new ApexCharts(document.querySelector("#chart-all-sales-nasional"), options) : null;

    // Datepickers
    FilterDateFrom.datepicker({
        todayHighlight: true,
        autoclose: true,
        format: "yyyy-mm-dd",
    }).on("changeDate", function (e) {
        if (!dateInitialized) {
            return;
        }

        getRankingNasional();
        getRankingRegional();
        getRankingArea();
        getRankingTeamLeader();
        getRankingAllSalesNasional();
    });

    FilterDateTo.datepicker({
        todayHighlight: true,
        autoclose: true,
        format: "yyyy-mm-dd",
    }).on("changeDate", function (e) {
        if (!dateInitialized) {
            return;
        }

        getRankingNasional();
        getRankingRegional();
        getRankingArea();
        getRankingTeamLeader();
        getRankingAllSalesNasional();
    });

    let initialDateFrom = new Date();
    initialDateFrom.setMonth(initialDateFrom.getMonth());
    initialDateFrom.setDate("1");

    FilterDateFrom.datepicker("setDate", initialDateFrom);
    FilterDateTo.datepicker("setDate", new Date());
    dateInitialized = true;

    // Refresh buttons
    $("#refresh-nasional").click(getRankingNasional);
    $("#refresh-regional").click(getRankingRegional);
    $("#refresh-area").click(getRankingArea);
    $("#refresh-team-leader").click(getRankingTeamLeader);
    $("#refresh-all-sales-nasional").click(getRankingAllSalesNasional);

    if (chartNasional) {
        chartNasional.render();
        getRankingNasional();
    }
    if (chartRegional) {
        chartRegional.render();
        getRankingRegional();
    }
    if (chartArea) {
        chartArea.render();
        getRankingArea();
    }
    if (chartTeamLeader) {
        chartTeamLeader.render();
        getRankingTeamLeader();
    }
    if (chartAllSalesNasional) {
        chartAllSalesNasional.render();
        getRankingAllSalesNasional();
    }

    // Main functions
    function getRankingNasional() {
        if (!chartNasional) {
            return;
        }

        loadingNasional.show();

        // Request
        $.ajax({
            method: "POST",
            url: base_url + scope + "/" + controller + "/getRankingNasional",
            data: {
                datefrom: FilterDateFrom.val(),
                dateto: FilterDateTo.val(),
                limit: LimitNasional.val(),
            },
            success: function (response) {
                let median = calculateMedian(response);
                chartNasional.updateOptions({
                    annotations: {
                        xaxis: [
                            {
                                x: median,
                                borderColor: '#00E396',
                                label: {
                                    borderColor: '#00E396',
                                    style: {
                                        color: '#fff',
                                        background: '#00E396'
                                    },
                                    text: 'Rata-rata : ' + formatNumber(median, 1)
                                }
                            }
                        ]
                    }
                });

                chartNasional.updateSeries([{
                    name: 'Penjualan',
                    data: response,
                }]);

                // Summary
                let total = 0;
                response.forEach(e => {
                    total += parseFloat(e.y);
                });
                labelTotalNasional.html(formatNumber(total));

                loadingNasional.hide();
            }
        });
    }

    function getRankingRegional() {
        if (!chartRegional) {
            return;
        }

        loadingRegional.show();

        // Request
        $.ajax({
            method: "POST",
            url: base_url + scope + "/" + controller + "/getRankingRegional",
            data: {
                datefrom: FilterDateFrom.val(),
                dateto: FilterDateTo.val(),
                idregional: FilterRegional.val(),
                limit: LimitRegional.val(),
            },
            success: function (response) {
                let median = calculateMedian(response);
                chartRegional.updateOptions({
                    annotations: {
                        xaxis: [
                            {
                                x: median,
                                borderColor: '#00E396',
                                label: {
                                    borderColor: '#00E396',
                                    style: {
                                        color: '#fff',
                                        background: '#00E396'
                                    },
                                    text: 'Rata-rata : ' + formatNumber(median, 1)
                                }
                            }
                        ]
                    }
                });

                chartRegional.updateSeries([{
                    name: 'Penjualan',
                    data: response,
                }]);

                // Summary
                let total = 0;
                response.forEach(e => {
                    total += parseFloat(e.y);
                });
                labelTotalRegional.html(formatNumber(total));

                loadingRegional.hide();
            }
        });
    }
    function getRankingArea() {
        if (!chartArea) {
            return;
        }

        loadingArea.show();

        // Request
        $.ajax({
            method: "POST",
            url: base_url + scope + "/" + controller + "/getRankingArea",
            data: {
                datefrom: FilterDateFrom.val(),
                dateto: FilterDateTo.val(),
                idarea: FilterArea.val(),
                limit: LimitArea.val(),
            },
            success: function (response) {
                let median = calculateMedian(response);
                chartArea.updateOptions({
                    annotations: {
                        xaxis: [
                            {
                                x: median,
                                borderColor: '#00E396',
                                label: {
                                    borderColor: '#00E396',
                                    style: {
                                        color: '#fff',
                                        background: '#00E396'
                                    },
                                    text: 'Rata-rata : ' + formatNumber(median, 1)
                                }
                            }
                        ]
                    }
                });

                chartArea.updateSeries([{
                    name: 'Penjualan',
                    data: response,
                }]);

                // Summary
                let total = 0;
                response.forEach(e => {
                    total += parseFloat(e.y);
                });
                labelTotalArea.html(formatNumber(total));

                loadingArea.hide();
            }
        });
    }
    function getRankingTeamLeader() {
        if (!chartTeamLeader) {
            return;
        }

        loadingTeamLeader.show();

        // Request
        $.ajax({
            method: "POST",
            url: base_url + scope + "/" + controller + "/getRankingTeamLeader",
            data: {
                datefrom: FilterDateFrom.val(),
                dateto: FilterDateTo.val(),
                idteamleader: FilterTeamLeader.val(),
                limit: LimitTeamLeader.val(),
            },
            success: function (response) {
                let median = calculateMedian(response);
                chartTeamLeader.updateOptions({
                    annotations: {
                        xaxis: [
                            {
                                x: median,
                                borderColor: '#00E396',
                                label: {
                                    borderColor: '#00E396',
                                    style: {
                                        color: '#fff',
                                        background: '#00E396'
                                    },
                                    text: 'Rata-rata : ' + formatNumber(median, 1)
                                }
                            }
                        ]
                    }
                });

                chartTeamLeader.updateSeries([{
                    name: 'Penjualan',
                    data: response,
                }]);

                // Summary
                let total = 0;
                response.forEach(e => {
                    total += parseFloat(e.y);
                });
                labelTotalTeamLeader.html(formatNumber(total));

                loadingTeamLeader.hide();
            }
        });
    }

    function getRankingAllSalesNasional() {
        if (!chartAllSalesNasional) {
            return;
        }

        loadingAllSalesNasional.show();

        // Request
        $.ajax({
            method: "POST",
            url: base_url + scope + "/" + controller + "/getRankingAllSalesNasional",
            data: {
                datefrom: FilterDateFrom.val(),
                dateto: FilterDateTo.val(),
                limit: LimitAllSalesNasional.val(),
            },
            success: function (response) {
                let median = calculateMedian(response);

                // Additional chart height based on data length
                let additionalHeight = 0;
                if (response.length > 10) {
                    additionalHeight = (response.length - 10) * 15;
                }

                chartAllSalesNasional.updateOptions({
                    chart: {
                        height: 350 + additionalHeight,
                    },
                    annotations: {
                        xaxis: [
                            {
                                x: median,
                                borderColor: '#00E396',
                                label: {
                                    borderColor: '#00E396',
                                    style: {
                                        color: '#fff',
                                        background: '#00E396'
                                    },
                                    text: 'Rata-rata : ' + formatNumber(median, 1)
                                }
                            }
                        ]
                    },
                    tooltip: {
                        z : {
                            title : "TL: ",
                        }
                    }
                });

                chartAllSalesNasional.updateSeries([{
                    name: 'Penjualan',
                    data: response,
                }]);

                // Summary
                let total = 0;
                response.forEach(e => {
                    total += parseFloat(e.y);
                });
                labelTotalAllSalesNasional.html(formatNumber(total));

                loadingAllSalesNasional.hide();
            }
        });
    }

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
                }

                // Query parameters will be ?search=[term]&type=public
                return query;
            }
        },
        placeholder: "Cari Regional",
        allowClear: true
    }).change(function () {
        getRankingRegional();
    });

    // Initial value
    $.ajax({
        method: "POST",
        url: base_url + scope + "/" + controller + "/getRegional",
        success: function (response) {
            if (response.results.length) {
                let initVal = response.results[0];

                FilterRegional.html(`<option value="` + initVal.id + `">` + initVal.text + `</option>`);
                FilterRegional.val(initVal.id);

                FilterRegional.trigger("change");
            }
        }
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
                }

                // Query parameters will be ?search=[term]&type=public
                return query;
            }
        },
        placeholder: "Cari Area",
        allowClear: true
    }).change(function () {
        getRankingArea();
    });

    // Initial value
    $.ajax({
        method: "POST",
        url: base_url + scope + "/" + controller + "/getArea",
        success: function (response) {
            if (response.results.length) {
                let initVal = response.results[0];

                FilterArea.html(`<option value="` + initVal.id + `">` + initVal.text + `</option>`);
                FilterArea.val(initVal.id);

                FilterArea.trigger("change");
            }
        }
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
                }

                // Query parameters will be ?search=[term]&type=public
                return query;
            }
        },
        placeholder: "Cari Team Leader",
        allowClear: true
    }).change(function () {
        getRankingTeamLeader();
    });

    // Initial value
    $.ajax({
        method: "POST",
        url: base_url + scope + "/" + controller + "/getTeamLeader",
        success: function (response) {
            if (response.results.length) {
                let initVal = response.results[0];

                FilterTeamLeader.html(`<option value="` + initVal.id + `">` + initVal.text + `</option>`);
                FilterTeamLeader.val(initVal.id);

                FilterTeamLeader.trigger("change");
            }
        }
    });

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

    // Select2 limit
    $(".show-limit").select2({
        width: "100%",
        data: [
            {
                id: 0,
                text: "Semua"
            },
            {
                id: 3,
                text: "3 Besar"
            },
            {
                id: 5,
                text: "5 Besar"
            },
            {
                id: 10,
                text: "10 Besar"
            },
        ]
    });

    let allSalesNasionalLimits = [];
    for (let i = 5; i <= 50; i += 5) {
        allSalesNasionalLimits.push({
            id: i,
            text: `${i} Besar`,
        });
    }
    LimitAllSalesNasional.select2({
        width: "100%",
        data: allSalesNasionalLimits
    });

    LimitNasional.change(getRankingNasional);
    LimitRegional.change(getRankingRegional);
    LimitArea.change(getRankingArea);
    LimitTeamLeader.change(getRankingTeamLeader);
    LimitAllSalesNasional.change(getRankingAllSalesNasional);

    function showloading(action) {
        $.LoadingOverlay(action, {
            image: "",
            fontawesome: "fa fa-cog fa-spin"
        });
    }

    // Auto col adjustment
    if ($(".panel-chart").length % 2 != 0) {
        $(".panel-chart").last().parent().attr("class", "col-md-12");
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