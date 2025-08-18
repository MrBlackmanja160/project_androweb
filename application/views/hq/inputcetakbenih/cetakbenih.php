<?php
$CI = &get_instance();
$CI->load->library('fpdf');
require 'mc_table.php';
class PDF extends PDF_MC_Table
{

    public $datamaster;
    public $conf;
    public $angle = 0;

    public function setData($datamaster)
    {
        $this->datamaster = $datamaster;
    }

    public function SetCellMargin($margin)
    {
        // Set cell margin
        $this->cMargin = $margin;
    }

    public function Rotate($angle, $x = -1, $y = -1)
    {
        if ($x == -1) {
            $x = $this->x;
        }

        if ($y == -1) {
            $y = $this->y;
        }

        if ($this->angle != 0) {
            $this->_out('Q');
        }

        $this->angle = $angle;
        if ($angle != 0) {
            $angle *= M_PI / 180;
            $c = cos($angle);
            $s = sin($angle);
            $cx = $x * $this->k;
            $cy = ($this->h - $y) * $this->k;
            $this->_out(sprintf('q %.5F %.5F %.5F %.5F %.2F %.2F cm 1 0 0 1 %.2F %.2F cm', $c, $s, -$s, $c, $cx, $cy, -$cx, -$cy));
        }
    }

    public function Watermark($text)
    {
        //Put the watermark

        $this->SetFont('Arial', 'B', 50);
        $this->SetTextColor(255, 192, 203);
        $this->RotatedText(50, 65, $text, 5);
    }

    public function RoundedRect($x, $y, $w, $h, $r, $style = '')
    {
        $k = $this->k;
        $hp = $this->h;
        if ($style == 'F') {
            $op = 'f';
        } elseif ($style == 'FD' || $style == 'DF') {
            $op = 'B';
        } else {
            $op = 'S';
        }

        $MyArc = 4 / 3 * (sqrt(2) - 1);
        $this->_out(sprintf('%.2F %.2F m', ($x + $r) * $k, ($hp - $y) * $k));
        $xc = $x + $w - $r;
        $yc = $y + $r;
        $this->_out(sprintf('%.2F %.2F l', $xc * $k, ($hp - $y) * $k));

        $this->_Arc($xc + $r * $MyArc, $yc - $r, $xc + $r, $yc - $r * $MyArc, $xc + $r, $yc);
        $xc = $x + $w - $r;
        $yc = $y + $h - $r;
        $this->_out(sprintf('%.2F %.2F l', ($x + $w) * $k, ($hp - $yc) * $k));
        $this->_Arc($xc + $r, $yc + $r * $MyArc, $xc + $r * $MyArc, $yc + $r, $xc, $yc + $r);
        $xc = $x + $r;
        $yc = $y + $h - $r;
        $this->_out(sprintf('%.2F %.2F l', $xc * $k, ($hp - ($y + $h)) * $k));
        $this->_Arc($xc - $r * $MyArc, $yc + $r, $xc - $r, $yc + $r * $MyArc, $xc - $r, $yc);
        $xc = $x + $r;
        $yc = $y + $r;
        $this->_out(sprintf('%.2F %.2F l', ($x) * $k, ($hp - $yc) * $k));
        $this->_Arc($xc - $r, $yc - $r * $MyArc, $xc - $r * $MyArc, $yc - $r, $xc, $yc - $r);
        $this->_out($op);
    }

