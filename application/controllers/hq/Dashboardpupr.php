<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboardpupr extends CI_Controller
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

        $this->scope = "hq";
        $this->lastversion = getLastVersion(); 
        $this->isglobal = "Y";
        // ($this->isglobal == "Y") ? $this->load->model('global/Model_dashboardpupr') : $this->load->model($this->scope . '/Model_dashboardpupr');
        $this->folderview = ($this->isglobal == "Y") ? "global/dashboardpupr" : $this->scope . "/dashboardpupr";
        $this->things = "Dashboardpupr";

        $this->master = array(
            "company_id" => COMPANY_ID,
            "iduser" => $this->session->userdata("iduser"),
            "scope" =>  $this->scope,
            "leveluser" => $this->session->userdata("level"),
            "idmenu" => $idmenu,
            "menuparent"=> $p["menuparent"] == "" ? $p["menu"] : $p["menuparent"], //khusus dashboardpupr
            "menu"=>$p["menuparent"] == "" ? "" : $p["menu"], //khusus dashboardpupr
            "yAdd" => isset($akses["add"]) ? $akses["add"] : "T",
            "yEdit" => isset($akses["edit"]) ? $akses["edit"] : "T",
            "yDelete" => isset($akses["delete"]) ? $akses["delete"] : "T",
            "yPrint" => isset($akses["print"]) ? $akses["print"] : "T",
            "controller" => $controller, // Nama Kontroller
            "id_form" => "formM7", // form input edit
            "tabel" => "m_dashboardpupr",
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
            "tampilkolom" => array("#","No Dashboardpupr", "Kategori","Nama Dashboardpupr","A/P","Action"),
            "base_url" => base_url(),
            "syarathapus" => array( //bisa beberapa tabel.
            ),
        );
        //load model

        $this->load->model("global/Model_dashboardpupr");

        //variable for model
        $this->tabel = "m_dashboardpupr a";
        $this->column_order = array( null, "a.nodashboardpupr");
        $this->column_search = array("a.dashboardpupr");
        $this->order = "concat(b.nokat,a.nodashboardpupr) asc";

