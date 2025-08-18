<?php 
//cek Saldo Awal/ A
$idlevel = $this->session->userdata("idlevel");
$iddivisi = $this->session->userdata("iddivisi");
$infodivisi = infodivisi($iddivisi);
if($mode=="awal"){
//   echo "ini idlevel $idlevel";
   $mekanikShow = itemMekanikShow();
  // print_r($akunshow);
   $idmekanik   = $mekanikShow[0]["id"];
}

$divisi = $infodivisi["name"];
//echo "ini idakun $idakun";


if($bulan==""){
   $bl = date("m");
   $th = date("Y");
}else{
   $conv = explode("-",$bulan);
   $th   = $conv[0];
   $bl   = $conv[1];
}




$show  = infoMekanik($idmekanik,$iddivisi,$bl,$th);


echo $show;
$tampilkolom = $master["tampilkolom"];
$idtabel     = $master["idTabel"];

$tabel = tabeldetail3($tampilkolom,$idtabel);
echo $tabel;
 // $show   .= tabeldetail3($tampilkolom,$idtabel,$idtotalkredit,$idtotaldebet);
?>

<input type='hidden' value="<?php echo $idmekanik ?>" id="idmekanik">

<script>
<?php
 $info = getInfoKitchen($idbarang);
 $kode = $info["kode"];
 $nama = $info["nama"];
 $judul = "$kode - $nama";
?>
document.title = "Saldo Barang <?php echo $judul; ?>";
</script>

