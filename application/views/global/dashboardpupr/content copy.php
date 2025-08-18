<style>
.input-group-button {
    padding: 0;
    border: none;
    background: none;
}

.input-group .input-group-button:first-child .btn {
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
}

.input-group .input-group-button:last-child .btn {
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
}

.input-group select.form-control {
    -webkit-appearance: none;
}

body {
    overflow: scroll;
}

.highcharts-container {
    margin: 0 auto;
}
</style>

<style type="text/css">
.pie_progress {
    width: 150px;
}

.pie_progress2 {
    width: 120px;
}

.gauge.gauge-big {
    font-size: 70px;
}

@media all and (max-width: 768px) {
    .pie_progress {
        width: 30%;
        max-width: 50%;
    }

    .gauge.gauge-big {
        font-size: 117px;
    }
}

.demo2 {
    position: relative;
    width: 40vw;
    height: 40vw;
    box-sizing: border-box;
    float: right;
    margin: 0px auto;
}

.h4, h4 {
    font-size: 1.125rem;
}



</style>


<style type="text/css">
      
      .pie_progress {
        width: 150px;
      }

      .pie_progress2 {
        width: 120px;
      }

      .gauge.gauge-big{
            font-size: 70px;
        }

      @media all and (max-width: 768px) {
        .pie_progress {
          width: 30%;
          max-width: 50%;
        }

        .gauge.gauge-big{
            font-size: 117px;
        }
      }

      .demo2 {
            position: relative;
            width: 40vw;
            height: 40vw;
            box-sizing: border-box;
            float:right;
            margin: 0px auto;
        }

        #p0_title{
            font-size: .875rem;
        }

    </style>
    <div class="aligner" style='text-align:center'>
           <!-- <h2 id='idjudul'><?php echo $judul; ?></h2> -->
           <h2 id='idjudul'>Wooyo</h2>
           <p id='jmlresponden'></p>
       </div>
       <div class="row">
       <div class="col-md-4">
            
            <div class="card border-0 mb-3 ">
                <div class="card-body" >
                    <div class="aligner" style='text-align:center'><p>Advocacy</p></div>
                        <div class="row" style="margin:0px auto">
                        <div style="margin:0px auto" id="pieChart"></div>
                    </div>
                    <hr class=" m-t-20 m-b-20">
                    <div class="row">
                        <div style="margin:0px auto">

                        <div class="aligner" style='text-align:center'>
                            <p>Trust</p>
                        </div>
                        
                            <div id="trustchart" class="gauge gauge-big gauge-green">
                                <div  id='arrowtrust' class="gauge-arrow" data-percentage="40"
                                    style="transform: rotate(0deg);"></div>
                                </div>
                            <br>
                            <div class="text-center" ><span >Trustworthy</span></div>
                            <div id='persen' class="text-center" ><span id="dialog_title_span"></span></div>

                        </div>
                    </div>
                    
                    
                    <hr class=" m-t-20 m-b-20">
                    <div class="row" >
                        

                        <div style="margin:0px auto" id="satisfied" class="pie_progress" role="progressbar" 
                             data-goal="" data-barcolor="#3daf2c" data-barsize="15" 
                             aria-valuemin="0" aria-valuemax="100">
                        
                             <div class="aligner" style='text-align:center'>
                                <p>Satisfaction</p>
                            </div>

                             <div class="pie_progress__content">
                             <br>
                             <span >Satisfied</span>
                             <br>
                              <span id="numbersatisfaction"></span>
                             
                            </div>
                        </div>
                    </div>    
                   

                </div> 
                
                 <!-- end card body -->
            </div>
            <div class="aligner" style='text-align:center'>
                <!-- <p><b>Respondens : <?php //echo convMoneyCustom($jumlahresponden,0); ?></b></p> -->
                <p><b>Respondens : 120</b></p>
                </div>
                <br>
            <!-- end col-md-4 -->
               
            </div>
            <div class="col-md-8">
            
            <div class="card border-0 mb-3">
            <div class="aligner" style='text-align:center'>
                <br>
                <b>Advocacy By  <?php //echo $advocacyby; ?></b>
                <b>Advocacy By bagaimana</b>
                </div>
            
               <div id="chartsimple"></div>
               <div id="chart"></div>
            </div>

            </div>
      </div>
            <?php 
                // $nps = $advocacy["nps"];
                // $promoters = $advocacy["promoters"];
                // $pasive = $advocacy["pasive"];
                // $detractors = $advocacy["detractors"];

             

    ?>
