<?php
$badge_color = strcasecmp($typelokasi, "toko") == 0 ? "badge-warning" : "badge-danger";
?>

<!-- HEADER -->
<h4 class="m-b-10">
    <?= $toko ?>
    <span class="badge <?= $badge_color ?>" style="line-height:normal;">
        <?= $typelokasi ?>
    </span>
</h4>
<table>
    <tr>
        <td class="text-center p-r-5"><i class="fas fa-map-marker-alt"></i></td>
        <td><?= $alamat ?></i></td>
    </tr>
    <tr>
        <td class="text-center p-r-5"><i class="fas fa-map"></i></td>
        <td><?= $wilayah ?></i></td>
    </tr>
</table>

<hr>
<div class="row">
    <div class="col-auto"><b>Jumlah Kunjungan</b></div>
    <div class="col text-right"><?= $kunjungan ?></div>
    <div class="col-auto"><b>Total Penjualan</b></div>
    <div class="col text-right"><?= count($data) ?></div>
</div>
<br>

<!-- TABLE -->
<table class="table table-striped" id="<?= $idtoko ?>">
    <thead class="thead-dark">
        <th></th>
        <th>Tgl</th>
        <th>Sales</th>
        <th>CI</th>
        <th>CO</th>
    </thead>
    <tbody>
        <?php
        foreach ($data as $i => $d) {
        ?>
            <tr data-temp-id="<?= $d->temp_id ?>">
                <td class="text-center">
                    <button class="btn btn-default btn-icon btn-circle btn-sm" onclick="onRowClick(this, '<?= base_url() ?>')">
                        <i class="fas fa-bars"></i>
                    </button>
                </td>
                <td><?= $d->tglinvoice ?></td>
                <td><?= $d->nama ?></td>
                <td>
                    <!-- onImageError is in map-activity.js -->
                    <a href="<?= base_url($d->foto_check_in) ?>" data-lightbox="gallery-group-<?= $i ?>">
                        <img src="<?= base_url($d->foto_check_in) ?>" alt="check-in" width="50px" height="50px" style="object-fit:cover" onerror="onImageError(this, '<?= base_url() ?>');">
                    </a>
                </td>
                <td>
                    <!-- onImageError is in map-activity.js -->
                    <a href="<?= base_url($d->foto_check_out) ?>" data-lightbox="gallery-group-<?= $i ?>">
                        <img src="<?= base_url($d->foto_check_out) ?>" alt="check-out" width="50px" height="50px" style="object-fit:cover" onerror="onImageError(this, '<?= base_url() ?>');">
                    </a>
                </td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>