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

.h4,
h4 {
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

#p0_title {
    font-size: .875rem;
}
</style>
<div class="aligner" style='text-align:center'>
    <h2 id='idjudul'>DASHBOARD PENTA</h2>
    <p id='jmlresponden'></p>
</div>
<div class="row">
    <div class="col-md-4">

        <div class="card border-0 mb-3 ">
            <div class="card-body">
            <div class="aligner" style='text-align:center'><p><b>Umur Pencari Kerja</b></p></div>
                <div class="row" style="margin:0px auto">
                    <div style="margin:0px auto" id="pieChart"></div>
                </div>
                <hr class=" m-t-20 m-b-20">
                <div class="aligner" style='text-align:center'><p><b>Pencari Kerja By Gender</b></p></div>
                
                <div class="row" style="margin:0px auto">
                    <div style="margin:0px auto" id="pieChart2"></div>
                </div>
                
                <hr class=" m-t-20 m-b-20">
                <div class="row">
                    <div style="margin:0px auto">

                    <div class="aligner" style='text-align:center'><p><b>Pencari Kerja By Status Kawin</b></p></div>
                
                <div class="row" style="margin:0px auto">
                    <div style="margin:0px auto" id="pieChart3"></div>
                </div>

                    </div>
                </div>

                <hr class=" m-t-20 m-b-20">
               

            </div>

            <!-- end card body -->
        </div>
        <!-- <div class="aligner" style='text-align:center'>
             <p><b>Respondens : <?php //echo convMoneyCustom($jumlahresponden,0); ?></b></p> 
            <p><b>Respondens : 120</b></p>
        </div>
        <br> -->
        <!-- end col-md-4 -->

    </div>
    <div class="col-md-8">

        <div class="card border-0 mb-3">
            <div class="aligner" style='text-align:center'>
                <br>
                <b>Penyebaran Pencari Tenaga Pekerja Berdasarkan Kecamatan </b>
               
            </div>

            <div id="chart2"></div>
        </div>
      
    </div>
</div>

</div>
<!-- end #content -->

</div>
<!-- end page container -->

<!-- ================== BEGIN BASE JS ================== -->
<script src="<?php echo base_url();?>assets/plugins/jquery/jquery-3.2.1.min.js"></script>
<script src="<?php echo base_url();?>assets/plugins/jquery-ui/jquery-ui.min.js"></script>
<script src="<?php echo base_url();?>assets/plugins/bootstrap/4.1.0/js/bootstrap.bundle.min.js"></script>
<!--[if lt IE 9]>
		<script src="<?php echo base_url();?>assets/crossbrowserjs/html5shiv.js"></script>
		<script src="<?php echo base_url();?>assets/crossbrowserjs/respond.min.js"></script>
		<script src="<?php echo base_url();?>assets/crossbrowserjs/excanvas.min.js"></script>
	<![endif]-->
<script src="<?php echo base_url();?>assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
<script src="<?php echo base_url();?>assets/plugins/js-cookie/js.cookie.js"></script>
<script src="<?php echo base_url();?>assets/js/theme/default.min.js"></script>
<script src="<?php echo base_url();?>assets/plugins/gritter/js/jquery.gritter.js"></script>
<script src="<?php echo base_url();?>assets/js/apps.min.js"></script>
<script src="<?php echo base_url();?>assets/js/simple.money.format.js"></script>
<script src="<?php echo base_url();?>assets/js/number-divider.js"></script>
<script src="<?php echo base_url();?>assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js"></script>
<script src="<?php echo base_url();?>assets/plugins/select2/dist/js/select2.min.js"></script>
<script src="<?php echo base_url();?>assets/js/keyboard-shortcuts-keymap/jquery.keymap.js"></script>
<script src="<?php echo base_url();?>assets/plugins/summernote/summernote.min.js"></script>


<script src="https://cdn.jsdelivr.net/npm/recta/dist/recta.js"></script>


<?php
    $base_url = base_url();
	  foreach($jspagelevel as $js){
		  $linkjs = "<script src='$base_url".$js."'></script>
					  ";
		  echo $linkjs;
      } 

	?>
<script>
var Master;
var table;
var idTabel;
<?php
		 if(isset($scripttgl)){
			echo $scripttgl;
		 } 
		?>

$(document).ready(function() {
    App.init();
    Master = <?php echo json_encode($master); ?>;
    <?php 

			$menuaktif = $this->session->userdata("menuaktif") ;
			$submenuaktif    = $this->session->userdata("submenuaktif") ;
			$judul = $idt["judul"];
			$k = scopeInfo($scope);
			$kopjudul = $submenuaktif." | ".$judul ;//." | ".$k;
			
			?>
    document.title = "<?php echo $kopjudul ;  ?>";




});

var content = <?php echo json_encode($content); ?>;
var kelamin = <?php echo json_encode($kelamin); ?>;
var stskawin = <?php echo json_encode($stskawin); ?>;
PieAdvocacy("pieChart", content,"Jml.Perusahaan",<?php echo $jmlperusahaan ?>);
PieAdvocacy("pieChart2", kelamin,"Jml. Pencari Kerja",<?php echo $jmlpekerja ?>);
PieAdvocacy("pieChart3", stskawin,"Jml. Pencari Kerja",<?php echo $jmlpekerja ?>);

function PieAdvocacy(idelement, content,judul,total) {


    var pie = new d3pie(idelement, {
        "header": {
            "title": {
                "text": judul,
                "fontSize": 14,
                "font": "Roboto,sans-serif"
            },
            "subtitle": {
                "text": total,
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
            "content": content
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

    Trushworthy("trustchart","arrowtrust",<?php echo $persen;?>,"dialog_title_span");
    Trushworthy("trustchartEmail","arrowtrustEmail",<?php echo $persenEmail;?>,"dialog_title_spanEmail");
    function Trushworthy(idelement,idarrow,number,iddialog){
        
        $("#"+iddialog).text(number+"%");
        $('#'+idelement+' #'+idarrow).cmGauge();
        $('#'+idelement+' #'+idarrow).trigger("updateGauge", number);
        
    }

  
        //opsi 2
        var options2 = {
          series: <?php echo json_encode($arrmaster2); ?>,
          chart: {
          type: 'bar',
          height: 500,
          stacked: true,
        },
        plotOptions: {
          bar: {
            horizontal: true,
          },
        },
        stroke: {
          width: 1,
          colors: ['#fff']
        },
      
        xaxis: {
          categories: <?php echo json_encode($urkec) ?>,
          labels: {
            formatter: function (val) {
              return val + ""
            }
          }
        },
        yaxis: {
          title: {
            text: undefined
          },
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val + " Orang"
            }
          }
        },
        fill: {
          opacity: 1
        },
        legend: {
          position: 'top',
          horizontalAlign: 'left',
          offsetX: 40
        }
        };

        var chart = new ApexCharts(document.querySelector("#chart2"), options2);
        chart.render();

</script>




</body>

</html>