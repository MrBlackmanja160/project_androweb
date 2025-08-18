<?php
defined('BASEPATH') or exit('No direct script access allowed');

class buattemplate extends CI_Controller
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
        ($this->isglobal == "Y") ? $this->load->model('global/Model_buattemplate') : $this->load->model($this->scope . '/Model_buattemplate');
        $this->folderview = ($this->isglobal == "Y") ? "global/buattemplate" : $this->scope . "/buattemplate";
        $this->things = "Buattemplate";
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
            "tabel" => "t_buattemplate",
            "tabeldet" => "t_buattemplatedet",
            "save_master" => "savemaster",
            "save_detail" => "savedetail",
            "idTabel" => "data-table", // id tabel,
            "idTabelDet" => "data-tabledet", // id tabel,
            "id_name" => "idM7", // id data per row
            "tampilkolom" => array("#", "Action","Nama"),
            "tampilkolomdet" => array("#", "Action","Komponen","Code"),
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
        $this->tabel = "t_buattemplate a";
        $this->tabelDet = "t_buattemplatedet a";

        $this->column_order = array(null, null, "a.nobukti","a.ket");
        $this->column_search = array("a.nobukti","a.ket");
        $this->order = array("a.created" => "desc");

        $this->column_orderDet = array(null, null);
        $this->column_searchDet = array("b.nama","a.email");
        $this->orderDet = array("a.urut" => "asc");

