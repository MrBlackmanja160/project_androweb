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
        $pdf->SetAutoPageBreak(false);
        $pdf->AddPage();
       
       
        $height = 5;
        $pdf->SetTextColor(45,53,60);
        $pdf->SetFont('OpensansB','','20');
        
        $xA = $pdf->GetX();
        $yA = $pdf->GetY();
        

        $c = getInfoCabang($iddivisi);
        $namacabang = $c["name"];
        $alamat = getAlamat();
        $y1 = $pdf->getY();

        $pdf->setY($y1);
        $lebar = 70;

        $pdf->SetFont('OpensansB','','12');
        $pdf->Cell(210,4,'L A P O R A N   N E R A C A',0,1,'C');
        $pdf->SetFont('Opensans','','11');
        $pdf->Cell(51,4,'',0,0,'L');
        $pdf->Cell(105,5,strtoupper(getInstansi()),0,1,'C');
        $pdf->SetFont('Opensans','','8');
        $pdf->Cell(51,5,'',0,0,'L');
        $pdf->Cell(105,5,getAlamat(),0,1,'C');
        $pdf->Cell(51,5,'',0,0,'L');
     


        $pdf->Ln(2);
        $pdf->SetFont('Opensans','','10');
        $today = date("Y-m-d");
        $convToday = tglXIndonesia($today);
        $periode = blnIndo(intval($bl),"1")." ".$th;
        $pdf->Cell($lebar*3,6,"Periode ".$periode,0,1,'C');
        $pdf->Ln(4);
       
        $pdf->SetLineWidth(0.2);
      
    //    $pdf->Line(10,41,320,41);

        $pdf->SetFont('OpensansB','','10');
        $pdf->Cell(10,$height,"",0,0,'C');
        $pdf->Cell(95,$height,"A K T I V A",1,0,'C');
        $pdf->Cell(95,$height,"P A S I V A",1,0,'C');
        $pdf->Ln(3);

        $ygaris = $pdf->GetY();
        
        
        $no = 0;
        $totalAktiva = 0;
        $totalPasiva = 0;

        $xTop1 = $pdf->GetX();
        $yTop1 = $pdf->GetY();

        //Perulangan Aktiva 
        $cd = $this->db->query("select id from m_kategoribb where idlr=2 and idap='A'")->result_array();
        foreach($cd as $c){
           $idkat = $c["id"];
           $akunAktiva = $this->db->query("select a.*,b.nokat,
                                          concat(b.nokat,a.urut) as noakun from m_urutbb a 
                                          left join m_kategoribb b 
                                          on a.idkat = b.id 
                                          where b.idap='A' and a.isdeleted=0 and b.nokat<>6 order by b.nokat asc,a.urut asc")->result_array();


        }
        $cd = $this->db->query("select id from m_kategoribb where nokat=1 and isdeleted=0")->row_array();
        $idkat = $cd["id"];
        $akunAktiva = $this->db->query("select a.*,b.nokat,
                                       concat(b.nokat,a.urut) as noakun from m_urutbb a 
                                       left join m_kategoribb b 
                                       on a.idkat = b.id 
                                       where b.idap='A' and a.isdeleted=0 and b.nokat<>6 order by b.nokat asc,a.urut asc")->result_array();
                                     //   echo $this->db->last_query();
        $pdf->Ln(3);
        foreach($akunAktiva as $aA){
           $aAktiva = $aA["nama"];
           $noakun  = $aA["noakun"];
           $idurut  = $aA["id"];
           $pdf->SetFont('OpensansB','','9');
           $pdf->Cell(10,$height,"",0,0,'L');
           $pdf->Cell(95,$height,"$noakun. $aAktiva",0,1,'L');
           $pdf->SetFont('Opensans','','10');

           $det = "SELECT a.id, CONCAT(c.nokat, b.urut, '.', a.noakun,' - ',a.akun) AS nomor,
                  c.kategoriakun,a.akun,
                  CONCAT(c.nokat, b.urut, '.', a.noakun) AS nomorakun,
                  d.ap FROM m_akun a LEFT JOIN m_urutbb b 
                  ON b.id=a.idurut 
                  LEFT JOIN m_kategoribb c 
                  ON c.id=b.idkat 
                  LEFT JOIN m_ap d 
                  ON d.id=a.idap 
                  WHERE a.isdeleted = 0 and b.id='$idurut'";


           $gDet = $this->db->query($det);
           foreach($gDet->result_array() as $y){
            $pdf->Cell(15,$height,"",0,0,'L');
            $pdf->SetWidths(array(18,40,30));
            $pdf->SetAligns(array("C","L","R"));
            $idakun = $y["id"];
            $s = getSaldo($idakun,$bl,$th);
            $totalAktiva += $s["s_akhir"];

            $pdf->Row(array($y["nomorakun"],$y["akun"],convMoney($s["s_akhir"])));

           }

           $pdf->Ln(3);


        }

        $ygaris2 = $pdf->GetY();
        $tinggiAktiva  = $ygaris2-$ygaris;


        //Perulangan Pasiva 
        $cd2 = $this->db->query("select id from m_kategoribb where nokat=2 and isdeleted=0")->row_array();
        $cd3 = $this->db->query("select id from m_kategoribb where nokat=4 and isdeleted=0")->row_array();
        $k2 = $cd2["id"];
        $k3 = $cd3["id"];
        $akunPasiva = $this->db->query("select a.*,b.nokat,
                                        concat(b.nokat,a.urut) as noakun from m_urutbb a 
                                        left join m_kategoribb b 
                                        on a.idkat = b.id 
                                        where a.idkat='$k2' or a.idkat='$k3' and a.isdeleted=0 order by b.nokat asc,a.urut asc")->result_array();
        $pdf->SetY($ygaris);
        $pdf->Ln(3);
        foreach($akunPasiva as $aA){
           $aAktiva = $aA["nama"];
           $noakun  = $aA["noakun"];
           $idurut  = $aA["id"];
           $pdf->SetFont('OpensansB','','9');
           $pdf->Cell(105,$height,"",0,0,'L');
           $pdf->Cell(95,$height,"$noakun. $aAktiva",0,1,'L');
           $pdf->SetFont('Opensans','','10');

           $det = "SELECT a.id, CONCAT(c.nokat, b.urut, '.', a.noakun,' - ',a.akun) AS nomor,
                c.kategoriakun,a.akun,
                CONCAT(c.nokat, b.urut, '.', a.noakun) AS nomorakun,
                d.ap FROM m_akun a LEFT JOIN m_urutbb b 
                ON b.id=a.idurut 
                LEFT JOIN m_kategoribb c 
                ON c.id=b.idkat 
                LEFT JOIN m_ap d 
                ON d.id=a.idap 
                WHERE a.isdeleted = 0 and b.id='$idurut'";

           $gDet = $this->db->query($det);
           foreach($gDet->result_array() as $y){
            $pdf->Cell(110,$height,"",0,0,'L');
            $pdf->SetWidths(array(18,40,30));
            $pdf->SetAligns(array("C","L","R"));
            $idakun = $y["id"];
            $s = getSaldo($idakun,$bl,$th);
            $totalPasiva += $s["s_akhir"];

            $pdf->Row(array($y["nomorakun"],$y["akun"],convMoney($s["s_akhir"])));

           }

           $pdf->Ln(3);


        }

        $ygaris3 = $pdf->GetY();
        $tinggiPasiva  = $ygaris3-$ygaris;

        $tinggiMax = ($tinggiAktiva>$tinggiPasiva) ? $tinggiAktiva : $tinggiPasiva;

        $pdf->Rect(13, $ygaris-3, 95, $tinggiMax+10);
        $pdf->Rect(13, $ygaris-3, 190, $tinggiMax+10);

        $pdf->SetY($tinggiMax+$ygaris+7);

        $pdf->SetFont('OpensansB','','10');
        $pdf->Cell(10,$height,"",0,0,'C');
        $pdf->Cell(62,$height,"T O T A L",1,0,'C');
        $pdf->Cell(33,$height,convMoney($totalAktiva),1,0,'R');

        $pdf->Cell(62,$height,"T O T A L",1,0,'C');
        $pdf->Cell(33,$height,convMoney($totalPasiva),1,0,'R');


      
        $pdf->Output();
       
        ?>