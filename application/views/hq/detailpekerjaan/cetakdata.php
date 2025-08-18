<?php
$CI = & get_instance();
$CI->load->library('fpdf');
require('mc_table.php');
class PDF extends PDF_MC_Table
{

public $datamaster;
var    $angle=0;
public    $textwatermark;
public    $instansi;

function setData($datamaster,$textwatermark,$instansi){
    $this->datamaster = $datamaster;
    $this->textwatermark = $textwatermark;
    $this->instansi = $instansi;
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
    $this->SetFont('Arial','I',7);
    $this->SetTextColor(32,32,32);
    // Print centered page number
    $this->Cell(0,5,'Printed By Internal System Of '.$this->instansi ." @ ".date("Y-m-d H:i:s"),0,0,'L');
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
        //SetMargins(float left, float top [, float right])
        $pdf->SetMargins(10, 10, 4);
        $pdf->SetAutoPageBreak(true,10);
        $pdf->AddPage();

        // print_r($allitems_parent);

        // $status = $allitems_parent["status"];
        // if($status=="O"){
        //     $textwatermark = "D R A F T";
        //     $pdf->Watermark("D R A F T");
        // }elseif($status=="T"){
        //     $textwatermark = "TEKNIK OK";
        //     $pdf->Watermark($textwatermark);
        // }elseif($status=="M"){
        //     $textwatermark = "MATERIAL OK";
        //     $pdf->Watermark($textwatermark);
        // }else{
        //     $textwatermark = "";
        // }

        $instansi = $identitas["instansi"];

        $pdf->setData("","",$instansi);

        $pdf->SetTextColor(45,53,60);

        $pdf->AddFont("Opensans","","opensans.php");
        $pdf->AddFont("OpensansB","","opensansb.php");
        $pdf->AddFont("OpensansSBI","","opensanssbi.php");

        $logo = base_url().'assets/images/logokhayo.png';
        $pdf->Image($logo,11,13,50);

        // $qrcode = base_url()."img/buatqrcode/".$fileqrcode.".png";
        // $pdf->Image($qrcode,180,39.8,25);

        $pdf->SetFont('OpensansB','','L');
        $pdf->Ln(16);
       
        $pdf->SetFont('Opensans','','L');
        $pdf->SetFontSize(7);
        $pdf->Cell($page_width,3.5,$identitas["alamatlengkap"],0,1,'L');
        $pdf->Cell($page_width,3.5,$identitas["alamatbaris2"],0,1,'L');       
        $pdf->Cell($page_width,3.5,"Telp. ".$identitas["notelp"]." Fax ".$identitas["fax"],0,1,'L');       

        $pdf->SetLineWidth(0.4);
        $pdf->Line(10,38,205,38);
        $pdf->SetLineWidth(0.2);
        $pdf->Line(10,38.5,205,38.5);

        $pdf->Ln(3);
        $pdf->SetFontSize(9);
        $pdf->SetFont('OpensansB','','L');
        $ruanginput = $page_width-15;
        $pdf->Cell($ruanginput,5,$judul,0,1,'C');

        $pdf->Ln(2);

       
        for ($i=0; $i < count($alldatacetak); $i++) { 
            $pdf->SetDash(0,0);
            //buat header dulu
            $parent = $alldatacetak[$i]["parent"]; // ini datanya 

            $itemheaders = array();

            for($j=0; $j < count($ie_items_parent); $j++){
                $nm              = $ie_items_parent[$j]["nm"];
                $label           = $ie_items_parent[$j]["label"];
                $jns             = $ie_items_parent[$j]["jns"];
                $alignkolomtabel = $ie_items_parent[$j]["alignkolomtabel"];
                $value           = $parent["$nm"];

                if($jns=="formatmoney" || $jns=="number" || $jns=="decimalkoma"){
                    $value = convMoneyCustom($value,2);
                }

                if($jns=="status"){
                    if($value=="O"){
                        $value = "OPEN";
                    }elseif($value=="T"){
                        $value = "APPROVE TEKNIK";
                    }elseif($value=="M"){
                        $value = "APPROVE MATERIAL";
                    }elseif($value=="C"){
                        $value = "APPROVE OWNER";
                    }
                }
                $item = [];
                $item["jns"] = $jns;
                $item["label"] = $label;
                $item["value"] = $value;
                $item["alignkolomtabel"] = $alignkolomtabel;

                $itemheaders[] = $item;
            } 

            // print_r($itemheaders);

             $lebarcontent = $ruanginput/$jmlkolomparent;
             $width1 = $lebarcontent * ($rasio_width_content_parent[0]/100);
             $width2 = $lebarcontent * ($rasio_width_content_parent[1]/100);
             $width3 = $lebarcontent * ($rasio_width_content_parent[2]/100);

             $widths = array($width1,$width2,$width3);
             $bolds  = array(1,0,0);
             $aligns = array("L","C"); //ini yang ketiga dinamis ada di perulangan.

             $pdf->SetFont('Opensans','','L');
             $pdf->SetFontSize(7);
             
             $urhead = -1;
             $xnow = $pdf->getX();
             $ynow = $pdf->getY();

              $finish = false;

             $ymax = 0;
             for($k=0 ; $k < $jmlkolomparent ; $k++){
                
             
                $xnowconv = $xnow+ ($lebarcontent*$k);
                $pdf->setXY($xnowconv,$ynow);
                $xkolom = $pdf->getX();

                if($finish==true){
                    break;
                }

                for($l=0; $l < $jmlbarisparent ; $l++ ){

                    $pdf->setX($xkolom);
                    
                    $urhead++;

                    $ydisini = $pdf->getY();
                    
                    if(isset($itemheaders[$urhead])){

                        $align = $itemheaders[$urhead]["alignkolomtabel"];
                        $ur_align = $aligns;
                        $ur_align[] = $align;
                        $label = $itemheaders[$urhead]["label"];
                        $value = $itemheaders[$urhead]["value"];
                        $jns   = $itemheaders[$urhead]["jns"];

                        if($jns=="formatmoney" || $jns=="decimalkoma" || $jns=="number"){
                            array_pop($widths);
                            $widths[] = 20;
                        }

                        $content = array($label,":",$value);
                        
                        $pdf->SetWidths($widths);
                        $pdf->SetAligns($ur_align);
                        $pdf->SetBolds($bolds);
                        $pdf->SetHeight(3.5);
                        $pdf->Row($content,FALSE,FALSE);

                    }else{
                        $finish = true;
                        break;
                    }
                    
                   

                   if($ydisini>$ymax){
                       $ymax = $ydisini;
                   }

                }
                 
             }


             //buat detail gengs

             $pdf->setY($ymax+5);
            //  $pdf->Cell($page_width,3.5,"ini set $ymax",0,1,'L');

                $kop    = $label_detail;
               
                $widths = $widths_detail;
               
                $aligns = $aligns_detail;
               
                $bolds  = array(1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1);
                $bolds2  = array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);

                $pdf->SetWidths($widths);
                $pdf->SetAligns($aligns);
                $pdf->SetBolds($bolds);
                $pdf->SetHeight(4);
                $pdf->Row($kop,FALSE,TRUE);

             //buat kop tabel 

 
             $detail = $alldatacetak[$i]["detail"];

             for($n=0;$n<count($detail);$n++){
                 $isidetail = [];
                  $det = $detail[$n];
                 
                  for($m=0; $m < count($ie_items_detail); $m++){
                      $itemdetail = $ie_items_detail[$m];
                      $nm = $itemdetail["nm"];
                      $jns = $itemdetail["jns"];
                      $value = $det["$nm"];

                      if($jns=="formatmoney" || $jns=="number" || $jns=="decimalkoma"){
                        $value = convMoneyCustom($value,2);
                      }

                      $isidetail[] = $value;

                      

                    //   echo $value;

                    
                 } 

                $pdf->SetWidths($widths);
                $pdf->SetAligns($aligns);
                $pdf->SetBolds($bolds2);
                $pdf->SetHeight(3.5);
                $pdf->Row($isidetail,FALSE,TRUE);

                




             }

            //  $yy = $pdf->getY()+3;
            //  $pdf->SetDash(0.1,0.5);
            //  $pdf->SetLineWidth(0.1);
            //  $pdf->Line(10,$yy,205,$yy);
            

           $pdf->Ln(4);
           
            
        } //selesai perulangan all data cetak

         
        //  $this->output
        //     ->set_content_type('application/json')
        //     ->set_output(json_encode($allitems));


