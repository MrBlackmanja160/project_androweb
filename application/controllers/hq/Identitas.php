<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Identitas extends CI_Controller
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
    public $ie_itemswall;
    public $column_order;
    public $column_search;
    public $order;
    public $tabel;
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

        $akses["edit"] = "Y";

      //  echo $this->db->last_query();


        //set manualy
        $this->scope = "hq";
        $this->lastversion = getLastVersion(); 
        $this->isglobal = "T";
        ($this->isglobal == "Y") ? $this->load->model('global/Model_identitas') : $this->load->model($this->scope . '/Model_identitas');
        $this->folderview = ($this->isglobal == "Y") ? "global/identitas" : $this->scope . "/identitas";
        $this->things = "Identitas";
        $this->master = array(
            "company_id" => COMPANY_ID,
            "iduser" => $this->session->userdata("iduser"),
            "scope" =>  $this->scope,
            "leveluser" => $this->session->userdata("level"),
            "idmenu" => $idmenu,
            "menuparent"=>$p["menuparent"],
            "menu"=>$p["menu"],
            "yAdd" => "Y", //$akses["add"],
            "yEdit" => "Y",//0$akses["edit"],
            "yDelete" => "Y",//$akses["delete"],
            "yPrint" => "Y",
            "controller" => $controller, // Nama Kontroller
            "id_form" => "formM7", // form input edit
            "tabel" => "identitas",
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
            "idTabel" => "data-table", // id tabel,
            "tampilkolom" => array("#","Action" ,"Wallpaper"),
            "base_url" => base_url(),
            "syarathapus" => array( //bisa beberapa tabel.
            ),
        );
        //load model

        $this->load->model("global/Model_identitas");

        //variable for model
        $this->tabel = "identitas a";
        $this->column_order = array( null, "a.noidentitas");
        $this->column_search = array("a.identitas");
        $this->order = "a.created asc";

