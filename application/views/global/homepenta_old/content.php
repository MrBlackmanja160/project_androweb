<?php

?>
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
<section style="padding-top: 2px;padding-bottom: 2px" class="primary-features duplicatable-content">
</section>

<div class="main-container">
	<section class="no-pad clearfix">

		<div class="col-md-6 col-sm-12 no-pad">

			<div class="feature-box">

				<div class="background-image-holder overlay">
					<img class="background-image" alt="Background Image" src="<?php echo base_url() . '/assets/frontendpenta/img/'; ?>hero1.jpg">
				</div>

				<div class="inner">
					<span class="alt-font text-white">Pencari Kerja</span>
					<h1 class="text-white">Dinas Koperasi dan Tenaga Kerja Kabupaten Boyolali</h1>
					<p class="text-white">
					“Dua puluh tahun dari sekarang, kamu akan lebih dikecewakan dari hal-hal yang tidak kamu lakukan dibanding hal-hal yang telah kamu lakukan,” – Mark Twain
					</p>
					<a href="<?php echo base_url()."Authpenta"; ?>" class="btn btn-primary btn-white">Input Form Pencari Kerja</a>
				</div>
			</div>

		</div>

		<div class="col-md-6 col-sm-12 no-pad">

			<div class="feature-box">

				<div class="background-image-holder overlay">
					<img class="background-image" alt="Background Image" src="<?php echo base_url() . '/assets/frontendpenta/img/'; ?>hero8.jpg">
				</div>

				<div class="inner">
					<span class="alt-font text-white">Login Admin</span>
					<h1 class="text-white">Dinas Koperasi dan Tenaga Kerja Kabupaten Boyolali</h1>
					<p class="text-white">
					“Satu-satunya cara melakukan pekerjaan yang hebat adalah dengan mencintai apa yang kamu lakukan. Jika belum menemukannya, teruslah mencari. Jangan diam,” – Steve Jobs
					</p>
					<a href="Auth" class="btn btn-primary btn-white">Login Admin</a>
				</div>
			</div>
		</div>

	</section>
	<section style="padding-top: 2px;padding-bottom: 2px" class="primary-features duplicatable-content">
	</section>

	<div class="row">
		<!-- <div class="col-md-4">

		</div> -->
		<div class="col-md-12">
			<!-- Grafik HI -->
	<section style="padding-top: 15px;" class="duplicatable-content">
		<div class="row">
			<div style="padding-bottom: 0.1px;" class="col-md-12 text-center">
				<h1 style="margin-bottom: 10px;">GRAFIK PERUSAHAAN <br>DI BOYOLALI</h1>
			</div>
		</div>

		<div class="container">
			<div class="row">
				<div class="col-md-6">
					<div class="aligner" style='text-align:center'>
						<p><b>Jml Perusahaan By Kategori</b></p>
					</div>
					<div class="row" style="margin:0px auto">
						<div style="margin:0px auto" id="pieChart"></div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="aligner" style='text-align:center'>
						<p><b>Pekerja By Gender</b></p>
					</div>

					<div class="row" style="margin:0px auto">
						<div style="margin:0px auto" id="pieChart2"></div>
					</div>
				</div>

			</div>
		</div>
	</section>

	<section style="padding-top: 2px;padding-bottom: 2px" class="primary-features duplicatable-content">
	</section>

	<section style="padding-top: 15px;" class="duplicatable-content">
		<div class="row">
			<div style="padding-bottom: 0.1px;" class="col-md-12 text-center">
				<h1 style="margin-bottom: 8px;">GRAFIK PERUSAHAAN <br>DI BOYOLALI</h1>
			</div>
		</div>

		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="" style='text-align:center'>
						<br>
						<b>Penyebaran Perusahaan di Boyolali Berdasarkan Kecamatan dan Kategori Perusahaan </b>
					</div>
					<div id="chart"></div>
				</div>
				<div class="col-md-12">
					<div class="" style='text-align:center'>
						<br>
						<b style="padding-bottom: 20px;">Penyebaran Gender Pekerja Berdasarkan Kategori Perusahaan </b><br>
					</div>
					<div style="padding-top: 24px;" id="chart2"></div>
				</div>
			</div>
		</div>
	</section>

	<section style="padding-top: 2px;padding-bottom: 2px" class="primary-features duplicatable-content">
	</section>
<!-- End Grafik HI -->


	<!-- Grafik Penta -->
	<section style="padding-top: 15px;" class="duplicatable-content">
		<div class="row">
			<div style="padding-bottom: 0.1px;" class="col-md-12 text-center">
				<h1 style="margin-bottom: 10px;">GRAFIK PENCARI KERJA <br>DI BOYOLALI</h1>
			</div>
		</div>

		<div class="container">
			<div class="row">
				<div class="col-md-6">
					<div class="aligner" style='text-align:center'>
						<p><b>Pencari Kerja By Gender</b></p>
					</div>
					<div class="row" style="margin:0px auto">
						<div style="margin:0px auto" id="pieChart3"></div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="aligner" style='text-align:center'>
						<p><b>Pencari Kerja by Status</b></p>
					</div>

					<div class="row" style="margin:0px auto">
						<div style="margin:0px auto" id="pieChart4"></div>
					</div>
				</div>

			</div>
		</div>
	</section>

	<section style="padding-top: 2px;padding-bottom: 2px" class="primary-features duplicatable-content">
	</section>

	<section style="padding-top: 15px;" class="duplicatable-content">
		<div class="row">
			<div style="padding-bottom: 0.1px;" class="col-md-12 text-center">
				<h1 style="margin-bottom: 8px;">GRAFIK PENCARI KERJA <br>DI BOYOLALI</h1>
			</div>
		</div>

		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="" style='text-align:center'>
						<br>
						<b>Penyebaran Pencari Kerja di Boyolali Berdasarkan Kecamatan dan Gender </b>
					</div>
					<div id="chart3"></div>
				</div>
				<div class="col-md-12">
					<div class="" style='text-align:center'>
						<br>
						<b style="padding-bottom: 20px;">Penyebaran Pencari Kerja Berdasarkan Usia </b><br>
					</div>
					<div style="padding-top: 24px;" id="chart4"></div>
				</div>
			</div>
		</div>
	</section>


	<!-- End Grafik Penta -->

		</div>
	</div>

	


	





</div>