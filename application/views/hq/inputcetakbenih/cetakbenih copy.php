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
        $pdf->SetFont('Times','B','10');
        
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

            if($no==10 && $totaldetail>10){
                $break = TRUE;
            }else{
                $break = false;
            }
            $pdf->Row(array($no,$kode,$nama,$qty,$satuan,"Rp.",$harga,"Rp.",$total),$break);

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
    $pdf->SetWidths(array(35,134,8,23));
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


    $pdf->SetWidths(array(18,134));
    $pdf->SetHeight(4);
    $pdf->SetAligns(array("L","L"));

    $pdf->Row(array("","(".strtoupper(terbilang($record["grandakhir"])).")"),FALSE);

   

        $pdf->Ln(5);
        
      
  
        $pdf->Output();

        
      
       
        ?>