//untuk select kolom nm = harus sama dengan nama kolom di base_tabel
$this->ie_items = array(

array("nm" => "logo", "label" => "Upload Logo", "maxlength" => 3,
        "jns" => "croppie", "readonly" => false,
        "croppie" => array(
            "judul" => "Upload Foto",
            "tipe" => "CropFoto",
            "catatan" => "",
            "folderimage" => "assets/images",
            "image_id" => "showpreview",
            "data" => array(
                "camera" => true,
                "div_id" => "uploadprofil",
                "input_id" => "uploadimage",
                "imagebase64" => "imagebase64",
                "btnupload" => "btnupload",
                "formupload" => "formcinta",
                "type" => "square", //circle\
                "viewport" => array("width" => "300", "height" => "300"),  //tinggi 33, lebar 21.5  * 13
                "boundary" => array("width" => "400", "height" => "400"),
                "control"  => $hs."/".$controller,
                "modal_id" => "modalcroppie",
                "modal_body" => "modal_body",
                //   "hidden_file" => "thumbnails",
                "image_id" => "showpreview",
            )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                "unik" => "T", "required" => "Y"),
    array("nm" => "juduldepan", "label" => "Nama Depan", "maxlength" => 100,
            "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
            "unik" => "T", "required" => "Y"),  
  
    array("nm" => "head", "label" => "Nama Belakang", "maxlength" => 500,
        "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
        "unik" => "T", "required" => "Y"),   
        array("nm" => "judul", "label" => "Foot Header", "maxlength" => 500,
        "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
        "unik" => "T", "required" => "Y"), 
    array("nm" => "nama_web", "label" => "Nama Web", "maxlength" => 100,
          "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
          "unik" => "T", "required" => "Y"),
    array("nm" => "instansi", "label" => "Nama Instansi Pengguna", "maxlength" => 100,
          "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
          "unik" => "T", "required" => "Y"),          
    array("nm" => "alamatlengkap", "label" => "Alamat", "maxlength" => 100,
          "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
          "unik" => "T", "required" => "Y"),   
    array("nm" => "alamatbaris2", "label" => "Alamat Baris 2", "maxlength" => 100,
          "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
          "unik" => "T", "required" => "Y"),   
    array("nm" => "notelp", "label" => "No Telp", "maxlength" => 100,
          "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
          "unik" => "T", "required" => "Y"),
    // array("nm" => "nowa", "label" => "No Whatsapp", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"),
    array("nm" => "fax", "label" => "No Fax", "maxlength" => 100,
          "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
          "unik" => "T", "required" => "Y"),
    array("nm" => "email", "label" => "Email", "maxlength" => 100,
          "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
          "unik" => "T", "required" => "Y"),   
    array("nm" => "kel", "label" => "Kelurahan", "maxlength" => 100,
          "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
          "unik" => "T", "required" => "Y"),  
    array("nm" => "kec", "label" => "Kecamatan", "maxlength" => 100,
          "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
          "unik" => "T", "required" => "Y"),
    array("nm" => "kab", "label" => "Kabupaten", "maxlength" => 100,
          "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
          "unik" => "T", "required" => "Y"), 
    array("nm" => "prov", "label" => "Provinsi", "maxlength" => 100,
          "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
          "unik" => "T", "required" => "Y"), 
    array("nm" => "kodepos", "label" => "Kode Pos", "maxlength" => 100,
          "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
          "unik" => "T", "required" => "Y"),
    array("nm" => "twitter", "label" => "Twitter", "maxlength" => 100,
          "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
          "unik" => "T", "required" => "Y"),
    array("nm" => "facebook", "label" => "Facebook", "maxlength" => 100,
          "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
          "unik" => "T", "required" => "Y"),
    array("nm" => "google", "label" => "Google", "maxlength" => 100,
          "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
          "unik" => "T", "required" => "Y"),
    array("nm" => "youtube", "label" => "Youtube", "maxlength" => 100,
          "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
          "unik" => "T", "required" => "Y"),
    // array("nm" => "textcontent", "label" => "Diskripsi Profil", "maxlength" => 1000000,
    //       "jns" => "summernote", "readonly" => false,"customdata"=> array("deskripsi"=>" "),
    //       "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
    //       "unik" => "T", "required" => "T"),
    // array("nm" => "domain", "label" => "Domain", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"),


    // array("nm" => "jasamami", "label" => "Jasa Lain (M)", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "formatmoney" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"),  
    // array("nm" => "jasakary", "label" => "Jasa Lain (K)", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "formatmoney" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"), 
    // array("nm" => "adaservice_charge", "label" => "Ada Service Charge", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "checkbox" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"), 
    //       array("nm" => "service_charge", "label" => "Service Charge (%)", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "formatmoney" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"), 
    // array("nm" => "adapotongan", "label" => "Ada Potongan", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "checkbox" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"), 
    // array("nm" => "adaongkir", "label" => "Ada Ongkir", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "checkbox" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"), 
    // array("nm" => "ytongkospotong", "label" => "Ada Ongkos Potong", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "checkbox" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"), 
    // array("nm" => "pengantar", "label" => "Text Welcome Baris 1", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"),
    // array("nm" => "pengantar2", "label" => "Text Welcome Baris 1", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "text" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"),                
    // array("nm" => "ytthermal", "label" => "Printer Thermal ?", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "checkbox" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"), 
    // array("nm" => "ytmultisatuan", "label" => "Multi Satuan", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "checkbox" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"),   
          
    //       array("nm" => "ytjasa", "label" => "Jual Jasa", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "checkbox" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"),

    //       array("nm" => "ytpaket", "label" => "Jual Paket", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "checkbox" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"),


    // array("nm" => "idjenisprinter", "label" => "Jenis Printer Normal", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "selcustomquery" : "plaintext", "readonly" => false,
    //       "customquery"=> "select id,nama from m_jenisprinter where isdeleted=0","base_kolom"=> "nama",
    //       "unik" => "T", "required" => "T"),    
          
    //       array("nm" => "ytplat", "label" => "Plg dgn Plat Nomor", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "checkbox" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"), 
    //       array("nm" => "yttypemotor", "label" => "Penjualan tampilkan Series Motor", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "checkbox" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"), 
    //       array("nm" => "yttampilnama", "label" => "Tampil Nama Pelanggan", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "checkbox" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"), 
    //       array("nm" => "ythandphone", "label" => "Show HP", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "checkbox" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"), 
    //       array("nm" => "ytinputjenispelanggan", "label" => "Pilih Jenis Pelanggan", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "checkbox" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"), 
    //       array("nm" => "ytmekanik", "label" => "Tampil Mekanik", "maxlength" => 100,
    //       "jns" => ($akses["edit"]=="Y") ? "checkbox" : "plaintext", "readonly" => false,
    //       "unik" => "T", "required" => "Y"), 

    // array("nm" => "backgroundhome", "label" => "Background Home", "maxlength" => 3,
    //     "jns" => "croppie", "readonly" => false,
    //     "croppie" => array(
    //         "judul" => "Upload Foto",
    //         "tipe" => "CropFoto",
    //         "catatan" => "",
    //         "folderimage" => "assets/images",
    //         "image_id" => "showpreview2",
    //     //    "idhiddenthumbnails" => "thumbnails",
            
    //         "data" => array(
                
    //             "div_id" => "uploadprofil2",
    //             "input_id" => "uploadimage2",
    //             "imagebase64" => "imagebase64",
    //             "btnupload" => "btnupload",
    //             "formupload" => "formcinta2",
    //             "type" => "square", //circle\
    //             "viewport" => array("width" => "1920", "height" => "1080"),  //tinggi 33, lebar 21.5  * 13
    //             "boundary" => array("width" => "2000", "height" => "1100"),
    //             "control"  => $hs."/".$controller,
    //             "modal_id" => "modalcroppie",
    //             "modal_body" => "modal_body",
    //             //   "hidden_file" => "thumbnails",
    //             "image_id" => "showpreview2",
    //         )
    //         ),
    //         "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
    //             "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
    //             "unik" => "T", "required" => "Y"), 
                              
);


$this->ie_itemswall = array(
    array("nm" => "wallpaper", "label" => "Wallpaper", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Foto",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview2",
                "data" => array(
                            "camera"      => true,
                            "div_id"      => "uploadprofil2", //harus beda
                            "input_id"    => "uploadimage2",
                            "imagebase64" => "imagebase64",
                            "btnupload"   => "btnupload2", //harus beda
                            "formupload"  => "formcinta",
                            "type"        => "square", //circle\
                            "viewport"    => array("width" => "1920", "height" => "1080"),  //tinggi 33, lebar 21.5  * 13
                            "boundary"    => array("width" => "2000", "height" => "1120"),
                            "control"     => $hs."/".$controller,
                            "modal_id"    => "modalcroppie2", //harus beda
                            "modal_body"  => "modal_body2", //harus beda
                            "image_id"    => "showpreview2",
                            )
                ),
                "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                    "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                    "unik" => "T", "required" => "Y"),
                                  
    );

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
            $new_path                 = "assets/images/lampiran/" . $idcombine . ".png";
            $namafile = $idcombine . ".png";
            compress($path, $new_path, 100);


            $hasil = array("sukses" => "Y", "pesan" => "Berhasil", "path" => base_url() . "assets/images/lampiran/$namafile", "namafile" => $namafile);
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
        $iddivisi = $this->session->userdata("iddivisi");

      
        $this->session->set_userdata(
            array("menuaktif" => $master["menuparent"], //khusus home tampilkan
                "submenuaktif" => $master["menu"], //khusus home tampilkan
                "judul" => $judul . ' | ' . $kopjudul)
        );
        $tabel = "divisi";
        $data["action"]   = "edit";
        $data["status"]   = "O";
        $master           = $this->master;
        //untuk setting master yang di disable pada kondisi tertentu
        $master["disablemaster"] = [];  //func
        $master["status"] = "O";
        $master["act"] = "edit";
        $master["statusadddetail"] = "T";
        $idaplikasi = getIdAplikasi(COMPANY_ID);
        $cekid = $this->db->query("select id from identitas where idaplikasi='$idaplikasi'")->row_array();
        
        $id = $cekid["id"];

        $master["id_item"] = $id;

        $data['master'] = $master;
        $data["idt"] = $this->db->query("select * from identitas where idaplikasi='$iddivisi'")->row_array();
        $iduser = $this->session->userdata("iduser");
        $user = $this->db->query("select * from m_user where id='$iduser'")->row_array();
        $data["user"] = $user;
        $data["namastore"] = $namastore;

        $data["csspagelevel"] = array(
            "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css","assets/plugins/pace/pace.min.js",
            "assets/plugins/gritter/css/jquery.gritter.css",
            "assets/plugins/croppie/croppie.css",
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
            "assets/js/number-divider.js",
            "assets/plugins/select2/dist/js/select2.min.js",
            "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=".$this->lastversion,
            "assets/js/app/tabel/tabel".$this->master["controller"].".js?version=".$this->lastversion,
        );

        $cropscript = "";

        $crop_ie    = "";
        $ie_master = $this->ie_itemswall;
        $ix = 0;
        foreach($ie_master as $ik){
        $ix++;
            $jenis = $ik["jns"];
            $label = $ik["label"];
            $id    = $ik["nm"];
            if($jenis=="selcustomquerycrud" ){
              
             
              $crop_ie .= "$('#$id').select2({
                      placeholder: 'Pilih $label',
                      allowClear: true,
                      tags: true,
                      createTag: function (params) {
                        return {
                          id: params.term,
                          text: params.term,
                          newOption: true
                        }
                      }
                  });";
        
            }elseif($jenis=="select2" || $jenis=="selcustomquery"){
                $crop_ie .= "$('#$id').select2({
                      placeholder: 'Pilih $label',
                      allowClear: true,
                      
                  });";
            }elseif($jenis=="select2ajax"){
                $base_kolom = $ik["base_kolom"];
                $query = $ik["customquery"];
                //echo "ini query : $query";

                $scope = $this->master["scope"];
                $controller = $this->master["controller"];

               
                $link = base_url().$scope."/".$controller."/getSelectAjax";

                $crop_ie .= "$('#$id').select2({
                    //  minimumInputLength: 2,
                      allowClear: true,
                      cache : true,
                     // dropdownParent: $('#modalM7'),
                      placeholder: 'Input $label',
                      tags: true,
                      createTag: function (params) {
                        return {
                          id: params.term,
                          text: params.term,
                          newOption: true
                        }
                      },
                      ajax: {
                         dataType: 'json',
                         type : 'POST',
                         url: '$link',
                         data: function(params) {
                           return {
                             search: params.term,
                             query : '$query',
                             base_kolom : '$base_kolom'
                           }
                         },
                         processResults: function (data, page) {
                         return {
                           results: data
                         };
                       },
                     }
                 })
                 ";

            }elseif($jenis=="croppie"){
              
                $detail = $ik["croppie"];
                $cropscript = cropScript($ik);
                $image_id = $detail["data"]["image_id"];
                $modal_id = $detail["data"]["modal_id"];
                $crop_ie .="
                $(document).on('click','#$image_id',function(e){
                    // alert('$image_id');
                    $('#$modal_id').modal({
                        backdrop: 'static',
                        keyboard: false  // to prevent closing with Esc button (if you want this too)
                      })
                })

               

                $(document).on('shown.bs.modal','#$modal_id',function(e){
                   
                   $cropscript
                })
                
                ";
            }elseif($jenis=="autocomplete"){
                $nm  = $ik["nm"];
                $base_kolom = $ik["base_kolom"];
                $info       = $ik["info_kolom"]; // sekedar menggunakan variable
                $customquery= $ik["customquery"];
                $url = base_url().$this->scope."/".$this->master["controller"]."/getAutoComplete";
                if($nm=="plat"){
                    //"customquery" => "select a.id,a.plat,a.nama,a.hp,b.id as idpelanggan,b.jenispelanggan,c.series from m_pelanggan 
                    //a left join m_jenispelanggan b on a.idjenispelanggan=b.id left join m_series c on c.id=a.idseries where a.isdeleted=0",
                    $onenter = "
                               if(series==''){
                                $('#idserieskendaraan').focus();
                               }else if(nama==''){
                                $('#nama').focus();
                               }else if(hp==''){
                                $('#hp').focus();
                               }else if(jenis==''){
                                $('#idjenispelanggan').focus();
                               }else{
                                   console.log('gooo');
                                   $('#idmekanik').focus();
                               }

                               ";
                    
                    $khusus = "
                               var id     = $('#$nm').getSelectedItemData().id;
                               var series = $('#$nm').getSelectedItemData().series;
                               var nama   = $('#$nm').getSelectedItemData().nama;
                               var hp     = $('#$nm').getSelectedItemData().hp;
                               var jenis  = $('#$nm').getSelectedItemData().jenispelanggan;
                               var alamat = $('#$nm').getSelectedItemData().alamat;

                               $('#idserieskendaraan').val(series);
                               $('#nama').val(nama);
                               $('#hp').val(hp);
                               $('#idjenispelanggan').val(jenis);
                               $('#alamat').val(alamat);



                    
                             ";
                }else{
                    $khusus  = "";
                    $onenter = "";
                }

                $crop_ie .= "

                var options$ix = {

                    url: function(phrase) {
                      return '$url';
                    },
                  
                    getValue: function(element) {
                      return element.$base_kolom;
                    },
                  
                    ajaxSettings: {
                      dataType: 'json',
                      method: 'POST',
                      data: {
                        customquery: '$customquery'
                      }
                    },
                  
                    requestDelay: 100,
                    template: {
                        type: 'description',
                        fields: {
                            description: '$info'
                        }
                    },
                    list: {
                        onSelectItemEvent : function(){
                            $khusus
                           
                        },
                        onChooseEvent : function(){
                            $khusus
                            $onenter
                            console.log('lanjut');
                        },
                        match: {
                            enabled: true
                        }
                    },
                    theme: 'plate-dark',
                  
                   

                  };

                  $('#$nm').easyAutocomplete(options$ix);
                

                                  ";

              
            }
        }

        $ie_master = $this->ie_items;
        $ix = 0;
        foreach($ie_master as $ik){
        $ix++;
            $jenis = $ik["jns"];
            $label = $ik["label"];
            $id    = $ik["nm"];
            if($jenis=="selcustomquerycrud" ){
              
             
              $crop_ie .= "$('#$id').select2({
                      placeholder: 'Pilih $label',
                      allowClear: true,
                      tags: true,
                      createTag: function (params) {
                        return {
                          id: params.term,
                          text: params.term,
                          newOption: true
                        }
                      }
                  });";
        
            }elseif($jenis=="select2" || $jenis=="selcustomquery"){
                $crop_ie .= "$('#$id').select2({
                      placeholder: 'Pilih $label',
                      allowClear: true,
                      
                  });";
            }elseif($jenis=="select2ajax"){
                $base_kolom = $ik["base_kolom"];
                $query = $ik["customquery"];
                //echo "ini query : $query";

                $scope = $this->master["scope"];
                $controller = $this->master["controller"];

               
                $link = base_url().$scope."/".$controller."/getSelectAjax";

                $crop_ie .= "$('#$id').select2({
                    //  minimumInputLength: 2,
                      allowClear: true,
                      cache : true,
                     // dropdownParent: $('#modalM7'),
                      placeholder: 'Input $label',
                      tags: true,
                      createTag: function (params) {
                        return {
                          id: params.term,
                          text: params.term,
                          newOption: true
                        }
                      },
                      ajax: {
                         dataType: 'json',
                         type : 'POST',
                         url: '$link',
                         data: function(params) {
                           return {
                             search: params.term,
                             query : '$query',
                             base_kolom : '$base_kolom'
                           }
                         },
                         processResults: function (data, page) {
                         return {
                           results: data
                         };
                       },
                     }
                 })
                 ";

            }elseif($jenis=="croppie"){
              
                $detail = $ik["croppie"];
                $cropscript = cropScript($ik);
                $image_id = $detail["data"]["image_id"];
                $modal_id = $detail["data"]["modal_id"];
                $crop_ie .="
                $(document).on('click','#$image_id',function(e){
                    // alert('$image_id');
                    $('#$modal_id').modal({
                        backdrop: 'static',
                        keyboard: false  // to prevent closing with Esc button (if you want this too)
                      })
                })

               

                $(document).on('shown.bs.modal','#$modal_id',function(e){
                   
                   $cropscript
                })
                
                ";
            }elseif($jenis=="autocomplete"){
                $nm  = $ik["nm"];
                $base_kolom = $ik["base_kolom"];
                $info       = $ik["info_kolom"]; // sekedar menggunakan variable
                $customquery= $ik["customquery"];
                $url = base_url().$this->scope."/".$this->master["controller"]."/getAutoComplete";
                if($nm=="plat"){
                    //"customquery" => "select a.id,a.plat,a.nama,a.hp,b.id as idpelanggan,b.jenispelanggan,c.series from m_pelanggan 
                    //a left join m_jenispelanggan b on a.idjenispelanggan=b.id left join m_series c on c.id=a.idseries where a.isdeleted=0",
                    $onenter = "
                               if(series==''){
                                $('#idserieskendaraan').focus();
                               }else if(nama==''){
                                $('#nama').focus();
                               }else if(hp==''){
                                $('#hp').focus();
                               }else if(jenis==''){
                                $('#idjenispelanggan').focus();
                               }else{
                                   console.log('gooo');
                                   $('#idmekanik').focus();
                               }

                               ";
                    
                    $khusus = "
                               var id     = $('#$nm').getSelectedItemData().id;
                               var series = $('#$nm').getSelectedItemData().series;
                               var nama   = $('#$nm').getSelectedItemData().nama;
                               var hp     = $('#$nm').getSelectedItemData().hp;
                               var jenis  = $('#$nm').getSelectedItemData().jenispelanggan;
                               var alamat = $('#$nm').getSelectedItemData().alamat;

                               $('#idserieskendaraan').val(series);
                               $('#nama').val(nama);
                               $('#hp').val(hp);
                               $('#idjenispelanggan').val(jenis);
                               $('#alamat').val(alamat);



                    
                             ";
                }else{
                    $khusus  = "";
                    $onenter = "";
                }

                $crop_ie .= "

                var options$ix = {

                    url: function(phrase) {
                      return '$url';
                    },
                  
                    getValue: function(element) {
                      return element.$base_kolom;
                    },
                  
                    ajaxSettings: {
                      dataType: 'json',
                      method: 'POST',
                      data: {
                        customquery: '$customquery'
                      }
                    },
                  
                    requestDelay: 100,
                    template: {
                        type: 'description',
                        fields: {
                            description: '$info'
                        }
                    },
                    list: {
                        onSelectItemEvent : function(){
                            $khusus
                           
                        },
                        onChooseEvent : function(){
                            $khusus
                            $onenter
                            console.log('lanjut');
                        },
                        match: {
                            enabled: true
                        }
                    },
                    theme: 'plate-dark',
                  
                   

                  };

                  $('#$nm').easyAutocomplete(options$ix);
                

                                  ";

              
            }
        }


        $data["customscript"] = "
                                   Sevensmarts.init('" . base_url() . "');
                                   $crop_ie
                                   Tabel.init('".base_url()."');

                                  

                                  ";

        $data["ie_items"] = $this->ie_items;
        $otority = cekOtority($this->scope);
        $iddivisiaktif = $this->session->userdata("iddivisi");
        $iddivisiinput = "";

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


   
    public function ajax_list()
    {
        $tabel = $this->tabel;
        $column_order = $this->column_order;
        $column_search = $this->column_search;
        $order = $this->order;
        $this->Model_identitas->set_variable($tabel, $column_order, $column_search, $order);
        $list = $this->Model_identitas->get_datatables();
        $data = array();
        $no = $_POST['start'];
        $master = $this->master;
        $edtbtn =  $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";
        foreach ($list as $dt) {
            $id = $dt->id;
            $no++;
            $row = array();
            $row[] = $no;
            $linkgambar = base_url().'assets/images/lampiran/'.$dt->wallpaper;
            $row[] = "<div class='btn-group' >
                      <button data-id='$id' data-toggle='tooltip' title='Edit'
                       class='btn btn-primary btn-xs edtM8'>
                        <i class='fa fa-edit fa-md'></i>
                      </button>
                      <button  data-item='$dt->wallpaper' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                       class='btn btn-danger btn-xs hpsM8'>
                        <i class='fa fa-trash fa-md'></i>
                      </button>
                     </div>";
            $row[] = "<img src='$linkgambar' width='300px' />";
            

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_identitas->count_all(),
            "recordsFiltered" => $this->Model_identitas->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    public function ieM7()
    {
        $action         = $this->input->post('action');
        $data['act']    = $action;
        $data['master'] = $this->master;
        $data['items']  = $this->ie_items;
        return $this->load->view($this->folderview . '/ieM7', $data);
    }

    public function ieM8()
    {
        $action         = $this->input->post('action');
        $data['act']    = $action;
        $master = $this->master;
        $master["id_form"] = "id_formM8";
        $master["tabel"] = "wall";
        $data['master'] = $master;
        $data['items']  = $this->ie_itemswall;
        return $this->load->view($this->folderview . '/ieM8', $data);
    }

    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_identitas->saveM7($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveM8()
    {
        $master = $this->master;
        $master["id_form"] = "id_formM8";
        $master["tabel"] = "wall";
        $items = $this->ie_itemswall;
        $hasil = $this->Model_identitas->saveM8($master, $items);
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
        $data['hasil'] = $this->Model_identitas->hpsM7($tabelmaster, $syarathapus, $id);
        return $this->load->view($this->folderview . '/confirm', $data);
    }
    public function hapusM8()
    {
        $master = $this->master;
        $tabelmaster = "wall";
        $syarathapus = array();
        $id = $this->input->post("id");
        $hasil = $this->Model_identitas->hpsM8($tabelmaster, $syarathapus, $id);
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
