<?php
$CI = & get_instance();
$CI->load->library('fpdf');
require('mc_table.php');
class PDF extends PDF_MC_Table
{

public $datamaster;
var    $angle=0;
public    $textwatermark;

function setData($datamaster,$textwatermark){
    $this->datamaster = $datamaster;
    $this->textwatermark = $textwatermark;
}

function Header()
{
    $this->SetFont('Arial','B',50);
    $this->SetTextColor(255,192,203);
    $this->RotatedText(70,165,$this->textwatermark,5);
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
    // Put the watermark
    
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
    $this->SetTextColor(32,32,32);
    // Print centered page number
    // $this->Cell(0,5,'Printed  ',0,0,'L');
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

        $tinggikop = 6;

        $pdf=new PDF('P','mm',array($page_height,$page_width));
        $pdf->AliasNbPages();
        $pdf->isFinished = false;

        $pdf->SetTextColor(32,32,32);
        // 
       
        //SetMargins(float left, float top [, float right])
        $pdf->SetMargins(10, 10, 4);
        $pdf->SetAutoPageBreak(true,10);
        $pdf->AddPage();

        $status = $dataheader["status"];

        if($status=="I" || $status=="O"){
            $textwatermark = "D R A F T";
            $pdf->Watermark("D R A F T");
        }else{
            $textwatermark = "";
        }

        $pdf->setData($dataheader,$textwatermark);

        $pdf->SetTextColor(45,53,60);

        $pdf->AddFont("Opensans","","opensans.php");
        $pdf->AddFont("OpensansB","","opensansb.php");
        $pdf->AddFont("OpensansSBI","","opensanssbi.php");

        $logo = base_url().'assets/images/logokhayo.png';
        $pdf->Image($logo,11,13,50);

        $qrcode = base_url()."img/buatqrcode/".$fileqrcode.".png";
        $pdf->Image($qrcode,180,39.8,25);

        $pdf->SetFont('OpensansB','','L');
        $pdf->Ln(16);
        // $pdf->SetFontSize(16);
        // $pdf->Cell($page_width,10,strtoupper($identitas["instansi"]),0,1,'L');
       
        // $pdf->SetFontSize(14);
        // $pdf->Ln(1);
        // $pdf->Cell($page_width, $tinggikop,'DINAS KOPERASI DAN TENAGA KERJA',0,1,'C');
        // $pdf->SetFont('Times','B','L');
        $pdf->SetFont('Opensans','','L');
        $pdf->SetFontSize(7);
        $pdf->Cell($page_width,3.5,$identitas["alamatlengkap"],0,1,'L');
        $pdf->Cell($page_width,3.5,$identitas["alamatbaris2"],0,1,'L');       
        $pdf->Cell($page_width,3.5,"Telp. ".$identitas["notelp"]." Fax ".$identitas["fax"],0,1,'L');       

        $pdf->SetLineWidth(0.4);
        $pdf->Line(10,38,205,38);
        $pdf->SetLineWidth(0.2);
        $pdf->Line(10,38.5,205,38.5);

        
        // $pdf->Ln(1);
        // $pdf->SetFont('OpensansB','','L');
        // $pdf->Cell($page_width,5,$judul,0,1,'C');
        // $pdf->SetFont('Opensans','','L');

        // // $nama = valTabel("fromak_penta","namalengkap","temp_id",$temp_id); //valTabel("m_perusahaan","nama","id",$idperusahaan);
        // // $temp_idrequest = valTabel($tabelmasterinput,"temp_idrequest","temp_id",$temp_id);
        // $judul          = strtoupper($dataheader["nama"]);
       
        // $pdf->SetTextColor(41,128,185);
        // $pdf->Cell($page_width,5,$judul,0,1,'C');

        // $pdf->SetTextColor(32,32,32);

        $pdf->Ln(3.5);


        // ------> FINISH HEADER

        // MASTER DATA
        // 1 data = Label,:,value
        $header = [];
       
        $header[0][] = array("label"=>"Sub Klas.","value"=> strtoupper($dataheader["subklasifikasi"]));
        $header[1][] = array("label"=>"Proyek","value"=> strtoupper($dataheader["nama"]));
        // $header[0][] = array("label"=>"Sub Klas.","value"=> $dataheader["idowner"]);
        // $header[0][] = array("label"=>"Nilai HPS","value"=> convMoneyCustom($dataheader["hps"],0));


        $header[2][] = array("label"=>"Owner","value"=> $dataheader["idowner"]);
        $header[2][] = array("label"=>"HPS Awal","value"=> convMoneyCustom($dataheader["hps"],0));
        // $header[0][] = array("label"=>"Created","value"=> $dataheader["usercreated"]." * ".$dataheader["createdhps"]);

        $header[3][] = array("label"=>"Tgl.Kontrak","value"=> tglX2Indonesia($dataheader["tglproyek"]));
        $header[3][] = array("label"=>"User Cetak","value"=> $usercetak);
        // $header[1][] = array("label"=>"Approved","value"=> $dataheader["userapproved"]." * ".$dataheader["timeapproved"]);

        $header[4][] = array("label"=>"Alamat","value"=> $dataheader["alamat"]);
        $header[4][] = array("label"=>"Tgl Cetak","value"=> $tanggalcetak);
        // $header[4][] = array("label"=>"Total","value"=> convMoneyCustom($dataheader["grandtotal"],0));

        $header[5][] = array("label"=>"Status","value"=> statusHPS($dataheader["status"],"text"));

        $pdf->SetFontSize(7);

        for($i=0;$i<count($header);$i++){
            if($i==0 || $i==1){
                $widths = array(20,5,150);
                $aligns = array("L","C","L");
                $bolds  = array(0,0,1);

            }else{
                $widths = array(20,5,60,30,5,30,30,5,30);
                $aligns = array("L","C","L","L","C","R","L","C","R");
                $bolds  = array(0,0,1,0,0,1,0,0,1,);

            }
            

            $item = $header[$i];
            $showbaris = [];
            for($j=0;$j<count($item);$j++){

                $label    = $item[$j]["label"];
                $titikdua = ":";
                $value    = $item[$j]["value"];

                $showbaris[] = $label;
                $showbaris[] = $titikdua;
                $showbaris[] = $value;

            }

            $pdf->SetWidths($widths);
            $pdf->SetAligns($aligns);
            $pdf->SetBolds($bolds);
            $pdf->SetHeight(3.5);
            $pdf->Row($showbaris,FALSE,FALSE);
            

        }

        $pdf->Ln(5);

        $kop = array("No","Item","Sat","Vol","H.Sat","Jumlah","Bobot");
        $widths = array(10,85,20,20,20,25,15);
        $aligns = array("C","C","C","C","C","C","C");
        $bolds  = array(1,1,1,1,1,1,1);

        $pdf->SetWidths($widths);
        $pdf->SetAligns($aligns);
        $pdf->SetBolds($bolds);
        $pdf->SetHeight(8);
        $pdf->Row($kop,FALSE,TRUE);

        $jmlrow = count($datarow);
    
        foreach($datarow as $d){
            $nomor = $d["nomor"];
            $level = $d["level"];
            $nama = $d["nama"];
            $idsatuan = $d["idsatuan"];
            $vol = convMoneyCustom($d["vol"],2);
            
            
            $hargasat = convMoneyCustom($d["hargasat"],0);
            $jumlah = convMoneyCustom($d["jumlah"],0);
            $bobot = $d["bobot"] * 100;
            $bobot = convMoneyCustom($bobot,2)."%";

            if($level==2 || $level==3){
                $vol = "";
                $hargasat = "";
            }
             

            $baris = array($nomor,$nama,$idsatuan,$vol,$hargasat,$jumlah,$bobot);
            $aligns = array("L","L","C","C","R","R","C");
            $bolds  = array(0,0,0,0,0,0,0);

            

            if($level==2){
                //rgb(132, 53, 174)
                $r = 41;
                $g = 128;
                $b = 185;

                
                $bolds  = array(1,1,1,1,1,1,1);
                $pdf->SetFontSize(6.5);



            }elseif($level==3){
                //rgb(0, 136, 159)
                $r = 22;
                $g = 160;
                $b = 133;
                $pdf->SetFontSize(6.5);

                $bolds  = array(1,1,1,1,1,1,1);

            }elseif($level==4){
                //rgb(97, 97, 98)
                $r = 32;
                $g = 32;
                $b = 32;
                $bolds  = array(0,0,0,0,0,0,0);
                $pdf->SetFontSize(6);

            }

            $pdf->SetWidths($widths);
            $pdf->SetAligns($aligns);
            $pdf->SetBolds($bolds);
            $pdf->SetHeight(3);


            $pdf->SetTextColor($r,$g,$b);
            $pdf->Row($baris,FALSE,TRUE);
        }


          


        // $baris4[] = array("label"=>"GrandTotal","value"=> $dataheader["nama"]);
        //FINISH MASTER DATA

        //DETAIL DATA
        //FINISH DETAIL DATA
       

   
  
        $pdf->Output();

        
      
       
        ?>