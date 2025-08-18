<?php

function barangShowOneOutlet($idbarang)
{
    $CI = &get_instance();
    $query = "SELECT a.id,CONCAT(a.kode,' - ',a.nama) AS barang,a.nama as justbarang,b.satuan,idsatuan,idkategori,idtype FROM m_barang a left join m_satuanbarang b on a.idsatuan=b.id
    WHERE a.isdeleted=0 and a.id='$idbarang'";
    $hasil = $CI->db->query($query)->row_array();
    return $hasil;
}


function insertLogOutlet($data)
{
    $CI = &get_instance();
    $CI->db->set('id', 'UUID()', false);
    $CI->db->insert("log_outlet", $data);
}

function rekapTotalPenjualanKantorKeOutlet($tabelmaster, $tabeldetail, $temp_id)
{

    // //echo logTime("Rekap Total Jual");
    $CI = &get_instance();
    $c1 = $CI->db->query("select ytpajak,ifnull(ongkoskirim,0) as ongkir,ifnull(potonganpenjualan,0) as pot,
                         idbayar,ifnull(inputbayar,0) as inputbayar,ifnull(kembalian,0) as kembalian, ifnull(ongkospotong,0) as ongkospotong,
                          idoutlet from $tabelmaster where temp_id=$temp_id");
    $cp = $c1->num_rows();
    if ($cp == 0) {
        $ytpajak = "T";
    } else {
        $kj = $c1->row_array();
        $ytpajak = $kj["ytpajak"];
    }

    $su      = $CI->db->query("select ifnull(sum(total),0) as total from $tabeldetail where temp_id=$temp_id and isdeleted=0");
    $totaljasaorang = sumJenisItem($tabeldetail, $temp_id, "lc");

    if ($su->num_rows() > 0) {
        $suk   = $su->row_array();
        $total = $suk["total"] - $totaljasaorang;
    }

    $dmaster           = $c1->row_array();
    $potonganpenjualan = $dmaster["pot"];


    $dpp = $total - $potonganpenjualan;

    //cek ketentuan input 
    $ketentuan_input = getKetentuanInput();

    $input_service_charge = $ketentuan_input["service_charge"];
    $adaservice_charge = $ketentuan_input["adaservice_charge"];
    $adaongkir = $ketentuan_input["adaongkir"];
    $adaongkir = $ketentuan_input["adaongkir"];
    $adaongkospotong = $ketentuan_input["ytongkospotong"];
    $adapotongan = $ketentuan_input["adapotongan"];

    //lc



    if ($adaservice_charge == "Y" && $input_service_charge != "0") {
        $service_charge = (floatval($input_service_charge) * floatval($dpp)) / 100;
    } else {
        $service_charge = 0;
    }


    if ($ytpajak == "Y") {
        $pajak = (10 / 100) * $dpp;
    } else {
        $pajak = 0;
    }

    $ongkoskirim       = $dmaster["ongkir"];
    $ongkospotong       = $dmaster["ongkospotong"];
    $grandtotal        = $dpp + $pajak;
    $grandakhir        = $grandtotal + $ongkoskirim + $ongkospotong  + $service_charge + $totaljasaorang;
    $terbilang         = ucwords(strtolower(terbilang($grandakhir)));

    $idbayar = $dmaster["idbayar"];
    $bayar   = cekBayar($idbayar);

    $inputbayar = $dmaster["inputbayar"];
    $kembalian  = $inputbayar - $grandakhir;

    $dgnDP = "T";
    $sdhbayar = $inputbayar;
    $blmbayar = $grandakhir - $inputbayar;
    $jatuhtempo = date("Y-m-d");  //pertanyaan
    //  if($bayar=="TUNAI"){
    //      $sdhbayar = $grandakhir;
    //      $blmbayar = 0;
    //      $jatuhtempo = date("Y-m-d");

    //  }else{
    //      $sdhbayar = $inputbayar;
    //      $blmbayar = $grandakhir-$inputbayar;
    //      //cek jatuh tempo
    //      $idpelanggan = $dmaster["idpelanggan"];
    //      $to          = $CI->db->query("select top from m_pelanggan where id='$idpelanggan'")->row_array();
    //      $top         = $to["top"];
    //      $tgl1        = date("Y-m-d");
    //      $jatuhtempo  = date('Y-m-d', strtotime("+$top days", strtotime($tgl1)));

    //      if($sdhbayar > 0){
    //          $dgnDP = "Y";
    //      }

    //  }
    //update masing2 

    //barang 
    $totalbarang    = sumJenisItem($tabeldetail, $temp_id, "barang");
    //room
    $totaljasa      = sumJenisItem($tabeldetail, $temp_id, "room");
    //kitchen
    $totalbarangbon = sumJenisItem($tabeldetail, $temp_id, "kitchen");

    //paket
    $totalpaket     = sumJenisItem($tabeldetail, $temp_id, "paket");

    $update         = array(
        "total"             => $total,
        "potonganpenjualan" => $potonganpenjualan,
        "dpp"               => $dpp,
        "pajak"             => $pajak,
        "grandtotal"        => $grandtotal,
        "ongkoskirim"       => $ongkoskirim,
        "ongkospotong"       => $ongkospotong,
        "grandakhir"        => $grandakhir,
        "terbilang"         => $terbilang,
        "sdhbayar"          => $sdhbayar,
        "blmbayar"          => $blmbayar,
        "jatuhtempo"        => $jatuhtempo,
        "totalbarang"       => $totalbarang,
        "totalbarangbon"    => $totalbarangbon,
        "totaljasa"         => $totaljasa,
        "totaljasaorang"    => $totaljasaorang,
        "totalpaket"        => $totalpaket,
        "service_charge"    => $service_charge,
        "inputbayar"        => $inputbayar,
        "kembalian"         => $kembalian,
        "dgnDP"             => $dgnDP,
    );
    $fordb = $update;
    //  print_r($fordb);
    // unset($fordb["dpp"]);
    $CI->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
    $CI->db->update("$tabelmaster", $fordb);

    // //echo logTime("Finish Rekap Total Jual");

    return $update;
}

function postingPenjualanKantorkeOutlet($Sukses, $temp_id, $mode)
{

    $CI = &get_instance();
    //CEK STATUS SUDAH BUKAN O -> JIKA BELUM -> LANJUT, JIKA SUDAH -> WARNING 
    $tabel = "t_penjualankantorkeoutlet";
    $tabeldetail = "t_penjualankantorkeoutletdet";
    $Sukses = "Y";

    //echo logTime("getKetentuanInput");
    $ketentuaninput  = getKetentuanInput();

    //echo logTime("rekapTotalPenjualan");
    $rekapTotal = rekapTotalPenjualanKantorKeOutlet($tabel, $tabeldetail, $temp_id);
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
    $idoutlet = $databukti["idoutlet"];
    //echo logTime("getInfoPelanggan");
    $dtoutlet = getInfoOutlet($idoutlet);
    //echo logTime("getInfoPelanggan-end");
    $outlet = $dtoutlet["kode"] . " - " . $dtoutlet["name"];

    $idbayar        = $databukti["idbayar"]; //$CI->input->post("idbayar");
    //echo logTime("cekBayar");
    // $bayar          = cekBayar($idbayar);
    $bayar          = "KREDIT";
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

        // TODO FOR BB KANTOR PUSAT
        $forbb["tglposting"]    = ($mode == "new") ? date("Y-m-d") : $databukti["tanggal"];
        $forbb["nobukti"]       = $databukti["nobukti"];
        $forbb["iddivisi"]      = $databukti["iddivisi"];
        $forbb["bulan"]         = $databukti["bulan"];
        $forbb["tahun"]         = $databukti["tahun"];
        $forbb["user"]          = ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"];
        $forbb["isdeleted"]     = 0;
        $forbb["created"]       = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
        $forbb["temp_id"]       = $databukti["temp_id"];
        $forbb["temp_idbeli"]   = 0;
        $forbb["controller"]    = "Jualoutlet";
        $forbb["scope"]         = "hq";
        $forbb["mode"]          = $mode; // date("Y-m-d");
        $forbb["jenis"]         = "jual"; // date("Y-m-d");
        $forbb["idoutlet"]         = $idoutlet; // untuk identifikasi di forbb saja



        // $status = "K"; //KIRIM
        $status = "C"; //CLOSE

        $timeposting          = $databukti["timeposting"];
        $bbbayar              = $forbb;
        $bbbayar["idakun"]    = getAkunBB("piutangOutletStokNonProduksi");
        $bbbayar["dk"]        = "1"; // 1=Debet , 2 = Kredit
        $bbbayar["nominal"]   = $grandakhir;
        $bbbayar["uraian"]    = "Penjualan Stok $nobukti ke Outlet " . $outlet;
        insertBukuBesar($bbbayar);

        $bbbarang = $forbb;
        $bbbarang["idakun"]     = getAkunBB("pendJualNonProduksiKeOutlet");
        $bbbarang["dk"]         = "2"; // 1=Debet , 2 = Kredit
        $bbbarang["nominal"]    = $grandakhir;
        $bbbarang["uraian"]     = "Penjualan $nobukti Barang ke Outlet " . $outlet;
        insertBukuBesar($bbbarang);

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
                "idpelanggan" => $databukti["idoutlet"],
                "dk" => "K", // O -> Order, D = Masuk , K = Keluar
                "tgl" => $databukti["tglinvoice"],
                "time" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
                "user" => ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"],
                "scope" => "hq",
                "temp_id" => $databukti["temp_id"],
                "controller" => "Jualoutlet",
                "ket" => "Jual ke Outlet $outlet"
            ];

            $bulan = $databukti["bulan"];
            $tahun = $databukti["tahun"];
            //echo logTime("sendToLogStok");
            sendToLogStok($toStok, $bulan, $tahun, $tabeldetail);
            //update barang
            $detbarang = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and
                                             isdeleted=0 and jenisitem='barang'")->result_array();

            foreach ($detbarang as $dj) {
                $idbarang     = $dj["idbarang"];
                $dz           = barangShowOneOutlet($idbarang);
                $namabarang   = $dz["justbarang"];
                $nominalhpp   = $dj["hpp"];
                $nominalharga = $dj["harga"];
                $qty          = $dj["qty"];
                $totalwoy     = floatval($nominalhpp) * floatval($qty);
                $ket          = "Penjualan $nobukti $namabarang ke $outlet Qty : " . convMoneyCustom($qty, 0) . " , HPP : " . convMoneyCustom($nominalhpp, 0);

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
                // TODO PERSEDIAAN BARANG - HPP
                $bbhpp = $forbb;
                // echo $idakunhpp." - ";
                $bbhpp["idakun"] = getAkunBB("hpppenjualan"); // getAkunBB("hpppenjualan");
                $bbhpp["dk"] = "1"; // 1=Debet , 2 = Kredit
                $bbhpp["nominal"] = $totalwoy;
                $bbhpp["uraian"] = $ket;
                $bbhpp["idbarang"] = $idbarang;
                $bbhpp["hpp"] = $nominalhpp;
                $bbhpp["harga"] = $nominalharga;
                $bbhpp["jenis"] = "jual";

                insertBukuBesar($bbhpp);
                
            }
            //selesai proses kantor pusat
            // proses stok masuk outlet
            $forbb["iddivisi"] = $idoutlet;
            $forbb["jenis"]    = "beli";

            // $setHpp = UpdateHPPBarang($tabeldetail, $temp_id,$databukti["idoutlet"]);
            //echo logTime("UpdateHPPBarang-end");
            $Sukses = $setHpp["Sukses"];
            $Pesan = $setHpp["Pesan"];

            if ($Sukses == "Y") {
                // TODO PENJUALAN  -.> HPP
                $toStok = [
                    "content" => $CI->db->query("select id,idbarang,qty,harga,idsatuan,ytpaket,idpaket,temp_id,total,tothpp from $tabeldetail where temp_id=$temp_id
                                                and isdeleted=0 and jenisitem='barang'")->result_array(),
                    "iddivisi" => $databukti["idoutlet"],
                    "buktiorder" => "",
                    "buktiterima" => "",
                    "buktibeli" => "",
                    "buktijual" => "$nobukti",
                    "buktiretur" => "",
                    "buktiopname" => "",
                    "jenis" => "beli", //'order','retur','stokopname','terima','beli','jual'
                    "idpelanggan" => $databukti["idoutlet"],
                    "dk" => "D", // O -> Order, D = Masuk , K = Keluar
                    "tgl" => $databukti["tglinvoice"],
                    "time" => ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"],
                    "user" => ($mode == "new") ? $CI->session->userdata("username") : $databukti["usere"],
                    "scope" => "hq",
                    "temp_id" => $databukti["temp_id"],
                    "controller" => "Jualoutlet",
                    "ket" => "Pembelian Stok Non Produksi Dari Kantor Pusat"
                ];

                $bulan = $databukti["bulan"];
                $tahun = $databukti["tahun"];
                //echo logTime("sendToLogStok");
                sendToLogStok($toStok, $bulan, $tahun, $tabeldetail);
                //update barang
                $detbarang = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and
                                                 isdeleted=0 and jenisitem='barang'")->result_array();

                foreach ($detbarang as $dj) {


                    $bbstok = [];
                    $bbstok = $forbb;
                    $qty    = convMoneyCustom($dj["qty"], 0);
                    $hargasatuan = convMoneyCustom($dj["harga"], 0);
                    $dettotal  = $dj["total"];
                    $idbarang = $dj["idbarang"];
                    $n = barangShowOne($idbarang);
                    $barang = $n["barang"];

                    $bbstok["idakun"]   = getAkunBB("persBarang");
                    $bbstok["dk"]       = "1"; // 1=Debet , 2 = Kredit
                    $bbstok["nominal"]  = $dettotal;
                    $bbstok["idbarang"] = $idbarang;
                    $bbstok["hpp"]      = "";
                    $bbstok["harga"]    = $dj["harga"];
                    $bbstok["jenis"]    = "beli";

                    $ketjumlah = $qty . " @Rp." . $hargasatuan;

                    $bbstok["uraian"]   = "Pembelian Stok " . $barang . " (" . $ketjumlah . ") dari Kantor Pusat";
                    insertBukuBesar($bbstok);

                    $bbhutang = [];
                    $bbhutang = $forbb;
                    $bbhutang["idakun"]   = getAkunBB("hutangStokNonProduksi");
                    $bbhutang["dk"]       = "2"; // 1=Debet , 2 = Kredit
                    $bbhutang["nominal"]  = $dettotal;
                    $bbhutang["idbarang"] = $idbarang;
                    $bbhutang["hpp"]      = "";
                    $bbhutang["harga"]    = $dj["harga"];
                    $bbhutang["jenis"]    = "beli";
                    $ketjumlah = $qty . " @Rp." . $hargasatuan;

                    $bbhutang["uraian"]   = "Pembelian Stok " . $barang . " (" . $ketjumlah . ") dari Kantor Pusat";
                    insertBukuBesar($bbhutang);
                }
            }
            // end proses stok masuk outlet


            $logOutlet["idoutlet"] = $databukti["idoutlet"];
            $logOutlet["buktijual"] = $databukti["nobukti"];
            $logOutlet["buktibayar"] = "";
            $logOutlet["tgl"] = $databukti["tglinvoice"];
            $logOutlet["iddivisi"] = $databukti["iddivisi"];
            $logOutlet["total"] = $total;
            $logOutlet["pajak"] = $pajak;
            $logOutlet["grandtotal"] = $grandakhir;
            $logOutlet["jenis"] = $bayar; //TUNAI,KREDIT,BAYAR
            $logOutlet["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
            $logOutlet["useri"] = $CI->session->userdata("username");
            $logOutlet["temp_id"] = $databukti["temp_id"];
            $logOutlet["controller"] = "Jualoutlet";
            $logOutlet["scope"] = "hq";
            $logOutlet["sdhbayar"] = $sdhbayar;
            $logOutlet["blmbayar"] = $blmbayar;

            //echo logTime("insertLogOutlet");
            insertLogOutlet($logOutlet);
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


function getTotalAllStok($idbarang, $bl = NULL, $th = NULL)
{
    $CI = &get_instance();
    if ($bl == NULL) {
        $bl = date("m");
    }

    if ($th == NULL) {
        $th = date("Y");
    }


    $dt = $CI->db->query("select * from stok_bulanan where idbarang='$idbarang' and bulan='$bl' and tahun='$th'");
    // echo $CI->db->last_query();
    if ($dt->num_rows() == 0) {
        $hasil = ["s_awal" => "0", "debet" => "0", "kredit" => "0", "s_akhir" => "0", "belirata2" => "0", "jualrata2" => "0", "modified" => "", "hargaperpcs" => 0, "grandtotal" => 0];
    } else {
        $hasil = $dt->row_array();
    }

    return $hasil;
}

// function getTotalSA($idbarang,$bulan,$tahun,$kolom){
//     $CI = &get_instance();
//     if($bulan==NULL){
//         $bulan = date("m");
//     }
//     if($tahun==NULL){
//         $tahun = date("Y");
//     }
//     $query="select sum(ifnull($kolom,0)) as jml 
//                              from stok_bulanan where id='$idbarang' and bulan='$bulan' and tahun='$tahun' 
//                              and isdeleted=0";

//     $dx = $CI->db->query($query)->row_array();
//     //    echo $CI->db->last_query();
//     $jml = $dx["jml"];

//     if ($jml == "") {
//         $hasil = 0;
//     } else {
//         $hasil = $jml;
//     }

//     return $hasil;
// }

function getBarangShowOutlet()
{

    $CI = &get_instance();
    $query   = "SELECT a.id,CONCAT(a.kode,' - ',a.nama) AS barang FROM m_barang a 
                LEFT JOIN m_kelompokbarang b on a.idkelompok=b.id
                WHERE a.isdeleted=0 AND b.kelompokbarang='STOK OUTLET'
    ";

    $hasil = $CI->db->query($query)->result_array();

    return $hasil;
}

function getTabelInfoStok($tampilkolominfo, $idbarang, $bl, $th)
{
    $CI = &get_instance();
    $data = "<div class='row'>
          <div class='col-md-12'>
           <div class='table-responsive'/>
          <table id='tabelinfo1' class='table table-striped table-bordered' >
                <thead>
                    <tr>";

    foreach ($tampilkolominfo as $k) {
     $data .= "<th style='text-align:center'>$k</th>";
    }

    // $jmlharga = $CI->db->query("select * from m_typeharga where isdeleted=0 order by num asc")->result_array();
    // foreach($jmlharga as $jm){
    //     $data  .= "<th style='text-align:center'>".$jm["type"]."</th>";

    // }

    $data .= "       </tr>
                </thead>
                <tbody> ";
    $dtlokasi = $CI->db->query("select * from divisi where isdeleted=0 order by num asc")->result_array();
    $no = 0;
    $tot_sawal = 0;
    $tot_debet = 0;
    $tot_kredit = 0;
    $tot_akhir = 0;

    $tot_nominal_sawal = 0;
    $tot_nominal_debet = 0;
    $tot_nominal_kredit = 0;
    $tot_nominal_akhir = 0;


    foreach ($dtlokasi as $dt) {
        $no++;
        $iddivisi = $dt["id"];
        $nama = $dt["name"];

        $dtakum = getAkumBarang($idbarang, $iddivisi, $bl, $th);
        $hargaperpcs = $dtakum["hargaperpcs"];

        $tot_sawal += $dtakum["s_awal"];
        $tot_debet += $dtakum["debet"];
        $tot_kredit += $dtakum["kredit"];
        $tot_akhir += $dtakum["s_akhir"];

        $tot_nominal_sawal += $dtakum["s_awal"] * $hargaperpcs;
        $tot_nominal_debet += $dtakum["debet"] * $hargaperpcs;
        $tot_nominal_kredit += $dtakum["kredit"] * $hargaperpcs;
        $tot_nominal_akhir += $dtakum["s_akhir"] * $hargaperpcs;



        $data .= "  <tr>
                                    <td style='text-align:center'>$no</td> 
                                    <td>$nama</td> 
                                    <td style='text-align:right'>" . convMoney($dtakum["s_awal"]) . "</td> 
                                    <td style='text-align:right'>" . convMoney($dtakum["debet"]) . "</td> 
                                    <td style='text-align:right'>" . convMoney($dtakum["kredit"]) . "</td> 
                                    <td style='text-align:right'>" . convMoney($dtakum["s_akhir"]) . "</td> 
                                    <td style='text-align:right'>" . convMoney($dtakum["s_awal"] * $hargaperpcs) . "</td> 
                                    <td style='text-align:right'>" . convMoney($dtakum["debet"] * $hargaperpcs) . "</td> 
                                    <td style='text-align:right'>" . convMoney($dtakum["kredit"] * $hargaperpcs) . "</td> 
                                    <td style='text-align:right'>" . convMoney($dtakum["s_akhir"] * $hargaperpcs) . "</td>
                                    <td style='text-align:right'>" . convMoney($dtakum["hargaperpcs"]) . "</td> ";




        // $jmlharga = $CI->db->query("select * from m_typeharga where isdeleted=0 order by num asc")->result_array();
        // foreach($jmlharga as $jm){
        //     $typeharga  = $jm["type"];

        //     $data .= "<td style='text-align:right'>".convMoney(cekHarga($typeharga,$idbarang))."</td> ";

        // }

        $data .=  "</tr> ";
    }


    // $getTotalSA = getTotalAllStok($idbarang,$bl,$th);
    // $getTotalDebet = getTotalAllStok($idbarang,$bl,$th);


    $data .= "  <tr><td colspan='2' style='text-align:center'><b>TOTAL</b></td> 
                            <td style='text-align:right'><b>" . convMoneyCustom($tot_sawal, 2) . "</b></td>
                            <td style='text-align:right'><b>" . convMoneyCustom($tot_debet, 2) . "</b></td>
                            <td style='text-align:right'><b>" . convMoneyCustom($tot_kredit, 2) . "</b></td>
                            <td style='text-align:right'><b>" . convMoneyCustom($tot_akhir, 2) . "</b></td>
                            <td style='text-align:right'><b>" . convMoneyCustom($tot_nominal_sawal, 2) . "</b></td>
                            <td style='text-align:right'><b>" . convMoneyCustom($tot_nominal_debet, 2) . "</b></td>
                            <td style='text-align:right'><b>" . convMoneyCustom($tot_nominal_kredit, 2) . "</b></td>
                            <td style='text-align:right'><b>" . convMoneyCustom($tot_nominal_akhir, 2) . "</b></td>
                        ";

    // $jmlharga = $CI->db->query("select * from m_typeharga where isdeleted=0 order by num asc")->result_array();
    // foreach($jmlharga as $jm){
    //     $typeharga  = $jm["type"];

    //     $data .= "<td style='text-align:right'></td> ";

    // }

    $data .= "</tr>";



    $data .= "  </tbody>
            </table>
            </div>
          </div>

        </div><hr>";

    return $data;
}

function infoAkunPusat($idakun, $divisi, $bl, $th, $iddivisi)
{
    $CI = &get_instance();
    if ($bl == NULL) {
        $bl = date("m");
    }
    if ($th == NULL) {
        $th = date("Y");
    }

    // $iddivisi = $CI->session->userdata("iddivisi");

    $akun = getnoakunkomplit($idakun);
    $ap = $akun["ap"];
    $namaakun = $akun["akunkomplit"];

    $saldoawal  = getSAwalBulan($idakun, $bl, $th, $iddivisi);
    $debet      = totDK($idakun, "1", $bl, $th, $iddivisi);
    $kredit     = totDK($idakun, "2", $bl, $th, $iddivisi);
    $saldoakhir = getSAkhirBulan($saldoawal, $debet, $kredit, $ap);

    $show = "<div class='row'>";
    $show .= " <div class='col-md-6'>";
    $show .= plaintext("Akun", $namaakun);
    $show .= plaintext("Divisi", $divisi);
    $show .= plaintext("Saldo Awal", convMoney($saldoawal));
    $show .= " </div>";

    $show .= " <div class='col-md-6'>";
    $show .= plaintext("Debet", convMoney($debet));
    $show .= plaintext("Kredit", convMoney($kredit));
    $show .= plaintext("Saldo Akhir", convMoney($saldoakhir));
    $show .= " </div>";

    $show .= "</div>";

    return $show;
}

function lokasiShow()
{
    $CI = &get_instance();
    $query = "select id,concat(kode,' - ',name) as name from divisi where isdeleted=0 order by num asc";
    $hasil = $CI->db->query($query)->result_array();

    return $hasil;
}

function getDropdowmLokasi($iddivisi)
{
    $CI = &get_instance();
    $hasil = "
    <div class='row'>
                    <div class='col-md-6'>
                        <form class='form-horizontal '>
                        
                            <div class='form-group row m-t-10'>
                                <label class='col-md-3 col-form-label'>Pilih Lokasi</label>
                                <div class='col-md-9'>
                                    <select class='combobox2' id='getlokasi'>";
    $hasil .= "<option value=''></option>";
    $akunshow = lokasiShow();
    foreach ($akunshow as $a) {
        $nama = $a["name"];
        $id = $a["id"];
        $pas = ($iddivisi == $id) ? "selected" : "";
        $hasil .= "<option value='$id' $pas>$nama</option>";
    }


    $hasil .=   "</select>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
    
            ";

    return $hasil;
}

function getTotalSaldoAkhir($totalSaldoAwal, $totalDebet, $totalKredit, $ap)
{
    if ($ap == "AKTIVA") {
        $saldo = $totalSaldoAwal + ($totalDebet - $totalKredit);
    } else {
        $saldo = $totalSaldoAwal + ($totalKredit - $totalDebet);
    }

    // //echo logTime("Finish getSAkhirBulan");
    return $saldo;
}

function getTotalDebet($idakun, $dk, $bulan, $tahun)
{
    $CI = &get_instance();
    $query = "select sum(ifnull(nominal,0)) as saldo from det_bukubesar where idakun='$idakun' and dk='$dk' and YEAR(tglposting)='$tahun'
             and MONTH(tglposting)='$bulan'";
    $dt = $CI->db->query($query)->row_array();
    return $dt["saldo"];
}

function getTotalSaldoAwal($idakun, $bulan, $tahun)
{

    $CI = &get_instance();
    if ($bulan == NULL) {
        $bulan = date("m");
    }
    if ($tahun == NULL) {
        $tahun = date("Y");
    }

    $query = "select ifnull(s_awal,0) as saldo from bb_bulanan where idakun='$idakun' and bulan='$bulan' and tahun='$tahun'";

    $dx = $CI->db->query($query);
    if ($dx->num_rows() == 0) {
        $hasil = 0;
    } else {
        $ck = $dx->row_array();
        $hasil = $ck["saldo"];
    }

    return $hasil;
}

function tabelInfoAkun($tampilkolomdet, $idakun, $bl, $th)
{

    $CI = &get_instance();
    $data = "<div class='row'>
              <div class='col-md-12'>
              <table id='' class='table table-striped table-bordered'
                    style='width: 100%'>
                    <thead>
                        <tr>";

    foreach ($tampilkolomdet as $k) {
        $data .= "<th style='text-align:center'>$k</th>";
    }

    $data .= "       </tr>
                    </thead>
                    <tbody> ";

    $dtlokasi = $CI->db->query("select * from divisi where isdeleted=0 order by num asc")->result_array();
    $no = 0;
    foreach ($dtlokasi as $dt) {
        $no++;
        $iddivisi = $dt["id"];
        $nama = $dt["name"];

        $akun = getnoakunkomplit($idakun);
        $ap = $akun["ap"];

        $saldoawal  = getSAwalBulan($idakun, $bl, $th, $iddivisi);
        $debet      = totDK($idakun, "1", $bl, $th, $iddivisi);
        $kredit     = totDK($idakun, "2", $bl, $th, $iddivisi);
        $saldoakhir = getSAkhirBulan($saldoawal, $debet, $kredit, $ap);

        $data .= "  <tr>
                                    <td style='text-align:center'>$no</td> 
                                    <td>$nama</td> 
                                    <td style='text-align:right'>" . convMoney($saldoawal) . "</td> 
                                    <td style='text-align:right'>" . convMoney($debet) . "</td> 
                                    <td style='text-align:right'>" . convMoney($kredit) . "</td> 
                                    <td style='text-align:right'>" . convMoney($saldoakhir) . "</td> 
                                </tr> ";
    }

    $akun2 = getnoakunkomplit($idakun);
    $ap2 = $akun2["ap"];

    $totalSaldoAwal = getTotalSaldoAwal($idakun, $bl, $th);
    $totalDebet = getTotalDebet($idakun, "1", $bl, $th);
    $totalKredit = getTotalDebet($idakun, "2", $bl, $th);
    $totalSaldoAkhir = getTotalSaldoAkhir($totalSaldoAwal, $totalDebet, $totalKredit, $ap2);

    $data .= "  <td colspan='2' style='text-align:center'><b>TOTAL</b></td> 
                    <td style='text-align:right'><b>" . convMoney($totalSaldoAwal) . "</b></td> 
                    <td style='text-align:right'><b>" . convMoney($totalDebet) . "</b></td> 
                    <td style='text-align:right'><b>" . convMoney($totalKredit) . "</b></td> 
                    <td style='text-align:right'><b>" . convMoney($totalSaldoAkhir) . "</b></td> 
                   
                    ";

    $data .= "  </tbody>
                </table>
              </div>
    
            </div>";
    return $data;
}

function getTypeBarangOutlet($type)
{
    $CI = &get_instance();
    $cek = $CI->db->query("select id from m_typebarang where type='$type'");
    if ($cek->num_rows() == 0) {
        return "0";
    } else {
        $dx = $cek->row_array();
        return $dx["id"];
    }
}

function pelangganShowBaru($iddivisi)
{

    $CI = &get_instance();
    if (COMPANY_ID == "STASIUN IKAN") {
        $query = "SELECT a.id,CONCAT(a.kode,' - ',a.namalengkap) AS pelanggan FROM m_pelanggan a 
        WHERE a.isdeleted=0 AND iddivisi='$iddivisi'";
    } else {
        $query = "SELECT a.id,CONCAT(a.kode,' - ',a.namalengkap) AS pelanggan FROM m_pelanggan a 
        WHERE a.isdeleted=0";
    }

    $hasil = $CI->db->query($query)->result_array();

    return $hasil;
}

function getStatusProduksi($status)
{
    if ($status == "O") {
        $keterangan = "OPEN";
    } elseif ($status == "I") {
        $keterangan = "PROSES PRODUKSI";
    } elseif ($status == "C") {
        $keterangan = "CLOSE";
    } else {
        $keterangan = "";
    }

    return $keterangan;
}

function getProfilEcommerce()
{
    $CI = &get_instance();
    $d = $CI->db->query("select textcontent from identitas where id=2")->row_array();
    return $d["textcontent"];
}

function pelangganShow_ar()
{

    $CI = &get_instance();
    if (COMPANY_ID == "PUTRA CITRA UTAMA") {
        $query = "SELECT a.id,CONCAT(a.kode,' - ',a.namalengkap) AS pelanggan FROM m_pelanggan a 
    WHERE a.isdeleted=0";
    } else {
        $query = "SELECT a.id,a.nama AS pelanggan FROM m_pelangganproject a 
        WHERE a.isdeleted=0";
    }



    $hasil = $CI->db->query($query)->result_array();

    return $hasil;
}

function tabeldetail3_ar($tampilkolom, $idtabel)
{
    $data = "<div class='row'>
          <div class='col-md-12'>
          <table id='$idtabel' class='table table-striped table-bordered'
                style='width: 100%'>
                <thead>
                    <tr>";

    foreach ($tampilkolom['label'] as $k) {
        $data .= "<th>$k</th>";
    }

    $data .= "        </tr>
                </thead>
                <tbody>
                </tbody>

            </table>
          </div>

        </div>";
    return $data;
}

function iedetailfotobarang_a($master, $items, $kolom, $maxbaris, $idbarang, $opsitabel)
{
    $act          = $master['act'];
    $judul        = ($act == "add") ? "Tambah " . $master['detail_judul'] : "Edit " . $master['detail_judul'];
    $id_form      = $master['form_detail'];
    $id_name      = $master['id_name'];
    $id_item      = $master['id_item'];
    $detail_tabel = $master['tabeldet'];
    $btnSubmit    = $master['btnsubmit_detail'];
    $idparent     = (isset($master["idparent"])) ? $master["idparent"] : "";
    $tabelsimpan  = (isset($master["tabelsimpan"])) ? $master["tabelsimpan"] : "";

    $HeaderTemplate  = HeaderTemplate($judul);
    $attr            = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open       = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $divrow = "<input type='hidden' id='idbarang' name='idbarang' value='$idbarang'>";
    $divrow .= "<input type='hidden' id='idparent' name='idparent' value='$idparent'>";
    $divrow .= "<input type='hidden' id='tabelsimpan' name='tabelsimpan' value='$tabelsimpan'>";
    $divrow .= "<input type='hidden' id='bedabarcode' name='bedabarcode' value='$tabelsimpan'>";

    $ContentTemplate2 = ContentMaster($items, $act, $detail_tabel, $id_item, $kolom, $maxbaris, 100);

    $form_close      = form_close();
    $ContentTemplate3 = "
  
    <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
    <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md closeit' data-dismiss='modal' id='batal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>  
  </fieldset>
  $form_close
  </div>
  </div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $divrow . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}

function ieDetailBarang_a($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $idbarang, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    $divisi = $c["name"];


    $cek = $CI->db->query("select id from $tabelmaster where id='$idbarang' and isdeleted=0");
    //cek yang hidden. 
    // echo $CI->db->last_query();

    $ada = $cek->num_rows();
    // echo "ini ada $ada";
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }



    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding:20px;margin:20px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='idbarang' name='idbarang' value='$idbarang'>";
    $show  .= "<input type='hidden' id='status' name='status' value='O'>";


    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");
    $show .=
        "<div class='btn-group pull-right'>
        <button    type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'><i class='fa fa-save'></i> Save</button>
    </div>";

    $show  .= "</div>";
    $show  .= form_close();




    return $show;
}

function getidkategori_a($idkategori)
{
    $CI = &get_instance();
    $data = $CI->db->query("select id from m_kategoribarang where kategori='$idkategori'")->row_array();
    return $data["id"];
}

function getidtype_a($idtype)
{
    $CI = &get_instance();
    $data = $CI->db->query("select id from m_typebarang where type='$idtype'")->row_array();
    return $data["id"];
}

function  getidkelompok_a($idkelompok)
{
    $CI = &get_instance();
    $data = $CI->db->query("select id from m_kelompokbarang where kelompokbarang='$idkelompok'")->row_array();
    return $data["id"];
}

function  getidmerk_a($idmerk)
{
    $CI = &get_instance();
    // $namareplace = str_replace("'","\'",$idmerk);
    $data = $CI->db->query("select id from m_merkbarang where merk=\"" . $idmerk . "\" ")->row_array();
    return $data["id"];
}

function  getidsatuan_a($idsatuan)
{
    $CI = &get_instance();
    $data = $CI->db->query("select id from m_satuanbarang where satuan='$idsatuan'")->row_array();
    return $data["id"];
}

function kodeMerk_a($table)
{
    $CI = &get_instance();
    $show = "";
    $data = $CI->db->query("select ifnull(count(*)+1,1) as kode from $table where isdeleted=0")->result_array();
    foreach ($data as $dt) {
        $kode = $dt["kode"];
        if ($kode < 10) {
            $show .= "0" . $kode;
        } else {
            $show .= $kode;
        }
    }

    return $show;
}
