<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_buatform extends CI_Model{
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
        $kondisi = ["a.isdeleted"=>0];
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
        $this->db->select("a.*");
        $this->db->from($this->tabelDet);
          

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
            $dd = $this->db->query("select * from t_buatformdet where isdeleted=0 and nourut>=$nourut $newkon and temp_id=$temp_id order by nourut asc")->result_array();
        
            $newnourut = $nourut;

            foreach($dd as $ddk){
                $idx = $ddk["id"];
            
                $newnourut++;
                $this->db->query("update t_buatformdet set nourut=$newnourut where id=$idx");
                // echo $thjjlihbhxl;finis->db->last_query();
            }

        }else{
            // echo "yang disitu";
            $cek21= $this->db->query("select ifnull(max(nourut),0)+1 as nourut from t_buatformdet where isdeleted=0 and temp_id=$temp_id")->row_array();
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
            }elseif($jenis=="checkboxgroup"){

                if(isset($_POST["$field"])){
                    $value = implode(",",$value);
                }else{
                    $value = "";
                }

                $data["$field"] = $value;         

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
            // echo " A - ";
            foreach ($fieldunik as $e) { //inisialisasi data valid , 
                $kolom  = $e['kolom'];
                $label  = $e['label'];
                $value  = $e['value'];
   
                $kondisi = ($action=="add") ? "": " and id<>'$id'";
                $ada    = $this->db->query("select id,nm,$kolom from $tabel where $kolom='$value' and temp_id=$temp_id and isdeleted=0 $kondisi");
                
                $Sukses = ($ada->num_rows()>0) ? "T":"Y";
                $Pesan  = "Kolom $kolom , value $value sdh digunakan";
                if($Sukses=="T" && $kolom=="nm"){
                    
                 
                    $duplikat = $this->db->query("select a.* from t_buatformdetrow a left join t_buatformdet b on a.idparent=b.id where 
                                                        a.temp_id=$temp_id AND a.jns<>'justlabel' 
                                                        AND a.jns<>'plaintext' and a.isdeleted=0 and a.nm='$value' and b.jenisbaris<>'Tabel'")->result_array();
                                                        // echo $this->db->last_query();
                                        foreach($duplikat as $dlt){
                                                $label = $dlt["label"];
                                                $nmnya = $dlt["nm"];
                                                $nourutkolom = $dlt["nourut"];
                                                $idparentnya = $dlt["idparent"];
                                                $cp = $this->db->query("select nourut from t_buatformdet where id='$idparentnya'")->row_array();
                                                $nourutnya = $cp["nourut"];
                                                $Pesan  = "Label $label, 
                                                          Nama Kolom $nmnya 
                                                          Baris $nourutnya, Kolom $nourutkolom
                                                            ";

                                        }  

                }
                  


                // $Pesan  = ($Sukses=="T") ? $info :"";
                if($Sukses=="T"){
                    // echo " A2 - ";
                   break;
                }
              }
        }


            $data["idparent"] = $this->input->post("idparent");
            $data["levelsub"] = $this->input->post("sub");

            $nourut = $this->input->post("nourut");
          
            $idparent = $this->input->post("idparent");

            ///
            if($Sukses=="Y"){
                if($nourut!=''){
                    // echo " B - ";
                    if($action=="edit"){
                        $newkon = "and id<>$id";
                    }else{
                        $newkon = "";
                    }
                    $dd = $this->db->query("select * from t_buatformdetrow where idparent=$idparent and isdeleted=0 and nourut>=$nourut $newkon order by nourut asc")->result_array();
                    
                    $newnourut = $nourut;
        
                    // if($)
                    foreach($dd as $ddk){
                        $idx = $ddk["id"];
                       
                        $newnourut++;
                        $this->db->query("update t_buatformdetrow set nourut=$newnourut where id=$idx");
                        // echo $thjjlihbhxl;finis->db->last_query();
                    }
        
                }else{
                    $cek21= $this->db->query("select ifnull(max(nourut),0)+1 as nourut from t_buatformdetrow where isdeleted=0 and idparent=$idparent")->row_array();
                    $data["nourut"] = $cek21["nourut"];
                }

            }
            

           
            if($Sukses=="Y"){
                //cek selcustomquery tidak?? 
                // echo " D - ";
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
                            $ceky = $this->db->query("select * from t_buatformdetrow where isdeleted=0 and temp_id=$temp_id and aliastabel='$aliastabel' $kondisi")->num_rows();
                            if($ceky>0){
                                $Sukses = "T";
                                $Pesan  = "Alias $aliastabel sudah digunakan ";
                            }
                        }
                    }
                }
                
            }


            $temp_tabel = "temp_buatformdetrow";

           if($Sukses=="Y"){
             //eksekusi
            //  echo " E - ";
              if($action=="add"){
                //  $this->db->set('id', 'UUID()', FALSE);
                 $this->db->insert("$tabel",$data);
                 
              }elseif($action=="edit"){
                // echo " F - ";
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

    function savedetailsubcroppie($master,$items){
        $this->db->trans_begin();;
        $Sukses  = "Y";
        $Pesan   = "";
    
        $tabel = ($this->input->post("tabelsimpan")!="") ? $this->input->post("tabelsimpan") : $master["tabeldet"];
        $tabelmaster  = $master['tabel'];
        $iddivisi  = $this->session->userdata("iddivisi");
        $action    = $this->input->post("action");

        $temp_id   = $this->input->post("temp_id");
        $id_name   = $master["id_name"];
        $id        = $this->input->post("$id_name");

        $x = $this->db->query("select idparent from $tabel where id=$id")->row_array();
        $idparent = $x["idparent"];
       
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
                    
                 
                    $duplikat = $this->db->query("select a.* from t_buatformdetrow a left join t_buatformdet b on a.idparent=b.id where 
                                                        a.temp_id=$temp_id AND a.jns<>'justlabel' 
                                                        AND a.jns<>'plaintext' and a.isdeleted=0 and a.nm='$value' and b.jenisbaris<>'Tabel'")->result_array();
                                                        // echo $this->db->last_query();
                                        foreach($duplikat as $dlt){
                                                $label = $dlt["label"];
                                                $nmnya = $dlt["nm"];
                                                $nourutkolom = $dlt["nourut"];
                                                $idparentnya = $dlt["idparent"];
                                                $cp = $this->db->query("select nourut from t_buatformdet where id='$idparentnya'")->row_array();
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


            $data["idparent"] = $idparent;
            $data["levelsub"] = $this->input->post("sub");

            $nourut = $this->input->post("nourut");
          
            // $idparent = $this->input->post("idparent");

            ///
            if($nourut!=''){
                if($action=="edit"){
                    $newkon = "and id<>$id";
                }else{
                    $newkon = "";
                }
                $dd = $this->db->query("select * from t_buatformdetrow where idparent=$idparent and isdeleted=0 and nourut>=$nourut $newkon order by nourut asc")->result_array();
                
                $newnourut = $nourut;
    
                foreach($dd as $ddk){
                    $idx = $ddk["id"];
                   
                    $newnourut++;
                    $this->db->query("update t_buatformdetrow set nourut=$newnourut where id=$idx");
                    // echo $thjjlihbhxl;finis->db->last_query();
                }
    
            }else{
                $cek21= $this->db->query("select ifnull(max(nourut),0)+1 as nourut from t_buatformdetrow where isdeleted=0 and idparent=$idparent")->row_array();
                $data["nourut"] = $cek21["nourut"];
            }

           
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
                            $ceky = $this->db->query("select * from t_buatformdetrow where isdeleted=0 and temp_id=$temp_id and aliastabel='$aliastabel' $kondisi")->num_rows();
                            if($ceky>0){
                                $Sukses = "T";
                                $Pesan  = "Alias $aliastabel sudah digunakan ";
                            }
                        }
                    }
                }
                
            }


            $temp_tabel = "temp_buatformdetrow";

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
    function savedetaillinkform($master,$items){
        $this->db->trans_begin();;
        $Sukses  = "Y";
        $Pesan   = "";
    
        $tabel = ($this->input->post("tabelsimpan")!="") ? $this->input->post("tabelsimpan") : $master["tabeldet"];
        $tabelmaster  = $master['tabel'];
        $iddivisi  = $this->session->userdata("iddivisi");
        $action    = $this->input->post("action");

        $temp_id   = $this->input->post("temp_id");
        $id_name   = $master["id_name"];
        $id        = $this->input->post("$id_name");

        $x = $this->db->query("select idparent from $tabel where id=$id")->row_array();
        $idparent = $x["idparent"];
       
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
                    
                 
                    $duplikat = $this->db->query("select a.* from t_buatformdetrow a left join t_buatformdet b on a.idparent=b.id where 
                                                        a.temp_id=$temp_id AND a.jns<>'justlabel' 
                                                        AND a.jns<>'plaintext' and a.isdeleted=0 and a.nm='$value' and b.jenisbaris<>'Tabel'")->result_array();
                                                        // echo $this->db->last_query();
                                        foreach($duplikat as $dlt){
                                                $label = $dlt["label"];
                                                $nmnya = $dlt["nm"];
                                                $nourutkolom = $dlt["nourut"];
                                                $idparentnya = $dlt["idparent"];
                                                $cp = $this->db->query("select nourut from t_buatformdet where id='$idparentnya'")->row_array();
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


            $data["idparent"] = $idparent;
            $data["levelsub"] = $this->input->post("sub");

           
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
                            $ceky = $this->db->query("select * from t_buatformdetrow where isdeleted=0 and temp_id=$temp_id and aliastabel='$aliastabel' $kondisi")->num_rows();
                            if($ceky>0){
                                $Sukses = "T";
                                $Pesan  = "Alias $aliastabel sudah digunakan ";
                            }
                        }
                    }
                }
                
            }


            $temp_tabel = "temp_buatformdetrow";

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

                //  print_r($data);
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

            if($jenis=="checkbox"){
                $data["$field"] = isset($_POST["$field"]) ? "Y" : "T";
            }else{
                $data["$field"] = valtodb($jenis,$value);
            }

            // $data["$field"] = valtodb($jenis,$value);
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

        // print_r($data);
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
            if($action=="edit"){
                /*
                hapus data detail yang 

                */

                $databukti = $this->db->query("select * from t_buatform where temp_id=$temp_id")->row_array();
                // echo $this->db->last_query();
                $idusechar = $databukti["idusechar"];

                $dxy = $this->db->query("select * from t_buatformdet where isdeleted=1 and temp_id=$temp_id")->result_array();
                foreach($dxy as $dy){ //untuk updating detailrow yang parentnya sdh dihapus!
                    $idparentxx = $dy["id"];
                    $this->db->query("update t_buatformdetrow set isdeleted=1 where idparent=$idparentxx");
                }

                $namatabel = $this->input->post("namatabel");
                $cr1 = $this->db->query("SHOW TABLES LIKE '$namatabel';")->num_rows();
                // echo $this->db->last_query();
                $querycreate = "";
                if($cr1==0){

                    if($idusechar=="Y"){
                        $kolomid = "id char(36) primary key,";
                    }else{
                        $kolomid = "id int auto_increment primary key,";
                    }
                    // echo "masuk sini";
                     $querycreate .= "create table $namatabel(";
                     $querycreate .= "$kolomid
                                      created datetime,
                                      temp_id int,
                                      num int,
                                      status char(1),
                                      modified datetime,
                                      deleted datetime,
                                      isdeleted int,
                                      iduseri char(36),
                                      idusere char(36),
                                      iduserd char(36),
                                      useri varchar(20),
                                      usere varchar(20),
                                      userd varchar(20),";

                    // echo $querycreate;
                     $tabelrow = $this->db->query("select * from t_buatformdet where temp_id=$temp_id and isdeleted=0 and jenisbaris<>'Tabel' order by nourut asc")->result_array();
                   
                     
                     foreach($tabelrow as $tr){
                         $idparent = $tr["id"];
                         $tabelcolom = $this->db->query("select * from t_buatformdetrow where idparent=$idparent and temp_id=$temp_id 
                                                         AND jns<>'justlabel' AND jns<>'plaintext' and isdeleted=0")->result_array();
                        
                         if($Sukses=="T"){
                            break;
                         }
                         foreach($tabelcolom as $tc){
                             $nm  = $tc["nm"];
                             $typedata = $tc["typedata"];
                             $length = $tc["length"];
                             $idcol = $tc["id"];

                             //cek duplicate 
                             if($nm=="status" || $nm=="temp_id"){
                                continue;
                            }
                             
                                if($typedata=="varchar" || $typedata=="decimal" || $typedata=="char" || $typedata=="int"){
                                    $querycreate .= $nm." ".$typedata."(".$length."),";
                                }else{
                                    $querycreate .= "$nm $typedata ,";
                                }

                            
    
                            

                             $this->db->query("update t_buatformdetrow a join t_buatformdet b on a.temp_id=b.temp_id  set a.kolomsudahdibuat='Y' where a.id='$idcol'");

                             $cq = "select a.* from t_buatformdetrow a left join t_buatformdet b on a.idparent=b.id where 
                                    a.temp_id=$temp_id AND a.jns<>'justlabel' and b.isdeleted=0
                                    AND a.jns<>'plaintext' and a.isdeleted=0 and a.nm='$nm' and b.jenisbaris<>'Tabel'";

                             $dupl = $this->db->query($cq)->num_rows();
                             if($dupl>1){
                                 $Sukses = "T";
                                 $nmduplicate = $nm;
                                 $Pesan = "$nmduplicate -> Duplicat";
                             break;
                             }         

    
                         } //selesai tabelkolom
                     } //selesai tabelrow
                     
                     $querycreate .= ");";
                     $buat = str_replace(",)",")",$querycreate);
                     $this->db->query($buat);
                     //update sdhdibuatkolom = 'Y'
                     //$this->db->query("select * from t_buatformdetrow where temp_id=$temp_id AND jns<>'justlabel' AND jns<>'plaintext' and isdeleted=0")->result_array()
                    


                }else{
                //    echo "siji";
                    $Pesan = "Tabel Sudah Ada";
                    //jika tabel sudah ada
                    // urutin satu per satu by id
                    // apakah ada perubahan dari kolom sebelumnya? compare by id di t_buatformdetrow VS temp_buatformdetrow 
                    $new = "select a.* from t_buatformdetrow a left join  where a.temp_id=$temp_id 
                            AND a.jns<>'justlabel' 
                            AND a.jns<>'plaintext' and a.isdeleted=0";
                    $new = "select a.* from t_buatformdetrow a left join t_buatformdet b on a.idparent=b.id where 
                            a.temp_id=$temp_id AND a.jns<>'justlabel' 
                            AND a.jns<>'plaintext' and a.isdeleted=0 and b.jenisbaris<>'Tabel' and a.temp_id=$temp_id";

                    // $duplikat = $this->db->query("select a.* from t_buatformdetrow a left join t_buatformdet b on a.idparent=b.id where 
                    //         a.temp_id=$temp_id AND a.jns<>'justlabel' 
                    //         AND a.jns<>'plaintext' and a.isdeleted=0 and a.nm='$value' and b.jenisbaris<>'Tabel'")->result_array();

                            //onysn

                    $dtnew = $this->db->query($new)->result_array();
                    foreach($dtnew as $dtc){
                        $idkolom  = $dtc["id"];
                        $nm       = $dtc["nm"];
                        $typedata = $dtc["typedata"];
                        $length   = $dtc["length"];
                        

                        if($typedata=="varchar" || $typedata=="decimal" || $typedata=="char" || $typedata=="int"){
                            $tochange = $nm." ".$typedata."(".$length.")";
                        }else{
                            $tochange = "$nm $typedata ";
                        }
                        $kolomsudahdibuat = $dtc["kolomsudahdibuat"];

                        if($kolomsudahdibuat=="Y"){
                            $Pesan .= "kolom sdh dibuat ";
                            $x = $this->db->query("select * from $temp_tabel where idinput=$idkolom");
                            $beda = false;
                            if($x->num_rows()>0){
                            
                                $dtc2 = $x->row_array();
                                $nm2 = $dtc2["nm"];
                                $typedata2 = $dtc2["typedata"];
                                $length2 = $dtc2["length"];

                                if($nm!=$nm2){$beda = true;}
                                if($typedata!=$typedata2){$beda = true;}
                                if($length!=$length2){$beda = true;}

                                if($beda){

                                    if($nm2=="status"){
                                        continue;
                                    }
                                    $Pesan = "Ada Beda dikolom $nm2";
                                    $qq = "alter table $namatabel change $nm2 $tochange ";
                                    // echo $qq;
                                
                                    $this->db->query($qq);
                                    $up = $dtc;
                                    unset($up["id"]);
                                    $up["idinput"] = $idkolom;
                                    $this->db->where("idinput",$idkolom);
                                    $this->db->update("$temp_tabel",$up);
                                    //update di edit
                                }
                            }
                        }else{

                            if($nm=="status" || $nm=="temp_id"){
                                continue;
                            }

                            $qq = "alter table $namatabel add $tochange ";
                            //update sudah dibuat
                            $this->db->query($qq);
                            $this->db->query("update t_buatformdetrow set kolomsudahdibuat='Y' where id=$idkolom");

                        }

                        // echo $this->db->last_query();
                    }
                }
               }
           }

           if($Sukses=="Y"){ //buat detail tabel inputan gess ..heeem
           
                $tabeldetailrow = $this->db->query("select * from t_buatformdet where temp_id=$temp_id and isdeleted=0 and jenisbaris='Tabel' order by created asc")->result_array();
                foreach($tabeldetailrow as $tdr){

                    $namatabeldet = $tdr["namatabeldet"];
                    $idparent = $tdr["id"];
                    $cr1 = $this->db->query("SHOW TABLES LIKE '$namatabeldet';")->num_rows();
                    $querycreate2 = "";
                    if($cr1==0){
                        $querycreate2 .= "Create table $namatabeldet(";
                        $querycreate2 .= "id int auto_increment primary key,
                                         created datetime,
                                         modified datetime,
                                         deleted datetime,
                                         isdeleted int,
                                         num int,
                                         status char(1),
                                         iduseri char(36),
                                         idusere char(36),
                                         iduserd char(36),
                                         useri varchar(20),
                                         usere varchar(20),
                                         userd varchar(20),
                                         temp_id int,";
                      
                        
                            $idparent = $tdr["id"];
                            $tabelcolom = $this->db->query("select a.* from t_buatformdetrow a left join t_buatformdet b 
                                                            on a.idparent=b.id where 
                                                            a.idparent=$idparent and a.temp_id=$temp_id AND a.jns<>'justlabel' AND a.jns<>'plaintext' 
                                                            and a.isdeleted=0 and b.isdeleted=0")->result_array();
                           
                            if($Sukses=="T"){
                               break;
                            }

                            foreach($tabelcolom as $tc){
                                $nm  = $tc["nm"];
                                $typedata = $tc["typedata"];
                                $length = $tc["length"];
                                $idcol = $tc["id"];
   
                                //cek duplicate 
                                if($nm=="status" || $nm=="temp_id"){
                                    continue;
                                }
       
                                if($typedata=="varchar" || $typedata=="decimal" || $typedata=="char" || $typedata=="int"){
                                    $querycreate2 .= $nm." ".$typedata."(".$length."),";
                                }else{
                                    $querycreate2 .= "$nm $typedata ,";
                                }

                                $this->db->query("update t_buatformdetrow set kolomsudahdibuat='Y' where id=$idcol");
   
                                $cq = "select a.* from t_buatformdetrow a left join t_buatformdet b on a.idparent=b.id where 
                                       a.temp_id=$temp_id AND a.jns<>'justlabel' and b.isdeleted=0
                                       AND a.jns<>'plaintext' and a.isdeleted=0 and a.nm='$nm' and b.jenisbaris='Tabel'";

                                $dupl = $this->db->query($cq)->num_rows();
                                if($dupl>1){
                                    $Sukses = "T";
                                    $nmduplicate = $nm;
                                break;
                                }                        
       
                            } //selesai tabelkolom
                        
                        $querycreate2 .= ");";
                        $buat = str_replace(",)",")",$querycreate2);
                        $this->db->query($buat);
                        //update sdhdibuatkolom = 'Y'
                        //$this->db->query("select * from t_buatformdetrow where temp_id=$temp_id AND jns<>'justlabel' AND jns<>'plaintext' and isdeleted=0")->result_array()
                   }else{
                      
                    $Pesan = "Tabel Sudah Ada";
                    //jika tabel sudah ada
                    // urutin satu per satu by id
                    // apakah ada perubahan dari kolom sebelumnya? compare by id di t_buatformdetrow VS temp_buatformdetrow 
                    $new = "select * from t_buatformdetrow where temp_id=$temp_id 
                            AND jns<>'justlabel' 
                            AND jns<>'plaintext' and isdeleted=0 and idparent=$idparent";

                    $dtnew = $this->db->query($new)->result_array();
                    foreach($dtnew as $dtc){
                        $idkolom  = $dtc["id"];
                        $nm       = $dtc["nm"];
                        $typedata = $dtc["typedata"];
                        $length   = $dtc["length"];
                        

                        if($typedata=="varchar" || $typedata=="decimal" || $typedata=="char" || $typedata=="int"){
                            $tochange = $nm." ".$typedata."(".$length.")";
                        }else{
                            $tochange = "$nm $typedata ";
                        }

                        $kolomsudahdibuat = $dtc["kolomsudahdibuat"];

                        if($kolomsudahdibuat=="Y"){
                            $x = $this->db->query("select * from $temp_tabel where idinput=$idkolom");
                            $beda = false;
                            if($x->num_rows()>0){
                            
                                $dtc2 = $x->row_array();
                                $nm2 = $dtc2["nm"];
                                $typedata2 = $dtc2["typedata"];
                                $length2 = $dtc2["length"];

                                if($nm!=$nm2){$beda = true;}
                                if($typedata!=$typedata2){$beda = true;}
                                if($length!=$length2){$beda = true;}

                                if($beda){

                                    if($nm=="status" || $nm=="temp_id"){
                                        continue;
                                    }

                                    $Pesan = "Ada Beda dikolom $nm2";
                                    $qq = "alter table $namatabeldet change $nm2 $tochange ";
                                
                                    $this->db->query($qq);
                                    $up = $dtc;
                                    unset($up["id"]);
                                    $up["idinput"] = $idkolom;
                                    $this->db->where("idinput",$idkolom);
                                    $this->db->update("$temp_tabel",$up);

                                    //update di edit

                                }
                            }
                            
                        }else{
                            $qq = "alter table $namatabeldet add $tochange ";
                            //update sudah dibuat
                            $this->db->query($qq);
                            $this->db->query("update t_buatformdetrow set kolomsudahdibuat='Y' where id=$idkolom");

                        }
                    }
                }

                    
                }
            }

           if($Sukses=="T"){
               //cek duplikasi 
               $Pesan = "Double Nama Kolom Tabel : $nmduplicate
                         ";
               $duplikat = $this->db->query("select a.* from t_buatformdetrow a left join t_buatformdet b on a.idparent=b.id where 
                                               a.temp_id=$temp_id AND a.jns<>'justlabel' and b.isdeleted=0
                                               AND a.jns<>'plaintext' and a.isdeleted=0 and a.nm='$nmduplicate' and b.jenisbaris<>'Tabel'")->result_array();
               foreach($duplikat as $dlt){
                   $label = $dlt["label"];
                   $nmnya = $dlt["nm"];
                   $nourutkolom = $dlt["nourut"];
                   $idparentnya = $dlt["idparent"];
                   $cp = $this->db->query("select nourut from t_buatformdet where id='$idparentnya'")->row_array();
                   $nourutnya = $cp["nourut"];
                   $Pesan .= "Label $label, 
                              Nama Kolom $nmnya 
                              Baris $nourutnya, Kolom $nourutkolom
                              ";

               }                                
           }
           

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

        //    print_r($data);
           if($Sukses=="Y"){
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
            $this->db->update("t_buatformdetrow",$data);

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
        $datasource = $this->db->query("select * from t_buatformdet where id=$id")->row_array();
        $murut = $this->db->query("select max(nourut)+1 as nexturut from t_buatformdet where isdeleted=0")->row_array();
        $nexturut = $murut["nexturut"];

        $datasource["nourut"]=$nexturut;
        $idparentbefore = $datasource["id"];
        // print_r($datasource);
        
        unset($datasource["id"]);
        $this->db->insert("t_buatformdet",$datasource);
       
        $idp = $this->db->query("select max(id) as idparent from t_buatformdet")->row_array();
        $idparent = $idp["idparent"];

        $detcol = $this->db->query("select * from t_buatformdetrow where idparent=$idparentbefore and isdeleted=0")->result_array();
        foreach($detcol as $dc){
            $dc["idparent"] = $idparent;
            unset($dc["id"]);
            $this->db->insert("t_buatformdetrow",$dc);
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
        $datasource = $this->db->query("select * from t_buatformdetrow where id=$id")->row_array();
        $cekk = $this->db->query("SELECT MAX(nourut) as maxurut FROM t_buatformdet WHERE isdeleted=0")->row_array();
        $maxno = $cekk["maxurut"];
        $cekx = $this->db->query("select id from t_buatformdet where nourut=$maxno and isdeleted=0")->row_array();
        $idparent = $cekx["id"];

        $datasource["idparent"] = $idparent;
        unset($datasource["id"]);

        $this->db->insert("t_buatformdetrow",$datasource);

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