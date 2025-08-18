<?php
$CI = & get_instance();
$CI->load->library('fpdf');

class PDF_MC_Table extends FPDF
{
var $widths;
var $aligns;
var $height;
var $bolds;

function SetWidths($w)
{
    //Set the array of column widths
    $this->widths=$w;
}

function SetBolds($b)
{
    //Set the array of column idths
    $this->bolds=$b;
}

function SetHeight($h)
{
    //Set the array of column widths
    $this->height=$h;
}

function SetAligns($a)
{
    //Set the array of column alignments
    $this->aligns=$a;
}


function Row($data,$break,$border)
{
    //Calculate the height of the row

    $this->AddFont("Opensans","","opensans.php");
    $this->AddFont("OpensansB","","opensansb.php");
    $this->AddFont("OpensansSBI","","opensanssbi.php");


    $nb=0;
    for($i=0;$i<count($data);$i++)
        $nb=max($nb,$this->NbLines($this->widths[$i],$data[$i]));
    $h=$this->height*$nb;
    //Issue a page break first if needed
    $this->CheckPageBreak($h);
    //Draw the cells of the row
    for($i=0;$i<count($data);$i++)
    {
        $w = $this->widths[$i];
        $b = $this->bolds[$i];
        $a=isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';


        
        //Save the current position
        $x=$this->GetX();
        $y=$this->GetY();
        //Draw the border
        if($border){
            $this->Rect($x,$y,$w,$h);
        }

        if($b==1){
            $this->SetFont('OpensansB','','L');
        }else{
            $this->SetFont('Opensans','','L');
        }
      
        //Print the text

        $this->MultiCell($w,$this->height,$data[$i],0,$a);
        //Put the position to the right of the cell
        $this->SetXY($x+$w,$y);
    }
    //Go to the next line
    if($break){
        $this->AddPage();
    }else{
        $this->Ln($h);
    }
}

function CheckPageBreak($h)
{
    //If the height h would cause an overflow, add a new page immediately
    if($this->GetY()+$h>$this->PageBreakTrigger)
        $this->AddPage($this->CurOrientation);
}

function NbLines($w,$txt)
{
    //Computes the number of lines a MultiCell of width w will take
    $cw=&$this->CurrentFont['cw'];
    if($w==0)
        $w=$this->w-$this->rMargin-$this->x;
    $wmax=($w-2*$this->cMargin)*1000/$this->FontSize;
    $s=str_replace("\r",'',$txt);
    $nb=strlen($s);
    if($nb>0 and $s[$nb-1]=="\n")
        $nb--;
    $sep=-1;
    $i=0;
    $j=0;
    $l=0;
    $nl=1;
    while($i<$nb)
    {
        $c=$s[$i];
        if($c=="\n")
        {
            $i++;
            $sep=-1;
            $j=$i;
            $l=0;
            $nl++;
            continue;
        }
        if($c==' ')
            $sep=$i;
        $l+=$cw[$c];
        if($l>$wmax)
        {
            if($sep==-1)
            {
                if($i==$j)
                    $i++;
            }
            else
                $i=$sep+1;
            $sep=-1;
            $j=$i;
            $l=0;
            $nl++;
        }
        else
            $i++;
    }
    return $nl;
}
}
?>