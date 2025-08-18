<div class="row">
    <div class="col-md-4">
    <div class="card border-0 mb-3 ">
            <div class="card-body">
            <div class="aligner" style='text-align:center'><p><b>Penyerapan Anggaran</b></p></div>
                <div class="row" style="margin:0px auto">
                <div id="chart"></div>
                </div>
            </div>
    </div>
    </div>
</div>


<script>
  var options = {  
          chart: {
            height: 240,
            type: "radialBar",
          },
        
          series: [70],
          colors: ["#20E647"],
          plotOptions: {
            radialBar: {
              hollow: {
                margin: 0,
                size: "70%",
                background: "#293450"
              },
              track: {
                dropShadow: {
                  enabled: true,
                  top: 2,
                  left: 0,
                  blur: 4,
                  opacity: 0.15
                }
              },
              dataLabels: {
                name: {
                  offsetY: -10,
                  color: "#fff",
                  fontSize: "13px"
                },
                value: {
                  color: "#fff",
                  fontSize: "30px",
                  show: true
                }
              }
            }
          },
          fill: {
            type: "gradient",
            gradient: {
              shade: "dark",
              type: "vertical",
              gradientToColors: ["#87D4F9"],
              stops: [0, 100]
            }
          },
          stroke: {
            lineCap: "round"
          },
          labels: ["Progress"]
    };
    
    var chart = new ApexCharts(document.querySelector("#chart"), options);
    
    chart.render();
</script>