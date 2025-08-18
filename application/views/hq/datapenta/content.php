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
            <input maxlength='16' placeholder="Isikan NIK" id='nikpenta' class='form-control' />
                <br>
                <button id='GoCek' class='btn btn-success btn-md'>Go</button>
                <br><br><br>
<!-- 
            <div class="dropdown">
                <button class="btn btn-success dropdown-toggle" type="button" 
                        id="dropdownMenu1" data-toggle="dropdown" 
                        aria-haspopup="true" aria-expanded="true">
                    <i class="fa fa-cog"></i> Tampilkan Kolom
                    <span class="caret"></span>
                </button>
                <ul class="dropdown-menu checkbox-menu allow-focus" aria-labelledby="dropdownMenu1">
                
                    <li >
                    <label>
                        <input type="checkbox"> Cheese
                    </label>
                    </li>
                    
                    <li >
                    <label>
                        <input type="checkbox"> Pepperoni
                    </label>
                    </li>
                    
                    <li >
                    <label>
                        <input type="checkbox"> Peppers
                    </label>
                    </li>
                    
                </ul>
                </div>

            
                <br> -->

                <table id="<?php echo $master['idTabel'];?>" class="table table-striped table-bordered" style="width: 100%">
                    <thead>
                        <tr>
                            
                                <?php 
                                    $temp_id_tabel = $master["temp_id_tabel"];
                                    $tampilkolom = showTampilKolom($temp_id_tabel,"tabel");
                                    
                                        foreach ($tampilkolom["label"] as $k) {
                                          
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