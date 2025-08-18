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
            <!-- begin panel-body -->
            <div class="panel-body">
                <!-- filter periode -->
                <div class="form-group row m-0">
                    <label for="date-from" class="col-md-1 col-form-label">Periode</label>
                    <div class="col-md-2">
                        <input type="text" class="form-control" id="date-from" placeholder="Dari" required>
                    </div>
                    <label for="date-to" class="col-md-auto col-form-label">s/d</label>
                    <div class="col-md-2">
                        <input type="text" class="form-control" id="date-to" placeholder="Ke" required>
                    </div>
                </div>
                <!-- end panel-body -->
            </div>
        </div>
    </div>
    <?php
    if ($show_nasional) {
    ?>
        <div class="col-md-6">
            <div class="panel panel-inverse panel-chart">
                <!-- begin panel-heading -->
                <div class="panel-heading">
                    <div class="panel-heading-btn">
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>
                    </div>
                    <h4 class="panel-title">Nasional</h4>
                </div>
                <!-- end panel-heading -->
                <!-- begin panel-body -->
                <div class="panel-body">
                    <div class="linear-progress-indicator m-b-10" id="loading-nasional">
                        <div></div>
                    </div>
                    <div class="form-group row">
                        <div class="col-2">
                            <button class="btn btn-primary" id="refresh-nasional">
                                <i class="fas fa-redo"></i>
                                <!-- <span class="p-l-5">Refresh</span> -->
                            </button>
                        </div>
                        <div class="col-3">
                            <select id="limit-nasional" class="select2 show-limit"></select>
                        </div>
                    </div>
                    <div><b>Total : </b><span class="badge badge-dark" id="label-total-nasional">0</span></div>
                    <div id="chart-nasional"></div>
                    <!-- end panel-body -->
                </div>
            </div>
        </div>
    <?php
    }
    if ($show_regional) {
    ?>
        <div class="col-md-6">
            <div class="panel panel-inverse panel-chart">
                <!-- begin panel-heading -->
                <div class="panel-heading">
                    <div class="panel-heading-btn">
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>
                    </div>
                    <h4 class="panel-title">Regional</h4>
                </div>
                <!-- end panel-heading -->
                <!-- begin panel-body -->
                <div class="panel-body">
                    <div class="linear-progress-indicator m-b-10" id="loading-regional">
                        <div></div>
                    </div>
                    <div class="form-group row">
                        <div class="col-2">
                            <button class="btn btn-primary" id="refresh-regional">
                                <i class="fas fa-redo"></i>
                                <!-- <span class="p-l-5">Refresh</span> -->
                            </button>
                        </div>
                        <?php
                        if ($show_nasional) {
                        ?>
                            <div class="col-7">
                                <select id="regional" name="regional" class="form-control select2"></select>
                            </div>
                        <?php
                        }
                        ?>
                        <div class="col-3">
                            <select id="limit-regional" class="select2 show-limit"></select>
                        </div>
                    </div>
                    <div><b>Total : </b><span class="badge badge-dark" id="label-total-regional">0</span></div>
                    <div id="chart-regional"></div>
                    <!-- end panel-body -->
                </div>
            </div>
        </div>
    <?php
    }
    if ($show_area) {
    ?>
        <div class="col-md-6">
            <div class="panel panel-inverse panel-chart">
                <!-- begin panel-heading -->
                <div class="panel-heading">
                    <div class="panel-heading-btn">
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>
                    </div>
                    <h4 class="panel-title">Area</h4>
                </div>
                <!-- end panel-heading -->
                <!-- begin panel-body -->
                <div class="panel-body">
                    <div class="linear-progress-indicator m-b-10" id="loading-area">
                        <div></div>
                    </div>
                    <div class="form-group row">
                        <div class="col-2">
                            <button class="btn btn-primary" id="refresh-area">
                                <i class="fas fa-redo"></i>
                                <!-- <span class="p-l-5">Refresh</span> -->
                            </button>
                        </div>
                        <?php
                        if ($show_regional) {
                        ?>
                            <div class="col-7">
                                <select id="area" name="area" class="form-control select2"></select>
                            </div>
                        <?php
                        }
                        ?>
                        <div class="col-3">
                            <select id="limit-area" class="select2 show-limit"></select>
                        </div>
                    </div>
                    <div><b>Total : </b><span class="badge badge-dark" id="label-total-area">0</span></div>
                    <div id="chart-area"></div>
                    <!-- end panel-body -->
                </div>
            </div>
        </div>
    <?php
    }
    if ($show_teamleader) {
    ?>
        <div class="col-md-6">
            <div class="panel panel-inverse panel-chart">
                <!-- begin panel-heading -->
                <div class="panel-heading">
                    <div class="panel-heading-btn">
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>
                    </div>
                    <h4 class="panel-title">Team Leader</h4>
                </div>
                <!-- end panel-heading -->
                <!-- begin panel-body -->
                <div class="panel-body">
                    <div class="linear-progress-indicator m-b-10" id="loading-team-leader">
                        <div></div>
                    </div>
                    <div class="form-group row">
                        <div class="col-2">
                            <button class="btn btn-primary" id="refresh-team-leader">
                                <i class="fas fa-redo"></i>
                                <!-- <span class="p-l-5">Refresh</span> -->
                            </button>
                        </div>
                        <?php
                        if ($show_area) {
                        ?>
                            <div class="col-7">
                                <select id="team-leader" name="team-leader" class="form-control select2"></select>
                            </div>
                        <?php
                        }
                        ?>
                        <div class="col-3">
                            <select id="limit-team-leader" class="select2 show-limit"></select>
                        </div>
                    </div>
                    <div><b>Total : </b><span class="badge badge-dark" id="label-total-team-leader">0</span></div>
                    <div id="chart-team-leader"></div>
                    <!-- end panel-body -->
                </div>
            </div>
        </div>
    <?php
    }
    ?>
    <div class="col-md-6">
        <div class="panel panel-inverse panel-chart">
            <!-- begin panel-heading -->
            <div class="panel-heading">
                <div class="panel-heading-btn">
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>
                </div>
                <h4 class="panel-title">All Sales Nasional</h4>
            </div>
            <!-- end panel-heading -->
            <!-- begin panel-body -->
            <div class="panel-body">
                <div class="linear-progress-indicator m-b-10" id="loading-all-sales-nasional">
                    <div></div>
                </div>
                <div class="form-group row">
                    <div class="col-2">
                        <button class="btn btn-primary" id="refresh-all-sales-nasional">
                            <i class="fas fa-redo"></i>
                            <!-- <span class="p-l-5">Refresh</span> -->
                        </button>
                    </div>
                    <div class="col-3">
                        <select id="limit-all-sales-nasional" class="select2"></select>
                    </div>
                </div>
                <div><b>Total : </b><span class="badge badge-dark" id="label-total-all-sales-nasional">0</span></div>
                <div id="chart-all-sales-nasional"></div>
                <!-- end panel-body -->
            </div>
        </div>
    </div>
</div>