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
                <?php 
                    $angka1 = 1/3;
                    $angka2 = 6/1;
                    $hasil  = $angka1 * $angka2;
                    // echo "$hasil jwos";
                    $yadd = $this->session->userdata("yAdd");
                    if($yadd=="Y"){
                        $uploadcsv = "<input type='file' class='filestyle' data-input='false' data-buttonText='Upload CSV Stok' id='uploadbarang' name='uploadbarang'>";
                    }else{
                        $uploadcsv = "";
                    }
                    // echo $uploadcsv;
                ?>
           
                <!-- wrapper supaya tabel bisa di-scroll kanan-kiri -->
                <div class="table-responsive" style="overflow-x:auto;">
                    <table id="<?php echo $master['idTabel'];?>"
                           class="table table-striped table-bordered"
                           style="width:100%; white-space:nowrap;">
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
                <!-- end table-responsive -->
            </div>
            <!-- end panel-body -->
        </div>
    </div>
</div>
