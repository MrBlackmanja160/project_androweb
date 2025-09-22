<?php
function saveInputFoto($temp_id){
    $Sukses="Y";
    $Pesan="";
   
        $file = $_FILES["foto"];

        $target_dir = "assets/images/lampiran/";
        $idcombine  =  "ft_smd" . $temp_id . "_" . date("YmdHis");
        $foto = $idcombine . '.png';
        $target_file = $target_dir . $foto; // basename($file["name"]);

        $check = getimagesize($file["tmp_name"]);
        if ($check !== false) {
            if (move_uploaded_file($file["tmp_name"], $target_file)) {
                $data["foto"] = $foto;
            } else {
            }
        } else {
            // $message = "File is not an image.";
        }

    $hasil = array(
        "Sukses" => $Sukses,
        "Pesan" => $Pesan,
        "Foto" => $foto,
        
    );


    return $hasil;

}

function saveInputFotoOld($temp_id){
    $Sukses="Y";
    $Pesan="";
   
        //   echo " - now";
        foreach ($_FILES as $file) {
            $target_dir = "assets/images/lampiran/";
            $idcombine  =  "ft_smd" . $temp_id . "_" . date("YmdHis");
            $foto = $idcombine . '.png';
            $target_file = $target_dir . $foto; // basename($file["name"]);
            if (is_uploaded_file($file["tmp_name"]) && getimagesize($file["tmp_name"]) !== false && file_exists($file["tmp_name"])) {
                $command = "mv " . escapeshellarg($file["tmp_name"]) . " " . escapeshellarg($target_file) . " > /dev/null 2>&1 && chmod 644 " . escapeshellarg($target_file) . " > /dev/null 2>&1 &";
                shell_exec($command);

                
                    $data["foto"] = $foto;
                    $Pesan="Berhasil Upload Foto";

            } else {
                $Sukses = "T";
                $Pesan="File is not a valid uploaded image.";
            }
        }
    

    $hasil = array(
        "Sukses" => $Sukses,
        "Pesan" => $Pesan,
        "Foto" => $foto,
        
    );


    return $hasil;

}
function ieMasterInputPromo($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = $ce1["id"];
        $iddef_spg = $ce2["id"];
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpromo", "label" => "Nama Promo", "maxlength" => 13,
            "jns" => "selcustomquery", "readonly" => false,
            "customquery" => "select a.id,concat(a.nama,' - ',a.namaproduk,' # ',a.mekanismepromosi) as text from m_jadwalpromo a where a.isdeleted=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_remarkfoto",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "harganormal", "label" => "Harga Normal", "maxlength" => 13,
            "jns" => "formatmoney", "readonly" => false,
            "customquery" => "select a.id,a.nama as text from m_remarkfoto a where a.isdeleted=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_remarkfoto",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "hargapromo", "label" => "Harga Promo", "maxlength" => 13,
            "jns" => "formatmoney", "readonly" => false,
            "customquery" => "select a.id,a.nama as text from m_remarkfoto a where a.isdeleted=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_remarkfoto",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "ket", "label" => "Keterangan", "maxlength" => 13,
            "jns" => "text", "readonly" => false,
            "customquery" => "select a.id,a.nama as text from m_remarkfoto a where a.isdeleted=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_remarkfoto",
            "unik" => "T", "required" => "Y"
        ),

        array(
            "nm" => "pricelist", "label" => "Foto 1", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Pricelist",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview8",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil8", //harus beda
                    "input_id"    => "uploadimage8",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload8", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie8", //harus beda
                    "modal_body"  => "modal_body8", //harus beda
                    "image_id"    => "showpreview8",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),

        array(
            "nm" => "mailer", "label" => "Foto 2", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Mailer",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview5",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil5", //harus beda
                    "input_id"    => "uploadimage5",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload5", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie5", //harus beda
                    "modal_body"  => "modal_body5", //harus beda
                    "image_id"    => "showpreview5",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),

        array(
            "nm" => "posm", "label" => "Foto 3", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload POSM",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview9",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil9", //harus beda
                    "input_id"    => "uploadimage9",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload9", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.9  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie9", //harus beda
                    "modal_body"  => "modal_body9", //harus beda
                    "image_id"    => "showpreview9",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "display", "label" => "Foto 4", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Additional Display",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview2",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil2", //harus beda
                    "input_id"    => "uploadimage2",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload2", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie2", //harus beda
                    "modal_body"  => "modal_body2", //harus beda
                    "image_id"    => "showpreview2",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),

        array(
            "nm" => "dokumentasi", "label" => "Foto 5", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Produk Depan Kasir",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview4",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil4", //harus beda
                    "input_id"    => "uploadimage4",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload4", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie4", //harus beda
                    "modal_body"  => "modal_body4", //harus beda
                    "image_id"    => "showpreview4",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}
function ieDetailSubInputPromo()
{
    $ie_detail = array(
        array(
            "nm" => "pricelist", "label" => "YT Pricelist", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Pricelist",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview8",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil8", //harus beda
                    "input_id"    => "uploadimage8",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload8", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie8", //harus beda
                    "modal_body"  => "modal_body8", //harus beda
                    "image_id"    => "showpreview8",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "posm", "label" => "YT POSM", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload POSM",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview9",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil9", //harus beda
                    "input_id"    => "uploadimage9",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload9", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.9  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie9", //harus beda
                    "modal_body"  => "modal_body9", //harus beda
                    "image_id"    => "showpreview9",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "display", "label" => "YT Additional Display", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Additional Display",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview2",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil2", //harus beda
                    "input_id"    => "uploadimage2",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload2", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie2", //harus beda
                    "modal_body"  => "modal_body2", //harus beda
                    "image_id"    => "showpreview2",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "oos", "label" => "YT OOS", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload OOS",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview3",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil3", //harus beda
                    "input_id"    => "uploadimage3",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload3", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie3", //harus beda
                    "modal_body"  => "modal_body3", //harus beda
                    "image_id"    => "showpreview3",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),

        array(
            "nm" => "dokumentasi", "label" => "Dokumentasi", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Dokumentasi",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview4",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil4", //harus beda
                    "input_id"    => "uploadimage4",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload4", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie4", //harus beda
                    "modal_body"  => "modal_body4", //harus beda
                    "image_id"    => "showpreview4",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "mailer", "label" => "Mailer", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Mailer",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview5",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil5", //harus beda
                    "input_id"    => "uploadimage5",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload5", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie5", //harus beda
                    "modal_body"  => "modal_body5", //harus beda
                    "image_id"    => "showpreview5",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "digitalmailer", "label" => "Digital Mailer", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Digital Mailer",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview6",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil6", //harus beda
                    "input_id"    => "uploadimage6",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload6", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie6", //harus beda
                    "modal_body"  => "modal_body6", //harus beda
                    "image_id"    => "showpreview6",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "ovo", "label" => "OVO", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload OVO",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview7",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil7", //harus beda
                    "input_id"    => "uploadimage7",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload7", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie7", //harus beda
                    "modal_body"  => "modal_body7", //harus beda
                    "image_id"    => "showpreview7",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),


        array(
            "nm" => "idpromo", "label" => "Nama Promo", "maxlength" => 13,
            "jns" => "selcustomquery", "readonly" => false,
            "customquery" => "select a.id,a.nama as text from m_jadwalpromo a where a.isdeleted=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_remarkfoto",
            "unik" => "T", "required" => "Y"
        ),
        // array(
        //     "nm" => "idkelompokbarang", "label" => "Nama Promo", "maxlength" => 13,
        //     "jns" => "selcustomquery", "readonly" => false,
        //     "customquery" => "select a.id,concat(a.jenis,' - ',a.kelompokbarang) as text from m_kelompokbarang a where a.isdeleted=0",
        //     "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_remarkfoto",
        //     "unik" => "T", "required" => "Y"
        // ),
        array(
            "nm" => "harganormal", "label" => "Harga Promo", "maxlength" => 13,
            "jns" => "formatmoney", "readonly" => false,
            "customquery" => "select a.id,a.nama as text from m_remarkfoto a where a.isdeleted=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_remarkfoto",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "hargapromo", "label" => "Ket", "maxlength" => 13,
            "jns" => "formatmoney", "readonly" => false,
            "customquery" => "select a.id,a.nama as text from m_remarkfoto a where a.isdeleted=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_remarkfoto",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "ytperiode", "label" => "Ket", "maxlength" => 13,
            "jns" => "selcustomquery", "readonly" => false,
            "customquery" => "select a.id,a.yt as text from m_yt a where a.hps=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_remarkfoto",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "ytmekanisme", "label" => "Ket", "maxlength" => 13,
            "jns" => "selcustomquery", "readonly" => false,
            "customquery" => "select a.id,a.yt as text from m_yt a where a.hps=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_remarkfoto",
            "unik" => "T", "required" => "Y"
        ),

        array(
            "nm" => "posmyt", "label" => "YT POSM", "maxlength" => 13,
            "jns" => "selcustomquery", "readonly" => false,
            "customquery" => "select a.id,a.yt as text from m_yt a where a.hps=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_remarkfoto",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "ytprodukterpasang", "label" => "YT Produk terpasang", "maxlength" => 13,
            "jns" => "selcustomquery", "readonly" => false,
            "customquery" => "select a.id,a.yt as text from m_yt a where a.hps=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_remarkfoto",
            "unik" => "T", "required" => "Y"
        ),

        array(
            "nm" => "ket", "label" => "Ket", "maxlength" => 13,
            "jns" => "text", "readonly" => false,
            "customquery" => "select a.id,a.nama as text from m_remarkfoto a where a.isdeleted=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_remarkfoto",
            "unik" => "T", "required" => "Y"
        ),

    );

    return $ie_detail;
}

