<?php
$CI = & get_instance();
$CI->load->library('fpdf');
require('rotation.php');
class PDF extends PDF_Rotate
{

function Watermark($text)
{
    //Put the watermark
    
    $this->SetFont('Arial','B',50);
    $this->SetTextColor(255,192,203);
    $this->RotatedText(50,65,$text,5);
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
        $pdf->AddPage();
        $pdf->SetMargins(3, 5 , 3);
        $pdf->AddFont("Opensans","","opensans.php");
        $pdf->AddFont("OpensansB","","opensansb.php");
        $pdf->AddFont("OpensansSBI","","opensanssbi.php");
        
        

        $status = $record["status"];
        if($status=="O" || $status==""){
            $pdf->Watermark("P R E V I E W");
        }

        $pdf->SetTextColor(45,53,60);
        $height = 5;
        //Kondisi Kop
        $pdf->SetFont('OpensansB','','16');
        $pdf->Cell(200,$height,$judul,0,1,'C');
        $pdf->Ln(6);
        $pdf->SetFont('Opensans','','10');
        $pdf->Cell(30,$height,"Tanggal",0,0,'L');
        $pdf->Cell(5,$height,":",0,0,'C');
        $tglinput = tglXIndonesia($record["created"]);
        $pdf->Cell(90,$height,$tglinput,0,1,'L');
        $pdf->Cell(30,$height,"Uraian",0,0,'L');
        $pdf->Cell(5,$height,":",0,0,'C');
       
        $ynow = $pdf->GetY();
        
        $pdf->MultiCell(90,$height,$record["ket"],0,'L');
        $xnow = $pdf->GetX();
        $yafteruraian = $pdf->GetY();

        $pdf->SetXY($xnow,$ynow);
        $pdf->Cell(130,$height,"",0,0,'L');
        $pdf->SetFont('OpensansB','','12');
        $pdf->Cell(43,$height,"No Bukti :",0,0,'R');
        $pdf->SetFont('Opensans','','14');
        $pdf->Cell(35,$height,$record["nobukti"],0,0,'R');

        $pdf->SetY($yafteruraian);
        $pdf->Ln(5);

        $yline = $pdf->GetY();
        $count = 0;
        $pdf->SetDrawColor(182,194,201);
        $pdf->SetLineWidth(0.2);
        $pdf->Line(3,$yline+($count*$height),210,$yline+($count*$height));

        $yAtas = $yline+($count*$height);

        $count++;
        $pdf->Line(48,$yline+($count*$height),48+95,$yline+($count*$height));
        $yatas2 = $yline+($count*$height);
         
        $count++;
        $pdf->Line(3,$yline+($count*$height),210,$yline+($count*$height));

        $pdf->SetFont('OpensansB','','9');
        $pdf->Cell(45,$height,"No.",0,0,'C');
        $pdf->Cell(95,$height,"NAMA PERKIRAAN",0,0,'C');
        $ynow = $pdf->GetY();
        $pdf->Cell(33,$height*2,"Debet",0,0,'C');
        $pdf->Cell(33,$height*2,"Kredit",0,1,'C');
        $pdf->SetY($ynow+$height);
        $pdf->Cell(45,$height,"Akun",0,0,'C');
        $pdf->Cell(40,$height,"Kode Mitra",1,0,'C');
        $pdf->Cell(35,$height,"No F.Pajak",1,0,'C');
        $pdf->Cell(20,$height,"Tgl FP",1,1,'C');

        $pdf->SetFont('Opensans','','8');
        foreach($detail as $d){
            $akun = getnoakun2($d["idakun"]);
            $noakun = $akun["nomor"];
            $subakun = $akun["subakun"];
            //23
            $pjakun = strlen($subakun);
            if($pjakun>18){
                $akunpotong = substr($subakun,0,18)."..";
            }else{
                $akunpotong = $subakun;
            }
            
            $firstCharacter = substr($noakun, 0, 1);
            if($firstCharacter=="3"){
                $idmitra = $d["idmitra"];
                $mitra = getMitra2($idmitra);
                $kodemitra = $mitra["kode"];
                $namamitra = $mitra["nama"];
                $mitrapotong = substr($namamitra,0,17)."..";
            }else{
                $kodemitra = "";
                $mitrapotong = "";
            }
            

            $nofpajak = $d["nofpajak"];
            $tglfpajak = $d["tglfpajak"];
            if($tglfpajak == NULL || $tglfpajak=="0000-00-00"){
                $tglfpajak2 = "";
            }else{
                $tglfpajak2 = date('d/m/Y', strtotime($tglfpajak));
            }

            $dk = $d["dk"];
            if($dk=="1"){
                $debet = number_format($d["nominal"],2,",",".");
                $kredit = "";
            }else{
                $kredit = number_format($d["nominal"],2,",",".");
                $debet = "";
            }
            $pdf->SetFont('OpensansB','','8');
            $pdf->Cell(12,$height,$noakun,0,0,'L');
            $pdf->SetFont('Opensans','','8');
            $pdf->Cell(33,$height,$akunpotong,0,0,'L');
            $pdf->SetFont('OpensansB','','8');
            $pdf->Cell(10,$height,$kodemitra,0,0,'L');
            $pdf->SetFont('Opensans','','8');
            $pdf->Cell(30,$height,$mitrapotong,0,0,'L');
            $pdf->Cell(35,$height,$nofpajak,0,0,'C');
            $pdf->Cell(20,$height,$tglfpajak2,0,0,'C');

            $pdf->Cell(33,$height,$debet,0,0,'R');
            $pdf->Cell(33,$height,$kredit,0,1,'R');

            $count++;
            $pdf->Line(3,$yline+($count*$height),210,$yline+($count*$height));

        }

            $pdf->SetFont('OpensansB','','8');
            $pdf->Ln($height);
            $pdf->Cell(12+33+10+30+35+20,$height,"",0,0,'L');

            $totdebet = number_format($totaldebet,2,",",".");
            $totkredit = number_format($totalkredit,2,",",".");
            
            $pdf->Cell(33,$height,$totdebet,0,0,'R');
            $pdf->Cell(33,$height,$totkredit,0,1,'R');
            $pdf->Ln(5);
            $pdf->Cell(66,$height,"",0,0,'R');
            $pdf->Cell(33,$height,$terbilang,0,1,'R');
            $pdf->Ln(5);

            $pdf->Cell(100,$height,"Dibukukan Oleh",0,0,'C');
            $pdf->Cell(100,$height,"Mengetahui/Menyetujui",0,1,'C');

            $pdf->Ln(20);

            $username = $this->session->userdata("username");
            $pdf->Cell(100,$height,"(  ".$username."  )",0,0,'C');
            $pdf->Cell(100,$height,"(                                                               )",0,1,'C');




        $count++;
        $pdf->Line(3,$yline+($count*$height),210,$yline+($count*$height));
        $count++;
        $pdf->Line(3,$yline+($count*$height),210,$yline+($count*$height));

        $yakhir = $yline+($count*$height);

        $pdf->Line(3,$yAtas,3,$yakhir);
        
        $pdf->Line(3+45,$yAtas,3+45,$yakhir);
        $pdf->Line(3+45+40,$yatas2,3+45+40,$yakhir);
        $pdf->Line(3+45+40+35,$yatas2,3+45+40+35,$yakhir);
        $pdf->Line(3+45+40+35+20,$yAtas,3+45+40+35+20,$yakhir);
        $pdf->Line(3+45+40+35+20+33,$yAtas,3+45+40+35+20+33,$yakhir);
        $pdf->Line(3+45+40+35+20+33+34,$yAtas,3+45+40+35+20+33+34,$yakhir);
    
        $pdf->Output();

        
      
       
        ?>