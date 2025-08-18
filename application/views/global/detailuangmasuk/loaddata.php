<?php 
//cek Saldo Awal/ A
$idlevel = $this->session->userdata("idlevel");
$iduser = $this->input->post("iduser");
$infodivisi = infodivisi($iduser);

if($mode=="awal"){
//   echo "ini idlevel $idlevel";
   $akunshow = akunshowMotoris();
  // print_r($akunshow);
   $idakun   = $akunshow[0]["id"];
}

$divisi = "";//$infodivisi["name"];
//echo "ini idakun $idakun";


        if($bulan==""){
            $bl = date("m");
            $th = date("Y");
        }else{
            $conv = explode("-",$bulan);
            $th   = $conv[0];
            $bl   = $conv[1];
        }

$show  = infoAkunMotoris($idakun,$iduser,$bl,$th);

echo $show;
$tampilkolom = $master["tampilkolom"];
$idtabel     = $master["idTabel"];

$tabel = tabeldetail3($tampilkolom,$idtabel);
echo $tabel;
 // $show   .= tabeldetail3($tampilkolom,$idtabel,$idtotalkredit,$idtotaldebet);
?>

<input type='hidden' value="<?php echo $idakun ?>" id="idakun">

