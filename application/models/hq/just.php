<?php 
$ky = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 ");
                  if($ky->num_rows()==0){
                      $Sukses = "T";
                      $Pesan = "Gagal Posting, Belum ada Detail";
                  }else{
                        // masuk ke log_stok.. 
                    //update penjualanDet update status ke C
                    $this->db->query("update $tabeldetail set status='C' where temp_id=$temp_id");

                    // Cek Bayar = "Tunai/Kredit"
                    $idbayar           = $databukti["idbayar"];//$this->input->post("idbayar");
                    $bayar             = cekBayar($idbayar);
                    $ytpajak           = $databukti["ytpajak"];
                    $total             = $databukti["total"];
                    $pajak             = $databukti["pajak"];
                    $grandtotal        = $databukti["grandtotal"];
                    $grandakhir        = $databukti["grandakhir"];
                    $ongkoskirim       = $databukti["ongkoskirim"];
                    $potonganpenjualan = $databukti["potonganpenjualan"];

                    $idpelanggan       = $databukti["idpelanggan"];
                    $dtpelanggan       = getInfoPelanggan($idpelanggan);
                    $pelanggan         = $dtpelanggan["kode"]." - ".$dtpelanggan["namalengkap"];

                    $forbb["tglposting"] = date("Y-m-d");
                    $forbb["nobukti"]    = $databukti["nobukti"];
                    $forbb["iddivisi"]   = $databukti["iddivisi"];
                    $forbb["user"]       = $this->session->userdata("username");
                    $forbb["isdeleted"]  = 0;
                    $forbb["created"]    = date("Y-m-d H:i:s");
                    $forbb["temp_id"]    = $databukti["temp_id"];
                    $forbb["controller"] = $master["controller"];
                    $forbb["scope"]      = $master["scope"];

                    // Masuk buku Besar
                    if($ytpajak=="Y"){
                        //1.insert bb pajak
                        $bbpajak = $forbb;
                        $bbpajak["idakun"]   = getAkunBB("ppnkeluaran");
                        $bbpajak["dk"]       = "2"; // 1=Debet , 2 = Kredit
                        $bbpajak["nominal"]  = $pajak;
                        $bbpajak["uraian"]   = "PPN Keluaran Penjualan ke Pelanggan ".$pelanggan;
                        insertBukuBesar($bbpajak);
                    }

                    if($potonganpenjualan>0){

                        $bbpotongan = $forbb;
                        $bbpotongan["idakun"]   = getAkunBB("potonganpenjualan");
                        $bbpotongan["dk"]       = "1"; // 1=Debet , 2 = Kredit
                        $bbpotongan["nominal"]  = $potonganpenjualan;
                        $bbpotongan["uraian"]   = "Potongan Penjualan ke Pelanggan ".$pelanggan;
                        insertBukuBesar($bbpotongan);

                    }

                    if($bayar=="TUNAI"){
                        
                        if($ongkoskirim>0){

                            //pendOngkosKirim
                            $bbongkir = $forbb;
                            $bbongkir["idakun"]   = getAkunBB("pendOngkosKirim");
                            $bbongkir["dk"]       = "2"; // 1=Debet , 2 = Kredit
                            $bbongkir["nominal"]  = $ongkoskirim;
                            $bbongkir["uraian"]   = "Ongkos Kirim ".$pelanggan;
                            insertBukuBesar($bbongkir);


                            $bbtunai = $forbb;
                            $bbtunai["idakun"]   = getAkunBB("kas");
                            $bbtunai["dk"]       = "1"; // 1=Debet , 2 = Kredit
                            $bbtunai["nominal"]  = $grandtotal+$ongkoskirim-$potonganpenjualan;
                            $bbtunai["uraian"]   = "Penjualan ke Pelanggan ".$pelanggan;
                            insertBukuBesar($bbtunai);
                            $status = "C";

                        }else{

                            $bbtunai = $forbb;
                            $bbtunai["idakun"]   = getAkunBB("kas");
                            $bbtunai["dk"]       = "1"; // 1=Debet , 2 = Kredit
                            $bbtunai["nominal"]  = $grandtotal-$potonganpenjualan;
                            $bbtunai["uraian"]   = "Penjualan ke Pelanggan ".$pelanggan;
                            insertBukuBesar($bbtunai);
                            $status = "C";

                        }
                     //3. kas
                      

                      /*
                       Jika ada ongkir :
                       Kas = Grandtotal + Ongkos Kirim (D)
                       Pendapatan Ongkos Kirim (K)

                      */

                  }else{
                      //jika ada ongkos kirim 
                       /*
                         Piutangnya :
                         Piutang = GrandTotal + Ongkir (D);

                         Pendapatan = Pendapatan Ongkir (K);

                       */
                      //jika tidak ada ongkos kirim
                      //4. piutang dagang
                      if($ongkoskirim>0){

                        $bbongkir = $forbb;
                        $bbongkir["idakun"]   = getAkunBB("pendOngkosKirim");
                        $bbongkir["dk"]       = "2"; // 1=Debet , 2 = Kredit
                        $bbongkir["nominal"]  = $ongkoskirim;
                        $bbongkir["uraian"]   = "Ongkos Kirim ".$pelanggan;
                        insertBukuBesar($bbongkir);


                        $bbkredit = $forbb;
                        $bbkredit["idakun"]   = getAkunBB("piutangdagang");
                        $bbkredit["dk"]       = "1"; // 1=Debet , 2 = Kredit
                        $bbkredit["nominal"]  = $grandtotal+$ongkoskirim-$potonganpenjualan;
                        $bbkredit["uraian"]   =  "Penjualan ke Pelanggan ".$pelanggan;
                        insertBukuBesar($bbkredit);
                        $status = "I";

                      }else{

                        $bbkredit = $forbb;
                        $bbkredit["idakun"]   = getAkunBB("piutangdagang");
                        $bbkredit["dk"]       = "1"; // 1=Debet , 2 = Kredit
                        $bbkredit["nominal"]  = $grandtotal-$potonganpenjualan;
                        $bbkredit["uraian"]   =  "Penjualan ke Pelanggan ".$pelanggan;
                        insertBukuBesar($bbkredit);
                        $status = "I";

                      }
                     

                      //posting ongkos kirim
                      // Pendapatan Ongkos Kirim = K
                      // Kas 
                  }

                  $bbpenjualan = $forbb;
                  $bbpenjualan["idakun"]   = getAkunBB("penjualan");
                  $bbpenjualan["dk"]       = "2"; // 1=Debet , 2 = Kredit
                  $bbpenjualan["nominal"]  = $grandtotal;
                  $bbpenjualan["uraian"]   = "Penjualan ke Pelanggan ".$pelanggan;
                  insertBukuBesar($bbpenjualan);

                  
                  //posting potongan penjualan


                  $detjual = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0")->result_array();
                  $tothpp = 0;
                  foreach($detjual as $dr){
                      $id        = $dr["id"];
                      $idbarang  = $dr["idbarang"];
                      $qty       = $dr["qty"];
                      $hargaperpcs      = getHargaPerPcsJual($idbarang,$iddivisi);//getAkumBarang($idbarang,$iddivisi);
                      
                      $idsatuaninput   = $dr["idsatuan"];
                      $infobarang      = getInfoBarang($idbarang);
                      $idsatuandefault = $infobarang["idsatuan"];
                      
                      if($idsatuaninput==$idsatuandefault){
                        $rata2beli = $hargaperpcs;//$akum["belirata2"];
                      }else{
                        $normalratabeli = $hargaperpcs;// $akum["belirata2"];
                        $y              = $this->db->query("select rasio from satuanjual where idbarang='$idbarang' and idsatuandefault='$idsatuandefault' and idsatuanconvert='$idsatuaninput'");//
                        $xada = $y->num_rows();
                        if($xada){
                            $yy        = $y->row_array();
                            $rasio     = $yy["rasio"];
                            $rata2beli = $rasio * $normalratabeli; 
                        }else{
                            $Sukses = "T";
                            $Pesan  = "IDbarang $idbarang, tidak ada di satuanjual satdefault = $idsatuandefault , satinput = $idsatuaninput";
                        break;
                        }
                        

                      }
                      
                      $totharga  = $rata2beli*$qty;
                      $tothpp   += $totharga;

                      //simpan HPP sebagai retur
                      $uphpp = array("hpp"=>$rata2beli);
                      $this->db->where("id",$id);
                      $this->db->update("$tabeldetail",$uphpp);
        
                  }
        
                  $bbstok = $forbb;
                  $bbstok["idakun"]   = getAkunBB("persBarang");
                  $bbstok["dk"]       = "2"; // 1=Debet , 2 = Kredit
                  $bbstok["nominal"]  = $tothpp;
                  $bbstok["uraian"]   = "Penjualan ke Pelanggan ".$pelanggan;
                  insertBukuBesar($bbstok);
        
                  $bbhpp = $forbb;
                  $bbhpp["idakun"]   = getAkunBB("hpppenjualan");
                  $bbhpp["dk"]       = "1"; // 1=Debet , 2 = Kredit
                  $bbhpp["nominal"]  = $tothpp;
                  $bbhpp["uraian"]   = "Penjualan ke Pelanggan ".$pelanggan;
                  insertBukuBesar($bbhpp);
              
                  // Masuk Log Suplier --> nobuktibeli, nobukti bayar, nominal , cash/kredi
                  
                   $logpelanggan["idpelanggan"] = $databukti["idpelanggan"];
                   $logpelanggan["buktijual"] = $databukti["nobukti"];
                   $logpelanggan["buktibayar"] = "";
                   $logpelanggan["tgl"] = $databukti["tglinvoice"];
                   $logpelanggan["iddivisi"] = $databukti["iddivisi"];
                   $logpelanggan["total"] = $total;
                   $logpelanggan["pajak"] = $pajak;
                   $logpelanggan["grandtotal"] = $grandakhir;
                   $logpelanggan["jenis"] = $bayar; //TUNAI,KREDIT,BAYAR
                   $logpelanggan["created"] = date("Y-m-d H:i:s");
                   $logpelanggan["useri"] = $this->session->userdata("username");
                   $logpelanggan["temp_id"] = $databukti["temp_id"];
                   $logpelanggan["controller"] = $master["controller"];
                   $logpelanggan["scope"]      = "hq";
                   $logpelanggan["sdhbayar"]      = $sdhbayar;
                   $logpelanggan["blmbayar"]      = $blmbayar;

                   insertLogPelanggan($logpelanggan);

                   $data = [
                    "content" => $this->db->query("select id,idbarang,qty,harga,idsatuan from $tabeldetail where temp_id=$temp_id and isdeleted=0")->result_array(),
                    "iddivisi" => $databukti["iddivisi"],
                    "buktiorder" => "",
                    "buktiterima" => "",
                    "buktibeli" =>"",
                    "buktijual" => "$nobukti",
                    "buktiretur" => "",
                    "buktiopname" => "",
                    "jenis" => "jual", //'order','retur','stokopname','terima','beli','jual'
                    "idpelanggan" => $databukti["idpelanggan"],
                    "dk" => "K", // O -> Order, D = Masuk , K = Keluar
                    "tgl" => tglIndoToSQL($this->input->post("tglinvoice"), "/"),
                    "time" => date("Y-m-d H:i:s"),
                    "user" => $this->session->userdata("username"),
                    "scope" => "hq",
                    "temp_id" => $databukti["temp_id"],
                    "controller" => $master["controller"]
                ];
                  

                  $bulan = $databukti["bulan"];
                  $tahun = $databukti["tahun"];
                  sendToLogStok($data,$bulan,$tahun);

                  
                    $this->db->query("update $tabel set status='$status',grandtotal=$grandtotal,potonganpenjualan=$potonganpenjualan,ongkoskirim=$ongkoskirim,grandakhir=$grandakhir,total=$total,pajak=$pajak where temp_id=$temp_id");
                    $status = $status;
                    $Pesan = "BerhasilPosting";
                  }