<section class="social-bar no-pad">
	<div class="col-md-3 col-sm-6 no-pad">
		<a href="#">
			<div class="link bg-twitter">
				<div class="initial">
					<i class="icon social_twitter"></i>
				</div>

				<div class="hover-state">
					<span class="text-white">Follow On Twitter</span>
				</div>
			</div>
		</a>
	</div>
	<!--end of individual link-->

	<div class="col-md-3 col-sm-6 no-pad">
		<a href="#">
			<div class="link bg-facebook">
				<div class="initial">
					<i class="icon social_facebook"></i>
				</div>

				<div class="hover-state">
					<span class="text-white">Friends on Facebook</span>
				</div>
			</div>
		</a>
	</div>
	<!--end of individual link-->

	<div class="col-md-3 col-sm-6 no-pad">
		<a href="#">
			<div class="link bg-dribbble">
				<div class="initial">
					<i class="icon social_dribbble"></i>
				</div>

				<div class="hover-state">
					<span class="text-white">Shots on Dribbble</span>
				</div>
			</div>
		</a>
	</div>
	<!--end of individual link-->

	<div class="col-md-3 col-sm-6 no-pad">
		<a href="#">
			<div class="link bg-tumblr">
				<div class="initial">
					<i class="icon social_tumblr"></i>
				</div>

				<div class="hover-state">
					<span class="text-white">Thoughts on Tumblr</span>
				</div>
			</div>
		</a>
	</div>
	<!--end of individual link-->
</section>
<div class="footer-container">


	<footer style='padding-top:20px;padding-bottom:20px;' class="short bg-secondary-1">
		<div class="container">
			<div class="row">
				<div class="col-sm-10">
					<span class="sub">© Copright 2020 Dinas Koperasi dan Tenaga Kerja Kabupaten Boyolali</span>
					<!-- <ul>
								<li><a href="#">Terms Of Use</a></li>
								<li><a href="#">Privacy &amp; Security Statement</a></li>
								<li><a href="#">Sitemap</a></li>
							</ul> -->
				</div>

			</div>
			<!--end of row-->
		</div>
		<!--end of container-->
	</footer>
</div>

<!-- ================== BEGIN BASE JS ================== -->
<script src="<?php echo base_url(); ?>assets/plugins/jquery/jquery-3.2.1.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/jquery-ui/jquery-ui.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/bootstrap/4.1.0/js/bootstrap.bundle.min.js"></script>
<!--[if lt IE 9]>
		<script src="<?php echo base_url(); ?>assets/crossbrowserjs/html5shiv.js"></script>
		<script src="<?php echo base_url(); ?>assets/crossbrowserjs/respond.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/crossbrowserjs/excanvas.min.js"></script>
	<![endif]-->
<script src="<?php echo base_url(); ?>assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/js-cookie/js.cookie.js"></script>
<script src="<?php echo base_url(); ?>assets/js/theme/default.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/gritter/js/jquery.gritter.js"></script>
<script src="<?php echo base_url(); ?>assets/js/apps.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/simple.money.format.js"></script>
<script src="<?php echo base_url(); ?>assets/js/number-divider.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/select2/dist/js/select2.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/keyboard-shortcuts-keymap/jquery.keymap.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/summernote/summernote.min.js"></script>


<script src="https://cdn.jsdelivr.net/npm/recta/dist/recta.js"></script>


<?php
$base_url = base_url();
foreach ($jspagelevel as $js) {
	$linkjs = "<script src='$base_url" . $js . "'></script>
					  ";
	echo $linkjs;
}


?>

<!-- # Cara Simpan JSON ke file  (Buat Folder json di root folder)a
  file_put_contents("json/armaster.json",json_encode($armaster));
# Cara Panggil JSON 
  $armasterfromfile = json_decode(file_get_contents('json/armaster.json'), true);  -->

<script>
	$(document).ready(function() {
		// App.init();
		Master = <?php echo json_encode($master); ?>;

		<?php echo $customscript;  ?>

	});

	<?php $datahi = json_decode(file_get_contents('json/datahi.json'), true); ?>;
	var datahi = <?php echo json_encode($datahi); ?>;

	<?php $datapenta = json_decode(file_get_contents('json/datapenta.json'), true); ?>
	var datapenta = <?php echo json_encode($datapenta); ?>;

	var content = datahi.content;
	var kelamin = datahi.kelamin;

	var stskawin = datapenta.stskawin;





	PieAdvocacy("pieChart", content, "Jml.Perusahaan", <?php echo $datahi["jmlperusahaan"] ?>);
	PieAdvocacy("pieChart2", kelamin, "Jml. Pekerja", <?php echo $datahi["jmlpekerja"] ?>);

	PieAdvocacy("pieChart3", kelamin, "Jml. Pencari Kerja", <?php echo $datapenta["jmlpekerja"] ?>);
	PieAdvocacy("pieChart4", stskawin, "Jml. Pencari Kerja", <?php echo $datapenta["jmlpekerja"] ?>);

	function PieAdvocacy(idelement, content, judul, total) {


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

	Trushworthy("trustchart", "arrowtrust", <?php echo $datahi["persen"]; ?>, "dialog_title_span");

	Trushworthy("trustchartEmail", "arrowtrustEmail", <?php echo $datahi["persenEmail"]; ?>, "dialog_title_spanEmail");

	function Trushworthy(idelement, idarrow, number, iddialog) {

		$("#" + iddialog).text('<?php echo $datahi["persen"] . '%'; ?>');
		$('#' + idelement + ' #' + idarrow).cmGauge();
		$('#' + idelement + ' #' + idarrow).trigger("updateGauge", number);

	}



	var options = {
		series: <?php echo json_encode($datahi["armaster"]); ?>,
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
			categories: <?php echo json_encode($datahi["urkec"]) ?>,
			labels: {
				formatter: function(val) {
					return val + ""
				}
			},
			max: 1000,
		},
		yaxis: {
			title: {
				text: undefined
			},
		},
		tooltip: {
			y: {
				formatter: function(val) {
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
		series: <?php echo json_encode($datahi["arrmaster2"]); ?>,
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
			categories: <?php echo json_encode($datahi["dtkatperusahaan"]) ?>,
			labels: {
				formatter: function(val) {
					return val + ""
				}
			},
			max: 100,
		},
		yaxis: {
			title: {
				text: undefined
			},
		},
		tooltip: {
			y: {
				formatter: function(val) {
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

	var options3 = {
		series: <?php echo json_encode($datapenta["armaster"]); ?>,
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
			categories: <?php echo json_encode($datapenta["urkec"]) ?>,
			labels: {
				formatter: function(val) {
					return val + ""
				}
			},
			max: 1000,
		},
		yaxis: {
			title: {
				text: undefined
			},
		},
		tooltip: {
			y: {
				formatter: function(val) {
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

	var chart = new ApexCharts(document.querySelector("#chart3"), options3);
	chart.render();

	//opsi 2
	var options4 = {
		series: <?php echo json_encode($datapenta["arrmaster2"]); ?>,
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
			categories: <?php echo json_encode($datapenta["urkec"]) ?>,
			labels: {
				formatter: function(val) {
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
				formatter: function(val) {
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

	var chart = new ApexCharts(document.querySelector("#chart4"), options4);
	chart.render();
</script>


</body>

</html>