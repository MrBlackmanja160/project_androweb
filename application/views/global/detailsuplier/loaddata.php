<?php 
//cek Saldo Awal/ A
$idlevel = $this->session->userdata("idlevel");
$iddivisi = $this->session->userdata("iddivisi");
$infodivisi = infodivisi($iddivisi);
if($mode=="awal"){
//   echo "ini idlevel $idlevel";
   $akunshow = akunshow($idlevel);
  // print_r($akunshow);
   $idakun   = $akunshow[0]["id"];
}else{
   $idakun = $this->input->post("idakun");

}

$divisi = $infodivisi["name"];
//echo "ini idakun $idakun";
$show  = infoAkun($idakun,$divisi);

echo $show;
$tampilkolom = $master["tampilkolom"];
$idtabel     = $master["idTabel"];

$tabel = tabeldetail3($tampilkolom,$idtabel);
echo $tabel;
 // $show   .= tabeldetail3($tampilkolom,$idtabel,$idtotalkredit,$idtotaldebet);
?>

<input type='hidden' value="<?php echo $idakun ?>" id="idakun">

