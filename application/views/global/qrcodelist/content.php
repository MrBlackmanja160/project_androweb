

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
            <form id="cetakqrcode" action="" method="POST">
           
            
                <table id="<?php echo $master['idTabel'];?>" class="table table-striped table-bordered" style="width: 100%">
                    <thead>
                        <tr>
                        <tr>
                                <?php 
                                        foreach ($master['tampilkolom'] as $k) {
                                        echo "<th>$k</th>";
                                        }
                                        ?>
                            </tr>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
                </form>
            </div>
            <!-- end panel-body -->
        </div>
    </div>
</div>

<div class="modal modal-message fade" id="modalM8" style='width:100%!important'>
                <div class="modal-dialog">
                    <div class="modal-content">

                        <div id='bodyM8' class="modal-body" style="width:80%">
                            
                        </div>
                        <div class="modal-footer">
                            <a href="javascript:;" class="btn btn-white" data-dismiss="modal">Close</a>
                        </div>
                        

                    </div>
                    

                </div>
            </div>