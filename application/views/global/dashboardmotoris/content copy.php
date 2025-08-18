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
        <div class="panel panel-inverse">
            <!-- begin panel-heading -->
            <div class="panel-heading">
                <div class="panel-heading-btn">
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>
                </div>
                <h4 class="panel-title">Filter</h4>
            </div>
            <!-- end panel-heading -->
            <!-- begin panel-body -->
            <div class="panel-body">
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
                </div>

                <hr class="m-1">

                <!--div class="form-group row m-b-10">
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
                </div-->

                <hr class="m-1">
                <!-- filter regional, area, team leader, sales -->

                <div class="form-group row" id='filter-team'>
                    <div class="col-md-3">
                        <label for="regional" class="col-form-label p-l-0">Regional</label>
                        <select class="form-control select2" id="regional" required></select>
                    </div>
                    <div class="col-md-3">
                        <label for="area" class="col-form-label p-l-0">Area</label>
                        <select class="form-control select2" id="area" required></select>
                    </div>
                    <div class="col-md-3">
                        <label for="team-leader" class="col-form-label p-l-0">Team Leader</label>
                        <select class="form-control select2" id="team-leader" required></select>
                    </div>
                    <div class="col-md-3">
                        <label for="sales" class="col-form-label p-l-0">Sales</label>
                        <select class="form-control select2" id="sales" required></select>
                    </div>
                </div>

                <!-- filter regional, area, team leader, sales -->
                <!--div class="form-group row" id="filter-wilayah">
                    <div class="col-md-3">
                        <label for="idprovinsi" class="col-form-label p-l-0">Provinsi</label>
                        <select class="form-control select2" id="idprovinsi" required></select>
                    </div>
                    <div class="col-md-3">
                        <label for="idkabupaten" class="col-form-label p-l-0">Kabupaten</label>
                        <select class="form-control select2" id="idkabupaten" required></select>
                    </div>
                    <div class="col-md-3">
                        <label for="idkecamatan" class="col-form-label p-l-0">Kecamatan</label>
                        <select class="form-control select2" id="idkecamatan" required></select>
                    </div>
                    <div class="col-md-3">
                        <label for="idkelurahan" class="col-form-label p-l-0">Kelurahan</label>
                        <select class="form-control select2" id="idkelurahan" required></select>
                    </div>
                </div-->
                <!-- end panel-body -->
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="panel panel-inverse">
            <!-- begin panel-body -->
            <div class="panel-body">
                <div class="linear-progress-indicator" id="loading-ranking-by-produk">
                    <div></div>
                </div>
                <div class="p-10">
                    <h4>Ranking Nasional by Produk</h4>
                    <div><b>Total : </b><span class="badge badge-dark" id="label-total-ranking-by-produk">0</span></div>
                </div>
                <!-- charts -->
                <div id="chart-ranking-by-produk"></div>
                <!-- end panel-body -->
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="panel panel-inverse">
            <!-- begin panel-body -->
            <div class="panel-body">
                <div class="linear-progress-indicator" id="loading-penjualan-by-qty">
                    <div></div>
                </div>
                <div class="p-10">
                    <h4>Penjualan Nasional by Qty</h4>
                    <div><b>Total : </b><span class="badge badge-dark" id="label-total-penjualan-by-qty">0</span></div>
                </div>
                <!-- charts -->
                <div id="chart-penjualan-by-qty"></div>
                <!-- end panel-body -->
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="panel panel-inverse">
            <!-- begin panel-body -->
            <div class="panel-body">
                <div class="linear-progress-indicator" id="loading-penjualan-by-nominal">
                    <div></div>
                </div>
                <div class="p-10">
                    <h4>Penjualan Nasional by Nominal</h4>
                    <div><b>Total : </b><span class="badge badge-dark" id="label-total-penjualan-by-nominal">0</span></div>
                </div>
                <!-- charts -->
                <div id="chart-penjualan-by-nominal"></div>
                <!-- end panel-body -->
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="panel panel-inverse">
            <!-- begin panel-body -->
            <div class="panel-body">
                <div class="linear-progress-indicator" id="loading-ranking-by-produk">
                    <div></div>
                </div>
                <div class="p-10">
                    <h4>Ranking Nasional by Produk</h4>
                    <div><b>Total : </b><span class="badge badge-dark" id="label-total-ranking-by-produk">0</span></div>
                </div>
                <!-- charts -->
                <div id="chart-ranking-by-produk"></div>
                <!-- end panel-body -->
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="panel panel-inverse">
            <!-- begin panel-body -->
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-1">
                        <label for="produk" class="col-form-label p-l-0">Produk</label>
                    </div>
                    <div class="col-md-6">
                        <select class="form-control select2" id="produk" required></select>
                    </div>
                    <div class="col-md-12">
                        <hr>
                    </div>
                    <div class="col-md-6">
                        <div class="linear-progress-indicator" id="loading-penjualan-produk-by-qty">
                            <div></div>
                        </div>
                        <div class="p-10">
                            <h5 id="label-penjualan-produk-by-qty">Penjualan Produk by Qty</h5>
                            <div><b>Total : </b><span class="badge badge-dark" id="label-total-penjualan-produk-by-qty">0</span></div>
                            <!-- charts -->
                            <div id="chart-penjualan-produk-by-qty"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="linear-progress-indicator" id="loading-penjualan-produk-by-nominal">
                            <div></div>
                        </div>
                        <div class="p-10">
                            <h5 id="label-penjualan-produk-by-nominal">Penjualan Produk by Nominal</h5>
                            <div><b>Total : </b><span class="badge badge-dark" id="label-total-penjualan-produk-by-nominal">0</span></div>
                            <!-- charts -->
                            <div id="chart-penjualan-produk-by-nominal"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="panel panel-inverse">
            <!-- begin panel-body -->
            <div class="panel-body">
                <div class="linear-progress-indicator" id="loading-penjualan-qty-sales-per-produk">
                    <div></div>
                </div>
                <div class="p-10">
                    <h4 id="label-penjualan-qty-sales-per-produk">Penjualan Qty Sales # per Produk</h4>
                    <div><b>Total : </b><span class="badge badge-dark" id="label-total-penjualan-qty-sales-per-produk">0</span></div>
                </div>
                <!-- charts -->
                <div id="chart-penjualan-qty-sales-per-produk"></div>
                <!-- end panel-body -->

                <div class="p-10">
                    <hr>
                    <table class="table" id="table-penjualan-qty-sales-per-produk">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-right">Total Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="panel panel-inverse">
            <!-- begin panel-body -->
            <div class="panel-body">
                <div class="linear-progress-indicator" id="loading-penjualan-nominal-sales-per-produk">
                    <div></div>
                </div>
                <div class="p-10">
                    <h4 id="label-penjualan-nominal-sales-per-produk">Penjualan Nominal Sales # per Produk</h4>
                    <div><b>Total : </b><span class="badge badge-dark" id="label-total-penjualan-nominal-sales-per-produk">0</span></div>
                </div>
                <!-- charts -->
                <div id="chart-penjualan-nominal-sales-per-produk"></div>
                <!-- end panel-body -->

                <div class="p-10">
                    <hr>
                    <table class="table" id="table-penjualan-nominal-sales-per-produk">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-right">Total Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="panel panel-inverse">
            <!-- begin panel-body -->
            <div class="panel-body">
                <div class="linear-progress-indicator" id="loading-distribusi">
                    <div></div>
                </div>
                <div class="row" id="container-distribusi">
                </div>
            </div>
        </div>
    </div>
</div>