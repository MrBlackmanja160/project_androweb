<!-- Leaflet Map (js must be placed after css) -->
<link rel="stylesheet" href="<?= base_url('assets/leaflet/leaflet.css') ?>">
<script src="<?= base_url('assets/leaflet/leaflet.js') ?>"></script>
<script src="<?= base_url('assets/leaflet/esri-leaflet.js') ?>"></script>

<!-- Leaflet full screen control -->
<script src="<?= base_url('assets/leaflet/leaflet-fullscreen/Control.FullScreen.js') ?>"></script>
<link rel="stylesheet" href="<?= base_url('assets/leaflet/leaflet-fullscreen/Control.FullScreen.css') ?>">

<!-- Leaflet pixi overlay -->
<script src="<?= base_url('assets/leaflet/leaflet-pixioverlay/pixi.min.js') ?>"></script>
<script src="<?= base_url('assets/leaflet/leaflet-pixioverlay/L.PixiOverlay.js') ?>"></script>

<!-- Leaflet KMZ -->
<script src="<?= base_url('assets/leaflet-kmz-master/dist/leaflet-kmz.js') ?>"></script>

<!-- GeoJSON to KML -->
<script src="<?= base_url('assets/leaflet/tokml.js') ?>"></script>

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
                    <label for="date-from" class="col-md-1 col-form-label">Periode</label>
                    <div class="col-md-2">
                        <input type="text" class="form-control" id="date-from" placeholder="Dari" required>
                    </div>
                    <label for="date-to" class="col-md-auto col-form-label">s/d</label>
                    <div class="col-md-2">
                        <input type="text" class="form-control" id="date-to" placeholder="Ke" required>
                    </div>
                    <div class="col-md-4">
                        <!-- <div><label for="sales" class="col-form-label p-l-0">Sales</label></div> -->
                        <select class="form-control select2" id="sales" required></select>
                    </div>
                </div>
                <!-- <hr class="m-1">
                <div class="form-group row">
                    <div class="col-md-3">
                        <label for="date-from" class="col-form-label p-l-0">Opsi Laporan</label>
                        <div class="col-md-9" id="divlevel">
                            <div class="col-md-2.4">
                                <div class="radio radio-css">
                                    <input checked type="radio" value="1" name="opsitampil" id="id_level_1" />
                                    <label for="id_level_1">By Team</label>
                                </div>
                            </div>

                            <div class="col-md-2.4">
                                <div class="radio radio-css">
                                    <input  type="radio" value="2" name="opsitampil" id="id_level_2" />
                                    <label for="id_level_2">By Wilayah</label>
                                </div>
                            </div>
                        </div>

                    </div>
                </div> -->
                <!-- <hr class="m-2">

                <div class="form-group row m-b-10">
                    <label class="col-md-1 col-form-label">Opsi Laporan</label>
                    <div class="col-md-9">
                        <div class="radio radio-css radio-inline">
                            <input checked type="radio" value="1" name="opsitampil" id="radio-team" />
                            <label for="radio-team">By Team</label>
                        </div>
                        <div class="radio radio-css radio-inline">
                            <input type="radio" value="2" name="opsitampil" id="radio-wilayah" />
                            <label for="radio-wilayah">By Wilayah</label>
                        </div>
                    </div>
                </div> -->

                <!-- <div class="form-group row">
                    <div class="col-md-3">
                        <label class="col-form-label p-l-0">Opsi Laporan</label>
                        <div class="col-md-9" id="divlevel">
                            <div class="col-md-2.4">
                                <div class="radio radio-css">
                                    <input checked type="radio" value="1" name="opsitampil" id="radio-team" />
                                    <label for="radio-team">By Team</label>
                                </div>
                            </div>

                            <div class="col-md-2.4">
                                <div class="radio radio-css">
                                    <input type="radio" value="2" name="opsitampil" id="radio-wilayah" />
                                    <label for="radio-wilayah">By Wilayah</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->

                <hr class="m-2">

                <!-- filter regional, area, team leader, sales -->
                <div class="form-group row" id="filter-team">
                    <!-- <div class="col-md-3">
                        <div><label for="regional" class="col-form-label p-l-0">Regional</label></div>
                        <select class="form-control select2" id="regional" required></select>
                    </div>
                    <div class="col-md-3">
                        <div><label for="area" class="col-form-label p-l-0">Area</label></div>
                        <select class="form-control select2" id="area" required></select>
                    </div>
                    <div class="col-md-3">
                        <div><label for="team-leader" class="col-form-label p-l-0">Team Leader</label></div>
                        <select class="form-control select2" id="team-leader" required></select>
                    </div> -->
                    
                </div>

                <!-- filter regional, area, team leader, sales -->
                <!-- <div class="form-group row" id="filter-wilayah">
                    <div class="col-md-3">
                        <div><label for="idprovinsi" class="col-form-label p-l-0">Provinsi</label></div>
                        <select class="form-control select2" id="idprovinsi" required></select>
                    </div>
                    <div class="col-md-3">
                        <div><label for="idkabupaten" class="col-form-label p-l-0">Kabupaten</label></div>
                        <select class="form-control select2" id="idkabupaten" required></select>
                    </div>
                    <div class="col-md-3">
                        <div><label for="idkecamatan" class="col-form-label p-l-0">Kecamatan</label></div>
                        <select class="form-control select2" id="idkecamatan" required></select>
                    </div>
                    <div class="col-md-3">
                        <div><label for="idkelurahan" class="col-form-label p-l-0">Kelurahan</label></div>
                        <select class="form-control select2" id="idkelurahan" required></select>
                    </div>
                </div> -->

                <div class="row">
                    <div class="col-md-6">
                        <div class="widget widget-stats bg-orange">
                            <div class="stats-icon"><i class="fas fa-sign-in-alt"></i></div>
                            <div class="stats-info">
                                <h4>JUMLAH KUNJUNGAN</h4>
                                <p id="sum-kunjungan">0</p>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-md-6">
                        <div class="widget widget-stats bg-grey">
                            <div class="stats-icon"><i class="fas fa-store"></i></div>
                            <div class="stats-info">
                                <h4>JUMLAH TOKO</h4>
                                <p id="sum-toko">0</p>
                            </div>
                        </div>
                    </div> -->
                    <!-- <div class="col-md-4">
                        <div class="widget widget-stats bg-red">
                            <div class="stats-icon"><i class="fas fa-users"></i></div>
                            <div class="stats-info">
                                <h4>JUMLAH SALES</h4>
                                <p id="sum-sales">0</p>
                            </div>
                        </div>
                    </div> -->
                </div>

                <!-- <div class="rounded" style="overflow:hidden;">
                    <div class="row m-0" id="summary" style="display:none">
                        <div class="col-md-4">
                            <div class="row p-5 bg-danger text-light h-100">
                                <div class="col-md-1"><i class="fas fa-users"></i></div>
                                <div class="col p-l-5">Jumlah Sales</div>
                                <div class="col text-right">
                                    <h4 class="m-0 text-light" id="sum-sales"></h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="row p-5 bg-warning text-light h-100">
                                <div class="col-md-1"><i class="fas fa-sign-in-alt"></i></div>
                                <div class="col p-l-5">Jumlah Kunjungan</div>
                                <div class="col text-right">
                                    <h4 class="m-0 text-light" id="sum-kunjungan"></h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="row p-5 bg-primary text-light h-100">
                                <div class="col-md-1"><i class="fas fa-store"></i></div>
                                <div class="col p-l-5">Jumlah Toko</div>
                                <div class="col text-right">
                                    <h4 class="m-0 text-light" id="sum-toko"></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
                <div class="rounded overflow-hidden">
                    <div id="map" style="height:600px"></div>
                </div>
            </div>
            <!-- end panel-body -->
        </div>
    </div>
</div>