<script>



    
    // PieAdvocacy("pieChart",
    //              "<?php //echo $advocacy['nps'] ?>",
    //              "<?php //echo $advocacy['promoters'] ?>",
    //              "<?php //echo $advocacy['pasive'] ?>",
    //              "<?php //echo $advocacy['detractors'] ?>");
   
    function PieAdvocacy(idelement,nps,promoters,pasive,detractors){
     //   alert("inside of pie");

        var pie = new d3pie(idelement, {
            "header": {
                "title": {
                    "text": "NPS",
                    "fontSize": 14,
                    "font": "Roboto,sans-serif"
                },
                "subtitle": {
                    "text": nps,
                   
                    "fontSize": 14,
                    "font": "Roboto,sans-serif"
                },
                "location": "pie-center",
                "titleSubtitlePadding": 1
            },
            "footer": {
                "color": "#999999",
                "fontSize": 10,
                "font": "open sans",
                "location": "bottom-left"
            },
            "size": {
                "canvasHeight": 250,
                "canvasWidth": 300,
                "pieInnerRadius": "59%",
                "pieOuterRadius": "75%"
            },
            "data": {
              //  "sortOrder": "value-desc",
                "content": [
                    {
                        "label": "Promoters ",
                        "value": parseFloat(promoters),
                        "color": "#14e616"
                    },
                    {
                        "label": "Passive",
                        "value": parseFloat(pasive),
                        "color": "#c9d4c6"
                    },
                    {
                        "label": "Detractor",
                        "value": parseFloat(detractors),
                        "color": "#e91f1f"
                    }
                ]
            },
            "labels": {
                "outer": {
                    "pieDistance": 8
                },
                "mainLabel": {
                    "fontSize": 12
                },
                "percentage": {
                    "color": "#ffffff",
                    "decimalPlaces": 1
                },
                "value": {
                    "color": "#adadad",
                    "fontSize": 11
                },
                "lines": {
                    "enabled": true,
                    "style": "straight"
                },
                "truncation": {
                    "enabled": false
                }
            },
            "tooltips": {
                "enabled": true,
                "type": "placeholder",
                "string": "{label}: {value}, {percentage}%",
                "styles": {
                    "fadeInSpeed": 608,
                    "backgroundOpacity": 0.2
                }
            },
            "effects": {
                "pullOutSegmentOnClick": {
                    "effect": "linear",
                    "speed": 400,
                    "size": 8
                }
            },
            "misc": {
                "gradient": {
                    "enabled": true,
                    "percentage": 93
                }
            }
        });
    }

    // Trushworthy("trustchart","arrowtrust",<?php echo $trust['persen'];?>);
    function Trushworthy(idelement,idarrow,number){
       
        $("#dialog_title_span").text('<?php echo $trust['convPersen'].'%';?>');
        $('#'+idelement+' #'+idarrow).cmGauge();
        $('#'+idelement+' #'+idarrow).trigger('updateGauge', number);
       
    }

    // Satisfied("satisfied",<?php echo $satisfaction['satisfaction'];?>);
    function Satisfied(idelement,number){
        $('#'+idelement).asPieProgress({
            namespace: 'pie_progress'
          });
       
        $('#satisfied').asPieProgress('go', number);
        $("#numbersatisfaction").text("<?php echo $satisfaction["convSatisfaction"].'%'; ?>");
    }

