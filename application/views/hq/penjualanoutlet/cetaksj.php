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
   
        
    $this->SetFont('Arial','B',50);
    $this->SetTextColor(255,192,203);
    $this->RotatedText(50,65,$text,5);
}

function Footer()
{
    $CI = & get_instance();
    $this->SetY(-50);
    $xnow = $this->getX();
    $ynow = $this->getY();

   

    if($this->isFinished){
        // $this->Line($xnow+7,$ynow,203,$ynow);
        // $this->SetLineWidth(0.2);
    }else{
        $this->Line($xnow+7,$ynow-10,203,$ynow-10);
        $this->SetLineWidth(0.2);
    }

    $this->SetFont('Arial','','8');
    $this->Cell(18,5,'',0,0,'L');
    $this->Cell(190,5,'---- Barang Harap Dihitung, Setelah itu bukan tanggung jawab kami ----',0,1,'C');

    $this->Ln(15);

    $this->SetFont('Arial','BI','8');
    $this->Cell(18,5,'',0,0,'L');
    $this->Cell(50,5,'Penerima/Pembeli',0,0,'C');
    $this->Cell(50,5,'Driver/Pengirim',0,0,'C');
    $this->Cell(50,5,'Petugas Gudang',0,0,'C');
   
   


    $this->Ln(15);
    $this->SetFont('Arial','B','8');

    $this->Cell(18,5,'',0,0,'L');
    $this->Cell(50,5,'(                               )',0,0,'C');
    $this->Cell(50,5,'(                               )',0,0,'C');
    $this->Cell(50,5,'(                               )',0,0,'C');


    // $this->Cell(18,5,'',0,0,'L');
    // $this->Cell(122,5,'',0,0,'L');
    // $this->Cell(30,5,'(                                                   )',0,1,'C');

    // Select Arial italic 8
    $this->SetFont('Arial','I',8);
    $this->Ln(5);
    $this->Cell(180,5,"",0,0,'R');
    // Print centered page number
 //   $this->Cell(0,10,'Page '.$this->PageNo(),0,0,'C');
    $this->Cell(0,5,'Hal '.$this->PageNo().' / {nb}        ',0,0,'R');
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
    // $this->AddFont("Opensans","","opensans.php");
    // $this->AddFont("OpensansB","","opensansb.php");
    // $this->AddFont("OpensansSBI","","opensanssbi.php");

    $this->SetFont('Arial','B','10');
    $this->Cell(210,4,'SURAT JALAN',0,1,'C');
    $this->SetFont('Arial','B','10');
  
    $this->Cell(210,4,strtoupper(getInstansi()),0,1,'C');
    $this->SetFont('Arial','','8');
    $this->Cell(51,4,'',0,0,'L');
    $this->Cell(105,4,getAlamat(),0,1,'C');
    $this->Cell(51,4,'',0,0,'L');
    // $this->Cell(105,4,"HP 0812 2844 2002",0,1,'C');
    $this->Cell(105,4,"Telp. ".getNoTelp(),0,1,'C');
    $this->SetFont('Arial','','8');

    $this->Cell(6,5,'',0,0,'L');
    $this->Cell(20,4,"Pembeli",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    
    $datamaster = $this->datamaster;

    $bayar = $datamaster["ketbayar"];
        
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
    $this->Cell(6,5,'',0,0,'L');
    $xfaktur = $this->GetX();
    $yfaktur = $this->GetY();
    $this->Cell(20,4,"No Faktur",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    $this->Cell(25,4,$datamaster["nobukti"],0,0,'L');

    $this->Cell(50,5,'',0,0,'L');
    $this->Cell(20,4,"Alamat/Ket",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    $idpelanggan = $datamaster["idpelanggan"];
    // echo "ini idpelanggan $idpelanggan";
    // if($idpelanggan == "df259e67-facb-11e9-ad8b-ac1f6ba56123" || $idpelanggan == "9a7eb5eb-5c62-11ea-a225-ac1f6ba56123"){
    //     $alamat = $datamaster["ket"];
    // }else{
    //     $dtp = getInfoPelanggan($idpelanggan);
    //     $alamat = $dtp["alamat"];
    // }

    // $dtp = getInfoPelanggan($idpelanggan);
    // $alamat = $dtp["alamat"];

    $dtp = getInfoPelanggan($idpelanggan);
    $alamat = $dtp["alamat"];

    $ket = $datamaster["ket"];
    $this->MultiCell(75,4,$alamat." ".$ket,0,'L');

    // $this->MultiCell(75,4,$alamat,0,'L');
    
    $this->SetXY($xfaktur,$yfaktur);
    $this->Ln(4);
    $this->Cell(6,5,'',0,0,'L');
    $this->Cell(20,4,"Tgl Faktur",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    $this->Cell(25,4,tglHariIndonesia($datamaster["tglinvoice"]),0,0,'L');

    $this->Cell(50,5,'',0,0,'L');
    $this->Cell(20,4,"Handphone",0,0,'L');
    $this->Cell(5,4,":",0,1,'C');
    $this->Cell(25,4,$datamaster["handphone"],0,1,'L');
    

    $this->Ln(1);
    $this->SetWidths(array(10,25,65,20,20,50,30));
    $this->SetHeight(4);
    $this->SetAligns(array("C","C","L","C","C","C","R"));
       
    $this->Cell(5,5,'',0,0,'L');
    $this->SetFont('Arial','','8');
    $this->Row(array('No','Kode','Nama','Qty',"Satuan",'Keterangan'),FALSE);

    $this->SetDash(1,1);

    $xnow = $this->getX();
    $ynow = $this->getY();

    $this->Line($xnow+7,$ynow,203,$ynow);
    $this->SetLineWidth(0.2);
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

       
        $pdf=new PDF('L','mm',array(215,140));
        $pdf->AliasNbPages();
        $pdf->isFinished = false;
        $pdf->setData($record);

       
        $pdf->SetMargins(3, 6, 3);
        $pdf->SetAutoPageBreak(true,35);
        $pdf->AddPage();

        // $pdf->AddFont("Opensans","","opensans.php");
        // $pdf->AddFont("OpensansB","","opensansb.php");
        // $pdf->AddFont("OpensansSBI","","opensanssbi.php");
        
        $status = $record["status"];
        if($status=="O" || $status==""){
            $pdf->Watermark("P R E V I E W");
        }

        $pdf->SetTextColor(45,53,60);
        //Kondisi Kop
        $pdf->SetFont('Arial','B','10');
        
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
            $pdf->SetWidths(array(10,25,65,20,20,7,18,7,23));
            $pdf->SetHeight(4);
            $pdf->SetAligns(array("C","C","L","C","C","L","R","L","R"));
            //No,Kode,Nama,Qty,Harga, Total
            $pdf->SetFont('Arial','','9');
            $kode   = $d["kode"];
            $nama   = $d["namabarang"];
            $qty    = convMoney($d["qty"]);
            $satuan = $d["satuan"];
            $harga  = convMoney($d["harga"]);
            $total  = convMoney($d["total"]);
            $pdf->Cell(5,5,'',0,0,'L');
            if($no==10 && $totaldetail>10){
                $break = TRUE;
            }else{
                $break = false;
            }
            $pdf->Row(array($no,$kode,$nama,$qty,$satuan),$break);

            $pdf->isFinished = false;
            
        }

        
        $pdf->isFinished = true;

       // $pdf->setXY(3,100);
        $xnow = $pdf->getX();
        $ynow = $pdf->getY();

       
         $xnow = $pdf->getX();
         $ynow = $pdf->getY();
         $pdf->Line($xnow+7,$ynow+2,203,$ynow+2);
         $pdf->SetLineWidth(0.2);
        // $pdf->Line($xnow+7,$ynow+25,203,$ynow+25);

       
    //     $pdf->Ln(3);
       
    // //    $pdf->setY($ynew);


    // $pdf->SetWidths(array(35,134,8,23));
    // $pdf->SetHeight(4);
    // $pdf->SetAligns(array("C","R","R","R"));
    // // $pdf->Row(array("","Total","Rp.",convMoney($record["grandtotal"])),FALSE);
    // // $pdf->Row(array("","Ongkir","Rp.",convMoney($record["ongkoskirim"])),FALSE);
    // // $pdf->Row(array("","Potongan","Rp.",convMoney($record["potonganpenjualan"])),FALSE);
    // // $pdf->SetFont('OpensansB','','8');
    // // $pdf->Row(array("","Grand Total","Rp.",convMoney($record["grandakhir"])),FALSE);


    // $pdf->SetWidths(array(18,134));
    // $pdf->SetHeight(4);
    // $pdf->SetAligns(array("L","L"));

    // // $pdf->Row(array("","(".strtoupper(terbilang($record["grandakhir"])).")"),FALSE);

   

    //     $pdf->Ln(5);
        
      
  
        $pdf->Output();

        
      
       
        ?>