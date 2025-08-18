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

#modal-overview {
    position : absolute;
    width : 100%;
    top:30%;
    left:30%;
    transform: translate(-30%, -30%);
}

.list-group-item {
    padding: 3px 10px
}

.list-group{
    max-height: 150px;
    margin-bottom: 10px;
    overflow-y:scroll;
    -webkit-overflow-scrolling: touch;
}

/* width */
::-webkit-scrollbar {
  width: 10px;
}

/* Track */
::-webkit-scrollbar-track {
  box-shadow: inset 0 0 5px grey; 
  border-radius: 10px;
}
 
/* Handle */
::-webkit-scrollbar-thumb {
  background: #95a5a6; 
  border-radius: 5px;
}

/* Handle on hover */
::-webkit-scrollbar-thumb:hover {
  background: #b30000; 
}

a { color: inherit; text-decoration: none;  } 

html,body {overflow-x: hidden;}
</style>
<div class="aligner" style='text-align:center'>
    <h2 id='idjudul'>DASHBOARD PENGGUNAAN ANGGARAN</h2>
    <p id='jmlresponden'></p>
</div>

<div class="row">
                   <div class="col-md-6">
                      <!-- <div class="m-b-10 m-t-10 f-s-12">
								<a href="#modal-widget-list-with-icon" class="pull-right text-grey-darker m-r-3 f-w-500" data-toggle="modal">source code</a>
								<b class="text-inverse">Select a Report</b>
                     </div> -->

                     <ul class="nav nav-tabs widget-list widget-list-rounded m-b-30" data-id="widget">
                        <li style='width:100%'>
                            <!-- <a href="#home" data-toggle="tab" class="widget-list-item" > -->
                            <a href="javascript:void(0)" id='newoverviewnasional' data-toggle="tab" class="widget-list-item" >
                                <div class="widget-list-content">
                                    <h4 class="widget-list-title">DINAS</h4>
                                </div>
                                <div class="widget-list-action text-right">
                                    <i class="fa fa-angle-right fa-lg text-muted"></i>
                                </div>
                            </a>
                            </li>
                            <li style='width:100%'>
                            <a href="#allprovinces" data-toggle="tab" class="widget-list-item">
                                <div class="widget-list-content">
                                    <h4 class="widget-list-title">BY UNIT</h4>
                                </div>
                                <div class="widget-list-action text-right">
                                    <i class="fa fa-angle-right fa-lg text-muted"></i>
                                </div>
                            </a>
                            </li>
                            <li style='width:100%'>
                            <a href="#allkabupatens" data-toggle="tab" class="widget-list-item">
                                <div class="widget-list-content">
                                    <h4 class="widget-list-title">BY BIDANG</h4>
                                </div>
                                <div class="widget-list-action text-right">
                                    <i class="fa fa-angle-right fa-lg text-muted"></i>
                                </div>
                            </a>
                            </li>
                     
                            <li style='width:100%'>
                            <a href="#alldealerships" data-toggle="tab" class="widget-list-item">
                                <div class="widget-list-content">
                                    <h4 class="widget-list-title">BY KEGIATAN</h4>
                                </div>
                                <div class="widget-list-action text-right">
                                    <i class="fa fa-angle-right fa-lg text-muted"></i>
                                </div>
                            </a>
                            </li>
                     

                     </ul>
                    
                   </div>
                   <div class="col-md-6">
                     <div class="tab-content" style='padding:10px'>
                        <div id="home" class="tab-pane fade active">
                         
                        </div>
                        <div id="allprovinces" class="tab-pane ">
                            <h4 class='panel-title' style='font-size:15px'>PILIH UNIT</h4>
                                <input class="form-control" id="searchprovinces" type="text" placeholder="Search..">


                                <ul class="list-group" id="listprovinces" style='margin-top:5px;'>
                                <?php
                                        $query     = "select a.id,a.nama as text 
                                                    from 
                                                    m_unit a 
                                                    where  a.isdeleted=0"; 

                                        $dtprovince = $this->db->query($query)->result_array();
                                        foreach($dtprovince as $dp){
                                            $text = $dp["text"];
                                            $id   = $dp["id"];
                                            echo "<li class='list-group-item'><a href='javascript:void(0)' data-id='$id' class='go_overview_province'>$text</a></li>";
                                            // echo "<option value='$id'>$text</option>";
                                        }            

                                  ?>
                                    
                                </ul>  

                                <!-- <button class="btn btn-info btn-sm">Show</button> -->
                        </div>
                        <div id="allkabupatens" class="tab-pane ">
                        <h4 class='panel-title' style='font-size:15px'>PILIH BIDANG/PROGRAM</h4>
                                <input class="form-control" id="searchkabupaten" type="text" placeholder="Search..">


                                <ul class="list-group" id="listkabupaten" style='margin-top:5px;'>
                                <?php
                                        $query     = "select a.id,a.nama as text 
                                                    from 
                                                    m_bidangprogram a 
                                                    where  a.isdeleted=0"; 

                                        $dtprovince = $this->db->query($query)->result_array();
                                        foreach($dtprovince as $dp){
                                            $text = $dp["text"];
                                            $id   = $dp["id"];
                                            echo "<li class='list-group-item'><a href='javascript:void(0)' data-id='$id' class='go_overview_kabupaten'>$text</a></li>";
                                            // echo "<option value='$id'>$text</option>";
                                        }            

                                  ?>
                                    
                                </ul> 
                        </div>
                        <div id="alldealerships" class="tab-pane ">
                        <h4 class='panel-title' style='font-size:15px'>PILIH KEGIATAN</h4>
                                <input class="form-control" id="searchdealer" type="text" placeholder="Search..">


                                <ul class="list-group" id="listdealer" style='margin-top:5px;'>
                                <?php
                                        $query     = "select a.id,a.nama as text 
                                                    from 
                                                    m_kegiatan a 
                                                    where  a.isdeleted=0"; 

                                        $dtprovince = $this->db->query($query)->result_array();
                                        foreach($dtprovince as $dp){
                                            $text = $dp["text"];
                                            $id   = $dp["id"];
                                            echo "<li class='list-group-item'><a href='javascript:void(0)' data-id='$id' class='go_overview_dealer'>$text</a></li>";
                                            // echo "<option value='$id'>$text</option>";
                                        }            

                                  ?>
                                    
                                </ul> 
                        </div>
                      </div><!-- tab-content -->
                   </div> 
               </div>

