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
            <div class="row">
            <div class="col-md-6">
            <form class="form-horizontal " autocomplete="off">
            <div class="form-group row m-b-0">
                                <label class="col-md-3 col-form-label">Bulan</label>
                                <div class="col-md-9">
                                <input maxlength="4" tabindex="101" required="required" id="bulan" name="bulan" value=""
                                    type="text" class="form-control" data-akhir="T" style="">
                                </div>
                            </div>
								<div class="form-group row m-t-10">
									<label class="col-md-3 col-form-label">Pilih Team</label>
									<div class="col-md-9">
                                        <select class="combobox" id="getbarang">
                                        <?php 
                                          echo "<option value=''></option>";
                                          $barangShow = teamShow();
                                          foreach($barangShow as $a){
                                              $nama = $a["team"];
                                              $id = $a["id"];
                                              echo "<option value='$id'>$nama</option>";
                                          }
                                        ?>
                                        </select>
									</div>
								</div>
							</form>
            </div>
            </div>
           
                <div id="infobarang">

                </div>

                <?php
               
               

                ?>
            </div>
            <!-- end panel-body -->
        </div>
    </div>
</div>