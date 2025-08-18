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
                <div class="form-group row m-b-15">
                    <label class="col-form-label col-md-3">Level</label>
                    <div class="col-md-9">
                        <select tabindex="4" required="required" style="width: 100%" name="idscope" id="idscope" class="select2 form-control " data-akhir="T">
                            <option value='hq' selected>Head Quarter</option>
                            <option value='hs'>Holding Store</option>
                            <option value='store'>Store</option>
                            <option value='website'>Website</option>


                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table id="<?php echo $master['idTabel']; ?>" class="table table-striped table-bordered" style="width: 100%">
                                <thead>
                                    <tr>
                                        <?php
                                        foreach ($master['tampilkolom'] as $k) {
                                            echo "<th>$k</th>";
                                        }
                                        ?>
                                    </tr>
                                </thead>
                                <tbody id="isimenu">

                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>


            </div>
            <!-- end panel-body -->
        </div>
    </div>
</div>