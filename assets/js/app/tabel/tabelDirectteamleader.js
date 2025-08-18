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
          height: 500,
          stacked: true,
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
          text: "Direct VS Subdist #Teamleader",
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

    // var options = {
    //   series: [{
    //   name: 'Marine Sprite',
    //   data: [44, 55, 41, 37, 22, 43, 21]
    // }, {
    //   name: 'Striking Calf',
    //   data: [53, 32, 33, 52, 13, 43, 32]
    // }, {
    //   name: 'Tank Picture',
    //   data: [12, 17, 11, 9, 15, 11, 20]
    // }, {
    //   name: 'Bucket Slope',
    //   data: [9, 7, 5, 8, 6, 9, 4]
    // }, {
    //   name: 'Reborn Kid',
    //   data: [25, 12, 19, 32, 25, 24, 10]
    // }],
    //   chart: {
    //   type: 'bar',
    //   height: 350,
    //   stacked: true,
    // },
    // plotOptions: {
    //   bar: {
    //     horizontal: true,
    //   },
    // },
    // stroke: {
    //   width: 1,
    //   colors: ['#fff']
    // },
    // title: {
    //   text: 'Fiction Books Sales'
    // },
    // xaxis: {
    //   categories: [2008, 2009, 2010, 2011, 2012, 2013, 2014],
    //   labels: {
    //     formatter: function (val) {
    //       return val + "K"
    //     }
    //   }
    // },
    // yaxis: {
    //   title: {
    //     text: undefined
    //   },
    // },
    // tooltip: {
    //   y: {
    //     formatter: function (val) {
    //       return val + "K"
    //     }
    //   }
    // },
    // fill: {
    //   opacity: 1
    // },
    // legend: {
    //   position: 'top',
    //   horizontalAlign: 'left',
    //   offsetX: 40
    // }
    // };
      

      

    // Filters
    let dateInitialized = false;
    let FilterDateFrom = $("#date-from");
    let FilterDateTo = $("#date-to");

    let Limitteamleader = $("#limit-teamleader");
    let labelTotalteamleader = $("#label-total-teamleader");
    let loadingteamleader = $("#loading-teamleader");
    // Charts    
    let chartteamleader = $("#chart-teamleader").length ? new ApexCharts(document.querySelector("#chart-teamleader"), options) : null;
    // Datepickers
    FilterDateFrom.datepicker({
        todayHighlight: true,
        autoclose: true,
        format: "yyyy-mm-dd",
    }).on("changeDate", function (e) {
        if (!dateInitialized) {
            return;
        }
        getRankingRegional();
    });

    FilterDateTo.datepicker({
        todayHighlight: true,
        autoclose: true,
        format: "yyyy-mm-dd",
    }).on("changeDate", function (e) {
        if (!dateInitialized) {
            return;
        }
        getRankingRegional();
    });

    let initialDateFrom = new Date();
    initialDateFrom.setMonth(initialDateFrom.getMonth());
    initialDateFrom.setDate("1");

    FilterDateFrom.datepicker("setDate", initialDateFrom);
    FilterDateTo.datepicker("setDate", new Date());
    dateInitialized = true;

    // Refresh buttons
    $("#refresh-teamleader").click(getRankingRegional);

    if (chartteamleader) {
        chartteamleader.render();
       getRankingRegional();
    }

    // // Main functions
    function getRankingRegional() {
        if (!chartteamleader) {
            return;
        }

        loadingteamleader.show();

        // Request
        $.ajax({
            method: "POST",
            url: base_url + scope + "/" + controller + "/getRankingTeamleader",
            data: {
                datefrom: FilterDateFrom.val(),
                dateto: FilterDateTo.val(),
                limit: Limitteamleader.val(),
            },
            success: function (response) {
                console.log(response);
                let persens = response.persens;
                console.log(persens);

                chartteamleader.updateOptions({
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
                        let a = opt.seriesIndex;
                        let i = opt.dataPointIndex;

                        // let persen_child = " ("+formatNumber(persens[a][i],2) + "%)";
                        return formatNumber(value, 0) ;
                        // + persen_child;
                    },
                    style: {
                      fontSize: '12px',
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

                chartteamleader.updateSeries(response.series);

                // Summary
                // let total = 0;
                // response.forEach(e => {
                //     total += parseFloat(e.y);
                // });

                labelTotalteamleader.html(formatNumber(response.total));
                loadingteamleader.hide();
            }
        });
    }

    loadingteamleader.hide();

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


    // let allSalesteamleaderLimits = [];
    // for (let i = 5; i <= 50; i += 5) {
    //     allSalesteamleaderLimits.push({
    //         id: i,
    //         text: `${i} Besar`,
    //     });
    // }
    // LimitAllSalesteamleader.select2({
    //     width: "100%",
    //     data: allSalesteamleaderLimits
    // });

    // Limitteamleader.change(getRankingRegional);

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