    public function _Arc($x1, $y1, $x2, $y2, $x3, $y3)
    {
        $h = $this->h;
        $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c ', $x1 * $this->k, ($h - $y1) * $this->k,
            $x2 * $this->k, ($h - $y2) * $this->k, $x3 * $this->k, ($h - $y3) * $this->k));
    }

    public function SetDash($black = null, $white = null)
    {
        if ($black !== null) {
            $s = sprintf('[%.3F %.3F] 0 d', $black * $this->k, $white * $this->k);
        } else {
            $s = '[] 0 d';
        }

        $this->_out($s);
    }

    public function RotatedText($x, $y, $txt, $angle)
    {
        //Text rotated around its origin
        $this->Rotate($angle, $x, $y);
        $this->Text($x, $y, $txt);
        $this->Rotate(0);
    }

    function Justify($text, $w, $h)
{
    $tab_paragraphe = explode("\n", $text);
    $nb_paragraphe = count($tab_paragraphe);
    $j = 0;

    while ($j<$nb_paragraphe) {

        $paragraphe = $tab_paragraphe[$j];
        $tab_mot = explode(' ', $paragraphe);
        $nb_mot = count($tab_mot);

        // Handle strings longer than paragraph width
        $tab_mot2 = array();
        $k = 0;
        $l = 0;
        while ($k<$nb_mot) {

            $len_mot = strlen ($tab_mot[$k]);
            if ($len_mot<($w-5) )
            {
                $tab_mot2[$l] = $tab_mot[$k];
                $l++;    
            } else {
                $m=0;
                $chaine_lettre='';
                while ($m<$len_mot) {

                    $lettre = substr($tab_mot[$k], $m, 1);
                    $len_chaine_lettre = $this->GetStringWidth($chaine_lettre.$lettre);

                    if ($len_chaine_lettre>($w-7)) {
                        $tab_mot2[$l] = $chaine_lettre . '-';
                        $chaine_lettre = $lettre;
                        $l++;
                    } else {
                        $chaine_lettre .= $lettre;
                    }
                    $m++;
                }
                if ($chaine_lettre) {
                    $tab_mot2[$l] = $chaine_lettre;
                    $l++;
                }

            }
            $k++;
        }

        // Justified lines
        $nb_mot = count($tab_mot2);
        $i=0;
        $ligne = '';
        while ($i<$nb_mot) {

            $mot = $tab_mot2[$i];
            $len_ligne = $this->GetStringWidth($ligne . ' ' . $mot);

            if ($len_ligne>($w-5)) {

                $len_ligne = $this->GetStringWidth($ligne);
                $nb_carac = strlen ($ligne);
                $ecart = (($w-2) - $len_ligne) / $nb_carac;
                $this->_out(sprintf('BT %.3F Tc ET',$ecart*$this->k));
                $this->MultiCell($w,$h,$ligne);
                $ligne = $mot;

            } else {

                if ($ligne)
                {
                    $ligne .= ' ' . $mot;
                } else {
                    $ligne = $mot;
                }

            }
            $i++;
        }

        // Last line
        $this->_out('BT 0 Tc ET');
        $this->MultiCell($w,$h,$ligne);
        $j++;
    }
}

function CellFit($w, $h=0, $txt='', $border=0, $ln=0, $align='', $fill=false, $link='', $scale=false, $force=true)
    {
        //Get string width
        $str_width=$this->GetStringWidth($txt);

        //Calculate ratio to fit cell
        if($w==0)
            $w = $this->w-$this->rMargin-$this->x;
        if($str_width!=0){
            $ratio = ($w-$this->cMargin*2)/$str_width;
        }else{
            $ratio = 1;//($w-$this->cMargin*2)/$str_width;
            // $ratio = ($w-$this->cMargin*2)/$str_width;
        }
        

        $fit = ($ratio < 1 || ($ratio > 1 && $force));
        if ($fit)
        {
            if ($scale)
            {
                //Calculate horizontal scaling
                $horiz_scale=$ratio*100.0;
                //Set horizontal scaling
                $this->_out(sprintf('BT %.2F Tz ET',$horiz_scale));
            }
            else
            {
                //Calculate character spacing in points
                $char_space=($w-$this->cMargin*2-$str_width)/max(strlen($txt)-1,1)*$this->k;
                //Set character spacing
                $this->_out(sprintf('BT %.2F Tc ET',$char_space));
            }
            //Override user alignment (since text will fill up cell)
            $align='';
        }

        //Pass on to Cell method
        $this->Cell($w,$h,$txt,$border,$ln,$align,$fill,$link);

        //Reset character spacing/horizontal scaling
        if ($fit)
            $this->_out('BT '.($scale ? '100 Tz' : '0 Tc').' ET');
    }

    //Cell with horizontal scaling only if necessary
    function CellFitScale($w, $h=0, $txt='', $border=0, $ln=0, $align='', $fill=false, $link='')
    {
        $this->CellFit($w,$h,$txt,$border,$ln,$align,$fill,$link,true,false);
    }

    //Cell with horizontal scaling always
    function CellFitScaleForce($w, $h=0, $txt='', $border=0, $ln=0, $align='', $fill=false, $link='')
    {
        $this->CellFit($w,$h,$txt,$border,$ln,$align,$fill,$link,true,true);
    }

    //Cell with character spacing only if necessary
    function CellFitSpace($w, $h=0, $txt='', $border=0, $ln=0, $align='', $fill=false, $link='')
    {
        $this->CellFit($w,$h,$txt,$border,$ln,$align,$fill,$link,false,false);
    }

    //Cell with character spacing always
    function CellFitSpaceForce($w, $h=0, $txt='', $border=0, $ln=0, $align='', $fill=false, $link='')
    {
        //Same as calling CellFit directly
        $this->CellFit($w,$h,$txt,$border,$ln,$align,$fill,$link,false,true);
    }

}

