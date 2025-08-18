<?php
function getFotoActivitySmd($idproduk,$idjenisfoto,$temp_id,$tabel){
    $CI = &get_instance();
    $data = $CI->db->query("select a.foto,a.qty from $tabel 
                            where a.isdeleted=0 
                            and a.temp_id=$temp_id 
                            and a.idjenisphoto ='$idjenisfoto'
                            and a.idproduk='$idproduk'")->row_array();
    $out = array("foto" => $data["foto"] ?? 0,"qty" => $data["qty"] ?? 0);
    return $out;
}
function getHitunghari($tglawal,$tglakhir){
    $tgl1 = new DateTime($tglawal);
    $tgl2 = new DateTime($tglakhir);
    $jarak = $tgl2->diff($tgl1);

    return $jarak->d + 1;
}
function getMonth($tanggal)
{
    $bl = date('n', strtotime($tanggal));
    $bulan = blnIndo($bl, "1");
    $allday = $bulan;
    return $allday;
}
function getWeekName($bulan,$week){
    $namabulan = gbulan($bulan);
    $label = $namabulan." - ".$week;
    return $label;
}
function getWeek($tanggal)
{
    $week = substr($tanggal, 8, 2);
    $week = ceil($week / 7);
    ($week>4)?$week=4:$week=$week;
    return $week;
}
function iemasterdetailInputPromo($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    // $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    // $divisi = $c["name"];


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");
    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}
function getPenjualanHarian($idbarang,$temp_idcheckin)
{
    $CI = &get_instance();
    $data = $CI->db->query("select penjualan from t_penjualanhariandet where idbarang='$idbarang' and temp_idcheckin='$temp_idcheckin' and isdeleted=0")->row_array();
    return $data["penjualan"] ?? 0;
}
function getTeamLevel1($iduser)
{
	$CI = &get_instance();
	$idteamlevel1 = "";
	$teamlevel1   = "";
	$teamlevel1manager   = "";
    $idteamlevel1manager   = "";

	$tl = $CI->db->query("select b.id, b.idteamlevel1salesmanager as idteamlevel1manager,b.nama as teamlevel1,concat(c.namadepan,' ',c.namabelakang) as teamlevel1manager from 
						m_teamlevel1det a 
						left join m_teamlevel1 b on a.temp_id=b.temp_id
						left join m_user c on b.idteamlevel1salesmanager=c.id
						where a.idteamlevel2salesmanager='$iduser' and a.isdeleted=0 and b.isdeleted=0");
	// echo $CI->db->last_query();
	if ($tl->num_rows() == 1) {
		$tl_d = $tl->row_array();
		$idteamlevel1 = $tl_d["id"];
		$teamlevel1   = $tl_d["teamlevel1"];
		$teamlevel1manager   = $tl_d["teamlevel1manager"];
        $idteamlevel1manager   = $tl_d["idteamlevel1manager"];
	}
	$hasil = array("idteamlevel1" => $idteamlevel1, "teamlevel1" => $teamlevel1, "teamlevel1manager" => $teamlevel1manager, "idteamlevel1manager" => $idteamlevel1manager);
	// print_r($hasil);

	return $hasil;
}

function getTeamLevel2($iduser)
{
	$CI = &get_instance();
	$idteamlevel2 = "";
	$teamlevel2   = "";
	$teamlevel2manager   = "";
    $idteamlevel2manager   = "";

	$tl = $CI->db->query("select b.id, b.idteamlevel2salesmanager as idteamlevel2manager,b.nama as teamlevel2,concat(c.namadepan,' ',c.namabelakang) as teamlevel2manager from 
						m_teamlevel2det a 
						left join m_teamlevel2 b on a.temp_id=b.temp_id
						left join m_user c on b.idteamlevel2salesmanager=c.id
						where a.idteamlevel3salesmanager='$iduser' and a.isdeleted=0 and b.isdeleted=0");
	// echo $CI->db->last_query();
	if ($tl->num_rows() == 1) {
		$tl_d = $tl->row_array();
		$idteamlevel2 = $tl_d["id"];
		$teamlevel2   = $tl_d["teamlevel2"];
		$teamlevel2manager   = $tl_d["teamlevel2manager"];
        $idteamlevel2manager   = $tl_d["idteamlevel2manager"];
	}
	$hasil = array("idteamlevel2" => $idteamlevel2, "teamlevel2" => $teamlevel2, "teamlevel2manager" => $teamlevel2manager, "idteamlevel2manager" => $idteamlevel2manager);
	// print_r($hasil);

	return $hasil;
}

function getTeamLevel3($iduser)
{
	$CI = &get_instance();
	$idteamlevel3 = "";
	$teamlevel3   = "";
	$teamlevel3manager   = "";
    $idteamlevel3manager   = "";

	$tl = $CI->db->query("select b.id, b.idteamlevel3salesmanager as idteamlevel3manager,b.nama as teamlevel3,concat(c.namadepan,' ',c.namabelakang) as teamlevel3manager from 
						m_teamlevel3det a 
						left join m_teamlevel3 b on a.temp_id=b.temp_id
						left join m_user c on b.idteamlevel3salesmanager=c.id
						where a.idteamlevel4salesmanager='$iduser' and a.isdeleted=0 and b.isdeleted=0");
	// echo $CI->db->last_query();
	if ($tl->num_rows() == 1) {
		$tl_d = $tl->row_array();
		$idteamlevel3 = $tl_d["id"];
		$teamlevel3   = $tl_d["teamlevel3"];
		$teamlevel3manager   = $tl_d["teamlevel3manager"];
        $idteamlevel3manager   = $tl_d["idteamlevel3manager"];
	}
	$hasil = array("idteamlevel3" => $idteamlevel3, "teamlevel3" => $teamlevel3, "teamlevel3manager" => $teamlevel3manager, "idteamlevel3manager" => $idteamlevel3manager);
	// print_r($hasil);

	return $hasil;
}

function getTeamLevel4($iduser)
{
	$CI = &get_instance();
	$idteamlevel4 = "";
	$teamlevel4   = "";
	$teamlevel4manager   = "";
    $idteamlevel4manager   = "";

	$tl = $CI->db->query("select b.id,b.idteamlevel4salesmanager as idteamlevel4manager,b.nama as teamlevel4,concat(c.namadepan,' ',c.namabelakang) as teamlevel4manager from 
						m_teamlevel4det a 
						left join m_teamlevel4 b on a.temp_id=b.temp_id
						left join m_user c on b.idteamlevel4salesmanager=c.id
						where a.idsales='$iduser' and a.isdeleted=0 and b.isdeleted=0");
	// echo $CI->db->last_query();
	if ($tl->num_rows() == 1) {
		$tl_d = $tl->row_array();
		$idteamlevel4 = $tl_d["id"];
		$teamlevel4   = $tl_d["teamlevel4"];
		$teamlevel4manager   = $tl_d["teamlevel4manager"];
        $idteamlevel4manager   = $tl_d["idteamlevel4manager"];
	}
	$hasil = array("idteamlevel4" => $idteamlevel4, "teamlevel4" => $teamlevel4, "teamlevel4manager" => $teamlevel4manager, "idteamlevel4manager" => $idteamlevel4manager);
	// print_r($hasil);

	return $hasil;
}

function getTeamLevel($idjabatan, $iduser)
{
    $CI = &get_instance();
    /*
        2 : REGIONAL SALES MANAGER => Teamlevel 1
        3 : SUB REGIONAL MANAGER => Teamlevel 2
        4 : TEAM LEADER => Teamlevel 3
        5 : CABANG/AREA => Teamlevel 4
        6 : MOTORIS
        7 : KOORDINATOR MOTORIS
        */


        $idteamlevel1 = "";
        $teamlevel1 = "";
        $teamlevel1manager = "";
        $idteamlevel2 = "";
        $teamlevel2 = "";
        $teamlevel2manager = "";
        $idteamlevel3 = "";
        $teamlevel3 = "";
        $teamlevel3manager = "";
        $idteamlevel4 = "";
        $teamlevel4 = "";
        $teamlevel4manager = "";
        $idteamlevel1manager = "";
        $idteamlevel2manager = "";
        $idteamlevel3manager = "";
        $idteamlevel4manager = "";

    $dtx = $CI->db->query("select concat(namadepan,' ',namabelakang) as nama from m_user where id='$iduser'")->row_array();
    $nama = $dtx["nama"];

    $asSales = $CI->db->query("select id from m_jabatanteamlevel where idparentjabatan=5 and id='$idjabatan'")->num_rows();

    if ($asSales > 0) { //MOTORIS DLL
        //cek di teamleaderdet
        $dt4                  = getTeamLevel4($iduser);
        $idteamlevel4         = $dt4["idteamlevel4"];
        $teamlevel4           = $dt4["teamlevel4"];
        $idteamlevel4manager  = $dt4["idteamlevel4manager"];
        $teamlevel4manager    = $dt4["teamlevel4manager"];

        $dt3                  = getTeamLevel3($idteamlevel4manager);
        $idteamlevel3         = $dt3["idteamlevel3"];
        $teamlevel3           = $dt3["teamlevel3"];
        $idteamlevel3manager  = $dt3["idteamlevel3manager"];
        $teamlevel3manager    = $dt3["teamlevel3manager"];

        $dt2                  = getTeamLevel2($idteamlevel3manager);
        $idteamlevel2         = $dt2["idteamlevel2"];
        $teamlevel2           = $dt2["teamlevel2"];
        $idteamlevel2manager  = $dt2["idteamlevel2manager"];
        $teamlevel2manager    = $dt2["teamlevel2manager"];

        $dt1                  = getTeamLevel1($idteamlevel2manager);
        $idteamlevel1         = $dt1["idteamlevel1"];
        $teamlevel1           = $dt1["teamlevel1"];
        $idteamlevel1manager  = $dt1["idteamlevel1manager"];
        $teamlevel1manager    = $dt1["teamlevel1manager"];
       
    }

    if ($idjabatan == 5) { //TEAM LEADER
        $dt3                  = getTeamLevel3($iduser);
        $idteamlevel3         = $dt3["idteamlevel3"];
        $teamlevel3           = $dt3["teamlevel3"];
        $idteamlevel3manager  = $dt3["idteamlevel3manager"];
        $teamlevel3manager    = $dt3["teamlevel3manager"];

        $dt2                  = getTeamLevel2($idteamlevel3manager);
        $idteamlevel2         = $dt2["idteamlevel2"];
        $teamlevel2           = $dt2["teamlevel2"];
        $idteamlevel2manager  = $dt2["idteamlevel2manager"];
        $teamlevel2manager    = $dt2["teamlevel2manager"];

        $dt1                  = getTeamLevel1($idteamlevel2manager);
        $idteamlevel1         = $dt1["idteamlevel1"];
        $teamlevel1           = $dt1["teamlevel1"];
        $idteamlevel1manager  = $dt1["idteamlevel1manager"];
        $teamlevel1manager    = $dt1["teamlevel1manager"];
       
    }

    if ($idjabatan == 4) { //CABANG
        $dt2                  = getTeamLevel2($iduser);
        $idteamlevel2         = $dt2["idteamlevel2"];
        $teamlevel2           = $dt2["teamlevel2"];
        $idteamlevel2manager  = $dt2["idteamlevel2manager"];
        $teamlevel2manager    = $dt2["teamlevel2manager"];

        $dt1                  = getTeamLevel1($idteamlevel2manager);
        $idteamlevel1         = $dt1["idteamlevel1"];
        $teamlevel1           = $dt1["teamlevel1"];
        $idteamlevel1manager  = $dt1["idteamlevel1manager"];
        $teamlevel1manager    = $dt1["teamlevel1manager"];
       
    }

    if ($idjabatan == 3) { // AREA
        $dt1                  = getTeamLevel1($iduser);
        $idteamlevel1         = $dt1["idteamlevel1"];
        $teamlevel1           = $dt1["teamlevel1"];
        $idteamlevel1manager  = $dt1["idteamlevel1manager"];
        $teamlevel1manager    = $dt1["teamlevel1manager"];
       
    }

   if ($idjabatan == 2) { // REGIONAL MANAGER
        $cek = $CI->db->query("select * from m_teamlevel1 where idteamlevel1salesmanager='$iduser' and isdeleted=0");

            if ($cek->num_rows() == 1) {
                $dtx    = $cek->row_array();
                $idteamlevel1 = $dtx["id"];
                $teamlevel1   = $dtx["nama"];
            }
       
    }


    $jab = $CI->db->query("select * from m_jabatanteamlevel where id='$idjabatan'")->row_array();
    $jabatan = !empty($jab) ? $jab["nama"] : "";

    return  array(
            "idteamlevel1" => $idteamlevel1,
            "teamlevel1" => $teamlevel1,
            "teamlevel1manager" => $teamlevel1manager,
            "idteamlevel1manager" => $idteamlevel1manager,

            "idteamlevel2" => $idteamlevel2,
            "teamlevel2" => $teamlevel2,
            "teamlevel2manager" => $teamlevel2manager,
            "idteamlevel2manager" => $idteamlevel2manager,

            "idteamlevel3" => $idteamlevel3,
            "teamlevel3" => $teamlevel3,
            "teamlevel3manager" => $teamlevel3manager,
            "idteamlevel3manager" => $idteamlevel3manager,

            "idteamlevel4" => $idteamlevel4,
            "teamlevel4" => $teamlevel4,
            "teamlevel4manager" => $teamlevel4manager,
            "idteamlevel4manager" => $idteamlevel4manager,

            "namalengkap" => $nama,
            "idjabatanteamlevel" => $idjabatan,
            "jabatanteamlevel" => $jabatan,
    );

}

function produkKompetitorShowOne($idbarang)
{
    $CI = &get_instance();
    $query = "SELECT a.id,CONCAT(a.kode,' - ',a.nama) AS barang,a.nama as justbarang,
    b.satuan,a.idsatuan,a.idkategori,a.idtype,a.idkelompok,c.kelompokbarang
    FROM m_produkkompetitor a 
    left join m_satuanbarang b on a.idsatuan=b.id
    left join m_kelompokbarang c on a.idkelompok=c.id
    WHERE a.isdeleted=0 and a.id='$idbarang'";
    $hasil = $CI->db->query($query)->row_array();
    // echo $CI->db->last_query();
    return $hasil;
}


function Getotority($idlevel, $kolom)
{
	$CI = &get_instance();

	$q = $CI->db->query("select $kolom from m_level where id='$idlevel'")->row_array();


	return ($q[$kolom] == "Y") ? true : false;
}
function tglAwalAkhir($bl,$th,$jenis = NULL){
    $dd = "$th-$bl-01";
    $last = date("t", strtotime($dd));
    if($jenis == NULL){
        $tawal = "$th-$bl-01 00:00";
        $takhir = "$th-$bl-$last 23:59:00";

    }elseif($jenis == "n"){
        $tawal = "$th-$bl-01";
        $takhir = "$th-$bl-$last";
    }

    return array("awal"=>$tawal,"akhir"=>$takhir);
}

function jmlPenjualan($date_check_in,$idsales_asdivisi,$idjabatan){
    $CI = & get_instance();

    //SMD = Idjabatan = 8 
    if($idjabatan=="8"){ //smd 
        //cek inputan PO 
        $data = $CI->db->query("select ifnull(count(id),0) as jmlpenjualan from t_inputpo where 
                                tglinvoice='$date_check_in' 
                                and idsales_asdivisi='$idsales_asdivisi' 
                                and status='C' 
                                group by idsales_asdivisi ");
        if($data->num_rows()==0){
            $jmlpenjualan = 0;
        }else{
            $dt = $data->row_array();
            $jmlpenjualan = $dt["jmlpenjualan"];
        }
    }else{ //smd 
        //cek inputan PO 
        $data = $CI->db->query("select ifnull(count(id),0) as jmlpenjualan from t_penjualanproduk where 
                                tglinvoice='$date_check_in' 
                                and idsales_asdivisi='$idsales_asdivisi' 
                                and status='C' 
                                group by idsales_asdivisi ");
        if($data->num_rows()==0){
            $jmlpenjualan = 0;
        }else{
            $dt = $data->row_array();
            $jmlpenjualan = $dt["jmlpenjualan"];
        }
    }

    return $jmlpenjualan;
}

function iemasterupdatehargawebsite($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    // $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    // 


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    $show  .= "<input type='hidden' id='action' name='action' value='$action'>";
    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");
    $arrtotal = [];

    if ($tabelinfo == "pluspajak") {
        $d = $CI->db->query("select 
                         ifnull(total,0) as total, 
                         ifnull(pajak,0) as pjk, 
                         ifnull(grandtotal,0) as gt,
                         ifnull(grandakhir,0) as grandakhir

                         from $tabelmaster where temp_id=$temp_id");
        $ada = $d->num_rows();
        $dx = $d->row_array();
        if ($ada == 0) {
            $total = 0;
            $pajak = 0;
            $grandtotal = 0;
            $potonganpembelian = 0;
            $grandakhir = 0;
        } else {
            $total = $dx["total"];
            $pajak = $dx["pjk"];
            $grandtotal = $dx["gt"];
            $potonganpembelian = 0;
            $grandakhir = $dx["grandakhir"];
        }
        $arrtotal["total"]      = convMoneyCustom($total, 0);
        $arrtotal["pajak"]      = convMoneyCustom($pajak, 0);
        $arrtotal["grandtotal"] = convMoneyCustom($grandtotal, 0);
        $arrtotal["potonganpembelian"] = convMoneyCustom($potonganpembelian, 0);
        $arrtotal["grandakhir"] = convMoneyCustom($grandakhir, 0);
        $show   .= tabeldetailpenjualanproduk($tampilkolom, $idtabel, $arrtotal);
    } else {
        $show   .= tabelbiasa($tampilkolom, $idtabel);
    }
    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}  

function jmlCall($date_check_in,$idsales_asdivisi,$idjabatan){
    $CI = & get_instance();

    $dt = $CI->db->query("select * from m_log where idsales_asdivisi='$idsales_asdivisi' and date_check_in='$date_check_in'")->num_rows();

    return $dt;

  
}

function getHargaRata2($idbarang, $iddivisi, $bulan, $tahun)
{
    $CI = &get_instance();

    $cek = $CI->db->query("select hargaperpcs from stok_bulanan where idbarang='$idbarang' and bulan='$bulan'
                           and tahun='$tahun' and iddivisi='$iddivisi'")->row_array();

    return $cek["hargaperpcs"];
}

function cssPageLevel()
{
    return   array(
        "assets/plugins/lightbox/css/lightbox.css",
        "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
        "assets/plugins/gritter/css/jquery.gritter.css",
        "assets/plugins/bootstrap-select/bootstrap-select.css",
        "assets/plugins/DataTables/media/css/dataTables.bootstrap.min.css",
        "assets/plugins/DataTables/extensions/Buttons/css/buttons.bootstrap.min.css",
        "assets/plugins/DataTables/extensions/Responsive/css/responsive.bootstrap.min.css",
        "assets/plugins/DataTables/extensions/AutoFill/css/autoFill.bootstrap.min.css",
        "assets/plugins/DataTables/extensions/ColReorder/css/colReorder.bootstrap.min.css",
        "assets/plugins/DataTables/extensions/KeyTable/css/keyTable.bootstrap.min.css",
        "assets/plugins/DataTables/extensions/RowReorder/css/rowReorder.bootstrap.min.css",
        "assets/plugins/DataTables/extensions/Select/css/select.bootstrap.min.css",
        "assets/plugins/select2/dist/css/select2.min.css",
        "assets/plugins/croppie/croppie.css",
        "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.css",
        "assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css",
        "assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.css",
        "assets/plugins/bootstrap-combobox/css/bootstrap-combobox.css",
        // "assets/plugins/x-editable-bs4/dist/bootstrap4-editable/css/bootstrap-editable.css",
        // "assets/plugins/x-editable-bs4/dist/inputs-ext/address/address.css",
        // "assets/plugins/x-editable-bs4/dist/inputs-ext/typeaheadjs/lib/typeahead.js-bootstrap.css"
    );
}

function jsPageLevel($things, $lastversion, $detail = NULL)
{
    $jspage =  array(
        "assets/plugins/lightbox/js/lightbox.min.js",
        "assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js",
        "assets/js/app/jquery.form-validator.min.js",
        "assets/plugins/croppie/croppie.js",
        "assets/plugins/bootstrap-sweetalert/sweetalert.min.js",
        "assets/plugins/bootstrap-select/bootstrap-select.min.js",
        "assets/plugins/DataTables/media/js/jquery.dataTables.js",
        "assets/plugins/DataTables/media/js/dataTables.bootstrap.min.js",
        "assets/plugins/DataTables/extensions/Buttons/js/dataTables.buttons.min.js",
        "assets/plugins/DataTables/extensions/Buttons/js/buttons.bootstrap.min.js",
        "assets/plugins/DataTables/extensions/Buttons/js/buttons.flash.min.js",
        "assets/plugins/DataTables/extensions/Buttons/js/jszip.min.js",
        "assets/plugins/DataTables/extensions/Buttons/js/pdfmake.min.js",
        "assets/plugins/DataTables/extensions/Buttons/js/vfs_fonts.min.js",
        "assets/plugins/DataTables/extensions/Buttons/js/buttons.html5.min.js",
        "assets/plugins/DataTables/extensions/Buttons/js/buttons.print.min.js",
        "assets/plugins/DataTables/extensions/Responsive/js/dataTables.responsive.min.js",
        "assets/plugins/DataTables/extensions/AutoFill/js/dataTables.autoFill.min.js",
        "assets/plugins/DataTables/extensions/ColReorder/js/dataTables.colReorder.min.js",
        "assets/plugins/DataTables/extensions/KeyTable/js/dataTables.keyTable.min.js",
        "assets/plugins/DataTables/extensions/RowReorder/js/dataTables.rowReorder.min.js",
        "assets/plugins/DataTables/extensions/Select/js/dataTables.select.min.js",
        "assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js",
        "assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js",
        "assets/js/bootstrap-filestyle.min.js",
        "assets/plugins/jquery-datatables-checkboxes/js/dataTables.checkboxes.min.js",
        "assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js",
        "assets/loading/loadingoverlay.min.js",
        "assets/plugins/highlight/highlight.common.js",
        "assets/js/demo/render.highlight.js",

        // "assets/plugins/x-editable-bs4/dist/bootstrap4-editable/js/bootstrap-editable.min.js",
        // "assets/plugins/x-editable-bs4/dist/inputs-ext/address/address.js",
        // "assets/plugins/x-editable-bs4/dist/inputs-ext/typeaheadjs/lib/typeahead.js",
        // "assets/plugins/x-editable-bs4/dist/inputs-ext/typeaheadjs/typeaheadjs.js",
        // "assets/plugins/x-editable-bs4/dist/inputs-ext/wysihtml5/wysihtml5.js",
        "assets/js/simple.money.format.js",
        "assets/js/number-divider.js",

        "assets/plugins/select2/dist/js/select2.min.js",
        "assets/js/number-divider.js",
        "assets/js/app/tabel/tabel" . $things . ".js?version=" . $lastversion,
        "assets/js/app/sevensmarts.js?version=" . $lastversion,

    );
    if ($detail == "detail") {
        $jspage[] = "assets/js/app/tabel/tabel" . $things . "Det.js?version=" . $lastversion;
    }

    return $jspage;
}
function form_checkin($ie_item, $temp_idcheckin, $attribut)
{

    $toko             = justSetIsiContent($ie_item[1], $attribut);
    $foto_check_in     = justSetIsiContent($ie_item[18], $attribut);

    return "



 <div class='row'>
 <div class='col-md-12'>
     <div class='card text-left'>
         <div class='card-block'>
         <div class='note note-danger m-b-15'>
             
             <div  class='panel panel-danger' data-sortable-id='form-stuff-9'>
             <!-- begin panel-heading -->
             <div class='panel-heading'>
                 <div class='panel-heading-btn'>
                     <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-default' data-click='panel-expand'><i class='fa fa-expand'></i></a>
                 </div>
                 <h4 class='panel-title'>SILAKAN MELAKUKAN CHECK IN</h4>
             </div>
             <!-- end panel-heading -->
             <!-- begin panel-body -->
             <div class='panel-body'>
                 <form id='formCheckIn' action='/' method='POST'>
                 <input type='hidden' name='temp_idcheckin' id='temp_idcheckin' value='$temp_idcheckin' />
                 <input type='hidden' name='lat' id='lat' value='' />
                 <input type='hidden' name='lng' id='lng' value='' />
                 <input type='hidden' name='address_data' id='address_data' value='' />
                     <fieldset>
                         <div class='form-group'>
                             $toko
                         </div>
                         <div class='form-group'>
                             $foto_check_in
                         </div>
                         <button type='submit' class='btn btn-sm btn-danger m-r-5 pull-right'>CHECK IN!</button>
                     </fieldset>
                 </form>
             </div>
             <!-- end panel-body -->
             
         </div>
         </div>
         </div>
         
     </div>
    
 </div>
</div>

";
}
function menuToko()
{
    $linkpenjualan = base_url() . "hq/Penjualanproduk";
    $linkSetorUang = base_url() . "hq/Serahuang";

    return " <!-- Buat Row, isinya 2 md --> 
  <div class='row'>

     <div class='col-md-4'>
       <div class='card card-inverse bg-gradient-blue'>
             <div class='card-block'>
                 <h4 class='card-title m-t-5 m-b-10'>Input Penjualan</h4>
                 <p class='card-text m-b-15'>Penjualan Produk. Pastikan Stok Produk Anda memenuhi</p>
                 <a href='$linkpenjualan' class='btn btn-sm btn-warning'>Input Penjualan</a>
             </div>
         </div>
     </div>

     <div class='col-md-4'>
          <div class='card card-inverse bg-gradient-purple'>
             <div class='card-block'>
                 <h4 class='card-title m-t-5 m-b-10'>Checklist Distribusi</h4>
                 <p class='card-text m-b-15'>Distribusi Produk. Catat Distribusi Produk VS Kompetitor</p>
                 <a href='javascript:;' class='btn btn-sm btn-warning'>Input Distribusi</a>
             </div>
         </div>
   </div>
     <div class='col-md-4'>
          <div class='card card-inverse bg-gradient-green'>
             <div class='card-block'>
                 <h4 class='card-title m-t-5 m-b-10'>Setor Uang</h4>
                 <p class='card-text m-b-15'>Penyetoran Uang. Catat Distribusi Produk VS Kompetitor</p>
                 <a href='$linkSetorUang' class='btn btn-sm btn-warning'>Input Setor Uang</a>
             </div>
         </div>
   </div>

  </div>

  <!-- Buat Row, isinya 2 md --> 
  <div class='row'>
  <div class='col-md-4'>
          <div class='card card-inverse bg-gradient-purple'>
             <div class='card-block'>
                 <h4 class='card-title m-t-5 m-b-10'>Input Kuesioner</h4>
                 <p class='card-text m-b-15'>Input Kuesioner. Kondisi Produk dan Toko</p>
                 <a href='javascript:;' class='btn btn-sm btn-warning'>Input Kuesioner</a>
             </div>
         </div>
   </div>

     <div class='col-md-4'>
       <div class='card card-inverse bg-gradient-green'>
             <div class='card-block'>
                 <h4 class='card-title m-t-5 m-b-10'>Input Foto Produk</h4>
                 <p class='card-text m-b-15'>Input Foto Produk. Cek Lokasi Display Produk</p>
                 <a href='javascript:;' class='btn btn-sm btn-warning'>Input Foto</a>
             </div>
         </div>
     </div>

     

  </div>";
}

function menuDistributor()
{
    $linkPembelian = base_url() . "hq/Pembelianproduk";
    $linkPengembalian = base_url() . "hq/Pembelianproduk";
    return " <!-- Buat Row, isinya 2 md --> 
    <div class='row'>
  
       <div class='col-md-6'>
         <div class='card card-inverse bg-gradient-blue'>
               <div class='card-block'>
                   <h4 class='card-title m-t-5 m-b-10'>Input Pembelian</h4>
                   <p class='card-text m-b-15'>Input Pembelian. Isi Stok Produkmu disini</p>
                   <a href='$linkPembelian' class='btn btn-sm btn-warning'>Input Pembelian</a>
               </div>
           </div>
       </div>
  
       <div class='col-md-6'>
            <div class='card card-inverse bg-gradient-purple'>
               <div class='card-block'>
                   <h4 class='card-title m-t-5 m-b-10'>Pengembalian Stok</h4>
                   <p class='card-text m-b-15'>Input Pengembalian Stok. Jika Stokmu Sisa. Input Disini</p>
                   <a href='javascript:;' class='btn btn-sm btn-warning'>Input Pengembalian</a>
               </div>
           </div>
     </div>
  
    </div>
  
  ";
}



function form_checkout($ie_item, $temp_idcheckin, $attribut, $infoLog)
{

    $namaToko = $infoLog["namaToko"];
    $typeToko = $infoLog["typeToko"];
    $time_check_in = $infoLog["time_check_in"];

    $foto_check_out               = justSetIsiContent($ie_item[19], $attribut);
    $done                         = "<span><i class='fa fa-check text-success'></i></span>";
    $notyet                       = "<span><i class='fa fa-times text-danger'></i></span>";
    $checklist_input_pembelian    = ($infoLog["input_pembelian"] == "1") ? $done : $notyet;
    $checklist_input_pengembalian = ($infoLog["input_pengembalian"] == "1") ? $done : $notyet;
    $checklist_input_penjualan    = ($infoLog["input_penjualan"] == "1") ? $done : $notyet;
    $checklist_input_distribusi   = ($infoLog["input_distribusi"] == "1") ? $done : $notyet;
    $checklist_input_foto_produk  = ($infoLog["input_foto_produk"] == "1") ? $done : $notyet;
    $checklist_input_kuesioner    = ($infoLog["input_kuesioner"] == "1") ? $done : $notyet;

    // if ($typeToko == "DISTRIBUTOR") {
    //     $statistik = " <table class='table table-borderless'>
    //                    <thead>
    //                       <tr>
    //                         <th>Transaksi</th>
    //                         <th  class='text-center'>Sdh Input</th>
    //                       </tr>
    //                    </thead>
    //                    <tbody>
    //                     <tr> 
    //                         <td>Pembelian</td>
    //                         <td class='text-center'>$checklist_input_pembelian</td>
    //                     </tr>
    //                     <tr> 
    //                         <td>Pengembalian</td>
    //                         <td class='text-center'>$checklist_input_pengembalian</td>
    //                     </tr>
    //                    </tbody>
                       
    //                 </table>";
    // } else {
    //     $statistik = " <table class='table table-borderless'>
    //                   <thead>
    //                       <tr>
    //                         <th>Transaksi</th>
    //                         <th class='text-center'>Sdh Input</th>
    //                       </tr>
    //                    </thead>
    //                    <tbody>
    //                     <tr> 
    //                         <td>Penjualan</td>
    //                         <td class='text-center'>$checklist_input_penjualan</td>
    //                     </tr>
    //                     <tr> 
    //                         <td>Distribusi</td>
    //                         <td class='text-center'>$checklist_input_distribusi</td>
    //                     </tr>
    //                     <tr> 
    //                         <td>Foto Produk</td>
    //                         <td class='text-center'>$checklist_input_foto_produk</td>
    //                     </tr>
    //                     <tr> 
    //                         <td>Kuesioner</td>
    //                         <td class='text-center'>$checklist_input_kuesioner</td>
    //                     </tr>
    //                     </tbody>
    //             </table>";
    // }
    // //    echo "ini typeToko $typeToko";
    // if ($typeToko == "TOKO") {
    //     //   echo "disini";
    //     $menu = menuToko();
    // } else {
    //     //   echo "disana";
    //     $menu = menuDistributor();
    // }

    $menu = "";
    $statistik = "";

    return "<div class='row'>
 <div class='col-md-12'>
     <div class='card text-left'>
         <div class='card-block'>
         <div class='note note-success m-b-15'>
         <h4 class='card-title '>Anda Sedang Check In di $typeToko : $namaToko </h4>
             <div class='row'>
               <div class='col-md-6'>
               <p class='card-text '>" . labelWidth("Jam Check In", "100px", "") . " : $time_check_in</p>
               <p class='card-text '>" . labelWidth("Type Toko", "100px", "") . "  : $typeToko</p>
               <p class='card-text '></p></div>
               <div class='col-md-6'>
                  <!-- $statistik -->
               </div>
             </div>
             <div class='row'>
             <div class='col-md-6'>

              <!-- $menu -->
               
             </div>

               <div class='col-md-6'>
               <div  class='panel panel-success' data-sortable-id='form-stuff-9'>
               <!-- begin panel-heading -->
               <div class='panel-heading'>
                   <div class='panel-heading-btn'>
                       <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-default' data-click='panel-expand'><i class='fa fa-expand'></i></a>
                   </div>
                   <h4 class='panel-title'>Check Out</h4>
               </div>
               <!-- end panel-heading -->
               <!-- begin panel-body -->
               <div class='panel-body'>
                   <form id='formCheckOut' action='/' method='POST'>
                   <input type='hidden' name='temp_idcheckin' id='temp_idcheckin' value='$temp_idcheckin' />
                   <input type='hidden' name='lat' id='lat' value='' />
                   <input type='hidden' name='lng' id='lng' value='' />
                   <input type='hidden' name='address_data' id='address_data' value='' />
                       <fieldset>
                           <div class='form-group'>
                               
                           </div>
                           <div class='form-group'>
                               $foto_check_out
                           </div>
                           <button type='submit' class='btn btn-sm btn-success m-r-5 pull-right'>CHECK OUT!</button>
                       </fieldset>
                   </form>
               </div>
               <!-- end panel-body -->
               
           </div>

               </div>
             
             </div>
           
         </div>
         </div>
         
     </div>
    
 </div>
</div>


";

    //  return "
    //     <div style='margin-top:10px' class='panel panel-success' data-sortable-id='form-stuff-9'>
    //                                     <!-- begin panel-heading -->
    //                                     <div class='panel-heading'>
    //                                         <div class='panel-heading-btn'>
    //                                             <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-default' data-click='panel-expand'><i class='fa fa-expand'></i></a>
    //                                             <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-success' data-click='panel-reload'><i class='fa fa-redo'></i></a>
    //                                             <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-warning' data-click='panel-collapse'><i class='fa fa-minus'></i></a>
    //                                             <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-danger' data-click='panel-remove'><i class='fa fa-times'></i></a>
    //                                         </div>
    //                                         <h4 class='panel-title'>Check In</h4>
    //                                     </div>
    //                                     <!-- end panel-heading -->
    //                                     <!-- begin panel-body -->
    //                                     <div class='panel-body'>
    //                                         <form id='formCheckIn' action='/' method='POST'>
    //                                         <input type='text' name='temp_idcheckin' id='temp_idcheckin' value='$temp_idcheckin' />
    //                                         <input type='text' name='lat' id='lat' value='' />
    //                                         <input type='text' name='lng' id='lng' value='' />
    //                                         <input type='text' name='address_data' id='address_data' value='' />
    //                                             <fieldset>
    //                                                 <div class='form-group'>
    //                                                    $toko
    //                                                 </div>
    //                                                 <div class='form-group'>
    //                                                    $foto_check_in
    //                                                 </div>
    //                                                 <button type='submit' class='btn btn-sm btn-primary m-r-5'>Go Check In!</button>
    //                                             </fieldset>
    //                                         </form>
    //                                     </div>
    //                                     <!-- end panel-body -->

    //                                 </div>";

}
function getInfoToko($idtoko)
{
    $CI = &get_instance();
    $dtToko = $CI->db->query("select * from m_toko where id='$idtoko'")->row_array();
    $idtypetoko = $dtToko["idtypelokasi"];

    if ($idtypetoko == "1") {
        $typeToko = "TOKO";
    } else {
        $typeToko = "DISTRIBUTOR";
    }

    $hasil = array("data" => $dtToko, "typeToko" => $typeToko, "idtypetoko" => $idtypetoko);

    return $hasil;
}
function ieItemJsScript($ie_master, $master, $modal = NULL, $firstcolumn = NULL)
{
    $CI = &get_instance();
    $crop_ie = "";

    //

    $crop_ie = ($modal != NULL) ? "$.fn.modal.Constructor.prototype._enforceFocus = function() {};" : "";

    $crop_ie .= "$('.formatmoney').divide({
                    delimiter:'.',
                    divideThousand:true,
                    delimiterRegExp: /[\.\,\s]/g
                });

                $(\".datetanggal\").datepicker({
                    todayHighlight: true,
                    autoclose: true,
                    orientation : \"bottom\",
                    format: \"dd/mm/yyyy\"
                });

                function isNumber(evt) {
                    evt = (evt) ? evt : window.event;
                    var charCode = (evt.which) ? evt.which : evt.keyCode;
                    var allow = \"ya\";
                    console.log(charCode);
                    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                        allow = \"tidak\";
                    }
                
                    if(charCode==44){
                        allow = \"ya\";
                    }
                
                    if(allow==\"tidak\"){
                      return false;
                    }
                    return true;
                }
      
      
      
      ";

    foreach ($ie_master as $ik) {
        $jenis = $ik["jns"];
        $label = $ik["label"];
        $id    = $ik["nm"];
        $idparentcustomquery    = isset($ik["idparentcustomquery"]) ? $ik["idparentcustomquery"] : "";
        $customquery            = isset($ik["customquery"]) ? $ik["customquery"] : ""; //$ik["customquery"];

        //dropdownParent: $('#modalM7'),
        $modalcontent = ($modal != NULL) ? "dropdownParent: $('#$modal')," : "";

        if ($jenis == "croppie") {
            $detail = $ik["croppie"];
            $cropscript = cropScript($ik);
            $image_id = $detail["data"]["image_id"];
            $modal_id = $detail["data"]["modal_id"];
            $crop_ie .= "
            $(document).on('click','#$image_id',function(e){
                $('#$modal_id').modal({
                    backdrop: 'static',
                    keyboard: false  // to prevent closing with Esc button (if you want this too)
                  })
            })

            $(document).on('shown.bs.modal','#$modal_id',function(e){
               $cropscript
            })
            ";
        } elseif ($jenis == "uploadpdf") {
            $nm_id      = $ik["nm"];
            $idupload   = $nm_id . "_uploadpdf";
            $scope      = $master["scope"];
            $controller = $master["controller"];
            $linkupload = base_url() . "Tools/upload_pdf";
            $crop_ie .= "$(document).on('change','#$idupload',function(e){
                            var ext = $('#$idupload').val().split('.').pop().toLowerCase();
                            var size = this.files[0].size;
                            var ukuran = Number(size);
                            if (ukuran > 20000000) {
                                swal('Gagal', 'Max File Size adalah 2Mb', 'warning');
                                $('#$idupload').filestyle('clear');
                            } else if ($.inArray(ext, ['pdf']) == -1) {
                                sweetAlert({
                                    title: 'Warning!',
                                    text: 'Bukan File PDF',
                                    type: 'warning'
                                });
                                $('#$idupload').filestyle('clear');
                            } else {
                                var file_data = $('#$idupload').prop('files')[0];
                                var form_data = new FormData();
                                form_data.append('file', file_data);
                                $.ajax({
                                    url: '$linkupload',
                                    dataType: 'text', // what to expect back from the PHP script, if anything
                                    cache: false,
                                    contentType: false,
                                    processData: false,
                                    data: form_data,
                                    type: 'post',
                                    success: function(msg) {
                                        console.log(msg);
                                        var hasil = JSON.parse(msg);
                                        var namafile = hasil.nama;
                                        $('#$nm_id').val(namafile);

                                        var buttonpreview = 'buttonpreview_$nm_id';
                                        $('#'+buttonpreview).removeClass('btn-danger').addClass('btn-success');
                                        $('#'+buttonpreview).addClass('previewpdf');
                                        $('#'+buttonpreview).data('file', namafile);
                                        $('#'+buttonpreview).text('Preview');
                                    }
                                });
                            }
                        });";
        } elseif ($jenis == "uploadfile") {
            $nm_id      = $ik["nm"];
            $idupload   = $nm_id . "_uploadfile";
            $scope      = $master["scope"];
            $controller = $master["controller"];
            $linkupload = base_url() . "Tools/uploadfile";
            $crop_ie .= "$(document).on('change','#$idupload',function(e){
                            var ext = $('#$idupload').val().split('.').pop().toLowerCase();
                            var size = this.files[0].size;
                            var ukuran = Number(size);
                            if (ukuran > 20000000) {
                                swal('Gagal', 'Max File Size adalah 2Mb', 'warning');
                                $('#$idupload').filestyle('clear');
                            } else {
                                var file_data = $('#$idupload').prop('files')[0];
                                var form_data = new FormData();
                                form_data.append('file', file_data);
                                $.ajax({
                                    url: '$linkupload',
                                    dataType: 'text', // what to expect back from the PHP script, if anything
                                    cache: false,
                                    contentType: false,
                                    processData: false,
                                    data: form_data,
                                    type: 'post',
                                    success: function(msg) {
                                        console.log(msg);
                                        var hasil = JSON.parse(msg);
                                        var namafile = hasil.nama;
                                        $('#$nm_id').val(namafile);

                                        var buttonpreview = 'buttonpreview_$nm_id';
                                        $('#'+buttonpreview).removeClass('btn-danger').addClass('btn-success');
                                        $('#'+buttonpreview).addClass('previewpdf');
                                        $('#'+buttonpreview).data('file', namafile);
                                        $('#'+buttonpreview).text('Preview');
                                    }
                                });
                            }
                        });";
        } elseif ($jenis == "selcustomqueryAjax") {

            $query = $ik["customquery"];
            $base_kolom = $ik["base_kolom"];
            $base_tabel = $ik["base_tabel"];
            $source_kolom = $ik["source_kolom"];
            $id    = $ik["nm"];
            $label    = $ik["label"];

            $link = base_url() . "Tools/getSelectAjax";

            $crop_ie .= "
            $('#$id').select2({
              minimumInputLength: 0,
              allowClear: true,
              cache : true,
              delay : 200,
              placeholder: 'Pilih $label',
              $modalcontent
              
              ajax: {
                 dataType: 'json',
                 type : 'POST',
                 url: '$link',
                 data: function(params) {
                   return {
                     search: params.term,
                     query : \"$query\",
                     source_kolom : \"$source_kolom\"
                   }
                 },
                 processResults: function (data, page) {
                 return {
                   results: data
                 };
               },
             }
         });
         ";
        } elseif ($idparentcustomquery != "" && $idparentcustomquery != "0" && $jenis == "selcustomquery") {
            $kolom_tabelparent      = isset($ik["idfilterparent"]) ? "" : $ik["idfilterparent"];
            $temp_idtabel = $master["temp_idtabel"];
            $onc = $CI->db->query("select * from t_buatformdetrow where temp_id=$temp_idtabel and id=$idparentcustomquery")->row_array();
            // print_r($onc);
            $nmparent = $onc["nm"];
            $base_tabel = $onc["base_tabel"];
            // $customquery = $onc["customquery"];
            $link = base_url() . $master["scope"] . "/" . $master["controller"] . "/getSubData";
            //url  : '<?php echo base_url().'hq/Inputcetakbenih/getVarietas';

            $crop_ie .= "$('#$nmparent').on('change',function(e){
                    var iditem = $(this).val();
                    $.LoadingOverlay('show');
                    $.ajax({
                      url  : '$link',
                      type : 'POST',
                      data : {iditem:iditem,customquery:'$customquery',kolom_tabelparent:'$kolom_tabelparent'},
                      success : function(msg){
                        var source = JSON.parse(msg);
                        console.log(source);
                        $.LoadingOverlay('hide');
                        $('#$id').html('').select2({data: [{id: '', text: ''}]});
                        $('#$id').html('').select2({
                          data: source,
                         // dropdownParent: $('#modalM7'),
                          allowClear: true
                        });
                        $('#$id').trigger('change');
                      }
                    })
                  })
                  ";
        } elseif ($jenis == "select2" || $jenis == "selcustomquery") {

            $crop_ie .= "$('#$id').select2({
                    placeholder: 'Pilih $label',
                    $modalcontent
                    allowClear: true
                });
                ";
        } elseif ($jenis == "selcustomqueryWithCrud") {

            $query = $ik["customquery"];
            $base_kolom = $ik["base_kolom"];
            $base_tabel = $ik["base_tabel"];
            $source_kolom = $ik["source_kolom"];
            $controller_add = $ik["controller_add"];
            $id    = $ik["nm"];
            $label    = $ik["label"];

            $link = base_url() . "Tools/getSelectAjax";

            $crop_ie .= "
            $('#$id').select2({
              minimumInputLength: 0,
              allowClear: true,
              cache : true,
              placeholder: 'Pilih $label',
              $modalcontent
              
              ajax: {
                 dataType: 'json',
                 type : 'POST',
                 url: '$link',
                 data: function(params) {
                   return {
                     search: params.term,
                     query : \"$query\",
                     source_kolom : \"$source_kolom\"
                   }
                 },
                 processResults: function (data, page) {
                 return {
                   results: data
                 };
               },
             }
         });
         ";


            $id_button_add = "add_" . $id;
            $link = base_url() . "hq/" . $master["controller"] . "/indexmini";
            if ($id_button_add == "add_idtoko") {
                $var = " var lat = $('#lat').val();
                         var lng = $('#lng').val();
                         var link = '$link/'+lat+'/'+lng;
                ";
            } else {
                $var  = "var link = '$link';";
            }

            // $id_button_add = $ik["customdata"]["id_button_add"];

            $crop_ie .= "$(document).on('click', '#$id_button_add', function (e) {
                           $var
                            $('#isiiframe').attr('src', link);
                            $('#modal_formini').modal({
                                backdrop: 'static',
                                keyboard: false // to prevent closing with Esc button (if you want this too)
                            });
                        })";
        } elseif ($jenis == "selcustomqueryWithCrudAjax") {

            $query = $ik["customquery"];
            $base_kolom = $ik["base_kolom"];
            $base_tabel = $ik["base_tabel"];
            $source_kolom = $ik["source_kolom"];
            $controller_add = $ik["controller_add"];
            $id    = $ik["nm"];
            $label    = $ik["label"];

            $link = base_url() . "Tools/getSelectAjax";

            $crop_ie .= "
            $('#$id').select2({
              minimumInputLength: 0,
              allowClear: true,
              cache : true,
              placeholder: 'Pilih $label',
              $modalcontent
              
              ajax: {
                 dataType: 'json',
                 type : 'POST',
                 url: '$link',
                 data: function(params) {
                   return {
                     search: params.term,
                     query : \"$query\",
                     source_kolom : \"$source_kolom\"
                   }
                 },
                 processResults: function (data, page) {
                 return {
                   results: data
                 };
               },
             }
         });
         ";

            $id_button_add = "add_" . $id;
            $link = base_url() . "hq/" . $controller_add . "/indexmini";
            if ($id_button_add == "add_idtoko") {
                $var = " var lat = $('#lat').val();
                    var lng = $('#lng').val();
                    var link = '$link/'+lat+'/'+lng;
           ";
            } else {
                $var  = "var link = '$link';";
            }

            // $id_button_add = $ik["customdata"]["id_button_add"];

            $crop_ie .= "$(document).on('click', '#$id_button_add', function (e) {
                      $var
                       $('#isiiframe').attr('src', link);
                       $('#modal_formini').modal({
                           backdrop: 'static',
                           keyboard: false // to prevent closing with Esc button (if you want this too)
                       });
                   })";
        }
    }
    if ($modal != NULL) {
        $crop_ie .= "
                    $(\"#$modal\").on(\"shown.bs.modal\", function() {
                        setTimeout(function() {
                            $(\"#$firstcolumn\").focus();
                        }, 200);
                    });
                    ";
    }



    $crop_ie .= "$('.selectpicker').selectpicker();
                $('.selectpicker').on( 'hide.bs.select', function ( ) {
                    $(this).trigger(\"focusout\");
                });";

    return $crop_ie;
}

function getTeam($idjabatan, $iduser)
{
    $CI = &get_instance();
    /*
        3 : REGIONAL SALES MANAGER
        4 : AREA SALES MANAGER
        5 : TEAM LEADER 
        6 : SPG
        7 : MD
        8 : SMD
        9 : MOTORIS
        */

    $idteamleader  = "";
    $teamleader    = "";

    $idarea        = "";
    $area          = "";
    $idareamanager = "";
    $areasalesmanager   = "";

    $idregional    = "";
    $regional      = "";
    $idregionalmanager = "";
    $regionalsalesmanager = "";

    $dtx = $CI->db->query("select concat(namadepan,' ',namabelakang) as nama from m_user where id='$iduser'")->row_array();
    $nama = $dtx["nama"];


    // $qq = "select a.id,concat(a.namadepan,' ',a.namabelakang) as text from m_user a left join m_jabatan b on a.idlevel=b.idlevel  where b.idparentjabatan = 5 and a.isdeleted=0 and b.isdeleted=0";

    $asSales = $CI->db->query("select id from m_jabatan where idparentjabatan=5 and id='$idjabatan'")->num_rows();

    // $idallsales = array(6, 7, 8, 9);

    // if (in_array($idjabatan, $idallsales)) { //SALES DLL
    if ($asSales>0) { //SALES DLL
        //cek di teamleaderdet
        $dt1                  = getTeamLeader($iduser);
        $idteamleader         = $dt1["idteamleader"];
        $teamleader           = $dt1["teamleader"];
        $dt2                  = getAreaData($idteamleader);
        $idarea               = $dt2["idarea"];
        $area                 = $dt2["area"];
        $areasalesmanager     = $dt2["areasalesmanager"];
        $dt3                  = getRegional($idarea);
        $idregional           = $dt3["idregional"];
        $regional             = $dt3["regional"];
        $regionalsalesmanager = $dt3["regionalsalesmanager"];
    }

    if ($idjabatan == 5) { //TEAM LEADER
        $dt2 = getAreaData($iduser);
        $idarea = $dt2["idarea"];
        $area = $dt2["area"];
        $areasalesmanager = $dt2["areasalesmanager"];
        $dt3 = getRegional($idarea);
        $idregional = $dt3["idregional"];
        $regional   = $dt3["regional"];
        $regionalsalesmanager = $dt3["regionalsalesmanager"];
    }

    if ($idjabatan == 4) { // AREA MANAGER
        $cek = $CI->db->query("select * from m_area where idareasalesmanager='$iduser' and isdeleted=0");

        if ($cek->num_rows() == 1) {
            $dtx    = $cek->row_array();
            $idarea = $dtx["id"];
            $dt3 = getRegional($idarea);
            $idregional = $dt3["idregional"];
            $regional   = $dt3["regional"];
            $regionalsalesmanager = $dt3["regionalsalesmanager"];
        }
    }

    if ($idjabatan == 3) { // REGIONAL MANAGER
        $cek = $CI->db->query("select * from m_regional where idregionalsalesmanager='$iduser' and isdeleted=0");

        if ($cek->num_rows() == 1) {
            $dtx    = $cek->row_array();
            $idregional = $dtx["id"];
        }
    }

    $jab = $CI->db->query("select * from m_jabatan where id='$idjabatan'")->row_array();
    $jabatan = !empty($jab) ? $jab["nama"] : "";

    return  array("idteamleader"      => $idteamleader,
                  "teamleader"        => $teamleader,
                  "idarea"            => $idarea,
                  "area"              => $area,
                  "idareamanager"     => $idareamanager,
                  "areasalesmanager"  => $areasalesmanager,
                  "idregional"        => $idregional,
                  "regional"          => $regional,
                  "idregionalmanager" => $idregionalmanager,
                  "regionalsalesmanager"   => $regionalsalesmanager,
                  "idjabatan" => $idjabatan,
                  "jabatan" => $jabatan,
                  "namalengkap" => $nama
            );

}

function getWilayahToko($idtoko)
{
    $CI = &get_instance();
    /*
        3 : REGIONAL SALES MANAGER
        4 : AREA SALES MANAGER
        5 : TEAM LEADER 
        6 : SPG
        7 : MD
        8 : SMD
        9 : MOTORIS
        */

    $idteamleader  = "";
    $teamleader    = "";

    $idarea        = "";
    $area          = "";
    $idareamanager = "";
    $areasalesmanager   = "";

    $idregional    = "";
    $regional      = "";
    $idregionalmanager = "";
    $regionalsalesmanager = "";


    // $qq = "select a.id,concat(a.namadepan,' ',a.namabelakang) as text from m_user a left join m_jabatan b on a.idlevel=b.idlevel  where b.idparentjabatan = 5 and a.isdeleted=0 and b.isdeleted=0";

    $asSales = $CI->db->query("select id from m_jabatan where idparentjabatan=5 and id='$idjabatan'")->num_rows();

    // $idallsales = array(6, 7, 8, 9);

    // if (in_array($idjabatan, $idallsales)) { //SALES DLL
    if ($asSales>0) { //SALES DLL
        //cek di teamleaderdet
        $dt1                  = getTeamLeader($iduser);
        $idteamleader         = $dt1["idteamleader"];
        $teamleader           = $dt1["teamleader"];
        $dt2                  = getAreaData($idteamleader);
        $idarea               = $dt2["idarea"];
        $area                 = $dt2["area"];
        $areasalesmanager     = $dt2["areasalesmanager"];
        $dt3                  = getRegional($idarea);
        $idregional           = $dt3["idregional"];
        $regional             = $dt3["regional"];
        $regionalsalesmanager = $dt3["regionalsalesmanager"];
    }

    if ($idjabatan == 5) { //TEAM LEADER
        $dt2 = getAreaData($iduser);
        $idarea = $dt2["idarea"];
        $area = $dt2["area"];
        $areasalesmanager = $dt2["areasalesmanager"];
        $dt3 = getRegional($idarea);
        $idregional = $dt3["idregional"];
        $regional   = $dt3["regional"];
        $regionalsalesmanager = $dt3["regionalsalesmanager"];
    }

    if ($idjabatan == 4) { // AREA MANAGER
        $cek = $CI->db->query("select * from m_area where idareasalesmanager='$iduser' and isdeleted=0");

        if ($cek->num_rows() == 1) {
            $dtx    = $cek->row_array();
            $idarea = $dtx["id"];
            $dt3 = getRegional($idarea);
            $idregional = $dt3["idregional"];
            $regional   = $dt3["regional"];
            $regionalsalesmanager = $dt3["regionalsalesmanager"];
        }
    }

    if ($idjabatan == 5) { // REGIONAL MANAGER
        $cek = $CI->db->query("select * from m_regional where idregionalsalesmanager='$iduser' and isdeleted=0");

        if ($cek->num_rows() == 1) {
            $dtx    = $cek->row_array();
            $idregional = $dtx["id"];
        }
    }

    $jab = $CI->db->query("select * from m_jabatan where id='$idjabatan'")->row_array();
    $jabatan = $jab["nama"];

    return  array("idteamleader"      => $idteamleader,
                  "teamleader"        => $teamleader,
                  "idarea"            => $idarea,
                  "area"              => $area,
                  "idareamanager"     => $idareamanager,
                  "areasalesmanager"  => $areasalesmanager,
                  "idregional"        => $idregional,
                  "regional"          => $regional,
                  "idregionalmanager" => $idregionalmanager,
                  "regionalsalesmanager"   => $regionalsalesmanager,
                  "idjabatan" => $idjabatan,
                  "jabatan" => $jabatan
            );

}
function getJabatanSales($idjabatan){
    $CI = & get_instance();

    if($idjabatan==""){
        $jabatan = "";
    }else{
        $cek = $CI->db->query("select nama from m_jabatan where id='$idjabatan'");
        // echo $CI->db->last_query();
        if($cek->num_rows()==0){
            // echo "-1";
            $jabatan = "";
        }else{
            // echo "-2";
            $d = $cek->row_array();
            $jabatan = $d["nama"];
        }
    }
    
    return $jabatan;
}
function validToken($token, $iduser)
{
    $CI = &get_instance();
    $kondisi = array("token" => $token, "id" => $iduser, "isdeleted" => 0);

    $CI->db->where($kondisi);
    $ada = $CI->db->get("m_user")->num_rows();

    if ($ada == 1) {
        return TRUE;
    } else {
        return FALSE;
    }
}
function getWilayahbyKelurahan($idkelurahan)
{
    $CI  = &get_instance();

    if ($idkelurahan != "") {
        $kec = $CI->db->query("select
        b.id as idkecamatan,c.id as idkabupaten,d.id as idprovinsi
        from m_kelurahan a
        left join m_kecamatan b on a.idkecamatan=b.id 
        left join m_kabupaten c on b.idkabupaten=c.id 
        left join m_provinsi d on c.idprovinsi=d.id 
        where a.id=$idkelurahan
        ")->row_array();
    } else {
        $kec["idkecamatan"] = "";
        $kec["idkabupaten"] = "";
        $kec["idprovinsi"] = "";
    }


    $data = [];
    $data["idkecamatan"] = $kec["idkecamatan"];
    $data["idkabupaten"] = $kec["idkabupaten"];
    $data["idprovinsi"] = $kec["idprovinsi"];

    return $data;
}
function kolomAjax($jns, $value)
{
    if ($jns == "decimal" || $jns == "formatmoney") {
        $value = convMoneyCustom($value, 2);
    } elseif ($jns == "croppie") {
        $link = base_url() . "assets/images/lampiran/" . $value;
        $value = " <a class='klikimage' data-link='$link' href='javascript:void(0)'>
                    <img src='$link' width='100px'>
                   </a>";
    } elseif ($jns == "date") {
        $value = tglX2Indonesia($value, 1);
    } elseif ($jns == "checkbox") {
        if ($value == "Y") {
            $value = "<div class='switcher switcher-warning'>
                        <input type='checkbox' id='checkbox' name='checkbox' value='1' checked>
                        <label for=''></label>
                    </div>";
        } else {
            $value = "<div class='switcher switcher-warning'>
                        <input type='checkbox' id='checkbox' name='checkbox' value='0' >
                        <label for=''></label>
                    </div>";
        }
    }elseif($jns == "uploadfile"){
        $linkdownload = base_url()."Tools/downloadfile/".$value;

        $value = "<a  href='$linkdownload'  class='btn btn-success btn-md'><i class='fa fa-download'></i> Download APK</a>";

        // $value = "<a href ='$linkdownload'>Download File</a>";
    }

    return $value;
}

function getDivisiById($iddivisi)
{
    $CI = &get_instance();
    $cek = $CI->db->query("select * from divisi where id='$iddivisi'")->row_array();
    $divisi = $cek["name"];
    return $divisi;
}
function getIdDivisi($divisi)
{
    $CI = &get_instance();
    $cek = $CI->db->query("select * from divisi where name='$divisi'")->row_array();
    $divisi = $cek["id"];
    return $divisi;
}

function getIdJenisLokasi($jenislokasi)
{
    $CI = &get_instance();
    $dt = $CI->db->query("select id from m_jenisdivisi where nama='$jenislokasi'")->row_array();
    return $dt["id"];
}

function updateJualKonsumen($temp_id, $tabelmaster, $tabel)
{
    $CI = &get_instance();
    $total = 0;
    $pajak = 0;
    $grandtotal = 0;
    $grandakhir = 0;
    $potongan = 0;
    $terbilang = "";

    $totalpanen     = 0;
    $totalhargajual = 0;
    $qtykirim       = 0;
    $qtyterima      = 0;

    $data      = []; //array data insert/update
    $fieldunik = []; //array for cek unik data
    $qtykirim = null;
    $hargapanen = null;
    $qtyterima = null;
    $hargajual = null;

    $c1 = $CI->db->query("select ytpajak,ifnull(potonganpembelian,0) as pot from $tabelmaster where temp_id=$temp_id");
    $cp = $c1->num_rows();
    if ($cp == 0) {
        $ytpajak = "T";
        $potongan = 0;
    } else {
        $kj = $c1->row_array();
        $ytpajak = $kj["ytpajak"];
        $potongan = $kj["pot"];
    }

    //buat perulanangan perkalian lagi 
    $CI->db->query("update $tabel set totalhargapanen = qtykirim * hargapanen,
                                        totalhargajual= qtyterima * hargajual 
                                        where temp_id=$temp_id and isdeleted=0");


    $su      = $CI->db->query("select ifnull(sum(totalhargapanen),0) as totalpanen,
                                        ifnull(sum(totalhargajual),0) as totaljual,
                                        ifnull(sum(qtykirim),0) as qtykirim,
                                        ifnull(sum(qtyterima),0) as qtyterima
                                        from $tabel where temp_id=$temp_id and isdeleted=0");

    if ($su->num_rows() > 0) {
        $suk   = $su->row_array();
        $totalpanen     = $suk["totalpanen"];
        $totaljual      = $suk["totaljual"];
        $qtykirim       = $suk["qtykirim"];
        $qtyterima      = $suk["qtyterima"];
    }


    $new["totalpanen"] = $totalpanen;
    $new["totaljual"] = $totaljual;
    $new["qtykirim"] = $qtykirim;
    $new["qtyterima"] = $qtyterima;
    $new["potonganpembelian"] = $potongan;
    $grandtotal = $totaljual - $potongan;

    if ($ytpajak == "Y") {
        $pajak = (10 / 100) * $grandtotal;
    } else {
        $pajak = 0;
    }

    $new["grandtotal"] = $totaljual;
    $new["pajak"]      = $pajak;
    $grandakhir        = $totaljual + $pajak;
    $new["grandakhir"] = $totaljual;
    $terbilang         = terbilang($grandakhir);

    ///batas

    $CI->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
    $CI->db->update("$tabelmaster", $new);

    $hasil = array("terbilang" => $terbilang, "grandtotal" => $grandtotal, "grandakhir" => $grandakhir);
    return $hasil;
}

function updateProduksi($temp_idproduksi)
{
    $CI = &get_instance();

    /*
        tothppbibit
        totjualbibit
        tothpppakan
        totjualpakan
    */

    $d1 = $CI->db->query("select sum(a.hpp * a.qty) as tothppbibit from t_ambilbibitdet a left join t_ambilbibit b on a.temp_id=b.temp_id and a.isdeleted=0 and b.status<>'O' and b.status<>'R' and b.isdeleted=0 and b.temp_idproduksi=$temp_idproduksi")->row_array();
    $d2 = $CI->db->query("select sum(a.harga * a.qty) as totjualbibit from t_ambilbibitdet a left join t_ambilbibit b on a.temp_id=b.temp_id and a.isdeleted=0 and b.status<>'O'  and b.status<>'R' and b.isdeleted=0 and b.temp_idproduksi=$temp_idproduksi")->row_array();

    $e1 = $CI->db->query("select sum(a.hpp * a.qty) as tothpppakan from t_ambilpakandet a left join t_ambilpakan b on a.temp_id=b.temp_id and a.isdeleted=0 and b.status<>'O'  and b.status<>'R' and b.isdeleted=0 and b.temp_idproduksi=$temp_idproduksi")->row_array();
    $e2 = $CI->db->query("select sum(a.harga * a.qty) as totjualpakan from t_ambilpakandet a left join t_ambilpakan b on a.temp_id=b.temp_id and a.isdeleted=0 and b.status<>'O'  and b.status<>'R' and b.isdeleted=0 and b.temp_idproduksi=$temp_idproduksi")->row_array();

    $f1 = $CI->db->query("select sum(a.qty) as totalqtypakan from t_ambilpakandet a left join t_ambilpakan b on a.temp_id=b.temp_id and a.isdeleted=0 and b.status<>'O'  and b.status<>'R' and b.isdeleted=0 and b.temp_idproduksi=$temp_idproduksi")->row_array();
    $f2 = $CI->db->query("select sum(a.qty) as qtytotalbibit from t_ambilbibitdet a left join t_ambilpakan b on a.temp_id=b.temp_id and a.isdeleted=0 and b.status<>'O'  and b.status<>'R' and b.isdeleted=0 and b.temp_idproduksi=$temp_idproduksi")->row_array();


    $g1 = $CI->db->query("select sum(a.qtykirim) as totqtykirim from t_jualkonsumendet a left join t_jualkonsumen b on a.temp_id=b.temp_id and a.isdeleted=0 and b.status<>'O' and b.status<>'R'  and b.isdeleted=0 and b.temp_idproduksi=$temp_idproduksi")->row_array();
    $g2 = $CI->db->query("select sum(a.qtyterima) as totqtyterima from t_jualkonsumendet a left join t_jualkonsumen b on a.temp_id=b.temp_id and a.isdeleted=0 and b.status<>'O' and b.status<>'R'  and b.isdeleted=0 and b.temp_idproduksi=$temp_idproduksi")->row_array();

    $h1 = $CI->db->query("select sum(a.totalhargapanen) as totalhargapanen from t_jualkonsumendet a left join t_jualkonsumen b on a.temp_id=b.temp_id and a.isdeleted=0 and b.status<>'O'  and b.status<>'R' and b.isdeleted=0 and b.temp_idproduksi=$temp_idproduksi")->row_array();
    $h2 = $CI->db->query("select sum(a.totalhargajual) as totalhargajual from t_jualkonsumendet a left join t_jualkonsumen b on a.temp_id=b.temp_id and a.isdeleted=0 and b.status<>'O'  and b.status<>'R' and b.isdeleted=0 and b.temp_idproduksi=$temp_idproduksi")->row_array();

    $i1 = $CI->db->query("select sum(a.qtykirim) as totqtykirimoutlet from t_kirimoutletdet a left join t_kirimoutlet b on a.temp_id=b.temp_id and a.isdeleted=0 and b.status<>'O' and b.status<>'R'  and b.isdeleted=0 and b.temp_idproduksi=$temp_idproduksi")->row_array();
    $i2 = $CI->db->query("select sum(a.qtyterima) as totqtyterimaoutlet from t_kirimoutletdet a left join t_kirimoutlet b on a.temp_id=b.temp_id and a.isdeleted=0 and b.status<>'O' and b.status<>'R'  and b.isdeleted=0 and b.temp_idproduksi=$temp_idproduksi")->row_array();

    $j1 = $CI->db->query("select sum(a.totalhargapanen) as totalhargapanenoutlet from t_kirimoutletdet a left join t_kirimoutlet b on a.temp_id=b.temp_id and a.isdeleted=0 and b.status<>'O'  and b.status<>'R' and b.isdeleted=0 and b.temp_idproduksi=$temp_idproduksi")->row_array();
    $j2 = $CI->db->query("select sum(a.totalhargajual) as totalhargajualoutlet from t_kirimoutletdet a left join t_kirimoutlet b on a.temp_id=b.temp_id and a.isdeleted=0 and b.status<>'O'  and b.status<>'R' and b.isdeleted=0 and b.temp_idproduksi=$temp_idproduksi")->row_array();


    $data["tothppbibit"]   = $d1["tothppbibit"];
    $data["totjualbibit"]  = $d2["totjualbibit"];

    $data["tothpppakan"]   = $e1["tothpppakan"];
    $data["totjualpakan"]  = $e2["totjualpakan"];

    $data["qtytotalpakan"] = $f1["totalqtypakan"];
    $data["qtytotalbibit"] = $f2["qtytotalbibit"];

    $data["totqtykirim"]   = $g1["totqtykirim"];
    $data["totqtyterima"]  = $g2["totqtyterima"];

    $data["totalhargapanen"] = $h1["totalhargapanen"];
    $data["totalhargajual"]  = $h2["totalhargajual"];

    $data["totqtykirimoutlet"]     = $i1["totqtykirimoutlet"];
    $data["totqtyterimaoutlet"]    = $i2["totqtyterimaoutlet"];

    $data["totalhargapanenoutlet"] = $j1["totalhargapanenoutlet"];
    $data["totalhargajualoutlet"]  = $j2["totalhargajualoutlet"];

    $CI->db->where("temp_id", $temp_idproduksi);
    $CI->db->update("t_produksi", $data);
}

function getIdHargaUmum()
{
    $CI = &get_instance();
    $data = $CI->db->query("select * from m_typeharga where type='Harga Umum'")->row_array();
    return $data["id"];
}

function btnSts($status)
{
    if ($status == "Complete") {
        $button = "<button class='btn btn-xs btn-success'>$status</button>";
    } else {
        $button = "<button class='btn btn-xs btn-danger'>$status</button>";
    }

    return $button;
}

function btnResult($result)
{
    if ($result == "Bronze") {
        $button = "<button class='btn btn-xs btn-danger'>$result</button>";
    } elseif ($result == "Silver") {
        $button = "<button class='btn btn-xs btn-grey'>$result</button>";
    } elseif ($result == "Gold A") {
        $button = "<button class='btn btn-xs btn-yellow'>$result</button>";
    } elseif ($result == "Gold B") {
        $button = "<button class='btn btn-xs btn-yellow'>$result</button>";
    } elseif ($result == "Platinum") {
        $button = "<button class='btn btn-xs btn-success'>$result</button>";
    } else {
        $button = "<button class='btn btn-xs btn-default'> - </button>";
    }

    return $button;
}
function hitungHasilSurvey($temp_idsoal, $temp_idcheckin, $idmaindealer, $iddealer, $idkelompoksoal)
{
    $CI = &get_instance();
    //hitung jml1     poin 1
    //hitung jmlmin1  poin -1
    //hitung jmlnol   poin 0

    //poin1           1 * jml1
    //poinmin1        -1 * jmlmin1
    //poinnol         0 * jmlnol

    //persen
    //statussurvey
    //result
    $kondisi = "where a.temp_id=$temp_idsoal 
                and a.temp_idcheckin=$temp_idcheckin  
                and a.idmaindealer = $idmaindealer 
                and a.iddealer = $iddealer
                and a.idkelompoksoal = $idkelompoksoal";

    $dtsoal = $CI->db->query("select ifnull(count(*),0) as jmlsoal from m_jawaban a $kondisi")->row_array();
    $jmlsoal = $dtsoal["jmlsoal"];

    $qjml1 = $CI->db->query("select sum(if(a.poin=1,1,0)) as jml from m_jawaban a $kondisi")->row_array();
    $jml1  = $qjml1["jml"];

    $qjmlmin1 = $CI->db->query("select sum(if(a.poin=-1,1,0)) as jml from m_jawaban a $kondisi")->row_array();
    $jmlmin1  = $qjmlmin1["jml"];

    $qjmlnol = $CI->db->query("select sum(if(a.poin=0,1,0)) as jml from m_jawaban a $kondisi")->row_array();
    $jmlnol  = $qjmlnol["jml"];

    $jmlinput = $jml1 + $jmlmin1 + $jmlnol;

    $poin1 = $jml1 * 1;
    $poinmin1 = $jmlmin1 * -1;
    $poinnol = $jmlnol * 0;

    $jmlpoin = $poin1 + $poinmin1 + $poinnol;

    if ($jmlpoin == 0) {
        $persen = 0;
    } else {
        $persen = $jmlpoin / $jmlinput;
    }



    if ($persen < 0) {
        $persen = 0;
    }

    $statussurvey = ($jmlinput == $jmlsoal) ? "Complete" : "Not Complete";
    $hs = $CI->db->query("select result from gradingresult where $persen >= btsbawah and $persen <= btsatas")->row_array();
    // echo $CI->db->last_query();
    $result = $hs["result"];



    if ($idkelompoksoal == 1) {
        $rekapdb = array(
            "h1_pm_jml1" => $jml1,
            "h1_pm_jmlmin1" => $jmlmin1,
            "h1_pm_jmlnol" => $jmlnol,
            "h1_pm_poin1" => $poin1,
            "h1_pm_poinmin1" => $poinmin1,
            "h1_pm_poinnol" => $poinnol,
            "h1_pm_persen" => $persen,
            "h1_pm_statussurvey" => $statussurvey,
            "h1_pm_result" => $result,
        );
    } elseif ($idkelompoksoal == 2) {
        $rekapdb = array(
            "h1_ps_jml1" => $jml1,
            "h1_ps_jmlmin1" => $jmlmin1,
            "h1_ps_jmlnol" => $jmlnol,
            "h1_ps_poin1" => $poin1,
            "h1_ps_poinmin1" => $poinmin1,
            "h1_ps_poinnol" => $poinnol,
            "h1_ps_persen" => $persen,
            "h1_ps_statussurvey" => $statussurvey,
            "h1_ps_result" => $result,
        );
    } elseif ($idkelompoksoal == 3) {
        $rekapdb = array(
            "h23_pm_jml1" => $jml1,
            "h23_pm_jmlmin1" => $jmlmin1,
            "h23_pm_jmlnol" => $jmlnol,
            "h23_pm_poin1" => $poin1,
            "h23_pm_poinmin1" => $poinmin1,
            "h23_pm_poinnol" => $poinnol,
            "h23_pm_persen" => $persen,
            "h23_pm_statussurvey" => $statussurvey,
            "h23_pm_result" => $result,
        );
    } elseif ($idkelompoksoal == 4) {
        $rekapdb = array(
            "h23_ps_jml1" => $jml1,
            "h23_ps_jmlmin1" => $jmlmin1,
            "h23_ps_jmlnol" => $jmlnol,
            "h23_ps_poin1" => $poin1,
            "h23_ps_poinmin1" => $poinmin1,
            "h23_ps_poinnol" => $poinnol,
            "h23_ps_persen" => $persen,
            "h23_ps_statussurvey" => $statussurvey,
            "h23_ps_result" => $result,
        );
    }

    $data = array(
        "jmlsoal" => $jmlsoal,
        "jml1" => $jml1,
        "jmlmin1" => $jmlmin1,
        "jmlnol" => $jmlnol,
        "jmlinput" => $jmlinput,
        "poin1" => $poin1,
        "poinmin1" => $poinmin1,
        "poinnol" => $poinnol,
        "jmlpoin" => $jmlpoin,
        "persen" => $persen,
        "statussurvey" => $statussurvey,
        "result" => $result,
        "rekapdb" => $rekapdb
    );

    return $data;
}
function getSeriesKendaraan($idserieskendaraan)
{
    $CI = &get_instance();
    $CI->db->where("id", $idserieskendaraan);
    $dt = $CI->db->get("m_serieskendaraan")->row_array();

    $series = $dt["series"];
    return $series;
}
function getTempIDJawaban($temp_id, $idkelompoksoal)
{
    $CI = &get_instance();
    $cek = $CI->db->query("select temp_id from m_masterjawaban where temp_idcheckin=$temp_id and idkelompoksoal=$idkelompoksoal");
    if ($cek->num_rows() == 0) {
        $temp_id = "tidakada";
    } else {
        $cek2 = $cek->row_array();
        $temp_id = $cek2["temp_id"];
    }
    return $temp_id;
}
function getIdKelompok($kelompoksoal)
{
    $CI = &get_instance();
    $cek = $CI->db->query("select id from m_kelompoksoal where nama='$kelompoksoal'")->row_array();
    return $cek["id"];
}


function getKelompokSoal($idkelompoksoal)
{
    $CI = &get_instance();
    $cek = $CI->db->query("select nama from m_kelompoksoal where id='$idkelompoksoal'")->row_array();
    return $cek["nama"];
}

function createKerangkaSoal($iduser, $iddealer, $temp_idcheckin, $kelompoksoal)
{
    $CI = &get_instance();

    $k1 = $CI->db->query("select * from m_kelompoksoal where nama='$kelompoksoal'")->row_array();
    $idkelompoksoal = $k1["id"];
    $k2 = infoDealer($iddealer);
    $idmaindealer = $k2["idmaindealer"];
    $idkelurahan = $k2["idkelurahan"];
    $idkecamatan = $k2["idkecamatan"];
    $idkabupaten = $k2["idkabupaten"];
    $idprovinsi = $k2["idprovinsi"];
    $temp_id = cek_id();

    $mastersoal = array(
        "iduseri" => $iduser,
        "iddealer" => $iddealer,
        "idkelompoksoal" => $idkelompoksoal,
        "idmaindealer" => $idmaindealer,
        "idkelurahan" => $idkelurahan,
        "idkecamatan" => $idkecamatan,
        "idkabupaten" => $idkabupaten,
        "idprovinsi" => $idprovinsi,
        "temp_idcheckin" => $temp_idcheckin,
        "temp_id" => $temp_id,
        "created" => date("Y-m-d H:i:s"),
        "isdeleted" => 0,
    );

    $CI->db->insert("m_masterjawaban", $mastersoal);

    $detailsoal = array(
        "iduseri" => $iduser,
        "iddealer" => $iddealer,
        "idkelompoksoal" => $idkelompoksoal,
        "idmaindealer" => $idmaindealer,
        "idkelurahan" => $idkelurahan,
        "idkecamatan" => $idkecamatan,
        "idkabupaten" => $idkabupaten,
        "idprovinsi" => $idprovinsi,
        "temp_id" => $temp_id,
        "temp_idcheckin" => $temp_idcheckin,
        "created" => date("Y-m-d H:i:s"),
        "isdeleted" => 0,
    );

    $pointsoals = $CI->db->query("select * from m_pointsoal where idkelompoksoal='$idkelompoksoal' and isdeleted=0")->result_array();
    foreach ($pointsoals as $ps) {
        $idpointsoal = $ps["id"];
        $detailsoal["idpointsoal"] = $idpointsoal;

        $subpointsoals = $CI->db->query("select * from m_subpointsoal where idpointsoal='$idpointsoal' and isdeleted=0")->result_array();
        foreach ($subpointsoals as $sp) {
            $idsubpointsoal = $sp["id"];
            $detailsoal["idsubpointsoal"] = $idsubpointsoal;
            $soals = $CI->db->query("select * from m_soalsurvey where idsubpoint='$idsubpointsoal' and isdeleted=0")->result_array();
            foreach ($soals as $sl) {
                $idsoal = $sl["id"];
                $soal = $sl["nama"];
                $detailsoal["idsoal"] = $idsoal;
                $detailsoal["soal"] = $soal;
                $CI->db->insert("m_jawaban", $detailsoal);
            }
        }
    }

    //isidetailsoal bambank



}

function infoDealer($iddealer)
{
    $CI = &get_instance();
    $dtdealer = $CI->db->query("SELECT a.*, a.kode, a.nama, i.text AS jenisdealer,c.id as idmaindealer,
                c.nama AS maindealer, d.nama AS provinsi, f.text AS kabupaten, h.text AS kecamatan, g.text AS kelurahan, a.alamat
                FROM m_dealer a
                LEFT JOIN (SELECT id,nama AS TEXT FROM m_jenisdealer WHERE isdeleted=0) i ON a.idjenisdealer = i.id
                LEFT JOIN (SELECT id,nama FROM m_maindealer WHERE isdeleted=0) c ON a.idmaindealer = c.id
                LEFT JOIN (SELECT id,nama FROM m_provinsi WHERE isdeleted=0) d ON a.idprovinsi = d.id
                LEFT JOIN (SELECT id,nama AS TEXT FROM m_kabupaten WHERE isdeleted=0) f ON a.idkabupaten = f.id
                LEFT JOIN (SELECT id,nama AS TEXT FROM m_kecamatan WHERE isdeleted=0) h ON a.idkecamatan = h.id
                LEFT JOIN (SELECT id,nama AS TEXT FROM m_kelurahan WHERE isdeleted=0) g ON a.idkelurahan = g.id
                WHERE a.isdeleted = 0 and a.id='$iddealer'")->row_array();
    return $dtdealer;
}

function lastUserRecord($iduser)
{
    $CI = &get_instance();
    $cek = $CI->db->query("select * from m_log where iduseri='$iduser' order by id desc limit 1 ");
    // echo $CI->db->last_query();
    $enableH1Premise = "disabled";
    $enableH1Process = "disabled";
    $enableH23Premise = "disabled";
    $enableH23Process = "disabled";

    $idkelompoksoalH1Premise = getIdKelompok("H1 PREMISES");
    $idkelompoksoalH1Process = getIdKelompok("H1 PROCESS");
    $idkelompoksoalH23Premise = getIdKelompok("H23 PREMISES");
    $idkelompoksoalH23Process = getIdKelompok("H23 PROCESS");


    $classH1Premise = "danger";
    $classH1Process = "danger";
    $classH23Premise = "danger";
    $classH23Process = "danger";
    $temp_id = "";
    $jenisdealer = "";
    $maindealer = "";

    $temp_idH1Premise = "";
    $temp_idH1Process = "";
    $temp_idH23Premise = "";
    $temp_idH23Process = "";


    $dealer        = "";
    $iddealer      = "";
    $idmaindealer      = "";
    $idjenisdealer = "";
    $time = "";
    $status = "";
    $statuscheck = "";
    $log = "";
    $btn_check = "";
    $id_check = "";
    $class_button = "";



    if ($cek->num_rows() == 0) {
        $log = "Belum Ada Aktifitas";
        $status = "NO ACTIVITY";
        $log = "Anda belum melakukan aktivitas";
        $btn_check = "CHECK IN";
        $id_check = "gocheckin";
        $class_button = "btn btn-sm btn-danger";
    } else {
        $cek2     = $cek->row_array();
        $status   = $cek2["status"];
        $iddealer = $cek2["iddealer"];
        $time     = $cek2["time"];
        $temp_id = $cek2["temp_id"];

        $dtdealer = infoDealer($iddealer);
        $dealer   = $dtdealer["nama"];
        $kode   = $dtdealer["kode"];
        $idjenisdealer = $dtdealer["idjenisdealer"];
        $jenisdealer = $dtdealer["jenisdealer"];
        $maindealer = $dtdealer["maindealer"];
        $idmaindealer = $dtdealer["idmaindealer"];




        $temp_idH1Premise = getTempIDJawaban($temp_id, $idkelompoksoalH1Premise);
        $temp_idH1Process = getTempIDJawaban($temp_id, $idkelompoksoalH1Process);
        $temp_idH23Premise = getTempIDJawaban($temp_id, $idkelompoksoalH23Premise);
        $temp_idH23Process = getTempIDJawaban($temp_id, $idkelompoksoalH23Process);



        if ($status == 0) {
            $statuscheck = "NO ACTIVITY";
            $log = "Anda belum melakukan aktivitas";
            $btn_check = "CHECK IN";
            $id_check = "gocheckin";
            $class_button = "btn btn-sm btn-danger";
        } elseif ($status == 1) {
            $statuscheck = "CHECK IN";
            $log    = "Anda Check In di Dealer $dealer ($kode)";
            $btn_check = "CHECK OUT";
            $id_check = "gocheckout";
            $class_button = "btn btn-sm btn-success";
        } elseif ($status == 2) {
            $statuscheck = "CHECK OUT";
            $log    = "Anda telah melakukan Check Out dari Dealer $dealer ($kode)";
            $btn_check = "CHECK IN";
            $id_check = "gocheckin";
            $class_button = "btn btn-sm btn-danger";
        }

        // echo "ini status $status";
        if ($status == 1) {
            // echo "idjenisdealer $idjenisdealer";

            if ($idjenisdealer == 1) {
                //H1 
                $enableH1Premise = "";
                $enableH1Process = "";
                $classH1Premise = "success";
                $classH1Process = "success";
            } elseif ($idjenisdealer == 2) {
                $enableH23Premise = "";
                $enableH23Process = "";
                $classH23Premise = "success";
                $classH23Process = "success";
            } elseif ($idjenisdealer == 3) {
                $enableH1Premise = "";
                $enableH1Process = "";
                $enableH23Premise = "";
                $enableH23Process = "";

                $classH1Premise = "success";
                $classH1Process = "success";
                $classH23Premise = "success";
                $classH23Process = "success";
            }
        }
    }




    $hasil = array(
        "dealer" => $dealer,
        "iddealer" => $iddealer,
        "idmaindealer" => $idmaindealer,
        "idjenisdealer" => $idjenisdealer,
        "time" => $time,
        "status" => $statuscheck,
        "log" => $log,
        "enableH1Premise" => $enableH1Premise,
        "enableH1Process" => $enableH1Process,
        "enableH23Premise" => $enableH23Premise,
        "enableH23Process" => $enableH23Process,
        "btn_check" => $btn_check,
        "id_check" => $id_check,
        "class_button" => $class_button,
        "classH1Premise" => $classH1Premise,
        "classH1Process" => $classH1Process,
        "classH23Premise" => $classH23Premise,
        "classH23Process" => $classH23Process,
        "temp_id" => $temp_id,
        "jenisdealer" => $jenisdealer,
        "maindealer" => $maindealer,
        "temp_idH1Premise" => $temp_idH1Premise,
        "temp_idH1Process" => $temp_idH1Process,
        "temp_idH23Premise" => $temp_idH23Premise,
        "temp_idH23Process" => $temp_idH23Process,
    );

    /*
         $temp_idH1Premise = getTempIDJawaban($temp_id,$idkelompoksoalH1Premise);
        $temp_idH1Process = getTempIDJawaban($temp_id,$idkelompoksoalH1Process);
        $temp_idH23Premise =getTempIDJawaban($temp_id,$idkelompoksoalH23Premise);
        $temp_idH23Process = getTempIDJawaban($temp_id,$idkelompoksoalH23Process);

        */

    return $hasil;
}

function convInputAjax($jns, $value)
{
    $CI = &get_instance();
    if ($jns == "croppie") {
        $namafile = $value;
        $src = base_url() . "assets/images/lampiran/" . $namafile;
        $tampil = "<img width='100px' src='$src' />";
        $show = $tampil;
    } elseif ($jns == "date") {
        $show = tglX2Indonesia($value);
    } else {
        $show = $value;
    }

    return $show;
}

function rekalkulasiHPS($idproyek)
{
    $CI = &get_instance();

    //Hitung Akumulasi -> per level 3, per level 2 , per level 1
    //hitung Bobot

    //hitung hps awal


    $dtlevel2 = $CI->db->query("select * from m_hps where level=2 and ytCCO=0 and idproyek='$idproyek' and isdeleted=0 group by urutlev2 ")->result_array();
    $sumLevel1 = 0;
    foreach ($dtlevel2 as $lev2) {
        $idlevel2 = $lev2["id"];
        $urutlev2 = $lev2["urutlev2"];
        $sumLevel2 = 0;
        $dtlevel3 = $CI->db->query("select * from m_hps where level=3 and urutlev2=$urutlev2 and ytCCO=0 and idproyek='$idproyek' and isdeleted=0 group by urutlev3 ")->result_array();
        foreach ($dtlevel3 as $lev3) {
            $idlevel3 = $lev3["id"];
            $urutlev3 = $lev3["urutlev3"];
            $sLev3 = $CI->db->query("select sum(ifnull(jumlah,0)) as total from m_hps where ytCCO=0 and level=4 and urutlev3='$urutlev3' and urutlev2='$urutlev2' and isdeleted=0 and idproyek='$idproyek'")->row_array();
            $sumLevel3 = $sLev3["total"];
            $CI->db->query("update m_hps set jumlah='$sumLevel3' where id='$idlevel3'");
            $sumLevel2 += $sumLevel3;
        }
        $CI->db->query("update m_hps set jumlah='$sumLevel2' where id='$idlevel2'");
        $sumLevel1 += $sumLevel2;
    }


    //hitung CCO

    $ppnHPS = $sumLevel1 * 0.1;
    $grandtotalHPS = $sumLevel1 + $ppnHPS;


    $CI->db->query("update m_proyek set ppn=$ppnHPS,grandtotal=$grandtotalHPS,dpp=$sumLevel1,hps=$sumLevel1 where id='$idproyek'");

    //setting Bobot!! 
    $alldata = $CI->db->query("select * from m_hps where idproyek='$idproyek' and isdeleted=0")->result_array();
    foreach ($alldata as $a) {
        $id     = $a["id"];
        $jumlah = $a["jumlah"];
        $bobot  = $jumlah / $sumLevel1;

        $CI->db->query("update m_hps set bobot=$bobot where id='$id'");
    }

    $dt = $CI->db->query("select * from m_proyek where id='$idproyek'")->row_array();
    $totalHPS = convMoneyCustom($dt["hps"], 0, "titik");
    $ppnHPS = convMoneyCustom($dt["ppn"], 0, "titik");
    $grandtotalHPS = convMoneyCustom($dt["grandtotal"], 0, "titik"); //grandtotalHPS

    $hasil = array("totalHPS" => $totalHPS, "ppnHPS" => $ppnHPS, "grandtotalHPS" => $grandtotalHPS);
    return $hasil;



    // $level3 = $CI->db->query("select * from m_hps where ytCCO=0 and isdeleted=0 and level=3 and idproyek='$idproyek' group by urutlev3")->result_array();
    // $totalHPS = 0;
    // foreach($level3 as $lev3){
    //     $urutlev3 = $lev3["urutlev3"];
    //     $idlev3 = $lev3["id"];

    //     //hitung jumlah per level 
    //     $Lev3 = $CI->db->query("select sum(ifnull(jumlah,0)) as total from m_hps where  ytCCO=0 and level=4 and urutlev3='$urutlev3' and isdeleted=0  and idproyek='$idproyek'")->row_array();
    //     $totalLev3 = $Lev3["total"];
    //     $CI->db->query("update m_hps set jumlah=$totalLev3 where id='$idlev3'");

    //     $totalHPS += $totalLev3;


    // }

    // $level2 = $CI->db->query("select * from m_hps where ytCCO=0 and isdeleted=0 and level=2 and idproyek='$idproyek' group by urutlev2")->result_array();

    // foreach($level2 as $lev2){
    //     $urutlev2 = $lev2["urutlev2"];
    //     $idlev2 = $lev2["id"];

    //     //hitung jumlah per level 
    //     $Lev2 = $CI->db->query("select sum(ifnull(jumlah,0)) as total from m_hps where ytCCO=0 and level=3 and urutlev2='$urutlev2' and isdeleted=0  and idproyek='$idproyek'")->row_array();
    //     $totalLev2 = $Lev2["total"];
    //     $CI->db->query("update m_hps set jumlah=$totalLev2 where id='$idlev2'");



    // }




}

function getNomoring($level, $idproyek, $urutlev2, $urutlev3, $urutlev4)
{
    $CI = &get_instance();
    $abjad = indexAbjad();
    if ($level == "2") {
        //indexAbjad
        // $urutlev2 = "";
        $urutlev3 = 0;
        $urutlev4 = 0;
        //cek di m_hps where level=2 and isdeleted=0
        $dt = $CI->db->query("select id from m_hps where isdeleted=0 and level=2 and idproyek='$idproyek'");
        $jml = $dt->num_rows();

        $hurufdepan = $abjad[$jml];

        $nomor = $hurufdepan;

        $urutlev2 = $jml + 1;
    } elseif ($level == "3") {

        $dt = $CI->db->query("select id from m_hps where isdeleted=0 and level=3 and urutlev2='$urutlev2' and idproyek='$idproyek'");
        // echo $CI->db->last_query();
        $jml = $dt->num_rows();
        $urutlev3 = $jml + 1;

        $indexAbjad = $urutlev2 - 1;
        $hurufdepan = $abjad[$indexAbjad];

        $nomor = $hurufdepan . "." . $urutlev3;



        $urutlev4 = ""; //hitung berdasar lev atasny.

    } elseif ($level == "4") {

        $dt = $CI->db->query("select id from m_hps where isdeleted=0 and level=4 and urutlev2='$urutlev2' and urutlev3='$urutlev3' and idproyek='$idproyek'");
        // echo $CI->db->last_query();
        $jml = $dt->num_rows();
        $urutlev4 = $jml + 1;

        $indexAbjad = $urutlev2 - 1;
        $hurufdepan = $abjad[$indexAbjad];

        $nomor = $hurufdepan . "." . $urutlev3 . "." . $urutlev4;
    }

    $hasil = array("nomor" => $nomor, "urutlev2" => $urutlev2, "urutlev3" => $urutlev3, "urutlev4" => $urutlev4);

    return $hasil;
}

function filterItems($items, $level)
{
    $CI = &get_instance();
    if ($level == "2") {
        $yangdipakai = array("Nomor", "Item Pekerjaan");
        $labelnama = "Nama Pekerjaan";
    } elseif ($level == "3") {
        $yangdipakai = array("Nomor", "Item Pekerjaan");
        $labelnama = "Nama Tahapan Pekerjaan";
    } elseif ($level == "4") {
        $yangdipakai = array("Nomor", "Item Pekerjaan", "Satuan", "Vol", "H.Sat");
        $labelnama = "Nama Item Pekerjaan";
    }

    // echo "ini idlevel $idlevel";
    // print_r($yangdipakai);

    $filterItems = [];
    for ($i = 0; $i < count($items); $i++) {
        $label = $items[$i]["label"];

        if ($label == "Nama") {
            $items[$i]["label"] = $labelnama;
        }

        if (in_array($label, $yangdipakai)) {
            $filterItems[] = $items[$i];
        }
    }

    return $filterItems;
}
function hitungRekap($status, $temp_id, $no, $kolompos, $kolomnominal)
{
    //hitungRekap("O",$temp_id,$pos,"pos","app");
    $CI = &get_instance();

    if ($status == "O") {
        $hitung = $CI->db->query("select ifnull($kolomnominal,0) as jumlah from budget_rekap where 
                                 temp_id=$temp_id and $kolompos=$no")->row_array();
    }

    return $hitung["jumlah"];
}
function iebudgeting($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    
    $temp_id = $master["temp_id"];


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul . " - Divisi " . $divisi;
    } else {
        $fixjudul = "Edit " . $judul . " - Divisi " . $divisi;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";

    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");

    $yAdd = $master["yAdd"];
    $status = $master["status"];
    $statusadddetail = $master["statusadddetail"];
    $yEdit = $master["yEdit"];
    $yDelete = $master["yDelete"];
    $yPrint = $master["yPrint"];

    $addDis = ($yAdd == "Y" && $status == "O") ? "" : "disabled";
    $addDetDis = ($yAdd == "Y" && $statusadddetail == "Y") ? "" : "disabled";
    $approve = "disabled";
    $editDis = ($yEdit == "Y" && $status == "O") ? "" : "disabled";
    $deleteDis = ($yDelete == "Y" && $status == "O") ? "" : "disabled";
    $printDis = $yPrint == "Y" ? "" : "disabled";

    $level = $CI->session->userdata("level");

    if ($status == "W" && $level != "KOMISARIS") {
        $addDis     = "disabled";
        $addDetDis  = "disabled";
        $approve    = "disabled";
        $editDis    = "disabled";
        $deleteDis  = "disabled";
        $printDis   = "disabled";
    } elseif ($level == "KOMISARIS" && $status == "W") {
        $approve  = "";
    }

    $href = base_url() . "hq/Budgeting/downloadTemplateBudgeting";
    $show .= "<input type='file' style='display:none' data-input='false' data-buttonText='Upload CSV PNS' id='uploadBudgeting' name='uploadBudgeting'>";

    $show .= "<div class='btn-group' style='margin-bottom:20px;margin-top:10px'>
                <button  $addDis  type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'><i class='fa fa-save'></i> Save</button>
                <a $addDetDis href='$href'  class='btn btn-success btn-md'><i class='fa fa-download'></i> Download Template</a>
                <button  $addDetDis type='button' id='klikupload' class='btn btn-warning btn-md'><i class='fa fa-upload'></i> Upload Excel Budget</button>
                <button  $addDetDis type='button' data-temp_id='$temp_id' id='kirimowner' class='btn btn-danger btn-md'><i class='fa fa-paper-plane'></i> Ajukan ke Owner</button>
                <button  $approve  type='button' data-temp_id='$temp_id' id='approvebudgeting' data-xray='posting' class='btn btn-success btn-md'><i class='fa fa-check'></i> Approve</button>
             </div>

          <div class='btn-group' style='margin-bottom:20px;margin-top:10px'>
          <button  $printDis type='button' data-temp_id='$temp_id' class='btn btn-pink btn-md cetaknota'><i class='fa fa-print'></i> Print</button>
          </div>
          ";



    //$show   .= tabeldetail2($tampilkolom,$idtabel,$arrtotal);
    $show  .= detailBudget($ie_master, $temp_id, $status);


    $show  .= "</div>";
    $show  .= form_close();


    return $show;
}
function detailBudget($ie_master, $temp_id, $status)
{
    $CI = &get_instance();
    //tampilkan data detail 
    $dtdetail = $CI->db->query("select id,posbeban,singkat,kepanjangan from budget_dasar where isdeleted=0")->result_array();
    $nav      = "<ul class='nav nav-pills mb-2'>";
    $nox      = 0;

    $kolom = array(
        array("Action", "Kode", "Kategori", "Uraian", "Sat", "Hrg Sat", "Koef", "Vol", "Jumlah"),
        array("Action", "Kode", "Kategori", "Uraian", "Sat", "Hrg Sat", "Vol", "Jumlah"),
        array("Action", "Kode", "Kategori", "Uraian", "Sat", "Hrg Sat", "Koef", "Vol", "Jumlah"),
        array("Action", "Kode", "Kategori", "Uraian", "Sat", "Hrg Sat", "Vol", "Jumlah"),
        array("Action", "Kode", "Kategori", "Uraian", "Sat", "Hrg Sat", "Vol", "Jumlah"),
        array("Action", "Kode", "Kategori", "Uraian", "Sat", "Hrg Sat", "Vol", "Jumlah"),
        array("Action", "Kode", "Kategori", "Uraian", "Sat", "Hrg Sat", "Vol", "Jumlah"),
        array("Action", "Kode", "Kategori", "Uraian", "Sat", "Hrg Sat", "Vol", "Jumlah"),
    );


    $nav .= "<li class='nav-item'>
                 <a href='#nav-posbeban-rekap' data-toggle='tab' class='nav-link active'>
                     <span class='d-sm-none'>REKAP</span>
                     <span class='d-sm-block d-none'>REKAP</span>
                 </a>
             </li>";
    foreach ($dtdetail as $d) {
        $nox++;
        $active      = ($nox == 12) ? "active" : "";
        $no          = $d["id"];
        $posbeban    = $d["posbeban"];
        $ket         = $no . ". " . $posbeban;
        $singkat     = $d["singkat"];
        $kepanjangan = $d["kepanjangan"];
        $href        = "#nav-posbeban-tab-" . $no;

        $nav .= "<li class='nav-item'>
                     <a href='$href' data-toggle='tab' class='nav-link $active'>
                         <span class='d-sm-none'>$singkat</span>
                         <span class='d-sm-block d-none'>$singkat</span>
                     </a>
                 </li>";
    }

    $nav .= "</ul>";
    $nav .= "<div class='tab-content p-15 rounded bg-white mb-4'>";



    $headkolomrekap = array("POS BEBAN", "POS BEBAN/ PENDAPATAN USAHA \n KODE AKUNTANSI", "APP", "RAPP", "%");
    $widthkolrekap = array("10%", "30%", "10%", "10%", "10%",);

    // tabel2
    // budget_master       = nobukti
    // budget_detailupload = budget yang diupload
    // budget_dasar        = master budget
    // budget_rekap        = posbeban,temp_id,idproyek,total
    // 

    $iedata = $CI->db->query("select posbeban as text,id as posbeban,singkat as nm_id from budget_dasar where isdeleted=0 order by id asc")->result_array();



    $nav .= "<div class='tab-pane fade active show' id='nav-posbeban-rekap'>
                        ";
    $nav .= "<div class='panel panel-" . PANEL_COLORTHEME . "'>
                        <div class='panel-heading'>
                         <div class='panel-heading-btn'>
                             <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-default' data-click='panel-expand'><i class='fa fa-expand'></i></a>
                             <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-success' data-click='panel-reload'><i class='fa fa-redo'></i></a>
                             <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-warning' data-click='panel-collapse'><i class='fa fa-minus'></i></a>
                             <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-danger' data-click='panel-remove'><i class='fa fa-times'></i></a>
                         </div>
                          <h4 class='panel-title'>Rekap</h4>
                         </div> <!-- panel-heading -->
                         </div> <!-- panel panel-" . PANEL_COLORTHEME . " -->
                         <div class='table-responsive'>
                           
                            <table id='user' class='table table-condensed table-bordered'>
                              <thead>
                                 <tr>";
    $ur = -1;
    foreach ($headkolomrekap as $h) {
        $ur++;
        $width = $widthkolrekap[$ur];
        $nav .= "<th class='bg-light'  style='text-align:center;width:$width' >$h</th>";
    }
    $nav .= "         </tr>";
    $nav .= "         <tr>";
    $no = 0;
    foreach ($headkolomrekap as $h) {
        $no++;
        $nav .= "<th class='bg-light' style='text-align:center'>$no</th>";
    }

    $nav .= "         </tr>
                              </thead>
                              <tbody>";
    $no = 0;
    $subtotal1_app = 0;
    $subtotal1_rapp = 0;

    foreach ($iedata as $ie) {
        $no++;
        $text      = strtoupper($ie["text"]);
        $posbeban  = $ie["posbeban"];
        $nm_id     = "rekap_app" . $posbeban;

        $posbeban_app   =  hitungRekap("O", $temp_id, $posbeban, "posbeban", "app"); //nilai app pos beban
        $subtotal1_app += $posbeban_app;
        $convPosbeban_app = convMoneyCustom($posbeban_app, 0); //tidak dipakai krn tidak text

        //hitungjumlah rapp 
        $posbeban_rapp      =  hitungTotalDetail("O", $temp_id, $posbeban); // ambil dari data upload
        $subtotal1_rapp    += $posbeban_rapp;
        $convPosbeban_rapp = convMoneyCustom($posbeban_rapp, 0);
        //cek app 


        $persen = "";
        if ($convPosbeban_app != "0") {
            $persen = convMoneyCustom(($subtotal1_rapp / $subtotal1_app) * 100, 2) . " %";
        }

        $nav .= "<tr>
                                             <td class='bg-light' style='text-align:center'>$no</td>
                                             <td class='bg-light'><b>$text</b></td>
                                             <td>
                                                 <input onkeypress='return isNumber(event)' id='$nm_id' name='$nm_id' 
                                                 data-type='text' class='form-control input-sm money' value='$convPosbeban_app'/>
                                             </td>
                                             <td style='text-align:right'><b>$convPosbeban_rapp</b></td>
                                             <td style='text-align:center'>$persen</td>
                                             </tr>
                                         ";

        //<td><input onkeypress='return isNumber(event)' value='$jmlapp'  class='form-control' id='app_$nm_id' name='app_$nm_id' /></td>

    }

    $convSubtotal1_app  = convMoneyCustom($subtotal1_app, 0);
    $convSubtotal1_rapp = convMoneyCustom($subtotal1_rapp, 0);
    $persenTot   = "";


    if ($subtotal1_app != 0) {
        $persenTot = convMoneyCustom(($subtotal1_rapp / $subtotal1_app) * 100, 2) . " %";;
    }

    //hitung subtotal
    $nav  .= "<tr  style='background-color:#55efc4'>
                                              <td></td>
                                              <td style='font-size:16px'><b>SUB TOTAL I</b></td>
                                              <td style='text-align:right;font-size:16px'><b>$convSubtotal1_app</b></td>
                                              <td style='text-align:right;font-size:16px'><b>$convSubtotal1_rapp</b></td>
                                              <td style='text-align:center;font-size:16px'><b>$persenTot</b></td>
                                            </tr>";

    //subtotal dua
    $iedata2 = $CI->db->query("select pos as text,id as pos from budget_tambahan where isdeleted=0 order by id asc")->result_array();
    $subtotal2_app = 0;
    $subtotal2_rapp = 0;
    foreach ($iedata2 as $ie) {
        $no++;
        $text      = strtoupper($ie["text"]);
        $pos       = $ie["pos"];
        $nm_id     = "rekappos_rapp" . $pos; //$ie["nm_id"];
        $nm_ida    = "rekappos_app" . $pos; //$ie["nm_id"];

        $pos_app        =  hitungRekap("O", $temp_id, $pos, "pos", "app"); //nilai app pos beban
        $subtotal2_app += $pos_app;
        $convPos_app = convMoneyCustom($pos_app, 0); //tidak dipakai krn tidak text

        //hitungjumlah rapp 
        $pos_rapp      =  hitungRekap("O", $temp_id, $pos, "pos", "rapp"); // ambil dari data upload
        $pos_app       =  hitungRekap("O", $temp_id, $pos, "pos", "app");
        $subtotal2_rapp    += $pos_rapp;
        $convPos_rapp  = convMoneyCustom($pos_rapp, 0);
        $convPos_app  = convMoneyCustom($pos_app, 0);
        //cek app 


        $persen = "";
        if ($convPos_rapp != "0" && $convPos_app != "0") {
            $persen = convMoneyCustom(($subtotal2_rapp / $subtotal2_app) * 100, 2) . " %";
        }




        $nav .= "<tr>
                                     <td class='bg-light' style='text-align:center'></td>
                                     <td class='bg-light'><b>$text</b></td>
                                   
                                     <td><input onkeypress='return isNumber(event)' id='$nm_ida' name='$nm_ida' data-type='text' class='form-control input-sm money' 
                                         value='$convPos_app'/></td>
                                     <td>
                                        <input onkeypress='return isNumber(event)' id='$nm_id' name='$nm_id' 
                                        data-type='text' class='form-control input-sm money' value='$convPos_rapp'/>
                                     </td>
                                     <td  style='text-align:center'>$persen</td>
                                     </tr>
                                 ";
    }

    $convSubtotal2_app  = convMoneyCustom($subtotal2_app, 0);
    $convSubtotal2_rapp = convMoneyCustom($subtotal2_rapp, 0);
    $persenTot2          = "";


    if ($convSubtotal2_app != "0" && $convSubtotal2_rapp != "0") {
        $persenTot2 = convMoneyCustom(($subtotal2_rapp / $subtotal2_app) * 100, 0);
    }


    $nav  .= "<tr style='background-color:#55efc4'>
                                     <td></td>
                                     <td style='font-size:16px'><b>SUB TOTAL II</b></td>
                                     <td style='text-align:right;font-size:16px'>$convSubtotal2_app</td>
                                     <td style='text-align:right;font-size:16px'><b>$convSubtotal2_rapp</b></td>
                                     <td  style='text-align:center'>$persenTot2</td>
                                 </tr>";

    $tot1dan2_app  = $subtotal1_app + $subtotal2_app;
    $tot1dan2_rapp = $subtotal1_rapp + $subtotal2_rapp;

    $convTot1dan2_app = convMoneyCustom($tot1dan2_app, 0);
    $convTot1dan2_rapp = convMoneyCustom($tot1dan2_rapp, 0);

    $persenTotal1dan2 = "";
    if ($convTot1dan2_app != "0" && $convTot1dan2_rapp != "0") {
        $persenTotal1dan2 = convMoneyCustom(($tot1dan2_rapp / $tot1dan2_app) * 100, 2) . " %";
    }

    $nav  .= "<tr>
                                 <td></td>
                                 <td style='font-size:18px'><b>TOTAL I & TOTAL II</b></td>
                                 <td  style='text-align:right;font-size:16px'><b>$convTot1dan2_app</b></td>
                                 <td  style='text-align:right;font-size:16px'><b>$convTot1dan2_rapp</b></td>
                                 <td  style='text-align:center;font-size:16px'><b>$persenTotal1dan2</b></td>
                             </tr>";



    $nav .= "      </tbody>
                            </table> <!-- table user -->
                            <button class='btn btn-md btn-info'>Simpan</button>
                         
                         </div> <!-- table-responsive -->
                         ";

    $nav .= "</div>"; //akhir rekap



    $nox = 0;
    $i = -1;
    foreach ($dtdetail as $d2) {
        $nox++;
        $i++;
        $active = ($nox == 12) ? "active show" : "";
        $no = $d2["id"];
        $posbeban = $d2["posbeban"];
        $kepanjangan = $no . ". " . $d2["kepanjangan"];

        if ($no == "1" || $no == "3") {
            $colspan = "8";
        } else {
            $colspan = "7";
        }

        $ket = $no . ". " . $posbeban;
        $href = "nav-posbeban-tab-" . $no;
        $idtabel = "data-table" . $nox;

        $total = convMoneyCustom(hitungTotalDetail($status, $temp_id, $no), 0);

        $nav .= "<div class='tab-pane fade $active' id='$href'>
                 <h4 class='m-t-5'>$kepanjangan</h4>
 
                 <button type='button' data-no='$no' id='adddetailbudgetmanual' data-temp_id='$temp_id' data-no='$no' class='btn btn-warning btn-md'><i class='fa fa-plus'></i> Add Detail $kepanjangan</button>
     
                 <table id='$idtabel' class='table table-striped table-bordered' style='width: 100%'>
                 <thead>
                     <tr>";
        foreach ($kolom[$i] as $k) {
            $nav .= "<th style='text-align:center'>$k</th>";
        }
        $nav  .=    "    </tr>
                 </thead>
                 <tbody>
                 </tbody>
                 <tfoot>
                   <td colspan='$colspan'>TOTAL</td>
                   <td style='text-align:right'><b>$total</b></td>
                 </tfoot>
             </table>";

        $nav .= "</div>";
    }

    $nav .= "</div>";

    return $nav;
}
function kalkulasiTotalRekap($temp_id)
{
    $CI   = &get_instance();
    $data = $CI->db->query("select ifnull(sum(if(jenis='1',app,0)),0) as subtotal_1app,
                                   ifnull(sum(if(jenis='1',rapp,0)),0) as subtotal_1rapp,
                                   ifnull(sum(if(jenis='2',app,0)),0) as subtotal_2app,
                                   ifnull(sum(if(jenis='2',rapp,0)),0) as subtotal_2rapp, 
                                   ifnull(sum(app),0) as grandtotal_app,
                                   ifnull(sum(rapp),0) as grandtotal_rapp
                                   from  budget_rekap where temp_id=$temp_id and isdeleted=0")->row_array();

    $update["subtotal_1app"]   = $data["subtotal_1app"];
    $update["subtotal_1rapp"]  = $data["subtotal_1rapp"];

    $subtotal_1persen = "";
    if ($data["subtotal_1app"] != "0" && $data["subtotal_1rapp"] != "0") {
        $subtotal_1persen = ($data["subtotal_1rapp"] / $data["subtotal_1app"]) * 100;
    }

    $update["subtotal_1persen"]  = $subtotal_1persen;

    $update["subtotal_2app"]   = $data["subtotal_2app"];
    $update["subtotal_2rapp"]  = $data["subtotal_2rapp"];

    $subtotal_2persen = "";
    if ($data["subtotal_2app"] != "0" && $data["subtotal_2rapp"] != "0") {
        $subtotal_2persen = ($data["subtotal_2rapp"] / $data["subtotal_2app"]) * 100;
    }

    $update["subtotal_2persen"]  = $subtotal_2persen;


    $update["grandtotal_app"]  = $data["grandtotal_app"];
    $update["grandtotal_rapp"] = $data["grandtotal_rapp"];

    $grandtotal_persen = "";
    if ($data["grandtotal_app"] != "0" && $data["grandtotal_rapp"] != "0") {
        $grandtotal_persen = ($data["grandtotal_rapp"] / $data["grandtotal_app"]) * 100;
    }

    $update["grandtotal_persen"]  = $grandtotal_persen;

    $CI->db->where("temp_id", $temp_id);
    $CI->db->update("budget_master", $update);
}
function hitungTotalDetail($status, $temp_id, $no)
{
    $CI = &get_instance();
    //jika status O -> hitung di budget_detailupload
    //jika status bukan O -> hitung di budget_detailhistory 
    // if($status=="O"){
    $hitung = $CI->db->query("select ifnull(sum(total),0) as jumlah from budget_detailupload where 
                                 temp_id=$temp_id and posbeban=$no")->row_array();

    // }

    return $hitung["jumlah"];
}
function insertOrUpdateRekap($temp_id, $no, $kolompos, $kolomnominal, $nominal, $idproyek)
{
    $CI = &get_instance();

    if ($kolompos == "posbeban") {
        $jenis = "1";
    } else {
        $jenis = "2";
    }
    $data = array("temp_id" => $temp_id, "$kolompos" => $no, "$kolomnominal" => $nominal, "idproyek" => $idproyek, "jenis" => $jenis);

    $cek = $CI->db->query("select id,$kolomnominal from budget_rekap where temp_id=$temp_id and $kolompos=$no");
    $data["isdeleted"] = 0;
    if ($cek->num_rows() == 0) {
        $data["created"] = date("Y-m-d H:i:s");
        $CI->db->insert("budget_rekap", $data);
    } else {
        $a = $cek->row_array();
        $id = $a["id"];
        $data["modified"] = date("Y-m-d H:i:s");
        $CI->db->where("id", $id);
        $CI->db->update("budget_rekap", $data);
    }
}
function getKode($posbeban, $nourut)
{
    $pj = strlen($nourut);
    if ($pj == 1) {
        $no = "00" . $nourut;
    } elseif ($pj == 2) {
        $no = "0" . $nourut;
    } else {
        $no = $nourut;
    }

    $hasil = $posbeban . "." . $no;
    return $hasil;
}

function getKodePegawai($idlevel)
{
    $CI         = &get_instance();
    $idaplikasi = getIdAplikasi();
    $jmlpegawai = $CI->db->query("select * from m_user where idlevel='$idlevel' and idaplikasi='$idaplikasi'")->num_rows();
    $l          = $CI->db->query("select kode from m_level where id='$idlevel' and idaplikasi='$idaplikasi'")->row_array();
    $kode       = $l["kode"];
    $urut       = $jmlpegawai + 1;

    return setPenomoranCustom($kode, $urut, 3);
}

function getKodeToko(){
    $CI         = & get_instance();
    $idaplikasi = getIdAplikasi();
    $jmltoko = $CI->db->query("select * from m_toko")->num_rows();
    $urut       = $jmltoko+1;
    $kode = "NOO-";
    //NOO-00001

    return setPenomoranCustom($kode,$urut,5);
}

function getKodeJasa($kode,$iddivisi){
    $CI = & get_instance();
    //$CI->db->trans_start();
    $cek = $CI->db->query("select id from temp_kode where iddivisi='$iddivisi'")->num_rows();
    if ($cek == 0) {
        $data = array("iddivisi" => $iddivisi);
        $CI->db->insert("temp_kode", $data);
    }

    $cek2 = $CI->db->query("SHOW COLUMNS FROM `temp_kode` LIKE '$kode'")->num_rows();
    if ($cek2 == 0) {
        $CI->db->query("alter table temp_kode add $kode int");
        $CI->db->query("update temp_kode set $kode=0 where iddivisi='$iddivisi'");
    }

    $tudey = date("Y-m-d");
    $cek2 = $CI->db->query("SHOW COLUMNS FROM `temp_kode` LIKE 'tudey$kode'")->num_rows();
    if ($cek2 == 0) {
        $CI->db->query("alter table temp_kode add tudey$kode date");
        $CI->db->query("update temp_kode set tudey$kode = '$tudey' where iddivisi = '$iddivisi'");
    }

    //get kode cabang 
    $kc = $CI->db->query("select kode from divisi where id='$iddivisi'")->row_array();
    $kodecabang = $kc["kode"];

    $tahun = date("y");
    $bl = date("n");
    $tgl = date("d");
    $bulan = singkatBulan($bl);


    //get urutannya.0
    //cek tudey enggak? 
    $cx = $CI->db->query("select * from temp_kode where tudey$kode='$tudey' and iddivisi='$iddivisi'")->num_rows();

    //echo "ini dibawah";//

    if ($cx == 0) {
        //echo "masuk sini bos";
        $CI->db->query("update temp_kode set tudey$kode = '$tudey',$kode = 0 where iddivisi = '$iddivisi'");
        //  echo $CI->db->last_query();
    }

    $u = $CI->db->query("select ifnull($kode,0)+1 as nomor from temp_kode where iddivisi='$iddivisi' and tudey$kode='$tudey'");
    //echo $CI->db->last_query();
    $ada = $u->num_rows();
    //echo "ini ada keselect $ada";
    if ($ada == 0) {
        $nomor = 1;
    } else {
        $j = $u->row_array();
        $nomor = $j["nomor"];
    }
    // echo $CI->db->last_query();

    //echo $CI->db->last_query();


    $urut = $nomor;

    // echo "ini nomor urutnya ".$urut;

    $CI->db->query("update temp_kode set $kode = $urut where iddivisi='$iddivisi' and tudey$kode='$tudey'");
    //  echo $CI->db->last_query();
    $nourut = getUrut($urut);

    //
    $nobukti = $kode . $tahun . $bulan . $tgl . "-" . $nourut;
    //$nobukti = $kode.$tahun.$bulan.$tgl.$kodecabang.$nourut;

    return $nobukti;
}


function convDecimal($value)
{
    if ($value == "") {
        $dt = "0.0";
    } else {
        $dt = str_replace(',', '', $value);
    }

    // $data = str_replace(',', '.', $dt);
    return $dt;
}

function  uploadPosBeban($sheetdata, $posbeban, $temp_id, $decimal, $withkoef = FALSE)
{
    $CI = &get_instance();
    //Cara Baca Sheet berdasarkan Array !! Jos
    /*  A     B     C     D     E     F     G    H
            1  0,0   0,1   0,2   0,3   0,4   0,5   0,6 
            2  1,0   1,1   1,2   1,3   1,4   1,5   1,6
            3  2,0   2,1   2,2   2,3   2,4   2,5   2,6
            4  3,0   3,1   3,2   3,3   3,4   3,5   3,6
            5  4,0   4,1   4,2   4,3   4,4   4,5   4,6
     */

    $Sukses = "Y";
    $Pesan  = "Berhasil";
    $sheet  = array("", "1.Bahan", "2.Upah", "3.Subkont", "4.Alat", "5.PNP", "6.ADM UMUM", "7.PEMASARAN", "8.BANK");

    $idkategori = "";

    for ($i = 2; $i < count($sheetdata); $i++) {
        //  echo "masuk awal";

        $nourut   = $sheetdata[$i][0];
        $baris    = $nourut + 2;
        //cek apakah sdh ada inputan sebelumnya? 

        $kode         = getKode($posbeban, $nourut);
        $kategori     = $sheetdata[$i][1];


        if ($idkategori !== "" && $kategori == "") {
            //lanjut
        } else {
            $cek = $CI->db->query("select * from kategori where kategori='$kategori' ");
            $ins = array("kategori" => $kategori, "isdeleted" => 0, "useri" => $CI->session->userdata("username"));

            if ($cek->num_rows() == 0 && $kategori != "") {
                $g = $CI->db->query("select ifnull(max(id),0)+1 as idkategori from kategori")->row_array();

                $idkategori = $g["idkategori"];
                $ins["id"]  = $idkategori;
                $ins["created"] = date("Y-m-d H:i:s");
                $CI->db->insert("kategori", $ins);
            } else {

                $d = $cek->row_array();
                $idkategori = $d["id"];
            }
        }
        $satuan  = $sheetdata[$i][3];
        $cek2    = $CI->db->query("select id from satuan where satuan='$satuan' ");
        $ins     = array("satuan" => $satuan, "isdeleted" => 0, "useri" => $CI->session->userdata("username"));

        //  echo "ini satuan : $satuan -> ";
        if ($cek2->num_rows() == 0) {
            //   echo "blm ada<br>";
            $g2 = $CI->db->query("select ifnull(max(id),0)+1 as idsatuan from satuan")->row_array();

            $idsatuan = $g2["idsatuan"];
            $ins["id"]  = $idsatuan;
            $ins["created"] = date("Y-m-d H:i:s");
            $CI->db->insert("satuan", $ins);
        } else {
            //echo "sdh ada";

            $d2 = $cek2->row_array();
            $idsatuan = $d2["id"];
        }



        $uraian       = $sheetdata[$i][2];
        //  $satuan       = $sheetdata[$i][3];
        $hargasatuan  = convDecimal($sheetdata[$i][4]);  //divalidasi harus float atau number


        if ($withkoef) {
            $k_f          = convDecimal($sheetdata[$i][5]);  //divalidasi harus ...
            $vol          = convDecimal($sheetdata[$i][6]);  //divalidasi harus ...
        } else {
            $k_f          = 1;
            $vol          = convDecimal($sheetdata[$i][5]);  //divalidasi harus ...
        }

        //validasi 
        if ($nourut == "") {
            continue;
        }


        if (!floatval($nourut)) {
            $Sukses = "T";
            $possheet = $sheet[$posbeban];
            $Pesan  = "Sheet $possheet, Cek Kolom 'No Urut' baris ke-$baris , No Urut : $nourut , Bukan Angka";
            break;
        }

        if ($uraian == "") {
            $Sukses = "T";
            $possheet = $sheet[$posbeban];
            $Pesan  = "Sheet $possheet, Cek Kolom 'Uraian' baris ke-$baris , Uraian Tidak Boleh Kosong";
            break;
        }

        if ($satuan == "") {
            $Sukses = "T";
            $possheet = $sheet[$posbeban];
            $Pesan  = "Sheet $possheet, Cek Kolom 'Satuan' baris ke-$baris , Satuan Tidak Boleh Kosong";
            break;
        }

        if (!floatval($hargasatuan)) {
            $hargasat = $sheetdata[$i][4];
            $Sukses = "T";
            $possheet = $sheet[$posbeban];
            $Pesan  = "Sheet $possheet, Cek Kolom 'Harga Satuan' baris ke-$baris , Harga Satuan : $hargasat, bukan angka";
            break;
        }

        if (!floatval($vol)) {
            $Sukses = "T";
            $possheet = $sheet[$posbeban];
            $Pesan  = "Sheet $possheet, Cek Kolom 'Volume' baris ke-$baris , Volume : $vol, bukan angka atau decimal";
            break;
        }

        if (!floatval($k_f)) {
            $Sukses = "T";
            $possheet = $sheet[$posbeban];
            $Pesan  = "Sheet $possheet, Cek Kolom 'Koefisien' baris ke-$baris , Koefisien : $k_f, bukan angka atau decimal";
            break;
        }

        // echo $Sukses." ".$Pesan;

        if ($Sukses == "Y") {

            $data["temp_id"]  = $temp_id;
            $data["posbeban"] = $posbeban;
            $xx = $CI->db->query("select idproyek from budget_master where temp_id=$temp_id")->row_array();
            $data["idproyek"] = $xx["idproyek"];
            $data["kode"]     = $kode;
            $data["nourut"]   = $nourut;
            $data["idkategori"] = $idkategori;
            $data["idsatuan"] = $idsatuan;
            $data["uraian"]   = $uraian;
            //  $data["satuan"]   = $satuan;
            $data["hargasatuan"] = $hargasatuan;
            $data["k_f"]         = $k_f;
            $data["vol"]         = $vol;
            $total               = floatval($hargasatuan) * floatval($vol) * floatval($k_f);
            $data["total"]       = $total;
            $data["isdeleted"]   = 0;
            $data["uploaded"]    = date("Y-m-d H:i:s");
            $data["useru"]       = $CI->session->userdata("username");

            $kondisi = ["temp_id" => $temp_id, "posbeban" => $posbeban, "nourut" => $nourut, "uraian" => $uraian];
            $CI->db->where($kondisi);
            $ada = $CI->db->get("budget_detailupload");
            if ($ada->num_rows() > 0) {
                $ono      = $ada->row_array();
                $iddetail = $ono["id"];

                $CI->db->where("id", $iddetail);
                $CI->db->update("budget_detailupload", $data);
            } else {
                $CI->db->insert("budget_detailupload", $data);
            }

            //     echo $CI->db->last_query();

        }


        // $nama = $sheetData[$i]['1'];
        // $kelas = $sheetData[$i]['2'];
        // $alamat = $sheetData[$i]['3'];

        // $alldata .= "$nama , $kelas , $alamat <br>";
    }

    $hasil = ["Sukses" => $Sukses, "Pesan" => $Pesan];
    return $hasil;
}

function getLayout($jenis, $idcetak, $kolom)
{
    $CI = &get_instance();
    $query = "select a.$kolom as value from m_layout a left join m_jeniscetak b on a.idjenis=b.id where b.nama='$jenis'";
    $data = $CI->db->query($query)->row_array();

    $value = $data["value"];
    return $value;
}
function getInfoAnggaran($group, $id, $kolom)
{
    $CI = &get_instance();
    if ($group == "unit") {
        $tabel = "m_unit";
    } elseif ($group == "program") {
        $tabel = "m_bidangprogram";
    } elseif ($group == "kegiatan") {
        $tabel = "m_kegiatan";
    }

    $data = $CI->db->query("select $kolom as text from $tabel where id=$id")->row_array();
    return $data["text"];
}
function kalkulasiKegiatan($tahun, $idkegiatan, $temp_id)
{
    $CI = &get_instance();
    //cek total 
    $keg = $CI->db->query("select sum(ifnull(murni,0)) as murni,
                           sum(ifnull(perubahan,0)) as perubahan,
                           sum(ifnull(murni,0))+sum(ifnull(perubahan,0)) as totalanggaran 
                           from t_masteranggarantahunandet where idkegiatan='$idkegiatan' 
                           and jenis='S' and tahun='$tahun' and temp_id=$temp_id")->row_array();
    // echo $CI->db->last_query();
    $data = [];
    $data["murni"] = $keg["murni"];
    $data["perubahan"] = $keg["perubahan"];
    $data["totalanggaran"] = $keg["totalanggaran"];
    return $data;
}

function kalkulasiProgram($tahun, $idprogram, $temp_id)
{
    $CI = &get_instance();

    //cek total 
    $keg = $CI->db->query("select sum(ifnull(murni,0)) as murni,
                           sum(ifnull(perubahan,0)) as perubahan,
                           sum(ifnull(murni,0))+sum(ifnull(perubahan,0)) as totalanggaran 
                           from t_masteranggarantahunandet where idprogram='$idprogram' 
                           and jenis='K' and tahun='$tahun'  and temp_id=$temp_id")->row_array();
    $data = [];
    $data["murni"] = $keg["murni"];
    $data["perubahan"] = $keg["perubahan"];
    $data["totalanggaran"] = $keg["totalanggaran"];
    return $data;
    // $kondisi = ["id"=>$iddetail];
    // $CI->db->where($kondisi);
    // $CI->db->update("t_masteranggarantahunandet",$data);

}

function kalkulasiUnit($tahun, $idunit, $temp_id)
{
    $CI = &get_instance();

    //cek total 
    $keg = $CI->db->query("select sum(ifnull(murni,0)) as murni,
                           sum(ifnull(perubahan,0)) as perubahan,
                           sum(ifnull(murni,0))+sum(ifnull(perubahan,0)) as totalanggaran 
                           from t_masteranggarantahunandet where idunit='$idunit' 
                           and jenis='P' and tahun='$tahun'  and temp_id=$temp_id")->row_array();
    $data = [];
    $data["murni"]         = $keg["murni"];
    $data["perubahan"]     = $keg["perubahan"];
    $data["totalanggaran"] = $keg["totalanggaran"];
    return $data;
    // $kondisi = ["id"=>$iddetail];
    // $CI->db->where($kondisi);
    // $CI->db->update("t_masteranggarantahunandet",$data);


}

function kalkulasiAnggaran($tahun, $temp_id)
{
    $CI = &get_instance();

    //cek total 
    $keg = $CI->db->query("select sum(ifnull(murni,0)) as murni,
                           sum(ifnull(perubahan,0)) as perubahan,
                           sum(ifnull(murni,0))+sum(ifnull(perubahan,0)) as totalanggaran 
                           from t_masteranggarantahunandet where
                           jenis='I' and tahun='$tahun'  and temp_id=$temp_id")->row_array();
    $data = [];
    $data["murni"]         = $keg["murni"];
    $data["perubahan"]     = $keg["perubahan"];
    $data["totalanggaran"] = $keg["totalanggaran"];
    return $data;
    // $kondisi = ["id"=>$iddetail];
    // $CI->db->where($kondisi);
    // $CI->db->update("t_masteranggarantahunandet",$data);


}



function getParentProgram($idkegiatan)
{
    $CI = &get_instance();
    $dt = $CI->db->query("select idprogram from m_kegiatan where id=$idkegiatan")->row_array();
    return $dt["idprogram"];
}
function getParentInduk($idprogram)
{
    $CI = &get_instance();
    $dt = $CI->db->query("select idunit from m_bidangprogram where id=$idprogram")->row_array();
    return $dt["idunit"];
}

function getSpaseCellTabel($levelsoal)
{

    $scala = 8;

    $lebar = $scala * $levelsoal;
    $lebar += 4;
    return $lebar;
}
function getFixWidths($array, $levelsoal, $jenis)
{

    $scala = 8;
    if ($jenis == "width") {
        // echo "level soal $levelsoal -";
        $panjang = $array[1];
        //  echo " ini panjangbefore $panjang";
        $pengurang = ($levelsoal - 1) * $scala;

        // echo " ini pengurang $pengurang ";
        $newpanjang = $panjang - $pengurang;
        // echo "ini panjang sekarang $newpanjang <br>";
        $array[1] = $newpanjang;
        // $array[1] = $panjang - ($levelsoal*5);
    }


    if ($levelsoal > 1) {
        for ($i = 1; $i < $levelsoal; $i++) {
            if ($jenis == "width") {
                array_unshift($array, $scala);
            } elseif ($jenis == "align") {
                array_unshift($array, "L");
            } elseif ($jenis == "data") {
                array_unshift($array, "");
            }
        }
    }

    if ($jenis == "width") {
        // print_r($array);
    }

    return $array;
}

function indexAbjad()
{
    return [
        "A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", 'M', 'N', "O", "P", "Q", "R", "S", "T", "U", "V", "W", "X", "Y", "Z", "AA",
        "AB",
        "AC",
        "AD",
        "AE",
        "AF",
        "AG",
        "AH",
        "AI",
        "AJ",
        "AK",
        "AL",
        "AM",
        "AN",
        "AO",
        "AP",
        "AQ",
        "AR",
        "AS",
        "AT",
        "AU",
        "AV",
        "AW",
        "AX",
        "AY",
        "AZ",
        "BA",
        "BB",
        "BC",
        "BD",
        "BE",
        "BF",
        "BG",
        "BH",
        "BI",
        "BJ",
        "BK",
        "BL",
        "BM",
        "BN",
        "BO",
        "BP",
        "BQ",
        "BR",
        "BS",
        "BT",
        "BU",
        "BV",
        "BW",
        "BX",
        "BY",
        "BZ",
        "CA",
        "CB",
        "CC",
        "CD",
        "CE",
        "CF",
        "CG",
        "CH",
        "CI",
        "CJ",
        "CK",
        "CL",
        "CM",
        "CN",
        "CO",
        "CP",
        "CQ",
        "CR",
        "CS",
        "CT",
        "CU",
        "CV",
        "CW",
        "CX",
        "CY",
        "CZ",
        "DA",
        "DB",
        "DC",
        "DD",
        "DE",
        "DF",
        "DG",
        "DH",
        "DI",
        "DJ",
        "DK",
        "DL",
        "DM",
        "DN",
        "DO",
        "DP",
        "DQ",
        "DR",
        "DS",
        "DT",
        "DU",
        "DV",
        "DW",
        "DX",
        "DY",
        "DZ",
        "EA",
        "EB",
        "EC",
        "ED",
        "EE",
        "EF",
        "EG",
        "EH",
        "EI",
        "EJ",
        "EK",
        "EL",
        "EM",
        "EN",
        "EO",
        "EP",
        "EQ",
        "ER",
        "ES",
        "ET",
        "EU",
        "EV",
        "EW",
        "EX",
        "EY",
        "EZ",
        "FA",
        "FB",
        "FC",
        "FD",
        "FE",
        "FF",
        "FG",
        "FH",
        "FI",
        "FJ",
        "FK",
        "FL",
        "FM",
        "FN",
        "FO",
        "FP",
        "FQ",
        "FR",
        "FS",
        "FT",
        "FU",
        "FV",
        "FW",
        "FX",
        "FY",
        "FZ",
        "GA",
        "GB",
        "GC",
        "GD",
        "GE",
        "GF",
        "GG",
        "GH",
        "GI",
        "GJ",
        "GK",
        "GL",
        "GM",
        "GN",
        "GO",
        "GP",
        "GQ",
        "GR",
        "GS",
        "GT",
        "GU",
        "GV",
        "GW",
        "GX",
        "GY",
        "GZ",



    ];
}
function getNoSoal($jenisurut, $nourutsoal)
{

    $urutAbjad = indexAbjad();
    //jenis urut 1 = A,B,C , 2. a,b,c  3. 1,2,3
    if ($jenisurut == "1") {
        $nosoal = $urutAbjad[$nourutsoal];
    } elseif ($jenisurut == "2") {
        $nosoal = strtolower($urutAbjad[$nourutsoal]);
    } else {
        $nosoal = $nourutsoal + 1;
    }

    return $nosoal;
}

function valTabel($tabel, $kolom, $kolomsyarat, $valuesyarat)
{
    $CI = &get_instance();
    $cari = $CI->db->query("select $kolom from $tabel where $kolomsyarat='$valuesyarat' limit 1 ")->row_array();
    // echo $CI->db->last_query();
    $hasil = $cari["$kolom"];
    return $hasil;
}
function kirimEmail($data)
{

    $CI = &get_instance();
    $CI->load->library("phpmailer");
    $mail = $CI->phpmailer->load();

    $base_url = base_url();


    $emailtujuan   = $data["emailtujuan"];
    $judul         = $data["judul"];
    $namapengirim  = $data["namapegirim"];
    $isi           = $data["isicontent"];
    $telp          = $data["telp"];
    $bidang        = $data["bidang"];
    $linkpdf       = "berkas/pdf/" . $data["linkpdf"];
    $filename      = "lampiran.pdf";
    $username      = $data["username"];
    $pass          = $data["pass"];
    $dari          = $data["dari"];
    $alamat        = $data["alamat"];
    $urlaplikasi   = $data["urlaplikasi"];
    $urlfacebook   = $data["urlfacebook"];
    $urltwiter     = $data["urltwiter"];
    $urlinstagram  = $data["urlinstagram"];
    $urlyoutube    = $data["urlyoutube"];
    $bgimage       = $data["bgimage"];
    $logo          = $data["logo"];
    $imgfacebook   = $data["imgfacebook"];
    $imgtwiter     = $data["imgtwiter"];
    $imginstagram  = $data["imginstagram"];
    $imgyoutube    = $data["imgyoutube"];
    $emailpengirim    = $data["emailpengirim"];
    $passwordpengirim    = $data["passwordpengirim"];
    $namaperusahaan    = $data["namaperusahaan"];

    try {
        //Server settings
        $mail->SMTPDebug = 0; //2; // Enable verbose debug output
        $mail->isSMTP(); // Set mailer to use SMTP
        $mail->Host = 'smtp.gmail.com'; // Specify main and backup SMTP servers
        $mail->SMTPAuth = true; // Enable SMTP authentication
        //  $mail->Username = 'hipentadiskopnakerbyl@gmail.com'; // SMTP username
        $mail->Username = $emailpengirim; //'hipentadiskopnakerbyl@gmail.com'; // SMTP username
        $mail->Password = $passwordpengirim; //'Kenzy2907'; // SMTP password
        $mail->SMTPSecure = 'tls'; // Enable TLS encryption, `ssl` also accepted
        $mail->Port = 587; // TCP port to connect to

        //Recipients
        $mail->setFrom("$emailpengirim", 'PT Alpen Food Industry');
        $mail->addAddress($emailtujuan, $namaperusahaan); // Add a reci

        $mail->isHTML(true); // Set email format to HTML
        $mail->Subject = $judul;
        //  
        $body = file_get_contents('emailtemplatenaker/index.html');

        // data yg dikirim ke phtml
        $email_vars = array(
            "baseurl"           => $base_url,
            "tanggal"           => date("Y-m-d"),
            "tahun"             => date("Y"),
            "judul"             => $judul,
            "namapengirim"      => $namapengirim,
            "isicontent"        => $isi,
            "telp"              => $telp,
            "username"          => $username,
            "pass"              => $pass,
            "dari"              => $dari,
            "bidang"            => $bidang,
            "alamat"            => $alamat,
            "urlaplikasi"       => $urlaplikasi,
            "urlfacebook"       => $urlfacebook,
            "urltwiter"         => $urltwiter,
            "urlinstagram"      => $urlinstagram,
            "urlyoutube"        => $urlyoutube,
            "bgimage"           => $bgimage,
            "logo"              => $logo,
            "imgfacebook"       => $imgfacebook,
            "imgtwiter"         => $imgtwiter,
            "imginstagram"      => $imginstagram,
            "imgyoutube"        => $imgyoutube,
        );
        //  mencari di file
        if (isset($email_vars)) {
            foreach ($email_vars as $k => $v) {
                $body = str_replace('{' . strtoupper($k) . '}', $v, $body);
            }
        }

        $mail->Body = $body;
        // $mail->AddAttachment($linkpdf, $name = $filename,  $encoding = 'base64', $type = 'application/pdf');

        if (!$mail->Send()) {
            return "error : " . $mail->ErrorInfo;
        } else {
            return "berhasil";
            //send to server
        }
        return true;
    } catch (Exception $e) {
        return "error " . $mail->ErrorInfo;
    }
}

function kirimEmailKonfirmasi($data)
{

    $CI = &get_instance();
    $CI->load->library("phpmailer");
    $mail = $CI->phpmailer->load();

    $base_url = base_url();

    /*
     $data = [
                        "emailpengirim"    => "$sendEmailPengirim",
                        "passwordpengirim" => "Kenzy2907",
                        "emailtujuan"      => "$email",
                        "namaperusahaan"   => "$namaperusahaan",
                        "judul"            =>  $judul,
                        "namapegirim"      => "Dinas Koperasi dan Tenaga Kerja Boyolali",
                        "isicontent"       => $deskripsi,
                      
                        "alamat"           => "Kompleks Perkantoran Terpadu, Jl. Nusantara, Tegalarum, Kemiri, Mojosongo, Boyolali Regency, Central Java 57482",
                       
                        "linkpdf"          => "$linkpdf",
                        "urlaplikasi"      => "https://7smarts.id/",
                        "urlfacebook"      => "https://id-id.facebook.com/",
                        "urltwiter"        => "https://twitter.com/",
                        "urlinstagram"     => "https://www.instagram.com/",
                        "urlyoutube"       => "https://www.youtube.com/",
                        "bgimage"          => "https://i.imgur.com/QiQTGKV.png",
                        "logo"             => "https://i.imgur.com/0Gk6jU4.png",
                        "imgfacebook"      => "https://i.imgur.com/4wjEnEx.png",
                        "imgtwiter"        => "https://i.imgur.com/uARzhv9.png",
                        "imginstagram"     => "https://i.imgur.com/Ot45ejR.png",
                        "imgyoutube"       => "https://i.imgur.com/3E83VhN.png",
                ];

    */

    $emailtujuan   = $data["emailtujuan"];
    $judul         = $data["judul"];
    $namapengirim  = $data["namapegirim"];
    $isi           = $data["isicontent"];

    $linkpdf        = $data["linkpdf"];
    $filename       = "lampiran_" . $judul . ".pdf";

    $alamat        = $data["alamat"];
    $urlaplikasi   = $data["urlaplikasi"];
    $urlfacebook   = $data["urlfacebook"];
    $urltwiter     = $data["urltwiter"];
    $urlinstagram  = $data["urlinstagram"];
    $urlyoutube    = $data["urlyoutube"];
    $bgimage       = $data["bgimage"];
    $logo          = $data["logo"];
    $imgfacebook   = $data["imgfacebook"];
    $imgtwiter     = $data["imgtwiter"];
    $imginstagram  = $data["imginstagram"];
    $imgyoutube    = $data["imgyoutube"];
    $emailpengirim    = $data["emailpengirim"];
    $passwordpengirim    = $data["passwordpengirim"];
    $namaperusahaan    = $data["namaperusahaan"];

    try {
        //Server settings
        $mail->SMTPDebug = 0; //2; // Enable verbose debug output
        $mail->isSMTP(); // Set mailer to use SMTP
        $mail->Host = 'smtp.gmail.com'; // Specify main and backup SMTP servers
        $mail->SMTPAuth = true; // Enable SMTP authentication
        //  $mail->Username = 'hipentadiskopnakerbyl@gmail.com'; // SMTP username
        $mail->Username = $emailpengirim; //'hipentadiskopnakerbyl@gmail.com'; // SMTP username
        $mail->Password = $passwordpengirim; //'Kenzy2907'; // SMTP password
        $mail->SMTPSecure = 'tls'; // Enable TLS encryption, `ssl` also accepted
        $mail->Port = 587; // TCP port to connect to

        //Recipients
        $mail->setFrom('hipentadiskopnakerbyl@gmail.com', 'DISKOPNAKER KABUPATEN BOYOLALI-APLIKASI HIPENTA');
        $mail->addAddress($emailtujuan, $namaperusahaan); // Add a reci

        $mail->isHTML(true); // Set email format to HTML
        $mail->Subject = $judul;
        //  
        $body = file_get_contents('emailtemplatenaker/indexkonfirmasi.html');

        // data yg dikirim ke phtml
        $email_vars = array(
            "baseurl"           => $base_url,
            "tanggal"           => date("Y-m-d"),
            "tahun"             => date("Y"),
            "judul"             => $judul,
            "namapengirim"      => $namapengirim,
            "isicontent"        => $isi,
            "alamat"            => $alamat,
            "urlaplikasi"       => $urlaplikasi,
            "urlfacebook"       => $urlfacebook,
            "urltwiter"         => $urltwiter,
            "urlinstagram"      => $urlinstagram,
            "urlyoutube"        => $urlyoutube,
            "bgimage"           => $bgimage,
            "logo"              => $logo,
            "imgfacebook"       => $imgfacebook,
            "imgtwiter"         => $imgtwiter,
            "imginstagram"      => $imginstagram,
            "imgyoutube"        => $imgyoutube,
        );
        //  mencari di file
        if (isset($email_vars)) {
            foreach ($email_vars as $k => $v) {
                $body = str_replace('{' . strtoupper($k) . '}', $v, $body);
            }
        }

        $mail->Body = $body;
        $mail->AddAttachment($linkpdf, $name = $filename,  $encoding = 'base64', $type = 'application/pdf');

        if (!$mail->Send()) {
            return "error : " . $mail->ErrorInfo;
        } else {
            return "berhasil";
            //send to server
        }
        return true;
    } catch (Exception $e) {
        return "error " . $mail->ErrorInfo;
    }
}

function fixSpace2WordsRight($pjtotal, $value1, $value2)
{
    // 20 
    //        20 orang
    $pjvalue1 = strlen($value1);
    $pjvalue2 = strlen($value2);
    $panjang = $pjvalue1 + $pjvalue2 + 2;
    $spasi   = getSpasi($pjtotal - $panjang);
    $hasil   = $spasi . $value1 . "  " . $value2;
    return $hasil;
}

function fixSpace($pjtotal, $pjvalue, $value, $align)
{
    $pjspasi = $pjtotal - $pjvalue;
    $spasi   = getSpasi($pjspasi);

    if ($align == "left") {
        $hasil   = $value . $spasi;
    } else {
        $hasil   = $spasi . $value;
    }

    return $hasil;
}

function fixSpace2($pjtotal, $value, $align)
{
    $pjvalue = strlen($value);
    $pjspasi = $pjtotal - $pjvalue;
    $spasi   = getSpasi2($pjspasi);

    if ($align == "left") {
        $hasil   = $value . $spasi;
    } else {
        $hasil   = $spasi . $value;
    }

    return $hasil;
}

function getSpasi($pjspasi)
{
    $spasi = "";
    for ($i = 0; $i < $pjspasi; $i++) {
        $spasi .= " ";
    }
    return $spasi;
}

function labelWidth($value, $width, $class)
{
    return "<label class='$class' style='width:$width' >$value</label>";
}

function getSpasi2($pjspasi)
{
    $spasi = "";
    for ($i = 0; $i < $pjspasi; $i++) {
        $spasi .= "&nbsp";
    }
    return $spasi;
}

function getJasaSPV($idaplikasi)
{
    $CI = &get_instance();
    $d = $CI->db->query("select jasamami from identitas where idaplikasi='$idaplikasi'")->row_array();
    return $d["jasamami"];
}
function getJasaKaryawan($idaplikasi)
{
    $CI = &get_instance();
    $d = $CI->db->query("select jasakary from identitas where idaplikasi='$idaplikasi'")->row_array();
    return $d["jasakary"];
}
function getNamaMenu($controller, $scope)
{
    $CI = &get_instance();
    $data = $CI->db->query("select menu from menu where anc='$controller' and scope='$scope' and isdeleted=0")->row_array();
    return $data["menu"];
}
function UpdateHPPBarang($tabeldetail, $temp_id, $iddivisi)
{

    // //echo logTime("Start UpdateHPPBarang");


    $CI = &get_instance();
    $Sukses = "Y";
    $Pesan  = "T";
    // $iddivisi = $CI->session->userdata("iddivisi");

    $detjual = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 and jenisitem='barang'")->result_array();
    $tothpp = 0;
    foreach ($detjual as $dr) {
        $id               = $dr["id"];
        $idbarang         = $dr["idbarang"];
        $qty              = $dr["qty"];

        // $hargaperpcs      = getHargaPerPcsJual($idbarang,$iddivisi);//getAkumBarang($idbarang,$iddivisi);
        $hargaperpcs      = getHargaPerPcsJualKhususJual($idbarang, $iddivisi); //getAkumBarang($idbarang,$iddivisi);
        // echo "ini hargapcs $hargaperpcs <br>";

        $idsatuaninput   = $dr["idsatuan"];
        $infobarang      = getInfoBarang($idbarang);
        $idsatuandefault = $infobarang["idsatuan"];

        if ($idsatuaninput == $idsatuandefault) {
            $rata2beli = $hargaperpcs; //$akum["belirata2"];
            $rasio = 1;
        } else {
            $normalratabeli = $hargaperpcs; // $akum["belirata2"];
            $y              = $CI->db->query("select rasio from satuanjual where idbarang='$idbarang' 
                                              and idsatuandefault='$idsatuandefault' and idsatuanconvert='$idsatuaninput'"); //
            $xada = $y->num_rows();
            if ($xada) {
                $yy        = $y->row_array();
                $rasio     = $yy["rasio"];
                $rata2beli = $rasio * $normalratabeli;
            } else {
                $Sukses = "T";
                $Pesan  = "IDbarang $idbarang " . $infobarang["nama"] . ", tidak ada di satuanjual satdefault = " . ceksat($idsatuandefault) . " , satinput = " . ceksat($idsatuaninput);
                break;
            }
        }

        $totharga  = $rata2beli * $qty;
        $tothpp   += $totharga;

        //simpan HPP sebagai retur
        $uphpp = array("hpp" => $rata2beli, "rasio" => $rasio);


        $CI->db->where("id", $id);
        $CI->db->update("$tabeldetail", $uphpp);

        $CI->db->query("update $tabeldetail set tothpp=qty*hpp where id='$id'");

        // print_r($uphpp);
        // echo "<br>";

    }

    // //echo logTime("Finish UpdateHPPBarang");

    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "tothpp" => $tothpp);
    return $hasil;
}
function UpdateHPPBarangProduk($tabeldetail, $temp_id, $iddivisi)
{

    // //echo logTime("Start UpdateHPPBarang");


    $CI = &get_instance();
    $Sukses = "Y";
    $Pesan  = "T";
    // $iddivisi = $CI->session->userdata("iddivisi");

    $detjual = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 and jenisitem='barang'")->result_array();
    $tothpp = 0;
    foreach ($detjual as $dr) {
        $id               = $dr["id"];
        $idbarang         = $dr["idbarang"];
        $qty              = $dr["qty"];

        // $hargaperpcs      = getHargaPerPcsJual($idbarang,$iddivisi);//getAkumBarang($idbarang,$iddivisi);
        $hargaperpcs      = getHargaPerPcsJualKhususJual($idbarang, $iddivisi); //getAkumBarang($idbarang,$iddivisi);
        // echo "ini hargapcs $hargaperpcs <br>";

        $idsatuaninput   = $dr["idsatuan"];
        $infobarang      = getInfoBarang($idbarang);
        $idsatuandefault = $infobarang["idsatuan"];

        // if ($idsatuaninput == $idsatuandefault) {
        //     $rata2beli = $hargaperpcs; //$akum["belirata2"];
        //     $rasio = 1;
        // } else {
        //     $normalratabeli = $hargaperpcs; // $akum["belirata2"];
        //     $y              = $CI->db->query("select rasio from satuanjual where idbarang='$idbarang' 
        //                                       and idsatuandefault='$idsatuandefault' and idsatuanconvert='$idsatuaninput'"); //
        //     $xada = $y->num_rows();
        //     if ($xada) {
        //         $yy        = $y->row_array();
        //         $rasio     = $yy["rasio"];
        //         $rata2beli = $rasio * $normalratabeli;
        //     } else {
        //         $Sukses = "T";
        //         $Pesan  = "IDbarang $idbarang " . $infobarang["nama"] . ", tidak ada di satuanjual satdefault = " . ceksat($idsatuandefault) . " , satinput = " . ceksat($idsatuaninput);
        //         break;
        //     }
        // }

        $rata2beli = $hargaperpcs; //$akum["belirata2"];
        $rasio = 1;

        $totharga  = $rata2beli * $qty;
        $tothpp   += $totharga;

        //simpan HPP sebagai retur
        $uphpp = array("hpp" => $rata2beli, "rasio" => $rasio);


        $CI->db->where("id", $id);
        $CI->db->update("$tabeldetail", $uphpp);

        $CI->db->query("update $tabeldetail set tothpp=qty*hpp where id='$id'");

        // print_r($uphpp);
        // echo "<br>";

    }

    // //echo logTime("Finish UpdateHPPBarang");

    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "tothpp" => $tothpp);
    return $hasil;
}
function UpdateHPPBarangIkanMati($tabeldetail, $temp_id, $iddivisi)
{
    $CI = &get_instance();
    $Sukses = "Y";
    $Pesan  = "T";

    $detjual = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 and jenisitem='barang'")->result_array();
    $tothpp = 0;
    foreach ($detjual as $dr) {
        $id               = $dr["id"];
        $idbarang         = $dr["idbarang"];
        $qty              = $dr["qty"];

        $hargaperpcs      = getHargaPerPcsJualKhususJual($idbarang, $iddivisi); //getAkumBarang($idbarang,$iddivisi);

        $idsatuaninput   = $dr["idsatuan"];
        $infobarang      = getInfoBarang($idbarang);
        $idsatuandefault = $infobarang["idsatuan"];

        if ($idsatuaninput == $idsatuandefault) {
            $rata2beli = $hargaperpcs; //$akum["belirata2"];
            $rasio = 1;
        } else {
            $normalratabeli = $hargaperpcs; // $akum["belirata2"];
            $y              = $CI->db->query("select rasio from satuanjual where idbarang='$idbarang' 
                                               and idsatuandefault='$idsatuandefault' and idsatuanconvert='$idsatuaninput'"); //
            $xada = $y->num_rows();
            if ($xada) {
                $yy        = $y->row_array();
                $rasio     = $yy["rasio"];
                $rata2beli = $rasio * $normalratabeli;
            } else {
                $Sukses = "T";
                $Pesan  = "IDbarang $idbarang " . $infobarang["nama"] . ", tidak ada di satuanjual satdefault = " . ceksat($idsatuandefault) . " , satinput = " . ceksat($idsatuaninput);
                break;
            }
        }

        $totharga  = $rata2beli * $qty;
        $tothpp   += $totharga;

        //simpan HPP sebagai retur
        $uphpp = array("hpp" => $rata2beli, "rasio" => $rasio, "harga" => $rata2beli);

        $CI->db->where("id", $id);
        $CI->db->update("$tabeldetail", $uphpp);

        $CI->db->query("update $tabeldetail set tothpp=qty*hpp,total=qty*hpp where id='$id'");
    }

    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "tothpp" => $tothpp);
    return $hasil;
}
function UpdateHPPBarangPindahStok($tabeldetail, $temp_id)
{

    // //echo logTime("Start UpdateHPPBarang");


    $CI = &get_instance();
    $Sukses = "Y";
    $Pesan  = "T";
    $iddivisi = $CI->session->userdata("iddivisi");

    $detjual = $CI->db->query("select * from $tabeldetail where temp_id=$temp_id and isdeleted=0 and jenisitem='barang'")->result_array();
    $tothpp = 0;
    foreach ($detjual as $dr) {
        $id               = $dr["id"];
        $idbarang         = $dr["idbarang"];
        $qty              = $dr["qty"];

        // $hargaperpcs      = getHargaPerPcsJual($idbarang,$iddivisi);//getAkumBarang($idbarang,$iddivisi);
        $hargaperpcs      = getHargaPerPcsJualKhususJual($idbarang, $iddivisi); //getAkumBarang($idbarang,$iddivisi);
        // echo "ini hargapcs $hargaperpcs <br>";

        $idsatuaninput   = $dr["idsatuan"];
        $infobarang      = getInfoBarang($idbarang);
        $idsatuandefault = $infobarang["idsatuan"];

        if ($idsatuaninput == $idsatuandefault) {
            $rata2beli = $hargaperpcs; //$akum["belirata2"];
            $rasio = 1;
        } else {
            $normalratabeli = $hargaperpcs; // $akum["belirata2"];
            $y              = $CI->db->query("select rasio from satuanjual where idbarang='$idbarang' 
                                               and idsatuandefault='$idsatuandefault' and idsatuanconvert='$idsatuaninput'"); //
            $xada = $y->num_rows();
            if ($xada) {
                $yy        = $y->row_array();
                $rasio     = $yy["rasio"];
                $rata2beli = $rasio * $normalratabeli;
            } else {
                $Sukses = "T";
                $Pesan  = "IDbarang $idbarang " . $infobarang["nama"] . ", tidak ada di satuanjual satdefault = " . ceksat($idsatuandefault) . " , satinput = " . ceksat($idsatuaninput);
                break;
            }
        }

        $totharga  = $rata2beli * $qty;
        $tothpp   += $totharga;

        //simpan HPP sebagai retur
        $uphpp = array("hpp" => $rata2beli, "rasio" => $rasio, "harga" => $rata2beli);


        $CI->db->where("id", $id);
        $CI->db->update("$tabeldetail", $uphpp);

        $CI->db->query("update $tabeldetail set tothpp=qty*hpp,total=qty*hpp where id='$id'");

        // print_r($uphpp);
        // echo "<br>";

    }

    // //echo logTime("Finish UpdateHPPBarang");

    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan, "tothpp" => $tothpp);
    return $hasil;
}

function getKodeBarcode($idbarang, $jenisitem)
{
    $CI = &get_instance();
    $kodebarcode = "";
    if ($jenisitem == "barang") {
        $hasil = $CI->db->query("select kodebarcode from m_barang where id='$idbarang'")->row_array();
        $kodebarcode = $hasil["kodebarcode"];
    }
    return $kodebarcode;
}
function getIdBarangByBarcode($kodebarcode)
{
    $CI = &get_instance();
    $cek = $CI->db->query("select id from m_barang where kodebarcode='$kodebarcode'")->row_array();
    return $cek["id"];
}

function cekGagal($id)
{
    $CI = &get_instance();
    $cek = $CI->db->query("select * from t_penjualandet where id='$id'")->row_array();
    $stoknotready = $cek["stoknotready"];
    $hargabelumset = $cek["hargabelumset"];
    $sdhadadidetail = $cek["sdhadadidetail"];
    $adadibuktilain = $cek["adadibuktilain"];


    $ketstoknotready = $cek["ketstoknotready"];
    $kethargabelumset = $cek["kethargabelumset"];
    $ketsdhadadetail = $cek["ketsdhadadetail"];
    $ketadadibuktilain = $cek["ketadadibuktilain"];

    $Pesan = "";
    $Sukses  = "Y";

    if ($stoknotready == "Y") {
        $Pesan .= $ketstoknotready . " ;";
        $Sukses   = "T";
    }

    if ($hargabelumset == "Y") {
        $Pesan .= $kethargabelumset . " ;";
        $Sukses   = "T";
    }

    if ($sdhadadidetail == "Y") {
        $Pesan .= $ketsdhadadetail . " ;";
        $Sukses   = "T";
    }

    if ($adadibuktilain == "Y") {
        $Pesan .= $ketadadibuktilain . " ;";
        $Sukses   = "T";
    }

    $hasil = array("Sukses" => $Sukses, "Pesan" => $Pesan);
    return $hasil;
}
function getTypeBarang($idtype)
{
    $CI = &get_instance();
    $query = $CI->db->query("select id,type from m_typebarang where id='$idtype'")->row_array();
    return $query["type"];
}

function getBarangPaket($idkategori, $idtype)
{
    $tabel = getTabelFromKategori($idkategori);
    $query = "select a.id,a.nama as text from $tabel a 
              left join m_typebarang b on a.idtype=b.id 
              
              where a.idtype='$idtype' and a.isdeleted=0 order by a.nama asc";
    return $query;
}
function judulpaket($idpaket)
{
    $CI = &get_instance();
    $d = $CI->db->query("select nama from t_paket where id='$idpaket'")->row_array();
    return $d["nama"];
}

function isipaket($temp_id, $idpaket, $urutpaket)
{

    return "SELECT a.*, concat(b.kode, ' # ', b.nama) as namabarang, concat(d.kode, ' # ', d.nama) as namaroom, 
                concat(e.kode, ' # ', e.nama) as namakitchen, concat(f.kode, ' # ', f.nama) as namaguide, 
                concat(g.nobukti, ' # ', g.nama) as namapaket, c.satuan
                FROM t_penjualandet a
                LEFT JOIN m_barang b ON a.idbarang=b.id
                LEFT JOIN m_rooms d ON a.idbarang=d.id
                LEFT JOIN m_itemkitchen e ON a.idbarang=e.id
                LEFT JOIN m_guideservice f ON a.idbarang=f.id
                LEFT JOIN t_paket g ON a.idbarang=g.id
                LEFT JOIN m_satuanbarang c ON a.idsatuan=c.id
                WHERE a.temp_id = '$temp_id' and a.idpaket='$idpaket'
                AND a.isdeleted = '0' and a.ytpaket='Y' and a.urutpaket=$urutpaket
                ORDER BY a.ytpaket asc, a.jenisitem ASC, a.num ASC";
}
function isidetailpaket($iddetailpaket)
{
    $CI = &get_instance();
    $cek = $CI->db->query("select * from t_paketdet where id='$iddetailpaket'")->row_array();
    return $cek;
}
function getJenisItem($idkategori)
{
    $CI = &get_instance();
    $cek = $CI->db->query("select tabel from m_kategoribarang where id='$idkategori'")->row_array();
    $tabel = $cek["tabel"];
    if ($tabel == "m_itemkitchen") {
        $hasil = "kitchen";
    } elseif ($tabel == "m_barang") {
        $hasil = "barang";
    } elseif ($tabel == "m_rooms") {
        $hasil = "room";
    } elseif ($tabel == "m_guideservice") {
        $hasil = "lc";
    }

    return $hasil;
}

function hitungLabaRugiBulanSebelumnya($bulan, $tahun, $iddivisi)
{
    $CI = &get_instance();
    //pasiva 
    $querypasiva = $CI->db->query("select sum(ifnull(a.s_akhir,0)) as jml from bb_bulanan a 
                    left join m_akun b on a.idakun=b.id 
                    left join m_urutbb c on c.id=b.idurut 
                    left join m_kategoribb d on c.idkat=d.id
                    where a.bulan='$bulan' and a.tahun='$tahun'
                    and d.idlr=1 and d.idap='P' and b.isdeleted=0 and a.iddivisi='$iddivisi'")->row_array();
    $queryaktiva = $CI->db->query("select sum(ifnull(a.s_akhir,0)) as jml from bb_bulanan a 
                    left join m_akun b on a.idakun=b.id 
                    left join m_urutbb c on c.id=b.idurut 
                    left join m_kategoribb d on c.idkat=d.id
                    where a.bulan='$bulan' and a.tahun='$tahun'
                    and d.idlr=1 and d.idap='A' and b.isdeleted=0 and a.iddivisi='$iddivisi'")->row_array();
    $pendapatan = $querypasiva["jml"];
    $biaya      = $queryaktiva["jml"];
    $labarugi   = floatval($pendapatan) - floatval($biaya);

    return $labarugi;
}



function selCustomQuery($data)
{
    $CI = &get_instance();
    $customquery         = $data["customquery"];
    $value         = $data["value"];
    $base_kolom    = $data["base_kolom"];
    $temp_id       = $data["temp_id"];
    $iddetail      = $data["iddetail"];
    $jenisitem     = $data["jenisitem"];
    $ytpaket       = $data["ytpaket"];
    $idpaket       = $data["idpaket"];
    $idkomponen    = $data["idkomponen"];
    $no            = $data["no"];
    $idbarang      = $data["idbarang"];
    $iddetailpaket = $data["iddetailpaket"];
    // echo "ini iddetailpaket $iddetailpaket <br> ";
    $class         = $data["class"];
    $idkategori    = $data["idkategori"];
    $idtype        = $data["idtype"];
    $ytopsional    = $data["ytopsional"];
    $qty           = $data["qty"];
    $harga         = $data["harga"];
    $action        = $data["action"];

    /*
     $send["idkategori"] = $idkategori;
                    $send["idtype"] = $idtype;
                    $send["ytopsional"] = $ytopsional;
                    $send["qty"] = $qty;
                    $send["harga"] = $harga;
                    $send["action"] = "edit";

    */

    $selkosong = ($value == "") ? "selected" : "";

    $data = "<select 
              id='$idkomponen'
              data-temp_id='$temp_id' 
              data-id='$iddetail' 
              data-jenisitem='$jenisitem' 
              data-idbarang='$idbarang' 
              data-ytpaket='$ytpaket' 
              data-no='$no' 
              data-idpaket='$idpaket' 
              data-iddetailpaket='$iddetailpaket' 
              data-idkategori='$idkategori' 
              data-idtype='$idtype' 
              data-ytopsional='$ytopsional' 
              data-qty='$qty' 
              data-harga='$harga' 
              data-action='$action' 
              style='width: 300px'  
              class='select2 form-control $class'  >
             <option value='' $selkosong> </option>
                ";
    $op = $CI->db->query($customquery)->result_array();
    foreach ($op as $k) {
        $id_op = $k['id'];
        $nama = $k["$base_kolom"];
        $pas = ($id_op == $value) ? 'selected' : '';
        $data = $data . "
            <option value='$id_op' $pas>$nama</option>";
    }

    $data = $data . "
            </select>";

    return $data;
}

function selCustomQueryQty($query, $value, $base_kolom, $temp_id, $iddetail, $jenisitem, $ytpaket, $idpaket, $idkomponen, $no, $qty, $iddetailpaket, $kodebarcode)
{
    $CI = &get_instance();

    // $value = intval($value);
    //  echo "ini value $value  - $value";
    // $value = str_replace(",0","",$value);
    // $value = str_replace(".","",$value);

    $ada = "tidak";
    $data = "<select data-temp_id='$temp_id' data-id='$iddetail' data-kodebarcode='$kodebarcode' data-jenisitem='$jenisitem' data-qty='$value' data-ytpaket='$ytpaket' data-no='$no' 
               id='$idkomponen' data-idpaket='$idpaket' data-iddetailpaket='$iddetailpaket' style='width: 60px' class='select2tag form-control ubahqty' >
                ";
    $op = $CI->db->query($query)->result_array();
    foreach ($op as $k) {
        $id_op = $k['id'];

        $nama = $k["$base_kolom"];
        $pas = ($id_op == $value) ? 'selected' : '';
        if ($ada == "tidak") {
            $ada = ($id_op == $value) ? 'ada' : 'tidak';
        }

        $data .=  "
            <option value='$id_op' $pas>$nama</option>";
    }

    if ($ada == "tidak") {
        $data .=  "
            <option value='$value' selected>$value</option>";
    }
    $data .= "
            </select>";

    return $data;
}

function sumJenisItem($tabeldetail, $temp_id, $jenisitem)
{
    $CI  = &get_instance();
    if ($jenisitem == "paket") {
        $s   = $CI->db->query("select ifnull(sum(total),0) as jml from $tabeldetail where isdeleted=0 and temp_id='$temp_id' and ytpaket='Y'")->row_array();
    } else {
        $s   = $CI->db->query("select ifnull(sum(total),0) as jml from $tabeldetail where isdeleted=0 and temp_id='$temp_id' and jenisitem='$jenisitem'")->row_array();
    }

    $jml = $s["jml"];
    return $jml;
}

function rekapTotalPenjualan($tabelmaster, $tabeldetail, $temp_id)
{

    // //echo logTime("Rekap Total Jual");
    $CI = &get_instance();
    $c1 = $CI->db->query("select ytpajak,ifnull(ongkoskirim,0) as ongkir,ifnull(potonganpenjualan,0) as pot,
                          idbayar,ifnull(inputbayar,0) as inputbayar,ifnull(kembalian,0) as kembalian, 
                          ifnull(ongkospotong,0) as ongkospotong,
                          idpelanggan from $tabelmaster where temp_id=$temp_id");

    $cp = $c1->num_rows();
    if ($cp == 0) {
        $ytpajak = "T";
    } else {
        $kj = $c1->row_array();
        $ytpajak = $kj["ytpajak"];
    }

    $su      = $CI->db->query("select ifnull(sum(total),0) as total from $tabeldetail where temp_id=$temp_id and isdeleted=0");
    $totaljasaorang = sumJenisItem($tabeldetail, $temp_id, "lc");

    if ($su->num_rows() > 0) {
        $suk   = $su->row_array();
        $total = $suk["total"] - $totaljasaorang;
    }

    $dmaster           = $c1->row_array();
    $potonganpenjualan = $dmaster["pot"];

    $dpp = $total - $potonganpenjualan;
    //cek ketentuan input 
    $ketentuan_input = getKetentuanInput();

    $input_service_charge = $ketentuan_input["service_charge"];
    $adaservice_charge = $ketentuan_input["adaservice_charge"];
    $adaongkir = $ketentuan_input["adaongkir"];
    $adaongkir = $ketentuan_input["adaongkir"];
    $adaongkospotong = $ketentuan_input["ytongkospotong"];
    $adapotongan = $ketentuan_input["adapotongan"];

    //lc



    if ($adaservice_charge == "Y" && $input_service_charge != "0") {
        $service_charge = (floatval($input_service_charge) * floatval($dpp)) / 100;
    } else {
        $service_charge = 0;
    }


    if ($ytpajak == "Y") {
        $pajak = (10 / 100) * $dpp;
    } else {
        $pajak = 0;
    }

    $ongkoskirim       = $dmaster["ongkir"];
    $ongkospotong       = $dmaster["ongkospotong"];
    $grandtotal        = $dpp + $pajak;
    $grandakhir        = $grandtotal + $ongkoskirim + $ongkospotong  + $service_charge + $totaljasaorang;
    $terbilang         = ucwords(strtolower(terbilang($grandakhir)));

    $idbayar = $dmaster["idbayar"];
    $bayar   = cekBayar($idbayar);

    $inputbayar = $dmaster["inputbayar"];
    $kembalian  = $inputbayar - $grandakhir;

    $dgnDP = "T";

    if ($bayar == "TUNAI") {
        $sdhbayar = $grandakhir;
        $blmbayar = 0;
        $jatuhtempo = date("Y-m-d");
    } else {
        $sdhbayar = $inputbayar;
        $blmbayar = $grandakhir - $inputbayar;
        //cek jatuh tempo
        $idpelanggan = $dmaster["idpelanggan"];
        $to          = $CI->db->query("select top from m_pelanggan where id='$idpelanggan'")->row_array();
        $top         = $to["top"];
        $tgl1        = date("Y-m-d");
        $jatuhtempo  = date('Y-m-d', strtotime("+$top days", strtotime($tgl1)));

        if ($sdhbayar > 0) {
            $dgnDP = "Y";
        }
    }
    //update masing2 

    //barang 
    $totalbarang    = sumJenisItem($tabeldetail, $temp_id, "barang");
    //room
    $totaljasa      = sumJenisItem($tabeldetail, $temp_id, "room");
    //kitchen
    $totalbarangbon = sumJenisItem($tabeldetail, $temp_id, "kitchen");

    //paket
    $totalpaket     = sumJenisItem($tabeldetail, $temp_id, "paket");

    $update         = array(
        "total"             => $total,
        "potonganpenjualan" => $potonganpenjualan,
        "dpp"               => $dpp,
        "pajak"             => $pajak,
        "grandtotal"        => $grandtotal,
        "ongkoskirim"       => $ongkoskirim,
        "ongkospotong"       => $ongkospotong,
        "grandakhir"        => $grandakhir,
        "terbilang"         => $terbilang,
        "sdhbayar"          => $sdhbayar,
        "blmbayar"          => $blmbayar,
        "jatuhtempo"        => $jatuhtempo,
        "totalbarang"       => $totalbarang,
        "totalbarangbon"    => $totalbarangbon,
        "totaljasa"         => $totaljasa,
        "totaljasaorang"    => $totaljasaorang,
        "totalpaket"        => $totalpaket,
        "service_charge"    => $service_charge,
        "inputbayar"        => $inputbayar,
        "kembalian"         => $kembalian,
        "dgnDP"             => $dgnDP,
    );
    $fordb = $update;
    // unset($fordb["dpp"]);
    $CI->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
    $CI->db->update("$tabelmaster", $fordb);

    // //echo logTime("Finish Rekap Total Jual");

    return $update;
}

function rekapTotalPindahStok($tabelmaster, $tabeldetail, $temp_id)
{

    // //echo logTime("Rekap Total Jual");
    $CI = &get_instance();
    $c1 = $CI->db->query("select ytpajak,ifnull(ongkoskirim,0) as ongkir,ifnull(potonganpenjualan,0) as pot,
                         idbayar,ifnull(inputbayar,0) as inputbayar,ifnull(kembalian,0) as kembalian, ifnull(ongkospotong,0) as ongkospotong,
                          idpelanggan from $tabelmaster where temp_id=$temp_id");
    $cp = $c1->num_rows();
    if ($cp == 0) {
        $ytpajak = "T";
    } else {
        $kj = $c1->row_array();
        $ytpajak = $kj["ytpajak"];
    }

    $su      = $CI->db->query("select ifnull(sum(tothpp),0) as total from $tabeldetail where temp_id=$temp_id and isdeleted=0");
    $totaljasaorang = sumJenisItem($tabeldetail, $temp_id, "lc");

    if ($su->num_rows() > 0) {
        $suk   = $su->row_array();
        $total = $suk["total"] - $totaljasaorang;
    }

    $dmaster           = $c1->row_array();
    $potonganpenjualan = $dmaster["pot"];


    $dpp = $total - $potonganpenjualan;

    //cek ketentuan input 
    $ketentuan_input = getKetentuanInput();

    $input_service_charge = $ketentuan_input["service_charge"];
    $adaservice_charge = $ketentuan_input["adaservice_charge"];
    $adaongkir = $ketentuan_input["adaongkir"];
    $adaongkir = $ketentuan_input["adaongkir"];
    $adaongkospotong = $ketentuan_input["ytongkospotong"];
    $adapotongan = $ketentuan_input["adapotongan"];

    //lc



    if ($adaservice_charge == "Y" && $input_service_charge != "0") {
        $service_charge = (floatval($input_service_charge) * floatval($dpp)) / 100;
    } else {
        $service_charge = 0;
    }


    if ($ytpajak == "Y") {
        $pajak = (10 / 100) * $dpp;
    } else {
        $pajak = 0;
    }

    $ongkoskirim       = $dmaster["ongkir"];
    $ongkospotong       = $dmaster["ongkospotong"];
    $grandtotal        = $dpp + $pajak;
    $grandakhir        = $grandtotal + $ongkoskirim + $ongkospotong  + $service_charge + $totaljasaorang;
    $terbilang         = ucwords(strtolower(terbilang($grandakhir)));

    $idbayar = $dmaster["idbayar"];
    $bayar   = cekBayar($idbayar);

    $inputbayar = $dmaster["inputbayar"];
    $kembalian  = $inputbayar - $grandakhir;

    $dgnDP = "T";

    if ($bayar == "TUNAI") {
        $sdhbayar = $grandakhir;
        $blmbayar = 0;
        $jatuhtempo = date("Y-m-d");
    } else {
        $sdhbayar = $inputbayar;
        $blmbayar = $grandakhir - $inputbayar;
        //cek jatuh tempo
        $idpelanggan = $dmaster["idpelanggan"];
        $to          = $CI->db->query("select top from m_pelanggan where id='$idpelanggan'")->row_array();
        $top         = $to["top"];
        $tgl1        = date("Y-m-d");
        $jatuhtempo  = date('Y-m-d', strtotime("+$top days", strtotime($tgl1)));

        if ($sdhbayar > 0) {
            $dgnDP = "Y";
        }
    }
    //update masing2 

    //barang 
    $totalbarang    = sumJenisItem($tabeldetail, $temp_id, "barang");
    //room
    $totaljasa      = sumJenisItem($tabeldetail, $temp_id, "room");
    //kitchen
    $totalbarangbon = sumJenisItem($tabeldetail, $temp_id, "kitchen");

    //paket
    $totalpaket     = sumJenisItem($tabeldetail, $temp_id, "paket");

    $update         = array(
        "total"             => $total,
        "potonganpenjualan" => $potonganpenjualan,
        "dpp"               => $dpp,
        "pajak"             => $pajak,
        "grandtotal"        => $grandtotal,
        "ongkoskirim"       => $ongkoskirim,
        "ongkospotong"       => $ongkospotong,
        "grandakhir"        => $grandakhir,
        "terbilang"         => $terbilang,
        "sdhbayar"          => $sdhbayar,
        "blmbayar"          => $blmbayar,
        "jatuhtempo"        => $jatuhtempo,
        "totalbarang"       => $totalbarang,
        "totalbarangbon"    => $totalbarangbon,
        "totaljasa"         => $totaljasa,
        "totaljasaorang"    => $totaljasaorang,
        "totalpaket"        => $totalpaket,
        "service_charge"    => $service_charge,
        "inputbayar"        => $inputbayar,
        "kembalian"         => $kembalian,
        "dgnDP"             => $dgnDP,
    );
    $fordb = $update;
    // unset($fordb["dpp"]);
    $CI->db->where(array("temp_id" => $temp_id, "isdeleted" => "0"));
    $CI->db->update("$tabelmaster", $fordb);

    // //echo logTime("Finish Rekap Total Jual");

    return $update;
}


function getNamaPerusahaan($idperusahaan)
{
    $CI = &get_instance();
    $cek = $CI->db->query("select nama from m_perusahaan where id=$idperusahaan")->row_array();
    return $cek["nama"];
}

function getNamaLembaga($idperusahaan)
{
    $CI = &get_instance();
    $cek = $CI->db->query("select nama from m_lembagapelatihan where id=$idperusahaan")->row_array();
    return $cek["nama"];
}

function getIdKategoriPerusahaan($kategori)
{
    $CI = &get_instance();

    $dd = $CI->db->query("select id from m_kategoriperusahaan where nama='$kategori' ")->row_array();
    // echo $CI->db->last_query();
    return $dd["id"];
}
function getIdLevel($level)
{
    $CI = &get_instance();
    $idaplikasi = getIdAplikasi();
    $y = $CI->db->query("select id from m_level where level='$level' and idaplikasi='$idaplikasi'")->row_array();

    $idlevel = isset($y["id"]) ? $y["id"] : "";
    return $idlevel;
}

function getLevel($idlevel)
{
    $CI = &get_instance();
    $idaplikasi = getIdAplikasi();
    $y = $CI->db->query("select level from m_level where id='$idlevel' and idaplikasi='$idaplikasi'")->row_array();
    $idlevel = $y["level"];
    return $idlevel;
}

function getIdAplikasi()
{
    $CI = &get_instance();
    $company_id = COMPANY_ID;
    $dapp = $CI->db->query("select id from m_otoritasaplikasi where aplikasi='$company_id'")->row_array();
    $idaplikasi = $dapp["id"];
    return $idaplikasi;
}

function getIEItem($temp_id_tabel, $start, $finish)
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
            $item["controller_add"] = isset($det[$i]["controller_add"]) ? $det[$i]["controller_add"] : "";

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
function showTampilKolom($temp_id_tabel, $jenis, $tanpanomor = NULL)
{
    //  echo "ini disini";
    $CI = &get_instance();
    if ($jenis == "tabel") {
        $kolomfilter = "yttampiltabel";
        $konfilter = "";
    } elseif ($jenis == "tabelXAction") {
        $kolomfilter = "yttampiltabel";
        $konfilter = "";
    } elseif ($jenis == "excel") {
        $kolomfilter = "yttampilexcel";
        $konfilter = "";
    } elseif ($jenis == "input") {
        $kolomfilter = "yttampil";
        $konfilter = "";
    } elseif ($jenis == "filter") {
        $kolomfilter = "yttampilfilter";
        // $konfilter = " and jns in ('selcustomquery','checkboxgroup','combocustomquery','radiogroup') ";
    } elseif ($jenis == "nobukti") {
        $kolomfilter = "ytnobukti";
    }

    $ie_master = $CI->db->query("select * from t_buatform where isdeleted=0 and temp_id=$temp_id_tabel")->row_array();

    $tampilkolom = $CI->db->query("select id from t_buatformdet a where a.isdeleted=0  
                                   and jenisbaris<>'Tabel' and jenisbaris<>'Label' and temp_id=$temp_id_tabel order by a.nourut asc")->result_array();
    $dtlabel = [];

    if ($tanpanomor == NULL) {
        $dtlabel[] = "No";
    }


    if ($jenis == "tabel" && $tanpanomor != "pdf") {
        $dtlabel[] = "Action";
    }

    $dtorder = [];
    $dtorder[] = null;
    $dtorder[] = null;
    $queryselect = "a.*,";
    $ajax_column = [];
    $dts_jns = [];
    $labelbelakangs = [];

    $dtfordb = [];
    $dtunik = [];
    $dtrequired = [];
    $ie_item = [];
    $allitems = [];
    $widths = [];
    $aligns = [];
    $aligns_left = [];
    $aligns_center = [];
    $aligns_right = [];

    foreach ($tampilkolom as $tk) {
        $id = $tk["id"];
        $det = $CI->db->query("select * from t_buatformdetrow where idparent=$id and $kolomfilter='Y' and jns<>'justlabel' and jns<>'plaintext'
                                
                               and isdeleted=0 order by nourut asc")->result_array();
        $uryttampil = 1;
        foreach ($det as $d) {

            $nm = $d["nm"];
            $base_kolom = $d["base_kolom"];
            $jns = $d["jns"];
            $aliastabel = $d["aliastabel"];
            $labelbelakang = $d["labelbelakang"];
            $length = $d["length"];
            $unik = $d["unik"];
            $required = $d["required"];
            $label = $d["label"];
            $widthkolomtabel = $d["widthkolomtabel"];
            $alignkolomtabel = $d["alignkolomtabel"];
            $customselect = isset($d["customselect"]) ? $d["customselect"] : "";
            $aliasnobukti = isset($d["aliasnobukti"]) ? $d["aliasnobukti"] : "";
            $readonly = ($d["readonly"] == "Y") ? TRUE : FALSE;

            $widths[] = $widthkolomtabel;
            $align    = devAlign($alignkolomtabel);
            $aligns[] = $align;

            $yttampil = $d["yttampil"];
            if ($yttampil == "Y") {
                $uryttampil++;
            }

            // echo "ini align $alignkolomtabel <br>";
            if ($alignkolomtabel == "0") {
                $aligns_left[] = $uryttampil;
            } elseif ($alignkolomtabel == "3") {
                $aligns_center[] = $uryttampil;
            } elseif ($alignkolomtabel == "2") {
                $aligns_right[] = $uryttampil;
            }

            $item = [];
            $item["nm"] = $nm;
            $item["aliasnobukti"] = $aliasnobukti;
            $item["label"] = $label;
            $item["maxlength"] = $length;
            $item["jns"] = $jns;
            $item["readonly"] = $readonly;
            $item["unik"] = $unik;
            $item["required"] = $required;
            $item["widthkolomtabel"] = $widthkolomtabel;
            $item["alignkolomtabel"] = devAlign($alignkolomtabel);

            $allitem = $d;

            if ($jns == "selcustomquery" || $jns == "radiogroup" || $jns == "checkboxgroup" || $jns == "selcustomqueryWithCrud" || $jns == "selcustomqueryAjax") {
                $order = $aliastabel . "." . $base_kolom;
                $queryselect .= $customselect . ",";
                $queryselect .= $aliastabel . "." . $base_kolom . " as $nm ,";

                $dtx = [];
                $dtx["customquery"] = $d["customquery"];
                $dtx["alias"] = $aliastabel;
                $dtx["nm"]    = $nm;
                $dtfordb[] = $dtx;
            } else {
                $order = "a." . $nm;
                $queryselect .= "a." . $nm . " ,";
            }

            $dtlabel[] = $d["label"];
            $dtorder[] = $order;
            $ajax_column[] = $nm;
            $dts_jns[] = $jns;
            $labelbelakangs[] = $labelbelakang;

            $ie_item[] = $item;
            $allitems[] = $allitem;
        }
    }
    $hasil = array(
        "label" => $dtlabel,
        "order" => $dtorder,
        "queryselect" => $queryselect,
        "dtfordb" => $dtfordb,
        "ajax_column" => $ajax_column,
        "dts_jns" => $dts_jns,
        "ie_item" => $ie_item,
        "labelbelakangs" => $labelbelakangs,
        "allitems" => $allitems,
        "widths" => $widths,
        "aligns" => $aligns,
        "ie_master" => $ie_master,
        "aligns_left" => $aligns_left,
        "aligns_center" => $aligns_center,
        "aligns_right" => $aligns_right,

    );

    return $hasil;
}
function showTampilKolomDetail($idparent, $jenis)
{
    $CI = &get_instance();
    if ($jenis == "tabel") {
        $kolomfilter = "yttampiltabel";
    } elseif ($jenis == "excel") {
        $kolomfilter = "yttampilexcel";
    }

    $tampilkolom = $CI->db->query("select id from t_buatformdet a where a.isdeleted=0 
                                   and id=$idparent order by a.nourut asc")->result_array();
    $dtlabel = [];
    $dtlabel[] = "No";

    if ($kolomfilter == "tabel") {
        $dtlabel[] = "Action";
    }

    $dtorder = [];
    $dtorder[] = null;
    $dtorder[] = null;
    $queryselect = "a.*,";
    $ajax_column = [];

    $dtfordb = [];

    foreach ($tampilkolom as $tk) {
        $id = $tk["id"];
        $det = $CI->db->query("select * from t_buatformdetrow where idparent=$id and $kolomfilter='Y' and jns<>'justlabel' and jns<>'plaintext'
                               and isdeleted=0 order by nourut asc")->result_array();
        foreach ($det as $d) {
            $nm = $d["nm"];
            $base_kolom = $d["base_kolom"];
            $jns = $d["jns"];
            $aliastabel = $d["aliastabel"];

            if ($jns == "selcustomquery" || $jns == "radiogroup" || $jns == "checkboxgroup") {
                $order = $aliastabel . "." . $base_kolom;
                $queryselect .= $aliastabel . "." . $base_kolom . " as $nm ,";

                $dtx = [];
                $dtx["customquery"] = $d["customquery"];
                $dtx["alias"] = $aliastabel;
                $dtx["nm"]    = $nm;
                $dtfordb[] = $dtx;
            } else {
                $order = "a." . $nm;
                $queryselect .= "a." . $nm . " ,";
            }

            $dtlabel[] = $d["label"];
            $dtorder[] = $order;
            $ajax_column[] = $nm;

            // $this->db->join("m_kategoribarang b","a.idkategori=b.id","left");
            //               (customquery) alias, a.nm = alias.id       

        }
    }
    $hasil = array("label" => $dtlabel, "order" => $dtorder, "queryselect" => $queryselect, "dtfordb" => $dtfordb, "ajax_column" => $ajax_column);
    return $hasil;
}



function showDataTabelNew($temp_id_tabel)
{
    $CI = &get_instance();
    $get = $CI->db->query("select * from t_buatform where temp_id=$temp_id_tabel")->row_array();
    return $get;
}
function showDataTabelNewDet($id)
{
    $CI = &get_instance();
    $get = $CI->db->query("select * from t_buatformdet where id=$id")->row_array();
    return $get;
}

function cropScript($w)
{
    $hasil = "";
    $data = $w["croppie"]["data"];
    $div_id = $data["div_id"];
    $input_id = $data["input_id"];
    $type = $data["type"];
    $viewport = $data["viewport"];
    $vpwidth = $viewport["width"];
    $vpheight = $viewport["height"];
    $boundary = $data["boundary"];
    $bowidth = $boundary["width"];
    $boheight = $boundary["height"];
    $btnupload = $data["btnupload"];
    $imagebase64 = $data["imagebase64"];
    $formupload = $data["formupload"];
    $base_url = base_url();
    $control = $data["control"];
    $hidden_file = $w["nm"];
    $modal_id = $data["modal_id"];
    $image_id = $data["image_id"];


    $hasil .= "var \$uploadCrop;

    function readFile(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            var img = new Image();
            reader.onload = function (e) {

                img.onload = function () {
                    var canvas = document.createElement( 'canvas' );
                    var ctx = canvas.getContext( '2d' );
                    var width = img.width;
                    var height = img.height;
                    var MAX_WIDTH = 1000;
                    var MAX_HEIGHT = 1000;
            
                    // Resize maintaining aspect ratio
                    if ( width > height ) {
                        if ( width > MAX_WIDTH ) {
                            height *= MAX_WIDTH / width;
                            width = MAX_WIDTH;
                        }
                    } else {
                        if ( height > MAX_HEIGHT ) {
                            width *= MAX_HEIGHT / height;
                            height = MAX_HEIGHT;
                        }
                    }
                    canvas.width = width;
                    canvas.height = height;
            
                    // Copy the image to the canvas and resize it.
                    ctx.drawImage( img, 0, 0, width, height );
            
                    // Toss the new down-scaled image over to Croppie
                    \$uploadCrop.croppie( 'bind', {
                            url: canvas.toDataURL( 'image/png' )
                        } )
                        .then(
                            function ( value ) {
                                \$uploadCrop.croppie( 'setZoom', 0 );
                                \$('.cr-slider').attr({'min':0.5000, 'max':1.5000});
                            },
                            function ( reason ) {
                                console.error( 'Image binding failed. Reason: ', reason );
                            }
                        );
                }

                img.src = e.target.result;


                $('.upload-demo').addClass('ready');
                $('.upload-demo').addClass('getHeight');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }//

    // $('.getHeight').css('height', $('.getHeight').parent().width());
    // $('.getHeight').css('width', $('.getHeight').parent().width());

             \$uploadCrop = $('#$div_id').croppie({
                  enableExif: true,
                  viewport: {
                      width: $vpwidth,
                      height: $vpheight,
                      type: '$type'
                  },
                  boundary: {
                      width: $bowidth,
                      height: $boheight
                  }
              });

              var sdhAmbilGambar = '';

              $('#$input_id').on('change', function () { sdhAmbilGambar='Y'; readFile(this); });

              $('#$btnupload').on('click', function (ev) {
                ev.preventDefault();
                ev.stopPropagation();
                ev.stopImmediatePropagation();

                if(sdhAmbilGambar=='Y'){
                    \$uploadCrop.croppie('result', {
                        type: 'canvas',
                        size: 'original'
                    }).then(function (resp) {
    
                    //   var temp_id = '98';
                      var imagebase = '$imagebase64';
                      $.LoadingOverlay('show');
                      $.ajax({
                        type    : 'POST',
                        url     : '$base_url$control/uploaddinamis',
                        data    : {'$imagebase64':resp,'imagebase':imagebase},
                        success : function(msg){
                          var sukses = msg.sukses;
                          var pesan  = msg.pesan;
                          var namafile = msg.namafile;
                          var path = msg.path;
                          d = new Date();
                          $.LoadingOverlay('hide');
                          if(sukses=='Y'){
                            
                             $('#$image_id').attr('src',path+'?'+d.getTime());
                             $('#$hidden_file').val(namafile);
                             $('#$modal_id').modal('hide'); 
                          }else{
                            swal('Gagal','Upload Gagal','warning');
                          }
    
                        }
                    });//ajax
    
                    });
                    
                }else{
                   
                    swal('Gagal','Anda Belum Ambil Gambar','warning');
                }
               
            })
            
            ;";

    return $hasil;
}

function cekStatus($transaksi, $tabel, $status, $bulan, $tahun, $iddivisi)
{
    $CI = &get_instance();
    $check = $CI->db->query("select nobukti from $tabel where status='$status' and YEAR(tglinvoice)='$tahun' and MONTH(tglinvoice)='$bulan' and isdeleted=0 and iddivisi='$iddivisi'");
    $Sukses = "Y";
    $Pesan = "Berhasil";

    if ($check->num_rows() > 0) {
        $dt = $check->row_array();
        $nobukti = $dt["nobukti"];
        $Pesan = "Gagal, $transaksi masih ada Status O , Cek Nobukti $nobukti";
        $Sukses = "T";
    }

    return array("Pesan" => $Pesan, "Sukses" => $Sukses);
}
function cekStatusProduk($transaksi, $tabel, $status, $bulan, $tahun, $iddivisi)
{
    $CI = &get_instance();
    $check = $CI->db->query("select nobukti from $tabel where status='$status' and YEAR(tglinvoice)='$tahun' and MONTH(tglinvoice)='$bulan' and isdeleted=0 and idsales_asdivisi='$iddivisi'");
    $Sukses = "Y";
    $Pesan = "Berhasil";

    if ($check->num_rows() > 0) {
        $dt = $check->row_array();
        $nobukti = $dt["nobukti"];
        $Pesan = "Gagal, $transaksi masih ada Status O , Cek Nobukti $nobukti";
        $Sukses = "T";
    }

    return array("Pesan" => $Pesan, "Sukses" => $Sukses);
}

function penjumlahan($angka1, $angka2)
{
    return $angka1 + $angka2;
}
function getInfoCabang($iddivisi)
{
    $CI = &get_instance();
    $dt = $CI->db->query("select * from divisi where id='$iddivisi'")->row_array();
    return $dt;
}

function getInfoPelanggan($idpelanggan)
{

    // //echo logTime("Info Pelanggan");
    $CI = &get_instance();
    $x = $CI->db->query("select * from m_pelanggan where id='$idpelanggan'")->row_array();
    return $x;
}
function getInfoOutlet($idoutlet)
{

    // //echo logTime("Info Pelanggan");
    $CI = &get_instance();
    $x = $CI->db->query("select * from divisi where id='$idoutlet'")->row_array();
    return $x;
}

function getInfoBarang($idbarang)
{
    $CI = &get_instance();
    $dt = $CI->db->query("select * from m_barang where id='$idbarang'")->row_array();
    return $dt;
}

function getInfoKitchen($idbarang)
{
    $CI = &get_instance();
    $dt = $CI->db->query("select * from m_itemkitchen where id='$idbarang'")->row_array();
    return $dt;
}
function getinfoLC($idbarang)
{
    $CI = &get_instance();
    $dt = $CI->db->query("select * from m_guideservice where id='$idbarang'")->row_array();
    return $dt;
}

function getInfoRoom($idbarang)
{
    $CI = &get_instance();
    $dt = $CI->db->query("select * from m_rooms where id='$idbarang'")->row_array();
    return $dt;
}

function getRasioJumlah($idbarang, $idsatuan)
{
    $CI = &get_instance();
    $cek = $CI->db->query("select idsatuan from m_barang where id='$idbarang' and idsatuan='$idsatuan'");
    if ($cek->num_rows() > 0) {
        $rasio = 1;
    } else {
        $ce = $CI->db->query("select rasio from satuanjual where idbarang='$idbarang' and idsatuanconvert='$idsatuan'")->row_array();
        $rasio = $ce["rasio"];
    }

    return $rasio;
}

function ConvInputanReady($idbarang, $stokready, $idsatuaninput)
{
    $CI = &get_instance();
    // echo "ini idsatuaninput $idsatuaninput";
    $xx = $CI->db->query("select idsatuan from m_barang where id='$idbarang'")->row_array();
    $idsatuandefault = $xx["idsatuan"];

    if ($idsatuaninput == $idsatuandefault) {
        $rasio = 1;
    } else {
        $y = $CI->db->query("select rasio from satuanjual where idsatuandefault='$idsatuandefault' and idsatuanconvert='$idsatuaninput' and idbarang='$idbarang'")->row_array();
        $rasio = $y["rasio"];
    }

    $jml = $stokready / $rasio;
    return $jml;
}

function convInputan($idbarang, $idsatuaniput, $idsatuansdginput, $qtysdginput)
{
    $CI = &get_instance();
    $xx = $CI->db->query("select idsatuan from m_barang where id='$idbarang'")->row_array();
    $idsatuandefault = $xx["idsatuan"];
    //idsatuansedang input diconvert ke satuandefault dulu setelah itu dijadikan idsatuaninut
    if ($idsatuansdginput == $idsatuandefault) {
        $rasio = 1;
    } else {
        $y = $CI->db->query("select rasio from satuanjual where idsatuandefault='$idsatuandefault' and idsatuanconvert='$idsatuansdginput' and idbarang='$idbarang'")->row_array();

        // echo $CI->db->last_query();

        $rasio = $y["rasio"];
    }

    //misal qty input 100 , rasio 
    $qtydefault = $qtysdginput * $rasio;

    //cek rasio 

    if ($idsatuaniput == $idsatuandefault) {
        $rasio2 = 1;
    } else {
        $y = $CI->db->query("select rasio from satuanjual where idsatuandefault='$idsatuandefault' and idsatuanconvert='$idsatuaniput' and idbarang='$idbarang'")->row_array();
        $rasio2 = $y["rasio"];
    }

    // 1 liter = 10 meter
    // 1 meter = 1/10 *
    $jmlconvert = (1 / $rasio2) * $qtydefault;
    return $jmlconvert;
}

function convInputanProduk($idbarang, $idsatuaniput, $idsatuansdginput, $qtysdginput)
{
    $CI = &get_instance();
    $xx = $CI->db->query("select idsatuan from m_barang where id='$idbarang'")->row_array();
    $idsatuandefault = $xx["idsatuan"];
    //idsatuansedang input diconvert ke satuandefault dulu setelah itu dijadikan idsatuaninut
    // if ($idsatuansdginput == $idsatuandefault) {
    //     $rasio = 1;
    // } else {
    //     $y = $CI->db->query("select rasio from satuanjual where idsatuandefault='$idsatuandefault' and idsatuanconvert='$idsatuansdginput' and idbarang='$idbarang'")->row_array();

    //     // echo $CI->db->last_query();

    //     $rasio = $y["rasio"];
    // }

    $rasio = 1;

    //misal qty input 100 , rasio 
    $qtydefault = $qtysdginput * $rasio;

    //cek rasio 

    // if ($idsatuaniput == $idsatuandefault) {
    //     $rasio2 = 1;
    // } else {
    //     $y = $CI->db->query("select rasio from satuanjual where idsatuandefault='$idsatuandefault' and idsatuanconvert='$idsatuaniput' and idbarang='$idbarang'")->row_array();
    //     $rasio2 = $y["rasio"];
    // }

    $rasio2 = 1;

    // 1 liter = 10 meter
    // 1 meter = 1/10 *
    $jmlconvert = (1 / $rasio2) * $qtydefault;
    return $jmlconvert;
}



function getHargaJual($idbarang, $idtypeharga, $idsatuan)
{
    $CI = &get_instance();
    $y = $CI->db->query("select harga from hargajualbarang where idbarang='$idbarang' and idtypeharga='$idtypeharga'")->row_array();
    $harga = $y["harga"];

    // echo $CI->db->last_query();
    // echo "<br>";

    //cek satuan ada di m_barangnya tidak. 
    $cek1 = $CI->db->query("select * from m_barang where id='$idbarang' and idsatuan='$idsatuan'");
    // echo "ini cek satuan 
    //      ";
    // echo $CI->db->last_query();

    if ($cek1->num_rows() == 1) {
        $harganya = $harga;
    } else {
        $dx = $CI->db->query("select a.*,b.satuan from satuanjual a 
                               left join m_satuanbarang b 
                               on a.idsatuanconvert=b.id 
                               where idbarang='$idbarang' and idsatuanconvert='$idsatuan'")->row_array();
        // $rasio    = $dx["rasio"];
        $harganya = $dx["hargajual"]; //$harga*$rasio;                        
    }

    return $harganya;
}

function getHargaJualKitchen($idbarang)
{
    $CI = &get_instance();
    $y = $CI->db->query("select hjual,hpp from m_itemkitchen where id='$idbarang'")->row_array();


    return $y;
}
function getHargaJualLC($idbarang)
{
    $CI = &get_instance();
    $y = $CI->db->query("select hjual,hpp from m_guideservice where id='$idbarang'")->row_array();


    return $y;
}

function setKodeBarang($idkategori, $idtype, $nexturut = NULL)
{
    $CI = &get_instance();
    $kk = $CI->db->query("select kode from m_kategoribarang where id='$idkategori'")->row_array();
    $kb = $CI->db->query("select urut from m_typebarang where id='$idtype'")->row_array();
    $kategori = $kk["kode"];
    // echo "ini kategori $kategori <br>";
    $type = $kb["urut"];
    // echo "ini type $type <br>";
    //cek noakhir di m_barang 
    $jml = $CI->db->query("select kode from m_barang where idkategori='$idkategori' and idtype='$idtype'")->num_rows();
    $nexturut = $jml + 1;

    $urutnya = getUrut($nexturut);

    // echo "ini next urutnya $urutnya -";
    $kodebaru = $kategori . $type . $urutnya;
    return $kodebaru;
}

function setKodeBarangBengkel($idkategori, $idtype, $nexturut = NULL)
{
    $CI = &get_instance();
    $kk = $CI->db->query("select kode from m_kategoribarang where id='$idkategori'")->row_array();
    $kb = $CI->db->query("select urut from m_typebarang where id='$idtype'")->row_array();
    $kategori = $kk["kode"];
    // echo "ini kategori $kategori <br>";
    $type = $kb["urut"];
    // echo "ini type $type <br>";
    //cek noakhir di m_barang 
    $lastnumber = $CI->db->query("select kode from m_rooms order by created desc limit 1");

    if ($nexturut == NULL) {
        if ($lastnumber->row_array() == 0) {
            $nexturut = 1;
        } else {
            $xx = $lastnumber->row_array();
            $kodebefore = $xx["kode"];
            $urutbefore = substr($kodebefore, 5, 7);
            $urut = intval($urutbefore);
            $nexturut = $urut + 1;
        }
    }



    $urutnya = getUrut($nexturut);

    // echo "ini next urutnya $urutnya -";
    $kodebaru = "JS" . $urutnya;
    return $kodebaru;
}

function setKodeItemDasar($idkelompokbarang, $nourut = NULL)
{
    $CI = &get_instance();
    /*

    1.01.01.001
    PosBeban.Kategori.Type.NoUrut

    */

    echo "ini idkelompokbarang $idkelompokbarang <br>";
    $a    = $CI->db->query("select kode from m_kelompokbarang where id=$idkelompokbarang")->row_array();
    $akode = $a["kode"];


    if ($nourut == NULL) {

        $cek = $CI->db->query("select ifnull(count(*),0) + 1 as next from m_barang where idkelompokbarang='$idkelompokbarang'");
        if ($cek->num_rows() == 0) {
            $nourut = 1;
        } else {
            $y = $cek->row_array();
            $nourut = $y["next"];
        }
    }

    $nourut = threeDigit($nourut);
    $urut = $akode . "." . $nourut;
    return $urut;
}
// etKodeItemDasar($idkelompokbarang,$idproyek,$idspk,$idtahapan,$idpekerjaansatuan);
function setKodeItemDasarNew($idkelompokbarang, $idproyek, $idspk, $idtahapan, $iditempekerjaan)
{
    $CI = &get_instance();
    /*

    1.01.01.001
    PosBeban.Kategori.Type.NoUrut
    Kode Barang 
    1.Alias,SPK,Tahapan

    */

    $a = $CI->db->query("select alias from m_proyek where id=$idproyek")->row_array();
    $alias = $a["alias"];


    // echo "ini idkelompokbarang $idkelompokbarang <br>";
    $a    = $CI->db->query("select kode from m_kelompokbarang where id=$idkelompokbarang")->row_array();
    $akode = $a["kode"];

    $nothp = $CI->db->query("select nomor from m_hps where id=$iditempekerjaan and level='4'")->row_array();
    $notahapan = $nothp["nomor"];

    $cek = $CI->db->query("select ifnull(count(*),0) + 1 as next from m_barang where 
                          idkelompokbarang='$idkelompokbarang'
                          and idproyek = '$idproyek'
                          and idspk = '$idspk'
                          and idtahapan = '$idtahapan'
                          and iditempekerjaan = '$iditempekerjaan'
                          ");
    if ($cek->num_rows() == 0) {
        $nourut = 1;
    } else {
        $y = $cek->row_array();
        $nourut = $y["next"];
    }

    $nourut = twoDigit($nourut);
    // $urut = $alias."-".$akode."-".$notahapan."-".$nourut;
    $urut = $akode . "-" . $alias . "-" . $notahapan . "-" . $nourut;
    return $urut;
}

function setKodeGroupBarang($idkelompokbarang, $idsatuan, $idbarang)
{
    $CI = &get_instance();

    $a    = $CI->db->query("select kode from m_kelompokbarang where id=$idkelompokbarang")->row_array();
    $akode = $a["kode"];



    $cek = $CI->db->query("select ifnull(count(*),0) + 1 as next from m_groupbarang where 
                          idkelompokbarang='$idkelompokbarang' 
                          ");
    if ($cek->num_rows() == 0) {
        $nourut = 1;
    } else {
        $y = $cek->row_array();
        $nourut = $y["next"];
    }

    $nourut = threeDigit($nourut);

    // $urut = $akode.".".$burut.".".$curut.".".$nourut;
    $urut = $akode . "." . $nourut;

    return $urut;
}

function setKodeDasar($idkelompokbarang, $idkategori, $idtype)
{
    $CI = &get_instance();
    /*

    1.01.01.001
    PosBeban.Kategori.Type.NoUrut

    */
    $a    = $CI->db->query("select kode from m_kelompokbarang where id=$idkelompokbarang")->row_array();
    $akode = $a["kode"];

    $b    = $CI->db->query("select urut from m_kategoribarang where id=$idkategori")->row_array();
    $burut = twoDigit($b["urut"]);

    $c = $CI->db->query("select urut from m_typebarang where id='$idtype'")->row_array();
    $curut = twoDigit($c["urut"]);

    $cek = $CI->db->query("select ifnull(count(*),0) + 1 as next from m_barang where idkelompokbarang='$idkelompokbarang' and idkategori='$idkategori' and idtype='$idtype'");
    if ($cek->num_rows() == 0) {
        $nourut = 1;
    } else {
        $y = $cek->row_array();
        $nourut = $y["next"];
    }

    $nourut = threeDigit($nourut);

    // $urut = $akode.".".$burut.".".$curut.".".$nourut;
    $urut = $akode . "." . $nourut;

    return $urut;
}


function setKodePekerjaan()
{
    $CI = &get_instance();
    $cek = $CI->db->query("select ifnull(count(*),0) + 1 as next from m_pekerjaansatuan");

    if ($cek->num_rows() == 0) {
        $nourut = 1;
    } else {
        $y = $cek->row_array();
        $nourut = $y["next"];
    }

    $nourut = fourDigit($nourut);
    $urut = "P" . $nourut;
    return $urut;
}

function setKodeBarangDasar($idtype, $idkategori)
{
    $CI = &get_instance();


    $kk = $CI->db->query("select kode from m_kategoribarang where id='$idkategori'")->row_array();
    $kb = $CI->db->query("select urut from m_typebarang where id='$idtype'")->row_array();
    $kategori = $kk["kode"];
    // echo "ini kategori $kategori <br>";
    $type = $kb["urut"];
    // echo "ini type $type <br>";
    //cek noakhir di m_barang 
    $lastnumber = $CI->db->query("select kode from m_barang where idkategori='$idkategori' and idtype='$idtype' order by created desc limit 1");
    if ($lastnumber->row_array() == 0) {
        $nexturut = 1;
    } else {
        $xx = $lastnumber->row_array();
        $kodebefore = $xx["kode"];
        $urutbefore = substr($kodebefore, 5, 7);
        $urut = intval($urutbefore);
        $nexturut = $urut + 1;
    }


    $urutnya = getUrut($nexturut);

    // echo "ini next urutnya $urutnya -";
    $kodebaru = $kategori . $type . $urutnya;
    return $kodebaru;
}

function setKodePaket()
{
    $CI = &get_instance();

    $lastnumber = $CI->db->query("select ifnull(count(*),0) as jml from t_paket where isdeleted=0")->row_array();
    $nexturut = $lastnumber["jml"] + 1;
    $urutnya = getUrut($nexturut);
    $kodebaru = "PAKET-" . $urutnya;
    return $kodebaru;
}

function setingMenu($idmenu, $scope, $idlevel)
{
    $CI = &get_instance();

    $query = "select a.*,b.*,b.id as idmenu,c.icon as ikon from detailakses a 
			  left join menu b on a.idmenu=b.id 
			  left join icons c on b.icon=c.id
              where a.menulevel=1 and akses='Y' and a.idlevel='$idlevel' 
              and b.scope='$scope'  and b.isdeleted=0 order by b.urutlev1 asc";
    //and b.id='$idmenu'
    $dt = $CI->db->query($query)->row_array();
    //   echo $CI->db->last_query();

    $yAdd     = $dt["add"];
    $yEdit    = $dt["edit"];
    $yDelete  = $dt["delete"];
    $yPrint   = $dt["print"];

    $p = $CI->db->query("select a.parent,
                                a.menu,
                                b.id,
                                ifnull(b.menu,'') as menuparent 
                                from menu a 
                                left join menu b 
                                on a.parent=b.id
                                where a.scope='$scope' and a.id='$idmenu'")->row_array();

    $datasession = array(
        "idmenu"       => $CI->input->post("idmenu"),
        "yAdd"         => $yAdd,
        "yEdit"        => $yEdit,
        "yDelete"      => $yDelete,
        "yPrint"       => $yPrint,
        "menuaktif"    => $p["menuparent"],
        "submenuaktif" => $p["menu"],
    );

    $CI->session->set_userdata($datasession);
}

function cekJmlNew($anc1, $anc2, $scope)
{
    $CI = &get_instance();
    $hasil = "";
    if ($anc1 == "Pesanan" && $anc2 == "Pesananbaru" && $scope == "hs") {
        $tabel  = "t_pemesanan";
        $status = "I";
        $ada    = $CI->db->query("select * from $tabel where status='$status' and orderto='EXTERNAL' and isdeleted=0")->num_rows();
        if ($ada > 0) {
            $hasil = $ada;
        } else {
            $hasil = "";
        }
    } elseif ($anc1 == "Pesanan" && $anc2 == "Pesananbaru" && $scope == "hq") {
        $tabel  = "t_pemesanan";
        $status = "I";
        $ada    = $CI->db->query("select * from $tabel where status='$status' and orderto='INTERNAL' and isdeleted=0")->num_rows();
        if ($ada > 0) {
            $hasil = $ada;
        } else {
            $hasil = "";
        }
    } elseif ($anc1 == "Permintaan" && $anc2 == "Formaktiga" && $scope == "hq") {
        $tabel = "form_ak3";
        $status = "I";
        $ada    = $CI->db->query("select * from $tabel where status='$status'  and isdeleted=0")->num_rows();
        if ($ada > 0) {
            $hasil = $ada;
        } else {
            $hasil = "";
        }
    }

    return $hasil;
}
function cekNew($anc, $scope)
{
    $CI = &get_instance();
    $hasil = "";
    if ($anc == "Pesanan" && $scope == "hs") {
        //cek ada order baru 
        $tabel  = "t_pemesanan";
        $status = "I";
        $ada    = $CI->db->query("select * from $tabel where status='$status' and orderto='EXTERNAL' and isdeleted=0")->num_rows();
        if ($ada > 0) {
            $hasil = "NEW";
        } else {
            $hasil = "";
        }
    } elseif ($anc == "Pesanan" && $scope == "hq") {
        $tabel  = "t_pemesanan";
        $status = "I";
        $ada    = $CI->db->query("select * from $tabel where status='$status' and orderto='INTERNAL' and isdeleted=0")->num_rows();
        if ($ada > 0) {
            $hasil = "NEW";
        } else {
            $hasil = "";
        }
    } elseif ($anc == "Permintaan" && $scope == "hq") {
        $tabel = "form_ak3";
        $status = "I";
        $ada    = $CI->db->query("select * from $tabel where status='$status'  and isdeleted=0")->num_rows();
        if ($ada > 0) {
            $hasil = "NEW";
        } else {
            $hasil = "";
        }
    }

    return $hasil;
}

function getTabelFromKategori($idkategori)
{
    $CI = &get_instance();
    $cek = $CI->db->query("select tabel from m_kategoribarang where id='$idkategori'")->row_array();
    return $cek["tabel"];
}



// function pindahbulanStok($iddivisi,$idbarang,$bulan = NULL,$tahun = NULL){
//     $CI = & get_instance();
//     if($bulan == NULL){
//         $bulan = date("m");
//     }

//     if($tahun == NULL){
//         $tahun = date("Y");
//     }

//     $stokawal   = getStokAwal($idbarang,$iddivisi,$bulan,$tahun);
//     $stokdebet  = 0;
//     $stokkredit = 0;
//     $stokakhir  = $stokawal;

//     $dbeli       = getRata2BeliLalu($idbarang,$iddivisi,$bulan,$tahun);
//     $rata2beli   = $dbeli["belirata2"];

//     $djual       = getRata2JualLalu($idbarang,$iddivisi,$bulan,$tahun);
//     $rata2jual   = $djual["jualrata2"];

//     $upStok =  [
//         "idbarang"     => $idbarang,
//         "iddivisi"     => $iddivisi,
//         "s_awal"       => $stokawal,
//         "debet"        => $stokdebet,
//         "kredit"       => $stokkredit,
//         "s_akhir"      => $stokakhir,
//         "belirata2"    => $rata2beli,
//         "jualrata2"    => $rata2jual,
//         "lastmodified" => date("Y-m-d H:i:s"),
//         "user"         => $CI->session->userdata("username"),
//         "isdeleted"    => 0
//      ];

//         $kondisi = ["idbarang"=>$idbarang,"iddivisi"=>$iddivisi];
//         $CI->db->where($kondisi);
//         $ada = $CI->db->get("akum_stok");

//         if($ada->num_rows() == 0 ){
//             $CI->db->set('id', 'UUID()', false);
//             $CI->db->insert("akum_stok", $upStok);
//         }else{
//             $wy = $ada->row_array();
//             $idakum = $wy["id"];

//             $CI->db->where("id",$idakum);
//             $CI->db->update("akum_stok",$upStok);
//         }

//         //update bb_bulanan 
//         updateStokBulanan($upStok,$bulan,$tahun);

// }
// function setAkumStok($calcstok,$jenis,$bulan = NULL,$tahun = NULL){
//     /*
//     cara mudah melakukan pelacakan adalah dari log_stok .. ya kan..
//     //select * from log_stok




//     Intermezo -> Terjadinya Harga Per PCS -> 
//     Cek Last Penjualan -> 

//     //

//     */
//     $CI = & get_instance();
//     $items = $calcstok["content"];
//     $iddivisi = $calcstok["iddivisi"];

//     if($bulan == NULL){
//         $bulan = date("m");
//     }

//     if($tahun == NULL){
//         $tahun = date("Y");
//     }

//     foreach($items as $it){
//         $idbarang   = $it["idbarang"];
//         $harga      = $it["harga"];

//         $stokawal   = getStokAwal($idbarang,$iddivisi,$bulan,$tahun);
//         $stokdebet  = getTotalStok($idbarang,$iddivisi,"1",$bulan,$tahun);
//         $stokkredit = getTotalStok($idbarang,$iddivisi,"2",$bulan,$tahun);


//         $stokakhir  = ($stokawal+$stokdebet) - $stokkredit;


//         //hitung rata2beli 
//           //1. cek yang bulan lalu dulu 
//           $dbeli = getRata2BeliLalu($idbarang,$iddivisi,$bulan,$tahun);
//           // $hasil = ["belirata2"=>$cx["hbelirata2"],"totbeli"=>$cx["totalbeli"]];
//          // print_r($dbeli);
//           $hbelilalu   = $dbeli["belirata2"];
//           $totbelilalu = $dbeli["totbeli"];

//           //cek beli bulan ini 
//           $nowbeli = getRata2BeliBulanIni($idbarang,$iddivisi,$bulan,$tahun);
//         //  print_r($nowbeli);
//           $hbelinow = $nowbeli["belirata2"];
//           $totbelinow = $nowbeli["totbeli"];



//           if(($totbelilalu=="0" && ($totbelinow=="0" || $totbelinow == "")) ){
//               $rata2beli = $harga;
//           }else{
//             $rata2beli = (($hbelilalu*$totbelilalu) + ($hbelinow*$totbelinow)) / ($totbelilalu + $totbelinow);
//           }

//           //get rata2jualbulanlalu
//           $djual = getRata2JualLalu($idbarang,$iddivisi,$bulan,$tahun);
//           $hjuallalu = $djual["jualrata2"];
//           $totjuallalu = $djual["totjual"];

//           $nowjual    = getRata2JualBulanIni($idbarang,$iddivisi,$bulan,$tahun);
//           $hjualnow   = $nowjual["jualrata2"];
//           $totjualnow = $nowjual["totjual"];

//           if(($totjuallalu=="0" && ($totjualnow=="0" || $totjualnow == "")) ){
//             $rata2jual = $harga;
//           }else{
//             $rata2jual = (($hjuallalu*$totjuallalu) + ($hjualnow*$totjualnow)) / ($totjuallalu + $totjualnow);
//             }



//         $upStok =  [
//                  "idbarang" => $idbarang,
//                  "iddivisi" => $iddivisi,
//                  "s_awal"   => $stokawal,
//                  "debet"    => $stokdebet,
//                  "kredit"   => $stokkredit,
//                  "s_akhir"  => $stokakhir,
//                 //  "belirata2" => $rata2beli,
//                 //  "jualrata2" => "",
//                  "lastmodified" => date("Y-m-d H:i:s"),
//                  "user" => $CI->session->userdata("username"),
//                  "isdeleted" => 0
//         ];

//         if($jenis=="beli"){
//             $upStok["belirata2"] = $rata2beli;
//         }elseif($jenis=="jual"){
//             $upStok["jualrata2"] = $rata2jual;
//         }

//        // print_r($upStok);

//         $kondisi = ["idbarang"=>$idbarang,"iddivisi"=>$iddivisi];
//         $CI->db->where($kondisi);
//         $ada = $CI->db->get("akum_stok");

//         if($ada->num_rows() == 0 ){
//             $CI->db->set('id', 'UUID()', false);
//             $CI->db->insert("akum_stok", $upStok);
//         }else{
//             $wy = $ada->row_array();
//             $idakum = $wy["id"];

//             $CI->db->where("id",$idakum);
//             $CI->db->update("akum_stok",$upStok);
//         }

//         //update bb_bulanan 
//         updateStokBulanan($upStok,$bulan,$tahun);
//     }

// }

function updateStokBulanan($idbarang, $iddivisi, $bulan, $tahun)
{
    $CI = &get_instance();

    $stokawal    = getStokAwal($idbarang, $iddivisi, $bulan, $tahun);
    $stokdebet   = getTotalStok($idbarang, $iddivisi, "1", $bulan, $tahun);
    $stokkredit  = getTotalStok($idbarang, $iddivisi, "2", $bulan, $tahun);
    $stokakhir   = ($stokawal + $stokdebet) - $stokkredit;
    $hargaperpcs = getHargaPerPcsJualKhususJual($idbarang, $iddivisi);
    $nilaiStok   = $stokakhir * $hargaperpcs;
    $grandtotal  = $nilaiStok;// getNilaikAkhirStok($idbarang, $iddivisi); // $stokakhir*$hargaperpcs;


    $bbStok = array(
        "bulan" => $bulan,
        "tahun" => $tahun,
        "iddivisi" => $iddivisi,
        "idbarang" => $idbarang,
        "bulan" => $bulan,
        "s_awal" => $stokawal,
        "debet" => $stokdebet,
        "kredit" => $stokkredit,
        "s_akhir" => $stokakhir,
        "user" => $CI->session->userdata("username"),
        "isdeleted" => 0,
        "hargaperpcs" => $hargaperpcs,
        "grandtotal" => $grandtotal

    );

    $kondisi = ["idbarang" => $idbarang, "iddivisi" => $iddivisi, "bulan" => $bulan, "tahun" => $tahun];
    $CI->db->where($kondisi);
    $ada = $CI->db->get("stok_bulanan");

    if ($ada->num_rows() == 0) {
        $CI->db->set('id', 'UUID()', false);
        $bbStok["created"] = date("Y-m-d H:i:s");
        $CI->db->insert("stok_bulanan", $bbStok);
    } else {
        $wy = $ada->row_array();
        $idakum = $wy["id"];
        $bbStok["modified"] = date("Y-m-d H:i:s");

        $CI->db->where("id", $idakum);
        $CI->db->update("stok_bulanan", $bbStok);
    }
}

function updateJasaOrangBulanan($idbarang, $iddivisi, $bulan, $tahun)
{
    $CI = &get_instance();

    $awal        = getJasaOrangAwal($idbarang, $iddivisi, $bulan, $tahun); //$hasil = array("saldo"=>$ck["saldo"],"nominalsaldo"=>$ck["nominalsaldo"]);
    $stokawal    = $awal["saldo"];
    $n_awal      = $awal["nominalsaldo"];
    $debet       = getTotalJasaOrang($idbarang, $iddivisi, "1", $bulan, $tahun); //array("jml"=>$dt["jml"],"jmlnominal"=>$dt["jmlnominal"]);
    $stokdebet   = $debet["jml"];
    $n_debet     = $debet["jmlnominal"];
    $kredit      = getTotalJasaOrang($idbarang, $iddivisi, "2", $bulan, $tahun);
    $stokkredit  = $kredit["jml"];
    $n_kredit    = $kredit["jmlnominal"];

    $s_akhir     = $stokawal + $stokdebet - $stokkredit;
    $n_akhir     = $n_awal + $n_debet - $n_kredit;

    $bbJasa = array(
        "bulan"       => $bulan,
        "tahun"       => $tahun,
        "iddivisi"    => $iddivisi,
        "idbarang"    => $idbarang,
        "bulan"       => $bulan,
        "s_awal"      => $stokawal,
        "n_awal"      => $n_awal,
        "debet"       => $stokdebet,
        "n_debet"     => $n_debet,
        "kredit"      => $stokkredit,
        "n_kredit"    => $n_kredit,
        "s_akhir"     => $s_akhir,
        "n_akhir"     => $n_akhir,
        "user"        => $CI->session->userdata("username"),
        "isdeleted"   => 0,

    );


    $kondisi = ["idbarang" => $idbarang, "iddivisi" => $iddivisi, "bulan" => $bulan, "tahun" => $tahun];
    $CI->db->where($kondisi);
    $ada = $CI->db->get("sg_bulanan");

    if ($ada->num_rows() == 0) {
        $CI->db->set('id', 'UUID()', false);
        $bbJasa["created"] = date("Y-m-d H:i:s");
        $CI->db->insert("sg_bulanan", $bbJasa);
    } else {
        $wy = $ada->row_array();
        $idakum = $wy["id"];
        $bbJasa["modified"] = date("Y-m-d H:i:s");

        $CI->db->where("id", $idakum);
        $CI->db->update("sg_bulanan", $bbJasa);
    }
}


function updateTeamBulanan($idteam, $iddivisi, $bulan, $tahun)
{
    $CI = &get_instance();

    $awal        = getTeamAwal($idteam, $iddivisi, $bulan, $tahun); //$hasil = array("saldo"=>$ck["saldo"],"nominalsaldo"=>$ck["nominalsaldo"]);
    $stokawal    = $awal["saldo"];
    $n_awal      = $awal["nominalsaldo"];
    $debet       = getTotalTeam($idteam, $iddivisi, "1", $bulan, $tahun); //array("jml"=>$dt["jml"],"jmlnominal"=>$dt["jmlnominal"]);
    $n_debet     = $debet["jmlnominal"];
    $kredit      = getTotalTeam($idteam, $iddivisi, "2", $bulan, $tahun);
    $n_kredit    = $kredit["jmlnominal"];
    $n_akhir     = $n_awal + $n_debet - $n_kredit;

    $bbJasa = array(
        "bulan"       => $bulan,
        "tahun"       => $tahun,
        "iddivisi"    => $iddivisi,
        "idteam"      => $idteam,
        "bulan"       => $bulan,
        "s_awal"      => $stokawal,
        "n_awal"      => $n_awal,
        "n_debet"     => $n_debet,
        "n_kredit"    => $n_kredit,
        "n_akhir"     => $n_akhir,
        "user"        => $CI->session->userdata("username"),
        "isdeleted"   => 0,
    );


    $kondisi = ["idteam" => $idteam, "iddivisi" => $iddivisi, "bulan" => $bulan, "tahun" => $tahun];
    $CI->db->where($kondisi);
    $ada = $CI->db->get("team_bulanan");

    if ($ada->num_rows() == 0) {
        $CI->db->set('id', 'UUID()', false);
        $bbJasa["created"] = date("Y-m-d H:i:s");
        $CI->db->insert("team_bulanan", $bbJasa);
    } else {
        $wy = $ada->row_array();
        $idakum = $wy["id"];
        $bbJasa["modified"] = date("Y-m-d H:i:s");

        $CI->db->where("id", $idakum);
        $CI->db->update("team_bulanan", $bbJasa);
    }
}
function updateAkumulasiKolam($temp_idproduksi, $temp_id, $iddivisi, $bulan, $tahun, $tabelacuan)
{
    $CI = &get_instance();

    $databukti = $CI->db->query("select * from $tabelacuan where temp_id=$temp_id")->row_array();
    $idkolam   = $databukti["idkolam"];



    $qtybibit = $CI->db->query("select ifnull(a.qty,0) as totalqtybibit,ifnull(a.total,0) as totalbibit from t_ambilbibitdet a left join t_ambilbibit b on a.temp_id=b.temp_id
                                where b.temp_idproduksi=$temp_idproduksi and a.isdeleted=0 and (b.status='I' or b.status='C') and b.idkolam='$idkolam'")->row_array();
    $totalqtybibit = $qtybibit["totalqtybibit"];
    $totalbibit    = $qtybibit["totalbibit"];

    $qtypakan = $CI->db->query("select ifnull(a.qty,0) as totalqtypakan,ifnull(a.total,0) as totalbibit from t_ambilpakandet a left join t_ambilpakan b on a.temp_id=b.temp_id
                                where b.temp_idproduksi=$temp_idproduksi and a.isdeleted=0 and (b.status='I' or b.status='C') and b.idkolam='$idkolam'")->row_array();
    $totalqtypakan = $qtypakan["totalqtypakan"];
    $totalpakan    = $qtypakan["totalpakan"];

    $jualkonsumen = $CI->db->query("select 
                                    ifnull(a.qtykirim,0) as totalqtykirimkonsumen,
                                    ifnull(a.qtyterima,0) as totalqtyterimakonsumen,
                                    ifnull(a.totalhargapanen,0) as totalpanen, 
                                    ifnull(a.totalhargajual,0) as totaljualkonsumen
                                    from t_jualkonsumendet a left join t_jualkonsumen b on a.temp_id=b.temp_id
                                    where b.temp_idproduksi=$temp_idproduksi and a.isdeleted=0 and (b.status='I' or b.status='C') and a.idkolam='$idkolam'")->row_array();

    $totalqtykirimkonsumen = $jualkonsumen["totalqtykirimkonsumen"];
    $totalqtyterimakonsumen = $jualkonsumen["totalqtyterimakonsumen"];
    $totalpanen = $jualkonsumen["totalpanen"];
    $totaljualkonsumen = $jualkonsumen["totaljualkonsumen"];


    $kirimoutlet = $CI->db->query("select 
                                    ifnull(a.qtykirim,0) as totalqtykirimoutlet,
                                    ifnull(a.qtyterima,0) as totalqtyterimaoutlet,
                                    ifnull(a.totalhargapanen,0) as totalpanenoutlet, 
                                    ifnull(a.totalhargajual,0) as totaljualoutlet
                                    from t_kirimoutletdet a left join t_kirimoutlet b on a.temp_id=b.temp_id
                                    where b.temp_idproduksi=$temp_idproduksi and a.isdeleted=0 and (b.status='I' or b.status='C') and a.idkolam='$idkolam'")->row_array();

    $totalqtykirimoutlet = $kirimoutlet["totalqtykirimoutlet"];
    $totalqtyterimaoutlet = $kirimoutlet["totalqtyterimaoutlet"];
    $totalpanenoutlet = $kirimoutlet["totalpanenoutlet"];
    $totaljualoutlet = $kirimoutlet["totaljualoutlet"];

    // $totalqtykirimoutlet = 0;
    // $totalqtyterimaoutlet = 0;
    // $totalpanenoutlet = 0;
    // $totaljualoutlet = 0;



    $bbJasa = array(
        "temp_idproduksi"         => $temp_idproduksi,
        "iddivisi"                => $iddivisi,
        "idkolam"                 => $idkolam,
        "totalqtybibit"           => $totalqtybibit,
        "totalbibit"              => $totalbibit,
        "totalqtypakan"           => $totalqtypakan,
        "totalpakan"              => $totalpakan,
        "totalqtykirimkonsumen"   => $totalqtykirimkonsumen,
        "totalqtykirimoutlet"     => $totalqtykirimoutlet,
        "totalqtyterimakonsumen"  => $totalqtyterimakonsumen,
        "totalqtyterimaoutlet"    => $totalqtyterimaoutlet,
        "totalpanen"              => $totalpanen,
        "totalpanenoutlet"        => $totalpanenoutlet,
        "totaljualkonsumen"       => $totaljualkonsumen,
        "totaljualoutlet"         => $totaljualoutlet,
        "user"                    => $CI->session->userdata("username"),
        "isdeleted"               => 0,
    );

    $kondisi = ["idkolam" => $idkolam, "iddivisi" => $iddivisi, "temp_idproduksi" => $temp_idproduksi];
    $CI->db->where($kondisi);
    $ada = $CI->db->get("kolam_akumulasi");

    if ($ada->num_rows() == 0) {
        $CI->db->set('id', 'UUID()', false);
        $bbJasa["created"] = date("Y-m-d H:i:s");
        $CI->db->insert("kolam_akumulasi", $bbJasa);
    } else {
        $wy = $ada->row_array();
        $idakum = $wy["id"];
        $bbJasa["modified"] = date("Y-m-d H:i:s");

        $CI->db->where("id", $idakum);
        $CI->db->update("kolam_akumulasi", $bbJasa);
    }
}

function updateJasaMekanikBulanan($idmekanik, $iddivisi, $bulan, $tahun)
{
    $CI = &get_instance();

    $awal        = getJasaMekanikAwal($idmekanik, $iddivisi, $bulan, $tahun); //$hasil = array("saldo"=>$ck["saldo"],"nominalsaldo"=>$ck["nominalsaldo"]);
    $stokawal    = $awal["saldo"];
    $n_awal      = $awal["nominalsaldo"];
    $debet       = getTotalJasaMekanik($idmekanik, $iddivisi, "1", $bulan, $tahun); //array("jml"=>$dt["jml"],"jmlnominal"=>$dt["jmlnominal"]);
    $stokdebet   = $debet["jml"];
    $n_debet     = $debet["jmlnominal"];
    $kredit      = getTotalJasaMekanik($idmekanik, $iddivisi, "2", $bulan, $tahun);
    $stokkredit  = $kredit["jml"];
    $n_kredit    = $kredit["jmlnominal"];

    $s_akhir     = $stokawal + $stokdebet - $stokkredit;
    $n_akhir     = $n_awal + $n_debet - $n_kredit;

    $bbJasa = array(
        "bulan"       => $bulan,
        "tahun"       => $tahun,
        "iddivisi"    => $iddivisi,
        "idmekanik"    => $idmekanik,
        "bulan"       => $bulan,
        "s_awal"      => $stokawal,
        "n_awal"      => $n_awal,
        "debet"       => $stokdebet,
        "n_debet"     => $n_debet,
        "kredit"      => $stokkredit,
        "n_kredit"    => $n_kredit,
        "s_akhir"     => $s_akhir,
        "n_akhir"     => $n_akhir,
        "user"        => $CI->session->userdata("username"),
        "isdeleted"   => 0,

    );


    $kondisi = ["idmekanik" => $idmekanik, "iddivisi" => $iddivisi, "bulan" => $bulan, "tahun" => $tahun];
    $CI->db->where($kondisi);
    $ada = $CI->db->get("mekanik_bulanan");

    if ($ada->num_rows() == 0) {
        $CI->db->set('id', 'UUID()', false);
        $bbJasa["created"] = date("Y-m-d H:i:s");
        $CI->db->insert("mekanik_bulanan", $bbJasa);
    } else {
        $wy = $ada->row_array();
        $idakum = $wy["id"];
        $bbJasa["modified"] = date("Y-m-d H:i:s");

        $CI->db->where("id", $idakum);
        $CI->db->update("mekanik_bulanan", $bbJasa);
    }
}
function updateBarangBonBulanan($idbarang, $iddivisi, $bulan, $tahun)
{
    $CI = &get_instance();

    $awal        = getBarangBonAwal($idbarang, $iddivisi, $bulan, $tahun); //$hasil = array("saldo"=>$ck["saldo"],"nominalsaldo"=>$ck["nominalsaldo"]);
    $stokawal    = $awal["saldo"];
    $n_awal      = $awal["nominalsaldo"];
    $debet       = getTotalBarangBon($idbarang, $iddivisi, "1", $bulan, $tahun); //array("jml"=>$dt["jml"],"jmlnominal"=>$dt["jmlnominal"]);
    $stokdebet   = $debet["jml"];
    $n_debet     = $debet["jmlnominal"];
    $kredit      = getTotalBarangBon($idbarang, $iddivisi, "2", $bulan, $tahun);
    $stokkredit  = $kredit["jml"];
    $n_kredit    = $kredit["jmlnominal"];

    $s_akhir     = $stokawal + $stokdebet - $stokkredit;
    $n_akhir     = $n_awal + $n_debet - $n_kredit;

    $bbBarangBon = array(
        "bulan"       => $bulan,
        "tahun"       => $tahun,
        "iddivisi"    => $iddivisi,
        "idbarang"    => $idbarang,
        "bulan"       => $bulan,
        "s_awal"      => $stokawal,
        "n_awal"      => $n_awal,
        "debet"       => $stokdebet,
        "n_debet"     => $n_debet,
        "kredit"      => $stokkredit,
        "n_kredit"    => $n_kredit,
        "s_akhir"     => $s_akhir,
        "n_akhir"     => $n_akhir,
        "user"        => $CI->session->userdata("username"),
        "isdeleted"   => 0,

    );

    // print_r($bbBarangBon);


    $kondisi = ["idbarang" => $idbarang, "iddivisi" => $iddivisi, "bulan" => $bulan, "tahun" => $tahun];
    $CI->db->where($kondisi);
    $ada = $CI->db->get("stokkitchen_bulanan");

    if ($ada->num_rows() == 0) {
        $CI->db->set('id', 'UUID()', false);
        $bbBarangBon["created"] = date("Y-m-d H:i:s");
        $CI->db->insert("stokkitchen_bulanan", $bbBarangBon);
    } else {
        $wy = $ada->row_array();
        $idakum = $wy["id"];
        $bbBarangBon["modified"] = date("Y-m-d H:i:s");

        $CI->db->where("id", $idakum);
        $CI->db->update("stokkitchen_bulanan", $bbBarangBon);
    }
}

function updateJasaBulanan($idbarang, $iddivisi, $bulan, $tahun)
{
    $CI = &get_instance();

    $awal        = getJasaAwal($idbarang, $iddivisi, $bulan, $tahun); //$hasil = array("saldo"=>$ck["saldo"],"nominalsaldo"=>$ck["nominalsaldo"]);
    $stokawal    = $awal["saldo"];
    $n_awal      = $awal["nominalsaldo"];
    $debet       = getTotalJasa($idbarang, $iddivisi, "1", $bulan, $tahun); //array("jml"=>$dt["jml"],"jmlnominal"=>$dt["jmlnominal"]);
    $stokdebet   = $debet["jml"];
    $n_debet     = $debet["jmlnominal"];
    $kredit      = getTotalJasa($idbarang, $iddivisi, "2", $bulan, $tahun);
    $stokkredit  = $kredit["jml"];
    $n_kredit    = $kredit["jmlnominal"];

    $s_akhir     = $stokawal + $stokdebet - $stokkredit;
    $n_akhir     = $n_awal + $n_debet - $n_kredit;

    $bbJasa = array(
        "bulan"       => $bulan,
        "tahun"       => $tahun,
        "iddivisi"    => $iddivisi,
        "idbarang"    => $idbarang,
        "bulan"       => $bulan,
        "s_awal"      => $stokawal,
        "n_awal"      => $n_awal,
        "debet"       => $stokdebet,
        "n_debet"     => $n_debet,
        "kredit"      => $stokkredit,
        "n_kredit"    => $n_kredit,
        "s_akhir"     => $s_akhir,
        "n_akhir"     => $n_akhir,
        "user"        => $CI->session->userdata("username"),
        "isdeleted"   => 0,

    );


    $kondisi = ["idbarang" => $idbarang, "iddivisi" => $iddivisi, "bulan" => $bulan, "tahun" => $tahun];
    $CI->db->where($kondisi);
    $ada = $CI->db->get("room_bulanan");

    if ($ada->num_rows() == 0) {
        $CI->db->set('id', 'UUID()', false);
        $bbJasa["created"] = date("Y-m-d H:i:s");
        $CI->db->insert("room_bulanan", $bbJasa);
    } else {
        $wy = $ada->row_array();
        $idakum = $wy["id"];
        $bbJasa["modified"] = date("Y-m-d H:i:s");

        $CI->db->where("id", $idakum);
        $CI->db->update("room_bulanan", $bbJasa);
    }
}

function updatePaketBulanan($idbarang, $iddivisi, $bulan, $tahun)
{
    $CI = &get_instance();

    $awal        = getPaketAwal($idbarang, $iddivisi, $bulan, $tahun); //$hasil = array("saldo"=>$ck["saldo"],"nominalsaldo"=>$ck["nominalsaldo"]);
    $stokawal    = $awal["saldo"];
    $n_awal      = $awal["nominalsaldo"];
    $debet       = getTotalPaket($idbarang, $iddivisi, "1", $bulan, $tahun); //array("jml"=>$dt["jml"],"jmlnominal"=>$dt["jmlnominal"]);
    $stokdebet   = $debet["jml"];
    $n_debet     = $debet["jmlnominal"];
    $kredit      = getTotalPaket($idbarang, $iddivisi, "2", $bulan, $tahun);
    $stokkredit  = $kredit["jml"];
    $n_kredit    = $kredit["jmlnominal"];

    $s_akhir     = $stokawal + $stokdebet - $stokkredit;
    $n_akhir     = $n_awal + $n_debet - $n_kredit;

    $bbJasa = array(
        "bulan"       => $bulan,
        "tahun"       => $tahun,
        "iddivisi"    => $iddivisi,
        "idbarang"    => $idbarang,
        "bulan"       => $bulan,
        "s_awal"      => $stokawal,
        "n_awal"      => $n_awal,
        "debet"       => $stokdebet,
        "n_debet"     => $n_debet,
        "kredit"      => $stokkredit,
        "n_kredit"    => $n_kredit,
        "s_akhir"     => $s_akhir,
        "n_akhir"     => $n_akhir,
        "user"        => $CI->session->userdata("username"),
        "isdeleted"   => 0,

    );


    $kondisi = ["idbarang" => $idbarang, "iddivisi" => $iddivisi, "bulan" => $bulan, "tahun" => $tahun];
    $CI->db->where($kondisi);
    $ada = $CI->db->get("paket_bulanan");

    if ($ada->num_rows() == 0) {
        $CI->db->set('id', 'UUID()', false);
        $bbJasa["created"] = date("Y-m-d H:i:s");
        $CI->db->insert("paket_bulanan", $bbJasa);
    } else {
        $wy = $ada->row_array();
        $idakum = $wy["id"];
        $bbJasa["modified"] = date("Y-m-d H:i:s");

        $CI->db->where("id", $idakum);
        $CI->db->update("paket_bulanan", $bbJasa);
    }
}

function getAkumSuplier($idsuplier, $iddivisi)
{
    $CI = &get_instance();
    $bulan = date("n");
    $tahun = date("Y");
    //cek di log_stok -> Stok yang masuk
    // $cek = $CI->db->query("select 
    //                         COALESCE(SUM( if(jenis='TUNAI',grandtotal,0) ),0) as totTunai,
    //                         COALESCE(SUM( if(jenis='KREDIT',grandtotal,0) ),0) as totKredit,
    //                         COALESCE(SUM( if(jenis='BAYAR',grandtotal,0) ),0) as totBayar
    //                         from log_suplier where 
    //                         iddivisi   = '$iddivisi' and 
    //                         idsuplier  = '$idsuplier' and 
    //                         YEAR(tgl)  = '$tahun' and 
    //                         MONTH(tgl) = '$bulan'
    //                         ");
    $cek = $CI->db->query("select 
                            COALESCE(SUM( if(jenis='TUNAI',grandtotal,0) ),0) as totTunai,
                            COALESCE(SUM( if(jenis='KREDIT',grandtotal,0) ),0) as totKredit,
                            COALESCE(SUM( if(jenis='BAYAR',grandtotal,0) ),0) as totBayar
                            from log_suplier where 
                            iddivisi   = '$iddivisi' and 
                            idsuplier  = '$idsuplier'
                            
                            ");

    if ($cek->num_rows() == 0) {
        $hasil = ["totTunai" => 0, "totKredit" => 0, "totBayar" => 0];
    } else {
        $hasil    = $cek->row_array();
    }

    return $hasil;
}

function getAkumPelanggan($idpelanggan, $iddivisi)
{
    $CI = &get_instance();
    $bulan = date("n");
    $tahun = date("Y");

    //cek di log_stok -> Stok yang masuk
    $cek = $CI->db->query("select 
                            COALESCE(SUM( if(jenis='TUNAI',grandtotal,0) ),0) as totTunai,
                            COALESCE(SUM( if(jenis='KREDIT',grandtotal,0) ),0) as totPiutang,
                            COALESCE(SUM( if(jenis='BAYAR',grandtotal,0) ),0) as totBayar
                            from log_pelanggan where 
                            iddivisi   = '$iddivisi' and 
                            idpelanggan  = '$idpelanggan' and 
                            YEAR(tgl)  = '$tahun' and 
                            MONTH(tgl) = '$bulan'");
    if ($cek->num_rows() == 0) {
        $hasil = ["totTunai" => 0, "totPiutang" => 0, "totBayar" => 0];
    } else {
        $hasil    = $cek->row_array();
    }

    return $hasil;
}

function getRata2BeliBulanIni($idbarang, $iddivisi, $bulan = NULL, $tahun = NULL)
{
    $CI = &get_instance();
    // if($bulan == NULL){
    //     $bulan = date("n");
    // }

    // if($tahun == NULL){
    //     $tahun = date("Y");
    // }

    $query = "select sum(a.qty*a.harga)/sum(a.qty) as hbelirata2,sum(a.qty) as totbeli from t_pembeliandet a left join t_pembelian b on a.temp_id=b.temp_id 
               where a.isdeleted=0 and b.isdeleted=0 and b.status='C'
               and a.idbarang='$idbarang' ";
    //  and YEAR(b.tglinvoice)='$tahun' and MONTH(b.tglinvoice)='$bulan' 



    $dx = $CI->db->query($query);
    if ($dx->num_rows() == 0) {
        $hasil = ["belirata2" => 0, "totbeli" => 0];
    } else {
        $ck = $dx->row_array();
        $hasil = ["belirata2" => $ck["hbelirata2"], "totbeli" => $ck["totbeli"]];
    }
    return $hasil;
}

function getRata2BeliLalu($idbarang, $iddivisi, $bulan = NULL, $tahun = NULL)
{
    $CI = &get_instance();

    if ($bulan == NULL) {
        $bulan = date("n");
    }

    if ($tahun == NULL) {
        $tahun = date("Y");
    }

    //saldo awal ambil dari saldo akhir bulan kemarin..
    if ($bulan == "1") {
        $tahun = $tahun - 1;
        $bulan = "12";
    } else {
        $bulan = $bulan - 1;
    }

    //dasar rata2beli :
    // dari pembelian di bulan tsb , where idbarang 

    $dt            = getInfoBarang($idbarang);
    $satuandefault = $dt["idsatuan"];

    //cek pembelian jml,harga,satuan , kemudian total harga/ total jml beli = jadi harga rata2 

    $query = "select sum(a.qty*a.harga)/sum(a.qty) as hbelirata2,sum(a.qty) as totbeli from t_pembeliandet a left join t_pembelian b on a.temp_id=b.temp_id 
               where a.isdeleted=0 and b.isdeleted=0 and b.status='C' and YEAR(b.tglinvoice)='$tahun' and MONTH(b.tglinvoice)='$bulan' 
               and a.idbarang='$idbarang' ";


    $dx = $CI->db->query($query);
    if ($dx->num_rows() == 0) {
        $hasil = ["belirata2" => 0, "totbeli" => 0];
    } else {
        $ck = $dx->row_array();
        $hasil = ["belirata2" => $ck["hbelirata2"], "totbeli" => $ck["totbeli"]];
    }
    return $hasil;
}

function getRata2JualBulanIni($idbarang, $iddivisi, $bulan = NULL, $tahun = NULL)
{
    $CI = &get_instance();
    if ($bulan == NULL) {
        $bulan = date("n");
    }

    if ($tahun == NULL) {
        $tahun = date("Y");
    }

    //rumus rata2 = Hargajual * qty   / totqty
    $cek = $CI->db->query("select sum(harga*qty)/sum(qty) as hrata,sum(qty) totqty
                           from log_stok where 
                           idbarang = '$idbarang' and 
                           iddivisi = '$iddivisi' and 
                           jenis = 'jual' and 
                           YEAR(tgl)='$tahun' and 
                           MONTH(tgl) = '$bulan' 
                           ");
    if ($cek->num_rows() == 0) {
        $hasil = ["jualrata2" => 0, "totjual" => 0];
    } else {
        $yes = $cek->row_array();
        $hasil = ["jualrata2" => $yes["hrata"], "totjual" => $yes["totqty"]];
    }

    return $hasil;
}

function getRata2JualLalu($idbarang, $iddivisi, $bulan = NULL, $tahun = NULL)
{
    $CI = &get_instance();
    if ($bulan == NULL) {
        $bulan = date("n");
    }

    if ($tahun == NULL) {
        $tahun = date("Y");
    }
    //saldo awal ambil dari saldo akhir bulan kemarin..
    if ($bulan == "1") {
        $tahun = $tahun - 1;
        $bulan = "12";
    } else {
        $bulan = $bulan - 1;
    }

    $query = "select ifnull(jualrata2,0) as hjualrata2,
                     ifnull(totjual,0) as totaljual  
                     from stok_bulanan where 
                     idbarang='$idbarang' and
                      bulan=$bulan and 
                      tahun=$tahun and 
                      iddivisi='$iddivisi'";

    $dx = $CI->db->query($query);
    if ($dx->num_rows() == 0) {
        $hasil = ["jualrata2" => 0, "totjual" => 0];
    } else {
        $ck = $dx->row_array();
        $hasil = ["jualrata2" => $ck["hjualrata2"], "totjual" => $ck["totaljual"]];
    }
    return $hasil;
}

function getTotalStok($idbarang, $iddivisi, $dk, $bulan = NULL, $tahun = NULL)
{
    $CI = &get_instance();
    if ($bulan == NULL) {
        $bulan = date("n");
    }

    if ($bulan == NULL) {
        $tahun = date("Y");
    }


    //cek di log_stok -> Stok yang masuk
    $cek = $CI->db->query("select COALESCE(SUM(qty),0) as jml from log_stok where 
                          iddivisi   = '$iddivisi' and 
                          idbarang   = '$idbarang' and 
                          dk         =  $dk        and
                          YEAR(tgl)  = '$tahun' and 
                          MONTH(tgl) = '$bulan' ");
    if ($cek->num_rows() == 0) {
        $hasil = 0;
    } else {
        $dt = $cek->row_array();
        $hasil = $dt["jml"];
    }
    return $hasil;
}

function getStokAwal($idbarang, $iddivisi, $bulan = NULL, $tahun = NULL)
{
    $CI = &get_instance();
    if ($bulan == NULL) {
        $bulan = date("n");
    }
    if ($tahun == NULL) {
        $tahun = date("Y");
    }

    //saldo awal ambil dari saldo akhir bulan kemarin..
    if ($bulan == "1") {
        $tahun = $tahun - 1;
        $bulan = "12";
    } else {
        $bulan = $bulan - 1;
    }

    $query = "select ifnull(s_akhir,0) as saldo from stok_bulanan where idbarang='$idbarang' and bulan='$bulan' and tahun='$tahun' and iddivisi='$iddivisi'";

    $dx = $CI->db->query($query);
    if ($dx->num_rows() == 0) {
        $hasil = 0;
    } else {
        $ck = $dx->row_array();
        $hasil = $ck["saldo"];
    }
    return $hasil;
}

function getJasaOrangAwal($idbarang, $iddivisi, $bulan = NULL, $tahun = NULL)
{
    $CI = &get_instance();
    if ($bulan == NULL) {
        $bulan = date("n");
    }
    if ($tahun == NULL) {
        $tahun = date("Y");
    }

    //saldo awal ambil dari saldo akhir bulan kemarin..
    if ($bulan == "1") {
        $tahun = $tahun - 1;
        $bulan = "12";
    } else {
        $bulan = $bulan - 1;
    }

    $query = "select ifnull(s_akhir,0) as saldo,
              ifnull(n_akhir,0) as nominalsaldo
              from sg_bulanan where idbarang='$idbarang' and bulan='$bulan' and tahun='$tahun' and iddivisi='$iddivisi'";

    $dx = $CI->db->query($query);
    if ($dx->num_rows() == 0) {
        $hasil = array("saldo" => 0, "nominalsaldo" => 0);
    } else {
        $ck    = $dx->row_array();
        $hasil = array("saldo" => $ck["saldo"], "nominalsaldo" => $ck["nominalsaldo"]);
    }
    return $hasil;
}
function getTeamAwal($idteam, $iddivisi, $bulan = NULL, $tahun = NULL)
{
    $CI = &get_instance();
    if ($bulan == NULL) {
        $bulan = date("n");
    }
    if ($tahun == NULL) {
        $tahun = date("Y");
    }

    //saldo awal ambil dari saldo akhir bulan kemarin..
    if ($bulan == "1") {
        $tahun = $tahun - 1;
        $bulan = "12";
    } else {
        $bulan = $bulan - 1;
    }

    $query = "select ifnull(s_akhir,0) as saldo,
              ifnull(n_akhir,0) as nominalsaldo
              from team_bulanan where idteam='$idteam' and bulan='$bulan' and tahun='$tahun' and iddivisi='$iddivisi'";

    $dx = $CI->db->query($query);
    if ($dx->num_rows() == 0) {
        $hasil = array("saldo" => 0, "nominalsaldo" => 0);
    } else {
        $ck    = $dx->row_array();
        $hasil = array("saldo" => $ck["saldo"], "nominalsaldo" => $ck["nominalsaldo"]);
    }
    return $hasil;
}

function getJasaMekanikAwal($idmekanik, $iddivisi, $bulan = NULL, $tahun = NULL)
{
    $CI = &get_instance();
    if ($bulan == NULL) {
        $bulan = date("n");
    }
    if ($tahun == NULL) {
        $tahun = date("Y");
    }

    //saldo awal ambil dari saldo akhir bulan kemarin..
    if ($bulan == "1") {
        $tahun = $tahun - 1;
        $bulan = "12";
    } else {
        $bulan = $bulan - 1;
    }

    $query = "select ifnull(s_akhir,0) as saldo,
              ifnull(n_akhir,0) as nominalsaldo
              from mekanik_bulanan where idmekanik='$idmekanik' and bulan='$bulan' and tahun='$tahun' and iddivisi='$iddivisi'";

    $dx = $CI->db->query($query);
    if ($dx->num_rows() == 0) {
        $hasil = array("saldo" => 0, "nominalsaldo" => 0);
    } else {
        $ck    = $dx->row_array();
        $hasil = array("saldo" => $ck["saldo"], "nominalsaldo" => $ck["nominalsaldo"]);
    }
    return $hasil;
}

function getBarangBonAwal($idbarang, $iddivisi, $bulan = NULL, $tahun = NULL)
{
    $CI = &get_instance();
    if ($bulan == NULL) {
        $bulan = date("n");
    }
    if ($tahun == NULL) {
        $tahun = date("Y");
    }

    //saldo awal ambil dari saldo akhir bulan kemarin..
    if ($bulan == "1") {
        $tahun = $tahun - 1;
        $bulan = "12";
    } else {
        $bulan = $bulan - 1;
    }

    $query = "select ifnull(s_akhir,0) as saldo,
              ifnull(n_akhir,0) as nominalsaldo
              from stokkitchen_bulanan where idbarang='$idbarang' and bulan='$bulan' and tahun='$tahun' and iddivisi='$iddivisi'";

    $dx = $CI->db->query($query);
    if ($dx->num_rows() == 0) {
        $hasil = array("saldo" => 0, "nominalsaldo" => 0);
    } else {
        $ck    = $dx->row_array();
        $hasil = array("saldo" => $ck["saldo"], "nominalsaldo" => $ck["nominalsaldo"]);
    }
    return $hasil;
}

function getJasaAwal($idbarang, $iddivisi, $bulan = NULL, $tahun = NULL)
{
    $CI = &get_instance();
    if ($bulan == NULL) {
        $bulan = date("n");
    }
    if ($tahun == NULL) {
        $tahun = date("Y");
    }

    //saldo awal ambil dari saldo akhir bulan kemarin..
    if ($bulan == "1") {
        $tahun = $tahun - 1;
        $bulan = "12";
    } else {
        $bulan = $bulan - 1;
    }

    $query = "select ifnull(s_akhir,0) as saldo,
              ifnull(n_akhir,0) as nominalsaldo
              from room_bulanan where idbarang='$idbarang' and bulan='$bulan' and tahun='$tahun' and iddivisi='$iddivisi'";

    $dx = $CI->db->query($query);
    if ($dx->num_rows() == 0) {
        $hasil = array("saldo" => 0, "nominalsaldo" => 0);
    } else {
        $ck    = $dx->row_array();
        $hasil = array("saldo" => $ck["saldo"], "nominalsaldo" => $ck["nominalsaldo"]);
    }
    return $hasil;
}

function getPaketAwal($idbarang, $iddivisi, $bulan = NULL, $tahun = NULL)
{
    $CI = &get_instance();
    if ($bulan == NULL) {
        $bulan = date("n");
    }
    if ($tahun == NULL) {
        $tahun = date("Y");
    }

    //saldo awal ambil dari saldo akhir bulan kemarin..
    if ($bulan == "1") {
        $tahun = $tahun - 1;
        $bulan = "12";
    } else {
        $bulan = $bulan - 1;
    }

    $query = "select ifnull(s_akhir,0) as saldo,
              ifnull(n_akhir,0) as nominalsaldo
              from paket_bulanan where idbarang='$idbarang' and bulan='$bulan' and tahun='$tahun' and iddivisi='$iddivisi'";

    $dx = $CI->db->query($query);
    if ($dx->num_rows() == 0) {
        $hasil = array("saldo" => 0, "nominalsaldo" => 0);
    } else {
        $ck    = $dx->row_array();
        $hasil = array("saldo" => $ck["saldo"], "nominalsaldo" => $ck["nominalsaldo"]);
    }
    return $hasil;
}


function getTotalJasaOrang($idbarang, $iddivisi, $dk, $bulan = NULL, $tahun = NULL)
{
    $CI = &get_instance();
    if ($bulan == NULL) {
        $bulan = date("n");
    }

    if ($bulan == NULL) {
        $tahun = date("Y");
    }

    //cek di log_jasaorang -> Stok yang masuk
    $cek = $CI->db->query("select 
                          COALESCE(SUM(qty),0) as jml,
                          COALESCE(SUM(total),0) as jmlnominal
                          from log_jasaorang where 
                          iddivisi   = '$iddivisi' and 
                          idjasaorang   = '$idbarang' and 
                          dk         =  $dk        and
                          YEAR(tgl)  = '$tahun' and 
                          MONTH(tgl) = '$bulan' ");

    if ($cek->num_rows() == 0) {
        $hasil = array("jml" => 0, "jmlnominal" => 0);
    } else {
        $dt = $cek->row_array();
        $hasil = array("jml" => $dt["jml"], "jmlnominal" => $dt["jmlnominal"]);
    }

    return $hasil;
}
function getTotalTeam($idteam, $iddivisi, $dk, $bulan = NULL, $tahun = NULL)
{
    $CI = &get_instance();
    if ($bulan == NULL) {
        $bulan = date("n");
    }

    if ($bulan == NULL) {
        $tahun = date("Y");
    }

    //cek di log_jasaorang -> Stok yang masuk
    $cek = $CI->db->query("select 
                          
                          COALESCE(SUM(nominal),0) as jmlnominal
                          from log_team where 
                          iddivisi   = '$iddivisi' and 
                          idteam   = '$idteam' and 
                          dk         =  $dk        and
                          YEAR(tgl)  = '$tahun' and 
                          MONTH(tgl) = '$bulan' ");

    if ($cek->num_rows() == 0) {
        $hasil = array("jmlnominal" => 0);
    } else {
        $dt = $cek->row_array();
        $hasil = array("jmlnominal" => $dt["jmlnominal"]);
    }

    return $hasil;
}

function getTotalJasaMekanik($idmekanik, $iddivisi, $dk, $bulan = NULL, $tahun = NULL)
{
    $CI = &get_instance();
    if ($bulan == NULL) {
        $bulan = date("n");
    }

    if ($bulan == NULL) {
        $tahun = date("Y");
    }

    //cek di log_jasaorang -> Stok yang masuk
    $cek = $CI->db->query("select 
                          COALESCE(SUM(qty),0) as jml,
                          COALESCE(SUM(total),0) as jmlnominal
                          from log_mekanik where 
                          iddivisi   = '$iddivisi' and 
                          idmekanik   = '$idmekanik' and 
                          dk         =  $dk        and
                          YEAR(tgl)  = '$tahun' and 
                          MONTH(tgl) = '$bulan' ");

    if ($cek->num_rows() == 0) {
        $hasil = array("jml" => 0, "jmlnominal" => 0);
    } else {
        $dt = $cek->row_array();
        $hasil = array("jml" => $dt["jml"], "jmlnominal" => $dt["jmlnominal"]);
    }

    return $hasil;
}

function getTotalBarangBon($idbarang, $iddivisi, $dk, $bulan = NULL, $tahun = NULL)
{
    $CI = &get_instance();
    if ($bulan == NULL) {
        $bulan = date("n");
    }

    if ($bulan == NULL) {
        $tahun = date("Y");
    }

    //cek di log_jasaorang -> Stok yang masuk
    $cek = $CI->db->query("select 
                          COALESCE(SUM(qty),0) as jml,
                          COALESCE(SUM(total),0) as jmlnominal
                          from log_kitchen where 
                          iddivisi   = '$iddivisi' and 
                          idbarang   = '$idbarang' and 
                          dk         =  $dk        and
                          YEAR(tgl)  = '$tahun' and 
                          MONTH(tgl) = '$bulan' ");

    if ($cek->num_rows() == 0) {
        $hasil = array("jml" => 0, "jmlnominal" => 0);
    } else {
        $dt = $cek->row_array();
        $hasil = array("jml" => $dt["jml"], "jmlnominal" => $dt["jmlnominal"]);
    }

    return $hasil;
}
function getTotalJasa($idbarang, $iddivisi, $dk, $bulan = NULL, $tahun = NULL)
{
    $CI = &get_instance();
    if ($bulan == NULL) {
        $bulan = date("n");
    }

    if ($bulan == NULL) {
        $tahun = date("Y");
    }

    //cek di log_jasaorang -> Stok yang masuk
    $cek = $CI->db->query("select 
                          COALESCE(SUM(qty),0) as jml,
                          COALESCE(SUM(totaljual),0) as jmlnominal
                          from log_jasa where 
                          iddivisi   = '$iddivisi' and 
                          idjasa   = '$idbarang' and 
                          dk         =  $dk        and
                          YEAR(tgl)  = '$tahun' and 
                          MONTH(tgl) = '$bulan' ");

    if ($cek->num_rows() == 0) {
        $hasil = array("jml" => 0, "jmlnominal" => 0);
    } else {
        $dt = $cek->row_array();
        $hasil = array("jml" => $dt["jml"], "jmlnominal" => $dt["jmlnominal"]);
    }

    return $hasil;
}

function getTotalPaket($idbarang, $iddivisi, $dk, $bulan = NULL, $tahun = NULL)
{
    $CI = &get_instance();
    if ($bulan == NULL) {
        $bulan = date("n");
    }

    if ($bulan == NULL) {
        $tahun = date("Y");
    }

    //cek di log_jasaorang -> Stok yang masuk
    $cek = $CI->db->query("select 
                          COALESCE(SUM(qty),0) as jml,
                          COALESCE(SUM(total),0) as jmlnominal
                          from log_paket where 
                          iddivisi   = '$iddivisi' and 
                          idpaket   = '$idbarang' and 
                          dk         =  $dk        and
                          YEAR(tgl)  = '$tahun' and 
                          MONTH(tgl) = '$bulan' ");

    if ($cek->num_rows() == 0) {
        $hasil = array("jml" => 0, "jmlnominal" => 0);
    } else {
        $dt = $cek->row_array();
        $hasil = array("jml" => $dt["jml"], "jmlnominal" => $dt["jmlnominal"]);
    }

    return $hasil;
}


function cekBayar($idbayar)
{

    // //echo logTime("Cek Bayar");
    $CI = &get_instance();
    $b = $CI->db->query("select ketbayar as bayar from m_bayar where id='$idbayar'")->row_array();
    return $b["bayar"];
}

function getIdBayar($ketbayar)
{

    // //echo logTime("Cek Bayar");
    $CI = &get_instance();
    $b = $CI->db->query("select id from m_bayar where ketbayar='$ketbayar'")->row_array();
    return $b["id"];
}

function sendToLogStok($data, $bulan, $tahun, $tabeldet)
{
    // //echo logTime("Start sendToLogStok");
    $CI = &get_instance();
    $all   = $data["content"];
    $jenis = $data["jenis"];
    $ket = $data["ket"];


    $no = 0;
    $hppjual = 0;
    foreach ($all as $a) {
        $no++;
        $logstok  = [];
        $logstok  = $data;
        $user   = $data["user"];
        $time   = $data["time"];
        $jenis  = $data["jenis"];

        unset($logstok["content"]);
        unset($logstok["time"]);
        unset($logstok["user"]);

        if (isset($a["ytpaket"])) {
            $ytpaket        = ($a["ytpaket"] == "Y") ? "paket" : "";
            $idpaket        = $a["idpaket"];
            $namapaket      = "";
            if ($idpaket != "") {
                $namapaket = judulpaket($idpaket);
            }
        } else {
            $ytpaket = "";
            $idpaket = "";
            $namapaket = "";
        }


        $idbarang   = $a["idbarang"];
        $xy         = getInfoBarang($idbarang);
        $namabarang = $xy["nama"];

        $idsatuaninput     = $a["idsatuan"];
        $logstok["idsatuaninput"] = $idsatuaninput;
        $x = $CI->db->query("select idsatuan,nama from m_barang where id='$idbarang'")->row_array();
        $idsatuandefault = $x["idsatuan"];
        if ($idsatuaninput == $idsatuandefault) {
            $rasio = 1;
        } else {
            $y = $CI->db->query("select rasio from satuanjual where idbarang='$idbarang' and idsatuandefault='$idsatuandefault' and idsatuanconvert='$idsatuaninput'")->row_array();
            $rasio = $y["rasio"];
        }

        if ($jenis == "beli" || $jenis == 'retur') {
            $rasio = 1;
        }

        if (COMPANY_ID == "SALES MOTORIS") {
            $rasio = 1;
        }

        $qtyinput                   = $a["qty"];
        $logstok["qtyinput"]        = $qtyinput;
        $qtyhasil                   = $qtyinput * $rasio;  // 5 * 0.002 = 0.01
        $logstok["qty"]             = $qtyhasil;
        $logstok["iddetail"]        = $a["id"];
        $logstok["ytpaket"]         = $ytpaket;
        $logstok["namapaket"]       = $namapaket;
        $logstok["idbarang"]        = $idbarang;
        $logstok["rasio"]           = $rasio;
        // $logstok["jenis"]           = $jenis;
        $hargainput                 = $a["harga"];

        $logstok["hargainput"]      = $hargainput;
        $harganormal                = $hargainput / $rasio;
        $logstok["harga"]           = $harganormal;
        $logstok["idsatuandefault"] = $idsatuandefault;
        $logstok["ket"]             = $ket;
        $iddivisi                   = $data["iddivisi"];

        if ($jenis == "beli" || $jenis == "masuk") {
            $logstok["hargabeli"]   = $hargainput;
        } elseif ($jenis == "returbeli") {
            $logstok["hargareturbeli"]   = $hargainput;
        } elseif ($jenis == "jual" || $jenis == "pindah") {

            // $hpp       = getHargaPerPcsJualKhususJual($idbarang, $iddivisi);
            $hpp = getHargaJualProduk($idbarang);

            $hpprasio  = $hpp * $rasio; // normal 10.000 , hpp rasio = 10.000 * 0.002 = 
            $zz["hpp"] = $hpprasio; // * $qtyinput;
            $zz["modified"] = date("Y-m-d H:i:s");
            if ($jenis == "pindah") {
                $zz["harga"] = $hpprasio;
            }
            //update di detail transaksinya 
            $CI->db->where("id", $a["id"]);
            $CI->db->update("$tabeldet", $zz);
        } elseif ($jenis == "returjual") {
            $hpp                       = $a["hpp"];
            $logstok["hargareturjual"] = $hpp;
        }

        $kondisi = [
            "iddivisi" => $data["iddivisi"],
            "idbarang" => $idbarang
        ];

        // $custom = goKondisi($data);
        // $newkon =  array_merge($kondisi,$custom);

        $logstok["created"] = $time;
        $logstok["usere"] = $user;
        $CI->db->set('id', 'UUID()', false);

        $CI->db->insert("log_stok", $logstok);

        //temp_id , idbarang , 

        if ($jenis == "beli" || $jenis == "returbeli" || $jenis == "masuk") {
            $hargaperpcs = $a["harga"];
        } elseif ($jenis == "returjual") {
            $hargaperpcs = $a["hpp"] * (1 / $rasio);
        } else {
            $hargaperpcs = getHargaPerPcsJualKhususJual($idbarang, $iddivisi); //$a["hpp"]; 
        }

        //khusus blesscom 
        $hargaperpcs = getHargaJualProduk($idbarang);


        $perpcs = array(
                    "temp_id"      => $a["temp_id"],
                    "jenis"        => $jenis,
                    "iddetail"     => $a["id"],
                    "tothpp"       => $a["tothpp"],
                    "iddivisi"     => $iddivisi,
                    "idbarang"     => $idbarang,
                    "harga"        => $hargaperpcs,
                    "created"      => $time,
                    "timeposting"  => $time,
                    "qty"          => $qtyhasil,
        );

        setHargaPerPcs($perpcs);
        updateStokBulanan($idbarang, $iddivisi, $bulan, $tahun);
    } //selesai perulangan

}

function setHargaPerPcs($perpcs,$bulan = NULL,$tahun= NULL)
{
    $CI = &get_instance();

    $idbarang = $perpcs["idbarang"];
    $iddivisi = $perpcs["iddivisi"];
    $jenis    = $perpcs["jenis"];
    $tothpp   = $perpcs["tothpp"];
    unset($perpcs["tothpp"]);

    $kondisi = "";
    if($bulan != NULL){
        $kondisi = " and year(created)='$tahun' and month(created)='$bulan'";
    }

    $dt = $CI->db->query("select * from hargaperpcs where idbarang='$idbarang' and iddivisi='$iddivisi' $kondisi order by id desc limit 1");
    $ada = $dt->num_rows();

    if ($ada == 0) {
        $qty                   = $perpcs["qty"];
        $harga                 = $perpcs["harga"];
        $total                 = $qty * $harga;
        $qtyakhir              = $qty;
        $nilaiakhir            = $total;
        $hargaperpcsafter      = $total / $qty;
        $perpcs["total"]       = $total;
        $perpcs["qtyakhir"]    = $qtyakhir;
        $perpcs["nilaiakhir"]  = $nilaiakhir;
        $perpcs["hargaperpcs"] = $hargaperpcsafter;
        $CI->db->insert("hargaperpcs", $perpcs);
    } else {
        $dtx               = $dt->row_array();
        $hargaperpcsbefore = $dtx["hargaperpcs"];
        $qtyakhir          = $dtx["qtyakhir"];
        $nilaiakhir        = $dtx["nilaiakhir"];
        $jenis             = $perpcs["jenis"];
        $qtyinput          = $perpcs["qty"];
        $hargainput        = $perpcs["harga"];

        if ($jenis == "jual" || $jenis == "returjual" || $jenis == "pindah") {
            $total  = $tothpp;
        } else {
            $total  = round(floatval($qtyinput) * floatval($hargainput), 2);
        }

        $nilaiakhirbfr = $dtx["nilaiakhir"];
        $qtyakhirbfr   = $dtx["qtyakhir"];

        $nilaiafter = $nilaiakhirbfr + $total;
        $qtyafter   = $qtyakhirbfr + $qtyinput;

        if ($jenis == "beli" || $jenis == "masuk") {
            $bagiafter  = (floatval($qtyakhirbfr) + floatval($qtyinput));
            if ($bagiafter == 0) {
                $hargaperpcsafter  = 0;
                $qtyakhirafter     = $qtyinput + $qtyakhirbfr;
                $nilaiakhirafter   = round($hargaperpcsafter * $qtyakhirafter, 2);
            } else {
                $hargaperpcsafter  = ($nilaiafter) / ($qtyafter); //$total/$bagi;
                $qtyakhirafter     = $qtyafter; //$qtyinput+$qtyakhirbfr;
                $nilaiakhirafter   = round($hargaperpcsafter * $qtyakhirafter, 2);
            }
            if ($hargaperpcsafter == 0) {
                $hargaperpcsafter = $perpcs["harga"];
            }
            if ($hargaperpcsbefore == 0) {
                $hargaperpcsafter = $perpcs["harga"];
            }
            if ($qtyakhirafter == 0) {
                $hargaperpcsafter = 0;
            }
        } elseif ($jenis == "returbeli") {
            
            $totalafter  = (floatval($nilaiakhirbfr) - floatval($total));
            $bagi        = (floatval($qtyakhirbfr) - floatval($qtyinput));
            $totalafter  = (floatval($nilaiakhirbfr) - floatval($total));
            $qtyafter    = (floatval($qtyakhirbfr) - floatval($qtyinput));

            if ($totalafter == 0) {
                $hargaperpcsafter  = 0;
                $qtyakhirafter     = 0; //$qtyakhirbfr-$qtyinput;
                $nilaiakhirafter   = 0; //$hargaperpcsafter * $qtyakhirafter;
            } else {
                if ($bagi == 0) {
                    $hargaperpcsafter  = 0;
                    $qtyakhirafter     = $bagi; //$qtyakhirbfr-$qtyinput;
                    $nilaiakhirafter   = $totalafter; // $nilaiakhirbfr - ($hargaperpcsafter * $qtyakhirafter);
                } else {
                    $hargaperpcsafter  = $totalafter / $bagi;
                    $qtyakhirafter     = $bagi; //$qtyakhirbfr-$qtyinput;
                    $nilaiakhirafter   = $hargaperpcsafter * $qtyakhirafter;
                }
            }

        } elseif ($jenis == "returjual") {
            $pembagi = $qtyakhirbfr + $qtyinput;
            if ($nilaiakhirbfr == 0.00 && $total == 0 || ($pembagi == 0)) {
                $hargaperpcsafter  = getHargaPerPcsJualKhususJual($idbarang, $iddivisi); // ($nilaiakhirbfr+$total)/($qtyakhirbfr+$qtyinput);
            } else {
                $hargaperpcsafter  = ($nilaiakhirbfr + $total) / ($qtyakhirbfr + $qtyinput);
            }
            $qtyakhirafter     = $qtyakhirbfr + $qtyinput;
            $nilaiakhirafter   = $hargaperpcsafter * $qtyakhirafter;
            if ($qtyakhirafter == 0) {
                $nilaiakhirafter = $nilaiakhirbfr + $total;
            }
        } else {
            $nilaiakhirafter = $nilaiakhir - $total;
            $qtyakhirafter   = $qtyakhirbfr - $qtyinput;
            if ($qtyakhirafter > 0) {
                $hargaperpcsafter = $nilaiakhirafter / $qtyakhirafter;
            } else {
                $hargaperpcsafter = $hargaperpcsbefore;
            }
        }

        //khusus blesscom hargaperpcs after disamakan harga
        /*
         

        */
        $harga                 = $perpcs["harga"];
        $nilaiakhirafter = $harga * $qtyakhirafter;


        $perpcs["total"]       = $total;
        $perpcs["qtyakhir"]    = $qtyakhirafter;
        $perpcs["nilaiakhir"]  = $nilaiakhirafter;
        $perpcs["hargaperpcs"] =  $perpcs["harga"];

        $CI->db->insert("hargaperpcs", $perpcs);
    }
}

function setHargaPerPcs_New($perpcs)
{
    $CI = &get_instance();

    $idbarang = $perpcs["idbarang"];
    $iddivisi = $perpcs["iddivisi"];
    $jenis    = $perpcs["jenis"];
    $tothpp   = $perpcs["tothpp"];
    unset($perpcs["tothpp"]);

    $dt = $CI->db->query("select * from hargaperpcs where idbarang='$idbarang' and iddivisi='$iddivisi' order by id desc limit 1");
    $ada = $dt->num_rows();

    if ($ada == 0) {
        $qty              = $perpcs["qty"];
        $harga            = $perpcs["harga"];
        $total            = $qty * $harga;
        $qtyakhir         = $qty;
        $nilaiakhir       = $total;
        $hargaperpcsafter = $total / $qty;

        $perpcs["total"]         = $total;
        $perpcs["qtyakhir"]      = $qtyakhir;
        $perpcs["nilaiakhir"]    = $nilaiakhir;
        $perpcs["hargaperpcs"]   = $hargaperpcsafter;
        $CI->db->insert("hargaperpcs", $perpcs);
    } else {
        $dtx               = $dt->row_array();
        $hargaperpcsbefore = $dtx["hargaperpcs"];
        $qtyakhir          = $dtx["qtyakhir"];
        $nilaiakhir        = $dtx["nilaiakhir"];

        $jenis      = $perpcs["jenis"];
        $qtyinput   = $perpcs["qty"];
        $hargainput = $perpcs["harga"];

        if ($jenis == "jual" || $jenis == "returjual") {
            $total      = $tothpp;
        } else {
            $total      = round(floatval($qtyinput) * floatval($hargainput), 2);
        }

        $nilaiakhirbfr = $dtx["nilaiakhir"];
        $qtyakhirbfr   = $dtx["qtyakhir"];
        $harga         = $perpcs["harga"];

        $data = [];

        $data["jenis"]               = $jenis;
        $data["qtyakhirbfr"]         = $qtyakhirbfr;
        $data["qtyinput"]            = $qtyinput;
        $data["nilaiakhirbfr"]       = $nilaiakhirbfr;
        $data["total"]               = $total;
        $data["perpcs_harga"]        = $perpcs["harga"]; //$perpcs_harga;
        $data["hargaperpcsbefore"]   = $hargaperpcsbefore;
        $data["idbarang"]            = $idbarang;
        $data["iddivisi"]            = $iddivisi;

        $hasil            = getHargaPerPCS($data);

        $total            = $hasil["total"];
        $qtyakhirafter    = $hasil["qtyakhirafter"];
        $nilaiakhirafter  = $hasil["nilaiakhirafter"];
        $hargaperpcsafter = $hasil["hargaperpcsafter"];

        $perpcs["total"]       = $total;
        $perpcs["qtyakhir"]    = $qtyakhirafter;
        $perpcs["nilaiakhir"]  = $nilaiakhirafter;
        $perpcs["hargaperpcs"] = $hargaperpcsafter;

        $CI->db->insert("hargaperpcs", $perpcs);
    }
}


function getHargaPerPcsJual($idbarang, $iddivisi)
{
    //function ini hanya untuk penjualan saja 
    $CI = &get_instance();
    $dt = $CI->db->query("select hargaperpcs,nilaiakhir from hargaperpcs where idbarang='$idbarang' and iddivisi='$iddivisi'
                                order by id desc limit 1")->row_array();

    return $dt["hargaperpcs"];
}

function getHargaPerPcsJualKhususJual($idbarang, $iddivisi)
{
    //function ini hanya untuk penjualan saja 
    $CI = &get_instance();
    $dt = $CI->db->query("select hargaperpcs,nilaiakhir from hargaperpcs where idbarang='$idbarang' and iddivisi='$iddivisi'
                           and nilaiakhir > 0
                           order by id desc limit 1")->row_array();

    return $dt["hargaperpcs"];
}

function getNilaikAkhirStok($idbarang, $iddivisi)
{
    //function ini hanya untuk penjualan saja 
    $CI = &get_instance();
    $dt = $CI->db->query("select nilaiakhir from hargaperpcs where idbarang='$idbarang' and iddivisi='$iddivisi'
                           order by id desc limit 1")->row_array();
    // echo "nilaiakhir ".$dt["nilaiakhir"]."<br>";
    return $dt["nilaiakhir"];
}

function getNilaiTotalPCS($idbarang, $iddivisi)
{
    //function ini hanya untuk penjualan saja 
    $CI = &get_instance();
    $dt = $CI->db->query("select total from hargaperpcs where idbarang='$idbarang' and iddivisi='$iddivisi'
                           order by id desc limit 1")->row_array();

    return $dt["total"];
}
// function getHargaPerPcs($idbarang,$bulan,$tahun){
//     $CI = & get_instance();
//     $dt = $CI->db->query("select hargaperpcs from stok_bulanan where idbarang='$idbarang' and bulan='$bulan' and tahun='$tahun'");
//     if($dt->num_rows()==0){
//         $hargaperpcs = "blmada";
//     }else{
//         $dx = $dt->row_array();
//         $hargaperpcs = $dx["hargaperpcs"];
//     }
//     return $hargaperpcs;
// }
function goKondisi($data)
{
    //'order','retur','stokopname','terima','beli','jual'
    $jenis = $data["jenis"];
    if ($jenis == "order") {
        $hasil = ["buktiorder" => $data["buktiorder"]];
    } elseif ($jenis == "terima") {
        $hasil = ["buktiterima" => $data["buktiterima"], "buktiorder" => $data["buktiorder"]];
    } elseif ($jenis == "beli") {
        $hasil = ["buktibeli" => $data["buktibeli"]];
    } elseif ($jenis == "jual") {
        $hasil = ["buktijual" => $data["buktijual"]];
    } elseif ($jenis == "returbeli") {
        $hasil = ["buktireturbeli" => $data["buktireturbeli"]];
    } elseif ($jenis == "returjual") {
        $hasil = ["buktireturjual" => $data["buktireturjual"]];
    } elseif ($jenis == "stokopname") {
        $hasil = ["buktiopname" => $data["buktiopname"]];
    }

    return $hasil;
}
function outputCSV($data)
{
    $outputBuffer = fopen("php://output", 'w');
    foreach ($data as $line) {
        //kodestore,suplier,nobukti,tanggal,partno,qty,hargasatuan,total

        $i = 0;
        foreach ($line as &$column) {
            $i++;
            if ($i == 1 || $i == 2 || $i == 3 || $i == 4 || $i == 5) {
                $column = '"' . $column . '"';
            } else {
                $column = $column;
            }
        }
        // print_r($line);
        // unset($column);
        fputcsv($outputBuffer, $line, ',', ' ');
        /*
        $dx = [
                  EscapeForCSV($v["kodestore"]),
                  EscapeForCSV($v["suplier"]),
                  EscapeForCSV($v["nobukti"]),
                  EscapeForCSV($v["tanggal"]),
                  EscapeForCSV($v["partno"]),
                  $v["qty"],
                  $v["hargasatuan"],
                  $v["total"],
                ];*/
        //          print_r($dx);
        // fwrite($outputBuffer, implode(',', $dx) . PHP_EOL);        
        //  fputcsv($outputBuffer, $dx,",","\"","'");
    }
    fclose($outputBuffer);
}

function push(&$data, $item)
{
}

function EscapeForCSV($value)
{
    // return '"' . str_replace('"', '"', $value) . '"';
    //return '"' .  $value . '"';
    $quote = chr(34);
    $quote . addslashes(strval($value)) . $quote;
    return $quote;
}

function cvcsv($val, $jenis)
{
    if ($jenis == "string") {
        //    $newval = str_replace("\"","\'",$val);
        $new = '"' . $val . '"'; // "'$val'";
    } else {
        $new = $val;
    }
    //  echo $new;
    return $new;
}

function fputcsv2($fh, array $fields, $delimiter = ',', $enclosure = '"', $mysql_null = false)
{
    $delimiter_esc = preg_quote($delimiter, '/');
    $enclosure_esc = preg_quote($enclosure, '/');

    $output = array();
    foreach ($fields as $field) {
        if ($field === null && $mysql_null) {
            $output[] = 'NULL';
            continue;
        }

        $output[] = preg_match("/(?:${delimiter_esc}|${enclosure_esc}|\s)/", $field) ? ($enclosure . str_replace($enclosure, $enclosure . $enclosure, $field) . $enclosure
        ) : $field;
    }

    fwrite($fh, join($delimiter, $output) . "\n");
}


function getHargaBeli($idbarang)
{
    $CI = &get_instance();
    $query = "select a.id,ifnull(e.harga,0) as harga,concat(a.kode,' # ',a.nama) as namabarang
            from m_barang a 
            left join 
            ( select a.*,concat(b.kode,' - ',b.nama) as namanya from
            hargabelibarang a
            left join m_suplier b on a.idsuplier=b.id
            where a.ypakai='Y'
            ) e on e.idbarang=a.id
            where a.isdeleted=0 and a.id='$idbarang'";

    $x = $CI->db->query($query)->row_array();
    return $x;
}
function getLastVersion()
{
    $CI = &get_instance();
    $d = $CI->db->query("select max(id) as version from versionapp")->row_array();
    return $d["version"];
}
function cekInputType($type)
{
    $CI = &get_instance();
    $dt = $CI->db->query("select * from m_typebarang where type=\"$type\"  ");
    $ada = $dt->num_rows();
    if ($ada == 0) {
        return "";
    } else {
        $ix = $dt->row_array();
        return $ix["id"];
    }
}

function cekInputMerk($merk)
{
    $CI = &get_instance();
    $dt = $CI->db->query("select * from m_merkbarang where merk=\"$merk\"  ");
    $ada = $dt->num_rows();
    if ($ada == 0) {
        return "";
    } else {
        $ix = $dt->row_array();
        return $ix["id"];
    }
}

function cekInputSatuan($satuan)
{
    $CI = &get_instance();
    $dt = $CI->db->query("select * from m_satuanbarang where satuan=\"$satuan\"  ");
    $ada = $dt->num_rows();
    if ($ada == 0) {
        return "";
    } else {
        $ix = $dt->row_array();
        return $ix["id"];
    }
}

function cekInputKategori($kategori)
{
    $CI = &get_instance();
    $dt = $CI->db->query("select * from m_kategoribarang where kategori=\"$kategori\"  ");
    $ada = $dt->num_rows();
    if ($ada == 0) {
        return "";
    } else {
        $ix = $dt->row_array();
        return $ix["id"];
    }
}

function inputType($type)
{
    $CI = &get_instance();
    $check = $CI->db->query("select * from m_typebarang where type=\"$type\" and isdeleted=0")->num_rows();
    if ($check == 0) {
        $k = $CI->db->query("select ifnull(max(num),0)+1 as maxnum from m_typebarang where isdeleted=0")->row_array();
        $new["num"] = $k["maxnum"];
        $new["kode"] = $type;
        $new["type"] = $type;

        $new["useri"] = $CI->session->userdata("username");
        $new["created"] = date("Y-m-d H:i:s");
        $new["ytupload"] = "Y";
        $new["isdeleted"] = 0;
        if ($type != "") {
            $CI->db->set('id', 'UUID()', false);
            $CI->db->insert("m_typebarang", $new);
        }
    }
}

function inputMerk($merk)
{
    $CI = &get_instance();
    $check = $CI->db->query("select * from m_merkbarang where merk=\"$merk\" and isdeleted=0")->num_rows();
    if ($check == 0) {
        $k = $CI->db->query("select ifnull(max(num),0)+1 as maxnum from m_merkbarang where isdeleted=0")->row_array();
        $new["num"] = $k["maxnum"];
        $new["kode"] = $merk;
        $new["merk"] = $merk;

        $new["useri"] = $CI->session->userdata("username");
        $new["created"] = date("Y-m-d H:i:s");
        $new["ytupload"] = "Y";
        $new["isdeleted"] = 0;

        if ($merk != "") {
            $CI->db->set('id', 'UUID()', false);
            $CI->db->insert("m_merkbarang", $new);
        }
    }
}

function inputSatuan($satuan)
{
    $CI = &get_instance();
    $check = $CI->db->query("select * from m_satuanbarang where satuan=\"$satuan\" and isdeleted=0")->num_rows();
    if ($check == 0) {
        $k = $CI->db->query("select ifnull(max(num),0)+1 as maxnum from m_satuanbarang where isdeleted=0")->row_array();
        $new["num"] = $k["maxnum"];
        $new["kode"] = $satuan;
        $new["satuan"] = $satuan;

        $new["useri"] = $CI->session->userdata("username");
        $new["created"] = date("Y-m-d H:i:s");
        $new["ytupload"] = "Y";
        $new["isdeleted"] = 0;

        if ($satuan != "") {
            $CI->db->set('id', 'UUID()', false);
            $CI->db->insert("m_satuanbarang", $new);
        }
    }
}

function inputKategori($kategori)
{
    $CI = &get_instance();
    $check = $CI->db->query("select * from m_kategoribarang where kategori=\"$kategori\" and isdeleted=0")->num_rows();
    if ($check == 0) {
        $k = $CI->db->query("select ifnull(max(num),0)+1 as maxnum from m_kategoribarang where isdeleted=0")->row_array();
        $new["num"] = $k["maxnum"];
        $new["kode"] = $kategori;
        $new["kategori"] = $kategori;

        $new["useri"] = $CI->session->userdata("username");
        $new["created"] = date("Y-m-d H:i:s");
        $new["ytupload"] = "Y";
        $new["isdeleted"] = 0;

        if ($kategori != "") {
            $CI->db->set('id', 'UUID()', false);
            $CI->db->insert("m_kategoribarang", $new);
        }
    }
}
function iedetailbiasa($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    $show  .= "<input type='hidden' id='status' name='status' value='O'>";
    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");

    $show   .= tabelbiasa($tampilkolom, $idtabel); //($tampilkolom,$idtabel,$arrtotal);

    $show  .= "</div>";
    $show  .= form_close();
    return $show;
}
function iedetailbarangjasa($master, $items, $kolom, $maxbaris, $temp_id, $opsitabel)
{
    $act          = $master['act'];
    $judul        = ($act == "add") ? "Tambah " . $master['detail_judul'] : "Edit " . $master['detail_judul'];
    $id_form      = $master['form_detail'];
    $id_name      = $master['id_name'];
    $id_item      = $master['id_item'];
    $jenisitem        = $master['jenisitem'];
    $detail_tabel = $master['tabeldet'];
    $btnSubmit    = $master['btnsubmit_detail'];
    $idparent     = (isset($master["idparent"])) ? $master["idparent"] : "";
    $tabelsimpan  = (isset($master["tabelsimpan"])) ? $master["tabelsimpan"] : "";

    $HeaderTemplate  = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr            = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open       = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $divrow = "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    $divrow .= "<input type='hidden' id='idparent' name='idparent' value='$idparent'>";
    $divrow .= "<input type='hidden' id='tabelsimpan' name='tabelsimpan' value='$tabelsimpan'>";
    $divrow .= "<input type='hidden' id='jenisitem' name='jenisitem' value='$jenisitem'>";
    $divrow .= "<input type='hidden' id='bedabarcode' name='bedabarcode' value='ya'>";

    $ContentTemplate2 = ContentMaster($items, $act, $detail_tabel, $id_item, $kolom, $maxbaris, 100);

    $form_close      = form_close();
    $ContentTemplate3 = "
  
    <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
    <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md closeit' data-dismiss='modal' id='batal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>  
  </fieldset>
  $form_close
  </div>
  </div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $divrow . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}

function iedetailpenjualan($master, $items, $kolom, $maxbaris, $temp_id, $opsitabel)
{
    $act          = $master['act'];
    $judul        = ($act == "add") ? "Tambah " . $master['detail_judul'] : "Edit " . $master['detail_judul'];
    $id_form      = $master['form_detail'];
    $id_name      = $master['id_name'];
    $id_item      = $master['id_item'];
    $jenisitem    = $master['jenisitem'];
    $detail_tabel = $master['tabeldet'];
    $btnSubmit    = $master['btnsubmit_detail'];
    $idparent     = (isset($master["idparent"])) ? $master["idparent"] : "";
    $tabelsimpan  = (isset($master["tabelsimpan"])) ? $master["tabelsimpan"] : "";

    $HeaderTemplate  = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr            = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open       = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $divrow = "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    $divrow .= "<input type='hidden' id='idparent' name='idparent' value='$idparent'>";
    $divrow .= "<input type='hidden' id='tabelsimpan' name='tabelsimpan' value='$tabelsimpan'>";
    $divrow .= "<input type='hidden' id='jenisitem' name='jenisitem' value='$jenisitem'>";
    $divrow .= "<input type='hidden' id='bedabarcode' name='bedabarcode' value='ya'>";

    $ContentTemplate2 = ContentMaster($items, $act, $detail_tabel, $id_item, $kolom, $maxbaris, 100);

    $form_close      = form_close();
    $ContentTemplate3 = "
  
    <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
    <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md closeit' data-dismiss='modal' id='batal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>  
  </fieldset>
  $form_close
  </div>
  </div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $divrow . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}

function iedetailbudgeting($master, $items, $kolom, $maxbaris, $temp_id, $posbeban, $opsitabel)
{
    $act          = $master['act'];
    $CI = &get_instance();
    $cekk = $CI->db->query("select kepanjangan as subjudul from budget_dasar where id=$posbeban")->row_array();
    $subjudul = $cekk["subjudul"];
    $judul        = ($act == "add") ? "Tambah " . $master['detail_judul'] : "Edit " . $master['detail_judul'];
    $judul   .= " " . $subjudul;
    $id_form      = $master['form_detail'];
    $id_name      = $master['id_name'];
    $id_item      = $master['id_item'];
    $detail_tabel = $master['tabeldet'];
    $btnSubmit    = $master['btnsubmit_detail'];

    $HeaderTemplate  = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr            = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open       = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $divrow = "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    $divrow2 = "<input type='hidden' id='posbeban' name='posbeban' value='$posbeban'>";
    $ContentTemplate2 = ContentMaster($items, $act, $detail_tabel, $id_item, $kolom, $maxbaris, 100);

    $form_close      = form_close();
    $ContentTemplate3 = "
  
    <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
    <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md closeit' data-dismiss='modal' id='batal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>  
  </fieldset>
  $form_close
  </div>
  </div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $divrow . $divrow2 . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}

// function iedetail($master, $items, $kolom, $maxbaris, $temp_id, $opsitabel)
// {
//     $act          = $master['act'];
//     $judul        = ($act == "add") ? "Tambah " . $master['detail_judul'] : "Edit " . $master['detail_judul'];
//     $id_form      = $master['form_detail'];
//     $id_name      = $master['id_name'];
//     $id_item      = $master['id_item'];
//     $detail_tabel = $master['tabeldet'];
//     $btnSubmit    = $master['btnsubmit_detail'];
//     $idparent     = (isset($master["idparent"])) ? $master["idparent"] : "";
//     $tabelsimpan  = (isset($master["tabelsimpan"])) ? $master["tabelsimpan"] : "";

//     $HeaderTemplate  = HeaderTemplate($judul, PANEL_COLORTHEME);
//     $attr            = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
//     $form_open       = form_open('', $attr);

//     $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
//     $divrow = "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
//     $divrow .= "<input type='hidden' id='idparent' name='idparent' value='$idparent'>";
//     $divrow .= "<input type='hidden' id='tabelsimpan' name='tabelsimpan' value='$tabelsimpan'>";
//     $divrow .= "<input type='hidden' id='bedabarcode' name='bedabarcode' value='$tabelsimpan'>";

//     $ContentTemplate2 = ContentMaster($items, $act, $detail_tabel, $id_item, $kolom, $maxbaris, 100);

//     $form_close      = form_close();
//     $ContentTemplate3 = "
  
//     <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
//     <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md closeit' data-dismiss='modal' id='batal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>  
//   </fieldset>
//   $form_close
//   </div>
//   </div>";

//     $alldata = $HeaderTemplate . $ContentTemplate1 . $divrow . $ContentTemplate2 . $ContentTemplate3;

//     return $alldata;
// }
function iedetail($master, $items, $kolom, $maxbaris, $temp_id, $opsitabel)
{
    $act          = $master['act'];
    $judul        = ($act == "add") ? "Tambah " . $master['detail_judul'] : "Edit " . $master['detail_judul'];
    $id_form      = $master['form_detail'];
    $id_name      = $master['id_name'];
    $id_item      = $master['id_item'];
    $detail_tabel = $master['tabeldet'];
    $jenis = (isset($master['jenis'])) ? $master['jenis'] : "";
    $btnSubmit    = $master['btnsubmit_detail'];
    $idparent     = (isset($master["idparent"])) ? $master["idparent"] : "";
    $tabelsimpan  = (isset($master["tabelsimpan"])) ? $master["tabelsimpan"] : "";

    $HeaderTemplate  = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr            = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open       = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $divrow = "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    $divrow .= "<input type='hidden' id='idparent' name='idparent' value='$idparent'>";
    $divrow .= "<input type='hidden' id='tabelsimpan' name='tabelsimpan' value='$tabelsimpan'>";
    $divrow .= "<input type='hidden' id='bedabarcode' name='bedabarcode' value='$tabelsimpan'>";
    $divrow .= "<input type='hidden' id='jenis' name='jenis' value='$jenis'>";

    $ContentTemplate2 = ContentMaster($items, $act, $detail_tabel, $id_item, $kolom, $maxbaris, 100);

    $form_close      = form_close();
    $ContentTemplate3 = "
  
    <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
    <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md closeit' data-dismiss='modal' id='batal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>  
  </fieldset>
  $form_close
  </div>
  </div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $divrow . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}



function ierealisasi($master, $items, $kolom, $maxbaris, $idpaket, $opsitabel)
{
    $act          = $master['act'];
    $CI = &get_instance();
    $n = $CI->db->query("select nama from t_inputbelanjadet where id='$idpaket'")->row_array();
    $namapaket = $n["nama"];
    $judul        = ($act == "add") ? "Tambah " : "Edit ";
    $judul  .= " Paket $namapaket";
    $id_form      = "saverealisasi"; //$master['form_detail'];
    $id_name      = $master['id_name'];
    $id_item      = $master['id_item'];
    $detail_tabel = $master['tabel'];
    $btnSubmit    = $master['btnsubmit_detail'];
    $idparent     = (isset($master["idparent"])) ? $master["idparent"] : "";
    $tabelsimpan  = (isset($master["tabelsimpan"])) ? $master["tabelsimpan"] : "";

    $HeaderTemplate  = HeaderTemplate($judul, "success");
    $attr            = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open       = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $divrow = "<input type='hidden' id='idpaket' name='idpaket' value='$idpaket'>";
    $divrow .= "<input type='hidden' id='idparent' name='idparent' value='$idparent'>";
    $divrow .= "<input type='hidden' id='tabelsimpan' name='tabelsimpan' value='$tabelsimpan'>";
    $divrow .= "<input type='hidden' id='bedabarcode' name='bedabarcode' value='$tabelsimpan'>";

    $ContentTemplate2 = ContentMaster($items, $act, $detail_tabel, $id_item, $kolom, $maxbaris, 100);

    $form_close      = form_close();
    $ContentTemplate3 = "
  
    <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
    <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md closeit' data-dismiss='modal' id='batal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>  
  </fieldset>
  $form_close
  </div>
  </div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $divrow . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}

function iedetailformrow($master, $items, $kolom, $maxbaris, $temp_id, $opsitabel)
{
    $act          = $master['act'];

    $judul        = ($act == "add") ? "Tambah " . $master['detail_judul'] : "Edit " . $master['detail_judul'];
    $id_form      = $master['form_detail'];
    $id_name      = $master['id_name'];
    $id_item      = $master['id_item'];

    $btnSubmit    = $master['btnsubmit_detail'];
    $idparent     = (isset($master["idparent"])) ? $master["idparent"] : "";
    $tabelsimpan  = (isset($master["tabelsimpan"])) ? $master["tabelsimpan"] : "";

    $detail_tabel = $master['tabeldet'];

    $sub  = (isset($master["sub"])) ? $master["sub"] : "";

    $HeaderTemplate  = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr            = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open       = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $divrow = "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    $divrow .= "<input type='hidden' id='idparent' name='idparent' value='$idparent'>";
    $divrow .= "<input type='hidden' id='tabelsimpan' name='tabelsimpan' value='$tabelsimpan'>";
    $divrow .= "<input type='hidden' id='sub' name='sub' value='$sub'>";

    $ContentTemplate2 = ContentMaster($items, $act, $detail_tabel, $id_item, $kolom, $maxbaris, 100);

    $form_close      = form_close();
    $ContentTemplate3 = "
      
        <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
        <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md closeit' data-dismiss='modal' id='batal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>  
      </fieldset>
      $form_close
      </div>
      </div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $divrow . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}

function iedetailform($master, $items, $kolom, $maxbaris, $temp_id, $opsitabel, $id_form)
{
    $act          = $master['act'];

    $judul        = ($act == "add") ? "Tambah " . $master['detail_judul'] : "Edit " . $master['detail_judul'];
    // $id_form      = "iedetailform";
    $id_name      = $master['id_name'];
    $id_item      = $master['id_item'];

    $btnSubmit    = $master['btnsubmit_detail'];;
    $tabelsimpan  = (isset($master["tabelsimpan"])) ? $master["tabelsimpan"] : "";

    $detail_tabel = $master['tabeldet'];

    $sub  = (isset($master["sub"])) ? $master["sub"] : "";

    $HeaderTemplate  = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr            = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open       = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $divrow = "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    if ($act == "add") {
        $idparent     = $master["idparent"];
        $divrow .= "<input type='hidden' id='idparent' name='idparent' value='$idparent'>";
    }

    $divrow .= "<input type='hidden' id='tabelsimpan' name='tabelsimpan' value='$tabelsimpan'>";
    $divrow .= "<input type='hidden' id='sub' name='sub' value='$sub'>";

    $ContentTemplate2 = ContentMaster($items, $act, $detail_tabel, $id_item, $kolom, $maxbaris, 100);

    $form_close      = form_close();
    $ContentTemplate3 = "
      
        <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
        <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md closeit' data-dismiss='modal' id='batal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>  
      </fieldset>
      $form_close
      </div>
      </div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $divrow . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}

function iedetailSub($master, $items, $kolom, $maxbaris, $temp_id, $opsitabel, $id_form)
{
    $act          = $master['act'];

    $judul        = ($act == "add") ? "Tambah " . $master['detail_judul'] : "Edit " . $master['detail_judul'];
    // $id_form      = "iedetailform";
    $id_name      = $master['id_name'];
    $id_item      = $master['id_item'];

    $btnSubmit    = $master['btnsubmit_detail'];;
    $tabelsimpan  = (isset($master["tabelsimpan"])) ? $master["tabelsimpan"] : "";

    $detail_tabel = $master['tabeldet'];

    $sub  = (isset($master["sub"])) ? $master["sub"] : "";

    $HeaderTemplate  = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr            = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open       = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $divrow = "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    if ($act == "add") {
        $idparent     = $master["idparent"];
        $divrow .= "<input type='hidden' id='idparent' name='idparent' value='$idparent'>";
    }

    $divrow .= "<input type='hidden' id='tabelsimpan' name='tabelsimpan' value='$tabelsimpan'>";
    $divrow .= "<input type='hidden' id='sub' name='sub' value='$sub'>";

    $ContentTemplate2 = ContentMaster($items, $act, $detail_tabel, $id_item, $kolom, $maxbaris, 100);

    $form_close      = form_close();
    $ContentTemplate3 = "
      
        <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
        <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md closeit' data-dismiss='modal' id='batal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>  
      </fieldset>
      $form_close
      </div>
      </div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $divrow . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}


function iemasterdetailInfo($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";



    //  $show  .= "<label style='display:none' id='totalX' name='totalX' >$total</label>";
    /* $show  .= "<input type='text' id='pajak' name='pajak' value='$pajak'>";
    */

    //isi master
    $show  .= ContentMasterInfo($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");



    //isi tabel
    // $show  .= tabeldetail($tampilkolom,$idtabel,$idtotal,$idpajak,$idgrandtotal);

    $arrtotal = [];

    if ($tabelinfo == "pluspajak") {
        $d = $CI->db->query("select ifnull(total,0) as total, ifnull(pajak,0) as pjk, ifnull(grandtotal,0) as gt from $tabelmaster where temp_id=$temp_id");
        $ada = $d->num_rows();
        $dx = $d->row_array();
        if ($ada == 0) {
            $total = 0;
            $pajak = 0;
            $grandtotal = 0;
        } else {
            $total = $dx["total"];
            $pajak = $dx["pjk"];
            $grandtotal = $dx["gt"];
        }
        $arrtotal["total"]      = convMoney($total);
        $arrtotal["pajak"]      = convMoney($pajak);
        $arrtotal["grandtotal"] = convMoney($grandtotal);
        $show   .= tabeldetailpajak($tampilkolom, $idtabel, $arrtotal);
    } else {
        $show   .= tabeldetail2($tampilkolom, $idtabel, $arrtotal);
    }



    $show  .= "</div>";
    $show  .= form_close();




    return $show;
}
function iemasterdetail($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";



    //  $show  .= "<label style='display:none' id='totalX' name='totalX' >$total</label>";
    /* $show  .= "<input type='text' id='pajak' name='pajak' value='$pajak'>";
    */

    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");



    //isi tabel
    // $show  .= tabeldetail($tampilkolom,$idtabel,$idtotal,$idpajak,$idgrandtotal);

    $arrtotal = [];

    if ($tabelinfo == "pluspajak") {
        $d = $CI->db->query("select ifnull(total,0) as total, ifnull(pajak,0) as pjk, ifnull(grandtotal,0) as gt from $tabelmaster where temp_id=$temp_id");
        $ada = $d->num_rows();
        $dx = $d->row_array();
        if ($ada == 0) {
            $total = 0;
            $pajak = 0;
            $grandtotal = 0;
        } else {
            $total = $dx["total"];
            $pajak = $dx["pjk"];
            $grandtotal = $dx["gt"];
        }
        $arrtotal["total"]      = convMoney($total);
        $arrtotal["pajak"]      = convMoney($pajak);
        $arrtotal["grandtotal"] = convMoney($grandtotal);
        $show   .= tabeldetailpajak($tampilkolom, $idtabel, $arrtotal);
    } else {
        $show   .= tabeldetail2($tampilkolom, $idtabel, $arrtotal);
    }



    $show  .= "</div>";
    $show  .= form_close();




    return $show;
}
function iepaket($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    $show  .= "<input type='hidden' id='status' name='status' value='O'>";



    //  $show  .= "<label style='display:none' id='totalX' name='totalX' >$total</label>";
    /* $show  .= "<input type='text' id='pajak' name='pajak' value='$pajak'>";
    */

    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");



    //isi tabel
    // $show  .= tabeldetail($tampilkolom,$idtabel,$idtotal,$idpajak,$idgrandtotal);

    $arrtotal = [];
    $d = $CI->db->query("select ifnull(total,0) as total from $tabelmaster where temp_id=$temp_id");
    $ada = $d->num_rows();
    $dx = $d->row_array();
    if ($ada == 0) {
        $total = 0;
    } else {
        $total = $dx["total"];
    }
    $arrtotal["total"]      = convMoney($total);
    $show   .= tabeldetail2($tampilkolom, $idtabel, $arrtotal);

    $show  .= "</div>";
    $show  .= form_close();




    return $show;
}

function iesinglepage($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];

    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");


    $ada = $cek->row_array();
    // echo "ini ada $ada";


    $id_item = isset($ada["id"]) ? $ada["id"] : "";

    $menuwebsite = $master["menuwebsite"];

    if ($action == "add") {
        $fixjudul = "Tambah " . $menuwebsite;
    } else {
        $fixjudul = "Edit " . $menuwebsite;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    $show  .= "<input type='hidden' id='status' name='status' value='O'>";


    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");
    $show .=
        "<div class='btn-group pull-right'>
        <button    type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'><i class='fa fa-save'></i> Save</button>
    </div>";

    $show  .= "</div>";
    $show  .= form_close();




    return $show;
}

function ielistpage($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $temp_idmaster = $master["temp_idmaster"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 
    // echo $CI->db->last_query();

    $ada = $cek->num_rows();
    // echo "ini ada $ada";
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }

    $pagi = $CI->db->query("select menuwebsite from menuwebsite where temp_id=$temp_id and isdeleted=0")->row_array();
    $menuwebsite = $pagi["menuwebsite"];

    if ($action == "add") {
        $fixjudul = "Tambah " . $menuwebsite;
    } else {
        $fixjudul = "Edit " . $menuwebsite;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding:20px;margin:20px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    $show  .= "<input type='hidden' id='temp_idmaster' name='temp_idmaster' value='$temp_idmaster'>";
    $show  .= "<input type='hidden' id='status' name='status' value='O'>";


    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");
    $show .=
        "<div class='btn-group pull-right'>
        <button    type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'><i class='fa fa-save'></i> Save</button>
    </div>";

    $show  .= "</div>";
    $show  .= form_close();




    return $show;
}

function iepengumuman($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 
    // echo $CI->db->last_query();

    $ada = $cek->num_rows();
    // echo "ini ada $ada";
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }


    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding:20px;margin:20px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    $show  .= "<input type='hidden' id='status' name='status' value='O'>";


    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");
    $show .=
        "<div class='btn-group pull-right'>
        <button    type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'><i class='fa fa-save'></i> Save</button>
    </div>";

    $show  .= "</div>";
    $show  .= form_close();




    return $show;
}
function ierequest($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    $show  .= "<input type='hidden' id='status' name='status' value='O'>";



    //  $show  .= "<label style='display:none' id='totalX' name='totalX' >$total</label>";
    /* $show  .= "<input type='text' id='pajak' name='pajak' value='$pajak'>";
    */

    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");



    //isi tabel
    // $show  .= tabeldetail($tampilkolom,$idtabel,$idtotal,$idpajak,$idgrandtotal);

    $arrtotal = [];
    $show   .= tabelbiasa($tampilkolom, $idtabel, $arrtotal);

    $show  .= "</div>";
    $show  .= form_close();




    return $show;
}

function iekegiatan($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    // $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    $show  .= "<input type='hidden' id='status' name='status' value='O'>";



    //   //  $show  .= "<label style='display:none' id='totalX' name='totalX' >$total</label>";
    //    /* $show  .= "<input type='text' id='pajak' name='pajak' value='$pajak'>";
    //     */

    //     //isi master
    //     $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");



    //     //isi tabel
    //    // $show  .= tabeldetail($tampilkolom,$idtabel,$idtotal,$idpajak,$idgrandtotal);

    //     $arrtotal = [];
    $show   .= "<div class='table-responsive'>";
    $show   .= tabelbiasa($tampilkolom, $idtabel);
    $show   .= "</div>";


    $show  .= "</div>";
    // $show  .= form_close();




    return $show;
}
function iebelanja($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";



    //  $show  .= "<label style='display:none' id='totalX' name='totalX' >$total</label>";
    /* $show  .= "<input type='text' id='pajak' name='pajak' value='$pajak'>";
    */

    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");



    //isi tabel
    // $show  .= tabeldetail($tampilkolom,$idtabel,$idtotal,$idpajak,$idgrandtotal);

    $arrtotal = [];
    $d = $CI->db->query("select 
                         ifnull(total,0) as total

                         from $tabelmaster where temp_id=$temp_id");
    $ada = $d->num_rows();
    $dx = $d->row_array();
    if ($ada == 0) {
        $total = 0;
    } else {
        $total = $dx["total"];
    }
    $arrtotal["total"]      = convMoneyCustom($total, 0);



    $show   .= tabeldetail2($tampilkolom, $idtabel, $arrtotal);



    $show  .= "</div>";
    $show  .= form_close();




    return $show;
}
function iemasterdetailpembelian($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");
    $arrtotal = [];

    if ($tabelinfo == "pluspajak") {
        $d = $CI->db->query("select 
                         ifnull(total,0) as total, 
                         ifnull(pajak,0) as pjk, 
                         ifnull(grandtotal,0) as gt,
                         ifnull(potonganpembelian,0) as potonganpembelian,
                         ifnull(grandakhir,0) as grandakhir

                         from $tabelmaster where temp_id=$temp_id");
        $ada = $d->num_rows();
        $dx = $d->row_array();
        if ($ada == 0) {
            $total = 0;
            $pajak = 0;
            $grandtotal = 0;
            $potonganpembelian = 0;
            $grandakhir = 0;
        } else {
            $total = $dx["total"];
            $pajak = $dx["pjk"];
            $grandtotal = $dx["gt"];
            $potonganpembelian = $dx["potonganpembelian"];
            $grandakhir = $dx["grandakhir"];
        }
        $arrtotal["total"]      = convMoneyCustom($total, 0);
        $arrtotal["pajak"]      = convMoneyCustom($pajak, 0);
        $arrtotal["grandtotal"] = convMoneyCustom($grandtotal, 0);
        $arrtotal["potonganpembelian"] = convMoneyCustom($potonganpembelian, 0);
        $arrtotal["grandakhir"] = convMoneyCustom($grandakhir, 0);
        $show   .= tabeldetailpajakpembelian($tampilkolom, $idtabel, $arrtotal);
    } else {
        $show   .= tabeldetail2($tampilkolom, $idtabel, $arrtotal);
    }
    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}

function iemasterdetailInputHarga($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    // $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    // $divisi = $c["name"];


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");
    $show   .= tabeldetailInputHarga($tampilkolom, $idtabel);
    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}

function iemasterdetailpenjualanproduk($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    // $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    // 


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");
    $arrtotal = [];

    if ($tabelinfo == "pluspajak") {
        $d = $CI->db->query("select 
                         ifnull(total,0) as total, 
                         ifnull(pajak,0) as pjk, 
                         ifnull(grandtotal,0) as gt,
                         ifnull(grandakhir,0) as grandakhir

                         from $tabelmaster where temp_id=$temp_id");
        $ada = $d->num_rows();
        $dx = $d->row_array();
        if ($ada == 0) {
            $total = 0;
            $pajak = 0;
            $grandtotal = 0;
            $potonganpembelian = 0;
            $grandakhir = 0;
        } else {
            $total = $dx["total"];
            $pajak = $dx["pjk"];
            $grandtotal = $dx["gt"];
            $potonganpembelian = 0;
            $grandakhir = $dx["grandakhir"];
        }
        $arrtotal["total"]      = convMoneyCustom($total, 0);
        $arrtotal["pajak"]      = convMoneyCustom($pajak, 0);
        $arrtotal["grandtotal"] = convMoneyCustom($grandtotal, 0);
        $arrtotal["potonganpembelian"] = convMoneyCustom($potonganpembelian, 0);
        $arrtotal["grandakhir"] = convMoneyCustom($grandakhir, 0);
        $show   .= tabeldetailpenjualanproduk($tampilkolom, $idtabel, $arrtotal);
    } else {
        $show   .= tabeldetail2($tampilkolom, $idtabel, $arrtotal);
    }
    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}

function iechecklist($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    // $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    // 


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    $show  .= "<input type='hidden' id='action' name='action' value='$action'>";
    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");
    $arrtotal = [];

    $yAdd   = "Y";
    $yEdit   = $master["yEdit"];
    $yDelete   = $master["yDelete"];
    $yPrint   = $master["yPrint"];
    $status = $master["status"];
    $statusadddetail = $master["statusadddetail"];

    $addDis = ($yAdd == "Y" && $status == "O") ? "" : "disabled";
    $addDetDis = ($yAdd == "Y" && $statusadddetail == "Y") ? "" : "disabled";
    $editDis = ($yEdit == "Y" && $status == "O") ? "" : "disabled";
    $deleteDis = ($yDelete == "Y" && $status == "O") ? "" : "disabled";
    $printDis = $yPrint == "Y" ? "" : "disabled";


    $show .=
        "<div class='btn-group'>
                <button $addDis type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'><i class='fa fa-save'></i> Save</button>
                <button $addDetDis type='submit' id='posting' data-xray='posting' class='btn btn-danger btn-md'><i class='fa fa-save'></i> Post</button>
            </div>";

    $show .= "
            <div class='row' style='margin-top:20px'>
              <div class='col-md-12' >
                <div class='table-responsive'>
               
    
            <table  class='table table-bordered'>";
    $show .= " 
              <tbody>";

    //per baris
    $show .= "
             <tr>
               <td><b>Product</b></td>
               ";
    $products = $CI->db->query("select * from m_barang where isdeleted=0 ")->result_array();
    foreach ($products as $p) {
        $id = $p["id"];
        $name = $p["nama"];
        $yt = cekDistribusi($temp_id, "yt_product", $id);
        $show .= checkitbox($name, "product_" . $id, $yt, "sub", "30");
    }
    $show  .= "</tr>";

    //end baris

    //per baris
    $show .= "
             <tr>
               <td><b>Competitor 1</b></td>
               ";
    $products = $CI->db->query("select * from m_barang where isdeleted=0 ")->result_array();
    foreach ($products as $p) {
        $id = $p["id"];
        $name = $p["competitor1"];
        $yt = cekDistribusi($temp_id, "yt_competitor1", $id);
        $show .= checkitbox($name, "competitor1_" . $id, $yt, "sub", "30");
    }
    $show  .= "</tr>";

    //end baris

    //per baris
    $show .= "
     <tr>
       <td><b>Competitor 2</b></td>
       ";
    $products = $CI->db->query("select * from m_barang where isdeleted=0 ")->result_array();
    foreach ($products as $p) {
        $id = $p["id"];
        $name = $p["competitor2"];
        $yt = cekDistribusi($temp_id, "yt_competitor2", $id);
        $show .= checkitbox($name, "competitor2_" . $id, $yt, "sub", "30");
    }
    $show  .= "</tr>";

    //end baris

    //per baris
    $show .= "
 <tr>
   <td><b>Competitor 3</b></td>
   ";
    $products = $CI->db->query("select * from m_barang where isdeleted=0 ")->result_array();
    foreach ($products as $p) {
        $id = $p["id"];
        $name = $p["competitor3"];
        $yt = cekDistribusi($temp_id, "yt_competitor3", $id);
        $show .= checkitbox($name, "competitor3_" . $id, $yt, "sub", "30");
    }
    $show  .= "</tr>";

    //end baris

    //per baris
    $show .= "
 <tr>
   <td><b>Competitor 4</b></td>
   ";
    $products = $CI->db->query("select * from m_barang where isdeleted=0 ")->result_array();
    foreach ($products as $p) {
        $id = $p["id"];
        $name = $p["competitor4"];
        $yt = cekDistribusi($temp_id, "yt_competitor4", $id);
        $show .= checkitbox($name, "competitor4_" . $id, $yt, "sub", "30");
    }
    $show  .= "</tr>";

    //end baris

    //per baris
    $show .= "
 <tr>
   <td><b>Competitor 5</b></td>
   ";
    $products = $CI->db->query("select * from m_barang where isdeleted=0 ")->result_array();
    foreach ($products as $p) {
        $id = $p["id"];
        $name = $p["competitor5"];
        $yt = cekDistribusi($temp_id, "yt_competitor5", $id);
        $show .= checkitbox($name, "competitor5_" . $id, $yt, "sub", "30");
    }
    $show  .= "</tr>";

    //end baris






    // $products = $CI->db->query("select * from m_barang where isdeleted=0 ")->result_array();
    // foreach($products as $p){
    //      $id          = $p["id"];
    //      $name        = $p["name"];
    //      $competitor1 = $p["competitor1"];
    //      $competitor2 = $p["competitor2"];
    //      $competitor3 = $p["competitor3"];
    //      $competitor4 = $p["competitor4"];
    //      $competitor5 = $p["competitor5"];

    //      $show .="
    //               <tr>
    //                 ".checkitbox($name, "akses_" . $id, "", "sub","30")."
    //                 ".checkitbox($competitor1, "akses_" . $id, "", "sub","30")."
    //                 ".checkitbox($competitor2, "akses_" . $id, "", "sub","30")."
    //                 ".checkitbox($competitor3, "akses_" . $id, "", "sub","30")."
    //                 ".checkitbox($competitor4, "akses_" . $id, "", "sub","30")."
    //                 ".checkitbox($competitor5, "akses_" . $id, "", "sub","30")."
    //               </tr>

    //                ";




    // }

    $show .= "</tbody>
              </table> 
               </div>
                </div>
            </div>";


    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}

function ieinputtarget($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $idsumdebet    = $master["idsumdebet"];
    $idsumkredit    = $master["idsumkredit"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";

    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");

   

    $show   .= tabelbiasa($tampilkolom, $idtabel);
    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}

function iemasterdetailpembelianproduk($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");
    $arrtotal = [];

    if ($tabelinfo == "pluspajak") {
        $d = $CI->db->query("select 
                         ifnull(total,0) as total, 
                         ifnull(pajak,0) as pjk, 
                         ifnull(grandtotal,0) as gt,
                         ifnull(potonganpembelian,0) as potonganpembelian,
                         ifnull(grandakhir,0) as grandakhir

                         from $tabelmaster where temp_id=$temp_id");
        $ada = $d->num_rows();
        $dx = $d->row_array();
        if ($ada == 0) {
            $total = 0;
            $pajak = 0;
            $grandtotal = 0;
            $potonganpembelian = 0;
            $grandakhir = 0;
        } else {
            $total = $dx["total"];
            $pajak = $dx["pjk"];
            $grandtotal = $dx["gt"];
            $potonganpembelian = $dx["potonganpembelian"];
            $grandakhir = $dx["grandakhir"];
        }
        $arrtotal["total"]      = convMoneyCustom($total, 0);
        $arrtotal["pajak"]      = convMoneyCustom($pajak, 0);
        $arrtotal["grandtotal"] = convMoneyCustom($grandtotal, 0);
        $arrtotal["potonganpembelian"] = convMoneyCustom($potonganpembelian, 0);
        $arrtotal["grandakhir"] = convMoneyCustom($grandakhir, 0);
        $show   .= tabeldetailpenjualanproduk($tampilkolom, $idtabel, $arrtotal);
    } else {
        $show   .= tabeldetail2($tampilkolom, $idtabel, $arrtotal);
    }
    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}

function iemasterdetailbiasa($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");



    $show   .= tabelbiasa($tampilkolom, $idtabel);

    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}

function iemasterdetailpengembalianproduk($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");
    $arrtotal = [];

    $show   .= tabelbiasa($tampilkolom, $idtabel, $arrtotal);
    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}

function iemasterbiasa($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");
    $arrtotal = [];


    $show   .= tabelbiasa($tampilkolom, $idtabel, $arrtotal);
    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}

function iemasterjualkonsumen($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");
    $arrtotal = [];

    if ($tabelinfo == "pluspajak") {
        $d = $CI->db->query("select 
                         ifnull(total,0) as total, 
                         ifnull(pajak,0) as pjk, 
                         ifnull(grandtotal,0) as gt,
                         ifnull(potonganpembelian,0) as potonganpembelian,
                         ifnull(grandakhir,0) as grandakhir,
                         ifnull(totalpanen,0) as totalpanen,
                         ifnull(totaljual,0) as totaljual,
                         ifnull(qtykirim,0) as qtykirim,
                         ifnull(qtyterima,0) as qtyterima


                         from $tabelmaster where temp_id=$temp_id");
        $ada = $d->num_rows();
        $dx = $d->row_array();
        if ($ada == 0) {
            $total = 0;
            $pajak = 0;
            $grandtotal = 0;
            $potonganpembelian = 0;
            $grandakhir = 0;
            $totalpanen = 0;
            $totaljual = 0;
            $qtykirim = 0;
            $qtyterima = 0;
        } else {
            $total             = $dx["total"];
            $pajak             = $dx["pjk"];
            $grandtotal        = $dx["gt"];
            $potonganpembelian = $dx["potonganpembelian"];
            $grandakhir        = $dx["grandakhir"];
            $totalpanen        = $dx["totalpanen"];
            $totaljual         = $dx["totaljual"];
            $qtykirim          = $dx["qtykirim"];
            $qtyterima         = $dx["qtyterima"];
        }

        $arrtotal["total"]      = convMoneyCustom($total, 0);
        $arrtotal["pajak"]      = convMoneyCustom($pajak, 0);
        $arrtotal["grandtotal"] = convMoneyCustom($grandtotal, 0);
        $arrtotal["potonganpembelian"] = convMoneyCustom($potonganpembelian, 0);
        $arrtotal["grandakhir"] = convMoneyCustom($grandakhir, 0);
        $arrtotal["totalpanen"] = convMoneyCustom($totalpanen, 0);
        $arrtotal["totaljual"]  = convMoneyCustom($totaljual, 0);
        $arrtotal["qtykirim"]   = convMoneyCustom($qtykirim, 0);
        $arrtotal["qtyterima"]  = convMoneyCustom($qtyterima, 0);

        $show   .= tabeldetailjualkonsumen($tampilkolom, $idtabel, $arrtotal);
    } else {
        $show   .= tabeldetail2($tampilkolom, $idtabel, $arrtotal);
    }
    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}

function iemasterpembelianikan($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");
    $arrtotal = [];

    $show .=
        "<div class='btn-group'>
                <button type='submit' id='simpan'  data-xray='simpan' class='btn btn-info btn-md'><i class='fa fa-save'></i> Save</button>
                <button type='submit' id='start'   data-xray='start' class='btn btn-danger btn-md'>Start Produksi</button>
                <button type='submit' id='posting' data-xray='posting' class='btn btn-success btn-md'>Finish Produksi</button>
            </div>";
    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}

function getKgPakan($temp_idproduksi)
{
    $dt = getDataPakan($temp_idproduksi);
    $totalkg = 0;
    $totalnominal = 0;
    foreach ($dt as $dp) {
        $idsatuan  = $dp["idsatuan"];
        $jmlkg     =  convertToKg($idsatuan, $dp["qty"]);
        $totalkg   += $jmlkg;
        $totalnominal += $dp["total"];
    }

    $data = array("totalkg" => convMoneyCustom($totalkg, 0), "totalnominal" => convMoneyCustom($totalnominal, 0));
    return $data;
}

function  getKgJualKons($temp_id)
{

    $dt =  getJualKonsumen($temp_id);
    $totalkg = 0;
    $totalnominal = 0;
    foreach ($dt as $dp) {
        $idsatuan  = $dp["idsatuan"];
        // $jmlkg     =  convertToKg($idsatuan,$dp["qty"]);
        $jmlkg     =  $dp["qtykirim"];
        $totalkg   += $jmlkg;
        $totalnominal += $dp["totalhargapanen"];
    }

    $data = array("totalkg" => convMoneyCustom($totalkg, 0), "totalnominal" => convMoneyCustom($totalnominal, 0));
    return $data;
}
function  getKgKirimOutlet($temp_id)
{

    $dt =  getKirimOutlet($temp_id);
    $totalkg = 0;
    $totalnominal = 0;
    foreach ($dt as $dp) {
        $idsatuan  = $dp["idsatuan"];
        // $jmlkg     =  convertToKg($idsatuan,$dp["qty"]);
        $jmlkg     =  $dp["qtykirim"];
        $totalkg   += $jmlkg;
        $totalnominal += $dp["totalhargapanen"];
    }

    $data = array("totalkg" => convMoneyCustom($totalkg, 0), "totalnominal" => convMoneyCustom($totalnominal, 0));
    return $data;
}

function getKgBibit($temp_idproduksi)
{
    $dt = getDataBibit($temp_idproduksi);
    $totalekor = 0;
    $totalnominal = 0;
    foreach ($dt as $dp) {
        // $idsatuan  = $dp["idsatuan"];
        // $jmlkg     =  convertToKg($idsatuan,$dp["qty"]);
        $totalekor   += $dp["qty"];
        $totalnominal += $dp["total"];
    }

    $data = array("totalekor" => convMoneyCustom($totalekor, 0), "totalnominal" => convMoneyCustom($totalnominal, 0));
    return $data;
}

function ieproduksi($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    
    $cek = $CI->db->query("select * from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 
    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
        $status = "O";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
        $status = $dd["status"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }
    $enablefinish = "disabled";
    if ($status == "I") {
        $enablefinish = "";
    }
    $show = HeaderTemplateWithBack($fixjudul);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");
    $arrtotal = [];
    $show .=
        "<div class='btn-group'>
                <button    type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'><i class='fa fa-save'></i> Save</button>
                <button    type='submit' id='start' data-xray='start' class='btn btn-danger btn-md'>Start Produksi</button>
                <button $enablefinish type='submit' id='posting' data-xray='posting' class='btn btn-success btn-md'>Finish Produksi</button>
            </div>";
    ////rekap keuntungan 
    /*
      Hitung total 
      1. total Ambil Pakan
      2. total Ambil bibit
      3. Total Kirim Konsumen 
      4. total Kirim ke Outlet
      5. Total Jual ke Konsumen
      6. total Jual ke Outlet

    */
    $totalpakan = hitungPakan($temp_id);
    $totalbibit = hitungBibit($temp_id);
    $totalbibitpakan = $totalbibit + $totalpakan;

    $kirimkonsumen = hitungKirimKonsumen($temp_id);
    $totalkirimkonsumen = $kirimkonsumen["totalkirim"];
    $totaljualkonsumen  = $kirimkonsumen["totaljual"];

    $kirimoutlet = hitungkirimOutlet($temp_id);
    $totalkirimoutlet = $kirimoutlet["totalkirim"];
    $totaljualoutlet  = $kirimoutlet["totaljual"];



    $totalKirimKonsumenOutlet = $totalkirimkonsumen + $totalkirimoutlet;

    $keuntunganproduksi = $totalKirimKonsumenOutlet - $totalbibitpakan;
    $totaljual = $totaljualkonsumen + $totaljualoutlet;


    $show .= "<hr>
               <div class='row' style='margin-left:20px;margin-top:-40px;margin-right:20px'>";
    $show .= "<h1 class='page-header' style='margin-top:30px'><small>Keuntungan Produksi</small>
              </h1>";
    $show .= "<div class='table-responsive'>
               <table class='table table-stripped table-bordered' > ";
    $show .= "<thead>
                <th style='text-align:center'>No</th>
                <th>Keterangan</th>
                <th style='text-align:right'>Total</th>
            </thead>";

    $show .= "<tr>
                <td style='text-align:center'><b>1</b></td>
                <td><b>Total Bibit Pakan</b></td>
                <td style='text-align:right'><b>" . convMoneyCustom($totalbibitpakan, 0) . "</b></td>
            </tr>";

    $show .= "<tr>
                <td style='text-align:center'><b>2</b></td>
                <td><b>Total Kirim</b></td>
                <td style='text-align:right'><b>" . convMoneyCustom($totalKirimKonsumenOutlet, 0) . "</b></td>
            </tr>";

    $show .= "<tr>
                <td style='text-align:center'><b>3</b></td>
                <td><b>Keuntungan Produksi</b></td>
                <td style='text-align:right'><b>" . convMoneyCustom($keuntunganproduksi, 0) . "</b></td>
            </tr>";

    $show .= "</table>
              </div>";
    $show .= "</div>";

    //rekap produksi
    $show .= "<hr>
             <div class='row' style='margin-left:20px;margin-top:-40px;margin-right:20px'>";
    $show .= "<h1 class='page-header' style='margin-top:30px'><small>Rekap Produksi</small>
             </h1>";
    $show .= "<div class='table-responsive'>
             <table class='table table-stripped table-bordered' > ";
    $show .=   "<thead>
                  <th style='text-align:center'>No</th>
                  <th>Keterangan</th>
                  <!--<th style='text-align:center'>Qty</th>-->
                  <th style='text-align:right'>Total</th>
              </thead>";

    $show .= "<tr>
                <td style='text-align:center'>1</td>
                <td>Pengambilan Pakan</td>
                <!--<td style='text-align:center'></td> -->
                <td style='text-align:right'>" . convMoneyCustom($totalpakan, 0) . "</td>
             </tr>";

    $show .= "<tr>
                <td style='text-align:center'>2</td>
                <td>Pengambilan Bibit</td>
                <!--<td style='text-align:center'></td> -->
                <td style='text-align:right'>" . convMoneyCustom($totalbibit, 0) . "</td>
             </tr>";

    $show .= "<tr>
                <td style='text-align:right' colspan='2'><b>Total Pakan Dan Bibit</b></td>
                <!--<td style='text-align:center'></td> -->
                <td style='text-align:right'><b>" . convMoneyCustom($totalbibitpakan, 0) . "</b></td>
             </tr>";

    $show .= "<tr>
                <td style='text-align:center'>3</td>
                <td>Kirim ke Konsumen</td>
                <!--<td style='text-align:center'></td> -->
                <td style='text-align:right'>" . convMoneyCustom($totalkirimkonsumen, 0) . "</td>
             </tr>";
    $show .= "<tr>
                <td style='text-align:center'>4</td>
                <td>Kirim ke Outlet</td>
                <!--<td style='text-align:center'></td> -->
                <td style='text-align:right'>" . convMoneyCustom($totalkirimoutlet, 0) . "</td>
             </tr>";
    // $totalKirimKonsumenOutlet
    $show .= "<tr>
             <td style='text-align:right' colspan='2'><b>Total Kirim</b></td>
             <!-- <td style='text-align:center'></td> -->
             <td style='text-align:right'><b>" . convMoneyCustom($totalKirimKonsumenOutlet, 0) . "</b></td>
          </tr>";

    $show .= "<tr>
                <td style='text-align:center'>5</td>
                <td>Total Jual ke Konsumen</td>
               <!-- <td style='text-align:center'></td> -->
                <td style='text-align:right'>" . convMoneyCustom($totaljualkonsumen, 0) . "</td>
             </tr>";
    $show .= "<tr>
                <td style='text-align:center'>6</td>
                <td>Total Kirim ke Outlet</td>
                <!-- <td style='text-align:center'></td> -->
                <td style='text-align:right'>" . convMoneyCustom($totaljualoutlet, 0) . "</td>
             </tr>";

    //totaljualoutlet

    $show .= "<tr>
             <td style='text-align:right' colspan='2'><b>Total Jual</b></td>
             <!--<td style='text-align:center'></td> -->
             <td style='text-align:right'><b>" . convMoneyCustom($totaljual, 0) . "</b></td>
          </tr>";



    $show .= "</table>
              </div>";


    $show .= "</div>";


    //start detail pakan
    $show .= "<hr><div class='row' style='margin-left:20px;margin-top:-40px;margin-right:20px'>";
    $show .= "<h1 class='page-header' style='margin-top:30px'><small>Pengambilan Pakan</small>
             </h1>";
    $show .= "<div class='table-responsive'>
              <table class='table table-stripped table-bordered' > ";
    $show .=   "<thead>
                   <th style='text-align:center'>No</th>
                   <th>Tanggal</th>
                   <th>Nobukti</th>
                   <th>Jenis Pakan</th>
                   <th>Satuan</th>
                   <th style='text-align:right'>Harga</th>
                   <th style='text-align:center'>Qty</th>
                   <th style='text-align:right'>KG</th>
                   <th style='text-align:right'>Total</th>
               </thead><tbody>";
    //datapakan 
    $datapakan = getDataPakan($temp_id);


    $no = 0;
    $totalkg = 0;
    $totalnominal = 0;
    $totalqty = 0;
    foreach ($datapakan as $dp) {
        $no++;
        $idsatuan = $dp["idsatuan"];
        // print_r($dp);
        $show .= "<tr>";
        $show .=  "<td style='text-align:center'>$no</td>";
        $show .=  "<td>" . TglX2Indonesia($dp["tglinvoice"]) . "</td>";
        $show .=  "<td>" . $dp["nobukti"] . "</td>";

        $show .=  "<td>" . $dp["barang"] . "</td>";
        $show .=  "<td>" . $dp["satuan"] . "</td>";
        $show .=  "<td style='text-align:right'>" . convMoneyCustom($dp["harga"], 0) . "</td>";
        $show .=  "<td style='text-align:center'>" . convMoneyCustom($dp["qty"], 0) . "</td>";


        //satuan 30 kg adalah berapa kg ?
        $jmlkg =  convertToKg($idsatuan, $dp["qty"]);
        $totalkg      += $jmlkg;
        $totalnominal += $dp["total"];
        $totalqty     += $dp["qty"];

        $show .=  "<td style='text-align:right'>" . convMoneyCustom($jmlkg, 0) . "</td>";
        $show .=  "<td style='text-align:right'>" . convMoneyCustom($dp["total"], 0) . "</td>";

        $show .= "</tr>";
    }
    $show .= "<tr> 
                 <td style='text-align:right' colspan='6'><b>TOTAL</b></td>
                 <td style='text-align:center'><b>" . convMoneyCustom($totalqty, 0) . "</b></td>
                 <td style='text-align:right'><b>" . convMoneyCustom($totalkg, 0) . "</b></td>
                 <td style='text-align:right'><b>" . convMoneyCustom($totalnominal, 0) . "</b></td>
              </tr>";


    $show .= "</tbody></table>
             </div>";
    $show .= "</div>"; //finish detail pakan


    //start detail bibit
    $show .= "<hr><div class='row' style='margin-left:20px;margin-right:20px;margin-top:-40px'>";
    $show .= "<h1 class='page-header' style='margin-top:30px'><small>Pengambilan Bibit</small>
             </h1>";
    $show .= "<div class='table-responsive'>
              <table class='table table-stripped table-bordered' > ";
    $show .=   "<thead>
                   <th style='text-align:center'>No</th>
                   <th>Tanggal</th>
                   <th>Nobukti</th>
                   <th>Bibit</th>
                   <th style='text-align:center'>Satuan</th>
                   <th style='text-align:right'>Harga</th>
                   <th style='text-align:right'>Qty</th>
                   
                   
                   <!--<th style='text-align:right'>KG</th>-->
                   <th style='text-align:right'>Total</th>
               </thead><tbody>";
    //datapakan 
    $databibit = getDataBibit($temp_id);


    $no = 0;
    $totalkg = 0;
    $totalnominal = 0;
    $totalqty = 0;
    foreach ($databibit as $db) {
        $no++;
        $idsatuan = $db["idsatuan"];
        // print_r($db);
        $show .= "<tr>";
        $show .=  "<td style='text-align:center'>$no</td>";
        $show .=  "<td>" . TglX2Indonesia($db["tglinvoice"]) . "</td>";
        $show .=  "<td>" . $db["nobukti"] . "</td>";

        $show .=  "<td>" . $db["barang"] . "</td>";
        $show .=  "<td style='text-align:center'>" . $db["satuan"] . "</td>";
        $show .=  "<td style='text-align:right'>" . convMoneyCustom($db["harga"], 0) . "</td>";
        $show .=  "<td style='text-align:right'>" . convMoneyCustom($db["qty"], 0) . "</td>";


        //satuan 30 kg adalah berapa kg ?
        $jmlkg =  convertToKg($idsatuan, $db["qty"]);
        $totalkg      += $jmlkg;
        $totalnominal += $db["total"];
        $totalqty     += $db["qty"];

        // $show .=  "<td style='text-align:right'>".convMoneyCustom($jmlkg,0)."</td>";
        $show .=  "<td style='text-align:right'>" . convMoneyCustom($db["total"], 0) . "</td>";

        $show .= "</tr>";
    }
    $show .= "<tr> 
                 <td style='text-align:right' colspan='6'><b>TOTAL</b></td>
                 <td style='text-align:right'><b>" . convMoneyCustom($totalqty, 0) . "</b></td> 
                 <td style='text-align:right'><b>" . convMoneyCustom($totalnominal, 0) . "</b></td>
              </tr>";


    $show .= "</tbody></table>
             </div>";
    $show .= "</div>"; //finish detail bibit

    $show .= "<hr><div class='row' style='margin-left:20px;margin-right:20px;margin-top:-40px'>";
    $show .= "<h1 class='page-header' style='margin-top:30px'><small>Kirim ke Konsumen</small>
             </h1>";
    $show .= "<div class='table-responsive'>
              <table class='table table-stripped table-bordered' > ";
    $show .=   "<thead>
                   <th style='text-align:center'>No</th>
                   <th>Tanggal</th>
                   <th>Nobukti</th>
                   <th>Kolam</th>
                   <th>Pelanggan</th>
                   <th>Ikan</th>
                   <th style='text-align:right'>H.Kolam</th>
                   <th style='text-align:right'>Qty Kirim(KG)</th>
                   <th style='text-align:right'>Tot H.Kirim</th>
                   <th style='text-align:right'>H.Jual</th>
                   <th style='text-align:right'>Qty Terima(KG)</th>
                   <th style='text-align:right'>Tot H.Jual</th>
               </thead><tbody>";
    //datapakan 

    $datajualkonsumen = getJualKonsumen($temp_id); // $CI->db->get()->result_array();

    $no = 0;
    $totqtykirim = 0;
    $tothargapanen = 0;
    $totqtyterima = 0;
    $tothargajual = 0;
    foreach ($datajualkonsumen as $dj) {
        $no++;
        $idsatuan = $db["idsatuan"];
        // print_r($db);
        $show .= "<tr>";
        $show .=  "<td style='text-align:center'>$no</td>";
        $show .=  "<td>" . TglX2Indonesia($dj["tglinvoice"]) . "</td>";
        $show .=  "<td>" . $dj["nobukti"] . "</td>";
        $show .=  "<td>" . $dj["kolam"] . "</td>";
        $show .=  "<td>" . $dj["pelanggan"] . "</td>";
        $show .=  "<td>" . $dj["namabarang"] . "</td>";
        $show .=  "<td style='text-align:right'>" . convMoneyCustom($dj["hargapanen"], 0) . "</td>";
        $show .=  "<td style='text-align:right'>" . convMoneyCustom($dj["qtykirim"], 0) . "</td>";
        $show .=  "<td style='text-align:right'>" . convMoneyCustom($dj["totalhargapanen"], 0) . "</td>";
        $show .=  "<td style='text-align:right'>" . convMoneyCustom($dj["hargajual"], 0) . "</td>";
        $show .=  "<td style='text-align:right'>" . convMoneyCustom($dj["qtyterima"], 0) . "</td>";
        $show .=  "<td style='text-align:right'>" . convMoneyCustom($dj["totalhargajual"], 0) . "</td>";

        $totqtykirim += $dj["qtykirim"];
        $tothargapanen += $dj["totalhargapanen"];
        $totqtyterima += $dj["qtyterima"];
        $tothargajual += $dj["totalhargajual"];


        // //satuan 30 kg adalah berapa kg ?
        // $jmlkg =  convertToKg($idsatuan,$db["qty"]);
        // $totalkg      += $jmlkg;
        // $totalnominal += $db["total"];
        // $totalqty     += $db["qty"];

        // // $show .=  "<td style='text-align:right'>".convMoneyCustom($jmlkg,0)."</td>";
        // $show .=  "<td style='text-align:right'>".convMoneyCustom($db["total"],0)."</td>";

        $show .= "</tr>";
    }
    $show .= "<tr> 
                 <td style='text-align:right' colspan='7'><b>TOTAL</b></td>
                 <td style='text-align:right'><b>" . convMoneyCustom($totqtykirim, 0) . "</b></td> 
                 <td style='text-align:right'><b>" . convMoneyCustom($tothargapanen, 0) . "</b></td>
                 <td></td>
                 <td style='text-align:right'><b>" . convMoneyCustom($totqtyterima, 0) . "</b></td> 
                 <td style='text-align:right'><b>" . convMoneyCustom($tothargajual, 0) . "</b></td>
              </tr>";


    $show .= "</tbody></table>
             </div>";
    $show .= "</div>";

    $show .= "<hr><div class='row' style='margin-left:20px;margin-right:20px;margin-top:-40px'>";
    $show .= "<h1 class='page-header' style='margin-top:30px'><small>Kirim ke Outlet</small>
             </h1>";
    $show .= "<div class='table-responsive'>
              <table class='table table-stripped table-bordered' > ";
    $show .=   "<thead>
                   <th style='text-align:center'>No</th>
                   <th>Tanggal</th>
                   <th>Nobukti</th>
                   <th>Kolam</th>
                   <th>Outlet</th>
                   <th>Ikan</th>
                   <th style='text-align:right'>H.Kolam</th>
                   <th style='text-align:right'>Qty Kirim(KG)</th>
                   <th style='text-align:right'>Tot H.Kirim</th>
                   <th style='text-align:right'>H.Jual</th>
                   <th style='text-align:right'>Qty Terima(KG)</th>
                   <th style='text-align:right'>Tot H.Jual</th>
               </thead><tbody>";
    //datapakan 



    $datakirimoutlet = getKirimOutlet($temp_id);


    $no = 0;
    $totqtykirim = 0;
    $tothargapanen = 0;
    $totqtyterima = 0;
    $tothargajual = 0;
    foreach ($datakirimoutlet as $dj) {
        $no++;
        $idsatuan = $dj["idsatuan"];
        // print_r($db);
        $show .= "<tr>";
        $show .=  "<td style='text-align:center'>$no</td>";
        $show .=  "<td>" . TglX2Indonesia($dj["tglinvoice"]) . "</td>";
        $show .=  "<td>" . $dj["nobukti"] . "</td>";
        $show .=  "<td>" . $dj["kolam"] . "</td>";
        $show .=  "<td>" . $dj["outlet"] . "</td>";
        $show .=  "<td>" . $dj["namabarang"] . "</td>";
        $show .=  "<td style='text-align:right'>" . convMoneyCustom($dj["hargapanen"], 0) . "</td>";
        $show .=  "<td style='text-align:right'>" . convMoneyCustom($dj["qtykirim"], 0) . "</td>";
        $show .=  "<td style='text-align:right'>" . convMoneyCustom($dj["totalhargapanen"], 0) . "</td>";
        $show .=  "<td style='text-align:right'>" . convMoneyCustom($dj["hargajual"], 0) . "</td>";
        $show .=  "<td style='text-align:right'>" . convMoneyCustom($dj["qtyterima"], 0) . "</td>";
        $show .=  "<td style='text-align:right'>" . convMoneyCustom($dj["totalhargajual"], 0) . "</td>";

        $totqtykirim += $dj["qtykirim"];
        $tothargapanen += $dj["totalhargapanen"];
        $totqtyterima += $dj["qtyterima"];
        $tothargajual += $dj["totalhargajual"];


        // //satuan 30 kg adalah berapa kg ?
        // $jmlkg =  convertToKg($idsatuan,$db["qty"]);
        // $totalkg      += $jmlkg;
        // $totalnominal += $db["total"];
        // $totalqty     += $db["qty"];

        // // $show .=  "<td style='text-align:right'>".convMoneyCustom($jmlkg,0)."</td>";
        // $show .=  "<td style='text-align:right'>".convMoneyCustom($db["total"],0)."</td>";

        $show .= "</tr>";
    }
    $show .= "<tr> 
                 <td style='text-align:right' colspan='7'><b>TOTAL</b></td>
                 <td style='text-align:right'><b>" . convMoneyCustom($totqtykirim, 0) . "</b></td> 
                 <td style='text-align:right'><b>" . convMoneyCustom($tothargapanen, 0) . "</b></td>
                 <td></td>
                 <td style='text-align:right'><b>" . convMoneyCustom($totqtyterima, 0) . "</b></td> 
                 <td style='text-align:right'><b>" . convMoneyCustom($tothargajual, 0) . "</b></td>
              </tr>";


    $show .= "</tbody></table>
             </div>";
    $show .= "</div>";



    $show  .= "</div>";

    $show  .= form_close();

    return $show;
}
function iemasterdetailpenjualan($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";



    //  $show  .= "<label style='display:none' id='totalX' name='totalX' >$total</label>";
    /* $show  .= "<input type='text' id='pajak' name='pajak' value='$pajak'>";
    */

    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");



    //isi tabel
    // $show  .= tabeldetail($tampilkolom,$idtabel,$idtotal,$idpajak,$idgrandtotal);

    $arrtotal = [];

    if ($tabelinfo == "pluspajak") {
        $d = $CI->db->query("select 
                         ifnull(total,0) as total, 
                         ifnull(pajak,0) as pjk, 
                         ifnull(grandtotal,0) as gt,
                         ifnull(ongkoskirim,0) as ongkoskirim,
                         ifnull(potonganpenjualan,0) as potonganpenjualan,
                         ifnull(grandakhir,0) as grandakhir

                         from $tabelmaster where temp_id=$temp_id");
        $ada = $d->num_rows();
        $dx = $d->row_array();

        //echo $CI->db->last_query();
        if ($ada == 0) {
            $total = 0;
            $pajak = 0;
            $grandtotal = 0;
            $ongkoskirim = 0;
            $potonganpenjualan = 0;
            $grandakhir = 0;
        } else {
            $total = $dx["total"];
            $pajak = $dx["pjk"];
            $grandtotal = $dx["gt"];
            $ongkoskirim = $dx["ongkoskirim"];
            $potonganpenjualan = $dx["potonganpenjualan"];
            $grandakhir = $dx["grandakhir"];
        }
        $arrtotal["total"]      = convMoney($total);
        $arrtotal["pajak"]      = convMoney($pajak);
        $arrtotal["grandtotal"] = convMoney($grandtotal);
        $arrtotal["ongkoskirim"] = convMoneyCustom($ongkoskirim, 0);
        $arrtotal["potonganpenjualan"] = convMoneyCustom($potonganpenjualan, 0);
        $arrtotal["grandakhir"] = convMoney($grandakhir);
        $show   .= tabeldetailpajakpenjualan($tampilkolom, $idtabel, $arrtotal);
    } else {
        $show   .= tabeldetail2($tampilkolom, $idtabel, $arrtotal);
    }



    $show  .= "</div>";
    $show  .= form_close();




    return $show;
}

function iemasterdetailpenjualanbarangjasa($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c           = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    $divisi      = $c["name"];

    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();

    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");

    $show = "";
    $base_url = base_url();

    $show   .= form_open('', $attr); //tetap dipakai


    $attribut = array("master_tabel" => $tabelmaster, "id_item" => $id_item, "action" => $action);
    $show  .= "<div id='divtrans' class='row' style='margin-left:20px'>";
    $show  .= "<div class='col-md-2'>";
    $show  .= "<div class='card card-outline-warning bg-white'>"; //card
    $show  .= "<div class='card-block'>"; //card-block

    $yAdd = $master["yAdd"];
    $yEdit = $master["yEdit"];
    $yDelete = $master["yDelete"];
    $yPrint = $master["yPrint"];
    $statusadddetail = $master["statusadddetail"];
    $status = $master["status"];


    $addDis = ($yAdd == "Y" && $status == "O") ? "" : "disabled";
    $addDetDis = ($yAdd == "Y" && $statusadddetail == "Y") ? "" : "disabled";
    $editDis = ($yEdit == "Y" && $status == "O") ? "" : "disabled";
    $deleteDis = ($yDelete == "Y" && $status == "O") ? "" : "disabled";
    $printDis = $yPrint == "Y" ? "" : "disabled";

    //kolom Pelanggan

    $ketentuan_input = getKetentuanInput();

    $input_service_charge = $ketentuan_input["service_charge"];
    $adaongkir = $ketentuan_input["adaongkir"];
    $adaongkospotong = $ketentuan_input["ytongkospotong"];
    $adapotongan = $ketentuan_input["adapotongan"];
    $adaservice_charge = $ketentuan_input["adaservice_charge"];
    $ytthermal = $ketentuan_input["ytthermal"];
    $ytmultisatuan = $ketentuan_input["ytmultisatuan"];
    $ytjasa = $ketentuan_input["ytjasa"];
    $ytpaket = $ketentuan_input["ytpaket"];

    /*
    ytplat,
    yttypemotor,
    yttampilnama,
    ythandphone,
    ytinputjenispelanggan,
    ytmekanik

    */

    $pelanggan      = justSetIsiContent($ie_master[2], $attribut);
    $jenispelanggan = justSetIsiContent($ie_master[8], $attribut);
    $ytppn          = justSetIsiContent($ie_master[5], $attribut);
    $status         = justSetIsiContent($ie_master[6], $attribut);
    $carabayar      = justSetIsiContent($ie_master[4], $attribut);
    $edc            = justSetIsiContent($ie_master[9], $attribut);
    $ket            = justSetIsiContent($ie_master[3], $attribut);





    $nobukti    = justSetIsiContent($ie_master[0], $attribut);
    $tglinvoice = justSetIsiContent($ie_master[1], $attribut);
    $kasir      = justSetIsiContent($ie_master[15], $attribut);

    $statusinput = $master["status"];
    $returaction = ($statusinput == "C") ? "" : "disabled";

    $btnaddnew  = "<button  $returaction  id='addinputpenjualan' type='button' class='btn btn-success btn-sm'> F9 New</button>";
    $btnretur   = "<button  $returaction type='button' data-temp_id='$temp_id' class='btn btn-danger btn-sm' id='returjualbarangjasa'>Retur</button>";

    // $tglvaluta = justSetIsiContent($ie_master[9],$attribut);
    $show  .= "         
              <div class='row' style='margin-top:5px'>
                <div class='col-md-12' id=''>
                 $nobukti
                </div>
                
            </div>
              <div class='row'>
                <div class='col-md-12' id='fortglinvoice'>
                 $tglinvoice
                </div>
              </div>

             
              
            "; // end baris Ketiga
    //menampilkan pelanggan 
    //button iepelanggan

    $addPelanggan = "<div style='display:flex; flex-direction: row; '>
                        <button type='button' data-temp_id='$temp_id' id='addpelanggan' class='btn btn-sm btn-success' style='width:100%'> 
                        <i class='fa fa-search'></i>
                        <i class='fa fa-plus'></i>
                        P<u>e</u>langgan</button>
                    </div>";


    /*
                1. Plat
                2. Type Motor
                3. Nama
                4. Handphone
                5. Jenis Pelanggan
                6. Mekanik
                */

    $show          .= " 
                                    <div class='row' style='margin-top:5px'>
                                        <div class='col-md-12'>
                                          $addPelanggan
                                        </div>
                                    </div>
                                    
                                     <div class='row' style='margin-top:5px'>
                                      <div class='col-md-12'>
                                       $pelanggan
                                      </div>
                                    </div>
                                    <div class='row' style='margin-top:5px'>
                                        <div class='col-md-12' id='forjenispel'>
                                        $jenispelanggan
                                        </div>
                                    </div>";



    $ytplat          = $ketentuan_input["ytplat"];
    $yttypemotor     = $ketentuan_input["yttypemotor"];
    $yttampilnama    = $ketentuan_input["yttampilnama"];
    $ythandphone     = $ketentuan_input["ythandphone"];
    $ytinputjenispelanggan = $ketentuan_input["ytinputjenispelanggan"];
    $ytmekanik       = $ketentuan_input["ytmekanik"];

    $plat            = justSetIsiContent($ie_master[22], $attribut);
    $typemotor       = justSetIsiContent($ie_master[23], $attribut);
    $nama            = justSetIsiContent($ie_master[24], $attribut);
    $handphone       = justSetIsiContent($ie_master[25], $attribut);
    $mekanik         = justSetIsiContent($ie_master[26], $attribut);

    if (COMPANY_ID != "BLESSCAFE" && COMPANY_ID != "MOTOPIT") {
        $show .= "<div class='row' style='margin-top:5px'>
                    <div class='col-md-12' id='forjenispel'>
                    $ket
                    </div>
                </div>";
    }


    if ($ytplat == "Y") {
        $show          .= " 
                                <div class='row' style='margin-top:5px'>
                                    <div class='col-md-12' id='forjenispel'>
                                    $plat
                                    </div>
                                </div>";
    }

    if ($yttypemotor == "Y") {
        $show          .= " 
                                <div class='row' style='margin-top:5px'>
                                    <div class='col-md-12' id='forjenispel'>
                                    $typemotor
                                    </div>
                                </div>";
    }

    // if($yttampilnama=="Y"){
    //     $show          .= " 
    //                         <div class='row' style='margin-top:5px'>
    //                             <div class='col-md-12' id='forjenispel'>
    //                             $nama
    //                             </div>
    //                         </div>";
    // }

    if ($ythandphone == "Y") {
        $show          .= " 
                                <div class='row' style='margin-top:5px'>
                                    <div class='col-md-12' id='forjenispel'>
                                    $handphone
                                    </div>
                                </div>";
    }
    if ($ytmekanik == "Y") {
        $show          .= " 
                                <div class='row' style='margin-top:5px'>
                                    <div class='col-md-12' id='forjenispel'>
                                    $mekanik
                                    </div>
                                </div>";
    }


    $show          .= "
                                <div class='row'>
                                    <div class='col-md-12'>
                                        $status
                                    </div>
                                </div>
                                <div class='row' style='margin-top:5px'>
                                    <div class='col-md-12'>
                                        $btnaddnew
                                        $btnretur
                                    
                                    </div>
                                </div>
                           
        "; // end baris pertama




    $tglinvoice = justSetIsiContent($ie_master[1], $attribut);

    $show  .= "</div>"; //end card-block
    $show  .= "</div>"; //end card

    $show  .= "</div>"; //end col-md-4

    $show  .= "<div class='col-md-8'>"; //start tabel

    $show  .= "<div class='card card-outline-warning bg-white'>"; //card
    $show  .= "<div class='card-block'>"; //card-block

    $show  .= "<div class='row'>";
    $show  .= "<div class='col-md-5'>";

    $grandakhir = dbtoval($tabelmaster, "grandakhir", $id_item, "formatmoney");
    $grandakhirnilai = dbtoval($tabelmaster, "grandakhir", $id_item, "");
    $terbilang = ucwords(strtolower(terbilang($grandakhirnilai))); // terbilang($grandakhirnilai);
    $show .= "<div class='card text-right bg-gradient-green'>
                    <div class='card-block' style='padding:10px!important;margin-bottom:-5px'>
                        <h1 style='' class=' text-white' style='margin-bottom:-12px!important' id='nominaltotal'>$grandakhir</h1>
                    </div>
                    <div style='font-size:12px' class='card-footer text-white bg-orange' id='idterbilang'>
							$terbilang
						</div>
                </div>";

    $show  .= "</div>";
    $show  .= "<div class='col-md-7'>";

    if (COMPANY_ID == "BLESSCAFE") {
        $addbarang = " <u>C</u>AFE";
        $idbarang  = "addDetailJual";
    } else {
        $addbarang = "(ALT+C) BARANG";
        $idbarang = "adddetail";
    }

    $ytmultisatuan = $ketentuan_input["ytmultisatuan"];
    $ytjasa = $ketentuan_input["ytjasa"];
    $ytpaket = $ketentuan_input["ytpaket"];


    $btnpaket       = ($ytpaket == "Y") ? "<button style='margin-top:5px' data-ytpaket='Y' data-idpaket='' data-iddetailpaket='' data-jenisitem='paket'  $addDetDis 
                       type='button' data-jenis='paket'   data-action='$action' data-temp_id='$temp_id' id='addpaket' class='btn btn-warning btn-md addDetailJual'>
                       <i class='fa fa-plus-circle'></i> <u>P</u>AKET</button>" : "";
    if (COMPANY_ID == "BLESSCAFE") {
        $textjasa = "<u>R</u>OOM";
    } else {
        $textjasa = "<u>J</u>ASA";
    }

    $btnroom        = ($ytjasa == "Y") ? "<button style='margin-top:5px' data-ytpaket='T' data-idpaket='' data-iddetailpaket='' data-jenisitem='room'  $addDetDis 
                       type='button' data-jenis='room'    data-action='$action' data-temp_id='$temp_id' id='addroom' class='btn btn-danger btn-md addDetailJual'>
                       <i class='fa fa-plus-circle'></i> $textjasa</button>" : "";



    if ($ytmultisatuan == "Y") {
        $btnbarang = "<button style='margin-top:5px' data-ytpaket='T' data-idpaket='' data-iddetailpaket='' data-jenisitem='barang'  $addDetDis type='button' data-jenis='barang'    
                      data-action='$action' data-temp_id='$temp_id' id='adddetail' class='btn btn-info btn-md'><i class='fa fa-plus-circle'></i> $addbarang</button>";
    } else {
        $btnbarang = "<button style='margin-top:5px' data-ytpaket='T' data-idpaket='' data-iddetailpaket='' data-jenisitem='barang'  $addDetDis type='button' data-jenis='barang'    
                      data-action='$action' data-temp_id='$temp_id' id='addcafe' class='btn btn-info btn-md addDetailJual'><i class='fa fa-plus-circle'></i> $addbarang</button> <small>Test 1</small>";
    }

    $btnkitchen     = (COMPANY_ID == "BLESSCAFE") ? "<button style='margin-top:5px' data-ytpaket='T' data-idpaket='' data-iddetailpaket='' data-jenisitem='kitchen' $addDetDis 
                       type='button' data-jenis='kitchen' data-action='$action' data-temp_id='$temp_id' id='addkitchen' class='btn btn-success btn-md addDetailJual' >
                       <i class='fa fa-plus-circle'></i> <u>K</u>ITCHEN</button>" : "";
    $btnlc          = (COMPANY_ID == "BLESSCAFE") ? "<button style='margin-top:5px' data-ytpaket='T' data-idpaket='' data-iddetailpaket='' data-jenisitem='lc'  $addDetDis 
                       type='button' data-jenis='lc'      data-action='$action' data-temp_id='$temp_id' id='addlc' class='btn btn-info btn-md addDetailJual'>
                       <i class='fa fa-plus-circle'></i> <u>L</u>C</button>" : "";

    if ($ytthermal == "Y") {
        $btncetak   = " <div class='btn-group'>
                    <button  type='button' data-temp_id='$temp_id' id='cetakthermal' class='btn btn-default btn-xs'><i class='fa fa-print'></i> PRINTER :  </button>
                    <button  $printDis type='button' data-temp_id='$temp_id' class='btn btn-warning btn-xs cetaknota'><i class='fa fa-print'></i> INK</button>
                    <button  $printDis type='button' data-temp_id='$temp_id' class='btn btn-success btn-xs cetaksj'><i class='fa fa-print'></i> SJ</button>
                    </div>
                    ";
    } else {
        $btncetak   = "<div class='btn-group'>
                                        <button style='margin-top:5px;margin-left:30px' $printDis type='button' data-temp_id='$temp_id' class='btn btn-info btn-md cetaknota'> [F8] <i class='fa fa-print'></i></button>
                                        <button  $printDis type='button' data-temp_id='$temp_id' class='btn btn-success btn-xs cetaksj'><i class='fa fa-print'></i> SJ</button>
                                        </div>";
    }

    // $btnprintstatus = "<button style='margin-top:5px;margin-left:50px' type='button' data-jenis=''   class='btn btn-info btn-md'></i> PRINTER STATUS : </button>";


    $btnfull   = "<div style='top:0px;right:0px;'>
                   <button style='margin-right:-100px' type='button' data-temp_id='' 
                    class='btn btn-danger btn-xs pull-right' id='fullscreen'>[F11] <i class='fa fa-expand'></i>
                   </button>
                  </div> ";

    $inputbayar        = justSetIsiContent($ie_master[18], $attribut);
    $kembalian         = justSetIsiContent($ie_master[19], $attribut);



    $show  .= "         
                <div class='row' style='margin-left:5px;'>
                
                 <div class='text-left'>
                        $btnbarang
                        $btnroom
                        $btnkitchen
                        $btnlc
                        $btnpaket
                        
                    </div>
                    
             
            </div>
            <div class='row'>";
    $show .= " <div class='col-md-12'>
                <div style='margin-top:10px' class='input-group' id=''>
                    <input id='inputqr' placeholder='Barcode (Alt+Q)' type='text' class='form-control'>
                   
                    <div class='input-group-addon'>
                       $btncetak
                    </div>
                   <!-- <div class='input-group-addon'>
                        <i class='fa fa-search'></i>
                    </div>
                    <div class='input-group-addon'>
                        <i class='fa fa-camera'></i>
                    </div> -->
                
                </div>

            </div>";

    $show .= " </div>  
            "; // end baris Keempat  

    $show  .= "</div>";

    $show  .= "</div>";
    $show  .= "<div class='row'>";
    $show  .= "<div class='col-md-12 table-responsive'>";

    $arrtotal = [];

    if ($tabelinfo == "pluspajak") {
        $show   .= tabeldetailpajakpenjualanjasa($tampilkolom, $idtabel);
    } else {
        $show   .= tabeldetail2($tampilkolom, $idtabel, $arrtotal);
    }


    $total             = justSetIsiContent($ie_master[11], $attribut);
    $potonganpenjualan = justSetIsiContent($ie_master[10], $attribut);
    $dpp               = justSetIsiContent($ie_master[12], $attribut);
    $pajak             = justSetIsiContent($ie_master[16], $attribut);

    $ongkoskirim       = justSetIsiContent($ie_master[13], $attribut);

    $grandakhir        = justSetIsiContent($ie_master[14], $attribut);

    $service_charge    = justSetIsiContent($ie_master[17], $attribut);
    $jasaorang         = justSetIsiContent($ie_master[20], $attribut);
    $ongkospotong         = justSetIsiContent($ie_master[21], $attribut);


    //Ketentuan Input 



    $tampilongkir = ($adaongkir == "Y") ? "" : "style='display:none'";
    $tampilongkospotong = ($adaongkospotong == "Y") ? "" : "style='display:none'";
    $tampilpot    = ($adapotongan == "Y") ? "" : "style='display:none'";
    $tampilsc     = ($adaservice_charge == "Y") ? "" : "style='display:none'";
    $tampillc     = (COMPANY_ID == "BLESSCAFE") ? "" : "style='display:none'";


    $show  .= "</div>";

    // $show  .= "<div class='col-md-3'>";
    // $show  .= "<div style='padding:10px' class='card card-outline-success bg-white'>"; //card

    // $show  .= " <div class='row'>
    //               <div class='col-md-12' id='fortglinvoice'>
    //                 $kasir
    //               </div>
    //             </div>";
    // $show  .= "<div class='row'>
    //            <div class='col-md-12'>
    //              $total
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampilpot>
    //            <div class='col-md-12'>
    //              $potonganpenjualan
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampilpot>
    //            <div class='col-md-12'>
    //              $dpp
    //            </div>
    //            </div>";
    // $show  .= "<div class='row' $tampilsc>
    //            <div class='col-md-12'>
    //              $service_charge
    //            </div>
    //            </div>";
    // $show  .= "<div class='row'>
    //            <div class='col-md-12'>
    //              $pajak
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampilongkir>
    //            <div class='col-md-12'>
    //              $ongkoskirim
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampilongkospotong>
    //            <div class='col-md-12'>
    //              $ongkospotong
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampillc>
    //            <div class='col-md-12'>
    //              $jasaorang
    //            </div>
    //            </div>";             

    // $show  .= "<div class='row'>
    //            <div class='col-md-12'>
    //              $grandakhir
    //            </div>
    //            </div>";

    // $show  .= "<div class='row'>
    //               <div class='col-md-12'>
    //                 $inputbayar
    //               </div>
    //               </div>";
    // $show  .= "<div class='row'>
    //               <div class='col-md-12'>
    //                 $kembalian
    //               </div>
    //               </div>";


    // $btnsimpan  = "<button   $addDis type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'> [F2] <i class='fa fa-save'></i></button>";
    // $btnposting = "<button  $addDetDis type='submit' id='posting' data-xray='posting' class='btn btn-danger btn-md'> [F4] Post</button>";

    // $showbutton = "         
    //                 <div class='row text-center' style='margin-left:5px;margin-top:10px'>
    //                     <div class='btn-group'>
    //                         $btnsimpan
    //                         $btnposting

    //                     </div>
    //                 </div>

    //             "; // end baris Keempat           

    // $show  .= "<div class='row'>
    //            <div class='col-md-12'>
    //              $showbutton
    //            </div>
    //            </div>";


    // $show  .= "</div>"; //card
    // $show  .= "</div>";

    $show  .= "</div>";



    // disni tabel 



    $show  .= "</div>"; //end card-block
    $show  .= "</div>"; //end card 

    $show  .= "</div>"; //disini end tabel

    $show  .= "<div class='col-md-2'>"; //start panel right
    $show  .= "<div class='row'>";
    $show  .= "<div class='col-md-12'>";
    $show  .= "<div style='padding:10px' class='card card-outline-success bg-white'>"; //card

    $show  .= "         
               <div class='row'>
               <div class='col-md-12'>
                 $carabayar
                </div>
               
              </div>
               <div class='row' style='margin-top:5px'>
                <div class='col-md-12' id='foredc'>
                 $edc
                </div>
              </div>
          "; // end baris Kedua

    $show  .= "         
                <div class='row' style='margin-top:5px'>
                <div class='col-md-12'>
                    $ytppn
                </div>
               
                </div>
               
            "; // end baris Kedua



    $show  .= " <div class='row'>
                  <div class='col-md-12' id='fortglinvoice'>
                    $kasir
                  </div>
                </div>";
    $show  .= "<div class='row'>
               <div class='col-md-12'>
                 $total
               </div>
               </div>";

    $show  .= "<div class='row' $tampilpot>
               <div class='col-md-12'>
                 $potonganpenjualan
               </div>
               </div>";

    $show  .= "<div class='row' $tampilpot>
               <div class='col-md-12'>
                 $dpp
               </div>
               </div>";
    $show  .= "<div class='row' $tampilsc>
               <div class='col-md-12'>
                 $service_charge
               </div>
               </div>";
    $show  .= "<div class='row'>
               <div class='col-md-12'>
                 $pajak
               </div>
               </div>";

    $show  .= "<div class='row' $tampilongkir>
               <div class='col-md-12'>
                 $ongkoskirim
               </div>
               </div>";

    $show  .= "<div class='row' $tampilongkospotong>
               <div class='col-md-12'>
                 $ongkospotong
               </div>
               </div>";

    $show  .= "<div class='row' $tampillc>
               <div class='col-md-12'>
                 $jasaorang
               </div>
               </div>";

    $show  .= "<div class='row'>
               <div class='col-md-12'>
                 $grandakhir
               </div>
               </div>";

    $show  .= "<div class='row'>
                  <div class='col-md-12'>
                    $inputbayar
                  </div>
                  </div>";
    $show  .= "<div class='row'>
                  <div class='col-md-12'>
                    $kembalian
                  </div>
                  </div>";


    $btnsimpan  = "<button   $addDis type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'> [F2] <i class='fa fa-save'></i></button>";
    $btnposting = "<button  $addDetDis type='submit' id='posting' data-xray='posting' class='btn btn-danger btn-md'> [F4] Post</button>";

    $showbutton = "         
                    <div class='row text-center' style='margin-left:5px;margin-top:10px'>
                        <div class='btn-group'>
                            $btnsimpan
                            $btnposting
                           
                        </div>
                    </div>
                    
                "; // end baris Keempat           

    $show  .= "<div class='row'>
               <div class='col-md-12'>
                 $showbutton
               </div>
               </div>";


    $show  .= "</div>"; //card
    $show  .= "</div>";
    $show  .= "</div>";
    $show  .= "</div>"; //disini end panel right


    $show  .= "</div>";


    // dibawah old
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";



    //  $show  .= "<label style='display:none' id='totalX' name='totalX' >$total</label>";
    /* $show  .= "<input type='text' id='pajak' name='pajak' value='$pajak'>";
    */

    //isi master
    // $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");


    // $show  .= "</div>";
    $show  .= form_close(); //tetap dipakai




    return $show;
}

function ieikanmatisusut($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c           = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    $divisi      = $c["name"];

    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();

    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");

    $show = "";
    $base_url = base_url();

    $show   .= form_open('', $attr); //tetap dipakai


    $attribut = array("master_tabel" => $tabelmaster, "id_item" => $id_item, "action" => $action);
    $show  .= "<div id='divtrans' class='row' style='margin-left:20px'>";
    $show  .= "<div class='col-md-2'>";
    $show  .= "<div class='card card-outline-warning bg-white'>"; //card
    $show  .= "<div class='card-block'>"; //card-block

    $yAdd = $master["yAdd"];
    $yEdit = $master["yEdit"];
    $yDelete = $master["yDelete"];
    $yPrint = $master["yPrint"];
    $statusadddetail = $master["statusadddetail"];
    $status = $master["status"];


    $addDis = ($yAdd == "Y" && $status == "O") ? "" : "disabled";
    $addDetDis = ($yAdd == "Y" && $statusadddetail == "Y") ? "" : "disabled";
    $editDis = ($yEdit == "Y" && $status == "O") ? "" : "disabled";
    $deleteDis = ($yDelete == "Y" && $status == "O") ? "" : "disabled";
    $printDis = $yPrint == "Y" ? "" : "disabled";

    //kolom Pelanggan

    $ketentuan_input = getKetentuanInput();

    $input_service_charge = $ketentuan_input["service_charge"];
    $adaongkir = $ketentuan_input["adaongkir"];
    $adaongkospotong = $ketentuan_input["ytongkospotong"];
    $adapotongan = $ketentuan_input["adapotongan"];
    $adaservice_charge = $ketentuan_input["adaservice_charge"];
    $ytthermal = $ketentuan_input["ytthermal"];
    $ytmultisatuan = $ketentuan_input["ytmultisatuan"];
    $ytjasa = $ketentuan_input["ytjasa"];
    $ytpaket = $ketentuan_input["ytpaket"];

    /*
    ytplat,
    yttypemotor,
    yttampilnama,
    ythandphone,
    ytinputjenispelanggan,
    ytmekanik

    */

    $pelanggan      = justSetIsiContent($ie_master[2], $attribut);
    $jenispelanggan = justSetIsiContent($ie_master[8], $attribut);
    $ytppn          = justSetIsiContent($ie_master[5], $attribut);
    $status         = justSetIsiContent($ie_master[6], $attribut);
    $carabayar      = justSetIsiContent($ie_master[4], $attribut);
    $edc            = justSetIsiContent($ie_master[9], $attribut);
    $ket            = justSetIsiContent($ie_master[3], $attribut);





    $nobukti    = justSetIsiContent($ie_master[0], $attribut);
    $tglinvoice = justSetIsiContent($ie_master[1], $attribut);
    $kasir      = justSetIsiContent($ie_master[15], $attribut);

    $statusinput = $master["status"];
    $returaction = ($statusinput == "C") ? "" : "disabled";

    $btnaddnew  = "<button  $returaction  id='addinputpenjualan' type='button' class='btn btn-success btn-sm'> F9 New</button>";
    $btnretur   = "<button  $returaction type='button' data-temp_id='$temp_id' class='btn btn-danger btn-sm' id='returikanmati'>Retur</button>";

    // $tglvaluta = justSetIsiContent($ie_master[9],$attribut);
    $show  .= "         
              <div class='row' style='margin-top:5px'>
                <div class='col-md-12' id=''>
                 $nobukti
                </div>
                
            </div>
              <div class='row'>
                <div class='col-md-12' id='fortglinvoice'>
                 $tglinvoice
                </div>
              </div>

             
              
            "; // end baris Ketiga
    //menampilkan pelanggan 
    //button iepelanggan

    $addPelanggan = "<div style='display:flex; flex-direction: row; '>
                        <button type='button' data-temp_id='$temp_id' id='addpelanggan' class='btn btn-sm btn-success' style='width:100%'> 
                        <i class='fa fa-search'></i>
                        <i class='fa fa-plus'></i>
                        P<u>e</u>langgan</button>
                    </div>";


    /*
                1. Plat
                2. Type Motor
                3. Nama
                4. Handphone
                5. Jenis Pelanggan
                6. Mekanik
                */

    // $show          .= " 
    //                     <div class='row' style='margin-top:5px'>
    //                         <div class='col-md-12'>
    //                           $addPelanggan
    //                         </div>
    //                     </div>

    //                      <div class='row' style='margin-top:5px'>
    //                       <div class='col-md-12'>
    //                        $pelanggan
    //                       </div>
    //                     </div>
    //                     <div class='row' style='margin-top:5px'>
    //                         <div class='col-md-12' id='forjenispel'>
    //                         $jenispelanggan
    //                         </div>
    //                     </div>";



    $ytplat          = $ketentuan_input["ytplat"];
    $yttypemotor     = $ketentuan_input["yttypemotor"];
    $yttampilnama    = $ketentuan_input["yttampilnama"];
    $ythandphone     = $ketentuan_input["ythandphone"];
    $ytinputjenispelanggan = $ketentuan_input["ytinputjenispelanggan"];
    $ytmekanik       = $ketentuan_input["ytmekanik"];

    $plat            = justSetIsiContent($ie_master[22], $attribut);
    $typemotor       = justSetIsiContent($ie_master[23], $attribut);
    $nama            = justSetIsiContent($ie_master[24], $attribut);
    $handphone       = justSetIsiContent($ie_master[25], $attribut);
    $mekanik         = justSetIsiContent($ie_master[26], $attribut);

    $show .= "<div class='row' style='margin-top:5px'>
                    <div class='col-md-12' id='forjenispel'>
                    $ket
                    </div>
                </div>";









    $show          .= "
                                <div class='row'>
                                    <div class='col-md-12'>
                                        $status
                                    </div>
                                </div>
                                <div class='row' style='margin-top:5px'>
                                    <div class='col-md-12'>
                                        $btnaddnew
                                        $btnretur
                                    
                                    </div>
                                </div>
                           
        "; // end baris pertama




    $tglinvoice = justSetIsiContent($ie_master[1], $attribut);

    $show  .= "</div>"; //end card-block
    $show  .= "</div>"; //end card

    $show  .= "</div>"; //end col-md-4

    $show  .= "<div class='col-md-8'>"; //start tabel

    $show  .= "<div class='card card-outline-warning bg-white'>"; //card
    $show  .= "<div class='card-block'>"; //card-block

    $show  .= "<div class='row'>";
    $show  .= "<div class='col-md-5'>";

    $grandakhir = dbtoval($tabelmaster, "grandakhir", $id_item, "formatmoney");
    $grandakhirnilai = dbtoval($tabelmaster, "grandakhir", $id_item, "");
    $terbilang = ucwords(strtolower(terbilang($grandakhirnilai))); // terbilang($grandakhirnilai);
    $show .= "<div class='card text-right bg-gradient-green'>
                    <div class='card-block' style='padding:10px!important;margin-bottom:-5px'>
                        <h1 style='' class=' text-white' style='margin-bottom:-12px!important' id='nominaltotal'>$grandakhir</h1>
                    </div>
                    <div style='font-size:12px' class='card-footer text-white bg-orange' id='idterbilang'>
							$terbilang
						</div>
                </div>";

    $show  .= "</div>";
    $show  .= "<div class='col-md-7'>";

    if (COMPANY_ID == "BLESSCAFE") {
        $addbarang = " <u>C</u>AFE";
        $idbarang  = "addDetailJual";
    } else {
        $addbarang = "(ALT+C) BARANG";
        $idbarang = "adddetail";
    }

    $ytmultisatuan = $ketentuan_input["ytmultisatuan"];
    $ytjasa = $ketentuan_input["ytjasa"];
    $ytpaket = $ketentuan_input["ytpaket"];


    $btnpaket       = ($ytpaket == "Y") ? "<button style='margin-top:5px' data-ytpaket='Y' data-idpaket='' data-iddetailpaket='' data-jenisitem='paket'  $addDetDis 
                       type='button' data-jenis='paket'   data-action='$action' data-temp_id='$temp_id' id='addpaket' class='btn btn-warning btn-md addDetailJual'>
                       <i class='fa fa-plus-circle'></i> <u>P</u>AKET</button>" : "";
    if (COMPANY_ID == "BLESSCAFE") {
        $textjasa = "<u>R</u>OOM";
    } else {
        $textjasa = "<u>J</u>ASA";
    }

    $btnroom        = ($ytjasa == "Y") ? "<button style='margin-top:5px' data-ytpaket='T' data-idpaket='' data-iddetailpaket='' data-jenisitem='room'  $addDetDis 
                       type='button' data-jenis='room'    data-action='$action' data-temp_id='$temp_id' id='addroom' class='btn btn-danger btn-md addDetailJual'>
                       <i class='fa fa-plus-circle'></i> $textjasa</button>" : "";



    if ($ytmultisatuan == "Y") {
        $btnbarang = "<button style='margin-top:5px' data-ytpaket='T' data-idpaket='' data-iddetailpaket='' data-jenisitem='barang'  $addDetDis type='button' data-jenis='barang'    
                      data-action='$action' data-temp_id='$temp_id' id='adddetail' class='btn btn-info btn-md'><i class='fa fa-plus-circle'></i> $addbarang</button>";
    } else {
        $btnbarang = "<button style='margin-top:5px' data-ytpaket='T' data-idpaket='' data-iddetailpaket='' data-jenisitem='barang'  $addDetDis type='button' data-jenis='barang'    
                      data-action='$action' data-temp_id='$temp_id' id='addcafe' class='btn btn-info btn-md addDetailJual'><i class='fa fa-plus-circle'></i> $addbarang</button> <small>Test 1</small>";
    }

    $btnkitchen     = (COMPANY_ID == "BLESSCAFE") ? "<button style='margin-top:5px' data-ytpaket='T' data-idpaket='' data-iddetailpaket='' data-jenisitem='kitchen' $addDetDis 
                       type='button' data-jenis='kitchen' data-action='$action' data-temp_id='$temp_id' id='addkitchen' class='btn btn-success btn-md addDetailJual' >
                       <i class='fa fa-plus-circle'></i> <u>K</u>ITCHEN</button>" : "";
    $btnlc          = (COMPANY_ID == "BLESSCAFE") ? "<button style='margin-top:5px' data-ytpaket='T' data-idpaket='' data-iddetailpaket='' data-jenisitem='lc'  $addDetDis 
                       type='button' data-jenis='lc'      data-action='$action' data-temp_id='$temp_id' id='addlc' class='btn btn-info btn-md addDetailJual'>
                       <i class='fa fa-plus-circle'></i> <u>L</u>C</button>" : "";

    if ($ytthermal == "Y") {
        $btncetak   = " <div class='btn-group'>
                    <button  type='button' data-temp_id='$temp_id' id='cetakthermal' class='btn btn-default btn-xs'><i class='fa fa-print'></i> PRINTER :  </button>
                    <button  $printDis type='button' data-temp_id='$temp_id' class='btn btn-warning btn-xs cetaknota'><i class='fa fa-print'></i> INK</button>
                    <button  $printDis type='button' data-temp_id='$temp_id' class='btn btn-success btn-xs cetaksj'><i class='fa fa-print'></i> SJ</button>
                    </div>
                    ";
    } else {
        $btncetak   = "<div class='btn-group'>
                                        <button style='margin-top:5px;margin-left:30px' $printDis type='button' data-temp_id='$temp_id' class='btn btn-info btn-md cetaknota'> [F8] <i class='fa fa-print'></i></button>
                                        <button  $printDis type='button' data-temp_id='$temp_id' class='btn btn-success btn-xs cetaksj'><i class='fa fa-print'></i> SJ</button>
                                        </div>";
    }

    // $btnprintstatus = "<button style='margin-top:5px;margin-left:50px' type='button' data-jenis=''   class='btn btn-info btn-md'></i> PRINTER STATUS : </button>";


    $btnfull   = "<div style='top:0px;right:0px;'>
                   <button style='margin-right:-100px' type='button' data-temp_id='' 
                    class='btn btn-danger btn-xs pull-right' id='fullscreen'>[F11] <i class='fa fa-expand'></i>
                   </button>
                  </div> ";

    $inputbayar        = justSetIsiContent($ie_master[18], $attribut);
    $kembalian         = justSetIsiContent($ie_master[19], $attribut);



    $show  .= "         
                <div class='row' style='margin-left:5px;'>
                
                 <div class='text-left'>
                        $btnbarang
                        $btnroom
                        $btnkitchen
                        $btnlc
                        $btnpaket
                        
                    </div>
                    
             
            </div>
            <div class='row'>";
    $show .= " <div class='col-md-12'>
                <div style='margin-top:10px' class='input-group' id=''>
                    <input id='inputqr' placeholder='Barcode (Alt+Q)' type='text' class='form-control'>
                   
                    <div class='input-group-addon'>
                       $btncetak
                    </div>
                   <!-- <div class='input-group-addon'>
                        <i class='fa fa-search'></i>
                    </div>
                    <div class='input-group-addon'>
                        <i class='fa fa-camera'></i>
                    </div> -->
                
                </div>

            </div>";

    $show .= " </div>  
            "; // end baris Keempat  

    $show  .= "</div>";

    $show  .= "</div>";
    $show  .= "<div class='row'>";
    $show  .= "<div class='col-md-12 table-responsive'>";

    $arrtotal = [];

    if ($tabelinfo == "pluspajak") {
        $show   .= tabeldetailpajakpenjualanjasa($tampilkolom, $idtabel);
    } else {
        $show   .= tabeldetail2($tampilkolom, $idtabel, $arrtotal);
    }


    $total             = justSetIsiContent($ie_master[11], $attribut);
    $potonganpenjualan = justSetIsiContent($ie_master[10], $attribut);
    $dpp               = justSetIsiContent($ie_master[12], $attribut);
    $pajak             = justSetIsiContent($ie_master[16], $attribut);

    $ongkoskirim       = justSetIsiContent($ie_master[13], $attribut);

    $grandakhir        = justSetIsiContent($ie_master[14], $attribut);

    $service_charge    = justSetIsiContent($ie_master[17], $attribut);
    $jasaorang         = justSetIsiContent($ie_master[20], $attribut);
    $ongkospotong         = justSetIsiContent($ie_master[21], $attribut);


    //Ketentuan Input 



    $tampilongkir = ($adaongkir == "Y") ? "" : "style='display:none'";
    $tampilongkospotong = ($adaongkospotong == "Y") ? "" : "style='display:none'";
    $tampilpot    = ($adapotongan == "Y") ? "" : "style='display:none'";
    $tampilsc     = ($adaservice_charge == "Y") ? "" : "style='display:none'";
    $tampillc     = (COMPANY_ID == "BLESSCAFE") ? "" : "style='display:none'";


    $show  .= "</div>";

    // $show  .= "<div class='col-md-3'>";
    // $show  .= "<div style='padding:10px' class='card card-outline-success bg-white'>"; //card

    // $show  .= " <div class='row'>
    //               <div class='col-md-12' id='fortglinvoice'>
    //                 $kasir
    //               </div>
    //             </div>";
    // $show  .= "<div class='row'>
    //            <div class='col-md-12'>
    //              $total
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampilpot>
    //            <div class='col-md-12'>
    //              $potonganpenjualan
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampilpot>
    //            <div class='col-md-12'>
    //              $dpp
    //            </div>
    //            </div>";
    // $show  .= "<div class='row' $tampilsc>
    //            <div class='col-md-12'>
    //              $service_charge
    //            </div>
    //            </div>";
    // $show  .= "<div class='row'>
    //            <div class='col-md-12'>
    //              $pajak
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampilongkir>
    //            <div class='col-md-12'>
    //              $ongkoskirim
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampilongkospotong>
    //            <div class='col-md-12'>
    //              $ongkospotong
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampillc>
    //            <div class='col-md-12'>
    //              $jasaorang
    //            </div>
    //            </div>";             

    // $show  .= "<div class='row'>
    //            <div class='col-md-12'>
    //              $grandakhir
    //            </div>
    //            </div>";

    // $show  .= "<div class='row'>
    //               <div class='col-md-12'>
    //                 $inputbayar
    //               </div>
    //               </div>";
    // $show  .= "<div class='row'>
    //               <div class='col-md-12'>
    //                 $kembalian
    //               </div>
    //               </div>";


    // $btnsimpan  = "<button   $addDis type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'> [F2] <i class='fa fa-save'></i></button>";
    // $btnposting = "<button  $addDetDis type='submit' id='posting' data-xray='posting' class='btn btn-danger btn-md'> [F4] Post</button>";

    // $showbutton = "         
    //                 <div class='row text-center' style='margin-left:5px;margin-top:10px'>
    //                     <div class='btn-group'>
    //                         $btnsimpan
    //                         $btnposting

    //                     </div>
    //                 </div>

    //             "; // end baris Keempat           

    // $show  .= "<div class='row'>
    //            <div class='col-md-12'>
    //              $showbutton
    //            </div>
    //            </div>";


    // $show  .= "</div>"; //card
    // $show  .= "</div>";

    $show  .= "</div>";



    // disni tabel 



    $show  .= "</div>"; //end card-block
    $show  .= "</div>"; //end card 

    $show  .= "</div>"; //disini end tabel

    $show  .= "<div class='col-md-2'>"; //start panel right
    $show  .= "<div class='row'>";
    $show  .= "<div class='col-md-12'>";
    $show  .= "<div style='padding:10px' class='card card-outline-success bg-white'>"; //card

    // $show  .= "         
    //            <div class='row'>
    //            <div class='col-md-12'>
    //              $carabayar
    //             </div>

    //           </div>
    //            <div class='row' style='margin-top:5px'>
    //             <div class='col-md-12' id='foredc'>
    //              $edc
    //             </div>
    //           </div>
    //       "; // end baris Kedua

    // $show  .= "         
    //             <div class='row' style='margin-top:5px'>
    //             <div class='col-md-12'>
    //                 $ytppn
    //             </div>

    //             </div>

    //         "; // end baris Kedua



    $show  .= " <div class='row'>
                  <div class='col-md-12' id='fortglinvoice'>
                    $kasir
                  </div>
                </div>";
    // $show  .= "<div class='row'>
    //            <div class='col-md-12'>
    //              $total
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampilpot>
    //            <div class='col-md-12'>
    //              $potonganpenjualan
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampilpot>
    //            <div class='col-md-12'>
    //              $dpp
    //            </div>
    //            </div>";
    // $show  .= "<div class='row' $tampilsc>
    //            <div class='col-md-12'>
    //              $service_charge
    //            </div>
    //            </div>";
    // $show  .= "<div class='row'>
    //            <div class='col-md-12'>
    //              $pajak
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampilongkir>
    //            <div class='col-md-12'>
    //              $ongkoskirim
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampilongkospotong>
    //            <div class='col-md-12'>
    //              $ongkospotong
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampillc>
    //            <div class='col-md-12'>
    //              $jasaorang
    //            </div>
    //            </div>";             

    $show  .= "<div class='row'>
               <div class='col-md-12'>
                 $grandakhir
               </div>
               </div>";

    // $show  .= "<div class='row'>
    //               <div class='col-md-12'>
    //                 $inputbayar
    //               </div>
    //               </div>";
    // $show  .= "<div class='row'>
    //               <div class='col-md-12'>
    //                 $kembalian
    //               </div>
    //               </div>";


    $btnsimpan  = "<button   $addDis type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'> [F2] <i class='fa fa-save'></i></button>";
    $btnposting = "<button  $addDetDis type='submit' id='posting' data-xray='posting' class='btn btn-danger btn-md'> [F4] Post</button>";

    $showbutton = "         
                    <div class='row text-center' style='margin-left:5px;margin-top:10px'>
                        <div class='btn-group'>
                            $btnsimpan
                            $btnposting
                           
                        </div>
                    </div>
                    
                "; // end baris Keempat           

    $show  .= "<div class='row'>
               <div class='col-md-12'>
                 $showbutton
               </div>
               </div>";


    $show  .= "</div>"; //card
    $show  .= "</div>";
    $show  .= "</div>";
    $show  .= "</div>"; //disini end panel right


    $show  .= "</div>";


    // dibawah old
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";



    //  $show  .= "<label style='display:none' id='totalX' name='totalX' >$total</label>";
    /* $show  .= "<input type='text' id='pajak' name='pajak' value='$pajak'>";
    */

    //isi master
    // $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");


    // $show  .= "</div>";
    $show  .= form_close(); //tetap dipakai




    return $show;
}

function iepindahstok($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c           = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    $divisi      = $c["name"];

    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();

    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show = "";
    $show   .= form_open('', $attr); //tetap dipakai

    $attribut = array("master_tabel" => $tabelmaster, "id_item" => $id_item, "action" => $action);
    $show  .= "<div id='divtrans' class='row' style='margin-left:20px'>";
    $show  .= "<div class='col-md-2'>";
    $show  .= "<div class='card card-outline-warning bg-white'>"; //card
    $show  .= "<div class='card-block'>"; //card-block

    $yAdd = $master["yAdd"];
    $yEdit = $master["yEdit"];
    $yDelete = $master["yDelete"];
    $yPrint = $master["yPrint"];
    $statusadddetail = $master["statusadddetail"];
    $status = $master["status"];


    $addDis = ($yAdd == "Y" && $status == "O") ? "" : "disabled";
    $addDetDis = ($yAdd == "Y" && $statusadddetail == "Y") ? "" : "disabled";
    $editDis = ($yEdit == "Y" && $status == "O") ? "" : "disabled";
    $deleteDis = ($yDelete == "Y" && $status == "O") ? "" : "disabled";
    $printDis = $yPrint == "Y" ? "" : "disabled";

    $ketentuan_input = getKetentuanInput();

    $ytthermal = $ketentuan_input["ytthermal"];
    $ytmultisatuan = $ketentuan_input["ytmultisatuan"];
    $status         = justSetIsiContent($ie_master[6], $attribut);
    $jenispelanggan = justSetIsiContent($ie_master[8], $attribut);
    $ket            = justSetIsiContent($ie_master[3], $attribut);
    $outlet         = justSetIsiContent($ie_master[27], $attribut);

    $nobukti    = justSetIsiContent($ie_master[0], $attribut);
    $tglinvoice = justSetIsiContent($ie_master[1], $attribut);
    $kasir      = justSetIsiContent($ie_master[15], $attribut);

    $statusinput = $master["status"];
    $returaction = ($statusinput == "C") ? "" : "disabled";

    $btnaddnew  = "<button  $returaction  id='addjualkeoutlet' type='button' class='btn btn-success btn-sm'> F9 New</button>";
    // $btnretur   = "<button  $returaction type='button' data-temp_id='$temp_id' class='btn btn-danger btn-sm' id='returjualbarangjasa'>Retur</button>";

    // $tglvaluta = justSetIsiContent($ie_master[9],$attribut);
    $show  .= "         
              <div class='row' style='margin-top:5px'>
                <div class='col-md-12' id=''>
                 $nobukti
                </div>
                
            </div>
              <div class='row'>
                <div class='col-md-12' id='fortglinvoice'>
                 $tglinvoice
                </div>
              </div>
            ";
    $show          .= " 
                        
                        
                            <div class='row' style='margin-top:5px'>
                            <div class='col-md-12'>
                            $outlet
                            </div>
                        </div>

                        <div class='row' style='margin-top:5px'>
                                        <div class='col-md-12' id='forjenispel'>
                                        $jenispelanggan
                                        </div>
                                    </div>
                        ";

    $show .= "<div class='row' style='margin-top:5px'>
                    <div class='col-md-12' id='forjenispel'>
                    $ket
                    </div>
                </div>";

    $show          .= "
                                <div class='row'>
                                    <div class='col-md-12'>
                                        $status
                                    </div>
                                </div>
                                <div class='row' style='margin-top:5px'>
                                    <div class='col-md-12'>
                                        $btnaddnew
                                    
                                    </div>
                                </div>
                           
        "; // end baris pertama
    $tglinvoice = justSetIsiContent($ie_master[1], $attribut);

    $show  .= "</div>"; //end card-block
    $show  .= "</div>"; //end card

    $show  .= "</div>"; //end col-md-4

    $show  .= "<div class='col-md-8'>"; //start tabel

    $show  .= "<div class='card card-outline-warning bg-white'>"; //card
    $show  .= "<div class='card-block'>"; //card-block

    $show  .= "<div class='row'>";
    $show  .= "<div class='col-md-5'>";

    $grandakhir = dbtoval($tabelmaster, "grandakhir", $id_item, "formatmoney");
    $grandakhirnilai = dbtoval($tabelmaster, "grandakhir", $id_item, "");
    $terbilang = ucwords(strtolower(terbilang($grandakhirnilai))); // terbilang($grandakhirnilai);
    $show .= "<div class='card text-right bg-gradient-green'>
                    <div class='card-block' style='padding:10px!important;margin-bottom:-5px'>
                        <h1 style='' class=' text-white' style='margin-bottom:-12px!important' id='nominaltotal'>$grandakhir</h1>
                    </div>
                    <div style='font-size:12px' class='card-footer text-white bg-orange' id='idterbilang'>
							$terbilang
						</div>
                </div>";

    $show  .= "</div>";
    $show  .= "<div class='col-md-7'>";

    $addbarang = "(ALT+C) BARANG";
    $ytmultisatuan = $ketentuan_input["ytmultisatuan"];

    if ($ytmultisatuan == "Y") {
        $btnbarang = "<button style='margin-top:5px' data-ytpaket='T' data-idpaket='' data-iddetailpaket='' data-jenisitem='barang'  $addDetDis type='button' data-jenis='barang'    
                      data-action='$action' data-temp_id='$temp_id' id='adddetail' class='btn btn-info btn-md'><i class='fa fa-plus-circle'></i> $addbarang</button>";
    } else {
        $btnbarang = "<button style='margin-top:5px' data-ytpaket='T' data-idpaket='' data-iddetailpaket='' data-jenisitem='barang'  $addDetDis type='button' data-jenis='barang'    
                      data-action='$action' data-temp_id='$temp_id' id='addcafe' class='btn btn-info btn-md addDetailJual'><i class='fa fa-plus-circle'></i> $addbarang</button>";
    }

    if ($ytthermal == "Y") {
        $btncetak   = " <div class='btn-group'>
                        <button  type='button' data-temp_id='$temp_id' id='cetakthermal' class='btn btn-default btn-xs'><i class='fa fa-print'></i> PRINTER :  </button>
                        <button  $printDis type='button' data-temp_id='$temp_id' class='btn btn-warning btn-xs cetaknota'><i class='fa fa-print'></i> INK</button>
                        <button  $printDis type='button' data-temp_id='$temp_id' class='btn btn-success btn-xs cetaksj'><i class='fa fa-print'></i> SJ</button>
                        </div>
                      ";
    } else {
        $btncetak   = "<div class='btn-group'>
                        <button style='margin-top:5px;margin-left:30px' $printDis type='button' data-temp_id='$temp_id' class='btn btn-info btn-md cetaknota'> [F8] <i class='fa fa-print'></i></button>
                        <button  $printDis type='button' data-temp_id='$temp_id' class='btn btn-success btn-xs cetaksj'><i class='fa fa-print'></i> SJ</button>
                        </div>";
    }

    $show  .= "         
                <div class='row' style='margin-left:5px;'>
                
                 <div class='text-left'>
                        $btnbarang
                    </div>
            </div>
             <div class='row'>";
    $show .= " <div class='col-md-12'>
                <div style='margin-top:10px' class='input-group' id=''>
                    <input id='inputqr' placeholder='Barcode (Alt+Q)' type='text' class='form-control'>
                   
                    <div class='input-group-addon'>
                       $btncetak
                    </div>
                 
                
                </div>

            </div>";

    $show .= " </div>  
            "; // end baris Keempat  

    $show  .= "</div>";

    $show  .= "</div>";
    $show  .= "<div class='row'>";
    $show  .= "<div class='col-md-12 table-responsive'>";

    $arrtotal = [];

    if ($tabelinfo == "pluspajak") {
        $show   .= tabeldetailpajakpenjualanjasa($tampilkolom, $idtabel);
    } else {
        $show   .= tabeldetail2($tampilkolom, $idtabel, $arrtotal);
    }

    $grandakhir        = justSetIsiContent($ie_master[14], $attribut);
    $show  .= "</div>";
    $show  .= "</div>";
    $show  .= "</div>"; //end card-block
    $show  .= "</div>"; //end card 

    $show  .= "</div>"; //disini end tabel

    $show  .= "<div class='col-md-2'>"; //start panel right
    $show  .= "<div class='row'>";
    $show  .= "<div class='col-md-12'>";
    $show  .= "<div style='padding:10px' class='card card-outline-success bg-white'>"; //card

    $show  .= " <div class='row'>
                  <div class='col-md-12' id='fortglinvoice'>
                    $kasir
                  </div>
                </div>";
    $show  .= "<div class='row'>
               <div class='col-md-12'>
                 $grandakhir
               </div>
               </div>";

    $btnsimpan  = "<button   $addDis type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'> [F2] <i class='fa fa-save'></i></button>";
    $btnposting = "<button  $addDetDis type='submit' id='posting' data-xray='posting' class='btn btn-danger btn-md'> [F4] Post</button>";

    $showbutton = "         
                    <div class='row text-center' style='margin-left:5px;margin-top:10px'>
                        <div class='btn-group'>
                            $btnsimpan
                            $btnposting
                        </div>
                    </div>
                    
                "; // end baris Keempat           

    $show  .= "<div class='row'>
               <div class='col-md-12'>
                 $showbutton
               </div>
               </div>";

    $show  .= "</div>"; //card
    $show  .= "</div>";
    $show  .= "</div>";
    $show  .= "</div>"; //disini end panel right

    $show  .= "</div>";

    // dibawah old
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";

    $show  .= form_close(); //tetap dipakai
    return $show;
}

function iepindahoutlet($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c           = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    $divisi      = $c["name"];

    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();

    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show = "";
    $show   .= form_open('', $attr); //tetap dipakai

    $attribut = array("master_tabel" => $tabelmaster, "id_item" => $id_item, "action" => $action);
    $show  .= "<div id='divtrans' class='row' style='margin-left:20px'>";
    $show  .= "<div class='col-md-2'>";
    $show  .= "<div class='card card-outline-warning bg-white'>"; //card
    $show  .= "<div class='card-block'>"; //card-block

    $yAdd = $master["yAdd"];
    $yEdit = $master["yEdit"];
    $yDelete = $master["yDelete"];
    $yPrint = $master["yPrint"];
    $statusadddetail = $master["statusadddetail"];
    $status = $master["status"];


    $addDis = ($yAdd == "Y" && $status == "O") ? "" : "disabled";
    $addDetDis = ($yAdd == "Y" && $statusadddetail == "Y") ? "" : "disabled";
    $editDis = ($yEdit == "Y" && $status == "O") ? "" : "disabled";
    $deleteDis = ($yDelete == "Y" && $status == "O") ? "" : "disabled";
    $printDis = $yPrint == "Y" ? "" : "disabled";

    $ketentuan_input = getKetentuanInput();

    $ytthermal = $ketentuan_input["ytthermal"];
    $ytmultisatuan = $ketentuan_input["ytmultisatuan"];
    $status         = justSetIsiContent($ie_master[6], $attribut);
    $jenispelanggan = justSetIsiContent($ie_master[8], $attribut);
    $ket            = justSetIsiContent($ie_master[3], $attribut);
    $outlet         = justSetIsiContent($ie_master[27], $attribut);

    $nobukti    = justSetIsiContent($ie_master[0], $attribut);
    $tglinvoice = justSetIsiContent($ie_master[1], $attribut);
    $kasir      = justSetIsiContent($ie_master[15], $attribut);

    $statusinput = $master["status"];
    $returaction = ($statusinput == "C") ? "" : "disabled";

    $btnaddnew  = "<button  $returaction  id='addjualkeoutlet' type='button' class='btn btn-success btn-sm'> F9 New</button>";
    // $btnretur   = "<button  $returaction type='button' data-temp_id='$temp_id' class='btn btn-danger btn-sm' id='returjualbarangjasa'>Retur</button>";

    // $tglvaluta = justSetIsiContent($ie_master[9],$attribut);
    $show  .= "         
              <div class='row' style='margin-top:5px'>
                <div class='col-md-12' id=''>
                 $nobukti
                </div>
                
            </div>
              <div class='row'>
                <div class='col-md-12' id='fortglinvoice'>
                 $tglinvoice
                </div>
              </div>
            ";
    $show          .= " 
                        
                            <div class='row' style='margin-top:5px'>
                            <div class='col-md-12'>
                            $outlet
                            </div>
                        </div>
                        
                        ";

    $show .= "<div class='row' style='margin-top:5px'>
                    <div class='col-md-12' id='forjenispel'>
                    $ket
                    </div>
                </div>";

    $show          .= "
                                <div class='row'>
                                    <div class='col-md-12'>
                                        $status
                                    </div>
                                </div>
                                <div class='row' style='margin-top:5px'>
                                    <div class='col-md-12'>
                                        $btnaddnew
                                    
                                    </div>
                                </div>
                           
        "; // end baris pertama
    $tglinvoice = justSetIsiContent($ie_master[1], $attribut);

    $show  .= "</div>"; //end card-block
    $show  .= "</div>"; //end card

    $show  .= "</div>"; //end col-md-4

    $show  .= "<div class='col-md-8'>"; //start tabel

    $show  .= "<div class='card card-outline-warning bg-white'>"; //card
    $show  .= "<div class='card-block'>"; //card-block

    $show  .= "<div class='row'>";
    $show  .= "<div class='col-md-5'>";

    $grandakhir = dbtoval($tabelmaster, "grandakhir", $id_item, "formatmoney");
    $grandakhirnilai = dbtoval($tabelmaster, "grandakhir", $id_item, "");
    $terbilang = ucwords(strtolower(terbilang($grandakhirnilai))); // terbilang($grandakhirnilai);
    $show .= "<div class='card text-right bg-gradient-green'>
                    <div class='card-block' style='padding:10px!important;margin-bottom:-5px'>
                        <h1 style='' class=' text-white' style='margin-bottom:-12px!important' id='nominaltotal'>$grandakhir</h1>
                    </div>
                    <div style='font-size:12px' class='card-footer text-white bg-orange' id='idterbilang'>
							$terbilang
						</div>
                </div>";

    $show  .= "</div>";
    $show  .= "<div class='col-md-7'>";

    $addbarang = "(ALT+C) BARANG";
    $ytmultisatuan = $ketentuan_input["ytmultisatuan"];

    if ($ytmultisatuan == "Y") {
        $btnbarang = "<button style='margin-top:5px' data-ytpaket='T' data-idpaket='' data-iddetailpaket='' data-jenisitem='barang'  $addDetDis type='button' data-jenis='barang'    
                      data-action='$action' data-temp_id='$temp_id' id='adddetail' class='btn btn-info btn-md'><i class='fa fa-plus-circle'></i> $addbarang</button>";
    } else {
        $btnbarang = "<button style='margin-top:5px' data-ytpaket='T' data-idpaket='' data-iddetailpaket='' data-jenisitem='barang'  $addDetDis type='button' data-jenis='barang'    
                      data-action='$action' data-temp_id='$temp_id' id='addcafe' class='btn btn-info btn-md addDetailJual'><i class='fa fa-plus-circle'></i> $addbarang</button>";
    }

    if ($ytthermal == "Y") {
        $btncetak   = " <div class='btn-group'>
                        <button  type='button' data-temp_id='$temp_id' id='cetakthermal' class='btn btn-default btn-xs'><i class='fa fa-print'></i> PRINTER :  </button>
                        <button  $printDis type='button' data-temp_id='$temp_id' class='btn btn-warning btn-xs cetaknota'><i class='fa fa-print'></i> INK</button>
                        <button  $printDis type='button' data-temp_id='$temp_id' class='btn btn-success btn-xs cetaksj'><i class='fa fa-print'></i> SJ</button>
                        </div>
                      ";
    } else {
        $btncetak   = "<div class='btn-group'>
                        <button style='margin-top:5px;margin-left:30px' $printDis type='button' data-temp_id='$temp_id' class='btn btn-info btn-md cetaknota'> [F8] <i class='fa fa-print'></i></button>
                        <button  $printDis type='button' data-temp_id='$temp_id' class='btn btn-success btn-xs cetaksj'><i class='fa fa-print'></i> SJ</button>
                        </div>";
    }

    $show  .= "         
                <div class='row' style='margin-left:5px;'>
                
                 <div class='text-left'>
                        $btnbarang
                    </div>
            </div>
             <div class='row'>";
    $show .= " <div class='col-md-12'>
                <div style='margin-top:10px' class='input-group' id=''>
                    <input id='inputqr' placeholder='Barcode (Alt+Q)' type='text' class='form-control'>
                   
                    <div class='input-group-addon'>
                       $btncetak
                    </div>
                 
                
                </div>

            </div>";

    $show .= " </div>  
            "; // end baris Keempat  

    $show  .= "</div>";

    $show  .= "</div>";
    $show  .= "<div class='row'>";
    $show  .= "<div class='col-md-12 table-responsive'>";

    $arrtotal = [];

    if ($tabelinfo == "pluspajak") {
        $show   .= tabeldetailpajakpenjualanjasa($tampilkolom, $idtabel);
    } else {
        $show   .= tabeldetail2($tampilkolom, $idtabel, $arrtotal);
    }

    $grandakhir        = justSetIsiContent($ie_master[14], $attribut);
    $show  .= "</div>";
    $show  .= "</div>";
    $show  .= "</div>"; //end card-block
    $show  .= "</div>"; //end card 

    $show  .= "</div>"; //disini end tabel

    $show  .= "<div class='col-md-2'>"; //start panel right
    $show  .= "<div class='row'>";
    $show  .= "<div class='col-md-12'>";
    $show  .= "<div style='padding:10px' class='card card-outline-success bg-white'>"; //card

    $show  .= " <div class='row'>
                  <div class='col-md-12' id='fortglinvoice'>
                    $kasir
                  </div>
                </div>";
    $show  .= "<div class='row'>
               <div class='col-md-12'>
                 $grandakhir
               </div>
               </div>";

    $btnsimpan  = "<button   $addDis type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'> [F2] <i class='fa fa-save'></i></button>";
    $btnposting = "<button  $addDetDis type='submit' id='posting' data-xray='posting' class='btn btn-danger btn-md'> [F4] Post</button>";

    $showbutton = "         
                    <div class='row text-center' style='margin-left:5px;margin-top:10px'>
                        <div class='btn-group'>
                            $btnsimpan
                            $btnposting
                        </div>
                    </div>
                    
                "; // end baris Keempat           

    $show  .= "<div class='row'>
               <div class='col-md-12'>
                 $showbutton
               </div>
               </div>";

    $show  .= "</div>"; //card
    $show  .= "</div>";
    $show  .= "</div>";
    $show  .= "</div>"; //disini end panel right

    $show  .= "</div>";

    // dibawah old
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";

    $show  .= form_close(); //tetap dipakai
    return $show;
}



function ieambilkolam($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo, $jenisinput)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c           = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    $divisi      = $c["name"];

    $cek = $CI->db->query("select * from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 
    $ada = $cek->num_rows();

    if ($ada == 0) {
        $id_item = "";
        $temp_idtransaksi = 0;
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
        $temp_idproduksi = $dd["temp_idproduksi"];
    }

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");

    $show = "";
    $base_url = base_url();

    $show   .= form_open('', $attr); //tetap dipakai

    $attribut = array("master_tabel" => $tabelmaster, "id_item" => $id_item, "action" => $action);
    $show  .= "<div id='divtrans' class='row' style='margin-left:20px'>";
    $show  .= "<div class='col-md-3'>";
    $show  .= "<div class='card card-outline-warning bg-white'>"; //card
    $show  .= "<div class='card-block'>"; //card-block

    $yAdd = $master["yAdd"];
    $yEdit = $master["yEdit"];
    $yDelete = $master["yDelete"];
    $yPrint = $master["yPrint"];
    $statusadddetail = $master["statusadddetail"];
    $status = $master["status"];


    $addDis = ($yAdd == "Y" && $status == "O") ? "" : "disabled";
    $addDetDis = ($yAdd == "Y" && $statusadddetail == "Y") ? "" : "disabled";
    $editDis = ($yEdit == "Y" && $status == "O") ? "" : "disabled";
    $deleteDis = ($yDelete == "Y" && $status == "O") ? "" : "disabled";
    $printDis = $yPrint == "Y" ? "" : "disabled";

    //kolom Pelanggan

    $ketentuan_input = getKetentuanInput();

    $input_service_charge = $ketentuan_input["service_charge"];
    $adaongkir = $ketentuan_input["adaongkir"];
    $adaongkospotong = $ketentuan_input["ytongkospotong"];
    $adapotongan = $ketentuan_input["adapotongan"];
    $adaservice_charge = $ketentuan_input["adaservice_charge"];
    $ytthermal = $ketentuan_input["ytthermal"];

    $ytmultisatuan = "T"; //$ketentuan_input["ytmultisatuan"];

    $ytjasa = $ketentuan_input["ytjasa"];
    $ytpaket = $ketentuan_input["ytpaket"];


    $buktiproduksi  = justSetIsiContent($ie_master[27], $attribut);

    $iekolam = $ie_master[28];
    if ($temp_idproduksi != "") {
        $d = $CI->db->query("select * from t_produksi where temp_id=$temp_idproduksi")->row_array();
        $idkelompokkolam = $d["idkelompokkolam"];
        $iekolam["customquery"] = "select id,nama as text from m_kolam where isdeleted=0 and idkelompokkolam=$idkelompokkolam";
    } else {
        $iekolam["customquery"] = "select id,nama as text from m_kolam where isdeleted=3";
    }


    $kolam          = justSetIsiContent($iekolam, $attribut);

    $pelanggan      = justSetIsiContent($ie_master[2], $attribut);
    $jenispelanggan = justSetIsiContent($ie_master[8], $attribut);
    $ytppn          = justSetIsiContent($ie_master[5], $attribut);
    $status         = justSetIsiContent($ie_master[6], $attribut);
    $carabayar      = justSetIsiContent($ie_master[4], $attribut);
    $edc            = justSetIsiContent($ie_master[9], $attribut);
    $ket            = justSetIsiContent($ie_master[3], $attribut);


    $nobukti    = justSetIsiContent($ie_master[0], $attribut);
    $tglinvoice = justSetIsiContent($ie_master[1], $attribut);
    $kasir      = justSetIsiContent($ie_master[15], $attribut);

    $statusinput = $master["status"];
    $returaction = ($statusinput == "O") ? "disabled" : "";

    $btnaddnew  = "<button $returaction id='addinputpenjualan' type='button' class='btn btn-success btn-sm'> F9 New</button>";
    $btnretur   = "<button $returaction type='button' data-temp_id='$temp_id' class='btn btn-danger btn-sm' id='returambilpakan'>Retur</button>";

    // $tglvaluta = justSetIsiContent($ie_master[9],$attribut);
    if ($jenisinput == "PAKAN") {
        $judultext = "Ambil Pakan";
        $colorIdentity = "blue";
    } else {
        $colorIdentity = "red";
        $judultext = "Ambil Bibit";
    }
    $show  .= "         

    <h1 class='page-header'>$judultext </h1>
              <div class='row' style='margin-top:5px'>
                <div class='col-md-12' id=''>
                 $nobukti
                </div>
                
            </div>
              <div class='row'>
                <div class='col-md-12' id='fortglinvoice'>
                 $tglinvoice
                </div>
              </div>

             
              
            "; // end baris Ketiga






    // $show          .= " 


    //                      <div class='row' style='margin-top:5px'>
    //                       <div class='col-md-12'>
    //                        $buktiproduksi
    //                       </div>
    //                     </div>

    //                     <div class='row' style='margin-top:5px'>
    //                       <div class='col-md-12'>
    //                        $kolam
    //                       </div>
    //                     </div>

    //                     <div class='row' style='margin-top:5px'>
    //                         <div class='col-md-12' id='forjenispel'>
    //                         $jenispelanggan
    //                         </div>
    //                     </div>";
    $show          .= " 
                                   
                                    
                                     <div class='row' style='margin-top:5px'>
                                      <div class='col-md-12'>
                                       $buktiproduksi
                                      </div>
                                    </div>

                                   
                                    <div class='row' style='margin-top:5px'>
                                        <div class='col-md-12' id='forjenispel'>
                                        $jenispelanggan
                                        </div>
                                    </div>";



    $ytplat          = $ketentuan_input["ytplat"];
    $yttypemotor     = $ketentuan_input["yttypemotor"];
    $yttampilnama    = $ketentuan_input["yttampilnama"];
    $ythandphone     = $ketentuan_input["ythandphone"];
    $ytinputjenispelanggan = $ketentuan_input["ytinputjenispelanggan"];
    $ytmekanik       = $ketentuan_input["ytmekanik"];

    $plat            = justSetIsiContent($ie_master[22], $attribut);
    $typemotor       = justSetIsiContent($ie_master[23], $attribut);
    $nama            = justSetIsiContent($ie_master[24], $attribut);
    $handphone       = justSetIsiContent($ie_master[25], $attribut);
    $mekanik         = justSetIsiContent($ie_master[26], $attribut);

    if (COMPANY_ID != "BLESSCAFE" && COMPANY_ID != "MOTOPIT") {
        $show .= "<div class='row' style='margin-top:5px'>
                    <div class='col-md-12' id='forjenispel'>
                    $ket
                    </div>
                </div>";
    }


    if ($ytplat == "Y") {
        $show          .= " 
                                <div class='row' style='margin-top:5px'>
                                    <div class='col-md-12' id='forjenispel'>
                                    $plat
                                    </div>
                                </div>";
    }



    // if($yttampilnama=="Y"){
    //     $show          .= " 
    //                         <div class='row' style='margin-top:5px'>
    //                             <div class='col-md-12' id='forjenispel'>
    //                             $nama
    //                             </div>
    //                         </div>";
    // }

    // if($ythandphone=="Y"){
    //     $show          .= " 
    //                         <div class='row' style='margin-top:5px'>
    //                             <div class='col-md-12' id='forjenispel'>
    //                             $handphone
    //                             </div>
    //                         </div>";
    // }



    $show          .= "
                                <div class='row'>
                                    <div class='col-md-12'>
                                        $status
                                    </div>
                                </div>
                                <div class='row' style='margin-top:5px'>
                                    <div class='col-md-12'>
                                        $btnaddnew
                                        $btnretur
                                    
                                    </div>
                                </div>
                           
        "; // end baris pertama




    $tglinvoice = justSetIsiContent($ie_master[1], $attribut);

    $show  .= "</div>"; //end card-block
    $show  .= "</div>"; //end card

    $show  .= "</div>"; //end col-md-4

    $show  .= "<div class='col-md-7'>"; //start tabel

    $show  .= "<div class='card card-outline-warning bg-white'>"; //card
    $show  .= "<div class='card-block'>"; //card-block

    $show  .= "<div class='row'>";
    $show  .= "<div class='col-md-5'>";

    $grandakhir = dbtoval($tabelmaster, "grandakhir", $id_item, "formatmoney");
    $grandakhirnilai = dbtoval($tabelmaster, "grandakhir", $id_item, "");
    $terbilang = ucwords(strtolower(terbilang($grandakhirnilai))); // terbilang($grandakhirnilai);
    $show .= "<div class='card text-right bg-gradient-$colorIdentity'>
                    <div class='card-block' style='padding:10px!important;margin-bottom:-5px'>
                        <h1 style='' class=' text-white' style='margin-bottom:-12px!important' id='nominaltotal'>$grandakhir</h1>
                    </div>
                    <div style='font-size:12px' class='card-footer text-white bg-green' id='idterbilang'>
							$terbilang
						</div>
                </div>";

    $show  .= "</div>";
    $show  .= "<div class='col-md-7'>";

    if (COMPANY_ID == "BLESSCAFE") {
        $addbarang = " <u>C</u>AFE";
        $idbarang  = "addDetailJual";
    } else {
        $addbarang = "(ALT+C) BARANG";
        $idbarang = "adddetail";
    }

    // $ytmultisatuan = $ketentuan_input["ytmultisatuan"];
    // $ytjasa = $ketentuan_input["ytjasa"];
    // $ytpaket = $ketentuan_input["ytpaket"];


    $btnpaket       = ($ytpaket == "Y") ? "<button style='margin-top:5px' data-ytpaket='Y' data-idpaket='' data-iddetailpaket='' data-jenisitem='paket'  $addDetDis 
                       type='button' data-jenis='paket'   data-action='$action' data-temp_id='$temp_id' id='addpaket' class='btn btn-warning btn-md addDetailJual'>
                       <i class='fa fa-plus-circle'></i> <u>P</u>AKET</button>" : "";
    if (COMPANY_ID == "BLESSCAFE") {
        $textjasa = "<u>R</u>OOM";
    } else {
        $textjasa = "<u>J</u>ASA";
    }

    $btnroom        = ($ytjasa == "Y") ? "<button style='margin-top:5px' data-ytpaket='T' data-idpaket='' data-iddetailpaket='' data-jenisitem='room'  $addDetDis 
                       type='button' data-jenis='room'    data-action='$action' data-temp_id='$temp_id' id='addroom' class='btn btn-danger btn-md addDetailJual'>
                       <i class='fa fa-plus-circle'></i> $textjasa</button>" : "";



    if ($ytmultisatuan == "Y") {
        $btnbarang = "<button style='margin-top:5px' data-ytpaket='T' data-idpaket='' data-iddetailpaket='' data-jenisitem='barang'  $addDetDis type='button' data-jenis='barang'    
                      data-action='$action' data-temp_id='$temp_id' id='adddetail' class='btn btn-info btn-md'><i class='fa fa-plus-circle'></i> $addbarang</button>";
    } else {
        $btnbarang = "<button style='margin-top:5px' data-ytpaket='T' data-idpaket='' data-iddetailpaket='' data-jenisitem='barang'  $addDetDis type='button' data-jenis='barang'    
                      data-action='$action' data-temp_id='$temp_id' id='addcafe' class='btn btn-info btn-md addDetailJual'><i class='fa fa-plus-circle'></i> $addbarang</button><small style='margin-left:10px' class='f-s-12 text-danger'>#Pastikan Sudah Set Harga Jual Produksi</small>";
    }

    $btnkitchen     = (COMPANY_ID == "BLESSCAFE") ? "<button style='margin-top:5px' data-ytpaket='T' data-idpaket='' data-iddetailpaket='' data-jenisitem='kitchen' $addDetDis 
                       type='button' data-jenis='kitchen' data-action='$action' data-temp_id='$temp_id' id='addkitchen' class='btn btn-success btn-md addDetailJual' >
                       <i class='fa fa-plus-circle'></i> <u>K</u>ITCHEN</button>" : "";
    $btnlc          = (COMPANY_ID == "BLESSCAFE") ? "<button style='margin-top:5px' data-ytpaket='T' data-idpaket='' data-iddetailpaket='' data-jenisitem='lc'  $addDetDis 
                       type='button' data-jenis='lc'      data-action='$action' data-temp_id='$temp_id' id='addlc' class='btn btn-info btn-md addDetailJual'>
                       <i class='fa fa-plus-circle'></i> <u>L</u>C</button>" : "";

    if ($ytthermal == "Y") {
        $btncetak   = " <div class='btn-group'>
                    <button  type='button' data-temp_id='$temp_id' id='cetakthermal' class='btn btn-default btn-xs'><i class='fa fa-print'></i> PRINTER :  </button>
                    <button  $printDis type='button' data-temp_id='$temp_id' class='btn btn-warning btn-xs cetaknota'><i class='fa fa-print'></i> INK</button>
                    <button  $printDis type='button' data-temp_id='$temp_id' class='btn btn-success btn-xs cetaksj'><i class='fa fa-print'></i> SJ</button>
                    </div>
                    ";
    } else {
        $btncetak   = "<div class='btn-group'>
                                        <button style='margin-top:5px;margin-left:30px' $printDis type='button' data-temp_id='$temp_id' class='btn btn-info btn-md cetaknota'> [F8] <i class='fa fa-print'></i></button>
                                        <button  $printDis type='button' data-temp_id='$temp_id' class='btn btn-success btn-xs cetaksj'><i class='fa fa-print'></i> SJ</button>
                                        </div>";
    }

    // $btnprintstatus = "<button style='margin-top:5px;margin-left:50px' type='button' data-jenis=''   class='btn btn-info btn-md'></i> PRINTER STATUS : </button>";


    $btnfull   = "<div style='top:0px;right:0px;'>
                   <button style='margin-right:-100px' type='button' data-temp_id='' 
                    class='btn btn-danger btn-xs pull-right' id='fullscreen'>[F11] <i class='fa fa-expand'></i>
                   </button>
                  </div> ";

    $inputbayar        = justSetIsiContent($ie_master[18], $attribut);
    $kembalian         = justSetIsiContent($ie_master[19], $attribut);



    $show  .= "         
                <div class='row' style='margin-left:5px;'>
                
                 <div class='text-left'>
                        $btnbarang
                        $btnroom
                        $btnkitchen
                        $btnlc
                        $btnpaket
                        
                    </div>
                    
             
            </div>
            <div class='row'>";
    $show .= " <div class='col-md-12'>
                <div style='margin-top:10px' class='input-group' id=''>
                    <input id='inputqr' placeholder='Barcode (Alt+Q)' type='text' class='form-control'>
                   
                    <div class='input-group-addon'>
                       $btncetak
                    </div>
                   <!-- <div class='input-group-addon'>
                        <i class='fa fa-search'></i>
                    </div>
                    <div class='input-group-addon'>
                        <i class='fa fa-camera'></i>
                    </div> -->
                
                </div>

            </div>";

    $show .= " </div>  
            "; // end baris Keempat  

    $show  .= "</div>";

    $show  .= "</div>";
    $show  .= "<div class='row'>";
    $show  .= "<div class='col-md-12 table-responsive'>";

    $arrtotal = [];

    if ($tabelinfo == "pluspajak") {
        $show   .= tabeldetailpajakpenjualanjasa($tampilkolom, $idtabel);
    } else {
        $show   .= tabeldetail2($tampilkolom, $idtabel, $arrtotal);
    }


    $total             = justSetIsiContent($ie_master[11], $attribut);
    $potonganpenjualan = justSetIsiContent($ie_master[10], $attribut);
    $dpp               = justSetIsiContent($ie_master[12], $attribut);
    $pajak             = justSetIsiContent($ie_master[16], $attribut);

    $ongkoskirim       = justSetIsiContent($ie_master[13], $attribut);

    $grandakhir        = justSetIsiContent($ie_master[14], $attribut);

    $service_charge    = justSetIsiContent($ie_master[17], $attribut);
    $jasaorang         = justSetIsiContent($ie_master[20], $attribut);
    $ongkospotong         = justSetIsiContent($ie_master[21], $attribut);


    //Ketentuan Input 



    $tampilongkir = ($adaongkir == "Y") ? "" : "style='display:none'";
    $tampilongkospotong = ($adaongkospotong == "Y") ? "" : "style='display:none'";
    $tampilpot    = ($adapotongan == "Y") ? "" : "style='display:none'";
    $tampilsc     = ($adaservice_charge == "Y") ? "" : "style='display:none'";
    $tampillc     = (COMPANY_ID == "BLESSCAFE") ? "" : "style='display:none'";


    $show  .= "</div>";

    $show  .= "</div>";



    // disni tabel 



    $show  .= "</div>"; //end card-block
    $show  .= "</div>"; //end card 

    $show  .= "</div>"; //disini end tabel

    $show  .= "<div class='col-md-2'>"; //start panel right
    $show  .= "<div class='row'>";
    $show  .= "<div class='col-md-12'>";
    $show  .= "<div style='padding:10px' class='card card-outline-success bg-white'>"; //card

    // $show  .= "         
    //            <div class='row'>
    //            <div class='col-md-12'>
    //              $carabayar
    //             </div>

    //           </div>
    //            <div class='row' style='margin-top:5px'>
    //             <div class='col-md-12' id='foredc'>
    //              $edc
    //             </div>
    //           </div>
    //       "; // end baris Kedua

    // $show  .= "         
    //             <div class='row' style='margin-top:5px'>
    //             <div class='col-md-12'>
    //                 $ytppn
    //             </div>

    //             </div>

    //         "; // end baris Kedua



    $show  .= " <div class='row'>
                  <div class='col-md-12' id='fortglinvoice'>
                    $kasir
                  </div>
                </div>";
    // $show  .= "<div class='row'>
    //            <div class='col-md-12'>
    //              $total
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampilpot>
    //            <div class='col-md-12'>
    //              $potonganpenjualan
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampilpot>
    //            <div class='col-md-12'>
    //              $dpp
    //            </div>
    //            </div>";
    // $show  .= "<div class='row' $tampilsc>
    //            <div class='col-md-12'>
    //              $service_charge
    //            </div>
    //            </div>";
    // $show  .= "<div class='row'>
    //            <div class='col-md-12'>
    //              $pajak
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampilongkir>
    //            <div class='col-md-12'>
    //              $ongkoskirim
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampilongkospotong>
    //            <div class='col-md-12'>
    //              $ongkospotong
    //            </div>
    //            </div>";

    // $show  .= "<div class='row' $tampillc>
    //            <div class='col-md-12'>
    //              $jasaorang
    //            </div>
    //            </div>";             

    $show  .= "<div class='row'>
               <div class='col-md-12'>
                 $grandakhir
               </div>
               </div>";

    // $show  .= "<div class='row'>
    //               <div class='col-md-12'>
    //                 $inputbayar
    //               </div>
    //               </div>";
    // $show  .= "<div class='row'>
    //               <div class='col-md-12'>
    //                 $kembalian
    //               </div>
    //               </div>";


    $btnsimpan  = "<button   $addDis type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'> [F2] <i class='fa fa-save'></i></button>";
    $btnposting = "<button  $addDetDis type='submit' id='posting' data-xray='posting' class='btn btn-danger btn-md'> [F4] Post</button>";

    $showbutton = "         
                    <div class='row text-center' style='margin-left:5px;margin-top:10px'>
                        <div class='btn-group'>
                            $btnsimpan
                            $btnposting
                           
                        </div>
                    </div>
                    
                "; // end baris Keempat           

    $show  .= "<div class='row'>
               <div class='col-md-12'>
                 $showbutton
               </div>
               </div>";


    $show  .= "</div>"; //card
    $show  .= "</div>";
    $show  .= "</div>";
    $show  .= "</div>"; //disini end panel right


    $show  .= "</div>";


    // dibawah old
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";



    //  $show  .= "<label style='display:none' id='totalX' name='totalX' >$total</label>";
    /* $show  .= "<input type='text' id='pajak' name='pajak' value='$pajak'>";
    */

    //isi master
    // $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");


    // $show  .= "</div>";
    $show  .= form_close(); //tetap dipakai




    return $show;
}

function ieform($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    // 


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr   = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";



    //  $show  .= "<label style='display:none' id='totalX' name='totalX' >$total</label>";
    /* $show  .= "<input type='text' id='pajak' name='pajak' value='$pajak'>";
    */

    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");

    $yAdd = $master["yAdd"];
    $addDis = ($yAdd == "Y") ? "" : "disabled";
    $addDetDis = ($yAdd == "Y") ? "" : "disabled";

    $show .=
        "<div class='btn-group'>
                <button    type='button' id='adddetail' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i></button>
                <button    type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'><i class='fa fa-save'></i> Save</button>
                <button id='adddatafromdetail' type='button' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i> Tambah Form</button>
            </div>";




    $show  .= "</div>";

    $tabelmaster = $master["tabel"];
    $tabeldet = $master["tabeldet"];
    $tabeldetrow = $master["tabeldetrow"];
    $show  .= form_close();
    $show  .= "
                <div class='row'>
                <div class='col-md-12'>";
    $show  .= tabelform($tampilkolom, $idtabel);
    $show  .= "
               </div>";

    $show  .= "
              <div class='col-md-5'>
               ";
    $show  .= "<div id='isiform' style='padding:20px'> 
               ";

    //  $show  .= tampilForm("",$master,$temp_id,$tabelmaster,$tabeldet,$tabeldetrow,"developer","","","no_id","");
    $show  .= "
               </div>";

    $show  .= " </div>
               </div>";







    return $show;
}

function iedesain($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr   = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";



    //  $show  .= "<label style='display:none' id='totalX' name='totalX' >$total</label>";
    /* $show  .= "<input type='text' id='pajak' name='pajak' value='$pajak'>";
    */

    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");

    $yAdd = $master["yAdd"];


    $show .=
        "<div class='btn-group'>
                <button    type='button' id='adddetail' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i> Komponen</button>
                <button    type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'><i class='fa fa-save'></i> Save</button>
                <!-- <button id='adddatafromdetail' type='button' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i> Tambah Form</button> -->
            </div>";




    $show  .= "</div>";

    $tabelmaster = $master["tabel"];
    $tabeldet = $master["tabeldet"];
    $tabeldetrow = $master["tabeldetrow"];
    $show  .= form_close();
    $show  .= "<div class='row'>";

    // $show  .= tabelform($tampilkolom,$idtabel);



    $show  .= "
              <div class='col-md-12'>
               ";
    $show  .= "<div id='isidesain' style='padding:20px'> 
               ";

    $show  .=  tampilDesain($temp_id, $tabelmaster, $tabeldet, $tabeldetrow);
    $show  .= "
               </div>";

    $show  .= " </div>
               </div>";







    return $show;
}
function getIdLevelTertinggi()
{
    $highestlevel = "8973aa08-cc95-11e9-bd1b-4cedfb2c8d58";
    return $highestlevel;
}

function getIeItemsBuatForm($idparent)
{

    $CI = &get_instance();
    $data = $CI->db->query("select * from t_buatformdetrow where idparent='$idparent' and isdeleted=0 order by nourut asc")->result_array();
    $ie = array();
    foreach ($data as $dt) {
        $iedetail = array();
        $iedetail["nm"] = $dt["nm"];
        $iedetail["label"] = $dt["label"];
        $iedetail["maxlength"] = $dt["maxlength"];
        $iedetail["maxlength"] = $dt["length"];
        $iedetail["jns"] = $dt["jns"];
        $iedetail["readonly"] = ($dt["readonly"] == "Y") ? true : false;
        $iedetail["iddefault"] = $dt["iddefault"];
        $iedetail["style"] = $dt["style"];
        $iedetail["customquery"] = $dt["customquery"];
        $iedetail["base_kolom"] = $dt["base_kolom"];
        $iedetail["base_tabel"] = $dt["base_tabel"];
        $iedetail["unik"] = $dt["unik"];
        $iedetail["required"] = $dt["required"];

        $ie[] = $iedetail;
    }

    return $ie;
}

function getIeItemDinamis($idparent)
{

    $CI = &get_instance();
    $data = $CI->db->query("select * from t_buatformdetrow where idparent='$idparent' and isdeleted=0")->result_array();
    $ie = array();
    foreach ($data as $dt) {
        $iedetail = array();
        $iedetail["nm"] = $dt["nm"];
        $iedetail["label"] = $dt["label"];
        $iedetail["maxlength"] = $dt["maxlength"];
        $iedetail["jns"] = $dt["jns"];
        $iedetail["readonly"] = ($dt["readonly"] == "Y") ? true : false;
        $iedetail["iddefault"] = $dt["iddefault"];
        $iedetail["style"] = $dt["style"];
        $iedetail["customquery"] = $dt["customquery"];
        $iedetail["base_kolom"] = $dt["base_kolom"];
        $iedetail["base_tabel"] = $dt["base_tabel"];
        $iedetail["unik"] = $dt["unik"];
        $iedetail["required"] = $dt["required"];

        $ie[] = $iedetail;
    }

    return $ie;
}

function justShowInputGridForm($ie_item)
{

    $required       = $ie_item["required"];
    $label          = $ie_item["label"];
    $nm_id          = $ie_item["nm"];
    $jenis          = $ie_item["jns"];
    $base_tabel     = $ie_item["base_tabel"];
    $base_kolom     = $ie_item["base_kolom"];
    $maxlength      = $ie_item["maxlength"];
    $customquery          = (isset($ie_item["customquery"])) ? $ie_item["customquery"] : "";

    // $customquery    = $ie_item["customquery"];
    $ro             = $ie_item["readonly"];
    $style          = (isset($ie_item["style"])) ? $ie_item["style"] : "";
    $customdata     = (isset($ie_item["customdata"])) ? $ie_item["customdata"] : [];
    $croppie        = (isset($ie_item["croppie"])) ? $ie_item["croppie"] : "";
    $where          = (isset($ie_item["where"])) ? $ie_item["where"] : "";
    $autofocus      = "";
    $tabindex       = "";
    $akhir          = "T";
    // $bintang        = ($required=="Y") ? "<span class='text-danger'>*</span>" : "";
    $tampil         = "<label >$label </label>";
    $value          = "";

    $customdata["label"] = $label;

    $content        = isiContent($autofocus, $tabindex, $required, $nm_id, $value, $jenis, $base_tabel, $base_kolom, $akhir, $maxlength, $ro, $where, $style, $customquery, $customdata, $croppie);
    $isicontent     = str_replace("form-control", "", $content);
    $labeldepan     = (isset($ie_item["labeldepan"])) ? $ie_item["labeldepan"] : ""; // $dr["labeldepan"];
    $labelbelakang  = (isset($ie_item["labelbelakang"])) ? $ie_item["labelbelakang"] : ""; // $dr["labelbelakang"];

    $tampil .= "<div style='display:flex; flex-direction: row; '>";
    $tampil .= $labeldepan;
    $tampil .= $isicontent;
    $tampil .= $labelbelakang;
    $tampil .= "</div>";
    return $tampil;
}

function justSetIsiContent($ie_item, $attribut)
{

    $required       = ($ie_item["required"] == 'Y') ? "required=required" : "";
    $label          = $ie_item["label"];
    $nm_id          = $ie_item["nm"];
    $jenis          = $ie_item["jns"];
    $base_tabel     = $ie_item["base_tabel"];
    $base_kolom     = $ie_item["base_kolom"];
    $maxlength      = $ie_item["maxlength"];
    $customquery          = (isset($ie_item["customquery"])) ? $ie_item["customquery"] : "";

    // $customquery    = $ie_item["customquery"];
    $ro             = $ie_item["readonly"];
    $style          = (isset($ie_item["style"])) ? $ie_item["style"] : "";
    $customdata     = (isset($ie_item["customdata"])) ? $ie_item["customdata"] : [];
    $croppie        = (isset($ie_item["croppie"])) ? $ie_item["croppie"] : "";
    $where          = (isset($ie_item["where"])) ? $ie_item["where"] : "";
    $iddefault          = (isset($ie_item["iddefault"])) ? $ie_item["iddefault"] : "";
    $autofocus      = "";
    $tabindex       = "";
    $akhir          = "T";
    // $bintang        = ($required=="Y") ? "<span class='text-danger'>*</span>" : "";

    $tampil         = "<label for='$nm_id'>$label </label>";
    $customdata["label"] = $label;

    // $attribut = array("master_tabel"=>$tabelmaster,"id_item"=>$id_item,"action"=>$action);

    $act = $attribut["action"];
    $master_tabel = $attribut["master_tabel"];

    if (isset($attribut["id_item"])) {
        $id_item = $attribut["id_item"];
        $temp_id = "";
    } else {
        $id_item = "";
        $temp_id = $attribut["temp_id"];
    }


    if ($act == "add") {
        $value = $iddefault;
    } else {
        $value = dbtoval($master_tabel, $nm_id, $id_item, $jenis, $temp_id);
    }


    $isicontent        = isiContent($autofocus, $tabindex, $required, $nm_id, $value, $jenis, $base_tabel, $base_kolom, $akhir, $maxlength, $ro, $where, $style, $customquery, $customdata, $croppie);
    // $isicontent     = str_replace("form-control","",$content);
    $labeldepan     = (isset($ie_item["labeldepan"])) ? $ie_item["labeldepan"] : ""; // $dr["labeldepan"];
    $labelbelakang  = (isset($ie_item["labelbelakang"])) ? $ie_item["labelbelakang"] : ""; // $dr["labelbelakang"];

    $tampil .= "<div style='display:flex; flex-direction: row; '>";
    $tampil .= $labeldepan;
    $tampil .= $isicontent;
    $tampil .= $labelbelakang;
    $tampil .= "</div>";
    return $tampil;
}

function tampilForm($onstep, $master, $temp_id_tabel, $tabelmaster, $tabelrow, $tabeldetail, $mode, $limit, $offset, $id_form, $temp_id)
{
    $CI = &get_instance();
    $base_url = base_url();
    $tampil = "";
    $css    = array(
        "assets/plugins/gridforms/jquerysctipttop.css", "assets/plugins/gridforms/gridforms.css",
        "assets/plugins/DataTables/media/css/dataTables.bootstrap.min.css",
    );
    foreach ($css as $c) {
        $tampil .= "<link href='$base_url" . $c . "' rel='stylesheet' />";
    }

    $js  = array(
        "assets/plugins/jquery/jquery-3.2.1.min.js", "assets/plugins/gridforms/gridforms.js",
        "assets/plugins/DataTables/media/js/jquery.dataTables.js",
        "assets/plugins/DataTables/media/js/dataTables.bootstrap.min.js",
        "assets/plugins/DataTables/media/js/jquery.dataTables.js",
        "assets/plugins/DataTables/media/js/dataTables.bootstrap.min.js",
        "assets/plugins/DataTables/extensions/Buttons/js/dataTables.buttons.min.js",
        "assets/plugins/DataTables/extensions/Buttons/js/buttons.bootstrap.min.js",
        "assets/plugins/DataTables/extensions/Buttons/js/buttons.flash.min.js",
        "assets/plugins/DataTables/extensions/Buttons/js/jszip.min.js",
        "assets/plugins/DataTables/extensions/Buttons/js/pdfmake.min.js",
        "assets/plugins/DataTables/extensions/Buttons/js/vfs_fonts.min.js",
        "assets/plugins/DataTables/extensions/Buttons/js/buttons.html5.min.js",
        "assets/plugins/DataTables/extensions/Buttons/js/buttons.print.min.js",
        "assets/plugins/DataTables/extensions/Responsive/js/dataTables.responsive.min.js",
        "assets/plugins/DataTables/extensions/AutoFill/js/dataTables.autoFill.min.js",
        "assets/plugins/DataTables/extensions/ColReorder/js/dataTables.colReorder.min.js",
        "assets/plugins/DataTables/extensions/KeyTable/js/dataTables.keyTable.min.js",
        "assets/plugins/DataTables/extensions/RowReorder/js/dataTables.rowReorder.min.js",
        "assets/plugins/DataTables/extensions/Select/js/dataTables.select.min.js",
        "assets/plugins/jquery-datatables-checkboxes/js/dataTables.checkboxes.min.js",
    );

    foreach ($js as $j) {
        $tampil .= "<script src='$base_url" . $j . "'></script>";
    }

    $tampil .= "<style type='text/css'>
                  .justlabel {
                    height : 30px!important;
                    }
                   
                </style>";


    $querymaster = $CI->db->query("select * from $tabelmaster where isdeleted=0 and temp_id=$temp_id_tabel ")->row_array();
    $judul = $querymaster["judul"];


    if ($limit != "" && $offset != "") {
        // echo "a";
        $addlimit = "limit $limit , $offset";
    } elseif ($limit != "" && $offset == "") {
        // echo "b";
        $addlimit = "limit $limit";
    } else {
        // echo "c";
        $addlimit = "";
    }


    $queryRow = $CI->db->query("select * from $tabelrow where isdeleted=0 and temp_id=$temp_id_tabel order by nourut asc $addlimit")->result_array();
    $tampil .= "<div class='grid-form'>
                ";

    foreach ($queryRow as $row) { //Perulangan disini

        $id = $row["id"];

        $jmlkolom = $row["jmlkolom"];
        $judul = $row["label"];
        $tag = $row["tag"];
        $jenisbaris = $row["jenisbaris"];

        if ($judul == "") {
            $adajudul = "";
        } else {
            // $adajudul = "<$tag></$tag>";
            $adajudul = "";
            // $adajudul = "<$tag>$judul</$tag>";
            // $adajudul = "";
        }

        $stylerow = $row["style"];

        $tampil .= "<fieldset >
                    $adajudul
                    <div data-row-span='$jmlkolom' style='$stylerow' >";
        //perulangan isinya 
        $kolom = $CI->db->query("select *,ifnull(nosoal,'0') as nosoalnya,ifnull(abjadsoal,'') as abjadsoalnya,
                                             ifnull(labeldepan,'') as labeldepan,ifnull(labelbelakang,'') as labelbelakang 
                                            from $tabeldetail where isdeleted=0 and idparent=$id 
                                            and levelsub=2 and yttampil='Y' order by nourut asc")->result_array();

        if ($jenisbaris == "Tabel") {
            // Buat Kolom 
            $idtabel = $row["idtabel"];
            $namatabeldet = $row["namatabeldet"];
            $label = $row["label"];
            $addlabel = "Tambah $label";

            $tampil .= "<div class='table-responsive' style='margin-top:20px'>";
            $tampil .= "<table  id='$idtabel' class='table table-striped table-bordered' style='width: 100%;'>";
            $tampil .= "<thead>
                                    <tr>";
            $tampil .= "<th>No</th>
                                    <th>Action</th>";
            foreach ($kolom as $dr) {
                $labelkolom = $dr["label"];
                $tampil .= "<th>$labelkolom</th>";
            }

            $tampil .= "</tr>
                                   </thead>";

            $tampil .= "<tbody></tbody>";
            $tampil .= "</table>";
            $tampil .= "</div>";

            $url      = base_url() . "/hq/Dinamistabel/ajax_list/" . $id . "/" . $temp_id;
            $ielink   = base_url() . "/hq/Dinamistabel/ieDinamisTabel";
            $savelink = base_url() . "/hq/Dinamistabel/saveM7";
            $hapuslink = base_url() . "/hq/Dinamistabel/hpsM7";
            $modal    = "modalM7";
            $body    = "bodyM7";
            $vartabel = "tabel_$namatabeldet";

            $edit = "editdinamis_" . $id;
            $hapus = "hapusdinamis_" . $id;
            $add = "adddinamis_" . $id;
            $save = "savedinamis_" . $id;
            $div_add = "div_add" . $id;

            if ($mode != "developer") {
                $tampil .= "<script>
                                       var $vartabel ;
                                        if (!$.fn.DataTable.isDataTable('#$idtabel')) {
                                            $vartabel = $('#$idtabel').DataTable({
                                                dom: '<\"#$div_add\">frtip'  ,
                                                responsive: true,
                                                autoFill: true,
                                                colReorder: false,
                                                keys: false,
                                                rowReorder: false,
                                                select: true,
                                                columnDefs: [
                                                    // {
                                                    // 	targets: [2], // your case first column
                                                    // 	className: 'text-center'
                                                    // }
                                                ],
                                                processing: true, //Feature control the processing indicator.
                                                serverSide: true, //Feature control DataTables' server-side processing mode.
                                                order: [], //Initial no order.

                                                // Load data for the table's content from an Ajax source
                                                ajax: {
                                                    url: '$url',
                                                    type: 'POST',
                                                    cache: true
                                                   
                                                },
                                            });
                                        }

                                    $('#$div_add').append(
                                        '<button data-idparent=\'$id\' data-temp_idtabel=\'$temp_id\' id=\'addyo\' type=\'button\' class=\'btn btn-success btn-md $add\'>$addlabel</button>'
                                    );

                                    $(document).on('click', '.$add', function (e) {
                                        e.stopPropagation();
                                        e.stopImmediatePropagation();
                                        e.preventDefault();
                                        var idparent = $(this).data('idparent');
                                        var temp_idtabel = $(this).data('temp_idtabel');
                                        ieDinamisTabel('add','',idparent,temp_idtabel);
                                    });

                                    $(document).on('click', '.$edit', function (e) {
                                        e.stopPropagation();
                                        e.stopImmediatePropagation();
                                        e.preventDefault();
                                        var idparent     = $(this).data('idparent');
                                        var id           = $(this).data('id');
                                        var temp_idtabel = '';
                                        ieDinamisTabel('edit',id,idparent,temp_idtabel);
                                    });

                                    function ieDinamisTabel(action,id,idparent,temp_idtabel) {
                                        $.LoadingOverlay('show');
                                        var temp_id = $('#temp_id').val();
                                        $.ajax({
                                            url: '$ielink',
                                            cache: false,
                                            type: 'post',
                                            data: { action: action, id: id, temp_id: temp_id ,idparent:idparent,temp_idtabel:temp_idtabel},
                                            success: function (msg) {
                                    
                                                $.LoadingOverlay('hide');
                                                $('#$body').html(msg);
                                    
                                                $('#$modal').modal({
                                                    backdrop: 'static',
                                                    keyboard: false // to prevent closing with Esc button (if you want this too)
                                                });
                                            }
                                        });
                                        
                                        return false;
                                    }



                                    $(document).on('submit', '#$save', function (e) {
                                        e.preventDefault();
                                        e.stopImmediatePropagation();
                                        // $('#' + btnSubmitID).attr('disabled', true);
                                        var datanya = $('#$save').serialize();
                                        console.log(datanya);
                                        $.LoadingOverlay('show');
                                        $.ajax({
                                            type: 'POST',
                                            url: '$savelink' ,
                                            data: datanya,
                                            success: function (msg) {
                                                var Sukses = msg.Sukses;
                                                var Pesan = msg.Pesan;
                                                var idtabel = msg.idtabel;
                                                $.LoadingOverlay('hide');
                                    
                                                if (Sukses == 'Y') {
                                                  
                                                    $('#$modal').modal('hide');
                                                    $vartabel.ajax.reload(null, false);
                                                    
                                                    
                                                } else {
                                                    // $('#' + btnSubmitID).attr('disabled', false);
                                                    
                                                    tampilpesan(Pesan,'warning');
                                                }
                                            }
                                        });
                                        return false;
                                    });

                                    $(document).on('click', '.$hapus', function (e) {
                                        var id = $(this).data('id');
                                        var idparent = $(this).data('idparent');
                                        e.preventDefault();
                                        e.stopImmediatePropagation();
                                    
                                        swal({
                                            title: 'Anda Yakin?',
                                            text: 'Hapus Data ?!',
                                            icon: 'warning',
                                            buttons: true,
                                            dangerMode: true
                                        }).then(willDelete => {
                                            if (willDelete) {
                                                $.LoadingOverlay('show');
                                                $.ajax({
                                                    type: 'POST',
                                                    url: '$hapuslink',
                                                    cache: false,
                                                    data: { id: id,idparent:idparent },
                                                    success: function (msg) {
                                                        var Sukses = msg.Sukses;
                                                        var Pesan = msg.Pesan;
                                                        var idtabel = msg.idtabel;
                                                        
                                                        $.LoadingOverlay('hide');
                                                        if (Sukses === 'Y') {
                                                            
                                                            $vartabel.ajax.reload(null, false);
                                                        } else if (Sukses === 'T') {
                                                           
                                                            swal(Pesan, {
                                                                icon: 'warning'
                                                            });
                                                        }
                                                    }
                                                })
                                            } else {
                                                swal('Data Anda Aman');
                                            }
                                        });
                                    });

                                   </script>
                                   ";
            }
        } else {
            foreach ($kolom as $dr) {
                $iddet = $dr["id"];
                $rasiokolom = $dr["rasiokolom"];
                $labelcol = $dr["label"];

                $autofocus   = $dr["autofocus"];
                $nosoal      = $dr["nosoalnya"];
                $abjadsoal      = $dr["abjadsoalnya"];

                if ($nosoal == "0") {
                    $nosoal = "";
                } else {
                    $nosoal = $nosoal;
                }

                if ($abjadsoal == "0") {
                    $abjadsoal = "";
                } else {
                    $abjadsoal = $abjadsoal;
                }

                if ($abjadsoal != "" && $nosoal != "") {
                    $showurut = $nosoal . ". " . $abjadsoal . ".";
                } elseif ($abjadsoal != "") {
                    $showurut = $abjadsoal . ".";
                } elseif ($nosoal != "") {
                    $showurut = $nosoal . ".";
                } else {
                    $showurut = "";
                }

                $tabindex    = "";
                $required    = $dr["required"];
                $iddefault   = $dr["iddefault"];
                //idnya dapetin dari idperusahaan 

                $nm_id       = $dr["nm"];
                // echo "ini nm_id $nm_id - ";

                $jenis       = $dr["jns"];
                $base_tabel  = $dr["base_tabel"];
                $base_kolom  = $dr["base_kolom"];
                $akhir       = ""; //dikosongi dulu $dr["base_kolom"];
                $maxlength   = $dr["length"];
                $ro          = ($dr["readonly"] == "Y") ? true : false;
                $where       = ""; //ksongi dulu $dr["readonly"];
                $style       = $dr["style"];
                $jmlkolomgroup       = $dr["jmlkolom"];
                $maxbaris       = $dr["maxbaris"];

                $customquery = $dr["customquery"];
                // echo $customquery." - <br>";
                $ketcheckbox = $dr["ketcheckbox"];
                $customdata  = array("jmlkolom" => $jmlkolomgroup, "maxbaris" => $maxbaris, "ketcheckbox" => $ketcheckbox);
                $croppie     = ""; //$dr["customquery"];


                $iddet    = $dr["id"];
                $idparent = $dr["idparent"];
                $style    = $dr["style"];


                if ($jenis == "justlabel") {

                    if ($jmlkolom == 1) {

                        if ($mode == "developer") {
                            $klik = "class='editdetailsub justlabelnya' style='cursor:pointer' data-id='$iddet' data-idparent='$idparent' data-toogle='tooltip' title='klik to edit' data-sub='2'";
                        } else {
                            $klik = "class='justlabelnya'";
                        }

                        //text-align:center;font-size:13px
                        $tampil .= "<div class='justlabel' data-field-span='$rasiokolom'>";
                        $tampil .= "<label  $klik style='$style'><b>$showurut $labelcol</b></label>";
                    } else {
                        if ($mode == "developer") {
                            $klik = "class='editdetailsub' id='label_$iddet' style='cursor:pointer' data-id='$iddet' data-idparent='$idparent' data-toogle='tooltip' title='klik to edit' data-sub='2'";
                        } else {
                            $klik = "id='label_$iddet'";
                        }

                        $tampil .= "<div id='justlabelmorekolom_$iddet'  data-field-span='$rasiokolom' style='$style'>";
                        $tampil .= "<label $klik style='text-align:center;vertical-align:middle;font-size:12px'><b>$labelcol</b></label>";

                        $tampil .= "<script>
                                                    var height_$iddet = $('#justlabelmorekolom_$iddet').height();
                                                    // alert(height_$iddet);
                                                    // var margin = (height_$iddet * 95)/100;
                                                    var margin = height_$iddet;
                                                    $('#label_$iddet').css('margin-top',margin);
                                                    // alert(margin);
                                                </script>";
                    }
                } else {

                    if ($mode == "developer") {
                        $klik = "class='editdetailsub labeltext' style='cursor:pointer' data-id='$iddet' data-idparent='$idparent' data-toogle='tooltip' title='klik to edit' data-sub='2'";
                    } else {
                        $klik = "class='labeltext'";
                    }

                    //disini setting value !!
                    if ($mode == "input" && $jenis != "plaintext") {

                        // echo "masuk input - ";
                        $master_tabel = $master["tabeldet"];
                        $identitasdata = $master["identitasdata"];
                        $kolomidentitas = $master["kolomidentitas"];

                        $act = $master["act"];

                        // echo "ini act $act";
                        // echo " ini temp_id $temp_id <br>";

                        $value = ($act == "edit") ? valForm($master_tabel, $nm_id, $identitasdata, $temp_id, $kolomidentitas) : "";
                        if ($act == "edit") {
                            $value = ($iddefault != "") ? $iddefault : valForm($master_tabel, $nm_id, $identitasdata, $temp_id, $kolomidentitas);
                        } elseif ($act == "add") {
                            $value = ($iddefault != "") ? $iddefault : "";
                        }
                    } else {
                        $value       = ($iddefault != "") ? $iddefault : ""; //sementara kosong dulu $dr["nm"];
                    }

                    if ($value == "0000-00-00") {
                        $value = "";
                    }

                    // if($value=="0"){
                    //     $value = "";
                    // }


                    $tampil      .= "<div data-field-span='$rasiokolom'>";
                    $bintang      = ($required == "Y") ? "<span class='text-danger'>*</span>" : "";
                    $tampil      .= "<label $klik>$showurut $labelcol $bintang</label>";
                    $content      = isiContentWizard($onstep, $autofocus, $tabindex, $required, $nm_id, $value, $jenis, $base_tabel, $base_kolom, $akhir, $maxlength, $ro, $where, $style, $customquery, $customdata, $croppie);
                    $isicontent   = str_replace("form-control", "", $content);
                    $labeldepan   = $dr["labeldepan"];
                    $labelbelakang   = $dr["labelbelakang"];

                    if ($labeldepan == "") {
                        $textlabeldepan = $labeldepan;
                    } else {
                        $textlabeldepan = "<label class='labeltext' style='margin-top:5px;text-transform: uppercase;letter-spacing: 1px;font-size: 10px;color: #333333;display: block;margin-bottom: 4px;'>$labeldepan</label>";
                    }

                    if ($labelbelakang == "") {
                        $textlabelbelakang = $labelbelakang;
                    } else {

                        $textlabelbelakang = "<label class='labeltext' style='margin-top:5px;text-transform: uppercase;letter-spacing: 1px;font-size: 10px;color: #333333;display: block;margin-bottom: 4px;'>$labelbelakang</label>";
                    }

                    $tampil .= "<div style='display:flex; flex-direction: row; '>";
                    $tampil .= $textlabeldepan;
                    $tampil .= $isicontent;
                    $tampil .= $textlabelbelakang;
                    $tampil .= "</div>";
                }


                $tampil .= "</div>";
            }
        }


        $tampil .= "
                   </div>
                   </fieldset>
                   ";

        $tampil .= "<script>
                    $('.labeltext').css('color','#7f8c8d');
                  </script>";
    }

    $tampil .= "</div>";



    return $tampil;
}

function tampilDesain($temp_id_tabel, $tabelmaster, $tabelrow, $tabeldetail)
{
    $CI = &get_instance();
    $base_url = base_url();
    $tampil = "";

    $tabelsub1 = $tabelrow;

    $querymaster = $CI->db->query("select * from $tabelmaster where isdeleted=0 and temp_id=$temp_id_tabel ")->row_array();
    $judul = $querymaster["judul"];

    $queryRow = $CI->db->query("select a.*,c.nama as komponen from $tabelrow a left join t_buattemplatedet b on a.iddettemplate=b.id 
                                left join m_komponendesain c on b.idkomponen=c.id
                                where a.isdeleted=0 and a.temp_id=$temp_id_tabel order by a.nourut asc")->result_array();

    // echo $CI->db->last_query();
    //dapetin maximal levelsub dari tabel
    //buat Sketsa 


    /*

      1. Cek Jumlah Detail Row 
      2. Cek Jumlah Detail Row yang komponennya ytEndTag = Y 

      3. Hitung Jumlah Barisnya 
      4. Posisikan ke Masing2 Barisnya . Wow Keren!!! 

    */

    foreach ($queryRow as $row) { //Perulangan disini
        $id = $row["id"];
        $komponen = $row["komponen"];
        $levelsub = $row["levelsub"];
        $idparent = $row["idparent"];
        $parent = "";
        if ($idparent != "") {
            $par = $CI->db->query("select a.*,c.nama as komponen from $tabelrow a left join t_buattemplatedet b on a.iddettemplate=b.id 
            left join m_komponendesain c on b.idkomponen=c.id
            where a.isdeleted=0 and a.id=$idparent")->row_array();
            $parent = $par["komponen"] . " - ";
        }



        $tampil .= "<div class='row' data-id='$id' data-levelsub=''
                       style='height:40px;background-color:#ecf0f1;border-color: #f39c12;
                       border-style:solid' >
                       <div class='btn-group'>
                         <button data-temp_id='$temp_id_tabel' data-id='$id'  data-levelsub='$levelsub' class='btn btn-danger btn-xs adddetail'>+ New Row Same Level</button>
                         <button data-temp_id='$temp_id_tabel' data-id='$id' data-levelsub='$levelsub' class='btn btn-warning btn-xs addchild'>+ Child</button>
                         <button data-temp_id='$temp_id_tabel' data-id='$id' data-levelsub='$levelsub' class='btn btn-success btn-xs editdetail'>Edit</button>
                       </div>
                     <h4 style='font-size:16px;margin:auto;line-height:20px' >$parent $komponen </h4>
                    ";
        //perulangan isinya 
        $kolom = $CI->db->query("select *,ifnull(nosoal,'0') as nosoalnya,ifnull(abjadsoal,'') as abjadsoalnya,
                                             ifnull(labeldepan,'') as labeldepan,ifnull(labelbelakang,'') as labelbelakang 
                                            from $tabeldetail where isdeleted=0 and idparent=$id 
                                            and levelsub=2 and yttampil='Y' order by nourut asc")->result_array();

        foreach ($kolom as $dr) {

            $iddet      = $dr["id"];
            $rasiokolom = $dr["rasiokolom"];
            // $jmitem = count($items); // 6
            // $scale = $rasiokolom * $colmd;
            $labelcol   = $dr["label"];

            $tampil .= "<div class='col-md-$rasiokolom' style='margin-top:10px;margin-bottom:10px;background-color:#9b59b6;
                                                                        border-color: #ecf0f1;border-style:solid;text-align:center';
                                                                        vertical-align:middle;color:white'>
                                        <h4 style='color:white;font-size:12px;vertical-align:middle'>$labelcol</h4> 
                                       </div>";
        }
        $tampil .= "
                   </div>
                 
                   ";
    }

    $tampil .= "</div>";



    return $tampil;
}

function ierental($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplate($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    $show  .= "<input type='hidden' id='status' name='status' value='O'>";



    //  $show  .= "<label style='display:none' id='totalX' name='totalX' >$total</label>";
    /* $show  .= "<input type='text' id='pajak' name='pajak' value='$pajak'>";
    */

    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");



    //isi tabel
    // $show  .= tabeldetail($tampilkolom,$idtabel,$idtotal,$idpajak,$idgrandtotal);



    //echo $CI->db->last_query();


    // $show   .= tabeldetail2($tampilkolom,$idtabel,$arrtotal);

    $show .= "<button  type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'><i class='fa fa-save'></i> Simpan</button>";

    $show  .= "</div>";
    $show  .= form_close();




    return $show;
}

function ieundian($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplate($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
    $show  .= "<input type='hidden' id='status' name='status' value='O'>";



    //  $show  .= "<label style='display:none' id='totalX' name='totalX' >$total</label>";
    /* $show  .= "<input type='text' id='pajak' name='pajak' value='$pajak'>";
    */

    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");



    //isi tabel
    // $show  .= tabeldetail($tampilkolom,$idtabel,$idtotal,$idpajak,$idgrandtotal);



    //echo $CI->db->last_query();


    // $show   .= tabeldetail2($tampilkolom,$idtabel,$arrtotal);

    $show .= "<button  type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'><i class='fa fa-save'></i> Simpan</button>";

    $show  .= "</div>";
    $show  .= form_close();




    return $show;
}

function iemasterdetailbayarlunas($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";



    //  $show  .= "<label style='display:none' id='totalX' name='totalX' >$total</label>";
    /* $show  .= "<input type='text' id='pajak' name='pajak' value='$pajak'>";
    */

    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");



    //isi tabel
    // $show  .= tabeldetail($tampilkolom,$idtabel,$idtotal,$idpajak,$idgrandtotal);

    $arrtotal = [];


    $d = $CI->db->query("select ifnull(total,0) as total, ifnull(pajak,0) as pjk, 
                         ifnull(grandtotal,0) as gt,
                         ifnull(sdhbayar,0) as sdhbayar,
                         ifnull(blmbayar,0) as blmbayar
                         from $tabelmaster where temp_id=$temp_id");
    $ada = $d->num_rows();
    $dx = $d->row_array();
    if ($ada == 0) {
        $total = 0;
        $pajak = 0;
        $grandtotal = 0;
        $sdhbayar = 0;
        $blmbayar = 0;
    } else {
        $total = $dx["total"];
        $pajak = $dx["pjk"];
        $grandtotal = $dx["gt"];
        $sdhbayar =  $dx["sdhbayar"];
        $blmbayar =  $dx["blmbayar"];
    }
    $arrtotal["total"]      = convMoney($total);
    $arrtotal["pajak"]      = convMoney($pajak);
    $arrtotal["grandtotal"] = convMoney($grandtotal);
    $arrtotal["sdhbayar"] = convMoney($sdhbayar);
    $arrtotal["blmbayar"] = convMoney($blmbayar);
    $show   .= tabeldetailbayar($tampilkolom, $idtabel, $arrtotal);




    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}

function iebayarbon($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";



    //  $show  .= "<label style='display:none' id='totalX' name='totalX' >$total</label>";
    /* $show  .= "<input type='text' id='pajak' name='pajak' value='$pajak'>";
    */

    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");



    //isi tabel
    // $show  .= tabeldetail($tampilkolom,$idtabel,$idtotal,$idpajak,$idgrandtotal);

    $arrtotal = [];


    $d = $CI->db->query("select ifnull(total,0) as total
                         from $tabelmaster where temp_id=$temp_id");
    $ada = $d->num_rows();
    $dx = $d->row_array();
    if ($ada == 0) {
        $total = 0;
    } else {
        $total = $dx["total"];
    }
    $arrtotal["total"]      = convMoney($total);

    $show   .= tabeldetailbon($tampilkolom, $idtabel, $arrtotal);

    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}

function iebayarServiceCharge($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id, $tabelinfo)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";



    //  $show  .= "<label style='display:none' id='totalX' name='totalX' >$total</label>";
    /* $show  .= "<input type='text' id='pajak' name='pajak' value='$pajak'>";
    */

    //isi master
    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");



    //isi tabel
    // $show  .= tabeldetail($tampilkolom,$idtabel,$idtotal,$idpajak,$idgrandtotal);

    $arrtotal = [];


    $d = $CI->db->query("select ifnull(total,0) as total
                         from $tabelmaster where temp_id=$temp_id");
    $ada = $d->num_rows();
    $dx = $d->row_array();
    if ($ada == 0) {
        $total = 0;
    } else {
        $total = $dx["total"];
    }
    $arrtotal["total"]      = convMoney($total);

    $show   .= tabeldetailsc($tampilkolom, $idtabel, $arrtotal);

    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}
function tabeldetailsc($tampilkolom, $idtabel, $arrtotal)
{
    $banyakkolom = count($tampilkolom);
    $colspan    = $banyakkolom - 1;
    $total      = $arrtotal["total"];
    $data = "<div class='row'>
            <div class='col-md-12'>
            <table id='$idtabel' class='table table-striped table-bordered'
                  style='width: 100%'>
                  <thead>
                      <tr>";
    foreach ($tampilkolom as $k) {
        $data .= "<th>$k</th>";
    }
    $data .= "        </tr>
                  </thead>
                  <tbody>
                  </tbody>
                  <tfoot>
                   <tr>
                    <td colspan='4'></td>
                    <td style='text-align:right'><b>Total</b></td>
                      <td id='sumtotal' style='text-align:right'><b>$total</b></td>
                   </tr>
                  </tfoot>
                  
              </table>
            </div>
              
          </div>";
    return $data;
}
function tabeldetailbon($tampilkolom, $idtabel, $arrtotal)
{
    $banyakkolom = count($tampilkolom);
    $colspan    = $banyakkolom - 1;
    $total      = $arrtotal["total"];
    $data = "<div class='row'>
            <div class='col-md-12'>
            <table id='$idtabel' class='table table-striped table-bordered'
                  style='width: 100%'>
                  <thead>
                      <tr>";
    foreach ($tampilkolom as $k) {
        $data .= "<th>$k</th>";
    }
    $data .= "        </tr>
                  </thead>
                  <tbody>
                  </tbody>
                  <tfoot>
                   <tr>
                    <td colspan='7'></td>
                    <td style='text-align:right'><b>Total</b></td>
                      <td id='sumtotal' style='text-align:right'><b>$total</b></td>
                   </tr>
                  </tfoot>
                  
              </table>
            </div>
              
          </div>";
    return $data;
}


function tabeldetailbayar($tampilkolom, $idtabel, $arrtotal)
{
    $banyakkolom = count($tampilkolom);
    $colspan    = $banyakkolom - 6;
    $total      = $arrtotal["total"];
    $pajak      = $arrtotal["pajak"];
    $grandtotal = $arrtotal["grandtotal"];
    $sdhbayar = $arrtotal["sdhbayar"];
    $blmbayar = $arrtotal["blmbayar"];
    $data = "<div class='row'>
            <div class='col-md-12'>
            <table id='$idtabel' class='table table-striped table-bordered'
                  style='width: 100%'>
                  <thead>
                      <tr>";
    foreach ($tampilkolom as $k) {
        $data .= "<th>$k</th>";
    }
    $data .= "        </tr>
                  </thead>
                  <tbody>
                  </tbody>
                  <tfoot>
                   <tr>
                    <td colspan='$colspan'></td>
                    <td style='text-align:right'><b>Total</b></td>
                   <td id='sumtotal' style='text-align:right'><b>$total</b></td>
                   <td id='sumpajak' style='text-align:right'><b>$pajak</b></td>
                   <td id='sumgt' style='text-align:right'><b>$grandtotal</b></td>
                   <td id='sumsdhbayar' style='text-align:right'><b>$sdhbayar</b></td>
                   <td id='sumblmbayar' style='text-align:right'><b>$blmbayar</b></td>
                   </tr>
                  </tfoot>
              </table>
            </div>
              
          </div>";
    return $data;
}

function tabeldetailpajakpembelian($tampilkolom, $idtabel, $arrtotal)
{
    $banyakkolom = count($tampilkolom);
    $colspan    = $banyakkolom - 2;
    $total      = $arrtotal["total"];
    $pajak      = $arrtotal["pajak"];
    $grandtotal = $arrtotal["grandtotal"];
    $potonganpembelian = $arrtotal["potonganpembelian"];
    $grandakhir = $arrtotal["grandakhir"];

    $data = "<div class='row'>
            <div class='col-md-12'>
            <table id='$idtabel' class='table table-striped table-bordered' style='width: 100%'>
                  <thead>
                      <tr>";
    foreach ($tampilkolom as $k) {
        $data .= "<th>$k</th>";
    }
    $data .= "        </tr>
                  </thead>
                  <tbody>
                  </tbody>
                  <tfoot>
                   <tr>
                    <td colspan='$colspan'></td>
                    <td style='text-align:right'><b>Total</b></td>
                   <td id='sumtotal' style='text-align:right'><b>$total</b></td>
                   </tr>
                  
                   
                  
                  <tr>
                   <td colspan='$colspan'></td>
                   <td style='text-align:right'><b>Potongan </b></td>
                  <td id='' style='text-align:right'>

                  <input value='$potonganpembelian' maxlength='100' tabindex='4'  id='potonganpembelian' name='potonganpembelian' type='text' onkeypress='return isNumber(event)' class='form-control money' data-akhir='T' style=''>
                  
                  </td>
                  </tr>

                  <tr>
                    <td colspan='$colspan'></td>
                    <td style='text-align:right'><b>DPP</b></td>
                   <td id='sumdpp' style='text-align:right'><b>$grandtotal</b></td>
                   </tr>
                  

                  <tr>
                  <td colspan='$colspan'></td>
                  <td style='text-align:right'><b>Pajak</b></td>
                  <td id='sumpajak' style='text-align:right'><b>$pajak</b></td>
                 </tr>

                  <tr>
                    <td colspan='$colspan'></td>
                    <td style='text-align:right'><b>Grand Total</b></td>
                   <td id='sumgrandakhir' style='text-align:right'><b>$grandakhir</b></td>
                   </tr>
                  
                  </tfoot>
              </table>
            </div>
              
          </div>";
    return $data;
}

function tabeldetailpenjualanproduk($tampilkolom, $idtabel, $arrtotal)
{
    $banyakkolom = count($tampilkolom);
    $colspan    = $banyakkolom - 2;
    $total      = $arrtotal["total"];
    $pajak      = $arrtotal["pajak"];
    $grandtotal = $arrtotal["grandtotal"];
    $potonganpembelian = $arrtotal["potonganpembelian"];
    $grandakhir = $arrtotal["grandakhir"];

    $data = "<div class='row'>
            <div class='col-md-12'>
            <table id='$idtabel' class='table table-striped table-bordered' style='width: 100%'>
                  <thead>
                      <tr>";
    foreach ($tampilkolom as $k) {
        $data .= "<th>$k</th>";
    }
    $data .= "        </tr>
                  </thead>
                  <tbody>
                  </tbody>
                  <tfoot>
                  <tr>
                    <td colspan='$colspan'></td>
                    <td style='text-align:right'><b>Grand Total</b></td>
                   <td id='sumgrandakhir' style='text-align:right'><b>$grandakhir</b></td>
                   </tr>
                  
                  </tfoot>
              </table>
            </div>
              
          </div>";
    return $data;
}

function tabeldetailjualkonsumen($tampilkolom, $idtabel, $arrtotal)
{
    $banyakkolom = count($tampilkolom);
    $colspan    = $banyakkolom - 2;
    $total      = $arrtotal["total"];
    $pajak      = $arrtotal["pajak"];
    $grandtotal = $arrtotal["grandtotal"];
    $potonganpembelian = $arrtotal["potonganpembelian"];
    $grandakhir = $arrtotal["grandakhir"];
    $totalpanen = $arrtotal["totalpanen"];
    $totaljual  = $arrtotal["totaljual"];
    $qtykirim   = $arrtotal["qtykirim"];
    $qtyterima  = $arrtotal["qtyterima"];


    $data = "<div class='row'>
            <div class='col-md-12'>
            <div class='table-responsive'>
            
            <table id='$idtabel' class='table table-striped table-bordered' style='width: 100%'>
                  <thead>
                      <tr>";
    foreach ($tampilkolom as $k) {
        $data .= "<th>$k</th>";
    }
    $data .= "        </tr>
                  </thead>
                  <tbody>
                  </tbody>
                  <tfoot>
                  <tr>
                    <td colspan='4' style='text-align:right'><b>Grand Total</b></td>
                    <td id='' style='text-align:right'><b></b></td>
                   <td id='sumqtykirim' style='text-align:right'><b>$qtykirim</b></td>
                   <td id='sumtotalpanen' style='text-align:right'><b>$totalpanen</b></td>
                   <td id='' style='text-align:right'><b></b></td>
                   <td id='sumqtyterima' style='text-align:right'><b>$qtyterima</b></td>
                   <td id='sumgrandakhir' style='text-align:right'><b>$grandakhir</b></td>
                   </tr>
                  
                  </tfoot>
              </table>
              </div>
            </div>
              
          </div>";
    return $data;
}

function tabeldetailpajakpenjualan($tampilkolom, $idtabel, $arrtotal)
{
    $banyakkolom = count($tampilkolom);
    $colspan    = $banyakkolom - 2;
    $total      = $arrtotal["total"];
    $pajak      = $arrtotal["pajak"];
    $grandtotal = $arrtotal["grandtotal"];
    $ongkoskirim = $arrtotal["ongkoskirim"];
    $potonganpenjualan = $arrtotal["potonganpenjualan"];
    $grandakhir = $arrtotal["grandakhir"];

    $data = "<div class='row'>
            <div class='col-md-12'>
            <table id='$idtabel' class='table table-striped table-bordered' style='width: 100%'>
                  <thead>
                      <tr>";
    foreach ($tampilkolom as $k) {
        $data .= "<th>$k</th>";
    }
    $data .= "        </tr>
                  </thead>
                  <tbody>
                  </tbody>
                  <tfoot>
                   <tr>
                    <td colspan='$colspan'></td>
                    <td style='text-align:right'><b>Total</b></td>
                    <td id='sumtotal' style='text-align:right'><b>$total</b></td>
                   </tr>
                   <tr>
                    <td colspan='$colspan'></td>
                    <td style='text-align:right'><b>Potongan Penjualan</b></td>
                    <td id='' style='text-align:right'>
                     <input value='$potonganpenjualan' maxlength='100' tabindex='4'  id='potonganpenjualan' name='potonganpenjualan' type='text' onkeypress='return isNumber(event)' class='form-control go formatmoney' data-akhir='T' style=''>
                    </td>
                   </tr>

                   <tr>
                    <td colspan='$colspan'></td>
                    <td style='text-align:right'><b>DPP</b></td>
                    <td id='sumdpp' style='text-align:right'><b>$grandtotal</b></td>
                   </tr>

                   <tr>
                    <td colspan='$colspan'></td>
                    <td style='text-align:right'><b>Pajak</b></td>
                   <td id='sumpajak' style='text-align:right'><b>$pajak</b></td>
                   </tr>
                   
                   <tr>
                   <td colspan='$colspan'></td>
                   <td style='text-align:right'><b>Ongkos Kirim</b></td>
                  <td id='' style='text-align:right'>
                  <input value='$ongkoskirim' maxlength='100' tabindex='4'  id='ongkoskirim' name='ongkoskirim' type='text' onkeypress='return isNumber(event)' class='form-control go formatmoney' data-akhir='T' style=''>
                    </td>
                  </tr>
                 

                  <tr>
                    <td colspan='$colspan'></td>
                    <td style='text-align:right'><b>Grand Total</b></td>
                   <td id='sumgrandakhir' style='text-align:right'><b>$grandakhir</b></td>
                   </tr>
                  
                  </tfoot>
              </table>
            </div>
              
          </div>";
    return $data;
}

function tabeldetailpajakpenjualanjasa($tampilkolom, $idtabel)
{
    $banyakkolom = count($tampilkolom);


    $data = "<div class='row'>
            <div class='col-md-12'>
            <table id='$idtabel' class='table table-striped table-bordered' style='width: 100%'>
                  <thead>
                      <tr>";
    foreach ($tampilkolom as $k) {
        $data .= "<th>$k</th>";
    }
    $data .= "        </tr>
                  </thead>
                  <tbody>
                  </tbody>
                
              </table>
            </div>
              
          </div>";
    return $data;
}

function tabeldetailpajak($tampilkolom, $idtabel, $arrtotal)
{
    $banyakkolom = count($tampilkolom);
    $colspan    = $banyakkolom - 2;
    $total      = $arrtotal["total"];
    $pajak      = $arrtotal["pajak"];
    $grandtotal = $arrtotal["grandtotal"];

    $data = "<div class='row'>
                <div class='col-md-12'>
                <table id='$idtabel' class='table table-striped table-bordered' style='width: 100%'>
                  <thead>
                      <tr>";
    foreach ($tampilkolom as $k) {
        $data .= "<th>$k</th>";
    }
    $data .= "        </tr>
                  </thead>
                  <tbody>
                  </tbody>
                  <tfoot>
                   <tr>
                    <td colspan='$colspan'></td>
                    <td style='text-align:right'><b>Total</b></td>
                   <td id='sumtotal' style='text-align:right'><b>$total</b></td>
                   </tr>
                   <tr>
                    <td colspan='$colspan'></td>
                    <td style='text-align:right'><b>Pajak</b></td>
                   <td id='sumpajak' style='text-align:right'><b>$pajak</b></td>
                   </tr>
                   <tr>
                    <td colspan='$colspan'></td>
                    <td style='text-align:right'><b>Grand Total</b></td>
                   <td id='sumgrandtotal' style='text-align:right'><b>$grandtotal</b></td>
                   </tr>
                  </tfoot>
              </table>
            </div>
              
          </div>";
    return $data;
}
function tabelbiasa($tampilkolom, $idtabel)
{
    $data = "<div class='row'>
            <div class='col-md-12'>
            <table id='$idtabel' class='table table-bordered'
                  style='width: 100%'>
                  <thead>
                      <tr>";
    foreach ($tampilkolom as $k) {
        $data .= "<th>$k</th>";
    }
    $data .= "        </tr>
                  </thead>
                  <tbody>
                  </tbody>
                 
              </table>
            </div>
              
          </div>";
    return $data;
}

function tabeldetailInputHarga($tampilkolom, $idtabel)
{
    $data = "<div class='row'>
            <div class='col-md-12'>
            <table id='$idtabel' class='table table-striped table-bordered'
                  style='width: 100%'>
                  <thead>
                      <tr>";
    foreach ($tampilkolom as $k) {
        $data .= "<th>$k</th>";
    }
    $data .= "        </tr>
                  </thead>
                  <tbody>
                  </tbody>
                   <tfoot>
                   
                  </tfoot>
              </table>
            </div>
              
          </div>";
    return $data;
}

function tabeldetail2($tampilkolom, $idtabel, $arrtotal)
{
    $banyakkolom = count($tampilkolom);
    $colspan    = $banyakkolom - 2;
    $total      = $arrtotal["total"];

    $data = "<div class='row'>
            <div class='col-md-12'>
            <table id='$idtabel' class='table table-striped table-bordered'
                  style='width: 100%'>
                  <thead>
                      <tr>";
    foreach ($tampilkolom as $k) {
        $data .= "<th>$k</th>";
    }
    $data .= "        </tr>
                  </thead>
                  <tbody>
                  </tbody>
                   <tfoot>
                   <tr>
                    <td colspan='$colspan'></td>
                    <td style='text-align:right'><b>Total</b></td>
                   <td id='sumtotal' style='text-align:right'><b>$total</b></td>
                   </tr>
                  </tfoot>
              </table>
            </div>
              
          </div>";
    return $data;
}

function tabelform($tampilkolom, $idtabel)
{
    $banyakkolom = count($tampilkolom);
    $colspan    = $banyakkolom - 2;

    $data = "<div class='row'>
            <div class='col-md-12'>
            <table id='$idtabel' class='table  table-bordered'
                  style='width: 100%'>
                  <thead>
                      <tr>";
    foreach ($tampilkolom as $k) {
        $data .= "<th>$k</th>";
    }
    $data .= "        </tr>
                  </thead>
                  <tbody>
                  </tbody>
                  
              </table>
            </div>
              
          </div>";
    return $data;
}

function HeaderTemplateWithBack($judul)
{

    $data = "<div class='panel panel-" . PANEL_COLORTHEME . "' data-sortable-id='form-stuff-9' style='margin:20px'>
    <!-- begin panel-heading -->
    <div class='panel-heading'>
      <div class='panel-heading-btn'>
        <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-default' data-click='panel-expand'><i class='fa fa-expand'></i></a>
        <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-success' data-click='panel-reload'><i class='fa fa-redo'></i></a>
        <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-warning' data-click='panel-collapse'><i class='fa fa-minus'></i></a>
        <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-danger closeit' data-click='panel-remove'><i class='fa fa-times'></i></a>
      </div>
      <h4 class='panel-title'>
      <a href='javascript:history.back()' class='btn btn-success btn-icon btn-circle btn-sm'>
  <i class='fas fa-arrow-left'></i>
  </a> &nbsp;&nbsp;
      $judul</h4>
    </div>";

    return $data;
}

function cek_idold($data)
{
    $CI = &get_instance();
    $CI->db->trans_begin();
    $iddivisi = $CI->session->userdata("iddivisi");
    $ce = $CI->db->query("select * from temp_id where iddivisi='$iddivisi'")->num_rows();
    if ($ce == 0) {
        $dn = ["iddivisi" => $iddivisi];
        $CI->db->insert("temp_id", $dn);
    }

    $next = $CI->db->query("select ifnull($data,0) + 1 as nomor from temp_id where iddivisi='$iddivisi' ")->row_array();
    $nomor = $next["nomor"];
    $CI->db->query("update temp_id set $data=$nomor where iddivisi='$iddivisi'");

    $CI->db->trans_commit();
    return $nomor;
}

function cek_id_oldd()
{
    $CI = &get_instance();
    $ce = $CI->db->query("select ifnull(global,0)+1 as jos from temp_id where id=1")->row_array();
    $global = $ce["jos"];
    $CI->db->query("update temp_id set global=$global where id=1");
    return $global;
}

function cek_id(){
    $CI = & get_instance();
    $data = [];
    $data["ket"] = date("Y-m-d H:i:s");
    $CI->db->insert('new_tempid',$data);
    $last_id = $CI->db->insert_id();
    return $last_id;
}

function checkStokExist($kode)
{
    $CI = &get_instance();
    $cek = $CI->db->query("select * from m_barang where kode=\"$kode\" and isdeleted=0")->num_rows();
    if ($cek == 0) {
        return true;
    } else {
        return false;
    }
}
function infodivisi_old($iddivisi)
{
    $CI = &get_instance();
    $idaplikasi = getIdAplikasi();

    $kk = $CI->db->query("select *,aplikasi as name from m_otoritasaplikasi where id='$idaplikasi'")->row_array();
    return $kk;
}
function infodivisi($iddivisi)
{
    $CI = &get_instance();

    $kk = $CI->db->query("select * from divisi where id='$iddivisi'")->row_array();
    return $kk;
}

function getSAwalBulan($idakun, $bulan = NULL, $tahun = NULL, $iddivisi = null)
{



    // //echo logTime("Get S Awal Bulan");

    $CI = &get_instance();
    // $iddivisi = $CI->session->userdata("iddivisi");

    if ($bulan == NULL) {
        $bulan = date("m");
    }

    if ($tahun == NULL) {
        $tahun = date("Y");
    }

    // echo "kedua --> $bulan, $tahun";



    // $bulan = date("n");
    // $tahun = date("Y");
    //saldo awal ambil dari saldo akhir bulan kemarin..
    // if ($bulan == "1") {
    //     $tahun = $tahun - 1;
    //     $bulan = "12";
    // } else {
    //     $bulan = $bulan - 1;
    // }

    $query = "select ifnull(s_awal,0) as saldo from bb_bulanan where idakun='$idakun' and bulan='$bulan' and tahun='$tahun' and iddivisi='$iddivisi'";

    $dx = $CI->db->query($query);
    //  echo $CI->db->last_query();
    if ($dx->num_rows() == 0) {
        $hasil = 0;
    } else {
        $ck = $dx->row_array();
        $hasil = $ck["saldo"];
    }

    // //echo logTime("Finish Get S Awal Bulan");
    return $hasil;
}

function getSAwalBulanCalc($idakun, $bulan, $tahun, $iddivisi)
{
    $CI = &get_instance();


    //saldo awal ambil dari saldo akhir bulan kemarin..
    if ($bulan == "1") {
        $tahun = $tahun - 1;
        $bulan = "12";
    } else {
        $bulan = $bulan - 1;
    }

    $query = "select ifnull(s_akhir,0) as saldo from bb_bulanan where idakun='$idakun' and bulan=$bulan and tahun=$tahun and iddivisi='$iddivisi'";

    $dx = $CI->db->query($query);
    if ($dx->num_rows() == 0) {
        $hasil = 0;
    } else {
        $ck = $dx->row_array();
        $hasil = $ck["saldo"];
    }
    return $hasil;
}

function totDK($idakun, $dk, $bulan, $tahun, $iddivisi)
{

    // //echo logTime("Start Tot DK");

    $CI = &get_instance();
    // $iddivisi = $CI->session->userdata("iddivisi");
    // $bulan = date("n");
    // $tahun = date("Y");

    $kondisi = "and iddivisi='$iddivisi'";

    $query = "select sum(ifnull(nominal,0)) as saldo from det_bukubesar where idakun='$idakun' and dk='$dk' and YEAR(tglposting)='$tahun'
            and MONTH(tglposting)='$bulan' $kondisi";

    $dt = $CI->db->query($query)->row_array();

    // //echo logTime("Finish Tot DK");
    return $dt["saldo"];
}

function totDKCalc($idakun, $dk, $bulan, $tahun, $iddivisi)
{
    $CI = &get_instance();

    $kondisi = "and iddivisi='$iddivisi'";

    $query = "select sum(ifnull(nominal,0)) as saldo from det_bukubesar where idakun='$idakun' and dk='$dk' and YEAR(tglposting)='$tahun'
            and MONTH(tglposting)='$bulan' $kondisi";

    // echo $query;
    $dt = $CI->db->query($query)->row_array();
    return $dt["saldo"];
}

function akunshow($idlevel)
{
    $CI = &get_instance();
    //c.nokat,ABS(b.urut),ABS(a.noakun)" => "asc","a.noakun"=>"asc
    $query = "select a.*,concat(c.nokat,b.urut,'.',a.noakun,' - ',a.akun) as akunkomplit,d.ap
            from m_akun a
            left join m_urutbb b on b.id=a.idurut
            left join m_kategoribb c on c.id=b.idkat
            left join m_ap d on d.id=a.idap
            left join
            (
              select * from disableaksesbb where idlevel='$idlevel'
            ) e on a.id=e.idakun
            where (e.isdisable <> 'Y' || e.isdisable IS NULL) and a.isdeleted=0 
            order by c.nokat,ABS(b.urut),ABS(a.noakun),a.noakun asc";

    $hasil = $CI->db->query($query)->result_array();

    return $hasil;
}

function akunshowMotoris()
{
    $CI = &get_instance();
    //c.nokat,ABS(b.urut),ABS(a.noakun)" => "asc","a.noakun"=>"asc
    $kasPenjualanSales = getAkunBB("kaspenjualansales");
    $penjualan = getAkunBB("penjualan");
    $query = "select a.*,concat(c.nokat,b.urut,'.',a.noakun,' - ',a.akun) as akunkomplit,d.ap
            from m_akun a
            left join m_urutbb b on b.id=a.idurut
            left join m_kategoribb c on c.id=b.idkat
            left join m_ap d on d.id=a.idap
            where a.isdeleted=0 and (a.id = '$kasPenjualanSales' or a.id= '$penjualan')
            order by c.nokat,ABS(b.urut),ABS(a.noakun),a.noakun asc";

    //    echo $query;
    $hasil = $CI->db->query($query)->result_array();

    return $hasil;
}

function barangShow()
{

    $CI = &get_instance();

    $query = "SELECT a.id,CONCAT(a.kode,' - ',a.nama) AS barang FROM m_barang a 

    WHERE a.isdeleted=0
    ";

    $hasil = $CI->db->query($query)->result_array();

    return $hasil;
}
function barangShowBibitPakan()
{

    $CI = &get_instance();

    $idkelompokbibit = getIdKelompokBarang("BIBIT");
    $idkelompokpakan = getIdKelompokBarang("PAKAN");

    $query = "SELECT a.id,CONCAT(a.kode,' - ',a.nama) AS barang FROM m_barang a 
    left join m_kelompokbarang d on a.idkelompok=d.id

    WHERE a.isdeleted=0 AND (d.id='$idkelompokbibit' or d.id='$idkelompokpakan')";

    $hasil = $CI->db->query($query)->result_array();

    return $hasil;
}
function barangShowIkan()
{

    $CI = &get_instance();

    $idkelompokikan = getIdKelompokBarang("IKAN");

    $query = "SELECT a.id,CONCAT(a.kode,' - ',a.nama) AS barang FROM m_barang a 
    left join m_kelompokbarang d on a.idkelompok=d.id

    WHERE a.isdeleted=0 AND d.id='$idkelompokikan' ";

    $hasil = $CI->db->query($query)->result_array();

    return $hasil;
}

function barangShowIkanOutlet()
{

    $CI = &get_instance();

    $idkelompokikan = getIdKelompokBarang("STOK OUTLET");

    $query = "SELECT a.id,CONCAT(a.kode,' - ',a.nama) AS barang FROM m_barang a 
    left join m_kelompokbarang d on a.idkelompok=d.id

    WHERE a.isdeleted=0 AND d.id='$idkelompokikan' ";

    $hasil = $CI->db->query($query)->result_array();

    return $hasil;
}

function itemcafeShow()
{

    $CI = &get_instance();

    $query = "SELECT a.id,CONCAT(a.kode,' - ',a.nama) AS barang FROM m_itemkitchen a 
    WHERE a.isdeleted=0";

    $hasil = $CI->db->query($query)->result_array();

    return $hasil;
}

function itemSCShow()
{

    $CI = &get_instance();

    $query = "SELECT a.id,CONCAT(a.kode,' - ',a.nama) AS barang FROM m_guideservice a 
    WHERE a.isdeleted=0";

    $hasil = $CI->db->query($query)->result_array();

    return $hasil;
}
function itemMekanikShow()
{

    $CI = &get_instance();

    $query = "SELECT a.id,CONCAT(a.kode,' - ',a.nama) AS barang FROM m_mekanik a 
    WHERE a.isdeleted=0";

    $hasil = $CI->db->query($query)->result_array();

    return $hasil;
}

function guideShow()
{

    $CI = &get_instance();

    $query = "SELECT a.id,CONCAT(a.kode,' - ',a.nama) AS barang FROM m_guideservice a 
    WHERE a.isdeleted=0";

    $hasil = $CI->db->query($query)->result_array();

    return $hasil;
}

function roomShow()
{

    $CI = &get_instance();

    $query = "SELECT a.id,CONCAT(a.kode,' - ',a.nama) AS barang FROM m_rooms a 
    WHERE a.isdeleted=0";

    $hasil = $CI->db->query($query)->result_array();

    return $hasil;
}

function teamShow()
{

    $CI = &get_instance();

    $query = "SELECT a.id,a.nama AS team FROM m_team a 
    WHERE a.isdeleted=0";

    $hasil = $CI->db->query($query)->result_array();

    return $hasil;
}

function paketShow()
{

    $CI = &get_instance();

    $query = "SELECT a.id,CONCAT(a.nobukti,' - ',a.nama) AS barang FROM t_paket a 
    WHERE a.isdeleted=0";

    $hasil = $CI->db->query($query)->result_array();

    return $hasil;
}

function pelangganShow()
{

    $CI = &get_instance();
    if (COMPANY_ID == "PUTRA CITRA UTAMA") {
        $query = "SELECT a.id,CONCAT(a.kode,' - ',a.namalengkap) AS pelanggan FROM m_pelanggan a 
    WHERE a.isdeleted=0";
    } else {
        $query = "SELECT a.id,CONCAT(a.kode,' - ',a.namalengkap) AS pelanggan FROM m_pelanggan a 
        WHERE a.isdeleted=0";
    }



    $hasil = $CI->db->query($query)->result_array();

    return $hasil;
}

function barangShowOne($idbarang)
{
    $CI = &get_instance();
    $query = "SELECT a.id,CONCAT(a.kode,' - ',a.nama) AS barang,a.nama as justbarang,
    b.satuan,a.idsatuan,a.idkategori,a.idtype,a.idkelompok,c.kelompokbarang
    FROM m_barang a 
    left join m_satuanbarang b on a.idsatuan=b.id
    left join m_kelompokbarang c on a.idkelompok=c.id
    WHERE a.isdeleted=0 and a.id='$idbarang'";
    $hasil = $CI->db->query($query)->row_array();
    // echo $CI->db->last_query();
    return $hasil;
}

function itemKitchenShowOne($idbarang)
{
    $CI = &get_instance();
    $query = "SELECT a.id,CONCAT(a.kode,' - ',a.nama) AS barang,a.nama as justbarang,b.satuan,idsatuan,idkategori,idtype FROM m_itemkitchen a left join m_satuanbarang b on a.idsatuan=b.id
    WHERE a.isdeleted=0 and a.id='$idbarang'";
    $hasil = $CI->db->query($query)->row_array();
    return $hasil;
}

function SGShowOne($idbarang)
{
    $CI = &get_instance();
    $query = "SELECT a.id,CONCAT(a.kode,' - ',a.nama) AS barang,a.nama as justbarang,b.satuan,idsatuan,idkategori,idtype FROM m_guideservice a left join m_satuanbarang b on a.idsatuan=b.id
    WHERE a.isdeleted=0 and a.id='$idbarang'";
    $hasil = $CI->db->query($query)->row_array();
    return $hasil;
}
function MekanikShowOne($idmekanik)
{
    $CI = &get_instance();
    $query = "SELECT a.id,CONCAT(a.kode,' - ',a.nama) AS barang,a.nama as justbarang,b.satuan,idsatuan,idkategori,idtype FROM m_mekanik a left join m_satuanbarang b on a.idsatuan=b.id
    WHERE a.isdeleted=0 and a.id='$idmekanik'";
    $hasil = $CI->db->query($query)->row_array();
    return $hasil;
}

function RoomShowOne($idbarang)
{
    $CI = &get_instance();
    $query = "SELECT a.id,CONCAT(a.kode,' - ',a.nama) AS barang,a.nama as justbarang,b.satuan,idsatuan,idkategori,idtype FROM m_rooms a left join m_satuanbarang b on a.idsatuan=b.id
    WHERE a.isdeleted=0 and a.id='$idbarang'";
    $hasil = $CI->db->query($query)->row_array();
    return $hasil;
}

function TeamShowOne($idteam)
{
    $CI = &get_instance();
    $query = "SELECT a.id,a.nama AS team,a.nama as justbarang FROM m_team a 
    WHERE a.isdeleted=0 and a.id='$idteam'";
    $hasil = $CI->db->query($query)->row_array();
    return $hasil;
}

function PaketShowOne($idpaket)
{
    $CI = &get_instance();
    $query = "select nama from t_paket where id='$idpaket'";
    $hasil = $CI->db->query($query)->row_array();
    return $hasil;
}

function suplierShowOne($idsuplier)
{
    $CI = &get_instance();
    $query = "SELECT a.id,CONCAT(a.kode,' - ',a.nama) AS suplier FROM m_suplier a 
    WHERE a.isdeleted=0 and id='$idsuplier'";
    $hasil = $CI->db->query($query)->row_array();
    return $hasil;
}

function pelangganShowOne($idpelanggan)
{
    $CI = &get_instance();
    if (COMPANY_ID == "PUTRA CITRA UTAMA") {
        $query = "SELECT a.id,CONCAT(a.kode,' - ',a.namalengkap) AS pelanggan FROM m_pelanggan a 
        WHERE a.isdeleted=0 and id='$idpelanggan'";
        $hasil = $CI->db->query($query)->row_array();
    } else {
        $query = "SELECT a.id,CONCAT(a.kode,' - ',a.namalengkap) AS pelanggan FROM m_pelanggan a 
        WHERE a.isdeleted=0 and id='$idpelanggan'";
        $hasil = $CI->db->query($query)->row_array();
    }

    return $hasil;
}


function hitungSaldoAkhir($idakun, $sawal, $DK, $nominal)
{
    $dt = getnoakunkomplit($idakun);
    //echo $DK;
    $ap = $dt["ap"];

    if ($ap == "AKTIVA") {
        if ($DK == "1") {
            $sakhir = $sawal + $nominal;
        } elseif ($DK == "2") {
            $sakhir = $sawal - $nominal;
        }
    } elseif ($ap == "PASIVA") {
        if ($DK == "1") {
            $sakhir = $sawal - $nominal;
        } elseif ($DK == "2") {
            $sakhir = $sawal + $nominal;
        }
    }

    return $sakhir;
}

function getNobuktiLog($jenis, $dt)
{
    // echo "ini jenis $jenis";
    if ($jenis == "order") {
        $nobukti = $dt->buktiorder;
    } elseif ($jenis == "returbeli") {
        $nobukti = $dt->buktireturbeli;
    } elseif ($jenis == "returjual") {
        $nobukti = $dt->buktireturjual;
    } elseif ($jenis == "stokopname") {
        $nobukti = $dt->buktiopname;
    } elseif ($jenis == "terima") {
        $nobukti = $dt->buktiterima;
    } elseif ($jenis == "jual") {
        $nobukti = $dt->buktijual;
    } elseif ($jenis == "beli") {
        $nobukti = $dt->buktibeli;
    } elseif ($jenis == "pindah") {
        $nobukti = $dt->buktipindah;
    } elseif ($jenis == "masuk") {
        $nobukti = $dt->buktimasuk;
    } elseif ($jenis == "retur") {
        $nobukti = $dt->buktiretur;
    }

    return $nobukti;
}

function hitungSaldoAkhirBarang($sawal, $DK, $qty)
{
    if ($DK == "D") {
        $sakhir = $sawal + $qty;
    } else {
        $sakhir = $sawal - $qty;
    }

    return $sakhir;
}

function tglX2Indonesia($tanggal, $jenis = NULL)
{

    if ($jenis == NULL) {
        $jenis = "2";
    }

    if ($tanggal != "0000-00-00" && $tanggal != "") {
        $hari = convHari2($tanggal);
        $tgl = date('d', strtotime($tanggal));
        $bl = date('n', strtotime($tanggal));
        $bulan = blnIndo($bl, $jenis);
        //echo $bulan;
        $tahun = date("Y", strtotime($tanggal));

        $allday = $tgl . " " . $bulan . " " . $tahun;
    } else {
        $allday = "";
    }



    return $allday;
}
function tglX2Indonesia2($tanggal, $jenis = NULL)
{

    if ($jenis == NULL) {
        $jenis = "2";
    }

    if ($tanggal != "0000-00-00" && $tanggal != "") {
        $hari = convHari2($tanggal);
        $tgl = date('d', strtotime($tanggal));
        $bl = date('n', strtotime($tanggal));
        $bulan = blnIndo($bl, $jenis);
        //echo $bulan;
        $tahun = date("y", strtotime($tanggal));

        $allday = $tgl . " " . $bulan . " " . $tahun;
    } else {
        $allday = "";
    }



    return $allday;
}

function tglHariIndonesia($tanggal)
{
    $hari = convHari2($tanggal);
    $tgl = date('d', strtotime($tanggal));
    $bl = date('n', strtotime($tanggal));
    $bulan = blnIndo($bl, "2");
    //echo $bulan;
    $tahun = date("Y", strtotime($tanggal));

    $allday = $hari . ", " . $tgl . " " . $bulan . " " . $tahun;
    return $allday;
}

function convHari2($tanggal)
{
    $day = date("l", strtotime($tanggal));
    $hari = "";
    if ($day == "Monday") {
        $hari = "Senin";
    } elseif ($day == "Tuesday") {
        $hari = "Selasa";
    } elseif ($day == "Wednesday") {
        $hari = "Rabu";
    } elseif ($day == "Thursday") {
        $hari = "Kamis";
    } elseif ($day == "Friday") {
        $hari = "Jumat";
    } elseif ($day == "Saturday") {
        $hari = "Sabtu";
    } elseif ($day == "Sunday") {
        $hari = "Minggu";
    }
    return $hari;
}

function getSAkhirBulan($saldoawal, $debet, $kredit, $ap)
{


    // //echo logTime("Start getSAkhirBulan");

    $CI = &get_instance();
    if ($ap == "AKTIVA") {
        $saldo = $saldoawal + ($debet - $kredit);
    } else {
        $saldo = $saldoawal + ($kredit - $debet);
    }

    // //echo logTime("Finish getSAkhirBulan");
    return $saldo;
}

function infoAkun($idakun, $divisi, $bl = NULL, $th = NULL)
{
    $CI = &get_instance();
    if ($bl == NULL) {
        $bl = date("m");
    }
    if ($th == NULL) {
        $th = date("Y");
    }

    $iddivisi = $CI->session->userdata("iddivisi");

    $akun = getnoakunkomplit($idakun);
    $ap = $akun["ap"];
    $namaakun = $akun["akunkomplit"];

    $saldoawal  = getSAwalBulan($idakun, $bl, $th, $iddivisi);
    $debet      = totDK($idakun, "1", $bl, $th, $iddivisi);
    $kredit     = totDK($idakun, "2", $bl, $th, $iddivisi);
    $saldoakhir = getSAkhirBulan($saldoawal, $debet, $kredit, $ap);

    $show = "<div class='row'>";
    $show .= " <div class='col-md-6'>";
    $show .= plaintext("Akun", $namaakun);
    $show .= plaintext("Divisi", $divisi);
    $show .= plaintext("Saldo Awal", convMoney($saldoawal));
    $show .= " </div>";

    $show .= " <div class='col-md-6'>";
    $show .= plaintext("Debet", convMoney($debet));
    $show .= plaintext("Kredit", convMoney($kredit));
    $show .= plaintext("Saldo Akhir", convMoney($saldoakhir));
    $show .= " </div>";

    $show .= "</div>";

    return $show;
}

function infoAkunAPI($idakun, $iduser, $bl, $th)
{

    $akun = getnoakunkomplit($idakun);
    $ap = $akun["ap"];
    $namaakun = $akun["akunkomplit"];

    $saldoawal  = getSAwalBulan($idakun, $bl, $th, $iduser);
    $debet      = totDK($idakun, "1", $bl, $th, $iduser);
    $kredit     = totDK($idakun, "2", $bl, $th, $iduser);
    $saldoakhir = getSAkhirBulan($saldoawal, $debet, $kredit, $ap);

    $hasil = array(
        "namaakun" => $namaakun,
        "saldoawal" => $saldoawal,
        "debet" => $debet,
        "kredit" => $kredit,
        "saldoakhir" => $saldoakhir,

    );

    return $hasil;
}

function infoAkunMotoris($idakun, $iduser, $bl = NULL, $th = NULL)
{

    $infoUser = getInfoUser($iduser); // infodivisi($iddivisi);
    $nama = $infoUser["namadepan"] . " " . $infoUser["namabelakang"];

    $CI = &get_instance();
    if ($bl == NULL) {
        $bl = date("m");
    }
    if ($th == NULL) {
        $th = date("Y");
    }


    $akun = getnoakunkomplit($idakun);
    $ap = $akun["ap"];
    $namaakun = $akun["akunkomplit"];

    $saldoawal  = getSAwalBulan($idakun, $bl, $th, $iduser);
    $debet      = totDK($idakun, "1", $bl, $th, $iduser);
    $kredit     = totDK($idakun, "2", $bl, $th, $iduser);
    $saldoakhir = getSAkhirBulan($saldoawal, $debet, $kredit, $ap);

    $show = "<div class='row'>";
    $show .= " <div class='col-md-6'>";
    $show .= plaintext("Akun", $namaakun);
    $show .= plaintext("Pegawai", $nama);
    $show .= plaintext("Saldo Awal", convMoney($saldoawal));
    $show .= " </div>";

    $show .= " <div class='col-md-6'>";
    $show .= plaintext("Debet", convMoney($debet));
    $show .= plaintext("Kredit", convMoney($kredit));
    $show .= plaintext("Saldo Akhir", convMoney($saldoakhir));
    $show .= " </div>";

    $show .= "</div>";

    return $show;
}

function getLimitStok($idbarang, $iddivisi)
{
    $CI = &get_instance();
    $dt = $CI->db->query("select * from limitstok where idbarang='$idbarang' and iddivisi='$iddivisi' and isdeleted=0");
    // echo $CI->db->last_query();
    if ($dt->num_rows() == 0) {
        $limit = -1;
    } else {
        $hasil = $dt->row_array();
        $limit = $hasil["limit"];
    }

    return $limit;
}


function getAkumBarang($idbarang, $iddivisi, $bl = NULL, $th = NULL)
{
    $CI = &get_instance();
    if ($bl == NULL) {
        $bl = date("m");
    }

    if ($th == NULL) {
        $th = date("Y");
    }


    $dt = $CI->db->query("select * from stok_bulanan where idbarang='$idbarang' and iddivisi='$iddivisi' and bulan='$bl' and tahun='$th'");
    // echo $CI->db->last_query();
    if ($dt->num_rows() == 0) {
        $hasil = ["s_awal" => "0", "debet" => "0", "kredit" => "0", "s_akhir" => "0", "belirata2" => "0", "jualrata2" => "0", "modified" => "", "hargaperpcs" => 0, "grandtotal" => 0];
    } else {
        $hasil = $dt->row_array();
    }

    return $hasil;
}

function getNilaiStok($bulan, $tahun)
{
    $CI = &get_instance();
    $nilaiStok = $CI->db->query("select sum(grandtotal) as grandtotal from stok_bulanan where bulan=$bulan and tahun=$tahun")->row_array();
    // echo $CI->db->last_query();
    return $nilaiStok["grandtotal"];
}

function getNilaiStokBarang($idbarang)
{
    $CI = &get_instance();
    $nilaiStok = $CI->db->query("select nilaiakhir as grandtotal from hargaperpcs where idbarang='$idbarang' order by id desc limit 1")->row_array();
    return $nilaiStok["grandtotal"];
}

function getAkumItem($idbarang, $iddivisi, $bl = NULL, $th = NULL)
{
    $CI = &get_instance();
    if ($bl == NULL) {
        $bl = date("m");
    }

    if ($th == NULL) {
        $th = date("Y");
    }


    $dt = $CI->db->query("select * from stokkitchen_bulanan where idbarang='$idbarang' and iddivisi='$iddivisi' and bulan='$bl' and tahun='$th'");
    //echo $CI->db->last_query();
    if ($dt->num_rows() == 0) {
        $hasil = [
            "s_awal" => "0", "debet" => "0", "kredit" => "0", "s_akhir" => "0",
            "n_awal" => "0", "n_debet" => "0", "n_kredit" => "0", "n_akhir" => "0",
        ];
    } else {
        $hasil = $dt->row_array();
    }



    return $hasil;
}

function getAkumSC($idbarang, $iddivisi, $bl = NULL, $th = NULL)
{
    $CI = &get_instance();
    if ($bl == NULL) {
        $bl = date("m");
    }

    if ($th == NULL) {
        $th = date("Y");
    }


    $dt = $CI->db->query("select * from sg_bulanan where idbarang='$idbarang' and iddivisi='$iddivisi' and bulan='$bl' and tahun='$th'");
    //echo $CI->db->last_query();
    if ($dt->num_rows() == 0) {
        $hasil = [
            "s_awal" => "0", "debet" => "0", "kredit" => "0", "s_akhir" => "0",
            "n_awal" => "0", "n_debet" => "0", "n_kredit" => "0", "n_akhir" => "0",
        ];
    } else {
        $hasil = $dt->row_array();
    }



    return $hasil;
}

function getAkumMekanik($idmekanik, $iddivisi, $bl = NULL, $th = NULL)
{
    $CI = &get_instance();
    if ($bl == NULL) {
        $bl = date("m");
    }

    if ($th == NULL) {
        $th = date("Y");
    }


    $dt = $CI->db->query("select * from mekanik_bulanan where idmekanik='$idmekanik' and iddivisi='$iddivisi' and bulan='$bl' and tahun='$th'");
    //echo $CI->db->last_query();
    if ($dt->num_rows() == 0) {
        $hasil = [
            "s_awal" => "0", "debet" => "0", "kredit" => "0", "s_akhir" => "0",
            "n_awal" => "0", "n_debet" => "0", "n_kredit" => "0", "n_akhir" => "0",
        ];
    } else {
        $hasil = $dt->row_array();
    }



    return $hasil;
}

function getAkumRoom($idbarang, $iddivisi, $bl = NULL, $th = NULL)
{
    $CI = &get_instance();
    if ($bl == NULL) {
        $bl = date("m");
    }

    if ($th == NULL) {
        $th = date("Y");
    }


    $dt = $CI->db->query("select * from room_bulanan where idbarang='$idbarang' and iddivisi='$iddivisi' and bulan='$bl' and tahun='$th'");
    //echo $CI->db->last_query();
    if ($dt->num_rows() == 0) {
        $hasil = [
            "s_awal" => "0", "debet" => "0", "kredit" => "0", "s_akhir" => "0",
            "n_awal" => "0", "n_debet" => "0", "n_kredit" => "0", "n_akhir" => "0",
        ];
    } else {
        $hasil = $dt->row_array();
    }



    return $hasil;
}

function getAkumTeam($idteam, $iddivisi, $bl = NULL, $th = NULL)
{
    $CI = &get_instance();
    if ($bl == NULL) {
        $bl = date("m");
    }

    if ($th == NULL) {
        $th = date("Y");
    }


    $dt = $CI->db->query("select * from team_bulanan where idteam='$idteam' and iddivisi='$iddivisi' and bulan='$bl' and tahun='$th'");
    //echo $CI->db->last_query();
    if ($dt->num_rows() == 0) {
        $hasil = [
            "s_awal" => "0", "debet" => "0", "kredit" => "0", "s_akhir" => "0",
            "n_awal" => "0", "n_debet" => "0", "n_kredit" => "0", "n_akhir" => "0",
        ];
    } else {
        $hasil = $dt->row_array();
    }



    return $hasil;
}

function getAkumPaket($idbarang, $iddivisi, $bl = NULL, $th = NULL)
{
    $CI = &get_instance();
    if ($bl == NULL) {
        $bl = date("m");
    }

    if ($th == NULL) {
        $th = date("Y");
    }


    $dt = $CI->db->query("select * from paket_bulanan where idbarang='$idbarang' and iddivisi='$iddivisi' and bulan='$bl' and tahun='$th'");
    //echo $CI->db->last_query();
    if ($dt->num_rows() == 0) {
        $hasil = [
            "s_awal" => "0", "debet" => "0", "kredit" => "0", "s_akhir" => "0",
            "n_awal" => "0", "n_debet" => "0", "n_kredit" => "0", "n_akhir" => "0",
        ];
    } else {
        $hasil = $dt->row_array();
    }



    return $hasil;
}



function templateExcel()
{
    $hs = array();
    $hs["noborder"] = array(
        'borders' => array(
            'allborders' => array(
                'style' => PHPExcel_Style_Border::BORDER_NONE
            )
        )
    );
    $hs["allborder"] = array(
        'borders' => array(
            'allborders' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN
            )
        )
    );
    $hs["RLborder"] = array(
        'borders' => array(
            'right' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN
            ),
            'left' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN
            )
        )
    );
    $hs["Rborder"] = array(
        'borders' => array(
            'right' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN
            )
        )
    );
    $hs["topborderdoble"] = array(
        'borders' => array(
            'top' => array(
                'style' => PHPExcel_Style_Border::BORDER_DOUBLE
            )
        )
    );
    $hs["bottomborderthin"] = array(
        'borders' => array(
            'bottom' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN
            )
        )
    );
    $hs["lborder"] = array(
        'borders' => array(
            'left' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN
            )
        )
    );
    $hs["fontbold"] =  array(
        'font'  => array(
            'bold'  => true,
            'size'  => 11,
            'name'  => 'Calibri'
        )
    );
    $hs["fontbold13"] = array(
        'font'  => array(
            'bold'  => true,
            'size'  => 13,
            'name'  => 'Calibri'
        )
    );
    $hs["fontbold14"] = array(
        'font'  => array(
            'bold'  => true,
            'size'  => 14,
            'name'  => 'Calibri'
        )
    );
    $hs["center"] = array(
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        )
    );
    $hs["left"] = array(
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
        )
    );

    $hs["backgroundmerah"] = array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'startcolor' => array(
            'rgb' => 'e74c3c'
        )
    );
    //#e74c3c
    $hs["backgroundkuning"] = array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'startcolor' => array(
            'rgb' => 'f1c40f'
        )
    );
    //##f1c40f
    $hs["backgroundhijau"] = array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'startcolor' => array(
            'rgb' => '2ecc71'
        )
    );
    //###2ecc71
    $hs["backgroundcoklat"] = array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'startcolor' => array(
            'rgb' => 'd35400'
        )
    );
    $hs["backgroundbiru"] = array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'startcolor' => array(
            'rgb' => '489bda'
        )
    );

    return $hs;
}


function cekHarga($harga, $idbarang)
{
    $CI = &get_instance();
    $dx = $CI->db->query("select id from m_typeharga where type='$harga'")->row_array();
    $idtypeharga = $dx["id"];
    $c = $CI->db->query("select harga from hargajualbarang where idbarang='$idbarang' and idtypeharga='$idtypeharga'");
    if ($c->num_rows() > 0) {
        $k = $c->row_array();
        $harga = $k["harga"];
    } else {
        $harga = 0;
    }

    return $harga;
}

function cekHargaSG($harga, $idbarang)
{
    $CI = &get_instance();
    $c = $CI->db->query("select hjual from m_guideservice where id='$idbarang'");
    if ($c->num_rows() > 0) {
        $k = $c->row_array();
        $harga = $k["harga"];
    } else {
        $harga = 0;
    }

    return $harga;
}

function cekHargaKitchen($harga, $idbarang)
{
    $CI = &get_instance();
    $c = $CI->db->query("select hjual from m_itemkitchen where id='$idbarang'");
    if ($c->num_rows() > 0) {
        $k = $c->row_array();
        $harga = $k["harga"];
    } else {
        $harga = 0;
    }

    return $harga;
}

function infoBarang($idbarang, $iddivisi, $bl = NULL, $th = NULL)
{
    $infodivisi = infodivisi($iddivisi);
    $divisi = $infodivisi["name"];

    if ($bl == NULL) {
        $bl = date("m");
    }

    if ($th == NULL) {
        $th = date("Y");
    }


    $dtakum = getAkumBarang($idbarang, $iddivisi, $bl, $th);
    //  print_r($dtakum);

    $hargaperpcs = $dtakum["hargaperpcs"];
    $n = barangShowOne($idbarang);


    $show = "<div class='row'>";
    $show .= " <div class='col-md-3'>";
    $show .= plaintext("Divisi", $divisi);
    $show .= plaintext("Barang", $n["barang"]);
    $show .= plaintext("Satuan Default", $n["satuan"]);


    $show .= " </div>";

    $show .= " <div class='col-md-2'>";
    $show .= plaintext("S.Awal", convMoney($dtakum["s_awal"]));
    $show .= plaintext("Debet", convMoney($dtakum["debet"]));
    $show .= plaintext("Kredit", convMoney($dtakum["kredit"]));
    $show .= plaintext("S.Akhir", convMoney($dtakum["s_akhir"]));
    $show .= " </div>";

    $show .= " <div class='col-md-2'>";
    $show .= plaintext("N.Awal", convMoney($dtakum["s_awal"] * $hargaperpcs));
    $show .= plaintext("Debet", convMoney($dtakum["debet"] * $hargaperpcs));
    $show .= plaintext("Kredit", convMoney($dtakum["kredit"] * $hargaperpcs));
    $show .= plaintext("N.Akhir", convMoney($dtakum["s_akhir"] * $hargaperpcs));
    $show .= " </div>";


    // $show .= " <div class='col-md-2'>";
    // $show .= plaintext("H.Jual 1", convMoney(cekHarga("Harga Umum",$idbarang)));
    // $show .= plaintext("H.Jual 2", convMoney(cekHarga("Harga Karyawan",$idbarang)));
    // // $show .= plaintext("H.Jual 3", convMoney(cekHarga("Harga 3",$idbarang)));
    // $show .= " </div>";

    $show .= " <div class='col-md-2'>";
    $show .= plaintext("H.Rata2", convMoney($dtakum["hargaperpcs"]));
    // $show .= plaintext("Rata2 Jual", convMoney($dtakum["jualrata2"]));
    $show .= plaintext("Updated", $dtakum["modified"]);
    $show .= " </div>";

    $show .= "</div>";

    return $show;
}

function infoProduk($idbarang, $iduser, $bl = NULL, $th = NULL)
{
    $infoUser = getInfoUser($iduser); // infodivisi($iddivisi);
    $nama = (isset($infoUser)) ? $infoUser["namadepan"] . " " . $infoUser["namabelakang"] : "";

    if ($bl == NULL) {
        $bl = date("m");
    }

    if ($th == NULL) {
        $th = date("Y");
    }


    $dtakum = getAkumBarang($idbarang, $iduser, $bl, $th);
    //  print_r($dtakum);

    $hargaperpcs = $dtakum["hargaperpcs"];
    $n = barangShowOne($idbarang);


    $show = "<div class='row'>";
    $show .= " <div class='col-md-3'>";
    $show .= plaintext("Pegawai", $nama);
    $show .= plaintext("Barang", (isset($n)) ?$n["barang"] : "");
    // $show .= plaintext("Satuan Default", $n["satuan"]);


    $show .= " </div>";

    $show .= " <div class='col-md-2'>";
    $show .= plaintext("S.Awal", convMoney($dtakum["s_awal"]));
    $show .= plaintext("Debet", convMoney($dtakum["debet"]));
    $show .= plaintext("Kredit", convMoney($dtakum["kredit"]));
    $show .= plaintext("S.Akhir", convMoney($dtakum["s_akhir"]));
    $show .= " </div>";

    $show .= " <div class='col-md-2'>";
    $show .= plaintext("N.Awal", convMoney($dtakum["s_awal"] * $hargaperpcs));
    $show .= plaintext("Debet", convMoney($dtakum["debet"] * $hargaperpcs));
    $show .= plaintext("Kredit", convMoney($dtakum["kredit"] * $hargaperpcs));
    $show .= plaintext("N.Akhir", convMoney($dtakum["s_akhir"] * $hargaperpcs));
    $show .= " </div>";


    // $show .= " <div class='col-md-2'>";
    // $show .= plaintext("H.Jual 1", convMoney(cekHarga("Harga Umum",$idbarang)));
    // $show .= plaintext("H.Jual 2", convMoney(cekHarga("Harga Karyawan",$idbarang)));
    // // $show .= plaintext("H.Jual 3", convMoney(cekHarga("Harga 3",$idbarang)));
    // $show .= " </div>";

    $show .= " <div class='col-md-2'>";
    $show .= plaintext("H.Rata2", convMoney($dtakum["hargaperpcs"]));
    // $show .= plaintext("Rata2 Jual", convMoney($dtakum["jualrata2"]));
    $show .= plaintext("Updated", $dtakum["modified"]);
    $show .= " </div>";

    $show .= "</div>";

    return $show;
}

function infoBarangAndroid($idbarang, $iddivisi, $bl = NULL, $th = NULL)
{
    $infodivisi = infodivisi($iddivisi);
    $divisi = $infodivisi["name"];

    if ($bl == NULL) {
        $bl = date("m");
    }

    if ($th == NULL) {
        $th = date("Y");
    }


    $dtakum = getAkumBarang($idbarang, $iddivisi, $bl, $th);
    //  print_r($dtakum);

    $hargaperpcs = $dtakum["hargaperpcs"];
    $n = barangShowOne($idbarang);


    $show = "<div class='row'>";
    $show .= " <div class='col-xs-6'>";
    $show .= plaintextAndroid("Divisi", $divisi);
    $show .= plaintextAndroid("Barang", $n["barang"]);
    $show .= plaintextAndroid("Satuan Default", $n["satuan"]);


    $show .= " </div>";

    $show .= " <div class='col-xs-6'>";
    $show .= plaintextAndroid("S.Awal", convMoney($dtakum["s_awal"]));
    $show .= plaintextAndroid("Debet", convMoney($dtakum["debet"]));
    $show .= plaintextAndroid("Kredit", convMoney($dtakum["kredit"]));
    $show .= plaintextAndroid("S.Akhir", convMoney($dtakum["s_akhir"]));
    $show .= " </div>";

    $show .= " </div>";

    $show .= "<hr><div class='row'>";

    $show .= " <div class='col-sm-6'>";
    $show .= plaintextAndroid("N.Awal", convMoney($dtakum["s_awal"] * $hargaperpcs));
    $show .= plaintextAndroid("Debet", convMoney($dtakum["debet"] * $hargaperpcs));
    $show .= plaintextAndroid("Kredit", convMoney($dtakum["kredit"] * $hargaperpcs));
    $show .= plaintextAndroid("N.Akhir", convMoney($dtakum["s_akhir"] * $hargaperpcs));
    $show .= " </div>";


    // $show .= " <div class='col-md-2'>";
    // $show .= plaintextAndroid("H.Jual 1", convMoney(cekHarga("Harga Umum",$idbarang)));
    // $show .= plaintextAndroid("H.Jual 2", convMoney(cekHarga("Harga Karyawan",$idbarang)));
    // // $show .= plaintextAndroid("H.Jual 3", convMoney(cekHarga("Harga 3",$idbarang)));
    // $show .= " </div>";

    $show .= " <div class='col-sm-6'>";
    $show .= plaintextAndroid("H.Rata2", convMoney($dtakum["hargaperpcs"]));
    // $show .= plaintextAndroid("Rata2 Jual", convMoney($dtakum["jualrata2"]));
    $show .= plaintextAndroid("Updated", $dtakum["modified"]);
    $show .= " </div>";

    $show .= "</div>";

    return $show;
}


function showDataProyek($idproyek)
{
    $CI = &get_instance();
    $data = $CI->db->query("SELECT a.*, a.nama as nama, c.text as idowner,
                            a.alamat,d.created as createdhps,d.useri as usercreated,
                            d.userapprove as userapprove, d.time_approved,
                            concat(e.kode,' - ',e.nama) as subklasifikasi
                            FROM m_proyek a
                            LEFT JOIN (select id,nama as text from m_owner where isdeleted=0) c ON a.idowner = c.id
                            left join m_hps d on d.idproyek=a.id
                            left join m_subklasifikasi e on e.id=a.idsubklasifikasi
                            WHERE a.isdeleted = 0 and a.id='$idproyek'")->row_array();
    return $data;
}

function statusHPS($status, $jenis = NULL)
{


    if ($status == "O") {
        $btn = ($jenis == NULL) ? "<button style='margin-top:5px' class='btn btn-danger btn-xs'>DRAFT</button>" : "DRAFT";
    } elseif ($status == "I") {
        $btn = ($jenis == NULL) ? "<button style='margin-top:5px' class='btn btn-warning btn-xs'>WAITING APPROVAL</button>" : "WAITING APPROVAL";
    } elseif ($status == "A") {
        $btn = ($jenis == NULL) ? "<button style='margin-top:5px' class='btn btn-info btn-xs'>APPROVE - ON PROGRESS</button>" : "APPROVE - ON PROGRESS";
    } elseif ($status == "C") {
        $btn = ($jenis == NULL) ? "<button style='margin-top:5px' class='btn btn-success btn-xs'>CLOSE</button>" : "CLOSE";
    } else {
        $btn = "";
    }

    return $btn;
}

function statusProduksi($status, $jenis = NULL)
{


    if ($status == "O") {
        $btn = ($jenis == NULL) ? "<button style='margin-top:5px' class='btn btn-danger btn-xs'>OPEN</button>" : "OPEN";
    } elseif ($status == "I") {
        $btn = ($jenis == NULL) ? "<button style='margin-top:5px' class='btn btn-warning btn-xs'>PROSES PRODUKSI</button>" : "PROSES PRODUKSI";
    } elseif ($status == "C") {
        $btn = ($jenis == NULL) ? "<button style='margin-top:5px' class='btn btn-success btn-xs'>CLOSE</button>" : "CLOSE";
    } else {
        $btn = "";
    }

    return $btn;
}

function infoHPS($idproyek, $jenis = NULL)
{
    $CI = &get_instance();
    $data = showDataProyek($idproyek);

    $show = "<div class='row'>";
    $show .= " <div class='col-md-4'>";
    $show .= plaintext("Sub Klas", $data["subklasifikasi"]);
    $show .= " </div>";
    $show .= "</div>";


    $show .= "<div class='row'>";
    $show .= " <div class='col-md-4'>";
    $show .= plaintext("Owner", $data["idowner"]);
    $show .= plaintext("Tanggal", tglX2Indonesia($data["tglproyek"]));
    $show .= plaintext("Alamat", $data["alamat"]);
    $show .= plaintext("Status", statusHPS($data["status"]), "", "button");
    $show .= " </div>";

    $show .= " <div class='col-md-4'>";
    $show .= plaintext("HPS Awal", convMoneyCustom($data["hps"], 0), "totalHPS");
    if ($jenis == "AKHIR") {
        $show .= plaintext("CCO", convMoneyCustom($data["cco"], 0), "ccoHPS");
        $show .= plaintext("HPS Akhir", convMoneyCustom($data["dpp"], 0), "dppHPS");
        $show .= plaintext("PPN", convMoneyCustom($data["ppn"], 0), "ppnHPS");
        $show .= plaintext("GrandTotal", convMoneyCustom($data["grandtotal"], 0), "grandtotalHPS");
    }

    $show .= " </div>";

    $show .= " <div class='col-md-4'>";
    $show .= plaintext("Created", $data["usercreated"] . " * " . $data["createdhps"]);
    $show .= plaintext("Approved", $data["userapprove"] . " * " . $data["time_approved"]);
    $show .= " </div>";


    $show .= "</div>";

    return $show;
}

function infoPaket($idbarang, $iddivisi, $bl = NULL, $th = NULL)
{
    $infodivisi = infodivisi($iddivisi);
    $divisi = $infodivisi["name"];

    if ($bl == NULL) {
        $bl = date("m");
    }

    if ($th == NULL) {
        $th = date("Y");
    }


    $dtakum = getAkumPaket($idbarang, $iddivisi, $bl, $th);
    //  print_r($dtakum);

    $n = PaketShowOne($idbarang);


    $show = "<div class='row'>";
    $show .= " <div class='col-md-4'>";
    $show .= plaintext("Divisi", $divisi);
    $show .= plaintext("Paket", $n["nama"]);
    // $show .= plaintext("Satuan Default", $n["satuan"]);


    $show .= " </div>";

    $show .= " <div class='col-md-3'>";
    $show .= plaintext("S.Awal", convMoneyCustom($dtakum["s_awal"], 0));
    $show .= plaintext("Debet", convMoneyCustom($dtakum["debet"], 0));
    $show .= plaintext("Kredit", convMoneyCustom($dtakum["kredit"], 0));
    $show .= plaintext("S.Akhir", convMoneyCustom($dtakum["s_akhir"], 0));
    $show .= " </div>";

    $show .= " <div class='col-md-3'>";
    $show .= plaintext("N.Awal", convMoneyCustom($dtakum["n_awal"], 0));
    $show .= plaintext("Debet", convMoneyCustom($dtakum["n_debet"], 0));
    $show .= plaintext("Kredit", convMoneyCustom($dtakum["n_kredit"], 0));
    $show .= plaintext("N.Akhir", convMoneyCustom($dtakum["n_akhir"], 0));

    $show .= " </div>";
    $show .= " </div>";


    //     $show .= " <div class='col-md-2'>";

    //     // $show .= plaintext("H.Jual 2", convMoney(cekHarga("Harga 2",$idbarang)));
    //     // $show .= plaintext("H.Jual 3", convMoney(cekHarga("Harga 3",$idbarang)));
    //     $show .= " </div>";

    //     $show .= " <div class='col-md-2'>";
    //     // $show .= plaintext("Rata2 Beli", convMoney($dtakum["hargaperpcs"]));
    //    // $show .= plaintext("Rata2 Jual", convMoney($dtakum["jualrata2"]));
    //     // $show .= plaintext("Updated", $dtakum["modified"]);
    //     $show .= " </div>";

    $show .= "</div>";

    return $show;
}
function infoTeam($idteam, $iddivisi, $bl = NULL, $th = NULL)
{
    $infodivisi = infodivisi($iddivisi);
    $divisi = $infodivisi["name"];
    if ($bl == NULL) {
        $bl = date("m");
    }

    if ($th == NULL) {
        $th = date("Y");
    }
    $dtakum = getAkumTeam($idteam, $iddivisi, $bl, $th);
    $n = TeamShowOne($idteam);
    $show = "<div class='row'>";
    $show .= " <div class='col-md-4'>";
    $show .= plaintext("Divisi", $divisi);
    $show .= plaintext("Team", $n["team"]);
    $show .= " </div>";
    $show .= " <div class='col-md-3'>";
    $show .= plaintext("S.Awal", convMoneyCustom($dtakum["s_awal"], 0));
    $show .= plaintext("Debet", convMoneyCustom($dtakum["debet"], 0));
    $show .= plaintext("Kredit", convMoneyCustom($dtakum["kredit"], 0));
    $show .= plaintext("S.Akhir", convMoneyCustom($dtakum["s_akhir"], 0));
    $show .= " </div>";
    $show .= " <div class='col-md-3'>";
    $show .= plaintext("N.Awal", convMoneyCustom($dtakum["n_awal"], 0));
    $show .= plaintext("Debet", convMoneyCustom($dtakum["n_debet"], 0));
    $show .= plaintext("Kredit", convMoneyCustom($dtakum["n_kredit"], 0));
    $show .= plaintext("N.Akhir", convMoneyCustom($dtakum["n_akhir"], 0));
    $show .= " </div>";
    $show .= " </div>";
    $show .= "</div>";

    return $show;
}

function infoRoom($idbarang, $iddivisi, $bl = NULL, $th = NULL)
{
    $infodivisi = infodivisi($iddivisi);
    $divisi = $infodivisi["name"];
    if ($bl == NULL) {
        $bl = date("m");
    }

    if ($th == NULL) {
        $th = date("Y");
    }
    $dtakum = getAkumRoom($idbarang, $iddivisi, $bl, $th);
    $n = RoomShowOne($idbarang);
    $show = "<div class='row'>";
    $show .= " <div class='col-md-4'>";
    $show .= plaintext("Divisi", $divisi);
    $show .= plaintext("Barang", $n["barang"]);
    $show .= plaintext("Satuan Default", $n["satuan"]);
    $show .= " </div>";
    $show .= " <div class='col-md-3'>";
    $show .= plaintext("S.Awal", convMoneyCustom($dtakum["s_awal"], 0));
    $show .= plaintext("Debet", convMoneyCustom($dtakum["debet"], 0));
    $show .= plaintext("Kredit", convMoneyCustom($dtakum["kredit"], 0));
    $show .= plaintext("S.Akhir", convMoneyCustom($dtakum["s_akhir"], 0));
    $show .= " </div>";
    $show .= " <div class='col-md-3'>";
    $show .= plaintext("N.Awal", convMoneyCustom($dtakum["n_awal"], 0));
    $show .= plaintext("Debet", convMoneyCustom($dtakum["n_debet"], 0));
    $show .= plaintext("Kredit", convMoneyCustom($dtakum["n_kredit"], 0));
    $show .= plaintext("N.Akhir", convMoneyCustom($dtakum["n_akhir"], 0));
    $show .= " </div>";
    $show .= " </div>";
    $show .= "</div>";

    return $show;
}

function infoSc($idbarang, $iddivisi, $bl = NULL, $th = NULL)
{
    $infodivisi = infodivisi($iddivisi);
    $divisi = $infodivisi["name"];

    if ($bl == NULL) {
        $bl = date("m");
    }

    if ($th == NULL) {
        $th = date("Y");
    }


    $dtakum = getAkumSC($idbarang, $iddivisi, $bl, $th);
    //  print_r($dtakum);

    $n = SGShowOne($idbarang);


    $show = "<div class='row'>";
    $show .= " <div class='col-md-4'>";
    $show .= plaintext("Divisi", $divisi);
    $show .= plaintext("Jasa", $n["barang"]);
    // $show .= plaintext("Satuan Default", $n["satuan"]);


    $show .= " </div>";

    $show .= " <div class='col-md-3'>";
    $show .= plaintext("S.Awal", convMoneyCustom($dtakum["s_awal"], 0));
    $show .= plaintext("Debet", convMoneyCustom($dtakum["debet"], 0));
    $show .= plaintext("Kredit", convMoneyCustom($dtakum["kredit"], 0));
    $show .= plaintext("S.Akhir", convMoneyCustom($dtakum["s_akhir"], 0));
    $show .= " </div>";

    $show .= " <div class='col-md-3'>";
    $show .= plaintext("N.Awal", convMoneyCustom($dtakum["n_awal"], 0));
    $show .= plaintext("Debet", convMoneyCustom($dtakum["n_debet"], 0));
    $show .= plaintext("Kredit", convMoneyCustom($dtakum["n_kredit"], 0));
    $show .= plaintext("N.Akhir", convMoneyCustom($dtakum["n_akhir"], 0));
    // $show .= plaintext("H.Jual", convMoney(cekHarga("Harga 1",$idbarang)));
    $show .= " </div>";


    //     $show .= " <div class='col-md-2'>";

    //     // $show .= plaintext("H.Jual 2", convMoney(cekHarga("Harga 2",$idbarang)));
    //     // $show .= plaintext("H.Jual 3", convMoney(cekHarga("Harga 3",$idbarang)));
    //     $show .= " </div>";

    //     $show .= " <div class='col-md-2'>";
    //     // $show .= plaintext("Rata2 Beli", convMoney($dtakum["hargaperpcs"]));
    //    // $show .= plaintext("Rata2 Jual", convMoney($dtakum["jualrata2"]));
    //     // $show .= plaintext("Updated", $dtakum["modified"]);
    //     $show .= " </div>";

    $show .= "</div>";

    return $show;
}

function infoMekanik($idmekanik, $iddivisi, $bl = NULL, $th = NULL)
{
    $infodivisi = infodivisi($iddivisi);
    $divisi = $infodivisi["name"];

    if ($bl == NULL) {
        $bl = date("m");
    }

    if ($th == NULL) {
        $th = date("Y");
    }


    $dtakum = getAkumMekanik($idmekanik, $iddivisi, $bl, $th);
    //  print_r($dtakum);

    $n = MekanikShowOne($idmekanik);


    $show = "<div class='row'>";
    $show .= " <div class='col-md-4'>";
    $show .= plaintext("Divisi", $divisi);
    $show .= plaintext("Jasa", $n["barang"]);
    // $show .= plaintext("Satuan Default", $n["satuan"]);


    $show .= " </div>";

    $show .= " <div class='col-md-3'>";
    $show .= plaintext("S.Awal", convMoneyCustom($dtakum["s_awal"], 0));
    $show .= plaintext("Debet", convMoneyCustom($dtakum["debet"], 0));
    $show .= plaintext("Kredit", convMoneyCustom($dtakum["kredit"], 0));
    $show .= plaintext("S.Akhir", convMoneyCustom($dtakum["s_akhir"], 0));
    $show .= " </div>";

    $show .= " <div class='col-md-3'>";
    $show .= plaintext("N.Awal", convMoneyCustom($dtakum["n_awal"], 0));
    $show .= plaintext("Debet", convMoneyCustom($dtakum["n_debet"], 0));
    $show .= plaintext("Kredit", convMoneyCustom($dtakum["n_kredit"], 0));
    $show .= plaintext("N.Akhir", convMoneyCustom($dtakum["n_akhir"], 0));
    // $show .= plaintext("H.Jual", convMoney(cekHarga("Harga 1",$idbarang)));
    $show .= " </div>";


    //     $show .= " <div class='col-md-2'>";

    //     // $show .= plaintext("H.Jual 2", convMoney(cekHarga("Harga 2",$idbarang)));
    //     // $show .= plaintext("H.Jual 3", convMoney(cekHarga("Harga 3",$idbarang)));
    //     $show .= " </div>";

    //     $show .= " <div class='col-md-2'>";
    //     // $show .= plaintext("Rata2 Beli", convMoney($dtakum["hargaperpcs"]));
    //    // $show .= plaintext("Rata2 Jual", convMoney($dtakum["jualrata2"]));
    //     // $show .= plaintext("Updated", $dtakum["modified"]);
    //     $show .= " </div>";

    $show .= "</div>";

    return $show;
}

function infoItemKitchen($idbarang, $iddivisi, $bl = NULL, $th = NULL)
{
    $infodivisi = infodivisi($iddivisi);
    $divisi = $infodivisi["name"];

    if ($bl == NULL) {
        $bl = date("m");
    }

    if ($th == NULL) {
        $th = date("Y");
    }


    $dtakum = getAkumItem($idbarang, $iddivisi, $bl, $th);
    //  print_r($dtakum);

    $n = itemKitchenShowOne($idbarang);


    $show = "<div class='row'>";
    $show .= " <div class='col-md-4'>";
    $show .= plaintext("Divisi", $divisi);
    $show .= plaintext("Kitchen", $n["barang"]);
    $show .= plaintext("Satuan Default", $n["satuan"]);


    $show .= " </div>";

    $show .= " <div class='col-md-3'>";
    $show .= plaintext("S.Awal", convMoneyCustom($dtakum["s_awal"], 0));
    $show .= plaintext("Debet", convMoneyCustom($dtakum["debet"], 0));
    $show .= plaintext("Kredit", convMoneyCustom($dtakum["kredit"], 0));
    $show .= plaintext("S.Akhir", convMoneyCustom($dtakum["s_akhir"], 0));
    $show .= " </div>";

    $show .= " <div class='col-md-3'>";
    $show .= plaintext("N.Awal", convMoneyCustom($dtakum["n_awal"], 0));
    $show .= plaintext("Debet", convMoneyCustom($dtakum["n_debet"], 0));
    $show .= plaintext("Kredit", convMoneyCustom($dtakum["n_kredit"], 0));
    $show .= plaintext("N.Akhir", convMoneyCustom($dtakum["n_akhir"], 0));

    $show .= " </div>";


    //     $show .= " <div class='col-md-2'>";

    //     // $show .= plaintext("H.Jual 2", convMoney(cekHarga("Harga 2",$idbarang)));
    //     // $show .= plaintext("H.Jual 3", convMoney(cekHarga("Harga 3",$idbarang)));
    //     $show .= " </div>";

    //     $show .= " <div class='col-md-2'>";
    //     // $show .= plaintext("Rata2 Beli", convMoney($dtakum["hargaperpcs"]));
    //    // $show .= plaintext("Rata2 Jual", convMoney($dtakum["jualrata2"]));
    //     // $show .= plaintext("Updated", $dtakum["modified"]);
    //     $show .= " </div>";

    $show .= "</div>";

    return $show;
}

function getHutangSuplierAwal($idsuplier, $iddivisi)
{
    $CI = &get_instance();
    $iddivisi = $CI->session->userdata("iddivisi");

    $bulan = date("n");
    $tahun = date("Y");
    //saldo awal ambil dari saldo akhir bulan kemarin..
    if ($bulan == "1") {
        $tahun = $tahun - 1;
        $bulan = "12";
    } else {
        $bulan = $bulan - 1;
    }

    // $query = "select ifnull(h_akhir,0) as saldo from suplier_bulanan where idsuplier='$idsuplier' and bulan=$bulan and tahun=$tahun and iddivisi='$iddivisi'";

    // $dx = $CI->db->query($query);
    // if ($dx->num_rows() == 0) {
    //     $hasil = 0;
    // } else {
    //     $ck = $dx->row_array();
    //     $hasil = $ck["saldo"];
    // }

    //  return $hasil;
    return 0;
}

function getPiutangPelangganAwal($idpelanggan, $iddivisi)
{
    $CI = &get_instance();
    $iddivisi = $CI->session->userdata("iddivisi");

    $bulan = date("n");
    $tahun = date("Y");
    //saldo awal ambil dari saldo akhir bulan kemarin..
    if ($bulan == "1") {
        $tahun = $tahun - 1;
        $bulan = "12";
    } else {
        $bulan = $bulan - 1;
    }

    $query = "select ifnull(p_akhir,0) as saldo from pelanggan_bulanan where idpelanggan='$idpelanggan' and bulan=$bulan and tahun=$tahun and iddivisi='$iddivisi'";

    $dx = $CI->db->query($query);
    if ($dx->num_rows() == 0) {
        $hasil = 0;
    } else {
        $ck = $dx->row_array();
        $hasil = $ck["saldo"];
    }
    return $hasil;
}

function suplierShow($jenis)
{
    $CI = &get_instance();
    if ($jenis == "EXTERNAL") {
        $dt = $CI->db->query("select * from m_suplier where idjenis=2")->result_array();
    } elseif ($jenis == "INTERNAL") {
        $dt = $CI->db->query("select * from m_suplier where idjenis=1")->result_array();
    }
    return $dt;
}

function infoSuplier($idsuplier, $iddivisi)
{
    $infodivisi = infodivisi($iddivisi);
    $divisi = $infodivisi["name"];

    $hutangawal = getHutangSuplierAwal($idsuplier, $iddivisi);
    //  print_r($dtakum);
    $n = suplierShowOne($idsuplier);

    $akumsuplier = getAkumSuplier($idsuplier, $iddivisi);

    $show = "<div class='row'>";
    $show .= " <div class='col-md-4'>";
    $show .= plaintext("Suplier", $n["suplier"]);
    $show .= plaintext("Divisi", $divisi);
    $show .= plaintext("H. Awal", convMoney($hutangawal));
    $show .= " </div>";

    $show .= " <div class='col-md-4'>";
    $show .= plaintext("Cash", convMoney($akumsuplier["totTunai"]));
    $show .= " </div>";


    $show .= " <div class='col-md-4'>";
    $show .= plaintext("H.Masuk", convMoney($akumsuplier["totKredit"]));
    $show .= plaintext("Bayar", convMoney($akumsuplier["totBayar"]));

    $hakhir = $hutangawal + $akumsuplier["totKredit"] - $akumsuplier["totBayar"];
    $show .= plaintext("H. Akhir", convMoney($hakhir));
    $show .= " </div>";


    $show .= "</div>";

    return $show;
}

function infopelanggan($idpelanggan, $iddivisi)
{
    $infodivisi = infodivisi($iddivisi);
    $divisi = $infodivisi["name"];

    $piutangawal = getPiutangPelangganAwal($idpelanggan, $iddivisi);
    //  print_r($dtakum);
    $n = pelangganShowOne($idpelanggan);

    $akumpelanggan = getAkumpelanggan($idpelanggan, $iddivisi);

    $show = "<div class='row'>";
    $show .= " <div class='col-md-4'>";
    $show .= plaintext("Pelanggan", $n["pelanggan"]);
    $show .= plaintext("Divisi", $divisi);
    $show .= plaintext("P. Awal", convMoney($piutangawal));
    $show .= " </div>";

    $show .= " <div class='col-md-4'>";
    $show .= plaintext("Cash", convMoney($akumpelanggan["totTunai"]));
    $show .= " </div>";


    $show .= " <div class='col-md-4'>";
    $show .= plaintext("P.Masuk", convMoney($akumpelanggan["totPiutang"]));
    $show .= plaintext("Bayar", convMoney($akumpelanggan["totBayar"]));

    $hakhir = $piutangawal + $akumpelanggan["totPiutang"] - $akumpelanggan["totBayar"];
    $show .= plaintext("P. Akhir", convMoney($hakhir));
    $show .= " </div>";


    $show .= "</div>";

    return $show;
}

function infopaketrealisasi($idpaket, $idsubkegiatan)
{
    $CI = &get_instance();
    $data = $CI->db->query("select a.*,b.satuan from t_inputbelanjadet a left join m_satuanpaket b on a.idsatuan=b.id 
                            where a.id='$idpaket'")->row_array();

    $show = "<div class='row'>";
    $show .= " <div class='col-md-6'>";
    $show .= plaintext("Paket", $data["nama"]);
    $show .= plaintext("Volume", $data["volume"] . " " . $data["satuan"]);
    $show .= plaintext("Harga", convMoneyCustom($data["harga"], 0));
    $show .= plaintext("Total Pagu", convMoneyCustom($data["total"], 0));
    $show .= " </div>";

    $show .= " <div class='col-md-6'>";
    //hitung realisasi fisik
    $show .= plaintext("Realisasi Fisik", convMoneyCustom($data["realfisik"], 0), "valrealfisik");
    $show .= plaintext("Realisasi Keuangan", convMoneyCustom($data["realkeuangan"], 0) . " (" . convMoneyCustom($data["persenkeuangan"], 0) . "%)", "valrealkeu");
    $show .= plaintext("Sisa Keuangan", convMoneyCustom($data["sisauang"], 0), "valsisauang");
    $show .= " </div>";


    // $show .= " <div class='col-md-4'>";
    // $show .= plaintext("P.Masuk", convMoney($akumpelanggan["totPiutang"]));
    // $show .= plaintext("Bayar", convMoney($akumpelanggan["totBayar"]));

    // $hakhir = $piutangawal + $akumpelanggan["totPiutang"] - $akumpelanggan["totBayar"];
    // $show .= plaintext("P. Akhir", convMoney($hakhir));

    $show .= " </div>";


    $show .= "</div>";

    return $show;
}

function convMoney($money)
{
    return number_format($money, 2, ",", ".");
}

function convMoneyCustom($money, $jmldecimal, $thousand = NULL)
{

    if ($money == "") {
        $hasil = "0";
    } else {
        if ($thousand == NULL) {
            $hasil =  number_format($money, $jmldecimal, ",", ".");
        } elseif ($thousand == "titik") {
            $hasil =  number_format($money, $jmldecimal, ".", ",");
        }
    }
    return $hasil;
}

function plaintext($label, $value, $id = NULL, $ytbutton = NULL)
{

    if ($id == NULL || $id == "") {
        $id = "";
    } else {
        $id = "id='$id'";
    }

    if ($ytbutton == "button") {
        $data = "
            <div class='form-group row m-b-0'>
                <label class='col-sm-3 col-form-label'>$label</label>
                <div class='col-sm-9'>
                   $value
                </div>
            </div>
            ";
    } else {
        $data = "
            <div class='form-group row m-b-0'>
                <label class='col-sm-3 col-form-label'>$label</label>
                <div class='col-sm-9'>
                <input $id type='text' readonly class='form-control-plaintext' value=':    $value' />
                </div>
            </div>
            ";
    }



    return $data;
}

function plaintextAndroid($label, $value, $id = NULL, $ytbutton = NULL)
{

    if ($id == NULL || $id == "") {
        $id = "";
    } else {
        $id = "id='$id'";
    }

    if ($ytbutton == "button") {
        $data = "
            <div class='form-group row m-b-0'>
                <label class='col-sm-3 col-form-label'>$label</label>
                <div class='col-sm-9'>
                   $value
                </div>
            </div>
            ";
    } else {
        $data = "
            <div class='form-group row m-b-0'>
                <label class='col-xs-6 col-form-label'>$label</label>
                <div class='col-xs-6'>
                <input $id type='text' readonly class='form-control-plaintext' value='$value' />
                </div>
            </div>
            ";
    }



    return $data;
}

function plaintextsuplier($label, $value)
{
    $CI = &get_instance();
    $dt = $CI->db->query("select concat(a.kode,' - ',a.nama) as data from m_suplier where id='$value'")->row_array();
    $suplier = $dt["data"];

    $data = "
  <div class='form-group row m-b-0'>
    <label class='col-sm-3 col-form-label'>$label</label>
    <div class='col-sm-9'>
      <input type='text' readonly class='form-control-plaintext' value=':    $suplier' />
    </div>
  </div>
";

    return $data;
}

function tabeldetail3($tampilkolom, $idtabel)
{
    $data = "<div class='row'>
          <div class='col-md-12'>
          <div class='table-responsive'>
          <table id='$idtabel' class='table table-striped table-bordered'
                style='width: 100%'>
                <thead>
                    <tr>";

    foreach ($tampilkolom as $k) {
        $data .= "<th>$k</th>";
    }

    $data .= "        </tr>
                </thead>
                <tbody>
                </tbody>

            </table>
            </div>
          </div>

        </div>";
    return $data;
}

function iekaskeluar($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $idgrandtotal    = $master["idgrandtotal"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";

    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");

    $d = $CI->db->query("select ifnull(grandtotal,0) as gt from $tabelmaster where temp_id=$temp_id");
    $ada = $d->num_rows();
    $dx = $d->row_array();
    if ($ada == 0) {
        $grandtotal = 0;
    } else {
        $grandtotal = $dx["gt"];
    }
    $arrtotal["grandtotal"] = convMoney($grandtotal);

    $show   .= tabelkaskeluar($tampilkolom, $idtabel, $idgrandtotal, $arrtotal);
    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}
function ieinputijin($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $idgrandtotal    = $master["idgrandtotal"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $status = $master["status"];
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";

    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");

    $disButton = ($status == "O") ? "" : "disabled";
    $show .= " <div class='btn-group'>
               <button $disButton class='pull-left btn btn-primary btn-md' id='simpan'  type='submit'><i class='fa fa-save'></i> Save</button>
               <button $disButton class='pull-left btn btn-danger btn-md' id='posting'  type='submit'><i class='fa fa-save'></i> Posting</button>
              </div>";
    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}
function iesetorkas($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $idgrandtotal    = $master["idgrandtotal"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";

    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");

    $d = $CI->db->query("select ifnull(grandtotal,0) as gt from $tabelmaster where temp_id=$temp_id");
    $ada = $d->num_rows();
    $dx = $d->row_array();
    if ($ada == 0) {
        $grandtotal = 0;
    } else {
        $grandtotal = $dx["gt"];
    }
    $arrtotal["grandtotal"] = convMoney($grandtotal);

    //  $show   .= tabelkaskeluar($tampilkolom,$idtabel,$idgrandtotal,$arrtotal);
    $show .= " <div class='btn-group'>
               <button class='pull-left btn btn-primary btn-md' id='simpan'  type='submit'><i class='fa fa-save'></i> Save</button>
               <button class='pull-left btn btn-danger btn-md' id='posting'  type='submit'><i class='fa fa-save'></i> Posting</button>
              </div>";
    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}

function iesetorkasoutlet($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $idgrandtotal    = $master["idgrandtotal"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";

    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");

    /*
    $totaljual = $arrtotal["totaljual"];
    $totalHPProduksi = $arrtotal["totalHPProduksi"];
    $totalHPPNonProduksi = $arrtotal["totalHPPNonProduksi"];
    $totallaba = $arrtotal["totallaba"];

    */
    $d = $CI->db->query("select 
                        ifnull(totaljual,0) as totaljual,
                        ifnull(totalHPProduksi,0) as totalHPProduksi,
                        ifnull(totalHPPNonProduksi,0) as totalHPPNonProduksi,
                        ifnull(totallaba,0) as totallaba
                        from $tabelmaster where temp_id=$temp_id");
    $ada = $d->num_rows();
    $dx = $d->row_array();

    if ($ada == 0) {
        $totaljual = 0;
        $totalHPProduksi = 0;
        $totalHPPNonProduksi = 0;
        $totallaba = 0;
    } else {
        $totaljual = $dx["totaljual"];
        $totalHPProduksi = $dx["totalHPProduksi"];
        $totalHPPNonProduksi = $dx["totalHPPNonProduksi"];
        $totallaba = $dx["totallaba"];
    }

    $arrtotal["totaljual"] = convMoneyCustom($totaljual, 0);
    $arrtotal["totalHPProduksi"] = convMoneyCustom($totalHPProduksi, 0);
    $arrtotal["totalHPPNonProduksi"] = convMoneyCustom($totalHPPNonProduksi, 0);
    $arrtotal["totallaba"] = convMoneyCustom($totallaba, 0);

    $show   .= tabelsetorpenjualan($tampilkolom, $idtabel, $idgrandtotal, $arrtotal);

    $show  .= form_close();

    return $show;
}

function iejurnalmemo($action, $master, $ie_master, $ie_detail, $jmlkolom, $jmlbaris, $temp_id)
{
    $CI = &get_instance();
    $id_form     = $master['form_master'];
    $tabelmaster = $master["tabel"];
    $tabeldetail = $master["tabeldet"];
    $id_name     = $master['id_name'];
    $judul       = $master["judul"];
    $tampilkolom = $master["tampilkolomdet"];
    $idtabel     = $master["idTabelDet"];
    $idsumdebet    = $master["idsumdebet"];
    $idsumkredit    = $master["idsumkredit"];
    $iddivisi    = $CI->session->userdata("iddivisi");
    $c = $CI->db->query("select name from divisi where id='$iddivisi'")->row_array();
    


    $cek = $CI->db->query("select id from $tabelmaster where temp_id=$temp_id and isdeleted=0");
    //cek yang hidden. 

    $ada = $cek->num_rows();
    if ($ada == 0) {
        $id_item = "";
    } else {
        $dd = $cek->row_array();
        $id_item = $dd["id"];
    }
    if ($action == "add") {
        $fixjudul = "Tambah " . $judul;
    } else {
        $fixjudul = "Edit " . $judul;
    }

    $show = HeaderTemplateWithBack($fixjudul);

    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
    $show  .= form_open('', $attr);
    $show  .= "<div class='panel-body'>";
    $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";

    $show  .= ContentMaster($ie_master, $action, $tabelmaster, $id_item, $jmlkolom, $jmlbaris, "0");

    $d = $CI->db->query("select sum(if(dk=1,grandtotal,0)) as totaldebet, sum(if(dk=2,grandtotal,0)) as totalkredit
                         from $tabeldetail where temp_id=$temp_id");
    $ada = $d->num_rows();
    $dx = $d->row_array();
    if ($ada == 0) {
        $totaldebet = 0;
        $totalkredit = 0;
    } else {
        $totaldebet = $dx["totaldebet"];
        $totalkredit = $dx["totalkredit"];
    }
    $arrtotal["totaldebet"] = convMoney($totaldebet);
    $arrtotal["totalkredit"] = convMoney($totalkredit);
    $arrtotal["idsumdebet"] = $idsumdebet;
    $arrtotal["idsumkredit"] = $idsumkredit;

    $show   .= tabeljurnalmemo($tampilkolom, $idtabel, $arrtotal);
    $show  .= "</div>";
    $show  .= form_close();

    return $show;
}


function tglXIndonesia($tanggal)
{
    $hari    = convHari2($tanggal);
    $tgl     = date('d', strtotime($tanggal));
    $bl      = date('n', strtotime($tanggal));
    $bulan   = blnIndo($bl, "1");
    //echo $bulan;
    $tahun   = date("Y", strtotime($tanggal));

    $allday  = $tgl . " " . $bulan . " " . $tahun;
    return $allday;
}

function tabelkaskeluar($tampilkolom, $idtabel, $idgrandtotal, $arrtotal)
{
    $jmlkolom = count($tampilkolom);
    $colspan  = $jmlkolom - 2;
    $grandtotal = $arrtotal["grandtotal"];
    $data = "<div class='row'>
            <div class='col-md-12'>
            <table id='$idtabel' class='table table-striped table-bordered'
                  style='width: 100%'>
                  <thead>
                      <tr>";
    foreach ($tampilkolom as $k) {
        $data .= "<th>$k</th>";
    }
    $data .= "        </tr>
                  </thead>
                  <tbody>
                  </tbody>
                  <tfoot>
                   <tr>
                   <td colspan='$colspan'></td>
                   <td style='text-align:right'><b>Total</b></td>
                   <td id='$idgrandtotal' style='text-align:right'><b>$grandtotal</b></td>
                   </tr>
                  </tfoot>
              </table>
            </div>
              
          </div>";
    return $data;
}

function tabelsetorpenjualan($tampilkolom, $idtabel, $idgrandtotal, $arrtotal)
{
    $jmlkolom = count($tampilkolom);
    $colspan  = $jmlkolom - 2;
    $totaljual           = $arrtotal["totaljual"];
    $totalHPProduksi     = $arrtotal["totalHPProduksi"];
    $totalHPPNonProduksi = $arrtotal["totalHPPNonProduksi"];
    $totallaba           = $arrtotal["totallaba"];


    $data = "<div class='row'>
            <div class='col-md-12'>
            <table id='$idtabel' class='table table-striped table-bordered'
                  style='width: 100%'>
                  <thead>
                      <tr>";
    foreach ($tampilkolom as $k) {
        $data .= "<th>$k</th>";
    }
    $data .= "        </tr>
                  </thead>
                  <tbody>
                  </tbody>
                  <tfoot>
                   <tr>
                   <td style='text-align:right' colspan='4'><b>Total</b></td>
                   <td id='totalHPProduksi' style='text-align:right'><b>$totalHPProduksi</b></td>
                   <td id='totalHPPNonProduksi' style='text-align:right'><b>$totalHPPNonProduksi</b></td>
                   <td id='totaljual' style='text-align:right'><b>$totaljual</b></td>
                   <td id='totallaba' style='text-align:right'><b>$totallaba</b></td>
                   </tr>
                  </tfoot>
              </table>
            </div>
              
          </div>";
    return $data;
}

function tabeljurnalmemo($tampilkolom, $idtabel, $arrtotal)
{
    $jmlkolom = count($tampilkolom);
    $colspan  = $jmlkolom - 3;
    $totaldebet = $arrtotal["totaldebet"];
    $totalkredit = $arrtotal["totalkredit"];
    $idsumdebet = $arrtotal["idsumdebet"];
    $idsumkredit = $arrtotal["idsumkredit"];
    $data = "<div class='row'>
            <div class='col-md-12'>
            <table id='$idtabel' class='table table-striped table-bordered'
                  style='width: 100%'>
                  <thead>
                      <tr>";
    foreach ($tampilkolom as $k) {
        $data .= "<th>$k</th>";
    }
    $data .= "        </tr>
                  </thead>
                  <tbody>
                  </tbody>
                  <tfoot>
                   <tr>
                   <td colspan='$colspan'></td>
                   <td style='text-align:right'><b>Total</b></td>
                   <td id='$idsumdebet' style='text-align:right'><b>$totaldebet</b></td>
                   <td id='$idsumkredit' style='text-align:right'><b>$totalkredit</b></td>
                   </tr>
                  
                  </tfoot>
              </table>
            </div>
              
          </div>";
    return $data;
}

function getnoakunkomplit($idakun)
{


    // //echo logTime("Start getnoakunkomplit");
    $CI = &get_instance();

    //it set manually
    $CI->db->select("a.*,concat(c.nokat,b.urut,'.',a.noakun,' - ',a.akun) as akunkomplit,d.ap,c.nokat,c.idlr,c.ytakunlabarugi,b.aslabarugitahunan,b.aslabarugibulan ");
    $CI->db->from("m_akun a");

    $CI->db->join("m_urutbb b", "b.id=a.idurut", "left");
    $CI->db->join("m_kategoribb c", "c.id=b.idkat", "left");
    $CI->db->join("m_ap d", "d.id=a.idap", "left");

    $CI->db->where(array("a.isdeleted" => "0", "a.id" => $idakun));

    //5dca6afd-cddc-11ea-b686-9eba4f69d386

    $data = $CI->db->get();
    // echo $CI->db->last_query();
    // //echo logTime("Finish getnoakunkomplit");

    return $data->row_array();
}

function iemastermenu($master, $items, $kolom, $maxbaris)
{
    $CI = &get_instance();

    $act = $master['act'];
    $judul = ($act == "add") ? "Tambah " . $master['judul'] : "Edit " . $master['judul'];
    $id_form = "formmenu";
    $id_name = $master['id_name'];
    $id_item = $master['id_item'];
    $tabel = $master['tabel'];
    $btnSubmit = $master['btnSubmitID'];

    $parent = $CI->input->post("parent");
    $level = $CI->input->post("level");
    $scope = $master["scope"]; // $CI->input->post("scope");

    $HeaderTemplate = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open = form_open('', $attr);

    $hiddeninput = " <input type='hidden' name='scope' value='$scope'    id='scope' >
                   <input type='hidden' name='level' value='$level'    id='level' >
                   <input type='hidden' name='parent' value='$parent'  id='parent' >";

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $ContentTemplate2 = ContentMaster($items, $act, $tabel, $id_item, $kolom, $maxbaris, 100);

    $form_close = form_close();
    $ContentTemplate3 = "

  <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
  <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md' data-dismiss='modal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>
</fieldset>
$form_close
</div>
</div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $hiddeninput . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}

function iemastermenuwebsite($master, $items, $kolom, $maxbaris)
{
    $CI = &get_instance();

    $act = $master['act'];
    $judul = ($act == "add") ? "Tambah " . $master['judul'] : "Edit " . $master['judul'];
    $id_form = "formmenu";
    $id_name = $master['id_name'];
    $id_item = $master['id_item'];
    $tabel = $master['tabel'];
    $btnSubmit = $master['btnSubmitID'];

    $parent = $CI->input->post("idparent");
    $level = $CI->input->post("level");
    $scope = $master["scope"]; // $CI->input->post("scope");

    $HeaderTemplate = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open = form_open('', $attr);

    $hiddeninput = " <input type='hidden' name='scope' value='$scope'    id='scope' >
                   <input type='hidden' name='level' value='$level'    id='level' >
                   <input type='hidden' name='parent' value='$parent'  id='parent' >";

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $ContentTemplate2 = ContentMaster($items, $act, $tabel, $id_item, $kolom, $maxbaris, 100);

    $form_close = form_close();
    $ContentTemplate3 = "

  <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
  <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md' data-dismiss='modal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>
</fieldset>
$form_close
</div>
</div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $hiddeninput . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}
function iemaster($master, $items, $kolom, $maxbaris)
{
    $act = $master['act'];
    $CI = &get_instance();
    // echo "ini action $act";
    if (isset($master["ubahpassword"])) {
        $judul = "UBAH PASSWORD ANDA";
    } else {
        $judul = ($act == "add") ? "Tambah " . $master['judul'] : "Edit " . $master['judul'];
    }

    $id_form = $master['id_form'];
    $id_name = $master['id_name'];
    $id_item = $master['id_item'];
    $tabel = $master['tabel'];
    $btnSubmit = $master['btnSubmitID'];

    $HeaderTemplate = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $ContentTemplate2 = ContentMaster($items, $act, $tabel, $id_item, $kolom, $maxbaris, 100);

    $form_close = form_close();
    $iduser = $CI->session->userdata("iduser");
    $ContentTemplate3 = "
    <input type='hidden' value='$iduser' name='iduser' id='iduser' />

  <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
  <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md' data-dismiss='modal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>
</fieldset>
$form_close
</div>
</div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}
function iedetailSub2($master, $items, $kolom, $maxbaris)
{
    $act = $master['act'];
    $CI = &get_instance();
    // echo "ini action $act";
    if (isset($master["ubahpassword"])) {
        $judul = "UBAH PASSWORD ANDA";
    } else {
        $judul = ($act == "add") ? "Tambah " . $master['judul'] : "Edit " . $master['judul'];
    }

    $id_form = $master['form_master'];
    $id_name = $master['id_name'];
    $id_item = $master['id_item'];
    $temp_id = $master['temp_id'];
    $id = $master['id'];
    $idjenisphoto = $master['idjenisphoto'];
    $tabel = $master['tabel'];
    $btnSubmit = $master['btnSubmitID'];

    $HeaderTemplate = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr = array('class' => 'form-horizontal', 'id' => "saveSub", 'autocomplete' => 'off');
    $form_open = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $ContentTemplate2 = ContentMaster($items, $act, $tabel, $id_item, $kolom, $maxbaris, 100);

    $form_close = form_close();
    $ContentTemplate3 = "
    <input type='hidden' value='$idjenisphoto' name='idjenisphoto' id='idjenisphoto' />
    <input type='hidden' value='$temp_id' name='temp_id' id='temp_id' />
    <input type='hidden' value='$id' name='id' id='id' />

  <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
  <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md' data-dismiss='modal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>
</fieldset>
$form_close
</div>
</div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}

function iemasterSetorBank($master, $items, $kolom, $maxbaris)
{
    $act = $master['act'];
    $CI = &get_instance();
    // echo "ini action $act";
    $judul     = ($act == "add") ? "Tambah " . $master['judul'] : "Edit " . $master['judul'];
    $id_form   = $master['id_form'];
    $id_name   = $master['id_name'];
    $id_item   = $master['id_item'];
    $tabel     = $master['tabel'];
    $btnSubmit = $master['btnSubmitID'];

    $HeaderTemplate = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open = form_open('', $attr);

    if ($act == "edit") {
        $dx = $CI->db->query("select temp_id,status from $tabel where id='$id_item'")->row_array();
        $temp_id = $dx["temp_id"];
        $status = $dx["status"];
    } else {
        $temp_id = "";
        $status = "O";
    }

    $enposting = ($status == "O") ? "" : "disabled";

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $ContentTemplate2 = ContentMaster($items, $act, $tabel, $id_item, $kolom, $maxbaris, 100);

    $form_close = form_close();
    $ContentTemplate3 = "
        <input type='hidden' name='temp_id' value='$temp_id' />
        <input type='hidden' name='status' value='$status' />
        <div class='btn-group pull-right'>
        <button class=' $enposting btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
        <button class=' $enposting btn btn-success btn-md' id='postingSetorBank'  type='button'><i class='ion-arrow-right-b'></i>Posting</button>
        <button class=' btn btn-danger btn-md' data-dismiss='modal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>
        </div>
 
</fieldset>
$form_close
</div>
</div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}

function iemastercheckin($master, $items, $kolom, $maxbaris, $ket)
{
    $act = $master['act'];
    // echo "ini action $act";
    $judul = "Check In";

    $id_form = $master['id_form'];
    $id_name = $master['id_name'];
    $id_item = $master['id_item'];
    $tabel = $master['tabel'];
    $btnSubmit = $master['btnSubmitID'];

    $HeaderTemplate = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $ContentTemplate2 = ContentMaster($items, $act, $tabel, $id_item, $kolom, $maxbaris, 100);

    $info = "<table class=table table-bordered widget-table widget-table-rounded data-id=widget>
                <thead>
                    <tr>
                        <th>Informasi Dealer</th>
                        <th>Kode Dealer</th>
                      
                        <th>Checkin Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                    <td>
                        <h4 id='jenisdealer' class=widget-table-title></h4>
                        <p id='alamatdealer' class=widget-table-desc m-b-15></p>
                    </td>
                   
                    <td><h4 id='kodedealer' class=widget-table-title></h4></td>
                    <td><h4 id='checkindate' class=widget-table-title></h4></td>
                    </tr>
                </tbody>
            </table>";

    $form_close = form_close();
    $ContentTemplate3 = "'

  <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
  <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md' data-dismiss='modal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>
</fieldset>
$form_close
</div>
</div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $ContentTemplate2 . $info . $ContentTemplate3;

    return $alldata;
}

function iehps($master, $items, $kolom, $maxbaris)
{
    $act = $master['act'];
    // echo "ini action $act";
    $judul = ($act == "add") ? "Tambah " . $master['judul'] : "Edit " . $master['judul'];
    $id_form = $master['id_form'];
    $id_name = $master['id_name'];
    $id_item = $master['id_item'];
    $tabel = $master['tabel'];
    $btnSubmit = $master['btnSubmitID'];

    $HeaderTemplate = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open = form_open('', $attr);

    $idproyek = $master["idproyek"];
    $level  = $master["level"];
    $urutlev2  = $master["urutlev2"];
    $urutlev3  = $master["urutlev3"];
    $urutlev4  = $master["urutlev4"];

    $addvalue = "<input id='idproyek' name='idproyek' type='hidden' value='$idproyek' />";
    $addvalue .= "<input id='level' name='level' type='hidden' value='$level' />";
    $addvalue .= "<input id='urutlev2' name='urutlev2' type='hidden' value='$urutlev2' />";
    $addvalue .= "<input id='urutlev3' name='urutlev3' type='hidden' value='$urutlev3' />";
    $addvalue .= "<input id='urutlev4' name='urutlev4' type='hidden' value='$urutlev4' />";

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $ContentTemplate2 = ContentMaster($items, $act, $tabel, $id_item, $kolom, $maxbaris, 100);

    $form_close = form_close();
    $ContentTemplate3 = "

  <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
  <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md' data-dismiss='modal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>
</fieldset>
$form_close
</div>
</div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $addvalue . $ContentTemplate2 . $ContentTemplate3;
    return $alldata;
}

function iefilter($master, $items, $kolom, $maxbaris, $kolomparent, $barisparent, $nomaster = NULL, $plaintext = TRUE, $justfilter = NULL)
{
    $act     = $master['act'];
    $id_item = $master['id_item'];
    $tabel   = $master['tabel'];

    if ($nomaster == NULL) {
        $ContentTemplate2 = ContentMaster($items, $act, $tabel, $id_item, $kolom, $maxbaris, 100);
    } else {
        $ContentTemplate2 = "";
    }


    $temp_id_tabelparent = $master["temp_id_tabelparent"];
    $showtampilkolom     = showTampilKolom($temp_id_tabelparent, "tabel");
    $allitems            = $showtampilkolom["allitems"];
    $act_parent          = "edit";
    $dttabel             = showDataTabelNew($temp_id_tabelparent);
    $tabelparent         = $dttabel["namatabel"];
    $id_item_parent      = $master["valuesession"];

    // echo "ini id_item_parent $id_item_parent, tabelparent $tabelparent";

    // echo "justfilter $justfilter";
    if ($justfilter) {
        $ContentTemplate3 = "";
    } else {
        if ($plaintext) {
            $ContentTemplate3 = ContentMaster($allitems, $act_parent, $tabelparent, $id_item_parent, $kolomparent, $barisparent, 100, "PLAINTEXT");
        } else {
            $ContentTemplate3 = ContentMaster($allitems, $act_parent, $tabelparent, $id_item_parent, $kolomparent, $barisparent, 100);
        }
    }






    $alldata = $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}

function iefiltermono($master, $items, $kolom, $maxbaris)
{
    $act     = $master['act'];
    $id_item = $master['id_item'];
    $tabel   = $master['tabel'];

    $ContentTemplate2 = ContentMaster($items, $act, $tabel, $id_item, $kolom, $maxbaris, 100);

    $alldata = $ContentTemplate2;

    return $alldata;
}



function ieinputbelanja($master, $items, $kolom, $maxbaris)
{
    $act = $master['act'];
    // echo "ini action $act";
    $judul = ($act == "add") ? "Tambah " . $master['judul'] : "Edit " . $master['judul'];
    $id_form = $master['id_form'];
    $id_name = $master['id_name'];
    $id_item = $master['id_item'];
    $tabel = $master['tabel'];
    $btnSubmit = $master['btnSubmitID'];

    $HeaderTemplate = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $ContentTemplate2 = ContentMaster($items, $act, $tabel, $id_item, $kolom, $maxbaris, 100);

    $form_close = form_close();
    $ContentTemplate3 = "

  <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
  <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md' data-dismiss='modal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>
</fieldset>
$form_close
</div>
</div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}

function iedinamistabel($master, $items, $kolom, $maxbaris)
{
    $act = $master['act'];
    // echo "ini action $act";
    $judul = ($act == "add") ? "Tambah " . $master['judul'] : "Edit " . $master['judul'];
    $idparent = $master['idparent'];
    $id_form  = "savedinamis_" . $idparent;
    $id_name  = $master['id_name'];
    $id_item  = $master['id_item'];

    $temp_id = $master['temp_id'];
    $idtabel = $master['idtabel'];


    $tabel = $master['tabel'];
    $btnSubmit = $master['btnSubmitID'];

    $HeaderTemplate = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open = form_open('', $attr);

    $hiddeninput = "<input type='hidden' name='idtabel' value='$idtabel'    id='idtabel' >
                    <input type='hidden' name='temp_id' value='$temp_id'    id='temp_id' >
                    <input type='hidden' name='idparent' value='$idparent'    id='idparent' >";

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $ContentTemplate2 = ContentMaster($items, $act, $tabel, $id_item, $kolom, $maxbaris, 100);

    $form_close = form_close();
    $ContentTemplate3 = "

  <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
  <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md' data-dismiss='modal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>
</fieldset>
$form_close
</div>
</div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 .  $hiddeninput . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}



function iemasterinfo($master, $items, $kolom, $maxbaris)
{
    $act = $master['act'];
    $judul = ($act == "add") ? "Tambah " . $master['judul'] : "Edit " . $master['judul'];
    $id_form = $master['id_form'];
    $id_name = $master['id_name'];
    $id_item = $master['id_item'];
    $tabel = $master['tabel'];
    $btnSubmit = $master['btnSubmitID'];

    $HeaderTemplate = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $ContentTemplate2 = ContentMasterInfo($items, $act, $tabel, $id_item, $kolom, $maxbaris, 100);

    $form_close = form_close();
    $ContentTemplate3 = "

  </fieldset>
  $form_close
  </div>
  </div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}

function ContentMaster($items, $act, $master_tabel, $id_item, $kolom, $maxbaris, $tabindex, $plaintext = NULL)
{

    $urut = -1;
    $data = "";
    $jmitem = count($items); // 6
    $colmd = 12 / $kolom; // jika kolomnya 2 = maka col-md nya = 12/2 = col-md-4

    $data .= "<div class='row' style='padding:5px'>";
    for ($i = 0; $i < ($kolom * $maxbaris); $i++) {
        $tabindex++;
        $urut++;
        $hasil = $i % $maxbaris;

        if ($i == 0) { // baris pertama
            $data .= "
              <div class='col-md-$colmd'>";
        } elseif (($i % $maxbaris) == 0 && $i != 1) { // jika per kolom sudah habis
            $data .= "
               </div>";
            $data .= "
               <div class='col-md-$colmd'>";
        }

        if (!empty($items[$i])) {
            $d = $items[$i];
            $data .= ContentColumnHorizontal($d, $act, $master_tabel, $id_item, $tabindex, $urut, $jmitem, $plaintext);
            $data .= "
                    </div>";
        }

        if ($i == (($kolom * $maxbaris) - 1)) { //baris terakhir
            $data .= "
                  </div>";
        }
    }

    $data .= "</div>";

    return $data;
}

function ContentMasterInfo($items, $act, $master_tabel, $id_item, $kolom, $maxbaris, $tabindex)
{

    $urut = -1;
    $data = "";
    $jmitem = count($items);
    $colmd = 12 / $kolom;

    $data .= "<div class='row' style='padding:10px'>";
    for ($i = 0; $i < ($kolom * $maxbaris); $i++) {
        $tabindex++;
        $urut++;
        $hasil = $i % $maxbaris;

        if ($i == 0) { // baris pertama
            $data .= "
              <div class='col-md-$colmd'>";
        } elseif (($i % $maxbaris) == 0 && $i != 1) { // jika per kolom sudah habis
            $data .= "
               </div>";
            $data .= "
               <div class='col-md-$colmd'>";
        }

        if (!empty($items[$i])) {
            $d = $items[$i];
            $data .= ContentColumnHorizontalInfo($d, $act, $master_tabel, $id_item, $tabindex, $urut, $jmitem);
            $data .= "
                    </div>";
        }

        if ($i == (($kolom * $maxbaris) - 1)) { //baris terakhir
            $data .= "
                  </div>";
        }
    }

    $data .= "</div>";

    return $data;
}

function dbtoval($tabel, $kolom, $id, $jenis, $temp_id = NULL)
{

    $CI = &get_instance();
    if ($temp_id != NULL) {
        $dt = $CI->db->query("select $kolom from $tabel where temp_id='$temp_id'")->row_array();
    } else {
        $dt = $CI->db->query("select $kolom from $tabel where id='$id'")->row_array();
    }


    // echo $CI->db->last_query();
    // if($kolom=="grandtotal"){
    //     echo $CI->db->last_query();
    // }

    $hs = !empty($dt) ? $dt["$kolom"] : 0;

    if ($jenis == "angka") {
        $hs = str_replace('.', ',', $hs);
    } elseif ($jenis == "formatmoney") {
        $hs = convMoneyCustom($hs, 0);
    } elseif ($jenis == "plaintextmoney") {
        $hs = str_replace('.00', '', $hs);
    } elseif ($jenis == "moneydecimal") {
        $hs = convMoneyCustom($hs, 2);
    } elseif ($jenis == "moneydecimal") {
        $hs = convMoneyCustom($hs, 2);
    } elseif ($jenis == "textareawithfile") {
        $hs = file_get_contents("sevencode/$hs.sevensmarts");
    }
    return $hs;
}

function compress($source, $destination, $quality)
{

    $info = getimagesize($source);

    if ($info['mime'] == 'image/jpeg')
        $image = imagecreatefromjpeg($source);

    elseif ($info['mime'] == 'image/gif')
        $image = imagecreatefromgif($source);

    elseif ($info['mime'] == 'image/png')
        $image = imagecreatefrompng($source);

    imagejpeg($image, $destination, $quality);

    return $destination;
}

function ContentColumnHorizontal($d, $act, $master_tabel, $id_item, $tabindex, $urut, $jmitem, $plaintext = NULL)
{
    $CI = &get_instance();
    // echo "ini urut ".$urut;
    $akhir = ($jmitem == ($urut + 1)) ? "Y" : "T"; //penanda item terakhir..fungsi jika enter langsung klik button
    $autofocus = ($urut == 0) ? "autofocus" : ""; //penanda pertama kali
    $label = $d['label'];
    $required = ($d['required'] == "Y") ? "required=required" : "";
    $nm_id = $d['nm'];
    $ro = $d['readonly'];
    // echo "$ro";
    if ($ro == 1) {
        // echo "jos";
        $ro = TRUE;
    } elseif ($ro == "T" || $ro == "" || $ro == false) {
        $ro = FALSE;
        // echo "masuk sini <br>";
    } else {
        // echo "masuk sana <br>";
        $ro = TRUE;
    }

    $jenis = $d['jns'];


    $maxlength = $d['maxlength'];
    $customquery = (array_key_exists("customquery", $d)) ? $d['customquery'] : "";
    $base_tabel = (isset($d["base_tabel"])) ? $d["base_tabel"] : "";
    $base_kolom = (isset($d["base_kolom"])) ? $d["base_kolom"] : "";
    $source_kolom = (isset($d["source_kolom"])) ? $d["source_kolom"] : "";
    $croppie    = (isset($d["croppie"])) ? $d["croppie"] : "";
    $placeholder = (isset($d["placeholder"])) ? $d["placeholder"] : "";
    $customdata = (isset($d["customdata"])) ? $d["customdata"] : [];
    $iddefault = (isset($d["iddefault"])) ? $d["iddefault"] : "";
    $kolom_tabelparent = (isset($d["kolom_tabelparent"])) ? $d["kolom_tabelparent"] : "";
    $idparentcustomquery = (isset($d["idparentcustomquery"])) ? $d["idparentcustomquery"] : "";

    $customdata["label"] = $label;
    $customdata["source_kolom"] = $source_kolom;

    $punyaparent = FALSE;
    if ($idparentcustomquery != "0" && $idparentcustomquery != "") {
        $punyaparent = TRUE;
    }

    if ($punyaparent == TRUE && $act == "add") {
        $customquery = str_replace("isdeleted=0", "isdeleted=2", $customquery);
    }


    if ($punyaparent == TRUE && $act == "edit") {
        $getD = $CI->db->query("select $kolom_tabelparent from $master_tabel where id=$id_item")->row_array();
        $valueparent = $getD["$kolom_tabelparent"];
        $customquery .= " and $kolom_tabelparent = '$valueparent'";
    }


    if ($act == "add") {
        $value = $iddefault;
    } else {
        $value = dbtoval($master_tabel, $nm_id, $id_item, $jenis);
    }




    if (array_key_exists('syarat', $d)) {
        $syarat = $d['syarat'];
        $where = "where $syarat and HPS=0";
    } else {
        $where = "where hps=0";
    }
    $style = (array_key_exists("style", $d)) ? $d['style'] : "";

    $head = "
       <div class='form-group row m-b-5'>
          <label class='col-form-label col-md-3'>$label</label>
      ";


    if ($plaintext == "PLAINTEXT") {
        // echo "disini";
        $content = isiContentInfo($autofocus, $tabindex, $required, $nm_id, $value, $jenis, $base_tabel, $base_kolom, $akhir, $maxlength, $ro, $where, $style, $customquery, $customdata, $croppie);
    } else {
        // echo "disana";
        //isiContent($autofocus, $tabindex, $required, $nm_id, $value, $jenis, $base_tabel, $base_kolom, $akhir, $maxlength, $readonly, $where, $style, $customquery,$customdata = NULL,$croppie = NULL)
        $content = isiContent($autofocus, $tabindex, $required, $nm_id, $value, $jenis, $base_tabel, $base_kolom, $akhir, $maxlength, $ro, $where, $style, $customquery, $customdata, $croppie);
    }


    if ($jenis == "checkbox") {
        // $content = "<div class='checkbox checkbox-css'>
        //        $content
        //        </div>";
        $content = "
               $content
               ";
    } else {
        $content = "<div class='col-md-9' id='div$nm_id'>
               $content
               </div>";
    }

    return $head . $content;
}

function ContentColumnHorizontalInfo($d, $act, $master_tabel, $id_item, $tabindex, $urut, $jmitem)
{
    $akhir = ($jmitem == $tabindex) ? "Y" : "T"; //penanda item terakhir..fungsi jika enter langsung klik button
    $autofocus = ($urut == 0) ? "autofocus" : ""; //penanda pertama kali
    $label = $d['label'];
    $required = ($d['required'] == "Y") ? "required=required" : "";
    $nm_id = $d['nm'];
    $ro = $d['readonly'];
    $jenis = $d['jns'];

    $value = ($act == "edit") ? dbtoval($master_tabel, $nm_id, $id_item, $jenis) : "";

    $maxlength = $d['maxlength'];

    $base_tabel = (isset($d["base_tabel"])) ? $d["base_tabel"] : "";
    $base_kolom = (isset($d["base_kolom"])) ? $d["base_kolom"] : "";
    $placeholder = (isset($d["placeholder"])) ? $d["placeholder"] : "";

    if (array_key_exists('syarat', $d)) {
        $syarat = $d['syarat'];
        $where = "where $syarat and HPS=0";
    } else {
        $where = "where hps=0";
    }
    $style = (array_key_exists("style", $d)) ? $d['style'] : "";

    $head = "
       <div class='form-group row m-b-0'>
          <label class='col-form-label col-md-3'>$label</label>
      ";
    $customquery = (array_key_exists("customquery", $d)) ? $d['customquery'] : "";

    $content = isiContentInfo($autofocus, $tabindex, $required, $nm_id, $value, $jenis, $base_tabel, $base_kolom, $akhir, $maxlength, $ro, $where, $style, $customquery, $placeholder);
    if ($jenis == "checkbox") {
        $content = "<div class='checkbox checkbox-css'>
               $content
               </div>";
    } else {
        $content = "<div class='col-md-9' id='div$nm_id'>
               $content
               </div>";
    }

    return $head . $content;
}

function checkitbox($label, $id, $yt, $sub, $marginleft = NULL)
{


    $checked = $yt == "Y" ? "checked=''" : "";
    $spasi = $sub == "sub" ? "style='margin-left:" . $marginleft . "px'" : "";
    $data = "<td class='with-checkbox'>
            <div class='checkbox checkbox-css' $spasi>
              <input class='menunya'  type='checkbox' value='' id='$id' name='$id' $checked>
              <label for='$id'>$label</label>
            </div>
          </td>";
    return $data;
}

function checkitboxlone($id, $yt, $label, $class)
{
    $checked = $yt == "Y" ? "checked=''" : "";
    $data = "<td class='with-checkbox' >
            <div class='checkbox checkbox-css' '>
              <input class='$class' type='checkbox' value='' id='$id' name='$id' $checked style='margin: 0 auto'>
              <label for='$id'>&nbsp;$label</label>
            </div>
          </td>";
    return $data;
}
function infomenu($idmenu, $idlevel)
{

    $CI = &get_instance();
    $dt = $CI->db->query("select * from detailakses where idmenu='$idmenu' and idlevel='$idlevel'");
    $ada = $dt->num_rows();
    if ($ada == 0) {
        $hasil = array("akses" => "T", "add" => "T", "edit" => "T", "delete" => "T", "print" => "T", "approve" => "T");
    } else {
        $d = $dt->row_array();
        $hasil = array("akses" => $d["akses"], "add" => $d["add"], "edit" => $d["edit"], "delete" => $d["delete"], "print" => $d["print"], "approve" => $d["approve"]);
    }

    return $hasil;
}

function infomenuakses($idmenu, $idaplikasi)
{

    $CI = &get_instance();
    $dt = $CI->db->query("select * from detailaksesmenu where idmenu='$idmenu' and idaplikasi='$idaplikasi'");
    $ada = $dt->num_rows();
    if ($ada == 0) {
        $hasil = array("akses" => "T");
    } else {
        $d = $dt->row_array();
        $hasil = array("akses" => $d["akses"]);
    }

    return $hasil;
}

function infodisaksesbb($idakun, $idlevel)
{

    $CI = &get_instance();
    $dt = $CI->db->query("select * from disableaksesbb where idakun='$idakun' and idlevel='$idlevel'");
    $ada = $dt->num_rows();
    if ($ada == 0) {
        $hasil = array("centang" => "T");
    } else {
        $d = $dt->row_array();
        $hasil = array("centang" => $d["isdisable"]);
    }

    return $hasil;
}

function recurse_copy($src, $dst)
{
    $dir = opendir($src);
    @mkdir($dst);
    while (false !== ($file = readdir($dir))) {
        if (($file != '.') && ($file != '..')) {
            if (is_dir($src . '/' . $file)) {
                recurse_copy($src . '/' . $file, $dst . '/' . $file);
            } else {
                copy($src . '/' . $file, $dst . '/' . $file);
            }
        }
    }
    closedir($dir);
}


function getInfoSatuan($idsatuan)
{
    $CI = &get_instance();
    $cek = $CI->db->query("select * from m_satuanbarang where id='$idsatuan'")->row_array();
    return !empty($cek) ? $cek["satuan"] : "";
}
function ceksat($id)
{
    $CI = &get_instance();
    if ($id != "") {
        $k = $CI->db->query("select satuan from m_satuanbarang where id='$id'")->row_array();
        $satuan = $k["satuan"];
    } else {
        $satuan = "";
    }

    return $satuan;
}
function postBB($akun, $DK, $invoice, $ket, $nominal)
{
    $CI = &get_instance();
    $dt = array();
    $c1 = $CI->db->query("select * from ac_bukubesar where nama='$akun'")->row_array();
    $idakun = $c1["id_akun"];
    $AP = $c1["AP"];
    $now = date("Y-m-d H:i:s");
    $dt['tgl'] = $now;
    $dt["id_akun"] = $idakun;
    $dt["akun"] = $c1["akun"];
    $dt["invoice"] = $invoice;
    $dt["ket"] = $ket;
    $dt["DK"] = $DK;
    //hitung Total Debet dan Kredet, as Before.
    $cbef = $CI->db->query("select saldoAkhir from d_apbb where id_akun=$idakun and created<'$now' order by id desc limit 1");
    if ($cbef->num_rows() == 0) {
        $saldoAwal = 0;
    } else {
        $ybef = $cbef->row_array();
        $saldoAwal = $ybef["saldoAkhir"];
    }
    $dt["saldoAwal"] = $saldoAwal;

    if ($DK == "D") {
        $dt["debet"] = $nominal;
        $saldoAkhir = ($AP == "A") ? $saldoAwal + $nominal : $saldoAwal - $nominal;
    } elseif ($DK == "K") {
        $dt["kredet"] = $nominal;
        $saldoAkhir = ($AP == "A") ? $saldoAwal - $nominal : $saldoAwal + $nominal;
    }

    $dt["created"] = date("Y-m-d H:i:s");
    $dt["userI"] = $CI->session->userdata("username");
    $dt['saldoAwal'] = $saldoAwal;
    $dt["saldoAkhir"] = $saldoAkhir;
    $CI->db->insert("d_apbb", $dt);

    return "OK";
}
function postBB_akun($idakun, $DK, $invoice, $ket, $nominal)
{
    $CI = &get_instance();
    $dt = array();
    $c1 = $CI->db->query("select d.singkatan as AP,a.kode_apbb as akun from m_apbb a
                        left join m_smbb b
                        on a.nama_sm=b.id
                        left join m_mbb c
                        on b.nama_m=c.id
                        left join m_ap d
                        on c.jenis=d.id
                        where a.id=$idakun")->row_array();
    $AP = $c1["AP"];
    $now = date("Y-m-d H:i:s");
    $dt['tgl'] = $now;
    $dt["id_akun"] = $idakun;
    $dt["akun"] = $c1["akun"];
    $dt["invoice"] = $invoice;
    $dt["ket"] = $ket;
    $dt["DK"] = $DK;
    //hitung Total Debet dan Kredet, as Before.
    $cbef = $CI->db->query("select saldoAkhir from d_apbb where id_akun=$idakun and created<'$now' order by id desc limit 1");
    if ($cbef->num_rows() == 0) {
        $saldoAwal = 0;
    } else {
        $ybef = $cbef->row_array();
        $saldoAwal = $ybef["saldoAkhir"];
    }
    $dt["saldoAwal"] = $saldoAwal;

    if ($DK == "D") {
        $dt["debet"] = $nominal;
        $saldoAkhir = ($AP == "A") ? $saldoAwal + $nominal : $saldoAwal - $nominal;
    } elseif ($DK == "K") {
        $dt["kredet"] = $nominal;
        $saldoAkhir = ($AP == "A") ? $saldoAwal - $nominal : $saldoAwal + $nominal;
    }

    $dt["created"] = date("Y-m-d H:i:s");
    $dt["userI"] = $CI->session->userdata("username");
    $dt['saldoAwal'] = $saldoAwal;
    $dt["saldoAkhir"] = $saldoAkhir;
    $CI->db->insert("d_apbb", $dt);

    return "OK";
}
function getInvoice($jenis)
{
    //cek ada g di hari ini
    $CI = &get_instance();
    $CI->db->trans_begin();
    $c = $CI->db->query("select tanggal,urut from temp_nobukti where tanggal=curdate() and trans='$jenis'");
    $ada = $c->num_rows();
    if ($ada == 0) {
        $data = array("tanggal" => date("Y-m-d"), "trans" => $jenis, "urut" => "1");
        $c2 = $CI->db->query("select * from temp_nobukti where trans='$jenis'");
        $sdhada = $c2->num_rows();
        if ($sdhada == 0) {
            $CI->db->insert("temp_nobukti", $data);
        } else {
            $CI->db->where("trans", $jenis);
            $CI->db->update("temp_nobukti", $data);
        }
        $number = "01";
    } else {
        $cx = $c->row_array();
        $nomor = $cx['urut'] + 1;
        $data = array("tanggal" => date("Y-m-d"), "trans" => $jenis, "urut" => $nomor);
        $CI->db->where("trans", $jenis);
        $CI->db->update("temp_nobukti", $data);
        $number = twoDigit($nomor);
    }
    $dateid = date("Ymd");
    $invoice = $jenis . "-" . $dateid . "-" . $number;
    $CI->db->trans_commit();
    return $invoice;
}

function twoDigit($digit)
{
    if (strlen($digit) == 1) {
        $hasil = "0" . $digit;
    } else {
        $hasil = $digit;
    }
    return $hasil;
}
function threeDigit($digit)
{
    if (strlen($digit) == 1) {
        $hasil = "00" . $digit;
    } elseif (strlen($digit) == 2) {
        $hasil = "0" . $digit;
    } else {
        $hasil = $digit;
    }
    return $hasil;
}

function fourDigit($digit)
{
    if (strlen($digit) == 1) {
        $hasil = "000" . $digit;
    } elseif (strlen($digit) == 2) {
        $hasil = "00" . $digit;
    } elseif (strlen($digit) == 3) {
        $hasil = "0" . $digit;
    } else {
        $hasil = $digit;
    }
    return $hasil;
}

function scriptselect2($attr)
{
    $id = $attr["inputId"];
    $placeholder = $attr["placeholder"];

    $scriptnya = "$('#$id').select2({allowClear : true,placeholder: '$placeholder'});";
    return $scriptnya;
}

function scriptjs_date($attr)
{
    $id = $attr["inputId"];
    $scriptnya = "$('#$id').datepicker({todayHighlight: true,autoclose: true,format: 'dd/mm/yyyy'}).val();
                   ";
    return $scriptnya;
}
function scriptjs_easycomplete($script, $attr)
{
    $controller = $script['controller'];
    $tampilkan = $script['tampilkan'];
    $deskripsi = $script["deskripsi"];
    $id = $attr["id"];
    $hiddeninput_id = $attr["hiddeninput_id"];

    $scriptnya = " var options = {
        url: '$controller',
        getValue: function(element) {
          return element.$tampilkan;
        },
        template: {
            type: 'description',
            fields: {
                description: '$deskripsi'
            }
        },
        list: {
            match: {
                enabled: true
            },
            onSelectItemEvent: function(){
              var value = $('#$id').getSelectedItemData().id;
              $('#$hiddeninput_id').val(value);
            }
        },
        theme: 'plate-dark'

    };

    $('#$id').easyAutocomplete(options);";
    return $scriptnya;
}
function scriptjs_easyAutoComplete_plusShowValuee($script, $attr)
{
    $controller = $script['controller'];
    $tampilkan = $script['tampilkan'];
    $deskripsi = $script["deskripsi"];
    $id = $attr["id"];
    $hiddeninput_id = $attr["hiddeninput_id"];

    $scriptnya = " var options = {
        url: '$controller',
        getValue: function(element) {
          return element.$tampilkan;
        },
        template: {
            type: 'description',
            fields: {
                description: '$deskripsi'
            }
        },
        list: {
            match: {
                enabled: true
            },
            onSelectItemEvent: function(){
              var value = $('#$id').getSelectedItemData().id;
              var totx  = $('#$id').getSelectedItemData().grandtotalX;
              var sdhx  = $('#$id').getSelectedItemData().sdhbayarX;
              var krgx  = $('#$id').getSelectedItemData().krgbayarX;
              var krg   = $('#$id').getSelectedItemData().krgbayar;
              var tglf  = $('#$id').getSelectedItemData().tglfaktur;
              var fakt  = $('#$id').getSelectedItemData().faktur_nota;

              $('#tglfakturXZ').text(tglf);
              $('#nofakturXZ').text(fakt);
              $('#totalXZ').text(totx);
              $('#sdhbayarXZ').text(sdhx);
              $('#krgbayarXZ').text(krgx);
              $('#krgbayarUK').val(krg);


              $('#$hiddeninput_id').val(value);

            }
        },
        theme: 'plate-dark'

    };

    $('#$id').easyAutocomplete(options);";
    return $scriptnya;
}

function modalie($inputStyle, $attr, $act, $tabel, $idx)
{
    $CI = &get_instance();
    $required = $attr['required'];
    $id = $attr["id"];
    $tabindex = $attr["tabindex"];
    $akhir = $attr["akhir"];
    $maxlength = $attr["maxlength"];
    $style = $attr["style"];

    if ($inputStyle == "select") {
        $data = "";
        if ($act == "edit") {
            $query2 = "select $id as data from $tabel where id=$idx";
            $dt = $CI->db->query($query2)->row_array();
            $val = $dt['data'];
        } else {
            $val = "";
        }

        $duakolom = $attr["duakolom"];
        $tabelacuan = $attr["tabel_nama"];
        $kolomacuan = $attr["data_nama"];
        $leftkolom = $attr["leftkolom"];
        $query = ($duakolom == true) ? "select id,concat($leftkolom,' - ',$kolomacuan)" : "select id,$kolomacuan";
        $querylgkp = $query . " as data from $tabelacuan where hps=0";

        $woyo = $CI->db->query($querylgkp)->result_array();

        $data .= "<select class='form-control selectpicker' data-live-search='true' data-style='btn-white' data-size='10'
               id='$id' name='$id' tabindex='$tabindex' $required data-akhir='$akhir'>";
        $data .= "<option></option>";
        foreach ($woyo as $w) {
            $idk = $w["id"];
            $nama = $w["data"];
            if ($idk == $val) {
                $data .= "<option value='$idk' selected>$nama</option>";
            } else {
                $data .= "<option value='$idk'>$nama</option>";
            }
        }
        $data .= "</select>";
    } elseif ($inputStyle == "text") {
        $autocomplete = $attr['autocomplete'];
        if ($act == "edit") {
            $query2 = "select $id as data from $tabel where id=$idx";
            $dt = $CI->db->query($query2)->row_array();

            $val = $dt['data'];
        } else {
            $val = "";
        }
        $data = "<input  autocomplete='$autocomplete' required='$required' id='$id' name='$id' type='text' class='form-control go' tabindex='$tabindex' maxlength='$maxlength' data-akhir='$akhir' value='$val' />";
    } elseif ($inputStyle == "easyAutoComplete_plusShowValue") {
        $hidden_id = $attr["hiddeninput_id"];
        if ($act == "edit") {
            $data_nama = $attr['data_nama'];
            $tabel_nama = $attr['tabel_nama'];
            $quer = "select a.$hidden_id as idnya,b.$data_nama as namanya,
                     b.faktur_nota as faktur,b.tglfaktur,format(b.grandtotal,2) as grandtotalX,
                     format(b.sdhbayar,2) as sdhbayarX,format(b.krgbayar,2) as krgbayarX,b.krgbayar

                     from $tabel a left join $tabel_nama b on a.$hidden_id=b.id where a.id=$idx";

            $dt = $CI->db->query($quer)->row_array();
            $valhidden = $dt["idnya"];
            $valnama = $dt["namanya"];
            $tglfaktur = $dt["tglfaktur"];
            $nofaktur = $dt["faktur"];
            $total = $dt["grandtotalX"];
            $sdhbayar = $dt["sdhbayarX"];
            $kurangX = $dt["krgbayarX"];
            $kurang = $dt["krgbayar"];
        } else {
            $valhidden = "";
            $valnama = "";
            $tglfaktur = "";
            $nofaktur = "";
            $total = "";
            $sdhbayar = "";
            $kurang = "";
            $bayarX = "";
            $bayar = "";
        }

        $data = "<input required='$required'
               id='$id' name='$id' style='$style' type='text'
               class='form-control goX'
               tabindex='$tabindex'
               data-akhir='$akhir' value='$valnama'/>
               <input id='$hidden_id' name='$hidden_id'
               type='hidden'
               class='form-control' value='$valhidden'/>
               <br>
               <table>
               <tr>
                 <td style='width:100px'>Tgl Faktur</td>
                 <td style='width:10px'>:  </td>
                 <td id='tglfakturXZ' style='width:100px;font-weight:bold'>$tglfaktur</td>
                </tr>
                <tr>
                 <td style='width:100px'>No.Faktur</td>
                 <td style='width:10px'>:  </td>
                 <td id='nofakturXZ' style='width:100px;font-weight:bold'>$nofaktur</td>
                </tr>
                <tr>
                 <td style='width:100px'>Total</td>
                 <td style='width:10px'>:  </td>
                 <td id='totalXZ' style='text-align:right;width:100px;font-weight:bold'>$total</td>
                </tr>
                <tr>
                 <td>Sudah Bayar</td>
                 <td style='width:10px'>:  </td>
                 <td id='sdhbayarXZ' style='text-align:right;width:100px;font-weight:bold'>$sdhbayar</td>
                </tr>
                <tr>
                 <td>Kurang</td>
                 <td style='width:10px'>:  </td>
                 <td id='krgbayarXZ'  style='text-align:right;width:100px;font-weight:bold'>$kurangX</td>
                </tr>
               </table><input type='hidden' id='krgbayarUK' name='krgbayarUK' value='$kurang'>";
    } elseif ($inputStyle == "easyAutoComplete") {
        $hidden_id = $attr["hiddeninput_id"];

        if ($act == "edit") {
            $data_nama = $attr['data_nama'];
            $tabel_nama = $attr['tabel_nama'];
            $dt = $CI->db->query("select a.$hidden_id as idnya,b.$data_nama as namanya from $tabel a left join $tabel_nama b on a.$hidden_id=b.id where a.id=$idx")->row_array();
            $valhidden = $dt["idnya"];
            $valnama = $dt["namanya"];
        } else {
            $valhidden = "";
            $valnama = "";
        }

        $data = "<input  required='$required'
               id='$id' name='$id' style='$style' type='text'
               class='form-control goX'
               tabindex='$tabindex'
               data-akhir='$akhir' value='$valnama'/>
               <input id='$hidden_id' name='$hidden_id'
               type='hidden'
               class='form-control' value='$valhidden'/>";
    } elseif ($inputStyle == "number") {
        $autocomplete = $attr['autocomplete'];
        if ($act == "edit") {
            $dt = $CI->db->query("select $id as data from $tabel where id=$idx")->row_array();
            $val = $dt['data'];
        } else {
            $val = "";
        }
        $data = "<input  autocomplete='$autocomplete' required='$required'
             id='$id' name='$id' style='$style' type='number'
             class='form-control go'
             tabindex='$tabindex'
             maxlength='$maxlength'
             data-akhir='$akhir' value='$val'/>";
    } elseif ($inputStyle == "money") {
        $autocomplete = $attr['autocomplete'];
        if ($act == "edit") {
            $query2 = "select format($id,2) as data from $tabel where id=$idx";
            $dt = $CI->db->query($query2)->row_array();

            $val = $dt['data'];
        } else {
            $val = "";
        }
        $data = "<input  autocomplete='$autocomplete' required='$required' id='$id' name='$id' type='text' class='form-control money go' tabindex='$tabindex' maxlength='$maxlength' data-akhir='$akhir' value='$val' />";
    } elseif ($inputStyle == "button") {
        $title = $attr['title'];
        $iclass = $attr['iclass'];
        $text = $attr['text'];

        $data = "<button id='$id' data-toggle='tooltip' title='$title'
                              class='btn btn-primary btn-md'>
                              <i class='fa $iclass fa-md'></i> $text
                              </button>";
    }
    return $data;
}
function contentTransaksi($inputStyle, $attr, $tabindex, $tempid, $table)
{
    $CI = &get_instance();
    $id = $attr["inputId"];
    $data = "";
    $isidata = $CI->db->query("select * from $table where tempid=$tempid");
    if ($isidata->num_rows() > 0) {
        $dt = $isidata->row_array();
        $value = $dt["$id"];
    } else {
        $value = "";
    }
    $required = $attr["required"];

    if ($inputStyle == "select2") {
        $source_tabel = $attr["source_tabel"];
        $kolom_id = $attr["kolom_id"];
        $kolom_nama = $attr["kolom_nama"];
        if (array_key_exists("syarat", $attr)) {
            $syarat = $attr["syarat"];
        } else {
            $syarat = "";
        }

        $woyo = $CI->db->query("select * from $source_tabel where hps=0 $syarat")->result_array();
        $data .= "<select class='form-control selectpicker' data-live-search='true' data-style='btn-white' data-size='10' id='$id' name='$id' tabindex='$tabindex' $required>";
        $data .= "<option></option>";
        foreach ($woyo as $w) {
            $idk = $w["$kolom_id"];
            $nama = $w["$kolom_nama"];
            if ($idk == $value) {
                $data .= "<option value='$idk' selected>$nama</option>";
            } else {
                $data .= "<option value='$idk'>$nama</option>";
            }
        }
        $data .= "</select>";
    } elseif ($inputStyle == "text") {
        $placeholder = $attr["placeholder"];
        $data .= "<input type='text' style='color:white' class='form-control' placeholder='$placeholder' id='$id' name='$id'
              tabindex='$tabindex' value='$value' required='$required'/>";
    } elseif ($inputStyle == "date") {
        if ($value != "") {
            $tanggal = tglSqlToIndo($value);
        } else {
            $tanggal = "";
        }
        $placeholder = $attr["placeholder"];
        $data .= "<input type='text' class='form-control datetanggal' placeholder='$placeholder' id='$id' name='$id'
              tabindex='$tabindex' value='$tanggal' required='$required' />";
    }
    return $data;
}

function updatedatapenilik()
{
    $data = "";
    return $data;
}
function contentdetail($judul, $id, $gaya, $query, $koloms, $dbs, $foto, $master)
{
    $CI = &get_instance();

    if ($gaya == "default") {
        $data = "<div class='table-responsive'>
              <table class='table table-inverse' style='color:black'>
               <tbody>";
        $q = $CI->db->query($query . " a.id=$id and a.HPS=0")->row_array();
        foreach (array_combine($koloms, $dbs) as $kolom => $db) {
            $value = $q["$db"];
            $data .= "<tr style='height:0px'><td>$kolom</td><td>:</td><td><b>$value</b></td></tr>";
        }
        $data .= "</tbody>
              </table>
             </div>";
    } elseif ($gaya == "detailinput") {
        $iddettabel = $master['iddettabel'];
        $idtabel = $iddettabel . "_" . $id;
        $data = "<div>
              <table id='$idtabel' class='table table-striped table-bordered'>
              <thead>";

        foreach ($koloms as $kl) {
            $data .= "<th>$kl</th>";
        }

        $data .= " </thead>
               <tbody>
               </tbody>
              </table>
             </div>";
    } elseif ($gaya == "detailtransaksi") {
        $data = "<div style='height:370px'>
            <div class='map-content' style='margin-left:30px'>
            <div class='map-float-table hidden-xs p-15' style='left: -10px;top:10px;height: 320px;'>

                <div id='detailakun_$id' class='' style='height: 200px'>
                </div>

           </div>
          </div>
          </div>
   ";
    } elseif ($gaya == "detailpembelian") {
        $data = "<div style='height:370px'>
            <div class='map-content' style='margin-left:30px'>
            <div class='map-float-table hidden-xs p-15' style='left: -10px;top:10px;height: 320px;'>

                <div id='detailakun_$id' class='' style='height: 200px'>
                </div>
                <table class='table table-inverse' style='width:600px'>

                <tbody>
                 <tr style='height:10px'>
                     <td style='width:100px'>Grand Total</td>
                     <td style='width:2px'>:</td>
                     <td style='width:200px;text-align:right' id='gtY_$id'></td>
                 </tr>

                </tbody>
                </table>
           </div>
          </div>
          </div>
   ";
    } elseif ($gaya == "detailbukubesar") {
        $data = "<div style='height:530px'>
           <form class='form-horizontal form-label-left'>
           <div class='form-group' style='margin-top:10px'>
              <label for='contact_id' class='col-md-2 control-label'>Periode</label>
              <div class='col-md-10 col-sm-10 col-xs-12'>
                  <div id='reportrange' class='pull-right' style='background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 500px'>
                  <i class='glyphicon glyphicon-calendar fa fa-calendar'></i>&nbsp;
                  <span></span> <b class='caret'></b>
                </div>
              </div>
            </div>
            </form>

            <div class='map-content' style='margin-left:30px'>
            <div class='map-float-table hidden-xs p-15' style='left: -10px;top:10px;height: 450px;'>

                <div id='detailakun_$id' class='' style='height: 200px'>
                </div>
                <table class='table table-inverse' style='width:300px'>
                 <tr style='height:10px'>
                     <td style='width:100px'>Saldo Awal</td>
                     <td style='width:2px'>:</td>
                     <td style='width:200px;text-align:right' id='ySawal'></td>
                 </tr>
                 <tr>
                     <td style='width:100px'>Debet</td>
                     <td style='width:2px'>:</td>
                     <td style='width:200px;text-align:right' id='yDebet'></td>
                 </tr>
                 <tr>
                     <td style='width:100px'>Kredit</td>
                     <td style='width:2px'>:</td>
                     <td style='width:200px;text-align:right' id='yKredet'></td>
                 </tr>
                 <tr>
                     <td style='width:100px'>Saldo Akhir</td>
                     <td style='width:2px'>:</td>
                     <td style='width:200px;text-align:right' id='ySakhir'></td>
                 </tr>
                </table>

           </div>


          </div>
          </div>
   ";
    } elseif ($gaya == "detailsuplier") {
        $data = "<div style='height:400px'>
           <form class='form-horizontal form-label-left'>
           <div class='form-group' style='margin-top:10px'>
              <label for='contact_id' class='col-md-2 control-label'>Periode</label>
              <div class='col-md-10 col-sm-10 col-xs-12'>
                  <div id='reportrange' class='pull-right' style='background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 500px'>
                  <i class='glyphicon glyphicon-calendar fa fa-calendar'></i>&nbsp;
                  <span></span> <b class='caret'></b>
                </div>
              </div>
            </div>
            </form>

            <div class='map-content' style='margin-left:30px'>
            <div class='map-float-table hidden-xs p-15' style='left: -10px;top:10px;height: 350px;'>

                <div id='detailakun_$id' class='' style='height: 290px'>
                </div>

           </div>
          </div>
          </div>
   ";
    } elseif ($gaya == "detailstok") {
        $data = "<div style='height:540px'>
           <form class='form-horizontal form-label-left'>
           <div class='form-group' style='margin-top:10px'>
              <label for='contact_id' class='col-md-2 control-label'>Periode</label>
              <div class='col-md-10 col-sm-10 col-xs-12'>
                  <div id='reportrange' class='pull-right' style='background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 500px'>
                  <i class='glyphicon glyphicon-calendar fa fa-calendar'></i>&nbsp;
                  <span></span> <b class='caret'></b>
                </div>
              </div>
            </div>
            </form>

            <div class='map-content' style='margin-left:30px'>
            <div class='map-float-table hidden-xs p-15' style='left: -10px;top:10px;height: 490px;'>

                <div id='detailakun_$id' class='' style='height: 200px'>
                </div>
                <table class='table table-inverse' style='width:600px'>
                <thead>
                  <tr>
                    <th></th>
                    <th></th>
                    <th style='text-align:right'>Qty</th>
                    <th style='text-align:right'>Nominal</th>
                  </tr>
                </thead>
                <tbody>
                 <tr style='height:10px'>
                     <td style='width:100px'>Saldo Awal</td>
                     <td style='width:2px'>:</td>
                     <td style='width:200px;text-align:right' id='ySawal_$id'></td>
                     <td style='width:200px;text-align:right' id='nSawal_$id'></td>
                 </tr>
                 <tr>
                     <td style='width:100px'>Masuk</td>
                     <td style='width:2px'>:</td>
                     <td style='width:200px;text-align:right' id='yDebet_$id'></td>
                     <td style='width:200px;text-align:right' id='nDebet_$id'></td>
                 </tr>
                 <tr>
                     <td style='width:100px'>Keluar</td>
                     <td style='width:2px'>:</td>
                     <td style='width:200px;text-align:right' id='yKredet_$id'></td>
                     <td style='width:200px;text-align:right' id='nKredet_$id'></td>
                 </tr>
                 <tr>
                     <td style='width:100px'>Saldo Akhir</td>
                     <td style='width:2px'>:</td>
                     <td style='width:200px;text-align:right' id='ySakhir_$id'></td>
                     <td style='width:200px;text-align:right' id='nSakhir_$id'></td>
                 </tr>
                 <tr>
                     <td style='width:100px'>HPP (Rata2 Beli)</td>
                     <td style='width:2px'>:</td>
                     <td style='width:200px;text-align:right' id='rata2beli_$id'></td>
                     <td></td>
                 </tr>
                </tbody>
                </table>
           </div>
          </div>
          </div>
   ";
    } elseif ($gaya == "detaillokasi") {
        $data = "<div style='height:540px'>
           <form class='form-horizontal form-label-left'>
           <div class='form-group' style='margin-top:10px'>
              <label for='contact_id' class='col-md-2 control-label'>Periode</label>
              <div class='col-md-10 col-sm-10 col-xs-12'>
                  <div id='reportrange' class='pull-right' style='background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 500px'>
                  <i class='glyphicon glyphicon-calendar fa fa-calendar'></i>&nbsp;
                  <span></span> <b class='caret'></b>
                </div>
              </div>
            </div>
            </form>

            <div class='map-content' style='margin-left:30px'>
            <div class='map-float-table hidden-xs p-15' style='left: -10px;top:10px;height: 480px;'>

                <div id='detailakun_$id' class='' style='height: 200px'>
                </div>
                <table class='table table-inverse' style='width:600px'>
                <thead>
                  <tr>
                    <th></th>
                    <th></th>
                    <th style='text-align:right'>Qty</th>
                    <th style='text-align:right'>Nominal</th>
                  </tr>
                </thead>
                <tbody>
                 <tr style='height:10px'>
                     <td style='width:100px'>Saldo Awal</td>
                     <td style='width:2px'>:</td>
                     <td style='width:200px;text-align:right' id='ySawal_$id'></td>
                     <td style='width:200px;text-align:right' id='nSawal_$id'></td>
                 </tr>
                 <tr>
                     <td style='width:100px'>Masuk</td>
                     <td style='width:2px'>:</td>
                     <td style='width:200px;text-align:right' id='yDebet_$id'></td>
                     <td style='width:200px;text-align:right' id='nDebet_$id'></td>
                 </tr>
                 <tr>
                     <td style='width:100px'>Keluar</td>
                     <td style='width:2px'>:</td>
                     <td style='width:200px;text-align:right' id='yKredet_$id'></td>
                     <td style='width:200px;text-align:right' id='nKredet_$id'></td>
                 </tr>
                 <tr>
                     <td style='width:100px'>Saldo Akhir</td>
                     <td style='width:2px'>:</td>
                     <td style='width:200px;text-align:right' id='ySakhir_$id'></td>
                     <td style='width:200px;text-align:right' id='nSakhir_$id'></td>
                 </tr>

                </tbody>
                </table>
           </div>
          </div>
          </div>
   ";
    } elseif ($gaya == "detailtabel1") {
        $totpanjang = 0;
        $data = "<div class='table-responsive'>
 	          <label>$judul</label>
              <table class='table table-hover table-bordered'>
              <thead><tr>";
        foreach ($koloms as $k) {
            $data .= "<th>$k</th>";
        }
        $data .= "</tr></thead>
              <tbody>";
        $q = $CI->db->query($query . " a.id=$id and b.HPS=0");
        foreach ($q->result_array() as $dk) {
            $data .= "<tr>";
            $ur = -1;
            foreach ($dbs as $dx) {
                $ur++;
                $value = $dk["$dx"];
                $adafoto = (array_key_exists($ur, $foto)) ? $foto[$ur] : "";
                if ($adafoto == "Y") {
                    $path = base_url() . $value;
                    $data .= "<td><img src='$path' width='100px' ></td>";
                } else {
                    $data .= "<td>$value</td>";
                }
            }

            $data .= "</tr>";
        }

        $data .= "</tbody>
              </table>
             </div>";
    } elseif ($gaya == "detailtabel") {
        $data = "<div class='table-responsive'>
            <label>$judul</label>
              <table class='table table-hover table-bordered'>
              <thead><tr>";
        foreach ($koloms as $k) {
            $data .= "<th>$k</th>";
        }
        $data .= "</tr></thead>
              <tbody>";
        $q = $CI->db->query($query . " a.id=$id and a.HPS=0");
        foreach ($q->result_array() as $dk) {
            $data .= "<tr>";
            $ur = -1;
            foreach ($dbs as $dx) {
                $ur++;
                $value = $dk["$dx"];
                $adafoto = (array_key_exists($ur, $foto)) ? $foto[$ur] : "";
                if ($adafoto == "Y") {
                    $path = base_url() . $value;
                    $data .= "<td><img src='$path' width='100px' ></td>";
                } else {
                    $data .= "<td>$value</td>";
                }
            }

            $data .= "</tr>";
        }

        $data .= "</tbody>
              </table>
             </div>";
    } elseif ($gaya == "set_map_jalan") {
        $idmap = $id . '_map';
        $data = "<div class='row'>
 	            <div class='col-md-9'>
 	             <div id='info'></div>
 	             <div class='btn-group ngambang-btn' id>

 	             <button data-toogle='tooltip' title='Hapus' style='margin-top=100px;top=50px' data-id='$id' class='btn btn-danger btn-sm clearmap'><i class='fa fa-trash'></i></button>
 	             <button style='margin-top=100px;top=50px' data-id='$id' class='btn btn-info btn-sm createroad'>Buat Jalan</button>
 	             <button style='margin-top=100px;top=50px' data-id='$id' class='btn btn-success btn-sm savejalan'>Simpan</button>
 	            </div>
 	             <div id='map'>
 	              Please Close another Map
 	             </div>

 	            </div>
 	         </div>
 	         ";
    } elseif ($gaya == "set_map_pantaisungai") {
        $idmap = $id . '_map';
        //before jika pakai detail koordinat
        //cek apakah line,spot or segitiga.
        $CI = &get_instance();
        $query = "select c.simbol,c.id as idsimbol,a.jenislokasi,b.YTSegment from lokasi a left join jenis_lokasi b on a.jenislokasi=b.id
            left join simbol c on c.id=b.simbol where a.id=$id";
        $j = $CI->db->query($query)->row_array();
        $idsimbol = $j['idsimbol'];
        $jenislokasi = $j["jenislokasi"];
        $YTSegment = $j["YTSegment"];

        $iddettabel = $master['iddettabel'];
        $idtabel = $iddettabel . "_" . $id;

        if ($YTSegment == "1") {
            $data = "<div class='row'>
              <input type='hidden' id='jenislokasi_$id' value='$idsimbol'>
              <input type='hidden' id='idlokasinya' value='$id'>
              <input type='hidden' id='adasegment' value='$YTSegment'>
              <div class='col-md-9'>
               <div id='info'></div>

               <div id='map'>
                Please Close another Map
               </div>

              </div>
           </div>
           ";
        } elseif ($YTSegment == "2") {
            $data = "<div class='row'>
             <input type='hidden' id='jenislokasi_$id' value='$idsimbol'>
              <input type='hidden' id='idlokasinya' value='$id'>
              <input type='hidden' id='adasegment' value='$YTSegment'>

               <div class='col-md-12'>
              <ul class='nav nav-pills'>
               <li class='active'>
                <a href='#nav-pills-tab-1' data-toggle='tab'>
                <span class='visible-xs'>Map</span>
                  <span class='hidden-xs'>Map</span>
                </a>
               </li>
               <li>
                <a href='#nav-pills-tab-2' data-toggle='tab'>
                <span class='visible-xs'>Data Segment</span>
                  <span class='hidden-xs'>Data Segment</span>
                </a>
               </li>
              </ul>

              <div class='tab-content'>
               <div class='tab-pane fade active in' id='nav-pills-tab-1'>
                <div class='row'>
                    <input type='hidden' id='jenislokasi_$id' value='$idsimbol'>
                    <input type='hidden' id='idlokasinya' value='$id'>
                    <div class='col-md-9'>
                     <div id='info'></div>

                     <div id='map'>
                      Please Close another Map
                     </div>

                    </div>
                 </div>
                </div>

                <div class='tab-pane fade' id='nav-pills-tab-2'>
                 <div class='row' id='datasegment_$id'>
                 <table id='$idtabel' class='table table-striped table-bordered' style='width: 100%'>
                   <thead>";

            foreach ($koloms as $kl) {
                $data .= "<th>$kl</th>";
            }
            $data .= "
                   </thead>
                   <tbody>
                   </tbody>
                 </table>
                 </div>
                </div>

              </div>
              </div>
            </div>";
        }

        /*
    $data = "<div class='row'>
    <div class='col-md-9'>
    <div id='info'></div>
    <div id='map'>
    Please Close another Map
    </div>

    </div>
    </div>
    ";
     */
    } elseif ($gaya == "set_map_segment") {
        $g = $CI->db->query("select nama_ruas as id_ruas from m_segment where id=$id")->row_array();
        $id_ruas = $g['id_ruas'];
        $id_data_ruas = $id . '_idruas';

        $data = "<div class='row'>
 	            <input type='hidden' value='$id_ruas' id='$id_data_ruas'>
 	            <div class='col-md-9'>
 	             <div id='info'></div>
 	             <div class='btn-group ngambang-btn' id>

 	             <button data-toogle='tooltip' title='Hapus' style='margin-top=100px;top=50px' data-id='$id' class='btn btn-danger btn-sm clearmapsegment'><i class='fa fa-trash'></i></button>
 	             <button style='margin-top=100px;top=50px' data-id='$id' class='btn btn-info btn-sm createroadsegment'>Buat Segment</button>
 	             <button style='margin-top=100px;top=50px' data-id='$id' class='btn btn-success btn-sm savesegment'>Simpan</button>
 	            </div>
 	             <div id='map'>


 	              Please Close another Map
 	             </div>

 	            </div>
 	         </div>
 	         ";
    } elseif ($gaya == "iemap") {
        $data = "jos";
    }
    return $data;
}
function tampil_detail($id, $tampildetail, $master)
{
    $data = "<div class='row tamdel'>";
    $col_md = (array_key_exists("col_md", $tampildetail)) ? $tampildetail['col_md'] : array();
    $gaya = (array_key_exists("gaya", $tampildetail)) ? $tampildetail['gaya'] : array();
    $query = (array_key_exists("query", $tampildetail)) ? $tampildetail['query'] : array();
    $kolom = (array_key_exists("kolom", $tampildetail)) ? $tampildetail['kolom'] : array();
    $db = (array_key_exists("data", $tampildetail)) ? $tampildetail['data'] : array();
    $judul = (array_key_exists("judul", $tampildetail)) ? $tampildetail['judul'] : array();
    $foto = (array_key_exists("foto", $tampildetail)) ? $tampildetail['foto'] : array();

    $index = -1;
    foreach ($col_md as $cd) {
        $index++;
        if ($cd != "") {
            $data .= "<div class='col-md-$cd col-sm-12'>";
            $gayanya = (array_key_exists($index, $gaya)) ? $gaya[$index] : "";
            $querynya = (array_key_exists($index, $query)) ? $query[$index] : "";
            $kolomnya = (array_key_exists($index, $kolom)) ? $kolom[$index] : "";
            $datanya = (array_key_exists($index, $db)) ? $db[$index] : "";
            $judulnya = (array_key_exists($index, $judul)) ? $judul[$index] : "";
            $fotonya = (array_key_exists($index, $foto)) ? $foto[$index] : "";

            $data .= contentdetail($judulnya, $id, $gayanya, $querynya, $kolomnya, $datanya, $fotonya, $master);
            $data .= "</div>";
        }
    }
    $data .= "</div>";
    return $data;
}
function tglIndoToSQL($tgl, $pisah)
{
    if ($tgl != '') {
        $data = explode("$pisah", $tgl);
        $tgl = $data[0];
        $tgl = (int) $tgl;
        $bln = $data[1];
        $bln = (int) $bln;
        $tahun = $data[2];
        $hasil = $tahun . '-' . $bln . '-' . $tgl;
    } else {
        $hasil = '';
    }

    return $hasil;
}

function valtodb($jenis, $value)
{
    if ($jenis == 'money') {
        if ($value == "") {
            $data = "0";
        } else {
            $data = str_replace(',', '.', $value);
        }
    } elseif ($jenis == 'angka') {
        if ($value == "") {
            $data = "0";
        } else {
            $data = str_replace(',', '.', $value);
        }
    } elseif ($jenis == 'decimalkoma') {
        if ($value == "") {
            $data = "0";
        } else {
            $data = str_replace(',', '.', $value);
        }
    } elseif ($jenis == "date") {
        $data = tglIndoToSQL($value, "/");
    } elseif ($jenis == "tglbukti") {
        $data = tglIndoToSQL($value, "/");
    } elseif ($jenis == "moneyjava") {
        if ($value == "") {
            $data = "0";
        } else {
            $data = str_replace('.', '', $value);
        }
    } elseif ($jenis == "formatmoney") {
        if ($value == "") {
            $data = "0";
        } else {
            $data = str_replace('.', '', $value);
        }
    } elseif ($jenis == 'moneydecimal') {
        $data = str_replace('.', '', $value);
        $data = str_replace(',', '.', $data);
    } else {
        if (!empty($value)) {
            $data = str_replace("'", "\'", $value);
            $data = str_replace("" . '"' . "", "\"", $value);
            $data = $value;
        } else {
            $data = "";
        }
    }


    return $data;
}

function moneyIndotoSql($value)
{
    $data = str_replace('.', '', $value);
    $data = str_replace(',', '.', $value);

    return $data;
}

function moneySqltoIndo($value)
{
    $data = str_replace('.', ',', $value);
    return $data;
}

function iescriptjs()
{
    $base_url = base_url();
    $script = "
	<script src='" . $base_url . "assets/js/apps.js'></script>
	<script src='" . $base_url . "assets/js/bootstrap-filestyle.min.js'></script>
	<script src='" . $base_url . "assets/plugins/bootstrap-sweetalert/sweetalert.min.js'></script>
	<script src='" . $base_url . "assets/plugins/select2/dist/js/select2.min.js'></script>
  <script src='" . $base_url . "assets/js/select2-tab-fix.min.js'></script>
  <script src='" . $base_url . "assets/js/bootstrap-select.min.js'></script>
  <script src='" . $base_url . "assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js'></script>
  <script src='" . $base_url . "assets/plugins/moment/moment.min.js'></script>
  <script src='" . $base_url . "assets/plugins/moment/moment-with-locales.min.js'></script>
  <script src='" . $base_url . "assets/js/daterangepicker.js'></script>
  <script src='" . $base_url . "assets/dropzone/dist/dropzone.js'></script>
  <script src='" . $base_url . "assets/js/jquery.simplecolorpicker.js'></script>
  <script src='" . $base_url . "assets/js/bootstrap-colorpicker.min.js'></script>
	";
    return $script;
}
function valForm($tabel, $kolom, $id, $temp_id, $kolomIdentitas)
{
    $CI = &get_instance();
    $dt = $CI->db->query("select $kolom from $tabel where $kolomIdentitas='$id' and temp_id=$temp_id")->row_array();
    //  echo $CI->db->last_query();
    $hs = $dt["$kolom"];
    return $hs;
}

function val($tabel, $kolom, $id)
{
    $CI = &get_instance();
    $dt = $CI->db->query("select $kolom from $tabel where id=$id")->row_array();
    $hs = $dt["$kolom"];
    return $hs;
}

function HeaderTemplate($judul, $color = NULL)
{
    /*
    $data = "<div class='panel panel-".PANEL_COLORTHEME."' style='background-color:#fff' data-sortable-id='form-stuff-1'>
    <!-- begin panel-heading -->
    <div class='panel-heading'>
    <div class='panel-heading-btn'>
    <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-default' data-click='panel-expand'><i class='fa fa-expand'></i></a>
    <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-success' data-click='panel-reload'><i class='fa fa-redo'></i></a>
    <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-warning' data-click='panel-collapse'><i class='fa fa-minus'></i></a>
    <a href='javascript:;' id='closeit' class='btn btn-xs btn-icon btn-circle btn-danger' data-click='panel-remove'><i class='fa fa-times'></i></a>
    </div>
    <h4 class='panel-title'>$judul</h4>
    </div>";
     */
    if ($color == NULL) {
        $color = "inverse";
    }
    $data = "<div class='panel panel-$color' data-sortable-id='form-stuff-9'>
  <!-- begin panel-heading -->
  <div class='panel-heading'>
    <div class='panel-heading-btn'>
      <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-default' data-click='panel-expand'><i class='fa fa-expand'></i></a>
      <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-success' data-click='panel-reload'><i class='fa fa-redo'></i></a>
      <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-warning' data-click='panel-collapse'><i class='fa fa-minus'></i></a>
      <a href='javascript:;' id='closeit' class='btn btn-xs btn-icon btn-circle btn-danger' data-dismiss='modal' data-click='panel-remove'><i class='fa fa-times'></i></a>
    </div>
    <h4 class='panel-title'>$judul</h4>
  </div>";
    /*
    $data = "<div class='panel panel-".PANEL_COLORTHEME."' data-sortable-id='form-plugins-3'>
    <div class='panel-heading'>
    <div class='panel-heading-btn'>
    <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-default' data-click='panel-expand'><i class='fa fa-expand'></i></a>
    <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-success' data-click='panel-reload'><i class='fa fa-repeat'></i></a>
    <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-warning' data-click='panel-collapse'><i class='fa fa-minus'></i></a>
    <a href='javascript:;' id='closeit' class='btn btn-xs btn-icon btn-circle btn-danger' data-click='panel-remove'><i class='fa fa-times'></i></a>
    </div>
    <h4 class='panel-title'>$judul</h4>
    </div>";
     */
    return $data;
}

function ContentTemplate1($form_open, $id_name, $id_item, $act)
{
    $data = "<div class='panel-body'>
			  $form_open
			  <input type='hidden' name='$id_name' id='id_name' value='$id_item'>
			  <input type='hidden' name='action' id='action' value='$act'>
        <br>
        <fieldset>";
    return $data;
}

function ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act)
{
    $data = "<div class='panel-body panel-form' style='padding:15px!important'>
        $form_open
        <input type='hidden' name='$id_name' id='id_name' value='$id_item'>
        <input type='hidden' name='action' id='action' value='$act'>
        <br>
        <fieldset>
        ";
    return $data;
}

function ContentTemplateTabel1($form_open, $id_name, $id_item, $act)
{
    $data = "
        $form_open
        <input type='hidden' name='$id_name' id='id_name' value='$id_item'>
        <input type='hidden' name='action' id='action' value='$act'>
        ";
    return $data;
}

function isiContentInfo($autofocus, $tabindex, $required, $nm_id, $value, $jenis, $base_tabel, $base_kolom, $akhir, $maxlength, $readonly, $where, $style, $customquery, $customdata = NULL, $croppie = NULL)
{
    $CI = &get_instance();
    // print_r($customdata);

    $ro = "readonly='readonly'";

    if ($jenis == "decimal" || $jenis == "number" || $jenis == "nourut" || $jenis == "text" || $jenis == "email" || $jenis == "angka" || $jenis == "sel" || $jenis == "select2" || $jenis == "select2icon" || $jenis == "textarea" || $jenis == "decimalkoma") { //bisa untuk email
        $data = "<input   maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value=':   $value' type='text' class='form-control-plaintext go' data-akhir='$akhir' $ro style='$style'/>";
    } elseif ($jenis == "formatmoney") { //bisa untuk email
        $data = "<input  id='$nm_id' name='$nm_id' value=':  $value' type='text' class='form-control-plaintext formatmoney' data-akhir='$akhir' $ro style='$style'/>";
    } elseif ($jenis == "date") {
        if ($value != "") {
            $tanggal = tglSqlToIndo($value);
        } else {
            $tanggal = "";
        }
        $data = "<input  type='text' class='form-control-plaintext datetanggal'  id='$nm_id' name='$nm_id'
                       tabindex='$tabindex' value=':  $tanggal' $required $ro style='$style' />";
    } elseif ($jenis == "time") {
        if ($value != "") {
            $tanggal = tglSqlToIndo($value);
        } else {
            $tanggal = "";
        }
        $data = "<input  type='text' class='form-control-plaintext reportrange'  id='$nm_id' name='$nm_id'
                       tabindex='$tabindex' value='$tanggal' $required $ro style='background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%' />";
    } elseif ($jenis == "selcustomquery") {

        $query = $customquery;


        $op = $CI->db->query("$query")->result_array();

        $nama = "";
        foreach ($op as $k) {
            $id_op = $k['id'];
            $nama = $k["$base_kolom"];
            if ($id_op == $value) {
                break;
            }
            // $pas = ($id_op == $value) ? $nama : '';

        }

        $data = "<input   maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value=':   $nama' type='text' class='form-control-plaintext go' data-akhir='$akhir' $ro style='$style'/>";
    } elseif ($jenis == "checkbox") {
        if ($value == "Y") {
            $checked = "checked";
        } else {
            $checked = "";
        }

        $data = "<input $ro type='checkbox' id='$nm_id' name='$nm_id' value='' $checked />";
        if (isset($customdata["ketcheckbox"])) {
            $ketcheckbox = $customdata["ketcheckbox"];
            if ($customdata["ketcheckbox"] == "") {
                $ketcheckbox = "Ya / Tidak";
            }
        } else {

            $ketcheckbox = "Ya / Tidak";
        }
        $data .= "<label for='$nm_id'>$ketcheckbox</label>";
    } elseif ($jenis == "checkboxgroup") {

        $jmlkolom = $customdata["jmlkolom"];
        $maxbaris = $customdata["maxbaris"];
        $query    = $customquery;
        $op       = $CI->db->query($query);
        $urut     = -1;
        $jmitem   = $op->num_rows();
        $colmd = 12 / $jmlkolom;
        $items  = $op->result_array();
        $dtval = explode(",", $value);
        $data = "
                  <div class='row'>
                 ";
        for ($i = 0; $i < ($jmlkolom * $maxbaris); $i++) {
            $urut++;

            if ($i == 0) { // baris pertama
                $data .= "
                          <div class='col-md-$colmd'>";
            } elseif (($i % $maxbaris) == 0 && $i != 1) { // jika per kolom sudah habis
                $data .= "
                           </div>";
                $data .= "
                           <div class='col-md-$colmd'>
                           ";
            }

            if (!empty($items[$i])) {
                $d = $items[$i];
                $data .= "
                            <div class='checkbox checkbox-css'>";
                $id_op = $items[$i]['id'];
                $nama  = $items[$i]["$base_kolom"];
                $nmcheck = $nm_id . "[]";
                $idnya = "id_$nm_id" . "_" . $i;

                $pas = "";
                if (in_array($id_op, $dtval)) {
                    $pas = "checked";
                }


                $data .= "
                                <input $pas type='checkbox' name='$nmcheck' id='$idnya' value='$id_op'/>
                                <label for='$idnya'>$nama</label>
                            ";

                $data .= "</div>";

                // $data .= ContentColumnHorizontal($d, $act, $master_tabel, $id_item, $tabindex, $urut, $jmitem);
                // $data .= "
                //         </div>";
            }

            if ($i == (($jmlkolom * $maxbaris) - 1)) { //baris terakhir
                $data .= "
                              </div>";
            }
        }

        $data .= "</div>";
    } elseif ($jenis == "radiogroup") {

        $data = "";
    } elseif ($jenis == "croppie") {
        $data = "";
    } elseif ($jenis == "status") { //bisa untuk email
        // echo "ini value $value";
        if ($value == "O" || $value == "") {
            $ket = "Open";
            $indi = "btn-danger";
        } elseif ($value == "W") {
            $ket = "Waiting Approval";
            $indi = "btn-danger";
        } elseif ($value == "A") {
            $ket = "Approve";
            $indi = "btn-info";
        } elseif ($value == "P") {
            $ket = "Progress";
            $indi = "btn-warning";
        } elseif ($value == "C") {
            $ket = "Close";
            $indi = "btn-success";
        } elseif ($value == "I") {
            $ket = "Belum Lunas";
            $indi = "btn-danger";
        } elseif ($value == "R") {
            $ket = "Retur!";
            $indi = "btn-danger";
        } else {
            $ket = "Open";
            $indi = "btn-danger";
        }
        $data = "<button id='buttonstatus' type='button' class='btn btn-sm $indi ' style='width:100%'>$ket</button>
                  <input id='$nm_id' name='$nm_id' value='$value' 
                   type='text' class='' 
                   data-akhir='$akhir'
                    style='display:none'/>";
    }
    return $data;
}

function getNobukti($kode, $iddivisi)
{
    $CI = &get_instance();
    //$CI->db->trans_begin();
    $cek = $CI->db->query("select id from temp_id where iddivisi='$iddivisi'")->num_rows();
    if ($cek == 0) {
        $data = array("iddivisi" => $iddivisi);
        $CI->db->insert("temp_id", $data);
        //  $CI->db->query("insert into temp_id (id) values($idcabang)");
    }

    $cek2 = $CI->db->query("SHOW COLUMNS FROM `temp_id` LIKE '$kode'")->num_rows();
    if ($cek2 == 0) {
        $CI->db->query("alter table temp_id add $kode int");
        $CI->db->query("update temp_id set $kode=0 where iddivisi='$iddivisi'");
    }

    //get kode cabang 
    $kc = $CI->db->query("select kode from divisi where id='$iddivisi'")->row_array();
    $kodecabang = $kc["kode"];
    $nobukti = $kode . $kodecabang;

    //get urutannya.0
    $u = $CI->db->query("select ifnull($kode,0)+1 as nomor from temp_id where iddivisi='$iddivisi'")->row_array();

    $urut = $u["nomor"];
    $CI->db->query("update temp_id set $kode = $urut where iddivisi='$iddivisi'");

    $nourut = getUrut($urut);

    $nobukti .= $nourut;

    return $nobukti;
}
function getNobuktiNew($kode, $iddivisi)
{
    $CI = &get_instance();
    // $CI->db->trans_begin();
    $cek = $CI->db->query("select id from temp_id where iddivisi='$iddivisi'")->num_rows();
    if ($cek == 0) {
        $data = array("iddivisi" => $iddivisi);
        $CI->db->insert("temp_id", $data);
    }

    $cek2 = $CI->db->query("SHOW COLUMNS FROM `temp_id` LIKE '$kode'")->num_rows();
    if ($cek2 == 0) {
        $CI->db->query("alter table temp_id add $kode int");
        $CI->db->query("update temp_id set $kode=0 where iddivisi='$iddivisi'");
    }

    $tudey = date("Y-m-d");
    $cek2 = $CI->db->query("SHOW COLUMNS FROM `temp_id` LIKE 'tudey$kode'")->num_rows();
    if ($cek2 == 0) {
        $CI->db->query("alter table temp_id add tudey$kode date");
        $CI->db->query("update temp_id set tudey$kode = '$tudey' where iddivisi = '$iddivisi'");
    }

    //get kode cabang 
    $kc = $CI->db->query("select kode from divisi where id='$iddivisi'")->row_array();
    $kodecabang = (isset($kc)) ? $kc["kode"] : "KD";


    $tahun = date("y");
    $bl = date("n");
    $tgl = date("d");
    $bulan = singkatBulan($bl);


    //get urutannya.0
    //cek tudey enggak? 
    $cx = $CI->db->query("select * from temp_id where tudey$kode='$tudey' and iddivisi='$iddivisi'")->num_rows();

    //echo "ini dibawah";//

    if ($cx == 0) {
        //echo "masuk sini bos";
        $CI->db->query("update temp_id set tudey$kode = '$tudey',$kode = 0 where iddivisi = '$iddivisi'");
        //  echo $CI->db->last_query();
    }

    $u = $CI->db->query("select ifnull($kode,0)+1 as nomor from temp_id where iddivisi='$iddivisi' and tudey$kode='$tudey'");
    //echo $CI->db->last_query();
    $ada = $u->num_rows();
    //echo "ini ada keselect $ada";
    if ($ada == 0) {
        $nomor = 1;
    } else {
        $j = $u->row_array();
        $nomor = $j["nomor"];
    }
    // echo $CI->db->last_query();

    //echo $CI->db->last_query();


    $urut = $nomor;

    // echo "ini nomor urutnya ".$urut;

    $CI->db->query("update temp_id set $kode = $urut where iddivisi='$iddivisi' and tudey$kode='$tudey'");
    //  echo $CI->db->last_query();
    $nourut = getUrut($urut);

    $nobukti = $kode . $tahun . $bulan . $tgl . $kodecabang . $nourut;

    // $CI->db->trans_commit();
    return $nobukti;
}

function getNobuktiNewSales($kodebukti, $idsales_asdivisi, $tabel)
{
    $CI = &get_instance();
    // $CI->db->trans_begin();
    // $kode-$kodepegawai-

    $kodesales = getKodeSales($idsales_asdivisi);
    $jml = $CI->db->query("select * from $tabel where idsales_asdivisi='$idsales_asdivisi'")->num_rows();
    $nourut = $jml + 1;

    $urutbukti = setDigitNomor($nourut, 5);

    $nobukti = $kodebukti . $kodesales . $urutbukti;

    // $CI->db->trans_commit();
    return $nobukti;
}

function singkatBulan($b)
{
    if ($b == "10") {
        $hasil = "0";
    } elseif ($b == "11") {
        $hasil = "A";
    } elseif ($b == "12") {
        $hasil = "B";
    } else {
        $hasil = $b;
    }

    return $hasil;
}

function penyebut($nilai)
{
    $nilai = (int)abs($nilai);
    $huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
    $temp = "";
    if ($nilai < 12) {
        $temp = " " . $huruf[$nilai];
    } else if ($nilai < 20) {
        $temp = penyebut($nilai - 10) . " belas";
    } else if ($nilai < 100) {
        $temp = penyebut($nilai / 10) . " puluh" . penyebut($nilai % 10);
    } else if ($nilai < 200) {
        $temp = " seratus" . penyebut($nilai - 100);
    } else if ($nilai < 1000) {
        $temp = penyebut($nilai / 100) . " ratus" . penyebut($nilai % 100);
    } else if ($nilai < 2000) {
        $temp = " seribu" . penyebut($nilai - 1000);
    } else if ($nilai < 1000000) {
        $temp = penyebut($nilai / 1000) . " ribu" . penyebut($nilai % 1000);
    } else if ($nilai < 1000000000) {
        $temp = penyebut($nilai / 1000000) . " juta" . penyebut($nilai % 1000000);
    } else if ($nilai < 1000000000000) {
        $temp = penyebut($nilai / 1000000000) . " milyar" . penyebut(fmod($nilai, 1000000000));
    } else if ($nilai < 1000000000000000) {
        $temp = penyebut($nilai / 1000000000000) . " trilyun" . penyebut(fmod($nilai, 1000000000000));
    }
    return $temp;
}

function terbilang($nilai)
{
    if ($nilai < 0) {
        $hasil = "minus " . trim(penyebut($nilai));
    } else {
        $hasil = trim(penyebut($nilai));
    }
    return $hasil . " rupiah";
}

function getUrut($urut)
{
    $pj = strlen($urut);
    switch ($pj) {

        case 4:
            $no = $urut;
            break;
        case 3:
            $no = '0' . $urut;
            break;
        case 2:
            $no = '00' . $urut;
            break;
        case 1:
            $no = '000' . $urut;
            break;
    }

    return $no;
}
function getInfoDivisi($iddivisi)
{
    $CI = &get_instance();
    $d = $CI->db->query("select * from divisi where id='$iddivisi'")->row_array();
    return $d;
}
function isiContentWizard($onstep, $autofocus, $tabindex, $required, $nm_id, $value, $jenis, $base_tabel, $base_kolom, $akhir, $maxlength, $readonly, $where, $style, $customquery, $customdata = NULL, $croppie = NULL)
{
    $isideskripsi = (isset($customdata["deskripsi"])) ? $customdata["deskripsi"] : "";
    $deskripsi = ($isideskripsi == "") ? "" : "<small class='f-s-12 text-grey-darker'>$isideskripsi</small>";
    $CI = &get_instance();

    $data_parsley_group = "data-parsley-group='$onstep'";
    $data_parsley_required = ($required == "Y") ? "data-parsley-required='true'" : "data-parsley-required='false'";


    if ($readonly == true) {
        $ro = "readonly='readonly'";
    } else {
        $ro = "";
    }

    if ($jenis == "text" || $jenis == "email" || $jenis == "tel") { //bisa untuk email
        $data = "<input $data_parsley_group $data_parsley_required maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$value' type='$jenis' class='form-control go' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "tglbukti") { //bisa untuk email
        $tudey = date("d/m/Y");
        $value = $value == "" ? $tudey : date("d/m/Y", strtotime($value));
        //tglX2Indonesia($dt->tglinvoice);
        $data = "<input $data_parsley_group $data_parsley_required    maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$value' type='$jenis' class='form-control go' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "tglbuktiindo") { //bisa untuk email
        $tudey = date("Y-m-d");
        $value = $value == "" ? $tudey : tglX2Indonesia($value, "1");
        //tglX2Indonesia($dt->tglinvoice);
        $data = "<input $data_parsley_group $data_parsley_required    maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$value' type='$jenis' class='form-control-plaintext text-warning' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "plaintexttglbukti") { //bisa untuk email
        $tudey = date("d/m/Y");
        $value = $value == "" ? $tudey : date("d/m/Y", strtotime($value));

        $data = "<input $data_parsley_group $data_parsley_required    maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$value' type='$jenis' class='form-control-plaintext text-warning' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "plaintext") { //bisa untuk email
        $data = "<input  $data_parsley_group $data_parsley_required  id='$nm_id' name='$nm_id' value='$value' type='text' class='form-control-plaintext' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "plaintextcolor") { //bisa untuk email
        $data = "<input  $data_parsley_group $data_parsley_required  id='$nm_id' name='$nm_id' value='$value' type='text' class='form-control-plaintext text-warning' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "plaintextsuplier") { //bisa untuk email
        $dt = $CI->db->query("select concat(a.kode,' - ',a.nama) as data from m_suplier a where id='$value'")->row_array();
        $suplier = $dt["data"];

        $data = "<input  $data_parsley_group $data_parsley_required   id='$nm_id' name='$nm_id' value='$suplier' type='text' class='form-control-plaintext' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "plaintextmoney") { //bisa untuk email
        $data = "<input  $data_parsley_group $data_parsley_required  id='$nm_id' name='$nm_id' value='$value' type='text' class='form-control-plaintext formatmoney' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "plaintextmoneycolor") { //bisa untuk email
        // $value = str_replace(".00","",$value);
        // $value = str_replace(".50","",$value);
        $value = ceil($value);
        // echo $value;

        $data = "<input  $data_parsley_group $data_parsley_required  id='$nm_id' name='$nm_id' value='$value' type='text' class='form-control-plaintext text-warning formatmoney' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "plaintextdate") { //bisa untuk email
        $tanggal = tglSqlToIndo($value);
        $data = "<input  $data_parsley_group $data_parsley_required  id='$nm_id' name='$nm_id' value='$tanggal' type='text' class='form-control-plaintext' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "number") {
        $data = "<input $data_parsley_group $data_parsley_required  onkeypress='return isNumber(event)' maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$value' type='text' class='form-control go' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "decimal" || $jenis == "money" || $jenis == "decimaltext" || $jenis == "decimalkoma") { //bisa untuk email
        $data = "<input  $data_parsley_group $data_parsley_required onkeypress='return isNumber(event)'  maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$value' type='text' class='form-control go money' data-akhir='$akhir' $ro style='$style' />$deskripsi";
    } elseif ($jenis == "formatmoney") { //bisa untuk email
        $data = "<input  $data_parsley_group $data_parsley_required onkeypress='return isNumber(event)'  maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$value' type='text' class='form-control go formatmoney' data-akhir='$akhir' $ro style='$style' />$deskripsi";
    } elseif ($jenis == "numberprogress") { //bisa untuk email
        $data = "<input  $data_parsley_group $data_parsley_required  type='text' id='$nm_id' name='$nm_id' value='$value' />$deskripsi";
    } elseif ($jenis == "date") {
        if ($value != "") {
            $tanggal = tglSqlToIndo($value);
        } else {
            $tanggal = "";
        }
        $data = "<input  $data_parsley_group $data_parsley_required  type='text' class='form-control datetanggal'  id='$nm_id' name='$nm_id'
                     tabindex='$tabindex' value='$tanggal' $required $ro style='$style' />$deskripsi";
    } elseif ($jenis == "tahun") {

        $data = "<input  type='text' class='form-control tahun'  id='$nm_id' name='$nm_id'
                     tabindex='$tabindex' value='$value' $required $ro style='$style' />$deskripsi";
    } elseif ($jenis == "datetime") {
        if ($value != "") {
            $tanggal = tglSqlToIndo($value);
        } else {
            $tanggal = "";
        }
        $data = "<input   $data_parsley_group $data_parsley_required type='text' class='form-control datetanggaltime'  id='$nm_id' name='$nm_id'
                     tabindex='$tabindex' value='$tanggal' $required $ro style='$style' />$deskripsi";
    } elseif ($jenis == "time") {
        $data = "<input $data_parsley_group $data_parsley_required   type='text' class='form-control time'  id='$nm_id' name='$nm_id'
                     tabindex='$tabindex' value='$value' $required $ro style='$style' />$deskripsi";
    } elseif ($jenis == "sel") {
        $data = "<select  $data_parsley_group $data_parsley_required style='width:100%' data-urtab='$tabindex' data-akhir='$akhir' tabindex='$tabindex'   name='$nm_id'
            id='$nm_id' class='form-control selectpicker' data-live-search='true' data-style='btn-white' data-size='10' $ro required=$required><option></option>";
        $query = "select * from $base_tabel $where";
        $op = $CI->db->query($query)->result_array();
        foreach ($op as $k) {
            $id_op = $k['id'];
            $nama = $k["$base_kolom"];
            $pas = ($id_op == $value) ? 'selected' : '';
            $data = $data . "
          <option value='$id_op' $pas>$nama</option>";
        }

        $data = $data . "
      </select>";
    } elseif ($jenis == "select2") {
        $data = "<select  $data_parsley_group $data_parsley_required style='width:100%' data-urtab='$tabindex' data-akhir='$akhir' tabindex='$tabindex'   name='$nm_id'
           id='$nm_id' class='form-control select2' data-live-search='true' data-style='btn-white' data-size='10' $ro $required><option></option>";
        $query = "select * from $base_tabel $where";
        $op = $CI->db->query($query)->result_array();
        foreach ($op as $k) {
            $id_op = $k['id'];
            $nama = $k["$base_kolom"];
            $pas = ($id_op == $value) ? 'selected' : '';
            $data = $data . "
         <option value='$id_op' $pas>$nama</option>";
        }

        $data = $data . "
     </select>";
    } elseif ($jenis == "select2icon") {
        $data = "<select $data_parsley_group $data_parsley_required  style='width:100%' data-urtab='$tabindex' data-akhir='$akhir' tabindex='$tabindex'   name='$nm_id'
           id='$nm_id' class='form-control select2' data-live-search='true' data-style='btn-white' data-size='10' $ro $required><option></option>";
        $query = "select * from $base_tabel $where";
        $op = $CI->db->query($query)->result_array();
        foreach ($op as $k) {
            $id_op = $k['id'];
            $nama = $k["$base_kolom"];
            $pas = ($id_op == $value) ? 'selected' : '';
            $data = $data . "
         <option value='$id_op' $pas data-image='fa fa-$nama'>$nama</option>";
        }

        $data = $data . "
     </select>";
    } elseif ($jenis == "selcustomquery") {
        $data = "
                   <select  $data_parsley_group $data_parsley_required  data-urtab='$tabindex' data-akhir='$akhir' tabindex='$tabindex'  style='width: 100%' name='$nm_id'
                    id='$nm_id' class='select2 form-control'  $ro style='$style' $required>
                     <option></option>";
        $query = $customquery;
        $op = $CI->db->query($query)->result_array();
        foreach ($op as $k) {
            $id_op = $k['id'];
            $nama = $k["$base_kolom"];
            $pas = ($id_op == $value) ? 'selected' : '';
            $data = $data . "
                     <option value='$id_op' $pas>$nama</option>";
        }

        $data = $data . "
                   </select>";
    } elseif ($jenis == "combocustomquery") {
        $data = "
                   <select  $data_parsley_group $data_parsley_required  data-urtab='$tabindex' data-akhir='$akhir' tabindex='$tabindex'  style='width: 100%' name='$nm_id'
                    id='$nm_id' class='combobox'  $ro  $required>
                     <option></option>";
        $query = $customquery;
        $op = $CI->db->query($query)->result_array();
        foreach ($op as $k) {
            $id_op = $k['id'];
            $nama = $k["$base_kolom"];
            $pas = ($id_op == $value) ? 'selected' : '';
            $data = $data . "
                                    <option value='$id_op' $pas>$nama</option>";
        }

        $data = $data . "
                   </select>";
    } elseif ($jenis == "combosuplier") {
        $data = "
                   <select  $data_parsley_group $data_parsley_required  data-urtab='$tabindex' data-akhir='$akhir' tabindex='$tabindex'  style='width: 100%' name='$nm_id'
                    id='$nm_id' class='combobox'  $ro  $required>
                     <option></option>";
        $query1 = $CI->db->query("SELECT * FROM m_suplier WHERE isdeleted=0 AND isactive='Y' AND idjenis=1")->result_array();

        $op = $query1;
        foreach ($op as $k) {
            $id_op = $k['id'];
            $nama = $k["nama"];
            $pas = ($id_op == $value) ? 'selected' : '';
            $data .= "
                                    <option value='$id_op' $pas>$nama</option>";
        }

        $pas2 = ($value == "EXTERNAL") ? "selected" : "";
        $hsc = $CI->db->query("select * from divisi where category='hs'")->row_array();
        $namacabang = $hsc["name"];

        $data .= "<option value='EXTERNAL' $pas2>$namacabang</option>";

        $data .= "

                   </select>";
    } elseif ($jenis == "textarea") {
        $data = "         <textarea $data_parsley_group $data_parsley_required  $ro  maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id'
                           class='form-control noenter'  rows='2' style='$style'>$value</textarea>$deskripsi";
    } elseif ($jenis == "summernote") {
        $data = "         <textarea $data_parsley_group $data_parsley_required  $ro  maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id'
                    class='form-control summernote'  rows='4' style='$style'>$value</textarea> $deskripsi";
    } elseif ($jenis == "plaintextarea") {
        $data = "         <textarea  $data_parsley_group $data_parsley_required $ro  maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id'
                           class='form-control-plaintext noenter'  rows='2' style='$style'>$value</textarea>$deskripsi";
    } elseif ($jenis == "checkbox") {
        if ($value == "Y") {
            $checked = "checked";
        } else {
            $checked = "";
        }
        if (isset($customdata["ketcheckbox"])) {
            $ketcheckbox = $customdata["ketcheckbox"];
        } else {
            $ketcheckbox = "YA / TIDAK";
        }

        $data = "<div class='checkbox checkbox-css'>
                   <input type='checkbox' id='$nm_id' name='$nm_id' value='' $checked />
                   <label for='$nm_id'>$ketcheckbox</label>
                   </div>";
    } elseif ($jenis == "angka") { //bisa untuk email
        $data = "<input  $data_parsley_group $data_parsley_required  onkeypress='return isNumber(event)'  maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$value' type='text' class='form-control go angka' data-akhir='$akhir' $ro style='$style' />$deskripsi";
    } elseif ($jenis == "croppie") {


        $folderimage = $croppie["folderimage"];
        $image_id    = $croppie["data"]["image_id"];
        $modal_id    = $croppie["data"]["modal_id"];
        $modal_body    = $croppie["data"]["modal_body"];


        $file        = ($value == "") ? "pilihimage.png" : $value;
        $pict        = base_url() . $folderimage . "/lampiran/" . $file;

        // print_r($croppie["data"]);

        $showie = wizardCrop($croppie["data"]);

        $data = "<img style='cursor:pointer' id='$image_id' width='400px' src='$pict' class='img-fluid' alt=''>
                 <input type='hidden' name='$nm_id' id='$nm_id' value='$value' $required >  

                    <div style='z-index: 1400;height:700px' class='modal modal-message fade show' id='$modal_id' >
                    <div class='modal-dialog' >
                        <div class='modal-content' style='text-align:center'>
                            <div id='$modal_body' class='modal-body' style='margin-left:0px;'>
                               
                                $showie
                               
                            </div>
                                <div class='modal-footer'>
                                </div>
                        </div>
                    </div>
                </div>  

        
                 ";
    } elseif ($jenis == "checkboxgroup") {

        $jmlkolom = $customdata["jmlkolom"];
        $maxbaris = $customdata["maxbaris"];
        $query    = $customquery;
        $op       = $CI->db->query($query);
        $urut     = -1;
        $jmitem   = $op->num_rows();
        $colmd = 12 / $jmlkolom;

        $items  = $op->result_array();

        $dtval = explode(",", $value);


        $data = "
                  <div class='row'>
                 ";

        for ($i = 0; $i < ($jmlkolom * $maxbaris); $i++) {
            $urut++;

            if ($i == 0) { // baris pertama
                $data .= "
                          <div class='col-md-$colmd'>";
            } elseif (($i % $maxbaris) == 0 && $i != 1) { // jika per kolom sudah habis
                $data .= "
                           </div>";
                $data .= "
                           <div class='col-md-$colmd'>
                           ";
            }

            if (!empty($items[$i])) {
                $d = $items[$i];
                $data .= "
                            <div class='checkbox checkbox-css'>";
                $id_op = $items[$i]['id'];
                $nama  = $items[$i]["$base_kolom"];
                $nmcheck = $nm_id . "[]";
                $idnya = "id_$nm_id" . "_" . $i;

                $pas = "";
                if (in_array($id_op, $dtval)) {
                    $pas = "checked";
                }


                $data .= "
                                <input $pas type='checkbox' name='$nmcheck' id='$idnya' value='$id_op'/>
                                <label for='$idnya'>$nama</label>
                            ";

                $data .= "</div>";

                // $data .= ContentColumnHorizontal($d, $act, $master_tabel, $id_item, $tabindex, $urut, $jmitem);
                // $data .= "
                //         </div>";
            }

            if ($i == (($jmlkolom * $maxbaris) - 1)) { //baris terakhir
                $data .= "
                              </div>";
            }
        }

        $data .= "</div>";
    } elseif ($jenis == "radiogroup") {

        $jmlkolom = $customdata["jmlkolom"];
        $maxbaris = $customdata["maxbaris"];
        $query    = $customquery;
        // print_r($customdata);
        $op       = $CI->db->query($query);
        $urut     = -1;
        $jmitem   = $op->num_rows();
        $colmd = 12 / $jmlkolom;

        $items  = $op->result_array();


        $data = "
                  <div class='row'>
                 ";

        for ($i = 0; $i < ($jmlkolom * $maxbaris); $i++) {
            $urut++;

            if ($i == 0) { // baris pertama
                $data .= "
                          <div class='col-md-$colmd'>";
            } elseif (($i % $maxbaris) == 0) { // jika per kolom sudah habis
                $data .= "
                           </div>";
                $data .= "
                           <div class='col-md-$colmd'>
                           ";
            }

            if (!empty($items[$i])) {
                $d = $items[$i];
                $data .= "
                            <div class='radio radio-css'>";
                $id_op = $items[$i]['id'];
                $nama  = $items[$i]["$base_kolom"];
                $nmcheck = $nm_id . "[]";
                $idnya = "id_$nm_id" . "_" . $urut;
                $pas = ($id_op == $value) ? 'checked' : '';
                $data .= "
                                <input $pas type='radio' value='$id_op' name='$nm_id' id='$idnya'/>
                                <label for='$idnya'>$nama</label>
                            ";

                $data .= "</div>";

                // $data .= ContentColumnHorizontal($d, $act, $master_tabel, $id_item, $tabindex, $urut, $jmitem);
                // $data .= "
                //         </div>";
            }

            if ($i == (($jmlkolom * $maxbaris) - 1)) { //baris terakhir
                $data .= "
                              </div>";
            }
        }

        $data .= "</div>";
    } elseif ($jenis == "radiobutton") {
        $data = "
                  <div class='btn-group btn-group-toggle radiobutton' data-toggle='buttons'>
               ";
        $query = $customquery;
        $op = $CI->db->query($query)->result_array();
        $urut = 0;
        foreach ($op as $k) {
            $urut++;
            $id_op = $k['id'];
            $nama = $k["$base_kolom"];
            $pas = ($id_op == $value) ? 'active' : '';
            // $pas2 = ($id_op == $value) ? 'btn-success' : 'btn-secondary';
            $idnya = "id_$nm_id" . "_" . $urut;
            $data .= "<label id='label_$idnya' class='btn $pas btn-xs' role='button'>
                                        <input $required type='radio' value='$id_op' name='$nm_id' id='$idnya'>$nama
                                      </label>";
        }

        $data .=  "
           
            </div>";
    } elseif ($jenis == "status") { //bisa untuk email
        // echo "ini value $value";
        if ($value == "O" || $value == "") {
            $ket = "Open";
            $indi = "btn-danger";
        } elseif ($value == "W") {
            $ket = "Waiting Approval";
            $indi = "btn-danger";
        } elseif ($value == "A") {
            $ket = "Approve";
            $indi = "btn-info";
        } elseif ($value == "P") {
            $ket = "Progress";
            $indi = "btn-warning";
        } elseif ($value == "C") {
            $ket = "Close";
            $indi = "btn-success";
        } elseif ($value == "I") {
            $ket = "Belum Lunas";
            $indi = "btn-danger";
        } elseif ($value == "R") {
            $ket = "Retur!";
            $indi = "btn-danger";
        } else {
            $ket = "Open";
            $indi = "btn-danger";
        }
        $data = "<button id='buttonstatus' class='btn btn-sm $indi ' style='width:100%'>$ket</button>
                  <input id='$nm_id' name='$nm_id' value='$value' 
                   type='text' class='' 
                   data-akhir='$akhir'
                    style='display:none'/>";
    } elseif ($jenis == "uploadpdf") {
        $idupload = $nm_id . "_uploadpdf";
        $textbutton = ($value == "") ? "Belum Upload" : "Preview";
        $classbutton = ($value == "") ? "danger" : "success";
        $classpreview = ($value == "") ? "" : "previewpdf";
        $idbutton = "buttonpreview_" . $nm_id;


        $data = "
                <div class='btn-group' style='margin-top:10px'>
                <input type='file' class='filestyle' data-input='false' id='$idupload' name='datafilephoto'>
                <input style='height:42px' value='$value' class='form-control' type='text' id='$nm_id' name='$nm_id' readonly='readonly'>
                <button id='$idbutton' type='button' data-file='$value' class='btn btn-xs btn-$classbutton $classpreview' >$textbutton</button>
                </div>
               
                       ";
    }elseif ($jenis == "uploadfile") {
        $idupload = $nm_id . "_uploadfile";
        $textbutton = ($value == "") ? "Belum Upload" : "Preview";
        $classbutton = ($value == "") ? "danger" : "success";
        $classpreview = ($value == "") ? "" : "previewpdf";
        $idbutton = "buttonpreview_" . $nm_id;


        $data = "
                <div class='btn-group' style='margin-top:10px'>
                <input type='file' class='filestyle' data-input='false' id='$idupload' name='datafilephoto'>
                <input style='height:42px' value='$value' class='form-control' type='text' id='$nm_id' name='$nm_id' readonly='readonly'>
                <button id='$idbutton' type='button' data-file='$value' class='btn btn-xs btn-$classbutton $classpreview' >$textbutton</button>
                </div>
               
                       ";
    }
    return $data;
}

function statusKolam($statuskolam)
{
    if ($statuskolam == "O") {
        $class = "btn btn-danger btn-xs";
        $text = "TIDAK AKTIF";
    } elseif ($statuskolam == "C") {
        $class = "btn btn-success btn-xs";
        $text = "AKTIF";
    }

    return "<button id='' type='button' class='$class'>$text</button>";
}

function isiContent($autofocus, $tabindex, $required, $nm_id, $value, $jenis, $base_tabel, $base_kolom, $akhir, $maxlength, $readonly, $where, $style, $customquery, $customdata = NULL, $croppie = NULL)
{
    $isideskripsi = (isset($customdata["deskripsi"])) ? $customdata["deskripsi"] : "";
    $deskripsi = ($isideskripsi == "") ? "" : "<small class='f-s-12 text-grey-darker'>$isideskripsi</small>";
    $CI = &get_instance();
    if ($readonly == true) {
        $ro = "readonly='readonly'";
    } else {
        $ro = "";
    }

    if ($jenis == "text" || $jenis == "email" || $jenis == "tel") { //bisa untuk email
        $data = "<input   maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$value' type='$jenis' class='form-control go' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "password") { //bisa untuk email
        $data = "<input   maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$value' type='password' class='form-control ' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "tglbukti") { //bisa untuk email
        $tudey = date("d/m/Y");
        $value = $value == "" ? $tudey : date("d/m/Y", strtotime($value));
        //tglX2Indonesia($dt->tglinvoice);
        $data = "<input   maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$value' type='$jenis' class='form-control go' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "tglbuktiindo") { //bisa untuk email
        $tudey = date("Y-m-d");
        $value = $value == "" ? $tudey : tglX2Indonesia($value, "1");
        //tglX2Indonesia($dt->tglinvoice);
        $data = "<input   maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$value' type='$jenis' class='form-control-plaintext text-warning' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "plaintexttglbukti") { //bisa untuk email
        $tudey = date("d/m/Y");
        $value = $value == "" ? $tudey : date("d/m/Y", strtotime($value));

        $data = "<input   maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$value' type='$jenis' class='form-control-plaintext text-success' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "plaintext") { //bisa untuk email
        $data = "<input  id='$nm_id' name='$nm_id' value='$value' type='text' class='form-control-plaintext' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "plaintextcolor") { //bisa untuk email
        $data = "<input  id='$nm_id' name='$nm_id' value='$value' type='text' class='form-control-plaintext text-success' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "plaintextsuplier") { //bisa untuk email
        $dt = $CI->db->query("select concat(a.kode,' - ',a.nama) as data from m_suplier a where id='$value'")->row_array();
        $suplier = $dt["data"];

        $data = "<input  id='$nm_id' name='$nm_id' value='$suplier' type='text' class='form-control-plaintext' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "plaintextmoney") { //bisa untuk email
        $data = "<input  id='$nm_id' name='$nm_id' value='$value' type='text' class='form-control-plaintext formatmoney' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "plaintextmoneycolor") { //bisa untuk email
        // $value = str_replace(".00","",$value);
        // $value = str_replace(".50","",$value);
        $value = ceil($value);
        // echo $value;

        $data = "<input  id='$nm_id' name='$nm_id' value='$value' type='text' class='form-control-plaintext text-success formatmoney' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "plaintextdate") { //bisa untuk email
        $tanggal = tglSqlToIndo($value);
        $data = "<input  id='$nm_id' name='$nm_id' value='$tanggal' type='text' class='form-control-plaintext' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "moneydecimal") {
        $data = "<input onkeypress='return isNumber(event)'  maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$value' type='text' class='form-control go moneydecimal' data-akhir='$akhir' $ro style='$style' />";
    } elseif ($jenis == "selcustomquery_plaintext") {
        $query = $customquery;
        $op = $CI->db->query($query)->result_array();
        foreach ($op as $k) {
            $id_op = $k['id'];
            $nama = $k["$base_kolom"];
            if ($id_op == $value) {
                break;
            }
        }
        $data = "<input   maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$nama' type='text' class='form-control-plaintext text-warning' data-akhir='$akhir' $ro style='$style'/>";
    } elseif ($jenis == "number" || $jenis == "nourut") {
        $data = "<input onkeypress='return isNumber(event)' maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$value' type='text' class='form-control go' data-akhir='$akhir' $ro style='$style'/>$deskripsi";
    } elseif ($jenis == "decimal" || $jenis == "money" || $jenis == "decimaltext" || $jenis == "decimalkoma") { //bisa untuk email
        $data = "<input onkeypress='return isNumber(event)'  maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$value' type='text' class='form-control go money' data-akhir='$akhir' $ro style='$style' />$deskripsi";
    } elseif ($jenis == "formatmoney") { //bisa untuk email
        $data = "<input onkeypress='return isNumber(event)'  maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$value' type='text' class='form-control go formatmoney' data-akhir='$akhir' $ro style='$style' />$deskripsi";
    } elseif ($jenis == "numberprogress") { //bisa untuk email
        $data = "<input  type='text' id='$nm_id' name='$nm_id' value='$value' />$deskripsi";
    } elseif ($jenis == "date") {
        if ($value != "") {
            $tanggal = tglSqlToIndo($value);
        } else {
            $tanggal = "";
        }
        $data = "<input  type='text' class='form-control datetanggal'  id='$nm_id' name='$nm_id'
                     tabindex='$tabindex' value='$tanggal' $required $ro style='$style' />$deskripsi";
    } elseif ($jenis == "tahun") {
        // if ($value != "") {
        //     $tanggal = tglSqlToIndo($value);
        // } else {
        //     $tanggal = "";
        // }

        $tanggal = $value;

        $data = "<input  type='text' class='form-control month'  id='$nm_id' name='$nm_id'
                     tabindex='$tabindex' value='$tanggal' $required $ro style='$style' />$deskripsi";
    } elseif ($jenis == "datetime") {
        if ($value != "") {
            $tanggal = tglSqlToIndo($value);
        } else {
            $tanggal = "";
        }
        $data = "<input  type='text' class='form-control datetanggaltime'  id='$nm_id' name='$nm_id'
                     tabindex='$tabindex' value='$tanggal' $required $ro style='$style' />$deskripsi";
    } elseif ($jenis == "time") {
        $data = "<input  type='text' class='form-control time'  id='$nm_id' name='$nm_id'
                     tabindex='$tabindex' value='$value' $required $ro style='$style' />$deskripsi";
    } elseif ($jenis == "sel") {
        $data = "<select style='width:100%' data-urtab='$tabindex' data-akhir='$akhir' tabindex='$tabindex'   name='$nm_id'
            id='$nm_id' class='form-control selectpicker' data-live-search='true' data-style='btn-white' data-size='10' $ro required=$required><option></option>";
        $query = "select * from $base_tabel $where";
        $op = $CI->db->query($query)->result_array();
        foreach ($op as $k) {
            $id_op = $k['id'];
            $nama = $k["$base_kolom"];
            $pas = ($id_op == $value) ? 'selected' : '';
            $data = $data . "
          <option value='$id_op' $pas>$nama</option>";
        }

        $data = $data . "
      </select>";
    } elseif ($jenis == "select2") {
        $data = "<select style='width:100%' data-urtab='$tabindex' data-akhir='$akhir' tabindex='$tabindex'   name='$nm_id'
           id='$nm_id' class='form-control select2' data-live-search='true' data-style='btn-white' data-size='10' $ro $required><option></option>";
        $query = "select * from $base_tabel $where";
        $op = $CI->db->query($query)->result_array();
        foreach ($op as $k) {
            $id_op = $k['id'];
            $nama = $k["$base_kolom"];
            $pas = ($id_op == $value) ? 'selected' : '';
            $data = $data . "
         <option value='$id_op' $pas>$nama</option>";
        }

        $data = $data . "
     </select>";
    } elseif ($jenis == "select2icon") {
        $data = "<select style='width:100%' data-urtab='$tabindex' data-akhir='$akhir' tabindex='$tabindex'   name='$nm_id'
           id='$nm_id' class='form-control select2' data-live-search='true' data-style='btn-white' data-size='10' $ro $required><option></option>";
        $query = "select * from $base_tabel $where";
        $op = $CI->db->query($query)->result_array();
        foreach ($op as $k) {
            $id_op = $k['id'];
            $nama = $k["$base_kolom"];
            $pas = ($id_op == $value) ? 'selected' : '';
            $data = $data . "
         <option value='$id_op' $pas data-image='fa fa-$nama'>$nama</option>";
        }

        $data = $data . "
     </select>";
    } elseif ($jenis == "selcustomquery") {
        $data = "
                   <select  data-urtab='$tabindex' data-akhir='$akhir' tabindex='$tabindex'  style='width: 100%' name='$nm_id'
                    id='$nm_id' class='select2 form-control'  $ro style='$style' $required>
                     <option></option>";
        $query = $customquery;
        // echo "ini $nm_id query ".$query;
        $op = $CI->db->query($query)->result_array();
        foreach ($op as $k) {
            $id_op = $k['id'];
            $nama = $k["$base_kolom"];
            $pas = ($id_op == $value) ? 'selected' : '';
            $data = $data . "
                     <option value='$id_op' $pas>$nama</option>";
        }

        $data = $data . "
                   </select>";
    } elseif ($jenis == "selcustomqueryAjax") {
        $query = $customquery . " and a.id = '" . $value . "'";
        $op = $CI->db->query($query)->row_array();

        $nilai = !empty($op["$base_kolom"]) ? $op["$base_kolom"] : "";
        $data = "
                   <select  data-urtab='$tabindex' data-akhir='$akhir' tabindex='$tabindex'  style='width: 100%' name='$nm_id'
                    id='$nm_id' class='select2 form-control'  $ro style='$style' $required>
                     <option value='$value'>$nilai</option>";

        $data = $data . "
                   </select>";
    } elseif ($jenis == "selcustomqueryWithCrudAjax") {
        $data = " <div class='input-group'>
                    <select data-urtab='$tabindex' data-akhir='$akhir' tabindex='$tabindex' 
                    style='width:90%' class='select2 form-control' tabindex='-1' name='$nm_id' id='$nm_id'
                        aria-hidden='true'  $ro style='$style' $required>
                        ";
        $query = $customquery . " and a.id = '" . $value . "'";
        $op = $CI->db->query($query)->row_array();
        $nilai = !empty($op) ? $op["$base_kolom"] : "";

        $label = $customdata["label"];
        $tooltip_button_add = "Tambah $label";
        $id_button_add = "add_" . $nm_id;


        $data .= " <option value='$value'>$nilai</option>
                   </select>
                    <div class='input-group-append' style='width:10%'>
                        <button id='$id_button_add' style='height:33px' type='button' data-toggle='tooltip' title='$tooltip_button_add'
                            class='btn btn-yellow dropdown-toggle no-caret'>
                            <i class='fa fa-plus'></i>
                        </button>
                    </div>
                </div>";
    } elseif ($jenis == "selcustomqueryplaintext") {

        $query = $customquery;
        $op = $CI->db->query($query)->result_array();
        $nama = "";
        foreach ($op as $k) {
            $id_op = $k['id'];
            $nama = $k["$base_kolom"];
            if ($id_op == $value) {
                break;
            }
            // $pas = ($id_op == $value) ? $nama : '';

        }

        $data = "<input   maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$nama' type='text' class='form-control-plaintext go text-success' data-akhir='$akhir' $ro style='$style'/>";
    } elseif ($jenis == "selcustomqueryWithCrud") {
        $data = " <div class='input-group'>
                    <select data-urtab='$tabindex' data-akhir='$akhir' tabindex='$tabindex' style='width:90%' class='select2 form-control' tabindex='-1' name='$nm_id' id='$nm_id'
                        aria-hidden='true'  $ro style='$style' $required>
                        <option></option>";
        $query = $customquery;

        // $dbkhayoakun = $CI->load->database('default', TRUE); 
        $op = $CI->db->query($query)->result_array();

        foreach ($op as $k) {
            $id_op = $k['id'];
            $nama = $k["$base_kolom"];
            $pas = ($id_op == $value) ? 'selected' : '';
            $data = $data . "
                            <option value='$id_op' $pas>$nama</option>";
        }
        // $tooltip_button_add = $customdata["tooltip_button_add"];
        $label = $customdata["label"];
        $tooltip_button_add = "Tambah $label";
        // $id_button_add = $customdata["id_button_add"];
        $id_button_add = "add_" . $nm_id;
        $data .= " </select>
                    <div class='input-group-append'>
                        <button id='$id_button_add' style='height:33px' type='button' data-toggle='tooltip' title='$tooltip_button_add'
                            class='btn btn-yellow dropdown-toggle no-caret'>
                            <i class='fa fa-plus'></i>
                        </button>
                    </div>
                </div>";

        $data .= "<div class='modal modal-message fade' id='modalCrud' style='width:100%!important'>
                        <div class='modal-dialog'>
                            <div class='modal-content'>
                    
                                <div id='bodyCrud' class='modal-body' style='width:100%'>
                                    Woyooo
                                </div>
                    
                    
                            </div>
                    
                        </div>
                    </div>";
    } elseif ($jenis == "combocustomquery") {
        $data = "
                   <select autocomplete='off'  data-urtab='$tabindex' data-akhir='$akhir' tabindex='$tabindex'  style='width: 100%' name='$nm_id'
                    id='$nm_id' class='combobox'  $ro  $required>
                     <option></option>";
        $query = $customquery;
        $op = $CI->db->query($query)->result_array();
        foreach ($op as $k) {
            $id_op = $k['id'];
            $nama = $k["$base_kolom"];
            $pas = ($id_op == $value) ? 'selected' : '';
            $data = $data . "
                                    <option value='$id_op' $pas>$nama</option>";
        }

        $data = $data . "
                   </select>";
    } elseif ($jenis == "combosuplier") {
        $data = "
                   <select  data-urtab='$tabindex' data-akhir='$akhir' tabindex='$tabindex'  style='width: 100%' name='$nm_id'
                    id='$nm_id' class='combobox'  $ro  $required>
                     <option></option>";
        $query1 = $CI->db->query("SELECT * FROM m_suplier WHERE isdeleted=0 AND isactive='Y' AND idjenis=1")->result_array();

        $op = $query1;
        foreach ($op as $k) {
            $id_op = $k['id'];
            $nama = $k["nama"];
            $pas = ($id_op == $value) ? 'selected' : '';
            $data .= "
                                    <option value='$id_op' $pas>$nama</option>";
        }

        $pas2 = ($value == "EXTERNAL") ? "selected" : "";
        $hsc = $CI->db->query("select * from divisi where category='hs'")->row_array();
        $namacabang = $hsc["name"];

        $data .= "<option value='EXTERNAL' $pas2>$namacabang</option>";

        $data .= "

                   </select>";
    } elseif ($jenis == "textarea") {
        $data = "         <textarea $ro  maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id'
                           class='form-control noenter'  rows='2' style='$style'>$value</textarea>$deskripsi";
    } elseif ($jenis == "textareawithfile") {
        $data = "         <textarea $ro  maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id'
                           class='form-control noenter'  rows='2' style='$style'>$value</textarea>$deskripsi";
    } elseif ($jenis == "summernote") {
        $data = "         <textarea $ro  maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id'
                    class='form-control summernote'  rows='4' style='$style'>$value</textarea> $deskripsi";
    } elseif ($jenis == "plaintextarea") {
        $data = "         <textarea $ro  maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id'
                           class='form-control-plaintext noenter'  rows='2' style='$style'>$value</textarea>$deskripsi";
    } elseif ($jenis == "checkbox") {

        if ($value == "Y") {
            $checked = "checked";
            $value = "1";
        } else {
            $checked = "";
            $value = "0";
        }

        if (isset($customdata["ketcheckbox"])) {
            $ketcheckbox = $customdata["ketcheckbox"];
        } else {
            $ketcheckbox = "YA / TIDAK";
        }

        $data = "<div class='switcher switcher-warning'>
                    <input type='checkbox' id='$nm_id' name='$nm_id' value='$value' $checked>
                    <label for='$nm_id'>$ketcheckbox</label>
                </div>";

        // $data = "<div class='checkbox checkbox-css'>
        //            <input type='checkbox' id='$nm_id' name='$nm_id' value='' $checked />
        //            <label for='$nm_id'>$ketcheckbox</label>
        //            </div>";

    } elseif ($jenis == "angka") { //bisa untuk email
        $data = "<input  onkeypress='return isNumber(event)'  maxlength='$maxlength' tabindex='$tabindex' $required id='$nm_id' name='$nm_id' value='$value' type='text' class='form-control go angka' data-akhir='$akhir' $ro style='$style' />$deskripsi";
    } elseif ($jenis == "croppie") {

        // print_r($croppie);
        //folderimage
        $folderimage = $croppie["folderimage"];
        $image_id    = $croppie["data"]["image_id"];
        $modal_id    = $croppie["data"]["modal_id"];
        $modal_body    = $croppie["data"]["modal_body"];


        $file        = ($value == "") ? "pilihimage.png" : $value;
        $pict        = base_url() . $folderimage . "/lampiran/" . $file;

        // print_r($croppie["data"]);

        $showie = wizardCrop($croppie["data"]);

        $data = "<img style='cursor:pointer' id='$image_id' width='200px' src='$pict' class='img-fluid' alt=''>
                 <input type='hidden' name='$nm_id' id='$nm_id' value='$value' $required >  

                    <div style='z-index: 1400;height:700px' class='modal modal-message fade show' id='$modal_id'   style='width:100%;height:700px!important'>
                    <div class='modal-dialog' >
                        <div class='modal-content' style='text-align:center'>
                            <div id='$modal_body' class='modal-body' style='margin-left:0px;'>
                               
                                $showie
                               
                            </div>
                                <div class='modal-footer'>
                                </div>
                        </div>
                    </div>
                </div>  

        
                 ";
    } elseif ($jenis == "checkboxgroup") {

        $jmlkolom = $customdata["jmlkolom"];
        $maxbaris = $customdata["maxbaris"];
        $query    = $customquery;
        $op       = $CI->db->query($query);
        $urut     = -1;
        $jmitem   = $op->num_rows();
        $colmd = 12 / $jmlkolom;

        $items  = $op->result_array();

        $dtval = explode(",", $value);


        $data = "
                  <div class='row'>
                 ";

        for ($i = 0; $i < ($jmlkolom * $maxbaris); $i++) {
            $urut++;

            if ($i == 0) { // baris pertama
                $data .= "
                          <div class='col-md-$colmd'>";
            } elseif (($i % $maxbaris) == 0 && $i != 1) { // jika per kolom sudah habis
                $data .= "
                           </div>";
                $data .= "
                           <div class='col-md-$colmd'>
                           ";
            }

            if (!empty($items[$i])) {
                $d = $items[$i];
                $data .= "
                            <div class='checkbox checkbox-css'>";
                $id_op = $items[$i]['id'];
                $nama  = $items[$i]["$base_kolom"];
                $nmcheck = $nm_id . "[]";
                $idnya = "id_$nm_id" . "_" . $i;

                $pas = "";
                if (in_array($id_op, $dtval)) {
                    $pas = "checked";
                }


                $data .= "
                                <input $pas type='checkbox' name='$nmcheck' id='$idnya' value='$id_op'/>
                                <label for='$idnya'>$nama</label>
                            ";

                $data .= "</div>";

                // $data .= ContentColumnHorizontal($d, $act, $master_tabel, $id_item, $tabindex, $urut, $jmitem);
                // $data .= "
                //         </div>";
            }

            if ($i == (($jmlkolom * $maxbaris) - 1)) { //baris terakhir
                $data .= "
                              </div>";
            }
        }

        $data .= "</div>";
    } elseif ($jenis == "radiogroup") {

        $jmlkolom = $customdata["jmlkolom"];
        $maxbaris = $customdata["maxbaris"];
        $query    = $customquery;
        $op       = $CI->db->query($query);
        $urut     = -1;
        $jmitem   = $op->num_rows();
        $colmd = 12 / $jmlkolom;

        $items  = $op->result_array();


        $data = "
                  <div class='row'>
                 ";

        for ($i = 0; $i < ($jmlkolom * $maxbaris); $i++) {
            $urut++;

            if ($i == 0) { // baris pertama
                $data .= "
                          <div class='col-md-$colmd'>";
            } elseif (($i % $maxbaris) == 0) { // jika per kolom sudah habis
                $data .= "
                           </div>";
                $data .= "
                           <div class='col-md-$colmd'>
                           ";
            }

            if (!empty($items[$i])) {
                $d = $items[$i];
                $data .= "
                            <div class='radio radio-css'>";
                $id_op = $items[$i]['id'];
                $nama  = $items[$i]["$base_kolom"];
                $nmcheck = $nm_id . "[]";
                $idnya = "id_$nm_id" . "_" . $urut;
                $pas = ($id_op == $value) ? 'checked' : '';
                $data .= "
                                <input $pas type='radio' value='$id_op' name='$nm_id' id='$idnya'/>
                                <label for='$idnya'>$nama</label>
                            ";

                $data .= "</div>";

                // $data .= ContentColumnHorizontal($d, $act, $master_tabel, $id_item, $tabindex, $urut, $jmitem);
                // $data .= "
                //         </div>";
            }

            if ($i == (($jmlkolom * $maxbaris) - 1)) { //baris terakhir
                $data .= "
                              </div>";
            }
        }

        $data .= "</div>";
    } elseif ($jenis == "radiobutton") {
        $data = "
                  <div class='btn-group btn-group-toggle radiobutton' data-toggle='buttons'>
               ";
        $query = $customquery;
        $op = $CI->db->query($query)->result_array();
        $urut = 0;
        foreach ($op as $k) {
            $urut++;
            $id_op = $k['id'];
            $nama = $k["$base_kolom"];
            $pas = ($id_op == $value) ? 'active' : '';
            // $pas2 = ($id_op == $value) ? 'btn-success' : 'btn-secondary';
            $idnya = "id_$nm_id" . "_" . $urut;
            $data .= "<label id='label_$idnya' class='btn $pas btn-xs' role='button'>
                                        <input $required type='radio' value='$id_op' name='$nm_id' id='$idnya'>$nama
                                      </label>";
        }

        $data .=  "
           
            </div>";
    } elseif ($jenis == "statusproduksi") { //bisa untuk email
        // echo "ini value $value";
        if ($value == "O" || $value == "") {
            $ket = "Open";
            $indi = "btn-danger";
        } elseif ($value == "I") {
            $ket = "Proses Produksi";
            $indi = "btn-warning";
        }
        $data = "<button id='buttonstatus' class='btn btn-sm $indi ' style='width:100%'>$ket</button>
                  <input id='$nm_id' name='$nm_id' value='$value' 
                   type='text' class='' 
                   data-akhir='$akhir'
                    style='display:none'/>";
    } elseif ($jenis == "status") { //bisa untuk email
        // echo "ini value $value";
        if ($value == "O" || $value == "") {
            $ket = "Open";
            $indi = "btn-danger";
        } elseif ($value == "W") {
            $ket = "Waiting Approval";
            $indi = "btn-danger";
        } elseif ($value == "A") {
            $ket = "Approve";
            $indi = "btn-info";
        } elseif ($value == "P") {
            $ket = "Progress";
            $indi = "btn-warning";
        } elseif ($value == "C") {
            $ket = "Close";
            $indi = "btn-success";
        } elseif ($value == "I") {
            $ket = "Belum Lunas";
            $indi = "btn-danger";
        } elseif ($value == "R") {
            $ket = "Retur!";
            $indi = "btn-danger";
        }
        $data = "<button id='buttonstatus' class='btn btn-sm $indi ' style='width:100%'>$ket</button>
                  <input id='$nm_id' name='$nm_id' value='$value' 
                   type='text' class='' 
                   data-akhir='$akhir'
                    style='display:none'/>";
    } elseif ($jenis == "uploadpdf") {
        $idupload = $nm_id . "_uploadpdf";
        $textbutton = ($value == "") ? "Belum Upload" : "Preview";
        $classbutton = ($value == "") ? "danger" : "success";
        $classpreview = ($value == "") ? "" : "previewpdf";
        $idbutton = "buttonpreview_" . $nm_id;


        $data = "
                <div class='btn-group' style='margin-top:10px'>
                <input type='file' class='filestyle' data-input='false' id='$idupload' name='datafilephoto'>
                <input style='height:42px' value='$value' class='form-control' type='text' id='$nm_id' name='$nm_id' readonly='readonly'>
                <button id='$idbutton' type='button' data-file='$value' class='btn btn-xs btn-$classbutton $classpreview' >$textbutton</button>
                </div>
               
                       ";
    }elseif ($jenis == "uploadfile") {
        $idupload = $nm_id . "_uploadfile";
        $textbutton = ($value == "") ? "Belum Upload" : "Preview";
        $classbutton = ($value == "") ? "danger" : "success";
        $classpreview = ($value == "") ? "" : "previewpdf";
        $idbutton = "buttonpreview_" . $nm_id;


        $data = "
                <div class='btn-group' style='margin-top:10px'>
                <input type='file' class='filestyle' data-input='false' id='$idupload' name='datafilephoto'>
                <input style='height:42px' value='$value' class='form-control' type='text' id='$nm_id' name='$nm_id' readonly='readonly'>
                <button id='$idbutton' type='button' data-file='$value' class='btn btn-xs btn-$classbutton $classpreview' >$textbutton</button>
                </div>
               
                       ";
    }elseif ($jenis == "datenext") {
        if ($value != "") {
            $tanggal = tglSqlToIndo($value);
        } else {
            $tanggal = "";
        }
        $data = "<input  type='text' class='form-control datetanggalnext'  id='$nm_id' name='$nm_id'
                     tabindex='$tabindex' value='$tanggal' $required $ro style='$style' />$deskripsi";
    }
    return $data;
}

function wizardCrop($content)
{
    $div_id = $content["div_id"];
    $input_id = $content["input_id"];
    $btnupload = $content["btnupload"];
    $camera = $content["camera"];

    if ($camera) {
        $attr = "capture='camera' accept='image/*'";
    } else {
        $attr = "accept='image/*;capture=camera'";
    }

    $hasil = "
    
      <input data-input='false' type='file' id='$input_id' $attr  class='filestyle' value='Upload Foto'>
      <div class='input-group' style='margin-top:-41px;margin-left:120px'> 
      <button class='btn btn-success ' id='$btnupload' type='button'>Simpan Gambar</button>
      <a href='javascript:;' class='btn btn-white pull-right' data-dismiss='modal'> Close </a>
 </div>
 <br>
 <div id='$div_id'></div>
 <input type='hidden' id='imagebase64' name='imagebase64'>
 
 ";
    return $hasil;
}

function ContentTemplate2($items, $act, $master_tabel, $id_item)
{
    $tabindex = 0;
    $urut = -1;
    $data = "";
    $jmitem = count($items);
    foreach ($items as $d) {
        $tabindex++;
        $urut++;
        $akhir = ($jmitem == $tabindex) ? "Y" : "T"; //penanda item terakhir..fungsi jika enter langsung klik button
        $autofocus = ($urut == 0) ? "autofocus" : ""; //penanda pertama kali
        $label = $d['label'];
        $required = ($d['required'] == "Y") ? "required=required" : "";
        $nm_id = $d['nm'];
        $ro = $d['readonly'];
        $value = ($act == "edit") ? val($master_tabel, $nm_id, $id_item) : "";
        $jenis = $d['jns'];
        $maxlength = $d['maxlength'];

        $base_tabel = (isset($d["base_tabel"])) ? $d["base_tabel"] : "";
        $base_kolom = (isset($d["base_kolom"])) ? $d["base_kolom"] : "";
        $croppie = (isset($d["croppie"])) ? $d["croppie"] : "";
        $customdata = (isset($d["customdata"])) ? $d["customdata"] : [];

        $customdata["label"] = $label;


        //$base_tabel = ($jenis=="sel" || $jenis=="selcustomquery" || $jenis=="selself") ? $d['base_tabel']:"";
        //$base_kolom = ($jenis=="sel" || $jenis=="selcustomquery" || $jenis=="selself") ? $d['base_kolom']:"";

        if (array_key_exists('syarat', $d)) {
            $syarat = $d['syarat'];
            $where = "where $syarat and HPS=0";
        } else {
            $where = "where hps=0";
        }
        $style = (array_key_exists("style", $d)) ? $d['style'] : "";
        $customquery = (array_key_exists("customquery", $d)) ? $d['customquery'] : "";

        $head = "<div class='form-group'>
                          <label >$label</label>
                          ";
        $content = isiContent($autofocus, $tabindex, $required, $nm_id, $value, $jenis, $base_tabel, $base_kolom, $akhir, $maxlength, $ro, $where, $style, $customquery, $customdata, $croppie);
        $footer = "</div>";
        $data = $data . $head . $content . $footer;
    }

    return $data;
}

function ContentColumn($d, $act, $master_tabel, $id_item, $tabindex, $urut, $jmitem)
{
    $akhir = ($jmitem == $tabindex) ? "Y" : "T"; //penanda item terakhir..fungsi jika enter langsung klik button
    $autofocus = ($urut == 0) ? "autofocus" : ""; //penanda pertama kali
    $label = $d['label'];
    $required = ($d['required'] == "Y") ? "required=required" : "";
    $nm_id = $d['nm'];
    $ro = $d['readonly'];
    $value = ($act == "edit") ? val($master_tabel, $nm_id, $id_item) : "";
    $jenis = $d['jns'];
    $maxlength = $d['maxlength'];

    $base_tabel = (isset($d["base_tabel"])) ? $d["base_tabel"] : "";
    $base_kolom = (isset($d["base_kolom"])) ? $d["base_kolom"] : "";
    $croppie = (isset($d["croppie"])) ? $d["croppie"] : "";
    $customdata = (isset($d["customdata"])) ? $d["customdata"] : [];

    $customdata["label"] = $label;

    if (array_key_exists('syarat', $d)) {
        $syarat = $d['syarat'];
        $where = "where $syarat and HPS=0";
    } else {
        $where = "where hps=0";
    }
    $style = (array_key_exists("style", $d)) ? $d['style'] : "";

    $head = "
             <div class='form-group'>
                <label class=''>$label</label>
            ";
    $customquery = (array_key_exists("customquery", $d)) ? $d['customquery'] : "";
    $content = isiContent($autofocus, $tabindex, $required, $nm_id, $value, $jenis, $base_tabel, $base_kolom, $akhir, $maxlength, $ro, $where, $style, $customquery, $customdata, $croppie);

    return $head . $content;
}

function ContentTemplate2WithKolom($items, $act, $master_tabel, $id_item, $kolom, $maxbaris)
{
    $tabindex = 0;
    $urut = -1;
    $data = "";
    $jmitem = count($items);
    $colmd = 12 / $kolom;

    for ($i = 0; $i < ($kolom * $maxbaris); $i++) {
        $tabindex++;
        $urut++;
        $hasil = $i % $maxbaris;

        if ($i == 0) { // baris pertama
            $data .= "
              <div class='col-md-$colmd'>";
        } elseif (($i % $maxbaris) == 0 && $i != 1) { // jika per kolom sudah habis
            $data .= "
               </div>";
            $data .= "
               <div class='col-md-$colmd'>";
        }

        if (!empty($items[$i])) {
            $d = $items[$i];
            $data .= ContentColumn($d, $act, $master_tabel, $id_item, $tabindex, $urut, $jmitem);
            $data .= "
                    </div>";
        }

        if ($i == (($kolom * $maxbaris) - 1)) { //baris terakhir
            $data .= "
                  </div>";
        }
    }

    return $data;
}

function ContentTemplateTabel2($items, $act, $master_tabel, $id_item)
{
    $tabindex = 0;
    $urut = -1;
    $data = "";
    $jmitem = count($items);
    foreach ($items as $d) {
        $tabindex++;
        $urut++;
        $akhir = ($jmitem == $tabindex) ? "Y" : "T"; //penanda item terakhir..fungsi jika enter langsung klik button
        $autofocus = ($urut == 0) ? "autofocus" : ""; //penanda pertama kali
        $label = $d['label'];
        $required = ($d['required'] == "Y") ? "required=required" : "";
        $nm_id = $d['nm'];
        $ro = $d['readonly'];
        $value = ($act == "edit") ? val($master_tabel, $nm_id, $id_item) : "";
        $jenis = $d['jns'];
        $maxlength = $d['maxlength'];
        $base_tabel = ($jenis == "sel") ? $d['base_tabel'] : "";
        $base_kolom = ($jenis == "sel") ? $d['base_kolom'] : "";

        $customdata = (isset($d["customdata"])) ? $d["customdata"] : [];
        $croppie = (isset($d["croppie"])) ? $d["croppie"] : "";

        $customdata["label"] = $label;

        if (array_key_exists('syarat', $d)) {
            $syarat = $d['syarat'];
            $where = "where $syarat and HPS=0";
        } else {
            $where = "where hps=0";
        }
        $style = (array_key_exists("style", $d)) ? $d['style'] : "";

        $head = "<tr>
                        <td style='width:120px'>$label</td>
                        <td style='width:20px'>:</td>
                        <td>
                        ";
        $customquery = (array_key_exists("customquery", $d)) ? $d['customquery'] : "";
        $content = isiContent($autofocus, $tabindex, $required, $nm_id, $value, $jenis, $base_tabel, $croppie, $akhir, $maxlength, $ro, $where, $style, $customquery, $customdata, $croppie);
        $footer = "</td></tr>
                      ";
        $data = $data . $head . $content . $footer;
    }

    return $data;
}
function ieWithKolom($master, $items, $kolom, $maxbaris)
{
    $act = $master['act'];
    $judul = ($act == "add") ? "Tambah " . $master['judul'] : "Edit " . $master['judul'];
    $id_form = $master['id_form'];
    $id_name = $master['id_name'];
    $id_item = $master['id_item'];
    $master_tabel = $master['tabel'];
    $btnSubmit = $master['btnSubmitID'];

    $HeaderTemplate = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $divrow = "<div class='row'>";
    $endrow = "</div>";
    $ContentTemplate2 = ContentTemplate2WithKolom($items, $act, $master_tabel, $id_item, $kolom, $maxbaris);

    $form_close = form_close();
    $ContentTemplate3 = "

  <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
  <button style='margin-left:20px;margin-right:20px' data-dismiss='modal' class='pull-right btn btn-danger btn-md batal' id='batal'  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>
</fieldset>
$form_close
</div>
</div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $divrow . $ContentTemplate2 . $endrow . $ContentTemplate3;

    return $alldata;
}

function ie($master, $items)
{
    $act = $master['act'];
    $judul = ($act == "add") ? "Tambah " . $master['judul'] : "Edit " . $master['judul'];
    $id_form = $master['id_form'];
    $id_name = $master['id_name'];
    $id_item = $master['id_item'];
    $master_tabel = $master['tabel'];
    $btnSubmit = $master['btnSubmitID'];

    $HeaderTemplate = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', 'style' => 'color:black');
    $form_open = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1($form_open, $id_name, $id_item, $act);
    $ContentTemplate2 = ContentTemplate2($items, $act, $master_tabel, $id_item);

    $form_close = form_close();
    $ContentTemplate3 = "
			  	 <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
      </fieldset>
		   $form_close
		</div>
		</div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}

function ieM8WithKolom($master, $items, $kolom, $maxbaris, $idparent)
{
    $act = $master['act'];
    $judul = ($act == "add") ? "Tambah " . $master['det_judul'] : "Edit " . $master['det_judul'];
    $id_form = $master['id_formM8'];
    $id_name = $master['id_nameM8'];
    $id_item = $master['id_item'];
    $master_tabel = $master['det_tabel'];
    $btnSubmit = $master['detbtnSubmitID'];

    $HeaderTemplate = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1WithKolom($form_open, $id_name, $id_item, $act);
    $ContentTemplate2 = ContentTemplate2WithKolom($items, $act, $master_tabel, $id_item, $kolom, $maxbaris);

    $sisipIdparent = "<input type='hidden' id='id_parent' name='id_parent' value='$idparent'>";

    $form_close = form_close();
    $ContentTemplate3 = "
      <div class='form-group'>
        <div class='col-md-11'>
           <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i> Simpan</button>
        </div>
      </div>
       $form_close
    </div>
    </div>
    </div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $sisipIdparent . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}

function ieRekomendasi($master, $items)
{
    $act = $master['act'];
    $judul = ($act == "add") ? "Tambah " . $master['judul'] : "Edit " . $master['judul'];
    $id_form = $master['id_formrekomen'];
    $id_name = $master['id_namerekomen'];
    $id_item = $master['id_item'];
    $master_tabel = $master['tabel'];
    $btnSubmit = $master['btnrekomen'];

    $HeaderTemplate = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off');
    $form_open = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1($form_open, $id_name, $id_item, $act);
    $ContentTemplate2 = ContentTemplate2($items, $act, $master_tabel, $id_item);

    $form_close = form_close();
    $ContentTemplate3 = "
      <div class='form-group'>
        <div class='col-md-12'>
           <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i> Simpan</button>
        </div>
      </div>
       $form_close
    </div>
    </div>
    </div>";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}

function ieM8($master, $items, $idparent)
{
    $act = $master['act'];
    $judul = ($act == "add") ? "Tambah " . $master['det_judul'] : "Edit " . $master['det_judul'];
    $id_form = $master['id_formM8'];
    $id_name = $master['id_nameM8'];
    $id_item = $master['id_item'];
    $master_tabel = $master['det_tabel'];
    $btnSubmit = $master['detbtnSubmitID'];

    $HeaderTemplate = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "action" => "");
    $form_open = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1($form_open, $id_name, $id_item, $act);
    $ContentTemplate2 = ContentTemplate2($items, $act, $master_tabel, $id_item);
    $sisipIdparent = "<input type='hidden' id='id_parent' name='id_parent' value='$idparent'>";
    $form_close = form_close();
    $ContentTemplate3 = "
      <div class='form-group'>
        <div class='col-md-12'>
           <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i> Simpan</button>
        </div>
      </div>
       $form_close
    </div>
    ";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $sisipIdparent . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}

function ieProgress($master, $items)
{
    $act = $master['act'];
    $judul = "Update Progress";
    $id_form = $master['id_formM10'];
    $id_name = $master['id_nameM10'];
    $id_item = $master['id_item'];
    $master_tabel = $master['det_tabel'];
    $btnSubmit = $master['detbtnSubmitID10'];

    $HeaderTemplate = HeaderTemplate($judul, PANEL_COLORTHEME);
    $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "action" => "");
    $form_open = form_open('', $attr);

    $ContentTemplate1 = ContentTemplate1($form_open, $id_name, $id_item, $act);
    $ContentTemplate2 = ContentTemplate2($items, $act, $master_tabel, $id_item);
    $form_close = form_close();
    $ContentTemplate3 = "
      <div class='form-group'>
        <div class='col-md-12'>
           <button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i> Simpan</button>
        </div>
      </div>
       $form_close
    </div>
    ";

    $alldata = $HeaderTemplate . $ContentTemplate1 . $ContentTemplate2 . $ContentTemplate3;

    return $alldata;
}
function ieM9($master, $items, $id)
{
    $act = "edit";
    $id_form = $master['id_formM8'];
    $id_name = $master['id_nameM8'];
    $judul = "woyo";
    $id_item = $master['id_item'];
    $master_tabel = $master['det_tabel'];
    $btnSubmit = $master['detbtnSubmitID'];

    $headtable = "<table class='table table-striped'>";
    $ContentTemplateTabel1 = ContentTemplateTabel1("", $id_name, $id_item, $act);
    $ContentTemplateTabel2 = ContentTemplateTabel2($items, $act, $master_tabel, $id_item);
    $endtabel = "</table>";
    /*
$form_close      = form_close();
$ContentTemplate3 = "</div
<div class='form-group'>
<div class='col-md-12'>
<button class='pull-right btn btn-primary btn-md' id='$btnSubmit'  type='submit'><i class='ion-arrow-right-b'></i> Simpan</button>
</div>
</div>
$form_close
</div>
</div>
</div>";
 */

    $alldata = $headtable . $ContentTemplateTabel1 . $ContentTemplateTabel2 . $endtabel;

    return $alldata;
}