        // print_r($allitems);
       

      

           

            



        // ------> FINISH HEADER

        // MASTER DATA
        // 1 data = Label,:,value
        // $header = [];
       
        // $header[0][] = array("label"=>"Sub Klas.","value"=> strtoupper($dataheader["subklasifikasi"]));
        // $header[1][] = array("label"=>"Proyek","value"=> strtoupper($dataheader["nama"]));
        // // $header[0][] = array("label"=>"Sub Klas.","value"=> $dataheader["idowner"]);
        // // $header[0][] = array("label"=>"Nilai HPS","value"=> convMoneyCustom($dataheader["hps"],0));


        // $header[2][] = array("label"=>"Owner","value"=> $dataheader["idowner"]);
        // $header[2][] = array("label"=>"HPS Awal","value"=> convMoneyCustom($dataheader["hps"],0));
        // // $header[0][] = array("label"=>"Created","value"=> $dataheader["usercreated"]." * ".$dataheader["createdhps"]);

        // $header[3][] = array("label"=>"Tgl.Kontrak","value"=> tglX2Indonesia($dataheader["tglproyek"]));
        // $header[3][] = array("label"=>"User Cetak","value"=> $usercetak);
        // // $header[1][] = array("label"=>"Approved","value"=> $dataheader["userapproved"]." * ".$dataheader["timeapproved"]);