$page_height = getLayout("page_height", $idcetak, "ukuran");
$page_width = getLayout("page_width", $idcetak, "ukuran");

$pdf = new PDF('P', 'mm', array($page_height, $page_width));
$pdf->setCellMargin(0);
// $pdf->cMargin = 0;

$pdf->AliasNbPages();
$pdf->isFinished = false;

$datamaster = $record;
$pdf->setData($datamaster);

//SetMargins(float left, float top [, float right])
$margin_left = getLayout("margin_left", $idcetak, "ukuran");
$margin_top = getLayout("margin_top", $idcetak, "ukuran");
$margin_right = getLayout("margin_right", $idcetak, "ukuran");

// $pdf->SetMargins($margin_left, $margin_top, $margin_right);

// $pdf->SetAutoPageBreak(true,35);
$pdf->AddPage();

// $pdf->SetFont('Arial','','8');
// $pdf->Cell(10,10,"Yang pertama",1,0,"L");

$label_page_width = getLayout("label_page_width", $idcetak, "ukuran");
$label_page_height = getLayout("label_page_height", $idcetak, "ukuran");
$label_padding_left = getLayout("label_padding_left", $idcetak, "ukuran");
$label_padding_top = getLayout("label_padding_top", $idcetak, "ukuran");
$content_width = getLayout("content_width", $idcetak, "ukuran");
$content_height = getLayout("content_height", $idcetak, "ukuran");

$jumlah_baris = intval(getLayout("jumlah_baris", $idcetak, "ukuran"));
$jumlah_kolom = intval(getLayout("jumlah_kolom", $idcetak, "ukuran"));

//Rect(float x, float y, float w, float h [, string style])

//add font

$pdf->AddFont("SWZ721BC", "", "SWZ721BC.php");
$pdf->AddFont("ebrima", "", "ebrima.php");
$pdf->AddFont("MyriadPro-Bold", "", "MyriadPro-Bold.php");
$pdf->AddFont("SWZ721C", "", "SWZ721C.php");
// $pdf->SetFont('SWZ721BC','','8');
//$pdf->SetFillColor(R,G,B)

$showgaris = 0;
$jarakbarisisian = 0.998;

