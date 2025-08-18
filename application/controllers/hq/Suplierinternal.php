<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Suplierinternal extends CI_Controller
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
        $this->load->model($this->scope.'/Model_suplierinternal');
        $this->folderview = "suplierinternal";
        $this->things = "Suplierinternal";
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
            "tabel" => "m_suplier",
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
            "tampilkolom" => array("#","Action" ,"Kode","Nama","Alamat"),//digunakan untuk menampilkan head kolom tabel di function index 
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
        $this->tabel = "m_suplier a";
        $this->column_order = array( null, null,"a.nama",null,null,null);
        $this->column_search = array("a.nama","a.kode");
        $this->order = array("a.num" => "asc");

//untuk select kolom nm = harus sama dengan nama kolom di base_tabel
//"tampilkolom" => array("#","Action" ,"Kode","Nama","Merk","Kelompok","Jenis","PPN"),
        $this->ie_items = array(
            array("nm" => "kode", "label" => "Kode", "maxlength" => 50,
                "jns"  => "text", "readonly" => false,
                "unik" => "Y", "required" => "Y"),
                array("nm" => "nama", "label" => "Nama", "maxlength" => 50,
                "jns"  => "text", "readonly" => false,
                "unik" => "Y", "required" => "Y"), 
                array("nm" => "alamat", "label" => "Alamat", "maxlength" => 50,
                "jns"  => "text", "readonly" => false,
                "unik" => "T", "required" => "Y"),    
                array("nm" => "kelurahan", "label" => "Kelurahan", "maxlength" => 50,
                "jns"  => "text", "readonly" => false,
                "unik" => "T", "required" => "T"), 
                array("nm" => "kecamatan", "label" => "Kecamatan", "maxlength" => 50,
                "jns"  => "text", "readonly" => false,
                "unik" => "T", "required" => "T"), 
                array("nm" => "rt", "label" => "RT", "maxlength" => 5,
                "jns"  => "text", "readonly" => false,
                "unik" => "T", "required" => "T"), 
                array("nm" => "rw", "label" => "RW", "maxlength" => 5,
                "jns"  => "text", "readonly" => false,
                "unik" => "T", "required" => "T"), 
                array("nm" => "kodepos", "label" => "Kode Pos", "maxlength" => 5,
                "jns"  => "text", "readonly" => false,
                "unik" => "T", "required" => "T"), 
                array("nm" => "telp", "label" => "Telp", "maxlength" => 20,
                "jns"  => "text", "readonly" => false,
                "unik" => "T", "required" => "T"), 
                array("nm" => "fax", "label" => "Fax", "maxlength" => 20,
                "jns"  => "text", "readonly" => false,
                "unik" => "T", "required" => "T"), 
  
                // array("nm" => "ytdownload", "label" => "YT Download", "maxlength" => 50,
                // "jns"  => "checkbox", "readonly" => false,
                // "unik" => "T", "required" => "Y"),  
                array("nm" => "rek", "label" => "Norek", "maxlength" => 20,
                "jns"  => "text", "readonly" => false,
                "unik" => "T", "required" => "T"), 
                array("nm" => "rek_nama", "label" => "A/N Rekening", "maxlength" => 50,
                "jns"  => "text", "readonly" => false,
                "unik" => "T", "required" => "T"), 
                array("nm" => "rek_bank", "label" => "Bank", "maxlength" => 20,
                "jns"  => "text", "readonly" => false,
                "unik" => "T", "required" => "T"), 
                array("nm" => "rek_kota", "label" => "Bank (Kota)", "maxlength" => 20,
                "jns"  => "text", "readonly" => false,
                "unik" => "T", "required" => "T"), 
                array("nm" => "top", "label" => "TOP", "maxlength" => 3,
                "jns"  => "number", "readonly" => false,
                "unik" => "T", "required" => "T"), 

                array("nm" => "pic", "label" => "PIC", "maxlength" => 20,
                "jns"  => "text", "readonly" => false,
                "unik" => "T", "required" => "T"), 
                array("nm" => "hp_pic", "label" => "HP PIC", "maxlength" => 20,
                "jns"  => "text", "readonly" => false,
                "unik" => "T", "required" => "T"), 
                // array("nm" => "top_cash", "label" => "TOP Cash", "maxlength" => 3,
                // "jns"  => "number", "readonly" => false,
                // "unik" => "T", "required" => "T"), 
                // array("nm" => "idtype", "label" => "Type", "maxlength" => 20,
                // "jns"  => "selcustomquery", "readonly" => false,
                // "customquery" => "select id,typesuplier from m_typesuplier where isdeleted=0","base_kolom" => "typesuplier",
                // "unik" => "T", "required" => "Y"), 
                // array("nm" => "isactive", "label" => "Aktif", "maxlength" => 50,
                // "jns"  => "checkbox", "readonly" => false,
                // "unik" => "T", "required" => "Y"),  
                /*
                array("nm" => "idmerk", "label" => "Merk", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,merksuplierinternal from m_merksuplierinternal where isdeleted=0",
                "base_kolom" => "merksuplierinternal","base_tabel"=>"m_merksuplierinternal",
                "unik" => "T", "required" => "Y"),    
                array("nm" => "idkelompok", "label" => "Kelompok", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,kelompoksuplierinternal from m_kelompoksuplierinternal where isdeleted=0",
                "base_kolom" => "kelompoksuplierinternal","base_tabel"=>"m_merksuplierinternal",
                "unik" => "T", "required" => "Y"),    
                array("nm" => "idjenis", "label" => "Jenis", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,jenissuplierinternal from m_jenissuplierinternal where isdeleted=0",
                "base_kolom" => "jenissuplierinternal","base_tabel"=>"m_merksuplierinternal",
                "unik" => "T", "required" => "Y"),
                array("nm" => "ppn", "label" => "PPN", "maxlength" => 50,
                "jns"  => "checkbox", "readonly" => false,
                "unik" => "T", "required" => "Y"),    
                */
                
                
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

                                        "assets/plugins/select2/dist/js/select2.min.js",
                                        "assets/js/app/tabel/tabel".$this->master["controller"].".js?version=".$this->lastversion,
                                       "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=".$this->lastversion,
                                        "assets/js/app/firebase.js?version=".$this->lastversion,
                                   );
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
            $this->load->view($this->scope."/".$this->folderview."/content");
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
        $this->Model_suplierinternal->set_variable($tabel, $column_order, $column_search, $order);
        $list = $this->Model_suplierinternal->get_datatables();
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
            $nama = $dt->nama;
            $isactive  = $dt->isactive;
            if($isactive=="Y"){
                $active = "<i class='fa fa-check' style='color:green'></i>";
            }else{
                $active = "<i class='fa fa-times' style='color:red'></i>";
            }
            $row[] = $no;
            $row[] = "<div class='btn-group' >
                        <button $edtdis data-id='$id' data-toggle='tooltip' title='Edit'
                        class='btn btn-primary btn-xs $edtbtn'>
                        <i class='fa fa-edit fa-md'></i>
                        </button>
                        <button data-id='$id' data-info='Info Suplier'  data-toggle='tooltip' title='Info'
                      class='btn btn-info btn-xs info'>
                       <i class='fa fa-info fa-md'></i>
                     </button>
                    
                        <button $hpsdis data-item='$nama' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                        class='btn btn-danger btn-xs $hpsbtn'>
                        <i class='fa fa-trash fa-md'></i>
                        </button>
                    </div>";
          
            $row[] = $dt->kode;
            $row[] = $dt->nama;
            $row[] = $dt->alamat;
            //$row[] = $active;

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_suplierinternal->count_all(),
            "recordsFiltered" => $this->Model_suplierinternal->count_filtered(),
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
        return $this->load->view($this->scope."/".$this->folderview . '/ieM7', $data);
    }

    public function getinfo()
    {
        $action = $this->input->post('action');
        $data['act'] = $action;
        $data['master'] = $this->master;
        $data['items'] = $this->ie_items;
        return $this->load->view($this->scope."/".$this->folderview . '/infoM7', $data);
    }

    public function aksesmenu()
    {
        return $this->load->view($this->scope."/".$this->folderview . '/aksesmenu');
    }
    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_suplierinternal->saveM7($master, $items);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_suplierinternal->saveAkses();
        $this->output
             ->set_content_type('appl ication/json')
             ->set_output(json_encode($hasil));

    }

    public function hpsM7()
    {
        $master = $this->master;
        $tabelmaster = $master['tabel'];
        $syarathapus = $master['syarathapus'];
        $id = $this->input->post("id");
        $hasil = $this->Model_suplierinternal->hpsM7($tabelmaster, $syarathapus, $id);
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
