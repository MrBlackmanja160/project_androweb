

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
            
            <div class="form-group row m-b-20">
                    <label class="col-md-1 col-form-label">Bulan</label>
                    <div class="col-md-3">
                        <input maxlength="4" tabindex="101" required="required" id="bulan" name="bulan" value=""
                            type="text" class="form-control" data-akhir="T" style="">
                    </div>
                </div>
                <div class="form-group row m-b-20">
                        <label class="col-md-1 col-form-label">Lokasi</label>
                        <div class="col-md-3">
                            <select id='lokasinya' class='form-control select2'>
                            <?php 
                             $lok = $this->db->query("select * from divisi where isdeleted=0 order by num asc")->result_array();
                             foreach($lok as $index => $l){
                                  $id = $l["id"];
                                  $name = $l["name"];
                                  if($index==0){
                                      $sel = "selected";
                                  }else{
                                      $sel = "";
                                  }
                                  echo "<option value='$id' $sel>$name</option>";
                             }
                            ?>
                   
                            </select>
                          
                        </div>
                    </div>

                       
                        <div class="form-group row">
                            <div class="col-md-7 offset-md-3">
                                <button type="button" id="labarugi" class="btn btn-sm btn-primary m-r-5">Preview</button>
                            </div>
                        </div>



            </div>
            <!-- end panel-body -->
        </div>
    </div>
</div>