        // $header[4][] = array("label"=>"Alamat","value"=> $dataheader["alamat"]);
        // $header[4][] = array("label"=>"Tgl Cetak","value"=> $tanggalcetak);
        // // $header[4][] = array("label"=>"Total","value"=> convMoneyCustom($dataheader["grandtotal"],0));

        // $header[5][] = array("label"=>"Status","value"=> statusHPS($dataheader["status"],"text"));

        // $pdf->SetFontSize(7);

        // for($i=0;$i<count($header);$i++){
        //     if($i==0 || $i==1){
        //         $widths = array(20,5,150);
        //         $aligns = array("L","C","L");
        //         $bolds  = array(0,0,1);

        //     }else{
        //         $widths = array(20,5,60,30,5,30,30,5,30);
        //         $aligns = array("L","C","L","L","C","R","L","C","R");
        //         $bolds  = array(0,0,1,0,0,1,0,0,1,);

        //     }
            

        //     $item = $header[$i];
        //     $showbaris = [];
        //     for($j=0;$j<count($item);$j++){

        //         $label    = $item[$j]["label"];
        //         $titikdua = ":";
        //         $value    = $item[$j]["value"];

        //         $showbaris[] = $label;
        //         $showbaris[] = $titikdua;
        //         $showbaris[] = $value;

        //     }

        //     $pdf->SetWidths($widths);
        //     $pdf->SetAligns($aligns);
        //     $pdf->SetBolds($bolds);
        //     $pdf->SetHeight(3.5);
        //     $pdf->Row($showbaris,FALSE,FALSE);
            

        // }

        // $pdf->Ln(5);

        // $kop = array("No","Item","Sat","Vol","H.Sat","Jumlah","Bobot");
        // $widths = array(10,85,20,20,20,25,15);
        // $aligns = array("C","C","C","C","C","C","C");
        // $bolds  = array(1,1,1,1,1,1,1);

        // $pdf->SetWidths($widths);
        // $pdf->SetAligns($aligns);
        // $pdf->SetBolds($bolds);
        // $pdf->SetHeight(8);
        // $pdf->Row($kop,FALSE,TRUE);

        // $jmlrow = count($datarow);
    
        // foreach($datarow as $d){
        //     $nomor = $d["nomor"];
        //     $level = $d["level"];
        //     $nama = $d["nama"];
        //     $idsatuan = $d["idsatuan"];
        //     $vol = convMoneyCustom($d["vol"],2);
            
            
        //     $hargasat = convMoneyCustom($d["hargasat"],0);
        //     $jumlah = convMoneyCustom($d["jumlah"],0);
        //     $bobot = $d["bobot"] * 100;
        //     $bobot = convMoneyCustom($bobot,2)."%";

        //     if($level==2 || $level==3){
        //         $vol = "";
        //         $hargasat = "";
        //     }
             

        //     $baris = array($nomor,$nama,$idsatuan,$vol,$hargasat,$jumlah,$bobot);
        //     $aligns = array("L","L","C","C","R","R","C");
        //     $bolds  = array(0,0,0,0,0,0,0);

            

        //     if($level==2){
        //         //rgb(132, 53, 174)
        //         $r = 41;
        //         $g = 128;
        //         $b = 185;

                
        //         $bolds  = array(1,1,1,1,1,1,1);
        //         $pdf->SetFontSize(6.5);



        //     }elseif($level==3){
        //         //rgb(0, 136, 159)
        //         $r = 22;
        //         $g = 160;
        //         $b = 133;
        //         $pdf->SetFontSize(6.5);

        //         $bolds  = array(1,1,1,1,1,1,1);

        //     }elseif($level==4){
        //         //rgb(97, 97, 98)
        //         $r = 32;
        //         $g = 32;
        //         $b = 32;
        //         $bolds  = array(0,0,0,0,0,0,0);
        //         $pdf->SetFontSize(6);

        //     }

        //     $pdf->SetWidths($widths);
        //     $pdf->SetAligns($aligns);
        //     $pdf->SetBolds($bolds);
        //     $pdf->SetHeight(3);


        //     $pdf->SetTextColor($r,$g,$b);
        //     $pdf->Row($baris,FALSE,TRUE);
        // }


          


        // $baris4[] = array("label"=>"GrandTotal","value"=> $dataheader["nama"]);
        //FINISH MASTER DATA

        //DETAIL DATA
        //FINISH DETAIL DATA
       

   
  
        $pdf->Output();

        
      
       
        ?>