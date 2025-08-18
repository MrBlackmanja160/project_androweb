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
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row m-b-20">
                            <label class="col-md-1 col-form-label">Bulan</label>
                            <div class="col-md-3">
                                <input autocomplete="off" maxlength="4" tabindex="101" required="required" id="bulan" name="bulan" value="" type="text" class="form-control" data-akhir="T" style="">
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="<?php echo $master['idTabel']; ?>" class="table table-striped table-bordered" style="width: 100%">
                                <thead>
                                    <tr>
                                        <?php
                                        foreach ($master['tampilkolom'] as $k) {
                                            echo "<th class='text-center' style='vertical-align: middle'>$k</th>";
                                        }


                                        ?>
                                    </tr>
                                    <!-- <tr>
                                       
                                    </tr> -->
                                </thead>
                                <tbody></tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="2"><b>TOTAL</b></td>
                                        <td id='tot_hutproduksi'></td>
                                        <td id='tot_hutnonproduksi'></td>
                                    </tr>
                                </tfoot>
                            </table>

                        </div>
                    </div>
                </div>
                <hr>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row m-b-20">
                            <label class="col-md-1 col-form-label">Lokasi</label>
                            <div class="col-md-3">
                                <select id='lokasinya' class='form-control select2'>
                                    <?php
                                    $lok = $this->db->query("select * from divisi where isdeleted=0 and idjenis=2 order by num asc")->result_array();
                                    foreach ($lok as $index => $l) {
                                        $id = $l["id"];
                                        $name = $l["name"];
                                        if ($index == 0) {
                                            $sel = "selected";
                                        } else {
                                            $sel = "";
                                        }
                                        echo "<option value='$id' $sel>$name</option>";
                                    }
                                    ?>

                                </select>

                            </div>
                        </div>

                    </div>
                </div>



                <div class="row">
                    <div class="col-md-12">
                        <ul class="nav nav-pills">
                            <li class="nav-items">
                                <a href="#nav-pills-tab-1" data-toggle="tab" class="nav-link  active show">
                                    <span class="d-sm-none">Hutang Stok Produksi</span>
                                    <span class="d-sm-block d-none">Hutang Stok Produksi</span>
                                </a>
                            </li>

                            <li class="nav-items">
                                <a href="#nav-pills-tab-2" data-toggle="tab" class="nav-link">
                                    <span class="d-sm-none">Hutang Stok Non Produksi</span>
                                    <span class="d-sm-block d-none">Hutang Stok Non Produksi</span>
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <!-- begin tab-pane -->
                            <div class="tab-pane fade active show" id="nav-pills-tab-1">
                                <?php

                                $show = "<div class='row'>";
                                $show .= " <div class='col-md-12'>";
                                $show .= plaintext("Akun", "", "namaakun");
                                $show .= plaintext("Saldo Awal", "", "s_awalhut");
                                $show .= plaintext("Masuk", "", "h_masuk");
                                $show .= plaintext("Keluar", "", "h_keluar");
                                $show .= plaintext("Saldo Akhir", "", "s_akhirhut");
                                $show .= " </div>";
                                $show .= "</div>";

                                echo $show;

                                ?>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <h3 style='font-size:14px'>Masuk</h3>
                                        <div class="table-responsive">
                                            <table id="tabelProduksiHutangMasuk" class="table table-striped table-bordered" style="width: 100%">
                                                <thead>
                                                    <tr>
                                                        <td>#</td>
                                                        <td>Tgl</td>
                                                        <td>Nobukti</td>
                                                        <td>Keterangan</td>
                                                        <td>Nominal</td>
                                                        <td>Saldo Akhir</td>
                                                    </tr>

                                                </thead>
                                                <tbody></tbody>
                                                <!-- <tfoot>
                                    <tr>
                                        <td colspan="2"><b>TOTAL</b></td>
                                        <td id='tot_hutproduksi'></td>
                                        <td id='tot_hutnonproduksi'></td>
                                    </tr>
                                </tfoot> -->
                                            </table>

                                        </div>

                                    </div>

                                    <div class="col-md-6">
                                        <h3 style='font-size:14px'>Keluar</h3>
                                        <div class="table-responsive">
                                            <table id="tabelProduksiBayarHutangMasuk" class="table table-striped table-bordered" style="width: 100%">
                                                <thead>
                                                    <tr>
                                                        <td>#</td>
                                                        <td>Tgl</td>
                                                        <td>Nobukti</td>
                                                        <td>Keterangan</td>
                                                        <td>Nominal</td>
                                                        <td>Saldo Akhir</td>
                                                    </tr>

                                                </thead>
                                                <tbody></tbody>
                                                <!-- <tfoot>
                                    <tr>
                                        <td colspan="2"><b>TOTAL</b></td>
                                        <td id='tot_hutproduksi'></td>
                                        <td id='tot_hutnonproduksi'></td>
                                    </tr>
                                </tfoot> -->
                                            </table>

                                        </div>

                                    </div>
                                </div>
                            </div>
                            <!-- end tab-pane -->
                            <!-- begin tab-pane -->
                            <div class="tab-pane fade" id="nav-pills-tab-2">
                                <div class="row">
                                    <div class="col-md-12">
                                        <?php
                                        $show = "";
                                        $show .= plaintext("Akun", "", "namaakun2");
                                        $show .= plaintext("Saldo Awal", "", "s_awalhut2");
                                        $show .= plaintext("Masuk", "", "h_masuk2");
                                        $show .= plaintext("Keluar", "", "h_keluar2");
                                        $show .= plaintext("Saldo Akhir", "", "s_akhirhut2");
                                        echo $show;
                                        ?>

                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <h3 style='font-size:14px'>Masuk</h3>
                                        <div class="table-responsive">
                                            <table id="tabelNonProduksiHutangMasuk" class="table table-striped table-bordered" style="width: 100%">
                                                <thead>
                                                    <tr>
                                                        <td>#</td>
                                                        <td>Tgl</td>
                                                        <td>Nobukti</td>
                                                        <td>Keterangan</td>
                                                        <td>Nominal</td>
                                                        <td>Saldo Akhir</td>
                                                    </tr>

                                                </thead>
                                                <tbody></tbody>
                                                <!-- <tfoot>
                                    <tr>
                                        <td colspan="2"><b>TOTAL</b></td>
                                        <td id='tot_hutproduksi'></td>
                                        <td id='tot_hutnonproduksi'></td>
                                    </tr>
                                </tfoot> -->
                                            </table>

                                        </div>

                                    </div>

                                    <div class="col-md-6">
                                        <h3 style='font-size:14px'>Keluar</h3>
                                        <div class="table-responsive">
                                            <table id="tabelNonProduksiBayarHutangMasuk" class="table table-striped table-bordered" style="width: 100%">
                                                <thead>
                                                    <tr>
                                                        <td>#</td>
                                                        <td>Tgl</td>
                                                        <td>Nobukti</td>
                                                        <td>Keterangan</td>
                                                        <td>Nominal</td>
                                                        <td>Saldo Akhir</td>
                                                    </tr>

                                                </thead>
                                                <tbody></tbody>
                                                <!-- <tfoot>
                                    <tr>
                                        <td colspan="2"><b>TOTAL</b></td>
                                        <td id='tot_hutproduksi'></td>
                                        <td id='tot_hutnonproduksi'></td>
                                    </tr>
                                </tfoot> -->
                                            </table>

                                        </div>

                                    </div>
                                </div>
                            </div>
                            <!-- end tab-pane -->

                        </div>

                    </div>
                </div>
            </div>






            <!-- end panel-body -->
        </div>
    </div>
</div>