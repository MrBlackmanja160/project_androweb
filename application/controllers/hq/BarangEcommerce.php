<?php
defined('BASEPATH') or exit('No direct script access allowed');

class BarangEcommerce extends CI_Controller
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
    public $ie_master;
    public $ie_detail;
    public $order;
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


        //set manualy
        $this->scope  = "hq";
        $this->lastversion = getLastVersion(); 
        $this->isglobal = "Y";
      //  $this->load->model($this->scope.'/Model_barangEcommerce');
        $this->load->model('global/Model_barangEcommerce');
      //  $this->folderview = "barangEcommerce";
        $this->folderview = ($this->isglobal=="Y") ? "global/barangEcommerce" : $this->scope."/barangEcommerce";
        $this->things = "BarangEcommerce";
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
            "tabel" => "m_barangdet",
            "tabeldet" => "m_albumbarang",
            "save_master" => "savemaster",
            "save_detail" => "savedetail",
            "idTabel" => "data-table", // id tabel,
            "idTabelDet" => "data-tabledet", // id tabel,
           
            "id_name" => "idM7", // id data per row
            "tampilkolom" => array("#", "Action","Nama Barang","Harga","Harga Promo"),
            "tampilkolomdet" => array("#", "Action", "Foto"),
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
        $this->tabel = "m_barangdet a";
        $this->tabelDet = "m_albumbarang a";

        $this->column_order = array( null, null,"a.kode","a.nama","f.type","c.merk","g.satuan","h.kategori","d.kelompokbarangEcommerce","");
        $this->column_search = array("a.kode","a.nama","f.type","c.merk","g.satuan","h.kategori","d.kelompokbarangEcommerce");
        $this->order = array("a.num"=>"asc");

        $this->column_orderDet = array(null, null, "a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompoklistpage");
        $this->column_searchDet = array("a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompoklistpage");
        $this->orderDet = array("a.created" => "desc");
