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
                <h4 class="panel-title">Status Kolam</h4>
            </div>
            <!-- end panel-heading -->
            <!-- begin panel-body -->
            <div class="panel-body">
            <form id="formprint"></form>
             <div class="row">
                 <div class="col-md-12">
                     <div class="table-responsive">
                     <table id="<?php echo $master['idTabel'];?>" class="table table-striped table-bordered" style="width: 100%">
                    <thead>
                        <tr>
                            
                                <?php 
                                    $temp_id_tabel = $master["temp_id_tabel"];
                                    $tampilkolom = showTampilKolom($temp_id_tabel,"tabel");
                                    //    echo "<th></th>";
                                    //    print_r($tampilkolom["label"]);
                                        array_shift($tampilkolom["label"]);
                                        array_shift($tampilkolom["label"]);
                                        array_unshift($tampilkolom["label"],"No");

                                        foreach ($tampilkolom["label"] as $k) {
                                          
                                          echo "<th>$k</th>";
                                        }

                                        echo "<th>Status_Kolam</th>"; //Aktif/Tidak Aktif
                                        echo "<th>Pegawai/Petani</th>";
                                        echo "<th>Jenis_Ikan</th>"; //Aktif/Tidak Aktif
                                        echo "<th>Tgl_Mulai_Produksi</th>"; // Tanggal Periode
                                        echo "<th>Umur_Hari_VS_Target</th>"; // Dari Master
                                        echo "<th>Perkiraan_Selesai_Produksi</th>"; // Dari Master
                                        echo "<th>Tahapan_Saat_Ini</th>"; // Dari Master
                                        echo "<th>Bibit_(Ekor)</th>";
                                        echo "<th>Bibit_(Rp)</th>";
                                        echo "<th>Pakan_(Kg)</th>";
                                        echo "<th>Pakan_(Rp)</th>";
                                        echo "<th>Jual_Kons_(Kg)</th>";
                                        echo "<th>Jual_Kons_(Rp)</th>";
                                        echo "<th>Kirim_Outlet_(Kg)</th>";
                                        echo "<th>Kirim_Outlet_(Rp)</th>";



                                        /*
                                            $totalpakan               = "";
                                            $totalbibit               = "";
                                            $totalbibitpakan          = "";

                                            $kirimkonsumen            = "";
                                            $totalkirimkonsumen       = "";
                                            $totaljualkonsumen        = "";

                                            $kirimoutlet              = "";
                                            $totalkirimoutlet         = "";
                                            $totaljualoutlet          = "";

                                            $totalKirimKonsumenOutlet = "";

                                            $keuntunganproduksi       = "";
                                            $totaljual                = "";

                                        */
                                        ?>
                            </tr>
                    </thead>
                    <tbody></tbody>
                </table>

                     </div>
                 </div>
             </div>


                
            </div>
            <!-- end panel-body -->
        </div>
    </div>
</div>