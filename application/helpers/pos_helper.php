<?php
function generateReport(){
define('BASEPATH', true);
require('index.php');

$CI = & get_instance();
$CI->load->model('Your_model'); // Ganti dengan model Anda
$CI->load->library('PHPExcel');

$objPHPExcel = new PHPExcel();

// Atur properti spreadsheet
$objPHPExcel->getProperties()->setTitle("Laporan")->setDescription("Laporan Data");

// Dapatkan data dalam chunk kecil
$chunkSize = 1000; // Sesuaikan ukuran chunk sesuai kebutuhan
$offset = 0;
$rowNumber = 1;

while (true) {
    $data = $CI->Your_model->get_data_chunk($chunkSize, $offset);
    if (empty($data)) {
        break;
    }

    foreach ($data as $row) {
        // Isi data ke spreadsheet
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$rowNumber, $row->column1);
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$rowNumber, $row->column2);
        // Tambah kolom sesuai kebutuhan
        $rowNumber++;
    }

    $offset += $chunkSize;
}

// Simpan file di server
$filePath = FCPATH . 'uploads/laporan.xlsx';
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save($filePath);

// Update status ke "selesai"
file_put_contents(FCPATH . 'uploads/report_status.txt', 'Completed');



}

function getNamaLevelOrganisasi($level){
	$nama = "";
	if($level==1){
		$nama = "Regional";
	}elseif($level==2){
		$nama = "Area";
	}elseif($level==3){
		$nama = "Cabang";
	}elseif($level==4){
		$nama = "Team Leader";
	}elseif($level==5){
		$nama = "Motoris";
	}

	return $nama;
}

