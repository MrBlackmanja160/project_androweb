<?php
defined('BASEPATH') or exit('No direct script access allowed');

class detailsuplier extends CI_Controller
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

      //  echo $this->db->last_query();


        //set manualy
        $this->scope  = "hq"; 
        $this->lastversion = getLastVersion(); 
        $this->isglobal = "T";

        $this->load->model($this->scope.'/Model_detailsuplier');
      //  $this->load->model('global/Model_detailsuplier');
        $this->folderview = ($this->isglobal=="Y") ? "global/detailsuplier" : $this->scope."/detailsuplier";
        $this->things = "Detailsuplier";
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
            "tabel" => "log_suplier",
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
            //"tampilkolom" => array("#","Action" ,"Index","Kategori", "A/P"),
            "tampilkolom" => array("Tgl Posting","Bukti Beli","Bukti Bayar", "Jenis","Total","Potongan","PPN","Grand Total","Sdh Bayar","Blm Bayar"),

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
        $this->tabel = "log_suplier a";
        $this->column_order = array( null, null,"a.buktibeli",null,null,null);
        $this->column_search = array("a.buktibeli");
        $this->order = array("a.buktibeli"=> "asc");

//untuk select kolom nm = harus sama dengan nama kolom di base_tabel
        $this->ie_items = array(
            array("nm" => "nokat", "label" => "Index", "maxlength" => 1,
                "jns" => "number", "readonly" => false,
                "unik" => "Y", "required" => "Y"),
            array("nm" => "kategoriakun", "label" => "Kategori", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_tabel" => "m_yt","base_kolom"=>"yt",
                "unik" => "Y", "required" => "Y"),
             array("nm" => "idap", "label" => "Aktiva/Pasiva", "maxlength" => 100,
                "jns" => "select2", "readonly" => false,
                "base_tabel" => "m_ap","base_kolom"=>"ap",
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
                                        "assets/js/bootstrap-filestyle.min.js",
                                        "assets/loading/loadingoverlay.min.js",
                                        "assets/plugins/jquery-datatables-checkboxes/js/dataTables.checkboxes.min.js",
            "assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js",
                                        "assets/plugins/highlight/highlight.common.js",
                                        "assets/js/demo/render.highlight.js",
                                        "assets/plugins/select2/dist/js/select2.min.js",
                                        "assets/js/app/tabel/tabel".$this->master["controller"].".js?version=".$this->lastversion,
                                       "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=".$this->lastversion,
                                        "assets/js/app/firebase.js?version=".$this->lastversion,
                                   );
         $data["customscript"] = "Tabel.init('".base_url()."','normal','');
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
    public function detb()
    {
        $kopjudul = getKopJudul();
        $master = $this->master;
        $judul = $master['judul'];
        $data["scope"] = $this->scope;
        $namastore = "";
        $idsuplier = $this->uri->segment(4);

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
                                        "assets/js/bootstrap-filestyle.min.js",
                                        "assets/loading/loadingoverlay.min.js",
                                        "assets/plugins/jquery-datatables-checkboxes/js/dataTables.checkboxes.min.js",
            "assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js",
                                        "assets/plugins/highlight/highlight.common.js",
                                        "assets/js/demo/render.highlight.js",
                                        "assets/plugins/select2/dist/js/select2.min.js",
                                        "assets/js/app/tabel/tabel".$this->master["controller"].".js?version=".$this->lastversion,
                                       "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=".$this->lastversion,
                                        "assets/js/app/firebase.js?version=".$this->lastversion,
                                   );
         $data["customscript"] = "Tabel.init('".base_url()."','detail','".$idsuplier."');
                                  sevensmarts.init('".base_url()."');
                                  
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
    
    public function ajax_list()
    {
        $tabel = $this->tabel;
        $column_order = "";// $this->column_order;
        $column_search = $this->column_search;
        $order = $this->order;
        $idsuplier = $this->uri->segment(4);
        $this->Model_detailsuplier->set_variable($tabel, $column_order, $column_search, $order,$idsuplier);
        
        $list = $this->Model_detailsuplier->get_datatables();
     //   echo $this->db->last_query();
        $data = array();
        $no = $_POST['start'];
        $master = $this->master;
        $edtbtn =  $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";


        $iddivisi = $this->session->userdata("iddivisi");
        $dtakum = getAkumsuplier($idsuplier,$iddivisi);
        //"tampilkolom" => array("Tgl Posting","NoBukti", "Jenis","Total","PPN","Grand Total"),
        foreach ($list as $dt) {
            $id        = $dt->id;
            $idsuplier    = $dt->idsuplier;
            $akun      = suplierShowOne($idsuplier);
            $jenis        = $dt->jenis;
            $controller = $dt->controller;//$transaksi["controller"];
            $temp_id    = $dt->temp_id;
            $scope      = $dt->scope;


            if($jenis=="TUNAI" || $jenis=="KREDIT"){
                $nobukti = $dt->buktibeli;
                $linkbeli       = base_url().$scope."/Pembelian/explore/".$temp_id;
            }elseif($jenis=="BAYAR"){
                $nobukti = $dt->buktibayar;
                $linkbayar       = base_url().$scope."/Bayarhutang/explore/".$temp_id;
            }

            $nobukti = $dt->buktibeli;
            $linkbeli       = base_url().$scope."/Pembelian/explore/".$temp_id;

            $nobukti = $dt->buktibayar;
            $linkbayar       = base_url().$scope."/Bayarhutang/explore/".$temp_id;

            $row        = array();

            
           

           

            $row[]      = tglX2Indonesia($dt->tgl);
            $row[]      =  "<a target='_blank' href='$linkbeli' data-toggle='tooltip' title='$jenis'
                           class='btn btn-primary btn-xs'>
                           ".$dt->buktibeli."
                          </a>";
            $row[]      =  "<a target='_blank' href='$linkbayar' data-toggle='tooltip' title='$jenis'
                          class='btn btn-primary btn-xs'>
                          ".$dt->buktibayar."
                         </a>";              
            $row[]      = ucfirst($jenis);
            $row[]      = convMoney($dt->total);
            $row[]      = convMoney($dt->potongan);
            $row[]      = convMoney($dt->pajak);
            $row[]      = convMoney($dt->grandtotal);
            $row[]      = convMoney($dt->sdhbayar);
            $row[]      = convMoney($dt->blmbayar);
            $data[]     = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_detailsuplier->count_all(),
            "recordsFiltered" => $this->Model_detailsuplier->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    function loaddata(){
        $data['mode'] = $this->input->post("mode");
        $data['idsuplier'] = $this->input->post("idsuplier");
        $data["master"] = $this->master;     
        return $this->load->view($this->folderview. '/loaddata', $data);
    }

    public function ieM7()
    {
        $action = $this->input->post('action');
        $data['act'] = $action;
        $data['master'] = $this->master;
        $data['items'] = $this->ie_items;
        return $this->load->view($this->folderview.  '/ieM7', $data);
    }

    public function aksesmenu()
    {
        return $this->load->view($this->folderview.  '/aksesmenu');
    }
    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_detailsuplier->saveM7($master, $items);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_detailsuplier->saveAkses();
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
        $hasil = $this->Model_detailsuplier->hpsM7($tabelmaster, $syarathapus, $id);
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
