<div class="row">
    <div class="col-md-12">
        <div class="panel panel-<?php echo getPanelColorTheme(); ?>">
            <!-- begin panel-heading -->
            <div class="panel-heading">
                <div class="panel-heading-btn">
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>
                </div>
                <h4 class="panel-title">Data</h4>
            </div>
            <!-- end panel-heading -->
            <!-- begin panel-body -->
            <div class="panel-body">
                <form id='formcinta'></form>

                <!-- filter periode -->
                <div class="form-group row">

                    <div class="col-md-2">
                        <label for="date-from" class="col-auto col-form-label p-l-0">Periode</label>
                        <input type="date-from" class="form-control" id="date-from" placeholder="Periode" required />
                    </div>

                    <div class="col-md-2">
                        <label for="date-to" class="col-auto col-form-label p-l-0">s/d</label>
                        <input type="date-to" class="form-control" id="date-to" placeholder="periode" required>
                    </div>

                    <!-- <div class="col-md-2">
                        <label for="idchanel" class="col-auto col-form-label p-l-0">Chanel</label>
                        <select class="form-control select2" id="idchanel" multiple="multiple">
                        </select>
                    </div> -->

                    <div class="col-md-2">
                        <label for="idaccount" class="col-auto col-form-label p-l-0">Account</label>
                        <select class="form-control select2" id="idaccount" multiple="multiple"></select>
                    </div>

                    <div class="col-md-2">
                        <label for="iddc" class="col-auto col-form-label p-l-0">DC</label>
                        <select class="form-control select2" id="iddc" multiple="multiple"></select>
                    </div>
                </div>

                <hr class="m-1">

                <div class="form-group row">
                    <div class="col-md-3">
                        <label class="col-form-label p-l-0">Opsi Laporan</label>
                        <div class="col-md-9" id="divlevel">
                            <div class="col-md-2.4">
                                <div class="radio radio-css">
                                    <input checked type="radio" value="1" name="opsitampil" id="id_level_1" />
                                    <label for="id_level_1">By Team</label>
                                </div>
                            </div>

                            <div class="col-md-2.4">
                                <div class="radio radio-css">
                                    <input type="radio" value="2" name="opsitampil" id="id_level_2" />
                                    <label for="id_level_2">By Wilayah</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="col-form-label p-l-0" style="color:white;">pilih</label>
                        <div class="col-md-9">
                            <div class="col-md-2.4">
                                <div class="checkbox checkbox-css">
                                    <input type="checkbox" name="pilihtampil" id="ring" />
                                    <label for="ring">By Ring Satu</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="m-1">
                <!-- filter regional, area, team leader, sales -->

                <div class="form-group row" id='contentTeam'>
                    <div class="col-md-3">
                        <label for="date-from" class="col-form-label p-l-0">Regional</label>
                        <select class="form-control select2" id="regional" multiple="multiple" required></select>
                    </div>
                    <div class="col-md-3">
                        <label for="date-from" class="col-form-label p-l-0">Area</label>
                        <select class="form-control select2" id="area" multiple="multiple" required></select>
                    </div>
                    <div class="col-md-3">
                        <label for="date-from" class="col-form-label p-l-0">Team Leader</label>
                        <select class="form-control select2" id="team-leader" multiple="multiple" required></select>
                    </div>
                    <div class="col-md-3">
                        <label for="date-from" class="col-form-label p-l-0">SPG-MD</label>
                        <select class="form-control select2" id="sales" multiple="multiple" required></select>
                    </div>
                    <div class="col-md-3">
                        <label for="date-from" class="col-form-label p-l-0">Nama Toko</label>
                        <select class="form-control select2" id="toko" multiple="multiple" required></select>
                    </div>
                    <div class="col-md-3">
                        <label for="date-from" class="col-form-label p-l-0">Varian</label>
                        <select class="form-control select2" id="varian" multiple="multiple" required></select>
                    </div>
                </div>


                <hr class="m-1">
                <!-- filter regional, area, team leader, sales -->
                <div class="form-group row" id="contentWilayah">
                    <div class="col-md-3">
                        <label for="date-from" class="col-form-label p-l-0">Provinsi</label>
                        <select class="form-control select2" id="idprovinsi" required></select>
                    </div>
                    <div class="col-md-3">
                        <label for="date-from" class="col-form-label p-l-0">Kabupaten</label>
                        <select class="form-control select2" id="idkabupaten" required></select>
                    </div>
                    <div class="col-md-3">
                        <label for="date-from" class="col-form-label p-l-0">Kecamatan</label>
                        <select class="form-control select2" id="idkecamatan" required></select>
                    </div>
                    <div class="col-md-3">
                        <label for="date-from" class="col-form-label p-l-0">Kelurahan</label>
                        <select class="form-control select2" id="idkelurahan" required></select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-auto">
                        <button style="margin-bottom:10px" id="goexcel" class="btn btn-success btn-md">Go Excel</button>
                    </div>
                    <div class="col-auto">
                        <div class='checkbox checkbox-css'>
                            <input type='checkbox' id='excel-foto' />
                            <label for='excel-foto'>Tampilkan Foto</label>
                        </div>
                    </div>
                </div>
                <!-- <button style="margin-bottom:10px" id="gorecalculate" class="btn btn-warning btn-md">Re Calculate</button> -->

                <!-- filter divisi -->
                <!-- <div class="row" style="margin:10px">
                    <div clas="col-md-4">
                        <label for="contact_id" class="control-label">Pilih Sales</label>
                        <div class="form-group">
                            <select id="idsales_asdivisi" class='select2 form-control'>
                                <?php
                                $query = $this->db->query("select id,concat(namadepan,' ',namabelakang) as name from m_user where isdeleted=0 and idjabatan IS NOT NULL ");
                                $divisi = $query->result_array();
                                foreach ($divisi as $dt) {
                                    echo "<option value=" . $dt['id'] . ">" . $dt['name'] . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div> -->
                <div class="table-responsive">
                    <table id="<?php echo $master['idTabel']; ?>" class="table table-striped table-bordered" style="width: 100%">
                        <thead>
                            <tr>
                            <tr>
                                <?php
                                foreach ($master['tampilkolom'] as $k) {
                                    echo "<th>$k</th>";
                                }
                                ?>
                            </tr>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <!-- end panel-body -->
        </div>
    </div>
</div>