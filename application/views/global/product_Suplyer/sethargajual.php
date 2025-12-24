<!-- begin panel -->
<style>
  #addM8{ margin-right:0px; }
</style>
<style>
  #sethargajual11 { font-size: 12px; }
  #sethargajual11 tr,.table td { height: 10px; }
  #sethargajual11>tbody>tr>td,
  #sethargajual11>tbody>tr>th,
  #sethargajual11>tfoot>tr>td,
  #sethargajual11>tfoot>tr>th,
  #sethargajual11>thead>tr>td,
  #sethargajual11>thead>tr>th { padding:4px; }
</style>

<div class="panel panel-<?php echo getPanelColorTheme(); ?>" data-sortable-id="form-stuff-5">
  <div class="panel-heading">
    <div class="panel-heading-btn">
      <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
      <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
      <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
      <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-dismiss="modal" data-click="panel-remove"><i class="fa fa-times"></i></a>
    </div>

    <h4 class="panel-title">
      Setting Harga Multi Satuan By Type Pelanggan :
      <span style="font-size:12px" class="label label-success">
        <?php echo isset($rec["kode"], $rec["nama"]) ? ($rec["kode"]." - ".$rec["nama"]) : "-"; ?>
      </span>
    </h4>
  </div>

  <div class="panel-body">
    <?php
      $idbarang  = isset($idbarang) ? trim((string)$idbarang) : "";
      $rec       = (isset($rec) && is_array($rec)) ? $rec : array();

      // Mode lama (controller kirim typeharga + mapHarga)
      $typeharga = (isset($typeharga) && is_array($typeharga)) ? $typeharga : array();
      $mapHarga  = (isset($mapHarga) && is_array($mapHarga)) ? $mapHarga : array();

      // Mode baru (controller kirim rows hasil LEFT JOIN)
      $rows      = (isset($rows) && is_array($rows)) ? $rows : array();

      // ACTION harus ke Product_Suplyer/savehargajual (biar tidak nyasar ke Barang/sethargajual)
      $scopeSeg  = $this->uri->segment(1); // contoh: hq
      $actionUrl = base_url() . $scopeSeg . "/Product_Suplyer/savehargajual";

      $attr = array(
        'class' => 'form-horizontal',
        'id' => "formSetHJual",
        'autocomplete' => 'off',
        'style' => 'color:black'
      );
      echo form_open($actionUrl, $attr);

      /**
       * Normalisasi mapHarga agar robust:
       * simpan key original + lowercase (jadi view aman meski controller beda case)
       */
      $mapHargaN = array();
      foreach ($mapHarga as $k => $v) {
        $kOri = trim((string)$k);
        if ($kOri === "") continue;
        $val = (float)$v;
        $mapHargaN[$kOri] = $val;
        $mapHargaN[strtolower($kOri)] = $val;
      }

      // Harga beli rata-rata
      $iddivisi = $this->session->userdata("iddivisi");
      $dtakum = getAkumBarang($idbarang, $iddivisi);
      $hargabeli = isset($dtakum["hargaperpcs"]) ? (float)$dtakum["hargaperpcs"] : 0;
      $hargabelirata2 = convMoney($hargabeli);

      // Satuan default
      $qInfo = $this->db->query("
        SELECT b.satuan
        FROM m_product_suplyer a
        LEFT JOIN m_satuanbarang b ON BINARY a.idsatuan = BINARY b.id
        WHERE a.id = ?
          AND IFNULL(a.isdeleted,0)=0
        LIMIT 1
      ", array($idbarang))->row_array();
      $satuandefault = isset($qInfo["satuan"]) ? $qInfo["satuan"] : "-";

      /**
       * Siapkan daftar baris render:
       * - Prioritas: $rows (hasil JOIN)
       * - Fallback: $typeharga + $mapHargaN
       */
      $listRows = array();

      if (!empty($rows)) {
        foreach ($rows as $r) {
          $listRows[] = array(
            "idtypeharga" => isset($r["idtypeharga"]) ? (string)$r["idtypeharga"] : "",
            "kode"        => isset($r["kodeharga"]) ? (string)$r["kodeharga"] : (isset($r["kode"]) ? (string)$r["kode"] : ""),
            "type"        => isset($r["typeharga"]) ? (string)$r["typeharga"] : (isset($r["type"]) ? (string)$r["type"] : ""),
            "harga"       => isset($r["harga"]) ? (float)$r["harga"] : 0,
          );
        }
      } else {
        foreach ($typeharga as $th) {
          $idtype = isset($th["id"]) ? trim((string)$th["id"]) : "";
          if ($idtype === "") continue;

          $kode = isset($th["kode"]) ? (string)$th["kode"] : "";
          $type = isset($th["type"]) ? (string)$th["type"] : "";

          $hargaDb = 0;
          if (isset($mapHargaN[$idtype])) $hargaDb = (float)$mapHargaN[$idtype];
          elseif (isset($mapHargaN[strtolower($idtype)])) $hargaDb = (float)$mapHargaN[strtolower($idtype)];

          $listRows[] = array(
            "idtypeharga" => $idtype,
            "kode"        => $kode,
            "type"        => $type,
            "harga"       => $hargaDb,
          );
        }
      }
    ?>

    <input type="hidden" name="idbarang" value="<?php echo htmlspecialchars($idbarang, ENT_QUOTES, "UTF-8"); ?>">
    <input type="hidden" name="hargabeli" value="<?php echo htmlspecialchars((string)$hargabeli, ENT_QUOTES, "UTF-8"); ?>">

    <?php if (isset($dbg_count)) : ?>
      <!-- DEBUG: db=<?php echo htmlspecialchars((string)$dbg_db, ENT_QUOTES, "UTF-8"); ?>
           | id=<?php echo htmlspecialchars((string)$dbg_id, ENT_QUOTES, "UTF-8"); ?>
           | rows=<?php echo (int)$dbg_count; ?> -->
    <?php endif; ?>

    <table id="sethargajual11" class="table table-striped table-bordered" style="width: 100%">
      <thead>
        <tr>
          <th style="vertical-align:middle;text-align:center">No</th>
          <th style="vertical-align:middle;text-align:center">Jenis Harga</th>
          <th style="vertical-align:middle;text-align:center">
            Harga Jual per <?php echo htmlspecialchars($satuandefault, ENT_QUOTES, "UTF-8"); ?>
          </th>
        </tr>
      </thead>
      <tbody>
        <?php
          echo "<tr>
                  <td></td>
                  <td align='right'><b>HARGA BELI RATA2 : </b></td>
                  <td>&nbsp;&nbsp;&nbsp;&nbsp;<b>{$hargabelirata2}</b></td>
                </tr>";

          $no = 0;
          foreach ($listRows as $ku) {
            $no++;
            $idtypeharga = isset($ku["idtypeharga"]) ? trim((string)$ku["idtypeharga"]) : "";
            $kode        = isset($ku["kode"]) ? (string)$ku["kode"] : "";
            $type        = isset($ku["type"]) ? (string)$ku["type"] : "";
            $hargaDb     = isset($ku["harga"]) ? (float)$ku["harga"] : 0;

            $hargaShow  = ($hargaDb > 0) ? convMoneyCustom($hargaDb, 0) : "";
            $labelJenis = (trim($kode) !== "") ? ($kode." - ".$type) : $type;

            echo "<tr>
                    <td style='vertical-align:middle;text-align:center'>{$no}</td>
                    <td style='vertical-align:middle'>".htmlspecialchars($labelJenis, ENT_QUOTES, "UTF-8")."</td>
                    <td style='vertical-align:middle'>
                      <input onkeypress='return isNumber(event)' maxlength='20'
                        id='harga_".htmlspecialchars($idtypeharga, ENT_QUOTES, "UTF-8")."'
                        name='harga_".htmlspecialchars($idtypeharga, ENT_QUOTES, "UTF-8")."'
                        value='".htmlspecialchars($hargaShow, ENT_QUOTES, "UTF-8")."'
                        type='text' class='form-control formatmoney' />
                    </td>
                  </tr>";
          }
        ?>
      </tbody>
    </table>

    <button type="submit" class="btn btn-danger btn-md pull-right">
      <i class="fa fa-save"></i> Simpan
    </button>

    <?php echo form_close(); ?>
  </div>
</div>

<script src="<?php echo base_url();?>assets/plugins/highlight/highlight.common.js"></script>
<script src="<?php echo base_url();?>assets/js/demo/render.highlight.js"></script>
<script>
  $(document).ready(function() {
    if (typeof Highlight !== "undefined") Highlight.init();
  });
</script>

<script>
  $('.formatmoney').divide({
    delimiter:'.',
    divideThousand:true,
    delimiterRegExp: /[\.\,\s]/g
  });

  function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
      if (charCode !== 44) return false; // allow comma
    }
    return true;
  }
</script>
