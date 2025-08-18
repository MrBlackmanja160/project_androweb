<div class="row" style='padding:10px'>
<form id='formcinta'></form>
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
                <h4 class="panel-title">Monitoring Stok</h4>
            </div>
            <!-- end panel-heading -->
            <!-- begin panel-body -->
            <div class="panel-body">
                <div class="row" style="padding:10px">
                    <div class="card text-center">
                        <!-- <div class="card-header">
                            Cetak Laporan Excel
                        </div> -->


                        <div class="input-group">
                            <select id="divisi" class='select2 form-control'>
                                <?php
                                $query = $this->db->query("select id,name from divisi where isdeleted=0 order by num asc");
                                $divisi = $query->result_array();
                                foreach ($divisi as $dt) {
                                    echo "<option value=" . $dt['id'] . ">" . $dt['name'] . "</option>";
                                }
                                ?>
                            </select>
                            <div class="input-group-append">
                            <button style="margin-bottom:10px" id="goexcel" class="btn btn-success btn-md">Download Excel</button>
                            </div>
                        </div>
                        <!-- <div class="card-footer text-muted">
							2 days ago
						</div> -->
                    </div>

                </div>
                <?php

                $angka1 = 1 / 3;
                $angka2 = 6 / 1;
                $hasil = $angka1 * $angka2;
                // echo "$hasil jwos";
                $yadd = $this->session->userdata("yAdd");
                if ($yadd == "Y") {
                    $uploadcsv = "<input type='file' class='filestyle' data-input='false' data-buttonText='Upload CSV Stok' id='uploadbarang' name='uploadbarang'>";
                } else {
                    $uploadcsv = "";
                }
                //    echo $uploadcsv;
                ?>
                <div class="row" style='padding:10px'>
                    <div class="table-responsive">
                        <table id="<?php echo $master['idTabel']; ?>" class="table table-striped table-bordered" style="width: 100%">
                            <thead>
                                <tr>
                                    <?php
                                    foreach ($master['tampilkolom'] as $k) {
                                        echo "<th class='text-center' rowspan='2' style='vertical-align: middle'>$k</th>";
                                    }

                                    $query = "select * from divisi where isdeleted=0 order by num asc";
                                    $jmlrow = $this->db->query($query)->num_rows();
                                    echo "<th  class='text-center' colspan='$jmlrow' style='vertical-align: middle'>Saldo Akhir Bulan Ini</th>"
                                    ?>
                                </tr>
                                <tr>
                                    <?php
                                    $divisi = $this->db->query($query)->result_array();
                                    foreach ($divisi as $d) {
                                        $nm = strtolower($d["name"]);
                                        $nama = ucwords($nm);
                                        echo "<th class='text-center' style='text-align:middle'>$nama</th>";
                                    }
                                    ?>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>

                </div>


            </div>
            <!-- end panel-body -->
        </div>
    </div>
</div>