$contents = $this->db->query("select a.*,b.nama as jenis,c.nama as font,d.kode as align from m_layout a
                                        left join m_jeniscetak b on a.idjenis=b.id
                                        left join m_font c on a.idfont=c.id
                                        left join dev_align d on a.id_align=d.id
                                        where a.isdeleted=0 and a.yttampil = 1 and temp_id=$temp_idcetak")->result_array();
foreach ($contents as $c) {
    $ybefore = 0;
    $ybefore_rounded = 0;
    $ybefore_textkoordinat = 0;
    $ybefore_gambar = 0;
    $ybefore_datagambar = 0;
    $ybefore_shapekotak = 0;
    $ybefore_verticaltext = 0;

    $id = $c["id"];

    for ($i = 0; $i < $jumlah_baris; $i++) {
        $content = $this->db->query("select a.*,b.nama as jenis,c.nama as font,d.kode as align from m_layout a
                                            left join m_jeniscetak b on a.idjenis=b.id
                                            left join m_font c on a.idfont=c.id
                                            left join dev_align d on a.id_align=d.id

                                            where a.isdeleted=0 and a.id='$id'")->result_array();
        foreach ($content as $s) {
            $jenis = $s["jenis"];
            $linewidth = $s["linewidth"];
           
            $lebar = $s["ukuran"];
            $tinggi = $s["tinggi"];
            $rounded = $s["rounded"];
            $padding_top = $s["padding_top"];
            $font = $s["font"];
            $bold = "";
            if($font=="ArialBold"){
                $font = "Arial";
                $bold = "B";
            }
            $font_size = $s["font_size"];
            $label = $s["label"];
            $align = $s["align"];
            $kolom_data = $s["kolom_data"];
            $label_belakang = $s["label_belakang"];
            $yttanggal = $s["yttanggal"];

            $groupbawahalamat = $s["groupbawahalamat"];

            $x = $s["x"];
            $y = $s["y"]; 
            
            $nokelompokbaris2 = $record["nokelompokbaris2"];
            if($groupbawahalamat==1 && $nokelompokbaris2!=""){
                $y = $s["y"] + $jarakbarisisian + $tinggi; 
            }

            $produsenbarisdua = $record["produsenbarisdua"];


            if ($jenis == "square") {
                $ynow = ($i == 0) ? $ybefore + $y : $ybefore;
                $ybefore = $ynow + $label_page_height;
                $pdf->SetLineWidth($linewidth);
                $pdf->Rect($x, $ynow, $lebar, $tinggi);
            } elseif ($jenis == "square_rounded") {
                $ynow_rounded = ($i == 0) ? $ybefore_rounded + $y : $ybefore_rounded;
                $ybefore_rounded = $ynow_rounded + $label_page_height;
                $pdf->SetLineWidth($linewidth);
                $pdf->RoundedRect($x, $ynow_rounded, $lebar, $tinggi, $rounded);
                // $pdf->Rect($x,$ynow_rounded,$lebar,$tinggi);

            } elseif ($jenis == "text_koordinat") {
                $ynow_textkoordinat = ($i == 0) ? $ybefore_textkoordinat + $y : $ybefore_textkoordinat;
                $ybefore_textkoordinat = $ynow_textkoordinat + $label_page_height;
                $pdf->SetFont("$font", "$bold", "$font_size");
                $pdf->SetLineWidth(0, 1);
                $pdf->SetXY($x, $ynow_textkoordinat);
                $pdf->Cell($lebar, $tinggi, "", $showgaris, 0, $align);

                $pdf->SetXY($x - 0.2, $ynow_textkoordinat + 0.3);
                if ($align == "FJ") {
                    // echo "$label masuk sini";
                    $pdf->Justify($label, $lebar, $tinggi);
                    // $pdf->Justify($label, 20, $tinggi);
                } else {
                    $pdf->Cell($lebar, $tinggi, $label, 0, 0, $align);
                }

            } elseif ($jenis == "data_koordinat") {
                $ynow_textkoordinat = ($i == 0) ? $ybefore_textkoordinat + $y : $ybefore_textkoordinat;
                $ybefore_textkoordinat = $ynow_textkoordinat + $label_page_height;
                $pdf->SetFont("$font", "$bold", "$font_size");
                $pdf->SetLineWidth(0, 1);
                $pdf->SetXY($x, $ynow_textkoordinat);

                if($kolom_data=="keteranganbenih"){
                      
                }else{
                    $pdf->Cell($lebar, $tinggi, "", $showgaris, 0, $align);
                }

                

                $pdf->SetXY($x - 0.2, $ynow_textkoordinat + 0.3);
                //tglX2Indonesia($dt->tglinvoice);
                if($label_belakang!=""){
                    $datakolom = $record["$kolom_data"]." ".$label_belakang;
                }elseif($yttanggal=="1"){
                    // $datakolom = tglX2Indonesia($record["$kolom_data"],1);
                    $datakolom = strtoupper(tglX2Indonesia($record["$kolom_data"],1));
                }else{
                    $datakolom = $record["$kolom_data"];
                }
                
                if ($align == "FJ") {
                    $pdf->Justify($datakolom, $lebar, $tinggi);
                } else {

                    if($kolom_data=="keteranganbenih" && $datakolom=="Diuji ulang"){
                        $pdf->SetFont("Arial", "", "5");

                        if($nokelompokbaris2!=""){
                            $kurangiY = 0; 
                        }else{
                            $kurangiY = $jarakbarisisian+$tinggi-0.2;
                        }

                        $pdf->SetXY($x - 0.2, $ynow_textkoordinat - 1.6 - $kurangiY);
                        // $pdf->Cell($lebar, $tinggi, $datakolom, 0, 0, "C");
                        //CellFitSpaceForce($w, $h=0, $txt='', $border=0, $ln=0, $align='', $fill=false, $link='')
                        $pdf->CellFitScale($lebar,$tinggi,$datakolom,0,0,"C");
                        // $pdf->CellFitScale(0,10,$txt_short,1,1);
                        //produsen
                        $pdf->SetXY($x - 0.2, $ynow_textkoordinat +0.5 - $kurangiY);
                        $pdf->SetFont("Arial", "B", "5");
                        // $pdf->Cell($lebar, $tinggi, $record["produsen"], 0, 0, "C");
                        $pdf->CellFitScale($lebar,$tinggi,$record["produsenujiulang"],0,0,"C");
                        //alamat
                        $pdf->SetFont("Arial", "", "5");
                        $pdf->SetXY($x - 0.2, $ynow_textkoordinat+ 2.3 - $kurangiY);
                        $pdf->MultiCell($lebar, $tinggi, $record["alamatujiulang"],0, "C");

                    }elseif($kolom_data=="produsen" && $produsenbarisdua!=""){
                        // $pdf->Cell($lebar, $tinggi, "duabaris", 0, 0, $align);
                    }else{
                        // $pdf->Cell($lebar, $tinggi, $datakolom, 0, 0, $align);
                        $pdf->CellFitScale($lebar,$tinggi,$datakolom,0,0,$align);
                    }
                    
                }

                if($kolom_data=="nokelompok" && $nokelompokbaris2!=""){
                    $kelompok2 = $record["nokelompokbaris2"];
                    $pdf->SetXY($x - 0.2, $ynow_textkoordinat + 0.3 + $jarakbarisisian + $tinggi);
                    // $pdf->Cell($lebar, $tinggi, $kelompok2, 0, 0, $align);
                    $pdf->CellFitScale($lebar,$tinggi,$kelompok2,0,0,$align);

                }

                



            } elseif ($jenis == "data_koordinat_multicell") {
                $ynow_textkoordinat = ($i == 0) ? $ybefore_textkoordinat + $y : $ybefore_textkoordinat;
                $ybefore_textkoordinat = $ynow_textkoordinat + $label_page_height;
                $pdf->SetFont("$font", "$bold", "$font_size");
                // $pdf->SetLineWidth(0,1);
                $pdf->SetXY($x, $ynow_textkoordinat);
                $pdf->Cell($lebar, $tinggi, "", $showgaris, 0, $align);

                $pdf->SetXY($x - 0.2, $ynow_textkoordinat + 0.3);

                if($label_belakang!=""){
                    $datakolom = $record["$kolom_data"]." ".$label_belakang;
                }elseif($yttanggal=="1"){
                    // $datakolom = tglX2Indonesia($record["$kolom_data"],1);
                    $datakolom = strtoupper(tglX2Indonesia($record["$kolom_data"],1));
                }else{
                    $datakolom = $record["$kolom_data"];
                }
                
                $pdf->MultiCell($lebar, $tinggi, $datakolom, 0, $align);

            } elseif ($jenis == "gambar") {
                $ynow_gambar = ($i == 0) ? $ybefore_gambar + $y : $ybefore_gambar;
                $ybefore_gambar = $ynow_gambar + $label_page_height;
                /*
                $logo = base_url().'img/logo/logo.png';
                $pdf->Image($logo,10,10,20);

                 */
                $gambar = base_url() . "img/" . $label;
                //Image(string file [, float x [, float y [, float w [, float h [, string type [, mixed link]]]]]])
                $pdf->Image($gambar, $x, $ynow_gambar, $lebar, $tinggi);

            }elseif ($jenis == "data_gambar") {
                // echo "disini";

                $ynow_datagambar = ($i == 0) ? $ybefore_datagambar + $y : $ybefore_datagambar;
                $ybefore_datagambar = $ynow_datagambar + $label_page_height;
              
                $datakolom = $record["$kolom_data"];
                $gambar = base_url() . "img/buatqrcode/" . $datakolom;
                //Image(string file [, float x [, float y [, float w [, float h [, string type [, mixed link]]]]]])
                $ytqrcode = $record["ytqrcode"];
                if($ytqrcode=="1"){
                    $pdf->Image($gambar, $x, $ynow_datagambar, $lebar, $tinggi);
                }
                

            }elseif ($jenis == "shape_kotak") {
                // echo "disini bro";
                $ynow_shapekotak = ($i == 0) ? $ybefore_shapekotak + $y : $ybefore_shapekotak;
                $ybefore_shapekotak = $ynow_shapekotak + $label_page_height;

                // $pdf->SetFillColor(50,33,32);
                // $pdf->SetFillColor(182,194,201);
                // $pdf->SetDrawColor(182,194,201);

                $pdf->SetFillColor(255, 255, 255);
                $pdf->SetLineWidth(0);
                $pdf->Rect($x,$ynow_shapekotak,$lebar,$tinggi,"F");

            }elseif ($jenis == "vertical_text") {
                // echo "disini bro";
                $ynow_verticaltext = ($i == 0) ? $ybefore_verticaltext + $y : $ybefore_verticaltext;
                $ybefore_verticaltext = $ynow_verticaltext + $label_page_height;

                $pdf->SetFont("$font", "$bold", "$font_size");
                $pdf->RotatedText($x,$ynow_verticaltext,$label,90);
              

            }

            $xbefore = 0;
            $xbefore_rounded = 0;
            $xbefore_textkoordinat = 0;
            $xbefore_gambar = 0;
            $xbefore_datagambar = 0;
            $xbefore_shapekotak = 0;
            $xbefore_verticaltext = 0;
            for ($j = 0; $j < $jumlah_kolom; $j++) {

                if ($jenis == "square") {
                    $xnow = ($j == 0) ? $xbefore + $x : $xbefore;
                    $xbefore = $xnow + $label_page_width;
                    $pdf->SetLineWidth($linewidth);
                    $pdf->Rect($xnow, $ynow, $lebar, $tinggi);
                } elseif ($jenis == "square_rounded") {
                    $xnow_rounded = ($j == 0) ? $xbefore_rounded + $x : $xbefore_rounded;
                    $xbefore_rounded = $xnow_rounded + $label_page_width;

                    $pdf->SetLineWidth($linewidth);
                    $pdf->RoundedRect($xnow_rounded, $ynow_rounded, $lebar, $tinggi, $rounded);
                    // $pdf->Rect($xnow_rounded,$ynow_rounded,$lebar,$tinggi);

                } elseif ($jenis == "text_koordinat") {
                    $xnow_textkoordinat = ($j == 0) ? $xbefore_textkoordinat + $x : $xbefore_textkoordinat;
                    $xbefore_textkoordinat = $xnow_textkoordinat + $label_page_width;
                    $pdf->SetFont("$font", "$bold", "$font_size");
                    $pdf->SetLineWidth(0, 1);
                    $pdf->SetXY($xnow_textkoordinat, $ynow_textkoordinat);
                    $pdf->Cell($lebar, $tinggi, "", $showgaris, 0, $align);

                    $pdf->SetXY($xnow_textkoordinat - 0.2, $ynow_textkoordinat + 0.3);

                    if ($align == "FJ") {
                        $pdf->Justify($label, $lebar, $tinggi);

                    } else {
                        $pdf->Cell($lebar, $tinggi, $label, 0, 0, $align);
                    }

                } elseif ($jenis == "data_koordinat") {
                    $xnow_textkoordinat = ($j == 0) ? $xbefore_textkoordinat + $x : $xbefore_textkoordinat;
                    $xbefore_textkoordinat = $xnow_textkoordinat + $label_page_width;
                    $pdf->SetFont("$font", "$bold", "$font_size");
                    $pdf->SetLineWidth(0, 1);
                    $pdf->SetXY($xnow_textkoordinat, $ynow_textkoordinat);
                    $pdf->Cell($lebar, $tinggi, "", $showgaris, 0, $align);

                    $pdf->SetXY($xnow_textkoordinat - 0.2, $ynow_textkoordinat + 0.3);
                    

                    if($label_belakang!=""){
                        $datakolom = $record["$kolom_data"]." ".$label_belakang;
                    }elseif($yttanggal=="1"){
                        $datakolom = strtoupper(tglX2Indonesia($record["$kolom_data"],1));
                    }else{
                        $datakolom = $record["$kolom_data"];
                    }

                    if ($align == "FJ") {
                        $pdf->Justify($datakolom, $lebar, $tinggi);
                    } else {
                        if($kolom_data=="keteranganbenih" && $datakolom=="Diuji ulang"){

                            if($nokelompokbaris2!=""){
                                $kurangiY = 0; 
                            }else{
                                $kurangiY = $jarakbarisisian+$tinggi-0.2;
                            }

                            $pdf->SetFont("Arial", "", "5");
                            $pdf->SetXY($xnow_textkoordinat - 0.2, $ynow_textkoordinat - 1.6 - $kurangiY);
                            // $pdf->Cell($lebar, $tinggi, $datakolom, 0, 0, "C");
                            $pdf->CellFitScale($lebar,$tinggi,$datakolom,0,0,"C");
                            //produsen
                            $pdf->SetXY($xnow_textkoordinat - 0.2, $ynow_textkoordinat +0.5  - $kurangiY);
                            $pdf->SetFont("Arial", "B", "5");
                            // $pdf->Cell($lebar, $tinggi, $record["produsen"], 0, 0, "C");
                            $pdf->CellFitScale($lebar,$tinggi,$record["produsenujiulang"],0,0,"C");
                            //alamat
                            $pdf->SetFont("Arial", "", "5");
                            $pdf->SetXY($xnow_textkoordinat - 0.2, $ynow_textkoordinat+ 2.3  - $kurangiY);
                            $pdf->MultiCell($lebar, $tinggi, $record["alamatujiulang"], 0, "C");
    
                        }elseif($kolom_data=="produsen" && $produsenbarisdua!=""){
                            $tinggiY = $tinggi/3;
                            $fontSizeY = $font_size/2;
                            $pdf->SetFont("$font", "$bold", "$fontSizeY");
                            // $pdf->Cell($lebar, $tinggiY, $datakolom, 0, 0, $align);
                            $pdf->CellFitScale($lebar,$tinggi,$datakolom,0,0,$align);

                            $pdf->SetXY($xnow_textkoordinat - 0.2, $ynow_textkoordinat + 0.3 + ($tinggiY*2) );
                            // $pdf->Cell($lebar, $tinggiY, $record["produsenbarisdua"], 0, 0, $align);
                            $pdf->CellFitScale($lebar,$tinggi,$record["produsenbarisdua"],0,0,$align);


                        }else{
                            // $pdf->Cell($lebar, $tinggi, $datakolom, 0, 0, $align);
                            $pdf->CellFitScale($lebar,$tinggi,$datakolom,0,0,$align);
                        }

                        // $pdf->Cell($lebar, $tinggi, $datakolom, 0, 0, $align);
                    }


                    if($kolom_data=="nokelompok" && $nokelompokbaris2!=""){
                        $kelompok2 = $record["nokelompokbaris2"];
                        $pdf->SetXY($xnow_textkoordinat - 0.2, $ynow_textkoordinat + 0.3 + $jarakbarisisian + $tinggi);
                        // $pdf->Cell($lebar, $tinggi, $kelompok2, 0, 0, $align);
                        $pdf->CellFitScale($lebar,$tinggi,$kelompok2,0,0,$align);
    
                    }

                } elseif ($jenis == "data_koordinat_multicell") {
                    $xnow_textkoordinat = ($j == 0) ? $xbefore_textkoordinat + $x : $xbefore_textkoordinat;
                    $xbefore_textkoordinat = $xnow_textkoordinat + $label_page_width;
                    $pdf->SetFont("$font", "$bold", "$font_size");
                    $pdf->SetLineWidth(0, 1);
                    $pdf->SetXY($xnow_textkoordinat, $ynow_textkoordinat);
                    $pdf->Cell($lebar, $tinggi, "", $showgaris, 0, $align);
                    

                    $pdf->SetXY($xnow_textkoordinat - 0.2, $ynow_textkoordinat + 0.3);
                    if($label_belakang!=""){
                        $datakolom = $record["$kolom_data"]." ".$label_belakang;
                    }elseif($yttanggal=="1"){
                        // $datakolom = tglX2Indonesia($record["$kolom_data"],1);
                        $datakolom = strtoupper(tglX2Indonesia($record["$kolom_data"],1));
                    }else{
                        $datakolom = $record["$kolom_data"];
                    }
                    $pdf->MultiCell($lebar, $tinggi, $datakolom, 0, $align);

                }elseif($jenis=="gambar"){
                    $xnow_gambar = ($j==0) ? $xbefore_gambar + $x : $xbefore_gambar;
                    $xbefore_gambar = $xnow_gambar + $label_page_width;
                    /*
                    $logo = base_url().'img/logo/logo.png';
                     $pdf->Image($logo,10,10,20);

                    */
                    $gambar = base_url()."img/".$label;
                    //Image(string file [, float x [, float y [, float w [, float h [, string type [, mixed link]]]]]])
                    $pdf->Image($gambar,$xnow_gambar,$ynow_gambar,$lebar,$tinggi);
                    
 
                }elseif($jenis=="data_gambar"){
                    $xnow_datagambar = ($j==0) ? $xbefore_datagambar + $x : $xbefore_datagambar;
                    $xbefore_datagambar = $xnow_datagambar + $label_page_width;
                   
                    $datakolom = $record["$kolom_data"];
                    $gambar = base_url() . "img/buatqrcode/" . $datakolom;
                    
                    $ytqrcode = $record["ytqrcode"];
                if($ytqrcode=="1"){
                    $pdf->Image($gambar,$xnow_datagambar,$ynow_datagambar,$lebar,$tinggi);
                }
                    
                    
 
                }elseif ($jenis == "shape_kotak") {
                    // echo "disini bro";
                    $xnow_shapekotak = ($j == 0) ? $xbefore_shapekotak + $x : $xbefore_shapekotak;
                    $xbefore_shapekotak = $xnow_shapekotak + $label_page_width;
    
                    // $pdf->SetFillColor(50,33,32);
                    // $pdf->SetFillColor(182,194,201);
                    // $pdf->SetDrawColor(182,194,201);
    
                    $pdf->SetFillColor(255, 255, 255);
                    $pdf->SetLineWidth(0);
                    $pdf->Rect($xnow_shapekotak,$ynow_shapekotak,$lebar,$tinggi,"F");
    
                }elseif($jenis=="vertical_text"){
                    $xnow_verticaltext = ($j==0) ? $xbefore_verticaltext + $x : $xbefore_verticaltext;
                    $xbefore_verticaltext = $xnow_verticaltext + $label_page_width;
                   
                    // $datakolom = $record["$kolom_data"];
                    // $gambar = base_url() . "img/buatqrcode/" . $datakolom;
                    
                    // $pdf->Image($gambar,$xnow_verticaltext,$ynow_verticaltext,$lebar,$tinggi);

                    // $pdf->SetFont("$font", "$bold", "$font_size");
                    $pdf->RotatedText($xnow_verticaltext,$ynow_verticaltext,$label,90);
                    
 
                }
            }
        }

    }

}

//buat garis luar 
// acuan nya dari X dan Y , Lebar 
// tinggi 

$xAcuan = 6.983;
$yAcuan = 42.195;
$lebar  = 6;
$tinggi = 6;

/*
$label_page_width = getLayout("label_page_width", $idcetak, "ukuran");
$label_page_height = getLayout("label_page_height", $idcetak, "ukuran");
$label_padding_left = getLayout("label_padding_left", $idcetak, "ukuran");
$label_padding_top = getLayout("label_padding_top", $idcetak, "ukuran");
$content_width = getLayout("content_width", $idcetak, "ukuran");
$content_height = getLayout("content_height", $idcetak, "ukuran");

*/

//margin_top dan margin_left sudah ada 
// $pdf->SetDrawColor(64, 64, 64);

// $pdf->Line($xhorisontal1,$yAcuan + $selisih ,$xhorisontal2,$yAcuan + $selisih);

for($u=0;$u<6;$u++){

    //tentukan nilai 
   
    $x = $xAcuan - ($lebar/2);
    $y = $yAcuan - ($tinggi/2);

    $selisih = ($label_page_height*$u);

    $xhorisontal1 = $x ;
    $xhorisontal2 = $x+$lebar ;

    $yvertikal1 = $y + $selisih;
    $yvertikal2 = $y+$tinggi + $selisih;

    if($u==0){
        $pdf->Line($xAcuan,$yvertikal1 -5,$xAcuan,$yvertikal2 - 40);
        $pdf->Line($xhorisontal1,$yAcuan + $selisih - 10 ,$xhorisontal2,$yAcuan + $selisih - 10);
        $pdf->Line($xhorisontal1,$yAcuan + $selisih - 20 ,$xhorisontal2,$yAcuan + $selisih - 20);
    }



    
    
    // Line(float x1, float y1, float x2, float y2)
    // horisontalnya dulu yang beda adalah X nya
    // vertical yang beda adalah Y nya 

    $pdf->Line($xhorisontal1,$yAcuan + $selisih ,$xhorisontal2,$yAcuan + $selisih);

    $pdf->Line($xAcuan,$yvertikal1,$xAcuan,$yvertikal2);

    for($k=0;$k<3;$k++){

        $selisihlebar = $label_page_width * $k;

        $pdf->Line($xhorisontal1 + $selisihlebar,$yAcuan + $selisih ,$xhorisontal2 + $selisihlebar,$yAcuan + $selisih);

        $pdf->Line($xAcuan+$selisihlebar,$yvertikal1,$xAcuan+$selisihlebar,$yvertikal2);

        if($k==2 && $u==0){
            $pdf->Line($xAcuan+$selisihlebar,$yvertikal1-5,$xAcuan+$selisihlebar,$yvertikal2-40);

            $pdf->Line($xhorisontal1 + $selisihlebar,$yAcuan + $selisih -10,$xhorisontal2 + $selisihlebar,$yAcuan + $selisih - 10);
            $pdf->Line($xhorisontal1 + $selisihlebar,$yAcuan + $selisih -20,$xhorisontal2 + $selisihlebar,$yAcuan + $selisih - 20);


        }


    }






}

$pdf->Output();
