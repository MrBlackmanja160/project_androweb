<?php
$CI = & get_instance();
$CI->load->library('fpdf');
require('mc_table.php');
header('Content-type: application/pdf');

class PDF extends PDF_MC_Table
{

public $datamaster;
var    $footermargin=35;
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

function normalHeader()
{
    
    $CI = & get_instance();
    $halaman = $this->PageNo();

    $this->SetTextColor(32,32,32);
    // if($halaman==1){
        $this->SetFont('Arial','','10');
        $this->Cell(210,4,'NOTA KIRIM KE KONSUMEN',0,1,'C');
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
        $this->Cell(20,4,"Konsumen",0,0,'L');
        $this->Cell(5,4,":",0,0,'C');
        
        $datamaster = $this->datamaster;
        $idkonsumen  = $datamaster["idpelangganjual"];
        $temp_id    = $datamaster["temp_id"];
        $bayar = $datamaster["ketbayar"];
        // $idpelanggan = $datamaster["idpelangganjual"];
        $dtp = getInfoPelanggan($idkonsumen);
        $alamat = $dtp["alamat"];
        $telp   = $dtp["telp"];
        $CI = & get_instance();
        $k       = $CI->db->query("select *,ifnull(top,0) as tope from m_pelanggan where id='$idkonsumen'")->row_array();
        $suplier = $k["kode"]." - ".$k["namalengkap"];
        $top     = $k["tope"];
        
        $q = $CI->db->query("SELECT a.*, b.bayar,DATE_ADD(a.tglinvoice,INTERVAL $top DAY) as jatuhtempo,
                            if(DATE_ADD(a.tglinvoice,INTERVAL $top DAY) < curdate(),'lewat','aman') as statustempo FROM t_jualkonsumen a LEFT JOIN 
                                m_bayar b ON a.idbayar=b.id WHERE 
                                a.temp_id=$temp_id")->row_array();
            
        // if($bayar=="TUNAI"){
        //     $jttempo = "--TUNAI--";
        //  }else{
        //     $jttempo = tglHariIndonesia($datamaster["jatuhtempo"]);
        // }
    
        $this->SetFont('Arial','BI','8');
        $this->Cell(25,4,$suplier,0,0,'L');
        $this->Cell(50,5,'',0,0,'L');
        $this->SetFont('Arial','I','8');
        $this->Cell(20,4,"Jatuh Tempo",0,0,'L');
        $this->Cell(5,4,":",0,0,'C');
        $this->SetFont('Arial','BI','8');
        $this->Cell(25,4,tglHariIndonesia($q["jatuhtempo"]),0,1,'L');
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
       
       
       
    
        $ket = $datamaster["ket"];
        $this->SetFont('Arial','BI','8');
        $this->MultiCell(75,4,$alamat." / ".$ket,0,'L');
        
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
        $this->Cell(25,4,$telp,0,1,'L');

    // }
    $this->Ln(2);


    $xnow = $this->getX();
    $ynow = $this->getY();

    $this->SetDash(1,1);
    
    $this->Line($xnow+7,$ynow+0.5,203,$ynow+0.5);

    // if($this->isFinished==false){
        $this->Ln(1);
        $this->SetWidths(array(10,25,60,20,20,7,23,7,23));
        $this->SetHeight(4);
        $this->SetAligns(array("C","L","L","C","C","L","R","L","R"));
        
        $this->Cell(5,5,'',0,0,'L');
        $this->SetFont('Arial','B','8');
        $this->Row(array('No','Kode','Nama','Qty',"Satuan","",'Harga',"",'Total'),FALSE);


        $xnow1 = $this->getX();
        $ynow1 = $this->getY();
        
        $this->SetLineWidth(0.2);
        $this->Line($xnow1+7,$ynow1+0.5,203,$ynow1+0.5);
        $this->Ln(1.5); 
    // }
    
     
    
     

}

function normalFooter($current,$all)
{
    $CI = & get_instance();
    $yAwal = $this->getY();

    $datamaster = $this->datamaster;
    $nobukti = $datamaster["nobukti"];

    $this->SetTextColor(32,32,32);
  
    // $batasfooter = $this->footermargin * -1;

    // $this->SetY($batasfooter);
    $this->SetFont('Arial','BI','8');
    $this->Cell(18,5,'',0,0,'L');
    $this->Cell(50,5,"Konsumen",0,0,'C');
    $this->Cell(70,5,"",0,0,'C');
    $this->Cell(30,5,getKab().", ".tglSqlToIndo($CI->session->userdata("tglinvoice")),0,0,'C');
    $this->Ln(18);
    
    $this->Cell(28,5,'',0,0,'L');
    $this->Cell(30,5,'(                                                   )',0,0,'C');
    $this->Cell(80,5,'',0,0,'L');
    $this->Cell(30,5,'(                                                   )',0,1,'C');
    $this->Ln(2);
    
    $this->SetFont('Arial','BI','8');
    $ket = "NB : Barang yang sudah dibeli, tidak dapat dikembalikan / ditukar";
    $this->Cell(10,5,"",0,0,'L');
    $this->Cell(0,5,strtoupper($ket) ,0,0,'L');
    $this->SetFont('Arial','I',8);
    $this->Cell(0,5,"Hal ".$current." / $all        ",0,0,'R');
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
        $CI = & get_instance();
       
        // $pdf=new PDF('L','mm',"A5");
        $pdf=new PDF('P','mm',array(280,210));
        $pdf->AliasNbPages();
        $pdf->isFinished = false;
        $pdf->setData($record);

        

       
        $pdf->SetMargins(3, 2, 3,4);

        $pdf->SetAutoPageBreak(true,0); // --> Batas Pindah dari Footer

        $pdf->AddPage();
        
        $status = $record["status"];
        if($status=="O" || $status==""){
            $pdf->Watermark("P R E V I E W");
        }

    

        // $pdf->Line(0,140,210,140);
        // $pdf->Line(0,350,210,350);
       
    
        $pdf->SetTextColor(32,32,32);
       $no = 0;
       $totaldetail = count($detail);
       $itemperpage = 8;

       $jmlhalaman = ceil($totaldetail/$itemperpage);

       for($h = 1; $h <= $jmlhalaman ; $h++){
           $pdf->normalHeader();
           $indexhal = $h - 1; //untuk mengenolkan awal
           $indexDetailAwal = ($indexhal * $itemperpage);
           $indexDetailAkhir = ($itemperpage * $indexhal) + $itemperpage -1 ;

        //    $pdf->Cell(20,4,"indexhal $indexhal, awal $indexDetailAwal , akhir $indexDetailAkhir",0,1,'L');

            for($i=$indexDetailAwal;$i <= $indexDetailAkhir ;$i++){
                $pdf->SetFont('Arial','','8');
               
                $pdf->SetWidths(array(10,25,60,20,20,7,23,7,23));
                $pdf->SetHeight(4);
                $pdf->SetAligns(array("C","L","L","C","C","L","R","L","R"));

                $pdf->Cell(5,5,'',0,0,'L'); //sebagai penambah kiri

                // $jenisitem   = ISSET($detail[$i]["jenisitem"]) ? $detail[$i]["jenisitem"] : "";

                // if($jenisitem=="barang"){
                //     $kode   = ISSET($detail[$i]["kode"]) ? $detail[$i]["kode"] : "";
                //     $nama   = ISSET($detail[$i]["namabarang"]) ? $detail[$i]["namabarang"] : "";
                // }elseif($jenisitem=="kitchen"){
                //     $kode   = ISSET($detail[$i]["kodekitchen"]) ? $detail[$i]["kodekitchen"] : "";
                //     $nama   = ISSET($detail[$i]["namakitchen"]) ? $detail[$i]["namakitchen"] : "";
                // }elseif($jenisitem=="room"){
                //     $kode   = ISSET($detail[$i]["koderoom"]) ? $detail[$i]["koderoom"] : "";
                //     $nama   = ISSET($detail[$i]["namaroom"]) ? $detail[$i]["namaroom"] : "";
                // }elseif($jenisitem=="lc"){
                //     $kode   = ISSET($detail[$i]["kodejasa"]) ? $detail[$i]["kodejasa"] : "";
                //     $nama   = ISSET($detail[$i]["namajasa"]) ? $detail[$i]["namajasa"] : "";
                // }

                $kode   = ISSET($detail[$i]["kode"]) ? $detail[$i]["kode"] : "";
                $nama   = ISSET($detail[$i]["namabarang"]) ? $detail[$i]["namabarang"] : "";

                $qty    = ISSET($detail[$i]["qtyterima"]) ? convMoney($detail[$i]["qtyterima"]) : "";
                $satuan = ISSET($detail[$i]["satuan"]) ? $detail[$i]["satuan"] : "";
                $harga  = ISSET($detail[$i]["hargajual"]) ? convMoney($detail[$i]["hargajual"]) : "";
                $total  = ISSET($detail[$i]["totalhargajual"]) ? convMoney($detail[$i]["totalhargajual"]) : "";

                $no++;

                $nomor = ISSET($detail[$i]["totalhargajual"]) ? $no : ""; 
                $rp = ISSET($detail[$i]["totalhargajual"]) ? "Rp." : ""; 
                $kode = ISSET($detail[$i]["totalhargajual"]) ? $kode : ""; 
                $nama = ISSET($detail[$i]["totalhargajual"]) ? $nama : ""; 

                $break = FALSE;
                $row = array("$nomor","$kode","$nama","$qty","$satuan",$rp,"$harga",$rp,"$total");
                $pdf->Row($row,$break);

            }
            $xnow = $pdf->getX();
            $ynow = $pdf->getY();
            $pdf->Line($xnow+7,$ynow+2,203,$ynow+2);
            $pdf->SetLineWidth(0.2);

            if($h<$jmlhalaman){
               //buat spase
                $pdf->Ln(30);
            }else{
                $pdf->Ln(3);
                $pdf->SetFont('Arial','','8');
                $pdf->SetWidths(array(40,129,7,24));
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
            
            
                $pdf->Row(array("","Total","Rp.",convMoney($record["totaljual"])),FALSE);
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
            
                $xA = $pdf->getX();
                $yA = $pdf->getY();
            
                $pdf->setY($yA-5);
            
                $pdf->Row(array("","(".strtoupper(terbilang($record["grandakhir"])).")"),FALSE);

                $pdf->Ln(3);

            }
          
            $pdf->normalFooter($h,$jmlhalaman);
            $pdf->Ln(15);
           

       }

      

    ob_get_clean();
    $pdf->Output();

        
      
       
        ?>