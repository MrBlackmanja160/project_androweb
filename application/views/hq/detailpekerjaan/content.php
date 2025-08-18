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
              $temp_id_tabel  = $master["temp_id_tabel"];
              $ie_item        = getIEItem($temp_id_tabel,"filter",1);

              $session_master = $ie_item[0]["session_master"];

            //   echo $session_master;

              $dttabel                 = showDataTabelNew($temp_id_tabel);
              $tabel                   = $dttabel["namatabel"];
              $master["tabel"]         = $tabel;

              $temp_id_tabelparent  = $master["temp_id_tabelparent"];

              $dtbuatform = $this->db->query("select * from t_buatform where temp_id=$temp_id_tabelparent")->row_array();
              $jmlbarisparent = $dtbuatform["jmlbaris"];
              $jmlkolomparent = $dtbuatform["jmlkolom"];

              $act                     = "add";
              $id                      = "";
              $master['id_item']       = $id;
              $master["act"]           = $act;
              $firstcolumn             = "";//$act=="edit" ? "xx" : $ie_item[0]['nm'];
              $master['firstcolumn']   = $firstcolumn;
              $modal                   = $master["modal"];
              $master["temp_id_tabelparent"] = $temp_id_tabelparent;
              

            //   $showie = iefilter($master,$ie_item,"5","2",3,6); // ie($master,$items);
            //   echo $showie;

            $showie = iefilter($master,$ie_item,"1","2",$jmlkolomparent,$jmlbarisparent,""); // ie($master,$items);
            echo $showie;

              
            //   $infoHPS = infoHPS($idproyek);

            //   echo $infoHPS;


            ?>

           


                <table id="<?php echo $master['idTabel'];?>" class="table table-striped table-bordered" style="width: 100%">
                    <thead>
                        <tr>
                            
                                <?php 
                                    $temp_id_tabel = $master["temp_id_tabel"];
                                    $tampilkolom = showTampilKolom($temp_id_tabel,"tabel","tanpanomor");
                                    
                                        foreach ($tampilkolom["label"] as $k) {
                                          
                                          echo "<th>$k</th>";
                                        }
                                        // echo "<th>CCO</th>";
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