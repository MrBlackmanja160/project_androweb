<!-- TABLE -->
<table class="table table-striped">
    <thead class="thead-light">
        <th>Barang</th>
        <th>Qty</th>
        <th>Harga</th>
        <th>Total</th>
    </thead>
    <tbody>
        <?php
        $grandtotal = 0;
        foreach ($data as $i => $d) {
            $grandtotal += $d->total;
        ?>
            <tr>
                <td><?= $d->nama ?></td>
                <td><?= convMoneyCustom($d->qty, 0) ?></td>
                <td><?= convMoneyCustom($d->harga, 0) ?></td>
                <td><?= convMoneyCustom($d->total, 0) ?></td>
            </tr>
        <?php
        }
        ?>
        <tr>
            <td colspan="3"><b>GRAND TOTAL</b></td>
            <td><b><?= convMoneyCustom($grandtotal, 0) ?></b></td>
        </tr>
    </tbody>
</table>