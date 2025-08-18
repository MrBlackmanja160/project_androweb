<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_inputcetakbenih extends CI_Model{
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

        $this->db->where('a.isdeleted',0);
        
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

        // $this->db->order_by("b.kode","asc");
        // $this->db->order_by("a.urut","asc");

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

           /*
           $namaperusahaan = $this->input->post("namaperusahaan");
           $kabupaten = $this->input->post("kabupaten");
           $noinduk = $this->input->post("noinduk");
           $nolot = $this->input->post("nolot");
           $noseri = $this->input->post("noseri");
           $akhirlabel = $this->input->post("akhirlabel");

           $qrcodemake = "$namaperusahaan
$kabupaten
$noinduk
$nolot
$noseri
$akhirlabel";
           */
          //cek jumlah 
          if($Sukses=="Y"){
              $benihmurni1 = $this->input->post("benihmurni");
              $kotoranbenih1 = $this->input->post("kotoranbenih");
              $benihtanamanlain1 = $this->input->post("benihtanamanlain");

              $benihmurni = str_replace(",",".",$benihmurni1);
              $kotoranbenih = str_replace(",",".",$kotoranbenih1);
              $benihtanamanlain = str_replace(",",".",$benihtanamanlain1);

              $benihmurni = str_replace("-","",$benihmurni);
              $kotoranbenih = str_replace("-","",$kotoranbenih);
              $benihtanamanlain = str_replace("-","",$benihtanamanlain);

              $jmlbenih = $benihmurni + $kotoranbenih + $benihtanamanlain;

              if($jmlbenih!=100){
                  $Sukses = "T";
                  $Pesan = "Jumlah Benih Murni ($benihmurni1) + Kotoran Benih ($kotoranbenih1) + Benih Tanaman Lain ($benihtanamanlain1) != 100 , 
                            Jumlah Harus 100
                            Cek Kembali Inputan Anda";
              }

              $data["benihmurni"] = str_replace(".",",",$benihmurni);
              $data["kotoranbenih"] = str_replace(".",",",$kotoranbenih);
          }
          if($Sukses=="Y"){
              //cek no seriawal, noseriakhir dan jumlah label. 
              $noseriawal = $this->input->post("noseriawal");
              $noseriakhir = $this->input->post("noseriakhir");
              $jmllabel = $this->input->post("jmllabel");

              if( ($noseriakhir-$noseriawal+1) != $jmllabel ){
                   $jmllabelbetul = $noseriakhir-$noseriawal + 1;
                   $Sukses = "T";
                   $Pesan  = "No Seri Akhir = $noseriakhir, No Seri Awal = $noseriawal , Jml Label Seharusnya = $jmllabelbetul, Tidak sesuai dengan inputan Jml Label = $jmllabel";
              }

             
          }

          $noseri = "";

          if($Sukses=="Y"){
              $idbenih = $this->input->post("idbenih");
              $d = $this->db->query("select jmldigitnomor from m_benih where id='$idbenih'")->row_array();
              $jmldigitnomor = $d["jmldigitnomor"];
              $noseriawalconv = setDigitNomor($noseriawal,$jmldigitnomor);
              $noseriakhirconv = setDigitNomor($noseriakhir,$jmldigitnomor);

            //   echo "Jmldigitnomor $jmldigitnomor, Noseriawal $noseriawal, noseriawalconv $noseriawalconv,noseriakhir $noseriakhir, noseriakhirconv $noseriakhirconv";

              $noseri = $noseriawalconv." s/d ".$noseriakhirconv;
          }

          if($Sukses=="Y"){
            $idprodusen = $this->input->post("idprodusen");
            $dx = $this->db->query("select * from m_produsen where id='$idprodusen'")->row_array();
            $namaprodusen = $dx["nama"];
            $kabupaten = $dx["kabupaten"];
            $noinduk = $this->input->post("nolot");
            $nokelompok = $this->input->post("nokelompok");
            // $noseri = $this->input->post("noseri");
            $tglakhirlabel = valtodb("date",$this->input->post("tglakhirlabel"));
            $akhirlabel = "AL. ".strtoupper(tglX2Indonesia($tglakhirlabel,1));

            $noseritambahan = $this->input->post("noseritambahan");
            $inputtambah = "";
            if($noseritambahan!=""){
               $inputtambah = "
 $noseritambahan";
            }
            $qrcodemake = "$namaprodusen
 $kabupaten
 $noinduk
 $nokelompok
 $noseri $inputtambah
 $akhirlabel";
 $timestamp = date("Y_m_d_H_i_s");
 $filename = $idprodusen."_".$timestamp;

 $data["qrcode"] = $filename.".png";
 
            qrcodemakeCustom($qrcodemake,$filename);

 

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
           }
        

           $this->db->trans_commit();
        $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
        return $hasil;

    }

    public function getVarietas($idjenistanaman){
        $query = "select a.id,a.nama as text
                    from 
                    m_variates a 
                    where a.idjenistanaman = '$idjenistanaman'
                    and isdeleted=0
                    ";

        $hasil = $this->db->query($query)->result_array();
     //   echo $this->db->last_query();
        return json_encode($hasil);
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
}