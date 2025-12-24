<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporanfotoactivitysmd extends CI_Controller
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
     * So any other public 
     * methods not prefixed with an underscore will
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
        $this->load->model($this->scope . '/Model_laporanfotoactivitysmd');
        // $this->load->model('global/Model_laporanfotoactivitysmd');
        //  $this->folderview = "laporanfotoactivitysmd";
        $this->folderview = ($this->isglobal == "Y") ? "global/laporanfotoactivitysmd" : $this->scope . "/laporanfotoactivitysmd";
        $this->things = "Laporanfotoactivitysmd";
        $this->master = array(
            "company_id" => COMPANY_ID,
            "iduser" => $this->session->userdata("iduser"),
            "scope" =>  $this->scope,
            "leveluser" => $this->session->userdata("level"),
            "idmenu" => $idmenu,
            "menuparent" => $p["menuparent"],
            "menu" => $p["menu"],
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
                array(
                    'caption' => 'Home',
                    'sparepart' => 'Dashboard',
                    'href' => 'Y'
                ),
                array(
                    'caption' => 'Master',
                    'sparepart' => "Master",
                    'href' => 'Y'
                ),
                array(
                    'caption' => $this->things,
                    'sparepart' => '',
                    'href' => 'T'
                ),
            ),
            "forload" => "masterM7", // untuk load //refresh data
            "panelBody" => "datatabelM7", // namapanel
            "idTabel" => "data-table", // id tabel,
            "tampilkolom" => array(
                "#", 
                "Tanggal", 
                "Regional", 
                "Area",
                "Team Leader", 
                "Sales", 
                "Jabatan",
                "Kode Toko",
                "Toko",
                "Group Toko", 
                "DC Toko", 
                "Type Toko", 
                "Kelurahan", 
                "Kecamatan", 
                "Kabupaten", 
                "Provinsi",
                "Lokasi Display",
                "Rak",
                "Foto Rak NDB Before",      
                "Foto Rak NDB After",       
                "Keterangan Rak NDB Before",
                "Keterangan Rak NDB After", 
                "Brand",
                "Produk",
                "Foto Before",
                "Foto After",
                "Stok Before",
                "Stok After",
                "Growth",
            ),

            "tampil_detail" => array(
                "col_md" => array("", "", "", ""), // panjang kolom =>total 12
                "gaya" => array("", "", "", ""),
                "query" => array(
                    "",
                    "",
                    "",
                    ""
                ),
                "kolom" => array(
                    array(""),
                    array(""),
                    array(""),
                    array("")
                ),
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
        $this->tabel = "t_fotoactivitysmddet a";
        $this->column_order = [
            null,           // No
            "tglinvoice", // Tanggal
            "regional",   // Regional
            "area",       // Area
            "teamleader", // Team Leader
            "nama",       // Sales
            "nama",       // Toko
            "kelurahan",  // Kelurahan
            "kecamatan",  // Kecamatan
            "kabupaten",  // Kabupaten
            "provinsi",   // Provinsi
            "nama",       // Produk
            "qty",        // Qty
            "harga",      // Harga
            "total",      // Total
        ];
        $this->column_search = [
            "b.tglinvoice", // Tanggal
            "b.regional",   // Regional
            "b.area",       // Area
            "b.teamleader", // Team Leader
            "b.nama",       // Sales
            "c.nama",       // Toko
            "d.nama",       // Kelurahan
            "e.nama",       // Kecamatan
            "f.nama",       // Kabupaten
            "g.nama",       // Provinsi
            // "h.nama",       // Produk
            "a.qty",        // Qty
            "a.harga",      // Harga
            "a.total",      // Total
        ];
        // $this->order = array("a.idkategori" => "asc", "a.idtype" => "asc", "a.idmerk" => "asc", "a.idsatuan" => "asc");

        //untuk select kolom nm = harus sama dengan nama kolom di base_tabel
        //"tampilkolom" => array("#","Action" ,"Kode","Nama","Merk","Kelompok","Jenis","PPN"),
        $this->ie_items = array(
            array(
                "nm" => "kode", "label" => "Kode", "maxlength" => 50,
                "jns"  => "text", "readonly" => true,
                "unik" => "Y", "required" => "Y"
            ),
            array(
                "nm" => "nama",
                "label" => "Nama",
                "maxlength" => 50,
                "jns"  => "text",
                "readonly" => false,
                "unik" => "Y",
                "required" => "Y"
            ),

            array(
                "nm" => "idkelompok", "label" => "Kelompok", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,kelompoklaporanfotoactivitysmd from m_kelompoklaporanfotoactivitysmd where isdeleted=0",
                "base_kolom" => "kelompoklaporanfotoactivitysmd", "base_tabel" => "m_merklaporanfotoactivitysmd",
                "unik" => "T", "required" => "Y"
            ),

            array(
                "nm" => "idtype", "label" => "Type", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki 
                                 from 
                                 m_typelaporanfotoactivitysmd a 
                                 left join m_kategorilaporanfotoactivitysmd b 
                                 on a.idkategori=b.id 
                                 where a.isdeleted=0",
                "base_kolom" => "iki", "base_tabel" => "",
                "unik" => "T", "required" => "Y"
            ),


            array(
                "nm" => "idmerk", "label" => "Merk", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,merk from m_merklaporanfotoactivitysmd where isdeleted=0",
                "base_kolom" => "merk", "base_tabel" => "m_merklaporanfotoactivitysmd",
                "unik" => "T", "required" => "Y"
            ),

            array(
                "nm" => "idsatuan", "label" => "Satuan", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,satuan from m_satuanlaporanfotoactivitysmd where isdeleted=0",
                "base_kolom" => "satuan", "base_tabel" => "m_merklaporanfotoactivitysmd",
                "unik" => "T", "required" => "Y"
            ),

            /*
                array("nm" => "idkategori", "label" => "Kategori", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,kategori from m_kategorilaporanfotoactivitysmd where isdeleted=0",
                "base_kolom" => "kategori","base_tabel"=>"m_merklaporanfotoactivitysmd",
                "unik" => "T", "required" => "Y"), 
                */



            /*
                array("nm" => "idsuplier", "label" => "Suplier", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,nama from m_suplier where isdeleted=0",
                "base_kolom" => "nama","base_tabel"=>"m_merklaporanfotoactivitysmd",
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

        if ($this->scope == "store") {
            $iddivisi = $this->session->userdata("iddivisi");
            $div = $this->db->query("select * from divisi where id='$iddivisi'")->row_array();
            $namastore = $div["name"];
        }

        $this->session->set_userdata(
            array(
                "menuaktif" => $master["menuparent"],  //khusus home tampilkan
                "submenuaktif" => $master["menu"],  //khusus home tampilkan
                "judul" => $judul . ' | ' . $kopjudul
            )
        );

        $data['master'] = $this->master;
        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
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
            "assets/css/sevensmarts.css?version=" . $this->lastversion,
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
            "assets/js/app/tabel/tabel" . $this->master["controller"] . ".js?version=" . $this->lastversion,
            "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=" . $this->lastversion,
            "assets/js/app/firebase.js?version=" . $this->lastversion,
        );

        $judul = "Laporan Activity SMD Tanggal " . date("d m Y");
        $data["customscript"] = "
                                  Sevensmarts.init('" . base_url() . "');
                                  Tabel.init('" . base_url() . "');
                                  Highlight.init();
                                  document.title = '$judul';
                                  $('#contentWilayah').css('display','none');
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

    public function ajax_list()
    {
        $tabel         = $this->tabel;
        $column_order  = $this->column_order;
        $column_search = $this->column_search;
        $order         = $this->order;
        $bulan         = "";

        $filter['idregional']   = $this->input->post("idregional");
        $filter['idarea']       = $this->input->post("idarea");
        $filter['idteamleader'] = $this->input->post("idteamleader");
        $filter['idsales']      = $this->input->post("idsales");
        $filter['datefrom']     = $this->input->post("datefrom");
        $filter['dateto']       = $this->input->post("dateto");

        $filter['opsitampil']   = $this->input->post("opsitampil");
        $filter['idprovinsi']   = $this->input->post("idprovinsi");
        $filter['idkabupaten']  = $this->input->post("idkabupaten");
        $filter['idkecamatan']  = $this->input->post("idkecamatan");
        $filter['idkelurahan']  = $this->input->post("idkelurahan");

        $filter['idjenisphoto'] = $this->input->post("idjenisphoto");

        $this->Model_laporanfotoactivitysmd->set_variable($tabel, $column_order, $column_search, $order, $filter);
        $list = $this->Model_laporanfotoactivitysmd->get_datatables();

        // echo $this->db->last_query();

        $data   = array();
        $no     = $_POST['start'] + 1;
        $master = $this->master;
        $edtbtn = $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";

        if ($bulan == "") {
            $bl = date("m");
            $th = date("Y");
        } else {
            $conv = explode("-", $bulan);
            $th   = $conv[0];
            $bl   = $conv[1];
        }

        $tot_s_awal     = 0;
        $tot_debet      = 0;
        $tot_kredit     = 0;
        $tot_s_akhir    = 0;
        $tot_grandtotal = 0;

        // --- tambahan kecil untuk Rak NDB ---
        $mkImg = function ($filename) {
            if (empty($filename)) return '';
            $src = base_url('assets/images/lampiran/' . ltrim($filename, '/'));
            $esc = htmlspecialchars($src, ENT_QUOTES, 'UTF-8');
            return "<img class='klikimage' data-link='{$esc}' src='{$esc}' width='100px' height='100px' style='object-fit:cover;cursor:pointer' />";
        };

        $getRakNdb = function ($temp_id, $idproduk, $idjenisphoto) {
            if (empty($idjenisphoto)) return [];
            return $this->db->select('foto_rak_ndb, keterangan_rak_ndb')
                ->from('t_fotoactivitysmddet')
                ->where([
                    'isdeleted'    => 0,
                    'temp_id'      => $temp_id,
                    'idproduk'     => $idproduk,
                    'idjenisphoto' => $idjenisphoto,
                ])->limit(1)->get()->row_array() ?: [];
        };

        $idsJenis       = $this->Model_laporanfotoactivitysmd->getFotoTypeIds();
        $ID_FOTO_BEFORE = $idsJenis['before'] ?? null;
        $ID_FOTO_AFTER  = $idsJenis['after']  ?? null;

        foreach ($list as $dt) {
            $id  = $dt->id;
            $row = array();

            $row[] = $no++;
            $row[] = $dt->tglinvoice;
            $row[] = $dt->regional;
            $row[] = $dt->area;
            $row[] = $dt->teamleader;
            $row[] = $dt->nama;
            $row[] = $dt->jabatan;
            $row[] = $dt->kodetoko;
            $row[] = $dt->toko;
            $row[] = $dt->grouptoko;
            $row[] = $dt->dctoko;
            $row[] = $dt->typetoko;
            $row[] = $dt->kelurahan;
            $row[] = $dt->kecamatan;
            $row[] = $dt->kabupaten;
            $row[] = $dt->provinsi;
            $row[] = $dt->lokasidisplay;
            $row[] = $dt->rak;

            // Foto & Keterangan Rak NDB (Before/After)
            $rakBefore = $ID_FOTO_BEFORE ? $getRakNdb($dt->temp_id, $dt->idproduk, $ID_FOTO_BEFORE) : [];
            $rakAfter  = $ID_FOTO_AFTER  ? $getRakNdb($dt->temp_id, $dt->idproduk, $ID_FOTO_AFTER)  : [];

            $row[] = !empty($rakBefore['foto_rak_ndb']) ? $mkImg($rakBefore['foto_rak_ndb']) : "";
            $row[] = !empty($rakAfter['foto_rak_ndb'])  ? $mkImg($rakAfter['foto_rak_ndb'])  : "";
            $row[] = $rakBefore['keterangan_rak_ndb'] ?? "";
            $row[] = $rakAfter['keterangan_rak_ndb']  ?? "";

            $row[] = $dt->brand;
            $row[] = $dt->produk;

            
            $getJenisFoto = $this->db->query("select id,nama from m_fotoactivitysmd where isdeleted=0 order by num asc")->result_array();
            $idproduk = $dt->idproduk;

            foreach ($getJenisFoto as $g) {
                $idjenisfoto = $g["id"];
                $foto = getFotoActivitySmd($idproduk, $idjenisfoto, $dt->temp_id, $tabel);
                $img_src = base_url("assets/images/lampiran/" . $foto["foto"]);
                $row[] = !empty($foto["foto"]) ? "<img  style='cursor:pointer' class='klikimage' data-link='$img_src' href='javascript:void(0)' src='$img_src' width='100px' height='100px' style='object-fit:cover;' />" : "";
            }

            $stokBefore = 0;
            $stokAfter  = 0;
            foreach ($getJenisFoto as $g) {
                $idjenisfoto = $g["id"];
                $jenisFoto   = $g["nama"];
                $qty         = getFotoActivitySmd($idproduk, $idjenisfoto, $dt->temp_id, $tabel);
                $row[] = convMoneyCustom($qty["qty"], 0);
                if ($jenisFoto == "Foto Before") {
                    $stokBefore += $qty["qty"];
                } else {
                    $stokAfter += $qty["qty"];
                }
            }
            $growth = ($stokBefore == 0) ? 0 : ($stokAfter - $stokBefore) / $stokBefore;
            $row[]  = convMoneyCustom($growth, 2);
        

            $data[] = $row;
        }

        $output = array(
            "draw"            => $_POST['draw'],
            "recordsTotal"    => $this->Model_laporanfotoactivitysmd->count_all(),
            "recordsFiltered" => $this->Model_laporanfotoactivitysmd->count_filtered(),
            "data"            => $data,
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
        if ($action == "edit") {
            $dt = $this->db->query("select * from m_laporanfotoactivitysmd where id='$id'")->row_array();
            $idkelompok = $dt["idkelompok"];
            $query = "
            select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki 
                        from 
                        m_typelaporanfotoactivitysmd a 
                        left join m_kategorilaporanfotoactivitysmd b 
                        on a.idkategori=b.id 
                        left join m_kelompoklaporanfotoactivitysmd c 
                        on b.idkelompoklaporanfotoactivitysmd=c.id
                        where a.isdeleted=0 and c.id='$idkelompok'";
        } else {

            $query = "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki 
                        from 
                        m_typelaporanfotoactivitysmd a 
                        left join m_kategorilaporanfotoactivitysmd b 
                        on a.idkategori=b.id 
                        left join m_kelompoklaporanfotoactivitysmd c 
                        on b.idkelompoklaporanfotoactivitysmd=c.id
                        where a.isdeleted=0 and a.id='kosong'";
        }

        $ie_items = $this->ie_items;
        $ie_items[3]["customquery"] = $query;
        $data['items'] = $ie_items;
        return $this->load->view($this->folderview . '/ieM7', $data);
    }

    public function savehargajual()
    {

        $hasil = $this->Model_laporanfotoactivitysmd->savehargajual();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function savesatuanjual()
    {

        $hasil = $this->Model_laporanfotoactivitysmd->savesatuanjual();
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
        $data["idlaporanfotoactivitysmd"] = $this->input->post("id");
        $data["rec"] = $this->db->query("select * from m_laporanfotoactivitysmd where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/sethargajual', $data);
    }

    public function setsatuanjual()
    {
        $id = $this->input->post("id");
        $data["idlaporanfotoactivitysmd"] = $this->input->post("id");
        $datalaporanfotoactivitysmd = $this->db->query("select a.*,b.satuan from m_laporanfotoactivitysmd a left join m_satuanlaporanfotoactivitysmd b 
                                        on a.idsatuan=b.id where a.id='$id'")->row_array();
        $data["idsatuan"] = $datalaporanfotoactivitysmd["idsatuan"];
        $data["satuan"] = $datalaporanfotoactivitysmd["satuan"];
        $data["rec"] = $datalaporanfotoactivitysmd;
        return $this->load->view($this->folderview . '/setsatuanjual', $data);
    }


    public function saveM7()
    {
        $master = $this->master;
        $items = $this->ie_items;
        $hasil = $this->Model_laporanfotoactivitysmd->saveM7($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_laporanfotoactivitysmd->saveAkses();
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
        $hasil = $this->Model_laporanfotoactivitysmd->hpsM7($tabelmaster, $syarathapus, $id);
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
            foreach (file("$filetujuan") as $line) {
                $no++;
                if ($no > 0) {
                    $laporanfotoactivitysmd = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($laporanfotoactivitysmd);
                    if ($banyak == 7) {

                        $type = str_replace("\"", "", $laporanfotoactivitysmd[2]);
                        $merk = str_replace("\"", "", $laporanfotoactivitysmd[3]);
                        $satuan = str_replace("\"", "", $laporanfotoactivitysmd[4]);
                        $kategori = str_replace("\"", "", $laporanfotoactivitysmd[5]);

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
                    $laporanfotoactivitysmd = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($laporanfotoactivitysmd);
                    if ($banyak == 7) {
                        // 0           1,       2        3        4       5          6
                        //"PART_NO","NM_BRG","TY_BRG","MR_BRG","SATUAN","KT_BRG","JML_STOK"
                        $kode             = str_replace("\"", "", $laporanfotoactivitysmd[0]);
                        $nama             = str_replace("\"", "", $laporanfotoactivitysmd[1]);
                        $new["kode"]      = $kode;
                        $new["nama"]      = $nama;
                        $new["useri"]     = $this->session->userdata("username");
                        $new["created"]   = date("Y-m-d H:i:s");
                        $new["ytupload"]  = "Y";
                        $new["isdeleted"] = 0;

                        $type     = str_replace("\"", "", $laporanfotoactivitysmd[2]);
                        $merk     = str_replace("\"", "", $laporanfotoactivitysmd[3]);
                        $satuan   = str_replace("\"", "", $laporanfotoactivitysmd[4]);
                        $kategori = str_replace("\"", "", $laporanfotoactivitysmd[5]);

                        $idtype     = cekInputType($type);
                        $idmerk     = cekInputMerk($merk);
                        $idsatuan   = cekInputSatuan($satuan);
                        $idkategori = cekInputKategori($kategori);

                        $new["idtype"]     = $idtype;
                        $new["idmerk"]     = $idmerk;
                        $new["idsatuan"]   = $idsatuan;
                        $new["idkategori"] = $idkategori;

                        if ($type == "") {
                            $errorline = $no + 1;
                            $Pesan  .= "Type Kosong->Line Number $errorline 
                                    ";
                            $Sukses = "T";
                        } elseif ($merk == "") {
                            $errorline = $no + 1;
                            $Pesan  .= "Merk Kosong ->Line Number $errorline
                                    ";
                            $Sukses = "T";
                        } elseif ($satuan == "") {
                            $errorline = $no + 1;
                            $Pesan  .= "Satuan Kosong ->Line Number $errorline
                                    ";
                            $Sukses = "T";
                        } elseif ($kategori == "") {
                            $errorline = $no + 1;
                            $Pesan  .= "Kategori Kosong ->Line Number $errorline
                                   ";
                            $Sukses = "T";
                        } elseif ($kode == "") {
                            $errorline = $no + 1;
                            $Pesan  .= "Kode Kosong ->Line Number $errorline
                                   ";
                            $Sukses = "T";
                        } elseif ($nama == "") {
                            $errorline = $no + 1;
                            $Pesan  .= "Nama Kosong ->Line Number $errorline
                                   ";
                            $Sukses = "T";
                        } elseif ($kode != "") {
                            $verifikasi = checkStokExist($kode);
                            if ($verifikasi) {
                                $this->db->set('id', 'UUID()', FALSE);
                                $this->db->insert("m_laporanfotoactivitysmd", $new);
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

    public function getType()
    {
        $idkelompok = $this->input->post("idkelompok");
        $hasil = $this->Model_laporanfotoactivitysmd->getType($idkelompok);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function printData()
    {   
        //jika digunakan terus menerus lebih baik load ini ditaruh di auto load
        $this->load->library("Excel/PHPExcel");
        //membuat objek PHPExcel
        $fileType = 'Excel2007';
        $fileName = 'excel/Laporanfotoactivitysmd.xlsx';

        // Read the file
        $objReader = PHPExcel_IOFactory::createReader($fileType);
        $objPHPExcel = $objReader->load($fileName);

        $jamcetak = date('d-m-Y H:i:s');
        $user = $this->session->userdata("username");
        $ketcetak = $jamcetak . ' - ' . $user;

        $iddivisi = $this->session->userdata("iddivisi");

        $tabel = $this->tabel;
        $column_order = $this->column_order;
        $column_search = $this->column_search;
        $order = $this->order;

        $filter['idregional']   = $this->input->post("idregional");
        $filter['idarea']       = $this->input->post("idarea");
        $filter['idteamleader'] = $this->input->post("idteamleader");
        $filter['idsales']      = $this->input->post("idsales");
        $filter['datefrom']     = $this->input->post("datefrom");
        $filter['dateto']       = $this->input->post("dateto");

        $filter['opsitampil']   = $this->input->post("opsitampil");
        $filter['idprovinsi']   = $this->input->post("idprovinsi");
        $filter['idkabupaten']  = $this->input->post("idkabupaten");
        $filter['idkecamatan']  = $this->input->post("idkecamatan");
        $filter['idkelurahan']  = $this->input->post("idkelurahan");

        $filter['idjenisphoto'] = $this->input->post("idjenisphoto");

        // opsi tampilkan foto
        $excel_foto = $this->input->post("excelfoto") == "true";

        $periode = formatDateFromDB($filter['datefrom']) . ' - ' . formatDateFromDB($filter['dateto']);
        $_POST['search']['value'] = '';
        $_POST['length'] = -1;

        $this->Model_laporanfotoactivitysmd->set_variable($tabel, $column_order, $column_search, $order, $filter);
        $list = $this->Model_laporanfotoactivitysmd->get_datatables();

        $dtcell = array();
        $tm = templateExcel();
        $topborderdoble   = $tm["topborderdoble"];
        $bottomborderthin = $tm["bottomborderthin"];
        $center           = $tm["center"];
        $no = 1;
        $start = 6;
        $startcell = $start;
        $sub_qty = 0;
        $sub_total = 0;

        $as = $objPHPExcel->getActiveSheet();

        // referensi header & util
        $headersRef = $this->master['tampilkolom'];
        $lastColLetter = PHPExcel_Cell::stringFromColumnIndex(count($headersRef) - 1);

        $idxFotoRakBefore = array_search('Foto Rak NDB Before', $headersRef);
        $idxFotoRakAfter  = array_search('Foto Rak NDB After',  $headersRef);
        $idxFotoBefore    = array_search('Foto Before',         $headersRef);
        $idxFotoAfter     = array_search('Foto After',          $headersRef);

        $makeAbs = function($f){ return $f ? FCPATH.'assets/images/lampiran/'.ltrim($f,'/') : ''; };
        $makeUrl = function($f){ return $f ? base_url('assets/images/lampiran/'.ltrim($f,'/')) : ''; };

        $idsJenis       = $this->Model_laporanfotoactivitysmd->getFotoTypeIds();
        $ID_FOTO_BEFORE = $idsJenis['before'] ?? null;
        $ID_FOTO_AFTER  = $idsJenis['after']  ?? null;

        $getRakNdb = function($temp_id, $idproduk, $idjenisphoto) {
            if (empty($idjenisphoto)) return [];
            return $this->db->select('foto_rak_ndb, keterangan_rak_ndb')
                            ->from('t_fotoactivitysmddet')
                            ->where([
                                'isdeleted'    => 0,
                                'temp_id'      => $temp_id,
                                'idproduk'     => $idproduk,
                                'idjenisphoto' => $idjenisphoto,
                            ])->limit(1)->get()->row_array() ?: [];
        };

        foreach ($list as $dt) {
            ++$start;
            $border = $start - 1;

            $rakBefore  = $ID_FOTO_BEFORE ? $getRakNdb($dt->temp_id, $dt->idproduk, $ID_FOTO_BEFORE) : [];
            $rakAfter   = $ID_FOTO_AFTER  ? $getRakNdb($dt->temp_id, $dt->idproduk, $ID_FOTO_AFTER)  : [];

            $fotoBefore = $ID_FOTO_BEFORE ? (getFotoActivitySmd($dt->idproduk, $ID_FOTO_BEFORE, $dt->temp_id, $tabel) ?: []) : [];
            $fotoAfter  = $ID_FOTO_AFTER  ? (getFotoActivitySmd($dt->idproduk, $ID_FOTO_AFTER , $dt->temp_id, $tabel) ?: []) : [];

            $qtyBefore = isset($fotoBefore["qty"]) ? (float)$fotoBefore["qty"] : 0;
            $qtyAfter  = isset($fotoAfter["qty"])  ? (float)$fotoAfter["qty"]  : 0;
            $growth    = ($qtyBefore == 0) ? 0 : ($qtyAfter - $qtyBefore) / $qtyBefore;

            $rowAssoc = [
                'No'                        => null,
                'Tanggal'                   => $dt->tglinvoice,
                'Regional'                  => $dt->regional,
                'Area'                      => $dt->area,
                'Team Leader'               => $dt->teamleader,
                'Nama'                      => $dt->nama,
                'Jabatan'                   => $dt->jabatan,
                'Kode Toko'                 => $dt->kodetoko,
                'Toko'                      => $dt->toko,
                'Group Toko'                => $dt->grouptoko,
                'DC Toko'                   => $dt->dctoko,
                'Tipe Toko'                 => $dt->typetoko,
                'Kelurahan'                 => $dt->kelurahan,
                'Kecamatan'                 => $dt->kecamatan,
                'Kabupaten'                 => $dt->kabupaten,
                'Provinsi'                  => $dt->provinsi,
                'Lokasi Display'            => $dt->lokasidisplay,
                'Rak'                       => $dt->rak,
                'Foto Rak NDB Before'       => !empty($rakBefore['foto_rak_ndb']) ? ($excel_foto ? '' : $makeUrl($rakBefore['foto_rak_ndb'])) : '',
                'Foto Rak NDB After'        => !empty($rakAfter['foto_rak_ndb'])  ? ($excel_foto ? '' : $makeUrl($rakAfter['foto_rak_ndb']))  : '',
                'Keterangan Rak NDB Before' => $rakBefore['keterangan_rak_ndb'] ?? '',
                'Keterangan Rak NDB After'  => $rakAfter['keterangan_rak_ndb']  ?? '',
                'Brand'                     => $dt->brand,
                'Produk'                    => $dt->produk,
                'Foto Before'               => !empty($fotoBefore["foto"]) ? ($excel_foto ? '' : $makeUrl($fotoBefore["foto"])) : '',
                'Foto After'                => !empty($fotoAfter["foto"])  ? ($excel_foto ? '' : $makeUrl($fotoAfter["foto"]))  : '',
                'Stok Before'               => convMoneyCustom($qtyBefore, 0),
                'Stok After'                => convMoneyCustom($qtyAfter , 0),
                'Growth'                    => convMoneyCustom($growth  , 2),
            ];

            $row = [];
            $row[] = $no++;
            foreach (array_slice($headersRef, 1) as $title) {
                $row[] = array_key_exists($title, $rowAssoc) ? $rowAssoc[$title] : '';
            }

            $as->getStyle("A{$border}:{$lastColLetter}{$border}")->applyFromArray($bottomborderthin);
            $dtcell[] = $row;
        }

        $namainstansi = strtoupper(getIdentity("juduldepan"));

        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A1', $namainstansi);
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A3', "Periode " . $periode);

        // Table headers
        $cellstart = "A" . ($startcell - 1);
        $headers = [$headersRef];
        $as->fromArray($headers, null, $cellstart);

        // samakan style header ke seluruh kolom (atasi header belang)
        $headerRow = $startcell - 1;
        $lastColLetter = PHPExcel_Cell::stringFromColumnIndex(count($headersRef) - 1);
        $headerRange = "A{$headerRow}:{$lastColLetter}{$headerRow}";
        $firstHeaderStyle = $as->getStyle("A{$headerRow}");
        $as->duplicateStyle($firstHeaderStyle, $headerRange);

        // Table rows
        $cellstart = "A" . $startcell;
        $as->fromArray($dtcell, null, $cellstart);

        // Auto size columns
        $col = 'A';
        foreach ($headersRef as $tampilkolom) {
            $as->getColumnDimension($col++)->setAutoSize(true);
        }

        // Images
        if ($excel_foto) {
            // fallback kolom untuk Foto Before/After (produk) mengikuti base
            $col_img_before_fallback = 'Q';
            $col_img_after_fallback  = 'R';

            // tentukan kolom gambar berdasar header
            $colFromIdx = function($idx){
                return $idx === false ? null : PHPExcel_Cell::stringFromColumnIndex($idx);
            };
            $col_img_rak_before = $colFromIdx($idxFotoRakBefore);
            $col_img_rak_after  = $colFromIdx($idxFotoRakAfter);
            $col_img_before     = $colFromIdx($idxFotoBefore) ?: $col_img_before_fallback;
            $col_img_after      = $colFromIdx($idxFotoAfter)  ?: $col_img_after_fallback;

            $row = $startcell;
            $img_w = 70;
            $img_h = 90;

            foreach ($list as $dt) {
                // Cell size
                $as->getRowDimension($row)->setRowHeight($img_h * .75);

                // set width kolom gambar rak jika ada
                if ($col_img_rak_before) {
                    $as->getColumnDimension($col_img_rak_before)->setWidth(PHPExcel_Shared_Drawing::pixelsToCellDimension($img_w,  $objPHPExcel->getDefaultStyle()->getFont()));
                    $as->getColumnDimension($col_img_rak_before)->setAutoSize(false);
                }
                if ($col_img_rak_after) {
                    $as->getColumnDimension($col_img_rak_after)->setWidth(PHPExcel_Shared_Drawing::pixelsToCellDimension($img_w,  $objPHPExcel->getDefaultStyle()->getFont()));
                    $as->getColumnDimension($col_img_rak_after)->setAutoSize(false);
                }
                // set width kolom gambar before/after produk
                if ($col_img_before) {
                    $as->getColumnDimension($col_img_before)->setWidth(PHPExcel_Shared_Drawing::pixelsToCellDimension($img_w,  $objPHPExcel->getDefaultStyle()->getFont()));
                    $as->getColumnDimension($col_img_before)->setAutoSize(false);
                }
                if ($col_img_after) {
                    $as->getColumnDimension($col_img_after)->setWidth(PHPExcel_Shared_Drawing::pixelsToCellDimension($img_w,  $objPHPExcel->getDefaultStyle()->getFont()));
                    $as->getColumnDimension($col_img_after)->setAutoSize(false);
                }

                // Foto Rak NDB Before/After
                $rakBefore  = $ID_FOTO_BEFORE ? $getRakNdb($dt->temp_id, $dt->idproduk, $ID_FOTO_BEFORE) : [];
                $rakAfter   = $ID_FOTO_AFTER  ? $getRakNdb($dt->temp_id, $dt->idproduk, $ID_FOTO_AFTER)  : [];
                if ($col_img_rak_before && !empty($rakBefore['foto_rak_ndb'])) {
                    $img = $makeAbs($rakBefore['foto_rak_ndb']);
                    if (file_exists($img)) {
                        excelDrawImage($as, $col_img_rak_before . $row, $img, $img_w, $img_h);
                    }
                }
                if ($col_img_rak_after && !empty($rakAfter['foto_rak_ndb'])) {
                    $img = $makeAbs($rakAfter['foto_rak_ndb']);
                    if (file_exists($img)) {
                        excelDrawImage($as, $col_img_rak_after . $row, $img, $img_w, $img_h);
                    }
                }

                // Foto Before / After (produk)
                $fotoBefore = $ID_FOTO_BEFORE ? (getFotoActivitySmd($dt->idproduk, $ID_FOTO_BEFORE, $dt->temp_id, $tabel) ?: []) : [];
                $fotoAfter  = $ID_FOTO_AFTER  ? (getFotoActivitySmd($dt->idproduk, $ID_FOTO_AFTER , $dt->temp_id, $tabel) ?: []) : [];
                if ($col_img_before && !empty($fotoBefore['foto'])) {
                    $img = $makeAbs($fotoBefore['foto']);
                    if (file_exists($img)) excelDrawImage($as, $col_img_before . $row, $img, $img_w, $img_h);
                }
                if ($col_img_after && !empty($fotoAfter['foto'])) {
                    $img = $makeAbs($fotoAfter['foto']);
                    if (file_exists($img)) excelDrawImage($as, $col_img_after . $row, $img, $img_w, $img_h);
                }

                $row++;
            }
        }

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
        header("Content-Disposition: attachment;filename=Laporanfotoactivitysmd_$date.xlsx");
        //unduh file
        $objWriter->save("php://output");
        //SaveViaTempFile($objWriter);
    }

    // ------------------
    // BOKI
    // ------------------

public function printDataExcel()
{
    // Load PHPExcel & template grid
    $this->load->library("Excel/PHPExcel");

    $fileType   = 'Excel2007';
    $fileName   = 'excel/Laporanfotoactivitysmdblank.xlsx';
    $objReader  = PHPExcel_IOFactory::createReader($fileType);
    $objPHPExcel = $objReader->load($fileName);

    $tabel         = $this->tabel;
    $column_order  = $this->column_order;
    $column_search = $this->column_search;
    $order         = $this->order;

    // Parameter filter
    $filter['idregional']   = $this->input->post("idregional");
    $filter['idarea']       = $this->input->post("idarea");
    $filter['idteamleader'] = $this->input->post("idteamleader");
    $filter['idsales']      = $this->input->post("idsales");
    $filter['datefrom']     = $this->input->post("datefrom");
    $filter['dateto']       = $this->input->post("dateto");
    $filter['opsitampil']   = $this->input->post("opsitampil");
    $filter['idprovinsi']   = $this->input->post("idprovinsi");
    $filter['idkabupaten']  = $this->input->post("idkabupaten");
    $filter['idkecamatan']  = $this->input->post("idkecamatan");
    $filter['idkelurahan']  = $this->input->post("idkelurahan");
    $filter['idjenisphoto'] = $this->input->post("idjenisphoto");

    // Excel grid selalu include foto
    $excel_foto = true;

    // Ambil seluruh data (tanpa paging DataTables)
    $_POST['search']['value'] = '';
    $_POST['length']          = -1;

    $this->Model_laporanfotoactivitysmd->set_variable(
        $tabel,
        $column_order,
        $column_search,
        $order,
        $filter
    );
    $list = $this->Model_laporanfotoactivitysmd->get_datatables();

    // Style dasar & variabel kerja
    $dtcell = [];
    $tm = templateExcel();
    $topborderdoble   = $tm["topborderdoble"];
    $bottomborderthin = $tm["bottomborderthin"];
    $center           = $tm["center"];

    $no        = 1;
    $start     = 2; // data mulai baris 2
    $startcell = $start;

    /** @var PHPExcel_Worksheet $as */
    $as = $objPHPExcel->getActiveSheet();

    // Referensi header dari konfigurasi master
    $headersRef    = $this->master['tampilkolom'];
    $lastColLetter = PHPExcel_Cell::stringFromColumnIndex(count($headersRef) - 1);

    // Index kolom foto berdasarkan judul header
    $idxFotoRakBefore = array_search('Foto Rak NDB Before', $headersRef);
    $idxFotoRakAfter  = array_search('Foto Rak NDB After',  $headersRef);
    $idxFotoBefore    = array_search('Foto Before',         $headersRef);
    $idxFotoAfter     = array_search('Foto After',          $headersRef);

    // Helper path gambar
    $makeAbs = function ($f) {
        return $f ? FCPATH . 'assets/images/lampiran/' . ltrim($f, '/') : '';
    };
    $makeUrl = function ($f) {
        return $f ? base_url('assets/images/lampiran/' . ltrim($f, '/')) : '';
    };

    // Mapping jenis foto before/after
    $idsJenis       = $this->Model_laporanfotoactivitysmd->getFotoTypeIds();
    $ID_FOTO_BEFORE = $idsJenis['before'] ?? null;
    $ID_FOTO_AFTER  = $idsJenis['after']  ?? null;

    // Helper data Rak NDB per baris
    $getRakNdb = function ($temp_id, $idproduk, $idjenisphoto) {
        if (empty($idjenisphoto)) return [];
        return $this->db->select('foto_rak_ndb, keterangan_rak_ndb')
                        ->from('t_fotoactivitysmddet')
                        ->where([
                            'isdeleted'    => 0,
                            'temp_id'      => $temp_id,
                            'idproduk'     => $idproduk,
                            'idjenisphoto' => $idjenisphoto,
                        ])->limit(1)->get()->row_array() ?: [];
    };

    // -----------------------------
    // Bangun data grid (tanpa gambar)
    // -----------------------------
    foreach ($list as $dt) {
        ++$start;
        $border = $start - 1;

        $rakBefore  = $ID_FOTO_BEFORE ? $getRakNdb($dt->temp_id, $dt->idproduk, $ID_FOTO_BEFORE) : [];
        $rakAfter   = $ID_FOTO_AFTER  ? $getRakNdb($dt->temp_id, $dt->idproduk, $ID_FOTO_AFTER)  : [];

        $fotoBefore = $ID_FOTO_BEFORE ? (getFotoActivitySmd($dt->idproduk, $ID_FOTO_BEFORE, $dt->temp_id, $tabel) ?: []) : [];
        $fotoAfter  = $ID_FOTO_AFTER  ? (getFotoActivitySmd($dt->idproduk, $ID_FOTO_AFTER , $dt->temp_id, $tabel) ?: []) : [];

        $qtyBefore = isset($fotoBefore["qty"]) ? (float)$fotoBefore["qty"] : 0;
        $qtyAfter  = isset($fotoAfter["qty"])  ? (float)$fotoAfter["qty"]  : 0;
        $growth    = ($qtyBefore == 0) ? 0 : ($qtyAfter - $qtyBefore) / $qtyBefore;

        // Map judul kolom → nilai per baris
        $rowAssoc = [
            'No'                        => null,
            'Tanggal'                   => $dt->tglinvoice,
            'Regional'                  => $dt->regional,
            'Area'                      => $dt->area,
            'Team Leader'               => $dt->teamleader,
            'Sales'                     => $dt->nama,
            'Jabatan'                   => $dt->jabatan,
            'Kode Toko'                 => $dt->kodetoko,
            'Toko'                      => $dt->toko,
            'Group Toko'                => $dt->grouptoko,
            'DC Toko'                   => $dt->dctoko,
            'Type Toko'                 => $dt->typetoko,
            'Kelurahan'                 => $dt->kelurahan,
            'Kecamatan'                 => $dt->kecamatan,
            'Kabupaten'                 => $dt->kabupaten,
            'Provinsi'                  => $dt->provinsi,
            'Lokasi Display'            => $dt->lokasidisplay,
            'Rak'                       => $dt->rak,
            'Foto Rak NDB Before'       => !empty($rakBefore['foto_rak_ndb']) ? ($excel_foto ? '' : $makeUrl($rakBefore['foto_rak_ndb'])) : '',
            'Foto Rak NDB After'        => !empty($rakAfter['foto_rak_ndb'])  ? ($excel_foto ? '' : $makeUrl($rakAfter['foto_rak_ndb']))  : '',
            'Keterangan Rak NDB Before' => $rakBefore['keterangan_rak_ndb'] ?? '',
            'Keterangan Rak NDB After'  => $rakAfter['keterangan_rak_ndb']  ?? '',
            'Brand'                     => $dt->brand,
            'Produk'                    => $dt->produk,
            'Foto Before'               => !empty($fotoBefore["foto"]) ? ($excel_foto ? '' : $makeUrl($fotoBefore["foto"])) : '',
            'Foto After'                => !empty($fotoAfter["foto"])  ? ($excel_foto ? '' : $makeUrl($fotoAfter["foto"]))  : '',
            'Stok Before'               => convMoneyCustom($qtyBefore, 0),
            'Stok After'                => convMoneyCustom($qtyAfter , 0),
            'Growth'                    => convMoneyCustom($growth  , 2),
        ];

        // Susun baris sesuai urutan header master
        $row   = [];
        $row[] = $no++;
        foreach (array_slice($headersRef, 1) as $title) {
            $row[] = array_key_exists($title, $rowAssoc) ? $rowAssoc[$title] : '';
        }

        // border bawah setiap row data
        $as->getStyle("A{$border}:{$lastColLetter}{$border}")
           ->applyFromArray($bottomborderthin);

        $dtcell[] = $row;
    }

    // -----------------------------
    // Header & data table
    // -----------------------------
    $headerRow  = $startcell - 1;   // baris 1
    $cellstart  = "A{$headerRow}";
    $headers    = [$headersRef];

    // header
    $as->fromArray($headers, null, $cellstart);

    $lastColLetter    = PHPExcel_Cell::stringFromColumnIndex(count($headersRef) - 1);
    $headerRange      = "A{$headerRow}:{$lastColLetter}{$headerRow}";
    $firstHeaderStyle = $as->getStyle("A{$headerRow}");
    $as->duplicateStyle($firstHeaderStyle, $headerRange);

    // garis hitam di bawah header (match dengan row data)
    $as->getStyle($headerRange)->applyFromArray($bottomborderthin);

    // header rata tengah
    $as->getStyle($headerRange)
       ->getAlignment()
       ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
       ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

    // data
    $cellstart = "A" . $startcell; // A2
    $as->fromArray($dtcell, null, $cellstart);

    // auto size kolom
    $col = 'A';
    foreach ($headersRef as $tampilkolom) {
        $as->getColumnDimension($col++)->setAutoSize(true);
    }

    // -----------------------------
    // Render gambar
    // -----------------------------
    if ($excel_foto) {
        $col_img_before_fallback = 'Q';
        $col_img_after_fallback  = 'R';

        $colFromIdx = function ($idx) {
            return $idx === false ? null : PHPExcel_Cell::stringFromColumnIndex($idx);
        };
        $col_img_rak_before = $colFromIdx($idxFotoRakBefore);
        $col_img_rak_after  = $colFromIdx($idxFotoRakAfter);
        $col_img_before     = $colFromIdx($idxFotoBefore) ?: $col_img_before_fallback;
        $col_img_after      = $colFromIdx($idxFotoAfter)  ?: $col_img_after_fallback;

        $row   = $startcell;
        $img_w = 70;
        $img_h = 90;

        foreach ($list as $dt) {
            // tinggi baris mengikuti foto
            $as->getRowDimension($row)->setRowHeight($img_h * .75);

            // teks di tengah secara vertikal
            $as->getStyle("A{$row}:{$lastColLetter}{$row}")
               ->getAlignment()
               ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

            // lebar kolom foto rak NDB
            if ($col_img_rak_before) {
                $as->getColumnDimension($col_img_rak_before)
                   ->setWidth(
                       PHPExcel_Shared_Drawing::pixelsToCellDimension(
                           $img_w,
                           $objPHPExcel->getDefaultStyle()->getFont()
                       )
                   );
                $as->getColumnDimension($col_img_rak_before)->setAutoSize(false);
            }
            if ($col_img_rak_after) {
                $as->getColumnDimension($col_img_rak_after)
                   ->setWidth(
                       PHPExcel_Shared_Drawing::pixelsToCellDimension(
                           $img_w,
                           $objPHPExcel->getDefaultStyle()->getFont()
                       )
                   );
                $as->getColumnDimension($col_img_rak_after)->setAutoSize(false);
            }

            // lebar kolom foto produk
            if ($col_img_before) {
                $as->getColumnDimension($col_img_before)
                   ->setWidth(
                       PHPExcel_Shared_Drawing::pixelsToCellDimension(
                           $img_w,
                           $objPHPExcel->getDefaultStyle()->getFont()
                       )
                   );
                $as->getColumnDimension($col_img_before)->setAutoSize(false);
            }
            if ($col_img_after) {
                $as->getColumnDimension($col_img_after)
                   ->setWidth(
                       PHPExcel_Shared_Drawing::pixelsToCellDimension(
                           $img_w,
                           $objPHPExcel->getDefaultStyle()->getFont()
                       )
                   );
                $as->getColumnDimension($col_img_after)->setAutoSize(false);
            }

            // foto rak NDB
            $rakBefore = $ID_FOTO_BEFORE ? $getRakNdb($dt->temp_id, $dt->idproduk, $ID_FOTO_BEFORE) : [];
            $rakAfter  = $ID_FOTO_AFTER  ? $getRakNdb($dt->temp_id, $dt->idproduk, $ID_FOTO_AFTER)  : [];

            if ($col_img_rak_before && !empty($rakBefore['foto_rak_ndb'])) {
                $img = $makeAbs($rakBefore['foto_rak_ndb']);
                if (file_exists($img)) {
                    excelDrawImage($as, $col_img_rak_before . $row, $img, $img_w, $img_h);
                }
            }
            if ($col_img_rak_after && !empty($rakAfter['foto_rak_ndb'])) {
                $img = $makeAbs($rakAfter['foto_rak_ndb']);
                if (file_exists($img)) {
                    excelDrawImage($as, $col_img_rak_after . $row, $img, $img_w, $img_h);
                }
            }

            // foto produk before/after
            $fotoBefore = $ID_FOTO_BEFORE ? (getFotoActivitySmd($dt->idproduk, $ID_FOTO_BEFORE, $dt->temp_id, $tabel) ?: []) : [];
            $fotoAfter  = $ID_FOTO_AFTER  ? (getFotoActivitySmd($dt->idproduk, $ID_FOTO_AFTER , $dt->temp_id, $tabel) ?: []) : [];

            if ($col_img_before && !empty($fotoBefore['foto'])) {
                $img = $makeAbs($fotoBefore['foto']);
                if (file_exists($img)) {
                    excelDrawImage($as, $col_img_before . $row, $img, $img_w, $img_h);
                }
            }
            if ($col_img_after && !empty($fotoAfter['foto'])) {
                $img = $makeAbs($fotoAfter['foto']);
                if (file_exists($img)) {
                    excelDrawImage($as, $col_img_after . $row, $img, $img_w, $img_h);
                }
            }

            $row++;
        }
    }

    // Output file
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');

    if (ob_get_length()) {
        @ob_end_clean();
    }

    $namaFile = 'Laporan Activity SMD Tanggal ' . date('d m Y') . '.xlsx';

    header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
    header("Cache-Control: no-store, no-cache, must-revalidate");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $namaFile . '"');

    $objWriter->save("php://output");
    exit;
}

   public function print_png()
    {
        log_message('error', 'print_png() START method=' . $this->input->method(true));

        // ===== Filter (controller = data supplier) =====
        // Tetap pakai get_post supaya aman baik untuk AJAX (POST) maupun fallback (GET)
        $filter = [
            'idregional'   => $this->input->get_post('idregional'),
            'idarea'       => $this->input->get_post('idarea'),
            'idteamleader' => $this->input->get_post('idteamleader'),
            'idsales'      => $this->input->get_post('idsales'),
            'datefrom'     => $this->input->get_post('datefrom'),
            'dateto'       => $this->input->get_post('dateto'),
            'opsitampil'   => $this->input->get_post('opsitampil'),
            'idprovinsi'   => $this->input->get_post('idprovinsi'),
            'idkabupaten'  => $this->input->get_post('idkabupaten'),
            'idkecamatan'  => $this->input->get_post('idkecamatan'),
            'idkelurahan'  => $this->input->get_post('idkelurahan'),
            'idjenisphoto' => $this->input->get_post('idjenisphoto'),
        ];
        log_message('error', 'print_png() filter: ' . json_encode($filter));

        // Set variabel model (tabel, kolom order/search, dan filter)
        $this->Model_laporanfotoactivitysmd->set_variable(
            $this->tabel,
            $this->column_order,
            $this->column_search,
            $this->order,
            $filter
        );

        // Ambil SEMUA data (get_datatables_png TIDAK pakai LIMIT)
        $list = $this->Model_laporanfotoactivitysmd->get_datatables_png();

        if (!is_array($list) || !count($list)) {
            show_error('Tidak ada data untuk periode/filter ini.');
            return;
        }
        log_message('error', 'print_png() total row: ' . count($list));

        // ===== Lengkapi data yang dibutuhkan library (DATA ONLY) =====

        // Bentuk URL lampiran (file lokal -> base_url)
        $mkUrlLampiran = function($filename) {
            $v = trim((string)$filename);
            if ($v === '') return '';
            if (preg_match('~^https?://~i', $v)) return $v;
            return base_url('assets/images/lampiran/' . ltrim($v,'/'));
        };

        $i = 0;
        foreach ($list as &$row) {
            $i++;

            // ===== Ambil detail BEFORE / AFTER dari model (anti N+1) =====
            $beforeRow = is_array($row->before_detail ?? null) ? $row->before_detail : [];
            $afterRow  = is_array($row->after_detail  ?? null) ? $row->after_detail  : [];

            // ---- Sumber raw nama file/URL foto produk (ambil dari berbagai kemungkinan)
            $rawBefore = '';
            $rawAfter  = '';

            if (isset($row->FotoBefore))     $rawBefore = (string)$row->FotoBefore;
            elseif (isset($row->fotobefore)) $rawBefore = (string)$row->fotobefore;

            if (isset($row->FotoAfter))      $rawAfter = (string)$row->FotoAfter;
            elseif (isset($row->fotoafter))  $rawAfter = (string)$row->fotoafter;

            // Fallback ke detail from model jika di row utama kosong
            if ($rawBefore === '' && !empty($beforeRow['foto'])) $rawBefore = (string)$beforeRow['foto'];
            if ($rawAfter  === '' && !empty($afterRow['foto']))  $rawAfter  = (string)$afterRow['foto'];

            // ---- Bangun URL/path final untuk foto produk
            $row->foto_before_path = $rawBefore !== '' ? $mkUrlLampiran($rawBefore) : '';
            $row->foto_after_path  = $rawAfter  !== '' ? $mkUrlLampiran($rawAfter)  : '';

            // **PENTING**: field utama agar library mengambil URL bukan nama file mentah
            if ($row->foto_before_path !== '') $row->FotoBefore = $row->foto_before_path;
            if ($row->foto_after_path  !== '') $row->FotoAfter  = $row->foto_after_path;

            // ---- Rak NDB (DATA) – kombinasi data dari detail + row utama
            $row->ket_rak_before = (string)($beforeRow['keterangan_rak_ndb'] ?? ($row->ket_rak_before ?? ''));
            $row->ket_rak_after  = (string)($afterRow['keterangan_rak_ndb']  ?? ($row->ket_rak_after  ?? ''));

            $row->foto_rak_before_path = !empty($beforeRow['foto_rak_ndb'])
                ? $mkUrlLampiran($beforeRow['foto_rak_ndb'])
                : ($row->foto_rak_before_path ?? '');

            $row->foto_rak_after_path = !empty($afterRow['foto_rak_ndb'])
                ? $mkUrlLampiran($afterRow['foto_rak_ndb'])
                : ($row->foto_rak_after_path ?? '');

            // ---- Lokasi display → lokasidisp
            if (!isset($row->lokasidisp) || $row->lokasidisp === '') {
                if (isset($row->lokasidisplay))      $row->lokasidisp = (string)$row->lokasidisplay;
                elseif (isset($row->lokasi_display)) $row->lokasidisp = (string)$row->lokasi_display;
                elseif (isset($row->lokasi))         $row->lokasidisp = (string)$row->lokasi;
                else                                  $row->lokasidisp = '';
            }

            // ---- Stok + Growth
            $qtyBefore = isset($beforeRow['qty'])
                ? (float)$beforeRow['qty']
                : (is_numeric($row->QtyBefore ?? null) ? (float)$row->QtyBefore : 0);

            $qtyAfter  = isset($afterRow['qty'])
                ? (float)$afterRow['qty']
                : (is_numeric($row->QtyAfter  ?? null) ? (float)$row->QtyAfter  : 0);

            $row->stok_before_fmt = number_format($qtyBefore, 0, ',', '.');
            $row->stok_after_fmt  = number_format($qtyAfter , 0, ',', '.');
            $growth = ($qtyBefore == 0) ? 0 : ($qtyAfter - $qtyBefore) / $qtyBefore;
            $row->growth_fmt = number_format($growth, 2, ',', '.');

            log_message(
                'error',
                sprintf(
                    'row#%d FB=%s FA=%s RakB=%s RakA=%s',
                    $i,
                    $row->FotoBefore ?? '',
                    $row->FotoAfter ?? '',
                    $row->foto_rak_before_path ?? '',
                    $row->foto_rak_after_path ?? ''
                )
            );
        }
        unset($row);

        log_message('error', 'print_png() data prepared, render via SmdPngReport');

        // ===== Serahkan SEMUA UI ke library LANDSCAPE (SmdPngReportLandscape) =====
        $this->load->library('png/SmdPngReportLandscape');

        // Ambil opsi/layout via query; filename + mode juga
        // (parseRequest masih baca dari GET, tapi 'mode' kita override dengan get_post di bawah)
        list($opt, $theme, $filename, $mode) = SmdPngReportLandscape::parseRequest($this->input->get());
        $mode = strtolower((string)($this->input->get_post('mode') ?: $mode));
        log_message('error', 'print_png() mode=' . $mode);

        $rep = new SmdPngReportLandscape($opt, $theme);
        $rep->setData($list)->setFilter($filter);

        // kalau filename kosong, pakai default dari library:
        // Laporan_Activity_Smd_Tanggal_YYYYMMDD.png
        if (!$filename) {
            $filename = $rep->getDownloadFilename();
        }

        // ===== Mode JSON → kembalikan pages base64 =====
        if ($mode === 'json') {
            $pages = $rep->renderAllPagesBase64(6); // PNG quality 0..9
            if (empty($pages)) {
                return $this->output->set_status_header(500)
                    ->set_content_type('application/json')
                    ->set_output(json_encode(['ok'=>false,'error'=>'Gagal merender halaman PNG']));
            }
            $rowsInfo = $rep->rowsInfo();
            $capacity = $rep->pageCapacityProbe();

            return $this->output->set_content_type('application/json')
                ->set_output(json_encode([
                    'ok'            => true,
                    'filename'      => $filename,      // base name, tanpa .png, tanpa _1_of_2
                    'pages'         => $pages,         // [{index, base64, width, height}, ...]
                    'rows_info'     => $rowsInfo,
                    'page_capacity' => $capacity,
                ]));
        }

        // stream PNG tunggal
        $safeName = preg_replace('/[^\w\-.]+/','_', $filename);
        if (stripos($safeName, '.png') === false) {
            $safeName .= '.png';
        }
        header('Content-Disposition: attachment; filename="'.$safeName.'"');

        $img = $rep->renderImage();
        if (empty($img['im'])) {
            show_error('Gagal membuat PNG.');
            return;
        }

        $rep->outputPng($img['im']);
    }

    function getRegional()
    {
        // Filters
        $filter = $this->inputf->post();

        // Query
        $data["results"] = $this->Model_laporanfotoactivitysmd->getRegional($filter);

        // Output
        $this->output
            ->set_content_type("application/json")
            ->set_output(json_encode($data));
    }

    function getArea()
    {
        // Filters
        $filter = $this->input->post();

        // Query
        $data["results"] = $this->Model_laporanfotoactivitysmd->getArea($filter);

        // Output
        $this->output
            ->set_content_type("application/json")
            ->set_output(json_encode($data));
    }

    function getTeamLeader()
    {
        // Filters
        $filter = $this->input->post();

        // Query
        $data["results"] = $this->Model_laporanfotoactivitysmd->getTeamLeader($filter);

        // Output
        $this->output
            ->set_content_type("application/json")
            ->set_output(json_encode($data));
    }

    function getSales()
    {
        // Filters
        $filter = $this->input->post();

        // Query
        $data["results"] = $this->Model_laporanfotoactivitysmd->getSales($filter);

        // Output
        $this->output
            ->set_content_type("application/json")
            ->set_output(json_encode($data));
    }

    function getJenisPhoto()
    {
        // Filters
        $filter = $this->input->post();

        // Query
        $data["results"] = $this->Model_laporanfotoactivitysmd->getJenisPhoto($filter);

        // Output
        $this->output
            ->set_content_type("application/json")
            ->set_output(json_encode($data));
    }
}