function hitungPenjualanrevisi($id)
{
	$CI = get_instance();
	//Penjualan = Stok Awal + Barang Datang - Retur - Stok Akhir
	$data = $CI->db->query("select * from t_stokspgdet where id='$id'")->row_array();
	$idbarang = $data["idbarang"];
	$nm = $CI->db->query("select nama from m_barang where id='$idbarang'")->row_array();
	// $nm = $CI->db->query("select nama from m_barang where id='$id'")->row_array();
	$barang = $nm["nama"];

	$stokawal = $data["stokawal"];
	$barangdatang = $data["barangdatang"];
	$returbarang = $data["returbarang"];
	$stokakhir = $data["stokakhir"];

	$stokawalConv = ($stokawal == "") ? "0" : $stokawal;
	$barangdatangConv = ($barangdatang == "") ? "0" : $barangdatang;
	$returbarangConv = ($returbarang == "") ? "0" : $returbarang;
	$stokakhirConv = ($stokakhir == "") ? "0" : $stokakhir;

	$penjualan = $stokawalConv + $barangdatangConv - $returbarangConv - $stokakhirConv;

	// if($stokawal > 0 && $stokakhir == ""){
	// 	$Sukses = "T";
	// 	$Pesan  = "Gagal, Barang $barang, ada Stok Awalnya, Stok Akhirnya Harus di isi"; 

	// }elseif($penjualan < 0){
	// 	$Sukses = "T";
	// 	$Pesan  = "Gagal, Penjualan $barang = Minus 
	// 	           Rumus Penjualan = Stok Awal + Barang Datang - Retur - Stok Akhir
	// 	           (Stok Awal = $stokawal, Barang Datang = $barangdatang, Retur Barang = $returbarang, Stok Akhir = $stokakhir)
	// 	           ";
	// }else{
	$query = "update t_stokspgdet set penjualan=ifnull(stokawal,0) + ifnull(barangdatang,0) - ifnull(returbarang,0) - ifnull(stokakhir,0) where id='$id'";
	$CI->db->query($query);
	$Sukses = "Y";
	$Pesan = "Berhasil";

	// }

	return array("Sukses" => $Sukses, "Pesan" => $Pesan);
	// echo $query;
}
function hitungPenjualan($id)
{
	$CI = get_instance();
	//Penjualan = Stok Awal + Barang Datang - Retur - Stok Akhir
	$data = $CI->db->query("select * from t_stokspgdet where id='$id'")->row_array();
	$idbarang = $data["idbarang"];
	$nm = $CI->db->query("select nama from m_barang where id='$idbarang'")->row_array();
	// $nm = $CI->db->query("select nama from m_barang where id='$id'")->row_array();
	$barang = $nm["nama"];

	$stokawal = $data["stokawal"];
	$barangdatang = $data["barangdatang"];
	$stokakhir = $data["stokakhir"];

	$stokawalConv = ($stokawal == "") ? "0" : $stokawal;
	$barangdatangConv = ($barangdatang == "") ? "0" : $barangdatang;
	$stokakhirConv = ($stokakhir == "") ? "0" : $stokakhir;

	$penjualan = $stokawalConv + $barangdatangConv - $stokakhirConv;

	if ($stokawal > 0 && $stokakhir == "") {
		$Sukses = "T";
		$Pesan  = "Gagal, Barang $barang, ada Stok Awalnya, Stok Akhirnya Harus di isi";
	} elseif ($penjualan < 0) {
		$Sukses = "T";
		$Pesan  = "Gagal, Penjualan $barang = Minus 
		           Rumus Penjualan = Stok Awal + Barang Datang - Stok Akhir
		           (Stok Awal = $stokawal, Barang Datang = $barangdatang, Stok Akhir = $stokakhir)
		           ";
	} else {
		$query = "update t_stokspgdet set penjualan=ifnull(stokawal,0) + ifnull(barangdatang,0) - ifnull(returbarang,0) - ifnull(stokakhir,0) where id='$id'";
		$CI->db->query($query);
		$Sukses = "Y";
		$Pesan = "Berhasil";
	}

	return array("Sukses" => $Sukses, "Pesan" => $Pesan);
	// echo $query;
}
function gasRekalkulasiMTR($bulan, $tahun, $idsales_asdivisi)
{
	$CI = get_instance();

	$kondisi = ($idsales_asdivisi == "") ? "" : "and id='$idsales_asdivisi'";

	$m_user = $CI->db->query("select * from m_user where 
                                isdeleted=0 and idjabatan IS NOT NULL $kondisi ")->result_array();
	$no = 0;

	//cek detail pembelian status C 
	$beli = $CI->db->query("select a.temp_id,a.idbarang from t_pembelianprodukdet a 
	                          left join t_pembelianproduk b 
							  on a.temp_id=b.temp_id 
							  where b.status='C' 
							  and a.isdeleted=0 
							  and year(b.tglinvoice)='$tahun' 
							  and month(b.tglinvoice)='$bulan'
							  and b.idsales_asdivisi='$idsales_asdivisi'
							  ")->result_array();
	foreach ($beli as $b) {
		//cek di logstok 
		$kond = [];
		$temp_id  = $b["temp_id"];
		$idbarang = $b["idbarang"];

		$cek2 = $CI->db->query("select id,temp_id from log_stok where temp_id=$temp_id and idbarang='$idbarang' and iddivisi='$idsales_asdivisi' order by created asc");
		$jml = $cek2->num_rows();
		if ($jml > 1) {
			// $ada = $cek2->result_array();
			// $id_valid = $ada[0]["id"];
			$CI->db->query("delete from log_stok where temp_id=$temp_id and idbarang='$idbarang' and iddivisi='$idsales_asdivisi' and usere IS NULL");

			$CI->db->query("delete from det_bukubesar where user IS NULL and temp_id=$temp_id and bulan IS NULL and tahun IS NULL and iddivisi='$idsales_asdivisi'");
		}

		$cek3 = $CI->db->query("select id,temp_id from hargaperpcs where temp_id=$temp_id and idbarang='$idbarang' and iddivisi='$idsales_asdivisi' order by id asc");
		$jml2 = $cek3->num_rows();

		if ($jml2 > 1) {

			$ada2     = $cek3->result_array();
			$id_valid = $ada2[0]["id"];
			// $CI->db->query("delete from hargaperpcs where temp_id=$temp_id and idbarang='$idbarang' and iddivisi='$idsales_asdivisi' and total IS NULL");
			$CI->db->query("delete from hargaperpcs where temp_id=$temp_id and idbarang='$idbarang' and iddivisi='$idsales_asdivisi' and id <> '$id_valid'");
		}
	}


	$jual = $CI->db->query("select a.temp_id,a.idbarang from t_penjualanprodukdet a 
	                          left join t_penjualanproduk b 
							  on a.temp_id=b.temp_id 
							  where b.status='C' 
							  and a.isdeleted=0 
							  and year(b.tglinvoice)='$tahun' 
							  and month(b.tglinvoice)='$bulan'
							  and b.idsales_asdivisi='$idsales_asdivisi'
							  ")->result_array();
	foreach ($jual as $b2) {
		//cek di logstok 
		$kond = [];
		$temp_id  = $b2["temp_id"];
		$idbarang = $b2["idbarang"];

		$cek2 = $CI->db->query("select id,temp_id from log_stok where temp_id=$temp_id and idbarang='$idbarang' and iddivisi='$idsales_asdivisi' order by created asc");
		$jmlnya = $cek2->num_rows();
		if ($jmlnya > 1) {
			// $id_valid = $ada[0]["id"];
			echo "masuk idbarang $idbarang, temp_id $temp_id 
			";
			$CI->db->query("delete from log_stok where temp_id=$temp_id and idbarang='$idbarang' and iddivisi='$idsales_asdivisi' and usere IS NULL");

			$CI->db->query("delete from det_bukubesar where user IS NULL and temp_id=$temp_id and bulan IS NULL and tahun IS NULL and iddivisi='$idsales_asdivisi'");
		}

		$cek3 = $CI->db->query("select id,temp_id from hargaperpcs where temp_id=$temp_id and idbarang='$idbarang' and iddivisi='$idsales_asdivisi' order by id asc");
		$jml2nya = $cek3->num_rows();

		if ($jml2nya > 1) {

			$ada2     = $cek3->result_array();
			$id_valid = $ada2[0]["id"];
			$CI->db->query("delete from hargaperpcs where temp_id=$temp_id and idbarang='$idbarang' and iddivisi='$idsales_asdivisi' and id <> '$id_valid'");
		}
	}

	$CI->db->query("delete from det_bukubesar where user IS NULL and iddivisi='$idsales_asdivisi' and bulan IS NULL and tahun IS NULL and year(tglposting)='$tahun' and month(tglposting)='$bulan'");


	foreach ($m_user as $m) {
		echo "masuk";
		$idsales_asdivisi = $m["id"];
		$namasales = $m["namadepan"] . " " . $m["namabelakang"];

		// $barang = $CI->db->query("select * from m_barang where isdeleted=0 and id='fe090857-6723-11ec-aea4-ac1f6bac81c9'")->result_array();
		$barang = $CI->db->query("select * from m_barang")->result_array();
		foreach ($barang as $b) {
			$idbarang = $b["id"];
			$nama = $b["nama"];

			$no++;
			echo "$no . Recalculate Stock of $namasales on $nama <br>";
			$query = $CI->db->query("SELECT * FROM log_stok WHERE idbarang='$idbarang' 
              AND iddivisi='$idsales_asdivisi' and month(created)='$bulan' and year(created)='$tahun' ORDER BY created ASC")->result_array();

			foreach ($query as $q) {
				$jenis = $q["jenis"];
				$temp_id = $q["temp_id"];
				$iddetail = $q["iddetail"];
				$idlogstok = $q["id"];

				if ($jenis == "beli") {
					$tabeldetail = "t_pembelianprodukdet";
					$tabelmaster = "t_pembelianproduk";
				} elseif ($jenis == "jual") {
					$tabeldetail = "t_penjualanprodukdet";
					$tabelmaster = "t_penjualanproduk";
				} elseif ($jenis == "returbeli") {
					$tabeldetail = "t_pengembalianprodukdet";
					$tabelmaster = "t_pengembalianproduk";
				}

				if ($jenis == "jual") {
					//update idsatuan di detail barang dulu 
					$cek = $CI->db->query("select idsatuan from m_barang where id='$idbarang'")->row_array();

					$idsatuan = $cek["idsatuan"];
					$CI->db->query("update $tabeldetail set idsatuan='$idsatuan' where id='$iddetail'");

					$CI->db->query("update log_stok set idsatuaninput='$idsatuan' where id='$idlogstok'");

					UpdateHPPBarangProduk($tabeldetail, $temp_id, $idsales_asdivisi);
				}

				$dtdetail = $CI->db->query("select * from $tabeldetail where id='$iddetail'")->row_array();
				$dtmaster = $CI->db->query("select *,YEAR(modified) as tahun,MONTH(modified) as bulan from $tabelmaster where temp_id='$temp_id'")->row_array();

				$timeposting = $dtmaster["modified"];
				$created     = $dtmaster["created"];

				//set tothpp 
				if ($jenis == "jual") {
					$tothpp = $dtdetail["tothpp"];
				} elseif ($jenis == "beli") {
					$tothpp = 0;
				} elseif ($jenis == "returbeli") {
					$tothpp = 0;
				}

				//hargaperpcs 

				if ($jenis == "beli" || $jenis == "returbeli" || $jenis == "masuk") {
					$hargaperpcs = $dtdetail["harga"];
				} elseif ($jenis == "returjual") {
					$hargaperpcs = $dtdetail["hpp"];
				} else {
					$hargaperpcs = getHargaPerPcsJualKhususJual($idbarang, $idsales_asdivisi); //$a["hpp"]; 
				}

				$qtyinput = $dtdetail["qty"];
				$bulan = $dtmaster["bulan"];
				$tahun = $dtmaster["tahun"];


				$perpcs = array(
					"temp_id"      => $temp_id,
					"jenis"        => $jenis,
					"iddetail"     => $iddetail,
					"tothpp"       => $tothpp,
					"iddivisi"     => $idsales_asdivisi,
					"idbarang"     => $idbarang,
					"harga"        => $hargaperpcs,
					"created"      => $created,
					"timeposting"  => $timeposting,
					"qty"          => $qtyinput,
				);

				setHargaPerPcs($perpcs);
				updateStokBulanan($idbarang, $idsales_asdivisi, $bulan, $tahun);
				//updatekan ke log_stok
				// echo "lanjut <br>";
			}
		}
	}

	$akunjual = getAkunBB("kaspenjualansales");
	$akunkaskantor = getAkunBB("kaskantor");
	kalkulasiBBBulanan($akunjual, $bulan, $tahun, $idsales_asdivisi);
	kalkulasiBBBulanan($akunkaskantor, $bulan, $tahun, $idsales_asdivisi);
}
function cekDistribusi($temp_id, $kolom, $idbarang)
{
	$CI = &get_instance();

	$x = $CI->db->query("select $kolom from t_checklistdistribusidet where temp_id=$temp_id and 
						idbarang='$idbarang' and isdeleted=0");
	if ($x->num_rows() == 0) {
		$yt = "T";
	} else {
		$dx = $x->row_array();
		$yt = $dx["$kolom"];
	}

	return $yt;
}

function getHargaJualProduk($idbarang)
{
	$CI = &get_instance();
	$dt = $CI->db->query("select hargajual from m_barang where id='$idbarang'")->row_array();
	return $dt["hargajual"];
}
function getInfoUser($iduser)
{
	$CI = &get_instance();
	$dt = $CI->db->query("select * from m_user where id='$iduser'")->row_array();
	return $dt;
}

function getKodeSales($idsales)
{
	$CI = &get_instance();
	$dt = $CI->db->query("select kode from m_user where id='$idsales'")->row_array();
	return $dt["kode"];
}

function getInfoCheckIn($temp_idcheckin)
{
	$CI = &get_instance();
	return $CI->db->query("select * from m_log where temp_id=$temp_idcheckin")->row_array();
}

function distance($lat1, $lon1, $lat2, $lon2, $unit)
{
	if (($lat1 == $lat2) && ($lon1 == $lon2)) {
		return 0;
	} else {
		$theta = $lon1 - $lon2;
		$dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
		$dist = acos($dist);
		$dist = rad2deg($dist);
		$miles = $dist * 60 * 1.1515;
		$unit = strtoupper($unit);

		if ($unit == "K") {
			return ($miles * 1.609344);
		} else if ($unit == "N") {
			return ($miles * 0.8684);
		} else if ($unit == "meter") {
			return ($miles * 1.609344) * 1000;
		} else {
			return $miles;
		}
	}
}

function getQueryPromo($idgroupToko)
{
	$hariini = date("Y-m-d");
	$data = "select a.id,concat(a.nama,' - ',a.namaproduk,' # ',a.mekanismepromosi) as text from m_jadwalpromo a where a.idgrouptoko='$idgroupToko' and a.isdeleted=0 and '$hariini' between a.tglawal and a.tglakhir";
	return $data;
}

// function infoLog($temp_idcheckin)
function infoLog($temp_idcheckin, $iduser)
{
	$CI = &get_instance();
	$last_activity = $CI->db->query("select date(created) as tglinsert,
											status,
	                                        idjenis,
											idtoko,
											time_check_in,
											date_check_in,
											foto_check_in,
											idsales_asdivisi,
											input_pembelian,
											input_pengembalian,
											input_penjualan,
											input_distribusi,
											input_foto_produk,
											input_kuesioner,
											idteamleader,
											teamleader,
											idarea,
											area,
											areasalesmanager,
											idregional,
											regional,
											regionalsalesmanager,
											input_kuesioner,
											nama,
											idjabatanteamlevel,
											jabatanteamlevel,
											idteamlevel1,
											teamlevel1,
											idteamlevel1manager,
											teamlevel1manager,
											idteamlevel2,
											teamlevel2,
											idteamlevel2manager,
											teamlevel2manager,
											idteamlevel3,
											teamlevel3,
											idteamlevel3manager,
											teamlevel3manager,
											idteamlevel4,
											teamlevel4,
											idteamlevel4manager,
											teamlevel4manager
											from m_log where temp_id=$temp_idcheckin and idsales_asdivisi='$iduser'")->row_array();



	// echo $CI->db->last_query();
	$tglinsert         = $last_activity["tglinsert"];
	$status         = $last_activity["status"];
	$idjenis        = $last_activity["idjenis"];
	$idtoko         = $last_activity["idtoko"];
	// $infoToko       = getInfoToko($idtoko);

	$dtToko = $CI->db->query("select idtypelokasi,nama from m_toko where id='$idtoko'")->row_array();
	$idtypetoko = !empty($dtToko) ? $dtToko["idtypelokasi"] : "";

	if ($idtypetoko == "1") {
		$typeToko = "TOKO";
	} else {
		$typeToko = "DISTRIBUTOR";
	}

	$typeToko       = $typeToko;
	$namaToko       = !empty($dtToko) ? $dtToko["nama"] : "";

	$time_check_in  = $last_activity["time_check_in"];
	$date_check_in  = $last_activity["date_check_in"];
	$foto_check_in  = $last_activity["foto_check_in"];

	$idsales_asdivisi = $last_activity["idsales_asdivisi"];

	$dtuser = $CI->db->query("select a.idjabatan,b.level,a.yt_pengembalian, a.ytbackdate from m_user a left join m_level b on a.idlevel=b.id where a.id='$idsales_asdivisi'")->row_array();

	$idjabatan        = $dtuser["idjabatan"];
	$leveluser        = $dtuser["level"];
	$ytbackdate        = $dtuser["ytbackdate"];

	$input_pembelian     = $last_activity["input_pembelian"];
	$input_pengembalian  = $last_activity["input_pengembalian"];
	$input_penjualan     = $last_activity["input_penjualan"];
	$input_distribusi    = $last_activity["input_distribusi"];
	$input_foto_produk   = $last_activity["input_foto_produk"];
	$input_kuesioner     = $last_activity["input_kuesioner"];

	$idteamleader         = $last_activity["idteamleader"];
	$teamleader           = $last_activity["teamleader"];
	$idarea               = $last_activity["idarea"];
	$area                 = $last_activity["area"];
	$areasalesmanager     = $last_activity["areasalesmanager"];
	$idregional           = $last_activity["idregional"];
	$regional             = $last_activity["regional"];
	$regionalsalesmanager = $last_activity["regionalsalesmanager"];

	$idteamlevel1         = $last_activity["idteamlevel1"];
	$teamlevel1          = $last_activity["teamlevel1"];
	$teamlevel1manager      = $last_activity["teamlevel1manager"];
	$idteamlevel1manager   = $last_activity["idteamlevel1manager"];
	$idteamlevel2          = $last_activity["idteamlevel2"];
	$teamlevel2            = $last_activity["teamlevel2"];
	$teamlevel2manager      = $last_activity["teamlevel2manager"];
	$idteamlevel2manager   = $last_activity["idteamlevel2manager"];
	$idteamlevel3         = $last_activity["idteamlevel3"];
	$teamlevel3          = $last_activity["teamlevel3"];
	$teamlevel3manager      = $last_activity["teamlevel3manager"];
	$idteamlevel3manager    = $last_activity["idteamlevel3manager"];
	$idteamlevel4          = $last_activity["idteamlevel4"];
	$teamlevel4            = $last_activity["teamlevel4"];
	$teamlevel4manager      = $last_activity["teamlevel4manager"];
	$idteamlevel4manager    = $last_activity["idteamlevel4manager"];
	$idjabatanteamlevel    = $last_activity["idjabatanteamlevel"];
	$jabatanteamlevel       = $last_activity["jabatanteamlevel"];

	$input_kuesioner      = $last_activity["input_kuesioner"];

	$status_check_in      = "T";

	if ($status == "I") {
		$status_check_in = "Y";
	}

	$today               = date("Y-m-d");
	// $ck        = $CI->db->query("select count(id) as jml from m_log where idsales_asdivisi='$idsales_asdivisi' and DATE(time_check_in)='$today' and idtypetoko=1")->row_array();

	$kunjungan = "X"; // $ck["jml"];
	// $kunjungan           = $CI->db->query("select id from m_log where idsales_asdivisi='$idsales_asdivisi' and DATE(time_check_in)='$today' and idtypetoko=1")->num_rows();

	$cekPromo = 0;
	$query_nama_promo = "";
	if($status_check_in == "Y"){
		$getToko = $CI->db->query("select idgrouptoko from m_toko where id='$idtoko'")->row_array();
		$idgroupToko = $getToko["idgrouptoko"];
		
		$cekPromo = $CI->db->query("select * from m_jadwalpromo where idgrouptoko='$idgroupToko' and isdeleted=0 and tglawal <='$today' and tglakhir >='$today'")->num_rows();
		$query_nama_promo = getQueryPromo($idgroupToko);

	}


	$menu_penjualan           = "T";
	$menu_distribusiproduk    = "T";
	$menu_fotoactivitymotoris = "T";
	$menu_fotoactivitysmd     = "T";
	$menu_pembelian           = "T";
	$menu_pengembalian        = "T";
	$menu_inputpo             = "T";
	$menu_setoruang           = "T";
	$menu_inputstok           = "T";
	$menu_inputpkm            = "T";
	$menu_updateharga         = "T";
	$menu_inputijin           = "Y";
	$menu_inputhargakalbe      = "T";
	$menu_inputhargakompetitor      = "T";
	$menu_inputpromo           	= "T";


	//menu spg 
	$menu_stokawal = "T";
	$menu_barangdatang = "T";
	$menu_returbarang = "T";
	$menu_saldoakhir = "T";
	$menu_inputpenjualansales = "T";

	$menu_stokawalbackdate = "T";
	$menu_barangdatangbackdate = "T";
	$menu_returbarangbackdate = "T";
	$menu_saldoakhirbackdate = "T";
	$menu_inputpenjualansalesbackdate = "T";
	
	$menu_penjualanharian = "T";
	$menu_oos = "T";
	$menu_produkexpired = "T";

	$sales_lev_1 = array(6, 7, 9, 10);
	$sales_lev_2 = array(8, 11);

	$ytbackdate == "T";

	// if (in_array($idjabatan, $sales_lev_1)) {
	if ($idjabatan == "6" || $idjabatan == "9" || $idjabatan == "10") {

		$menu_penjualan = "Y";
		$menu_distribusiproduk = "Y";
		$menu_fotoactivitymotoris = "Y";
		$menu_pembelian = "Y";
		$menu_setoruang = "Y";
		$menu_pengembalian = $dtuser["yt_pengembalian"];
		$menu_updateharga = "Y";
	}
	if ($idjabatan == "7" || $idjabatan == "8") {
		$menu_fotoactivitysmd	= "Y";
		$menu_inputijin   		= "Y";
		$menu_inputpromo         	= "Y";
	}

	if ($idjabatan == "11"){
		$menu_stokawal 		= "Y";
		$menu_returbarang 	= "Y";
		$menu_barangdatang 	= "Y";
		$menu_saldoakhir = "Y";
		$menu_inputpenjualansales = "Y";
		$menu_inputhargakalbe      = "Y";
		$menu_inputhargakompetitor      = "Y";
		$menu_inputijin   		= "Y";
		$menu_penjualanharian = "Y";
		$menu_oos = "Y";
		$menu_produkexpired = "Y";

	}

	//getKententuan("ytaktifnoo");
	$ytaktiveNoo = "T";
	if($idjabatan == "8"){
		$ytaktiveNoo = "Y";
	}

	// if (in_array($idjabatan, $sales_lev_2)) {
	//sales _spg

	if ($ytbackdate == "Y") {
		$menu_stokawalbackdate = "Y";
		$menu_barangdatangbackdate = "Y";
		$menu_returbarangbackdate = "Y";
		$menu_saldoakhirbackdate = "Y";
		$menu_inputpenjualansalesbackdate = "Y";
	}

	if($cekPromo > 0){
		$statusPromo = "Y";
	}else{
		$statusPromo = "T";
	}


	switch ($leveluser) {
		case "SMD":
			$query_toko_checkin = "SELECT a.id, CONCAT (a.nama, ' - ', b.nama, ' - ', c.nama, ', ', d.nama, ', ', e.nama, ', ', f.nama) AS text FROM m_toko a INNER JOIN m_typelokasi b ON a.idtypelokasi = b.id INNER JOIN m_provinsi c ON a.idprovinsi = c.id INNER JOIN m_kabupaten d ON a.idkabupaten = d.id INNER JOIN m_kecamatan e ON a.idkecamatan = e.id INNER JOIN m_kelurahan f ON a.idkelurahan = f.id INNER JOIN t_wilayah_kerja g ON a.id = g.idtoko WHERE a.isdeleted=0 AND g.iduser = '$idsales_asdivisi' and a.ytactive='Y'";
			break;
		default:
			// $query_toko_checkin = "SELECT a.id, CONCAT (a.nama, ' - ', b.nama, ' - ', c.nama, ', ', d.nama, ', ', e.nama, ', ', f.nama) AS text FROM m_toko a INNER JOIN m_typelokasi b ON a.idtypelokasi = b.id INNER JOIN m_provinsi c ON a.idprovinsi = c.id INNER JOIN m_kabupaten d ON a.idkabupaten = d.id INNER JOIN m_kecamatan e ON a.idkecamatan = e.id INNER JOIN m_kelurahan f ON a.idkelurahan = f.id INNER JOIN t_wilayah_kerja g ON a.idkecamatan = g.idkecamatan WHERE a.isdeleted=0 AND g.iduser = '$idsales_asdivisi'  and a.ytactive='Y'";
			$query_toko_checkin = "SELECT a.id, CONCAT (a.nama, ' - ', b.nama) AS text FROM m_toko a INNER JOIN m_typelokasi b ON a.idtypelokasi = b.id and  a.ytactive='Y'";
			break;
	}

	//tgl backdate
	$toleransiTglBackdate = getKententuan("toleransitglBackdate");

	$datenow = date("Y-m-d");
	$tglbackdate =  date('Y-m-d', strtotime('-' . $toleransiTglBackdate . 'days', strtotime($datenow)));
	// print_r($tglbackdate);


	$hasil = array(
		"tglbackdate" => $tglbackdate,
		"tglinsert"   => $tglinsert,
		"status"   => $status,
		"idjenis"  => $idjenis,
		"idtoko"   => $idtoko,
		"status_check_in" => $status_check_in,
		"typeToko" => $typeToko,
		"namaToko" => $namaToko,
		"idjabatan" => $idjabatan,
		"time_check_in" => $time_check_in,
		"date_check_in" => $date_check_in,
		"foto_check_in" => $foto_check_in,
		"input_pembelian" => $input_pembelian,
		"input_pengembalian" => $input_pengembalian,
		"input_penjualan"  => $input_penjualan,
		"input_distribusi" => $input_distribusi,
		"input_foto_produk" => $input_foto_produk,
		"input_kuesioner" => $input_kuesioner,
		"idteamleader" => $idteamleader,
		"teamleader" => $teamleader,
		"idarea" => $idarea,
		"area" => $area,
		"areasalesmanager" => $areasalesmanager,
		"idregional" => $idregional,
		"regional" => $regional,
		"regionalsalesmanager" => $regionalsalesmanager,
		"idsales_asdivisi" => $idsales_asdivisi,
		"nama" => isset($last_activity["nama"]) ? $last_activity["nama"] : "",
		"leveluser" => $leveluser,
		"kunjungantokoke" => (string)$kunjungan,

		"idteamlevel1"         => $idteamlevel1,
		"teamlevel1"          => $teamlevel1,
		"teamlevel1manager"      => $teamlevel1manager,
		"idteamlevel1manager"   => $idteamlevel1manager,
		"idteamlevel2"          => $idteamlevel2,
		"teamlevel2"            => $teamlevel2,
		"teamlevel2manager"      => $teamlevel2manager,
		"idteamlevel2manager"   => $idteamlevel2manager,
		"idteamlevel3"        => $idteamlevel3,
		"teamlevel3"          => $teamlevel3,
		"teamlevel3manager"      => $teamlevel3manager,
		"idteamlevel3manager"    => $idteamlevel3manager,
		"idteamlevel4"          => $idteamlevel4,
		"teamlevel4"            => $teamlevel4,
		"teamlevel4manager"      => $teamlevel4manager,
		"idteamlevel4manager"    => $idteamlevel4manager,
		"idjabatanteamlevel"    => $idjabatanteamlevel,
		"jabatanteamlevel"       => $jabatanteamlevel,
		
		"menu_penjualan" => $menu_penjualan,
		"menu_distribusiproduk" => $menu_distribusiproduk,
		"menu_fotoactivitymotoris" => $menu_fotoactivitymotoris,
		"menu_fotoactivitysmd" => $menu_fotoactivitysmd,
		"menu_pembelian" => $menu_pembelian,
		"menu_pengembalian" => $menu_pengembalian,
		"menu_inputpo" => $menu_inputpo,
		"menu_setoruang" => $menu_setoruang,
		"menu_inputstok" => $menu_inputstok,
		"menu_inputpkm" => $menu_inputpkm,

		"menu_stokawal" => $menu_stokawal,
		"menu_barangdatang" => $menu_barangdatang,
		"menu_returbarang" => $menu_returbarang,
		"menu_saldoakhir" => $menu_saldoakhir,
		"menu_inputpenjualansales" => $menu_inputpenjualansales,
		"menu_updateharga" => $menu_updateharga,
		"menu_inputijin" => $menu_inputijin,
		"menu_inputhargakalbe" => $menu_inputhargakalbe,
		"menu_inputhargakompetitor" => $menu_inputhargakompetitor,
		"menu_penjualanharian" => $menu_penjualanharian,
		"menu_oos" => $menu_oos,
		"menu_produkexpired" => $menu_produkexpired,

		"menu_stokawalbackdate" => $menu_stokawalbackdate,
		"menu_barangdatangbackdate" => $menu_barangdatangbackdate,
		"menu_returbarangbackdate" => $menu_returbarangbackdate,
		"menu_saldoakhirbackdate" => $menu_saldoakhirbackdate,
		"menu_inputpenjualansalesbackdate" => $menu_inputpenjualansalesbackdate,
		"menu_inputpromo" => $menu_inputpromo,
		"query_add_pembelianproduk" => "select b.idbarang as id, a.nama as text from jabatan_stok b left join m_barang a on b.idbarang=a.id where b.isdeleted=0 and b.idjabatan='$idjabatan'",
		// "query_add_penjualanproduk" => "SELECT a.id,CONCAT(a.nama,' Rp.',REPLACE(CONVERT(FORMAT(IFNULL(a.hargajual,0), 0) USING utf8 ),',','.')) AS text FROM jabatan_stok b left join m_barang a on b.idbarang=a.id WHERE a.isdeleted=0 and b.isdeleted=0 and b.idjabatan='$idjabatan'",
		"query_add_penjualanproduk" => "SELECT a.id,CONCAT(a.nama,' Rp.',REPLACE(CONVERT(FORMAT(IFNULL(a.hargajual,0), 0) USING utf8 ),',','.')) AS text FROM m_barang a WHERE a.isdeleted=0",
		//select a.temp_id as id, ifnull(CONCAT(a.date_check_in,' - ',b.nama),'') as toko from m_log a left join m_toko b on a.idtoko = b.id where a.date_check_in BETWEEN '2023-11-17' AND '2023-11-24' and a.isdeleted=0 and a.idsales_asdivisi='00c2bf04-9599-11ed-8537-6c2b59b01fbc' AND a.`status`='C' ORDER BY a.temp_id ASC;
		"query_add_produkkalbe" => "SELECT a.id,a.nama AS text FROM m_barang a WHERE a.isdeleted=0",
		"query_add_produkkompetitor" => "SELECT a.id,a.nama AS text FROM m_produkkompetitor a WHERE a.isdeleted=0",
		"query_jenisproduk" => "select a.id,a.nama as text from m_jenisproduk a where a.isdeleted=0",
		"query_kunjungan_lalu" => "select a.temp_id as id, ifnull(CONCAT(a.date_check_in,' - ',b.nama),'') as text from m_log a left join m_toko b on a.idtoko = b.id where a.date_check_in BETWEEN '$tglbackdate' and '$datenow' and a.isdeleted=0 and a.idsales_asdivisi='$idsales_asdivisi' and a.status='C' ",
		"query_add_inputstok" => "select b.idbarang as id, a.nama as text from jabatan_stok b left join m_barang a on b.idbarang=a.id where b.isdeleted=0 and b.idjabatan=8",
		"query_toko_checkin" => $query_toko_checkin,
		"query_remark" => "select a.id,a.nama as text from m_remark a where a.isdeleted=0",
		"query_remarkfoto" => "select a.id,a.nama as text from m_remarkfoto a where a.isdeleted=0",
		"ytaktifnoo" => $ytaktiveNoo,
		"ytbackdate" => $ytbackdate,
		"query_issue" => "select a.id,a.nama as text from m_issue a where a.isdeleted=0",
		"query_lokasi_display" => "select a.id,a.nama as text from m_lokasidisplay a where a.isdeleted=0",
		"query_brand_produk" => "select a.id,a.nama as text from m_brand a where a.isdeleted=0",
		"query_nama_promo" =>$query_nama_promo,
		"statusPromo" => $statusPromo,
		"query_ytmekanisme" => "select a.id,a.yt as text from m_yt a where a.hps=0",
		"query_keterangan" => "select a.id,a.nama as text from m_keterangan a where a.isdeleted=0",
		"query_kelompoknds" => "select a.id,a.nama as text from m_kelompoknds a where a.isdeleted=0",
		"query_jenisnds" => "select a.id,a.nama as text from m_jenisnds a where a.isdeleted=0",

	);


	return $hasil;
}
function checkTempIdLog($iduser)
{
	$CI = &get_instance();
	$CI->db->trans_start();

	$ins              = [];
	$dtuser           = $CI->db->query("select a.*,b.nama as jabatan from m_user a left join m_jabatan b on a.idjabatan=b.id where a.id='$iduser'")->row_array();
	$ins["nama"]      = $dtuser["namadepan"] . " " . $dtuser["namabelakang"];
	$ins["jabatan"]   = $dtuser["jabatan"];
	$idjabatan        = $dtuser["idjabatan"];
	$ins["idjabatan"] = $idjabatan;

	$datateam = getTeam($idjabatan, $iduser);
	$ins["idteamleader"] = $datateam["idteamleader"];
	$ins["teamleader"] = $datateam["teamleader"];
	$ins["idarea"] = $datateam["idarea"];
	$ins["area"] = $datateam["area"];
	$ins["areasalesmanager"] = $datateam["areasalesmanager"];
	$ins["idregional"] = $datateam["idregional"];
	$ins["regional"] = $datateam["regional"];
	$ins["regionalsalesmanager"] = $datateam["regionalsalesmanager"];

	 //get Team Level
	 $idjabatanteamlevel = $dtuser["idjabatanteamlevel"];
	 $datateamlevel = getTeamLevel($idjabatanteamlevel, $iduser);
	 $ins["idteamlevel1"]           = $datateamlevel["idteamlevel1"];
	 $ins["teamlevel1"]             = $datateamlevel["teamlevel1"];
	 $ins["teamlevel1manager"]      = $datateamlevel["teamlevel1manager"];
	 $ins["idteamlevel1manager"]    = $datateamlevel["idteamlevel1manager"];
	 $ins["idteamlevel2"]           = $datateamlevel["idteamlevel2"];
	 $ins["teamlevel2"]             = $datateamlevel["teamlevel2"];
	 $ins["teamlevel2manager"]      = $datateamlevel["teamlevel2manager"];
	 $ins["idteamlevel2manager"]    = $datateamlevel["idteamlevel2manager"];
	 $ins["idteamlevel3"]           = $datateamlevel["idteamlevel3"];
	 $ins["teamlevel3"]             = $datateamlevel["teamlevel3"];
	 $ins["teamlevel3manager"]      = $datateamlevel["teamlevel3manager"];
	 $ins["idteamlevel3manager"]    = $datateamlevel["idteamlevel3manager"];
	 $ins["idteamlevel4"]           = $datateamlevel["idteamlevel4"];
	 $ins["teamlevel4"]             = $datateamlevel["teamlevel4"];
	 $ins["teamlevel4manager"]      = $datateamlevel["teamlevel4manager"];
	 $ins["idteamlevel4manager"]    = $datateamlevel["idteamlevel4manager"];
	 $ins["idjabatanteamlevel"]     = $datateamlevel["idjabatanteamlevel"];
	 $ins["jabatanteamlevel"]       = $datateamlevel["jabatanteamlevel"];



	$hariini = date("Y-m-d");

	$lastdata = $CI->db->query("select * from m_log where idsales_asdivisi='$iduser' and (status='I' or status='O') and DATE(created)='$hariini' order by created desc limit 1");
	if ($lastdata->num_rows() == 0) {

		$temp_id = cek_id();

		$ins["idsales_asdivisi"]   = $iduser;
		$ins["iduseri"]            = $iduser;
		$ins["status"]             = "O";
		$ins["created"]            = date("Y-m-d H:i:s");
		$ins["isdeleted"]          = 0;
		$ins["temp_id"]            = $temp_id;
		$CI->db->set('id', 'UUID()', FALSE);
		$CI->db->insert("m_log", $ins);
	} else {
		$dt = $lastdata->row_array();
		$temp_id = $dt["temp_id"];

		$CI->db->where("temp_id", $temp_id);
		$CI->db->update("m_log", $ins);
	}
	$CI->db->trans_complete();
	return $temp_id;
}

function checkStatusLog($iduser)
{
	$CI = &get_instance();

	$hariini = date("Y-m-d");

	$lastdata = $CI->db->query("select * from m_log where idsales_asdivisi='$iduser' and (status='I' or status='O') and DATE(created)='$hariini' order by created desc limit 1");
	if ($lastdata->num_rows() == 0) {
		$temp_id = 0;
	} else {
		$dt = $lastdata->row_array();
		$temp_id = $dt["temp_id"];
	}

	return $temp_id;
}


function getValidToken($iduser, $tokenuser)
{
	$CI = &get_instance();
	$cek = $CI->db->query("select * from m_user where token='$tokenuser' and id='$iduser' and isdeleted=0");
	if ($cek->num_rows() == 1) {
		return TRUE;
	} else {
		return FALSE;
	}
}
function getKententuan($item)
{
	$CI = &get_instance();
	$dt = $CI->db->query("select $item as text from ketentuan where id=1")->row_array();
	return $dt["text"];
}

function getLimitStokSales($idsales_asdivisi)
{
	$CI = &get_instance();
	$cek1 = $CI->db->query("select ifnull(limitmaxstok,0) as limitmaxstok from m_user where id='$idsales_asdivisi'")->row_array();
	$limit = $cek1["limitmaxstok"];
	if ($limit == 0) {
		$dt = $CI->db->query("select limitnominalstok  from ketentuan where id=1")->row_array();
		$limit = $dt["limitnominalstok"];
	}

	return $limit;
}
function jmlNominalStokPerSPG($iddivisi)
{
	$CI = &get_instance();
	$bulan = date("m");
	$tahun = date("Y");

	$jmlstok = $CI->db->query("select ifnull(sum(grandtotal),0) as total from stok_bulanan where iddivisi='$iddivisi' and bulan='$bulan' and tahun='$tahun'")->row_array();
	// echo $CI->db->last_query();
	return $jmlstok["total"];
}
function enableinput($idjabatan)
{

	if ($idjabatan == 5) {
		$input = "bysales";
	} else {
		$input = "allsales";
	}

	return $input;
}
function guidv4($data)
{
	assert(strlen($data) == 16);

	$data[6] = chr(ord($data[6]) & 0x0f | 0x40); // set version to 0100
	$data[8] = chr(ord($data[8]) & 0x3f | 0x80); // set bits 6-7 to 10

	return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

function getTeamLeader($iduser)
{
	$CI = &get_instance();
	$idteamleader = "";
	$teamleader   = "";

	$tl = $CI->db->query("select b.idteamleader,concat(c.namadepan,' ',c.namabelakang) as teamleader from 
						m_teamleaderdet a 
						left join m_teamleader b on a.temp_id=b.temp_id
						left join m_user c on b.idteamleader=c.id
						where a.idsales='$iduser' and a.isdeleted=0 and b.isdeleted=0");
	// echo $CI->db->last_query();
	if ($tl->num_rows() == 1) {
		$tl_d = $tl->row_array();
		$idteamleader = $tl_d["idteamleader"];
		$teamleader   = $tl_d["teamleader"];
	}
	$hasil = array("idteamleader" => $idteamleader, "teamleader" => $teamleader);
	// print_r($hasil);

	return $hasil;
}

function getAreaData($idteamleader)
{
	$CI = &get_instance();
	$idarea = "";
	$area = "";
	$idareasalesmanager   = "";
	$areasalesmanager   = "";


	$tl = $CI->db->query("select b.id as idarea,b.nama as area, b.idareasalesmanager,concat(c.namadepan,' ',c.namabelakang) as areasalesmanager from 
						m_areateamdet a 
						left join m_area b on a.temp_id=b.temp_id
						left join m_user c on b.idareasalesmanager=c.id
						where a.idteamleader='$idteamleader' and a.isdeleted=0 and b.isdeleted=0");

	if ($tl->num_rows() == 1) {
		$tl_d = $tl->row_array();
		$idarea = $tl_d["idarea"];
		$area = $tl_d["area"];
		$idareasalesmanager   = $tl_d["idareasalesmanager"];
		$areasalesmanager     = $tl_d["areasalesmanager"];

		//cek wilayahkabupaten mana saja. 

	}

	return array("idarea" => $idarea, "area" => $area, "idareasalesmanager" => $idareasalesmanager, "areasalesmanager" => $areasalesmanager);
}
function getRegional($idarea)
{
	$CI = &get_instance();
	$idregional = "";
	$regional = "";
	$regionalsalesmanager   = "";

	$tl = $CI->db->query("select b.id as idregional,b.nama as regional, b.idregionalsalesmanager,concat(c.namadepan,' ',c.namabelakang) as regionalsalesmanager from 
						m_regionaldet a 
						left join m_regional b on a.temp_id=b.temp_id
						left join m_user c on b.idregionalsalesmanager=c.id
						where a.idarea='$idarea' and a.isdeleted=0 and b.isdeleted=0");

	// echo $CI->db->last_query();			 
	if ($tl->num_rows() == 1) {
		$tl_d = $tl->row_array();
		$idregional = $tl_d["idregional"];
		$regional = $tl_d["regional"];
		$regionalsalesmanager   = $tl_d["regionalsalesmanager"];
	}

	return array("idregional" => $idregional, "regional" => $regional, "regionalsalesmanager" => $regionalsalesmanager);
}

function getIdLevelUser($iduser)
{
	$CI = &get_instance();
	$dt = $CI->db->query("select idlevel from m_user where id='$iduser'")->row_array();

	return $dt["idlevel"];
}

function getIdDivisiKantorPusat()
{
	$CI = &get_instance();
	$cek = $CI->db->query("select id from divisi where askantorpusat='Y' and name='KANTOR PUSAT'")->row_array();
	return $cek["id"];
}
function getPanelColorTheme()
{
	return PANEL_COLORTHEME;
}

function getKasOutlet($iddivisi)
{
	$CI = &get_instance();
	$Sukses = "Y";
	$Pesan = "";
	$idakunkas = "";
	$div = $CI->db->query("select * from divisi where id='$iddivisi'")->row_array();
	$name = $div["name"];
	$namaakun = "KAS " . $name;

	$cekakun = $CI->db->query("select * from m_akun where akun='$namaakun' and isdeleted=0");
	if ($cekakun->num_rows() == 0) {
		$Sukses = "T";
		$Pesan = "Akun Buku Besar $namaakun belum ada, silakan Konfirmasi Kantor Pusat";
	} else {
		$ad = $cekakun->row_array();
		$idakunkas = $ad["id"];
	}

	$hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "idakunkas" => $idakunkas);
	return $hasil;
}

function getSetoranOutlet($iddivisi)
{
	$CI = &get_instance();
	$Sukses = "Y";
	$Pesan = "";
	$idakunsetoran = "";
	$div = $CI->db->query("select * from divisi where id='$iddivisi'")->row_array();
	$name = $div["name"];
	$namaakun = "SETORAN KEUNTUNGAN " . $name;

	$cekakun = $CI->db->query("select * from m_akun where akun='$namaakun' and isdeleted=0");
	if ($cekakun->num_rows() == 0) {
		$Sukses = "T";
		$Pesan = "Akun Buku Besar $namaakun belum ada, silakan Konfirmasi Kantor Pusat";
	} else {
		$ad = $cekakun->row_array();
		$idakunsetoran = $ad["id"];
	}

	$hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "idakunsetoran" => $idakunsetoran);
	return $hasil;
}

function getIdKantorPusat()
{
	$CI = &get_instance();
	$cek = $CI->db->query("select id from divisi where idjenis=1 and isdeleted=0")->row_array();
	return $cek["id"];
}

function getIdTypeHarga($namaharga)
{
	$CI = &get_instance();
	$data = $CI->db->query("select id from m_typeharga where type='$namaharga'");
	if ($data->num_rows() == 0) {
		$idtypeharga = "";
	} else {
		$dt = $data->row_array();
		$idtypeharga = $dt["id"];
	}

	return $idtypeharga;
}

function convertToKg($idsatuan, $qty)
{
	$CI = &get_instance();
	$idsatuankg = getIdSatuan("KG");
	$data = $CI->db->query("select rasio from m_rasiosatuan where idsatuanacuan='$idsatuan' and idsatuanconvert='$idsatuankg' and isdeleted=0");
	if ($data->num_rows() == 0) {
		$rasio = 0;
	} else {
		$dt = $data->row_array();
		$rasio = $dt["rasio"];
	}

	$jumlah = $qty * $rasio;
	return $jumlah;
}

function getIdSatuan($satuan)
{
	$CI = &get_instance();
	$data = $CI->db->query("select id from m_satuanbarang where satuan='$satuan'")->row_array();
	return $data["id"];
}

function getSatuanBarang($idbarang)
{
	$CI = &get_instance();
	$data = $CI->db->query("select idsatuan from m_barang where id='$idbarang'")->row_array();
	return $data["idsatuan"];
}

function getKirimOutlet($temp_idproduksi)
{
	$CI = &get_instance();
	$CI->db->select("a.*,concat(b.kode,' # ',b.nama) as namabarang,ifnull(e.harga,'0') as hargabeli,
	c.satuan,h.status,d.nama as kolam,h.tglinvoice,h.nobukti,e.name as outlet");
	$CI->db->from("t_kirimoutletdet a");
	$CI->db->join("m_barang b", "a.idbarang=b.id", "left");
	$CI->db->join("t_kirimoutlet h", "a.temp_id=h.temp_id", "left");
	$CI->db->join("m_satuanbarang c", "b.idsatuan=c.id", "left");
	$CI->db->join("m_kolam d", "a.idkolam=d.id", "left");
	$CI->db->join("divisi e", "h.idoutlet=e.id", "left");

	$CI->db->join("(select a.*,concat(b.kode,' - ',b.nama) as namanya from
	 hargabelibarang a
	 left join m_suplier b on a.idsuplier=b.id
	 where a.ypakai='Y' ) 
	 e", "e.idbarang=a.idbarang ", "left");
	$kondisi = ["h.temp_idproduksi" => $temp_idproduksi, "a.isdeleted" => "0"];
	$CI->db->where($kondisi);
	$CI->db->where("h.status='I' or h.status='C'");
	$CI->db->order_by("a.created", "asc");

	return $CI->db->get()->result_array();
}

function getJualKonsumen($temp_idproduksi)
{
	$CI = &get_instance();

	$CI->db->select("a.*,concat(b.kode,' # ',b.nama) as namabarang,ifnull(e.harga,'0') as hargabeli,
                     c.satuan,h.status,d.nama as kolam,h.tglinvoice,h.nobukti,e.namalengkap as pelanggan");
	$CI->db->from("t_jualkonsumendet a");
	$CI->db->join("m_barang b", "a.idbarang=b.id", "left");
	$CI->db->join("t_jualkonsumen h", "a.temp_id=h.temp_id", "left");
	$CI->db->join("m_satuanbarang c", "b.idsatuan=c.id", "left");
	$CI->db->join("m_kolam d", "a.idkolam=d.id", "left");
	$CI->db->join("m_pelanggan e", "h.idpelangganjual=e.id", "left");

	$CI->db->join("(select a.*,concat(b.kode,' - ',b.nama) as namanya from
                      hargabelibarang a
                      left join m_suplier b on a.idsuplier=b.id
                      where a.ypakai='Y' ) 
                      e", "e.idbarang=a.idbarang ", "left");
	$kondisi = ["h.temp_idproduksi" => $temp_idproduksi, "a.isdeleted" => "0"];
	$CI->db->where($kondisi);
	$CI->db->where("h.status='I' or h.status='C'");
	$CI->db->order_by("a.created", "asc");

	return $CI->db->get()->result_array();
}

function getDataPakan($temp_idproduksi)
{
	$CI = &get_instance();

	$data = $CI->db->query("select a.*,b.nama as barang,c.satuan,d.tglinvoice,d.nobukti from t_ambilpakandet a 
	                        left join m_barang b 
							on a.idbarang=b.id
							left join m_satuanbarang c
							on a.idsatuan = c.id 
							left join t_ambilpakan d 
							on a.temp_id=d.temp_id 

							where d.temp_idproduksi=$temp_idproduksi 
							and d.status <> 'O' 
							and d.isdeleted = 0 
							and a.isdeleted = 0
							and a.status = 'C'

							order by a.created asc
							")->result_array();
	// echo $CI->db->last_query();
	return $data;
}

function hitungPakan($temp_idproduksi)
{
	$CI = &get_instance();

	$data = $CI->db->query("select sum(ifnull(a.total,0)) as total from t_ambilpakandet a 
	                        left join m_barang b 
							on a.idbarang=b.id
							left join m_satuanbarang c
							on a.idsatuan = c.id 
							left join t_ambilpakan d 
							on a.temp_id=d.temp_id 

							where d.temp_idproduksi=$temp_idproduksi 
							and d.status <> 'O' 
							and d.isdeleted = 0 
							and a.isdeleted = 0
							and a.status = 'C'
							group by d.temp_idproduksi

							
							")->row_array();
	// echo $CI->db->last_query();
	return $data["total"];
}

function hitungKirimKonsumen($temp_idproduksi)
{
	$CI = &get_instance();

	$CI->db->select("sum(ifnull(a.totalhargapanen,0)) as totalkirim, sum(ifnull(a.totalhargajual,0)) as totaljual");
	$CI->db->from("t_jualkonsumendet a");
	$CI->db->join("m_barang b", "a.idbarang=b.id", "left");
	$CI->db->join("t_jualkonsumen h", "a.temp_id=h.temp_id", "left");
	$CI->db->join("m_satuanbarang c", "b.idsatuan=c.id", "left");
	$CI->db->join("m_kolam d", "a.idkolam=d.id", "left");
	$CI->db->join("m_pelanggan e", "h.idpelangganjual=e.id", "left");

	$CI->db->join("(select a.*,concat(b.kode,' - ',b.nama) as namanya from
                      hargabelibarang a
                      left join m_suplier b on a.idsuplier=b.id
                      where a.ypakai='Y' ) 
                      e", "e.idbarang=a.idbarang ", "left");
	$kondisi = ["h.temp_idproduksi" => $temp_idproduksi, "a.isdeleted" => "0"];
	$CI->db->where($kondisi);
	$CI->db->where("h.status='I' or h.status='C'");
	$CI->db->group_by("h.temp_idproduksi");
	return $CI->db->get()->row_array();
}
function hitungkirimOutlet($temp_idproduksi)
{
	$CI = &get_instance();

	$CI->db->select("sum(ifnull(a.totalhargapanen,0)) as totalkirim, sum(ifnull(a.totalhargajual,0)) as totaljual");
	$CI->db->from("t_kirimoutletdet a");
	$CI->db->join("m_barang b", "a.idbarang=b.id", "left");
	$CI->db->join("t_kirimoutlet h", "a.temp_id=h.temp_id", "left");
	$CI->db->join("m_satuanbarang c", "b.idsatuan=c.id", "left");
	$CI->db->join("m_kolam d", "a.idkolam=d.id", "left");
	// $CI->db->join("m_pelanggan e","h.idpelangganjual=e.id","left");

	$CI->db->join("(select a.*,concat(b.kode,' - ',b.nama) as namanya from
                      hargabelibarang a
                      left join m_suplier b on a.idsuplier=b.id
                      where a.ypakai='Y' ) 
                      e", "e.idbarang=a.idbarang ", "left");
	$kondisi = ["h.temp_idproduksi" => $temp_idproduksi, "a.isdeleted" => "0"];
	$CI->db->where($kondisi);
	$CI->db->where("h.status='I' or h.status='C'");
	$CI->db->group_by("h.temp_idproduksi");
	return $CI->db->get()->row_array();
}

function hitungBibit($temp_idproduksi)
{
	$CI = &get_instance();

	$data = $CI->db->query("select sum(ifnull(a.total,0)) as total from t_ambilbibitdet a 
	                        left join m_barang b 
							on a.idbarang=b.id
							left join m_satuanbarang c
							on a.idsatuan = c.id 
							left join t_ambilbibit d 
							on a.temp_id=d.temp_id 

							where d.temp_idproduksi=$temp_idproduksi 
							and d.status <> 'O' 
							and d.isdeleted = 0 
							and a.isdeleted = 0
							and a.status = 'C'

							group by d.temp_idproduksi

							")->row_array();
	// echo $CI->db->last_query();
	return $data["total"];
}

function getDataBibit($temp_idproduksi)
{
	$CI = &get_instance();

	$data = $CI->db->query("select a.*,b.nama as barang,c.satuan,d.tglinvoice,d.nobukti from t_ambilbibitdet a 
	                        left join m_barang b 
							on a.idbarang=b.id
							left join m_satuanbarang c
							on a.idsatuan = c.id 
							left join t_ambilbibit d 
							on a.temp_id=d.temp_id 

							where d.temp_idproduksi=$temp_idproduksi 
							and d.status <> 'O' 
							and d.isdeleted = 0 
							and a.isdeleted = 0
							and a.status = 'C'

							order by a.created asc
							")->result_array();
	// echo $CI->db->last_query();
	return $data;
}

function getHargaPerPCS($data)
{

	$jenis               = $data["jenis"];
	$qtyakhirbfr         = $data["qtyakhirbfr"];
	$qtyinput            = $data["qtyinput"];
	$nilaiakhirbfr       = $data["nilaiakhirbfr"];
	$total               = $data["total"];
	$perpcs_harga        = $data["perpcs_harga"];
	$hargaperpcsbefore   = $data["hargaperpcsbefore"];
	$idbarang            = $data["idbarang"];
	$iddivisi            = $data["iddivisi"];

	// echo "qtyakhirbefore = $qtyakhirbfr <br>";

	// print_r($data);

	$nilaiafter          = $nilaiakhirbfr + $total;
	$qtyafter            = $qtyakhirbfr + $qtyinput;

	if ($jenis == "beli") {

		$bagiafter  = (floatval($qtyakhirbfr) + floatval($qtyinput));
		if ($bagiafter == 0) {
			$hargaperpcsafter  = 0;
			$qtyakhirafter     = $qtyinput + $qtyakhirbfr;
			$nilaiakhirafter   = round($hargaperpcsafter * $qtyakhirafter, 2);
		} else {
			$hargaperpcsafter  = ($nilaiafter) / ($qtyafter); //$total/$bagi;
			$qtyakhirafter     = $qtyafter; //$qtyinput+$qtyakhirbfr;
			$nilaiakhirafter   = round($hargaperpcsafter * $qtyakhirafter, 2);
		}

		if ($hargaperpcsafter == 0) {
			$hargaperpcsafter = $perpcs_harga;
		}

		if ($hargaperpcsbefore == 0) {
			$hargaperpcsafter = $perpcs_harga;
		}

		if ($qtyakhirafter == 0) {
			$hargaperpcsafter = 0;
		}
	} elseif ($jenis == "returbeli") {
		//start update 
		$totalafter = (floatval($nilaiakhirbfr) - floatval($total));
		$bagi  = (floatval($qtyakhirbfr) - floatval($qtyinput));
		$totalafter = (floatval($nilaiakhirbfr) - floatval($total));
		$qtyafter  = (floatval($qtyakhirbfr) - floatval($qtyinput));

		if ($totalafter == 0) {
			$hargaperpcsafter  = 0;
			$qtyakhirafter     = 0; //$qtyakhirbfr-$qtyinput;
			$nilaiakhirafter   = 0; //$hargaperpcsafter * $qtyakhirafter;
		} else {
			if ($bagi == 0) {
				$hargaperpcsafter  = 0;
				$qtyakhirafter     = $bagi; //$qtyakhirbfr-$qtyinput;
				$nilaiakhirafter   = $totalafter; // $nilaiakhirbfr - ($hargaperpcsafter * $qtyakhirafter);
			} else {
				$hargaperpcsafter  = $totalafter / $bagi;
				$qtyakhirafter     = $bagi; //$qtyakhirbfr-$qtyinput;
				$nilaiakhirafter   = $hargaperpcsafter * $qtyakhirafter;
			}
		}
	} elseif ($jenis == "returjual") {

		$pembagi = $qtyakhirbfr + $qtyinput;
		if ($nilaiakhirbfr == 0.00 && $total == 0 || ($pembagi == 0)) {
			$hargaperpcsafter  = getHargaPerPcsJualKhususJual($idbarang, $iddivisi); // ($nilaiakhirbfr+$total)/($qtyakhirbfr+$qtyinput);
		} else {
			$hargaperpcsafter  = ($nilaiakhirbfr + $total) / ($qtyakhirbfr + $qtyinput);
		}
		$qtyakhirafter     = $qtyakhirbfr + $qtyinput;
		$nilaiakhirafter   = $hargaperpcsafter * $qtyakhirafter;

		if ($qtyakhirafter == 0) {
			$nilaiakhirafter = $nilaiakhirbfr + $total;
		}
	} else {

		$nilaiakhirafter = $nilaiakhirbfr - $total;
		$qtyakhirafter   = $qtyakhirbfr - $qtyinput;
		if ($qtyakhirafter > 0) {
			$hargaperpcsafter = $nilaiakhirafter / $qtyakhirafter;
		} else {
			$hargaperpcsafter = $hargaperpcsbefore;
		}
	}

	$hasil = array(
		"total" => $total,
		"qtyakhirafter" => $qtyakhirafter,
		"nilaiakhirafter" => $nilaiakhirafter,
		"hargaperpcsafter" => $hargaperpcsafter
	);
	return $hasil;
}

function devAlign($id)
{
	$CI = &get_instance();
	$data = $CI->db->query("select kode from dev_align where id=$id")->row_array();
	return !empty($data) ? $data["kode"] : "";
}

function kalkulasiPekerjaanSatuan($tabel, $tabelparent, $nm_link, $valuesession, $adaidpekerjaan = NULL, $idpekerjaan = NULL)
{

	$CI     = &get_instance();

	if ($adaidpekerjaan == "ada") {
		$valuesession = $idpekerjaan;
	}

	$tot1    = $CI->db->query("select sum(a.jumlah) as jumlah from $tabel a 
	                         left join m_barang b on a.idbarang=b.id 
							 left join m_kelompokbarang c on b.idkelompokbarang=c.id
							 where c.nama='MATERIAL'
	                         and a.$nm_link='$valuesession' and a.isdeleted=0")->row_array();
	$tot2    = $CI->db->query("select sum(a.jumlah) as jumlah from $tabel a 
	                         left join m_barang b on a.idbarang=b.id 
							 left join m_kelompokbarang c on b.idkelompokbarang=c.id
							 where c.nama='UPAH'
	                         and a.$nm_link='$valuesession' and a.isdeleted=0")->row_array();

	$material = $tot1["jumlah"];
	$upah = $tot2["jumlah"];
	$jumlah = $material + $upah;

	$laba_sepuluh_persen = $jumlah * 0.1;
	$hargajual = $jumlah + $laba_sepuluh_persen;
	$hargabulat = pembulatanRatusan($hargajual);
	$up["material"] = $material;
	$up["upah"] = $upah;
	$up["jumlah"] = $jumlah;
	$up["laba_sepuluh_persen"] = $laba_sepuluh_persen;
	$up["hargajual"] = $hargajual;
	$up["hargabulat"] = $hargabulat;

	$CI->db->where("id", $valuesession);
	$CI->db->update("$tabelparent", $up);

	return true;
}
function pembulatanRatusan($number)
{
	$bulat = intval($number);
	$pj = strlen($bulat);
	//   echo $pj;
	if ($pj == 5) {
		$pembagi = 100;
	} elseif ($pj == 6) {
		$pembagi = 100;
	} elseif ($pj == 7) {
		$pembagi = 100;
	} else {
		$pembagi = 1;
	}
	$angka = floor($number / $pembagi) * $pembagi;

	return $angka;
}

function showMasterData($temp_id_tabel, $temp_id_tabelparent, $jmlkolom, $jmlbaris)
{
	$CI = &get_instance();
	//tampilkan filter
	//tampilkan data 
	//buat onchange sekalian bisa g?


}

function getQueryAnggaran($level, $idparent)
{
	$CI = &get_instance();
	$dt = $CI->db->query("select * from m_belanja where id=$idparent")->row_array();
	if ($level == "3") {
		$kondisi = array("level" => 3, "lev1" => $dt["lev1"], "lev2" => $dt["lev2"]);
	} elseif ($level == "4") {
		$kondisi = array("level" => 4, "lev1" => $dt["lev1"], "lev2" => $dt["lev2"], "lev3" => $dt["lev3"]);
	} elseif ($level == "5") {
		$kondisi = array("level" => 5, "lev1" => $dt["lev1"], "lev2" => $dt["lev2"], "lev3" => $dt["lev3"], "lev4" => $dt["lev4"]);
	} elseif ($level == "6") {
		$kondisi = array("level" => 6, "lev1" => $dt["lev1"], "lev2" => $dt["lev2"], "lev3" => $dt["lev3"], "lev4" => $dt["lev4"], "lev5" => $dt["lev5"]);
	}

	$CI->db->select("id,concat(kode,' - ',nama) as nama");
	$CI->db->from("m_belanja");
	$CI->db->where($kondisi);
	$CI->db->get()->result_array();

	return $CI->db->last_query();
}






function cekTrueBB($data)
{
	// 1617($data);
	$CI = &get_instance();
	$CI->db->where($data);
	$cek = $CI->db->get("det_bukubesar");

	if ($cek->num_rows() == 1) {
		$hasil = "Betul";
	} elseif ($cek->num_rows() >= 1) {
		$hasil = "Salah - Kelebihan";
	} elseif ($cek->num_rows() == 0) {
		$hasil = "Salah - Tidak Masuk";
	}

	return $hasil;
}

function getContent($content)
{
	$base_url_assets = getAssetFolder();

	$vars = array(
		"ASSET_FOLDER"      => $base_url_assets,
		"7SMARTS"           => "script",
		"NOTELPHEADER"      => "ININOTELP",
		"EMAILHEADER"       => "EMAILHEADER",
		"TWITTER"       => "TWITTER",
		"FACEBOOK"       => "FACEBOOK",
		"GOOGLEPLUS"       => "GOOGLEPLUS",
		"YOUTUBE"       => "YOUTUBE",
		"RSS"       => "RSS",

	);
	//  mencari di file
	if (isset($vars)) {
		foreach ($vars as $k => $v) {
			$content = str_replace('#' . strtoupper($k), $v, $content);
		}
	}

	return $content;
}

function getKetentuanInput()
{

	// //echo logTime("Start Ketentuan Input");
	$CI = &get_instance();
	$idaplikasi = getIdAplikasi();
	$dt = $CI->db->query("select ifnull(service_charge,0) as service_charge,
								adapotongan,
								adaongkir,
								adaservice_charge,
								jasamami,
								jasakary,
								ytthermal,
								tahuntutup,
								bulantutup,
								ytgunakantutup,
								ytmultisatuan,
								ytjasa,
								ytpaket,
								ytongkospotong,
								ytplat,
								yttypemotor,
								yttampilnama,
								ythandphone,
								ytinputjenispelanggan,
								ytmekanik

								from identitas where idaplikasi='$idaplikasi'")->row_array();
	return $dt;
}

function updatePelanggan($data)
{
	$CI = &get_instance();
	$nik = $data["nik"];
	$cek = $CI->db->query("select id,nik from m_pelanggan where nik='$nik'");
	if ($cek->num_rows() == 0) {
		$yy = $CI->db->query("select count(*)+1 as nextId from m_pelanggan")->row_array();
		$idpelanggan = $yy["nextId"];
		$new["id"] = $idpelanggan;
		$new["nik"] = $data["nik"];
		if (COMPANY_ID == "PUTRA CITRA UTAMA") {
			$new["nama"] = $data["nama"];
		} else {
			$new["namalengkap"] = $data["namalengkap"];
		}

		$new["notelp"] = $data["notelp"];
		$new["notelplainnya"] = $data["notelplainnya"];
		$new["domisili"] = $data["domisili"];
		$new["idkelurahan"] = $data["idkelurahan"];
		$new["idkecamatan"] = $data["idkecamatan"];
		$new["fotoktp"] = $data["fotoktp"];
		$new["fotodomisili"] = $data["fotodomisili"];
		$new["firstorder"] = date("Y-m-d H:i:s");
		$new["isdeleted"] = 0;

		$CI->db->insert("m_pelanggan", $new);
	} else {

		$x = $cek->row_array();
		$idpelanggan = $x["id"];
		$update["lastorder"] = date("Y-m-d H:i:s");
		$update["notelp"] = $data["notelp"];
		$update["notelplainnya"] = $data["notelplainnya"];
		$update["domisili"] = $data["domisili"];
		$update["idkelurahan"] = $data["idkelurahan"];
		$update["idkecamatan"] = $data["idkecamatan"];
		$update["fotodomisili"] = $data["fotodomisili"];

		$CI->db->where("id", $idpelanggan);
		$CI->db->update("m_pelanggan", $update);
	}
	/*
	//jika pelanggan baru -> input di pelanggan 
           //Pelanggan = NIK,Nama Lengkap, No Telp, Domisili,Status Domisili
           updatePelanggan($data);
           //kemudian input di log_pelanggan 

	*/
}
function getHargaJualBarang($idbarang, $idkategori)
{
	$CI = &get_instance();
	$tabel = getTabelFromKategori($idkategori);

	if ($tabel == "m_barang") {
		$cek = $CI->db->query("select id from m_typeharga where jenis='utama'")->row_array();
		$idtypeharga = $cek["id"];
		$h = $CI->db->query("select harga as hjual from hargajualbarang where idtypeharga='$idtypeharga' and idbarang='$idbarang'");
		if ($h->num_rows() > 0) {
			$dd = $h->row_array();
			$hjual = $dd["hjual"];
		} else {
			$hjual = "Belum Disetting Harga Jual Umum";
		}
	} else {
		$h = $CI->db->query("select hjual from $tabel where id='$idbarang'")->row_array();
		$hjual = $h["hjual"];
	}

	$hjual = convMoneyCustom($hjual, 0);

	return $hjual;
}
function tutupbuku($bulan, $tahun, $iddivisi)
{

	$CI = &get_instance();
	$CI->db->trans_begin();

	// echo "ini bulan $bulan dan tahun $tahun";

	tutubukustok($bulan, $tahun, $iddivisi);
	tutupbukuBB($bulan, $tahun, $iddivisi);
	// tutupBukuBarangBon($bulan, $tahun,$iddivisi);

	// tutupBukuJasa($bulan, $tahun,$iddivisi);

	// tutupBukuJasaOrang($bulan, $tahun,$iddivisi);
	// tutupBukuFeeTeam($bulan, $tahun,$iddivisi);

	// tutupBukuPaket($bulan, $tahun,$iddivisi);



	//insert di tabel tutupbuku
	$CI = &get_instance();
	// $insert = array("bulan"=>$bulan,"tahun"=>$tahun,"useri"=>$CI->session->userdata("username"),"created"=>date("Y-m-d H:i:s"));
	// $CI->db->insert("tutupbuku",$insert);
	$CI->db->trans_commit();
}

function tutupbukuBB($bulan, $tahun, $iddivisi)
{
	$CI = &get_instance();

	$Sukses = "Y";
	$Pesan = "Berhasil";

	$bb = $CI->db->query("select id from m_akun where isdeleted=0 ")->result_array();
	//hitung dulu laba rugi di bulan ini

	$tahunlalu = $tahun;

	if ($bulan == "1") {
		$tahunlalu = $tahun - 1;
		$bulanlalu = "12";
	} else {
		$bulanlalu = $bulan - 1;
	}

	// $alldivisi = $CI->db->query("select * from divisi where isdeleted=0")->result_array();
	// foreach ($alldivisi as $ad) {
	//     $iddivisi = $ad["id"];

	foreach ($bb as $b) {
		$idakun = $b["id"];
		kalkulasiBBBulanan($idakun, $bulan, $tahun, $iddivisi);
	}

	$labarugibulanini = hitungLabaRugiBulanSebelumnya($bulanlalu, $tahunlalu, $iddivisi);
	$xy = $CI->db->query("select id from m_akun where bulantutupbuku='$bulanlalu' and isdeleted=0");

	// di periode bulan berikutnya
	// masuk di saldo awal laba rugi januari
	// saldo awal dan saldo akhir
	// cari idakun labarugi bulan sebelumnya



	// echo $CI->db->last_query();
	if ($xy->num_rows() > 0) {
		//   echo "masuk sini ";
		$dy = $xy->row_array();
		$idakunlr_bulanlalu = $dy["id"];
		$iddivisi = $CI->session->userdata("iddivisi");

		$alldata = [
			"idakun" => $idakunlr_bulanlalu,
			"iddivisi" => $iddivisi,
			"bulan" => $bulan,
			"tahun" => $tahun,
			"s_awal" => $labarugibulanini,
			"debet" => 0,
			"kredit" => 0,
			"s_akhir" => $labarugibulanini,
		];

		// print_r($alldata);

		$cek = [
			"idakun" => $idakunlr_bulanlalu,
			"iddivisi" => $iddivisi,
			"bulan" => $bulan,
			"tahun" => $tahun,
		];

		$ada = $CI->db->get_where("bb_bulanan", $cek);

		if ($ada->num_rows() == 0) {
			$alldata["created"] = date("Y-m-d H:i:s");
			$CI->db->set('id', 'UUID()', false);
			$CI->db->insert("bb_bulanan", $alldata);
		} else {
			$x = $ada->row_array();
			$id = $x["id"];

			$alldata["modified"] = date("Y-m-d H:i:s");
			$CI->db->where("id", $id);
			$CI->db->update("bb_bulanan", $alldata);
		}

		// echo $CI->db->last_query();

	} else {
		$Sukses = "T";
		$Pesan = "Gagal Akun Laba Rugi belum ada";
	}
}

function tutubukustok($bulan, $tahun, $iddivisi)
{
	$CI = &get_instance();
	$CI->db->trans_begin();

	// $iddivisi = $CI->session->userdata("iddivisi");
	// $alldivisi = $CI->db->query("select * from divisi where isdeleted=0")->result_array();
	// foreach ($alldivisi as $ad) {
	//     $iddivisi = $ad["id"];

	$allstok = $CI->db->query("select * from m_barang where isdeleted=0")->result_array();
	foreach ($allstok as $a) {
		$idbarang = $a["id"];
		updateStokBulanan($idbarang, $iddivisi, $bulan, $tahun);
	}
	// }



	$CI->db->trans_commit();
}

function tutupBukuBarangBon($bulan = null, $tahun = null, $iddivisi = null)
{
	//    echo "tutupbukustok <br>";
	$CI = &get_instance();
	$CI->db->trans_begin();

	// $alldivisi = $CI->db->query("select * from divisi where isdeleted=0")->result_array();
	// foreach ($alldivisi as $ad) {
	//     $iddivisi = $ad["id"];
	$allstok = $CI->db->query("select * from m_itemkitchen where isdeleted=0")->result_array();

	foreach ($allstok as $a) {
		$idbarang = $a["id"];
		updateBarangBonBulanan($idbarang, $iddivisi, $bulan, $tahun);
	}
	// }


	//    echo "finish";
	$CI->db->trans_commit();
}

function tutupBukuJasa($bulan = null, $tahun = null, $iddivisi = null)
{
	//    echo "tutupbukustok <br>";
	$CI = &get_instance();
	$CI->db->trans_begin();

	// $alldivisi = $CI->db->query("select * from divisi where isdeleted=0")->result_array();
	// foreach ($alldivisi as $ad) {
	//     $iddivisi = $ad["id"];
	$allstok = $CI->db->query("select * from m_rooms where isdeleted=0")->result_array();

	foreach ($allstok as $a) {
		$idbarang = $a["id"];
		updateJasaBulanan($idbarang, $iddivisi, $bulan, $tahun);
	}
	// }


	//    echo "finish";
	$CI->db->trans_commit();
}

function tutupBukuJasaOrang($bulan = null, $tahun = null, $iddivisi = null)
{
	//    echo "tutupbukustok <br>";
	$CI = &get_instance();
	$CI->db->trans_begin();

	// $alldivisi = $CI->db->query("select * from divisi where isdeleted=0")->result_array();
	// foreach ($alldivisi as $ad) {
	//     $iddivisi = $ad["id"];
	$allstok = $CI->db->query("select * from m_guideservice where isdeleted=0")->result_array();

	foreach ($allstok as $a) {
		$idbarang = $a["id"];
		updateJasaOrangBulanan($idbarang, $iddivisi, $bulan, $tahun);
	}
	// }


	//    echo "finish";
	$CI->db->trans_commit();
}

function tutupBukuFeeTeam($bulan = null, $tahun = null, $iddivisi = null)
{
	//    echo "tutupbukustok <br>";
	$CI = &get_instance();
	$CI->db->trans_begin();

	// $alldivisi = $CI->db->query("select * from divisi where isdeleted=0")->result_array();
	// foreach ($alldivisi as $ad) {
	//     $iddivisi = $ad["id"];
	$allstok = $CI->db->query("select * from m_team where isdeleted=0")->result_array();

	foreach ($allstok as $a) {
		$idteam = $a["id"];
		updateTeamBulanan($idteam, $iddivisi, $bulan, $tahun);
	}
	// }


	//    echo "finish";
	$CI->db->trans_commit();
}

function tutupBukuPaket($bulan = null, $tahun = null, $iddivisi = null)
{
	//    echo "tutupbukustok <br>";
	$CI = &get_instance();
	$CI->db->trans_begin();

	// $alldivisi = $CI->db->query("select * from divisi where isdeleted=0")->result_array();
	// foreach ($alldivisi as $ad) {
	//     $iddivisi = $ad["id"];
	$allstok = $CI->db->query("select * from t_paket where isdeleted=0")->result_array();

	foreach ($allstok as $a) {
		$idbarang = $a["id"];
		updatePaketBulanan($idbarang, $iddivisi, $bulan, $tahun);
	}
	// }


	//    echo "finish";
	$CI->db->trans_commit();
}

function getSaldo($idakun, $iddivisi, $bl, $th)
{
	$CI    = &get_instance();

	$cek = [
		"idakun"   => $idakun,
		"iddivisi" => $iddivisi,
		"bulan"    => $bl,
		"tahun"    => $th
	];

	$ada = $CI->db->get_where("bb_bulanan", $cek)->row_array();

	return !empty($ada) ? $ada : 0;
}

function postStatus($tabel, $temp_id, $kolomstatus, $status)
{
	$CI = &get_instance();
	$CI->db->query("update $tabel set $kolomstatus='$status' where temp_id=$temp_id");
	return true;
}

function kalkulasiBBBulanan($idakun, $bulan, $tahun, $iddivisi)
{
	$CI    = &get_instance();

	$akun              = getnoakunkomplit($idakun);
	$ap                = $akun["ap"];
	$namaakun          = $akun["akunkomplit"];
	// echo "bulan $bulan, tahun $tahun -- ini nama akun $namaakun -- ";

	$nokat             = $akun["nokat"];
	$idlr              = $akun["idlr"]; //pilihan di 1 = labarugi dan 2 = neraca 
	$ytakunlabarugi    = $akun["ytakunlabarugi"]; //pilihan di 1 = labarugi dan 2 = neraca 
	$aslabarugitahunan = $akun["aslabarugitahunan"]; //pilihan di 1 = labarugi dan 2 = neraca 

	if ($ytakunlabarugi == "Y" && $aslabarugitahunan <> "Y") {  // jika masuk di labarugi maka saldo awal di nolkan 
		$idakunlabarugiberjalan = getAkunBB("labarugiberjalan");

		// if($aslabarugitahunan=="T" && $idakun<>$idakunlabarugiberjalan){
		// 	// echo "nama akun aslabarugitahunan $aslabarugitahunan, $namaakun $idakun
		// 	// ";
		// 	$saldoawal  = getSAwalBulanCalc($idakun,$bulan,$tahun);
		// 	$debet      = 0;
		// 	$kredit     = 0;
		// 	$saldoakhir = getSAkhirBulan($saldoawal,$debet,$kredit,$ap);

		// }else{
		// 	// echo "zznama akun aslabarugitahunan $aslabarugitahunan, $namaakun $idakun
		// 	// ";
		// 	$saldoawal  = 0;
		//     $debet      = totDKCalc($idakun,"1",$bulan,$tahun);
		//     $kredit     = totDKCalc($idakun,"2",$bulan,$tahun);
		//     $saldoakhir = getSAkhirBulan($saldoawal,$debet,$kredit,$ap);
		// }

		$saldoawal  = 0;
		$debet      = totDKCalc($idakun, "1", $bulan, $tahun, $iddivisi);
		$kredit     = totDKCalc($idakun, "2", $bulan, $tahun, $iddivisi);
		$saldoakhir = getSAkhirBulan($saldoawal, $debet, $kredit, $ap);

		// echo "masuk disini ";


	} else {
		// echo "masuk disana ..";

		$saldoawal  = getSAwalBulanCalc($idakun, $bulan, $tahun, $iddivisi);

		// if($namaakun == "103.001 - PERSEDIAAN BARANG DAGANG"){
		// 	echo "saldo Awal $saldoawal ";
		// }
		$debet      = totDKCalc($idakun, "1", $bulan, $tahun, $iddivisi);
		$kredit     = totDKCalc($idakun, "2", $bulan, $tahun, $iddivisi);
		$saldoakhir = getSAkhirBulan($saldoawal, $debet, $kredit, $ap);
	}

	$xdebet = convMoney($debet);
	$xkredit = convMoney($kredit);
	$xsa = convMoney($saldoakhir);

	$cek = [
		"idakun"   => $idakun,
		"iddivisi" => $iddivisi,
		"bulan"    => $bulan,
		"tahun"    => $tahun
	];

	$ada = $CI->db->get_where("bb_bulanan", $cek);

	// echo $CI->db->last_query();

	$alldata = [
		"idakun"   => $idakun,
		"iddivisi" => $iddivisi,
		"bulan"    => $bulan,
		"tahun"    => $tahun,
		"s_awal"   => $saldoawal,
		"debet"    => $debet,
		"kredit"   => $kredit,
		"s_akhir"  => $saldoakhir
	];

	//    if($namaakun == "103.001 - PERSEDIAAN BARANG DAGANG"){
	// 	echo "divisi ".getDivisiById($iddivisi);
	// 	print_r($alldata);
	// }


	if ($ada->num_rows() == 0) {
		$alldata["created"] = date("Y-m-d H:i:s");
		$CI->db->set('id', 'UUID()', false);
		$CI->db->insert("bb_bulanan", $alldata);
	} else {
		$x = $ada->row_array();
		$id = $x["id"];

		$alldata["modified"] = date("Y-m-d H:i:s");
		$CI->db->where("id", $id);
		$CI->db->update("bb_bulanan", $alldata);
	}
}


function getAkumBBBulanan($idakun, $bulan, $tahun, $iddivisi)
{


	// //echo logTime("Get Akum Bulanan");

	$CI    = &get_instance();
	// $iddivisi = $CI->session->userdata("iddivisi");

	$akun       = getnoakunkomplit($idakun);
	$ap         = $akun["ap"];
	$namaakun   = $akun["akunkomplit"];
	$saldoawal  = getSAwalBulan($idakun, $bulan, $tahun, $iddivisi);
	$debet      = totDK($idakun, "1", $bulan, $tahun, $iddivisi);
	$kredit     = totDK($idakun, "2", $bulan, $tahun, $iddivisi);
	$saldoakhir = getSAkhirBulan($saldoawal, $debet, $kredit, $ap);

	$cek = [
		"idakun"   => $idakun,
		"iddivisi" => $iddivisi,
		"bulan"    => $bulan,
		"tahun"    => $tahun
	];

	$ada = $CI->db->get_where("bb_bulanan", $cek);

	$alldata = [
		"idakun"   => $idakun,
		"iddivisi" => $iddivisi,
		"bulan"    => $bulan,
		"tahun"    => $tahun,
		"s_awal"   => $saldoawal,
		"debet"    => $debet,
		"kredit"   => $kredit,
		"s_akhir"  => $saldoakhir
	];

	if ($ada->num_rows() == 0) {
		$alldata["created"] = date("Y-m-d H:i:s");
		$CI->db->set('id', 'UUID()', false);
		$CI->db->insert("bb_bulanan", $alldata);
	} else {
		$x = $ada->row_array();
		$id = $x["id"];

		$alldata["modified"] = date("Y-m-d H:i:s");
		$CI->db->where("id", $id);
		$CI->db->update("bb_bulanan", $alldata);
	}
}

//   function getAkumKonsol($idakun){

// 	$CI    = & get_instance();
// 	$iddivisi = "1";//$CI->session->userdata("iddivisi");

// 	$bulannow = date("n");
// 	$tahunnow = date("Y");

//    $akun = getnoakunkomplit($idakun);
//    $ap = $akun["ap"];
//    $namaakun = $akun["lengkap"];
//    $saldoawal  = getSAwalBulanKonsol($idakun);
//    $debet      = totDKKonsol($idakun,"1");
//    $kredit     = totDKKonsol($idakun,"2");
//    $saldoakhir = getSAkhirBulan($saldoawal,$debet,$kredit,$ap);

//    $cek = ["idakun"   => $idakun,
// 		   "iddivisi" => $iddivisi,
// 		   "bulan"    => $bulannow,
// 		   "tahun"    => $tahunnow
// 		  ];

//    $ada = $CI->db->get_where("bb_bulanan",$cek);

//    $alldata = [
// 		 "idakun" => $idakun,
// 		 "iddivisi" => $iddivisi,
// 		 "bulan" => $bulannow,
// 		 "tahun" => $tahunnow,
// 		 "s_awal" => $saldoawal,
// 		 "debet" => $debet,
// 		 "kredit" => $kredit,
// 		 "s_akhir" => $saldoakhir
//    ];

//    if($ada->num_rows()==0){
// 	   $alldata["created"] = date("Y-m-d H:i:s");
// 	   $CI->db->insert("bb_bulanan",$alldata);

//    }else{
// 	$x = $ada->row_array();
// 	$id = $x["id"];

// 	$alldata["modified"] = date("Y-m-d H:i:s");
// 	$CI->db->where("id",$id);
// 	$CI->db->update("bb_bulanan",$alldata);
//    }



//   }

function prepareToNotif($data)
{
	$CI = &get_instance();

	$level = $data["level"];
	$kodecabang = $data["kodecabang"];
	$x = $data["databukti"];
	$judul = $data["judul"];
	$controller = $data["controller"];
	$scope = $data["scope"];

	$lv              = $CI->db->query("select id from m_level where level='$level' and isdeleted=0")->row_array();
	$idlevel         = $lv["id"];
	$div             = $CI->db->query("select id from divisi where kode='$kodecabang' and isdeleted=0")->row_array();
	$iddivisitujuan  = $div["id"];
	$iddivisiasal    = $CI->session->userdata("iddivisi");
	$infocabasal     = getInfoDivisi($iddivisiasal);
	$cabasal         = $infocabasal["kode"] . " - " . $infocabasal["name"];

	$judul          .= " - $cabasal";

	$isi             = $x["nobukti"] . " Grandtotal " . convMoney($x["grandtotal"]);


	$notif["judul"]          = $judul;
	$notif["isi"]            = $isi;
	$notif["baca"]           = "T"; // tanda jika sudah dibaca/blm dibaca
	$notif["tampil"]         = "T"; //Y/T jika sdh diload dihalaman pertama kali tidak perlu di refresh
	$controller              = $controller;
	$scope                   = $scope;
	$oye                     = $CI->db->query("select id from menu where scope='$scope' and anc='$controller' and isdeleted=0")->row_array();
	$idmenu                  = $oye["id"];
	$notif["idmenu"]         = $idmenu;
	$temp_id                 = $x["temp_id"];
	$notif["controller"]     = $controller;
	$notif["temp_id"]        = $temp_id;
	$notif["scope"]          = $scope;
	$notif["link"]           = $scope . "/" . $controller . "/explore/" . $temp_id;
	$notif["iddivisiasal"]   = $iddivisiasal;
	$notif["iddivisitujuan"] = $iddivisitujuan;
	$ulang = $CI->db->query("select * from m_user where iddivisi='$iddivisitujuan' and idlevel='$idlevel'")->result_array();
	//	echo $CI->db->last_query();
	$userkirim = $CI->session->userdata("iduser");
	$dtuser = $CI->db->query("select * from m_user where id='$userkirim'")->row_array();
	$profilkirim = $dtuser["namafile"];

	$hasil = [];

	foreach ($ulang as $u) {
		$kirim = [];
		$kirim = $notif;
		$iduser = $u["id"];
		$token  = $u["token"];

		$imgprofil = "img/profil/" . $profilkirim;
		$kirim["iduser"] = $iduser;
		$kirim["token"]  = $token;
		$kirim["imgprofil"] = $imgprofil;
		$kirim["waktu"]  = date("Y-m-d H:i:s");

		$CI->db->set('id', 'UUID()', FALSE);
		$CI->db->insert("notifikasi", $kirim);
		$hasilsend = sendNotifikasi($token, $judul, $isi, $imgprofil);
		array_push($hasil, $hasilsend);
	}
	return $hasil;
}

function sendNotifikasi($token, $title, $body, $profil)
{
	$apiserver = "AAAA1OJ7MiE:APA91bHnYw72bWDW1t5qwuIjVfQKHfwp6c4G8nIRhCtHAaORAZ93zw-qZsp4vRHS2-0_-mEYQO4lvF17lcKBqsi4l41QviNMprsTz4LOpmy7cjdpJ43hE0fZVVQrg9cQCJ311dl3uouG";
	define('API_ACCESS_KEY', $apiserver);
	$fcmUrl = 'https://fcm.googleapis.com/fcm/send';

	$notification = [
		'title' => $title,
		'body' => $body,

	];
	$extraNotificationData = ["message" => $notification, "profil" => $profil];

	$fcmNotification = [
		//'registration_ids' => $tokenList, //multple token array
		'to'        => $token, //single token
		'notification' => $notification,
		'data' => $extraNotificationData
	];

	$headers = [
		'Authorization: key=' . API_ACCESS_KEY,
		'Content-Type: application/json'
	];

	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $fcmUrl);
	curl_setopt($ch, CURLOPT_POST, true);
	curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
	$result = curl_exec($ch);
	curl_close($ch);

	// echo "ini token ".$token;
	return $result;
}

function getInfoSuplier($idsuplier)
{
	$CI = &get_instance();
	$x = $CI->db->query("select * from m_suplier where id='$idsuplier'")->row_array();
	return $x;
}


function getAkunBB($info)
{
	$CI = &get_instance();
	$x = $CI->db->query("select idbukubesar from m_acuanbukubesar where nama='$info' and isdeleted=0")->row_array();
	return $x["idbukubesar"];
}


function getAkunUrutBB($info)
{
	$CI = &get_instance();
	$x = $CI->db->query("select id from m_urutbb where nama='$info' and isdeleted=0");
	$ada = $x->num_rows();
	if ($ada == 0) {
		return "tidakada";
	} else {
		$xx = $x->row_array();
		return $xx['id'];
	}
}

function insertLogSuplier($data)
{
	$CI = &get_instance();
	$CI->db->set('id', 'UUID()', false);
	$CI->db->insert("log_suplier", $data);
}

function insertLogPelanggan($data)
{
	$CI = &get_instance();
	$CI->db->set('id', 'UUID()', false);
	$CI->db->insert("log_pelanggan", $data);
}

function insertLogKolam($data)
{
	$CI = &get_instance();
	$CI->db->set('id', 'UUID()', false);
	$CI->db->insert("log_kolam", $data);
}

function insertBukuBesar($data)
{
	//echo logTime("insertBukuBesar");
	$CI = &get_instance();
	$idakun = $data["idakun"];
	$mode = $data["mode"];
	unset($data["mode"]);
	$idakunlabarugiberjalan = getAkunBB("labarugiberjalan");

	if ($idakun == $idakunlabarugiberjalan) { //LABA RUGI BERJALAN
		$bulannow = date("n");
		$tahunnow = date("Y");
		$ceksdh = $CI->db->query("select * from det_bukubesar where 
                                  idakun='$idakunlabarugiberjalan'
                                  and month(tglposting)='$bulannow' 
                                  and year(tglposting)='$tahunnow' ");
		$aday = $ceksdh->num_rows();
		if ($aday == 0) {
			$CI->db->set('id', 'UUID()', false);
			$CI->db->insert("det_bukubesar", $data);
		} else {
			$ds = $ceksdh->row_array();
			$id = $ds["id"];
			$CI->db->where("id", $id);
			$CI->db->update("det_bukubesar", $data);
		}
	} else {
		if (COMPANY_ID == "BLESSCOMSHOP" || $mode == "old") {
			$CI->db->set('id', 'UUID()', false);
			$CI->db->insert("det_bukubesar", $data);
		} else {
			$kondisi = [
				"idakun"   => $data["idakun"],
				"temp_id"  => $data["temp_id"],
				"nominal"  => $data["nominal"],
				"dk"       => $data["dk"],
				"scope"    => $data["scope"],
				"uraian"   => $data["uraian"],
				"iddivisi" => $data["iddivisi"],
			];
			$ada = $CI->db->get_where("det_bukubesar", $kondisi)->num_rows();

			if ($ada == 0) {
				$CI->db->set('id', 'UUID()', false);
				$CI->db->insert("det_bukubesar", $data);
			} else {
				$CI->db->where("id", $idakun);
				$CI->db->update("det_bukubesar", $data);
			}
		}
	}

	$iddivisi = $data["iddivisi"];

	//smentara di disable 
	if ($mode == "new") {
		$bulan = date("m");
		$tahun = date("Y");
		getAkumBBBulanan($idakun, $bulan, $tahun, $iddivisi);
	} else {
		$bulan = $CI->session->userdata("sesbulan");
		$tahun = $CI->session->userdata("sestahun");
		getAkumBBBulanan($idakun, $bulan, $tahun, $iddivisi);
	}
}


function getMenu($idmenu)
{
	$CI = &get_instance();
	$idlevel = $CI->session->userdata("idlevel");
	$scope = $CI->session->userdata("scope");

	$y = $CI->db->query("select * from menu where id='$idmenu'")->row_array();
	$levelmenu = !empty($y) ? $y["level"] : "";
	$namamenu  = !empty($y) ? $y["menu"] : "";
	$menuaktif = "";
	$submenuaktif = "";
	$submenuaktif3 = "";

	if ($levelmenu == "1") {
		$menuaktif = $namamenu;
	} elseif ($levelmenu == "2") {
		$parent = $y["parent"];
		$y2 = $CI->db->query("select * from menu where id='$parent'")->row_array();
		$submenuaktif = $namamenu;
		$menuaktif = $y2["menu"];
	} elseif ($levelmenu == "3") {

		$parent = $y["parent"];
		$y2 = $CI->db->query("select * from menu where id='$parent'")->row_array();
		$submenuaktif3 = $namamenu;
		$submenuaktif = $y2["menu"];
		$parent2 = $y2["parent"];
		$y3 = $CI->db->query("select * from menu where id='$parent2'")->row_array();
		$menuaktif = $y3["menu"];
	}

	// $menuaktif = $CI->session->userdata("menuaktif");
	// $submenuaktif = $CI->session->userdata("submenuaktif");
	// $submenuaktif3 = $CI->session->userdata("submenuaktif3");

	$company_id = COMPANY_ID;
	$dapp = $CI->db->query("select id from m_otoritasaplikasi where aplikasi='$company_id'")->row_array();
	$idaplikasi = $dapp["id"];

	$query = "select a.*,b.*,b.id as idmenu,c.icon as ikon from detailakses a
			  left join menu b on a.idmenu=b.id
			  left join detailaksesmenu d on b.id=d.idmenu
			  left join icons c on b.icon=c.id

			  where a.menulevel=1 and a.akses='Y'
			  and d.idaplikasi = '$idaplikasi' and d.akses = 'Y'
			  and a.idlevel='$idlevel' and b.scope='$scope'
			  and b.isdeleted=0 order by b.urutlev1 asc";
	$semangat = $CI->db->query($query)->result_array();
	$showmenu = "";
	foreach ($semangat as $mnlev1) {
		$punyaSub = $mnlev1["punyaSub"];
		$menu = $mnlev1["menu"];
		$icon = "fa " . $mnlev1["ikon"];
		$yAdd = $mnlev1["add"];
		$yEdit = $mnlev1["edit"];
		$yDelete = $mnlev1["delete"];
		$yPrint = $mnlev1["print"];
		$yCrud = $yAdd . "-" . $yEdit . "-" . $yDelete . "-" . $yPrint;
		$anc = base_url() . $scope . "/" . $mnlev1["anc"];
		$urutlev1 = $mnlev1["urutlev1"];
		$idmenu1 = $mnlev1["idmenu"];

		if ($punyaSub == "T") {
			$yTactive = ($menuaktif == $menu) ? "class='active'" : "";
			$showmenu .= "<li $yTactive >
							 <a class='' data-id='$idmenu1' data-cfd='$yCrud' data-href='$anc'
							 href='$anc'>
							 <i class='$icon'></i>
							 <span>$menu</span>

							 </a>
							 </li>";
		} else {
			$yTactive = ($menuaktif == $menu) ? "active" : "";
			$cekNew = cekNew($mnlev1["anc"], $scope);

			$notip = "";
			if ($cekNew != "") {
				$notip = " <span class='label label-theme m-l-5'>NEW</span>";
			}
			$showmenu .= "<li class='has-sub $yTactive'>
						     <a href='javascript:void(0)'  data-cfd='$yCrud' data-href='$anc' >
							<b class='caret'></b>
							<i class='$icon'></i>
							<span>$menu </span>
							$notip
						</a>
						<ul class='sub-menu'>";

			$query2 = "select a.*,b.*,b.id as idmenu,c.icon as ikon from detailakses a
                       left join menu b on a.idmenu=b.id
                       left join icons c on b.icon=c.id
                       where a.menulevel=2 and akses='Y' 
                       and a.idlevel='$idlevel' and b.scope='$scope' 
                       and b.parent='$idmenu1' and b.isdeleted=0 order by b.urutlev2 asc";
			$semangat2 = $CI->db->query($query2)->result_array();
			foreach ($semangat2 as $mnlev2) {
				$punyaSub2 = $mnlev2["punyaSub"];
				$menu2 = $mnlev2["menu"];
				$icon = "fa " . $mnlev2["ikon"];
				$yAdd = $mnlev2["add"];
				$yEdit = $mnlev2["edit"];
				$yDelete = $mnlev2["delete"];
				$yPrint = $mnlev2["print"];
				$yCrud = $yAdd . "-" . $yEdit . "-" . $yDelete . "-" . $yPrint;
				$urutlev2 = $mnlev2["urutlev2"];
				$idmenu2 = $mnlev2["idmenu"];
				$anc2 = base_url() . $scope . "/" . $mnlev2["anc"];
				$warnanotif = $mnlev2["warnanotif"];

				$yTactive = ($submenuaktif == $menu2) ? "active" : "";

				$notipangka = "";
				$cekJmlNew = cekJmlNew($mnlev1["anc"], $mnlev2["anc"], $scope);
				if ($cekJmlNew != "") {
					$notipangka = "<span id='jm$anc2' class='badge pull-right $warnanotif'>$cekJmlNew</span>";
				}

				if ($punyaSub2 == "T") {

					$showmenu .= "<li class='$yTactive'>
					            <a class='' data-id='$idmenu2' data-cfd='$yCrud'
					            data-href='$anc2' href='$anc2'>
                                    $menu2
                                    $notipangka
                                </a>
                                </li>";
				} else {

					// $yTactive = ($menuaktif == $menu2) ? "active" : "";
					$yTactive = ($submenuaktif == $menu2) ? "active" : "";

					$cekNew = cekNew($mnlev2["anc"], $scope);

					$notip = "";
					if ($cekNew != "") {
						$notip = " <span class='label label-theme m-l-5'>NEW</span>";
					}

					//tampilkan level 3 nya gess 

					$showmenu .= "<li class='has-sub $yTactive'>
                                    <a href='javascript:void(0)'  data-cfd='$yCrud' data-href='$anc2' >
                                        <b class='caret'></b>
                                       
                                        <span>$menu2 </span>
                                        $notip
                                    </a>
                                    <ul class='sub-menu'>";

					//perulangan level 3
					$query3 = "select a.*,b.*,b.id as idmenu,c.icon as ikon from detailakses a
                                left join menu b on a.idmenu=b.id
                                left join icons c on b.icon=c.id
                                where a.menulevel=3 and akses='Y' 
                                and a.idlevel='$idlevel' and b.scope='$scope' 
                                and b.parent='$idmenu2' and b.isdeleted=0 order by b.urutlev3 asc";
					$semangat3 = $CI->db->query($query3)->result_array();
					foreach ($semangat3 as $mnlev3) {
						$punyaSub3 = $mnlev3["punyaSub"];
						$menu3 = $mnlev3["menu"];
						$icon = "fa " . $mnlev3["ikon"];
						$yAdd = $mnlev3["add"];
						$yEdit = $mnlev3["edit"];
						$yDelete = $mnlev3["delete"];
						$yPrint = $mnlev3["print"];
						$yCrud = $yAdd . "-" . $yEdit . "-" . $yDelete . "-" . $yPrint;
						$urutlev3 = $mnlev3["urutlev3"];
						$idmenu3 = $mnlev3["idmenu"];
						$anc3 = base_url() . $scope . "/" . $mnlev3["anc"];
						$warnanotif = $mnlev3["warnanotif"];

						$yTactive = ($submenuaktif3 == $menu3) ? "class='active'" : "";

						$notipangka = "";
						$cekJmlNew = cekJmlNew($mnlev2["anc"], $mnlev3["anc"], $scope);
						if ($cekJmlNew != "") {
							$notipangka = "<span id='jm$anc3' class='badge pull-right $warnanotif'>$cekJmlNew</span>";
						}

						$showmenu .= "<li $yTactive>
                                        <a class='' data-id='$idmenu3' data-cfd='$yCrud'
                                        data-href='$anc3' href='$anc3'>
                                            $menu3
                                            $notipangka
                                        </a>
                                        </li>";
					}
					//end perulangan level 3

					$showmenu .= "
                                    </ul>
                                  </li>";

					//end level 3


				}
			}
			$showmenu .= "
						</ul>
						</li>";
		}
	}

	return $showmenu;

	//cek di detailakses
	//select * from menu where scope = $scope
	// left join a.id = b.idmenu

}

function qrcodemake($kode)
{
	$CI = &get_instance();
	// $id = $CI->input->post("id");
	// $dt = $CI->db->query("select kode from m_barang where id='$id'")->row_array();
	// $kode = $dt["kode"];
	$CI->load->library('ciqrcode');

	$config['cacheable']    = true; //boolean, the default is true
	$config['cachedir']     = './qrcode/'; //string, the default is application/cache/
	$config['errorlog']     = './qrcode/'; //string, the default is application/logs/
	$config['imagedir']     = './img/buatqrcode/'; //direktori penyimpanan qr code
	$config['quality']      = true; //boolean, the default is true
	$config['size']         = '1024'; //interger, the default is 1024
	$config['black']        = array(224, 255, 255); // array, default is array(255,255,255)
	$config['white']        = array(70, 130, 180); // array, default is array(0,0,0)
	$CI->ciqrcode->initialize($config);
	$image_name = $kode . '.png'; //buat name dari qr code sesuai dengan nim

	$params['data'] = $kode; //data yang akan di jadikan QR CODE
	$params['level'] = 'H'; //H=High
	$params['size'] = 10;
	$params['savename'] = FCPATH . $config['imagedir'] . $image_name; //simpan image QR CODE ke folder assets/images/
	$CI->ciqrcode->generate($params); // fungsi untuk generate QR CODE

}

function qrcodemakeCustom($text, $namafile)
{
	$CI = &get_instance();
	// $id = $CI->input->post("id");
	// $dt = $CI->db->query("select kode from m_barang where id='$id'")->row_array();
	// $kode = $dt["kode"];
	$CI->load->library('ciqrcode');

	$config['cacheable']    = true; //boolean, the default is true
	$config['cachedir']     = './qrcode/'; //string, the default is application/cache/
	$config['errorlog']     = './qrcode/'; //string, the default is application/logs/
	$config['imagedir']     = 'img/buatqrcode/'; //direktori penyimpanan qr code
	$config['quality']      = true; //boolean, the default is true
	$config['size']         = '2048'; //interger, the default is 1024
	$config['black']        = array(224, 255, 255); // array, default is array(255,255,255)
	$config['white']        = array(70, 130, 180); // array, default is array(0,0,0)
	$CI->ciqrcode->initialize($config);
	$image_name = $namafile . '.png'; //buat name dari qr code sesuai dengan nim

	$params['data'] = $text; //data yang akan di jadikan QR CODE
	$params['level'] = 'H'; //H=High
	$params['size'] = 10;
	$params['savename'] = FCPATH . $config['imagedir'] . $image_name; //simpan image QR CODE ke folder assets/images/
	$CI->ciqrcode->generate($params); // fungsi untuk generate QR CODE

}

function qrcodecetaklaporan($text, $namafile)
{
	$CI = &get_instance();
	// $id = $CI->input->post("id");
	// $dt = $CI->db->query("select kode from m_barang where id='$id'")->row_array();
	// $kode = $dt["kode"];
	$CI->load->library('ciqrcode');

	$config['cacheable']    = true; //boolean, the default is true
	$config['cachedir']     = './qrcode/'; //string, the default is application/cache/
	$config['errorlog']     = './qrcode/'; //string, the default is application/logs/
	$config['imagedir']     = 'img/buatqrcode/'; //direktori penyimpanan qr code
	$config['quality']      = true; //boolean, the default is true
	$config['size']         = '2048'; //interger, the default is 1024
	$config['black']        = array(224, 255, 255); // array, default is array(255,255,255)
	$config['white']        = array(70, 130, 180); // array, default is array(0,0,0)
	$CI->ciqrcode->initialize($config);
	$image_name = $namafile . '.png'; //buat name dari qr code sesuai dengan nim

	$params['data'] = $text; //data yang akan di jadikan QR CODE
	$params['level'] = 'H'; //H=High
	$params['size'] = 10;
	$params['savename'] = FCPATH . $config['imagedir'] . $image_name; //simpan image QR CODE ke folder assets/images/
	$CI->ciqrcode->generate($params); // fungsi untuk generate QR CODE

}

function cekOtority($scope)
{
	$CI = &get_instance();
	$level = $CI->session->userdata("level");
	$idlevel = $CI->session->userdata("idlevel");
	$bisaakses = true;
	$x = $CI->db->get_where("m_level", array("id" => $idlevel))->row_array();
	$level      = $x["level"];
	$idlevel    = $x["id"];
	$aksesAll   = $x["aksesAll"];
	$AksesHS    = $x["AksesHS"];
	$AksesHQ    = $x["AksesHQ"];
	$AksesStore = $x["AksesStore"];


	if ($scope == "hq") {
		$bisaakses = ($aksesAll == "1") ? true : false;
	} elseif ($scope == "hs") {
		$bisaakses = ($AksesHS == "1") ? true : false;
	} elseif ($scope == "store") {
		$bisaakses = ($AksesStore == "1") ? true : false;
	}

	$bisaakses = true;
	return $bisaakses;
}


function scopeInfo($scope)
{
	$CI = &get_instance();
	if ($scope == "hq") {
		$dt = "Head Quarter";
	} elseif ($scope == "hs") {
		$dt = "Holding Store";
	} elseif ($scope == "store") {
		$dt = "Store";
		$iddivisi = $CI->session->userdata("iddivisi");
		$dtx = getInfoDivisi($iddivisi);
		$namastore = $dtx["name"];
		$dt .= " " . $namastore;
	}
	return $dt;
}
function getCabang($key)
{
	$CI = &get_instance();
	$iddivisi = $CI->session->userdata("iddivisi");
	$dt = $CI->db->query("select $key from m_cabang where id=$iddivisi")->row_array();
	$hasil = $dt["$key"];
	return $hasil;
}

function jmlNol($jmlnol)
{
	if ($jmlnol == 1) {
		$nomor = "0";
	} elseif ($jmlnol == 2) {
		$nomor = "00";
	} elseif ($jmlnol == 3) {
		$nomor = "000";
	} elseif ($jmlnol == 4) {
		$nomor = "0000";
	} elseif ($jmlnol == 5) {
		$nomor = "00000";
	} elseif ($jmlnol == 6) {
		$nomor = "000000";
	} elseif ($jmlnol == 7) {
		$nomor = "0000000";
	}

	return $nomor;
}

function setDigitNomor($noseri, $jmldigitnomor)
{
	$pj = strlen($noseri);
	if ($pj < $jmldigitnomor) {
		$jmlnol = $jmldigitnomor - $pj;
		$digitnol = jmlNol($jmlnol);
	} else {
		$digitnol = "";
	}

	$hasil = $digitnol . $noseri;

	return $hasil;
}

function setPenomoranCustom($kode, $urut, $jmldigitnomor)
{
	$pj = strlen($urut);
	if ($pj < $jmldigitnomor) {
		$jmlnol = $jmldigitnomor - $pj;
		$digitnol = jmlNol($jmlnol);
	} else {
		$digitnol = "";
	}

	$hasil = $kode . $digitnol . $urut;

	return $hasil;
}

function convID($id)
{
	$pj = strlen($id);
	if ($pj == 1) {
		$hasil = "00" . $id;
	} elseif ($pj == 2) {
		$hasil = "0" . $id;
	} elseif ($pj == 3) {
		$hasil = $id;
	} else { //jika lebih dari 3 digit
		$hasil = $id;
	}
	return $hasil;
}
function id_jenis_lokasi($jenislokasi)
{
	if ($jenislokasi == "SUNGAI") {
		return  "1";
	} elseif ($jenislokasi == "PANTAI") {
		return  "3";
	} elseif ($jenislokasi == "SITU_DANAU") {
		return  "2";
	} elseif ($jenislokasi == "EMBUNG_WADUK") {
		return  "4";
	}
}
function tahapan($idtahapan, $kajian, $perencanaan, $pembebasanlahan, $pelaksanaan)
{
	if ($idtahapan == "1") {
		return $kajian;
	} elseif ($idtahapan == "2") {
		return $perencanaan;
	} elseif ($idtahapan == "3") {
		return $pembebasanlahan;
	} elseif ($idtahapan == "4") {
		return $pelaksanaan;
	}
}
function pengali($sat)
{
	if ($sat == "KM") {
		return 1;
	} elseif ($sat == "M") {
		return 0.001;
	}
}
function selisih_hari($tglawal, $tglakhir)
{
	$tglawal = new DateTime("$tglawal");
	$tglakhir = new DateTime("$tglakhir");

	$difference = $tglawal->diff($tglakhir);
	return $difference->days;
}

function beda_waktu($date1, $date2)
{
	if ($date1 == '') {
		$hasil = 'NEVER';
	} else {
		$diff = date_diff(date_create($date1), date_create($date2));

		$tahun = $diff->y;
		$bulan = $diff->m;
		$hari  = $diff->d;
		$jam   = $diff->h;
		$menit = $diff->i;
		$detik = $diff->s;

		if ($tahun != "0") {
			// $hasil = $tahun." Tahun	".$bulan." bulan ".$hari." hari ".$jam." jam ".$menit." menit ".$detik." detik yang lalu";
			$hasil = $tahun . " Tahun	" . $bulan . " bulan " . $hari . " hari ";
		} elseif ($tahun == "0" && $bulan != "0") {
			// $hasil = $bulan." bulan ".$hari." hari ".$jam." jam ".$menit." menit yang lalu";
			$hasil = $bulan . " bulan " . $hari . " hari ";
		} elseif ($tahun == "0" && $bulan == "0" && $hari != "0") {
			// $hasil = $hari." hari ".$jam." jam ".$menit." menit yang lalu";
			$hasil = $hari . " hari "; //.$jam." jam ".$menit." menit yang lalu";
		} elseif ($tahun == "0" && $bulan == "0" && $hari == "0" && $jam != "0") {
			$hasil = $jam . " jam " . $menit . " menit yang lalu";
		} elseif ($tahun == "0" && $bulan == "0" && $hari == "0" && $jam == "0" && $menit != "0") {
			$hasil = $menit . " menit yang lalu";
		} elseif ($tahun == "0" && $bulan == "0" && $hari == "0" && $jam == "0" && $menit == "0" && $detik != "0") {
			$hasil = $detik . " detik yang lalu";
		}
	}

	return $hasil;
}

function selisih_waktu($date1, $date2)
{
	if ($date1 == '') {
		$hasil = '00:00';
	} else {
		$diff = date_diff(date_create($date1??"00:00"), date_create($date2??"00:00"));

		$tahun = $diff->y;
		$bulan = $diff->m;
		$hari  = $diff->d;
		$jam   = $diff->h;
		$menit = $diff->i;
		$detik = $diff->s;

		$totalhari = $diff->days;

		$hours = $diff->h;
		$hours = $hours + ($diff->days * 24);

		// if($tahun!="0"){
		// 	$hasil = $tahun."-".$bulan."-".$hari." ".$jam.":".$menit.":".$detik;
		// }elseif($tahun=="0" && $bulan!="0"){
		// 	// $hasil = $bulan." bulan ".$hari." hari ".$jam." jam ".$menit." menit yang lalu";
		// 	$hasil = "0000-".$bulan."-".$hari." ".$jam.":".$menit.":".$detik;
		// }elseif ($tahun=="0" && $bulan=="0" && $hari!="0") {
		// 	$hasil = "0000-00-".$hari." ".$jam.":".$menit.":".$detik;
		// }elseif ($tahun=="0" && $bulan=="0" && $hari=="0" && $jam!="0") {
		// 	$hasil = "0000-00-00 ".$jam.":".$menit.":".$detik;
		// }elseif ($tahun=="0" && $bulan=="0" && $hari=="0" && $jam=="0" && $menit!="0") {
		// 	$hasil = "0000-00-00 00:".$menit.":".$detik;
		// }elseif ($tahun=="0" && $bulan=="0" && $hari=="0" && $jam=="0" && $menit=="0" && $detik!="0") {
		// 	$hasil = "0000-00-00 00:00:".$detik;
		// }

		$hasil = $hours . ":" . $menit . ":" . $detik;
	}

	return $hasil;
}


function apimaps()
{
	return "AIzaSyATzA-d7-LrqX_dI8DWnGHc4zrUEds9oMU";
}
function apikey()
{
	//	return "AIzaSyDEoEgiDfpDjUdZzQaJoDYN6CS-8bM4QsM";
	//ini punya stripmap AIzaSyCyhRYSklF6pnYBmtg2BJp4oCi_Ux3_Esg
	return "AIzaSyATzA-d7-LrqX_dI8DWnGHc4zrUEds9oMU";
}
function yesjos()
{
	return "ok";
}
function url_get_contents($Url)
{
	if (!function_exists('curl_init')) {
		die('CURL is not installed!');
	}
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $Url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	$output = curl_exec($ch);
	curl_close($ch);
	return $output;
}
function detectBrowser()
{
	// Sumber : https://www.codeigniter.com/userguide2/libraries/user_agent.html
	$CI = &get_instance();
	$CI->load->library("user_agent");

	if ($CI->agent->is_browser()) {
		$agent = $CI->agent->browser() . ' ' . $CI->agent->version();
	} elseif ($CI->agent->is_robot()) {
		$agent = $CI->agent->robot();
	} elseif ($CI->agent->is_mobile()) {
		$agent = $CI->agent->mobile();
	} else {
		$agent = 'Unidentified User Agent';
	}
	$platform  = $CI->agent->platform();
	$version   = $CI->agent->version();
	$lang      = $CI->agent->accept_lang();
	$robot     = $CI->agent->robot();
	$useragent = $CI->agent->agent_string();
	return array(
		"platform"  => $platform,
		"version"   => $version,
		"lang"      => $lang,
		"robot"     => $robot,
		"useragent" => $useragent
	);
}
function getUserIP()
{
	$ipaddress = '';
	if (isset($_SERVER['HTTP_CLIENT_IP']))
		$ipaddress = $_SERVER['HTTP_CLIENT_IP'];
	else if (isset($_SERVER['HTTP_X_FORWARDED_FOR']))
		$ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
	else if (isset($_SERVER['HTTP_X_FORWARDED']))
		$ipaddress = $_SERVER['HTTP_X_FORWARDED'];
	else if (isset($_SERVER['HTTP_FORWARDED_FOR']))
		$ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
	else if (isset($_SERVER['HTTP_FORWARDED']))
		$ipaddress = $_SERVER['HTTP_FORWARDED'];
	else if (isset($_SERVER['REMOTE_ADDR']))
		$ipaddress = $_SERVER['REMOTE_ADDR'];
	else
		$ipaddress = 'UNKNOWN';
	return $ipaddress;
}
function getInfoClient()
{
	$ip = getUserIP();
	$data = url_get_contents("http://ip-api.com/json/$ip");
	return json_decode($data, true);
	/*
    
    [as]          => AS18004 PT WIRELESS INDONESIA ( WIN ) 
    [city]        => Jakarta 
    [country]     => Indonesia 
    [countryCode] => ID 
    [isp]         => PT. Core Mediatech 
    [lat]         => -6.1744 
    [lon]         => 106.8294 
    [org]         => PT. Wireless Indonesia 
    [query]       => 115.178.254.131 
    [region]      => JK 
    [regionName]  => Jakarta 
    [status]      => success 
    [timezone]    => Asia/Jakarta 
    [zip]         => 
    */
}

function gbulan($i)
{
	$bln = array("", "JAN", "FEB", "MAR", "APR", "MEI", "JUN", "JUL", "AGS", "SEP", "OKT", "NOV", "DES");
	return $bln[$i];
}
function jawab($id_q, $id_kel, $tahun, $id_user, $yt, $ct, $ft, $nk, $mt, $wp, $by, $st)
{
	$CI  = &get_instance();
	$identitas = $id_q . '|' . $id_kel . '|' . $tahun;
	$data   = array(
		"id_soal"           => $id_q,
		"id_kel"            => $id_kel,
		"id_user"           => $id_user,
		"tahun"             => $tahun,
		"identitas"         => $identitas,
		"modified"          => date("Y-m-d H:i:s"),
		"tglinput"          => date("Y-m-d"),
		"ytada"             => $yt,
		"catatan"           => $ct,
		"lampiran_foto"     => $ft,
		"namakegiatan"      => $nk,
		"id_metode"         => $mt,
		"waktupelaksanaan"  => $wp,
		"biaya"             => $by,
		"id_statusproyek"   => $st
	);
	$CI->db->insert("log_jawaban", $data);
	$cek = $CI->db->query("select identitas from jawaban where identitas='$identitas'")->row_array();
	if ($cek == 0) {
		$CI->db->insert("jawaban", $data);
	} else {
		$CI->db->where("identitas", $identitas);
		$CI->db->update("jawaban", $data);
	}
	return true;
}

function notif($ket)
{
	$CI = &get_instance();
	$CI->load->model('model_dashboard');
	$level         = $CI->session->userdata('level');
	$id_kab_user   = $CI->session->userdata('id_kab');
	if ($level == '1') {
		$redDD      = json_decode($CI->model_dashboard->DD('', 'Y', 0.66, 100), true);
		$redOP      = json_decode($CI->model_dashboard->OP('', 'Y', 0.66, 100), true);
		$yellowDD   = json_decode($CI->model_dashboard->DD('', '', 0.33, 0.66), true);
		$yellowOP   = json_decode($CI->model_dashboard->OP('', '', 0.33, 0.66), true);
		$greenDD    = json_decode($CI->model_dashboard->DD('', '', 0, 0.33), true);
		$greenOP    = json_decode($CI->model_dashboard->OP('', '', 0, 0.33), true);
		$blueDD     = json_decode($CI->model_dashboard->DDBLUE('', ''), true);
		$blueOP     = json_decode($CI->model_dashboard->OPBLUE('', ''), true);
	} else {
		$kon = "and e.id=$id_kab_user";
		$redDD      = json_decode($CI->model_dashboard->DD($kon, 'Y', 0.66, 100), true);
		$redOP      = json_decode($CI->model_dashboard->OP($kon, 'Y', 0.66, 100), true);
		$yellowDD   = json_decode($CI->model_dashboard->DD($kon, '', 0.33, 0.66), true);
		$yellowOP   = json_decode($CI->model_dashboard->OP($kon, '', 0.33, 0.66), true);
		$greenDD    = json_decode($CI->model_dashboard->DD($kon, '', 0, 0.33), true);
		$greenOP    = json_decode($CI->model_dashboard->OP($kon, '', 0, 0.33), true);
		$blueDD     = json_decode($CI->model_dashboard->DDBLUE($kon, ''), true);
		$blueOP     = json_decode($CI->model_dashboard->OPBLUE($kon, ''), true);
	}

	if ($ket == "DDRed") {
		return $redDD['total'];
	} elseif ($ket == "DDYel") {
		return $yellowDD['total'];
	} elseif ($ket == "DDGre") {
		return $greenDD['total'];
	} elseif ($ket == "DDBlu") {
		return $blueDD['total'];
	} elseif ($ket == "OPRed") {
		return $redOP['total'];
	} elseif ($ket == "OPYel") {
		return $yellowOP['total'];
	} elseif ($ket == "OPGre") {
		return $greenOP['total'];
	} elseif ($ket == "OPBlu") {
		return $blueOP['total'];
	} elseif ($ket == "totDD") {
		return $redDD['total'] + $yellowDD['total'] + $greenDD['total'] + $blueDD['total'];
	} elseif ($ket == "totOP") {
		return $redOP['total'] + $yellowOP['total'] + $greenOP['total'] + $blueOP['total'];
	}
}
function tglSqlToExcel($tgl)
{
	if ($tgl != '') {
		$data = explode('-', $tgl);
		$tgl = $data[2];
		$tgl = (int)$tgl;
		$bln = $data[1];
		$bln = (int)$bln;
		$tahun = $data[0];
		if (strlen($tgl) == 1) {
			$tgl = '0' . $tgl;
		}
		if (strlen($bln) == 1) {
			$bln = '0' . $bln;
		}
		$hasil = $tgl . '/' . $bln . '/' . $tahun;
	} else {
		$hasil = '';
	}

	return $hasil;
}

function tglIndoToSQL2($tgl)
{
	if ($tgl != '') {
		$data = explode('-', $tgl);
		$tgl = $data[0];
		$tgl = (int)$tgl;
		$bln = $data[1];
		$bln = (int)$bln;
		$tahun = $data[2];
		$hasil = $tahun . '-' . $bln . '-' . $tgl;
	} else {
		$hasil = '';
	}

	return $hasil;
}
function tglIndoToSQL3($tgl)
{
	if ($tgl != '') {
		$data = explode('/', $tgl);
		$tgl = $data[0];
		$tgl = (int)$tgl;
		$bln = $data[1];
		$bln = (int)$bln;
		$tahun = $data[2];
		$hasil = $tahun . '-' . $bln . '-' . $tgl;
	} else {
		$hasil = '';
	}

	return $hasil;
}
function tglSqlToIndo($tgl)
{
	if ($tgl != '') {
		$data = explode('-', $tgl);
		$tgl = $data[2];
		$tgl = (int)$tgl;
		$bln = $data[1];
		$bln = (int)$bln;
		$tahun = $data[0];
		if (strlen($tgl) == 1) {
			$tgl = '0' . $tgl;
		}
		if (strlen($bln) == 1) {
			$bln = '0' . $bln;
		}
		$hasil = $tgl . '/' . $bln . '/' . $tahun;
	} else {
		$hasil = '';
	}

	return $hasil;
}
function tglSqlToIndo2($tgl)
{
	if ($tgl != '') {
		$data = explode('-', $tgl);
		$tgl = $data[2];
		$tgl = (int)$tgl;
		$bln = $data[1];
		$bln = (int)$bln;
		$tahun = $data[0];
		if (strlen($tgl) == 1) {
			$tgl = '0' . $tgl;
		}
		if (strlen($bln) == 1) {
			$bln = '0' . $bln;
		}
		$hasil = $tgl . '-' . $bln . '-' . $tahun;
	} else {
		$hasil = '';
	}

	return $hasil;
}
function getFooter()
{
	$CI         = &get_instance();
	$idaplikasi = getIdAplikasi(COMPANY_ID);
	$f          = $CI->db->query("select footer from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['footer'];
}

function getJeniUsaha()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select footer from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['footer'];
}
function getAlamat()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select alamatlengkap from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['alamatlengkap'];
}

function getDeskripsi()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select deskripsi as hasil from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['hasil'];
}
function getKeywords()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select keywords as hasil from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['hasil'];
}

function getAuthor()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select author as hasil from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['hasil'];
}

function getIdentity($identitas)
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select $identitas as hasil from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['hasil'];
}

function getEmail()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select email as hasil from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['hasil'];
}

function getGoogleAnalityc()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select googleanalityc as hasil from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['hasil'];
}
function getTemplate()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select temp_idtemplate as hasil from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['hasil'];
}

function getAssetFolder()
{
	$CI = &get_instance();
	$f      = $CI->db->query("select temp_idtemplate as hasil from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	$temp_id = $f["hasil"];
	$data = $CI->db->query("select * from t_buattemplate where temp_id=$temp_id")->row_array();
	return base_url() . "template/" . $data["folder_assets"];
}

function getIdKomponenDesain($komponen)
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select id as hasil from m_komponendesain where nama='$komponen'")->row_array();
	return $f['hasil'];
}

function getKab()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select kab from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['kab'];
}
function getNoTelp()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select notelp from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['notelp'];
}

function getAlamatDivisi()
{
	$CI     = &get_instance();
	$iddivisi = $CI->session->userdata("iddivisi");
	$f      = $CI->db->query("select address from divisi where id='$iddivisi'")->row_array();
	return $f['address'];
}

function getKotaDivisi()
{
	$CI     = &get_instance();
	$iddivisi = $CI->session->userdata("iddivisi");
	$f      = $CI->db->query("select city from divisi where id='$iddivisi'")->row_array();
	return $f['city'];
}
function getKodePosDivisi()
{
	$CI     = &get_instance();
	$iddivisi = $CI->session->userdata("iddivisi");
	$f      = $CI->db->query("select postal_code from divisi where id='$iddivisi'")->row_array();
	return $f['postal_code'];
}
function getPhoneDivisi()
{
	$CI     = &get_instance();
	$iddivisi = $CI->session->userdata("iddivisi");
	$f      = $CI->db->query("select phone_no from divisi where id='$iddivisi'")->row_array();
	return $f['phone_no'];
}

function getKopJudul()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select kopjudul from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['kopjudul'];
}

function getLogo()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select logo from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return base_url() . "assets/images/lampiran/" . $f['logo'];
}
function getNamaWeb()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select nama_web from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['nama_web'];
}

function getNamaDivisi()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select name from divisi where id='" . $CI->session->userdata("iddivisi") . "'")->row_array();
	return !empty($f) ? $f['name'] : "";
}


function getWelcome()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select pengantar from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['pengantar'];
}

function getWelcome2()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select pengantar2 from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['pengantar2'];
}
function getJudul()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select judul from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['judul'];
}
function getJudulDepan()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select juduldepan from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['juduldepan'];
}
function getInstansi()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select instansi from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['instansi'];
}
function getPimpinan()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select pimpinan from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['pimpinan'];
}
function getPhotoPimpinan()
{
	$CI     = &get_instance();
	$f      = $CI->db->query("select photopimpinan from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
	return $f['photopimpinan'];
}

function CtF($bil)
{
	return ($bil <> '') ? str_replace(',', '', $bil) : '0';
}

function SaveViaTempFile($objWriter)
{
	//  $filePath = sys_get_temp_dir() . "/" . rand(0, getrandmax()) . rand(0, getrandmax()) . ".tmp";
	$filePath = "excel/satu.tmp";
	$objWriter->save($filePath);
	readfile($filePath);
	unlink($filePath);
}
function UpdateNotif($idAnggaran, $approvenya)
{
	$CI = &get_instance();
	//1. Cek a.id_keg,a.parent di det_anggaran3.
	$CekParent = $CI->db->query("select ParentId_keg,id_keg from det_anggaran3 where id='$idAnggaran'")->row_array();
	$ParentFirst = $CekParent['ParentId_keg'];
	$idKeg1 = $CekParent['id_keg'];
	//2. select approve from det_anggaran3 where parent=a.parent
	$HitungApprove = $CI->db->query("select approve from det_anggaran3 where ParentId_keg='$ParentFirst'");
	$JumlahDet1 = $HitungApprove->num_rows();
	$Merah1 = 0;
	$Kuning1 = 0;
	$Biru1 = 0;
	$Hijau1 = 0;
	foreach ($HitungApprove->result_array() as $r) {
		$approve = $r['approve'];
		if ($approve == '0') {
			$Merah1++;
		} elseif ($approve == '1') {
			$Kuning1++;
		} elseif ($approve == '2') {
			$Biru1++;
		} elseif ($approve == '3') {
			$Hijau1++;
		}
	}
	//Level1
	//det Anggaran2 di set seperti ini.
	//Jika Ada Biru --> Maka Biru (2)
	//Jika ada Kuning --> Maka Kuning (1)
	//Jika Hijau Semua --> Maka Hijau (3)
	//Jika Merah Semua --> Maka Merah (0)

	if ($Biru1 > 0) {
		$approveX1 = '2';
	} elseif ($Kuning1 > 0) {
		$approveX1 = '1';
	} elseif ($Hijau1 == $JumlahDet1) {
		$approveX1 = '3';
	} elseif ($Merah1 == $JumlahDet1) {
		$approveX1 = '0';
	} else {
		$approveX1 = '0';
	}
	//update status di det_anggaran2
	$CI->db->query("update det_anggaran2 set status='$approveX1' where id_keg='$ParentFirst'");

	//Cek Parent nya anggaran2.
	$k = $CI->db->query("select ParentId_keg from det_anggaran2 where id_keg='$ParentFirst'")->row_array();
	$ParentSecond = $k['ParentId_keg'];
	$HitungApprove2 = $CI->db->query("select status from det_anggaran2 where ParentId_keg='$ParentSecond'");
	$JumlahDet2 = $HitungApprove2->num_rows();
	$Merah2 = 0;
	$Kuning2 = 0;
	$Biru2 = 0;
	$Hijau2 = 0;
	foreach ($HitungApprove2->result_array() as $r2) {
		$approve2 = $r2['status'];
		if ($approve2 == '0') {
			$Merah2++;
		} elseif ($approve2 == '1') {
			$Kuning2++;
		} elseif ($approve2 == '2') {
			$Biru2++;
		} elseif ($approve2 == '3') {
			$Hijau2++;
		}
	}
	if ($Biru2 > 0) {
		$approveX2 = '2';
	} elseif ($Kuning2 > 0) {
		$approveX2 = '1';
	} elseif ($Hijau2 == $JumlahDet2) {
		$approveX2 = '3';
	} elseif ($Merah2 == $JumlahDet2) {
		$approveX2 = '0';
	} else {
		$approveX2 = '0';
	}
	//update parent det_anggaran1 level_sub2
	$CI->db->query("update det_anggaran1 set status='$approveX2' where id_keg='$ParentSecond'");
	//select Parent untuk level_sub1
	$k2 = $CI->db->query("select parent,tahun from det_anggaran1 where id_keg='$ParentSecond'")->row_array();
	$ParentThird = $k2['parent'];
	$tahun = $k2['tahun'];

	$HitungApprove3 = $CI->db->query("select status from det_anggaran1 where parent='$ParentThird' and level_sub='2'");
	$JumlahDet3 = $HitungApprove3->num_rows();
	$Merah3 = 0;
	$Kuning3 = 0;
	$Biru3 = 0;
	$Hijau3 = 0;
	foreach ($HitungApprove3->result_array() as $r3) {
		$approve3 = $r3['status'];
		if ($approve3 == '0') {
			$Merah3++;
		} elseif ($approve3 == '1') {
			$Kuning3++;
		} elseif ($approve3 == '2') {
			$Biru3++;
		} elseif ($approve3 == '3') {
			$Hijau3++;
		}
	}
	if ($Biru3 > 0) {
		$approveX3 = '2';
	} elseif ($Kuning3 > 0) {
		$approveX3 = '1';
	} elseif ($Hijau3 == $JumlahDet3) {
		$approveX3 = '3';
	} elseif ($Merah3 == $JumlahDet3) {
		$approveX3 = '0';
	} else {
		$approveX3 = '0';
	}
	//update parent det_anggaran1 level_sub2
	$CI->db->query("update det_anggaran1 set status='$approveX3' where id_keg='$ParentThird'");

	$HitungApprove4 = $CI->db->query("select status from det_anggaran1 where level_sub='1'");
	$JumlahDet4 = $HitungApprove4->num_rows();
	$Merah4 = 0;
	$Kuning4 = 0;
	$Biru4 = 0;
	$Hijau4 = 0;
	foreach ($HitungApprove4->result_array() as $r4) {
		$approve4 = $r4['status'];
		if ($approve4 == '0') {
			$Merah4++;
		} elseif ($approve4 == '1') {
			$Kuning4++;
		} elseif ($approve4 == '2') {
			$Biru4++;
		} elseif ($approve4 == '3') {
			$Hijau4++;
		}
	}
	if ($Biru4 > 0) {
		$approveX4 = '2';
	} elseif ($Kuning4 > 0) {
		$approveX4 = '1';
	} elseif ($Hijau4 == $JumlahDet4) {
		$approveX4 = '3';
	} elseif ($Merah4 == $JumlahDet4) {
		$approveX4 = '0';
	} else {
		$approveX4 = '0';
	}
	//update trans_Anggaran;
	$CI->db->query("update trans_anggaran set m_status='$approveX4' where th='$tahun'");

	$data = array(
		'Det3_idKeg' => $idKeg1,
		'Det3_Appr' => $approvenya,
		'Det2_idKeg' => $ParentFirst,
		'Det2_Appr' => $approveX1,
		'Det1_sub2Keg' => $ParentSecond,
		'Det1_sub2Appr' => $approveX2,
		'Det1_sub1Keg' => $ParentThird,
		'Det1_sub1Appr' => $approveX3,
		'Angg_tahun' => $tahun,
		'Angg_Approve' => $approveX4,
		'ParentThird' => $ParentThird
	);

	return json_encode($data);
}
function updateAnggaran($idKegLevel2)
{
	$CI = &get_instance();
	$updateDA2 = $CI->db->query("update det_anggaran2 set tot_pagu=(select sum(tot_pagu)
									from det_anggaran3 where ParentId_keg='$idKegLevel2')
									where id_keg='$idKegLevel2'");
	$lev1 = $CI->db->query("select ParentId_keg from det_anggaran2 where id_keg='$idKegLevel2'")->row_array();
	$idKegLevel1 = $lev1['ParentId_keg'];
	$updateDA1 = $CI->db->query("update det_anggaran1 set tot_i=(select sum(tot_pagu)
									from det_anggaran2 where ParentId_keg='$idKegLevel1')
									where id_keg='$idKegLevel1'");
	$par1 = $CI->db->query("select parent,tahun from det_anggaran1 where id_keg='$idKegLevel1'")->row_array();
	$dtpar1 = $par1['parent'];
	$tahun = $par1['tahun'];
	$totnya = $CI->db->query("select sum(tot_i) as Jml from det_anggaran1 where level_sub=2 and parent='$dtpar1'")->row_array();
	$totalAngg1 = $totnya['Jml'];
	$CI->db->query("update det_anggaran1 set tot_i=$totalAngg1 where id_keg='$dtpar1'");
	$CI->db->query("update trans_anggaran set TOT_I=(select sum(tot_i) from det_anggaran1 where level_sub=1 and tahun='$tahun') where th='$tahun'");
	$Pagulev1 = $CI->db->query("select format(tot_i,2) as tot_i from det_anggaran1 where id_keg='$idKegLevel1'")->row_array();
	$Pagulev2 = $CI->db->query("select format(tot_pagu,2) as tot_pagu from det_anggaran2 where id_keg='$idKegLevel2'")->row_array();
	$tot_i = $Pagulev1['tot_i'];
	$tot_pagu = $Pagulev2['tot_pagu'];
	$data = array(
		'idlev1' => $idKegLevel1,
		'tot_i' => $tot_i,
		'idlev2' => $idKegLevel2,
		'tot_pagu' => $tot_pagu
	);
	return json_encode($data);
}

function KalkulasiData($ParentId_keg, $nominal, $nominalSBL, $kondisi)
{
	//deskripsi. maximal anggaran ada di kolom tot_belanja di det_anggaran1.
	//intinya tidak boleh melebihi tot_belanja di det_anggaran1. id_keg = 1.1
	//caranya
	//contoh di det_anggaran3 nambah 100.000 di keg 1.1.1.1 parent=> 1.1.1 (det_anggaran2)=>parent 1.1(det_anggaran1)
	//jika nambah 500.000 di det_anggaran3.
	//jumlahkan semua det_anggaran2 yang parent_idnya= 1.1 + 500.000 apakah <= tot_belanja.
	//jika iya tambahkan.
	//jika tidak warning.
	//jadi.
	//Langkah 1. adalah mendapatkan tot_belanja di det_anggaran1.
	//gimana caranya?? dapatkan =select tot_belanja where id_keg=(det_anggaran1)
	//det_anggaran2 = 1.1.1
	$CI = &get_instance();
	$lev1 = $CI->db->query("select ParentId_keg from det_anggaran2 where id_keg='$ParentId_keg'")->row_array();
	$parent1 = $lev1['ParentId_keg']; //id_keg det_anggaran1
	//cek total belanja
	$tk = $CI->db->query("select tot_belanja from det_anggaran1 where id_keg='$parent1'")->row_array();
	$tot_belanja = $tk['tot_belanja']; //sudah ketemu tot_belanjanya.
	//sekarang jumlahkan total pagu yang sudah diinput di det_anggaran2.
	$tu = $CI->db->query("select sum(tot_pagu) as totPagu from det_anggaran2 where ParentId_keg='$parent1'")->row_array();
	$tot_pagu = $tu['totPagu'];
	if ($kondisi == 'add') {
		if (($tot_pagu + $nominal) <= $tot_belanja) {
			return "mencukupi";
		} else {
			return "tidakmencukupi";
		}
	} elseif ($kondisi == 'edit') {
		if (($tot_pagu + $nominal - $nominalSBL) <= $tot_belanja) {
			return "mencukupi";
		} else {
			return "tidakmencukupi";
		}
	}

	$CI->db->trans_commit();
}

function getIdKategoriBarang($idkelompokbarang, $kategori)
{
	$CI = &get_instance();
	$cek = $CI->db->query("select id from m_kategoribarang where idkelompokbarang='$idkelompokbarang' and  kategori='$kategori'");
	if ($cek->num_rows() == 0) {
		return "0";
	} else {
		$dx = $cek->row_array();
		return $dx["id"];
	}
}
function getIdTypeBarang($idkategori, $type)
{
	$CI = &get_instance();
	$cek = $CI->db->query("select id from m_typebarang where idkategori='$idkategori' and  type='$type'");
	if ($cek->num_rows() == 0) {
		return "0";
	} else {
		$dx = $cek->row_array();
		return $dx["id"];
	}
}
function getIdKelompokBarang($kelompokbarang)
{
	$CI = &get_instance();
	$cek = $CI->db->query("select id from m_kelompokbarang where kelompokbarang='$kelompokbarang'");
	if ($cek->num_rows() == 0) {
		return "0";
	} else {
		$dx = $cek->row_array();
		return $dx["id"];
	}
}
function getIdMerkBarang($merk)
{
	$CI = &get_instance();
	$cek = $CI->db->query("select id from m_merkbarang where merk='$merk'");
	if ($cek->num_rows() == 0) {
		return "0";
	} else {
		$dx = $cek->row_array();
		return $dx["id"];
	}
}
function getIdSatuanBarang($satuan)
{
	$CI = &get_instance();
	$cek = $CI->db->query("select id from m_satuanbarang where satuan='$satuan'");
	if ($cek->num_rows() == 0) {
		return "0";
	} else {
		$dx = $cek->row_array();
		return $dx["id"];
	}
}



function chek_session()
{
	$CI      = &get_instance();
	$session = $CI->session->userdata('statuslogin');

	if ($session != 'oke') {
		redirect('Auth');
	}
}

function chek_sessionpenta()
{
	$CI      = &get_instance();
	$session = $CI->session->userdata('statuslogin');
	if ($session != 'oke') {
		redirect('Auth');
	}
}
function chek_session_login()
{
	$CI = &get_instance();
	$session = $CI->session->userdata('status_login');
	if ($session == 'oke') {
		redirect('showmap');
	}
}
function noreg($noreg)
{
	$pj = strlen($noreg);
	switch ($pj) {
		case 5:
			$no = $noreg;
		case 4:
			$no = '0' . $noreg;
			break;
		case 3:
			$no = '00' . $noreg;
			break;
		case 2:
			$no = '000' . $noreg;
			break;
		case 1:
			$no = '0000' . $noreg;
			break;
	}

	return $no;
}
function getJabatan($id_jabatan, $kpl_bidang, $kpl_seksi)
{
	switch ($id_jabatan) {
		case 1:
			$hasil = 'Kepala Dinas';
			break;
		case 2:
			$hasil = 'Sekretaris Dinas';
			break;
		case 3:
			$hasil = $kpl_bidang;
			break;
		case 4:
			$hasil = $kpl_seksi;
			break;
		case 5:
			$hasil = $kpl_seksi;
			break;
		case 6:
			$hasil = 'Pelaksana';
			break;
	}
	return $hasil;
}


function rp_satuan($angka, $debug)
{
	$a_str['1'] = "satu";
	$a_str['2'] = "dua";
	$a_str['3'] = "tiga";
	$a_str['4'] = "empat";
	$a_str['5'] = "lima";
	$a_str['6'] = "enam";
	$a_str['7'] = "tujuh";
	$a_str['8'] = "delapan";
	$a_str['9'] = "sembilan";


	$panjang = strlen($angka);
	for ($b = 0; $b < $panjang; $b++) {
		$a_bil[$b] = substr($angka, $panjang - $b - 1, 1);
	}

	if ($panjang > 2) {
		if ($a_bil[2] == "1") {
			$terbilang = " seratus";
		} else if ($a_bil[2] != "0") {
			$terbilang = " " . $a_str[$a_bil[2]] . " ratus";
		}
	}

	if ($panjang > 1) {
		if ($a_bil[1] == "1") {
			if ($a_bil[0] == "0") {
				$terbilang .= " sepuluh";
			} else if ($a_bil[0] == "1") {
				$terbilang .= " sebelas";
			} else {
				$terbilang .= " " . $a_str[$a_bil[0]] . " belas";
			}
			return $terbilang;
		} else if ($a_bil[1] != "0") {
			$terbilang .= " " . $a_str[$a_bil[1]] . " puluh";
		}
	}

	if ($a_bil[0] != "0") {
		$terbilang .= " " . $a_str[$a_bil[0]];
	}
	return $terbilang;
}
function TextToBl($text)
{
	$bl = "";
	if ($text == "Januari") {
		$bl = "01";
	} elseif ($text == "Februari") {
		$bl = "02";
	} elseif ($text == "Maret") {
		$bl = "03";
	} elseif ($text == "April") {
		$bl = "04";
	} elseif ($text == "Mei") {
		$bl = "05";
	} elseif ($text == "Juni") {
		$bl = "06";
	} elseif ($text == "Juli") {
		$bl = "07";
	} elseif ($text == "Agustus") {
		$bl = "08";
	} elseif ($text == "September") {
		$bl = "09";
	} elseif ($text == "Oktober") {
		$bl = "10";
	} elseif ($text == "November") {
		$bl = "11";
	} elseif ($text == "Desember") {
		$bl = "12";
	}
	return $bl;
}


function tglIndonesia($tgl)
{
	$data = explode('/', $tgl);
	$tgl = $data[0];
	$tgl = (int)$tgl;
	$bln = $data[1];
	$bln = (int)$bln;
	$tahun = $data[2];

	$hari = array("Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu");
	$bulan = array("", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");

	$hasil = $tgl . ' ' . $bulan[$bln] . ' ' . $tahun;
	return $hasil;
}


function blnIndo($bl, $tipe)
{

	if ($tipe == '1') {
		$bulan = array("", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
	} else {
		$bulan = array("", "Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Ags", "Sep", "Okt", "Nov", "Des");
	}

	return $bulan[$bl];
}
function hariIndonesia($tanggal)
{
	$hari    = convHari2($tanggal);
	$tgl     = date('d', strtotime($tanggal));
	$bl      = date('n', strtotime($tanggal));
	$bulan   = blnIndo($bl, "1");
	//echo $bulan;
	$tahun   = date("Y", strtotime($tanggal));

	$allday  = $hari . ", " . $tgl . " " . $bulan . " " . $tahun;
	return $allday;
}

function tglSPT($tglbrgkt, $tglkembali, $lamahari)
{

	$databrgkt = explode('/', $tglbrgkt);
	$datakembali = explode('/', $tglkembali);
	$tglbrgkt1 = $databrgkt[0];
	$tglkembali1 = $datakembali[0];
	//$tglbrgkt1 = (int)$tglbrgkt1;
	//$tglkembali1=(int)$tglkembali1;
	$blnbrgkt1 = $databrgkt[1];
	$blnkembali1 = $datakembali[1];
	$blnbrgkt1 = (int)$blnbrgkt1;
	$blnkembali1 = (int)$blnkembali1;
	$bulan = array("", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
	$blnbrgktIndo = $bulan[$blnbrgkt1];
	$blnkblIndo = $bulan[$blnkembali1];

	$tahunbrkt1 = $databrgkt[2];
	$tahunkembali1 = $datakembali[2];

	$berangkat = strtotime($tahunbrkt1 . '-' . $blnbrgkt1 . '-' . $tglbrgkt1);
	$kembali = strtotime($tahunkembali1 . '-' . $blnkembali1 . '-' . $tglkembali1);
	$dyb = convHari(date('l', $berangkat));
	$dyk = convHari(date('l', $kembali));

	if ($lamahari == 1) {
		$ketHari = $dyb;
	} else {
		$ketHari = $dyb . ' s/d ' . $dyk;
	}
	if (($blnbrgkt1 == $blnkembali1) && ($lamahari > 1) && ($tahunbrkt1 == $tahunkembali1)) { //bulan sama,lebih 1 hari, tahun sama
		$ketTgl = $tglbrgkt1 . ' s/d ' . $tglkembali1 . ' ' . $blnbrgktIndo . ' ' . $tahunbrkt1;
	} elseif (($blnbrgkt1 != $blnkembali1) && ($lamahari > 1) && ($tahunbrkt1 == $tahunkembali1)) { //bulan bedan,lebih 1 hari , tahun sama
		$ketTgl = $tglbrgkt1 . ' ' . $blnbrgktIndo . ' s/d ' . $tglkembali1 . ' ' . $blnkblIndo . ' ' . $tahunbrkt1;
	} elseif (($blnbrgkt1 != $blnkembali1) && ($lamahari > 1) && ($tahunbrkt1 != $tahunkembali1)) { //bedan bulan ,lebih 1 hari , beda tahun
		$ketTgl = $tglbrgkt1 . ' ' . $blnbrgktIndo . ' ' . $tahunbrkt1 . ' s/d ' . $tglkembali1 . ' ' . $blnkblIndo . ' ' . $tahunkembali1;
	} elseif ($lamahari == 1) {
		$ketTgl = $tglbrgkt1 . ' ' . $blnbrgktIndo . ' ' . $tahunbrkt1;
	}

	$hasil = array('KetHari' => $ketHari, 'KetTgl' => $ketTgl);

	return $hasil;
}
function convHari($day)
{
	if ($day == 'Sunday') {
		$dayi = 'Minggu';
	}
	if ($day == 'Monday') {
		$dayi = 'Senin';
	}
	if ($day == 'Tuesday') {
		$dayi = 'Selasa';
	}
	if ($day == 'Wednesday') {
		$dayi = 'Rabu';
	}
	if ($day == 'Thursday') {
		$dayi = 'Kamis';
	}
	if ($day == 'Friday') {
		$dayi = 'Jumat';
	}
	if ($day == 'Saturday') {
		$dayi = 'Sabtu';
	}

	return $dayi;
}
function compress_image($source_url, $destination_url, $quality)
{
	$info = getimagesize($source_url);
	if ($info['mime'] == 'image/jpeg') {
		$image = imagecreatefromjpeg($source_url);
	} elseif ($info['mime'] == 'image/gif') {
		$image = imagecreatefromgif($source_url);
	} elseif ($info['mime'] == 'image/png') {
		$image = imagecreatefrompng($source_url);
	}
	imagejpeg($image, $destination_url, $quality);
	return $destination_url;
}
