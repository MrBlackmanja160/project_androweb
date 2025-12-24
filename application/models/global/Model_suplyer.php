<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_suplyer extends CI_Model{
    var $tabel;
    var $column_order;
    var $column_search;
    var $order;

    function set_variable($tabel,$column_order,$column_search,$order) {
        $this->tabel         = $tabel;
        $this->column_order  = $column_order;
        $this->column_search = $column_search;
        $this->order         = $order;
    }

    private function _get_datatables_query()
    {
        // ===== MODE MASTER SUPPLIER (tabel m_suplyer a) =====
        if (strpos($this->tabel, 'm_suplyer') !== FALSE) {

            $this->db->select('
                a.*,
                k.nama  AS kategori_nama,
                sk.nama AS subkategori_nama
            ');
            $this->db->from($this->tabel); // contoh: "m_suplyer a"

            // JOIN MASTER KATEGORI & SUB KATEGORI
            $this->db->join('m_kategori_suplyer k', 'a.idkategori = k.id', 'left');
            $this->db->join('m_subkategori_suplyer sk', 'a.idsubkategori = sk.id', 'left');

            // hanya data aktif
            $this->db->where('a.isdeleted', 0);
            // baris SEED-USER dipakai hanya sebagai seed kategori (dropdown), jangan ikut tampil di grid
            $this->db->where('a.iduseri <>', 'SEED-USER');

            // proses searching
            $searchValue = '';
            if (isset($_POST['search']) && is_array($_POST['search']) && isset($_POST['search']['value'])) {
                $searchValue = $_POST['search']['value'];
            }

            $i = 0;
            foreach ($this->column_search as $item)
            {
                if (!empty($searchValue))
                {
                    if ($i === 0)
                    {
                        $this->db->group_start();
                        $this->db->like($item, $searchValue);
                    }
                    else
                    {
                        $this->db->or_like($item, $searchValue);
                    }

                    if (count($this->column_search) - 1 == $i)
                        $this->db->group_end();
                }
                $i++;
            }

            // proses order
            if (isset($_POST['order']))
            {
                $colIdx = $_POST['order']['0']['column'];
                $dir    = $_POST['order']['0']['dir'];
                if (isset($this->column_order[$colIdx]) && $this->column_order[$colIdx] !== null) {
                    $this->db->order_by($this->column_order[$colIdx], $dir);
                }
            }
            else if (isset($this->order))
            {
                $order = $this->order;
                $this->db->order_by(key($order), $order[key($order)]);
            }

        } else {
            // ===== MODE LAMA : MASTER BARANG (m_barang a) + STOK + HARGA BELI =====
            $iddivisi = $this->session->userdata("iddivisi");

            $this->db->select("a.*,
                               b.jenisbarang,
                               c.merk,
                               d.kelompokbarang,
                               IFNULL(e.namanya,'') as suplierX,
                               k.nama as brand,
                               IFNULL(i.s_akhir,0) as saldoakhir,
                               IFNULL(e.harga,'') as hargabeliX,
                               f.type,
                               g.satuan,
                               h.kategori");
            $this->db->from($this->tabel);
            $this->db->join("m_jenisbarang b","a.idjenis=b.id","left");
            $this->db->join("m_merkbarang c","a.idmerk=c.id","left");
            $this->db->join("m_kelompokbarang d","a.idkelompok=d.id","left");
            $this->db->join("m_brand k","a.idbrand=k.id","left");
            $this->db->join("m_typebarang f","a.idtype=f.id","left");
            $this->db->join("m_satuanbarang g","a.idsatuan=g.id","left");
            $this->db->join("m_kategoribarang h","a.idkategori=h.id","left");
            $this->db->join("(select a.*,concat(b.kode,' - ',b.nama) as namanya
                              from hargabelibarang a
                              left join m_suplier b on a.idsuplier=b.id
                              where a.ypakai='Y')
                              e","e.idbarang=a.id","left");
            $this->db->join("(select a.* from akum_stok a where a.iddivisi='$iddivisi')
                              i","i.idbarang=a.id","left");

            $this->db->where('a.isdeleted',0);

            $searchValue = '';
            if (isset($_POST['search']) && is_array($_POST['search']) && isset($_POST['search']['value'])) {
                $searchValue = $_POST['search']['value'];
            }

            $i = 0;
            foreach ($this->column_search as $item)
            {
                if (!empty($searchValue))
                {
                    if ($i===0)
                    {
                        $this->db->group_start();
                        $this->db->like($item, $searchValue);
                    }
                    else
                    {
                        $this->db->or_like($item, $searchValue);
                    }

                    if (count($this->column_search) - 1 == $i)
                        $this->db->group_end();
                }
                $i++;
            }

            if (isset($_POST['order']))
            {
                $colIdx = $_POST['order']['0']['column'];
                $dir    = $_POST['order']['0']['dir'];
                if (isset($this->column_order[$colIdx]) && $this->column_order[$colIdx] !== null) {
                    $this->db->order_by($this->column_order[$colIdx], $dir);
                }
            }
            else if (isset($this->order))
            {
                $order = $this->order;
                $this->db->order_by(key($order), $order[key($order)]);
            }
        }
    }

    function get_datatables()
    {
        $this->_get_datatables_query();

        $length = isset($_POST['length']) ? (int)$_POST['length'] : -1;
        $start  = isset($_POST['start'])  ? (int)$_POST['start']  : 0;

        if ($length != -1) {
            $this->db->limit($length, $start);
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

        // kalau pakai alias "a" (m_barang a / m_suplyer a)
        if (strpos($this->tabel, ' ') !== FALSE) {
            $this->db->where('a.isdeleted', 0);
            if (strpos($this->tabel,'m_suplyer') !== FALSE) {
                // exclude baris SEED-USER
                $this->db->where('a.iduseri <>','SEED-USER');
            }
        }

        return $this->db->count_all_results();
    }

    function savehargajual(){
        $this->db->trans_begin();
        $idbarang = $this->input->post("idbarang");  // bisa ID BARANG atau ID SUPLYER
        $Sukses   = "Y";
        $Pesan    = "T";

        // =====================================================
        // DETEKSI: ini ID barang (master produk) atau ID suplyer
        // =====================================================
        $isSupplier = $this->db
            ->where('id', $idbarang)
            ->where('isdeleted', 0)
            ->limit(1)
            ->get('m_suplyer')
            ->num_rows() > 0;

        if ($isSupplier) {
            $tableHarga = 'm_hargajualsuplyer';
            $fieldKey   = 'idsuplyer';
        } else {
            $tableHarga = 'hargajualbarang';
            $fieldKey   = 'idbarang';
        }

        if ($Sukses=="Y"){
            $kk = $this->db->query("select * from m_typeharga where isdeleted=0")->result_array();
            foreach($kk as $k){
                $idtype    = $k["id"];

                $harga = isset($_POST["harga_$idtype"])
                       ? $this->input->post("harga_$idtype")
                       : "0";
                $harga = ($harga == "") ? "0" : valtodb("formatmoney", $harga);

                if($harga=="0"){
                    continue;
                }

                $new = array();
                $new[$fieldKey]      = $idbarang;
                $new["idtypeharga"]  = $idtype;
                $new["harga"]        = $harga;

                $cek = $this->db->query("
                    SELECT id 
                    FROM $tableHarga 
                    WHERE idtypeharga = '$idtype' 
                      AND $fieldKey   = '$idbarang'
                      AND isdeleted   = 0
                ")->num_rows();

                if($cek == 0){
                    $this->db->set('id', 'UUID()', FALSE);
                    $this->db->insert($tableHarga, $new);
                }else{
                    $this->db->where(array(
                        "idtypeharga" => $idtype,
                        $fieldKey     => $idbarang
                    ));
                    $this->db->update($tableHarga, $new);
                }
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $Sukses = "T";
            $Pesan  = "Gagal simpan harga jual";
        } else {
            $this->db->trans_commit();
        }

        return array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
    }

    function savelimit(){
        $this->db->trans_begin();
        $idbarang = $this->input->post("idbarang");
        $Sukses   = "Y";
        $Pesan    = "T";

        if($Sukses=="Y"){
            $kk = $this->db->query("select * from divisi where isdeleted=0 and idjenis=2")->result_array();
            foreach($kk as $k){
                $iddivisi  = $k["id"];
                $limitstok = isset($_POST["limitstok_$iddivisi"]) ? $this->input->post("limitstok_$iddivisi") : "0";
                $limitstok = ($limitstok == "") ? "0" : valtodb("formatmoney", $limitstok);

                if($limitstok!="0"){
                    $new["idbarang"] = $idbarang;
                    $new["iddivisi"] = $iddivisi;
                    $new["limit"]    = $limitstok;

                    $cek = $this->db->query("select id from limitstok where iddivisi='$iddivisi' and idbarang='$idbarang'")->num_rows();
                    if($cek == 0){
                        $this->db->set('id', 'UUID()', FALSE);
                        $this->db->insert("limitstok",$new);
                    }else{
                        $this->db->where(array("iddivisi"=> $iddivisi,"idbarang"=>$idbarang));
                        $this->db->update("limitstok",$new);
                    }
                }
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $Sukses = "T";
            $Pesan  = "Gagal simpan limit";
        } else {
            $this->db->trans_commit();
        }

        return array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
    }

    function savesatuanjual(){
        $this->db->trans_begin();
        $idbarang        = $this->input->post("idbarang");
        $idsatuandefault = $this->input->post("idsatuandefault");
        $Sukses          = "Y";
        $Pesan           = "T";

        $isSupplier = $this->db
            ->where('id', $idbarang)
            ->where('isdeleted', 0)
            ->limit(1)
            ->get('m_suplyer')
            ->num_rows() > 0;

        if($Sukses=="Y"){
            $kk = $this->db->query("select * from m_satuanbarang where isdeleted=0 and id<>'$idsatuandefault'")->result_array();

            foreach($kk as $k){
                $idsatuanconvert = $k["id"];
                $satuanconvert   = $k["satuan"];

                $rasioconvert = $this->input->post("satuanconvert_$idsatuanconvert");
                $rasiodefault = $this->input->post("satuandefault_$idsatuandefault"."_".$idsatuanconvert);
                $hargajual    = $this->input->post("hargajual_$idsatuanconvert");

                if($rasioconvert!="" && $rasiodefault!="" && $hargajual!=""){
                    $new       = array();
                    $hargajual = valtodb("formatmoney",$hargajual);

                    $rasioconvert_num = (float)$rasioconvert;
                    $rasiodefault_num = (float)$rasiodefault;

                    if ($rasioconvert_num <= 0 || $rasiodefault_num <= 0) {
                        continue;
                    }

                    $rasio = $rasiodefault_num / $rasioconvert_num;

                    $idtypehargaUmum = getIdHargaUmum();
                    $hargapersatuan  = 0;

                    if ($isSupplier) {
                        $y = $this->db->query("
                            SELECT harga 
                            FROM m_hargajualsuplyer
                            WHERE idtypeharga = ?
                              AND idsuplyer   = ?
                              AND isdeleted   = 0
                            LIMIT 1
                        ", array($idtypehargaUmum, $idbarang))->row_array();
                        $hargapersatuan = isset($y["harga"]) ? (float)$y["harga"] : 0;
                    } else {
                        $y = $this->db->query("
                            SELECT harga 
                            FROM hargajualbarang
                            WHERE idtypeharga = ?
                              AND idbarang   = ?
                              AND isdeleted  = 0
                            LIMIT 1
                        ", array($idtypehargaUmum, $idbarang))->row_array();
                        $hargapersatuan = isset($y["harga"]) ? (float)$y["harga"] : 0;
                    }

                    if ($hargapersatuan > 0 && $rasio > 0) {
                        $hargarasio = $hargapersatuan * $rasio;
                        if($hargajual > $hargarasio){
                            $Sukses = "T";
                            $hjual  = convMoney($hargajual);
                            $Pesan  = "Harga Jual per $satuanconvert : $hjual lebih besar dari "
                                     ."Harga maksimum (Harga Satuan × rasio) => ( "
                                     .convMoney($hargapersatuan)." × ".$rasio." = "
                                     .convMoney($hargarasio)." )";
                            break;
                        }
                    }

                    if($Sukses=="Y"){
                        $new["hargajual"]       = $hargajual;
                        $new["idbarang"]        = $idbarang;
                        $new["idsatuandefault"] = $idsatuandefault;
                        $new["idsatuanconvert"] = $idsatuanconvert;
                        $new["rasiodefault"]    = $rasiodefault_num;
                        $new["rasioconvert"]    = $rasioconvert_num;
                        $new["rasio"]           = $rasio;
                        $new["isdeleted"]       = 0;

                        $kondisi = $new;
                        unset($kondisi["hargajual"], $kondisi["rasiodefault"], $kondisi["rasioconvert"], $kondisi["rasio"]);

                        $this->db->where($kondisi);
                        $ada = $this->db->get("satuanjual");

                        if($ada->num_rows()==0){
                            $this->db->set('id', 'UUID()', FALSE);
                            $this->db->insert("satuanjual",$new);
                        }else{
                            $dy  = $ada->row_array();
                            $idn = $dy["id"];
                            $this->db->where("id",$idn);
                            $this->db->update("satuanjual",$new);
                        }
                    }
                }
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $Sukses = "T";
            if ($Pesan === "") $Pesan = "Gagal simpan satuan jual";
        } else {
            $this->db->trans_commit();
        }

        return array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
    }

    function saveAkses(){
        $idlevel = $this->input->post("idlevel");
        $scope   = $this->input->post("scope");
        $menu    = $this->db->query("select id,menu,level as menulevel from menu where scope='$scope' order by id asc")->result_array();
        foreach($menu as $m){
            $idmenu = $m["id"];
            $data   = array(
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

    function saveM7($master,$items){
        $this->db->trans_begin();

        $id_name   = $master['id_name'];
        $id        = $this->input->post("$id_name");
        $action    = $this->input->post('action');
        $tabel     = $master['tabel'];

        $isSupplierTable = (strpos($tabel,'m_suplyer') !== FALSE);

        $data      = [];
        $fieldunik = [];

        // inisialisasi value per kolom dan cek unik data
        foreach ($items as $k) {
            $field = $k['nm'];
            $value = $this->input->post("$field");
            $jenis = $k['jns'];

            if($jenis=="checkbox"){
                $data[$field] = isset($_POST[$field]) ? "Y" : "T";
            }else{
                $jenis_db     = ($jenis == "selcustomquery") ? "text" : $jenis;
                $data[$field] = valtodb($jenis_db,$value);
            }

            $unik  = $k['unik'];
            $label = $k['label'];
            if($unik=="Y"){
                $dt['kolom'] = $field;
                $dt['label'] = $label;
                $dt['value'] = $this->input->post("$field");
                $fieldunik[] = $dt;
            }
        }

        $Sukses = "Y";
        $Pesan  = "";

        // KHUSUS TABEL m_suplyer:
        if ($isSupplierTable) {

            // sinkron nama kategori dari master m_kategori_suplyer
            if (isset($data['idkategori']) && $data['idkategori'] !== '') {
                $rowKat = $this->db
                    ->select('nama')
                    ->from('m_kategori_suplyer')
                    ->where('id', $data['idkategori'])
                    ->where('isdeleted', 0)
                    ->limit(1)
                    ->get()
                    ->row_array();

                if ($rowKat) {
                    $data['kategori'] = $rowKat['nama'];
                }
            }

            // sinkron nama sub kategori dari master m_subkategori_suplyer
            if (isset($data['idsubkategori']) && $data['idsubkategori'] !== '') {
                $rowSub = $this->db
                    ->select('nama')
                    ->from('m_subkategori_suplyer')
                    ->where('id', $data['idsubkategori'])
                    ->where('isdeleted', 0)
                    ->limit(1)
                    ->get()
                    ->row_array();

                if ($rowSub) {
                    $data['sub_kategori'] = $rowSub['nama'];
                } else {
                    $data['sub_kategori'] = '';
                }
            } else {
                $data['sub_kategori'] = '';
            }

            if (!isset($data['status_aktif']) || trim($data['status_aktif']) === '') {
                $data['status_aktif'] = 'Aktif';
            }

            // =====================================================
            // KODE SUPPLIER PT (WAJIB FORMAT SUP + 3 HURUF):
            // - input lama seperti PT001 otomatis DIABAIKAN & digenerate baru
            // - add: auto generate bila kosong / tidak valid / duplikat
            // - edit: jika diisi harus valid & tidak duplikat (kecuali dirinya sendiri)
            // =====================================================
            $kptRaw = isset($data['kode_supplier_pt']) ? $data['kode_supplier_pt'] : '';
            $kpt    = $this->normalizeKodeSupplierPt($kptRaw);

            if ($action == "add") {
                if ($kpt === '' || !$this->isValidKodeSupplierPt($kpt) || $this->kodeSupplierPtExists($kpt)) {
                    $data['kode_supplier_pt'] = $this->generateKodeSupplierPt();
                } else {
                    $data['kode_supplier_pt'] = $kpt;
                }
            } else {
                if (isset($data['kode_supplier_pt'])) {
                    if ($kpt === '') {
                        $data['kode_supplier_pt'] = '';
                    } else if (!$this->isValidKodeSupplierPt($kpt)) {
                        $Sukses = "T";
                        $Pesan  = "Kode Supplier PT harus format SUP + 3 huruf (contoh: SUPAAA).";
                    } else if ($this->kodeSupplierPtExists($kpt, $id)) {
                        $Sukses = "T";
                        $Pesan  = "Kode Supplier PT : $kpt sudah digunakan.";
                    } else {
                        $data['kode_supplier_pt'] = $kpt;
                    }
                }
            }
        }

        // auto kode "kode" untuk m_suplyer saat add
        if ($Sukses=="Y" && $isSupplierTable && $action=="add") {

            $kodeInput = isset($data['kode']) ? trim($data['kode']) : '';

            if ($kodeInput === '') {
                $kodeFinal = $this->generateKodeSupplier();
            } else {
                $kodeFinal = $kodeInput;
            }

            $data["kode"] = $kodeFinal;

            foreach ($fieldunik as &$fu) {
                if ($fu['kolom'] == 'kode') {
                    $fu['value'] = $kodeFinal;
                    break;
                }
            }
            unset($fu);

            foreach ($fieldunik as &$fu2) {
                if ($fu2['kolom'] == 'kode_supplier_pt') {
                    $fu2['value'] = isset($data['kode_supplier_pt']) ? $data['kode_supplier_pt'] : '';
                    break;
                }
            }
            unset($fu2);
        }

        if($Sukses=="Y"){
            if($action=="add"){
                if (!$isSupplierTable) {
                    $data["idjenis"] = "1";
                }

                $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
                $data["num"]        = $k["maxnum"];
                $data['isdeleted']  = 0;
                $data['useri']      = $this->session->userdata("username");
                $data['iduseri']    = $this->session->userdata("iduser");
                $data['created']    = date('Y-m-d H:i:s');

            }elseif($action=="edit"){
                $data['usere']    = $this->session->userdata("username");
                $data['idusere']  = $this->session->userdata("iduser");
                $data['modified'] = date('Y-m-d H:i:s');
            }

            // cek data unik (kode, dll)
            foreach ($fieldunik as $e) {
                $kolom  = $e['kolom'];
                $label  = $e['label'];
                $value  = $e['value'];

                if (trim($value) === '') {
                    continue;
                }

                $kondisi = ($action=="add") ? "" : " and id<>'$id'";
                $ada     = $this->db->query("select $kolom from $tabel where $kolom='$value' and isdeleted=0 $kondisi")->num_rows();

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

            // cek perubahan satuan default HANYA untuk tabel barang (bukan m_suplyer)
            if($Sukses=="Y" && !$isSupplierTable && $action=="edit"){
                $dtbarang    = barangShowOne($id);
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

                if ($isSupplierTable) {
                    $rowUuid = $this->db->query("SELECT UUID() AS uuid")->row_array();
                    $uuid    = $rowUuid['uuid'];

                    $data['id']       = $uuid;
                    $data['idbarang'] = $uuid;

                    // =====================================================
                    // RETRY jika bentrok UNIQUE kode_supplier_pt (race / input lama)
                    // =====================================================
                    $ok  = false;
                    $err = array('code'=>0,'message'=>'');

                    for ($i=0; $i<30; $i++){
                        $ok = $this->db->insert($tabel, $data);
                        if ($ok) break;

                        $err = $this->db->error();

                        // 1062 duplicate entry
                        if ((int)$err['code'] === 1062 && strpos($err['message'], 'uq_kode_supplier_pt') !== false) {
                            $data['kode_supplier_pt'] = $this->generateKodeSupplierPt();
                            continue;
                        }

                        // error lain -> stop
                        break;
                    }

                    if (!$ok){
                        $Sukses = "T";
                        $Pesan  = "Gagal simpan data (DB): ".$err['message'];
                    }

                } else {
                    $this->db->set('id', 'UUID()', FALSE);
                    $this->db->insert($tabel, $data);
                }

            }elseif($action=="edit"){
                $this->db->where("id",$id);
                $this->db->update($tabel,$data);
            }

            if ($Sukses=="Y"){
                $Pesan = "Berhasil";
            }
        }

        if ($this->db->trans_status() === FALSE || $Sukses=="T") {
            $this->db->trans_rollback();
            if ($Pesan === "") $Pesan = "Gagal simpan data";
        } else {
            $this->db->trans_commit();
        }

        return array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
    }

    function hpsM7($tabelmaster,$syarathapus,$id){
        $Sukses = "Y";
        $Pesan  = "";
        $this->db->trans_begin();

        if (strpos($tabelmaster,'m_suplyer') === FALSE) {
            $dtakum  = getAkumBarang($id,$this->session->userdata("iddivisi"));
            $s_akhir = $dtakum["s_akhir"];

            if($s_akhir>0){
                $Sukses = "T";
                $Pesan  = "Stok Tidak No, Tidak Bisa Hapus";
            }
        }

        if($Sukses=="Y"){
            $this->db->where("id",$id);
            $this->db->update("$tabelmaster",array(
                "isdeleted" => "1",
                "iduserd"   => $this->session->userdata("iduser"),
                "deleted"   => date("Y-m-d H:i:s")
            ));
            $Pesan = "Berhasil";
        }

        if ($this->db->trans_status() === FALSE || $Sukses=="T") {
            $this->db->trans_rollback();
            if ($Pesan === "") $Pesan = "Gagal hapus data";
        } else {
            $this->db->trans_commit();
        }

        return array('Sukses'=>$Sukses,"Pesan"=>$Pesan);
    }

    private function generateKodeSupplier()
    {
        $prefix = 'SU';

        $row = $this->db->query("
            SELECT MAX(SUBSTRING(kode, 3, 3)) AS max_suffix
            FROM m_suplyer
            WHERE isdeleted = 0
            AND iduseri <> 'SEED-USER'
            AND kode LIKE '".$prefix."___'
            AND CHAR_LENGTH(kode) = 5
        ")->row_array();

        $max = isset($row['max_suffix']) ? strtoupper($row['max_suffix']) : null;

        if (!$max || strlen($max) != 3) {
            return $prefix . 'AAA';
        }

        $c1 = ord($max[0]);
        $c2 = ord($max[1]);
        $c3 = ord($max[2]);

        if ($c1 < 65 || $c1 > 90 || $c2 < 65 || $c2 > 90 || $c3 < 65 || $c3 > 90) {
            return $prefix . 'AAA';
        }

        $c3++;
        if ($c3 > 90) {
            $c3 = 65;
            $c2++;
            if ($c2 > 90) {
                $c2 = 65;
                $c1++;
            }
        }

        if ($c1 > 90) {
            $row2 = $this->db->query("
                SELECT IFNULL(MAX(CAST(SUBSTRING(kode, 3) AS UNSIGNED)), 0) AS maxnum
                FROM m_suplyer
                WHERE isdeleted = 0
                AND iduseri <> 'SEED-USER'
                AND kode LIKE '".$prefix."%'
            ")->row_array();
            $next = intval($row2['maxnum']) + 1;
            return $prefix . $next;
        }

        return $prefix . chr($c1) . chr($c2) . chr($c3);
    }

    // ==========================================
    // KODE SUPPLIER PT: SUP + 3 HURUF (SUPAAA..SUPZZZ) berurutan
    // ==========================================
    private function generateKodeSupplierPt()
    {
        $prefix = 'SUP';

        $row = $this->db->query("
            SELECT MAX(SUBSTRING(kode_supplier_pt, 4, 3)) AS max_suffix
            FROM m_suplyer
            WHERE isdeleted = 0
              AND kode_supplier_pt IS NOT NULL
              AND kode_supplier_pt <> ''
              AND kode_supplier_pt LIKE '".$prefix."___'
              AND CHAR_LENGTH(kode_supplier_pt) = 6
        ")->row_array();

        $max = isset($row['max_suffix']) ? strtoupper($row['max_suffix']) : null;

        if (!$max || strlen($max) != 3) {
            return $prefix . 'AAA';
        }

        $c1 = ord($max[0]);
        $c2 = ord($max[1]);
        $c3 = ord($max[2]);

        if ($c1 < 65 || $c1 > 90 || $c2 < 65 || $c2 > 90 || $c3 < 65 || $c3 > 90) {
            return $prefix . 'AAA';
        }

        $c3++;
        if ($c3 > 90) {
            $c3 = 65;
            $c2++;
            if ($c2 > 90) {
                $c2 = 65;
                $c1++;
            }
        }

        if ($c1 > 90) {
            // overflow ZZZ: fallback random tetap 6 char, DB unique yang jaga
            for ($i = 0; $i < 200; $i++) {
                $suffix = chr(random_int(65, 90)) . chr(random_int(65, 90)) . chr(random_int(65, 90));
                $kode   = $prefix . $suffix;
                if (!$this->kodeSupplierPtExists($kode)) {
                    return $kode;
                }
            }
            return $prefix . 'ZZZ';
        }

        return $prefix . chr($c1) . chr($c2) . chr($c3);
    }

    // ==============================
    // Helper validasi & normalisasi
    // ==============================
    private function normalizeKodeSupplierPt($val)
    {
        $val = trim((string)$val);
        $val = strtoupper($val);
        $val = str_replace(' ', '', $val);
        return $val;
    }

    private function isValidKodeSupplierPt($kode)
    {
        return (bool)preg_match('/^SUP[A-Z]{3}$/', (string)$kode);
    }

    private function kodeSupplierPtExists($kode, $excludeId = null)
    {
        if ($kode === '') return false;

        $this->db->from('m_suplyer');
        $this->db->where('kode_supplier_pt', $kode);

        if ($excludeId !== null && $excludeId !== '') {
            $this->db->where('id <>', $excludeId);
        }

        $this->db->limit(1);
        return $this->db->count_all_results() > 0;
    }

    // ==========================================
    // FUNGSI PUBLIK AGAR CONTROLLER BISA AKSES
    // ==========================================
    public function generateKodeSupplierPublic()
    {
        return $this->generateKodeSupplier();
    }

    public function generateKodeSupplierPtPublic()
    {
        return $this->generateKodeSupplierPt();
    }

    public function getKategoriSuplyer($term = '')
    {
        $hasil = array();
        $this->db->select('nama AS kategori');
        $this->db->from('m_kategori_suplyer');
        $this->db->where('isdeleted', 0);
        if ($term !== '') {
            $this->db->like('nama', $term);
        }
        $this->db->order_by('nama', 'asc');
        $masterRows = $this->db->get()->result_array();

        $this->db->select('DISTINCT kategori');
        $this->db->from('m_suplyer');
        $this->db->where('isdeleted', 0);
        $this->db->where("kategori <>", "");
        if ($term !== '') {
            $this->db->like('kategori', $term);
        }
        $this->db->order_by('kategori', 'asc');
        $supRows = $this->db->get()->result_array();

        $seen = array();

        foreach ($masterRows as $r) {
            $kat = trim($r['kategori']);
            if ($kat === '' || isset($seen[$kat])) continue;
            $seen[$kat] = true;
            $hasil[] = array('id' => $kat, 'text' => $kat);
        }

        foreach ($supRows as $r) {
            $kat = trim($r['kategori']);
            if ($kat === '' || isset($seen[$kat])) continue;
            $seen[$kat] = true;
            $hasil[] = array('id' => $kat, 'text' => $kat);
        }

        return $hasil;
    }

    public function getType($idkelompok){
        $query = "select a.id,
                         concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as text
                  from m_typebarang a
                  left join m_kategoribarang b
                    on a.idkategori=b.id
                  left join m_kelompokbarang c
                    on b.idkelompokbarang = c.id
                  where a.isdeleted=0 and c.id='$idkelompok'";

        return $this->db->query($query)->result_array();
    }

    public function get_all_kategori_map()
    {
        $query = $this->db->query("SELECT id, UPPER(nama) as nama FROM m_kategori_suplyer WHERE isdeleted=0");
        $result = $query->result_array();
        return array_column($result, 'id', 'nama');
    }

    public function get_all_subkategori_map()
    {
        $query = $this->db->query("SELECT id, idkategori, UPPER(nama) as nama FROM m_subkategori_suplyer WHERE isdeleted=0");
        $result = $query->result_array();

        $map = [];
        foreach($result as $row){
            $map[$row['idkategori']][$row['nama']] = $row['id'];
        }
        return $map;
    }

    public function insert_batch_suplyer($data_batch)
    {
        if (count($data_batch) > 0) {
            return $this->db->insert_batch('m_suplyer', $data_batch);
        }
        return false;
    }
}
