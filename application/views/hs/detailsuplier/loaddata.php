<?php 
//cek Saldo Awal/ A
$idlevel = $this->session->userdata("idlevel");
$iddivisi = $this->session->userdata("iddivisi");
$infodivisi = infodivisi($iddivisi);
if($mode=="awal"){
//   echo "ini idlevel $idlevel";
   $suplierShow = suplierShow("EXTERNAL");
  // print_r($suplierShow);
   $idsuplier   = $suplierShow[0]["id"];
}else{
   $idsuplier = $this->input->post("idsuplier");

}

$divisi = $infodivisi["name"];
//echo "ini idakun $idakun";
$show  = infoSuplier($idsuplier,$iddivisi);

echo $show;

$tampilkolom = $master["tampilkolom"];
$idtabel     = $master["idTabel"];

$tabel = tabeldetail3($tampilkolom,$idtabel);
echo $tabel;
 // $show   .= tabeldetail3($tampilkolom,$idtabel,$idtotalkredit,$idtotaldebet);
?>

<input type='hidden' value="<?php echo $idsuplier ?>" id="idsuplier">

