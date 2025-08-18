<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bayarjasaorang extends CI_Controller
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
        ($this->isglobal == "Y") ? $this->load->model('global/Model_bayarjasaorang') : $this->load->model($this->scope . '/Model_bayarjasaorang');
        $this->folderview = ($this->isglobal == "Y") ? "global/bayarjasaorang" : $this->scope . "/bayarjasaorang";
        $this->things = "Bayarjasaorang";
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
            "tabel" => "t_bayarjasaorang",
            "tabeldet" => "t_bayarjasaorangdet",
            "save_master" => "savemaster",
            "save_detail" => "savedetail",
            "idTabel" => "data-table", // id tabel,
            "idTabelDet" => "data-tabledet", // id tabel,
            "id_name" => "idM7", // id data per row
            "tampilkolom" => array("#", "Action", "Nobukti", "Tanggal","Tgl Valuta","Tgl Retur","Jasa", "Total", "Status"),
            "tampilkolomdet" => array("#", "Action","", "Nobukti Jual", "Tanggal","Jasa" ,"Qty","Harga","Total"),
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
        $this->tabel = "t_bayarjasaorang a";
        $this->tabelDet = "t_bayarjasaorangdet a";

        $this->column_order = array(null, null, "a.nobukti","a.ket");
        $this->column_search = array("a.nobukti","a.ket");
        $this->order = array("a.created" => "desc");

        $this->column_orderDet = array(null, null, "a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompokbayarjasaorang");
        $this->column_searchDet = array("a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompokbayarjasaorang");
        $this->orderDet = array("a.num" => "asc");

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
                "customquery" => "select id,type from m_typebayarjasaorang where isdeleted=0",
                "base_kolom" => "type", "base_tabel" => "m_merkbayarjasaorang",
                "unik" => "T", "required" => "Y"),

            array("nm" => "idmerk", "label" => "Merk", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,merk from m_merkbayarjasaorang where isdeleted=0",
                "base_kolom" => "merk", "base_tabel" => "m_merkbayarjasaorang",
                "unik" => "T", "required" => "Y"),

            array("nm" => "idsatuan", "label" => "Satuan", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,satuan from m_satuanbayarjasaorang where isdeleted=0",
                "base_kolom" => "satuan", "base_tabel" => "m_merkbayarjasaorang",
                "unik" => "T", "required" => "Y"),

            array("nm" => "idkategori", "label" => "Kategori", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,kategori from m_kategoribayarjasaorang where isdeleted=0",
                "base_kolom" => "kategori", "base_tabel" => "m_merkbayarjasaorang",
                "unik" => "T", "required" => "Y"),
            array("nm" => "idkelompok", "label" => "Kelompok", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,kelompokbayarjasaorang from m_kelompokbayarjasaorang where isdeleted=0",
                "base_kolom" => "kelompokbayarjasaorang", "base_tabel" => "m_merkbayarjasaorang",
                "unik" => "T", "required" => "Y"),

            array("nm" => "idsuplier", "label" => "Suplier", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,nama from m_suplier where isdeleted=0",
                "base_kolom" => "nama", "base_tabel" => "m_merkbayarjasaorang",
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
            array("nm" => "tglvaluta", "label" => "Tgl Valuta", "maxlength" => 100,
                "jns" => "date", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
            // array("nm" => "ket", "label" => "Uraian", "maxlength" => 100,
            //     "jns" => "text", "readonly" => false,
            //     "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            //     "unik" => "T", "required" => "Y"),
             array("nm" => "idjasaorang", "label" => "Jasa", "maxlength" => 100,
                "jns" => "combocustomquery", "readonly" => false,
                "customquery" => "select id,concat(kode,' - ',nama) as nama from m_guideservice where isdeleted=0 order by kode asc",
                "base_kolom" => "nama", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),    
             array("nm" => "idakun", "label" => "Akun Bayar", "maxlength" => 100,
                "jns" => "combocustomquery", "readonly" => false,
                "customquery" => "SELECT a.id, CONCAT(c.nokat, b.urut, '.', a.noakun,' - ',a.akun) AS akun,
                                  d.ap FROM m_akun a LEFT JOIN m_urutbb b 
                                  ON b.id=a.idurut 
                                  LEFT JOIN m_kategoribb c 
                                  ON c.id=b.idkat 
                                  LEFT JOIN m_ap d 
                                  ON d.id=a.idap 
                                  WHERE a.isdeleted = 0 and (b.urut='02' or b.urut='01') and c.nokat='1' ",
                "base_kolom" => "akun", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),      
                // array("nm" => "nilaibayar", "label" => "Nilai Bayar", "maxlength" => 100,
                // "jns" => "formatmoney", "readonly" => false,
                // "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                // "unik" => "T", "required" => "T"),  
            // array("nm" => "ytpajak", "label" => "PPN", "maxlength" => 100,
            //     "jns" => "checkbox", "readonly" => false,
            //     "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            //     "unik" => "T", "required" => "Y"),    

            array("nm" => "status", "label" => "Status", "maxlength" => 100,
                "jns" => "plaintext", "readonly" => true,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),

        );
        $this->ie_detail = array(
            array("nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
                "jns" => "combocustomquery", "readonly" => false,
                "customquery" =>   "select a.id,
                                    concat(a.kode,' # ',a.nama,' # Rp.',REPLACE(CONVERT(FORMAT(ifnull(e.harga,0), 0) using utf8 ),',','.')   ) as nama
                                    from m_barang a 
                                    left join 
                                    ( select a.*,concat(b.kode,' - ',b.nama) as namanya from
                                    hargabelibarang a
                                    left join m_suplier b on a.idsuplier=b.id
                                    where a.ypakai='Y'
                                    ) e on e.idbarang=a.id
                                    where a.isdeleted=0",
                "base_kolom" => "nama", "base_tabel" => "m_yt",
                "unik" => "Y", "required" => "Y"),
            array("nm" => "qty", "label" => "Qty", "maxlength" => 3,
                "jns" => "angka", "readonly" => false,
                "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                "unik" => "T", "required" => "Y"),
            array("nm" => "harga", "label" => "Harga", "maxlength" => 3,
                "jns" => "angka", "readonly" => false,
                "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                "unik" => "T", "required" => "Y"),    
            

        );
    }

    function retur(){
        $this->db->trans_begin();
        $temp_id = $this->input->post("temp_id");
        $master = $this->master;
        $tabel = $master["tabel"];
        $tabeldetail = $master["tabeldet"];
        $Sukses = "Y";
        $Pesan  = "Berhasil";

        //cek status 
        $cek = $this->db->query("select status from $tabel where temp_id=$temp_id")->row_array();
        $status = $cek["status"];
        if($status!="C"){
            $Sukses = "T";
            $Pesan  = "Status Bukan C, Gagal Retur";
        }

        if($Sukses=="Y"){

            $tude = date("Y-m-d");
            $update = array("status"=>"R","tglretur"=>$tude,"userr"=>$this->session->userdata("username"),"timeretur"=>date("Y-m-d H:is"));
            $this->db->where("temp_id",$temp_id);
            $this->db->update("$tabel",$update);
           
            $databukti = $this->db->query("select * from $tabel where temp_id=$temp_id")->row_array();
            $idakunbayar = $databukti["idakun"];

            $forbb["nobukti"]    = $databukti["nobukti"];
            $forbb["iddivisi"]   = $databukti["iddivisi"];
            $forbb["user"]       = $this->session->userdata("username");
            $forbb["isdeleted"]  = 0;
            $forbb["created"]    = date("Y-m-d H:i:s");
            $forbb["temp_id"]    = $databukti["temp_id"];
            $forbb["controller"] = $master["controller"];
            $forbb["scope"]      = $master["scope"];
            $forbb["tglposting"] = date("Y-m-d");

            $detail = $this->db->query("select * from $tabeldetail where isdeleted=0 and temp_id=$temp_id")->result_array();

            foreach ($detail as $by) {
               $iddet      = $by["id"];
                $total      = $by["total"];
                $idbarang   = $by["idbarang"];
                $db         = SGShowOne("$idbarang");
                $namabarang = $db["justbarang"];

                $nobukti    = $by["nobukti"];
                $qty        = convMoneyCustom($by["qty"],0);
                $harga      = convMoneyCustom($by["hpp"],0);
                $total      = $by["total"];
                $iddetail   = $by["iddetail"];
                $tglinvoice = tglX2Indonesia($by["tglinvoice"]);

                $ket        = "Retur Bayar Jasa $namabarang, Bukti $nobukti Tgl $tglinvoice";
                
                $bbbayar            = $forbb;
                $bbbayar["idakun"]  = $idakunbayar;
                $bbbayar["dk"]      = "1"; // 1=Debet , 2 = Kredit
                $bbbayar["nominal"] = $total;
                $bbbayar["uraian"]  = $ket;
                insertBukuBesar($bbbayar);

                $bbhutangbon            = $forbb;
                $bbhutangbon["idakun"]  = getAkunBB("hutangjasaorang");
                $bbhutangbon["dk"]      = "2"; // 1=Debet , 2 = Kredit
                $bbhutangbon["nominal"] = $total;
                $bbhutangbon["uraian"]  = $ket;
                insertBukuBesar($bbhutangbon);

                $this->db->query("update t_penjualandet set sdhbayarjasaorang='O' where id='$iddetail'");
                //skrg yang log
                $dtz = $this->db->query("select * from t_penjualandet where id='$iddetail'")->row_array();

                $log_kitchen["idbarang"]    = $idbarang;
                $log_kitchen["iddetail"]    = $iddetail;
                $log_kitchen["ytpaket"]     = $dtz["ytpaket"];

                $ytpaket                    = $dtz["ytpaket"];
                $idpaket                    = $dtz["idpaket"];

                if($ytpaket=="Y"){
                    $tr = PaketShowOne($idpaket);
                    $namapaket = $tr["nama"];
                }else{
                    $namapaket = "";
                }

                $logjasaorang["idjasaorang"] = $idbarang;
                $logjasaorang["iddetail"]    = $iddetail;
                $logjasaorang["ytpaket"]     = $ytpaket;
                $logjasaorang["namapaket"]   = $namapaket;
                $logjasaorang["nobukti"]     = $databukti["nobukti"];;
                $logjasaorang["tgl"]         = $databukti["tglretur"];
                $logjasaorang["qty"]         = $by["qty"];
                $logjasaorang["hpp"]         = $by["hpp"];
                $logjasaorang["total"]       = $total;
                $logjasaorang["hjual"]       = $dtz["harga"];
                $logjasaorang["totaljual"]   = $dtz["total"];
                $logjasaorang["iddivisi"]    = $databukti["iddivisi"];
                $logjasaorang["created"]     = date("Y-m-d H:i:s");
                $logjasaorang["useri"]       = $databukti["useri"];
                $logjasaorang["temp_id"]     = $databukti["temp_id"];
                $logjasaorang["controller"]  = $master["controller"];
                $logjasaorang["scope"]       = $master["scope"];
                $logjasaorang["dk"]          = "2";
                $logjasaorang["ket"]         = $ket;

                $this->db->insert("log_jasaorang",$logjasaorang);

                $bulan = date("m");
                $tahun = date("Y");
                $iddivisi = $this->session->userdata("iddivisi");
                updateJasaOrangBulanan($idbarang,$iddivisi,$bulan,$tahun);

                //skrg yang log
            }


           
        }

        $this->db->trans_commit();

        $hasil = array("Sukses"=>$Sukses,"Pesan"=>$Pesan);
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
        $hasil         = $this->Model_bayarjasaorang->savemaster($master, $items,$mode);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }

  

    public function savedetail()
    {
        $master        = $this->master;
        $items         = $this->ie_detail;
        $hasil         = $this->Model_bayarjasaorang->savedetail($master, $items);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }

    public function hapusdetailcentang(){

        $data = $_POST;
        $itemhapus = $data["id"];
        foreach($itemhapus as $i){
            $now = date("Y-m-d H:i:s");

            $master = $this->master;
            $tabeldetail = $this->tabelDet;
            $cek = $this->db->query("select temp_id from $tabeldetail where id='$i'")->row_array();
            $tabelmaster = $this->tabel;
            $controller  = $master["controller"];
            $syarathapus = $master['syarathapusDet'];
            $id          = $i;
            $temp_id     = $cek["temp_id"];
            $this->Model_bayarjasaorang->hapusdetail($tabeldetail,$tabelmaster, $syarathapus, $id, $temp_id,$controller);
        }

        $hasil = array("Sukses"=>"Y","Pesan"=>"Hapus Selected Berhasil");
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

        
        $cek = $this->db->query("select *,date_format(tglinvoice,'%d/%/m%/Y') as tanggal,
                                 format(ifnull(total,0),0) as total,
                                 format(ifnull(pajak,0),0) as pajak,
                                 format(ifnull(grandtotal,0),0) as grandtotal,
                                 format(ifnull(blmbayar,0),0) as blmbayar,
                                 format(ifnull(sdhbayar,0),0) as sdhbayar
        
        from $tabel where temp_id=$temp_id");
       
        if($cek->num_rows()==0){
            $action = "add";
            $status = "O";
            $statusadddetail = "T";
            $iddivisiinput = "";
            $tanggalbukti  = date("d/m/Y");
            $total = "0";
            $pajak = "0";
            $grandtotal = "0";
            $blmbayar = "0";
            $sdhbayar = "0";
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
            $total = $y["total"];
            $pajak = $y["pajak"];
            $grandtotal = $y["grandtotal"];
            $blmbayar = $y["blmbayar"];
            $sdhbayar = $y["sdhbayar"];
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

        $master["tampiltotal"] = [
                                 "total" => $total,
                                 "pajak" => $pajak,
                                 "grandtotal" => $grandtotal,
                                 "blmbayar" => $blmbayar,
                                 "sdhbayar" => $sdhbayar

                                 ];
        $master["status"]     = $status;
        $master["action"]     = $action;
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
            "assets/js/app/sevensmarts_pelunasan.js?version=".$this->lastversion,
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
        $this->Model_bayarjasaorang->set_variable($tabel, $column_order, $column_search, $order);
        $list = $this->Model_bayarjasaorang->get_datatables();
        $data = array();
        $no = $_POST['start'];
        $master = $this->master;
        $edtbtntransaksi = $master['edtbtntransaksi'];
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

            if($status!="O"){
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

            $action = "<div class='btn-group' >
                        <button $edtdis data-temp_id='$temp_id' data-id='$id' data-toggle='tooltip' title='Edit'
                        class='btn btn-primary btn-xs $edtbtntransaksi'>
                        <i class='fa fa-edit fa-md'></i>
                        </button>

                        <button $hpsdis data-item='$dt->nobukti' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                        class='btn btn-danger btn-xs $hpsbtn'>
                        <i class='fa fa-trash fa-md'></i>
                        </button>
                    </div>";

            // "tampilkolom" => array("#","Action" ,"Kode","Nama","Type","Merk","Satuan","Kategori","Kelompok","Suplier","Harga Beli","PPN"),
            $row[] = $no;
            $row[] = $action;

      //"tampilkolom" => array("#", "Action", "Nobukti", "Tanggal","Tgl Valuta","Suplier", "Total", "Status"),
            $row[] = $dt->nobukti;
            $row[] = tglX2Indonesia($dt->tglinvoice);
            $row[] = tglX2Indonesia($dt->tglvaluta);
            $row[] = ($dt->tglretur=="") ? "" : tglX2Indonesia($dt->tglretur);

            $idjasaorang = $dt->idjasaorang;
            $dz          = SGShowOne($idjasaorang);
            
            
            $row[] = $dz["justbarang"];
            // $row[] = $dt->ket;
            $row[] = convMoney($dt->total);
            $row[] = $dt->status;

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_bayarjasaorang->count_all(),
            "recordsFiltered" => $this->Model_bayarjasaorang->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    

    public function ajax_listDet()
    {
        $tabelDet = $this->tabelDet;
        $column_orderDet = $this->column_orderDet;
        $column_searchDet = $this->column_searchDet;
        $orderDet = $this->orderDet;
        $temp_id = $this->uri->segment(4);
        $this->Model_bayarjasaorang->set_variableDet($tabelDet, $column_orderDet, $column_searchDet, $orderDet,$temp_id);
        $list = $this->Model_bayarjasaorang->get_datatablesDet();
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
            if($status!="O"){
                $hpsdis = "disabled";
                $edtdis = "disabled";
            }

            $nobukti = $dt->nobukti;
           
            $row[] = $no;

            $row[] = "<div class='btn-group' >
                        <button $hpsdis data-temp_id='$temp_id' data-item='$nobukti' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                        class='btn btn-danger btn-xs hapusdetail'>
                        <i class='fa fa-trash fa-md'></i>
                        </button>
                    </div>";
 //"tampilkolomdet" => array("#", "Action","", "Nobukti Jual", "Tanggal","Item" ,"Qty","Harga","Total"),
            $row[]    = $dt->id; //tglX2Indonesia($dt->tglinvoice);
            $row[]    = $dt->nobukti; //tglX2Indonesia($dt->tglinvoice);
            $row[]    = tglX2Indonesia($dt->tglinvoice);
            $idbarang = $dt->idbarang;
            $barang   = SGShowOne($idbarang);
            $row[]    = $barang["justbarang"];
            $row[]    = convMoneyCustom($dt->qty,0);
            $row[]    = convMoneyCustom($dt->hpp,0);
            $row[]    = convMoneyCustom($dt->total,0);
            $data[]   = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_bayarjasaorang->count_allDet(),
            "recordsFiltered" => $this->Model_bayarjasaorang->count_filteredDet(),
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

        $c2 = $this->db->query("select idsuplier from $tabel where temp_id=$temp_id")->row_array();
        $idsuplier = $c2["idsuplier"];
        $query = "SELECT a.id,
                    concat(a.kode,' # ',a.nama,' # Rp.',REPLACE(CONVERT(FORMAT(ifnull(e.harga,0), 0) using utf8 ),',','.')) as 
                    nama FROM m_barang a 
                    LEFT JOIN 
                    (
                    SELECT a.* FROM hargabelibarang a left join 
                    m_suplier b on a.idsuplier=b.id WHERE a.ypakai='Y' and b.idjenis=2 
                    )
                    as e on e.idbarang=a.id where e.harga>0";
                    
     /*   if($idsuplier=="EXTERNAL"){
                    
        
    }else{
            $query = "SELECT a.id,
                        concat(a.kode,' # ',a.nama,' # Rp.',REPLACE(CONVERT(FORMAT(ifnull(e.harga,0), 0) using utf8 ),',','.')) as 
                        nama FROM m_barang a 
                        LEFT JOIN 
                        (
                        SELECT * FROM hargabelibarang WHERE ypakai='Y' and idsuplier='$idsuplier'
                        )
                        as e on e.idbarang=a.id where e.harga>0";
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
                "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                "unik" => "T", "required" => "Y"),
            array("nm" => "harga", "label" => "Harga", "maxlength" => 20,
                "jns" => "angka", "readonly" => false,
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

        $hasil = $this->Model_bayarjasaorang->savehargabeli();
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
        $data["rec"] = $this->db->query("select * from m_bayarjasaorang where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/setsuplier', $data);
    }

    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_bayarjasaorang->saveM7($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_bayarjasaorang->saveAkses();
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
        $hasil = $this->Model_bayarjasaorang->hpsM7($tabelmaster, $syarathapus, $id);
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
        $hasil= $this->Model_bayarjasaorang->hapusdetail($tabeldetail,$tabelmaster, $syarathapus, $id, $temp_id,$controller);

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
                    $bayarjasaorang = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($bayarjasaorang);
                    if ($banyak == 7) {

                        $type = str_replace("\"", "", $bayarjasaorang[2]);
                        $merk = str_replace("\"", "", $bayarjasaorang[3]);
                        $satuan = str_replace("\"", "", $bayarjasaorang[4]);
                        $kategori = str_replace("\"", "", $bayarjasaorang[5]);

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
                    $bayarjasaorang = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($bayarjasaorang);
                    if ($banyak == 7) {
                        // 0           1,       2        3        4       5          6
                        //"PART_NO","NM_BRG","TY_BRG","MR_BRG","SATUAN","KT_BRG","JML_STOK"
                        $kode = str_replace("\"", "", $bayarjasaorang[0]);
                        $nama = str_replace("\"", "", $bayarjasaorang[1]);
                        $new["kode"] = $kode;
                        $new["nama"] = $nama;
                        $new["useri"] = $this->session->userdata("username");
                        $new["created"] = date("Y-m-d H:i:s");
                        $new["ytupload"] = "Y";
                        $new["isdeleted"] = 0;

                        $type = str_replace("\"", "", $bayarjasaorang[2]);
                        $merk = str_replace("\"", "", $bayarjasaorang[3]);
                        $satuan = str_replace("\"", "", $bayarjasaorang[4]);
                        $kategori = str_replace("\"", "", $bayarjasaorang[5]);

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
                                $this->db->insert("m_bayarjasaorang", $new);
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
