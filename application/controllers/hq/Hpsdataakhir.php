<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Hpsdataakhir extends CI_Controller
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
        a.menu,
        b.id,
        b.menu as menuparent 
        from menu a 
        left join menu b 
        on a.parent=b.id
        where a.id='$idmenu'")->row_array();

        $idlevel = $this->session->userdata("idlevel");
        $query2 = "select a.add,a.edit,a.delete,a.print,a.approve from detailakses a 
                   where a.idmenu='$idmenu' and a.idlevel='$idlevel'";
        $akses  = $this->db->query($query2)->row_array();

      //  echo $this->db->last_query();

        //set manualy
        $this->scope  = "hq";
        $this->lastversion = getLastVersion(); 
        $this->isglobal = "T";
        ($this->isglobal == "Y") ? $this->load->model('global/Model_hpsdataakhir') : $this->load->model($this->scope . '/Model_hpsdataakhir');
        $this->folderview = ($this->isglobal == "Y") ? "global/hpsdataakhir" : $this->scope . "/hpsdataakhir";
        $this->things = "hpsdataakhir";
        $this->master = array(
            "company_id" => COMPANY_ID,
            "temp_id_tabel" => 13,
            "temp_id_tabelparent" => 12,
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
            "yApprove" => isset($akses["approve"]) ? $akses["approve"] : "T",
            "id_form" => "formM7", // form input edit
            "id_formwizard" => "formMWizard", // form input edit
            // "tabel" => "m_hpsdataakhir",
            "id_name" => "idM7", // id data per row
            "kolom" => 2, // jml kolom saat di form inputan
            "judul" => "Master ".$p["menu"], // Judul Tabel
            "controller" => $controller, // Nama Kontroller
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
            "minified" => TRUE,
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
            "syarathapus" => array( //bisa beberapa tabel.
              
            ),
        );
        //variable for model


        $temp_id_tabel  = $this->master["temp_id_tabel"];
        $ie_item        = getIEItem($temp_id_tabel,"all",1);
        //  print_r($showt);
        $this->ie_items = $ie_item;
      
        $dttabel        = showDataTabelNew($temp_id_tabel);
        $this->tabel    = $dttabel["namatabel"]; // $this->tabel;
        
    }

    public function downloadTemplate(){
       
        $this->load->helper('download');
        $data = file_get_contents('./excel/templatehps.xlsx');
        force_download("templatehps.xlsx",$data);
    }

    public function downloadTemplateOtomatis(){
       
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
        

        $writer = new Xlsx($spreadsheet);
		$filename = "Template $judul";
			
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'. $filename .'.xlsx"'); 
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
        $totalHPS = 0;
        $ppnHPS = 0;
        $grandtotalHPS = 0;

        //$hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan,"totalHPS"=>$totalHPS,"ppnHPS"=>$ppnHPS,"grandtotalHPS"=>$grandtotalHPS);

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
            // $allitems = $tampilkolom["allitems"];
    
            $queryselect = $tampilkolom["queryselect"];
            $dttabel       = showDataTabelNew($temp_id_tabel);
            $tabel = $dttabel["namatabel"];
    
            $dtlabel = $tampilkolom["label"];
            $abjad   = indexAbjad();
            $Sukses = "Y";

            $allitems = [];

            $idproyek = $this->session->userdata("idproyek");

            $sdhAd = $this->db->query("select * from m_hps where idproyek='$idproyek' and isdeleted=0")->num_rows();
            $cek = $this->db->query("select status,temp_id from m_proyek where id='$idproyek' ")->row_array();
            $temp_id = $cek["temp_id"];
            $status = $cek["status"];
            if($sdhAd>0){
                 $Sukses = "T";
                 $Pesan  = "Sudah ada Detail, Tidak dapat upload Data";
            }elseif($status!="O"){
                 $Sukses = "T";
                 $Pesan = "Status Bukan O, Tidak dapat upload Data Excel";
            }else{

                $urutlev2 = 0;
                $urutlev3 = 0;
                $urutlev4 = 0;

              
                $simbolLevel2 = "";
                $simbolLevel3 = "";
                $simbolLevel4 = "";
               

                $baris = 1;
                for($i = 3; $i < count($sheet);$i++)
                {

                    $baris = $i+ 1;

                    //ini baru
                    $dataexcel = [];
                    $insert = "Y";

                    $items = [];

                    $urut = 0;
                    $data = $sheet[$i];
                    // print_r($data);

                    $nomorexcel = strtoupper($sheet[$i][0]);
                    $nama  = $sheet[$i][1];
                    $satuan = $sheet[$i][2];
                    $vol = $sheet[$i][3];
                    // $hargasat = ($sheet[$i][4]=="") ? 0 : $sheet[$i][4];
                    $hargasat = str_replace(",","",$sheet[$i][4]);

                    $idsatuan = "";

                    
                    $items["nama"] = $nama;
                    // $items["satuan"] = $satuan;
                    $items["vol"] = $vol;
                    $items["hargasat"] = $hargasat;
                    $items["idproyek"] = $idproyek;
                    $items["temp_id"] = $temp_id;
                    $items["isdeleted"] = 0;
                    $items["created"] = date("Y-m-d H:i:s");
                    $items["useri"] = $this->session->userdata("username");
                    //ytCCO=0
                    $items["ytCCO"] = 0;
                    $items["status_approve"] = "O";

                    //Cek Penomoran
                    $panjangnomorexcel = strlen($nomorexcel);

                    if($panjangnomorexcel==0){
                        continue;
                    }

                    if($panjangnomorexcel==1){
                        $level = "2";
                        $urutlev2++;

                        $indexAbjad   = $urutlev2-1;
                        $huruf        = $abjad[$indexAbjad];
                        $simbolLevel2 = $huruf;

                        $urutlev3 = 0;
                        $urutlev4 = 0;

                        $nomor = $simbolLevel2;
                        $items["level"] = $level;
                        $items["urutlev2"] = $urutlev2;
                        $items["urutlev3"] = $urutlev3;
                        $items["urutlev4"] = $urutlev4;
                        $items["nomor"] = $nomor;
                        
                       
                        //cek apakah sama dengan yang ada di inputan excel??
                        if($nomor!=$nomorexcel){
                            $Sukses = "T";
                            $Pesan = "Penulisan di CELL A".$baris." = $nomorexcel Salah, Seharusnya $nomor";
                            break;
                        }

                    }elseif($panjangnomorexcel==2){
                        //apakah ada titiknya, jika ada maka salah.
                        if(strpos($nomorexcel,".")){
                            $Sukses = "T";
                            $Pesan = "Penulisan di CELL A".$baris." = $nomorexcel Salah, Cek Penulisan Tanpa Titik";
                            break;
                        }
                    }elseif($panjangnomorexcel==3){
                        $level = "3";
                        $urutlev3++;
                        
                        $nomor = $simbolLevel2.".".$urutlev3;
                        $urutlev4 = 0;

                        if($nomor!=$nomorexcel){
                            $Sukses = "T";
                            $Pesan = "Penulisan di CELL A".$baris." = $nomorexcel Salah, Seharusnya $nomor";
                            break;
                        }

                        $items["level"] = $level;
                        $items["urutlev2"] = $urutlev2;
                        $items["urutlev3"] = $urutlev3;
                        $items["urutlev4"] = $urutlev4;
                        $items["nomor"] = $nomor;
                        
                        
                    }elseif($panjangnomorexcel==5){
                        $level = "4";
                        $urutlev4++;
                        
                        $nomor = $simbolLevel2.".".$urutlev3.".".$urutlev4;
                        // $urutlev4 = 0;

                        if($nomor!=$nomorexcel){
                            $Sukses = "T";
                            $Pesan = "Penulisan di CELL A".$baris." = $nomorexcel Salah, Seharusnya $nomor";
                            break;
                        }

                        //cek satuannya gess 
                        $cekAdaSatuan = $this->db->query("select id,kode from m_satuanbarang where kode='$satuan' and isdeleted=0");
                        if($cekAdaSatuan->num_rows()==0){
                            $Sukses = "T";
                            $Pesan  = "Cek Cell C".$baris.", Satuan $satuan tidak ada di Sistem";
                            break;
                        }else{
                            $cekA = $cekAdaSatuan->row_array();
                            $idsatuan = $cekA["id"];
                        }

                        // cek penulisan Vol 
                        if(!floatval($vol)){
                            $Sukses = "T";
                            $Pesan  = "Cek Cell D".$baris.", Vol : $vol Bukan Number";
                            break;

                        }

                        if(!floatval($hargasat) ){
                            $Sukses = "T";
                            $Pesan  = "Cek Cell E".$baris.", Harga Satuan : $hargasat Bukan Number";
                            break;

                        }

                        if($Sukses=="Y"){
                           
                            $jumlah = floatval($hargasat) * floatval($vol);
                            $items["jumlah"] = $jumlah; 
                            $items["level"] = $level;
                            $items["urutlev2"] = $urutlev2;
                            $items["urutlev3"] = $urutlev3;
                            $items["urutlev4"] = $urutlev4;
                            $items["nomor"] = $nomor;
                            $items["idsatuan"] = $idsatuan;

                        }

                    }

                    $allitems[] = $items;

                }

            }

            if($Sukses=="Y"){
                for ($i=0; $i < count($allitems); $i++) { 
                     $item = $allitems[$i];
                    //  print_r($item);
                     $this->db->insert("m_hps",$item);
                }

                $hitung = rekalkulasiHPS($idproyek);

                $totalHPS = $hitung["totalHPS"];
                $ppnHPS = $hitung["ppnHPS"];
                $grandtotalHPS = $hitung["grandtotalHPS"];
            }

            
           
               
            $this->db->trans_commit();
            $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan,"totalHPS"=>$totalHPS,"ppnHPS"=>$ppnHPS,"grandtotalHPS"=>$grandtotalHPS);
            // $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
            $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($hasil));
        }
    }

    function ajukanhps(){
        $idproyek = $this->input->post("idproyek");

        $kondisi1 = array("idproyek"=>$idproyek,"isdeleted"=>0,"ytCCO"=>0);
        $kondisi2 = array("id"=>$idproyek);
        
        $data["user_ajukan"] = $this->session->userdata("username");
        $data["time_ajukan"] = date("Y-m-d H:i:s");
        
        $data["status"]      = "I";

        $this->db->where($kondisi1);
        $this->db->update("m_hps",$data);

        $this->db->where($kondisi2);
        $this->db->update("m_proyek",$data);


        $Sukses = "Y";
        $Pesan = "Berhasil";

        $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
            // $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
            $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($hasil));

    }

    function approvehps(){
        $idproyek = $this->input->post("idproyek");

        $kondisi1 = array("idproyek"=>$idproyek,"isdeleted"=>0,"ytCCO"=>0);
        $kondisi2 = array("id"=>$idproyek);
        
        $data["userapprove"] = $this->session->userdata("username");
        $data["time_approved"] = date("Y-m-d H:i:s");
        
        $data["status"]      = "A";

        $this->db->where($kondisi1);
        $this->db->update("m_hps",$data);

        $this->db->where($kondisi2);
        $this->db->update("m_proyek",$data);


        $Sukses = "Y";
        $Pesan = "Berhasil";

        $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
            // $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
            $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($hasil));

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

       
        $data["idt"]    = $this->db->query("select * from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();
        $iduser         = $this->session->userdata("iduser");
        $user           = $this->db->query("select * from m_user where id='$iduser'")->row_array();
        $data["user"]   = $user;
        $data["namastore"] = $namastore;

        $idproyek = $this->session->userdata("idproyek");
        $base_url = base_url();
        $scope = $master["scope"];
        $custScript = "
                          var idproyek = '$idproyek';
                          var scope = '$scope';

                          $('#idproyek').val(idproyek).trigger('change');
                          $(document).on('change','#idproyek',function(e){
                            e.preventDefault();
                            // showloading('show');
                            var idproyek = $(this).val();
                            var base_url = '$base_url';
                            $.ajax({
                                url: base_url + 'Tools/godataphs',
                                type : 'post',
                                data : {idproyek:idproyek},
                                success : function(msg){
                                    // $.LoadingOverlay('hide');
                                    var linkadd = base_url+scope + '/hpsdataakhir';
                                   window.location.href = linkadd;
                        
                                }
                            })
                        })
                       ";

        $data["idproyek"] = $idproyek;

        $input = $this->db->query("select * from m_proyek where id='$idproyek'")->row_array();

        $status = $input["status"];
        $master = $this->master;

        $master["status"] = $status;
        $master["idproyek"] = $idproyek;

        $data['master'] = $master;
        

        $data["input"] = $input;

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
                                    "assets/plugins/jquery-smart-wizard/src/css/smart_wizard.css"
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
                                        "assets/plugins/jquery-smart-wizard/src/js/jquery.smartWizard.js",
                                        "assets/plugins/highlight/highlight.common.js",
                                        "assets/js/demo/render.highlight.js",
                                        "assets/plugins/select2/dist/js/select2.min.js",
                                        "assets/js/app/tabel/tabel".$this->master["controller"].".js?version=".$this->lastversion,
                                        "assets/js/number-divider.js",
                                        "assets/js/app/sevensmarts.js?version=".$this->lastversion,
                                        "assets/js/app/firebase.js?version=".$this->lastversion,
                                   );
         //
         
         $data["customscript"] = "
                                  Tabel.init('".base_url()."');
                                  Sevensmarts.init('".base_url()."');

                                  $custScript
                                  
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

    public function saveM7Wizard()
    {
        // $master = $this->master;
        // $items = $this->ie_items;

        $master =  $this->master;
        

        $temp_id_tabel = $master["temp_id_tabel"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $master["tabel"] = $dttabel["namatabel"];
        // echo "ini tabel ".$dttabel["namatabel"];
    
      

        $master["act"] = "edit";

        $temp_id_tabel = $this->master["temp_id_tabel"];
        $mode          = $this->uri->segment(4);
                                            //dihpsdataakhir all
        $ie_item = getIEItem($temp_id_tabel,"all",3); 


        $hasil = $this->Model_hpsdataakhir->saveM7Wizard($master, $ie_item,$mode);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    public function cektempid()
    {
        $tempid = cek_id();
        $hasil = array("temp_id" => $tempid);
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
        $master["tabeldet"] = $dttabel["namatabel"];
        $tabel = $dttabel["namatabel"];

        
        $temp_id = $this->uri->segment(4);
       
       
       
        $master["temp_id"] = $temp_id;
        $data["temp_id"]   = $temp_id;
      

        $iduser = $this->session->userdata("iduser");
        $idaplikasi = getIdAplikasi();
       

        //masukkan ke tabel 
        //data perusahaan yang ada adalah : 
        /*
        Nama PErusahaan  nama)            ->  namapemberikerja Pemberi Kerja 
        Lapangan Usaha   lapanganusaha)   ->  lap_usaha
        Alamat
                         jalan_dukuh)         alamat 
                         rt_rw                rt 
                         rw                   rw
                         idkecamatan          idkecamatan 
                         idkelurahan          idkelurahan
                         kabupaten            kabupaten
                         provinsi             provinsi_pemberikerja
                         kodepos -> manual    kodepos

                         pembkab
                         dinas 
                         kode wilayah
                         provinsi
                         dinas 
        -> 
        Kode Pos 

        //ambil data perusahaan terakhir -> yang sudah submit -> jika belum ada maka kosongi 
        tabel dataperusahaan 

        form_ak3 

        */

         //get idperusahaan 
         $cek1 = $this->db->query("select idperusahaan from m_user where id='$iduser' and isdeleted=0 and idaplikasi='$idaplikasi'")->row_array();
         // echo $this->db->last_query();
         $idperusahaan = $cek1["idperusahaan"];
 
         
       


        $ceklast = $this->db->query("select * from dataperusahaan where idperusahaan='$idperusahaan' and status='C' order by temp_id desc ")->row_array();
        $new = [];

        $new["namapemberikerja"] = $ceklast["nama"];
        $new["lap_usaha"] = $ceklast["lapanganusaha"];
        $new["alamat"] = $ceklast["jalan_dukuh"];
        $new["rt"] = $ceklast["rt_rw"];
        $new["rw"] = $ceklast["rw"];
        $new["idkecamatan"] = $ceklast["idkecamatan"];
        $new["idkelurahan"] = $ceklast["idkelurahan"];
        $new["kabupaten"] = $ceklast["kabupaten"];
        $new["kodepos"] = $ceklast["kodepos"];
        $new["email"] = $ceklast["email"];
        $new["notelp"] = $ceklast["notelp"];
        $new["provinsi_pemberikerja"] = $ceklast["provinsi"];
        $new["temp_id"] = $temp_id;
        $new["created"] = date("Y-m-d H:i:s");
        $new["isdeleted"] = 0;
        $new["idperusahaan"] = $idperusahaan;
        $new["dinas"] = "DINAS KOPERASI DAN TENAGA KERJA";
        $new["pemerintah"] = "BOYOLALI";
        $new["prov_dinas"] = "JAWA TENGAH";

        //cek apakah sdh ada -> 
        $ada = $this->db->query("select * from $tabel where temp_id=$temp_id");
        if($ada->num_rows()==0){
            $this->db->insert("$tabel",$new);
        }

        //idperusahaan diubah ambil dari tabel 

        $cek2 = $this->db->query("select idperusahaan from $tabel where temp_id=$temp_id")->row_array();
        $idperusahaan = $cek2["idperusahaan"];

        $master["identitasdata"] = $idperusahaan; //$this->session->userdata("idperusahaan");
        $master["kolomidentitas"] = "idperusahaan"; //$this->session->userdata("idperusahaan");
        $data["idperusahaan"] = $idperusahaan; //$this->session->userdata("idperusahaan");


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
         
       
         $data["customscript"] = "Tabel.init('".base_url()."');
                                  Sevensmarts.init('".base_url()."');

                                  $('#wizard').smartWizard({ 
                                    selected: 0, 
                                    theme: 'default',
                                    transitionEffect:'',
                                    transitionSpeed: 0,
                                    useURLhash: false,
                                    showStepURLhash: false,
                                    toolbarhpsdataakhirs: {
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
    
    public function ajax_list()
    {
        $temp_id_tabel = $this->master["temp_id_tabel"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $tabel         = $dttabel["namatabel"]." a"; // $this->tabel;
     
        $showtampilkolom = showTampilKolom($temp_id_tabel,"tabel");
        $ajax_column     = $showtampilkolom["ajax_column"];
       
        $this->Model_hpsdataakhir->set_variable($showtampilkolom,$tabel);
        $list            = $this->Model_hpsdataakhir->get_datatables();

        // echo $this->db->last_query();
       
        $data   = array();
        $no     = $_POST['start'];
        $master = $this->master;
        $edtbtn =  $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $adddis = $master["yAdd"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";
        $edtbtntransaksi = $master['edtbtntransaksi'];

        foreach ($list as $dt) {
            $id = $dt->id;
            $no++;
            $row = array();
            // $row[] = $no;
            $level = $dt->level;

            $nomor     = $dt->nomor;
            $nama      = $dt->nama;
            $satuan    = $dt->idsatuan;
            // $vol       = $dt->vol;
            $vol       = convMoneyCustom($dt->vol,2);
            $hargasat  = convMoneyCustom($dt->hargasat,0);
            $jumlah    = convMoneyCustom($dt->jumlah,0);
            $urutlev2 = $dt->urutlev2;
            $urutlev3 = $dt->urutlev3;
            $urutlev4 = $dt->urutlev4;

            $bobot = $dt->bobot * 100 ;
            $bobot    = convMoneyCustom($bobot,2)." %";
            $buttonPekerjaan = "";

            if($level==2){
                $warna        = "#8435ae";
                $depan        = "<b>";
                $belakang     = "</b>";
                $satuan       = "";
                $vol          = "";
                $hargasat     = "";
                $style        = "style='margin-right:0px'";
                $buttonAdd    = "<button $adddis data-toggle='tooltip' title='Tambah Tahapan Pekerjaan' 
                                   data-urutlev2='$urutlev2'
                                   data-urutlev3='$urutlev3'
                                   data-urutlev4='$urutlev4'
                                   data-level='3'
                                   
                                   class='btn btn-success btn-xs addTambahanPekerjaanCCO'>
                                   <i class='fa fa-plus fa-md'></i>
                                  </button>";

                $buttonEdit = "<button $edtdis data-toggle='tooltip' title='Edit Tahapan Pekerjaan' 
                                    data-urutlev2='$urutlev2'
                                    data-urutlev3='$urutlev3'
                                    data-urutlev4='$urutlev4'
                                    data-level='2'
                                    data-id='$id'
                                    
                                    class='btn btn-primary btn-xs editPekerjaanCCO'>
                                    <i class='fa fa-edit fa-md'></i>
                                </button>";
                

            }elseif($level=="3"){
                $buttonAdd    = "<button $adddis data-toggle='tooltip' title='Tambah Item Pekerjaan' 
                                   data-urutlev2='$urutlev2'
                                   data-urutlev3='$urutlev3'
                                   data-urutlev4='$urutlev4'
                                   data-level='4'
                                   
                                   class='btn btn-warning btn-xs addTambahanPekerjaanCCO'>
                                   <i class='fa fa-plus fa-md'></i>
                                  </button>";

                $buttonEdit = "<button $edtdis data-toggle='tooltip' title='Edit Tahapan Pekerjaan' 
                                data-urutlev2='$urutlev2'
                                data-urutlev3='$urutlev3'
                                data-urutlev4='$urutlev4'
                                data-level='3'
                                data-id='$id'
                                
                                class='btn btn-primary btn-xs editPekerjaanCCO'>
                                <i class='fa fa-edit fa-md'></i>
                            </button>";

                

                $warna        = "#00889f";
                $depan        = "<b>";
                $belakang     = "</b>";
                $style     = "";
                $vol          = "";
                $hargasat     = "";

            }elseif($level=="4"){
                $buttonAdd    = "";
                $buttonEdit = "<button $edtdis data-toggle='tooltip' title='Edit Tahapan Pekerjaan' 
                                data-urutlev2='$urutlev2'
                                data-urutlev3='$urutlev3'
                                data-urutlev4='$urutlev4'
                                data-level='4'
                                data-id='$id'
                                
                                class='btn btn-primary btn-xs editPekerjaanCCO'>
                                <i class='fa fa-edit fa-md'></i>
                            </button>";

                $warna        = "#616162";
                $depan        = "";
                $belakang     = "";
                $style     = "";

                $buttonPekerjaan = "<button $edtdis data-toggle='tooltip' title='Detail Pekerjaan' 
                                data-urutlev2='$urutlev2'
                                data-urutlev3='$urutlev3'
                                data-urutlev4='$urutlev4'
                                data-level='3'
                                data-id='$id'
                                
                                class='btn btn-danger btn-xs editPekerjaanCCO'>
                                <i class='fa fa-arrow-right fa-md'></i>
                            </button>";


            }

            $buttonAction = "<div class='btn-group' $style>
                                $buttonAdd
                                $buttonEdit
                            
                               
                            </div>";

            // $row[] = $buttonAction;
            $row[] = "<span style='color:$warna'>".$depan.$nomor.$belakang."</span>";//$nomor;
            $row[] = "<span style='color:$warna'>".$depan.$nama.$belakang."</span>";
            $row[] = "<span style='color:$warna'>".$depan.$satuan.$belakang."</span>";
            $row[] = "<span style='color:$warna'>".$depan.$vol.$belakang."</span>";
            $row[] = "<span style='color:$warna'>".$depan.$hargasat.$belakang."</span>";
            $row[] = "<span style='color:$warna'>".$depan.$jumlah.$belakang."</span>";
            $row[] = "<span style='color:$warna'>".$depan.$bobot.$belakang."</span>";


            // $row[] = "<span style='color:$warna'>".$depan."".$belakang."</span>";
            $row[] = $buttonPekerjaan;
            $row[] = $buttonPekerjaan;
            $row[] = $buttonAction;
            // $row[] = "";
            // $row[] = "";

            // foreach($ajax_column as $a){
            //     $row[] = $dt->$a;   
            // }

            // $btnHPS = "<button class='btn btn-xs btn-success'>HPS</button>";
            // $btnCCO = "<button class='btn btn-xs btn-success'>CCO</button>";
            // $btnADD = "<button class='btn btn-xs btn-success'>ADD</button>";
            // $btnPEK = "<button class='btn btn-xs btn-success'>PEKERJAAN</button>";
            // $btnSCH = "<button class='btn btn-xs btn-success'>JADWAL</button>";
            // $btnAPP = "<button class='btn btn-xs btn-success'>APP</button>";
            // $btnPB = "<button class='btn btn-xs btn-success'>PB</button>";
            // $btnPJ = "<button class='btn btn-xs btn-success'>PJ</button>";
            // $btnPRO = "<button class='btn btn-xs btn-success'>PROGRESS</button>";
            // $btnSTO = "<button class='btn btn-xs btn-success'>STOK</button>";
            // $btnKEU = "<button class='btn btn-xs btn-success'>KEU</button>";
            // $row[] = "<div class='btn-group'>
            //             $btnHPS
            //             $btnCCO
            //             $btnADD
            //             $btnPEK
            //             $btnSCH
            //             $btnAPP
            //             $btnPRO
            //             $btnSTO
            //          </div>";

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_hpsdataakhir->count_all(),
            "recordsFiltered" => $this->Model_hpsdataakhir->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

 

    function cetakpreview(){
        $temp_id = $this->uri->segment(4);
      
        $master                     = $this->master;
        $data["tabelmaster"]        = "t_buatform";
        $data["tabelrow"]           = "t_buatformdet";
        $data["tabelrowdetail"]     = "t_buatformdetrow";
        $data["tabelmasterinput"]   = "";
        $data["tabeldetailinput"]   = "fromak_penta";
        $data["temp_id_tabel"]      = $master["temp_id_tabel"];
        
        $data["status"]             = "C";
        $data["identitas"]          = valTabel("fromak_penta","nik","temp_id",$temp_id);
        $data["temp_id"]            = $temp_id;
        $data["temp_id_tabel"]      = $master["temp_id_tabel"];//temp_id;
        //dataperusahaan 
        
        return $this->load->view($this->folderview . '/cetakpreview',$data);
    }

    function cetakhps(){
        $idproyek = $this->uri->segment(4);

        $data["page_width"] = 210;
        $data["page_height"] = 297;

        $company_id = COMPANY_ID;
        $cek = $this->db->query("select id from m_otoritasaplikasi where aplikasi='$company_id'")->row_array();
        $idaplikasi = $cek["id"];
        $identitas = $this->db->query("select * from identitas where idaplikasi='$idaplikasi'")->row_array();

        $data["identitas"] = $identitas;

        $dataproyek = showDataProyek($idproyek);

        $data["dataheader"] = $dataproyek;

        $temp_id_tabel = $this->master["temp_id_tabel"];
        $showTampilKolom   = showTampilKolom($temp_id_tabel,"tabel"); //$this->showtampilkolom["queryselect"];

        $queryselect  = $showTampilKolom["queryselect"];
        $dtfordb  = $showTampilKolom["dtfordb"];
        //it set manually
        $this->db->select($queryselect);

        $dttabel       = showDataTabelNew($temp_id_tabel);
        $tabel         = $dttabel["namatabel"]." a"; // $this->tabel;

        $this->db->from($tabel);

        foreach($dtfordb as $d){
            $customquery = $d["customquery"];
            $alias = $d["alias"];
            $nm = $d["nm"];

            $aliasnya = $alias.".id";

            $this->db->join("($customquery) $alias","a.$nm = $aliasnya","left");

        }


        $this->db->where('a.isdeleted',0);
        $this->db->where('a.idproyek',$idproyek);
        $this->db->where('a.ytCCO',0);
        $this->db->order_by("a.urutlev2","asc");
        $this->db->order_by("a.urutlev3","asc");
        $this->db->order_by("a.urutlev4","asc");


        $data["datarow"] = $this->db->get()->result_array();
        $data["judul"]   = "DATA HPS";


        
       
        $data["idproyek"]    = $idproyek;
       
        //dataperusahaan 
        
        return $this->load->view($this->folderview . '/cetakhps',$data);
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

    public function downloadUser(){
       
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Nama Perusahaan');
        $sheet->setCellValue('C1', 'User');
        $sheet->setCellValue('D1', 'Password');

        $dp = $this->db->query("select nama,user,password from hpsdataakhir where isdeleted=0")->result();
        $no = 1;
        $x = 2;
            
        foreach($dp as $d){
                $sheet->setCellValue('A'.$x, $no++);
				$sheet->setCellValue('B'.$x, $d->nama);
				$sheet->setCellValue('C'.$x, $d->user);
				$sheet->setCellValue('D'.$x, $d->password);
				$x++;
        }

        $writer = new Xlsx($spreadsheet);
		$filename = 'Data User Password Perusahaan';
			
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'. $filename .'.xlsx"'); 
		header('Cache-Control: max-age=0');
	
		$writer->save('php://output');
            

    }

    public function getSubData()
    {
        $iditem = $this->input->post("iditem");
        $customquery = $this->input->post("customquery");
        $kolom_tabelparent = $this->input->post("kolom_tabelparent");
        $hasil = $this->Model_hpsdataakhir->getSubData($iditem,$customquery,$kolom_tabelparent);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function ieM7()
    {
        $action                = $this->input->post('action');
        $data['act']           = $action;
        $master                = $this->master;
        $temp_id_tabel         = $master["temp_id_tabel"];
        $dttabel               = showDataTabelNew($temp_id_tabel);
        $tabel                 = $dttabel["namatabel"];

        $level = $this->input->post("level");
        $data["level"]       = $level;
        $master["level"]     = $level;
        $master["tabel"]       = $tabel;
        $master["idproyek"]    = $this->session->userdata("idproyek");
        $data['master']        = $master;
        $data['items']         = $this->ie_items;
        $data["temp_id_tabel"] = $temp_id_tabel;

        return $this->load->view($this->folderview . '/ieM7', $data);

    }

    public function aksesmenu()
    {
        return $this->load->view($this->scope."/".$this->folderview . '/aksesmenu');
    }
    public function saveM7()
    {
        
        $master = $this->master;
        $temp_id_tabel = $master["temp_id_tabel"];
        $dttabel       = showDataTabelNew($temp_id_tabel);
        $tabel         = $dttabel["namatabel"];

        $master["tabel"] = $tabel;
        $items = $this->ie_items;
        $hasil = $this->Model_hpsdataakhir->saveM7($master, $items);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_hpsdataakhir->saveAkses();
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
        $hasil = $this->Model_hpsdataakhir->hpsM7($tabelmaster, $syarathapus, $id);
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
