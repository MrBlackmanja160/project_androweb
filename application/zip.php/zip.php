<?php

$zip = new ZipArchive();
$file = $zip->open("mastertransaksi.zip");

if ($file === TRUE) 
{
	// extract file ke folder extract
	$zip->extractTo("/home/kelixlabs/www/manado"); 
	$zip->close(); // tutup
	echo "Berhasil!";
} 
else 
{
	echo "Gagal";
}

?>