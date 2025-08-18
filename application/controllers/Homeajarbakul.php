<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Homeajarbakul extends CI_Controller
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
    public $folderglobal;
    public $things;
    public $scope;
    public $template;

    
     public function __construct()
     {
         parent::__construct();

         $this->scope  = "website";
         $this->template  = "suha";
         $this->lastversion = getLastVersion(); 
        
         $this->load->model('website/Model_homeajarbakul');
         $this->folderview ="website/".$this->template."/homeajarbakul"."/" ;
         $this->folderglobal ="website/".$this->template."/" ;
         $this->things = "homeajarbakul";
         $this->master = array(
             "company_id" => COMPANY_ID,
             "temp_id_tabel" => 8104,
             "iduser" => $this->session->userdata("iduser"),
             "scope" =>  $this->scope,
             "leveluser" => $this->session->userdata("level"),
             "folder_assets" => base_url()."template/".$this->template."/suha/dist/",
             "idmenu" => "",// $idmenu,
             "menuparent"=> "",//$p["menuparent"],
             "menu"=> "",//$p["menu"],
            //  "yAdd" => $akses["add"],
            //  "yEdit" => $akses["edit"],
            //  "yDelete" => $akses["delete"],
            //  "yPrint" => $akses["print"],
             "id_form" => "formM7", // form input edit
             "id_formwizard" => "formMWizard", // form input edit
             // "tabel" => "m_homeajarbakul",
             "id_name" => "idM7", // id data per row
             "kolom" => 2, // jml kolom saat di form inputan
             "judul" => "Master " . $this->things, // Judul Tabel
             "controller" => $this->things, // Nama Kontroller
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
            
         );
         //variable for model
 
 
         $temp_id_tabel = $this->master["temp_id_tabel"];
         $ie_item = getIEItem($temp_id_tabel,"all",1);
         //  print_r($showt);
         $this->ie_items = $ie_item;
       
         $dttabel       = showDataTabelNew($temp_id_tabel);
         $this->tabel   = $dttabel["namatabel"]; // $this->tabel;
       
 
     }

    function halo(){
        echo "Haloo";
    }
    public function index()
    {

        $data['master'] = $this->master;

        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();

       $stsmember = $this->session->userdata("statusmember");
       $nmmember = $this->session->userdata("usernama");
       $data["namamember"] = $nmmember;
       $data["statusmember"] = $stsmember;

       
       $cek = $this->db->query("select * from menuwebsite where idjenishalaman=1")->row_array();
       $data["idhalaman"] = $cek["id"];
       $data["tabel"] = "menuwebsite";

        $this->load->view($this->folderglobal."header",$data);
        $this->load->view($this->folderview."mainhome");
        $this->load->view($this->folderview."sidenav");
        // $this->load->view($this->folderview."content_bottom");
        $this->load->view($this->folderglobal."footer");
    }

    public function register(){
        $data['master'] = $this->master;

        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();

        $data["csspagelevel"] = array(
           
                                   );

         $data["jspagelevel"]  = array(
                                "assets/loading/loadingoverlay.min.js",     
                                "assets/plugins/bootstrap-sweetalert/sweetalert.min.js",
                                "assets/js/app/sevensmartsArif.js?version=".$this->lastversion,
                                
                                );
        $data["customscript"] = "
                                SevensmartsArif.init('" . base_url() . "');
                                
                            
                                ";
                 
        $this->load->view($this->folderglobal."headerlog_reg",$data);
        $this->load->view($this->folderview."register");
        $this->load->view($this->folderglobal."footerlog_reg");
    }

    public function verifiOtp(){
        $data['master'] = $this->master;
        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();
        $dtid= $this->session->userdata("idbrand");
        $cek = $this->db->query("select id,email from registermember where id='$dtid' and isdeleted=0")->row_array();
        // echo $this->db->last_query();
        $email = $cek['email'];
        $idbrand = $cek['id'];
        $data['email'] = $email;
        $data['idbrand'] = $idbrand;
        $data["csspagelevel"] = array(
           
                                   );

         $data["jspagelevel"]  = array(
                                "template/suha/suha/dist/js/default/otp-timer.js",
                                "assets/loading/loadingoverlay.min.js",     
                                "assets/plugins/bootstrap-sweetalert/sweetalert.min.js",
                                "assets/js/app/sevensmartsArif.js?version=".$this->lastversion,
                                
                                );
        $data["customscript"] = "
                                SevensmartsArif.init('" . base_url() . "');
                                
                            
                                ";
                 
        $this->load->view($this->folderglobal."header",$data);
        $this->load->view($this->folderview."verifiotp");
        $this->load->view($this->folderglobal."footerlog_reg");
    }

   

    public function login(){
        $data['master'] = $this->master;

        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();

       $cek = $this->db->query("select * from menuwebsite where idjenishalaman=1")->row_array();
       $data["idhalaman"] = $cek["id"];
       $data["tabel"] = "menuwebsite";
       $data["csspagelevel"] = array(
           
                                    );

        $data["jspagelevel"]  = array(
                               
                                "assets/loading/loadingoverlay.min.js",     
                                "assets/plugins/bootstrap-sweetalert/sweetalert.min.js",
                                "assets/js/app/sevensmartsArif.js?version=".$this->lastversion,
                                
                                );
        $data["customscript"] = "
                                SevensmartsArif.init('" . base_url() . "');
                                ";

        $this->load->view($this->folderglobal."headerlog_reg",$data);
        $this->load->view($this->folderview."login");
        // $this->load->view($this->folderview."sidebar_right");
        // $this->load->view($this->folderview."content_bottom");
        $this->load->view($this->folderglobal."footerlog_reg");
    }

    function authlogin(){
            $username   = $this->input->post('username');
            $password   = $this->input->post('password');
            $hasil      = $this->Model_homeajarbakul->authlogin($username,$password);

            $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    function singlePage(){
        $data['master'] = $this->master;
        $slug = $this->uri->segment(2);
        $content = $this->db->query("select * from t_singlepage where slug='$slug'");
        $datacontent = $content->row_array();
        $data["content"] = $datacontent;
        $data["idhalaman"] = $datacontent["id"];
        $data["tabel"] = "t_singlepage";
        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();
        $this->load->view($this->folderglobal."header",$data);
        $this->load->view($this->folderview."content_top_singlepage");
        $this->load->view($this->folderview."sidebar_right");
        $this->load->view($this->folderview."content_bottompage");
        $this->load->view($this->folderglobal."footer");

    }

    function pengumuman(){
        $data['master'] = $this->master;
        $slug = $this->uri->segment(2);
        $content = $this->db->query("select * from t_pengumuman where slug='$slug'");
        $datacontent = $content->row_array();
        $data["content"] = $datacontent;
        $data["idhalaman"] = $datacontent["id"];
        $data["tabel"] = "t_pengumuman";
        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();
        $this->load->view($this->folderglobal."header",$data);
        $this->load->view($this->folderview."content_top_pengumuman");
        $this->load->view($this->folderview."sidebar_right");
        $this->load->view($this->folderview."content_bottompage");
        $this->load->view($this->folderglobal."footer");

    }

    function statisPage(){
        $data['master'] = $this->master;
        $idstatis = $this->uri->segment(2);
        $content = $this->db->query("select * from menustatis where id='$idstatis'");
        $datacontent = $content->row_array();
        // print_r($datacontent);
        $data["content"] = $datacontent;
        $data["idhalaman"] = $idstatis;
        $data["tabel"] = "menustatis";
        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();
        $this->load->view($this->folderglobal."header",$data);
        $this->load->view($this->folderview."content_top_statispage");
        $this->load->view($this->folderview."sidebar_right");
        $this->load->view($this->folderview."content_bottompage");
        $this->load->view($this->folderglobal."footer");

    }

    function menuBeritaRinci(){
        $data['master'] = $this->master;
        $idstatis = $this->uri->segment(2);
        $content = $this->db->query("select * from t_listpage where slug='$idstatis'");
        $datacontent = $content->row_array();
        // print_r($datacontent);
        $data["content"] = $datacontent;
        $data["idhalaman"] = $datacontent["id"];
        $data["tabel"] = "t_listpage";
        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();
        $this->load->view($this->folderglobal."header",$data);
        $this->load->view($this->folderview."content_top_listpage_detail");
        $this->load->view($this->folderview."sidebar_right");
        $this->load->view($this->folderview."content_bottompage");
        $this->load->view($this->folderglobal."footer");

    }

    function isialbum(){
        $data['master'] = $this->master;
        $slug = $this->uri->segment(2);
        $ms = $this->db->query("select * from t_albumgaleri where slug='$slug'")->row_array();
        $temp_id = $ms["temp_id"];
        $judul = $ms["judul"];
        $textcontent = $ms["textcontent"];

        $content = $this->db->query("select * from t_albumdet where temp_id='$temp_id'");
        $datacontent = $content->result_array();
        // print_r($datacontent);
        $data["content"] = $datacontent;
        $data["judul"] = $judul;
        $data["textcontent"] = $textcontent;
        $data["idhalaman"] = $ms["id"];
        $data["tabel"] = "t_albumgaleri";
        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();
        $this->load->view($this->folderglobal."header",$data);
        $this->load->view($this->folderview."content_top_isialbum");
        $this->load->view($this->folderglobal."footer");

    }

    function listPage(){
        $data['master'] = $this->master;
        $slugmenu = $this->uri->segment(3);
      
        $ms = $this->db->query("select * from menuwebsite where slug='$slugmenu' and isdeleted=0")->row_array();
        $temp_idmaster = $ms["temp_id"];
        // echo "ini temp_idmaster $temp_idmaster";
        $content = $this->db->query("select * from t_listpage where temp_idmaster=$temp_idmaster")->result_array();
        // echo $this->db->last_query();
      
        $data["content"] = $content;
        $data["idhalaman"] = $ms["id"];
        $data["tabel"] = "menuwebsite";

        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();

        $this->load->view($this->folderglobal."header",$data);
        $this->load->view($this->folderview."content_top_listpage");
        $this->load->view($this->folderview."sidebar_right");
        $this->load->view($this->folderview."content_bottompage");
        $this->load->view($this->folderglobal."footer");

    }

    function galeripage(){
        $data['master'] = $this->master;
        $slugmenu = $this->uri->segment(2);
      
        $ms = $this->db->query("select * from menuwebsite where slug='$slugmenu' and isdeleted=0")->row_array();
        // echo $this->db->last_query();
        $temp_idmaster = $ms["temp_id"];
        // echo "ini temp_idmaster $temp_idmaster";
        $content = $this->db->query("select * from t_albumdet where temp_id=$temp_idmaster")->result_array();
        // echo $this->db->last_query();
      
        $data["content"] = $content;
        $data["idhalaman"] = $ms["id"];
        $data["tabel"] = "menuwebsite";

        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();

        $this->load->view($this->folderglobal."header",$data);
        $this->load->view($this->folderview."content_top_galeri");
        // $this->load->view($this->folderview."sidebar_right");
        // $this->load->view($this->folderview."content_bottompage");
        $this->load->view($this->folderglobal."footer");

    }

    function albumgaleripage(){
        $data['master'] = $this->master;
        $slugmenu = $this->uri->segment(2);
      
        $ms = $this->db->query("select * from menuwebsite where slug='$slugmenu' and isdeleted=0")->row_array();
        // echo $this->db->last_query();
        $temp_idmaster = $ms["temp_id"];
        // echo "ini temp_idmaster $temp_idmaster";
        $content = $this->db->query("select * from t_albumgaleri where temp_idmaster=$temp_idmaster")->result_array();
        // echo $this->db->last_query();
      
        $data["menuwebsite"] = $ms["menuwebsite"];
        // print_r($content);
        $data["content"] = $content;
        $data["idhalaman"] = $ms["id"];
        $data["tabel"] = "t_galeri";

        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();

        $this->load->view($this->folderglobal."header",$data);
        $this->load->view($this->folderview."content_top_albumgaleri");
        // $this->load->view($this->folderview."sidebar_right");
        // $this->load->view($this->folderview."content_bottompage");
        $this->load->view($this->folderglobal."footer");

    }

    public function saveM7()
    {
        $hasil = $this->Model_homeajarbakul->saveM7();
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    public function verifikasiKode()
    {
        $hasil = $this->Model_homeajarbakul->verifikasiKode();
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    function logout()
    {
         $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
        $this->output->set_header("Pragma: no-cache");
        $this->session->sess_destroy();
        redirect('Homeajarbakul');
    }
    // public function verifikasiKode(){

    //     $satu = $this->input->post("satu");
    //     $dua = $this->input->post("dua");
    //     $tiga = $this->input->post("tiga");
    //     $empat = $this->input->post("empat");

    //     $idbrand = $this->uri->segment(3);
    //     $kode = $satu.$dua.$tiga.$empat;
        

    //     $hasil = array("Kodenya"=>$kode,"idbrand"=>$idbrand);
    //     $this->output
    //     ->set_content_type('application/json')
    //     ->set_output(json_encode($hasil));
    // }
    

}
