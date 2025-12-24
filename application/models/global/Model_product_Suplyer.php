<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_product_Suplyer extends CI_Model {

    var $tabel;
    var $column_order;
    var $column_search;
    var $order;

    // ===== KONFIG =====
    // Pisahkan tabel harga jual untuk master product_suplyer (agar tidak campur dgn master produk/m_barang)
    private $tbl_hargajual = "hargajualproduct_suplyer";

    function set_variable($tabel, $column_order, $column_search, $order) {
        $this->tabel         = $tabel;
        $this->column_order  = $column_order;
        $this->column_search = $column_search;
        $this->order         = $order;
    }

    private function _get_datatables_query()
    {
        // it set manually
        $iddivisi = $this->session->userdata("iddivisi");
        $iddivisi = ($iddivisi === null) ? "" : $iddivisi;

        // IMPORTANT:
        // Hindari COLLATE karena bisa memicu Error 1253 bila koneksi masih utf8mb3.
        // Gunakan BINARY compare untuk aman dari error 1267 (Illegal mix of collations).
        // Join condition yg mengandung keyword SQL harus pakai $escape = FALSE.

        $this->db->select("a.*,
                          b.jenisbarang,
                          c.merk,
                          d.kelompokbarang,
                          ifnull(e.namanya,'') as suplierX,
                          k.nama as brand,
                          ifnull(i.s_akhir,0) as saldoakhir,
                          ifnull(e.harga,'') as hargabeliX,
                          f.type,
                          g.satuan,
                          h.kategori");
        $this->db->from($this->tabel);

        // JOIN master-master (pakai BINARY)
        $this->db->join("m_jenisbarang b",    "BINARY a.idjenis    = BINARY b.id", "left", FALSE);
        $this->db->join("m_merkbarang c",     "BINARY a.idmerk     = BINARY c.id", "left", FALSE);
        $this->db->join("m_kelompokbarang d", "BINARY a.idkelompok = BINARY d.id", "left", FALSE);
        $this->db->join("m_brand k",          "BINARY a.idbrand    = BINARY k.id", "left", FALSE);
        $this->db->join("m_typebarang f",     "BINARY a.idtype     = BINARY f.id", "left", FALSE);
        $this->db->join("m_satuanbarang g",   "BINARY a.idsatuan   = BINARY g.id", "left", FALSE);
        $this->db->join("m_kategoribarang h", "BINARY a.idkategori = BINARY h.id", "left", FALSE);

        // Subquery harga beli aktif
        $subHargaBeli = "(select a.*,concat(b.kode,' - ',b.nama) as namanya
                          from hargabelibarang a
                          left join m_suplier b on BINARY a.idsuplier = BINARY b.id
                          where a.ypakai='Y') e";
        $this->db->join($subHargaBeli, "BINARY e.idbarang = BINARY a.id", "left", FALSE);

        // Subquery akum stok by divisi (iddivisi bisa kosong di HQ; tetap aman)
        $subAkum = "(select a.* from akum_stok a
                     where BINARY a.iddivisi = BINARY ".$this->db->escape($iddivisi).") i";
        $this->db->join($subAkum, "BINARY i.idbarang = BINARY a.id", "left", FALSE);

        $this->db->where('a.isdeleted', 0);

        // ===== SEARCH (DataTables) =====
        $i = 0;
        foreach ($this->column_search as $item)
        {
            if (isset($_POST['search']['value']) && $_POST['search']['value'])
            {
                if ($i===0)
                {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                }
                else
                {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_search) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        // ===== ORDER (DataTables) =====
        if (isset($_POST['order']))
        {
            $this->db->order_by(
                $this->column_order[$_POST['order']['0']['column']],
                $_POST['order']['0']['dir']
            );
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
        if (isset($_POST['length']) && $_POST['length'] != -1){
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
        $this->db->from($this->tabel);
        return $this->db->count_all_results();
    }

    /**
     * LOAD data set harga jual untuk modal:
     * - Ambil semua m_typeharga aktif
     * - LEFT JOIN harga jual yang sudah pernah disimpan untuk idbarang tsb
     */
    public function get_sethargajual_rows($idbarang)
    {
        $idbarang = trim((string)$idbarang);
        if ($idbarang === "") return [];

        $sql = "
            SELECT
                th.id   AS idtypeharga,
                th.type AS typeharga,
                th.kode AS kodeharga,
                hj.harga
            FROM m_typeharga th
            LEFT JOIN {$this->tbl_hargajual} hj
                   ON BINARY hj.idtypeharga = BINARY th.id
                  AND BINARY hj.idbarang    = BINARY ?
                  AND IFNULL(hj.isdeleted,0)=0
            WHERE IFNULL(th.isdeleted,0)=0
            ORDER BY th.num ASC
        ";

        return $this->db->query($sql, [$idbarang])->result_array();
    }

    public function savehargajual()
    {
        // VALIDASI dulu (jangan trans_begin sebelum validasi)
        $idbarang = trim((string)$this->input->post("idbarang"));
        if ($idbarang === "") {
            return array("Sukses" => "T", "Pesan" => "ID barang tidak valid");
        }

        $this->db->trans_begin();

        // Master type harga
        $kk = $this->db->query("
            SELECT id, type
            FROM m_typeharga
            WHERE IFNULL(isdeleted,0)=0
        ")->result_array();

        // Ambil existing harga sekali saja
        $existingRows = $this->db->query("
            SELECT id, idtypeharga
            FROM {$this->tbl_hargajual}
            WHERE idbarang = ?
              AND IFNULL(isdeleted,0)=0
        ", array($idbarang))->result_array();

        $existingMap = array(); // idtypeharga => id(row)
        foreach ($existingRows as $r) {
            $k = trim((string)$r["idtypeharga"]);
            if ($k === "") continue;
            $existingMap[$k] = $r["id"];
        }

        $username = (string)$this->session->userdata("username");
        $iduser   = (string)$this->session->userdata("iduser");
        $now      = date("Y-m-d H:i:s");

        foreach ($kk as $k) {
            $idtype = trim((string)$k["id"]);
            if ($idtype === "") continue;

            // NOTE: input harus name="harga_{UUID}"
            $hargaInput = trim((string)$this->input->post("harga_$idtype"));
            $hargaDb = ($hargaInput === "") ? 0 : (float)valtodb("formatmoney", $hargaInput);

            $rowId = isset($existingMap[$idtype]) ? $existingMap[$idtype] : "";

            if ($hargaDb > 0) {
                $data = array(
                    "idbarang"    => $idbarang,
                    "idtypeharga" => $idtype,
                    "harga"       => $hargaDb,
                    "typeharga"   => (string)$k["type"],
                    "isdeleted"   => 0
                );

                if ($rowId === "") {
                    $data["useri"]   = $username;
                    $data["iduseri"] = $iduser;
                    $data["created"] = $now;

                    $this->db->set("id", "UUID()", false);
                    $this->db->insert($this->tbl_hargajual, $data);
                } else {
                    $data["usere"]    = $username;
                    $data["idusere"]  = $iduser;
                    $data["modified"] = $now;

                    $this->db->where("id", $rowId);
                    $this->db->update($this->tbl_hargajual, $data);
                }
            } else {
                // harga 0 -> soft delete jika row ada
                if ($rowId !== "") {
                    $this->db->where("id", $rowId);
                    $this->db->update($this->tbl_hargajual, array(
                        "isdeleted" => 1,
                        "deleted"   => $now,
                        "iduserd"   => $iduser
                    ));
                }
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array("Sukses" => "T", "Pesan" => "Gagal simpan harga");
        }

        $this->db->trans_commit();
        return array("Sukses" => "Y", "Pesan" => "Berhasil simpan harga jual");
    }

    function savesatuanjual()
    {
        $this->db->trans_begin();

        $idbarang        = $this->input->post("idbarang");
        $idsatuandefault = $this->input->post("idsatuandefault");
        $Sukses = "Y";
        $Pesan  = "T";

        if($Sukses=="Y"){
            $kk = $this->db->query("select * from m_satuanbarang where isdeleted=0 and id<>'$idsatuandefault'")->result_array();

            foreach($kk as $k){
                $idsatuanconvert = $k["id"];
                $satuanconvert   = $k["satuan"];

                $rasioconvert = $this->input->post("satuanconvert_$idsatuanconvert");
                $rasiodefault = $this->input->post("satuandefault_".$idsatuandefault."_".$idsatuanconvert);
                $hargajual    = $this->input->post("hargajual_$idsatuanconvert");

                if($rasioconvert!="" && $rasiodefault!="" && $hargajual!=""){
                    $hargajual = valtodb("formatmoney",$hargajual);
                    $rasio     = $rasiodefault/$rasioconvert;

                    // Ambil harga umum dari tabel harga jual khusus product_suplyer
                    $idtypehargaUmum = getIdHargaUmum();
                    $y = $this->db->query(
                        "select harga from {$this->tbl_hargajual} where idtypeharga=? and idbarang=? and isdeleted=0",
                        array($idtypehargaUmum, $idbarang)
                    )->row_array();

                    $hargapersatuan = isset($y["harga"]) ? (float)$y["harga"] : 0;
                    $hargarasio     = $hargapersatuan * $rasio;

                    if($hargajual < $hargarasio){
                        $Sukses = "T";
                        $hjual  = convMoney($hargajual);
                        $Pesan  = "Harga Jual per $satuanconvert : $hjual lebih kecil dari (Harga Jual Normal * rasio) => ( ".convMoney($hargapersatuan)." * ".$rasio." = ".convMoney($hargarasio)." )";
                        break;
                    }else{
                        $new = array();
                        $new["hargajual"]       = $hargajual;
                        $new["idbarang"]        = $idbarang;
                        $new["idsatuandefault"] = $idsatuandefault;
                        $new["idsatuanconvert"] = $idsatuanconvert;
                        $new["rasiodefault"]    = $rasiodefault;
                        $new["rasioconvert"]    = $rasioconvert;
                        $new["rasio"]           = $rasio;
                        $new["isdeleted"]       = 0;

                        $kondisi = $new;
                        unset($kondisi["hargajual"]);
                        unset($kondisi["rasiodefault"]);
                        unset($kondisi["rasioconvert"]);
                        unset($kondisi["rasio"]);

                        $this->db->where($kondisi);
                        $ada = $this->db->get("satuanjual");

                        if($ada->num_rows()==0){
                            $this->db->set('id', 'UUID()', FALSE);
                            $this->db->insert("satuanjual",$new);
                        }else{
                            $dy = $ada->row_array();
                            $idn = $dy["id"];
                            $this->db->where("id",$idn);
                            $this->db->update("satuanjual",$new);
                        }
                    }
                }
            }
        }

        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
            return array('Sukses'=>"T",'Pesan'=>"Gagal simpan satuan jual");
        }

        $this->db->trans_commit();
        return array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
    }

    function saveAkses()
    {
        $idlevel = $this->input->post("idlevel");
        $scope   = $this->input->post("scope");

        $menu = $this->db->query("select id,menu,level as menulevel from menu where scope='$scope' order by id asc")->result_array();
        foreach($menu as $m){
            $idmenu = $m["id"];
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
        return array('Sukses'=>"Y",'Pesan'=>"Berhasil");
    }

    function saveM7($master,$items)
    {
        $this->db->trans_begin();

        $id_name   = $master['id_name'];
        $id        = $this->input->post("$id_name");
        $action    = $this->input->post('action');
        $tabel     = $master['tabel'];
        $data      = array();
        $fieldunik = array();

        foreach ($items as $k) {
            $field = $k['nm'];
            $value = $this->input->post("$field");
            $jenis = $k['jns'];

            if($jenis=="checkbox"){
                $data[$field] = isset($_POST[$field]) ? "Y" : "T";
            }else{
                $data[$field] = valtodb($jenis,$value);
            }

            if($k['unik']=="Y"){
                $fieldunik[] = array(
                    "kolom" => $field,
                    "label" => $k['label'],
                    "value" => $this->input->post("$field")
                );
            }
        }

        if($action=="add"){
            $data["idjenis"]   = "1";
            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
            $data["num"]       = $k["maxnum"];
            $data['isdeleted'] = 0;
            $data['useri']     = $this->session->userdata("username");
            $data['iduseri']   = $this->session->userdata("iduser");
            $data['created']   = date('Y-m-d H:i:s');
        }elseif($action=="edit"){
            $data['usere']    = $this->session->userdata("username");
            $data['idusere']  = $this->session->userdata("iduser");
            $data['modified'] = date('Y-m-d H:i:s');
        }

        $Sukses  = "Y";
        $Pesan   = "";

        foreach ($fieldunik as $e) {
            $kolom  = $e['kolom'];
            $label  = $e['label'];
            $value  = $e['value'];

            $kondisi = ($action=="add") ? "" : " and id<>'$id'";
            $ada = $this->db->query("select $kolom from $tabel where $kolom='$value' and isdeleted=0 $kondisi")->num_rows();

            if($kolom=="kodebarcode"){
                if($value!=""){
                    $Sukses = ($ada>0) ? "T":"Y";
                    $Pesan  = ($Sukses=="T") ? "$label : $value Sudah digunakan":"";
                    if($Sukses=="T"){ break; }
                }
            }else{
                $Sukses = ($ada>0) ? "T":"Y";
                $Pesan  = ($Sukses=="T") ? "$label : $value Sudah digunakan":"";
                if($Sukses=="T"){ break; }
            }
        }

        if($action=="edit"){
            $dtbarang = $this->db->query("select id,idsatuan from $tabel where id='$id' and isdeleted=0")->row_array();
            if(!empty($dtbarang)){
                $idsatuan    = $this->input->post("idsatuan");
                $idbarang    = $dtbarang["id"];
                $idsatuansbl = $dtbarang["idsatuan"];
                if($idsatuansbl!=$idsatuan){
                    $ad = $this->db->query("select * from t_pembeliandet where idbarang='$idbarang' and idsatuan='$idsatuansbl' and isdeleted=0");
                    if($ad->num_rows()>0){
                        $Sukses = "T";
                        $Pesan  = "Satuan Tidak bisa diubah, sudah ada Pembelian Dengan Satuan sebelumnya, Ubah Satuan Gagal";
                    }
                }
            }
        }

        if($Sukses=="Y"){
            if($action=="add"){
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert($tabel,$data);
            }elseif($action=="edit"){
                $this->db->where("id",$id);
                $this->db->update($tabel,$data);
            }
            $Pesan = "Berhasil";
        }

        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
            return array('Sukses'=>"T",'Pesan'=>"Gagal simpan data");
        }

        $this->db->trans_commit();
        return array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
    }

    function hpsM7($tabelmaster,$syarathapus,$id)
    {
        $Sukses = "Y";
        $this->db->trans_begin();

        $dtakum  = getAkumBarang($id,$this->session->userdata("iddivisi"));
        $s_akhir = $dtakum["s_akhir"];

        if($s_akhir>0){
            $Sukses = "T";
            $Pesan  = "Stok Tidak No, Tidak Bisa Hapus";
        }else{
            $this->db->where("id",$id);
            $this->db->update($tabelmaster, array(
                "isdeleted" => "1",
                "iduserd"   => $this->session->userdata("iduser"),
                "deleted"   => date("Y-m-d H:i:s")
            ));
            $Pesan = "Berhasil";
        }

        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
            return array('Sukses'=>"T",'Pesan'=>"Gagal hapus data");
        }

        $this->db->trans_commit();
        return array('Sukses'=>$Sukses,"Pesan"=>$Pesan);
    }

    public function getType($idkelompok)
    {
        $query = "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as text
                  from m_typebarang a
                  left join m_kategoribarang b on a.idkategori=b.id
                  left join m_kelompokbarang c on b.idkelompokbarang = c.id
                  where a.isdeleted=0 and c.id='$idkelompok'";

        $hasil = $this->db->query($query)->result_array();
        return json_encode($hasil);
    }
}
