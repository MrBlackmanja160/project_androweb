<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dasbhoard extends CI_Controller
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
      //khusus halaman dasbhoard
 /*
      $idmenu = "";
     
        $p = $this->db->query("select a.parent,
        a.menu,
        b.id,
        b.menu as menuparent 
        from menu a 
        left join menu b 
        on a.parent=b.urutlev1
        where a.id='$idmenu'")->row_array();
        */

             //set manualy
        $this->scope  = "hq";
        $this->lastversion = getLastVersion();     
        $this->isglobal = "Y";
        $this->folderview = ($this->isglobal=="Y") ? "global/dasbhoard" : $this->scope."/dasbhoard";
     //   $this->folderview = "dasbhoard";
        $this->things = "Dasbhoard";

        //khusus for dasbhoard. 
        $p = $this->db->query("select a.parent,
        a.menu,
        b.id,
        ifnull(b.menu,'') as menuparent 
        from menu a 
        left join menu b 
        on a.parent=b.id
        where a.scope='$this->scope' and a.menu='dasbhoard'")->row_array();
     
        $idmenu = $p["id"];
        $idlevel = $this->session->userdata("idlevel");
        $query2 = "select a.add,a.edit,a.delete,a.print from detailakses a 
                   where a.idmenu='$idmenu' and a.idlevel='$idlevel'";
        $akses  = $this->db->query($query2)->row_array();

        $this->master = array(
"company_id" => COMPANY_ID,
            "iduser" => $this->session->userdata("iduser"),
            "scope" =>  $this->scope,
            "leveluser" => $this->session->userdata("level"),
            "idmenu" => $idmenu,
            "menuparent"=> $p["menuparent"] == "" ? $p["menu"] : $p["menuparent"], //khusus dasbhoard
            "menu"=>$p["menuparent"] == "" ? "" : $p["menu"], //khusus dasbhoard
            "yAdd" => isset($akses["add"]) ? $akses["add"] : "T",
            "yEdit" => isset($akses["edit"]) ? $akses["edit"] : "T",
            "yDelete" => isset($akses["delete"]) ? $akses["delete"] : "T",
            "yPrint" => isset($akses["print"]) ? $akses["print"] : "T",
            "controller" => $controller, // Nama Kontroller
            "id_form" => "formM7", // form input edit
            "tabel" => "m_dasbhoard",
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
            "tampilkolom" => array("#","No Dasbhoard", "Kategori","Nama Dasbhoard","A/P","Action"),
            "base_url" => base_url(),
            "syarathapus" => array( //bisa beberapa tabel.
            ),
        );
        //load model

        $this->load->model("global/Model_dasbhoard");

        //variable for model
        $this->tabel = "m_dasbhoard a";
        $this->column_order = array( null, "a.nodasbhoard");
        $this->column_search = array("a.dasbhoard");
        $this->order = "concat(b.nokat,a.nodasbhoard) asc";

//untuk select kolom nm = harus sama dengan nama kolom di base_tabel
        $this->ie_items = array(
            array("nm" => "idkat", "label" => "Kategori", "maxlength" => 100,
            "jns" => "selwithvalue", "readonly" => false,
            "base_kolom" => array("nokat","kategoridasbhoard"),"base_tabel"=>"m_kategoridasbhoard",
            "unik" => "T", "required" => "Y"),
           
            array("nm" => "nodasbhoard", "label" => "No Dasbhoard", "maxlength" => 2,
                "jns" => "number", "readonly" => false,
                "unik" => "T", "required" => "Y"),
                array("nm" => "dasbhoard", "label" => "Nama Dasbhoard", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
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

        if($this->scope=="store"){
           $iddivisi = $this->session->userdata("iddivisi");
           $div = $this->db->query("select * from divisi where id='$iddivisi'")->row_array();
           $namastore = $div["name"];
        }

        
        
        $this->session->set_userdata(
            array("menuaktif" => $master["menuparent"],  //khusus dasbhoard tampilkan
                  "submenuaktif" => $master["menu"],  //khusus dasbhoard tampilkan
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
                                    "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
                                    "assets/plugins/DataTables/extensions/Responsive/css/responsive.bootstrap.min.css"
                                   );
         $data["jspagelevel"]  = array(
                                    "assets/plugins/bootstrap-sweetalert/sweetalert.min.js",
                                    "assets/plugins/bootstrap-select/bootstrap-select.min.js",
                                    "assets/plugins/DataTables/media/js/jquery.dataTables.js",
                                    "assets/plugins/DataTables/media/js/dataTables.bootstrap.min.js",
                                    "assets/plugins/jquery-datatables-checkboxes/js/dataTables.checkboxes.min.js",
            "assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js",
                                    "assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js",
                                    "assets/js/bootstrap-filestyle.min.js",
                                   "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=".$this->lastversion,
                                    "assets/js/app/firebase.js?version=".$this->lastversion,
                                   );
         $data["customscript"] = "Sevensmarts.init('".base_url()."');
                                  ";                           
        
        $otority = cekOtority($this->scope);
        $this->load->view("global/header_menu",$data);

        if($otority){
            $this->load->view($this->folderview."/content");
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
        $this->Model_dasbhoard->set_variable($tabel, $column_order, $column_search, $order);
        $list = $this->Model_dasbhoard->get_datatables();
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
            $row[] = $dt->nomor;
            $row[] = $dt->kategoridasbhoard;
            $row[] = $dt->dasbhoard;
            $row[] = $dt->kat;
            $row[] = "<div class='btn-group' >
                      <button $edtdis data-id='$id' data-toggle='tooltip' title='Edit'
                       class='btn btn-primary btn-xs $edtbtn'>
                        <i class='fa fa-edit fa-md'></i>
                      </button>
                      <button $hpsdis data-item='$dt->dasbhoard' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                       class='btn btn-danger btn-xs $hpsbtn'>
                        <i class='fa fa-trash fa-md'></i>
                      </button>
                     </div>";

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_dasbhoard->count_all(),
            "recordsFiltered" => $this->Model_dasbhoard->count_filtered(),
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
    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $data['hasil'] = $this->Model_dasbhoard->saveM7($master, $items);
        return $this->load->view($this->folderview . '/confirm', $data);
    }

    public function hpsM7()
    {
        $master = $this->master;
        $tabelmaster = $master['tabel'];
        $syarathapus = $master['syarathapus'];
        $id = $this->input->post("id");
        $data['hasil'] = $this->Model_dasbhoard->hpsM7($tabelmaster, $syarathapus, $id);
        return $this->load->view($this->folderview . '/confirm', $data);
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
