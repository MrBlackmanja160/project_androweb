<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penjualanoutlet extends CI_Controller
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

    public $iepaket;
    public $ieroom;
    public $iejasa;
    public $iebarang;
    public $iekitchen;
    public $ielc;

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

        $jenisaplikasi = "PENJUALANBARANG";

        if($jenisaplikasi=="PENJUALANBARANGJASA"){
            $tampilkolom = array("#", "Action", "Nobukti", "Tanggal","Pelanggan", "Keterangan", "Total","Pot","DPP","Service Charges","PPN","Ongkir","Grand Total","Bayar","Sdh Bayar","BlmBayar");
            $tampilkolomdet =  array("#", "Barang","Qty","Satuan", "@Harga", "Total","Type","Action" );
        }elseif($jenisaplikasi=="TOKOBESI"){
            if(COMPANY_ID=="CITRA UTAMA"){
                $tampilkolom = array("#", "Action", "Nobukti", "Tanggal","Pelanggan", "Total","Pot","DPP","PPN","Ongkir","Grand Total","Bayar","Sdh Bayar","BlmBayar");
                $tampilkolomdet = array("#", "Barang", "Qty","Satuan", "@Harga","Total", "Action");

            }elseif(COMPANY_ID=="PUTRA CITRA UTAMA"){
                $tampilkolom = array("#", "Action", "Nobukti", "Tanggal","Pelanggan","Keterangan" ,"Total","Pot","DPP","PPN","Ongkir","Grand Total","Bayar","Sdh Bayar","BlmBayar");
                $tampilkolomdet = array("#", "Barang", "Qty","Satuan", "@Harga","Total", "Action");
            }
           
        }elseif($jenisaplikasi=="PENJUALANBARANG"){
            $tampilkolom = array("#", "Action", "Nobukti", "Tanggal","Pelanggan", "Keterangan", "Total","Pot","DPP","PPN","Ongkir","Grand Total","Bayar","Sdh Bayar","BlmBayar");
            $tampilkolomdet = array("#", "Barang", "Qty","Satuan", "@Harga","Total", "Action");
        }

        $ketentuan_input = getKetentuanInput();

        $ytthermal = $ketentuan_input["ytthermal"];
        //set manualy
        $this->scope = "hq";
        $this->lastversion = getLastVersion(); 
        $this->isglobal = "T";
        ($this->isglobal == "Y") ? $this->load->model('global/Model_penjualanoutlet') : $this->load->model($this->scope . '/Model_penjualanoutlet');
        $this->folderview = ($this->isglobal == "Y") ? "global/penjualanoutlet" : $this->scope . "/penjualanoutlet";
        $this->things = "Penjualanoutlet";
        $this->master = array(
            "company_id" => COMPANY_ID,
            "jenisaplikasi" => JENISAPLIKASI,
            "ytthermal" => $ytthermal,
            "iduser" => $this->session->userdata("iduser"),
            "scope" => $this->scope,
            "leveluser" => $this->session->userdata("level"),
            "idmenu" => $idmenu,
            "menuparent" => $p["menuparent"],
            "menu" => $p["menu"],
            "minified" => false,
            "yAdd" => isset($akses["add"]) ? $akses["add"] : "T",
            "yEdit" => isset($akses["edit"]) ? $akses["edit"] : "T",
            "yDelete" => isset($akses["delete"]) ? $akses["delete"] : "T",
            "yPrint" => isset($akses["print"]) ? $akses["print"] : "T",
            "form_master" => "formM7", // form input edit
            "form_detail" => "formM7det",
            "tabel" => "t_penjualanoutlet",
            "tabeldet" => "t_penjualanoutletdet",
            "save_master" => "savemaster",
            "save_detail" => "savedetail",
            "idTabel" => "data-table", // id tabel,
            "idTabelDet" => "data-tabledet", // id tabel,
            "id_name" => "idM7", // id data per row
            "tampilkolom" => $tampilkolom,
            "tampilkolomdet" => $tampilkolomdet,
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
        $this->tabel = "t_penjualanoutlet a";
        $this->tabelDet = "t_penjualanoutletdet a";

        $this->column_order = array(null, null, "a.nobukti","a.ket","e.namalengkap");
        $this->column_search = array("a.nobukti","a.ket","e.namalengkap");
        $this->order = array("a.created" => "desc");

        $this->column_orderDet = array(null, null, "a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompokpenjualanoutlet");
        $this->column_searchDet = array("a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompokpenjualanoutlet");
        $this->orderDet = array("a.created" => "asc");

//untuk select kolom nm = harus sama dengan nama kolom di base_tabel
        //"tampilkolom" => array("#","Action" ,"Kode","Nama","Merk","Kelompok","Jenis","PPN"),
      
        $this->iepaket = array(
            array("nm" => "idpaket", "label" => "Paket", "maxlength" => 100,
                    "jns" => "selcustomquery", "readonly" => false,
                    "customquery" =>   "select id,concat(nobukti,' - ',nama) as text from t_paket where isdeleted=0",
                    "base_kolom" => "text", "base_tabel" => "m_yt",
                    "unik" => "Y", "required" => "Y"),
            array("nm" => "qty", "label" => "Qty", "maxlength" => 5,
                        "jns" => "angka", "readonly" => false,"iddefault"=>1,
                        "customquery" => "select id,concat(kode,' - ',nama) as pelanggan from m_mitrausaha where hps=0 and idtype=1",
                        "base_kolom" => "pelanggan", "base_tabel" => "m_mitrausaha",
                        "unik" => "T", "required" => "Y"),
                        
          );
                         
    
          $this->ieroom = array(
            array("nm" => "idbarang", "label" => "Room", "maxlength" => 100,
                    "jns" => "selcustomquery", "readonly" => false,
                    // "customquery" =>   "select a.id,concat(a.nama,' - ',b.type,' Siang - Rp. ',REPLACE(CONVERT(FORMAT(ifnull(a.hjual,0), 0) using utf8 ),',','.'),' Malam - Rp. ',REPLACE(CONVERT(FORMAT(ifnull(a.hjualmalem,0), 0) using utf8 ),',','.')) as text from m_rooms a left join m_typebarang b on a.idtype=b.id where a.isdeleted=0",
                    "customquery" =>   "select a.id,concat(a.nama,' - ',b.type) as text from m_rooms a left join m_typebarang b on a.idtype=b.id where a.isdeleted=0",
                    "base_kolom" => "text", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "Y"),
            array("nm" => "qty", "label" => "Qty", "maxlength" => 5,
                        "jns" => "angka", "readonly" => false,"iddefault"=>1,
                        "customquery" => "select id,concat(kode,' - ',nama) as pelanggan from m_mitrausaha where hps=0 and idtype=1",
                        "base_kolom" => "pelanggan", "base_tabel" => "m_mitrausaha",
                        "unik" => "T", "required" => "Y"),
          );

          $this->iejasa = array(
            array("nm" => "idbarang", "label" => "Jasa", "maxlength" => 100,
                    "jns" => "selcustomquery", "readonly" => false,
                    "customquery" =>   "select a.id,concat(a.nama,'- Rp. ',REPLACE(CONVERT(FORMAT(ifnull(a.hjual,0), 0) using utf8 ),',','.')) as text from m_rooms a where a.isdeleted=0",
                    // "customquery" =>   "select a.id,a.nama as text from m_rooms a where a.isdeleted=0",
                    "base_kolom" => "text", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "Y"),
            array("nm" => "qty", "label" => "Qty", "maxlength" => 5,
                        "jns" => "angka", "readonly" => false,"iddefault"=>1,
                        "customquery" => "select id,concat(kode,' - ',nama) as pelanggan from m_mitrausaha where hps=0 and idtype=1",
                        "base_kolom" => "pelanggan", "base_tabel" => "m_mitrausaha",
                        "unik" => "T", "required" => "Y"),
          );
    
         
          $this->iebarang = array(
            array("nm" => "idbarang", "label" => (COMPANY_ID=="BLESSCAFE") ?  "Cafe Item" : "Barang", "maxlength" => 100,
                    "jns" => "selcustomquery", "readonly" => false,
                    "customquery" =>   "select id,nama as text from m_barang where isdeleted=0",
                    "base_kolom" => "text", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "Y"),
            array("nm" => "qty", "label" => "Qty", "maxlength" => 5,
                        "jns" => "angka", "readonly" => false,"iddefault"=>1,
                        "customquery" => "select id,concat(nama) as pelanggan from m_mitrausaha where hps=0 and idtype=1",
                        "base_kolom" => "pelanggan", "base_tabel" => "m_mitrausaha",
                        "unik" => "T", "required" => "Y"),
          array("nm" => "idsatuan", "label" => "Satuan", "maxlength" => 100,
                        "jns" => "selcustomquery", "readonly" => false,
                        "customquery" =>   "select * from m_satuanbarang where id='xyz'",
                        "base_kolom" => "satuan", "base_tabel" => "m_yt",
                        "unik" => "T", "required" => "Y"),    
          );
          

          $ytmultisatuan = $ketentuan_input["ytmultisatuan"];
          //jika multisatuan maka tidak perlu memilih satuan
          if($ytmultisatuan=="T"){
               array_pop($this->iebarang);
          }
    
          $this->iekitchen = array(
            array("nm" => "idbarang", "label" => "Kitchen", "maxlength" => 100,
                    "jns" => "selcustomquery", "readonly" => false,
                    "customquery" =>   "select id,concat(nama) as text from m_itemkitchen where isdeleted=0",
                    "base_kolom" => "text", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "Y"),
            array("nm" => "qty", "label" => "Qty", "maxlength" => 5,
                        "jns" => "angka", "readonly" => false,"iddefault"=>1,
                        "customquery" => "select id,concat(nama) as pelanggan from m_mitrausaha where hps=0 and idtype=1",
                        "base_kolom" => "pelanggan", "base_tabel" => "m_mitrausaha",
                        "unik" => "T", "required" => "Y"),
          );
    
          $this->ielc = array(
            array("nm" => "idbarang", "label" => "LC", "maxlength" => 100,
                    "jns" => "selcustomquery", "readonly" => false,
                    "customquery" => "select id,concat(nama) as text from m_guideservice where isdeleted=0",
                    "base_kolom" => "text", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "Y"),
            array("nm" => "qty", "label" => "Qty", "maxlength" => 5,
                        "jns" => "angka", "readonly" => false,"iddefault"=>1,
                        "customquery" => "select id,concat(kode,' - ',nama) as pelanggan from m_mitrausaha where hps=0 and idtype=1",
                        "base_kolom" => "pelanggan", "base_tabel" => "m_mitrausaha",
                        "unik" => "T", "required" => "Y"),
          );

          


        $iddef = $this->db->query("select a.id,b.type from m_pelanggan a left join m_typeharga b on a.idjenis=b.id where iddefault='Y' ")->row_array();
        $iddefaultpelanggan = $iddef["id"];
        $defaultpelanggan = $iddef["type"];

        $ketentuan_input = getKetentuanInput();
        $input_service_charge = convMoneyCustom($ketentuan_input["service_charge"],0);
        $sc = "(".$input_service_charge."%)";

        $this->ie_master = array(
            array("nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100, //0
                "jns" => "plaintextcolor", "readonly" => true,
                "base_kolom" => "type", "base_tabel" => "type_mitra","style"=>"font-weight:bold",
                "unik" => "T", "required" => "Y"),
            array("nm" => "tglinvoice", "label" => "Tgl Transaksi", "maxlength" => 100, // 1
                "jns" => "tglbuktiindo", "readonly" => true,"style"=>"font-weight:bold",
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
           
             array("nm" => "idpelanggan", "label" => "Nama Pelanggan", "maxlength" => 100, //2 
                "jns" => "selcustomquery", "readonly" => true,
                "customquery" => "select id,namalengkap as nama from m_pelanggan where isdeleted=0 order by kode asc",
                "base_kolom" => "nama", "base_tabel" => "nama","iddefault" => $iddefaultpelanggan,"style"=>"font-weight:bold",
                "unik" => "T", "required" => "Y"),  
            
            array("nm" => "ket", "label" => "<label class='text-danger'><u>U</u></label>raian", "maxlength" => 100, //3 
                "jns" => "text", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama", 
                "unik" => "T", "required" => "T"),
            
             array("nm" => "idbayar", "label" => "Bayar", "maxlength" => 100, //4
                "jns" => "radiobutton", "readonly" => false,"customdata" => array("jmlkolom" => 2,"maxbaris" => 1),
                "customquery" => "select id,bayar from m_bayar where isdeleted=0 order by num asc",
                "base_kolom" => "bayar", "base_tabel" => "nama","iddefault" => "edc59891-f0ee-11e9-9844-4cedfb2c8d58",
                "unik" => "T", "required" => "Y"),   
               
            array("nm" => "ytpajak", "label" => "PPN", "maxlength" => 100, //5
            "jns" => "radiobutton", "readonly" => false,"customdata" => array("jmlkolom" => 2,"maxbaris" => 1),
            "customquery" => "select id,nama from m_ytpajak where isdeleted=0 order by num asc",
            "base_kolom" => "nama", "base_tabel" => "nama","iddefault" => "T",
            "unik" => "T", "required" => "Y"),    

            array("nm" => "status", "label" => "Status", "maxlength" => 100, //6
                "jns" => "status", "readonly" => true,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama","iddefault"=>"O",
                "unik" => "T", "required" => "Y"),

                array("nm" => "jenispelanggan", "label" => "Harga", "maxlength" => 100, //7
                "jns" => "plaintext", "readonly" => false,
                "customquery" => "select id,concat(kode,' - ',namalengkap) as nama from m_pelanggan where isdeleted=0 order by kode asc",
                "base_kolom" => "nama", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),  

            array("nm" => "jenispelanggan", "label" => "Type Harga", "maxlength" => 100, //8
                "jns" => "text", "readonly" => true,"iddefault" => $defaultpelanggan,"style"=>"font-weight:bold",
                "customquery" => "select id,concat(kode,' - ',namalengkap) as nama from m_pelanggan where isdeleted=0 order by kode asc",
                "base_kolom" => "nama", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),  
             
            array("nm" => "idakun_edc", "label" => "EDC <label class='text-danger'><u>B</u></label>ank", "maxlength" => 100, //9
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "SELECT a.id, CONCAT(c.nokat, b.urut, '.', a.noakun,' - ',a.akun) AS akun,
                                d.ap FROM m_akun a LEFT JOIN m_urutbb b 
                                ON b.id=a.idurut 
                                LEFT JOIN m_kategoribb c 
                                ON c.id=b.idkat 
                                LEFT JOIN m_ap d 
                                ON d.id=a.idap 
                                WHERE a.isdeleted = 0 and a.ytedc='Y' ",
                "base_kolom" => "akun", "base_tabel" => "nama",
                "unik" => "T", "required" => "T"), 
            array("nm" => "potonganpenjualan", "label" => "Potongan", "maxlength" => 100, // 10
                "jns" => "formatmoney", "readonly" => false,"style" =>"font-weight:bold",
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "T"),              
            array("nm" => "total", "label" => "Total", "maxlength" => 100, // 11
                "jns" => "plaintextmoneycolor", "readonly" => true,"style" =>"font-weight:bold",
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),              
            array("nm" => "grandtotal", "label" => "DPP", "maxlength" => 100, // 12
                "jns" => "plaintextmoneycolor", "readonly" => true,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama","style" =>"font-weight:bold",
                "unik" => "T", "required" => "Y"),              
            array("nm" => "ongkoskirim", "label" => "Ongkos Kirim", "maxlength" => 100, // 13
                "jns" => "formatmoney", "readonly" => false,"style" =>"font-weight:bold",
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "T"),              
            array("nm" => "grandakhir", "label" => "Grand Total", "maxlength" => 100, // 14
                "jns" => "plaintextmoneycolor", "readonly" => true,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama","style" =>"font-weight:bold",
                "unik" => "T", "required" => "Y"),  
            array("nm" => "useri", "label" => "Kasir", "maxlength" => 100, //15
                "jns" => "plaintextcolor", "readonly" => true,"iddefault"=> $this->session->userdata("username"),
                "base_kolom" => "type", "base_tabel" => "type_mitra","style"=>"font-weight:bold",
                "unik" => "T", "required" => "Y"),            
            array("nm" => "pajak", "label" => "Pajak", "maxlength" => 100, //16
                "jns" => "plaintextmoneycolor", "readonly" => true,"iddefault"=> $this->session->userdata("username"),
                "base_kolom" => "type", "base_tabel" => "type_mitra","style"=>"font-weight:bold",
                "unik" => "T", "required" => "Y"),     
            array("nm" => "service_charge", "label" => "Service Charge $sc", "maxlength" => 100,"style" =>"font-weight:bold", // 17
                "jns" => "plaintextmoneycolor", "readonly" => true,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "T"),      
            array("nm" => "inputbayar", "label" => "Bayar / (DP Kredit) ", "maxlength" => 100, // 18
                "jns" => "formatmoney", "readonly" => false,"style" =>"font-weight:bold",
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "T"),              
            array("nm" => "kembalian", "label" => "Kembalian / (Kurang Bayar Kredit)", "maxlength" => 100, // 19
                "jns" => "plaintextmoneycolor", "readonly" => true,"style" =>"font-weight:bold",
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),         
            array("nm" => "totaljasaorang", "label" => "LC", "maxlength" => 100, // 20
                "jns" => "plaintextmoneycolor", "readonly" => true,"style" =>"font-weight:bold",
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),         
            array("nm" => "ongkospotong", "label" => "Ongkos Potong", "maxlength" => 100, // 21
                "jns" => "formatmoney", "readonly" => false,"style" =>"font-weight:bold",
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),         

                //start custom bengkel;
            array("nm" => "plat", "label" => "Nopol", "maxlength" => 20, // 22
                "jns" => "text", "readonly" => false,"style" =>"font-weight:bold",
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),      

            array("nm" => "idserieskendaraan", "label" => "Type Motor", "maxlength" => 20, // 23
                "jns" => "selcustomquery", "readonly" => false,"style" =>"font-weight:bold",
                "customquery" => "select id,series from m_serieskendaraan where isdeleted=0",
                "base_kolom" => "series", "base_tabel" => "m_serieskendaraan",
                "unik" => "T", "required" => "Y"),         

            array("nm" => "nama", "label" => "Nama", "maxlength" => 100, // 24
                "jns" => "plaintextcolor", "readonly" => true,"style" =>"font-weight:bold",
                "customquery" => "select id,concat(b.merk,' - ',a.series) as text from m_serieskendaraan a 
                                  left join m_merkbarang b
                                  on a.idmerkkendaraan=b.id where a.isdeleted=0",
                "base_kolom" => "text", "base_tabel" => "m_serieskendaraan",
                "unik" => "T", "required" => "Y"),        

            array("nm" => "handphone", "label" => "HP", "maxlength" => 100, // 25
                "jns" => "text", "readonly" => false,"style" =>"font-weight:bold",
                "customquery" => "select id,concat(b.merk,' - ',a.series) as text from m_serieskendaraan a 
                                  left join m_merkbarang b
                                  on a.idmerkkendaraan=b.id where a.isdeleted=0",
                "base_kolom" => "text", "base_tabel" => "m_serieskendaraan",
                "unik" => "T", "required" => "T"),        

            array("nm" => "idmekanik", "label" => "Mekanik", "maxlength" => 100, // 26
                "jns" => "selcustomquery", "readonly" => false,"style" =>"font-weight:bold",
                "customquery" => "select id,nama as text from m_mekanik where isdeleted=0",
                "base_kolom" => "text", "base_tabel" => "m_serieskendaraan",
                "unik" => "T", "required" => "Y"),         

        );




        $this->ie_detail = array(
                array("nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
                    "jns" => "combocustomquery", "readonly" => false,
                    "customquery" =>   "",
                    "base_kolom" => "nama", "base_tabel" => "m_yt",
                    "unik" => "T", "required" => "Y"),
                array("nm" => "qty", "label" => "Qty", "maxlength" => 5,"iddefault"=>1,
                    "jns" => "angka", "readonly" => false,
                    "customquery" => "select id,concat(kode,' - ',namalengkap) as pelanggan from m_mitrausaha where hps=0 and idtype=1",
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

    public function updateTypeHarga(){
        $idpelangganbaru = $this->input->post("idpelangganbaru");
        $temp_id = $this->input->post("temp_id");
        // cek detail barang yang ytpaket ='T' yang jenisitem = barang 

        $hasil         = $this->Model_penjualanoutlet->updateTypeHarga($idpelangganbaru, $temp_id);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));

    }

    function updateInputBayar(){
        $temp_id  = $this->input->post("temp_id");
        $iddivisi  = $this->input->post("iddivisi");

        
        $tabel    = $this->master["tabel"];
        $tabeldet = $this->master["tabeldet"];
       
        $inputbayar = valtodb("formatmoney",$this->input->post("inputbayar")) ;
        $update = ["inputbayar"=>$inputbayar];
        $this->db->where("temp_id",$temp_id);
        $this->db->update("$tabel",$update);
        rekapTotalPenjualan($tabel, $tabeldet, $temp_id);

        $hasil = $this->refreshPenjualan($temp_id,$iddivisi);
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));

    }

   

    public function savemaster()
    {
        $master        = $this->master;
        $items         = $this->ie_master;
        $mode          = $this->uri->segment(4);
        $from          = "website"; //-> android
        $temp_id       = $this->input->post("temp_id"); //-> temp_id
        $username      = $this->session->userdata("username"); //-> username
        $idusername    = $this->session->userdata("idusername"); //-> idusername
        $iddivisi      = $this->session->userdata("iddivisi"); //-> iddivisi
        // $hasil         = $this->Model_ikanmatisusut->savemaster($master, $items,$mode);
        $hasil         = $this->Model_penjualanoutlet->savemaster($master, $items, $mode,$from,$iddivisi,$username,$idusername,$temp_id);

        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }
    public function savemasterandroid()
    {
        $master        = $this->master;
        $items         = $this->ie_master;

        $mode          = $this->input->post("mode"); //-> new
        $from          = $this->input->post("from"); //-> android
        $temp_id       = $this->input->post("temp_id"); //-> temp_id
        $username      = $this->input->post("username"); //-> username
        $idusername    = $this->input->post("idusername"); //-> idusername
        $iddivisi      = $this->input->post("iddivisi"); //-> iddivisi
        // print_r($_POST);
        // $hasil         = $this->Model_penjualanoutlet->savemaster($master, $items,$mode);
        $hasil         = $this->Model_penjualanoutlet->savemaster($master, $items, $mode,$from,$iddivisi,$username,$idusername,$temp_id);
          
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }

    public function getTypeHarga()
    {
        $idpelanggan = $this->input->post("idpelanggan");
        $q = $this->db->query("select b.type from m_pelanggan a left join m_typeharga b on a.idjenis=b.id where a.id='$idpelanggan'  ")->row_array();
        $hasil = array("Sukses"=>"Y","Pesan"=>$q["type"]); 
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
            "assets/js/keyboard-shortcuts-keymap/jquery.keymap.js",
            "assets/plugins/select2/dist/js/select2.min.js",
            "assets/js/app/tabel/tabel".$this->master["controller"]."Det.js?version=".$this->lastversion,
            "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=".$this->lastversion,
            "assets/js/app/firebase.js?version=".$this->lastversion,
            "assets/plugins/bootstrap-radiobutton/dist/jquery.twbs-toggle-buttons.min.js"
        );
        $data["customscript"] = "Tabel.init('" . base_url() . "','" . $temp_id . "');
                                  Sevensmarts.init('" . base_url() . "');
                                  
                                  Highlight.init();
                                   $('.formatmoney').divide({
                                        delimiter:'.',
                                        divideThousand:true,
                                        delimiterRegExp: /[\.\,\s]/g
                                    });
                                     $('.btn-group-toggle').twbsToggleButtons();
                                     $('.select2').select2();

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

        $this->load->view("global/header_menu_transaksi", $data);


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
        $iddivisi = $this->session->userdata("iddivisi");
        $user = $this->session->userdata("username");
        $iduser = $this->session->userdata("iduser");

        $tempid = cek_id();

        //inputkan penjualan sekalian 
        $master                      = $this->master;
        $items                       = $this->ie_master;
        $mode                        = "simpan";
       
        //savesekalian Gas!!
        $master["iddivisi"]          = $iddivisi;
        $master["user"]              = $user;
        $master["iduser"]            = $iduser;

        $this->Model_penjualanoutlet->savemasterfirst($master, $items,$tempid);
        
        $hasil = array("temp_id" => $tempid);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
  
    public function tambahPenjualanOutlet()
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
        $this->Model_penjualanoutlet->savemasterfirst($master, $items,$tempid);

        $m = $this->db->query("SELECT a.*, d.bayar, e.namalengkap,d.ketbayar as carabayar,f.type
                            FROM t_penjualanoutlet a
                            LEFT JOIN m_bayar d ON a.idbayar=d.id
                            LEFT JOIN m_pelanggan e ON a.idpelanggan=e.id
                            LEFT JOIN m_typeharga f on e.idjenis=f.id
                            WHERE a.isdeleted = 0
                            AND a.iddivisi = '$iddivisi' and a.temp_id='$tempid'")->row_array();

        $master = [];
        $master["nobukti"]           = $m["nobukti"];
        $master["status"]            = $m["status"];
        $master["idpelanggan"]       = $m["idpelanggan"];
        $master["pelanggan"]         = $m["namalengkap"];
        $master["jenisharga"]        = $m["type"];
        $master["total"]             = convMoneyCustom($m["total"],0);
        $master["potonganpenjualan"] = convMoneyCustom($m["potonganpenjualan"],0);
        $master["dpp"]               = convMoneyCustom($m["dpp"],0);
        $master["pajak"]             = convMoneyCustom($m["pajak"],0);
        $master["ongkoskirim"]       = convMoneyCustom($m["ongkoskirim"],0);
        $master["grandakhir"]        = convMoneyCustom($m["grandakhir"],0);
        $master["sdhbayar"]          = convMoneyCustom($m["sdhbayar"],0);
        $master["blmbayar"]          = convMoneyCustom($m["blmbayar"],0);
        $master["bayar"]             = $m["carabayar"];
        $master["tglinvoice"]        = tglX2Indonesia($m["tglinvoice"]);
      
        $hasil = array("temp_id" => $tempid,"master"=>$master);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function updatePelangganPenjualanOutlet(){
        $temp_id  = $this->input->post("temp_id");
        $iddivisi = $this->input->post("iddivisi");
        $idpelanggan = $this->input->post("idpelanggan");

        $pel            = $this->db->query("select b.type from m_pelanggan a left join m_typeharga b on a.idjenis=b.id where a.id='$idpelanggan'")->row_array();
        $jenispelanggan = $pel["type"];

        $kondisi = array("temp_id"=>$temp_id,"iddivisi"=>$iddivisi);
        $update = array("idpelanggan"=>$idpelanggan,"jenispelanggan"=>$jenispelanggan);
        
        $this->db->where($kondisi);
        $this->db->update("t_penjualanoutlet",$update);

        $hasil = $this->refreshPenjualan($temp_id,$iddivisi);
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    function refreshPenjualan($temp_id,$iddivisi){
        $m = $this->db->query("SELECT a.*, d.bayar, e.namalengkap,d.ketbayar as carabayar,f.type
                            FROM t_penjualanoutlet a
                            LEFT JOIN m_bayar d ON a.idbayar=d.id
                            LEFT JOIN m_pelanggan e ON a.idpelanggan=e.id
                            LEFT JOIN m_typeharga f on e.idjenis=f.id
                            WHERE a.isdeleted = 0
                            AND a.iddivisi = '$iddivisi' and a.temp_id='$temp_id'")->row_array();

        $master = [];
        $master["nobukti"]           = $m["nobukti"];
        $master["status"]            = $m["status"];
        $master["idpelanggan"]       = $m["idpelanggan"];
        $master["pelanggan"]         = $m["namalengkap"];
        $master["jenisharga"]         = $m["type"];
        $master["total"]             = convMoneyCustom($m["total"],0);
        $master["potonganpenjualan"] = convMoneyCustom($m["potonganpenjualan"],0);
        $master["dpp"]               = convMoneyCustom($m["dpp"],0);
        $master["pajak"]             = convMoneyCustom($m["pajak"],0);
        $master["ongkoskirim"]       = convMoneyCustom($m["ongkoskirim"],0);
        $master["grandakhir"]        = convMoneyCustom($m["grandakhir"],0);
        $master["sdhbayar"]          = convMoneyCustom($m["sdhbayar"],0);
        $master["inputbayar"]          = convMoneyCustom($m["inputbayar"],0);
        $master["blmbayar"]          = convMoneyCustom($m["blmbayar"],0);
        $master["bayar"]             = $m["carabayar"];
        $master["tglinvoice"]        = tglX2Indonesia($m["tglinvoice"]);
      
        return array("temp_id" => $temp_id,"master"=>$master);

    }

    public function loadPenjualanOutlet()
    {
        $iddivisi = $this->input->post("iddivisi");
        $temp_id  = $this->input->post("temp_id");
        $hasil = $this->refreshPenjualan($temp_id,$iddivisi);
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    

    public function setidpelanggan(){
        $idjenispelanggan = $this->input->post("idjenispelanggan");

        $temp_id     = $this->input->post("temp_id");
        $tabel       = $this->master["tabeldet"];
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

    
    public function savedetail()
    {
        $jenisitem         = $this->input->post("jenisitem");
        $user              = $this->input->post("user");
        $iduser            = $this->input->post("iduser");

        if(ISSET($_POST["from"])){
            $from = $this->input->post("from");
            $iddivisi = $this->input->post("iddivisi");
        }else{
            $from = "website";
            $iddivisi = $this->session->userdata("iddivisi");
        }

        
        $master            = $this->master;

        $master["user"]   = $user;
        $master["iduser"] = $iduser;

        $ytpaket           = $this->input->post("ytpaket");

        if($jenisitem=="paket"){
            $iedetail      = $this->iepaket;
            $dtpaket       = array("ytpaket"=>"Y");

            $alldetail     = array("iebarang"  => $this->iebarang,
                                   "ieroom"    => $this->ieroom,
                                   "iekitchen" => $this->iekitchen,
                                   "ielc"      => $this->ielc
                               );
            
            $hasil         = $this->Model_penjualanoutlet->saverekappaket($master, $alldetail,$dtpaket);

        }elseif($jenisitem=="room"){

            $dtpaket       = array("ytpaket" => $ytpaket);
            $iedetail      = $this->ieroom;
            $hasil         = $this->Model_penjualanoutlet->savedetailroom($master, $iedetail,$dtpaket);

        }elseif($jenisitem=="barang"){

            $dtpaket       = array("ytpaket" => $ytpaket);
            $iedetail      = $this->iebarang;
            $hasil         = $this->Model_penjualanoutlet->savedetail($master, $iedetail,$dtpaket,$iddivisi);

        }elseif($jenisitem=="kitchen"){

            $dtpaket       = array("ytpaket" => $ytpaket);
            $iedetail      = $this->iekitchen;
            $hasil         = $this->Model_penjualanoutlet->savedetailkitchen($master, $iedetail,$dtpaket);

        }elseif($jenisitem=="lc"){

            $dtpaket       = array("ytpaket" => $ytpaket);
            $iedetail      = $this->ielc;
            $hasil         = $this->Model_penjualanoutlet->savedetaillc($master, $iedetail,$dtpaket);

        }
        
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }

    public function savedetailpaket()
    {
        $master = $this->master;
        $idpaket                 = $this->input->post("idpaket");
        $iddetailpaket           = $this->input->post("iddetailpaket");
        $idkategori              = $this->input->post("idkategori"); //untuk menentukan 
        $jenisitem               = getJenisItem($idkategori);
        $qty                     = $this->input->post("qty");
        $harga                   = $this->input->post("harga");
        $idbarang                = $this->input->post("idbarang");
        $ytopsional              = $this->input->post("ytopsional");
        $idkategori              = $this->input->post("idkategori");
        $idtype                  = $this->input->post("idtype");

        $dtpaket = array("ytpaket"       => "Y",
                         "idpaket"       => $idpaket,
                         "iddetailpaket" => $iddetailpaket,
                         "idkategori"    => $idkategori,
                         "idtype"        => $idtype,
                         "idbarang"      => $idbarang, 
                         "qty"           => $qty,
                         "harga"         => $harga,
                         "ytopsional"    => $ytopsional,
                         "action"        => "edit"  //ini nanti bisa lewat post untuk yang edit
                         );

     
        if($jenisitem=="barang"){
           $hasil = $this->Model_penjualanoutlet->savepaketdetail($master,$dtpaket);
        }elseif($jenisitem=="kitchen"){
            $hasil = $this->Model_penjualanoutlet->savepaketdetailkitchen($master,$dtpaket);
        }elseif($jenisitem=="room"){
            $hasil = $this->Model_penjualanoutlet->savepaketdetailroom($master,$dtpaket);
        }elseif($jenisitem=="lc"){
            $items = $this->ielc;
            $hasil = $this->Model_penjualanoutlet->savepaketdetaillc($master,$dtpaket,$items);
        }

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
        $this->Model_penjualanoutlet->set_variable($tabel, $column_order, $column_search, $order);
        $list = $this->Model_penjualanoutlet->get_datatables();
    //    echo $this->db->last_query();
        $data = array();
        $no = $_POST['start'];
        $master = $this->master;
        $edtbtntransaksi = $master['edtbtntransaksi'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";
        $printdis = $master["yPrint"] == "T" ? "disabled" : "";

        foreach ($list as $dt) {
          
            $id = $dt->id;
            $temp_id = $dt->temp_id;
            $no++;
            $row = array();
            $status = $dt->status;
           

            $hpsdis = "disabled";

            if($status=="R"){
                //  $edtdis = "disabled";
                  $printdis = "disabled";
               
              }else{
                  $printdis = "";
                  
              }

              if($status=="O"){
                  $hpsdis = "";
              }

            $ppn = $dt->ytpajak;
            if ($ppn == "Y") {
                $pajak = convMoney($dt->pajak);//"<i class='fa fa-check' style='color:green'></i>";
            } else {
                $pajak = convMoney("0"); //"<i class='fa fa-times' style='color:red'></i>";
            }
            $action = "<div class='btn-group' >
                            <button $edtdis data-temp_id='$temp_id' data-id='$id' data-toggle='tooltip' title='Edit'
                            class='btn btn-primary btn-xs $edtbtntransaksi'>
                            <i class='fa fa-edit fa-md'></i>
                            </button>

                            <button $printdis data-temp_id='$temp_id' data-id='$id' data-toggle='tooltip' title='Nota'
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
            $idpelanggan = $dt->idpelanggan;
            $k       = $this->db->query("select * from m_pelanggan where id='$idpelanggan'")->row_array();
            $pelanggan = $k["kode"]." - ".$k["namalengkap"];
          /*
            if(JENISAPLIKASI=="penjualanoutlet"){
            $tampilkolom = array("#", "Action", "Nobukti", "Status", "Tanggal","Pelanggan", "Keterangan", "Total","Potongan","DPP","Service Charges","PPN","Ongkir","Grandtotal","Bayar","Sdh Bayar","BlmBayar");
        }else{
            $tampilkolom = array("#", "Action", "Nobukti", "Status", "Tanggal","Pelanggan", "Keterangan", "Total","Potongan","DPP","PPN","Ongkir","Grandtotal","Bayar","Sdh Bayar","BlmBayar");
        }
          */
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
            $row[] = $action;
            $row[] = $btnnobukti;
            // $row[] = $dt->status;
            $row[] = tglX2Indonesia($dt->tglinvoice);
            $row[] = $pelanggan;

            if(JENISAPLIKASI!="TOKOBESI" || COMPANY_ID!="CITRA UTAMA"){
                $row[] = $dt->ket;
            }
            
            $row[] = convMoneyCustom($dt->total,0);
            $row[] = convMoneyCustom($dt->potonganpenjualan,0);
            $row[] = convMoneyCustom($dt->dpp,0);

            if(JENISAPLIKASI=="penjualanoutlet"){

                $row[] = convMoneyCustom($dt->service_charge,0);
            }

            $row[] = convMoneyCustom($dt->pajak,0);
            $row[] = convMoneyCustom($dt->ongkoskirim,0);
            $row[] = convMoneyCustom($dt->grandakhir,0);
            $row[] = $dt->bayar;
            $row[] = convMoneyCustom($dt->sdhbayar,0);
            $row[] = convMoneyCustom($dt->blmbayar,0);

            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_penjualanoutlet->count_all(),
            "recordsFiltered" => $this->Model_penjualanoutlet->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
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
        $datamasterbaru["nobukti"] = getNobuktiNew("JL",$iddivisi);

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

    public function returpenjualanoutletOtomatis(){
        $master = $this->master;
        $dtretur = $this->db->query("select * from temp_penjualan where sdheksekusi=0 ")->result_array();
        foreach($dtretur as $dt){
            $temp_id = $dt["temp_id"];
            $id = $dt["id"];
             $hasil = $this->Model_penjualanoutlet->returpenjualanoutletOtomatis($master,$temp_id);
             $this->db->query("update temp_penjualan set sdheksekusi=1 where id=$id");
             print_r($hasil);
             echo "<br>";
        }
       
    }

    public function returpenjualanoutlet(){

        $master = $this->master;
        $hasil = $this->Model_penjualanoutlet->returpenjualanoutlet($master);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    function cetaksj(){
        $temp_id = $this->uri->segment(4);
        $master = $this->db->query("select a.*,concat(b.kode,' - ',b.namalengkap) as pelanggan,
                                   d.ketbayar
                                   from t_penjualanoutlet a 
                                   left join m_pelanggan b 
                                   on a.idpelanggan = b.id
                                   left join divisi c 
                                   on a.iddivisi = c.id
                                   left join m_bayar d 
                                   on a.idbayar=d.id
                                   where a.temp_id=$temp_id")->row_array();

        $detail = $this->db->query("select a.*,b.satuan,c.kode as kode,c.nama as namabarang,concat(c.kode,' - ',c.nama) as barang from 
                                    t_penjualanoutletdet a
                                    left join m_satuanbarang b on a.idsatuan = b.id
                                    left join m_barang c on a.idbarang=c.id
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

    function cetaknotaDenganJasa($temp_id){
        $lebarkolomnama = 16;
        $rasiohuruf = 0.5;
        $master = $this->db->query("select a.*,concat(b.kode,' - ',b.namalengkap) as pelanggan,
                                   d.bayar
                                   from t_penjualanoutlet a 
                                   left join m_pelanggan b 
                                   on a.idpelanggan = b.id
                                   left join divisi c 
                                   on a.iddivisi = c.id
                                   left join m_bayar d 
                                   on a.idbayar=d.id
                                   where a.temp_id=$temp_id")->row_array();

        
        $detail = $this->db->query("select a.*,
                                    b.satuan,
                                    c.kode as kode,
                                    c.nama as namabarang,
                                    d.kode as kodejasa,
                                    d.nama as namajasa,
                                    e.kode as kodekitchen,
                                    e.nama as namakitchen,
                                    f.kode as koderoom,
                                    f.nama as namaroom,
                                    concat(c.kode,' - ',c.nama) as barang 
                                    from 
                                    t_penjualanoutletdet a
                                    left join m_satuanbarang b on a.idsatuan = b.id
                                    left join m_barang c on a.idbarang=c.id
                                    left join m_guideservice d on a.idbarang=d.id
                                    left join m_itemkitchen e on a.idbarang=e.id
                                    left join m_rooms f on a.idbarang=f.id
                                    where a.temp_id=$temp_id and a.isdeleted=0");

        $idt     = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'");
        $data["record"] = $master;
        // print_r($master);
        $data["detail"] = $detail->result_array();
        
        $kalitinggi = 0;
        $jmldigithuruf_dlm1baris = $lebarkolomnama * $rasiohuruf;
        foreach($detail->result_array() as $d){
            $jenisitem = $d["jenisitem"];
            if($jenisitem=="barang"){
                $nama   = $d["namabarang"];
            }elseif($jenisitem=="kitchen"){
                $nama   = $d["namakitchen"];
            }elseif($jenisitem=="room"){
                $nama   = $d["namaroom"];
            }elseif($jenisitem=="lc"){
                $nama   = $d["namajasa"];
            }

             $pjnama = strlen($nama);
             if($pjnama>$jmldigithuruf_dlm1baris){
                 $kalitinggi++;
                 $kalitinggi++;
             }else{
                 $kalitinggi++;
             }
        }

        $data["idt"] = $idt->row_array();
        $iddivisi = $master["iddivisi"];//$this->session->userdata("idcabang");
        $data["terbilang"] = terbilang($master["grandtotal"]);
        $data["divisi"] = $this->db->query("select * from divisi where id='$iddivisi'")->row_array();
        $this->session->set_userdata("tglinvoice",$master["tglinvoice"]);
        //setting tinggi kertas!! 
        //parameter -> Hitung jumlah 
        $jeniskertas = "58";  // setengah A4 (9,5 X 14 cm)
        $jeniskertas = "95";
        $jeniskertas = "58";

        if($jeniskertas == "58"){
           
            $konfig["lebarkertas"]    = 56;
            $tinggiperbaris = 4;
            $tinggidefault          = 200;  //24 * 4 , 24 didapatkan dari orek2an bersama kamu.. iya kamuu
            $tinggidetail           = $kalitinggi * $tinggiperbaris; //per baris adalah 4mm -> hitung jumlah baris detail 

            $konfig["tinggiperbaris"] = $tinggiperbaris;
            $konfig["fontsize"]       = "8";
            
            $konfig["tinggikertas"]   = $tinggidefault + $tinggidetail;
            $konfig["kolomutama"]     = array("NAMA","QTY","HARGA","TOTAL");
            $konfig["widthutama"]     = array($lebarkolomnama,"12","20","25"); // total panjang 56 -> dikurangi 10
            $konfig["alignutama"]     = array("L","C","R","R"); // total panjang 56 -> dikurangi 10
            $marginleft               = 1;
            $marginright              = 1;
            $margintop                = 1;
            $konfig["marginleft"]     = $marginleft;
            $konfig["marginright"]    = $marginright;
            $konfig["margintop"]      = $margintop;

        }elseif($jeniskertas=="95"){
            $konfig["lebarkertas"]    = 95;
            $tinggiperbaris = 4;
            $tinggidefault          = 160;  //24 * 4 , 24 didapatkan dari orek2an bersama kamu.. iya kamuu
            $tinggidetail           = $kalitinggi * $tinggiperbaris; //per baris adalah 4mm -> hitung jumlah baris detail 

            $konfig["tinggiperbaris"] = $tinggiperbaris;
            $konfig["fontsize"]       = "8";
            
            $konfig["tinggikertas"]   = $tinggidefault + $tinggidetail;
            $konfig["kolomutama"]     = array("NAMA","QTY","HARGA","TOTAL");
            $konfig["widthutama"]     = array($lebarkolomnama,"12","20","25"); // total panjang 56 -> dikurangi 10
            $konfig["alignutama"]     = array("L","C","R","R"); // total panjang 56 -> dikurangi 10
            $marginleft               = 2;
            $marginright              = 2;
            $margintop                = 2;
            $konfig["marginleft"]     = $marginleft;
            $konfig["marginright"]     = $marginright;
            $konfig["margintop"]     = $margintop;

        }
        $data["konfig"] = $konfig;
        return $this->load->view($this->folderview . '/cetaknota_58',$data);
    }

    function cetaknotalama($temp_id){
        $master = $this->db->query("select a.*,concat(b.kode,' - ',b.namalengkap) as pelanggan,
                                    d.ketbayar
                                    from t_penjualanoutlet a 
                                    left join m_pelanggan b 
                                    on a.idpelanggan = b.id
                                    left join divisi c 
                                    on a.iddivisi = c.id
                                    left join m_bayar d 
                                    on a.idbayar=d.id
                                    where a.temp_id=$temp_id")->row_array();

        // $detail = $this->db->query("select a.*,b.satuan,c.kode as kode,c.nama as namabarang,concat(c.kode,' - ',c.nama) as barang from 
        //                             t_penjualanoutletdet a
        //                             left join m_satuanbarang b on a.idsatuan = b.id
        //                             left join m_barang c on a.idbarang=c.id
        //                             where a.temp_id=$temp_id and a.isdeleted=0");
        $detail = $this->db->query("select a.*,
                                    b.satuan,
                                    c.kode as kode,
                                    c.nama as namabarang,
                                    d.kode as kodejasa,
                                    d.nama as namajasa,
                                    e.kode as kodekitchen,
                                    e.nama as namakitchen,
                                    f.kode as koderoom,
                                    f.nama as namaroom,
                                    concat(c.kode,' - ',c.nama) as barang 
                                    from 
                                    t_penjualanoutletdet a
                                    left join m_satuanbarang b on a.idsatuan = b.id
                                    left join m_barang c on a.idbarang=c.id
                                    left join m_guideservice d on a.idbarang=d.id
                                    left join m_itemkitchen e on a.idbarang=e.id
                                    left join m_rooms f on a.idbarang=f.id
                                    where a.temp_id=$temp_id and a.isdeleted=0");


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


    function cetaknota(){
        $temp_id = $this->uri->segment(4);

        // if(JENISAPLIKASI=="penjualanoutlet" && COMPANY_ID!="PUTRA CITRA UTAMA"){
        //     $this->cetaknotabaru($temp_id);
        // }else{
        //     $this->cetaknotalama($temp_id);
        // }

        // if(COMPANY_ID=="PUTRA CITRA UTAMA" || COMPANY_ID=="CITRA UTAMA"){
        //     $this->cetaknotalama($temp_id);
        // }else{
        //     $this->cetaknotabaru($temp_id);
        // }

        $this->cetaknotalama($temp_id);
        
    }

    function cetakthermal(){
        $temp_id = $this->input->post("temp_id");
        
        $master = $this->db->query("select a.*,concat(b.kode,' - ',b.namalengkap) as pelanggan,ifnull(timeposting,'-') as timeposting,
                                   d.bayar
                                   from t_penjualanoutlet a 
                                   left join m_pelanggan b 
                                   on a.idpelanggan = b.id
                                   left join divisi c 
                                   on a.iddivisi = c.id
                                   left join m_bayar d 
                                   on a.idbayar=d.id
                                   where a.temp_id=$temp_id")->row_array();

       


        $grandtotal       = convMoneyCustom($master["total"],0);
        $pjgrandtotal     = strlen($grandtotal);
        $grandtotal       = fixSpace(11,$pjgrandtotal,$grandtotal,"right");

        $totaljasaorang       = convMoneyCustom($master["totaljasaorang"],0);
        $pjtotaljasaorang     = strlen($totaljasaorang);
        $totaljasaorang       = fixSpace(11,$pjtotaljasaorang,$totaljasaorang,"right");

        $service_charge       = convMoneyCustom($master["service_charge"],0);
        $pjservice_charge     = strlen($service_charge);
        $service_charge       = fixSpace(11,$pjservice_charge,$service_charge,"right");

        $grandakhir       = convMoneyCustom($master["grandakhir"],0);
        $pjgrandakhir     = strlen($grandakhir);
        $grandakhir       = fixSpace(11,$pjgrandakhir,$grandakhir,"right");

        $potonganpenjualan       = convMoneyCustom($master["potonganpenjualan"],0);
        $pjpotonganpenjualan     = strlen($potonganpenjualan);
        $potonganpenjualan       = fixSpace(11,$pjpotonganpenjualan,$potonganpenjualan,"right");

        $ongkoskirim       = convMoneyCustom($master["ongkoskirim"],0);
        $pjongkoskirim     = strlen($ongkoskirim);
        $ongkoskirim       = fixSpace(11,$pjongkoskirim,$ongkoskirim,"right");

        $dpp       = convMoneyCustom($master["dpp"],0);
        $pjdpp     = strlen($dpp);
        $dpp       = fixSpace(11,$pjdpp,$dpp,"right");

        $ketentuan_input = getKetentuanInput();

        $adaservice_charge = $ketentuan_input["adaservice_charge"];
        $adaongkir = $ketentuan_input["adaongkir"];
        $adapotongan = $ketentuan_input["adapotongan"];

        $ytpajak = $master["ytpajak"];

        $pajak       = convMoneyCustom($master["pajak"],0);
        $pjpajak     = strlen($pajak);
        $pajak       = fixSpace(11,$pjpajak,$pajak,"right");

        $inputbayar       = convMoneyCustom($master["inputbayar"],0);
        $pjinputbayar     = strlen($inputbayar);
        $inputbayar       = fixSpace(9,$pjinputbayar,$inputbayar,"right");

        $kembalian       = convMoneyCustom($master["kembalian"],0);
        $pjkembalian     = strlen($kembalian);
        $kembalian       = fixSpace(9,$pjkembalian,$kembalian,"right");

        $labeltotal       = fixSpace(30,5,"TOTAL","right");
        $labelsc          = fixSpace(30,6,"SC(5%)","right");
        $labelpotongan    = fixSpace(30,8,"POTONGAN","right");
        $labelongkir      = fixSpace(30,12,"ONGKOS KIRIM","right");
        $labelpajak       = fixSpace(30,3,"PPN","right");
        $labeldpp         = fixSpace(30,3,"DPP","right");
        $labellc         = fixSpace(30,2,"LC","right");
        $labelgt          = fixSpace(30,11,"GRAND TOTAL","right");

        $tudey = date("Y-m-d");
        $waktu = date("H:i:s");
        $tudeyconv = tglHariIndonesia($tudey)." ".$waktu;

        $status = $master["status"];


       
        $databukti  = array(
                        "company_id"=>COMPANY_ID,
                        // "namatoko"=>getNamaWeb(),
                        "namatoko"=>getInstansi(),
                        "alamat"=>getAlamat(),
                        "notelp"=>getNoTelp(),
                        "pembeli"=>$master["pelanggan"],
                        "nofaktur"=> ($status=="O") ? "COPY BILL" : $master["nobukti"],
                        "tglinvoice"=>  ($status=="O") ? "" :  tglHariIndonesia($master["tglinvoice"]),
                        "jammasuk"=>$master["created"],
                        "jamkeluar"=>$master["timeposting"],
                        "grandtotal"=>$labeltotal."".$grandtotal,
                        "service_charge"=>$labelsc."".$service_charge,
                        "grandakhir"=>$labelgt."".$grandakhir,
                        "ytpajak" => $ytpajak,
                        "pajak" => $labelpajak."".$pajak,
                        "dpp" => $labeldpp."".$dpp,
                        "totaljasaorang" => $labellc."".$totaljasaorang,
                        "potonganpenjualan" => $labelpotongan."".$potonganpenjualan,
                        "ongkoskirim" => $labelongkir."".$ongkoskirim,
                        "adaservice_charge" => $adaservice_charge,
                        "adaongkir" => $adaongkir,
                        "adapotongan" => $adapotongan,
                        "usercetak" => $this->session->userdata("username"),
                        "tglcetak" => $tudeyconv,
                        "inputbayar" => $inputbayar,
                        "kembalian" => $kembalian,
                        "status" => $master["status"],

                      );
    
        $datadetail = [];
        //cetakpaket 
        $detailgruppaket = $this->db->query("select a.*,b.nama as namapaket,ifnull(sum(a.total),0) as totalpaket
                                            from 
                                            t_penjualanoutletdet a
                                            left join t_paket b on a.idpaket = b.id
                                            where a.temp_id=$temp_id and a.isdeleted=0 and a.ytpaket='Y' group by a.idpaket,a.urutpaket")->result_array();
        foreach($detailgruppaket as $dp){
            $namapaket       = "PAKET ".$dp["namapaket"];
            $pjnamapaket     = strlen($namapaket);
            $namapaket       = fixSpace(14,$pjnamapaket,$namapaket,"left");

            $totalpaket       = convMoneyCustom($dp["totalpaket"],0);
            $pjtotalpaket     = strlen($totalpaket);
            $totalpaket       = fixSpace(10,$pjtotalpaket,$totalpaket,"right");

            $qty       = convMoneyCustom("1",0);
            $pjqty     = strlen($qty);
            $qty       = fixSpace(4,$pjqty,$qty,"right");

            $harga       = convMoneyCustom($dp["totalpaket"],0);
            $pjharga     = strlen($harga);
            $harga       = fixSpace(9,$pjharga,$harga,"right");

          


            $new = [];
            $new["baris"] = $namapaket." ".$qty." ".$harga." ".$totalpaket;
            // $new["baris"] = $namapaket." ".$totalpaket;
          
            $datadetail[] = $new;

            $idpaket = $dp["idpaket"];

            $detailpaket = $this->db->query("select a.*,
                                            b.satuan,
                                            left(c.nama,14) as namabarang,
                                            left(d.nama,14) as namajasa,
                                            left(e.nama,14) as namakitchen,
                                            left(f.nama,14) as namaroom
                                            from 
                                            t_penjualanoutletdet a
                                            left join m_satuanbarang b on a.idsatuan = b.id
                                            left join m_barang c on a.idbarang=c.id
                                            left join m_guideservice d on a.idbarang=d.id
                                            left join m_itemkitchen e on a.idbarang=e.id
                                            left join m_rooms f on a.idbarang=f.id
                                            where temp_id=$temp_id and a.isdeleted=0 and a.idpaket='$idpaket'")->result_array();
          foreach($detailpaket as $dk){
            $jenisitem = $dk["jenisitem"];
            $qty       = convMoneyCustom($dk["qty"],0);
            $pjqty     = strlen($qty);
            $qty       = fixSpace(5,$pjqty,$qty,"right");

            $harga       = convMoneyCustom($dk["harga"],0);
            $pjharga     = strlen($harga);
            $harga       = fixSpace(9,$pjharga,$harga,"right");

            $total       = convMoneyCustom($dk["total"],0);
            $pjtotal     = strlen($total);
            $total       = fixSpace(11,$pjtotal,$total,"right");

            if($jenisitem=="barang"){
                $nama   = $dk["namabarang"];
            }elseif($jenisitem=="kitchen"){
                $nama   = $dk["namakitchen"];
            }elseif($jenisitem=="room"){
                $nama   = $dk["namaroom"];
            }elseif($jenisitem=="lc"){
                $nama   = $dk["namajasa"];
            }

            $pjnama     = strlen($nama);
            $nama       = fixSpace(14,$pjnama,$nama,"left");

            $new = [];
            // $new["baris"] = $nama." ".$qty." ".$harga." ".$total;
            $new["baris"] = $nama." ".$qty;
          
            $datadetail[] = $new;
          }           
          
           
        $new["baris"] = "------------------------------------------";
        $datadetail[] = $new;

        }                              
       

        //cetak bukan paket

        $detail = $this->db->query("select a.*,
                      b.satuan,
                      c.nama as namabarang,
                      left(d.nama,14) as namajasa,
                      left(e.nama,14) as namakitchen,
                      left(f.nama,14) as namaroom
                      from 
                      t_penjualanoutletdet a
                      left join m_satuanbarang b on a.idsatuan = b.id
                      left join m_barang c on a.idbarang=c.id
                      left join m_guideservice d on a.idbarang=d.id
                      left join m_itemkitchen e on a.idbarang=e.id
                      left join m_rooms f on a.idbarang=f.id
                      where a.temp_id=$temp_id and a.isdeleted=0 and a.ytpaket='T'");
     
        
       
        foreach($detail->result_array() as $d){

            // Arif 
            $jenisitem = $d["jenisitem"];
            $satuan    = $d["satuan"];
            $pjsatuan     = strlen($satuan);
            $satuan       = fixSpace(6,$pjsatuan,$satuan,"right");

            $qty       = convMoneyCustom($d["qty"],2);
            $pjqty     = strlen($qty);
            $qty       = fixSpace(5,$pjqty,$qty,"right");

            $harga       = convMoneyCustom($d["harga"],2);
            $pjharga     = strlen($harga);
            $harga       = fixSpace(9,$pjharga,$harga,"right");

            $total       = convMoneyCustom($d["total"],2);
            $pjtotal     = strlen($total);
            $total       = fixSpace(11,$pjtotal,$total,"right");

            if($jenisitem=="barang"){
                $nama   = $d["namabarang"];
            }elseif($jenisitem=="kitchen"){
                $nama   = $d["namakitchen"];
            }elseif($jenisitem=="room"){
                $nama   = $d["namaroom"];
            }elseif($jenisitem=="lc"){
                $nama   = $d["namajasa"];
            }

            $pjnama     = strlen($nama);
            if(KELOMPOKAPLIKASI != "PENJUALAN"){
                $nama       = fixSpace(14,$pjnama,$nama,"left"); 
            }

            //onysaptanugraha


            $new = [];
            if(KELOMPOKAPLIKASI !="PENJUALAN"){
                $new["baris"] = $nama." ".$qty." ".$harga." ".$total;
            }else{
                $new["baris"] = $nama."
       ".$qty." ".$satuan." ".$harga." ".$total;
            }
            
          
            $datadetail[] = $new;
             
        }
      
        $hasil = array("databukti"=>$databukti,"datadetail"=>$datadetail);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function scan(){
        return $this->load->view($this->folderview . '/scan');
    }

    public function ajax_listDetAndroid()
    {
        $tabelDet         = $this->tabelDet;
        $column_orderDet  = $this->column_orderDet;
        $column_searchDet = $this->column_searchDet;
        $orderDet         = $this->orderDet;
        $temp_id          = $this->input->post("temp_id");
        $this->Model_penjualanoutlet->set_variableDet($tabelDet, $column_orderDet, $column_searchDet, $orderDet,$temp_id);
        $list             = $this->Model_penjualanoutlet->get_datatablesDetAndroid();

        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($list));
    }


    public function loadSinglePenjualanOutlet()
    {
       
        $temp_id          = $this->input->post("temp_id");
        $iddivisi          = $this->input->post("iddivisi");
        $query = "SELECT a.*, d.ketbayar, e.namalengkap as pelanggan
                FROM t_penjualanoutlet a
                LEFT JOIN m_bayar d ON a.idbayar=d.id
                LEFT JOIN m_pelanggan e ON a.idpelanggan=e.id
                WHERE a.isdeleted = 0
                AND a.iddivisi = '$iddivisi' and a.temp_id=$temp_id
                
                ";
        $dt = $this->db->query($query)->row_array();
        /*

        $row[] = $no;
            $row[] = $action;
            $row[] = $btnnobukti;
            // $row[] = $dt->status;
            $row[] = tglX2Indonesia($dt->tglinvoice);
            $row[] = $pelanggan;

            if(JENISAPLIKASI!="TOKOBESI" || COMPANY_ID!="CITRA UTAMA"){
                $row[] = $dt->ket;
            }
            
            $row[] = convMoneyCustom($dt->total,0);
            $row[] = convMoneyCustom($dt->potonganpenjualan,0);
            $row[] = convMoneyCustom($dt->dpp,0);

            if(JENISAPLIKASI=="penjualanoutlet"){

                $row[] = convMoneyCustom($dt->service_charge,0);
            }

            $row[] = convMoneyCustom($dt->pajak,0);
            $row[] = convMoneyCustom($dt->ongkoskirim,0);
            $row[] = convMoneyCustom($dt->grandakhir,0);
            $row[] = $dt->bayar;
            $row[] = convMoneyCustom($dt->sdhbayar,0);
            $row[] = convMoneyCustom($dt->blmbayar,0);

        */

        $list["nobukti"]    = $dt["nobukti"];
        $list["tglinvoice"] = tglX2Indonesia($dt["tglinvoice"]);
        $list["pelanggan"]  = $dt["pelanggan"];
        $list["temp_id"]      = $dt["temp_id"];
        $list["status"]      = $dt["status"];
        $list["bayar"]      = $dt["ketbayar"];
        $list["total"]      = convMoneyCustom($dt["total"],0);
        $list["potonganpenjualan"] = convMoneyCustom($dt["potonganpenjualan"],0);
        $list["dpp"] = convMoneyCustom($dt["dpp"],0);
        $list["pajak"] = convMoneyCustom($dt["pajak"],0);
        $list["ongkoskirim"] = convMoneyCustom($dt["ongkoskirim"],0);
        $list["grandakhir"] = convMoneyCustom($dt["grandakhir"],0);
        $list["sdhbayar"] = convMoneyCustom($dt["sdhbayar"],0);
        $list["blmbayar"] = convMoneyCustom($dt["blmbayar"],0);
        $list["inputbayar"] = convMoneyCustom($dt["inputbayar"],0);
        $list["kembalian"] = convMoneyCustom($dt["kembalian"],0);
        

        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($list));
    }

    public function ajax_listDet()
    {
        $tabelDet         = $this->tabelDet;
        $column_orderDet  = $this->column_orderDet;
        $column_searchDet = $this->column_searchDet;
        $orderDet         = $this->orderDet;
        $temp_id          = $this->uri->segment(4);
        $this->Model_penjualanoutlet->set_variableDet($tabelDet, $column_orderDet, $column_searchDet, $orderDet,$temp_id);
        $list             = $this->Model_penjualanoutlet->get_datatablesDet();

        // echo $this->db->last_query();
        $data   = array();
        $no     = 0;
        $master = $this->master;
        $edtbtn = $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "Y";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "Y";


        foreach ($list as $dt) {
            $no++;
            $id            = $dt->id;
            $idbarang      = $dt->idbarang;
            $nama          = $dt->namabarang;
            $status        = $dt->status;
            $ytpaket       = $dt->ytpaket;
            $idpaket       = $dt->idpaket;
            $iddetailpaket = $dt->iddetailpaket;
            $jenisitem     = $dt->jenisitem;
            $idkategori    = $dt->idkategori;
            $idtype        = $dt->idtype;
            $ytopsional    = $dt->ytopsional;
            $qty           = $dt->qty;
            $harga         = $dt->harga;
            $nourut         = $dt->nourut;

            if($status!="O"){
                $hpsdis = "disabled";
                $edtdis = "disabled";
            }

            if($status=="R"){
                $hpsdis = "disabled";
                $edtdis = "disabled";
            }

            $bisaedit = ($edtdis=="Y" && $dt->status=="O") ? "" : "disabled";
            $bisahapus = ($hpsdis=="Y" && $dt->status=="O") ? "" : "disabled";
           
          
            /*
            <button $bisaedit data-id='$id' data-toggle='tooltip' title='Edit'
                         data-ytpaket='$ytpaket' data-idpaket='$idpaket' data-iddetailpaket='$iddetailpaket' data-jenisitem='$jenisitem'
                        class='btn btn-primary btn-xs editdetailbarangjasa' >
                          <i class='fa fa-edit fa-md'></i>
                        </button>
            */

            
            
            $row = array();
            $row[] = $no;

            if($status=="O"){
                $idkomponen = "barang_$nourut";
                if($jenisitem=="barang"){
                    $value = $dt->idbarang;
                    $customquery = $this->iebarang[0]['customquery'];
                }elseif($jenisitem=="room"){
                    $value = $dt->idbarang;
                    if(COMPANY_ID=="BLESSCAFE"){
                        $customquery = $this->ieroom[0]['customquery'];
                    }else{
                        $customquery = $this->iejasa[0]['customquery'];
                     }
                   
                }elseif($jenisitem=="paket"){
                    $barang = $dt->namapaket;
                }elseif($jenisitem=="kitchen"){
                    $value = $dt->idbarang;
                    $customquery = $this->iekitchen[0]['customquery'];
                }elseif($jenisitem=="lc"){
                    $value = $dt->idbarang;
                    $customquery = $this->ielc[0]['customquery'];
                }

                    $send = [];
                    $send["customquery"] = $customquery;
                    $send["value"] = $value;
                    $send["base_kolom"] = "text";
                    $send["temp_id"] = $temp_id;
                    $send["iddetail"] = $id;
                    $send["jenisitem"] = $jenisitem;
                    $send["ytpaket"] = $ytpaket;
                    $send["idpaket"] = $idpaket;
                    $send["idkomponen"] = $idkomponen;
                    $send["no"] = $nourut;
                    $send["idbarang"] = $idbarang;
                    $send["iddetailpaket"] = $iddetailpaket;
                    $send["class"] = "ubahbarang";
                    $send["idkategori"] = $idkategori;
                    $send["idtype"] = $idtype;
                    $send["ytopsional"] = $ytopsional;
                    $send["qty"] = $qty;
                    $send["harga"] = $harga;
                    $send["action"] = "edit";
    
                    $barang = selCustomQuery($send);
    

            }else{

                if($jenisitem=="barang"){
                    $barang = $dt->namabarang;
                }elseif($jenisitem=="room"){
                    $barang = $dt->namaroom;
                }elseif($jenisitem=="paket"){
                    $barang = $dt->namapaket;
                }elseif($jenisitem=="kitchen"){
                    $barang = $dt->namakitchen;
                }elseif($jenisitem=="lc"){
                    $barang = $dt->namaguide;
                }

            }

            if($status=="O" && $ytpaket=="T"){
                $value = convMoneyCustom($dt->qty,1);
                // echo "this value $value";
                $idkomponen = "satuan_$nourut";
                $kodebarcode = getKodeBarcode($idbarang,$jenisitem);
                $qty = selCustomQueryQty("select id,nama as text from m_qty where isdeleted=0",$value,"text",$temp_id,$id,$jenisitem,$ytpaket,$idpaket,$idkomponen,$nourut,$value,$iddetailpaket,$kodebarcode);
            }else{
                $qty = convMoneyCustom($dt->qty,2);
            }
            

            $row[] = $barang;
            $row[] = $qty;
            $row[] = $dt->satuan;
            $row[] = convMoneyCustom($dt->harga,0);
            $row[] = convMoneyCustom($dt->total,0);


            if(JENISAPLIKASI=="penjualanoutlet"){
                // $jenis = ($dt->jenisitem=="barang") ? "cafe" : $dt->jenisitem;
                // $row[] = strtoupper($jenis);
                $type = getTypeBarang($idtype);
                $row[] = $type;
            }

            $row[] = "<div class='btn-group' >
                        <button $bisahapus  data-temp_id='$temp_id' data-item='$nama' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                            data-ytpaket='$ytpaket' data-idpaket='$idpaket' data-iddetailpaket='$iddetailpaket' data-jenisitem='$jenisitem'
                            class='btn btn-warning btn-xs hapusdetailbarangjasa'>
                          <i class='fa fa-trash fa-md'></i>
                        </button>
                    </div>";

            
            $data[] = $row;

        }

        //group by paket 
        $isipaket = $this->db->query("select a.idpaket,a.status,a.urutpaket from $tabelDet where a.temp_id=$temp_id and a.isdeleted=0  and 
                                      a.ytpaket='Y'  group by a.urutpaket,a.idpaket")->result_array();
        // echo $this->db->last_query();

        foreach($isipaket as $isi){ // per group paket
            $idpaket = $isi["idpaket"];
            $status  = $isi["status"];
            $urutpaket  = $isi["urutpaket"];
            $bisahapus = ($hpsdis=="Y" && $status=="O") ? "" : "disabled";
            $judulpaket = judulpaket($idpaket);
            $no++;
            $row   = array();
            $row[] = $no;
            $row[] = "<b>PAKET ".$judulpaket."</b>";
            $row[] = "";
            $row[] = "";
            $row[] = "";
            $row[] = "";
            $row[] = "";
            $row[] = "<div class='btn-group' >
                            <button $bisahapus data-urutpaket='$urutpaket'  data-temp_id='$temp_id' data-item='$judulpaket' data-toggle='tooltip' title='Hapus'
                                data-idpaket='$idpaket'
                                class='btn btn-warning btn-xs hapuspaket'>
                              <i class='fa fa-trash fa-md'></i>
                            </button>
                        </div>";
            
            $data[]  = $row;

            $querypaket = isipaket($temp_id,$idpaket,$urutpaket);
            // echo $querypaket;
            $list2 = $this->db->query($querypaket)->result();
            foreach($list2 as $dt2){ //rincian per paket
                // print_r($dt2);
                $id            = $dt2->id;
                $idbarang      = $dt2->idbarang;
                $nama          = $dt2->namabarang;
                $status        = $dt2->status;
                $ytpaket       = $dt2->ytpaket;
                $idpaket       = $dt2->idpaket;
                $iddetailpaket = $dt2->iddetailpaket;
                $idkategori    = $dt2->idkategori;
                $idtype        = $dt2->idtype;
                $jenisitem     = $dt2->jenisitem;
                $ytopsional    = $dt2->ytopsional;
                $qty           = $dt2->qty;
                $harga         = $dt2->harga;
    
                /*
                <button $bisaedit data-id='$id' data-toggle='tooltip' title='Edit'
                             data-ytpaket='$ytpaket' data-idpaket='$idpaket' data-iddetailpaket='$iddetailpaket' data-jenisitem='$jenisitem'
                            class='btn btn-primary btn-xs editdetailbarangjasa' >
                              <i class='fa fa-edit fa-md'></i>
                            </button>
                */

               
                
                $row = array();
                $row[] = "";
    
                if($status=="O" && $ytopsional=="Y"){
                    $idkomponen = "barang_$no";
                    if($jenisitem=="barang"){
                        $value = $dt2->idbarang;
                        $customquery = getBarangPaket($idkategori,$idtype);
                    }elseif($jenisitem=="room"){
                        $value = $dt2->idbarang;
                        $customquery = getBarangPaket($idkategori,$idtype);
                    }elseif($jenisitem=="kitchen"){
                        $value = $dt2->idbarang;
                        $customquery = getBarangPaket($idkategori,$idtype);
                    }elseif($jenisitem=="lc"){
                        $value = $dt2->idbarang;
                        $customquery = getBarangPaket($idkategori,$idtype);
                    }
                   
                    $send = [];
                    $send["customquery"] = $customquery;
                    $send["value"] = $value;
                    $send["base_kolom"] = "text";
                    $send["temp_id"] = $temp_id;
                    $send["iddetail"] = $id;
                    $send["jenisitem"] = $jenisitem;
                    $send["ytpaket"] = $ytpaket;
                    $send["idpaket"] = $idpaket;
                    $send["idkomponen"] = $idkomponen;
                    $send["no"] = $no;
                    $send["idbarang"] = $idbarang;
                    $send["iddetailpaket"] = $iddetailpaket;
                    $send["class"] = "ubahbarangpaket";
                    $send["idkategori"] = $idkategori;
                    $send["idtype"] = $idtype;
                    $send["ytopsional"] = $ytopsional;
                    $send["qty"] = $qty;
                    $send["harga"] = $harga;
                    $send["action"] = "edit";
    
                    $barang = selCustomQuery($send);
    
                }else{
    
                    if($jenisitem=="barang"){
                        $barang = $dt2->namabarang;
                    }elseif($jenisitem=="room"){
                        $barang = $dt2->namaroom;
                    }elseif($jenisitem=="paket"){
                        $barang = $dt2->namapaket;
                    }elseif($jenisitem=="kitchen"){
                        $barang = $dt2->namakitchen;
                    }elseif($jenisitem=="lc"){
                        $barang = $dt2->namaguide;
                    }
    
                }
    
                

                $qty = convMoneyCustom($dt2->qty,2);
                
    
                $row[] = $barang;
                $row[] = $qty;
                $row[] = $dt2->satuan;
                $row[] = convMoneyCustom($dt2->harga,0);
                $row[] = convMoneyCustom($dt2->total,0);
    
    
                if(JENISAPLIKASI=="penjualanoutlet"){
                    // $jenis = ($dt2->jenisitem=="barang") ? "cafe" : $dt2->jenisitem;
                    // $row[] = strtoupper($jenis);
                    $type = getTypeBarang($idtype);
                    $row[] = $type;
                }

                $cekGagal = cekGagal($id);
                $Sukses = $cekGagal["Sukses"];
                $Pesan = $cekGagal["Pesan"];

                if($Sukses=="T"){
                    $btngagal = "<button  data-toggle='tooltip' title='$Pesan' class='btn btn-danger btn-xs' >
                                    <i class='fa fa-window-close fa-md'></i> !!
                                 </button>";
                }else{
                    $btngagal = "";
                }
    
                 $row[] = $btngagal;
    
                
                $data[] = $row;

            } // end rincian per paket
        } // end per group paket

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_penjualanoutlet->count_allDet(),
            "recordsFiltered" => $this->Model_penjualanoutlet->count_filteredDet(),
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

        $master = $this->master;
        $tabelDetSession = $master["tabeldet"];
        $this->session->set_userdata("$tabelDetSession","Ready");

        $c2 = $this->db->query("select idpelanggan from $tabel where temp_id=$temp_id")->row_array();
        $idpelanggan = $c2["idpelanggan"];
        // echo "ini idpelanggan $idpelanggan";
        $c = $this->db->query("select a.idjenis from m_pelanggan a 
                                      where a.id='$idpelanggan' ")->row_array();
        $idjenis = $c["idjenis"];

        // echo "ini idjenis $idjenis";

        $idkelompokstokoutlet = getIdKelompokBarang("STOK OUTLET");


        $query =   "SELECT a.id,
                    concat(a.kode,' # ',a.nama,' # Rp.',REPLACE(CONVERT(FORMAT(ifnull(e.harga,0), 0) using utf8 ),',','.'), ' per ',b.satuan) as 
                    nama FROM m_barang a 
                    left join m_satuanbarang b 
                    on a.idsatuan=b.id
                    LEFT JOIN 
                    (
                    SELECT * FROM hargajualbarang WHERE idtypeharga='$idjenis'
                    )
                    as e on e.idbarang=a.id 
                    left join m_kelompokbarang d on a.idkelompok=d.id
                    
                    where e.harga>0 and a.isdeleted=0 and d.id='$idkelompokstokoutlet'";
                    

        $ie_detail = array(
            array("nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" =>   $query,
                "base_kolom" => "nama", "base_tabel" => "m_yt",
                "unik" => "Y", "required" => "Y"),
            array("nm" => "qty", "label" => "Qty", "maxlength" => 5,
                "jns" => "angka", "readonly" => false,"iddefault"=>1,
                "customquery" => "select id,concat(kode,' - ',namalengkap) as pelanggan from m_mitrausaha where hps=0 and idtype=1",
                "base_kolom" => "pelanggan", "base_tabel" => "m_mitrausaha",
                "unik" => "T", "required" => "Y"),
            array("nm" => "idsatuan", "label" => "Satuan", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" =>   "select * from m_satuanbarang where isdeleted=0",
                "base_kolom" => "satuan", "base_tabel" => "m_yt",
                "unik" => "Y", "required" => "Y"),    
        );


        /*
        $action          = $this->input->post('action');
        $data['act']     = $action;

        $jenisitem =  $this->input->post("jenisitem");
        if($jenisitem=="paket"){
            $iedetail = $this->iepaket;
        }elseif($jenisitem=="room"){
            $iedetail = $this->ieroom;
        }elseif($jenisitem=="barang"){
            $iedetail = $this->iebarang;
           
        }elseif($jenisitem=="kitchen"){
            $iedetail = $this->iekitchen;
        }elseif($jenisitem=="lc"){
            $iedetail = $this->ielc;
        }

        $data["jenisitem"] = $this->input->post("jenisitem");

        $data['master']  = $this->master;

        $data["temp_id"] = $this->input->post("temp_id");
        $data["items"]   = $iedetail;
       
        return $this->load->view($this->folderview . '/iEAddDetailBarangJasa', $data);

        */

        $data["jenisitem"] = $this->input->post("jenisitem");
        $data['master']    = $this->master;


        $data['items']   = $ie_detail;
        $data["temp_id"] = $this->input->post("temp_id");
        return $this->load->view($this->folderview . '/iEAddDetail', $data);
    }

    public function iEAddDetailBarangJasa()
    {
        $action          = $this->input->post('action');
        $data['act']     = $action;

        $jenisitem =  $this->input->post("jenisitem");
        if($jenisitem=="paket"){
            $iedetail = $this->iepaket;
        }elseif($jenisitem=="room"){
            if(COMPANY_ID=="BLESSCAFE"){
                $iedetail = $this->ieroom;
            }else{
                $iedetail = $this->iejasa;
            }
            
        }elseif($jenisitem=="barang"){

            $temp_id         = $this->input->post("temp_id");
            $tabel           = $this->tabel;

            $master = $this->master;
            $tabelDetSession = $master["tabeldet"];
            $this->session->set_userdata("$tabelDetSession","Ready");

            $c2 = $this->db->query("select idpelanggan from $tabel where temp_id=$temp_id")->row_array();
            $idpelanggan = $c2["idpelanggan"];
           
            $c = $this->db->query("select a.idjenis from m_pelanggan a 
                                        where a.id='$idpelanggan' ")->row_array();
            $idjenis = $c["idjenis"];

        // echo "ini idjenis $idjenis";


            $query =   "SELECT a.id,
                        concat(a.kode,' # ',a.nama,' # Rp.',REPLACE(CONVERT(FORMAT(ifnull(e.harga,0), 0) using utf8 ),',','.'), ' per ',b.satuan) as 
                        nama FROM m_barang a 
                        left join m_satuanbarang b 
                        on a.idsatuan=b.id
                        LEFT JOIN 
                        (
                        SELECT * FROM hargajualbarang WHERE idtypeharga='$idjenis'
                        )
                        as e on e.idbarang=a.id where e.harga>0 and a.isdeleted=0";
                    

            $iedetail = array(
                array("nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
                    "jns" => "selcustomquery", "readonly" => false,
                    "customquery" =>   $query,
                    "base_kolom" => "nama", "base_tabel" => "m_yt",
                    "unik" => "Y", "required" => "Y"),
                array("nm" => "qty", "label" => "Qty", "maxlength" => 5,
                    "jns" => "angka", "readonly" => false,"iddefault"=>1,
                    "customquery" => "select id,concat(kode,' - ',namalengkap) as pelanggan from m_mitrausaha where hps=0 and idtype=1",
                    "base_kolom" => "pelanggan", "base_tabel" => "m_mitrausaha",
                    "unik" => "T", "required" => "Y"),
               
            );



            // $iedetail = $this->iebarang;
           
        }elseif($jenisitem=="kitchen"){
            $iedetail = $this->iekitchen;
        }elseif($jenisitem=="lc"){
            $iedetail = $this->ielc;
        }

        $data["jenisitem"] = $this->input->post("jenisitem");

        $data['master']  = $this->master;

        $data["temp_id"] = $this->input->post("temp_id");
        $data["items"]   = $iedetail;
       
        return $this->load->view($this->folderview . '/iEAddDetailBarangJasa', $data);
    }

    public function pilihpelanggan(){
       

        $idpelangganbaru = $this->input->post("id");
        $temp_id = $this->input->post("temp_idpenjualan");

        $hasil         = $this->Model_penjualanoutlet->updateTypeHarga($idpelangganbaru, $temp_id);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));

    }


    public function loadsatuan(){
        $idbarang = $this->input->post("idbarang");
        $temp_id  = $this->input->post("temp_id");
      
        $c2 = $this->db->query("select a.idpelanggan from t_penjualanoutlet a 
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

        $hasil = $this->Model_penjualanoutlet->savehargabeli();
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
        $data["rec"] = $this->db->query("select * from m_penjualanoutlet where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/setpelanggan', $data);
    }

    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_penjualanoutlet->saveM7($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_penjualanoutlet->saveAkses();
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
        $hasil = $this->Model_penjualanoutlet->hpsM7($tabelmaster, $syarathapus, $id);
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
        $hasil= $this->Model_penjualanoutlet->hapusdetail($tabeldetail,$tabelmaster, $syarathapus, $id, $temp_id,$controller);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
        
    }
    public function hapusdatadetailbarangjasa()
    {
        $master = $this->master;
        $tabeldetail = $this->tabelDet;
        $tabelmaster = $this->tabel;
        $controller = $master["controller"];
        $syarathapus = $master['syarathapusDet'];
        $id = $this->input->post("id");
        $temp_id = $this->input->post("temp_id");
        $hasil= $this->Model_penjualanoutlet->hapusdatadetailbarangjasa($tabeldetail,$tabelmaster, $syarathapus, $id, $temp_id,$controller);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    public function hapuspaket()
    {

        $master = $this->master;
        $tabeldetail = $this->tabelDet;
        $tabelmaster = $this->tabel;
        $controller = $master["controller"];
        $syarathapus = $master['syarathapusDet'];
        $id = $this->input->post("id");
        $temp_id = $this->input->post("temp_id");
        $hasil= $this->Model_penjualanoutlet->hapuspaket($tabeldetail,$tabelmaster, $syarathapus, $id, $temp_id,$controller);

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
                    $penjualanoutlet = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($penjualanoutlet);
                    if ($banyak == 7) {

                        $type = str_replace("\"", "", $penjualanoutlet[2]);
                        $merk = str_replace("\"", "", $penjualanoutlet[3]);
                        $satuan = str_replace("\"", "", $penjualanoutlet[4]);
                        $kategori = str_replace("\"", "", $penjualanoutlet[5]);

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
                    $penjualanoutlet = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($penjualanoutlet);
                    if ($banyak == 7) {
                        // 0           1,       2        3        4       5          6
                        //"PART_NO","NM_BRG","TY_BRG","MR_BRG","SATUAN","KT_BRG","JML_STOK"
                        $kode = str_replace("\"", "", $penjualanoutlet[0]);
                        $nama = str_replace("\"", "", $penjualanoutlet[1]);
                        $new["kode"] = $kode;
                        $new["nama"] = $nama;
                        $new["useri"] = $this->session->userdata("username");
                        $new["created"] = date("Y-m-d H:i:s");
                        $new["ytupload"] = "Y";
                        $new["isdeleted"] = 0;

                        $type = str_replace("\"", "", $penjualanoutlet[2]);
                        $merk = str_replace("\"", "", $penjualanoutlet[3]);
                        $satuan = str_replace("\"", "", $penjualanoutlet[4]);
                        $kategori = str_replace("\"", "", $penjualanoutlet[5]);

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
                                $this->db->insert("m_penjualanoutlet", $new);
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
