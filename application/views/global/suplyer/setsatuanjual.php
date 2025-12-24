<!-- begin panel -->
<style>
  #addM8{
    margin-right:0px;
  }
</style>
<style>
  #setsatuanjual11 {
    font-size: 12px;
  }

  #setsatuanjual11 tr,.table td {
    height: 10px;
  }

  #setsatuanjual11>tbody>tr>td,
  #setsatuanjual11>tbody>tr>th,
  #setsatuanjual11>tfoot>tr>td,
  #setsatuanjual11>tfoot>tr>th,
  #setsatuanjual11>thead>tr>td,
  #setsatuanjual11>thead>tr>th {
    padding:4px; 
  }
</style>

<?php
// SAFETY: kalau $rec, $idsatuandefault, atau $satuan tidak ada, jangan notice
$kodeSup   = isset($rec['kode']) ? $rec['kode'] : '-';
$namaSup   = isset($rec['nama']) ? $rec['nama'] : '-';
$idsDef    = isset($idsatuandefault) ? $idsatuandefault : '';
$satuanDef = isset($satuan) && $satuan !== '' ? $satuan : 'Satuan';

// SAFETY: idbarang bisa berisi id barang ATAU id suplyer
$idbarang  = isset($idbarang) ? $idbarang : '';

// =====================================================
// DETEKSI KONTEKS:
//   - jika $idbarang ada di m_suplyer → konteks SUPLYER
//   - kalau tidak → konteks BARANG lama
// =====================================================
$isSupplier = false;
if ($idbarang !== '') {
    $isSupplier = $this->db
        ->where('id', $idbarang)
        ->where('isdeleted', 0)
        ->limit(1)
        ->get('m_suplyer')
        ->num_rows() > 0;
}

if ($isSupplier) {
    // MODE SUPLYER → pakai kamar baru
    $fieldKey   = 'idsuplyer';
    $tableMulti = 'm_satuanjualsuplyer';
    $tableHarga = 'm_hargajualsuplyer';
} else {
    // MODE BARANG → tetap kamar lama
    $fieldKey   = 'idbarang';
    $tableMulti = 'satuanjual';
    $tableHarga = 'hargajualbarang';
}
?>

