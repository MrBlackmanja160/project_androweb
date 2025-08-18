<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_hpsdata extends CI_Model{
    var $tabel;
    var $column_order;
    var $column_search;
    var $order;
    var $showtampilkolom;
    var $dtfordb;

    function set_variable($showtampilkolom,$tabel) {

        $this->showtampilkolom  = $showtampilkolom;
        $this->tabel            = $tabel;
        $this->column_order     = $showtampilkolom["order"];
        $search = $showtampilkolom["order"];
        array_shift($search);
        array_shift($search);
        $this->column_search    = $search;
        $this->order            = $showtampilkolom["order"];
        $this->dtfordb            = $showtampilkolom["dtfordb"];
    }

    private function _get_datatables_query()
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

        $idproyek = $this->session->userdata("idproyek");

        $this->db->where('a.isdeleted',0);
        $this->db->where('a.idproyek',$idproyek);
        $this->db->where('a.ytCCO',0);
        
        // $this->db->where("a.temp_id IN (select max(temp_id) from fromak_penta group by nik)");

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

        $this->db->order_by("a.idspk","asc");
        $this->db->order_by("a.idtahapan","asc");
        $this->db->order_by("a.iditempekerjaan","asc");
        // $this->db->order_by("a.kode","asc");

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

        $vol = 0;
        $hargasat = 0;

        $totalHPS = 0;
        $ppnHPS = 0;
        $grandtotalHPS = 0;

        foreach ($items as $k) { //menginisialisasi value per colom dan cek unik data
            $field          = $k['nm'];
            $value          = ($ytexcel=="Y") ? $dataexcel["$field"] :$this->input->post("$field");
            $jenis          = $k['jns'];
            $value          = valtodb($jenis,$value);
            $data["$field"] = $value;
            $unik           = $k['unik'];
            $label          = $k['label'];

            if($field=="vol"){
                $vol = $value;
            }

            if($field=="hargasat"){
                $hargasat = $value;
            }

            if($unik=="Y"){
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = ($ytexcel=="Y") ? $dataexcel["$field"] :$this->input->post("$field");$this->input->post("$field");
                $fieldunik[]   = $dt;
            }
        }

        
        $level    = $this->input->post("level");
        $idproyek = $this->input->post("idproyek");
        
        $y = $this->db->query("select temp_id from m_proyek where id='$idproyek'")->row_array();

        $idspk = $this->input->post("idspk");
        $idtahapan = $this->input->post("idtahapan");
        $iditempekerjaan = $this->input->post("iditempekerjaan");


        if($action=="add"){
            //cek last 
            // $kodebarang = setKodeDasar($idkelompokbarang,$idkategori,$idtype);
            // $data["kode"] = $kodebarang;

            
            // echo "iki idspk $idspk  ";
            
            $abjad = getNomoring($level,$idproyek,$idspk,$idtahapan,$iditempekerjaan);

            /*
            yang dibutuhkan adalah -> 
            Jika IDlevel 2 => update nomor(Dapetin Abjad ),set noidspk ,idspk,idtahapan,iditempekerjaan
            Jika IDLevel 3 => Update Nomor(Dapetin Nomor per Abjad), idspk,idtahapan,iditempekerjaan 
            Jika IDLevel 4 => Update Nomor

            */
            
            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
            $data["idspk"]   = $abjad["idspk"];
            $data["idtahapan"]   = $abjad["idtahapan"];
            $data["iditempekerjaan"]   = $abjad["iditempekerjaan"];
            $data["level"]      = $level;
            $data["nomor"]      = $abjad["nomor"];
            $data["idproyek"]   = $idproyek;
            $data["temp_id"]    = $y["temp_id"];
            $data["ytcco"]      = 0;
            $data["status_approve"]      = "O";
            $data["num"]        = $k["maxnum"]; 
            $data['isdeleted']  = 0;
            $data['useri']      = $this->session->userdata("username");
            $data['iduseri']    = $this->session->userdata("iduser");
            $data['created']    = date('Y-m-d H:i:s'); 

            // $kode = "";

            
        }elseif($action=="edit"){
            // $kodebarang = setKodeDasar($idkelompokbarang,$idkategori,$idtype);
            // $data["kode"] = $kodebarang;
            if($level==2){
                unset($data["jumlah"]);
            }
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

           if($level=="4"){

            // echo "ini hargasat $hargasat dan vol $vol";

              $jumlah = $hargasat * $vol;
              $data["jumlah"] = $jumlah; 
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
              
              $Pesan = "Berhasil";

              if($level=="4"){
                $hitung = rekalkulasiHPS($idproyek);

                $totalHPS = $hitung["totalHPS"];
                $ppnHPS = $hitung["ppnHPS"];
                $grandtotalHPS = $hitung["grandtotalHPS"];

              }
              
              
           }
        

           $this->db->trans_commit();
        $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan,"totalHPS"=>$totalHPS,"ppnHPS"=>$ppnHPS,"grandtotalHPS"=>$grandtotalHPS);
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

        $x = $this->db->query("select idproyek from $tabelmaster where id='$id'")->row_array();
        $idproyek = $x["idproyek"];

        $hitung = rekalkulasiHPS($idproyek);

        $totalHPS = $hitung["totalHPS"];
        $ppnHPS = $hitung["ppnHPS"];
        $grandtotalHPS = $hitung["grandtotalHPS"];

        $this->db->trans_commit();
        return array('Sukses'=>$Sukses,"Pesan"=>$Pesan,"");
    }

    function hapusAllDetailHPS($master,$idproyek){
        //cek syarat hapus dulu.
        $Sukses = "Y";
        $this->db->trans_begin();

        $tabel = $master["tabel"];

        

       
        if($Sukses=="Y"){
            $this->db->where("idproyek",$idproyek);
            $this->db->update("$tabel",array("isdeleted"=>"1","iduserd"=>$this->session->userdata("iduser"),"deleted"=>date("Y-m-d H:i:s")));
            $Pesan = "Berhasil";
        }

       

        $hitung = rekalkulasiHPS($idproyek);

        $totalHPS = $hitung["totalHPS"];
        $ppnHPS = $hitung["ppnHPS"];
        $grandtotalHPS = $hitung["grandtotalHPS"];

        $this->db->trans_commit();
        return array('Sukses'=>$Sukses,"Pesan"=>$Pesan,"");
    }
}