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

            <style>
                    /* #print {
  display: none;
}

#error {
  color: #E32D40;
} */
                </style>
                <!-- <p>
  <label>App Key</label>
  <input type="text" id="app-key" placeholder="Insert Your App Key">
</p>
            <p>
  <label>App Port</label>
  <input type="text" id="app-port" value="1811">
</p>

<p id="error"></p>

<button id="open">Open</button>
<button id="print">Print</button>

<p>
  ** Please, start Recta-Host before. <br>
  ** If you haven't install Recta-Host yet, goto
  <a href="https://github.com/adenvt/recta-host">here</a>
</p> -->

            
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
            </div>
            <!-- end panel-body -->
        </div>
    </div>
</div>