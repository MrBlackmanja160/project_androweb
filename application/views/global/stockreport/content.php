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
                <h4 class="panel-title">Data</h4>
            </div>
            <!-- end panel-heading -->
            <!-- begin panel-body -->
            <div class="panel-body">
                <form id='formcinta'></form>
                <div class="form-group row m-b-20">
                    <label class="col-md-1 col-form-label">Bulan</label>
                    <div class="col-md-3">
                        <input maxlength="4" tabindex="101" required="required" id="bulan" name="bulan" value=""
                            type="text" class="form-control" data-akhir="T" style="">
                    </div>
                </div>
                <!-- <button style="margin-bottom:10px" id="goexcel" class="btn btn-success btn-md">Go Excel</button> -->
                
                <!-- filter divisi -->

                <div class="form-group row m-b-20">
                    <label class="col-md-1 col-form-label">Pilih Sales</label>
                    <div class="col-md-3">
                    <select id="idsales_asdivisi" class='select2 form-control'>
                            <?php
                                $query= $this->db->query("select id,concat(namadepan,' ',namabelakang) as name from m_user where isdeleted=0 and idjabatan IS NOT NULL ");
                                $divisi = $query->result_array();
                                foreach ($divisi as $dt) { 
                                    echo "<option value=".$dt['id'].">".$dt['name']."</option>";
                                }
                            ?>
                        </select>
                    </div>
                </div>

                <button style="margin-bottom:10px" id="gorecalculate" class="btn btn-warning btn-md">Re Calculate</button>

                <table id="<?php echo $master['idTabel'];?>" class="table table-striped table-bordered"
                    style="width: 100%">
                    <thead>
                        <tr>
                            <?php 
                                        foreach ($master['tampilkolom'] as $k) {
                                        echo "<th>$k</th>";
                                        }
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