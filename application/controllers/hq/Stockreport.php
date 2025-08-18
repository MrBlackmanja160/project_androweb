<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Stockreport extends CI_Controller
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
       $this->load->model($this->scope.'/Model_stockreport');
        // $this->load->model('global/Model_stockreport');
      //  $this->folderview = "stockreport";
        $this->folderview = ($this->isglobal=="Y") ? "global/stockreport" : $this->scope."/stockreport";
        $this->things = "Stockreport";
        $this->master = array(
            "company_id" => COMPANY_ID,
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
            "tabel" => "m_barang",
            "id_name" => "idM7", // id data per row
            "kolom" => 2, // jml kolom saat di form inputan
            "judul" => "Master " . $this->things, // Judul Tabel
            "controller" => $controller, // Nama Kontroller
            "btnSubmitID" => "btM7", // id Button submit di Form Input Edit
            "addbtn" => "addM7", // id Button Add
            "edtbtn" => "edtM7",
            "hpsbtn" => "hpsM7",
            "tbl" => "tabelM7", // id data tabel
            "control2" => "ieM7", //nama fungsi di Kontroller untuk Input Edit
            "con_save" => "saveM7",
            "con_hapus" => "hpsM7",
            "con_detail" => "detailM7",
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
            //"tampilkolom" => array("#","Kode","Nama","Kategori","Type","Merk","Satuan","Kelompok","Awal","Masuk","Keluar","Akhir","Nilai Akhir"),
            "tampilkolom" => array("#","Kode","Nama","Type","Satuan","Awal","Masuk","Keluar","Akhir","Harga Rata2","Nilai Akhir"),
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

            ),
        );
        //variable for model
        $this->tabel = "m_barang a";
        $this->column_order = array( null, null,"a.kode","a.nama","f.type","c.merk","g.satuan","h.kategori","d.kelompokbarang","");
        $this->column_search = array("a.kode","a.nama");
        $this->order = array("a.idkategori" => "asc","a.idtype"=>"asc","a.idmerk"=>"asc","a.idsatuan"=>"asc");

