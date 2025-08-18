var getTabel = function (base_url) {
    let yAdd = String(Master.yAdd);
    let scope = String(Master.scope);
    let controller = String(Master.controller);

    let options_old = {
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

    var options = {
        series: [
          {
            name: "",
            data: [],
          },
         
        ],
        chart: {
          type: "bar",
          height: 350,
          // stacked: true,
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
          },
        },
        stroke: {
          width: 1,
          colors: ["#fff"],
        },
        title: {
          text: "Direct VS Subdist #Nasional",
        },
        xaxis: {
          categories: [],
          labels: {
            formatter: function (val) {
              // return val + "K";
            },
          },
        },
        yaxis: {
          title: {
            text: undefined,
          },
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val + "K";
            },
          },
        },
        fill: {
          opacity: 1,
        },
        legend: {
          position: "top",
          horizontalAlign: "left",
          offsetX: 40,
        },
      };
      

      

    // Filters
    let dateInitialized = false;
    let FilterDateFrom = $("#date-from");
    let FilterDateTo = $("#date-to");

    let LimitNasional = $("#limit-nasional");
    let labelTotalNasional = $("#label-total-nasional");
    let loadingNasional = $("#loading-nasional");
    // Charts    
    let chartNasional = $("#chart-nasional").length ? new ApexCharts(document.querySelector("#chart-nasional"), options) : null;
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
    });

    let initialDateFrom = new Date();
    initialDateFrom.setMonth(initialDateFrom.getMonth());
    initialDateFrom.setDate("1");

    FilterDateFrom.datepicker("setDate", initialDateFrom);
    FilterDateTo.datepicker("setDate", new Date());
    dateInitialized = true;

    // Refresh buttons
    $("#refresh-nasional").click(getRankingNasional);

    if (chartNasional) {
        chartNasional.render();
       getRankingNasional();
    }

    // // Main functions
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
                console.log(response);
                let total = response.total;
                let persen = response.persen;

                chartNasional.updateOptions({
                  xaxis: {
                    categories: response.categories,
                    labels: {
                      formatter: function (value) {
                        // return val + "K";
                        return "Rp " + formatNumber(value, 0);
                      },
                    },
                  },

                  dataLabels: {
                    enabled: true,
                    formatter: function (value,opt) {
                      console.log(opt);
                        let i = opt.dataPointIndex;
                        let persen_child = " ("+formatNumber(persen[i],2) + "%)";
                        return formatNumber(value, 0) + persen_child;
                    },
                    style: {
                      fontSize: '16px',
                      fontWeight: 'bold',
                    },
                },
                tooltip: {
                  y: {
                    formatter: function (val) {
                      return formatNumber(val, 0);
                    },
                  },
                },

                  
                });

                chartNasional.updateSeries(response.series);

                // Summary
                // let total = 0;
                // response.forEach(e => {
                //     total += parseFloat(e.y);
                // });

                labelTotalNasional.html(formatNumber(response.total));
                loadingNasional.hide();
            }
        });
    }

    loadingNasional.hide();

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


    // let allSalesNasionalLimits = [];
    // for (let i = 5; i <= 50; i += 5) {
    //     allSalesNasionalLimits.push({
    //         id: i,
    //         text: `${i} Besar`,
    //     });
    // }
    // LimitAllSalesNasional.select2({
    //     width: "100%",
    //     data: allSalesNasionalLimits
    // });

    // LimitNasional.change(getRankingNasional);

    // // Auto col adjustment
    // if ($(".panel-chart").length % 2 != 0) {
    //     $(".panel-chart").last().parent().attr("class", "col-md-12");
    // }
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