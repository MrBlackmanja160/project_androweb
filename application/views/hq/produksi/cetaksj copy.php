<?php
$CI = & get_instance();
$CI->load->library('fpdf');
require('mc_table.php');
class PDF extends PDF_MC_Table
{

public $datamaster;
var    $angle=0;



function setData($datamaster){
    $this->datamaster = $datamaster;
}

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
    $this->AddFont("Opensans","","opensans.php");
    $this->AddFont("OpensansB","","opensansb.php");
    $this->AddFont("OpensansSBI","","opensanssbi.php");
        
    $this->SetFont('Arial','B',50);
    $this->SetTextColor(255,192,203);
    $this->RotatedText(50,65,$text,5);
}

function Footer()
{
    // Go to 1.5 cm from bottom
    $this->SetY(-40);
    $xnow = $this->getX();
    $ynow = $this->getY();

    if($this->isFinished){
        // $this->Line($xnow+7,$ynow,203,$ynow);
        // $this->SetLineWidth(0.2);
    }else{
        $this->Line($xnow+7,$ynow,203,$ynow);
        $this->SetLineWidth(0.2);
    }

    $this->SetFont('OpensansSBI','','8');
    $this->Cell(140,5,'',0,0,'L');
    $this->Cell(30,5,"Jakarta, ".date("d/m/Y"),0,0,'C');
    $this->Ln(20);
    $this->SetFont('OpensansSBI','','8');
    $this->Cell(140,5,'',0,0,'L');
    $this->Cell(30,5,'(                                                   )',0,1,'C');

    // Select Arial italic 8
    $this->SetFont('Arial','I',8);
    // Print centered page number
 //   $this->Cell(0,10,'Page '.$this->PageNo(),0,0,'C');
    $this->Cell(0,5,'Halaman '.$this->PageNo().' dari {nb}',0,0,'R');
}

