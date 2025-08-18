<?php
$CI = & get_instance();
$CI->load->library('fpdf');
require('mc_table.php');
class PDF extends PDF_MC_Table
{

var $angle=0;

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

        $pdf=new PDF('L','mm',array(215,150));
        $pdf->SetMargins(3, 3, 3);
        $pdf->SetAutoPageBreak(false);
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
        $pdf->SetFont('Times','B','10');
        
        $xA = $pdf->GetX();
        $yA = $pdf->GetY();
        $pdf->SetLineWidth(0.1);
       

        

        $pdf->SetXY($xA+51,$yA);
        $pdf->SetFont('Opensans','','10');
        $pdf->Cell(105,4,'NOTA PENJUALAN',0,1,'C');
        
        $pdf->SetFont('OpensansB','','12');
        $pdf->Cell(51,4,'',0,0,'L');
        $pdf->Cell(105,5,strtoupper(getInstansi()),0,1,'C');
        $pdf->SetFont('Opensans','','8');
        $pdf->Cell(51,5,'',0,0,'L');
        $pdf->Cell(105,5,getAlamat(),0,1,'C');
        $pdf->Ln(3);

        $xnow = $pdf->GetX();
        $ynow = $pdf->GetY();

        $pdf->SetLineWidth(0.1);
        
        
        
        $pdf->SetFont('OpensansSBI','','8');

