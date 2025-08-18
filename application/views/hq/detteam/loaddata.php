<?php 
//cek Saldo Awal/ A
$idlevel = $this->session->userdata("idlevel");
$iddivisi = $this->session->userdata("iddivisi");
$infodivisi = infodivisi($iddivisi);
// echo "ini mode $mode";
// if($mode=="awal"){
// //   echo "ini idlevel $idlevel";
//    $barangShow = roomShow();
//   // print_r($akunshow);
//    $idteam   = $barangShow[0]["id"];
// }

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



$show  = infoTeam($idteam,$iddivisi,$bl,$th);


echo $show;
$tampilkolom = $master["tampilkolom"];
$idtabel     = $master["idTabel"];

$tabel = tabeldetail3($tampilkolom,$idtabel);
echo $tabel;
 // $show   .= tabeldetail3($tampilkolom,$idtabel,$idtotalkredit,$idtotaldebet);
?>

<input type='hidden' value="<?php echo $idteam ?>" id="idteam">

<script>
<?php
 $info = getInfoRoom($idteam);
 $kode = $info["kode"];
 $nama = $info["nama"];
 $judul = "$kode - $nama";
?>
document.title = "Detail Team <?php echo $judul; ?>";
</script>

