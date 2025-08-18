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
									<label class="col-md-2 col-form-label">Cari</label>
									<div class="col-md-10">
                                        <select class="select2 form-control" id="getpelanggan">
                                        <?php 
                                        $iddivisi = $this->session->userdata("iddivisi");
                                          echo "<option value=''></option>";
                                          $suplier = $this->db->query("select id,concat (a.kode,' - ',a.namalengkap) as data 
                                          from m_pelanggan a where a.isdeleted=0 and iddivisi='$iddivisi' order by a.kode asc")->result_array();
                                          foreach($suplier as $a){
                                              $nama = $a["data"];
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
           
                <div id="infopelanggan">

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