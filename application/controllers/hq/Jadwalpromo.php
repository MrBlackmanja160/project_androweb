<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Jadwalpromo extends CI_Controller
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
        a.temp_id_tabel,a.temp_id_tabelchild,
        a.menu,
        b.id,
        b.menu as menuparent ,
        d.anc as controller_child
        from menu a 
        left join menu b 
        on a.parent=b.id
        LEFT JOIN t_buatform c ON a.temp_id_tabelchild=c.temp_id 
        LEFT JOIN menu d ON c.temp_id=d.temp_id_tabel
        where a.id='$idmenu'")->row_array();


        $idlevel = $this->session->userdata("idlevel");
        $query2 = "select a.add,a.edit,a.delete,a.print from detailakses a 
                   where a.idmenu='$idmenu' and a.idlevel='$idlevel'";
        $akses  = $this->db->query($query2)->row_array();

        //  echo $this->db->last_query();

        $temp_id_tabel = $p["temp_id_tabel"];
        // echo "ini temp_idtabel $temp_id_tabel";
        //cek buat form 
        $dtbuatform = $this->db->query("select * from t_buatform where temp_id=$temp_id_tabel")->row_array();
        $jmlbaris = $dtbuatform["jmlbaris"];
        $jmlkolom = $dtbuatform["jmlkolom"];


        //set manualy
        $this->scope  = "hq";
        $this->lastversion = getLastVersion();
        $this->isglobal = "T";
        ($this->isglobal == "Y") ? $this->load->model('global/Model_jadwalpromo') : $this->load->model($this->scope . '/Model_jadwalpromo');
        $this->folderview = ($this->isglobal == "Y") ? "global/jadwalpromo" : $this->scope . "/jadwalpromo";
        $this->things = "Jadwalpromo";
        $this->master = array(
            "company_id" => COMPANY_ID,
            "temp_id_tabel" => $p["temp_id_tabel"],
            "temp_id_tabelchild" => $p["temp_id_tabelchild"],
            "controller_child" => $p["controller_child"],
            "jmlkolom" => $jmlkolom,
            "jmlbaris" => $jmlbaris,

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
            "tampilkolom" => array("#", "Action", "Satuan Barang"),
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
                array(
                    "tabel" => "m_barang", "relasikolom" => "idsatuan",
                    "pesan_gagal" => "Gagal, Sudah Digunakan di Master Barang"
                ),
            ),
        );
        //variable for model
        $this->tabel = "m_jadwalpromo a";
        $this->column_order = array(null, null, "a.kode", "a.satuan");
        $this->column_search = array("d.text","a.nama","a.namaproduk","a.mekanismepromosi");
        $this->order = array("a.tglawal" => "desc");

        //untuk select kolom nm = harus sama dengan nama kolom di base_tabel

        $temp_id_tabel  = $this->master["temp_id_tabel"];
        $ie_item        = getIEItem($temp_id_tabel, "all", 1);
        //  print_r($ie_item);
        $this->ie_items = $ie_item;

        $dttabel        = showDataTabelNew($temp_id_tabel);
        $this->tabel    = $dttabel["namatabel"]; // $this->tabel;


    }

    public function rasiosatuan()
    {
        $id = $this->input->post("id");
        $data["idbarang"] = $this->input->post("id");
        $databarang       = $this->db->query("select a.*,b.satuan from m_barang a left join m_jadwalpromo b 
                                        on a.idsatuan=b.id where a.id='$id'")->row_array();
        $data["idsatuan"] = $databarang["idsatuan"];
        $data["satuan"]   = $databarang["satuan"];
        $data["rec"]      = $databarang;
        return $this->load->view($this->folderview . '/setsatuanjual', $data);
    }



    public function downloadTemplate()
    {

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $styleArrayFont = [
            'font' => [
                'bold' => true,
            ],
        ];
        $styleArray = [
            // 'font' => [
            //     'bold' => true,
            // ],
            // 'alignment' => [
            //     'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
            // ],
            'borders' => [
                'top' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
                'bottom' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
                'left' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
                'right' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
            // 'fill' => [
            //     'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_GRADIENT_LINEAR,
            //     'rotation' => 90,
            //     'startColor' => [
            //         'argb' => 'FFA0A0A0',
            //     ],
            //     'endColor' => [
            //         'argb' => 'FFFFFFFF',
            //     ],
            // ],
        ];





        //dapetin request terakhir 
        // $rlas = $this->db->query("select temp_id,judul from t_requestdata where status='C' order by num desc limit 1")->row_array();
        // $temp_idrequest = $rlas["temp_id"];
        // $judul = $rlas["judul"];

        // echo $judul;

        $master = $this->master;
        $temp_id_tabel = $master["temp_id_tabel"];
        $tampilkolom = showTampilKolom($temp_id_tabel, "excel");

        // echo json_encode($tampilkolom);

        $queryselect = $tampilkolom["queryselect"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $tabel = $dttabel["namatabel"];
        $judul = $dttabel["judul"];

        //it set manually
        $this->db->select($queryselect);
        $this->db->from("$tabel a");

        $dtfordb = $tampilkolom["dtfordb"];

        foreach ($dtfordb as $d) {
            $customquery = $d["customquery"];
            $alias = $d["alias"];
            $nm = $d["nm"];
            $aliasnya = $alias . ".id";
            $this->db->join("($customquery) $alias", "a.$nm = $aliasnya", "left");
        }

        $this->db->where('a.isdeleted', 0);


        $dtlabel = $tampilkolom["label"];
        $abjad   = indexAbjad();

        for ($i = 0; $i < count($dtlabel); $i++) {
            # code...
            $label = $dtlabel[$i];
            $cell  = $abjad[$i] . "1";

            $sheet->setCellValue($cell, $label);
            $sheet->getStyle($cell)->applyFromArray($styleArrayFont);
            $sheet->getStyle($cell)->applyFromArray($styleArray);
        }


        $writer = new Xlsx($spreadsheet);
        $filename = "Template $judul";

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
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

            $this->db->trans_begin();
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
            $reader->setLoadAllSheets();
            $spreadsheet = $reader->load($filetujuan);
          
            $sheet     = $spreadsheet->getSheet(0)->toArray();

            $master = $this->master;
            $temp_id_tabel = $master["temp_id_tabel"];
            $tampilkolom = showTampilKolom($temp_id_tabel,"input");

            $allitems = $tampilkolom["allitems"];
            
            $queryselect = $tampilkolom["queryselect"];
            $dttabel       = showDataTabelNew($temp_id_tabel);
            $tabel = $dttabel["namatabel"];
    
            $dtlabel = $tampilkolom["label"];
            $abjad   = indexAbjad();
            $data = tglIndoToSQL('01/07/2024', "/");

            for($i = 1; $i < count($sheet);$i++)
            {
                // validasi dobel
                $valmekanisme = trim($sheet[$i][4]);//value mekanisme di row $i
                $valtglawal = trim($sheet[$i][5]);//value tglawal di row $i
                $valtglawal = tglIndoToSQL($valtglawal, '/');
                // cek dobel nilai mekanismepromosi dan tglawal ada di row yg berbeda
                // $ada    = $this->db->query("SELECT mekanismepromosi FROM $tabel WHERE mekanismepromosi='$valmekanisme' AND tglawal='$valtglawal' AND isdeleted=0")->num_rows();
                
            // print_r($ada);
            // return;
   
                // $Sukses = ($ada>0) ? "T":"Y";
                // $Pesan  = ($Sukses=="T") ? "Mekanisme Promosi = $valmekanisme & Tgl Awal = $valtglawal Sudah digunakan":"";
                // if($Sukses=="T"){
                //    break;
                // }

                //ini baru
                $dataexcel = [];
                $insert = "Y";

                $urut = 0;
                for($j=0;$j< count($allitems);$j++){

                    $urut++;
                    

                    $nm           = $allitems[$j]["nm"];
                    $base_tabel   = $allitems[$j]["base_tabel"];
                    $label        = $allitems[$j]["label"];
                    $source_kolom = $allitems[$j]["source_kolom"];
                    $required     = $allitems[$j]["required"];
                    
                    $value        = trim($sheet[$i][$urut]);
                    
                    $Pesan .= "$value - ";
                    $jns          = $allitems[$j]["jns"];
                    

                    if($jns=="selcustomquery" && $value!=""){
                        $cek = $this->db->query("select id,$source_kolom from $base_tabel where $source_kolom='$value' and isdeleted=0");
                        if($cek->num_rows()==0){
                            $abjadKolom = $abjad[$j];
                            $Pesan .= "Baris ke $i Data Label $label : ".$value." -> Tidak ada di Master $label
                                      ";
                            $insert = "T";
                            break;
                        }else{
                            // jika ada cek idnya
                            $yes = $cek->row_array();
                            $value = $yes["id"];
                        }
                    }


                    $dataexcel["$nm"] = $value;
                    // print_r($allitems[$j]);
                    
                }
                //jika selcustomquery cek dulu, ada tidak di master . 

                if($insert=="Y"){
                    $master["tabel"] = $tabel;
                    $hasil = $this->Model_jadwalpromo->saveM7($master,$allitems,"fromexcel",$dataexcel);
                    $Suks = $hasil["Sukses"];

                    if($Suks=="T"){
                        $Pesan .= "Baris ke $i = ". $hasil["Pesan"]."
                                ";
                    }

                }

                
 
            }

            $this->db->trans_commit();

            $hasil    = array('Sukses' => $Sukses, 'Pesan' => $Pesan);
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($hasil));
        }
    }


    public function index_old()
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

        $data["csspagelevel"] = cssPageLevel();

        $data["jspagelevel"]  = jsPageLevel($this->things, $this->lastversion);
        $data["customscript"] = "Tabel.init('" . base_url() . "');
                                  Sevensmarts.init('" . base_url() . "');
                                  
                                  ";

        $otority = cekOtority($this->scope);
        $this->load->view("global/header_menu", $data);
        if ($otority) {
            $this->load->view($this->scope . "/" . $this->folderview . "/content");
            $this->load->view('global/modalscope');
            $this->load->view("global/modalwidth");
        } else {
            $this->load->view("global/forbidden");
        }
        $this->load->view("global/footer");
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

        $data["csspagelevel"] = cssPageLevel();

        $data["jspagelevel"]  = jsPageLevel($this->things, $this->lastversion);
        $data["customscript"] = "Tabel.init('" . base_url() . "');
                                 Sevensmarts.init('" . base_url() . "');
                                 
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
        $temp_id_tabel = $this->master["temp_id_tabel"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $tabel         = $dttabel["namatabel"] . " a"; // $this->tabel;

        $showtampilkolom = showTampilKolom($temp_id_tabel, "tabel");
        $ajax_column     = $showtampilkolom["ajax_column"];
        $dts_jns         = $showtampilkolom["dts_jns"];

        $this->Model_jadwalpromo->set_variable($showtampilkolom, $tabel);
        $list            = $this->Model_jadwalpromo->get_datatables();

        // echo $this->db->last_query();



        $data   = array();
        $no     = $_POST['start'];
        $master = $this->master;
        $edtbtn =  $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";
        $temp_id_tabelchild = $master["temp_id_tabelchild"];
        $controller_child = $master["controller_child"];

        foreach ($list as $dt) {
            $id = $dt->id;
            $no++;
            $row = array();

            $row[] = $no;

            $row[] = "<div class='btn-group' >
                        <button $edtdis data-id='$id' data-toggle='tooltip' title='Edit'
                        class='btn btn-primary btn-xs $edtbtn'>
                        <i class='fa fa-edit fa-md'></i>
                        </button>

                        <button $hpsdis data-item='' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                        class='btn btn-danger btn-xs $hpsbtn'>
                        <i class='fa fa-trash fa-md'></i>
                        </button>
                    </div>";

            $f = -1;
            foreach ($ajax_column as $a) {
                $f++;
                $jns = $dts_jns[$f];
                $value = $dt->$a;
                $kolom = kolomAjax($jns, $value);
                $row[] = $kolom;
            }

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_jadwalpromo->count_all(),
            "recordsFiltered" => $this->Model_jadwalpromo->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    public function ieM7()
    {
        $action = $this->input->post('action');
        $data['act'] = $action;
        $master = $this->master;
        $temp_id_tabel = $master["temp_id_tabel"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $tabel         = $dttabel["namatabel"];

        $master["tabel"] = $tabel;
        $data['master'] = $master;
        $data['items']   = $this->ie_items;
        $data["temp_id_tabel"] = $temp_id_tabel;
        return $this->load->view($this->folderview . '/ieM7', $data);
    }

    public function aksesmenu()
    {
        return $this->load->view($this->scope . "/" . $this->folderview . '/aksesmenu');
    }

    public function saveM7()
    {

        $master = $this->master;
        $temp_id_tabel = $master["temp_id_tabel"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $tabel         = $dttabel["namatabel"];

        $master["tabel"] = $tabel;
        $items = $this->ie_items;
        $hasil = $this->Model_jadwalpromo->saveM7($master, $items);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_jadwalpromo->saveAkses();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function hpsM7()
    {
        $master = $this->master;
        $temp_id_tabel = $master["temp_id_tabel"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $tabelmaster         = $dttabel["namatabel"];

        $syarathapus = $master['syarathapus'];
        $id = $this->input->post("id");
        $hasil = $this->Model_jadwalpromo->hpsM7($tabelmaster, $syarathapus, $id);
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

    public function downloadData(){
       
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

      

        $styleArrayFont = [
            'font' => [
                'bold' => true,
            ],
            ];
        $styleArray = [
            // 'font' => [
            //     'bold' => true,
            // ],
            // 'alignment' => [
            //     'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
            // ],
            'borders' => [
                'top' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
                'bottom' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
                'left' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
                'right' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
            // 'fill' => [
            //     'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_GRADIENT_LINEAR,
            //     'rotation' => 90,
            //     'startColor' => [
            //         'argb' => 'FFA0A0A0',
            //     ],
            //     'endColor' => [
            //         'argb' => 'FFFFFFFF',
            //     ],
            // ],
        ];
        
        



        //dapetin request terakhir 
        // $rlas = $this->db->query("select temp_id,judul from t_requestdata where status='C' order by num desc limit 1")->row_array();
        // $temp_idrequest = $rlas["temp_id"];
        // $judul = $rlas["judul"];

        // echo $judul;

        $master = $this->master;
        $temp_id_tabel = $master["temp_id_tabel"];
        $tampilkolom = showTampilKolom($temp_id_tabel,"excel");

        // echo json_encode($tampilkolom);

        $queryselect = $tampilkolom["queryselect"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $tabel = $dttabel["namatabel"];
        $judul = $dttabel["judul"];

        //it set manually
        $this->db->select($queryselect);
        $this->db->from("$tabel a");

        $dtfordb = $tampilkolom["dtfordb"];

        foreach($dtfordb as $d){
            $customquery = $d["customquery"];
            $alias = $d["alias"];
            $nm = $d["nm"];
            $aliasnya = $alias.".id";
            $this->db->join("($customquery) $alias","a.$nm = $aliasnya","left");
        }

        $this->db->where('a.isdeleted',0);
       
        /*
         $tglawal = $this->input->post("tglawal");
         $tglakhir = $this->input->post("tglakhir");

        */
        // $this->db->where('a.temp_idrequest',$temp_idrequest);

        $dtlabel = $tampilkolom["label"];
        $abjad   = indexAbjad();

        for ($i=0; $i < count($dtlabel); $i++) { 
            # code...
             $label = $dtlabel[$i];
             $cell  = $abjad[$i]."1";

             $sheet->setCellValue($cell, $label);
             $sheet->getStyle($cell)->applyFromArray($styleArrayFont);
             $sheet->getStyle($cell)->applyFromArray($styleArray);
        }
        
        $no = 0;
        $barisawal = 2;

        $alldata = $this->db->get()->result_array();
        // echo $this->db->last_query();

        $koloms = $tampilkolom["ajax_column"];
        $indexkolom = -1;

        $jmlkolom = count($koloms);

        for ($j=0; $j < count($alldata); $j++) { 
            ++$no;
            
                $cell  = $abjad[0].$barisawal;
                $sheet->setCellValue($cell, $no);
                $sheet->getStyle($cell)->applyFromArray($styleArray);

                for ($k=0; $k < count($koloms) ; $k++) { 
                    # code...
                    $urkol = $k + 1;
                    $cellkol = $abjad["$urkol"];
                    $cell  = $abjad[$urkol].$barisawal;
                    $kolom = $koloms[$k];
                    $value = $alldata[$j]["$kolom"];


                    $sheet->setCellValue($cell, $value);
                    $sheet->getColumnDimension($cellkol)->setAutoSize(true);
                    $sheet->getStyle($cell)->applyFromArray($styleArray);

                    if($k==($jmlkolom-1)){

                        $urkol = $urkol+1;
                        $cellkol = $abjad["$urkol"];
                        $cell  = $abjad[$urkol].$barisawal;
                        $kolom = $koloms[$k];
                        $value = $alldata[$j]["id"];


                        $sheet->setCellValue($cell, $value);
                        $sheet->getColumnDimension($cellkol)->setAutoSize(true);
                        $sheet->getStyle($cell)->applyFromArray($styleArray);

                    }
                }

            ++$barisawal;
        }

       
        //$spreadsheet->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);

        $writer = new Xlsx($spreadsheet);
		$filename = "$judul";
			
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'. $filename .'.xlsx"'); 
		header('Cache-Control: max-age=0');
	
		$writer->save('php://output');
    }

}
