<?php
defined('BASEPATH') or exit('No direct script access allowed');

class perusahaanupdate extends CI_Controller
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
        $this->scope = "hq";
        $this->lastversion = getLastVersion(); 
        $this->isglobal = "T";
        ($this->isglobal == "Y") ? $this->load->model('global/Model_perusahaanupdate') : $this->load->model($this->scope . '/Model_perusahaanupdate');
        $this->folderview = ($this->isglobal == "Y") ? "global/perusahaanupdate" : $this->scope . "/perusahaanupdate";
        $this->things = "Perusahaanupdate";
        $this->master = array(
            "company_id" => COMPANY_ID,
            "temp_id_tabel" => 2575,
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
            "id_formwizard" => "formMWizard", // form input edit
            "tabel" => "rekapdataperusahaan",  // Master nya... 
            "tabeldet" => "dataperusahaan",
            "save_master" => "savemaster",
            "save_detail" => "savedetail",
            "idTabel" => "data-table", // id tabel,
            "idTabelDet" => "data-tabledet", // id tabel,
            "id_name" => "idM7", // id data per row
            "tampilkolom" => array("#", "Action","Perusahaan","Kirim Email","Email","Judul", "Status","Last Modified"),
            "tampilkolomdet" => array("#", "Action","" ,"Nama Perusahaan","Email","Terkirim","Open Link","User"),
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
            "con_saveWizard" => "saveM7Wizard",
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
        $this->tabel = "rekapdataperusahaan a";
        $this->tabelDet = "dataperusahaan a";

        $this->column_order = array(null, null, "a.nobukti","a.ket");
        $this->column_search = array("b.nama");
        // $this->order = array("a.created" => "desc");

        $this->column_orderDet = array(null, null);
        $this->column_searchDet = array("b.nama");
        $this->orderDet = array("a.created" => "desc");

//untuk select kolom nm = harus sama dengan nama kolom di base_tabel
        //"tampilkolom" => array("#","Action" ,"Kode","Nama","Merk","Kelompok","Jenis","PPN"),
      

        $this->ie_master = array(
            array("nm" => "judul", "label" => "Judul", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
            array("nm" => "deskripsi", "label" => "Deskripsi", "maxlength" => 500,
                "jns" => "textarea", "readonly" => false,"customdata"=> array("deskripsi"=>"Untuk Menyebut Nama Perusahaan dalam deskripsi. ketik <b>#namaperusahaan</b> "),
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
            array("nm" => "dari", "label" => "Dari", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
            array("nm" => "bidang", "label" => "Bidang", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
            array("nm" => "notelp_pic", "label" => "No Telp PIC Dinas", "maxlength" => 100,
                "jns" => "text", "readonly" => false,
                "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
                "unik" => "T", "required" => "Y"),
        );

        $this->ie_detail = array(
            array("nm" => "idkategori", "label" => "Kategori", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" =>   "select id,concat(kode,' - ',kategori) as nama from m_kategoribarang where isdeleted=0 and kode<>'05' order by kode asc",
                "base_kolom" => "nama", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "Y"),
            array("nm" => "idtype", "label" => "Type", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" =>   "select id,concat(urut,' - ',type) as nama from m_typebarang where isdeleted=99 order by urut asc",
                "base_kolom" => "nama", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "Y"), 
            array("nm" => "ytopsional", "label" => "Barang Dapat diubah saat penjualan", "maxlength" => 100,
                "jns" => "checkbox", "readonly" => false,
                "customquery" =>   "select id,concat(kode,' - ',type) as nama from m_typebarang where isdeleted=99 order by urut asc",
                "base_kolom" => "nama", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "T"),        
            array("nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" =>   "select id,concat(urut,' - ',type) as nama from m_typebarang where isdeleted=99 order by urut asc",
                "base_kolom" => "nama", "base_tabel" => "m_yt",
                "unik" => "T", "required" => "T"), 
                 
            array("nm" => "qty", "label" => "Qty", "maxlength" => 13,
                "jns" => "formatmoney", "readonly" => false,
                "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                "unik" => "T", "required" => "Y"),

            array("nm" => "harga", "label" => "Harga Jual", "maxlength" => 20,
                "jns" => "formatmoney", "readonly" => false,
                "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                "unik" => "T", "required" => "Y"),    
        );
    }


    public function hapusdetailcentang(){

        $data = $_POST;
        $itemhapus = $data["id"];
        foreach($itemhapus as $i){
            $now = date("Y-m-d H:i:s");

            $master = $this->master;
            $tabeldetail = $this->tabelDet;
            $cek = $this->db->query("select temp_id from $tabeldetail where id='$i'")->row_array();
            $tabelmaster = $this->tabel;
            $controller  = $master["controller"];
            $syarathapus = $master['syarathapusDet'];
            $id          = $i;
            $temp_id     = $cek["temp_id"];
            $hasil =   $this->Model_perusahaanupdate->hapusdetail($tabeldetail,$tabelmaster, $syarathapus, $id, $temp_id,$controller);

        }

        // $hasil = array("Sukses"=>"Y","Pesan"=>"Hapus Selected Berhasil");
            $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
        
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

    

    public function saveM7Wizard()
    {
        // $master = $this->master;
        // $items = $this->ie_items;

        $master =  $this->master;
        

        $temp_id_tabel = $master["temp_id_tabel"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
    
        $master["idperusahaan"] = $this->session->userdata("idperusahaan");

        $master["act"] = "edit";

        $temp_id_tabel = $this->master["temp_id_tabel"];
        $mode          = $this->uri->segment(4);
                                            //disetting all
        $ie_item = getIEItem($temp_id_tabel,"all",3); 


        $hasil = $this->Model_perusahaanupdate->saveM7Wizard($master, $ie_item,$mode);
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
         
        $dtbukti = $this->db->query("select * from t_perusahaanupdate where temp_id=$temp_id")->row_array();
        $nobuktibeli = $dtbukti["nobukti"];
       // echo $nobukti;
        $pj           = strlen($nobuktibeli);
        $potong       = substr($nobuktibeli,2,$pj);
        $nobuktiretur = "RB".$potong;
        if($nobuktiretur==$nobuktibeli){
            $nobuktiretur = $nobuktibeli."-1";
        }
        $new_temp_id  = "";
        

        $cek = $this->db->query("select * from t_returperusahaanupdate where isdeleted=0 and status='O'")->num_rows();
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
            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from t_perusahaanupdate where isdeleted=0")->row_array();
            $dtmasterduplikat["num"]        = $k["maxnum"]; //nnati tidak perlu diubah
            $dtmasterduplikat["useri"]      = $this->session->userdata("username"); 

            $this->db->set('id', 'UUID()', FALSE);
            $this->db->insert("t_returperusahaanupdate",$dtmasterduplikat);

            $detail = $this->db->query("select * from t_perusahaanupdatedet where temp_id=$temp_id")->result_array();
            foreach($detail as $d){
                unset($d["temp_id"]);
                unset($d["created"]);
                unset($d["deleted"]);
                unset($d["id"]);
                $d["temp_id"] = $new_temp_id;
                $d["created"] = date("Y-m-d H:i:s");
                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("t_returperusahaanupdatedet",$d);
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

    public function savemaster()
    {
        $master        = $this->master;
        $items         = $this->ie_master;
        $mode          = $this->uri->segment(4);
        $hasil         = $this->Model_perusahaanupdate->savemaster($master, $items,$mode);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
    }


    public function savedetail()
    {

        $master        = $this->master;
        $items         = $this->ie_detail;
        $hasil         = $this->Model_perusahaanupdate->savedetail($master, $items);
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));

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

        

        $temp_id = $this->uri->segment(4);
        $yu = $this->db->query("select temp_idrequest,idperusahaan from rekapdataperusahaan where temp_id=$temp_id")->row_array();
        $temp_idrequest = $yu["temp_idrequest"];
        $yu2 = $this->db->query("select judul from t_requestdata where temp_id=$temp_idrequest")->row_array();
        $judultahapan = $yu2["judul"];
        $data["judultahapan"] = $judultahapan;
        $master["temp_id"] = $temp_id;
        $data["temp_id"] = $temp_id;
        $data["temp_idrequest"] = $temp_idrequest;

        $master["identitasdata"] = $yu["idperusahaan"]; //$this->session->userdata("idperusahaan");
        $master["kolomidentitas"] = "idperusahaan"; //$this->session->userdata("idperusahaan");
        $data["idperusahaan"] = $yu["idperusahaan"]; //$this->session->userdata("idperusahaan");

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
         
        /* setting tanpa validasi
        $('#wizard').smartWizard({ 
            selected: 0, 
            theme: 'default',
            transitionEffect:'',
            transitionSpeed: 0,
            useURLhash: false,
            showStepURLhash: false,
            enableAllSteps  :   true,
            anchorSettings: {
                anchorClickable: true, // Enable/Disable anchor navigation
                enableAllAnchors: true, // Activates all anchors clickable all times
                markDoneStep: false, // Add done state on navigation
                markAllPreviousStepsAsDone: true, // When a step selected by url hash, all previous steps are marked done
                removeDoneStepOnNavigateBack: true, // While navigate back done step after active step will be cleared
                enableAnchorOnDoneStep: true // Enable/Disable the done steps navigation
            },
            toolbarSettings: {
                toolbarPosition: 'bottom'
            }
        });


        */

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
            $idlevel = getIdLevel("ADMIN PERUSAHAAN");
            $idlevelsession = $this->session->userdata("idlevel");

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
        $potonganperusahaanupdate = valtodb("moneyjava",$this->input->post("potongan"));
        $temp_id     = $this->input->post("temp_id");
        $tabel       = $this->master["tabeldet"];
        $tabelmaster = $this->master["tabel"];
        
        $su          = $this->db->query("select ifnull(sum(total),0) as total from $tabel where temp_id=$temp_id and isdeleted=0")->row_array();
        $sa          = $this->db->query("select ifnull(potonganperusahaanupdate,0) as potonganperusahaanupdate from $tabelmaster where temp_id=$temp_id and isdeleted=0")->row_array();
        
        $total       = $su["total"];
      //  $potonganperusahaanupdate = $sa["potonganperusahaanupdate"];
        $grandtotal = $total-$potonganperusahaanupdate;
        $pajak = 0;
        if($ytpajak=="Y"){
            $pajak = $grandtotal * (10/100);
        }

        $grandakhir = $grandtotal + $pajak; 
        $new["total"] = $total;
        $new["potonganperusahaanupdate"] = $potonganperusahaanupdate;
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
                                                        "potonganperusahaanupdate" => convMoney($potonganperusahaanupdate),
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

   
    function cetakpreview(){
        $temp_id = $this->uri->segment(4);
        // $master = $this->db->query("select a.*,concat(b.kode,' - ',b.nama) as suplier
        //                            from t_perusahaanupdate a 
        //                            left join m_suplier b 
        //                            on a.idsuplier = b.id
        //                            left join divisi c 
        //                            on a.iddivisi = c.id
        //                            where a.temp_id=$temp_id ")->row_array();

        // $detail = $this->db->query("select a.*,b.satuan,c.kode as kode,c.nama as namabarang,concat(c.kode,' - ',c.nama) as barang from 
        //                             t_perusahaanupdatedet a
        //                             left join m_satuanbarang b on a.idsatuan = b.id
        //                             left join m_barang c on a.idbarang=c.id
        //                             where temp_id=$temp_id and a.isdeleted=0 order by a.created asc");
        // $idt     = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'");
        // $data["record"] = $master;
        // $data["detail"] = $detail->result_array();
        // $data["idt"] = $idt->row_array();
        // $iddivisi = $master["iddivisi"];//$this->session->userdata("idcabang");
        // $data["terbilang"] = terbilang($master["grandtotal"]);
        // $data["divisi"] = $this->db->query("select * from divisi where id='$iddivisi'")->row_array();
        $master                     = $this->master;
        $data["tabelmaster"]        = "t_buatform";
        $data["tabelrow"]           = "t_buatformdet";
        $data["tabelrowdetail"]     = "t_buatformdetrow";
        $data["tabelmasterinput"]   = "rekapdataperusahaan";
        $data["tabeldetailinput"]   = "dataperusahaan";
        $data["temp_id_tabel"]      = $master["temp_id_tabel"];
        
        $data["status"]       = valTabel("rekapdataperusahaan","status","temp_id",$temp_id);
        $data["idperusahaan"]       = valTabel("rekapdataperusahaan","idperusahaan","temp_id",$temp_id);
        $data["temp_id"]            = $temp_id;
        $data["temp_id_tabel"]      = $master["temp_id_tabel"];//temp_id;
        //dataperusahaan 
        
        return $this->load->view($this->folderview . '/cetakpreview',$data);
    }

    public function ajax_list()
    {
        $tabel = $this->tabel;
        $column_order = $this->column_order;
        $column_search = $this->column_search;
        $order = $this->order;
        $this->Model_perusahaanupdate->set_variable($tabel, $column_order, $column_search, $order);
        $list = $this->Model_perusahaanupdate->get_datatables();
        // echo $this->db->last_query();
        $data = array();
        $no     = $_POST['start'];
        $master = $this->master;
        $edtbtntransaksi = $master['edtbtntransaksi'];
        $edtdis =   $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn =   $master['hpsbtn'];
        $hpsdis =   $master["yDelete"] == "T" ? "disabled" : "";
        $printdis = $master["yPrint"] == "T" ? "disabled" : "";

        

        // "tampilkolom" => array("#", "Action","Perusahaan","Tanggal Kirim Email","Judul", "Status","Last Modified"),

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

            if($status=="O"){
                $btnstatus = "<button class='btn btn-danger btn-xs'>BELUM UPDATE</button>";
            }elseif($status=="I"){
                $btnstatus = "<button class='btn btn-warning btn-xs'>DRAFT</button>";
            }elseif($status=="C"){
                $btnstatus = "<button class='btn btn-success btn-xs'>SUBMIT</button>";
            }

            $action = "<div class='btn-group' >
                            <button $edtdis data-temp_id='$temp_id' data-id='$id' data-toggle='tooltip' title='Edit'
                                class='btn btn-primary btn-xs $edtbtntransaksi'>
                                <i class='fa fa-edit fa-md'></i>
                        </div>";

            //            "tampilkolom" => array("#", "Action","Tanggal","Tanggal Kirim Email","Judul", "Jml Perusahaan"),
         
            $row[] = $no;
            $row[] = $action;

            $row[] = $dt->namaperusahaan;
            $row[] = $dt->tglkirimemail;
            $row[] = $dt->email;
            $row[] = $dt->judul;
            $row[] = $btnstatus;
            $row[] = $dt->last_modified;

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_perusahaanupdate->count_all(),
            "recordsFiltered" => $this->Model_perusahaanupdate->count_filtered(),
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
        $this->Model_perusahaanupdate->set_variableDet($tabelDet, $column_orderDet, $column_searchDet, $orderDet,$temp_id);
        $list = $this->Model_perusahaanupdate->get_datatablesDet();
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
                        <button $edtdis data-id='$id' data-toggle='tooltip' title='Edit'
                        class='btn btn-primary btn-xs editdetail' >
                        <i class='fa fa-edit fa-md'></i>
                        </button>

                        <button $hpsdis data-temp_id='$temp_id' data-item='' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                        class='btn btn-danger btn-xs hapusdetail'>
                        <i class='fa fa-trash fa-md'></i>
                        </button>
                    
                    </div>";
            $row = array();
       // "tampilkolomdet" => array("#", "Action","" ,"Nama Perusahaan","Email","Terkirim","Open Link","User"),
            $row[] = $no;
            $row[] = $action;
            $row[] = $dt->idperusahaan;
            $row[] = $dt->namaperusahaan;
            $row[] = $dt->email;
            if($dt->status=="O"){
                $status = "<button class='btn btn-danger'>Pending</button>";
            }elseif($dt->status=="C"){
                $status = "<button class='btn btn-success'>Pending</button>";
            }
            $row[] = $status;
            $row[] = $dt->statusbukalink;
            $row[] = "";

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_perusahaanupdate->count_allDet(),
            "recordsFiltered" => $this->Model_perusahaanupdate->count_filteredDet(),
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

        $hasil = $this->Model_perusahaanupdate->savehargabeli();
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
        $data["rec"] = $this->db->query("select * from m_perusahaanupdate where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/setsuplier', $data);
    }

    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_perusahaanupdate->saveM7($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_perusahaanupdate->saveAkses();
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
        $hasil = $this->Model_perusahaanupdate->hpsM7($tabelmaster, $syarathapus, $id);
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
        $hasil= $this->Model_perusahaanupdate->hapusdetail($tabeldetail,$tabelmaster, $syarathapus, $id, $temp_id,$controller);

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
                    $perusahaanupdate = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($perusahaanupdate);
                    if ($banyak == 7) {

                        $type = str_replace("\"", "", $perusahaanupdate[2]);
                        $merk = str_replace("\"", "", $perusahaanupdate[3]);
                        $satuan = str_replace("\"", "", $perusahaanupdate[4]);
                        $kategori = str_replace("\"", "", $perusahaanupdate[5]);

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
                    $perusahaanupdate = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($perusahaanupdate);
                    if ($banyak == 7) {
                        // 0           1,       2        3        4       5          6
                        //"PART_NO","NM_BRG","TY_BRG","MR_BRG","SATUAN","KT_BRG","JML_STOK"
                        $kode = str_replace("\"", "", $perusahaanupdate[0]);
                        $nama = str_replace("\"", "", $perusahaanupdate[1]);
                        $new["kode"] = $kode;
                        $new["nama"] = $nama;
                        $new["useri"] = $this->session->userdata("username");
                        $new["created"] = date("Y-m-d H:i:s");
                        $new["ytupload"] = "Y";
                        $new["isdeleted"] = 0;

                        $type = str_replace("\"", "", $perusahaanupdate[2]);
                        $merk = str_replace("\"", "", $perusahaanupdate[3]);
                        $satuan = str_replace("\"", "", $perusahaanupdate[4]);
                        $kategori = str_replace("\"", "", $perusahaanupdate[5]);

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
                                $this->db->insert("m_perusahaanupdate", $new);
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
