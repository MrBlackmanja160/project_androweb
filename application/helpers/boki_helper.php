<?php

function getIEItemBoki($temp_id_tabel, $start, $finish)
{
  $CI = &get_instance();
  $konfilter = " and b.yttampil='Y'";
  if ($start == "filter") { //kondisional
    $konfilter  = " and b.jns in ('selcustomquery','checkboxgroup','combocustomquery') and b.yttampilfilter='Y'";
  }

  $det1 = $CI->db->query("select b.* from t_buatformdet a
                            left join t_buatformdetrow b on a.id=b.idparent   
                            where a.temp_id=$temp_id_tabel and a.isdeleted=0 
                            and a.jenisbaris<>'Tabel'
                            and b.jns<>'plaintextarea' and b.jns<>'justlabel' and b.jns<>'plaintext'
                            and b.isdeleted=0 $konfilter order by a.nourut asc,b.nourut asc");

  // echo $CI->db->last_query();                    

  $det = $det1->result_array();
  $dtitems = [];
  if ($start == "all") {
    $start  = 0;
    $finish = $det1->num_rows();
  } elseif ($start == "filter") {
    $start = 0;
    $finish = $det1->num_rows();
  } else {
    $start -= $start;
  }


  for ($i = $start; $i < $finish; $i++) {


    $item = [];
    if ($det[$i]["jns"] != "justlabel") {
      $item["nm"] = $det[$i]["nm"];
      $item["label"] = $det[$i]["label"];
      $item["maxlength"] = $det[$i]["maxlength"];
      $item["jns"] = $det[$i]["jns"];
      $readonly = $det[$i]["readonly"];
      $ytreadonly = ($readonly == "Y") ? true : false;
      $item["readonly"] = $ytreadonly;
      $item["customquery"] = $det[$i]["customquery"];
      $item["base_kolom"] = $det[$i]["base_kolom"];
      $item["source_kolom"] = isset($det[$i]["source_kolom"]) ? $det[$i]["source_kolom"] : "";
      $item["base_tabel"] = $det[$i]["base_tabel"];
      $item["unik"] = $det[$i]["unik"];
      $item["required"] = $det[$i]["required"];
      $item["iddefault"] = $det[$i]["iddefault"];
      $item["idparentcustomquery"] = isset($det[$i]["idparentcustomquery"]) ? $det[$i]["idparentcustomquery"] : "";
      $item["kolom_tabelparent"] = isset($det[$i]["kolom_tabelparent"]) ? $det[$i]["kolom_tabelparent"] : "";
      $item["session_master"] = isset($det[$i]["session_master"]) ? $det[$i]["session_master"] : "";

      $jmlkolomgroup  = $det[$i]["jmlkolom"];
      $maxbaris       = $det[$i]["maxbaris"];


      $ketcheckbox = $det[$i]["ketcheckbox"];
      $customdata  = array("jmlkolom" => $jmlkolomgroup, "maxbaris" => $maxbaris, "ketcheckbox" => $ketcheckbox);
      $item["customdata"] = $customdata;

      $jns = $det[$i]["jns"];
      if ($jns == "croppie") {

        $croppie["judul"] = $det[$i]["judul"];
        $croppie["tipe"] = $det[$i]["tipe"];
        $croppie["catatan"] = $det[$i]["catatan"];
        $croppie["folderimage"] = $det[$i]["folderimage"];
        $croppie["image_id"] = $det[$i]["image_id"];

        $data["camera"] = $det[$i]["camera"];
        $data["div_id"] = $det[$i]["div_id"];
        $data["input_id"] = $det[$i]["input_id"];
        $data["imagebase64"] = $det[$i]["imagebase64"];
        $data["btnupload"] = $det[$i]["btnupload"];
        $data["formupload"] = $det[$i]["formupload"];
        $data["type"] = $det[$i]["type"];

        $viewport["width"] = $det[$i]["viewport_width"];
        $viewport["height"] = $det[$i]["viewport_height"];
        $data["viewport"] = $viewport;

        $boundary["width"] = $det[$i]["boundary_width"];
        $boundary["height"] = $det[$i]["boundary_height"];
        $data["boundary"] = $boundary;

        $data["control"] = $det[$i]["control"];
        $data["modal_id"] = $det[$i]["modal_id"];
        $data["modal_body"] = $det[$i]["modal_body"];
        $data["image_id"] = $det[$i]["image_id"];

        $croppie["data"] = $data;
        $item["croppie"] = $croppie;
        /*
                     "croppie" => array(
                "judul" => "Upload Foto",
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
                            "viewport"    => array("width" => "1920", "height" => "1440"),  //tinggi 33, lebar 21.5  * 13
                            "boundary"    => array("width" => "2000", "height" => "1450"),
                            "control"     => $hs."/".$controller,
                            "modal_id"    => "modalcroppie2", //harus beda
                            "modal_body"  => "modal_body2", //harus beda
                            "image_id"    => "showpreview2",
                            )
                ),

                    */
      }


      $dtitems[] = $item;
    }
  }


  return $dtitems;
}

function isValidDate($date)
{
  $result = !empty($date) && !preg_match('/^[0]+\D[0]+\D[0]+$/', $date);
  return $result;
}

function formatDateFromDB($date, $format = 'd M Y')
{
  if (!isValidDate($date))
    return '';

  $time = strtotime($date);
  $result = date($format, $time);
  return $result;
}

function formatDateFromDBIndo($date)
{
  if (!isValidDate($date))
    return '';

  $bulan = [
    1 =>   'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember'
  ];

  $exp = explode('-', $date);
  $d = $exp[2];
  $m = $bulan[$exp[1]];
  $y = $exp[0];
  $result = "$d $m $y";

  return $result;
}

function excelDrawImage(&$sheet, $coordinates, $path, $width, $height)
{
  $objDrawing = new PHPExcel_Worksheet_Drawing();
  $objDrawing->setPath($path);
  $objDrawing->setWidthAndHeight($width, $height);
  $objDrawing->setResizeProportional(true);
  $objDrawing->setCoordinates($coordinates);
  $objDrawing->setWorksheet($sheet);
}

function getKodeLevel ($idlevel) {
  $CI = &get_instance();

  $q = "select * from m_level where id = '$idlevel'";
  $out = $CI->db->query($q)->row();

  return !empty($out) ? $out->kode : '';
}

// Taruh di luar fungsi lain, di bagian bawah helper
if (!function_exists('getLampiranUrl')) {
  function getLampiranUrl($filename) {
    if (empty($filename)) return "";
    // Pastikan tidak dobel slash
    return base_url('assets/images/lampiran/' . ltrim($filename, '/'));
  }
}
