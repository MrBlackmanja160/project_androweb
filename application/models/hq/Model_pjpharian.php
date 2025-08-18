<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_pjpharian extends CI_Model{
    public $tabel;
    public $column_order;
    public $column_search;
    public $order;
    public $filter;

    function set_variable($tabel,$column_order,$column_search,$order,$filter) {
        $this->tabel         = $tabel;
        $this->column_order  = $column_order;
        $this->column_search = $column_search;
        $this->order         = $order;
        $this->filter         = $filter;
    }

    private function _get_datatables_query()
    {   

        //it set manually
        $filter = $this->filter;
        $bulan = explode("-",$filter["bulan"]);
        $bln = (int)$bulan[0];
        $kondisi = array("a.isdeleted"=>0,"a.tgl"=>$filter["tanggal"],"a.idsales_asdivisi"=>$filter["idsales"],"a.bln"=>$bln);
        $this->db->select("a.*,concat(b.namadepan,' ',b.namabelakang) as sales,c.nama as toko");
        $this->db->from($this->tabel);
        $this->db->join("m_user b","a.idsales_asdivisi=b.id","left");
        $this->db->join("m_toko c","a.idtoko=c.id","left");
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

    function getKodeSales()
    {
        $idsales = $this->input->post("idsales");
        $data = $this->db->query("select * from m_user where id='$idsales' and isdeleted=0")->row_array();
        $kodesales = $data["kode"];
        return array("kodesales"=>$kodesales);
    }

    function getKodeToko()
    {
        $idtoko = $this->input->post("idtoko");
        $data = $this->db->query("select * from m_toko where id='$idtoko' and isdeleted=0")->row_array();
        $kodetoko = $data["kode"];
        return array("kodetoko"=>$kodetoko);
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


            $dtuser           = $this->db->query("select a.*,b.nama as jabatan from m_user a left join m_jabatan b on a.idjabatan=b.id where a.id='$data[idsales_asdivisi]'")->row_array();
            $data["nama"]      = $dtuser["namadepan"] . " " . $dtuser["namabelakang"];
            $data["jabatan"]   = $dtuser["jabatan"];
            $idjabatan         = $dtuser["idjabatan"];
            $data["idjabatan"] = $idjabatan;

            $datateam = getTeam($idjabatan, $data["idsales_asdivisi"]);

            $data["idjabatan"] = $datateam["idjabatan"];
            $data["jabatan"] = $datateam["jabatan"];
            $data["idteamleader"] = $datateam["idteamleader"];
            $data["teamleader"] = $datateam["teamleader"];
            $data["idarea"] = $datateam["idarea"];
            $data["area"] = $datateam["area"];
            $data["areasalesmanager"] = $datateam["areasalesmanager"];
            $data["idregional"] = $datateam["idregional"];
            $data["regional"] = $datateam["regional"];
            $data["regionalsalesmanager"] = $datateam["regionalsalesmanager"];

            

        }elseif($action=="edit"){
            $data['usere']      = $this->session->userdata("username");
            $data['idusere']    = $this->session->userdata("iduser");
            $data['modified']   = date('Y-m-d H:i:s'); 



        }

        $Sukses  = "Y";
        $Pesan   = "";

        
        $tglinput = $this->input->post("tanggal");
        $tglsql = tglIndoToSQL3($tglinput);
        $tglket = tglX2Indonesia($tglsql);
        $exs = explode("/",$tglinput);
        $tgl    = $exs[0];
        $bln    = $exs[1];
		$thn    = $exs[2];

        $data["tgl"] = (int)$tgl;
        $data["bln"] = (int)$bln;
        $data["thn"] = (int)$thn;
        $data["tanggal"] = $tglsql;

        $idsales = $data["idsales_asdivisi"];
        $idLev = getIdLevelUser($idsales);
        $lev = getLevel($idLev);

        
        foreach ($fieldunik as $e) { //inisialisasi data valid , 
             $kolom  = $e['kolom'];
             $label  = $e['label'];
             $value  = $e['value'];

             $kondisi = ($action=="add") ? "": " and id<>'$id'";
             $ada    = $this->db->query("select $kolom from $tabel where $kolom='$value' and tanggal='$tglsql' and isdeleted=0 $kondisi")->num_rows();

             if($lev != "TEAM LEADER"){
                    $Sukses = ($ada>0) ? "T":"Y";
                    if($kolom=="idtoko"){
                        $dt = getDataToko($value);
                        $item = $dt["nama"]; 
                        
                    }else{
                        $item = $value;
                    }
                    $Pesan  = ($Sukses=="T") ? "$label : $item Sudah di Inputkan di Tgl : $tglket":"";
                    if($Sukses=="T"){
                        break;
                    }
             }
             

           }

        // if($Sukses == "Y"){
           
        //     $tglNow = date('d/m/Y');
        //     if($tglNow >= $tglinput){
        //         $Sukses = "T";
        //         $Pesan = "Tanggal Yang di Inputkan Salah";
        //     }
        // }

           if($Sukses=="Y"){
             //eksekusi
              if($action=="add"){
                // print_r($data);
                  //tambah urut 
                 $ur = $this->db->query("select max(ifnull(urut,0))+1 as nexturut from $tabel")->row_array();
                 $data["urut"] = $ur["nexturut"];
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
            $this->db->update("$tabelmaster",array("userh"=>$this->session->userdata("username"),"isdeleted"=>"1","iduserd"=>$this->session->userdata("iduser"),"deleted"=>date("Y-m-d H:i:s")));
            $Pesan = "Berhasil";
        }
        $this->db->trans_commit();
        return array('Sukses'=>$Sukses,"Pesan"=>$Pesan);
    }
}