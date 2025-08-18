<?php
$CI = & get_instance();
$CI->load->library('fpdf');
require('mc_table.php');
class PDF extends PDF_MC_Table
{

public $datamaster;
var    $angle=0;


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
    $this->RotatedText(70,165,$text,5);
}

function RotatedText($x, $y, $txt, $angle)
{
    //Text rotated around its origin
    $this->Rotate($angle,$x,$y);
    $this->Text($x,$y,$txt);
    $this->Rotate(0);
}


function setData($datamaster){
    $this->datamaster = $datamaster;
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
    // Print centered page number
    // $this->Cell(0,10,'Page '.$this->PageNo(),0,0,'C');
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

        $lebar = 215;
        $tinggi = 297;
        $tinggikop = 6;

        $pdf=new PDF('P','mm',array($tinggi,$lebar));
        $pdf->AliasNbPages();
        $pdf->isFinished = false;
        // $pdf->setData($record);
       
        $pdf->SetMargins(5, 10, 10);
        // $pdf->SetAutoPageBreak(true,40);
        $pdf->AddPage();

        if($status=="I" || $status=="O"){
            $pdf->Watermark("D R A F T");
        }

        $pdf->SetTextColor(45,53,60);

        $pdf->AddFont("Opensans","","opensans.php");
        $pdf->AddFont("OpensansB","","opensansb.php");
        $pdf->AddFont("OpensansSBI","","opensanssbi.php");

        $logo = base_url().'img/logo/logo.png';
        $pdf->Image($logo,10,10,20);

        $pdf->SetFont('OpensansB','','L');
        $pdf->SetFontSize(16);
        $pdf->Cell($lebar,$tinggikop,'PEMERINTAH KABUPATEN BOYOLALI',0,1,'C');
       
        $pdf->SetFontSize(14);
        $pdf->Ln(1);
        $pdf->Cell($lebar, $tinggikop,'DINAS KOPERASI DAN TENAGA KERJA',0,1,'C');
        // $pdf->SetFont('Times','B','L');
        $pdf->SetFont('Opensans','','L');
        $pdf->SetFontSize(11);
        $pdf->Cell($lebar,7,'Kompleks Perkantoran Terpadu Kabupaten Boyolali',0,1,'C');
        $pdf->Cell($lebar,5,'Jl. Nusantara, Telp/Fax (0276) 321142/322322, Kemiri Boyolali 57321, Provinsi Jawa Tengah',0,1,'C');       
        $pdf->Cell($lebar,5,'Website : diskopnaker.boyolali.go.id; Email : diskopnaker@boyolali.go.id',0,1,'C');       
        $pdf->SetLineWidth(0.8);
        $pdf->Line(5,43,210,43);
        $pdf->SetLineWidth(0.2);
        $pdf->Line(5,44,210,44);

        
        $pdf->Ln(10);
        $pdf->SetFont('OpensansB','','L');
        $CI = & get_instance();
        $cekdata = $CI->db->query("select concat(b.nama,' ',a.tahun) as judul from m_lembagatriwulan a left join m_triwulan b on a.idtriwulan=b.id 
                                   where a.temp_id=$temp_id")->row_array();
        $judul = "LAPORAN ".strtoupper($cekdata["judul"]);
        $pdf->Cell($lebar,6,$judul,0,1,'C');
        $pdf->SetFont('Opensans','','L');

        $nama = valTabel("m_lembagatriwulan","nama","temp_id",$temp_id); //valTabel("m_perusahaan","nama","id",$idperusahaan);
        // $temp_idrequest = valTabel($tabelmasterinput,"temp_idrequest","temp_id",$temp_id);
       
       
        // $pdf->Cell($lebar,6,$judul,0,1,'C');
        $pdf->Cell($lebar,6,$nama,0,1,'C');

            $sub = array(
                array("label"=>"I. Data","smalltext"=>"Nama, Alamat, dst","limit"=>"100","offset"=>"","jns"=>"input"),
               
               );

        $pdf->Ln(10);

       
        $urut = 0; 
        $sub1 = " ";
        $sub2 = "  ";

            $nourutsoallevel1 = 0;
            $nourutsoallevel2 = 0;
            $nourutsoallevel3 = 0;
            $nourutsoallevel4 = 0;
            $nourutsoallevel5 = 0;

            $levelsoalbefore = "";
            $jenisurutbefore = "";
            $nosoal = "";

        
        foreach($sub as $s){
            $urut++;
            $limit = $s["limit"];
            $offset = $s["offset"];
            $jns = $s["jns"];
            $label  = strtoupper($s["label"]);

            if($limit!="" && $offset!=""){
                 $addlimit = "limit $limit , $offset";
            }elseif($limit!="" && $offset==""){
                 $addlimit = "limit $limit";
            }else{
                 $addlimit = "";
            }

            $pdf->SetFont('OpensansB','','L');
            $pdf->SetFontSize(10);
            $pdf->Cell($lebar,6,$label,0,1,'L');
            $pdf->Ln(2);
            $queryRow = $CI->db->query("select * from $tabelrow where isdeleted=0 and temp_id=$temp_id_tabel order by nourut asc $addlimit")->result_array();

            $pdf->SetFont('Opensans','','L');
            $pdf->SetFontSize(10);

            foreach($queryRow as $row){ //Perulangan isi row
                $id = $row["id"];
                $jmlkolom = $row["jmlkolom"];
                $judul = $row["label"];
                $tag = $row["tag"];
                $jenisbaris = $row["jenisbaris"];
               

                if($jenisbaris=="Tabel"){
                    $pdf->Ln(2);
                    $pdf->SetFontSize(8);
                     $namatabeldet = $row["namatabeldet"];

                     $kolom = $CI->db->query("select *,ifnull(nosoal,'0') as nosoalnya,ifnull(abjadsoal,'') as abjadsoalnya,
                                        ifnull(labeldepan,'') as labeldepan,ifnull(labelbelakang,'') as labelbelakang 
                                        from t_buatformdetrow where isdeleted=0 and idparent=$id 
                                        and levelsub=2 and yttampil='Y'  order by nourut asc")->result_array();
                                        // echo $CI->db->last_query();
                     $labels = [];
                     $nms    = [];
                     $widths = [];
                     $jnss   = [];
                     $aligns = [];
                     $alignkops = [];
                     $custquerys = [];
                     $base_koloms = [];

                     $widths[] = 10;
                     $aligns[] = "C";
                     $alignkops[] = "C";
                     $labels[] = "No";

                     

                     


                     foreach($kolom as $k){
                        $labels[] = $k["label"];
                        $nms[]    = $k["nm"];
                        $widths[] = $k["widthkolomtabel"];
                        $jnss[]   = $k["jns"];
                        $aligns[] = $k["alignkolomtabel"];
                        $alignkops[] = "C";

                        $custquerys[] = $k["customquery"];
                        $base_koloms[] = $k["base_kolom"];
                        
                     }

                    //  print_r($widths);
                    //  print_r($aligns);
                    //  print_r($labels);

                    $levelsoal = $dr["levelsoal"];

                    if($levelsoal=="" || $levelsoal=="0"){
                        $levelsoal = $levelsoalbefore;
                    }else{
                        $levelsoalbefore = $levelsoal;
                    }

                     $pdf->SetWidths($widths);
                     $pdf->SetAligns($alignkops);
                     $pdf->SetHeight(5);
                     $pdf->SetFont('OpensansB','','L');
                    //  echo "ini level ".$levelsoal;
                     $lebarcell = getSpaseCellTabel($levelsoal);
                    //  echo "ini lebarcell ".$lebarcell;
                     $pdf->Cell($lebarcell,5,'',0,0,'L');
                     $pdf->Row($labels,FALSE,TRUE);
                     $pdf->SetFont('Opensans','','L');

                     $det = $this->db->query("select * from $namatabeldet where temp_id=$temp_id and isdeleted=0")->result_array();
                  
                     $datadet = [];

                    //  $nms    = [];  $jnss   = [];
                    $pdf->SetAligns($aligns);
                     for($i=0;$i<count($det);$i++){
                        $no = $i + 1;
                        $datadet[] = $no;

                         for($j=0;$j<count($nms);$j++){
                              $jenis = $jnss[$j];
                              $customquery = $custquerys[$j];
                              $base_kolom = $base_koloms[$j];

                              if($jenis=="text"){
                                  $nm = $nms[$j];
                                  $datadet[] = strtoupper($det[$i][$nm]);
                              }elseif($jenis=="selcustomquery"){
                                  $nm = $nms[$j];
                                  $value = strtoupper($det[$i][$nm]);
                                  $ds = $CI->db->query("$customquery and id='$value'")->row_array();
                                  $va = $ds["$base_kolom"];
                                  $datadet[] = $va;
                              }
                         }
                         $pdf->Cell($lebarcell,5,'',0,0,'L');
                         $pdf->Row($datadet,FALSE,TRUE);                                                                                                                                      
                                                                  
                     }
                     $pdf->Ln(2);

                }else{

                    $pdf->SetFontSize(10);
               
                    $kolom = $CI->db->query("select *,ifnull(nosoal,'0') as nosoalnya,ifnull(abjadsoal,'') as abjadsoalnya,
                                        ifnull(labeldepan,'') as labeldepan,ifnull(labelbelakang,'') as labelbelakang 
                                        from t_buatformdetrow where isdeleted=0 and idparent=$id 
                                        and levelsub=2 and yttampil='Y'  order by nourut asc")->result_array();
                // $pdf->SetFonts(array("","","","B"));
                $pdf->SetHeight(5);
                
               
                foreach($kolom as $dr){
                    $label       = $dr["label"];
                  
                    $levelsoal = $dr["levelsoal"];

                   


                    if($levelsoal=="" || $levelsoal=="0"){
                        $levelsoal = $levelsoalbefore;
                    }else{
                        $levelsoalbefore = $levelsoal;
                    }

                    $jenisurut = $dr["jenisurut"];

                    if($jenisurut=="" || $jenisurut=="0"){
                        $jenisurut = $jenisurutbefore;
                    }else{
                        $jenisurutbefore = $jenisurut;
                    }

                    
                    $mulaisoal = $dr["mulaisoal"];
                    // echo "ini mulaisoal $mulaisoal levelsoal $levelsoal dan lvel soal beforre $levelsoalbefore ";
                     //cek level soal start soal dan jek cenis urut
                    // echo "menjadi  $levelsoal ## , levelbefore diset jadi $levelsoalbefore<br>";
                     if($levelsoal=="1"){
                        //cek jenisurtnya 
                        //jika mulaisoal = dia mulai dari awal
                        //jika tidak start dia nerusin nomor sebelumnya
                        if($mulaisoal=="Y"){
                            $nourutsoallevel1 = 0;
                            $nosoal           = getNoSoal($jenisurut,$nourutsoallevel1);
                        }else{
                            $nourutsoallevel1++;
                            $nosoal           = getNoSoal($jenisurut,$nourutsoallevel1);
                        }
                        
                     }elseif($levelsoal=="2"){
                        if($mulaisoal=="Y"){
                            $nourutsoallevel2 = 0;
                            $nosoal           = getNoSoal($jenisurut,$nourutsoallevel2);
                        }else{
                            $nourutsoallevel2++;
                            $nosoal           = getNoSoal($jenisurut,$nourutsoallevel2);
                        }
 
                     }elseif($levelsoal=="3"){
                        if($mulaisoal=="Y"){
                            $nourutsoallevel3 = 0;
                            $nosoal           = getNoSoal($jenisurut,$nourutsoallevel3);
                        }else{
                            $nourutsoallevel3++;
                            $nosoal           = getNoSoal($jenisurut,$nourutsoallevel3);
                        }
                         
                     }elseif($levelsoal=="4"){
                        if($mulaisoal=="Y"){
                            $nourutsoallevel4 = 0;
                            $nosoal           = getNoSoal($jenisurut,$nourutsoallevel4);
                        }else{
                            $nourutsoallevel4++;
                            $nosoal           = getNoSoal($jenisurut,$nourutsoallevel4);
                        }
                         
                     }elseif($levelsoal=="5"){
                        if($mulaisoal=="Y"){
                            $nourutsoallevel5 = 0;
                            $nosoal           = getNoSoal($jenisurut,$nourutsoallevel5);
                        }else{
                            $nourutsoallevel5++;
                            $nosoal           = getNoSoal($jenisurut,$nourutsoallevel5);
                        }
                     }

                     $nosoal .= ". ";
                    // $nosoal      = ($dr["nosoal"]==0) ? "" : $dr["nosoal"].".";
                    $nm             = $dr["nm"];
                    $jns            = $dr["jns"];
                    $customquery    = $dr["customquery"];
                    $base_kolom     = $dr["base_kolom"];
                    $levelsub       = $dr["levelsub"];
                    $labeldepan     = $dr["labeldepan"];
                    $labelbelakang  = $dr["labelbelakang"];
                    $ketcheckbox    = $dr["ketcheckbox"];

                    $idparentsoal = $dr["idparentsoal"];

                    if($jns!="justlabel" && $jns!="plaintext" && $jns!="plaintextarea" && $jns!=""){
                        $value = valTabel("m_lembagatriwulan",$nm,"temp_id",$temp_id);
                        if($jns=="selcustomquery" || $jns=="radiogroup"){
                            $query = $customquery." and id='$value'";

                            $ci = $this->db->query($query)->row_array();
                            $value = $ci["$base_kolom"];
                        }
                        $titikdua = ":";
                       
                    }else{
                        $titikdua = "";
                        $value = "";
                    }

                    if($value=="0000-00-00"){
                        $value = "";
                    }

                    if($jns=="checkbox"){
                        if($ketcheckbox=="YA / TIDAK"){
                         
                            if($value=="Y"){
                                $value = "YA";
                            }elseif($value=="T"){
                                $value = "TIDAK";
                            }else{
                                $value = "";
                            }
                            
                        }else{
                            $value = ($value=="Y") ? $ketcheckbox : "";
                        }
                    }

                    // if($jns=="justlabel"){
                    //     $pdf->SetFont('OpensansB','','L');
                    //     $pdf->SetFontSize(10);
                    // }else{
                        
                    // }

                    $pdf->SetFont('Opensans','','L');
                    $pdf->SetFontSize(10);

                    if($jns=="decimal" || $jns=="formatmoney"){
                        $value = convMoneyCustom($value,0);
                    }

                    if($jns=="date"){
                        $value = tglX2Indonesia($value,1);
                    }

                    if($jns=="checkboxgroup"){
                        $pecah = explode(",",$value);
                        $jml = count($pecah);
                        $bahasa = "";

                        $x = 0;
                        foreach($pecah as $p){
                            $x++;
                          
                            $query    = $customquery." and id='$p'";
                            $dy       = $this->db->query($query)->row_array();
                            if($x==$jml){
                                $bahasa   .= $dy["nama"].".";
                            }else{
                                $bahasa   .= $dy["nama"].", ";
                            }
                            
                            
                        }

                        $value = $bahasa;
                    }

                    $value = strtoupper($value);
                    $labelbelakang = strtoupper($labelbelakang);
                    $labeldepan = strtoupper($labeldepan);
                    $label = strtoupper($label);



                    if($labelbelakang!=""){
                        
                        $widths = getFixWidths(array(10,80,5,15,30),$levelsoal,"width");
                        $aligns = getFixWidths(array("C","L","C","L","L"),$levelsoal,"align");
                        $dtx    = getFixWidths(array($nosoal,$label,$titikdua,$value,$labelbelakang),$levelsoal,"data");


                        $pdf->SetWidths($widths);
                        $pdf->SetAligns($aligns);
                        $pdf->Row($dtx,FALSE,FALSE);

                    }elseif($jns=="formatmoney"){
                       

                        $widths = getFixWidths(array(10,80,5,9,20),$levelsoal,"width");
                        $aligns = getFixWidths(array("C","L","C","L","R"),$levelsoal,"align");
                        $dtx    = getFixWidths(array($nosoal,$label,$titikdua,$labeldepan,$value),$levelsoal,"data");


                        $pdf->SetWidths($widths);
                        $pdf->SetAligns($aligns);
                        $pdf->Row($dtx,FALSE,FALSE);

                    }elseif($jns=="justlabel" ){
                        // $pdf->Ln(2);
                        // $pdf->SetWidths(array(10,180));
                        // $pdf->SetAligns(array("C","L"));
                        // $pdf->Row(array($nosoal,$label),FALSE,FALSE);

                        $widths = getFixWidths(array(10,180),$levelsoal,"width");
                        $aligns = getFixWidths(array("C","L"),$levelsoal,"align");
                        $dtx    = getFixWidths(array($nosoal,$label),$levelsoal,"data");

                        $pdf->SetWidths($widths);
                        $pdf->SetAligns($aligns);
                        $pdf->Row($dtx,FALSE,FALSE);
                        
                    }elseif($jns=="plaintext"){
                        $pdf->Ln(1);
                        // $pdf->SetWidths(array(10,180));
                        // $pdf->SetAligns(array("C","L"));
                        // $pdf->Row(array($nosoal,$label),FALSE,FALSE);

                        $widths = getFixWidths(array(10,180),$levelsoal,"width");
                        $aligns = getFixWidths(array("C","L"),$levelsoal,"align");
                        $dtx    = getFixWidths(array($nosoal,$label),$levelsoal,"data");

                        $pdf->SetWidths($widths);
                        $pdf->SetAligns($aligns);
                        $pdf->Row($dtx,FALSE,FALSE);

                        
                    }else{
                        // $pdf->SetWidths(array(10,80,5,95));
                        // $pdf->SetAligns(array("C","L","C","L"));
                        // $value = $labeldepan." ".$value;
                        // $pdf->Row(array($nosoal,$label,$titikdua,$value),FALSE,FALSE);
                        // echo "ini levesoal $levelsoal";
                        $widths = getFixWidths(array(10,80,5,95),$levelsoal,"width");
                        $aligns = getFixWidths(array("C","L","C","L"),$levelsoal,"align");
                        $dtx    = getFixWidths(array($nosoal,$label,$titikdua,$value),$levelsoal,"data");

                        $pdf->SetWidths($widths);
                        $pdf->SetAligns($aligns);
                        $pdf->Row($dtx,FALSE,FALSE);

                    }

                    
                    
                    

                    
                   
                    // print_r($dr);
                    // echo "<br><br>";
                }
                }
            } //perulangan isi row

            $pdf->Ln(10);
        } //perualangan sub
                        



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

   
  
        $pdf->Output();

        
      
       
        ?>