        $pdf->Cell(5,5,'',0,0,'L');
        $pdf->Cell(20,4,"Pembeli",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');
        $pdf->Cell(25,4,$record["pelanggan"],0,0,'L');

        $pdf->Cell(50,5,'',0,0,'L');
        $pdf->Cell(20,4,"Jt.Tempo",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');
        //cek jenis bayarnya 
        $bayar = $record["bayar"];
        
        if($bayar=="TUNAI"){
            $jttempo = "--TUNAI--";
        }else{
            $jttempo = tglHariIndonesia($record["jatuhtempo"]);
        }
        $pdf->Cell(50,4,$jttempo,0,1,'L');


        $pdf->Cell(5,5,'',0,0,'L');
        $pdf->Cell(20,4,"No Faktur",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');
        $pdf->Cell(25,4,$record["nobukti"],0,1,'L');
        $pdf->Cell(5,5,'',0,0,'L');
        $pdf->Cell(20,4,"Tgl Faktur",0,0,'L');
        $pdf->Cell(5,4,":",0,0,'C');
        $pdf->Cell(25,4,tglHariIndonesia($record["tglinvoice"]),0,1,'L');
        $pdf->Cell(5,5,'',0,0,'L');
        // $pdf->Cell(20,4,"Cetak",0,0,'L');
        // $pdf->Cell(5,4,":",0,0,'C');
        // $user = $this->session->userdata("username");
        // $pdf->Cell(25,4,$user." @".date("d/m/Y H:i:s"),0,1,'L');
        $pdf->Ln(5);  

          

        $pdf->SetWidths(array(10,25,65,20,20,25,30));
        $pdf->SetHeight(4);
        $pdf->SetDash(1,1);

         $pdf->Line($xnow+7,$ynow+22,203,$ynow+22);
         $pdf->SetLineWidth(0.2);
         $pdf->Line($xnow+7,$ynow+16,203,$ynow+16);

        $pdf->SetAligns(array("C","C","L","C","C","R","R"));
        $no = 0;
        foreach($detail as $d){
            ++$no;
            if($no==1){
                $pdf->Cell(5,5,'',0,0,'L');
                $pdf->SetFont('OpensansB','','8');
                $pdf->Row(array('No','Kode','Nama','Qty',"Satuan",'Harga','Total'));
                $pdf->Ln(1.5);  
            }
            //No,Kode,Nama,Qty,Harga, Total
            $pdf->SetFont('Opensans','','8');
            $kode   = $d["kode"];
            $nama   = $d["namabarang"];
            $qty    = $d["qty"];
            $satuan = $d["satuan"];
            $harga  = convMoney($d["harga"]);
            $total  = convMoney($d["total"]);
            $pdf->Cell(5,5,'',0,0,'L');
            $pdf->Row(array($no,$kode,$nama,$qty,$satuan,$harga,$total));


        }

        $pdf->setXY(3,100);
        
        $xnow = $pdf->getX();
        $ynow = $pdf->getY();
        $pdf->Line($xnow+7,$ynow,203,$ynow);
        $pdf->SetLineWidth(0.2);
        $pdf->Line($xnow+7,$ynow+7,203,$ynow+7);

        $pdf->SetFont('OpensansB','','10');
        $pdf->Ln(1);
        $pdf->Cell(5,5,'',0,0,'L');
        $pdf->Cell(35,5,"TOTAL",0,0,'C');
        $pdf->SetFont('Opensans','','8');
        $pdf->Cell(130,5,strtoupper(terbilang($record["grandtotal"])),0,0,'R');
        $pdf->SetFont('OpensansB','','8');
        $pdf->Cell(30,5,convMoney($record["grandtotal"]),0,1,'R');

        $pdf->Ln(5);
        $pdf->SetFont('OpensansSBI','','8');
        $pdf->Cell(140,5,'',0,0,'L');
        $pdf->Cell(30,10,'Jepara, '.date("d/m/Y"),0,0,'C');
        $pdf->Ln(20);
        $pdf->SetFont('OpensansSBI','','8');
        $pdf->Cell(140,5,'',0,0,'L');
        $pdf->Cell(30,10,'(                                                   )',0,0,'C');
        
        
        // $xnow3 = $pdf->GetX();
        // $ynow3 = $pdf->GetY();

        // $pdf->setY($ynow3-4);
        // $pdf->Cell(151,5,'',0,0,'L');
        // $pdf->SetFont('Times','B','18');
        // $pdf->Cell(45,5,$record["nobukti"],0,1,'R');
        // $xnow2 = $pdf->GetX();
        // $ynow2 = $pdf->GetY()+5;

        // $pdf->SetLineWidth(0.6);
        // $pdf->Line($xnow2+51,$ynow2,210,$ynow2);
        // $pdf->SetY($ynow2+2);
        // $pdf->SetFont('Times','','10');
        // $pdf->Cell(51,5,'',0,0,'L');
        // $pdf->Cell(17,5,"Pengirim : ",0,0,'L');
        // $pdf->SetFont('Times','U','10');
        // $y = $pdf->GetY();
        // $x = $pdf->GetX();
        // $pdf->SetXY($x,$y-1.3);
        // $pdf->Cell(20,5,"Toko",0,1,'L');
        // $pdf->SetXY($x,$y+2);
        // $pdf->SetFont('Times','','10');
        // $pdf->Cell(20,5,"Tuan",0,1,'L');
        // $pdf->SetXY($x+10,$y-1);
        // $pdf->Cell(40,4,$record["pelanggan"],0,1,'L');
        // $pdf->SetXY($x+10,$y+3);
        // $pdf->SetFont('Times','','10');
        // $pdf->MultiCell(40,4,"di ".$record["alamat"],0,'L');

 
        // $pdf->SetXY($x+50,$y);
        // $pdf->Cell(17,5,"Penerima : ",0,0,'L');
        // $y = $pdf->GetY();
        // $x = $pdf->GetX();
        // $pdf->SetXY($x,$y-1.3);
        // $pdf->SetFont('Times','U','10');
        // $pdf->Cell(20,5,"Toko",0,1,'L');
        // $pdf->SetXY($x,$y+2);
        // $pdf->SetFont('Times','','10');
        // $pdf->Cell(20,5,"Tuan",0,1,'L');
        // $pdf->SetXY($x+10,$y-1);
        // $pdf->Cell(40,4,$record["penerima"],0,1,'L');
        // $pdf->SetXY($x+10,$y+3);
        // $pdf->MultiCell(40,4,"di ".$record["tujuan"],0,'L');
        
        // $pdf->SetLineWidth(0.2);
        // $pdf->Line($xnow3-40,$ynow2,$xnow3-40,$ynow2+18);

        // $pdf->Ln(10);
        // $pdf->SetFont('Times','B','10');
        // $pdf->Cell(50,5,"P E N E R I M A",0,1,'C');
        // $xbanyaknya = $pdf->GetX();
        // $ybanyaknya = $pdf->GetY();
        // $pdf->SetFont('Times','','10');
        // $pdf->MultiCell(50,4,"Kiriman barang-barang tersebut telah kami terima dengan betul",0,'C');
        // $pdf->Cell(50,5,"...............................................",0,1,'C');
        // $pdf->Cell(50,5,"(  ........................................  )",0,1,'C');
        // $pdf->Cell(50,5,"Nama Terang/Cap",0,1,'C');

        // $xperhatian = $pdf->GetX();
        // $yperhatian = $pdf->GetY();

        // $pdf->Line($xbanyaknya,$ybanyaknya,$xbanyaknya+50,$ybanyaknya);
        // $pdf->Line($xbanyaknya+50,$ybanyaknya-10,$xbanyaknya+50,$ybanyaknya+23);
        // $pdf->Line($xbanyaknya+51,$ybanyaknya-10,$xbanyaknya+51,$ybanyaknya+23);

        // $pdf->Line($xbanyaknya,$ybanyaknya+23,$xbanyaknya+207,$ybanyaknya+23);
        // $pdf->Line($xbanyaknya+142,$ybanyaknya+23,$xbanyaknya+142,$ybanyaknya+85);

        // //isi item
        // $pdf->SetXY($xbanyaknya,$ybanyaknya);
        // $pdf->Line($xbanyaknya+51,$ybanyaknya,$xbanyaknya+20,$ybanyaknya);
        // $pdf->SetXY($xbanyaknya+51,$ybanyaknya-5);
        // $pdf->Cell(18,5,"Qty",1,0,'C');
        // $pdf->Cell(20,5,"Satuan",1,0,'C');
        // $pdf->Cell(60,5,"Macam Barang",1,0,'C');
        // $pdf->Cell(15,5,"Tanda",1,0,'C');
        // $pdf->Cell(15,5,"Berat",1,0,'C');
        // $pdf->Cell(28,5,"Ongkos Muatan",1,1,'C');
        
        // //mulai input.. 
        // foreach($detail as $d){
        //     $pdf->Cell(51,5,"",0,0,'C');
        //     $pdf->Cell(18,5,$d["banyaknya"],1,0,'C');
        //     $pdf->Cell(20,5,$d["satuan"],1,0,'C');
        //     $pdf->Cell(60,5,$d["macambarang"],1,0,'C');
        //     $pdf->Cell(15,5,$d["tanda"],1,0,'C');
        //     $pdf->Cell(15,5,number_format($d["berat"],2,",","."),1,0,'C');
        //     $pdf->Cell(28,5,number_format($d["ongkos"],2,",","."),1,1,'R');

        // }

        // $pdf->Cell(51,5,"",0,0,'C');
        // $pdf->Cell(18+20+60,5,"(  ".$terbilang."  )",1,0,'C');
        // $pdf->Cell(15+15,5,"Jumlah Rp.",1,0,'R');
        // $pdf->SetFont('Times','B','10');
        // $pdf->Cell(28,5,number_format($record["grandtotal"],2,",","."),1,1,'R');

        // $pdf->SetXY($xperhatian,$yperhatian);

        // $idlokasibayar = $record["idlokasibayar"];

        // if($idlokasibayar=="1"){
        //     $cabangbayar = $record["idcabang"];
        // }else{
        //     $cabangbayar = $record["idlokasitujuan"];
        // }

        // $info = getInfoCabang($cabangbayar);
        // $cabangbayar = $info["cabang"];


        // $pdf->Cell(142,5,"Dikirim : Ongefranker / Franco (BB / SB) Sampai ....(Bayar ".$cabangbayar.").... ",1,1,'L');
        // $xttd = $pdf->GetX();
        // $yttd = $pdf->GetY();
        // $pdf->SetFont('Times','B','12');
        // $pdf->Cell(142,5,"P E R H A T I A N",0,1,'L');
        // $pdf->SetFont('Times','','9.3');
        // $pdf->Cell(4,3.3,"1.",0,0,'L');

        // $pdf->Cell(138,3.3,"Tidak diberi penggantian untuk kehilangan dan kerugian disebabkan Force Mayeur misalnya :",0,1,'L');
        // $pdf->Cell(4,3.3,"",0,0,'L');
        // $pdf->Cell(138,3.3,"kecelakaan, kebakaran, perampasan, perampokan didalam perjalanan, bencana alam, molesi pencurian,",0,1,'L');
        // $pdf->Cell(4,3.3,"",0,0,'L');
        // $pdf->Cell(138,3.3,"bajing loncat, dsb",0,1,'L');
        // $pdf->Cell(4,3.3,"2.",0,0,'L');

        // $pdf->Cell(138,3.3,"Kerusakan dan kehilangan barang disaksikan mandor atau sopir selewatnya dari tanggal penerimaan",0,1,'L');
        // $pdf->Cell(4,3.3,"",0,0,'L');
        // $pdf->Cell(138,3.3,"bukan jadi tanggungan PA. 'SUMBER HASIL' Transport",0,1,'L');
        // $pdf->Cell(4,3.3,"3.",0,0,'L');
        // $pdf->Cell(138,3.3,"Kiriman barang-barang dalam peti atau lain Verpakin yang tidak sesuai dengan surat kiriman (Nota",0,1,'L');
        // $pdf->Cell(4,3.3,"",0,0,'L');
        // $pdf->Cell(138,3.3,"Faktur Surat Jalan) yang jelas disengaja atau tidak disengaja segala akibat menjadi tanggungan si",0,1,'L');
        // $pdf->Cell(4,3.3,"",0,0,'L');
        // $pdf->Cell(138,3.3,"Pengirim.",0,1,'L');

        // $pdf->Cell(4,3.3,"4.",0,0,'L');
        // $pdf->Cell(138,3.3,"Penerima tidak mau bayar ongkos angkutan menjadi tanggungan Pengirim.",0,1,'L');
        // $pdf->Cell(4,3.3,"5.",0,0,'L');
        // $pdf->Cell(138,3.3,"Kiriman yang tidak dibungkus atau pembungkusnya kurang sempuran kesusutan, kerusakan,",0,1,'L');
        // $pdf->Cell(4,3.3,"",0,0,'L');
        // $pdf->Cell(138,3.3,"kehilangan, kebocoran,menjadi tanggungan Pengirim.",0,1,'L');
        // $pdf->Cell(4,3.3,"6.",0,0,'L');
        // $pdf->Cell(138,3.3,"Berat dibawah 100 kg dihitung 100 kg. Kehilangan barang diganti maksimal 5x dari ongkos pengiriman.",0,1,'L');
        // $pdf->Cell(4,3.3,"7.",0,0,'L');
        // $pdf->Cell(138,3.3,"Pengajuan claim tidak bisa disangkutkan pada penagihan yang sudah jatuh temponya.",0,1,'L');
        // $pdf->Cell(4,3.3,"8.",0,0,'L');
        // $pdf->Cell(138,3.3,"Pembayaran harus dilakukan secara kontan apabila pengangkutan sudah mengajukan penagihan yang",0,1,'L');
        // $pdf->Cell(4,3.3,"",0,0,'L');
        // $pdf->Cell(138,3.3,"dilengkapi dengan tanda tangan .",0,1,'L');


        // $pdf->SetXY($xttd,$yttd);
        // $pdf->Cell(142,3.3,"",0,0,'L');
        // $pdf->Cell(65,3.3,$cabang["cabang"].", ".tglXIndonesia($record["tanggal"]),0,1,'C');
        // $pdf->Ln(5);
        // $pdf->Cell(142,3.3,"",0,0,'L');
        // $pdf->Cell(65,3.3,"Tanda Tangan Bagian Muatan",0,1,'C');
        // $pdf->Ln(25);
        // $pdf->Cell(142,3.3,"",0,0,'L');
        // $pdf->Cell(65,3.3,"(   ...................................   )",0,1,'C');

  
        $pdf->Output();

        
      
       
        ?>