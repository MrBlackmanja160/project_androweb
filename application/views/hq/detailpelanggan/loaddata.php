<?php 
//cek Saldo Awal/ A
$idlevel = $this->session->userdata("idlevel");
$iddivisi = $this->session->userdata("iddivisi");
$infodivisi = infodivisi($iddivisi);
if($mode=="awal"){
//   echo "ini idlevel $idlevel";
$pelangganShow = pelangganShowBaru($iddivisi);
// print_r($akunshow);
 $idpelanggan   = ISSET($pelangganShow[0]["id"]) ? $pelangganShow[0]["id"] : "";

}else{
   $idpelanggan = $this->input->post("idpelanggan");

}

$divisi = $infodivisi["name"];
//echo "ini idakun $idakun";
$show  = infopelanggan($idpelanggan,$iddivisi);

echo $show;

$tampilkolom = $master["tampilkolom"];
$idtabel     = $master["idTabel"];

$tabel = tabeldetail3($tampilkolom,$idtabel);
echo $tabel;
 // $show   .= tabeldetail3($tampilkolom,$idtabel,$idtotalkredit,$idtotaldebet);
?>

<input type='hidden' value="<?php echo $idpelanggan ?>" id="idpelanggan">




