<?php 
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// <!-- generateReport -->
function  ProsesGenerateReportPenjualanSales($idregional,$idarea,$idteamleader,$idsales,$datefrom,$dateto,$opsitampil,$idprovinsi,$idkabupaten,$idkecamatan,$idkelurahan,$idlevel,$iduser,$idjabatan){
	$CI = & get_instance();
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



	$filter['idregional'] = $idregional;
	$filter['idarea'] = $idarea;
	$filter['idteamleader'] = $idteamleader;
	$filter['idsales'] = $idsales;
	$filter['datefrom'] = $datefrom;
	$filter['dateto'] = $dateto;

	$filter['opsitampil'] = $opsitampil;
	$filter['idprovinsi'] = $idprovinsi;
	$filter['idkabupaten'] = $idkabupaten;
	$filter['idkecamatan'] = $idkecamatan;
	$filter['idkelurahan'] = $idkelurahan;
	$filter['idlevel'] = $idlevel;
	$filter['iduser'] = $iduser;
	$filter['idjabatan'] = $idjabatan;

	// $excel_foto = $this->input->post("excelfoto") == "true";

	$periode = formatDateFromDB($filter['datefrom']) . ' - ' . formatDateFromDB($filter['dateto']);
	$CI->load->model('hq/Model_lappenjualansales');

	// Dapatkan data dalam chunk kecil
	$chunkSize = 1000; // Sesuaikan ukuran chunk sesuai kebutuhan
	$offset = 0;
	$rowNumber = 2;
	$no = 1;


	$column_order = [];
	$column_search = [];
	$order = [];

    $tampilkolom = array("#", "Tanggal","Week", "Regional", "Area", "Team Leader", "Sales","Kode Toko" ,"Toko","Group Toko", "Kelurahan", "Kecamatan", "Kabupaten", "Provinsi","Kode Barang","Brand","Sub Brand","Kategori","Produk", "Qty","Harga","Total Penjualan Ada SPG","Total Penjualan Tanpa SPG","Grand Total (Qty)","Value Penjualan Ada SPG","Value Penjualan Tanpa SPG","Grand Total (Rp)");
    $abjad   = indexAbjad();



    // Atur header kolom
    for ($i=0; $i < count($tampilkolom); $i++) { 
        # code...
         $label = $tampilkolom[$i];
         $cell  = $abjad[$i]."1";

         $sheet->setCellValue($cell, $label);
         $sheet->getStyle($cell)->applyFromArray($styleArrayFont);
         $sheet->getStyle($cell)->applyFromArray($styleArray);
    }
  


	while (true) {
		// $data = $CI->Your_model->get_data_chunk($chunkSize, $offset);
        $CI->Model_lappenjualansales->set_variable("t_stokspgdet a", $column_order, $column_search, $order, $filter);
        $data = $CI->Model_lappenjualansales->get_datatables($chunkSize,$offset);
        $jmldata = $CI->Model_lappenjualansales->count_filtered();


		if (empty($data)) {
			break;
		}
	
		foreach ($data as $dt) {
			// $sheet->setCellValue('A'.$rowNumber, $row->column1);
            // $sheet->setCellValue('B'.$rowNumber, $row->column2);
			// Tambah kolom sesuai kebutuhan

			$week = $dt->tglinvoice;
            $week = substr($week, 8, 2);
            $week = ceil($week / 7);
            ($week>4)?$week=4:$week=$week;

            $sheet->setCellValue('A'.$rowNumber,$no++);
            $sheet->setCellValue('B'.$rowNumber,$dt->tglinvoice);
            $sheet->setCellValue('C'.$rowNumber,"W".$week);
            $sheet->setCellValue('D'.$rowNumber,$dt->regional);
            $sheet->setCellValue('E'.$rowNumber,$dt->area);
            $sheet->setCellValue('F'.$rowNumber,$dt->teamleader);
            $sheet->setCellValue('G'.$rowNumber,$dt->nama);
            $sheet->setCellValue('H'.$rowNumber,$dt->kodetoko);
            $sheet->setCellValue('I'.$rowNumber,$dt->toko);
            $sheet->setCellValue('J'.$rowNumber,$dt->grouptoko);
            $sheet->setCellValue('K'.$rowNumber,$dt->kelurahan);
            $sheet->setCellValue('L'.$rowNumber,$dt->kecamatan);
            $sheet->setCellValue('M'.$rowNumber,$dt->kabupaten);
            $sheet->setCellValue('N'.$rowNumber,$dt->provinsi);
            $sheet->setCellValue('O'.$rowNumber,$dt->kode);
            $sheet->setCellValue('P'.$rowNumber,$dt->brand);
            $sheet->setCellValue('Q'.$rowNumber,$dt->subbrand);
            $sheet->setCellValue('R'.$rowNumber,$dt->kategori);
            $sheet->setCellValue('S'.$rowNumber,$dt->produk);
            $sheet->setCellValue('T'.$rowNumber,$dt->qty);
            $sheet->setCellValue('U'.$rowNumber,$dt->harga);
            $jualAdaSpg = getPenjualanHarian($dt->idbarang,$dt->temp_idcheckin);
            $jualTanpaSpg = $dt->stokawal + $dt->barangdatang - $dt->returbarang - $jualAdaSpg - $dt->stokakhir;
            $grandtotal = $jualAdaSpg + $jualTanpaSpg;
            $sheet->setCellValue('V'.$rowNumber,$jualAdaSpg);
            $sheet->setCellValue('W'.$rowNumber,$jualTanpaSpg); //Stok Awal + Datang Barang - Retur - Penjualan Hari Ini - Stok Akhir);
            $sheet->setCellValue('X'.$rowNumber,$grandtotal);

            $valueSpg = $jualAdaSpg * $dt->harga;
            $valueTanpaSpg = $jualTanpaSpg * $dt->harga;
            $grandtotalSpg = $valueSpg + $valueTanpaSpg;
            $sheet->setCellValue('Y'.$rowNumber,$valueSpg);
            $sheet->setCellValue('Z'.$rowNumber,$valueTanpaSpg);
            $sheet->setCellValue('AA'.$rowNumber,$grandtotalSpg);


			//add Row Number 
			$rowNumber++;

            $jmlinsert = $rowNumber-2;
            $persen = ceil(($jmlinsert/$jmldata) * 100);

            $ket = convMoneyCustom($jmldata,0)."-".convMoneyCustom($jmlinsert,0)."-".$persen;

            file_put_contents(FCPATH . "uploads/report_status_$iduser.txt", $ket);

		}
	
		$offset += $chunkSize;
	}

    // Simpan file di server
        $filePath = FCPATH . "/uploads/LapSales_$datefrom-$dateto.xlsx";
        $writer = new Xlsx($spreadsheet);
        $writer->save($filePath);

	//  // Output ke file Excel
	//  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
	//  header('Content-Disposition: attachment;filename="laporan.xlsx"');
	//  header('Cache-Control: max-age=0');
 
	//  $writer = new Xlsx($spreadsheet);
	//  $writer->save('php://output');

     
// Update status ke "selesai"
// file_put_contents(FCPATH . 'uploads/report_status.txt', 'Completed');
file_put_contents(FCPATH . "uploads/report_status_$iduser.txt", 'Completed');


	 exit;

}