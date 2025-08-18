<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_inputnomorundian extends CI_Model{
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
        $iddivisi = $this->session->userdata("iddivisi");
        // "tampilkolom" => array("#", "Action", "NIK", "Nama Lengkap","Domisili", "Status Domisili", "Selfi Depan Rumah","KTP",
        //"No Telp","No Telp Lainnya","Jenis Mobil yang disewa","Tanggal Sewa",
        //"Jam Sewa","Lama Pakai", "Tgl Kembali","YT Sopir","Keperluan","Tujuan","Order"),
        $level = $this->session->userdata("level");
        if($level=="DRIVER"){
            $iduser = $this->session->userdata("iduser");
            $kondisi = ["a.isdeleted"=>0,"a.idpesanke"=>$iduser];

        }else{
            
            $kondisi = ["a.isdeleted"=>0];
        }
        
        $this->db->select("a.*,d.statusdomisili,e.type as mobildisewa,f.user orderdari,g.lamapakai");
        $this->db->from($this->tabel);
        $this->db->join("statusdomisili d","a.idstatusdomisili=d.id","left");
        $this->db->join("m_typemobil e","a.idjenismobilygdisewa=e.id","left");
        $this->db->join("m_user f","a.idpesanke=f.id","left");
        $this->db->join("m_lamapakai g","a.idlamapakai=g.id","left");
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
        $this->db->select("a.*,concat(b.kode,' # ',b.nama) as namabarang,c.satuan");
        $this->db->from($this->tabelDet);
        $this->db->join("m_barang b","a.idbarang=b.id","left");
        $this->db->join("m_satuanbarang c","a.idsatuan=c.id","left");
     

        $kondisi = ["a.temp_id"=>$this->temp_id,"a.isdeleted"=>"0"];                  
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
        $idpelangganyangdipakai = isset($_POST["suplieryangdipakai"]) ? $this->input->post("suplieryangdipakai") : "Tidak Ada";
      //  echo "ini yang dipakai".$this->input->post("suplieryangdipakai");
        $Sukses = "Y";
        $Pesan  = "T";

        if($idpelangganyangdipakai=="Tidak Ada"){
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

                if($idpelangganyangdipakai==$idsup){
                    if($harga=="0" || $harga==""){
                        $Sukses = "T";
                        $Pesan  = "Harga Beli untuk Suplier yang dipakai tidak boleh Kosong/Nol";
                        break;
                    }
                    $ypakai = "Y";
                }
                $new["idbarang"] = $idbarang;
                $new["idpelanggan"] = $idsup;
                $new["harga"] = $harga;
                $new["ypakai"] = $ypakai;

                $cek = $this->db->query("select id from hargabelibarang where idpelanggan='$idsup' and idbarang='$idbarang'")->num_rows();
                if($cek == 0){
                    $this->db->set('id', 'UUID()', FALSE);
                    $this->db->insert("hargabelibarang",$new);
                }else{
                    $this->db->where(array("idpelanggan"=> $idsup,"idbarang"=>$idbarang));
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
        $Sukses  = "Y";
        $Pesan   = "";


    
        $tabel        = $master['tabeldet'];
        $tabelmaster  = $master['tabel'];
        $iddivisi  = $this->session->userdata("iddivisi");
        $action    = $this->input->post("action");
        $temp_id   = $this->input->post("temp_id");
        $id_name   = $master["id_name"];
        $id        = $this->input->post("$id_name");
       
        $total = 0;
        $pajak = 0;
        $grandtotal = 0;
        $grandakhir = 0;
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

            if($field=="qty"){
                $qty = $nilai;
            }elseif($field=="harga"){
              //  $harga = $nilai;
            }

            if($unik=="Y"){
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }

        $idbarang   = $this->input->post("idbarang");
        $all = $this->db->query("select a.*,c.id as idtypeharga from $tabelmaster a 
                                 left join m_pelanggan b 
                                 on a.idpelanggan=b.id 
                                 left join m_typeharga c 
                                 on b.idjenis=c.id 

                                 where a.temp_id=$temp_id")->row_array();
        $idtypeharga = $all["idtypeharga"];  

        $idsatuan = $this->input->post("idsatuan");                    
        $harga    = getHargaJual($idbarang,$idtypeharga,$idsatuan);

        $rasiojumlah = getRasioJumlah($idbarang,$idsatuan);

        $qty      = valtodb("money",$this->input->post("qty"));
       
     
        //hitung total
        $total = floatval($qty) * floatval($harga);
        $data["total"] = $total;
        $data["harga"] = $harga;
        

       
        if($action=="add"){
            $data["status"] = "O";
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


        //cek ketersediaan stok 

        $idbarang     = $this->input->post("idbarang");
        $qtyinput     = $qty;// $this->input->post("qty");
        $idsatuaninput = $this->input->post("idsatuan");

        $xx = $this->db->query("select b.nobukti, a.* from $tabel a left join $tabelmaster b on a.temp_id=b.temp_id where a.isdeleted=0 and a.idbarang='$idbarang' and a.status='O'
                                and b.isdeleted=0 and a.temp_id<>$temp_id")->result_array();
        //echo $this->db->last_query();
        //cek satuandefaultnya = 
        // satuan inputan di detail di convert ke defaultnya.
       
        $qtysedanginput = 0;
        foreach($xx as $x){
            $idbarang         = $x["idbarang"];
            $idsatuansdginput = $x["idsatuan"];
            $qtysdginput      = $x["qty"];

            $qtysedanginput   += convInputan($idbarang,$idsatuaninput,$idsatuansdginput,$qtysdginput);
           // echo "$qtysedanginput <br>";
        }
       

        $iddivisi = $this->session->userdata("iddivisi");

        $yy = getAkumBarang($idbarang,$iddivisi); 
        $dtbarang = barangShowOne($idbarang);
        $namabarang = $dtbarang["barang"];

        $stokready = $yy["s_akhir"];

        $stokreadyconvert = ConvInputanReady($idbarang,$stokready,$idsatuaninput);
     //   echo "ini stokreadyconvert $stokreadyconvert , qtysedanginput $qtysedanginput, ini qtyinput $qtyinput";

        $sisa = floatval($stokreadyconvert) - floatval($qtysedanginput) - floatval($qtyinput);

        if($sisa<0){
            $ux = $this->db->query("select satuan from m_satuanbarang where id='$idsatuaninput'")->row_array();
            $satuannya = $ux["satuan"];
            $Sukses = "T";
            $Pesan  = "Sisa Stok $namabarang Tidak mencukupi, Saldo Akhir = $stokreadyconvert $satuannya, Sedang Input = $qtysedanginput, Akan Input = $qtyinput";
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
                    $dt   = getInfoBarang($value);
                    $item = $dt["kode"]."-".$dt["nama"]; 
                    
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
            if($harga=="" || $harga=="0.00"){
                $Sukses = "T";
                $Pesan  = "Harga Jual Per Satuan Belum disetting";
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
              
              $c1 = $this->db->query("select ytpajak,ifnull(ongkoskirim,0) as ongkir,ifnull(potonganpenjualan,0) as pot from $tabelmaster where temp_id=$temp_id");
              $cp = $c1->num_rows();
              if($cp==0){
                  $ytpajak = "T";
              }else{
                  $kj = $c1->row_array();
                  $ytpajak = $kj["ytpajak"];
              }

             
              $su      = $this->db->query("select ifnull(sum(total),0) as total from $tabel where temp_id=$temp_id and isdeleted=0");
              if($su->num_rows()>0){
                  $suk   = $su->row_array();
                  $total = $suk["total"];
              }

              if($ytpajak=="Y"){
                  $pajak = (10/100) * $total;
              }

              $grandtotal        = $total+$pajak;
              $new["pajak"]      = $pajak;
              $new["total"]      = $total;
              $new["grandtotal"] = $grandtotal;
              $terbilang = terbilang($grandtotal);

              //cek nilai ongkir dan potongan penjualan 
              $dmaster = $c1->row_array();
              $potonganpenjualan = $dmaster["pot"];
              $ongkoskirim = $dmaster["ongkir"];
              $grandakhir= $grandtotal + $ongkoskirim - $potonganpenjualan;
              $new["grandakhir"] = $grandakhir;

              //disini updating 
              /*
               $ongkoskirim       = valtodb("angka",$this->input->post("ongkoskirim"));
            $potonganpenjualan = valtodb("angka",$this->input->post("potonganpenjualan"));
            $grandakhir = $grandtotal+$ongkoskirim-$potonganpenjualan;
            $data["grandakhir"] = $grandakhir;
              */
             
              ///batas

              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabelmaster",$new);
              
              $Pesan = "Berhasil";
           }

         

        $this->db->trans_commit();
        $hasil    = array('Sukses'    => $Sukses,
                          'Pesan'     => $Pesan,
                          "data"      => array( "transaksi"   => "storepesanbaru",
                                                "total"       => convMoney($total),
                                                "pajak"       => convMoney($pajak),
                                                "grandtotal"  => convMoney($grandtotal),
                                                "grandakhir"  => convMoney($grandakhir),
                                                "terbilang"   => $terbilang
                                              ),
                         "disablemaster" =>  ["transaksi"=>$master["controller"],
                                               "content" => [["id"=>"idpelanggan","enable"=>"T"]]
                                                                ]
                        );
        return $hasil;

    }

    function savemaster($master,$items,$mode){
        $this->db->trans_begin();;
        $tabel       = $master['tabel'];
        $tabeldetail = $master["tabeldet"];
        $temp_id = $this->input->post("temp_id");

        $Sukses  = "Y";
        $Pesan   = "";
        $nobukti   = "";
        $status   = "";

        $nik = $this->input->post("nik");
        // $fotodomisili = $this->input->post("fotodomisili");
        // $fotoktp = $this->input->post("fotoktp");

        if(strlen($nik)!=16){
            $Sukses = "T";
            $Pesan  = "NIK Harus 16 Digit";
        }

        //cek kode 
        $kode = $this->input->post("kode");
        //cek apakah kode ada 
        $cek = $this->db->query("select * from m_kodekemasan where kode='$kode'");
        if($cek->num_rows()==0){
            $Sukses = "T";
            $Pesan  = "Kode Undian $kode TIDAK VALID";
        }else{
            $cek2 = $cek->row_array();
            $yt_terpakai = $cek2["yt_terpakai"];

            if($yt_terpakai==1){
                $Sukses = "T";
                $Pesan = "Maaf, Kode Undian $kode sudah digunakan";
            }
        }

       

        // if($fotodomisili==""){
        //     $Sukses = "T";
        //     $Pesan  = "Foto Selfie belum di isi";
        // }

        // if($fotoktp==""){
        //     $Sukses = "T";
        //     $Pesan  = "Foto KTP belum di isi";
        // }

        //    $idkelurahan = $this->input->post("idkelurahan");
        //    $idkecamatan = $this->input->post("idkecamatan");

        //    $dtkec = $this->db->query("select nama from a_kecamatan where id=$idkecamatan")->row_array();
        //    $kecamatan = $dtkec["nama"];
        //    $dtkel = $this->db->query("select kelurahan from a_kelurahan where id=$idkelurahan")->row_array();
        //    $kelurahan = $dtkel["kelurahan"];

        //    $cekK = $this->db->query("select idkecamatan from a_kelurahan where id=$idkelurahan and idkecamatan=$idkecamatan")->num_rows();
        //    if($cekK==0){
        //        $Sukses = "T";
        //        $Pesan  = "Kelurahan $kelurahan tidak ada didaftar Kecamatan $kecamatan (Pilih Kembali Sesuaikan dengan Kecamatan). Trm Kasih";
        //    }



        if($Sukses=="Y"){

            $temp_id     = $this->input->post("temp_id");
            $cek         = $this->db->query("select id,temp_id from $tabel where temp_id=$temp_id");
            $ada = $cek->num_rows();
            $status = $this->input->post("status");
            $grandtotal  = 0;
            $grandakhir  = 0;

            $alldata = $this->db->query("select * from $tabel where temp_id=$temp_id")->row_array();

            if($ada==0){
                $action = "add";
                $id = "";
                $nobukti            = getNobuktiNew("UD","");
                $status             = "O";
            }else{
                $action             = "edit";
                $kd                 = $cek->row_array();
                $id                 = $kd["id"];
                $nobukti            = $this->input->post("nobukti");
                $status             = $this->input->post("status");
            }

        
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
            
            //kodebukti = HS
            //idproyek = 
            // $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
            // $data["num"]        = $k["maxnum"]; 
            $data["iddivisi"]   = "";
            $data["nobukti"]    = $nobukti;
            $data['isdeleted']        = 0;
            $data['useri']      = "userinput";
            $data['iduseri']    = "userinput";
            $data['created']    = date('Y-m-d H:i:s'); 
            $data["status"]     = "O";
            $data["temp_id"]    = $temp_id;
            $data["tglinvoice"] = date("Y-m-d");
            //grandtotal = 0 
            // $grandtotal = 0;
            // $ongkoskirim       = valtodb("angka",$this->input->post("ongkoskirim"));
            // $potonganpenjualan = valtodb("angka",$this->input->post("potonganpenjualan"));
            // $grandakhir = $grandtotal+$ongkoskirim-$potonganpenjualan;
            // $data["grandakhir"] = $grandakhir;

        }elseif($action=="edit"){
            $data['usere']      = $this->session->userdata("username");
            $data['idusere']    = $this->session->userdata("iduser");
            $data['modified']   = date('Y-m-d H:i:s'); 

            // $d1 = $this->db->query("select ifnull(grandtotal,0) as gt from $tabel where temp_id=$temp_id")->row_array();

            // $gt1 = $d1["gt"];
            // $ongkoskirim       = valtodb("angka",$this->input->post("ongkoskirim"));
            
            // $potonganpenjualan = valtodb("angka",$this->input->post("potonganpenjualan"));
            // $grandakhir = $gt1+$ongkoskirim-$potonganpenjualan;
            // $data["grandakhir"] = $grandakhir;
            // $data["ongkoskirim"] = $ongkoskirim;
            // $data["potonganpenjualan"] = $potonganpenjualan;

        }

        }
       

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
             //eksekusi
              if($action=="add"){
                $this->db->set('id', 'UUID()', FALSE);
                 $this->db->insert("$tabel",$data);
                 
                //  updatePelanggan($data);
              }elseif($action=="edit"){
                 unset($data["tglinvoice"]);
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
                //  updatePelanggan($data);
              }

              //UPDATE di m_kodekemasan
           $upd = ["yt_terpakai"=>1,"tgl_terpakai"=>date("Y-m-d H:i:s"),"temp_id"=>$temp_id];
           $this->db->where("kode",$kode);
           $this->db->update("m_kodekemasan",$upd);

           $this->ProsesKirimEmail($temp_id);
              
           }

           
           //sendEmail 

           //jika pelanggan baru -> input di pelanggan 
           //Pelanggan = NIK,Nama Lengkap, No Telp, Domisili,Status Domisili
           
           //kemudian input di log_pelanggan 

        $this->db->trans_commit();
       // $terbilang = terbilang($totaldebet);
      
        $terbilang = "";

        $hasil    = array('Sukses'    => $Sukses,
                          'Pesan'     => $Pesan,
                          "Nobukti"   => $nobukti,
                          "Status"    => $status,
                          "Mode"      => $mode,
                          "data"      => array( "transaksi"   => "storepesanbaru",
                                                "total"       => "",
                                                "pajak"       => "",
                                                "grandtotal"  => "",
                                                "grandakhir"  => "",
                                                "terbilang"   => $terbilang
                                     )
                        );
        return $hasil;

    }

    public function ProsesKirimEmail($temp_id){
        // // header('Content-type: text/html; charset=utf-8');
        // // header("Cache-Control: no-cache, must-revalidate");
        // // header ("Pragma: no-cache");

        // // set_time_limit(0);

        // // ob_implicit_flush(1);

        // ini_set('output_buffering', "ON");
		// ob_implicit_flush(true);

        $tabel         = "t_inputnomorundian";
        $databukti     = $this->db->query("select * from $tabel where temp_id=$temp_id")->row_array();
        $email = $databukti["email"];
        $nama = $databukti["nama"];
        $kode = $databukti["kode"];
        $judul = "Bukti Pendaftaran Undian AICE";
        $notelp_pic = "Nomor Call Center (024 xxxx)";
        $deskripsi = "Halo $nama, selamat kamu telah berhasil melakukan pendaftaran undian dengan kode $kode. Simpan Bukti Nomor Undian dan email ini.";
        if($email!=""){
            $emailpengirim = "undian.aice@gmail.com";
            

        $data = [
            "emailpengirim"    => "$emailpengirim",
            "passwordpengirim" => "Kenzy2907",
            "emailtujuan"      => "$email",
            "namaperusahaan"   => "$nama",
            "judul"            =>  $judul,
            "namapegirim"      => "AICE",
            "isicontent"       => $deskripsi,
            "telp"             => $notelp_pic,
            "username"         => "",
            "pass"             => "",
            "alamat"           => "Jakarta Pusat, Indonesia",
            "dari"             => "AICE",
            "bidang"           => "",
            "linkpdf"          => "",
            "urlaplikasi"      => "https://7smarts.id/",
            "urlfacebook"      => "https://id-id.facebook.com/",
            "urltwiter"        => "https://twitter.com/",
            "urlinstagram"     => "https://www.instagram.com/",
            "urlyoutube"       => "https://www.youtube.com/",
            "bgimage"          => "https://i.imgur.com/QiQTGKV.png",
            "logo"             => "https://www.aice.co.id/upload/website/20190424115327logo.png",// "https://i.imgur.com/0Gk6jU4.png",
            "imgfacebook"      => "https://i.imgur.com/4wjEnEx.png",
            "imgtwiter"        => "https://i.imgur.com/uARzhv9.png",
            "imginstagram"     => "https://i.imgur.com/Ot45ejR.png",
            "imgyoutube"       => "https://i.imgur.com/3E83VhN.png",
    ];

        $kirim = kirimEmail($data);
        if($kirim){
            $data = ["emailterkirim"=>1,"time_emailterkirim"=>date("Y-m-d H:i:s")];
        }

        }
        
    }

    public function getKelurahan($idkecamatan){
        $query = "select a.id,concat(b.nama,'-',a.kelurahan) as text  from a_kelurahan a 
                  left join a_kecamatan b on a.idkecamatan=b.id where a.isdeleted=0 and a.idkecamatan='$idkecamatan'";

        $hasil = $this->db->query($query)->result_array();
     //   echo $this->db->last_query();
        return json_encode($hasil);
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
            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
            $data["num"]        = $k["maxnum"]; 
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

              //$c1 = $this->db->query("select ytpajak from $tabelmaster where temp_id=$temp_id");
              $c1 = $this->db->query("select ytpajak,ifnull(ongkoskirim,0) as ongkir,ifnull(potonganpenjualan,0) as pot from $tabelmaster where temp_id=$temp_id");
              $cp = $c1->num_rows();
              if($cp==0){
                  $ytpajak = "T";
              }else{
                  $kj = $c1->row_array();
                  $ytpajak = $kj["ytpajak"];
              }

             
              $su      = $this->db->query("select ifnull(sum(total),0) as total from $tabeldetail where temp_id=$temp_id and isdeleted=0");
              if($su->num_rows()>0){
                  $suk   = $su->row_array();
                  $total = $suk["total"];
              }

              if($ytpajak=="Y"){
                  $pajak = (10/100) * $total;
              }

              $grandtotal        = $total+$pajak;
              $new["pajak"]      = $pajak;
              $new["total"]      = $total;
              $new["grandtotal"] = $grandtotal;
              $terbilang = terbilang($grandtotal);

              $dmaster = $c1->row_array();
              $potonganpenjualan = $dmaster["pot"];
              $ongkoskirim = $dmaster["ongkir"];
              $grandakhir= $grandtotal + $ongkoskirim - $potonganpenjualan;
              $new["grandakhir"] = $grandakhir;
             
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
                                               "content" => [["id"=>"idpelanggan","enable"=>$disable]]
                                                  ],
                                "data"      => array( "transaksi"   => "storepesanbaru",
                                                        "total"       => convMoney($total),
                                                        "pajak"       => convMoney($pajak),
                                                        "grandtotal"  => convMoney($grandtotal),
                                                        "grandakhir"  => convMoney($grandakhir),
                                                        "terbilang"   => $terbilang
                                            )
            );

        }
        $this->db->trans_commit();
        return $hasil;
    }
}