function Header()
{
    // // Select Arial bold 15
    // $this->SetFont('Arial','B',15);
    // // Move to the right
    // $this->Cell(80);
    // // Framed title
    // $this->Cell(30,10,'Title',1,0,'C');
    // // Line break
    // $this->Ln(20);
    $this->AddFont("Opensans","","opensans.php");
    $this->AddFont("OpensansB","","opensansb.php");
    $this->AddFont("OpensansSBI","","opensanssbi.php");
    $this->Ln(5);
    $this->SetFont('OpensansB','','12');
    $this->Cell(210,5,'LAPORAN PRODUKSI PEMELIHARAAN IKAN',0,1,'C');
    $this->SetFont('OpensansB','','12');
    $this->Cell(51,5,'',0,0,'L');
    $this->Cell(105,5,strtoupper(getInstansi()),0,1,'C');
    $this->SetFont('Arial','','8');
    $this->Cell(51,4,'',0,0,'L');
    $this->Cell(105,4,getAlamat(),0,1,'C');
    $this->Cell(51,4,'',0,0,'L');
    $this->Cell(105,4,"Telp. ".getNoTelp(),0,1,'C');
    $this->Ln(3);
    $this->SetFont('OpensansSBI','','8');

    $this->Cell(5,5,'',0,0,'L');
    $this->Cell(20,4,"No. Bukti",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    
    $datamaster = $this->datamaster;


    $this->Cell(25,4,$datamaster["nobukti"],0,0,'L');
    $this->Cell(50,5,'',0,0,'L');
    $this->SetFont('Arial','I','8');
    $this->Cell(20,4,"Kel.Kolam",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    $this->SetFont('Arial','BI','8');
    $this->Cell(25,4,$datamaster["kelompokkolam"],0,1,'L');

    $this->Cell(5,5,'',0,0,'L');
    $this->Cell(20,4,"Tgl Faktur",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    $this->Cell(25,4,tglHariIndonesia($datamaster["tglinvoice"])." ".substr($datamaster["modified"],11),0,0,'L');
    $this->Cell(50,5,'',0,0,'L');
    $this->SetFont('Arial','I','8');
    $this->Cell(20,4,"Jenis Ikan",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    $this->SetFont('Arial','BI','8');
    $this->Cell(25,4,$datamaster["kategoriikan"],0,1,'L');

    $this->Cell(5,5,'',0,0,'L');
    $this->Cell(20,4,"Periode",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    $this->Cell(25,4,tglHariIndonesia($datamaster["tglperiode"]),0,0,'L');
    $this->Cell(50,5,'',0,0,'L');
    $this->SetFont('Arial','I','8');
    $this->Cell(20,4,"Bagi Hasil",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    $this->SetFont('Arial','BI','8');
    $this->Cell(25,4,$datamaster["bagihasil"],0,1,'L');

    $this->Cell(5,5,'',0,0,'L');
    $this->Cell(20,4,"Petani",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    $this->Cell(25,4,$datamaster["petani"],0,0,'L');
    $this->Cell(50,5,'',0,0,'L');
    $this->SetFont('Arial','I','8');
    $this->Cell(20,4,"Status",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    $this->SetFont('Arial','BI','8');
    $this->Cell(25,4,getStatusProduksi($datamaster["status"]),0,1,'L');
   
    $this->Ln(2);
    $this->SetDash(0);

    $xnow = $this->getX();
    $ynow = $this->getY();

    $this->SetLineWidth(0.5);
    $this->Line($xnow+3,$ynow,203,$ynow);

    $this->Ln(2);
    $this->Cell(5,5,'',0,0,'L');
    $this->SetFont('OpensansB','','8');
    $this->Cell(20,4,"Keuntungan Produksi",0,1,'L');
    $this->Ln(2);

    $this->SetWidths(array(10,55,65));
    $this->SetHeight(4);
    $this->SetAligns(array("C","C","R"));
       
    $this->Cell(5,5,'',0,0,'L');
    $this->SetFont('OpensansB','','8');
    $this->Row(array('No','Keterangan','Total'),FALSE);

    $this->SetDash(1,1);

    $xnow = $this->getX();
    $ynow = $this->getY();
    $this->SetLineWidth(0.2);
    $this->Line($xnow+7,$ynow,203,$ynow);
    
    $this->Line($xnow+7,$ynow-5,203,$ynow-5);


    $this->Ln(1.5);  

}

function SetDash($black=null, $white=null)
    {
        if($black!==null)
            $s=sprintf('[%.3F %.3F] 0 d',$black*$this->k,$white*$this->k);
        else
            $s='[] 0 d';
        $this->_out($s);
    }

function RotatedText($x, $y, $txt, $angle)
{
    //Text rotated around its origin
    $this->Rotate($angle,$x,$y);
    $this->Text($x,$y,$txt);
    $this->Rotate(0);
}
}

        $pdf=new PDF('P','mm',array(280,210));
        $pdf->AliasNbPages();
        $pdf->isFinished = false;
        $pdf->setData($record);
       
        $pdf->SetMargins(3, 3, 3);
        $pdf->SetAutoPageBreak(true,40);
        $pdf->AddPage();

        $pdf->AddFont("Opensans","","opensans.php");
        $pdf->AddFont("OpensansB","","opensansb.php");
        $pdf->AddFont("OpensansSBI","","opensanssbi.php");
        
        $status = $record["status"];
        if($status=="O" || $status==""){
            $pdf->Watermark("P R E V I E W");
        }

        $pdf->SetTextColor(45,53,60);
        //Kondisi Kop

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
            $pdf->SetWidths(array(10,55,65));
            $pdf->SetHeight(4);
            $pdf->SetAligns(array("C","L","R"));
            //No,Kode,Nama,Qty,Harga, Total
            $pdf->SetFont('Opensans','','8');
           
            $nama   = $dtkeuntungan[$i];
            $totalAll  = convMoney($total[$i]);
            $pdf->Cell(5,5,'',0,0,'L');
            if($no==3){
                $break = TRUE;
            }else{
                $break = FALSE;
            }

            $pdf->Row(array($no,$nama,$totalAll),$break);
            $pdf->isFinished = false;

       }
       $xnow = $pdf->getX();
           $ynow = $pdf->getY();
   
          
            $xnow = $pdf->getX();
            $ynow = $pdf->getY();
            $pdf->Line($xnow+7,$ynow+20,203,$ynow+20);
        
    //     $xA = $pdf->GetX();
    //     $yA = $pdf->GetY();
    //     $pdf->SetLineWidth(0.1);

    //     $pdf->SetXY($xA+51,$yA);
     
    //     $xnow = $pdf->GetX();
    //     $ynow = $pdf->GetY();

    //     $pdf->SetLineWidth(0.1);

    //     $pdf->Ln(1);  
        

        
    //     $no = 0;
    //     foreach($detail as $d){
    //         ++$no;
    //         $pdf->SetWidths(array(10,25,65));
    //         $pdf->SetHeight(4);
    //         $pdf->SetAligns(array("C","C","L"));
    //         //No,Kode,Nama,Qty,Harga, Total
    //         $pdf->SetFont('Opensans','','8');
    //         $kode   = $d["kode"];
    //         $nama   = $d["namabarang"];
    //         $qty    = convMoney($d["qty"]);
    //         $satuan = $d["satuan"];
    //         $harga  = convMoney($d["harga"]);
    //         $total  = convMoney($d["total"]);
    //         $pdf->Cell(5,5,'',0,0,'L');
    //         if($no==3){
    //             $break = TRUE;
    //         }else{
    //             $break = FALSE;
    //         }

    //         $pdf->Row(array($no,$kode,$nama),$break);
    //         $pdf->isFinished = false;
            
    //     }

    //     $pdf->isFinished = true;

    //    // $pdf->setXY(3,100);
    //     $xnow = $pdf->getX();
    //     $ynow = $pdf->getY();

       
    //      $xnow = $pdf->getX();
    //      $ynow = $pdf->getY();
    //      $pdf->Line($xnow+7,$ynow+20,203,$ynow+20);
    //      $pdf->SetLineWidth(0.2);
    //     // $pdf->Line($xnow+7,$ynow+25,203,$ynow+25);

    //     $pdf->SetFont('OpensansB','','8');
    //     $pdf->Ln(20);
       
    //    $pdf->setY($ynew);

//     $pdf->SetWidths(array(35,134,8,23));
//     $pdf->SetHeight(4);
//     $pdf->SetAligns(array("C","R","R","R"));
//     $pdf->Row(array("","Total","Rp.",convMoney($record["total"])),FALSE);
//     $pdf->Row(array("","Potongan","Rp.",convMoney($record["potonganpembelian"])),FALSE);
//     $pdf->Row(array("","DPP","Rp.",convMoney($record["grandtotal"])),FALSE);
//     $pdf->Row(array("","Pajak","Rp.",convMoney($record["pajak"])),FALSE);
//     $pdf->Row(array("","Grand Total","Rp.",convMoney($record["grandakhir"])),FALSE);
//     $pdf->SetFont('OpensansSBI','','8');
//    // opensanssbi

//     //terbilang($record["grandakhir"])
//     $terbilang = terbilang($record["grandakhir"]);
//     $terbilang = strtolower($terbilang);
//     $terbilang  = ucwords($terbilang);


//    // $pdf->SetFont('Arial','I',8);
  

//     $pdf->SetWidths(array(35,135,30));
//     $pdf->SetHeight(6);
//     $pdf->SetAligns(array("C","L","R"));
//     $pdf->Row(array("TOTAL",$terbilang),FALSE);
    
      

    
      
  
        $pdf->Output();

        
      
       
        ?>