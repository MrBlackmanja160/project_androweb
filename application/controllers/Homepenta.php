<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Homepenta extends CI_Controller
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
    public $tabel2;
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

        // chek_session();
        //Standard Tabel , ada kolum userI varchar(20),created datetime,userE varchar(),modified datetime,HPS int

        $hs = $this->uri->segment(1);
        $controller = $this->uri->segment(2);
        $z = $this->db->query("select id from menu where anc='$controller' and scope='$hs' and isdeleted=0")->row_array();
        $idmenu = "";//$z["id"];
        //khusus halaman dashboardhipenta
        /*
      $idmenu = "";
     
        $p = $this->db->query("select a.parent,
        a.menu,
        b.id,
        b.menu as menuparent 
        from menu a 
        left join menu b 
        on a.parent=b.urutlev1
        where a.id='$idmenu'")->row_array();
        */

        //set manualy
        $this->scope  = "hq";
        $this->lastversion = getLastVersion();
        $this->isglobal = "Y";
        // $this->folderview = ($this->isglobal == "Y") ? "global/dashboardhipenta" : $this->scope . "/dashboardhipenta";
        // //   $this->folderview = "dashboardhipenta";
        // $this->things = "Dashboardhipenta";

        //khusus for dashboardhipenta. 
        // $p = $this->db->query("select a.parent,
        // a.menu,
        // b.id,
        // ifnull(b.menu,'') as menuparent 
        // from menu a 
        // left join menu b 
        // on a.parent=b.id
        // where a.scope='$this->scope' and a.menu='dashboardhipenta'")->row_array();

        // $idmenu = $p["id"];
        // $idlevel = $this->session->userdata("idlevel");
        // $query2 = "select a.add,a.edit,a.delete,a.print from detailakses a 
        //            where a.idmenu='$idmenu' and a.idlevel='$idlevel'";
        // $akses  = $this->db->query($query2)->row_array();

        $this->master = array(
            "idTabel" => "data-table",
            // "company_id" => COMPANY_ID,
            // "iduser" => $this->session->userdata("iduser"),
            // "scope" =>  $this->scope,
            // "leveluser" => $this->session->userdata("level"),
            // "idmenu" => $idmenu,
            // "menuparent" => $p["menuparent"] == "" ? $p["menu"] : $p["menuparent"], //khusus dashboardhipenta
            // "menu" => $p["menuparent"] == "" ? "" : $p["menu"], //khusus dashboardhipenta
            // "yAdd" => $akses["add"],
            // "yEdit" => $akses["edit"],
            // "yDelete" => $akses["delete"],
            // "yPrint" => $akses["print"],
            "addbtn" => "addM7", 
            "controller" => $this->things, // Nama Kontroller
            "id_form" => "formM7", // form input edit
            "tabel" => "m_dashboardhipenta",
            "tabel2" => "form_ak3",
            "id_name" => "idM7", // id data per row
            "judul" => "Master " . $this->things, // Judul Tabel
            "btnSubmitID" => "btM7", // id Button submit di Form Input Edit
            "addbtn" => "addM7", // id Button Add
            "edtbtn" => "edtM7",
            "hpsbtn" => "hpsM7",
            "datatable_id" => "tabelM7", // id data tabel
            "control2" => "ieM7", //nama fungsi di Kontroller untuk Input Edit
            "con_save" => "saveM7",
            "con_hapus" => "hpsM7",
            "con_detail" => "detailM7",
            "body" => "bodyM7", // div untuk mengisi data di modal
            "modal" => "modalM7", // nama modal
            "tampilkolom" => array("#","Pemberi Kerja", "Alamat Lengkap","Kelurahan", "Kecamatan","Lapangan Usaha","No Telp","Email","Kode Pos","Kontak Person"),
            "base_url" => base_url(),
            "syarathapus" => array( //bisa beberapa tabel.
            ),
        );
        //load model

        $this->load->model("global/Model_dashboardhipenta");
        $this->load->model("global/Model_homepenta");

        //variable for model
        $this->tabel2 = "form_ak3 a";
        $this->column_order = array(null, "a.namapemberikerja");
        $this->column_search = array("a.namapemberikerja");
        $this->order = array();
        //untuk select kolom nm = harus sama dengan nama kolom di base_tabel
        // $this->ie_items = array(
        //     array(
        //         "nm" => "idkat", "label" => "Kategori", "maxlength" => 100,
        //         "jns" => "selwithvalue", "readonly" => false,
        //         "base_kolom" => array("nokat", "kategoridashboardhipenta"), "base_tabel" => "m_kategoridashboardhipenta",
        //         "unik" => "T", "required" => "Y"
        //     ),

        //     array(
        //         "nm" => "nodashboardhipenta", "label" => "No Dashboardhipenta", "maxlength" => 2,
        //         "jns" => "number", "readonly" => false,
        //         "unik" => "T", "required" => "Y"
        //     ),
        //     array(
        //         "nm" => "dashboardhipenta", "label" => "Nama Dashboardhipenta", "maxlength" => 100,
        //         "jns" => "text", "readonly" => false,
        //         "unik" => "T", "required" => "Y"
        //     ),

        // );
    }

    public function index()
    {
        $kopjudul = getKopJudul();
        $master = $this->master;
        $judul = $master['judul'];
        $data["scope"] = $this->scope;
        $namastore = "";

        // if ($this->scope == "store") {
        //     $iddivisi = $this->session->userdata("iddivisi");
        //     $div = $this->db->query("select * from divisi where id='$iddivisi'")->row_array();
        //     $namastore = $div["name"];
        // }

        // $this->session->set_userdata(
        //     array(
        //         "menuaktif" => $master["menuparent"],  //khusus homepenta tampilkan
        //         "submenuaktif" => $master["menu"],  //khusus homepenta tampilkan
        //         "judul" => $judul . ' | ' . $kopjudul
        //     )
        // );

        $data['master'] = $this->master;
        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
        $iduser         = $this->session->userdata("iduser");
        $user           = $this->db->query("select * from m_user where id='$iduser'")->row_array();
        $data["user"]   = $user;
        $data["namastore"] = $namastore;

        $colors = array("#2c3e50", "#8e44ad", "#2980b9", "#27ae60", "#f1c40f", "#e84118","#d35400","#95a5a6","#e74c3c");
        //hitung total perusahaan 
        $al  = $this->db->query("select count(*) as jml from m_perusahaan where isdeleted=0")->row_array();
        $jmlperusahaan = $al["jml"];
        $data["jmlperusahaan"] = convMoneyCustom($jmlperusahaan, 0);
        $kat = $this->db->query("select b.ket as label,count(a.idkategoriperusahaan) as jml from m_perusahaan a 
                                 left join m_kategoriperusahaan b on a.idkategoriperusahaan=b.id where  a.isdeleted=0 group by a.idkategoriperusahaan
                                 ")->result_array();
        $ur = -1;
        $content = [];
        foreach ($kat as $k) {
            $ur++;

            $isi = [];
            $isi["label"]   = $k["label"];
            $isi["value"]   = floatval($k["jml"]);
            $isi["color"]   = $colors["$ur"];

            $content[] = $isi;
        }

        $data["content"] = $content;

        //hitung total jumlah pekerja laki2 dan perempuan 
        //cek temp_id_request terakhir 
        //cek di dataperusahaan 

        
        // -----------------------------------

      
        $data["idt"]    = $this->db->query("select * from identitas where id=1")->row_array();
        $iduser         = $this->session->userdata("iduser");
        $user           = $this->db->query("select * from m_user where id='$iduser'")->row_array();
        $data["user"]   = $user;
        $data["namastore"] = $namastore;

        $data["csspagelevel"] = array(
            "assets/frontendpenta/css/flexslider.min.css",
            "assets/frontendpenta/css/line-icons.min.css",
            "assets/frontendpenta/css/elegant-icons.min.css",
            "assets/frontendpenta/css/lightbox.min.css",
            "assets/frontendpenta/css/bootstrap.min.css",
            "assets/frontendpenta/css/theme-aquatica.css",
            "assets/frontendpenta/css/custom.css",
            "assets/plugins/DataTables/media/css/dataTables.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/Buttons/css/buttons.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/Responsive/css/responsive.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/AutoFill/css/autoFill.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/ColReorder/css/colReorder.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/KeyTable/css/keyTable.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/RowReorder/css/rowReorder.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/Select/css/select.bootstrap.min.css",

            "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
            "assets/plugins/gritter/css/jquery.gritter.css",
            "assets/plugins/bootstrap-select/bootstrap-select.css",
            "assets/plugins/DataTables/media/css/dataTables.bootstrap.min.css",
            "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
            "assets/plugins/DataTables/extensions/Responsive/css/responsive.bootstrap.min.css",
            "assets/css/chart/asPieProgress.css",
            "assets/css/chart/jquery-gauge.css",
            "assets/css/chart/cmGauge.css",
            "assets/chart/jquery-plugin-circliful-master/css/jquery.circliful.css",
            "assets/chart/jquery-plugin-circliful-master/css/material-design-iconic-font.min.css",
        );


        $data["jspagelevel"]  = array(
            "assets/frontendpenta/js/jquery.min.js",
            "assets/frontendpenta/js/jquery.plugin.min.js",
            "assets/frontendpenta/js/bootstrap.min.js",
            "assets/frontendpenta/js/jquery.flexslider-min.js",
            "assets/frontendpenta/js/smooth-scroll.min.js",
            "assets/frontendpenta/js/skrollr.min.js",
            "assets/frontendpenta/js/spectragram.min.js",
            "assets/frontendpenta/js/scrollReveal.min.js",
            "assets/frontendpenta/js/isotope.min.js",
            "assets/frontendpenta/js/twitterFetcher_v10_min.js",
            "assets/frontendpenta/js/lightbox.min.js",
            "assets/frontendpenta/js/jquery.countdown.min.js",
            "assets/frontendpenta/js/scripts.js",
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
            "assets/plugins/apexcharts/apexcharts.js",
            
            

            "assets/plugins/flot/jquery.flot.js",
            "assets/plugins/flot/jquery.flot.time.js",
            "assets/plugins/flot/jquery.flot.resize.js",
            "assets/plugins/flot/jquery.flot.pie.js",
            "assets/plugins/flot/jquery.flot.stack.js",
            "assets/plugins/flot/jquery.flot.crosshair.js",
            "assets/plugins/flot/jquery.flot.categories.js",
            "assets/plugins/bootstrap-sweetalert/sweetalert.min.js",
            "assets/plugins/bootstrap-select/bootstrap-select.min.js",
            "assets/plugins/DataTables/media/js/jquery.dataTables.js",
            "assets/plugins/DataTables/media/js/dataTables.bootstrap.min.js",
            "assets/plugins/jquery-datatables-checkboxes/js/dataTables.checkboxes.min.js",
            "assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js",
            "assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js",
            "assets/js/bootstrap-filestyle.min.js",
            "assets/js/number-divider.js",
            "gauge/gauge.min.js",
            "assets/plugins/raphael/raphael.min.js",
            "assets/plugins/morris.js/morris.min.js",
            "assets/chart/highcharts.js",
            "assets/js/chart/canvasjs.min.js",
            "assets/js/chart/jquery-asPieProgress.js",
            "assets/js/chart/jquery-gauge.min.js",
            "assets/js/chart/cmGauge.js",
            "assets/js/chart/d3.min.js",
            "assets/js/chart/d3pie.min.js",
            "assets/loading/loadingoverlay.min.js",
            "assets/chart/jquery-plugin-circliful-master/js/jquery.circliful.min.js",
            // "assets/js/app/sevensmarts.js?version=" . $this->lastversion,
            "assets/js/app/firebase.js?version=" . $this->lastversion,
            "assets/js/app/tabel/tabelHomePenta.js?version=" . $this->lastversion,
            
        );
        $data["customscript"] = "
                                Tabel.init('".base_url()."');
        ";


        $this->load->view("global/header_homepenta", $data);
        $this->load->view("global/homepenta/content");
        $this->load->view("global/footer_homepenta");
    }

    public function ajax_list()
    {
        $tabel2 = $this->tabel2;
        $column_order = $this->column_order;
        $column_search = $this->column_search;
        $order = $this->order;
        $this->Model_homepenta->set_variable($tabel2, $column_order, $column_search, $order);
        $list = $this->Model_homepenta->get_datatables();
        $data = array();
        $no = $_POST['start'];
        $master = $this->master;
       
        // ("#", "Alamat Lengkap", "Nama Pemberi Kerja", "Kelurahan", kecamatan","Lappangan Usaha","No Telp","Email","Kode Pos","Kontak Person"),
        //"tampilkolom" => array("#","Pemberi Kerja", "Alamat Lengkap","Kelurahan", "Kecamatan","Lapangan Usaha","No Telp","Email","Kode Pos","Kontak Person"),
        foreach ($list as $dt) {
            $alamat     = $dt->alamat;
			$rt 	    = $dt->rt;
			$rw 	    = $dt->rw;
            $id         = $dt->id;
            $alamatlengkap = $alamat . "," . $rt . "," . $rw;
            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $dt->namapemberikerja;
            $row[] = $alamatlengkap;
            $row[] = $dt->kelurahan;
            $row[] = $dt->kecamatan;
            $row[] = $dt->lap_usaha;
            $row[] = $dt->notelp;
            $row[] = $dt->email;
            $row[] = $dt->kodepos;
            $row[] = $dt->kontakperson;
  
            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_homepenta->count_all(),
            "recordsFiltered" => $this->Model_homepenta->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    public function ieM7()
    {
        $action = $this->input->post('action');
        $data['act'] = $action;
        $data['master'] = $this->master;
        $data['items'] = $this->ie_items;
        return $this->load->view($this->folderview . '/ieM7', $data);
    }
    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $data['hasil'] = $this->Model_home->saveM7($master, $items);
        return $this->load->view($this->folderview . '/confirm', $data);
    }

    public function hpsM7()
    {
        $master = $this->master;
        $tabelmaster = $master['tabel'];
        $syarathapus = $master['syarathapus'];
        $id = $this->input->post("id");
        $data['hasil'] = $this->Model_home->hpsM7($tabelmaster, $syarathapus, $id);
        return $this->load->view($this->folderview . '/confirm', $data);
    }
    public function do_upload()
    {
        $sparepart = cek_id("sparepart");
        $fileName = $_FILES["file"]["name"];
        $extension = pathinfo($fileName, PATHINFO_EXTENSION);
        $fileTemp = $_FILES["file"]["tmp_name"];
        $fileType = $_FILES["file"]["type"];
        $fileSize = $_FILES["file"]["size"];
        $nmfile = $sparepart . '.' . $extension;

        if (move_uploaded_file($fileTemp, 'img/sparepart/' . $nmfile)) {
            $size = filesize('img/sparepart/' . $nmfile);
            $path = $_SERVER['DOCUMENT_ROOT'] . '/img/sparepart/' . $nmfile;
            $new_path = $_SERVER['DOCUMENT_ROOT'] . '/img/sparepart/new/' . $nmfile;
            $config['image_library'] = 'gd2';
            $config['source_image'] = $path;
            $config['new_image'] = $new_path;
            $config['create_thumb'] = true;
            $config['maintain_ratio'] = true;
            $config['width'] = 75;
            $config['height'] = 50;

            $this->load->library('image_lib', $config);
            $this->image_lib->resize();
            $size2 = filesize('img/sparepart/' . $nmfile);

            $hasil = array('ukuran' => $size2, 'nama' => $nmfile, 'path' => $path);
            $data['hasil'] = json_encode($hasil);
            $this->load->view($this->folderview . '/confirm', $data);
        }
    }
}
