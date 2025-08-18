<?php

?>
<style type="text/css">
	body {
		font-family: "Lucida Sans Unicode", "Lucida Grande", "Segoe Ui";
	}

	/* Table */
	table {
		margin: auto;
		font-family: "Lucida Sans Unicode", "Lucida Grande", "Segoe Ui";
		font-size: 12px;

	}

	.demo-table {
		border-collapse: collapse;
		font-size: 13px;
	}

	.demo-table th,
	.demo-table td {
		border-bottom: 1px solid #e1edff;
		border-left: 1px solid #e1edff;
		padding: 7px 17px;
	}

	.demo-table th,
	.demo-table td:last-child {
		border-right: 1px solid #e1edff;
	}

	.demo-table td:first-child {
		border-top: 1px solid #e1edff;
	}

	.demo-table td:last-child {
		border-bottom: 0;
	}

	caption {
		caption-side: top;
		margin-bottom: 10px;
	}

	/* Table Header */
	.demo-table thead th {
		background-color: #508abb;
		color: #FFFFFF;
		border-color: #6ea1cc !important;
		text-transform: uppercase;
	}

	/* Table Body */
	.demo-table tbody td {
		color: #353535;
	}

	.demo-table tbody tr:nth-child(odd) td {
		background-color: #f4fbff;
	}

	.demo-table tbody tr:hover th,
	.demo-table tbody tr:hover td {
		background-color: #ffffa2;
		border-color: #ffff0f;
		transition: all .2s;
	}
</style>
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

