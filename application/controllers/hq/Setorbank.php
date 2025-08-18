<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Setorbank extends CI_Controller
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

        // chek_session();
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
        $this->scope = "hq";
        $this->lastversion = getLastVersion();
        $this->isglobal = "T";
        ($this->isglobal == "Y") ? $this->load->model('global/Model_setorbank') : $this->load->model($this->scope . '/Model_setorbank');
        $this->folderview = ($this->isglobal == "Y") ? "global/setorbank" : $this->scope . "/setorbank";
        $this->things = "Setorbank";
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
            "tabel" => "t_setorbank",
            "tabeldet" => "t_setorbankdet",
            "save_master" => "savemaster",
            "save_detail" => "savedetail",
            "idTabel" => "data-table", // id tabel,
            "idTabelDet" => "data-tabledet", // id tabel,
            "id_name" => "idM7", // id data per row
            "id_form" => "formM7",
            "tampilkolom" => array("#", "Action", "Nobukti", "Tanggal","Dari Outlet","Bukti Setor Kas Outlet", "Tgl Setor Kas Outlet","Akun Kas","Tgl Setor Bank" ,"Akun Bank","Nominal"),
            "tampilkolomdet" =>  array("#", "Nobukti","Tanggal", "Pelanggan", "TotHPPProduksi", "TotHPPNonProduksi","Tot.Jual","Tot.Laba"),
            "judul" => $p["menu"], // Judul Tabel
            "detail_judul" => "Detail " . $p["menu"],
            "controller" => $controller, // Nama Kontroller
            "btnSubmitID" => "btM7", // id Button submit di Form Input Edit
            "btnsubmit_master" => "btsubmitmaster", // id Button submit di Form Input Edit
            "btnsubmit_detail" => "btsubmitdetail", // id Button submit di Form Input Edit
            "addbtn" => "addM7", // id Button Add
            "edtbtn" => "edtM7",
            "hpsbtn" => "hpsM7",
            "edtbtntransaksi" => "edtM7Transaksi",
            "idgrandtotal" => "sumgrandtotal",
            "idgrandtotalberat" => "idgrandtotalberat",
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
        $this->tabel = "t_setorbank a";
        $this->tabelDet = "t_setorbankdet a";

        $this->column_order = array(null, null, "a.nobukti", "a.ket");
        $this->column_search = array("a.nobukti", "a.ket");
        $this->order = array("a.created" => "desc");

        $this->column_orderDet = array(null, null, "a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompoksetorbank");
        $this->column_searchDet = array("a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompoksetorbank");
        $this->orderDet = array("a.num" => "asc");

        //untuk select kolom nm = harus sama dengan nama kolom di base_tabel
        //"tampilkolom" => array("#","Action" ,"Kode","Nama","Merk","Kelompok","Jenis","PPN"),

        $this->ie_items = array(
            array(
                "nm" => "iddivisi_dari", "label" => "Dari Outlet", "maxlength" => 100,
                "jns" => "selcustomqueryplaintext", "readonly" => true,
                "customquery" => "select id,name from divisi where isdeleted=0",
                "base_kolom" => "name", "base_tabel" => "type_mitra",
                "unik" => "T", "required" => "Y"
            ),
            array(
                "nm" => "nobuktisetorkas", "label" => "Bukti Setor", "maxlength" => 100,
                "jns" => "plaintextcolor", "readonly" => true,
                "customquery" => "select id,name from divisi where isdeleted=0",
                "base_kolom" => "name", "base_tabel" => "type_mitra",
                "unik" => "T", "required" => "Y"
            ),
            
            array(
                "nm" => "tgl_setorkasoutlet", "label" => "Tgl Setor Kas Outlet", "maxlength" => 100,
                "jns" => "plaintexttglbukti", "readonly" => true,
                "customquery" => "select id,name from divisi where isdeleted=0",
                "base_kolom" => "name", "base_tabel" => "type_mitra",
                "unik" => "T", "required" => "Y"
            ),
            array(
                "nm" => "idakunkas", "label" => "Akun Kas", "maxlength" => 100,
                "jns" => "selcustomqueryplaintext", "readonly" => true,
                "customquery" => "SELECT a.id, CONCAT(c.nokat, b.urut, '.', a.noakun,' - ',a.akun) AS akun,
                                  d.ap FROM m_akun a LEFT JOIN m_urutbb b 
                                  ON b.id=a.idurut 
                                  LEFT JOIN m_kategoribb c 
                                  ON c.id=b.idkat 
                                  LEFT JOIN m_ap d 
                                  ON d.id=a.idap 
                                  WHERE a.isdeleted = 0 ",
                "base_kolom" => "akun", "base_tabel" => "type_mitra",
                "unik" => "T", "required" => "Y"
            ),
            array(
                "nm" => "nominalsetor", "label" => "Nominal Setor", "maxlength" => 100,
                "jns" => "plaintextmoneycolor", "readonly" => true,
                "customquery" => "select id,name from divisi where isdeleted=0",
                "base_kolom" => "name", "base_tabel" => "type_mitra",
                "unik" => "T", "required" => "Y"
            ),
            array(
                "nm" => "idakunbank", "label" => "Akun Bank", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => true,
                "customquery" => "SELECT a.id, CONCAT(c.nokat, b.urut, '.', a.noakun,' - ',a.akun) AS akun,
                                  d.ap FROM m_akun a LEFT JOIN m_urutbb b 
                                  ON b.id=a.idurut 
                                  LEFT JOIN m_kategoribb c 
                                  ON c.id=b.idkat 
                                  LEFT JOIN m_ap d 
                                  ON d.id=a.idap 
                                  WHERE a.isdeleted = 0 and (b.asbank='Y')",
                "base_kolom" => "akun", "base_tabel" => "type_mitra",
                "unik" => "T", "required" => "Y"
            ),
            array("nm" => "tgl_setorbank", "label" => "Tgl Setor Bank", "maxlength" => 100,
            "jns" => "date", "readonly" => false,"placeholder" => "",
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"), 

        );

        $this->ie_master = array(
            array(
                "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
                "jns" => "text", "readonly" => true,
                "base_kolom" => "type", "base_tabel" => "type_mitra",
                "unik" => "T", "required" => "Y"
            ),
            array(
                "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
                "jns" => "date", "readonly" => false, "placeholder" => "",
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "Y", "required" => "Y"
            ),

           
            array(
                "nm" => "ket", "label" => "Keterangan", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "customquery" => "select * from m_cabang where pusat=0",
                "base_kolom" => "cabang", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"
            ),
          
            array(
                "nm" => "status", "label" => "Status", "maxlength" => 100,
                "jns" => "status", "readonly" => true,
                "customquery" => "select * from m_cabang where pusat=0",
                "base_kolom" => "cabang", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"
            ),

        );
        $this->ie_detail = array(
           
            array(
                "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "data", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"
            ),
            array(
                "nm" => "tothppproduksi", "label" => "HPP Produksi", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "data", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"
            ),
            array(
                "nm" => "tothppnonproduksi", "label" => "HPP Non Produksi", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "data", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"
            ),
            array(
                "nm" => "grandtotal", "label" => "Nominal", "maxlength" => 100,
                "jns" => "angka", "readonly" => false,
                "base_kolom" => "data", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"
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
                "menuaktif" => $master["menuparent"], //khusus home tampilkan
                "submenuaktif" => $master["menu"], //khusus home tampilkan
                "judul" => $judul . ' | ' . $kopjudul
            )
        );

        $data['master'] = $this->master;
        $data["idt"] = $this->db->query("select * from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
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
            "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.css",
            "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
            "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.css",
            "assets/css/sevensmarts.css?version=" . $this->lastversion,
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
            "assets/js/bootstrap-filestyle.min.js",
            "assets/loading/loadingoverlay.min.js",
            "assets/plugins/highlight/highlight.common.js",
            "assets/js/demo/render.highlight.js",
            "assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js",
            "assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js",
            "assets/plugins/select2/dist/js/select2.min.js",
            "assets/js/app/tabel/tabel".$this->master["controller"].".js?version=" . $this->lastversion,
            "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=" . $this->lastversion,
            "assets/js/app/firebase.js?version=" . $this->lastversion,
        );
        $data["customscript"] = "Tabel.init('" . base_url() . "');
                                  Sevensmarts.init('" . base_url() . "');
                                  
                                  Highlight.init();
$('.formatmoney').divide({
                                        delimiter:'.',
                                        divideThousand:true,
                                        delimiterRegExp: /[\.\,\s]/g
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

    public function savemaster()
    {
        $master        = $this->master;
        $items         = $this->ie_items;
        $mode          = $this->uri->segment(4);
        $hasil         = $this->Model_setorbank->savemaster($master, $items, $mode);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }


    public function loaddetail()
    {

        $master        = $this->master;
    
        $hasil         = $this->Model_setorbank->loaddetail($master);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function tambahsetorbank()
    {
        $iddivisi = $this->input->post("iddivisi");
        $user = $this->input->post("user");
        $iduser = $this->input->post("iduser");
        $tempid = cek_id();

        //inputkan penjualan sekalian 
        $master                      = $this->master;
        $items                       = $this->ie_master;

        $master["iddivisi"]          = $iddivisi;
        $master["user"]              = $user;
        $master["iduser"]            = $iduser;
        $mode                        = "simpan";
       
        //$this->db->join("m_typeharga b","a.idjenis=b.id","left");
        $this->Model_setorbank->savemasterfirst($master, $items,$tempid);

        $m = $this->db->query("SELECT a.* FROM t_setorbank a
                            WHERE a.isdeleted = 0
                            AND a.iddivisi = '$iddivisi' and a.temp_id='$tempid'")->row_array();

        $master = [];
        $master["nobukti"]           = $m["nobukti"];
        $master["status"]            = $m["status"];
        $master["ket"]               = $m["ket"];
        $master["tglinvoice"]        = tglX2Indonesia($m["tglinvoice"]);
      
        $hasil = array("temp_id" => $tempid,"master"=>$master);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }



    public function savedetail()
    {
        $master        = $this->master;
        $items         = $this->ie_detail;
        $hasil         = $this->Model_setorbank->savedetail($master, $items);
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
            array(
                "menuaktif" => $master["menuparent"], //khusus home tampilkan
                "submenuaktif" => $master["menu"], //khusus home tampilkan
                "judul" => $judul . ' | ' . $kopjudul
            )
        );

        $temp_id = $this->uri->segment(4);
        $data["temp_id"] = $temp_id;
        $tabel = $master["tabel"];
        $tabeldetail = $master["tabeldet"];


        $cek = $this->db->query("select *,date_format(tglinvoice,'%d/%/m%/Y') as tanggal from $tabel where temp_id=$temp_id");

        if ($cek->num_rows() == 0) {
            $action = "add";
            $status = "O";
            $statusadddetail = "T";
            $iddivisiinput = "";
            $tanggalbukti  = date("d/m/Y");
        } else {
            $action = "edit";
            $y = $cek->row_array();
            $status = $y["status"];
            $iddivisiinput = $y["iddivisi"];
            if ($status == "O") {
                $statusadddetail = "Y";
            } else {
                $statusadddetail = "T";
            }
            $tanggalbukti = $y["tanggal"];
        }

        $detail = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0")->num_rows();
        if ($detail > 0) {
            $enable = "T";
        } else {
            $enable = "Y";
        }

        $data["action"]   = $action;
        $data["status"]   = $status;

        $master           = $this->master;

        //untuk setting master yang di disable pada kondisi tertentu
        $master["disablemaster"] = [
            "transaksi" => $master["controller"],
            "content" => [["id" => "idsuplier", "enable" => $enable]]
        ];  //func

        $master["status"] = $status;
        $master["action"] = $action;
        $master["statusadddetail"] = $statusadddetail;

        $data['master'] = $master;
        $data["idt"] = $this->db->query("select * from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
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
            "assets/css/sevensmarts.css?version=" . $this->lastversion,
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
            "assets/js/app/tabel/tabel".$this->master["controller"]."Det.js?version=" . $this->lastversion,
            "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=" . $this->lastversion,
            "assets/js/app/firebase.js?version=" . $this->lastversion,
        );

        $linktgl = base_url() . "hq/" . $master["controller"] . "/getTanggal";
        $data["customscript"] = "Tabel.init('" . base_url() . "','" . $temp_id . "');
                                  Sevensmarts.init('" . base_url() . "');
                                  Highlight.init();

                                
                                  $('#tanggal').on('change',function(){

                                      var tanggal = $(this).val();
                                      $.ajax({
                                          url  : '$linktgl',
                                          data : {tanggal:tanggal},
                                          type : 'POST',
                                          success : function(msg){
                                              var ket = msg.ket;
                                              $('#ket').val(ket);
                                          }

                                      });

                                  });

                                  

                                  ";

        $data["ie_master"] = $this->ie_master;
        $data["ie_detail"] = $this->ie_detail;

        $otority = cekOtority($this->scope);

        $iddivisiaktif = $this->session->userdata("iddivisi");
        if ($iddivisiinput == "") {
            $aksesok = true;
        } elseif ($iddivisiaktif == $iddivisiinput) {
            $aksesok = true;
        } else {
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

    public function getTanggal()
    {
        $tanggal = $this->input->post("tanggal");
        $tglconv = tglIndoToSQL3($tanggal);
        $tglnew  = tglX2Indonesia($tglconv);
        $ket     = "Setoran Kas Tanggal $tglnew";

        $hasil = array("ket" => $ket);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function cektempid()
    {
        $tempid = cek_id();
        $hasil = array("temp_id" => $tempid);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }



    public function setidsuplier()
    {
        $idjenissuplier = $this->input->post("idjenissuplier");
        $temp_id = $this->input->post("temp_id");
        $tabel   = $this->master["tabeldet"];
        $tabelmaster = $this->master["tabel"];

        $new["idjenissuplier"] = $idjenissuplier;
        $this->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
        $this->db->update("$tabelmaster", $new);

        $hasil    = array(
            'Sukses'    => "Y",
            'Pesan'     => "Berhasil"
        );
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function ytpajak()
    {
        $ytpajak = $this->input->post("ytpajak");
        $temp_id = $this->input->post("temp_id");
        $tabel   = $this->master["tabeldet"];
        $tabelmaster = $this->master["tabel"];
        $su      = $this->db->query("select ifnull(sum(total),0) as total from $tabel where temp_id=$temp_id and isdeleted=0");
        $pajak = 0;
        $total = 0;
        $grandtotal = 0;

        if ($su->num_rows() > 0) {
            $suk   = $su->row_array();
            $total = $suk["total"];
        }

        if ($ytpajak == "Y") {
            $pajak = (10 / 100) * $total;
        }

        $grandtotal        = $total + $pajak;
        $new["pajak"]      = $pajak;
        $new["total"]      = $total;
        $new["grandtotal"] = $grandtotal;
        $new["ytpajak"]    = $ytpajak;
        $terbilang = terbilang($grandtotal);

        ///batas

        $this->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
        $this->db->update("$tabelmaster", $new);

        $hasil    = array(
            'Sukses'    => "Y",
            'Pesan'     => "Berhasil",
            "data"      => array(
                "transaksi"   => "storepesanbaru",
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
        $this->Model_setorbank->set_variable($tabel, $column_order, $column_search, $order);
        $list = $this->Model_setorbank->get_datatables();
        $data = array();
        $no = $_POST['start'];
        $master = $this->master;
        $edtbtntransaksi = $master['edtbtntransaksi'];
        $edtbtn =  $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";

        foreach ($list as $dt) {
            //"tampilkolom" => array("#", "Action", "Nobukti", "Tanggal", "Keterangan", "Total","PPN","Grandtotal", "Status"),
            $id = $dt->id;
            $temp_id = $dt->temp_id;
            $no++;
            $row = array();
            $status = $dt->status;
            if ($status != "O") {
                $hpsdis = "disabled";
            }

            //"tampilkolom" => array("#", "Action", "Nobukti", "Tanggal","Ket", "Dari Kas", "Ke Bank","Nominal"),

            $status = $dt->status;
            $nobukti = $dt->nobukti;
            if($status=="O"){
                $btnnobukti = "<button class='btn btn-xs btn-danger' data-toggle='tooltip' title='Status O'>$nobukti</button>";
            }elseif($status=="I"){
                $btnnobukti = "<button class='btn btn-xs btn-warning' data-toggle='tooltip' title='Status I'>$nobukti</button>";
            }elseif($status=="C"){
                $btnnobukti = "<button class='btn btn-xs btn-success' data-toggle='tooltip' title='Status C'>$nobukti</button>";
            }elseif($status=="R"){
              $btnnobukti = "<button class='btn btn-xs btn-grey' data-toggle='tooltip' title='Status Retur'>$nobukti</button>";
          }else{
              $btnnobukti = "<button class='btn btn-xs btn-default' data-toggle='tooltip' title='Status -'>$nobukti</button>";
          }

            $row[] = $no;
            $row[] = "<div class='btn-group' >
                        <button $edtdis data-temp_id='$temp_id' data-id='$id' data-toggle='tooltip' title='Edit'
                        class='btn btn-primary btn-xs $edtbtn'>
                        <i class='fa fa-edit fa-md'></i>
                        </button>
                    </div>";

            //"tampilkolom" => array("#", "Action", "Nobukti", "Tanggal", "HPP Produksi", "HPP Non Produksi","Jual","Laba" ,"Status"),
            $row[] = $btnnobukti;
            $row[] = tglX2Indonesia($dt->tglinvoice);
            $row[] = $dt->outlet;
            $row[] = $dt->nobuktisetorkas;
            $row[] = tglX2Indonesia($dt->tgl_setorkasoutlet);

            $akunkas = getnoakunkomplit($dt->idakunkas);
            $akunbankX = $dt->idakunbank;
            $akunbank = "";
            if($akunbankX!=""){
                $akunbankX =  getnoakunkomplit($akunbankX);
                $akunbank = $akunbankX["akunkomplit"];
            }
            $row[] = $akunkas["akunkomplit"];
            
            $row[] = tglX2Indonesia($dt->tgl_setorbank);
            $row[] = $akunbank;
            $row[] = convMoneyCustom($dt->nominalsetor,0);
            // $row[] = "nominal";

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_setorbank->count_all(),
            "recordsFiltered" => $this->Model_setorbank->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_listDetAndroid()
    {
        $tabelDet         = $this->tabelDet;
        $column_orderDet  = $this->column_orderDet;
        $column_searchDet = $this->column_searchDet;
        $orderDet         = $this->orderDet;
        $temp_id          = $this->input->post("temp_id");
        $this->Model_setorbank->set_variableDet($tabelDet, $column_orderDet, $column_searchDet, $orderDet,$temp_id);
        $list             = $this->Model_setorbank->get_datatablesDetAndroid();

        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($list));
    }
    

    

    public function ajax_listDet()
    {
        $tabelDet = $this->tabelDet;
        $column_orderDet = $this->column_orderDet;
        $column_searchDet = $this->column_searchDet;
        $orderDet = $this->orderDet;
        $temp_id = $this->uri->segment(4);
        $this->Model_setorbank->set_variableDet($tabelDet, $column_orderDet, $column_searchDet, $orderDet, $temp_id);
        $list = $this->Model_setorbank->get_datatablesDet();
        // echo $this->db->last_query();
        $data = array();
        $no = $_POST['start'];
        $master = $this->master;
        $edtbtn = $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";

        foreach ($list as $dt) {
            $id = $dt->id;
            $no++;
            $row = array();
            $status = $dt->status;
            if ($status != "O") {
                $hpsdis = "disabled";
                $edtdis = "disabled";
            }

            $row[] = $no;
           
            $row[] = $dt->nobukti; //kodestok
            $row[] = tglX2Indonesia($dt->tglinvoice);
            $row[] = $dt->pelanggan; //kodestok
            $row[] = convMoneyCustom($dt->tothppproduksi,0);
            $row[] = convMoneyCustom($dt->tothppnonproduksi,0); //kodestok
            $row[] = convMoneyCustom($dt->totjual,0); //kodestok
            $row[] = convMoneyCustom($dt->laba,0); //kodestok
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_setorbank->count_allDet(),
            "recordsFiltered" => $this->Model_setorbank->count_filteredDet(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    public function ieM7()
    {
        // echo "telooo";
        $action = $this->input->post('action');
        $data['act'] = $action;
        $data['master'] = $this->master;
        $data['items'] = $this->ie_items;
        // print_r($data);
        // print_r($this->ie_items);
        return $this->load->view($this->folderview . '/ieM7', $data);
    }

    public function iEAddDetail()
    {
        $action          = $this->input->post('action');
        $data['act']     = $action;
        $data['master']  = $this->master;
        $temp_id         = $this->input->post("temp_id");


        $data['items']   = $this->ie_detail;
        $data["temp_id"] = $this->input->post("temp_id");
        return $this->load->view($this->folderview . '/iEAddDetail', $data);
    }

    public function savehargabeli()
    {

        $hasil = $this->Model_setorbank->savehargabeli();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function aksesmenu()
    {
        return $this->load->view($this->folderview . '/aksesmenu');
    }

    public function setsuplier()
    {
        $id = $this->input->post("id");
        $data["id"] = $this->input->post("id");
        $data["rec"] = $this->db->query("select * from m_setorbank where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/setsuplier', $data);
    }

    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_setorbank->saveM7($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_setorbank->saveAkses();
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
        $hasil = $this->Model_setorbank->hpsM7($tabelmaster, $syarathapus, $id);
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
        $hasil = $this->Model_setorbank->hapusdetail($tabeldetail, $tabelmaster, $syarathapus, $id, $temp_id, $controller);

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
                    $setorbank = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($setorbank);
                    if ($banyak == 7) {

                        $type = str_replace("\"", "", $setorbank[2]);
                        $merk = str_replace("\"", "", $setorbank[3]);
                        $satuan = str_replace("\"", "", $setorbank[4]);
                        $kategori = str_replace("\"", "", $setorbank[5]);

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
                    $setorbank = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($setorbank);
                    if ($banyak == 7) {
                        // 0           1,       2        3        4       5          6
                        //"PART_NO","NM_BRG","TY_BRG","MR_BRG","SATUAN","KT_BRG","JML_STOK"
                        $kode = str_replace("\"", "", $setorbank[0]);
                        $nama = str_replace("\"", "", $setorbank[1]);
                        $new["kode"] = $kode;
                        $new["nama"] = $nama;
                        $new["useri"] = $this->session->userdata("username");
                        $new["created"] = date("Y-m-d H:i:s");
                        $new["ytupload"] = "Y";
                        $new["isdeleted"] = 0;

                        $type = str_replace("\"", "", $setorbank[2]);
                        $merk = str_replace("\"", "", $setorbank[3]);
                        $satuan = str_replace("\"", "", $setorbank[4]);
                        $kategori = str_replace("\"", "", $setorbank[5]);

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
                                $this->db->insert("m_setorbank", $new);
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
}
