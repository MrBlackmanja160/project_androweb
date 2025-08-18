<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporanpenjualan extends CI_Controller
{

    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     *         http://example.com/index.php/welcome
     *    - or -
     *         http://example.com/index.php/welcome/index
     *    - or -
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
    //default tabel ada userI,created,userE,modified
    //urutan. ubah class paling atas.
    //find replace Model_xxx to Model_yyyy
    //isi data master.
    //show error log ada di index.php di direktori utama.
    // set define('ENVIRONMENT', isset($_SERVER['CI_ENV']) ? $_SERVER['CI_ENV'] : 'development');
    /*
    case 'development':
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    break;
     */

    public function __construct()
    {
        parent::__construct();

        chek_session();
        //Standard Tabel , ada kolum userI varchar(20),created datetime,userE varchar(),modified datetime,HPS int

        $hs = $this->uri->segment(1);
        $controller = $this->uri->segment(2);
        $z = $this->db->query("select id from menu where anc='$controller' and scope='$hs' and isdeleted=0")->row_array();
        $idmenu = $z["id"];
        $p = $this->db->query("select a.parent,
        a.menu,
        b.id,
        b.menu as menuparent 
        from menu a 
        left join menu b 
        on a.parent=b.id
        where a.id='$idmenu'")->row_array();

        $idlevel = $this->session->userdata("idlevel");
        $query2 = "select a.add,a.edit,a.delete,a.print from detailakses a 
                   where a.idmenu='$idmenu' and a.idlevel='$idlevel'";
        $akses  = $this->db->query($query2)->row_array();


        //set manualy
        $this->scope  = "hq";
        $this->lastversion = getLastVersion();
        $this->isglobal = "Y";
        $this->load->model($this->scope . '/Model_laporanpenjualan');
        // $this->load->model('global/Model_laporanpenjualan');
        //  $this->folderview = "laporanpenjualan";
        $this->folderview = ($this->isglobal == "Y") ? "global/laporanpenjualan" : $this->scope . "/laporanpenjualan";
        $this->things = "Laporanpenjualan";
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
            "tabel" => "m_barang",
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
            //"tampilkolom" => array("#","Kode","Nama","Kategori","Type","Merk","Satuan","Kelompok","Awal","Masuk","Keluar","Akhir","Nilai Akhir"),
            "tampilkolom" => array("#", "Tanggal", "Regional", "Area", "Team Leader", "Sales", "Toko", "Kelurahan", "Kecamatan", "Kabupaten", "Provinsi", "Produk", "Qty", "Harga", "Total"),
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
            "syarathapus" => array( //bisa beberapa tabel.

            ),
        );
        //variable for model
        $this->tabel = "t_stokspgdet a";
        $this->column_order = [
            null,           // No
            "tglinvoice", // Tanggal
            "regional",   // Regional
            "area",       // Area
            "teamleader", // Team Leader
            "nama",       // Sales
            "nama",       // Toko
            "kelurahan",  // Kelurahan
            "kecamatan",  // Kecamatan
            "kabupaten",  // Kabupaten
            "provinsi",   // Provinsi
            "nama",       // Produk
            "qty",        // Qty
            "harga",      // Harga
            "total",      // Total
        ];
        $this->column_search = [
            "b.tglinvoice", // Tanggal
            "b.regional",   // Regional
            "b.area",       // Area
            "b.teamleader", // Team Leader
            "b.nama",       // Sales
            "c.nama",       // Toko
            "d.nama",       // Kelurahan
            "e.nama",       // Kecamatan
            "f.nama",       // Kabupaten
            "g.nama",       // Provinsi
            "h.nama",       // Produk
            "a.qty",        // Qty
            "a.harga",      // Harga
            "a.total",      // Total
        ];
        // $this->order = array("a.idkategori" => "asc", "a.idtype" => "asc", "a.idmerk" => "asc", "a.idsatuan" => "asc");

        //untuk select kolom nm = harus sama dengan nama kolom di base_tabel
        //"tampilkolom" => array("#","Action" ,"Kode","Nama","Merk","Kelompok","Jenis","PPN"),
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
                "customquery" => "select id,kelompoklaporanpenjualan from m_kelompoklaporanpenjualan where isdeleted=0",
                "base_kolom" => "kelompoklaporanpenjualan", "base_tabel" => "m_merklaporanpenjualan",
                "unik" => "T", "required" => "Y"
            ),

            array(
                "nm" => "idtype", "label" => "Type", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki 
                                 from 
                                 m_typelaporanpenjualan a 
                                 left join m_kategorilaporanpenjualan b 
                                 on a.idkategori=b.id 
                                 where a.isdeleted=0",
                "base_kolom" => "iki", "base_tabel" => "",
                "unik" => "T", "required" => "Y"
            ),


            array(
                "nm" => "idmerk", "label" => "Merk", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,merk from m_merklaporanpenjualan where isdeleted=0",
                "base_kolom" => "merk", "base_tabel" => "m_merklaporanpenjualan",
                "unik" => "T", "required" => "Y"
            ),

            array(
                "nm" => "idsatuan", "label" => "Satuan", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,satuan from m_satuanlaporanpenjualan where isdeleted=0",
                "base_kolom" => "satuan", "base_tabel" => "m_merklaporanpenjualan",
                "unik" => "T", "required" => "Y"
            ),

            /*
                array("nm" => "idkategori", "label" => "Kategori", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,kategori from m_kategorilaporanpenjualan where isdeleted=0",
                "base_kolom" => "kategori","base_tabel"=>"m_merklaporanpenjualan",
                "unik" => "T", "required" => "Y"), 
                */



            /*
                array("nm" => "idsuplier", "label" => "Suplier", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,nama from m_suplier where isdeleted=0",
                "base_kolom" => "nama","base_tabel"=>"m_merklaporanpenjualan",
                "unik" => "T", "required" => "Y"),
                array("nm" => "ppn", "label" => "PPN", "maxlength" => 50,
                "jns"  => "checkbox", "readonly" => false,
                "unik" => "T", "required" => "Y"),    
                */
        );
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
            $namastore = $div["name"];
        }

        $this->session->set_userdata(
            array(
                "menuaktif" => $master["menuparent"],  //khusus home tampilkan
                "submenuaktif" => $master["menu"],  //khusus home tampilkan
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

        $judul = "Laporan Penjualan Tanggal " . date("d m Y");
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
        $tabel = $this->tabel;
        $column_order = $this->column_order;
        $column_search = $this->column_search;
        $order = $this->order;
        $bulan = "";

        $filter['idregional'] = $this->input->post("idregional");
        $filter['idarea'] = $this->input->post("idarea");
        $filter['idteamleader'] = $this->input->post("idteamleader");
        $filter['idsales'] = $this->input->post("idsales");
        $filter['datefrom'] = $this->input->post("datefrom");
        $filter['dateto'] = $this->input->post("dateto");

        $filter['opsitampil'] = $this->input->post("opsitampil");
        $filter['idprovinsi'] = $this->input->post("idprovinsi");
        $filter['idkabupaten'] = $this->input->post("idkabupaten");
        $filter['idkecamatan'] = $this->input->post("idkecamatan");
        $filter['idkelurahan'] = $this->input->post("idkelurahan");

        $this->Model_laporanpenjualan->set_variable($tabel, $column_order, $column_search, $order, $filter);
        $list = $this->Model_laporanpenjualan->get_datatables();

        // echo $this->db->last_query();

        $data = array();
        $no = $_POST['start'] + 1;
        $master = $this->master;
        $edtbtn =  $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";

        if ($bulan == "") {
            $bl = date("m");
            $th = date("Y");
        } else {
            $conv = explode("-", $bulan);
            $th   = $conv[0];
            $bl   = $conv[1];
        }

        $tot_s_awal = 0;
        $tot_debet = 0;
        $tot_kredit = 0;
        $tot_s_akhir = 0;
        $tot_grandtotal = 0;
        foreach ($list as $dt) {
            $id = $dt->id;
            $row = array();

            $row[] = $no++;
            $row[] = $dt->tglinvoice;
            $row[] = $dt->regional;
            $row[] = $dt->area;
            $row[] = $dt->teamleader;
            $row[] = $dt->nama;
            $row[] = $dt->toko;
            $row[] = $dt->kelurahan;
            $row[] = $dt->kecamatan;
            $row[] = $dt->kabupaten;
            $row[] = $dt->provinsi;
            $row[] = $dt->produk;
            $row[] = $dt->qty;
            $row[] = $dt->harga;
            $row[] = $dt->total;

            // Tanggal
            // Regional
            // Area
            // Team Leader
            // Sales
            // Toko
            // Kelurahan
            // Kecamatan
            // Kabupaten
            // Provinsi
            // Produk
            // Qty
            // Harga
            // Total

            // $row[] = $dt->kode;
            // $row[] = $dt->nama;
            // $row[] = "";
            // $row[] = "";;
            // $dtakum = getAkumbarang($dt->id, $idsales_asdivisi, $bl, $th);
            // $row[]  = "<b>" . convMoneyCustom($dtakum["s_awal"], 0) . "</b>";
            // $row[]  = "<b>" . convMoneyCustom($dtakum["debet"], 0) . "</b>";
            // $row[]  = "<b>" . convMoneyCustom($dtakum["kredit"], 0) . "</b>";
            // $row[]  = "<b>" . convMoneyCustom($dtakum["s_akhir"], 0) . "</b>";
            // $row[]  = "<b>" . convMoneyCustom($dtakum["hargaperpcs"], 0) . "</b>";
            // $row[]  = "<b>" . convMoneyCustom($dtakum["grandtotal"], 2) . "</b>";

            // $tot_s_awal += $dtakum["s_awal"];
            // $tot_debet += $dtakum["debet"];
            // $tot_kredit += $dtakum["kredit"];
            // $tot_s_akhir += $dtakum["s_akhir"];
            // $tot_grandtotal += $dtakum["grandtotal"];

            $data[] = $row;
        }

        // $row = [];
        // $row[] = "";
        // $row[] = "";
        // $row[] = "<b>GRAND TOTAL</b>";
        // $row[] = "";
        // $row[] = "";
        // $row[] = "";
        // $row[] = "";
        // $row[] = "";
        // $row[] = "";
        // $row[] = "";
        // // $row[] = "<b>".convMoneyCustom($tot_s_awal,0)."</b>";
        // // $row[] = "<b>".convMoneyCustom($tot_debet,0)."</b>";
        // // $row[] = "<b>".convMoneyCustom($tot_kredit,0)."</b>";
        // // $row[] = "<b>".convMoneyCustom($tot_s_akhir,0)."</b>";
        // $row[] = "<b>" . convMoneyCustom($tot_grandtotal, 2) . "</b>";

        // $data[] = $row;


        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_laporanpenjualan->count_all(),
            "recordsFiltered" => $this->Model_laporanpenjualan->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    public function ieM7()
    {
        $action = $this->input->post('action');
        $id = $this->input->post("id");
        $data['act'] = $action;
        $data['master'] = $this->master;
        if ($action == "edit") {
            $dt = $this->db->query("select * from m_laporanpenjualan where id='$id'")->row_array();
            $idkelompok = $dt["idkelompok"];
            $query = "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki 
                        from 
                        m_typelaporanpenjualan a 
                        left join m_kategorilaporanpenjualan b 
                        on a.idkategori=b.id 
                        left join m_kelompoklaporanpenjualan c 
                        on b.idkelompoklaporanpenjualan=c.id
                        where a.isdeleted=0 and c.id='$idkelompok'";
        } else {

            $query = "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki 
                        from 
                        m_typelaporanpenjualan a 
                        left join m_kategorilaporanpenjualan b 
                        on a.idkategori=b.id 
                        left join m_kelompoklaporanpenjualan c 
                        on b.idkelompoklaporanpenjualan=c.id
                        where a.isdeleted=0 and a.id='kosong'";
        }

        $ie_items = $this->ie_items;
        $ie_items[3]["customquery"] = $query;
        $data['items'] = $ie_items;
        return $this->load->view($this->folderview . '/ieM7', $data);
    }

    public function savehargajual()
    {

        $hasil = $this->Model_laporanpenjualan->savehargajual();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function savesatuanjual()
    {

        $hasil = $this->Model_laporanpenjualan->savesatuanjual();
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
        $data["idlaporanpenjualan"] = $this->input->post("id");
        $data["rec"] = $this->db->query("select * from m_laporanpenjualan where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/sethargajual', $data);
    }

    public function setsatuanjual()
    {
        $id = $this->input->post("id");
        $data["idlaporanpenjualan"] = $this->input->post("id");
        $datalaporanpenjualan = $this->db->query("select a.*,b.satuan from m_laporanpenjualan a left join m_satuanlaporanpenjualan b 
                                        on a.idsatuan=b.id where a.id='$id'")->row_array();
        $data["idsatuan"] = $datalaporanpenjualan["idsatuan"];
        $data["satuan"] = $datalaporanpenjualan["satuan"];
        $data["rec"] = $datalaporanpenjualan;
        return $this->load->view($this->folderview . '/setsatuanjual', $data);
    }


    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_laporanpenjualan->saveM7($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_laporanpenjualan->saveAkses();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hpsM7()
    {
        $master = $this->master;
        $tabelmaster = $master['tabel'];
        $syarathapus = $master['syarathapus'];
        $id = $this->input->post("id");
        $hasil = $this->Model_laporanpenjualan->hpsM7($tabelmaster, $syarathapus, $id);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function uploadcsv()
    {
        $fileName = $_FILES["file"]["name"];
        $extension = pathinfo($fileName, PATHINFO_EXTENSION);
        $fileTemp = $_FILES["file"]["tmp_name"];
        $fileType = $_FILES["file"]["type"];
        $fileSize = $_FILES["file"]["size"];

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
                    $laporanpenjualan = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($laporanpenjualan);
                    if ($banyak == 7) {

                        $type = str_replace("\"", "", $laporanpenjualan[2]);
                        $merk = str_replace("\"", "", $laporanpenjualan[3]);
                        $satuan = str_replace("\"", "", $laporanpenjualan[4]);
                        $kategori = str_replace("\"", "", $laporanpenjualan[5]);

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
                    $laporanpenjualan = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($laporanpenjualan);
                    if ($banyak == 7) {
                        // 0           1,       2        3        4       5          6
                        //"PART_NO","NM_BRG","TY_BRG","MR_BRG","SATUAN","KT_BRG","JML_STOK"
                        $kode             = str_replace("\"", "", $laporanpenjualan[0]);
                        $nama             = str_replace("\"", "", $laporanpenjualan[1]);
                        $new["kode"]      = $kode;
                        $new["nama"]      = $nama;
                        $new["useri"]     = $this->session->userdata("username");
                        $new["created"]   = date("Y-m-d H:i:s");
                        $new["ytupload"]  = "Y";
                        $new["isdeleted"] = 0;

                        $type     = str_replace("\"", "", $laporanpenjualan[2]);
                        $merk     = str_replace("\"", "", $laporanpenjualan[3]);
                        $satuan   = str_replace("\"", "", $laporanpenjualan[4]);
                        $kategori = str_replace("\"", "", $laporanpenjualan[5]);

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
                                $this->db->insert("m_laporanpenjualan", $new);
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
        $hasil = $this->Model_laporanpenjualan->getType($idkelompok);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function printDataEXCEL()
    {
        //jika digunakan terus menerus lebih baik load ini ditaruh di auto load
        $this->load->library("Excel/PHPExcel");
        //membuat objek PHPExcel
        //  $objPHPExcel = new PHPExcel();
        $fileType = 'Excel2007';
        $fileName = 'excel/Laporanpenjualan.xlsx';

        // Read the file
        $objReader = PHPExcel_IOFactory::createReader($fileType);
        $objPHPExcel = $objReader->load($fileName);

        $jamcetak = date('d-m-Y H:i:s');
        $user = $this->session->userdata("username");
        $ketcetak = $jamcetak . ' - ' . $user;

        $iddivisi = $this->session->userdata("iddivisi");

        $tabel = $this->tabel;
        $column_order = $this->column_order;
        $column_search = $this->column_search;
        $order = $this->order;

        $filter['idregional'] = $this->input->post("idregional");
        $filter['idarea'] = $this->input->post("idarea");
        $filter['idteamleader'] = $this->input->post("idteamleader");
        $filter['idsales'] = $this->input->post("idsales");
        $filter['datefrom'] = $this->input->post("datefrom");
        $filter['dateto'] = $this->input->post("dateto");

        $filter['opsitampil'] = $this->input->post("opsitampil");
        $filter['idprovinsi'] = $this->input->post("idprovinsi");
        $filter['idkabupaten'] = $this->input->post("idkabupaten");
        $filter['idkecamatan'] = $this->input->post("idkecamatan");
        $filter['idkelurahan'] = $this->input->post("idkelurahan");

        // $excel_foto = $this->input->post("excelfoto") == "true";

        $periode = formatDateFromDB($filter['datefrom']) . ' - ' . formatDateFromDB($filter['dateto']);
        $_POST['search']['value'] = '';
        $_POST['length'] = -1;

        $this->Model_laporanpenjualan->set_variable($tabel, $column_order, $column_search, $order, $filter);
        $list = $this->Model_laporanpenjualan->get_datatables();

        $dtcell = array();
        $tm = templateExcel();
        $topborderdoble = $tm["topborderdoble"];
        $bottomborderthin = $tm["bottomborderthin"];
        $center = $tm["center"];
        $no = 1;
        $start = 6;
        $startcell = $start;
        $sub_qty = 0;
        $sub_total = 0;
        foreach ($list as $dt) {
            ++$start;
            $border = $start - 1;

            $id = $dt->id;
            $row = [];

            $row[] = $no++;
            $row[] = $dt->tglinvoice;
            $row[] = $dt->regional;
            $row[] = $dt->area;
            $row[] = $dt->teamleader;
            $row[] = $dt->nama;
            $row[] = $dt->toko;
            $row[] = $dt->kelurahan;
            $row[] = $dt->kecamatan;
            $row[] = $dt->kabupaten;
            $row[] = $dt->provinsi;
            $row[] = $dt->produk;
            $row[] = $dt->qty;
            $row[] = $dt->harga;
            $row[] = $dt->total;

            $sub_qty += $dt->qty;
            $sub_total += $dt->total;

            $objPHPExcel->getActiveSheet()->getStyle("A" . $border . ":O" . $border)->applyFromArray($bottomborderthin);
            array_push($dtcell, $row);
        }

        $namainstansi = strtoupper(getIdentity("juduldepan"));

        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', $namainstansi);
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A3', "Periode " . $periode);

        $as = $objPHPExcel->getActiveSheet();

        // Table headers
        $cellstart = "A" . ($startcell - 1);
        $headers = [$this->master['tampilkolom']];
        $as->fromArray(
            $headers, // The data to set
            null, // Array values with this value will not be set
            $cellstart // Top left coordinate of the worksheet range where
            //    we want to set these values (default is A1)
        );

        // Table rows
        $cellstart = "A" . $startcell;
        $as->fromArray(
            $dtcell, // The data to set
            null, // Array values with this value will not be set
            $cellstart // Top left coordinate of the worksheet range where
            //    we want to set these values (default is A1)
        );

        // Summary
        $as->mergeCells("A$start:L$start");
        $as->mergeCells("N$start:O$start");
        $as->getStyle("A$start:L$start")->applyFromArray($center);
        $as->getStyle("A$start:O$start")->applyFromArray($tm['fontbold14']);
        $as->getStyle("A$start:O$start")->applyFromArray($bottomborderthin);
        $as->setCellValue("A$start", "TOTAL");
        $as->setCellValue("M$start", $sub_qty);
        $as->setCellValue("N$start", $sub_total);

        // Auto size columns
        $col = 'A';
        foreach ($this->master['tampilkolom'] as $tampilkolom) {
            $objPHPExcel->getActiveSheet()
                ->getColumnDimension($col++)
                ->setAutoSize(true);
        }

        // Images
        // if ($excel_foto) {
        //     $col_img_ci = 'I';
        //     $col_img_co = 'L';
        //     $row = $startcell;
        //     $img_w = 120;
        //     $img_h = 90;
        //     foreach ($list as $dt) {
        //         // Cell size
        //         $as->getRowDimension($row)->setRowHeight($img_h * .75); // Use 0.75 constant to convert from pixel to pt
        //         $as->getColumnDimension($col_img_ci)->setWidth(PHPExcel_Shared_Drawing::pixelsToCellDimension($img_w,  $objPHPExcel->getDefaultStyle()->getFont()));
        //         $as->getColumnDimension($col_img_ci)->setAutoSize(false);
        //         $as->getColumnDimension($col_img_co)->setWidth(PHPExcel_Shared_Drawing::pixelsToCellDimension($img_w,  $objPHPExcel->getDefaultStyle()->getFont()));
        //         $as->getColumnDimension($col_img_co)->setAutoSize(false);

        //         // Image path (relative)
        //         $img_check_in = $_SERVER['DOCUMENT_ROOT'] . '/' . $dt->foto_check_in;
        //         $img_check_out = $_SERVER['DOCUMENT_ROOT'] . '/' . $dt->foto_check_out;

        //         if (file_exists($img_check_in) && !empty($dt->foto_check_in)) {
        //             excelDrawImage($as, $col_img_ci . $row, $img_check_in, $img_w, $img_h);
        //         }
        //         if (file_exists($img_check_out) && !empty($dt->foto_check_out)) {
        //             excelDrawImage($as, $col_img_co . $row, $img_check_out, $img_w, $img_h);
        //         }

        //         $row++;
        //     }
        // }

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $date = date("YmdHi");

        //sesuaikan headernya
        header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
        header("Cache-Control: no-store, no-cache, must-revalidate");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        //ubah nama file saat diunduh
        $tude = date('d-M-Y');
        header("Content-Disposition: attachment;filename=Laporanpenjualan_$date.xlsx");
        //unduh file
        $objWriter->save("php://output");
        //SaveViaTempFile($objWriter);
    }

    public function printData()
    {
        //jika digunakan terus menerus lebih baik load ini ditaruh di auto load
      
        $tabel = $this->tabel;
        $column_order = $this->column_order;
        $column_search = $this->column_search;
        $order = $this->order;

        $filter['idregional'] = $this->input->post("idregional");
        $filter['idarea'] = $this->input->post("idarea");
        $filter['idteamleader'] = $this->input->post("idteamleader");
        $filter['idsales'] = $this->input->post("idsales");
        $filter['datefrom'] = $this->input->post("datefrom");
        $filter['dateto'] = $this->input->post("dateto");

        $filter['opsitampil'] = $this->input->post("opsitampil");
        $filter['idprovinsi'] = $this->input->post("idprovinsi");
        $filter['idkabupaten'] = $this->input->post("idkabupaten");
        $filter['idkecamatan'] = $this->input->post("idkecamatan");
        $filter['idkelurahan'] = $this->input->post("idkelurahan");

        // $excel_foto = $this->input->post("excelfoto") == "true";

        $periode = formatDateFromDB($filter['datefrom']) . ' - ' . formatDateFromDB($filter['dateto']);
        $_POST['search']['value'] = '';
        $_POST['length'] = -1;

        $this->Model_laporanpenjualan->set_variable($tabel, $column_order, $column_search, $order, $filter);
        $list = $this->Model_laporanpenjualan->get_datatables();

        $delimiter = ",";
        $filename = "lappenjualan_" . date('Y-m-d') . ".csv";

         // Create a file pointer 
         $f = fopen('php://memory', 'w');

         // Set column headers 
         $fields = $this->master["tampilkolom"];//array('NO', 'MOTORIS', 'KODE TOKO', 'NAMA TOKO', 'ALAMAT',"KELURAHAN","KECAMATAN","KABUPATEN","PROVINSI", 'LAT', 'LNG', 'CREATED','JAN','FEB','MAR','APR','MEI','JUN','JUL','AGS','SEP','OKT','NOV','DES');
         fputcsv($f, $fields, $delimiter);


     
        $no = 1;
        $sub_qty = 0;
        $sub_total = 0;
        foreach ($list as $dt) {
            $lineData = array(
                $no++,
                $dt->tglinvoice,
                $dt->regional,
                $dt->area,
                $dt->teamleader,
                $dt->nama,
                $dt->toko,
                $dt->kelurahan,
                $dt->kecamatan,
                $dt->kabupaten,
                $dt->provinsi,
                $dt->produk,
                $dt->qty,
                $dt->harga,
                $dt->total

            );
            fputcsv($f, $lineData, $delimiter);
            $sub_qty += $dt->qty;
            $sub_total += $dt->total;
        }

         // Output each row of the data, format line as csv and write to file pointer 
        // while ($row = $query->fetch_assoc()) {
           
        // }

        // Move back to beginning of file 
        fseek($f, 0);

        // Set headers to download file rather than displayed 
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '";');

        //output all remaining data on a file pointer 
        fpassthru($f);

       

     
     
    }

    // ------------------
    // BOKI
    // ------------------
    function getRegional()
    {
        // Filters
        $filter = $this->input->post();

        // Query
        $data["results"] = $this->Model_laporanpenjualan->getRegional($filter);

        // Output
        $this->output
            ->set_content_type("application/json")
            ->set_output(json_encode($data));
    }

    function getArea()
    {
        // Filters
        $filter = $this->input->post();

        // Query
        $data["results"] = $this->Model_laporanpenjualan->getArea($filter);

        // Output
        $this->output
            ->set_content_type("application/json")
            ->set_output(json_encode($data));
    }

    function getTeamLeader()
    {
        // Filters
        $filter = $this->input->post();

        // Query
        $data["results"] = $this->Model_laporanpenjualan->getTeamLeader($filter);

        // Output
        $this->output
            ->set_content_type("application/json")
            ->set_output(json_encode($data));
    }

    function getSales()
    {
        // Filters
        $filter = $this->input->post();

        // Query
        $data["results"] = $this->Model_laporanpenjualan->getSales($filter);

        // Output
        $this->output
            ->set_content_type("application/json")
            ->set_output(json_encode($data));
    }
}
