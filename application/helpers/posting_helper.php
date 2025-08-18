<?php

function logTime($Pesan)
{
    $now = DateTime::createFromFormat('U.u', microtime(true));
    return $Pesan . "|" . $now->format("m-d-Y H|i|s|u") . "<br>";
}

function updateMasterAnggaran($temp_idanggaran, $tahun)
{
    $CI = &get_instance();
    //
    //update di t_masteranggarantahunandet where idsubkegiatan=$idsubkegiatan and temp_id=$temp_idanggaran
    //updatenya dari t_inputbelanja where idsubkegiatan and tahun
    $dt = $CI->db->query("select * from t_masteranggarantahunan where temp_id=$temp_idanggaran")->row_array();
    $kuotaUang = $dt["totalanggaran"];
    $b = $CI->db->query("select avg(ifnull(realfisik,0)) as realfisik,
                         sum(ifnull(realkeuangan,0)) as realkeuangan,
                         sum(ifnull(sisauang,0)) as sisauang from 
                         t_masteranggarantahunandet where jenis='I' and temp_id=$temp_idanggaran and isdeleted=0 ")->row_array();

    $realfisik = $b["realfisik"];
    $realkeuangan = $b["realkeuangan"];


    if (floatval($realkeuangan) > 0) {
        $persenkeuangan = ($realkeuangan / $kuotaUang) * 100;
    } else {
        $persenkeuangan = 0;
    }

    $sisauang = $kuotaUang - $realkeuangan;

    $sisauang = $kuotaUang - $realkeuangan;
    $data["realfisik"] = $realfisik;
    $data["realkeuangan"] = $realkeuangan;
    $data["persenkeuangan"] = $persenkeuangan;
    $data["sisauang"] = $sisauang;

    $kondisi = array("temp_id" => $temp_idanggaran);
    $CI->db->where($kondisi);
    $CI->db->update("t_masteranggarantahunan", $data);
}
function updateUnit($temp_idanggaran, $idunit, $tahun)
{
    $CI = &get_instance();
    //
    //update di t_masteranggarantahunandet where idsubkegiatan=$idsubkegiatan and temp_id=$temp_idanggaran
    //updatenya dari t_inputbelanja where idsubkegiatan and tahun
    $dt = $CI->db->query("select * from t_masteranggarantahunandet where temp_id=$temp_idanggaran and idunit='$idunit' and jenis='I'")->row_array();
    $kuotaUang = $dt["totalanggaran"];
    $b = $CI->db->query("select avg(ifnull(realfisik,0)) as realfisik,
                         sum(ifnull(realkeuangan,0)) as realkeuangan,
                         sum(ifnull(sisauang,0)) as sisauang from 
                         t_masteranggarantahunandet where idunit='$idunit' and jenis='P' and temp_id=$temp_idanggaran ")->row_array();

    $realfisik = $b["realfisik"];
    $realkeuangan = $b["realkeuangan"];


    if (floatval($realkeuangan) > 0) {
        $persenkeuangan = ($realkeuangan / $kuotaUang) * 100;
    } else {
        $persenkeuangan = 0;
    }

    $sisauang = $kuotaUang - $realkeuangan;

    $sisauang = $kuotaUang - $realkeuangan;
    $data["realfisik"] = $realfisik;
    $data["realkeuangan"] = $realkeuangan;
    $data["persenkeuangan"] = $persenkeuangan;
    $data["sisauang"] = $sisauang;

    $kondisi = array("temp_id" => $temp_idanggaran, "idunit" => $idunit, "jenis" => "I");
    $CI->db->where($kondisi);
    $CI->db->update("t_masteranggarantahunandet", $data);
}
function updateProgram($temp_idanggaran, $idprogram, $tahun)
{
    $CI = &get_instance();
    //
    //update di t_masteranggarantahunandet where idsubkegiatan=$idsubkegiatan and temp_id=$temp_idanggaran
    //updatenya dari t_inputbelanja where idsubkegiatan and tahun
    $dt = $CI->db->query("select * from t_masteranggarantahunandet where temp_id=$temp_idanggaran and idprogram='$idprogram' and jenis='P'")->row_array();
    $kuotaUang = $dt["totalanggaran"];
    $b = $CI->db->query("select avg(ifnull(realfisik,0)) as realfisik,
                         sum(ifnull(realkeuangan,0)) as realkeuangan,
                         sum(ifnull(sisauang,0)) as sisauang from 
                         t_masteranggarantahunandet where idprogram='$idprogram' and jenis='K' and temp_id=$temp_idanggaran ")->row_array();

    $realfisik = $b["realfisik"];
    $realkeuangan = $b["realkeuangan"];


    if (floatval($realkeuangan) > 0) {
        $persenkeuangan = ($realkeuangan / $kuotaUang) * 100;
    } else {
        $persenkeuangan = 0;
    }

    $sisauang = $kuotaUang - $realkeuangan;

    $sisauang = $kuotaUang - $realkeuangan;
    $data["realfisik"] = $realfisik;
    $data["realkeuangan"] = $realkeuangan;
    $data["persenkeuangan"] = $persenkeuangan;
    $data["sisauang"] = $sisauang;

    $kondisi = array("temp_id" => $temp_idanggaran, "idprogram" => $idprogram, "jenis" => "P");
    $CI->db->where($kondisi);
    $CI->db->update("t_masteranggarantahunandet", $data);
}
function updateKegiatan($temp_idanggaran, $idkegiatan, $tahun)
{
    $CI = &get_instance();
    //
    //update di t_masteranggarantahunandet where idsubkegiatan=$idsubkegiatan and temp_id=$temp_idanggaran
    //updatenya dari t_inputbelanja where idsubkegiatan and tahun
    $dt = $CI->db->query("select * from t_masteranggarantahunandet where temp_id=$temp_idanggaran and idkegiatan='$idkegiatan' and jenis='K'")->row_array();
    // echo ""
    // echo $CI->db->last_query();
    $kuotaUang = $dt["totalanggaran"];
    $b = $CI->db->query("select avg(ifnull(realfisik,0)) as realfisik,
                         sum(ifnull(realkeuangan,0)) as realkeuangan,
                         sum(ifnull(sisauang,0)) as sisauang from 
                         t_masteranggarantahunandet where idkegiatan='$idkegiatan' and jenis='S' and temp_id=$temp_idanggaran ")->row_array();

    $realfisik = $b["realfisik"];
    $realkeuangan = $b["realkeuangan"];


    if (floatval($realkeuangan) > 0) {
        $persenkeuangan = ($realkeuangan / $kuotaUang) * 100;
    } else {
        $persenkeuangan = 0;
    }

    $sisauang = $kuotaUang - $realkeuangan;

    $sisauang = $kuotaUang - $realkeuangan;
    $data["realfisik"] = $realfisik;
    $data["realkeuangan"] = $realkeuangan;
    $data["persenkeuangan"] = $persenkeuangan;
    $data["sisauang"] = $sisauang;

    $kondisi = array("temp_id" => $temp_idanggaran, "idkegiatan" => $idkegiatan, "jenis" => "K");
    $CI->db->where($kondisi);
    $CI->db->update("t_masteranggarantahunandet", $data);
}
//updateAnggaran("idsubkegiatan",$temp_idanggaran,$idsubkegiatan)
function updateSubKegiatan($temp_idanggaran, $idsubkegiatan, $tahun)
{
    $CI = &get_instance();
    //
    //update di t_masteranggarantahunandet where idsubkegiatan=$idsubkegiatan and temp_id=$temp_idanggaran
    //updatenya dari t_inputbelanja where idsubkegiatan and tahun
    $dt = $CI->db->query("select * from t_masteranggarantahunandet where temp_id=$temp_idanggaran and idsubkegiatan='$idsubkegiatan' and jenis='S'")->row_array();
    $kuotaUang = $dt["totalanggaran"];
    $b = $CI->db->query("select avg(ifnull(realfisik,0)) as realfisik,
                         sum(ifnull(realkeuangan,0)) as realkeuangan,
                         sum(ifnull(sisauang,0)) as sisauang from 
                         t_inputbelanja where idsubkegiatan='$idsubkegiatan' and tahun='$tahun' and status='C' and isdeleted=0")->row_array();

    $realfisik = $b["realfisik"];
    $realkeuangan = $b["realkeuangan"];


    if (floatval($realkeuangan) > 0) {
        $persenkeuangan = ($realkeuangan / $kuotaUang) * 100;
    } else {
        $persenkeuangan = 0;
    }

    $sisauang = $kuotaUang - $realkeuangan;

    $sisauang = $kuotaUang - $realkeuangan;
    $data["realfisik"] = $realfisik;
    $data["realkeuangan"] = $realkeuangan;
    $data["persenkeuangan"] = $persenkeuangan;
    $data["sisauang"] = $sisauang;

    $kondisi = array("temp_id" => $temp_idanggaran, "idsubkegiatan" => $idsubkegiatan, "jenis" => "S");
    $CI->db->where($kondisi);
    $CI->db->update("t_masteranggarantahunandet", $data);
}

function updateBelanja($temp_idbelanja)
{
    $CI = &get_instance();
    // update realfisik,realkeuangan,persenkeuangan,sisauang,sisavol 
    $dt = $CI->db->query("select * from t_inputbelanja where temp_id=$temp_idbelanja")->row_array();
    $kuotaUang = $dt["total"];
    $a = $CI->db->query("select avg(ifnull(realfisik,0)) as realfisik,
                         sum(ifnull(realkeuangan,0)) as realkeuangan,
                         sum(ifnull(sisauang,0)) as sisauang
                         from t_inputbelanjadet where temp_id=$temp_idbelanja and isdeleted=0")->row_array();

    //perhitungan realisasifisik 
    $realfisik = $a["realfisik"];
    $realkeuangan = $a["realkeuangan"];


    if (floatval($realkeuangan) > 0) {
        $persenkeuangan = ($realkeuangan / $kuotaUang) * 100;
    } else {
        $persenkeuangan = 0;
    }

    $sisauang = $kuotaUang - $realkeuangan;

    $sisauang = $kuotaUang - $realkeuangan;
    $data["realfisik"] = $realfisik;
    $data["realkeuangan"] = $realkeuangan;
    $data["persenkeuangan"] = $persenkeuangan;
    $data["sisauang"] = $sisauang;

    $CI->db->where("temp_id", $temp_idbelanja);
    $CI->db->update("t_inputbelanja", $data);
}

function updatePaket($idpaket)
{
    $CI = &get_instance();
    // update realfisik,realkeuangan,persenkeuangan,sisauang,sisavol 
    $dtpaket = $CI->db->query("select * from t_inputbelanjadet where id='$idpaket'")->row_array();

    $kuotaVol = $dtpaket["volume"];
    $kuotaUang = $dtpaket["total"];

    //hitung yang sudah realisasi
    $re = $CI->db->query("select sum(ifnull(total,0)) as realkeuangan,sum(ifnull(fisik,0)) as realfisik,
                          sum(ifnull(volume,0)) as realvol
                          from t_inputrealisasidet where idpaket='$idpaket' and status='C' and isdeleted=0")->row_array();
    //realfisik adalah fisik terakhir      

    $realkeuangan = $re["realkeuangan"];

    //realfisik ambil data yang paling akhir.
    $rk = $CI->db->query("select ifnull(fisik,0) as realfisik from t_inputrealisasidet where idpaket='$idpaket' and status='C' 
                          and isdeleted=0 order by created desc limit 1")->row_array();

    $realfisik   = $rk["realfisik"];

    $realvol     = $re["realvol"];

    if (floatval($realkeuangan) > 0) {
        $persenkeuangan = ($realkeuangan / $kuotaUang) * 100;
    } else {
        $persenkeuangan = 0;
    }

    //update bobot belanja 

    $sisavol                = $kuotaVol - $realvol;
    $sisauang               = $kuotaUang - $realkeuangan;
    $data["realfisik"]      = $realfisik;
    $data["realkeuangan"]   = $realkeuangan;
    $data["persenkeuangan"] = $persenkeuangan;
    $data["sisauang"]       = $sisauang;
    $data["sisavol"]        = $sisavol;

    $CI->db->where("id", $idpaket);
    $CI->db->update("t_inputbelanjadet", $data);

    $hasil["realfisik"]      = str_replace(",", ".", convMoneyCustom($realfisik, 0));
    $hasil["realkeuangan"]   = str_replace(",", ".", convMoneyCustom($realkeuangan, 0));
    $hasil["persenkeuangan"] = str_replace(",", ".", convMoneyCustom($persenkeuangan, 0));
    $hasil["sisauang"]       = str_replace(",", ".", convMoneyCustom($sisauang, 0));

    return $hasil;
}


function cekKuotaPagu($temp_id, $inputbaru, $mode)
{
    $CI = &get_instance();
    $Sukses = "Y";
    $Pesan = "";
    //cek idsubkegiatannya 
    $cek1 = $CI->db->query("select idsubkegiatan,tahun from t_inputbelanja where temp_id=$temp_id")->row_array();
    $idsubkegiatan = $cek1["idsubkegiatan"];
    $cek12 = $CI->db->query("select nama from m_subkegiatan where id=$idsubkegiatan")->row_array();
    $namakegiatan = $cek12["nama"];
    $tahun = $cek1["tahun"];
    //cek nominal pagunya . 

    $cek22 = $CI->db->query("select temp_id from t_masteranggarantahunan where tahun='$tahun'")->row_array();
    $temp_idanggaran = $cek22["temp_id"];


    $cek2 = $CI->db->query("select totalanggaran,nama from t_masteranggarantahunandet where idsubkegiatan=$idsubkegiatan and temp_id=$temp_idanggaran")->row_array();
    // echo $CI->db->last_query();
    $totalanggaran = $cek2["totalanggaran"];
    $namasubkegiatan = $cek2["nama"];

    $cek3 = $CI->db->query("select ifnull(sum(total),0) as totalpakai from t_inputbelanja where idsubkegiatan=$idsubkegiatan and status='C'")->row_array();
    $totalpakai = $cek3["totalpakai"];
    //cek yang sdh terpakai 
    //cek yang sedang diinput. 
    if ($mode == "detail") {
        $kondisi = "";
    } else {
        $kondisi = "and temp_id<>$temp_id";
    }
    $cek4 = $CI->db->query("select ifnull(sum(total),0) as totalsdginput from t_inputbelanja where idsubkegiatan=$idsubkegiatan and status='O' and isdeleted=0 $kondisi")->row_array();
    $totalsedanginput = $cek4["totalsdginput"];

    $sisa = $totalanggaran - ($totalpakai + $totalsedanginput + $inputbaru);
    if ($sisa < 0) {
        $Sukses = "T";
        $Pesan  = "Gagal, Sisa Pagu '$namakegiatan' tidak cukup, Pagu $namasubkegiatan : " . convMoneyCustom($totalanggaran, 0) . ", 
                   Sdh Terpakai " . convMoneyCustom($totalpakai, 0) . ", Sedang diinput " . convMoneyCustom($totalsedanginput, 0) . ", 
                   Akan Input " . convMoneyCustom($inputbaru, 0) . ", Sisa Akhir Minus " . convMoneyCustom($sisa, 0);
    }

    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan);
    return $hasil;
    //cek sisa
    //compare dengan inputan baru
}
function getJualHPP($temp_id, $transaksi)
{
    $CI = &get_instance();

    if ($transaksi == "penjualan") {
        $dkjual = 2;
        $dkhpp = 1;
        $dkongkir = 2;
        $dkongpot = 2;
        $dkpotjual = 1;
    } elseif ($transaksi == "returjual") {
        $dkjual = 1;
        $dkhpp = 2;
        $dkongkir = 1;
        $dkongpot = 1;
        $dkpotjual = 2;
    } else {
        $dkjual = 0;
        $dkhpp = 0;
        $dkongkir = 0;
        $dkongpot = 0;
        $dkpotjual = 0;
    }

    $idakunpenjualan = getAkunBB("penjualan"); //2
    $idakunhpp       = getAkunBB("hpppenjualan"); //1

    $idakunOngkosKirim =  getAkunBB("pendOngkosKirim"); //1
    $idakunOngkosPotong = getAkunBB("pendOngkosPotong"); //1
    $idakunPotonganPenjualan = getAkunBB("potonganpenjualan"); //2

    $penjualan = $CI->db->query("select sum(nominal) as penjualan from det_bukubesar where idakun='$idakunpenjualan' and dk=$dkjual and temp_id=$temp_id")->row_array();
    $hpp = $CI->db->query("select sum(nominal) as hpp from det_bukubesar where idakun='$idakunhpp' and dk=$dkhpp and temp_id=$temp_id")->row_array();

    $nominaljual = $penjualan["penjualan"];
    $nominalhpp  = $hpp["hpp"];

    $laba = $nominaljual - $nominalhpp;


    $ongkir2 = $CI->db->query("select ifnull(sum(nominal),0) as ongkir from det_bukubesar where idakun='$idakunOngkosKirim' and dk=$dkongkir and temp_id=$temp_id")->row_array();
    $ongpot2 = $CI->db->query("select ifnull(sum(nominal),0) as ongpot from det_bukubesar where idakun='$idakunOngkosPotong' and dk=$dkongpot and temp_id=$temp_id")->row_array();
    $potjual2  = $CI->db->query("select ifnull(sum(nominal),0) as potjual from det_bukubesar where idakun='$idakunPotonganPenjualan' and dk=$dkpotjual and temp_id=$temp_id")->row_array();

    $ongkir = $ongkir2["ongkir"];
    $ongpot = $ongpot2["ongpot"];
    $potjual = $potjual2["potjual"];
    $hasil = array("nominaljual" => $nominaljual, "nominalhpp" => $nominalhpp, "laba" => $laba, "ongkir" => $ongkir, "ongpot" => $ongpot, "potjual" => $potjual);
    return $hasil;
}
function postingPelunasanJualKonsumen($temp_id, $mode)
{
    $CI = &get_instance();
    $tabel = "t_pelunasanjualkonsumen";
    $tabeldetail = "t_pelunasanjualkonsumendet";
    $Sukses = "Y";
    $status = "";

    //cek sdh ada detail belum.
    $ky = $CI->db->query("select *,date(modified) as tanggal from $tabeldetail where temp_id=$temp_id and isdeleted=0 ");
    $databukti = $CI->db->query("select *,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan from $tabel where temp_id=$temp_id")->row_array();
    $status = $databukti["status"];
    if ($status == "C" && $mode == 'new') {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }

    if ($mode == "new") {
        $nilaibayar = valtodb("formatmoney", $CI->input->post("nilaibayar"));
    } else {
        $nilaibayar = $databukti["nilaibayar"];
    }

    if ($nilaibayar == "") {
        $nilaibayar = "0";
    }

    $blmbayar = $databukti["blmbayar"];
    $idpelanggan = $databukti["idpelanggan"];
    $ns = pelangganShowOne($idpelanggan);
    $pelanggan = $ns["pelanggan"];


    if ($ky->num_rows() == 0) {
        $Sukses = "T";
        $Pesan = "Gagal Posting, Belum ada Detail";
    } elseif ($nilaibayar == "0.00" || $nilaibayar == "" || $nilaibayar == "0") {

        $Sukses = "T";
        $Pesan = "Gagal Posting, Nominal Bayar Tidak Boleh Nol";
    } elseif (floatval($nilaibayar) > floatval($blmbayar)) {


        $Sukses = "T";
        $Pesan = "Gagal Posting, Nominal Bayar : " . convMoneyCustom($nilaibayar, 0) . " Tidak Boleh Melebihi Blm Bayar " . convMoneyCustom($blmbayar, 0);
    } else {
        $dtbayar = $ky->result_array();
        //   print_r($dtbayar);
        $uangbayar = floatval($nilaibayar);

        $forbb["nobukti"]    = $databukti["nobukti"];
        $forbb["iddivisi"]   = $databukti["iddivisi"];
        $forbb["bulan"]      = $databukti["bulan"];
        $forbb["tahun"]      = $databukti["tahun"];
        $forbb["user"]       = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
        $forbb["isdeleted"]  = 0;
        $forbb["created"]    = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]    = $databukti["temp_id"];
        $forbb["temp_idbeli"]    = 0;
        $forbb["controller"] = "Pelunasanjualkonsumen";
        $forbb["scope"]           = "hq";
        $forbb["tglposting"]      = $databukti["tglvaluta"]; //date("Y-m-d");
        $forbb["mode"]      = $mode; // date("Y-m-d");

        foreach ($dtbayar as $by) {

            if ($uangbayar <= 0) {
                break;
            }

            $iddet = $by["id"];
            $nobuktijual = $by["nobuktijual"];
            $xsdhbayar = floatval($by["sdhbayar"]);
            $xblmbayar = floatval($by["blmbayar"]);

            if ($mode == "new") {


                if ($uangbayar > $xblmbayar) {
                    $yblmbayar  = 0;
                    $ysdhbayar  = $xsdhbayar + $xblmbayar;
                    $uangbayar -= $xblmbayar;
                    $yangdibayar = $xblmbayar;
                } else {
                    $yblmbayar = $xblmbayar - $uangbayar;
                    $ysdhbayar = $xsdhbayar + $uangbayar;
                    $yangdibayar = $uangbayar;
                    $uangbayar = 0;
                }

                $up["yangdibayar"] = $yangdibayar;
                $CI->db->where("id", $iddet);
                $CI->db->update("$tabeldetail", $up);

                $dtx["sdhbayar"] = $ysdhbayar;
                $dtx["blmbayar"] = $yblmbayar;
                $dtx["status"] = ($yblmbayar == 0) ? "C" : "I";

                $CI->db->where("nobukti", $nobuktijual);
                $CI->db->update("t_jualkonsumen", $dtx);
            } else {
                $yangdibayar = $by["yangdibayar"];
                $yblmbayar = $by["blmbayar"];
                $ysdhbayar = $by["sdhbayar"];
            }
            $bbhutang = $forbb;
            $bbhutang["idakun"]   = getAkunBB("piutangKonsStokProduksi");
            $bbhutang["dk"]       = "2"; // 1=Debet , 2 = Kredit
            $bbhutang["nominal"]  = $yangdibayar;
            $bbhutang["uraian"]   = "Pelunasan Piutang Nobukti $nobuktijual : " . $pelanggan;
            insertBukuBesar($bbhutang);

            $logpelanggan["idpelanggan"]   = $databukti["idpelanggan"];
            $logpelanggan["buktijual"]     = $nobuktijual;
            $logpelanggan["buktibayar"]    = $databukti["nobukti"];
            $logpelanggan["tgl"]           = $databukti["tglinvoice"];
            $logpelanggan["iddivisi"]      = $databukti["iddivisi"];
            $logpelanggan["total"]         = $yangdibayar;
            $logpelanggan["pajak"]         = "";
            $logpelanggan["grandtotal"]    = $yangdibayar;
            $logpelanggan["jenis"]         = "BAYAR"; //TUNAI,KREDIT,BAYAR
            $logpelanggan["created"]       = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
            $logpelanggan["useri"]         = $CI->session->userdata("username");
            $logpelanggan["temp_id"]       = $databukti["temp_id"];
            $logpelanggan["controller"]    = "Pelunasanjualkonsumen";
            $logpelanggan["scope"]         = "hq";
            $logpelanggan["sdhbayar"]      = $ysdhbayar;
            $logpelanggan["blmbayar"]      = $yblmbayar;
            insertLogPelanggan($logpelanggan);
        }

        $bbbayar = $forbb;
        $bbbayar["idakun"]   = $databukti["idakun"];
        $bbbayar["dk"]       = "1"; // 1=Debet , 2 = Kredit
        $bbbayar["nominal"]  = $nilaibayar;
        $bbbayar["uraian"]   = "Pelunasan Piutang Pelanggan " . $pelanggan;
        insertBukuBesar($bbbayar);

        if ($mode == "new") {
            $CI->db->query("update $tabel set status='C' where temp_id=$temp_id");
        }




        //urutan . 
        //pembayaran hutang -> kas K
        //hutang D 
        //   echo "masuk sini ";



        $status = "C";
        $Pesan = "BerhasilPosting";
        //   (transaksi,temp_id,status,nobukti,modified,timeretur,nobuktiretur,temp_idbeli,sdheksekusi) 
        //   $log_input = array("pelunasan",$temp_id,$status,$databukti["nobukti"],$databukti["modified"],NULL,NULL,0,'Y');
        $log_input = array(
            "transaksi" => "pelunasan",
            "temp_id" => $temp_id,
            "status" => $status,
            "nobukti" => $databukti["nobukti"],
            "modified" => $databukti["modified"],
            "timeretur" => NULL,
            "nobuktiretur" => NULL,
            "temp_idbeli" => 0,
            "sdheksekusi" => 'Y',
            "bulan" => $databukti["bulan"],
            "tahun" => $databukti["tahun"],
            "waktu_eksekusi" => date("Y-m-d H:i:s")
        );
        //save_log_input($log_input);

    }

    return array("Sukses" => $Sukses, "Pesan" => $Pesan, "status" => $status);
}
function postingPelunasan($temp_id, $mode)
{
    $CI = &get_instance();
    $tabel = "t_pelunasan";
    $tabeldetail = "t_pelunasandet";
    $Sukses = "Y";
    $status = "";

    //cek sdh ada detail belum.
    $ky = $CI->db->query("select *,date(modified) as tanggal from $tabeldetail where temp_id=$temp_id and isdeleted=0 ");
    $databukti = $CI->db->query("select *,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan from $tabel where temp_id=$temp_id")->row_array();
    $status = $databukti["status"];
    if ($status == "C" && $mode == 'new') {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }

    if ($mode == "new") {
        $nilaibayar = valtodb("formatmoney", $CI->input->post("nilaibayar"));
    } else {
        $nilaibayar = $databukti["nilaibayar"];
    }

    if ($nilaibayar == "") {
        $nilaibayar = "0";
    }

    $blmbayar = $databukti["blmbayar"];
    $idpelanggan = $databukti["idpelanggan"];
    $ns = pelangganShowOne($idpelanggan);
    $pelanggan = $ns["pelanggan"];


    if ($ky->num_rows() == 0) {
        $Sukses = "T";
        $Pesan = "Gagal Posting, Belum ada Detail";
    } elseif ($nilaibayar == "0.00" || $nilaibayar == "" || $nilaibayar == "0") {

        $Sukses = "T";
        $Pesan = "Gagal Posting, Nominal Bayar Tidak Boleh Nol";
    } elseif (floatval($nilaibayar) > floatval($blmbayar)) {


        $Sukses = "T";
        $Pesan = "Gagal Posting, Nominal Bayar : " . convMoneyCustom($nilaibayar, 0) . " Tidak Boleh Melebihi Blm Bayar " . convMoneyCustom($blmbayar, 0);
    } else {
        $dtbayar = $ky->result_array();
        //   print_r($dtbayar);
        $uangbayar = floatval($nilaibayar);

        $forbb["nobukti"]    = $databukti["nobukti"];
        $forbb["iddivisi"]   = $databukti["iddivisi"];
        $forbb["bulan"]      = $databukti["bulan"];
        $forbb["tahun"]      = $databukti["tahun"];
        $forbb["user"]       = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
        $forbb["isdeleted"]  = 0;
        $forbb["created"]    = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]    = $databukti["temp_id"];
        $forbb["temp_idbeli"]    = 0;
        $forbb["controller"] = "Pelunasan";
        $forbb["scope"]           = "hq";
        $forbb["tglposting"]      = $databukti["tglvaluta"]; //date("Y-m-d");
        $forbb["mode"]      = $mode; // date("Y-m-d");

        foreach ($dtbayar as $by) {

            if ($uangbayar <= 0) {
                break;
            }

            $iddet = $by["id"];
            $nobuktijual = $by["nobuktijual"];
            $xsdhbayar = floatval($by["sdhbayar"]);
            $xblmbayar = floatval($by["blmbayar"]);

            if ($mode == "new") {


                if ($uangbayar > $xblmbayar) {
                    $yblmbayar  = 0;
                    $ysdhbayar  = $xsdhbayar + $xblmbayar;
                    $uangbayar -= $xblmbayar;
                    $yangdibayar = $xblmbayar;
                } else {
                    $yblmbayar = $xblmbayar - $uangbayar;
                    $ysdhbayar = $xsdhbayar + $uangbayar;
                    $yangdibayar = $uangbayar;
                    $uangbayar = 0;
                }

                $up["yangdibayar"] = $yangdibayar;
                $CI->db->where("id", $iddet);
                $CI->db->update("$tabeldetail", $up);

                $dtx["sdhbayar"] = $ysdhbayar;
                $dtx["blmbayar"] = $yblmbayar;
                $dtx["status"] = ($yblmbayar == 0) ? "C" : "I";

                $CI->db->where("nobukti", $nobuktijual);
                $CI->db->update("t_penjualan", $dtx);
            } else {
                $yangdibayar = $by["yangdibayar"];
                $yblmbayar = $by["blmbayar"];
                $ysdhbayar = $by["sdhbayar"];
            }
            $bbhutang = $forbb;
            $bbhutang["idakun"]   = getAkunBB("piutangdagang");
            $bbhutang["dk"]       = "2"; // 1=Debet , 2 = Kredit
            $bbhutang["nominal"]  = $yangdibayar;
            $bbhutang["uraian"]   = "Pelunasan Piutang Nobukti $nobuktijual : " . $pelanggan;
            insertBukuBesar($bbhutang);

            $logpelanggan["idpelanggan"]   = $databukti["idpelanggan"];
            $logpelanggan["buktijual"]     = $nobuktijual;
            $logpelanggan["buktibayar"]    = $databukti["nobukti"];
            $logpelanggan["tgl"]           = $databukti["tglinvoice"];
            $logpelanggan["iddivisi"]      = $databukti["iddivisi"];
            $logpelanggan["total"]         = $yangdibayar;
            $logpelanggan["pajak"]         = "";
            $logpelanggan["grandtotal"]    = $yangdibayar;
            $logpelanggan["jenis"]         = "BAYAR"; //TUNAI,KREDIT,BAYAR
            $logpelanggan["created"]       = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
            $logpelanggan["useri"]         = $CI->session->userdata("username");
            $logpelanggan["temp_id"]       = $databukti["temp_id"];
            $logpelanggan["controller"]    = "Pelunasan";
            $logpelanggan["scope"]         = "hq";
            $logpelanggan["sdhbayar"]      = $ysdhbayar;
            $logpelanggan["blmbayar"]      = $yblmbayar;
            insertLogPelanggan($logpelanggan);
        }

        $bbbayar = $forbb;
        $bbbayar["idakun"]   = $databukti["idakun"];
        $bbbayar["dk"]       = "1"; // 1=Debet , 2 = Kredit
        $bbbayar["nominal"]  = $nilaibayar;
        $bbbayar["uraian"]   = "Pelunasan Piutang Pelanggan " . $pelanggan;
        insertBukuBesar($bbbayar);

        if ($mode == "new") {
            $CI->db->query("update $tabel set status='C' where temp_id=$temp_id");
        }




        //urutan . 
        //pembayaran hutang -> kas K
        //hutang D 
        //   echo "masuk sini ";



        $status = "C";
        $Pesan = "BerhasilPosting";
        //   (transaksi,temp_id,status,nobukti,modified,timeretur,nobuktiretur,temp_idbeli,sdheksekusi) 
        //   $log_input = array("pelunasan",$temp_id,$status,$databukti["nobukti"],$databukti["modified"],NULL,NULL,0,'Y');
        $log_input = array(
            "transaksi" => "pelunasan",
            "temp_id" => $temp_id,
            "status" => $status,
            "nobukti" => $databukti["nobukti"],
            "modified" => $databukti["modified"],
            "timeretur" => NULL,
            "nobuktiretur" => NULL,
            "temp_idbeli" => 0,
            "sdheksekusi" => 'Y',
            "bulan" => $databukti["bulan"],
            "tahun" => $databukti["tahun"],
            "waktu_eksekusi" => date("Y-m-d H:i:s")
        );
        //save_log_input($log_input);

    }

    return array("Sukses" => $Sukses, "Pesan" => $Pesan, "status" => $status);
}
function postingBayarHutang($temp_id, $mode)
{
    $CI = &get_instance();
    $tabel = "t_bayarhutang";
    $tabeldetail = "t_bayarhutangdet";
    $Sukses = "Y";
    $status = "O";
    //cek sdh ada detail belum.
    $ky = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 ");
    $databukti = $CI->db->query("select *,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan,date(modified) as tanggal from $tabel where temp_id=$temp_id")->row_array();

    $status = $databukti["status"];
    if ($status == "C" && $mode == 'new') {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }

    $nilaibayar = $databukti["nilaibayar"];

    // echo "ini nilabayar $nilaibayar";

    if ($nilaibayar == "") {
        $nilaibayar = "0";
    }

    $blmbayar = $databukti["blmbayar"];
    $idsuplier = $databukti["idsuplier"];
    $ns = suplierShowOne($idsuplier);
    $suplier = $ns["suplier"];


    if ($ky->num_rows() == 0) {
        $Sukses = "T";
        $Pesan = "Gagal Posting, Belum ada Detail";
    } elseif ($nilaibayar == "0.00" || $nilaibayar == "" || $nilaibayar == "0") {
        $Sukses = "T";
        $Pesan = "Gagal Posting, Nominal Bayar Tidak Boleh Nol";
    } elseif (floatval($nilaibayar) > floatval($blmbayar)) {
        $Sukses = "T";
        $status = "O";
        $Pesan = "Gagal Posting, Nominal Bayar Tidak Boleh Melebihi Blm Bayar";
    } else {
        $dtbayar = $ky->result_array();
        $uangbayar = floatval($nilaibayar);

        $forbb["nobukti"]    = $databukti["nobukti"];
        $forbb["iddivisi"]   = $databukti["iddivisi"];
        $forbb["bulan"]      = $databukti["bulan"];
        $forbb["tahun"]      = $databukti["tahun"];
        $forbb["user"]       = ($mode == "new") ? $CI->session->userdata("username") : $databukti["useri"];
        $forbb["isdeleted"]  = 0;
        $forbb["created"]    = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]    = $databukti["temp_id"];
        $forbb["temp_idbeli"]    = 0;
        $forbb["controller"] = "BayarHutang";
        $forbb["scope"]           = "hq";
        $forbb["tglposting"]      = $databukti["tglvaluta"]; // date("Y-m-d");
        $forbb["mode"]      = $mode; // date("Y-m-d");

        foreach ($dtbayar as $by) {

            $iddet = $by["id"];
            $nobuktibeli = $by["nobuktibeli"];

            if ($uangbayar <= 0) {
                break;
            }

            if ($mode == "new") {
                $iddet = $by["id"];
                $nobuktibeli = $by["nobuktibeli"];
                $xsdhbayar = floatval($by["sdhbayar"]);
                $xblmbayar = floatval($by["blmbayar"]);

                if ($uangbayar > $xblmbayar) {
                    $yblmbayar  = 0;
                    $ysdhbayar  = $xsdhbayar + $xblmbayar;
                    $uangbayar -= $xblmbayar;
                    $yangdibayar = $xblmbayar;
                } else {
                    $yblmbayar = $xblmbayar - $uangbayar;
                    $ysdhbayar = $xsdhbayar + $uangbayar;
                    $yangdibayar = $uangbayar;
                    $uangbayar = 0;
                }

                $up["yangdibayar"] = $yangdibayar;
                $CI->db->where("id", $iddet);
                $CI->db->update("$tabeldetail", $up);

                $dtx["sdhbayar"] = $ysdhbayar;
                $dtx["blmbayar"] = $yblmbayar;
                $dtx["status"] = ($yblmbayar == 0) ? "C" : "I";

                $CI->db->where("nobukti", $nobuktibeli);
                $CI->db->update("t_pembelian", $dtx);
            } else {
                $yangdibayar = $by["yangdibayar"];
                $ysdhbayar = $by["sdhbayar"];
                $yblmbayar = $by["blmbayar"];
                // $dtx["sdhbayar"] = $ysdhbayar;
            }



            $bbhutang = $forbb;
            $bbhutang["idakun"]   = getAkunBB("hutDagang");
            $bbhutang["dk"]       = "1"; // 1=Debet , 2 = Kredit
            $bbhutang["nominal"]  = $yangdibayar;
            $bbhutang["uraian"]   = "Bayar Hutang Suplier Nobukti $nobuktibeli : " . $suplier;
            insertBukuBesar($bbhutang);

            $bbbayar = $forbb;
            $bbbayar["idakun"]   = $databukti["idakun"];
            $bbbayar["dk"]       = "2"; // 1=Debet , 2 = Kredit
            $bbbayar["nominal"]  = $yangdibayar;
            $bbbayar["uraian"]   = "Bayar Hutang Suplier Nobukti $nobuktibeli : " . $suplier;
            insertBukuBesar($bbbayar);

            $logsuplier["idsuplier"]     = $databukti["idsuplier"];
            $logsuplier["buktibeli"]     = $nobuktibeli;
            $logsuplier["buktibayar"]    = $databukti["nobukti"];
            $logsuplier["tgl"]           = $databukti["tglinvoice"];
            $logsuplier["iddivisi"]      = $databukti["iddivisi"];
            $logsuplier["total"]         = "";
            $logsuplier["pajak"]         = "";
            $logsuplier["grandtotal"]    = $yangdibayar;
            $logsuplier["jenis"]         = "BAYAR"; //TUNAI,KREDIT,BAYAR
            $logsuplier["created"]       = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
            $logsuplier["useri"]         = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
            $logsuplier["temp_id"]       = $databukti["temp_id"];
            $logsuplier["controller"]    = "Bayarhutang";
            $logsuplier["scope"]         = "hq";
            $logsuplier["sdhbayar"]      = $ysdhbayar;
            $logsuplier["blmbayar"]      = $yblmbayar;

            insertLogSuplier($logsuplier);
        }


        if ($mode == "new") {
            $CI->db->query("update $tabel set status='C' where temp_id=$temp_id");
        }



        $status = "C";
        $Pesan = "BerhasilPosting";

        // $log_input = array("bayarhutang",$temp_id,$status,$databukti["nobukti"],$databukti["modified"],NULL,NULL,0,'Y');
        $log_input = array(
            "transaksi" => "bayarhutang",
            "temp_id" => $temp_id,
            "status" => $status,
            "nobukti" => $databukti["nobukti"],
            "modified" => $databukti["modified"],
            "timeretur" => NULL,
            "nobuktiretur" => NULL,
            "temp_idbeli" => 0,
            "sdheksekusi" => 'Y',
            "bulan" => $databukti["bulan"],
            "tahun" => $databukti["tahun"],
            "waktu_eksekusi" => date("Y-m-d H:i:s")
        );
        //save_log_input($log_input);
    }

    return array("Pesan" => $Pesan, "Sukses" => $Sukses, "status" => $status);
}
function postingSetorKas($temp_id, $mode)
{
    $tabel = "t_setorkas";
    $tabeldetail = "t_setorkasdet";
    $Sukses = "Y";
    $CI = &get_instance();

    $databukti = $CI->db->query("select *,date(modified) as tanggalposting,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan,date(modified) as tanggal from $tabel where temp_id=$temp_id")->row_array();
    $status = $databukti["status"];
    if ($status == "C" && $mode == 'new') {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }

    $forbb["nobukti"]       = $databukti["nobukti"];
    $forbb["iddivisi"]      = $databukti["iddivisi"];
    $forbb["bulan"]         = $databukti["bulan"];
    $forbb["tahun"]         = $databukti["tahun"];
    $forbb["user"]          = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
    $forbb["isdeleted"]     = 0;
    $forbb["created"]       = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
    $forbb["temp_id"]       = $databukti["temp_id"];
    $forbb["temp_idbeli"]       = 0;
    $forbb["controller"]    = "Setorkas";
    $forbb["scope"]         = "hq";
    $forbb["tglposting"]    = ($mode == "new") ? date("Y-m-d") : $databukti["tanggalposting"];
    $forbb["mode"]      = $mode; // date("Y-m-d");

    $bank                 = $forbb;
    $bank["idakun"]       = $databukti["idakun"];
    $bank["dk"]           = "1";
    $bank["nominal"]      = $databukti["grandtotal"];
    $bank["uraian"]       = "Setor Kas - " . $databukti["ket"];
    insertBukuBesar($bank);

    $kaspenjualan                 = $forbb;
    $kaspenjualan["idakun"]       = getAkunBB("kas");
    $kaspenjualan["dk"]           = "2";
    $kaspenjualan["nominal"]      = $databukti["grandtotal"];
    $kaspenjualan["uraian"]       = "Setor Kas - " . $databukti["ket"];
    insertBukuBesar($kaspenjualan);
    if ($mode == "new") {
        postStatus("$tabel", $temp_id, "status", "C");
    }

    $Pesan = "Berhasil";
    $Status = "C";

    $log_input = array("setorkas", $temp_id, $Status, $databukti["nobukti"], $databukti["modified"], NULL, NULL, 0, 'Y');
    $log_input = array(
        "transaksi" => "setorkas",
        "temp_id" => $temp_id,
        //   "status"=>$Status,
        "nobukti" => $databukti["nobukti"],
        "modified" => $databukti["modified"],
        "timeretur" => NULL,
        "nobuktiretur" => NULL,
        "temp_idbeli" => 0,
        "sdheksekusi" => 'Y',
        "tahun" => $databukti["tahun"],
        "bulan" => $databukti["bulan"],
        "waktu_eksekusi" => date("Y-m-d H:i:s")
    );
    //save_log_input($log_input);

    return array("Pesan" => $Pesan, "Status" => $Status, "Sukses" => $Sukses);
}

function postingSetorKasOutlet($temp_id, $mode)
{
    $CI = &get_instance();

    $CI->db->trans_begin();
    $tabel = "t_setorkasoutlet";
    $tabeldetail = "t_setorkasoutletdet";
    $Sukses = "Y";
    

    $idakunsetoran = "";
    $idakunkas    = "";

    $databukti = $CI->db->query("select *,date(modified) as tanggalposting,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan,date(modified) as tanggal from $tabel where temp_id=$temp_id")->row_array();
    $status = $databukti["status"];

    if ($status == "C" && $mode == 'new') {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }

    $forbboutlet["nobukti"]       = $databukti["nobukti"];
    $forbboutlet["iddivisi"]      = $databukti["iddivisi"];
    $forbboutlet["bulan"]         = $databukti["bulan"];
    $forbboutlet["tahun"]         = $databukti["tahun"];
    $forbboutlet["user"]          = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
    $forbboutlet["isdeleted"]     = 0;
    $forbboutlet["created"]       = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
    $forbboutlet["temp_id"]       = $databukti["temp_id"];
    $forbboutlet["temp_idbeli"]   = 0;
    $forbboutlet["controller"]    = "Setorkasoutlet";
    $forbboutlet["scope"]         = "hq";
    $forbboutlet["tglposting"]    = ($mode == "new") ? date("Y-m-d") : $databukti["tanggalposting"];
    $forbboutlet["mode"]      = $mode; // date("Y-m-d");

    $iddivisi     = $databukti["iddivisi"];
    $namaoutlet   = getDivisiById($iddivisi);

    $tanggal      = tglX2Indonesia($databukti["tglinvoice"]);

    $cekKasOutlet = getKasOutlet($iddivisi);
    $Sukses       = $cekKasOutlet["Sukses"];
    $Pesan        = $cekKasOutlet["Pesan"];
    $idakunkas    = $cekKasOutlet["idakunkas"];

    if($Sukses=="Y"){
        $setoranUntungOutlet  = getSetoranOutlet($iddivisi);
        $Sukses               = $setoranUntungOutlet["Sukses"];
        $Pesan                = $setoranUntungOutlet["Pesan"];
        $idakunsetoran        = $setoranUntungOutlet["idakunsetoran"];
    }

    /*

    URutan Posting : 
    OUTLET :
    1. Hutang Stok Produksi (D) HPP Stok PRoduksi 
    2. Hutang Stok Non Produksi (D) HPP Stok Non Produksi 
    3. Kas Outlet (K) Total Jual 
    4. Setoran Keuntungan Outlet 1 (D) Laba
       -->  $cekKasOutlet = getKasOutlet($iddivisi);
            $Sukses       = $cekKasOutlet["Sukses"];
            $Pesan        = $cekKasOutlet["Pesan"];
            $idakunkas    = $cekKasOutlet["idakunkas"];

    5. update status C, update penjualanoutlet sdhsetor = "C"

    */

    $totalHPProduksi     = $databukti["totalHPProduksi"];
    $totalHPPNonProduksi = $databukti["totalHPPNonProduksi"];
    $totallaba           = $databukti["totallaba"];
    $totaljual           = $databukti["totaljual"];
    
    if($Sukses=="Y"){
        /* Outlet */
        $hsp_outlet                 = $forbboutlet;
        $hsp_outlet["idakun"]       = getAkunBB("hutangStokProduksi");
        $hsp_outlet["dk"]           = "1";
        $hsp_outlet["nominal"]      = $totalHPProduksi;
        $hsp_outlet["uraian"]       = "Pembayaran Hut.Produksi dari $namaoutlet ke Kantor Pusat Tanggal $tanggal";
        insertBukuBesar($hsp_outlet);

        $hsnp_outlet                 = $forbboutlet;
        $hsnp_outlet["idakun"]       = getAkunBB("hutangStokNonProduksi");
        $hsnp_outlet["dk"]           = "1";
        $hsnp_outlet["nominal"]      = $totalHPPNonProduksi;
        $hsnp_outlet["uraian"]       = "Pembayaran Hut.Non Produksi dari $namaoutlet ke Kantor Pusat Tanggal $tanggal";
        insertBukuBesar($hsnp_outlet);

        $setorUntungOutlet                 = $forbboutlet;
        $setorUntungOutlet["idakun"]       = $idakunsetoran;
        $setorUntungOutlet["dk"]           = "1";
        $setorUntungOutlet["nominal"]      = $totallaba;
        $setorUntungOutlet["uraian"]       = "Setoran Keuntungan dari $namaoutlet ke Kantor Pusat Tanggal $tanggal";
        insertBukuBesar($setorUntungOutlet);

        $setorKas                 = $forbboutlet;
        $setorKas["idakun"]       = $idakunkas;
        $setorKas["dk"]           = "2";
        $setorKas["nominal"]      = $totaljual;
        $setorKas["uraian"]       = "Setoran Penjualan dari $namaoutlet ke Kantor Pusat Tanggal $tanggal";
        insertBukuBesar($setorKas);

        /* --- Kantor Pusat -- */

        $ididivisi_kantorpusat = getIdDivisiKantorPusat();
        $forbbkantorpusat = $forbboutlet;
        $forbbkantorpusat["iddivisi"] = $ididivisi_kantorpusat;

        $hsp_kantorpusat                 = $forbbkantorpusat;
        $hsp_kantorpusat["idakun"]       = getAkunBB("piutangOutletStokProduksi");
        $hsp_kantorpusat["dk"]           = "2";
        $hsp_kantorpusat["nominal"]      = $totalHPProduksi;
        $hsp_kantorpusat["uraian"]       = "Pelunasan Piutang Stok Produksi dari $namaoutlet ke Kantor Pusat Tanggal $tanggal";
        insertBukuBesar($hsp_kantorpusat);

        $hsnp_kantorpusat                 = $forbbkantorpusat;
        $hsnp_kantorpusat["idakun"]       = getAkunBB("piutangOutletStokNonProduksi");
        $hsnp_kantorpusat["dk"]           = "2";
        $hsnp_kantorpusat["nominal"]      = $totalHPPNonProduksi;
        $hsnp_kantorpusat["uraian"]       = "Pelunasan Piutang Stok Non Produksi dari $namaoutlet ke Kantor Pusat Tanggal $tanggal";
        insertBukuBesar($hsnp_kantorpusat);

        $setorUntungOutlet                 = $forbbkantorpusat;
        $setorUntungOutlet["idakun"]       = $idakunsetoran;
        $setorUntungOutlet["dk"]           = "2";
        $setorUntungOutlet["nominal"]      = $totallaba;
        $setorUntungOutlet["uraian"]       = "Setoran Keuntungan dari $namaoutlet ke Kantor Pusat Tanggal $tanggal";
        insertBukuBesar($setorUntungOutlet);

        $setorKas                 = $forbbkantorpusat;
        $setorKas["idakun"]       = $idakunkas;
        $setorKas["dk"]           = "1";
        $setorKas["nominal"]      = $totaljual;
        $setorKas["uraian"]       = "Setoran Penjualan dari $namaoutlet ke Kantor Pusat Tanggal $tanggal";
        insertBukuBesar($setorKas);
        //update status C 

        $dtdetail = $CI->db->query("select * from $tabeldetail where isdeleted=0 and temp_id=$temp_id")->result_array();
        foreach($dtdetail as $dtl){
            $temp_idjual = $dtl["temp_idjual"];
            $CI->db->query("update t_penjualanoutlet set ytsetor='C' where temp_id=$temp_idjual");
        }

        $CI->db->query("update $tabel set status='C' where temp_id=$temp_id");

        //buat bukti setor ke bank, divisi kantor pusat 
        $nobukti_sb = getNobuktiNew("SB", $ididivisi_kantorpusat);
        $data = [];
       
        $data["iddivisi"]       = $ididivisi_kantorpusat;
        $data["nobukti"]        = $nobukti_sb;
        $data['isdeleted']      = 0;
        $data['useri']          = $databukti["useri"];;
        $data['iduseri']        = $databukti["iduseri"];
        $data['created']        = date('Y-m-d H:i:s');
        $data["status"]         = "O";
        $data["temp_id"]        = cek_id();
        $data["tanggal"]        = date("Y-m-d");
        $data["tglinvoice"]     = date("Y-m-d");
        $data["idakunkas"]      = $idakunkas;
        $data["nominalsetor"]   = $totaljual;
        $data["nobuktisetorkas"]   = $databukti["nobukti"];
        $data["iddivisi_dari"]  = $databukti["iddivisi"];
        $data["iddivisi_ke"]    = $ididivisi_kantorpusat;
        $data["tgl_setorkasoutlet"]  = date("Y-m-d");
        // $data["ket"]            = "Setoran Kas Tanggal ".tglX2Indonesia(date("Y-m-d"));

        $CI->db->set('id', 'UUID()', false);
        $CI->db->insert("t_setorbank", $data);


        //selesai buat menu

        $Pesan = "Berhasil";
        $Status = "C";

        $CI->db->trans_commit();

    }

    return array("Pesan" => $Pesan, "Status" => $Status, "Sukses" => $Sukses);
}

function postingSetorBank($temp_id, $mode)
{
    $CI = &get_instance();

    $CI->db->trans_begin();
    $tabel = "t_setorbank";
    $Sukses = "Y";
    
    $idakunsetoran = "";
    $idakunkas    = "";

    $databukti = $CI->db->query("select *,date(modified) as tanggalposting,YEAR(tgl_setorbank) as tahun,MONTH(tgl_setorbank) as bulan,date(modified) as tanggal from $tabel where temp_id=$temp_id")->row_array();
    $status = $databukti["status"];

    if ($status == "C" && $mode == 'new') {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }

    $forbb["nobukti"]       = $databukti["nobukti"];
    $forbb["iddivisi"]      = $databukti["iddivisi"];
    $forbb["bulan"]         = $databukti["bulan"];
    $forbb["tahun"]         = $databukti["tahun"];
    $forbb["user"]          = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
    $forbb["isdeleted"]     = 0;
    $forbb["created"]       = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
    $forbb["temp_id"]       = $databukti["temp_id"];
    $forbb["temp_idbeli"]   = 0;
    $forbb["controller"]    = "Setorbank";
    $forbb["scope"]         = "hq";
    $forbb["tglposting"]    = $databukti["tgl_setorbank"];
    $forbb["mode"]      = $mode; // date("Y-m-d");

    $iddivisi     = $databukti["iddivisi"];
    $idoutlet     = $databukti["iddivisi_dari"];
    $nobuktisetorkas = $databukti["nobuktisetorkas"];
    $namaoutlet   = getDivisiById($idoutlet);

    $idakunkas    = $databukti["idakunkas"];
    $idakunbank   = $databukti["idakunbank"];
    $nominalsetor = $databukti["nominalsetor"];
    $ket          = "Setor ke Bank Dari Setoran Kas Outlet $namaoutlet nobukti $nobuktisetorkas";

    $tanggal      = tglX2Indonesia($databukti["tglinvoice"]);

    $cekKasOutlet = getKasOutlet($iddivisi);
    $Sukses       = $cekKasOutlet["Sukses"];
    $Pesan        = $cekKasOutlet["Pesan"];
    $idakunkas    = $cekKasOutlet["idakunkas"];
    
       
    $bbkas                 = $forbb;
    $bbkas["idakun"]       = $idakunkas;
    $bbkas["dk"]           = "2";
    $bbkas["nominal"]      = $nominalsetor;
    $bbkas["uraian"]       = $ket;
    insertBukuBesar($bbkas);

    $bbbank                 = $forbb;
    $bbbank["idakun"]       = $idakunbank;
    $bbbank["dk"]           = "1";
    $bbbank["nominal"]      = $nominalsetor;
    $bbbank["uraian"]       = $ket;
    insertBukuBesar($bbbank);

        //update status C 
        $CI->db->query("update $tabel set status='C' where temp_id=$temp_id");

        $Pesan = "Berhasil";
        $Status = "C";

        $CI->db->trans_commit();


    return array("Pesan" => $Pesan, "Status" => $Status, "Sukses" => $Sukses);
}
function postingBankKeluar($temp_id, $mode)
{
    $CI = &get_instance();
    $tabel = "t_bankkeluar";
    $tabeldetail = "t_bankkeluardet";
    $Sukses = "Y";

    $databukti = $CI->db->query("select *,ifnull(tglvaluta,'') tglvalutanew,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan,date(modified) as tanggal from $tabel where temp_id=$temp_id")->row_array();

    $status = $databukti["status"];
    if ($status == "C" && $mode == 'new') {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }
    //cek sdh ada detail belum.
    $ky = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 ");
    if ($ky->num_rows() == 0) {
        $Sukses = "T";
        $Pesan = "Gagal Posting, Belum ada Detail";
    } else {

        $forbb["nobukti"]       = $databukti["nobukti"];
        $forbb["iddivisi"]      = $databukti["iddivisi"];
        $forbb["bulan"]      = $databukti["bulan"];
        $forbb["tahun"]      = $databukti["tahun"];
        $forbb["user"]          = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
        $forbb["isdeleted"]     = 0;
        $forbb["created"]       = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]       = $databukti["temp_id"];
        $forbb["temp_idbeli"]       = 0;
        $forbb["controller"]    = "Bankkeluar";
        $forbb["scope"]         = "hq";
        $forbb["tglposting"]    = ($databukti["tglvalutanew"] == "") ? $databukti["modified"] : $databukti["tglvaluta"]; // date("Y-m-d");
        //   $forbb["tglposting"]    = $databukti["tglvaluta"];// date("Y-m-d");
        $forbb["mode"]      = $mode; // date("Y-m-d");



        $dtdetail = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0")->result_array();

        foreach ($dtdetail as $dl) {

            $kas                 = [];
            $kas                 = $forbb;
            $kas["idakun"]       = $databukti["idakun"];
            $kas["dk"]           = "2";
            $kas["nominal"]      = $dl["grandtotal"];
            $kas["uraian"]       = $dl["ket"];
            insertBukuBesar($kas);


            $detbiaya = [];
            $detbiaya = $forbb;
            $idsubakun = $dl["idsubakun"];
            $nominal   = $dl["grandtotal"];
            $ket       = $dl["ket"];

            $detbiaya["idakun"]    = $idsubakun;
            $detbiaya["dk"]           = "1";
            $detbiaya["nominal"]      = $nominal;
            $detbiaya["uraian"]       = $ket;
            insertBukuBesar($detbiaya);
        }

        if ($mode == "new") {
            postStatus("$tabel", $temp_id, "status", "C");
        }

        $Pesan = "Berhasil";
        $status = "C";

        //   $log_input = array("bankkeluar",$temp_id,$status,$databukti["nobukti"],$databukti["modified"],NULL,NULL,0,'Y');
        $log_input = array(
            "transaksi" => "bankkeluar",
            "temp_id" => $temp_id,
            "status" => $status,
            "nobukti" => $databukti["nobukti"],
            "modified" => $databukti["modified"],
            "timeretur" => NULL,
            "nobuktiretur" => NULL,
            "temp_idbeli" => 0,
            "sdheksekusi" => 'Y',
            "bulan" => $databukti["bulan"],
            "tahun" => $databukti["tahun"],
            "waktu_eksekusi" => date("Y-m-d H:i:s")
        );
        //save_log_input($log_input);





    }

    return array("Sukses" => $Sukses, "Pesan" => $Pesan, "status" => $status);
}
function postingKasKeluar($temp_id, $mode)
{
    $CI = &get_instance();
    $tabel = "t_kaskeluar";
    $tabeldetail = "t_kaskeluardet";
    $Sukses = "Y";
    $databukti = $CI->db->query("select *,ifnull(tglvaluta,'') tglvalutanew,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan,date(modified) as tanggal from $tabel where temp_id=$temp_id")->row_array();

    $status = $databukti["status"];
    if ($status == "C" && $mode == 'new') {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }
    //cek sdh ada detail belum.
    //   echo $CI->db->last_query();
    $ky = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 ");
    if ($ky->num_rows() == 0) {
        $Sukses = "T";
        $Pesan = "Gagal Posting, Belum ada Detail";
    } else {

        $forbb["nobukti"]       = $databukti["nobukti"];
        $forbb["iddivisi"]      = $databukti["iddivisi"];
        $forbb["bulan"]      = $databukti["bulan"];
        $forbb["tahun"]      = $databukti["tahun"];
        $forbb["user"]          = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
        $forbb["isdeleted"]     = 0;
        $forbb["created"]       = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]       = $databukti["temp_id"];
        $forbb["temp_idbeli"]       = 0;
        $forbb["controller"]    = "Kaskeluar";
        $forbb["scope"]         = "hq";
        $tglposting = ($databukti["tglvalutanew"] == "") ? $databukti["tglinvoice"] : $databukti["tglvalutanew"];
        // echo "ini 151 $tglposting";
        $forbb["tglposting"]    = $tglposting;
        $forbb["mode"]      = $mode; // date("Y-m-d");



        $dtdetail = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0")->result_array();

        foreach ($dtdetail as $dl) {

            $kas                 = [];
            $kas                 = $forbb;
            $kas["idakun"]       = $databukti["idakun"];
            $kas["dk"]           = "2";
            $kas["nominal"]      = $dl["grandtotal"];
            $kas["uraian"]       = $dl["ket"];

            insertBukuBesar($kas);


            $detbiaya = [];
            $detbiaya = $forbb;
            $idsubakun = $dl["idsubakun"];
            $nominal   = $dl["grandtotal"];
            $ket       = $dl["ket"];

            $detbiaya["idakun"]    = $idsubakun;
            $detbiaya["dk"]           = "1";
            $detbiaya["nominal"]      = $nominal;
            $detbiaya["uraian"]       = $ket;
            insertBukuBesar($detbiaya);
        }

        if ($mode == "new") {
            postStatus("$tabel", $temp_id, "status", "C");
        }

        $Pesan = "Berhasil";
        // $Sukses = "T";
        $status = "C";

        // $log_input = array("bankkeluar",$temp_id,$status,$databukti["nobukti"],$databukti["modified"],NULL,NULL,0,'Y');
        $log_input = array(
            "transaksi" => "bankkeluar",
            "temp_id" => $temp_id,
            "status" => $status,
            "nobukti" => $databukti["nobukti"],
            "modified" => $databukti["modified"],
            "timeretur" => NULL,
            "nobuktiretur" => NULL,
            "temp_idbeli" => 0,
            "sdheksekusi" => 'Y',
            "bulan" => $databukti["bulan"],
            "tahun" => $databukti["tahun"],
            "waktu_eksekusi" => date("Y-m-d H:i:s")
        );
        //save_log_input($log_input);

        return array("Pesan" => $Pesan, "status" => $status, "Sukses" => $Sukses);
    }
}
function postingFeeTeam($temp_id, $mode)
{
    $CI = &get_instance();
    $tabel = "t_feeteam";
    $tabeldetail = "t_feeteamdet";
    $Sukses = "Y";
    $databukti = $CI->db->query("select *,ifnull(tglvaluta,'') tglvalutanew,YEAR(tglinvoice) as tahun,
                    MONTH(tglinvoice) as bulan,date(modified) as tanggal from $tabel where temp_id=$temp_id")->row_array();

    $status = $databukti["status"];
    if ($status == "C" && $mode == 'new') {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }
    //cek sdh ada detail belum.
    //   echo $CI->db->last_query();
    $ky = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 ");
    if ($ky->num_rows() == 0) {
        $Sukses = "T";
        $Pesan = "Gagal Posting, Belum ada Detail";
    } else {

        $forbb["nobukti"]       = $databukti["nobukti"];
        $forbb["iddivisi"]      = $databukti["iddivisi"];
        $forbb["bulan"]         = $databukti["bulan"];
        $forbb["tahun"]         = $databukti["tahun"];
        $forbb["user"]          = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
        $forbb["isdeleted"]     = 0;
        $forbb["created"]       = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]       = $databukti["temp_id"];
        $forbb["temp_idbeli"]       = 0;
        $forbb["controller"]    = "Feeteam";
        $forbb["scope"]         = "hq";
        $tglposting = ($databukti["tglvalutanew"] == "") ? $databukti["modified"] : $databukti["tglvalutanew"];
        // echo "ini 151 $tglposting";
        $forbb["tglposting"]    = $tglposting;
        $forbb["mode"]      = $mode; // date("Y-m-d");



        $dtdetail = $CI->db->query("select a.*,b.nama as team from $tabeldetail a 
    left join m_team b on a.idteam=b.id where a.temp_id=$temp_id and a.isdeleted=0")->result_array();

        foreach ($dtdetail as $dl) {
            $iddetail = $dl["id"];
            $idteam = $dl["idteam"];
            $team   = $dl["team"];
            $ket    = $databukti["ket"];
            $ket2    = $team . ", " . $ket;

            $nominal = $dl["grandtotal"];

            $kredit                 = [];
            $kredit                 = $forbb;
            $kredit["idakun"]       = $databukti["idakun"];
            $kredit["dk"]           = "2";
            $kredit["nominal"]      = $nominal;
            $kredit["uraian"]       = $ket2;

            insertBukuBesar($kredit);


            $debet = [];
            $debet = $forbb;
            $idakunbiaya = $databukti["idakunbiaya"];

            $debet["idakun"]       = $idakunbiaya;
            $debet["dk"]           = "1";
            $debet["nominal"]      = $nominal;
            $debet["uraian"]       = $ket2;
            insertBukuBesar($debet);

            $log_team               = [];
            $log_team["idteam"]     = $idteam;
            $log_team["iddetail"]   = $iddetail;
            $log_team["nobukti"]    = $databukti["nobukti"];
            $log_team["tgl"]        = ($mode == "new") ? date("Y-m-d") : $databukti["tglretur"];
            $log_team["nominal"]    = $nominal;
            $log_team["iddivisi"]   = $databukti["iddivisi"];
            $log_team["created"]    = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeretur"];
            $log_team["useri"]      = $databukti["useri"];
            $log_team["temp_id"]    = $databukti["temp_id"];
            $log_team["controller"] = "Feeteam";
            $log_team["scope"]      = "hq";
            $log_team["dk"]         = "1"; //saat posting 2 ubah ke 1
            $log_team["ket"]        = $ket2;
            $log_team["isdeleted"]  = 0;

            $CI->db->insert("log_team", $log_team);

            $iddivisi = $databukti["iddivisi"];

            $bulan = ($mode == "new") ? date("m") : $databukti["bulanretur"];
            $tahun = ($mode == "new") ? date("Y") : $databukti["tahunretur"];

            updateTeamBulanan($idteam, $iddivisi, $bulan, $tahun);

            //masuk log 
        }

        if ($mode == "new") {
            postStatus("$tabel", $temp_id, "status", "C");
        }

        $Pesan = "Berhasil";
        // $Sukses = "T";
        $status = "C";

        // $log_input = array("bankkeluar",$temp_id,$status,$databukti["nobukti"],$databukti["modified"],NULL,NULL,0,'Y');
        $log_input = array(
            "transaksi" => "bankkeluar",
            "temp_id" => $temp_id,
            "status" => $status,
            "nobukti" => $databukti["nobukti"],
            "modified" => $databukti["modified"],
            "timeretur" => NULL,
            "nobuktiretur" => NULL,
            "temp_idbeli" => 0,
            "sdheksekusi" => 'Y',
            "bulan" => $databukti["bulan"],
            "tahun" => $databukti["tahun"],
            "waktu_eksekusi" => date("Y-m-d H:i:s")
        );
        //save_log_input($log_input);

        return array("Pesan" => $Pesan, "status" => $status, "Sukses" => $Sukses);
    }
}
function postingJurnalMemo($temp_id, $mode)
{
    $CI = &get_instance();
    $tabel = "t_jurnalmemo";
    $tabeldetail = "t_jurnalmemodet";
    $Sukses = "Y";
    $databukti = $CI->db->query("select *,ifnull(tglvaluta,'') as tglvalutanew,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan,date(modified) as tanggal from $tabel where temp_id=$temp_id")->row_array();

    $status = $databukti["status"];
    if ($status == "C" && $mode == 'new') {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }

    $forbb["nobukti"]       = $databukti["nobukti"];
    $forbb["iddivisi"]      = $databukti["iddivisi"];
    $forbb["bulan"]      = $databukti["bulan"];
    $forbb["tahun"]      = $databukti["tahun"];
    $forbb["user"]          = ($mode == "new") ?  $CI->session->userdata("username") : $databukti["modified"];
    $forbb["isdeleted"]     = 0;
    $forbb["created"]       = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
    $forbb["temp_id"]       = $databukti["temp_id"];
    $forbb["temp_idbeli"]       = 0;
    $forbb["controller"]    = "Jurnalmemo";
    $forbb["scope"]         = "hq";
    $forbb["tglposting"]    = ($databukti["tglvalutanew"] == "") ? $databukti["modified"] : $databukti["tglvaluta"]; // date("Y-m-d");
    // $forbb["tglposting"]    = $databukti["tglvaluta"];//date("Y-m-d");
    $forbb["mode"]      = $mode; // date("Y-m-d");



    $dtdetail = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0");

    // echo "ini jumlah detail ".$dtdetail->num_rows();
    foreach ($dtdetail->result_array() as $dl) {
        $detbiaya = [];
        $detbiaya = $forbb;
        $idsubakun = $dl["idsubakun"];
        $nominal = $dl["grandtotal"];
        $ket = $dl["ket"];
        $dk = $dl["dk"];

        $detbiaya["idakun"]       = $idsubakun;
        $detbiaya["dk"]           = $dk;
        $detbiaya["nominal"]      = $nominal;
        $detbiaya["uraian"]       = $ket;
        insertBukuBesar($detbiaya);
    }

    if ($mode == "new") {
        postStatus("$tabel", $temp_id, "status", "C");
    }

    $Pesan = "Berhasil";
    $status = "C";

    // $log_input = array("jurnalmemo",$temp_id,$status,$databukti["nobukti"],$databukti["modified"],NULL,NULL,0,'Y');
    $log_input = array(
        "transaksi" => "jurnalmemo",
        "temp_id" => $temp_id,
        "status" => $status,
        "nobukti" => $databukti["nobukti"],
        "modified" => $databukti["modified"],
        "timeretur" => NULL,
        "nobuktiretur" => NULL,
        "temp_idbeli" => 0,
        "sdheksekusi" => 'Y',
        "bulan" => $databukti["bulan"],
        "tahun" => $databukti["tahun"],
        "waktu_eksekusi" => date("Y-m-d H:i:s")
    );
    //save_log_input($log_input);

    $hasil = array("Pesan" => $Pesan, "status" => $status, "Sukses" => $Sukses);
    return $hasil;
}

function postingReturJual($Sukses, $temp_id, $mode)
{
    $tabel = "t_penjualan";
    $tabeldetail = "t_penjualandet";
    $CI = &get_instance();
    $Sukses = "Y";
    $Pesan  = "Awal";

    $databukti = $CI->db->query("select *,date(timeretur) as tglretur,month(timeretur) as bulanretur,year(timeretur) as tahunretur from $tabel where temp_id=$temp_id")->row_array();

    $status = $databukti["status"];

    if ($status == "R" && $mode == "new") {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }
    // echo $CI->db->last_query();
    // $detail = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0")->result_array();

    $sdhbayarservice_charge = $databukti["sdhbayarservice_charge"];
    $status = $databukti["status"];
    $idbayar = $databukti["idbayar"];
    $nobukti = $databukti["nobukti"];
    // $carabayar = cekBayar($idbayar);
    $ketentuan_input = getKetentuanInput();
    $ytjasa = $ketentuan_input["ytjasa"];


    if ($mode == "new") {
        if ($Sukses == "Y") {
            if ($status != "I" && $status != "C") {
                $Sukses = "T";
                $Pesan = "Status $status, Retur Gagal, Status Bukan I atau C";
            }
        }
    }

    if ($mode == "new") {
        if ($Sukses == "Y") {
            if ($status == "R") {
                $Sukses = "T";
                $Pesan = "Retur Gagal, Sudah di Retur";
            }
        }
    }
    if ($mode == "new") {
        if ($Sukses == "Y") {
            if ($sdhbayarservice_charge == "C") {
                $Sukses = "T";
                $Pesan = "Retur Gagal sudah dilakukan Bayar Service Charge";
            }
        }
    }
    if ($mode == "new") {
        if ($Sukses == "Y") {
            $cek1 = $CI->db->query("select * from $tabeldetail where sdhbayarjasaorang='C' and temp_id=$temp_id and isdeleted=0")->num_rows();
            if ($cek1 > 0) {
                $Sukses = "T";
                $Pesan = "Retur Gagal, Sudah ada Pembayaran Jasa";
            }
        }
    }
    if ($mode == "new") {
        if ($Sukses == "Y") {
            $cek1 = $CI->db->query("select * from $tabeldetail where sdhbayarbon='C' and temp_id=$temp_id and isdeleted=0")->num_rows();
            if ($cek1 > 0) {
                $Sukses = "T";
                $Pesan = "Retur Gagal, Sudah ada Pembayaran Kitchen";
            }
        }
    }
    if ($mode == "new") {
        if ($Sukses == "Y") {
            $cek1 = $CI->db->query("select * from $tabeldetail where sdhbayarspv='C' and temp_id=$temp_id and isdeleted=0")->num_rows();
            if ($cek1 > 0) {
                $Sukses = "T";
                $Pesan = "Retur Gagal, Sudah ada Pembayaran SPV";
            }
        }
    }
    if ($mode == "new") {
        if ($Sukses == "Y") {
            $cek1 = $CI->db->query("select * from $tabeldetail where sdhbayarkantor='C' and temp_id=$temp_id and isdeleted=0")->num_rows();
            if ($cek1 > 0) {
                $Sukses = "T";
                $Pesan = "Retur Gagal, Sudah ada Pembayaran Komisi Karyawan";
            }
        }
    }
    if ($mode == "new") {
        if ($Sukses == "Y") {
            $cek1 = $CI->db->query("select * from $tabeldetail where sdhbayarkantor='C' and temp_id=$temp_id and isdeleted=0")->num_rows();
            if ($cek1 > 0) {
                $Sukses = "T";
                $Pesan = "Retur Gagal, Sudah ada Pembayaran Komisi Karyawan";
            }
        }
    }

    // if($mode=="new"){
    //     if ($Sukses == "Y") {
    //         if ($carabayar == "KREDIT") {
    //             //cek sudah ada pembayaran piutangnya belum?
    //             $sdhpelunasan = $CI->db->query("select a.* from t_pelunasandet a left join t_pelunasan b on a.temp_id=b.temp_id
    //                             where a.nobuktijual='$nobukti' and b.status='C'")->num_rows();
    //             if ($sdhpelunasan > 0) {
    //                 $Sukses = "T";
    //                 $Pesan = "Retur Gagal, Sudah ada Pelunasan Piutang";
    //             }
    //         }
    //     }

    // }


    $iddivisi = $databukti["iddivisi"];
    //data pelangagn
    $idpelanggan = $databukti["idpelanggan"];
    $dtpelanggan = getInfoPelanggan($idpelanggan);
    $pelanggan = $dtpelanggan["kode"] . " - " . $dtpelanggan["namalengkap"];

    $rekapTotal = rekapTotalPenjualan($tabel, $tabeldetail, $temp_id);
    $sdhbayar = $rekapTotal["sdhbayar"];
    $blmbayar = $rekapTotal["blmbayar"];

    if ($Sukses == "Y") {
        // TODO Update Detail
        $timeretur = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeretur"];
        $userretur = ($mode == "new") ? $CI->session->userdata("username") : $databukti["userr"];

        if ($mode == "new") {
            $CI->db->query("update $tabeldetail set status='R' where temp_id=$temp_id and isdeleted=0");
            $CI->db->query("update $tabel set status='R',timeretur='$timeretur',userr='$userretur',sdhbayarservice_charge='R' where temp_id=$temp_id and isdeleted=0");
        }

        //TODO default variable
        $idbayar = $databukti["idbayar"]; //$CI->input->post("idbayar");
        $bayar   = cekBayar($idbayar);
        $ytpajak = $databukti["ytpajak"];

        $total = $databukti["total"];
        $totalbarang = $databukti["totalbarang"];
        $totalbarangbon = $databukti["totalbarangbon"];
        $totaljasa = $databukti["totaljasa"];
        $totaljasaorang = $databukti["totaljasaorang"];
        $nobukti = $databukti["nobukti"];

        $potonganpenjualan = $databukti["potonganpenjualan"];
        $service_charge    = $databukti["service_charge"];
        $pajak             = $databukti["pajak"];
        $grandtotal   = $databukti["grandtotal"] + $databukti["potonganpenjualan"];
        $ongkoskirim  = $databukti["ongkoskirim"];
        $ongkospotong = $databukti["ongkospotong"];
        $grandakhir   = $databukti["grandakhir"];

        // TODO FOR BB

        $forbb["tglposting"] = ($mode == "new") ? date("Y-m-d") : $databukti["tglretur"];
        $forbb["nobukti"] = $databukti["nobukti"];
        $forbb["iddivisi"] = $databukti["iddivisi"];
        $forbb["bulan"]      = $databukti["bulanretur"];
        $forbb["tahun"]      = $databukti["tahunretur"];
        $forbb["user"] = ($mode == "new") ? $CI->session->userdata("username") : $databukti["userr"];
        $forbb["isdeleted"] = 0;
        $forbb["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeretur"];
        $forbb["temp_id"] = $databukti["temp_id"];
        $forbb["temp_idbeli"] = 0;
        $forbb["controller"] = "Penjualanbarangjasa";
        $forbb["scope"] = "hq";
        $forbb["jenis"] = "jual";
        $forbb["mode"]      = $mode; // date("Y-m-d");
        $forbb["temp_idbeli"]      = 0; // date("Y-m-d");

        // echo "ini temp_id $temp_id masuk retur jual di buku besar <br>";

        // TODO 1=Debet , 2 = Kredit
        // TODO JIKA PAJAK          Sisi = 2 lawannya kas/piutang/edc

        if ($ytpajak == "Y") {
            $bbpajak = $forbb;
            $bbpajak["idakun"] = getAkunBB("ppnkeluaran");
            $bbpajak["dk"] = "1"; // Saat Posting 2 -> Diubah ke 1
            $bbpajak["nominal"] = $pajak;
            $bbpajak["uraian"] = "Retur PPN Penjualan $nobukti ke Pelanggan " . $pelanggan;
            insertBukuBesar($bbpajak);
        }

        // TODO JIKA ADAPOTONGAN       Sisi = 1 -> sama sama dengan kas/piutang/edc menambah sisi aktiva
        if ($potonganpenjualan > 0) {

            $bbpotongan = $forbb;
            $bbpotongan["idakun"] = getAkunBB("potonganpenjualan");
            $bbpotongan["dk"] = "2"; // Saat Posting 1 -> Diubah ke 2
            $bbpotongan["nominal"] = $potonganpenjualan;
            $bbpotongan["uraian"] = "Retur Potongan Penjualan $nobukti ke Pelanggan " . $pelanggan;
            insertBukuBesar($bbpotongan);
        }

        // TODO JIKA SERVICE CHARGE
        if ($service_charge > 0) {

            $serviceCharge = $forbb;
            $serviceCharge["idakun"] = getAkunBB("pendServiceCharge");
            $serviceCharge["dk"] = "1"; // Saat Posting 2 -> Diubah ke 1
            $serviceCharge["nominal"] = $service_charge;
            $serviceCharge["uraian"] = "Retur Service Charge $nobukti ke Pelanggan " . $pelanggan;
            insertBukuBesar($serviceCharge);

            //hutang service charge
            //hpp service charge
            //HPP Untuk SPV (HPP VS Hutang)
            $bbHtgServCharge = $forbb;
            $bbHtgServCharge["idakun"] = getAkunBB("hutangserviceCharge");
            $bbHtgServCharge["dk"] = "1"; // Saat Posting 2 -> Diubah ke 1
            $bbHtgServCharge["nominal"] = $service_charge;
            $bbHtgServCharge["uraian"] = "Retur Hutang Service Charge $nobukti ";
            insertBukuBesar($bbHtgServCharge);

            // TODO PERSEDIAAN BARANG - HPP

            $bbhppmami = $forbb;
            $bbhppmami["idakun"] = getAkunBB("hpp_komisi_servcharg");
            $bbhppmami["dk"] = "2"; // Saat Posting 1 -> Diubah ke 2
            $bbhppmami["nominal"] = $service_charge;
            $bbhppmami["uraian"] = "Retur Komisi Service Charge $nobukti ";
            insertBukuBesar($bbhppmami);
        }
        // TODO ONGKOS KIRIM   Sisi = 2  //pencatatan akun nominal
        if ($ongkoskirim > 0) {
            $bbongkir = $forbb;
            $bbongkir["idakun"] = getAkunBB("pendOngkosKirim");
            $bbongkir["dk"] = "1"; // Saat Posting 2 -> Diubah ke 1
            $bbongkir["nominal"] = $ongkoskirim;
            $bbongkir["uraian"] = "Retur Ongkos $nobukti Kirim " . $pelanggan;
            insertBukuBesar($bbongkir);
        }
        // TODO TUNAI -> KAS
        // TODO ONGKOS KIRIM   Sisi = 2  //pencatatan akun nominal
        if ($ongkospotong > 0) {
            $bbongkospotong = $forbb;
            $bbongkospotong["idakun"] = getAkunBB("pendOngkosPotong");
            $bbongkospotong["dk"] = "1"; // Saat Posting 2 -> Diubah ke 1
            $bbongkospotong["nominal"] = $ongkospotong;
            $bbongkospotong["uraian"] = "Retur Ongkos Potong $nobukti Kirim " . $pelanggan;
            insertBukuBesar($bbongkospotong);
        }
        // TODO TUNAI -> KAS

        $status = "R";

        if ($bayar == "TUNAI") {
            $akunbayar = getAkunBB("kas");
        } elseif ($bayar == "KREDIT") {
            $akunbayar = getAkunBB("piutangdagang");
            $status = "R";
        } elseif ($bayar == "EDC") {
            $akunbayar = $databukti["idakun_edc"];
        }

        $akunbayarkas = getAkunBB("kas");
        $akunbayaredc = $databukti["idakun_edc"];
        $akunpiutang  = getAkunBB("piutangdagang");
        $dgnDP         = $databukti["dgnDP"];



        if ($bayar == "TUNAI") {
            $bbbayar = $forbb;
            $bbbayar["idakun"] = $akunbayarkas;
            $bbbayar["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbbayar["nominal"] = $grandakhir;
            $bbbayar["uraian"] = "Retur Penjualan $nobukti ke Pelanggan " . $pelanggan;
            insertBukuBesar($bbbayar);
        } elseif ($bayar == "EDC") {
            if ($dgnDP == "Y") {
                //sdhbayar masuk edc 
                $bbbayar = $forbb;
                $bbbayar["idakun"] = $akunbayaredc;
                $bbbayar["dk"] = "2"; // 1=Debet , 2 = Kredit
                $bbbayar["nominal"] = $sdhbayar;
                $bbbayar["uraian"] = "Retur DP Penjualan $nobukti ke Pelanggan " . $pelanggan;
                insertBukuBesar($bbbayar);
                //blmbayar masuk piutang

                $bbbayar = $forbb;
                $bbbayar["idakun"] = $akunpiutang;
                $bbbayar["dk"] = "2"; // 1=Debet , 2 = Kredit
                $bbbayar["nominal"] = $blmbayar;
                $bbbayar["uraian"] = "Retur Piutang Blm Bayar Penjualan $nobukti ke Pelanggan " . $pelanggan;
                insertBukuBesar($bbbayar);
            } else {

                $bbbayar = $forbb;
                $bbbayar["idakun"] = $akunbayaredc;
                $bbbayar["dk"] = "2"; // 1=Debet , 2 = Kredit
                $bbbayar["nominal"] = $grandakhir;
                $bbbayar["uraian"] = "Retur Penjualan $nobukti ke Pelanggan " . $pelanggan;
                insertBukuBesar($bbbayar);
            }
        } elseif ($bayar == "KREDIT") {
            $timeretur = $databukti["timeretur"];
            $programlama = ($timeretur <= "2021-01-20") ? TRUE : FALSE;

            if (COMPANY_ID == "CITRA UTAMA" && $programlama) {
                $bbbayar = $forbb;
                $bbbayar["idakun"] = $akunpiutang;
                $bbbayar["dk"] = "2"; // 1=Debet , 2 = Kredit
                $bbbayar["nominal"] = $grandakhir;
                $bbbayar["uraian"] = "Retur Penjualan $nobukti ke Pelanggan " . $pelanggan;
                insertBukuBesar($bbbayar);
            } else {
                if ($dgnDP == "Y") {
                    //sdhbayar masuk edc 
                    $bbbayar = $forbb;
                    $bbbayar["idakun"] = $akunbayarkas;
                    $bbbayar["dk"] = "2"; // 1=Debet , 2 = Kredit
                    $bbbayar["nominal"] = $sdhbayar;
                    $bbbayar["uraian"] = "Retur DP Penjualan $nobukti ke Pelanggan " . $pelanggan;
                    insertBukuBesar($bbbayar);
                    //blmbayar masuk piutang

                    $bbbayar = $forbb;
                    $bbbayar["idakun"] = $akunpiutang;
                    $bbbayar["dk"] = "2"; // 1=Debet , 2 = Kredit
                    $bbbayar["nominal"] = $blmbayar;
                    $bbbayar["uraian"] = "Retur Piutang Blm Bayar Penjualan $nobukti ke Pelanggan " . $pelanggan;
                    insertBukuBesar($bbbayar);
                } else {

                    $bbbayar = $forbb;
                    $bbbayar["idakun"] = $akunpiutang;
                    $bbbayar["dk"] = "2"; // 1=Debet , 2 = Kredit
                    $bbbayar["nominal"] = $grandakhir;
                    $bbbayar["uraian"] = "Retur Penjualan $nobukti ke Pelanggan " . $pelanggan;
                    insertBukuBesar($bbbayar);
                }
            }
        }





        // $bbbayar = $forbb;
        // $bbbayar["idakun"] = $akunbayar;
        // $bbbayar["dk"] = "2"; // Saat Posting 1-> Diubah ke 2
        // $bbbayar["nominal"] = $grandakhir;
        // $bbbayar["uraian"] = "Retur Penjualan $nobukti ke Pelanggan " . $pelanggan;
        // insertBukuBesar($bbbayar);




        $bbbarang = $forbb;
        $bbbarang["idakun"] = getAkunBB("penjualan");
        $bbbarang["dk"] = "1"; // Saat Posting 2-> Diubah ke 1
        $bbbarang["nominal"] = $totalbarang; // $grandakhir;
        // $bbbarang["nominal"] = $grandakhir;
        $bbbarang["uraian"] = "Retur Penjualan $nobukti Barang ke Pelanggan " . $pelanggan;
        insertBukuBesar($bbbarang);

        $bbbarangbon = $forbb;
        $bbbarangbon["idakun"] = getAkunBB("penjualanBon");
        $bbbarangbon["dk"] = "1"; // Saat Posting 2-> Diubah ke 1
        $bbbarangbon["nominal"] = $totalbarangbon;
        $bbbarangbon["uraian"] = "Retur Penjualan $nobukti Kitchen ke Pelanggan " . $pelanggan;
        insertBukuBesar($bbbarangbon);

        if (COMPANY_ID == "BLESSCAFE") {
            $bbjasa = $forbb;
            $bbjasa["idakun"] = getAkunBB("penjualanJasa");
            $bbjasa["dk"] = "1"; // Saat Posting 2-> Diubah ke 1
            $bbjasa["nominal"] = $totaljasa;
            $bbjasa["uraian"] = "Retur Penjualan $nobukti Jasa ke Pelanggan " . $pelanggan;
            insertBukuBesar($bbjasa);
        }

        if ($ytjasa == "Y") {
            $bbjasa = $forbb;
            $bbjasa["idakun"] = getAkunBB("penjualanJasaOrang");
            $bbjasa["dk"] = "1"; // Saat Posting 2-> Diubah ke 1
            $bbjasa["nominal"] = $totaljasaorang;
            $bbjasa["uraian"] = "Retur Penjualan $nobukti Jasa ke Pelanggan " . $pelanggan;
            insertBukuBesar($bbjasa);
        }



        // TODO Kredit -> PIUTANG


        $cekpelunasan = $CI->db->query("select a.*,b.idakun from t_pelunasandet a left join t_pelunasan b on a.temp_id=b.temp_id
                                where a.nobuktijual='$nobukti' and b.status='C'");
        $sdhpelunasan = $cekpelunasan->num_rows();
        if ($sdhpelunasan > 0) {
            foreach ($cekpelunasan->result_array() as $sd) {
                $yangdibayar = $sd["yangdibayar"];
                $idakunbayar = $sd["idakun"];
                $ysdhbayar = $sd["sdhbayar"] - $yangdibayar;
                $yblmbayar = $sd["blmbayar"] + $yangdibayar;


                $bbreturpelunasan             = $forbb;
                $bbreturpelunasan["idakun"]   = getAkunBB("piutangdagang");
                $bbreturpelunasan["dk"]       = "1"; // 1=Debet , 2 = Kredit
                $bbreturpelunasan["nominal"]  = $yangdibayar;
                $bbreturpelunasan["uraian"]   = "Retur Pelunasan Piutang Nobukti $nobukti : " . $pelanggan;
                insertBukuBesar($bbreturpelunasan);

                $bbbayar = $forbb;
                $bbbayar["idakun"]   = $idakunbayar;
                $bbbayar["dk"]       = "2"; // 1=Debet , 2 = Kredit
                $bbbayar["nominal"]  = $yangdibayar;
                $bbbayar["uraian"]   = "Retur Pelunasan Piutang Nobukti $nobukti : Pelanggan " . $pelanggan;
                insertBukuBesar($bbbayar);


                $logpelanggan["idpelanggan"]   = $databukti["idpelanggan"];
                $logpelanggan["buktijual"]     = $nobukti;
                $logpelanggan["buktibayar"]    = $databukti["nobukti"];
                $logpelanggan["tgl"]           = $databukti["tglinvoice"];
                $logpelanggan["iddivisi"]      = $databukti["iddivisi"];
                $logpelanggan["total"]         = $yangdibayar;
                $logpelanggan["pajak"]         = "";
                $logpelanggan["grandtotal"]    = $yangdibayar;
                $logpelanggan["jenis"]         = "RETUR BAYAR"; //TUNAI,KREDIT,BAYAR
                $logpelanggan["created"]       = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
                $logpelanggan["useri"]         = $CI->session->userdata("username");
                $logpelanggan["temp_id"]       = $databukti["temp_id"];
                $logpelanggan["controller"]    = "Pelunasan";
                $logpelanggan["scope"]         = "hq";
                $logpelanggan["sdhbayar"]      = $ysdhbayar;
                $logpelanggan["blmbayar"]      = $yblmbayar;
                insertLogPelanggan($logpelanggan);
            }
        }

        // TODO HPP -> Update HPP BArang Terkini
        // $setHpp = UpdateHPPBarang($tabeldetail,$temp_id);

        // $Sukses = $setHpp["Sukses"];
        // $Pesan  = $setHpp["Pesan"];

        if ($Sukses == "Y") {
            // TODO PENJUALAN  -.> HPP
            $toStok = [
                "content" => $CI->db->query("select id,idbarang,qty,harga,hpp,idsatuan,ytpaket,idpaket,temp_id,total,tothpp from $tabeldetail where temp_id=$temp_id
                                                  and isdeleted=0 and jenisitem='barang'")->result_array(),
                "iddivisi" => $databukti["iddivisi"],
                "buktiorder" => "",
                "buktiterima"    => "",
                "buktibeli"      => "",
                "buktijual"      => "",
                // "buktiretur"  => "$nobukti",
                "buktireturjual" => "$nobukti",
                "buktiopname" => "",
                "jenis" => "returjual", //'order','retur','stokopname','terima','beli','jual'
                "idpelanggan" => $databukti["idpelanggan"],
                "dk" => "D", // O -> Order, D = Masuk , K = Keluar
                "tgl" => ($mode == "new") ? date("Y-m-d") : $databukti["tglretur"], // $databukti["tglinvoice"],
                "time" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeretur"],
                "user" => ($mode == "new") ? $CI->session->userdata("username") : $databukti["userr"],
                "scope" => "hq",
                "temp_id" => $databukti["temp_id"],
                "controller" => "Penjualanbarangjasa",
                "ket" => "Retur Jual - Pelanggan $pelanggan"
            ];

            $bulan = ($mode == "new") ? date("m") : $databukti["bulanretur"];
            $tahun = ($mode == "new") ? date("Y") : $databukti["tahunretur"];
            sendToLogStok($toStok, $bulan, $tahun, $tabeldetail);

            //update barang

            $detbarang = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and
                                         isdeleted=0 and jenisitem='barang'")->result_array();
            foreach ($detbarang as $dj) {
                $idbarang = $dj["idbarang"];
                $dz = barangShowOne($idbarang);
                $namabarang = $dz["justbarang"];
                $nominalhpp = $dj["hpp"];
                $nominalharga = $dj["harga"];
                $qty = $dj["qty"];
                $totalwoy = floatval($nominalhpp) * floatval($qty);
                $ket = "Retur Penjualan $nobukti $namabarang ke $pelanggan Qty : " . convMoneyCustom($qty, 0) . " , HPP : " . convMoneyCustom($nominalhpp, 0);

                $bbstok = $forbb;
                $bbstok["idakun"] = getAkunBB("persBarang");
                $bbstok["dk"] = "1"; // Saat Posting 2-> Diubah ke 1
                $bbstok["nominal"] = $totalwoy;
                $bbstok["uraian"] = $ket;
                $bbstok["idbarang"] = $idbarang;
                $bbstok["hpp"] = $nominalhpp;
                $bbstok["harga"] = $nominalharga;
                $bbstok["jenis"] = "retur";

                insertBukuBesar($bbstok);
                // TODO PERSEDIAAN BARANG - HPP

                $bbhpp = $forbb;
                $idakunhpp = getAkunBB("hpppenjualan");
                // echo $idakunhpp." - ";
                $bbhpp["idakun"] = $idakunhpp; // getAkunBB("hpppenjualan");
                $bbhpp["dk"] = "2"; // Saat Posting 1-> Diubah ke 2
                $bbhpp["nominal"] = $totalwoy;
                $bbhpp["uraian"] = $ket;
                $bbhpp["idbarang"] = $idbarang;
                $bbhpp["hpp"] = $nominalhpp;
                $bbhpp["harga"] = $nominalharga;
                $bbhpp["jenis"] = "retur";

                insertBukuBesar($bbhpp);

                // echo $CI->db->last_query();

            }

            //hpp lc +
            if ($ytjasa == "Y") {
                $detjasaorang = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and
                                             isdeleted=0 and jenisitem='lc'")->result_array();
                foreach ($detjasaorang as $dj) {
                    $iddetail = $dj["id"];
                    $idbarang = $dj["idbarang"];
                    $dz = SGShowOne($idbarang);
                    $namabarang = $dz["justbarang"];
                    $ket = "Retur Jasa $namabarang ke $pelanggan ";
                    $nominalhpp = $dj["hpp"];
                    $qty = $dj["qty"];
                    $idpaket = $dj["idpaket"];
                    $namapaket = "";
                    if ($idpaket != "") {
                        $namapaket = judulpaket($idpaket);
                    }
                    $ytpaket = ($dj["ytpaket"] == "Y") ? "paket" : "";
                    $tothppnya = floatval($nominalhpp) * floatval($qty);

                    //HPP untuk LC
                    $bbjasaorang = $forbb;
                    $bbjasaorang["idakun"] = getAkunBB("hutangjasaorang");
                    $bbjasaorang["dk"] = "1"; // Saat Posting 2-> Diubah ke 1
                    $bbjasaorang["nominal"] = $tothppnya;
                    $bbjasaorang["uraian"] = $ket;
                    insertBukuBesar($bbjasaorang);

                    // TODO PERSEDIAAN BARANG - HPP

                    $bbhpp = $forbb;
                    $bbhpp["idakun"] = getAkunBB("hppjasaorang");
                    $bbhpp["dk"] = "2"; // Saat Posting 1 -> Diubah ke 2
                    $bbhpp["nominal"] = $tothppnya;
                    $bbhpp["uraian"] = $ket;
                    insertBukuBesar($bbhpp);


                    $jasamami = $ketentuan_input["jasamami"];

                    //HPP Untuk SPV (HPP VS Hutang)
                    $nominalmami = floatval($jasamami) * floatval($qty);
                    $bbhutangmami = $forbb;
                    $bbhutangmami["idakun"] = getAkunBB("hutangspv");
                    $bbhutangmami["dk"] = "1"; // Saat Posting 2 -> Diubah ke 1
                    $bbhutangmami["nominal"] = $nominalmami;
                    $bbhutangmami["uraian"] = $ket;
                    insertBukuBesar($bbhutangmami);

                    // TODO PERSEDIAAN BARANG - HPP

                    $bbhppmami = $forbb;
                    $bbhppmami["idakun"] = getAkunBB("hppkomisispv");
                    $bbhppmami["dk"] = "2"; // Saat Posting 1 -> Diubah ke 2
                    $bbhppmami["nominal"] = $nominalmami;
                    $bbhppmami["uraian"] = $ket;
                    insertBukuBesar($bbhppmami);

                    //HPP Untuk Karyawan (HPP VS Hutang)

                    $jasakary = $ketentuan_input["jasakary"];
                    $nominalkary = floatval($jasakary) * floatval($qty);
                    $bbhutangkarybylc = $forbb;
                    $bbhutangkarybylc["idakun"] = getAkunBB("hutangkomisikary");
                    $bbhutangkarybylc["dk"] = "1"; // Saat Posting 2 -> Diubah ke 1
                    $bbhutangkarybylc["nominal"] = $nominalkary;
                    $bbhutangkarybylc["uraian"] = $ket;
                    insertBukuBesar($bbhutangkarybylc);

                    // TODO PERSEDIAAN BARANG - HPP

                    $bbhppkarybylc = $forbb;
                    $bbhppkarybylc["idakun"] = getAkunBB("hppkomisikaryawan");
                    $bbhppkarybylc["dk"] = "2"; // Saat Posting 1 -> Diubah ke 2
                    $bbhppkarybylc["nominal"] = $nominalkary;
                    $bbhppkarybylc["uraian"] = $ket;
                    insertBukuBesar($bbhppkarybylc);

                    //log lc
                    $hjual = $dj["harga"];
                    $qty = $dj["qty"];
                    $totaljual = floatval($hjual) * floatval($qty);

                    $logjasaorang["idjasaorang"] = $idbarang;
                    $logjasaorang["iddetail"] = $iddetail;
                    $logjasaorang["ytpaket"] = $ytpaket;
                    $logjasaorang["namapaket"] = $namapaket;
                    $logjasaorang["nobukti"] = $databukti["nobukti"];
                    $logjasaorang["tgl"] = ($mode == "new") ? date("Y-m-d") : $databukti["tglretur"];
                    $logjasaorang["qty"] = $qty;
                    $logjasaorang["hpp"] = $nominalhpp;
                    $logjasaorang["total"] = $tothppnya;
                    $logjasaorang["hjual"] = $hjual;
                    $logjasaorang["totaljual"] = $totaljual;
                    $logjasaorang["iddivisi"] = $databukti["iddivisi"];
                    $logjasaorang["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeretur"];
                    $logjasaorang["useri"] = $databukti["useri"];
                    $logjasaorang["temp_id"] = $databukti["temp_id"];
                    $logjasaorang["controller"] = "Penjualanbarangjasa";
                    $logjasaorang["scope"] = "hq";
                    $logjasaorang["dk"] = "1"; //saat posting 2 ubah ke 1
                    $logjasaorang["ket"] = $ket;

                    $CI->db->insert("log_jasaorang", $logjasaorang);

                    $bulan = ($mode == "new") ? date("m") : $databukti["bulanretur"];
                    $tahun = ($mode == "new") ? date("Y") : $databukti["tahunretur"];
                    updateJasaOrangBulanan($idbarang, $iddivisi, $bulan, $tahun);
                }


                //hpp kitchen
                $detbarangbon = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and
                                             isdeleted=0 and jenisitem='kitchen'")->result_array();
                foreach ($detbarangbon as $dj) {
                    $iddetail = $dj["id"];
                    $idbarang = $dj["idbarang"];
                    $dz = itemKitchenShowOne($idbarang);
                    $namabarang = $dz["justbarang"];
                    $ket = "Retur Jual Barang Kitchen $namabarang ke $pelanggan ";
                    $nominalhpp = $dj["hpp"];
                    $qty = $dj["qty"];
                    $tothppnya = floatval($nominalhpp) * $qty;
                    $ytpaket = ($dj["ytpaket"] == "Y") ? "paket" : "";
                    $idpaket = $dj["idpaket"];
                    $namapaket = "";
                    if ($idpaket != "") {
                        $namapaket = judulpaket($idpaket);
                    }

                    $bbjasaorang = $forbb;
                    $bbjasaorang["idakun"] = getAkunBB("hutangbarangbon");
                    $bbjasaorang["dk"] = "1"; //saat posting 2 ubah ke 1
                    $bbjasaorang["nominal"] = $tothppnya;
                    $bbjasaorang["uraian"] = $ket;
                    insertBukuBesar($bbjasaorang);
                    // TODO PERSEDIAAN BARANG - HPP

                    $bbhpp = $forbb;
                    $bbhpp["idakun"] = getAkunBB("hppbarangbon");
                    $bbhpp["dk"] = "2"; //saat posting 1 ubah ke 2
                    $bbhpp["nominal"] = $tothppnya;
                    $bbhpp["uraian"] = $ket;
                    insertBukuBesar($bbhpp);

                    $hjual = $dj["harga"];
                    $qty = $dj["qty"];
                    $totaljual = floatval($hjual) * floatval($qty);

                    //log lc
                    $log_kitchen["idbarang"] = $idbarang;
                    $log_kitchen["iddetail"] = $iddetail;
                    $log_kitchen["ytpaket"] = $ytpaket;
                    $log_kitchen["namapaket"] = $namapaket;
                    $log_kitchen["nobukti"] = $databukti["nobukti"];
                    $log_kitchen["tgl"] = ($mode == "new") ? date("Y-m-d") : $databukti["tglretur"];
                    $log_kitchen["qty"] = $qty;
                    $log_kitchen["hpp"] = $nominalhpp;
                    $log_kitchen["total"] = $tothppnya;
                    $log_kitchen["hjual"] = $hjual;
                    $log_kitchen["totaljual"] = $totaljual;
                    $log_kitchen["iddivisi"] = $databukti["iddivisi"];
                    $log_kitchen["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeretur"];
                    $log_kitchen["useri"] = $databukti["useri"];
                    $log_kitchen["temp_id"] = $databukti["temp_id"];
                    $log_kitchen["controller"] = "Penjualanbarangjasa";
                    $log_kitchen["scope"] = "hq";
                    $log_kitchen["dk"] = "1"; //saat posting 2 ubah ke 1
                    $log_kitchen["ket"] = $ket;

                    $CI->db->insert("log_kitchen", $log_kitchen);

                    $bulan = ($mode == "new") ? date("m") : $databukti["bulanretur"];
                    $tahun = ($mode == "new") ? date("Y") : $databukti["tahunretur"];
                    updateBarangBonBulanan($idbarang, $iddivisi, $bulan, $tahun);
                }
                // hpp room -> Tidak Ada
                $detjasa = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and
                                             isdeleted=0 and jenisitem='room'")->result_array();
                foreach ($detjasa as $dj) {
                    $iddetail = $dj["id"];
                    $idbarang = $dj["idbarang"];
                    $dz = RoomShowOne($idbarang);
                    $namabarang = $dz["justbarang"];
                    $ket = "Retur Jasa Sewa Room $namabarang ke $pelanggan ";
                    $nominalhpp = 0;

                    $hjual = $dj["harga"];
                    $qty = $dj["qty"];
                    $ytpaket = ($dj["ytpaket"] == "Y") ? "paket" : "";

                    $idpaket = $dj["idpaket"];
                    $namapaket = "";
                    if ($idpaket != "") {
                        $namapaket = judulpaket($idpaket);
                    }

                    $tothppnya = floatval($nominalhpp) * floatval($qty);
                    $totaljual = floatval($hjual) * floatval($qty);

                    if (COMPANY_ID == "BLESSCAFE") {
                        $bbjasaorang = $forbb;
                        $bbjasaorang["idakun"] = getAkunBB("hutangroom");
                        $bbjasaorang["dk"] = "1"; //saat posting 2 ubah ke 1
                        $bbjasaorang["nominal"] = $nominalhpp;
                        $bbjasaorang["uraian"] = $ket;
                        insertBukuBesar($bbjasaorang);
                        // TODO PERSEDIAAN BARANG - HPP

                        $bbhpp = $forbb;
                        $bbhpp["idakun"] = getAkunBB("hpproom");
                        $bbhpp["dk"] = "2"; //saat posting 1 ubah ke 2
                        $bbhpp["nominal"] = $nominalhpp;
                        $bbhpp["uraian"] = $ket;
                        insertBukuBesar($bbhpp);
                    } else {

                        $idakupendapatanjasa = getAkunBB("pendapatanjasa");
                        $bbjasaorang = $forbb;
                        $bbjasaorang["idakun"] = $idakupendapatanjasa;
                        $bbjasaorang["dk"] = "1"; //saat posting 2 ubah ke 1
                        $bbjasaorang["nominal"] = $totaljual;
                        $bbjasaorang["uraian"] = $ket;
                        insertBukuBesar($bbjasaorang);
                    }


                    $log_jasa["idjasa"] = $idbarang;
                    $log_jasa["iddetail"] = $iddetail;
                    $log_jasa["ytpaket"] = $ytpaket;
                    $log_jasa["namapaket"] = $namapaket;
                    $log_jasa["nobukti"] = $databukti["nobukti"];
                    $log_jasa["tgl"] = ($mode == "new") ? date("Y-m-d") : $databukti["tglretur"];
                    $log_jasa["qty"] = $qty;
                    $log_jasa["hpp"] = $nominalhpp;
                    $log_jasa["total"] = $tothppnya;
                    $log_jasa["hjual"] = $hjual;
                    $log_jasa["totaljual"] = $totaljual;
                    $log_jasa["iddivisi"] = $databukti["iddivisi"];
                    $log_jasa["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeretur"];
                    $log_jasa["useri"] = $databukti["useri"];
                    $log_jasa["temp_id"] = $databukti["temp_id"];
                    $log_jasa["controller"] = "Penjualanbarangjasa";
                    $log_jasa["scope"] = "hq";
                    $log_jasa["dk"] = "2"; //saat posting 1 ubah ke 2
                    $log_jasa["ket"] = $ket;

                    $CI->db->insert("log_jasa", $log_jasa);
                    // $bulan = date("m"); //$databukti["bulan"];
                    // $tahun = date("Y"); // $databukti["tahun"];
                    $bulan = ($mode == "new") ? date("m") : $databukti["bulanretur"];
                    $tahun = ($mode == "new") ? date("Y") : $databukti["tahunretur"];
                    updateJasaBulanan($idbarang, $iddivisi, $bulan, $tahun);
                }
                // TODO LOG PAKET
                // hpp room -> Tidak Ada
                $detpaket = $CI->db->query("select idpaket,ifnull(sum(total),0) as jml from $tabeldetail where temp_id=$temp_id and
                                         isdeleted=0 and ytpaket='Y' group by idpaket")->result_array();
                foreach ($detpaket as $dj) {
                    $idpaket = $dj["idpaket"];
                    $dz = PaketShowOne($idpaket);
                    $namapaket = $dz["nama"];
                    $ket = "Retur Penjualan Paket $namapaket ke $pelanggan ";
                    $hargapaket = $dj["jml"];

                    $log_paket["idpaket"] = $idpaket;
                    $log_paket["nobukti"] = $databukti["nobukti"];
                    $log_paket["tgl"] = ($mode == "new") ? date("Y-m-d") : $databukti["tglretur"];
                    $log_paket["dk"] = "2"; //saat posting 1 ubah ke 2
                    $log_paket["qty"] = 1;
                    $log_paket["total"] = $hargapaket;
                    $log_paket["iddivisi"] = $databukti["iddivisi"];
                    $log_paket["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeretur"];
                    $log_paket["useri"] = $databukti["useri"];
                    $log_paket["temp_id"] = $databukti["temp_id"];
                    $log_paket["controller"] = "Penjualanbarangjasa";
                    $log_paket["scope"] = "hq";
                    $log_paket["ket"] = $ket;

                    $CI->db->insert("log_paket", $log_paket);

                    // $bulan = date("m"); // $databukti["bulan"];
                    // $tahun = date("Y"); // $databukti["tahun"];
                    $bulan = ($mode == "new") ? date("m") : $databukti["bulanretur"];
                    $tahun = ($mode == "new") ? date("Y") : $databukti["tahunretur"];
                    updatePaketBulanan($idpaket, $iddivisi, $bulan, $tahun);
                }
            } //finish ytjasa

            $logpelanggan["idpelanggan"] = $databukti["idpelanggan"];
            $logpelanggan["buktijual"] = $databukti["nobukti"];
            $logpelanggan["buktibayar"] = "";
            $logpelanggan["tgl"] = ($mode == "new") ? date("Y-m-d") : $databukti["tglretur"];
            $logpelanggan["iddivisi"] = $databukti["iddivisi"];
            $logpelanggan["total"] = $total;
            $logpelanggan["pajak"] = $pajak;
            $logpelanggan["grandtotal"] = $grandakhir;
            $logpelanggan["jenis"] = "RETUR"; //TUNAI,KREDIT,BAYAR
            $logpelanggan["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeretur"];
            $logpelanggan["useri"] = ($mode == "new") ? $CI->session->userdata("username") : $databukti["userr"];
            $logpelanggan["temp_id"] = $databukti["temp_id"];
            $logpelanggan["controller"] = "Penjualanbarangjasa";
            $logpelanggan["scope"] = "hq";
            $logpelanggan["sdhbayar"] = $sdhbayar;
            $logpelanggan["blmbayar"] = $blmbayar;

            insertLogPelanggan($logpelanggan);

            $up = array("status" => $status, "sdhbayarservice_charge" => "R", "timeretur" => date("Y-m-d H:i:s"), "tglretur" => date("Y-m-d"));
            //,"sdhbayarjasaorang"=>"O","sdhbayarbon"=>"O","sdhbayarspv"=>"O","sdhbayarkantor"=>"O"

            if ($mode == "new") {
                $CI->db->where("temp_id", $temp_id);
                $CI->db->update("$tabel", $up);

                $CI->db->query("update $tabeldetail set sdhbayarbon='R' where jenisitem='kitchen' and temp_id='$temp_id' and isdeleted=0");
                $CI->db->query("update $tabeldetail set sdhbayarjasaorang='R',sdhbayarspv='R',sdhbayarkantor='R' where jenisitem='lc'
                                and temp_id='$temp_id' and isdeleted=0");
            }
        }

        // $log_input = array("returjual",$temp_id,$status,$databukti["nobukti"],$databukti["modified"],NULL,NULL,0,'Y');
        $log_input = array(
            "transaksi" => "returjual",
            "temp_id" => $temp_id,
            "status" => $status,
            "nobukti" => $databukti["nobukti"],
            "modified" => $databukti["modified"],
            "timeretur" => NULL,
            "nobuktiretur" => NULL,
            "temp_idbeli" => 0,
            "sdheksekusi" => 'Y',
            "bulan" => ($mode == "new") ? date("m") : $databukti["bulanretur"],
            "tahun" => ($mode == "new") ? date("m") : $databukti["tahunretur"],
            "waktu_eksekusi" => date("Y-m-d H:i:s")
        );
        //save_log_input($log_input);
        $Pesan = "Berhasil";
        $Sukses = "Y";
    }

    //skenario jika semua sudah terpenuhi
    /*

    -> returkan penjualan
    -> update status penjualan jadi R
    -> Buat Bukti Baru Lanjutan
    -> Bisa Nantinya bisa dihapus

     */

    //$nobukti   = $databukti["nobukti"];

    /*
    Retur Penjualan
    1. Cek sdhbayarservice_charge di tabelmaster
    2. Cek di TabelDetail
    - sdhbayarjasaorang
    - sdhbayarbon
    - sdhbayarspv
    - sdhbayarkantor
    3. Jika Kredit -> Harus belum dibayar Piutangnya
    Jika sudah dibayar -> Gagal
    4. Retur Penjualan di Hari yang sama/Harus di Bulan yang sama
    Update Status jadi R
     */

    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan);
    return $hasil;
}

function postingReturJualOutlet($Sukses, $temp_id, $mode)
{

    $tabel = "t_penjualankantorkeoutlet";
    $tabeldetail = "t_penjualankantorkeoutletdet";


    $CI = &get_instance();
    $Sukses = "Y";
    $Pesan  = "Awal";

    $databukti = $CI->db->query("select *,date(timeretur) as tglretur,month(timeretur) as bulanretur,year(timeretur) as tahunretur from $tabel where temp_id=$temp_id")->row_array();

    $status = $databukti["status"];

    if ($status == "R" && $mode == "new") {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }
    // echo $CI->db->last_query();
    // $detail = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0")->result_array();

    $sdhbayarservice_charge = $databukti["sdhbayarservice_charge"];
    $status = $databukti["status"];
    $idbayar = $databukti["idbayar"];
    $nobukti = $databukti["nobukti"];
    // $carabayar = cekBayar($idbayar);
    $ketentuan_input = getKetentuanInput();
    $ytjasa = $ketentuan_input["ytjasa"];


    if ($mode == "new") {
        if ($Sukses == "Y") {
            if ($status != "I" && $status != "C") {
                $Sukses = "T";
                $Pesan = "Status $status, Retur Gagal, Status Bukan I atau C";
            }
        }
    }

    if ($mode == "new") {
        if ($Sukses == "Y") {
            if ($status == "R") {
                $Sukses = "T";
                $Pesan = "Retur Gagal, Sudah di Retur";
            }
        }
    }
    if ($mode == "new") {
        if ($Sukses == "Y") {
            if ($sdhbayarservice_charge == "C") {
                $Sukses = "T";
                $Pesan = "Retur Gagal sudah dilakukan Bayar Service Charge";
            }
        }
    }
    if ($mode == "new") {
        if ($Sukses == "Y") {
            $cek1 = $CI->db->query("select * from $tabeldetail where sdhbayarjasaorang='C' and temp_id=$temp_id and isdeleted=0")->num_rows();
            if ($cek1 > 0) {
                $Sukses = "T";
                $Pesan = "Retur Gagal, Sudah ada Pembayaran Jasa";
            }
        }
    }
    if ($mode == "new") {
        if ($Sukses == "Y") {
            $cek1 = $CI->db->query("select * from $tabeldetail where sdhbayarbon='C' and temp_id=$temp_id and isdeleted=0")->num_rows();
            if ($cek1 > 0) {
                $Sukses = "T";
                $Pesan = "Retur Gagal, Sudah ada Pembayaran Kitchen";
            }
        }
    }
    if ($mode == "new") {
        if ($Sukses == "Y") {
            $cek1 = $CI->db->query("select * from $tabeldetail where sdhbayarspv='C' and temp_id=$temp_id and isdeleted=0")->num_rows();
            if ($cek1 > 0) {
                $Sukses = "T";
                $Pesan = "Retur Gagal, Sudah ada Pembayaran SPV";
            }
        }
    }
    if ($mode == "new") {
        if ($Sukses == "Y") {
            $cek1 = $CI->db->query("select * from $tabeldetail where sdhbayarkantor='C' and temp_id=$temp_id and isdeleted=0")->num_rows();
            if ($cek1 > 0) {
                $Sukses = "T";
                $Pesan = "Retur Gagal, Sudah ada Pembayaran Komisi Karyawan";
            }
        }
    }
    if ($mode == "new") {
        if ($Sukses == "Y") {
            $cek1 = $CI->db->query("select * from $tabeldetail where sdhbayarkantor='C' and temp_id=$temp_id and isdeleted=0")->num_rows();
            if ($cek1 > 0) {
                $Sukses = "T";
                $Pesan = "Retur Gagal, Sudah ada Pembayaran Komisi Karyawan";
            }
        }
    }

    // if($mode=="new"){
    //     if ($Sukses == "Y") {
    //         if ($carabayar == "KREDIT") {
    //             //cek sudah ada pembayaran piutangnya belum?
    //             $sdhpelunasan = $CI->db->query("select a.* from t_pelunasandet a left join t_pelunasan b on a.temp_id=b.temp_id
    //                             where a.nobuktijual='$nobukti' and b.status='C'")->num_rows();
    //             if ($sdhpelunasan > 0) {
    //                 $Sukses = "T";
    //                 $Pesan = "Retur Gagal, Sudah ada Pelunasan Piutang";
    //             }
    //         }
    //     }

    // }


    $iddivisi = $databukti["iddivisi"];
    //data pelangagn
    $idpelanggan = $databukti["idpelanggan"];
    $dtpelanggan = getInfoPelanggan($idpelanggan);
    $pelanggan = $dtpelanggan["kode"] . " - " . $dtpelanggan["namalengkap"];

    $rekapTotal = rekapTotalPenjualan($tabel, $tabeldetail, $temp_id);
    $sdhbayar = $rekapTotal["sdhbayar"];
    $blmbayar = $rekapTotal["blmbayar"];

    if ($Sukses == "Y") {
        // TODO Update Detail
        $timeretur = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeretur"];
        $userretur = ($mode == "new") ? $CI->session->userdata("username") : $databukti["userr"];

        if ($mode == "new") {
            $CI->db->query("update $tabeldetail set status='R' where temp_id=$temp_id and isdeleted=0");
            $CI->db->query("update $tabel set status='R',timeretur='$timeretur',userr='$userretur',sdhbayarservice_charge='R' where temp_id=$temp_id and isdeleted=0");
        }

        //TODO default variable
        $idbayar = $databukti["idbayar"]; //$CI->input->post("idbayar");
        $bayar   = cekBayar($idbayar);
        $ytpajak = $databukti["ytpajak"];

        $total = $databukti["total"];
        $totalbarang = $databukti["totalbarang"];
        $totalbarangbon = $databukti["totalbarangbon"];
        $totaljasa = $databukti["totaljasa"];
        $totaljasaorang = $databukti["totaljasaorang"];
        $nobukti = $databukti["nobukti"];

        $potonganpenjualan = $databukti["potonganpenjualan"];
        $service_charge    = $databukti["service_charge"];
        $pajak             = $databukti["pajak"];
        $grandtotal   = $databukti["grandtotal"] + $databukti["potonganpenjualan"];
        $ongkoskirim  = $databukti["ongkoskirim"];
        $ongkospotong = $databukti["ongkospotong"];
        $grandakhir   = $databukti["grandakhir"];

        // TODO FOR BB

        $forbb["tglposting"] = ($mode == "new") ? date("Y-m-d") : $databukti["tglretur"];
        $forbb["nobukti"] = $databukti["nobukti"];
        $forbb["iddivisi"] = $databukti["iddivisi"];
        $forbb["bulan"]      = $databukti["bulanretur"];
        $forbb["tahun"]      = $databukti["tahunretur"];
        $forbb["user"] = ($mode == "new") ? $CI->session->userdata("username") : $databukti["userr"];
        $forbb["isdeleted"] = 0;
        $forbb["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeretur"];
        $forbb["temp_id"] = $databukti["temp_id"];
        $forbb["temp_idbeli"] = 0;
        $forbb["controller"] = "Penjualanbarangjasa";
        $forbb["scope"] = "hq";
        $forbb["jenis"] = "jual";
        $forbb["mode"]      = $mode; // date("Y-m-d");
        $forbb["temp_idbeli"]      = 0; // date("Y-m-d");

        // echo "ini temp_id $temp_id masuk retur jual di buku besar <br>";








        $status = "R";

        if ($bayar == "TUNAI") {
            $akunbayar = getAkunBB("kas");
        } elseif ($bayar == "KREDIT") {
            $akunbayar = getAkunBB("piutangdagang");
            $status = "R";
        } elseif ($bayar == "EDC") {
            $akunbayar = $databukti["idakun_edc"];
        }

        $akunpiutang  = getAkunBB("piutangOutletStokNonProduksi");



        $bbbayar = $forbb;
        $bbbayar["idakun"] = $akunpiutang;
        $bbbayar["dk"] = "2"; // 1=Debet , 2 = Kredit
        $bbbayar["nominal"] = $blmbayar;
        $bbbayar["uraian"] = "Retur Piutang Blm Bayar Penjualan $nobukti ke Pelanggan " . $pelanggan;
        insertBukuBesar($bbbayar);









        $bbbarang = $forbb;
        $bbbarang["idakun"] = getAkunBB("pendJualNonProduksiKeOutlet");
        $bbbarang["dk"] = "1"; // Saat Posting 2-> Diubah ke 1
        $bbbarang["nominal"] = $totalbarang; // $grandakhir;
        // $bbbarang["nominal"] = $grandakhir;
        $bbbarang["uraian"] = "Retur Penjualan $nobukti Barang ke Pelanggan " . $pelanggan;
        insertBukuBesar($bbbarang);








        // TODO HPP -> Update HPP BArang Terkini
        // $setHpp = UpdateHPPBarang($tabeldetail,$temp_id);

        // $Sukses = $setHpp["Sukses"];
        // $Pesan  = $setHpp["Pesan"];

        if ($Sukses == "Y") {
            // TODO PENJUALAN  -.> HPP
            $toStok = [
                "content" => $CI->db->query("select id,idbarang,qty,harga,hpp,idsatuan,ytpaket,idpaket,temp_id,total,tothpp from $tabeldetail where temp_id=$temp_id
                                                  and isdeleted=0 and jenisitem='barang'")->result_array(),
                "iddivisi" => $databukti["iddivisi"],
                "buktiorder" => "",
                "buktiterima"    => "",
                "buktibeli"      => "",
                "buktijual"      => "",
                // "buktiretur"  => "$nobukti",
                "buktireturjual" => "$nobukti",
                "buktiopname" => "",
                "jenis" => "returjual", //'order','retur','stokopname','terima','beli','jual'
                "idpelanggan" => $databukti["idpelanggan"],
                "dk" => "D", // O -> Order, D = Masuk , K = Keluar
                "tgl" => ($mode == "new") ? date("Y-m-d") : $databukti["tglretur"], // $databukti["tglinvoice"],
                "time" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeretur"],
                "user" => ($mode == "new") ? $CI->session->userdata("username") : $databukti["userr"],
                "scope" => "hq",
                "temp_id" => $databukti["temp_id"],
                "controller" => "Penjualanbarangjasa",
                "ket" => "Retur Jual - Pelanggan $pelanggan"
            ];

            $bulan = ($mode == "new") ? date("m") : $databukti["bulanretur"];
            $tahun = ($mode == "new") ? date("Y") : $databukti["tahunretur"];
            sendToLogStok($toStok, $bulan, $tahun, $tabeldetail);

            //update barang

            $detbarang = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and
                                         isdeleted=0 and jenisitem='barang'")->result_array();
            foreach ($detbarang as $dj) {
                $idbarang = $dj["idbarang"];
                $dz = barangShowOne($idbarang);
                $namabarang = $dz["justbarang"];
                $nominalhpp = $dj["hpp"];
                $nominalharga = $dj["harga"];
                $qty = $dj["qty"];
                $totalwoy = floatval($nominalhpp) * floatval($qty);
                $ket = "Retur Penjualan $nobukti $namabarang ke $pelanggan Qty : " . convMoneyCustom($qty, 0) . " , HPP : " . convMoneyCustom($nominalhpp, 0);

                $bbstok = $forbb;
                $bbstok["idakun"] = getAkunBB("persBarang");
                $bbstok["dk"] = "1"; // Saat Posting 2-> Diubah ke 1
                $bbstok["nominal"] = $totalwoy;
                $bbstok["uraian"] = $ket;
                $bbstok["idbarang"] = $idbarang;
                $bbstok["hpp"] = $nominalhpp;
                $bbstok["harga"] = $nominalharga;
                $bbstok["jenis"] = "retur";

                insertBukuBesar($bbstok);
                // TODO PERSEDIAAN BARANG - HPP

                $bbhpp = $forbb;
                $idakunhpp = getAkunBB("hpppenjualan");
                // echo $idakunhpp." - ";
                $bbhpp["idakun"] = $idakunhpp; // getAkunBB("hpppenjualan");
                $bbhpp["dk"] = "2"; // Saat Posting 1-> Diubah ke 2
                $bbhpp["nominal"] = $totalwoy;
                $bbhpp["uraian"] = $ket;
                $bbhpp["idbarang"] = $idbarang;
                $bbhpp["hpp"] = $nominalhpp;
                $bbhpp["harga"] = $nominalharga;
                $bbhpp["jenis"] = "retur";

                insertBukuBesar($bbhpp);

                // echo $CI->db->last_query();

            }






            //finish ytjasa

            $logOutlet["idoutlet"] = $databukti["idoutlet"];
            $logOutlet["buktijual"] = $databukti["nobukti"];
            $logOutlet["buktibayar"] = "";
            $logOutlet["tgl"] = $databukti["tglinvoice"];
            $logOutlet["iddivisi"] = $databukti["iddivisi"];
            $logOutlet["total"] = $total;
            $logOutlet["pajak"] = $pajak;
            $logOutlet["grandtotal"] = $grandakhir;
            $logOutlet["jenis"] = "RETUR"; //TUNAI,KREDIT,BAYAR
            $logOutlet["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
            $logOutlet["useri"] = $CI->session->userdata("username");
            $logOutlet["temp_id"] = $databukti["temp_id"];
            $logOutlet["controller"] = "Jualoutlet";
            $logOutlet["scope"] = "hq";
            $logOutlet["sdhbayar"] = $sdhbayar;
            $logOutlet["blmbayar"] = $blmbayar;

            //echo logTime("insertLogOutlet");
            insertLogOutlet($logOutlet);

            $up = array("status" => $status, "sdhbayarservice_charge" => "R", "timeretur" => date("Y-m-d H:i:s"), "tglretur" => date("Y-m-d"));
            //,"sdhbayarjasaorang"=>"O","sdhbayarbon"=>"O","sdhbayarspv"=>"O","sdhbayarkantor"=>"O"

            if ($mode == "new") {
                $CI->db->where("temp_id", $temp_id);
                $CI->db->update("$tabel", $up);

                $CI->db->query("update $tabeldetail set sdhbayarbon='R' where jenisitem='kitchen' and temp_id='$temp_id' and isdeleted=0");
                $CI->db->query("update $tabeldetail set sdhbayarjasaorang='R',sdhbayarspv='R',sdhbayarkantor='R' where jenisitem='lc'
                                and temp_id='$temp_id' and isdeleted=0");
            }
        }


        $Pesan = "Berhasil";
        $Sukses = "Y";
    }

    //skenario jika semua sudah terpenuhi
    /*

    -> returkan penjualan
    -> update status penjualan jadi R
    -> Buat Bukti Baru Lanjutan
    -> Bisa Nantinya bisa dihapus

     */

    //$nobukti   = $databukti["nobukti"];

    /*
    Retur Penjualan
    1. Cek sdhbayarservice_charge di tabelmaster
    2. Cek di TabelDetail
    - sdhbayarjasaorang
    - sdhbayarbon
    - sdhbayarspv
    - sdhbayarkantor
    3. Jika Kredit -> Harus belum dibayar Piutangnya
    Jika sudah dibayar -> Gagal
    4. Retur Penjualan di Hari yang sama/Harus di Bulan yang sama
    Update Status jadi R
     */

    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan);
    return $hasil;
}

function postingReturAmbilKolam($Sukses, $temp_id, $mode, $jenisinput)
{

    if ($jenisinput == "PAKAN") {
        $tabel = "t_ambilpakan";
        $tabeldetail = "t_ambilpakandet";
        $controller = "Ambilpakan";
        $ketbukubesar = "Ambil Pakan";
    } elseif ($jenisinput == "BIBIT") {
        $tabel = "t_ambilbibit";
        $tabeldetail = "t_ambilbibitdet";
        $controller = "Ambilbibit";
        $ketbukubesar = "Ambil Bibit";
    }

    $CI = &get_instance();
    $Sukses = "Y";
    $Pesan  = "Awal";

    $databukti = $CI->db->query("select a.*,YEAR(a.modified) as tahun,MONTH(a.modified) as bulan,date(a.modified) as tanggal,
                             date(timeretur) as tglretur,month(timeretur) as bulanretur,year(timeretur) as tahunretur,
                             b.nama as kolam,c.nobukti as nobuktiproduksi,
                             e.nama as pekerja, d.nama as kelompokkolam,c.idkategoribarang,f.kategori as namaikan

                             from $tabel a 
                             left join m_kolam b on a.idkolam=b.id 
                             left join t_produksi c on a.temp_idproduksi=c.temp_id
                             left join m_kelompokkolam d on c.idkelompokkolam=d.id
                             left join m_pekerja e on c.idpegawai = e.id 
                             left join m_kategoribarang f on c.idkategoribarang=f.id
                          
                             
                             where a.temp_id=$temp_id")->row_array();
    $status = $databukti["status"];

    if ($status == "R" && $mode == "new") {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }




    // echo $CI->db->last_query();
    // $detail = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0")->result_array();
    $iddivisi = $databukti["iddivisi"];

    $kolam = $databukti["kolam"];
    $nobuktiproduksi = $databukti["nobuktiproduksi"];
    $pekerja = $databukti["pekerja"];
    $kelompokkolam = $databukti["kelompokkolam"];
    $idikan = $databukti["idkategoribarang"];
    $namaikan = $databukti["namaikan"];
    $temp_idproduksi = $databukti["temp_idproduksi"];

    $idpelanggan  = $databukti["idpelanggan"];
    $dtpelanggan  = getInfoPelanggan($idpelanggan);
    $pelanggan    = $dtpelanggan["kode"] . " - " . $dtpelanggan["namalengkap"];
    $idbayar      = $databukti["idbayar"]; //$CI->input->post("idbayar");
    $bayar        = cekBayar($idbayar);


    //cek apakah produksi sdh selesai belum ?

    $dataproduksi = $CI->db->query("select * from t_produksi where temp_id=$temp_idproduksi")->row_array();
    $nobuktiproduksi = $dataproduksi["nobukti"];
    $statusproduksi = $dataproduksi["status"];

    if ($statusproduksi == "C") {
        return array("Sukses" => "T", "Pesan" => "Produksi $nobuktiproduksi Sudah Close, Ambil Pakan tidak bisa diretur.", "status" => $status);
    }


    if ($mode == "new") {
        if ($Sukses == "Y") {
            if ($status != "I" && $status != "C") {
                $Sukses = "T";
                $Pesan = "Status $status, Retur Gagal, Status Bukan I atau C";
            }
        }
    }

    if ($mode == "new") {
        if ($Sukses == "Y") {
            if ($status == "R") {
                $Sukses = "T";
                $Pesan = "Retur Gagal, Sudah di Retur";
            }
        }
    }




    $iddivisi = $databukti["iddivisi"];
    //data pelangagn
    $idpelanggan = $databukti["idpelanggan"];
    $dtpelanggan = getInfoPelanggan($idpelanggan);
    $pelanggan = $dtpelanggan["kode"] . " - " . $dtpelanggan["namalengkap"];

    $rekapTotal = rekapTotalPenjualan($tabel, $tabeldetail, $temp_id);
    $sdhbayar = $rekapTotal["sdhbayar"];
    $blmbayar = $rekapTotal["blmbayar"];

    if ($Sukses == "Y") {
        // TODO Update Detail
        $timeretur = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeretur"];
        $userretur = ($mode == "new") ? $CI->session->userdata("username") : $databukti["userr"];

        if ($mode == "new") {
            $CI->db->query("update $tabeldetail set status='R' where temp_id=$temp_id and isdeleted=0");
            $CI->db->query("update $tabel set status='R',timeretur='$timeretur',userr='$userretur',sdhbayarservice_charge='R' where temp_id=$temp_id and isdeleted=0");
        }

        //TODO default variable
        $idbayar = $databukti["idbayar"]; //$CI->input->post("idbayar");
        $bayar   = cekBayar($idbayar);
        $ytpajak = $databukti["ytpajak"];

        $total          = $databukti["total"];
        $totalbarang    = $databukti["totalbarang"];
        $totalbarangbon = $databukti["totalbarangbon"];
        $totaljasa      = $databukti["totaljasa"];
        $totaljasaorang = $databukti["totaljasaorang"];
        $nobukti        = $databukti["nobukti"];

        $potonganpenjualan = $databukti["potonganpenjualan"];
        $service_charge    = $databukti["service_charge"];
        $pajak             = $databukti["pajak"];
        $grandtotal   = $databukti["grandtotal"] + $databukti["potonganpenjualan"];
        $ongkoskirim  = $databukti["ongkoskirim"];
        $ongkospotong = $databukti["ongkospotong"];
        $grandakhir   = $databukti["grandakhir"];

        // TODO FOR BB

        $forbb["tglposting"] = ($mode == "new") ? date("Y-m-d") : $databukti["tglretur"];
        $forbb["nobukti"] = $databukti["nobukti"];
        $forbb["iddivisi"] = $databukti["iddivisi"];
        $forbb["bulan"]      = $databukti["bulanretur"];
        $forbb["tahun"]      = $databukti["tahunretur"];
        $forbb["user"] = ($mode == "new") ? $CI->session->userdata("username") : $databukti["userr"];
        $forbb["isdeleted"] = 0;
        $forbb["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeretur"];
        $forbb["temp_id"] = $databukti["temp_id"];
        $forbb["temp_idbeli"] = 0;
        $forbb["controller"] = "$controller";
        $forbb["scope"] = "hq";
        $forbb["jenis"] = "returjual";
        $forbb["mode"]      = $mode; // date("Y-m-d");
        $forbb["temp_idbeli"]      = 0; // date("Y-m-d");


        $status = "R";
        // $piutangproduksi  = getAkunBB("piutangproduksi");
        if ($bayar == "KREDIT") {
            $timeposting = $databukti["timeposting"];
            $kolam = $databukti["kolam"];
            $nobuktiproduksi = $databukti["nobuktiproduksi"];
            $pekerja = $databukti["pekerja"];
            $kelompokkolam = $databukti["kelompokkolam"];

            $bbbayar = $forbb;
            $bbbayar["idakun"]  = getAkunBB("piutangproduksi");
            $bbbayar["dk"]      = "2"; // 1=Debet , 2 = Kredit
            $bbbayar["nominal"] = $grandakhir;
            $bbbayar["uraian"]  = "Retur $ketbukubesar $nobukti ke $kelompokkolam - $kolam  ($pekerja - $nobuktiproduksi)";
            insertBukuBesar($bbbayar);
        }

        $bbbarang = $forbb;
        $bbbarang["idakun"] = getAkunBB("pendJualBibitPakanProduksi");

        $bbbarang["dk"] = "1"; // 1=Debet , 2 = Kredit
        $bbbarang["nominal"] = $totalbarang;
        $bbbarang["uraian"] = "Retur $ketbukubesar $nobukti ke $kelompokkolam - $kolam ($pekerja - $nobuktiproduksi)";
        insertBukuBesar($bbbarang);

        // TODO Kredit -> PIUTANG


        // $cekpelunasan = $CI->db->query("select a.*,b.idakun from t_pelunasandet a left join t_pelunasan b on a.temp_id=b.temp_id
        //                         where a.nobuktijual='$nobukti' and b.status='C'");
        // $sdhpelunasan = $cekpelunasan->num_rows();
        // if($sdhpelunasan>0){
        //      foreach($cekpelunasan->result_array() as $sd){
        //         $yangdibayar = $sd["yangdibayar"];
        //         $idakunbayar = $sd["idakun"];
        //         $ysdhbayar = $sd["sdhbayar"]-$yangdibayar;
        //         $yblmbayar = $sd["blmbayar"]+$yangdibayar;


        //         $bbreturpelunasan             = $forbb;
        //         $bbreturpelunasan["idakun"]   = getAkunBB("piutangdagang");
        //         $bbreturpelunasan["dk"]       = "1"; // 1=Debet , 2 = Kredit
        //         $bbreturpelunasan["nominal"]  = $yangdibayar;
        //         $bbreturpelunasan["uraian"]   = "Retur Pelunasan Piutang Nobukti $nobukti : ".$pelanggan;
        //         insertBukuBesar($bbreturpelunasan);

        //         $bbbayar = $forbb;
        //         $bbbayar["idakun"]   = $idakunbayar;
        //         $bbbayar["dk"]       = "2"; // 1=Debet , 2 = Kredit
        //         $bbbayar["nominal"]  = $yangdibayar;
        //         $bbbayar["uraian"]   = "Retur Pelunasan Piutang Nobukti $nobukti : Pelanggan ".$pelanggan;
        //         insertBukuBesar($bbbayar);


        //         $logpelanggan["idpelanggan"]   = $databukti["idpelanggan"];
        //         $logpelanggan["buktijual"]     = $nobukti;
        //         $logpelanggan["buktibayar"]    = $databukti["nobukti"];
        //         $logpelanggan["tgl"]           = $databukti["tglinvoice"];
        //         $logpelanggan["iddivisi"]      = $databukti["iddivisi"];
        //         $logpelanggan["total"]         = $yangdibayar;
        //         $logpelanggan["pajak"]         = "";
        //         $logpelanggan["grandtotal"]    = $yangdibayar;
        //         $logpelanggan["jenis"]         = "RETUR BAYAR"; //TUNAI,KREDIT,BAYAR
        //         $logpelanggan["created"]       = ($mode=="new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        //         $logpelanggan["useri"]         = $CI->session->userdata("username");
        //         $logpelanggan["temp_id"]       = $databukti["temp_id"];
        //         $logpelanggan["controller"]    = "Pelunasan";
        //         $logpelanggan["scope"]         = "hq";
        //         $logpelanggan["sdhbayar"]      = $ysdhbayar;
        //         $logpelanggan["blmbayar"]      = $yblmbayar;
        //         insertLogPelanggan($logpelanggan);

        //      }
        // }

        // TODO HPP -> Update HPP BArang Terkini
        // $setHpp = UpdateHPPBarang($tabeldetail,$temp_id);

        // $Sukses = $setHpp["Sukses"];
        // $Pesan  = $setHpp["Pesan"];

        if ($Sukses == "Y") {
            // TODO PENJUALAN  -.> HPP
            $toStok = [
                "content" => $CI->db->query("select id,idbarang,qty,harga,hpp,idsatuan,ytpaket,idpaket,temp_id,total,tothpp from $tabeldetail where temp_id=$temp_id
                                                  and isdeleted=0 and jenisitem='barang'")->result_array(),
                "iddivisi" => $databukti["iddivisi"],
                "buktiorder" => "",
                "buktiterima"    => "",
                "buktibeli"      => "",
                "buktijual"      => "",
                // "buktiretur"  => "$nobukti",
                "buktireturjual" => "$nobukti",
                "buktiopname" => "",
                "jenis" => "returjual", //'order','retur','stokopname','terima','beli','jual'
                "idpelanggan" => $databukti["idpelanggan"],
                "dk" => "D", // O -> Order, D = Masuk , K = Keluar
                "tgl" => ($mode == "new") ? date("Y-m-d") : $databukti["tglretur"], // $databukti["tglinvoice"],
                "time" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeretur"],
                "user" => ($mode == "new") ? $CI->session->userdata("username") : $databukti["userr"],
                "scope" => "hq",
                "temp_id" => $databukti["temp_id"],
                "controller" => "$controller",
                "ket" => "Retur Jual - Pelanggan $pelanggan"
            ];

            $bulan = ($mode == "new") ? date("m") : $databukti["bulanretur"];
            $tahun = ($mode == "new") ? date("Y") : $databukti["tahunretur"];
            sendToLogStok($toStok, $bulan, $tahun, $tabeldetail);

            //update barang

            $detbarang = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and
                                         isdeleted=0 and jenisitem='barang'")->result_array();
            foreach ($detbarang as $dj) {
                $idbarang = $dj["idbarang"];
                $dz = barangShowOne($idbarang);
                $namabarang = $dz["justbarang"];
                $nominalhpp = $dj["hpp"];
                $nominalharga = $dj["harga"];
                $qty = $dj["qty"];
                $totalwoy = floatval($nominalhpp) * floatval($qty);
                $ket          = "Retur Ambil Pakan $nobukti $namabarang ke $kelompokkolam - $kolam  ($pekerja - $nobuktiproduksi) Qty : " . convMoneyCustom($qty, 0) . " , HPP : " . convMoneyCustom($nominalhpp, 0);

                $bbstok = $forbb;
                $bbstok["idakun"] = getAkunBB("persBarang");
                $bbstok["dk"] = "1"; // Saat Posting 2-> Diubah ke 1
                $bbstok["nominal"] = $totalwoy;
                $bbstok["uraian"] = $ket;
                $bbstok["idbarang"] = $idbarang;
                $bbstok["hpp"] = $nominalhpp;
                $bbstok["harga"] = $nominalharga;
                $bbstok["jenis"] = "retur";

                insertBukuBesar($bbstok);
                // TODO PERSEDIAAN BARANG - HPP

                $bbhpp = $forbb;
                $idakunhpp = getAkunBB("hpppenjualan");
                // echo $idakunhpp." - ";
                $bbhpp["idakun"] = $idakunhpp; // getAkunBB("hpppenjualan");
                $bbhpp["dk"] = "2"; // Saat Posting 1-> Diubah ke 2
                $bbhpp["nominal"] = $totalwoy;
                $bbhpp["uraian"] = $ket;
                $bbhpp["idbarang"] = $idbarang;
                $bbhpp["hpp"] = $nominalhpp;
                $bbhpp["harga"] = $nominalharga;
                $bbhpp["jenis"] = "retur";

                insertBukuBesar($bbhpp);
            }

            $logkolam["idkolam"]           = $databukti["idkolam"];
            $logkolam["temp_idproduksi"]   = $databukti["temp_idproduksi"];
            $logkolam["idikan"]            = $databukti["idkategoribarang"];
            $logkolam["buktiproduksi"]     = $databukti["nobuktiproduksi"];
            $logkolam["buktiambilpakan"]   = $databukti["nobukti"];
            $logkolam["tgl"]               = $databukti["tglinvoice"];
            $logkolam["iddivisi"]          = $databukti["iddivisi"];
            $logkolam["total"]             = $total;
            $logkolam["pajak"]             = $pajak;
            $logkolam["grandtotal"]        = $grandakhir;
            $logkolam["dk"]                = "K";
            $logkolam["jenis"]             = strtoupper($ketbukubesar); //TUNAI,KREDIT,BAYAR
            $logkolam["created"]           = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
            $logkolam["useri"]             = $CI->session->userdata("username");
            $logkolam["temp_id"]           = $databukti["temp_id"];
            $logkolam["controller"]        = "$controller";
            $logkolam["scope"]             = "hq";
            $logkolam["isdeleted"]         = 0;

            $CI->db->insert("log_kolam", $logkolam);

            $bulan = ($mode == "new") ? date("m") : $databukti["bulanretur"];
            $tahun = ($mode == "new") ? date("Y") : $databukti["tahunretur"];
            updateAkumulasiKolam($temp_idproduksi, $temp_id, $iddivisi, $bulan, $tahun, $tabel);

            $up = array("status" => $status, "sdhbayarservice_charge" => "R", "timeretur" => date("Y-m-d H:i:s"), "tglretur" => date("Y-m-d"));
            //,"sdhbayarjasaorang"=>"O","sdhbayarbon"=>"O","sdhbayarspv"=>"O","sdhbayarkantor"=>"O"

            if ($mode == "new") {
                $CI->db->where("temp_id", $temp_id);
                $CI->db->update("$tabel", $up);

                $CI->db->query("update $tabeldetail set sdhbayarbon='R' where jenisitem='kitchen' and temp_id='$temp_id' and isdeleted=0");
                $CI->db->query("update $tabeldetail set sdhbayarjasaorang='R',sdhbayarspv='R',sdhbayarkantor='R' where jenisitem='lc'
                                and temp_id='$temp_id' and isdeleted=0");
            }
        } //finish ytjasa

        // $log_input = array("returjual",$temp_id,$status,$databukti["nobukti"],$databukti["modified"],NULL,NULL,0,'Y');

        $Pesan = "Berhasil";
        $Sukses = "Y";
    }



    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan);
    return $hasil;
}


function postingAmbilBibitPakan($Sukses, $temp_id, $mode, $jenisinput)
{

    $CI = &get_instance();
    //CEK STATUS SUDAH BUKAN O -> JIKA BELUM -> LANJUT, JIKA SUDAH -> WARNING 
    if ($jenisinput == "PAKAN") {
        $tabel = "t_ambilpakan";
        $tabeldetail = "t_ambilpakandet";
        $ketbukubesar = "Ambil Pakan";
        $controller = "Ambilpakan";
    } elseif ($jenisinput == "BIBIT") {
        $tabel = "t_ambilbibit";
        $tabeldetail = "t_ambilbibitdet";
        $ketbukubesar = "Ambil Bibit";
        $controller = "Ambilbibit";
    }

    $Sukses = "Y";

    //echo logTime("getKetentuanInput");
    $ketentuaninput  = getKetentuanInput();
    //echo logTime("getKetentuanInput-end");
    //echo logTime("rekapTotalPenjualan");
    $rekapTotal = rekapTotalPenjualan($tabel, $tabeldetail, $temp_id);


    $databukti = $CI->db->query("select a.*,YEAR(a.modified) as tahun,MONTH(a.modified) as bulan,date(a.modified) as tanggal,
                                 b.nama as kolam,c.nobukti as nobuktiproduksi,
                                 e.nama as pekerja, d.nama as kelompokkolam,c.idkategoribarang,f.kategori as namaikan

                                 from $tabel a 
                                 left join m_kolam b on a.idkolam=b.id 
                                 left join t_produksi c on a.temp_idproduksi=c.temp_id
                                 left join m_kelompokkolam d on c.idkelompokkolam=d.id
                                 left join m_pekerja e on c.idpegawai = e.id 
                                 left join m_kategoribarang f on c.idkategoribarang=f.id
                                 
                                 where a.temp_id=$temp_id")->row_array();
    $status = $databukti["status"];


    if (($status == "C" || $status == "I") && $mode == "new") {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }


    $iddivisi = $databukti["iddivisi"];

    $kolam = $databukti["kolam"];
    $nobuktiproduksi = $databukti["nobuktiproduksi"];
    $pekerja = $databukti["pekerja"];
    $kelompokkolam = $databukti["kelompokkolam"];
    $idikan = $databukti["idkategoribarang"];
    $namaikan = $databukti["namaikan"];
    $temp_idproduksi = $databukti["temp_idproduksi"];

    $idpelanggan  = $databukti["idpelanggan"];
    $dtpelanggan  = getInfoPelanggan($idpelanggan);
    $pelanggan    = $dtpelanggan["kode"] . " - " . $dtpelanggan["namalengkap"];
    $idbayar      = $databukti["idbayar"]; //$CI->input->post("idbayar");
    $bayar        = cekBayar($idbayar);


    if ($mode == "new") {
        if ($Sukses == "Y") { // cek sdh ada detail belum
            $ky2 = $CI->db->query("select * from $tabel where temp_id=$temp_id and isdeleted=0 ")->row_array();
            $statusnow = $ky2["status"];
            if ($statusnow != "O") {
                $Sukses = "T";
                $Pesan = "Gagal Posting, Penjualan sudah diposting";
            }
        }
    }



    if ($Sukses == "Y") {
        // TODO Update Detail
        $CI->db->query("update $tabeldetail set status='C' where temp_id=$temp_id and isdeleted=0");

        //TODO default variable

        $ytpajak        = $databukti["ytpajak"];

        $total          = $databukti["total"];
        $totalbarang    = $databukti["totalbarang"];
        $totalbarangbon = $databukti["totalbarangbon"];
        $totaljasa      = $databukti["totaljasa"];
        $totaljasaorang = $databukti["totaljasaorang"];
        $nobukti        = $databukti["nobukti"];

        $potonganpenjualan = $databukti["potonganpenjualan"];
        $service_charge    = $databukti["service_charge"];
        $pajak             = $databukti["pajak"];
        $grandtotal        = $databukti["grandtotal"];
        $ongkoskirim       = $databukti["ongkoskirim"];
        $ongkospotong      = $databukti["ongkospotong"];
        $grandakhir        = $databukti["grandakhir"];

        // TODO FOR BB
        $forbb["tglposting"]  = ($mode == "new") ? date("Y-m-d") : $databukti["tanggal"];
        $forbb["nobukti"]     = $databukti["nobukti"];
        $forbb["iddivisi"]    = $databukti["iddivisi"];
        $forbb["bulan"]       = $databukti["bulan"];
        $forbb["tahun"]       = $databukti["tahun"];
        $forbb["user"]        = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
        $forbb["isdeleted"]   = 0;
        $forbb["created"]     = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]     = $databukti["temp_id"];
        $forbb["temp_idbeli"] = 0;
        $forbb["controller"]  = "$controller";
        $forbb["scope"]       = "hq";
        $forbb["mode"]        = $mode; // date("Y-m-d");
        $forbb["jenis"]       = "jual"; // date("Y-m-d");


        $status = "C";

        if ($bayar == "KREDIT") {
            $timeposting = $databukti["timeposting"];
            $kolam = $databukti["kolam"];
            $nobuktiproduksi = $databukti["nobuktiproduksi"];
            $pekerja = $databukti["pekerja"];
            $kelompokkolam = $databukti["kelompokkolam"];

            $bbbayar = $forbb;
            $bbbayar["idakun"]  = getAkunBB("piutangproduksi");
            $bbbayar["dk"]      = "1"; // 1=Debet , 2 = Kredit
            $bbbayar["nominal"] = $grandakhir;
            $bbbayar["uraian"]  = "$ketbukubesar $nobukti ke $kelompokkolam - $kolam - $namaikan ($pekerja - $nobuktiproduksi)";
            insertBukuBesar($bbbayar);
        }

        $bbbarang = $forbb;
        $bbbarang["idakun"] = getAkunBB("pendJualBibitPakanProduksi");

        $bbbarang["dk"] = "2"; // 1=Debet , 2 = Kredit
        $bbbarang["nominal"] = $totalbarang;
        $bbbarang["uraian"] = "$ketbukubesar $nobukti ke $kelompokkolam - $kolam - $namaikan ($pekerja - $nobuktiproduksi)";
        insertBukuBesar($bbbarang);


        //echo logTime("UpdateHPPBarang");
        $setHpp = UpdateHPPBarang($tabeldetail, $temp_id, $iddivisi);
        //echo logTime("UpdateHPPBarang-end");

        $Sukses = $setHpp["Sukses"];
        $Pesan = $setHpp["Pesan"];

        if ($Sukses == "Y") {
            // TODO PENJUALAN  -.> HPP
            $toStok = [
                "content" => $CI->db->query("select id,idbarang,qty,harga,idsatuan,ytpaket,idpaket,temp_id,total,tothpp from $tabeldetail where temp_id=$temp_id
                                            and isdeleted=0 and jenisitem='barang'")->result_array(),
                "iddivisi" => $databukti["iddivisi"],
                "buktiorder" => "",
                "buktiterima" => "",
                "buktibeli" => "",
                "buktijual" => "$nobukti",
                "buktiretur" => "",
                "buktiopname" => "",
                "jenis" => "jual", //'order','retur','stokopname','terima','beli','jual'
                "idpelanggan" => $databukti["idpelanggan"],
                "dk" => "K", // O -> Order, D = Masuk , K = Keluar
                "tgl" => $databukti["tglinvoice"],
                "time" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
                "user" => ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"],
                "scope" => "hq",
                "temp_id" => $databukti["temp_id"],
                "controller" => "$controller",
                "ket" => "Penjualan ke Pelanggan $pelanggan"
            ];

            $bulan = $databukti["bulan"];
            $tahun = $databukti["tahun"];
            sendToLogStok($toStok, $bulan, $tahun, $tabeldetail);
            //update barang
            $detbarang = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and
                                             isdeleted=0 and jenisitem='barang'")->result_array();

            foreach ($detbarang as $dj) {
                $idbarang     = $dj["idbarang"];
                $dz           = barangShowOne($idbarang);
                $namabarang   = $dz["justbarang"];
                $nominalhpp   = $dj["hpp"];
                $nominalharga = $dj["harga"];
                $qty          = $dj["qty"];
                $totalwoy     = floatval($nominalhpp) * floatval($qty);
                $ket          = "$ketbukubesar $nobukti $namabarang ke $kelompokkolam - $kolam - $namaikan ($pekerja - $nobuktiproduksi) Qty : " . convMoneyCustom($qty, 0) . " , HPP : " . convMoneyCustom($nominalhpp, 0);

                $bbstok = $forbb;
                $bbstok["idakun"] = getAkunBB("persBarang");
                $bbstok["dk"] = "2"; // 1=Debet , 2 = Kredit
                $bbstok["nominal"] = $totalwoy;
                $bbstok["uraian"] = $ket;
                $bbstok["idbarang"] = $idbarang;
                $bbstok["hpp"] = $nominalhpp;
                $bbstok["harga"] = $nominalharga;
                $bbstok["jenis"] = "jual";

                insertBukuBesar($bbstok);
                // TODO PERSEDIAAN BARANG - HPP

                $bbhpp = $forbb;
                $idakunhpp = getAkunBB("hpppenjualan");
                // echo $idakunhpp." - ";
                $bbhpp["idakun"] = $idakunhpp; // getAkunBB("hpppenjualan");
                $bbhpp["dk"] = "1"; // 1=Debet , 2 = Kredit
                $bbhpp["nominal"] = $totalwoy;
                $bbhpp["uraian"] = $ket;
                $bbhpp["idbarang"] = $idbarang;
                $bbhpp["hpp"] = $nominalhpp;
                $bbhpp["harga"] = $nominalharga;
                $bbhpp["jenis"] = "jual";

                insertBukuBesar($bbhpp);
            }

            //log kolam
            $logkolam["idkolam"]           = $databukti["idkolam"];
            $logkolam["temp_idproduksi"]   = $databukti["temp_idproduksi"];
            $logkolam["idikan"]            = $databukti["idkategoribarang"];
            $logkolam["buktiproduksi"]     = $databukti["nobuktiproduksi"];
            if ($jenisinput == "BIBIT") {
                $logkolam["buktiambilbibit"]   = $databukti["nobukti"];
            } elseif ($jenisinput == "PAKAN") {
                $logkolam["buktiambilpakan"]   = $databukti["nobukti"];
            }

            $logkolam["tgl"]               = $databukti["tglinvoice"];
            $logkolam["iddivisi"]          = $databukti["iddivisi"];
            $logkolam["total"]             = $total;
            $logkolam["pajak"]             = $pajak;
            $logkolam["grandtotal"]        = $grandakhir;
            $logkolam["dk"]                = "D";
            $logkolam["jenis"]             = strtoupper($ketbukubesar); // "AMBIL PAKAN"; //TUNAI,KREDIT,BAYAR
            $logkolam["created"]           = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
            $logkolam["useri"]             = $CI->session->userdata("username");
            $logkolam["temp_id"]           = $databukti["temp_id"];
            $logkolam["controller"]        = "$controller";
            $logkolam["scope"]             = "hq";
            $logkolam["isdeleted"]         = 0;

            $CI->db->insert("log_kolam", $logkolam);


            $bulan = ($mode == "new") ? date("m") : $databukti["bulanretur"];
            $tahun = ($mode == "new") ? date("Y") : $databukti["tahunretur"];

            updateAkumulasiKolam($temp_idproduksi, $temp_id, $iddivisi, $bulan, $tahun, $tabel, $tabeldetail);

            //update status

            $up = array("status" => "I",  "timeposting" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeposting"]);
            //,"sdhbayarjasaorang"=>"O","sdhbayarbon"=>"O","sdhbayarspv"=>"O","sdhbayarkantor"=>"O"
            if ($mode == "new") {
                $CI->db->where("temp_id", $temp_id);
                $CI->db->update("$tabel", $up);
                $CI->db->query("update $tabeldetail set status='C' where  temp_id='$temp_id' and isdeleted=0");
            }

            //updateproduksi 
            updateProduksi($temp_idproduksi);


            $Pesan = "Berhasil";
            $Sukses = "Y";
        }
    }



    $hasil = array("Pesan" => $Pesan, "Sukses" => $Sukses, "status" => $status);
    return $hasil;
}
function postingPindahStok($Sukses, $temp_id, $mode)
{
    //echo logTime("Start Jual");
    $CI = &get_instance();
    //CEK STATUS SUDAH BUKAN O -> JIKA BELUM -> LANJUT, JIKA SUDAH -> WARNING 
    $tabel = "t_pindahstok";
    $tabeldetail = "t_pindahstokdet";
    $Sukses = "Y";

    //echo logTime("getKetentuanInput");
    $ketentuaninput  = getKetentuanInput();
    //echo logTime("getKetentuanInput-end");
    $ytmekanik       = $ketentuaninput["ytmekanik"];
    $ytjasa       = $ketentuaninput["ytjasa"];

    //echo logTime("rekapTotalPenjualan");
    $rekapTotal = rekapTotalPindahStok($tabel, $tabeldetail, $temp_id);
    //echo logTime("rekapTotalPenjualan-end");
    $sdhbayar = $rekapTotal["sdhbayar"];
    $blmbayar = $rekapTotal["blmbayar"];

    $databukti = $CI->db->query("select *,YEAR(modified) as tahun,MONTH(modified) as bulan,date(modified) as tanggal from $tabel where temp_id=$temp_id")->row_array();
    $status = $databukti["status"];

    if (($status == "C" || $status == "I") && $mode == "new") {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }

    $datadetailpaket = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 and ytpaket='Y'")->result_array();

    $iddivisi = $databukti["iddivisi"];
    $idoutlet = $databukti["idoutlet"];
    $outlet = getDivisiById($idoutlet);

    //data pelangagn
    $idpelanggan = $databukti["idpelanggan"];
    //echo logTime("getInfoPelanggan");
    $dtpelanggan = getInfoPelanggan($idpelanggan);
    //echo logTime("getInfoPelanggan-end");
    $pelanggan = $dtpelanggan["kode"] . " - " . $dtpelanggan["namalengkap"];

    $idbayar        = $databukti["idbayar"]; //$CI->input->post("idbayar");
    //echo logTime("cekBayar");
    $bayar          = cekBayar($idbayar);
    //echo logTime("cekBayar-end");
    //cek Jatuh Tempo Pelanggan. 
    //cek status masih O ndak?
    if ($mode == "new") {
        if ($Sukses == "Y") { // cek sdh ada detail belum
            $ky2 = $CI->db->query("select * from $tabel where temp_id=$temp_id and isdeleted=0 ")->row_array();
            $statusnow = $ky2["status"];
            if ($statusnow != "O") {
                $Sukses = "T";
                $Pesan = "Gagal Posting, Penjualan sudah diposting";
            }
        }
    }

    if ($Sukses == "Y") {
        // TODO Update Detail
        $CI->db->query("update $tabeldetail set status='C' where temp_id=$temp_id and isdeleted=0");
        //TODO default variable
        $ytpajak        = $databukti["ytpajak"];

        $total          = $databukti["total"];
        $totalbarang    = $databukti["totalbarang"];
        $totalbarangbon = $databukti["totalbarangbon"];
        $totaljasa      = $databukti["totaljasa"];
        $totaljasaorang = $databukti["totaljasaorang"];
        $nobukti        = $databukti["nobukti"];

        $potonganpenjualan = $databukti["potonganpenjualan"];
        $service_charge    = $databukti["service_charge"];
        $pajak             = $databukti["pajak"];
        $grandtotal        = $databukti["grandtotal"];
        $ongkoskirim       = $databukti["ongkoskirim"];
        $ongkospotong      = $databukti["ongkospotong"];
        $grandakhir        = $databukti["grandakhir"];

        // TODO FOR BB
        $forbb["tglposting"]  = ($mode == "new") ? date("Y-m-d") : $databukti["tanggal"];
        $forbb["nobukti"]     = $databukti["nobukti"];
        $forbb["bulan"]       = $databukti["bulan"];
        $forbb["tahun"]       = $databukti["tahun"];
        $forbb["user"]        = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
        $forbb["isdeleted"]   = 0;
        $forbb["created"]     = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]     = $databukti["temp_id"];
        $forbb["temp_idbeli"] = 0;
        $forbb["controller"]  = "Pindahstok";
        $forbb["scope"]       = "hq";
        $forbb["mode"]        = $mode; // date("Y-m-d");
        $forbb["jenis"]       = "pindah"; // date("Y-m-d");

        $status = "C";
        $setHpp = UpdateHPPBarangPindahStok($tabeldetail, $temp_id);
        $Sukses = $setHpp["Sukses"];
        $Pesan  = $setHpp["Pesan"];

        if ($Sukses == "Y") {
            // TODO PENJUALAN  -.> HPP
            //stok dari kantor pusat --> Keluar
            $toStok = [
                "content" => $CI->db->query("select id,idbarang,qty,harga,idsatuan,ytpaket,idpaket,temp_id,total,tothpp from $tabeldetail where temp_id=$temp_id
                                            and isdeleted=0 and jenisitem='barang'")->result_array(),
                "iddivisi" => $databukti["iddivisi"],
                "buktiorder" => "",
                "buktiterima" => "",
                "buktibeli" => "",
                "buktijual" => "",
                "buktipindah" => "$nobukti",
                "buktiretur" => "",
                "buktiopname" => "",
                "jenis" => "pindah", //'order','retur','stokopname','terima','beli','jual'
                "idpelanggan" => $databukti["idpelanggan"],
                "dk" => "K", // O -> Order, D = Masuk , K = Keluar
                "tgl" => $databukti["tglinvoice"],
                "time" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
                "user" => ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"],
                "scope" => "hq",
                "temp_id" => $databukti["temp_id"],
                "controller" => "Pindahstok",
                "ket" => "Pindah Stok ke Outlet $outlet"
            ];

            $bulan = $databukti["bulan"];
            $tahun = $databukti["tahun"];
            //echo logTime("sendToLogStok");
            sendToLogStok($toStok, $bulan, $tahun, $tabeldetail);
            //update barang
            //end stok dari kantor pusat -> 
            //stok masuk ke outlet 
            $toStok = [
                "content" => $CI->db->query("select id,idbarang,qty,harga,idsatuan,ytpaket,idpaket,temp_id,total,tothpp from $tabeldetail where temp_id=$temp_id
                                            and isdeleted=0 and jenisitem='barang'")->result_array(),
                "iddivisi" => $databukti["idoutlet"],
                "buktiorder" => "",
                "buktiterima" => "",
                "buktibeli" => "",
                "buktijual" => "",
                "buktimasuk" => "$nobukti",
                "buktiretur" => "",
                "buktiopname" => "",
                "jenis" => "masuk", //'order','retur','stokopname','terima','beli','jual'
                "idpelanggan" => $databukti["idpelanggan"],
                "dk" => "D", // O -> Order, D = Masuk , K = Keluar
                "tgl" => $databukti["tglinvoice"],
                "time" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
                "user" => ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"],
                "scope" => "hq",
                "temp_id" => $databukti["temp_id"],
                "controller" => "Pindahstok",
                "ket" => "Stok Dari Kantor Pusat"
            ];

            $bulan = $databukti["bulan"];
            $tahun = $databukti["tahun"];
            //echo logTime("sendToLogStok");
            sendToLogStok($toStok, $bulan, $tahun, $tabeldetail);
            //finish input di outlet 

            //
            $detbarang = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and
                                             isdeleted=0 and jenisitem='barang'")->result_array();

            foreach ($detbarang as $dj) {
                $idbarang = $dj["idbarang"];
                $dz = barangShowOne($idbarang);
                $namabarang = $dz["justbarang"];
                $nominalhpp = $dj["hpp"];
                $nominalharga = $dj["harga"];
                $qty = $dj["qty"];
                $totalwoy = floatval($nominalhpp) * floatval($qty);
                $ket = "Pindah Stok ke $outlet - $nobukti - $namabarang - Qty : " . convMoneyCustom($qty, 0) . " , HPP : " . convMoneyCustom($nominalhpp, 0);


                $bbstok = $forbb;
                $bbstok["iddivisi"]    = $databukti["iddivisi"];
                $bbstok["idakun"] = getAkunBB("persBarang");
                $bbstok["dk"] = "2"; // 1=Debet , 2 = Kredit
                $bbstok["nominal"] = $totalwoy;
                $bbstok["uraian"] = $ket;
                $bbstok["idbarang"] = $idbarang;
                $bbstok["hpp"] = $nominalhpp;
                $bbstok["harga"] = $nominalharga;
                $bbstok["jenis"] = "pindah";

                insertBukuBesar($bbstok);
                // TODO PERSEDIAAN BARANG - HPP

                $ketoutlet                   = "Stok dari Kantor Pusat - $nobukti - $namabarang - Qty : " . convMoneyCustom($qty, 0) . " , HPP : " . convMoneyCustom($nominalhpp, 0);
                $bbstokoutlet                = $forbb;
                $bbstokoutlet["iddivisi"]    = $databukti["idoutlet"];
                $bbstokoutlet["idakun"]      = getAkunBB("persBarang");
                $bbstokoutlet["dk"]          = "1"; // 1=Debet , 2 = Kredit
                $bbstokoutlet["nominal"]     = $totalwoy;
                $bbstokoutlet["uraian"]      = $ketoutlet;
                $bbstokoutlet["idbarang"]    = $idbarang;
                $bbstokoutlet["hpp"]         = $nominalhpp;
                $bbstokoutlet["harga"]       = $nominalharga;
                $bbstokoutlet["jenis"]       = "masuk";

                insertBukuBesar($bbstokoutlet);
            }

            //echo logTime("insertLogPelanggan-end");

            $up = array("status" => $status, "sdhbayarservice_charge" => "O", "timeposting" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeposting"]);
            //,"sdhbayarjasaorang"=>"O","sdhbayarbon"=>"O","sdhbayarspv"=>"O","sdhbayarkantor"=>"O"

            if ($mode == "new") {
                $CI->db->where("temp_id", $temp_id);
                $CI->db->update("$tabel", $up);

                $CI->db->query("update $tabeldetail set sdhbayarbon='O' where jenisitem='kitchen' and temp_id='$temp_id' and isdeleted=0");
                $CI->db->query("update $tabeldetail set sdhbayarjasaorang='O',sdhbayarspv='O',sdhbayarkantor='O' where jenisitem='lc'
                                    and temp_id='$temp_id' and isdeleted=0");
            }


            $Pesan = "Berhasil";
            $Sukses = "Y";
        }
        // TODO Log Pelanggan

    }

    if ($Sukses == "T") {
    }

    $hasil = array("Pesan" => $Pesan, "Sukses" => $Sukses);
    return $hasil;
}
function postingPenjualan($Sukses, $temp_id, $mode)
{


    //echo logTime("Start Jual");

    $CI = &get_instance();
    //CEK STATUS SUDAH BUKAN O -> JIKA BELUM -> LANJUT, JIKA SUDAH -> WARNING 
    $tabel = "t_penjualan";
    $tabeldetail = "t_penjualandet";
    $Sukses = "Y";

    //echo logTime("getKetentuanInput");
    $ketentuaninput  = getKetentuanInput();
    //echo logTime("getKetentuanInput-end");
    $ytmekanik       = $ketentuaninput["ytmekanik"];
    $ytjasa       = $ketentuaninput["ytjasa"];


    //echo logTime("rekapTotalPenjualan");
    $rekapTotal = rekapTotalPenjualan($tabel, $tabeldetail, $temp_id);
    //echo logTime("rekapTotalPenjualan-end");
    $sdhbayar = $rekapTotal["sdhbayar"];
    $blmbayar = $rekapTotal["blmbayar"];


    $databukti = $CI->db->query("select *,YEAR(modified) as tahun,MONTH(modified) as bulan,date(modified) as tanggal from $tabel where temp_id=$temp_id")->row_array();
    $status = $databukti["status"];


    if (($status == "C" || $status == "I") && $mode == "new") {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }

    $datadetailpaket = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 and ytpaket='Y'")->result_array();

    $iddivisi = $databukti["iddivisi"];

    //data pelangagn
    $idpelanggan = $databukti["idpelanggan"];
    //echo logTime("getInfoPelanggan");
    $dtpelanggan = getInfoPelanggan($idpelanggan);
    //echo logTime("getInfoPelanggan-end");
    $pelanggan = $dtpelanggan["kode"] . " - " . $dtpelanggan["namalengkap"];

    $idbayar        = $databukti["idbayar"]; //$CI->input->post("idbayar");
    //echo logTime("cekBayar");
    $bayar          = cekBayar($idbayar);
    //echo logTime("cekBayar-end");

    //cek Jatuh Tempo Pelanggan. 


    //cek status masih O ndak?

    if ($mode == "new") {
        if ($Sukses == "Y") { // cek sdh ada detail belum
            $ky2 = $CI->db->query("select * from $tabel where temp_id=$temp_id and isdeleted=0 ")->row_array();
            $statusnow = $ky2["status"];
            if ($statusnow != "O") {
                $Sukses = "T";
                $Pesan = "Gagal Posting, Penjualan sudah diposting";
            }
        }
    }


    if ($Sukses == "Y") { // cek pembayaran jika edc

        if ($bayar == "EDC") {
            $idakun_edc = $databukti["idakun_edc"];
            if ($idakun_edc == "") {
                $Sukses = "T";
                $Pesan = "Cara Bayar EDC, Pilih Akun EDC Terlebih dahulu";
            }
        }
    }

    if ($Sukses == "Y") { // cek detail status
        foreach ($datadetailpaket as $ddp) {
            $stoknotready = $ddp["stoknotready"];
            $hargabelumset = $ddp["hargabelumset"];
            $sdhadadidetail = $ddp["sdhadadidetail"];
            $adadibuktilain = $ddp["adadibuktilain"];

            if ($stoknotready == "Y" || $hargabelumset == "Y" || $sdhadadidetail == "Y" || $adadibuktilain == "Y") {
                $Sukses = "T";
                $Pesan = "Cek Detail Paket, Data Belum Di isi atau Stok Tidak Cukup";
                break;
            }
        }
    }



    if ($mode == "new") {
        if ($Sukses == "Y") { // cek inputbayar
            $kembalian = $databukti["kembalian"];
            $inputbayar = $databukti["inputbayar"];

            if (floatval($kembalian) < 0 && $bayar == "TUNAI") {
                $Sukses = "T";
                $Pesan = "Penjualan Tunai,Nominal Pembayaran Kurang";
            }
        }
    }




    if ($Sukses == "Y") {
        // TODO Update Detail
        $CI->db->query("update $tabeldetail set status='C' where temp_id=$temp_id and isdeleted=0");

        //TODO default variable

        $ytpajak        = $databukti["ytpajak"];

        $total          = $databukti["total"];
        $totalbarang    = $databukti["totalbarang"];
        $totalbarangbon = $databukti["totalbarangbon"];
        $totaljasa      = $databukti["totaljasa"];
        $totaljasaorang = $databukti["totaljasaorang"];
        $nobukti        = $databukti["nobukti"];

        $potonganpenjualan = $databukti["potonganpenjualan"];
        $service_charge    = $databukti["service_charge"];
        $pajak             = $databukti["pajak"];
        $grandtotal        = $databukti["grandtotal"];
        $ongkoskirim       = $databukti["ongkoskirim"];
        $ongkospotong      = $databukti["ongkospotong"];
        $grandakhir        = $databukti["grandakhir"];

        // TODO FOR BB
        $forbb["tglposting"] = ($mode == "new") ? date("Y-m-d") : $databukti["tanggal"];
        $forbb["nobukti"] = $databukti["nobukti"];
        $forbb["iddivisi"] = $databukti["iddivisi"];
        $forbb["bulan"]      = $databukti["bulan"];
        $forbb["tahun"]      = $databukti["tahun"];
        $forbb["user"] = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
        $forbb["isdeleted"] = 0;
        $forbb["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"] = $databukti["temp_id"];
        $forbb["temp_idbeli"] = 0;
        $forbb["controller"] = "Penjualanbarangjasa";
        $forbb["scope"] = "hq";
        $forbb["mode"]      = $mode; // date("Y-m-d");
        $forbb["jenis"]      = "jual"; // date("Y-m-d");


        // TODO 1=Debet , 2 = Kredit
        // TODO JIKA PAJAK          Sisi = 2 lawannya kas/piutang/edc
        if ($ytpajak == "Y") {
            $bbpajak = $forbb;
            $bbpajak["idakun"] = getAkunBB("ppnkeluaran");
            $bbpajak["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbpajak["nominal"] = $pajak;
            $bbpajak["uraian"] = "PPN Penjualan $nobukti ke Pelanggan " . $pelanggan;
            insertBukuBesar($bbpajak);
        }

        // TODO JIKA ADAPOTONGAN       Sisi = 1 -> sama sama dengan kas/piutang/edc menambah sisi aktiva
        if ($potonganpenjualan > 0) {

            $bbpotongan = $forbb;
            $bbpotongan["idakun"] = getAkunBB("potonganpenjualan");
            $bbpotongan["dk"] = "1"; // 1=Debet , 2 = Kredit
            $bbpotongan["nominal"] = $potonganpenjualan;
            $bbpotongan["uraian"] = "Potongan Penjualan $nobukti ke Pelanggan " . $pelanggan;
            insertBukuBesar($bbpotongan);
        }
        // TODO JIKA SERVICE CHARGE
        if ($service_charge > 0) {

            $serviceCharge = $forbb;
            $serviceCharge["idakun"] = getAkunBB("pendServiceCharge");
            $serviceCharge["dk"] = "2"; // 1=Debet , 2 = Kredit
            $serviceCharge["nominal"] = $service_charge;
            $serviceCharge["uraian"] = "Service Charge $nobukti ke Pelanggan " . $pelanggan;
            insertBukuBesar($serviceCharge);

            //hutang service charge
            //hpp service charge
            //HPP Untuk SPV (HPP VS Hutang)
            $bbHtgServCharge = $forbb;
            $bbHtgServCharge["idakun"] = getAkunBB("hutangserviceCharge");
            $bbHtgServCharge["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbHtgServCharge["nominal"] = $service_charge;
            $bbHtgServCharge["uraian"] = "Hutang Service Charge $nobukti ";
            insertBukuBesar($bbHtgServCharge);

            // TODO PERSEDIAAN BARANG - HPP

            $bbhppmami = $forbb;
            $bbhppmami["idakun"] = getAkunBB("hpp_komisi_servcharg");
            $bbhppmami["dk"] = "1"; // 1=Debet , 2 = Kredit
            $bbhppmami["nominal"] = $service_charge;
            $bbhppmami["uraian"] = "Komisi Service Charge $nobukti ";
            insertBukuBesar($bbhppmami);
        }
        // TODO ONGKOS KIRIM   Sisi = 2  //pencatatan akun nominal
        if ($ongkoskirim > 0) {
            $bbongkir = $forbb;
            $bbongkir["idakun"] = getAkunBB("pendOngkosKirim");
            $bbongkir["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbongkir["nominal"] = $ongkoskirim;
            $bbongkir["uraian"] = "Ongkos $nobukti Kirim " . $pelanggan;
            insertBukuBesar($bbongkir);
        }

        // TODO ONGKOS POTONG   Sisi = 2  //pencatatan akun nominal
        if ($ongkospotong > 0) {
            $bbongkir = $forbb;
            $bbongkir["idakun"] = getAkunBB("pendOngkosPotong");
            $bbongkir["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbongkir["nominal"] = $ongkospotong;
            $bbongkir["uraian"] = "Ongkos Potong $nobukti  " . $pelanggan;
            insertBukuBesar($bbongkir);
        }

        // TODO TUNAI -> KAS

        $status = "C";
        $akunbayarkas = getAkunBB("kas");
        $akunbayaredc = $databukti["idakun_edc"];
        $akunpiutang  = getAkunBB("piutangdagang");
        $dgnDP        = $databukti["dgnDP"];


        if ($bayar == "TUNAI") {
            $akunbayar = getAkunBB("kas");
        } elseif ($bayar == "KREDIT") {
            $akunbayar = getAkunBB("piutangdagang");
            $status = "I";
        } elseif ($bayar == "EDC") {
            $akunbayar = $databukti["idakun_edc"];
        }

        if ($bayar == "TUNAI") {
            $bbbayar = $forbb;
            $bbbayar["idakun"] = $akunbayarkas;
            $bbbayar["dk"] = "1"; // 1=Debet , 2 = Kredit
            $bbbayar["nominal"] = $grandakhir;
            $bbbayar["uraian"] = "Penjualan $nobukti ke Pelanggan " . $pelanggan;
            insertBukuBesar($bbbayar);
        } elseif ($bayar == "EDC") {
            if ($dgnDP == "Y") {
                //sdhbayar masuk edc 
                $bbbayar = $forbb;
                $bbbayar["idakun"] = $akunbayaredc;
                $bbbayar["dk"] = "1"; // 1=Debet , 2 = Kredit
                $bbbayar["nominal"] = $sdhbayar;
                $bbbayar["uraian"] = "DP Penjualan $nobukti ke Pelanggan " . $pelanggan;
                insertBukuBesar($bbbayar);
                //blmbayar masuk piutang

                $bbbayar = $forbb;
                $bbbayar["idakun"] = $akunpiutang;
                $bbbayar["dk"] = "1"; // 1=Debet , 2 = Kredit
                $bbbayar["nominal"] = $blmbayar;
                $bbbayar["uraian"] = "Piutang Blm Bayar Penjualan $nobukti ke Pelanggan " . $pelanggan;
                insertBukuBesar($bbbayar);
            } else {

                $bbbayar = $forbb;
                $bbbayar["idakun"] = $akunbayaredc;
                $bbbayar["dk"] = "1"; // 1=Debet , 2 = Kredit
                $bbbayar["nominal"] = $grandakhir;
                $bbbayar["uraian"] = "Penjualan $nobukti ke Pelanggan " . $pelanggan;
                insertBukuBesar($bbbayar);
            }
        } elseif ($bayar == "KREDIT") {
            $timeposting = $databukti["timeposting"];
            $programlama = ($timeposting <= "2021-01-20") ? TRUE : FALSE;

            if (COMPANY_ID == "CITRA UTAMA" && $programlama) {
                $bbbayar = $forbb;
                $bbbayar["idakun"]  = $akunpiutang;
                $bbbayar["dk"]      = "1"; // 1=Debet , 2 = Kredit
                $bbbayar["nominal"] = $grandakhir;
                $bbbayar["uraian"]  = "Penjualan $nobukti ke Pelanggan " . $pelanggan;
                insertBukuBesar($bbbayar);
            } else {
                if ($dgnDP == "Y") {
                    //sdhbayar masuk edc 
                    $bbbayar = $forbb;
                    $bbbayar["idakun"] = $akunbayarkas;
                    $bbbayar["dk"] = "1"; // 1=Debet , 2 = Kredit
                    $bbbayar["nominal"] = $sdhbayar;
                    $bbbayar["uraian"] = "DP Penjualan $nobukti ke Pelanggan " . $pelanggan;
                    insertBukuBesar($bbbayar);
                    //blmbayar masuk piutang

                    $bbbayar = $forbb;
                    $bbbayar["idakun"] = $akunpiutang;
                    $bbbayar["dk"] = "1"; // 1=Debet , 2 = Kredit
                    $bbbayar["nominal"] = $blmbayar;
                    $bbbayar["uraian"] = "Piutang Blm Bayar Penjualan $nobukti ke Pelanggan " . $pelanggan;
                    insertBukuBesar($bbbayar);
                } elseif ($dgnDP == "T") {

                    $bbbayar = $forbb;
                    $bbbayar["idakun"]  = $akunpiutang;
                    $bbbayar["dk"]      = "1"; // 1=Debet , 2 = Kredit
                    $bbbayar["nominal"] = $grandakhir;
                    $bbbayar["uraian"]  = "Penjualan $nobukti ke Pelanggan " . $pelanggan;
                    insertBukuBesar($bbbayar);
                }
            }
        }

        $bbbarang = $forbb;
        $bbbarang["idakun"] = getAkunBB("penjualan");

        $bbbarang["dk"] = "2"; // 1=Debet , 2 = Kredit
        $bbbarang["nominal"] = $totalbarang;
        $bbbarang["uraian"] = "Penjualan $nobukti Barang ke Pelanggan " . $pelanggan;
        insertBukuBesar($bbbarang);

        if ($ytjasa == "Y") {
            if ($totalbarangbon > 0) {
                $bbbarangbon = $forbb;
                $bbbarangbon["idakun"] = getAkunBB("penjualanBon");
                $bbbarangbon["dk"] = "2"; // 1=Debet , 2 = Kredit
                $bbbarangbon["nominal"] = $totalbarangbon;
                $bbbarangbon["uraian"] = "Penjualan $nobukti Kitchen ke Pelanggan " . $pelanggan;
                insertBukuBesar($bbbarangbon);
            }
        }


        if (COMPANY_ID == "BLESSCAFE") {
            if ($totaljasa > 0) {

                $bbjasa = $forbb;
                $bbjasa["idakun"] = getAkunBB("penjualanJasa");
                $bbjasa["dk"] = "2"; // 1=Debet , 2 = Kredit
                $bbjasa["nominal"] = $totaljasa;
                $bbjasa["uraian"] = "Penjualan $nobukti Jasa ke Pelanggan " . $pelanggan;
                insertBukuBesar($bbjasa);
            }
        }


        if ($totaljasaorang > 0) {
            $bbjasa = $forbb;
            $bbjasa["idakun"] = getAkunBB("penjualanJasaOrang");
            $bbjasa["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbjasa["nominal"] = $totaljasaorang;
            $bbjasa["uraian"] = "Penjualan $nobukti Jasa ke Pelanggan " . $pelanggan;
            insertBukuBesar($bbjasa);
        }


        // TODO Kredit -> PIUTANG

        // TODO HPP -> Update HPP BArang Terkini
        //echo logTime("UpdateHPPBarang");
        $setHpp = UpdateHPPBarang($tabeldetail, $temp_id, $iddivisi);
        //echo logTime("UpdateHPPBarang-end");

        $Sukses = $setHpp["Sukses"];
        $Pesan = $setHpp["Pesan"];

        if ($Sukses == "Y") {
            // TODO PENJUALAN  -.> HPP
            $toStok = [
                "content" => $CI->db->query("select id,idbarang,qty,harga,idsatuan,ytpaket,idpaket,temp_id,total,tothpp from $tabeldetail where temp_id=$temp_id
                                            and isdeleted=0 and jenisitem='barang'")->result_array(),
                "iddivisi" => $databukti["iddivisi"],
                "buktiorder" => "",
                "buktiterima" => "",
                "buktibeli" => "",
                "buktijual" => "$nobukti",
                "buktiretur" => "",
                "buktiopname" => "",
                "jenis" => "jual", //'order','retur','stokopname','terima','beli','jual'
                "idpelanggan" => $databukti["idpelanggan"],
                "dk" => "K", // O -> Order, D = Masuk , K = Keluar
                "tgl" => $databukti["tglinvoice"],
                "time" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
                "user" => ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"],
                "scope" => "hq",
                "temp_id" => $databukti["temp_id"],
                "controller" => "Penjualanbarangjasa",
                "ket" => "Jual ke Pelanggan $pelanggan"
            ];

            $bulan = $databukti["bulan"];
            $tahun = $databukti["tahun"];
            //echo logTime("sendToLogStok");
            sendToLogStok($toStok, $bulan, $tahun, $tabeldetail);
            //update barang
            $detbarang = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and
                                             isdeleted=0 and jenisitem='barang'")->result_array();

            foreach ($detbarang as $dj) {
                $idbarang = $dj["idbarang"];
                $dz = barangShowOne($idbarang);
                $namabarang = $dz["justbarang"];
                $nominalhpp = $dj["hpp"];
                $nominalharga = $dj["harga"];
                $qty = $dj["qty"];
                $totalwoy = floatval($nominalhpp) * floatval($qty);
                $ket = "Penjualan $nobukti $namabarang ke $pelanggan Qty : " . convMoneyCustom($qty, 0) . " , HPP : " . convMoneyCustom($nominalhpp, 0);

                $bbstok = $forbb;
                $bbstok["idakun"] = getAkunBB("persBarang");
                $bbstok["dk"] = "2"; // 1=Debet , 2 = Kredit
                $bbstok["nominal"] = $totalwoy;
                $bbstok["uraian"] = $ket;
                $bbstok["idbarang"] = $idbarang;
                $bbstok["hpp"] = $nominalhpp;
                $bbstok["harga"] = $nominalharga;
                $bbstok["jenis"] = "jual";

                insertBukuBesar($bbstok);
                // TODO PERSEDIAAN BARANG - HPP

                $bbhpp = $forbb;
                $idakunhpp = getAkunBB("hpppenjualan");
                // echo $idakunhpp." - ";
                $bbhpp["idakun"] = $idakunhpp; // getAkunBB("hpppenjualan");
                $bbhpp["dk"] = "1"; // 1=Debet , 2 = Kredit
                $bbhpp["nominal"] = $totalwoy;
                $bbhpp["uraian"] = $ket;
                $bbhpp["idbarang"] = $idbarang;
                $bbhpp["hpp"] = $nominalhpp;
                $bbhpp["harga"] = $nominalharga;
                $bbhpp["jenis"] = "jual";

                insertBukuBesar($bbhpp);
            }

            if ($ytjasa == "Y") {
                //hpp lc +
                $detjasaorang = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and
            isdeleted=0 and jenisitem='lc'")->result_array();
                foreach ($detjasaorang as $dj) {
                    $iddetail = $dj["id"];
                    $idbarang = $dj["idbarang"];
                    $dz = SGShowOne($idbarang);
                    $namabarang = $dz["justbarang"];
                    $ket = "Jasa $namabarang ke $pelanggan ";
                    $nominalhpp = $dj["hpp"];
                    $qty = $dj["qty"];
                    $idpaket = $dj["idpaket"];
                    $namapaket = "";
                    if ($idpaket != "") {
                        $namapaket = judulpaket($idpaket);
                    }
                    $ytpaket = ($dj["ytpaket"] == "Y") ? "paket" : "";
                    $tothppnya = floatval($nominalhpp) * floatval($qty);

                    //HPP untuk LC
                    $bbjasaorang = $forbb;
                    $bbjasaorang["idakun"] = getAkunBB("hutangjasaorang");
                    $bbjasaorang["dk"] = "2"; // 1=Debet , 2 = Kredit
                    $bbjasaorang["nominal"] = $tothppnya;
                    $bbjasaorang["uraian"] = $ket;
                    insertBukuBesar($bbjasaorang);

                    // TODO PERSEDIAAN BARANG - HPP

                    $bbhpp = $forbb;
                    $bbhpp["idakun"] = getAkunBB("hppjasaorang");
                    $bbhpp["dk"] = "1"; // 1=Debet , 2 = Kredit
                    $bbhpp["nominal"] = $tothppnya;
                    $bbhpp["uraian"] = $ket;
                    insertBukuBesar($bbhpp);

                    $ketentuan_input = getKetentuanInput();
                    $jasamami = $ketentuan_input["jasamami"];

                    //HPP Untuk SPV (HPP VS Hutang)
                    $nominalmami = floatval($jasamami) * floatval($qty);
                    $bbhutangmami = $forbb;
                    $bbhutangmami["idakun"] = getAkunBB("hutangspv");
                    $bbhutangmami["dk"] = "2"; // 1=Debet , 2 = Kredit
                    $bbhutangmami["nominal"] = $nominalmami;
                    $bbhutangmami["uraian"] = $ket;
                    insertBukuBesar($bbhutangmami);

                    // TODO PERSEDIAAN BARANG - HPP

                    $bbhppmami = $forbb;
                    $bbhppmami["idakun"] = getAkunBB("hppkomisispv");
                    $bbhppmami["dk"] = "1"; // 1=Debet , 2 = Kredit
                    $bbhppmami["nominal"] = $nominalmami;
                    $bbhppmami["uraian"] = $ket;
                    insertBukuBesar($bbhppmami);

                    //HPP Untuk Karyawan (HPP VS Hutang)

                    $jasakary = $ketentuan_input["jasakary"];
                    $nominalkary = floatval($jasakary) * floatval($qty);
                    $bbhutangkarybylc = $forbb;
                    $bbhutangkarybylc["idakun"] = getAkunBB("hutangkomisikary");
                    $bbhutangkarybylc["dk"] = "2"; // 1=Debet , 2 = Kredit
                    $bbhutangkarybylc["nominal"] = $nominalkary;
                    $bbhutangkarybylc["uraian"] = $ket;
                    insertBukuBesar($bbhutangkarybylc);

                    // TODO PERSEDIAAN BARANG - HPP

                    $bbhppkarybylc = $forbb;
                    $bbhppkarybylc["idakun"] = getAkunBB("hppkomisikaryawan");
                    $bbhppkarybylc["dk"] = "1"; // 1=Debet , 2 = Kredit
                    $bbhppkarybylc["nominal"] = $nominalkary;
                    $bbhppkarybylc["uraian"] = $ket;
                    insertBukuBesar($bbhppkarybylc);

                    //log lc
                    $hjual = $dj["harga"];
                    $qty = $dj["qty"];
                    $totaljual = floatval($hjual) * floatval($qty);

                    $logjasaorang["idjasaorang"] = $idbarang;
                    $logjasaorang["iddetail"] = $iddetail;
                    $logjasaorang["ytpaket"] = $ytpaket;
                    $logjasaorang["namapaket"] = $namapaket;
                    $logjasaorang["nobukti"] = $databukti["nobukti"];
                    $logjasaorang["tgl"] = $databukti["tglinvoice"];
                    $logjasaorang["qty"] = $qty;
                    $logjasaorang["hpp"] = $nominalhpp;
                    $logjasaorang["total"] = $tothppnya;
                    $logjasaorang["hjual"] = $hjual;
                    $logjasaorang["totaljual"] = $totaljual;
                    $logjasaorang["iddivisi"] = $databukti["iddivisi"];
                    $logjasaorang["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
                    $logjasaorang["useri"] = $databukti["useri"];
                    $logjasaorang["temp_id"] = $databukti["temp_id"];
                    $logjasaorang["controller"] = "Penjualanbarangjasa";
                    $logjasaorang["scope"] = "hq";
                    $logjasaorang["dk"] = "2";
                    $logjasaorang["ket"] = $ket;

                    $CI->db->insert("log_jasaorang", $logjasaorang);

                    $bulan = $databukti["bulan"];
                    $tahun = $databukti["tahun"];
                    updateJasaOrangBulanan($idbarang, $iddivisi, $bulan, $tahun);
                }
                //hpp kitchen
                $detbarangbon = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and
                            isdeleted=0 and jenisitem='kitchen'")->result_array();
                foreach ($detbarangbon as $dj) {
                    $iddetail = $dj["id"];
                    $idbarang = $dj["idbarang"];
                    $dz = itemKitchenShowOne($idbarang);
                    $namabarang = $dz["justbarang"];
                    $ket = "Jual Barang Kitchen $namabarang ke $pelanggan ";
                    $nominalhpp = $dj["hpp"];
                    $qty = $dj["qty"];
                    $tothppnya = floatval($nominalhpp) * $qty;
                    $ytpaket = ($dj["ytpaket"] == "Y") ? "paket" : "";
                    $idpaket = $dj["idpaket"];
                    $namapaket = "";
                    if ($idpaket != "") {
                        $namapaket = judulpaket($idpaket);
                    }

                    $bbjasaorang = $forbb;
                    $bbjasaorang["idakun"] = getAkunBB("hutangbarangbon");
                    $bbjasaorang["dk"] = "2"; // 1=Debet , 2 = Kredit
                    $bbjasaorang["nominal"] = $tothppnya;
                    $bbjasaorang["uraian"] = $ket;
                    insertBukuBesar($bbjasaorang);
                    // TODO PERSEDIAAN BARANG - HPP

                    $bbhpp = $forbb;
                    $bbhpp["idakun"] = getAkunBB("hppbarangbon");
                    $bbhpp["dk"] = "1"; // 1=Debet , 2 = Kredit
                    $bbhpp["nominal"] = $tothppnya;
                    $bbhpp["uraian"] = $ket;
                    insertBukuBesar($bbhpp);

                    $hjual = $dj["harga"];
                    $qty = $dj["qty"];
                    $totaljual = floatval($hjual) * floatval($qty);

                    //log lc
                    $log_kitchen["idbarang"] = $idbarang;
                    $log_kitchen["iddetail"] = $iddetail;
                    $log_kitchen["ytpaket"] = $ytpaket;
                    $log_kitchen["namapaket"] = $namapaket;
                    $log_kitchen["nobukti"] = $databukti["nobukti"];
                    $log_kitchen["tgl"] = $databukti["tglinvoice"];
                    $log_kitchen["qty"] = $qty;
                    $log_kitchen["hpp"] = $nominalhpp;
                    $log_kitchen["total"] = $tothppnya;
                    $log_kitchen["hjual"] = $hjual;
                    $log_kitchen["totaljual"] = $totaljual;
                    $log_kitchen["iddivisi"] = $databukti["iddivisi"];
                    $log_kitchen["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
                    $log_kitchen["useri"] = $databukti["useri"];
                    $log_kitchen["temp_id"] = $databukti["temp_id"];
                    $log_kitchen["controller"] = "Penjualanbarangjasa";
                    $log_kitchen["scope"] = "hq";
                    $log_kitchen["dk"] = "2";
                    $log_kitchen["ket"] = $ket;

                    $CI->db->insert("log_kitchen", $log_kitchen);

                    $bulan = $databukti["bulan"];
                    $tahun = $databukti["tahun"];
                    updateBarangBonBulanan($idbarang, $iddivisi, $bulan, $tahun);
                }
                // hpp room -> Tidak Ada
                $detjasa = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and
                            isdeleted=0 and jenisitem='room'")->result_array();
                foreach ($detjasa as $dj) {
                    $iddetail = $dj["id"];
                    $idbarang = $dj["idbarang"];
                    $dz = RoomShowOne($idbarang);
                    $namabarang = $dz["justbarang"];
                    $ket = "Jasa $namabarang ke $pelanggan ";
                    $nominalhpp = 0;

                    $hjual = $dj["harga"];
                    $qty = $dj["qty"];
                    $ytpaket = ($dj["ytpaket"] == "Y") ? "paket" : "";

                    $idpaket = $dj["idpaket"];
                    $namapaket = "";
                    if ($idpaket != "") {
                        $namapaket = judulpaket($idpaket);
                    }

                    $tothppnya = floatval($nominalhpp) * floatval($qty);
                    $totaljual = floatval($hjual) * floatval($qty);

                    if (COMPANY_ID == "BLESSCAFE") {
                        $bbjasaorang = $forbb;
                        $bbjasaorang["idakun"] = getAkunBB("hutangroom");
                        $bbjasaorang["dk"] = "2"; // 1=Debet , 2 = Kredit
                        $bbjasaorang["nominal"] = $nominalhpp;
                        $bbjasaorang["uraian"] = $ket;
                        insertBukuBesar($bbjasaorang);

                        $bbhpp = $forbb;
                        $bbhpp["idakun"] = getAkunBB("hpproom");
                        $bbhpp["dk"] = "1"; // 1=Debet , 2 = Kredit
                        $bbhpp["nominal"] = $nominalhpp;
                        $bbhpp["uraian"] = $ket;
                        insertBukuBesar($bbhpp);
                    } else {
                        $idpendapatanjasa = getAkunBB("pendapatanjasa"); //pendapatanjasa
                        $bbjasaorang = $forbb;
                        $bbjasaorang["idakun"] = $idpendapatanjasa;
                        $bbjasaorang["dk"] = "2"; // 1=Debet , 2 = Kredit
                        $bbjasaorang["nominal"] = $totaljual;
                        $bbjasaorang["uraian"] = $ket;
                        insertBukuBesar($bbjasaorang);
                        // TODO PERSEDIAAN BARANG - HPP

                        // $bbhpp = $forbb;
                        // $bbhpp["idakun"] = getAkunBB("hpproom");
                        // $bbhpp["dk"] = "1"; // 1=Debet , 2 = Kredit
                        // $bbhpp["nominal"] = $nominalhpp;
                        // $bbhpp["uraian"] = $ket;
                        // insertBukuBesar($bbhpp);
                    }





                    $log_jasa["idjasa"] = $idbarang;
                    $log_jasa["iddetail"] = $iddetail;
                    $log_jasa["ytpaket"] = $ytpaket;
                    $log_jasa["namapaket"] = $namapaket;
                    $log_jasa["nobukti"] = $databukti["nobukti"];
                    $log_jasa["tgl"] = $databukti["tglinvoice"];
                    $log_jasa["qty"] = $qty;
                    $log_jasa["hpp"] = $nominalhpp;
                    $log_jasa["total"] = $tothppnya;
                    $log_jasa["hjual"] = $hjual;
                    $log_jasa["totaljual"] = $totaljual;
                    $log_jasa["iddivisi"] = $databukti["iddivisi"];
                    $log_jasa["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
                    $log_jasa["useri"] = $databukti["useri"];
                    $log_jasa["temp_id"] = $databukti["temp_id"];
                    $log_jasa["controller"] = "Penjualanbarangjasa";
                    $log_jasa["scope"] = "hq";
                    $log_jasa["dk"] = "1";
                    $log_jasa["ket"] = $ket;

                    $CI->db->insert("log_jasa", $log_jasa);
                    $bulan = $databukti["bulan"];
                    $tahun = $databukti["tahun"];
                    updateJasaBulanan($idbarang, $iddivisi, $bulan, $tahun);
                }
                // TODO LOG PAKET
                // hpp room -> Tidak Ada
                $detpaket = $CI->db->query("select idpaket,ifnull(sum(total),0) as jml from $tabeldetail where temp_id=$temp_id and
                        isdeleted=0 and ytpaket='Y' group by idpaket")->result_array();
                foreach ($detpaket as $dj) {
                    $idpaket = $dj["idpaket"];
                    $dz = PaketShowOne($idpaket);
                    $namapaket = $dz["nama"];
                    $ket = "Penjualan Paket $namapaket ke $pelanggan ";
                    $hargapaket = $dj["jml"];

                    $log_paket["idpaket"] = $idpaket;
                    $log_paket["nobukti"] = $databukti["nobukti"];
                    $log_paket["tgl"] = $databukti["tglinvoice"];
                    $log_paket["dk"] = "1";
                    $log_paket["qty"] = 1;
                    $log_paket["total"] = $hargapaket;
                    $log_paket["iddivisi"] = $databukti["iddivisi"];
                    $log_paket["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
                    $log_paket["useri"] = $databukti["useri"];
                    $log_paket["temp_id"] = $databukti["temp_id"];
                    $log_paket["controller"] = "Penjualanbarangjasa";
                    $log_paket["scope"] = "hq";
                    $log_paket["ket"] = $ket;

                    $CI->db->insert("log_paket", $log_paket);

                    $bulan = $databukti["bulan"];
                    $tahun = $databukti["tahun"];
                    updatePaketBulanan($idpaket, $iddivisi, $bulan, $tahun);
                }
            }






            //jika pakai mekanik 
            if ($ytmekanik == "Y") {
                $idmekanik = $databukti["idmekanik"];
                $logmekanik["idmekanik"] = $idmekanik;
                $logmekanik["iddetail"] = $iddetail;
                $logmekanik["ytpaket"] = $ytpaket;
                $logmekanik["namapaket"] = $namapaket;
                $logmekanik["nobukti"] = $databukti["nobukti"];
                $logmekanik["tgl"] = $databukti["tglinvoice"];
                $logmekanik["qty"] = 1;
                // $logmekanik["hpp"] = $nominalhpp;
                $jasamekanik = 0;
                $logmekanik["total"] = $jasamekanik;
                // $logmekanik["hjual"] = $hjual;
                // $logmekanik["totaljual"] = $totaljual;
                $logmekanik["iddivisi"] = $databukti["iddivisi"];
                $logmekanik["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
                $logmekanik["useri"] = $databukti["useri"];
                $logmekanik["temp_id"] = $databukti["temp_id"];
                $logmekanik["controller"] = "Penjualanbarangjasa";
                $logmekanik["scope"] = "hq";
                $logmekanik["dk"] = "1";
                // $logmekanik["ket"] = $ket;

                $CI->db->insert("log_mekanik", $logmekanik);

                $bulan = ($mode == "new") ? date("m") : $databukti["bulanretur"];
                $tahun = ($mode == "new") ? date("Y") : $databukti["tahunretur"];
                updateJasaMekanikBulanan($idmekanik, $iddivisi, $bulan, $tahun);
            }

            $logpelanggan["idpelanggan"] = $databukti["idpelanggan"];
            $logpelanggan["buktijual"] = $databukti["nobukti"];
            $logpelanggan["buktibayar"] = "";
            $logpelanggan["tgl"] = $databukti["tglinvoice"];
            $logpelanggan["iddivisi"] = $databukti["iddivisi"];
            $logpelanggan["total"] = $total;
            $logpelanggan["pajak"] = $pajak;
            $logpelanggan["grandtotal"] = $grandakhir;
            $logpelanggan["jenis"] = $bayar; //TUNAI,KREDIT,BAYAR
            $logpelanggan["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
            $logpelanggan["useri"] = $CI->session->userdata("username");
            $logpelanggan["temp_id"] = $databukti["temp_id"];
            $logpelanggan["controller"] = "Penjualanbarangjasa";
            $logpelanggan["scope"] = "hq";
            $logpelanggan["sdhbayar"] = $sdhbayar;
            $logpelanggan["blmbayar"] = $blmbayar;

            //echo logTime("insertLogPelanggan");
            insertLogPelanggan($logpelanggan);
            //echo logTime("insertLogPelanggan-end");

            $up = array("status" => $status, "sdhbayarservice_charge" => "O", "timeposting" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeposting"]);
            //,"sdhbayarjasaorang"=>"O","sdhbayarbon"=>"O","sdhbayarspv"=>"O","sdhbayarkantor"=>"O"

            if ($mode == "new") {
                $CI->db->where("temp_id", $temp_id);
                $CI->db->update("$tabel", $up);

                $CI->db->query("update $tabeldetail set sdhbayarbon='O' where jenisitem='kitchen' and temp_id='$temp_id' and isdeleted=0");
                $CI->db->query("update $tabeldetail set sdhbayarjasaorang='O',sdhbayarspv='O',sdhbayarkantor='O' where jenisitem='lc'
                                    and temp_id='$temp_id' and isdeleted=0");
            }


            $Pesan = "Berhasil";
            $Sukses = "Y";

            // $log_input = array("penjualan",$temp_id,$status,$databukti["nobukti"],$databukti["modified"],NULL,NULL,0,'Y');
            //echo logTime("save_log_input");
            $log_input = array(
                "transaksi" => "penjualan",
                "temp_id" => $temp_id,
                "status" => $status,
                "nobukti" => $databukti["nobukti"],
                "modified" => $databukti["modified"],
                "timeretur" => NULL,
                "nobuktiretur" => NULL,
                "temp_idbeli" => 0,
                "sdheksekusi" => 'Y',
                "bulan" => $databukti["bulan"],
                "tahun" => $databukti["tahun"],
                "waktu_eksekusi" => date("Y-m-d H:i:s")
            );

            //save_log_input($log_input);


            //echo logTime("save_log_input-end");

        }
        // TODO Log Pelanggan

    }

    if ($Sukses == "T") {
    }

    $hasil = array("Pesan" => $Pesan, "Sukses" => $Sukses);
    return $hasil;
}

function postingPindahOutlet($Sukses, $temp_id, $mode)
{

    $CI = &get_instance();
    $tabel       = "t_pindahantaroutlet";
    $tabeldetail = "t_pindahantaroutletdet";
    $Sukses      = "Y";
   
    $databukti = $CI->db->query("select *,YEAR(modified) as tahun,MONTH(modified) as bulan,date(modified) as tanggal from $tabel where temp_id=$temp_id")->row_array();
    $status = $databukti["status"];



    if (($status == "C" || $status == "I") && $mode == "new") {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }

    $iddivisi       = $databukti["iddivisi"];

    if ($mode == "new") {
        if ($Sukses == "Y") { // cek sdh ada detail belum
            // $dx = $CI->db->query("select * from $tabel where temp_id=$temp_id and isdeleted=0")->row_array();
            // print_r($dx);
            // // echo $CI->db->last_query();
            // $statusnow = $dx["status"];
            // echo "ini statusnya $statusnow";
            if ($status != "O") {
                $Sukses = "T";
                $Pesan = "Gagal Posting, Pindah Antar Outlet sudah diposting";
            }
        }
    }


    if ($Sukses == "Y") {
        // TODO Update Detail
        $CI->db->query("update $tabeldetail set status='C' where temp_id=$temp_id and isdeleted=0");
        //TODO default variable
        $nobukti        = $databukti["nobukti"];

        $forbb["tglposting"]  = ($mode == "new") ? date("Y-m-d") : $databukti["tanggal"];
        $forbb["nobukti"]     = $databukti["nobukti"];
        $forbb["iddivisi"]    = $databukti["iddivisi"];
        $forbb["bulan"]       = $databukti["bulan"];
        $forbb["tahun"]       = $databukti["tahun"];
        $forbb["user"]        = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
        $forbb["isdeleted"]   = 0;
        $forbb["created"]     = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]     = $databukti["temp_id"];
        $forbb["temp_idbeli"] = 0;
        $forbb["controller"]  = "Pindahantaroutlet";
        $forbb["scope"]       = "hq";
        $forbb["mode"]        = $mode; // date("Y-m-d");
        $forbb["jenis"]       = "jual"; // date("Y-m-d");


        $forbbKantorPusat             = $forbb;
        $forbbKantorPusat["iddivisi"] = getIdKantorPusat();

        $forbbNexOutlet             = $forbb;
        $forbbNexOutlet["iddivisi"] = $databukti["idoutlet"];

        $outlet_asal   = getDivisiById($databukti["iddivisi"]);
        $outlet_terima = getDivisiById($databukti["idoutlet"]);

        // TODO TUNAI -> KAS

        $status     = "C";
        $setHpp     = UpdateHPPBarangIkanMati($tabeldetail, $temp_id, $iddivisi);
        rekapTotalPenjualan($tabel, $tabeldetail, $temp_id);

        $Sukses = $setHpp["Sukses"];
        $Pesan = $setHpp["Pesan"];

        if ($Sukses == "Y") {
            // TODO PENJUALAN  -.> HPP
            $toStok = [
                "content" => $CI->db->query("select id,idbarang,qty,harga,idsatuan,ytpaket,idpaket,temp_id,total,tothpp from $tabeldetail where temp_id=$temp_id
                                            and isdeleted=0 and jenisitem='barang'")->result_array(),
                "iddivisi" => $databukti["iddivisi"],
                "buktiorder" => "",
                "buktiterima" => "",
                "buktibeli" => "",
                "buktijual" => "$nobukti",
                "buktiretur" => "",
                "buktiopname" => "",
                "jenis" => "jual", //'order','retur','stokopname','terima','beli','jual'
                "idpelanggan" => $databukti["idpelanggan"],
                "dk" => "K", // O -> Order, D = Masuk , K = Keluar
                "tgl" => $databukti["tglinvoice"],
                "time" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
                "user" => ($mode == "new") ? $databukti["useri"] : $databukti["usere"],
                "scope" => "hq",
                "temp_id" => $databukti["temp_id"],
                "controller" => "Pindahantaroutlet",
                "ket" => "Pindah Outlet"
            ];

            $bulan = $databukti["bulan"];
            $tahun = $databukti["tahun"];
            sendToLogStok($toStok, $bulan, $tahun, $tabeldetail);
            $detbarang = $CI->db->query("select a.*,b.kategori from $tabeldetail a 
                                         left join m_kategoribarang b on a.idkategori=b.id
                                         where a.temp_id=$temp_id 
                                         and a.isdeleted=0 and a.jenisitem='barang'")->result_array();

            foreach ($detbarang as $dj) {
                $idbarang     = $dj["idbarang"];
                $dz           = barangShowOne($idbarang);
                $namabarang   = $dz["justbarang"];
                $nominalhpp   = $dj["hpp"];
                $nominalharga = $dj["harga"];
                $qty          = $dj["qty"];
                $totalwoy     = floatval($nominalhpp) * floatval($qty);
                $ket          = "Pindah Stok Outlet Dari $outlet_asal Ke $outlet_terima ,   $nobukti $namabarang Qty : " . convMoneyCustom($qty, 0) . " , HPP : " . convMoneyCustom($nominalhpp, 0);

                //bb for asal outlet
                $bbstok             = $forbb;
                $bbstok["idakun"]   = getAkunBB("persBarang");
                $bbstok["dk"]       = "2"; // 1=Debet , 2 = Kredit
                $bbstok["nominal"]  = $totalwoy;
                $bbstok["uraian"]   = $ket;
                $bbstok["idbarang"] = $idbarang;
                $bbstok["hpp"]      = $nominalhpp;
                $bbstok["harga"]    = $nominalharga;
                $bbstok["jenis"]    = "jual";

                insertBukuBesar($bbstok);
                
                $kategori = $dj["kategori"];
                
                if($kategori=="IKAN"){
                    $akunhutang = getAkunBB("hutangStokProduksi");
                }else{
                    $akunhutang = getAkunBB("hutangStokNonProduksi");
                }

                $bbhutang             = $forbb;
                $bbhutang["idakun"]   = $akunhutang; // getAkunBB("hpppenjualan");
                $bbhutang["dk"]       = "1"; // 1=Debet , 2 = Kredit
                $bbhutang["nominal"]  = $totalwoy;
                $bbhutang["uraian"]   = $ket;
                $bbhutang["idbarang"] = $idbarang;
                $bbhutang["hpp"]      = $nominalhpp;
                $bbhutang["harga"]    = $nominalharga;
                $bbhutang["jenis"]    = "jual";

                insertBukuBesar($bbhutang);


                if($kategori=="IKAN"){
                    $akunpiutang = getAkunBB("piutangOutletStokProduksi");
                }else{
                    $akunpiutang = getAkunBB("piutangOutletStokNonProduksi");
                }

                //bb for kantor pusat

                $bbpiutang             = $forbbKantorPusat;
                $ket                   = "Pindah Stok Outlet Dari $outlet_asal Ke $outlet_terima ,   $nobukti $namabarang Qty : " . convMoneyCustom($qty, 0) . " , HPP : " . convMoneyCustom($nominalhpp, 0);
                $bbpiutang["idakun"]   = $akunpiutang; // getAkunBB("hpppenjualan");
                $bbpiutang["dk"]       = "2"; // 1=Debet , 2 = Kredit
                $bbpiutang["nominal"]  = $totalwoy;
                $bbpiutang["uraian"]   = $ket;
                $bbpiutang["idbarang"] = $idbarang;
                $bbpiutang["hpp"]      = $nominalhpp;
                $bbpiutang["harga"]    = $nominalharga;
                $bbpiutang["idoutlet"] = $databukti["iddivisi"];
                insertBukuBesar($bbpiutang);


                $bbpiutangkirim             = $forbbKantorPusat;
                $ket                        = "Kirim Stok Outlet ke $outlet_terima dari $outlet_asal  ,   $nobukti $namabarang Qty : " . convMoneyCustom($qty, 0) . " , HPP : " . convMoneyCustom($nominalhpp, 0);
                $bbpiutangkirim["idakun"]   = $akunpiutang; // getAkunBB("hpppenjualan");
                $bbpiutangkirim["dk"]       = "1"; // 1=Debet , 2 = Kredit
                $bbpiutangkirim["nominal"]  = $totalwoy;
                $bbpiutangkirim["uraian"]   = $ket;
                $bbpiutangkirim["idbarang"] = $idbarang;
                $bbpiutangkirim["hpp"]      = $nominalhpp;
                $bbpiutangkirim["harga"]    = $nominalharga;
                $bbpiutangkirim["idoutlet"]      = $databukti["idoutlet"];
                insertBukuBesar($bbpiutangkirim);

                //bb for next outlet

                $bbstokkirim             = $forbbNexOutlet;
                $bbstokkirim["idakun"]   = getAkunBB("persBarang");
                $bbstokkirim["dk"]       = "1"; // 1=Debet , 2 = Kredit
                $bbstokkirim["nominal"]  = $totalwoy;
                $bbstokkirim["uraian"]   = $ket;
                $bbstokkirim["idbarang"] = $idbarang;
                $bbstokkirim["hpp"]      = $nominalhpp;
                $bbstokkirim["harga"]    = $nominalharga;
                $bbstokkirim["jenis"]    = "beli";

                insertBukuBesar($bbstokkirim);
                
                $kategori = $dj["kategori"];
                
                if($kategori=="IKAN"){
                    $akunhutang = getAkunBB("hutangStokProduksi");
                }else{
                    $akunhutang = getAkunBB("hutangStokNonProduksi");
                }

                $bbhutangkirim             = $forbbNexOutlet;
                $bbhutangkirim["idakun"]   = $akunhutang; // getAkunBB("hpppenjualan");
                $bbhutangkirim["dk"]       =  "2"; // 1=Debet , 2 = Kredit
                $bbhutangkirim["nominal"]  = $totalwoy;
                $bbhutangkirim["uraian"]   = $ket;
                $bbhutangkirim["idbarang"] = $idbarang;
                $bbhutangkirim["hpp"]      = $nominalhpp;
                $bbhutangkirim["harga"]    = $nominalharga;
                $bbhutangkirim["jenis"]    = "beli";
                insertBukuBesar($bbhutangkirim);
            }

            $toStokNextOutlet = [
                "content" => $CI->db->query("select id,idbarang,qty,harga,idsatuan,ytpaket,idpaket,temp_id,total,tothpp from $tabeldetail where temp_id=$temp_id
                                            and isdeleted=0 and jenisitem='barang'")->result_array(),
                "iddivisi" => $databukti["idoutlet"],
                "buktiorder" => "",
                "buktiterima" => "",
                "buktibeli" => "$nobukti",
                "buktijual" => "",
                "buktiretur" => "",
                "buktiopname" => "",
                "jenis" => "beli", //'order','retur','stokopname','terima','beli','jual'
                "idpelanggan" => $databukti["idpelanggan"],
                "dk" => "D", // O -> Order, D = Masuk , K = Keluar
                "tgl" => $databukti["tglinvoice"],
                "time" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
                "user" => ($mode == "new") ? $databukti["useri"] : $databukti["usere"],
                "scope" => "hq",
                "temp_id" => $databukti["temp_id"],
                "controller" => "Pindah Outlet",
                "ket" => "Pindah Outlet"
            ];

            $bulan = $databukti["bulan"];
            $tahun = $databukti["tahun"];
            sendToLogStok($toStokNextOutlet, $bulan, $tahun, $tabeldetail);

            $up = array("status" => $status, "sdhbayarservice_charge" => "O", "timeposting" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeposting"]);
            if ($mode == "new") {
                $CI->db->where("temp_id", $temp_id);
                $CI->db->update("$tabel", $up);

                $CI->db->query("update $tabeldetail set sdhbayarbon='O' where jenisitem='kitchen' and temp_id='$temp_id' and isdeleted=0");
                $CI->db->query("update $tabeldetail set sdhbayarjasaorang='O',sdhbayarspv='O',sdhbayarkantor='O' where jenisitem='lc'
                                    and temp_id='$temp_id' and isdeleted=0");
            }
            $Pesan = "Berhasil";
            $Sukses = "Y";
        }

    }

    if ($Sukses == "T") {
    }

    $hasil = array("Pesan" => $Pesan, "Sukses" => $Sukses);
    return $hasil;
}

function postingIkanMatiSusut($Sukses, $temp_id, $mode)
{
    //echo logTime("Start Jual");

    $CI = &get_instance();
    //CEK STATUS SUDAH BUKAN O -> JIKA BELUM -> LANJUT, JIKA SUDAH -> WARNING 
    $tabel       = "t_ikanmatisusut";
    $tabeldetail = "t_ikanmatisusutdet";
    $Sukses      = "Y";
    


    $databukti = $CI->db->query("select *,YEAR(modified) as tahun,MONTH(modified) as bulan,date(modified) as tanggal from $tabel where temp_id=$temp_id")->row_array();
    $status = $databukti["status"];


    if (($status == "C" || $status == "I") && $mode == "new") {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }


    $iddivisi = $databukti["iddivisi"];
    $idbayar        = $databukti["idbayar"]; //$CI->input->post("idbayar");
    //echo logTime("cekBayar");
    $bayar          = cekBayar($idbayar);

    if ($mode == "new") {
        if ($Sukses == "Y") { // cek sdh ada detail belum
            $ky2 = $CI->db->query("select * from $tabel where temp_id=$temp_id and isdeleted=0 ")->row_array();
            $statusnow = $ky2["status"];
            if ($statusnow != "O") {
                $Sukses = "T";
                $Pesan = "Gagal Posting, Mati Susut sudah diposting";
            }
        }
    }




    if ($Sukses == "Y") {
        // TODO Update Detail
        $CI->db->query("update $tabeldetail set status='C' where temp_id=$temp_id and isdeleted=0");

        //TODO default variable
 
        $nobukti        = $databukti["nobukti"];

        // TODO FOR BB
        $forbb["tglposting"]  = ($mode == "new") ? date("Y-m-d") : $databukti["tanggal"];
        $forbb["nobukti"]     = $databukti["nobukti"];
        $forbb["iddivisi"]    = $databukti["iddivisi"];
        $forbb["bulan"]       = $databukti["bulan"];
        $forbb["tahun"]       = $databukti["tahun"];
        $forbb["user"]        = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
        $forbb["isdeleted"]   = 0;
        $forbb["created"]     = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]     = $databukti["temp_id"];
        $forbb["temp_idbeli"] = 0;
        $forbb["controller"]  = "Ikanmatisusut";
        $forbb["scope"]       = "hq";
        $forbb["mode"]        = $mode; // date("Y-m-d");
        $forbb["jenis"]       = "jual"; // date("Y-m-d");


        $forbbKantorPusat             = $forbb;
        $forbbKantorPusat["iddivisi"] = getIdKantorPusat();

        // TODO TUNAI -> KAS

        $status     = "C";
        $setHpp     = UpdateHPPBarangIkanMati($tabeldetail, $temp_id, $iddivisi);
        rekapTotalPenjualan($tabel, $tabeldetail, $temp_id);

        $Sukses = $setHpp["Sukses"];
        $Pesan = $setHpp["Pesan"];

        if ($Sukses == "Y") {
            // TODO PENJUALAN  -.> HPP
            $toStok = [
                "content" => $CI->db->query("select id,idbarang,qty,harga,idsatuan,ytpaket,idpaket,temp_id,total,tothpp from $tabeldetail where temp_id=$temp_id
                                            and isdeleted=0 and jenisitem='barang'")->result_array(),
                "iddivisi" => $databukti["iddivisi"],
                "buktiorder" => "",
                "buktiterima" => "",
                "buktibeli" => "",
                "buktijual" => "$nobukti",
                "buktiretur" => "",
                "buktiopname" => "",
                "jenis" => "jual", //'order','retur','stokopname','terima','beli','jual'
                "idpelanggan" => $databukti["idpelanggan"],
                "dk" => "K", // O -> Order, D = Masuk , K = Keluar
                "tgl" => $databukti["tglinvoice"],
                "time" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
                "user" => ($mode == "new") ? $databukti["useri"] : $databukti["usere"],
                "scope" => "hq",
                "temp_id" => $databukti["temp_id"],
                "controller" => "Ikanmatisusut",
                "ket" => "Ikan Mati Susut"
            ];

            $bulan = $databukti["bulan"];
            $tahun = $databukti["tahun"];
            //echo logTime("sendToLogStok");
            sendToLogStok($toStok, $bulan, $tahun, $tabeldetail);
            //update barang
            $detbarang = $CI->db->query("select a.*,b.kategori from $tabeldetail a 
                                         left join m_kategoribarang b on a.idkategori=b.id
                                         where a.temp_id=$temp_id 
                                         and a.isdeleted=0 and a.jenisitem='barang'")->result_array();

            foreach ($detbarang as $dj) {
                $idbarang     = $dj["idbarang"];
                $dz           = barangShowOne($idbarang);
                $namabarang   = $dz["justbarang"];
                $nominalhpp   = $dj["hpp"];
                $nominalharga = $dj["harga"];
                $qty          = $dj["qty"];
                $totalwoy     = floatval($nominalhpp) * floatval($qty);
                $ket          = "Ikan Mati/Susut $nobukti $namabarang Qty : " . convMoneyCustom($qty, 0) . " , HPP : " . convMoneyCustom($nominalhpp, 0);

                $bbstok             = $forbb;
                $bbstok["idakun"]   = getAkunBB("persBarang");
                $bbstok["dk"]       = "2"; // 1=Debet , 2 = Kredit
                $bbstok["nominal"]  = $totalwoy;
                $bbstok["uraian"]   = $ket;
                $bbstok["idbarang"] = $idbarang;
                $bbstok["hpp"]      = $nominalhpp;
                $bbstok["harga"]    = $nominalharga;
                $bbstok["jenis"]    = "jual";

                insertBukuBesar($bbstok);
                
                //Cek Stok Produksi atau Non Produksi 
                //Jika Stok Produksi (hutangStokProduksi)
                //Jika Stok Non Produksi (hutangStokNonProduksi)
                $kategori = $dj["kategori"];
                
                if($kategori=="IKAN"){
                    $akunhutang = getAkunBB("hutangStokProduksi");
                }else{
                    $akunhutang = getAkunBB("hutangStokNonProduksi");
                }

                $bbhutang             = $forbb;
                $idakunhpp            = $akunhutang;
                $bbhutang["idakun"]   = $idakunhpp; // getAkunBB("hpppenjualan");
                $bbhutang["dk"]       = "1"; // 1=Debet , 2 = Kredit
                $bbhutang["nominal"]  = $totalwoy;
                $bbhutang["uraian"]   = $ket;
                $bbhutang["idbarang"] = $idbarang;
                $bbhutang["hpp"]      = $nominalhpp;
                $bbhutang["harga"]    = $nominalharga;
                $bbhutang["jenis"]    = "jual";

                insertBukuBesar($bbhutang);


                //kantor pusat Ekseksu Langsung.

                if($kategori=="IKAN"){
                    $akunpiutang = getAkunBB("piutangOutletStokProduksi");
                }else{
                    $akunpiutang = getAkunBB("piutangOutletStokNonProduksi");
                }

                $bbpiutang             = $forbbKantorPusat;
                $bbpiutang["idakun"]   = $akunpiutang; // getAkunBB("hpppenjualan");
                $bbpiutang["dk"]       = "2"; // 1=Debet , 2 = Kredit
                $bbpiutang["nominal"]  = $totalwoy;
                $bbpiutang["uraian"]   = $ket;
                $bbpiutang["idbarang"] = $idbarang;
                $bbpiutang["hpp"]      = $nominalhpp;
                $bbpiutang["harga"]    = $nominalharga;
                $bbpiutang["jenis"]    = "jual";
                $bbpiutang["idoutlet"]  = $databukti["iddivisi"];

                insertBukuBesar($bbpiutang);

                $bb_biaya = $forbbKantorPusat;
                $bb_biaya["idakun"]   = getAkunBB("biayaikanmatisusut"); // getAkunBB("hpppenjualan");
                $bb_biaya["dk"]       = "1"; // 1=Debet , 2 = Kredit
                $bb_biaya["nominal"]  = $totalwoy;
                $bb_biaya["uraian"]   = $ket;
                $bb_biaya["idbarang"] = $idbarang;
                $bb_biaya["hpp"]      = $nominalhpp;
                $bb_biaya["harga"]    = $nominalharga;
                $bb_biaya["jenis"]    = "jual";
                insertBukuBesar($bb_biaya);


            }

            $up = array("status" => $status, "sdhbayarservice_charge" => "O", "timeposting" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeposting"]);
            //,"sdhbayarjasaorang"=>"O","sdhbayarbon"=>"O","sdhbayarspv"=>"O","sdhbayarkantor"=>"O"

            if ($mode == "new") {
                $CI->db->where("temp_id", $temp_id);
                $CI->db->update("$tabel", $up);

                $CI->db->query("update $tabeldetail set sdhbayarbon='O' where jenisitem='kitchen' and temp_id='$temp_id' and isdeleted=0");
                $CI->db->query("update $tabeldetail set sdhbayarjasaorang='O',sdhbayarspv='O',sdhbayarkantor='O' where jenisitem='lc'
                                    and temp_id='$temp_id' and isdeleted=0");
            }

            $Pesan = "Berhasil";
            $Sukses = "Y";
        }

    }

    if ($Sukses == "T") {
    }

    $hasil = array("Pesan" => $Pesan, "Sukses" => $Sukses);
    return $hasil;
}

function postingReturIkanMatiSusut($Sukses, $temp_id, $mode)
{
    //echo logTime("Start Jual");

    $CI = &get_instance();
    //CEK STATUS SUDAH BUKAN O -> JIKA BELUM -> LANJUT, JIKA SUDAH -> WARNING 
    $tabel       = "t_ikanmatisusut";
    $tabeldetail = "t_ikanmatisusutdet";
    $Sukses      = "Y";
    


    $databukti = $CI->db->query("select *,YEAR(modified) as tahun,MONTH(modified) as bulan,date(modified) as tanggal from $tabel where temp_id=$temp_id")->row_array();
    $status = $databukti["status"];


    if (($status == "R") && $mode == "new") {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }


    $iddivisi = $databukti["iddivisi"];
    $idbayar        = $databukti["idbayar"]; //$CI->input->post("idbayar");
    //echo logTime("cekBayar");
    $bayar          = cekBayar($idbayar);

    if ($mode == "new") {
        if ($Sukses == "Y") { // cek sdh ada detail belum
            $ky2 = $CI->db->query("select * from $tabel where temp_id=$temp_id and isdeleted=0 ")->row_array();
            $statusnow = $ky2["status"];
            if ($statusnow == "R") {
                $Sukses = "T";
                $Pesan = "Gagal Posting, Mati Susut sudah diposting";
            }
        }
    }


    if ($Sukses == "Y") {
        // TODO Update Detail
        $CI->db->query("update $tabeldetail set status='C' where temp_id=$temp_id and isdeleted=0");

        //TODO default variable
 
        $nobukti        = $databukti["nobukti"];

        // TODO FOR BB
        $forbb["tglposting"]  = ($mode == "new") ? date("Y-m-d") : $databukti["tanggal"];
        $forbb["nobukti"]     = $databukti["nobukti"];
        $forbb["iddivisi"]    = $databukti["iddivisi"];
        $forbb["bulan"]       = $databukti["bulan"];
        $forbb["tahun"]       = $databukti["tahun"];
        $forbb["user"]        = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
        $forbb["isdeleted"]   = 0;
        $forbb["created"]     = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]     = $databukti["temp_id"];
        $forbb["temp_idbeli"] = 0;
        $forbb["controller"]  = "Ikanmatisusut";
        $forbb["scope"]       = "hq";
        $forbb["mode"]        = $mode; // date("Y-m-d");
        $forbb["jenis"]       = "retur"; // date("Y-m-d");


        $forbbKantorPusat             = $forbb;
        $forbbKantorPusat["iddivisi"] = getIdKantorPusat();

        $status     = "C";

        if ($Sukses == "Y") {
            // TODO PENJUALAN  -.> HPP
            $toStok = [
                "content" => $CI->db->query("select id,idbarang,qty,harga,hpp,idsatuan,ytpaket,idpaket,temp_id,total,tothpp from $tabeldetail where temp_id=$temp_id
                                            and isdeleted=0 and jenisitem='barang'")->result_array(),
                "iddivisi" => $databukti["iddivisi"],
                "buktiorder" => "",
                "buktiterima" => "",
                "buktibeli" => "",
                "buktijual" => "$nobukti",
                "buktiretur" => "",
                "buktiopname" => "",
                "jenis" => "returjual", //'order','retur','stokopname','terima','beli','jual'
                "idpelanggan" => $databukti["idpelanggan"],
                "dk" => "D", // O -> Order, D = Masuk , K = Keluar
                "tgl" => $databukti["tglinvoice"],
                "time" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
                "user" => ($mode == "new") ? $databukti["useri"] : $databukti["usere"],
                "scope" => "hq",
                "temp_id" => $databukti["temp_id"],
                "controller" => "Ikanmatisusut",
                "ket" => "Ikan Mati Susut"
            ];

            $bulan = $databukti["bulan"];
            $tahun = $databukti["tahun"];
            //echo logTime("sendToLogStok");
            sendToLogStok($toStok, $bulan, $tahun, $tabeldetail);
            //update barang
            $detbarang = $CI->db->query("select a.*,b.kategori from $tabeldetail a 
                                         left join m_kategoribarang b on a.idkategori=b.id
                                         where a.temp_id=$temp_id 
                                         and a.isdeleted=0 and a.jenisitem='barang'")->result_array();

            foreach ($detbarang as $dj) {
                $idbarang     = $dj["idbarang"];
                $dz           = barangShowOne($idbarang);
                $namabarang   = $dz["justbarang"];
                $nominalhpp   = $dj["hpp"];
                $nominalharga = $dj["harga"];
                $qty          = $dj["qty"];
                $totalwoy     = floatval($nominalhpp) * floatval($qty);
                $ket          = "Retur Ikan Mati/Susut $nobukti $namabarang Qty : " . convMoneyCustom($qty, 0) . " , HPP : " . convMoneyCustom($nominalhpp, 0);

                $bbstok             = $forbb;
                $bbstok["idakun"]   = getAkunBB("persBarang");
                $bbstok["dk"]       = "1"; // 1=Debet , 2 = Kredit retur jadi 1
                $bbstok["nominal"]  = $totalwoy;
                $bbstok["uraian"]   = $ket;
                $bbstok["idbarang"] = $idbarang;
                $bbstok["hpp"]      = $nominalhpp;
                $bbstok["harga"]    = $nominalharga;
                $bbstok["jenis"]    = "returjual";

                insertBukuBesar($bbstok);
                
                //Cek Stok Produksi atau Non Produksi 
                //Jika Stok Produksi (hutangStokProduksi)
                //Jika Stok Non Produksi (hutangStokNonProduksi)
                $kategori = $dj["kategori"];
                
                if($kategori=="IKAN"){
                    $akunhutang = getAkunBB("hutangStokProduksi");
                }else{
                    $akunhutang = getAkunBB("hutangStokNonProduksi");
                }

                $bbhutang             = $forbb;
                $idakunhpp            = $akunhutang;
                $bbhutang["idakun"]   = $idakunhpp; // getAkunBB("hpppenjualan");
                $bbhutang["dk"]       = "2"; // 1=Debet , 2 = Kredit Retur Jadi 2
                $bbhutang["nominal"]  = $totalwoy;
                $bbhutang["uraian"]   = $ket;
                $bbhutang["idbarang"] = $idbarang;
                $bbhutang["hpp"]      = $nominalhpp;
                $bbhutang["harga"]    = $nominalharga;
                $bbhutang["jenis"]    = "returjual";

                insertBukuBesar($bbhutang);


                //kantor pusat Ekseksu Langsung.

                if($kategori=="IKAN"){
                    $akunpiutang = getAkunBB("piutangOutletStokProduksi");
                }else{
                    $akunpiutang = getAkunBB("piutangOutletStokNonProduksi");
                }

                $bbpiutang             = $forbbKantorPusat;
                $bbpiutang["idakun"]   = $akunpiutang; // getAkunBB("hpppenjualan");
                $bbpiutang["dk"]       = "1"; // 1=Debet , 2 = Kredit Retur jadi 2
                $bbpiutang["nominal"]  = $totalwoy;
                $bbpiutang["uraian"]   = $ket;
                $bbpiutang["idbarang"] = $idbarang;
                $bbpiutang["hpp"]      = $nominalhpp;
                $bbpiutang["harga"]    = $nominalharga;
                $bbpiutang["jenis"]    = "returjual";

                $bb_biaya = $forbbKantorPusat;
                $bb_biaya["idakun"]   = getAkunBB("biayaikanmatisusut"); // getAkunBB("hpppenjualan");
                $bb_biaya["dk"]       = "2"; // 1=Debet , 2 = Kredit Retur jadi 2
                $bb_biaya["nominal"]  = $totalwoy;
                $bb_biaya["uraian"]   = $ket;
                $bb_biaya["idbarang"] = $idbarang;
                $bb_biaya["hpp"]      = $nominalhpp;
                $bb_biaya["harga"]    = $nominalharga;
                $bb_biaya["jenis"]    = "returjual";


            }

            $up = array("status" => "R", "sdhbayarservice_charge" => "O", "timeretur" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeretur"]);
            //,"sdhbayarjasaorang"=>"O","sdhbayarbon"=>"O","sdhbayarspv"=>"O","sdhbayarkantor"=>"O"

            if ($mode == "new") {
                $CI->db->where("temp_id", $temp_id);
                $CI->db->update("$tabel", $up);

                // $CI->db->query("update $tabeldetail set sdhbayarbon='O' where jenisitem='kitchen' and temp_id='$temp_id' and isdeleted=0");
                // $CI->db->query("update $tabeldetail set sdhbayarjasaorang='O',sdhbayarspv='O',sdhbayarkantor='O' where jenisitem='lc'
                //                     and temp_id='$temp_id' and isdeleted=0");
            }

            $Pesan = "Berhasil";
            $Sukses = "Y";
        }

    }

    if ($Sukses == "T") {
    }

    $hasil = array("Pesan" => $Pesan, "Sukses" => $Sukses);
    return $hasil;
}

function postingPenjualanOutlet($Sukses, $temp_id, $mode)
{


    //echo logTime("Start Jual");

    $CI = &get_instance();
    //CEK STATUS SUDAH BUKAN O -> JIKA BELUM -> LANJUT, JIKA SUDAH -> WARNING 
    $tabel = "t_penjualanoutlet";
    $tabeldetail = "t_penjualanoutletdet";
    $Sukses = "Y";

    //echo logTime("getKetentuanInput");
    $ketentuaninput  = getKetentuanInput();
    //echo logTime("getKetentuanInput-end");
    $ytmekanik       = $ketentuaninput["ytmekanik"];
    $ytjasa          = $ketentuaninput["ytjasa"];


    //echo logTime("rekapTotalPenjualan");
    $rekapTotal = rekapTotalPenjualan($tabel, $tabeldetail, $temp_id);
    //echo logTime("rekapTotalPenjualan-end");
    $sdhbayar = $rekapTotal["sdhbayar"];
    $blmbayar = $rekapTotal["blmbayar"];


    $databukti = $CI->db->query("select *,YEAR(modified) as tahun,MONTH(modified) as bulan,date(modified) as tanggal from $tabel where temp_id=$temp_id")->row_array();
    $status = $databukti["status"];


    if (($status == "C" || $status == "I") && $mode == "new") {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }

    $datadetailpaket = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 and ytpaket='Y'")->result_array();

    $iddivisi = $databukti["iddivisi"];

    //data pelangagn
    $idpelanggan = $databukti["idpelanggan"];
    //echo logTime("getInfoPelanggan");
    $dtpelanggan = getInfoPelanggan($idpelanggan);
    //echo logTime("getInfoPelanggan-end");
    $pelanggan = $dtpelanggan["kode"] . " - " . $dtpelanggan["namalengkap"];

    $idbayar        = $databukti["idbayar"]; //$CI->input->post("idbayar");
    //echo logTime("cekBayar");
    $bayar          = cekBayar($idbayar);
    //echo logTime("cekBayar-end");

    //cek Jatuh Tempo Pelanggan. 


    //cek status masih O ndak?

    if ($mode == "new") {
        if ($Sukses == "Y") { // cek sdh ada detail belum
            $ky2 = $CI->db->query("select * from $tabel where temp_id=$temp_id and isdeleted=0 ")->row_array();
            $statusnow = $ky2["status"];
            if ($statusnow != "O") {
                $Sukses = "T";
                $Pesan = "Gagal Posting, Penjualan sudah diposting";
            }
        }
    }


    if ($Sukses == "Y") { // cek pembayaran jika edc

        if ($bayar == "EDC") {
            $idakun_edc = $databukti["idakun_edc"];
            if ($idakun_edc == "") {
                $Sukses = "T";
                $Pesan = "Cara Bayar EDC, Pilih Akun EDC Terlebih dahulu";
            }
        }
    }

    if ($Sukses == "Y") { // cek detail status
        foreach ($datadetailpaket as $ddp) {
            $stoknotready = $ddp["stoknotready"];
            $hargabelumset = $ddp["hargabelumset"];
            $sdhadadidetail = $ddp["sdhadadidetail"];
            $adadibuktilain = $ddp["adadibuktilain"];

            if ($stoknotready == "Y" || $hargabelumset == "Y" || $sdhadadidetail == "Y" || $adadibuktilain == "Y") {
                $Sukses = "T";
                $Pesan = "Cek Detail Paket, Data Belum Di isi atau Stok Tidak Cukup";
                break;
            }
        }
    }

    if ($mode == "new") {
        if ($Sukses == "Y") { // cek inputbayar
            $kembalian = $databukti["kembalian"];
            $inputbayar = $databukti["inputbayar"];

            if (floatval($kembalian) < 0 && $bayar == "TUNAI") {
                $Sukses = "T";
                $Pesan = "Penjualan Tunai,Nominal Pembayaran Kurang";
            }
        }
    }

    $cekKasOutlet = getKasOutlet($iddivisi);
    $Sukses       = $cekKasOutlet["Sukses"];
    $Pesan        = $cekKasOutlet["Pesan"];
    $idakunkas    = $cekKasOutlet["idakunkas"];

    if ($Sukses == "Y") {
        // TODO Update Detail
        $CI->db->query("update $tabeldetail set status='C' where temp_id=$temp_id and isdeleted=0");
        //TODO default variable
        $ytpajak        = $databukti["ytpajak"];
        $total          = $databukti["total"];
        $totalbarang    = $databukti["totalbarang"];
        $totalbarangbon = $databukti["totalbarangbon"];
        $totaljasa      = $databukti["totaljasa"];
        $totaljasaorang = $databukti["totaljasaorang"];
        $nobukti        = $databukti["nobukti"];
        $potonganpenjualan = $databukti["potonganpenjualan"];
        $service_charge    = $databukti["service_charge"];
        $pajak             = $databukti["pajak"];
        $grandtotal        = $databukti["grandtotal"];
        $ongkoskirim       = $databukti["ongkoskirim"];
        $ongkospotong      = $databukti["ongkospotong"];
        $grandakhir        = $databukti["grandakhir"];

        // TODO FOR BB
        $forbb["tglposting"] = ($mode == "new") ? date("Y-m-d") : $databukti["tanggal"];
        $forbb["nobukti"] = $databukti["nobukti"];
        $forbb["iddivisi"] = $databukti["iddivisi"];
        $forbb["bulan"]      = $databukti["bulan"];
        $forbb["tahun"]      = $databukti["tahun"];
        $forbb["user"] = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
        $forbb["isdeleted"] = 0;
        $forbb["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"] = $databukti["temp_id"];
        $forbb["temp_idbeli"] = 0;
        $forbb["controller"] = "Penjualanbarangjasa";
        $forbb["scope"] = "hq";
        $forbb["mode"]      = $mode; // date("Y-m-d");
        $forbb["jenis"]      = "jual"; // date("Y-m-d");

        // TODO 1=Debet , 2 = Kredit
        // TODO JIKA PAJAK          Sisi = 2 lawannya kas/piutang/edc
        if ($ytpajak == "Y") {
            $bbpajak = $forbb;
            $bbpajak["idakun"] = getAkunBB("ppnkeluaran");
            $bbpajak["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbpajak["nominal"] = $pajak;
            $bbpajak["uraian"] = "PPN Penjualan $nobukti ke Pelanggan " . $pelanggan;
            insertBukuBesar($bbpajak);
        }

        // TODO JIKA ADAPOTONGAN       Sisi = 1 -> sama sama dengan kas/piutang/edc menambah sisi aktiva
        if ($potonganpenjualan > 0) {

            $bbpotongan = $forbb;
            $bbpotongan["idakun"] = getAkunBB("potonganpenjualan");
            $bbpotongan["dk"] = "1"; // 1=Debet , 2 = Kredit
            $bbpotongan["nominal"] = $potonganpenjualan;
            $bbpotongan["uraian"] = "Potongan Penjualan $nobukti ke Pelanggan " . $pelanggan;
            insertBukuBesar($bbpotongan);
        }
        // TODO JIKA SERVICE CHARGE
        if ($service_charge > 0) {

            $serviceCharge = $forbb;
            $serviceCharge["idakun"] = getAkunBB("pendServiceCharge");
            $serviceCharge["dk"] = "2"; // 1=Debet , 2 = Kredit
            $serviceCharge["nominal"] = $service_charge;
            $serviceCharge["uraian"] = "Service Charge $nobukti ke Pelanggan " . $pelanggan;
            insertBukuBesar($serviceCharge);

            //hutang service charge
            //hpp service charge
            //HPP Untuk SPV (HPP VS Hutang)
            $bbHtgServCharge = $forbb;
            $bbHtgServCharge["idakun"] = getAkunBB("hutangserviceCharge");
            $bbHtgServCharge["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbHtgServCharge["nominal"] = $service_charge;
            $bbHtgServCharge["uraian"] = "Hutang Service Charge $nobukti ";
            insertBukuBesar($bbHtgServCharge);

            // TODO PERSEDIAAN BARANG - HPP

            $bbhppmami = $forbb;
            $bbhppmami["idakun"] = getAkunBB("hpp_komisi_servcharg");
            $bbhppmami["dk"] = "1"; // 1=Debet , 2 = Kredit
            $bbhppmami["nominal"] = $service_charge;
            $bbhppmami["uraian"] = "Komisi Service Charge $nobukti ";
            insertBukuBesar($bbhppmami);
        }
        // TODO ONGKOS KIRIM   Sisi = 2  //pencatatan akun nominal
        if ($ongkoskirim > 0) {
            $bbongkir = $forbb;
            $bbongkir["idakun"] = getAkunBB("pendOngkosKirim");
            $bbongkir["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbongkir["nominal"] = $ongkoskirim;
            $bbongkir["uraian"] = "Ongkos $nobukti Kirim " . $pelanggan;
            insertBukuBesar($bbongkir);
        }

        // TODO ONGKOS POTONG   Sisi = 2  //pencatatan akun nominal
        if ($ongkospotong > 0) {
            $bbongkir = $forbb;
            $bbongkir["idakun"] = getAkunBB("pendOngkosPotong");
            $bbongkir["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbongkir["nominal"] = $ongkospotong;
            $bbongkir["uraian"] = "Ongkos Potong $nobukti  " . $pelanggan;
            insertBukuBesar($bbongkir);
        }

        // TODO TUNAI -> KAS

        $status = "C";
        
        
        $akunbayaredc = $databukti["idakun_edc"];
        $akunpiutang  = getAkunBB("piutangdagang");
        $dgnDP        = $databukti["dgnDP"];


        if ($bayar == "TUNAI") {
            $akunbayar = getAkunBB("kas");
        } elseif ($bayar == "KREDIT") {
            $akunbayar = getAkunBB("piutangdagang");
            $status = "I";
        } elseif ($bayar == "EDC") {
            $akunbayar = $databukti["idakun_edc"];
        }

        if ($bayar == "TUNAI") {
            $bbbayar = $forbb;
            $bbbayar["idakun"] = $idakunkas;
            $bbbayar["dk"] = "1"; // 1=Debet , 2 = Kredit
            $bbbayar["nominal"] = $grandakhir;
            $bbbayar["uraian"] = "Penjualan $nobukti ke Pelanggan " . $pelanggan;
            insertBukuBesar($bbbayar);
        } elseif ($bayar == "EDC") {
            if ($dgnDP == "Y") {
                //sdhbayar masuk edc 
                $bbbayar = $forbb;
                $bbbayar["idakun"] = $akunbayaredc;
                $bbbayar["dk"] = "1"; // 1=Debet , 2 = Kredit
                $bbbayar["nominal"] = $sdhbayar;
                $bbbayar["uraian"] = "DP Penjualan $nobukti ke Pelanggan " . $pelanggan;
                insertBukuBesar($bbbayar);
                //blmbayar masuk piutang

                $bbbayar = $forbb;
                $bbbayar["idakun"] = $akunpiutang;
                $bbbayar["dk"] = "1"; // 1=Debet , 2 = Kredit
                $bbbayar["nominal"] = $blmbayar;
                $bbbayar["uraian"] = "Piutang Blm Bayar Penjualan $nobukti ke Pelanggan " . $pelanggan;
                insertBukuBesar($bbbayar);
            } else {

                $bbbayar = $forbb;
                $bbbayar["idakun"] = $akunbayaredc;
                $bbbayar["dk"] = "1"; // 1=Debet , 2 = Kredit
                $bbbayar["nominal"] = $grandakhir;
                $bbbayar["uraian"] = "Penjualan $nobukti ke Pelanggan " . $pelanggan;
                insertBukuBesar($bbbayar);
            }
        } elseif ($bayar == "KREDIT") {
            $timeposting = $databukti["timeposting"];
            $programlama = ($timeposting <= "2021-01-20") ? TRUE : FALSE;

            if (COMPANY_ID == "CITRA UTAMA" && $programlama) {
                $bbbayar = $forbb;
                $bbbayar["idakun"]  = $akunpiutang;
                $bbbayar["dk"]      = "1"; // 1=Debet , 2 = Kredit
                $bbbayar["nominal"] = $grandakhir;
                $bbbayar["uraian"]  = "Penjualan $nobukti ke Pelanggan " . $pelanggan;
                insertBukuBesar($bbbayar);
            } else {
                if ($dgnDP == "Y") {
                    //sdhbayar masuk edc 
                    $bbbayar = $forbb;
                    $bbbayar["idakun"] = $idakunkas;
                    $bbbayar["dk"] = "1"; // 1=Debet , 2 = Kredit
                    $bbbayar["nominal"] = $sdhbayar;
                    $bbbayar["uraian"] = "DP Penjualan $nobukti ke Pelanggan " . $pelanggan;
                    insertBukuBesar($bbbayar);
                    //blmbayar masuk piutang

                    $bbbayar = $forbb;
                    $bbbayar["idakun"] = $akunpiutang;
                    $bbbayar["dk"] = "1"; // 1=Debet , 2 = Kredit
                    $bbbayar["nominal"] = $blmbayar;
                    $bbbayar["uraian"] = "Piutang Blm Bayar Penjualan $nobukti ke Pelanggan " . $pelanggan;
                    insertBukuBesar($bbbayar);
                } elseif ($dgnDP == "T") {

                    $bbbayar = $forbb;
                    $bbbayar["idakun"]  = $akunpiutang;
                    $bbbayar["dk"]      = "1"; // 1=Debet , 2 = Kredit
                    $bbbayar["nominal"] = $grandakhir;
                    $bbbayar["uraian"]  = "Penjualan $nobukti ke Pelanggan " . $pelanggan;
                    insertBukuBesar($bbbayar);
                }
            }
        }

        $bbbarang = $forbb;
        $bbbarang["idakun"] = getAkunBB("penjualan");

        $bbbarang["dk"] = "2"; // 1=Debet , 2 = Kredit
        $bbbarang["nominal"] = $totalbarang;
        $bbbarang["uraian"] = "Penjualan $nobukti Barang ke Pelanggan " . $pelanggan;
        insertBukuBesar($bbbarang);

        if ($ytjasa == "Y") {
            if ($totalbarangbon > 0) {
                $bbbarangbon = $forbb;
                $bbbarangbon["idakun"] = getAkunBB("penjualanBon");
                $bbbarangbon["dk"] = "2"; // 1=Debet , 2 = Kredit
                $bbbarangbon["nominal"] = $totalbarangbon;
                $bbbarangbon["uraian"] = "Penjualan $nobukti Kitchen ke Pelanggan " . $pelanggan;
                insertBukuBesar($bbbarangbon);
            }
        }


        if (COMPANY_ID == "BLESSCAFE") {
            if ($totaljasa > 0) {

                $bbjasa = $forbb;
                $bbjasa["idakun"] = getAkunBB("penjualanJasa");
                $bbjasa["dk"] = "2"; // 1=Debet , 2 = Kredit
                $bbjasa["nominal"] = $totaljasa;
                $bbjasa["uraian"] = "Penjualan $nobukti Jasa ke Pelanggan " . $pelanggan;
                insertBukuBesar($bbjasa);
            }
        }


        if ($totaljasaorang > 0) {
            $bbjasa = $forbb;
            $bbjasa["idakun"] = getAkunBB("penjualanJasaOrang");
            $bbjasa["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbjasa["nominal"] = $totaljasaorang;
            $bbjasa["uraian"] = "Penjualan $nobukti Jasa ke Pelanggan " . $pelanggan;
            insertBukuBesar($bbjasa);
        }


        // TODO Kredit -> PIUTANG

        // TODO HPP -> Update HPP BArang Terkini
        //echo logTime("UpdateHPPBarang");
        $setHpp = UpdateHPPBarang($tabeldetail, $temp_id, $iddivisi);
        //echo logTime("UpdateHPPBarang-end");

        $Sukses = $setHpp["Sukses"];
        $Pesan = $setHpp["Pesan"];

        if ($Sukses == "Y") {
            // TODO PENJUALAN  -.> HPP
            $toStok = [
                "content" => $CI->db->query("select id,idbarang,qty,harga,idsatuan,ytpaket,idpaket,temp_id,total,tothpp from $tabeldetail where temp_id=$temp_id
                                            and isdeleted=0 and jenisitem='barang'")->result_array(),
                "iddivisi" => $databukti["iddivisi"],
                "buktiorder" => "",
                "buktiterima" => "",
                "buktibeli" => "",
                "buktijual" => "$nobukti",
                "buktiretur" => "",
                "buktiopname" => "",
                "jenis" => "jual", //'order','retur','stokopname','terima','beli','jual'
                "idpelanggan" => $databukti["idpelanggan"],
                "dk" => "K", // O -> Order, D = Masuk , K = Keluar
                "tgl" => $databukti["tglinvoice"],
                "time" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
                "user" => ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"],
                "scope" => "hq",
                "temp_id" => $databukti["temp_id"],
                "controller" => "Penjualanbarangjasa",
                "ket" => "Jual ke Pelanggan $pelanggan"
            ];

            $bulan = $databukti["bulan"];
            $tahun = $databukti["tahun"];
            //echo logTime("sendToLogStok");
            sendToLogStok($toStok, $bulan, $tahun, $tabeldetail);
            //update barang
            $detbarang = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and
                                             isdeleted=0 and jenisitem='barang'")->result_array();

            foreach ($detbarang as $dj) {
                $idbarang = $dj["idbarang"];
                $dz = barangShowOne($idbarang);
                $namabarang = $dz["justbarang"];
                $nominalhpp = $dj["hpp"];
                $nominalharga = $dj["harga"];
                $qty = $dj["qty"];
                $totalwoy = floatval($nominalhpp) * floatval($qty);
                $ket = "Penjualan $nobukti $namabarang ke $pelanggan Qty : " . convMoneyCustom($qty, 0) . " , HPP : " . convMoneyCustom($nominalhpp, 0);

                $bbstok = $forbb;
                $bbstok["idakun"] = getAkunBB("persBarang");
                $bbstok["dk"] = "2"; // 1=Debet , 2 = Kredit
                $bbstok["nominal"] = $totalwoy;
                $bbstok["uraian"] = $ket;
                $bbstok["idbarang"] = $idbarang;
                $bbstok["hpp"] = $nominalhpp;
                $bbstok["harga"] = $nominalharga;
                $bbstok["jenis"] = "jual";

                insertBukuBesar($bbstok);
                // TODO PERSEDIAAN BARANG - HPP

                $bbhpp = $forbb;
                $idakunhpp = getAkunBB("hpppenjualan");
                // echo $idakunhpp." - ";
                $bbhpp["idakun"] = $idakunhpp; // getAkunBB("hpppenjualan");
                $bbhpp["dk"] = "1"; // 1=Debet , 2 = Kredit
                $bbhpp["nominal"] = $totalwoy;
                $bbhpp["uraian"] = $ket;
                $bbhpp["idbarang"] = $idbarang;
                $bbhpp["hpp"] = $nominalhpp;
                $bbhpp["harga"] = $nominalharga;
                $bbhpp["jenis"] = "jual";

                insertBukuBesar($bbhpp);
            }

            if ($ytjasa == "Y") {
                //hpp lc +
                $detjasaorang = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and
            isdeleted=0 and jenisitem='lc'")->result_array();
                foreach ($detjasaorang as $dj) {
                    $iddetail = $dj["id"];
                    $idbarang = $dj["idbarang"];
                    $dz = SGShowOne($idbarang);
                    $namabarang = $dz["justbarang"];
                    $ket = "Jasa $namabarang ke $pelanggan ";
                    $nominalhpp = $dj["hpp"];
                    $qty = $dj["qty"];
                    $idpaket = $dj["idpaket"];
                    $namapaket = "";
                    if ($idpaket != "") {
                        $namapaket = judulpaket($idpaket);
                    }
                    $ytpaket = ($dj["ytpaket"] == "Y") ? "paket" : "";
                    $tothppnya = floatval($nominalhpp) * floatval($qty);

                    //HPP untuk LC
                    $bbjasaorang = $forbb;
                    $bbjasaorang["idakun"] = getAkunBB("hutangjasaorang");
                    $bbjasaorang["dk"] = "2"; // 1=Debet , 2 = Kredit
                    $bbjasaorang["nominal"] = $tothppnya;
                    $bbjasaorang["uraian"] = $ket;
                    insertBukuBesar($bbjasaorang);

                    // TODO PERSEDIAAN BARANG - HPP

                    $bbhpp = $forbb;
                    $bbhpp["idakun"] = getAkunBB("hppjasaorang");
                    $bbhpp["dk"] = "1"; // 1=Debet , 2 = Kredit
                    $bbhpp["nominal"] = $tothppnya;
                    $bbhpp["uraian"] = $ket;
                    insertBukuBesar($bbhpp);

                    $ketentuan_input = getKetentuanInput();
                    $jasamami = $ketentuan_input["jasamami"];

                    //HPP Untuk SPV (HPP VS Hutang)
                    $nominalmami = floatval($jasamami) * floatval($qty);
                    $bbhutangmami = $forbb;
                    $bbhutangmami["idakun"] = getAkunBB("hutangspv");
                    $bbhutangmami["dk"] = "2"; // 1=Debet , 2 = Kredit
                    $bbhutangmami["nominal"] = $nominalmami;
                    $bbhutangmami["uraian"] = $ket;
                    insertBukuBesar($bbhutangmami);

                    // TODO PERSEDIAAN BARANG - HPP

                    $bbhppmami = $forbb;
                    $bbhppmami["idakun"] = getAkunBB("hppkomisispv");
                    $bbhppmami["dk"] = "1"; // 1=Debet , 2 = Kredit
                    $bbhppmami["nominal"] = $nominalmami;
                    $bbhppmami["uraian"] = $ket;
                    insertBukuBesar($bbhppmami);

                    //HPP Untuk Karyawan (HPP VS Hutang)

                    $jasakary = $ketentuan_input["jasakary"];
                    $nominalkary = floatval($jasakary) * floatval($qty);
                    $bbhutangkarybylc = $forbb;
                    $bbhutangkarybylc["idakun"] = getAkunBB("hutangkomisikary");
                    $bbhutangkarybylc["dk"] = "2"; // 1=Debet , 2 = Kredit
                    $bbhutangkarybylc["nominal"] = $nominalkary;
                    $bbhutangkarybylc["uraian"] = $ket;
                    insertBukuBesar($bbhutangkarybylc);

                    // TODO PERSEDIAAN BARANG - HPP

                    $bbhppkarybylc = $forbb;
                    $bbhppkarybylc["idakun"] = getAkunBB("hppkomisikaryawan");
                    $bbhppkarybylc["dk"] = "1"; // 1=Debet , 2 = Kredit
                    $bbhppkarybylc["nominal"] = $nominalkary;
                    $bbhppkarybylc["uraian"] = $ket;
                    insertBukuBesar($bbhppkarybylc);

                    //log lc
                    $hjual = $dj["harga"];
                    $qty = $dj["qty"];
                    $totaljual = floatval($hjual) * floatval($qty);

                    $logjasaorang["idjasaorang"] = $idbarang;
                    $logjasaorang["iddetail"] = $iddetail;
                    $logjasaorang["ytpaket"] = $ytpaket;
                    $logjasaorang["namapaket"] = $namapaket;
                    $logjasaorang["nobukti"] = $databukti["nobukti"];
                    $logjasaorang["tgl"] = $databukti["tglinvoice"];
                    $logjasaorang["qty"] = $qty;
                    $logjasaorang["hpp"] = $nominalhpp;
                    $logjasaorang["total"] = $tothppnya;
                    $logjasaorang["hjual"] = $hjual;
                    $logjasaorang["totaljual"] = $totaljual;
                    $logjasaorang["iddivisi"] = $databukti["iddivisi"];
                    $logjasaorang["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
                    $logjasaorang["useri"] = $databukti["useri"];
                    $logjasaorang["temp_id"] = $databukti["temp_id"];
                    $logjasaorang["controller"] = "Penjualanbarangjasa";
                    $logjasaorang["scope"] = "hq";
                    $logjasaorang["dk"] = "2";
                    $logjasaorang["ket"] = $ket;

                    $CI->db->insert("log_jasaorang", $logjasaorang);

                    $bulan = $databukti["bulan"];
                    $tahun = $databukti["tahun"];
                    updateJasaOrangBulanan($idbarang, $iddivisi, $bulan, $tahun);
                }
                //hpp kitchen
                $detbarangbon = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and
                            isdeleted=0 and jenisitem='kitchen'")->result_array();
                foreach ($detbarangbon as $dj) {
                    $iddetail = $dj["id"];
                    $idbarang = $dj["idbarang"];
                    $dz = itemKitchenShowOne($idbarang);
                    $namabarang = $dz["justbarang"];
                    $ket = "Jual Barang Kitchen $namabarang ke $pelanggan ";
                    $nominalhpp = $dj["hpp"];
                    $qty = $dj["qty"];
                    $tothppnya = floatval($nominalhpp) * $qty;
                    $ytpaket = ($dj["ytpaket"] == "Y") ? "paket" : "";
                    $idpaket = $dj["idpaket"];
                    $namapaket = "";
                    if ($idpaket != "") {
                        $namapaket = judulpaket($idpaket);
                    }

                    $bbjasaorang = $forbb;
                    $bbjasaorang["idakun"] = getAkunBB("hutangbarangbon");
                    $bbjasaorang["dk"] = "2"; // 1=Debet , 2 = Kredit
                    $bbjasaorang["nominal"] = $tothppnya;
                    $bbjasaorang["uraian"] = $ket;
                    insertBukuBesar($bbjasaorang);
                    // TODO PERSEDIAAN BARANG - HPP

                    $bbhpp = $forbb;
                    $bbhpp["idakun"] = getAkunBB("hppbarangbon");
                    $bbhpp["dk"] = "1"; // 1=Debet , 2 = Kredit
                    $bbhpp["nominal"] = $tothppnya;
                    $bbhpp["uraian"] = $ket;
                    insertBukuBesar($bbhpp);

                    $hjual = $dj["harga"];
                    $qty = $dj["qty"];
                    $totaljual = floatval($hjual) * floatval($qty);

                    //log lc
                    $log_kitchen["idbarang"] = $idbarang;
                    $log_kitchen["iddetail"] = $iddetail;
                    $log_kitchen["ytpaket"] = $ytpaket;
                    $log_kitchen["namapaket"] = $namapaket;
                    $log_kitchen["nobukti"] = $databukti["nobukti"];
                    $log_kitchen["tgl"] = $databukti["tglinvoice"];
                    $log_kitchen["qty"] = $qty;
                    $log_kitchen["hpp"] = $nominalhpp;
                    $log_kitchen["total"] = $tothppnya;
                    $log_kitchen["hjual"] = $hjual;
                    $log_kitchen["totaljual"] = $totaljual;
                    $log_kitchen["iddivisi"] = $databukti["iddivisi"];
                    $log_kitchen["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
                    $log_kitchen["useri"] = $databukti["useri"];
                    $log_kitchen["temp_id"] = $databukti["temp_id"];
                    $log_kitchen["controller"] = "Penjualanbarangjasa";
                    $log_kitchen["scope"] = "hq";
                    $log_kitchen["dk"] = "2";
                    $log_kitchen["ket"] = $ket;

                    $CI->db->insert("log_kitchen", $log_kitchen);

                    $bulan = $databukti["bulan"];
                    $tahun = $databukti["tahun"];
                    updateBarangBonBulanan($idbarang, $iddivisi, $bulan, $tahun);
                }
                // hpp room -> Tidak Ada
                $detjasa = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and
                            isdeleted=0 and jenisitem='room'")->result_array();
                foreach ($detjasa as $dj) {
                    $iddetail = $dj["id"];
                    $idbarang = $dj["idbarang"];
                    $dz = RoomShowOne($idbarang);
                    $namabarang = $dz["justbarang"];
                    $ket = "Jasa $namabarang ke $pelanggan ";
                    $nominalhpp = 0;

                    $hjual = $dj["harga"];
                    $qty = $dj["qty"];
                    $ytpaket = ($dj["ytpaket"] == "Y") ? "paket" : "";

                    $idpaket = $dj["idpaket"];
                    $namapaket = "";
                    if ($idpaket != "") {
                        $namapaket = judulpaket($idpaket);
                    }

                    $tothppnya = floatval($nominalhpp) * floatval($qty);
                    $totaljual = floatval($hjual) * floatval($qty);

                    if (COMPANY_ID == "BLESSCAFE") {
                        $bbjasaorang = $forbb;
                        $bbjasaorang["idakun"] = getAkunBB("hutangroom");
                        $bbjasaorang["dk"] = "2"; // 1=Debet , 2 = Kredit
                        $bbjasaorang["nominal"] = $nominalhpp;
                        $bbjasaorang["uraian"] = $ket;
                        insertBukuBesar($bbjasaorang);

                        $bbhpp = $forbb;
                        $bbhpp["idakun"] = getAkunBB("hpproom");
                        $bbhpp["dk"] = "1"; // 1=Debet , 2 = Kredit
                        $bbhpp["nominal"] = $nominalhpp;
                        $bbhpp["uraian"] = $ket;
                        insertBukuBesar($bbhpp);
                    } else {
                        $idpendapatanjasa = getAkunBB("pendapatanjasa"); //pendapatanjasa
                        $bbjasaorang = $forbb;
                        $bbjasaorang["idakun"] = $idpendapatanjasa;
                        $bbjasaorang["dk"] = "2"; // 1=Debet , 2 = Kredit
                        $bbjasaorang["nominal"] = $totaljual;
                        $bbjasaorang["uraian"] = $ket;
                        insertBukuBesar($bbjasaorang);
                        // TODO PERSEDIAAN BARANG - HPP

                        // $bbhpp = $forbb;
                        // $bbhpp["idakun"] = getAkunBB("hpproom");
                        // $bbhpp["dk"] = "1"; // 1=Debet , 2 = Kredit
                        // $bbhpp["nominal"] = $nominalhpp;
                        // $bbhpp["uraian"] = $ket;
                        // insertBukuBesar($bbhpp);
                    }





                    $log_jasa["idjasa"] = $idbarang;
                    $log_jasa["iddetail"] = $iddetail;
                    $log_jasa["ytpaket"] = $ytpaket;
                    $log_jasa["namapaket"] = $namapaket;
                    $log_jasa["nobukti"] = $databukti["nobukti"];
                    $log_jasa["tgl"] = $databukti["tglinvoice"];
                    $log_jasa["qty"] = $qty;
                    $log_jasa["hpp"] = $nominalhpp;
                    $log_jasa["total"] = $tothppnya;
                    $log_jasa["hjual"] = $hjual;
                    $log_jasa["totaljual"] = $totaljual;
                    $log_jasa["iddivisi"] = $databukti["iddivisi"];
                    $log_jasa["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
                    $log_jasa["useri"] = $databukti["useri"];
                    $log_jasa["temp_id"] = $databukti["temp_id"];
                    $log_jasa["controller"] = "Penjualanbarangjasa";
                    $log_jasa["scope"] = "hq";
                    $log_jasa["dk"] = "1";
                    $log_jasa["ket"] = $ket;

                    $CI->db->insert("log_jasa", $log_jasa);
                    $bulan = $databukti["bulan"];
                    $tahun = $databukti["tahun"];
                    updateJasaBulanan($idbarang, $iddivisi, $bulan, $tahun);
                }
                // TODO LOG PAKET
                // hpp room -> Tidak Ada
                $detpaket = $CI->db->query("select idpaket,ifnull(sum(total),0) as jml from $tabeldetail where temp_id=$temp_id and
                        isdeleted=0 and ytpaket='Y' group by idpaket")->result_array();
                foreach ($detpaket as $dj) {
                    $idpaket = $dj["idpaket"];
                    $dz = PaketShowOne($idpaket);
                    $namapaket = $dz["nama"];
                    $ket = "Penjualan Paket $namapaket ke $pelanggan ";
                    $hargapaket = $dj["jml"];

                    $log_paket["idpaket"] = $idpaket;
                    $log_paket["nobukti"] = $databukti["nobukti"];
                    $log_paket["tgl"] = $databukti["tglinvoice"];
                    $log_paket["dk"] = "1";
                    $log_paket["qty"] = 1;
                    $log_paket["total"] = $hargapaket;
                    $log_paket["iddivisi"] = $databukti["iddivisi"];
                    $log_paket["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
                    $log_paket["useri"] = $databukti["useri"];
                    $log_paket["temp_id"] = $databukti["temp_id"];
                    $log_paket["controller"] = "Penjualanbarangjasa";
                    $log_paket["scope"] = "hq";
                    $log_paket["ket"] = $ket;

                    $CI->db->insert("log_paket", $log_paket);

                    $bulan = $databukti["bulan"];
                    $tahun = $databukti["tahun"];
                    updatePaketBulanan($idpaket, $iddivisi, $bulan, $tahun);
                }
            }

            $logpelanggan["idpelanggan"] = $databukti["idpelanggan"];
            $logpelanggan["buktijual"] = $databukti["nobukti"];
            $logpelanggan["buktibayar"] = "";
            $logpelanggan["tgl"] = $databukti["tglinvoice"];
            $logpelanggan["iddivisi"] = $databukti["iddivisi"];
            $logpelanggan["total"] = $total;
            $logpelanggan["pajak"] = $pajak;
            $logpelanggan["grandtotal"] = $grandakhir;
            $logpelanggan["jenis"] = $bayar; //TUNAI,KREDIT,BAYAR
            $logpelanggan["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
            $logpelanggan["useri"] = $CI->session->userdata("username");
            $logpelanggan["temp_id"] = $databukti["temp_id"];
            $logpelanggan["controller"] = "Penjualanbarangjasa";
            $logpelanggan["scope"] = "hq";
            $logpelanggan["sdhbayar"] = $sdhbayar;
            $logpelanggan["blmbayar"] = $blmbayar;

            //echo logTime("insertLogPelanggan");
            insertLogPelanggan($logpelanggan);
            //echo logTime("insertLogPelanggan-end");

            $up = array("status" => $status, "ytsetor" => "O", "timeposting" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeposting"]);
            //,"sdhbayarjasaorang"=>"O","sdhbayarbon"=>"O","sdhbayarspv"=>"O","sdhbayarkantor"=>"O"

            if ($mode == "new") {
                $CI->db->where("temp_id", $temp_id);
                $CI->db->update("$tabel", $up);

                $CI->db->query("update $tabeldetail set sdhbayarbon='O' where jenisitem='kitchen' and temp_id='$temp_id' and isdeleted=0");
                $CI->db->query("update $tabeldetail set sdhbayarjasaorang='O',sdhbayarspv='O',sdhbayarkantor='O' where jenisitem='lc'
                                and temp_id='$temp_id' and isdeleted=0");

                //hitung hpp_produksi dan hpp_nonproduksi 
                $hpp = $CI->db->query("select 
                                       ifnull(sum(if(ytproduksi='Y',tothpp,0)),0) as tothppproduksi,
                                       ifnull(sum(if(ytproduksi='T',tothpp,0)),0) as tothppnonproduksi
                                       from $tabeldetail where temp_id=$temp_id and isdeleted=0
                                       ");
                if($hpp->num_rows()==0){
                    $tothppproduksi = 0;
                    $tothppnonproduksi = 0;
                }else{
                    $dt_hpp = $hpp->row_array();
                    $tothppproduksi = $dt_hpp["tothppproduksi"];
                    $tothppnonproduksi = $dt_hpp["tothppnonproduksi"];
                }

                $ytsetor = "O";

                $dy["tothppproduksi"] = $tothppproduksi;
                $dy["tothppnonproduksi"] = $tothppnonproduksi;
                $dy["ytsetor"] = $ytsetor;

                $CI->db->where("temp_id",$temp_id);
                $CI->db->update("$tabel",$dy);
            }


            $Pesan = "Berhasil";
            $Sukses = "Y";

            // $log_input = array("penjualan",$temp_id,$status,$databukti["nobukti"],$databukti["modified"],NULL,NULL,0,'Y');
            //echo logTime("save_log_input");
            $log_input = array(
                "transaksi" => "penjualan",
                "temp_id" => $temp_id,
                "status" => $status,
                "nobukti" => $databukti["nobukti"],
                "modified" => $databukti["modified"],
                "timeretur" => NULL,
                "nobuktiretur" => NULL,
                "temp_idbeli" => 0,
                "sdheksekusi" => 'Y',
                "bulan" => $databukti["bulan"],
                "tahun" => $databukti["tahun"],
                "waktu_eksekusi" => date("Y-m-d H:i:s")
            );

            //save_log_input($log_input);


            //echo logTime("save_log_input-end");

        }
        // TODO Log Pelanggan

    }

    if ($Sukses == "T") {
    }

    $hasil = array("Pesan" => $Pesan, "Sukses" => $Sukses);
    return $hasil;
}
function postingReturBeli($temp_id, $mode)
{
    $CI = &get_instance();
    $tabel = "t_returpembelian";
    $Sukses = "Y";


    //bayar sudah bayar 
    $databukti = $CI->db->query("select *,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan from $tabel where temp_id=$temp_id")->row_array();
    $status = $databukti["status"];
    if ($status == "R" && $mode == "new") {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }

    $nobuktiretur = $databukti["nobukti"];
    $temp_idbeli = $databukti["temp_idbeli"];
    $databuktibeli = $CI->db->query("select *,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan from t_pembelian where temp_id=$temp_idbeli")->row_array();
    $nobuktibeli  = $databuktibeli["nobukti"];
    //cek sdh ada detail belum.

    //update t_pembelian set nobuktiretur 
    if ($mode == "new") {
        $CI->db->query("update t_pembelian set nobuktiretur='$nobuktiretur',status='R' where temp_id=$temp_idbeli");
    }


    //Start Proses Retur !!., ingatlah Dibalik Gesss

    $ytpajak_r = $databuktibeli["ytpajak"];
    $total_r   = 0;
    $pajak_r   = 0;
    $su_r      = $CI->db->query("select ifnull(sum(total),0) as total from t_pembeliandet where temp_id=$temp_idbeli and isdeleted=0");

    if ($su_r->num_rows() > 0) {
        $suk_r   = $su_r->row_array();
        $total_r = $suk_r["total"];
    }

    if ($ytpajak_r == "Y") {
        $pajak_r = (10 / 100) * $total_r;
    }

    $idbayar_r = $databuktibeli["idbayar"]; //$CI->input->post("idbayar");
    $bayar_r   = cekBayar($idbayar_r);
    $grandtotal_r = $databuktibeli["grandtotal"];

    if ($bayar_r == "TUNAI") {
        $sdhbayar_r = $grandtotal_r;
        $blmbayar_r = 0;
    } else {
        $sdhbayar_r = 0;
        $blmbayar_r = $grandtotal_r;
    }
    //         $new_r["sdhbayar"] = $sdhbayar_r;
    //         $new_r["blmbayar"] = $blmbayar_r;

    // $CI->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
    // $CI->db->update("$tabel",$new_r);

    $ytpajak_r = $databuktibeli["ytpajak"];
    $total_r   = $databuktibeli["total"];
    $pajak_r   = $databuktibeli["pajak"];


    $idsuplier_r = $databuktibeli["idsuplier"];
    $dtsuplier_r = getInfoSuplier($idsuplier_r);
    $suplier_r   = $dtsuplier_r["kode"] . " - " . $dtsuplier_r["nama"];

    $forbb_r["tglposting"]   = ($mode == "new") ? date("Y-m-d") : $databukti["tglinvoice"];
    $forbb_r["nobukti"]      = $nobuktiretur . "-R";
    $forbb_r["iddivisi"]     = $databuktibeli["iddivisi"];
    $forbb_r["user"]         = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
    $forbb_r["isdeleted"]    = 0;
    $forbb_r["bulan"]        = $databukti["bulan"];
    $forbb_r["tahun"]        = $databukti["tahun"];
    $forbb_r["created"]      = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
    $temp_idforretur         = cek_id();
    $forbb_r["temp_id"]      = $temp_idforretur; //$databuktibeli["temp_id"]; //pakai temp_id saat pembelian? pengaruh tidak?
    $forbb_r["temp_idbeli"]  = $temp_idbeli; //$databuktibeli["temp_id"]; //pakai temp_id saat pembelian? pengaruh tidak?
    $forbb_r["controller"]   = "Pembelian";
    $forbb_r["scope"]        = "hq";
    $forbb_r["mode"]         = $mode;
    $forbb_r["jenis"]         = "returbeli";

    // Masuk buku Besar
    if ($ytpajak_r == "Y") {
        //1.insert bb pajak
        $bbpajak_r = $forbb_r;
        $bbpajak_r["idakun"]   = getAkunBB("pajakppn");
        $bbpajak_r["dk"]       = "2"; // 1=Debet , 2 = Kredit
        $bbpajak_r["nominal"]  = $pajak_r;
        $bbpajak_r["uraian"]   = "Retur $nobuktibeli - PPN Masukan Pembelian ke Suplier " . $suplier_r;
        insertBukuBesar($bbpajak_r);
    }


    if ($bayar_r == "TUNAI") {
        //3. kas
        $bbtunai_r = $forbb_r;
        $bbtunai_r["idakun"]   = ($databukti["idakunbayar"] == "") ? getAkunBB("kas")   : $databukti["idakunbayar"]; //getAkunBB("kas");
        $bbtunai_r["dk"]       = "1"; // 1=Debet , 2 = Kredit
        $bbtunai_r["nominal"]  = $grandtotal_r;
        $bbtunai_r["uraian"]   = "Retur $nobuktibeli - Pembelian ke Suplier " . $suplier_r;
        insertBukuBesar($bbtunai_r);
        // $status = "C";

    } else {
        //4. hutang dagang
        $bbkredit_r = $forbb_r;
        $bbkredit_r["idakun"]   = getAkunBB("hutDagang");
        $bbkredit_r["dk"]       = "1"; // 1=Debet , 2 = Kredit
        $bbkredit_r["nominal"]  = $grandtotal_r;
        $bbkredit_r["uraian"]   = "Retur $nobuktibeli - Pembelian ke Suplier " . $suplier_r;
        insertBukuBesar($bbkredit_r);
        //  $status = "I";
    }

    // 4. masuk akun persediaan barang
    $detPembelian = $CI->db->query("select * from t_pembeliandet where temp_id=$temp_idbeli and isdeleted=0")->result_array();

    //    if($temp_idbeli==4017){
    //        echo $CI->db->last_query();
    //    }

    foreach ($detPembelian as $dP) {
        $idbarang = $dP["idbarang"];
        $dz = barangShowOne($idbarang);
        $namabarang = $dz["justbarang"];
        $total = $dP["total"];


        $bbstok_r = $forbb_r;
        $bbstok_r["idakun"]   = getAkunBB("persBarang");
        $bbstok_r["dk"]       = "2"; // 1=Debet , 2 = Kredit
        $bbstok_r["nominal"]  = $total;
        $bbstok_r["jenis"]    = "returbeli";
        $bbstok_r["idbarang"] = $idbarang;
        $bbstok_r["uraian"]   = "Retur $nobuktibeli $namabarang - Pembelian ke Suplier " . $suplier_r;
        insertBukuBesar($bbstok_r);

        // cekBalanceStokFisikAndBB($idbarang,$databukti["bulan"],$databukti["tahun"],$forbb_r,"returbeli");
        //     if($temp_idbeli==4017){
        //        echo $CI->db->last_query();
        //    }
    }

    //cek jika kredit, sdh ada pembayaran hutangnya belum? 



    // Masuk Log Suplier --> nobuktibeli, nobukti bayar, nominal , cash/kredi

    $logsuplier_r["idsuplier"]     = $databuktibeli["idsuplier"];
    $logsuplier_r["buktibeli"]     = "";
    $logsuplier_r["buktibayar"]    = "";
    $logsuplier_r["buktiretur"]    = $nobuktiretur . "-R";
    $logsuplier_r["tgl"]           = $databukti["tglinvoice"]; //pakai tanggal bukti retur
    $logsuplier_r["iddivisi"]      = $databuktibeli["iddivisi"];
    $logsuplier_r["total"]         = $total_r;
    $logsuplier_r["pajak"]         = $pajak_r;
    $logsuplier_r["grandtotal"]    = $grandtotal_r;
    $logsuplier_r["jenis"]         = "RETUR"; //TUNAI,KREDIT,BAYAR
    $logsuplier_r["created"]       = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
    $logsuplier_r["useri"]         = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
    $logsuplier_r["temp_id"]       = $temp_idforretur; //ini pakai temp_idnya retur
    $logsuplier_r["temp_idbeli"]       = $temp_idbeli; //ini pakai temp_idnya retur
    $logsuplier_r["controller"]    = "Pembelian";
    $logsuplier_r["scope"]         = "hq";
    $logsuplier_r["sdhbayar"]      = $sdhbayar_r;
    $logsuplier_r["blmbayar"]      = $blmbayar_r;

    insertLogSuplier($logsuplier_r);

    $data_r = [
        "content" => $CI->db->query("select id,
                    idbarang,qty,harga,idsatuan,temp_id,'' as ytpaket,'' as idpaket,'' as hpp,temp_id,total,0 as tothpp  from t_pembeliandet where temp_id= $temp_idbeli and isdeleted=0")->result_array(),
        "iddivisi" => $databuktibeli["iddivisi"],
        "buktiorder" => "",
        "buktiterima" => "",
        "buktibeli" => "",
        "buktijual" => "",
        "buktireturbeli" => $nobuktiretur . "-R",
        "buktiopname" => "",
        "jenis" => "returbeli", //'order','retur','stokopname','terima','beli','jual'
        "idsuplier" => $databukti["idsuplier"],
        "dk" => "K", // O -> Order, D = Masuk , K = Keluar
        "tgl" =>  $databukti["tglinvoice"],
        "time" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
        "user" => ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"],
        "scope" => "hq",
        "temp_id" => $temp_idforretur,
        "temp_idbeli" => $temp_idbeli,
        "controller" => "Pembelian",
        "ket" => "Retur Beli Stok dari $suplier_r"
    ];

    $bulan_r = ($mode == "new") ? date("m") : $databukti["bulan"];
    $tahun_r = ($mode == "new") ? date("Y") : $databukti["tahun"];
    sendToLogStok($data_r, $bulan_r, $tahun_r, "t_pembeliandet");

    // $log_input = array("returbeli",$temp_idforretur,"C",$nobuktiretur."-R",$databukti["modified"],$nobuktiretur,$temp_idbeli,0,'Y');
    $log_input = array(
        "transaksi" => "returbeli",
        "temp_id" => $temp_id,
        "status" => "C",
        "nobukti" => $nobuktiretur . "-R",
        "modified" => $databukti["modified"],
        "timeretur" => date("Y-m-d H:i:s"),
        "nobuktiretur" => $nobuktiretur,
        "temp_idbeli" => $temp_idbeli,
        "sdheksekusi" => 'Y',
        "bulan" => $databukti["bulan"],
        "tahun" => $databukti["tahun"],
        "waktu_eksekusi" => date("Y-m-d H:i:s")
    );
    //save_log_input($log_input);


    //End Proses Retur!!

    //start proses posting
    //duplikasi ke t_pembelian dan t_pembeliandet -> Sama PErsis

    //sebleum duplikasi -> cek ada detailnya tidak diretur, jika tidak ada langsung aja postingkan

    //select * from t_returpembeliandet where temp_id=$temp_id and isdeleted=0
    $adadetail = $CI->db->query("select * from t_returpembeliandet where temp_id=$temp_id and isdeleted=0")->num_rows();
    //  echo $CI->db->last_query();
    //  echo "jumlahdetail ".$adadetail;
    if ($adadetail == 0) {

        //  echo "masuk sini saja";
        $CI->db->query("update t_returpembelian set status='C' where temp_id=$temp_id");
        $Pesan = "BerhasilPosting";
        $status = "C";
        $temp_idresult = $temp_idbeli;
        $ytretur = "YPembelianSelf"; //artinya tanpa edit
        $grandtotal = 0;
    } else {
        if ($mode == "new") {
            $temp_idnewrevisi = cek_id();
            $temp_idresult = $temp_idnewrevisi;
            $ytretur = "YPembelian"; //artinya tanpa edit
            $datanewrevisi = $CI->db->query("select *,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan from t_returpembelian where temp_id=$temp_id")->row_array();

            unset($datanewrevisi["nobuktibeli"]);
            unset($datanewrevisi["temp_id"]);
            unset($datanewrevisi["temp_idbeli"]);
            $datanewrevisi["temp_id"] = $temp_idnewrevisi;
            $CI->db->insert("t_pembelian", $datanewrevisi);

            $detailnewrevisi = $CI->db->query("select * from t_returpembeliandet where temp_id=$temp_id and isdeleted=0")->result_array();

            foreach ($detailnewrevisi as $de) {
                unset($de["temp_id"]);
                $de["temp_id"] = $temp_idnewrevisi;
                $CI->db->insert("t_pembeliandet", $de);
            }

            $databuktinew = $CI->db->query("select *,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan from t_pembelian where temp_id=$temp_idnewrevisi")->row_array();
            $ytpajak = $databuktinew["ytpajak"]; // (isset($_POST["ytpajak"])) ? "Y" : "T";
            $total = 0;
            $pajak = 0;
            $su      = $CI->db->query("select ifnull(sum(total),0) as total from t_pembeliandet where temp_id=$temp_idnewrevisi and isdeleted=0");
            if ($su->num_rows() > 0) {
                $suk   = $su->row_array();
                $total = $suk["total"];
            }

            if ($ytpajak == "Y") {
                $pajak = (10 / 100) * $total;
            }

            $grandtotal        = $total + $pajak;
            $new["pajak"]      = $pajak;
            $new["total"]      = $total;
            $new["grandtotal"] = $grandtotal;
            $new["ytpajak"]    = $ytpajak;

            $idbayar = $databuktinew["idbayar"]; //$CI->input->post("idbayar");
            $bayar   = cekBayar($idbayar);

            if ($bayar == "TUNAI") {
                $sdhbayar = $grandtotal;
                $blmbayar = 0;
            } else {
                $sdhbayar = 0;
                $blmbayar = $grandtotal;
            }
            $new["sdhbayar"] = $sdhbayar;
            $new["blmbayar"] = $blmbayar;

            $CI->db->where(array("temp_id" => $temp_idnewrevisi, "isdeleted" => "0"));
            $CI->db->update("t_pembelian", $new);

            $ky = $CI->db->query("select * from t_pembeliandet where temp_id=$temp_idnewrevisi and isdeleted=0 ");

            if ($ky->num_rows() == 0) {
                $Sukses = "T";
                $Pesan = "Gagal Posting, Belum ada Detail";
            } else {
                // Cek Bayar = "Tunai/Kredit"

                $ytpajak = $databuktinew["ytpajak"];
                $total   = $databuktinew["total"];
                $pajak   = $databuktinew["pajak"];
                $grandtotal = $databuktinew["grandtotal"];

                $idsuplier = $databuktinew["idsuplier"];
                $dtsuplier = getInfoSuplier($idsuplier);
                $suplier = $dtsuplier["kode"] . " - " . $dtsuplier["nama"];

                $forbb["tglposting"] = ($mode == "new") ? date("Y-m-d") : $databukti["modified"];
                $forbb["nobukti"] = $databuktinew["nobukti"];
                $forbb["iddivisi"] = $databuktinew["iddivisi"];
                $forbb["bulan"]      = $databuktinew["bulan"];
                $forbb["tahun"]      = $databuktinew["tahun"];
                $forbb["user"]     = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
                $forbb["isdeleted"] = 0;
                $forbb["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["created"];
                $forbb["temp_id"] = $databuktinew["temp_id"];
                $forbb["temp_idbeli"] = $temp_idbeli;
                $forbb["controller"] = "Pembelian";
                $forbb["scope"]      = "hq";
                $forbb["mode"]      = $mode; // date("Y-m-d");
                $forbb["jenis"]      = "beli"; // date("Y-m-d");

                // Masuk buku Besar
                if ($ytpajak == "Y") {
                    //1.insert bb pajak
                    $bbpajak = $forbb;
                    $bbpajak["idakun"]   = getAkunBB("pajakppn");
                    $bbpajak["dk"]       = "1"; // 1=Debet , 2 = Kredit
                    $bbpajak["nominal"]  = $pajak;
                    $bbpajak["uraian"]   = "PPN Masukan Pembelian ke Suplier " . $suplier;
                    insertBukuBesar($bbpajak);
                }


                if ($bayar == "TUNAI") {
                    //3. kas
                    $bbtunai = $forbb;
                    $bbtunai["idakun"]   = ($databukti["idakunbayar"] == "") ? getAkunBB("kas")   : $databukti["idakunbayar"]; //getAkunBB("kas");
                    $bbtunai["dk"]       = "2"; // 1=Debet , 2 = Kredit
                    $bbtunai["nominal"]  = $grandtotal;
                    $bbtunai["uraian"]   = "Pembelian ke Suplier " . $suplier;
                    insertBukuBesar($bbtunai);
                    $status = "C";
                } else {
                    //4. hutang dagang
                    $bbkredit = $forbb;
                    $bbkredit["idakun"]   = getAkunBB("hutDagang");
                    $bbkredit["dk"]       = "2"; // 1=Debet , 2 = Kredit
                    $bbkredit["nominal"]  = $grandtotal;
                    $bbkredit["uraian"]   = "Pembelian ke Suplier " . $suplier;
                    insertBukuBesar($bbkredit);
                    $status = "I";
                }

                // 4. masuk akun persediaan barang
                $bbstok = $forbb;
                $bbstok["idakun"]   = getAkunBB("persBarang");
                $bbstok["dk"]       = "1"; // 1=Debet , 2 = Kredit
                $bbstok["nominal"]  = $grandtotal;
                $bbstok["uraian"]   = "Pembelian ke Suplier " . $suplier;
                insertBukuBesar($bbstok);

                // Masuk Log Suplier --> nobuktibeli, nobukti bayar, nominal , cash/kredi

                $logsuplier["idsuplier"]     = $databuktinew["idsuplier"];
                $logsuplier["buktibeli"]     = $databuktinew["nobukti"];
                $logsuplier["buktibayar"]    = "";
                $logsuplier["tgl"]           = $databuktinew["tglinvoice"];
                $logsuplier["iddivisi"]      = $databuktinew["iddivisi"];
                $logsuplier["total"]         = $total;
                $logsuplier["pajak"]         = $pajak;
                $logsuplier["grandtotal"]    = $grandtotal;
                $logsuplier["jenis"]         = $bayar; //TUNAI,KREDIT,BAYAR
                $logsuplier["created"]       = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
                $logsuplier["useri"]         = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
                $logsuplier["temp_id"]       = $databuktinew["temp_id"];
                $logsuplier["controller"]    = "Pembelian";
                $logsuplier["scope"]         = "hq"; //$master["scope"];
                $logsuplier["sdhbayar"]      = $sdhbayar;
                $logsuplier["blmbayar"]      = $blmbayar;

                insertLogSuplier($logsuplier);

                $data = [
                    "content" => $CI->db->query("select id,
                            idbarang,qty,harga,idsatuan,temp_id,'' as ytpaket,'' as idpaket,'' as hpp,temp_id,total,0 as tothpp
                            from t_pembeliandet where temp_id= $temp_idnewrevisi and isdeleted=0")->result_array(),
                    "iddivisi" => $databuktinew["iddivisi"],
                    "buktiorder" => "",
                    "buktiterima" => "",
                    "buktibeli" => $databuktinew["nobukti"],
                    "buktijual" => "",
                    "buktireturbeli" => "",
                    "buktiopname" => "",
                    "jenis"       => "beli", //'order','retur','stokopname','terima','beli','jual'
                    "idsuplier"  => $databukti["idsuplier"], //$CI->input->post("idsuplier"),
                    "dk"         => "D", // O -> Order, D = Masuk , K = Keluar
                    "tgl"        => ($mode == "new") ? tglIndoToSQL($CI->input->post("tglinvoice"), "/") : $databukti["tglinvoice"],
                    "time"       => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
                    "user"       => ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"],
                    "scope"      => "hq",
                    "temp_id"    => $databuktinew["temp_id"],
                    "controller" => "Pembelian",
                    "ket" => "Pembelian dari Suplier $suplier"
                ];
                $bulan = ($mode == "new") ? date("m") : $databukti["bulan"];
                $tahun = ($mode == "new") ? date("Y") : $databukti["tahun"];
                sendToLogStok($data, $bulan, $tahun, "t_pembeliandet");

                $CI->db->query("update t_pembelian set status='$status',grandtotal=$grandtotal,total=$total,pajak=$pajak where temp_id=$temp_idnewrevisi");
                //udpate retur
                $CI->db->query("update t_returpembelian set status='C' where temp_id=$temp_id");
                $status = $status;
                $Pesan = "BerhasilPosting";
                $Sukses = "Y";

                // $log_input = array("beli",$temp_idnewrevisi,$status,$databuktinew["nobukti"],$databuktinew["modified"],"","",0,'Y');

                $log_input = array(
                    "transaksi" => "pembelian",
                    "temp_id" => $temp_idnewrevisi,
                    "status" => $status,
                    "nobukti" => $databuktinew["nobukti"],
                    "modified" => $databuktinew["modified"],
                    "timeretur" => NULL,
                    "nobuktiretur" => NULL,
                    "temp_idbeli" => 0,
                    "sdheksekusi" => 'Y',
                    "bulan" => $databuktinew["bulan"],
                    "tahun" => $databuktinew["tahun"],
                    "waktu_eksekusi" => date("Y-m-d H:i:s")
                );

                //save_log_input($log_input);
            }
        } else {
            $temp_idresult = "";
            $ytretur = "";
            $status = "";
            $grandtotal = "";
            $Pesan = "Bukan Mode New - Ok";
            $Sukses = "Y";
        }


        //saat retur beli -> Cek apakah sdh dibayar hutang. 


    }

    // cek stok fisik dan stok bukubesar 
    // 

    $hasil = array("temp_idresult" => $temp_idresult, "Pesan" => $Pesan, "ytretur" => $ytretur, "status" => $status, "grandtotal" => $grandtotal, "Sukses" => $Sukses);
    return $hasil;
}

function cekBalanceStokFisikAndBB($idbarang, $bulan, $tahun, $forbb, $jenis)
{ //jenis = jual atau returbeli
    $CI = &get_instance();
    //jika stok 0 maka bukubesar -> di nolkan 
    $jmlstok = $CI->db->query("select * from stok_bulanan where idbarang='$idbarang' and bulan='$bulan' and tahun='$tahun'")->row_array();
    $s_akhir = $jmlstok["s_akhir"];
    if ($s_akhir == "0.00") {
        $akunpers = getAkunBB("persBarang");
        $bb  = $CI->db->query("select sum(if(dk=1,nominal,0)) - sum(if(dk=2,nominal,0)) as nilaistok from det_bukubesar where idbarang='$idbarang'
                                  and idakun='$akunpers'")->row_array();
        $nominalbb = $bb["nilaistok"];
        $lanjut = "T";
        if (floatval($nominalbb) > 0) {
            $dkstok = "2";
            $dkhpp = "1";
            $lanjut = "Y";
        } elseif (floatval($nominalbb) < 0) {
            $dkstok = 1;
            $dkhpp = 2;
            $nominalbb = $nominalbb * -1;
            $lanjut = "Y";
        }

        if ($lanjut == "Y") {
            $dz = barangShowOne($idbarang);
            $namabarang = $dz["justbarang"];
            $ket = "Penyesuaian Stok Nol $namabarang ";

            $bbstok = $forbb;
            $bbstok["idakun"] = getAkunBB("persBarang");
            $bbstok["dk"] = $dkstok; // Saat Posting 2-> Diubah ke 1
            $bbstok["nominal"] = $nominalbb;
            $bbstok["uraian"] = $ket;
            $bbstok["idbarang"] = $idbarang;
            $bbstok["hpp"] = 0;
            $bbstok["harga"] = 0;
            $bbstok["jenis"] = "$jenis";

            insertBukuBesar($bbstok);
            // TODO PERSEDIAAN BARANG - HPP

            if ($jenis == "returjual") {
                $bbhpp             = $forbb;
                $idakunhpp         = getAkunBB("hpppenjualan");
                // echo $idakunhpp." - ";
                $bbhpp["idakun"]   = $idakunhpp; // getAkunBB("hpppenjualan");
                $bbhpp["dk"]       = $dkhpp; // Saat Posting 1-> Diubah ke 2
                $bbhpp["nominal"]  = $nominalbb;
                $bbhpp["uraian"]   = $ket;
                $bbhpp["idbarang"] = $idbarang;
                $bbhpp["hpp"] = 0;
                $bbhpp["harga"] = 0;
                $bbhpp["jenis"] = "$jenis";

                insertBukuBesar($bbhpp);
            }
        }





        //cek nominal di buku besar



    }
    /*
    $fis = $this->db->query("select grandtotal from stok_bulanan where idbarang='$idbarang' and bulan=$bulan and tahun=$tahun")->row_array();
        $stokfisik = convMoneyCustom($fis["grandtotal"],2);

        $bb  = $this->db->query("select sum(if(dk=1,nominal,0)) - sum(if(dk=2,nominal,0)) as nilaistok from det_bukubesar where idbarang='$idbarang'
                                  and idakun='$akunpers'")->row_array();

        $stokbb = convMoneyCustom($bb["nilaistok"],2);

    */
}

function reloadDetailPembelian($temp_id)
{
    $CI = &get_instance();
    $tabel = "t_pembeliandet";
    $tabelmaster = "t_pembelian";

    $c1 = $CI->db->query("select ytpajak,ifnull(potonganpembelian,0) as pot from $tabelmaster where temp_id=$temp_id");
    $cp = $c1->num_rows();
    if ($cp == 0) {
        $ytpajak = "T";
        $potongan = 0;
    } else {
        $kj = $c1->row_array();
        $ytpajak = $kj["ytpajak"];
        $potongan = $kj["pot"];
    }

    //buat perulanangan perkalian lagi 
    $CI->db->query("update $tabel set total = qty * harga where temp_id=$temp_id and isdeleted=0");


    $su      = $CI->db->query("select ifnull(sum(total),0) as total from $tabel where temp_id=$temp_id and isdeleted=0");
    if ($su->num_rows() > 0) {
        $suk   = $su->row_array();
        $total = $suk["total"];
    }

    //total               -> jadi persediaan 
    //potongan            -> pendapatan 
    //totalbayarsblmpajak -> total-potongan 
    //pajak               = 10* totalbayarsebelumpajak 
    //totalsetelahpajak   = totalbayarsebelumpajak + pajak 

    //urutannya = total, potongan, grandtotal, pajak, grandakhir

    $new["total"] = $total;
    $new["potonganpembelian"] = $potongan;
    $grandtotal = $total - $potongan;

    if ($ytpajak == "Y") {
        $pajak = (10 / 100) * $grandtotal;
    } else {
        $pajak = 0;
    }

    $new["grandtotal"] = $grandtotal;
    $new["pajak"]      = $pajak;
    $grandakhir  = $grandtotal + $pajak;
    $new["grandakhir"] = $grandakhir;
    $terbilang         = terbilang($grandakhir);

    $dmaster           = $c1->row_array();
    $potongan          = $dmaster["pot"];
    $grandakhir        = $grandtotal  - $potongan;
    $new["grandakhir"] = $grandakhir;

    ///batas

    $CI->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
    $CI->db->update("$tabelmaster", $new);
}

function postingJualKonsumen($temp_id, $mode)
{
    $CI = &get_instance();
    //update produksi
    //log kolam per masing2 detail 


    $tabel        = "t_jualkonsumen";
    $tabeldetail  = "t_jualkonsumendet";
    $ketbukubesar = "Kirim Konsumen";
    $controller   = "Jualkonsumen";
    //CEK STATUS SUDAH BUKAN O -> JIKA BELUM -> LANJUT, JIKA SUDAH -> WARNING 
    $Sukses = "Y";
    $databukti = $CI->db->query("select a.*,YEAR(a.modified) as tahun,MONTH(a.modified) as bulan,date(a.modified) as tanggal,
                                 c.nobukti as nobuktiproduksi,
                                 e.nama as pekerja, d.nama as kelompokkolam,c.idkategoribarang,f.kategori as namaikan

                                 from $tabel a 
                                 left join t_produksi c on a.temp_idproduksi=c.temp_id
                                 left join m_kelompokkolam d on c.idkelompokkolam=d.id
                                 left join m_pekerja e on c.idpegawai = e.id 
                                 left join m_kategoribarang f on c.idkategoribarang=f.id
                                 
                                 where a.temp_id=$temp_id")->row_array();
    $status = $databukti["status"];


    if (($status == "C" || $status == "I") && $mode == "new") {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }


    $iddivisi = $databukti["iddivisi"];

    $nobuktiproduksi = $databukti["nobuktiproduksi"];
    $pekerja         = $databukti["pekerja"];
    $kelompokkolam   = $databukti["kelompokkolam"];
    $temp_idproduksi = $databukti["temp_idproduksi"];

    $idpelangganjual  = $databukti["idpelangganjual"];
    $dtpelanggan  = getInfoPelanggan($idpelangganjual);
    $pelanggan    = $dtpelanggan["kode"] . " - " . $dtpelanggan["namalengkap"];
    $idbayar      = $databukti["idbayar"]; //$CI->input->post("idbayar");
    $bayar        = cekBayar($idbayar);


    if ($mode == "new") {
        if ($Sukses == "Y") { // cek sdh ada detail belum
            $ky2 = $CI->db->query("select * from $tabel where temp_id=$temp_id and isdeleted=0 ")->row_array();
            $statusnow = $ky2["status"];
            if ($statusnow != "O") {
                $Sukses = "T";
                $Pesan = "Gagal Posting, Penjualan sudah diposting";
            }
        }
    }

    if ($mode == "new") {
        //cek apakah sdh di isi qty terima dan harga jual 
        $detx = $CI->db->query("select ifnull(totalhargapanen,0) as totalhargapanen,ifnull(totalhargajual,0) as totalhargajual from $tabeldetail 
                                   where isdeleted=0 and temp_id=$temp_id")->result_array();
        foreach ($detx as $dtx) {
            $Xtotalhargapanen = $dtx["totalhargapanen"];
            $Xhtotalhargajual = $dtx["totalhargajual"];

            if ($Xtotalhargapanen == 0) {
                $Sukses = "T";
                $Pesan  = "Cek Total Harga Kirim masih ada yang Nol/Kosong";
                break;
            }
            if ($Xhtotalhargajual == 0) {
                $Sukses = "T";
                $Pesan  = "Cek Total Harga Jual masih ada yang Nol/Kosong";
                break;
            }
        }
    }

    if ($mode == "new") {
        if ($Sukses == "Y") {
            $queryX = "SELECT a.*, concat(b.kode, ' # ', b.nama) as namabarang, ifnull(e.harga, '0') as hargabeli, c.satuan, h.status, d.nama as kolam
            FROM $tabeldetail a
            LEFT JOIN m_barang b ON a.idbarang=b.id
            LEFT JOIN t_jualkonsumen h ON a.temp_id=h.temp_id
            LEFT JOIN m_satuanbarang c ON b.idsatuan=c.id
            LEFT JOIN m_kolam d ON a.idkolam=d.id
            LEFT JOIN (select a.*,concat(b.kode,' - ',b.nama) as namanya from
                                      hargabelibarang a
                                      left join m_suplier b on a.idsuplier=b.id
                                      where a.ypakai='Y' ) 
                                      e ON e.idbarang=a.idbarang
            WHERE a.temp_id = '$temp_id'
            and a.hargajual < a.hargapanen
            AND a.isdeleted = '0'";
            $cekZ = $CI->db->query($queryX);
            if ($cekZ->num_rows() > 0) {
                $cekZ2 = $cekZ->row_array();
                $namabarangX = $cekZ2["namabarang"];
                $Sukses = "T";
                $Pesan  = "Cek Harga Jual $namabarangX lebih kecil dari Harga Kirim";
            }
        }
    }


    if ($Sukses == "Y") {
        // TODO Update Detail
        $CI->db->query("update $tabeldetail set status='C' where temp_id=$temp_id and isdeleted=0");

        //TODO default variable

        $ytpajak        = $databukti["ytpajak"];

        $total          = $databukti["total"];
        $totalbarang    = $databukti["totalbarang"];
        $totalbarangbon = $databukti["totalbarangbon"];
        $totaljasa      = $databukti["totaljasa"];
        $totaljasaorang = $databukti["totaljasaorang"];
        $nobukti        = $databukti["nobukti"];

        $totalpanen         = $databukti["totalpanen"];
        $totaljual          = $databukti["totaljual"];
        $qtykirim           = $databukti["qtykirim"];
        $qtyterima          = $databukti["qtyterima"];
        $idakunterimabayar  = $databukti["idakunterimabayar"];

        $potonganpenjualan = $databukti["potonganpenjualan"];
        $service_charge    = $databukti["service_charge"];
        $pajak             = $databukti["pajak"];
        $grandtotal        = $databukti["grandtotal"];
        $ongkoskirim       = $databukti["ongkoskirim"];
        $ongkospotong      = $databukti["ongkospotong"];
        $grandakhir        = $databukti["grandakhir"];

        // TODO FOR BB
        $forbb["tglposting"]  = ($mode == "new") ? date("Y-m-d") : $databukti["tanggal"];
        $forbb["nobukti"]     = $databukti["nobukti"];
        $forbb["iddivisi"]    = $databukti["iddivisi"];
        $forbb["bulan"]       = $databukti["bulan"];
        $forbb["tahun"]       = $databukti["tahun"];
        $forbb["user"]        = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
        $forbb["isdeleted"]   = 0;
        $forbb["created"]     = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]     = $databukti["temp_id"];
        $forbb["temp_idbeli"] = 0;
        $forbb["controller"]  = "$controller";
        $forbb["scope"]       = "hq";
        $forbb["mode"]        = $mode; // date("Y-m-d");
        $forbb["jenis"]       = "jual"; // date("Y-m-d");

        //Jurnal Buku Besar 
        /*
            Kas/Piutang                      (Harga Jual)
            Pendapatan Penjualan Hasil Kolam (Harga Jual)

            HPP Hasil Panen    (Harga Panen)
            Hutang Hasil Panen (HArga Panen)




            Log Kolam 
            Akumulasi Kolam
            Log Pelanggan 
            Update Produksi 
            */

        $status = "C";

        if ($bayar == "KREDIT") {
            $idbayar = getAkunBB("piutangKonsStokProduksi");
        } else {
            $idbayar = $idakunterimabayar;
        }

        $datakolam = $CI->db->query("select a.idkolam,b.nama as kolam from $tabeldetail a left join m_kolam b on a.idkolam=b.id
                                     where a.isdeleted=0 and a.temp_id=$temp_id")->result_array();
        $namakolam = "";
        foreach ($datakolam as $dk) {
            $namakolam .= $dk["kolam"] . " ";
        }

        $timeposting = $databukti["timeposting"];
        // $kolam = $datakolam["kolam"];
        $nobuktiproduksi = $databukti["nobuktiproduksi"];
        $pekerja = $databukti["pekerja"];
        $kelompokkolam = $databukti["kelompokkolam"];

        //nominal uang
        $bbbayar            = $forbb;
        $bbbayar["idakun"]  = $idbayar;
        $bbbayar["dk"]      = "1"; // 1=Debet , 2 = Kredit
        $bbbayar["nominal"] = $totaljual;
        $bbbayar["uraian"]  = "$ketbukubesar $nobukti ke $pelanggan - $namakolam  ($pekerja - $nobuktiproduksi)";
        insertBukuBesar($bbbayar);


        $bbpendapatan = $forbb;
        $bbpendapatan["idakun"] = getAkunBB("pendhasilpanen");

        $bbpendapatan["dk"] = "2"; // 1=Debet , 2 = Kredit
        $bbpendapatan["nominal"] = $totaljual;
        $bbpendapatan["uraian"] = "$ketbukubesar $nobukti ke $pelanggan - $namakolam  ($pekerja - $nobuktiproduksi)";
        insertBukuBesar($bbpendapatan);

        if ($Sukses == "Y") {
            //update barang
            $detbarang = $CI->db->query("select a.*,b.nama as kolam from $tabeldetail a
                                         left join m_kolam b on a.idkolam=b.id
                                         where a.temp_id=$temp_id and
                                         a.isdeleted=0 ")->result_array();

            foreach ($detbarang as $dj) {
                $idbarang        = $dj["idbarang"];
                $dz              = barangShowOne($idbarang);
                $namabarang      = $dz["justbarang"];
                $qtykirim        = $dj["qtykirim"];
                $hargapanen      = $dj["hargapanen"];
                $totalhargapanen = $dj["totalhargapanen"];
                $kolamnya        = $dj["kolam"];
                $idkolamnya      = $dj["idkolam"];

                $ket               = "$ketbukubesar $nobukti $namabarang dari $kolamnya ($pekerja - $nobuktiproduksi) Qty Kirim : " . convMoneyCustom($qtykirim, 0) . " , Harga Panen : " . convMoneyCustom($hargapanen, 0);

                $bbhpp             = $forbb;
                $bbhpp["idakun"]   = getAkunBB("hpphasilpanen");
                $bbhpp["dk"]       = "1"; // 1=Debet , 2 = Kredit
                $bbhpp["nominal"]  = $totalhargapanen;
                $bbhpp["uraian"]   = $ket;
                $bbhpp["idbarang"] = $idbarang;
                // $bbhpp["hpp"]      = $nominalhpp;
                // $bbhpp["harga"]    = $nominalharga;
                $bbhpp["jenis"]    = "jual";

                insertBukuBesar($bbhpp);
                // TODO PERSEDIAAN BARANG - HPP

                $bbhpp = $forbb;
                $idakunhpp = getAkunBB("hutanghasilpanen");
                // echo $idakunhpp." - ";
                $bbhpp["idakun"]   = $idakunhpp; // getAkunBB("hpppenjualan");
                $bbhpp["dk"]       = "2"; // 1=Debet , 2 = Kredit
                $bbhpp["nominal"]  = $totalhargapanen;
                $bbhpp["uraian"]   = $ket;
                $bbhpp["idbarang"] = $idbarang;
                // $bbhpp["hpp"]      = $nominalhpp;
                // $bbhpp["harga"]    = $nominalharga;
                $bbhpp["jenis"]    = "jual";

                insertBukuBesar($bbhpp);

                //log kolam
                $logkolam["idkolam"]           = $idkolamnya;
                $logkolam["temp_idproduksi"]   = $databukti["temp_idproduksi"];
                $logkolam["idikan"]            = $databukti["idkategoribarang"];
                $logkolam["buktiproduksi"]     = $databukti["nobuktiproduksi"];
                $logkolam["buktihasilpanen"]   = $databukti["nobukti"];
                $logkolam["tgl"]               = $databukti["tglinvoice"];
                $logkolam["iddivisi"]          = $databukti["iddivisi"];
                $logkolam["total"]             = $totalhargapanen;
                $logkolam["pajak"]             = 0;
                $logkolam["grandtotal"]        = 0;
                $logkolam["dk"]                = "K";
                $logkolam["jenis"]             = strtoupper($ketbukubesar); // "AMBIL PAKAN"; //TUNAI,KREDIT,BAYAR
                $logkolam["created"]           = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
                $logkolam["useri"]             = $CI->session->userdata("username");
                $logkolam["temp_id"]           = $databukti["temp_id"];
                $logkolam["controller"]        = "$controller";
                $logkolam["scope"]             = "hq";
                $logkolam["isdeleted"]         = 0;

                $CI->db->insert("log_kolam", $logkolam);


                $bulan = ($mode == "new") ? date("m") : $databukti["bulanretur"];
                $tahun = ($mode == "new") ? date("Y") : $databukti["tahunretur"];

                updateAkumulasiKolam($temp_idproduksi, $temp_id, $iddivisi, $bulan, $tahun, $tabeldetail);
                //updateAkumulasiKolam($temp_idproduksi,$temp_id,$iddivisi,$bulan,$tahun,$tabelacuan)

            }



            //update status

            $up = array("status" => "I",  "timeposting" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeposting"]);
            //,"sdhbayarjasaorang"=>"O","sdhbayarbon"=>"O","sdhbayarspv"=>"O","sdhbayarkantor"=>"O"
            if ($mode == "new") {
                $CI->db->where("temp_id", $temp_id);
                $CI->db->update("$tabel", $up);
                $CI->db->query("update $tabeldetail set status='C' where  temp_id='$temp_id' and isdeleted=0");
            }

            //updateproduksi 
            updateProduksi($temp_idproduksi);


            $Pesan = "Berhasil";
            $Sukses = "Y";
        }
    }

    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "Status" => $status);

    return $hasil;
}

function PostingKirimOutlet($temp_id, $mode)
{
    $CI = &get_instance();
    //update produksi
    //log kolam per masing2 detail 


    $tabel        = "t_kirimoutlet";
    $tabeldetail  = "t_kirimoutletdet";
    $ketbukubesar = "Kirim Outlet";
    $controller   = "Kirimoutlet";
    //CEK STATUS SUDAH BUKAN O -> JIKA BELUM -> LANJUT, JIKA SUDAH -> WARNING 
    $Sukses = "Y";
    $databukti = $CI->db->query("select a.*,YEAR(a.modified) as tahun,MONTH(a.modified) as bulan,date(a.modified) as tanggal,
                                 c.nobukti as nobuktiproduksi,
                                 e.nama as pekerja, d.nama as kelompokkolam,c.idkategoribarang,f.kategori as namaikan,g.name as outlet

                                 from $tabel a 
                                 left join t_produksi c on a.temp_idproduksi=c.temp_id
                                 left join m_kelompokkolam d on c.idkelompokkolam=d.id
                                 left join m_pekerja e on c.idpegawai = e.id 
                                 left join m_kategoribarang f on c.idkategoribarang=f.id
                                 left join divisi g on a.idoutlet=g.id
                                 
                                 where a.temp_id=$temp_id")->row_array();
    $status = $databukti["status"];


    if (($status == "C" || $status == "I") && $mode == "new") {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }


    $iddivisi = $databukti["iddivisi"];

    $nobuktiproduksi = $databukti["nobuktiproduksi"];
    $pekerja         = $databukti["pekerja"];
    $kelompokkolam   = $databukti["kelompokkolam"];
    $temp_idproduksi = $databukti["temp_idproduksi"];

    $idoutlet  = $databukti["idoutlet"];
    $outlet           = getInfoOutlet($idoutlet);
    $outlet           = $outlet["name"]; //. " - " . $outlet["namalengkap"];
    // $idbayar          = $databukti["idbayar"]; //$CI->input->post("idbayar");
    // $bayar            = cekBayar($idbayar);
    $bayar            = "KREDIT";


    if ($mode == "new") {
        if ($Sukses == "Y") { // cek sdh ada detail belum
            $ky2 = $CI->db->query("select * from $tabel where temp_id=$temp_id and isdeleted=0 ")->row_array();
            $statusnow = $ky2["status"];
            if ($statusnow != "O") {
                $Sukses = "T";
                $Pesan = "Gagal Posting, Kirim Outlet sudah diposting";
            }
        }
    }

    if ($mode == "new") {
        //cek apakah sdh di isi qty terima dan harga jual 
        $detx = $CI->db->query("select ifnull(totalhargapanen,0) as totalhargapanen,ifnull(totalhargajual,0) as totalhargajual from $tabeldetail 
                                   where isdeleted=0 and temp_id=$temp_id")->result_array();
        foreach ($detx as $dtx) {
            $Xtotalhargapanen = $dtx["totalhargapanen"];
            $Xhtotalhargajual = $dtx["totalhargajual"];

            if ($Xtotalhargapanen == 0) {
                $Sukses = "T";
                $Pesan  = "Cek Total Harga Kirim masih ada yang Nol/Kosong";
                break;
            }
            if ($Xhtotalhargajual == 0) {
                $Sukses = "T";
                $Pesan  = "Cek Total Harga Jual masih ada yang Nol/Kosong";
                break;
            }
        }
    }

    if ($mode == "new") {
        if ($Sukses == "Y") {
            $queryX = "SELECT a.*, concat(b.kode, ' # ', b.nama) as namabarang, ifnull(e.harga, '0') as hargabeli, c.satuan, h.status, d.nama as kolam
            FROM $tabeldetail a
            LEFT JOIN m_barang b ON a.idbarang=b.id
            LEFT JOIN t_kirimoutlet h ON a.temp_id=h.temp_id
            LEFT JOIN m_satuanbarang c ON b.idsatuan=c.id
            LEFT JOIN m_kolam d ON a.idkolam=d.id
            LEFT JOIN (select a.*,concat(b.kode,' - ',b.nama) as namanya from
                                      hargabelibarang a
                                      left join m_suplier b on a.idsuplier=b.id
                                      where a.ypakai='Y' ) 
                                      e ON e.idbarang=a.idbarang
            WHERE a.temp_id = '$temp_id'
            and a.hargajual < a.hargapanen
            AND a.isdeleted = '0'";
            $cekZ = $CI->db->query($queryX);
            if ($cekZ->num_rows() > 0) {
                $cekZ2 = $cekZ->row_array();
                $namabarangX = $cekZ2["namabarang"];
                $Sukses = "T";
                $Pesan  = "Cek Harga Jual $namabarangX lebih kecil dari Harga Kirim";
            }
        }
    }





    if ($Sukses == "Y") {
        // TODO Update Detail
        $CI->db->query("update $tabeldetail set status='C' where temp_id=$temp_id and isdeleted=0");

        //TODO default variable

        $ytpajak        = $databukti["ytpajak"];

        $total          = $databukti["total"];
        $totalbarang    = $databukti["totalbarang"];
        $totalbarangbon = $databukti["totalbarangbon"];
        $totaljasa      = $databukti["totaljasa"];
        $totaljasaorang = $databukti["totaljasaorang"];
        $nobukti        = $databukti["nobukti"];

        $totalpanen         = $databukti["totalpanen"];
        $totaljual          = $databukti["totaljual"];
        $qtykirim           = $databukti["qtykirim"];
        $qtyterima          = $databukti["qtyterima"];
        $idakunterimabayar  = $databukti["idakunterimabayar"];

        $potonganpenjualan = $databukti["potonganpenjualan"];
        $service_charge    = $databukti["service_charge"];
        $pajak             = $databukti["pajak"];
        $grandtotal        = $databukti["grandtotal"];
        $ongkoskirim       = $databukti["ongkoskirim"];
        $ongkospotong      = $databukti["ongkospotong"];
        $grandakhir        = $databukti["grandakhir"];

        // TODO FOR BB KANTOR PUSAT
        $forbb["tglposting"]  = ($mode == "new") ? date("Y-m-d") : $databukti["tanggal"];
        $forbb["nobukti"]     = $databukti["nobukti"];
        $forbb["iddivisi"]    = $databukti["iddivisi"];
        $forbb["idoutlet"]    = $databukti["idoutlet"];
        $forbb["bulan"]       = $databukti["bulan"];
        $forbb["tahun"]       = $databukti["tahun"];
        $forbb["user"]        = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
        $forbb["isdeleted"]   = 0;
        $forbb["created"]     = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]     = $databukti["temp_id"];
        $forbb["temp_idbeli"] = 0;
        $forbb["controller"]  = "$controller";
        $forbb["scope"]       = "hq";
        $forbb["mode"]        = $mode; // date("Y-m-d");
        $forbb["jenis"]       = "jual"; // date("Y-m-d");



        $status     = "C";

        $datakolam = $CI->db->query("select a.idkolam,b.nama as kolam from $tabeldetail a left join m_kolam b on a.idkolam=b.id
                                    where a.isdeleted=0 and a.temp_id=$temp_id")->result_array();
        $namakolam = "";
        foreach ($datakolam as $dk) {
            $namakolam .= $dk["kolam"] . " ";
        }


        if ($Sukses == "Y") {

            $timeposting = $databukti["timeposting"];
            // $kolam = $datakolam["kolam"];
            $nobuktiproduksi = $databukti["nobuktiproduksi"];
            $pekerja = $databukti["pekerja"];
            $kelompokkolam = $databukti["kelompokkolam"];
            $outlet = $databukti["outlet"];

            //nominal uang
            $bbbayar            = $forbb;
            $bbbayar["idakun"]  = getAkunBB("piutangOutletStokProduksi");
            $bbbayar["dk"]      = "1"; // 1=Debet , 2 = Kredit
            $bbbayar["nominal"] = $totaljual;
            $bbbayar["uraian"]  = "$ketbukubesar $nobukti ke $outlet - $namakolam  ($pekerja - $nobuktiproduksi)";
            insertBukuBesar($bbbayar);


            $bbpendapatan = $forbb;
            $bbpendapatan["idakun"] = getAkunBB("pendhasilpanen");

            $bbpendapatan["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbpendapatan["nominal"] = $totaljual;
            $bbpendapatan["uraian"] = "$ketbukubesar $nobukti ke $outlet - $namakolam  ($pekerja - $nobuktiproduksi)";
            insertBukuBesar($bbpendapatan);


            //update barang
            $detbarang = $CI->db->query("select a.*,b.nama as kolam from $tabeldetail a
                                         left join m_kolam b on a.idkolam=b.id
                                         where a.temp_id=$temp_id and
                                         a.isdeleted=0 ")->result_array();

            foreach ($detbarang as $dj) {
                $idbarang        = $dj["idbarang"];
                $dz              = barangShowOne($idbarang);
                $namabarang      = $dz["justbarang"];
                $qtykirim        = $dj["qtykirim"];
                $hargapanen      = $dj["hargapanen"];
                $totalhargapanen = $dj["totalhargapanen"];
                $kolamnya        = $dj["kolam"];
                $idkolamnya      = $dj["idkolam"];

                $ket               = "$ketbukubesar $nobukti $namabarang dari $kolamnya ($pekerja - $nobuktiproduksi) Qty Kirim : " . convMoneyCustom($qtykirim, 0) . " , Harga Panen : " . convMoneyCustom($hargapanen, 0);

                $bbhpp             = $forbb;
                $bbhpp["idakun"]   = getAkunBB("hpphasilpanen");
                $bbhpp["dk"]       = "1"; // 1=Debet , 2 = Kredit
                $bbhpp["nominal"]  = $totalhargapanen;
                $bbhpp["uraian"]   = $ket;
                $bbhpp["idbarang"] = $idbarang;
                // $bbhpp["hpp"]      = $nominalhpp;
                // $bbhpp["harga"]    = $nominalharga;
                $bbhpp["jenis"]    = "jual";

                insertBukuBesar($bbhpp);
                // TODO PERSEDIAAN BARANG - HPP

                $bbhpp = $forbb;
                $idakunhpp = getAkunBB("hutanghasilpanen");
                // echo $idakunhpp." - ";
                $bbhpp["idakun"]   = $idakunhpp; // getAkunBB("hpppenjualan");
                $bbhpp["dk"]       = "2"; // 1=Debet , 2 = Kredit
                $bbhpp["nominal"]  = $totalhargapanen;
                $bbhpp["uraian"]   = $ket;
                $bbhpp["idbarang"] = $idbarang;
                // $bbhpp["hpp"]      = $nominalhpp;
                // $bbhpp["harga"]    = $nominalharga;
                $bbhpp["jenis"]    = "jual";

                insertBukuBesar($bbhpp);

                //log kolam
                $logkolam["idkolam"]           = $idkolamnya;
                $logkolam["temp_idproduksi"]   = $databukti["temp_idproduksi"];
                $logkolam["idikan"]            = $databukti["idkategoribarang"];
                $logkolam["buktiproduksi"]     = $databukti["nobuktiproduksi"];
                $logkolam["buktihasilpanen"]   = $databukti["nobukti"];
                $logkolam["tgl"]               = $databukti["tglinvoice"];
                $logkolam["iddivisi"]          = $databukti["iddivisi"];
                $logkolam["total"]             = $totalhargapanen;
                $logkolam["pajak"]             = 0;
                $logkolam["grandtotal"]        = 0;
                $logkolam["dk"]                = "K";
                $logkolam["jenis"]             = strtoupper($ketbukubesar); // "AMBIL PAKAN"; //TUNAI,KREDIT,BAYAR
                $logkolam["created"]           = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
                $logkolam["useri"]             = $CI->session->userdata("username");
                $logkolam["temp_id"]           = $databukti["temp_id"];
                $logkolam["controller"]        = "$controller";
                $logkolam["scope"]             = "hq";
                $logkolam["isdeleted"]         = 0;

                $CI->db->insert("log_kolam", $logkolam);


                $bulan = ($mode == "new") ? date("m") : $databukti["bulanretur"];
                $tahun = ($mode == "new") ? date("Y") : $databukti["tahunretur"];

                updateAkumulasiKolam($temp_idproduksi, $temp_id, $iddivisi, $bulan, $tahun, $tabeldetail);
                //updateAkumulasiKolam($temp_idproduksi,$temp_id,$iddivisi,$bulan,$tahun,$tabelacuan)

            }

            //update status

            $up = array("status" => "I",  "timeposting" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeposting"]);
            //,"sdhbayarjasaorang"=>"O","sdhbayarbon"=>"O","sdhbayarspv"=>"O","sdhbayarkantor"=>"O"
            if ($mode == "new") {
                $CI->db->where("temp_id", $temp_id);
                $CI->db->update("$tabel", $up);
                $CI->db->query("update $tabeldetail set status='C' where  temp_id='$temp_id' and isdeleted=0");
            }

            //updateproduksi 
            updateProduksi($temp_idproduksi);

            //******update buku besar outlet dan stok outlet
            $idoutlet = $databukti["idoutlet"];
            $forbb["iddivisi"]   = $idoutlet;
            $forbb["controller"] = "Darikolam";

            $detstok = $CI->db->query("select a.id,a.idbarang,c.idikanoutlet as idikanoutlet,
                                       a.qtyterima as qty,
                                       a.hargajual as harga,
                                       a.totalhargajual as total,
                                       a.idsatuan,b.nama as kolam
                                       from $tabeldetail a 
                                       left join m_kolam b on a.idkolam=b.id
                                       left join m_barang c on a.idbarang=c.id
                                       where a.temp_id=$temp_id and 
                                       a.isdeleted=0")->result_array();

            foreach ($detstok as $d) {
                $bbstok      = [];
                $bbstok      = $forbb;
                $qty         = convMoneyCustom($d["qty"], 0);
                $hargasatuan = convMoneyCustom($d["harga"], 0);
                $dettotal    = $d["total"];
                $idbarang    = $d["idikanoutlet"];
                $kolam       = $d["kolam"];
                $n           = barangShowOne($idbarang);
                $barang      = $n["barang"];
                $bbstok["idakun"]   = getAkunBB("persBarang");
                $bbstok["dk"]       = "1"; // 1=Debet , 2 = Kredit
                $bbstok["nominal"]  = $dettotal;
                $bbstok["idbarang"] = $idbarang;
                $bbstok["hpp"]      = "";
                $bbstok["harga"]    = $d["harga"];
                $bbstok["jenis"]    = "beli";

                $ketjumlah = $qty . " @Rp." . $hargasatuan;

                $bbstok["uraian"]   = "Terima dari Kolam $kolam, Stok " . $barang . " (" . $ketjumlah . ") dari ($pekerja - $nobuktiproduksi)";
                insertBukuBesar($bbstok);


                $bbkredit = $forbb;
                $bbkredit["idakun"]   = getAkunBB("hutangStokProduksi");
                $bbkredit["dk"]       = "2"; // 1=Debet , 2 = Kredit
                $bbkredit["nominal"]  = $dettotal;
                $bbkredit["uraian"]   = "Terima dari Kolam $kolam, Stok " . $barang . " (" . $ketjumlah . ") dari ($pekerja - $nobuktiproduksi)";
                insertBukuBesar($bbkredit);
            }



            $nobukti = $databukti["nobukti"];

            /*
                 a.qtyterima as qty,
                 a.hargajual as harga,
                 a.totalhargajual as total,
                */

            $data = [
                "content"      => $CI->db->query("select a.id,b.idikanoutlet as idbarang,a.qtyterima as qty,a.hargajual as harga,a.idsatuan,
                                                           '' as ytpaket,'' as idpaket,'' as hpp,a.temp_id,
                                                            a.totalhargajual as total,0 as tothpp
                                                            from $tabeldetail a
                                                            left join m_barang b on a.idbarang=b.id
                                                            where a.temp_id=$temp_id and a.isdeleted=0")->result_array(),
                "iddivisi"     => $databukti["idoutlet"],
                "buktiorder"   => "",
                "buktiterima"  => "",
                "buktibeli"    => $nobukti,
                "buktijual"    => "",
                "buktiretur"   => "",
                "buktiopname"  => "",
                "jenis"        => "beli", //'order','retur','stokopname','terima','beli','jual'
                "idsuplier"    => "",
                "dk"           => "D", // O -> Order, D = Masuk , K = Keluar
                "tgl"          => ($mode == "new") ? tglIndoToSQL($CI->input->post("tglinvoice"), "/") : $databukti["tglinvoice"],
                "time"         => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
                "user"         => $CI->session->userdata("username"),
                "scope"        => "hq",
                "temp_id"      => $databukti["temp_id"],
                "controller"   => "Darikolam",
                "ket" => "Stok dari Kolam $kolam"
            ];

            $bulan = $databukti["bulan"];
            $tahun = $databukti["tahun"];
            sendToLogStok($data, $bulan, $tahun, "$tabeldetail");

            //finish buku besar outlet dan stok outlet

            $Pesan = "Berhasil";
            $Sukses = "Y";
        }
    }

    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "Status" => $status);

    return $hasil;
}

function postingReturJualKonsumen($temp_id, $mode)
{
    $CI = &get_instance();
    //update produksi
    //log kolam per masing2 detail 


    $tabel        = "t_jualkonsumen";
    $tabeldetail  = "t_jualkonsumendet";
    $ketbukubesar = "Retur Kirim Konsumen";
    $controller   = "Jualkonsumen";
    //CEK STATUS SUDAH BUKAN O -> JIKA BELUM -> LANJUT, JIKA SUDAH -> WARNING 
    $Sukses = "Y";
    $databukti = $CI->db->query("select a.*,YEAR(a.modified) as tahun,MONTH(a.modified) as bulan,date(a.modified) as tanggal,
                                 c.nobukti as nobuktiproduksi,
                                 e.nama as pekerja, d.nama as kelompokkolam,c.idkategoribarang,f.kategori as namaikan

                                 from $tabel a 
                                 left join t_produksi c on a.temp_idproduksi=c.temp_id
                                 left join m_kelompokkolam d on c.idkelompokkolam=d.id
                                 left join m_pekerja e on c.idpegawai = e.id 
                                 left join m_kategoribarang f on c.idkategoribarang=f.id
                                 
                                 where a.temp_id=$temp_id")->row_array();
    $status = $databukti["status"];


    if (($status == "R") && $mode == "new") {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah di Retur sebelumnya, Refresh Halaman", "status" => $status);
    }


    $iddivisi = $databukti["iddivisi"];

    $nobuktiproduksi = $databukti["nobuktiproduksi"];
    $pekerja         = $databukti["pekerja"];
    $kelompokkolam   = $databukti["kelompokkolam"];
    $temp_idproduksi = $databukti["temp_idproduksi"];

    $idpelangganjual  = $databukti["idpelangganjual"];
    $dtpelanggan  = getInfoPelanggan($idpelangganjual);
    $pelanggan    = $dtpelanggan["kode"] . " - " . $dtpelanggan["namalengkap"];
    $idbayar      = $databukti["idbayar"]; //$CI->input->post("idbayar");
    $bayar        = cekBayar($idbayar);


    if ($mode == "new") {
        if ($Sukses == "Y") { // cek sdh ada detail belum
            $ky2 = $CI->db->query("select * from $tabel where temp_id=$temp_id and isdeleted=0 ")->row_array();
            $statusnow = $ky2["status"];
            if ($statusnow == "R") {
                $Sukses = "T";
                $Pesan = "Gagal Posting, Penjualan sudah diretur";
            }
        }
    }


    if ($Sukses == "Y") {
        // TODO Update Detail
        $CI->db->query("update $tabeldetail set status='R' where temp_id=$temp_id and isdeleted=0");

        //TODO default variable

        $ytpajak        = $databukti["ytpajak"];

        $total          = $databukti["total"];
        $totalbarang    = $databukti["totalbarang"];
        $totalbarangbon = $databukti["totalbarangbon"];
        $totaljasa      = $databukti["totaljasa"];
        $totaljasaorang = $databukti["totaljasaorang"];
        $nobukti        = $databukti["nobukti"];

        $totalpanen         = $databukti["totalpanen"];
        $totaljual          = $databukti["totaljual"];
        $qtykirim           = $databukti["qtykirim"];
        $qtyterima          = $databukti["qtyterima"];
        $idakunterimabayar  = $databukti["idakunterimabayar"];

        $potonganpenjualan = $databukti["potonganpenjualan"];
        $service_charge    = $databukti["service_charge"];
        $pajak             = $databukti["pajak"];
        $grandtotal        = $databukti["grandtotal"];
        $ongkoskirim       = $databukti["ongkoskirim"];
        $ongkospotong      = $databukti["ongkospotong"];
        $grandakhir        = $databukti["grandakhir"];

        // TODO FOR BB
        $forbb["tglposting"]  = ($mode == "new") ? date("Y-m-d") : $databukti["tanggal"];
        $forbb["nobukti"]     = $databukti["nobukti"];
        $forbb["iddivisi"]    = $databukti["iddivisi"];
        $forbb["bulan"]       = $databukti["bulan"];
        $forbb["tahun"]       = $databukti["tahun"];
        $forbb["user"]        = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
        $forbb["isdeleted"]   = 0;
        $forbb["created"]     = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]     = $databukti["temp_id"];
        $forbb["temp_idbeli"] = 0;
        $forbb["controller"]  = "$controller";
        $forbb["scope"]       = "hq";
        $forbb["mode"]        = $mode; // date("Y-m-d");
        $forbb["jenis"]       = "returjual"; // date("Y-m-d");

        //Jurnal Buku Besar 
        /*
            Kas/Piutang                      (Harga Jual)
            Pendapatan Penjualan Hasil Kolam (Harga Jual)

            HPP Hasil Panen    (Harga Panen)
            Hutang Hasil Panen (HArga Panen)

            Log Kolam 
            Akumulasi Kolam
            Log Pelanggan 
            Update Produksi 
            */

        $status = "C";

        if ($bayar == "KREDIT") {
            $idbayar = getAkunBB("piutangKonsStokProduksi");
        } else {
            $idbayar = $idakunterimabayar;
        }

        $datakolam = $CI->db->query("select a.idkolam,b.nama as kolam from $tabeldetail a left join m_kolam b on a.idkolam=b.id
                                     where a.isdeleted=0 and a.temp_id=$temp_id")->result_array();
        $namakolam = "";
        foreach ($datakolam as $dk) {
            $namakolam .= $dk["kolam"] . " ";
        }

        $timeposting = $databukti["timeposting"];
        // $kolam = $datakolam["kolam"];
        $nobuktiproduksi = $databukti["nobuktiproduksi"];
        $pekerja = $databukti["pekerja"];
        $kelompokkolam = $databukti["kelompokkolam"];

        //nominal uang
        $bbbayar            = $forbb;
        $bbbayar["idakun"]  = $idbayar;
        $bbbayar["dk"]      = "2"; // 1=Debet , 2 = Kredit
        $bbbayar["nominal"] = $totaljual;
        $bbbayar["uraian"]  = "$ketbukubesar $nobukti ke $pelanggan - $namakolam  ($pekerja - $nobuktiproduksi)";
        insertBukuBesar($bbbayar);


        $bbpendapatan = $forbb;
        $bbpendapatan["idakun"] = getAkunBB("pendhasilpanen");

        $bbpendapatan["dk"] = "1"; // 1=Debet , 2 = Kredit
        $bbpendapatan["nominal"] = $totaljual;
        $bbpendapatan["uraian"] = "$ketbukubesar $nobukti ke $pelanggan - $namakolam  ($pekerja - $nobuktiproduksi)";
        insertBukuBesar($bbpendapatan);

        if ($Sukses == "Y") {
            //update barang
            $detbarang = $CI->db->query("select a.*,b.nama as kolam from $tabeldetail a
                                         left join m_kolam b on a.idkolam=b.id
                                         where a.temp_id=$temp_id and
                                         a.isdeleted=0 ")->result_array();

            foreach ($detbarang as $dj) {
                $idbarang        = $dj["idbarang"];
                $dz              = barangShowOne($idbarang);
                $namabarang      = $dz["justbarang"];
                $qtykirim        = $dj["qtykirim"];
                $hargapanen      = $dj["hargapanen"];
                $totalhargapanen = $dj["totalhargapanen"];
                $kolamnya        = $dj["kolam"];
                $idkolamnya      = $dj["idkolam"];

                $ket               = "$ketbukubesar $nobukti $namabarang dari $kolamnya ($pekerja - $nobuktiproduksi) Qty Kirim : " . convMoneyCustom($qtykirim, 0) . " , Harga Panen : " . convMoneyCustom($hargapanen, 0);

                $bbhpp             = $forbb;
                $bbhpp["idakun"]   = getAkunBB("hpphasilpanen");
                $bbhpp["dk"]       = "2"; // 1=Debet , 2 = Kredit
                $bbhpp["nominal"]  = $totalhargapanen;
                $bbhpp["uraian"]   = $ket;
                $bbhpp["idbarang"] = $idbarang;
                // $bbhpp["hpp"]      = $nominalhpp;
                // $bbhpp["harga"]    = $nominalharga;
                $bbhpp["jenis"]    = "returjual";

                insertBukuBesar($bbhpp);
                // TODO PERSEDIAAN BARANG - HPP

                $bbhpp = $forbb;
                $idakunhpp = getAkunBB("hutanghasilpanen");
                // echo $idakunhpp." - ";
                $bbhpp["idakun"]   = $idakunhpp; // getAkunBB("hpppenjualan");
                $bbhpp["dk"]       = "1"; // 1=Debet , 2 = Kredit
                $bbhpp["nominal"]  = $totalhargapanen;
                $bbhpp["uraian"]   = $ket;
                $bbhpp["idbarang"] = $idbarang;
                // $bbhpp["hpp"]      = $nominalhpp;
                // $bbhpp["harga"]    = $nominalharga;
                $bbhpp["jenis"]    = "returjual";

                insertBukuBesar($bbhpp);

                //log kolam
                $logkolam["idkolam"]           = $idkolamnya;
                $logkolam["temp_idproduksi"]   = $databukti["temp_idproduksi"];
                $logkolam["idikan"]            = $databukti["idkategoribarang"];
                $logkolam["buktiproduksi"]     = $databukti["nobuktiproduksi"];
                $logkolam["buktihasilpanen"]   = $databukti["nobukti"];
                $logkolam["tgl"]               = $databukti["tglinvoice"];
                $logkolam["iddivisi"]          = $databukti["iddivisi"];
                $logkolam["total"]             = $totalhargapanen;
                $logkolam["pajak"]             = 0;
                $logkolam["grandtotal"]        = 0;
                $logkolam["dk"]                = "D";
                $logkolam["jenis"]             = strtoupper($ketbukubesar); // "AMBIL PAKAN"; //TUNAI,KREDIT,BAYAR
                $logkolam["created"]           = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
                $logkolam["useri"]             = $CI->session->userdata("username");
                $logkolam["temp_id"]           = $databukti["temp_id"];
                $logkolam["controller"]        = "$controller";
                $logkolam["scope"]             = "hq";
                $logkolam["isdeleted"]         = 0;

                $CI->db->insert("log_kolam", $logkolam);


                $bulan = ($mode == "new") ? date("m") : $databukti["bulanretur"];
                $tahun = ($mode == "new") ? date("Y") : $databukti["tahunretur"];

                updateAkumulasiKolam($temp_idproduksi, $temp_id, $iddivisi, $bulan, $tahun, $tabeldetail);
                //updateAkumulasiKolam($temp_idproduksi,$temp_id,$iddivisi,$bulan,$tahun,$tabelacuan)

            }



            //update status

            $up = array("status" => "R",  "timeretur" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeretur"], "userr" => $CI->session->userdata("username"));
            //,"sdhbayarjasaorang"=>"O","sdhbayarbon"=>"O","sdhbayarspv"=>"O","sdhbayarkantor"=>"O"
            if ($mode == "new") {
                $CI->db->where("temp_id", $temp_id);
                $CI->db->update("$tabel", $up);
                $CI->db->query("update $tabeldetail set status='R' where  temp_id='$temp_id' and isdeleted=0");
            }

            //updateproduksi 
            updateProduksi($temp_idproduksi);


            $Pesan = "Berhasil";
            $Sukses = "Y";
        }
    }

    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "Status" => $status);

    return $hasil;
}

function PostingReturKirimOutlet($temp_id, $mode)
{
    $CI = &get_instance();
    //update produksi
    //log kolam per masing2 detail 


    $tabel        = "t_kirimoutlet";
    $tabeldetail  = "t_kirimoutletdet";
    $ketbukubesar = "Retur Kirim Outlet";
    $controller   = "Kirimoutlet";
    //CEK STATUS SUDAH BUKAN O -> JIKA BELUM -> LANJUT, JIKA SUDAH -> WARNING 
    $Sukses = "Y";
    $databukti = $CI->db->query("select a.*,YEAR(a.modified) as tahun,MONTH(a.modified) as bulan,date(a.modified) as tanggal,
                                 c.nobukti as nobuktiproduksi,
                                 e.nama as pekerja, d.nama as kelompokkolam,c.idkategoribarang,f.kategori as namaikan,g.name as outlet

                                 from $tabel a 
                                 left join t_produksi c on a.temp_idproduksi=c.temp_id
                                 left join m_kelompokkolam d on c.idkelompokkolam=d.id
                                 left join m_pekerja e on c.idpegawai = e.id 
                                 left join m_kategoribarang f on c.idkategoribarang=f.id
                                 left join divisi g on a.idoutlet=g.id
                                 
                                 where a.temp_id=$temp_id")->row_array();
    $status = $databukti["status"];


    if (($status == "R") && $mode == "new") {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diretur sebelumnya, Refresh Halaman", "status" => $status);
    }


    $iddivisi = $databukti["iddivisi"];

    $nobuktiproduksi = $databukti["nobuktiproduksi"];
    $pekerja         = $databukti["pekerja"];
    $kelompokkolam   = $databukti["kelompokkolam"];
    $temp_idproduksi = $databukti["temp_idproduksi"];

    $idoutlet  = $databukti["idoutlet"];
    $outlet           = getInfoOutlet($idoutlet);
    $outlet           = $outlet["name"]; //. " - " . $outlet["namalengkap"];
    // $idbayar          = $databukti["idbayar"]; //$CI->input->post("idbayar");
    // $bayar            = cekBayar($idbayar);
    $bayar            = "KREDIT";


    if ($mode == "new") {
        if ($Sukses == "Y") { // cek sdh ada detail belum
            $ky2 = $CI->db->query("select * from $tabel where temp_id=$temp_id and isdeleted=0 ")->row_array();
            $statusnow = $ky2["status"];
            if ($statusnow != "O") {
                $Sukses = "T";
                $Pesan = "Gagal Posting, Kirim Outlet sudah diposting";
            }
        }
    }

    if ($mode == "new") {
        //cek apakah sdh di isi qty terima dan harga jual 
        $detx = $CI->db->query("select ifnull(totalhargapanen,0) as totalhargapanen,ifnull(totalhargajual,0) as totalhargajual from $tabeldetail 
                                   where isdeleted=0 and temp_id=$temp_id")->result_array();
        foreach ($detx as $dtx) {
            $Xtotalhargapanen = $dtx["totalhargapanen"];
            $Xhtotalhargajual = $dtx["totalhargajual"];

            if ($Xtotalhargapanen == 0) {
                $Sukses = "T";
                $Pesan  = "Cek Total Harga Kirim masih ada yang Nol/Kosong";
                break;
            }
            if ($Xhtotalhargajual == 0) {
                $Sukses = "T";
                $Pesan  = "Cek Total Harga Jual masih ada yang Nol/Kosong";
                break;
            }
        }
    }

    if ($mode == "new") {
        if ($Sukses == "Y") {
            $queryX = "SELECT a.*, concat(b.kode, ' # ', b.nama) as namabarang, ifnull(e.harga, '0') as hargabeli, c.satuan, h.status, d.nama as kolam
            FROM $tabeldetail a
            LEFT JOIN m_barang b ON a.idbarang=b.id
            LEFT JOIN t_kirimoutlet h ON a.temp_id=h.temp_id
            LEFT JOIN m_satuanbarang c ON b.idsatuan=c.id
            LEFT JOIN m_kolam d ON a.idkolam=d.id
            LEFT JOIN (select a.*,concat(b.kode,' - ',b.nama) as namanya from
                                      hargabelibarang a
                                      left join m_suplier b on a.idsuplier=b.id
                                      where a.ypakai='Y' ) 
                                      e ON e.idbarang=a.idbarang
            WHERE a.temp_id = '$temp_id'
            and a.hargajual < a.hargapanen
            AND a.isdeleted = '0'";
            $cekZ = $CI->db->query($queryX);
            if ($cekZ->num_rows() > 0) {
                $cekZ2 = $cekZ->row_array();
                $namabarangX = $cekZ2["namabarang"];
                $Sukses = "T";
                $Pesan  = "Cek Harga Jual $namabarangX lebih kecil dari Harga Kirim";
            }
        }
    }





    if ($Sukses == "Y") {
        // TODO Update Detail
        $CI->db->query("update $tabeldetail set status='C' where temp_id=$temp_id and isdeleted=0");

        //TODO default variable

        $ytpajak        = $databukti["ytpajak"];

        $total          = $databukti["total"];
        $totalbarang    = $databukti["totalbarang"];
        $totalbarangbon = $databukti["totalbarangbon"];
        $totaljasa      = $databukti["totaljasa"];
        $totaljasaorang = $databukti["totaljasaorang"];
        $nobukti        = $databukti["nobukti"];

        $totalpanen         = $databukti["totalpanen"];
        $totaljual          = $databukti["totaljual"];
        $qtykirim           = $databukti["qtykirim"];
        $qtyterima          = $databukti["qtyterima"];
        $idakunterimabayar  = $databukti["idakunterimabayar"];

        $potonganpenjualan = $databukti["potonganpenjualan"];
        $service_charge    = $databukti["service_charge"];
        $pajak             = $databukti["pajak"];
        $grandtotal        = $databukti["grandtotal"];
        $ongkoskirim       = $databukti["ongkoskirim"];
        $ongkospotong      = $databukti["ongkospotong"];
        $grandakhir        = $databukti["grandakhir"];

        // TODO FOR BB KANTOR PUSAT
        $forbb["tglposting"]  = ($mode == "new") ? date("Y-m-d") : $databukti["tanggal"];
        $forbb["nobukti"]     = $databukti["nobukti"];
        $forbb["iddivisi"]    = $databukti["iddivisi"];
        $forbb["idoutlet"]    = $databukti["idoutlet"];
        $forbb["bulan"]       = $databukti["bulan"];
        $forbb["tahun"]       = $databukti["tahun"];
        $forbb["user"]        = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
        $forbb["isdeleted"]   = 0;
        $forbb["created"]     = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]     = $databukti["temp_id"];
        $forbb["temp_idbeli"] = 0;
        $forbb["controller"]  = "$controller";
        $forbb["scope"]       = "hq";
        $forbb["mode"]        = $mode; // date("Y-m-d");
        $forbb["jenis"]       = "returjual"; // date("Y-m-d");



        $status     = "C";

        $datakolam = $CI->db->query("select a.idkolam,b.nama as kolam from $tabeldetail a left join m_kolam b on a.idkolam=b.id
                                    where a.isdeleted=0 and a.temp_id=$temp_id")->result_array();
        $namakolam = "";
        foreach ($datakolam as $dk) {
            $namakolam .= $dk["kolam"] . " ";
        }


        if ($Sukses == "Y") {

            $timeposting = $databukti["timeposting"];
            // $kolam = $datakolam["kolam"];
            $nobuktiproduksi = $databukti["nobuktiproduksi"];
            $pekerja = $databukti["pekerja"];
            $kelompokkolam = $databukti["kelompokkolam"];
            $outlet = $databukti["outlet"];

            //nominal uang
            $bbbayar            = $forbb;
            $bbbayar["idakun"]  = getAkunBB("piutangOutletStokProduksi");
            $bbbayar["dk"]      = "2"; // 1=Debet , 2 = Kredit
            $bbbayar["nominal"] = $totaljual;
            $bbbayar["uraian"]  = "$ketbukubesar $nobukti ke $outlet - $namakolam  ($pekerja - $nobuktiproduksi)";
            insertBukuBesar($bbbayar);


            $bbpendapatan = $forbb;
            $bbpendapatan["idakun"] = getAkunBB("pendhasilpanen");

            $bbpendapatan["dk"] = "1"; // 1=Debet , 2 = Kredit
            $bbpendapatan["nominal"] = $totaljual;
            $bbpendapatan["uraian"] = "$ketbukubesar $nobukti ke $outlet - $namakolam  ($pekerja - $nobuktiproduksi)";
            insertBukuBesar($bbpendapatan);


            //update barang
            $detbarang = $CI->db->query("select a.*,b.nama as kolam from $tabeldetail a
                                         left join m_kolam b on a.idkolam=b.id
                                         where a.temp_id=$temp_id and
                                         a.isdeleted=0 ")->result_array();

            foreach ($detbarang as $dj) {
                $idbarang        = $dj["idbarang"];
                $dz              = barangShowOne($idbarang);
                $namabarang      = $dz["justbarang"];
                $qtykirim        = $dj["qtykirim"];
                $hargapanen      = $dj["hargapanen"];
                $totalhargapanen = $dj["totalhargapanen"];
                $kolamnya        = $dj["kolam"];
                $idkolamnya      = $dj["idkolam"];

                $ket               = "$ketbukubesar $nobukti $namabarang dari $kolamnya ($pekerja - $nobuktiproduksi) Qty Kirim : " . convMoneyCustom($qtykirim, 0) . " , Harga Panen : " . convMoneyCustom($hargapanen, 0);

                $bbhpp             = $forbb;
                $bbhpp["idakun"]   = getAkunBB("hpphasilpanen");
                $bbhpp["dk"]       = "2"; // 1=Debet , 2 = Kredit
                $bbhpp["nominal"]  = $totalhargapanen;
                $bbhpp["uraian"]   = $ket;
                $bbhpp["idbarang"] = $idbarang;
                // $bbhpp["hpp"]      = $nominalhpp;
                // $bbhpp["harga"]    = $nominalharga;
                $bbhpp["jenis"]    = "returjual";

                insertBukuBesar($bbhpp);
                // TODO PERSEDIAAN BARANG - HPP

                $bbhpp = $forbb;
                $idakunhpp = getAkunBB("hutanghasilpanen");
                // echo $idakunhpp." - ";
                $bbhpp["idakun"]   = $idakunhpp; // getAkunBB("hpppenjualan");
                $bbhpp["dk"]       = "1"; // 1=Debet , 2 = Kredit
                $bbhpp["nominal"]  = $totalhargapanen;
                $bbhpp["uraian"]   = $ket;
                $bbhpp["idbarang"] = $idbarang;
                // $bbhpp["hpp"]      = $nominalhpp;
                // $bbhpp["harga"]    = $nominalharga;
                $bbhpp["jenis"]    = "returjual";

                insertBukuBesar($bbhpp);

                //log kolam
                $logkolam["idkolam"]           = $idkolamnya;
                $logkolam["temp_idproduksi"]   = $databukti["temp_idproduksi"];
                $logkolam["idikan"]            = $databukti["idkategoribarang"];
                $logkolam["buktiproduksi"]     = $databukti["nobuktiproduksi"];
                $logkolam["buktihasilpanen"]   = $databukti["nobukti"];
                $logkolam["tgl"]               = $databukti["tglinvoice"];
                $logkolam["iddivisi"]          = $databukti["iddivisi"];
                $logkolam["total"]             = $totalhargapanen;
                $logkolam["pajak"]             = 0;
                $logkolam["grandtotal"]        = 0;
                $logkolam["dk"]                = "K";
                $logkolam["jenis"]             = strtoupper($ketbukubesar); // "AMBIL PAKAN"; //TUNAI,KREDIT,BAYAR
                $logkolam["created"]           = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
                $logkolam["useri"]             = $CI->session->userdata("username");
                $logkolam["temp_id"]           = $databukti["temp_id"];
                $logkolam["controller"]        = "$controller";
                $logkolam["scope"]             = "hq";
                $logkolam["isdeleted"]         = 0;

                $CI->db->insert("log_kolam", $logkolam);


                $bulan = ($mode == "new") ? date("m") : $databukti["bulanretur"];
                $tahun = ($mode == "new") ? date("Y") : $databukti["tahunretur"];

                updateAkumulasiKolam($temp_idproduksi, $temp_id, $iddivisi, $bulan, $tahun, $tabeldetail);
                //updateAkumulasiKolam($temp_idproduksi,$temp_id,$iddivisi,$bulan,$tahun,$tabelacuan)

            }

            //update status

            $up = array("status" => "R",  "timeretur" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeretur"], "userr" => $CI->session->userdata("username"));
            //,"sdhbayarjasaorang"=>"O","sdhbayarbon"=>"O","sdhbayarspv"=>"O","sdhbayarkantor"=>"O"
            if ($mode == "new") {
                $CI->db->where("temp_id", $temp_id);
                $CI->db->update("$tabel", $up);
                $CI->db->query("update $tabeldetail set status='C' where  temp_id='$temp_id' and isdeleted=0");
            }

            //updateproduksi 
            updateProduksi($temp_idproduksi);

            //******update buku besar outlet dan stok outlet
            $idoutlet = $databukti["idoutlet"];
            $forbb["iddivisi"]   = $idoutlet;
            $forbb["controller"] = "Darikolam";

            $detstok = $CI->db->query("select a.id,a.idbarang,c.idikanoutlet as idikanoutlet,
                                       a.qtyterima as qty,
                                       a.hargajual as harga,
                                       a.totalhargajual as total,
                                       a.idsatuan,b.nama as kolam
                                       from $tabeldetail a 
                                       left join m_kolam b on a.idkolam=b.id
                                       left join m_barang c on a.idbarang=c.id
                                       where a.temp_id=$temp_id and 
                                       a.isdeleted=0")->result_array();

            foreach ($detstok as $d) {
                $bbstok      = [];
                $bbstok      = $forbb;
                $qty         = convMoneyCustom($d["qty"], 0);
                $hargasatuan = convMoneyCustom($d["harga"], 0);
                $dettotal    = $d["total"];
                $idbarang    = $d["idikanoutlet"];
                $kolam       = $d["kolam"];
                $n           = barangShowOne($idbarang);
                $barang      = $n["barang"];
                $bbstok["idakun"]   = getAkunBB("persBarang");
                $bbstok["dk"]       = "2"; // 1=Debet , 2 = Kredit
                $bbstok["nominal"]  = $dettotal;
                $bbstok["idbarang"] = $idbarang;
                $bbstok["hpp"]      = "";
                $bbstok["harga"]    = $d["harga"];
                $bbstok["jenis"]    = "returbeli";

                $ketjumlah = $qty . " @Rp." . $hargasatuan;

                $bbstok["uraian"]   = "Retur Terima dari Kolam $kolam, Stok " . $barang . " (" . $ketjumlah . ") dari ($pekerja - $nobuktiproduksi)";
                insertBukuBesar($bbstok);


                $bbkredit = $forbb;
                $bbkredit["idakun"]   = getAkunBB("hutangStokProduksi");
                $bbkredit["dk"]       = "1"; // 1=Debet , 2 = Kredit
                $bbkredit["nominal"]  = $dettotal;
                $bbkredit["uraian"]   = "Retur Terima dari Kolam $kolam, Stok " . $barang . " (" . $ketjumlah . ") dari ($pekerja - $nobuktiproduksi)";
                insertBukuBesar($bbkredit);
            }



            $nobukti = $databukti["nobukti"];

            /*
                 a.qtyterima as qty,
                 a.hargajual as harga,
                 a.totalhargajual as total,
                */

            $data = [
                "content"      => $CI->db->query("select a.id,b.idikanoutlet as idbarang,a.qtyterima as qty,a.hargajual as harga,a.idsatuan,
                                                           '' as ytpaket,'' as idpaket,'' as hpp,a.temp_id,
                                                            a.totalhargajual as total,0 as tothpp
                                                            from $tabeldetail a
                                                            left join m_barang b on a.idbarang=b.id
                                                            where a.temp_id=$temp_id and a.isdeleted=0")->result_array(),
                "iddivisi"     => $databukti["idoutlet"],
                "buktiorder"   => "",
                "buktiterima"  => "",
                "buktibeli"    => $nobukti,
                "buktijual"    => "",
                "buktiretur"   => "",
                "buktiopname"  => "",
                "jenis"        => "returbeli", //'order','retur','stokopname','terima','beli','jual'
                "idsuplier"    => "",
                "dk"           => "K", // O -> Order, D = Masuk , K = Keluar
                "tgl"          => ($mode == "new") ? tglIndoToSQL($CI->input->post("tglinvoice"), "/") : $databukti["tglinvoice"],
                "time"         => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
                "user"         => $CI->session->userdata("username"),
                "scope"        => "hq",
                "temp_id"      => $databukti["temp_id"],
                "controller"   => "Darikolam",
                "ket" => "Retur Stok dari Kolam $kolam"
            ];

            $bulan = $databukti["bulan"];
            $tahun = $databukti["tahun"];
            sendToLogStok($data, $bulan, $tahun, "$tabeldetail");

            //finish buku besar outlet dan stok outlet

            $Pesan = "Berhasil";
            $Sukses = "Y";
        }
    }

    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "Status" => $status);

    return $hasil;
}

function postingBeli($temp_id, $mode)
{
    //cek sdh ada detail belum.
    $CI = &get_instance();

    $tabeldetail = "t_pembeliandet";
    $tabel = "t_pembelian";
    $Sukses = "Y";
    $Pesan = "Awal";

    //cek statusnya dulu . 

    //TODO setiap posting pertama chek data bukti 
    /*
        databukti => data dari tabel master
        digunakan sebagai acuan data ke tabel2 posting contoh :
        langkah-langkah posting
        1. insert bukubesar (det_bukubesar)
        2. update akumulasi bb_bulanan

        3. insert log_stok
        4. insert hargaperpcs
        5. update akumulasi stok_bulanan
        6. insert log_suplier

        jurnal transaksi
        1. persediaan (aktiva) + (D)
            jika pembelian tunai : 
            - kas - (aktiva) (K)
            jika pemebelian kredit
            - hutang + (passiva) (K)
            
            jika pembelian tunai dgn PPN 10%, total pembelian 100.000, PPN 10.000
            maka jurnalnya :
            1. PPN masukan (A) + (D)  10.000
            2. kas         (A) - (K) 110.000
            3. persbrg     (A) + (D) 100.000

             jika pembelian tunai tanpa PPN  total pembelian 100.000, 
            maka jurnalnya :
            
            2. kas         (A) - (K) 100.000
            3. persbrg     (A) + (D) 100.000

             jika pembelian kredit dgn PPN 10%, total pembelian 100.000, PPN 10.000
            maka jurnalnya :
            1. PPN masukan (A) + (D)  10.000
            2. hutang      (P) + (K) 110.000
            3. persbrg     (A) + (D) 100.000

             jika pembelian kredit tanpa PPN  total pembelian 100.000, 
            maka jurnalnya :
            
            2. hutang      (P) + (K) 100.000
            3. persbrg     (A) + (D) 100.000

            subjurnal
            detail pembelian :
            nama     qty   harga   total
            bibit 1   1   20.000  20.000
            bibit 2   2   30.000  60.000
            bibit 3   1   20.000  20.000
            --------------------------------
            total                100.000


            
            

     */
    $databukti = $CI->db->query("select *,YEAR(modified) as tahun,
     MONTH(modified) as bulan,date(modified) as tanggal,
     ifnull(potonganpembelian,0) as potpembelian from $tabel where temp_id=$temp_id")->row_array();

    $status = $databukti["status"];
    if ($status != "O" && $mode == "new") {

        $Pesan = "Gagal, Sudah diposting sebelumnya, Silakan Refresh Halaman";
        $Sukses = "T";
    } elseif ($status == "O" || $mode == "old") {

        reloadDetailPembelian($temp_id);

        $idbayar = $databukti["idbayar"]; //$CI->input->post("idbayar");
        $bayar   = cekBayar($idbayar);
        // $grandakhir        = $grandtotal + $pajak;
        $grandtotal = $databukti["grandtotal"];
        $pajak = $databukti["pajak"];
        $grandakhir        = $grandtotal + $pajak;
        //  $grandakhir = $databukti["grandakhir"];

        if ($bayar == "TUNAI") {
            $sdhbayar = $grandakhir;
            $blmbayar = 0;
        } else {
            $sdhbayar = 0;
            $blmbayar = $grandakhir;
        }

        $total             = $databukti["total"];
        $potonganpembelian = $databukti["potpembelian"];
        $grandtotal        = $databukti["grandtotal"];
        $ytpajak           = $databukti["ytpajak"];
        $pajak             = $databukti["pajak"];
        //  $grandakhir        = $databukti["grandakhir"];


        $idsuplier = $databukti["idsuplier"];
        $dtsuplier = getInfoSuplier($idsuplier);
        $suplier   = $dtsuplier["kode"] . " - " . $dtsuplier["nama"];

        $forbb["tglposting"] = ($mode == "new") ? date("Y-m-d") : $databukti["modified"];
        $forbb["nobukti"]    = $databukti["nobukti"];
        $forbb["iddivisi"]   = $databukti["iddivisi"];
        $forbb["bulan"]      = $databukti["bulan"];
        $forbb["tahun"]      = $databukti["tahun"];
        $forbb["user"]       = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
        $forbb["isdeleted"]  = 0;
        $forbb["created"]    = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]    = $databukti["temp_id"];
        $forbb["controller"] = "Pembelian"; //$master["controller"];
        $forbb["scope"]      = "hq"; //$master["scope"];
        $forbb["mode"]      = $mode; // date("Y-m-d");

        // Masuk buku Besar

        // echo "BB bulan ".$databukti["bulan"].", tahun ".$databukti["tahun"]."<br>";


        if ($ytpajak == "Y") {
            //1.insert bb pajak
            $bbpajak = $forbb;
            $bbpajak["idakun"]   = getAkunBB("ppnmasukan");
            $bbpajak["dk"]       = "1"; // 1=Debet , 2 = Kredit
            $bbpajak["nominal"]  = $pajak;
            $bbpajak["uraian"]   = "PPN Masukan Pembelian ke Suplier " . $suplier;
            insertBukuBesar($bbpajak);
        }

        //2. bb stok
        // total
        // ppn

        if ($bayar == "TUNAI") {
            //3. kas
            $bbtunai = $forbb;
            $bbtunai["idakun"]   = ($databukti["idakunbayar"] == "") ? getAkunBB("kas")   : $databukti["idakunbayar"];
            $bbtunai["dk"]       = "2"; // 1=Debet , 2 = Kredit
            $bbtunai["nominal"]  = $grandakhir;
            $bbtunai["uraian"]   = "Pembelian ke Suplier " . $suplier;
            insertBukuBesar($bbtunai);
            $status = "C";
        } else {
            //4. hutang dagang
            $bbkredit = $forbb;
            $bbkredit["idakun"]   = getAkunBB("hutDagang");
            $bbkredit["dk"]       = "2"; // 1=Debet , 2 = Kredit
            $bbkredit["nominal"]  = $grandakhir;
            $bbkredit["uraian"]   = "Pembelian ke Suplier " . $suplier;
            insertBukuBesar($bbkredit);
            $status = "I";
        }

        $bbpotongan = $forbb;
        $bbpotongan["idakun"]   = getAkunBB("potonganpembelian");
        $bbpotongan["dk"]       = "2"; // 1=Debet , 2 = Kredit
        $bbpotongan["nominal"]  = $potonganpembelian;
        $bbpotongan["uraian"]   = "Potongan Pembelian ke Suplier " . $suplier;
        insertBukuBesar($bbpotongan);

        // $bbstok["idakun"]   = getAkunBB("persBarang");
        // $bbstok["dk"]       = "1"; // 1=Debet , 2 = Kredit
        // $bbstok["nominal"]  = $dettotal;
        // $bbstok["idbarang"] = $idbarang;
        // $bbstok["hpp"]      = "";
        // $bbstok["harga"]    = $d["harga"];
        // $bbstok["jenis"]    = "beli";

        // 4. masuk akun persediaan barang
        //ini dibuat perulangan aja naknuh gess 
        $detstok = $CI->db->query("select id,idbarang,qty,harga,total,idsatuan 
                                            from $tabeldetail where temp_id=$temp_id and isdeleted=0")->result_array();
        foreach ($detstok as $d) {
            $bbstok = [];
            $bbstok = $forbb;
            $qty    = convMoneyCustom($d["qty"], 0);
            $hargasatuan = convMoneyCustom($d["harga"], 0);
            $dettotal  = $d["total"];
            $idbarang = $d["idbarang"];
            $n = barangShowOne($idbarang);
            $barang = $n["barang"];

            $bbstok["idakun"]   = getAkunBB("persBarang");
            $bbstok["dk"]       = "1"; // 1=Debet , 2 = Kredit
            $bbstok["nominal"]  = $dettotal;
            $bbstok["idbarang"] = $idbarang;
            $bbstok["hpp"]      = "";
            $bbstok["harga"]    = $d["harga"];
            $bbstok["jenis"]    = "beli";

            $ketjumlah = $qty . " @Rp." . $hargasatuan;

            $bbstok["uraian"]   = "Pembelian Stok " . $barang . " (" . $ketjumlah . ") dari Suplier " . $suplier;
            insertBukuBesar($bbstok);
        }

        //    $bbstok = $forbb;
        //    $bbstok["idakun"]   = getAkunBB("persBarang");
        //    $bbstok["dk"]       = "1"; // 1=Debet , 2 = Kredit
        //    $bbstok["nominal"]  = $total;
        //    $bbstok["uraian"]   = "Pembelian ke Suplier ".$suplier;
        //    insertBukuBesar($bbstok);

        // Masuk Log Suplier --> nobuktibeli, nobukti bayar, nominal , cash/kredi

        $logsuplier["idsuplier"]     = $databukti["idsuplier"];
        $logsuplier["buktibeli"]     = $databukti["nobukti"];
        $logsuplier["buktibayar"]    = "";
        $logsuplier["tgl"]           = ($mode == "new") ? date("Y-m-d") : $databukti["tanggal"];
        $logsuplier["iddivisi"]      = $databukti["iddivisi"];
        $logsuplier["total"]         = $total;
        $logsuplier["potongan"]      = $potonganpembelian;
        $logsuplier["pajak"]         = $pajak;
        $logsuplier["grandtotal"]    = $grandakhir;
        $logsuplier["jenis"]         = $bayar; //TUNAI,KREDIT,BAYAR
        $logsuplier["created"]       = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $logsuplier["useri"]         = ($mode == "new") ? $CI->session->userdata("username") : $databukti["useri"];
        $logsuplier["temp_id"]       = $databukti["temp_id"];
        $logsuplier["controller"]    = "Pembelian"; // $master["controller"];
        $logsuplier["scope"]         = "hq"; //$master["scope"];
        $logsuplier["sdhbayar"]      = $sdhbayar;
        $logsuplier["blmbayar"]      = $blmbayar;

        insertLogSuplier($logsuplier);
        

        $nobukti = $databukti["nobukti"];

        $data = [
            "content"      => $CI->db->query("select id,idbarang,qty,harga,idsatuan,'' as ytpaket,'' as idpaket,'' as hpp,temp_id,total,0 as tothpp
                                                                from $tabeldetail where temp_id=$temp_id and isdeleted=0")->result_array(),
            "iddivisi"     => $databukti["iddivisi"],
            "buktiorder"   => "",
            "buktiterima"  => "",
            "buktibeli"    => $nobukti,
            "buktijual"    => "",
            "buktiretur"   => "",
            "buktiopname"  => "",
            "jenis"        => "beli", //'order','retur','stokopname','terima','beli','jual'
            "idsuplier"    => $CI->input->post("idsuplier"),
            "dk"           => "D", // O -> Order, D = Masuk , K = Keluar
            "tgl"          => ($mode == "new") ? tglIndoToSQL($CI->input->post("tglinvoice"), "/") : $databukti["tglinvoice"],
            "time"         => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
            "user"         => $CI->session->userdata("username"),
            "scope"        => "hq",
            "temp_id"      => $databukti["temp_id"],
            "controller"   => "Pembelian",
            "ket" => "Beli Stok dari Suplier $suplier"
        ];

        $bulan = $databukti["bulan"];
        $tahun = $databukti["tahun"];
        sendToLogStok($data, $bulan, $tahun, "t_pembeliandet");

        if ($mode == "new") {
            $CI->db->query("update $tabel set status='$status',total=$total,potonganpembelian=$potonganpembelian,
                                grandtotal=$grandtotal,pajak=$pajak,grandakhir=$grandakhir where temp_id=$temp_id");
        }

        $status = $status;
        $Pesan = "BerhasilPosting";

        $log_input = array(
            "transaksi" => "pembelian",
            "temp_id" => $temp_id,
            "status" => $status,
            "nobukti" => $databukti["nobukti"],
            "modified" => $databukti["modified"],
            "timeretur" => NULL,
            "nobuktiretur" => NULL,
            "temp_idbeli" => 0,
            "sdheksekusi" => 'Y',
            "bulan" => $databukti["bulan"],
            "tahun" => $databukti["tahun"],
            "waktu_eksekusi" => date("Y-m-d H:i:s")
        );
        //save_log_input($log_input);

    }



    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "Status" => $status);

    return $hasil;
}

function postingSerahUang( $temp_id,$mode)
{


    //echo logTime("Start Jual");

    $CI = &get_instance();
    //CEK STATUS SUDAH BUKAN O -> JIKA BELUM -> LANJUT, JIKA SUDAH -> WARNING 
    $tabel = "t_serahuang";
    $tabeldetail = "t_serahuangdet";
    $Sukses = "Y";
    $Status = "";


    $databukti = $CI->db->query("select *,YEAR(modified) as tahun,MONTH(modified) as bulan,date(modified) as tanggal from $tabel where temp_id=$temp_id")->row_array();
    $setoranmanual = $databukti["setoranmanual"];
    $status = $databukti["status"];

    if (($status == "C" || $status == "I") && $mode == "new") {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }

    if ($mode == "new") {
        if ($Sukses == "Y") { // cek sdh ada detail belum
            $ky2 = $CI->db->query("select * from $tabel where temp_id=$temp_id and isdeleted=0 ")->row_array();
            $statusnow = $ky2["status"];
            if ($statusnow != "O") {
                $Sukses = "T";
                $Pesan = "Gagal Posting, Penjualan sudah diposting";
            }
        }
    }

    if($Sukses == "Y"){
        //cek foto 
        $foto = $databukti["foto"];
        if($foto==""){
            $Sukses = "T";
            $Pesan  = "Belum Upload Foto";
        }
    }
    

    if($setoranmanual <= 0){
        $Sukses = "T";
        $Pesan  = "Nominal Setoran Wajib di isi";
    }


    if ($Sukses == "Y") {
        // TODO Update Detail
        // $CI->db->query("update $tabeldetail set status='C' where temp_id=$temp_id and isdeleted=0");

       
        $grandakhir        = $databukti["grandakhir"];

        // TODO FOR BB
        $forbb["tglposting"] = ($mode == "new") ? date("Y-m-d") : $databukti["tanggal"];
        $forbb["nobukti"] = $databukti["nobukti"];
        $forbb["iddivisi"] = $databukti["idsales_asdivisi"];
        $forbb["bulan"]      = $databukti["bulan"];
        $forbb["tahun"]      = $databukti["tahun"];
        $forbb["user"] = $databukti["usere"];
        $forbb["isdeleted"] = 0;
        $forbb["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"] = $databukti["temp_id"];
        $forbb["temp_idbeli"] = 0;
        $forbb["controller"] = "Setoruang";
        $forbb["scope"] = "hq";
        $forbb["mode"]      = $mode; // date("Y-m-d");
        $forbb["jenis"]      = "jual"; // date("Y-m-d");


        if ($Sukses == "Y") {
            // TODO PENJUALAN  -.> HPP


        $dtdetail = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0")->result_array();
        foreach($dtdetail as $dt){
            $idjual = $dt["idjual"];
            $idpelanggan = $dt["idpelanggan"];
            $dtpelanggan = getInfoToko($idpelanggan);
            $namapelanggan = $dtpelanggan["data"]["nama"];
            $total = $dt["total"];
            $nobuktijual = $dt["nobukti"];

            $akunbayar          = getAkunBB("kaspenjualansales");
            $bbbayar            = $forbb;
            $bbbayar["idakun"]  = $akunbayar;
            $bbbayar["dk"]      = "2"; // 1=Debet , 2 = Kredit
            $bbbayar["nominal"] = $total;
            $bbbayar["uraian"]  = "Setor Uang Penjualan $nobuktijual dari Pelanggan " . $namapelanggan;
            insertBukuBesar($bbbayar);

            $akunbayar          = getAkunBB("kaskantor");
            $bbterima            = $forbb;
            $bbterima["idakun"]  = $akunbayar;
            $bbterima["dk"]      = "1"; // 1=Debet , 2 = Kredit
            $bbterima["nominal"] = $total;
            $bbterima["uraian"]  = "Terima Setor Uang Penjualan $nobuktijual dari Pelanggan " . $namapelanggan;
            insertBukuBesar($bbterima);

            $CI->db->query("update t_penjualanproduk set ytsdhsetor='C' where id='$idjual'");

        }
            $up = array("status" => "C");
            $CI->db->where("temp_id",$temp_id);
            $CI->db->update("$tabel",$up);
            //,"sdhbayarjasaorang"=>"O","sdhbayarbon"=>"O","sdhbayarspv"=>"O","sdhbayarkantor"=>"O"

            $Pesan = "Berhasil";
            $Sukses = "Y";
            $Status = "C";

        }
        // TODO Log Pelanggan

    }

    $hasil = array("Pesan" => $Pesan, "Sukses" => $Sukses,"Status"=>$Status);
    return $hasil;
}
function postingPenjualanProduk($Sukses, $temp_id, $mode)
{


    //echo logTime("Start Jual");

    $CI = &get_instance();
    //CEK STATUS SUDAH BUKAN O -> JIKA BELUM -> LANJUT, JIKA SUDAH -> WARNING 
    $tabel = "t_penjualanproduk";
    $tabeldetail = "t_penjualanprodukdet";
    $Sukses = "Y";

    $rekapTotal = rekapTotalPenjualan($tabel, $tabeldetail, $temp_id);
    //echo logTime("rekapTotalPenjualan-end");
    $sdhbayar = $rekapTotal["sdhbayar"];
    $blmbayar = $rekapTotal["blmbayar"];


    $databukti = $CI->db->query("select *,YEAR(modified) as tahun,MONTH(modified) as bulan,date(modified) as tanggal from $tabel where temp_id=$temp_id")->row_array();
    $status = $databukti["status"];
    $idtoko = $databukti["idpelanggan"];


    if (($status == "C" || $status == "I") && $mode == "new") {
        return array("Sukses" => "T", "Pesan" => "Bukti Sudah diposting sebelumnya, Refresh Halaman", "status" => $status);
    }

    $datadetailpaket = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 and ytpaket='Y'")->result_array();

    $idsales_asdivisi = $databukti["idsales_asdivisi"];

    //data pelanggan
    $idpelanggan = $databukti["idpelanggan"];
    //echo logTime("getInfoPelanggan");
    $dtpelanggan = getInfoToko($idtoko); //getInfoPelanggan($idpelanggan);
    //echo logTime("getInfoPelanggan-end");
    $pelanggan = $dtpelanggan["data"]["kode"] . " - " . $dtpelanggan["data"]["nama"];

    $idbayar        = $databukti["idbayar"]; //$CI->input->post("idbayar");
    //echo logTime("cekBayar");
    $bayar          = cekBayar($idbayar);
    //echo logTime("cekBayar-end");

    //cek Jatuh Tempo Pelanggan. 

    //cek status masih O ndak?

    // if ($mode == "new") {
        if ($Sukses == "Y") { // cek sdh ada detail belum
            $ky2 = $CI->db->query("select * from $tabel where temp_id=$temp_id and isdeleted=0 ")->row_array();
            $statusnow = $ky2["status"];
            if ($statusnow != "O") {
                $Sukses = "T";
                $Pesan = "Gagal Posting, Penjualan sudah diposting";
            }
        }
    // }

    if($Sukses == "Y"){
        //cek foto 
        $foto = $databukti["foto"];
        if($foto==""){
            $Sukses = "T";
            $Pesan  = "Belum Upload Foto";
        }
    }

    //


    if ($Sukses == "Y") {
        // TODO Update Detail
        $CI->db->query("update $tabeldetail set status='C' where temp_id=$temp_id and isdeleted=0");

        //TODO default variable

        $ytpajak        = $databukti["ytpajak"];

        $total          = $databukti["total"];
        $totalbarang    = $databukti["totalbarang"];
        $totalbarangbon = $databukti["totalbarangbon"];
        $totaljasa      = $databukti["totaljasa"];
        $totaljasaorang = $databukti["totaljasaorang"];
        $nobukti        = $databukti["nobukti"];

        $potonganpenjualan = $databukti["potonganpenjualan"];
        $service_charge    = $databukti["service_charge"];
        $pajak             = $databukti["pajak"];
        $grandtotal        = $databukti["grandtotal"];
        $ongkoskirim       = $databukti["ongkoskirim"];
        $ongkospotong      = $databukti["ongkospotong"];
        $grandakhir        = $databukti["grandakhir"];

        // TODO FOR BB
        $forbb["tglposting"] = ($mode == "new") ? date("Y-m-d") : $databukti["tanggal"];
        $forbb["nobukti"] = $databukti["nobukti"];
        $forbb["iddivisi"] = $databukti["idsales_asdivisi"];
        $forbb["bulan"]      = $databukti["bulan"];
        $forbb["tahun"]      = $databukti["tahun"];
        $forbb["user"] = $databukti["usere"];
        $forbb["isdeleted"] = 0;
        $forbb["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"] = $databukti["temp_id"];
        $forbb["temp_idbeli"] = 0;
        $forbb["controller"] = "Penjualanproduk";
        $forbb["scope"] = "hq";
        $forbb["mode"]      = $mode; // date("Y-m-d");
        $forbb["jenis"]      = "jual"; // date("Y-m-d");


        $akunbayar = getAkunBB("kaspenjualansales");
        $bbbayar = $forbb;
        $bbbayar["idakun"] = $akunbayar;
        $bbbayar["dk"] = "1"; // 1=Debet , 2 = Kredit
        $bbbayar["nominal"] = $grandakhir;
        $bbbayar["uraian"] = "Penjualan $nobukti ke Pelanggan " . $pelanggan;
        insertBukuBesar($bbbayar);


        $bbbarang = $forbb;
        $bbbarang["idakun"] = getAkunBB("penjualan");
        $bbbarang["dk"] = "2"; // 1=Debet , 2 = Kredit
        $bbbarang["nominal"] = $totalbarang;
        $bbbarang["uraian"] = "Penjualan $nobukti Barang ke Pelanggan " . $pelanggan;
        insertBukuBesar($bbbarang);


        $setHpp = UpdateHPPBarangProduk($tabeldetail, $temp_id, $databukti["idsales_asdivisi"]);
        //echo logTime("UpdateHPPBarang-end");

        $Sukses = $setHpp["Sukses"];
        $Pesan = $setHpp["Pesan"];

        if ($Sukses == "Y") {
            // TODO PENJUALAN  -.> HPP
            $toStok = [
                "content" => $CI->db->query("select id,idbarang,qty,harga,idsatuan,ytpaket,idpaket,temp_id,total,tothpp from $tabeldetail where temp_id=$temp_id
                                             and isdeleted=0 and jenisitem='barang'")->result_array(),
                "iddivisi" => $databukti["idsales_asdivisi"],
                "buktiorder" => "",
                "buktiterima" => "",
                "buktibeli" => "",
                "buktijual" => "$nobukti",
                "buktiretur" => "",
                "buktiopname" => "",
                "jenis" => "jual", //'order','retur','stokopname','terima','beli','jual'
                "idpelanggan" => $databukti["idpelanggan"],
                "dk" => "K", // O -> Order, D = Masuk , K = Keluar
                "tgl" => $databukti["tglinvoice"],
                "time" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
                "user" => $databukti["usere"],
                "scope" => "hq",
                "temp_id" => $databukti["temp_id"],
                "controller" => "Penjualanproduk",
                "ket" => "Jual ke Pelanggan $pelanggan"
            ];

            $bulan = $databukti["bulan"];
            $tahun = $databukti["tahun"];
            //echo logTime("sendToLogStok");
            sendToLogStok($toStok, $bulan, $tahun, $tabeldetail);
            //update barang
          
            $logpelanggan["idpelanggan"] = $databukti["idpelanggan"];
            $logpelanggan["buktijual"] = $databukti["nobukti"];
            $logpelanggan["buktibayar"] = "";
            $logpelanggan["tgl"] = $databukti["tglinvoice"];
            $logpelanggan["iddivisi"] = $databukti["idsales_asdivisi"];
            $logpelanggan["total"] = $total;
            $logpelanggan["pajak"] = $pajak;
            $logpelanggan["grandtotal"] = $grandakhir;
            $logpelanggan["jenis"] = $bayar; //TUNAI,KREDIT,BAYAR
            $logpelanggan["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
            $logpelanggan["useri"] = $databukti["useri"];
            $logpelanggan["temp_id"] = $databukti["temp_id"];
            $logpelanggan["controller"] = "Penjualanproduk";
            $logpelanggan["scope"] = "hq";
            $logpelanggan["sdhbayar"] = $sdhbayar;
            $logpelanggan["blmbayar"] = $blmbayar;

            //echo logTime("insertLogPelanggan");
            insertLogPelanggan($logpelanggan);
            //echo logTime("insertLogPelanggan-end");

            $up = array("status" => "C", "ytsdhsetor" => "O", "timeposting" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["timeposting"]);
            //,"sdhbayarjasaorang"=>"O","sdhbayarbon"=>"O","sdhbayarspv"=>"O","sdhbayarkantor"=>"O"

            if ($mode == "new") {
                $CI->db->where("temp_id", $temp_id);
                $CI->db->update("$tabel", $up);

                $CI->db->query("update $tabeldetail set sdhbayarbon='O' where jenisitem='kitchen' and temp_id='$temp_id' and isdeleted=0");
                $CI->db->query("update $tabeldetail set sdhbayarjasaorang='O',sdhbayarspv='O',sdhbayarkantor='O' where jenisitem='lc'
                                    and temp_id='$temp_id' and isdeleted=0");
            }
            $Pesan = "Berhasil";
            $Sukses = "Y";

        }
        // TODO Log Pelanggan

    }

    if ($Sukses == "T") {
    }

    $hasil = array("Pesan" => $Pesan, "Sukses" => $Sukses);
    return $hasil;
}

function postingJualProduk_old($temp_id, $mode)
{
    //cek sdh ada detail belum.
    $CI = &get_instance();

    // echo "masuk detail posting";

    
    $tabel = "t_penjualanproduk";
    $tabeldetail = "t_penjualanprodukdet";
    $Sukses = "Y";
    $Pesan = "Awal";


    $databukti = $CI->db->query("select *,YEAR(modified) as tahun,
                                MONTH(modified) as bulan,date(modified) as tanggal,
                                ifnull(potonganpembelian,0) as potpembelian from $tabel where temp_id=$temp_id")->row_array();

    $idsales_asdivisi = $databukti["idsales_asdivisi"];

    $status = $databukti["status"];

        $grandtotal = $databukti["grandtotal"];
        $pajak = $databukti["pajak"];
        $grandakhir        = $grandtotal + $pajak;
        //  $grandakhir = $databukti["grandakhir"];

       

        $total             = $databukti["total"];
        $potonganpembelian = $databukti["potpembelian"];
        $grandtotal        = $databukti["grandtotal"];
        $ytpajak           = $databukti["ytpajak"];
        $pajak             = $databukti["pajak"];
        //  $grandakhir        = $databukti["grandakhir"];


        $idsuplier = $databukti["idsuplier"];
        $dtsuplier = getInfoToko($idsuplier);
        $suplier   = $dtsuplier["data"]["kode"] . " - " . $dtsuplier["data"]["nama"];

        $forbb["tglposting"] = ($mode == "new") ? date("Y-m-d") : $databukti["modified"];
        $forbb["nobukti"]    = $databukti["nobukti"];
        $forbb["iddivisi"]   = $idsales_asdivisi;
        $forbb["bulan"]      = $databukti["bulan"];
        $forbb["tahun"]      = $databukti["tahun"];
        $forbb["user"]       = $databukti["usere"];
        $forbb["isdeleted"]  = 0;
        $forbb["created"]    = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]    = $databukti["temp_id"];
        $forbb["controller"] = "Penjualanproduk"; //$master["controller"];
        $forbb["scope"]      = "hq"; //$master["scope"];
        $forbb["mode"]       = $mode; // date("Y-m-d");


      
        

        $logsuplier["idsuplier"]     = $databukti["idsuplier"];
        $logsuplier["buktibeli"]     = $databukti["nobukti"];
        $logsuplier["buktibayar"]    = "";
        $logsuplier["tgl"]           = ($mode == "new") ? date("Y-m-d") : $databukti["tanggal"];
        $logsuplier["iddivisi"]      = $databukti["iddivisi"];
        $logsuplier["total"]         = $total;
        $logsuplier["potongan"]      = $potonganpembelian;
        $logsuplier["pajak"]         = $pajak;
        $logsuplier["grandtotal"]    = $grandakhir;
        $logsuplier["jenis"]         = "TUNAI"; //TUNAI,KREDIT,BAYAR
        $logsuplier["created"]       = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $logsuplier["useri"]         = $databukti["useri"];
        $logsuplier["temp_id"]       = $databukti["temp_id"];
        $logsuplier["controller"]    = "Penjualanproduk"; // $master["controller"];
        $logsuplier["scope"]         = "hq"; //$master["scope"];
        $logsuplier["sdhbayar"]      = $grandakhir;
        $logsuplier["blmbayar"]      = 0;

        insertLogSuplier($logsuplier);
        

        $nobukti = $databukti["nobukti"];

        $data = [
            "content"      => $CI->db->query("select id,idbarang,qty,harga,idsatuan,'' as ytpaket,'' as idpaket,'' as hpp,temp_id,total,0 as tothpp
                                                                from $tabeldetail where temp_id=$temp_id and isdeleted=0")->result_array(),
            "iddivisi"     => $idsales_asdivisi,
            "buktiorder"   => "",
            "buktiterima"  => "",
            "buktibeli"    => "",
            "buktijual"    => $nobukti,
            "buktiretur"   => "",
            "buktiopname"  => "",
            "jenis"        => "jual", //'order','retur','stokopname','terima','beli','jual'
            "idsuplier"    => $databukti["idsuplier"],
            "dk"           => "K", // O -> Order, D = Masuk , K = Keluar
            "tgl"          => $databukti["tglinvoice"],
            "time"         => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
            "user"         => $CI->session->userdata("username"),
            "scope"        => "hq",
            "temp_id"      => $databukti["temp_id"],
            "controller"   => "Penjualanproduk",
            "ket"          => "Jual Stok ke Toko $suplier"
        ];

        $bulan = $databukti["bulan"];
        $tahun = $databukti["tahun"];

        sendToLogStok($data, $bulan, $tahun, "t_penjualanprodukdet");

        $detbarang = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and
        isdeleted=0 and jenisitem='barang'")->result_array();

        foreach ($detbarang as $dj) {
            $idbarang = $dj["idbarang"];
            $dz = barangShowOne($idbarang);
            $namabarang = $dz["justbarang"];
            $nominalhpp = $dj["hpp"];
            $nominalharga = $dj["harga"];
            $qty = $dj["qty"];
            $totalwoy = floatval($nominalharga) * floatval($qty);
            $ket = "Penjualan $nobukti $namabarang ke $suplier Qty : " . convMoneyCustom($qty, 0);

            $bbkasjual = $forbb;
            $bbkasjual["idakun"] = getAkunBB("kaspenjualansales");
            $bbkasjual["dk"] = "1"; // 1=Debet , 2 = Kredit
            $bbkasjual["nominal"] = $totalwoy;
            $bbkasjual["uraian"] = $ket;
            $bbkasjual["idbarang"] = $idbarang;
            $bbkasjual["hpp"] = $nominalhpp;
            $bbkasjual["harga"] = $nominalharga;
            $bbkasjual["jenis"] = "jual";

            insertBukuBesar($bbkasjual);
        }
        if ($mode == "new") {
            $CI->db->query("update $tabel set status='C',total=$total,potonganpembelian=$potonganpembelian,
                                grandtotal=$grandtotal,pajak=$pajak,grandakhir=$grandakhir where temp_id=$temp_id");
        }
        $status = $status;
        $Pesan = "BerhasilPosting";

    

    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "Status" => $status);

    return $hasil;
}

function postingBeliProduk($temp_id, $mode)
{
    //cek sdh ada detail belum.
    $CI = &get_instance();

    // echo "masuk detail posting";

    
    $tabel = "t_pembelianproduk";
    $tabeldetail = "t_pembelianprodukdet";
    $Sukses = "Y";
    $Pesan = "Awal";


    $databukti = $CI->db->query("select *,YEAR(modified) as tahun,
                                MONTH(modified) as bulan,date(modified) as tanggal,
                                ifnull(potonganpembelian,0) as potpembelian from $tabel where temp_id=$temp_id")->row_array();

    $idsales_asdivisi = $databukti["idsales_asdivisi"];

    $status = $databukti["status"];
    if ($status != "O" && $mode == "new") {

        $Pesan = "Gagal, Sudah diposting sebelumnya, Silakan Refresh Halaman";
        $Sukses = "T";
    } elseif ($status == "O" || $mode == "old") {

       
        $grandtotal = $databukti["grandtotal"];
        $pajak = $databukti["pajak"];
        $grandakhir        = $grandtotal + $pajak;
        //  $grandakhir = $databukti["grandakhir"];


        if($Sukses == "Y"){
            //cek foto 
            $foto = $databukti["foto"];
            if($foto==""){
                $Sukses = "T";
                $Pesan  = "Belum Upload Foto";
            }
        }
    
       

        if($Sukses == "Y"){
            $total             = $databukti["total"];
        $potonganpembelian = $databukti["potpembelian"];
        $grandtotal        = $databukti["grandtotal"];
        $ytpajak           = $databukti["ytpajak"];
        $pajak             = $databukti["pajak"];
        //  $grandakhir        = $databukti["grandakhir"];


        $idsuplier = $databukti["idsuplier"];
        $dtsuplier = getInfoToko($idsuplier);
        $suplier   = $dtsuplier["data"]["kode"] . " - " . $dtsuplier["data"]["nama"];

        $forbb["tglposting"] = ($mode == "new") ? date("Y-m-d") : $databukti["modified"];
        $forbb["nobukti"]    = $databukti["nobukti"];
        $forbb["iddivisi"]   = $idsales_asdivisi;
        $forbb["bulan"]      = $databukti["bulan"];
        $forbb["tahun"]      = $databukti["tahun"];
        $forbb["user"]       = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
        $forbb["isdeleted"]  = 0;
        $forbb["created"]    = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]    = $databukti["temp_id"];
        $forbb["controller"] = "Pembelianproduk"; //$master["controller"];
        $forbb["scope"]      = "hq"; //$master["scope"];
        $forbb["mode"]      = $mode; // date("Y-m-d");

        

        $logsuplier["idsuplier"]     = $databukti["idsuplier"];
        $logsuplier["buktibeli"]     = $databukti["nobukti"];
        $logsuplier["buktibayar"]    = "";
        $logsuplier["tgl"]           = ($mode == "new") ? date("Y-m-d") : $databukti["tanggal"];
        $logsuplier["iddivisi"]      = $databukti["iddivisi"];
        $logsuplier["total"]         = $total;
        $logsuplier["potongan"]      = $potonganpembelian;
        $logsuplier["pajak"]         = $pajak;
        $logsuplier["grandtotal"]    = $grandakhir;
        $logsuplier["jenis"]         = "TUNAI"; //TUNAI,KREDIT,BAYAR
        $logsuplier["created"]       = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $logsuplier["useri"]         = ($mode == "new") ? $CI->session->userdata("username") : $databukti["useri"];
        $logsuplier["temp_id"]       = $databukti["temp_id"];
        $logsuplier["controller"]    = "Pembelianproduk"; // $master["controller"];
        $logsuplier["scope"]         = "hq"; //$master["scope"];
        $logsuplier["sdhbayar"]      = $grandakhir;
        $logsuplier["blmbayar"]      = 0;

        insertLogSuplier($logsuplier);
        

        $nobukti = $databukti["nobukti"];

        $data = [
            "content"      => $CI->db->query("select id,idbarang,qty,harga,idsatuan,'' as ytpaket,'' as idpaket,'' as hpp,temp_id,total,0 as tothpp
                                                                from $tabeldetail where temp_id=$temp_id and isdeleted=0")->result_array(),
            "iddivisi"     => $idsales_asdivisi,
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
            "time"         => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
            "user"         => $CI->session->userdata("username"),
            "scope"        => "hq",
            "temp_id"      => $databukti["temp_id"],
            "controller"   => "Pembelianproduk",
            "ket"          => "Beli Stok dari Distributor $suplier"
        ];

        $bulan = $databukti["bulan"];
        $tahun = $databukti["tahun"];

        sendToLogStok($data, $bulan, $tahun, "t_pembelianprodukdet");

        if ($mode == "new") {
            $CI->db->query("update $tabel set status='C',total=$total,potonganpembelian=$potonganpembelian,
                                grandtotal=$grandtotal,pajak=$pajak,grandakhir=$grandakhir where temp_id=$temp_id");
        }

        $status = $status;
        $Pesan = "BerhasilPosting";
        }

    }

    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "Status" => $status);

    return $hasil;
}
function postingKembaliProduk($temp_id, $mode)
{
    //cek sdh ada detail belum.
    $CI = &get_instance();

    // echo "masuk detail posting";

    
    $tabel = "t_pengembalianproduk";
    $tabeldetail = "t_pengembalianprodukdet";
    $Sukses = "Y";
    $Pesan = "Awal";


    $databukti = $CI->db->query("select *,YEAR(modified) as tahun,
                                MONTH(modified) as bulan,date(modified) as tanggal,
                                ifnull(potonganpembelian,0) as potpembelian from $tabel where temp_id=$temp_id")->row_array();

    // echo $CI->db->last_query();
    $idsales_asdivisi = $databukti["idsales_asdivisi"];

    $status = $databukti["status"];
    if ($status != "O" && $mode == "new") {

        $Pesan = "Gagal, Sudah diposting sebelumnya, Silakan Refresh Halaman";
        $Sukses = "T";
    } elseif ($status == "O" || $mode == "old") {


        if($Sukses == "Y"){
            //cek foto 
            $foto = $databukti["foto"];
            if($foto==""){
                $Sukses = "T";
                $Pesan  = "Belum Upload Foto";
            }
        }

       
        if($Sukses == "Y"){
            $grandtotal = $databukti["grandtotal"];
        $pajak = $databukti["pajak"];
        $grandakhir        = $grandtotal + $pajak;
        //  $grandakhir = $databukti["grandakhir"];

       

        $total             = $databukti["total"];
        $potonganpembelian = $databukti["potpembelian"];
        $grandtotal        = $databukti["grandtotal"];
        $ytpajak           = $databukti["ytpajak"];
        $pajak             = $databukti["pajak"];
        //  $grandakhir        = $databukti["grandakhir"];


        // $idsuplier = $databukti["idsuplier"];
        // $dtsuplier = getInfoToko($idsuplier);
        // $suplier   = $dtsuplier["data"]["kode"] . " - " . $dtsuplier["data"]["nama"];

        $forbb["tglposting"] = ($mode == "new") ? date("Y-m-d") : $databukti["modified"];
        $forbb["nobukti"]    = $databukti["nobukti"];
        $forbb["iddivisi"]   = $idsales_asdivisi;
        $forbb["bulan"]      = $databukti["bulan"];
        $forbb["tahun"]      = $databukti["tahun"];
        $forbb["user"]       = $databukti["usere"];
        $forbb["isdeleted"]  = 0;
        $forbb["created"]    = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]    = $databukti["temp_id"];
        $forbb["controller"] = "Pengembalianproduk"; //$master["controller"];
        $forbb["scope"]      = "hq"; //$master["scope"];
        $forbb["mode"]        = $mode; // date("Y-m-d");


        $nobukti = $databukti["nobukti"];
        $data = [
            "content"      => $CI->db->query("select id,idbarang,qty,harga,idsatuan,'' as ytpaket,'' as idpaket,'' as hpp,temp_id,total,0 as tothpp
                                                                from $tabeldetail where temp_id=$temp_id and isdeleted=0")->result_array(),
            "iddivisi"     => $idsales_asdivisi,
            "buktiorder"   => "",
            "buktiterima"  => "",
            "buktibeli"    => "",
            "buktijual"    => "",
            "buktireturbeli"   => "$nobukti",
            "buktiopname"  => "",
            "jenis"        => "returbeli", //'order','retur','stokopname','terima','beli','jual'
            "idsuplier"    => "",//$CI->input->post("idsuplier"),
            "dk"           => "K", // O -> Order, D = Masuk , K = Keluar
            "tgl"          => $databukti["tglinvoice"],
            "time"         => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
            "user"         => $CI->session->userdata("username"),
            "scope"        => "hq",
            "temp_id"      => $databukti["temp_id"],
            "controller"   => "Pengembalianproduk",
            "ket"          => "Pengembalian Produk ke Distributor"
        ];

        $bulan = $databukti["bulan"];
        $tahun = $databukti["tahun"];

        sendToLogStok($data, $bulan, $tahun, "$tabeldetail");

        if ($mode == "new") {
            $CI->db->query("update $tabel set status='C',total=$total,potonganpembelian=$potonganpembelian,
                                grandtotal=$grandtotal,pajak=$pajak,grandakhir=$grandakhir where temp_id=$temp_id");
        }

        $status = $status;
        $Pesan = "BerhasilPosting";
        }

    }

    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "Status" => $status);

    return $hasil;
}


function getNeraca($bulan, $tahun)
{
    $CI = &get_instance();
    //dapetin nilai laba rugi dulu

    $detpasiva = $CI->db->query("SELECT 
                                sum(e.s_akhir) as lrpasiva
                                FROM m_akun a LEFT JOIN m_urutbb b 
                                ON b.id=a.idurut 
                                LEFT JOIN m_kategoribb c 
                                ON c.id=b.idkat 
                                LEFT JOIN m_ap d 
                                ON d.id=a.idap 
                                LEFT JOIN bb_bulanan e 
                                on a.id=e.idakun
                                WHERE a.isdeleted = 0 and c.idlr=1 and c.idap='P' and e.bulan='$bulan' and e.tahun='$tahun'")->row_array();

    $detaktiva = $CI->db->query("SELECT 
                                sum(e.s_akhir) as lraktiva
                                FROM m_akun a LEFT JOIN m_urutbb b 
                                ON b.id=a.idurut 
                                LEFT JOIN m_kategoribb c 
                                ON c.id=b.idkat 
                                LEFT JOIN m_ap d 
                                ON d.id=a.idap 
                                LEFT JOIN bb_bulanan e 
                                on a.id=e.idakun
                                WHERE a.isdeleted = 0 and c.idlr=1 and c.idap='A' and e.bulan='$bulan' and e.tahun='$tahun'")->row_array();

    $lrpasiva = $detpasiva["lrpasiva"];
    $lraktiva = $detaktiva["lraktiva"];
    $nilailr = $lrpasiva - $lraktiva;

    $forbb["idakun"]     = getAkunBB("labarugiberjalan");
    $forbb["iddivisi"]   = $CI->session->userdata("iddivisi");
    $forbb["bulan"]      = intval($bulan);
    $forbb["tahun"]      = intval($tahun);
    $CI->db->where($forbb);
    $ada = $CI->db->get("bb_bulanan");
    $forbb["modified"]   = date("Y-m-d H:i:s");
    $forbb["s_awal"]     = 0;
    $forbb["debet"]      = 0;
    $forbb["kredit"]     = $nilailr;
    $forbb["s_akhir"]    = $nilailr;


    if ($ada->num_rows() == 0) {
        $CI->db->set('id', 'UUID()', FALSE);
        $CI->db->insert("bb_bulanan", $forbb);
    } else {
        $x = $ada->row_array();
        $idbb = $x["id"];
        $CI->db->where("id", $idbb);
        $CI->db->update("bb_bulanan", $forbb);
    }

    $aktiva = $CI->db->query("SELECT 
            sum(e.s_akhir) as nominal
            FROM m_akun a LEFT JOIN m_urutbb b 
            ON b.id=a.idurut 
            LEFT JOIN m_kategoribb c 
            ON c.id=b.idkat 
            LEFT JOIN m_ap d 
            ON d.id=a.idap 
            LEFT JOIN bb_bulanan e 
            on a.id=e.idakun
            WHERE a.isdeleted = 0 and c.idlr=2 and c.idap='A' and e.bulan='$bulan' and e.tahun='$tahun'")->row_array();
    $nilaiAktiva = $aktiva["nominal"];

    $pasiva = $CI->db->query("SELECT 
            sum(e.s_akhir) as nominal
            FROM m_akun a LEFT JOIN m_urutbb b 
            ON b.id=a.idurut 
            LEFT JOIN m_kategoribb c 
            ON c.id=b.idkat 
            LEFT JOIN m_ap d 
            ON d.id=a.idap 
            LEFT JOIN bb_bulanan e 
            on a.id=e.idakun
            WHERE a.isdeleted = 0 and c.idlr=2 and c.idap='P' and e.bulan='$bulan' and e.tahun='$tahun'")->row_array();
    $nilaipasiva = $pasiva["nominal"];

    if ($nilaiAktiva == $nilaipasiva) {
        $balance = "Ya";
    } else {
        $balance = "Tidak";
    }

    $hasil = array("LR" => $nilailr, "Aktiva" => $nilaiAktiva, "Pasiva" => $nilaipasiva, "Balance" => $balance);
    return $hasil;
}

function save_log_input($data)
{
    // $CI = &get_instance();

    // $bulan = $data["bulan"];
    // $tahun = $data["tahun"];
    // $temp_id = $data["temp_id"];
    // $transaksi = $data["transaksi"];


    // $neraca = getNeraca($bulan, $tahun);
    // //$hasil = array("LR"=>convMoneyCustom($nilailr,2),"Aktiva"=>convMoneyCustom($nilaiAktiva,2),"Pasiva"=>convMoneyCustom($nilaipasiva,2),"Balance"=>$balance);
    // $labarugi = $neraca["LR"];
    // $aktiva = $neraca["Aktiva"];
    // $pasiva = $neraca["Pasiva"];
    // $balance = $neraca["Balance"];

    // $datetime = date("Y-m-d H:i:s");
    // //test



    // $detjual = getJualHPP($temp_id, $transaksi);
    // //   print_r($detjual);
    // //$hasil = array("nominaljual"=>$nominaljual,"nominalhpp"=>$nominalhpp,"laba"=>$laba);
    // $nominaljual =  $detjual["nominaljual"];
    // $nominalhpp = $detjual["nominalhpp"];
    // $laba = $detjual["laba"];
    // $ongkir = $detjual["ongkir"];
    // $ongpot = $detjual["ongpot"];
    // $potjual = $detjual["potjual"];

    // $data["labarugi"] = $labarugi;
    // $data["aktiva"] = $aktiva;
    // $data["pasiva"] = $pasiva;
    // $data["balance"] = $balance;
    // $data["nominaljual"] = $nominaljual;
    // $data["nominalhpp"] = $nominalhpp;
    // $data["laba"] = $laba;
    // $data["ongkir"] = $ongkir;
    // $data["ongpot"] = $ongpot;
    // $data["potjual"] = $potjual;


    // $idakunpersediaan = getAkunBB("persBarang");
    // $stokBB = getSaldo($idakunpersediaan, $bulan, $tahun);
    // $saldoStokBB = $stokBB["s_akhir"];
    // // echo "disini ges";
    // $saldoStokFisik = getNilaiStok($bulan, $tahun);
    // $selisihstok = $saldoStokFisik - $saldoStokBB;
    // $stokbukubesar =  $saldoStokBB;

    // // echo "ai here";
    // $stokfisik     = getNilaiStok($bulan, $tahun);

    // if ($selisihstok > 1) {
    //     $Sukses = "T";
    //     $Pesan  = "Nominal Stok tidak sama";
    //     $ytselisihstok = "Y";
    // } else {
    //     $ytselisihstok = "T";
    // }

    // $data["stokbukubesar"] = $stokbukubesar;
    // $data["stokfisik"] = $stokfisik;
    // $data["ytselisihstok"] = $ytselisihstok;



    // $CI->db->insert("log_input", $data);
    // return $data;
}
