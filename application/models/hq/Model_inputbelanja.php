<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_inputbelanja extends CI_Model{
    var $tabel;
    var $column_order;
    var $column_search;
    var $order;

    var $tabelDet;
    var $column_orderDet;
    var $column_searchDet;
    var $orderDet;
    var $temp_id;

    function set_variable($tabel,$column_order,$column_search,$order) {
        $this->tabel         = $tabel;
        $this->column_order  = $column_order;
        $this->column_search = $column_search;
        $this->order         = $order;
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


        $this->db->select("a.*,concat(b.kode,' - ',b.nama) as subkegiatan,d.nama as kegiatan,c.nama as namabelanja ");
        $this->db->from($this->tabel);
        // $this->db->join("t_masteranggarantahunandet b","a.idsubkegiatan=b.id","left");
        $this->db->join("m_subkegiatan b","b.id=a.idsubkegiatan","left");// ON a.idsubkegiatan=e.id
        $this->db->join("m_kegiatan d","d.id=a.idkegiatan","left");// ON a.idsubkegiatan=e.id
        $this->db->join("m_belanja c","a.id_blj6=c.id","left");// ON a.idsubkegiatan=e.id
        $this->db->where("a.isdeleted",0);

        $level = $this->session->userdata("level");
        $idkegiatan = $this->session->userdata("idkegiatan");

        if($level=="ADMIN KEGIATAN"){
            $this->db->where("a.idkegiatan",$idkegiatan);
        }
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

        $this->db->order_by("a.idsubkegiatan","asc");
        $this->db->order_by("a.nourut","asc");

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
        $this->db->select("a.*,c.satuan,h.status");
        $this->db->from($this->tabelDet);
        $this->db->join("m_satuanpaket c","a.idsatuan=c.id","left");
        $this->db->join("t_inputbelanja h","a.temp_id=h.temp_id","left");
  
        $kondisi = ["a.temp_id"=>$this->temp_id,"a.isdeleted"=>"0","a.level"=>1];                  
        $this->db->where($kondisi);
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
        $this->db->order_by("a.nourut","asc");
        // $this->db->order_by("a.idparent","asc");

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

  
    function savedetail($master,$items){
        $this->db->trans_begin();;
        $tabel        = $master['tabeldet'];
        $tabelmaster  = $master['tabel'];
        $iddivisi  = $this->session->userdata("iddivisi");
        $action    = $this->input->post("action");
        $temp_id   = $this->input->post("temp_id");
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
        $qty = null;
        $volume = null;
        $harga = null;

        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field          = $k['nm'];
            $value          = $this->input->post("$field");
            $jenis          = $k['jns'];
            $nilai          = valtodb($jenis,$value);
            $data["$field"] = $nilai;
            $unik           = $k['unik'];
            $label          = $k['label'];

            if($field=="qty"){
                $qty = $nilai;
            }elseif($field=="harga"){
                $harga = $nilai;
            }elseif($field=="volume"){
                $volume = $nilai;
            }

            if($unik=="Y"){
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }

        
        
        if($Sukses=="Y"){
            if($action=="add"){
                $data["level"]      = 1;
                $data['isdeleted']  = 0;
                $data['useri']      = $this->session->userdata("username");
                $data['iduseri']    = $this->session->userdata("iduser");
                $data['created']    = date('Y-m-d H:i:s'); 
                $data["temp_id"]    = $temp_id;
            }elseif($action=="edit"){
                $data["level"]      = 1;
                $data['usere']      = $this->session->userdata("username");
                $data['idusere']    = $this->session->userdata("iduser");
                $data['modified']   = date('Y-m-d H:i:s'); 
            }
    
        }

       
        
        
        if($Sukses=="Y"){
            foreach ($fieldunik as $e) { //inisialisasi data valid , 
                $kolom  = $e['kolom'];
                $label  = $e['label'];
                $value  = $e['value'];
   
                $kondisi = ($action=="add") ? "": " and id<>'$id'";
                $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and temp_id=$temp_id and isdeleted=0 $kondisi")->num_rows();
   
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

           if($Sukses=="Y"){
             //eksekusi
              if($action=="add"){
                $this->db->set('id', 'UUID()', FALSE);
                 $this->db->insert("$tabel",$data);
              }elseif($action=="edit"){
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }
              
              
              
           }

         

        $this->db->trans_commit();
        $hasil    = array('Sukses'    => $Sukses,
                          'Pesan'     => $Pesan,
                          "data"      => array( "transaksi"   => "Pembelian",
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

    function savesubdetail($master,$items){
        $this->db->trans_begin();;
        $tabel        = $master['tabeldet'];
        $tabelmaster  = $master['tabel'];
        $iddivisi  = $this->session->userdata("iddivisi");
        $action    = $this->input->post("action");
        $temp_id   = $this->input->post("temp_id");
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
        $qty = null;
        $volume = null;
        $harga = null;

        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field          = $k['nm'];
            $value          = $this->input->post("$field");
            $jenis          = $k['jns'];
            $nilai          = valtodb($jenis,$value);
            $data["$field"] = $nilai;
            $unik           = $k['unik'];
            $label          = $k['label'];

            if($field=="qty"){
                $qty = $nilai;
            }elseif($field=="harga"){
                $harga = $nilai;
            }elseif($field=="volume"){
                $volume = $nilai;
            }

            if($unik=="Y"){
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }

        $idbarang   = $this->input->post("idbarang");
      

        //hitung total
        $total = floatval($volume) * floatval($harga);
        
        $data["total"] = $total;
        $data["sisa"] = $total;
        $data["harga"] = $harga;

        //CEK JUMLAH TARGET SAMA TIDAK DENGAN TOTAL
        $target_bl_1  = valtodb('formatmoney',$this->input->post("target_bl_1"));
        $target_bl_2  = valtodb('formatmoney',$this->input->post("target_bl_2"));
        $target_bl_3  = valtodb('formatmoney',$this->input->post("target_bl_3"));
        $target_bl_4  = valtodb('formatmoney',$this->input->post("target_bl_4"));
        $target_bl_5  = valtodb('formatmoney',$this->input->post("target_bl_5"));
        $target_bl_6  = valtodb('formatmoney',$this->input->post("target_bl_6"));
        $target_bl_7  = valtodb('formatmoney',$this->input->post("target_bl_7"));
        $target_bl_8  = valtodb('formatmoney',$this->input->post("target_bl_8"));
        $target_bl_9  = valtodb('formatmoney',$this->input->post("target_bl_9"));
        $target_bl_10 = valtodb('formatmoney',$this->input->post("target_bl_10"));
        $target_bl_11 = valtodb('formatmoney',$this->input->post("target_bl_11"));
        $target_bl_12 = valtodb('formatmoney',$this->input->post("target_bl_12"));

        $alltarget    = $target_bl_1 + $target_bl_2 + $target_bl_3 + $target_bl_4 + $target_bl_5 + $target_bl_6 + $target_bl_7 + $target_bl_8 + $target_bl_9 + $target_bl_10 + $target_bl_11 + $target_bl_12;

        // echo "ini all target $alltarget and ini total $total";

        if($alltarget!= $total){
            $ket = "";


            if($alltarget<$total){
                $ket = "Lebih Kecil";
            }elseif($alltarget > $total){
                $ket = "Lebih Besar";
            }
            $Sukses = "T";
            $Pesan  = "Jumlah Target Realisasi Bulanan = ".convMoneyCustom($alltarget,0)." 
                       $ket dari 
                       Jumlah Total Nominal Paket yang dianggarkan : ".convMoneyCustom($total,0);
        }

        
        if($Sukses=="Y"){
            if($action=="add"){
                $data["idparent"]   = $this->input->post("idparent");
                $data["level"]      = 2;
                $data['isdeleted']  = 0;
                $data['useri']      = $this->session->userdata("username");
                $data['iduseri']    = $this->session->userdata("iduser");
                $data['created']    = date('Y-m-d H:i:s'); 
                $data["temp_id"]    = $temp_id;
            }elseif($action=="edit"){
                $data['usere']      = $this->session->userdata("username");
                $data['idusere']    = $this->session->userdata("iduser");
                $data['modified']   = date('Y-m-d H:i:s'); 
            }
    
            //cek Kuota Bisa Terpenuhi
            $inputbaru = $total;
            $cekKuotaPagu = cekKuotaPagu($temp_id,$inputbaru,"detail");
            $Sukses = $cekKuotaPagu["Sukses"];
            $Pesan = $cekKuotaPagu["Pesan"];

        }

       
        
        
        if($Sukses=="Y"){
            foreach ($fieldunik as $e) { //inisialisasi data valid , 
                $kolom  = $e['kolom'];
                $label  = $e['label'];
                $value  = $e['value'];
   
                $kondisi = ($action=="add") ? "": " and id<>'$id'";
                $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and temp_id=$temp_id and isdeleted=0 $kondisi")->num_rows();
   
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

           if($Sukses=="Y"){
             //eksekusi
              if($action=="add"){
                $this->db->set('id', 'UUID()', FALSE);
                 $this->db->insert("$tabel",$data);
              }elseif($action=="edit"){
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }
              
              

              //buat perulanangan perkalian lagi 
              if($Sukses=="Y"){
                $this->db->query("update $tabel set total = volume * harga where temp_id=$temp_id and isdeleted=0");
             
                $su      = $this->db->query("select ifnull(sum(total),0) as total from $tabel where temp_id=$temp_id and isdeleted=0");
                
                if($su->num_rows()>0){
                    $suk   = $su->row_array();
                    $total = $suk["total"];
                }
                $new["total"] = $total;
                $new["sisa"] = $total;
                
                $terbilang         = terbilang($total);

                //update 
               
                $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
                $this->db->update("$tabelmaster",$new);
                
                $Pesan = "Berhasil";

              }
              
           }

         

        $this->db->trans_commit();
        $hasil    = array('Sukses'    => $Sukses,
                          'Pesan'     => $Pesan,
                          "data"      => array( "transaksi"   => "Pembelian",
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
        $this->db->trans_begin();;
        $tabel       = $master['tabel'];
        $tabeldetail = $master["tabeldet"];
        $iddivisi    = $this->session->userdata("iddivisi");
        $temp_id     = $this->input->post("temp_id");
        $cek         = $this->db->query("select id,temp_id from $tabel where temp_id=$temp_id");
        $ada = $cek->num_rows();
        $status = $this->input->post("status");
        $grandtotal  = 0;
        $grandakhir  = 0;
        $total = 0;
        $pajak = 0;

        /*
        "total"       => convMoney($total),
                                                "pajak"       => convMoney($pajak),
                                                "grandtotal"  => convMoney($grandtotal),

        */

        if($ada==0){
            $action = "add";
            $id = "";
            $nobukti            = getNobuktiNew("BL",$iddivisi);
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
            $data["tahun"] = date("Y");

            //grandtotal = 0 
           



        }elseif($action=="edit"){
            $data['usere']      = $this->session->userdata("username");
            $data['idusere']    = $this->session->userdata("iduser");
            $data['modified']   = date('Y-m-d H:i:s');
            $data["tahun"] = date("Y");


            // $d1 = $this->db->query("select ifnull(grandtotal,0) as gt from $tabel where temp_id=$temp_id")->row_array();

            // $gt1               = $d1["gt"];
            
            // $potonganpembelian = valtodb("angka",$this->input->post("potonganpembelian"));
            // $grandakhir = $gt1-$potonganpembelian;
            // $data["grandakhir"] = $grandakhir;
            // $data["potonganpembelian"] = $potonganpembelian;

        }
        $Sukses  = "Y";
        $Pesan   = "";

        if($action=="edit" && $status!="O"){
            $Sukses = "T";
            $Pesan  = "Status bukan O, Gagal Edit";
        }

        //cek apakah masih ada status returpembelian yang statusnya O

       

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

        $tahun = date("Y");
        $idsubkegiatan =$this->input->post("idsubkegiatan");
        $dataanggaran = $this->db->query("select * from t_masteranggarantahunan where tahun='$tahun'")->row_array();
        $temp_idanggaran = $dataanggaran["temp_id"];
        
        $datasubkegiatan = $this->db->query("select * from t_masteranggarantahunandet where temp_id=$temp_idanggaran and idsubkegiatan=$idsubkegiatan")->row_array();
        $idunit  = $datasubkegiatan["idunit"];
        $idprogram = $datasubkegiatan["idunit"];
        $idkegiatan = $datasubkegiatan["idkegiatan"];
        $idsubkegiatan = $datasubkegiatan["idsubkegiatan"];

        $data["idunit"] = $idunit;
        $data["idprogram"] = $idprogram;
        $data["idkegiatan"] = $idkegiatan;
        $data["idsubkegiatan"] = $idsubkegiatan;
        

           if($Sukses=="Y"){
             //eksekusi
              if($action=="add"){
                $this->db->set('id', 'UUID()', FALSE);
                 $this->db->insert("$tabel",$data);
              }elseif($action=="edit"){
                 unset($data["tglinvoice"]);
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }
              
                //cek sum detail, dan kemudian update..
              
              $su                = $this->db->query("select ifnull(sum(total),0) as total from $tabeldetail where temp_id=$temp_id and isdeleted=0");
              $total = 0;
              if($su->num_rows()>0){
                  $suk   = $su->row_array();
                  $total = $suk["total"];
              }

              $new["total"] = $total;
             
              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabel",$new);

              $ky = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 ");

              if($mode=="posting"){

                if($ky->num_rows()==0){
                    $Sukses = "T";
                    $Pesan = "Gagal Posting, Belum ada Detail";
                }else{

                    //cek ulang 
                    $cekKuotaPagu = cekKuotaPagu($temp_id,$total,"posting");
                    $Sukses = $cekKuotaPagu["Sukses"];
                    $Pesan  = $cekKuotaPagu["Pesan"];

                    if($Sukses=="Y"){
                        $databukti = $this->db->query("select * from $tabel where temp_id=$temp_id")->row_array();
                        $tahun = $databukti["tahun"];
                        $idsubkegiatan = $databukti["idsubkegiatan"];
                        $dataanggaran = $this->db->query("select * from t_masteranggarantahunan where tahun='$tahun'")->row_array();
                        $temp_idanggaran = $dataanggaran["temp_id"];
                        
                        $datasubkegiatan = $this->db->query("select * from t_masteranggarantahunandet where temp_id=$temp_idanggaran and idsubkegiatan=$idsubkegiatan")->row_array();
                        $idunit  = $datasubkegiatan["idunit"];
                        $idprogram = $datasubkegiatan["idunit"];
                        $idkegiatan = $datasubkegiatan["idkegiatan"];
                        $idsubkegiatan = $datasubkegiatan["idsubkegiatan"];

                        $new["idunit"] = $idunit;
                        $new["idprogram"] = $idprogram;
                        $new["idkegiatan"] = $idkegiatan;
                        $new["status"] = "C";

                        $this->db->where("temp_id",$temp_id);
                        $this->db->update("$tabel",$new);

                        //insert log_anggaran
                        //foreach detail 
                        $datadetail = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0")->result_array();
                        foreach($datadetail as $dd){
                            $log["tahun"] = $tahun;
                            $log["temp_idanggaran"] = $temp_idanggaran;
                            $log["idunit"] = $idunit;
                            $log["idprogram"] = $idprogram;
                            $log["idkegiatan"] = $idkegiatan;
                            $log["idsubkegiatan"] = $idsubkegiatan;
                            $log["temp_idbelanja"] = $temp_id;
                            $log["idpaket"] = $dd["id"];
                            //jenis = custom 
                            $log["idsubkegiatan"] = $idsubkegiatan;
                            $log["created"] = date("Y-m-d H:i:s");
                            $log["isdeleted"] = 0;
                            $log["useri"] = $this->session->userdata("username");

                            //insert belanja 
                            $belanja = $log;
                            $belanja["jenis"] = "paket";
                            $belanja["dk"] = "D";
                            $belanja["nama"]  = $dd["nama"];
                            $belanja["volume"]  = $dd["volume"];
                            $belanja["harga"]  = $dd["harga"];
                            $belanja["idsatuan"]  = $dd["idsatuan"];
                            $belanja["total"]  = $dd["total"];
                            $this->db->insert("log_anggaran",$belanja);

                        }
                        
                        
                    }
                    // $cekPaguBeforePosting = cekPaguBeforePosting($temp_id);


                    // $Pesan = postingInputBelanja($temp_id,"new");
                }
                

             }else{
                $Pesan = "Berhasil";
             }
              
           }

        $this->db->trans_commit();
     

        $terbilang = "Rp ".number_format($grandtotal,2,",",".")." == ".terbilang($grandtotal)." ==";

        $hasil    = array('Sukses'    => $Sukses,
                          'Pesan'     => $Pesan,
                          "Nobukti"   => $nobukti,
                          "Status"    => $status,
                          "Mode"      => $mode,
                          "data"      => array( "transaksi"   => "Pembelian",
                                                "total"       => convMoney($total),
                                                "pajak"       => 0,
                                                "grandtotal"  => 0,
                                                "grandakhir"  => 0,
                                                "terbilang"   => $terbilang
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
            

             $total = 0;
             $pajak = 0;
             $grandtotal = 0;

             
            
             $su      = $this->db->query("select ifnull(sum(total),0) as total from $tabeldetail where temp_id=$temp_id and isdeleted=0");
             if($su->num_rows()>0){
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
             
             
             $terbilang         = terbilang($total);

            
            
             ///batas

             $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
             $this->db->update("$tabelmaster",$new);
             
             $Pesan = "Berhasil";

             $hasil    = array('Sukses'    => $Sukses,
             'Pesan'     => $Pesan,
             "data"      => array( "transaksi"   => "Pembelian",
                                   "total"       => convMoney($total),
                                   "pajak"       => convMoney($pajak),
                                   "grandtotal"  => convMoney($grandtotal),
                                   "grandakhir"  => convMoney($total),
                                   "terbilang"   => $terbilang
                                 ),
            "disablemaster" =>  ["transaksi"=>"Pembelian",
                                  "content" => [["id"=>"idsuplier","enable"=>"Y"]]
                                                   ]
           );

        }
        $this->db->trans_commit();
        return $hasil;
    }


    public function getBlj2($id_blj2){
        $dt = $this->db->query("select * from m_belanja where id=$id_blj2")->row_array();
        
        
        $kondisi = array("level"=>3,"lev1"=>$dt["lev1"],"lev2"=>$dt["lev2"]);

        $this->db->select("id,concat(kode,' - ',nama) as text");
        $this->db->from("m_belanja");
        $this->db->where($kondisi);
        $hasil = $this->db->get()->result_array();


        

        // $hasil = $this->db->query($query)->result_array();
    //    echo $this->db->last_query();
        return json_encode($hasil);
    }

    public function getBlj3($id_blj3){
        $dt = $this->db->query("select * from m_belanja where id=$id_blj3")->row_array();
        
        
        $kondisi = array("level"=>4,"lev1"=>$dt["lev1"],"lev2"=>$dt["lev2"],"lev3"=>$dt["lev3"]);

        $this->db->select("id,concat(kode,' - ',nama) as text");
        $this->db->from("m_belanja");
        $this->db->where($kondisi);
        $hasil = $this->db->get()->result_array();


        

        // $hasil = $this->db->query($query)->result_array();
    //    echo $this->db->last_query();
        return json_encode($hasil);
    }

    public function getBlj4($id_blj4){
        $dt = $this->db->query("select * from m_belanja where id=$id_blj4")->row_array();
        
        
        $kondisi = array("level"=>5,"lev1"=>$dt["lev1"],"lev2"=>$dt["lev2"],"lev3"=>$dt["lev3"],"lev4"=>$dt["lev4"]);

        $this->db->select("id,concat(kode,' - ',nama) as text");
        $this->db->from("m_belanja");
        $this->db->where($kondisi);
        $hasil = $this->db->get()->result_array();


        

        // $hasil = $this->db->query($query)->result_array();
    //    echo $this->db->last_query();
        return json_encode($hasil);
    }

    public function getBlj5($id_blj5){
        $dt = $this->db->query("select * from m_belanja where id=$id_blj5")->row_array();
        
        $kondisi = array("level"=>6,"lev1"=>$dt["lev1"],"lev2"=>$dt["lev2"],"lev3"=>$dt["lev3"],"lev4"=>$dt["lev4"],"lev5"=>$dt["lev5"]);

        $this->db->select("id,concat(kode,' - ',nama) as text");
        $this->db->from("m_belanja");
        $this->db->where($kondisi);
        $hasil = $this->db->get()->result_array();


        

        // $hasil = $this->db->query($query)->result_array();
    //    echo $this->db->last_query();
        return json_encode($hasil);
    }


}