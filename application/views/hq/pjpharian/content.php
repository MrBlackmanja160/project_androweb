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
                 <div class="form-group row">

                    <label for="date-from" class="col-md-1 col-form-label">Bulan</label>
                    <div class="col-md-2">
                        <input maxlength="4" tabindex="101" required="required" id="bulan" name="bulan" value=""
                            type="text" class="form-control month" data-akhir="T" style="">
                    </div>

                    <label for="date-from" class="col-md-1 col-form-label">Tanggal</label>
                    <div class="col-md-2">
                    <select class="form-control select2" id="tgljadwal">
                        <?php
                            $cektgl = $this->db->query("select * from m_tgl where isdeleted=0 ")->result_array();
                            $tglnow = date('d');
                            foreach($cektgl as $c){
                                $tgl = $c["tgl"];
                                $id = $c["id"];
                                $pas = ($tgl==$tglnow) ? "selected" : "";
                                echo "<option value='$id' $pas>$tgl</option>";
                            }
                        ?>
                    </select>
                    </div>

                    <label for="date-from" class="col-md-1 col-form-label">Sales</label>
                    <div class="col-md-2">
                    <select class="form-control select2" id="sales">
                        <?php
                            $cektgl = $this->db->query("select id,concat(namadepan,' ',namabelakang) as nama from m_user where isdeleted=0 and idjabatan in (7,8,9,13,14)")->result_array();
                            foreach($cektgl as $c){
                                $nama = $c["nama"];
                                $id = $c["id"];
                                echo "<option value='$id'>$nama</option>";
                            }
                        ?>
                    </select>
                    </div>

                </div>

                <!--  Tabel Ajax List  -->
                <table id="<?php echo $master['idTabel'];?>" class="table table-striped table-bordered" style="width: 100%">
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
            <!-- end panel-body -->
        </div>
    </div>
</div>