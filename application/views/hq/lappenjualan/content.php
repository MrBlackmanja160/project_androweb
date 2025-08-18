<div class="row">
    <div class="col-md-12">
        <div class="panel panel-<?php echo getPanelColorTheme(); ?>" style="margin:10px">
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
            <form id='formcinta'></form>
            <div class="panel-body">
                <div class="row" >
                    
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="contact_id" class="col-md-2 control-label">Periode</label>
                            <div class="col-md-10 col-sm-10 col-xs-12">
                                <div id="reportrange" class="pull-right"
                                    style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
                                    <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>&nbsp;
                                    <span></span> <b class="caret"></b>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="contact_id" class="col-md-2 control-label">Tampilkan</label>
                            <div class="col-md-10 col-sm-10 col-xs-12">
                            <div class="btn-group">
                            <button id="gocek" class="btn btn-primary btn-md">Go</button>
                            <button id="goexcel" class="btn btn-success btn-md">Excel</button>
                            </div>
                                
                            </div>
                        </div>
                    </div>
                  
               
                    <div class="col-md-4">
                        <div class="row">
                            <div class="col-lg-12 col-md-12">
                                <div class="widget widget-stats bg-gradient-teal">
                                    <div class="stats-icon stats-icon-lg"><i class="fa fa-globe fa-fw"></i></div>
                                    <div class="stats-content">
                                    <div class="row">
                                    <?php 
                                      $ki          = getKetentuanInput();
                                      $adapotongan = $ki["adapotongan"];
                                      $adaongkir   = $ki["adaongkir"];
                                    ?>
                                     
                                      <div class="col-md-4">
                                        <div class="stats-title">PENJUALAN</div>
                                        <div class="stats-number" id="totalpenjualan"></div>
                                      </div>
                                    </div>
                                        
                                        <div class="stats-progress progress">
                                            <div class="progress-bar" style="width: 100%;"></div>
                                        </div>

                                        <div class="stats-desc" id="tunai">Tunai</div>
                                        <div class="stats-desc" id="kredit">Kredit</div>
                                        <div class="stats-desc" id="edc">EDC</div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div> 
                            
                </div>

                  <!-- filter divisi -->
                <div class="row" style="margin:10px">
                  <div clas="col-md-4">
                    <label for="contact_id" class="control-label">Pilih Outlet</label>
                    <div class="form-group">
                        <select id="divisi" multiple="multiple" title="ALL">
                            <?php
                                $query= $this->db->query("select id,name from divisi where isdeleted=0");
                                $divisi = $query->result_array();
                                foreach ($divisi as $dt) { 
                                    echo "<option value=".$dt['id'].">".$dt['name']."</option>";
                                }
                            ?>
                        </select>
                    </div>
                    </div>
                </div>

                <div class="row" style="margin:10px">
                <div class="table-responsive">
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
                    
                </div>
            </div>
            <!-- end panel-body -->
        </div>
    </div>
</div>