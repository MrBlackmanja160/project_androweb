<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lappiutangumumhasilpanen extends CI_Controller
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

        $idlevel = $this->session->userdata("idlevel");
        $query2 = "select a.add,a.edit,a.delete,a.print from detailakses a 
                   where a.idmenu='$idmenu' and a.idlevel='$idlevel'";
        $akses  = $this->db->query($query2)->row_array();

        //  echo $this->db->last_query();

        //set manualy
        $this->scope = "hq";
        $this->lastversion = getLastVersion(); 
        $this->isglobal = "T";
        ($this->isglobal == "Y") ? $this->load->model('global/Model_lappiutangumumhasilpanen') : $this->load->model($this->scope . '/Model_lappiutangumumhasilpanen');
        $this->folderview = ($this->isglobal == "Y") ? "global/lappiutangumumhasilpanen" : $this->scope . "/lappiutangumumhasilpanen";
        $this->things = "Lappiutangumumhasilpanen";
        $this->master = array(
"company_id" => COMPANY_ID,
            "iduser" => $this->session->userdata("iduser"),
            "scope" => $this->scope,
            "leveluser" => $this->session->userdata("level"),
            "idmenu" => $idmenu,
            "menuparent" => $p["menuparent"],
            "menu" => $p["menu"],
            "yAdd" => isset($akses["add"]) ? $akses["add"] : "T",
            "yEdit" => isset($akses["edit"]) ? $akses["edit"] : "T",
            "yDelete" => isset($akses["delete"]) ? $akses["delete"] : "T",
            "yPrint" => isset($akses["print"]) ? $akses["print"] : "T",
            "form_master" => "formM7", // form input edit
            "form_detail" => "formM7det",
            "tabel" => "t_jualkonsumen",
            "tabeldet" => "t_jualkonsumendet",
            "save_master" => "savemaster",
            "save_detail" => "savedetail",
            "idTabel" => "data-table", // id tabel,
            "idTabelDet" => "data-tabledet", // id tabel,
            "id_name" => "idM7", // id data per row
            "tampilkolom" => array("#", "Nobukti", "Tanggal","Pelanggan", "Keterangan", "Total","PPN","Grandtotal","DP","Sdh Bayar","BlmBayar", "Jatuh Tempo","Sisa Hari"),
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
        $this->tabel = "t_jualkonsumen a";
        $this->tabelDet = "t_jualkonsumendet a";

        $this->column_order = array(null, null, "a.nobukti","a.ket");
        $this->column_search = array("a.nobukti","a.ket");
        $this->order = array("a.created" => "asc");

        $this->column_orderDet = array(null, null, "a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompoklappiutangumumhasilpanen");
        $this->column_searchDet = array("a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompoklappiutangumumhasilpanen");
        $this->orderDet = array("a.created" => "asc");

//untuk select kolom nm = harus sama dengan nama kolom di base_tabel
        //"tampilkolom" => array("#","Action" ,"Kode","Nama","Merk","Kelompok","Jenis","PPN"),
        $this->ie_items = array(
            array("nm" => "kode", "label" => "Kode", "maxlength" => 50,
                "jns" => "text", "readonly" => false,
                "unik" => "Y", "required" => "Y"),
            array("nm" => "nama", "label" => "Nama", "maxlength" => 50,
                "jns" => "text", "readonly" => false,
                "unik" => "Y", "required" => "Y"),

            array("nm" => "idtype", "label" => "Type", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,type from m_typelappiutangumumhasilpanen where isdeleted=0",
                "base_kolom" => "type", "base_tabel" => "m_merklappiutangumumhasilpanen",
                "unik" => "T", "required" => "Y"),

            array("nm" => "idmerk", "label" => "Merk", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,merk from m_merklappiutangumumhasilpanen where isdeleted=0",
                "base_kolom" => "merk", "base_tabel" => "m_merklappiutangumumhasilpanen",
                "unik" => "T", "required" => "Y"),

            array("nm" => "idsatuan", "label" => "Satuan", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,satuan from m_satuanlappiutangumumhasilpanen where isdeleted=0",
                "base_kolom" => "satuan", "base_tabel" => "m_merklappiutangumumhasilpanen",
                "unik" => "T", "required" => "Y"),

            array("nm" => "idkategori", "label" => "Kategori", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,kategori from m_kategorilappiutangumumhasilpanen where isdeleted=0",
                "base_kolom" => "kategori", "base_tabel" => "m_merklappiutangumumhasilpanen",
                "unik" => "T", "required" => "Y"),
            array("nm" => "idkelompok", "label" => "Kelompok", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,kelompoklappiutangumumhasilpanen from m_kelompoklappiutangumumhasilpanen where isdeleted=0",
                "base_kolom" => "kelompoklappiutangumumhasilpanen", "base_tabel" => "m_merklappiutangumumhasilpanen",
                "unik" => "T", "required" => "Y"),

            array("nm" => "idpelanggan", "label" => "Pelanggan", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,nama from m_pelanggan where isdeleted=0",
                "base_kolom" => "nama", "base_tabel" => "m_merklappiutangumumhasilpanen",
                "unik" => "T", "required" => "Y"),
            array("nm" => "ppn", "label" => "PPN", "maxlength" => 50,
                "jns" => "checkbox", "readonly" => false,
                "unik" => "T", "required" => "Y"),

        );


        $this->ie_master = array(
            array("nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
                "jns" => "text", "readonly" => true,
                "base_kolom" => "type", "base_tabel" => "type_mitra",
                "unik" => "T", "required" => "Y"),
            array("nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
                "jns" => "tglbukti", "readonly" => true,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
            array("nm" => "ket", "label" => "Uraian", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "T"),
             array("nm" => "idpelanggan", "label" => "Pelanggan", "maxlength" => 100,
                "jns" => "combocustomquery", "readonly" => false,
                "customquery" => "select id,concat(kode,' - ',namalengkap) as nama from m_pelanggan where isdeleted=0",
                "base_kolom" => "nama", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),    
             array("nm" => "idbayar", "label" => "Bayar", "maxlength" => 100,
                "jns" => "combocustomquery", "readonly" => false,
                "customquery" => "select id,bayar from m_bayar where isdeleted=0 order by num asc",
                "base_kolom" => "bayar", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),        
            array("nm" => "ytpajak", "label" => "PPN", "maxlength" => 100,
                "jns" => "checkbox", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),    

            array("nm" => "status", "label" => "Status", "maxlength" => 100,
                "jns" => "plaintext", "readonly" => true,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),

        );
        $this->ie_detail = array(
                array("nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
                    "jns" => "combocustomquery", "readonly" => false,
                    "customquery" =>   "",
                    "base_kolom" => "nama", "base_tabel" => "m_yt",
                    "unik" => "Y", "required" => "Y"),
                array("nm" => "qty", "label" => "Qty", "maxlength" => 3,
                    "jns" => "angka", "readonly" => false,
                    "customquery" => "select id,concat(kode,' - ',nama) as pelanggan from m_mitrausaha where hps=0 and idtype=1",
                    "base_kolom" => "pelanggan", "base_tabel" => "m_mitrausaha",
                    "unik" => "T", "required" => "Y"),
                array("nm" => "idsatuan", "label" => "Satuan", "maxlength" => 100,
                    "jns" => "selcustomquery", "readonly" => false,
                    "customquery" =>   "select * from m_satuanbarang where id='xyz'",
                    "base_kolom" => "satuan", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "Y"),    
              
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
            array("menuaktif" => $master["menuparent"], //khusus home tampilkan
                "submenuaktif" => $master["menu"], //khusus home tampilkan
                "judul" => $judul . ' | ' . $kopjudul)
        );

        $data['master'] = $this->master;
        $data["idt"] = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();
        $iduser = $this->session->userdata("iduser");
        $user = $this->db->query("select * from m_user where id='$iduser'")->row_array();
        $data["user"] = $user;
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
                                    "assets/css/sevensmarts.css?version=".$this->lastversion,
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
            "assets/js/app/tabel/tabel".$this->master["controller"].".js?version=".$this->lastversion,
           "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=".$this->lastversion,
            "assets/js/app/firebase.js?version=".$this->lastversion,
        );
        $judul = "Laporan Piutang per Tanggal ".date("d m Y");
        $data["customscript"] = "Tabel.init('" . base_url() . "');
                                  Sevensmarts.init('" . base_url() . "');
                                  
                                  Highlight.init();
                                  document.title = '$judul'; 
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

    public function savemaster()
    {
        $master        = $this->master;
        $items         = $this->ie_master;
        $mode          = $this->uri->segment(4);
        $hasil         = $this->Model_lappiutangumumhasilpanen->savemaster($master, $items,$mode);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }

  

    public function savedetail()
    {
        $master        = $this->master;
        $items         = $this->ie_detail;
        $hasil         = $this->Model_lappiutangumumhasilpanen->savedetail($master, $items);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }

    public function explore()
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

        $temp_id = $this->uri->segment(4);
        $data["temp_id"] = $temp_id;
        $tabel = $master["tabel"];
        $tabeldetail = $master["tabeldet"];

        
        $cek = $this->db->query("select *,date_format(tglinvoice,'%d/%/m%/Y') as tanggal from $tabel where temp_id=$temp_id");
       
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

        $data['master'] = $master;
        $data["idt"] = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();
        $iduser = $this->session->userdata("iduser");
        $user = $this->db->query("select * from m_user where id='$iduser'")->row_array();
        $data["user"] = $user;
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
            "assets/plugins/select2/dist/css/select2.min.css",
            "assets/css/sevensmarts.css?version=".$this->lastversion,
             "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.css",
            "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
            "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.css",
            "assets/plugins/bootstrap-combobox/css/bootstrap-combobox.css"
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
            "assets/plugins/DataTables/extensions/KeyTable/js/dataTables.keyTable.min.js",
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

            "assets/plugins/select2/dist/js/select2.min.js",
            "assets/js/app/tabel/tabel".$this->master["controller"]."Det.js?version=".$this->lastversion,
           "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=".$this->lastversion,
            "assets/js/app/firebase.js?version=".$this->lastversion,
        );
        $data["customscript"] = "Tabel.init('" . base_url() . "','" . $temp_id . "');
                                  Sevensmarts.init('" . base_url() . "');
                                  
                                  Highlight.init();
