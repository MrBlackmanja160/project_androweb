<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_sub_Kategori_Suplyer extends CI_Model{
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

    /**
     * Query utama untuk DataTables
     */
    private function _get_datatables_query()
    {   
        // =========================================================
        //  FROM + JOIN
        //  - a  : m_subkategori_suplyer
        //  - k  : m_kategori_suplyer (untuk nama kategori)
        //  - b  : join khusus KHAYO BUDGETING (legacy, dipertahankan)
        // =========================================================

        // FROM m_subkategori_suplyer a
        $this->db->from($this->tabel); // $this->tabel = "m_subkategori_suplyer a"

        // JOIN ke m_kategori_suplyer k
        $this->db->join(
            "m_kategori_suplyer k",
            "k.id = a.idkategori AND k.isdeleted = 0",
            "left"
        );

        if (COMPANY_ID == "KHAYO BUDGETING") {
            // join tambahan (legacy) dipertahankan
            $this->db->join(
                "(SELECT a.id,
                         concat(c.nokat, b.noakun, a.nosub , ' - ', a.subakun) as nomor
                  FROM m_subakun a
                  LEFT JOIN m_akun b ON a.idakun=b.id
                  LEFT JOIN m_kategoriakun c ON b.idkat=c.id
                  LEFT JOIN m_kat e ON c.idap=e.id
                  WHERE a.HPS = 0 and c.nokat=61) b",
                "b.id=a.idsubakun",
                "left"
            );

            // select dengan nomor + kategori_nama
            $this->db->select("a.*, k.nama AS kategori_nama, b.nomor");
        } else {
            // default: select semua kolom a + nama kategori
            $this->db->select("a.*, k.nama AS kategori_nama");
        }

        // hanya data yang belum dihapus
        $this->db->where('a.isdeleted', 0);
        
        // =========================================================
        //  Proses PENCARIAN (search)
        // =========================================================
        $i = 0;
        foreach ($this->column_search as $item) // loop column 
        {
            if (!empty($_POST['search']['value'])) // jika datatable kirim POST untuk search
            {
                if ($i === 0) // loop pertama
                {
                    // open bracket. query WHERE dengan OR lebih aman dengan bracket.
                    // karena mungkin digabung dengan WHERE lain (AND).
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                }
                else
                {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
 
                if (count($this->column_search) - 1 == $i) // loop terakhir
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }
         
        // =========================================================
        //  Proses ORDER (sorting)
        // =========================================================
        if (isset($_POST['order'])) // proses order dari DataTables
        {
            $colIdx = $_POST['order']['0']['column'];
            $dir    = $_POST['order']['0']['dir'];

            // amankan index kolom
            if (isset($this->column_order[$colIdx]) && $this->column_order[$colIdx] !== null) {
                $this->db->order_by($this->column_order[$colIdx], $dir);
            }
        } 
        else if (isset($this->order))
        {
            // $this->order bentuknya bisa array("k.nama" => "asc", "a.nama" => "asc")
            foreach ($this->order as $kol => $arah) {
                $this->db->order_by($kol, $arah);
            }
        }
    }
 
    function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
        {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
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
        // hitung total data (belum dihapus) dengan struktur join yang sama
        $this->db->from($this->tabel); // "m_subkategori_suplyer a"
        $this->db->join(
            "m_kategori_suplyer k",
            "k.id = a.idkategori AND k.isdeleted = 0",
            "left"
        );

        if (COMPANY_ID == "KHAYO BUDGETING") {
            $this->db->join(
                "(SELECT a.id,
                         concat(c.nokat, b.noakun, a.nosub , ' - ', a.subakun) as nomor
                  FROM m_subakun a
                  LEFT JOIN m_akun b ON a.idakun=b.id
                  LEFT JOIN m_kategoriakun c ON b.idkat=c.id
                  LEFT JOIN m_kat e ON c.idap=e.id
                  WHERE a.HPS = 0 and c.nokat=61) b",
                "b.id=a.idsubakun",
                "left"
            );
        }

        $this->db->where('a.isdeleted', 0);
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

    function saveM7($master,$items){
        $this->db->trans_begin();
        $id_name   = $master['id_name']; //mendapatkan name element id
        $id        = $this->input->post("$id_name");
        $action    = $this->input->post('action');
        $tabel     = $master['tabel'];
        $data      = []; //array data insert/update
        $fieldunik = []; //array for cek unik data

        foreach ($items as $k) { //menginisialisasi value per kolom dan cek unik data
            $field = $k['nm'];
            $value = $this->input->post("$field");
            $jenis = $k['jns'];

            // selcustomquery kita treat sebagai text supaya aman di valtodb
            $jenis_db       = ($jenis == "selcustomquery") ? "text" : $jenis;
            $data["$field"] = valtodb($jenis_db, $value);

            $unik  = $k['unik'];
            $label = $k['label'];
            if($unik=="Y"){
                $dt['kolom'] = $field;
                $dt['label'] = $label; //fungsinya buat nanti show
                $dt['value'] = $this->input->post("$field");
                $fieldunik[] = $dt;
            }
        }
        
        if($action=="add"){
            // untuk tabel ini TIDAK ADA kolom num, urut, iduseri, idusere, dll.
            // jadi kita hanya set kolom yang memang ada:
            // created, isdeleted, useri

            $data['isdeleted']  = 0;
            $data['useri']      = $this->session->userdata("username");
            $data['created']    = date('Y-m-d H:i:s'); 
        }elseif($action=="edit"){
            // update hanya set usere + modified
            $data['usere']      = $this->session->userdata("username");
            $data['modified']   = date('Y-m-d H:i:s'); 
        }
        $Sukses  = "Y";
        $Pesan   = "";
        
        // =========================================================
        //  CEK DATA UNIK
        // =========================================================
        foreach ($fieldunik as $e) { //inisialisasi data valid , 
            $kolom  = $e['kolom'];
            $label  = $e['label'];
            $value  = $e['value'];

            $kondisi = ($action=="add") ? "" : " and id<>'$id'";
            $ada     = $this->db->query("select $kolom from $tabel where $kolom='$value' and isdeleted=0 $kondisi")->num_rows();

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
                $this->db->insert($tabel, $data);
            }elseif($action=="edit"){
                $this->db->where("id",$id);
                $this->db->update($tabel, $data);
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
            // Di tabel m_subkategori_suplyer HANYA ada kolom isdeleted
            // tidak ada userh, iduserd, deleted => jadi di-simplify
            $this->db->where("id",$id);
            $this->db->update(
                $tabelmaster,
                array(
                    "isdeleted" => 1
                )
            );
            $Pesan = "Berhasil";
        }
        $this->db->trans_commit();
        return array('Sukses'=>$Sukses,"Pesan"=>$Pesan);
    }
}
