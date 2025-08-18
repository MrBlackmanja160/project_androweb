<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Menuwebsite extends CI_Controller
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
        $this->load->model($this->scope.'/Model_menuwebsite');
        $this->folderview = "menuwebsite";
        $this->things = "Menuwebsite";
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
            "tabel" => "menuwebsite",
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
            "tampilkolom" => array("#","Action" ,"Menu","Sub","Dilihat","Jenis Halaman","Kelola"),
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
        $this->tabel = "menuwebsite a";
        $this->column_order = array( null, null,"a.level",null,null,null);
        $this->column_search = array("a.menuwebsite");
        $this->order = array("a.id" => "asc");

//untuk select kolom nm = harus sama dengan nama kolom di base_tabel
        $this->ie_items = array(
            // array("nm" => "idkategoriaplikasi", "label" => "Aplikasi Mode", "maxlength" => 100,
            //     "jns" => "selcustomquery", 
            //     "customquery" => "select id,aplikasi from jenisaplikasi where isdeleted=0",
            //     "readonly" => false,
            //     "base_tabel" => "menu","base_kolom"=>"aplikasi",
            //     "unik" => "T", "required" => "T"), 
            array("nm" => "menuwebsite", "label" => "Menu", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "unik" => "T", "required" => "Y"),
             array("nm" => "punyaSub", "label" => "Punya Sub", "maxlength" => 100,
                "jns" => "select2", "readonly" => false,"iddefault"=>"T",
                "base_tabel" => "m_yt2","base_kolom"=>"yt",
                "unik" => "T", "required" => "Y"),  
            // array("nm" => "anc", "label" => "Anc", "maxlength" => 100,
            //     "jns" => "text", "readonly" => false,
            //     "unik" => "Y", "required" => "Y"),  
            array("nm" => "idjenishalaman", "label" => "Jenis Halaman", "maxlength" => 100,
                "jns" => "selcustomquery", "iddefault" => 3,
                "customquery" => "select *,concat(nama,' - ',deskripsi) as data from m_jenishalaman where isdeleted=0",
                "readonly" => false,
                "base_tabel" => "menu","base_kolom"=>"data",
                "unik" => "T", "required" => "T"),  
                array("nm" => "urutlev1", "label" => "Urut Level 1", "maxlength" => 100,
                                "jns" => "number", "readonly" => true,
                                "base_tabel" => "m_yt","base_kolom"=>"yt",
                                "unik" => "T", "required" => "T"),
             array("nm" => "urutlev2", "label" => "Urut Level 2", "maxlength" => 100,
                                "jns" => "number", "readonly" => false,
                                "base_tabel" => "m_yt","base_kolom"=>"yt",
                                "unik" => "T", "required" => "T"),
             array("nm" => "urutlev3", "label" => "Urut Level 3", "maxlength" => 100,
                                "jns" => "number", "readonly" => false,
                                "base_tabel" => "m_yt","base_kolom"=>"yt",
                                "unik" => "T", "required" => "T")  
                 
        );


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
                                    "assets/plugins/select2/dist/css/select2.min.css"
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
                                        "assets/plugins/highlight/highlight.common.js",
                                        "assets/js/demo/render.highlight.js",
                                        "assets/js/number-divider.js",
                                        "assets/plugins/select2/dist/js/select2.min.js",
          

                                        "assets/js/app/sevensmarts_buatmenuweb.js?version=".$this->lastversion,
                                   );
         $data["customscript"] = "
                                  Sevensmarts.init('".base_url()."');
                                  ";                   
        
        $otority = cekOtority($this->scope);
        $this->load->view("global/header_menu",$data);
        $this->load->view("global/modalwidth");

        if($otority){
            $this->load->view($this->scope."/".$this->folderview."/content");
            $this->load->view('global/modalscope');
        }else{
            $this->load->view("global/forbidden");
        }  
        $this->load->view($this->scope."/".$this->folderview."/footermenuwebsite");


    }

    public function olahmenu()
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
                                    "assets/plugins/select2/dist/css/select2.min.css"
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
                                        "assets/plugins/highlight/highlight.common.js",
                                        "assets/js/demo/render.highlight.js",
                                        "assets/plugins/select2/dist/js/select2.min.js",
                                        "assets/js/app/sevensmarts_engine.js?version=".$this->lastversion,
                                   );
         $data["customscript"] = "
                                  Sevensmarts.init('".base_url()."');
                                  ";                   
        
        $otority = cekOtority($this->scope);
        $this->load->view("global/header_menu",$data);
        $this->load->view("global/modalwidth");

        if($otority){
            $this->load->view($this->scope."/".$this->folderview."/olahmenu");
            $this->load->view('global/modalscope');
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
        $this->Model_menuwebsite->set_variable($tabel, $column_order, $column_search, $order);
        $list = $this->Model_menuwebsite->get_datatables();
        // echo $this->db->last_query();
        $data = array();
        $no = $_POST['start'];
        $master = $this->master;
       

        foreach ($list as $dt) {
            $no++;
            $id = $dt->id;
            $row = array();
            $id = $dt->id;
            $punyaSub = $dt->punyaSub;
            $parent   = $dt->parent;
            // $level = $dt->level;
            $menuwebsite = $dt->menuwebsite;
            $scope = $dt->scope;

            if($punyaSub=="Y"){
                $addsub = "<button  data-level='2'  data-idparent='$id' data-toggle='tooltip' title='Add Sub Level 2'
                                class='btn btn-warning btn-xs addmenu'>
                                <i class='fa fa-plus fa-md'></i>
                                </button>";
            }else{
                $addsub="";
            }

            $action = "<div class='btn-group' >
                        <button data-toggle='tooltip' title='Level 1'
                            class='btn btn-danger btn-xs '>
                            LEV 1
                        </button>

                        <button data-level='1' data-scope='$scope' data-idparent='$parent'  data-id='$id' data-toggle='tooltip' title='Edit'
                        class='btn btn-primary btn-xs editmenuwebsite'>
                        <i class='fa fa-edit fa-md'></i>
                        </button>

                        <button   data-id='$id' data-item='$menuwebsite' data-toggle='tooltip' title='Hapus'
                        class='btn btn-danger btn-xs hpsmenuwebsite'>
                        <i class='fa fa-trash fa-md'></i>
                        $addsub
                        </button>
                    </div>";

                  
            $level = $dt->level;
            $punyaSub = $dt->punyaSub;
            $anc         = $dt->anc;
            $urutlev1    = $dt->urutlev1;
            $urutlev2    = $dt->urutlev2;
            $urutlev3      = $dt->urutlev3;
            $jenishalaman =  $dt->jenishalaman;

            $btnjenishalaman = buttonJenisHalaman($dt->idjenishalaman,$dt->temp_id);

            $jmldilihat = getJmlDilihat($dt->jmldilihat,$dt->temp_id);



            $row[] = $no;
            $row[] = $action;
            $row[] = $urutlev1.". ". $menuwebsite;
            // $row[] = $level;
            $row[] = $punyaSub;
            $row[] = $jmldilihat;
            $row[] = $jenishalaman;
            $row[] = $btnjenishalaman;

            $data[] = $row;

                    if($punyaSub=="Y"){
                        $second = $this->db->query("select a.*,b.nama as jenishalaman from menuwebsite a 
                                                    left join m_jenishalaman b on a.idjenishalaman=b.id
                                                    where a.level=2 
                                                    and a.isdeleted=0 and a.parent='$id' and a.isdeleted=0 order by a.urutlev2 asc");
            
                        
            
                        foreach($second->result() as $k2){
                            $row = array();

                            $id2 = $k2->id;
                            $punyaSub2 = $k2->punyaSub;
                            $parent2 = $k2->parent;
                            $level2 = $k2->level;
                            $menuwebsite2 = $k2->menuwebsite;
                            // $jmldilihat2 = $k2->jmldilihat;
                            $jmldilihat2 = getJmlDilihat($k2->jmldilihat,$k2->temp_id);
            
                            if($punyaSub2=="Y"){
                                $addsub2 = "<button  data-level='3'  data-idparent='$id2' data-toggle='tooltip' title='Add Sub Level 3'
                                                class='btn btn-warning btn-xs addmenu'>
                                                <i class='fa fa-plus fa-md'></i>
                                                </button>";
                            }else{
                                $addsub2="";
                            }

                            $action2 = "<div class='btn-group' >
            
                                        <div class='btn-group' >
                                        <button data-toggle='tooltip' title='Level 2'
                                            class='btn btn-warning btn-xs '>
                                            LEV 2
                                        </button>
            
            
                                        <button data-level='2'  data-idparent='$parent2'  data-id='$id2' data-toggle='tooltip' title='Edit'
                                        class='btn btn-primary btn-xs editmenuwebsite'>
                                        <i class='fa fa-edit fa-md'></i>
                                        </button>
            
                                        <button   data-id='$id2' data-item='$menuwebsite2' data-toggle='tooltip' title='Hapus'
                                        class='btn btn-danger btn-xs hpsmenuwebsite'>
                                        <i class='fa fa-trash fa-md'></i>
                                        $addsub2
                                        </button>
                                    </div>";
                            
                            $no++;
                            
                            $level2 = $k2->level;
                            $urutlev12 = $k2->urutlev1;
                            $urutlev22 = $k2->urutlev2;
                            $urutlev32 = $k2->urutlev3;
                            $jenishalaman2 = $k2->jenishalaman;

                            $btnjenishalaman2 = buttonJenisHalaman($k2->idjenishalaman,$k2->temp_id);
            
                        
                        $row[] = $no;
                        $row[] = $action2;
                        $row[] = "&nbsp&nbsp&nbsp".$urutlev1.".".$urutlev22.". ". $menuwebsite2;
                        // $row[] = $level2;
                        $row[] = $punyaSub2;
                        $row[] = $jmldilihat2;
                        $row[] = $jenishalaman2;
                        $row[] = $btnjenishalaman2;
            
                        $data[] = $row;

                        //start
                        if($punyaSub=="Y"){
                            $three = $this->db->query("select a.*,b.nama as jenishalaman from menuwebsite a 
                                                        left join m_jenishalaman b on a.idjenishalaman=b.id
                                                        where a.level=3 
                                                        and a.isdeleted=0 and a.parent='$id2' and a.isdeleted=0 order by a.urutlev3 asc");
                
                            foreach($three->result() as $k3){
                                $row = array();
    
                                $id3 = $k3->id;
                                $punyaSub3 = $k3->punyaSub;
                                $parent3 = $k3->parent;
                                $level3 = $k3->level;
                                $menuwebsite3 = $k3->menuwebsite;
                
                                if($punyaSub3=="Y"){
                                    $addsub3 = "<button  data-level='3'  data-idparent='$id3' data-toggle='tooltip' title='Add Sub Level 3'
                                                    class='btn btn-warning btn-xs addmenu'>
                                                    <i class='fa fa-plus fa-md'></i>
                                                    </button>";
                                }else{
                                    $addsub3="";
                                }
    
                                $action3 = "<div class='btn-group' >
                
                                            <div class='btn-group' >
                                            <button data-toggle='tooltip' title='Level 3'
                                                class='btn btn-success btn-xs'>
                                                LEV 3
                                            </button>
                
                
                                            <button data-level='3'  data-idparent='$parent3'  data-id='$id3' data-toggle='tooltip' title='Edit'
                                            class='btn btn-primary btn-xs editmenuwebsite'>
                                            <i class='fa fa-edit fa-md'></i>
                                            </button>
                
                                            <button   data-id='$id3' data-item='$menuwebsite3' data-toggle='tooltip' title='Hapus'
                                            class='btn btn-danger btn-xs hpsmenuwebsite'>
                                            <i class='fa fa-trash fa-md'></i>
                                            $addsub3
                                            </button>
                                        </div>";
                                
                                $no++;
                                
                                $level3    = $k3->level;
                                $urutlev13 = $k3->urutlev1;
                                $urutlev3     = $k3->urutlev3;
                                $urutlev33     = $k3->urutlev3;
                                $jenishalaman3 = $k3->jenishalaman;
                                $jmldilihat3 = $k3->jmldilihat;
                                $btnjenishalaman3 = buttonJenisHalaman($k3->idjenishalaman,$k3->temp_id);
                                $jmldilihat3 = getJmlDilihat($k3->jmldilihat,$k3->temp_id);
                
                            
                            $row[] = $no;
                            $row[] = $action3;
                            $row[] = "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp".$urutlev1.".".$urutlev22.".".$urutlev3." ". $menuwebsite3;
                            // $row[] = $level3;
                            $row[] = $punyaSub3;
                            $row[] = $jmldilihat3;
                            $row[] = $jenishalaman3;
                            $row[] = $btnjenishalaman3;
                
                            $data[] = $row;
    
                            //start
                            
                            //finish
                            }
                
                }  
                        
                        //finish
                        }
            
            }  
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_menuwebsite->count_all(),
            "recordsFiltered" => $this->Model_menuwebsite->count_filtered(),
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

        $ie_items = $this->ie_items;

        array_pop($ie_items);
        array_pop($ie_items);
        array_pop($ie_items);

        $level    = $this->input->post("level");
        $idparent    = $this->input->post("idparent");
        $data["parent"] = $idparent;

        if($level=="2"){
            //cek 
            $cek = $this->db->query("select urutlev1 from menuwebsite where id='$idparent'")->row_array();
            $urutlev1 = $cek["urutlev1"];
            //  echo $this->db->last_query();
        }elseif($level=="3"){
            $cek = $this->db->query("select id,urutlev2 from menuwebsite where id='$idparent'")->row_array();
            $urutlev2 = $cek["urutlev2"];
            $idparentfrom2 = $cek["id"];

            $cek = $this->db->query("select urutlev1 from menuwebsite where id='$idparentfrom2'")->row_array();
            $urutlev1 = $cek["urutlev1"];
        }

        if($level=="1"){
            $ie_items[] = array("nm" => "urutlev1", "label" => "Urut Level 1", "maxlength" => 100,
                                "jns" => "number", "readonly" => false,
                                "base_tabel" => "m_yt","base_kolom"=>"yt",
                                "unik" => "T", "required" => "T");

        }elseif($level=="2"){
            // echo "ada disini bosku";
            $ie_items[] = array("nm" => "urutlev1", "label" => "Urut Level 1", "maxlength" => 100,
                                "jns" => "number", "readonly" => true,"iddefault" => $urutlev1,
                                "base_tabel" => "m_yt","base_kolom"=>"yt",
                                "unik" => "T", "required" => "T");
            $ie_items[] =  array("nm" => "urutlev2", "label" => "Urut Level 2", "maxlength" => 100,
                                "jns" => "number", "readonly" => false,
                                "base_tabel" => "m_yt","base_kolom"=>"yt",
                                "unik" => "T", "required" => "T");                   

        }elseif($level=="3"){
            $ie_items[] = array("nm" => "urutlev1", "label" => "Urut Level 1", "maxlength" => 100,
                                "jns" => "number", "readonly" => true,"iddefault" => $urutlev1,
                                "base_tabel" => "m_yt","base_kolom"=>"yt",
                                "unik" => "T", "required" => "T");
            $ie_items[] =  array("nm" => "urutlev2", "label" => "Urut Level 2", "maxlength" => 100,
                                "jns" => "number", "readonly" => false,"iddefault" => $urutlev2,
                                "base_tabel" => "m_yt","base_kolom"=>"yt",
                                "unik" => "T", "required" => "T");
            $ie_items[] =  array("nm" => "urutlev3", "label" => "Urut Level 3", "maxlength" => 100,
                                "jns" => "number", "readonly" => false,
                                "base_tabel" => "m_yt","base_kolom"=>"yt",
                                "unik" => "T", "required" => "T");                            
        }

       
        // print_r($ie_items);


        $data['items'] = $ie_items;




        $data["scope"] = $this->input->post("scope");
        return $this->load->view($this->scope."/".$this->folderview . '/ieM7', $data);
    }

    public function updateTempIdMenu(){
        $ck = $this->db->query("select * from menuwebsite where isdeleted=0")->result_array();
        foreach($ck as $c){
            $temp_id = cek_id();
            $id = $c["id"];
            $this->db->query("update menuwebsite set temp_id=$temp_id where id='$id'");
        }
    }

    public function tampilMenu()
    {
        return $this->load->view($this->scope."/".$this->folderview . '/tampilmenu');
    }

    public function aksesmenu()
    {
        return $this->load->view($this->scope."/".$this->folderview . '/aksesmenu');
    }
    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_menuwebsite->saveM7($master, $items);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_menuwebsite->saveAkses();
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
        $hasil = $this->Model_menuwebsite->hpsM7($tabelmaster, $syarathapus, $id);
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
