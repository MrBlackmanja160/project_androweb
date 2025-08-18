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

        $pdf=new PDF('P','mm',array($tinggi,$lebar));
        $pdf->AliasNbPages();
        $pdf->isFinished = false;
        $pdf->setData($record);
       
        $pdf->SetMargins(5, 10, 10);
        // $pdf->SetAutoPageBreak(true,40);
        $pdf->AddPage();

        

        $pdf->SetTextColor(45,53,60);

        $pdf->AddFont("Opensans","","opensans.php");
        $pdf->AddFont("OpensansB","","opensansb.php");
        $pdf->AddFont("OpensansSBI","","opensanssbi.php");

        $logo = base_url().'img/logo/ikan.png';
        $pdf->Image($logo,13,7,23);

        $pdf->SetFont('OpensansB','','L');
        $pdf->SetFontSize(16);
        $pdf->Cell($lebar,$tinggikop,'LAPORAN PRODUKSI PEMELIHARAAN IKAN',0,1,'C');
       
        $pdf->SetFontSize(16);
        $pdf->Ln(1);
        $pdf->Cell($lebar, $tinggikop,strtoupper(getInstansi()),0,1,'C');
        // $pdf->SetFont('Times','B','L');
        $pdf->SetFont('Opensans','','L');
        $pdf->SetFontSize(9);
        $pdf->Cell($lebar,7,getAlamat().", Telp ".getNoTelp(),0,1,'C');
              
        $pdf->SetLineWidth(0.7);
        $pdf->Line(5,32,210,32);
        // $pdf->SetLineWidth(0.2);
        // $pdf->Line(5,33,293,33);

        $pdf->Ln(5);
        $pdf->SetFont('OpensansSBI','','9');

        $pdf->Cell(10,4,"",0,0,'L');
        $pdf->Cell(20,4,"No Bukti",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');
        $pdf->Cell(100,4,$record["nobukti"],0,0,'L');
        $pdf->Cell(25,4,"Kelompok Kolam",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');
        $pdf->Cell(25,4,$record["kelkolam"],0,1,'L');

        $pdf->Cell(10,4,"",0,0,'L');
        $pdf->Cell(20,4,"Tanggal",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');
        $pdf->Cell(100,4,tglHariIndonesia($record["tglinvoice"]),0,0,'L');
        $pdf->Cell(25,4,"Jenis Ikan",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');
        $pdf->Cell(25,4,$record["jenisikan"],0,1,'L');

        $pdf->Cell(10,4,"",0,0,'L');
        $pdf->Cell(20,4,"Periode",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');
        $pdf->Cell(100,4,tglHariIndonesia($record["tglperiode"]),0,0,'L');
        $pdf->Cell(25,4,"Bagi Hasil",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');
        $pdf->Cell(25,4,$record["bagihasil"],0,1,'L');

        $pdf->Cell(10,4,"",0,0,'L');
        $pdf->Cell(20,4,"Pekerjaan",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');
        $pdf->Cell(100,4,$record["pekerja"],0,0,'L');
        $pdf->Cell(25,4,"Status",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');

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

        // TABEL KEUNTUNGAN PRODUKSI //
        $pdf->Ln(5);
        $pdf->SetFontSize(12);
        $pdf->SetFont('OpensansB','','12');
        $pdf->SetTextColor(64,64,64);

        $pdf->Cell(20,4,"Keuntungan Produksi",0,1,'L');
        $pdf->Ln(2);
        $pdf->SetFontSize(9);
        $pdf->SetLineWidth(0.1);
        $pdf->Cell(2,6,"",0,0,'L');
        $pdf->Cell(20,6,"No",1,0,'C');
        $pdf->Cell(120,6,"Keterangan",1,0,'L');
        $pdf->Cell(60,6,"Total",1,1,'R');

        $pdf->Cell(2,6,"",0,0,'L');
        $pdf->Cell(20,6,"1",1,0,'C');
        $pdf->Cell(120,6,"Total Bibit Pakan",1,0,'L');
        $pdf->Cell(60,6,convMoneyCustom($totalbibitpakan,0),1,1,'R');

        $pdf->Cell(2,6,"",0,0,'L');
        $pdf->Cell(20,6,"2",1,0,'C');
        $pdf->Cell(120,6,"Total Kirim",1,0,'L');
        $pdf->Cell(60,6,convMoneyCustom($totalKirimKonsumenOutlet,0),1,1,'R');

        $pdf->Cell(2,6,"",0,0,'L');
        $pdf->Cell(20,6,"3",1,0,'C');
        $pdf->Cell(120,6,"Keuntungan Produksi",1,0,'L');
        $pdf->Cell(60,6,convMoneyCustom($keuntunganproduksi,0),1,1,'R');
  
        // TABEL REKAP PRODUKSI //
        $pdf->Ln(5);
        $pdf->SetFontSize(12);
        $pdf->Cell(20,4,"Rekap Produksi",0,1,'L');
        $pdf->Ln(2);
        $pdf->SetFontSize(9);
       
        $pdf->SetLineWidth(0.1);
        $pdf->Cell(2,6,"",0,0,'L');
        $pdf->Cell(20,6,"No",1,0,'C');
        $pdf->Cell(90,6,"Keterangan",1,0,'L');
        $pdf->Cell(30,6,"Qty",1,0,'C');
        $pdf->Cell(60,6,"Total",1,1,'R');

        $pdf->SetFont('Opensans','','9');
        $pdf->Cell(2,6,"",0,0,'L');
        $pdf->Cell(20,6,"1",1,0,'C');
        $pdf->Cell(90,6,"Pengambilan Pakan",1,0,'L');
        $pdf->Cell(30,6,"0",1,0,'C');
        $pdf->Cell(60,6,convMoneyCustom($totalpakan,0),1,1,'R');

        $pdf->Cell(2,6,"",0,0,'L');
        $pdf->Cell(20,6,"2",1,0,'C');
        $pdf->Cell(90,6,"Pengambilan Bibit",1,0,'L');
        $pdf->Cell(30,6,"0",1,0,'C');
        $pdf->Cell(60,6,convMoneyCustom($totalbibit,0),1,1,'R');
       
        $pdf->Cell(2,6,"",0,0,'L');
        $pdf->Cell(110,6,"Total Pakan Dan Bibit",1,0,'R');
        $pdf->Cell(30,6,"Qty",1,0,'C');
        $pdf->Cell(60,6,"Total",1,1,'R');

        $pdf->Cell(2,6,"",0,0,'L');
        $pdf->Cell(20,6,"No",1,0,'C');
        $pdf->Cell(90,6,"Keterangan",1,0,'L');
        $pdf->Cell(30,6,"Qty",1,0,'C');
        $pdf->Cell(60,6,"Total",1,1,'R');

        $pdf->Cell(2,6,"",0,0,'L');
        $pdf->Cell(20,6,"No",1,0,'C');
        $pdf->Cell(90,6,"Keterangan",1,0,'L');
        $pdf->Cell(30,6,"Qty",1,0,'C');
        $pdf->Cell(60,6,"Total",1,1,'R');

        $pdf->Cell(2,6,"",0,0,'L');
        $pdf->Cell(20,6,"No",1,0,'C');
        $pdf->Cell(90,6,"Keterangan",1,0,'L');
        $pdf->Cell(30,6,"Qty",1,0,'C');
        $pdf->Cell(60,6,"Total",1,1,'R');

        $pdf->Cell(2,6,"",0,0,'L');
        $pdf->Cell(20,6,"No",1,0,'C');
        $pdf->Cell(90,6,"Keterangan",1,0,'L');
        $pdf->Cell(30,6,"Qty",1,0,'C');
        $pdf->Cell(60,6,"Total",1,1,'R');
    
       


        $pdf->SetFontSize(8);
        $pdf->SetFont('Opensans','','8');

        
        // foreach()
   





                  

        
       
                

       

   
  
        $pdf->Output();

        
      
       
        ?>