function uploadFotoInputPromo($temp_id, $idjenisphoto)
{
    $CI = &get_instance();

    $Sukses = "T";
    $Pesan  = "Gagal, Konfirm Admin";
    $target_file = "";

    $cek = $CI ->db->query("select * from t_inputpromo where temp_id=$temp_id and status='C' and isdeleted=0")->num_rows();
    if($cek > 0){
        $Sukses = "T";
        $Pesan  = "Gagal, Transaksi sudah di Posting";
        $foto  = "";
    }else{
        foreach ($_FILES as $file) {
            $target_dir = "assets/images/lampiran/";
            // $idcombine  =  date("YmdHis");
            // $idcombine  =  date("YmdHis")."_".$temp_id;
            $idcombine  =  $idjenisphoto . "_" . $temp_id . "_" . date("YmdHis");
            $foto = $idcombine . '.png';
            $target_file = $target_dir . $foto; // basename($file["name"]);
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
            // Check if image file is a actual image or fake image
            $check = getimagesize($file["tmp_name"]);
            if ($check !== false) {
                //   echo "- step2";
                if (move_uploaded_file($file["tmp_name"], $target_file)) {
                    // echo "- step3";
    
                    //cek apakah sdh ada fotonya 
                    $ada = $CI->db->query("select * from t_inputpromodet where temp_id=$temp_id and idjenisphoto='$idjenisphoto'");
                    $data["foto"]  = $foto;
                    $data["idjenisphoto"]  = $idjenisphoto;
                    $data["isdeleted"]  = 0;
                    $data["temp_id"]  = $temp_id;
    
                    if ($ada->num_rows() == 0) {
                        $CI->db->insert("t_inputpromodet", $data);
                    } else {
                        $x = $ada->row_array();
                        $iddetail = $x["id"];
                        $CI->db->where("id", $iddetail);
                        $CI->db->update("t_inputpromodet", $data);
                    }
    
                    $Sukses = "Y";
                    $Pesan  = "Berhasil";
    
                    //   $success = true;
                    //   $message = "The file " . htmlspecialchars(basename($file["name"])) . " has been uploaded.";
                } else {
                    //   $message = "Sorry, there was an error uploading your file.";
                }
            } else {
                // $message = "File is not an image.";
            }
        }
    }
    

    return array(
        "Sukses" => $Sukses,
        "Pesan" => $Pesan,
        "Foto" => $foto
    );
}
function queryDistance($lat_toko,$lng_toko,$lat_user,$lng_user){
	$CI =& get_instance();
	$result = $CI->db->query("select ST_Distance_Sphere( point($lng_toko,$lat_toko) , point($lng_user,$lat_user) ) as distance")->row_array();
	return $result["distance"];
	
}

