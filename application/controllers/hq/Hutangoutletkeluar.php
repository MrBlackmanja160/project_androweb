<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Hutangoutletkeluar extends CI_Controller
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

        //  echo $this->db->last_query();


        //set manualy
        $this->scope  = "hq";
        $this->lastversion = getLastVersion();
        $this->load->model($this->scope . '/Model_hutangoutletkeluar');
        $this->folderview = "hutangoutletkeluar";
        $this->things = "Hutangoutletkeluar";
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
            "tabel" => "m_akun",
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
            // "tampilkolom" => array("#","Action" ,"No Akun","Nama Akun","A/P","Awal","Debet","Kredit","Akhir"),
            "tampilkolom" => array("#", "Outlet", "Hutang Produksi", "Hutang Non Produksi"),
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
        $this->tabel = "det_bukubesar a";
        $this->column_order = array(null, null, "a.id", "a.akun", "d.ap");
        $this->column_search = array("concat(c.nokat,b.urut,'.',a.noakun)", "a.akun", "d.ap");
        // $this->order = array("c.nokat,ABS(b.urut),ABS(a.noakun)" => "asc","a.noakun"=>"asc");
        //c.nokat,b.urut

        //untuk select kolom nm = harus sama dengan nama kolom di base_tabel
        $this->ie_items = array(
            array(
                "nm" => "idurut", "label" => "Nomor", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select a.id,concat(b.nokat,a.urut,' - ',a.nama) as urut from m_urutbb a 
                                          left join m_kategoribb b on b.id=a.idkat where a.isdeleted=0 order
                                           by b.nokat,ABS(a.urut) asc",
                "base_kolom" => "urut", "base_tabel" => "m_kategoriakun",
                "unik" => "T", "required" => "Y"
            ),

            array(
                "nm" => "noakun", "label" => "Index", "maxlength" => 3,
                "jns" => "number", "readonly" => false,
                "unik" => "T", "required" => "Y"
            ),

            array(
                "nm" => "akun", "label" => "Nama Akun", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "unik" => "T", "required" => "Y"
            ),
            array(
                "nm" => "ytedc", "label" => "EDC", "maxlength" => 50,
                "jns" => "checkbox", "readonly" => false,
                "unik" => "T", "required" => "T"
            ),
            array(
                "nm" => "bulantutupbuku", "label" => "Periode Bulan", "maxlength" => 50,
                "jns" => "selcustomquery", "customquery" => "select id,nama from m_bulan where isdeleted=0", "base_kolom" => "nama", "readonly" => false,
                "unik" => "T", "required" => "T"
            ),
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


        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
        $iduser         = $this->session->userdata("iduser");
        $user           = $this->db->query("select * from m_user where id='$iduser'")->row_array();
        $data["user"]   = $user;
        $data["namastore"] = $namastore;

        $divisis = $this->db->query("select * from divisi where  isdeleted=0")->num_rows();
        $xy = 4;
        $rightkolom = [];
        for ($i = 0; $i < $divisis; $i++) {
            # code...
            $rightkolom[] = $xy++;
        }

        $master = $this->master;
        $master["rightkolom"] = $rightkolom;

        $data['master'] = $master;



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
            "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.css",
            "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
            "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.css",
            "assets/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css",
            "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css",
            "assets/plugins/select2/dist/css/select2.min.css"
        );

        $data["jspagelevel"]  = array(
            "assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js",
            "assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js",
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
            "assets/js/bootstrap-filestyle.min.js",
            "assets/loading/loadingoverlay.min.js",
            "assets/plugins/highlight/highlight.common.js",
            "assets/js/demo/render.highlight.js",
            "assets/plugins/select2/dist/js/select2.min.js",
            "assets/js/app/tabel/tabel".$this->master["controller"].".js?version=" . $this->lastversion,
            "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=" . $this->lastversion,
        );

        $data["customscript"] = "Tabel.init('" . base_url() . "');
                                  Sevensmarts.init('" . base_url() . "');
                                  
                                  ";

        $otority = cekOtority($this->scope);
        $this->load->view("global/header_menu", $data);
        if ($otority) {
            $this->load->view($this->scope . "/" . $this->folderview . "/content");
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
       
        $bulan  = $this->uri->segment(4);
        $iddivisi  = $this->uri->segment(5);

        $jenis  = $this->uri->segment(6);
        
        if($jenis=="produksi"){
            $idakun = getAkunBB("hutangStokProduksi");
        }else{
            $idakun = getAkunBB("hutangStokNonProduksi");
        }

     
        $this->Model_hutangoutletkeluar->set_variable($tabel, $column_order, $column_search, $order,$idakun,$bulan,$iddivisi);
        $list = $this->Model_hutangoutletkeluar->get_datatables();

       // echo $this->db->last_query();
       
        
        $data = array();
        $no = $_POST['start'];
        $master = $this->master;

        $edtbtn =  $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";

        if($bulan==""){
            $bl = date("m");
            $th = date("Y");
        }else{
            $conv = explode("-",$bulan);
            $th   = $conv[0];
            $bl   = $conv[1];
        }

        $sawal = getSAwalBulan($idakun,$bl,$th,$iddivisi);

        $no = 0;
        foreach ($list as $dt) {
            $id        = $dt->id;
            $idakun    = $dt->idakun;
            $no++;
            $akun      = getnoakunkomplit($idakun);
            $DK        = ($dt->dk=="1") ? "D" : "K";
            $nominal   = $dt->nominal;

            $saldoakhir = hitungSaldoAkhir($idakun,$sawal,$dt->dk,$nominal);
            
            $sawal      = $saldoakhir;
            
            $row        = array();
            $nobukti    = $dt->nobukti;
            $transaksi  = "";//getTransaksiName($nobukti);
            $transname  = "";//$transaksi["transaksi"];
            // $controller = $dt->controller;//$transaksi["controller"];
            $temp_id    = $dt->temp_id;
            // $scope      = $dt->scope;
            // $link       = base_url().$scope."/".$controller."/explore/".$temp_id;
            $row[]      = $no;
            $row[]      = tglX2Indonesia($dt->tglposting);
            // $row[]      =  "<a target='_blank' href='$link' data-toggle='tooltip' title='$transname' class='btn btn-primary btn-xs'> $nobukti </a>";
            $row[]      = $dt->nobukti;
            $row[]      = $dt->uraian;
            // $row[]      = $DK;
            $row[]      = convMoney($dt->nominal);
            $row[]      = convMoney($saldoakhir);
            $data[]     = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_hutangoutletkeluar->count_all(),
            "recordsFiltered" => $this->Model_hutangoutletkeluar->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    public function getDetailHutang()
    {
        $bulan = $this->input->post("bulan");
        $iddivisi = $this->input->post("iddivisi");
        $jenis = $this->input->post("jenis");

        if ($bulan == "") {
            $bl = date("m");
            $th = date("Y");
        } else {
            $conv = explode("-", $bulan);
            $th   = $conv[0];
            $bl   = $conv[1];
        }

        if ($jenis == "produksi") {
            $idakun = getAkunBB("hutangStokProduksi");
        } else {
            $idakun = getAkunBB("hutangStokNonProduksi");
        }

        $akun = getnoakunkomplit($idakun);
        $ap = $akun["ap"];
        $namaakun = $akun["akunkomplit"];

        $saldoawal  = getSAwalBulan($idakun, $bl, $th, $iddivisi);
        $debet      = totDK($idakun, "1", $bl, $th, $iddivisi);
        $kredit     = totDK($idakun, "2", $bl, $th, $iddivisi);
        $saldoakhir = getSAkhirBulan($saldoawal, $debet, $kredit, $ap);

        $hasil = array(
            "namaakun" => $namaakun,
            "s_awalhut" => convMoneyCustom($saldoawal, 0),
            "h_keluar" => convMoneyCustom($debet, 0),
            "h_masuk" => convMoneyCustom($kredit, 0),
            "s_akhirhut" => convMoneyCustom($saldoakhir, 0),

        );
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function ieM7()
    {
        $this->session->set_userdata("savemaster", "open");
        $savemaster = $this->session->userdata("savemaster");
        $action = $this->input->post('action');
        $data['act'] = $action;
        $data['master'] = $this->master;
        $data['items'] = $this->ie_items;
        return $this->load->view($this->scope . "/" . $this->folderview . '/ieM7', $data);
    }

    public function aksesbb()
    {
        $idakun = $this->input->post("idakun");

        $this->db->select("a.*,concat(c.nokat,b.urut,'.',a.noakun,' - ',a.akun) as noakun,d.ap ");
        $this->db->from($this->tabel);

        $this->db->join("m_urutbb b", "b.id=a.idurut", "left");
        $this->db->join("m_kategoribb c", "c.id=b.idkat", "left");
        $this->db->join("m_ap d", "d.id=a.idap", "left");

        $this->db->where("a.id", $idakun);
        $hasil = $this->db->get()->row_array();
        $data["rc"] = $hasil;

        $data["idakun"] = $idakun;
        return $this->load->view($this->scope . "/" . $this->folderview . '/aksesbb', $data);
    }
    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_hutangoutletkeluar->saveM7($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveDisAksesBB()
    {
        $hasil = $this->Model_hutangoutletkeluar->saveDisAksesBB();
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
        $hasil = $this->Model_hutangoutletkeluar->hpsM7($tabelmaster, $syarathapus, $id);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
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
