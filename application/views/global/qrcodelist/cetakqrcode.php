<?php
$CI = & get_instance();
$CI->load->library('fpdf');
require('mc_table.php');
class PDF extends PDF_MC_Table
{




}

        $pdf=new PDF_MC_Table('P','mm',array(215,330));
        $pdf->SetMargins(3, 3, 3);
        $pdf->AddFont("Opensans","","opensans.php");
        $pdf->AddFont("OpensansB","","opensansb.php");
        $pdf->AddFont("OpensansSBI","","opensanssbi.php");
        $pdf->SetAutoPageBreak(true);
        $pdf->AddPage();
       
       
        $height = 5;
        $pdf->SetTextColor(45,53,60);
        $pdf->SetFont('OpensansB','','10');
        
        $xA = $pdf->GetX();
        $yA = $pdf->GetY();

        $dataqr = $cetakqrcode["id"];
        $jmlkolom = 4;
        $lebarkolom = 210/$jmlkolom;

       // print_r($dataqr);

        $urutitem = 0;
        $xfirst = $pdf->GetX();
        $yfirst = $pdf->GetY();
        foreach($dataqr as $c){
            $urutitem++;

            $id = $c;
            $dx = $this->db->query("select kode,nama from m_barang where id='$id'")->row_array();
            $kode = $dx["kode"];
            $nama = $dx["nama"];
            $pict = base_url()."img/qrcode/".$kode.".png";
           // $pdf->Cell(210,$height,$kode,1,1,'L');
            $sisa = $urutitem % $jmlkolom;
            if($sisa==0){
                $turun = 1;
            }else{
                $turun = 0;
            }
            $xbfr = $pdf->GetX();
            $ybfr = $pdf->GetY();
            $pdf->Cell( $lebarkolom, $lebarkolom+5, $pdf->Image($pict, $pdf->GetX()+5, $pdf->GetY(), $lebarkolom-10), 1, $turun, 'C', false );
            
            // $pdf->SetXY($xbfr,$ybfr+$lebarkolom-10);
            // $xafter = $pdf->GetX();
            // $pdf->Cell( $lebarkolom, 10, "$kode - $nama", 1, $turun, 'C', false );
          //  $pdf->setY($ybfr);
          //  $pdf->SetXY($xafter,$ybfr);

        }

        $pdf->SetXY($xfirst,$yfirst+$lebarkolom-10);
        $urutitem = 0;
        $x = 0;
        foreach($dataqr as $c){
            $urutitem++;
            $x++;

            $id = $c;
            $dx = $this->db->query("select kode,nama from m_barang where id='$id'")->row_array();
            $kode = $dx["kode"];
            $nama = $dx["nama"];
           
           // $pdf->Cell(210,$height,$kode,1,1,'L');
            $sisa = $urutitem % $jmlkolom;
            if($sisa==0){
                $turun = 1;
            }else{
                $turun = 0;
            }
           
            $iniY = $pdf->GetY();
            $pdf->MultiCell($lebarkolom, 5, "$kode \n $nama", 1, 'C' );
            if($turun==0){
               $xnya = ($lebarkolom*$x)+3;
               $pdf->SetXY($xnya,$iniY);
            }else{
                $x = 0;
                $y = $pdf->GetY();
                $normal = $lebarkolom-10;
                $pdf->SetY($y+$normal);

            }
            
           

        }
        

       
        $pdf->Output();
       
        ?>