function ieDetailprodukexpired()
{
    //8
    $ie_detail = array(
        array(
            "nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
            "jns" => "selcustomqueryplaintext", "readonly" => TRUE,
            "customquery" =>   "select a.id, a.nama as text from m_barang a  where a.isdeleted=0",
            "base_kolom" => "text", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"
        ),
        array(
            "nm" => "stokakhir", "label" => "Stok Akhir", "maxlength" => 13,
            "jns" => "money", "readonly" => FALSE,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
       
        array(
            "nm" => "tglexpired", "label" => "Tgl Expired", "maxlength" => 13,
            "jns" => "date", "readonly" => FALSE,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),


    );

    return $ie_detail;
}
function ieMasterprodukexpired($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = (isset($ce1["id"])) ? $ce1["id"] : "";
        $iddef_spg = (isset($ce2["id"])) ?  $ce2["id"] : "";
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
       
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}
function ieDetailoos()
{
    //8
    $ie_detail = array(
        array(
            "nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
            "jns" => "selcustomqueryplaintext", "readonly" => TRUE,
            "customquery" =>   "select a.id, a.nama as text from m_barang a  where a.isdeleted=0",
            "base_kolom" => "text", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"
        ),
        array(
            "nm" => "stokakhir", "label" => "Stok Akhir", "maxlength" => 13,
            "jns" => "money", "readonly" => FALSE,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idissue", "label" => "Issue", "maxlength" => 100,
            "jns" => "selcustomquery", "readonly" => false,
            "customquery" =>   "select id, nama as text from m_issue where isdeleted=0", 
            "source_kolom" => "nama",
            "base_kolom" => "text", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"
        ),
        array(
            "nm" => "ket", "label" => "Keterangan", "maxlength" => 13,
            "jns" => "money", "readonly" => FALSE,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),


    );

    return $ie_detail;
}
function ieMasteroos($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = (isset($ce1["id"])) ? $ce1["id"] : "";
        $iddef_spg = (isset($ce2["id"])) ?  $ce2["id"] : "";
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
       
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}

function ieDetailpenjualanharian()
{
    //8
    $ie_detail = array(
        array(
            "nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
            "jns" => "selcustomqueryplaintext", "readonly" => TRUE,
            "customquery" =>   "select a.id, a.nama as text from m_barang a  where a.isdeleted=0",
            "base_kolom" => "text", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"
        ),
        array(
            "nm" => "penjualan", "label" => "Qty Jual", "maxlength" => 13,
            "jns" => "money", "readonly" => FALSE,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        // array(
        //     "nm" => "harga", "label" => "Harga", "maxlength" => 13,
        //     "jns" => "money", "readonly" => FALSE,
        //     "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
        //     "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
        //     "unik" => "T", "required" => "Y"
        // ),


    );

    return $ie_detail;
}
function ieMasterpenjualanharian($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = (isset($ce1["id"])) ? $ce1["id"] : "";
        $iddef_spg = (isset($ce2["id"])) ?  $ce2["id"] : "";
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
       
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}
function cekInputanAndroid($temp_idcheckin, $tabel,$jenis,$judul)
{
    $CI = &get_instance();
    $yy = $CI->db->query("select temp_id,status from $tabel where isdeleted=0 and temp_idcheckin=$temp_idcheckin");
    $ada = $yy->num_rows();
    $temp_id = "";
    $Sukses = "Y";
    $Pesan = "";

    // if ($jenis == "penjualanharian") {
        if ($ada == 0) {
            $Sukses = "Y";
            $Pesan = "Berhasil";
            $temp_id = cek_id();
        } else {
            $row = $yy->row_array();
            $status = $row["status"];

            if ($status == "O") {
                $Pesan = "Gagal, $judul Sudah diinput, Status Masih Open";
            } else {
                $Pesan = "Gagal, $judul Sudah diinput, Status Sudah Posting";
            }
            $Sukses = "T";
        }
    // } 

    return   array("Sukses" => $Sukses, "Pesan" => $Pesan, "temp_id" => $temp_id);
}

function rekalkulasiStokSPG($id, $jenis, $qty)
{
    $CI = &get_instance();
    $databarang = $CI->db->query("select * from t_stokspgdet where id='$id'")->row_array();

    $stokawal = $databarang["stokawal"];
    $stokakhir = $databarang["stokakhir"];
    $barangdatang = $databarang["barangdatang"];
    $returbarang = $databarang["returbarang"];


    if ($jenis == "stokAwal") {
        $stokawal = $qty;
    } elseif ($jenis == "barangDatang") {
        $barangdatang = $qty;
    } elseif ($jenis == "stokAkhir") {
        $stokakhir = $qty;
    } elseif ($jenis == "returBarang") {
        $returbarang = $qty;
    }

    // $stokAwal = $stokawal + $barangdatang;
    $penjualan = $stokawal + $barangdatang - $stokakhir;
    // echo $stokakhir;
    $hasil = array(
        "stokawal" => $stokawal,
        "barangdatang" => $barangdatang,
        "stokakhir" => $stokakhir,
        "penjualan" => $penjualan,
        "returbarang" => $returbarang,
    );


    //    print_r($hasil);
    return $hasil;
}

function cekInputanStok($temp_idcheckin, $jenis)
{
    $CI = &get_instance();
    $yy = $CI->db->query("select temp_id,status from t_stokawalspg where isdeleted=0 and temp_idcheckin=$temp_idcheckin");
    $ada = $yy->num_rows();
    $temp_id = "";
    $Sukses = "Y";
    $Pesan = "";

    if ($jenis == "stokawal") {
        if ($ada == 0) {
            $Sukses = "Y";
            $Pesan = "Berhasil";
            $temp_id = cek_id();
        } else {
            $row = $yy->row_array();
            $status = $row["status"];

            if ($status == "O") {
                $Pesan = "Gagal, Stok Awal Sudah diinput, Status Masih Open";
            } else {
                $Pesan = "Gagal, Stok Awal Sudah diinput, Status Sudah Posting";
            }
            $Sukses = "T";
        }
    } elseif ($jenis == "barangdatang" || $jenis == "returbarang") {
        if ($ada == 0) {
            $Sukses = "T";
            $Pesan  = "Gagal, Belum Ada Inputan Stok Awal";
        } else {
            $row = $yy->row_array();
            $status = $row["status"];
            $temp_id = $row["temp_id"];
            if ($status == "O") {
                $Sukses = "T";
                $Pesan  = "Gagal, Inputan Stok Awal Belum diPosting";
            } elseif ($status == "C") {
                $Sukses = "Y";
                $Pesan = "Berhasil";
            }
        }
    } elseif ($jenis == "saldoakhir") {
        $adabarangdatang = $CI->db->query("select id from t_stokbarangdatangspg where temp_idcheckin=$temp_idcheckin and status='O'")->num_rows();
        if ($adabarangdatang > 0) {
            $Sukses = "T";
            $Pesan = "Gagal, Cek Masih ada inputan Barang Datang Status Open";
        }
        if ($Sukses == "Y") {
            $adabarangretur = $CI->db->query("select id from t_stokreturbarangspg where temp_idcheckin=$temp_idcheckin and status='O'")->num_rows();
            if ($adabarangretur > 0) {
                $Sukses = "T";
                $Pesan = "Gagal, Cek Masih ada inputan Retur Barang Status Open";
            }
        }

        if ($Sukses == "Y") {
            if ($ada == 0) {
                $Sukses = "T";
                $Pesan  = "Gagal, Belum Ada Inputan Stok Awal";
            } else {
                $row = $yy->row_array();
                $status = $row["status"];
                $temp_id = $row["temp_id"];
                if ($status == "O") {
                    $Sukses = "T";
                    $Pesan  = "Gagal, Inputan Stok Awal Belum diPosting";
                } elseif ($status == "C") {
                    $Sukses = "Y";
                    $Pesan = "Berhasil";
                }
            }
        }
        //cek apakah ada inputan barang datang status masih open
    } elseif ($jenis == "penjualanproduk") {
        $adabarangdatang = $CI->db->query("select id from t_stokbarangdatangspg where temp_idcheckin=$temp_idcheckin and status='O'")->num_rows();
        if ($adabarangdatang > 0) {
            $Sukses = "T";
            $Pesan = "Gagal, Cek Masih ada inputan Barang Datang Status Open";
        }
        if ($Sukses == "Y") {
            $adabarangretur = $CI->db->query("select id from t_stokreturbarangspg where temp_idcheckin=$temp_idcheckin and status='O'")->num_rows();
            if ($adabarangretur > 0) {
                $Sukses = "T";
                $Pesan = "Gagal, Cek Masih ada inputan Retur Barang Status Open";
            }
        }

        if ($Sukses == "Y") {
            if ($ada == 0) {
                $Sukses = "T";
                $Pesan  = "Gagal, Belum Ada Inputan Stok Awal";
            } else {
                $row = $yy->row_array();
                $status = $row["status"];
                $temp_id = $row["temp_id"];
                if ($status == "O") {
                    $Sukses = "T";
                    $Pesan  = "Gagal, Inputan Stok Awal Belum diPosting";
                } elseif ($status == "C") {
                    $Sukses = "Y";
                    $Pesan = "Berhasil";
                }
            }
        }
        //cek apakah ada inputan barang datang status masih open
    }

    //apakah sdh ada inputan stok awal 
    return   array("Sukses" => $Sukses, "Pesan" => $Pesan, "temp_id" => $temp_id);
}

function cekInputan($tabel, $temp_idcheckin, $transaksi)
{
    $CI = &get_instance();
    $dt = $CI->db->query("select * from $tabel where temp_idcheckin=$temp_idcheckin and isdeleted=0");
    $ada = $dt->num_rows();

        $Sukses = "Y";
        $Pesan  = "";

    if ($ada > 0) {
        $dtx = $dt->row_array();
        $status = $dtx["status"];
        if ($status == "O") {
            $Sukses = "T";
            $Pesan  = "Status Transaksi $transaksi masih Open, Selesaikan Terlebih Dahulu";
        } elseif ($status == "C") {
            $Sukses = "Y";
            $Pesan = "Berhasil";
        }
    } 
    // elseif ($ada == 0) {
    //     $Sukses = "T";
    //     $Pesan  = "Belum ada Inputan $transaksi";
    // }
    return array("Sukses" => $Sukses, "Pesan" => $Pesan);
}
function cekInputan2($tabel, $temp_idcheckin, $transaksi)
{
    $CI = &get_instance();
    $dt = $CI->db->query("select * from $tabel where temp_idcheckin=$temp_idcheckin and isdeleted=0");
    $ada = $dt->num_rows();

    if ($ada > 0) {
        $dtx = $dt->row_array();
        $status = $dtx["status"];
        if ($status == "O") {
            $Sukses = "T";
            $Pesan  = "Status $transaksi masih Open";
        } elseif ($status == "C") {
            $Sukses = "Y";
            $Pesan = "Berhasil";
        }
    } elseif ($ada == 0) {
        $Sukses = "T";
        $Pesan  = "Belum ada Inputan $transaksi";
        $status = "";
    }

    return array("Sukses" => $Sukses, "Pesan" => $Pesan, "status" => $status);
}

function ieMasterPembelianProduk($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryDistributor = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryDistributor = "select id,concat(kode,' - ',nama) as text from m_toko where  isdeleted=0 and id='$idtoko'  and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryDistributor)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = $ce1["id"];
        $iddef_spg = $ce2["id"];
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsuplier", "label" => "Distributor", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryDistributor,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

        array(
            "nm" => "foto", "label" => "Struk", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Foto",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview3",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil3", //harus beda
                    "input_id"    => "uploadimage3",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload3", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie3", //harus beda
                    "modal_body"  => "modal_body3", //harus beda
                    "image_id"    => "showpreview3",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),

        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}
function ieMasterserahuang($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryDistributor = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryDistributor = "select id,concat(kode,' - ',nama) as text from m_toko where  isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryDistributor)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = $ce1["id"];
        $iddef_spg = $ce2["id"];
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "foto", "label" => "Struk", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Foto",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview3",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil3", //harus beda
                    "input_id"    => "uploadimage3",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload3", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie3", //harus beda
                    "modal_body"  => "modal_body3", //harus beda
                    "image_id"    => "showpreview3",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "setoranmanual", "label" => "Jml Uang Yang Disetor", "maxlength" => 100,
            "jns" => "formatmoney", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}

function ieMasterPengembalianProduk($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryDistributor = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryDistributor = "select id,concat(kode,' - ',nama) as text from m_toko where  isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryDistributor)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = $ce1["id"];
        $iddef_spg = $ce2["id"];
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "foto", "label" => "Struk", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Foto",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview3",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil3", //harus beda
                    "input_id"    => "uploadimage3",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload3", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie3", //harus beda
                    "modal_body"  => "modal_body3", //harus beda
                    "image_id"    => "showpreview3",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}

function ieMasterfotoactivity($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = $ce1["id"];
        $iddef_spg = $ce2["id"];
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "selcustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}

function ieMasterfotoactivitysmd($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = $ce1["id"];
        $iddef_spg = $ce2["id"];
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}


function ieMasterPenjualanProduk($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = $ce1["id"];
        $iddef_spg = $ce2["id"];
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "foto", "label" => "Struk", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Foto",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview3",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil3", //harus beda
                    "input_id"    => "uploadimage3",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload3", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie3", //harus beda
                    "modal_body"  => "modal_body3", //harus beda
                    "image_id"    => "showpreview3",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}

function ieMasterPenjualanProdukAdmin($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {

        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = $ce1["id"];
        $iddef_spg = $ce2["id"];
    }

    $queryToko = "select a.id,concat(a.kode,' ',a.nama) as text from m_toko a where  a.isdeleted=0 and ytactive='Y'";
    $querySpg = "select a.id,concat(a.namadepan,' ',a.namabelakang) as text  from m_user a where a.isdeleted=0 ";

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "selcustomqueryAjax", "source_kolom" => "a.nama", "base_tabel" => "m_toko a", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "selcustomqueryAjax", "source_kolom" => "a.namadepan", "base_tabel" => "m_user a", "readonly" => false, "iddefault" => "",
            "customquery" => "$querySpg", "iddefault" => "",
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        // array("nm" => "foto", "label" => "Struk", "maxlength" => 3,
        //     "jns" => "croppie", "readonly" => false,
        //     "croppie" => array(
        //         "judul" => "Upload Foto",
        //         "tipe" => "CropFoto",
        //         "catatan" => "",
        //         "folderimage" => "assets/images",
        //         "image_id" => "showpreview3",
        //         "data" => array(
        //                     "camera"      => true,
        //                     "div_id"      => "uploadprofil3", //harus beda
        //                     "input_id"    => "uploadimage3",
        //                     "imagebase64" => "imagebase64",
        //                     "btnupload"   => "btnupload3", //harus beda
        //                     "formupload"  => "formcinta",
        //                     "type"        => "square", //circle\
        //                     "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
        //                     "boundary"    => array("width" => "410", "height" => "410"),
        //                     "control"     => "Tools",
        //                     "modal_id"    => "modalcroppie3", //harus beda
        //                     "modal_body"  => "modal_body3", //harus beda
        //                     "image_id"    => "showpreview3",
        //                     )
        //         ),
        //         "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
        //             "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
        //             "unik" => "T", "required" => "Y"),
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}

function ieMasterinputHargaKompetitor($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = $ce1["id"];
        $iddef_spg = $ce2["id"];
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
       
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}

function ieMasterinputHargaKalbe($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = $ce1["id"];
        $iddef_spg = $ce2["id"];
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
       
        
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}

function ieMasterinputHargaToko($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = $ce1["id"];
        $iddef_spg = $ce2["id"];
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
       
        // array(
        //     "nm" => "foto", "label" => "Struk", "maxlength" => 3,
        //     "jns" => "croppie", "readonly" => false,
        //     "croppie" => array(
        //         "judul" => "Upload Foto",
        //         "tipe" => "CropFoto",
        //         "catatan" => "",
        //         "folderimage" => "assets/images",
        //         "image_id" => "showpreview3",
        //         "data" => array(
        //             "camera"      => true,
        //             "div_id"      => "uploadprofil3", //harus beda
        //             "input_id"    => "uploadimage3",
        //             "imagebase64" => "imagebase64",
        //             "btnupload"   => "btnupload3", //harus beda
        //             "formupload"  => "formcinta",
        //             "type"        => "square", //circle\
        //             "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
        //             "boundary"    => array("width" => "410", "height" => "410"),
        //             "control"     => "Tools",
        //             "modal_id"    => "modalcroppie3", //harus beda
        //             "modal_body"  => "modal_body3", //harus beda
        //             "image_id"    => "showpreview3",
        //         )
        //     ),
        //     "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
        //     "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
        //     "unik" => "T", "required" => "Y"
        // ),
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}

function ieMasterinputpo($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = $ce1["id"];
        $iddef_spg = $ce2["id"];
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "foto", "label" => "Struk", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Foto",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview3",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil3", //harus beda
                    "input_id"    => "uploadimage3",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload3", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie3", //harus beda
                    "modal_body"  => "modal_body3", //harus beda
                    "image_id"    => "showpreview3",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}
function ieMasterInputIjin($level, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";
        $ce2 = $CI->db->query($querySpg)->row_array();
        $iddef_spg = (isset($ce2["id"])) ?  $ce2["id"] : "";
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idijin", "label" => "Jenis Ijin", "maxlength" => 13,
            "jns" => "selcustomquery", "readonly" => false,
            "customquery" => "select a.id,a.nama as text from m_ijin a where a.isdeleted=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "foto", "label" => "Chat WA", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Foto",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview3",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil3", //harus beda
                    "input_id"    => "uploadimage3",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload3", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie3", //harus beda
                    "modal_body"  => "modal_body3", //harus beda
                    "image_id"    => "showpreview3",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "ket", "label" => "Keterangan", "maxlength" => 100,
            "jns" => "text", "readonly" => false,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}

function ieMasterinputpenjualansales($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = (isset($ce1["id"])) ? $ce1["id"] : "";
        $iddef_spg = (isset($ce2["id"])) ?  $ce2["id"] : "";
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "foto", "label" => "Struk", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Foto",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview3",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil3", //harus beda
                    "input_id"    => "uploadimage3",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload3", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie3", //harus beda
                    "modal_body"  => "modal_body3", //harus beda
                    "image_id"    => "showpreview3",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}

function ieMasterinputpkm($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = $ce1["id"];
        $iddef_spg = $ce2["id"];
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "foto", "label" => "Struk", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Foto",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview3",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil3", //harus beda
                    "input_id"    => "uploadimage3",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload3", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie3", //harus beda
                    "modal_body"  => "modal_body3", //harus beda
                    "image_id"    => "showpreview3",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}

function ieMasterinputstok($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = $ce1["id"];
        $iddef_spg = $ce2["id"];
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        // array(
        //     "nm" => "foto", "label" => "Struk", "maxlength" => 3,
        //     "jns" => "croppie", "readonly" => false,
        //     "croppie" => array(
        //         "judul" => "Upload Foto",
        //         "tipe" => "CropFoto",
        //         "catatan" => "",
        //         "folderimage" => "assets/images",
        //         "image_id" => "showpreview3",
        //         "data" => array(
        //             "camera"      => true,
        //             "div_id"      => "uploadprofil3", //harus beda
        //             "input_id"    => "uploadimage3",
        //             "imagebase64" => "imagebase64",
        //             "btnupload"   => "btnupload3", //harus beda
        //             "formupload"  => "formcinta",
        //             "type"        => "square", //circle\
        //             "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
        //             "boundary"    => array("width" => "410", "height" => "410"),
        //             "control"     => "Tools",
        //             "modal_id"    => "modalcroppie3", //harus beda
        //             "modal_body"  => "modal_body3", //harus beda
        //             "image_id"    => "showpreview3",
        //         )
        //     ),
        //     "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
        //     "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
        //     "unik" => "T", "required" => "Y"
        // ),
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}

function ieMastersaldoakhir($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = (isset($ce1["id"])) ? $ce1["id"] : "";
        $iddef_spg = (isset($ce2["id"])) ?  $ce2["id"] : "";
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        // array("nm" => "foto", "label" => "Struk", "maxlength" => 3,
        // "jns" => "croppie", "readonly" => false,
        // "croppie" => array(
        //     "judul" => "Upload Foto",
        //     "tipe" => "CropFoto",
        //     "catatan" => "",
        //     "folderimage" => "assets/images",
        //     "image_id" => "showpreview3",
        //     "data" => array(
        //                 "camera"      => true,
        //                 "div_id"      => "uploadprofil3", //harus beda
        //                 "input_id"    => "uploadimage3",
        //                 "imagebase64" => "imagebase64",
        //                 "btnupload"   => "btnupload3", //harus beda
        //                 "formupload"  => "formcinta",
        //                 "type"        => "square", //circle\
        //                 "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
        //                 "boundary"    => array("width" => "410", "height" => "410"),
        //                 "control"     => "Tools",
        //                 "modal_id"    => "modalcroppie3", //harus beda
        //                 "modal_body"  => "modal_body3", //harus beda
        //                 "image_id"    => "showpreview3",
        //                 )
        //     ),
        //     "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
        //         "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
        //         "unik" => "T", "required" => "Y"),
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}

function ieMasterstokawal($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = (isset($ce1["id"])) ? $ce1["id"] : "";
        $iddef_spg = (isset($ce2["id"])) ?  $ce2["id"] : "";
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        // array("nm" => "foto", "label" => "Struk", "maxlength" => 3,
        // "jns" => "croppie", "readonly" => false,
        // "croppie" => array(
        //     "judul" => "Upload Foto",
        //     "tipe" => "CropFoto",
        //     "catatan" => "",
        //     "folderimage" => "assets/images",
        //     "image_id" => "showpreview3",
        //     "data" => array(
        //                 "camera"      => true,
        //                 "div_id"      => "uploadprofil3", //harus beda
        //                 "input_id"    => "uploadimage3",
        //                 "imagebase64" => "imagebase64",
        //                 "btnupload"   => "btnupload3", //harus beda
        //                 "formupload"  => "formcinta",
        //                 "type"        => "square", //circle\
        //                 "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
        //                 "boundary"    => array("width" => "410", "height" => "410"),
        //                 "control"     => "Tools",
        //                 "modal_id"    => "modalcroppie3", //harus beda
        //                 "modal_body"  => "modal_body3", //harus beda
        //                 "image_id"    => "showpreview3",
        //                 )
        //     ),
        //     "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
        //         "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
        //         "unik" => "T", "required" => "Y"),
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}

function ieMasterbarangdatang($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = (isset($ce1["id"])) ? $ce1["id"] : "";
        $iddef_spg = (isset($ce2["id"])) ?  $ce2["id"] : "";
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        // array("nm" => "foto", "label" => "Struk", "maxlength" => 3,
        // "jns" => "croppie", "readonly" => false,
        // "croppie" => array(
        //     "judul" => "Upload Foto",
        //     "tipe" => "CropFoto",
        //     "catatan" => "",
        //     "folderimage" => "assets/images",
        //     "image_id" => "showpreview3",
        //     "data" => array(
        //                 "camera"      => true,
        //                 "div_id"      => "uploadprofil3", //harus beda
        //                 "input_id"    => "uploadimage3",
        //                 "imagebase64" => "imagebase64",
        //                 "btnupload"   => "btnupload3", //harus beda
        //                 "formupload"  => "formcinta",
        //                 "type"        => "square", //circle\
        //                 "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
        //                 "boundary"    => array("width" => "410", "height" => "410"),
        //                 "control"     => "Tools",
        //                 "modal_id"    => "modalcroppie3", //harus beda
        //                 "modal_body"  => "modal_body3", //harus beda
        //                 "image_id"    => "showpreview3",
        //                 )
        //     ),
        //     "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
        //         "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
        //         "unik" => "T", "required" => "Y"),
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}

function ieMasterreturbarang($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = (isset($ce1["id"])) ? $ce1["id"] : "";
        $iddef_spg = (isset($ce2["id"])) ?  $ce2["id"] : "";
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        // array("nm" => "foto", "label" => "Struk", "maxlength" => 3,
        // "jns" => "croppie", "readonly" => false,
        // "croppie" => array(
        //     "judul" => "Upload Foto",
        //     "tipe" => "CropFoto",
        //     "catatan" => "",
        //     "folderimage" => "assets/images",
        //     "image_id" => "showpreview3",
        //     "data" => array(
        //                 "camera"      => true,
        //                 "div_id"      => "uploadprofil3", //harus beda
        //                 "input_id"    => "uploadimage3",
        //                 "imagebase64" => "imagebase64",
        //                 "btnupload"   => "btnupload3", //harus beda
        //                 "formupload"  => "formcinta",
        //                 "type"        => "square", //circle\
        //                 "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
        //                 "boundary"    => array("width" => "410", "height" => "410"),
        //                 "control"     => "Tools",
        //                 "modal_id"    => "modalcroppie3", //harus beda
        //                 "modal_body"  => "modal_body3", //harus beda
        //                 "image_id"    => "showpreview3",
        //                 )
        //     ),
        //     "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
        //         "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
        //         "unik" => "T", "required" => "Y"),
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}
function ieMasterupdateharga($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = (isset($ce1)) ? $ce1["id"] : "";
        $iddef_spg = (isset($ce1)) ? $ce2["id"] : "";
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "foto", "label" => "Struk", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Foto",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview3",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil3", //harus beda
                    "input_id"    => "uploadimage3",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload3", //harus beda
                    "formupload"  => "formcinta",
                    "type"        => "square", //circle\
                    "viewport"    => array("width" => "400", "height" => "400"),  //tinggi 33, lebar 41.5  * 13
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie3", //harus beda
                    "modal_body"  => "modal_body3", //harus beda
                    "image_id"    => "showpreview3",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}
function ieDetailupdateharga()
{
    //8
    $ie_detail = array(
        array(
            "nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
            "jns" => "selcustomqueryplaintext", "readonly" => true,
            "customquery" =>   "select b.idbarang as id, a.nama as text from jabatan_stok b left join m_barang a on b.idbarang=a.id where b.isdeleted=0 and b.idjabatan=8", "source_kolom" => "id",
            "base_kolom" => "text", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"
        ),
        array(
            "nm" => "hargarbp", "label" => "Harga RBP", "maxlength" => 13,
            "jns" => "formatmoney", "readonly" => false,
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "hargacbp", "label" => "Harga CBP", "maxlength" => 13,
            "jns" => "formatmoney", "readonly" => false,
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "competitor1", "label" => "Competitor 1", "maxlength" => 100,
            "jns" => "plaintext", "readonly" => true,
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "hargacbp_competitor1", "label" => "Harga CBP", "maxlength" => 13,
            "jns" => "formatmoney", "readonly" => false,
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "competitor2", "label" => "Competitor 2", "maxlength" => 100,
            "jns" => "plaintext", "readonly" => true,
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "hargacbp_competitor2", "label" => "Harga CBP", "maxlength" => 13,
            "jns" => "formatmoney", "readonly" => false,
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "competitor3", "label" => "Competitor 3", "maxlength" => 100,
            "jns" => "plaintext", "readonly" => true,
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "hargacbp_competitor3", "label" => "Harga CBP", "maxlength" => 13,
            "jns" => "formatmoney", "readonly" => false,
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "competitor4", "label" => "Competitor 4", "maxlength" => 100,
            "jns" => "plaintext", "readonly" => true,
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "hargacbp_competitor4", "label" => "Harga CBP", "maxlength" => 13,
            "jns" => "formatmoney", "readonly" => false,
            "unik" => "T", "required" => "Y"
        ),
    );

    return $ie_detail;
}
function ieMasterchecklistdistribusi($level, $idtoko, $iduser)
{
    $CI = &get_instance();

    if ($level == "SUPER ADMIN") {
        $queryToko = "select id,concat(kode,' ',nama) as text from m_toko where  isdeleted=0 and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0";
        $iddef_distributor = "";
        $iddef_spg = "";
    } else {
        $queryToko = "select id,concat(kode,' - ',nama) as text from m_toko where idtypelokasi=1 and isdeleted=0 and id='$idtoko' and ytactive='Y'";
        $querySpg = "select id,concat(namadepan,' ',namabelakang) as text  from m_user where isdeleted=0 and id='$iduser'";

        $ce1 = $CI->db->query($queryToko)->row_array();
        $ce2 = $CI->db->query($querySpg)->row_array();

        $iddef_distributor = $ce1["id"];
        $iddef_spg = $ce2["id"];
    }

    $ie_master = array(
        array(
            "nm" => "nobukti", "label" => "Nobukti", "maxlength" => 100,
            "jns" => "text", "readonly" => true,
            "base_kolom" => "type", "base_tabel" => "type_mitra",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "tglinvoice", "label" => "Tanggal", "maxlength" => 100,
            "jns" => "tglbukti", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idpelanggan", "label" => "Toko", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_distributor,
            "customquery" => $queryToko,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idsales_asdivisi", "label" => "Sales/MD/dst.", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false, "iddefault" => $iddef_spg,
            "customquery" => "$querySpg", "iddefault" => $iddef_spg,
            "base_kolom" => "text", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "status", "label" => "Status", "maxlength" => 100,
            "jns" => "status", "readonly" => true,
            "base_kolom" => "m_mitrausaha", "base_tabel" => "nama",
            "unik" => "T", "required" => "Y"
        ),

    );
    return $ie_master;
}

function ieDetailchecklistdistribusi()
{
    $ie_detail = array(
        array(
            "nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false,
            "customquery" =>   "select id,nama from m_barang where isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"
        ),
        array(
            "nm" => "qty", "label" => "Qty", "maxlength" => 13,
            "jns" => "formatmoney", "readonly" => false,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "harga", "label" => "Harga", "maxlength" => 10,
            "jns" => "formatmoney", "readonly" => false,
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
    );

    return $ie_detail;
}

function ieDetailPembelianProduk()
{
    $ie_detail = array(
        array(
            "nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false,
            "customquery" =>   "select id,nama from m_barang where isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"
        ),
        array(
            "nm" => "qty", "label" => "Qty", "maxlength" => 13,
            "jns" => "formatmoney", "readonly" => false,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        // array("nm" => "harga", "label" => "Harga", "maxlength" => 10,
        //     "jns" => "formatmoney", "readonly" => false,
        //     "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
        //     "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
        //     "unik" => "T", "required" => "Y"),    
    );

    return $ie_detail;
}
function ieDetailSubFotoActivitySMD()
{
    $ie_detail = array(
        array(
            "nm" => "foto", "label" => "Foto", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Foto",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview4",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil4",
                    "input_id"    => "uploadimage4",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload4",
                    "formupload"  => "formcinta",
                    "type"        => "square",
                    "viewport"    => array("width" => "400", "height" => "400"),
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie4",
                    "modal_body"  => "modal_body4",
                    "image_id"    => "showpreview4",
                )
            ),
            "customquery" => "select id,concat(kode,' - ',nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),

        // --- Tambahan untuk Foto Rak NDB ---
        array(
            "nm" => "foto_rak_ndb", "label" => "Foto Rak NDB", "maxlength" => 3,
            "jns" => "croppie", "readonly" => false,
            "croppie" => array(
                "judul" => "Upload Foto Rak NDB",
                "tipe" => "CropFoto",
                "catatan" => "",
                "folderimage" => "assets/images",
                "image_id" => "showpreview5",
                "data" => array(
                    "camera"      => true,
                    "div_id"      => "uploadprofil5",
                    "input_id"    => "uploadimage5",
                    "imagebase64" => "imagebase64",
                    "btnupload"   => "btnupload5",
                    "formupload"  => "formcinta",
                    "type"        => "square",
                    "viewport"    => array("width" => "400", "height" => "400"),
                    "boundary"    => array("width" => "410", "height" => "410"),
                    "control"     => "Tools",
                    "modal_id"    => "modalcroppie5",
                    "modal_body"  => "modal_body5",
                    "image_id"    => "showpreview5",
                )
            ),
            "unik" => "T", "required" => "N"
        ),

        // --- Tambahan untuk Keterangan Rak NDB ---
        array(
            "nm" => "keterangan_rak_ndb", "label" => "Keterangan Rak NDB", "maxlength" => 255,
            "jns" => "teks", "readonly" => false,
            "unik" => "T", "required" => "N"
        ),

        array(
            "nm" => "idlokasi", "label" => "Lokasi Display", "maxlength" => 100,
            "jns" => "selcustomquery", "readonly" => false,
            "customquery" => "select a.id,a.nama as text from m_lokasidisplay a where a.isdeleted=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_remarkfoto",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idbrand", "label" => "Brand", "maxlength" => 100,
            "jns" => "selcustomquery", "readonly" => false,
            "customquery" => "select a.id,a.nama as text from m_brand a where a.isdeleted=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_remarkfoto",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idproduk", "label" => "SKU", "maxlength" => 100,
            "jns" => "selcustomquery", "readonly" => false,
            "customquery" => "select a.id,a.nama as text from m_barang a where a.isdeleted=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_remarkfoto",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "qty", "label" => "Stok", "maxlength" => 100,
            "jns" => "angka", "readonly" => false,
            "customquery" => "select a.id,a.nama as text from m_remarkfoto a where a.isdeleted=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_remarkfoto",
            "unik" => "T", "required" => "Y"
        ),
         array(
            "nm" => "idketerangan", "label" => "Keterangan", "maxlength" => 100,
            "jns" => "selcustomquery", "readonly" => false,
            "customquery" => "select a.id,a.nama as text from m_keterangan a where a.isdeleted=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_remarkfoto",
            "unik" => "T", "required" => "Y"
        ),

    );


    return $ie_detail;
}
function ieDetailPenjualanProduk()
{
    $ie_detail = array(
        array(
            "nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false,
            "customquery" =>   "SELECT id,CONCAT(nama,' Rp.',REPLACE(CONVERT(FORMAT(IFNULL(hargajual,0), 0) USING utf8 ),',','.')) AS nama FROM m_barang WHERE isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"
        ),
        array(
            "nm" => "qty", "label" => "Qty", "maxlength" => 13,
            "jns" => "money", "readonly" => false,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),

    );

    return $ie_detail;
}

function ieDetailinputHargaKompetitor()
{
    $ie_detail = array(
        array(
            "nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false,
            "customquery" =>   "SELECT id, nama FROM m_produkkompetitor WHERE isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "Y"
        ),

        //  array(
        //     "nm" => "idjenisproduk", "label" => "Jenis Produk", "maxlength" => 13,
        //     "jns" => "selcustomquery", "readonly" => false,
        //     "customquery" => "select a.id,a.nama as text from m_jenisproduk a where a.isdeleted=0",
        //     "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_mitrausaha",
        //     "unik" => "T", "required" => "Y"
        // ),
        array(
            "nm" => "harga", "label" => "Harga Satun", "maxlength" => 13,
            "jns" => "money", "readonly" => false,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),

    );

    return $ie_detail;
}

function ieDetailinputHargaKalbe()
{
    $ie_detail = array(
        array(
            "nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false,
            "customquery" =>   "SELECT id,CONCAT(nama,' Rp.',REPLACE(CONVERT(FORMAT(IFNULL(hargajual,0), 0) USING utf8 ),',','.')) AS nama FROM m_barang WHERE isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"
        ),

        //  array(
        //     "nm" => "idjenisproduk", "label" => "Jenis Produk", "maxlength" => 13,
        //     "jns" => "selcustomquery", "readonly" => false,
        //     "customquery" => "select a.id,a.nama as text from m_jenisproduk a where a.isdeleted=0",
        //     "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_mitrausaha",
        //     "unik" => "T", "required" => "Y"
        // ),
        array(
            "nm" => "harga", "label" => "Harga Satun", "maxlength" => 13,
            "jns" => "money", "readonly" => false,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),

    );

    return $ie_detail;
}

function ieDetailinputHargaToko()
{
    $ie_detail = array(
        array(
            "nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false,
            "customquery" =>   "SELECT id,CONCAT(nama,' Rp.',REPLACE(CONVERT(FORMAT(IFNULL(hargajual,0), 0) USING utf8 ),',','.')) AS nama FROM m_barang WHERE isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "T", "required" => "Y"
        ),

         array(
            "nm" => "idjenisproduk", "label" => "Jenis Produk", "maxlength" => 13,
            "jns" => "selcustomquery", "readonly" => false,
            "customquery" => "select a.id,a.nama as text from m_jenisproduk a where a.isdeleted=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "harga", "label" => "Harga Satun", "maxlength" => 13,
            "jns" => "money", "readonly" => false,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),

    );

    return $ie_detail;
}

function ieDetailinputpo()
{
    $ie_detail = array(
        array(
            "nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false,
            "customquery" =>   "SELECT id,CONCAT(nama,' Rp.',REPLACE(CONVERT(FORMAT(IFNULL(hargajual,0), 0) USING utf8 ),',','.')) AS nama FROM m_barang WHERE isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"
        ),
        array(
            "nm" => "qty", "label" => "Qty", "maxlength" => 13,
            "jns" => "money", "readonly" => false,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),

    );

    return $ie_detail;
}
function ieDetailinputpenjualansales()
{
    $ie_detail = array(
        array(
            "nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false,
            "customquery" =>   "SELECT id,CONCAT(nama,' Rp.',REPLACE(CONVERT(FORMAT(IFNULL(hargajual,0), 0) USING utf8 ),',','.')) AS nama FROM m_barang WHERE isdeleted=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"
        ),
        array(
            "nm" => "qty", "label" => "Qty", "maxlength" => 13,
            "jns" => "money", "readonly" => false,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),

    );

    return $ie_detail;
}

function ieDetailinputstok()
{
    //8
    $ie_detail = array(
        array(
            "nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false,
            "customquery" =>   "select b.idbarang as id, a.nama as text from jabatan_stok b left join m_barang a on b.idbarang=a.id where b.isdeleted=0 and b.idjabatan=8",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"
        ),
        array(
            "nm" => "qty", "label" => "Qty", "maxlength" => 13,
            "jns" => "money", "readonly" => false,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "idremark", "label" => "Remark", "maxlength" => 13,
            "jns" => "selcustomquery", "readonly" => false,
            "customquery" => "select a.id,a.nama as text from m_remark a where a.isdeleted=0",
            "base_kolom" => "text", "source_kolom" => "a.nama", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "pkm", "label" => "PKM", "maxlength" => 13,
            "jns" => "money", "readonly" => false,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "harga", "label" => "Harga", "maxlength" => 13,
            "jns" => "money", "readonly" => false,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),

    );

    return $ie_detail;
}

function ieDetailstokawal()
{
    //8
    $ie_detail = array(
        array(
            "nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
            "jns" => "selcustomqueryplaintext", "readonly" => TRUE,
            "customquery" =>   "select a.id, a.nama as text from m_barang a  where a.isdeleted=0",
            "base_kolom" => "text", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"
        ),
        array(
            "nm" => "stokawal", "label" => "Stok Awal", "maxlength" => 13,
            "jns" => "money", "readonly" => FALSE,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        array(
            "nm" => "harga", "label" => "Harga", "maxlength" => 13,
            "jns" => "money", "readonly" => FALSE,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),


    );

    return $ie_detail;
}

function ieDetailsaldoakhir()
{
    //8
    $ie_detail = array(
        array(
            "nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
            "jns" => "selcustomqueryplaintext", "readonly" => TRUE,
            "customquery" =>   "select a.id, a.nama as text from m_barang a  where a.isdeleted=0",
            "base_kolom" => "text", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"
        ),
        array(
            "nm" => "stokakhir", "label" => "Stok Akhir", "maxlength" => 13,
            "jns" => "money", "readonly" => FALSE,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),


    );

    return $ie_detail;
}

function ieDetailbarangdatang()
{
    //8
    $ie_detail = array(
        array(
            "nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
            "jns" => "selcustomqueryplaintext", "readonly" => TRUE,
            "customquery" =>   "select a.id, a.nama as text from m_barang a  where a.isdeleted=0",
            "base_kolom" => "text", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"
        ),
        array(
            "nm" => "barangdatang", "label" => "Barang Datang", "maxlength" => 13,
            "jns" => "money", "readonly" => FALSE,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),


    );

    return $ie_detail;
}

function ieDetailreturbarang()
{
    //8
    $ie_detail = array(
        array(
            "nm" => "idbarang", "label" => "Barang", "maxlength" => 100,
            "jns" => "selcustomqueryplaintext", "readonly" => TRUE,
            "customquery" =>   "select a.id, a.nama as text from m_barang a  where a.isdeleted=0",
            "base_kolom" => "text", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"
        ),
        array(
            "nm" => "returbarang", "label" => "Retur Barang", "maxlength" => 13,
            "jns" => "money", "readonly" => FALSE,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),


    );

    return $ie_detail;
}


function ieDetailinputpkm()
{
    //8
    $ie_detail = array(
        array(
            "nm" => "idpkm", "label" => "PKM", "maxlength" => 100,
            "jns" => "combocustomquery", "readonly" => false,
            "customquery" =>   "select id,nama as text from m_pkm where hps=0",
            "base_kolom" => "nama", "base_tabel" => "m_yt",
            "unik" => "Y", "required" => "Y"
        ),
        array(
            "nm" => "qty", "label" => "Qty", "maxlength" => 13,
            "jns" => "money", "readonly" => false,
            "customquery" => "select a.id,concat(a.kode,' - ',a.nama) as suplier from m_mitrausaha where hps=0 and idtype=1",
            "base_kolom" => "suplier", "base_tabel" => "m_mitrausaha",
            "unik" => "T", "required" => "Y"
        ),
        // array("nm" => "idremark", "label" => "Remark", "maxlength" => 13,
        //     "jns" => "selcustomquery", "readonly" => false,
        //     "customquery" => "select a.id,a.nama as text from m_remark a where a.isdeleted=0",
        //     "base_kolom" => "text","source_kolom"=>"a.nama", "base_tabel" => "m_mitrausaha",
        //     "unik" => "T", "required" => "Y"),

    );

    return $ie_detail;
}


function uploadFotoMaster($temp_id, $tabel)
{
    $CI = &get_instance();

    $Sukses = "T";
    $Pesan  = "Gagal, Konfirm Admin";
    $target_file = "";
    foreach ($_FILES as $file) {
        $target_dir = "assets/images/lampiran/";
        $idcombine  =  $temp_id . "_" . date("YmdHis");
        $foto = $idcombine . '.png';
        $target_file = $target_dir . $foto; // basename($file["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if image file is a actual image or fake image
        $check = getimagesize($file["tmp_name"]);
        if ($check !== false) {
            //   echo "- step2";
            if (move_uploaded_file($file["tmp_name"], $target_file)) {
                // echo "- step3";

                $data["foto"]  = $foto;
                $CI->db->where("temp_id", $temp_id);
                $CI->db->update("$tabel", $data);

                // echo $CI->db->last_query();

                $Sukses = "Y";
                $Pesan  = "Berhasil";

                //   $success = true;
                //   $message = "The file " . htmlspecialchars(basename($file["name"])) . " has been uploaded.";
            } else {
                //   $message = "Sorry, there was an error uploading your file.";
            }
        } else {
            // $message = "File is not an image.";
        }
    }

    return array(
        "Sukses" => $Sukses,
        "Pesan" => $Pesan,
        "Foto" => $foto
    );
}

function uploadFotoProduk($temp_id, $idjenisphoto)
{
    $CI = &get_instance();

    $Sukses = "T";
    $Pesan  = "Gagal, Konfirm Admin";
    $target_file = "";
    foreach ($_FILES as $file) {
        $target_dir = "assets/images/lampiran/";
        // $idcombine  =  date("YmdHis")."_".$temp_id;
        // $idcombine  =  $idjenisphoto."_".$temp_id;
        $idcombine  =  $idjenisphoto . "_" . $temp_id . "_" . date("YmdHis");
        $foto = $idcombine . '.png';
        $target_file = $target_dir . $foto; // basename($file["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if image file is a actual image or fake image
        $check = getimagesize($file["tmp_name"]);
        if ($check !== false) {
            //   echo "- step2";
            if (move_uploaded_file($file["tmp_name"], $target_file)) {
                // echo "- step3";

                //cek apakah sdh ada fotonya 
                $ada = $CI->db->query("select * from t_fotoactivitydet where temp_id=$temp_id and idjenisphoto='$idjenisphoto'");
                $data["foto"]  = $foto;
                $data["idjenisphoto"]  = $idjenisphoto;
                $data["isdeleted"]  = 0;
                $data["temp_id"]  = $temp_id;

                if ($ada->num_rows() == 0) {
                    $CI->db->insert("t_fotoactivitydet", $data);
                } else {
                    $x = $ada->row_array();
                    $iddetail = $x["id"];
                    $CI->db->where("id", $iddetail);
                    $CI->db->update("t_fotoactivitydet", $data);
                }

                $Sukses = "Y";
                $Pesan  = "Berhasil";

                //   $success = true;
                //   $message = "The file " . htmlspecialchars(basename($file["name"])) . " has been uploaded.";
            } else {
                //   $message = "Sorry, there was an error uploading your file.";
            }
        } else {
            // $message = "File is not an image.";
        }
    }

    return array(
        "Sukses" => $Sukses,
        "Pesan" => $Pesan,
        "Foto" => $foto
    );
}

function uploadFotoProdukSMD($temp_id, $idjenisphoto)
{
    $CI = &get_instance();

    $Sukses = "T";
    $Pesan  = "Gagal, Konfirm Admin";
    $target_file = "";
    foreach ($_FILES as $file) {
        $target_dir = "assets/images/lampiran/";
        // $idcombine  =  date("YmdHis");
        // $idcombine  =  date("YmdHis")."_".$temp_id;
        $idcombine  =  $idjenisphoto . "_" . $temp_id . "_" . date("YmdHis");
        $foto = $idcombine . '.png';
        $target_file = $target_dir . $foto; // basename($file["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if image file is a actual image or fake image
        $check = getimagesize($file["tmp_name"]);
        if ($check !== false) {
            //   echo "- step2";
            if (move_uploaded_file($file["tmp_name"], $target_file)) {
                // echo "- step3";

                //cek apakah sdh ada fotonya 
                $ada = $CI->db->query("select * from t_fotoactivitysmddet where temp_id=$temp_id and idjenisphoto='$idjenisphoto'");
                $data["foto"]  = $foto;
                $data["idjenisphoto"]  = $idjenisphoto;
                $data["isdeleted"]  = 0;
                $data["temp_id"]  = $temp_id;

                if ($ada->num_rows() == 0) {
                    $CI->db->insert("t_fotoactivitysmddet", $data);
                } else {
                    $x = $ada->row_array();
                    $iddetail = $x["id"];
                    $CI->db->where("id", $iddetail);
                    $CI->db->update("t_fotoactivitysmddet", $data);
                }

                $Sukses = "Y";
                $Pesan  = "Berhasil";

                //   $success = true;
                //   $message = "The file " . htmlspecialchars(basename($file["name"])) . " has been uploaded.";
            } else {
                //   $message = "Sorry, there was an error uploading your file.";
            }
        } else {
            // $message = "File is not an image.";
        }
    }

    return array(
        "Sukses" => $Sukses,
        "Pesan" => $Pesan,
        "Foto" => $foto
    );
}

function saveCheckout($from, $iduser)
{
    $CI = &get_instance();
    $CI->db->trans_start();

    $Sukses         = "Y";
    $Pesan          = "";
    $Notif_id       = "";

    $temp_idcheckin  = checkStatusLog($iduser);
    $distance_meter  = "";
    $infoCheckIn     = getInfoCheckIn($temp_idcheckin);

    $dt_checkout = [];
    $idtoko                                 = $infoCheckIn["idtoko"];
    // $dttoko                                 = getInfoToko($idtoko);
    // $idtypetoko                             = $dttoko["idtypetoko"];
    // $lat_toko                               = $dttoko["data"]["lat"];
    // $lng_toko                               = $dttoko["data"]["lng"];
    $lat_toko                               = $CI->input->post("lat");
    $lng_toko                               = $CI->input->post("lng");
    $lat_user                               = $CI->input->post("lat");
    $lng_user                               = $CI->input->post("lng");
    // $idjabatan                              = $infoCheckIn["idjabatan"];
   
    if ($from == "website") {
        $foto_check_out                     = $CI->input->post("foto_check_out");
        $dt_checkin["foto_check_out"]        = $foto_check_out;
    } else {
        // echo "here";

        if (empty($_FILES)) {
            $foto_check_out = "";
        } else {
            //   echo " - now";
            foreach ($_FILES as $file) {
                $target_dir = "assets/images/lampiran/";
                $idcombine  =  "co_" . $temp_idcheckin . "_" . date("YmdHis");

                $foto_check_out = $idcombine . '.png';
                $target_file = $target_dir . $foto_check_out; // basename($file["name"]);
                $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

                // Check if image file is a actual image or fake image
                $check = getimagesize($file["tmp_name"]);
                if ($check !== false) {
                    //   echo "- step2";
                    if (move_uploaded_file($file["tmp_name"], $target_file)) {
                        // echo "- step3";

                        $dt_checkout["foto_check_out"]  = $target_file;

                        //   $success = true;
                        //   $message = "The file " . htmlspecialchars(basename($file["name"])) . " has been uploaded.";
                    } else {
                        //   $message = "Sorry, there was an error uploading your file.";
                    }
                } else {
                    // $message = "File is not an image.";
                }
            }
        }
    }

    $time_check_in  = $infoCheckIn["time_check_in"];
    $time_check_out = date("Y-m-d H:i:s");
    $work_duration  = selisih_waktu($time_check_in, $time_check_out);




    $dt_checkout["work_duration"]             = $work_duration;
    $dt_checkout["lat_check_out"]             = $lat_user;
    $dt_checkout["lng_check_out"]             = $lng_user;
    // $dt_checkout["lat_toko"]                 = $lat_toko;
    // $dt_checkout["lng_toko"]                 = $lng_toko;
    // $dt_checkout["foto_check_out"]           = $foto_check_out;
    $dt_checkout["time_check_out"]            = $time_check_out;
    $dt_checkout["date_check_out"]            = date("Y-m-d");
    $dt_checkout["status"]                    = "C"; //sedang Check In
    $dt_checkout["address_data_check_out"]    = $CI->input->post("address_data");
    $idjabatan                              = $infoCheckIn["idjabatan"];


    if ($lat_user == "" || $lng_user == "") {
        $Sukses = "T";
        $Pesan  = "Lat Lng Anda Kosong, Cek Perijinan Lokasi Anda (Setting Perijinan di Aplikasi Untuk Browser ini)";
        $Notif_id = 1;
    }

    if ($lat_toko == "" || $lng_toko == "") {
        $Sukses = "T";
        $Pesan  = "Lat Lng Toko/Distibutor Kosong/Belum Disetting, Konfirm Admin";
        $Notif_id = 2;
    }

    if ($foto_check_out == "") {
        $Sukses = "T";
        $Pesan  = "Anda Belum Ambil Foto Check Out";
        $Notif_id = 3;
    }

    if($Sukses=="Y"){
        $distance_meter = queryDistance($lat_toko,$lng_toko,$lat_user,$lng_user);
        $toleransijarak = getKententuan("toleransijarak");
        if($distance_meter>$toleransijarak){
            $Sukses = "T";
            $Pesan  = "Jarak Anda Dengan Toko $distance_meter meter, Toleransi Jarak adalan $toleransijarak meter";
            $Notif_id = 4;
        }
    }


    if ($Sukses == "Y") {
        $cek1 = cekInputan("t_fotoactivitysmd", $temp_idcheckin, "Foto Activity");
        $Sukses = $cek1["Sukses"];
        $Pesan = $cek1["Pesan"];
    }
    if ($Sukses == "Y") {
        $cek1 = cekInputan("t_inputpromo", $temp_idcheckin, "Keterjadian Promo");
        $Sukses = $cek1["Sukses"];
        $Pesan = $cek1["Pesan"];
    }

    if($Sukses == "Y"){
         $yy = $CI->db->query("select temp_id,status from t_fotoactivitysmd where isdeleted=0 and temp_idcheckin=$temp_idcheckin")->row_array();
         if(!$yy){
            $Sukses = "T";
            $Pesan = "Gagal, Anda Belum Input Foto Activity";
         }
    }





    if ($Sukses == "Y") {
        //udpate 
        $dt_checkout["distance_check_out"] = $distance_meter;

        // $CI->db->trans_begin();
        $CI->db->where("temp_id", $temp_idcheckin);
        $CI->db->update("m_log", $dt_checkout);
        // $CI->db->trans_complete();

        $Pesan = "Berhasil";
    }

    $CI->db->trans_complete();

    // echo "Cek Inputan sdh close Semua belum??? || dan duration work nya berap";

    return array(
        "Sukses" => $Sukses,
        "Pesan" => $Pesan,
        "Notif_id" => $Notif_id,
        "lat_toko" => $lat_toko,
        "lng_toko" => $lng_toko,
        "lat_user" => $lat_user,
        "lng_user" => $lng_user,
        "distance_meter" => $distance_meter
    );
}



function saveCheckin($from, $idsales_asdivisi)
{
    // echo "what the Fu";

    $CI = &get_instance();

    // $CI->db->trans_begin();
    $CI->db->trans_start();
    $Sukses = "Y";
    $Pesan  = "";
    $Notif_id = "";
    $ytTokoBaru      = $CI->input->post("ytTokoBaru");
    $temp_idcheckin  = $CI->input->post("temp_idcheckin");

    $cekLog = infoLog($temp_idcheckin, $idsales_asdivisi);
    $tglinsert = $cekLog["tglinsert"];
    $hariIni = date("Y-m-d");

    if($tglinsert != $hariIni){
        $Sukses = "T";
        $Pesan = "Session telah berakhir, silahkan Log Out kemudian Log In kembali";
    }
    
    $distance_meter   = "";
    $foto_check_in    = "";

    $idtoko                                 = ($CI->input->post("idtoko") != "") ? $CI->input->post("idtoko") : "";

    $dt_checkin = [];

    $lat_user                               = $CI->input->post("lat");
    $lng_user                               = $CI->input->post("lng");
    $lng_toko = "";
    $lat_toko = "";
    $addres_data = $CI->input->post("address_data");
    $tgljaminput = date("Y-m-d H:i:s");

    //cek apakah ada inputan ijin yang statusnya masih O
    $ijin = $CI->db->query("select * from t_inputijin where idsales_asdivisi = '$idsales_asdivisi' and tglinvoice=curdate() and isdeleted=0");
    $adaijin = $ijin->num_rows();
    if ($adaijin > 0) {
        $dtijin = $ijin->row_array();
        $statusijin = $dtijin["status"];
        if ($statusijin == "O") {
            $Sukses = "T";
            $Pesan = "Ada Inputan Ijin Status masih Open";
        } elseif ($statusijin == "C") {
            $Sukses = "T";
            $Pesan = "Tidak Bisa Check in, Anda sdh ada ijin hari ini.Thanks";
        }
    }

    if ($ytTokoBaru == "Y") {
        $dtinputToko = [];
        $idtypelokasi = $CI->input->post("idtypelokasi");
        if($idtypelokasi=="2"){
            $Sukses = "T";
            $Pesan  = "Input Distributor Tidak diperbolehkan, Silahkan Hubungi Admin";
        }else{
        $nama = $CI->input->post("nama");
        $alamat = $CI->input->post("addressdata");
        $dtinputToko["nama"] = $CI->input->post("nama");
        $dtinputToko["kode"] = $CI->input->post("kode");
        $dtinputToko["idgrouptoko"] = $CI->input->post("idgrouptoko");
        $dtinputToko["alamat"] = $addres_data; // $CI->input->post("alamat");
        $dtinputToko["lat"]          = $CI->input->post("lat");
        $dtinputToko["lng"]          = $CI->input->post("lng");
        $dtinputToko["idtypelokasi"] = $CI->input->post("idtypelokasi");
        $dtinputToko["idtypetoko"] = $CI->input->post("idtypetoko");
        $dtinputToko["iddctoko"] = $CI->input->post("iddctoko");
        $dtinputToko["isdeleted"] = 0;
        $dtinputToko["iduseri"] = $CI->input->post("iduser");
        $dtinputToko["created"] = $tgljaminput; //date("Y-m-d H:i:s");
        $dtinputToko["status"]  = "O";
        $temp_id = cek_id();
        $dtinputToko["temp_id"] = $temp_id;
        $k = $CI->db->query("select ifnull(max(num),0)+1 as maxnum from m_toko where isdeleted=0")->row_array();
        $dtinputToko["num"]    = $k["maxnum"];

        $idkelurahan = $CI->input->post("idkelurahan");

        if ($idkelurahan == "") {
            $Sukses = "T";
            $Pesan = "Kelurahan belum di isi";
        }

        $wil                        = getWilayahbyKelurahan($idkelurahan);
        $dtinputToko["idkelurahan"] = $idkelurahan;
        $dtinputToko["idkecamatan"] = $wil["idkecamatan"];
        $dtinputToko["idkabupaten"] = $wil["idkabupaten"];
        $dtinputToko["idprovinsi"]  = $wil["idprovinsi"];


        if ($nama == "") {
            $Sukses = "T";
            $Pesan = "Nama Toko belum di isi";
        }

        }

        if ($Sukses == "Y") {
            // $kode = getKodeToko();
            // $dtinputToko["kode"] = $kode;
            $dtinputToko["ytactive"] = "Y";
            $CI->db->set('id', 'UUID()', FALSE);
            $CI->db->insert("m_toko", $dtinputToko);

            $get = $CI->db->query("select id from m_toko where temp_id='$temp_id'")->row_array();
            $idtoko = $get["id"];

            // Wilayah kerja
            $level = getLevel(getIdLevelUser($idsales_asdivisi));
            if ($level == "SMD") {
                $wilayah_kerja = [
                    'iduser' => $idsales_asdivisi,
                    'idtoko' => $idtoko,
                    'iduseri' => $idsales_asdivisi,
                    'idkabupaten' => $wil["idkabupaten"],
                    'idkecamatan' => $wil["idkecamatan"],
                ];
                $CI->db->insert('t_wilayah_kerja', $wilayah_kerja);
            }
        }
    }


    if ($Sukses == "Y") {
        //cek apakah sdh kunjungan di hari ini . 
        $toko = getInfoToko($idtoko);
        $namatoko = $toko["data"]["nama"];
        $cekX = $CI->db->query("select * from m_log where idtoko = '$idtoko' and idtypetoko=1 and idsales_asdivisi='$idsales_asdivisi' and date_check_in=curdate()")->num_rows();
        if ($cekX > 0) {
            $Sukses = "T";
            $Pesan  = "Anda Sudah Check In di Toko $namatoko Hari ini";
        }
    }


    if ($Sukses == "Y") {

        $dttoko                                 = getInfoToko($idtoko);
        $lat_toko                               = $dttoko["data"]["lat"];
        $lng_toko                               = $dttoko["data"]["lng"];
        $ytbaru                                 = $dttoko["data"]["ytbaru"];


        $dt_checkin["idtoko"]                   = $idtoko;
        $dt_checkin["idkelurahan"]              = $dttoko["data"]["idkelurahan"];
        $dt_checkin["idkecamatan"]              = $dttoko["data"]["idkecamatan"];
        $dt_checkin["idkabupaten"]              = $dttoko["data"]["idkabupaten"];
        $dt_checkin["idprovinsi"]               = $dttoko["data"]["idprovinsi"];
        $dt_checkin["idtypetoko"]               = $dttoko["idtypetoko"];
        $dt_checkin["lat_check_in"]             = $lat_user;
        $dt_checkin["lng_check_in"]             = $lng_user;
        $dt_checkin["lat_toko"]                 = $lat_toko;
        $dt_checkin["lng_toko"]                 = $lng_toko;


        if ($from == "website") {
            $foto_check_in                      = $CI->input->post("foto_check_in");
            $dt_checkin["foto_check_in"]        = $foto_check_in;
        } else {
            // echo "here";

            if (empty($_FILES)) {
                $foto_check_in = "";
            } else {
                //   echo " - now";
                foreach ($_FILES as $file) {
                    $target_dir = "assets/images/lampiran/";
                    // $idcombine  =  date("YmdHis")."_".$iduser;
                    // $idcombine  =  date("YmdHis")."_".$temp_idcheckin;
                    $idcombine  =  "ci_" . $temp_idcheckin . "_" . date("YmdHis");
                    $foto_check_in = $idcombine . '.png';
                    $target_file = $target_dir . $foto_check_in; // basename($file["name"]);
                    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

                    // Check if image file is a actual image or fake image
                    $check = getimagesize($file["tmp_name"]);
                    if ($check !== false) {
                        //   echo "- step2";
                        if (move_uploaded_file($file["tmp_name"], $target_file)) {
                            // echo "- step3";

                            $dt_checkin["foto_check_in"]  = $target_file;

                            //   $success = true;
                            //   $message = "The file " . htmlspecialchars(basename($file["name"])) . " has been uploaded.";
                        } else {
                            //   $message = "Sorry, there was an error uploading your file.";
                        }
                    } else {
                        // $message = "File is not an image.";
                    }
                }
            }
        }


        $dt_checkin["time_check_in"]            = date("Y-m-d H:i:s");
        $dt_checkin["date_check_in"]            = date("Y-m-d");
        $dt_checkin["status"]                   = "I"; //sedang Check In
        $addres_data = $CI->input->post("address_data");
        $dt_checkin["address_data_check_in"]    = $addres_data;

        if ($lat_user == "" || $lng_user == "") {
            $Sukses = "T";
            $Pesan  = "Lat Lng Anda Kosong, Cek Perijinan Lokasi Anda (Setting Perijinan di Aplikasi Untuk Browser ini)";
            $Notif_id = 1;
        }

        if ($lat_toko == "" || $lng_toko == "") {

            if ($lat_user == "" || $lng_user == "") {
                $Sukses = "T";
                $Pesan  = "Lat Lng Anda Kosong, Cek Perijinan Lokasi Anda (Setting Perijinan di Aplikasi Untuk Browser ini)";
                $Notif_id = 1;
            } else { //jika pertama kali setting toko... 
                $upd_toko = [];
                $upd_toko["lat"] = $lat_user;
                $upd_toko["lng"] = $lng_user;
                $upd_toko["ytbaru"] = "T";

                $CI->db->where("id", $idtoko);
                $CI->db->update("m_toko", $upd_toko);

                $dt_checkin["lat_toko"] = $lat_user;
                $dt_checkin["lng_toko"] = $lng_user;
            }



        }

        if ($foto_check_in == "") {
            $Sukses = "T";
            $Pesan  = "Anda Belum Ambil Foto Check In";
            $Notif_id = 3;
        }
    }


    if ($Sukses == "Y") {
        $infoLog = infoLog($temp_idcheckin, $idsales_asdivisi);

        $idteamleader = $infoLog["idteamleader"];
        $teamleader   = $infoLog["teamleader"];
        $idarea       = $infoLog["idarea"];
        $area         = $infoLog["area"];
        $areasalesmanager = $infoLog["areasalesmanager"];
        $idregional = $infoLog["idregional"];
        $regional = $infoLog["regional"];
        $regionalsalesmanager = $infoLog["regionalsalesmanager"];
        $idjabatan = $infoLog["idjabatan"];

        if ($idjabatan != 5) {
            if ($idteamleader == "") {
                $Sukses = "T";
                $Pesan  = "Belum Masuk di Team Leader. Konfirmasi Admin";
            }
        }

        if ($idarea == "") {
            $Sukses = "T";
            $Pesan  = "Belum Masuk di Area mana. Konfirmasi Admin";
        }

        if ($idregional == "") {
            $Sukses = "T";
            $Pesan  = "Belum Masuk di Regional mana. Konfirmasi Admin";
        }
    }



    // echo "masuk sana";


    if ($Sukses == "Y") {
        //udpate 
        // echo "masuk sini";
        $dt_checkin["distance_check_in"] = $distance_meter;
        $dt_checkin["idteamleader"] = $idteamleader;
        $dt_checkin["teamleader"] = $teamleader;
        $dt_checkin["idarea"] = $idarea;
        $dt_checkin["area"] = $area;
        $dt_checkin["areasalesmanager"] = $areasalesmanager;
        $dt_checkin["idregional"] = $idregional;
        $dt_checkin["regional"] = $regional;
        $dt_checkin["regionalsalesmanager"] = $regionalsalesmanager;

        $CI->db->trans_begin();
        $CI->db->where("temp_id", $temp_idcheckin);
        $CI->db->update("m_log", $dt_checkin);
        $CI->db->trans_complete();

        $Pesan = "Berhasil";
    }

    // $CI->db->trans_commit();
    $CI->db->trans_complete();


    $hasil = array(
        "Sukses" => $Sukses,
        "Pesan" => $Pesan,
        "Notif_id" => $Notif_id,
        "lat_toko" => $lat_toko,
        "lng_toko" => $lng_toko,
        "lat_user" => $lat_user,
        "lng_user" => $lng_user,
        "distance_meter" => $distance_meter
    );


    return $hasil;
}
