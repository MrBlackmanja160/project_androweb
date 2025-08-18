<?php 

function KalkulasiHargaRata2byPembelian($temp_id){
	$CI = & get_instance();
	$tabel = "t_pembelian";
	$tabeldetail = "t_pembeliandet";

	//cek sdh ada detail belum.
	$databukti = $CI->db->query("select *,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan from $tabel where temp_id=$temp_id")->row_array();
	$ky = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 ");

	$nobukti           = $databukti["nobukti"];
	
	$data = [
			"content"      => $CI->db->query("select id,idbarang,qty,harga,idsatuan,'' as ytpaket,'' as idpaket,'' as hpp,temp_id
												from $tabeldetail where temp_id=$temp_id and isdeleted=0")->result_array(),
			"iddivisi"     => $databukti["iddivisi"],
			"buktiorder"   => "",
			"buktiterima"  => "",
			"buktibeli"    => $nobukti,
			"buktijual"    => "",
			"buktiretur"   => "",
			"buktiopname"  => "",
			"jenis"        => "beli", //'order','retur','stokopname','terima','beli','jual'
			"idsuplier"    => $databukti["idsuplier"],
			"dk"           => "D", // O -> Order, D = Masuk , K = Keluar
			"tgl"          => $databukti["tglinvoice"],
			"time"         => $databukti["created"],//date("Y-m-d H:i:s"),
			"user"         => $databukti["useri"],// $this->session->userdata("username"),
			"scope"        => "hq",// $master["scope"],
			"temp_id"      => $databukti["temp_id"],
			"controller"   => "Pembelian" //$master["controller"]
			];

	$bulan = $databukti["bulan"];
	$tahun = $databukti["tahun"];
	sendToLogStokTemp($data,$bulan,$tahun);

}