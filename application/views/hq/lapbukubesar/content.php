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

                <form>

                    <div class="form-group row m-b-15">
                        <label class="col-form-label col-md-3">Akun</label>
                        <div class="col-md-9">
                            <select class="select2 form-control" id="pilihakun" data-lap="kbaktif">
                                <option value="ALL">Semua Akun</option>
                                <?php 
                                        $dt = $this->db->query("SELECT a.id, CONCAT(c.nokat, b.urut, '.', a.noakun,' - ',a.akun) AS akun,
                                        d.ap FROM m_akun a LEFT JOIN m_urutbb b 
                                        ON b.id=a.idurut 
                                        LEFT JOIN m_kategoribb c 
                                        ON c.id=b.idkat 
                                        LEFT JOIN m_ap d 
                                        ON d.id=a.idap 
                                        WHERE a.isdeleted = 0 ")->result_array();
                                        foreach($dt as $d){
                                            $id = $d["id"];
                                            $val = $d["akun"];

                                            echo "<option value='$id' >$val</option>";
                                        }
                                        ?>

                            </select>
                        </div>
                    </div>

                    <div class="form-group row m-b-15">
                        <label class="col-form-label col-md-3">Periode</label>
                        <div class="col-md-9">
                            <div id="reportrange" class="pull-right"
                                style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
                                <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>&nbsp;
                                <span></span> <b class="caret"></b>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-7 offset-md-3">
                            <button type="button" id="gotampil" class="btn btn-sm btn-primary m-r-5">Preview</button>
                            <button type="button" id="goexcel" class="btn btn-sm btn-default">Excel</button>
                        </div>
                    </div>



                </form>


                <form id='formcinta'></form>
                <div class="row">
                    <div class="col-md-12" id="isilap">

                    </div>
                </div>
            </div>
            <!-- end panel-body -->
        </div>
    </div>
</div>
