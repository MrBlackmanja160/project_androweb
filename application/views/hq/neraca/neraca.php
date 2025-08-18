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
       
       
        $height = 4;
        $fontcontent = 9;
        $pdf->SetTextColor(45,53,60);
        $pdf->SetFont('OpensansB','','20');
        
        $xA = $pdf->GetX();
        $yA = $pdf->GetY();
        

        $c = getInfoCabang($iddivisi);
        $namacabang = $c["name"];
      //   $alamat = getAlamatDivisi().", ".getKotaDivisi()." ".getKodePosDivisi().", Telp ".getPhoneDivisi();
        $alamat = getAlamat().", Telp ".getNoTelp();
        $y1 = $pdf->getY();

        $pdf->setY($y1);
        $lebar = 70;

        $pdf->SetFont('OpensansB','','12');
        $pdf->Cell(210,5,'L A P O R A N   N E R A C A',0,1,'C');
        $pdf->SetFont('Opensans','','11');
        $pdf->Cell(51,$height,'',0,0,'L');
      //   $pdf->Cell(105,5,strtoupper(getInstansi()),0,1,'C');
        $pdf->Cell(105,5,strtoupper($namacabang),0,1,'C');
        $pdf->SetFont('Opensans','','8');
        $pdf->Cell(51,$height,'',0,0,'L');
        $pdf->Cell(105,$height,$alamat,0,1,'C');
        $pdf->Cell(51,$height,'',0,1,'L');
     

        $pdf->SetFont('Opensans','',$fontcontent);
        $today = date("Y-m-d");
        $convToday = tglXIndonesia($today);
        $periode = blnIndo(intval($bl),"1")." ".$th;
        $pdf->Cell($lebar*3,$height,"Periode ".$periode,0,1,'C');
        $pdf->Ln(2);
       
        $pdf->SetLineWidth(0.2);

        $height = 5;
        $pdf->SetFont('OpensansB','',$fontcontent);
        $pdf->Cell(10,$height,"",0,0,'C');
        $pdf->Cell(95,$height,"A K T I V A",1,0,'C');
        $pdf->Cell(95,$height,"P A S I V A",1,0,'C');
        $pdf->Ln(3);

        $height = 4;

        $ygaris = $pdf->GetY();

        /*
        update labarugi
        */

            $detpasiva = $this->db->query("SELECT a.id, CONCAT(c.nokat, b.urut, '.', a.noakun,' - ',a.akun) AS nomor,
                         c.kategoriakun,a.akun,
                         CONCAT(c.nokat, b.urut, '.', a.noakun) AS nomorakun,
                         d.ap FROM m_akun a LEFT JOIN m_urutbb b 
                         ON b.id=a.idurut 
                         LEFT JOIN m_kategoribb c 
                         ON c.id=b.idkat 
                         LEFT JOIN m_ap d 
                         ON d.id=a.idap 
                         WHERE a.isdeleted = 0 and c.idlr=1 and c.idap='P' ");
    
            $lrpasiva = 0;
            foreach($detpasiva->result_array() as $p){
                $idakun = $p["id"];
                $s = getSaldo($idakun,$iddivisi,$bl,$th);
                $lrpasiva += $s["s_akhir"];
            }

            $detaktiva = $this->db->query("SELECT a.id, CONCAT(c.nokat, b.urut, '.', a.noakun,' - ',a.akun) AS nomor,
                         c.kategoriakun,a.akun,
                         CONCAT(c.nokat, b.urut, '.', a.noakun) AS nomorakun,
                         d.ap FROM m_akun a LEFT JOIN m_urutbb b 
                         ON b.id=a.idurut 
                         LEFT JOIN m_kategoribb c 
                         ON c.id=b.idkat 
                         LEFT JOIN m_ap d 
                         ON d.id=a.idap 
                         WHERE a.isdeleted = 0 and c.idlr=1 and c.idap='A' ");
    
            $lraktiva = 0;
            foreach($detaktiva->result_array() as $p){
                $idakun = $p["id"];
                $s = getSaldo($idakun,$iddivisi,$bl,$th);
                $lraktiva += $s["s_akhir"];
            }
           

            $nilailr = $lrpasiva - $lraktiva;
           // echo $nilailr;

            $forbb["idakun"]     = getAkunBB("labarugiberjalan");
            $forbb["iddivisi"]   = $iddivisi;
            $forbb["bulan"]      = intval($bl);
            $forbb["tahun"]      = $th;
            $this->db->where($forbb);
            $ada = $this->db->get("bb_bulanan");
            $forbb["modified"]   = date("Y-m-d H:i:s");
            $forbb["s_awal"]     = 0;
            $forbb["debet"]      = 0;
            $forbb["kredit"]     = $nilailr;
            $forbb["s_akhir"]    = $nilailr;

            if($ada->num_rows()==0){
                  $this->db->set('id', 'UUID()', FALSE);
                  $this->db->insert("bb_bulanan",$forbb);
            }else{
                  $x = $ada->row_array();
                  $idbb = $x["id"];
                  $this->db->where("id",$idbb);
                  $this->db->update("bb_bulanan",$forbb);
            } 


       // echo $CI->db->last_query();

        /*
        end update labarugi
        */
        
        
        $no = 0;
        $totalAktiva = 0;
        $totalPasiva = 0;

        $xTop1 = $pdf->GetX();
        $yTop1 = $pdf->GetY();

        //Perulangan Aktiva 
        $cd = $this->db->query("select * from m_kategoribb where idlr=2 and idap='A' and isdeleted=0 order by nokat asc")->result_array();
       
        foreach($cd as $c){
          $kategoriakun = $c["kategoriakun"];
          $nokat        = $c["nokat"];
          $idkat        = $c["id"];
          
          $akunAktiva = $this->db->query("select a.*,b.nokat,
                                          concat(b.nokat,a.urut) as noakun from m_urutbb a 
                                          left join m_kategoribb b 
                                          on a.idkat = b.id 
                                          where b.id='$idkat' and a.isdeleted=0 and b.nokat<>6 order by b.nokat asc,a.urut asc")->result_array();

         $pdf->Ln(3);

         $pdf->SetFont('OpensansB','',$fontcontent);
         $pdf->Cell(10,$height,"",0,0,'L');
         $pdf->Cell(95,$height,"$kategoriakun",0,1,'L');
         $pdf->SetFont('Opensans','',$fontcontent);

         foreach($akunAktiva as $aA){
            $aAktiva = $aA["nama"];
            $noakun  = $aA["noakun"];
            $idurut  = $aA["id"];
            $pdf->SetFont('OpensansB','',$fontcontent);
            $pdf->Cell(10,$height,"",0,0,'L');
            $pdf->Cell(95,$height,"$noakun. $aAktiva",0,1,'L');
            $pdf->SetFont('Opensans','',$fontcontent);
   
            $det = "SELECT a.id, CONCAT(c.nokat, b.urut, '.', a.noakun,' - ',a.akun) AS nomor,
                     c.kategoriakun,a.akun,
                     CONCAT(c.nokat, b.urut, '.', a.noakun) AS nomorakun,
                     d.ap FROM m_akun a LEFT JOIN m_urutbb b 
                     ON b.id=a.idurut 
                     LEFT JOIN m_kategoribb c 
                     ON c.id=b.idkat 
                     LEFT JOIN m_ap d 
                     ON d.id=a.idap 
                     WHERE a.isdeleted = 0 and b.id='$idurut' order by c.nokat,b.urut,a.noakun asc";
   
            $gDet = $this->db->query($det);
            foreach($gDet->result_array() as $y){
               $pdf->Cell(15,$height,"",0,0,'L');
               $pdf->SetWidths(array(18,40,30));
               $pdf->SetHeight(4);
               $pdf->SetAligns(array("C","L","R"));
               $idakun = $y["id"];
               $s = getSaldo($idakun,$iddivisi,$bl,$th);
               $totalAktiva += $s["s_akhir"];
   
               $pdf->Row(array($y["nomorakun"],$y["akun"],convMoney($s["s_akhir"])),FALSE);
   
            }
   
            $pdf->Ln(3);
         }
   
         $ygaris2 = $pdf->GetY();
         $tinggiAktiva  = $ygaris2-$ygaris;
        }


        


        //Perulangan Pasiva 
        $cdA = $this->db->query("select * from m_kategoribb where idlr=2 and idap='P' and isdeleted=0 order by nokat asc")->result_array();
        $pdf->SetY($ygaris);
        $pdf->Ln(3);
        foreach($cdA as $cA){
         $kategoriakun = $cA["kategoriakun"];
         $nokat        = $cA["nokat"];
         $idkat        = $cA["id"];

         $pdf->SetFont('OpensansB','',$fontcontent);
         $pdf->Cell(105,$height,"",0,0,'L');
         $pdf->Cell(95,$height,"$kategoriakun",0,1,'L');
         $pdf->SetFont('Opensans','',$fontcontent);

         $akunPasiva = $this->db->query("select a.*,b.nokat,
                                        concat(b.nokat,a.urut) as noakun from m_urutbb a 
                                        left join m_kategoribb b 
                                        on a.idkat = b.id 
                                        where a.idkat='$idkat' and a.isdeleted=0 order by b.nokat asc,a.urut asc")->result_array();
               foreach($akunPasiva as $aA){
                  $aAktiva = $aA["nama"];
                  $noakun  = $aA["noakun"];
                  $idurut  = $aA["id"];
                  $pdf->SetFont('OpensansB','',$fontcontent);
                  $pdf->Cell(105,$height,"",0,0,'L');
                  $pdf->Cell(95,$height,"$noakun. $aAktiva",0,1,'L');
                  $pdf->SetFont('Opensans','',$fontcontent);

                  $det = "SELECT a.id, CONCAT(c.nokat, b.urut, '.', a.noakun,' - ',a.akun) AS nomor,
                        c.kategoriakun,a.akun,
                        CONCAT(c.nokat, b.urut, '.', a.noakun) AS nomorakun,
                        d.ap FROM m_akun a LEFT JOIN m_urutbb b 
                        ON b.id=a.idurut 
                        LEFT JOIN m_kategoribb c 
                        ON c.id=b.idkat 
                        LEFT JOIN m_ap d 
                        ON d.id=a.idap 
                        WHERE a.isdeleted = 0 and b.id='$idurut' order by c.nokat,b.urut,a.noakun asc";

                  $gDet = $this->db->query($det);
                  foreach($gDet->result_array() as $y){
                     $pdf->Cell(110,$height,"",0,0,'L');
                     $pdf->SetWidths(array(18,40,30));
                     $pdf->SetAligns(array("C","L","R"));
                     $idakun = $y["id"];
                     $akun = $y["akun"];
                     $s = getSaldo($idakun,$iddivisi,$bl,$th);
                     if($akun=="LABA RUGI BULAN BERJALAN"){
                        // echo $CI->db->last_query();
                     }
                     
                     $totalPasiva += $s["s_akhir"];

                     $pdf->Row(array($y["nomorakun"],$y["akun"],convMoney($s["s_akhir"])),FALSE);

                  }

               $pdf->Ln(3);


            }

        }
      
        
        

        $ygaris3 = $pdf->GetY();
        $tinggiPasiva  = $ygaris3-$ygaris;

        $tinggiMax = ($tinggiAktiva>$tinggiPasiva) ? $tinggiAktiva : $tinggiPasiva;

        $pdf->Rect(13, $ygaris-3, 95, $tinggiMax+10);
        $pdf->Rect(13, $ygaris-3, 190, $tinggiMax+10);

        $pdf->SetY($tinggiMax+$ygaris+7);

        $height = 5;
        $pdf->SetFont('OpensansB','',$fontcontent);
        $pdf->Cell(10,$height,"",0,0,'C');
        $pdf->Cell(62,$height,"T O T A L",1,0,'C');
        $pdf->Cell(33,$height,convMoney($totalAktiva),1,0,'R');

        $pdf->Cell(62,$height,"T O T A L",1,0,'C');
        $pdf->Cell(33,$height,convMoney($totalPasiva),1,0,'R');


      
        $pdf->Output();
       
        ?>