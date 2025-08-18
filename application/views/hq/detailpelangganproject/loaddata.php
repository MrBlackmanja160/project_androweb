<?php 
//cek Saldo Awal/ A
$idlevel = $this->session->userdata("idlevel");
$iddivisi = $this->session->userdata("iddivisi");
$infodivisi = infodivisi($iddivisi);
if($mode=="awal"){
//   echo "ini idlevel $idlevel";
$pelangganShow = pelangganShow_ar();
// print_r($akunshow);
 $idpelanggan   = $pelangganShow[0]["id"];
}else{
   $idpelanggan = $this->input->post("idpelanggan");

}

// echo "ini adalah idpelangan $idpelanggan";

$divisi = $infodivisi["name"];
// echo "ini idakun $divisi";
$show  = infopelanggan($idpelanggan,$iddivisi);

echo $show;


$temp_id_tabel = $master["temp_id_tabel"];
$tampilkolom = showTampilKolom($temp_id_tabel,"tabel");
  
$idtabel     = $master["idTabel"];

$tabel = tabeldetail3_ar($tampilkolom,$idtabel);
echo $tabel;
 // $show   .= tabeldetail3($tampilkolom,$idtabel,$idtotalkredit,$idtotaldebet);
?>

<input type='hidden' value="<?php echo $idpelanggan ?>" id="idpelanggan">




