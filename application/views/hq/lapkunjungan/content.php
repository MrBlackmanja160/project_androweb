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
                  
                   
                </div>


                <div class="row" style="margin:10px">
                <div class="table-responsive">
                <table id="<?php echo $master['idTabel'];?>" class="table table-striped table-bordered"
                        style="width: 100%">
                        <thead>
                            <tr>
                               <th style='vertical-align:middle' rowspan='2'>#</th>
                               <th style='vertical-align:middle' rowspan='2'>Tanggal</th>
                               <th style='vertical-align:middle' rowspan='2'>User</th>
                               <th style='vertical-align:middle' rowspan='2'>Kode Dealer</th>
                               <th style='vertical-align:middle' rowspan='2'>Dealer</th>
                               <th style='vertical-align:middle' rowspan='2'>Main Dealer</th>
                               <th style='vertical-align:middle' rowspan='2'>Jenis Dealer</th>
                               <th style='vertical-align:middle' rowspan='2'>CheckIn</th>
                               <th style='vertical-align:middle' rowspan='2'>CheckOut</th>
                               <th style='vertical-align:middle' rowspan='2'>Durasi</th>
                               <th style='text-align:center' colspan='3'>H1 PREMISES</th>
                               <th style='text-align:center' colspan='3'>H1 PROCESS</th>
                               <th style='text-align:center' colspan='3'>H23 PREMISES</th>
                               <th style='text-align:center' colspan='3'>H23 PROCESS</th>
                            </tr>
                            <tr>
                              <th style='text-align:center'>%</th>
                              <th style='text-align:center'>Status</th>
                              <th style='text-align:center'>Result</th>
                              <th style='text-align:center'>%</th>
                              <th style='text-align:center'>Status</th>
                              <th style='text-align:center'>Result</th>
                              <th style='text-align:center'>%</th>
                              <th style='text-align:center'>Status</th>
                              <th style='text-align:center'>Result</th>
                              <th style='text-align:center'>%</th>
                              <th style='text-align:center'>Status</th>
                              <th style='text-align:center'>Result</th>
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