//untuk select kolom nm = harus sama dengan nama kolom di base_tabel
//"tampilkolom" => array("#","Action" ,"Kode","Nama","Merk","Kelompok","Jenis","PPN"),
        $this->ie_items = array(
            array("nm" => "kode", "label" => "Kode", "maxlength" => 50,
                "jns"  => "text", "readonly" => true,
                "unik" => "Y", "required" => "Y"),
                array("nm" => "nama",
                 "label" => "Nama", 
                 "maxlength" => 50,
                "jns"  => "text",
                 "readonly" => false,
                "unik" => "Y",
                 "required" => "Y"),  

                array("nm" => "idkelompok", "label" => "Kelompok", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,kelompokstockreport from m_kelompokstockreport where isdeleted=0",
                "base_kolom" => "kelompokstockreport","base_tabel"=>"m_merkstockreport",
                "unik" => "T", "required" => "Y"),   

                array("nm" => "idtype", "label" => "Type", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki 
                                 from 
                                 m_typestockreport a 
                                 left join m_kategoristockreport b 
                                 on a.idkategori=b.id 
                                 where a.isdeleted=0",
                "base_kolom" => "iki","base_tabel"=>"",
                "unik" => "T", "required" => "Y"), 
                
                
                array("nm" => "idmerk", "label" => "Merk", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,merk from m_merkstockreport where isdeleted=0",
                "base_kolom" => "merk","base_tabel"=>"m_merkstockreport",
                "unik" => "T", "required" => "Y"),    

                array("nm" => "idsatuan", "label" => "Satuan", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,satuan from m_satuanstockreport where isdeleted=0",
                "base_kolom" => "satuan","base_tabel"=>"m_merkstockreport",
                "unik" => "T", "required" => "Y"), 
            
        );

    }

    public function rekalkulasi(){
        $idsales_asdivisi = $this->input->post("idsales_asdivisi");
        $bulan = $this->input->post("bulan");

        if($bulan==""){
            $bl = date("m");
            $th = date("Y");
        }else{
            $conv = explode("-",$bulan);
            $th   = $conv[0];
            $bl   = $conv[1];
        }

        gasRekalkulasiMTR($bl,$th,$idsales_asdivisi);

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

         $judul = "Laporan Stok Tanggal ".date("d m Y");
         $data["customscript"] = "Tabel.init('".base_url()."');
                                  Sevensmarts.init('".base_url()."');
                                  Highlight.init();
                                  document.title = '$judul'; ";
        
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
   
    public function ajax_list()
    {
        $tabel = $this->tabel;
        $column_order = $this->column_order;
        $column_search = $this->column_search;
        $order = $this->order;
        $bulan = $this->uri->segment(4);
        $idsales_asdivisi = $this->input->post("idsales_asdivisi");
        // echo "ini salesdivisi $idsales_asdivisi";
        $this->Model_stockreport->set_variable($tabel, $column_order, $column_search, $order,$idsales_asdivisi);
        $list = $this->Model_stockreport->get_datatables();
        $data = array();
        $no = $_POST['start'];
        $master = $this->master;
        $edtbtn =  $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";

        if($bulan==""){
            $bl = date("m");
            $th = date("Y");
        }else{
            $conv = explode("-",$bulan);
            $th   = $conv[0];
            $bl   = $conv[1];
        }
        // $iddivisi = $this->session->userdata("iddivisi");

        $tot_s_awal = 0;
        $tot_debet = 0;
        $tot_kredit = 0;
        $tot_s_akhir = 0;
        $tot_grandtotal = 0;
        foreach ($list as $dt) {
            $id = $dt->id;
            $no++;
            $row = array();
            $row[] = $no;
           
            $row[] = $dt->kode;
            $row[] = $dt->nama;
           // $row[] = $dt->kategori;
            $row[] = "";
         //   $row[] = $dt->merk;
            $row[] = "";
        //    $row[] = $dt->kelompokbarang;
            $dtakum = getAkumbarang($dt->id,$idsales_asdivisi,$bl,$th);
            $row[]  = "<b>".convMoneyCustom($dtakum["s_awal"],0)."</b>";
            $row[]  = "<b>".convMoneyCustom($dtakum["debet"],0)."</b>";
            $row[]  = "<b>".convMoneyCustom($dtakum["kredit"],0)."</b>";
            $row[]  = "<b>".convMoneyCustom($dtakum["s_akhir"],0)."</b>";
            $row[]  = "<b>".convMoneyCustom($dtakum["hargaperpcs"],0)."</b>";
            $row[]  = "<b>".convMoneyCustom($dtakum["grandtotal"],2)."</b>";

            $tot_s_awal += $dtakum["s_awal"];
            $tot_debet += $dtakum["debet"];
            $tot_kredit += $dtakum["kredit"];
            $tot_s_akhir += $dtakum["s_akhir"];
            $tot_grandtotal += $dtakum["grandtotal"];

            $data[] = $row;
        }

        $row = [];
        $row[] = "";
        $row[] = "";
        $row[] = "<b>GRAND TOTAL</b>";
        $row[] = "";
        $row[] = "";
        $row[] = "";
        $row[] = "";
        $row[] = "";
        $row[] = "";
        $row[] = "";
        // $row[] = "<b>".convMoneyCustom($tot_s_awal,0)."</b>";
        // $row[] = "<b>".convMoneyCustom($tot_debet,0)."</b>";
        // $row[] = "<b>".convMoneyCustom($tot_kredit,0)."</b>";
        // $row[] = "<b>".convMoneyCustom($tot_s_akhir,0)."</b>";
        $row[] = "<b>".convMoneyCustom($tot_grandtotal,2)."</b>";

        $data[] = $row;


        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_stockreport->count_all(),
            "recordsFiltered" => $this->Model_stockreport->count_filtered(),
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
            $dt = $this->db->query("select * from m_stockreport where id='$id'")->row_array();
            $idkelompok = $dt["idkelompok"];
            $query = "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki 
                        from 
                        m_typestockreport a 
                        left join m_kategoristockreport b 
                        on a.idkategori=b.id 
                        left join m_kelompokstockreport c 
                        on b.idkelompokstockreport=c.id
                        where a.isdeleted=0 and c.id='$idkelompok'";
        }else{

            $query = "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki 
                        from 
                        m_typestockreport a 
                        left join m_kategoristockreport b 
                        on a.idkategori=b.id 
                        left join m_kelompokstockreport c 
                        on b.idkelompokstockreport=c.id
                        where a.isdeleted=0 and a.id='kosong'";

        }

        $ie_items = $this->ie_items;
        $ie_items[3]["customquery"] = $query;
        $data['items'] = $ie_items;
        return $this->load->view($this->folderview . '/ieM7', $data);
    }

    public function savehargajual(){
       
        $hasil = $this->Model_stockreport->savehargajual();
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    public function savesatuanjual(){
       
        $hasil = $this->Model_stockreport->savesatuanjual();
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
        $data["idstockreport"] = $this->input->post("id");
        $data["rec"] = $this->db->query("select * from m_stockreport where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/sethargajual',$data);
    }

    public function setsatuanjual()
    {
        $id = $this->input->post("id");
        $data["idstockreport"] = $this->input->post("id");
        $datastockreport = $this->db->query("select a.*,b.satuan from m_stockreport a left join m_satuanstockreport b 
                                        on a.idsatuan=b.id where a.id='$id'")->row_array();
        $data["idsatuan"] = $datastockreport["idsatuan"];
        $data["satuan"] = $datastockreport["satuan"];
        $data["rec"] = $datastockreport;
        return $this->load->view($this->folderview . '/setsatuanjual',$data);
    }


    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_stockreport->saveM7($master, $items);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_stockreport->saveAkses();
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
        $hasil = $this->Model_stockreport->hpsM7($tabelmaster, $syarathapus, $id);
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
                    $stockreport = str_getcsv($line, ",", "\"");// explode(",",$line);
                    $banyak = count($stockreport);
                    if($banyak==7){
                    
                    $type = str_replace("\"","",$stockreport[2]);
                    $merk = str_replace("\"","",$stockreport[3]);
                    $satuan = str_replace("\"","",$stockreport[4]);
                    $kategori = str_replace("\"","",$stockreport[5]);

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
                    $stockreport = str_getcsv($line, ",", "\"");// explode(",",$line);
                    $banyak = count($stockreport);
                    if($banyak==7){
                        // 0           1,       2        3        4       5          6
                   //"PART_NO","NM_BRG","TY_BRG","MR_BRG","SATUAN","KT_BRG","JML_STOK"
                    $kode             = str_replace("\"","",$stockreport[0]) ;
                    $nama             = str_replace("\"","",$stockreport[1]);
                    $new["kode"]      = $kode;
                    $new["nama"]      = $nama;
                    $new["useri"]     = $this->session->userdata("username");
                    $new["created"]   = date("Y-m-d H:i:s");
                    $new["ytupload"]  = "Y";
                    $new["isdeleted"] = 0;
                   
                    $type     = str_replace("\"","",$stockreport[2]);
                    $merk     = str_replace("\"","",$stockreport[3]);
                    $satuan   = str_replace("\"","",$stockreport[4]);
                    $kategori = str_replace("\"","",$stockreport[5]);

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
                            $this->db->insert("m_stockreport",$new);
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
        $hasil = $this->Model_stockreport->getType($idkelompok);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function printData()
    {
        //jika digunakan terus menerus lebih baik load ini ditaruh di auto load
        $this->load->library("Excel/PHPExcel");
        //membuat objek PHPExcel
        //  $objPHPExcel = new PHPExcel();
        $fileType = 'Excel2007';
        $fileName = 'excel/Stockreportcitrautama.xlsx';

        // Read the file
        $objReader = PHPExcel_IOFactory::createReader($fileType);
        $objPHPExcel = $objReader->load($fileName);

        $jamcetak = date('d-m-Y H:i:s');
        $user = $this->session->userdata("username");
        $ketcetak = $jamcetak . ' - ' . $user;

        $iddivisi = $this->session->userdata("iddivisi");
        
        $bulan = $this->uri->segment(4);
        if($bulan==""){
            $bl = date("m");
            $th = date("Y");
        }else{
            $conv = explode("-",$bulan);
            $th   = $conv[0];
            $bl   = $conv[1];
        }

        $periode = blnIndo(intval($bl),"1")." ".$th;//tglXIndonesia(date("Y-m-d"));
       

        $query = "SELECT a.*, b.jenisbarang, c.merk, d.kelompokbarang, ifnull(e.namanya, '') as suplierX, 
                 ifnull(i.s_akhir, 0) as saldoakhir, ifnull(e.harga, '') as hargabeliX, f.type, g.satuan, 
                 h.kategori FROM m_barang a 
                 LEFT JOIN m_jenisbarang b ON a.idjenis=b.id 
                 LEFT JOIN m_merkbarang c ON a.idmerk=c.id 
                 LEFT JOIN m_kelompokbarang d ON a.idkelompok=d.id 
                 LEFT JOIN m_typebarang f ON a.idtype=f.id 
                 LEFT JOIN m_satuanbarang g ON a.idsatuan=g.id 
                 LEFT JOIN m_kategoribarang h ON a.idkategori=h.id 
                 LEFT JOIN (select a.*,concat(b.kode,' - ',b.nama) as namanya from hargabelibarang a 
                           left join m_suplier b on a.idsuplier=b.id where a.ypakai='Y' ) e ON e.idbarang=a.id 
                 LEFT JOIN (select a.* from stok_bulanan a where a.iddivisi='$iddivisi' and a.tahun='$th' and a.bulan='$bl' ) i ON i.idbarang=a.id 
                 WHERE a.isdeleted = 0 ORDER BY d.kelompokbarang asc,h.kategori asc,a.nama asc";
                 //$this->db->order_by("d.id asc,h.id asc,f.id asc,c.id asc");   
        
        $dtcell = array();
        $tm = templateExcel();
        $topborderdoble = $tm["topborderdoble"];
        $bottomborderthin = $tm["bottomborderthin"];
        $center = $tm["center"];
        $das = $this->db->query($query);
        $no = 0;
        $start = 7;
        $startcell = $start;
        $grandtotal = 0;
        foreach ($das->result() as $dt) {
            ++$no;
            ++$start;
            $border = $start-1;
            $row = [];
         

            $dtakum = getAkumbarang($dt->id,$this->session->userdata("iddivisi"),$bl,$th);
            $id = $dt->id;
            $hrgbarang = getHargaBarang($id);
            $row[] = $no;
            $row[] = $dt->kode;
            $row[] = $dt->nama;
            $row[] = $dt->type;
            $row[] = $dt->satuan;
          
            
            $row[]  = $dtakum["s_awal"];
            $row[]  = $dtakum["debet"];
            $row[]  = $dtakum["kredit"];
            $row[]  = $dtakum["s_akhir"];
            $row[]  = $dtakum["hargaperpcs"];
            $row[]  = $dtakum["grandtotal"];
            $row[]  = $hrgbarang["harga1"];
            $row[]  = $hrgbarang["harga2"];
            $row[]  = $hrgbarang["harga3"];

            $grandtotal += $dtakum["grandtotal"];
            $objPHPExcel->getActiveSheet()->getStyle("A".$border.":N".$border)->applyFromArray($bottomborderthin);
            array_push($dtcell, $row);

        }

        $namainstansi = strtoupper(getIdentity("juduldepan"));

        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', $namainstansi);
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A3', "Periode ".$periode);
  
        $as = $objPHPExcel->getActiveSheet();
        $cellstart = "A".$startcell;
        $as->fromArray(
            $dtcell, // The data to set
            null, // Array values with this value will not be set
            $cellstart // Top left coordinate of the worksheet range where
            //    we want to set these values (default is A1)
        );

        
        
        $nolast = $no + $startcell + 1;

        //style for total
        $objPHPExcel->getActiveSheet()->getStyle("A".$nolast.":K".$nolast)->applyFromArray($topborderdoble);
        $objPHPExcel->getActiveSheet()->mergeCells("A".$nolast.":J".$nolast);
      
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue("K".$nolast, $grandtotal);
         $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue("A".$nolast, "T O T A L");
         $objPHPExcel->getActiveSheet()->getStyle("A".$nolast)->applyFromArray($center);

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $date = date("YmdHi");

        //sesuaikan headernya
        header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
        header("Cache-Control: no-store, no-cache, must-revalidate");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        //ubah nama file saat diunduh
        $tude = date('d-M-Y');
        header("Content-Disposition: attachment;filename=Stockreport$date.xlsx");
        //unduh file
        $objWriter->save("php://output");
        //SaveViaTempFile($objWriter);
    }
}
