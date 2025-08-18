<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_setorbank extends CI_Model{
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

       
        $iddivisi = $this->session->userdata("iddivisi");
        $kondisi = ["a.isdeleted"=>0,"a.iddivisi"=>$iddivisi];

      
        
        $this->db->select("a.*,b.name as outlet,c.name as kantorpusat");
        $this->db->from($this->tabel);
        $this->db->join("divisi b","a.iddivisi_dari=b.id","left");
        $this->db->join("divisi c","a.iddivisi_ke=c.id","left");
       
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
         
        if(isset($_POST['order'])) // here order processing
        {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } 
        else if(isset($this->order))
        {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }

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
        // $this->db->select("a.*,concat(b.kode,' # ',b.nama) as namabarang,ifnull(e.harga,'0') as hargabeli,c.satuan");
        // $this->db->from($this->tabelDet);
        // $this->db->join("m_barang b","a.idbarang=b.id","left");
        // $this->db->join("m_satuanbarang c","b.idsatuan=c.id","left");
        // $this->db->join("(select a.*,concat(b.kode,' - ',b.nama) as namanya from
        //                   hargabelibarang a
        //                   left join m_suplier b on a.idsuplier=b.id
        //                   where a.ypakai='Y' ) 
        //                   e","e.idbarang=a.idbarang ","left");
        // $kondisi = ["a.temp_id"=>$this->temp_id,"a.isdeleted"=>"0"];                  
        // $this->db->where($kondisi);
        // $i = 0;

        $kondisi = array("a.isdeleted"=>"0","a.temp_id"=>$this->temp_id);

        $this->db->select("a.*,b.namalengkap as pelanggan");
        $this->db->from($this->tabelDet);
        $this->db->join("m_pelanggan b","a.idpelanggan=b.id","left");
        $this->db->where($kondisi);
        $i = 0;

     
        foreach ($this->column_searchDet as $item) // loop column 
        {
            if(ISSET($_POST['search']['value'])){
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
            }
           
            $i++;
        }
         
        if(isset($_POST['order'])) // here order processing
        {
            $this->db->order_by($this->column_orderDet[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } 
        else if(isset($this->orderDet))
        {
            $order = $this->orderDet;
            $this->db->order_by(key($order), $order[key($order)]);
        }

    }
 
    function get_datatablesDet()
    {
        $this->_get_datatables_queryDet();
        if($_POST['length'] != -1)
        $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    public function get_datatablesDetAndroid()
    {
        $this->_get_datatables_queryDet();
      

        $query = $this->db->get();
        return $query->result_array();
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
        $grandtotal = 0;
        $terbilang = "";

        $data      = []; //array data insert/update
        $fieldunik = []; //array for cek unik data
        $qty = null;
        $harga = null;

        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field          = $k['nm'];
            $value          = $this->input->post("$field");
            $jenis          = $k['jns'];
            $nilai          = valtodb($jenis,$value);
            $data["$field"] = $nilai;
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
            $data['isdeleted']        = 0;
            $data['useri']      = $this->session->userdata("username");
            $data['iduseri']    = $this->session->userdata("iduser");
            $data['created']    = date('Y-m-d H:i:s'); 
            $data["temp_id"]    = $temp_id;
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
                $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and temp_id=$temp_id and isdeleted=0 $kondisi")->num_rows();
   
                $Sukses = ($ada>0) ? "T":"Y";
               
                $Pesan  = ($Sukses=="T") ? "Sudah ada didalam Detail":"";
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
              
             

             
              $su      = $this->db->query("select ifnull(sum(grandtotal),0) as grandtotal from $tabel where temp_id=$temp_id and isdeleted=0");
              if($su->num_rows()>0){
                  $suk   = $su->row_array();
                  $grandtotal = $suk["grandtotal"];
              }

             

              $new["grandtotal"] = $grandtotal;
              $terbilang = terbilang($grandtotal);
             
              ///batas

              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabelmaster",$new);
              
              $Pesan = "Berhasil";
           }

         

        $this->db->trans_commit();
        $hasil    = array('Sukses'    => $Sukses,
                          'Pesan'     => $Pesan,
                          "data"      => array( "transaksi"   => "kaskeluar",
                                                "grandtotal"  => convMoney($grandtotal),
                                                "terbilang"   => $terbilang
                                              ),
                         "disablemaster" =>  ["transaksi"=>$master["controller"],
                                               "content" => []
                                                                ]
                        );
        return $hasil;

    }

    public function loaddetail($master)
    {
        $this->db->trans_begin();;
        $Sukses = "Y";
        $Pesan  = "";

        $tabel       = "t_setorkasoutlet";
        $tabeldetail = "t_setorkasoutletdet";
        $temp_id = $this->input->post("temp_id");

        $dtdetail    = $this->db->query("select * from $tabeldetail where isdeleted=0 and temp_id=$temp_id")->result_array();
        // echo $this->db->last_query();
        foreach($dtdetail as $dt){
            $id          = $dt["id"];
            $temp_idjual = $dt["temp_idjual"];
            $this->db->query("update $tabeldetail set isdeleted=1 where id='$id'");
            $this->db->query("update t_penjualanoutlet set ytsetor='O' where temp_id=$temp_idjual");

        }

        //loaddata : 
        $dtjualblmsetor = $this->db->query("select * from t_penjualanoutlet where status='C' and ytsetor='O'")->result_array();
       
        $totaljual = 0;
        $totalHPProduksi = 0;
        $totalHPPNonProduksi = 0;
        $totallaba = 0;

        //hapusdetail --> penjualan ytsetor update ke O 

        foreach($dtjualblmsetor as $ds){
            $temp_idjual         = $ds["temp_id"];
            $tothppproduksi      = $ds["tothppproduksi"];
            $tothppnonproduksi   = $ds["tothppnonproduksi"];
            $grandakhir          = $ds["grandakhir"];
            $nobukti             = $ds["nobukti"];
            $tglinvoice             = $ds["tglinvoice"];
            $idpelanggan             = $ds["idpelanggan"];

            $totaljual           += $grandakhir;
            $totalHPProduksi     += $tothppproduksi;
            $totalHPPNonProduksi += $tothppnonproduksi;

            $laba = $grandakhir - ($tothppproduksi + $tothppnonproduksi);

            $totallaba += $laba;

            $input                     = [];
            $input["temp_idjual"]      = $temp_idjual;
            $input["nobukti"]          = $nobukti;
            $input["tglinvoice"]          = $tglinvoice;
            $input["idpelanggan"]          = $idpelanggan;
            $input["tothppproduksi"]   = $tothppproduksi;
            $input["tothppnonproduksi"]= $tothppnonproduksi;
            $input["totjual"]          = $grandakhir;
            $input["laba"]             = $laba;
            $input["temp_id"]          = $temp_id;
            $input["isdeleted"]        = 0;
            $input["created"]          = date("Y-m-d H:i:s");
            $input["useri"]            = "sistem";
            
            $this->db->insert("$tabeldetail",$input);

            $this->db->query("update t_penjualanoutlet set ytsetor='I' where temp_id=$temp_idjual");

        }

        $upd = [];
        $upd["totaljual"] = $totaljual;
        $upd["totalHPProduksi"] = $totalHPProduksi;
        $upd["totalHPPNonProduksi"] = $totalHPPNonProduksi;
        $upd["totallaba"] = $totallaba;

        $this->db->where("temp_id",$temp_id);
        $this->db->update("$tabel",$upd);

        //loaddata -> cek yang sttausnya O 
        //insert data
        //hitung akumulasi 
        //cekdata

        $this->db->trans_commit();
        $hasil = array('Sukses' => $Sukses,
            'Pesan'     => $Pesan,
            "nourut"    => "",
            "kodebarcode" => "",
            "data"                    => array("transaksi" => "barangjasa",
                "totaljual"           => convMoneyCustom($totaljual, 0),
                "totalHPProduksi"     => convMoneyCustom($totalHPProduksi, 0),
                "totalHPPNonProduksi" => convMoneyCustom($totalHPPNonProduksi, 0),
                "totallaba" => convMoneyCustom($totallaba, 0),
            ),
            "disablemaster" => ["transaksi" => $master["controller"],
                "content" => [["id" => "idpelanggan", "enable" => "T"]],
            ],
        );
        return $hasil;

    }

    public function savemasterfirst($master, $items, $temp_id)
    {
        $this->db->trans_begin();;
        $tabel = $master['tabel'];
        $iddivisi = $master['iddivisi'];
        $user = $master['user'];
        $iduser = $master['iduser'];

        // $iddivisi = $this->session->userdata("iddivisi");
        $grandtotal = 0;
        $grandakhir = 0;
        $potonganpenjualan = 0;
        $ongkoskirim = 0;
        $ongkospotong = 0;
        $total = 0;
        $totaljasaorang = 0;
        $pajak = 0;
        $service_charge = 0;
        $inputbayar = 0;
        $totaljasaorang = 0;
        $kembalian = 0;

        $data = []; //array data insert/update

        //jika belum ada -> buat otomatis untuk default pelanggan 

        $nobukti = getNobuktiNew("SK", $iddivisi);
       

        $data                   = [];
        $data["iddivisi"]       = $iddivisi;
        $data["nobukti"]        = $nobukti;
        $data['isdeleted']      = 0;
        $data['useri']          = $user;
        $data['iduseri']        = $iduser;
        $data['created']        = date('Y-m-d H:i:s');
        $data["status"]         = "O";
        $data["temp_id"]        = $temp_id;
        $data["tanggal"]        = date("Y-m-d");
        $data["tglinvoice"]        = date("Y-m-d");
        $data["ket"] = "Setoran Kas Tanggal ".tglX2Indonesia(date("Y-m-d"));



        $this->db->set('id', 'UUID()', false);
        $this->db->insert("$tabel", $data);

        $this->db->trans_commit();

    }


    function savemaster($master,$items,$mode){
        $this->db->trans_begin();;
        $tabel       = $master['tabel'];
        $iddivisi    = $this->session->userdata("iddivisi");
        $temp_id     = $this->input->post("temp_id");
        $cek         = $this->db->query("select id,temp_id from $tabel where temp_id=$temp_id");
        $ada = $cek->num_rows();
        $status = $this->input->post("status");
        $grandtotal  = 0;

        if($ada==0){
            $action = "add";
            $id = "";
            $nobukti            = getNobuktiNew("SK",$iddivisi);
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

        //cek kas penjualan , saldoakhirnya berapa ?
       

       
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

        //cek apakah ada status lain yang masih O 
       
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

        $tgl_setorbank = $this->input->post("tgl_setorbank");
        if($tgl_setorbank==""){
             $Sukses = "T";
             $Pesan  = "Tgl Setor Bank Masih Kosong";
        }

        unset($data["iddivisi_dari"]);
        unset($data["nobuktisetorkas"]);
        unset($data["tgl_setorkasoutlet"]);
        unset($data["idakunkas"]);
        unset($data["nominalsetor"]);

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

              if($mode=="posting"){
                 $post = postingSetorBank($temp_id,"new");
                 $Sukses = $post["Sukses"];
                 $status = $post["Status"];

             }else{
                $Pesan = "Berhasil";
             }
              
           }

        $this->db->trans_commit();
       // $terbilang = terbilang($totaldebet);
      

        // $terbilang = "Rp ".number_format("",2,",",".")." == ".terbilang("")." ==";


        $hasil    = array('Sukses'    => $Sukses,
            'Pesan'     => $Pesan,
            "Nobukti"   => $nobukti,
            "Status"    => $status,
            "Mode"      => $mode,
            "data"      => array( "transaksi"   => "setorkas",
                                  "grandtotal"  => convMoney(0),
                                  "terbilang"   => ""
                        )
        );

       // print_r($hasil);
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
             unset($data["iddivisi_dari"]);
             unset($data["nobuktisetorkas"]);
             unset($data["tgl_setorkasoutlet"]);
             unset($data["idakunkas"]);
             unset($data["nominalsetor"]);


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

            $cek = $this->db->query("select temp_id from $tabelmaster where id='$id'")->row_array();
            $temp_id = $cek["temp_id"];
            $dtdetail = $this->db->query("select * from t_setorkasoutletdet where temp_id=$temp_id and isdeleted=0")->result_array();
            foreach($dtdetail as $dt){
                $temp_idjual = $dt["temp_idjual"];
                $this->db->query("update t_penjualanoutlet set ytsetor='O' where temp_id=$temp_idjual");
            }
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
            

             $grandtotal = 0;

             

             
              $su      = $this->db->query("select ifnull(sum(grandtotal),0) as grandtotal from $tabeldetail where temp_id=$temp_id and isdeleted=0")->row_array();
            

              $grandtotal        = $su["grandtotal"];
              $new["grandtotal"] = $grandtotal;
              $terbilang = terbilang($grandtotal);
             
              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabelmaster",$new);

              $yz = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0")->num_rows();
              if($yz==0){
                  $disable = "Y";
              }else{
                  $disable = "T";
              }

              $hasil    = array('Sukses'    => "Y",
                                'Pesan'     => "Berhasil",
                                "disablemaster" =>  ["transaksi"=>$controller,
                                               "content" => [["id"=>"idsuplier","enable"=>$disable]]
                                                  ],
                                "data"      => array( "transaksi"   => "kaskeluar",
                                                        "grandtotal"  => convMoney($grandtotal),
                                                        "terbilang"   => $terbilang
                                            )
            );

        }
        $this->db->trans_commit();
        return $hasil;
    }
}