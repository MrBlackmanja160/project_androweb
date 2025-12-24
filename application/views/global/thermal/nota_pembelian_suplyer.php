<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Nota Pembelian Suplyer</title>
  <style>
    body { font-family: monospace; margin: 0; padding: 0; background: #fff; color:#000; }
    .paper { width: 80mm; padding: 6mm; }
    .center { text-align:center; }
    .line { border-top: 1px dashed #000; margin: 8px 0; }
    table { width:100%; border-collapse:collapse; }
    td { vertical-align: top; padding: 1px 0; }
    .right { text-align:right; }
    .small { font-size: 11px; }
    .nowrap { white-space: nowrap; }

    @media print {
      @page { margin: 0; }
      body { margin: 0; }
    }
  </style>
</head>

<body onload="window.print()">
  <?php
    // Normalisasi input dari controller
    $row         = isset($row) && is_array($row) ? $row : array();
    $tgl         = isset($tgl) ? (string)$tgl : "-";
    $status_text = isset($status_text) ? (string)$status_text : "-";
    $harga_fmt   = isset($harga_fmt) ? (string)$harga_fmt : "Rp 0";
    $total_fmt   = isset($total_fmt) ? (string)$total_fmt : "Rp 0";

    // Controller terbaru mengirim "nama_sales"
    // Tetap kompatibel jika masih ada $sales_name lama
    $sales = "-";
    if (isset($nama_sales)) {
      $sales = trim((string)$nama_sales);
    } elseif (isset($sales_name)) {
      $sales = trim((string)$sales_name);
    }
    if ($sales === "") $sales = "-";
  ?>

  <div class="paper">
    <div class="center">
      <div><b>NOTA PEMBELIAN SUPLYER</b></div>
      <div class="small"><?= htmlspecialchars($tgl, ENT_QUOTES, "UTF-8") ?></div>
    </div>

    <div class="line"></div>

    <table class="small">
      <tr>
        <td class="nowrap">SUPLYER</td>
        <td>: <?= htmlspecialchars((string)($row["nama_supplier"] ?? ""), ENT_QUOTES, "UTF-8") ?></td>
      </tr>
      <tr>
        <td class="nowrap">KODE</td>
        <td>: <?= htmlspecialchars((string)($row["kode_supplier"] ?? ""), ENT_QUOTES, "UTF-8") ?></td>
      </tr>
      <tr>
        <td class="nowrap">ALAMAT</td>
        <td>: <?= htmlspecialchars((string)($row["alamat"] ?? ""), ENT_QUOTES, "UTF-8") ?></td>
      </tr>
      <tr>
        <td class="nowrap">STATUS</td>
        <td>: <?= htmlspecialchars($status_text, ENT_QUOTES, "UTF-8") ?></td>
      </tr>

      <!-- SALES: selalu tampil (kalau "-" berarti tidak ada data) -->
      <tr>
        <td class="nowrap">SALES</td>
        <td>: <?= htmlspecialchars($sales, ENT_QUOTES, "UTF-8") ?></td>
      </tr>

      <!-- NO tidak ditampilkan sesuai request -->
    </table>

    <div class="line"></div>

    <table class="small">
      <tr>
        <td><b>ITEM</b></td>
        <td class="right nowrap"><b>QTY</b></td>
        <td class="right nowrap"><b>HARGA</b></td>
      </tr>

      <tr>
        <td colspan="3" style="padding:4px 0;">
          <div style="border-top:1px solid #000;"></div>
        </td>
      </tr>

      <tr>
        <td><b><?= htmlspecialchars((string)($row["nama_produk"] ?? ""), ENT_QUOTES, "UTF-8") ?></b></td>
        <td class="right nowrap"><?= (int)($row["qty"] ?? 0) ?></td>
        <td class="right nowrap"><?= htmlspecialchars($harga_fmt, ENT_QUOTES, "UTF-8") ?></td>
      </tr>
    </table>

    <div class="line"></div>

    <table class="small">
      <tr>
        <td class="nowrap"><b>GRAND TOTAL</b></td>
        <td class="right nowrap"><b><?= htmlspecialchars($total_fmt, ENT_QUOTES, "UTF-8") ?></b></td>
      </tr>
    </table>

    <div class="line"></div>

    <div class="center small">
      Terima kasih
    </div>
  </div>
</body>
</html>
