<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_realisasipaket extends CI_Model{
    var $tabel;
    var $column_order;
    var $column_search;
    var $order;
    var $idpaket;

    var $tabelDet;
    var $column_orderDet;
    var $column_searchDet;
    var $orderDet;
    var $temp_id;

    function set_variable($tabel,$column_order,$column_search,$order,$idpaket) {
        $this->tabel         = $tabel;
        $this->column_order  = $column_order;
        $this->column_search = $column_search;
        $this->order         = $order;
        $this->idpaket         = $idpaket;
    }

    function set_variableDet($tabelDet,$column_orderDet,$column_searchDet,$orderDet,$temp_id) {
        $this->tabelDet         = $tabelDet;
        $this->column_orderDet  = $column_orderDet;
        $this->column_searchDet = $column_searchDet;
        $this->orderDet         = $orderDet;
        $this->temp_id          = $temp_id;
    }

    private function _get_datatables_query()
    {   

        //it set manually
        $iddivisi = $this->session->userdata("iddivisi");
        
        $kondisi = ["a.isdeleted"=>0,"a.idpaket"=>$this->idpaket];
        $this->db->select("a.*,b.satuan");
        $this->db->from($this->tabel);
        $this->db->join("m_satuanpaket b","a.idsatuan=b.id","left");
        $this->db->where($kondisi);
        $i = 0;

     
        foreach ($this->column_search as $item) // loop column 
        {
            if($_POST['search']['value']) // if datatable send POST for search
            {
                 
                if($i===0) // first loop
                {
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                }
                else
                {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
 
                if(count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }
         
        // if(isset($_POST['order'])) // here order processing
        // {
        //     $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        // } 
        // else if(isset($this->order))
        // {
        //     $order = $this->order;
        //     $this->db->order_by(key($order), $order[key($order)]);
        // }

        $this->db->order_by("a.created","asc");

    }
 
    function get_datatables()
    {
        $this->_get_datatables_query();
        if($_POST['length'] != -1)
        $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }
 
    function count_filtered()
    {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }
 
    public function count_all()
    {
        $this->db->from($this->tabel);
        return $this->db->count_all_results();
    }

    //---------for detail 

    private function _get_datatables_queryDet()
    {   

        //it set manually
        $this->db->select("a.*,ifnull(concat(b.nama),'') as unit,
                          ifnull(concat(c.nama),'') as program,
                          ifnull(concat(d.nama),'') as kegiatan,
                          ifnull(concat(e.nama),'') as subkegiatan,
                          b.kode as kodeunit,
                          c.kode as kodeprogram,
                          d.kode as kodekegiatan,
                          e.kode as kodesubkegiatan
                          
                          ");
        $this->db->from($this->tabelDet);
        $this->db->join("m_unit b","a.idunit=b.id","left");
        $this->db->join("m_bidangprogram c","a.idprogram=c.id","left");
        $this->db->join("m_kegiatan d","a.idkegiatan=d.id","left");
        $this->db->join("m_subkegiatan e","a.idsubkegiatan=e.id","left");
        // $this->db->join("m_belanja f","a.idblj6=f.id","left");

             

        $level = $this->session->userdata("level");
        if($level=="ADMIN KEGIATAN"){
            $idkegiatan = $this->session->userdata("idkegiatan");
            
            $idprogram  = getParentProgram($idkegiatan);  // $this->session->userdata("idprogram");
            $idunit     = getParentInduk($idprogram);  // $this->session->userdata("idunit");
            $kondisi    = ["a.temp_id"=>$this->temp_id,"a.isdeleted"=>"0","a.idkegiatan"=>$idkegiatan,"a.idprogram"=>$idprogram,"a.idunit"=>$idunit]; 
            
        }else{
            $kondisi = ["a.temp_id"=>$this->temp_id,"a.isdeleted"=>"0"]; 
        }

        $this->db->where($kondisi);
        $this->db->group_by("a.idunit,a.idprogram,a.idkegiatan,idsubkegiatan");

        $i = 0;

     
        foreach ($this->column_searchDet as $item) // loop column 
        {
            if($_POST['search']['value']) // if datatable send POST for search
            {
                 
                if($i===0) // first loop
                {
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                }
                else
                {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
 
                if(count($this->column_searchDet) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }
         
        // if(isset($_POST['order'])) // here order processing
        // {
        //     $this->db->order_by($this->column_orderDet[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        // } 
        // else if(isset($this->orderDet))
        // {
        //     $order = $this->orderDet;
        //     $this->db->order_by(key($order), $order[key($order)]);
        // }
        $this->db->order_by("a.idunit","asc");
        $this->db->order_by("a.idprogram","asc");
        $this->db->order_by("a.idkegiatan","asc");
        // $this->db->order_by("a.idsubkegiatan","asc");

    }
 
    function get_datatablesDet()
    {
        $this->_get_datatables_queryDet();
        if($_POST['length'] != -1)
        $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }
 
    function count_filteredDet()
    {
        $this->_get_datatables_queryDet();
        $query = $this->db->get();
        return $query->num_rows();
    }
 
    public function count_allDet()
    {
        $this->db->from($this->tabelDet);
        return $this->db->count_all_results();
    }

    //------bisa komputer belum.... 

    function savehargabeli(){
        $this->db->trans_begin();;
        $idbarang = $this->input->post("idbarang");
        $idsuplieryangdipakai = isset($_POST["suplieryangdipakai"]) ? $this->input->post("suplieryangdipakai") : "Tidak Ada";
      //  echo "ini yang dipakai".$this->input->post("suplieryangdipakai");
        $Sukses = "Y";
        $Pesan  = "T";

        if($idsuplieryangdipakai=="Tidak Ada"){
            $Sukses = "T";
            $Pesan  = "Tidak ada Suplier yang dipilih";
        }

        if($Sukses=="Y"){
            //Perulangan setiap suplier
            $kk = $this->db->query("select * from m_suplier where isdeleted=0")->result_array();
            foreach($kk as $k){
                $idsup = $k["id"];
                $namasup = $k["nama"];
                $harga = isset($_POST["harga_$idsup"]) ? $this->input->post("harga_$idsup") : "0";
                $harga = ($harga == "") ? "0" : $harga;
           //     echo $namasup."harga nya ".$harga; 
                $ypakai = "T";

                if($idsuplieryangdipakai==$idsup){
                    if($harga=="0" || $harga==""){
                        $Sukses = "T";
                        $Pesan  = "Harga Beli untuk Suplier yang dipakai tidak boleh Kosong/Nol";
                        break;
                    }
                    $ypakai = "Y";
                }
                $new["idbarang"] = $idbarang;
                $new["idsuplier"] = $idsup;
                $new["harga"] = $harga;
                $new["ypakai"] = $ypakai;

                $cek = $this->db->query("select id from hargabelibarang where idsuplier='$idsup' and idbarang='$idbarang'")->num_rows();
                if($cek == 0){
                    $this->db->set('id', 'UUID()', FALSE);
                    $this->db->insert("hargabelibarang",$new);
                }else{
                    $this->db->where(array("idsuplier"=> $idsup,"idbarang"=>$idbarang));
                    $this->db->update("hargabelibarang",$new);
                }
            }
        }

        $this->db->trans_commit();
        $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
        return $hasil;
    }

  
    // function savedetail($master,$items){
    //     $this->db->trans_begin();;
    //     $tabel        = $master['tabeldet'];
    //     $tabelmaster  = $master['tabel'];
    //     $iddivisi  = $this->session->userdata("iddivisi");
    //     $action    = $this->input->post("action");
    //     $temp_id   = $this->input->post("temp_id");
    //     $id_name   = $master["id_name"];
    //     $id        = $this->input->post("$id_name");
    //     $Sukses  = "Y";
    //     $Pesan   = "";
    //     $total = 0;
    //     $pajak = 0;
    //     $grandtotal = 0;
    //     $grandakhir = 0;
    //     $potongan = 0;
    //     $terbilang = "";

    //     $data      = []; //array data insert/update
    //     $fieldunik = []; //array for cek unik data
    //     $murni = null;
    //     $perubahan = null;
    //     $totalanggaran = null;

        
        

    //     foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
    //         $field          = $k['nm'];
    //         $value          = $this->input->post("$field");
    //         $jenis          = $k['jns'];
    //         $nilai          = valtodb($jenis,$value);
    //         // $data["$field"] = $nilai;
    //         $unik           = $k['unik'];
    //         $label          = $k['label'];

    //         if($field=="murni"){
    //             $murni = $nilai;
    //         }elseif($field=="perubahan"){
    //             $perubahan = $nilai;
    //         }

    //         if($jenis=="checkbox"){
    //             $data["$field"] = isset($_POST["$field"]) ? "Y" : "T";
    //         }else{
    //             $data["$field"] = valtodb($jenis,$value);
    //         }

    //         if($unik=="Y"){
    //             $dt['kolom'] = $field;
    //             $dt['label'] = $label; //fungsinya buat nanti show
    //             $dt['value'] = $this->input->post("$field");
    //             $fieldunik[]   = $dt;
    //         }
    //     }

    //     $enablePerubahan = (getIdentity("ytaksesperubahan")=="Y") ? true : false;

    //     if(!$enablePerubahan){
    //         if($action=="edit"){
    //             $cek = $this->db->query("select ifnull(perubahan,0) as perubahan from $tabel where id=$id")->row_array();
    //             $perubahan = $cek["perubahan"];
    //         }else{
    //             $perubahan = 0;
    //         }
    //     }

    //     $totalanggaran = $murni + $perubahan;
    //     $data["totalanggaran"] = $totalanggaran;

        

       
    //     if($action=="add"){
    //         $data['isdeleted']        = 0;
    //         $data['useri']      = $this->session->userdata("username");
    //         $data['iduseri']    = $this->session->userdata("iduser");
    //         $data['created']    = date('Y-m-d H:i:s'); 
    //         $data["temp_id"]    = $temp_id;
    //     }elseif($action=="edit"){
    //         $data['usere']      = $this->session->userdata("username");
    //         $data['idusere']    = $this->session->userdata("iduser");
    //         $data['modified']   = date('Y-m-d H:i:s'); 
    //     }
        
    //     if($Sukses=="Y"){
    //         foreach ($fieldunik as $e) { //inisialisasi data valid , 
    //             $kolom  = $e['kolom'];
    //             $label  = $e['label'];
    //             $value  = $e['value'];
   
    //             $kondisi = ($action=="add") ? "": " and id<>'$id'";
    //             $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and temp_id=$temp_id and isdeleted=0 $kondisi")->num_rows();
   
    //             $Sukses = ($ada>0) ? "T":"Y";
    //             if($kolom=="idbarang"){
    //                 $dt = getHargaBeli($value);
    //                 $item = $dt["namabarang"]; 
                    
    //             }else{
    //                 $item = $value;
    //             }
    //             $Pesan  = ($Sukses=="T") ? "$label : $item Sudah ada didalam Detail":"";
    //             if($Sukses=="T"){
    //                break;
    //             }
    //           }
    //     }
        
        

    //        if($Sukses=="Y"){
    //          //eksekusi
            
    //           if($action=="add"){
    //             $this->db->set('id', 'UUID()', FALSE);
    //              $this->db->insert("$tabel",$data);
    //           }elseif($action=="edit"){
    //              $this->db->where("id",$id);
    //              $this->db->update("$tabel",$data);
    //           }

    //           //kalkulasikan kegiatan dan program dan induk 
    //           $ceki = $this->db->query("select idunit,idprogram,idkegiatan from $tabel where id=$id")->row_array();
    //           $idkegiatan = $ceki["idkegiatan"];
    //           $idprogram = $ceki["idprogram"];
    //           $idunit = $ceki["idunit"];

    //           $databukti = $this->db->query("select * from $tabelmaster where temp_id=$temp_id")->row_array();
    //           $tahun = $databukti["tahun"];
    //           $jmlkegiatan = kalkulasiKegiatan($tahun,$idkegiatan,$temp_id);
    //           $jmlprogram = kalkulasiProgram($tahun,$idprogram,$temp_id);
    //           $jmlunit = kalkulasiUnit($tahun,$idunit,$temp_id);
              
            

    //           //total               -> jadi persediaan 
    //           //potongan            -> pendapatan 
    //           //totalbayarsblmpajak -> total-potongan 
    //           //pajak               = 10* totalbayarsebelumpajak 
    //           //totalsetelahpajak   = totalbayarsebelumpajak + pajak 

    //           //urutannya = total, potongan, grandtotal, pajak, grandakhir

              
             
    //           ///batas

    //           $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
    //           $this->db->update("$tabelmaster",$new);
              
    //           $Pesan = "Berhasil";
    //        }

         

    //     $this->db->trans_commit();
    //     $hasil    = array('Sukses'    => $Sukses,
    //                       'Pesan'     => $Pesan,
    //                       "data"      => array( "transaksi"   => "AnggaranTahunan",
    //                                             "total"       => convMoney($total),
    //                                             "pajak"       => convMoney($pajak),
    //                                             "grandtotal"  => convMoney($grandtotal),
    //                                             "grandakhir"  => convMoney($grandakhir),
    //                                             "terbilang"   => $terbilang
    //                                           ),
    //                      "disablemaster" =>  ["transaksi"=>$master["controller"],
    //                                            "content" => [["id"=>"idsuplier","enable"=>"Y"]]
    //                                                             ]
    //                     );
    //     return $hasil;

    // }

   
  
   
    function approverealisasi($approve,$id,$idpaket){
        $this->db->trans_begin();
        
        /*
        1. update t_inputrealisasidet sdh
        2. update t_inputbelanjadet sdh
        3. update t_inputbelanja sdh
        4. update t_masteranggarantahunandet - $idsubkegiatan
        5. update t_masteranggarantahunandet - $idkegiatan
        6. update t_masteranggarantahunandet - $idprogram
        7. update t_masteranggarantahunandet - $idunit
        7. update t_masteranggarantahunan - $idunit

        $kolom2 penting = 
        realisasifisik
        realisasikeuangan
        %keuangan
        */
        $tabel1 = "t_inputrealisasidet"; //tabel untuk realisasi (isi dari rincian belanja) //disini tempat input realisasi fisik. ambil realisasi fisik yang terakhir per 
        $tabel2 = "t_inputbelanjadet"; //tabel detail input belanja ada 2 level : level 1 = judul , level 2 = rincian
        $tabel3 = "t_inputbelanja";
        $tabel4 = "t_masteranggarantahunandet";
        $status = "";

        if($approve=="approve"){
            $status = "C";
        }else{
            $status = "O";
        }

        //TODO 1
        $this->db->query("update $tabel1 set status='$status' where id='$id' ");
        // echo $this->db->last_query();
        //2 t_inputbelanjadet (update paket) 
        $datapaket = updatePaket($idpaket);
        // echo "ini idpaket $idpaket <br>";
        //3. update t_inputbelanja (update belanja)
        $p = $this->db->query("select temp_id from $tabel2 where id='$idpaket'")->row_array();
        // echo $this->db->last_query();
        $temp_idbelanja = $p["temp_id"];

        updateBelanja($temp_idbelanja);

        //3. update subkegiatan 
        $dtbelanja = $this->db->query("select * from $tabel3 where temp_id=$temp_idbelanja")->row_array();
        $tahun = $dtbelanja["tahun"];
        $idsubkegiatan = $dtbelanja["idsubkegiatan"];
        $idkegiatan = $dtbelanja["idkegiatan"];
        $idprogram = $dtbelanja["idprogram"];
        $idunit = $dtbelanja["idunit"];

        $ang = $this->db->query("select temp_id from t_masteranggarantahunandet where idsubkegiatan='$idsubkegiatan' and tahun='$tahun'")->row_array();
        $temp_idanggaran = $ang["temp_id"];

        //3. update subkegiatan
        updateSubKegiatan($temp_idanggaran,$idsubkegiatan,$tahun);
        updateKegiatan($temp_idanggaran,$idkegiatan,$tahun);
        updateProgram($temp_idanggaran,$idprogram,$tahun);
        updateUnit($temp_idanggaran,$idunit,$tahun);
        updateMasterAnggaran($temp_idanggaran,$tahun);

        $this->db->trans_commit();

        $hasil = array("Sukses"=>"Y","Pesan"=>"Berhasil","datapaket"=>$datapaket);
        return $hasil;



    }

    function saverealisasi($master,$items){
        $this->db->trans_begin();;
        $tabel        = $master['tabel'];
        $tabelmaster  = "t_inputbelanjadet";
        $iddivisi  = $this->session->userdata("iddivisi");
        $action    = $this->input->post("action");
        $idpaket   = $this->input->post("idpaket");
        $id_name   = $master["id_name"];
        $id        = $this->input->post("$id_name");
        $Sukses  = "Y";
        $Pesan   = "";
        $total = 0;
        $pajak = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $potongan = 0;
        $terbilang = "";

        $data      = []; //array data insert/update
        $fieldunik = []; //array for cek unik data
        $murni = null;
        $perubahan = null;
        $totalanggaran = null;

        $a = $this->db->query("select temp_id,idsatuan from t_inputbelanjadet where id='$idpaket'")->row_array();
        $temp_idbelanja = $a["temp_id"];
        $idsatuan = $a["idsatuan"];
        $data["idsatuan"] = $idsatuan;
        $b = $this->db->query("select * from t_inputbelanja where temp_id=$temp_idbelanja")->row_array();
        $data["idunit"] = $b["idunit"];
        $data["idprogram"] = $b["idprogram"];
        $data["idkegiatan"] = $b["idkegiatan"];
        $data["idsubkegiatan"] = $b["idsubkegiatan"];

        // $data["idunit"] = $b["idunit"];

        $volume = 0;
        $harga  = 0;
        

        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field          = $k['nm'];
            $value          = $this->input->post("$field");
            $jenis          = $k['jns'];
            $nilai          = valtodb($jenis,$value);
            // $data["$field"] = $nilai;
            $unik           = $k['unik'];
            $label          = $k['label'];

            if($field=="volume"){
                $volume = $nilai;
            }elseif($field=="harga"){
                $harga = $nilai;
            }

           

            if($jenis=="checkbox"){
                $data["$field"] = isset($_POST["$field"]) ? "Y" : "T";
            }else{
                $data["$field"] = valtodb($jenis,$value);
            }

            if($unik=="Y"){
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }

        $total = floatval($volume) * floatval($harga);
        
        $data["total"] = $total;
        $data["harga"] = $harga;


       
        if($action=="add"){
            $data['isdeleted']        = 0;
            $data['useri']      = $this->session->userdata("username");
            $data['iduseri']    = $this->session->userdata("iduser");
            $data['created']    = date('Y-m-d H:i:s'); 
            $data["idpaket"]    = $idpaket;
            $data["status"]     = "O";
        }elseif($action=="edit"){
            $data['usere']      = $this->session->userdata("username");
            $data['idusere']    = $this->session->userdata("iduser");
            $data['modified']   = date('Y-m-d H:i:s'); 
        }
        
        if($Sukses=="Y"){
            foreach ($fieldunik as $e) { //inisialisasi data valid , 
                $kolom  = $e['kolom'];
                $label  = $e['label'];
                $value  = $e['value'];
   
                $kondisi = ($action=="add") ? "": " and id<>'$id'";
                $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and idpaket=$idpaket and isdeleted=0 $kondisi")->num_rows();
   
                $Sukses = ($ada>0) ? "T":"Y";
                if($kolom=="idbarang"){
                    $dt = getHargaBeli($value);
                    $item = $dt["namabarang"]; 
                    
                }else{
                    $item = $value;
                }
                $Pesan  = ($Sukses=="T") ? "$label : $item Sudah ada didalam Detail":"";
                if($Sukses=="T"){
                   break;
                }
              }
        }

        //cek apakah mencukupi kuota realisasi.  
         $k = $this->db->query("select total from t_inputbelanjadet where id='$idpaket'")->row_array();
         $pagupaket = $k["total"];
         //sdh input 
         if($action=="add"){
             $kondx = "";
         }else{
             $kondx = "and id<>'$id'";
         }

         
         $i = $this->db->query("select ifnull(sum(total),0) as sdginput from t_inputrealisasidet where idpaket='$idpaket' and isdeleted=0 and status='O' $kondx")->row_array();
         $sdginput = $i["sdginput"];
         $r = $this->db->query("select ifnull(sum(total),0) as sdhinput from t_inputrealisasidet where idpaket='$idpaket' and isdeleted=0 and status='C' $kondx")->row_array();
         $sdhinput = $r["sdhinput"];

         $sisapagu = $pagupaket - ($sdhinput+$sdginput);

         $akaninput = $total;

         $sisa = $pagupaket - ($sdginput+$sdhinput) - $akaninput;

         if($sisa<0){
             $Sukses = "T";
             $Pesan  = "Gagal, 
                        Input Realisasi = ".convMoneyCustom($akaninput,0).",
                        Pagu = ".convMoneyCustom($pagupaket,0).",
                        Sedang Input (Belum Approve) = ".convMoneyCustom($sdginput,0).", 
                        Sudah Realisasi (Approve) = ".convMoneyCustom($sdhinput,0).",
                        Sisa Pagu Tersedia = ".convMoneyCustom($sisapagu,0);

         }


         if($Sukses=="Y"){
             //cek apakah inputan di bulan yang dan tahun yang sama sdh ada??
             $bulan = date("m");
             $tahun = date("Y");

             $adainput = $this->db->query("select * from t_inputrealisasidet where month(created)='$bulan' and year(created)='$tahun'
                                           and month(created)='$bulan' and idpaket='$idpaket' and isdeleted=0")->row_array();
             if($adainput>0){
                 $Sukses = "T";
                 $Pesan  = "Gagal, Periode Realisasi Bulan $bulan , Tahun $tahun sdh diinput";
             }

             //apakah sdh ad inputan tsb?

         }


           if($Sukses=="Y"){
             //eksekusi
            
              if($action=="add"){
                $this->db->set('id', 'UUID()', FALSE);
                 $this->db->insert("$tabel",$data);
              }elseif($action=="edit"){
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }

              

              //kalkulasikan kegiatan dan program dan induk 
            //   $ceki = $this->db->query("select idunit,idprogram,idkegiatan from $tabel where id=$id")->row_array();
            //   $idkegiatan = $ceki["idkegiatan"];
            //   $idprogram = $ceki["idprogram"];
            //   $idunit = $ceki["idunit"];

            //   $databukti = $this->db->query("select * from $tabelmaster where temp_id=$temp_id")->row_array();
            //   $tahun = $databukti["tahun"];

            //   $jmlkegiatan = kalkulasiKegiatan($tahun,$idkegiatan,$temp_id);
            //   $jmlprogram = kalkulasiProgram($tahun,$idprogram,$temp_id);
            //   $jmlunit = kalkulasiUnit($tahun,$idunit,$temp_id);
              
            

              //total               -> jadi persediaan 
              //potongan            -> pendapatan 
              //totalbayarsblmpajak -> total-potongan 
              //pajak               = 10* totalbayarsebelumpajak 
              //totalsetelahpajak   = totalbayarsebelumpajak + pajak 

              //urutannya = total, potongan, grandtotal, pajak, grandakhir

              
             
              ///batas

            //   $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
            //   $this->db->update("$tabelmaster",$new);
              
              $Pesan = "Berhasil";
           }

         

        $this->db->trans_commit();
        $hasil    = array('Sukses'    => $Sukses,
                          'Pesan'     => $Pesan,
                          "data"      => array( "transaksi"   => "AnggaranTahunan",
                                                "total"       => convMoney($total),
                                                "pajak"       => convMoney($pajak),
                                                "grandtotal"  => convMoney($grandtotal),
                                                "grandakhir"  => convMoney($grandakhir),
                                                "terbilang"   => $terbilang
                                              ),
                         "disablemaster" =>  ["transaksi"=>$master["controller"],
                                               "content" => [["id"=>"idsuplier","enable"=>"Y"]]
                                                                ]
                        );
        return $hasil;

    }

    function savemaster($master,$items,$mode){
        // $this->db->trans_begin();;
        $tabel       = $master['tabel'];
        $tabeldetail = $master["tabeldet"];
        $iddivisi    = $this->session->userdata("iddivisi");
        $temp_id     = $this->input->post("temp_id");
        $cek         = $this->db->query("select id,temp_id from $tabel where temp_id=$temp_id");
        $ada = $cek->num_rows();
        $status = $this->input->post("status");
        $grandtotal  = 0;
        $total = 0;
        $pajak = 0;
        $grandakhir = 0;

        $jmlemailyangdikirim = 0;
        $jmltotalperusahaan = 0;

        if($ada==0){
            $action = "add";
            $id = "";
            // $nobukti            = getNobuktiNew("BL",$iddivisi);
            $nobukti            = setKodePaket();
            $status             = "O";
        }else{
            $action = "edit";
            $kd = $cek->row_array();
            $id = $kd["id"];
            $nobukti = $this->input->post("nobukti");
            $status  = $this->input->post("status");
        }

        
        $data      = []; //array data insert/update
        $fieldunik = []; //array for cek unik data
        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field          = $k['nm'];
            $value          = $this->input->post("$field");
            $jenis          = $k['jns'];
            $data["$field"] = valtodb($jenis,$value);
            $unik           = $k['unik'];
            $label          = $k['label'];
            if($unik=="Y"){
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }

       
        if($action=="add"){
            //kodebukti = HS
            //idproyek = 

            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
            $data["num"]        = $k["maxnum"]; 
            $data["iddivisi"]   = $iddivisi;
            $data["nobukti"]    = $nobukti;
            $data['isdeleted']        = 0;
            $data['useri']      = $this->session->userdata("username");
            $data['iduseri']    = $this->session->userdata("iduser");
            $data['created']    = date('Y-m-d H:i:s'); 
            $data["status"]     = "O";
            $data["temp_id"]    = $temp_id;
            $data["tglinvoice"] = date("Y-m-d");


        }elseif($action=="edit"){
            $data['usere']      = $this->session->userdata("username");
            $data['idusere']    = $this->session->userdata("iduser");
            $data['modified']   = date('Y-m-d H:i:s'); 

        }

        $Sukses  = "Y";
        $Pesan   = "";

        if($action=="edit" && $status!="O"){
            $Sukses = "T";
            $Pesan  = "Status bukan O, Gagal Edit";
        }

        //cek apakah sdh ada inputan seelumnya
        $tahun = $this->input->post("tahun");
        

      

        if($Sukses=="Y"){
            foreach ($fieldunik as $e) { //inisialisasi data valid , 
                $kolom  = $e['kolom'];
                $label  = $e['label'];
                $value  = $e['value'];
   
                $kondisi = ($action=="add") ? "": " and id<>'$id'";
                $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and isdeleted=0 $kondisi")->num_rows();
   
                $Sukses = ($ada>0) ? "T":"Y";
                $Pesan  = ($Sukses=="T") ? "$label : $value Sudah digunakan":"";
                if($Sukses=="T"){
                   break;
                }
              }
        }

           if($Sukses=="Y"){


            if(($mode=="simpan" && $action=="add") || $mode=="reload"){
                
                $unit = $this->db->query("select * from m_unit where isdeleted=0")->result_array();
                foreach($unit as $i){
                    $idunit = $i["id"];

                    $units = array();
                    $units["temp_id"] = $temp_id;
                    $units["jenis"]   = "I";
                    $units["idunit"]  = $idunit;
                    $units["tahun"]   = $tahun;
                    $units["isdeleted"]   = 0;
                    $units["murni"]   = 0;
                    $units["perubahan"]   = 0;
                    $units["totalanggaran"]   = 0;

                    $this->db->where($units);
                    $ada = $this->db->get("$tabeldetail")->num_rows();
                    if($ada==0){
                        $units["created"] = date("Y-m-d H:i:s");
                        $units["useri"] = $this->session->userdata("username");
                        $units["iduseri"] = $this->session->userdata("iduser");
                        $this->db->insert("$tabeldetail",$units);
                    }

                    $program = $this->db->query("select * from m_bidangprogram where idunit=$idunit and isdeleted=0")->result_array();
                    foreach($program as $p){
                        $idprogram = $p["id"];
                        $programs = $units;
                        $programs["jenis"] = "P";
                        $programs["idprogram"] = $idprogram;

                        $this->db->where($programs);
                        $ada2 = $this->db->get("$tabeldetail")->num_rows();
                        if($ada2==0){
                            $programs["useri"] = $this->session->userdata("username");
                            $programs["iduseri"] = $this->session->userdata("iduser");
                            $this->db->insert("$tabeldetail",$programs);
                        }

                        $kegiatan = $this->db->query("select * from m_kegiatan where idprogram=$idprogram")->result_array();
                        foreach($kegiatan as $k){
                            $idkegiatan = $k["id"];
                            $kegiatans = $programs;
                            $kegiatans["jenis"] = "K";
                            $kegiatans["idkegiatan"] = $idkegiatan;

                            $this->db->where($kegiatans);
                            $ada2 = $this->db->get("$tabeldetail")->num_rows();
                            if($ada2==0){
                                $kegiatans["useri"] = $this->session->userdata("username");
                                $kegiatans["iduseri"] = $this->session->userdata("iduser");
                                $this->db->insert("$tabeldetail",$kegiatans);
                            }

                            $subkegiatan = $this->db->query("select * from m_subkegiatan where idkegiatan=$idkegiatan")->result_array();
                            foreach($subkegiatan as $s){
                                $idsubkegiatan = $s["id"];
                                $subkegiatans = $kegiatans;
                                $subkegiatans["jenis"] = "S";
                                $subkegiatans["idsubkegiatan"] = $idsubkegiatan;
    
                                $this->db->where($subkegiatans);
                                $ada2 = $this->db->get("$tabeldetail")->num_rows();
                                if($ada2==0){
                                    $subkegiatans["useri"] = $this->session->userdata("username");
                                    $subkegiatans["iduseri"] = $this->session->userdata("iduser");
                                    $this->db->insert("$tabeldetail",$subkegiatans);
                                }
    
                            }

                        }
                    }

                    
                    
                  
                    
                }
                //jika blm ada => insert 
                //jika sdh ada -> Update Pagu
                //jenis kolom = I/K/P/S , INDUK/PROGRAM/KEGIATAN/SUB KEGIATAN.
                //idjenis,idinduk,idprogram,idkegiatan,idsubkegiatan,tahun,
  
              }

             
             //eksekusi
              if($action=="add"){
                $this->db->set('id', 'UUID()', FALSE);
                 $this->db->insert("$tabel",$data);
              }elseif($action=="edit"){
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }
              
            
              $databukti  = $this->db->query("select * from $tabel where temp_id=$temp_id")->row_array();
              $datadetail = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0");

              if($mode=="posting"){
                  //cek sdh ada detail belum.
                  if($Sukses=="Y"){
                    if($datadetail->num_rows()==0){
                        $Sukses = "T";
                        $Pesan = "Gagal Posting, Belum ada Detail";
                    }
                  }

                  if($Sukses=="Y"){

                    //perulangan sub -> 
                    $subkegiatan = $this->db->query("update t_masteranggarantahunandet 
                                   set totalanggaran=murni+perubahan
                                   where jenis='S' and isdeleted=0 and temp_id=$temp_id");
                  
                
                   //reload 
                   //perulangan subkegiatan 
                   $kegiatan = $this->db->query("select * from t_masteranggarantahunandet 
                                                    where jenis='K' and isdeleted=0 and temp_id=$temp_id")->result_array();
                   foreach($kegiatan as $s){
                       $idkegiatan = $s["idkegiatan"];

                       $cek = $this->db->query("select nama from m_kegiatan where id=$idkegiatan")->row_array();
                       $namakegiatan = $cek["nama"];
                       $iddetail = $s["id"];
                       $hs = kalkulasiKegiatan($tahun,$idkegiatan,$temp_id);
                    //    print_r($hs);

                   

                       $this->db->where("id",$iddetail);
                       $this->db->update("$tabeldetail",$hs);
                   }

                   $program = $this->db->query("select * from t_masteranggarantahunandet 
                                                where jenis='P' and isdeleted=0 and temp_id=$temp_id")->result_array();
                    foreach($program as $p){
                        $idprogram = $p["idprogram"];
                        $iddetail = $p["id"];
                        $hs = kalkulasiProgram($tahun,$idprogram,$temp_id);
                        $this->db->where("id",$iddetail);
                        $this->db->update("$tabeldetail",$hs);
                    }

                    $unit = $this->db->query("select * from t_masteranggarantahunandet 
                                                where jenis='I' and isdeleted=0 and temp_id=$temp_id")->result_array();
                    foreach($unit as $u){
                        $idunit = $u["idunit"];
                        $iddetail = $u["id"];
                        $hs = kalkulasiUnit($tahun,$idunit,$temp_id);
                        $this->db->where("id",$iddetail);
                        $this->db->update("$tabeldetail",$hs);
                    }
                  
                     $up = kalkulasiAnggaran($tahun,$temp_id);
                     $up["status"] = "C";
                     $this->db->where("temp_id",$temp_id);
                     $this->db->update("$tabel",$up);

                     
                  }

             }else{
                $Pesan = "Berhasil";
             }
              
           }

        // $this->db->trans_commit();
     

        $terbilang = "Rp ".number_format($grandtotal,2,",",".")." == ".terbilang($grandtotal)." ==";

        $hasil    = array('Sukses'    => $Sukses,
                          'Pesan'     => $Pesan,
                          "Nobukti"   => $nobukti,
                          "temp_id"   => $temp_id,
                          "Status"    => $status,
                          "Mode"      => $mode,
                          "data"      => array( "transaksi"   => "Pembelian",
                                                "total"       => convMoney($total),
                                                "pajak"       => convMoney($pajak),
                                                "grandtotal"  => convMoney($grandtotal),
                                                "grandakhir"  => convMoney($grandakhir),
                                                "terbilang"   => $terbilang,
                                                "jmlemailyangdikirim" => $jmlemailyangdikirim,
                                                "jmltotalperusahaan" => $jmltotalperusahaan
                                     )
                        );
        return $hasil;

    }

    function saveAkses(){
        $idlevel = $this->input->post("idlevel");
        $scope   = $this->input->post("scope");
        $menu = $this->db->query("select id,menu,level as menulevel from menu where scope='$scope' order by id asc")->result_array();
        foreach($menu as $m){
            $idmenu    = $m["id"];
            $data = array(
                            "idlevel"   => $idlevel,
                            "idmenu"    => $idmenu,
                            "menu"      => $m["menu"],
                            "menulevel" => $m["menulevel"],
                            "akses"     => isset($_POST["akses_$idmenu"]) ? "Y" : "T",
                            "add"       => isset($_POST["add_$idmenu"]) ? "Y" : "T",
                            "edit"      => isset($_POST["edit_$idmenu"]) ? "Y" : "T",
                            "delete"    => isset($_POST["delete_$idmenu"]) ? "Y" : "T",
                            "print"     => isset($_POST["print_$idmenu"]) ? "Y" : "T"
                        );
            $cek = $this->db->query("select id from detailakses where idlevel='$idlevel' and idmenu='$idmenu'")->num_rows();
            if($cek == 0){
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("detailakses",$data);
            }else{
                $this->db->where(array("idlevel"=> $idlevel,"idmenu"=>$idmenu));
                $this->db->update("detailakses",$data);
            }
        }
        $hasil    = array('Sukses'=>"Y",'Pesan'=>"Berhasil");
        return $hasil;

    }


    function saveM7($master,$items){
        $this->db->trans_begin();;
        $id_name   = $master['id_name']; //mendapatkan name element id
        $id        = $this->input->post("$id_name");
        $action    = $this->input->post('action');
        $tabel     = $master['tabel'];
        $data      = []; //array data insert/update
        $fieldunik = []; //array for cek unik data
        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field          = $k['nm'];
            $value          = $this->input->post("$field");
            $jenis          = $k['jns'];
            if($jenis=="checkbox"){
                $data["$field"] = isset($_POST["$field"]) ? "Y" : "T";
            }else{
                $data["$field"] = valtodb($jenis,$value);
            }
           
            $unik           = $k['unik'];
            $label          = $k['label'];
            if($unik=="Y"){
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }
        
        if($action=="add"){
            //cek last 
            // $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
            // $data["num"]        = $k["maxnum"]; 
            $data['isdeleted']  = 0;
            $data['useri']      = $this->session->userdata("username");
            $data['iduseri']    = $this->session->userdata("iduser");
            $data['created']    = date('Y-m-d H:i:s'); 
        }elseif($action=="edit"){
            $data['usere']      = $this->session->userdata("username");
            $data['idusere']    = $this->session->userdata("iduser");
            $data['modified']   = date('Y-m-d H:i:s'); 
        }
        $Sukses  = "Y";
        $Pesan   = "";
        
        foreach ($fieldunik as $e) { //inisialisasi data valid , 
             $kolom  = $e['kolom'];
             $label  = $e['label'];
             $value  = $e['value'];

             $kondisi = ($action=="add") ? "": " and id<>'$id'";
             $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and isdeleted=0 $kondisi")->num_rows();

             $Sukses = ($ada>0) ? "T":"Y";
             $Pesan  = ($Sukses=="T") ? "$label : $value Sudah digunakan":"";
             if($Sukses=="T"){
                break;
             }

           }

           if($Sukses=="Y"){
             //eksekusi
              if($action=="add"){
                 $this->db->set('id', 'UUID()', FALSE); 
                 $this->db->insert("$tabel",$data);
              }elseif($action=="edit"){
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }
              
              $Pesan = "Berhasil";
           }
        

           $this->db->trans_commit();
        $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
        return $hasil;

    }
   
    function hpsM7($tabelmaster,$syarathapus,$id){
        //cek syarat hapus dulu.
        $Sukses = "Y";
        $this->db->trans_begin();;

        foreach ($syarathapus as $s) {
          $tabel       = $s['tabel'];
          $relasikolom = $s['relasikolom'];
          $pesan_gagal = $s['pesan_gagal'];
          $ada = $this->db->query("select $relasikolom from $tabel where $relasikolom='$id' and isdeleted=0")->num_rows();
          if($ada>0){
            $Sukses = "T";
            $Pesan  = $pesan_gagal;
            break; 
          }
        }

        if($Sukses=="Y"){
            $this->db->where("id",$id);
            $this->db->update("$tabelmaster",array("isdeleted"=>"1","iduserd"=>$this->session->userdata("iduser"),"deleted"=>date("Y-m-d H:i:s")));
            $Pesan = "Berhasil";
        }
        $this->db->trans_commit();
        return array('Sukses'=>$Sukses,"Pesan"=>$Pesan);
    }

    function hapusdetail($tabeldetail,$tabelmaster,$syarathapus,$id,$temp_id,$controller){
        //cek syarat hapus dulu.
        $Sukses = "Y";
        $this->db->trans_begin();;

        foreach ($syarathapus as $s) {
          $tabel       = $s['tabel'];
          $relasikolom = $s['relasikolom'];
          $pesan_gagal = $s['pesan_gagal'];
          $ada = $this->db->query("select $relasikolom from $tabel where $relasikolom='$id' and hps=0")->num_rows();
          if($ada>0){
            $Sukses   = "T";
            $Pesan    = $pesan_gagal;
            $hasil    = array('Sukses' => $Sukses,
                              'Pesan'  => $Pesan);
            break; 
          }
        }

        if($Sukses=="Y"){
            $this->db->where("id",$id);
            $data["isdeleted"] = "1";
            $data["userd"] = $this->session->userdata("username");
            $data["iduserd"] = $this->session->userdata("iduser");
            $data["deleted"] = date("Y-m-d H:i:s");

            $this->db->update("$tabeldetail",$data);
            
            $jmlperusahaan = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0")->num_rows();
            $new["jmlperusahaan"] = $jmlperusahaan;

             $this->db->update("$tabelmaster",$new);
             
             $Pesan = "Berhasil";

             $hasil    = array('Sukses'    => $Sukses,
             'Pesan'     => $Pesan,
             "data"      => array( "transaksi"   => "Pembelian",
                                //    "total"       => convMoney($total),
                                //    "pajak"       => convMoney($pajak),
                                //    "grandtotal"  => convMoney($grandtotal),
                                //    "grandakhir"  => convMoney($grandakhir),
                                //    "terbilang"   => $terbilang
                                 ),
            "disablemaster" =>  ["transaksi"=>"Pembelian",
                                  "content" => [["id"=>"idsuplier","enable"=>"Y"]]
                                                   ]
           );

        }
        $this->db->trans_commit();
        return $hasil;
    }

    function hapusrealisasi($id){
        //cek syarat hapus dulu.
        $Sukses = "Y";
        $this->db->trans_begin();;

        if($Sukses=="Y"){
            $this->db->where("id",$id);
            $data["isdeleted"] = "1";
            $data["userd"] = $this->session->userdata("username");
            $data["iduserd"] = $this->session->userdata("iduser");
            $data["deleted"] = date("Y-m-d H:i:s");

            $this->db->update("t_inputrealisasidet",$data);
            
           
             
             $Pesan = "Berhasil";

             $hasil    = array('Sukses'    => $Sukses,
             'Pesan'     => $Pesan,
             "data"      => array( "transaksi"   => "Pembelian",
                                //    "total"       => convMoney($total),
                                //    "pajak"       => convMoney($pajak),
                                //    "grandtotal"  => convMoney($grandtotal),
                                //    "grandakhir"  => convMoney($grandakhir),
                                //    "terbilang"   => $terbilang
                                 ),
            "disablemaster" =>  ["transaksi"=>"Pembelian",
                                  "content" => [["id"=>"idsuplier","enable"=>"Y"]]
                                                   ]
           );

        }
        $this->db->trans_commit();
        return $hasil;
    }

    
}