//untuk select kolom nm = harus sama dengan nama kolom di base_tabel
        $this->ie_items = array(
            array("nm" => "idkat", "label" => "Kategori", "maxlength" => 100,
            "jns" => "selwithvalue", "readonly" => false,
            "base_kolom" => array("nokat","kategoridashboardpupr"),"base_tabel"=>"m_kategoridashboardpupr",
            "unik" => "T", "required" => "Y"),
           
            array("nm" => "nodashboardpupr", "label" => "No Dashboardpupr", "maxlength" => 2,
                "jns" => "number", "readonly" => false,
                "unik" => "T", "required" => "Y"),
                array("nm" => "dashboardpupr", "label" => "Nama Dashboardpupr", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "unik" => "T", "required" => "Y"),    

        );


    }

    function updateKelaminPekerja(){

      $dtperusahaan = $this->db->query("select * from m_perusahaan where isdeleted=0")->result_array();
      foreach($dtperusahaan as $dy){
        $idperusahaan = $dy["id"];
        $dt["wni_laki"]        = $dy["wni_laki"];
        $dt["wni_perempuan"]   = $dy["wni_perempuan"];
        $dt["wni_jml"]         = $dy["wni_jml"];

        $this->db->where("idperusahaan",$idperusahaan);
        $this->db->update("dataperusahaan",$dt);
      }
     

    }
    public function index()
    {
          /*

          # Cara Simpan JSON ke file  (Buat Folder json di root folder)a
            file_put_contents("json/armaster.json",json_encode($armaster));
          # Cara Panggil JSON 
            $armasterfromfile = json_decode(file_get_contents('json/armaster.json'), true); 
        
          */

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
            array("menuaktif" => $master["menuparent"],  //khusus dashboardpupr tampilkan
                  "submenuaktif" => $master["menu"],  //khusus dashboardpupr tampilkan
                  "judul" => $judul . ' | ' . $kopjudul)
        );

        $data['master'] = $this->master;
        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();
        $iduser         = $this->session->userdata("iduser");
        $user           = $this->db->query("select * from m_user where id='$iduser'")->row_array();
        $data["user"]   = $user;
        $data["namastore"] = $namastore;

        //Mulai Perhitungan
        $colors = array("#2c3e50","#8e44ad","#2980b9","#27ae60","#f1c40f","#e84118","#f1c40f","#2c3e50","#8e44ad");
        //hitung total perusahaan 
        $al  = $this->db->query("select count(*) as jml from m_perusahaan where isdeleted=0")->row_array();
        $jmlperusahaan = $al["jml"];
        $data["jmlperusahaan"] = convMoneyCustom($jmlperusahaan,0);
        $kat = $this->db->query("select b.ket as label,count(a.idkategoriperusahaan) as jml from m_perusahaan a 
                                 left join m_kategoriperusahaan b on a.idkategoriperusahaan=b.id where  a.isdeleted=0 group by a.idkategoriperusahaan
                                 ")->result_array();
        $ur = -1;
        $content = [];

        /* insert database chart_content = conten (restu) */
        //Masukkan ke table chart_content (hapus kemudian insert content) => sudah
        // $this->db->truncate('chart_content');
        foreach($kat as $k){
          $ur++;

          $isi = [];
          $isi["label"]   = $k["label"];
          $isi["value"]   = floatval($k["jml"]);
          $isi["color"]   = $colors["$ur"];

          $content[] = $isi;
          // sudah chart_content
          // $this->db->insert("chart_content", $isi);
          // print_r($isi);
        }
        /* insert database chart_content = conten (restu) */ 
        
        $data["content"] = $content; 
        
        //hitung total jumlah pekerja laki2 dan perempuan 
        //cek temp_id_request terakhir 
        //cek di dataperusahaan 

        $lx = $this->db->query("select * from t_requestdata where status='C' order by temp_id desc
                               limit 1 ");
        
        $data["persenEmailket"]  = "";                     
        $data["persenEmail"]  = "";                     
        $data["persen"]  = "";                     
        $data["persenket"]  = "";                     
        $data["kelamin"]  = "";                     
        $data["jmlpekerja"]  = "";   
        $data["armaster"]  = [];   
        $data["urkec"]  = [];   
        $data["arrmaster2"]  = [];   
        $data["dtkatperusahaan"]  = [];   
        
        
        if($lx->num_rows()>0){
         $l = $lx->row_array();
         $temp_idrequest = $l["temp_id"];

         $hitung = $this->db->query("select 
                                     sum(ifnull(wni_laki,0) + ifnull(wna_laki,0) + ifnull(wni_laki_disabilitas,0) ) as jmllaki,
                                     sum(ifnull(wni_perempuan,0) + ifnull(wna_perempuan,0) + ifnull(wni_perempuan_disabilitas,0)) as jmlperempuan 
                                     from dataperusahaan where temp_idrequest = $temp_idrequest 
                                     ")->row_array();   
 
         // echo $this->db->last_query();
         // masukkan ke tabel chart_kelamin
         $kelamin = [
                 [
                   "label"=>"Laki-Laki",
                   "value"=>floatval($hitung["jmllaki"]),
                   "color"=>"#2c3e50"
                 ],
                 [
                   "label"=>"Perempuan",
                   "value"=>floatval($hitung["jmlperempuan"]),
                   "color"=>"#fd79a8"
                 ],
         ];
         //jadikan tabel chart_value kolom jmlpekerja where id = 1
         $data["kelamin"] = $kelamin; 
 
         $jmlpekerja = floatval($hitung["jmllaki"]) + floatval($hitung["jmlperempuan"]);
         $data["jmlpekerja"] = convMoneyCustom($jmlpekerja,0);
         
         $jmlpekerja = $data["jmlpekerja"];
        
         //persentase update 
         $cy = $this->db->query("select sum(if(status='C',1,0)) as submit from dataperusahaan where isdeleted=0 and temp_idrequest=$temp_idrequest")->row_array();
         $sdhUpdate = $cy["submit"];
 
         //jadikan tabel chart_value kolom persen where id = 1
         $persen = ($sdhUpdate/$jmlperusahaan)*100;
 
         //jadikan tabel chart_value kolom persenket where id = 1
         $persenket = convMoneyCustom($sdhUpdate,0)." dari ".convMoneyCustom($jmlperusahaan,0);
         
         $data["persenket"] = $persenket;
         $data["persen"] = $persen;
 
         $cy = $this->db->query("select sum(if(length(email)>0,1,0)) as adamail from dataperusahaan where isdeleted=0 and temp_idrequest=$temp_idrequest")->row_array();
         $adaEmail = $cy["adamail"];
         $persenEmail = round(($adaEmail/$jmlperusahaan)*100);
        //  echo "ini persen email $persenEmail";
         $persenEmailket = convMoneyCustom($adaEmail,0)." dari ".convMoneyCustom($jmlperusahaan,0);
 
         //jadikan tabel chart_value kolom persenEmail where id = 1
         $data["persenEmail"] = $persenEmail;
            
 
        //jadikan tabel chart_value kolom persenEmailket where id = 1
         $data["persenEmailket"] = $persenEmailket;
        
         //order kecamatan berdasarkan jml perusahaan terbanyak
         $dtk = $this->db->query("select a.id,a.nama,ifnull(count(b.id),0) as jmlperusahaan from a_kecamatan a left join dataperusahaan b on a.id=b.idkecamatan
                                 where a.isdeleted=0 and b.isdeleted=0 and b.temp_idrequest=$temp_idrequest order by ifnull(count(b.id),0) desc")->result_array();
         
         //kategori perusahaan
         $dtk = $this->db->query("select * from a_kecamatan where isdeleted=0")->result_array();
         $kat = $this->db->query("select * from m_kategoriperusahaan where isdeleted=0")->result_array();
     
         $armaster = [];
         foreach($kat as $k){
           $idkategori = $k["id"];
           $name       = $k["ket"];
 
           //hitung jumlah di kecamatan masing2;
           $arrdetail = [];
           $arrdetail["name"] = $name;
           
             foreach($dtk as $d1){
                $idkecamatan = $d1["id"];
                //hitung jml 
                $jml = $this->db->query("select count(*) as jml from dataperusahaan a where temp_idrequest=$temp_idrequest and status='C' 
                                         and idkategoriperusahaan=$idkategori and idkecamatan=$idkecamatan ")->row_array();
                $arrdetail["data"][] = intval($jml["jml"]);         
             }
 
           $armaster[] = $arrdetail;
 
         }
 
         $urkec = [];
         foreach($dtk as $dt){
           $urkec[] = $dt["nama"];
          
         }
         
         $data["armaster"] = $armaster;
 
         //masukkan ke tabel  chart_urkec
         $data["urkec"] = $urkec;
 
         //kategori by gender
         $dtkatperusahaan = [];
        
         foreach($kat as $k){
           $idkategori = $k["id"];
           $name       = $k["ket"];
 
           $dtkatperusahaan[] = $name;
          
         }
 
         $kelamin = ["Laki","Perempuan"];
         
         $arrmaster2 = [];
         foreach($kelamin as $kk){
             $kel = $kk;
 
             $arrdetail2 = [];
             $arrdetail2["name"] = $kel;
 
             if($kel=="Laki"){
               foreach($kat as $k){
                 $idkategori = $k["id"];
                 $cek1 = $this->db->query("select 
                                    sum(ifnull(wni_laki,0) + ifnull(wna_laki,0) + ifnull(wni_laki_disabilitas,0) ) as jmllaki,
                                    sum(ifnull(wni_perempuan,0) + ifnull(wna_perempuan,0) + ifnull(wni_perempuan_disabilitas,0)) as jmlperempuan 
                                    from dataperusahaan where temp_idrequest = $temp_idrequest and idkategoriperusahaan=$idkategori")->row_array();
               
                 $arrdetail2["data"][] = intval($cek1["jmllaki"]);
               }
            }elseif($kel=="Perempuan"){
             foreach($kat as $k){
               $idkategori = $k["id"];
               $cek1 = $this->db->query("select 
                                  sum(ifnull(wni_laki,0) + ifnull(wna_laki,0) + ifnull(wni_laki_disabilitas,0) ) as jmllaki,
                                  sum(ifnull(wni_perempuan,0) + ifnull(wna_perempuan,0) + ifnull(wni_perempuan_disabilitas,0)) as jmlperempuan 
                                  from dataperusahaan where temp_idrequest = $temp_idrequest and idkategoriperusahaan=$idkategori")->row_array();
             
               $arrdetail2["data"][] = intval($cek1["jmlperempuan"]);
             }
          }
 
 
         $arrmaster2[] = $arrdetail2;
       }
         
 
         //masukkan ke Tabel
         $data["dtkatperusahaan"] = $dtkatperusahaan;
 
         //masukkan ke TAbel
         $data["arrmaster2"] = $arrmaster2;       
 
         file_put_contents("json/datahi.json",json_encode($data));

        }                       


        $data["csspagelevel"] = array(
                                    "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
                                    "assets/plugins/gritter/css/jquery.gritter.css",
                                    "assets/plugins/bootstrap-select/bootstrap-select.css",
                                    "assets/plugins/DataTables/media/css/dataTables.bootstrap.min.css",
                                    "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
                                    "assets/plugins/DataTables/extensions/Responsive/css/responsive.bootstrap.min.css",
                                    "assets/css/chart/asPieProgress.css",
                                    "assets/css/chart/jquery-gauge.css",
                                    "assets/css/chart/cmGauge.css",
                                    "assets/chart/jquery-plugin-circliful-master/css/jquery.circliful.css",
                                    "assets/chart/jquery-plugin-circliful-master/css/material-design-iconic-font.min.css",
                                   );
         $data["jspagelevel"]  = array(
                                    "assets/plugins/flot/jquery.flot.js",
                                    "assets/plugins/flot/jquery.flot.time.js",
                                    "assets/plugins/flot/jquery.flot.resize.js",
                                    "assets/plugins/flot/jquery.flot.pie.js",

                                    "assets/plugins/flot/jquery.flot.stack.js",
                                    "assets/plugins/flot/jquery.flot.crosshair.js",
                                    "assets/plugins/flot/jquery.flot.categories.js",
                                    "assets/plugins/bootstrap-sweetalert/sweetalert.min.js",
                                    "assets/plugins/bootstrap-select/bootstrap-select.min.js",
                                    "assets/plugins/DataTables/media/js/jquery.dataTables.js",
                                    "assets/plugins/DataTables/media/js/dataTables.bootstrap.min.js",
                                    "assets/plugins/jquery-datatables-checkboxes/js/dataTables.checkboxes.min.js",
                                    "assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js",
                                    "assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js",
                                    "assets/js/bootstrap-filestyle.min.js",
                                    "assets/js/number-divider.js",
                                    "gauge/gauge.min.js",
                                    "assets/plugins/raphael/raphael.min.js",
                                    "assets/plugins/morris.js/morris.min.js",
                                    "assets/chart/highcharts.js",
                                    "assets/js/chart/canvasjs.min.js",
                                    "assets/js/chart/jquery-asPieProgress.js",
                                    "assets/js/chart/jquery-gauge.min.js",
                                    "assets/js/chart/cmGauge.js",
                                    "assets/js/chart/d3.min.js",
                                    "assets/js/chart/d3pie.min.js",
                                    "assets/plugins/apexcharts/apexcharts.js",
                                    "assets/loading/loadingoverlay.min.js",
                                    "assets/chart/jquery-plugin-circliful-master/js/jquery.circliful.min.js",
                                    "assets/js/app/sevensmarts.js?version=".$this->lastversion,
                                    "assets/js/app/dashboard/chart" . $this->things . ".js?version=".$this->lastversion,
                                    "assets/js/app/firebase.js?version=".$this->lastversion,
                                   );
          $data["customscript"] = "Sevensmarts.init('".base_url()."');
                                   Dashboard.init('" . base_url() . "');
                                  ";                           
        
        $otority = cekOtority($this->scope);

        //Hitung Kategori PErusahaan 
        

        

        $this->load->view("global/header_dashboard",$data);

        if($otority){
            $this->load->view($this->folderview."/content");
            // $this->load->view('global/modalscope');
        }else{
            $this->load->view("global/forbidden");
        }  
        $this->load->view("global/footer");
        
    }
    public function index_old()
    {
          /*

          # Cara Simpan JSON ke file  (Buat Folder json di root folder)a
            file_put_contents("json/armaster.json",json_encode($armaster));
          # Cara Panggil JSON 
            $armasterfromfile = json_decode(file_get_contents('json/armaster.json'), true); 
        
          */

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
            array("menuaktif" => $master["menuparent"],  //khusus dashboardpupr tampilkan
                  "submenuaktif" => $master["menu"],  //khusus dashboardpupr tampilkan
                  "judul" => $judul . ' | ' . $kopjudul)
        );

        $data['master'] = $this->master;
        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();
        $iduser         = $this->session->userdata("iduser");
        $user           = $this->db->query("select * from m_user where id='$iduser'")->row_array();
        $data["user"]   = $user;
        $data["namastore"] = $namastore;

        //Mulai Perhitungan
        $colors = array("#2c3e50","#8e44ad","#2980b9","#27ae60","#f1c40f","#e84118","#f1c40f","#2c3e50","#8e44ad");
        //hitung total perusahaan 
        $al  = $this->db->query("select count(*) as jml from m_perusahaan where isdeleted=0")->row_array();
        $jmlperusahaan = $al["jml"];
        $data["jmlperusahaan"] = convMoneyCustom($jmlperusahaan,0);
        $kat = $this->db->query("select b.ket as label,count(a.idkategoriperusahaan) as jml from m_perusahaan a 
                                 left join m_kategoriperusahaan b on a.idkategoriperusahaan=b.id where  a.isdeleted=0 group by a.idkategoriperusahaan
                                 ")->result_array();
        $ur = -1;
        $content = [];

        /* insert database chart_content = conten (restu) */
        //Masukkan ke table chart_content (hapus kemudian insert content) => sudah
        // $this->db->truncate('chart_content');
        foreach($kat as $k){
          $ur++;

          $isi = [];
          $isi["label"]   = $k["label"];
          $isi["value"]   = floatval($k["jml"]);
          $isi["color"]   = $colors["$ur"];

          $content[] = $isi;
          // sudah chart_content
          // $this->db->insert("chart_content", $isi);
          // print_r($isi);
        }
        /* insert database chart_content = conten (restu) */ 
        
        $data["content"] = $content; 
        
        //hitung total jumlah pekerja laki2 dan perempuan 
        //cek temp_id_request terakhir 
        //cek di dataperusahaan 

        $lx = $this->db->query("select * from t_requestdata where status='C' order by temp_id desc
                               limit 1 ");
        
        $data["persenEmailket"]  = "";                     
        $data["persenEmail"]  = "";                     
        $data["persen"]  = "";                     
        $data["persenket"]  = "";                     
        $data["kelamin"]  = "";                     
        $data["jmlpekerja"]  = "";   
        $data["armaster"]  = [];   
        $data["urkec"]  = [];   
        $data["arrmaster2"]  = [];   
        $data["dtkatperusahaan"]  = [];   
        
        
        if($lx->num_rows()>0){
         $l = $lx->row_array();
         $temp_idrequest = $l["temp_id"];

         $hitung = $this->db->query("select 
                                     sum(ifnull(wni_laki,0) + ifnull(wna_laki,0) + ifnull(wni_laki_disabilitas,0) ) as jmllaki,
                                     sum(ifnull(wni_perempuan,0) + ifnull(wna_perempuan,0) + ifnull(wni_perempuan_disabilitas,0)) as jmlperempuan 
                                     from dataperusahaan where temp_idrequest = $temp_idrequest 
                                     ")->row_array();   
 
         // echo $this->db->last_query();
         // masukkan ke tabel chart_kelamin
         $kelamin = [
                 [
                   "label"=>"Laki-Laki",
                   "value"=>floatval($hitung["jmllaki"]),
                   "color"=>"#2c3e50"
                 ],
                 [
                   "label"=>"Perempuan",
                   "value"=>floatval($hitung["jmlperempuan"]),
                   "color"=>"#fd79a8"
                 ],
         ];
         //jadikan tabel chart_value kolom jmlpekerja where id = 1
         $data["kelamin"] = $kelamin; 
 
         $jmlpekerja = floatval($hitung["jmllaki"]) + floatval($hitung["jmlperempuan"]);
         $data["jmlpekerja"] = convMoneyCustom($jmlpekerja,0);
         
         $jmlpekerja = $data["jmlpekerja"];
        
         //persentase update 
         $cy = $this->db->query("select sum(if(status='C',1,0)) as submit from dataperusahaan where isdeleted=0 and temp_idrequest=$temp_idrequest")->row_array();
         $sdhUpdate = $cy["submit"];
 
         //jadikan tabel chart_value kolom persen where id = 1
         $persen = ($sdhUpdate/$jmlperusahaan)*100;
 
         //jadikan tabel chart_value kolom persenket where id = 1
         $persenket = convMoneyCustom($sdhUpdate,0)." dari ".convMoneyCustom($jmlperusahaan,0);
         
         $data["persenket"] = $persenket;
         $data["persen"] = $persen;
 
         $cy = $this->db->query("select sum(if(length(email)>0,1,0)) as adamail from dataperusahaan where isdeleted=0 and temp_idrequest=$temp_idrequest")->row_array();
         $adaEmail = $cy["adamail"];
         $persenEmail = round(($adaEmail/$jmlperusahaan)*100);
        //  echo "ini persen email $persenEmail";
         $persenEmailket = convMoneyCustom($adaEmail,0)." dari ".convMoneyCustom($jmlperusahaan,0);
 
         //jadikan tabel chart_value kolom persenEmail where id = 1
         $data["persenEmail"] = $persenEmail;
            
 
        //jadikan tabel chart_value kolom persenEmailket where id = 1
         $data["persenEmailket"] = $persenEmailket;
        
         //order kecamatan berdasarkan jml perusahaan terbanyak
         $dtk = $this->db->query("select a.id,a.nama,ifnull(count(b.id),0) as jmlperusahaan from a_kecamatan a left join dataperusahaan b on a.id=b.idkecamatan
                                 where a.isdeleted=0 and b.isdeleted=0 and b.temp_idrequest=$temp_idrequest order by ifnull(count(b.id),0) desc")->result_array();
         
         //kategori perusahaan
         $dtk = $this->db->query("select * from a_kecamatan where isdeleted=0")->result_array();
         $kat = $this->db->query("select * from m_kategoriperusahaan where isdeleted=0")->result_array();
     
         $armaster = [];
         foreach($kat as $k){
           $idkategori = $k["id"];
           $name       = $k["ket"];
 
           //hitung jumlah di kecamatan masing2;
           $arrdetail = [];
           $arrdetail["name"] = $name;
           
             foreach($dtk as $d1){
                $idkecamatan = $d1["id"];
                //hitung jml 
                $jml = $this->db->query("select count(*) as jml from dataperusahaan a where temp_idrequest=$temp_idrequest and status='C' 
                                         and idkategoriperusahaan=$idkategori and idkecamatan=$idkecamatan ")->row_array();
                $arrdetail["data"][] = intval($jml["jml"]);         
             }
 
           $armaster[] = $arrdetail;
 
         }
 
         $urkec = [];
         foreach($dtk as $dt){
           $urkec[] = $dt["nama"];
          
         }
         
         $data["armaster"] = $armaster;
 
         //masukkan ke tabel  chart_urkec
         $data["urkec"] = $urkec;
 
         //kategori by gender
         $dtkatperusahaan = [];
        
         foreach($kat as $k){
           $idkategori = $k["id"];
           $name       = $k["ket"];
 
           $dtkatperusahaan[] = $name;
          
         }
 
         $kelamin = ["Laki","Perempuan"];
         
         $arrmaster2 = [];
         foreach($kelamin as $kk){
             $kel = $kk;
 
             $arrdetail2 = [];
             $arrdetail2["name"] = $kel;
 
             if($kel=="Laki"){
               foreach($kat as $k){
                 $idkategori = $k["id"];
                 $cek1 = $this->db->query("select 
                                    sum(ifnull(wni_laki,0) + ifnull(wna_laki,0) + ifnull(wni_laki_disabilitas,0) ) as jmllaki,
                                    sum(ifnull(wni_perempuan,0) + ifnull(wna_perempuan,0) + ifnull(wni_perempuan_disabilitas,0)) as jmlperempuan 
                                    from dataperusahaan where temp_idrequest = $temp_idrequest and idkategoriperusahaan=$idkategori")->row_array();
               
                 $arrdetail2["data"][] = intval($cek1["jmllaki"]);
               }
            }elseif($kel=="Perempuan"){
             foreach($kat as $k){
               $idkategori = $k["id"];
               $cek1 = $this->db->query("select 
                                  sum(ifnull(wni_laki,0) + ifnull(wna_laki,0) + ifnull(wni_laki_disabilitas,0) ) as jmllaki,
                                  sum(ifnull(wni_perempuan,0) + ifnull(wna_perempuan,0) + ifnull(wni_perempuan_disabilitas,0)) as jmlperempuan 
                                  from dataperusahaan where temp_idrequest = $temp_idrequest and idkategoriperusahaan=$idkategori")->row_array();
             
               $arrdetail2["data"][] = intval($cek1["jmlperempuan"]);
             }
          }
 
 
         $arrmaster2[] = $arrdetail2;
       }
         
 
         //masukkan ke Tabel
         $data["dtkatperusahaan"] = $dtkatperusahaan;
 
         //masukkan ke TAbel
         $data["arrmaster2"] = $arrmaster2;       
 
         file_put_contents("json/datahi.json",json_encode($data));

        }                       


        $data["csspagelevel"] = array(
                                    "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
                                    "assets/plugins/gritter/css/jquery.gritter.css",
                                    "assets/plugins/bootstrap-select/bootstrap-select.css",
                                    "assets/plugins/DataTables/media/css/dataTables.bootstrap.min.css",
                                    "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
                                    "assets/plugins/DataTables/extensions/Responsive/css/responsive.bootstrap.min.css",
                                    "assets/css/chart/asPieProgress.css",
                                    "assets/css/chart/jquery-gauge.css",
                                    "assets/css/chart/cmGauge.css",
                                    "assets/chart/jquery-plugin-circliful-master/css/jquery.circliful.css",
                                    "assets/chart/jquery-plugin-circliful-master/css/material-design-iconic-font.min.css",
                                   );
         $data["jspagelevel"]  = array(
                                    "assets/plugins/flot/jquery.flot.js",
                                    "assets/plugins/flot/jquery.flot.time.js",
                                    "assets/plugins/flot/jquery.flot.resize.js",
                                    "assets/plugins/flot/jquery.flot.pie.js",

                                    "assets/plugins/flot/jquery.flot.stack.js",
                                    "assets/plugins/flot/jquery.flot.crosshair.js",
                                    "assets/plugins/flot/jquery.flot.categories.js",
                                    "assets/plugins/bootstrap-sweetalert/sweetalert.min.js",
                                    "assets/plugins/bootstrap-select/bootstrap-select.min.js",
                                    "assets/plugins/DataTables/media/js/jquery.dataTables.js",
                                    "assets/plugins/DataTables/media/js/dataTables.bootstrap.min.js",
                                    "assets/plugins/jquery-datatables-checkboxes/js/dataTables.checkboxes.min.js",
                                    "assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js",
                                    "assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js",
                                    "assets/js/bootstrap-filestyle.min.js",
                                    "assets/js/number-divider.js",
                                    "gauge/gauge.min.js",
                                    "assets/plugins/raphael/raphael.min.js",
                                    "assets/plugins/morris.js/morris.min.js",
                                    "assets/chart/highcharts.js",
                                    "assets/js/chart/canvasjs.min.js",
                                    "assets/js/chart/jquery-asPieProgress.js",
                                    "assets/js/chart/jquery-gauge.min.js",
                                    "assets/js/chart/cmGauge.js",
                                    "assets/js/chart/d3.min.js",
                                    "assets/js/chart/d3pie.min.js",
                                    "assets/plugins/apexcharts/apexcharts.js",
                                    "assets/loading/loadingoverlay.min.js",
                                    "assets/chart/jquery-plugin-circliful-master/js/jquery.circliful.min.js",
                                    "assets/js/app/sevensmarts.js?version=".$this->lastversion,
                                    "assets/js/app/firebase.js?version=".$this->lastversion,
                                   );
          $data["customscript"] = "Sevensmarts.init('".base_url()."');
                                  
                                  ";                           
        
        $otority = cekOtority($this->scope);

        //Hitung Kategori PErusahaan 
        

        

        $this->load->view("global/header_dashboard",$data);

        if($otority){
            $this->load->view($this->folderview."/content");
            // $this->load->view('global/modalscope');
        }else{
            $this->load->view("global/forbidden");
        }  
        // $this->load->view("global/footer");
        
    }


    
    public function ajax_list()
    {
        $tabel = $this->tabel;
        $column_order = $this->column_order;
        $column_search = $this->column_search;
        $order = $this->order;
        $this->Model_dashboardpupr->set_variable($tabel, $column_order, $column_search, $order);
        $list = $this->Model_dashboardpupr->get_datatables();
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
            $row[] = $dt->kategoridashboardpupr;
            $row[] = $dt->dashboardpupr;
            $row[] = $dt->kat;
            $row[] = "<div class='btn-group' >
                      <button $edtdis data-id='$id' data-toggle='tooltip' title='Edit'
                       class='btn btn-primary btn-xs $edtbtn'>
                        <i class='fa fa-edit fa-md'></i>
                      </button>
                      <button $hpsdis data-item='$dt->dashboardpupr' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                       class='btn btn-danger btn-xs $hpsbtn'>
                        <i class='fa fa-trash fa-md'></i>
                      </button>
                     </div>";

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_dashboardpupr->count_all(),
            "recordsFiltered" => $this->Model_dashboardpupr->count_filtered(),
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

    public function createChart()
    {
        $id = $this->input->post("id");
        $group = $this->input->post("group");
        $data = [];

        if($group=="dinas"){
            $dinas = "DPUPR PROVINSI BANTEN";
            $unit  = "";
            $program = "";
            $kegiatan = ""; 
        }elseif($group=="unit"){
            $dinas = "DPUPR PROVINSI BANTEN";
            $unit  = getInfoAnggaran($group,$id,"concat(kode,' - ',nama)");
            $program = "";
            $kegiatan = ""; 

        }elseif($group=="program"){
            $dinas    = "DPUPR PROVINSI BANTEN";
            $idunit   = getParentInduk($id);
            $unit     = getInfoAnggaran("unit",$idunit,"concat(kode,' - ',nama)");
            $program  = getInfoAnggaran($group,$id,"concat(kode,' - ',nama)");
            $kegiatan = ""; 

        }elseif($group=="kegiatan"){
            $dinas = "DPUPR PROVINSI BANTEN";

            $idprogram = getParentProgram($id);
            $idunit    = getParentInduk($idprogram);
            $unit      = getInfoAnggaran("unit",$idunit,"concat(kode,' - ',nama)");
            $program   = getInfoAnggaran("program",$idprogram,"concat(kode,' - ',nama)");
            $kegiatan  = getInfoAnggaran($group,$id,"concat(kode,' - ',nama)");; 

        }

        //lakukan perhitungan masing2 group/sebagai parent
        /*
          1. Dinas => Unit-unit
          2. Unit  => Program-program
          3. Program => Kegiatan-Kegiatan
          4. Kegiatan => Sub Kegiatan 

          tampilkan Informasi Judul 
           Dinas : 
           Unit  : 
           Program :
           Kegiatan : 

           Total Anggaran :
           Total Realisasi Fisik
           Total Realisasi Keuangan Nominal dan Uang(%)

        */
        //tampilkan bar anak dari parent
        //tampilkan tabel!! 

        


        return $this->load->view($this->folderview . '/createchart', $data);
    }
    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $data['hasil'] = $this->Model_dashboardpupr->saveM7($master, $items);
        return $this->load->view($this->folderview . '/confirm', $data);
    }

    public function hpsM7()
    {
        $master = $this->master;
        $tabelmaster = $master['tabel'];
        $syarathapus = $master['syarathapus'];
        $id = $this->input->post("id");
        $data['hasil'] = $this->Model_dashboardpupr->hpsM7($tabelmaster, $syarathapus, $id);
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
