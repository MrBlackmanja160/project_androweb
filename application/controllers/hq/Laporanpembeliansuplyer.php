<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporanpembeliansuplyer extends CI_Controller
{
    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     *         http://example.com/index.php/welcome
     *    - or -
     *         http://example.com/index.php/welcome/index
     *    - or -
     *         http://example.com/index.php/welcome/index
     *    - or -
     *         http://example.com/index.php/welcome/<method_name>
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

    // =========================
    // NEW: kunci status yang boleh tampil di laporan ini
    // =========================
    public $status_only = 'C';

    public function __construct()
    {
        parent::__construct();

        chek_session();

        // =========================
        // SAFETY: pastikan controller & scope stabil untuk AJAX DataTables
        // (pakai router->fetch_class agar tidak tergantung segment/case URL)
        // =========================
        $hs = (string) $this->uri->segment(1);

        // NOTE:
        // fetch_class() kadang mengembalikan "Laporanpembeliansuplyer" (CamelCase),
        // sedangkan file JS/menu anc biasanya lowercase.
        // Maka distandarkan ke lowercase.
        $controller = (string) $this->router->fetch_class();

        // fallback bila route custom membuat fetch_class kosong
        if ($controller === '') {
            $controller = (string) $this->uri->segment(2);
        }
        $controller = strtolower((string)$controller);

        // =========================
        // Ambil menu + akses (buat tahan case mismatch anc)
        // =========================
        $idmenu = '';
        $p = [
            "menuparent" => "",
            "menu"       => "",
        ];
        $akses = [
            "add"    => "T",
            "edit"   => "T",
            "delete" => "T",
            "print"  => "T",
        ];

        // Menu bisa tidak ketemu ketika URL berbeda case (Ajax DataTables sering begitu)
        $z = $this->db->query(
            "SELECT id FROM menu WHERE LOWER(anc)=LOWER(?) AND scope=? AND isdeleted=0 LIMIT 1",
            [$controller, $hs]
        )->row_array();

        if (is_array($z) && isset($z["id"])) {
            $idmenu = $z["id"];

            $pRow = $this->db->query(
                "SELECT a.parent, a.menu, b.id, b.menu as menuparent
                 FROM menu a
                 LEFT JOIN menu b ON a.parent=b.id
                 WHERE a.id=? LIMIT 1",
                [$idmenu]
            )->row_array();

            if (is_array($pRow)) {
                $p["menuparent"] = isset($pRow["menuparent"]) ? $pRow["menuparent"] : "";
                $p["menu"]       = isset($pRow["menu"]) ? $pRow["menu"] : "";
            }

            $idlevel = $this->session->userdata("idlevel");
            $aksesRow = $this->db->query(
                "SELECT a.add, a.edit, a.delete, a.print
                 FROM detailakses a
                 WHERE a.idmenu=? AND a.idlevel=? LIMIT 1",
                [$idmenu, $idlevel]
            )->row_array();

            if (is_array($aksesRow)) {
                $akses["add"]    = isset($aksesRow["add"]) ? $aksesRow["add"] : "T";
                $akses["edit"]   = isset($aksesRow["edit"]) ? $aksesRow["edit"] : "T";
                $akses["delete"] = isset($aksesRow["delete"]) ? $aksesRow["delete"] : "T";
                $akses["print"]  = isset($aksesRow["print"]) ? $aksesRow["print"] : "T";
            }
        } else {
            // Jangan matikan sistem engine; cukup log.
            log_message('error', "Laporanpembeliansuplyer::__construct menu tidak ditemukan. anc={$controller} scope={$hs}");
        }

        //set manualy
        $this->scope  = "hq";
        $this->lastversion = getLastVersion();
        $this->isglobal = "Y";

        $this->load->model($this->scope . '/Model_laporanpembeliansuplyer');

        $this->folderview = ($this->isglobal == "Y")
            ? "global/laporanpembeliansuplyer"
            : $this->scope . "/laporanpembeliansuplyer";

        // =========================================================
        // UPDATED: fokus master = laporan pembelian supplier (H+D)
        // - sumber data: t_pembeliansuplyer_h (header)
        // - sumber data: t_pembeliansuplyer_d (detail)
        // =========================================================
        $this->things = "Laporanpembeliansuplyer";

        $this->master = array(
            "company_id" => COMPANY_ID,
            "iduser" => $this->session->userdata("iduser"),
            "scope" =>  $this->scope,
            "leveluser" => $this->session->userdata("level"),
            "idmenu" => $idmenu,
            "menuparent" => $p["menuparent"],
            "menu" => $p["menu"],
            "yAdd" => isset($akses["add"]) ? $akses["add"] : "T",
            "yEdit" => isset($akses["edit"]) ? $akses["edit"] : "T",
            "yDelete" => isset($akses["delete"]) ? $akses["delete"] : "T",
            "yPrint" => isset($akses["print"]) ? $akses["print"] : "T",
            "id_form" => "formM7", // form input edit

            // =========================================================
            // UPDATED: arahkan master tabel ke header pembelian supplier
            // =========================================================
            "tabel" => "t_pembeliansuplyer_h",

            "id_name" => "idM7", // id data per row
            "kolom" => 2, // jml kolom saat di form inputan
            "judul" => "Master " . $this->things, // Judul Tabel
            "controller" => $controller, // Nama Kontroller
            "btnSubmitID" => "btM7", // id Button submit di Form Input Edit
            "addbtn" => "addM7", // id Button Add
            "edtbtn" => "edtM7",
            "hpsbtn" => "hpsM7",
            "tbl" => "tabelM7", // id data tabel
            "control2" => "ieM7", //nama fungsi di Kontroller untuk Input Edit
            "con_save" => "saveM7",
            "con_hapus" => "hpsM7",
            "con_detail" => "detailM7",
            "body" => "bodyM7", // div untuk mengisi data di modal
            "modal" => "modalM7", // nama modal
            "bread" => array( // bread
                array(
                    'caption' => 'Home',
                    'sparepart' => 'Dashboard',
                    'href' => 'Y'
                ),
                array(
                    'caption' => 'Master',
                    'sparepart' => "Master",
                    'href' => 'Y'
                ),
                array(
                    'caption' => $this->things,
                    'sparepart' => '',
                    'href' => 'T'
                ),
            ),
            "forload" => "masterM7", // untuk load //refresh data
            "panelBody" => "datatabelM7", // namapanel
            "idTabel" => "data-table", // id tabel,

            // =========================================================
            // UPDATED: pindah kolom Sales di sebelah Tanggal Pembelian
            // #, Tanggal Pembelian, Sales, No Pembelian, dst...
            // =========================================================
            "tampilkolom" => array(
                "#",
                "Tanggal Pembelian",

                // =========================
                // UPDATED: Sales dipindah tepat setelah Tanggal Pembelian
                // =========================
                "Sales",

                // =========================
                // UPDATED: idtransaksi diganti nomor pembelian
                // =========================
                "No Pembelian",
                "Kode Supplier",
                "Nama Supplier",
                "Alamat",
                "Kategori",
                "Sub Kategori",
                "Nama Produk",
                "Qty",
                "Harga",
                "Total",
                "Foto Bukti",
            ),

            "tampil_detail" => array(
                "col_md" => array("", "", "", ""), // panjang kolom =>total 12
                "gaya" => array("", "", "", ""),
                "query" => array(
                    "",
                    "",
                    "",
                    ""
                ),
                "kolom" => array(
                    array(""),
                    array(""),
                    array(""),
                    array("")
                ),
                "data" => array(
                    array(""),
                    array(""),
                    array(""),
                    array(""),
                ),
            ),
            "base_url" => base_url(),
            "syarathapus" => array(
                // engine: tetap disediakan walau kosong
            ),
        );

        // =========================================================
        // variable for model
        // =========================================================
        // =========================================================
        // FIX UTAMA SQL 1064:
        // JANGAN taruh JOIN di string $this->tabel.
        // Karena CI Query Builder akan membacktick seluruh FROM string
        // dan menghasilkan SQL invalid seperti:
        // FROM `t_pembeliansuplyer_d a left join ... on` `a`.`idtransaksi=b`.`idtransaksi`
        //
        // Model engine Anda SUDAH melakukan JOIN ke header (alias b),
        // terlihat di query error: "LEFT JOIN t_pembeliansuplyer_h b ON ..."
        // Jadi di controller cukup base table + alias saja.
        // =========================================================
        $this->tabel = "t_pembeliansuplyer_d a";

        // =========================================================
        // UPDATED: column_order harus mengikuti urutan tampilkolom
        // (#, tanggal, sales, no pembelian, kode, nama, alamat, kategori, sub, produk, qty, harga, total, foto)
        // =========================================================
        $this->column_order = [
            null,                   // No
            "b.tanggal_pembelian",  // Tanggal Pembelian

            // =========================
            // UPDATED: Sales di index 2
            // Order dimatikan (null) agar tidak bentrok jika model belum join m_user
            // =========================
            null,                   // Sales

            // =========================
            // UPDATED: idtransaksi diganti nomor pembelian
            // =========================
            "b.no_pembelian",       // No Pembelian
            "b.kode_supplier",      // Kode Supplier
            "b.nama_supplier",      // Nama Supplier
            "b.alamat",             // Alamat
            "b.kategori",           // Kategori
            "b.sub_kategori",       // Sub Kategori
            "a.nama_produk",        // Nama Produk
            "a.qty",                // Qty
            "a.harga",              // Harga
            "a.total",              // Total
            "a.foto_bukti",         // Foto Bukti
        ];

        // =========================================================
        // UPDATED: column_search tidak wajib sejajar indeks, tapi biar rapi ikuti urutan tampil.
        // Sales tetap tidak dimasukkan ke SQL search karena sumbernya bisa dari map (fallback).
        // =========================================================
        $this->column_search = [
            "b.tanggal_pembelian",
            "b.no_pembelian",
            "b.kode_supplier",
            "b.nama_supplier",
            "b.alamat",
            "b.kategori",
            "b.sub_kategori",
            "a.nama_produk",
            "a.qty",
            "a.harga",
            "a.total",
        ];

        // =========================
        // FIX: default order wajib ada agar model/engine tidak crash
        // (banyak engine DataTables mengasumsikan $order array)
        // =========================
        $this->order = array("b.tanggal_pembelian" => "desc");

        // engine input-edit items (dipertahankan)
        $this->ie_items = array(
            array(
                "nm" => "kode", "label" => "Kode", "maxlength" => 50,
                "jns"  => "text", "readonly" => true,
                "unik" => "Y", "required" => "Y"
            ),
            array(
                "nm" => "nama",
                "label" => "Nama",
                "maxlength" => 50,
                "jns"  => "text",
                "readonly" => false,
                "unik" => "Y",
                "required" => "Y"
            ),
            array(
                "nm" => "idkelompok", "label" => "Kelompok", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,kelompoklaporanpembeliansuplyer from m_kelompoklaporanpembeliansuplyer where isdeleted=0",
                "base_kolom" => "kelompoklaporanpembeliansuplyer", "base_tabel" => "m_merklaporanpembeliansuplyer",
                "unik" => "T", "required" => "Y"
            ),
            array(
                "nm" => "idtype", "label" => "Type", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki
                                 from
                                 m_typelaporanpembeliansuplyer a
                                 left join m_kategorilaporanpembeliansuplyer b
                                 on a.idkategori=b.id
                                 where a.isdeleted=0",
                "base_kolom" => "iki", "base_tabel" => "",
                "unik" => "T", "required" => "Y"
            ),
            array(
                "nm" => "idmerk", "label" => "Merk", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,merk from m_merklaporanpembeliansuplyer where isdeleted=0",
                "base_kolom" => "merk", "base_tabel" => "m_merklaporanpembeliansuplyer",
                "unik" => "T", "required" => "Y"
            ),
            array(
                "nm" => "idsatuan", "label" => "Satuan", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,satuan from m_satuanlaporanpembeliansuplyer where isdeleted=0",
                "base_kolom" => "satuan", "base_tabel" => "m_merklaporanpembeliansuplyer",
                "unik" => "T", "required" => "Y"
            ),
        );
    }

    // =========================
    // NEW: helper mapping sales dari m_user (1 query, bukan N+1)
    // =========================
    private function _extract_sales_id($dt)
    {
        $candidates = [
            'idsales',
            'id_sales',
            'idusersales',
            'iduser_sales',
            'idsales_asdivisi',
            'idsalesasdivisi',
            'id_salesman',
            'id_salesman_user',
        ];

        foreach ($candidates as $k) {
            if (is_object($dt) && isset($dt->{$k}) && trim((string)$dt->{$k}) !== '') {
                return (string)$dt->{$k};
            }
            if (is_array($dt) && isset($dt[$k]) && trim((string)$dt[$k]) !== '') {
                return (string)$dt[$k];
            }
        }
        return '';
    }

    private function _build_sales_name_from_row(array $r)
    {
        $nd = isset($r['namadepan']) ? trim((string)$r['namadepan']) : '';
        $nb = isset($r['namabelakang']) ? trim((string)$r['namabelakang']) : '';
        $nm = trim($nd . ' ' . $nb);

        if ($nm !== '') return $nm;

        $user = isset($r['user']) ? trim((string)$r['user']) : '';
        if ($user !== '') return $user;

        $email = isset($r['email']) ? trim((string)$r['email']) : '';
        if ($email !== '') return $email;

        return '-';
    }

    private function _prefetch_sales_map($list)
    {
        $ids = [];
        if (is_array($list)) {
            foreach ($list as $dt) {
                // kalau model sudah provide sales string, tidak perlu map id
                if (is_object($dt) && isset($dt->sales) && trim((string)$dt->sales) !== '') {
                    continue;
                }
                $id = $this->_extract_sales_id($dt);
                if ($id !== '') $ids[$id] = true;
            }
        }

        if (!count($ids)) return [];

        $rows = $this->db
            ->select('id, namadepan, namabelakang, user, email')
            ->from('m_user')
            ->where('isdeleted', 0)
            ->where_in('id', array_keys($ids))
            ->get()
            ->result_array();

        $map = [];
        foreach ($rows as $r) {
            $id = isset($r['id']) ? (string)$r['id'] : '';
            if ($id === '') continue;
            $map[$id] = $this->_build_sales_name_from_row($r);
        }
        return $map;
    }

    private function _resolve_sales_name($dt, array $salesMap)
    {
        // jika model sudah mengirimkan sales (join di model), pakai itu
        if (is_object($dt) && isset($dt->sales) && trim((string)$dt->sales) !== '') {
            return (string)$dt->sales;
        }
        if (is_array($dt) && isset($dt['sales']) && trim((string)$dt['sales']) !== '') {
            return (string)$dt['sales'];
        }

        $id = $this->_extract_sales_id($dt);
        if ($id !== '' && isset($salesMap[$id])) return $salesMap[$id];

        return '-';
    }

    private function _build_no_pembelian_fallback($dt)
    {
        // Prioritas: no_pembelian (kolom baru di header)
        if (isset($dt->no_pembelian) && trim((string)$dt->no_pembelian) !== "") {
            return (string)$dt->no_pembelian;
        }

        // Fallback: kalau model sudah menyiapkan "kode" (misal PB2025...),
        // pakai itu (beberapa engine lama mengisi field ini).
        if (isset($dt->kode) && trim((string)$dt->kode) !== "") {
            return (string)$dt->kode;
        }

        // Fallback: bentuk manual jika ada id header dan tanggal
        $idHeader = isset($dt->id) ? (int)$dt->id : 0;
        $tgl = '';
        if (isset($dt->tanggal_pembelian) && trim((string)$dt->tanggal_pembelian) !== '') {
            $tgl = (string)$dt->tanggal_pembelian;
        } elseif (isset($dt->created) && trim((string)$dt->created) !== '') {
            $tgl = (string)$dt->created;
        }

        if ($idHeader > 0 && $tgl !== '') {
            $ymd = date('Ymd', strtotime($tgl));
            return 'PB' . $ymd . str_pad((string)$idHeader, 4, '0', STR_PAD_LEFT);
        }

        // Last resort: jangan kosong total
        if (isset($dt->idtransaksi) && trim((string)$dt->idtransaksi) !== "") {
            return (string)$dt->idtransaksi;
        }

        return "";
    }

    public function index()
    {
        $kopjudul = getKopJudul();
        $master = $this->master;
        $judul = $master['judul'];
        $data["scope"] = $this->scope;
        $namastore = "";

        if ($this->scope == "store") {
            $iddivisi = $this->session->userdata("iddivisi");
            $div = $this->db->query("select * from divisi where id='$iddivisi'")->row_array();
            $namastore = isset($div["name"]) ? $div["name"] : "";
        }

        $this->session->set_userdata(
            array(
                "menuaktif" => $master["menuparent"],
                "submenuaktif" => $master["menu"],
                "judul" => $judul . ' | ' . $kopjudul
            )
        );

        $data['master'] = $this->master;
        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
        $iduser         = $this->session->userdata("iduser");
        $user           = $this->db->query("select * from m_user where id='$iduser'")->row_array();
        $data["user"]   = $user;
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
            "assets/plugins/DataTables/extensions/KeyTable/css/keyTable.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/RowReorder/css/rowReorder.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/Select/css/select.bootstrap.min.css",
            "assets/css/daterangepicker/daterangepicker.css",
            "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.css",
            "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
            "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.css",
            "assets/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css",
            "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css",

            // FIX: ini bukan file css, dan bikin 404/Noise
            // "Model_laporanpembeliansuplyer",

            "assets/plugins/select2/dist/css/select2.min.css",
            "assets/css/sevensmarts.css?version=" . $this->lastversion,
            "assets/plugins/bootstrap-combobox/css/bootstrap-combobox.css"
        );

        $data["jspagelevel"]  = array(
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
            "assets/js/app/tabel/tabel" . $this->master["controller"] . ".js?version=" . $this->lastversion,
            "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=" . $this->lastversion,
            "assets/js/app/firebase.js?version=" . $this->lastversion,
        );

        $judul = "Laporan Pembelian Supplier Tanggal " . date("d m Y");

        $data["customscript"] = "
            Sevensmarts.init('" . base_url() . "');
            Tabel.init('" . base_url() . "');
            Highlight.init();
            document.title = '$judul';
            $('#contentWilayah').css('display','none');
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
        // =========================
        // FIX UTAMA DataTables Ajax error:
        // - jangan sampai ada Notice/Warning/HTML keluar
        // - selalu return JSON valid + content-type
        // - defaultkan draw/start/length jika kosong
        // =========================
        $this->output->set_content_type('application/json');

        // =========================
        // SAFETY:
        // CI3 jika db_debug=TRUE dan SQL error -> keluar HTML "Database Error" dan exit
        // Itu penyebab DataTables warning: Ajax error.
        // Maka untuk endpoint AJAX, matikan sementara db_debug.
        // =========================
        $db_debug_old = isset($this->db->db_debug) ? $this->db->db_debug : true;
        $this->db->db_debug = false;

        try {
            $tabel         = $this->tabel;
            $column_order  = $this->column_order;
            $column_search = $this->column_search;
            $order         = $this->order;
            $bulan         = "";

            $draw  = (int) $this->input->post('draw');
            $start = (int) $this->input->post('start');
            $len   = $this->input->post('length');
            if ($len === null || $len === '') {
                $_POST['length'] = 10;
            }

            // Filter tetap dipertahankan (engine builder)
            $filter['idregional']   = $this->input->post("idregional");
            $filter['idarea']       = $this->input->post("idarea");
            $filter['idteamleader'] = $this->input->post("idteamleader");
            $filter['idsales']      = $this->input->post("idsales");
            $filter['datefrom']     = $this->input->post("datefrom");
            $filter['dateto']       = $this->input->post("dateto");

            $filter['opsitampil']   = $this->input->post("opsitampil");
            $filter['idprovinsi']   = $this->input->post("idprovinsi");
            $filter['idkabupaten']  = $this->input->post("idkabupaten");
            $filter['idkecamatan']  = $this->input->post("idkecamatan");
            $filter['idkelurahan']  = $this->input->post("idkelurahan");

            // =========================================================
            // LEGACY (IDJENISPHOTO) - DIKOMENTARI SESUAI PERMINTAAN
            // DULU dipakai sebagai "Jenis Foto".
            // SEKARANG TIDAK DIPAKAI di laporan pembelian supplier.
            // =========================================================
            // $filter['idjenisphoto'] = $this->input->post("idjenisphoto");

            // =========================================================
            // NEW: FILTER KODE SUPPLIER (pengganti idjenisphoto)
            // - dukung 2 nama param untuk kompatibilitas JS lama/baru
            // =========================================================
            $filter['kode_supplier'] = $this->input->post("kode_supplier");
            $filter['kodesupplier']  = $this->input->post("kodesupplier");

            // =========================
            // NEW: KUNCI STATUS - hanya tampil status C
            // (abaikan input user jika ada)
            // =========================
            $filter['status'] = $this->status_only;

            $this->Model_laporanpembeliansuplyer->set_variable($tabel, $column_order, $column_search, $order, $filter);
            $list = $this->Model_laporanpembeliansuplyer->get_datatables();
            if ($list === false) {
                $dbErr = $this->db->error();
                throw new Exception('DB error: ' . (isset($dbErr['message']) ? $dbErr['message'] : 'unknown'));
            }
            if (!is_array($list)) $list = [];

            // =========================
            // NEW: Prefetch nama sales dari m_user (untuk tampil di kolom Sales)
            // =========================
            $salesMap = $this->_prefetch_sales_map($list);

            $data   = array();
            $no     = $start + 1;
            $master = $this->master;

            if ($bulan == "") {
                $bl = date("m");
                $th = date("Y");
            } else {
                $conv = explode("-", $bulan);
                $th   = $conv[0];
                $bl   = $conv[1];
            }

            // helper foto bukti
            $mkImg = function ($filename) {
                if (empty($filename)) return '';
                $src = base_url('assets/images/lampiran/' . ltrim((string)$filename, '/'));
                $src = str_replace(' ', '%20', $src);
                $esc = htmlspecialchars($src, ENT_QUOTES, 'UTF-8');
                return "<img class='klikimage' data-link='{$esc}' src='{$esc}' width='100px' height='100px' style='object-fit:cover;cursor:pointer' />";
            };

            foreach ($list as $dt) {
                $row = array();

                $row[] = $no++;

                // 1) Tanggal Pembelian
                $row[] = isset($dt->tanggal_pembelian) ? $dt->tanggal_pembelian : (isset($dt->tglinvoice) ? $dt->tglinvoice : "");

                // =========================================================
                // UPDATED: Sales dipindah tepat setelah Tanggal Pembelian
                // =========================================================
                $row[] = $this->_resolve_sales_name($dt, $salesMap);

                // 3) No Pembelian
                $row[] = $this->_build_no_pembelian_fallback($dt);

                $row[] = isset($dt->kode_supplier) ? $dt->kode_supplier : (isset($dt->kode_supplier_pt) ? $dt->kode_supplier_pt : "");
                $row[] = isset($dt->nama_supplier) ? $dt->nama_supplier : "";
                $row[] = isset($dt->alamat) ? $dt->alamat : "";
                $row[] = isset($dt->kategori) ? $dt->kategori : "";
                $row[] = isset($dt->sub_kategori) ? $dt->sub_kategori : "";

                $row[] = isset($dt->nama_produk) ? $dt->nama_produk : (isset($dt->produk) ? $dt->produk : "");
                $row[] = isset($dt->qty) ? convMoneyCustom((float)$dt->qty, 0) : convMoneyCustom(0, 0);
                $row[] = isset($dt->harga) ? convMoneyCustom((float)$dt->harga, 0) : convMoneyCustom(0, 0);
                $row[] = isset($dt->total) ? convMoneyCustom((float)$dt->total, 0) : convMoneyCustom(0, 0);

                $row[] = (isset($dt->foto_bukti) && !empty($dt->foto_bukti)) ? $mkImg($dt->foto_bukti) : "";

                $data[] = $row;
            }

            $recordsTotal    = (int) $this->Model_laporanpembeliansuplyer->count_all();
            $recordsFiltered = (int) $this->Model_laporanpembeliansuplyer->count_filtered();

            $output = array(
                "draw"            => $draw,
                "recordsTotal"    => $recordsTotal,
                "recordsFiltered" => $recordsFiltered,
                "data"            => $data,
            );

            // BONUS: kalau CSRF aktif, sekalian kirim token baru (tidak mengganggu bila tidak dipakai)
            if (isset($this->security)) {
                $csrf_name = $this->security->get_csrf_token_name();
                $csrf_hash = $this->security->get_csrf_hash();
                $output[$csrf_name] = $csrf_hash;
            }

            if (ob_get_length()) {
                @ob_end_clean();
            }

            return $this->output->set_output(json_encode($output));
        } catch (Exception $e) {
            log_message('error', 'ajax_list ERROR: ' . $e->getMessage());

            $output = array(
                "draw"            => (int) $this->input->post('draw'),
                "recordsTotal"    => 0,
                "recordsFiltered" => 0,
                "data"            => array(),
                "error"           => "Ajax error (server). Cek log error CI untuk detail.",
            );

            if (isset($this->security)) {
                $csrf_name = $this->security->get_csrf_token_name();
                $csrf_hash = $this->security->get_csrf_hash();
                $output[$csrf_name] = $csrf_hash;
            }

            if (ob_get_length()) {
                @ob_end_clean();
            }

            return $this->output->set_output(json_encode($output));
        } finally {
            // restore
            $this->db->db_debug = $db_debug_old;
        }
    }

    public function ieM7()
    {
        $action = $this->input->post('action');
        $id = $this->input->post("id");
        $data['act'] = $action;
        $data['master'] = $this->master;

        if ($action == "edit") {
            $dt = $this->db->query("select * from m_laporanpembeliansuplyer where id='$id'")->row_array();
            $idkelompok = isset($dt["idkelompok"]) ? $dt["idkelompok"] : "";

            $query = "
                select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki
                from
                m_typelaporanpembeliansuplyer a
                left join m_kategorilaporanpembeliansuplyer b
                on a.idkategori=b.id
                left join m_kelompoklaporanpembeliansuplyer c
                on b.idkelompoklaporanpembeliansuplyer=c.id
                where a.isdeleted=0 and c.id='$idkelompok'
            ";
        } else {
            $query = "
                select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki
                from
                m_typelaporanpembeliansuplyer a
                left join m_kategorilaporanpembeliansuplyer b
                on a.idkategori=b.id
                left join m_kelompoklaporanpembeliansuplyer c
                on b.idkelompoklaporanpembeliansuplyer=c.id
                where a.isdeleted=0 and a.id='kosong'
            ";
        }

        $ie_items = $this->ie_items;
        $ie_items[3]["customquery"] = $query;
        $data['items'] = $ie_items;

        return $this->load->view($this->folderview . '/ieM7', $data);
    }

    public function savehargajual()
    {
        $hasil = $this->Model_laporanpembeliansuplyer->savehargajual();
        $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
    }

    public function savesatuanjual()
    {
        $hasil = $this->Model_laporanpembeliansuplyer->savesatuanjual();
        $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
    }

    public function aksesmenu()
    {
        return $this->load->view($this->folderview . '/aksesmenu');
    }

    public function sethargajual()
    {
        $id = $this->input->post("id");
        $data["idlaporanpembeliansuplyer"] = $this->input->post("id");
        $data["rec"] = $this->db->query("select * from m_laporanpembeliansuplyer where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/sethargajual', $data);
    }

    public function setsatuanjual()
    {
        $id = $this->input->post("id");
        $data["idlaporanpembeliansuplyer"] = $this->input->post("id");
        $datalaporanpembeliansuplyer = $this->db->query("select a.*,b.satuan from m_laporanpembeliansuplyer a left join m_satuanlaporanpembeliansuplyer b
                                        on a.idsatuan=b.id where a.id='$id'")->row_array();
        $data["idsatuan"] = isset($datalaporanpembeliansuplyer["idsatuan"]) ? $datalaporanpembeliansuplyer["idsatuan"] : "";
        $data["satuan"] = isset($datalaporanpembeliansuplyer["satuan"]) ? $datalaporanpembeliansuplyer["satuan"] : "";
        $data["rec"] = $datalaporanpembeliansuplyer;
        return $this->load->view($this->folderview . '/setsatuanjual', $data);
    }

    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_laporanpembeliansuplyer->saveM7($master, $items);
        $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_laporanpembeliansuplyer->saveAkses();
        $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
    }

    public function hpsM7()
    {
        $master = $this->master;
        $tabelmaster = $master['tabel'];
        $syarathapus = $master['syarathapus'];
        $id = $this->input->post("id");
        $hasil = $this->Model_laporanpembeliansuplyer->hpsM7($tabelmaster, $syarathapus, $id);
        $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
    }

    public function uploadcsv()
    {
        $fileName = $_FILES["file"]["name"];
        $extension = pathinfo($fileName, PATHINFO_EXTENSION);
        $fileTemp = $_FILES["file"]["tmp_name"];

        $file = date("YmdHis");
        $nmfile = $file . '.' . $extension;
        $filetujuan = "csv/stok/" . $nmfile;

        if (move_uploaded_file($fileTemp, $filetujuan)) {
            $Sukses = "Y";
            $Pesan  = "Pesan Berhasil";

            $no = -1;
            foreach (file("$filetujuan") as $line) {
                $no++;
                if ($no > 0) {
                    $laporanpembeliansuplyer = str_getcsv($line, ",", "\"");
                    $banyak = count($laporanpembeliansuplyer);
                    if ($banyak == 7) {
                        $type = str_replace("\"", "", $laporanpembeliansuplyer[2]);
                        $merk = str_replace("\"", "", $laporanpembeliansuplyer[3]);
                        $satuan = str_replace("\"", "", $laporanpembeliansuplyer[4]);
                        $kategori = str_replace("\"", "", $laporanpembeliansuplyer[5]);

                        inputType($type);
                        inputMerk($merk);
                        inputSatuan($satuan);
                        inputKategori($kategori);
                    }
                }
            }

            $no = -1;
            $Pesan = "";
            foreach (file("$filetujuan") as $line) {
                $no++;
                if ($no > 0) {
                    $laporanpembeliansuplyer = str_getcsv($line, ",", "\"");
                    $banyak = count($laporanpembeliansuplyer);
                    if ($banyak == 7) {
                        $kode             = str_replace("\"", "", $laporanpembeliansuplyer[0]);
                        $nama             = str_replace("\"", "", $laporanpembeliansuplyer[1]);
                        $new["kode"]      = $kode;
                        $new["nama"]      = $nama;
                        $new["useri"]     = $this->session->userdata("username");
                        $new["created"]   = date("Y-m-d H:i:s");
                        $new["ytupload"]  = "Y";
                        $new["isdeleted"] = 0;

                        $type     = str_replace("\"", "", $laporanpembeliansuplyer[2]);
                        $merk     = str_replace("\"", "", $laporanpembeliansuplyer[3]);
                        $satuan   = str_replace("\"", "", $laporanpembeliansuplyer[4]);
                        $kategori = str_replace("\"", "", $laporanpembeliansuplyer[5]);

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
                            $Pesan  .= "Type Kosong->Line Number $errorline\n";
                            $Sukses = "T";
                        } elseif ($merk == "") {
                            $errorline = $no + 1;
                            $Pesan  .= "Merk Kosong ->Line Number $errorline\n";
                            $Sukses = "T";
                        } elseif ($satuan == "") {
                            $errorline = $no + 1;
                            $Pesan  .= "Satuan Kosong ->Line Number $errorline\n";
                            $Sukses = "T";
                        } elseif ($kategori == "") {
                            $errorline = $no + 1;
                            $Pesan  .= "Kategori Kosong ->Line Number $errorline\n";
                            $Sukses = "T";
                        } elseif ($kode == "") {
                            $errorline = $no + 1;
                            $Pesan  .= "Kode Kosong ->Line Number $errorline\n";
                            $Sukses = "T";
                        } elseif ($nama == "") {
                            $errorline = $no + 1;
                            $Pesan  .= "Nama Kosong ->Line Number $errorline\n";
                            $Sukses = "T";
                        } elseif ($kode != "") {
                            $verifikasi = checkStokExist($kode);
                            if ($verifikasi) {
                                $this->db->set('id', 'UUID()', FALSE);
                                $this->db->insert("m_laporanpembeliansuplyer", $new);
                            }
                        }
                    }
                }
            }

            $hasil = array('Sukses' => $Sukses, "Pesan" => $Pesan);
            $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
        }
    }

    public function getType()
    {
        $idkelompok = $this->input->post("idkelompok");
        $hasil = $this->Model_laporanpembeliansuplyer->getType($idkelompok);
        $this->output->set_content_type('application/json')->set_output(json_encode($hasil));
    }

    public function printData()
    {
        // jika digunakan terus menerus lebih baik autoload
        $this->load->library("Excel/PHPExcel");

        $fileType = 'Excel2007';

        // template absolute path
        $fileName = FCPATH . 'excel/Laporanpembeliansuplyer.xlsx';
        if (!file_exists($fileName)) {
            show_error("Template tidak ditemukan: {$fileName}");
            return;
        }

        $objReader   = PHPExcel_IOFactory::createReader($fileType);
        $objPHPExcel = $objReader->load($fileName);

        $jamcetak = date('d-m-Y H:i:s');
        $user     = $this->session->userdata("username");
        $ketcetak = $jamcetak . ' - ' . $user;

        $tabel         = $this->tabel;
        $column_order  = $this->column_order;
        $column_search = $this->column_search;
        $order         = $this->order;

        $filter['idregional']   = $this->input->post("idregional");
        $filter['idarea']       = $this->input->post("idarea");
        $filter['idteamleader'] = $this->input->post("idteamleader");
        $filter['idsales']      = $this->input->post("idsales");
        $filter['datefrom']     = $this->input->post("datefrom");
        $filter['dateto']       = $this->input->post("dateto");
        $filter['opsitampil']   = $this->input->post("opsitampil");
        $filter['idprovinsi']   = $this->input->post("idprovinsi");
        $filter['idkabupaten']  = $this->input->post("idkabupaten");
        $filter['idkecamatan']  = $this->input->post("idkecamatan");
        $filter['idkelurahan']  = $this->input->post("idkelurahan");

        // =========================================================
        // LEGACY (IDJENISPHOTO) - DIKOMENTARI SESUAI PERMINTAAN
        // =========================================================
        // $filter['idjenisphoto'] = $this->input->post("idjenisphoto");

        // =========================================================
        // NEW: FILTER KODE SUPPLIER (pengganti idjenisphoto)
        // =========================================================
        $filter['kode_supplier'] = $this->input->post("kode_supplier");
        $filter['kodesupplier']  = $this->input->post("kodesupplier");

        // kunci status
        $filter['status'] = $this->status_only;

        // opsi tampilkan foto (true = embed image)
        $excel_foto = ($this->input->post("excelfoto") == "true");

        $periode = formatDateFromDB($filter['datefrom']) . ' - ' . formatDateFromDB($filter['dateto']);
        $_POST['search']['value'] = '';
        $_POST['length'] = -1;

        $this->Model_laporanpembeliansuplyer->set_variable($tabel, $column_order, $column_search, $order, $filter);
        $list = $this->Model_laporanpembeliansuplyer->get_datatables();

        // =========================
        // NEW: Prefetch nama sales dari m_user untuk export
        // =========================
        $salesMap = $this->_prefetch_sales_map($list);

        $tm               = templateExcel();
        $bottomborderthin = $tm["bottomborderthin"];

        $no        = 1;
        $start     = 6;
        $startcell = $start;

        $as = $objPHPExcel->getActiveSheet();

        // =========================================================
        // 1) HEADER: urutan ... Foto Bukti, Qty, Harga, Total (di sebelah foto)
        // =========================================================
        $headersRef = $this->master['tampilkolom'];

        $reorder = function (array $headers) {
            $target = ['Foto Bukti', 'Qty', 'Harga', 'Total'];

            // buang target dulu
            $base = [];
            foreach ($headers as $h) {
                if (!in_array($h, $target, true)) $base[] = $h;
            }

            // append target sesuai urutan yang diminta jika ada di header
            $exists = array_flip($headers);
            foreach ($target as $t) {
                if (isset($exists[$t])) $base[] = $t;
            }

            return $base;
        };
        $headersRef = $reorder($headersRef);

        $keepColCount  = count($headersRef);
        $lastColLetter = PHPExcel_Cell::stringFromColumnIndex($keepColCount - 1);

        $idxFotoBukti = array_search('Foto Bukti', $headersRef, true);
        $idxQty       = array_search('Qty',       $headersRef, true);
        $idxHarga     = array_search('Harga',     $headersRef, true);
        $idxTotal     = array_search('Total',     $headersRef, true);

        $colFromIdx0 = function ($idx0) {
            return ($idx0 === false) ? null : PHPExcel_Cell::stringFromColumnIndex((int)$idx0);
        };

        $colFoto  = $colFromIdx0($idxFotoBukti);
        $colQty   = $colFromIdx0($idxQty);
        $colHarga = $colFromIdx0($idxHarga);
        $colTotal = $colFromIdx0($idxTotal);

        // helper path/url foto
        $makeAbs = function ($f) { return $f ? FCPATH . 'assets/images/lampiran/' . ltrim($f, '/') : ''; };
        $makeUrl = function ($f) { return $f ? base_url('assets/images/lampiran/' . ltrim($f, '/')) : ''; };

        // =========================================================
        // 2) DATA: angka asli (numeric) + foto
        // =========================================================
        $dtcell = [];
        foreach ($list as $dt) {
            ++$start;
            $border = $start - 1;

            $qty   = isset($dt->qty)   ? (float)$dt->qty   : 0;
            $harga = isset($dt->harga) ? (float)$dt->harga : 0;
            $total = isset($dt->total) ? (float)$dt->total : ($qty * $harga);

            $rowAssoc = [
                'No'                => null,
                'Tanggal Pembelian' => isset($dt->tanggal_pembelian) ? $dt->tanggal_pembelian : '',

                // =========================
                // UPDATED: Sales berada setelah Tanggal Pembelian
                // =========================
                'Sales'             => $this->_resolve_sales_name($dt, $salesMap),

                'No Pembelian'      => $this->_build_no_pembelian_fallback($dt),
                'Kode Supplier'     => isset($dt->kode_supplier) ? $dt->kode_supplier : '',
                'Nama Supplier'     => isset($dt->nama_supplier) ? $dt->nama_supplier : '',
                'Alamat'            => isset($dt->alamat) ? $dt->alamat : '',
                'Kategori'          => isset($dt->kategori) ? $dt->kategori : '',
                'Sub Kategori'      => isset($dt->sub_kategori) ? $dt->sub_kategori : '',
                'Nama Produk'       => isset($dt->nama_produk) ? $dt->nama_produk : '',

                // angka asli
                'Qty'               => $qty,
                'Harga'             => $harga,
                'Total'             => $total,

                // Foto Bukti: jika embed foto, cell kosong; jika tidak, isi URL
                'Foto Bukti'        => (!empty($dt->foto_bukti)) ? ($excel_foto ? '' : $makeUrl($dt->foto_bukti)) : '',
            ];

            $row = [];
            $row[] = $no++;

            foreach (array_slice($headersRef, 1) as $title) {
                $row[] = array_key_exists($title, $rowAssoc) ? $rowAssoc[$title] : '';
            }

            $as->getStyle("A{$border}:{$lastColLetter}{$border}")->applyFromArray($bottomborderthin);
            $dtcell[] = $row;
        }

        // header atas
        $namainstansi = strtoupper(getIdentity("juduldepan"));
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A1', $namainstansi);
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A3', "Periode " . $periode);

        // =========================================================
        // 3) Tulis header tabel + style header
        // =========================================================
        $cellstart = "A" . ($startcell - 1);
        $as->fromArray([$headersRef], null, $cellstart);

        $headerRow       = $startcell - 1;
        $headerRange     = "A{$headerRow}:{$lastColLetter}{$headerRow}";
        $firstHeaderStyle = $as->getStyle("A{$headerRow}");
        $as->duplicateStyle($firstHeaderStyle, $headerRange);

        // =========================================================
        // 4) CUT kolom template yang berlebih (Headers di kanan)
        //     taruh setelah header ditulis, sebelum data ditulis
        // =========================================================
        $highestTplColLetter = $as->getHighestColumn();
        $highestTplColIndex  = PHPExcel_Cell::columnIndexFromString($highestTplColLetter); // 1-based
        $keepLastColIndex    = $keepColCount; // 1-based

        $lastDataRow = $startcell + max(0, count($dtcell) - 1);

        if ($highestTplColIndex > $keepLastColIndex) {
            for ($ci = $keepLastColIndex + 1; $ci <= $highestTplColIndex; $ci++) {
                $colLetter = PHPExcel_Cell::stringFromColumnIndex($ci - 1); // 0-based

                $v     = (string)$as->getCell($colLetter . $headerRow)->getValue();
                $vNorm = strtolower(trim(preg_replace('/\s+/u', ' ', $v)));

                // placeholder: headers/header/kosong
                $isPlaceholder = ($vNorm === '' || $vNorm === 'headers' || $vNorm === 'header');
                if (!$isPlaceholder) continue;

                // kosongkan header placeholder
                $as->setCellValue($colLetter . $headerRow, '');

                // kosongkan area data
                if ($lastDataRow >= $startcell) {
                    for ($rr = $startcell; $rr <= $lastDataRow; $rr++) {
                        $as->setCellValue($colLetter . $rr, '');
                    }
                }

                // hide kolom
                $as->getColumnDimension($colLetter)->setVisible(false);
                $as->getColumnDimension($colLetter)->setWidth(2);
            }

            // batasi print area supaya Excel tidak melebar ke kanan
            $as->getPageSetup()->setPrintArea("A1:{$lastColLetter}{$lastDataRow}");
        }

        // =========================================================
        // 5) Tulis data tabel
        // =========================================================
        $cellstart = "A" . $startcell;
        $as->fromArray($dtcell, null, $cellstart);

        // =========================================================
        // 6) Format angka (Qty/Harga/Total) agar tampil nilai sebenarnya
        // =========================================================
        $fmtInt = '#,##0';

        if ($colQty) {
            $as->getStyle("{$colQty}{$startcell}:{$colQty}{$lastDataRow}")
                ->getNumberFormat()->setFormatCode($fmtInt);
            $as->getStyle("{$colQty}{$startcell}:{$colQty}{$lastDataRow}")
                ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        }
        if ($colHarga) {
            $as->getStyle("{$colHarga}{$startcell}:{$colHarga}{$lastDataRow}")
                ->getNumberFormat()->setFormatCode($fmtInt);
            $as->getStyle("{$colHarga}{$startcell}:{$colHarga}{$lastDataRow}")
                ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        }
        if ($colTotal) {
            $as->getStyle("{$colTotal}{$startcell}:{$colTotal}{$lastDataRow}")
                ->getNumberFormat()->setFormatCode($fmtInt);
            $as->getStyle("{$colTotal}{$startcell}:{$colTotal}{$lastDataRow}")
                ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        }

        // =========================================================
        // 7) Auto size kolom (kecuali kolom foto jika embed)
        // =========================================================
        $col = 'A';
        foreach ($headersRef as $tampilkolom) {
            if ($excel_foto && $tampilkolom === 'Foto Bukti' && $colFoto) {
                // nanti di-set manual width
                $as->getColumnDimension($colFoto)->setAutoSize(false);
                $col++;
                continue;
            }
            $as->getColumnDimension($col)->setAutoSize(true);
            $col++;
        }

        // =========================================================
        // 8) Embed gambar (kolom Foto Bukti)
        // =========================================================
        if ($excel_foto && $colFoto) {
            $row  = $startcell;
            $img_w = 70;
            $img_h = 90;

            // lebar kolom foto stabil
            $as->getColumnDimension($colFoto)->setWidth(
                PHPExcel_Shared_Drawing::pixelsToCellDimension($img_w, $objPHPExcel->getDefaultStyle()->getFont())
            );
            $as->getColumnDimension($colFoto)->setAutoSize(false);

            foreach ($list as $dt) {
                $as->getRowDimension($row)->setRowHeight($img_h * .75);

                if (!empty($dt->foto_bukti)) {
                    $img = $makeAbs($dt->foto_bukti);
                    if (file_exists($img)) {
                        excelDrawImage($as, $colFoto . $row, $img, $img_w, $img_h);
                    }
                }

                $row++;
            }
        }

        // =========================================================
        // OUTPUT
        // =========================================================
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $date = date("YmdHi");

        header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
        header("Cache-Control: no-store, no-cache, must-revalidate");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=Laporanpembeliansuplyer_$date.xlsx");

        $objWriter->save("php://output");
    }

    // ------------------
    // BOKI
    // ------------------

    public function printDataExcel()
    {
        $this->load->library("Excel/PHPExcel");

        $fileType = 'Excel2007';

        // FIX: absolute path (jangan relatif)
        $fileName = FCPATH . 'excel/Laporanpembeliansuplyerblank.xlsx';
        if (!file_exists($fileName)) {
            show_error("Template tidak ditemukan: {$fileName}");
            return;
        }

        $objReader   = PHPExcel_IOFactory::createReader($fileType);
        $objPHPExcel = $objReader->load($fileName);

        $tabel         = $this->tabel;
        $column_order  = $this->column_order;
        $column_search = $this->column_search;
        $order         = $this->order;

        $filter['idregional']   = $this->input->post("idregional");
        $filter['idarea']       = $this->input->post("idarea");
        $filter['idteamleader'] = $this->input->post("idteamleader");
        $filter['idsales']      = $this->input->post("idsales");
        $filter['datefrom']     = $this->input->post("datefrom");
        $filter['dateto']       = $this->input->post("dateto");
        $filter['opsitampil']   = $this->input->post("opsitampil");
        $filter['idprovinsi']   = $this->input->post("idprovinsi");
        $filter['idkabupaten']  = $this->input->post("idkabupaten");
        $filter['idkecamatan']  = $this->input->post("idkecamatan");
        $filter['idkelurahan']  = $this->input->post("idkelurahan");

        // =========================================================
        // LEGACY (IDJENISPHOTO) - DIKOMENTARI SESUAI PERMINTAAN
        // =========================================================
        // $filter['idjenisphoto'] = $this->input->post("idjenisphoto");

        // =========================================================
        // NEW: FILTER KODE SUPPLIER (pengganti idjenisphoto)
        // =========================================================
        $filter['kode_supplier'] = $this->input->post("kode_supplier");
        $filter['kodesupplier']  = $this->input->post("kodesupplier");

        // KUNCI STATUS - hanya tampil status C
        $filter['status'] = $this->status_only;

        // default method ini memang selalu embed foto
        $excel_foto = true;

        $_POST['search']['value'] = '';
        $_POST['length']          = -1;

        $this->Model_laporanpembeliansuplyer->set_variable(
            $tabel,
            $column_order,
            $column_search,
            $order,
            $filter
        );
        $list = $this->Model_laporanpembeliansuplyer->get_datatables();

        // =========================
        // NEW: Prefetch nama sales dari m_user untuk export blank
        // =========================
        $salesMap = $this->_prefetch_sales_map($list);

        $tm               = templateExcel();
        $bottomborderthin = $tm["bottomborderthin"];

        /** @var PHPExcel_Worksheet $as */
        $as = $objPHPExcel->getActiveSheet();

        // =========================
        // START ROW
        // =========================
        $no        = 1;
        $startcell = 2;               // data mulai row 2
        $headerRow = $startcell - 1;  // header di row 1

        // =========================
        // 1) HEADER: samakan urutan seperti web (... Qty, Harga, Total, Foto Bukti)
        // =========================
        $headersRef = $this->master['tampilkolom'];

        $reorder = function (array $headers) {
            $target = ['Qty', 'Harga', 'Total', 'Foto Bukti'];

            // buang target dulu
            $base = [];
            foreach ($headers as $h) {
                if (!in_array($h, $target, true)) $base[] = $h;
            }

            // append target sesuai urutan web
            $exists = array_flip($headers);
            foreach ($target as $t) {
                if (isset($exists[$t])) $base[] = $t;
            }
            return $base;
        };
        $headersRef = $reorder($headersRef);

        $keepColCount  = count($headersRef);
        $lastColLetter = PHPExcel_Cell::stringFromColumnIndex($keepColCount - 1);

        $idxQty       = array_search('Qty',       $headersRef, true);
        $idxHarga     = array_search('Harga',     $headersRef, true);
        $idxTotal     = array_search('Total',     $headersRef, true);
        $idxFotoBukti = array_search('Foto Bukti', $headersRef, true);

        $colFromIdx0 = function ($idx0) {
            return ($idx0 === false) ? null : PHPExcel_Cell::stringFromColumnIndex((int)$idx0);
        };

        $colQty   = $colFromIdx0($idxQty);
        $colHarga = $colFromIdx0($idxHarga);
        $colTotal = $colFromIdx0($idxTotal);
        $colFoto  = $colFromIdx0($idxFotoBukti);

        // helper path/url foto
        $makeAbs = function ($f) {
            return $f ? FCPATH . 'assets/images/lampiran/' . ltrim($f, '/') : '';
        };
        $makeUrl = function ($f) {
            return $f ? base_url('assets/images/lampiran/' . ltrim($f, '/')) : '';
        };

        // =========================
        // 2) TULIS HEADER KE SHEET
        // =========================
        $as->fromArray([$headersRef], null, "A{$headerRow}");

        // samakan style header sepanjang kolom yang dipakai (mengikuti style A1)
        $headerRange      = "A{$headerRow}:{$lastColLetter}{$headerRow}";
        $firstHeaderStyle = $as->getStyle("A{$headerRow}");
        $as->duplicateStyle($firstHeaderStyle, $headerRange);

        // border header
        $as->getStyle($headerRange)->applyFromArray($bottomborderthin);

        // alignment header center
        $as->getStyle($headerRange)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
            ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        // =========================
        // 3) DATA: angka asli (numeric) supaya tidak jadi 13,5
        // =========================
        $dtcell = [];
        $rowCursor = $startcell;

        foreach ($list as $dt) {
            $qty   = isset($dt->qty)   ? (float)$dt->qty   : 0;
            $harga = isset($dt->harga) ? (float)$dt->harga : 0;
            $total = isset($dt->total) ? (float)$dt->total : ($qty * $harga);

            $rowAssoc = [
                'No'                => null,
                'Tanggal Pembelian' => isset($dt->tanggal_pembelian) ? $dt->tanggal_pembelian : '',

                // =========================
                // UPDATED: Sales berada setelah Tanggal Pembelian
                // =========================
                'Sales'             => $this->_resolve_sales_name($dt, $salesMap),

                'No Pembelian'      => $this->_build_no_pembelian_fallback($dt),
                'Kode Supplier'     => isset($dt->kode_supplier) ? $dt->kode_supplier : '',
                'Nama Supplier'     => isset($dt->nama_supplier) ? $dt->nama_supplier : '',
                'Alamat'            => isset($dt->alamat) ? $dt->alamat : '',
                'Kategori'          => isset($dt->kategori) ? $dt->kategori : '',
                'Sub Kategori'      => isset($dt->sub_kategori) ? $dt->sub_kategori : '',
                'Nama Produk'       => isset($dt->nama_produk) ? $dt->nama_produk : '',

                // NUMERIC (nilai sebenarnya)
                'Qty'               => $qty,
                'Harga'             => $harga,
                'Total'             => $total,

                // Foto: kalau embed gambar, cell kosong; kalau tidak embed, isi URL
                'Foto Bukti'        => (!empty($dt->foto_bukti)) ? ($excel_foto ? '' : $makeUrl($dt->foto_bukti)) : '',
            ];

            $row = [];
            $row[] = $no++;

            foreach (array_slice($headersRef, 1) as $title) {
                $row[] = array_key_exists($title, $rowAssoc) ? $rowAssoc[$title] : '';
            }

            $dtcell[] = $row;
            $rowCursor++;
        }

        // tulis data
        $as->fromArray($dtcell, null, "A{$startcell}");

        // =========================
        // 4) FORMAT ANGKA: Qty/Harga/Total
        // =========================
        $lastDataRow = $startcell + max(0, count($dtcell) - 1);

        $fmtInt = '#,##0';
        if ($lastDataRow >= $startcell) {
            if ($colQty) {
                $as->getStyle("{$colQty}{$startcell}:{$colQty}{$lastDataRow}")
                    ->getNumberFormat()->setFormatCode($fmtInt);
                $as->getStyle("{$colQty}{$startcell}:{$colQty}{$lastDataRow}")
                    ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            }
            if ($colHarga) {
                $as->getStyle("{$colHarga}{$startcell}:{$colHarga}{$lastDataRow}")
                    ->getNumberFormat()->setFormatCode($fmtInt);
                $as->getStyle("{$colHarga}{$startcell}:{$colHarga}{$lastDataRow}")
                    ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            }
            if ($colTotal) {
                $as->getStyle("{$colTotal}{$startcell}:{$colTotal}{$lastDataRow}")
                    ->getNumberFormat()->setFormatCode($fmtInt);
                $as->getStyle("{$colTotal}{$startcell}:{$colTotal}{$lastDataRow}")
                    ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            }
        }

        // =========================
        // 5) BORDER BARIS DATA
        // =========================
        for ($r = $startcell; $r <= $lastDataRow; $r++) {
            $as->getStyle("A{$r}:{$lastColLetter}{$r}")
                ->applyFromArray($bottomborderthin);
            $as->getStyle("A{$r}:{$lastColLetter}{$r}")
                ->getAlignment()
                ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        }

        // =========================
        // 6) CUT HEADER BERLEBIH DARI TEMPLATE (kolom kanan bertuliskan "Headers")
        // =========================
        $highestTplColLetter = $as->getHighestColumn();
        $highestTplColIndex  = PHPExcel_Cell::columnIndexFromString($highestTplColLetter); // 1-based
        $keepLastColIndex    = $keepColCount; // 1-based

        if ($highestTplColIndex > $keepLastColIndex) {
            for ($ci = $keepLastColIndex + 1; $ci <= $highestTplColIndex; $ci++) {
                $colLetter = PHPExcel_Cell::stringFromColumnIndex($ci - 1); // 0-based
                $v = $as->getCell($colLetter . $headerRow)->getValue();

                // hanya kolom placeholder "Headers"
                if (trim((string)$v) !== 'Headers') continue;

                // kosongkan header & data area
                $as->setCellValue($colLetter . $headerRow, '');
                if ($lastDataRow >= $startcell) {
                    for ($rr = $startcell; $rr <= $lastDataRow; $rr++) {
                        $as->setCellValue($colLetter . $rr, '');
                    }
                }

                // sembunyikan kolom
                $as->getColumnDimension($colLetter)->setVisible(false);
            }
        }

        // =========================
        // 7) SET WIDTH: autosize kolom teks, fixed untuk foto
        // =========================
        // autosize semua kecuali foto (kalau embed)
        $colLetter = 'A';
        foreach ($headersRef as $h) {
            if ($excel_foto && $h === 'Foto Bukti' && $colFoto) {
                $as->getColumnDimension($colFoto)->setAutoSize(false);
            } else {
                $as->getColumnDimension($colLetter)->setAutoSize(true);
            }
            $colLetter++;
        }

        // =========================
        // 8) EMBED IMAGES di kolom Foto Bukti
        // =========================
        if ($excel_foto && $colFoto) {
            $img_w = 70;
            $img_h = 90;

            // lebar kolom foto stabil
            $as->getColumnDimension($colFoto)->setWidth(
                PHPExcel_Shared_Drawing::pixelsToCellDimension(
                    $img_w,
                    $objPHPExcel->getDefaultStyle()->getFont()
                )
            );
            $as->getColumnDimension($colFoto)->setAutoSize(false);

            $row = $startcell;
            foreach ($list as $dt) {
                $as->getRowDimension($row)->setRowHeight($img_h * .75);

                if (!empty($dt->foto_bukti)) {
                    $img = $makeAbs($dt->foto_bukti);
                    if (file_exists($img)) {
                        excelDrawImage($as, $colFoto . $row, $img, $img_w, $img_h);
                    }
                }
                $row++;
            }
        }

        // =========================
        // 9) OUTPUT
        // =========================
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');

        while (ob_get_level() > 0) { @ob_end_clean(); }

        $namaFile = 'Laporan Pembelian Supplier Tanggal ' . date('d m Y') . '.xlsx';

        header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
        header("Cache-Control: no-store, no-cache, must-revalidate");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header('X-Content-Type-Options: nosniff');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $namaFile . '"');

        $objWriter->save("php://output");
        exit;
    }

    public function print_png()
    {
        log_message('error', 'print_png() START method=' . $this->input->method(true));

        // Hindari output sebelum header PNG
        @ini_set('display_errors', '0');
        while (ob_get_level() > 0) { @ob_end_clean(); }

        try {
            // ===== Filter (pembelian suplyer) =====
            // Tetap pakai get_post supaya aman untuk GET/POST/AJAX
            $filter = [
                'idregional'        => $this->input->get_post('idregional'),
                'idarea'            => $this->input->get_post('idarea'),
                'idteamleader'      => $this->input->get_post('idteamleader'),
                'idsales'           => $this->input->get_post('idsales'),
                'idsales_asdivisi'  => $this->input->get_post('idsales_asdivisi'),
                'datefrom'          => $this->input->get_post('datefrom'),
                'dateto'            => $this->input->get_post('dateto'),
                'opsitampil'        => $this->input->get_post('opsitampil'),

                // filter supplier
                'kode_supplier'     => $this->input->get_post('kode_supplier'),
                'idsuplyer'         => $this->input->get_post('idsuplyer'),

                // opsional jika masih dipakai di form Anda
                'kategori'          => $this->input->get_post('kategori'),
                'sub_kategori'      => $this->input->get_post('sub_kategori'),
            ];
            log_message('error', 'print_png() filter: ' . json_encode($filter));

            // ===== Set variable untuk model laporan pembelian suplyer =====
            $this->Model_laporanpembeliansuplyer->set_variable(
                $this->tabel,
                $this->column_order,
                $this->column_search,
                $this->order,
                $filter
            );

            // Ambil SEMUA data (method model ini harus tidak pakai limit DataTables)
            $list = $this->Model_laporanpembeliansuplyer->get_datatables_png();

            if (!is_array($list) || !count($list)) {
                show_error('Tidak ada data untuk periode/filter ini.');
                return;
            }
            log_message('error', 'print_png() total row: ' . count($list));

            // ===== Lengkapi data yang dibutuhkan renderer (DATA ONLY) =====
            // Foto bukti: jika yang disimpan hanya filename, ubah jadi URL absolut
            $mkUrlFotoBukti = function ($filename) {
                $v = trim((string)$filename);
                if ($v === '') return '';
                if (preg_match('~^https?://~i', $v)) return $v;

                // Sesuaikan folder bila di project Anda berbeda:
                // paling umum: assets/images/lampiran/
                return base_url('assets/images/lampiran/' . ltrim($v, '/'));
            };

            $i = 0;
            foreach ($list as &$row) {
                $i++;

                // Normalisasi: row bisa object atau array
                $isObj = is_object($row);

                // =========================
                // 1) SALES
                // =========================
                // Renderer PNG (sesuai screenshot) membutuhkan key: "sales"
                // Sumber paling pas dari header umumnya: h.useri
                if ($isObj) {
                    $sales = '';
                    if (isset($row->sales) && trim((string)$row->sales) !== '') {
                        $sales = (string)$row->sales;
                    } elseif (isset($row->useri) && trim((string)$row->useri) !== '') {
                        $sales = (string)$row->useri;
                    } elseif (isset($row->nama_sales) && trim((string)$row->nama_sales) !== '') {
                        $sales = (string)$row->nama_sales;
                    } elseif (isset($row->Sales) && trim((string)$row->Sales) !== '') {
                        $sales = (string)$row->Sales;
                    }
                    $row->sales = $sales;
                } else {
                    $sales = '';
                    if (isset($row['sales']) && trim((string)$row['sales']) !== '') {
                        $sales = (string)$row['sales'];
                    } elseif (isset($row['useri']) && trim((string)$row['useri']) !== '') {
                        $sales = (string)$row['useri'];
                    } elseif (isset($row['nama_sales']) && trim((string)$row['nama_sales']) !== '') {
                        $sales = (string)$row['nama_sales'];
                    } elseif (isset($row['Sales']) && trim((string)$row['Sales']) !== '') {
                        $sales = (string)$row['Sales'];
                    }
                    $row['sales'] = $sales;
                }

                // =========================
                // 2) FOTO BUKTI
                // =========================
                // Renderer pakai: foto_bukti
                $rawFoto = '';
                if ($isObj) {
                    if (isset($row->foto_bukti))      $rawFoto = (string)$row->foto_bukti;
                    elseif (isset($row->FotoBukti))   $rawFoto = (string)$row->FotoBukti;
                    elseif (isset($row->foto))        $rawFoto = (string)$row->foto;
                } else {
                    if (isset($row['foto_bukti']))    $rawFoto = (string)$row['foto_bukti'];
                    elseif (isset($row['FotoBukti'])) $rawFoto = (string)$row['FotoBukti'];
                    elseif (isset($row['foto']))      $rawFoto = (string)$row['foto'];
                }

                $fotoUrl = ($rawFoto !== '') ? $mkUrlFotoBukti($rawFoto) : '';

                if ($isObj) {
                    $row->foto_bukti = $fotoUrl;
                    // alias bila ada template lama
                    $row->FotoBukti  = $row->foto_bukti;

                    // normalisasi kode supplier
                    if (isset($row->kode_supplier)) $row->kode_supplier = trim((string)$row->kode_supplier);
                } else {
                    $row['foto_bukti'] = $fotoUrl;
                    $row['FotoBukti']  = $row['foto_bukti'];

                    if (isset($row['kode_supplier'])) $row['kode_supplier'] = trim((string)$row['kode_supplier']);
                }

                // =========================
                // 3) Pastikan numeric rapi (opsional)
                // =========================
                if ($isObj) {
                    if (isset($row->qty) && $row->qty === null)       $row->qty   = 0;
                    if (isset($row->harga) && $row->harga === null)   $row->harga = 0;
                    if (isset($row->total) && $row->total === null)   $row->total = 0;
                } else {
                    if (array_key_exists('qty', $row) && $row['qty'] === null)       $row['qty'] = 0;
                    if (array_key_exists('harga', $row) && $row['harga'] === null)   $row['harga'] = 0;
                    if (array_key_exists('total', $row) && $row['total'] === null)   $row['total'] = 0;
                }

                // Log sampling ringan
                if ($i <= 5) {
                    $no = $isObj ? ($row->no_pembelian ?? '') : ($row['no_pembelian'] ?? '');
                    $ks = $isObj ? ($row->kode_supplier ?? '') : ($row['kode_supplier'] ?? '');
                    $sl = $isObj ? ($row->sales ?? '') : ($row['sales'] ?? '');
                    log_message('error', sprintf(
                        'row#%d no_pembelian=%s sales=%s kode_supplier=%s foto_bukti=%s',
                        $i, $no, $sl, $ks, $fotoUrl
                    ));
                }
            }
            unset($row);

            log_message('error', 'print_png() data prepared, render via SmdPngReportLandscape');

            // ===== Load renderer (WAJIB DARI VIEWS) =====
            if (!class_exists('SmdPngReportLandscape', false)) {
                $rendererPath = APPPATH . 'views/global/laporanpembeliansuplyer/SmdPngReportLandscape.php';
                if (!is_file($rendererPath)) {
                    log_message('error', 'Renderer PNG tidak ditemukan: ' . $rendererPath);
                    show_error('Renderer PNG tidak ditemukan: ' . $rendererPath, 500);
                    return;
                }
                require_once $rendererPath;
            }

            // Ambil opsi/layout via query; filename + mode juga
            list($opt, $theme, $filename, $mode) = SmdPngReportLandscape::parseRequest($this->input->get());
            $mode = strtolower((string)($this->input->get_post('mode') ?: $mode));
            log_message('error', 'print_png() mode=' . $mode);

            $rep = new SmdPngReportLandscape($opt, $theme);
            $rep->setData($list)->setFilter($filter);

            // default filename kalau kosong
            if (!$filename) {
                $filename = $rep->getDownloadFilename(); // laporan_pembeliansuplyer_landscape-YYYY-MM-DD
            }

            // ===== Mode JSON → pages base64 =====
            if ($mode === 'json') {
                $pages = $rep->renderAllPagesBase64(6); // quality 0..9
                if (empty($pages)) {
                    return $this->output->set_status_header(500)
                        ->set_content_type('application/json')
                        ->set_output(json_encode(['ok' => false, 'error' => 'Gagal merender halaman PNG']));
                }

                $rowsInfo = $rep->rowsInfo();
                $capacity = $rep->pageCapacityProbe();

                return $this->output->set_content_type('application/json')
                    ->set_output(json_encode([
                        'ok'            => true,
                        'filename'      => $filename,
                        'pages'         => $pages,
                        'rows_info'     => $rowsInfo,
                        'page_capacity' => $capacity,
                    ]));
            }

            // ===== Stream PNG tunggal (page 1 sesuai rpp renderer) =====
            $safeName = preg_replace('/[^\w\-.]+/', '_', $filename);
            if (stripos($safeName, '.png') === false) $safeName .= '.png';

            header('Content-Disposition: attachment; filename="' . $safeName . '"');

            $img = $rep->renderImage();
            if (empty($img['im'])) {
                show_error('Gagal membuat PNG.');
                return;
            }

            $rep->outputPng($img['im'], 6);
            return;

        } catch (\Throwable $e) {
            log_message('error', 'print_png() FAILED: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());

            while (ob_get_level() > 0) { @ob_end_clean(); }
            show_error('Gagal generate PNG: ' . $e->getMessage(), 500);
            return;
        }
    }




    // ------------------
    // BOKI
    // ------------------

    function getRegional()
    {
        $filter = $this->input->post();
        $data["results"] = $this->Model_laporanpembeliansuplyer->getRegional($filter);
        $this->output->set_content_type("application/json")->set_output(json_encode($data));
    }

    function getArea()
    {
        $filter = $this->input->post();
        $data["results"] = $this->Model_laporanpembeliansuplyer->getArea($filter);
        $this->output->set_content_type("application/json")->set_output(json_encode($data));
    }

    function getTeamLeader()
    {
        $filter = $this->input->post();
        $data["results"] = $this->Model_laporanpembeliansuplyer->getTeamLeader($filter);
        $this->output->set_content_type("application/json")->set_output(json_encode($data));
    }

    function getSales()
    {
        $filter = $this->input->post();
        $data["results"] = $this->Model_laporanpembeliansuplyer->getSales($filter);
        $this->output->set_content_type("application/json")->set_output(json_encode($data));
    }

    // =========================================================
    // LEGACY ENDPOINT: getJenisPhoto()
    // - DIKOMENTARI SESUAI PERMINTAAN (berbau idjenisphoto)
    // - Dulu dipakai untuk dropdown "Jenis Foto".
    // - Sekarang tidak dipakai untuk laporan pembelian supplier.
    // =========================================================
    /*
    function getJenisPhoto()
    {
        $filter = $this->input->post();
        $data["results"] = $this->Model_laporanpembeliansuplyer->getJenisPhoto($filter);
        $this->output->set_content_type("application/json")->set_output(json_encode($data));
    }
    */

    // =========================================================
    // NEW ENDPOINT: getKodeSupplier()
    // - Pengganti idjenisphoto untuk dropdown "Kode Supplier"
    // - TAMPILKAN KODE SAJA (TANPA NAMA SUPPLIER)
    // - Return select2: [{id: "SUAAG", text: "SUAAG"}]
    // =========================================================
    function getKodeSupplier()
    {
        $filter = $this->input->post();
        $rows = $this->Model_laporanpembeliansuplyer->getKodeSupplier($filter);

        // Normalisasi agar dropdown menampilkan KODE saja
        $results = [];
        if (is_array($rows)) {
            foreach ($rows as $r) {
                // dukung hasil model berupa array/object/id-text
                $kode = '';

                if (is_array($r)) {
                    if (isset($r['kode_supplier']) && trim((string)$r['kode_supplier']) !== '') $kode = (string)$r['kode_supplier'];
                    elseif (isset($r['kodesupplier']) && trim((string)$r['kodesupplier']) !== '') $kode = (string)$r['kodesupplier'];
                    elseif (isset($r['id']) && trim((string)$r['id']) !== '') $kode = (string)$r['id'];
                    elseif (isset($r['text']) && trim((string)$r['text']) !== '') $kode = (string)$r['text'];
                } elseif (is_object($r)) {
                    if (isset($r->kode_supplier) && trim((string)$r->kode_supplier) !== '') $kode = (string)$r->kode_supplier;
                    elseif (isset($r->kodesupplier) && trim((string)$r->kodesupplier) !== '') $kode = (string)$r->kodesupplier;
                    elseif (isset($r->id) && trim((string)$r->id) !== '') $kode = (string)$r->id;
                    elseif (isset($r->text) && trim((string)$r->text) !== '') $kode = (string)$r->text;
                }

                $kode = trim($kode);
                if ($kode === '') continue;

                $results[] = [
                    'id'   => $kode,
                    'text' => $kode,
                ];
            }
        }

        $data["results"] = $results;
        $this->output->set_content_type("application/json")->set_output(json_encode($data));
    }
}
