<style>

.typeahead{
  z-index : 20000;
}

#potonganpembelian {
  text-align:right;
}

</style>
<div class="row">
    <div class="col-md-12" style="padding:10px">
 <?php
   $iemasterdetail = ieDetailBarang_a("edit", $master, $ie_master, $ie_detail, "1", "20", $idbarang,"pluspajak");
   echo $iemasterdetail;
?>
</div>
</div>
    </div>
    <div class="row">
    <div class="col-md-12">
        <div class="panel panel-<?php echo getPanelColorTheme(); ?>" style="margin:30px;padding:20px">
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
                <h4 class="panel-title">Foto Slider Detail Barang (1100*480)</h4>
            </div>
            <!-- end panel-heading -->
            <!-- begin panel-body -->
            <div class="panel-body">
                <table id="<?php echo $master['idTabelDet'];?>" class="table table-striped table-bordered" style="width: 100%">
                    <thead>
                        <tr>
                          <?php 
                            foreach ($master['tampilkolomdet'] as $k) {
                            echo "<th>$k</th>";
                            }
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
</div>

<script>
function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    var allow = "ya";
    console.log(charCode);
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        allow = "tidak";
    }

    if(charCode==44){
        allow = "ya";
    }

    if(allow=="tidak"){
      return false;
    }
    return true;
}
</script>