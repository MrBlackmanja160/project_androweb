<?php
$CI = & get_instance();
$CI->load->library('fpdf');

$CI->load->library("phpmailer");
//

require('mc_table.php');
class PDF extends PDF_MC_Table
{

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
    $this->AddFont("Opensans","","opensans.php");
    $this->AddFont("OpensansB","","opensansb.php");
    $this->AddFont("OpensansSBI","","opensanssbi.php");
        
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
   
$pdf=new PDF('P','mm',array(300,210));
       // $pdf->AliasNbPages();
       
       //SetMargins(float left, float top [, float right])
        $pdf->SetMargins(5, 10, 5);
     //   $pdf->SetAutoPageBreak(true,35);
        

        $pdf->AddFont("Opensans","","opensans.php");
        $pdf->AddFont("OpensansB","","opensansb.php");
        $pdf->AddFont("OpensansSBI","","opensanssbi.php");

        $record = $this->db->query("select * from budget_master where temp_id=$temp_id and isdeleted=0")->row_array();
        $rev    = $record["rev"];
        $idproyek = $record["idproyek"];

        $query = "select a.id,concat(a.prefix,' - ',a.cabang) as cabang,
                  a.cabang as proyek
                  from m_cabang a  where a.hps=0 and id=$idproyek";

        $dbkhayoakun = $CI->load->database('default', TRUE); 
        $op          = $dbkhayoakun->query($query)->row_array();

        $proyek      = $op["proyek"];
        
        $status = $record["status"];
        if($status=="O" || $status==""){
          //  $pdf->Watermark("P R E V I E W");
        }

        $pdf->SetTextColor(45,53,60);
        
        // Rekap Depan
        $pdf->AddPage();
        $linklogo = base_url()."img/kop.png";
        $pdf->Image($linklogo,12,12,27,6);

        $pdf->Rect(10, 20, 190, 15);

        $pdf->SetFont('Times','B','14');
        $pdf->SetY(23);
        $pdf->Cell(5,5,"",0,0,"C");
        $pdf->Cell(130,5,"Anggaran Pelaksanaan Pekerjaan",0,0,"C");
        $pdf->SetFont('Times','','10');
        $pdf->Cell(40,5,"- Rev ".$rev,1,1,"C");
        $pdf->SetFont('Times','','10');
        $pdf->Cell(5,5,"",0,0,"C");
        $pdf->Cell(130,5,$proyek,0,1,"C");

        $kolomhead = array("POS \n BEBAN","POS BEBAN / PENDAPATAN USAHA \n KODE AKUNTANSI","APP","RAPP","(%)");
        $kolomhead1 = array("1","2","3","4","5");
        $lebarhead = array(20,70,40,40,20);
        $alignhead = array("C","C","C","C","C");
        $aligndetail = array("C","L","R","R","C");

        $pdf->SetY(35);
        $pdf->SetFont('Times','B','10');
        $pdf->SetWidths($lebarhead);
        $pdf->SetHeight(5);
        $pdf->SetAligns($alignhead);
       
        $pdf->Cell(5,5,"",0,0,"C");
        $pdf->Row($kolomhead);
        $pdf->Cell(5,5,"",0,0,"C");
        $pdf->Row($kolomhead1);

