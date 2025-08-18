<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Budgeting extends CI_Controller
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
    public $ie_detail;
    public $ie_master;
    public $ie_proyek;
    public $column_order;
    public $column_search;
    public $order;
    public $column_orderDet;
    public $column_searchDet;
    public $orderDet;
    public $tabel;
    public $tabelDet;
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
      //  echo $this->db->last_query();
        $idmenu = $z["id"];
        $p = $this->db->query("select a.parent,
                               a.menu,
                               b.id,
                               b.menu as menuparent
                               from menu a
                               left join menu b
                               on a.parent=b.id
                               where a.id='$idmenu'")->row_array();
        //echo $this->db->last_query();
        $idlevel = $this->session->userdata("idlevel");
        $query2 = "select a.add,a.edit,a.delete,a.print from detailakses a 
                   where a.idmenu='$idmenu' and a.idlevel='$idlevel'";
        $akses  = $this->db->query($query2)->row_array();

        //  echo $this->db->last_query();

        //set manualy
        $this->scope = "hq";
        $this->lastversion = getLastVersion(); 
        $this->isglobal = "T";
        ($this->isglobal == "Y") ? $this->load->model('global/Model_budgeting') : $this->load->model($this->scope . '/Model_budgeting');
        $this->folderview = ($this->isglobal == "Y") ? "global/budgeting" : $this->scope . "/budgeting";
        $this->things = "Budgeting";
        $this->master = array(
            "iduser" => $this->session->userdata("iduser"),
            "scope" => $this->scope,
            "leveluser" => $this->session->userdata("level"),
            "idmenu" => $idmenu,
            "menuparent" => $p["menuparent"],
            "menu" => $p["menu"],
            "yAdd" => $akses["add"],
            "yEdit" => $akses["edit"],
            "yDelete" => $akses["delete"],
            "yPrint" => $akses["print"],
            "form_master" => "formMaster", // form input edit
            "form_detail" => "formM7det",
            "tabel" => "budget_master",
            "tabeldet" => "budget_detailupload",
            "id_form" => "formM7",
            "save_master" => "savemaster",
            "save_detail" => "savedetail",
            "idTabel" => "data-table", // id tabel,
            "idTabelDet" => "data-tabledet", // id tabel,
            "tabelrekap" => "data-table-rekap",
            "tabel1" => "data-table1",
            "tabel2" => "data-table2",
            "tabel3" => "data-table3",
            "tabel4" => "data-table4",
            "tabel5" => "data-table5",
            "tabel6" => "data-table6",
            "tabel7" => "data-table7",
            "tabel8" => "data-table8",
            "id_name" => "idM7", // id data per row
            "tampilkolom" => array("#", "Action", "Nobukti", "Tanggal","Nama Proyek", "Sub Total RAPP 1", "Sub Total RAPP 2","Grandtotal","Realisasi","Progress", "Status"),
            "tampilkolomdet" => array("#", "Action", "Barang","Satuan Jual", "@Harga Satuan Jual", "Qty","Total"),
            "judul" => $p["menu"], // Judul Tabel
            "detail_judul" => "Detail ".$p["menu"],
            "controller" => $controller, // Nama Kontroller
            "btnSubmitID" => "btM7", // id Button submit di Form Input Edit
            "btnsubmit_master" => "btsubmitmaster", // id Button submit di Form Input Edit
            "btnsubmit_detail" => "btsubmitdetail", // id Button submit di Form Input Edit
            "addbtn" => "addM7", // id Button Add
            "edtbtn" => "edtM7",
            "hpsbtn" => "hpsM7",
            "edtbtntransaksi" => "edtM7Transaksi",
            "control2" => "ieM7", //nama fungsi di Kontroller untuk Input Edit
            "con_save" => "saveM7",
            "con_hapus" => "hpsM7",
            "con_detail" => "detailM7",
            "body" => "bodyM7", // div untuk mengisi data di modal
            "modal" => "modalM7", // nama modal
            "forload" => "masterM7", // untuk load //refresh data
            "panelBody" => "datatabelM7", // namapanel
            "base_url" => base_url(),
            "syarathapus" => array( //bisa beberapa tabel.

            ),
            "syarathapusDet" => array( //bisa beberapa tabel.

            ),
        );
        //variable for model
        $this->tabel = "budget_master a";
        $this->tabelDet = "budget_detailupload a";

        $this->column_order = array(null, null, "a.nobukti","a.ket");
        $this->column_search = array("a.nobukti","a.ket");
        $this->order = array("a.created" => "desc");

        $this->column_orderDet = array(null, null, "a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompokbudgeting");
        $this->column_searchDet = array("a.kode", "a.nama", "a.kategori", "a.uraian", "a.satuan", "a.hargasatuan");
        $this->orderDet = array("a.nourut" => "asc");

//untuk select kolom nm = harus sama dengan nama kolom di base_tabel
        //"tampilkolom" => array("#","Action" ,"Kode","Nama","Merk","Kelompok","Jenis","PPN"),
       
// dont forget update ajax_list = list , action data item-name , di model = untuk query nya.

        $this->ie_master = array(
            array("nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
                "jns" => "text", "readonly" => true,
                "base_kolom" => "type", "base_tabel" => "type_mitra",
                "unik" => "T", "required" => "Y"),
            array("nm" => "tanggal", "label" => "Tanggal", "maxlength" => 100,
                "jns" => "date", "readonly" => true,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
            // array("nm" => "ket", "label" => "Uraian", "maxlength" => 100,
            //     "jns" => "text", "readonly" => false,
            //     "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            //     "unik" => "T", "required" => "Y"),
             array("nm" => "idproyek", "label" => "Proyek", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select a.id,concat(a.prefix,' - ',a.cabang) as cabang
                                  from m_cabang a  where a.hps=0",
                "customdata" => array(
                     "tooltip_button_add" => "Tambah Proyek",
                     "id_button_add" => "addproyek",
                     "function_save" => "saveproyek",
                ),
                "base_kolom" => "cabang", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),   
             array("nm" => "nama", "label" => "Nama", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
            array("nm" => "dibuatoleh", "label" => "Di Buat Oleh", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),          
            //  array("nm" => "idbayar", "label" => "Bayar", "maxlength" => 100,
            //     "jns" => "combocustomquery", "readonly" => false,
            //     "customquery" => "select id,bayar from m_bayar where isdeleted=0 order by num asc",
            //     "base_kolom" => "bayar", "base_tabel" => "nama",
            //     "unik" => "T", "required" => "Y"),        
            // array("nm" => "ytpajak", "label" => "PPN", "maxlength" => 100,
            //     "jns" => "checkbox", "readonly" => false,
            //     "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            //     "unik" => "T", "required" => "Y"),    

            array("nm" => "status", "label" => "Status", "maxlength" => 100,
                "jns" => "status", "readonly" => true,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),

        );
        $this->ie_proyek = array(
            array("nm" => "cabang", "label" => "Proyek", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "unik" => "T", "required" => "Y"),
            array("nm" => "alamat", "label" => "Alamat", "maxlength" => 100,
                "jns" => "textarea", "readonly" => false,
                "unik" => "T", "required" => "Y"),
            array("nm" => "pimpinan", "label" => "Pimpinan", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "unik" => "T", "required" => "Y"),
            array("nm" => "notelp", "label" => "No Telp", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "unik" => "T", "required" => "Y"),
            array("nm" => "prefix", "label" => "Prefix Code", "maxlength" => 2,
                "jns" => "text", "readonly" => false,
                "unik" => "Y", "required" => "Y"),    

        );
        $this->ie_detail = array(
                array("nm" => "kode", "label" => "Kode", "maxlength" => 100,
                    "jns" => "text", "readonly" => true,
                    "customquery" =>   "",
                    "base_kolom" => "nama", "base_tabel" => "m_yt",
                    "unik" => "Y", "required" => "Y"),
                array("nm" => "idkategori", "label" => "Kategori", "maxlength" => 100,
                    "jns" => "selcustomquery", "readonly" => true,
                    "customquery" =>   "select id,kategori from kategori where isdeleted=0",
                    "base_kolom" => "kategori", "base_tabel" => "m_yt",
                    "unik" => "Y", "required" => "T"),
                    array("nm" => "uraian", "label" => "Uraian", "maxlength" => 100,
                    "jns" => "text", "readonly" => false    ,
                    "customquery" =>   "select id,kategori from kategori where isdeleted=0",
                    "base_kolom" => "kategori", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),
                    array("nm" => "idsatuan", "label" => "Satuan", "maxlength" => 100,
                    "jns" => "selcustomquery", "readonly" => true,
                    "customquery" =>   "select id,satuan from satuan where isdeleted=0",
                    "base_kolom" => "satuan", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),
                array("nm" => "hargasatuan", "label" => "Hrg.Satuan", "maxlength" => 30,
                    "jns" => "moneydecimal", "readonly" => false,
                    "customquery" => "select id,concat(kode,' - ',nama) as pelanggan from m_mitrausaha where hps=0 and idtype=1",
                    "base_kolom" => "pelanggan", "base_tabel" => "m_mitrausaha",
                    "unik" => "T", "required" => "Y"),
                array("nm" => "k_f", "label" => "K/F", "maxlength" => 5,
                    "jns" => "moneydecimal", "readonly" => false,
                    "customquery" =>   "select * from m_satuanbarang where id='xyz'",
                    "base_kolom" => "satuan", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "Y"),    
                array("nm" => "vol", "label" => "Vol", "maxlength" => 9,
                    "jns" => "moneydecimal", "readonly" => false,
                    "customquery" => "select id,concat(kode,' - ',nama) as pelanggan from m_mitrausaha where hps=0 and idtype=1",
                    "base_kolom" => "pelanggan", "base_tabel" => "m_mitrausaha",
                    "unik" => "T", "required" => "Y"),        
              
        );
    }

    public function bacaexcel(){
        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile("excel/templateBudgeting.xlsx");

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
            array("menuaktif" => $master["menuparent"], //khusus home tampilkan
                "submenuaktif" => $master["menu"], //khusus home tampilkan
                "judul" => $judul . ' | ' . $kopjudul)
        );

        $data['master'] = $this->master;
        $data["idt"] = $this->db->query("select * from identitas where id=1")->row_array();
        $iduser = $this->session->userdata("iduser");
        $user = $this->db->query("select * from m_user where id='$iduser'")->row_array();
        $data["user"] = $user;
        $data["namastore"] = $namastore;

        $data["csspagelevel"] = array(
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
            "assets/plugins/select2/dist/css/select2.min.css",
            "assets/css/sevensmarts.css?version=".$this->lastversion,
        );
        $data["jspagelevel"] = array(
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
            "assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js",
            "assets/js/bootstrap-filestyle.min.js",
            "assets/loading/loadingoverlay.min.js",
            "assets/plugins/highlight/highlight.common.js",
            "assets/js/demo/render.highlight.js",

            "assets/plugins/select2/dist/js/select2.min.js",
            "assets/js/app/tabel/tabel".$this->master["controller"].".js?version=".$this->lastversion,
            "assets/js/app/sevensmarts.js?version=".$this->lastversion,
            "assets/js/app/firebase.js?version=".$this->lastversion,
        );
        $data["customscript"] = "Tabel.init('" . base_url() . "');
                                  Sevensmarts.init('" . base_url() . "');
                                  
                                  Highlight.init();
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

    public function downloadTemplateBudgeting(){
       
        $this->load->helper('download');
        $data = file_get_contents('./excel/templateBudgeting.xlsx');
        force_download("templateBudgeting.xlsx",$data);
    }

    public function savemaster()
    {
        $master        = $this->master;
        $items         = $this->ie_master;
        $mode          = $this->uri->segment(4);
        $hasil         = $this->Model_budgeting->savemaster($master, $items,$mode);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }

    public function getProyek()
    {
        $idarea = $this->input->post("filter");
        $hasil = $this->Model_budgeting->getProyek($idarea);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

  

    public function savedetail()
    {
        $master        = $this->master;
        $items         = $this->ie_detail;
        $hasil         = $this->Model_budgeting->savedetail($master, $items);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }

    public function downloadJos()
    {
        $spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'Hello World !');
        
		$writer = new Xlsx($spreadsheet);
		
		$filename = 'simple';
		
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'. $filename .'.xlsx"'); 
		header('Cache-Control: max-age=0');

		$writer->save('php://output');
 
    }


    public function explore()
    {

        // $spreadsheet = new Spreadsheet();
        // $sheet = $spreadsheet->getActiveSheet();
        // $sheet->setCellValue('A1', 'Hello World !');
        
        // $writer = new Xlsx($spreadsheet);
 
        // $filename = 'name-of-the-generated-file.xlsx';
 
        // $writer->save($filename);


        $kopjudul = getKopJudul();
        $master = $this->master;
        $judul = $master['judul'];
        $data["scope"] = $this->scope;
        $namastore = "";
        $tabelMasterSession = $master["tabel"];
        $tabelDetSession = $master["tabeldet"];
        $this->session->set_userdata("$tabelMasterSession","Ready");
        $this->session->set_userdata("$tabelDetSession","Ready");

        if ($this->scope == "store") {
            $iddivisi = $this->session->userdata("iddivisi");
            $div = $this->db->query("select * from divisi where id='$iddivisi'")->row_array();
            $namastore = $div["name"];
        }

        $this->session->set_userdata(
            array("menuaktif" => $master["menuparent"], //khusus home tampilkan
                "submenuaktif" => $master["menu"], //khusus home tampilkan
                "judul" => $judul . ' | ' . $kopjudul)
        );

        $temp_id = $this->uri->segment(4);
        $data["temp_id"] = $temp_id;
        $tabel = $master["tabel"];
        $tabeldetail = $master["tabeldet"];

        
        $cek = $this->db->query("select *,date_format(tanggal,'%d/%/m%/Y') as tanggal from $tabel where temp_id=$temp_id");
       
        if($cek->num_rows()==0){
            $action = "add";
            $status = "O";
            $statusadddetail = "T";
            $iddivisiinput = "";
            $tanggalbukti  = date("d/m/Y");
        }else{
            $action = "edit";
            $y = $cek->row_array();
            $status = $y["status"];
            $iddivisiinput = $y["iddivisi"];
            if($status=="O"){
                $statusadddetail = "Y";
            }else{
                $statusadddetail = "T";
            }
            $tanggalbukti = $y["tanggal"];
        }

        $detail = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0")->num_rows();
        if($detail>0){
            $enable = "T";
        }else{
            $enable = "Y";
        }

        $data["action"]   = $action;
        $data["status"]   = $status;

        $master           = $this->master;

        //untuk setting master yang di disable pada kondisi tertentu
        $master["disablemaster"] = ["transaksi"=>$master["controller"],
                                     "content" => [["id"=>"idpelanggan","enable"=>$enable]]
                                   ];  //func

        $master["status"] = $status;
        $master["action"] = $action;
        $master["statusadddetail"] = $statusadddetail;
        $master["temp_id"] = $temp_id;

        $data['master'] = $master;
        $data["idt"] = $this->db->query("select * from identitas where id=1")->row_array();
        $iduser = $this->session->userdata("iduser");
        $user = $this->db->query("select * from m_user where id='$iduser'")->row_array();
        $data["user"] = $user;
        $data["namastore"] = $namastore;

        $data["csspagelevel"] = array(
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
                                "assets/plugins/select2/dist/css/select2.min.css",
                                "assets/css/sevensmarts.css?version=".$this->lastversion,
                                "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.css",
                                "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.css",
                                "assets/plugins/bootstrap-combobox/css/bootstrap-combobox.css",
                                "assets/plugins/x-editable-bs4/dist/bootstrap4-editable/css/bootstrap-editable.css",
                                "assets/plugins/x-editable-bs4/dist/inputs-ext/address/address.css",
                                "assets/plugins/x-editable-bs4/dist/inputs-ext/typeaheadjs/lib/typeahead.js-bootstrap.css"
        );
        $data["jspagelevel"] = array(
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
                                "assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js",
                                "assets/js/bootstrap-filestyle.min.js",
                                "assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js",
                                "assets/loading/loadingoverlay.min.js",
                                "assets/plugins/highlight/highlight.common.js",
                                "assets/js/demo/render.highlight.js",
                                "assets/plugins/jquery-migrate/dist/jquery-migrate.min.js",
                                "assets/plugins/x-editable-bs4/dist/bootstrap4-editable/js/bootstrap-editable.min.js",
                                "assets/plugins/x-editable-bs4/dist/inputs-ext/address/address.js",
                                "assets/plugins/x-editable-bs4/dist/inputs-ext/typeaheadjs/lib/typeahead.js",
                                "assets/plugins/x-editable-bs4/dist/inputs-ext/typeaheadjs/typeaheadjs.js",
                                "assets/plugins/x-editable-bs4/dist/inputs-ext/wysihtml5/wysihtml5.js",
                                "assets/plugins/select2/dist/js/select2.min.js",
                                "assets/js/simple.money.format.js",
                                "assets/js/number-divider.js",
                                "assets/js/jquery.maskMoney.js",

                                "assets/js/app/sevensmarts_budgeting.js?version=".$this->lastversion,
                                "assets/js/app/tabel/tabel".$this->master["controller"]."Det.js?version=".$this->lastversion,
           
        );

        //for xeditable (sementara manual dulu )

        $custom2 = "";
        $custom2 .= "$.fn.editable.defaults.mode = 'inline';
                     $.fn.editable.defaults.inputclass = 'form-control input-sm money';
                    //  $.fn.editable.defaults.url = '/post';"
                     ;

        $ie_master = $this->ie_master;
        $crop_ie = "";

        foreach($ie_master as $ik){
                                      
            $jns = $ik["jns"];
            if($jns == "selcustomqueryWithCrud"){
                $id_button_add = $ik["customdata"]["id_button_add"];

                $crop_ie .="$(document).on('click', '#$id_button_add', function (e) {
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    e.preventDefault();
                    showloading('show');
                    $.ajax({
                        url: base_url + '' + scope + '/' + controller + '/addproyek',
                        cache: false,
                        type: 'post',
                        data: {action:'add',id:''},
                        success: function (msg) {
                            getScripts(script_arr, function () {
                                // do something...
                            });
                
                            showloading('hide');
                            $('#' + body).html(msg);
                
                            $('#' + modal).modal({
                                backdrop: 'static',
                                keyboard: false // to prevent closing with Esc button (if you want this too)
                            });
                        }
                    });
                    
                    return false;
                });";
            }elseif($jns=="croppie"){
              
                $detail = $ik["croppie"];
                $cropscript = cropScript($ik);
                $image_id = $detail["data"]["image_id"];
                $modal_id = $detail["data"]["modal_id"];
                $crop_ie .="
                $(document).on('click','#$image_id',function(e){
                    $('#$modal_id').modal({
                        backdrop: 'static',
                        keyboard: false  // to prevent closing with Esc button (if you want this too)
                      })
                })

                $(document).on('shown.bs.modal','#$modal_id',function(e){
                   
                   $cropscript
                })


                
                ";
            }elseif($jns=="uploadpdf"){
                $nm_id      = $ik["nm"];
                $idupload   = $nm_id."_uploadpdf";
                $scope      = $this->master["scope"];
                $controller = $this->master["controller"];
                $linkupload = base_url()."Tools/upload_pdf";

                $crop_ie .= "$(document).on('change','#$idupload',function(e){
                                var ext = $('#$idupload').val().split('.').pop().toLowerCase();
                                var size = this.files[0].size;
                                var ukuran = Number(size);
                                if (ukuran > 20000000) {
                                    swal('Gagal', 'Max File Size adalah 2Mb', 'warning');
                                    $('#$idupload').filestyle('clear');
                                } else if ($.inArray(ext, ['pdf']) == -1) {
                                    sweetAlert({
                                        title: 'Warning!',
                                        text: 'Bukan File PDF',
                                        type: 'warning'
                                    });
                                    $('#$idupload').filestyle('clear');
                                } else {
                                    var file_data = $('#$idupload').prop('files')[0];
                                    var form_data = new FormData();
                                    form_data.append('file', file_data);
                                    $.ajax({
                                        url: '$linkupload',
                                        dataType: 'text', // what to expect back from the PHP script, if anything
                                        cache: false,
                                        contentType: false,
                                        processData: false,
                                        data: form_data,
                                        type: 'post',
                                        success: function(msg) {
                                            console.log(msg);
                                            var hasil = JSON.parse(msg);
                                            var namafile = hasil.nama;
                                            // alert(namafile);
                                            $('#$nm_id').val(namafile);
                                        }
                                    });
                                }
                            });";

            }
        }

       // $custom2 .= "$('#bahan').editable();";

       /*

        $(document).on("click", "#addproyek", function (e) {
		e.stopPropagation();
        e.stopImmediatePropagation();
        e.preventDefault();
        showloading("show");
		$.ajax({
			url: base_url + "" + scope + "/" + controller + "/addproyek",
			cache: false,
			type: "post",
			data: {action:"add",id:""},
			success: function (msg) {
                getScripts(script_arr, function () {
                    // do something...
                });

                showloading("hide");
				$("#" + body).html(msg);

				$("#" + modal).modal({
					backdrop: "static",
					keyboard: false // to prevent closing with Esc button (if you want this too)
				});
			}
        });
        
        return false;
    });

       */

        $custom2 .= "
                        //$('.money').simpleMoneyFormat();
                        
                        $('.money').divide({
                            delimiter:'.',
                            divideThousand:true,
                            delimiterRegExp: /[\.\,\s]/g
                        });

                        function isNumber(evt) {
                            evt = (evt) ? evt : window.event;
                            var charCode = (evt.which) ? evt.which : evt.keyCode;
                            var allow = 'ya';
                            console.log(charCode);
                            if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                                allow = 'tidak';
                            }
                        
                            if(charCode==44){
                                allow = 'ya';
                            }
                        
                            if(allow=='tidak'){
                              return false;
                            }
                            return true;
                        }

                    //     $('#bahan').editable({
                    //     type: 'text',
                    //     title: 'Enter username',
                    //     success: function(response, newValue) {
                    //       //  var value = parseFloat(newValue, 10).toFixed(0).replace(/(\d)(?=(\d{3})+\,)/g, '$1.').toString();
                    //        // console.log(value);
                    //       //  $(this).text(value);
                    //         // $('#bahan').divide({
                    //         //     delimiter:'.',
                    //         //     divideThousand:true,
                    //         //     delimiterRegExp: /[\.\,\s]/g
                    //         // });
                            
                    //         // var k = newValue.toFixed(2).replace(/(\d)(?=(\d{3})+.)/g, '$1,');// Utils.numberFormat(newValue,2);
                    //         // console.log(k);
                    //        // userModel.set('username', newValue); //update backbone model
                    //     }
                    // });
                    
                    // $('#bahan').on('save',function(e,params){
                    //     alert('Saved value: ' + params.newValue);
                    //     $(this).text('josss');
                    // });
                    
                    ";
        $data["customscript"] = "Tabel.init('" . base_url() . "','" . $temp_id . "');
                                  Sevensmarts.init('" . base_url() . "');
                                  
                                  Highlight.init();
                                  $custom2
                                  $crop_ie

                                  ";

        $data["ie_master"] = $this->ie_master;
        $data["ie_detail"] = $this->ie_detail;

        $otority = cekOtority($this->scope);

        $iddivisiaktif = $this->session->userdata("iddivisi");
        if($iddivisiinput==""){
            $aksesok = true;
        }elseif($iddivisiaktif == $iddivisiinput){
            $aksesok = true;
        }else{
            $aksesok = false;
        }

        $this->load->view("global/header_menu", $data);


        if ($otority && $aksesok) {
            $this->load->view($this->folderview . "/contentinput");
           // $this->load->view('global/modalscope');
            $this->load->view("global/modalwidth");
        } else {
            $this->load->view("global/forbidden");
        }
        $this->load->view("global/footer");
    }

    public function cektempid()
    {
        $tempid = cek_id("urut");
        $hasil = array("temp_id" => $tempid);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    

    public function setidpelanggan(){
        $idjenispelanggan = $this->input->post("idjenispelanggan");
        $temp_id = $this->input->post("temp_id");
        $tabel   = $this->master["tabeldet"];
        $tabelmaster = $this->master["tabel"];

        $new["idjenispelanggan"] = $idjenispelanggan;
        $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
        $this->db->update("$tabelmaster",$new);

         $hasil    = array('Sukses'    => "Y",
                           'Pesan'     => "Berhasil"
                                );
     $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function ytpajak(){
        $ytpajak = $this->input->post("ytpajak");
        $temp_id = $this->input->post("temp_id");
        $tabel   = $this->master["tabeldet"];
        $tabelmaster = $this->master["tabel"];
        $su      = $this->db->query("select ifnull(sum(total),0) as total from $tabel where temp_id=$temp_id and isdeleted=0");
        $pajak = 0;
        $total = 0;
        $grandtotal = 0;

              if($su->num_rows()>0){
                  $suk   = $su->row_array();
                  $total = $suk["total"];
              }

              if($ytpajak=="Y"){
                  $pajak = (10/100) * $total;
              }

              $grandtotal        = $total+$pajak;
              $new["pajak"]      = $pajak;
              $new["total"]      = $total;
              $new["grandtotal"] = $grandtotal;
              $new["ytpajak"]    = $ytpajak;
              $terbilang = terbilang($grandtotal);
             
              ///batas

              $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
              $this->db->update("$tabelmaster",$new);

              $hasil    = array('Sukses'    => "Y",
                                'Pesan'     => "Berhasil",
                                "data"      => array( "transaksi"   => "storepesanbaru",
                                                        "total"       => convMoney($total),
                                                        "pajak"       => convMoney($pajak),
                                                        "grandtotal"  => convMoney($grandtotal),
                                                        "terbilang"   => $terbilang
                                            )
                                );
                                $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

   
    public function ajax_list()
    {
        $tabel = $this->tabel;
        $column_order = $this->column_order;
        $column_search = $this->column_search;
        $order = $this->order;
        $this->Model_budgeting->set_variable($tabel, $column_order, $column_search, $order);
        $list = $this->Model_budgeting->get_datatables();
       // echo $this->db->last_query();
        $data = array();
        $no = $_POST['start'];
        $master = $this->master;
        $edtbtntransaksi = $master['edtbtntransaksi'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";
        $printdis = $master["yPrint"] == "T" ? "disabled" : "";

        foreach ($list as $dt) {
            // "tampilkolom" => array("#", "Action", "Nobukti", "Tanggal","Nama Proyek", "Sub Total 1", "Total","Sub Total 2","Grandtotal","Realisasi","Progress", "Status"),
            $id = $dt->id;
            $temp_id = $dt->temp_id;
            $no++;
            $row = array();

            $idproyek = $dt->idproyek;
            $query = "select a.id,concat(a.prefix,' - ',a.cabang) as cabang,
                  a.cabang as proyek
                  from m_cabang a  where a.hps=0 and id=$idproyek";

         //   $dbkhayoakun = $this->load->database('default', TRUE); 
            $op          = $this->db->query($query)->row_array();

            $proyek      = $op["proyek"];
            
            $row[] = $no;
            $row[] = "<div class='btn-group' >
                        <button $edtdis data-temp_id='$temp_id' data-id='$id' data-toggle='tooltip' title='Edit'
                        class='btn btn-primary btn-xs $edtbtntransaksi'>
                        <i class='fa fa-edit fa-md'></i>
                        </button>

                        <button $printdis data-temp_id='$temp_id' data-id='$id' data-toggle='tooltip' title='Nota'
                        class='btn btn-info btn-xs cetaknota'>
                        <i class='fa fa-print fa-md'></i>
                        </button>

                        <button $hpsdis data-item='$dt->nobukti' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                        class='btn btn-danger btn-xs $hpsbtn'>
                        <i class='fa fa-trash fa-md'></i>
                        </button>
                    </div>";

            $row[] = $dt->nobukti;
            $row[] = tglX2Indonesia($dt->tanggal);
            $row[] = $proyek;
            $row[] = convMoneyCustom($dt->subtotal_1rapp,0);
            $row[] = convMoneyCustom($dt->subtotal_2rapp,0);
            $row[] = convMoneyCustom($dt->grandtotal_rapp,0);
            $row[] = "";
            $row[] = "";
            $row[] = $dt->status;

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_budgeting->count_all(),
            "recordsFiltered" => $this->Model_budgeting->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    function cetaksj(){
        $temp_id = $this->uri->segment(4);
        $master = $this->db->query("select a.*,concat(b.kode,' - ',b.nama) as pelanggan,
                                   d.bayar
                                   from t_budgeting a 
                                   left join m_pelanggan b 
                                   on a.idpelanggan = b.id
                                   left join divisi c 
                                   on a.iddivisi = c.id
                                   left join m_bayar d 
                                   on a.idbayar=d.id
                                   where a.temp_id=$temp_id")->row_array();

        $detail = $this->db->query("select a.*,b.satuan,c.kode as kode,c.nama as namabarang,concat(c.kode,' - ',c.nama) as barang from 
                                    t_budgetingdet a
                                    left join m_satuanbarang b on a.idsatuan = b.id
                                    left join m_barang c on a.idbarang=c.id
                                    where temp_id=$temp_id and a.isdeleted=0");
        $idt     = $this->db->query("select * from identitas where id=1");
        $data["record"] = $master;
        $data["detail"] = $detail->result_array();
        $data["idt"] = $idt->row_array();
        $iddivisi = $master["iddivisi"];//$this->session->userdata("idcabang");
        $data["terbilang"] = terbilang($master["grandtotal"]);
        $data["divisi"] = $this->db->query("select * from divisi where id='$iddivisi'")->row_array();
        return $this->load->view($this->folderview . '/cetaksj',$data);
    }

    function cetaknota(){
        $temp_id = $this->uri->segment(4);
       
        $data["temp_id"] = $temp_id;
        return $this->load->view($this->folderview . '/cetaknota',$data);
    }

    function kirimowner(){
        // $temp_id = $this->uri->segment(4);
        $temp_id = $this->input->post("temp_id");
        $this->db->query("update  budget_master set status='W' where temp_id=$temp_id");
       
        $data["temp_id"] = $temp_id;
        return $this->load->view($this->folderview . '/kirimowner',$data);
    }

    public function scan(){
        return $this->load->view($this->folderview . '/scan');
    }

    public function ajax_listDet()
    {
        $tabelDet         = $this->tabelDet;
        $column_orderDet  = $this->column_orderDet;
        $column_searchDet = $this->column_searchDet;
        $orderDet         = $this->orderDet;
        $temp_id          = $this->uri->segment(4);
        $posbeban         = $this->uri->segment(5);
        $this->Model_budgeting->set_variableDet($tabelDet, $column_orderDet, $column_searchDet, $orderDet,$temp_id,$posbeban);
        $list = $this->Model_budgeting->get_datatablesDet();
        $data = array();
        $no = $_POST['start'];
        $master = $this->master;
        $edtbtn = $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "Y";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "Y";

        foreach ($list as $dt) {
            $id = $dt->id;
            $no++;
            $row = array();
            $bisaedit = ($edtdis=="Y" && $dt->statusmaster=="O") ? "" : "disabled";

            $bisahapus = ($hpsdis=="Y" && $dt->statusmaster=="O") ? "" : "disabled";
            $uraian = $dt->uraian;
           
            // array("Action","Kode","Kategori","Uraian","Sat","Hrg Sat","Koef","Vol","Jumlah"), (1 dan 3)
           
            $row[] = "<div class='btn-group' >
                        <button $bisaedit data-id='$id' data-temp_id='$temp_id' data-posbeban='$posbeban' data-toggle='tooltip' title='Edit'
                        class='btn btn-primary btn-xs editdetail' >
                        <i class='fa fa-edit fa-md'></i>
                        </button>

                        <button $bisahapus data-temp_id='$temp_id' data-item='$uraian' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                        class='btn btn-danger btn-xs hapusdetail'>
                        <i class='fa fa-trash fa-md'></i>
                        </button>
                    </div>";
            $row[] = $dt->kode;
            $row[] = $dt->kategori;
            $row[] = $dt->uraian;
            $row[] = $dt->satuan;
            $row[] = convMoneyCustom($dt->hargasatuan,0);
            if($posbeban=="1" || $posbeban=="3"){
                $row[] = $dt->k_f;
            }
             
            $row[] = $dt->vol;
            $row[] = convMoneyCustom($dt->total,0);
           

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_budgeting->count_allDet(),
            "recordsFiltered" => $this->Model_budgeting->count_filteredDet(),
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

    public function addproyek()
    {
        $action = $this->input->post('action');
        $data['act'] = $action;
        $master = $this->master;
        $master["judul"] = "Proyek";
        $master["id_form"] = "saveproyek";
        $data['master'] = $master;
        $data['items'] = $this->ie_proyek;
        return $this->load->view($this->folderview . '/ieM7', $data);
    }

    public function saveproyek()
    {
        $master = $this->master;
        $items = $this->ie_proyek;
        $hasil = $this->Model_budgeting->saveproyek($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function iEAddDetailBudgetManual()
    {   
        $action          = $this->input->post('action');
        $data['act']     = $action;
        $data['master']  = $this->master;
        

        $master          = $this->master;
        $tabelDetSession = $master["tabeldet"];
        $this->session->set_userdata("$tabelDetSession","Ready");


        $data['items']   = $this->ie_detail;
        $data["temp_id"] = $this->input->post("temp_id");
        $data["posbeban"] = $this->input->post("posbeban");
        return $this->load->view($this->folderview . '/iEAddDetailBudgetManual', $data);
    }

    public function loadsatuan(){
        $idbarang = $this->input->post("idbarang");
        $temp_id  = $this->input->post("temp_id");
      
        $c2 = $this->db->query("select a.idpelanggan from t_budgeting a 
                                where a.temp_id=$temp_id")->row_array();

        $idpelanggan = $c2["idpelanggan"];

        $c3 = $this->db->query("select a.*,b.satuan from m_barang a
        left join m_satuanbarang b on a.idsatuan=b.id where a.id='$idbarang' and a.isdeleted=0")->row_array();

        $idsatuan    = $c3["idsatuan"];
        $satuan      = $c3["satuan"];

        $c = $this->db->query("select a.idjenis from m_pelanggan a 
                                where a.id='$idpelanggan' ")->row_array();
        $idjenis = $c["idjenis"];

        $h = $this->db->query("SELECT * FROM hargajualbarang WHERE idtypeharga='$idjenis' and idbarang='$idbarang'")->row_array();
        $harga = $h["harga"];

        $dataharga = [];
        $dataharga = array(
            array( "id"=>$idsatuan,
                   "satuan" => $satuan,
                   "rasio"  => "1",
                   "harga" => $harga)
        );

        $dx = $this->db->query("select a.*,b.satuan from satuanjual a 
                               left join m_satuanbarang b 
                               on a.idsatuanconvert=b.id 
                               where a.idbarang='$idbarang' and b.isdeleted=0")->result_array();
        foreach($dx as $d){
            $satuan = $d["satuan"];
            $idsatuan = $d["idsatuanconvert"];
            $rasio    = $d["rasio"];
            $hargasatuan = $harga*$rasio;
            
            //new ! 28 Januari 2020
            $hargasatuan = $d["hargajual"];

            $new = [];
            $new["id"] = $idsatuan;
            $new["satuan"] = $satuan;
            $new["harga"] = $hargasatuan;
            $new["rasio"] = convMoneyCustom($rasio,2);

            array_push($dataharga,$new);
        }

        $allfilter = "";
        $i = 0;
        foreach($dataharga as $n){
            ++$i;
            $selected = "";
            if($i==1){
                $selected = "selected";
            }
            $harganya = number_format($n["harga"],0,",","."); 
            $allfilter .="<option value='".$n["id"]."' $selected>".$n["satuan"]." (1:".$n["rasio"].") - Rp. ".$harganya."</option>";
        }

        echo $allfilter;
    }

    public function savehargabeli()
    {

        $hasil = $this->Model_budgeting->savehargabeli();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function aksesmenu()
    {
        return $this->load->view($this->folderview . '/aksesmenu');
    }

    public function setpelanggan()
    {
        $id = $this->input->post("id");
        $data["id"] = $this->input->post("id");
        $data["rec"] = $this->db->query("select * from m_budgeting where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/setpelanggan', $data);
    }

    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_proyek;
        $hasil = $this->Model_budgeting->saveM7($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_budgeting->saveAkses();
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
        $hasil = $this->Model_budgeting->hpsM7($tabelmaster, $syarathapus, $id);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function hapusdetail()
    {

        $master = $this->master;
        $tabeldetail = $this->tabelDet;
        $tabelmaster = $this->tabel;
        $controller = $master["controller"];
        $syarathapus = $master['syarathapusDet'];
        $id = $this->input->post("id");
        $temp_id = $this->input->post("temp_id");
        $hasil= $this->Model_budgeting->hapusdetail($tabeldetail,$tabelmaster, $syarathapus, $id, $temp_id,$controller);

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
            $Pesan = "Pesan Berhasil";

            $no = -1;
            foreach (file("$filetujuan") as $line) {
                $no++;
                if ($no > 0) {
                    $budgeting = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($budgeting);
                    if ($banyak == 7) {

                        $type = str_replace("\"", "", $budgeting[2]);
                        $merk = str_replace("\"", "", $budgeting[3]);
                        $satuan = str_replace("\"", "", $budgeting[4]);
                        $kategori = str_replace("\"", "", $budgeting[5]);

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
                    $budgeting = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($budgeting);
                    if ($banyak == 7) {
                        // 0           1,       2        3        4       5          6
                        //"PART_NO","NM_BRG","TY_BRG","MR_BRG","SATUAN","KT_BRG","JML_STOK"
                        $kode = str_replace("\"", "", $budgeting[0]);
                        $nama = str_replace("\"", "", $budgeting[1]);
                        $new["kode"] = $kode;
                        $new["nama"] = $nama;
                        $new["useri"] = $this->session->userdata("username");
                        $new["created"] = date("Y-m-d H:i:s");
                        $new["ytupload"] = "Y";
                        $new["isdeleted"] = 0;

                        $type = str_replace("\"", "", $budgeting[2]);
                        $merk = str_replace("\"", "", $budgeting[3]);
                        $satuan = str_replace("\"", "", $budgeting[4]);
                        $kategori = str_replace("\"", "", $budgeting[5]);

                        $idtype = cekInputType($type);
                        $idmerk = cekInputMerk($merk);
                        $idsatuan = cekInputSatuan($satuan);
                        $idkategori = cekInputKategori($kategori);

                        $new["idtype"] = $idtype;
                        $new["idmerk"] = $idmerk;
                        $new["idsatuan"] = $idsatuan;
                        $new["idkategori"] = $idkategori;

                        if ($type == "") {
                            $errorline = $no + 1;
                            $Pesan .= "Type Kosong->Line Number $errorline
                                    ";
                            $Sukses = "T";
                        } elseif ($merk == "") {
                            $errorline = $no + 1;
                            $Pesan .= "Merk Kosong ->Line Number $errorline
                                    ";
                            $Sukses = "T";
                        } elseif ($satuan == "") {
                            $errorline = $no + 1;
                            $Pesan .= "Satuan Kosong ->Line Number $errorline
                                    ";
                            $Sukses = "T";
                        } elseif ($kategori == "") {
                            $errorline = $no + 1;
                            $Pesan .= "Kategori Kosong ->Line Number $errorline
                                   ";
                            $Sukses = "T";
                        } elseif ($kode == "") {
                            $errorline = $no + 1;
                            $Pesan .= "Kode Kosong ->Line Number $errorline
                                   ";
                            $Sukses = "T";
                        } elseif ($nama == "") {
                            $errorline = $no + 1;
                            $Pesan .= "Nama Kosong ->Line Number $errorline
                                   ";
                            $Sukses = "T";
                        } elseif ($kode != "") {
                            $verifikasi = checkStokExist($kode);
                            if ($verifikasi) {
                                $this->db->set('id', 'UUID()', false);
                                $this->db->insert("m_budgeting", $new);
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

    public function uploadBudgeting()
    {
        $fileName = $_FILES["file"]["name"];
        $extension = pathinfo($fileName, PATHINFO_EXTENSION);
        $fileTemp = $_FILES["file"]["tmp_name"];
        $fileType = $_FILES["file"]["type"];
        $fileSize = $_FILES["file"]["size"];

        $file = date("YmdHis");
        $nmfile = $file . '.' . $extension;
        $filetujuan = "upload/" . $nmfile;

        if (move_uploaded_file($fileTemp, $filetujuan)) {
            $Sukses = "Y";
            $Pesan = "Pesan Berhasil";

            $this->db->trans_start();
          //  $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($filetujuan);

            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
            $reader->setLoadAllSheets();
            $spreadsheet = $reader->load($filetujuan);

            //$spreadsheet->getSheet(1);
            //$spreadsheet->getSheetByName('Worksheet 1');
            //$sheetData = $spreadsheet->getActiveSheet()->toArray();
            $sheetBahan     = $spreadsheet->getSheet(0)->toArray();
           
            $sheetUpah      = $spreadsheet->getSheet(1)->toArray();
            $sheetSubkont   = $spreadsheet->getSheet(2)->toArray();
            $sheetAlat      = $spreadsheet->getSheet(3)->toArray();
            $sheetPnp       = $spreadsheet->getSheet(4)->toArray();
            $sheetAu        = $spreadsheet->getSheet(5)->toArray();
            $sheetPemasaran = $spreadsheet->getSheet(6)->toArray();
            $sheetBank       = $spreadsheet->getSheet(7)->toArray();
            $sheetPengaturan = $spreadsheet->getSheet(8)->toArray();

            $temp_id = $this->uri->segment(4);
          //  echo "ini temp_id $temp_id";
            $decimal = $sheetPengaturan[0][1];

            $upload1 = uploadPosBeban($sheetBahan,"1",$temp_id,$decimal,TRUE);
            if($upload1["Sukses"]=="T"){
                $Pesan  = $upload1["Pesan"];
                $Sukses = $upload1["Sukses"];
            }

            if($Sukses=="Y"){
                $upload2 = uploadPosBeban($sheetUpah,"2",$temp_id,$decimal,FALSE);
                if($upload2["Sukses"]=="T"){
                    $Pesan = $upload2["Pesan"];
                    $Sukses = $upload2["Sukses"];
                }
            }

            if($Sukses=="Y"){
                $upload3 = uploadPosBeban($sheetSubkont,"3",$temp_id,$decimal,TRUE);
                if($upload3["Sukses"]=="T"){
                    $Pesan = $upload3["Pesan"];
                    $Sukses = $upload3["Sukses"];
                }
            }

            if($Sukses=="Y"){
                $upload4 = uploadPosBeban($sheetAlat,"4",$temp_id,$decimal,FALSE);
                if($upload4["Sukses"]=="T"){
                    $Pesan = $upload4["Pesan"];
                    $Sukses = $upload4["Sukses"];
                }
            }

            if($Sukses=="Y"){
                $upload5 = uploadPosBeban($sheetPnp,"5",$temp_id,$decimal,FALSE);
                if($upload5["Sukses"]=="T"){
                    $Pesan = $upload5["Pesan"];
                    $Sukses = $upload5["Sukses"];
                }
            }

            if($Sukses=="Y"){
                $upload6 = uploadPosBeban($sheetAu,"6",$temp_id,$decimal,FALSE);
                if($upload6["Sukses"]=="T"){
                    $Pesan = $upload6["Pesan"];
                    $Sukses = $upload6["Sukses"];
                }
            }

            if($Sukses=="Y"){
                $upload7 = uploadPosBeban($sheetPemasaran,"7",$temp_id,$decimal,FALSE);
                if($upload7["Sukses"]=="T"){
                    $Pesan = $upload7["Pesan"];
                    $Sukses = $upload7["Sukses"];
                }
            }

            if($Sukses=="Y"){
                $upload8 = uploadPosBeban($sheetBank,"8",$temp_id,$decimal,FALSE);
                if($upload8["Sukses"]=="T"){
                    $Pesan = $upload8["Pesan"];
                    $Sukses = $upload8["Sukses"];
                }
            }



            //Cara Baca Sheet berdasarkan Array !! Jos
            /*  A     B     C     D     E     F     G    H
            1  0,0   0,1   0,2   0,3   0,4   0,5   0,6 
            2  1,0   1,1   1,2   1,3   1,4   1,5   1,6
            3  2,0   2,1   2,2   2,3   2,4   2,5   2,6
            4  3,0   3,1   3,2   3,3   3,4   3,5   3,6
            5  4,0   4,1   4,2   4,3   4,4   4,5   4,6
*/
            /*
            //saat upload , masuk ke 
            //budget_postdetail --> Ini adalah dasar HUKUM Gess
            id,temp_id,posbeban,idproyek,kode(generate),nourut,uraian,kategori,satuan,hargasatuan,k_f,vol,jumlah,created,uploaded,approved,user,status,isdeleted -> jika status masih O -> replace data

            //budget_postdetailhistory (berfungsi untuk menyimpan log history) mencatat perubahan atau revisi
            id,postdetail_id,temp_id,idproyek,posbeban,kode,nourut,uraian,kategori,satuan,hargasatuan,k_f,vol,jumlah,updated(datetime),user

            //detail_stok (untuk pos stok)
            id,postdetail_id,temp_id,idproyek,posbeban,kode,nourut,vol,satuan,hargasatuan,k_f,vol,jumlah,updated,status(B=Budgeting,R=Realisasi,P=Pakai)

            */

            //baca sheet :
            //1 = bahan
            //2 = upah
            //3 = subkont
            //4 = alat
            //5 = pnp
            //6 = admumu
            //7 = pemasaran
            //8 = bank
            //9 = pengaturan
               
            $this->db->trans_complete();
            
            $hasil = array('Sukses' => $Sukses, "Pesan" => $Pesan);
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($hasil));
        }
    }
}
