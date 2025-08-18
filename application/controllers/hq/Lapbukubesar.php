<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lapbukubesar extends CI_Controller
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
    public $query;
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
        $this->isglobal = "T";
        $this->load->model($this->scope.'/Model_lapbukubesar');
      //  $this->load->model('global/Model_lapbukubesar');
      //  $this->folderview = "lapbukubesar";
        $this->folderview = ($this->isglobal=="Y") ? "global/lapbukubesar" : $this->scope."/lapbukubesar";
        $this->things = "Lapbukubesar";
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
            "tampilkolom" => array("#","Kode","Nama","Kategori","Type","Merk","Satuan","Kelompok","Awal","Masuk","Keluar","Akhir"),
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

        $this->query = "SELECT a.*,b.name,e.akunnya  FROM det_bukubesar a LEFT JOIN
        divisi b ON a.iddivisi=b.id
        LEFT JOIN m_akun d
        ON a.idakun = d.id
        LEFT JOIN (
        SELECT a.id,CONCAT(c.nokat,b.urut,'.',a.noakun,' - ',a.akun) AS akunnya,
        e.ap AS ap,b.nama,c.kategoriakun
        FROM m_akun a LEFT JOIN m_urutbb b ON a.idurut=b.id
        LEFT JOIN m_kategoribb c ON b.idkat=c.id
        LEFT JOIN m_ap e ON c.idap=e.id WHERE a.isdeleted=0

        ) e ON d.id=e.id";

        //variable for model
        $this->tabel = "m_barang a";
        $this->column_order = array( null, null,"a.kode","a.nama","f.type","c.merk","g.satuan","h.kategori","d.kelompokbarang","");
        $this->column_search = array("a.kode","a.nama","f.type","c.merk","g.satuan","h.kategori","d.kelompokbarang");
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
                "customquery" => "select id,kelompoklapbukubesar from m_kelompoklapbukubesar where isdeleted=0",
                "base_kolom" => "kelompoklapbukubesar","base_tabel"=>"m_merklapbukubesar",
                "unik" => "T", "required" => "Y"),   

                array("nm" => "idtype", "label" => "Type", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki 
                                 from 
                                 m_typelapbukubesar a 
                                 left join m_kategorilapbukubesar b 
                                 on a.idkategori=b.id 
                                 where a.isdeleted=0",
                "base_kolom" => "iki","base_tabel"=>"",
                "unik" => "T", "required" => "Y"), 
                
                
                array("nm" => "idmerk", "label" => "Merk", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,merk from m_merklapbukubesar where isdeleted=0",
                "base_kolom" => "merk","base_tabel"=>"m_merklapbukubesar",
                "unik" => "T", "required" => "Y"),    

                array("nm" => "idsatuan", "label" => "Satuan", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,satuan from m_satuanlapbukubesar where isdeleted=0",
                "base_kolom" => "satuan","base_tabel"=>"m_merklapbukubesar",
                "unik" => "T", "required" => "Y"), 

                /*
                array("nm" => "idkategori", "label" => "Kategori", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,kategori from m_kategorilapbukubesar where isdeleted=0",
                "base_kolom" => "kategori","base_tabel"=>"m_merklapbukubesar",
                "unik" => "T", "required" => "Y"), 
                */


               
               /*
                array("nm" => "idsuplier", "label" => "Suplier", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,nama from m_suplier where isdeleted=0",
                "base_kolom" => "nama","base_tabel"=>"m_merklapbukubesar",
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
                                        "assets/plugins/moment/moment.min.js",
                                        "assets/plugins/moment/moment-with-locales.min.js",
                                        "assets/js/daterangepicker.js",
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

         $scriptTgl = "
            $(function() {
            moment.locale('id');
            var start = moment().subtract(30, 'days'); // moment().startOf('month');
            var end = moment();
        
            function cb(start, end) {
                $('#reportrange span').html(start.format('D MMMM, YYYY') + ' - ' + end.format('D MMMM, YYYY'));
            }

            $('#reportrange').daterangepicker({
                startDate: start,
                endDate: end,
                ranges: {
                    'Hari Ini': [moment(), moment()],
                    //   'Kemarin': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    //   '7 Hari Terakhir': [moment().subtract(6, 'days'), moment()],
                    //    '30 Hari Terakhir': [moment().subtract(29, 'days'), moment()],
                    'Bulan ini': [moment().startOf('month'), moment().endOf('month')],
                    'Bulan Kemarin': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1,
                        'month').endOf('month')]
                },
                'locale': {
                    'format': 'DD-MM-YYYY',
                    'separator': ' - ',
                    'applyLabel': 'OK',
                    'cancelLabel': 'Batal',
                    'fromLabel': 'Dari',
                    'toLabel': 'Sampai',
                    'customRangeLabel': 'Custom',
                    'daysOfWeek': [
                        'Mg',
                        'Sn',
                        'Sl',
                        'Rb',
                        'Km',
                        'Jm',
                        'Sa'
                    ],
                    'monthNames': [
                        'Januari',
                        'Februari',
                        'Maret',
                        'April',
                        'Mei',
                        'Juni',
                        'Juli',
                        'Augustus',
                        'September',
                        'Oktober',
                        'November',
                        'Desember'
                    ],
                    'firstDay': 1
                }
            }, cb);
            cb(start, end);
        });";
         $data["scripttgl"] = $scriptTgl;
         $judul = "Laporan Buku Besar Tanggal ".date("d m Y");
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

    public function printData()
    {

        //jika digunakan terus menerus lebih baik load ini ditaruh di auto load
        $this->load->library("Excel/PHPExcel");
        //membuat objek PHPExcel
        //  $objPHPExcel = new PHPExcel();
        $fileType = 'Excel2007';
        $fileName = 'excel/Lapbukubesar.xlsx';

        // Read the file
        $objReader = PHPExcel_IOFactory::createReader($fileType);
        $objPHPExcel = $objReader->load($fileName);

        $jamcetak = date('d-m-Y H:i:s');
        $user = $this->session->userdata("username");
        $ketcetak = $jamcetak . ' - ' . $user;

        $tglawal  = $this->input->post("tglawal");
        $tglakhir = $this->input->post("tglakhir");
        $iddivisi = $this->input->post("iddivisi");
        $idakun   = $this->input->post("idakun");


        $ktgl      = "where a.tglposting between '$tglawal' and '$tglakhir' ";
        $kcabang   = ($iddivisi!="ALL") ? " and a.iddivisi=$iddivisi " : " ";
        $kakun     = ($idakun!="ALL") ? "and a.idakun=$idakun " : " ";
        $kondisi   = ($iddivisi=="1") ? $ktgl.$kcabang.$kakun : $ktgl.$kakun;


        $query = $this->query . " " . $kondisi;


        $periode = tglXIndonesia($tglawal) . " s/d " . tglXIndonesia($tglakhir);
        

       

        $dtcell = array();

        $das = $this->db->query($query);
        $no = 0;
        $totdb = 0;
        $totkr = 0;
        foreach ($das->result() as $d) {
            $dk = $d->dk;
            if ($dk == "1") {
                $debet = $d->nominal;
                $kredit = 0;
                $totdb += $d->nominal;
            } else {
                $debet = 0;
                $kredit = $d->nominal;
                $totkr += $d->nominal;
            }

          

            $no++;
            $n["nomor"] = $no;
            $n["tgl"] = tglXIndonesia($d->tglposting);
            $n["nobukti"] = $d->nobukti;
            $n["akun"] = $d->akunnya;
            $n["cabang"] = $d->name;
            $n["debet"] = $debet;
            $n["kredit"] = $kredit;
            $n["user"] = $d->user;
            $n["uraian"] = $d->uraian;
            array_push($dtcell, $n);

        }

        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A2', "Periode ".$periode)
            ->setCellValue('A3', "#tanggalcetak : " . $ketcetak)
            ->setCellValue('B4',  $totdb)
            ->setCellValue('B5',  $totkr)
            ->setCellValue('B6', $totdb - $totkr);

       // print_r($dtcell);

//   array_push($dtcell, $d);
        //   array_push($dtcell,$merge);

        $as = $objPHPExcel->getActiveSheet();

        $as->fromArray(
            $dtcell, // The data to set
            null, // Array values with this value will not be set
            'A8' // Top left coordinate of the worksheet range where
            //    we want to set these values (default is A1)
        );

        $tm = templateExcel();
        $noborder = $tm["noborder"];
        $nolast = $no + 12;
        $objPHPExcel->getActiveSheet()->getStyle("A" . $nolast . ":AH999")->applyFromArray($noborder);

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');

        //sesuaikan headernya
        header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
        header("Cache-Control: no-store, no-cache, must-revalidate");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        //ubah nama file saat diunduh
        $tude = date('d-M-Y');
        header("Content-Disposition: attachment;filename=Lapbukubesar.xlsx");
        //unduh file
        $objWriter->save("php://output");
        //SaveViaTempFile($objWriter);

    }
    public function showData()
    {

        

        $data["record"] = $this->Model_lapbukubesar->showData($this->query);
        $data["tglawal"] = $this->input->post("tglawal");
        $data["tglakhir"] = $this->input->post("tglakhir");
        return $this->load->view($this->folderview."/datalap", $data);
    }


    
    public function ajax_list()
    {
        $tabel = $this->tabel;
        $column_order = $this->column_order;
        $column_search = $this->column_search;
        $order = $this->order;
        $this->Model_lapbukubesar->set_variable($tabel, $column_order, $column_search, $order);
        $list = $this->Model_lapbukubesar->get_datatables();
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
            $ppn  = $dt->ppn;
            if($ppn=="Y"){
                $dtppn = "<i class='fa fa-check' style='color:green'></i>";
            }else{
                $dtppn = "<i class='fa fa-times' style='color:red'></i>";
            }
  // "tampilkolom" => array("#","Action" ,"Kode","Nama","Type","Merk","Satuan","Kategori","Kelompok","Suplier","Harga Beli","PPN"),
            $row[] = $no;
           
            $row[] = $dt->kode;
            $row[] = $dt->nama;
            $row[] = $dt->kategori;
            $row[] = $dt->type;
            $row[] = $dt->merk;
            $row[] = $dt->satuan;
            $row[] = $dt->kelompokbarang;
            $dtakum = getAkumbarang($dt->id,$this->session->userdata("iddivisi"));
            $row[]  = "<b>".$dtakum["s_awal"]."</b>";
            $row[]  = "<b>".$dtakum["debet"]."</b>";
            $row[]  = "<b>".$dtakum["kredit"]."</b>";
            $row[]  = "<b>".$dtakum["s_akhir"]."</b>";

            

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_lapbukubesar->count_all(),
            "recordsFiltered" => $this->Model_lapbukubesar->count_filtered(),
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
            $dt = $this->db->query("select * from m_lapbukubesar where id='$id'")->row_array();
            $idkelompok = $dt["idkelompok"];
            $query = "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki 
                        from 
                        m_typelapbukubesar a 
                        left join m_kategorilapbukubesar b 
                        on a.idkategori=b.id 
                        left join m_kelompoklapbukubesar c 
                        on b.idkelompoklapbukubesar=c.id
                        where a.isdeleted=0 and c.id='$idkelompok'";
        }else{

            $query = "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki 
                        from 
                        m_typelapbukubesar a 
                        left join m_kategorilapbukubesar b 
                        on a.idkategori=b.id 
                        left join m_kelompoklapbukubesar c 
                        on b.idkelompoklapbukubesar=c.id
                        where a.isdeleted=0 and a.id='kosong'";

        }

        $ie_items = $this->ie_items;
        $ie_items[3]["customquery"] = $query;
        $data['items'] = $ie_items;
        return $this->load->view($this->folderview . '/ieM7', $data);
    }

    public function savehargajual(){
       
        $hasil = $this->Model_lapbukubesar->savehargajual();
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    public function savesatuanjual(){
       
        $hasil = $this->Model_lapbukubesar->savesatuanjual();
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
        $data["idlapbukubesar"] = $this->input->post("id");
        $data["rec"] = $this->db->query("select * from m_lapbukubesar where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/sethargajual',$data);
    }

    public function setsatuanjual()
    {
        $id = $this->input->post("id");
        $data["idlapbukubesar"] = $this->input->post("id");
        $datalapbukubesar = $this->db->query("select a.*,b.satuan from m_lapbukubesar a left join m_satuanlapbukubesar b 
                                        on a.idsatuan=b.id where a.id='$id'")->row_array();
        $data["idsatuan"] = $datalapbukubesar["idsatuan"];
        $data["satuan"] = $datalapbukubesar["satuan"];
        $data["rec"] = $datalapbukubesar;
        return $this->load->view($this->folderview . '/setsatuanjual',$data);
    }


    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_lapbukubesar->saveM7($master, $items);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_lapbukubesar->saveAkses();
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
        $hasil = $this->Model_lapbukubesar->hpsM7($tabelmaster, $syarathapus, $id);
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
                    $lapbukubesar = str_getcsv($line, ",", "\"");// explode(",",$line);
                    $banyak = count($lapbukubesar);
                    if($banyak==7){
                    
                    $type = str_replace("\"","",$lapbukubesar[2]);
                    $merk = str_replace("\"","",$lapbukubesar[3]);
                    $satuan = str_replace("\"","",$lapbukubesar[4]);
                    $kategori = str_replace("\"","",$lapbukubesar[5]);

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
                    $lapbukubesar = str_getcsv($line, ",", "\"");// explode(",",$line);
                    $banyak = count($lapbukubesar);
                    if($banyak==7){
                        // 0           1,       2        3        4       5          6
                   //"PART_NO","NM_BRG","TY_BRG","MR_BRG","SATUAN","KT_BRG","JML_STOK"
                    $kode             = str_replace("\"","",$lapbukubesar[0]) ;
                    $nama             = str_replace("\"","",$lapbukubesar[1]);
                    $new["kode"]      = $kode;
                    $new["nama"]      = $nama;
                    $new["useri"]     = $this->session->userdata("username");
                    $new["created"]   = date("Y-m-d H:i:s");
                    $new["ytupload"]  = "Y";
                    $new["isdeleted"] = 0;
                   
                    $type     = str_replace("\"","",$lapbukubesar[2]);
                    $merk     = str_replace("\"","",$lapbukubesar[3]);
                    $satuan   = str_replace("\"","",$lapbukubesar[4]);
                    $kategori = str_replace("\"","",$lapbukubesar[5]);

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
                            $this->db->insert("m_lapbukubesar",$new);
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
        $hasil = $this->Model_lapbukubesar->getType($idkelompok);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
}