//untuk select kolom nm = harus sama dengan nama kolom di base_tabel
//"tampilkolom" => array("#","Action" ,"Kode","Nama","Merk","Kelompok","Jenis","PPN"),
        $this->ie_items = array(
            (COMPANY_ID=="BLESSCOMSHOP" || COMPANY_ID=="AJARBAKUL") ? array("nm" => "kode", "label" => "Kode", "maxlength" => 50 ,
                "jns"  => "text", "readonly" => false,
                "unik" => "Y", "required" => "Y") : NULL,
                array("nm" => "nama",
                
                 "label" => "Nama", 
                 "maxlength" => 50,
                "jns"  => "text",
                 "readonly" => false,
                "unik" => "Y",
                 "required" => "Y"),  

               

                array("nm" => "idkelompok", "label" => "Kelompok", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,kelompokbarang from m_kelompokbarang where isdeleted=0",
                "base_kolom" => "kelompokbarang","base_tabel"=>"m_merkbarang",
                "unik" => "T", "required" => "Y"),   

                array("nm" => "idtype", "label" => "Type", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki 
                                 from 
                                 m_typebarang a 
                                 left join m_kategoribarang b 
                                 on a.idkategori=b.id 
                                 where a.isdeleted=0",
                "base_kolom" => "iki","base_tabel"=>"",
                "unik" => "T", "required" => "Y"), 
                
                
                array("nm" => "idmerk", "label" => "Merk", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,merk from m_merkbarang where isdeleted=0",
                "base_kolom" => "merk","base_tabel"=>"m_merkbarang",
                "unik" => "T", "required" => "Y"),    

                array("nm" => "idsatuan", "label" => "Satuan", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,satuan from m_satuanbarang where isdeleted=0",
                "base_kolom" => "satuan","base_tabel"=>"m_merkbarang",
                "unik" => "T", "required" => "Y"), 
                array("nm" => "kodebarcode",
                
                "label" => "Kode Barcode", 
                "maxlength" => 100,
               "jns"  => "text",
                "readonly" => false,
               "unik" => "Y",
                "required" => "T"), 
                
                array("nm" => "contentgambar", "label" => "Slider Gambar", "maxlength" => 3,
                "jns" => "croppie", "readonly" => false,
                "croppie" => array(
                    "judul" => "Upload Foto",
                    "tipe" => "CropFoto",
                    "catatan" => "",
                    "folderimage" => "assets/images",
                    "image_id" => "showpreview3",
                    "data" => array(
                                "camera"      => true,
                                "div_id"      => "uploadprofil3", //harus beda
                                "input_id"    => "uploadimage3",
                                "imagebase64" => "imagebase64",
                                "btnupload"   => "btnupload3", //harus beda
                                "formupload"  => "formcinta",
                                "type"        => "square", //circle\
                                "viewport"    => array("width" => "1000", "height" => "359"),  //tinggi 33, lebar 41.5  * 13
                                "boundary"    => array("width" => "1100", "height" => "410"),
                                "control"     => "Tools",
                                "modal_id"    => "modalcroppie3", //harus beda
                                "modal_body"  => "modal_body3", //harus beda
                                "image_id"    => "showpreview3",
                                )
                    ),
                    "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                        "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                        "unik" => "T", "required" => "Y"),
           array("nm" => "textcontent", "label" => "Text", "maxlength" => 500,
                "jns" => "summernote", "readonly" => false,"customdata"=> array("deskripsi"=>" "),
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "T"),

                /*
                array("nm" => "idkategori", "label" => "Kategori", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,kategori from m_kategoribarang where isdeleted=0",
                "base_kolom" => "kategori","base_tabel"=>"m_merkbarang",
                "unik" => "T", "required" => "Y"), 
                */


               
               /*
                array("nm" => "idsuplier", "label" => "Suplier", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,nama from m_suplier where isdeleted=0",
                "base_kolom" => "nama","base_tabel"=>"m_merkbarang",
                "unik" => "T", "required" => "Y"),
                array("nm" => "ppn", "label" => "PPN", "maxlength" => 50,
                "jns"  => "checkbox", "readonly" => false,
                "unik" => "T", "required" => "Y"),    
                */
        );

        $this->ie_master = array(
            array("nm" => "idbarang", "label" => "Nama Barang", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,nama from m_barang where isdeleted=0 order by num asc",
                "base_kolom" => "nama","base_tabel"=>"m_barang",
                "unik" => "T", "required" => "Y"),
            array("nm" => "yttampilkanslide", "label" => "Tampil di Slide Utama", "maxlength" => 100,
                "jns" => "checkbox", "readonly" => false,"iddefault" => "Y",
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
            array("nm" => "harga", "label" => "Harga", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
            array("nm" => "hargapromo", "label" => "Harga Promo", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
            array("nm" => "whatsapp", "label" => "Link Whatsapp", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
            array("nm" => "shoppie", "label" => "Link Shoppie", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
            array("nm" => "bukalapak", "label" => "Link Buka Lapak", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
            array("nm" => "contentgambar", "label" => "Slider Gambar", "maxlength" => 3,
                "jns" => "croppie", "readonly" => false,
                "croppie" => array(
                    "judul" => "Upload Foto",
                    "tipe" => "CropFoto",
                    "catatan" => "",
                    "folderimage" => "assets/images",
                    "image_id" => "showpreview3",
                    "data" => array(
                                "camera"      => true,
                                "div_id"      => "uploadprofil3", //harus beda
                                "input_id"    => "uploadimage3",
                                "imagebase64" => "imagebase64",
                                "btnupload"   => "btnupload3", //harus beda
                                "formupload"  => "formcinta",
                                "type"        => "square", //circle\
                                "viewport"    => array("width" => "1920", "height" => "600"),  //tinggi 33, lebar 41.5  * 13
                                "boundary"    => array("width" => "1950", "height" => "630"),
                                "control"     => "Tools",
                                "modal_id"    => "modalcroppie3", //harus beda
                                "modal_body"  => "modal_body3", //harus beda
                                "image_id"    => "showpreview3",
                                )
                    ),
                    "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                        "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                        "unik" => "T", "required" => "Y"),
           array("nm" => "textcontent", "label" => "Diskripsi", "maxlength" => 500,
                "jns" => "summernote", "readonly" => false,"customdata"=> array("deskripsi"=>" "),
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "T"),
           

        );

        $this->ie_detail = array(
            array("nm" => "gambar", "label" => "Gambar (244*170)", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Foto",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview4",
                "data" => array(
                            "camera"      => true,
                            "div_id"      => "uploadprofil4", //harus beda
                            "input_id"    => "uploadimage4",
                            "imagebase64" => "imagebase64",
                            "btnupload"   => "btnupload4", //harus beda
                            "formupload"  => "formcinta",
                            "type"        => "square", //circle\
                            "viewport"    => array("width" => "300", "height" => "300"),  //tinggi 33, lebar 41.5  * 13
                            "boundary"    => array("width" => "330", "height" => "330"),
                            "control"     => $hs."/".$controller,
                            "modal_id"    => "modalcroppie4", //harus beda
                            "modal_body"  => "modal_body4", //harus beda
                            "image_id"    => "showpreview4",
                            )
                ),
                "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                    "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                    "unik" => "T", "required" => "Y"),
                                  
    );

    }

    public function createQrCode(){
        $ko = $this->db->query("select kode from m_barangdet where isdeleted=0")->result_array();

        foreach($ko as $k){
            $kode = $k["kode"];
            qrcodemake($kode);
            echo "$kode sdh dibuat <br>";
        }
    }

    public function uploadexcel()
    {
        //link for phpspreadsheet --> https://www.warungbelajar.com/membuat-laporan-excel-dengan-phpspreadsheet-di-codeigniter.html

        $fileName = $_FILES["file"]["name"];
        $extension = pathinfo($fileName, PATHINFO_EXTENSION);
        $fileTemp = $_FILES["file"]["tmp_name"];
        $fileType = $_FILES["file"]["type"];
        $fileSize = $_FILES["file"]["size"];

        $file = date("YmdHis");
        $nmfile = $file . '.' . $extension;
        $filetujuan = "upload/" . $nmfile;
        $Sukses = "Y";
        $Pesan = "";

        if (move_uploaded_file($fileTemp, $filetujuan)) {
            $this->db->trans_begin();

          //  $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($filetujuan);

            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();

            $reader->setLoadAllSheets();
            $spreadsheet = $reader->load($filetujuan);
          
            $sheet     = $spreadsheet->getSheet(0)->toArray();
            // print_r($sheet);
           $tabel = "m_barangdet";
            for($i = 0; $i < count($sheet);$i++)
            {

                //nama perusahaan 
                
                $idtype     = $sheet[$i][0];
                $nama       = $sheet[$i][1];
                $idsatuan   = $sheet[$i][2];

                // $type           = str_replace("'","\'",$type);

                // $kategori = str_replace(",","\,",$kategori);
                // $cek = $this->db->query("select nama from $tabel where nama='$namareplace' ")->num_rows();
            // $idtype     = $this->input->post("idtype");
            //dapetin id kategorinya
            $uye = $this->db->query("select idkategori from m_typebarang where id='$idtype'")->row_array();
            
            $idkategori = $uye["idkategori"];
            // echo "ini idkategori : $idkategori <br>";
            $kel = $this->db->query("select idkelompokbarang from m_kategoribarang where id='$idkategori'")->row_array();
            $idkelompokbarang = $kel["idkelompokbarang"];
            // echo "ini idkelompok $idkelompokbarang <br>";
            $data["idkelompok"] = $idkelompokbarang;
            $data["idkategori"] = $idkategori;
            $data["idtype"] = $idtype;
            $data["idsatuan"] = $idsatuan;
            $data["nama"] = $nama;
            $data["idmerk"] = "51b67b44-026c-11eb-bd2c-4cedfb2c8d58";
            // $idkategori = $this->input->post("idkategori");
            $kodebarangEcommerce = setKodeBarang($idkategori,$idtype);
   
            $data["kode"]       = $kodebarangEcommerce;
            $data["idjenis"]    = "1";
            $k                  = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
            $data["num"]        = $k["maxnum"]; 
            $data['isdeleted']  = 0;
            $data['useri']      = $this->session->userdata("username");
            $data['iduseri']    = $this->session->userdata("iduser");
            $data['created']    = date('Y-m-d H:i:s');
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("m_barangdet",$data);
            }
               
            $this->db->trans_commit();

            $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
            $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($hasil));
        }
    }


    public function index()
    {
        $kopjudul = getKopJudul();
        $master = $this->master;
        $judul = $master['judul'];
        $data["scope"] = $this->scope;
        $namastore = "";

        if($this->scope=="store"){
           $iddivisi = $this->session->userdata("iddivisi");
           $div = $this->db->query("select * from divisi where id='$iddivisi'")->row_array();
           $namastore = $div["name"];
        }
        
        $this->session->set_userdata(
            array("menuaktif" => $master["menuparent"],  //khusus home tampilkan
                  "submenuaktif" => $master["menu"],  //khusus home tampilkan
                  "judul" => $judul . ' | ' . $kopjudul)
        );

        $data['master'] = $this->master;
        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();
        $iduser         = $this->session->userdata("iduser");
        $user           = $this->db->query("select * from m_user where id='$iduser'")->row_array();
        $data["user"]   = $user;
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
                                    "assets/plugins/bootstrap-combobox/css/bootstrap-combobox.css"
                                   );

         $data["jspagelevel"]  = array(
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

            $barangShow = barangShow();
        // print_r($akunshow);
       

         $data["customscript"] = "Tabel.init('".base_url()."');
                                  Sevensmarts.init('".base_url()."');
                                  Highlight.init();
                                  $('.formatmoney').divide({
                                        delimiter:'.',
                                        divideThousand:true,
                                        delimiterRegExp: /[\.\,\s]/g
                                    });
                                  ";                   
        
        $otority = cekOtority($this->scope);
        $this->load->view("global/header_menu",$data);
        if($otority){
            $this->load->view($this->folderview."/content");
            $this->load->view('global/modalscope');
            $this->load->view("global/modalwidth");
        }else{
            $this->load->view("global/forbidden");
        }  
        $this->load->view("global/footer");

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
        $temp_idmaster = $this->uri->segment(5);
        $master["temp_idmaster"] = $temp_idmaster;
        $data["temp_idmaster"] = $temp_idmaster;
        $data["temp_id"] = $temp_id;
        $tabel = $master["tabel"];
        $tabeldetail = $master["tabeldet"];
        
        $cek = $this->db->query("select *,date_format(tglinvoice,'%d/%/m%/Y') as tanggal from $tabel where temp_id=$temp_id");
        $data["menuwebsite"] = "Detail Barang";// $menuwebsite["menuwebsite"];

        $ie_master                 = $this->ie_master;
        // $ie_master[0]["iddefault"] = $menuwebsite["menuwebsite"];
        // $ie_master[0]["readonly"]  = true;
        // $ie_master[1]["iddefault"] = $this->session->userdata("username"); 
        // $ie_master[2]["iddefault"] = date("Y-m-d H:i:s");

        $data["ie_master"]      = $ie_master;
       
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

       

        $data["action"]   = $action;
        $data["status"]   = $status;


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
            "assets/plugins/croppie/croppie.css",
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
            "assets/plugins/croppie/croppie.js",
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

        $ie_master = $this->ie_master;
        $crop_ie = "";
        foreach($ie_master as $ik){
           
            $jns = $ik["jns"];
           
           
            if($jns=="croppie"){
              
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

        foreach($this->ie_detail as $ik){
           
            $jns = $ik["jns"];
           
           
            if($jns=="croppie"){
              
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


        $data["customscript"] = "Tabel.init('" . base_url() . "','" . $temp_id . "');
                                  Sevensmarts.init('" . base_url() . "');
                                  
                                  Highlight.init();
                                  $crop_ie
                                  $('.formatmoney').divide({
                                    delimiter:'.',
                                    divideThousand:true,
                                    delimiterRegExp: /[\.\,\s]/g
                                  });

                                  ";

        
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

        $this->load->view("global/header_adminlistpage", $data);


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
    
    public function ajax_list()
    {
        $tabel = $this->tabel;
        $column_order = $this->column_order;
        $column_search = $this->column_search;
        $order = $this->order;
        $this->Model_barangEcommerce->set_variable($tabel, $column_order, $column_search, $order);
        $list = $this->Model_barangEcommerce->get_datatables();
        $data = array();
        $no = $_POST['start'];
        $master = $this->master;
        $edtbtn =  $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = "disabled";// $master["yDelete"] == "T" ? "disabled" : "";

        foreach ($list as $dt) {
            $id = $dt->id;
            $temp_id = $dt->temp_id;
            $no++;
            $row = array();
  // "tampilkolom" => array("#","Action" ,"Kode","Nama","Type","Merk","Satuan","Kategori","Kelompok","Suplier","Harga Beli","PPN"),
           
            $row[] = $no;
            $row[] = "<div class='btn-group' >
                        <button $edtdis data-id='$id' data-temp_id='$temp_id' data-toggle='tooltip' title='Edit'
                        class='btn btn-primary btn-xs editbarangecommerce'>
                        <i class='fa fa-edit fa-md'></i>
                        </button>

                    
                        <button $hpsdis data-item='' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                        class='btn btn-danger btn-xs $hpsbtn'>
                        <i class='fa fa-trash fa-md'></i>
                        </button>
                    </div>";
          
            $row[] = $dt->namabarang;
            $row[] = $dt->harga;
            $row[] = $dt->hargapromo;
            // $row[] = $dt->type;
            // $row[] = $dt->merk;
            // $row[] = $dt->satuan;
            // $row[] = $dt->kelompokbarang;
            // $dtakum = getAkumBarang($dt->id,$this->session->userdata("iddivisi"));
            // $row[]  = "<b>".convMoney($dtakum["s_akhir"])."</b>";

            

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_barangEcommerce->count_all(),
            "recordsFiltered" => $this->Model_barangEcommerce->count_filtered(),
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
        $this->Model_barangEcommerce->set_variableDet($tabelDet, $column_orderDet, $column_searchDet, $orderDet,$temp_id);
        $list = $this->Model_barangEcommerce->get_datatablesDet();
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
       
            $row[] = $no;
            $row[] = "<div class='btn-group' >
                        <button $edtdis data-id='$id' data-toggle='tooltip' title='Edit'
                        class='btn btn-primary btn-xs editdetail' >
                        <i class='fa fa-edit fa-md'></i>
                        </button>

                        <button $hpsdis data-temp_id='$temp_id' data-item='' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                        class='btn btn-danger btn-xs hapusdetail'>
                        <i class='fa fa-trash fa-md'></i>
                        </button>
                      
                    </div>";
          $linkgambar = base_url().'assets/images/lampiran/'.$dt->gambar;

          $row[] = "<img src='$linkgambar' width='300px' />";
         
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_barangEcommerce->count_allDet(),
            "recordsFiltered" => $this->Model_barangEcommerce->count_filteredDet(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    public function ieM7()
    {
        $action = $this->input->post('action');
        $id = $this->input->post("id");
        $data['act'] = $action;
        $data['master'] = $this->master;
        if($action=="edit"){
            $dt = $this->db->query("select * from m_barangdet where id='$id'")->row_array();
            $idkelompok = $dt["idkelompok"];
            $query = "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki 
                        from 
                        m_typebarang a 
                        left join m_kategoribarang b 
                        on a.idkategori=b.id 
                        left join m_kelompokbarang c 
                        on b.idkelompokbarang=c.id
                        where a.isdeleted=0 and c.id='$idkelompok'";
        }else{

            $query = "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki 
                        from 
                        m_typebarang a 
                        left join m_kategoribarang b 
                        on a.idkategori=b.id 
                        left join m_kelompokbarang c 
                        on b.idkelompokbarang=c.id
                        where a.isdeleted=0 and a.id='kosong'";

        }

        $ie_items = $this->ie_items;
        $ie_items[3]["customquery"] = $query;
        $data['items'] = $ie_items;
        return $this->load->view($this->folderview . '/ieM7', $data);
    }

    public function savehargajual(){
       
        $hasil = $this->Model_barangEcommerce->savehargajual();
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    public function savesatuanjual(){
       
        $hasil = $this->Model_barangEcommerce->savesatuanjual();
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    public function aksesmenu()
    {
        return $this->load->view($this->folderview . '/aksesmenu');
    }

    public function sethargajual()
    {
        $id = $this->input->post("id");
        $data["idbarangEcommerce"] = $this->input->post("id");
        $data["rec"] = $this->db->query("select * from m_barangdet where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/sethargajual',$data);
    }

    public function setsatuanjual()
    {
        $id = $this->input->post("id");
        $data["idbarangEcommerce"] = $this->input->post("id");
        $databarangEcommerce       = $this->db->query("select a.*,b.satuan from m_barangdet a left join m_satuanbarang b 
                                        on a.idsatuan=b.id where a.id='$id'")->row_array();
        $data["idsatuan"] = $databarangEcommerce["idsatuan"];
        $data["satuan"]   = $databarangEcommerce["satuan"];
        $data["rec"]      = $databarangEcommerce;
        return $this->load->view($this->folderview . '/setsatuanjual',$data);
    }

    public function iEAddDetail()
    {
        $action          = $this->input->post('action');
        $data['act']     = $action;
        $data['master']  = $this->master;
        $temp_id         = $this->input->post("temp_id");
        $tabel           = $this->tabel;

        $data['items']   = $this->ie_detail;
        $data["temp_id"] = $this->input->post("temp_id");
        return $this->load->view($this->folderview . '/iEAddDetail', $data);
    }


    public function saveM7()
    {
        $master = $this->master;

        $items = $this->ie_master;

        if(COMPANY_ID=="BLESSCOMSHOP" || COMPANY_ID=="AJARBAKUL"){

        }else{
            array_shift($items);
        }

        

        $hasil = $this->Model_barangEcommerce->saveM7($master, $items);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_barangEcommerce->saveAkses();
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
        $hasil = $this->Model_barangEcommerce->hpsM7($tabelmaster, $syarathapus, $id);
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
            $Pesan  = "Pesan Berhasil";

            $no = -1;
            foreach(file("$filetujuan") as $line) {
                $no++;
                if($no > 0){
                    $barangEcommerce = str_getcsv($line, ",", "\"");// explode(",",$line);
                    $banyak = count($barangEcommerce);
                    if($banyak==7){
                    
                    $type = str_replace("\"","",$barangEcommerce[2]);
                    $merk = str_replace("\"","",$barangEcommerce[3]);
                    $satuan = str_replace("\"","",$barangEcommerce[4]);
                    $kategori = str_replace("\"","",$barangEcommerce[5]);

                    inputType($type);
                    inputMerk($merk);
                    inputSatuan($satuan);
                    inputKategori($kategori);

                    }
                }
            }

            $no = -1;
            $Pesan = "";
            foreach(file("$filetujuan") as $line) {
                $no++;
                if($no > 0){
                    $barangEcommerce = str_getcsv($line, ",", "\"");// explode(",",$line);
                    $banyak = count($barangEcommerce);
                    if($banyak==7){
                        // 0           1,       2        3        4       5          6
                   //"PART_NO","NM_BRG","TY_BRG","MR_BRG","SATUAN","KT_BRG","JML_STOK"
                    $kode             = str_replace("\"","",$barangEcommerce[0]) ;
                    $nama             = str_replace("\"","",$barangEcommerce[1]);
                    $new["kode"]      = $kode;
                    $new["nama"]      = $nama;
                    $new["useri"]     = $this->session->userdata("username");
                    $new["created"]   = date("Y-m-d H:i:s");
                    $new["ytupload"]  = "Y";
                    $new["isdeleted"] = 0;
                   
                    $type     = str_replace("\"","",$barangEcommerce[2]);
                    $merk     = str_replace("\"","",$barangEcommerce[3]);
                    $satuan   = str_replace("\"","",$barangEcommerce[4]);
                    $kategori = str_replace("\"","",$barangEcommerce[5]);

                    $idtype     = cekInputType($type);
                    $idmerk     = cekInputMerk($merk);
                    $idsatuan   = cekInputSatuan($satuan);
                    $idkategori = cekInputKategori($kategori);

                    $new["idtype"]     = $idtype;
                    $new["idmerk"]     = $idmerk;
                    $new["idsatuan"]   = $idsatuan;
                    $new["idkategori"] = $idkategori;

                    if($type==""){
                        $errorline = $no+1;
                        $Pesan  .= "Type Kosong->Line Number $errorline 
                                    ";
                        $Sukses = "T";
                    }elseif($merk==""){
                        $errorline = $no+1;
                        $Pesan  .= "Merk Kosong ->Line Number $errorline
                                    ";
                        $Sukses = "T";
                    }elseif($satuan==""){
                        $errorline = $no+1;
                        $Pesan  .= "Satuan Kosong ->Line Number $errorline
                                    ";
                        $Sukses = "T";
                    }elseif($kategori==""){
                        $errorline = $no+1;
                        $Pesan  .= "Kategori Kosong ->Line Number $errorline
                                   ";
                        $Sukses = "T";
                    }elseif($kode==""){
                        $errorline = $no+1;
                        $Pesan  .= "Kode Kosong ->Line Number $errorline
                                   ";
                        $Sukses = "T";
                    }elseif($nama==""){
                        $errorline = $no+1;
                        $Pesan  .= "Nama Kosong ->Line Number $errorline
                                   ";
                        $Sukses = "T";
                    }elseif($kode!=""){
                        $verifikasi = checkStokExist($kode);
                        if($verifikasi){
                            $this->db->set('id', 'UUID()', FALSE);
                            $this->db->insert("m_barangdet",$new);
                        }
                    }

                    }
                }
            }
            

            $hasil = array( 'Sukses' => $Sukses,"Pesan"=> $Pesan);
            $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
        }
    }

    public function getType()
    {
        $idkelompok = $this->input->post("idkelompok");
        $hasil = $this->Model_barangEcommerce->getType($idkelompok);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function uploaddinamis()
    {
        //https://stackoverflow.com/questions/34237020/jquery-plugin-croppie-to-crop-image-error/34623950#34623950
        //   $kolombase = $this->input->post("kolombase");

        if (isset($_POST['imagebase64'])) {
            $imagebase = $_POST["imagebase"];
            $data = $_POST["$imagebase"];
            $idcombine  =  date("YmdHis");

            list($type, $data) = explode(';', $data);
            list(, $data) = explode(',', $data);
            $data = base64_decode($data);
            $imageName = $idcombine . '.png';

            file_put_contents("assets/images/lampirantemp/$imageName", $data);

            $path                     = "assets/images/lampirantemp/$imageName";
            $new_path                 = "assets/images/lampiran/" . $idcombine . ".jpg";
            $namafile = $idcombine . ".jpg";
            compress($path, $new_path, 80);


            $hasil = array("sukses" => "Y", "pesan" => "Berhasil", "path" => base_url() . "assets/images/lampiran/$namafile", "namafile" => $namafile);
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($hasil));
        }
    }

    public function savemaster()
    {
        $master        = $this->master;
        $items         = $this->ie_master;
        $mode          = $this->uri->segment(4);
        $hasil         = $this->Model_barangEcommerce->savemaster($master, $items,$mode);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }

    public function savedetail()
    {

        $master        = $this->master;
        $items         = $this->ie_detail;
        $hasil         = $this->Model_barangEcommerce->savedetail($master, $items);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));

    }

}
