<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Formaktiga extends CI_Controller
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
    public $order;
    public $tabel;
    public $folderview;
    public $things;
    public $scope;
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
        $this->scope  = "hq";
        $this->lastversion = getLastVersion(); 
        $this->isglobal = "T";
        ($this->isglobal == "Y") ? $this->load->model('global/Model_formaktiga') : $this->load->model($this->scope . '/Model_formaktiga');
        $this->folderview = ($this->isglobal == "Y") ? "global/formaktiga" : $this->scope . "/formaktiga";
        $this->things = "Formaktiga";
        $this->master = array(
            "company_id" => COMPANY_ID,
            "temp_id_tabel" => 8094,
            "iduser" => $this->session->userdata("iduser"),
            "scope" =>  $this->scope,
            "leveluser" => $this->session->userdata("level"),
            "idmenu" => $idmenu,
            "menuparent"=>$p["menuparent"],
            "menu"=>$p["menu"],
            "yAdd" => isset($akses["add"]) ? $akses["add"] : "T",
            "yEdit" => isset($akses["edit"]) ? $akses["edit"] : "T",
            "yDelete" => isset($akses["delete"]) ? $akses["delete"] : "T",
            "yPrint" => isset($akses["print"]) ? $akses["print"] : "T",
            "id_form" => "formM7", // form input edit
            "id_formwizard" => "formMWizard", // form input edit
            // "tabel" => "m_formaktiga",
            "id_name" => "idM7", // id data per row
            "kolom" => 2, // jml kolom saat di form inputan
            "judul" => "Master " . $this->things, // Judul Tabel
            "controller" => $controller, // Nama Kontroller
            "btnSubmitID" => "btM7", // id Button submit di Form Input Edit
            "addbtn" => "addM7", // id Button Add
            "edtbtn" => "edtM7",
            "hpsbtn" => "hpsM7",
            "con_saveWizard" => "saveM7Wizard",
            "tbl" => "tabelM7", // id data tabel
            "control2" => "ieM7", //nama fungsi di Kontroller untuk Input Edit
            "con_save" => "saveM7",
            "con_hapus" => "hpsM7",
            "con_detail" => "detailM7",
            "edtbtntransaksi" => "edtM7Transaksi",
            "body" => "bodyM7", // div untuk mengisi data di modal
            "modal" => "modalM7", // nama modal
            "bread" => array( // bread
                array('caption' => 'Home',
                    'sparepart' => 'Dashboard',
                    'href' => 'Y'),
                array('caption' => 'Master',
                    'sparepart' => "Master",
                    'href' => 'Y'),
                array('caption' => $this->things,
                    'sparepart' => '',
                    'href' => 'T'),
            ),
            "forload" => "masterM7", // untuk load //refresh data
            "panelBody" => "datatabelM7", // namapanel
            "idTabel" => "data-table", // id tabel,
            "tampil_detail" => array("col_md" => array("", "", "", ""), // panjang kolom =>total 12
                "gaya" => array("", "", "", ""),
                "query" => array(
                    "",
                    "",
                    "",
                    ""),
                "kolom" => array(
                    array(""),
                    array(""),
                    array(""),
                    array("")),
                "data" => array(
                    array(""),
                    array(""),
                    array(""),
                    array(""),
                ),
            ),
            "base_url" => base_url(),
            "syarathapus" => array( //bisa beberapa tabel.
                array("tabel"=>"m_barang","relasikolom"=>"idtype",
                       "pesan_gagal"=>"Gagal, Sudah Digunakan di Master Barang" ),
            ),
        );
        //variable for model


        $temp_id_tabel = $this->master["temp_id_tabel"];
        $ie_item = getIEItem($temp_id_tabel,1,3);
        //  print_r($showt);
        $this->ie_items = $ie_item;
      
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $this->tabel   = $dttabel["namatabel"]; // $this->tabel;
      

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
                                    "assets/plugins/select2/dist/css/select2.min.css",
                                    "assets/plugins/jquery-smart-wizard/src/css/smart_wizard.css"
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
                                        "assets/js/bootstrap-filestyle.min.js",
                                        "assets/loading/loadingoverlay.min.js",
                                        "assets/plugins/jquery-smart-wizard/src/js/jquery.smartWizard.js",
                                        "assets/plugins/highlight/highlight.common.js",
                                        "assets/js/demo/render.highlight.js",
                                        "assets/plugins/select2/dist/js/select2.min.js",
                                        "assets/js/app/tabel/tabel".$this->master["controller"].".js?version=".$this->lastversion,
                                        "assets/js/number-divider.js",
                                        "assets/js/app/sevensmarts.js?version=".$this->lastversion,
                                        "assets/js/app/firebase.js?version=".$this->lastversion,
                                   );
         $data["customscript"] = "
                                  Tabel.init('".base_url()."');
                                  Sevensmarts.init('".base_url()."');
                                  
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

    public function saveM7Wizard()
    {
        // $master = $this->master;
        // $items = $this->ie_items;

        $master =  $this->master;
        

        $temp_id_tabel = $master["temp_id_tabel"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $master["tabel"] = $dttabel["namatabel"];
        // echo "ini tabel ".$dttabel["namatabel"];
    
      

        $master["act"] = "edit";

        $temp_id_tabel = $this->master["temp_id_tabel"];
        $mode          = $this->uri->segment(4);
                                            //disetting all
        $ie_item = getIEItem($temp_id_tabel,"all",3); 


        $hasil = $this->Model_formaktiga->saveM7Wizard($master, $ie_item,$mode);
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

  
    public function ProsesKirimEmail(){
      
        ini_set('output_buffering', "ON");
		ob_implicit_flush(true);
      
        $temp_id = $this->uri->segment(4);


        $master =  $this->master;

        $temp_id_tabel = $master["temp_id_tabel"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $master["tabel"] = $dttabel["namatabel"];
        $master["tabeldet"] = $dttabel["namatabel"];
        $tabel = $dttabel["namatabel"];

        $databukti     = $this->db->query("select * from $tabel where temp_id=$temp_id")->row_array();
       
        $idperusahaan = $databukti["idperusahaan"];

        $namaperusahaan = getNamaPerusahaan($idperusahaan);
        $emailpengirim = "hipentadiskopnakerbyl@gmail.com";
        
        
        //simpan lampiran 
        
        $emailpetugass = $this->db->query("select * from setting where isdeleted=0");
        $jmlemail = $emailpetugass->num_rows();
        $emailke = 0;

         foreach($emailpetugass->result_array() as $dtdet){
         
            $emailke++;
            $sendEmailPengirim = $emailpengirim;
            $namapetugas = $dtdet["nama"];
            $jabatan = $dtdet["jabatan"];

            $email = $dtdet["email"];
            $judul = "Form AK III - ". $namaperusahaan ." - Lowongan ".$databukti["namajabatan"];
            $deskripsi = "<p>Dear $namapetugas - $jabatan ,</p>
                            <p>Berikut Pemberitahuan Kartu Permintaan Tenaga Kerja (AK/III) dari $namaperusahaan.</p>
                            Detail Rincian Terlampir.</p>
                            <p>Terima Kasih</p>
                            <p>(Generate Sending from Aplikasi HIPENTA)</p>
                            <p>#doNotReply</p>";
            $file = "form_ak3_".$temp_id;
            $path_to_pdf = "lampiranpdf/$file.pdf";
           
            $linkpdf =  $path_to_pdf;

            

            $sedangkirim = array("sdgkirim_namaperusahaan"=>$namapetugas,"sdgkirim_email"=>$email);

            $this->session->set_userdata($sedangkirim);

          

            if($email!=""){
                $data = [
                        "emailpengirim"    => "$sendEmailPengirim",
                        "passwordpengirim" => "Kenzy2907",
                        "emailtujuan"      => "$email",
                        "namaperusahaan"   => "$namaperusahaan",
                        "judul"            =>  $judul,
                        "namapegirim"      => "Dinas Koperasi dan Tenaga Kerja Boyolali",
                        "isicontent"       => $deskripsi,
                      
                        "alamat"           => "Kompleks Perkantoran Terpadu, Jl. Nusantara, Tegalarum, Kemiri, Mojosongo, Boyolali Regency, Central Java 57482",
                       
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

                    $kirim = kirimEmailKonfirmasi($data);
                    if($kirim){
                                      
                        sleep(1);
                        $hasil = [];

                        $hasil         = array("jmltotalperusahaan"      => $jmlemail ,
                                               "jmlemailyangdikirim"     => $jmlemail,
                                               "sdhdikirim"              => $emailke,
                                               "sdgkirim_namaperusahaan" => $namapetugas,
                                               "sdgkirim_email"          => $email);

                        echo json_encode($hasil)."|";
           

                        ob_flush();
			            flush();

                       
                        
                    }
                }

            }

            sleep(1);
    }

    public function explore()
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

        $master =  $this->master;

        $temp_id_tabel = $master["temp_id_tabel"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $master["tabel"] = $dttabel["namatabel"];
        $master["tabeldet"] = $dttabel["namatabel"];
        $tabel = $dttabel["namatabel"];

        
        $temp_id = $this->uri->segment(4);
       
       
       
        $master["temp_id"] = $temp_id;
        $data["temp_id"]   = $temp_id;
      

        $iduser = $this->session->userdata("iduser");
        $idaplikasi = getIdAplikasi();
       

        //masukkan ke tabel 
        //data perusahaan yang ada adalah : 
        /*
        Nama PErusahaan  nama)            ->  namapemberikerja Pemberi Kerja 
        Lapangan Usaha   lapanganusaha)   ->  lap_usaha
        Alamat
                         jalan_dukuh)         alamat 
                         rt_rw                rt 
                         rw                   rw
                         idkecamatan          idkecamatan 
                         idkelurahan          idkelurahan
                         kabupaten            kabupaten
                         provinsi             provinsi_pemberikerja
                         kodepos -> manual    kodepos

                         pembkab
                         dinas 
                         kode wilayah
                         provinsi
                         dinas 
        -> 
        Kode Pos 

        //ambil data perusahaan terakhir -> yang sudah submit -> jika belum ada maka kosongi 
        tabel dataperusahaan 

        form_ak3 

        */

         //get idperusahaan 
         $level = getLevel($this->session->userdata("idlevel"));
         if($level=="SUPER ADMIN"){
             
         }elseif($level=="ADMIN PERUSAHAAN"){

         }
         $cek1 = $this->db->query("select idperusahaan from m_user where id='$iduser' and isdeleted=0 and idaplikasi='$idaplikasi'")->row_array();
         // echo $this->db->last_query();
         $idperusahaan = $cek1["idperusahaan"];
 
         
       


        $ceklast = $this->db->query("select * from dataperusahaan where idperusahaan='$idperusahaan'  order by temp_id desc ")->row_array();
        echo $this->db->last_query();
        $new = [];

        $new["namapemberikerja"] = $ceklast["nama"];
        $new["lap_usaha"] = $ceklast["lapanganusaha"];
        $new["alamat"] = $ceklast["jalan_dukuh"];
        $new["rt"] = $ceklast["rt_rw"];
        $new["rw"] = $ceklast["rw"];
        $new["idkecamatan"] = $ceklast["idkecamatan"];
        $new["idkelurahan"] = $ceklast["idkelurahan"];
        $new["kabupaten"] = $ceklast["kabupaten"];
        $new["kodepos"] = $ceklast["kodepos"];
        $new["email"] = $ceklast["email"];
        $new["notelp"] = $ceklast["notelp"];
        $new["provinsi_pemberikerja"] = $ceklast["provinsi"];
        $new["temp_id"] = $temp_id;
        $new["created"] = date("Y-m-d H:i:s");
        $new["isdeleted"] = 0;
        $new["idperusahaan"] = $idperusahaan;
        $new["dinas"] = "DINAS KOPERASI DAN TENAGA KERJA";
        $new["pemerintah"] = "BOYOLALI";
        $new["prov_dinas"] = "JAWA TENGAH";

        //cek apakah sdh ada -> 
        $ada = $this->db->query("select * from $tabel where temp_id=$temp_id");
        if($ada->num_rows()==0){
            $this->db->insert("$tabel",$new);
        }

        //idperusahaan diubah ambil dari tabel 

        $cek2 = $this->db->query("select idperusahaan from $tabel where temp_id=$temp_id")->row_array();
        $idperusahaan = $cek2["idperusahaan"];

        $master["identitasdata"] = $idperusahaan; //$this->session->userdata("idperusahaan");
        $master["kolomidentitas"] = "idperusahaan"; //$this->session->userdata("idperusahaan");
        $data["idperusahaan"] = $idperusahaan; //$this->session->userdata("idperusahaan");


        $master["act"] = "edit";

        $data['master'] = $master;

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
                                    "assets/plugins/select2/dist/css/select2.min.css",
                                    "assets/css/daterangepicker/daterangepicker.css",
                                     "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.css",
                                    "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
                                    "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.css",
                                    "assets/css/sevensmarts.css?version=".$this->lastversion,
                                    "assets/plugins/bootstrap-combobox/css/bootstrap-combobox.css",
                                    "assets/plugins/jquery-smart-wizard/src/css/smart_wizard.css",
                                    "assets/plugins/parsley/src/parsley.css"
                                   );

         $data["jspagelevel"]  = array(
                                       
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
                                        "assets/plugins/jquery-datatables-checkboxes/js/dataTables.checkboxes.min.js",
                                        "assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js",
                                        "assets/plugins/highlight/highlight.common.js",
                                        "assets/js/demo/render.highlight.js",
                                        "assets/plugins/select2/dist/js/select2.min.js",
                                        "assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js",
                                        "assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js",
                                        "assets/js/app/tabel/tabel".$this->master["controller"].".js?version=".$this->lastversion,
                                        "assets/js/number-divider.js",
                                        "assets/plugins/parsley/dist/parsley.js",
                                        "assets/plugins/jquery-smart-wizard/src/js/jquery.smartWizard.js",
                                        "assets/js/app/sevensmarts.js?version=".$this->lastversion,
                                        "assets/js/app/firebase.js?version=".$this->lastversion,
                                        
                                   );
         $id_formwizard = $this->master["id_formwizard"];
         
       
         $data["customscript"] = "Tabel.init('".base_url()."');
                                  Sevensmarts.init('".base_url()."');

                                  $('#wizard').smartWizard({ 
                                    selected: 0, 
                                    theme: 'default',
                                    transitionEffect:'',
                                    transitionSpeed: 0,
                                    useURLhash: false,
                                    showStepURLhash: false,
                                    toolbarSettings: {
                                        toolbarPosition: 'bottom'
                                    }
                                });
                                  
                                $('#wizard').on('leaveStep', function(e, anchorObject, stepNumber, stepDirection) {
                                    var res = $('form[name=\"$id_formwizard\"]').parsley().validate('step-' + (stepNumber + 1));
                                    return res;
                                });
                                
                                $('#wizard').keypress(function( event ) {
                                    if (event.which == 13 ) {
                                        $('#wizard').smartWizard('next');
                                    }
                                });

                                  ";                   
        
        $otority = cekOtority($this->scope);
        $this->load->view("global/header_menu",$data);
        if($otority){
           

            $this->load->view($this->folderview."/contentprofil");

            // if(COMPANY_ID=="HIPENTA" && ($idlevel==$idlevelsession)){
            //     $idperusahaan = $this->session->userdata("idperusahaan");

            //     $nama = getNamaPerusahaan($idperusahaan);

            //     $this->load->view($this->folderview."/contentprofil");
            //  }else{
            //     $this->load->view($this->folderview."/content");
            //  }


            $this->load->view('global/modalscope');
            $this->load->view("global/modalwidth");
        }else{
            $this->load->view("global/forbidden");
        }  
        $this->load->view("global/footer");


    }

    public function ApproveDanKonfirmEmail()
    {
        $Sukses = "Y";
        $Pesan = "Berhasil";

        $temp_id = $this->input->post("temp_id");
        
        //update status C 
        $new = [];
        $new["modified"] = date("Y-m-d H:i:s");
        $new["usere"] = $this->session->userdata("username");
        $new["idusere"] = $this->session->userdata("iduser");
        $new["status"] = "C";

        $this->db->where("temp_id",$temp_id);
        $this->db->update("form_ak3",$new);

       //kirim email
       $master =  $this->master;

        $temp_id_tabel = $master["temp_id_tabel"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $master["tabel"] = $dttabel["namatabel"];
        $master["tabeldet"] = $dttabel["namatabel"];
        $tabel = $dttabel["namatabel"];

        $databukti     = $this->db->query("select * from $tabel where temp_id=$temp_id")->row_array();
       
        $idperusahaan = $databukti["idperusahaan"];

        $namaperusahaan = getNamaPerusahaan($idperusahaan);
        $emailpengirim = "hipentadiskopnakerbyl@gmail.com";
        
        
        //simpan lampiran 
        
            $sendEmailPengirim = $emailpengirim;
            $namacontactperson = $databukti["kontakperson"];
            // $namacontactperson = $dtdet["nama"];
            $jabatan = $databukti["jabatan_identitas"];

            $email = $databukti["email"];
            $judul = "Approval Form AK III - ". $namaperusahaan ." - Lowongan ".$databukti["namajabatan"];
            $deskripsi = "<p>Dear $namacontactperson - $jabatan ,</p>
                            <p>Berikut Pemberitahuan Kartu Permintaan Tenaga Kerja (AK/III) dari $namaperusahaan. Telah Di Approve</p>
                            Detail Rincian Terlampir.</p>
                            <p>Terima Kasih</p>
                            <p>(Generate Sending from Aplikasi HIPENTA)</p>
                            <p>#doNotReply</p>";
            $file = "form_ak3_".$temp_id;
            $path_to_pdf = "lampiranpdf/$file.pdf";
           
            $linkpdf =  $path_to_pdf;

            

           
          

            if($email!=""){
                $data = [
                        "emailpengirim"    => "$sendEmailPengirim",
                        "passwordpengirim" => "Kenzy2907",
                        "emailtujuan"      => "$email",
                        "namaperusahaan"   => "$namaperusahaan",
                        "judul"            =>  $judul,
                        "namapegirim"      => "Dinas Koperasi dan Tenaga Kerja Boyolali",
                        "isicontent"       => $deskripsi,
                        "alamat"           => "Kompleks Perkantoran Terpadu, Jl. Nusantara, Tegalarum, Kemiri, Mojosongo, Boyolali Regency, Central Java 57482",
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

                    $kirim = kirimEmailKonfirmasi($data);
                    if($kirim){
                                      
                       
                        
                    }
                }

        
       //selesai kirim email

        $hasil    = array('Sukses'=> "$Sukses",'Pesan'=> "$Pesan");
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
        
    }
    
    public function ajax_list()
    {
        $temp_id_tabel = $this->master["temp_id_tabel"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $tabel         = $dttabel["namatabel"]." a"; // $this->tabel;
     
        $showtampilkolom = showTampilKolom($temp_id_tabel,"tabel");
        $ajax_column     = $showtampilkolom["ajax_column"];
       
        $this->Model_formaktiga->set_variable($showtampilkolom,$tabel);
        $list            = $this->Model_formaktiga->get_datatables();
       
        $data   = array();
        $no     = $_POST['start'];
        $master = $this->master;
        $edtbtn =  $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";
        $edtbtntransaksi = $master['edtbtntransaksi'];

        foreach ($list as $dt) {
            $id = $dt->id;
            $no++;
            $row = array();
            $temp_id = $dt->temp_id;

            $status = $dt->status;

            if($status=="I"){
               $btnstatus = "<button class='btn btn-danger btn-xs'>PENGAJUAN</button>";
            }elseif($status=="C"){
               $btnstatus = "<button class='btn btn-success btn-xs'>APPROVE</button>";
            }

            $row[] = $no;
            $row[] = "<div class='btn-group' >
                       $btnstatus
                       <button $edtdis  data-temp_id='$temp_id' data-id='$id' data-toggle='tooltip' title='Edit'
                            class='btn btn-primary btn-xs $edtbtntransaksi'>
                            <i class='fa fa-edit fa-md'></i>
                        </button>
       
                        <button data-temp_id='$temp_id' data-toggle='tooltip' title='Print'
                            class='btn btn-success btn-xs cetakpreview'>
                            <i class='fa fa-print fa-md'></i>
                        </button>
                    </div>";

            foreach($ajax_column as $a){
                $row[] = $dt->$a;   
            }

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_formaktiga->count_all(),
            "recordsFiltered" => $this->Model_formaktiga->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    public function downloadTemplate(){
       
        $this->load->helper('download');
        $data = file_get_contents('./excel/templateperusahaan.xlsx');
        force_download("templateperusahaan.xlsx",$data);
    }

    function cetakpreview(){
        $temp_id = $this->uri->segment(4);
        $master =  $this->master;

        $temp_id_tabel = $master["temp_id_tabel"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $tabel = $dttabel["namatabel"];


        $data["tabelmaster"]        = "t_buatform";
        $data["tabelrow"]           = "t_buatformdet";
        $data["tabelrowdetail"]     = "t_buatformdetrow";
        $data["tabelmasterinput"]   = "";
        $data["tabeldetailinput"]   = $tabel;
        $data["temp_id_tabel"]      = $master["temp_id_tabel"];
        
        $data["status"]             = "C";
        $data["identitas"]          = valTabel($tabel,"idperusahaan","temp_id",$temp_id);
        $data["temp_id"]            = $temp_id;
        $data["temp_id_tabel"]      = $master["temp_id_tabel"];//temp_id;
        //dataperusahaan 

        $data["mode"] = "preview";
        
        return $this->load->view($this->folderview . '/cetakpreview',$data);
    }

    function savepdf(){
        $temp_id = $this->uri->segment(4);
      
        $master =  $this->master;

        $temp_id_tabel = $master["temp_id_tabel"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $tabel = $dttabel["namatabel"];


        $data["tabelmaster"]        = "t_buatform";
        $data["tabelrow"]           = "t_buatformdet";
        $data["tabelrowdetail"]     = "t_buatformdetrow";
        $data["tabelmasterinput"]   = "";
        $data["tabeldetailinput"]   = $tabel;
        $data["temp_id_tabel"]      = $master["temp_id_tabel"];
        
        $data["status"]             = "C";
        $data["identitas"]          = valTabel($tabel,"idperusahaan","temp_id",$temp_id);
        $data["temp_id"]            = $temp_id;
        $data["temp_id_tabel"]      = $master["temp_id_tabel"];//temp_id;
        //dataperusahaan 

        $data["mode"] = "simpanfile";
        
        return $this->load->view($this->folderview . '/cetakpreview',$data);
    }


    public function cekstatus()
    {
        $temp_id = $this->uri->segment(4);// $this->input->post("temp_id");
        $master =  $this->master;

        $temp_id_tabel = $master["temp_id_tabel"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $master["tabel"] = $dttabel["namatabel"];
        $tabel = $dttabel["namatabel"];


        $cek = $this->db->query("select status from $tabel where temp_id=$temp_id")->row_array();
        $hasil = array("status"=>$cek["status"]);
       
       
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function downloadUser(){
       
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Nama Perusahaan');
        $sheet->setCellValue('C1', 'User');
        $sheet->setCellValue('D1', 'Password');

        $dp = $this->db->query("select nama,user,password from formaktiga where isdeleted=0")->result();
        $no = 1;
        $x = 2;
            
        foreach($dp as $d){
                $sheet->setCellValue('A'.$x, $no++);
				$sheet->setCellValue('B'.$x, $d->nama);
				$sheet->setCellValue('C'.$x, $d->user);
				$sheet->setCellValue('D'.$x, $d->password);
				$x++;
        }

        $writer = new Xlsx($spreadsheet);
		$filename = 'Data User Password Perusahaan';
			
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'. $filename .'.xlsx"'); 
		header('Cache-Control: max-age=0');
	
		$writer->save('php://output');
            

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
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
            $reader->setLoadAllSheets();
            $spreadsheet = $reader->load($filetujuan);
          
            $sheet     = $spreadsheet->getSheet(0)->toArray();
            // print_r($sheet);
           
            for($i = 2; $i < count($sheet);$i++)
            {
                //nama perusahaan 
                
                $nama     = $sheet[$i][1];
                $kategori = $sheet[$i][2];
                $wni_laki    = $sheet[$i][3];
                $wni_perempuan    = $sheet[$i][4];

                $tabel = $this->tabel;

                $namareplace = str_replace("'","\'",$nama);
                $cek = $this->db->query("select nama from $tabel where nama='$namareplace' ")->num_rows();

                $wni_laki = str_replace(",","",$wni_laki);
                $wni_perempuan = str_replace(",","",$wni_perempuan);

                
                $baris = $i + 1;
                if($cek>0){
                    // $Sukses = "T";
                    $Pesan .= "Perusahaan $namareplace sdh ada [baris $baris]
                               ";
                            // break;
                }elseif(!intval($wni_laki) && $wni_laki!="0"){
                    $Sukses = "T";
                    $Pesan .= "Perusahaan $namareplace, penulisan Jumlah Laki2 $wni_laki Salah [baris $baris]
                    ";
                break;
                }elseif(!intval($wni_perempuan) && $wni_perempuan!="0"){
                    $Sukses = "T";
                    $Pesan .= "Perusahaan $namareplace, penulisan Jumlah Perempuan Salah $wni_perempuan [baris $baris]
                    ";
                break;
                }
                else{
                    $data['isdeleted']             = 0;
                    $data['useri']                 = $this->session->userdata("username");
                    $data['iduseri']               = $this->session->userdata("iduser");
                    $data['created']               = date('Y-m-d H:i:s'); 
                    $data["nama"]                  = $nama;
                    $data["wni_laki"]              = $wni_laki;
                    $data["wni_perempuan"]         = $wni_perempuan;

                   
                    $wni_jml                       =  intval($wni_laki) + intval($wni_perempuan);

                    $data["wni_jml"]               = $wni_jml;
                    $data["idkategoriperusahaan"]  = getIdKategoriPerusahaan(trim($kategori));

                    $this->db->insert("$tabel",$data);

                    $idperusahaan = $this->db->insert_id();
                    $level = "ADMIN PERUSAHAAN";
                    $idleveluser = getIdLevel($level);

                    // $cek = $this->db->query("select * from m_user where idperusahaan='$idperusahaan'")->num_rows();
    
                    $username = "USER $idperusahaan";
                    $user["user"] = $username;
                    $password = rand(1000,9999);
    
                    $user["idlevel"]   = $idleveluser;
                    $user["photo"]     = "img/profil/nouser.png";
                    $user["namafile"]  = "nouser.png";
                    $user["isdeleted"] = 0;
                    $user["created"]   = date("Y-m-d H:i:s");
                    $user["namalengkap"]   = $namareplace;
                    $user["email"]   = "";
                    $user["idperusahaan"]   =  $idperusahaan;   
                    $options = ['cost' => 10, ];
                    $user["password"]   = password_hash($password, PASSWORD_DEFAULT, $options);
    
                    $this->db->set('id', 'UUID()', FALSE);
                    $this->db->insert("m_user",$user);
     
                    $update["user"] = $username;
                    $update["password"] = $password;
                    $this->db->where("id",$idperusahaan);
                    $this->db->update("$tabel",$update);
                }
 
            }
               
            $this->db->trans_commit();

            $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
            $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($hasil));
        }
    }

    public function ieM7()
    {
        $action = $this->input->post('action');
        $data['act'] = $action;
        $master = $this->master;
        $temp_id_tabel = $master["temp_id_tabel"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $tabel         = $dttabel["namatabel"];

        $master["tabel"] = $tabel;
        $data['master'] = $master;
        $data['items'] = $this->ie_items;
        return $this->load->view($this->scope."/".$this->folderview . '/ieM7', $data);

    }

    public function aksesmenu()
    {
        return $this->load->view($this->scope."/".$this->folderview . '/aksesmenu');
    }
    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_formaktiga->saveM7($master, $items);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_formaktiga->saveAkses();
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
        $hasil = $this->Model_formaktiga->hpsM7($tabelmaster, $syarathapus, $id);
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
