<?php
defined('BASEPATH') or exit('No direct script access allowed');

class kirimoutlet extends CI_Controller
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
        ($this->isglobal == "Y") ? $this->load->model('global/Model_kirimoutlet') : $this->load->model($this->scope . '/Model_kirimoutlet');
        $this->folderview = ($this->isglobal == "Y") ? "global/kirimoutlet" : $this->scope . "/kirimoutlet";
        $this->things = "Kirimoutlet";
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
            "tabel" => "t_kirimoutlet",
            "tabeldet" => "t_kirimoutletdet",
            "save_master" => "savemaster",
            "save_detail" => "savedetail",
            "idTabel" => "data-table", // id tabel,
            "idTabelDet" => "data-tabledet", // id tabel,
            "id_name" => "idM7", // id data per row
            "tampilkolom" => array("#", "Action", "Nobukti","Tanggal","Keterangan","Produksi","Jenis Ikan","Kel.Kolam","Outlet","KG Kirim","Nominal Kolam","Kg Terima","Nominal Jual"),
            "tampilkolomdet" => array("#", "Action","Kolam","Ikan","H.Kirim","Qty Kirim (KG)", "Tot H.Kirim","H.Jual","Qty Terima (KG)","Tot H.Jual"),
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
        $this->tabel = "t_kirimoutlet a";
        $this->tabelDet = "t_kirimoutletdet a";

        $this->column_order = array(null, null, "a.nobukti","a.ket");
        $this->column_search = array("a.nobukti");
        $this->order = array("a.created" => "desc");

        $this->column_orderDet = array(null, null, "a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompokkirimoutlet");
        $this->column_searchDet = array("a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompokkirimoutlet");
        $this->orderDet = array("a.created" => "asc");



        $idjenislokasi = getIdJenisLokasi("OUTLET");

        $this->ie_master = array(
            array("nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
                "jns" => "text", "readonly" => true,
                "base_kolom" => "type", "base_tabel" => "type_mitra",
                "unik" => "T", "required" => "Y"),
            array("nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
                "jns" => "tglbukti", "readonly" => true,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
             array("nm" => "idoutlet", "label" => "Outlet", "maxlength" => 100,
                "jns" => "combocustomquery", "readonly" => false,
                "customquery" => "select id,name from divisi where isdeleted=0 and idjenis=$idjenislokasi order by name asc",
                "base_kolom" => "name", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),    
            //  array("nm" => "idbayar", "label" => "Bayar", "maxlength" => 100,
            //     "jns" => "combocustomquery", "readonly" => false,
            //     "customquery" => "select id,bayar from m_bayar where isdeleted=0 and ketbayar<>'EDC'  order by num asc",
            //     "base_kolom" => "bayar", "base_tabel" => "nama","iddefault"=>"",
            //     "unik" => "T", "required" => "Y"),     
                
            //     array("nm" => "idakunterimabayar", "label" => "Terima Pembayaran", "maxlength" => 100,
            //     "jns" => "combocustomquery", "readonly" => false,
            //     "customquery" => "SELECT a.id, CONCAT(c.nokat, b.urut, '.', a.noakun,' - ',a.akun) AS akun,
            //                     d.ap FROM m_akun a 
            //                     LEFT JOIN m_urutbb b 
            //                     ON b.id=a.idurut 
            //                     LEFT JOIN m_kategoribb c 
            //                     ON c.id=b.idkat 
            //                     LEFT JOIN m_ap d 
            //                     ON d.id=a.idap 
            //                     WHERE a.isdeleted = 0 and (b.askas='Y' or b.asbank='Y' ) ", 
            //     "base_kolom" => "akun", "base_tabel" => "m_mitrausaha",
            //     "unik" => "T", "required" => "T"),
                array("nm" => "temp_idproduksi", "label" => "Nobukti Produksi", "maxlength" => 100, // 27
                "jns" => "selcustomquery", "readonly" => false,"style" =>"font-weight:bold",
                "customquery" => "select a.temp_id as id,concat(b.nama,' - ',d.kategori,' - ',c.nama,' - ',a.nobukti) as text from t_produksi a 
                                  left join m_kelompokkolam b on a.idkelompokkolam=b.id 
                                  left join m_kategoribarang d on a.idkategoribarang=d.id
                                  left join m_pekerja c on a.idpegawai=c.id
                                  where a.isdeleted=0 and a.status='I'",
                "base_kolom" => "text", "base_tabel" => "m_serieskendaraan",
                "unik" => "T", "required" => "Y"), 

            // array("nm" => "ytpajak", "label" => "PPN", "maxlength" => 100,
            //     "jns" => "checkbox", "readonly" => false,
            //     "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            //     "unik" => "T", "required" => "Y"),    
                array("nm" => "ket", "label" => "Uraian", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "T"),

            array("nm" => "status", "label" => "Status", "maxlength" => 100,
                "jns" => "status", "readonly" => true,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
 
        );

        $this->ie_detail = array(
                    array("nm" => "idkolam", "label" => "Kolam", "maxlength" => 100,
                        "jns" => "combocustomquery", "readonly" => false,
                        "customquery" =>   "",
                        "base_kolom" => "nama", "base_tabel" => "m_yt",
                        "unik" => "T", "required" => "Y"),
                    array("nm" => "idbarang", "label" => "Ikan", "maxlength" => 100,
                        "jns" => "combocustomquery", "readonly" => false,
                        "customquery" =>   "",
                        "base_kolom" => "nama", "base_tabel" => "m_yt",
                        "unik" => "T", "required" => "Y"),
                    array("nm" => "qtykirim", "label" => "Qty Kirim (KG)", "maxlength" => 13,
                        "jns" => "formatmoney", "readonly" => false,
                        "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                        "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                        "unik" => "T", "required" => "Y"),
                    array("nm" => "hargapanen", "label" => "Harga Kolam", "maxlength" => 20,
                        "jns" => "formatmoney", "readonly" => false,
                        "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                        "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                        "unik" => "T", "required" => "Y"),    
                    array("nm" => "qtyterima", "label" => "Qty Terima (KG)", "maxlength" => 13,
                        "jns" => "formatmoney", "readonly" => false,
                        "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                        "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                        "unik" => "T", "required" => "Y"),
                    array("nm" => "hargajual", "label" => "Harga Jual", "maxlength" => 20,
                        "jns" => "formatmoney", "readonly" => false,
                        "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                        "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                        "unik" => "T", "required" => "Y"),    

        );
    }

    public function returkirimoutlet(){

        $master = $this->master;
        $hasil = $this->Model_kirimoutlet->returkirimoutlet($master);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    function inputulangretur(){
        $temp_id = $this->input->post("temp_id");
        $iddivisi = $this->session->userdata("iddivisi");
        $this->db->trans_begin();
        $master = $this->master;
        $tabel = $master["tabel"];
        $tabeldet = $master["tabeldet"];

        $temp_idnew = cek_id();
        //ambil data lama : 
        $datamasterlama = $this->db->query("select * from $tabel where temp_id=$temp_id")->row_array();
        unset($datamasterlama["tglretur"]);
        unset($datamasterlama["id"]);

        $datamasterbaru = $datamasterlama;

        $datamasterbaru["temp_id"]= $temp_idnew;
        $datamasterbaru["sdhbayarservice_charge"]= "O";
        $datamasterbaru["status"]= "O";
        $datamasterbaru["useri"]   = $this->session->userdata("username");
        $datamasterbaru["created"] = date("Y-m-d H:i:s");
        $datamasterbaru["tglinvoice"] = date("Y-m-d");
        $datamasterbaru["nobukti"] = getNobuktiNew("JK",$iddivisi);

        $this->db->set('id', 'UUID()', FALSE);
        $this->db->insert("$tabel",$datamasterbaru);

        //insert detail

        $detaillama = $this->db->query("select * from $tabeldet where temp_id=$temp_id and isdeleted=0")->result_array();
        foreach($detaillama as $d){
            unset($d["id"]);
            $d["temp_id"] = $temp_idnew;
            $d["sdhbayarjasaorang"] = "O";
            $d["sdhbayarbon"] = "O";
            $d["sdhbayarspv"] = "O";
            $d["sdhbayarkantor"] = "O";
            $d["status"] = "O";

            $jenisitem = $d["jenisitem"];
            if($jenisitem=="barang"){
                unset($d["hpp"]);
            }
            $d["useri"] = $this->session->userdata("username");
            $d["created"] = date("Y-m-d H:i:s");

            $this->db->set('id', 'UUID()', FALSE);
            $this->db->insert("$tabeldet",$d);
        }
        
        

        $this->db->trans_commit();

        $hasil = array("temp_idnew"=>$temp_idnew);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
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
        $items         = $this->ie_master;
        $mode          = $this->uri->segment(4);
        $hasil         = $this->Model_kirimoutlet->savemaster($master, $items,$mode);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }


    public function savedetail()
    {

        $master        = $this->master;
        $items         = $this->ie_detail;
        $hasil         = $this->Model_kirimoutlet->savedetail($master, $items);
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
                                     "content" => [["id"=>"idsuplier","enable"=>$enable]]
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

            "assets/plugins/x-editable-bs4/dist/bootstrap4-editable/js/bootstrap-editable.min.js",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/address/address.js",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/typeaheadjs/lib/typeahead.js",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/typeaheadjs/typeaheadjs.js",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/wysihtml5/wysihtml5.js",
            "assets/js/simple.money.format.js",
            "assets/js/number-divider.js",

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

    

    public function setidsuplier(){
        $idjenissuplier = $this->input->post("idjenissuplier");
        $temp_id = $this->input->post("temp_id");
        $tabel   = $this->master["tabeldet"];
        $tabelmaster = $this->master["tabel"];

        $new["idjenissuplier"] = $idjenissuplier;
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
        $ytpajak     = $this->input->post("ytpajak");
        $potongankirimoutlet = valtodb("moneyjava",$this->input->post("potongan"));
        $temp_id     = $this->input->post("temp_id");
        $tabel       = $this->master["tabeldet"];
        $tabelmaster = $this->master["tabel"];
        
        $su          = $this->db->query("select ifnull(sum(total),0) as total from $tabel where temp_id=$temp_id and isdeleted=0")->row_array();
        $sa          = $this->db->query("select ifnull(potongankirimoutlet,0) as potongankirimoutlet from $tabelmaster where temp_id=$temp_id and isdeleted=0")->row_array();
        
        $total       = $su["total"];
      //  $potongankirimoutlet = $sa["potongankirimoutlet"];
        $grandtotal = $total-$potongankirimoutlet;
        $pajak = 0;
        if($ytpajak=="Y"){
            $pajak = $grandtotal * (10/100);
        }

        $grandakhir = $grandtotal + $pajak; 
        $new["total"] = $total;
        $new["potongankirimoutlet"] = $potongankirimoutlet;
        $new["grandtotal"] = $grandtotal;
        $new["pajak"] = $pajak;
        $new["grandakhir"] = $grandakhir;

        $terbilang = terbilang($grandakhir);
        ///batas

        $this->db->where(array("temp_id"=>$temp_id,"isdeleted"=>"0"));
        $this->db->update("$tabelmaster",$new);

        $hasil    = array('Sukses'    => "Y",
                                'Pesan'     => "Berhasil",
                                "data"      => array( "transaksi"           => "storepesanbaru",
                                                        "total"             => convMoney($total),
                                                        "potongankirimoutlet" => convMoney($potongankirimoutlet),
                                                        "grandtotal"        => convMoney($grandtotal),
                                                        "pajak"             => convMoney($pajak),
                                                        "grandakhir"        => convMoney($grandakhir),
                                                        
                                                        
                                                        "terbilang"   => $terbilang
                                            )
                                );
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

   
    function cetaknota(){
        $temp_id = $this->uri->segment(4);
        $master = $this->db->query("select a.*,b.bayar, d.name as lokasi,d.address as alamat,
                                    d.phone_no as telp,d.owner_name as pemilik
                                    from t_kirimoutlet a
                                    left join m_bayar b on a.idbayar=b.id
                                    left join divisi d on a.idoutlet=d.id
                                    where a.temp_id=$temp_id and a.isdeleted=0")->row_array();

        $detail = $this->db->query("select a.*,b.satuan,c.kode as kode,c.nama as namabarang,concat(c.kode,' - ',c.nama) as barang from 
                                    t_kirimoutletdet a
                                    left join m_satuanbarang b on a.idsatuan = b.id
                                    left join m_barang c on a.idbarang=c.id
                                    where a.temp_id=$temp_id and a.isdeleted=0 order by a.created asc");
        $idt     = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'");
        $data["record"] = $master;
        $data["detail"] = $detail->result_array();
        $data["idt"] = $idt->row_array();
        $iddivisi = $master["iddivisi"];//$this->session->userdata("idcabang");
        $data["terbilang"] = terbilang($master["grandtotal"]);
        $data["divisi"] = $this->db->query("select * from divisi where id='$iddivisi'")->row_array();
        return $this->load->view($this->folderview . '/cetaknota',$data);
    }

    public function ajax_list()
    {

        
        $tabel = $this->tabel;
        $column_order = $this->column_order;
        $column_search = $this->column_search;
        $order = $this->order;
        $this->Model_kirimoutlet->set_variable($tabel, $column_order, $column_search, $order,$this->session->userdata("iddivisi"));
        $list = $this->Model_kirimoutlet->get_datatables();
        // echo $this->db->last_query();
        $data = array();
        $no     = $_POST['start'];
        $master = $this->master;
        $edtbtntransaksi = $master['edtbtntransaksi'];
        $edtdis =   $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn =   $master['hpsbtn'];
        $hpsdis =   $master["yDelete"] == "T" ? "disabled" : "";
        $printdis = $master["yPrint"] == "T" ? "disabled" : "";

        foreach ($list as $dt) {
            //"tampilkolom" => array("#", "Action", "Nobukti", "Tanggal", "Keterangan", "Total","PPN","Grandtotal", "Status"),
            $id = $dt->id;
            $temp_id = $dt->temp_id;
            $no++;
            $row = array();
            $status = $dt->status;
            if($status!="O"){
                $hpsdis = "disabled";
            }

            if($status=="R"){
              //  $edtdis = "disabled";
                $printdis = "disabled";
                $hpsdis = "disabled";
            }
            $ppn = $dt->ytpajak;
            if ($ppn == "Y") {
                $pajak = convMoney($dt->pajak);//"<i class='fa fa-check' style='color:green'></i>";
            } else {
                $pajak = convMoney("0"); //"<i class='fa fa-times' style='color:red'></i>";
            }

            if($status=="O"){
                $hpsdis = "";
            }
            // "tampilkolom" => array("#", "Action", "Nobukti","Tanggal",
            //"Keterangan","Jml Total Kirim","Jml Harga Kolam","Jml Total Terima","Total Harga Jual"),
            $row[] = $no;
            $row[] = "<div class='btn-group' >
                        <button $edtdis data-temp_id='$temp_id' data-id='$id' data-toggle='tooltip' title='Edit'
                        class='btn btn-primary btn-xs $edtbtntransaksi'>
                        <i class='fa fa-edit fa-md'></i>
                        </button>

                        <button $printdis data-temp_id='$temp_id' data-id='$id' data-status='$status' data-toggle='tooltip' title='Print'
                        class='btn btn-info btn-xs cetaknota'>
                        <i class='fa fa-print fa-md'></i>
                        </button>

                        <button $printdis data-temp_id='$temp_id' data-id='$id' data-toggle='tooltip' title='Surat Jalan'
                        class='btn btn-warning btn-xs cetaksj'>
                        <i class='fa fa-print fa-md'></i>
                        </button>

                        <button $hpsdis data-item='$dt->nobukti' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                        class='btn btn-danger btn-xs $hpsbtn'>
                        <i class='fa fa-trash fa-md'></i>
                        </button>
                    </div>";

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

            $row[] = $btnnobukti;
            $row[] = tglX2Indonesia($dt->tglinvoice);
           
            //  "tampilkolom" => array("#", "Action", "Nobukti","Tanggal","Keterangan",
            //"Produksi","Jenis Ikan","Kolam","Konsumen","KG Kirim","Nominal Kolam","Kg Terima","Nominal Jual"),
            $row[] = $dt->ket;
            $row[] = $dt->produksi;
            $row[] = $dt->jenisikan;
            $row[] = $dt->kelkolam;
            $row[] = $dt->lokasi;
            $row[] = convMoneyCustom($dt->qtykirim,0);
            $row[] = convMoneyCustom($dt->totalpanen,0);
            $row[] = convMoneyCustom($dt->qtyterima,0);
            $row[] = convMoneyCustom($dt->totaljual,0);
           
            

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_kirimoutlet->count_all(),
            "recordsFiltered" => $this->Model_kirimoutlet->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_listandroid()
    {

        // print_r($_POST);
        $tabel = $this->tabel;
        $column_order = $this->column_order;
        $column_search = $this->column_search;
        $order = $this->order;
        $iddivisi = $this->input->post("iddivisi");
        $this->Model_kirimoutlet->set_variable($tabel, $column_order, $column_search, $order,$iddivisi);
        $list = $this->Model_kirimoutlet->get_datatables();
        
      
        $data = array();
        $no     = $_POST['start'];
        $master = $this->master;
        $edtbtntransaksi = $master['edtbtntransaksi'];
        $edtdis =   $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn =   $master['hpsbtn'];
        $hpsdis =   $master["yDelete"] == "T" ? "disabled" : "";
        $printdis = $master["yPrint"] == "T" ? "disabled" : "";

        foreach ($list as $dt) {
            //"tampilkolom" => array("#", "Action", "Nobukti", "Tanggal", "Keterangan", "Total","PPN","Grandtotal", "Status"),
            $id = $dt->id;
            $temp_id = $dt->temp_id;
            $no++;
            $row = array();
            $status = $dt->status;
            if($status!="O"){
                $hpsdis = "disabled";
            }
           
            // "tampilkolom" => array("#", "Action", "Nobukti","Tanggal",
            //"Keterangan","Jml Total Kirim","Jml Harga Kolam","Jml Total Terima","Total Harga Jual"),
            $row["no"] = $no;
            $row["status"] = $dt->status;
            $row["temp_id"] = $dt->temp_id;
            $row["tanggal"] = tglX2Indonesia($dt->tglinvoice);
           
            //  "tampilkolom" => array("#", "Action", "Nobukti","Tanggal","Keterangan",
            //"Produksi","Jenis Ikan","Kolam","Konsumen","KG Kirim","Nominal Kolam","Kg Terima","Nominal Jual"),
            $row["ket"] = $dt->ket;
            $row["produksi"] = $dt->produksi;
            $row["jenisikan"] = $dt->jenisikan;
            $row["kelkolam"] = $dt->kelkolam;
            $row["lokasi"] = $dt->lokasi;
            $row["qtykirim"] = convMoneyCustom($dt->qtykirim,0);
            $row["totalpanen"] = convMoneyCustom($dt->totalpanen,0);
            $row["qtyterima"] = convMoneyCustom($dt->qtyterima,0);
            $row["totaljual"] = convMoneyCustom($dt->totaljual,0);

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_kirimoutlet->count_all(),
            "recordsFiltered" => $this->Model_kirimoutlet->count_filtered(),
            "data" => $data,
        );
        //output to json format
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($output));
    }

    public function ajax_listDet()
    {
        $tabelDet = $this->tabelDet;
        $column_orderDet = $this->column_orderDet;
        $column_searchDet = $this->column_searchDet;
        $orderDet = $this->orderDet;
        $temp_id = $this->uri->segment(4);
        $this->Model_kirimoutlet->set_variableDet($tabelDet, $column_orderDet, $column_searchDet, $orderDet,$temp_id);
        $list = $this->Model_kirimoutlet->get_datatablesDet();
    //    echo $this->db->last_query();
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
            $row = array();
            $status = $dt->status;

            if($status!="O"){
                $hpsdis = "disabled";
                $edtdis = "disabled";
            }

            if($status=="R"){
                $hpsdis = "disabled";
                $edtdis = "disabled";
            }

            $nama = $dt->namabarang;
           
            //"tampilkolomdet" => array("#", "Action","Ikan","Qty Kirim (KG)", "Harga Kolam","Nominal Kirim","Qty Terima (KG)","Harga Jual","Nominal Jual"),
            $row[] = $no;
            $row[] = "<div class='btn-group' >
                        <button $edtdis data-id='$id' data-toggle='tooltip' title='Edit'
                        class='btn btn-primary btn-xs editdetail' >
                        <i class='fa fa-edit fa-md'></i>
                        </button>

                        <button $hpsdis data-temp_id='$temp_id' data-item='$nama' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                        class='btn btn-danger btn-xs hapusdetail'>
                        <i class='fa fa-trash fa-md'></i>
                        </button>
                      
                    </div>";

            $row[] = $dt->kolam;
            $row[] = $dt->namabarang;
            $row[] = convMoneyCustom($dt->hargapanen,0);
            $row[] = convMoneyCustom($dt->qtykirim,0);
            $row[] = convMoneyCustom($dt->totalhargapanen,0);
            $row[] = convMoneyCustom($dt->hargajual,0);
            $row[] = convMoneyCustom($dt->qtyterima,0);
            $row[] = convMoneyCustom($dt->totalhargajual,0);

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_kirimoutlet->count_allDet(),
            "recordsFiltered" => $this->Model_kirimoutlet->count_filteredDet(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    function cetaksj(){
        $temp_id = $this->uri->segment(4);
     
        $master = $this->db->query("select a.*,b.bayar, d.name as lokasi,d.address as alamat,
                                    d.phone_no as telp,d.owner_name as pemilik
                                    from t_kirimoutlet a
                                    left join m_bayar b on a.idbayar=b.id
                                    left join divisi d on a.idoutlet=d.id
                                    where a.temp_id=$temp_id and a.isdeleted=0")->row_array();
        $detail = $this->db->query("select a.*,b.kode,b.nama as namabarang,c.satuan,h.status,h.ket
                                    from t_kirimoutletdet a
                                    left join m_barang b on a.idbarang=b.id
                                    left join t_kirimoutlet h on a.temp_id=h.temp_id
                                    left join m_satuanbarang c on b.idsatuan=c.id
                                    where a.temp_id=$temp_id and a.isdeleted=0");                  

        $idt     = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'");
        $data["record"] = $master;
        $data["detail"] = $detail->result_array();
        $data["idt"] = $idt->row_array();
        $iddivisi = $master["iddivisi"];//$this->session->userdata("idcabang");
        $data["terbilang"] = terbilang($master["grandtotal"]);
        $data["divisi"] = $this->db->query("select * from divisi where id='$iddivisi'")->row_array();
        return $this->load->view($this->folderview . '/cetaksj',$data);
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

        $dtx             = $this->db->query("select temp_idproduksi from $tabel where temp_id=$temp_id")->row_array();
        $temp_idproduksi = $dtx["temp_idproduksi"];
        $dataproduksi    = $this->db->query("select * from t_produksi where temp_id=$temp_idproduksi")->row_array();
        $idkategoribarang = $dataproduksi["idkategoribarang"];
        $idkelompokkolam = $dataproduksi["idkelompokkolam"];

        $bulan = date("m");
        $tahun = date("Y");

        $query = "SELECT a.id,a.nama as nama from m_barang a where a.idkategori='$idkategoribarang'";
        $query2 = "SELECT a.id,a.nama as nama from m_kolam a where a.idkelompokkolam='$idkelompokkolam'";
    
        $ie_detail = array(
                        array("nm" => "idkolam", "label" => "Kolam", "maxlength" => 100,
                            "jns" => "combocustomquery", "readonly" => false,
                            "customquery" =>   $query2,
                            "base_kolom" => "nama", "base_tabel" => "m_yt",
                            "unik" => "Y", "required" => "Y"),
                        array("nm" => "idbarang", "label" => "Ikan", "maxlength" => 100,
                            "jns" => "combocustomquery", "readonly" => false,
                            "customquery" =>   $query,
                            "base_kolom" => "nama", "base_tabel" => "m_yt",
                            "unik" => "Y", "required" => "Y"),
                        array("nm" => "qtykirim", "label" => "Qty Kirim (KG)", "maxlength" => 13,
                            "jns" => "formatmoney", "readonly" => false,
                            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                            "unik" => "T", "required" => "Y"),
                        array("nm" => "hargapanen", "label" => "Harga Kolam", "maxlength" => 20,
                            "jns" => "formatmoney", "readonly" => false,
                            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                            "unik" => "T", "required" => "Y"),    
                        array("nm" => "qtyterima", "label" => "Qty Terima (KG)", "maxlength" => 13,
                            "jns" => "formatmoney", "readonly" => false,
                            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                            "unik" => "T", "required" => "Y"),
                        array("nm" => "hargajual", "label" => "Harga Jual", "maxlength" => 20,
                            "jns" => "formatmoney", "readonly" => false,
                            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                            "unik" => "T", "required" => "Y"),    

        );


        $data['items']   = $ie_detail;
        $data["temp_id"] = $this->input->post("temp_id");
        return $this->load->view($this->folderview . '/iEAddDetail', $data);
    }

    

    public function savehargabeli()
    {

        $hasil = $this->Model_kirimoutlet->savehargabeli();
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
        $data["rec"] = $this->db->query("select * from m_kirimoutlet where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/setsuplier', $data);
    }

    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_kirimoutlet->saveM7($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_kirimoutlet->saveAkses();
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
        $hasil = $this->Model_kirimoutlet->hpsM7($tabelmaster, $syarathapus, $id);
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
        $hasil= $this->Model_kirimoutlet->hapusdetail($tabeldetail,$tabelmaster, $syarathapus, $id, $temp_id,$controller);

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
                    $kirimoutlet = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($kirimoutlet);
                    if ($banyak == 7) {

                        $type = str_replace("\"", "", $kirimoutlet[2]);
                        $merk = str_replace("\"", "", $kirimoutlet[3]);
                        $satuan = str_replace("\"", "", $kirimoutlet[4]);
                        $kategori = str_replace("\"", "", $kirimoutlet[5]);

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
                    $kirimoutlet = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($kirimoutlet);
                    if ($banyak == 7) {
                        // 0           1,       2        3        4       5          6
                        //"PART_NO","NM_BRG","TY_BRG","MR_BRG","SATUAN","KT_BRG","JML_STOK"
                        $kode = str_replace("\"", "", $kirimoutlet[0]);
                        $nama = str_replace("\"", "", $kirimoutlet[1]);
                        $new["kode"] = $kode;
                        $new["nama"] = $nama;
                        $new["useri"] = $this->session->userdata("username");
                        $new["created"] = date("Y-m-d H:i:s");
                        $new["ytupload"] = "Y";
                        $new["isdeleted"] = 0;

                        $type = str_replace("\"", "", $kirimoutlet[2]);
                        $merk = str_replace("\"", "", $kirimoutlet[3]);
                        $satuan = str_replace("\"", "", $kirimoutlet[4]);
                        $kategori = str_replace("\"", "", $kirimoutlet[5]);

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
                                $this->db->insert("m_kirimoutlet", $new);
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
