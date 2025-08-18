<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Buatform extends CI_Controller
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
    public $ie_detailrow;
    public $ie_croppie;
    public $ie_link;
    public $ie_linkjoin;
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
        $idmenu = "";//$z["id"];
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
        ($this->isglobal == "Y") ? $this->load->model('global/Model_buatform') : $this->load->model($this->scope . '/Model_buatform');
        $this->folderview = ($this->isglobal == "Y") ? "global/buatform" : $this->scope . "/buatform";
        $this->things = "Buatform";
        $this->master = array(
             "company_id" => COMPANY_ID,
            "iduser" => $this->session->userdata("iduser"),
            "scope" => $this->scope,
            "leveluser" => $this->session->userdata("level"),
            "idmenu" => $idmenu,
            "menuparent" => "",//$p["menuparent"],
            "menu" => "",//$p["menu"],
            "yAdd" => isset($akses["add"]) ? $akses["add"] : "T",
            "yEdit" => isset($akses["edit"]) ? $akses["edit"] : "T",
            "yDelete" => isset($akses["delete"]) ? $akses["delete"] : "T",
            "yPrint" => isset($akses["print"]) ? $akses["print"] : "T",
            "minified" => true,
            "form_master" => "form_master", // form input edit
            "form_detail" => "formM7det",
            "id_form" => "formM7",
            "tabel" => "t_buatform",
            "tabeldet" => "t_buatformdet",
            "tabeldetrow" => "t_buatformdetrow",
            "save_master" => "savemaster",
            "save_detail" => "savedetail",
            "idTabel" => "data-table", // id tabel,
            "idTabelDet" => "data-tabledet", // id tabel,
            "id_name" => "idM7", // id data per row
            "tampilkolom" => array("#", "Action", "Nobukti", "Judul", "tabel","Status","User","Created"),
            "tampilkolomdet" => array("#", "Action",
                                           "Tampil",
                                            "Level Sub",
                                            "No Urut",
                                            
                                            "Alias",
                                            // "Jenis Baris",
                                            // "Legend" ,
                                            "Label" ,
                                            "Nama Kolom",
                                            "Rasio Kolom",
                                            "Jenis",
                                            "Type Data",
                                            "Length",
                                            "PunyaSub",
                                            "Nilai Default",
                                            "Query",
                                            "Base Kolom",
                                            "Base Tabel",
                                            "Label Tambahan",
                                            "Unik",
                                            "Required",
                                            "ReadOnly",
                                            "Margin Left",
                                            "Margin Top",
                                            "Margin Bottom",
                                            "Margin Right",
                                            "Font Size",
                                            "Ditampilkan",
                                            
                                            ),
            "judul" => "",//$p["menu"], // Judul Tabel
            "detail_judul" => "Detail ",//.$p["menu"],
            "controller" => $this->things, // Nama Kontroller
            "btnSubmitID" => "btM7", // id Button submit di Form Input Edit
            "btnsubmit_master" => "btsubmitmaster", // id Button submit di Form Input Edit
            "btnsubmit_detail" => "btsubmitdetail", // id Button submit di Form Input Edit
            "addbtn" => "addM7", // id Button Add
            "edtbtn" => "edtM7",
            "hpsbtn" => "hpsM7",
            "edtbtntransaksi" => "edtM7Transaksi",
            "control2" => "ieM7", //nama fungsi di Kontroller untuk Input Edit
            // "con_save" => "saveM7",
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
        $this->tabel = "t_buatform a";
        $this->tabelDet = "t_buatformdet a";

        $this->column_order = array(null, null, "a.nobukti","a.ket","e.nama");
        $this->column_search = array("a.judul","a.namatabel");
        $this->order = array("a.created" => "desc");

        $this->column_orderDet = array(null, null, "a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompokbuatform");
        $this->column_searchDet = array("a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompokbuatform");
        $this->orderDet = array("a.created" => "asc");

//untuk select kolom nm = harus sama dengan nama kolom di base_tabel
        //"tampilkolom" => array("#","Action" ,"Kode","Nama","Merk","Kelompok","Jenis","PPN"),
       


        $this->ie_master = array(
            array("nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
                "jns" => "text", "readonly" => true,
                "base_kolom" => "type", "base_tabel" => "type_mitra",
                "unik" => "T", "required" => "Y"),
            array("nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
                "jns" => "tglbukti", "readonly" => true,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
                array("nm" => "judul", "label" => "Judul", "maxlength" => 100,
                "jns" => "textarea", "readonly" => false,
                "customquery" => "select id,concat(kode,' - ',namalengkap) as nama from m_pelanggan where isdeleted=0 order by kode asc",
                "base_kolom" => "nama", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),  
                array("nm" => "formparent", "label" => "Parent", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,judul as nama from t_buatform where isdeleted=0",
                "base_kolom" => "nama", "base_tabel" => "nama",
                "unik" => "T", "required" => "T"), 

                array("nm" => "idusechar", "label" => "ID Use Char", "maxlength" => 100,
                "jns" => "checkbox", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),  

            array("nm" => "namatabel", "label" => "Tabel", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "T"),
            array("nm" => "kolomutama", "label" => "Main Kolom", "maxlength" => 100,
                "jns" => "text", "readonly" => false,"iddefault" => "nama",
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "T"),

            array("nm" => "jmlkolom", "label" => "Jml Kolom", "maxlength" => 100,
                "jns" => "number", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "T"),
            array("nm" => "jmlbaris", "label" => "Jml Baris", "maxlength" => 100,
                "jns" => "number", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "T"),
         
            array("nm" => "status", "label" => "Status", "maxlength" => 100,
                "jns" => "plaintext", "readonly" => true,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),

        );

        $this->ie_detail = array(
            array("nm" => "nourut", "label" => "Nomor Urut", "maxlength" => 100,
                "jns" => "angka", "readonly" => false,
                "customquery" =>   "",
                "base_kolom" => "nama", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "T"), 
            array("nm" => "jenisbaris", "label" => "Jenis Baris", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" =>   "select * from dev_jenisbaris where isdeleted=0",
                "base_kolom" => "jenisbaris", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "T"),  
            array("nm" => "tag", "label" => "Tag", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" =>   "select * from dev_jenistag where isdeleted=0",
                "base_kolom" => "jenistag", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "T"),  
            array("nm" => "jmlkolom", "label" => "Jumlah Kolom", "maxlength" => 100,
                "jns" => "angka", "readonly" => false,
                "customquery" =>   "select * from dev_jenisbaris where isdeleted=0",
                "base_kolom" => "jenisbaris", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "T"),  
            array("nm" => "Label", "label" => "Label", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "customquery" =>   "",
                "base_kolom" => "nama", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "T"),  
            array("nm" => "bataskiri", "label" => "Margin Left", "maxlength" => 100,
                "jns" => "angka", "readonly" => false,
                "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                "base_kolom" => "kategori", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "T"),
            array("nm" => "batasatas", "label" => "Margin Top", "maxlength" => 100,
                "jns" => "angka", "readonly" => false,
                "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                "base_kolom" => "kategori", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "T"),
            array("nm" => "batasbawah", "label" => "Margin Bottom", "maxlength" => 100,
                "jns" => "angka", "readonly" => false,
                "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                "base_kolom" => "kategori", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "T"),
            array("nm" => "bataskanan", "label" => "Margin Right", "maxlength" => 100,
                "jns" => "angka", "readonly" => false,
                "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                "base_kolom" => "kategori", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "T"),
            array("nm" => "ukuranfont", "label" => "Font Size", "maxlength" => 100,
                "jns" => "angka", "readonly" => false,
                "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                "base_kolom" => "kategori", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "T"),
            array("nm" => "style", "label" => "Style", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                "base_kolom" => "kategori", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "T"),
            array("nm" => "namatabeldet", "label" => "Nama Tabel Detail", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                "base_kolom" => "kategori", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "T"),
            array("nm" => "idtabel", "label" => "ID Datatable", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                "base_kolom" => "kategori", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "T"),
           
          
    );

        $this->ie_detailrow = array(
                array("nm" => "yttampil", "label" => "Show", "maxlength" => 100,
                    "jns" => "checkbox", "readonly" => false,"iddefault"=>"Y",
                    "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                    "base_kolom" => "kategori", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),  
                array("nm" => "yttampiltabel", "label" => "ShowTabel", "maxlength" => 100,
                    "jns" => "checkbox", "readonly" => false,"iddefault"=>"Y",
                    "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                    "base_kolom" => "kategori", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),  
                array("nm" => "yttampilexcel", "label" => "ShowExcel", "maxlength" => 100,
                    "jns" => "checkbox", "readonly" => false,"iddefault"=>"Y",
                    "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                    "base_kolom" => "kategori", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),  
                array("nm" => "yttampilpdf", "label" => "ShowPDF", "maxlength" => 100,
                    "jns" => "checkbox", "readonly" => false,"iddefault"=>"Y",
                    "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                    "base_kolom" => "kategori", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),  

               
                    array("nm" => "unik", "label" => "Unik", "maxlength" => 100,
                    "jns" => "checkbox", "readonly" => false,
                    "customquery" => "select id,type from dev_typedata where isdeleted=0",
                    "base_kolom" => "type", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),    
                array("nm" => "required", "label" => "Required", "maxlength" => 100,
                    "jns" => "checkbox", "readonly" => false,
                    "customquery" => "select id,type from dev_typedata where isdeleted=0",
                    "base_kolom" => "type", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),    
                array("nm" => "readonly", "label" => "Readonly", "maxlength" => 100,
                    "jns" => "checkbox", "readonly" => false,
                    "customquery" => "select id,type from dev_typedata where isdeleted=0",
                    "base_kolom" => "type", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"), 
                    array("nm" => "ytsub", "label" => "PunyaSub", "maxlength" => 100,
                    "jns" => "checkbox", "readonly" => false,
                    "customquery" => "select id,type from dev_typedata where isdeleted=0",
                    "base_kolom" => "type", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),    

                    array("nm" => "mulaisoal", "label" => "MulaiSoal", "maxlength" => 100,
                    "jns" => "checkbox", "readonly" => false,"iddefault"=>"T",
                    "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                    "base_kolom" => "kategori", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),  
                    array("nm" => "levelsoal", "label" => "LevelSoal", "maxlength" => 100,
                    "jns" => "selcustomquery", "readonly" => false,
                    "customquery" =>   "select id,nama from m_levelsoal where isdeleted=0",
                    "base_kolom" => "nama", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),  
            array("nm" => "rasiokolom", "label" => "RasioKolom", "maxlength" => 50,
                    "jns" => "angka", "readonly" => false,
                    "customquery" => "select id,concat(kode,' - ',namalengkap) as pelanggan from m_mitrausaha where hps=0 and idtype=1",
                    "base_kolom" => "pelanggan", "base_tabel" => "m_mitrausaha",
                    "unik" => "T", "required" => "T"),

                array("nm" => "jenisurut", "label" => "Bullet", "maxlength" => 100,
                    "jns" => "selcustomquery", "readonly" => false,
                    "customquery" =>   "select id,nama from m_jenisurutan where isdeleted=0",
                    "base_kolom" => "nama", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),  

               

                array("nm" => "nourut", "label" => "Nomor Urut", "maxlength" => 100,
                    "jns" => "angka", "readonly" => false,
                    "customquery" =>   "",
                    "base_kolom" => "nama", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),
                // array("nm" => "nosoal", "label" => "Nomor Soal", "maxlength" => 100,
                //     "jns" => "angka", "readonly" => false,
                //     "customquery" =>   "",
                //     "base_kolom" => "nama", "base_tabel" => "m_yt",
                //     "unik" => "T", "required" => "T"),
                // array("nm" => "abjadsoal", "label" => "Abjad Soal", "maxlength" => 100,
                //     "jns" => "text", "readonly" => false,
                //     "customquery" =>   "",
                //     "base_kolom" => "nama", "base_tabel" => "m_yt",
                //     "unik" => "T", "required" => "T"),


                // array("nm" => "legend", "label" => "Legend", "maxlength" => 50,
                //     "jns" => "text", "readonly" => false,
                //     "customquery" => "select id,concat(kode,' - ',namalengkap) as pelanggan from m_mitrausaha where hps=0 and idtype=1",
                //     "base_kolom" => "pelanggan", "base_tabel" => "m_mitrausaha",
                //     "unik" => "T", "required" => "T"),
                array("nm" => "label", "label" => "Label", "maxlength" => 300,
                    "jns" => "text", "readonly" => false,
                    "customquery" => "select id,concat(kode,' - ',namalengkap) as pelanggan from m_mitrausaha where hps=0 and idtype=1",
                    "base_kolom" => "pelanggan", "base_tabel" => "m_mitrausaha",
                    "unik" => "T", "required" => "T"),
               
                array("nm" => "nm", "label" => "KolomTabel", "maxlength" => 100,
                    "jns" => "text", "readonly" => false,
                    "customquery" =>   "select id,jenis from dev_jenisinput where isdeleted=0",
                    "base_kolom" => "satuan", "base_tabel" => "m_yt",
                    "unik" => "Y", "required" => "T"),    
              

                array("nm" => "jns", "label" => "JnsInput", "maxlength" => 100,
                    "jns" => "selcustomquery", "readonly" => false,
                    "customquery" =>   "select id,jenis from dev_jenisinput where isdeleted=0",
                    "base_kolom" => "jenis", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "Y"),   
                 

                array("nm" => "controllercrud", "label" => "(Selcustomquerycrud) Link Crud Controller", "maxlength" => 100,
                    "jns" => "text", "readonly" => false,
                    "customquery" =>   "select id,jenis from dev_jenisinput where isdeleted=0",
                    "base_kolom" => "jenis", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),   

                array("nm" => "typedata", "label" => "TypeData", "maxlength" => 100,
                    "jns" => "selcustomquery", "readonly" => false,
                    "customquery" => "select id,type from dev_typedata where isdeleted=0",
                    "base_kolom" => "type", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),    
                array("nm" => "length", "label" => "Length", "maxlength" => 100,
                    "jns" => "text", "readonly" => false,
                    "customquery" => "select id,type from dev_typedata where isdeleted=0",
                    "base_kolom" => "type", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "Y"),   
                    array("nm" => "ket", "label" => "Keterangan", "maxlength" => 100,
                    "jns" => "text", "readonly" => false,
                    "customquery" =>   "select id,jenis from dev_jenisinput where isdeleted=0",
                    "base_kolom" => "satuan", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),    
                array("nm" => "jmlkolom", "label" => "Chekbox/Radio-Kolom", "maxlength" => 100,
                    "jns" => "number", "readonly" => false,
                    "customquery" =>   "select id,jenis from dev_jenisinput where isdeleted=0",
                    "base_kolom" => "jenis", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),    
                array("nm" => "maxbaris", "label" => "Chekbox/Radio-Baris", "maxlength" => 100,
                    "jns" => "number", "readonly" => false,
                    "customquery" =>   "select id,jenis from dev_jenisinput where isdeleted=0",
                    "base_kolom" => "jenis", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),    
                array("nm" => "ketcheckbox", "label" => "Checkbox-Ket", "maxlength" => 100,
                    "jns" => "text", "readonly" => false,
                    "customquery" =>   "select id,jenis from dev_jenisinput where isdeleted=0",
                    "base_kolom" => "jenis", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),    
                  
               
                array("nm" => "iddefault", "label" => "NilaiDefault", "maxlength" => 100,
                    "jns" => "text", "readonly" => false,
                    "customquery" => "select id,type from dev_typedata where isdeleted=0",
                    "base_kolom" => "type", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),    
                array("nm" => "customquery", "label" => "CustomQuery", "maxlength" => 400,
                    "jns" => "textarea", "readonly" => false,
                    // "jns" => "selcustomquery", "readonly" => false,
                    "customquery" => "select id,nama from m_customquery where isdeleted=0",
                    "base_kolom" => "nama", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),    
                array("nm" => "base_kolom", "label" => "BaseKolom", "maxlength" => 100,
                    "jns" => "text", "readonly" => false,
                    "customquery" => "select id,type from dev_typedata where isdeleted=0",
                    "base_kolom" => "type", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),    
                array("nm" => "source_kolom", "label" => "Source Kolom", "maxlength" => 100,
                    "jns" => "text", "readonly" => false,
                    "customquery" => "select id,type from dev_typedata where isdeleted=0",
                    "base_kolom" => "type", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),    
                array("nm" => "base_tabel", "label" => "Base Tabel", "maxlength" => 100,
                    "jns" => "text", "readonly" => false,
                    "customquery" => "select id,type from dev_typedata where isdeleted=0",
                    "base_kolom" => "type", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),    
                array("nm" => "aliastabel", "label" => "AliasTabel", "maxlength" => 100,
                    "jns" => "text", "readonly" => false,
                    "customquery" => "select id,type from dev_typedata where isdeleted=0",
                    "base_kolom" => "type", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),    
                array("nm" => "customselect", "label" => "Custom Select", "maxlength" => 100,
                    "jns" => "text", "readonly" => false,
                    "customquery" => "select id,type from dev_typedata where isdeleted=0",
                    "base_kolom" => "type", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),  
                    array("nm" => "aliasnobukti", "label" => "Alias NoBukti", "maxlength" => 100,
                    "jns" => "text", "readonly" => false,
                    "customquery" =>   "select id,jenis from dev_jenisinput where isdeleted=0",
                    "base_kolom" => "jenis", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),   
                array("nm" => "labeldepan", "label" => "LabelDepan", "maxlength" => 100,
                    "jns" => "text", "readonly" => false,
                    "customquery" => "select id,type from dev_typedata where isdeleted=0",
                    "base_kolom" => "type", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),    
                array("nm" => "labelbelakang", "label" => "LabelBelakang", "maxlength" => 100,
                    "jns" => "text", "readonly" => false,
                    "customquery" => "select id,type from dev_typedata where isdeleted=0",
                    "base_kolom" => "type", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),    
                // array("nm" => "maxlength", "label" => "Jml Digit Input", "maxlength" => 100,
                //     "jns" => "angka", "readonly" => false,
                //     "customquery" => "select id,type from dev_typedata where isdeleted=0",
                //     "base_kolom" => "type", "base_tabel" => "m_yt",
                //     "unik" => "T", "required" => "T"),    
                 
                //     array("nm" => "bataskiri", "label" => "Margin Left", "maxlength" => 100,
                //     "jns" => "angka", "readonly" => false,
                //     "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                //     "base_kolom" => "kategori", "base_tabel" => "m_yt",
                //     "unik" => "T", "required" => "T"),
                // array("nm" => "batasatas", "label" => "Margin Top", "maxlength" => 100,
                //     "jns" => "angka", "readonly" => false,
                //     "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                //     "base_kolom" => "kategori", "base_tabel" => "m_yt",
                //     "unik" => "T", "required" => "T"),
                // array("nm" => "batasbawah", "label" => "Margin Bottom", "maxlength" => 100,
                //     "jns" => "angka", "readonly" => false,
                //     "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                //     "base_kolom" => "kategori", "base_tabel" => "m_yt",
                //     "unik" => "T", "required" => "T"),
                // array("nm" => "bataskanan", "label" => "Margin Right", "maxlength" => 100,
                //     "jns" => "angka", "readonly" => false,
                //     "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                //     "base_kolom" => "kategori", "base_tabel" => "m_yt",
                //     "unik" => "T", "required" => "T"),
                // array("nm" => "ukuranfont", "label" => "Font Size", "maxlength" => 100,
                //     "jns" => "angka", "readonly" => false,
                //     "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                //     "base_kolom" => "kategori", "base_tabel" => "m_yt",
                //     "unik" => "T", "required" => "T"),  
                array("nm" => "style", "label" => "Style", "maxlength" => 400,
                    "jns" => "textarea", "readonly" => false,
                    "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                    "base_kolom" => "kategori", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),  
                array("nm" => "widthkolomtabel", "label" => "Width Kolom Tabel", "maxlength" => 400,
                    "jns" => "angka", "readonly" => false,
                    "customquery" =>   "select id,kategori from dev_kategoriform where isdeleted=0",
                    "base_kolom" => "kategori", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),  
                array("nm" => "alignkolomtabel", "label" => "AlignKolom", "maxlength" => 400,
                    "jns" => "selcustomquery", "readonly" => false,
                    "customquery" =>   "select id,nama from dev_align where isdeleted=0",
                    "base_kolom" => "nama", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "T"),  

                array("nm" => "kolom_tabelparent", "label" => "Kolom ID untuk Tabel Parent (selcustomquery), Misal idkategori nya xx", "maxlength" => 100,
                        "jns" => "text", "readonly" => false,
                        "customquery" =>   "select id,jenis from dev_jenisinput where isdeleted=0",
                        "base_kolom" => "jenis", "base_tabel" => "m_yt",
                        "unik" => "T", "required" => "T"),   
                array("nm" => "leveledit", "label" => "Level Edit", "maxlength" => 100,
                        "jns" => "checkboxgroup", "readonly" => false,
                        "customquery" =>   "select id,level from m_level where isdeleted=0 and idaplikasi='".getIdAplikasi()."'",
                        "base_kolom" => "level", "base_tabel" => "m_level",
                        "customdata" => array(
                            "jmlkolom" => 2,
                            "maxbaris" => 3,
  
                        ),
                        "unik" => "T", "required" => "T"),   
              
                
              
        );

        $this->ie_croppie = array(
            array("nm" => "judul", "label" => "Judul (Upload Foto)", "maxlength" => 100,
            "jns" => "text", "readonly" => false,
            "customquery" =>   "",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "Y"),

            array("nm" => "tipe", "label" => "Tipe (CropFoto)", "maxlength" => 100,
            "jns" => "text", "readonly" => false,
            "customquery" =>   "",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "Y"),

            array("nm" => "catatan", "label" => "Catatan", "maxlength" => 100,
            "jns" => "text", "readonly" => false,
            "customquery" =>   "",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "T"),

            array("nm" => "folderimage", "label" => "Folder Image (assets/images)", "maxlength" => 100,
            "jns" => "text", "readonly" => false,
            "customquery" =>   "",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "Y"),
            array("nm" => "image_id", "label" => "Image ID (showpreview2)", "maxlength" => 100,
            "jns" => "text", "readonly" => false,"iddefault"=>"showpreview2",
            "customquery" =>   "",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"),

            array("nm" => "camera", "label" => "Camera (true)", "maxlength" => 100,
            "jns" => "selcustomquery", "readonly" => false,
            "customquery" =>   "select id,nama from m_yatidak where isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "Y"),
            array("nm" => "div_id", "label" => "Div ID (uploadprofil2)", "maxlength" => 100,
            "jns" => "text", "readonly" => false,
            "customquery" =>   "select id,nama from m_yatidak where isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "Y"),
            array("nm" => "input_id", "label" => "Input ID (uploadimage)", "maxlength" => 100,
            "jns" => "text", "readonly" => false,
            "customquery" =>   "select id,nama from m_yatidak where isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "Y"),
            array("nm" => "imagebase64", "label" => "Imagebase64 (imagebase64)", "maxlength" => 100,
            "jns" => "text", "readonly" => false,"iddefault"=>"imagebase64",
            "customquery" =>   "select id,nama from m_yatidak where isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "Y"),
            array("nm" => "btnupload", "label" => "Button Upload (btnupload2)", "maxlength" => 100,
            "jns" => "text", "readonly" => false,"iddefault"=>"btnupload2",
            "customquery" =>   "select id,nama from m_yatidak where isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "Y"),
            array("nm" => "formupload", "label" => "Form Upload (formcinta)", "maxlength" => 100,
            "jns" => "text", "readonly" => false,"iddefault"=>"btnupload2",
            "customquery" =>   "select id,nama from m_yatidak where isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "Y"),
            array("nm" => "type", "label" => "Type (square,circle)", "maxlength" => 100,
            "jns" => "text", "readonly" => false,"iddefault"=>"square",
            "customquery" =>   "select id,nama from m_yatidak where isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "T"),
            array("nm" => "viewport_width", "label" => "Viewport (width)", "maxlength" => 100,
            "jns" => "number", "readonly" => false,"iddefault"=>"",
            "customquery" =>   "select id,nama from m_yatidak where isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "T"),
            array("nm" => "viewport_height", "label" => "Viewport (height)", "maxlength" => 100,
            "jns" => "number", "readonly" => false,"iddefault"=>"",
            "customquery" =>   "select id,nama from m_yatidak where isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "T"),
            array("nm" => "boundary_width", "label" => "Boundary (width)", "maxlength" => 100,
            "jns" => "number", "readonly" => false,"iddefault"=>"",
            "customquery" =>   "select id,nama from m_yatidak where isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "T"),
            array("nm" => "boundary_height", "label" => "Boundary (height)", "maxlength" => 100,
            "jns" => "number", "readonly" => false,"iddefault"=>"",
            "customquery" =>   "select id,nama from m_yatidak where isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "T"),
            array("nm" => "control", "label" => "Control (\$hs.'/'.\$controller)", "maxlength" => 100,
            "jns" => "text", "readonly" => false,"iddefault"=>"",
            "customquery" =>   "select id,nama from m_yatidak where isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "T"),
            array("nm" => "modal_id", "label" => "Modal Id (modalcroppie2)", "maxlength" => 100,
            "jns" => "text", "readonly" => false,"iddefault"=>"modalcroppie2",
            "customquery" =>   "select id,nama from m_yatidak where isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "T"),
            array("nm" => "modal_body", "label" => "Modal Body (modal_body2)", "maxlength" => 100,
            "jns" => "text", "readonly" => false,"iddefault"=>"modal_body2",
            "customquery" =>   "select id,nama from m_yatidak where isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "T"),
 


        );

        $this->ie_link = array(
            array("nm" => "id_formparent", "label" => "Form Parent", "maxlength" => 100,
            "jns" => "selcustomquery", "readonly" => false,
            "customquery" =>   "select id,judul as nama from t_buatform where isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "T"),

            // array("nm" => "id_formchild", "label" => "Form Child", "maxlength" => 100,
            // "jns" => "selcustomquery", "readonly" => false,
            // "customquery" =>   "select id,judul as nama from t_buatform where isdeleted=0",
            // "base_kolom" => "nama", "base_tabel" => "m_yt",
            // "unik" => "T", "required" => "T"),

            array("nm" => "session_master", "label" => "Nama Session", "maxlength" => 100,
            "jns" => "text", "readonly" => false,
            "customquery" =>   "",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"),

           
           
        );

        $this->ie_linkjoin = array(
            array("nm" => "temp_id_joinform", "label" => "Join To Form", "maxlength" => 100,
            "jns" => "selcustomquery", "readonly" => false,
            "customquery" =>   "select temp_id as id,judul as nama from t_buatform where isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "T"),

            

            array("nm" => "session_master", "label" => "Nama Session", "maxlength" => 100,
            "jns" => "text", "readonly" => false,
            "customquery" =>   "",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"),

           
           
        );
    }

    public function getTypeData(){
        $jenisinput = $this->input->post("jenisinput");
        $cek = $this->db->query("select typedata,maxlength from dev_jenisinput where jenis='$jenisinput'")->row_array();

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($cek));


    }
    public function getBaseAndAlias(){
        $customquery = $this->input->post("customquery");
        $temp_id = $this->input->post("temp_id");

        $cek        = $this->db->query("select base_kolom from m_customquery where id='$customquery'")->row_array();
        // echo $this->db->last_query();
        $base_kolom = $cek["base_kolom"];
        
        //cek jumlah customquery 
        $jj = $this->db->query("select * from t_buatformdetrow where customquery<>'' and temp_id=$temp_id")->num_rows();
        $index = $jj + 2;
        $indexAbjad = indexAbjad();
        $alias = strtolower($indexAbjad[$index]);

        $hasil = array("base_kolom"=>$base_kolom,"alias"=>$alias);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));


    }

    public function yttampil()
    {

        $id = $this->input->post("id");
        $yt = $this->input->post("yt");
        $tampil = $this->input->post("tampil");
        $balikyt = ($yt=="Y") ? "T" : "Y";
        $this->db->query("update t_buatformdetrow set $tampil='$balikyt' where id=$id");

        $hasil = array("Sukses"=>"Y","Pesan"=>"Berhasil");
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function yttampiltabel()
    {

        $id = $this->input->post("id");
        $yt = $this->input->post("yt");
        $balikyt = ($yt=="Y") ? "T" : "Y";
        $this->db->query("update t_buatformdetrow set yttampiltabel='$balikyt' where id=$id");

        $hasil = array("Sukses"=>"Y","Pesan"=>"Berhasil");
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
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
            "assets/js/app/tabel/tabel" . $this->things . ".js?version=".$this->lastversion,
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
        $hasil         = $this->Model_buatform->savemaster($master, $items,$mode);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }

    public function loadform(){
        $temp_id = $this->input->post("temp_id");
        $tabelmaster = $this->master["tabel"];
        $tabeldet = $this->master["tabeldet"];
        $tabeldetrow = $this->master["tabeldetrow"];

        // $sendcontent = tampilForm("",$temp_id,$tabelmaster,$tabeldet,$tabeldetrow,"developer","","");
        // echo $sendcontent;
    }

  

    public function savedetail()
    {
        $master        = $this->master;
        $items         = ($this->input->post("tabelsimpan")=="t_buatformdetrow") ? $this->ie_detailrow : $this->ie_detail;
        // $items         = $this->ie_detail;
        $hasil         = $this->Model_buatform->savedetail($master, $items);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }
    public function savedetailsub()
    {
        $master        = $this->master;

        $items         = $this->ie_detailrow ;
        $queryKakak = "select id,label as text from t_buatformdetrow where isdeleted=0 and jns='selcustomquery' ";
        $tambahParent = array("nm" => "idparentcustomquery", "label" => "Parent Select", "maxlength" => 400,
                                "jns" => "selcustomquery", "readonly" => false,
                                "customquery" =>   $queryKakak,
                                "base_kolom" => "text", "base_tabel" => "m_yt",
                                "unik" => "T", "required" => "T");

        $items[] = $tambahParent;

        
        // $items         = $this->ie_detail;
        $hasil         = $this->Model_buatform->savedetailsub($master, $items);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }
    public function savedetailsubcroppie()
    {
        $master        = $this->master;

        $items         = $this->ie_croppie ;
       

        
        // $items         = $this->ie_detail;
        $hasil         = $this->Model_buatform->savedetailsubcroppie($master, $items);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }
    public function savedetaillinkform()
    {
        $master        = $this->master;

        $items         = $this->ie_link ;
       

        
        // $items         = $this->ie_detail;
        $hasil         = $this->Model_buatform->savedetaillinkform($master, $items);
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
        $tabelMasterSession = $master["tabel"];
        $tabelDetSession = $master["tabeldet"];
        $this->session->set_userdata("$tabelMasterSession","Ready");
        $this->session->set_userdata("$tabelDetSession","Ready");

      

        $this->session->set_userdata(
            array("menuaktif" => $master["menuparent"], //khusus home tampilkan
                "submenuaktif" => $master["menu"], //khusus home tampilkan
                "judul" => $judul . ' | ' . $kopjudul)
        );

        $temp_id = $this->uri->segment(4);
        $data["temp_id"] = $temp_id;
        $tabel = $master["tabel"];
        $tabeldetail = $master["tabeldet"];

        
        $action = "add";
        $status = "O";
        $statusadddetail = "T";
        $iddivisiinput = "";
        $tanggalbukti  = date("d/m/Y");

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
       
      
        $enable = "Y";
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
            "assets/js/app/tabel/tabel" . $this->things . "Det.js?version=".$this->lastversion,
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
        // echo "divisi aktif $iddivisiaktif";
        // echo "<br>";
        // echo "divisi input $iddivisiinput";

        // if($iddivisiinput==""){
        //     $aksesok = true;
        // }elseif($iddivisiaktif == $iddivisiinput){
        //     $aksesok = true;
        // }else{
        //     $aksesok = false;
        // }

        // $this->load->view("global/header_menu", $data);


        // if ($otority && $aksesok) {
        //     $this->load->view($this->folderview . "/contentinput");
        //     $this->load->view('global/modalscope');
        //     $this->load->view("global/modalwidth");
        // } else {
        //     $this->load->view("global/forbidden");
        // }
        // $this->load->view("global/footer");


        $otority = cekOtority($this->scope);
        $this->load->view("global/header_menu",$data);

        if($otority){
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
        $this->Model_buatform->set_variable($tabel, $column_order, $column_search, $order);
        $list = $this->Model_buatform->get_datatables();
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
            //"tampilkolom" => array("#", "Action", "Nobukti", "Tanggal", "Keterangan", "Total","PPN","Grandtotal", "Status"),
            //"tampilkolom" => array("#", "Action", "Nobukti", "Tanggal","Pelanggan", "Keterangan", "Total","PPN","Grandtotal","Bayar","Sdh Bayar","Blm Bayar", "Status"),
            $id = $dt->id;
            $temp_id = $dt->temp_id;
            $no++;
            $row = array();
            $status = $dt->status;
                     
          
            // "tampilkolom" => array("#","Action" ,"Kode","Nama","Type","Merk","Satuan","Kategori","Kelompok","Pelanggan","Harga Beli","PPN"),

            $href =  base_url()."Tools/exportbuatform/".$temp_id;
            $row[] = $no;
            $row[] = "<div class='btn-group' >
                        <button data-temp_id='$temp_id' data-id='$id' data-toggle='tooltip' title='Edit'
                        class='btn btn-primary btn-xs $edtbtntransaksi'>
                        <i class='fa fa-edit fa-md'></i>
                        </button>

                        <a  href='$href'  class='btn btn-success btn-md'><i class='fa fa-download'></i> Download</a>

                        <button  data-item='$dt->nobukti' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                        class='btn btn-danger btn-xs $hpsbtn'>
                        <i class='fa fa-trash fa-md'></i>
                        </button>
                    </div>";

            $row[] = $dt->nobukti;
            $row[] = $dt->judul;
            $row[] = $dt->namatabel;
            $row[] = $dt->status;
            $row[] = $dt->useri;
            $row[] = $dt->created;

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_buatform->count_all(),
            "recordsFiltered" => $this->Model_buatform->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    public function retur(){

        $temp_id = $this->input->post("temp_id");
        $this->db->trans_begin();
       // $temp_id = "1140";
        //1. Buat Bukti Retur 
        //2. Buat function explore_retur 
        //3. tabel temporary :
             //tabel t_returpembelian -> duplicate from t_pembelian
             //tabel t_returpembeliandet -> duplicate from t_pembeliandet
        $Pesan = "Berhasil";
        $Sukses = "T";     
         
        $dtbukti = $this->db->query("select * from t_buatform where temp_id=$temp_id")->row_array();
        $nobuktijual = $dtbukti["nobukti"];
       // echo $nobukti;
        $pj           = strlen($nobuktijual);
        $potong       = substr($nobuktijual,2,$pj);
        $nobuktiretur = "RJ".$potong;
        if($nobuktiretur==$nobuktijual){
            $nobuktiretur = $nobuktijual."-1";
        }
        $new_temp_id  = "";
        

        $cek = $this->db->query("select * from t_returbuatform where isdeleted=0 and status='O'")->num_rows();
        if($cek>0){
            $Sukses = "T";
            $Pesan  = "Masih Ada Bukti Retur Status O";
        }else{
            //proses duplikasi 
          //  echo "masuk sini";
            $dtmasterduplikat = $dtbukti;
            $new_temp_id  = cek_id();
            unset($dtmasterduplikat["temp_id"]);
            unset($dtmasterduplikat["tglinvoice"]);
            unset($dtmasterduplikat["created"]);
            unset($dtmasterduplikat["num"]);
            unset($dtmasterduplikat["useri"]);
            unset($dtmasterduplikat["nobukti"]);
            unset($dtmasterduplikat["nobuktiexport"]);
            unset($dtmasterduplikat["nobuktiretur"]);
            unset($dtmasterduplikat["id"]);
            unset($dtmasterduplikat["status"]);
            $dtmasterduplikat["nobukti"]      = $nobuktiretur;
            $dtmasterduplikat["status"]       = "O";
            $dtmasterduplikat["nobuktijual"]  = $nobuktijual;
            $dtmasterduplikat["temp_id"]      = $new_temp_id;
            $dtmasterduplikat["temp_idjual"]  = $temp_id;
            $dtmasterduplikat["tglinvoice"]   = date("Y-m-d");
            $dtmasterduplikat["created"] = date("Y-m-d H:i:s");
            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from t_buatform where isdeleted=0")->row_array();
            $dtmasterduplikat["num"]        = $k["maxnum"]; //nnati tidak perlu diubah
            $dtmasterduplikat["useri"]      = $this->session->userdata("username"); 

            $this->db->set('id', 'UUID()', FALSE);
            $this->db->insert("t_returbuatform",$dtmasterduplikat);

            $detail = $this->db->query("select * from t_buatformdet where temp_id=$temp_id")->result_array();
            foreach($detail as $d){
              //  echo "masuk detail";
                unset($d["temp_id"]);
                unset($d["created"]);
                unset($d["deleted"]);
                unset($d["id"]);
                $d["temp_id"] = $new_temp_id;
                $d["created"] = date("Y-m-d H:i:s");
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("t_returbuatformdet",$d);
            }

            $Sukses = "Y";
            $Pesan  = "Berhasil";

        }

        //cek apakah bukti tersebut sedang diretur atau pernah diretur. 

        // proses duplikasi data :
        // 

        //ambil 2 angka didepan    

        //buat nobukti retur RB (Retur Beli)
        //ambil temp_id 
        //jika hapus -> maka -> update t_pembeliandet menjadi isdeleted=0
        //kalkulasi total -> 
        //saat posting retur -> 
           //kembalikan semua pembelian dijurnal balik.0 
           //nobukti proses retur -> 
        //kemudian jurnal ulang sesuai inputan yang ada di retur . 
        //gunakan nobukti pembelian 
        //status pembelian yang sudah diretur -> Status Menjadi R 
        //Input bukti pembelian BAru dengan nama = RBxxxxxxx ( xxxxxx => adalah nobukti pembelian yang diretur)

        //PROSES log nya 

        $this->db->trans_commit();

        $hasil         =  array("Sukses"=>$Sukses,"Pesan"=>$Pesan,"temp_idretur"=>$new_temp_id);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));

    }

    function cetaksj(){
        $temp_id = $this->uri->segment(4);
        $master = $this->db->query("select a.*,concat(b.kode,' - ',b.nama) as pelanggan,
                                   d.bayar
                                   from t_buatform a 
                                   left join m_pelanggan b 
                                   on a.idpelanggan = b.id
                                   left join divisi c 
                                   on a.iddivisi = c.id
                                   left join m_bayar d 
                                   on a.idbayar=d.id
                                   where a.temp_id=$temp_id")->row_array();

        $detail = $this->db->query("select a.*,b.satuan,c.kode as kode,c.nama as namabarang,concat(c.kode,' - ',c.nama) as barang from 
                                    t_buatformdet a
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
                                   from t_buatform a 
                                   left join m_pelanggan b 
                                   on a.idpelanggan = b.id
                                   left join divisi c 
                                   on a.iddivisi = c.id
                                   left join m_bayar d 
                                   on a.idbayar=d.id
                                   where a.temp_id=$temp_id")->row_array();

        $detail = $this->db->query("select a.*,b.satuan,c.kode as kode,c.nama as namabarang,concat(c.kode,' - ',c.nama) as barang from 
                                    t_buatformdet a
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
        $this->session->set_userdata("tglinvoice",$master["tglinvoice"]);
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
        $this->Model_buatform->set_variableDet($tabelDet, $column_orderDet, $column_searchDet, $orderDet,$temp_id);
        $list = $this->Model_buatform->get_datatablesDet();
        $data = array();
        $no = $_POST['start'];
        $master = $this->master;
        $edtbtn = $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "Y";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "Y";

        foreach ($list as $dt) {
            $id = $dt->id;
            $idparent = $dt->id;
            $no++;
            $row = array();
            $jenisbaris = $dt->jenisbaris;
            if($jenisbaris=="Tabel"){
                $classadd = "addkolomtabelsub";
            }else{
                $classadd = "adddetailsub";
            }
          
            $row[] = $no;
            $row[] = "<div class='btn-group' >
                        <button  data-id='$id' data-sub='2' data-toggle='tooltip' title='Add Kolom'
                            class='btn btn-success btn-xs $classadd' >
                            <i class='fa fa-plus fa-md'></i>
                        </button>

                        <button  data-id='$id' data-sub='2' data-toggle='tooltip' title='Copy Row'
                            class='btn btn-warning btn-xs copygroup' >
                            <i class='fa fa-copy fa-md'></i>
                        </button>

                        <button  data-id='$id' data-toggle='tooltip' title='Edit'
                            class='btn btn-primary btn-xs editdetail' >
                            <i class='fa fa-edit fa-md'></i>
                        </button>

                        <button  data-temp_id='$temp_id' data-item='' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                            class='btn btn-danger btn-xs hapusdetail'>
                            <i class='fa fa-trash fa-md'></i>
                        </button>
                        
                    </div>";
                  
            if($jenisbaris=="Row"){
                $indi = "success";
            }elseif($jenisbaris=="Label"){
                $indi = "info";
            }elseif($jenisbaris=="Tabel"){
                $indi = "danger";
            }        
            $row[] = $dt->label."<button class='btn btn-$indi btn-xs'>".$dt->jenisbaris."</button>";
            $row[] ="<button class='btn btn-warning btn-xs'>".$dt->nourut."</button>" ;  //nourut
            $row[] = $dt->jenisbaris; //komponen
            $row[] = "";//alias //komponen
            // $row[] = ""; //legend
            $row[] = $dt->label; //label
            $row[] = ""; //namakolom
            $row[] = ""; // Jml Kolom
            $row[] = ""; //Jenis
            $row[] = ""; //Type data
            $row[] = ""; //length
            $row[] = ""; //punyasub
            $row[] = ""; //Nilai Default
            $row[] = ""; //Query
            $row[] = ""; //basekolom
            $row[] = ""; //basetabel
            $row[] = ""; //label tambahan
            // $row[] = ""; //Jml Digit Input
            $row[] = ""; // Unik
            $row[] = ""; //Required
            $row[] = ""; //ReadOnly
            $row[] = ""; //Margin Left
            $row[] = ""; //Margin Top
            $row[] = ""; //Margin Bottom
            $row[] = ""; //Margin Right
            $row[] = ""; //Font Size
            $row[] = ""; //Ditampilkan

            $data[] = $row;

            $detsub1 = $this->db->query("select * from t_buatformdetrow where idparent=$idparent and isdeleted=0 order by nourut asc ")->result();
            // echo $this->db->last_query();
            foreach($detsub1 as $dt2){
                $row2 = array();
                $iddet = $dt2->id;

                $jns = $dt2->jns;
                if($jns=="croppie"){
                    $discroppie = "";
                }else{
                    $discroppie = "disabled";

                }
                
          
                $row2[] = "";
                $row2[] = "<div class='btn-group' >
                            <button  data-id='$iddet' data-idparent='$idparent' data-toggle='tooltip' title='Edit' data-sub='2'
                                class='btn btn-primary btn-xs editdetailsub' >
                                <i class='fa fa-edit fa-md'></i>
                            </button>

                            <button $discroppie  data-id='$iddet' data-temp_id='$temp_id' data-sub='2' data-toggle='tooltip' title='Croppie Setting'
                            class='btn btn-warning btn-xs croppiesetting' >
                            <i class='fa fa-user fa-md'></i>

                            <button   data-id='$iddet' data-temp_id='$temp_id' data-sub='2' data-toggle='tooltip' title='Pilih Form Parent(Master) dari Form Ini (sebagai Detail)'
                            class='btn btn-success btn-xs linksetting' >
                            <i class='fa fa-link fa-md'></i>

                            <button   data-id='$iddet' data-temp_id='$temp_id' data-sub='2' data-toggle='tooltip' title='Join Tabel/Join Form CRUD'
                            class='btn btn-info btn-xs linkjointabel' >
                            <i class='fa fa-external-link-alt fa-md'></i>

                            <button  data-id='$iddet' data-temp_id='$temp_id' data-sub='2' data-toggle='tooltip' title='Copy Colomn'
                            class='btn btn-warning btn-xs copygroupsub' >
                            <i class='fa fa-copy fa-md'></i>
                        </button>

                            <button  data-temp_id='$temp_id' data-item='' data-id='$iddet' data-toggle='tooltip' title='Hapus'
                                class='btn btn-danger btn-xs hapusdetailsub'>
                                <i class='fa fa-trash fa-md'></i>
                            </button>
                        </div>";

                $check = "<button class='btn btn-success btn-xs'><i class='fa fa-check'></i></button>";
                $nocheck = "<button class='btn btn-danger btn-xs'><i class='fa fa-times'></i></button>";

                $nosoal      = $dt2->nosoal;
                if($nosoal == "0" ){
                    $nosoal = "";
                }else{
                    $nosoal = "$nosoal .";
                }

                $abjadsoal  = $dt2->abjadsoal;

                if($abjadsoal == "" ){
                   $abjadsoal = "";
                }else{
                    $abjadsoal = $abjadsoal;
                }
                
                if($abjadsoal!="" || $nosoal!=""){
                    $showurut = $nosoal."".$abjadsoal.".";
                }else{
                    $showurut = "";
                }



                // $row2[] = "&nbsp&nbsp**Lv".$dt2->levelsub." - ".$showurut." ".$dt2->label;
                

                $yttampil      = $dt2->yttampil;
                $yttampiltabel = $dt2->yttampiltabel;
                $yttampilexcel = $dt2->yttampilexcel;
                $yttampilpdf = $dt2->yttampilpdf;
                $yttampilfilter = $dt2->yttampilfilter;
                $ytnobukti = $dt2->ytnobukti;
                $ytunik = $dt2->unik;
                $ytrequired = $dt2->required;
                $ytreadonly = $dt2->readonly;

                if($yttampil=="Y"){
                    $btnyttampil = "<button data-id='$iddet' data-yt='$yttampil' data-tampil='yttampil' class='btn btn-success btn-xs yttampil'>I</button>";
                }else{
                    $btnyttampil = "<button data-id='$iddet' data-yt='$yttampil' data-tampil='yttampil' class='btn btn-danger btn-xs yttampil'>I</button>";
                }

                if($ytnobukti=="Y"){
                    $btnytnobukti = "<button data-id='$iddet' data-yt='$ytnobukti' data-tampil='ytnobukti' class='btn btn-success btn-xs yttampil'>N</button>";
                }else{
                    $btnytnobukti = "<button data-id='$iddet' data-yt='$ytnobukti' data-tampil='ytnobukti' class='btn btn-danger btn-xs yttampil'>N</button>";
                }

                if($yttampiltabel=="Y"){
                    $btnyttampiltabel = "<button data-id='$iddet' data-yt='$yttampiltabel' data-tampil='yttampiltabel' class='btn btn-success btn-xs yttampil'>T</button>";
                }else{
                    $btnyttampiltabel = "<button data-id='$iddet' data-yt='$yttampiltabel' data-tampil='yttampiltabel' class='btn btn-danger btn-xs yttampil'>T</button>";
                }

                if($yttampilexcel=="Y"){
                    $btnyttampilexcel = "<button data-id='$iddet' data-yt='$yttampilexcel' data-tampil='yttampilexcel' class='btn btn-success btn-xs yttampil'>E</button>";
                }else{
                    $btnyttampilexcel = "<button data-id='$iddet' data-yt='$yttampilexcel' data-tampil='yttampilexcel' class='btn btn-danger btn-xs yttampil'>E</button>";
                }

                if($yttampilpdf=="Y"){
                    $btnyttampilpdf = "<button data-id='$iddet' data-yt='$yttampilpdf' data-tampil='yttampilpdf' class='btn btn-success btn-xs yttampil'>P</button>";
                }else{
                    $btnyttampilpdf = "<button data-id='$iddet' data-yt='$yttampilpdf' data-tampil='yttampilpdf' class='btn btn-danger btn-xs yttampil'>P</button>";
                }

                if($yttampilfilter=="Y"){
                    $btnyttampilfilter = "<button data-id='$iddet' data-toggle='tooltip' title='Jangan Lupa Set Session Form Parent nya' data-yt='$yttampilfilter' data-tampil='yttampilfilter' class='btn btn-success btn-xs yttampil'>F</button>";
                }else{
                    $btnyttampilfilter = "<button data-id='$iddet' data-yt='$yttampilfilter' data-tampil='yttampilfilter' class='btn btn-danger btn-xs yttampil'>F</button>";
                }

                if($ytunik=="Y"){
                    $btnunik = "<button data-id='$iddet' data-yt='$ytunik' data-tampil='unik' class='btn btn-success btn-xs yttampil'>U</button>";
                }else{
                    $btnunik = "<button data-id='$iddet' data-yt='$ytunik' data-tampil='unik' class='btn btn-danger btn-xs yttampil'>U</button>";
                }

                if($ytrequired=="Y"){
                    $btnrequired = "<button data-id='$iddet' data-yt='$ytrequired' data-tampil='required' class='btn btn-success btn-xs yttampil'>R</button>";
                }else{
                    $btnrequired = "<button data-id='$iddet' data-yt='$ytrequired' data-tampil='required' class='btn btn-danger btn-xs yttampil'>R</button>";
                }

                if($ytreadonly=="Y"){
                    $btnreadonly = "<button data-id='$iddet' data-yt='$ytreadonly' data-tampil='readonly' class='btn btn-success btn-xs yttampil'>RO</button>";
                }else{
                    $btnreadonly = "<button data-id='$iddet' data-yt='$ytreadonly' data-tampil='readonly' class='btn btn-danger btn-xs yttampil'>RO</button>";
                }



                $indbtn = "<div class='btn-group'>$btnyttampil $btnyttampiltabel $btnyttampilexcel $btnyttampilpdf $btnyttampilfilter $btnunik $btnrequired $btnreadonly $btnytnobukti</div>";

                $customquery = $dt2->customquery;
                $aliastabel = $dt2->aliastabel;

                if($customquery!="" && $aliastabel==""){
                    $aliastabel = "<button data-id='' data-yt='' class='btn btn-danger btn-xs '>?</button>";
                }else{
                    if($dt2->aliastabel==""){
                        $aliastabel = "";
                     }else{
                        $aliastabel = "<button data-id='' data-yt='' class='btn btn-success btn-xs '>".$dt2->aliastabel."</button>";
                     }

                }

                


                $row2[] = $indbtn;  //nourut

                $row2[] = $dt2->label;
                $row2[] = $dt2->nourut;  //nourut

                $row2[] = $aliastabel;  //alias
                // $row2[] = "Column"; //komponen
                // $row2[] = $dt2->legend; //label

               


                $row2[] = $dt2->label; //label
                $row2[] = $dt2->nm; //namakolom
                $row2[] = $dt2->rasiokolom; // Jml Kolom
                $row2[] = $dt2->jns; //Jenis
                $row2[] = $dt2->typedata; //Type data
                $row2[] = $dt2->length; //length
                $row2[] = ($dt2->ytsub=="Y") ? $check : $nocheck; //punyasub
                $row2[] = $dt2->iddefault; //Nilai Default
                $row2[] = $dt2->customquery; //Query
                $row2[] = $dt2->base_kolom; //basekolom
                $row2[] = $dt2->base_tabel; //basetabel
                $row2[] = $dt2->labelbelakang; //label tambahan
                // $row2[] = $dt2->maxlength; //Jml Digit Input
                
                $row2[] = ($dt2->unik=="Y") ? $check : $nocheck; // Unik
                $row2[] = ($dt2->required=="Y") ? $check : $nocheck;  //Required
                $row2[] = ($dt2->readonly=="Y") ? $check : $nocheck; //ReadOnly
                $row2[] = $dt2->bataskiri; //Margin Left
                $row2[] = $dt2->batasatas; //Margin Top
                $row2[] = $dt2->batasbawah; //Margin Bottom
                $row2[] = $dt2->bataskanan; //Margin Right
                $row2[] = $dt2->ukuranfont; //Font Size
                $row2[] = ($dt2->yttampil=="Y") ? $check : $nocheck;//Font Size
    
                $data[] = $row2;
            }


           

           
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_buatform->count_allDet(),
            "recordsFiltered" => $this->Model_buatform->count_filteredDet(),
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
        $data['items'] = $this->ie_master;
        // print_r($this->ie_items);
        return $this->load->view($this->folderview . '/ieM7', $data);
    }

    public function iEAddDetail()
    {
        $action          = $this->input->post('action');
        $data['act']     = $action;
        $data['master']  = $this->master;
        $temp_id         = $this->input->post("temp_id");
        $tabel           = $this->tabel;

        $master = $this->master;
        $tabelDetSession = $master["tabeldet"];
        $this->session->set_userdata("$tabelDetSession","Ready");

        


        $data['items']   = $this->ie_detail;
        $data["temp_id"] = $this->input->post("temp_id");
        return $this->load->view($this->folderview . '/iEAddDetail', $data);
    }
    public function iEAddDetailSub()
    {
        $action          = $this->input->post('action');
        $sub             = $this->input->post('sub');
        $data['act']     = $action;
        $data['sub']     = $sub;
        $data['master']  = $this->master;
        $temp_id         = $this->input->post("temp_id");
        $tabel           = $this->tabel;

        $master = $this->master;
        $tabelDetSession = $master["tabeldetrow"];
        $this->session->set_userdata("$tabelDetSession","Ready");
        $ie_items = $this->ie_detailrow;

        if($action=="edit"){
            $id = $this->input->post("id");
            $kond = "and id<>$id";
        }else{
            $kond = "";
        }

        $queryKakak = "select id,label as text from t_buatformdetrow where isdeleted=0 and jns='selcustomquery' and temp_id=$temp_id $kond";
        $tambahParent = array("nm" => "idparentcustomquery", "label" => "Parent Select", "maxlength" => 400,
                                "jns" => "selcustomquery", "readonly" => false,
                                "customquery" =>   $queryKakak,
                                "base_kolom" => "text", "base_tabel" => "m_yt",
                                "unik" => "T", "required" => "T");

        $ie_items[] = $tambahParent;



        if($action=="edit"){
            $tambah =   array("nm" => "idparent", "label" => "ID Parent", "maxlength" => 400,
                            "jns" => "selcustomquery", "readonly" => false,
                            "customquery" =>   "SELECT id,CONCAT(nourut,'-',label) AS nama FROM t_buatformdet WHERE isdeleted=0 ",
                            "base_kolom" => "nama", "base_tabel" => "m_yt",
                            "unik" => "T", "required" => "T");

            $ie_items[] = $tambah;
        }
        
        
        


        $data['items']   = $ie_items;
        $data["temp_id"] = $this->input->post("temp_id");
        if($action=="add"){
            $data["idparent"] = $this->input->post("idparent");
        }
        
        $data["tabelsimpan"] = "";
       
        return $this->load->view($this->folderview . '/iEAddDetailSub', $data);
    }

    public function ieAddCroppie()
    {
        $action          = $this->input->post('action');
        $sub             = $this->input->post('sub');
        $data['act']     = $action;
        $data['sub']     = $sub;
        $data['master']  = $this->master;
        $temp_id         = $this->input->post("temp_id");
        $tabel           = $this->tabel;

        $master = $this->master;
        $tabelDetSession = $master["tabeldetrow"];
        $this->session->set_userdata("$tabelDetSession","Ready");
        $ie_croppie = $this->ie_croppie;

        if($action=="edit"){
            $id = $this->input->post("id");
            $kond = "and id<>$id";
        }else{
            $kond = "";
        }



        $data['items']   = $ie_croppie;
        $data["temp_id"] = $this->input->post("temp_id");
        if($action=="add"){
            $data["idparent"] = $this->input->post("idparent");
        }
        
        $data["tabelsimpan"] = "";
       
        return $this->load->view($this->folderview . '/iEAddCroppie', $data);
    }

    public function ieLinkSetting()
    {
        $action          = $this->input->post('action');
        $sub             = $this->input->post('sub');
        $data['act']     = $action;
        $data['sub']     = $sub;
        $data['master']  = $this->master;
        $temp_id         = $this->input->post("temp_id");
        $tabel           = $this->tabel;

        $master = $this->master;
        $tabelDetSession = $master["tabeldetrow"];
        $this->session->set_userdata("$tabelDetSession","Ready");
        $ie_link = $this->ie_link;

        if($action=="edit"){
            $id = $this->input->post("id");
            $kond = "and id<>$id";
        }else{
            $kond = "";
        }

        $data['items']   = $ie_link;
        $data["temp_id"] = $this->input->post("temp_id");
        if($action=="add"){
            $data["idparent"] = $this->input->post("idparent");
        }
        
        $data["tabelsimpan"] = "";
       
        return $this->load->view($this->folderview . '/ieLinkSetting', $data);
    }
    public function ieLinkJoin()
    {
        $action          = $this->input->post('action');
        $sub             = $this->input->post('sub');
        $data['act']     = $action;
        $data['sub']     = $sub;
        $data['master']  = $this->master;
        $temp_id         = $this->input->post("temp_id");
        $tabel           = $this->tabel;

        $master = $this->master;
        $tabelDetSession = $master["tabeldetrow"];
        $this->session->set_userdata("$tabelDetSession","Ready");
        $ie_linkjoin = $this->ie_linkjoin;

        if($action=="edit"){
            $id = $this->input->post("id");
            $kond = "and id<>$id";
        }else{
            $kond = "";
        }

        $data['items']   = $ie_linkjoin;
        $data["temp_id"] = $this->input->post("temp_id");
        if($action=="add"){
            $data["idparent"] = $this->input->post("idparent");
        }
        
        $data["tabelsimpan"] = "";
       
        return $this->load->view($this->folderview . '/ieLinkJoin', $data);
    }

    public function iEAddKolomSub()
    {
        $action          = $this->input->post('action');
        $sub             = $this->input->post('sub');
        $data['act']     = $action;
        $data['sub']     = $sub;
        $data['master']  = $this->master;
        $temp_id         = $this->input->post("temp_id");
        $tabel           = $this->tabel;

        $master = $this->master;
        $tabelDetSession = $master["tabeldetrow"];
        $this->session->set_userdata("$tabelDetSession","Ready");

        


        $data['items']   = $this->ie_detailrow;
        $data["temp_id"] = $this->input->post("temp_id");
        $data["idparent"] = $this->input->post("idparent");
        $data["tabelsimpan"] = "";
       
        return $this->load->view($this->folderview . '/iEAddKolomSub', $data);
    }

    

    public function loadsatuan(){
        $idbarang = $this->input->post("idbarang");
        $temp_id  = $this->input->post("temp_id");
      
        $c2 = $this->db->query("select a.idpelanggan from t_buatform a 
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

        $hasil = $this->Model_buatform->savehargabeli();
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
        $data["rec"] = $this->db->query("select * from m_buatform where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/setpelanggan', $data);
    }

    public function saveM7()
    {
        $master = $this->master;

        $items = $this->ie_items;
        $queryKakak = "select id,label as text from t_buatformdetrow where isdeleted=0 and jns='selcustomquery' ";
        $tambahParent = array("nm" => "idparentcustomquery", "label" => "Parent Select", "maxlength" => 400,
                                "jns" => "selcustomquery", "readonly" => false,
                                "customquery" =>   $queryKakak,
                                "base_kolom" => "text", "base_tabel" => "m_yt",
                                "unik" => "T", "required" => "T");

        $items[] = $tambahParent;


        
        $hasil = $this->Model_buatform->saveM7($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_buatform->saveAkses();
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
        $hasil = $this->Model_buatform->hpsM7($tabelmaster, $syarathapus, $id);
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
        $hasil= $this->Model_buatform->hapusdetail($tabeldetail,$tabelmaster, $syarathapus, $id, $temp_id,$controller);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
       
        
    }

    public function copygroup()
    {

        $master = $this->master;
        $tabeldetail = $this->tabelDet;
        $tabelmaster = $this->tabel;
        $controller = $master["controller"];
        $syarathapus = $master['syarathapusDet'];
        $id = $this->input->post("id");
        $temp_id = $this->input->post("temp_id");
        $hasil= $this->Model_buatform->copygroup($tabeldetail,$tabelmaster, $syarathapus, $id, $temp_id,$controller);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
       
        
    }

    public function copygroupsub()
    {

        $master = $this->master;
        $tabeldetail = $this->tabelDet;
        $tabelmaster = $this->tabel;
        $controller = $master["controller"];
        $syarathapus = $master['syarathapusDet'];
        $id = $this->input->post("id");
        $temp_id = $this->input->post("temp_id");
        $hasil= $this->Model_buatform->copygroupsub($tabeldetail,$tabelmaster, $syarathapus, $id, $temp_id,$controller);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
       
        
    }
    public function hapusdetailsub()
    {

        $master = $this->master;
        $tabeldetail = $master["tabeldetrow"];
        $tabelmaster = $this->tabel;
        $controller = $master["controller"];
        $syarathapus = $master['syarathapusDet'];
        $id = $this->input->post("id");
        $temp_id = $this->input->post("temp_id");
        $hasil= $this->Model_buatform->hapusdetail($tabeldetail,$tabelmaster, $syarathapus, $id, $temp_id,$controller);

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
                    $buatform = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($buatform);
                    if ($banyak == 7) {

                        $type = str_replace("\"", "", $buatform[2]);
                        $merk = str_replace("\"", "", $buatform[3]);
                        $satuan = str_replace("\"", "", $buatform[4]);
                        $kategori = str_replace("\"", "", $buatform[5]);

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
                    $buatform = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($buatform);
                    if ($banyak == 7) {
                        // 0           1,       2        3        4       5          6
                        //"PART_NO","NM_BRG","TY_BRG","MR_BRG","SATUAN","KT_BRG","JML_STOK"
                        $kode = str_replace("\"", "", $buatform[0]);
                        $nama = str_replace("\"", "", $buatform[1]);
                        $new["kode"] = $kode;
                        $new["nama"] = $nama;
                        $new["useri"] = $this->session->userdata("username");
                        $new["created"] = date("Y-m-d H:i:s");
                        $new["ytupload"] = "Y";
                        $new["isdeleted"] = 0;

                        $type = str_replace("\"", "", $buatform[2]);
                        $merk = str_replace("\"", "", $buatform[3]);
                        $satuan = str_replace("\"", "", $buatform[4]);
                        $kategori = str_replace("\"", "", $buatform[5]);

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
                                $this->db->insert("m_buatform", $new);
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