<div class="panel panel-<?php echo getPanelColorTheme(); ?>" data-sortable-id="form-stuff-5">
    <!-- begin panel-heading -->
    <div class="panel-heading">
        <div class="panel-heading-btn">
            <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand">
                <i class="fa fa-expand"></i>
            </a>
            <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload">
                <i class="fa fa-redo"></i>
            </a>
            <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse">
                <i class="fa fa-minus"></i>
            </a>
            <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-dismiss='modal' data-click="panel-remove">
                <i class="fa fa-times"></i>
            </a>
        </div>
        <!-- Ubah teks: Barang -> Supplier (opsional, hanya tampilan) -->
        <h4 class="panel-title">
            Setting Satuan Jual untuk Supplier :
            <span style='font-size:12px' class="label label-success">
                <?php echo $kodeSup . " - " . $namaSup; ?>
            </span>
        </h4>
    </div>
    <!-- end panel-heading -->

    <!-- begin panel-body -->
    <div class="panel-body">
        <?php 
        $attr      = array(
            'class'        => 'form-horizontal',
            'id'           => "formSetHSatuan",
            'autocomplete' => 'off',
            'style'        => 'color:black'
        );
        $form_open = form_open('', $attr);
        echo $form_open;
        ?>

        <!--
          NOTE:
          name="idbarang" sengaja tidak diganti supaya kompatibel dengan
          Model_suplyer::savesatuanjual(). Nilainya bisa id BARANG atau id SUPLYER.
        -->
        <input type="hidden" name="idbarang" value="<?php echo htmlspecialchars($idbarang, ENT_QUOTES); ?>">
        <input type="hidden" name="idsatuandefault" value="<?php echo htmlspecialchars($idsDef, ENT_QUOTES); ?>">

        <table id="setsatuanjual11" class="table table-striped table-bordered" style="width: 100%">
            <thead>
                <tr>
                    <th style='vertical-align:middle;text-align:center'>No</th>
                    <th style='vertical-align:middle;text-align:center'>Rasio Satuan</th>
                    <th style='vertical-align:middle;text-align:center'>Rasio Satuan</th>
                    <!-- <th style='vertical-align:middle;text-align:center'>Rasio</th> -->
                    <th style='vertical-align:middle;text-align:center'>
                        Harga Ecer Jual per <?php echo $satuanDef; ?>
                    </th>
                    <th style='vertical-align:middle;text-align:center'>Harga Jual</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            // daftar semua satuan barang kecuali satuan default
            $k  = $this->db->query("
                    SELECT * 
                    FROM m_satuanbarang 
                    WHERE isdeleted = 0 
                      AND id <> '".$this->db->escape_str($idsDef)."'
                    ORDER BY num ASC
                  ")->result_array();
            $no = 0;

            foreach($k as $ku){
                $no++;
                $idsatuandefaultconvert = $ku["id"];
                $satuanconvert          = $ku["satuan"];

                // padding nama satuan dengan &nbsp
                $pjsatuan = strlen($satuanconvert);
                if($pjsatuan < 20){
                    $sisaspasi = 20 - $pjsatuan;
                } else {
                    $sisaspasi = 0;
                }

                for ($i = 0; $i < $sisaspasi; $i++) { 
                    $satuanconvert .= "&nbsp";
                }

                // ==============================
                // AMBIL KONVERSI & HARGA JUAL
                // ==============================
                $cekharga = $this->db->query("
                    SELECT * 
                    FROM {$tableMulti}
                    WHERE {$fieldKey}       = ?
                      AND idsatuandefault = ?
                      AND idsatuanconvert = ?
                ", array($idbarang, $idsDef, $idsatuandefaultconvert));

                if($cekharga->num_rows() == 0){
                    $rasio        = "";
                    $hargajual    = "";
                    $rasiodefault = "";
                    $rasioconvert = "";
                } else {
                    $xx           = $cekharga->row_array();
                    $rasio        = $xx["rasio"];
                    $hargajual    = $xx["hargajual"];
                    $rasiodefault = $xx["rasiodefault"];
                    $rasioconvert = $xx["rasioconvert"];
                }

                $nmsatuanconvert  = "satuanconvert_".$idsatuandefaultconvert;
                $nmsatuandefault  = "satuandefault_".$idsDef."_".$idsatuandefaultconvert;
                $hargajualconvert = "hargajual_".$idsatuandefaultconvert;

                // =========================================
                // HARGA ECER PER SATUAN DEFAULT (UMUM)
                // =========================================
                $idtypehargaUmum = getIdHargaUmum();
                $y               = $this->db->query("
                    SELECT harga 
                    FROM {$tableHarga}
                    WHERE idtypeharga = ?
                      AND {$fieldKey} = ?
                      AND isdeleted   = 0
                ", array($idtypehargaUmum, $idbarang))->row_array();

                // SAFETY: kalau belum ada harga umum, set 0 supaya tidak notice
                $hargaUmum       = isset($y["harga"]) ? $y["harga"] : 0;
                $hargapersatuan  = convMoneyCustom($hargaUmum, 0);
                $hargajual       = convMoneyCustom($hargajual, 0);

                $show  = "<tr>";
                $show .= "<td style='vertical-align:middle;text-align:center'>{$no}</td>";

                // kolom rasio satuan convert
                $show .= "
                <td style='vertical-align:middle'>
                    <div class='input-group m-b-10'>
                        <input onkeypress='return isNumber(event)' maxlength='20'
                               id='{$nmsatuanconvert}' name='{$nmsatuanconvert}'
                               value='{$rasioconvert}' type='text' class='form-control' />
                        <div class='input-group-append'>
                            <span class='input-group-text'>{$satuanconvert}</span>
                        </div>
                    </div>
                </td>";

                // kolom rasio satuan default
                $show .= "
                <td style='vertical-align:middle'>
                    <div class='input-group m-b-10'>
                        <input onkeypress='return isNumber(event)' maxlength='20'
                               id='{$nmsatuandefault}' name='{$nmsatuandefault}'
                               value='{$rasiodefault}' type='text' class='form-control' />
                        <div class='input-group-append'>
                            <span class='input-group-text'>{$satuanDef}</span>
                        </div>
                    </div>
                </td>";

                // kolom harga ecer per satuan default
                $show .= "<td style='vertical-align:middle;text-align:center'>{$hargapersatuan}</td>";

                // kolom harga jual per satuan convert
                $show .= "
                <td style='vertical-align:middle;text-align:center'>
                    <div class='input-group m-b-10'>
                        <input onkeypress='return isNumber(event)' maxlength='20'
                               id='{$hargajualconvert}' name='{$hargajualconvert}'
                               value='{$hargajual}' type='text' class='form-control formatmoney' />
                        <div class='input-group-append'>
                            <span class='input-group-text'>Per {$satuanconvert}</span>
                        </div>
                    </div>
                </td>";

                $show .= "</tr>";

                echo $show;
            }
            ?>
            </tbody>
        </table>

        <button type='submit' class='btn btn-success btn-md pull-right'>
            <i class='fa fa-save'></i> Simpan
        </button>
        </form>
    </div>
    <!-- end panel-body -->
</div>

<script src="<?php echo base_url();?>assets/plugins/highlight/highlight.common.js"></script>
<script src="<?php echo base_url();?>assets/js/demo/render.highlight.js"></script>
<script>
$(document).ready(function() {
    Highlight.init();
});
</script>

<script>
function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    var allow = "ya";
    console.log(charCode);
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        allow = "tidak";
    }

    // if(charCode==46){
    //     allow = "ya";
    // }

    if (allow == "tidak") {
        return false;
    }
    return true;
}

$('.formatmoney').divide({
    delimiter:'.',
    divideThousand:true,
    delimiterRegExp: /[\.\,\s]/g
});
</script>