//untuk select kolom nm = harus sama dengan nama kolom di base_tabel
        //"tampilkolom" => array("#","Action" ,"Kode","Nama","Merk","Kelompok","Jenis","PPN"),
      

        $this->ie_master = array(
            array("nm" => "nama", "label" => "Nama", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
            array("nm" => "deskripsi", "label" => "Deskripsi", "maxlength" => 500,
                "jns" => "text", "readonly" => false,"customdata"=> array("deskripsi"=>""),
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
            array("nm" => "folder_assets", "label" => "Folder Assets", "maxlength" => 500,
                "jns" => "text", "readonly" => false,"customdata"=> array("deskripsi"=>""),
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama","customdata"=>array("deskripsi"=>"Simpan di Folder Template"),
                "unik" => "T", "required" => "Y"),
            // array("nm" => "dari", "label" => "Dari", "maxlength" => 100,
            //     "jns" => "text", "readonly" => false,
            //     "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            //     "unik" => "T", "required" => "Y"),
            // array("nm" => "bidang", "label" => "Bidang", "maxlength" => 100,
            //     "jns" => "text", "readonly" => false,
            //     "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            //     "unik" => "T", "required" => "Y"),
            // array("nm" => "notelp_pic", "label" => "No Telp PIC Dinas", "maxlength" => 100,
            //     "jns" => "text", "readonly" => false,
            //     "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            //     "unik" => "T", "required" => "Y"),
            // array("nm" => "linkpdf", "label" => "Lampiran PDF", "maxlength" => 10000,
            //     "jns" => "uploadpdf", "readonly" => false,
            //     "base_kolom" => "type", "base_tabel" => "type_mitra",
            //     "unik" => "T", "required" => "T"),    
            // array("nm" => "emailujicoba", "label" => "Email Uji Coba", "maxlength" => 100,
            //     "jns" => "text", "readonly" => false,
            //     "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            //     "unik" => "T", "required" => "Y"),

        );

        $this->ie_detail = array(
            array("nm" => "urut", "label" => "No Urut", "maxlength" => 100000,
            "jns" => "angka", "readonly" => false,
            "customquery" =>   "select id,concat(urut,' - ',type) as nama from m_typebarang where isdeleted=99 order by urut asc",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "Y"), 
            array("nm" => "idkomponen", "label" => "Komponen", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" =>   "select id,nama from m_komponendesain where isdeleted=0",
                "base_kolom" => "nama", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "Y"),
            array("nm" => "sourcecode", "label" => "Source Code", "maxlength" => 100000,
                "jns" => "textareawithfile", "readonly" => false,"style"=>"height:100px",
                "customquery" =>   "select id,concat(urut,' - ',type) as nama from m_typebarang where isdeleted=99 order by urut asc",
                "base_kolom" => "nama", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "Y"), 
            array("nm" => "ytendtag", "label" => "End Tag?", "maxlength" => 50,"iddefault" => "T",
                "jns" => "checkbox", "readonly" => false,
                "unik" => "T", "required" => "Y"),
            array("nm" => "endsourcecode", "label" => "End Tag", "maxlength" =>100,
                "jns" => "textareawithfile", "readonly" => false,
                "customquery" =>   "select id,concat(urut,' - ',type) as nama from m_typebarang where isdeleted=99 order by urut asc",
                "base_kolom" => "nama", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "Y"), 
         
            // array("nm" => "gambar", "label" => "Screen Shoot", "maxlength" => 3,
            //     "jns" => "croppie", "readonly" => false,
            //     "croppie" => array(
            //         "judul" => "Upload Foto",
            //         "tipe" => "CropFoto",
            //         "catatan" => "",
            //         "folderimage" => "assets/images",
            //         "image_id" => "showpreview",
            //         "data" => array(
            //                     "camera" => true,
            //                     "div_id" => "uploadprofil",
            //                     "input_id" => "uploadimage",
            //                     "imagebase64" => "imagebase64",
            //                     "btnupload" => "btnupload",
            //                     "formupload" => "formcinta",
            //                     "type" => "square", //circle\
            //                     "viewport" => array("width" => "200", "height" => "200"),  //tinggi 33, lebar 21.5  * 13
            //                     "boundary" => array("width" => "220", "height" => "220"),
            //                     "control"  => $hs."/".$controller,
            //                     "modal_id" => "modalcroppie",
            //                     "modal_body" => "modal_body",
            //                     "image_id" => "showpreview",
            //                 )
            //         ),
            //         "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            //             "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            //             "unik" => "T", "required" => "Y"),        
           
            
       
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
            $new_path                 = "assets/images/lampiran/" . $idcombine . ".jpg";
            $namafile = $idcombine . ".jpg";
            compress($path, $new_path, 80);


            $hasil = array("sukses" => "Y", "pesan" => "Berhasil", "path" => base_url() . "assets/images/lampiran/$namafile", "namafile" => $namafile);
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($hasil));
        }
    }


    public function hapusdetailcentang(){

        $data = $_POST;
        $itemhapus = $data["id"];
        foreach($itemhapus as $i){
            $now = date("Y-m-d H:i:s");

            $master = $this->master;
            $tabeldetail = $master["tabeldet"];
            $cek = $this->db->query("select temp_id from $tabeldetail where id='$i'")->row_array();
            $tabelmaster = $this->tabel;
            $controller  = $master["controller"];
            $syarathapus = $master['syarathapusDet'];
            $id          = $i;
            $temp_id     = $cek["temp_id"];
            $hasil =   $this->Model_buattemplate->hapusdetail($tabeldetail,$tabelmaster, $syarathapus, $id, $temp_id,$controller);

        }



        // $hasil = array("Sukses"=>"Y","Pesan"=>"Hapus Selected Berhasil");
            $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));

    
        
    }
   

    public function getType()
    {
        $idkategori = $this->input->post("idkategori");
        $query = "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as text 
        from 
        m_typebarang a 
        left join m_kategoribarang b 
        on a.idkategori=b.id 
        left join m_kelompokbarang c 
        on b.idkelompokbarang = c.id
        where a.isdeleted=0 and b.id='$idkategori'";
        $hasil = json_encode($this->db->query($query)->result_array());
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getBarang()
    {
        $idtype = $this->input->post("idtype");
        $idkategori = $this->input->post("idkategori");
        $tabel = getTabelFromKategori($idkategori);

        $query = "select a.id,a.nama as text from $tabel a 
                  left join m_typebarang b on a.idtype=b.id 
                  
                  where a.idtype='$idtype' and a.isdeleted=0 order by a.nama asc";

       $data  = $this->db->query($query)->result_array();

    //    echo $this->db->last_query();

       $kosong = array("id"=>"kosong","text"=>"Pilih Barang");
       array_unshift($data,$kosong);
     //  print_r($data);
       $hasil = json_encode($data);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function retur(){

        $temp_id = $this->input->post("temp_id");
        $this->db->trans_begin();
    
        $Pesan = "Berhasil";
        $Sukses = "T";     
         
        $dtbukti = $this->db->query("select * from t_buattemplate where temp_id=$temp_id")->row_array();
        $nobuktibeli = $dtbukti["nobukti"];
       // echo $nobukti;
        $pj           = strlen($nobuktibeli);
        $potong       = substr($nobuktibeli,2,$pj);
        $nobuktiretur = "RB".$potong;
        if($nobuktiretur==$nobuktibeli){
            $nobuktiretur = $nobuktibeli."-1";
        }
        $new_temp_id  = "";
        

        $cek = $this->db->query("select * from t_returbuattemplate where isdeleted=0 and status='O'")->num_rows();
        if($cek>0){
            $Sukses = "T";
            $Pesan  = "Masih Ada Bukti Retur Status O";
        }else{
          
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
            $dtmasterduplikat["nobuktibeli"]  = $nobuktibeli;
            $dtmasterduplikat["temp_id"]      = $new_temp_id;
            $dtmasterduplikat["temp_idbeli"]  = $temp_id;
            $dtmasterduplikat["tglinvoice"]   = date("Y-m-d");
            $dtmasterduplikat["created"] = date("Y-m-d H:i:s");
            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from t_buattemplate where isdeleted=0")->row_array();
            $dtmasterduplikat["num"]        = $k["maxnum"]; //nnati tidak perlu diubah
            $dtmasterduplikat["useri"]      = $this->session->userdata("username"); 

            $this->db->set('id', 'UUID()', FALSE);
            $this->db->insert("t_returbuattemplate",$dtmasterduplikat);

            $detail = $this->db->query("select * from t_buattemplatedet where temp_id=$temp_id")->result_array();
            foreach($detail as $d){
                unset($d["temp_id"]);
                unset($d["created"]);
                unset($d["deleted"]);
                unset($d["id"]);
                $d["temp_id"] = $new_temp_id;
                $d["created"] = date("Y-m-d H:i:s");
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("t_returbuattemplatedet",$d);
            }

            $Sukses = "Y";
            $Pesan  = "Berhasil";
        }

        $this->db->trans_commit();

        $hasil         =  array("Sukses"=>$Sukses,"Pesan"=>$Pesan,"temp_idretur"=>$new_temp_id);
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

    public function exampletemplate()
    {
       
        $this->load->view($this->folderview . "/example");

    }

    public function savemaster()
    {
        $master        = $this->master;
        $items         = $this->ie_master;
        $mode          = $this->uri->segment(4);
        $hasil         = $this->Model_buattemplate->savemaster($master, $items,$mode);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }

    public function CekYangTerkirim(){
        $temp_id             = $this->uri->segment(4);
        $jmltotalperusahaan  = $this->db->query("select id from t_buattemplatedet where temp_id=$temp_id and isdeleted=0")->num_rows();
        $jmlemailyangdikirim = $this->db->query("select id from t_buattemplatedet where temp_id=$temp_id and email <> '' and isdeleted=0")->num_rows();

        $sdhdikirim          = $this->db->query("select id from t_buattemplatedet where temp_id=$temp_id and statusemail='terkirim'")->num_rows();
        
        $sdgkirim_namaperusahaan = $this->session->userdata("sdgkirim_namaperusahaan");
        $sdgkirim_email = $this->session->userdata("sdgkirim_email");

        $hasil         = array("jmltotalperusahaan"      => $jmltotalperusahaan,
                               "jmlemailyangdikirim"     => $jmlemailyangdikirim,
                               "sdhdikirim"              => $sdhdikirim,
                               "sdgkirim_namaperusahaan" => $sdgkirim_namaperusahaan,
                               "sdgkirim_email"          => $sdgkirim_email);

        // $this->output
        // ->set_content_type('application/json')
        // ->set_output(json_encode($hasil));

      



    }

    public function ProsesKirimEmail(){
        // header('Content-type: text/html; charset=utf-8');
        // header("Cache-Control: no-cache, must-revalidate");
        // header ("Pragma: no-cache");

        // set_time_limit(0);

        // ob_implicit_flush(1);

        ini_set('output_buffering', "ON");
		ob_implicit_flush(true);
        // ini_set('max_execution_time', 50000);


        // $temp_id = $this->input->post("temp_id");
        $temp_id = $this->uri->segment(4);
        

        $master        = $this->master;
        $tabel         = $master['tabel'];
        $tabeldetail   = $master["tabeldet"];
        $databukti     = $this->db->query("select * from $tabel where temp_id=$temp_id")->row_array();
        $datadetail    = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0");
        $emailpengirim = array("hipentadiskopnakerbyl@gmail.com",
                               "hipentadiskopnakerbyl2@gmail.com",
                               "hipentadiskopnakerbyl3@gmail.com",
                               "hipentadiskopnakerbyl4@gmail.com",
                               "hipentadiskopnakerbyl5@gmail.com",
                               "hipentadiskopnakerbyl6@gmail.com",
                               "hipentadiskopnakerbyl7@gmail.com",
                               "hipentadiskopnakerbyl8@gmail.com",
                               "hipentadiskopnakerbyl9@gmail.com",
                               "hipentadiskopnakerbyl10@gmail.com",
                                );
            $urutkirimemail = 0;   
            $indexemail = 0;            

            foreach($datadetail->result_array() as $dtdet){
            $iddetail = $dtdet["id"];
            $idperusahaan   = $dtdet["idperusahaan"];
            $temp_idrequest = $temp_id;

            $urutkirimemail++;

            if($urutkirimemail % 10 == 0){
            $indexemail++;
            }

            if($indexemail==10){
            $indexemail = 0;
            }

            $sendEmailPengirim = $emailpengirim[$indexemail];

            $email = $dtdet["email"];
            $judul = $databukti["judul"];
            $deskripsi = $databukti["deskripsi"];
            $notelp_pic = $databukti["notelp_pic"];
            $dari = $databukti["dari"];
            $bidang = $databukti["bidang"];
            $linkpdf = $databukti["linkpdf"];

            $dtper = $this->db->query("select * from m_perusahaan where id=$idperusahaan")->row_array();

            $username = $dtper["user"];
            $password = $dtper["password"];
            $namaperusahaan = $dtper["nama"];

            $sedangkirim = array("sdgkirim_namaperusahaan"=>$namaperusahaan,"sdgkirim_email"=>$email);

            $this->session->set_userdata($sedangkirim);

            $deskripsi = str_replace("#namaperusahaan","<b>$namaperusahaan</b>",$deskripsi);

            if($email!=""){
                $data = [
                        "emailpengirim"    => "$sendEmailPengirim",
                        "passwordpengirim" => "Kenzy2907",
                        "emailtujuan"      => "$email",
                        "namaperusahaan"   => "$namaperusahaan",
                        "judul"            =>  $judul,
                        "namapegirim"      => "Dinas Koperasi dan Tenaga Kerja Boyolali",
                        "isicontent"       => $deskripsi,
                        "telp"             => $notelp_pic,
                        "username"         => $username,
                        "pass"             => $password,
                        "alamat"           => "Kompleks Perkantoran Terpadu, Jl. Nusantara, Tegalarum, Kemiri, Mojosongo, Boyolali Regency, Central Java 57482",
                        "dari"             => "$dari",
                        "bidang"           => "$bidang",
                        "linkpdf"          => "$linkpdf",
                        "urlaplikasi"      => "https://7smarts.id/",
                        "urlfacebook"      => "https://id-id.facebook.com/",
                        "urltwiter"        => "https://twitter.com/",
                        "urlinstagram"     => "https://www.instagram.com/",
                        "urlyoutube"       => "https://www.youtube.com/",
                        "bgimage"          => "https://i.imgur.com/QiQTGKV.png",
                        "logo"             => "https://i.imgur.com/0Gk6jU4.png",
                        "imgfacebook"      => "https://i.imgur.com/4wjEnEx.png",
                        "imgtwiter"        => "https://i.imgur.com/uARzhv9.png",
                        "imginstagram"     => "https://i.imgur.com/Ot45ejR.png",
                        "imgyoutube"       => "https://i.imgur.com/3E83VhN.png",
                ];

                    $kirim = kirimEmail($data);
                    if($kirim){
                        
                        
                    
                        $ds["statusemail"] = "terkirim";
                        $ds["emailpengirim"] = $sendEmailPengirim;
                        $ds["waktukirim"] = date("Y-m-d H:i:s");
                        $this->db->where("id",$iddetail);
                        $this->db->update("t_buattemplatedet",$ds);

                        $temp_id             = $this->uri->segment(4);
                        $jmltotalperusahaan  = $this->db->query("select id from t_buattemplatedet where temp_id=$temp_id and isdeleted=0")->num_rows();
                        $jmlemailyangdikirim = $this->db->query("select id from t_buattemplatedet where temp_id=$temp_id and email <> '' and isdeleted=0")->num_rows();
                
                        $sdhdikirim          = $this->db->query("select id from t_buattemplatedet where temp_id=$temp_id and statusemail='terkirim'")->num_rows();
                        
                        // $sdgkirim_namaperusahaan = $this->session->userdata("sdgkirim_namaperusahaan");
                        // $sdgkirim_email = $this->session->userdata("sdgkirim_email");
                
                        sleep(1);
                        $hasil = [];

                        $hasil         = array("jmltotalperusahaan"      => $jmltotalperusahaan,
                                               "jmlemailyangdikirim"     => $jmlemailyangdikirim,
                                               "sdhdikirim"              => $sdhdikirim,
                                               "sdgkirim_namaperusahaan" => $namaperusahaan,
                                               "sdgkirim_email"          => $email);

                        echo json_encode($hasil)."|";
           

                        ob_flush();
			            flush();

                       
                        
                    }else{

                        $ds["statusemail"] = "gagal";
                        $ds["emailpengirim"] = $sendEmailPengirim;
                        $ds["waktukirim"] = date("Y-m-d H:i:s");
                        $this->db->where("id",$iddetail);
                        $this->db->update("t_buattemplatedet",$ds);

                    }

                }

            }

            sleep(1);
    }


    public function savedetail()
    {

        $master        = $this->master;
        $items         = $this->ie_detail;
        $hasil         = $this->Model_buattemplate->savedetail($master, $items);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));

    }

    public function upload_pdf()
    {
        $user       = rand(5, 10000);
        $fileName   = $_FILES["file"]["name"];
        $extension  = pathinfo($fileName, PATHINFO_EXTENSION);
        $fileTemp   = $_FILES["file"]["tmp_name"];
        $nmfile     = $user . '.' . $extension;
        $filetujuan = "berkas/pdf/" . $nmfile;

        if (move_uploaded_file($fileTemp, $filetujuan)) {
            $filesimpan = base_url().$filetujuan;
            $hasil      = array('nama' => $nmfile, 'path' => $filesimpan);
            $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
        }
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
            "assets/plugins/x-editable-bs4/dist/inputs-ext/typeaheadjs/lib/typeahead.js-bootstrap.css",
            "assets/plugins/croppie/croppie.css",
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
            "assets/plugins/croppie/croppie.js",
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


        $crop_ie = "";
        $ie_master = $this->ie_master;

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
                $linkupload = base_url()."$scope/$controller/upload_pdf";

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
        $potonganbuattemplate = valtodb("moneyjava",$this->input->post("potongan"));
        $temp_id     = $this->input->post("temp_id");
        $tabel       = $this->master["tabeldet"];
        $tabelmaster = $this->master["tabel"];
        
        $su          = $this->db->query("select ifnull(sum(total),0) as total from $tabel where temp_id=$temp_id and isdeleted=0")->row_array();
        $sa          = $this->db->query("select ifnull(potonganbuattemplate,0) as potonganbuattemplate from $tabelmaster where temp_id=$temp_id and isdeleted=0")->row_array();
        
        $total       = $su["total"];
      //  $potonganbuattemplate = $sa["potonganbuattemplate"];
        $grandtotal = $total-$potonganbuattemplate;
        $pajak = 0;
        if($ytpajak=="Y"){
            $pajak = $grandtotal * (10/100);
        }

        $grandakhir = $grandtotal + $pajak; 
        $new["total"] = $total;
        $new["potonganbuattemplate"] = $potonganbuattemplate;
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
                                                        "potonganbuattemplate" => convMoney($potonganbuattemplate),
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
        $master = $this->db->query("select a.*,concat(b.kode,' - ',b.nama) as suplier
                                   from t_buattemplate a 
                                   left join m_suplier b 
                                   on a.idsuplier = b.id
                                   left join divisi c 
                                   on a.iddivisi = c.id
                                   where a.temp_id=$temp_id ")->row_array();

        $detail = $this->db->query("select a.*,b.satuan,c.kode as kode,c.nama as namabarang,concat(c.kode,' - ',c.nama) as barang from 
                                    t_buattemplatedet a
                                    left join m_satuanbarang b on a.idsatuan = b.id
                                    left join m_barang c on a.idbarang=c.id
                                    where temp_id=$temp_id and a.isdeleted=0 order by a.created asc");
        $idt     = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'");
        $data["record"] = $master;
        $data["detail"] = $detail->result_array();
        $data["idt"] = $idt->row_array();
        $iddivisi = $master["iddivisi"];//$this->session->userdata("idcabang");
        $data["terbilang"] = terbilang($master["grandtotal"]);
        $data["divisi"] = $this->db->query("select * from divisi where id='$iddivisi'")->row_array();
        return $this->load->view($this->folderview . '/cetaknota',$data);
    }

    function ubahEmail(){
        $emailtemp = array(
                    "ariftrijoko@gmail.com",
                    "excelfclip@gmail.com",
                    "bagasfebri172@gmail.com",
                    "bagaskempong172@gmail.com",
                    "oxug@mailree.live",
                    "lidi@senduvu.com",
                    "sapu@senduvu.com",
                    "kursi@senduvu.com",
                    "restu@senduvu.com",
                    "basgat@gurumail.xyz",
                    "moci@gurumail.xyz",
                    "world@senduvu.com",
                    "pdf@senduvu.com",
                    "ctr@gurumail.xyz",
                    "nctgzcb@mailree.live",
                    "pace@mailree.live",
                    "datuk@gurumail.xyz",
                    "oppa@gurumail.xyz",
                    "mom@mailree.live",
                    "orang@gurumail.xyz",
                    "mojila@mailpoly.xyz",
                    "pirepok@senduvu.com",
                    "crom@mailpoly.xyz",
                    "lenopo@senduvu.com",
                    "uwoc@senduvu.com",
                    "maymom@mailpoly.xyz",
                    "bambang@mailree.live",
                    "kasan@mailpoly.xyz",
                    "cuss@senduvu.com",
                    "novygod@mailree.live",
                    "moko@senduvu.com",
                    "agus@mailree.live",
                    "sri@senduvu.com",
                    "nyot@gurumail.xyz",
                    "jjel@gurumail.xyz",
                    "dalyono@senduvu.com",
                    "sukamto@senduvu.com",
                    "sukini@mailpoly.xyz",
                    "bagio@senduvu.com",
                    "gay@gurumail.xyz",
                    "manalagi@senduvu.com",
                    "kopipagi@mailree.live",
                    "teh@senduvu.com",
                    "susu@senduvu.com",
                    "dkprl@senduvu.com",
                    "gaga@gurumail.xyz",
                    "gugu@senduvu.com",
                    "gege@mailpoly.xyz",
                    "dpr@senduvu.com",
                    "ri@mailree.live",
                    "qomari@gurumail.xyz",
                    "widodo@mailpoly.xyz",
                    "dalmadi@mailree.live",
                    "dalmanto@mailree.live",
                    "cjpexf@mailpoly.xyz",
                    "koyr@mailpoly.xyz",
                    "mgnudn@mailpoly.xyz",
                    "kxwy@mailpoly.xyz",
                    "tcvekzl@mailpoly.xyz",
                    "ruhuvh@mailpoly.xyz",
                    "phvyf@mailpoly.xyz",
                    "yfagzrc@mailpoly.xyz",
                    "uivziq@mailpoly.xyz",
                    "twcni@mailpoly.xyz",
                    "whcvj@mailree.live",
                    "btlzlt@mailree.live",
                    "xklf@mailree.live",
                    "kmre@mailree.live",
                    "jhit@mailree.live",
                    "qebbp@mailree.live",
                    "xnjfb@mailree.live",
                    "czbq@mailree.live",
                    "vuxwoq@mailree.live",
                    "ljpbfe@mailree.live",
                    "eune@mailree.live",
                    "oqst@mailree.live",
                    "vwkj@senduvu.com",
                    "rskyxr@senduvu.com",
                    "jrmf@senduvu.com",
                    "kcbfuw@senduvu.com",
                    "qrabc@mailree.live",
                    "icdf@mailree.live",
                    "vqjvpxt@gurumail.xyz",
                    "byia@senduvu.com",
                    "zikdox@mailree.live",
                    "yrrc@mailpoly.xyz",
                    "vziwre@mailree.live",
                    "svmc@mailree.live",
                    "ptnao@mailpoly.xyz",
                    "vttbdk@mailpoly.xyz",
                    "jhssouc@mailree.live",
                    "kujieca@mailree.live",
                    "kqtdaud@senduvu.com",
                    "gzwp@mailpoly.xyz",
                    "vwnbgud@gurumail.xyz",
                    "knzw@mailpoly.xyz",
                    "pnbrbon@mailree.live",
                    "biwn@mailree.live",
                    "lnvlyld@mailree.live",
                    "thjl@gurumail.xyz",
                    "mscxf@mailree.live",
                    "lxbukw@senduvu.com",
                    "wwonct@senduvu.com",
                    "oppj@gurumail.xyz",
                );

      $datadetail = $this->db->query("select * from t_buattemplatedet")->result_array();
      for ($i=0; $i < count($emailtemp) ; $i++) { 
           $iddetail = $datadetail[$i]["id"];
           $email    = $emailtemp[$i];
           $this->db->query("update t_buattemplatedet set email='$email' where id='$iddetail'");
           echo "email $email sdh diset di iddetail $iddetail <br>";
      }
    }

    public function kirimemailujicoba()
    {
        $temp_id = $this->input->post("temp_id");
        $databukti = $this->db->query("select * from t_buattemplate where temp_id=$temp_id")->row_array();
        
        $emailujicoba = $databukti["emailujicoba"];
        $judul = $databukti["judul"];
        $deskripsi = $databukti["deskripsi"];
        $notelp_pic = $databukti["notelp_pic"];
        $dari = $databukti["dari"];
        $bidang = $databukti["bidang"];
        $linkpdf = $databukti["linkpdf"];
        $username = "ONY";
        $password = "43091";

        // $sendEmailPengirim = 
        // $data = [
        //     "emailtujuan" => "$emailujicoba",
        //     "judul"       =>  $judul,
        //     "namapegirim" => "Dinas Koperasi dan Tenaga Kerja Boyolali",
        //     "isicontent"  => $deskripsi,
        //     "telp"        => $notelp_pic,
        //     "username"    => $username,
        //     "pass"        => $password,
        //     "alamat"      => "Kompleks Perkantoran Terpadu, Jl. Nusantara, Tegalarum, Kemiri, Mojosongo, Boyolali Regency, Central Java 57482",
        //     "dari"        => "$dari",
        //     "bidang"      => "$bidang",
        //     "linkpdf"     => "$linkpdf",
        //     "urlaplikasi" => "https://7smarts.id/",
        //     "urlfacebook" => "https://id-id.facebook.com/",
        //     "urltwiter"   => "https://twitter.com/",
        //     "urlinstagram"=> "https://www.instagram.com/",
        //     "urlyoutube"  => "https://www.youtube.com/",
        //     "bgimage"     => "https://i.imgur.com/QiQTGKV.png",
        //     "logo"        => "https://i.imgur.com/0Gk6jU4.png",
        //     "imgfacebook" => "https://i.imgur.com/4wjEnEx.png",
        //     "imgtwiter"   => "https://i.imgur.com/uARzhv9.png",
        //     "imginstagram"=> "https://i.imgur.com/Ot45ejR.png",
        //     "imgyoutube"  => "https://i.imgur.com/3E83VhN.png",
        // ];

        $sendEmailPengirim = "hipentadiskopnakerbyl@gmail.com";
        $namaperusahaan    = "Nama Perusahaan";

        $data = [
            "emailpengirim"    => "$sendEmailPengirim",
            "passwordpengirim" => "Kenzy2907",
            "emailtujuan"      => "$emailujicoba",
            "namaperusahaan"   => "$namaperusahaan",
            "judul"            =>  $judul,
            "namapegirim"      => "Dinas Koperasi dan Tenaga Kerja Boyolali",
            "isicontent"       => $deskripsi,
            "telp"             => $notelp_pic,
            "username"         => $username,
            "pass"             => $password,
            "alamat"           => "Kompleks Perkantoran Terpadu, Jl. Nusantara, Tegalarum, Kemiri, Mojosongo, Boyolali Regency, Central Java 57482",
            "dari"             => "$dari",
            "bidang"           => "$bidang",
            "linkpdf"          => "$linkpdf",
            "urlaplikasi"      => "https://7smarts.id/",
            "urlfacebook"      => "https://id-id.facebook.com/",
            "urltwiter"        => "https://twitter.com/",
            "urlinstagram"     => "https://www.instagram.com/",
            "urlyoutube"       => "https://www.youtube.com/",
            "bgimage"          => "https://i.imgur.com/QiQTGKV.png",
            "logo"             => "https://i.imgur.com/0Gk6jU4.png",
            "imgfacebook"      => "https://i.imgur.com/4wjEnEx.png",
            "imgtwiter"        => "https://i.imgur.com/uARzhv9.png",
            "imginstagram"     => "https://i.imgur.com/Ot45ejR.png",
            "imgyoutube"       => "https://i.imgur.com/3E83VhN.png",
    ];


        $kirim = kirimEmail($data);
        if($kirim){
            echo("Sukses Kirim Email");
        }
    }

    public function kirimemailulang()
    {
        $Sukses = "Y";
        $Pesan = "Berhasil";


        $temp_id = $this->input->post("temp_id");
        
        $databukti = $this->db->query("select * from t_buattemplate where temp_id=$temp_id")->row_array();
        
 
        $judul = $databukti["judul"];
        $deskripsi = $databukti["deskripsi"];
        $notelp_pic = $databukti["notelp_pic"];
        $dari = $databukti["dari"];
        $bidang = $databukti["bidang"];
        $linkpdf = $databukti["linkpdf"];

        $iddetail = $this->input->post("id");
        $dtdet = $this->db->query("select * from t_buattemplatedet where id='$iddetail'")->row_array();
        $iddetail = $dtdet["id"];
        $idperusahaan   = $dtdet["idperusahaan"];
        $temp_idrequest = $temp_id;

        $email = $dtdet["email"];
        
        $judul = $databukti["judul"];
        $deskripsi = $databukti["deskripsi"];
        $notelp_pic = $databukti["notelp_pic"];
        $dari = $databukti["dari"];
        $bidang = $databukti["bidang"];
        $linkpdf = $databukti["linkpdf"];

        $dtper = $this->db->query("select * from m_perusahaan where id=$idperusahaan")->row_array();

        $username = $dtper["user"];
        $password = $dtper["password"];
        $namaperusahaan = $dtper["nama"];

        $deskripsi = str_replace("#namaperusahaan","<b>$namaperusahaan</b>",$deskripsi);

        $sendEmailPengirim = "hipentadiskopnakerbyl@gmail.com";

        if($email==""){
                    $Sukses = "T";
                    $Pesan  = "Tidak ada Email yang terdaftar untuk Perusahaan $namaperusahaan";
        }

        if($Sukses=="Y"){
                $data = [
                    "emailpengirim"    => "$sendEmailPengirim",
                    "passwordpengirim" => "Kenzy2907",
                    "emailtujuan"      => "$email",
                    "namaperusahaan"   => "$namaperusahaan",
                    "judul"            =>  $judul,
                    "namapegirim"      => "Dinas Koperasi dan Tenaga Kerja Boyolali",
                    "isicontent"       => $deskripsi,
                    "telp"             => $notelp_pic,
                    "username"         => $username,
                    "pass"             => $password,
                    "alamat"           => "Kompleks Perkantoran Terpadu, Jl. Nusantara, Tegalarum, Kemiri, Mojosongo, Boyolali Regency, Central Java 57482",
                    "dari"             => "$dari",
                    "bidang"           => "$bidang",
                    "linkpdf"          => "$linkpdf",
                    "urlaplikasi"      => "https://7smarts.id/",
                    "urlfacebook"      => "https://id-id.facebook.com/",
                    "urltwiter"        => "https://twitter.com/",
                    "urlinstagram"     => "https://www.instagram.com/",
                    "urlyoutube"       => "https://www.youtube.com/",
                    "bgimage"          => "https://i.imgur.com/QiQTGKV.png",
                    "logo"             => "https://i.imgur.com/0Gk6jU4.png",
                    "imgfacebook"      => "https://i.imgur.com/4wjEnEx.png",
                    "imgtwiter"        => "https://i.imgur.com/uARzhv9.png",
                    "imginstagram"     => "https://i.imgur.com/Ot45ejR.png",
                    "imgyoutube"       => "https://i.imgur.com/3E83VhN.png",
            ];
    
    
            $kirim = kirimEmail($data);
            if($kirim){
                echo("Sukses Kirim Email");
                $ds["statusemail"] = "terkirim";
                $ds["emailpengirim"] = $sendEmailPengirim;
                $ds["waktukirim"] = date("Y-m-d H:i:s");
                $this->db->where("id",$iddetail);
                $this->db->update("t_buattemplatedet",$ds);
            }

        }

        $hasil    = array('Sukses'=> "$Sukses",'Pesan'=> "$Pesan");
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
        $this->Model_buattemplate->set_variable($tabel, $column_order, $column_search, $order);
        $list = $this->Model_buattemplate->get_datatables();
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
            $action = "<div class='btn-group' >
                            <button  data-temp_id='$temp_id' data-id='$id' data-toggle='tooltip' title='Edit'
                                class='btn btn-primary btn-xs $edtbtntransaksi'>
                                <i class='fa fa-edit fa-md'></i>
                           
                            <button  data-item='' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                                class='btn btn-danger btn-xs $hpsbtn'>
                                <i class='fa fa-trash fa-md'></i>
                            </button>
                        </div>";

            //            "tampilkolom" => array("#", "Action","Tanggal","Tanggal Kirim Email","Judul", "Jml Perusahaan"),
         
            $row[] = $no;
            $row[] = $action;

            $row[] = $dt->nama;
            $row[] = $dt->deskripsi;
            // $row[] = $dt->tglinvoice;
            // $row[] = $dt->judul;
            // $row[] = convMoneyCustom($dt->jmlperusahaan,0);

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_buattemplate->count_all(),
            "recordsFiltered" => $this->Model_buattemplate->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    public function getHargaJualBarang(){
        $idkategori = $this->input->post("idkategori");
        $idbarang = $this->input->post("idbarang");
        $harga  = getHargaJualBarang($idbarang,$idkategori);
        $data = array("harga"=>$harga);
        $hasil = json_encode($data);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
        

    }

    public function ajax_listDet()
    {
        $tabelDet = $this->tabelDet;
        $column_orderDet = $this->column_orderDet;
        $column_searchDet = $this->column_searchDet;
        $orderDet = $this->orderDet;
        $temp_id = $this->uri->segment(4);
        $this->Model_buattemplate->set_variableDet($tabelDet, $column_orderDet, $column_searchDet, $orderDet,$temp_id);
        $list = $this->Model_buattemplate->get_datatablesDet();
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
          
            $action = "<div class='btn-group' >
                        <button  data-id='$id' data-toggle='tooltip' title='Edit'
                            class='btn btn-primary btn-xs editdetail'>
                            <i class='fa fa-edit fa-md'></i>
                        </button>
                    
                        <button  data-item='' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                            class='btn btn-danger btn-xs hapusdetail'>
                            <i class='fa fa-trash fa-md'></i>
                        </button>
                    
                    </div>";
            $row = array();
       // "tampilkolomdet" => array("#", "Action","" ,"Nama Perusahaan","Email","Terkirim","Open Link","User"),
            $row[] = $dt->urut;
            $row[] = $action;
            $row[] = $dt->komponen;
            $row[] = $dt->sourcecode;
         
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_buattemplate->count_allDet(),
            "recordsFiltered" => $this->Model_buattemplate->count_filteredDet(),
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

        $data['items']   = $this->ie_detail;
        $data["temp_id"] = $this->input->post("temp_id");
        return $this->load->view($this->folderview . '/iEAddDetail', $data);
    }

    

    public function savehargabeli()
    {

        $hasil = $this->Model_buattemplate->savehargabeli();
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
        $data["rec"] = $this->db->query("select * from m_buattemplate where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/setsuplier', $data);
    }

    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_buattemplate->saveM7($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_buattemplate->saveAkses();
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
        $hasil = $this->Model_buattemplate->hpsM7($tabelmaster, $syarathapus, $id);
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
        $hasil= $this->Model_buattemplate->hapusdetail($tabeldetail,$tabelmaster, $syarathapus, $id, $temp_id,$controller);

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
                    $buattemplate = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($buattemplate);
                    if ($banyak == 7) {

                        $type = str_replace("\"", "", $buattemplate[2]);
                        $merk = str_replace("\"", "", $buattemplate[3]);
                        $satuan = str_replace("\"", "", $buattemplate[4]);
                        $kategori = str_replace("\"", "", $buattemplate[5]);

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
                    $buattemplate = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($buattemplate);
                    if ($banyak == 7) {
                        // 0           1,       2        3        4       5          6
                        //"PART_NO","NM_BRG","TY_BRG","MR_BRG","SATUAN","KT_BRG","JML_STOK"
                        $kode = str_replace("\"", "", $buattemplate[0]);
                        $nama = str_replace("\"", "", $buattemplate[1]);
                        $new["kode"] = $kode;
                        $new["nama"] = $nama;
                        $new["useri"] = $this->session->userdata("username");
                        $new["created"] = date("Y-m-d H:i:s");
                        $new["ytupload"] = "Y";
                        $new["isdeleted"] = 0;

                        $type = str_replace("\"", "", $buattemplate[2]);
                        $merk = str_replace("\"", "", $buattemplate[3]);
                        $satuan = str_replace("\"", "", $buattemplate[4]);
                        $kategori = str_replace("\"", "", $buattemplate[5]);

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
                                $this->db->insert("m_buattemplate", $new);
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