<div class="row">
    <div class="col-md-4">

        <div class="card border-0 mb-3 ">
            <div class="card-body">
            <div class="aligner" style='text-align:center'><p><b>Sisa Anggaran VS Realisasi</b></p></div>
                <div class="row" style="margin:0px auto">
                    <div style="margin:0px auto" id="pieChart"></div>
                </div>
                <!-- <hr class=" m-t-20 m-b-20">
                <div class="aligner" style='text-align:center'><p><b>Pekerja By Gender</b></p></div>
                 -->
                <!-- <div class="row" style="margin:0px auto">
                    <div style="margin:0px auto" id="pieChart2"></div>
                </div> -->
                <!-- <hr class=" m-t-20 m-b-20"> -->
                <!-- <div class="row">
                    <div style="margin:0px auto">

                        <div class="aligner" style='text-align:center'>
                            <p><b>Update Data Perusahaan</b></p>
                        </div>

                         <div id="trustchart" class="gauge gauge-big gauge-green">
                            <div id='arrowtrust' class="gauge-arrow" data-percentage="40"
                                style="transform: rotate(0deg);"></div>
                        </div>
                        <br>
                      


                <hr class=" m-t-20 m-b-20"> -->
               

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
                <b>Penyebaran Gender Pekerja Berdasarkan Kategori Perusahaan </b>
               
            </div>

            <div id="chart2"></div>
        </div>
        <div class="card border-0 mb-3">
            <div class="aligner" style='text-align:center'>
                <br>
                <b>Penyebaran Perusahaan di Boyolali Berdasarkan Kecamatan dan Kategori Perusahaan </b>
            </div>
            <div id="chart"></div>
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
PieAdvocacy("pieChart", content,"Jml.Perusahaan",<?php echo $jmlperusahaan ?>);
// PieAdvocacy("pieChart2", kelamin,"Jml. Pekerja",<?php echo $jmlpekerja ?>);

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
    // Trushworthy("trustchartEmail","arrowtrustEmail",80,"dialog_title_spanEmail");
    function Trushworthy(idelement,idarrow,number,iddialog){
        
        $("#"+iddialog).text(number+"%");
        $('#'+idelement+' #'+idarrow).cmGauge();
        $('#'+idelement+' #'+idarrow).trigger("updateGauge", number);
        
    }

    var options = {
          series: <?php echo json_encode($armaster); ?>,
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
        // title: {
        //   text: 'Fiction Books Sales'
        // },
        xaxis: {
          categories: <?php echo json_encode($urkec) ?>,
          labels: {
            formatter: function (val) {
              return val + ""
            }
          },
          max : 1000,
        },
        yaxis: {
          title: {
            text: undefined
          },
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val + ""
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

        var chart = new ApexCharts(document.querySelector("#chart"), options);
        chart.render();

        //opsi 2
        var options2 = {
          series: <?php echo json_encode($arrmaster2); ?>,
          chart: {
          type: 'bar',
          height: 500,
          stacked: true,
          stackType: '100%'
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
        // title: {
        //   text: 'Fiction Books Sales'
        // },
        xaxis: {
          categories: <?php echo json_encode($dtkatperusahaan) ?>,
          labels: {
            formatter: function (val) {
              return val + ""
            }
          },
          max : 100,
        },
        yaxis: {
          title: {
            text: undefined
          },
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val + ""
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