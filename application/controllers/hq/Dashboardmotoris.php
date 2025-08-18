<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboardmotoris extends CI_Controller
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

    public $kode_level;
    public $idjabatan;
    public $idlevel;
    public $idregional;
    public $idarea;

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
        $this->load->model($this->scope . '/Model_dashboardmotoris');
        // $this->load->model('global/Model_dashboardmotoris');
        //  $this->folderview = "dashboardmotoris";
        $this->folderview = ($this->isglobal == "Y") ? "global/dashboardmotoris" : $this->scope . "/dashboardmotoris";
        $this->things = "Dashboardmotoris";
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
            // "tampilkolom" => array(
            //     "#", "Tanggal", "Regional", "Area", "Team Leader", "Sales", "Toko",
            //     "Check In", "Foto CI", "Lat,Lng CI", "Check Out", "Foto CO", "Lat,Lng CO", "Durasi",
            //     "Kelurahan", "Kecamatan", "Kabupaten", "Provinsi"
            // ),
            "tampilkolom" => array(
                "#", "Sales", "Toko", "Check In", "Check Out", "Durasi"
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
            "syarathapus" => array( //bisa beberapa tabel.
            ),
            "minified" => true,
        );
        //variable for model
        $this->tabel = "m_log a";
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
            "a.date_check_in", // Tanggal
            "a.regional",   // Regional
            "a.area",       // Area
            "a.teamleader", // Team Leader
            "a.nama",       // Sales

        ];

        // User info for specific chart show and filters
        $this->iduser = $this->session->iduser;
        $this->idlevel = $this->session->idlevel;
        $this->idjabatan = $this->session->idjabatan;

        // Test RS
        // $this->iduser = "b1b8d41c-6bd1-11ec-96cd-c2ce4f8dd103";
        // $this->idlevel = "c957cd8f-54ea-11ec-9e4f-001c4211794e";

        // $this->iduser = "04006d7f-6bd2-11ec-96cd-c2ce4f8dd103";
        // $this->idlevel = "c957cd8f-54ea-11ec-9e4f-001c4211794e";
        // $this->idjabatan = "3";

        // $this->iduser = "11991ba9-6b9e-11ec-96cd-c2ce4f8dd103";
        // $this->idlevel = "d0b758f5-54ea-11ec-9e4f-001c4211794e";
        // $this->idjabatan = "4";

        // $this->iduser = "0056757c-6baf-11ec-96cd-c2ce4f8dd103";
        // $this->idlevel = "d662473c-54ea-11ec-9e4f-001c4211794e";
        // $this->idjabatan = "4";

        $this->kode_level = getKodeLevel($this->idlevel);
        $this->idregional = getTeam($this->idjabatan, $this->iduser)["idregional"];
        $this->idarea = getTeam($this->idjabatan, $this->iduser)["idarea"];

        // Test
        // $kode_level = getKodeLevel("05bf36a7-ba14-11eb-a15e-3c970e7a4464"); // SA
        // $kode_level = getKodeLevel("c957cd8f-54ea-11ec-9e4f-001c4211794e"); // RS
        // $kode_level = getKodeLevel("d0b758f5-54ea-11ec-9e4f-001c4211794e"); // AS
        // $kode_level = getKodeLevel("d662473c-54ea-11ec-9e4f-001c4211794e"); // TL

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
            "assets/plugins/lightbox/css/lightbox.css",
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
            "assets/plugins/lightbox/js/lightbox.min.js",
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
            "assets/plugins/apexcharts/apexcharts.js?version=" . $this->lastversion,
            "assets/js/boki-color.js?version=" . $this->lastversion,
        );

        $judul = "Map Activity Per Tanggal " . date("d m Y");
        $data["customscript"] = "
                                Sevensmarts.init('" . base_url() . "');
                                Tabel.init('" . base_url() . "');
                                document.title = '$judul';
                                ";

        // ------------------   
        // Show charts based on user level
        // ------------------
        $allowed_nasional = ["SA"];
        $allowed_regional = ["SA", "RS"];
        $allowed_area = ["SA", "RS", "AS"];
        $allowed_teamleader = ["SA", "RS", "AS", "TL"];

        $data["show_nasional"] = in_array($this->kode_level, $allowed_nasional);
        $data["show_regional"] = in_array($this->kode_level, $allowed_regional);
        $data["show_area"] = in_array($this->kode_level, $allowed_area);
        $data["show_teamleader"] = in_array($this->kode_level, $allowed_teamleader);
        // ------------------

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

        $this->Model_dashboardmotoris->set_variable($tabel, $column_order, $column_search, $order, $filter);
        $list = $this->Model_dashboardmotoris->get_datatables();
        // print_r($list);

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
            $row[] = $dt->nama;
            $row[] = $dt->toko;
            $row[] = $dt->time_check_in;
            $row[] = $dt->time_check_out;
            $row[] = selisih_waktu($dt->time_check_in, $dt->time_check_out);

            $data[] = $row;
        }


        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_dashboardmotoris->count_all(),
            "recordsFiltered" => $this->Model_dashboardmotoris->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    // ------------------
    // BOKI
    // ------------------
    function getRegional()
    {
        // Filters
        $filter = $this->input->post();

        // Query
        $data["results"] = $this->Model_dashboardmotoris->getRegional($filter);

        // Output
        $this->output
            ->set_content_type("application/json")
            ->set_output(json_encode($data));
    }

    function getArea()
    {
        // Filters
        $filter = $this->input->post();

        // User specific
        if ($this->kode_level == "RS") {
            $filter["idregional"] = $this->idregional;
        }

        // Query
        $data["results"] = $this->Model_dashboardmotoris->getArea($filter);

        // Output
        $this->output
            ->set_content_type("application/json")
            ->set_output(json_encode($data));
    }

    function getTeamLeader()
    {
        // Filters
        $filter = $this->input->post();

        // User specific
        if ($this->kode_level == "RS") {
            $filter["idregional"] = $this->idregional;
        }
        if ($this->kode_level == "AS") {
            $filter["idarea"] = $this->idarea;
        }

        // Query
        $data["results"] = $this->Model_dashboardmotoris->getTeamLeader($filter);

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
        $data["results"] = $this->Model_dashboardmotoris->getSales($filter);

        // Output
        $this->output
            ->set_content_type("application/json")
            ->set_output(json_encode($data));
    }

    function getProduk()
    {
        // Filters
        $filter = $this->input->post();

        // Query
        $data["results"] = $this->Model_dashboardmotoris->getProduk($filter);

        // Output
        $this->output
            ->set_content_type("application/json")
            ->set_output(json_encode($data));
    }

    function getRankingCheckinPerSales()
    {
        $filter = $this->input->post();

        $out = $this->Model_dashboardmotoris->getCheckinPerSales($filter);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($out));
    }

    // ------------------

    function getPenjualanNasionalByQty()
    {
        $filter = $this->input->post();

        $out = $this->Model_dashboardmotoris->getPenjualanNasional($filter, "penjualan_by_qty");

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($out));
    }

    function getPenjualanNasionalByNominal()
    {
        $filter = $this->input->post();

        $out = $this->Model_dashboardmotoris->getPenjualanNasional($filter, "penjualan_by_nominal");

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($out));
    }

    function getRankingPenjualanByProduk()
    {
        $filter = $this->input->post();

        $out = $this->Model_dashboardmotoris->getPenjualanNasional($filter, "ranking_by_produk");

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($out));
    }

    function getPenjualanProdukByQty()
    {
        $filter = $this->input->post();

        $out = $this->Model_dashboardmotoris->getPenjualanNasional($filter, "penjualan_produk_by_qty");

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($out));
    }

    function getPenjualanProdukByNominal()
    {
        $filter = $this->input->post();

        $out = $this->Model_dashboardmotoris->getPenjualanNasional($filter, "penjualan_produk_by_nominal");

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($out));
    }

    function getPenjualanSalesQtyPerProduk()
    {
        $filter = $this->input->post();
        $out = [];

        $produk = $this->Model_dashboardmotoris->getProduk($filter);
        foreach ($produk as $p) {
            $filter["idbarang"] = $p->id;

            $arr = [];
            $arr["name"] = $p->text;
            $arr["data"] = $this->Model_dashboardmotoris->getPenjualanNasional($filter, "penjualan_sales_qty_per_produk");

            $out[] = $arr;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($out));
    }

    function getPenjualanSalesNominalPerProduk()
    {
        $filter = $this->input->post();
        $out = [];

        $produk = $this->Model_dashboardmotoris->getProduk($filter);
        foreach ($produk as $p) {
            $filter["idbarang"] = $p->id;

            $arr = [];
            $arr["name"] = $p->text;
            $arr["data"] = $this->Model_dashboardmotoris->getPenjualanNasional($filter, "penjualan_sales_nominal_per_produk");

            $out[] = $arr;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($out));
    }

    function getDistribusi()
    {
        $filter = $this->input->post();

        $out = $this->Model_dashboardmotoris->getDistribusi($filter);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($out));
    }
}
