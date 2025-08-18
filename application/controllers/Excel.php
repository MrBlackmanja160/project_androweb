<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Excel extends CI_Controller{

    public function printExcel()
        {
        	//ini_set('memory_limit', '-1');
            //load librarynya terlebih dahulu
            //jika digunakan terus menerus lebih baik load ini ditaruh di auto load
            $this->load->library("Excel/PHPExcel");
            //membuat objek PHPExcel
          //  $objPHPExcel = new PHPExcel();
            $fileType = 'Excel2007';
            $fileName = 'excel/Laporan Histori Pekerjaan.xlsx';
            
            // Read the file
            $objReader = PHPExcel_IOFactory::createReader($fileType);
            $objPHPExcel = $objReader->load($fileName);

			$id_tahun        = date("Y");

			$judul           = "TAHUN ".$id_tahun;

			$bottomborder    = array(
				                'borders' => array(
								'bottom' => array(
									'style' => PHPExcel_Style_Border::BORDER_THIN
								    )
			                   ));
			$RLborder    = array(
				                'borders' => array(
								'right' => array(
									'style' => PHPExcel_Style_Border::BORDER_THIN
								    ),
								'left' => array(
									'style' => PHPExcel_Style_Border::BORDER_THIN
								    )
			                   ));
			$Rborder    = array(
				                'borders' => array(
								'right' => array(
									'style' => PHPExcel_Style_Border::BORDER_THIN
								    )
			                   ));
			$lborder    = array(
				                'borders' => array(
								'left' => array(
									'style' => PHPExcel_Style_Border::BORDER_THIN
								    )
			                   ));
			$fontbold = array(
				        'font'  => array(
				        'bold'  => true,
				        'size'  => 12,
				        'name'  => 'Calibri'
				    ));
			$fontbold13 = array(
				        'font'  => array(
				        'bold'  => true,
				        'size'  => 13,
				        'name'  => 'Calibri'
				    ));
			$fontbold14 = array(
				        'font'  => array(
				        'bold'  => true,
				        'size'  => 14,
				        'name'  => 'Calibri'
				    ));
			$center = array(
			        'alignment' => array(
			            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
			        )
			    );
			

						
			$jamcetak     = date('d-m-Y H:i:s');
			$user         = $this->session->userdata("username");
			$ketcetak     = 'Tgl Cetak : '.$jamcetak.' - '.$user;

			
			$objPHPExcel->setActiveSheetIndex(0)
                        ->setCellValue('A1', "LAPORAN HISTORI PEKERJAAN ".$id_tahun)
                        ->setCellValue('A2', getInstansi())
                        ->setCellValue('A4', $ketcetak);
            //set baris pertama 
            $br           = 8;
            $no           = 0;


           $idlokasi = $this->input->post("id_lokasi");
           $idtahun  = $this->input->post("id_tahun");
           $idwilayah = $this->input->post("id_wilayah");

           if($idwilayah=="ALL"){
           	   $konWilayah = "";
           }else{
               $konWilayah = "AND a.idwilayah=$idwilayah";
           }

           if($idlokasi=="ALL"){
              $konlokasi= "WHERE a.HPS=0";
           }elseif ($idlokasi=="ALLSUNGAI") {
           	  $konlokasi = "WHERE a.jenislokasi=1  and a.HPS=0 and a.idparent IS NOT NULL";
           }elseif ($idlokasi=="ALLSITU") {
           	  $konlokasi = "WHERE a.jenislokasi=2  and a.HPS=0";
           }elseif ($idlokasi=="ALLPANTAI") {
           	 $konlokasi = "WHERE a.jenislokasi=3  and a.HPS=0 and a.idparent IS NOT NULL";
           }elseif ($idlokasi=="ALLEMBUNG") {
           	 $konlokasi = "WHERE a.jenislokasi=4  and a.HPS=0";
           }else{
             $konlokasi = "WHERE a.id=$idlokasi  and a.HPS=0";
           }

           $dtlokasi = $this->db->query("SELECT a.*,IF(c.YTSegment=1,a.lokasi,CONCAT(d.lokasi,' - ',a.lokasi)) AS fixlokasi FROM lokasi a 
           	                             LEFT JOIN jenis_lokasi c on a.jenislokasi=c.id 
           	                             LEFT JOIN lokasi d on a.idparent=d.id
           	                             $konlokasi $konWilayah
           	                             AND ((c.YTSegment=2 AND a.idparent IS NOT NULL) OR c.YTSegment=1)
           	                             group by a.id");
         //  echo $this->db->last_query();

           $br = 7;
           $brAwal = $br;
           $noA = 0; //penomoran untuk lokasi
           $grandtotdetkerjaPagu="=";
           $grandtotdetkerjaKontrak = "=";
           $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(0);
           $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(0);
           foreach ($dtlokasi->result_array() as $lok) {
           	   $noA++;
           	   $br++;

           	   

           	   $lokasi   = $lok['fixlokasi'];
           	   $idlokasi = $lok["id"];
           	   $objPHPExcel->setActiveSheetIndex(0)
	                            ->setCellValue("A".$br,$noA)
	                            ->setCellValue("B".$br,$lokasi);
	           $objPHPExcel->getActiveSheet()->getStyle("A".$br.":B".$br)->applyFromArray($fontbold);        

	           //mari kita cek pekerjaannya jhon.      
	           $dtpekerjaan = $this->db->query("select * from m_pekerjaan where idlokasi=$idlokasi and HPS=0");
	           $jmpekerjaan = $dtpekerjaan->num_rows();
	           $brAwalPekerjaan = $br;
	           if($jmpekerjaan==0){
	           	//jika tidak ada pekerjaan
                  //nothing	           	
	           }else{
	           	 //jika ada pekerjaan
	           	 $dtpekerjaanX = $dtpekerjaan->result_array();
	           	 $noB = 0;
	           	 $br  -=1; //dikurangi satu supaya dalam baris yang sama dengan baris pekerjaan
	           	 $totdetkerjaPagu="=";
               	 $totdetkerjaKontrak = "=";

	           	 foreach ($dtpekerjaanX as $k) {
	           	 	$noB++;
	           	 	$br++;
	           	 	 
	           	 	
	           	 	$segment = $k['namasegment'];
	           	 	$alamat  = $k['alamat'];
	           	 	$tahun   = $k['tahun'];
	           	 	$ket     = $k['ket'];
	           	 	$pekerjaan = $k['namapekerjaan'];

	           	 	$objPHPExcel->setActiveSheetIndex(0)
	                            ->setCellValue("C".$br,$noB)
	                            ->setCellValue("D".$br,$pekerjaan)
	                            ->setCellValue("E".$br,$segment)
	                            ->setCellValue("F".$br,$tahun)
	                            ->setCellValue("G".$br,$alamat);

	                //SEKARANG CEK TAHAPAN PEKERJAAN
	               $idpekerjaan = $k['id'];
	               $dtdetpekerjaan = $this->db->query("select a.*,ifnull(a.pagu,0) as duitpagu,ifnull(a.nilaikontrak,0) as duitkontrak,b.tahapan,c.kajian,c.ket as ketkajian,d.pekerjaanfisik from det_pekerjaan_new a 
	               	                                   left join tahapan b on a.idtahapan=b.id
	               	                                   left join kajian c on a.idkajian=c.id 
	               	                                   left join pekerjaanfisik d on a.idfisik=d.id
	               	                                   where a.idpekerjaan=$idpekerjaan and a.HPS=0 order by a.id asc");
	               $jmdetpekerjaan = $dtdetpekerjaan->num_rows();
	               if($jmdetpekerjaan==0){

	               }else{
	               	 $dtdetpekerjaanX = $dtdetpekerjaan->result_array();
	               	 $noC=0;
	               	 $br -=1 ; //dikurangi satu supaya sesuai baris awal
	               	 $subtotdetkerjaPagu="=";
	               	 $subtotdetkerjaKontrak = "=";

	               	 

	               	 foreach ($dtdetpekerjaanX as $e) {
	               	 	$noC++;
	           	 	    $br++;


	               	 	$tahapan = $e['tahapan'];
	               	 	$kajian  = $e['kajian'];
	               	 	$ketkajian = $e['ketkajian'];
	               	 	$fisik     = $e['pekerjaanfisik'];
                        if($tahapan=="KAJIAN"){
                        	$penanganan = $kajian." - ".$ketkajian;
                        }else{
                        	$penanganan = $fisik;
                        }

	               	 	$keterangan   = $e['keterangan'];
	               	 	$penyediajasa = $e['perusahaan'];
	               	 	$direktur     = $e['direktur'];
	               	 	$alamatjasa   = $e["alamatperusahaan"];
	               	 	$telp         = $e["telpperusahaan"];
	               	 	$pagu         = $e['duitpagu'];
	               	 	$nkontrak     = $e['duitkontrak'];
	               	 	$tglkontrak   = $e["tglkontrak"];
	               	 	$tglAkkontrak = $e['tglakhirkontrak'];
	               	 	$nokontrak    = $e["nokontrak"];
	               	 	$nospmk       = $e['nospmk'];
	               	 	if($noC!=$jmdetpekerjaan){
	               	 		$subtotdetkerjaPagu .= "P".$br."+";
	               	 		$subtotdetkerjaKontrak .= "Q".$br."+";
	               	 	}else{
	               	 		$subtotdetkerjaPagu .= "P".$br;
	               	 		$subtotdetkerjaKontrak .= "Q".$br;
	               	 	}

	               	 	$objPHPExcel->setActiveSheetIndex(0)
	                            ->setCellValue("H".$br,$noC)
	                            ->setCellValue("I".$br,$tahapan)
	                            ->setCellValue("J".$br,$penanganan)
	                            ->setCellValue("K".$br,$keterangan)
	                            ->setCellValue("L".$br,$penyediajasa)
	                            ->setCellValue("M".$br,$direktur)
	                            ->setCellValue("N".$br,$alamatjasa)
	                            ->setCellValue("O".$br,$telp)
	                            ->setCellValue("P".$br,$pagu)
	                            ->setCellValue("Q".$br,$nkontrak)
	                            ->setCellValue("R".$br,$tglkontrak)
	                            ->setCellValue("S".$br,$tglAkkontrak)
	                            ->setCellValue("T".$br,$nokontrak)
	                            ->setCellValue("U".$br,$nospmk);

	                    if($noC!=$jmdetpekerjaan){
			               	  $objPHPExcel->getActiveSheet()->getStyle("H".$br.":U".$br)->applyFromArray($bottomborder);
			               }elseif($noC==$jmdetpekerjaan){

	                          $objPHPExcel->getActiveSheet()->getStyle("H".$br.":U".$br)->applyFromArray($bottomborder);  
		                      $brAkhirPekerjaan = $br++;
		                      //set TOTAL
		                      $objPHPExcel->setActiveSheetIndex(0)->mergeCells("I".$br.":O".$br);
		                      $objPHPExcel->getActiveSheet()->getStyle("I".$br.":I".$br)->applyFromArray($RLborder);
		                      $objPHPExcel->getActiveSheet()->getStyle("P".$br.":P".$br)->applyFromArray($RLborder);
		                      $objPHPExcel->getActiveSheet()->getStyle("Q".$br.":Q".$br)->applyFromArray($RLborder);
		                      $objPHPExcel->getActiveSheet()->getStyle("I".$br.":Q".$br)->applyFromArray($fontbold);
		                      $objPHPExcel->setActiveSheetIndex(0)->mergeCells("R".$br.":U".$br);
		                      $objPHPExcel->getActiveSheet()->getStyle("P".$br.":U".$br)->applyFromArray($bottomborder);
			               	  $objPHPExcel->setActiveSheetIndex(0)->setCellValue("I".$br,"S U B  T O T A L");
			               	  if($subtotdetkerjaPagu=="="){
			               	  	$subtotdetkerjaPagu="";
			               	  }
			               	  if($subtotdetkerjaKontrak=="="){
			               	  	$subtotdetkerjaKontrak="";
			               	  }
			               	  $objPHPExcel->setActiveSheetIndex(0)->setCellValue("P".$br,$subtotdetkerjaPagu);
			               	  $objPHPExcel->setActiveSheetIndex(0)->setCellValue("Q".$br,$subtotdetkerjaKontrak);

			               	  if($noB!=$jmpekerjaan){
				               	 	$totdetkerjaPagu .= "P".$br."+";
				               	 	$totdetkerjaKontrak .= "Q".$br."+";
				               	}else{
				               	 	$totdetkerjaPagu .= "P".$br;
				               	 	$totdetkerjaKontrak .= "Q".$br;
				               }

		                      $objPHPExcel->getActiveSheet()->getStyle("H".$brAwalPekerjaan.":H".$brAkhirPekerjaan)->applyFromArray($RLborder);
		                      $objPHPExcel->getActiveSheet()->getStyle("I".$brAwalPekerjaan.":I".$brAkhirPekerjaan)->applyFromArray($RLborder);
		                      $objPHPExcel->getActiveSheet()->getStyle("J".$brAwalPekerjaan.":J".$brAkhirPekerjaan)->applyFromArray($RLborder);
		                      $objPHPExcel->getActiveSheet()->getStyle("K".$brAwalPekerjaan.":K".$brAkhirPekerjaan)->applyFromArray($RLborder);
		                      $objPHPExcel->getActiveSheet()->getStyle("L".$brAwalPekerjaan.":L".$brAkhirPekerjaan)->applyFromArray($RLborder);
		                      $objPHPExcel->getActiveSheet()->getStyle("M".$brAwalPekerjaan.":M".$brAkhirPekerjaan)->applyFromArray($RLborder);
		                      $objPHPExcel->getActiveSheet()->getStyle("N".$brAwalPekerjaan.":N".$brAkhirPekerjaan)->applyFromArray($RLborder);
		                      $objPHPExcel->getActiveSheet()->getStyle("O".$brAwalPekerjaan.":O".$brAkhirPekerjaan)->applyFromArray($RLborder);
		                      $objPHPExcel->getActiveSheet()->getStyle("P".$brAwalPekerjaan.":P".$brAkhirPekerjaan)->applyFromArray($RLborder);
		                      $objPHPExcel->getActiveSheet()->getStyle("Q".$brAwalPekerjaan.":Q".$brAkhirPekerjaan)->applyFromArray($RLborder);
		                      $objPHPExcel->getActiveSheet()->getStyle("R".$brAwalPekerjaan.":R".$brAkhirPekerjaan)->applyFromArray($RLborder);
		                      $objPHPExcel->getActiveSheet()->getStyle("S".$brAwalPekerjaan.":S".$brAkhirPekerjaan)->applyFromArray($RLborder);
		                      $objPHPExcel->getActiveSheet()->getStyle("T".$brAwalPekerjaan.":T".$brAkhirPekerjaan)->applyFromArray($RLborder);
		                      $objPHPExcel->getActiveSheet()->getStyle("U".$brAwalPekerjaan.":U".$brAkhirPekerjaan)->applyFromArray($RLborder);
			               }        
	               	 } //selesai perulangan det pekerjaan
	               }

	                //jika bukan pekerjaan terakhir -> maka tambah 1 baris.(spasi antar pekerjaan)
	               if($noB!=$jmpekerjaan){
	               	  $objPHPExcel->getActiveSheet()->getStyle("C".$br.":U".$br)->applyFromArray($bottomborder);
	               }elseif($noB==$jmpekerjaan){
	               	  //disini tambah 1 baris untuk total
                      $brAkhirPekerjaan = $br;

                      $objPHPExcel->getActiveSheet()->getStyle("C".$br.":U".$br)->applyFromArray($bottomborder);  

		              $brAkhirPekerjaan = $br++;
		                      //set TOTAL
		                      $objPHPExcel->setActiveSheetIndex(0)->mergeCells("D".$br.":O".$br);
		                      $objPHPExcel->getActiveSheet()->getStyle("C".$br.":C".$br)->applyFromArray($RLborder);
		                      $objPHPExcel->getActiveSheet()->getStyle("P".$br.":P".$br)->applyFromArray($RLborder);
		                      $objPHPExcel->getActiveSheet()->getStyle("Q".$br.":Q".$br)->applyFromArray($RLborder);
		                      $objPHPExcel->getActiveSheet()->getStyle("C".$br.":Q".$br)->applyFromArray($fontbold);
			               	  $objPHPExcel->setActiveSheetIndex(0)->setCellValue("D".$br,"T O T A L");
			               	  
			                 if($totdetkerjaPagu=="="){
			               	  	$totdetkerjaPagu="";
			               	  }
			               	  if($totdetkerjaKontrak=="="){
			               	  	$totdetkerjaKontrak="";
			               	  }
			               	  
			               	  $objPHPExcel->setActiveSheetIndex(0)->setCellValue("P".$br,$totdetkerjaPagu);
			               	  $objPHPExcel->setActiveSheetIndex(0)->setCellValue("Q".$br,$totdetkerjaKontrak);
			               	  $objPHPExcel->getActiveSheet()->getStyle("D".$br.":Q".$br)->applyFromArray($fontbold13);

			               	  $grandtotdetkerjaPagu .= "P".$br."+";
    	               	 	  $grandtotdetkerjaKontrak .= "Q".$br."+";




                      $objPHPExcel->getActiveSheet()->getStyle("C".$brAwalPekerjaan.":C".$brAkhirPekerjaan)->applyFromArray($RLborder);
                      $objPHPExcel->getActiveSheet()->getStyle("D".$brAwalPekerjaan.":D".$brAkhirPekerjaan)->applyFromArray($RLborder);
                      $objPHPExcel->getActiveSheet()->getStyle("E".$brAwalPekerjaan.":E".$brAkhirPekerjaan)->applyFromArray($RLborder);
                      $objPHPExcel->getActiveSheet()->getStyle("F".$brAwalPekerjaan.":F".$brAkhirPekerjaan)->applyFromArray($RLborder);
                      $objPHPExcel->getActiveSheet()->getStyle("G".$brAwalPekerjaan.":G".$brAkhirPekerjaan)->applyFromArray($RLborder);
	               }

	           	 } //perulangan pekerjaan

	           } 
	           //space antar lokasi  
	          // $br++;
	           $objPHPExcel->getActiveSheet()->getStyle("A".$br.":U".$br)->applyFromArray($bottomborder);
           } // perulangan lokasi
           //buat garis tegak lurus


           //BUAT GRANDTOTAL
           $grandtotdetkerjaPagu = substr($grandtotdetkerjaPagu, 0, -1);
           $grandtotdetkerjaKontrak = substr($grandtotdetkerjaKontrak, 0, -1);
           $br++;
           $objPHPExcel->setActiveSheetIndex(0)->mergeCells("B".$br.":O".$br);
		   $objPHPExcel->getActiveSheet()->getStyle("D".$br.":D".$br)->applyFromArray($RLborder);
		   $objPHPExcel->getActiveSheet()->getStyle("P".$br.":P".$br)->applyFromArray($RLborder);
		   $objPHPExcel->getActiveSheet()->getStyle("Q".$br.":Q".$br)->applyFromArray($RLborder);
		   $objPHPExcel->getActiveSheet()->getStyle("A".$br.":Q".$br)->applyFromArray($fontbold);
		   $objPHPExcel->setActiveSheetIndex(0)->setCellValue("B".$br,"G R A N D    T O T A L");
		   if($grandtotdetkerjaPagu=="="){
			  	$grandtotdetkerjaPagu="";
			 }
			 if($grandtotdetkerjaKontrak=="="){
			  	$grandtotdetkerjaKontrak="";
			 }
		   $objPHPExcel->setActiveSheetIndex(0)->setCellValue("P".$br,$grandtotdetkerjaPagu);
		   $objPHPExcel->setActiveSheetIndex(0)->setCellValue("Q".$br,$grandtotdetkerjaKontrak);
		   $objPHPExcel->getActiveSheet()->getStyle("A".$br.":Q".$br)->applyFromArray($fontbold14);
		   $objPHPExcel->getActiveSheet()->getStyle("A".$br.":U".$br)->applyFromArray($bottomborder);
		   $objPHPExcel->getActiveSheet()->getStyle("A".$brAwal.":A".$br)->applyFromArray($RLborder);
           $objPHPExcel->getActiveSheet()->getStyle("U".$brAwal.":U".$br)->applyFromArray($Rborder);

			
			
            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
 
            //sesuaikan headernya 
            header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
            header("Cache-Control: no-store, no-cache, must-revalidate");
            header("Cache-Control: post-check=0, pre-check=0", false);
            header("Pragma: no-cache");
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            //ubah nama file saat diunduh
			$tude=date('d-M-Y');
            header("Content-Disposition: attachment;filename=LAPORAN_HISTORI_PEKERJAAN.xlsx");
            //unduh file
            $objWriter->save("php://output");
		    //SaveViaTempFile($objWriter);
         } 
  
   

}




?>