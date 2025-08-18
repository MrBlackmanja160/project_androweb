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
                <!-- <h4 class="panel-title">Data</h4> -->
                <a href='javascript:history.back()' class='btn btn-success btn-icon btn-circle btn-sm'><i class="fa fa-arrow-left"></i></a>
            </div>
            <!-- end panel-heading -->
            <!-- begin panel-body -->
            <div class="panel-body">
            <?php 
              $temp_id_tabel  = $master["temp_id_tabel"];
              $ie_item        = getIEItem($temp_id_tabel,"filter",1);
              $session_master = $ie_item[0]["session_master"];
              $dttabel                 = showDataTabelNew($temp_id_tabel);
              $tabel                   = $dttabel["namatabel"];
              $master["tabel"]         = $tabel;

              $temp_id_tabelparent  = $master["temp_id_tabelparent"];

              $act                     = "add";
              $id                      = "";
              $master['id_item']       = $id;
              $master["act"]           = $act;
              $firstcolumn             = "";//$act=="edit" ? "xx" : $ie_item[0]['nm'];
              $master['firstcolumn']   = $firstcolumn;
              $modal                   = $master["modal"];
              $master["temp_id_tabelparent"] = $temp_id_tabelparent; //ini parent controller

              $show = "";
              $id_form = $master["id_form"]."_parent";
              $temp_id = $master["temp_id"];
              $valuesession = $master["valuesession"];
              $tabelparent = $master["tabelparent"];
              $attr = array('class' => 'form-horizontal', 'id' => $id_form, 'autocomplete' => 'off', "style" => "padding-right:10px");
              $show  .= form_open('', $attr);
              $show  .= "<div class='panel-body'>";

              $show  .= "<input type='hidden' id='temp_id' name='temp_id' value='$temp_id'>";
              $show  .= "<input type='hidden' id='idsession' name='idsession' value='$valuesession'>";
              $show  .= "<input type='hidden' id='tabelparent' name='tabelparent' value='$tabelparent'>";
              $show  .= "<input type='hidden' id='action' name='action' value='edit'>";

              $show .= iefilter($master,$ie_item,"1","2",2,6,NULL,"",TRUE); // ie($master,$items);
              //iefilter($master, $items, $kolom, $maxbaris,$kolomparent,$barisparent,$nomaster = NULL,$plaintext = TRUE)
             echo $show;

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
                <?php 
                  echo form_close();
                ?>
                
            </div>
            <!-- end panel-body -->
        </div>
    </div>
</div>