<?php
class Daftarundian extends CI_Controller{
    public $master;
    function __construct() {
        parent::__construct();
        $this->load->Model('Model_login');
        $this->scope  = "hq";
        $this->lastversion = getLastVersion(); 
        $this->load->model($this->scope.'/Model_level');
        $this->folderview = "level";
        $this->things = "Level";
        $this->master = array(
            "company_id" => COMPANY_ID,
            "iduser" => "",
            "scope" =>  "",
            "leveluser" => "",
            "idmenu" => "",
            "menuparent"=>"",
            "menu"=>"",
            
            // "yAdd" => $akses["add"],
            // "yEdit" => $akses["edit"],
            // "yDelete" => $akses["delete"],
            // "yPrint" => $akses["print"],
            "id_form" => "formM7", // form input edit
            "tabel" => "m_level",
            "id_name" => "idM7", // id data per row
            "kolom" => 2, // jml kolom saat di form inputan
            "judul" => "Master " . $this->things, // Judul Tabel
            "controller" => $this->things, // Nama Kontroller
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
            "tampilkolom" => array("#", "Level", "Action"),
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

    }

    function receivePost(){
        $nama = $this->input->post("nama");
        echo $nama;
    }


    function isinotifikasi(){
        $iduser = $this->session->userdata("iduser");
        $dtnotif = $this->db->query("select * from notifikasi where iduser='$iduser' and baca='T' daftarundian by num desc");
        $jmlnotif = $dtnotif->num_rows();
        $datanotif = $dtnotif->result_array();

        $n = "<li class='dropdown-header'>NOTIFIKASI ($jmlnotif)</li>";
        foreach($datanotif as $nn){

            $judul = $nn["judul"];
            $isi   = $nn["isi"];
            $waktu = $nn["waktu"];
            $last  = beda_waktu(date("Y-m-d H:i:s"),$waktu);
            $pp    = base_url().$nn["imgprofil"];
            $link  = base_url().$nn["link"];
            $id    = $nn["id"];
            $n .="
                <li class='media'>
                    <a href='javascript:void(0)' class='notifbaca' data-id='$id'>
                    <div class='media-left'>
                        <img src='$pp' class='media-object' alt='' />
                        <i class='fab fa-asterisk text-primary media-object-icon'></i>
                </div>
                <div class='media-body'>
                        <h6 class='media-heading'>$judul</h6>
                        <p>$isi.</p>
                        <div class='text-muted f-s-11'>$last</div>
                    </div>
                    </a>
                </li>";
        }

        echo $n;
        

    }

    function cekNotifikasi(){
        $iduser = $this->session->userdata("iduser");
        $scopewilayah  = $this->session->userdata("scope");
        $dtnotif = $this->db->query("select * from notifikasi where iduser='$iduser' and baca='T'");
        $jmnotif = $dtnotif->num_rows();
       
        $hasil = ["Jmlnotif"=>$jmnotif];
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }

    function notifbaca(){
        $id = $this->input->post("id");
        $this->db->query("update notifikasi set baca='Y' where id='$id'");

        $kk = $this->db->query("select link from notifikasi where id='$id'")->row_array();
        $link = $kk["link"];

        $iduser = $this->session->userdata("iduser");
        $dtnotif = $this->db->query("select * from notifikasi where iduser='$iduser' and baca='T'")->num_rows();

        $hasil = ["Jmlnotif"=>$dtnotif,"Link"=>$link];
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }


    function index_old()
    {
      $kopjudul = getNamaWeb();
      $this->session->set_userdata(array("hal_aktif"=>'Auth',"judul"=>"$kopjudul| Login"));
      $data["idt"] = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();
    //   echo $this->db->last_query();
      $data["csspagelevel"] = array(
            "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css","assets/plugins/pace/pace.min.js",
                                    "assets/plugins/gritter/css/jquery.gritter.css",
                                    "assets/plugins/bootstrap-select/bootstrap-select.css",
                                    "assets/plugins/DataTables/media/css/dataTables.bootstrap.min.css",
                                    "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
                                    "assets/plugins/DataTables/extensions/Responsive/css/responsive.bootstrap.min.css"
                                   );
      $data["jspagelevel"]  = array("assets/js/app/sevensmarts.js?version=".$this->lastversion,
                                    "assets/js/app/firebase.js?version=".$this->lastversion,
                                    "assets/plugins/bootstrap-sweetalert/sweetalert.min.js",
                                    "assets/plugins/bootstrap-select/bootstrap-select.min.js",
                                    "assets/plugins/DataTables/media/js/jquery.dataTables.js",
                                    "assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js",
                                    "assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js",
                                    "assets/js/bootstrap-filestyle.min.js",
                                    "assets/plugins/select2/dist/js/select2.min.js",
                                    "assets/plugins/DataTables/media/js/dataTables.bootstrap.min.js"
                                   );
     $data["customscript"] = "Sevensmarts.init('".base_url()."');
                             $('#username').focus();
                             ";  
     $data["master"] = $this->master;        
      $this->load->view('auth/headerlogin',$data);
      $this->load->view('auth/contentlogin');
      $this->load->view('global/modalscope');
      $this->load->view('auth/footerlogin',$data);
    }

    function index()
    {
      $kopjudul = getNamaWeb();
      $this->session->set_userdata(array("hal_aktif"=>'Auth',"judul"=>"$kopjudul| Login"));
    //   $data["idt"] = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();
      $data["idt"] = $this->db->query("select * from identitas where id=1")->row_array();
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
        "assets/plugins/bootstrap-combobox/css/bootstrap-combobox.css"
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
        "assets/js/keyboard-shortcuts-keymap/jquery.keymap.js",
        "assets/plugins/select2/dist/js/select2.min.js",
        "assets/js/number-divider.js",
        "assets/js/app/sevensmarts.js?version=".$this->lastversion,
        "assets/plugins/bootstrap-radiobutton/dist/jquery.twbs-toggle-buttons.min.js"
    );
     $data["customscript"] = "Sevensmarts.init('".base_url()."');
                             $('#username').focus();
                             ";  
     $data["master"] = $this->master;        
      $this->load->view('auth/headerlogin',$data);
      $this->load->view('auth/contentdaftarundian');
      $this->load->view('global/modalscope');
      $this->load->view('auth/footerlogin',$data);
    }

