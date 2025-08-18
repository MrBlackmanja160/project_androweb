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
        $alamat = getAlamatDivisi().", ".getKotaDivisi()." ".getKodePosDivisi().", Telp ".getPhoneDivisi();

        $y1 = $pdf->getY();

        $pdf->setY($y1);
        $lebar = 70;
        
        $pdf->SetFont('OpensansB','','12');
        $pdf->Cell(210,4,'L A P O R A N    L A B A  R U G I',0,1,'C');
        $pdf->SetFont('Opensans','','11');
        $pdf->Cell(51,4,'',0,0,'L');
        $pdf->Cell(105,5,strtoupper($namacabang),0,1,'C');
        $pdf->SetFont('Opensans','','8');
        $pdf->Cell(51,5,'',0,0,'L');
        $pdf->Cell(105,5,getAlamat(),0,1,'C');
        $pdf->Cell(51,5,'',0,0,'L');
     
        $pdf->Ln(2);
        $pdf->SetFont('OpensansB','','10');
        $today = date("Y-m-d");
        $convToday = tglXIndonesia($today);
        $periode = blnIndo(intval($bl),"1")." ".$th;
        $pdf->Cell($lebar*3,6,"Periode ".$periode,0,1,'C');
        $pdf->Ln(4);
       
        $pdf->SetLineWidth(0.2);

        $dtpasiva = $this->db->query("select * from m_kategoribb where idlr=1 and idap='P' and isdeleted=0")->result_array();
        $totalpasiva = 0;
        foreach($dtpasiva as $pv){
            $kategoriakun = $pv["kategoriakun"];
            $nokat        = $pv["nokat"];

            $detquery = $this->db->query("SELECT a.id, CONCAT(c.nokat, b.urut, '.', a.noakun,' - ',a.akun) AS nomor,
                         c.kategoriakun,a.akun,
                         CONCAT(c.nokat, b.urut, '.', a.noakun) AS nomorakun,
                         d.ap FROM m_akun a LEFT JOIN m_urutbb b 
                         ON b.id=a.idurut 
                         LEFT JOIN m_kategoribb c 
                         ON c.id=b.idkat 
                         LEFT JOIN m_ap d 
                         ON d.id=a.idap 
                         WHERE a.isdeleted = 0 and c.nokat=$nokat order by c.nokat,b.urut,a.noakun asc");
    
            $pdf->SetFont('OpensansB','','10');
            $pdf->Cell(10,$height,"",0,0,'C');
            $pdf->Cell(30,$height,$kategoriakun,0,1,'L');
            $pdf->Ln(3);

            $pdf->SetWidths(array(10,30,120,30));
            $pdf->SetAligns(array("C","L","L","R"));
            $no = 0;
            $totalDetPasiva = 0;
            foreach($detquery->result_array() as $p){
                ++$no;
                if($no==1){
                    $pdf->Cell(10,$height,"",0,0,'C');
                    $pdf->SetAligns(array("C","C","C","C"));
                    $pdf->Row(array("No","No Akun","Akun","Saldo"));
                }

                $idakun = $p["id"];
                // $iddivisi = $this->session->userdata("iddivisi");
                $akun = $p["akun"];
                // echo "akun - $akun ";

                // getSaldo($idakun,$iddivisi,$bl, $th)
                $s = getSaldo($idakun,$iddivisi,$bl,$th);

                $totalDetPasiva += $s["s_akhir"];

                $pdf->SetFont('Opensans','','10');
                $pdf->Cell(10,$height,"",0,0,'C');
                $pdf->SetAligns(array("C","C","L","R"));
                $pdf->Row(array($no,$p["nomorakun"],$p["akun"],convMoney($s["s_akhir"])));
            }

            


            $pdf->SetFont('OpensansB','','10');
            $pdf->Cell(10,$height,"",0,0,'C');
            $pdf->SetAligns(array("C","C","R","R"));
            $pdf->Row(array("","","TOTAL $kategoriakun  ",convMoney($totalDetPasiva)));

            $totalpasiva += $totalDetPasiva;

        }

         $pdf->Ln(3);

        $dtaktiva = $this->db->query("select * from m_kategoribb where idlr=1 and idap='A' and isdeleted=0")->result_array();
        $totalaktiva = 0;
        foreach($dtaktiva as $pv){
            $kategoriakun = $pv["kategoriakun"];
            $nokat        = $pv["nokat"];

            $detquery = $this->db->query("SELECT a.id, CONCAT(c.nokat, b.urut, '.', a.noakun,' - ',a.akun) AS nomor,
                         c.kategoriakun,a.akun,
                         CONCAT(c.nokat, b.urut, '.', a.noakun) AS nomorakun,
                         d.ap FROM m_akun a LEFT JOIN m_urutbb b 
                         ON b.id=a.idurut 
                         LEFT JOIN m_kategoribb c 
                         ON c.id=b.idkat 
                         LEFT JOIN m_ap d 
                         ON d.id=a.idap 
                         WHERE a.isdeleted = 0 and c.nokat=$nokat order by c.nokat,b.urut,a.noakun asc");
    
            $pdf->SetFont('OpensansB','','10');
            $pdf->Cell(10,$height,"",0,0,'C');
            $pdf->Cell(30,$height,$kategoriakun,0,1,'L');
            $pdf->Ln(3);

            $pdf->SetWidths(array(10,30,120,30));
            $pdf->SetAligns(array("C","L","L","R"));
            $no = 0;
            $totalDetaktiva = 0;
            foreach($detquery->result_array() as $p){

                ++$no;
                if($no==1){
                    $pdf->Cell(10,$height,"",0,0,'C');
                    $pdf->SetAligns(array("C","C","C","C"));
                    $pdf->Row(array("No","No Akun","Akun","Saldo"));
                }

                $idakun = $p["id"];
                $s = getSaldo($idakun,$iddivisi,$bl,$th);
                $totalDetaktiva += $s["s_akhir"];

                $pdf->SetFont('Opensans','','10');
                $pdf->Cell(10,$height,"",0,0,'C');
                $pdf->SetAligns(array("C","C","L","R"));
                $pdf->Row(array($no,$p["nomorakun"],$p["akun"],convMoney($s["s_akhir"])));

            }

            $pdf->SetFont('OpensansB','','10');
            $pdf->Cell(10,$height,"",0,0,'C');
            $pdf->SetAligns(array("C","C","R","R"));
            $pdf->Row(array("","","TOTAL $kategoriakun  ",convMoney($totalDetaktiva)));

            $totalaktiva += $totalDetaktiva;

        }



        $labarugi = $totalpasiva-$totalaktiva;

        $pdf->Ln(4);
        $pdf->SetFont('OpensansB','','10');
        $pdf->Cell(10,$height,"",0,0,'C');
        $pdf->Cell(160,$height,"LABA RUGI",0,0,'R');
        $nominallr = convMoney($labarugi);
        $pdf->Cell(30,$height,$nominallr,0,0,'R');

      
        $data["labarugi"]   = $labarugi;

        $today = date("Y-m-d");
        $convToday = tglXIndonesia($today);

        $periode = blnIndo(intval($bl),"1")." ".$th;
       
        $forbb["idakun"]     = getAkunBB("labarugiberjalan");
        $forbb["iddivisi"]   = $iddivisi;
        $forbb["bulan"]      = intval($bl);
        $forbb["tahun"]      = $th;
        $this->db->where($forbb);
        $ada = $this->db->get("bb_bulanan");
        $forbb["modified"]   = date("Y-m-d H:i:s");
        $forbb["s_awal"]     = 0;
        $forbb["debet"]      = 0;
        $forbb["kredit"]     = $labarugi;
        $forbb["s_akhir"]    = $labarugi;

        if($ada->num_rows()==0){
            $this->db->set('id', 'UUID()', FALSE);
            $this->db->insert("bb_bulanan",$forbb);
        }else{
            $x = $ada->row_array();
            $idbb = $x["id"];
            $this->db->where("id",$idbb);
            $this->db->update("bb_bulanan",$forbb);
        }

       
       
        $pdf->Output();
       
        ?>