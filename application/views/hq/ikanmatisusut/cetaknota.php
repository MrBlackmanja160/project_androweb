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
    $this->SetY(-35);
    $xnow = $this->getX();
    $ynow = $this->getY();

   

    if($this->isFinished){
        // $this->Line($xnow+7,$ynow,203,$ynow);
        // $this->SetLineWidth(0.2);
    }else{
        $this->Line($xnow+7,$ynow-1,203,$ynow-1);
        $this->SetLineWidth(0.2);
    }

    $this->SetFont('Arial','BI','8');
    $this->Cell(18,5,'',0,0,'L');
    $this->Cell(20,5,'',0,0,'L');
    $this->Cell(100,5,'',0,0,'L');
    $this->Cell(30,5,getKab().", ".tglSqlToIndo($CI->session->userdata("tglinvoice")),0,0,'C');
    $this->Ln(15);
    $this->SetFont('Arial','BI','8');
    $this->Cell(18,5,'',0,0,'L');
    $this->Cell(122,5,'NB : Barang yang sudah dibeli, tidak dapat dikembalikan/ditukar',0,0,'L');
    $this->Cell(30,5,'(                                                   )',0,1,'C');

    // Select Arial italic 8
    $this->SetFont('Arial','I',8);
    // Print centered page number
//    $this->Cell(0,10,'Page '.$this->PageNo(),0,0,'C');
    $this->Cell(0,5,'Hal '.$this->PageNo().' / {nb}        ',0,0,'R');

    // $this->SetY(-10);
    // // Arial italic 8
    // $this->SetFont('Arial','I',8);
    // // Page number
    // $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'R');
}