    public function cektempid()
    {
        $tempid = cek_id();
        $hasil = array("temp_id" => $tempid);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    function sessiondivisi(){
        $this->session->set_userdata("scope","store");
        $this->session->set_userdata("iddivisi",$this->input->post("iddivisi"));
        $hasil = array("Sukses"=>true);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    function sessionscope(){
        $scope = $this->input->post("scope");
        $this->session->set_userdata("scope",$scope);
        if($scope=="hq"){
            $kode = "HQ";
        }else{
            $kode = "HS"; 
        }
        $x = $this->db->query("select id from divisi where kode='$kode'")->row_array();
        $iddivisi = $x["id"];
        $this->session->set_userdata("iddivisi",$iddivisi);
        $hasil = array("Sukses"=>true);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    function setMenu(){
        $cfd = $this->input->post("cfd");
        $crud = explode("-",$cfd);
        $yAdd    = $crud[0];
        $yEdit   = $crud[1];
        $yDelete = $crud[2];
        $yPrint  = $crud[3];

        $idmenu = $this->input->post("idmenu");

        $p = $this->db->query("select a.parent,
                                a.menu,
                                b.id,
                                ifnull(b.menu,'') as menuparent 
                                from menu a 
                                left join menu b 
                                on a.parent=b.id
                                where a.scope='$this->scope' and a.id='$idmenu'")->row_array();

        $datasession = array("idmenu"       => $this->input->post("idmenu"),
                             "yAdd"         => $yAdd,
                             "yEdit"        => $yEdit,
                             "yDelete"      => $yDelete,
                             "yPrint"       => $yPrint,
                             "menuaktif"    => $p["menuparent"],
                             "submenuaktif" => $p["menu"],
                              );

        $this->session->set_userdata($datasession);

        return json_encode($datasession);
    }

    function updateToken(){
        $token = $this->input->post("token");
        $iduser = $this->session->userdata("iduser");
        $this->db->query("update m_user set token='$token' where id='$iduser'");

        $hasil = ["Sukses"=>"Y","Pesan"=>"Berhasil"];
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    
    
    function login()
    {
            // proses login disini
            $username   = $this->input->post('username');
            $password   = $this->input->post('password');
            $hasil      = $this->Model_login->login($username,$password);
            /*
            if($hasil==1)
            {
                // update last login
                $this->db->where('user',$username);
                $this->db->update('m_user',array('last_login'=>date('Y-m-d H:i:s' )));
                $pd     = $this->db->query("select a.* from m_user a where a.user='$username'");
                $dt     = $pd->row_array();
                $id     = $dt['id'];
                $idcabang = $dt["idcabang"];
                $cb     = $this->db->query("select idreg from m_cabang where id=$idcabang")->row_array();
                

                $info   = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();
                $this->session->set_userdata(array('statuslogin'=>'oke',
                                                   'username'=>$username,
                                                   'level'=>$dt['idlevel'],
                                                   'idreg' => $cb["idreg"],
                                                   'idcabang' => $dt["idcabang"],
                                                   'firstname' => $info["juduldepan"],
                                                   "secondname"=> $info["head"],
                                                   'login'=>true,
                                                   "idmenu" => "8",
                                                   'iduser'=>$id));
                redirect('Cabang');
            }else{
                redirect("Auth");
            }
            */

            $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
    function logout()
    {
         $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
        $this->output->set_header("Pragma: no-cache");
        $this->session->sess_destroy();
        redirect('Auth');
    }
}