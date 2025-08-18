<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_pengembalianstok extends CI_Model{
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

        $ketentuaninput = getKetentuanInput();
        $ytgunakantutup = $ketentuaninput["ytgunakantutup"];
        $tahuntutup = $ketentuaninput["tahuntutup"];
        $bulantutup = $ketentuaninput["bulantutup"];

        if($ytgunakantutup=="Y"){
            $kondisi["YEAR(a.tglinvoice)"] = $tahuntutup;
            $kondisi["MONTH(a.tglinvoice)"] = $bulantutup;
        } 

        $this->db->select("a.*,b.bayar,g.nama");
        $this->db->from($this->tabel);
        $this->db->join("m_suplier g","a.idsuplier=g.id","left");
        $this->db->join("m_bayar b","a.idbayar=b.id","left");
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
        $this->db->select("a.*,concat(b.kode,' # ',b.nama) as namabarang,ifnull(e.harga,'0') as hargabeli,c.satuan,h.status");
        $this->db->from($this->tabelDet);
        $this->db->join("m_barang b","a.idbarang=b.id","left");
        $this->db->join("t_pembelianproduk h","a.temp_id=h.temp_id","left");
        $this->db->join("m_satuanbarang c","b.idsatuan=c.id","left");
        
        $this->db->join("(select a.*,concat(b.kode,' - ',b.nama) as namanya from
                          hargabelibarang a
                          left join m_suplier b on a.idsuplier=b.id
                          where a.ypakai='Y' ) 
                          e","e.idbarang=a.idbarang ","left");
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
        $total = floatval($qty) * floatval($harga);
        
        $data["total"] = $total;
        $data["harga"] = $harga;
        

       
        if($action=="add"){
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

             $idbarang = $this->input->post("idbarang");
             $kk = $this->db->query("select idsatuan from m_barang where id='$idbarang'")->row_array();
             $data["idsatuan"] = $kk["idsatuan"];
              if($action=="add"){
                $this->db->set('id', 'UUID()', FALSE);
                 $this->db->insert("$tabel",$data);
              }elseif($action=="edit"){
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }
              
              $c1 = $this->db->query("select ytpajak,ifnull(potonganpembelian,0) as pot from $tabelmaster where temp_id=$temp_id");
              $cp = $c1->num_rows();
              if($cp==0){
                  $ytpajak = "T";
                  $potongan = 0;
              }else{
                  $kj = $c1->row_array();
                  $ytpajak = $kj["ytpajak"];
                  $potongan = $kj["pot"];
              }

              //buat perulanangan perkalian lagi 
              $this->db->query("update $tabel set total = qty * harga where temp_id=$temp_id and isdeleted=0");

             
              $su      = $this->db->query("select ifnull(sum(total),0) as total from $tabel where temp_id=$temp_id and isdeleted=0");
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
              $new["potonganpembelian"] = $potongan;
              $grandtotal = $total - $potongan; 

              if($ytpajak=="Y"){
                $pajak = (10/100) * $grandtotal;
              }else{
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

              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabelmaster",$new);
              
              $Pesan = "Berhasil";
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

    //TODO simpan tabel master -> t_pembelian
    function savemaster($master,$items,$mode){
        $this->db->trans_begin();;
        $tabel       = $master['tabel'];
        $tabeldetail = $master["tabeldet"];
        $iddivisi    = $this->session->userdata("iddivisi");
        $idsales_asdivisi    = $this->input->post("idsales_asdivisi");
        $temp_id     = $this->input->post("temp_id");
        // TODO chek actionnya edit atau add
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

        if($ada==0){ // TODO jika belum ada datanya maka action add
            $action = "add";
            $id = "";
            $nobukti            = getNobuktiNew("BL",$this->session->userdata("iddivisi"));
            $status             = "O";
        }else{ // TODO jika ada datanya maka action edit
            $action = "edit";
            $kd = $cek->row_array();
            $id = $kd["id"];
            $nobukti = $this->input->post("nobukti");
            $status  = $this->input->post("status");
        }

        
        $data      = []; //TODO array data insert/update
        $fieldunik = []; //TODO array for cek unik data
        foreach ($items as $k) { //TODO menginisialisasi value per colom dan cek unik data dari ie_item yg ada di controller
            $field          = $k['nm'];
            $value          = $this->input->post("$field");
            $jenis          = $k['jns'];
            $data["$field"] = valtodb($jenis,$value);
            $unik           = $k['unik'];
            $label          = $k['label'];
            if($unik=="Y"){ // TODO jika unik 'Y' dan ada file unik maka dimasukan ke array $fieldunik
                $dt['kolom'] = $field;
                $dt['label'] = $label; //TODO fungsinya buat nanti show nama yang unik atau tidak boleh sama ketika diinput kembali
                $dt['value'] = $this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }

       
        if($action=="add"){
            //kodebukti = HS
            //idproyek = 
            //TODO setting kolom default
            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
            $data["num"]        = $k["maxnum"]; // TODO digunakan untuk mengurutkan data
            $data["iddivisi"]   = $iddivisi;
            $data["nobukti"]    = $nobukti;
            $data['isdeleted']        = 0;
            $data['useri']      = $this->session->userdata("username");
            $data['iduseri']    = $this->session->userdata("iduser");
            $data['created']    = date('Y-m-d H:i:s'); 
            $data["status"]     = "O";
            $data["temp_id"]    = $temp_id;
            $data["tglinvoice"] = date("Y-m-d");

            //grandtotal = 0 
            $grandtotal = 0;
            $potonganpembelian = valtodb("angka",$this->input->post("potonganpembelian"));
            $grandakhir = $grandtotal-$potonganpembelian;
            $data["grandakhir"] = $grandakhir;



        }elseif($action=="edit"){
            $data['usere']      = $this->session->userdata("username");
            $data['idusere']    = $this->session->userdata("iduser");
            $data['modified']   = date('Y-m-d H:i:s'); 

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

        //TODO cek apakah masih ada status returpembelian yang statusnya O

        $yy = $this->db->query("select * from t_returpembelian where status='O' and isdeleted=0")->num_rows();
        if($yy>0){
            $Sukses = "T";
            $Pesan  = "Masih ada Bukti Retur Pembelian Status O, Mohon Selesaikan dahulu";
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

        if($action=="edit"){
            //cek status 
            $st = $this->db->query("select status from $tabel where temp_id=$temp_id")->row_array();
            $statusinput = $st["status"];
            if($statusinput!="O"){
                $Sukses = "T";
                $Pesan  = "Pembelian Produk sudah diposting, Reload Halaman";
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
              
              $su  = $this->db->query("select ifnull(sum(total),0) as total from $tabeldetail where temp_id=$temp_id and isdeleted=0");
              $total = 0;
              if($su->num_rows()>0){
                  $suk   = $su->row_array();
                  $total = $suk["total"];
              }

              $potonganpembelian = valtodb("angka",$this->input->post("potonganpembelian"));
              $ytpajak           = (isset($_POST["ytpajak"])) ? "Y" : "T";

              
              $new["total"] = $total;
              $new["potonganpembelian"] = $potonganpembelian;
              $grandtotal = $total - $potonganpembelian;

              if($ytpajak=="Y"){
                $pajak = (10/100) * $grandtotal;
              }else{
                $pajak = 0;
              }

              $new["grandtotal"] = $grandtotal;
              $new["pajak"]      = $pajak;
              $grandakhir        = $grandtotal + $pajak;
              $new["grandakhir"] = $grandakhir; 
              $new["ytpajak"]    = $ytpajak;


              //bayar sudah bayar 
              $databukti1 = $this->db->query("select *,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan from $tabel where temp_id=$temp_id")->row_array();
             
              $idbayar = $databukti1["idbayar"];//$this->input->post("idbayar");
              $bayar   = cekBayar($idbayar);

              if($bayar=="TUNAI"){
                  $sdhbayar = $grandakhir;
                  $blmbayar = 0;
              }else{
                  $sdhbayar = 0;
                  $blmbayar = $grandakhir;
                  
              }
                  $new["sdhbayar"] = $sdhbayar;
                  $new["blmbayar"] = $blmbayar;
             
              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabel",$new);

              $ky = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 ");

              if($mode=="posting"){

                if($ky->num_rows()==0){
                    $Sukses = "T";
                    $Pesan = "Gagal Posting, Belum ada Detail";
                }else{


                    //cek dulu limit stok nominal 
                    $stokSaatIni = jmlNominalStokPerSPG($idsales_asdivisi);
                    $inputSaatIni = $grandakhir;
                    $totalNextStok = $stokSaatIni + $inputSaatIni;
                    $limitNominal = getKententuan("limitnominalstok");

                    if($totalNextStok>$limitNominal){
                        $Sukses = "T";
                        $limit = convMoneyCustom($limitNominal,0);
                        $stokSaatIni = convMoneyCustom($stokSaatIni,0);
                        $totalNextStok = convMoneyCustom($totalNextStok,0);
                        $Pesan  = "Gagal Posting, Limit Nominal Stok Per Sales $limit, Stok Saat Ini $stokSaatIni, Akan Input $stokSaatIni";
                    }else{

                        //cek hirarki
                        


                        $post = postingBeli($temp_id,"new");
                        $status = $post["Status"];
                        $Sukses = $post["Sukses"];
                        $Pesan  = $post["Pesan"];

                    }
                   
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
                                                "pajak"       => convMoney($pajak),
                                                "grandtotal"  => convMoney($grandtotal),
                                                "grandakhir"  => convMoney($grandakhir),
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

        $idbayar = $this->input->post("idbayar");// $databukti["idbayar"];//$CI->input->post("idbayar");
        $idakunbayar = $this->input->post("idakunbayar");// $databukti["idbayar"];//$CI->input->post("idbayar");
        
        $bayar   = cekBayar($idbayar);
        if($bayar=="TUNAI"){
             if($idakunbayar==""){
                 $Sukses = "T";
                 $Pesan  = "Pembayaran Tunai, Mohon Isikan Akun Bayar Tunainya";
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

           //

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

             $c1 = $this->db->query("select ytpajak,ifnull(potonganpembelian,0) as pot from $tabelmaster where temp_id=$temp_id");
             $cp = $c1->num_rows();
             if($cp==0){
                 $ytpajak = "T";
                 $potongan = 0;
             }else{
                 $kj = $c1->row_array();
                 $ytpajak = $kj["ytpajak"];
                 $potongan = $kj["pot"];
             }

            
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
             $new["potonganpembelian"] = $potongan;
             $grandtotal = $total - $potongan; 

             if($ytpajak=="Y"){
               $pajak = (10/100) * $grandtotal;
             }else{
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

             $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
             $this->db->update("$tabelmaster",$new);
             
             $Pesan = "Berhasil";

             $hasil    = array('Sukses'    => $Sukses,
             'Pesan'     => $Pesan,
             "data"      => array( "transaksi"   => "Pembelian",
                                   "total"       => convMoney($total),
                                   "pajak"       => convMoney($pajak),
                                   "grandtotal"  => convMoney($grandtotal),
                                   "grandakhir"  => convMoney($grandakhir),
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
}