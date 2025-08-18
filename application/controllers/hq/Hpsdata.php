<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Hpsdata extends CI_Controller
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
        ($this->isglobal == "Y") ? $this->load->model('global/Model_hpsdata') : $this->load->model($this->scope . '/Model_hpsdata');
        $this->folderview = ($this->isglobal == "Y") ? "global/hpsdata" : $this->scope . "/hpsdata";
        $this->things = "hpsdata";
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
            // "tabel" => "m_hpsdata",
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

        $temp_id_tabel  = $this->master["temp_id_tabel"];
        $ie_item        = getIEItem($temp_id_tabel,"all",1);
        $this->ie_items = $ie_item;
      
        $dttabel        = showDataTabelNew($temp_id_tabel);
        $this->tabel    = $dttabel["namatabel"]; // $this->tabel;
        $this->master["tabel"] = $dttabel["namatabel"];
        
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
           
        ];
        
        



       
        $master = $this->master;
        $temp_id_tabel = $master["temp_id_tabel"];
        $tampilkolom = showTampilKolom($temp_id_tabel,"excel");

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

                $idspk = 0;
                $idtahapan = 0;
                $iditempekerjaan = 0;

              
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
                    // $hargasat = str_replace(",","",$sheet[$i][4]);

                    $idsatuan = "";

                    
                    $items["nama"] = $nama;
                    // $items["satuan"] = $satuan;
                    $items["vol"] = $vol;
                    // $items["hargasat"] = $hargasat;
                    $items["idproyek"] = $idproyek;
                    $items["temp_id"] = $temp_id;
                    $items["isdeleted"] = 0;
                    $items["created"] = date("Y-m-d H:i:s");
                    $items["useri"] = $this->session->userdata("username");
                    //ytCCO=0
                    $items["ytCCO"] = 0;
                    $items["status"] = "O";
                    // $items["status_approve"] = "O";

                    //Cek Penomoran
                    $panjangnomorexcel = strlen($nomorexcel);

                    if($panjangnomorexcel==0){
                        continue;
                    }

                    if($panjangnomorexcel==1){
                        $level = "2";
                        $idspk++;

                        $indexAbjad   = $idspk-1;
                        $huruf        = $abjad[$indexAbjad];
                        $simbolLevel2 = $huruf;

                        $idtahapan = 0;
                        $iditempekerjaan = 0;

                        $nomor = $simbolLevel2;
                        $items["level"] = $level;
                        $items["idspk"] = $idspk;
                        $items["idtahapan"] = $idtahapan;
                        $items["iditempekerjaan"] = $iditempekerjaan;
                        $items["nomor"] = $nomor;
                        
                       
                        //cek apakah sama dengan yang ada di inputan excel??
                        if($nomor!=$nomorexcel){
                            $Sukses = "T";
                            $Pesan = "Penulisan di CELL A".$baris." = $nomorexcel Salah, Seharusnya $nomor atau Cek Cell Sebelumnya";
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
                        $idtahapan++;
                        
                        $nomor = $simbolLevel2.".".$idtahapan;
                        $iditempekerjaan = 0;

                        if($nomor!=$nomorexcel){
                            $Sukses = "T";
                            $Pesan = "Penulisan di CELL A".$baris." = $nomorexcel Salah, Seharusnya $nomor atau Cek Cell Sebelumnya";
                            break;
                        }

                        $items["level"] = $level;
                        $items["idspk"] = $idspk;
                        $items["idtahapan"] = $idtahapan;
                        $items["iditempekerjaan"] = $iditempekerjaan;
                        $items["nomor"] = $nomor;
                        
                        
                    }elseif($panjangnomorexcel==5){
                        $level = "4";
                        $iditempekerjaan++;
                        
                        $nomor = $simbolLevel2.".".$idtahapan.".".$iditempekerjaan;
                        // $iditempekerjaan = 0;

                        if($nomor!=$nomorexcel){
                            $Sukses = "T";
                            $Pesan = "Penulisan di CELL A".$baris." = $nomorexcel Salah, Seharusnya $nomor atau Cek Cell Sebelumnya";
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

                        // if(!floatval($hargasat) ){
                        //     $Sukses = "T";
                        //     $Pesan  = "Cek Cell E".$baris.", Harga Satuan : $hargasat Bukan Number";
                        //     break;

                        // }

                        if($Sukses=="Y"){
                           
                            // $jumlah = floatval($hargasat) * floatval($vol);
                              // $items["jumlah"] = $jumlah; 
                            $items["level"] = $level;
                            $items["idspk"] = $idspk;
                            $items["idtahapan"] = $idtahapan;
                            $items["iditempekerjaan"] = $iditempekerjaan;
                            $items["nomor"] = $nomor;
                            $items["idsatuan"] = $idsatuan;

                        }

                    }

                    // print_r($items);
                    // echo "


                    // ";
                    $allitems[] = $items;

                }

            }

            if($Sukses=="Y"){
                for ($i=0; $i < count($allitems); $i++) { 
                     $item = $allitems[$i];
                    //  print_r($item);
                     $this->db->insert("m_hps",$item);
                }

                // $hitung = rekalkulasiHPS($idproyek);

                // $totalHPS = $hitung["totalHPS"];
                // $ppnHPS = $hitung["ppnHPS"];
                // $grandtotalHPS = $hitung["grandtotalHPS"];
                $Pesan = "Berhasil Upload";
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
                                    var linkadd = base_url+scope + '/Hpsdata';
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
                                            //dihpsdata all
        $ie_item = getIEItem($temp_id_tabel,"all",3); 


        $hasil = $this->Model_hpsdata->saveM7Wizard($master, $ie_item,$mode);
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
                                    toolbarhpsdatas: {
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
       
        $this->Model_hpsdata->set_variable($showtampilkolom,$tabel);
        $list            = $this->Model_hpsdata->get_datatables();

        // echo $this->db->last_query();
       
        $data   = array();
        $no     = $_POST['start'];
        $master = $this->master;
        $edtbtn =  $master['edtbtn'];
        $edtdis = $master["yEdit"] == "T" ? "disabled" : "";
        $adddis = $master["yAdd"] == "T" ? "disabled" : "";
        $hpsbtn = $master['hpsbtn'];
        $hpsdis = $master["yDelete"] == "T" ? "disabled" : "";
        $appdis = $master["yApprove"] == "T" ? "disabled" : "";
        $edtbtntransaksi = $master['edtbtntransaksi'];

        $level = $this->session->userdata("level");

        if($level=="SUPER ADMIN" || $level=="TEKNIK"){
            $addapp = "";
        }else{
            $addapp = "disabled";
        }
        // echo "ini level $level addapp $addapp";
        
        foreach ($list as $dt) {
            $id = $dt->id;
            $no++;
            $row = array();
            // $row[] = $no;
            $level = $dt->level;

            $idproyek         = $dt->idproyek;
            $nomor            = $dt->nomor;
            $nama             = $dt->nama;
            $satuan           = $dt->idsatuan;
            $vol              = convMoneyCustom($dt->vol,2);
            $hargasat         = convMoneyCustom($dt->hargasat,0);
            $jumlah           = convMoneyCustom($dt->jumlah,0);
            $idspk            = $dt->idspk;
            $idtahapan        = $dt->idtahapan;
            $iditempekerjaan  = $dt->iditempekerjaan;
            $bobot            = $dt->bobot * 100 ;
            $bobot            = convMoneyCustom($bobot,2)." %";
            $btn_hps          = "";
            $btn_app          = "";

            $notifapp = "";
            $tooltipapp = "";

            $status = $dt->status;
            $endis = "disabled";

            if($status=="O"){
                $endis = "";
            }

            if($status!="O"){
                $addapp = "disabled";
            }

            if($level==2){
                $warna        = "#2980b9";
                $depan        = "<b>";
                $belakang     = "</b>";
                $satuan       = "";
                $vol          = "";
                $hargasat     = "";
                $style     = "style='margin-right:25px'";
                $buttonAdd    = "<button $endis $adddis data-toggle='tooltip' title='Tambah Tahapan Pekerjaan' 
                                   data-idspk='$idspk'
                                   data-idtahapan='$idtahapan'
                                   data-iditempekerjaan='$iditempekerjaan'
                                   data-level='3'
                                   
                                   class='btn btn-success btn-xs addTambahanPekerjaan'>
                                   <i class='fa fa-plus fa-md'></i>
                                  </button>";

                $buttonEdit = "<button $endis $edtdis data-toggle='tooltip' title='Edit Tahapan Pekerjaan' 
                                    data-idspk='$idspk'
                                    data-idtahapan='$idtahapan'
                                    data-iditempekerjaan='$iditempekerjaan'
                                    data-level='2'
                                    data-id='$id'
                                    
                                    class='btn btn-primary btn-xs editPekerjaan'>
                                    <i class='fa fa-edit fa-md'></i>
                                </button>";
                

            }elseif($level=="3"){
                $buttonAdd    = "<button $endis $adddis data-toggle='tooltip' title='Tambah Item Pekerjaan' 
                                   data-idspk='$idspk'
                                   data-idtahapan='$idtahapan'
                                   data-iditempekerjaan='$iditempekerjaan'
                                   data-level='4'
                                   
                                   class='btn btn-warning btn-xs addTambahanPekerjaan'>
                                   <i class='fa fa-plus fa-md'></i>
                                  </button>";

                $warna        = "#16a085";
                $depan        = "<b>";
                $belakang     = "</b>";
                $style        = "";
                $vol          = "";
                $hargasat     = "";

            }elseif($level=="4"){
                $buttonAdd    = "";
                $buttonEdit = "<button $endis $edtdis data-toggle='tooltip' title='Edit Tahapan Pekerjaan' 
                                data-idspk='$idspk'
                                data-idtahapan='$idtahapan'
                                data-iditempekerjaan='$iditempekerjaan'
                                data-level='4'
                                data-id='$id'
                                
                                class='btn btn-primary btn-xs editPekerjaan'>
                                <i class='fa fa-edit fa-md'></i>
                            </button>";

                /*
                Warna Indikator untuk Button App
                1. Merah -> Jika blm ada detail pekerjaan
                2. Merah (Status O) -> Jika sdh ada detail peekrjaan dan belm ada harga satuannya. 
                    -> kemudian post oleh tehnik STATUS JADI (T)
                    -> seetelah dipost baru bisa dilanjutkan oleh admin material dan bahan
                    -> kemudian admin material mengisi harga satuannya. 
                3. Kuning (Status T) -> Sdh ada detail dan sdh diset harga satuan itemnya. 
                    -> admin material melakukan post (M)
                4. Biru (Status M) -> Jika sdh diset HArga satuannya . (I)
                5. Hijau (Status C Approve) Jika sdh di approve all oleh owner -> status baru berubah jadi (C)


                //tabel2nya 
                id   = idhps nya 
                tabel Link App ke Pekerjaan Satuan = d_app_pekerjaansatuan  (temp_idpekerjaan,idhps,idproyek)
                tabel Tahapan/Judul Pekerjaan      = m_kategoripekerjaan
                tabel Item Pekerjaan Satuan        = m_pekerjaansatuan
                tabel Detail Pekerjaan Satuan      = d_pekerjaan


                */

                //cek apakah sdh ada di link ?
                $cekAdaLink = $this->db->query("select * from d_app_pekerjaansatuan where idproyek='$idproyek' and iditempekerjaan='$id'");
                if($cekAdaLink->num_rows()==0){
                    $notifapp = "danger";
                    $tooltipapp = "Rincian Item Satuan Pekerjaan blm selesai diset atau belum di POST oleh Admin Tehnik";
                }else{
                    $adalink = $cekAdaLink->row_array();
                    $temp_idpekerjaan = $adalink["temp_idpekerjaan"];

                    //cek di pekerjaansatauan 
                    $pekerjaansatuan = $this->db->query("select status from m_pekerjaansatuan where temp_id=$temp_idpekerjaan")->row_array();
                    $statuspekerjaan = $pekerjaansatuan["status"];

                    if($statuspekerjaan=="O"){
                        $notifapp = "danger";
                        $tooltipapp = "Rincian Item Satuan Pekerjaan blm selesai diset atau belum di POST oleh Admin Tehnik";
                    }elseif($statuspekerjaan=="T"){
                        $notifapp   = "warning";
                        $tooltipapp = "Harga Satuan belum diset atau belum di POST oleh Admin Material";
                    }elseif($statuspekerjaan=="M"){
                        $notifapp   = "info";
                        $tooltipapp = "Detail Pekerjaan dan Harga Satuan sudah diset , Menunggu Approval Owner";
                    }elseif($statuspekerjaan == "C"){
                        $notifapp   = "success";
                        $tooltipapp = "Fix APP sdh di Approval Owner";
                    }
                    //cek apakah temp_id 

                }

                //di level 4 ini kita menentukan id aslinya spk(level2),tahapan(level3),itempekerjaan(level4);

                $getLev2 = $this->db->query("select id from m_hps where idproyek='$idproyek' and level=2 and idspk='$idspk'")->row_array();
                $idspk_by_hps = $getLev2["id"];

                $getLev3 = $this->db->query("select id from m_hps where idproyek='$idproyek' and level=3 and idspk='$idspk' and idtahapan='$idtahapan'")->row_array();
                $idtahapan_by_hps = $getLev3["id"];

                $getLev4 = $this->db->query("select id from m_hps where 
                                             idproyek='$idproyek' 
                                             and level=4 and idspk='$idspk' 
                                             and idtahapan='$idtahapan'
                                             and iditempekerjaan='$iditempekerjaan'
                                             ")->row_array();
                $iditempekerjaan_by_hps = $getLev4["id"];
            

                $btn_app = "<button  data-toggle='tooltip' title='$tooltipapp' 
                                data-idspk='$idspk_by_hps'
                                data-idtahapan='$idtahapan_by_hps'
                                data-iditempekerjaan='$iditempekerjaan_by_hps'
                                data-idproyek='$idproyek'
                                data-level='3'
                                data-id='$id'
                                $addapp
                            class='btn btn-$notifapp btn-xs ieapp'>
                                APP
                            </button>
                        ";

                $btn_hps = "<button $endis $edtdis data-toggle='tooltip' title='Detail HPS' 
                            data-idspk='$idspk'
                            data-idtahapan='$idtahapan'
                            data-iditempekerjaan='$iditempekerjaan'
                            data-idproyek='$idproyek'
                            data-level='3'
                            data-id='$id'
                            $appdis
                        class='btn btn-danger btn-xs iehps'>
                        HPS
                        </button>
                    ";

                $warna        = "#616162";

                
                $depan        = "";
                $belakang     = "";
                $style     = "";

            }

            $buttonAction = "<div class='btn-group' $style>
                                $buttonAdd
                                $buttonEdit
                                
                            
                                <button $endis $hpsdis data-item='' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                                class='btn btn-danger btn-xs $hpsbtn'>
                                <i class='fa fa-trash fa-md'></i>
                                </button>
                            </div>";

            $row[] = $buttonAction;
            $row[] = "<span style='color:$warna'>".$depan.$nomor.$belakang."</span>";//$nomor;
            $row[] = "<span style='color:$warna'>".$depan.$nama.$belakang."</span> ";
            $row[] = $btn_app;
            $row[] = $btn_hps;
            $row[] = "<span style='color:$warna'>".$depan.$satuan.$belakang."</span>";
            $row[] = "<span style='color:$warna'>".$depan.$vol.$belakang."</span>";
            $row[] = "<span style='color:$warna'>".$depan.$hargasat.$belakang."</span>";
            $row[] = "<span style='color:$warna'>".$depan.$jumlah.$belakang."</span>";
            $row[] = "<span style='color:$warna'>".$depan.$bobot.$belakang."</span>";


           

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_hpsdata->count_all(),
            "recordsFiltered" => $this->Model_hpsdata->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    public function hapusAllDetailHPS()
    {
        $master = $this->master;
        $idproyek = $this->input->post("idproyek");
       
        $hasil = $this->Model_hpsdata->hapusAllDetailHPS($master,$idproyek);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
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

        $dataheader = showDataProyek($idproyek);

        $data["dataheader"] = $dataheader;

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
        $this->db->order_by("a.idspk","asc");
        $this->db->order_by("a.idtahapan","asc");
        $this->db->order_by("a.iditempekerjaan","asc");


        $data["datarow"] = $this->db->get()->result_array();
        $data["judul"]   = "DATA HPS";


        
       
        $data["idproyek"]    = $idproyek;

        $usercetak = $this->session->userdata("username");
        $tanggalcetak = date("Y-m-d H:i:s");

        $data["usercetak"] = $usercetak;
        $data["tanggalcetak"] = $tanggalcetak;


        $judul = "Dicetak Oleh Internal System ".$identitas["instansi"]." 
Laporan HPS Awal
".$dataheader["nama"]."
Status : ".$dataheader["status"]."
User Cetak ".$usercetak."
Tanggal Cetak ".$tanggalcetak;

        $fileqrcode = "hpsawal";
        $qcode = qrcodecetaklaporan($judul,$fileqrcode);
        $data["fileqrcode"] = $fileqrcode;
       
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

        $dp = $this->db->query("select nama,user,password from hpsdata where isdeleted=0")->result();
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
        $hasil = $this->Model_hpsdata->getSubData($iditem,$customquery,$kolom_tabelparent);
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

    public function ieHPS()
    {
        //urutannya 
        //cek id 4

        //ini nanti berubah gess.. 
        //datanya copy dari app yess!!
        


        $idproyek = $this->input->post("idproyek");
        $level = $this->input->post("level");
        $idspk = $this->input->post("idspk");
        $idtahapan = $this->input->post("idtahapan");
        $iditempekerjaan = $this->input->post("iditempekerjaan");
        $id = $this->input->post("id");

        $thp = $this->db->query("select nama from m_hps where level='3' and idproyek='$idproyek' and idtahapan='$idtahapan'")->row_array();
        $namatahapan = $thp["nama"];
        //cek tahapan pekerjaan sdh blm 
        $cektahapan = $this->db->query("select * from m_kategoripekerjaan where idproyek=$idproyek and nama='$namatahapan' and idtahapan='$idtahapan'");
        $ada = $cektahapan->num_rows();

        if($ada==0){
            $thp["nama"] = $namatahapan;
            $thp["isdeleted"] = 0;
            $thp["created"] = date("Y-m-d H:i:s");
            $thp["idproyek"] = $idproyek;
            $thp["idtahapan"] = $idtahapan;
            $this->db->insert("m_kategoripekerjaan",$thp);
        }

        $cektahapan = $this->db->query("select id from m_kategoripekerjaan where idproyek=$idproyek and nama='$namatahapan' and idtahapan='$idtahapan'")->row_array();
        $idkategoripekerjaan = $cektahapan["id"];

        //cek apakah di d_hps_pekerjaansatuan sdh ada belum?
        $cek2 = $this->db->query("select * from d_hps_pekerjaansatuan where idproyek='$idproyek' and idhps='$id'");

     

        if($cek2->num_rows()==0){

            $kodebarang = setKodePekerjaan();
            $temp_id = cek_id();
            $temp_id_pekerjaan = $temp_id;
            
            $data["idkategoripekerjaan"] = $idkategoripekerjaan;
            $data["kode"] = $kodebarang;
            $data["status"] = "C";
            $data["temp_id"]    = $temp_id;
            
            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from m_pekerjaansatuan where isdeleted=0")->row_array();
            $data["num"]        = $k["maxnum"]; 
            $data['isdeleted']  = 0;
            $data['useri']      = $this->session->userdata("username");
            $data['iduseri']    = $this->session->userdata("iduser");
            $data['created']    = date('Y-m-d H:i:s'); 
            $data['vol']        = 1; 
    
            $cekhps             = $this->db->query("select * from m_hps where id='$id'")->row_array();
            $data["hargajual"]  = $cekhps["hargasat"];
            $data["nama"]  = $cekhps["nama"];
            $data["idsatuan"]  = $cekhps["idsatuan"];
            $this->db->insert("m_pekerjaansatuan",$data);

            $item["idhps"] = $id;
            $item["idproyek"] = $idproyek;
            $item["temp_idpekerjaan"] = $temp_id;
            $this->db->insert("d_hps_pekerjaansatuan",$item);

        }else{
            $cek3 = $cek2->row_array();
            // print_r($cek3);
            $temp_id_pekerjaan = $cek3["temp_idpekerjaan"];
        }

        //set session master
        $cek3 = $this->db->query("select id from m_pekerjaansatuan where temp_id=$temp_id_pekerjaan")->row_array();
        $idpekerjaansatuan = $cek3["id"];
        $this->session->set_userdata("pekerjaansatuan","$idpekerjaansatuan");



    }

    public function ieApp()
    {
        //urutannya 
        //cek id 4
        $idproyek  = $this->input->post("idproyek");
        $level     = $this->input->post("level");
        $idspk     = $this->input->post("idspk");
        $idtahapan = $this->input->post("idtahapan");
        $iditempekerjaan = $this->input->post("iditempekerjaan");
        $id       = $this->input->post("id");

        //menentukan id aslinya spk,tahapan dan item 

        $thp = $this->db->query("select nama from m_hps where level='3' and idproyek='$idproyek' and idtahapan='$idtahapan'")->row_array();
        $namatahapan = $thp["nama"];
        //cek tahapan pekerjaan sdh blm 
        $cektahapan = $this->db->query("select * from m_kategoripekerjaan where idproyek=$idproyek and nama='$namatahapan' and idtahapan='$idtahapan'");
        $ada = $cektahapan->num_rows();

        //buat kategori pekerjaan 
        if($ada==0){
            $thp["nama"] = $namatahapan;
            $thp["isdeleted"] = 0;
            $thp["created"] = date("Y-m-d H:i:s");
            $thp["idproyek"] = $idproyek;
            $thp["idspk"] = $idspk;
            $thp["idtahapan"] = $idtahapan;
            $this->db->insert("m_kategoripekerjaan",$thp);
        }

        //cek idkategoripekerjaannya.
        $cektahapan = $this->db->query("select id from m_kategoripekerjaan 
                                        where idproyek=$idproyek 
                                        and nama='$namatahapan' 
                                        and idtahapan='$idtahapan' 
                                        and idspk='$idspk'
                                        and isdeleted=0")->row_array();

        $idkategoripekerjaan = $cektahapan["id"];

        //cek apakah di d_app_pekerjaansatuan sdh ada belum? ini adalah link, misal dalam 1 pekerjaan satuan itu digunakan lebih dari 1 app
        //jadi dibuatkan tabel yang menyimpan data idproyek, idhps dan idpekerjaannya.
        /*

        1 master pekerjaan satuan (app) bisa menghandling beberapa item pekerjaan di detail HPS.
           

        */
        //buat master_pekerjaan app nya.
        $cek2 = $this->db->query("select * from d_app_pekerjaansatuan where idproyek='$idproyek' and iditempekerjaan='$id'"); //idhps adalah id di detail m_hps

        if($cek2->num_rows()==0){

            $kodepekerjaan     = setKodePekerjaan();
            $temp_id           = cek_id();
            $temp_id_pekerjaan = $temp_id;
            
            $data["idkategoripekerjaan"] = $idkategoripekerjaan;
            $data["kode"]                = $kodepekerjaan;
            $data["status"]              = "O";
            $data["temp_id"]             = $temp_id;
            
            $k = $this->db->query("select ifnull(max(num),0)+1 as maxnum from m_pekerjaansatuan where isdeleted=0")->row_array();
            $data["num"]        = $k["maxnum"]; 
            $data['isdeleted']  = 0;
            $data['useri']      = $this->session->userdata("username");
            $data['iduseri']    = $this->session->userdata("iduser");
            $data['created']    = date('Y-m-d H:i:s'); 
            $data['vol']        = 1; 
            $data['idproyek']   = $idproyek; 
            $data["idspk"]      = $idspk;
            $data["idtahapan"]  = $idtahapan;
            $data["iditempekerjaan"]  = $iditempekerjaan;
            $cekhps             = $this->db->query("select * from m_hps where id='$id'")->row_array();
            $data["nama"]       = $cekhps["nama"];
            $data["idsatuan"]   = $cekhps["idsatuan"];

            $this->db->insert("m_pekerjaansatuan",$data);


            $item["idproyek"]   = $idproyek;
            
            $item["iditempekerjaan"]  = $id;
            $item["temp_idpekerjaan"] = $temp_id;
            $this->db->insert("d_app_pekerjaansatuan",$item);

        }else{
            $cek3 = $cek2->row_array();
            $temp_id_pekerjaan = $cek3["temp_idpekerjaan"];
        }

        $cek3              = $this->db->query("select id from m_pekerjaansatuan where temp_id=$temp_id_pekerjaan")->row_array();
        $idpekerjaansatuan = $cek3["id"];
        $this->session->set_userdata("pekerjaansatuan","$idpekerjaansatuan");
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
        $hasil = $this->Model_hpsdata->saveM7($master, $items);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_hpsdata->saveAkses();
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
        $hasil = $this->Model_hpsdata->hpsM7($tabelmaster, $syarathapus, $id);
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
