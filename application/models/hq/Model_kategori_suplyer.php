<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_kategori_suplyer extends CI_Model{
    public $tabel;
    public $column_order;
    public $column_search;
    public $order;

    function set_variable($tabel,$column_order,$column_search,$order) {
        $this->tabel         = $tabel;
        $this->column_order  = $column_order;
        $this->column_search = $column_search;
        $this->order         = $order;
    }

    private function _get_datatables_query()
    {   
        //it set manually
        // $this->db->select("a.*,b.nomor");
        if (COMPANY_ID == "KHAYO BUDGETING") {
            $this->db->select("a.*,b.nomor");
        } else {
            // untuk project kamu, cukup ambil seluruh kolom dari m_kategori_suplyer
            $this->db->select("a.*");
        }

        $this->db->from($this->tabel);

        if (COMPANY_ID == "KHAYO BUDGETING") {
            // join tambahan khusus budgeting, dibiarkan utuh
            $this->db->join("(SELECT a.id, concat(c.nokat, b.noakun, a.nosub , ' - ', a.subakun) as nomor
                              FROM m_subakun a
                              LEFT JOIN m_akun b ON a.idakun=b.id
                              LEFT JOIN m_kategoriakun c ON b.idkat=c.id
                              LEFT JOIN m_kat e ON c.idap=e.id
                              WHERE a.HPS = 0 and c.nokat=61) b",
                              "b.id=a.idsubakun","left");
        }

        // hanya ambil data yang belum dihapus
        $this->db->where('a.isdeleted', 0);
        
        $i = 0;

        foreach ($this->column_search as $item) // loop column 
        {
            if (!empty($_POST['search']['value'])) // if datatable send POST for search
            {
                if ($i === 0) // first loop
                {
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                }
                else
                {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
 
                if (count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }
         
        if (isset($_POST['order'])) // here order processing
        {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } 
        else if (isset($this->order))
        {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }

    }
 
    function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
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
        // supaya konsisten dengan _get_datatables_query (hanya yang isdeleted = 0)
        $this->db->from($this->tabel);
        $this->db->where('isdeleted', 0);
        return $this->db->count_all_results();
    }

    function saveAkses(){
        $idlevel = $this->input->post("idlevel");
        $scope   = $this->input->post("scope");
        $menu    = $this->db->query("select id,menu,level as menulevel from menu where scope='$scope' order by id asc")->result_array();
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
        $this->db->trans_begin();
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

             $kondisi = ($action=="add") ? "" : " and id<>'$id'";
             $ada     = $this->db->query("select $kolom from $tabel where $kolom='$value' and isdeleted=0 $kondisi")->num_rows();

             $Sukses  = ($ada>0) ? "T" : "Y";
             $Pesan   = ($Sukses=="T") ? "$label : $value Sudah digunakan" : "";
             if($Sukses=="T"){
                break;
             }

        }

        if($Sukses=="Y"){
            //eksekusi
            if($action=="add"){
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
        $this->db->trans_begin();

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
            $this->db->update("$tabelmaster",array(
                "userh"    => $this->session->userdata("username"),
                "isdeleted"=> "1",
                "iduserd"  => $this->session->userdata("iduser"),
                "deleted"  => date("Y-m-d H:i:s")
            ));
            $Pesan = "Berhasil";
        }
        $this->db->trans_commit();
        return array('Sukses'=>$Sukses,"Pesan"=>$Pesan);
    }
}
