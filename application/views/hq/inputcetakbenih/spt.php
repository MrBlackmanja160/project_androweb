<?php
$CI = & get_instance();
$CI->load->library('cfpdf');
        $idprt=$record['id_pemerintah'];
        $IDReg=$this->session->userdata("IDReg");

        $pdf=new FPDF('P','mm',array(215,330));
        $pdf->AddPage();
        $logo=base_url().'img/kopkecil8.png';
        $pdf->Image($logo,20,10,20);
        $pdf->SetAutoPageBreak(false, 3);
        
        
        //Kondisi Kop
        if($record['id_bidang']=='201'){ //
           $pdf->SetFont('Times','B','L'); 
           $pdf->SetFontSize(16);
           $pdf->Cell(30,7,'',0,0,'C');
           $pdf->Cell(160,7,'PEMERINTAH PROVINSI BANTEN',0,1,'C'); 
           $pdf->SetFontSize(30);
           $kop="SEKRETARIAT DAERAH";
           $pdf->Cell(30,10,'',0,0,'C');
           $pdf->Cell(160, 10,$kop,0,1,'C');
           $pdf->SetFont('Times','B','L');
           $pdf->SetFontSize(11);
           $pdf->Cell(30,4,'',0,0,'C');
           $pdf->SetFont('Times','','L');
           $pdf->Cell(160,4,'Kawasan Pusat Pemerintahan Provinsi Banten (KP3B)',0,1,'C');
           $pdf->Cell(30,4,'',0,0,'C');
           $pdf->Cell(160,4,'Jl Syech Nawawi Al-Bantani, Palima Serang Banten Telp.(0254) 200123, Fax.(0254) 200520',0,1,'C');
           $pdf->SetLineWidth(0.8);
           $pdf->Line(20,37,200,37);
           $pdf->SetLineWidth(0.2);
           $pdf->Line(20,38,200,38);
            
        }else{
          if($idprt=="1" || $IDReg=="R" || $IDReg=="I"){
            //ini nanti buat kop balai.
            $pdf->SetFont('Times','B','L');
            $pdf->SetFontSize(16);
            $pdf->Cell(30,7,'',0,0,'C');
            $pdf->Cell(160,7,'PEMERINTAH PROVINSI BANTEN',0,1,'C'); 
            $pdf->SetFontSize(17);
            $pdf->Cell(30,7,'',0,0,'C');
            $kop='DINAS PEKERJAAN UMUM DAN PENATAAN RUANG';
            $pdf->Cell(160, 7,$kop,0,1,'C');
            $pdf->SetFont('Times','B','L');
            $pdf->SetFontSize(11);
            $pdf->Cell(30,6,'',0,0,'C');
            $pdf->Cell(160,8,'Kawasan Pusat Pemerintahan Provinsi Banten (KP3B)',0,1,'C');
            $pdf->Cell(30,6,'',0,0,'C');
            $pdf->Cell(160,4,'Jln. Syekh Nawawi Al Bantani, Palima Serang-Banten Telp.(0254) 267053, Fax.(0254) 267052 Serang',0,1,'C');
            $pdf->SetLineWidth(0.8);
            $pdf->Line(20,37,205,37);
            $pdf->SetLineWidth(0.2);
            $pdf->Line(20,38,205,38);

          }elseif($IDReg=="G" && $idprt!="1"){
            $pdf->SetFont('Times','B','L');
            $pdf->SetFontSize(13);
            $pdf->Cell(30,5,'',0,0,'C');
            $pdf->Cell(160,5,'PEMERINTAH PROVINSI BANTEN',0,1,'C'); 

            $pdf->SetFontSize(12);
            $pdf->Cell(30,5,'',0,0,'C');
            $pdf->SetFont('Times','','L');
            $kop='DINAS PEKERJAAN UMUM DAN PENATAAN RUANG';
            $pdf->Cell(160, 5,$kop,0,1,'C');
            $pdf->SetFont('Times','B','L');
            $pdf->SetFontSize(14);
            $pdf->Cell(30,6,'',0,0,'C');
            $pdf->Cell(160,6,'BALAI PELAKSANA TEKNIS',0,1,'C');
            $pdf->Cell(30,6,'',0,0,'C');
            $pdf->Cell(160,6,'JALAN DAN JEMBATAN WILAYAH TANGERANG',0,1,'C');
            $pdf->Cell(30,6,'',0,0,'C');
            $pdf->SetFont('Times','','L');
            $pdf->SetFontSize(11);
            $pdf->Cell(160,4,'JL. KH. Hasyim Ashari Blok B No.19-20 Kav. DPR Cipondoh Tangerang. (021) 22261646',0,1,'C');
            $pdf->SetLineWidth(0.8);
            $pdf->Line(20,37,205,37);
            $pdf->SetLineWidth(0.2);
            $pdf->Line(20,38,205,38);

          }elseif($IDReg=="A" && $idprt!="1"){
            $pdf->SetFont('Times','B','L');
            $pdf->SetFontSize(13);
            $pdf->Cell(30,5,'',0,0,'C');
            $pdf->Cell(160,5,'PEMERINTAH PROVINSI BANTEN',0,1,'C'); 

            $pdf->SetFontSize(12);
            $pdf->Cell(30,5,'',0,0,'C');
            $pdf->SetFont('Times','','L');
            $kop='DINAS PEKERJAAN UMUM DAN PENATAAN RUANG';
            $pdf->Cell(160, 5,$kop,0,1,'C');
            $pdf->SetFont('Times','B','L');
            $pdf->SetFontSize(14);
            $pdf->Cell(30,6,'',0,0,'C');
            $pdf->Cell(160,6,'BALAI PENGELOLAAN SUMBER DAYA AIR',0,1,'C');
            $pdf->Cell(30,6,'',0,0,'C');
            $pdf->Cell(160,6,'WILAYAH SUNGAI CIDURIAN - CISADANE',0,1,'C');
            $pdf->Cell(30,6,'',0,0,'C');
            $pdf->SetFont('Times','','L');
            $pdf->SetFontSize(11);
            $pdf->Cell(160,4,'JL. Sangego Raya Pintu Air 10 Telp. (021) 55726677 - Kota Tangerang',0,1,'C');
            $pdf->SetLineWidth(0.8);
            $pdf->Line(20,37,205,37);
            $pdf->SetLineWidth(0.2);
            $pdf->Line(20,38,205,38);

          }

           
            
        }
        //Kondisi Jalan
        $pdf->Ln(0.9);
        $pdf->SetFontSize(12);
        $pdf->SetFont('Times','UB','L');
        $pdf->Cell(180,6,'',0,1,'C');
        $pdf->Cell(10,4,'',0,0,'C');
        $pdf->Cell(180,4,'SURAT PERINTAH TUGAS',0,1,'C');
        $pdf->Cell(10,6,'',0,0,'C');
        $pdf->SetFont('Times','','L');
        $pdf->Cell(65);
        $pdf->Cell(60,6,'No. '.$nospt,0,1,'L');
        $pdf->Cell(180,2,'',0,1,'C');
        $pdf->SetFontSize(12);
        $pdf->Cell(20,5,'',0,0,'C');
        
        
        $tanggal=tglIndonesia($record['tglsurat']);
        
        if($record['suratdari']==''){
         //Cek dari Data sesion kode rek
         //A:Cidurian, B:Ciliman, C:Ciujung, D:Lebak , E:Pandeglang , F:Serang , G: Tangerang, R: Pusat
          
          if($IDReg=='R'){
            $dasar=$record['pket']." Provinsi Banten.";
          }else{
            $dasar=$record['pket'];
          }
          
          $pdf->MultiCell(142,5,$dasar,0,'C');
        }else{
          $pdf->Cell(20,5,'Dasar',0,0,'L');
          $pdf->Cell(3,5,':',0,0,'L');  
          $dasar='Surat Dari '.$record['suratdari'].', Nomor : '.$record['nomorsurat'].', Tanggal '.$tanggal.', Perihal : '.$record['perihal'].', dengan ini '.$record['pket'].' Provinsi Banten.';
          $pdf->MultiCell(142,5,$dasar,0,'L');
        }
        $pdf->Cell(10,4,'',0,0,'C');
        $pdf->SetFontSize(12);
        $pdf->Ln(3);
        $pdf->Cell(10,4,'',0,0,'C');
        $pdf->Cell(180,4,'MEMERINTAHKAN :',0,1,'C');
        $pdf->Ln(2);
        
        $i=1;
        foreach($detail->result() as $d){
            $jabatan=getJabatan($d->id_jabatan,$d->kpl_bidang,$d->kpl_seksi);
           if($i==1){
            $pdf->Cell(20,5,'',0,0,'C');
            $pdf->Cell(20,5,'Kepada',0,0,'L');
            $pdf->Cell(3,5,':',0,1,'L');
            $pdf->Ln(3);
            $pdf->Cell(30);
            if($record['id_bidang']=='201'){
               $pdf->Cell(10,5,'',0,0,'L');
            }else{
              $pdf->Cell(10,5,$i.'.',0,0,'L');   
            }
            $pdf->Cell(35,5,'Nama',0,0,'L');
            $pdf->Cell(5,5,':',0,0,'C');
            $pdf->SetFont('Times','B','L');
            $pdf->Cell(100,5,$d->nama,0,1,'L');
            $pdf->SetFont('Times','','L');
            $pdf->Cell(40);
            $pdf->Cell(35,5,'NIP',0,0,'L');
            $pdf->Cell(5,5,':',0,0,'C');
            $pdf->Cell(100,5,$d->nip,0,1,'L');
            $pdf->Cell(40);
            $pdf->Cell(35,5,'Pangkat/Gol Ruang',0,0,'L');
            $pdf->Cell(5,5,':',0,0,'C');
            $pdf->Cell(100,5,$d->ket_golongan.' ('.$d->golongan.')',0,1,'L');
            $pdf->Cell(40);
            $pdf->Cell(35,5,'Jabatan',0,0,'L');
            $pdf->Cell(5,5,':',0,0,'C');
            $pdf->MultiCell(100,5,ucwords(strtolower($jabatan)),0,'L');
           }else{
            $pdf->Cell(30);
            $pdf->Cell(10,5,$i.'.',0,0,'L');
            $pdf->Cell(35,5,'Nama',0,0,'L');
            $pdf->Cell(5,5,':',0,0,'C');
            $pdf->SetFont('Times','B','L');
            $pdf->Cell(100,5,$d->nama,0,1,'L');
            $pdf->SetFont('Times','','L');
            $pdf->Cell(40);
            $pdf->Cell(35,5,'NIP',0,0,'L');
            $pdf->Cell(5,5,':',0,0,'C');
            $pdf->Cell(100,5,$d->nip,0,1,'L');
            $pdf->Cell(40);
            $pdf->Cell(35,5,'Pangkat/Gol Ruang',0,0,'L');
            $pdf->Cell(5,5,':',0,0,'C');
            $pdf->Cell(100,5,$d->ket_golongan.' ('.$d->golongan.')',0,1,'L');
            $pdf->Cell(40);
            $pdf->Cell(35,5,'Jabatan',0,0,'L');
            $pdf->Cell(5,5,':',0,0,'C');
            $pdf->MultiCell(100,5,ucwords(strtolower($jabatan)),0,'L');
           }
           $i++;
        }
        

        //sementara 
        /*
        $this->db->join("m_ttd f","a.id_pemerintah=f.id","left");
        f.jabatan as pjabatan,
								f.nama as pnama,
								f.nip as pnip,
								f.ket as pket,
								f.ttd as pttd,
								f.baris2,
								f.baris3,
       
        */

        $dtnewttd = $this->db->query("select * from m_ttd where id=1")->row_array();
        $record["pjabatan"] = $dtnewttd["jabatan"];
        $record["pnama"] = $dtnewttd["nama"];
        $record["pnip"] = $dtnewttd["nip"];
        $record["pket"] = $dtnewttd["ket"];
        $record["pttd"] = $dtnewttd["ttd"];
        $record["baris2"] = $dtnewttd["baris2"];
        $record["baris3"] = $dtnewttd["baris3"];
       
        
        $pdf->Ln(3);
        $pdf->Cell(20,5,'',0,0,'C');
        $pdf->Cell(20,5,'Untuk',0,0,'L');
        $pdf->Cell(3,5,':',0,0,'L');
        $pdf->MultiCell(140,5,$record['madsud'],0,'L');
        $pdf->Ln(3);
        $tgl_app=tglIndonesia($record['tglbrgkt']);
        $tgl_kbl=tglIndonesia($record['tglkembali']);
        
        $data=tglSPT($record['tglbrgkt'],$record['tglkembali'],$record['lama_hari']);
        $pdf->Cell(43);
        $pdf->Cell(33,5,'Hari',0,0,'L');
        $pdf->Cell(4,5,':',0,0,'L');
        $pdf->Cell(20,5,$data['KetHari'],0,1,'L');
        $pdf->Cell(43);
        $pdf->Cell(33,5,'Tanggal',0,0,'L');
        $pdf->Cell(4,5,':',0,0,'L');
        $pdf->Cell(20,5,$data['KetTgl'],0,1,'L');
        $pdf->Cell(43);
        $pdf->Cell(33,5,'Tempat',0,0,'L');
        $pdf->Cell(4,5,':',0,0,'L');
        $pdf->MultiCell(60,5,$record['lokasi'],0,'L');
        
        $pdf->Ln(3);
        $pdf->Cell(36,5,'',0,0,'C');
        $pdf->Cell(32,5,'Demikian Surat Perintah Tugas ini dibuat, untuk dilaksanakan dengan penuh',0,1,'L');
        $pdf->Cell(18,5,'',0,0,'C');
        $pdf->Cell(32,5,'rasa tanggung jawab.',0,0,'L');
        

        $pdf->Ln(5);
        $pdf->Cell(100,5,'',0,0,'C');
        $pdf->Cell(28,5,'Ditetapkan di',0,0,'L');
        $pdf->Cell(4,5,':',0,0,'L');
        if($IDReg=="G" && $record['pjabatan']!='KEPALA DINAS'){
            $kota = "Tangerang";
        }else{
            $kota = "Serang";
        }
        $pdf->Cell(15,5,$kota,0,1,'L');
        $pdf->Cell(100,5,'',0,0,'C');
        $pdf->Cell(28,5,'Pada Tanggal',0,0,'L');
        $pdf->Cell(4,5,':',0,0,'L');
        $pdf->Cell(15,5,$tgl_app,0,1,'L');
        $pdf->SetFont('Times','B','L');
        $pdf->SetFontSize(12);
        $pdf->Ln(5);
        $pdf->Cell(100,5,'',0,0,'C');
        $pdf->Cell(70,5,$record['pjabatan'],0,1,'C');
        $pdf->Cell(100,5,'',0,0,'C');
        $pdf->Cell(70,5,$record['baris2'],0,1,'C');
        $pdf->Cell(100,5,'',0,0,'C');
        $pdf->Cell(70,5,$record['baris3'],0,1,'C');
        $tinggi=$pdf->GetY();



        $pdf->Ln(20);
        $pdf->Cell(100,5,'',0,0,'C');
        $pdf->SetFont('Times','UB','L');
        $pdf->Cell(70,5,$record['pnama'],0,1,'C');
        $pdf->SetFont('Times','','L');
        $pdf->Cell(100,5,'',0,0,'C');
         if($record['id_bidang']=='201'){
               //$pdf->Cell(70,0,'',0,1,'C');
               $pdf->Cell(70,5,$record['ketGol'],0,1,'C');   
            }else{
              $pdf->Cell(70,5,$record['ketGol'],0,1,'C');   
            }
            //echo $tinggi;
        $pdf->SetFont('Times','','L');
        $pdf->Cell(100,5,'',0,0,'C');
        $pdf->Cell(70,5,'NIP.'.$record['pnip'],0,1,'C');
        $ttd=base_url().$record['pttd'];
        if($record['pttd']!=''){
         //$pdf->Cell(10,10,$tinggi,0,1,'C');
        if($record['pjabatan']=='KEPALA DINAS'){
            //file,left,tinggi,lebar
         //   $pdf->Image($ttd,123,$tinggi-5,35);
        }elseif($record['pjabatan']=='SEKRETARIS DINAS' && $record["approvekadis"]=="C"){
            
          //  $pdf->Image($ttd,130,$tinggi+200,25);
            $pdf->Image($ttd,130,$tinggi-5,25);
        }elseif($record['id_bidang']=='12'){
            $pdf->Image($ttd,125,$tinggi-200,40);
        }elseif($record['id_bidang']=='8'){
            $pdf->Image($ttd,125,$tinggi-4,45);
        }else{
            $pdf->Image($ttd,130,$tinggi-5,25);
        }
        }
        
        $pdf->Output();
        ?>