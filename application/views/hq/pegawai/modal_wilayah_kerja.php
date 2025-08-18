<form action="<?= base_url('hq/Pegawai/saveWilayahKerja') ?>" method="POST">
    <input type="hidden" name="iduser" value="<?= $iduser?>" id="iduser">
    <input type="hidden" name="level" value="<?= $level?>" id="level">
    <div class="form-group row m-b-15">
        <label class="col-sm-3 col-form-label"><?= $level == "OT" ? "Kabupaten" : "Kabupaten"?></label>
        <div class="col-sm-9">
            <select class="form-control" name="wilayah[]" id="select-wilayah">
            </select>
        </div>
    </div>
</form>