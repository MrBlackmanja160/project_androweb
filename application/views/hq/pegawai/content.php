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
                <?php
                // //  echo "ini idproyek gess ".$this->session->userdata("idproyek");
                //   $temp_id_tabel = $master["temp_id_tabel"];
                //   $ie_item        = getIEItem($temp_id_tabel,"filter",1);
                //   $dttabel       = showDataTabelNew($temp_id_tabel);
                //     $tabel = $dttabel["namatabel"];
                //     // echo "nama tabel $tabel";
                //     $master["tabel"] = $tabel;

                //     $act                   = "add";
                //     $id                    = "";
                //     $master['id_item']     = $id;
                //     $master["act"]         = $act;
                //     $firstcolumn           = "";//$act=="edit" ? "xx" : $ie_item[0]['nm'];
                //     $master['firstcolumn'] = $firstcolumn;
                //     $modal = $master["modal"];

                //    $showie = iefilter($master,$ie_item,"2","2",2,2); // ie($master,$items);
                //    echo $showie;


                ?>

                <form id="formprint"></form>


                <table id="<?php echo $master['idTabel']; ?>" class="table table-striped table-bordered" style="width: 100%">
                    <thead>
                        <tr>

                            <?php
                            $temp_id_tabel = $master["temp_id_tabel"];
                            $tampilkolom = showTampilKolom($temp_id_tabel, "tabel");
                            foreach ($tampilkolom["label"] as $k) {

                                echo "<th>$k</th>";
                            }
                            // echo "<th>Tools</th>";
                            ?>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
            <!-- end panel-body -->
        </div>
    </div>
</div>

<div class="modal modal-message fade" id="modal-wilayah-kerja">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><i class="fas fa-map-marker-alt"></i> Wilayah Kerja</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
            </div>
            <div class="modal-footer">
                <a href="javascript:;" class="btn btn-danger" data-dismiss="modal">Batal</a>
                <a href="javascript:;" class="btn btn-primary" id="btn-save-wilayah-kerja">Simpan</a>
            </div>
        </div>
    </div>
</div>