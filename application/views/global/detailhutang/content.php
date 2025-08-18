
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
                        <form class="form-horizontal ">
                        <div class="form-group row m-b-0">
                                <label class="col-md-3 col-form-label">Bulan</label>
                                <div class="col-md-9">
                                <input maxlength="4" tabindex="101" required="required" id="bulan" name="bulan" value=""
                                    type="text" class="form-control" data-akhir="T" style="">
                                </div>
                            </div>
                            <div class="form-group row m-t-10">
                                <label class="col-md-3 col-form-label">Pilih Akun</label>
                                <div class="col-md-9">
                                    <select class="combobox" id="getbukubesarpusat">
                                        <?php 
                                          $idlevel = $this->session->userdata("idlevel");
                                          echo "<option value=''></option>";
                                          $akunshow = akunshow($idlevel);
                                          foreach($akunshow as $a){
                                              $nama = $a["akunkomplit"];
                                              $id = $a["id"];
                                              $pas = ($idakun==$id) ? "selected" : "";
                                              echo "<option value='$id' $pas>$nama</option>";
                                          }
                                         
                                        ?>

                                    </select>
                                </div>
                            </div>

                            <!-- <div class="form-group row m-t-10">
                                <label class="col-md-3 col-form-label">Pilih Lokasi</label>
                                <div class="col-md-9">
                                    <select class="combobox" id="getlokasi">
                                        <?php 
                                        //   $iddivisi = $this->session->userdata("iddivisi");
                                        //   echo "<option value=''></option>";
                                        //   $lokasi = lokasiShow();
                                        //   foreach($lokasi as $a){
                                        //       $nama = $a["name"];
                                        //       $id = $a["id"];
                                        //       $pas = ($iddivisi==$id) ? "selected" : "";
                                        //       echo "<option value='$id' $pas>$nama</option>";
                                        //   }
                                         
                                        ?>

                                    </select>
                                </div>
                            </div> -->
                        </form>
                    </div>
                </div>


                <div id="infobukubesarpusat">

                </div>
                

                <?php
               
                //  $show  .= infoAkun($idakun,$proyek);
  // $show   .= tabeldetail3($tampilkolom,$idtabel,$idtotalkredit,$idtotaldebet);

                ?>
            </div>
            <!-- end panel-body -->
        </div>
    </div>
</div>