        $iedata = $CI->db->query("select posbeban as text,id as posbeban,singkat as nm_id 
                                  from budget_dasar where isdeleted=0 order by id asc")->result_array();


        $no = 0;
        $subtotal1_app = 0;
        $subtotal1_rapp = 0;
        $pdf->SetHeight(10);
        $pdf->SetAligns($aligndetail);
        $pdf->SetFont('Times','','10');
  
        foreach($iedata as $ie){
            $no++;
            $bar = [];
            $text      = strtoupper($ie["text"]);
            $posbeban  = $ie["posbeban"];
            $nm_id     = "rekap_app".$posbeban; 

            $posbeban_app   =  hitungRekap("O",$temp_id,$posbeban,"posbeban","app"); //nilai app pos beban
            $subtotal1_app += $posbeban_app;
            $convPosbeban_app = convMoneyCustom($posbeban_app,0); //tidak dipakai krn tidak text

            //hitungjumlah rapp 
            $posbeban_rapp      =  hitungTotalDetail("O",$temp_id,$posbeban); // ambil dari data upload
            $subtotal1_rapp    += $posbeban_rapp;
            $convPosbeban_rapp = convMoneyCustom($posbeban_rapp,0);
            //cek app 

        
            $persen = "";
            if($convPosbeban_app!="0"){
                $persen = convMoneyCustom(($subtotal1_rapp/$subtotal1_app)*100,2)." %";
            }

            $bar = array($no,"          ".$text,$convPosbeban_app."    ",$convPosbeban_rapp."    ",$persen);
            
            $pdf->Cell(5,5,"",0,0,"C");
            $pdf->Row($bar);

           

                //<td><input onkeypress='return isNumber(event)' value='$jmlapp'  class='form-control' id='app_$nm_id' name='app_$nm_id' /></td>
        
        }

        $convSubtotal1_app  = convMoneyCustom($subtotal1_app,0);
        $convSubtotal1_rapp = convMoneyCustom($subtotal1_rapp,0);
        $persenTot   = "";

        
        if($subtotal1_app!=0){
            $persenTot = convMoneyCustom(($subtotal1_rapp/$subtotal1_app)*100,2)." %";;
        }

        $subtotal1 = array("","          "."SUB TOTAL I",$convSubtotal1_app."    ",$convSubtotal1_rapp."    ",$persenTot);
        $pdf->Cell(5,5,"",0,0,"C");
        $pdf->SetFont('Times','B','10');
        $pdf->Row($subtotal1);

        //END SUBTOTAL 1

        $iedata2 = $CI->db->query("select pos as text,id as pos from budget_tambahan where isdeleted=0 order by id asc")->result_array();
        $subtotal2_app = 0;
        $subtotal2_rapp = 0;

        $pdf->SetFont('Times','','10');

        foreach($iedata2 as $ie){
            $no++;
            $text      = strtoupper($ie["text"]);
            $pos       = $ie["pos"];
            $nm_id     = "rekappos_rapp".$pos;//$ie["nm_id"];

            $pos_app        =  hitungRekap("O",$temp_id,$pos,"pos","app"); //nilai app pos beban
            $subtotal2_app += $pos_app;
            $convPos_app = convMoneyCustom($pos_app,0); //tidak dipakai krn tidak text

                    //hitungjumlah rapp 
            $pos_rapp      =  hitungRekap("O",$temp_id,$pos,"pos","rapp"); // ambil dari data upload
            $subtotal2_rapp    += $pos_rapp;
            $convPos_rapp  = convMoneyCustom($pos_rapp,0);
                    //cek app 

                    
            $persen = "";
            if($convPos_rapp!="0" && $convPos_app!="0"){
                $persen = convMoneyCustom(($subtotal2_rapp/$subtotal2_app)*100,2)." %";
                }

                $bar2 = [];
                $bar2 = array("","          ".$text,"",$convPos_rapp."    ",$persen);
                $pdf->Cell(5,5,"",0,0,"C");
                $pdf->Row($bar2);


        }
        
            $convSubtotal2_app  = convMoneyCustom($subtotal2_app,0);
            $convSubtotal2_rapp = convMoneyCustom($subtotal2_rapp,0);
            $persenTot2          = "";

                
                if($convSubtotal2_app!="0" && $convSubtotal2_rapp!="0" ){
                    $persenTot2 = convMoneyCustom(($subtotal2_rapp/$subtotal2_app)*100,0);
                }
                

        $pdf->SetFont('Times','B','10');
        $subtotal2 = array("","          "."SUB TOTAL II",$convSubtotal2_app."    ",$convSubtotal2_rapp."    ",$persenTot);
        $pdf->Cell(5,5,"",0,0,"C");
        $pdf->Row($subtotal2);

      

        $tot1dan2_app  = $subtotal1_app + $subtotal2_app;   
        $tot1dan2_rapp = $subtotal1_rapp + $subtotal2_rapp;   

        $convTot1dan2_app = convMoneyCustom($tot1dan2_app,0);
        $convTot1dan2_rapp = convMoneyCustom($tot1dan2_rapp,0);

        $persenTotal1dan2 = "";
        if($convTot1dan2_app!="0" && $convTot1dan2_rapp!="0"){
            $persenTotal1dan2 = convMoneyCustom(($tot1dan2_rapp/$tot1dan2_app)*100,2)." %";
        }

        $grandtotal = array("","          "."TOTAL I & TOTAL II",$convTot1dan2_app."    ",$convTot1dan2_rapp."    ",$persenTotal1dan2);
        $pdf->Cell(5,5,"",0,0,"C");
        $pdf->SetFont('Times','B','10');
        $pdf->Row($grandtotal);

        $pdf->Ln(7);
        $pdf->SetFont('Times','B','11');
        $pdf->Cell(135,5,"",0,0,"C");


        $tanggal = tglXIndonesia($record["tanggal"]);

  
        $pdf->Cell(20,5,"Jakarta,  ".$tanggal,0,1,"L");

        $pdf->Ln(5);
        $pdf->SetFont('Times','','10');
        $pdf->Cell(5,5,"",0,0,"C");
        
        $pdf->Cell(10,5,"Disetujui",0,0,"L");
        $pdf->Cell(120,5,"",0,0,"L");
        $pdf->Cell(20,5,"Dibuat oleh,",0,1,"L");
        $pdf->Ln(25);

        $pdf->SetFont('Times','BU','10');
        $pdf->Cell(5,5,"",0,0,"C");
        
        $pdf->Cell(10,5,"Alfan Umbara",0,0,"L");
        $pdf->Cell(120,5,"",0,0,"L");
        $pdf->Cell(20,5,$record["dibuatoleh"],0,1,"L");

        $pdf->SetFont('Times','','10');
        $pdf->Cell(5,5,"",0,0,"C");
        
        $pdf->Cell(10,5,"Direktur",0,0,"L");
        $pdf->Cell(120,5,"",0,0,"L");
        $pdf->Cell(20,5,"Enginer",0,1,"L");







       
        //finish iedata




        
        // Lampiran
        $budgetdasar = $this->db->query("select * from budget_dasar where isdeleted=0 order by id asc")->result_array();
        $kolom1 = array(
                    array("Kode","Kategori","Uraian","Sat","Hrg Sat","Koef","Vol","Jumlah"),
                    array("Kode","Kategori","Uraian","Sat","Hrg Sat","Vol","Jumlah"),
                    array("Kode","Kategori","Uraian","Sat","Hrg Sat","Koef","Vol","Jumlah"),
                    array("Kode","Kategori","Uraian","Sat","Hrg Sat","Vol","Jumlah"),
                    array("Kode","Kategori","Uraian","Sat","Hrg Sat","Vol","Jumlah"),
                    array("Kode","Kategori","Uraian","Sat","Hrg Sat","Vol","Jumlah"),
                    array("Kode","Kategori","Uraian","Sat","Hrg Sat","Vol","Jumlah"),
                    array("Kode","Kategori","Uraian","Sat","Hrg Sat","Vol","Jumlah"),
         );

         $i = -1;
         $kolom1 = array("Kode","Kategori","Uraian","Sat","Hrg Sat","Koef","Vol","Jumlah");
         $lebar1 = array(10,40,65,10,20,10,15,20);
         $align1  = array("C","C","C","C","C","C","C","C");
         $align12 = array("C","L","L","C","C","R","R","R");
         $lebar_total = array(170,20);

         $kolom2 = array("Kode","Kategori","Uraian","Sat","Hrg Sat","Vol","Jumlah");
         $lebar2 = array(10,40,75,10,20,15,20);
         $align2 = array("C","L","L","C","C","C","C");
         $align22 = array("C","L","L","C","C","C","R");
         $lebar2 = array(10,40,75,10,20,15,20);

         $align_total = array("C","R");
         $lebar_total = array(170,20);

        foreach($budgetdasar as $bd){

            $pdf->AddPage();
            //Rect(float x, float y, float w, float h [, string style])
            $pdf->Rect(10, 10, 190, 10);
            $pdf->SetFont('Times','B','10');
            $kepanjangan = $bd["kepanjangan"];
            $posbeban = $bd["id"];
            
            //Image(string file [, float x [, float y [, float w [, float h [, string type [, mixed link]]]]]])
            $linklogo = base_url()."img/kop.png";
            $pdf->Image($linklogo,12,12,27,6);

            $pdf->Cell(30,5,"",0,0,"C");
            $pdf->Cell(140,10,$kepanjangan,0,0,'C');
            $pdf->Cell(25,10,"- Rev ".$rev,1,1,'C');

            $pdf->Cell(5,5,"",0,0,"C");
            $pdf->SetFont('Times','B','9');
            $pdf->Cell(190,5,$proyek,1,1,'C');


            //headkolom
            $idkolom = $bd["idkolom"];
            if($idkolom=="1"){

                $kolom = $kolom1;
                $lebar = $lebar1;
                $align = $align1;
                $alignitem = $align12;

            }else{

                $kolom = $kolom2;
                $lebar = $lebar2;
                $align = $align2;
                $alignitem = $align22;

            }

            array_shift($kolom);
            array_unshift($kolom,$posbeban);

            $pdf->SetFont('Times','B','8');
            $pdf->SetWidths($lebar);
            $pdf->SetHeight(5);
            $pdf->SetAligns($align);
            $pdf->Cell(5,5,"",0,0,"C");
            $pdf->Row($kolom);

            $pdf->SetFont('Times','','8');
            $detail = daftarPos($temp_id,$posbeban);
            foreach($detail as $d){
                $row = [];

                $row[] = $d->kode;
                $row[] = $d->kategori;
                $row[] = $d->uraian;
                $row[] = $d->satuan;
                $row[] = convMoneyCustom($d->hargasatuan,0);
                if($posbeban=="1" || $posbeban=="3"){
                    $row[] = $d->k_f;
                }
                
                $row[] = $d->vol;
                $row[] = convMoneyCustom($d->total,0);
                $pdf->SetAligns($alignitem);
                $pdf->Cell(5,5,"",0,0,"C");
                $pdf->Row($row);
            }

            $posbeban_rapp      =  hitungTotalDetail("O",$temp_id,$posbeban);
            $pdf->SetWidths($lebar_total);
            $pdf->SetAligns($align_total);

            $pdf->Cell(5,5,"",0,0,"C");
            $pdf->SetFont('Times','B','8');
            $pdf->Row(array("TOTAL",convMoneyCustom($posbeban_rapp,0)));

            




            
        }
        
    $no = 0;
  //  $pdf->Output();

    $separator = md5(time());

// carriage return type (we use a PHP end of line constant)
    $eol = PHP_EOL;

    // attachment name
    $filename = $record["nobukti"]."pdf";//test.pdf";

    // encode data (puts attachment in proper format)
   // $pdfdoc = $pdf->Output("", "S");
    $file = date("YmdHis");
    $path_to_pdf = "lampiranpdf/$file.pdf";
    $pdf->Output( $path_to_pdf , "F");

   // $attachment = chunk_split(base64_encode($pdfdoc));



    //muilai email
    $mail = $CI->phpmailer->load();

    $subject = "Pengajuan Budgeting";

    $email_vars = array(
        "namaproyek" => $proyek,
        "rev" => "REV - ".$rev,
        "gambar" => base_url()."img/kop.png" ,
        "dibuatoleh" => $record["dibuatoleh"]
        );
   
    try {
        //Server settings
        $mail->SMTPDebug  = 0;//2; // Enable verbose debug output
        $mail->isSMTP();      // Set mailer to use SMTP
        $mail->Host       = 'smtp.gmail.com'; // Specify main and backup SMTP servers
        $mail->SMTPAuth   = true; // Enable SMTP authentication
        $mail->Username   = 'budgetingkhayo@gmail.com'; // SMTP username
        $mail->Password   = 'Kenzy2907'; // SMTP password
        $mail->SMTPSecure = 'tls'; // Enable TLS encryption, `ssl` also accepted
        $mail->Port       = 587; // TCP port to connect to

        //Recipients
        $mail->setFrom('budgetingkhayo@gmail.com', 'Pengajuan Budgeting | Khayo');
        $mail->addAddress("alfanumbara@gmail.com", "Owner"); // Add a recipient
        $mail->addAddress("khayo.aj@gmail.com", "Administrasi"); // Add a recipient
        $mail->addAddress("onysaptanugraha@gmail.com", "Owner"); // Add a recipient
        // $mail->addAddress("hunz_big@yahoo.com", "Owner Khayo Anandi Jaya"); // Add a recipient

        $mail->isHTML(true); // Set email format to HTML
        $mail->Subject = $subject;
      
        $body = file_get_contents('emailtemplate/registrasi.phtml');
        if (isset($email_vars)) {
            foreach ($email_vars as $k => $v) {
                $body = str_replace('{' . strtoupper($k) . '}', $v, $body);
            }
        }

        echo $body;

        $mail->Body = $body;
        //$mail->AddAttachment($attachment, $name = $filename,  $encoding = 'base64', $type = 'application/pdf');
        $mail->AddAttachment($path_to_pdf, $name = $filename,  $encoding = 'base64', $type = 'application/pdf');

     //   $mail->send();
        if(!$mail->Send()){
            return "error : ". $mail->ErrorInfo;
         }else{
            return "berhasil";
            //send to server
         }

        
    } catch (Exception $e) {
        return "error " . $mail->ErrorInfo;
    }
    //end email
   ?>


        