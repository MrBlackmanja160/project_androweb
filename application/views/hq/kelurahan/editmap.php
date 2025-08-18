<link href="<?= base_url('assets/simplegeojsoneditor/') ?>css/styles.css" rel="stylesheet" type="text/css">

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
                <div class="container-map-kelurahan">
                    <div id="panel" style="display: block;">
                        <div id="panel-content">
                            <div id="panel-title">Peta Kelurahan</div>
                            <!-- <a href="https://github.com/tomscholz/geojson-editor">View on Github</a> -->
                            <hr />
                            <div id="geojson-controls">
                                <button onclick="document.getElementById('geojson-input').select();">Select All</button>
                                <a id="download-link" href="data:;base64," download="geojson.json">
                                    <button>Download</button>
                                </a>
                            </div>

                            <!-- left panel inputs -->
                            <input type="hidden" id="idkelurahan" name="idkelurahan" value="<?= $area->id ?>">
                            <div class="row">
                                <div class="col-12 form-group row">
                                    <label class="col-lg-4 col-form-label">Provinsi</label>
                                    <div class="col-lg-8">
                                        <input type="text" id="provinsi" class="form-control-plaintext" value="<?= $area->provinsi ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-12 form-group row">
                                    <label class="col-lg-4 col-form-label">Kabupaten</label>
                                    <div class="col-lg-8">
                                        <input type="text" id="kabupaten" class="form-control-plaintext" value="<?= $area->kabupaten ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-12 form-group row">
                                    <label class="col-lg-4 col-form-label">Kecamatan</label>
                                    <div class="col-lg-8">
                                        <input type="text" id="kecamatan" class="form-control-plaintext" value="<?= $area->kecamatan ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-12 form-group row">
                                    <label class="col-lg-4 col-form-label">Kelurahan</label>
                                    <div class="col-lg-8">
                                        <input type="text" id="kelurahan" class="form-control-plaintext" value="<?= $area->kelurahan ?>" readonly>
                                    </div>
                                </div>

                                <div class="col-12 form-group row">
                                    <label class="col-lg-4 col-form-label"></label>
                                    <div class="col-lg-8">
                                        <button id="save-geojson" class="btn btn-primary">SIMPAN</button>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <br>
                                    <hr>
                                    <h4><i class="fas fa-question-circle"></i> Bantuan</h4>
                                    <br>
                                </div>

                                <div class="col-12 form-group row">
                                    <label class="col-lg-1 col-form-label">
                                        <div style="width: 16px; height: 16px; overflow: hidden; position: relative;"><img style="position: absolute; left: 0px; top: -144px; user-select: none; border: 0px none; padding: 0px; margin: 0px; max-width: none; width: 16px; height: 192px;" alt="" src="https://maps.gstatic.com/mapfiles/drawing.png" draggable="false"></div>
                                    </label>
                                    <div class="col-lg-11">
                                        <ul>
                                            <li>Geser map / polygon</li>
                                            <li>Klik pada polygon untuk menampilkan dialog info & hapus polygon</li>
                                            <li>Klik kanan pada titik polygon untuk menghapus titik</li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="col-12 form-group row">
                                    <label class="col-lg-1 col-form-label">
                                    <div style="width: 16px; height: 16px; overflow: hidden; position: relative;"><img style="position: absolute; left: 0px; top: -64px; user-select: none; border: 0px none; padding: 0px; margin: 0px; max-width: none; width: 16px; height: 192px;" alt="" src="https://maps.gstatic.com/mapfiles/drawing.png" draggable="false"></div>
                                    </label>
                                    <div class="col-lg-11">
                                        <ul>
                                            <li>Membuat polygon</li>
                                            <li>Double klik atau klik pada titik pertama untuk menyelesaikan polygon</li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="col-12 form-group d-none">
                                    <textarea id="geojson-input" placeholder="Drag and drop GeoJSON onto the map or paste it here to begin editing."></textarea>
                                </div>
                            </div>
                            <!-- end panel inputs -->

                        </div>
                    </div>
                    <!-- <button style="position: absolute; left:55%; top:1%; z-index: 10000;" onclick="panelToggle();">Toggle Panel</button> -->
                    <div id="map-container">
                        <div id="map-holder"></div>
                        <div id="drop-container">
                            <div id="drop-silhouette"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end panel-body -->
        </div>
    </div>
</div>

<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=<?php echo apikey(); ?>&libraries=drawing"></script>
<!-- <script type="text/javascript" src="js/min/editor.min.js"></script> -->
<script type="text/javascript" src="<?= base_url('assets/simplegeojsoneditor/') ?>js/editor.js"></script>