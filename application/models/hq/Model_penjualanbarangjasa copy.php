<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_penjualanbarangjasa extends CI_Model{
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
        $kondisi = ["a.isdeleted"=>0,"a.iddivisi"=>$iddivisi];
        $this->db->select("a.*,d.bayar,e.namalengkap");
        $this->db->from($this->tabel);
        $this->db->join("m_bayar d","a.idbayar=d.id","left");
        $this->db->join("m_pelanggan e","a.idpelanggan=e.id","left");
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
        $this->db->select("a.*,concat(b.kode,' # ',b.nama) as namabarang,
                               concat(d.kode,' # ',d.nama) as namaroom,
                               concat(e.kode,' # ',e.nama) as namakitchen,
                               concat(f.kode,' # ',f.nama) as namaguide,
                               concat(g.nobukti,' # ',g.nama) as namapaket,
                               c.satuan");
        $this->db->from($this->tabelDet);
        $this->db->join("m_barang b","a.idbarang=b.id","left");
        $this->db->join("m_rooms d","a.idbarang=d.id","left");
        $this->db->join("m_itemkitchen e","a.idbarang=e.id","left");
        $this->db->join("m_guideservice f","a.idbarang=f.id","left");
        $this->db->join("t_paket g","a.idbarang=g.id","left");
        $this->db->join("m_satuanbarang c","a.idsatuan=c.id","left");
     

        $kondisi = ["a.temp_id"=>$this->temp_id,"a.isdeleted"=>"0","a.ytpaket<>"=>"Y"];                  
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

        // $this->db->order_by("a.jenisitem","asc");
        $this->db->order_by("a.num","asc");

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

    function savedetailroom($master,$items,$dtpaket){
        $this->db->trans_begin();;
        $Sukses  = "Y";
        $Pesan   = "";
        $jenisitem = "room";
        $tabelacuan = "m_rooms";
    
        $tabel        = $master['tabeldet'];
        $tabelmaster  = $master['tabel'];
        $iddivisi     = $this->session->userdata("iddivisi");
        $action       = $this->input->post("action");
        $temp_id      = $this->input->post("temp_id");
        $id_name      = $master["id_name"];
        $id           = $this->input->post("$id_name");
       
        $total      = 0;
        $pajak      = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $dpp = 0;
        $terbilang  = "";

        $data       = []; //array data insert/update
        $fieldunik  = []; //array for cek unik data
        $qty        = null;
        $harga      = null;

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
            }

            if($unik=="Y"){
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[] = $dt;
            }
        }

        $idbarang   = $this->input->post("idbarang");
        $u = $this->db->query("select idsatuan from $tabelacuan where id='$idbarang'")->row_array();
        $idsatuaninput = $u["idsatuan"];
        //cek waktu 
        
        if($action=="add"){
            $waktutransaksi =  $this->config->item("moment_transaction");
            $data["masawaktu"] = $waktutransaksi;
        }else{
            $w = $this->db->query("select masawaktu from $tabel where id='$id'")->row_array();
            $waktutransaksi = $w["masawaktu"];
        }

        //cek harga 
        $ch = $this->db->query("select * from $tabelacuan where id='$idbarang'")->row_array();
        if($waktutransaksi=="siang"){
            $harga = $ch["hjual"];
        }else{
            $harga = $ch["hjualmalem"];
        }
       
        $dtbarang   = RoomShowOne($idbarang);
        $namabarang = $dtbarang["barang"];
        $idkategori = $dtbarang["idkategori"];
        $idtype     = $dtbarang["idtype"];
        $data["idkategori"] = $idkategori;
        $data["idtype"] = $idtype;
        $justbarang = $dtbarang["justbarang"];


        if($Sukses=="Y"){
            if($harga=="" || $harga=="0.00"){
                $Sukses = "T";
                $Pesan  = "Harga Jual $justbarang - $waktutransaksi belum disetting";
            }
        }

        $qty         = valtodb("money",$this->input->post("qty"));

        // $idsatuan    = $this->input->post("idsatuan");                    
        if($Sukses=="Y"){
       
        //hitung total
        $total         = floatval($qty) * floatval($harga);
        $data["total"] = $total;
        $data["harga"] = $harga;
        $data["hpp"] = 0;
        $data["idsatuan"] = $idsatuaninput;

        //setting new
        $data["ytpaket"] = "T";
        $data["idpaket"] = "";
        $data["jenisitem"] = $jenisitem;
        //end of setting new
        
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

        }
      
        if($Sukses=="Y"){
            foreach ($fieldunik as $e) { //inisialisasi data valid , 
                $kolom  = $e['kolom'];
                $label  = $e['label'];
                $value  = $e['value'];
   
                $kondisi = ($action=="add") ? "and jenisitem<>'$jenis'": "and jenisitem<>'$jenis' and id<>'$id'";
                $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and temp_id=$temp_id and isdeleted=0 $kondisi")->num_rows();
   
                $Sukses = ($ada>0) ? "T":"Y";
                if($kolom=="idbarang"){
                    $dt   = getInfoRoom($value);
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

        //cek sedang diinput dibukti lain tidak 
        if($Sukses=="Y"){
            $kondisi = ($action=="add") ? "": " and a.id<>'$id'";

            $cek = $this->db->query("select a.*,b.nobukti from $tabel a left join $tabelmaster b on a.temp_id=b.temp_id where b.status='O' 
                                     and a.isdeleted=0 and b.isdeleted=0 and a.jenisitem='room' 
                                     and a.idbarang='$idbarang' $kondisi");
                                    //  echo $this->db->last_query();
            if($cek->num_rows()>0){
                $ds = $cek->row_array();
                $nobuktipakai = $ds["nobukti"];
                $Sukses = "T";
                $Pesan  = "Room : $justbarang masih digunakan di bukti $nobuktipakai";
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
              
              //setting dpp,potongan,ongkoskirim,pajak,grandtotal
              $rekapTotal = rekapTotalPenjualan($tabelmaster,$tabel,$temp_id);
              
              $total             = $rekapTotal["total"];
              $dpp               = $rekapTotal["dpp"];
              $potonganpenjualan = $rekapTotal["potonganpenjualan"];
              $pajak             = $rekapTotal["pajak"];
              $grandtotal        = $rekapTotal["grandtotal"];
              $ongkoskirim       = $rekapTotal["ongkoskirim"];
              $grandakhir        = $rekapTotal["grandakhir"];
              $terbilang         = $rekapTotal["terbilang"];

              unset($rekapTotal["terbilang"]);    
              unset($rekapTotal["potonganpenjualan"]);    
              unset($rekapTotal["ongkoskirim"]);    
              unset($rekapTotal["dpp"]);    

              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabelmaster",$rekapTotal);
              
              
              $Pesan             = "Berhasil";
           }

            $this->db->trans_commit();
            $hasil    = array('Sukses'  => $Sukses,
                            'Pesan'     => $Pesan,
                            "data"      => array( "transaksi"     => "barangjasa",
                                                    "total"       => convMoneyCustom($total,0),
                                                    "dpp"         => convMoneyCustom($dpp,0),
                                                    "pajak"       => convMoneyCustom($pajak,0),
                                                    "grandtotal"  => convMoneyCustom($grandtotal,0),
                                                    "grandakhir"  => convMoneyCustom($grandakhir,0),
                                                  "terbilang"   => $terbilang
                                                ),
                            "disablemaster" =>  ["transaksi"=>$master["controller"],
                                                "content" => [["id"=>"idpelanggan","enable"=>"T"]]
                                                ]
                            );
        return $hasil;

    }

    function savedetail($master,$items,$dtpaket){
        $this->db->trans_begin();;
        $Sukses  = "Y";
        $Pesan   = "";
        $jenisitem = "barang";
        $tabelacuan = "m_barang";

        // print_r($items);
    
        $tabel        = $master['tabeldet'];
        $tabelmaster  = $master['tabel'];
        $iddivisi     = $this->session->userdata("iddivisi");
        // $action       = $this->input->post("action");
        $temp_id      = $this->input->post("temp_id");
        $id_name      = $master["id_name"];
        $id           = $this->input->post("$id_name");
        $kodebarcode  = isset($_POST["kodebarcode"]) ? $_POST["kodebarcode"] : "";
        $bedabarcode  = isset($_POST["bedabarcode"]) ? $_POST["bedabarcode"] : "";
       
        $total      = 0;
        $pajak      = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $dpp = 0;
        $terbilang  = "";
        $last  = "";

        $data       = []; //array data insert/update
        $fieldunik  = []; //array for cek unik data
        $qty        = null;
        $harga      = null;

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
            }

            

            if($unik=="Y"){
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                if($field=="idbarang"){
                    if($nilai==""){
                        $kodebarcode = $this->input->post("kodebarcode");
                        $idbarang = getIdBarangByBarcode($kodebarcode);
                        $nilai = $idbarang;
                        $dt['value'] = $nilai;
                    }else{ 
                        $dt['value'] = $this->input->post("$field"); 
                    }
                    
                }else{
                    $dt['value'] = $this->input->post("$field");
                }
                
                $fieldunik[] = $dt;
            }
        }

        $idbarang   = $this->input->post("idbarang");

        if($idbarang==""){
            $kodebarcode = $this->input->post("kodebarcode");
            $idbarang = getIdBarangByBarcode($kodebarcode);
            $data["idbarang"] = $idbarang;
          
        }


        $all        = $this->db->query("select a.*,c.id as idtypeharga,c.type from $tabelmaster a 
                                        left join m_pelanggan b 
                                        on a.idpelanggan=b.id 
                                        left join m_typeharga c 
                                        on b.idjenis=c.id 
                                        where a.temp_id=$temp_id")->row_array();

        $idtypeharga   = $all["idtypeharga"];  
        $typeharga     = $all["type"];  

        $u = $this->db->query("select idsatuan from $tabelacuan where id='$idbarang'")->row_array();
        

        $iddivisi   = $this->session->userdata("iddivisi");
        $yy         = getAkumBarang($idbarang,$iddivisi); 
        $dtbarang   = barangShowOne($idbarang);
        $namabarang = $dtbarang["barang"];
        $idkategori = $dtbarang["idkategori"];
        $idtype     = $dtbarang["idtype"];
        $data["idkategori"] = $idkategori;
        $data["idtype"] = $idtype;
        $justbarang = $dtbarang["justbarang"];


        if(JENISAPLIKASI=="TOKOBESI"){
            $idsatuaninput = $this->input->post("idsatuan");
        }else{
            $idsatuaninput = $u["idsatuan"];
        }

        $qty         = valtodb("money",$this->input->post("qty"));
        $g = $this->db->query("select * from $tabel where temp_id=$temp_id and ytpaket='T' and idbarang='$idbarang' and jenisitem='$jenisitem' and isdeleted=0");
        
        if($g->num_rows()==0){
            $action = "add";
          
        }else{
            $sy = $g->row_array();
            $id = $sy["id"];
            $action = "edit";
            if($bedabarcode=="ya"){
                $qty = floatval($sy["qty"]) + floatval(1);
                $qty = valtodb("money",$qty);
            }
            

        }

        $data["qty"] = $qty;


        $harga       = getHargaJual($idbarang,$idtypeharga,$idsatuaninput);
       

        if($Sukses=="Y"){
            if($harga=="" || $harga=="0.00"){
                $Sukses = "T";
                $Pesan  = "Harga Jual $justbarang Untuk $typeharga belum disetting";
            }
        }
        // $idsatuan    = $this->input->post("idsatuan");                    
        if($Sukses=="Y"){
       
        //hitung total
        $total         = floatval($qty) * floatval($harga);
        $data["total"] = $total;
        $data["harga"] = $harga;

        //setting new
        $data["ytpaket"] = "T";
        $data["idpaket"] = "";
        $data["jenisitem"] = $jenisitem;
        //end of setting new

        //action diketahui jika jenisitem,idbarang dan temp_id ada = edit, jika tidak ada maka add
       
        
        if($action=="add"){
            $data["status"] = "O";
            $data['isdeleted']        = 0;
            $data['useri']      = $this->session->userdata("username");
            $data['iduseri']    = $this->session->userdata("iduser");
            $data['created']    = date('Y-m-d H:i:s'); 
            $data["temp_id"]    = $temp_id;
            // add last number 
            $kk = $this->db->query("select count(*) as now from $tabel where temp_id=$temp_id and isdeleted=0 and ytpaket='T'")->row_array();
            $last = $kk["now"] + 1;
            $data["nourut"] = $last;
        }elseif($action=="edit"){
            $data['usere']      = $this->session->userdata("username");
            $data['idusere']    = $this->session->userdata("iduser");
            $data['modified']   = date('Y-m-d H:i:s'); 

            $kk = $this->db->query("select nourut from $tabel where id='$id'")->row_array();
            $last = $kk["nourut"];
           
        }

        //cek ketersediaan stok 

        

        $qtyinput      = $qty;
        
        $xx = $this->db->query("select b.nobukti, a.* from $tabel a left join $tabelmaster b on a.temp_id=b.temp_id where a.isdeleted=0 and a.idbarang='$idbarang' and a.status='O'
                                and b.isdeleted=0 and a.temp_id<>$temp_id")->result_array();
              
        $qtysedanginput = 0;
        foreach($xx as $x){
            $idbarang         = $x["idbarang"];
            if(JENISAPLIKASI=="TOKOBESI"){
                $idsatuansdginput = $x["idsatuan"];
            }else{
                $u = $this->db->query("select idsatuan from $tabelacuan where id='$idbarang'")->row_array();
                $idsatuansdginput = $u["idsatuan"];
            }
            
            $qtysdginput      = $x["qty"];

            $qtysedanginput   += convInputan($idbarang,$idsatuaninput,$idsatuansdginput,$qtysdginput);
        }

        

        $stokready        = $yy["s_akhir"];
        $stokreadyconvert = ConvInputanReady($idbarang,$stokready,$idsatuaninput);

        $sisa = floatval($stokreadyconvert) - floatval($qtysedanginput) - floatval($qtyinput);

        if($sisa<0){
            $ux = $this->db->query("select satuan from m_satuanbarang where id='$idsatuaninput'")->row_array();
            $satuannya = $ux["satuan"];
            $Sukses = "T";
            $Pesan  = "Sisa Stok $namabarang Tidak mencukupi, Saldo Akhir = $stokreadyconvert $satuannya, Sedang Input = $qtysedanginput, Akan Input = $qtyinput";
        }
        }
      
        if($Sukses=="Y"){
            foreach ($fieldunik as $e) { //inisialisasi data valid , 
                $kolom  = $e['kolom'];
                $label  = $e['label'];
                $value  = $e['value'];
   
                $kondisi = ($action=="add") ? "and jenisitem<>'$jenis' and ytpaket<>'Y'": " and jenisitem<>'$jenis' and id<>'$id'  and ytpaket<>'Y'";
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
             //eksekusi
             $data["idsatuan"] = $idsatuaninput;    
              if($action=="add"){
                $this->db->set('id', 'UUID()', FALSE);
                 $this->db->insert("$tabel",$data);
              }elseif($action=="edit"){
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }

            //   echo $this->db->last_query();
              
              $rekapTotal = rekapTotalPenjualan($tabelmaster,$tabel,$temp_id);
              
              $total             = $rekapTotal["total"];
              $dpp               = $rekapTotal["dpp"];
              $potonganpenjualan = $rekapTotal["potonganpenjualan"];
              $pajak             = $rekapTotal["pajak"];
              $grandtotal        = $rekapTotal["grandtotal"];
              $ongkoskirim       = $rekapTotal["ongkoskirim"];
              $grandakhir        = $rekapTotal["grandakhir"];
              $terbilang         = $rekapTotal["terbilang"];

              unset($rekapTotal["terbilang"]);    
              unset($rekapTotal["potonganpenjualan"]);    
              unset($rekapTotal["ongkoskirim"]);    
              unset($rekapTotal["dpp"]);    

              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabelmaster",$rekapTotal);
              
              
              $Pesan             = "Berhasil";
           }
           
            $this->db->trans_commit();
            $hasil    = array('Sukses'  => $Sukses,
                            'Pesan'     => $Pesan,
                            "nourut"    => $last,
                            "kodebarcode"    => $kodebarcode,
                            "data"      => array( "transaksi"   => "barangjasa",
                                                  "total"         => convMoneyCustom($total,0),
                                                  "dpp"         => convMoneyCustom($dpp,0),
                                                  "pajak"       => convMoneyCustom($pajak,0),
                                                  "grandtotal"  => convMoneyCustom($grandtotal,0),
                                                  "grandakhir"  => convMoneyCustom($grandakhir,0),
                                                  "terbilang"   => $terbilang
                                                ),
                            "disablemaster" =>  ["transaksi"=>$master["controller"],
                                                "content" => [["id"=>"idpelanggan","enable"=>"T"]]
                                                ]
                            );
        return $hasil;

    }
    function savedetailkitchen($master,$items,$dtpaket){
        $this->db->trans_begin();;
        $Sukses  = "Y";
        $Pesan   = "";
        $jenisitem = "kitchen";
        $tabelacuan = "m_itemkitchen";

    
        $tabel        = $master['tabeldet'];
        $tabelmaster  = $master['tabel'];
        $iddivisi     = $this->session->userdata("iddivisi");
        $action       = $this->input->post("action");
        $temp_id      = $this->input->post("temp_id");
        $id_name      = $master["id_name"];
        $id           = $this->input->post("$id_name");
       
        $total      = 0;
        $pajak      = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $dpp = 0;
        $terbilang  = "";

        $data       = []; //array data insert/update
        $fieldunik  = []; //array for cek unik data
        $qty        = null;
        $harga      = null;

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
            }

            if($unik=="Y"){
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[] = $dt;
            }
        }

        $idbarang      = $this->input->post("idbarang");
        $u             = $this->db->query("select idsatuan from $tabelacuan where id='$idbarang'")->row_array();

        $iddivisi   = $this->session->userdata("iddivisi");
        $yy         = getAkumBarang($idbarang,$iddivisi); 
        $dtbarang   = itemKitchenShowOne($idbarang);
        $namabarang = $dtbarang["barang"];
        $idkategori = $dtbarang["idkategori"];
        $idtype     = $dtbarang["idtype"];
        $data["idkategori"] = $idkategori;
        $data["idtype"] = $idtype;

        $justbarang = $dtbarang["justbarang"];


        if(JENISAPLIKASI=="TOKOBESI"){
            $idsatuaninput = $this->input->post("idsatuan");
        }else{
            $idsatuaninput = $u["idsatuan"];
        }

        $dtharga = getHargaJualKitchen($idbarang);

        $harga       = $dtharga["hjual"];
        $hpp         = $dtharga["hpp"];
        $qty         = valtodb("money",$this->input->post("qty"));

        if($Sukses=="Y"){
            if($harga=="" || $harga=="0.00"){
                $Sukses = "T";
                $Pesan  = "Harga Jual $justbarang Untuk belum disetting";
            }
        }
        // $idsatuan    = $this->input->post("idsatuan");                    
        if($Sukses=="Y"){
       
        //hitung total
        $total         = floatval($qty) * floatval($harga);
        $data["total"] = $total;
        $data["harga"] = $harga;
        $data["hpp"]   = $hpp;

        //setting new
        $data["ytpaket"] = "T";
        $data["idpaket"] = "";
        $data["jenisitem"] = $jenisitem;
        //end of setting new
        
        if($action=="add"){
            $data["status"]     = "O";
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
        //cek ketersediaan stok 
        }
      
        if($Sukses=="Y"){
            foreach ($fieldunik as $e) { //inisialisasi data valid , 
                $kolom  = $e['kolom'];
                $label  = $e['label'];
                $value  = $e['value'];
   
                $kondisi = ($action=="add") ? "and jenisitem<>'$jenis'  and ytpaket<>'Y'": " and jenisitem<>'$jenis' and id<>'$id'  and ytpaket<>'Y'";
                $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and temp_id=$temp_id and isdeleted=0 $kondisi")->num_rows();
   
                $Sukses = ($ada>0) ? "T":"Y";
                if($kolom=="idbarang"){
                    $dt   = getInfoKitchen($value);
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
             //eksekusi
             $data["idsatuan"] = $idsatuaninput;    
              if($action=="add"){
                $this->db->set('id', 'UUID()', FALSE);
                 $this->db->insert("$tabel",$data);
              }elseif($action=="edit"){
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }
              
              $rekapTotal = rekapTotalPenjualan($tabelmaster,$tabel,$temp_id);
              
              $total             = $rekapTotal["total"];
              $dpp               = $rekapTotal["dpp"];
              $potonganpenjualan = $rekapTotal["potonganpenjualan"];
              $pajak             = $rekapTotal["pajak"];
              $grandtotal        = $rekapTotal["grandtotal"];
              $ongkoskirim       = $rekapTotal["ongkoskirim"];
              $grandakhir        = $rekapTotal["grandakhir"];
              $terbilang         = $rekapTotal["terbilang"];

              unset($rekapTotal["terbilang"]);    
              unset($rekapTotal["potonganpenjualan"]);    
              unset($rekapTotal["ongkoskirim"]);    
              unset($rekapTotal["dpp"]);    

              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabelmaster",$rekapTotal);
              
              
              $Pesan             = "Berhasil";
           }

            $this->db->trans_commit();
            $hasil    = array('Sukses'  => $Sukses,
                            'Pesan'     => $Pesan,
                            "data"      => array( "transaksi"   => "barangjasa",
                                                  "total"         => convMoneyCustom($total,0),
                                                  "dpp"         => convMoneyCustom($dpp,0),
                                                  "pajak"       => convMoneyCustom($pajak,0),
                                                  "grandtotal"  => convMoneyCustom($grandtotal,0),
                                                  "grandakhir"  => convMoneyCustom($grandakhir,0),
                                                  "terbilang"   => $terbilang
                                                ),
                            "disablemaster" =>  ["transaksi"=>$master["controller"],
                                                "content" => [["id"=>"idpelanggan","enable"=>"T"]]
                                                ]
                            );
        return $hasil;

    }
   
    function savedetaillc($master,$items,$dtpaket){
        $this->db->trans_begin();;
        $Sukses  = "Y";
        $Pesan   = "";
        $jenisitem = "lc";
        $tabelacuan = "m_guideservice";

          
        $tabel        = $master['tabeldet'];
        $tabelmaster  = $master['tabel'];
        $iddivisi     = $this->session->userdata("iddivisi");
        $action       = $this->input->post("action");
        $temp_id      = $this->input->post("temp_id");
        $id_name      = $master["id_name"];
        $id           = $this->input->post("$id_name");
       
        $total      = 0;
        $pajak      = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $dpp = 0;
        $terbilang  = "";

        $data       = []; //array data insert/update
        $fieldunik  = []; //array for cek unik data
        $qty        = null;
        $harga      = null;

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
            }

            if($unik=="Y"){
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[] = $dt;
            }
        }

      
        $idbarang      = $this->input->post("idbarang");
        $u             = $this->db->query("select idsatuan from $tabelacuan where id='$idbarang'")->row_array();
        

        $iddivisi   = $this->session->userdata("iddivisi");
        $yy         = getAkumBarang($idbarang,$iddivisi); 
        $dtbarang   = SGShowOne($idbarang);
        $namabarang = $dtbarang["barang"];
        $idkategori = $dtbarang["idkategori"];
        $idtype     = $dtbarang["idtype"];
        $data["idkategori"] = $idkategori;
        $data["idtype"] = $idtype;
        $justbarang = $dtbarang["justbarang"];


        if(JENISAPLIKASI=="TOKOBESI"){
            $idsatuaninput = $this->input->post("idsatuan");
        }else{
            $idsatuaninput = $u["idsatuan"];
        }

        $dtharga = getHargaJualLC($idbarang);

        $harga       = $dtharga["hjual"];
        $hpp         = $dtharga["hpp"];
        $qty         = valtodb("money",$this->input->post("qty"));

        if($Sukses=="Y"){
            if($harga=="" || $harga=="0.00"){
                $Sukses = "T";
                $Pesan  = "Harga Jual $justbarang Untuk belum disetting";
            }
        }
        // $idsatuan    = $this->input->post("idsatuan");                    
        if($Sukses=="Y"){
       
        //hitung total
        $total         = floatval($qty) * floatval($harga);
        $data["total"] = $total;
        $data["harga"] = $harga;
        $data["hpp"]   = $hpp;

        //setting new
        $data["ytpaket"] = "T";
        $data["idpaket"] = "";
        $data["jenisitem"] = $jenisitem;
        //end of setting new
        
        if($action=="add"){
            $data["status"]     = "O";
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
        //cek ketersediaan stok 
        }
      
        if($Sukses=="Y"){
            foreach ($fieldunik as $e) { //inisialisasi data valid , 
                $kolom  = $e['kolom'];
                $label  = $e['label'];
                $value  = $e['value'];
   
                $kondisi = ($action=="add") ? "": "id<>'$id'";
                $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and temp_id=$temp_id and isdeleted=0 $kondisi")->num_rows();
   
                $Sukses = ($ada>0) ? "T":"Y";
                if($kolom=="idbarang"){
                    $dt   = getinfoLC($value);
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
             //eksekusi
             $data["idsatuan"] = $idsatuaninput;    
              if($action=="add"){
                $this->db->set('id', 'UUID()', FALSE);
                 $this->db->insert("$tabel",$data);
              }elseif($action=="edit"){
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }
              
              $rekapTotal = rekapTotalPenjualan($tabelmaster,$tabel,$temp_id);
              
              $total             = $rekapTotal["total"];
              $dpp               = $rekapTotal["dpp"];
              $potonganpenjualan = $rekapTotal["potonganpenjualan"];
              $pajak             = $rekapTotal["pajak"];
              $grandtotal        = $rekapTotal["grandtotal"];
              $ongkoskirim       = $rekapTotal["ongkoskirim"];
              $grandakhir        = $rekapTotal["grandakhir"];
              $terbilang         = $rekapTotal["terbilang"];

              unset($rekapTotal["terbilang"]);    
              unset($rekapTotal["potonganpenjualan"]);    
              unset($rekapTotal["ongkoskirim"]);    
              unset($rekapTotal["dpp"]);    

              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabelmaster",$rekapTotal);
              
              $Pesan             = "Berhasil";

           }

            $this->db->trans_commit();
            $hasil    = array('Sukses'  => $Sukses,
                            'Pesan'     => $Pesan,
                            "data"      => array( "transaksi"   => "barangjasa",
                                                  "total"       => convMoneyCustom($total,0),
                                                  "dpp"         => convMoneyCustom($dpp,0),
                                                  "pajak"       => convMoneyCustom($pajak,0),
                                                  "grandtotal"  => convMoneyCustom($grandtotal,0),
                                                  "grandakhir"  => convMoneyCustom($grandakhir,0),
                                                  "terbilang"   => $terbilang
                                                ),
                            "disablemaster" =>  ["transaksi"=>$master["controller"],
                                                "content" => [["id"=>"idpelanggan","enable"=>"T"]]
                                                ]
                            );
        return $hasil;

    }

    function saverekappaket($master,$alldetail,$dtpaket){
        $this->db->trans_begin();;
        $Sukses  = "Y";
        $Pesan   = "";
        $jenisitem = "lc";
        $tabelacuan = "t_paket";

        $total      = 0;
        $pajak      = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $dpp = 0;
        $terbilang  = "";


    
        $tabel        = $master['tabeldet'];
        $tabelmaster  = $master['tabel'];
        $iddivisi     = $this->session->userdata("iddivisi");
        $action       = $this->input->post("action");
        $temp_id      = $this->input->post("temp_id");
        $id_name      = $master["id_name"];
        $id           = $this->input->post("$id_name");

        $idpaket      = $this->input->post("idpaket");

        $cek           = $this->db->query("select a.id,a.temp_id,a.idsaat,b.nama  from $tabelacuan a left join m_saat b on a.idsaat=b.id where a.id='$idpaket'")->row_array();
        $saatnow       = $this->config->item("moment_transaction");
        $idpaket       = $cek["id"];

        $saatpaket     = $cek["nama"];
        if($saatpaket=="ALLDAY"){
           $Sukses = "Y";
        }elseif($saatpaket=="SIANG"){
           if($saatnow=="siang"){
               $Sukses = "Y";
           }else{
               $Sukses = "T";
               $Pesan  = "Paket Untuk Siang Hari, Tidak dapat digunakan saat ini.";
           }
        }elseif($saatpaket=="MALAM"){
            if($saatnow=="malam"){
                $Sukses = "Y";
            }else{
                $Sukses = "T";
                $Pesan  = "Paket Untuk Malam Hari, Tidak dapat digunakan saat ini.";
            }
         } 

         if($Sukses=="Y"){
            $temp_id_paket = $cek["temp_id"];
            $detailpaket   = $this->db->query("select * from t_paketdet where temp_id=$temp_id_paket and isdeleted=0");

            $cekurut = $this->db->query("select * from $tabel where temp_id=$temp_id and isdeleted=0 and ytpaket='Y' group by idpaket");
           
            $jml = $cekurut->num_rows();
            $urutpaket = $jml + 1;
            // echo "jumlah $jml , urutpaket $urutpaket - ";
    
            foreach($detailpaket->result_array() as $dp){
                 $iddetailpaket           = $dp["id"];
                 $idkategori              = $dp["idkategori"]; //untuk menentukan 
                 $jenisitem               = getJenisItem($idkategori);
                 $qty                     = $dp["qty"];
                 $harga                   = $dp["harga"];
                 $idbarang                = $dp["idbarang"];
                 $ytopsional              = $dp["ytopsional"];
                 $idkategori              = $dp["idkategori"];
                 $idtype                  = $dp["idtype"];

                 //cek ada berapa paket di detail 
                 
               


                 $dtpaket = array("ytpaket"       => "Y",
                                  "idpaket"       => $idpaket,
                                  "urutpaket"     => $urutpaket,
                                  "iddetailpaket" => $iddetailpaket,
                                  "idkategori"    => $idkategori,
                                  "idtype"        => $idtype,
                                  "idbarang"      => $idbarang, 
                                  "qty"           => $qty,
                                  "harga"         => $harga,
                                  "ytopsional"    => $ytopsional,
                                  "action"        => "add"  //ini nanti bisa lewat post untuk yang edit
                                  );


                 if($jenisitem=="barang"){
                    $this->savepaketdetail($master,$dtpaket);
                 }elseif($jenisitem=="kitchen"){
                    $this->savepaketdetailkitchen($master,$dtpaket);
                 }elseif($jenisitem=="room"){
                    $this->savepaketdetailroom($master,$dtpaket);
                 }elseif($jenisitem=="lc"){
                    $items = $alldetail["ielc"];
                    $this->savepaketdetaillc($master,$dtpaket,$items);
                 }


                

            }

              $rekapTotal = rekapTotalPenjualan($tabelmaster,$tabel,$temp_id);
              
              $total             = $rekapTotal["total"];
              $dpp               = $rekapTotal["dpp"];
              $potonganpenjualan = $rekapTotal["potonganpenjualan"];
              $pajak             = $rekapTotal["pajak"];
              $grandtotal        = $rekapTotal["grandtotal"];
              $ongkoskirim       = $rekapTotal["ongkoskirim"];
              $grandakhir        = $rekapTotal["grandakhir"];
              $terbilang         = $rekapTotal["terbilang"];

              unset($rekapTotal["terbilang"]);    
              unset($rekapTotal["potonganpenjualan"]);    
              unset($rekapTotal["ongkoskirim"]);    
              unset($rekapTotal["dpp"]);    

              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabelmaster",$rekapTotal);


         }

     
        $this->db->trans_commit();
            $hasil    = array('Sukses'  => $Sukses,
                            'Pesan'     => $Pesan,
                            "data"      => array( "transaksi"   => "barangjasa",
                                                  "total"       => convMoneyCustom($total,0),
                                                  "dpp"         => convMoneyCustom($dpp,0),
                                                  "pajak"       => convMoneyCustom($pajak,0),
                                                  "grandtotal"  => convMoneyCustom($grandtotal,0),
                                                  "grandakhir"  => convMoneyCustom($grandakhir,0),
                                                  "terbilang"   => $terbilang
                                                ),
                            "disablemaster" =>  ["transaksi"=>$master["controller"],
                                                "content" => [["id"=>"idpelanggan","enable"=>"T"]]
                                                ]
                            );
      
      return $hasil;
    }
    function savepaketdetailkitchen($master,$dtpaket){
        $this->db->trans_begin();;
        $Sukses  = "Y";
        $Pesan   = "";
        $jenisitem = "kitchen";
        $tabelacuan = "m_itemkitchen";

    
        $tabel        = $master['tabeldet'];
        $tabelmaster  = $master['tabel'];
        $iddivisi     = $this->session->userdata("iddivisi");

        $action       = $dtpaket["action"]; // $this->input->post("action");
        $statusaddpaket  = ($action=="add") ? true : false; 

        $temp_id      = $this->input->post("temp_id");
        $id_name      = $master["id_name"];
        $id           = $this->input->post("$id_name");
       
        $total      = 0;
        $pajak      = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $dpp = 0;
        $terbilang  = "";

        $data       = []; //array data insert/update
        $fieldunik  = []; //array for cek unik data

        $data["stoknotready"] = "T";
        $data["hargabelumset"] = "T";
        $data["sdhadadidetail"] = "T";
        $data["adadibuktilain"] = "T";

        $data["ketstoknotready"] = "";
        $data["kethargabelumset"] = "";
        $data["ketsdhadadetail"] = "";
        $data["ketadadibuktilain"] = "";
      
      

        $idbarang      = $dtpaket["idbarang"];

        if($idbarang==""){
            $data["stoknotready"] = "Y";
            $data["ketstoknotready"] = "Opsi Barang Belum diinput";
        }


        $qty           = $dtpaket["qty"];
        $harga         = $dtpaket["harga"];
        $u             = $this->db->query("select idsatuan from $tabelacuan where id='$idbarang'")->row_array();

        $yy         = getAkumBarang($idbarang,$iddivisi); 
        $dtbarang   = itemKitchenShowOne($idbarang);
        $namabarang = $dtbarang["barang"];
        $idkategori = $dtbarang["idkategori"];
        $idtype     = $dtbarang["idtype"];
        $data["idkategori"] = $idkategori;
        $data["idtype"] = $idtype;
        $justbarang = $dtbarang["justbarang"];
        $idsatuaninput = $u["idsatuan"];


      
        $dtharga = getHargaJualKitchen($idbarang);
    
        $hpp         = $dtharga["hpp"];
     
        if($Sukses=="Y"){
            if($harga=="" || $harga=="0.00"){
                $Pesan  = "Harga Jual $justbarang di Paket belum disetting";
                $data["hargabelumset"] = "Y";
                $data["kethargabelumset"] = $Pesan;

                if($action=="edit"){
                    $Sukses = "T";
                }
                // $Sukses = "T";
                
            }
        }
        // $idsatuan    = $this->input->post("idsatuan");                    
        if($Sukses=="Y"){
       
        //hitung total
        $total         = floatval($qty) * floatval($harga);
        $data["total"] = $total;
        $data["idsatuan"]   = $idsatuaninput;
        $data["qty"]   = $qty;
        $data["harga"] = $harga;
        $data["hpp"]   = $hpp;

       //setting new
       $data["ytpaket"] = $dtpaket["ytpaket"];
       $data["idbarang"] = $dtpaket["idbarang"];
       $data["ytopsional"] = $dtpaket["ytopsional"];
       $data["idpaket"] = $dtpaket["idpaket"];
       $data["iddetailpaket"] = $dtpaket["iddetailpaket"];
       $data["idkategori"] = $dtpaket["idkategori"];
       $data["idtype"] = $dtpaket["idtype"];
       $data["jenisitem"] = $jenisitem;
       //end of setting new
        
        if($action=="add"){
            $data["urutpaket"] = $dtpaket["urutpaket"];
            $data["status"]     = "O";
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
        //cek ketersediaan stok 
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
                    $dt   = getInfoKitchen($value);
                    $item = $dt["kode"]."-".$dt["nama"]; 
                    
                }else{
                    $item = $value;
                }
                $Pesan  = ($Sukses=="T") ? "$label : $item Sudah ada didalam Detail":"";
                $data["stoknotready"] = "Y";
                $data["ketstoknotready"] = $Pesan;

                if($action=="edit"){
                    $Sukses = "T";
                    break;
                }

                // if($Sukses=="T"){
                //    break;
                // }
              }
        }

       

           if($Sukses=="Y"){
             //eksekusi
             $data["idsatuan"] = $idsatuaninput;    
              if($action=="add"){
                $this->db->set('id', 'UUID()', FALSE);
                 $this->db->insert("$tabel",$data);
              }elseif($action=="edit"){
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }
              
              $rekapTotal = rekapTotalPenjualan($tabelmaster,$tabel,$temp_id);
              
              $total             = $rekapTotal["total"];
              $dpp               = $rekapTotal["dpp"];
              $potonganpenjualan = $rekapTotal["potonganpenjualan"];
              $pajak             = $rekapTotal["pajak"];
              $grandtotal        = $rekapTotal["grandtotal"];
              $ongkoskirim       = $rekapTotal["ongkoskirim"];
              $grandakhir        = $rekapTotal["grandakhir"];
              $terbilang         = $rekapTotal["terbilang"];

              unset($rekapTotal["terbilang"]);    
              unset($rekapTotal["potonganpenjualan"]);    
              unset($rekapTotal["ongkoskirim"]);    
              unset($rekapTotal["dpp"]);    

              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabelmaster",$rekapTotal);
              
              
              $Pesan             = "Berhasil";
           }

            $this->db->trans_commit();
            $hasil    = array('Sukses'  => $Sukses,
                            'Pesan'     => $Pesan,
                            "data"      => array( "transaksi"   => "barangjasa",
                                                  "total"         => convMoneyCustom($total,0),
                                                  "dpp"         => convMoneyCustom($dpp,0),
                                                  "pajak"       => convMoneyCustom($pajak,0),
                                                  "grandtotal"  => convMoneyCustom($grandtotal,0),
                                                  "grandakhir"  => convMoneyCustom($grandakhir,0),
                                                  "terbilang"   => $terbilang
                                                ),
                            "disablemaster" =>  ["transaksi"=>$master["controller"],
                                                "content" => [["id"=>"idpelanggan","enable"=>"T"]]
                                                ]
                            );
        return $hasil;

    }
    function savepaketdetailroom($master,$dtpaket){
        $this->db->trans_begin();;
        $Sukses  = "Y";
        $Pesan   = "";
        $jenisitem = "room";
        $tabelacuan = "m_rooms";
    
        $tabel        = $master['tabeldet'];
        $tabelmaster  = $master['tabel'];
        $iddivisi     = $this->session->userdata("iddivisi");

        $action       = $dtpaket["action"]; // $this->input->post("action");
        $statusaddpaket  = ($action=="add") ? true : false;

        $temp_id      = $this->input->post("temp_id");
        $id_name      = $master["id_name"];
        $id           = $this->input->post("$id_name");
       
        $total      = 0;
        $pajak      = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $dpp = 0;
        $terbilang  = "";

        $data       = []; //array data insert/update
        $fieldunik  = []; //array for cek unik data

        $data["stoknotready"] = "T";
        $data["hargabelumset"] = "T";
        $data["sdhadadidetail"] = "T";
        $data["adadibuktilain"] = "T";

        $data["ketstoknotready"] = "";
        $data["kethargabelumset"] = "";
        $data["ketsdhadadetail"] = "";
        $data["ketadadibuktilain"] = "";
      
        $idbarang      = $dtpaket["idbarang"];

        if($idbarang=="" || $idbarang=="kosong"){
            $data["stoknotready"] = "Y";
            $data["ketstoknotready"] = "Opsi Barang Belum diinput";

            $idbarang = "";
        }

        $qty           = $dtpaket["qty"];
        $harga         = $dtpaket["harga"];
        $u             = $this->db->query("select idsatuan from $tabelacuan where id='$idbarang'")->row_array();
       

        $idsatuaninput = $u["idsatuan"];
        //cek waktu 
        
        if($action=="add"){
            $waktutransaksi =  $this->config->item("moment_transaction");
            $data["masawaktu"] = $waktutransaksi;
        }else{
            $w = $this->db->query("select masawaktu from $tabel where id='$id'")->row_array();
            $waktutransaksi = $w["masawaktu"];
        }

      
       
        $dtbarang   = RoomShowOne($idbarang);
        $namabarang = $dtbarang["barang"];
        $idkategori = $dtbarang["idkategori"];
        $idtype     = $dtbarang["idtype"];
        $data["idkategori"] = $idkategori;
        $data["idtype"] = $idtype;
        $justbarang = $dtbarang["justbarang"];


        if($Sukses=="Y"){
            if($harga=="" || $harga=="0.00"){
                // $Sukses = "T";
                $Pesan  = "Harga Jual $justbarang - dipaket belum disetting";
                $data["hargabelumset"] = "Y";
                $data["kethargabelumset"] = $Pesan;
                if($action=="edit"){
                    $Sukses = "T";
                   
                }
            }
        }


        // $idsatuan    = $this->input->post("idsatuan");                    
        if($Sukses=="Y"){
       
      
         //hitung total
         $total         = floatval($qty) * floatval($harga);
         $data["total"] = $total;
         $data["idsatuan"]   = $idsatuaninput;
         $data["qty"]   = $qty;
         $data["harga"] = $harga;
         $data["hpp"]   = 0;
 
        //setting new
        $data["ytpaket"] = $dtpaket["ytpaket"];
        $data["idbarang"] = $dtpaket["idbarang"];
        $data["ytopsional"] = $dtpaket["ytopsional"];
        $data["idpaket"] = $dtpaket["idpaket"];
        $data["iddetailpaket"] = $dtpaket["iddetailpaket"];
        $data["idkategori"] = $dtpaket["idkategori"];
        $data["idtype"] = $dtpaket["idtype"];
        $data["jenisitem"] = $jenisitem;
        //end of setting new

        if($action=="add"){
            $data["urutpaket"] = $dtpaket["urutpaket"];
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

        }
      
        if($Sukses=="Y"){
            foreach ($fieldunik as $e) { //inisialisasi data valid , 
                $kolom  = $e['kolom'];
                $label  = $e['label'];
                $value  = $e['value'];
   
                $kondisi = ($action=="add") ? "": "and id<>'$id'";
                $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and temp_id=$temp_id and isdeleted=0 $kondisi")->num_rows();
   
                $Sukses = ($ada>0) ? "T":"Y";
                if($kolom=="idbarang"){
                    $dt   = getInfoRoom($value);
                    $item = $dt["kode"]."-".$dt["nama"]; 
                    
                }else{
                    $item = $value;
                }
                $Pesan  = ($Sukses=="T") ? "$label : $item Sudah ada didalam Detail":"";
                if($ada>0){
                    $data["stoknotready"] = "Y";
                    $data["ketstoknotready"] = $Pesan;
                    if($action=="edit"){
                        $Sukses = "T";
                        break;
                    }
                   break;
                }
              }
        }

        //cek sedang diinput dibukti lain tidak 
        if($Sukses=="Y"){
            $kondisi = ($action=="add") ? "": " and a.id<>'$id'";

            $cek = $this->db->query("select a.*,b.nobukti from $tabel a left join $tabelmaster b on a.temp_id=b.temp_id where b.status='O' 
                                     and a.isdeleted=0 and b.isdeleted=0 and a.jenisitem='room' 
                                     and a.idbarang='$idbarang' $kondisi");
                                    //  echo $this->db->last_query();
            if($cek->num_rows()>0){
                $ds = $cek->row_array();
                $nobuktipakai = $ds["nobukti"];
               
                $Pesan  = "Room : $justbarang masih digunakan di bukti $nobuktipakai";
                $data["stoknotready"] = "Y";
                $data["ketstoknotready"] = $Pesan;

                if($action=="edit"){
                    $Sukses = "T";
                   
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
              
              //setting dpp,potongan,ongkoskirim,pajak,grandtotal
              $rekapTotal = rekapTotalPenjualan($tabelmaster,$tabel,$temp_id);
              
              $total             = $rekapTotal["total"];
              $dpp               = $rekapTotal["dpp"];
              $potonganpenjualan = $rekapTotal["potonganpenjualan"];
              $pajak             = $rekapTotal["pajak"];
              $grandtotal        = $rekapTotal["grandtotal"];
              $ongkoskirim       = $rekapTotal["ongkoskirim"];
              $grandakhir        = $rekapTotal["grandakhir"];
              $terbilang         = $rekapTotal["terbilang"];

              unset($rekapTotal["terbilang"]);    
              unset($rekapTotal["potonganpenjualan"]);    
              unset($rekapTotal["ongkoskirim"]);    
              unset($rekapTotal["dpp"]);    

              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabelmaster",$rekapTotal);
              
              
              $Pesan             = "Berhasil";
           }

            $this->db->trans_commit();
            $hasil    = array('Sukses'  => $Sukses,
                            'Pesan'     => $Pesan,
                            "data"      => array( "transaksi"     => "barangjasa",
                                                    "total"       => convMoneyCustom($total,0),
                                                    "dpp"         => convMoneyCustom($dpp,0),
                                                    "pajak"       => convMoneyCustom($pajak,0),
                                                    "grandtotal"  => convMoneyCustom($grandtotal,0),
                                                    "grandakhir"  => convMoneyCustom($grandakhir,0),
                                                  "terbilang"   => $terbilang
                                                ),
                            "disablemaster" =>  ["transaksi"=>$master["controller"],
                                                "content" => [["id"=>"idpelanggan","enable"=>"T"]]
                                                ]
                            );
        return $hasil;

    }
    function savepaketdetaillc($master,$dtpaket,$items){
        $this->db->trans_begin();;
        $Sukses  = "Y";
        $Pesan   = "";
        $jenisitem = "lc";
        $tabelacuan = "m_guideservice";

    
        $tabel        = $master['tabeldet'];
        $tabelmaster  = $master['tabel'];
        $iddivisi     = $this->session->userdata("iddivisi");

        $action       = $dtpaket["action"]; // $this->input->post("action");
        $statusaddpaket  = ($action=="add") ? true : false;

 
        $temp_id      = $this->input->post("temp_id");
        $id_name      = $master["id_name"];
        $id           = $this->input->post("$id_name");
       
        $total      = 0;
        $pajak      = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $dpp = 0;
        $terbilang  = "";

        $data       = []; //array data insert/update
        $fieldunik  = []; //array for cek unik data

        $data["stoknotready"] = "T";
        $data["hargabelumset"] = "T";
        $data["sdhadadidetail"] = "T";
        $data["adadibuktilain"] = "T";

        $data["ketstoknotready"] = "";
        $data["kethargabelumset"] = "";
        $data["ketsdhadadetail"] = "";
        $data["ketadadibuktilain"] = "";

        $idbarang      = $dtpaket["idbarang"];

        if($idbarang=="" || $idbarang=="kosong"){
            $data["stoknotready"] = "Y";
            $data["ketstoknotready"] = "Opsi Barang Belum diinput";

            $idbarang = "";
        }


        $qty           = $dtpaket["qty"];
        $harga         = $dtpaket["harga"];
        $u             = $this->db->query("select idsatuan from $tabelacuan where id='$idbarang'")->row_array();

        $dtbarang   = SGShowOne($idbarang);
        $namabarang = $dtbarang["barang"];
        $idkategori = $dtbarang["idkategori"];
        $idtype     = $dtbarang["idtype"];
        $data["idkategori"] = $idkategori;
        $data["idtype"] = $idtype;
        $justbarang = $dtbarang["justbarang"];
        $idsatuaninput = $u["idsatuan"];

        $dtharga     = getHargaJualLC($idbarang);
        $hpp         = $dtharga["hpp"];

        if($Sukses=="Y"){
            if($harga=="" || $harga=="0.00"){
                $Sukses = "T";
                $Pesan  = "Harga Jual $justbarang Untuk belum disetting";

                if($action=="edit"){
                    $Sukses = "T";
                  
                }

            }
        }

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
            }

            if($unik=="Y"){
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[] = $dt;
            }
        }

        // $idsatuan    = $this->input->post("idsatuan");                    
        if($Sukses=="Y"){
       
            $total         = floatval($qty) * floatval($harga);
            $data["total"] = $total;
            $data["idsatuan"]   = $idsatuaninput;
            $data["qty"]   = $qty;
            $data["harga"] = $harga;
            $data["hpp"]   = $hpp;
    
           //setting new
           $data["ytpaket"] = $dtpaket["ytpaket"];
           $data["idbarang"] = $dtpaket["idbarang"];
           $data["ytopsional"] = $dtpaket["ytopsional"];
           $data["idpaket"] = $dtpaket["idpaket"];
           $data["iddetailpaket"] = $dtpaket["iddetailpaket"];
           $data["idkategori"] = $dtpaket["idkategori"];
           $data["idtype"] = $dtpaket["idtype"];
           $data["jenisitem"] = $jenisitem;
           //end of setting new
        
        if($action=="add"){
            $data["urutpaket"] = $dtpaket["urutpaket"];
            $data["status"]     = "O";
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
        //cek ketersediaan stok 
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
                    $dt   = getinfoLC($value);
                    $item = $dt["kode"]."-".$dt["nama"]; 
                    
                }else{
                    $item = $value;
                }
                $Pesan  = ($Sukses=="T") ? "$label : $item Sudah ada didalam Detail":"";

                if($ada>0){
                    $data["stoknotready"] = "Y";
                    $data["ketstoknotready"] = $Pesan;

                    if($action=="edit"){
                        $Sukses = "T";
                        break;
                    }
                   break;
                }
              }
        }

           if($Sukses=="Y"){
             //eksekusi
             $data["idsatuan"] = $idsatuaninput;    
              if($action=="add"){
                $this->db->set('id', 'UUID()', FALSE);
                 $this->db->insert("$tabel",$data);
              }elseif($action=="edit"){
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }
              
              $rekapTotal = rekapTotalPenjualan($tabelmaster,$tabel,$temp_id);
              
              $total             = $rekapTotal["total"];
              $dpp               = $rekapTotal["dpp"];
              $potonganpenjualan = $rekapTotal["potonganpenjualan"];
              $pajak             = $rekapTotal["pajak"];
              $grandtotal        = $rekapTotal["grandtotal"];
              $ongkoskirim       = $rekapTotal["ongkoskirim"];
              $grandakhir        = $rekapTotal["grandakhir"];
              $terbilang         = $rekapTotal["terbilang"];

              unset($rekapTotal["terbilang"]);    
              unset($rekapTotal["potonganpenjualan"]);    
              unset($rekapTotal["ongkoskirim"]);    
              unset($rekapTotal["dpp"]);    

              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabelmaster",$rekapTotal);
              
              $Pesan             = "Berhasil";

           }

            $this->db->trans_commit();
            $hasil    = array('Sukses'  => $Sukses,
                            'Pesan'     => $Pesan,
                            "data"      => array( "transaksi"   => "barangjasa",
                                                  "total"       => convMoneyCustom($total,0),
                                                  "dpp"         => convMoneyCustom($dpp,0),
                                                  "pajak"       => convMoneyCustom($pajak,0),
                                                  "grandtotal"  => convMoneyCustom($grandtotal,0),
                                                  "grandakhir"  => convMoneyCustom($grandakhir,0),
                                                  "terbilang"   => $terbilang
                                                ),
                            "disablemaster" =>  ["transaksi"=>$master["controller"],
                                                "content" => [["id"=>"idpelanggan","enable"=>"T"]]
                                                ]
                            );
        return $hasil;

    }


    function savepaketdetail($master,$dtpaket){
        
        $this->db->trans_begin();;
        $Sukses  = "Y";
        $Pesan   = "";
        $jenisitem = "barang";
        $tabelacuan = "m_barang";
  

        $tabel        = $master['tabeldet'];
        $tabelmaster  = $master['tabel'];
        $iddivisi     = $this->session->userdata("iddivisi");
        $action       = $dtpaket["action"]; // $this->input->post("action");
        $statusaddpaket  = ($action=="add") ? true : false; 
        $temp_id      = $this->input->post("temp_id");
        $id_name      = $master["id_name"];
        $id           = $this->input->post("$id_name");
       
        $total      = 0;
        $pajak      = 0;
        $grandtotal = 0;
        $grandakhir = 0;
        $dpp = 0;
        $terbilang  = "";

        $data       = []; //array data insert/update
        $fieldunik  = []; //array for cek unik data

        $data["stoknotready"] = "T";
        $data["hargabelumset"] = "T";
        $data["sdhadadidetail"] = "T";
        $data["adadibuktilain"] = "T";

        $data["ketstoknotready"] = "";
        $data["kethargabelumset"] = "";
        $data["ketsdhadadetail"] = "";
        $data["ketadadibuktilain"] = "";
      

        $idbarang          = $dtpaket["idbarang"];

      
        if($idbarang=="" || $idbarang=="kosong"){
            $data["stoknotready"] = "Y";
            $data["ketstoknotready"] = "Opsi Barang Belum diinput";

            $idbarang = "";
        }

        $yy                = getAkumBarang($idbarang,$iddivisi); 
        $qty               = $dtpaket["qty"];
        $harga             = $dtpaket["harga"];
        $total             = floatval($qty) * floatval($harga);
        $u                 = $this->db->query("select idsatuan from $tabelacuan where id='$idbarang'")->row_array();
        $idsatuaninput     = $u["idsatuan"];


        $dtbarang   = barangShowOne($idbarang);
        $namabarang = $dtbarang["barang"];
        $idkategori = $dtbarang["idkategori"];
        $idtype     = $dtbarang["idtype"];
        $data["idkategori"] = $idkategori;
        $data["idtype"] = $idtype;
        $justbarang = $dtbarang["justbarang"];
        

        if($Sukses=="Y"){
            if($harga=="" || $harga=="0.00"){
                $Pesan  = "Harga Jual $justbarang Untuk dipaket belum disetting";
                $data["hargabelumset"] = "Y";
                $data["kethargabelumset"] = $Pesan;

                if($action=="edit"){
                    $Sukses = "T";
                  
                }
               
                $harga = 0;
            }
        }


        // $idsatuan    = $this->input->post("idsatuan");                    
        if($Sukses=="Y"){
       
        //hitung total
        $total         = floatval($qty) * floatval($harga);
        $data["qty"]   = $qty;
        $data["total"] = $total;
        $data["harga"] = $harga;
        $data["idsatuan"] = $idsatuaninput;

        //setting new
        $data["ytpaket"] = $dtpaket["ytpaket"];
        $data["idbarang"] = $dtpaket["idbarang"];
        $data["ytopsional"] = $dtpaket["ytopsional"];
        $data["idpaket"] = $dtpaket["idpaket"];
        $data["iddetailpaket"] = $dtpaket["iddetailpaket"];
        $data["idkategori"] = $dtpaket["idkategori"];
        $data["idtype"] = $dtpaket["idtype"];
        $data["jenisitem"] = $jenisitem;
        
        //end of setting new
        
       
        if($action=="add"){
            $data["urutpaket"] = $dtpaket["urutpaket"];
            $data["status"]     = "O";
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

        

        $qtyinput      = $qty;
        
        $xx = $this->db->query("select b.nobukti, a.* from $tabel a left join $tabelmaster b on a.temp_id=b.temp_id where a.isdeleted=0 and a.idbarang='$idbarang' and a.status='O'
                                and b.isdeleted=0 and a.temp_id<>$temp_id")->result_array();
              
        $qtysedanginput = 0;
        foreach($xx as $x){
            $idbarangX         = $x["idbarang"];
            if(JENISAPLIKASI=="TOKOBESI"){
                $idsatuansdginput = $x["idsatuan"];
            }else{
                $u = $this->db->query("select idsatuan from $tabelacuan where id='$idbarangX'")->row_array();
                $idsatuansdginput = $u["idsatuan"];
            }
            
            $qtysdginput      = $x["qty"];

            $qtysedanginput   += convInputan($idbarangX,$idsatuaninput,$idsatuansdginput,$qtysdginput);
        }

        

     

            $stokready        = $yy["s_akhir"];
            $stokreadyconvert = ConvInputanReady($idbarang,$stokready,$idsatuaninput);
    
            $sisa = floatval($stokreadyconvert) - floatval($qtysedanginput) - floatval($qtyinput);
    
            if($sisa<0 && $idbarang!=""){
                // echo "idbarang $idbarang";
                $ux = $this->db->query("select satuan from m_satuanbarang where id='$idsatuaninput'")->row_array();
                $satuannya = $ux["satuan"];
                // $Sukses = "T";
                $Pesan  = "Sisa Stok $namabarang Tidak mencukupi, Saldo Akhir = $stokreadyconvert $satuannya, Sedang Input = $qtysedanginput, Akan Input = $qtyinput";
                $data["stoknotready"] = "Y";
                $data["ketstoknotready"] = $Pesan;
    
                if($action=="edit"){
                    $Sukses = "T";
                   
                }
            }

       
        }
      
        if($Sukses=="Y"){
            foreach ($fieldunik as $e) { //inisialisasi data valid , 
                $kolom  = $e['kolom'];
                $label  = $e['label'];
                $value  = $e['value'];
   
                $kondisi = ($action=="add") ? "and ytpaket='Y'": " id<>'$id' and ytpaket='Y'";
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
                    $data["sdhadadidetail"] = "Y";
                    $data["ketsdhadadetail"] = $Pesan;

                    if($action=="edit"){
                        $Sukses = "T";
                        break;
                    }
                   break;
                }
              }
        }


           if($Sukses=="Y"){
             //eksekusi
             $data["idsatuan"] = $idsatuaninput;    
              if($action=="add"){
                $this->db->set('id', 'UUID()', FALSE);
                 $this->db->insert("$tabel",$data);
              }elseif($action=="edit"){
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }

            //   echo $this->db->last_query();
              
              $rekapTotal = rekapTotalPenjualan($tabelmaster,$tabel,$temp_id);
              
              $total             = $rekapTotal["total"];
              $dpp               = $rekapTotal["dpp"];
              $potonganpenjualan = $rekapTotal["potonganpenjualan"];
              $pajak             = $rekapTotal["pajak"];
              $grandtotal        = $rekapTotal["grandtotal"];
              $ongkoskirim       = $rekapTotal["ongkoskirim"];
              $grandakhir        = $rekapTotal["grandakhir"];
              $terbilang         = $rekapTotal["terbilang"];

              unset($rekapTotal["terbilang"]);    
              unset($rekapTotal["potonganpenjualan"]);    
              unset($rekapTotal["ongkoskirim"]);    
              unset($rekapTotal["dpp"]);    

              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabelmaster",$rekapTotal);
              
              
              $Pesan             = "Berhasil";
           }
           
            $this->db->trans_commit();
            $hasil    = array('Sukses'  => $Sukses,
                            'Pesan'     => $Pesan,
                            "data"      => array( "transaksi"   => "barangjasa",
                                                  "total"         => convMoneyCustom($total,0),
                                                  "dpp"         => convMoneyCustom($dpp,0),
                                                  "pajak"       => convMoneyCustom($pajak,0),
                                                  "grandtotal"  => convMoneyCustom($grandtotal,0),
                                                  "grandakhir"  => convMoneyCustom($grandakhir,0),
                                                  "terbilang"   => $terbilang
                                                ),
                            "disablemaster" =>  ["transaksi"=>$master["controller"],
                                                "content" => [["id"=>"idpelanggan","enable"=>"T"]]
                                                ]
                            );
        return $hasil;

    }



    function savemasterfirst($master,$items,$temp_id){
        $this->db->trans_begin();;
        $tabel       = $master['tabel'];

        $iddivisi    = $this->session->userdata("iddivisi");
        $cek         = $this->db->query("select id,temp_id from $tabel where temp_id=$temp_id");
        $grandtotal  = 0;
        $grandakhir  = 0;
        $potonganpenjualan  = 0;
        $ongkoskirim  = 0;
        $total  = 0;
        $pajak  = 0;
      
        $nobukti                = getNobuktiNew("JL",$iddivisi);
        
        $data                   = []; //array data insert/update
        $data["idpelanggan"]    = $items[2]["iddefault"];// $datakirim["idpelanggan"];
        $data["jenispelanggan"] = $items[8]["iddefault"];
        $data["idbayar"]        = $items[4]["iddefault"];
        $data["ytpajak"]        = $items[5]["iddefault"];
        $data["iddivisi"]   = $iddivisi;
        $data["nobukti"]    = $nobukti;
        $data['isdeleted']  = 0;
        $data['useri']      = $this->session->userdata("username");
        $data['iduseri']    = $this->session->userdata("iduser");
        $data['created']    = date('Y-m-d H:i:s'); 
        $data["status"]     = "O";
        $data["temp_id"]    = $temp_id;
        $data["tglinvoice"] = date("Y-m-d");

       
        $data["potonganpenjualan"] = $potonganpenjualan;
        $data["ongkoskirim"] = $ongkoskirim;
        $data["pajak"] = $pajak;
        $data["total"] = $total;
        $data["grandtotal"] = $grandtotal;
        $data["grandakhir"] = $grandakhir;
        $terbilang = terbilang($grandtotal);
        $data["terbilang"] = $terbilang;


        $this->db->set('id', 'UUID()', FALSE);
        $this->db->insert("$tabel",$data);
       
        $this->db->trans_commit();

    }

    function updateTypeHarga($idpelangganbaru,$temp_id){
       $Sukses      = "Y";
       $Pesan       = "";
       $this->db->trans_begin();;

       $total       = 0;
       $dpp         = 0;
       $potonganpenjualan = 0;
       $pajak       = 0;
       $grandtotal  = 0;
       $ongkoskirim = 0;
       $grandakhir  = 0;
       
       $terbilang   = "";
       $last        = "";
       $master      = $this->master;

       $tabelmaster = "t_penjualan";
       $tabeldetail = "t_penjualandet";

       $all         = $this->db->query("select a.*,c.id as idtypeharga,c.type from $tabelmaster a 
                                        left join m_pelanggan b 
                                        on a.idpelanggan=b.id 
                                        left join m_typeharga c 
                                        on b.idjenis=c.id 
                                        where a.temp_id=$temp_id")->row_array();

        $idpelangganlama = $all["idpelanggan"];
        $cek             = $this->db->query("select a.idjenis,b.id as idtypeharga,b.type from m_pelanggan a 
                                            left join m_typeharga b 
                                            on a.idjenis=b.id where a.id='$idpelangganbaru'")->row_array();

        $idtypeharga = $cek["idtypeharga"];
        $typeharga   = $cek["type"];
        $dtdetail = $this->db->query("select * from $tabeldetail where
                                      temp_id=$temp_id and ytpaket='T' and jenisitem='barang' 
                                      and isdeleted=0 ")->result_array();
      
       foreach($dtdetail as $d){
           $idbarang      = $d["idbarang"];
           $idsatuaninput = $d["idsatuan"];
           $harga         = getHargaJual($idbarang,$idtypeharga,$idsatuaninput);
           $dtbarang      = barangShowOne($idbarang);
           $justbarang    = $dtbarang["justbarang"];

           if($harga=="" || $harga=="0.00"){
                $Sukses = "T";
                $Pesan  = "Harga Jual $justbarang Untuk $typeharga belum disetting";
            break;
        }
           
       }

       if($Sukses=="Y"){

        foreach($dtdetail as $d){
            $iddetail      = $d["id"];
            $qty           = $d["qty"];
            $idbarang      = $d["idbarang"];
            $idsatuaninput = $d["idsatuan"];
            $harga         = getHargaJual($idbarang,$idtypeharga,$idsatuaninput);
            $dtbarang      = barangShowOne($idbarang);
            $justbarang    = $dtbarang["justbarang"];

            $total = $harga * $qty;
            $data = [];
            $data["harga"] = $harga;
            $data["total"] = $total;
            $data["modified"] = date("Y-m-d H:i:s");

            $this->db->where("id",$iddetail);
            $this->db->update("$tabeldetail",$data);
 
           
            
        }

        $this->db->query("update $tabelmaster set idpelanggan='$idpelangganbaru' where temp_id=$temp_id");
       }

       if($Sukses=="Y"){
              $rekapTotal        = rekapTotalPenjualan($tabelmaster,$tabeldetail,$temp_id);
              $total             = $rekapTotal["total"];
              $dpp               = $rekapTotal["dpp"];
              $potonganpenjualan = $rekapTotal["potonganpenjualan"];
              $pajak             = $rekapTotal["pajak"];
              $grandtotal        = $rekapTotal["grandtotal"];
              $ongkoskirim       = $rekapTotal["ongkoskirim"];
              $grandakhir        = $rekapTotal["grandakhir"];
              $terbilang         = $rekapTotal["terbilang"];

              unset($rekapTotal["terbilang"]);    
              unset($rekapTotal["potonganpenjualan"]);    
              unset($rekapTotal["ongkoskirim"]);    
              unset($rekapTotal["dpp"]);    

              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabelmaster",$rekapTotal);

       }

       $this->db->trans_commit();

       $hasil    = array('Sukses'          => $Sukses,
                         'Pesan'           => $Pesan,
                         "idpelangganlama" => $idpelangganlama,
                         "data"            => array("transaksi"         => "barangjasa",
                                                    "total"             => convMoneyCustom($total,0),
                                                    "dpp"               => convMoneyCustom($dpp,0),
                                                    "pajak"             => convMoneyCustom($pajak,0),
                                                    "grandtotal"        => convMoneyCustom($grandtotal,0),
                                                    "grandakhir"        => convMoneyCustom($grandakhir,0),
                                                    "potonganpenjualan" => convMoneyCustom($potonganpenjualan,0),
                                                    "ongkoskirim"       => convMoneyCustom($ongkoskirim,0),
                                                    "terbilang"         => $terbilang
                                           ),
                       "disablemaster" =>  ["transaksi"=>$master["controller"],
                                           "content" => [["id"=>"idpelanggan","enable"=>"T"]]
                                           ]
                       );
      return $hasil;


    }
    function savemaster($master,$items,$mode){
        /*
         Cek HArga sudah diset -> njagani kalau ganti pelanggan 
         Jik Bayar EDC , EDC harus dipilih 


        */
        $this->db->trans_begin();;
        $tabel       = $master['tabel'];
        $tabeldetail = $master["tabeldet"];

        $Sukses  = "Y";
        $Pesan   = "";


        $iddivisi    = $this->session->userdata("iddivisi");
        $temp_id     = $this->input->post("temp_id");
        $cek         = $this->db->query("select id,temp_id from $tabel where temp_id=$temp_id");
        $ada = $cek->num_rows();
        $status = $this->input->post("status");
        $grandtotal  = 0;
        $grandakhir  = 0;
        $total  = 0;
        $pajak  = 0;
       

        $alldata = $this->db->query("select * from $tabel where temp_id=$temp_id")->row_array();

        if($ada==0){
            $action = "add";
            $id = "";
            $nobukti            = getNobuktiNew("JL",$iddivisi);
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


        if($action=="edit" && $status!="O"){
            $Sukses = "T";
            $Pesan  = "Status bukan O, Gagal Edit";
        }

        $yy = $this->db->query("select * from t_returpenjualan where status='O' and isdeleted=0")->num_rows();
        if($yy>0){
            $Sukses = "T";
            $Pesan  = "Masih ada Bukti Retur Penjualan Status O, Mohon Selesaikan dahulu";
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
              }elseif($action=="edit"){
                 unset($data["tglinvoice"]);
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }
              
                //cek sum detail, dan kemudian update..
              $ytpajak = $this->input->post("ytpajak");
              $total = 0;
              $pajak = 0;
              $su      = $this->db->query("select ifnull(sum(total),0) as total from $tabeldetail where temp_id=$temp_id and isdeleted=0");
              if($su->num_rows()>0){
                  $suk   = $su->row_array();
                  $total = $suk["total"];
              }
             

            //   $potonganpenjualan = valtodb("angka",$this->input->post("potonganpenjualan"));
            //   $grandtotal = $total - $potonganpenjualan;

            //   $new["total"]      = $total;
            //   $new["potonganpenjualan"] = $potonganpenjualan;
            //   $new["grandtotal"] = $grandtotal;

            //   if($ytpajak=="Y"){
            //       $pajak = (10/100) * $grandtotal;
            //     }

            // //   $grandtotal        = $total+$pajak;
            //   $new["ytpajak"]    = $ytpajak;
            //   $new["pajak"]      = $pajak;

            //   $ongkoskirim       = valtodb("angka",$this->input->post("ongkoskirim"));
            //   $new["ongkoskirim"] = $ongkoskirim;
            
            //   $grandakhir = $grandtotal + $pajak + $ongkoskirim;
            //   $new["grandakhir"] = $grandakhir;
              

              $databukti = $this->db->query("select *,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan from $tabel where temp_id=$temp_id")->row_array();
              $idbayar = $databukti["idbayar"];//$this->input->post("idbayar");
              $bayar   = cekBayar($idbayar);

              if($bayar=="TUNAI"){
                $sdhbayar = $grandakhir;
                $blmbayar = 0;
                $jatuhtempo = date("Y-m-d");
            }else{
                $sdhbayar = 0;
                $blmbayar = $grandakhir;
                //cek jatuh tempo
                $idpelanggan = $this->input->post("idpelanggan");
                $to = $this->db->query("select top from m_pelanggan where id='$idpelanggan'")->row_array();
                $top = $to["top"];
                $tgl1 = date("Y-m-d");
                $jatuhtempo = date('Y-m-d', strtotime("+$top days", strtotime($tgl1)));
                
            }
                $new["sdhbayar"] = $sdhbayar;
                $new["blmbayar"] = $blmbayar;
                $new["jatuhtempo"] = $jatuhtempo;
             
              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabel",$new);

              if($mode=="posting"){
                  //cek sdh ada detail belum.
                  $ky = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 ");
                  if($ky->num_rows()==0){
                      $Sukses = "T";
                      $Pesan = "Gagal Posting, Belum ada Detail";
                  }else{
                        // masuk ke log_stok.. 
                    //update penjualanDet update status ke C
                    $this->db->query("update $tabeldetail set status='C' where temp_id=$temp_id");
                  
                  

                  // Cek Bayar = "Tunai/Kredit"
                  $idbayar = $databukti["idbayar"];//$this->input->post("idbayar");
                  $bayar   = cekBayar($idbayar);
                  $ytpajak = $databukti["ytpajak"];
                  $total   = $databukti["total"];
                  $pajak   = $databukti["pajak"];
                  $grandtotal = $databukti["grandtotal"];
                  $grandakhir = $databukti["grandakhir"];
                  $ongkoskirim = $databukti["ongkoskirim"];
                  $potonganpenjualan = $databukti["potonganpenjualan"];

                  $idpelanggan = $databukti["idpelanggan"];
                  $dtpelanggan   = getInfoPelanggan($idpelanggan);
                  $pelanggan     = $dtpelanggan["kode"]." - ".$dtpelanggan["namalengkap"];

                  $forbb["tglposting"] = date("Y-m-d");
                  $forbb["nobukti"] = $databukti["nobukti"];
                  $forbb["iddivisi"] = $databukti["iddivisi"];
                  $forbb["user"]     = $this->session->userdata("username");
                  $forbb["isdeleted"] = 0;
                  $forbb["created"] = date("Y-m-d H:i:s");
                  $forbb["temp_id"] = $databukti["temp_id"];
                  $forbb["controller"] = $master["controller"];
                  $forbb["scope"]      = "hq";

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

             }else{
                $Pesan = "Berhasil";
             }
              
           }

        $this->db->trans_commit();
       // $terbilang = terbilang($totaldebet);
      
        $terbilang = "Rp ".number_format($grandakhir,2,",",".")." == ".terbilang($grandakhir)." ==";
        //start
         //setting dpp,potongan,ongkoskirim,pajak,grandtotal
         $rekapTotal = rekapTotalPenjualan($tabel,$tabeldetail,$temp_id);
              
         $total             = $rekapTotal["total"];
         $dpp               = $rekapTotal["dpp"];
         $potonganpenjualan = $rekapTotal["potonganpenjualan"];
         $pajak             = $rekapTotal["pajak"];
         $grandtotal        = $rekapTotal["grandtotal"];
         $ongkoskirim       = $rekapTotal["ongkoskirim"];
         $grandakhir        = $rekapTotal["grandakhir"];
         $terbilang         = $rekapTotal["terbilang"];

         
       $hasil    = array('Sukses'  => $Sukses,
                       'Pesan'     => $Pesan,
                       "data"      => array( "transaksi"     => "barangjasa",
                                               "total"       => convMoneyCustom($total,0),
                                               "dpp"         => convMoneyCustom($dpp,0),
                                               "pajak"       => convMoneyCustom($pajak,0),
                                               "grandtotal"  => convMoneyCustom($grandtotal,0),
                                               "grandakhir"  => convMoneyCustom($grandakhir,0),
                                               "terbilang"   => $terbilang
                                           ),
                       "disablemaster" =>  ["transaksi"=>$master["controller"],
                                           "content" => [["id"=>"idpelanggan","enable"=>"T"]]
                                           ]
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

    function hapusdatadetailbarangjasa($tabeldetail,$tabelmaster,$syarathapus,$id,$temp_id,$controller){
        //cek syarat hapus dulu.
        $Sukses = "Y";
        $Pesan  = "";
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
            

            
             $rekapTotal = rekapTotalPenjualan($tabelmaster,$tabeldetail,$temp_id);
              
              $total             = $rekapTotal["total"];
              $dpp               = $rekapTotal["dpp"];
              $potonganpenjualan = $rekapTotal["potonganpenjualan"];
              $pajak             = $rekapTotal["pajak"];
              $grandtotal        = $rekapTotal["grandtotal"];
              $ongkoskirim       = $rekapTotal["ongkoskirim"];
              $grandakhir        = $rekapTotal["grandakhir"];
              $terbilang         = $rekapTotal["terbilang"];

              unset($rekapTotal["terbilang"]);    
              unset($rekapTotal["potonganpenjualan"]);    
              unset($rekapTotal["ongkoskirim"]);    
              unset($rekapTotal["dpp"]);    

              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabelmaster",$rekapTotal);

              $hasil    = array('Sukses'  => $Sukses,
                                'Pesan'     => $Pesan,
                                "data"      => array( "transaksi"     => "barangjasa",
                                                        "total"       => convMoneyCustom($total,0),
                                                        "dpp"         => convMoneyCustom($dpp,0),
                                                        "pajak"       => convMoneyCustom($pajak,0),
                                                        "grandtotal"  => convMoneyCustom($grandtotal,0),
                                                        "grandakhir"  => convMoneyCustom($grandakhir,0),
                                                        "terbilang"   => $terbilang
                                                    ),
                                "disablemaster" =>  []
                                );

            

        }
        $this->db->trans_commit();
        return $hasil;
    }
    function hapuspaket($tabeldetail,$tabelmaster,$syarathapus,$id,$temp_id,$controller){
        //cek syarat hapus dulu.
        $Sukses = "Y";
        $Pesan  = "";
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
            $this->db->where("idpaket",$id);
            $data["isdeleted"] = "1";
            $data["userd"] = $this->session->userdata("username");
            $data["iduserd"] = $this->session->userdata("iduser");
            $data["deleted"] = date("Y-m-d H:i:s");

            $this->db->update("$tabeldetail",$data);
            

            
             $rekapTotal = rekapTotalPenjualan($tabelmaster,$tabeldetail,$temp_id);
              
              $total             = $rekapTotal["total"];
              $dpp               = $rekapTotal["dpp"];
              $potonganpenjualan = $rekapTotal["potonganpenjualan"];
              $pajak             = $rekapTotal["pajak"];
              $grandtotal        = $rekapTotal["grandtotal"];
              $ongkoskirim       = $rekapTotal["ongkoskirim"];
              $grandakhir        = $rekapTotal["grandakhir"];
              $terbilang         = $rekapTotal["terbilang"];

              unset($rekapTotal["terbilang"]);    
              unset($rekapTotal["potonganpenjualan"]);    
              unset($rekapTotal["ongkoskirim"]);    
              unset($rekapTotal["dpp"]);    

              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabelmaster",$rekapTotal);

              $hasil    = array('Sukses'  => $Sukses,
                                'Pesan'     => $Pesan,
                                "data"      => array( "transaksi"     => "barangjasa",
                                                        "total"       => convMoneyCustom($total,0),
                                                        "dpp"         => convMoneyCustom($dpp,0),
                                                        "pajak"       => convMoneyCustom($pajak,0),
                                                        "grandtotal"  => convMoneyCustom($grandtotal,0),
                                                        "grandakhir"  => convMoneyCustom($grandakhir,0),
                                                        "terbilang"   => $terbilang
                                                    ),
                                "disablemaster" =>  []
                                );

            

        }
        $this->db->trans_commit();
        return $hasil;
    }
}