$('.formatmoney').divide({
        delimiter:'.',
        divideThousand:true,
        delimiterRegExp: /[\.\,\s]/g
      });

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
            $this->load->view('global/modalscope');
            $this->load->view("global/modalwidth");
        } else {
            $this->load->view("global/forbidden");
        }
        $this->load->view("global/footer");
    }

    public function cektempid()
    {
        $tempid = cek_id();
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
        $bulan = $this->uri->segment(4);
        $this->Model_lappiutangumumhasilpanen->set_variable($tabel, $column_order, $column_search, $order,$bulan);
        $list = $this->Model_lappiutangumumhasilpanen->get_datatables();
        // echo $this->db->last_query();
        $data = array();
        $no = $_POST['start'];
        $master = $this->master;
        $edtbtntransaksi = $master['edtbtntransaksi'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";
        $printdis = $master["yPrint"] == "T" ? "disabled" : "";

        $iddivisi = $this->session->userdata("iddivisi");

        foreach ($list as $dt) {
            //"tampilkolom" => array("#", "Action", "Nobukti", "Tanggal", "Keterangan", "Total","PPN","Grandtotal", "Status"),
            //"tampilkolom" => array("#", "Action", "Nobukti", "Tanggal","Pelanggan", "Keterangan", "Total","PPN","Grandtotal","Bayar","Sdh Bayar","Blm Bayar", "Status"),
            $id = $dt->id;
            $temp_id = $dt->temp_id;
            
            //disini lakukan perulangan 
            $idpelanggan = $dt->idpelangganjual;
            $detail = $this->db->query("SELECT a.*,ifnull(a.pajak,0) as pajak, d.bayar, (e.top - (DATEDIFF(curdate(), a.jatuhtempo)) ) as sisa FROM t_jualkonsumen a 
                       LEFT JOIN m_bayar d ON a.idbayar=d.id 
                       LEFT JOIN m_pelanggan e ON e.id=a.idpelangganjual
                       WHERE a.isdeleted = 0 
                       AND a.iddivisi = '$iddivisi' 
                       AND a.idpelangganjual = '$idpelanggan' 
                       AND a.status = 'I' 
                       ORDER BY a.created ASC ")->result();
            $jmsdhbayar = 0;
            $jmblmbayar = 0;
            $jmgrandtotal = 0;
            $jmtotal = 0;
            $jmpajak = 0;

            foreach($detail as $dl){
                $no++;
                $row = array();
                $ppn = $dl->ytpajak;
                if ($ppn == "Y") {
                    $pajak = convMoney($dl->pajak);//"<i class='fa fa-check' style='color:green'></i>";
                } else {
                    $pajak = convMoney("0"); //"<i class='fa fa-times' style='color:red'></i>";
                }
                // "tampilkolom" => array("#","Action" ,"Kode","Nama","Type","Merk","Satuan","Kategori","Kelompok","Pelanggan","Harga Beli","PPN"),
                $row[] = $no;
                
                $row[] = $dl->nobukti;
                $row[] = tglX2Indonesia($dl->tglinvoice);
                $idpelanggan = $dl->idpelangganjual;
                $k       = $this->db->query("select * from m_pelanggan where id='$idpelanggan'")->row_array();
                $pelanggan = $k["kode"]." - ".$k["namalengkap"];

                $sisa = $dl->sisa;

                if($sisa<0){
                    $btnstatus = "<button class='btn btn-danger btn-xs'>$sisa</button>";
                }else{
                    $btnstatus = "<button class='btn btn-success btn-xs'>$sisa</button>";

                }
                
                $row[] = $pelanggan;
                $row[] = $dl->ket;
                $row[] = convMoneyCustom($dl->total,2);
                $row[] = convMoneyCustom($dl->pajak,2);
                $row[] = convMoneyCustom($dl->grandtotal,2);
                // $row[] = $dl->bayar;
                $row[] = convMoneyCustom($dl->inputbayar,2);
                $row[] = convMoneyCustom($dl->sdhbayar,2);
                $row[] = convMoneyCustom($dl->blmbayar,2);
                $row[] = tglX2Indonesia($dl->jatuhtempo);

                $row[] = $btnstatus;

                /*
                   $jmsdhbayar = 0;
            $jmblmbayar = 0;
            $jmgrandtotal = 0;
            $jmtotal = 0;
            $jmpajak = 0;


                */

                $jmsdhbayar += $dl->sdhbayar;
                $jmblmbayar += $dl->blmbayar;
                $jmgrandtotal += $dl->grandtotal;
                $jmtotal    += $dl->total;
                $jmpajak      += $dl->pajak;

                $data[] = $row;
            }

               $row   = [];
               $row[] = "";
                
                $row[] = "";
                $row[] = "";
                
                $row[] = "";
                $row[] = "";
                $row[] = "<b>".convMoneyCustom($jmtotal,2)."</b>";
                $row[] = "<b>".convMoneyCustom($jmpajak,2)."</b>";
                $row[] = "<b>".convMoneyCustom($jmgrandtotal,2)."</b>";
                // $row[] = "";
                $row[] = "";
                $row[] = "<b>".convMoneyCustom($jmsdhbayar,2)."</b>";
                $row[] = "<b>".convMoneyCustom($jmblmbayar,2)."</b>";
                $row[] = "";
                $row[] = "";

                

                $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_lappiutangumumhasilpanen->count_all(),
            "recordsFiltered" => $this->Model_lappiutangumumhasilpanen->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    function cetaksj(){
        $temp_id = $this->uri->segment(4);
        $master = $this->db->query("select a.*,concat(b.kode,' - ',b.nama) as pelanggan,
                                   d.bayar
                                   from t_lappiutangumumhasilpanen a 
                                   left join m_pelanggan b 
                                   on a.idpelanggan = b.id
                                   left join divisi c 
                                   on a.iddivisi = c.id
                                   left join m_bayar d 
                                   on a.idbayar=d.id
                                   where a.temp_id=$temp_id")->row_array();

        $detail = $this->db->query("select a.*,b.satuan,c.kode as kode,c.nama as namabarang,concat(c.kode,' - ',c.nama) as barang from 
                                    t_lappiutangumumhasilpanendet a
                                    left join m_satuanbarang b on a.idsatuan = b.id
                                    left join m_barang c on a.idbarang=c.id
                                    where temp_id=$temp_id and a.isdeleted=0");
        $idt     = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'");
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
        $master = $this->db->query("select a.*,concat(b.kode,' - ',b.nama) as pelanggan,
                                   d.bayar
                                   from t_lappiutangumumhasilpanen a 
                                   left join m_pelanggan b 
                                   on a.idpelanggan = b.id
                                   left join divisi c 
                                   on a.iddivisi = c.id
                                   left join m_bayar d 
                                   on a.idbayar=d.id
                                   where a.temp_id=$temp_id")->row_array();

        $detail = $this->db->query("select a.*,b.satuan,c.kode as kode,c.nama as namabarang,concat(c.kode,' - ',c.nama) as barang from 
                                    t_lappiutangumumhasilpanendet a
                                    left join m_satuanbarang b on a.idsatuan = b.id
                                    left join m_barang c on a.idbarang=c.id
                                    where temp_id=$temp_id and a.isdeleted=0");
        $idt     = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'");
        $data["record"] = $master;
        $data["detail"] = $detail->result_array();
        $data["idt"] = $idt->row_array();
        $iddivisi = $master["iddivisi"];//$this->session->userdata("idcabang");
        $data["terbilang"] = terbilang($master["grandtotal"]);
        $data["divisi"] = $this->db->query("select * from divisi where id='$iddivisi'")->row_array();
        return $this->load->view($this->folderview . '/cetaknota',$data);
    }

    public function scan(){
        return $this->load->view($this->folderview . '/scan');
    }

    public function ajax_listDet()
    {
        $tabelDet = $this->tabelDet;
        $column_orderDet = $this->column_orderDet;
        $column_searchDet = $this->column_searchDet;
        $orderDet = $this->orderDet;
        $temp_id = $this->uri->segment(4);
        $this->Model_lappiutangumumhasilpanen->set_variableDet($tabelDet, $column_orderDet, $column_searchDet, $orderDet,$temp_id);
        $list = $this->Model_lappiutangumumhasilpanen->get_datatablesDet();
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
            $nama = $dt->namabarang;

            $bisaedit = ($edtdis=="Y" && $dt->status=="O") ? "" : "disabled";

            $bisahapus = ($hpsdis=="Y" && $dt->status=="O") ? "" : "disabled";
           
            //  "tampilkolomdet" => array("#", "Action", "Barang", "@Harga", "Qty","Total"),
            $row[] = $no;
            $row[] = "<div class='btn-group' >
                        <button $bisaedit data-id='$id' data-toggle='tooltip' title='Edit'
                        class='btn btn-primary btn-xs editdetail' >
                        <i class='fa fa-edit fa-md'></i>
                        </button>

                        <button $bisahapus data-temp_id='$temp_id' data-item='$nama' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                        class='btn btn-danger btn-xs hapusdetail'>
                        <i class='fa fa-trash fa-md'></i>
                        </button>
                    </div>";

            $row[] = $dt->namabarang;
            $row[] = $dt->satuan;
            $row[] = convMoney($dt->harga);
            $row[] = $dt->qty;
            $row[] = convMoney($dt->total);

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_lappiutangumumhasilpanen->count_allDet(),
            "recordsFiltered" => $this->Model_lappiutangumumhasilpanen->count_filteredDet(),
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

    public function iEAddDetail()
    {
        $action          = $this->input->post('action');
        $data['act']     = $action;
        $data['master']  = $this->master;
        $temp_id         = $this->input->post("temp_id");
        $tabel           = $this->tabel;

        $c2 = $this->db->query("select idpelanggan from $tabel where temp_id=$temp_id")->row_array();
        $idpelanggan = $c2["idpelanggan"];
        $c = $this->db->query("select a.idjenis from m_pelanggan a 
                                      where a.id='$idpelanggan' ")->row_array();
        $idjenis = $c["idjenis"];


        $query =   "SELECT a.id,
                    concat(a.kode,' # ',a.nama,' # Rp.',REPLACE(CONVERT(FORMAT(ifnull(e.harga,0), 0) using utf8 ),',','.'), ' per ',b.satuan) as 
                    nama FROM m_barang a 
                    left join m_satuanbarang b 
                    on a.idsatuan=b.id
                    LEFT JOIN 
                    (
                    SELECT * FROM hargajualbarang WHERE idtypeharga='$idjenis'
                    )
                    as e on e.idbarang=a.id where e.harga>0";
                    
     /*   if($idpelanggan=="EXTERNAL"){
                    
        
    }else{
            
        }*/

      //  echo $query;

        $ie_detail = array(
            array("nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
                "jns" => "combocustomquery", "readonly" => false,
                "customquery" =>   $query,
                "base_kolom" => "nama", "base_tabel" => "m_yt",
                "unik" => "Y", "required" => "Y"),
            array("nm" => "qty", "label" => "Qty", "maxlength" => 3,
                "jns" => "angka", "readonly" => false,
                "customquery" => "select id,concat(kode,' - ',nama) as pelanggan from m_mitrausaha where hps=0 and idtype=1",
                "base_kolom" => "pelanggan", "base_tabel" => "m_mitrausaha",
                "unik" => "T", "required" => "Y"),
            array("nm" => "idsatuan", "label" => "Satuan", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" =>   "select * from m_satuanbarang where isdeleted=0",
                "base_kolom" => "satuan", "base_tabel" => "m_yt",
                "unik" => "Y", "required" => "Y"),    
            // array("nm" => "harga", "label" => "Harga", "maxlength" => 20,
            //     "jns" => "angka", "readonly" => false,
            //     "customquery" => "select id,concat(kode,' - ',nama) as pelanggan from m_mitrausaha where hps=0 and idtype=1",
            //     "base_kolom" => "pelanggan", "base_tabel" => "m_mitrausaha",
            //     "unik" => "T", "required" => "Y"),    
            

        );


        $data['items']   = $ie_detail;
        $data["temp_id"] = $this->input->post("temp_id");
        return $this->load->view($this->folderview . '/iEAddDetail', $data);
    }

    public function loadsatuan(){
        $idbarang = $this->input->post("idbarang");
        $temp_id  = $this->input->post("temp_id");
      
        $c2 = $this->db->query("select a.idpelanggan from t_lappiutangumumhasilpanen a 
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

        $hasil = $this->Model_lappiutangumumhasilpanen->savehargabeli();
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
        $data["rec"] = $this->db->query("select * from m_lappiutangumumhasilpanen where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/setpelanggan', $data);
    }

    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_lappiutangumumhasilpanen->saveM7($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_lappiutangumumhasilpanen->saveAkses();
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
        $hasil = $this->Model_lappiutangumumhasilpanen->hpsM7($tabelmaster, $syarathapus, $id);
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
        $hasil= $this->Model_lappiutangumumhasilpanen->hapusdetail($tabeldetail,$tabelmaster, $syarathapus, $id, $temp_id,$controller);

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
                    $lappiutangumumhasilpanen = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($lappiutangumumhasilpanen);
                    if ($banyak == 7) {

                        $type = str_replace("\"", "", $lappiutangumumhasilpanen[2]);
                        $merk = str_replace("\"", "", $lappiutangumumhasilpanen[3]);
                        $satuan = str_replace("\"", "", $lappiutangumumhasilpanen[4]);
                        $kategori = str_replace("\"", "", $lappiutangumumhasilpanen[5]);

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
                    $lappiutangumumhasilpanen = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($lappiutangumumhasilpanen);
                    if ($banyak == 7) {
                        // 0           1,       2        3        4       5          6
                        //"PART_NO","NM_BRG","TY_BRG","MR_BRG","SATUAN","KT_BRG","JML_STOK"
                        $kode = str_replace("\"", "", $lappiutangumumhasilpanen[0]);
                        $nama = str_replace("\"", "", $lappiutangumumhasilpanen[1]);
                        $new["kode"] = $kode;
                        $new["nama"] = $nama;
                        $new["useri"] = $this->session->userdata("username");
                        $new["created"] = date("Y-m-d H:i:s");
                        $new["ytupload"] = "Y";
                        $new["isdeleted"] = 0;

                        $type = str_replace("\"", "", $lappiutangumumhasilpanen[2]);
                        $merk = str_replace("\"", "", $lappiutangumumhasilpanen[3]);
                        $satuan = str_replace("\"", "", $lappiutangumumhasilpanen[4]);
                        $kategori = str_replace("\"", "", $lappiutangumumhasilpanen[5]);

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
                                $this->db->insert("m_lappiutangumumhasilpanen", $new);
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

    public function printData()
    {
        //jika digunakan terus menerus lebih baik load ini ditaruh di auto load
        $this->load->library("Excel/PHPExcel");
        //membuat objek PHPExcel
        //  $objPHPExcel = new PHPExcel();
        $fileType = 'Excel2007';
        $fileName = 'excel/Lappiutangumumhasilpanen.xlsx';

        // Read the file
        $objReader = PHPExcel_IOFactory::createReader($fileType);
        $objPHPExcel = $objReader->load($fileName);

        $jamcetak = date('d-m-Y H:i:s');
        $user = $this->session->userdata("username");
        $ketcetak = $jamcetak . ' - ' . $user;

        $iddivisi = $this->session->userdata("iddivisi");
        
        $bulan = $this->uri->segment(4);
        if($bulan==""){
            $bl = date("m");
            $th = date("Y");
        }else{
            $conv = explode("-",$bulan);
            $th   = $conv[0];
            $bl   = $conv[1];
        }

        $periode = blnIndo(intval($bl),"1")." ".$th;//tglXIndonesia(date("Y-m-d"));

        $query = "SELECT a.*, d.bayar, (e.top - (DATEDIFF(curdate(), a.jatuhtempo)) ) as sisa
                    FROM t_jualkonsumen a
                    LEFT JOIN m_bayar d ON a.idbayar=d.id
                    LEFT JOIN m_pelanggan e ON e.id=a.idpelangganjual
                    WHERE a.isdeleted = 0
                    AND a.iddivisi = '$iddivisi' 
                  
                    AND a.status = 'I'
                    GROUP BY a.idpelangganjual
                    ORDER BY a.created ASC
                   
                    ";

        
       

      
                 //$this->db->order_by("d.id asc,h.id asc,f.id asc,c.id asc");   
        
        $dtcell = array();
        $tm = templateExcel();
        $topborderdoble = $tm["topborderdoble"];
        $bottomborderthin = $tm["bottomborderthin"];
        $fontbold = $tm["fontbold"];
        $center = $tm["center"];
        $das = $this->db->query($query);
        $no = 0;
        $start = 7;
        $startcell = $start;
        $grandtotal = 0;
        $nourut = 0;

        $alljmsdhbayar = 0;
        $alljmblmbayar = 0;
        $alljmgrandtotal = 0;
        $alljmtotal = 0;
        $alljmpajak = 0;

        foreach ($das->result() as $dt) {
           
            

            $idpelanggan = $dt->idpelangganjual;
            $detail = $this->db->query("SELECT a.*,ifnull(a.pajak,0) as pajak, d.bayar, (e.top - (DATEDIFF(curdate(), a.jatuhtempo)) ) as sisa FROM t_jualkonsumen a 
                       LEFT JOIN m_bayar d ON a.idbayar=d.id 
                       LEFT JOIN m_pelanggan e ON e.id=a.idpelangganjual 
                       WHERE a.isdeleted = 0 
                       AND a.iddivisi = '$iddivisi' 
                       AND a.idpelangganjual = '$idpelanggan' 
                       AND a.status = 'I' 
                       ORDER BY a.created ASC ")->result();
            $jmsdhbayar = 0;
            $jmblmbayar = 0;
            $jmgrandtotal = 0;
            $jmtotal = 0;
            $jmpajak = 0;

            

            foreach($detail as $dl){
                ++$no;
                ++$nourut;
                ++$start;
                $border = $start-1;
                //start
                $row = [];
            
                $row[] = $nourut;
                $row[] = $dl->nobukti;
                $row[] = tglX2Indonesia($dl->tglinvoice);
                $idpelanggan = $dl->idpelangganjual;
                $k       = $this->db->query("select * from m_pelanggan where id='$idpelanggan'")->row_array();
                $pelanggan = $k["kode"]." - ".$k["namalengkap"];
                
                $row[] = $pelanggan;
                $row[] = $dl->ket;
                $row[] = $dl->total;
                $row[] = $dl->pajak;
                $row[] = $dl->grandtotal;
                // $row[] = $dl->bayar;
                $row[] = $dl->sdhbayar;
                $row[] = $dl->blmbayar;
                $row[] = tglX2Indonesia($dl->jatuhtempo);

                $row[] = $dl->sisa;
            
                //finish

                $grandtotal += $dl->grandtotal;
                $objPHPExcel->getActiveSheet()->getStyle("A".$border.":M".$border)->applyFromArray($bottomborderthin);
                array_push($dtcell, $row);

                $jmsdhbayar += $dl->sdhbayar;
                $jmblmbayar += $dl->blmbayar;
                $jmgrandtotal += $dl->grandtotal;
                $jmtotal    += $dl->total;
                $jmpajak      += $dl->pajak;


            }

            ++$no;
            ++$start;
            $border = $start-1;

            $row   = [];
            $row[] = "";
            
            $row[] = "";
            $row[] = "";
            
            $row[] = "";
            $row[] = "";
            $row[] = $jmtotal;
            $row[] = $jmpajak;
            $row[] = $jmgrandtotal;
            // $row[] = "";
            $row[] = $jmsdhbayar;
            $row[] = $jmblmbayar;
            $row[] = "";
            $row[] = "";

            $alljmsdhbayar += $jmsdhbayar;
            $alljmblmbayar += $jmblmbayar;
            $alljmgrandtotal += $jmgrandtotal;
            $alljmtotal += $jmtotal;
            $alljmpajak += $jmpajak;

            

            array_push($dtcell, $row);
            $objPHPExcel->getActiveSheet()->getStyle("A".$border.":L".$border)->applyFromArray($bottomborderthin);
            $objPHPExcel->getActiveSheet()->getStyle("A".$border.":L".$border)->applyFromArray($fontbold);

            

        }

        $namainstansi = strtoupper(getIdentity("instansi"));

        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', $namainstansi);

        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A3', "Periode ".$periode);
  
        $as = $objPHPExcel->getActiveSheet();
        $cellstart = "A".$startcell;
        $as->fromArray(
            $dtcell, // The data to set
            null, // Array values with this value will not be set
            $cellstart // Top left coordinate of the worksheet range where
            //    we want to set these values (default is A1)
        );

        
        
        $nolast = $no + $startcell + 1;

        //style for total
        $objPHPExcel->getActiveSheet()->getStyle("A".$nolast.":L".$nolast)->applyFromArray($topborderdoble);
        $objPHPExcel->getActiveSheet()->mergeCells("A".$nolast.":E".$nolast);

        /*
         $alljmsdhbayar += $jmsdhbayar;
            $alljmblmbayar += $jmblmbayar;
            $alljmgrandtotal += $jmgrandtotal;
            $alljmtotal += $jmtotal;
            $alljmpajak += $jmpajak;

        */
      //F, G, H, J, K
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue("F".$nolast, $alljmtotal);
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue("G".$nolast, $alljmpajak);
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue("H".$nolast, $alljmgrandtotal);
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue("I".$nolast, $alljmsdhbayar);
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue("J".$nolast, $alljmblmbayar);
        $objPHPExcel->getActiveSheet()->getStyle("A".$nolast.":K".$nolast)->applyFromArray($fontbold);

         $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue("A".$nolast, "T O T A L");
         $objPHPExcel->getActiveSheet()->getStyle("A".$nolast)->applyFromArray($center);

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
        header("Content-Disposition: attachment;filename=Lappiutangumumhasilpanen$date.xlsx");
        //unduh file
        $objWriter->save("php://output");
        //SaveViaTempFile($objWriter);
    }

}