<div class="main-container">
	<section style="padding-top: 30px;padding-bottom: 30px" class="primary-features duplicatable-content">
	</section>

	<section class="no-pad-bottom no-pad-top projects-gallery">

		<div class="projects-wrapper clearfix">

			<div class="projects-container" style="position: relative; height: 345px;">

				<div class="col-md-4 col-sm-6 no-pad project print image-holder" style="position: absolute; left: 0px; top: 0px;">
					<div class="background-image-holder" style="background: rgba(0, 0, 0, 0) url(<?php echo base_url() .'assets/frontendpenta/img/project1.jpg'; ?>) repeat scroll 50% 0%;">
						<img class="background-image" src="<?php echo base_url() .'assets/frontendpenta/wall/1.jpg'; ?>" alt="Background Image" style="display: none;">
						<a style='margin-top:220px' href="<?php echo base_url() ?>Authpenta" class="btn btn-primary btn-white">INPUT FORM PENCARI KERJA</a>
					</div>
					<!-- <div class="hover-state">
						<div class="align-vertical" style="padding-top: 95.3323px;">
							<h3 class="text-white"><strong>PENCARI</strong> KERJA</h3>
							<p class="text-white">
								“Gagal itu makanan sehari-hari. Itu biasa, yang penting bagimana (kamu) menyikapinya. Evaluasi. Bangkit. Gagal lagi? Bangkit lagi!” – Chairul Tanjung
							</p>
							<a href="<?php // echo base_url() ?>Authpenta" class="btn btn-primary btn-white">PENCARI KERJA</a>
						</div>
					</div> -->
					
				</div>
				<!--end of individual project-->

				<div class="col-md-4 col-sm-6 no-pad project branding image-holder" style="position: absolute; left: 	0px; top: 0px;">
					<div class="background-image-holder" style="background: rgba(0, 0, 0, 0) url(<?php echo base_url() .'assets/frontendpenta/img/project4.jpg'; ?>) repeat scroll 50% 0%;">
						<img class="background-image" alt="Background Image" src="<?php echo base_url() .'assets/frontendpenta/wall/kuda2.jpg'; ?>" style="display: none;">
						<a style='margin-top:220px' href="<?php echo base_url() ?>Auth" class="btn btn-primary btn-white">LOGIN ADMIN PERUSAHAAN</a>
					</div>
					<!-- <div class="hover-state">
						<div class="align-vertical" style="padding-top: 95.3323px;">
							<h3 class="text-white"><strong>Aurora</strong> Icon Kit</h3>
							<p class="text-white">
								“Dua puluh tahun dari sekarang, kamu akan lebih dikecewakan dari hal-hal yang tidak kamu lakukan dibanding hal-hal yang telah kamu lakukan,” – Mark Twain
							</p>
							<a href="<?php // echo base_url() ?>Auth" class="btn btn-primary btn-white">See Project</a>
						</div>
					</div> -->
				</div>
				<!--end of individual project-->

				<div class="col-md-4 col-sm-6 no-pad project print image-holder" style="position: absolute; left: 731px; top: 0px;">
					<div class="background-image-holder" style="background: rgba(0, 0, 0, 0) url(<?php echo base_url() .'assets/frontendpenta/img/project6.jpg'; ?>) repeat scroll 50% 0%;">
						<img class="logo" alt="Logo" src="<?php echo base_url() .'assets/frontendpenta/wall/persidangan.jpg'; ?>" style="display: none;">
						<a style='margin-top:220px' href="<?php echo base_url() ?>Auth" class="btn btn-primary btn-white">LOGIN ADMIN DINAS</a>
					</div>
					<!-- <div class="hover-state">
						<div class="align-vertical" style="padding-top: 95.3323px;">
							<h3 class="text-white"><strong>lOGIN</strong> SISTEM</h3>
							<p class="text-white">
								“Satu-satunya cara melakukan pekerjaan yang hebat adalah dengan mencintai apa yang kamu lakukan. Jika belum menemukannya, teruslah mencari. Jangan diam,” – Steve Jobs
							</p>
							
						</div>
					</div> -->
				</div>
				<!--end of individual project-->

			</div>
			<!--end of projects-container-->

		</div>
		<!--end of projects wrapper-->

	</section>

	<section style="padding-top: 2px;padding-bottom: 2px" class="primary-features duplicatable-content">
	</section>

	<section id="menu1" class="pure-text-contact">
		<div class="container">
			<div class="row">
				<div class="col-sm-10 col-sm-offset-1 col-md-8 col-md-offset-2 text-center">
					<h1><strong>DINAS KOPERASI DAN TENAGA KERJA<br>KABUPATEN BOYOLALI</strong></h1><br>
					<img class="background-image" alt="Background Image" src="<?php echo base_url() .'assets/frontendpenta/wall/Boyolali.png'; ?>" style="display: none;">
					<h4 class="">Kompleks Perkantoran Terpadu, Jl. Nusantara, Tegalarum, Kemiri, Mojosongo, Boyolali</h4><br>

				</div>
			</div>
			<!--end of row-->
		</div>
		<!--end of container-->
	</section>

	<section style="padding-top: 2px;padding-bottom: 2px" class="primary-features duplicatable-content">
	</section>

	<section id="menu_info_pemberikerja" class="pure-text-contact">
		<div class="row">
			<div style="padding-bottom: 0.1px;" class="col-md-12 text-center">
				<h2 style="margin-bottom: 10px;">INFORMASI PERUSAHAAN <br>PEMBERI KERJA</h2>
			</div>
		</div><br>
		<div class="container">
			<div class="row">
				<table id="<?php echo $master['idTabel']; ?>" class="table table-striped table-bordered" style="width: 100%">
					<thead>
						<tr>
						<tr>
							<?php
							foreach ($master['tampilkolom'] as $k) {
								echo "<th>$k</th>";
							}
							?>
						</tr>
						</tr>
					</thead>
					<tbody></tbody>
				</table>
			</div>
			<!--end of row-->

		</div>
		<!--end of container-->
	</section>

	<section style="padding-top: 2px;padding-bottom: 2px" class="primary-features duplicatable-content">
	</section>

	<section id="grafik1" style="padding-top: 15px;" class="duplicatable-content">
		<div class="row">
			<div style="padding-bottom: 0.1px;" class="col-md-12 text-center">
				<h2 style="margin-bottom: 10px;">GRAFIK PERUSAHAAN <br>DAN JUMLAH PEKERJA DI BOYOLALI</h2>
			</div>
		</div><br>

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

	<section id="grafik2" style="padding-top: 15px;" class="duplicatable-content">
		<div class="row">
			<div style="padding-bottom: 0.1px;" class="col-md-12 text-center">
				<h2 style="margin-bottom: 10px;">Penyebaran Gender Pekerja Berdasarkan Kategori Perusahaan</h2>
			</div>
		</div>

		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="" style='text-align:center'>
						<br>
					</div>
					<div style="padding-top: 24px;" id="chart2"></div>
				</div>
			</div>
		</div>
	</section>

	<section style="padding-top: 2px;padding-bottom: 2px" class="primary-features duplicatable-content">
	</section>

	<section id="grafik3" style="padding-top: 15px;" class="duplicatable-content">
		<div class="row">
			<div style="padding-bottom: 0.1px;" class="col-md-12 text-center">
			<h2 style="margin-bottom: 10px;">Penyebaran Pekerja Berdasarkan Kecamatan</h2>
			</div>
		</div>

		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="" style='text-align:center'>

					</div>
					<div id="chart"></div>
				</div>
			</div>
		</div>
	</section>

	<section style="padding-top: 2px;padding-bottom: 2px" class="primary-features duplicatable-content">
	</section>
	<!-- End Grafik HI -->

	<!-- Grafik Penta -->
	<section id="grafik4" style="padding-top: 15px;" class="duplicatable-content">
		<div class="row">
			<div style="padding-bottom: 0.1px;" class="col-md-12 text-center">

				<h2 style="margin-bottom: 10px;">GRAFIK PENCARI KERJA <br>DI BOYOLALI</h2>
			</div>
		</div><br>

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

	<section id="grafik5" style="padding-top: 15px;" class="duplicatable-content">
		<div class="row">
			<div style="padding-bottom: 0.1px;" class="col-md-12 text-center">
				<h2 style="margin-bottom: 8px;">Penyebaran Pencari Kerja Berdasarkan Usia</h2>
			</div>
		</div><br>

		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="" style='text-align:center'>

					</div>
					<div style="padding-top: 24px;" id="chart4"></div>
				</div>
			</div>
		</div>
	</section>

	<section id="grafik6" style="padding-top: 15px;" class="duplicatable-content">
		<div class="row">
			<div style="padding-bottom: 0.1px;" class="col-md-12 text-center">
				<h2 style="margin-bottom: 10px;">Penyebaran Pencari Kerja di Boyolali Berdasarkan Kecamatan dan Gender</h2>
			</div>
		</div><br>

		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="" style='text-align:center'>

					</div>
					<div id="chart3"></div>
				</div>

			</div>
		</div>
	</section>


	<!-- End Grafik Penta -->

</div>
</div>

<section style="padding-top: 2px;padding-bottom: 2px" class="primary-features duplicatable-content">
</section>