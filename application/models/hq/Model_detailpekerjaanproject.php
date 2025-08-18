<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_detailpekerjaanproject extends CI_Model{
    var $tabel;
    var $column_order;
    var $column_search;
    var $order;
    var $showtampilkolom;
    var $dtfordb;
    var $nm;
    var $valuesession;

    function set_variable($showtampilkolom,$tabel,$nm,$valuesession) {

        $this->showtampilkolom  = $showtampilkolom;
        $this->tabel            = $tabel;
        $this->nm            = $nm;
        $this->valuesession            = $valuesession;
        $this->column_order     = $showtampilkolom["order"];
        $search = $showtampilkolom["order"];
        array_shift($search);
        array_shift($search);
        $this->column_search    = $search;
        $this->order            = $showtampilkolom["order"];
        $this->dtfordb            = $showtampilkolom["dtfordb"];
    }

    private function _get_datatables_query($alone=NULL)
    {   

        $queryselect = $this->showtampilkolom["queryselect"];

        //it set manually
        $this->db->select($queryselect);
        $this->db->from($this->tabel);

        $dtfordb = $this->dtfordb;
        foreach($dtfordb as $d){
            $customquery = $d["customquery"];
            $alias = $d["alias"];
            $nm = $d["nm"];

            $aliasnya = $alias.".id";

            $this->db->join("($customquery) $alias","a.$nm = $aliasnya","left");

        }

        // $idproyek = $this->session->userdata("idproyek");

        $this->db->where('a.isdeleted',0);
        $this->db->where("a.".$this->nm,$this->valuesession);
        // $this->db->where('a.ytCCO',0);


        
        // $this->db->where("a.temp_id IN (select max(temp_id) from fromak_penta group by nik)");

        if($alone==NULL){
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

        }

        $this->db->order_by("a.nourut","asc");
        
       

    }
 
    function get_datatables($alone=NULL)
    {
        $this->_get_datatables_query($alone);
        if($alone==NULL){
            if($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
            $query = $this->db->get();
            $hasil =  $query->result();
        }else{
            $query = $this->db->get();
            $hasil =  $query->result_array();
        }

        return $hasil;
        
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

    //getSubData($iditem,$selcustomquery)
    public function getSubData($iditem,$customquery,$kolom_tabelparent ){
        $query = $customquery . " and $kolom_tabelparent ='$iditem'";

        $hasil = $this->db->query($query)->result_array();
    //    echo $this->db->last_query();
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

    function saveM7Wizard($master,$items,$mode){
        $this->db->trans_begin();;
        $id_name        = $master['id_name']; //mendapatkan name element id
        // $idperusahaan   = $this->session->userdata("idperusahaan");
       
        $action         = $master["act"];
        $tabelMaster    = $master['tabel'];
        // $tabel          = $master['tabeldet'];

        // print_r($_POST);
        $temp_id        = $this->input->post('temp_id');
       
        // echo "ini temp_id $temp_id, ini request $temp_idrequest";

        $data      = []; //array data insert/update
        $fieldunik = []; //array for cek unik data
        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field          = $k['nm'];
            $value          = $this->input->post("$field");
            $jenis          = $k['jns'];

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
                $value =  valtodb($jenis,$value);
                if($jenis=="text" || $jenis=="textarea"){
                    $value = strtoupper($value);
                }
                $data["$field"] =  $value;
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
            $data['isdeleted']        = 0;
            $data['useri']      = $this->session->userdata("username");
            $data['iduseri']      = $this->session->userdata("iduser");
            $data['created']    = date('Y-m-d H:i:s'); 
        }elseif($action=="edit"){
            $data['usere']      = $this->session->userdata("username");
            $data['idusere']      = $this->session->userdata("iduser");
            $data['modified']    = date('Y-m-d H:i:s'); 
        }
        $Sukses  = "Y";
        $Pesan   = "";
        
        

           $status = "";
           if($Sukses=="Y"){
               if($mode=="draft"){
                   $status = "O";
               }elseif($mode=="submit"){
                   $status = "I";
               }else{
                   $status = "O";
               }
               $data["status"] = $status;
           }

        //    print_r($data);

           if($Sukses=="Y"){
                 //eksekusi
                 $kondisi = array("temp_id"=>$temp_id);
                //  $dy["last_modified"] = date("Y-m-d H:i:s");
                 $data["modified"] = date("Y-m-d H:i:s");
                 $data["status"] = $status;
                 $data["usere"]  = $this->session->userdata("username");
                 $this->db->where($kondisi);
                 $this->db->update("$tabelMaster",$data);
                //   echo $this->db->last_query();
              $Pesan = "Berhasil";
           }
        

           $this->db->trans_commit();
        $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
        return $hasil;

    }


    function saveM7_parent($master,$items,$from = NULL,$dataexcel = NULL){

        if($from==NULL){
            $ytexcel = "T";
        }else{
            $ytexcel = "Y";
        }

        // print_r()

        $this->db->trans_begin();
        $id_name   = "idsession"; //mendapatkan name element id
        $id        = $this->input->post("$id_name");
        $action    = ($ytexcel=="Y") ? "add" : $this->input->post('action');
        $tabel     = $this->input->post("tabelparent");
        $data      = []; //array data insert/update
        $fieldunik = []; //array for cek unik data

        // print_r($items);

        $adanourut = FALSE;


        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field          = $k['nm'];
            $value          = ($ytexcel=="Y") ? $dataexcel["$field"] :$this->input->post("$field");
            $jenis          = $k['jns'];
            $customquery    = $k['customquery'];
            $base_kolom     = $k['base_kolom'];
            $source_kolom   = $k['source_kolom'];
            $base_tabel     = $k['base_tabel'];
            $value          = valtodb($jenis,$value);
            $data["$field"] = $value;
            $unik           = $k['unik'];
            $label          = $k['label'];

            if($jenis=="nourut"){
                $adanourut = TRUE;
            }

          

            if($unik=="Y"){
                $dt['customquery'] = $customquery;
                $dt['base_kolom'] = $base_kolom;
                $dt['source_kolom'] = $source_kolom;
                $dt['base_tabel'] = $base_tabel;

                $dt['kolom'] = $field;
                $dt['jenis'] = $jenis;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = ($ytexcel=="Y") ? $dataexcel["$field"] :$this->input->post("$field");$this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }

        
        // $nm_link             = $master["nm_link"];
        // $session_master      = $master["session_master"];
        // $valuesession        = $master["valuesession"];

       
        if($action=="add"){

           
            // $data["$nm_link"]   = $valuesession;
            

            // $data['isdeleted']  = 0;
            // $data['useri']      = $this->session->userdata("username");
            // $data['iduseri']    = $this->session->userdata("iduser");
            // $data['created']    = date('Y-m-d H:i:s'); 

            // $kode = "";

            
        }elseif($action=="edit"){
            // $kodebarang = setKodeDasar($idkelompokbarang,$idkategori,$idtype);
            // $data["kode"] = $kodebarang;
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

           
            if($kolom=="kodebarcode"){
                if($value!=""){
                   $Sukses = ($ada>0) ? "T":"Y";
                   $Pesan  = ($Sukses=="T") ? "$label : $value Sudah digunakan":"";
                   
                   if($Sukses=="T"){
                      break;
                   }

                }
            }else{
               $Sukses = ($ada>0) ? "T":"Y";
               $Pesan  = ($Sukses=="T") ? "$label : $value Sudah digunakan":"";
               if($Sukses=="T"){
                  break;
               }
            }
            

          }


       

       //cek di item dasar , apakah barang dan satuannya sudah ada 

       

       

        
        


      
          

           if($Sukses=="Y"){
             //eksekusi
              if($action=="add"){
                //  $this->db->set('id', 'UUID()', FALSE); 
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


    function saveM7($master,$items,$from = NULL,$dataexcel = NULL){

        if($from==NULL){
            $ytexcel = "T";
        }else{
            $ytexcel = "Y";
        }

        $this->db->trans_begin();
        $id_name   = $master['id_name']; //mendapatkan name element id
        $id        = $this->input->post("$id_name");
        $action    = ($ytexcel=="Y") ? "add" : $this->input->post('action');
        $tabel     = $master['tabel'];
        $data      = []; //array data insert/update
        $fieldunik = []; //array for cek unik data

        // print_r($items);

        $adanourut = FALSE;

       
       

        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field          = $k['nm'];
            $value          = ($ytexcel=="Y") ? $dataexcel["$field"] :$this->input->post("$field");
            $jenis          = $k['jns'];
            $customquery    = $k['customquery'];
            $base_kolom     = $k['base_kolom'];
            $source_kolom   = $k['source_kolom'];
            $base_tabel     = $k['base_tabel'];
            $value          = valtodb($jenis,$value);
            $data["$field"] = $value;
            $unik           = $k['unik'];
            $label          = $k['label'];

            if($field=="nourut"){
                $adanourut = TRUE;
            }

          

            if($unik=="Y"){
                $dt['customquery'] = $customquery;
                $dt['base_kolom'] = $base_kolom;
                $dt['source_kolom'] = $source_kolom;
                $dt['base_tabel'] = $base_tabel;

                $dt['kolom'] = $field;
                $dt['jenis'] = $jenis;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = ($ytexcel=="Y") ? $dataexcel["$field"] :$this->input->post("$field");$this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }

        
        $nm_link             = $master["nm_link"];
        $session_master      = $master["session_master"];
        $valuesession        = $master["valuesession"];

       
        if($action=="add"){

           
            $data["$nm_link"]   = $valuesession;
            

            $data['isdeleted']  = 0;
            $data['useri']      = $this->session->userdata("username");
            $data['iduseri']    = $this->session->userdata("iduser");
            $data['created']    = date('Y-m-d H:i:s'); 

            // $kode = "";

            
        }elseif($action=="edit"){
            // $kodebarang = setKodeDasar($idkelompokbarang,$idkategori,$idtype);
            // $data["kode"] = $kodebarang;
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
             $base_kolom  = $e['base_kolom'];
             $source_kolom  = $e['source_kolom'];
             $base_tabel  = $e['base_tabel'];
             $jenis  = $e['jenis'];

             $kondisi = ($action=="add") ? "": " and id<>'$id'";
             $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and  $nm_link='$valuesession' and isdeleted=0 $kondisi")->num_rows();
            

             $Sukses = ($ada>0) ? "T":"Y";
             if($Sukses=="T"){
                 /*
                 $dt['customquery'] = $customquery;
                $dt['base_kolom'] = $base_kolom;
                $dt['source_kolom'] = $source_kolom;
                $dt['base_tabel'] = $base_tabel;
                 */

                //  if($jenis="selcustomquery"){
                //     $qu = $this->db->query("select $source_kolom from $base_tabel where $kolom='$value'")->row_array();
                //     $value = $qu["$source_kolom"];
                //  }
             }
             
             $Pesan  = ($Sukses=="T") ? "$label : $value Sudah digunakan":"";
             if($Sukses=="T"){
                break;
             }

           }


           if($adanourut){

            if($action=="edit"){
                $newkon = "and id<>$id";
                }else{
                    $newkon = "";
                }
    
                $nourut = $this->input->post("nourut");
    
                if($nourut!=''){
                    // echo "masuk sini";
                    $dd = $this->db->query("select * from $tabel where isdeleted=0 and nourut>=$nourut $newkon and $nm_link='$valuesession' order by nourut asc")->result_array();
                
                    $newnourut = $nourut;
        
                    foreach($dd as $ddk){
                        $idx = $ddk["id"];
                    
                        $newnourut++;
                        $this->db->query("update $tabel set nourut=$newnourut where id=$idx");
                    }
        
                }else{
                    // echo "yang disitu";
                    $cek21= $this->db->query("select ifnull(max(nourut),0)+1 as nourut from $tabel where isdeleted=0 and $nm_link='$valuesession'")->row_array();
                    // echo $this->db->last_query();
                    $data["nourut"] = $cek21["nourut"];
                }
    
           }


       

       //cek di item dasar , apakah barang dan satuannya sudah ada 
      
          

           if($Sukses=="Y"){
             //eksekusi
              if($action=="add"){
                //  $this->db->set('id', 'UUID()', FALSE); 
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
   
    function hpsM7($master,$tabelmaster,$syarathapus,$id){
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

        if($Sukses=="Y"){
            //settingan for parent
            //  $temp_id_tabelparent = $master["temp_id_tabelparent"];
            //  $dttabel             = showDataTabelNew($temp_id_tabelparent);
            //  $tabelparent         = $dttabel["namatabel"];

            //  $nm_link             = $master["nm_link"];
            //  $session_master      = $master["session_master"];
            //  $valuesession        = $master["valuesession"];

             

            //  //hitung total ditabel detail 
            //  kalkulasiPekerjaanSatuan($tabelmaster,$tabelparent,$nm_link,$valuesession);

        }

        $this->db->trans_commit();
        return array('Sukses'=>$Sukses,"Pesan"=>$Pesan,"");
    }
    function hapusalldetail($master){
        //cek syarat hapus dulu.
        $Sukses = "Y";
        $this->db->trans_begin();
        $Pesan = "";

        $temp_id_tabel = $master["temp_id_tabel"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $tabel = $dttabel["namatabel"];

        $temp_id_tabelparent = $master["temp_id_tabelparent"];
        $dttabel             = showDataTabelNew($temp_id_tabelparent);
        $tabelparent         = $dttabel["namatabel"];

        $nm_link             = $master["nm_link"];
        $session_master      = $master["session_master"];
        $valuesession        = $master["valuesession"];

        $this->db->query("update $tabel set isdeleted=1 where $nm_link='$valuesession'");

        // kalkulasiPekerjaanSatuan($tabel,$tabelparent,$nm_link,$valuesession);



       

        $this->db->trans_commit();
        return array('Sukses'=>$Sukses,"Pesan"=>$Pesan,"");
    }
}