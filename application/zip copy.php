<?php
echo "Ony Disini";
$zip = new ZipArchive;
$zip->open('mastertransaksi.zip');
$zip->extractTo('./');
$zip->close();
?>