//    NewScatterChart();
  
  
 
    function NewScatterChart(){
        var jml = <?php echo $rating["maxY"] ?>;
		var yy = <?php  echo  json_encode($rating["dtchart"]); ?>;
		
        var indexurut = -1;
        
        var options = {
          series: <?php  echo  json_encode($rating["dtchart"]); ?>,
          chart: {
          height: 700,
          type: 'scatter',
          animations: {
            enabled: false,
          },
          zoom: {
            enabled: true,
          },
          toolbar: {
            show: false
          }
        },
        colors: <?php  echo  json_encode($rating["dtcolor"]); ?>,
        tooltip : {
            custom: function({series, seriesIndex, dataPointIndex, w}) {
                           // console.log(w);
                            var index = series[seriesIndex][dataPointIndex];
                            
                            if(index>0  && jml>0){
                                var urut = jml-index;
                                if(urut >= 0){
                                    if (typeof yy[urut].name === "undefined") {
                                        var namenya = ""; 
                                    }else{
                                        var namenya = yy[urut].name; 
                                    }

                                }
                               
                                
                                var nilai = w.globals.seriesX[urut][0];
                                
                            }else{
                                var namenya = "";
                                var nilai = "";
                            } 
                           
                            return (
                                    '<div class="arrow_box" style="padding:15px">' +
                                        "<span><b>" + namenya + "</b> <br> "+
                                        "NPS : <b>" + nilai + "</b></span>" +
                                    "</div>"
                                   );
                           
                        },
      
        },
        xaxis: {
           tickPlacement: 'between',
           min    :  <?php echo  $rating["setmin"]; ?>,
           max    : <?php echo  $rating["setmax"]; ?>,
           labels : {
                    formatter: function (value) {
                      return value.toFixed(1);
                    }
          }
        },
        yaxis: 
            {
                show : true,
                showAlways : true,
                tickAmount: <?php echo  $rating["tickAmountY"]; ?>,
                max: <?php echo  $rating["maxY"]; ?>,
                tooltip : {
                    enabled : true,
                },
                labels: {
                    show: true,
                    align: 'right',
                    minWidth: 200,
                    maxWidth: 200,
                    // style: {
                       
                    //     fontSize: '12px',
                    //     fontFamily: 'Helvetica, Arial, sans-serif',
                    //     fontWeight: 400,
                    //     cssClass: 'apexcharts-yaxis-label',
                    // },
                   
                    formatter: function (val, index) {
							var label = "";
							indexurut++;
							console.log("ini indexurut "+indexurut);
                            console.log("ini index ke "+val);
							if(indexurut>0 ){
								
							//	console.log(jml);
								var urut = jml-index
								var dx = yy[urut];
								if( typeof dx === "undefined"){
									console.log("ora isa diwaca");
								}else{
									console.log(dx);
									label = dx.name;
								}
								
                               
							}
							 return label;

							}
                        }
                },
        
        markers: {
          size: 20
        },
        fill: {
            colors: [
                function({ value, seriesIndex, w }) {
                console.log("this value "+value);
                console.log(w);
                var urut = jml-value;
                var nilaix = w.globals.seriesX[urut][0];
                if(nilaix < <?php  echo  $rating["medianbawah"];?>) {
                    return '#e74c3c'
                } else if (nilaix >= <?php  echo  $rating["medianbawah"];?> && nilaix < <?php  echo  $rating["medianatas"];?>) { 
                    return '#95a5a6'
                } else {
                    return '#2ecc71'
                }
               // return '#2ecc71'
            } //end function 

            ]
            },
        legend: {
          show : false,
          labels: {
            useSeriesColors: true
          },
         
        },annotations: {
            points: 
                [
                {
                    x: <?php echo  $rating["setmin"] + $rating["xlabelspace"]; ?>,
                    y: 0.5 <?php //echo  $rating["ylabelspace"] ; ?>,
                    opacity : 0.3,
                    marker: {
                    size: 0,
                    },
                    label: {
                        borderColor: '#FF4560',
                        opacity : 0.3,
                        style: {
                            color: '#FF4560',
                           // background: '#c0392b',
                            opacity : 0.3
                            },
                        text: 'G R O W'
                        }
                },
                {
                    x: <?php echo  $rating["median"]; ?>,
                    y: 4 <?php //echo  $rating["ylabelspace"] ; ?>,
                    opacity : 0.3,
                    marker: {
                    size: 0,
                    },
                    label: {
                        borderColor: '#7f8c8d',
                        opacity : 0.3,
                        style: {
                            color: '#7f8c8d',
                           // background: '#c0392b',
                            opacity : 0.3
                            },
                        text: 'I M P R O V E'
                        }
                },
                {
                    x: <?php echo  $rating["setmax"] - ($rating["xlabelspace"]*2); ?>,
                    y: <?php echo  $rating["maxY"] - $rating["ylabelspace"];; ?>,
                    marker: {
                    size: 0,
                    },
                    label: {
                    borderColor: '#27ae60',
                    offsetX : <?php echo  $rating["xlabelspace"]; ?>,
                        style: {
                            color: '#27ae60',
                            //background: '#27ae60',
                            },
                    text: 'M A I N T A I N'
                    }
                }
                ],
            yaxis: [
                // {
                //     y: <?php // echo  $rating["maxY"]-1; ?>,
                //   //  borderColor: '#00E396',
                //     label: {
                //         borderColor: '#00E396',
                //         style: {
                //         color: '#fff',
                //         background: '#27ae60',
                //         },
                //         text: 'M A I N T A I N',
                        
                //     }
                // }
                
            ],
            xaxis: [
                {
              x: <?php echo  $rating["median"]; ?>,
              strokeDashArray: 0,
              borderColor: '#ff0000',
              label: {
                borderColor: '#775DD0',
                borderWidth: 5,
                orientation: 'horizontal',
                style: {
                  color: '#fff',
                  background: '#775DD0',
                },
                text: 'Mean',
              }
            },

                {
                    x: <?php echo  $rating["medianbawah"]; ?>,
                    x2: <?php  echo  $rating["medianatas"]; ?>,
                    borderColor: '#000',
                    fillColor: '#95a5a6',
                    label: {
                        text: '',
                        offsetY : 15,
                        offsetX : -20,
                        rotate  : -270,
                    }
                },
                // {
                //     x: <?php // echo  $rating["medianatas"]; ?>,
                //     x2: <?php // echo  $rating["setmax"]; ?>,
                //     borderColor: '#000',
                //     fillColor: '#2ecc71',
                //     label: {
                //         text: 'Maintain',
                //         offsetY : -25,
                //         offsetX : -20,
                //     }
                // }
        
        
        ]
        
          },
          markers: {
            customHTML: [
              function() {
                return ''
              }, function() {
                return ''
              }
            ]
          }
        };

        var chart = new ApexCharts(document.querySelector("#chart"), options);
       // chart.destroy();
        chart.render();
    }

   

</script>