function Header()
{
    
    
    $this->SetFont('Arial','','10');
    $this->Cell(210,4,'NOTA PENJUALAN',0,1,'C');
    $this->SetFont('Arial','B','10');
    $this->Cell(51,4,'',0,0,'L');
    // $this->Cell(105,4,strtoupper(getNamaWeb()),0,1,'C');
    $this->Cell(105,4,strtoupper(getInstansi()),0,1,'C');
    $this->SetFont('Arial','','8');
    $this->Cell(51,4,'',0,0,'L');
    $this->Cell(105,4,getAlamat(),0,1,'C');
    $this->Cell(51,4,'',0,0,'L');
    $this->Cell(105,4,"Telp. ".getNoTelp(),0,1,'C');

    $this->SetFont('Arial','I','8');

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

    $this->SetFont('Arial','BI','8');
    $this->Cell(25,4,$datamaster["pelanggan"],0,0,'L');
    $this->Cell(50,5,'',0,0,'L');
    $this->SetFont('Arial','I','8');
    $this->Cell(20,4,"Jatuh Tempo",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    $this->SetFont('Arial','BI','8');
    $this->Cell(25,4,$jttempo,0,1,'L');
    $this->Cell(6,5,'',0,0,'L');
    $xfaktur = $this->GetX();
    $yfaktur = $this->GetY();
    $this->SetFont('Arial','I','8');
    $this->Cell(20,4,"No Faktur",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    $this->SetFont('Arial','BI','8');
    $this->Cell(25,4,$datamaster["nobukti"],0,0,'L');

    $this->Cell(50,5,'',0,0,'L');
    $this->SetFont('Arial','I','8');
    $this->Cell(20,4,"Alamat/Ket",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    $idpelanggan = $datamaster["idpelanggan"];
    // if($idpelanggan == "df259e67-facb-11e9-ad8b-ac1f6ba56123" || $idpelanggan == "9a7eb5eb-5c62-11ea-a225-ac1f6ba56123"){
    //     $alamat = $datamaster["ket"];
    // }else{
    //     $dtp = getInfoPelanggan($idpelanggan);
    //     $alamat = $dtp["alamat"];
    // }

    $dtp = getInfoPelanggan($idpelanggan);
    $alamat = $dtp["alamat"];

    $ket = $datamaster["ket"];
    $this->SetFont('Arial','BI','8');
    $this->MultiCell(75,4,$alamat." ".$ket,0,'L');
    
    $this->SetXY($xfaktur,$yfaktur);
    $this->Ln(4);
    $this->Cell(6,5,'',0,0,'L');

    $this->SetFont('Arial','I','8');
    $this->Cell(20,4,"Tgl Faktur",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    $this->SetFont('Arial','BI','8');
    $this->Cell(25,4,tglHariIndonesia($datamaster["tglinvoice"])." ".substr($datamaster["modified"],11),0,0,'L');

    $this->Cell(50,5,'',0,0,'L');
    $this->SetFont('Arial','I','8');
    $this->Cell(20,4,"Handphone",0,0,'L');
    $this->Cell(5,4,":",0,0,'C');
    $this->SetFont('Arial','BI','8');
    $this->Cell(25,4,$datamaster["handphone"],0,1,'L');
    
    
    $this->Ln(1);
    $this->SetWidths(array(10,25,65,20,20,7,18,7,23));
    $this->SetHeight(4);
    $this->SetAligns(array("C","C","L","C","C","L","R","L","R"));
       
    $this->Cell(5,5,'',0,0,'L');
    $this->SetFont('Arial','B','8');
    $this->Row(array('No','Kode','Nama','Qty',"Satuan","",'Harga',"",'Total'),FALSE);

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
        
        $status = $record["status"];
        if($status=="O" || $status==""){
            $pdf->Watermark("P R E V I E W");
        }

        $pdf->SetTextColor(45,53,60);
        //Kondisi Kop
        $pdf->SetFont('Times','B','8');
        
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
        // print_r($detail);
        foreach($detail as $d){
            ++$no;
            $pdf->SetWidths(array(10,25,65,15,15,7,23,7,28));
            $pdf->SetHeight(4);
            $pdf->SetAligns(array("C","L","L","C","C","L","R","L","R"));
            //No,Kode,Nama,Qty,Harga, Total
            $pdf->SetFont('Arial','','8');
            $jenisitem   = $d["jenisitem"];

            if($jenisitem=="barang"){
                $kode   = $d["kode"];
                $nama   = $d["namabarang"];
            }elseif($jenisitem=="kitchen"){
                $kode   = $d["kodekitchen"];
                $nama   = $d["namakitchen"];
            }elseif($jenisitem=="room"){
                $kode   = $d["koderoom"];
                $nama   = $d["namaroom"];
            }elseif($jenisitem=="lc"){
                $kode   = $d["kodejasa"];
                $nama   = $d["namajasa"];
            }

            $qty    = convMoney($d["qty"]);
            $satuan = $d["satuan"];
            $harga  = convMoney($d["harga"]);
            $total  = convMoney($d["total"]);
            $pdf->Cell(5,5,'',0,0,'L');
            $break = FALSE;
            $row = array("$no","$kode","$nama","$qty","$satuan","Rp.","$harga","Rp.","$total");
            $pdf->Row($row,$break);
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

       
        $pdf->Ln(3);
       
    //    $pdf->setY($ynew);


    $pdf->SetFont('Arial','','8');
    $pdf->SetWidths(array(35,129,7,28));
    $pdf->SetHeight(4);
    $pdf->SetAligns(array("C","R","R","R"));

    $ketentuan_input = getKetentuanInput();

    $input_service_charge = $ketentuan_input["service_charge"];
    $adaongkir = $ketentuan_input["adaongkir"];
    $adapotongan = $ketentuan_input["adapotongan"];
    $adaservice_charge = $ketentuan_input["adaservice_charge"];
    $ytongkospotong = $ketentuan_input["ytongkospotong"];

    $input_service_charge = convMoneyCustom($ketentuan_input["service_charge"],0);
    $sc = "Service Charges (".$input_service_charge."%)";


    $pdf->Row(array("","Total","Rp.",convMoney($record["total"])),FALSE);
    if($adapotongan=="Y"){
        $pdf->Row(array("","Potongan","Rp.",convMoney($record["potonganpenjualan"])),FALSE);
        $pdf->Row(array("","DPP","Rp.",convMoney($record["dpp"])),FALSE);
    }

    if($adaservice_charge=="Y"){
       $pdf->Row(array("",$sc,"Rp.",convMoney($record["service_charge"])),FALSE);
    }

    $pdf->Row(array("","Pajak","Rp.",convMoney($record["pajak"])),FALSE);

    if($adaongkir=="Y"){
        $pdf->Row(array("","Ongkir","Rp.",convMoney($record["ongkoskirim"])),FALSE);
    }

    if($ytongkospotong=="Y"){
        $pdf->Row(array("","Ongkos Potong","Rp.",convMoney($record["ongkospotong"])),FALSE);
    }
    
    $pdf->SetFont('Arial','B','8');
    $pdf->Row(array("","Grand Total","Rp.",convMoney($record["grandakhir"])),FALSE);

    $dgnDP = $record["dgnDP"];
    if($dgnDP=="Y"){

        $pdf->SetFont('Arial','B','8');
        $pdf->Row(array("","DP","Rp.",convMoney($record["inputbayar"])),FALSE);

        $pdf->SetFont('Arial','B','8');
        $pdf->Row(array("","Kurang Bayar","Rp.",convMoney($record["blmbayar"])),FALSE);

    }


    $pdf->SetWidths(array(18,134));
    $pdf->SetHeight(4);
    $pdf->SetAligns(array("L","L"));

    $pdf->Row(array("","(".strtoupper(terbilang($record["grandakhir"])).")"),FALSE);

    

   

        $pdf->Ln(5);
        
        // $pdf->SetFont('Arial','BI','8');
        // $pdf->Cell(18,5,'',0,0,'L');
        // $pdf->Cell(20,5,'',0,0,'L');
        // $pdf->Cell(100,5,'',0,0,'L');
        // $pdf->Cell(30,5,getKab().", ".tglSqlToIndo($CI->session->userdata("tglinvoice")),0,0,'C');
        // $pdf->Ln(15);
        // $pdf->SetFont('Arial','BI','8');
        // $pdf->Cell(18,5,'',0,0,'L');
        // $pdf->Cell(122,5,'NB : Barang yang sudah dibeli, tidak dapat dikembalikan/ditukar',0,0,'L');
        // $pdf->Cell(30,5,'(                                                   )',0,1,'C');
      
  
        $pdf->Output();

        
      
       
        ?>