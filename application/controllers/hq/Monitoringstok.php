<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Monitoringstok extends CI_Controller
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


        //set manualy
        $this->scope  = "hq";
        $this->lastversion = getLastVersion();
        $this->isglobal = "Y";
        //  $this->load->model($this->scope.'/Model_monitoringstok');
        $this->load->model('global/Model_monitoringstok');
        //  $this->folderview = "monitoringstok";
        $this->folderview = ($this->isglobal == "Y") ? "global/monitoringstok" : $this->scope . "/monitoringstok";
        $this->things = "Monitoringstok";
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
            "minified" => false,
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
            "tampilkolom" => array("#","Nama", "Kategori", "Merk", "Satuan"),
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
        $this->tabel = "m_barang a";
        $this->column_order = array(null, null, "a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompokbarang", "");
        $this->column_search = array("a.kode", "a.nama", "f.type", "c.merk", "g.satuan", "h.kategori", "d.kelompokbarang");
        $this->order = array("a.idkategori" => "asc", "a.idtype" => "asc", "a.idmerk" => "asc", "a.idsatuan" => "asc");

        //untuk select kolom nm = harus sama dengan nama kolom di base_tabel
        //"tampilkolom" => array("#","Action" ,"Kode","Nama","Merk","Kelompok","Jenis","PPN"),
        $idkelompokmonitoringstok = getIdKelompokBarang("STOK OUTLET");
        $this->ie_items = array(
            // array("nm" => "kode", "label" => "Kode", "maxlength" => 50 ,
            //     "jns"  => "text", "readonly" => false,
            //     "unik" => "Y", "required" => "Y"),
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
                "customquery" => "select id,kelompokbarang from m_kelompokbarang where isdeleted=0 and kelompokbarang='STOK OUTLET'",
                "base_kolom" => "kelompokbarang", "base_tabel" => "m_merkbarang",
                "unik" => "T", "required" => "Y"
            ),

            array(
                "nm" => "idtype", "label" => "Type", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki 
                                 from 
                                 m_typebarang a 
                                 left join m_kategoribarang b 
                                 on a.idkategori=b.id 
                                 where a.isdeleted=0",
                "base_kolom" => "iki", "base_tabel" => "",
                "unik" => "T", "required" => "Y"
            ),


            array(
                "nm" => "idmerk", "label" => "Merk", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,merk from m_merkbarang where isdeleted=0",
                "base_kolom" => "merk", "base_tabel" => "m_merkbarang",
                "unik" => "T", "required" => "Y"
            ),

            array(
                "nm" => "idsatuan", "label" => "Satuan", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,satuan from m_satuanbarang where isdeleted=0",
                "base_kolom" => "satuan", "base_tabel" => "m_merkbarang",
                "unik" => "T", "required" => "Y"
            ),
            array("nm" => "contentgambar", "label" => "Gambar", "maxlength" => 3,
                "jns" => "croppie", "readonly" => false,
                "croppie" => array(
                    "judul" => "Upload Foto",
                    "tipe" => "CropFoto",
                    "catatan" => "",
                    "folderimage" => "assets/images",
                    "image_id" => "showpreview3",
                    "data" => array(
                                "camera"      => true,
                                "div_id"      => "uploadprofil3", //harus beda
                                "input_id"    => "uploadimage3",
                                "imagebase64" => "imagebase64",
                                "btnupload"   => "btnupload3", //harus beda
                                "formupload"  => "formcinta",
                                "type"        => "square", //circle\
                                "viewport"    => array("width" => "200", "height" => "200"),  //tinggi 33, lebar 41.5  * 13
                                "boundary"    => array("width" => "210", "height" => "210"),
                                "control"     => "Tools",
                                "modal_id"    => "modalcroppie3", //harus beda
                                "modal_body"  => "modal_body3", //harus beda
                                "image_id"    => "showpreview3",
                                )
                    ),
                    "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
                        "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
                        "unik" => "T", "required" => "Y"),
            array(
                "nm" => "kodebarcode",

                "label" => "Kode Barcode",
                "maxlength" => 100,
                "jns"  => "text",
                "readonly" => false,
                "unik" => "Y",
                "required" => "T"
            ),


            // array("nm" => "idmonitoringstokpusat", "label" => "Nama monitoringstokpusat Di Outlet", "maxlength" => 100,
            // "jns" => "selcustomquery", "readonly" => false,
            // "customquery" => "select id,nama from m_barang where isdeleted=0 and idkelompok='$idkelompokmonitoringstok'",
            // "base_kolom" => "kategori","base_tabel"=>"m_merkbarang",
            // "unik" => "T", "required" => "Y"), 




            /*
                array("nm" => "idsuplier", "label" => "Suplier", "maxlength" => 100,
                "jns" => "selcustomquery", "readonly" => false,
                "customquery" => "select id,nama from m_suplier where isdeleted=0",
                "base_kolom" => "nama","base_tabel"=>"m_merkbarang",
                "unik" => "T", "required" => "Y"),
                array("nm" => "ppn", "label" => "PPN", "maxlength" => 50,
                "jns"  => "checkbox", "readonly" => false,
                "unik" => "T", "required" => "Y"),    
                */
        );
    }

    public function createQrCode()
    {
        $ko = $this->db->query("select kode from m_barang where isdeleted=0")->result_array();

        foreach ($ko as $k) {
            $kode = $k["kode"];
            qrcodemake($kode);
            echo "$kode sdh dibuat <br>";
        }
    }

    public function downloadTemplate()
    {

        $this->load->helper('download');
        $data = file_get_contents('./excel/templateuploadbarang.xlsx');
        force_download("Template Upload Barang.xlsx", $data);
    }
    public function uploadexcel()
    {
        //link for phpspreadsheet --> https://www.warungbelajar.com/membuat-laporan-excel-dengan-phpspreadsheet-di-codeigniter.html

        $fileName = $_FILES["file"]["name"];
        $extension = pathinfo($fileName, PATHINFO_EXTENSION);
        $fileTemp = $_FILES["file"]["tmp_name"];
        $fileType = $_FILES["file"]["type"];
        $fileSize = $_FILES["file"]["size"];

        $file = date("YmdHis");
        $nmfile = $file . '.' . $extension;
        $filetujuan = "upload/" . $nmfile;
        $Sukses = "Y";
        $Pesan = "";

        if (move_uploaded_file($fileTemp, $filetujuan)) {

            //  $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($filetujuan);

            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();

            $reader->setLoadAllSheets();
            $spreadsheet = $reader->load($filetujuan);

            $sheet     = $spreadsheet->getSheet(0)->toArray();
            // print_r($sheet);
            $tabel = "m_barang";
            for ($i = 1; $i < count($sheet); $i++) {
                $namabarang = str_replace("'", "\'", trim($sheet[$i][1]));
                $kelompok   = trim($sheet[$i][2]);
                $kategori   = trim($sheet[$i][3]);
                $type       = trim($sheet[$i][4]);
                $merk       = trim($sheet[$i][5]);
                $satuan     = trim($sheet[$i][6]);

                if ($namabarang == "") {
                    continue;
                }

                //CEK APAKAH BARANG SDH 
                $ada = $this->db->query("select * from m_barang where isdeleted=0 and nama='$namabarang'")->num_rows();
                if ($ada > 0) {
                    continue;
                }

                $idkelompokbarang = getIdKelompokBarang($kelompok);

                if ($idkelompokbarang == "0") {
                    $Sukses = "T";
                    $Pesan  = "Baris ke $i kelompok barang $kelompok tidak ada di master";
                    break;
                }

                if ($Sukses == "Y") {

                    $idkategori = getIdKategoriBarang($idkelompokbarang, $kategori);
                    if ($idkategori == "0") {
                        $Sukses = "T";
                        $Pesan  = "Baris ke $i kategori $kategori untuk kelompok $kelompok tidak ada di master";
                        break;
                    }
                }

                if ($Sukses == "Y") {

                    $idtype = getIdTypeBarang($idkategori, $type);
                    if ($idtype == "0") {
                        $Sukses = "T";
                        $Pesan  = "Baris ke $i type $type untuk kategori $kategori tidak ada di master";
                        break;
                    }
                }
                if ($Sukses == "Y") {

                    $idmerk = getIdMerkBarang($merk);
                    if ($idmerk == "0") {
                        $Sukses = "T";
                        $Pesan  = "Baris ke $i merk $merk  tidak ada di master";
                        break;
                    }
                }
                if ($Sukses == "Y") {

                    $idsatuan = getIdSatuanBarang($satuan);
                    if ($idsatuan == "0") {
                        $Sukses = "T";
                        $Pesan  = "Baris ke $i satuan $satuan  tidak ada di master";
                        break;
                    }
                }

                if ($Sukses == "Y") {
                    $this->db->trans_begin();

                    $data["idkelompok"] = $idkelompokbarang;
                    $data["idkategori"] = $idkategori;
                    $data["idtype"] = $idtype;
                    $data["idsatuan"] = $idsatuan;
                    $data["nama"] = $namabarang;
                    $data["idmerk"] = $idmerk;
                    // $idkategori = $this->input->post("idkategori");
                    $kodebarang = setKodeBarang($idkategori, $idtype);

                    $data["kode"]       = $kodebarang;
                    $data["idjenis"]    = "1";
                    $k                  = $this->db->query("select ifnull(max(num),0)+1 as maxnum from $tabel where isdeleted=0")->row_array();
                    $data["num"]        = $k["maxnum"];
                    $data['isdeleted']  = 0;
                    $data['useri']      = $this->session->userdata("username");
                    $data['iduseri']    = $this->session->userdata("iduser");
                    $data['created']    = date('Y-m-d H:i:s');
                    $this->db->set('id', 'UUID()', FALSE);
                    $this->db->insert("m_barang", $data);
                }

                $this->db->trans_commit();
            }


            $hasil    = array('Sukses' => $Sukses, 'Pesan' => $Pesan);
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($hasil));
        }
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
        $master = $this->master;
        $divisis = $this->db->query("select * from divisi where  isdeleted=0")->num_rows();
        $xy = 5;
        $rightkolom = [];
        for ($i=0; $i < $divisis; $i++) { 
            # code...
            $rightkolom[] = $xy++;
        }

        $master["rightkolom"] = $rightkolom;

        $data['master'] = $master;
        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
        $iduser         = $this->session->userdata("iduser");
        $user           = $this->db->query("select * from m_user where id='$iduser'")->row_array();
        $data["user"]   = $user;
        $data["namastore"] = $namastore;
        $data["csspagelevel"] = array(
            "assets/plugins/croppie/croppie.css",
            "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
            "assets/plugins/gritter/css/jquery.gritter.css",
            "assets/plugins/bootstrap-select/bootstrap-select.css",
            "assets/plugins/DataTables/media/css/dataTables.bootstrap.min.css",
            "assets/plugins/DataTables/extensions/Buttons/css/buttons.bootstrap.min.css",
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
            "assets/plugins/croppie/croppie.js",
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
            // "assets/plugins/DataTables/extensions/Responsive/js/dataTables.responsive.min.js",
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
            "assets/js/app/tabel/tabel".$this->master["controller"].".js?version=" . $this->lastversion,
            "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=" . $this->lastversion,
            "assets/js/app/firebase.js?version=" . $this->lastversion,
        );

        $ikanoutletShow = barangShow();

        $crop_ie = "";
        foreach($this->ie_items as $ik){
           
            $jns = $ik["jns"];
            if($jns=="croppie"){
              
                $detail = $ik["croppie"];
                $cropscript = cropScript($ik);
                $image_id = $detail["data"]["image_id"];
                $modal_id = $detail["data"]["modal_id"];
                $crop_ie .="
                $(document).on('click','#$image_id',function(e){
                    $('#$modal_id').modal({
                        backdrop: 'static',
                        keyboard: false  // to prevent closing with Esc button (if you want this too)
                      })
                })
                $(document).on('shown.bs.modal','#$modal_id',function(e){
                   $cropscript
                })
                ";
            }elseif($jns=="uploadpdf"){
                $nm_id      = $ik["nm"];
                $idupload   = $nm_id."_uploadpdf";
                $scope      = $this->master["scope"];
                $controller = $this->master["controller"];
                $linkupload = base_url()."Tools/upload_pdf";

                $crop_ie .= "$(document).on('change','#$idupload',function(e){
                                var ext = $('#$idupload').val().split('.').pop().toLowerCase();
                                var size = this.files[0].size;
                                var ukuran = Number(size);
                                if (ukuran > 20000000) {
                                    swal('Gagal', 'Max File Size adalah 2Mb', 'warning');
                                    $('#$idupload').filestyle('clear');
                                } else if ($.inArray(ext, ['pdf']) == -1) {
                                    sweetAlert({
                                        title: 'Warning!',
                                        text: 'Bukan File PDF',
                                        type: 'warning'
                                    });
                                    $('#$idupload').filestyle('clear');
                                } else {
                                    var file_data = $('#$idupload').prop('files')[0];
                                    var form_data = new FormData();
                                    form_data.append('file', file_data);
                                    $.ajax({
                                        url: '$linkupload',
                                        dataType: 'text', // what to expect back from the PHP script, if anything
                                        cache: false,
                                        contentType: false,
                                        processData: false,
                                        data: form_data,
                                        type: 'post',
                                        success: function(msg) {
                                            console.log(msg);
                                            var hasil = JSON.parse(msg);
                                            var namafile = hasil.nama;
                                            // alert(namafile);
                                            $('#$nm_id').val(namafile);
                                        }
                                    });
                                }
                            });";
            }
        }

       
        $data["customscript"] = "Tabel.init('" . base_url() . "');
                                  Sevensmarts.init('" . base_url() . "');
                                  Highlight.init();
                                  $crop_ie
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

    public function ajax_list()
    {
        $tabel = $this->tabel;
        $column_order = $this->column_order;
        $column_search = $this->column_search;
        $order = $this->order;
        $this->Model_monitoringstok->set_variable($tabel, $column_order, $column_search, $order);
        $list = $this->Model_monitoringstok->get_datatables();
        // echo $this->db->last_query();
        $data = array();
        $no = $_POST['start'];
        $master = $this->master;

        foreach ($list as $dt) {
            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $dt->nama;
            $row[] = $dt->kategori;
            $row[] = $dt->merk;
            $row[] = $dt->satuan;
            $dtdivisi = $this->db->query("select * from divisi where isdeleted=0 order by num asc")->result_array();

            foreach($dtdivisi as $d){
                $iddivisi = $d["id"];
                $dtakum   = getAkumBarang($dt->id,$iddivisi);
                $limits   = getLimitStok($dt->id,$iddivisi);
                $s_akhir  = $dtakum["s_akhir"];

                if($limits==-1){
                    $btn = "<button class='btn btn-default btn-xs' data-toggle='tooltip' title='Limit Stok Belum Disetting' >".convMoney($s_akhir)."</button>";
                }else{
                    if(($s_akhir-$limits)>7){
                        $ket = "Stok Aman (Limit $limits)";
                        $btn = "<button class='btn btn-success btn-xs' data-toggle='tooltip' title='$ket'>".convMoney($s_akhir)."</button>";
                    }elseif(($s_akhir-$limits)<7 && ($s_akhir-$limits)>0){
                        $ket = "Stok Mendekati Limit (Limit $limits)";
                        $btn = "<button class='btn btn-warning btn-xs' data-toggle='tooltip' title='$ket'>".convMoney($s_akhir)."</button>";
                    }elseif($s_akhir < $limits){
                        $ket = "Stok Dibawah Limit (Limit $limits)";
                        $btn = "<button class='btn btn-danger btn-xs' data-toggle='tooltip' title='$ket'>".convMoney($s_akhir)."</button>";
                    }
                }
                $row[]  =$btn;
            }
            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_monitoringstok->count_all(),
            "recordsFiltered" => $this->Model_monitoringstok->count_filtered(),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function multihargamultisatuan()
    {
        $kopjudul      = getKopJudul();
        $master        = $this->master;
        $judul         = "Setting Multi Harga Multi Satuan";
        $data["scope"] = $this->scope;
        $namastore     = "";

        if ($this->scope == "store") {
            $iddivisi = $this->session->userdata("iddivisi");
            $div = $this->db->query("select * from divisi where id='$iddivisi'")->row_array();
            $namastore = $div["name"];
        }

        $this->session->set_userdata(
            array(
                "menuaktif" => $master["menuparent"], //khusus home tampilkan
                "submenuaktif" => $master["menu"], //khusus home tampilkan
                "judul" => $judul . ' | ' . $kopjudul
            )
        );

        $master           = $this->master;

        $data['master']    = $master;
        $data["idt"]       = $this->db->query("select * from identitas where idaplikasi='" . getIdAplikasi(COMPANY_ID) . "'")->row_array();
        $iduser            = $this->session->userdata("iduser");
        $user              = $this->db->query("select * from m_user where id='$iduser'")->row_array();
        $data["user"]      = $user;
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
            "assets/css/sevensmarts.css?version=" . $this->lastversion,
            "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.css",
            "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
            "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.css",
            "assets/plugins/bootstrap-combobox/css/bootstrap-combobox.css",
            "assets/plugins/x-editable-bs4/dist/bootstrap4-editable/css/bootstrap-editable.css",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/address/address.css",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/typeaheadjs/lib/typeahead.js-bootstrap.css"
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

            "assets/plugins/x-editable-bs4/dist/bootstrap4-editable/js/bootstrap-editable.min.js",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/address/address.js",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/typeaheadjs/lib/typeahead.js",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/typeaheadjs/typeaheadjs.js",
            "assets/plugins/x-editable-bs4/dist/inputs-ext/wysihtml5/wysihtml5.js",
            "assets/js/simple.money.format.js",
            "assets/js/number-divider.js",

            "assets/plugins/select2/dist/js/select2.min.js",
            "assets/js/number-divider.js",
            "assets/js/app/sevensmarts.js?version=" . $this->lastversion,
            "assets/js/app/firebase.js?version=" . $this->lastversion,
        );
        $data["customscript"] = "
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
            $this->load->view($this->folderview . "/multihargamultisatuan");
            $this->load->view('global/modalscope');
            $this->load->view("global/modalwidth");
        } else {
            $this->load->view("global/forbidden");
        }
        $this->load->view("global/footer");
    }

    public function ieM7()
    {
        $action = $this->input->post('action');
        $id = $this->input->post("id");
        $data['act'] = $action;
        $data['master'] = $this->master;
        if ($action == "edit") {
            $dt = $this->db->query("select * from m_barang where id='$id'")->row_array();
            $idkelompok = $dt["idkelompok"];
            $query = "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki 
                        from 
                        m_typebarang a 
                        left join m_kategoribarang b 
                        on a.idkategori=b.id 
                        left join m_kelompokbarang c 
                        on b.idkelompokbarang=c.id
                        where a.isdeleted=0 and c.id='$idkelompok'";
        } else {

            $query = "select a.id,concat(b.kode,' - ',b.kategori,' - ',a.urut,' - ',a.type) as iki 
                        from 
                        m_typebarang a 
                        left join m_kategoribarang b 
                        on a.idkategori=b.id 
                        left join m_kelompokbarang c 
                        on b.idkelompokbarang=c.id
                        where a.isdeleted=0 and a.id='kosong'";
        }

        $ie_items = $this->ie_items;
        $ie_items[2]["customquery"] = $query;
        $data['items'] = $ie_items;
        return $this->load->view($this->folderview . '/ieM7', $data);
    }

    public function savehargajual()
    {

        $hasil = $this->Model_monitoringstok->savehargajual();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function savesatuanjual()
    {

        $hasil = $this->Model_monitoringstok->savesatuanjual();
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
        $data["idbarang"] = $this->input->post("id");
        $data["rec"] = $this->db->query("select * from m_barang where id='$id'")->row_array();
        return $this->load->view($this->folderview . '/sethargajual', $data);
    }

    public function setsatuanjual()
    {
        $id = $this->input->post("id");
        $data["idbarang"] = $this->input->post("id");
        $datamonitoringstok       = $this->db->query("select a.*,b.satuan from m_barang a left join m_satuanbarang b 
                                        on a.idsatuan=b.id where a.id='$id'")->row_array();
        $data["idsatuandefault"] = $datamonitoringstok["idsatuan"];
        $data["satuan"]   = $datamonitoringstok["satuan"];
        $data["rec"]      = $datamonitoringstok;
        return $this->load->view($this->folderview . '/setsatuanjual', $data);
    }


    public function saveM7()
    {
        $master = $this->master;

        $items = $this->ie_items;

        // if(COMPANY_ID=="BLESSCOMSHOP" || COMPANY_ID=="AJARBAKUL"){

        // }else{
        //     array_shift($items);
        // }



        $hasil = $this->Model_monitoringstok->saveM7($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function printData()
    {
        //jika digunakan terus menerus lebih baik load ini ditaruh di auto load
        $this->load->library("Excel/PHPExcel");
        //membuat objek PHPExcel
        //  $objPHPExcel = new PHPExcel();
        $fileType = 'Excel2007';
        $fileName = 'excel/Lapstokcitrautama.xlsx';

        // Read the file
        $objReader = PHPExcel_IOFactory::createReader($fileType);
        $objPHPExcel = $objReader->load($fileName);

        $jamcetak = date('d-m-Y H:i:s');
        $user = $this->session->userdata("username");
        $ketcetak = $jamcetak . ' - ' . $user;

        $iddivisi = $this->input->post("iddivisi");
        $divisi = getDivisiById($iddivisi);
        
        // $bulan = $this->uri->segment(4);
        // if($bulan==""){
        //     $bl = date("m");
        //     $th = date("Y");
        // }else{
        //     $conv = explode("-",$bulan);
        //     $th   = $conv[0];
        //     $bl   = $conv[1];
        // }
        $bl = date("m");
        $th = date("Y");

        $periode = blnIndo(intval($bl),"1")." ".$th;//tglXIndonesia(date("Y-m-d"));

        //$objPHPExcel->setActiveSheetIndex(0)->setCellValue('A1', "LAPORAN HISTORI PEKERJAAN ".$id_tahun)

        $jmlharga = $this->db->query("select * from m_typeharga where isdeleted=0 order by num asc")->result_array();
        $colar = indexAbjad();
        $ur_ab = 11;
        
        foreach($jmlharga as $jm){
            $th = $jm["type"];
            $ur_ab ++;
            $kol = $colar[$ur_ab];
            $lastkol = $kol;
            $objPHPExcel->setActiveSheetIndex(0)->setCellValue($kol."5", $th);
        }
       
        $idkelompokikan = getIdKelompokBarang("STOK OUTLET");

        $query = "SELECT a.*, b.jenisbarang, c.merk, d.kelompokbarang, ifnull(e.namanya, '') as suplierX, 
                 ifnull(i.s_akhir, 0) as saldoakhir, ifnull(e.harga, '') as hargabeliX, f.type, g.satuan, 
                 h.kategori FROM m_barang a 
                 LEFT JOIN m_jenisbarang b ON a.idjenis=b.id 
                 LEFT JOIN m_merkbarang c ON a.idmerk=c.id 
                 LEFT JOIN m_kelompokbarang d ON a.idkelompok=d.id 
                 LEFT JOIN m_typebarang f ON a.idtype=f.id 
                 LEFT JOIN m_satuanbarang g ON a.idsatuan=g.id 
                 LEFT JOIN m_kategoribarang h ON a.idkategori=h.id 
                 LEFT JOIN (select a.*,concat(b.kode,' - ',b.nama) as namanya from hargabelibarang a 
                           left join m_suplier b on a.idsuplier=b.id where a.ypakai='Y' ) e ON e.idbarang=a.id 
                 LEFT JOIN (select a.* from stok_bulanan a where a.iddivisi='$iddivisi' and a.tahun='$th' and a.bulan='$bl' ) i ON i.idbarang=a.id 
                 WHERE a.isdeleted = 0 and
                 d.id='$idkelompokikan'
                 
                 ORDER BY d.kelompokbarang asc,h.kategori asc,a.nama asc";
                 //$this->db->order_by("d.id asc,h.id asc,f.id asc,c.id asc");   
        
        $dtcell = array();
        $tm = templateExcel();

        $topborderdoble = $tm["topborderdoble"];
        $bottomborderthin = $tm["bottomborderthin"];
        $backgroundmerah = $tm["backgroundmerah"];
        $backgroundkuning = $tm["backgroundkuning"];
        $backgroundhijau = $tm["backgroundhijau"];
        $center = $tm["center"];
        $das = $this->db->query($query);
        $no = 0;
        $start = 7;
        $startcell = $start;
        $grandtotal = 0;
        foreach ($das->result() as $dt) {
            ++$no;
            ++$start;
            $border = $start-1;
            $row = [];
         

            $dtakum = getAkumbarang($dt->id,$iddivisi,$bl,$th);
            $s_akhir  = $dtakum["s_akhir"];
            $id = $dt->id;
            $limits   = getLimitStok($dt->id,$iddivisi);
            $ketlimit = ($limits==-1) ? "Limit Belum Disetting" : $limits;
            // $hrgbarang = getHargaBarang($id);
            $row[] = $no;
            $row[] = $dt->kode;
            $row[] = $dt->nama;
            $row[] = $dt->type;
            $row[] = $dt->satuan;
          
            
            $row[]  = $dtakum["s_awal"];
            $row[]  = $dtakum["debet"];
            $row[]  = $dtakum["kredit"];
            $row[]  = $dtakum["s_akhir"];
            //cek limit 
            $row[]  = $ketlimit;

            $row[]  = $dtakum["hargaperpcs"];
            $row[]  = $dtakum["grandtotal"];

            //cek harga 
            $jmlharga = $this->db->query("select * from m_typeharga where isdeleted=0 order by num asc")->result_array();
            
            foreach($jmlharga as $jh){
                $idtypeharga = $jh["id"];
                $h1 = $this->db->query("select ifnull(harga,0) as harga from hargajualbarang where idbarang='$id' and idtypeharga='$idtypeharga'")->row_array();
                $row[] = $h1["harga"];
            }
          
            $grandtotal += $dtakum["grandtotal"];
            $objPHPExcel->getActiveSheet()->getStyle("A".$border.":".$lastkol.$border)->applyFromArray($bottomborderthin);

            if($limits==-1){
                $objPHPExcel->getActiveSheet()->getStyle("I".$border.":I".$border)->getFill()->applyFromArray($backgroundmerah);
            }else{
                if(($s_akhir-$limits)>7){
                    $objPHPExcel->getActiveSheet()->getStyle("I".$border.":I".$border)->getFill()->applyFromArray($backgroundhijau);
                    $objPHPExcel->getActiveSheet()->getStyle("B".$border.":B".$border)->getFill()->applyFromArray($backgroundhijau);
                }elseif(($s_akhir-$limits)<7 && ($s_akhir-$limits)>0){
                    $objPHPExcel->getActiveSheet()->getStyle("I".$border.":I".$border)->getFill()->applyFromArray($backgroundkuning);
                    $objPHPExcel->getActiveSheet()->getStyle("B".$border.":B".$border)->getFill()->applyFromArray($backgroundkuning);
                }elseif($s_akhir < $limits){
                    $objPHPExcel->getActiveSheet()->getStyle("I".$border.":I".$border)->getFill()->applyFromArray($backgroundmerah);
                    $objPHPExcel->getActiveSheet()->getStyle("B".$border.":B".$border)->getFill()->applyFromArray($backgroundmerah);
                }
            }

            
            array_push($dtcell, $row);

        }

        $namainstansi = strtoupper(getIdentity("nama_web"));

        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', $namainstansi);
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A2', "Lokasi ".$divisi);
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A3', "Periode ".$periode);
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A4', "Cetak : ".$ketcetak);
  
        $as = $objPHPExcel->getActiveSheet();
        $cellstart = "A".$startcell;
        $as->fromArray(
            $dtcell, // The data to set
            null, // Array values with this value will not be set
            $cellstart // Top left coordinate of the worksheet range where
            //    we want to set these values (default is A1)
        );

        
        
        $nolast = $no + $startcell + 1;

        //style for total
        $objPHPExcel->getActiveSheet()->getStyle("A".$nolast.":".$lastkol.$nolast)->applyFromArray($topborderdoble);
        $objPHPExcel->getActiveSheet()->mergeCells("A".$nolast.":J".$nolast);
      
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue("K".$nolast, $grandtotal);
         $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue("A".$nolast, "T O T A L");
         $objPHPExcel->getActiveSheet()->getStyle("A".$nolast)->applyFromArray($center);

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
        header("Content-Disposition: attachment;filename=Lapstok$date.xlsx");
        //unduh file
        $objWriter->save("php://output");
        //SaveViaTempFile($objWriter);
    }

    public function saveAkses()
    {
        $hasil = $this->Model_monitoringstok->saveAkses();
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
        $hasil = $this->Model_monitoringstok->hpsM7($tabelmaster, $syarathapus, $id);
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
                    $monitoringstok = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($monitoringstok);
                    if ($banyak == 7) {

                        $type = str_replace("\"", "", $monitoringstok[2]);
                        $merk = str_replace("\"", "", $monitoringstok[3]);
                        $satuan = str_replace("\"", "", $monitoringstok[4]);
                        $kategori = str_replace("\"", "", $monitoringstok[5]);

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
                    $monitoringstok = str_getcsv($line, ",", "\""); // explode(",",$line);
                    $banyak = count($monitoringstok);
                    if ($banyak == 7) {
                        // 0           1,       2        3        4       5          6
                        //"PART_NO","NM_BRG","TY_BRG","MR_BRG","SATUAN","KT_BRG","JML_STOK"
                        $kode             = str_replace("\"", "", $monitoringstok[0]);
                        $nama             = str_replace("\"", "", $monitoringstok[1]);
                        $new["kode"]      = $kode;
                        $new["nama"]      = $nama;
                        $new["useri"]     = $this->session->userdata("username");
                        $new["created"]   = date("Y-m-d H:i:s");
                        $new["ytupload"]  = "Y";
                        $new["isdeleted"] = 0;

                        $type     = str_replace("\"", "", $monitoringstok[2]);
                        $merk     = str_replace("\"", "", $monitoringstok[3]);
                        $satuan   = str_replace("\"", "", $monitoringstok[4]);
                        $kategori = str_replace("\"", "", $monitoringstok[5]);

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
                                $this->db->insert("m_barang", $new);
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
        $hasil = $this->Model_monitoringstok->getType($idkelompok);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
}
