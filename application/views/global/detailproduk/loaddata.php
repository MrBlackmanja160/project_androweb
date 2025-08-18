<?php 
//cek Saldo Awal/ A
$idlevel = $this->session->userdata("idlevel");
$iddivisi = $this->session->userdata("iddivisi");
$infodivisi = infodivisi($iddivisi);
if($mode=="awal"){
//   echo "ini idlevel $idlevel";
   $barangShow = barangShow();
  // print_r($akunshow);
   $idbarang   = (ISSET($barangShow[0]["id"])) ? $barangShow[0]["id"] : "";
}


//echo "ini idakun $idakun";


if($bulan==""){
   $bl = date("m");
   $th = date("Y");
}else{
   $conv = explode("-",$bulan);
   $th   = $conv[0];
   $bl   = $conv[1];
}


$show  = infoProduk($idbarang,$iduser,$bl,$th);


echo $show;
$tampilkolom = $master["tampilkolom"];
$idtabel     = $master["idTabel"];

$tabel = tabeldetail3($tampilkolom,$idtabel);
echo $tabel;
 // $show   .= tabeldetail3($tampilkolom,$idtabel,$idtotalkredit,$idtotaldebet);
?>

<input type='hidden' value="<?php echo $idbarang ?>" id="idbarang">

<script>
<?php
 $info = getInfoBarang($idbarang);
 $kode = $info["kode"];
 $nama = $info["nama"];
 $judul = "$kode - $nama";
?>
document.title = "Saldo Barang <?php echo $judul; ?>";
</script>

