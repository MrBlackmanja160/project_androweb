<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Suplyer extends CI_Controller
{
    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     * http://example.com/index.php/welcome
     * - or -
     * http://example.com/index.php/welcome/index
     * - or -
     * http://example.com/index.php/welcome/index
     * - or -
     * Since this controller is set as the default controller in
     * config/routes.php, it's displayed at http://example.com/
     *
     * So any other public methods not prefixed with an underscore will
     * map to /index.php/welcome/<method_name>
     * @see https://codeigniter.com/user_guide/general/urls.html
     */

    public $master;
    public $lastversion;
    public $ie_items;
    public $column_order;
    public $column_search;
    public $order;
    public $tabel;
    public $folderview;
    public $things;
    public $scope;
    public $isglobal;

    // konfigurasi file template & nama file export Excel Suplyer
    public $file_template_suplyer; // path absolut template Excel
    public $file_output_suplyer;   // base nama file hasil download (tanpa timestamp & ekstensi)

    public function __construct()
    {
        parent::__construct();

        chek_session();
        //Standard Tabel , ada kolum userI varchar(20),created datetime,userE varchar(),modified datetime,HPS int

        $hs         = $this->uri->segment(1);
        $controller = $this->uri->segment(2);
        $z          = $this->db->query("select id from menu where anc='$controller' and scope='$hs' and isdeleted=0")->row_array();
        $idmenu     = $z["id"];

        $p = $this->db->query("select a.parent,
                                      a.menu,
                                      b.id,
                                      b.menu as menuparent 
                               from menu a 
                               left join menu b 
                                 on a.parent=b.id
                               where a.id='$idmenu'")->row_array();

        $idlevel = $this->session->userdata("idlevel");
        $query2  = "select a.add,a.edit,a.delete,a.print 
                    from detailakses a 
                    where a.idmenu='$idmenu' and a.idlevel='$idlevel'";
        $akses   = $this->db->query($query2)->row_array();

        $iduser          = $this->session->userdata("iduser");
        $temp_idcheckin  = checkTempIdLog($iduser);
        $infoLog         = infoLog($temp_idcheckin,$iduser);
        $status_check_in = $infoLog["status_check_in"];

        //set manualy
        $this->scope       = "hq";
        $this->lastversion = getLastVersion();
        $this->isglobal    = "Y";

        // KONFIGURASI FILE TEMPLATE & OUTPUT EXCEL SUPLYER
        $this->file_template_suplyer = FCPATH . 'excel/template/Laporansuplyer_template.xlsx';
        $this->file_output_suplyer   = 'Laporansuplyer';

        $this->load->model('global/Model_suplyer');

        $this->folderview = ($this->isglobal == "Y") ? "global/suplyer" : $this->scope . "/suplyer";
        $this->things     = "Suplyer";

        $this->master = array(
            "company_id"       => COMPANY_ID,
            "iduser"           => $this->session->userdata("iduser"),
            "scope"            => $this->scope,
            "leveluser"        => $this->session->userdata("level"),
            "idmenu"           => $idmenu,
            "menuparent"       => $p["menuparent"],
            "menu"             => $p["menu"],
            "yAdd"             => isset($akses["add"]) ? $akses["add"] : "T",
            "yEdit"            => isset($akses["edit"]) ? $akses["edit"] : "T",
            "yDelete"          => isset($akses["delete"]) ? $akses["delete"] : "T",
            "yPrint"           => isset($akses["print"]) ? $akses["print"] : "T",
            "id_form"          => "formM7",   // form input edit
            "tabel"            => "m_suplyer",
            "id_name"          => "idM7",     // id data per row
            "kolom"            => 2,          // jml kolom saat di form inputan
            "judul"            => "Master " . $this->things, // Judul Tabel
            "controller"       => $controller, // Nama Kontroller
            "btnSubmitID"      => "btM7",     // id Button submit di Form Input Edit
            "addbtn"           => "addM7",    // id Button Add
            "edtbtn"           => "edtM7",
            "hpsbtn"           => "hpsM7",
            "tbl"              => "tabelM7",  // id data tabel
            "control2"         => "ieM7",     //nama fungsi di Kontroller untuk Input Edit
            "con_save"         => "saveM7",
            "con_hapus"        => "hpsM7",
            "con_detail"       => "detailM7",
            "body"             => "bodyM7",   // div untuk mengisi data di modal
            "modal"            => "modalM7",  // nama modal
            "bread"            => array(      // bread
                array(
                    'caption'   => 'Home',
                    'sparepart' => 'Dashboard',
                    'href'      => 'Y'
                ),
                array(
                    'caption'   => 'Master',
                    'sparepart' => "Master",
                    'href'      => 'Y'
                ),
                array(
                    'caption'   => $this->things,
                    'sparepart' => '',
                    'href'      => 'T'
                ),
            ),
            "forload"          => "masterM7", // untuk load / refresh data
            "panelBody"        => "datatabelM7", // namapanel
            "idTabel"          => "data-table",  // id tabel

            // ==========================================================
            // DIUBAH: kolom "Kode Supplier PT" DIHILANGKAN dari grid
            // ==========================================================
            "tampilkolom"      => array(
                "#",
                "Action",
                "Kode Supplier",
                "Nama Supplier",
                "Kategori",
                "Sub Kategori",
                "Alamat Lengkap",
                "Kondisi Pengiriman",
                "Foto Produk",
                "Contact Person",
                "Keterangan"
            ),

            "tampil_detail"    => array(
                "col_md" => array("", "", "", ""), // panjang kolom =>total 12
                "gaya"   => array("", "", "", ""),
                "query"  => array("","","",""),
                "kolom"  => array(
                    array(""),
                    array(""),
                    array(""),
                    array("")
                ),
                "data"   => array(
                    array(""),
                    array(""),
                    array(""),
                    array(""),
                ),
            ),
            "status_check_in"  => $infoLog["status_check_in"],
            "idtoko"           => $infoLog["idtoko"],
            "typeToko"         => $infoLog["typeToko"],
            "idsales_asdivisi" => $iduser,
            "base_url"         => base_url(),
            "syarathapus"      => array(), //bisa beberapa tabel.
        );

        //variable for model (Datatable config master suplyer)
        $this->tabel = "m_suplyer a";

        // ==========================================================
        // DIUBAH: a.kode_supplier_pt DIHILANGKAN dari order/search
        // ==========================================================
        $this->column_order = array(
            null,
            null,
            "a.kode",            // Kode Supplier
            "a.nama_supplier",   // Nama Supplier
            "k.nama",            // Kategori
            "sk.nama",           // Sub Kategori
            "a.alamat",
            "a.kondisi_pengiriman",
            "a.foto_produk",
            "a.telepon",
            "a.keterangan"
        );
        $this->column_search = array(
            "a.kode",
            "a.nama_supplier",
            "k.nama",
            "sk.nama",
            "a.alamat",
            "a.kondisi_pengiriman",
            "a.foto_produk",
            "a.telepon",
            "a.keterangan"
        );
        $this->order = array("a.kode" => "asc");

        $this->ie_items = array(
            array(
                "nm"        => "kode",
                "label"     => "Kode Supplier (Auto / Manual)",
                "maxlength" => 5,
                "jns"       => "text",
                "readonly"  => false,
                "unik"      => "Y",
                "required"  => "T"
            ),
            // NAMA SUPPLIER (UTAMA)
            array(
                "nm"        => "nama_supplier", // Nama field sesuai DB
                "label"     => "Nama Supplier",
                "maxlength" => 200,
                "jns"       => "text",
                "readonly"  => false,
                "unik"      => "T",
                "required"  => "Y"
            ),
            // KATEGORI
            array(
                "nm"        => "idkategori",
                "label"     => "Kategori",
                "maxlength" => 50,
                "jns"       => "selcustomquery",
                "readonly"  => false,
                "customquery" => "
                    SELECT 
                        id,
                        nama AS text
                    FROM m_kategori_suplyer
                    WHERE isdeleted = 0
                    ORDER BY nama ASC
                ",
                "base_kolom" => "text",
                "base_tabel" => "m_kategori_suplyer",
                "unik"       => "T",
                "required"   => "T"
            ),
            // SUB KATEGORI
            array(
                "nm"        => "idsubkategori",
                "label"     => "Sub Kategori",
                "maxlength" => 50,
                "jns"       => "selcustomquery",
                "readonly"  => false,
                "customquery" => "
                    SELECT 
                        id,
                        nama AS text
                    FROM m_subkategori_suplyer
                    WHERE isdeleted = 0
                    ORDER BY nama ASC
                ",
                "base_kolom" => "text",
                "base_tabel" => "m_subkategori_suplyer",
                "unik"       => "T",
                "required"   => "T"
            ),
            array(
                "nm"        => "alamat",
                "label"     => "Alamat Lengkap",
                "maxlength" => 255,
                "jns"       => "text",
                "readonly"  => false,
                "unik"      => "T",
                "required"  => "T"
            ),
            array(
                "nm"        => "kondisi_pengiriman",
                "label"     => "Kondisi Pengiriman",
                "maxlength" => 100,
                "jns"       => "text",
                "readonly"  => false,
                "unik"      => "T",
                "required"  => "T"
            ),
            array(
                "nm"        => "telepon",
                "label"     => "Contact Person",
                "maxlength" => 50,
                "jns"       => "text",
                "readonly"  => false,
                "unik"      => "T",
                "required"  => "T"
            ),
            array(
                "nm"        => "keterangan",
                "label"     => "Keterangan",
                "maxlength" => 255,
                "jns"       => "text",
                "readonly"  => false,
                "unik"      => "T",
                "required"  => "T"
            ),
            array(
                "nm"        => "foto_produk",
                "label"     => "Foto Produk",
                "maxlength" => 3,
                "jns"       => "croppie",
                "readonly"  => false,
                "croppie"   => array(
                    "judul"       => "Upload Foto Produk",
                    "tipe"        => "CropFoto",
                    "catatan"     => "",
                    "folderimage" => "assets/images",
                    "image_id"    => "showpreview_suplyer",
                    "data"        => array(
                        "camera"        => true,
                        "div_id"        => "uploadprofil_suplyer",
                        "input_id"      => "uploadimage_suplyer",
                        "imagebase64"   => "imagebase64",
                        "btnupload"     => "btnupload_suplyer",
                        "formupload"    => "formcinta",
                        "type"          => "square",
                        "viewport"      => array("width" => "200", "height" => "200"),
                        "boundary"      => array("width" => "210", "height" => "210"),
                        "control"       => "Tools",
                        "modal_id"      => "modalcroppie_suplyer",
                        "modal_body"    => "modal_body_suplyer",
                        "image_id"      => "showpreview_suplyer",
                    )
                ),
                "unik"      => "T",
                "required"  => "T"
            ),

            // ==========================================================
            // DIUBAH: field "kode_supplier_pt" DIHILANGKAN dari FORM (UI)
            // Catatan: field ini tetap bisa tersimpan/di-generate oleh Model.
            // ==========================================================
        );
    }

    /**
     * generateKodeSuplyer DIHAPUS.
     * Sekarang logic ada di Model: $this->Model_suplyer->generateKodeSupplierPublic()
     */

    /**
     * generateKodeSupplierPt (DIKONSOLIDASI)
     * Format mengikuti Model (contoh: SUPAAA).
     * - Dipakai untuk utility isi data lama bila diperlukan.
     * - Unik dijaga oleh validasi/unique di model/DB.
     */
    public function generateKodeSupplierPtPublic()
    {
        return $this->Model_suplyer->generateKodeSupplierPtPublic();
    }

    public function createKodeSupplierPt()
    {
        // Utility: isi kode_supplier_pt untuk data lama yang masih kosong
        $rows = $this->db->query("
            SELECT id
            FROM m_suplyer
            WHERE isdeleted = 0
              AND (kode_supplier_pt IS NULL OR kode_supplier_pt = '')
            ORDER BY created ASC
        ")->result_array();

        foreach ($rows as $r) {
            $id  = $r["id"];
            $kpt = $this->Model_suplyer->generateKodeSupplierPtPublic();

            $this->db->where('id', $id);
            $this->db->update('m_suplyer', array(
                'kode_supplier_pt' => $kpt,
                'usere'            => $this->session->userdata("username"),
                'idusere'          => $this->session->userdata("iduser"),
                'modified'         => date('Y-m-d H:i:s')
            ));

            echo "ID: {$id} -> {$kpt} <br>";
        }
    }

    public function createQrCode()
    {
        $ko = $this->db->query("select kode from m_barang where isdeleted=0")->result_array();

        foreach ($ko as $k) {
            $kode = $k["kode"];
            qrcodemake($kode);
            echo "$kode sdh dibuat <br>";
        }
    }

    public function downloadTemplate()
    {
        // Download TEMPLATE UPLOAD SUPLYER
        $this->load->helper('download');
        $pathTemplate = './excel/templateuploadsuplyer.xlsx';
        if (!file_exists($pathTemplate)) {
            $data = "Template upload Suplyer belum tersedia. Silakan hubungi admin.";
            force_download("TEMPLATE_SUPLYER_TIDAK_DITEMUKAN.txt", $data);
            return;
        }

        $data = file_get_contents($pathTemplate);
        force_download("Template Upload Suplyer.xlsx", $data);
    }

public function uploadexcel()
{
    //link for phpspreadsheet --> https://www.warungbelajar.com/membuat-laporan-excel-dengan-phpspreadsheet-di-codeigniter.html

    $Sukses = "Y";
    $Pesan  = "";

    // =========================
    // VALIDASI FILE UPLOAD
    // =========================
    if (!isset($_FILES["file"]) || empty($_FILES["file"]["name"])) {
        $hasil = array('Sukses' => "T", 'Pesan' => "File upload tidak ditemukan");
        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    if (!empty($_FILES["file"]["error"])) {
        $hasil = array('Sukses' => "T", 'Pesan' => "Upload gagal (error code: " . $_FILES["file"]["error"] . ")");
        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    $fileName  = $_FILES["file"]["name"];
    $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $fileTemp  = $_FILES["file"]["tmp_name"];
    $fileType  = $_FILES["file"]["type"];
    $fileSize  = $_FILES["file"]["size"];

    // allow xlsx/xls/csv
    $allowedExt = array("xlsx", "xls", "csv");
    if (!in_array($extension, $allowedExt, true)) {
        $hasil = array('Sukses' => "T", 'Pesan' => "Format file tidak didukung. Gunakan: xlsx/xls/csv");
        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    $file       = date("YmdHis");
    $nmfile     = $file . '.' . $extension;
    $filetujuan = "upload/" . $nmfile;

    if (!is_dir("upload")) {
        @mkdir("upload", 0777, true);
    }

    if (!move_uploaded_file($fileTemp, $filetujuan)) {
        $hasil = array('Sukses' => "T", 'Pesan' => "Gagal memindahkan file upload");
        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    try {
        // =========================
        // READER SESUAI EXTENSION
        // =========================
        if ($extension === "xls") {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
        } elseif ($extension === "csv") {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
            $reader->setDelimiter(',');
            $reader->setEnclosure('"');
            $reader->setSheetIndex(0);
        } else {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        }

        // kalau butuh semua sheet, boleh aktifkan, tapi template kamu 1 sheet sudah cukup
        // $reader->setLoadAllSheets();

        $spreadsheet = $reader->load($filetujuan);

        $sheet = $spreadsheet->getSheet(0)->toArray(null, true, true, false);
        $tabel = "m_suplyer";

        // helper normalisasi teks (biar tidak sensitif spasi & huruf besar kecil)
        $norm = function($s) {
            $s = trim((string)$s);
            $s = preg_replace('/\s+/', ' ', $s);
            return $s;
        };

        // helper normalisasi key header (lebih agresif untuk mapping kolom)
        $normKey = function($s) {
            $s = strtoupper(trim((string)$s));
            $s = preg_replace('/[^A-Z0-9]+/', ' ', $s);
            $s = preg_replace('/\s+/', ' ', $s);
            return trim($s);
        };

        // ==========================================================
        // DETEKSI HEADER (ANTI KOLOM GESER)
        // - Jika header ditemukan, mapping pakai nama kolom
        // - Jika tidak, fallback ke mapping index lama
        // ==========================================================
        $headerRow = isset($sheet[0]) ? $sheet[0] : array();
        $idx = array(
            'no'                => null,
            'kode_supplier'     => null,
            'nama_supplier'     => null,
            'nama_produk'       => null, // legacy
            'kategori'          => null,
            'sub_kategori'      => null,
            'alamat'            => null,
            'contact_person'    => null,
            'telepon'           => null, // optional jika ada kolom khusus
            'keterangan'        => null,
            'kondisi_pengiriman'=> null,
        );

        // daftar alias header yang mungkin muncul
        $alias = array(
            'NO' => 'no',
            'NOMOR' => 'no',

            'KODE SUPPLIER' => 'kode_supplier',
            'KODE SUPLYER'  => 'kode_supplier',
            'KODE'          => 'kode_supplier',

            'NAMA SUPPLIER' => 'nama_supplier',
            'NAMA SUPLYER'  => 'nama_supplier',
            'NAMA OUTLET'   => 'nama_supplier',

            'NAMA PRODUK'   => 'nama_produk',
            'PRODUK'        => 'nama_produk',

            'KATEGORI'      => 'kategori',
            'KATEGORI SUPPLIER' => 'kategori',
            'KATEGORI SUPLYER'  => 'kategori',

            'SUB KATEGORI'  => 'sub_kategori',
            'SUBKATEGORI'   => 'sub_kategori',
            'SUB KATEGORI SUPPLIER' => 'sub_kategori',
            'SUB KATEGORI SUPLYER'  => 'sub_kategori',

            'ALAMAT'        => 'alamat',
            'ALAMAT LENGKAP'=> 'alamat',

            'CONTACT PERSON'=> 'contact_person',
            'NAMA PIC'      => 'contact_person',
            'PIC'           => 'contact_person',

            'TELEPON'       => 'telepon',
            'TELP'          => 'telepon',
            'NO TELP'       => 'telepon',
            'NO TELEPON'    => 'telepon',

            'KETERANGAN'    => 'keterangan',
            'CATATAN'       => 'keterangan',

            'KONDISI PENGIRIMAN' => 'kondisi_pengiriman',
            'KONDISI PENGIRIMANAN' => 'kondisi_pengiriman',
        );

        // bangun index kolom berdasarkan header
        foreach ($headerRow as $colIndex => $colName) {
            $k = $normKey($colName);
            if ($k === '') continue;

            if (isset($alias[$k])) {
                $field = $alias[$k];
                if ($idx[$field] === null) {
                    $idx[$field] = (int)$colIndex;
                }
            }
        }

        // fallback bila header tidak terdeteksi (pakai mapping template lama)
        // MAPPING SESUAI TEMPLATE (gambar kamu):
        // A:No, B:Kode Supplier, C:Nama Supplier, D:Nama Produk(legacy), E:Kategori, F:Sub Kategori,
        // G:Alamat, H:Contact Person, I:Keterangan, J:Kondisi Pengiriman
        $useFallbackIndex = false;
        if ($idx['kode_supplier'] === null && $idx['nama_supplier'] === null && $idx['kategori'] === null) {
            $useFallbackIndex = true;

            $idx['no']                 = 0;
            $idx['kode_supplier']      = 1;
            $idx['nama_supplier']      = 2;
            $idx['nama_produk']        = 3; // legacy
            $idx['kategori']           = 4;
            $idx['sub_kategori']       = 5;
            $idx['alamat']             = 6;
            $idx['contact_person']     = 7; // di template: Contact Person
            $idx['keterangan']         = 8;
            $idx['kondisi_pengiriman'] = 9;
        }

        // ==========================================================
        // PRELOAD MASTER (BIAR CEPAT & NORMALISASI KONSISTEN)
        // ==========================================================
        $kategoriRows = $this->db->query("
            SELECT id, nama
            FROM m_kategori_suplyer
            WHERE isdeleted = 0
        ")->result_array();

        $kategoriMap = array(); // key: normKey(nama) => row
        foreach ($kategoriRows as $r) {
            $kategoriMap[$normKey($r['nama'])] = $r;
        }

        $subRows = $this->db->query("
            SELECT id, idkategori, nama
            FROM m_subkategori_suplyer
            WHERE isdeleted = 0
        ")->result_array();

        $subByKatMap   = array(); // key: idkategori|normKey(nama) => row
        $subGlobalMap  = array(); // key: normKey(nama) => list(row)
        foreach ($subRows as $r) {
            $k1 = $r['idkategori'] . "|" . $normKey($r['nama']);
            $subByKatMap[$k1] = $r;

            $k2 = $normKey($r['nama']);
            if (!isset($subGlobalMap[$k2])) $subGlobalMap[$k2] = array();
            $subGlobalMap[$k2][] = $r;
        }

        // ==========================================================
        // LOOP DATA (mulai baris ke-2 karena baris 1 header)
        // ==========================================================
        for ($i = 1; $i < count($sheet); $i++) {

            // nomor baris di Excel (baris pertama = 1)
            $barisExcel = $i + 1;

            // ambil nilai sel by index aman
            $getCell = function($row, $colIdx) use ($norm) {
                if ($colIdx === null) return "";
                return isset($row[$colIdx]) ? $norm($row[$colIdx]) : "";
            };

            $row = $sheet[$i];

            // ============================
            // MAPPING SESUAI TEMPLATE / HEADER
            // ============================
            $no_urut            = $getCell($row, $idx['no']);
            $kodesuplyer        = $getCell($row, $idx['kode_supplier']);
            $val_nama_supplier  = $getCell($row, $idx['nama_supplier']);
            $val_nama_produk    = $getCell($row, $idx['nama_produk']); // legacy (tidak dipakai)
            $namakategori       = $getCell($row, $idx['kategori']);
            $namasubkategori    = $getCell($row, $idx['sub_kategori']);
            $alamat             = $getCell($row, $idx['alamat']);
            $contact_person     = $getCell($row, $idx['contact_person']);
            $telepon            = $getCell($row, $idx['telepon']); // optional (jika ada kolom telepon)
            $keterangan         = $getCell($row, $idx['keterangan']);
            $kondisi_pengiriman = $getCell($row, $idx['kondisi_pengiriman']);

            // lewati baris kosong
            if ($val_nama_supplier === "" && $kodesuplyer === "" && $namakategori === "" && $namasubkategori === "") {
                continue;
            }

            // VALIDASI MINIMAL: nama supplier wajib
            if ($val_nama_supplier === "") {
                $Sukses = "T";
                $Pesan  = "Baris ke $barisExcel Nama Supplier kosong";
                break;
            }

            // ==========================================================
            // AMBIL DARI 2 SUMBER:
            // 1) m_kategori_suplyer (kategori)
            // 2) m_subkategori_suplyer (sub kategori)
            // Perilaku:
            // - Normal: Kategori wajib ada (match di m_kategori_suplyer)
            // - Jika user salah isi (mis: 'Alfamert' ditaruh di kolom kategori),
            //   maka cari di m_subkategori_suplyer.nama, lalu otomatis ambil parent kategori-nya.
            // ==========================================================
            if ($namakategori === "" && $namasubkategori === "") {
                $Sukses = "T";
                $Pesan  = "Baris ke $barisExcel kategori tidak boleh kosong";
                break;
            }

            // tambahan: kalau user isi subkategori dalam format "Kategori - Sub"
            if ($namakategori === "" && $namasubkategori !== "" && strpos($namasubkategori, ' - ') !== false) {
                $parts = explode(' - ', $namasubkategori, 2);
                if (count($parts) === 2) {
                    $namakategori    = $norm($parts[0]);
                    $namasubkategori = $norm($parts[1]);
                }
            }

            $idkategori         = null;
            $idsubkategori      = null;
            $namakategoriDB     = "";
            $namasubkategoriDB  = "";

            // 1) coba cari kategori by nama (case-insensitive via normKey)
            if ($namakategori !== "") {
                $kKat = $normKey($namakategori);
                if (isset($kategoriMap[$kKat])) {
                    $idkategori     = $kategoriMap[$kKat]['id'];
                    $namakategoriDB = $kategoriMap[$kKat]['nama'];
                }
            }

            // 2) kalau kategori tidak ketemu, coba anggap input kategori itu sebenarnya SUB KATEGORI
            //    (contoh kasus: user taruh "Alfamert" di kolom kategori)
            if (!$idkategori && $namakategori !== "") {
                $kSub = $normKey($namakategori);
                if (isset($subGlobalMap[$kSub]) && count($subGlobalMap[$kSub]) === 1) {
                    $rowSubFallback      = $subGlobalMap[$kSub][0];
                    $idsubkategori       = $rowSubFallback["id"];
                    $idkategori          = $rowSubFallback["idkategori"];
                    $namasubkategoriDB   = $rowSubFallback["nama"];

                    // ambil nama kategori parent dari preload
                    foreach ($kategoriRows as $kr) {
                        if ($kr['id'] === $idkategori) {
                            $namakategoriDB = $kr['nama'];
                            break;
                        }
                    }

                    // kalau kolom sub kategori kosong, isi otomatis dari fallback
                    if ($namasubkategori === "") {
                        $namasubkategori = $namasubkategoriDB;
                    }
                } elseif (isset($subGlobalMap[$kSub]) && count($subGlobalMap[$kSub]) > 1) {
                    $Sukses = "T";
                    $Pesan  = "Baris ke $barisExcel nilai '$namakategori' terdeteksi sebagai sub kategori, tetapi duplikat di beberapa kategori. Mohon isi kolom Kategori dengan benar.";
                    break;
                }
            }

            // 2b) kalau kategori masih kosong tapi sub kategori ada, coba cari sub kategori global (ambil parent)
            if (!$idkategori && $namakategori === "" && $namasubkategori !== "") {
                $kSub2 = $normKey($namasubkategori);
                if (isset($subGlobalMap[$kSub2]) && count($subGlobalMap[$kSub2]) === 1) {
                    $rowSubFallback      = $subGlobalMap[$kSub2][0];
                    $idsubkategori       = $rowSubFallback["id"];
                    $idkategori          = $rowSubFallback["idkategori"];
                    $namasubkategoriDB   = $rowSubFallback["nama"];

                    foreach ($kategoriRows as $kr) {
                        if ($kr['id'] === $idkategori) {
                            $namakategoriDB = $kr['nama'];
                            break;
                        }
                    }
                } elseif (isset($subGlobalMap[$kSub2]) && count($subGlobalMap[$kSub2]) > 1) {
                    $Sukses = "T";
                    $Pesan  = "Baris ke $barisExcel sub kategori '$namasubkategori' ada di beberapa kategori. Mohon isi kolom Kategori juga.";
                    break;
                }
            }

            // 3) kalau masih tidak ketemu kategori, stop
            if (!$idkategori) {
                $Sukses = "T";
                $Pesan  = "Baris ke $barisExcel kategori '$namakategori' tidak ada di master m_kategori_suplyer";
                break;
            }

            // 4) validasi sub kategori (jika diisi)
            if ($namasubkategori !== "") {
                $kSubKat = $idkategori . "|" . $normKey($namasubkategori);
                if (!isset($subByKatMap[$kSubKat])) {
                    $Sukses = "T";
                    $Pesan  = "Baris ke $barisExcel sub kategori '$namasubkategori' untuk kategori '$namakategoriDB' tidak ada di master m_subkategori_suplyer";
                    break;
                }

                $rowSub            = $subByKatMap[$kSubKat];
                $idsubkategori     = $rowSub["id"];
                $namasubkategoriDB = $rowSub["nama"];
            } else {
                // jika tidak diisi, simpan null (boleh)
                $idsubkategori     = null;
                $namasubkategoriDB = "";
            }

            if ($Sukses == "Y") {
                $this->db->trans_begin();

                $data = array();
                $data["company_id"] = COMPANY_ID;

                // Master suplyer tidak memakai nama produk lagi (kolom legacy tetap aman jika ada)
                // $data["nama"] = $val_nama_produk;
                $data["nama_supplier"] = $val_nama_supplier;

                // Kode Supplier
                $rowNum  = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
                $nextNum = $rowNum["maxnum"];

                if ($kodesuplyer === "") {
                    // Gunakan fungsi dari Model
                    $kodesuplyer = $this->Model_suplyer->generateKodeSupplierPublic();
                }

                $data["kode"] = $kodesuplyer;
                $data["num"]  = $nextNum;

                // Relasi Kategori
                $data["idkategori"]    = $idkategori;
                $data["idsubkategori"] = $idsubkategori;

                // Simpan nama kategori/subkategori konsisten dari master
                $data["kategori"]     = $namakategoriDB;
                $data["sub_kategori"] = $namasubkategoriDB;

                // Field Lain
                $data["alamat"]             = $alamat;

                // Catatan:
                // - Template kamu punya kolom "Contact Person"
                // - DB punya nama_pic & telepon
                // - Jika tidak ada kolom "Telepon", maka kita isi heuristik:
                //   bila contact_person terlihat seperti nomor -> masuk telepon, selain itu -> nama_pic
                $nama_pic_final = "";
                $telepon_final  = "";

                if ($telepon !== "") {
                    // jika template punya kolom telepon terpisah, pakai ini
                    $telepon_final = $telepon;
                } else {
                    if ($contact_person !== "") {
                        // jika isinya dominan angka/telp, simpan ke telepon
                        if (preg_match('/^[0-9\+\-\s\(\)\/\.]+$/', $contact_person) && preg_match('/\d/', $contact_person)) {
                            $telepon_final = $contact_person;
                        } else {
                            $nama_pic_final = $contact_person;
                        }
                    }
                }

                $data["nama_pic"]           = $nama_pic_final;
                $data["telepon"]            = $telepon_final;

                $data["keterangan"]         = $keterangan;
                $data["kondisi_pengiriman"] = $kondisi_pengiriman;
                $data["foto_produk"]        = "";

                // Default System Field
                $data['isdeleted'] = 0;
                $data['useri']     = $this->session->userdata("username");
                $data['iduseri']   = $this->session->userdata("iduser");
                $data['created']   = date('Y-m-d H:i:s');

                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert($tabel, $data);

                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $Sukses = "T";
                    $Pesan  = "Baris ke $barisExcel gagal insert database";
                    break;
                } else {
                    $this->db->trans_commit();
                }
            }
        }

        // bersihkan file upload (opsional tapi disarankan)
        @unlink($filetujuan);

        $hasil = array('Sukses' => $Sukses, 'Pesan' => $Pesan);
        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));

    } catch (\Throwable $e) {

        @unlink($filetujuan);

        $hasil = array(
            'Sukses' => "T",
            'Pesan'  => "Gagal memproses file: " . $e->getMessage()
        );
        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
}


    public function index()
    {
        $kopjudul      = getKopJudul();
        $master        = $this->master;
        $judul         = $master['judul'];
        $data["scope"] = $this->scope;
        $namastore     = "";

        if ($this->scope == "store") {
            $iddivisi = $this->session->userdata("iddivisi");
            $div      = $this->db->query("select * from divisi where id='$iddivisi'")->row_array();
            $namastore = $div["name"];
        }

        $this->session->set_userdata(
            array(
                "menuaktif"    => $master["menuparent"],  //khusus home tampilkan
                "submenuaktif" => $master["menu"],        //khusus home tampilkan
                "judul"        => $judul . ' | ' . $kopjudul
            )
        );

        $data['master']    = $this->master;
        $data["idt"]       = $this->db->query("select * from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
        $iduser            = $this->session->userdata("iduser");
        $user              = $this->db->query("select * from m_user where id='$iduser'")->row_array();
        $data["user"]      = $user;
        $data["namastore"] = $namastore;

        $data["csspagelevel"] = array(
            "assets/plugins/croppie/croppie.css",
            "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
            "assets/plugins/gritter/css/jquery.gritter.css",
            "assets/plugins/bootstrap-select/bootstrap-select.css",
            "assets/plugins/DataTables/media/css/dataTables.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/Buttons/css/buttons.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/Responsive/css/responsive.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/AutoFill/css/autoFill.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/ColReorder/css/colReorder.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/KeyTable/css/dataTables.keyTable.min.css",
            "assets/plugins/DataTables/extensions/RowReorder/css/rowReorder.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/Select/css/select.bootstrap.min.css",
            "assets/css/daterangepicker/daterangepicker.css",
            "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.css",
            "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
            "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.css",
            "assets/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css",
            "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css",
            "assets/plugins/select2/dist/css/select2.min.css",
            "assets/css/sevensmarts.css?version=" . $this->lastversion,
            "assets/plugins/bootstrap-combobox/css/bootstrap-combobox.css"
        );

        $data["jspagelevel"]  = array(
            "assets/js/app/jquery.form-validator.min.js",
            "assets/plugins/croppie/croppie.js",
            "assets/plugins/bootstrap-sweetalert/sweetalert.min.js",
            "assets/plugins/bootstrap-select/bootstrap-select.min.js",
            "assets/plugins/DataTables/media/js/jquery.dataTables.js",
            "assets/plugins/DataTables/media/js/dataTables.bootstrap.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/dataTables.buttons.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/buttons.bootstrap.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/buttons.flash.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/jszip.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/pdfmake.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/vfs_fonts.min.js",
            // path Buttons HTML5 diperbaiki
            "assets/plugins/DataTables/extensions/Buttons/js/buttons.html5.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/buttons.print.min.js",
            "assets/plugins/DataTables/extensions/Responsive/js/dataTables.responsive.min.js",
            "assets/plugins/DataTables/extensions/Responsive/js/responsive.bootstrap.min.js",
            "assets/plugins/DataTables/extensions/AutoFill/js/dataTables.autoFill.min.js",
            "assets/plugins/DataTables/extensions/ColReorder/js/dataTables.colReorder.min.js",
            "assets/plugins/DataTables/extensions/KeyTable/js/dataTables.keyTable.min.js",
            "assets/plugins/DataTables/extensions/RowReorder/js/dataTables.rowReorder.min.js",
            "assets/plugins/DataTables/extensions/Select/js/dataTables.select.min.js",
            "assets/plugins/jquery-datatables-checkboxes/js/dataTables.checkboxes.min.js",
            "assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js",
            "assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js",
            "assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js",
            "assets/js/bootstrap-filestyle.min.js",
            "assets/loading/loadingoverlay.min.js",
            "assets/plugins/highlight/highlight.common.js",
            "assets/js/demo/render.highlight.js",
            "assets/plugins/select2/dist/js/select2.min.js",
            "assets/js/app/tabel/tabel".$this->master["controller"].".js?version=" . $this->lastversion,
            "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=" . $this->lastversion,
            "assets/js/app/firebase.js?version=" . $this->lastversion,
        );

        $suplyerShow = barangShow();
        // print_r($suplyerShow);

        $crop_ie = "";
        foreach($this->ie_items as $ik){
            $jns = $ik["jns"];
            if($jns=="croppie"){
                $detail     = $ik["croppie"];
                $cropscript = cropScript($ik);
                $image_id   = $detail["data"]["image_id"];
                $modal_id   = $detail["data"]["modal_id"];
                $crop_ie   .="
                $(document).on('click','#{$image_id}',function(e){
                    $('#{$modal_id}').modal({
                        backdrop: 'static',
                        keyboard: false  // to prevent closing with Esc button (if you want this too)
                      })
                })

                $(document).on('shown.bs.modal','#{$modal_id}',function(e){
                   {$cropscript}
                });
                ";
            }elseif($jns=="uploadpdf"){
                $nm_id      = $ik["nm"];
                $idupload   = $nm_id."_uploadpdf";
                $scope      = $this->master["scope"];
                $controller = $this->master["controller"];
                $linkupload = base_url()."Tools/upload_pdf";

                $crop_ie .= "$(document).on('change','#{$idupload}',function(e){
                                var ext = $('#{$idupload}').val().split('.').pop().toLowerCase();
                                var size = this.files[0].size;
                                var ukuran = Number(size);
                                if (ukuran > 20000000) {
                                    swal('Gagal', 'Max File Size adalah 2Mb', 'warning');
                                    $('#{$idupload}').filestyle('clear');
                                } else if ($.inArray(ext, ['pdf']) == -1) {
                                    sweetAlert({
                                        title: 'Warning!',
                                        text: 'Bukan File PDF',
                                        type: 'warning'
                                    });
                                    $('#{$idupload}').filestyle('clear');
                                } else {
                                    var file_data = $('#{$idupload}').prop('files')[0];
                                    var form_data = new FormData();
                                    form_data.append('file', file_data);
                                    $.ajax({
                                        url: '{$linkupload}',
                                        dataType: 'text', // what to expect back from the PHP script, if anything
                                        cache: false,
                                        contentType: false,
                                        processData: false,
                                        data: form_data,
                                        type: 'post',
                                        success: function(msg) {
                                            console.log(msg);
                                            var hasil    = JSON.parse(msg);
                                            var namafile = hasil.nama;
                                            $('#{$nm_id}').val(namafile);
                                        }
                                    });
                                }
                            });";
            }
        }

        // custom JS: init datatable, sevensmarts, croppie
        $data["customscript"] = "Tabel.init('" . base_url() . "');
                                 Sevensmarts.init('" . base_url() . "');
                                 Highlight.init();
                                 {$crop_ie}
                                 $('.formatmoney').divide({
                                        delimiter:'.',
                                        divideThousand:true,
                                        delimiterRegExp: /[\\.\\,\\s]/g
                                 });
                                 ";

        $otority = cekOtority($this->scope);

        $this->load->view("global/header_menu", $data);
        if ($otority) {
            $this->load->view($this->folderview . "/content");
            $this->load->view('global/modalscope');
            $this->load->view("global/modalwidth");
        } else {
            $this->load->view("global/forbidden");
        }
        $this->load->view("global/footer");
    }

    public function ajax_list()
    {
        $tabel         = $this->tabel;
        $column_order  = $this->column_order;
        $column_search = $this->column_search;
        $order         = $this->order;

        $this->Model_suplyer->set_variable($tabel, $column_order, $column_search, $order);
        $list = $this->Model_suplyer->get_datatables();
        // echo $this->db->last_query();

        $data   = array();
        $no     = $_POST['start'];
        $master = $this->master;
        $edtbtn = $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";

        foreach ($list as $dt) {
            $id   = $dt->id;
            $no++;
            $row  = array();

            // untuk konfirmasi hapus gunakan nama supplier (bukan nama produk)
            $nama = isset($dt->nama_supplier) && $dt->nama_supplier !== '' ? $dt->nama_supplier : $dt->kode;

            $row[] = $no;

            // ACTION BUTTONS: Edit, Set Harga Jual, Set Satuan Jual, Hapus
            $row[] = "<div class='btn-group' >
                        <button $edtdis data-id='$id' data-toggle='tooltip' title='Edit'
                                class='btn btn-primary btn-xs $edtbtn'>
                            <i class='fa fa-edit fa-md'></i>
                        </button>

                        <button $edtdis data-id='$id' data-toggle='tooltip' title='Set Harga Jual'
                                class='btn btn-warning btn-xs sethargajual'>
                            <i class='fa fa-dollar-sign fa-md'></i>
                        </button>

                        <button $edtdis data-id='$id' data-toggle='tooltip' title='Set Satuan Jual'
                                data-idsuplyer='$id'
                                class='btn btn-info btn-xs setsatuanjual'>
                            <i class='fa fa-bookmark fa-md'></i>
                        </button>

                        <button $hpsdis data-item='".htmlspecialchars($nama,ENT_QUOTES)."' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                                class='btn btn-danger btn-xs $hpsbtn'>
                            <i class='fa fa-trash fa-md'></i>
                        </button>
                      </div>";

            // Kode Supplier
            $row[] = $dt->kode;

            // Nama Supplier
            $row[] = isset($dt->nama_supplier) ? $dt->nama_supplier : '';

            // Kategori
            $kategori_nama = isset($dt->kategori_nama) && $dt->kategori_nama !== ''
                ? $dt->kategori_nama
                : (isset($dt->kategori) ? $dt->kategori : '');
            $row[] = $kategori_nama;

            $subkategori_nama = isset($dt->subkategori_nama) ? $dt->subkategori_nama : '';
            $row[] = $subkategori_nama;

            $row[] = $dt->alamat;

            // KONDISI PENGIRIMAN
            $row[] = $dt->kondisi_pengiriman;

            // FOTO PRODUK
            $foto_produk = $dt->foto_produk;
            if (!empty($foto_produk)) {
                $src = base_url('assets/images/lampiran/' . ltrim($foto_produk, '/'));
                $esc = htmlspecialchars($src, ENT_QUOTES, 'UTF-8');
                $gambar = "<img class='klikimage'
                                data-link='{$esc}'
                                src='{$esc}'
                                width='100px' height='100px'
                                style='object-fit:cover;cursor:pointer' />";
            } else {
                $gambar = "";
            }
            $row[] = $gambar;

            $row[] = $dt->telepon;
            $row[] = $dt->keterangan;

            // ==========================================================
            // DIUBAH: kolom "Kode Supplier PT" DIHILANGKAN dari output data DT
            // ==========================================================

            $data[] = $row;
        }

        $output = array(
            "draw"            => $_POST['draw'],
            "recordsTotal"    => $this->Model_suplyer->count_all(),
            "recordsFiltered" => $this->Model_suplyer->count_filtered(),
            "data"            => $data,
        );

        echo json_encode($output);
    }

    public function ubah_status_suplyer()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $id     = $this->input->post('id');
        $status = trim($this->input->post('status'));

        $statusLower = strtolower($status);

        if (strpos($statusLower, 'non') !== false) {
            $statusBaru = 'Aktif';
        } else {
            $statusBaru = 'Non-Aktif';
        }

        $this->db->where('id', $id);
        $this->db->update('m_suplyer', array(
            'status_aktif' => $statusBaru,
            'usere'        => $this->session->userdata("username"),
            'idusere'      => $this->session->userdata("iduser"),
            'modified'     => date('Y-m-d H:i:s')
        ));

        $ok = ($this->db->affected_rows() > 0);

        $resp = array(
            'Sukses'      => $ok ? 'Y' : 'T',
            'Pesan'       => $ok ? 'Berhasil ubah status' : 'Gagal ubah status',
            'status_baru' => $statusBaru
        );

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($resp));
    }

    public function multihargamultisatuan()
    {
        $kopjudul       = getKopJudul();
        $master         = $this->master;
        $judul          = "Setting Multi Harga Multi Satuan";
        $data["scope"]  = $this->scope;
        $namastore      = "";

        if ($this->scope == "store") {
            $iddivisi = $this->session->userdata("iddivisi");
            $div      = $this->db->query("select * from divisi where id='$iddivisi'")->row_array();
            $namastore = $div["name"];
        }

        $this->session->set_userdata(
            array(
                "menuaktif"    => $master["menuparent"], //khusus home tampilkan
                "submenuaktif" => $master["menu"],       //khusus home tampilkan
                "judul"        => $judul . ' | ' . $kopjudul
            )
        );

        $data['master']    = $master;
        $data["idt"]       = $this->db->query("select * from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
        $iduser            = $this->session->userdata("iduser");
        $user              = $this->db->query("select * from m_user where id='$iduser'")->row_array();
        $data["user"]      = $user;
        $data["namastore"] = $namastore;

        $data["csspagelevel"] = array(
            "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
            "assets/plugins/gritter/css/jquery.gritter.css",
            "assets/plugins/bootstrap-select/bootstrap-select.css",
            "assets/plugins/DataTables/media/css/dataTables.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/Buttons/css/buttons.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/Responsive/css/responsive.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/AutoFill/css/autoFill.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/ColReorder/css/colReorder.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/KeyTable/css/dataTables.keyTable.min.css",
            "assets/plugins/DataTables/extensions/RowReorder/css/rowReorder.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/Select/css/select.bootstrap.min.css",
            "assets/plugins/select2/dist/css/select2.min.css",
            "assets/css/sevensmarts.css?version=" . $this->lastversion,
            "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.css",
            "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
            "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.css",
            "assets/plugins/bootstrap-combobox/css/bootstrap-combobox.css",
            "assets/plugins/x-editable-bs4/dist/bootstrap4-editable/css/bootstrap-editable.css",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/address/address.css",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/typeaheadjs/lib/typeahead.js-bootstrap.css"
        );

        $data["jspagelevel"] = array(
            "assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js",
            "assets/js/app/jquery.form-validator.min.js",
            "assets/plugins/bootstrap-sweetalert/sweetalert.min.js",
            "assets/plugins/bootstrap-select/bootstrap-select.min.js",
            "assets/plugins/DataTables/media/js/jquery.dataTables.js",
            "assets/plugins/DataTables/media/js/dataTables.bootstrap.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/dataTables.buttons.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/buttons.bootstrap.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/buttons.flash.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/jszip.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/pdfmake.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/vfs_fonts.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/buttons.html5.min.js",
            "assets/plugins/DataTables/extensions/Buttons/js/buttons.print.min.js",
            "assets/plugins/DataTables/extensions/Responsive/js/dataTables.responsive.min.js",
            "assets/plugins/DataTables/extensions/AutoFill/js/dataTables.autoFill.min.js",
            "assets/plugins/DataTables/extensions/ColReorder/js/dataTables.colReorder.min.js",
            "assets/plugins/DataTables/extensions/KeyTable/js dataTables.keyTable.min.js",
            "assets/plugins/DataTables/extensions/RowReorder/js/dataTables.rowReorder.min.js",
            "assets/plugins/DataTables/extensions/Select/js/dataTables.select.min.js",
            "assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js",
            "assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js",
            "assets/js/bootstrap-filestyle.min.js",
            "assets/plugins/jquery-datatables-checkboxes/js/dataTables.checkboxes.min.js",
            "assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js",
            "assets/loading/loadingoverlay.min.js",
            "assets/plugins/highlight/highlight.common.js",
            "assets/js/demo/render.highlight.js",

            "assets/plugins/x-editable-bs4/dist/bootstrap-editable/js/bootstrap-editable.min.js",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/address/address.js",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/typeaheadjs/lib/typeahead.js",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/typeaheadjs/typeaheadjs.js",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/wysihtml5/wysihtml5.js",
            "assets/js/simple.money.format.js",
            "assets/js/number-divider.js",

            "assets/plugins/select2/dist/js/select2.min.js",
            "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=" . $this->lastversion,
            "assets/js/app/firebase.js?version=" . $this->lastversion,
        );

        $data["customscript"] = "
                                  Sevensmarts.init('" . base_url() . "');
                                  Highlight.init();

                                  $('.formatmoney').divide({
                                    delimiter:'.',
                                    divideThousand:true,
                                    delimiterRegExp: /[\\.\\,\\s]/g
                                  });
                                  ";

        $otority = cekOtority($this->scope);

        $this->load->view("global/header_menu", $data);

        if ($otority) {
            $this->load->view($this->folderview . '/multihargamultisatuan');
            $this->load->view('global/modalscope');
            $this->load->view("global/modalwidth");
        } else {
            $this->load->view("global/forbidden");
        }
        $this->load->view("global/footer");
    }

    public function ieM7()
    {
        $action         = $this->input->post('action');
        $id             = $this->input->post("id");
        $data['act']    = $action;
        $data['master'] = $this->master;

        $ie_items       = $this->ie_items;
        // print_r($ie_items);
        $data['items']  = $ie_items;
        return $this->load->view($this->folderview . '/ieM7', $data);
    }

    public function savehargajual()
    {
        $hasil = $this->Model_suplyer->savehargajual();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function savelimit()
    {
        $hasil = $this->Model_suplyer->savelimit();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function savesatuanjual()
    {
        $hasil = $this->Model_suplyer->savesatuanjual();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function aksesmenu()
    {
        return $this->load->view($this->folderview . '/aksesmenu');
    }

    public function sethargajual()
    {
        $id = $this->input->post("id");
        $data["idbarang"] = $id;
        $data["rec"] = $this->db->where('id', $id)->get('m_suplyer')->row_array();

        return $this->load->view($this->folderview . '/sethargajual', $data);
    }

    public function setlimitstok()
    {
        $id               = $this->input->post("id");
        $data["idbarang"] = $this->input->post("id");
        $data["rec"]      = $this->db->query("select * from m_barang where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/setlimitstok', $data);
    }

    public function setsatuanjual()
    {
        $id = $this->input->post("id");
        $data["idbarang"] = $id;

        $datasuplyer = $this->db->query("
            SELECT *
            FROM m_suplyer
            WHERE id = ?
        ", array($id))->row_array();

        if (!$datasuplyer) {
            $datasuplyer = array(
                'kode'     => '',
                'nama'     => '',
                'idsatuan' => null,
                'satuan'   => '',
                'kode_supplier_pt' => ''
            );
        }

        // NILAI DEFAULT UNTUK VIEW
        $data["idsatuandefault"] = isset($datasuplyer["idsatuan"]) ? $datasuplyer["idsatuan"] : null;
        $data["satuan"]          = isset($datasuplyer["satuan"])   ? $datasuplyer["satuan"]   : '';
        $data["rec"]             = $datasuplyer;

        return $this->load->view($this->folderview . '/setsatuanjual', $data);
    }

    public function saveM7()
    {
        $master = $this->master;
        $items  = $this->ie_items;

        // Jika tambah baru dan kode belum diisi, generate otomatis
        $id_field = isset($master['id_name']) ? $master['id_name'] : 'id';
        $id       = $this->input->post($id_field);
        $kode     = trim((string)$this->input->post('kode'));

        if (($id === '' || $id === null) && $kode === '') {
            // Gunakan fungsi PUBLIC dari Model
            $_POST['kode'] = $this->Model_suplyer->generateKodeSupplierPublic();
        }

        // kode_supplier_pt: biarkan Model yang generate/validasi (konsisten SUPAAA)
        $hasil = $this->Model_suplyer->saveM7($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_suplyer->saveAkses();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hpsM7()
    {
        $master      = $this->master;
        $tabelmaster = $master['tabel'];
        $syarathapus = $master['syarathapus'];
        $id          = $this->input->post("id");
        $hasil       = $this->Model_suplyer->hpsM7($tabelmaster, $syarathapus, $id);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function uploadcsv()
    {
        $fileName  = $_FILES["file"]["name"];
        $extension = pathinfo($fileName, PATHINFO_EXTENSION);
        $fileTemp  = $_FILES["file"]["tmp_name"];
        $fileType  = $_FILES["file"]["type"];
        $fileSize  = $_FILES["file"]["size"];

        $file       = date("YmdHis");
        $nmfile     = $file . '.' . $extension;
        $filetujuan = "csv/stok/" . $nmfile;

        if (move_uploaded_file($fileTemp, $filetujuan)) {
            $Sukses = "Y";
            $Pesan  = "Pesan Berhasil";

            $no = -1;
            foreach (file("$filetujuan") as $line) {
                $no++;
                if ($no > 0) {
                    $suplyer = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak  = count($suplyer);
                    if ($banyak == 7) {

                        $type     = str_replace("\"", "", $suplyer[2]);
                        $merk     = str_replace("\"", "", $suplyer[3]);
                        $satuan   = str_replace("\"", "", $suplyer[4]);
                        $kategori = str_replace("\"", "", $suplyer[5]);

                        inputType($type);
                        inputMerk($merk);
                        inputSatuan($satuan);
                        inputKategori($kategori);
                    }
                }
            }

            $no    = -1;
            $Pesan = "";
            foreach (file("$filetujuan") as $line) {
                $no++;
                if ($no > 0) {
                    $suplyer = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak  = count($suplyer);
                    if ($banyak == 7) {
                        // 0            1,       2        3        4       5          6
                        //"PART_NO","NM_BRG","TY_BRG","MR_BRG","SATUAN","KT_BRG","JML_STOK"
                        $kode             = str_replace("\"", "", $suplyer[0]);
                        $nama             = str_replace("\"", "", $suplyer[1]);
                        $new["kode"]      = $kode;
                        $new["nama"]      = $nama;
                        $new["useri"]     = $this->session->userdata("username");
                        $new["created"]   = date("Y-m-d H:i:s");
                        $new["ytupload"]  = "Y";
                        $new["isdeleted"] = 0;

                        $type     = str_replace("\"", "", $suplyer[2]);
                        $merk     = str_replace("\"", "", $suplyer[3]);
                        $satuan   = str_replace("\"", "", $suplyer[4]);
                        $kategori = str_replace("\"", "", $suplyer[5]);

                        $idtype     = cekInputType($type);
                        $idmerk     = cekInputMerk($merk);
                        $idsatuan   = cekInputSatuan($satuan);
                        $idkategori = cekInputKategori($kategori);

                        $new["idtype"]     = $idtype;
                        $new["idmerk"]     = $idmerk;
                        $new["idsatuan"]   = $idsatuan;
                        $new["idkategori"] = $idkategori;

                        if ($type == "") {
                            $errorline = $no + 1;
                            $Pesan  .= "Type Kosong->Line Number $errorline 
                                    ";
                            $Sukses = "T";
                        } elseif ($merk == "") {
                            $errorline = $no + 1;
                            $Pesan  .= "Merk Kosong ->Line Number $errorline
                                    ";
                            $Sukses = "T";
                        } elseif ($satuan == "") {
                            $errorline = $no + 1;
                            $Pesan  .= "Satuan Kosong ->Line Number $errorline
                                    ";
                            $Sukses = "T";
                        } elseif ($kategori == "") {
                            $errorline = $no + 1;
                            $Pesan  .= "Kategori Kosong ->Line Number $errorline
                                   ";
                            $Sukses = "T";
                        } elseif ($kode == "") {
                            $errorline = $no + 1;
                            $Pesan  .= "Kode Kosong ->Line Number $errorline
                                   ";
                            $Sukses = "T";
                        } elseif ($nama == "") {
                            $errorline = $no + 1;
                            $Pesan  .= "Nama Kosong ->Line Number $errorline
                                   ";
                            $Sukses = "T";
                        } elseif ($kode != "") {
                            $verifikasi = checkStokExist($kode);
                            if ($verifikasi) {
                                $this->db->set('id', 'UUID()', FALSE);
                                $this->db->insert("m_barang", $new);
                            }
                        }
                    }
                }
            }

            $hasil = array('Sukses' => $Sukses, "Pesan" => $Pesan);
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($hasil));
        }
    }

    public function getType()
    {
        $idkelompok = $this->input->post("idkelompok");
        $hasil      = $this->Model_suplyer->getType($idkelompok);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function get_kategori_suplyer()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $term = trim($this->input->get('q', true));

        // Ambil dari MASTER m_kategori_suplyer
        $this->db->select('id, nama');
        $this->db->from('m_kategori_suplyer');
        $this->db->where('isdeleted', 0);
        if ($term !== '') {
            $this->db->like('nama', $term);
        }
        $this->db->order_by('nama', 'asc');

        $rows = $this->db->get()->result();

        $data = array();
        foreach ($rows as $r) {
            if ($r->nama !== '') {
                $data[] = array(
                    'id'    => $r->id,   // value = ID master
                    'text'  => $r->nama  // label tampil
                );
            }
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function get_subkategori_suplyer()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $idkategori = $this->input->get('idkategori', true); // dari JS
        $term       = trim($this->input->get('q', true));    // kalau mau support pencarian

        $this->db->select('id, nama');
        $this->db->from('m_subkategori_suplyer');
        $this->db->where('isdeleted', 0);

        if ($idkategori !== '') {
            $this->db->where('idkategori', $idkategori);
        }
        if ($term !== '') {
            $this->db->like('nama', $term);
        }

        $this->db->order_by('nama', 'asc');
        $rows = $this->db->get()->result();

        $data = array();
        foreach ($rows as $r) {
            $data[] = array(
                'id'    => $r->id,
                'text'  => $r->nama,
            );
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function printData()
    {
        $this->load->library("Excel/PHPExcel");
        $fileType = 'Excel2007';

        // Gunakan file template yang sudah dipisah (konfigurasi di __construct)
        $templateAbs = $this->file_template_suplyer;

        if (file_exists($templateAbs)) {
            $objReader   = PHPExcel_IOFactory::createReader($fileType);
            $objPHPExcel = $objReader->load($templateAbs);
        } else {
            // fallback jika template belum tersedia
            $objPHPExcel = new PHPExcel();
            $objPHPExcel->setActiveSheetIndex(0);
            $objPHPExcel->getActiveSheet()->setTitle('Laporan Suplyer');
        }

        $jamcetak = date('d-m-Y H:i:s');
        $user     = $this->session->userdata("username");
        $ketcetak = $jamcetak . ' - ' . $user;

        $iddivisi = $this->session->userdata("iddivisi");

        $tabel         = $this->tabel;
        $column_order  = $this->column_order;
        $column_search = $this->column_search;
        $order         = $this->order;

        $periode                   = date("Y-m-d");
        $_POST['search']['value']  = '';
        $_POST['length']           = -1;

        $this->Model_suplyer->set_variable($tabel, $column_order, $column_search, $order);
        $list = $this->Model_suplyer->get_datatables();

        $dtcell           = array();
        $tm               = templateExcel();
        $topborderdoble   = $tm["topborderdoble"];
        $bottomborderthin = $tm["bottomborderthin"];
        $center           = $tm["center"];
        $no               = 1;
        $start            = 6;
        $startcell        = $start;

        // HEADER UNTUK EXPORT (tanpa kolom Action)
        $headersExport = $this->master['tampilkolom'];
        // index 0 = "#", index 1 = "Action" -> hapus "Action"
        unset($headersExport[1]);
        $headersExport = array_values($headersExport); // reindex

        foreach ($list as $dt) {
            ++$start;
            $border = $start - 1;

            // kategori & sub kategori untuk laporan
            $kategori_nama = isset($dt->kategori_nama) && $dt->kategori_nama !== ''
                ? $dt->kategori_nama
                : (isset($dt->kategori) ? $dt->kategori : '');
            $subkategori_nama = isset($dt->subkategori_nama) ? $dt->subkategori_nama : '';

            $row   = array();
            $row[] = $no++;               // #
            // TIDAK ADA KOLOM ACTION LAGI DI SINI
            $row[] = $dt->kode;           // Kode Supplier
            $row[] = isset($dt->nama_supplier) ? $dt->nama_supplier : ''; // Nama Supplier
            $row[] = $kategori_nama;      // Kategori
            $row[] = $subkategori_nama;   // Sub Kategori
            $row[] = $dt->alamat;         // Alamat Lengkap
            $row[] = $dt->kondisi_pengiriman; // Kondisi Pengiriman

            $fotoPath = '';
            if (!empty($dt->foto_produk)) {
                $fotoPath = base_url('assets/images/lampiran/' . ltrim($dt->foto_produk, '/'));
            }
            $row[] = $fotoPath;           // Foto Produk (link/path)

            $row[] = $dt->telepon;        // Contact Person
            $row[] = $dt->keterangan;     // Keterangan

            // ==========================================================
            // DIUBAH: kolom "Kode Supplier PT" DIHILANGKAN dari export
            // ==========================================================

            // Hitung kolom terakhir untuk border (berdasarkan header export)
            $lastColIndexBorder  = count($headersExport) - 1;
            $lastColLetterBorder = PHPExcel_Cell::stringFromColumnIndex($lastColIndexBorder);

            $objPHPExcel->getActiveSheet()
                        ->getStyle("A" . $border . ":" . $lastColLetterBorder . $border)
                        ->applyFromArray($bottomborderthin);

            $dtcell[] = $row;
        }

        $namainstansi = strtoupper(getIdentity("juduldepan"));

        // ===========================
        // JUDUL & PERIODE DI TENGAH
        // ===========================
        $sheet = $objPHPExcel->getActiveSheet();

        // merge mengikuti jumlah kolom EXPORT (tanpa Action)
        $lastColIndex  = count($headersExport) - 1;
        $lastColLetter = PHPExcel_Cell::stringFromColumnIndex($lastColIndex);

        // Set teks judul & periode
        $sheet->setCellValue('A1', $namainstansi);
        $sheet->setCellValue('A3', "Periode " . $periode);

        // Merge dan center judul & periode
        $sheet->mergeCells('A1:' . $lastColLetter . '1');
        $sheet->mergeCells('A3:' . $lastColLetter . '3');

        $sheet->getStyle('A1')->getAlignment()
              ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A3')->getAlignment()
              ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        // Tulis header kolom
        $as        = $sheet;
        $cellstart = "A" . ($startcell - 1);
        $headers   = array($headersExport);
        $as->fromArray(
            $headers,
            null,
            $cellstart
        );

        // Tulis data detail
        $cellstart = "A" . $startcell;
        $as->fromArray(
            $dtcell,
            null,
            $cellstart
        );

        // Auto size semua kolom export
        $col = 'A';
        foreach ($headersExport as $tampilkolom) {
            $sheet->getColumnDimension($col++)
                  ->setAutoSize(true);
        }

        // Lalu override kolom '#' supaya tetap sempit
        $sheet->getColumnDimension('A')->setAutoSize(false);
        $sheet->getColumnDimension('A')->setWidth(4);

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $date      = date("YmdHi");

        //sesuaikan headernya
        header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
        header("Cache-Control: no-store, no-cache, must-revalidate");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        //ubah nama file saat diunduh
        // sekarang nama file hasil download terpisah dari nama template
        header("Content-Disposition: attachment;filename=" . $this->file_output_suplyer . "_$date.xlsx");
        //unduh file
        $objWriter->save("php://output");
        //SaveViaTempFile($objWriter);
    }
}
