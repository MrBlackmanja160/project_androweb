<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Inputrental extends CI_Controller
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

     // arif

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

        //  echo $this->db->last_query();

        //set manualy
        $this->scope = "hq";
        $this->lastversion = getLastVersion(); 
        $this->isglobal = "T";
        ($this->isglobal == "Y") ? $this->load->model('global/Model_inputrental') : $this->load->model($this->scope . '/Model_inputrental');
        $this->folderview = ($this->isglobal == "Y") ? "global/inputrental" : $this->scope . "/inputrental";
        $this->things = "Inputrental";
        $this->master = array(
// "company_id" => COMPANY_ID,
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
            "tabel" => "t_inputrental",
            "tabeldet" => "t_inputrentaldet",
            "save_master" => "savemaster",
            "save_detail" => "savedetail",
            "statuslogin" => $this->session->userdata("statuslogin"),
            "minified" => true,
            "sidebar" => false,
            "idTabel" => "data-table", // id tabel,
            "idTabelDet" => "data-tabledet", // id tabel,
            "id_name" => "idM7", // id data per row
            "tampilkolom" => array("#", "Action","Tanggal",  "Nama","NIK","Telp","Telp Lainnya","Domisili", "Status Dom", "Selfi","KTP","Mobil","Tgl Sewa","Durasi", "Tgl Kembali","YT Sopir","Keperluan","Tujuan","Order"),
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
        $this->tabel = "t_inputrental a";
        $this->tabelDet = "t_inputrentaldet a";

        $this->column_order = array(null, null, "a.nobukti","a.ket","e.nama");
        $this->column_search = array("a.nobukti","a.ket","e.nama");
        $this->order = array("a.created" => "desc");

        $this->column_orderDet = array(null, null, "a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompokinputrental");
        $this->column_searchDet = array("a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompokinputrental");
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
                "customquery" => "select id,type from m_typeinputrental where isdeleted=0",
                "base_kolom" => "type", "base_tabel" => "m_merkinputrental",
                "unik" => "T", "required" => "Y"),

            array("nm" => "idmerk", "label" => "Merk", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,merk from m_merkinputrental where isdeleted=0",
                "base_kolom" => "merk", "base_tabel" => "m_merkinputrental",
                "unik" => "T", "required" => "Y"),

            array("nm" => "idsatuan", "label" => "Satuan", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,satuan from m_satuaninputrental where isdeleted=0",
                "base_kolom" => "satuan", "base_tabel" => "m_merkinputrental",
                "unik" => "T", "required" => "Y"),

            array("nm" => "idkategori", "label" => "Kategori", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,kategori from m_kategoriinputrental where isdeleted=0",
                "base_kolom" => "kategori", "base_tabel" => "m_merkinputrental",
                "unik" => "T", "required" => "Y"),
            array("nm" => "idkelompok", "label" => "Kelompok", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,kelompokinputrental from m_kelompokinputrental where isdeleted=0",
                "base_kolom" => "kelompokinputrental", "base_tabel" => "m_merkinputrental",
                "unik" => "T", "required" => "Y"),

            array("nm" => "idpelanggan", "label" => "Pelanggan", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,nama from m_pelanggan where isdeleted=0",
                "base_kolom" => "nama", "base_tabel" => "m_merkinputrental",
                "unik" => "T", "required" => "Y"),
            array("nm" => "ppn", "label" => "PPN", "maxlength" => 50,
                "jns" => "checkbox", "readonly" => false,
                "unik" => "T", "required" => "Y"),

        );


        $this->ie_master = array(
          
           array("nm" => "nik", "label" => "NIK", "maxlength" => 16,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "type", "base_tabel" => "type_mitra",
                "unik" => "T", "required" => "Y"),
          array("nm" => "namalengkap", "label" => "Nama Lengkap", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "type", "base_tabel" => "type_mitra",
                "unik" => "T", "required" => "Y"),
         array("nm" => "domisili", "label" => "Domisili", "maxlength" => 100,
                "jns" => "textarea", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
                array("nm" => "idstatusdomisili", "label" => "Status Domisili", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,statusdomisili from statusdomisili where isdeleted=0 ",
                "base_kolom" => "statusdomisili", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"), 
                array("nm" => "idkecamatan", "label" => "Kecamatan", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select * from a_kecamatan where isdeleted=0",
                "base_kolom" => "nama","base_tabel"=>"m_kategoriakun",
                "unik" => "T", "required" => "Y"),
          array("nm" => "idkelurahan", "label" => "Kelurahan", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select a.id,concat(b.nama,'-',a.kelurahan) as nama  from a_kelurahan a 
                                  left join a_kecamatan b on a.idkecamatan=b.id where a.isdeleted=0",
                "base_kolom" => "nama","base_tabel"=>"m_kategoriakun",
                "unik" => "T", "required" => "Y"),  
        array("nm" => "notelp", "label" => "HP Aktif", "maxlength" => 20,
                  "jns" => "text", "readonly" => false,
                  "base_kolom" => "type", "base_tabel" => "type_mitra",
                  "unik" => "T", "required" => "Y"),
        array("nm" => "notelplainnya", "label" => "HP Aktif Lainnya", "maxlength" => 20,
                  "jns" => "text", "readonly" => false,
                  "base_kolom" => "type", "base_tabel" => "type_mitra",
                  "unik" => "T", "required" => "Y"),
          
        
        array("nm" => "fotodomisili", "label" => "Foto Selfi Terbaru di Depan Rumah", "maxlength" => 3,
                "jns" => "croppie", "readonly" => false,
                "croppie" => array(
                    "judul" => "Upload Foto",
                    "tipe" => "CropFoto",
                    "catatan" => "",
                    "folderimage" => "assets/images",
                    "image_id" => "showpreview",
                //    "idhiddenthumbnails" => "thumbnails",
                    
                    "data" => array(
                        
                        "div_id" => "uploadprofil", //harus beda
                        "input_id" => "uploadimage",
                        "imagebase64" => "imagebase64",
                        "btnupload" => "btnupload",
                        "formupload" => "formcinta",
                        "type" => "square", //circle\
                        "viewport" => array("width" => "300", "height" => "350"),  //tinggi 33, lebar 21.5  * 13
                        "boundary" => array("width" => "320", "height" => "400"),
                        "control"  => $hs."/".$controller,
                        "modal_id" => "modalcroppie",
                        "modal_body" => "modal_body",
                        "camera" => true,
                        //   "hidden_file" => "thumbnails",
                        "image_id" => "showpreview",
                    )
                    ),
                    "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                        "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                        "unik" => "T", "required" => "Y"),       
       array("nm" => "fotoktp", "label" => "Foto KTP", "maxlength" => 3,
                        "jns" => "croppie", "readonly" => false,
                        "croppie" => array(
                            "judul" => "Upload Foto",
                            "tipe" => "CropFoto",
                            "catatan" => "",
                            "folderimage" => "assets/images",
                            "image_id" => "showpreview2", //harus beda
                        //    "idhiddenthumbnails" => "thumbnails",
                            
                            "data" => array(
                                
                                "div_id" => "uploadprofil2", //harus beda
                                "input_id" => "uploadimage",
                                "imagebase64" => "imagebase64",
                                "btnupload" => "btnupload2", //harus beda
                                "formupload" => "formcinta",
                                "type" => "square", //circle\
                                "viewport" => array("width" => "320", "height" => "200"),  //tinggi 33, lebar 21.5  * 13
                                "boundary" => array("width" => "340", "height" => "205"),
                                "control"  => $hs."/".$controller,
                                "modal_id" => "modalcroppie2", //harus beda
                                "modal_body" => "modal_body2", //harus beda
                                "camera" => false,
                                //   "hidden_file" => "thumbnails",
                                "image_id" => "showpreview2", //harus beda  
                            )
                            ),
                            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                                "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                                "unik" => "T", "required" => "Y"), 
            
        //    array("nm" => "notelplainnya", "label" => "No Telp Lainnya", "maxlength" => 20,
        //           "jns" => "text", "readonly" => false,
        //           "base_kolom" => "type", "base_tabel" => "type_mitra",
        //           "unik" => "T", "required" => "Y"),                      
             array("nm" => "idjenismobilygdisewa", "label" => "Jenis Mobil yang disewa", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,type from m_typemobil where isdeleted=0 ",
                "base_kolom" => "type", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"), 
           array("nm" => "tglsewa", "label" => "Tanggal Sewa", "maxlength" => 100,
                "jns" => "date", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
           array("nm" => "jamsewa", "label" => "Jam Sewa", "maxlength" => 100,
                "jns" => "time", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
           array("nm" => "idlamapakai", "label" => "Lama Pemakaian", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,lamapakai from m_lamapakai where isdeleted=0 ",
                "base_kolom" => "lamapakai", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),  
           array("nm" => "tglkembali", "label" => "Tanggal Kembali", "maxlength" => 100,
                "jns" => "date", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
            
                array("nm" => "ytsopir", "label" => "Centang Jika Menggunakan Jasa Sopir (Elf/Hiace-Wajib)", "maxlength" => 100,
                "jns" => "checkbox", "readonly" => false,
                "base_kolom" => "Centang Jika Menggunakan Sopir", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),     
         
            array("nm" => "digunakanuntuk", "label" => "Mobil digunakan Untuk", "maxlength" => 100,
                "jns" => "textarea", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"), 
                array("nm" => "lokasitujuan", "label" => "Tujuan Perjalanan", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"), 
                array("nm" => "idpesanke", "label" => "Order Kepada", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,user from m_user where isdeleted=0 and idlevel='88334013-f56e-11ea-9bc5-4cedfb2c8d58'",
                "base_kolom" => "user", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),   

            // array("nm" => "status", "label" => "Status", "maxlength" => 100,
            //     "jns" => "plaintext", "readonly" => true,
            //     "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            //     "unik" => "T", "required" => "Y"),

        );
        $this->ie_detail = array(
                array("nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
                    "jns" => "combocustomquery", "readonly" => false,
                    "customquery" =>   "",
                    "base_kolom" => "nama", "base_tabel" => "m_yt",
                    "unik" => "Y", "required" => "Y"),
                array("nm" => "qty", "label" => "Qty", "maxlength" => 5,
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

    public function getKelurahan()
    {
        $idkecamatan = $this->input->post("idkecamatan");
        $query       = "select a.id,a.kelurahan as text from m_kelurahan a where a.isdeleted=0 and a.idkecamatan='$idkecamatan'";
        $hasil       = $this->db->query($query)->result_array();
        // echo $this->db->lat_query();
        $hasil       = json_encode($hasil);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));

    }

    public function getKabupaten()
    {
        $idpropinsi = $this->input->post("idpropinsi");
        $query      = "select a.id,a.kotakabupaten as text from m_kotakabupaten a where a.isdeleted=0 and a.idpropinsi='$idpropinsi'";
        $hasil      = $this->db->query($query)->result_array();
        $hasil      = json_encode($hasil);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getKecamatan()
    {
        $idkabupaten = $this->input->post("idkabupaten");
        $query = "select a.id,a.kecamatan as text from m_kecamatan a where a.isdeleted=0 and a.idkabupaten='$idkabupaten'";
        $hasil = $this->db->query($query)->result_array();
        $hasil = json_encode($hasil);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    

   

    public function  getNIK(){
        $nik = $this->input->post("nik");
        $cek = $this->db->query("select namalengkap from m_pelanggan where nik='$nik'")->row_array();
        
        // $hasil = $cek;
        $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($cek));
    }

    public function getLamaHari(){
        $idlamahari  = $this->input->post("idlamahari");
        $tglsewa     = $this->input->post("tglsewa");
        $tanggalsewa = tglIndoToSQL($tglsewa, "/");
        $selisih     = $idlamahari-1;
        $cek = $this->db->query("SELECT DATE_ADD('$tanggalsewa', INTERVAL $selisih DAY) as tanggal")->row_array();
        
        $tanggalkembali = tglSqlToIndo($cek["tanggal"]);
        $hasil = array("tanggalkembali"=>$tanggalkembali);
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
        // $data["idt"] = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();
        $data["idt"] = $this->db->query("select * from identitas where id=1")->row_array();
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

    public function order()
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
            $this->load->view($this->folderview . "/contentorder");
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
        $hasil         = $this->Model_inputrental->savemaster($master, $items,$mode);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }

  

    public function savedetail()
    {
        $master        = $this->master;
        $items         = $this->ie_detail;
        $hasil         = $this->Model_inputrental->savedetail($master, $items);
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
        // $data["idt"] = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();
        $data["idt"] = $this->db->query("select * from identitas where id=1")->row_array();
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
            "assets/plugins/croppie/croppie.css",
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

            "assets/plugins/select2/dist/js/select2.min.js",
            "assets/js/app/tabel/tabel".$this->master["controller"]."Det.js?version=".$this->lastversion,
           "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=".$this->lastversion,
            "assets/js/app/firebase.js?version=".$this->lastversion,
        );
        $cropscript = "";

        $crop_ie = "";
        $ie_master = $this->ie_master;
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

        
        $data["customscript"] = "Tabel.init('" . base_url() . "','" . $temp_id . "');

                                    $('#tglsewa').datepicker({
                                        todayHighlight: true,
                                        autoclose: true,
                                        orientation : 'bottom',
                                        format: 'dd/mm/yyyy',
                                        startDate: new Date() 
                                    });

                                    $('#tglkembali').datepicker({
                                        todayHighlight: true,
                                        autoclose: true,
                                        orientation : 'bottom',
                                        format: 'dd/mm/yyyy',
                                        startDate: new Date() 
                                    });

                                    
                                   
                                  Sevensmarts.init('" . base_url() . "');
                                  
                                  Highlight.init();
                                  $crop_ie

                                  // get
                                    $(':file').filestyle('buttonText');
                                    // set
                                    $(':file').filestyle('buttonText', 'Ambil Foto');

                                  
                                    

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

        $this->load->view("global/header_menuuser", $data);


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
        $this->Model_inputrental->set_variable($tabel, $column_order, $column_search, $order);
        $list = $this->Model_inputrental->get_datatables();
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
            // "tampilkolom" => array("#","Action" ,"Kode","Nama","Type","Merk","Satuan","Kategori","Kelompok","Pelanggan","Harga Beli","PPN"),
           //  "tampilkolom" => array("#", "Action", "NIK", "Nama Lengkap","Domisili", "Status Domisili", "Selfi Depan Rumah","KTP","No Telp","No Telp Lainnya","Jenis Mobil yang disewa","Tanggal Sewa","Jam Sewa","Lama Pakai", "Tgl Kembali","YT Sopir","Keperluan","Tujuan","Order"),
           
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

                        <button $printdis data-temp_id='$temp_id' data-id='$id' data-toggle='tooltip' title='Surat Jalan'
                        class='btn btn-warning btn-xs cetaksj'>
                        <i class='fa fa-print fa-md'></i>
                        </button>

                     
                    </div>";

             // "tampilkolom" => array("#", "Action", Tanggal, "NIK", "Nama Lengkap","Domisili", "No Telp","No Telp Lainnya","Status Domisili",
             // "Selfi Depan Rumah","KTP",
        //"Jenis Mobil yang disewa","Tanggal Sewa",
        //"Jam Sewa","Lama Pakai", "Tgl Kembali","YT Sopir","Keperluan","Tujuan","Order"),         
            $row[] = tglX2Indonesia($dt->tglinvoice);
            $row[] = $dt->namalengkap;
            $row[] = $dt->nik;
            $row[] = $dt->notelp;
            $row[] = $dt->notelplainnya;
            $row[] = $dt->domisili;
            $row[] = $dt->statusdomisili;
            $link = base_url() . "assets/images/lampiran/";
            $fotoktp = $link."".$dt->fotoktp;
            $fotodomisili = $link."".$dt->fotodomisili;
           
            $row[] = "<img src='$fotodomisili' width='100px' />";
            $row[] = "<img src='$fotoktp' width='100px' />";
            $row[] = $dt->mobildisewa;
            $row[] = tglX2Indonesia($dt->tglsewa)." - ".$dt->jamsewa;
            $row[] = $dt->lamapakai;
            $row[] = tglX2Indonesia($dt->tglkembali);
            $row[] = $dt->ytsopir;
            $row[] = $dt->digunakanuntuk;
            $row[] = $dt->lokasitujuan;
            $row[] = $dt->orderdari;
            

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_inputrental->count_all(),
            "recordsFiltered" => $this->Model_inputrental->count_filtered(),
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
         
        $dtbukti = $this->db->query("select * from t_inputrental where temp_id=$temp_id")->row_array();
        $nobuktijual = $dtbukti["nobukti"];
       // echo $nobukti;
        $pj           = strlen($nobuktijual);
        $potong       = substr($nobuktijual,2,$pj);
        $nobuktiretur = "RJ".$potong;
        if($nobuktiretur==$nobuktijual){
            $nobuktiretur = $nobuktijual."-1";
        }
        $new_temp_id  = "";
        

        $cek = $this->db->query("select * from t_returinputrental where isdeleted=0 and status='O'")->num_rows();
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
            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from t_inputrental where isdeleted=0")->row_array();
            $dtmasterduplikat["num"]        = $k["maxnum"]; //nnati tidak perlu diubah
            $dtmasterduplikat["useri"]      = $this->session->userdata("username"); 

            $this->db->set('id', 'UUID()', FALSE);
            $this->db->insert("t_returinputrental",$dtmasterduplikat);

            $detail = $this->db->query("select * from t_inputrentaldet where temp_id=$temp_id")->result_array();
            foreach($detail as $d){
              //  echo "masuk detail";
                unset($d["temp_id"]);
                unset($d["created"]);
                unset($d["deleted"]);
                unset($d["id"]);
                $d["temp_id"] = $new_temp_id;
                $d["created"] = date("Y-m-d H:i:s");
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("t_returinputrentaldet",$d);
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
                                   from t_inputrental a 
                                   left join m_pelanggan b 
                                   on a.idpelanggan = b.id
                                   left join divisi c 
                                   on a.iddivisi = c.id
                                   left join m_bayar d 
                                   on a.idbayar=d.id
                                   where a.temp_id=$temp_id")->row_array();

        $detail = $this->db->query("select a.*,b.satuan,c.kode as kode,c.nama as namabarang,concat(c.kode,' - ',c.nama) as barang from 
                                    t_inputrentaldet a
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
                                   from t_inputrental a 
                                   left join m_pelanggan b 
                                   on a.idpelanggan = b.id
                                   left join divisi c 
                                   on a.iddivisi = c.id
                                   left join m_bayar d 
                                   on a.idbayar=d.id
                                   where a.temp_id=$temp_id")->row_array();

        $detail = $this->db->query("select a.*,b.satuan,c.kode as kode,c.nama as namabarang,concat(c.kode,' - ',c.nama) as barang from 
                                    t_inputrentaldet a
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
        $this->Model_inputrental->set_variableDet($tabelDet, $column_orderDet, $column_searchDet, $orderDet,$temp_id);
        $list = $this->Model_inputrental->get_datatablesDet();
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
            "recordsTotal" => $this->Model_inputrental->count_allDet(),
            "recordsFiltered" => $this->Model_inputrental->count_filteredDet(),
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
                    as e on e.idbarang=a.id where e.harga>0 and a.isdeleted=0";
                    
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
            array("nm" => "qty", "label" => "Qty", "maxlength" => 5,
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
      
        $c2 = $this->db->query("select a.idpelanggan from t_inputrental a 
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

        $hasil = $this->Model_inputrental->savehargabeli();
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
        $data["rec"] = $this->db->query("select * from m_inputrental where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/setpelanggan', $data);
    }

    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_inputrental->saveM7($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

   
    public function saveAkses()
    {
        $hasil = $this->Model_inputrental->saveAkses();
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
        $hasil = $this->Model_inputrental->hpsM7($tabelmaster, $syarathapus, $id);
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
        $hasil= $this->Model_inputrental->hapusdetail($tabeldetail,$tabelmaster, $syarathapus, $id, $temp_id,$controller);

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
                    $inputrental = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($inputrental);
                    if ($banyak == 7) {

                        $type = str_replace("\"", "", $inputrental[2]);
                        $merk = str_replace("\"", "", $inputrental[3]);
                        $satuan = str_replace("\"", "", $inputrental[4]);
                        $kategori = str_replace("\"", "", $inputrental[5]);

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
                    $inputrental = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($inputrental);
                    if ($banyak == 7) {
                        // 0           1,       2        3        4       5          6
                        //"PART_NO","NM_BRG","TY_BRG","MR_BRG","SATUAN","KT_BRG","JML_STOK"
                        $kode = str_replace("\"", "", $inputrental[0]);
                        $nama = str_replace("\"", "", $inputrental[1]);
                        $new["kode"] = $kode;
                        $new["nama"] = $nama;
                        $new["useri"] = $this->session->userdata("username");
                        $new["created"] = date("Y-m-d H:i:s");
                        $new["ytupload"] = "Y";
                        $new["isdeleted"] = 0;

                        $type = str_replace("\"", "", $inputrental[2]);
                        $merk = str_replace("\"", "", $inputrental[3]);
                        $satuan = str_replace("\"", "", $inputrental[4]);
                        $kategori = str_replace("\"", "", $inputrental[5]);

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
                                $this->db->insert("m_inputrental", $new);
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
