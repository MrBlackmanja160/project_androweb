<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_buatsketsa extends CI_Model{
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
        $this->db->select("a.*");
        $this->db->from($this->tabel);
       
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
        $this->db->select("a.*,b.nama as komponen");
        $this->db->from($this->tabelDet);
        $this->db->join("m_komponendesain b","a.idkomponen=b.id","left");
          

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


    
        $tabel = ($this->input->post("tabelsimpan")!="") ? $this->input->post("tabelsimpan") : $master["tabeldet"];
        // $tabel        = $master['tabeldet'];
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
            
           
            $unik           = $k['unik'];
            $label          = $k['label'];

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


      
        if($Sukses=="Y"){
            foreach ($fieldunik as $e) { //inisialisasi data valid , 
                $kolom  = $e['kolom'];
                $label  = $e['label'];
                $value  = $e['value'];
   
                $kondisi = ($action=="add") ? "": " and id<>'$id'";
                $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and temp_id=$temp_id and isdeleted=0 $kondisi")->num_rows();
                $Sukses = ($ada>0) ? "T":"Y";
                $Pesan  = ($Sukses=="T") ? "$label : $value Sudah ada didalam Detail":"";
                if($Sukses=="T"){
                   break;
                }
              }
        }

        if(($this->input->post("tabelsimpan")!="")){
            $data["idparent"] = $this->input->post("idparent");
            $sub = $this->input->post("sub");
           
            $data["levelsub"] = $sub;

        }

      
        if($action=="edit"){
            $newkon = "and id<>$id";
        }else{
            $newkon = "";
        }
        $nourut = $this->input->post("nourut");
        if($nourut!=''){
            // echo "masuk sini";
            $dd = $this->db->query("select * from t_buatsketsadet where isdeleted=0 and nourut>=$nourut $newkon and temp_id=$temp_id order by nourut asc")->result_array();
        
            $newnourut = $nourut;

            foreach($dd as $ddk){
                $idx = $ddk["id"];
            
                $newnourut++;
                $this->db->query("update t_buatsketsadet set nourut=$newnourut where id=$idx");
                // echo $thjjlihbhxl;finis->db->last_query();
            }

        }else{
            // echo "yang disitu";
            $cek21= $this->db->query("select ifnull(max(nourut),0)+1 as nourut from t_buatsketsadet where isdeleted=0 and temp_id=$temp_id")->row_array();
            // echo $this->db->last_query();
            $data["nourut"] = $cek21["nourut"];
        }
        

        

        

           if($Sukses=="Y"){
             //eksekusi
              if($action=="add"){
                //  $this->db->set('id', 'UUID()', FALSE);
                 $this->db->insert("$tabel",$data);
              }elseif($action=="edit"){
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }
              
             
             
            //  echo $this->db->last_query();
           
              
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

    function savedetailsub($master,$items){
        $this->db->trans_begin();;
        $Sukses  = "Y";
        $Pesan   = "";


    
        $tabel = ($this->input->post("tabelsimpan")!="") ? $this->input->post("tabelsimpan") : $master["tabeldet"];
        // $tabel        = $master['tabeldet'];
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
            
           
            $unik           = $k['unik'];
            $label          = $k['label'];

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


      
        if($Sukses=="Y"){
            foreach ($fieldunik as $e) { //inisialisasi data valid , 
                $kolom  = $e['kolom'];
                $label  = $e['label'];
                $value  = $e['value'];
   
                $kondisi = ($action=="add") ? "": " and id<>'$id'";
                $ada    = $this->db->query("select id,nm,$kolom from $tabel where $kolom='$value' and temp_id=$temp_id and isdeleted=0 $kondisi");
                
                $Sukses = ($ada->num_rows()>0) ? "T":"Y";
                $info = "";
                if($Sukses=="T" && $kolom=="nm"){
                    
                 
                    $duplikat = $this->db->query("select a.* from t_buatsketsadetrow a left join t_buatsketsadet b on a.idparent=b.id where 
                                                        a.temp_id=$temp_id AND a.jns<>'justlabel' 
                                                        AND a.jns<>'plaintext' and a.isdeleted=0 and a.nm='$value' and b.jenisbaris<>'Tabel'")->result_array();
                                                        // echo $this->db->last_query();
                                        foreach($duplikat as $dlt){
                                                $label = $dlt["label"];
                                                $nmnya = $dlt["nm"];
                                                $nourutkolom = $dlt["nourut"];
                                                $idparentnya = $dlt["idparent"];
                                                $cp = $this->db->query("select nourut from t_buatsketsadet where id='$idparentnya'")->row_array();
                                                $nourutnya = $cp["nourut"];
                                                $info .= "Label $label, 
                                                          Nama Kolom $nmnya 
                                                          Baris $nourutnya, Kolom $nourutkolom
                                                            ";

                                        }  

                }
                  


                $Pesan  = ($Sukses=="T") ? $info :"";
                if($Sukses=="T"){
                   break;
                }
              }
        }


            $data["idparent"] = $this->input->post("idparent");
            $data["levelsub"] = $this->input->post("sub");

            $nourut = $this->input->post("nourut");
          
            $idparent = $this->input->post("idparent");

            ///
            if($nourut!=''){
                if($action=="edit"){
                    $newkon = "and id<>$id";
                }else{
                    $newkon = "";
                }
                $dd = $this->db->query("select * from t_buatsketsadetrow where idparent=$idparent and isdeleted=0 and nourut>=$nourut $newkon order by nourut asc")->result_array();
                
                $newnourut = $nourut;
    
                foreach($dd as $ddk){
                    $idx = $ddk["id"];
                   
                    $newnourut++;
                    $this->db->query("update t_buatsketsadetrow set nourut=$newnourut where id=$idx");
                    // echo $thjjlihbhxl;finis->db->last_query();
                }
    
            }else{
                $cek21= $this->db->query("select ifnull(max(nourut),0)+1 as nourut from t_buatsketsadetrow where isdeleted=0 and idparent=$idparent")->row_array();
                $data["nourut"] = $cek21["nourut"];
            }

            // $nosoal = $this->input->post("nosoal");
            // $idparent = $this->input->post("idparent");

            // ///
            // if($nosoal!=''){
            //     if($action=="edit"){
            //         $newkon = "and id<>$id";
            //     }else{
            //         $newkon = "";
            //     }
            //     $dd = $this->db->query("select * from t_buatsketsadetrow where idparent=$idparent and isdeleted=0 and nosoal>=$nosoal and nosoal IS NOT NULL and nosoal <> 0 $newkon order by nosoal asc")->result_array();
                
            //     $newnosoal = $nosoal;
    
            //     foreach($dd as $ddk){
            //         $idx = $ddk["id"];
                   
            //         $newnosoal++;
            //         $this->db->query("update t_buatsketsadetrow set nosoal=$newnosoal where id=$idx");
            //         // echo $thjjlihbhxl;finis->db->last_query();
            //     }
    
            // }

            if($Sukses=="Y"){
                //cek selcustomquery tidak?? 
                $customquery = $this->input->post("customquery");
                $aliastabel = $this->input->post("aliastabel");
                if($customquery==""){
    
                }else{
                    if($aliastabel==""){
                        $Sukses = "T";
                        $Pesan  = "Karena ada Custom Query, Kolom Alias Tidak boleh Kosong";
                    }else{
                        //cek sdh dipakai belum aliasnya dan tidak boleh a 
                        if($aliastabel=="a"){
                            $Sukses = "T";
                            $Pesan  = "Alias Tabel tidak boleh a";
                        }else{
                            $kondisi = "";
                            if($action=="edit"){
                                $kondisi = "and id<>$id";
                            }
                            $ceky = $this->db->query("select * from t_buatsketsadetrow where isdeleted=0 and temp_id=$temp_id and aliastabel='$aliastabel' $kondisi")->num_rows();
                            if($ceky>0){
                                $Sukses = "T";
                                $Pesan  = "Alias $aliastabel sudah digunakan ";
                            }
                        }
                    }
                }
                
            }


            $temp_tabel = "temp_buatsketsadetrow";

           if($Sukses=="Y"){
             //eksekusi
              if($action=="add"){
                //  $this->db->set('id', 'UUID()', FALSE);
                 $this->db->insert("$tabel",$data);
                 
              }elseif($action=="edit"){
                 //cek idinput sdh ada belum, jika belum -> add , jika tidak ada update 
                 $dtlama = $this->db->query("select * from $tabel where id=$id")->row_array();
                 unset($dtlama["id"]);
                 $dtlama["idinput"] = $id;
                 $kk = $this->db->query("select id from $temp_tabel where idinput=$id");
                 if($kk->num_rows()==0){
                     $this->db->insert("$temp_tabel",$dtlama);
                 }else{
                     $kky = $kk->row_array();
                     $idtemp = $kky["id"];
                     $this->db->where("id",$idtemp);
                     $this->db->update("$temp_tabel",$dtlama);
                 }

                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }
            //  echo $this->db->last_query();
              $Pesan = "Berhasil";
           }

           //update urut 
           

         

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

        $datasebelumnya = [];

        $alldata = $this->db->query("select * from $tabel where temp_id=$temp_id")->row_array();

        if($ada==0){
            $action = "add";
            $id = "";
            $nobukti            = getNobuktiNew("YE",$iddivisi);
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
            
            //kodebukti = HS
            //idproyek = 
            // $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
            // $data["num"]        = $k["maxnum"]; 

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
                $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and isdeleted=0 $kondisi")->num_rows();
   
                $Sukses = ($ada>0) ? "T":"Y";
                $Pesan  = ($Sukses=="T") ? "$label : $value Sudah digunakan":"";
                if($Sukses=="T"){
                   break;
                }
              }
        }

        $temp_tabel = "temp_buatformdetrow";

           if($Sukses=="Y"){
             //eksekusi
              if($action=="add"){
                $this->db->set('id', 'UUID()', FALSE);
                 $this->db->insert("$tabel",$data);
              }elseif($action=="edit"){
                 //simpan data sebelumnya ->fungsinya untuk pengecekan 
                 unset($data["tglinvoice"]);
                 $this->db->where("id",$id);
                 $this->db->update("$tabel",$data);
              }
              
           }
           $Pesan = "Berhasil";

           //eksekusi tabel2nya gess 
           $nmduplicate = "";
          

        if($Sukses=="Y"){
            $this->db->trans_commit();
        }else{
            $this->db->trans_rollback();
        }
        
       // $terbilang = terbilang($totaldebet);
      
        $terbilang = "Rp ".number_format($grandakhir,2,",",".")." == ".terbilang($grandakhir)." ==";

        $hasil    = array('Sukses'    => $Sukses,
                          'Pesan'     => $Pesan,
                          "Nobukti"   => $nobukti,
                          "Status"    => $status,
                          "Mode"      => $mode,
                          "data"      => array( "transaksi"   => "www",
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

            $this->db->where("idparent",$id);
            $this->db->update("t_buatsketsadetrow",$data);

            // echo $this->db->last_query();
            

             $total = 0;
             $pajak = 0;
             $grandtotal = 0;

            
              
              $hasil    = array('Sukses'    => "Y",
                                'Pesan'     => "Berhasil",
                                "disablemaster" =>  ["transaksi"=>$controller,
                                               "content" => [["id"=>"idpelanggan","enable"=>""]]
                                                  ],
                                "data"      => array( "transaksi"   => "storepesanbaru",
                                                        "total"       => convMoney($total),
                                                        "pajak"       => convMoney($pajak),
                                                        "grandtotal"  => convMoney($grandtotal),
                                                        "grandakhir"  => "",
                                                        "terbilang"   => ""
                                            )
            );

        }
        $this->db->trans_commit();
        return $hasil;
    }

    function copygroup($tabeldetail,$tabelmaster,$syarathapus,$id,$temp_id,$controller){
        //cek syarat hapus dulu.
        $Sukses = "Y";
        $this->db->trans_begin();;

        //cek data 
        $datasource = $this->db->query("select * from t_buatsketsadet where id=$id")->row_array();
        $murut = $this->db->query("select max(nourut)+1 as nexturut from t_buatsketsadet where isdeleted=0")->row_array();
        $nexturut = $murut["nexturut"];

        $datasource["nourut"]=$nexturut;
        $idparentbefore = $datasource["id"];
        // print_r($datasource);
        
        unset($datasource["id"]);
        $this->db->insert("t_buatsketsadet",$datasource);
       
        $idp = $this->db->query("select max(id) as idparent from t_buatsketsadet")->row_array();
        $idparent = $idp["idparent"];

        $detcol = $this->db->query("select * from t_buatsketsadetrow where idparent=$idparentbefore and isdeleted=0")->result_array();
        foreach($detcol as $dc){
            $dc["idparent"] = $idparent;
            unset($dc["id"]);
            $this->db->insert("t_buatsketsadetrow",$dc);
        }

      

        $hasil    = array('Sukses'    => "Y",
                                'Pesan'     => "Berhasil",
                                "disablemaster" =>  ["transaksi"=>$controller,
                                               "content" => [["id"=>"idpelanggan","enable"=>""]]
                                                  ],
                                "data"      => array( "transaksi"   => "storepesanbaru",
                                                        "total"       => "",
                                                        "pajak"       => "",
                                                        "grandtotal"  => "",
                                                        "grandakhir"  => "",
                                                        "terbilang"   => ""
                                            )
            );
        $this->db->trans_commit();
        return $hasil;
    }

    function copygroupsub($tabeldetail,$tabelmaster,$syarathapus,$id,$temp_id,$controller){
        //cek syarat hapus dulu.
        $Sukses = "Y";
        $this->db->trans_begin();;

        //cek data 
        $datasource = $this->db->query("select * from t_buatsketsadetrow where id=$id")->row_array();
        $cekk = $this->db->query("SELECT MAX(nourut) as maxurut FROM t_buatsketsadet WHERE isdeleted=0")->row_array();
        $maxno = $cekk["maxurut"];
        $cekx = $this->db->query("select id from t_buatsketsadet where nourut=$maxno and isdeleted=0")->row_array();
        $idparent = $cekx["id"];

        $datasource["idparent"] = $idparent;
        unset($datasource["id"]);

        $this->db->insert("t_buatsketsadetrow",$datasource);

        $hasil    = array('Sukses'    => "Y",
                                'Pesan'     => "Berhasil",
                                "disablemaster" =>  ["transaksi"=>$controller,
                                               "content" => [["id"=>"idpelanggan","enable"=>""]]
                                                  ],
                                "data"      => array( "transaksi"   => "storepesanbaru",
                                                        "total"       => "",
                                                        "pajak"       => "",
                                                        "grandtotal"  => "",
                                                        "grandakhir"  => "",
                                                        "terbilang"   => ""
                                            )
            );
        $this->db->trans_commit();
        return $hasil;
    }
}