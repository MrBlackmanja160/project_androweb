<?php
$CI = & get_instance();
$CI->load->library('fpdf');
require('mc_table.php');
class PDF extends PDF_MC_Table
{

public $datamaster;
public $datakonfig;
var    $angle=0;



function setData($datamaster){
    $this->datamaster = $datamaster;
}
function setKonfig($datakonfig){
    $this->datakonfig = $datakonfig;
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

// function Footer()
// {
//     $CI = & get_instance();
//     $this->SetY(-35);
//     $xnow = $this->getX();
//     $ynow = $this->getY();

   

//     if($this->isFinished){
//         // $this->Line($xnow+7,$ynow,203,$ynow);
//         // $this->SetLineWidth(0.2);
//     }else{
//         $this->Line($xnow+7,$ynow-10,203,$ynow-10);
//         $this->SetLineWidth(0.2);
//     }

//     $this->SetFont('OpensansSBI','','8');
//     $this->Cell(18,5,'',0,0,'L');
//     $this->Cell(20,5,'',0,0,'L');
//     $this->Cell(100,5,'',0,0,'L');
//     $this->Cell(30,5,getKab().", ".tglSqlToIndo($CI->session->userdata("tglinvoice")),0,0,'C');
//     $this->Ln(15);
//     $this->SetFont('OpensansSBI','','8');
//     $this->Cell(18,5,'',0,0,'L');
//     $this->Cell(122,5,'NB : Barang yang sudah dibeli, tidak dapat dikembalikan/ditukar',0,0,'L');
//     $this->Cell(30,5,'(                                                   )',0,1,'C');

//     // Select Arial italic 8
//     $this->SetFont('Arial','I',8);
//     // Print centered page number
//  //   $this->Cell(0,10,'Page '.$this->PageNo(),0,0,'C');
//     $this->Cell(0,5,'Hal '.$this->PageNo().' / {nb}        ',0,0,'R');
// }

function Header()
{
    $datamaster = $this->datamaster;

    $datakonfig = $this->datakonfig;
    $tinggiperbaris = $datakonfig["tinggiperbaris"];
    $lebarkertas = $datakonfig["lebarkertas"];
    $fontsize = $datakonfig["fontsize"];
    $widthutama = $datakonfig["widthutama"];
    $alignutama = $datakonfig["alignutama"];
    $kolomutama = $datakonfig["kolomutama"];
    $marginleft = $datakonfig["marginleft"];
    $marginright = $datakonfig["marginright"];


    $this->AddFont("Opensans","","opensans.php");
    $this->AddFont("OpensansB","","opensansb.php");
    $this->AddFont("OpensansSBI","","opensanssbi.php");

    $this->SetFont('Courier','B',$fontsize);
    $this->Cell($lebarkertas,$tinggiperbaris,strtoupper(getNamaWeb()),0,1,'L');

    $this->SetFont('Courier','',$fontsize);
    $this->Cell($lebarkertas,$tinggiperbaris,getAlamat(),0,1,'L');
    $this->Cell($lebarkertas,$tinggiperbaris,"Telp. ".getNoTelp(),0,1,'L');

    $this->Cell(20,$tinggiperbaris,"Pembeli",0,0,'L');
    $this->Cell(5,$tinggiperbaris,":",0,0,'C');
    
    

    $bayar = $datamaster["bayar"];
        
    if($bayar=="TUNAI"){
        $jttempo = "--TUNAI--";
     }else{
        $jttempo = tglHariIndonesia($datamaster["jatuhtempo"]);
    }

    $this->Cell(25,4,$datamaster["pelanggan"],0,0,'L');
    $this->Cell(50,5,'',0,0,'L');
    $this->Cell(20,4,"Jatuh Tempo",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    $this->Cell(25,4,$jttempo,0,1,'L');
    $xfaktur = $this->GetX();
    $yfaktur = $this->GetY();
    
    $status = $datamaster["status"];
    $this->Cell(20,4,"No Faktur",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    $this->Cell(25,4,($status=="O") ? "COPY BILL" : $datamaster["nobukti"],0,0,'L');

    $this->Cell(50,5,'',0,0,'L');
    $this->Cell(20,4,"Alamat",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    $idpelanggan = $datamaster["idpelanggan"];
   
    $dtp = getInfoPelanggan($idpelanggan);
    $alamat = $dtp["alamat"];
    $this->MultiCell(75,4,$alamat,0,'L');
    
    $this->SetXY($xfaktur,$yfaktur);
    $this->Ln(4);
    $this->Cell(20,4,"Tgl Faktur",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    $this->Cell(25,4,tglHariIndonesia($datamaster["tglinvoice"]),0,1,'L');
    

    $this->Ln(4);
    $this->SetWidths($widthutama);
    $this->SetHeight(4);
    $this->SetAligns($alignutama);
       
    $this->SetFont('Courier','B','8');
    $this->Row($kolomutama,FALSE);

    $this->SetDash(1,1);

    $xnow = $this->getX();
    $ynow = $this->getY();

    $this->Line($xnow+1,$ynow-5,$lebarkertas-$marginleft-2,$ynow-5);
    $this->Line($xnow+1,$ynow+2,$lebarkertas-$marginleft-2,$ynow+2);
    $this->SetLineWidth(0.2);
    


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

       
        // $pdf=new PDF('L','mm',array(215,140));
        $lebarkertas  = $konfig["lebarkertas"];
        $tinggikertas = $konfig["tinggikertas"];
        $marginleft   = $konfig["marginleft"];
        $marginright  = $konfig["marginright"];
        $margintop    = $konfig["margintop"];
        $fontsize    = $konfig["fontsize"];
        $widthutama    = $konfig["widthutama"];
        $tinggiperbaris    = $konfig["tinggiperbaris"];
        $alignutama    = $konfig["alignutama"];

        $pdf=new PDF('P','mm',array($lebarkertas,$tinggikertas));
        $pdf->AliasNbPages();
        $pdf->isFinished = false;

        $pdf->setData($record);
        $pdf->setKonfig($konfig);

       
        $pdf->SetMargins($marginleft, $margintop, $marginright);
    //     $pdf->SetAutoPageBreak(true,35);
        $pdf->AddPage();

        $pdf->AddFont("Mono55","","monof55.php");
        $pdf->AddFont("Monofonto","","monofonto.php");
        $pdf->AddFont("Monomod","","Monomod.php");
        $pdf->AddFont("Olort","","OLORT___.php");
        $pdf->AddFont("Opensans","","opensans.php");
        $pdf->AddFont("OpensansB","","opensansb.php");
        $pdf->AddFont("OpensansSBI","","opensanssbi.php");
        
        $status = $record["status"];
        if($status=="O" || $status==""){
            $pdf->Watermark("P R E V I E W");
        }

        $pdf->SetTextColor(45,53,60);
        //Kondisi Kop
        
        $xA = $pdf->GetX();
        $yA = $pdf->GetY();
        $pdf->SetLineWidth(0.1);

        $pdf->SetXY($xA+51,$yA);
     
        $xnow = $pdf->GetX();
        $ynow = $pdf->GetY();

        $pdf->SetLineWidth(0.1);

        $pdf->Ln(1);  
        
       
        
        $no = 0;
        $totaldetail = count($detail);
        foreach($detail as $d){
            ++$no;
            $pdf->SetWidths($widthutama);
            $pdf->SetHeight($tinggiperbaris);
            $pdf->SetAligns($alignutama);
            //No,Kode,Nama,Qty,Harga, Total
            $pdf->SetFont('Courier','',$fontsize);
            $jenisitem   = $d["jenisitem"];

            if($jenisitem=="barang"){
                $nama   = $d["namabarang"];
            }elseif($jenisitem=="kitchen"){
                $nama   = $d["namakitchen"];
            }elseif($jenisitem=="room"){
                $nama   = $d["namaroom"];
            }elseif($jenisitem=="lc"){
                $nama   = $d["namajasa"];
            }
            


            $qty    = convMoneyCustom($d["qty"],0);
            $satuan = $d["satuan"];
            $harga  = convMoneyCustom($d["harga"],0);
            $total  = convMoneyCustom($d["total"],0);

            if($no==10 && $totaldetail>10){
                $break = TRUE;
            }else{
                $break = false;
            }
            $pdf->Row(array($nama,$qty,$harga,$total),$break);

            // $pdf->isFinished = false;
            
        }

        $pdf->Ln(3);
        $xnow = $pdf->GetX();
        $ynow = $pdf->GetY();

        $pdf->Line($xnow+1,$ynow,$lebarkertas-$marginleft-2,$ynow);

        /*
         $pdf->SetWidths($widthutama);
            $pdf->SetHeight($tinggiperbaris);
            $pdf->SetAligns($alignutama);

        */
        $pdf->Ln(2);
        $width_label_gt  = $widthutama[0] + $widthutama[1] + $widthutama[2];
        $width_nominalgt = $widthutama[3];

        $pdf->SetWidths(array($width_label_gt,$width_nominalgt));
        $pdf->SetAligns(array("R","R"));
        $pdf->SetHeight($tinggiperbaris);
        $total            = convMoneyCustom($record["total"],0);
        $pajak            = convMoneyCustom($record["pajak"],0);
        $service_charge   = convMoneyCustom($record["service_charge"],0);
        $totaljasaorang   = convMoneyCustom($record["totaljasaorang"],0);
        $ytpajak = $record["ytpajak"];

       

        $pdf->SetFont('Courier','B',$fontsize);
        $pdf->Row(array("TOTAL",$total),FALSE);
        if($ytpajak=="Y"){
            $pdf->Row(array("PPN (10%)",$pajak),FALSE);
        }
        
        $pdf->Row(array("SC (5%)",$service_charge),FALSE);
        $pdf->Row(array("LC",$totaljasaorang),FALSE);

        $tinggitotal = $tinggiperbaris*3;

        $pdf->SetWidths(array($lebarkertas));
        $pdf->SetAligns(array("C"));
        $pdf->SetHeight($tinggitotal);
        $pdf->SetFont('Courier','B',20);

        $pdf->Ln(2);
        $xnow = $pdf->GetX();
        $ynow = $pdf->GetY();
        $pdf->Line($xnow+1,$ynow,$lebarkertas-$marginleft-2,$ynow);

        $grandakhir = convMoneyCustom($record["grandakhir"],0);
        $terbilang = $record["terbilang"];
     
        $pdf->Row(array("Rp. ".$grandakhir),FALSE);

        $pdf->Ln(2);
        $xnow = $pdf->GetX();
        $ynow = $pdf->GetY();

        $pdf->Line($xnow+1,$ynow,$lebarkertas-$marginleft-2,$ynow);

        $lebarleft = $widthutama[2];
        $pdf->SetWidths(array($lebarleft,"5",$width_nominalgt));
        $pdf->SetAligns(array("L","C","R"));
        $pdf->SetHeight($tinggiperbaris);

        $pdf->Ln(2);

        $pdf->SetFont('Courier','',$fontsize);
        $inputbayar = convMoneyCustom($record["inputbayar"],0);
        $kembalian = convMoneyCustom($record["kembalian"],0);
        $pdf->Row(array("Dibayar",":",$inputbayar),FALSE);
        $pdf->Row(array("Kembalian",":",$kembalian),FALSE);

        $pdf->Ln(2);
        $xnow = $pdf->GetX();
        $ynow = $pdf->GetY();

        $pdf->Line($xnow+1,$ynow,$lebarkertas-$marginleft-2,$ynow);

        $pdf->SetWidths(array($lebarkertas));
        $pdf->SetAligns(array("C"));
        $pdf->SetHeight($tinggiperbaris);
        $pdf->Row(array("--Terima Kasih Atas Kunjungan Anda--"),FALSE);

        $pdf->Ln(1);
        $xnow = $pdf->GetX();
        $ynow = $pdf->GetY();

        $pdf->Line($xnow+1,$ynow,$lebarkertas-$marginleft-2,$ynow);

        $width = $widthutama[1] + $widthutama[2] + $widthutama[3];
        $pdf->SetWidths(array($lebarleft,"5",$width));
        $pdf->SetAligns(array("L","C","L"));
        $pdf->SetHeight($tinggiperbaris);

        $pdf->Ln(2);

        $pdf->SetFont('Courier','',$fontsize);
        $inputbayar = convMoneyCustom($record["inputbayar"],0);
        $kembalian = convMoneyCustom($record["kembalian"],0);
        $tudey = date("Y-m-d");
        $waktu = date("H:i:s");
        $tudeyconv = tglHariIndonesia($tudey)." ".$waktu;
        $kasir = $this->session->userdata("username");
        $pdf->Row(array("Tgl Cetak",":",$tudeyconv),FALSE);
        $pdf->Row(array("Kasir",":",$kasir),FALSE);



        $pdf->Output();
       
        ?>