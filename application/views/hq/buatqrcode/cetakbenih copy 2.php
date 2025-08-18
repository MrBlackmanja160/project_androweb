<?php
$CI = & get_instance();
$CI->load->library('fpdf');
require('mc_table.php');
class PDF extends PDF_MC_Table
{

public $datamaster;
public $conf;
var    $angle=0;

function setData($datamaster){
    $this->datamaster = $datamaster;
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
    //Put the watermark
  
        
    $this->SetFont('Arial','B',50);
    $this->SetTextColor(255,192,203);
    $this->RotatedText(50,65,$text,5);
}

function RoundedRect($x, $y, $w, $h, $r, $style = '')
    {
        $k = $this->k;
        $hp = $this->h;
        if($style=='F')
            $op='f';
        elseif($style=='FD' || $style=='DF')
            $op='B';
        else
            $op='S';
        $MyArc = 4/3 * (sqrt(2) - 1);
        $this->_out(sprintf('%.2F %.2F m',($x+$r)*$k,($hp-$y)*$k ));
        $xc = $x+$w-$r ;
        $yc = $y+$r;
        $this->_out(sprintf('%.2F %.2F l', $xc*$k,($hp-$y)*$k ));

        $this->_Arc($xc + $r*$MyArc, $yc - $r, $xc + $r, $yc - $r*$MyArc, $xc + $r, $yc);
        $xc = $x+$w-$r ;
        $yc = $y+$h-$r;
        $this->_out(sprintf('%.2F %.2F l',($x+$w)*$k,($hp-$yc)*$k));
        $this->_Arc($xc + $r, $yc + $r*$MyArc, $xc + $r*$MyArc, $yc + $r, $xc, $yc + $r);
        $xc = $x+$r ;
        $yc = $y+$h-$r;
        $this->_out(sprintf('%.2F %.2F l',$xc*$k,($hp-($y+$h))*$k));
        $this->_Arc($xc - $r*$MyArc, $yc + $r, $xc - $r, $yc + $r*$MyArc, $xc - $r, $yc);
        $xc = $x+$r ;
        $yc = $y+$r;
        $this->_out(sprintf('%.2F %.2F l',($x)*$k,($hp-$yc)*$k ));
        $this->_Arc($xc - $r, $yc - $r*$MyArc, $xc - $r*$MyArc, $yc - $r, $xc, $yc - $r);
        $this->_out($op);
    }

    function _Arc($x1, $y1, $x2, $y2, $x3, $y3)
    {
        $h = $this->h;
        $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c ', $x1*$this->k, ($h-$y1)*$this->k,
            $x2*$this->k, ($h-$y2)*$this->k, $x3*$this->k, ($h-$y3)*$this->k));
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

        $page_height = getLayout("page_height",$idcetak,"ukuran");
        $page_width  = getLayout("page_width",$idcetak,"ukuran");
       
        $pdf= new PDF('P','mm',array($page_height,$page_width));

        $pdf->AliasNbPages();
        $pdf->isFinished = false;

        $datamaster = $record;
        $pdf->setData($datamaster);

        //SetMargins(float left, float top [, float right])
        $margin_left  = getLayout("margin_left",$idcetak,"ukuran");
        $margin_top  = getLayout("margin_top",$idcetak,"ukuran");
        $margin_right  = getLayout("margin_right",$idcetak,"ukuran");

        $pdf->SetMargins($margin_left, $margin_top, $margin_right);

        // $pdf->SetAutoPageBreak(true,35);
        $pdf->AddPage();

        $label_page_width   = getLayout("label_page_width",$idcetak,"ukuran");
        $label_page_height   = getLayout("label_page_height",$idcetak,"ukuran");
        $label_padding_left = getLayout("label_padding_left",$idcetak,"ukuran");
        $label_padding_top  = getLayout("label_padding_top",$idcetak,"ukuran");
        $content_width      = getLayout("content_width",$idcetak,"ukuran");
        $content_height     = getLayout("content_height",$idcetak,"ukuran");

        //Rect(float x, float y, float w, float h [, string style])

        //add font 

        $pdf->AddFont("SWZ721BC","","SWZ721BC.php");
        $pdf->SetFont('SWZ721BC','','8');

        for($i = 0 ; $i < 5; $i++){
        //    //koordinat 
        //    $x = $margin_left ;
        //    $y = $margin_top + ($label_page_height * $i);

           //tampilkan data rect
           $square = $this->db->query("select a.* from m_layout a left join m_jeniscetak b on a.idjenis=b.id where b.nama='square'")->result_array();
           foreach($square as $s){
               $linewidth = $s["linewidth"];
               $pdf->SetLineWidth($linewidth);
               $x = $s["x"];
               $y = $s["y"];
               $lebar = $s["ukuran"];
               $tinggi = $s["tinggi"];

               $pdf->Rect($x,$y,$lebar,$tinggi);
           }
           

        //    $pdf->SetLineWidth(0.1);
        // //    //setting label sebelah kiri
        //    $pdf->Rect($x,$y,$label_page_width,$label_page_height);

        //    $x2 = $margin_left + $label_page_width;

        //    $pdf->SetLineWidth(0.1);
        // //    //setting label sebelah kanan
        //    $pdf->Rect($x2,$y,$label_page_width,$label_page_height);
          

        //    $x_2 = $x + $label_padding_left;
        //    $y_2 = $y + $label_padding_top;

        //    $pdf->SetLineWidth(0.6);
        // //    //setting content sebelah kiri
        //    $pdf->RoundedRect($x_2,$y_2,$content_width,$content_height,3);

        //    $x_22 = $x_2 + $label_page_width;

        //    $pdf->SetLineWidth(0.6);
        // //    //setting content sebelah kanan
        //    $pdf->RoundedRect($x_22,$y_2,$content_width,$content_height,3);
           

        }

      
        
        
        $pdf->Output();

        
      
       
        ?>