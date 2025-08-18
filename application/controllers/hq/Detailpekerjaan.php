<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Detailpekerjaan extends CI_Controller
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
        // echo $this->db->last_query();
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

        // echo $this->db->last_query();
        $idlevel = $this->session->userdata("idlevel");
        $query2 = "select a.add,a.edit,a.delete,a.print,a.approve from detailakses a 
                   where a.idmenu='$idmenu' and a.idlevel='$idlevel'";
        $akses  = $this->db->query($query2)->row_array();

        $temp_id_tabel = $p["temp_id_tabel"];
        // echo "ini temp_idtabel $temp_id_tabel";
        //cek buat form 
        $dtbuatform = $this->db->query("select * from t_buatform where temp_id=$temp_id_tabel")->row_array();
        $jmlbaris = $dtbuatform["jmlbaris"];
        $jmlkolom = $dtbuatform["jmlkolom"];

        // echo $this->db->last_query();

        // echo "jmlkolom $jmlkolom";
        // echo "jmlbaris $jmlbaris";



        //set manualy
        $this->scope  = "hq";
        $this->lastversion = getLastVersion(); 
        $this->isglobal = "T";
        ($this->isglobal == "Y") ? $this->load->model('global/Model_detailpekerjaan') : $this->load->model($this->scope . '/Model_detailpekerjaan');
        $this->load->model($this->scope . '/Model_satuanpekerjaan');
        $this->folderview = ($this->isglobal == "Y") ? "global/detailpekerjaan" : $this->scope . "/detailpekerjaan";
        $this->things = "detailpekerjaan";
        $this->master = array(
            "company_id" => COMPANY_ID,
            "temp_id_tabel" => $p["temp_id_tabel"],
            "temp_id_tabelchild" => $p["temp_id_tabelchild"],
            "controller_child" => $p["controller_child"],
            "iduser" => $this->session->userdata("iduser"),
            "scope" =>  $this->scope,
            "leveluser" => $this->session->userdata("level"),
            "idmenu" => $idmenu,
            "menuparent"=>$p["menuparent"],
            "menu"=>$p["menu"],
            "jmlkolom" => $jmlkolom,
            "jmlbaris" => $jmlbaris,
            "yAdd" => isset($akses["add"]) ? $akses["add"] : "T",
            "yEdit" => isset($akses["edit"]) ? $akses["edit"] : "T",
            "yDelete" => isset($akses["delete"]) ? $akses["delete"] : "T",
            "yPrint" => isset($akses["print"]) ? $akses["print"] : "T",
            "yApprove" => isset($akses["approve"]) ? $akses["approve"] : "T",
            "id_form" => "formM7", // form input edit
            "id_formwizard" => "formMWizard", // form input edit
            // "tabel" => "m_detailpekerjaan",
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
        //  print_r($showt);
        $this->ie_items = $ie_item;
      
        $dttabel        = showDataTabelNew($temp_id_tabel);
        $this->tabel    = $dttabel["namatabel"]; // $this->tabel;

        $temp_id_tabel  = $this->master["temp_id_tabel"];
        $ie_item        = getIEItem($temp_id_tabel,"filter",1);
        $nm             = $ie_item[0]["nm"];

        $session_master = $ie_item[0]["session_master"];
        $valuesession  = $this->session->userdata("$session_master");

        //get temp_id_tabelparent 
        $cek = $this->db->query("select b.temp_id from t_buatform a left join t_buatform b on a.formparent=b.id 
                                where a.temp_id=$temp_id_tabel");
        if($cek->num_rows()>0){
            $x = $cek->row_array();
            $temp_id_tabelparent = $x["temp_id"];
        }else{
            $temp_id_tabelparent = "";
        }
        $this->master["temp_id_tabelparent"] = $temp_id_tabelparent;

        $this->master["nm_link"]        = $nm;
        $this->master["session_master"] = $session_master;
        $this->master["valuesession"]   = $valuesession;

    }

    public function downloadTemplate_old(){
       
        $this->load->helper('download');
        $data = file_get_contents('./excel/templatehps.xlsx');
        force_download("templatehps.xlsx",$data);
    }

    public function downloadTemplate(){
       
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

        //data pekerjaan 
        /*

        $cek3              = $this->db->query("select id from m_pekerjaansatuan where temp_id=$temp_id_pekerjaan")->row_array();
        $idpekerjaansatuan = $cek3["id"];
        $this->session->set_userdata("pekerjaansatuan","$idpekerjaansatuan");

        */
        
        $idpekerjaansatuan = $this->session->userdata("pekerjaansatuan");
        $queryinfo = "select a.*,b.nama as kategoripekerjaan,c.nama as proyek,
                      d.nama as spk
                      from m_pekerjaansatuan a 
                      left join m_kategoripekerjaan b on a.idkategoripekerjaan=b.id 
                      left join m_proyek c on a.idproyek=c.id 
                      left join m_hps d on a.idspk=d.id
                      where a.id='$idpekerjaansatuan'";
        $qi = $this->db->query($queryinfo)->row_array();


        $sheet->setCellValue("A1", "IDPEKERJAAN"); 
        $sheet->setCellValue("B1", $idpekerjaansatuan); 

        $sheet->getStyle("B1")->applyFromArray($styleArrayFont);

        $sheet->setCellValue("A2", "Proyek"); 
        $sheet->setCellValue("B2", $qi["proyek"]); 

        $sheet->getStyle("B2")->applyFromArray($styleArrayFont);

        $sheet->setCellValue("A3", "SPK"); 
        $sheet->setCellValue("B3", $qi["spk"]); 

        $sheet->getStyle("B3")->applyFromArray($styleArrayFont);

        $sheet->setCellValue("A4", "Tahapan"); 
        $sheet->setCellValue("B4", $qi["kategoripekerjaan"]); 

        $sheet->getStyle("B4")->applyFromArray($styleArrayFont);

        $sheet->setCellValue("A5", "Pekerjaan"); 
        $sheet->setCellValue("B5", $qi["nama"]); 

        $sheet->getStyle("B5")->applyFromArray($styleArrayFont);

        //contoh satuan 
        $dtsatuan = $this->db->query("select nama from m_satuanbarang where isdeleted=0 order by nama asc")->result_array();
        $sheet->setCellValue("G1", "Contoh Pengisian Satuan"); 
        $sheet->getStyle("G1")->applyFromArray($styleArrayFont);

        $ur = 1;
       
        for ($j=0; $j < count($dtsatuan); $j++) { 
            # code...
             $ur++;
             $label = $dtsatuan[$j]["nama"];
             $cell  = "G".$ur;
             $cellkol  = "G";

             $sheet->setCellValue($cell, $label);
            //  $sheet->getStyle($cell)->applyFromArray($styleArrayFont);
             $sheet->getStyle($cell)->applyFromArray($styleArray);
             $sheet->getColumnDimension($cellkol)->setAutoSize(true);
        }

        //contoh pos beban 
        $dtkelompok = $this->db->query("select nama from m_kelompokbarang where isdeleted=0 and id <= 5")->result_array();
        $sheet->setCellValue("H1", "Contoh Pengisian Pos Beban"); 
        $sheet->getStyle("H1")->applyFromArray($styleArrayFont);
        $sheet->getStyle("H1")->applyFromArray($styleArray);

        $ur = 1;
       
        for ($j=0; $j < count($dtkelompok); $j++) { 
            # code...
             $ur++;
             $label = $dtkelompok[$j]["nama"];
             $cell  = "H".$ur;
             $cellkol  = "H";

             $sheet->setCellValue($cell, $label);
            //  $sheet->getStyle($cell)->applyFromArray($styleArrayFont);
             $sheet->getStyle($cell)->applyFromArray($styleArray);
             $sheet->getColumnDimension($cellkol)->setAutoSize(true);
        }




        for ($i=0; $i < count($dtlabel); $i++) { 
            # code...
             $label = $dtlabel[$i];
             $cell  = $abjad[$i]."7";
             $cellkol  = $abjad[$i];

             $sheet->setCellValue($cell, $label);
             $sheet->getStyle($cell)->applyFromArray($styleArrayFont);
             $sheet->getStyle($cell)->applyFromArray($styleArray);
             $sheet->getColumnDimension($cellkol)->setAutoSize(true);
        }
        

        $writer = new Xlsx($spreadsheet);
		$filename = "Template $judul - ".$qi["proyek"]." - ".$qi["nama"];
			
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

           

            $nm             = $master["nm_link"];
            $valuesession   = $master["valuesession"]; // $this->session->userdata("$session_master");

            $idpekerjaansatuan = $sheet[0][1];

            if($idpekerjaansatuan!=$valuesession){
                $Sukses = "T";
                $Pesan  = "Cek Kembali File yang anda upload, Data Pekerjaan tidak Sesuai (Jangan Ubah Id Pekerjaan di File Excel)!";
            }

        $dtpro     = $this->db->query("select * from m_pekerjaansatuan where id='$idpekerjaansatuan'")->row_array();
        $idproyek  = $dtpro["idproyek"];
        $idspk     = $dtpro["idspk"];
        $idtahapan = $dtpro["idtahapan"];
        $iditempekerjaan = $dtpro["iditempekerjaan"];

        // echo "jan";
        


            if($Sukses=="Y"){
                $sdhAd = $this->db->query("select * from $tabel where $nm='$valuesession' and isdeleted=0")->num_rows();
                $dataexcels = [];
                //MULAI BARIS 7
                for($i = 7; $i < count($sheet);$i++)
                {
                    //ini baru
                    $dataexcel = [];
                    $insert = "Y";

                    $urut = 0;

                    $idkelompokbarang = "";
                    $idbarang = "";
                    $idsatuan = "";
                    $idgroupbarang = "";
                    for($j=0;$j< count($allitems);$j++){

                        $urut++;
                        $nm           = $allitems[$j]["nm"];
                        $base_tabel   = $allitems[$j]["base_tabel"];
                        $label        = $allitems[$j]["label"];
                        $source_kolom = $allitems[$j]["source_kolom"];
                        $required     = $allitems[$j]["required"];
                        $value        = trim($sheet[$i][$urut]);
                        // $Pesan .= "$value - ";
                        $jns          = $allitems[$j]["jns"];

                        if($jns=="selcustomquery" && $value!="" && $nm!="idbarang"){
                            $cek = $this->db->query("select id,$source_kolom from $base_tabel where $source_kolom='$value' and isdeleted=0");
                            if($cek->num_rows()==0){
                                $abjadKolom = $abjad[$j];
                                $Pesan .= "Baris ke $i Data Label $label : ".$value." -> Tidak ada di Master $label
                                        ";
                                $insert = "T";
                                $Sukses = "T";
                                break;
                            }else{
                                //jika ada cek idnya
                                $yes = $cek->row_array();
                                $value = $yes["id"];
                            }
                        }

                        if($nm=="idbarang"){
                            $idbarang = $value;
                        }

                        if($nm=="idsatuan"){
                             $idsatuan = $value;
                         }

                         if($nm=="idkelompokbarang"){
                            $idkelompokbarang = $value;
                        }

                        $dataexcel["$nm"] = $value;
                    }

                    if($idbarang==""){
                        continue;
                    }
                    //cek apakah sdh ada di m_groupbarang 
                    $cekgroup = "select * from m_groupbarang where 
                                 nama='$idbarang'
                                 and idsatuan='$idsatuan'
                                 and idkelompokbarang='$idkelompokbarang'
                                 ";
                    $cekk2 = $this->db->query($cekgroup);
                    if($cekk2->num_rows()==0){
                         $kodegroup                 = setKodeGroupBarang($idkelompokbarang,$idsatuan,$idbarang);

                         $group                     = [];
                         $group["nama"]             = $idbarang;
                         $group["idsatuan"]         = $idsatuan;
                         $group["idkelompokbarang"] = $idkelompokbarang;
                         
                         $group["kode"]             = $kodegroup;
                         $group["isdeleted"]        = 0;
                         $group["useri"]            = $this->session->userdata("user");    
                         $group["created"]          = date("Y-m-d H:i:s");

                         $this->db->insert("m_groupbarang",$group);
                    }
                    $cekk2     = $this->db->query($cekgroup)->row_array();
                    $idgroupbarang = $cekk2["id"];

                    //cek apakah sdh ada di m_barang 
                    $cekbarang = "select * from m_barang where 
                                  nama='$idbarang' 
                                  and idsatuan='$idsatuan' 
                                  and idproyek='$idproyek'
                                  and idspk='$idspk'
                                  and idtahapan='$idtahapan'
                                  and iditempekerjaan='$iditempekerjaan'
                                  and idpekerjaansatuan='$idpekerjaansatuan'
                                  and isdeleted=0 
                                  and idkelompokbarang='$idkelompokbarang'";

                    $cekk = $this->db->query($cekbarang);
                    if($cekk->num_rows()==0){
                        //buat barangnya 
                        // echo "idbarang $idbarang - ";

                        $barang = [];
                        $barang["nama"]             = $idbarang;
                        $barang["idkelompokbarang"] = $idkelompokbarang;
                        $barang["idsatuan"]         = $idsatuan;
                        $barang["idproyek"]         = $idproyek;
                        $barang["idspk"]            = $idspk;
                        $barang["idtahapan"]        = $idtahapan;
                        $barang["iditempekerjaan"]  = $iditempekerjaan;
                        $barang["idpekerjaansatuan"]  = $idpekerjaansatuan;
                        $barang["idsatuan"]         = $idsatuan;
                        $barang["idgroupbarang"]         = $idgroupbarang;
                        $barang["isdeleted"]        = 0;
                        $barang["useri"]            = $this->session->userdata("user");    
                        $barang["created"]          = date("Y-m-d H:i:s");
                        $kode                       = setKodeItemDasarNew($idkelompokbarang,$idproyek,$idspk,$idtahapan,$iditempekerjaan);
                        $barang["kode"]             = $kode;

                        // print_r($barang);
                        $this->db->insert("m_barang",$barang);
                        
                    }

                    $cek2        = $this->db->query($cekbarang)->row_array();
                    $idbarangnya = $cek2["id"];
                    $kode = $cek2["kode"];

                    // echo "idbarangnya $idbarangnya";

                    $dataexcel["idbarang"] = $idbarangnya;
                    $dataexcel["kode"] = $kode;
                    $dataexcel["idgroupbarang"] = $idgroupbarang;

                    // print_r($dataexcel);

                    if($idbarangnya!=""){
                        $dataexcels[] = $dataexcel;
                    }
                }
            }

            // echo "disini sukses $Sukses";
            // print_r($dataexcels);

            if($Sukses=="Y"){
                //insert 
                for ($i=0; $i < count($dataexcels); $i++) { 
                    
                        // print_r($dataexcels);
                        $itemdataexcel = $dataexcels[$i];
                        $master["tabel"] = $tabel;
                        $hasil = $this->Model_detailpekerjaan->saveM7($master,$allitems,"fromexcel",$itemdataexcel);
                        $Suks = $hasil["Sukses"];

                        if($Suks=="T"){
                            $Pesan .= "Baris ke $i = ". $hasil["Pesan"]."
                                    ";
                        }

                    

                }
            }
            // }

           

            
           
               
            $this->db->trans_commit();
            $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan,"totalHPS"=>$totalHPS,"ppnHPS"=>$ppnHPS,"grandtotalHPS"=>$grandtotalHPS);
            // $hasil    = array('Sukses'=>$Sukses,'Pesan'=>$Pesan);
            $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($hasil));
        }
    }
    public function uploadexcelAll()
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

           

            $nm             = $master["nm_link"];
            $valuesession   = $master["valuesession"]; // $this->session->userdata("$session_master");

            $sdhAd = $this->db->query("select * from $tabel where $nm='$valuesession' and isdeleted=0")->num_rows();
           
            $dataexcels = [];

                for($i = 1; $i < count($sheet);$i++)
                    {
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
                            // $Pesan .= "$value - ";
                            $jns          = $allitems[$j]["jns"];

                            //khusus
                            if($nm!="idbarang"){

                                if($jns=="selcustomquery" && $value!=""){
                                    $cek = $this->db->query("select id,$source_kolom from $base_tabel where $source_kolom='$value' and isdeleted=0");
                                    if($cek->num_rows()==0){
                                        $abjadKolom = $abjad[$j];
                                        $baris = $i + 2;
                                        $Pesan .= "Baris ke $baris Data Label $label : ".$value." -> Tidak ada di Master $label
                                                ";
                                        $insert = "T";
                                        $Sukses = "T";
                                        break;
                                    }else{
                                        //jika ada cek idnya
                                        $yes = $cek->row_array();
                                        $value = $yes["id"];
                                    }
                                }

                            }else{

                                $satuan = strtoupper(trim($sheet[$i][3]));

                                $ceka = $this->db->query("select id from m_satuanbarang where nama='$satuan' and isdeleted=0")->row_array();
                                $bef = $this->db->last_query();
                                $idsatuanK = $ceka["id"];

                                $cek = $this->db->query("select id,$source_kolom from $base_tabel where $source_kolom='$value' and idsatuan = '$idsatuanK' and isdeleted=0");
                                    if($cek->num_rows()==0){
                                        $abjadKolom = $abjad[$j];
                                        $baris = $i + 2;
                                        $pes = $this->db->last_query();
                                        $Pesan .= "$bef -  $pes Baris ke $baris Data Label $label : ".$value." dengan Satuan $satuan, Tidak ada di Master $label
                                                ";
                                        $insert = "T";
                                        $Sukses = "T";
                                        break;
                                    }else{
                                        //jika ada cek idnya
                                        $yes = $cek->row_array();
                                        $value = $yes["id"];
                                    }
                                }


                            

                            


                            $dataexcel["$nm"] = $value;
                            
                        }

                        $dataexcels[] = $dataexcel;

                        
                        
        
                    }

                    if($Sukses=="Y"){
                        //insert 
                        for ($i=0; $i < count($dataexcels); $i++) { 
                            
                            //   $dtexcel = $dataexcels[$i];
                            //      print_r($dtexcel);
                                $itemdataexcel = $dataexcels[$i];
                                $master["tabel"] = $tabel;
                                $hasil = $this->Model_detailpekerjaan->saveM7($master,$allitems,"fromexcel",$itemdataexcel);
                                $Suks = $hasil["Sukses"];
    
                                if($Suks=="T"){
                                    $Pesan .= "Baris ke $i = ". $hasil["Pesan"]."
                                            ";
                                }
    
                            
    
                        }
                    }
            // }

           

            
           
               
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

        $base_url = base_url();
        $scope = $master["scope"];

        $nm             = $master["nm_link"];
        $session_master = $master["session_master"];
        $valuesession   = $master["valuesession"]; // $this->session->userdata("$session_master");

       
        $custScript = "
                          var valuesession = '$valuesession';
                          var scope = '$scope';

                          $('#$nm').val(valuesession).trigger('change');

                          $(document).on('change','#$nm',function(e){
                            e.preventDefault();
                            // showloading('show');
                            var valuesession = $(this).val();
                            // alert(valuesession);
                            var base_url = '$base_url';
                            $.ajax({
                                url: base_url + 'Tools/setSession',
                                type : 'post',
                                data : {session_master:'$session_master',valuesession:valuesession},
                                success : function(msg){
                                    console.log(msg);
                                    // $.LoadingOverlay('hide');
                                    var linkadd = base_url+scope + '/Detailpekerjaan';
                                   window.location.href = linkadd;
                        
                                }
                            })
                        })
                       ";

       
        

        $data['master'] = $master;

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
                                    "assets/plugins/jquery-smart-wizard/src/css/smart_wizard.css",
                                    "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.css",
                                    "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
                                    "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.css",
                                    "assets/plugins/croppie/croppie.css",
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
                                "assets/plugins/jquery-smart-wizard/src/js/jquery.smartWizard.js",
                                "assets/plugins/highlight/highlight.common.js",
                                "assets/js/demo/render.highlight.js",
                                // "assets/plugins/select2/dist/js/select2.min.js",
                                "assets/plugins/select2/dist/js/select2.full.min.js",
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

    public function indexmini()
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

        $base_url = base_url();
        $scope = $master["scope"];

        $nm             = $master["nm_link"];
        $session_master = $master["session_master"];
        $valuesession   = $master["valuesession"]; // $this->session->userdata("$session_master");

       
        $custScript = "
                          var valuesession = '$valuesession';
                          var scope = '$scope';

                          $('#$nm').val(valuesession).trigger('change');

                          $(document).on('change','#$nm',function(e){
                            e.preventDefault();
                            // showloading('show');
                            var valuesession = $(this).val();
                            // alert(valuesession);
                            var base_url = '$base_url';
                            $.ajax({
                                url: base_url + 'Tools/setSession',
                                type : 'post',
                                data : {session_master:'$session_master',valuesession:valuesession},
                                success : function(msg){
                                    console.log(msg);
                                    // $.LoadingOverlay('hide');
                                    var linkadd = base_url+scope + '/Detailpekerjaan';
                                   window.location.href = linkadd;
                        
                                }
                            })
                        })
                       ";

       
        

        $data['master'] = $master;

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
                                    "assets/plugins/jquery-smart-wizard/src/css/smart_wizard.css",
                                    "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.css",
                                    "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
                                    "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.css",
                                    "assets/plugins/croppie/croppie.css",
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
                                "assets/plugins/jquery-smart-wizard/src/js/jquery.smartWizard.js",
                                "assets/plugins/highlight/highlight.common.js",
                                "assets/js/demo/render.highlight.js",
                                // "assets/plugins/select2/dist/js/select2.min.js",
                                "assets/plugins/select2/dist/js/select2.full.min.js",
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
        $this->load->view("global/header_menumini",$data);
        if($otority){
            $this->load->view($this->folderview."/contentmini");
            $this->load->view('global/modalscope');
            $this->load->view("global/modalwidth");
        }else{
            $this->load->view("global/forbidden");
        }  
        $this->load->view("global/footermini");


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
                                            //didetailpekerjaan all
        $ie_item = getIEItem($temp_id_tabel,"all",3); 


        $hasil = $this->Model_detailpekerjaan->saveM7Wizard($master, $ie_item,$mode);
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
                                    toolbardetailpekerjaans: {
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
        $dts_jns         = $showtampilkolom["dts_jns"];

        $ie_item        = getIEItem($temp_id_tabel,"filter",1);
        $nm             = $ie_item[0]["nm"];

        $session_master = $ie_item[0]["session_master"];
        $valuesession = $this->session->userdata("$session_master");

       
        $this->Model_detailpekerjaan->set_variable($showtampilkolom,$tabel,$nm,$valuesession);
        $list            = $this->Model_detailpekerjaan->get_datatables();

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
            $row[] = "<div class='btn-group' >
                        <button $edtdis data-id='$id' data-toggle='tooltip' title='Edit'
                        class='btn btn-primary btn-xs $edtbtn'>
                        <i class='fa fa-edit fa-md'></i>
                        </button>
                    
                        <button $hpsdis data-item='' data-id='$dt->id' data-toggle='tooltip' title='Hapus'
                        class='btn btn-danger btn-xs hapusdetailnew'>
                        <i class='fa fa-trash fa-md'></i>
                        </button>
                    </div>";

            $dj = -1;
            foreach($ajax_column as $a){

                $dj++;
                $jns = $dts_jns[$dj];
                $value = $dt->$a;
                if($jns=="formatmoney" || $jns=="number" || $jns=="decimalkoma"){
                    $value = convMoneyCustom($value,2);
                }
                $row[] = $value;   
            }

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Model_detailpekerjaan->count_all(),
            "recordsFiltered" => $this->Model_detailpekerjaan->count_filtered(),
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
        $this->db->order_by("a.urutlev2","asc");
        $this->db->order_by("a.urutlev3","asc");
        $this->db->order_by("a.urutlev4","asc");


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

    function cetakdata(){

        $data["page_width"] = 210;
        $data["page_height"] = 297;

        $company_id = COMPANY_ID;
        $cek = $this->db->query("select id from m_otoritasaplikasi where aplikasi='$company_id'")->row_array();
        $idaplikasi = $cek["id"];
        $identitas = $this->db->query("select * from identitas where idaplikasi='$idaplikasi'")->row_array();

        $data["identitas"] = $identitas;
        $master            = $this->master;

        $temp_id_tabelparent = $master["temp_id_tabelparent"];

        $showtampilkolomparent     = showTampilKolom($temp_id_tabelparent,"tabel");
        $allitems_parent     = $showtampilkolomparent["allitems"]; // data ie_item header
        $ie_items_parent     = $showtampilkolomparent["ie_item"]; // data ie_item header
        $ie_master_parent     = $showtampilkolomparent["ie_master"]; // data ie_item header

        $dttabelparent       = showDataTabelNew($temp_id_tabelparent);
        $tabelparent         = $dttabelparent["namatabel"]." a";

        $jeniscetak = $this->uri->segment(4);

        if($jeniscetak=="alone"){
            $id_item_parent      = $master["valuesession"];
            $dataparents         = array($id_item_parent);
        }else{
            $dataparents = explode("-",$jeniscetak);
        }

        // print_r($dataparents);

        $alldatacetak = [];

        $temp_id_tabel   = $this->master["temp_id_tabel"];
        $dttabel         = showDataTabelNew($temp_id_tabel);
        $tabel           = $dttabel["namatabel"]." a"; // $this->tabel;
     
        $showtampilkolom = showTampilKolom($temp_id_tabel,"tabel","pdf");
        $label_detail    = $showtampilkolom["label"];
        $widths    = $showtampilkolom["widths"];
        $aligns    = $showtampilkolom["aligns"];
        $allitems_detail     = $showtampilkolom["allitems"];
        $ie_items_detail     = $showtampilkolom["ie_item"];
       

        $ie_item         = getIEItem($temp_id_tabel,"filter",1);
        $nm              = $ie_item[0]["nm"];
        
        for ($i=0; $i < count($dataparents); $i++) { 

            $eachitem = [];
            $id_item_parent = $dataparents[$i];
            $this->Model_satuanpekerjaan->set_variable($showtampilkolomparent,$tabelparent);
            $list           = $this->Model_satuanpekerjaan->get_datatables_one($id_item_parent);
            $dataparent     = $list;
            $eachitem["parent"] = $list;

            $this->Model_detailpekerjaan->set_variable($showtampilkolom,$tabel,$nm,$id_item_parent);
            $listdata            = $this->Model_detailpekerjaan->get_datatables("ALONE");

            $eachitem["detail"] = $listdata;
            $alldatacetak[] = $eachitem;
            
        }

        // $this->output
        //     ->set_content_type('application/json')
        //     ->set_output(json_encode($alldatacetak));

        $data["alldatacetak"] = $alldatacetak;

        $data["allitems_parent"] = $allitems_parent;
        $data["allitems_detail"] = $allitems_detail;

        $data["ie_items_parent"] = $ie_items_parent;
        $data["ie_items_detail"] = $ie_items_detail;
        $data["label_detail"] = $label_detail;
        $data["widths_detail"] = $widths;
        $data["aligns_detail"] = $aligns;
       
        $data["jmlkolomparent"]              = $ie_master_parent["jmlkolom"];
        $data["jmlbarisparent"]              = $ie_master_parent["jmlbaris"];
        $data["rasio_width_content_parent"]  = array(30,5,65); //total harus 100%

        // $this->output
        //     ->set_content_type('application/json')
        //     ->set_output(json_encode($ie_items_parent));
        
       
        $dtkop = $this->db->query("select judul from t_buatform where temp_id=$temp_id_tabelparent")->row_array();

        $data["judul"]    = $dtkop["judul"];

        $usercetak = $this->session->userdata("username");
        $tanggalcetak = date("Y-m-d H:i:s");

        $data["usercetak"] = $usercetak;
        $data["tanggalcetak"] = $tanggalcetak;
        
         return $this->load->view($this->folderview . '/cetakdata',$data);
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

        $dp = $this->db->query("select nama,user,password from detailpekerjaan where isdeleted=0")->result();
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
        $hasil = $this->Model_detailpekerjaan->getSubData($iditem,$customquery,$kolom_tabelparent);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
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
        $hasil = $this->Model_detailpekerjaan->saveM7($master, $items);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    public function saveAkses()
    {
        $hasil = $this->Model_detailpekerjaan->saveAkses();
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
        $hasil = $this->Model_detailpekerjaan->hpsM7($master,$tabelmaster, $syarathapus, $id);
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    public function hapusalldetail()
    {
        $master = $this->master;
       
        $hasil = $this->Model_detailpekerjaan->hapusalldetail($master);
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
