<?php
$CI = & get_instance();
$CI->load->library('fpdf');
require('mc_table.php');
class PDF extends PDF_MC_Table
{

public $datamaster;
var    $angle=0;


function Rotate($angle,$x=-1,$y=-1)
{
    if($x==-1)
        $x=$this->x;
    if($y==-1)
        $y=$this->y;
    if($this->angle!=0)
        $this->_out('Q');
    $this->angle=$angle;
    if($angle!=0)
    {
        $angle*=M_PI/180;
        $c=cos($angle);
        $s=sin($angle);
        $cx=$x*$this->k;
        $cy=($this->h-$y)*$this->k;
        $this->_out(sprintf('q %.5F %.5F %.5F %.5F %.2F %.2F cm 1 0 0 1 %.2F %.2F cm',$c,$s,-$s,$c,$cx,$cy,-$cx,-$cy));
    }
}

function Watermark($text)
{
    //Put the watermark
    
    $this->SetFont('Arial','B',50);
    $this->SetTextColor(255,192,203);
    $this->RotatedText(70,165,$text,5);
}

function RotatedText($x, $y, $txt, $angle)
{
    //Text rotated around its origin
    $this->Rotate($angle,$x,$y);
    $this->Text($x,$y,$txt);
    $this->Rotate(0);
}


function setData($datamaster){
    $this->datamaster = $datamaster;
}


function Footer()
{
    // Go to 1.5 cm from bottom
    // $this->SetY(-40);
    // $xnow = $this->getX();
    // $ynow = $this->getY();

    // if($this->isFinished){
    //     // $this->Line($xnow+7,$ynow,203,$ynow);
    //     // $this->SetLineWidth(0.2);
    // }else{
    //     $this->Line($xnow+7,$ynow,203,$ynow);
    //     $this->SetLineWidth(0.2);
    // }

    // $this->SetFont('OpensansSBI','','8');
    // $this->Cell(140,5,'',0,0,'L');
    // $this->Cell(30,5,"Jakarta, ".date("d/m/Y"),0,0,'C');
    // $this->Ln(20);
    // $this->SetFont('OpensansSBI','','8');
    // $this->Cell(140,5,'',0,0,'L');
    // $this->Cell(30,5,'(                                                   )',0,1,'C');

    // Select Arial italic 8
    $this->SetY(-10);
    $this->SetFont('Arial','I',8);
    // Print centered page number
    // $this->Cell(0,10,'Page '.$this->PageNo(),0,0,'C');
    $this->Cell(0,5,'Halaman '.$this->PageNo().' dari {nb}',0,0,'R');
}



function SetDash($black=null, $white=null)
    {
        if($black!==null)
            $s=sprintf('[%.3F %.3F] 0 d',$black*$this->k,$white*$this->k);
        else
            $s='[] 0 d';
        $this->_out($s);
    }


}

        $lebar = 210;
        $tinggi = 280;
        $tinggikop = 6;

        $pdf=new PDF('P','mm',array(280,210));
        $pdf->AliasNbPages();
        $pdf->isFinished = false;
        $pdf->setData($record);
       
        $pdf->SetMargins(3,5,3);
        // $pdf->SetAutoPageBreak(true,40);
        $pdf->AddPage();

        $pdf->SetTextColor(45,53,60);

        $pdf->AddFont("Opensans","","opensans.php");
        $pdf->AddFont("OpensansB","","opensansb.php");
        $pdf->AddFont("OpensansSBI","","opensanssbi.php");

        // $logo = base_url().'img/logo/ikan.png';
        // $pdf->Image($logo,17,3,19);

        $pdf->SetFont('OpensansB','','12');
        $pdf->Cell(210,5,'LAPORAN PRODUKSI PEMELIHARAAN IKAN',0,1,'C');
        $pdf->Cell(210,5,strtoupper(getInstansi()),0,1,'C');
        $pdf->SetFont('Arial','','9');
        $pdf->Cell(210,4,getAlamat(),0,1,'C');
        $pdf->Cell(210,4," Telp ".getNoTelp(),0,1,'C');
              
        $pdf->SetLineWidth(0.7);
        $pdf->Line(10,25,200,25);
        // $pdf->SetLineWidth(0.2);
        // $pdf->Line(5,33,293,33);

        $pdf->Ln(3);
        $pdf->SetFont('Arial','I','8');
        $pdf->Cell(7,4,"",0,0,'L');
        $pdf->Cell(20,4,"No Bukti",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');
        $pdf->SetFont('Arial','BI','8');
        $pdf->Cell(100,4,$record["nobukti"],0,0,'L');
        $pdf->SetFont('Arial','I','8');
        $pdf->Cell(25,4,"Kelompok Kolam",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');
        $pdf->SetFont('Arial','BI','8');
        $pdf->Cell(25,4,$record["kelompokkolam"],0,1,'L');

        $pdf->Cell(7,4,"",0,0,'L');
        $pdf->SetFont('Arial','I','8');
        $pdf->Cell(20,4,"Tanggal",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');
        $pdf->SetFont('Arial','BI','8');
        $pdf->Cell(100,4,tglHariIndonesia($record["tglinvoice"]),0,0,'L');
        $pdf->SetFont('Arial','I','8');
        $pdf->Cell(25,4,"Jenis Ikan",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');
        $pdf->SetFont('Arial','BI','8');
        $pdf->Cell(25,4,$record["kategoriikan"],0,1,'L');

        $pdf->Cell(7,4,"",0,0,'L');
        $pdf->SetFont('Arial','I','8');
        $pdf->Cell(20,4,"Periode",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');
        $pdf->SetFont('Arial','BI','8');
        $pdf->Cell(100,4,tglHariIndonesia($record["tglperiode"]),0,0,'L');
        $pdf->SetFont('Arial','I','8');
        $pdf->Cell(25,4,"Bagi Hasil",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');
        $pdf->SetFont('Arial','BI','8');
        $pdf->Cell(25,4,$record["bagihasil"],0,1,'L');

        $pdf->Cell(7,4,"",0,0,'L');
        $pdf->SetFont('Arial','I','8');
        $pdf->Cell(20,4,"Pekerjaan",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');
        $pdf->SetFont('Arial','BI','8');
        $pdf->Cell(100,4,$record["petani"],0,0,'L');
        $pdf->SetFont('Arial','I','8');
        $pdf->Cell(25,4,"Status",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');
        $pdf->SetFont('Arial','BI','8');
        if($record["status"]=="O"){
            $status ="OPEN";
            $pdf->SetTextColor(255,0,0);
            $pdf->Cell(25,4,$status,0,1,'L');
        }elseif($record["status"]=="I"){
            $status = "PROSES PRODUKSI";
            $pdf->SetTextColor(255,165,0);
            $pdf->Cell(25,4,$status,0,1,'L');
        }elseif($record["status"]=="C"){
            $status = "CLOSE";
            $pdf->SetTextColor(0,0,255);
            $pdf->Cell(25,4,$status,0,1,'L');
        }else{
            $status = "";
        }

        // $pdf->SetDash(2.2);
        // $pdf->SetLineWidth(0.0);
        // $pdf->Line(5,50,205,50);

//=============== KEUNTUNGAN PRODUKSI ===========================================================
        $pdf->Ln(3);
        $pdf->SetFont('OpensansB','','9');
        $pdf->SetTextColor(45,53,60);

        $pdf->Cell(5,5,'',0,0,'L');
        $pdf->Cell(20,5,"Keuntungan Produksi",0,1,'L');

        $pdf->SetDash(1,1);
        $xnow = $pdf->getX();
        $ynow = $pdf->getY();
        $pdf->SetLineWidth(0.2);
        $pdf->SetWidths(array(10,20,90,20,7,30));
        $pdf->SetHeight(9);
        $pdf->SetAligns(array("C","C","L","C","R","R"));
        $pdf->Cell(19,5,'',0,0,'L');
        $pdf->SetFont('OpensansB','','8');
        $pdf->Row(array('No','','Keterangan','','','Total'),FALSE);

        $pdf->Line($xnow+20,$ynow+2,200,$ynow+2);
        $pdf->Line($xnow+20,$ynow+7,200,$ynow+7);
        $pdf->Line($xnow+20,$ynow+23,200,$ynow+23);

        $totalpakan = hitungPakan($temp_id);
        $totalbibit = hitungBibit($temp_id);
        $totalbibitpakan = $totalbibit + $totalpakan;
    
        $kirimkonsumen = hitungKirimKonsumen($temp_id);
        $totalkirimkonsumen = $kirimkonsumen["totalkirim"];
        $totaljualkonsumen  = $kirimkonsumen["totaljual"];
    
        $kirimoutlet = hitungkirimOutlet($temp_id);
        $totalkirimoutlet = $kirimoutlet["totalkirim"];
        $totaljualoutlet  = $kirimoutlet["totaljual"];
        $totalKirimKonsumenOutlet = $totalkirimkonsumen + $totalkirimoutlet;
        $keuntunganproduksi = $totalKirimKonsumenOutlet - $totalbibitpakan;
        $totaljual = $totaljualkonsumen + $totaljualoutlet;

       $dtkeuntungan = array("Total Bibit Pakan","Total Kirim","Keuntungan Produksi");
       $total = array("$totalbibitpakan"," $totalKirimKonsumenOutlet"," $keuntunganproduksi");
       $no = 0;
       for($i = 0; $i < count($dtkeuntungan); $i++){
            ++$no;
            $pdf->SetWidths(array(10,20,90,20,7,30));
            $pdf->SetHeight(4);
            $pdf->SetAligns(array("C","C","L","C","R","R"));
            //No,Kode,Nama,Qty,Harga, Total
            $pdf->SetFont('Opensans','','8');
            $nama   = $dtkeuntungan[$i];
            $totalAll  = convMoney($total[$i]);
            $pdf->Cell(19,5,'',0,0,'L');

            $pdf->Row(array($no,"",$nama,'',"Rp.",$totalAll),FALSE);
            $pdf->isFinished = false;
       }

//================= REKAP PRODUKSI ===============================================================
       $pdf->Ln(7);
       $pdf->SetFont('OpensansB','','9');
       $pdf->Cell(5,5,'',0,0,'L');
       $pdf->Cell(20,5,"Rekap Produksi",0,1,'L');
      
       //======= AMBIL PAKAN DAN BIBIT ====================
        $pdf->SetDash(1,1);
        $xnow = $pdf->getX();
        $ynow = $pdf->getY();
        $pdf->SetLineWidth(0.2);
        $pdf->SetWidths(array(10,20,90,20,7,30));
        $pdf->SetHeight(9);
        $pdf->SetAligns(array("C","C","L","C","R","R"));
        $pdf->Cell(19,5,'',0,0,'L');
        $pdf->SetFont('OpensansB','','8');
        $pdf->Row(array('No','','Keterangan','Qty','','Total'),FALSE);

        $pdf->Line($xnow+20,$ynow+2,200,$ynow+2);
        $pdf->Line($xnow+20,$ynow+7,200,$ynow+7);
      
        $dtkeuntungan = array("Pengambilan Pakan","Pengambilan Bibit");
        $total = array("$totalpakan"," $totalbibit");
        $no = 0;
        for($i = 0; $i < count($dtkeuntungan); $i++){
                ++$no;
                $pdf->SetWidths(array(10,20,90,20,7,30));
                $pdf->SetHeight(4);
                $pdf->SetAligns(array("C","C","L","C","R","R"));
                //No,Kode,Nama,Qty,Harga, Total
                $pdf->SetFont('Opensans','','8');
                $nama   = $dtkeuntungan[$i];
                $totalAll  = convMoney($total[$i]);
                $pdf->Cell(19,5,'',0,0,'L');

                $pdf->Row(array($no,"",$nama,'',"Rp.",$totalAll),FALSE);
                $pdf->isFinished = false;
        }
        $pdf->Ln(1);
        $pdf->SetFont('OpensansB','','8');
        $pdf->Cell(19,5,'',0,0,'L');
        $pdf->Cell(120,5,"Total Pakan Dan Bibit",0,0,'R');
        $pdf->Cell(20,5," ",0,0,'C');
        $pdf->Cell(7,5,"Rp.",0,0,'R');
        $pdf->Cell(30,5,"13.645.000",0,1,'R');
        
        $pdf->Line($xnow+20,$ynow+18,200,$ynow+18);
        $pdf->Line($xnow+20,$ynow+23,200,$ynow+23);

        //================ KIRIM KONSUMEN DAN OUTLET =========================
        $pdf->Ln(1.5);
        $dtkeuntungan = array("Kirim ke Konsumen","Kirim ke Outlet");
        $total = array("$totalpakan"," $totalbibit");
        $no = 2;
        for($i = 0; $i < count($dtkeuntungan); $i++){
                ++$no;
                $pdf->SetWidths(array(10,20,90,20,7,30));
                $pdf->SetHeight(4);
                $pdf->SetAligns(array("C","C","L","C","R","R"));
                //No,Kode,Nama,Qty,Harga, Total
                $pdf->SetFont('Opensans','','8');
                $nama   = $dtkeuntungan[$i];
                $totalAll  = convMoney($total[$i]);
                $pdf->Cell(19,5,'',0,0,'L');

                $pdf->Row(array($no,"",$nama,'',"Rp.",$totalAll),FALSE);
                $pdf->isFinished = false;
        }

        $pdf->Ln(1);
        $pdf->SetFont('OpensansB','','8');
        $pdf->Cell(19,5,'',0,0,'L');
        $pdf->Cell(120,5,"Total Kirim",0,0,'R');
        $pdf->Cell(20,5," ",0,0,'C');
        $pdf->Cell(7,5,"Rp.",0,0,'R');
        $pdf->Cell(30,5,"13.645.000",0,1,'R');
        
        $pdf->Line($xnow+20,$ynow+33,200,$ynow+33);
        $pdf->Line($xnow+20,$ynow+38,200,$ynow+38);
       
        //============= JUAL KE KONSUMEN DAN OUTLET
        $pdf->Ln(1.5);
        $dtkeuntungan = array("Total Jual ke Konsumen","Total Kirim ke Outlet");
        $total = array("$totalpakan"," $totalbibit");
        $no = 4;
        for($i = 0; $i < count($dtkeuntungan); $i++){
                ++$no;
                $pdf->SetWidths(array(10,20,90,20,7,30));
                $pdf->SetHeight(4);
                $pdf->SetAligns(array("C","C","L","C","R","R"));
                //No,Kode,Nama,Qty,Harga, Total
                $pdf->SetFont('Opensans','','8');
                $nama   = $dtkeuntungan[$i];
                $totalAll  = convMoney($total[$i]);
                $pdf->Cell(19,5,'',0,0,'L');

                $pdf->Row(array($no,"",$nama,'',"Rp.",$totalAll),FALSE);
                $pdf->isFinished = false;
        }

        $pdf->Ln(1);
        $pdf->SetFont('OpensansB','','8');
        $pdf->Cell(19,5,'',0,0,'L');
        $pdf->Cell(120,5,"Total Jual",0,0,'R');
        $pdf->Cell(20,5," ",0,0,'C');
        $pdf->Cell(7,5,"Rp.",0,0,'R');
        $pdf->Cell(30,5,"13.645.000",0,1,'R');
        
        $pdf->Line($xnow+20,$ynow+49,200,$ynow+49);
        $pdf->Line($xnow+20,$ynow+54,200,$ynow+54);

//============== PENGAMBILAN PAKAN =======================================================================
        $pdf->Ln(7);
        $pdf->SetFont('OpensansB','','9');
        $pdf->Cell(5,5,'',0,0,'L');
        $pdf->Cell(20,5,"Pengambilan Pakan",0,1,'L');
       
         $pdf->SetDash(1,1);
         $xnow = $pdf->getX();
         $ynow = $pdf->getY();
         $pdf->SetLineWidth(0.2);
         $pdf->SetWidths(array(10,20,25,25,25,20,15,15,37));
         $pdf->SetHeight(9);
         $pdf->SetAligns(array("C","C","C","C","C","C","C","C","R"));
         $pdf->Cell(3,5,'',0,0,'L');
         $pdf->SetFont('OpensansB','','8');
         $pdf->Row(array('No','Tanggal','No. Bukti','Jenis Pakan','Satuan','Harga','Qty','KG','Total'),FALSE);

         $pdf->Line($xnow+4,$ynow+1,200,$ynow+1);
         $pdf->Line($xnow+4,$ynow+7,200,$ynow+7);

         $pdf->Ln(1.5);
         $contohtgl = array("20 Jul 2021","10 Jul 2021","10 Jul 2021");
         $no = 0;
         for($i = 0; $i < count($contohtgl); $i++){
                 ++$no;
                 $pdf->SetWidths(array(10,20,25,25,25,20,15,15,37));
                 $pdf->SetHeight(4);
                 $pdf->SetAligns(array("C","C","C","C","C","C","C","C","R"));
                 //No','Tanggal','No. Bukti','Jenis Pakan','Satuan','Harga','Qty','KG','Total
                 $pdf->SetFont('Opensans','','8');
                 $tanggal = $contohtgl[$i];
                 $nobukti = "AP21710HQ0004";
                 $jenispakan = "SNA 1 30KG";
                 $satuan = "KARUNG 30 KG";
                 $harga = "130.000";
                 $qty = "50";
                 $kg = "150";
                 $total = "19.500.000";
                 $pdf->Cell(3,5,'',0,0,'L');
                 if($no==20){
                    $break = TRUE;
                }else{
                    $break = FALSE;
                }

 
                 $pdf->Row(array($no,$tanggal,$nobukti,$jenispakan,$satuan,$harga,$qty,$kg,$total),$break);
                 $pdf->isFinished = false;
         }













  
        $pdf->Output();

        
      
       
        ?>