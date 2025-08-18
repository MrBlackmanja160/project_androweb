<div class="row">
    <div class="col-md-12">
        <div class="panel panel-<?php echo getPanelColorTheme(); ?>">
            <!-- begin panel-heading -->
            <div class="panel-heading">
                <div class="panel-heading-btn">
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default"
                        data-click="panel-expand"><i class="fa fa-expand"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success"
                        data-click="panel-reload"><i class="fa fa-redo"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning"
                        data-click="panel-collapse"><i class="fa fa-minus"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger"
                        data-click="panel-remove"><i class="fa fa-times"></i></a>
                </div>
                <h4 class="panel-title">Silakan Pilih Bulan dan Tahun Tutup Buku</h4>
            </div>
            <!-- end panel-heading -->
            <!-- begin panel-body -->
            <div class="panel-body" style="padding:20px">

                <form>

                    <div class="form-group row">
                        <div class="form-group row m-b-5">
                            <label class="col-form-label col-md-3">Tahun</label>
                            <div class="col-md-9">
                                <input maxlength="4" tabindex="101" required="required" id="tahun" name="tahun" value=""
                                    type="text" class="form-control tahun" data-akhir="T" style="">
                            </div>
                        </div>


                        <div class="col-md-7 ">
                            <!-- <button type="button" id="gotampil" class="btn btn-sm btn-primary m-r-5">Preview</button> -->
                            <button type="button" id="tutuptahun" class="btn btn-md btn-success">TUTUP TAHUN</button>
                        </div>
                    </div>



                </form>
                <form id='formcinta'></form>
            </div>
            <!-- end panel-body -->
        </div>
    </div>
</div>

<script>



</script>