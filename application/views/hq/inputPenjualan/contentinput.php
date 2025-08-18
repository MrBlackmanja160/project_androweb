<style>
.typeahead {
    z-index: 20000;
}

@media only screen and (max-width: 700px) {
    #datakalkulator {
        margin-top: 50px
    }
}

.grid-form [data-row-span]{
    border: 0px!important;
}

.grid-form [data-row-span] [data-field-span]{
    border: 0px!important;
}
</style>

<div class='grid-form'>
<fieldset>
    <div data-row-span='9'>
        
        <div data-field-span='4'>
          <?php echo justShowInputGridForm($ie_pelanggan); ?>
        </div>
        <div data-field-span='1'>
            <label >Jenis Pelanggan </label>
           
        </div>

        <div data-field-span='1'>
            <label >Cara Jual </label>
            <div class="btn-group">
                <button class='btn btn-danger'>TUNAI</button>
                <button class='btn btn-success'>KREDIT</button>
            </div>
        </div>

        <div data-field-span='1'>
        <label >PPN </label>
            <div class="btn-group">
                <button class='btn btn-danger'>YA</button>
                <button class='btn btn-success' >TIDAK</button>
            </div>
        </div>
        <div data-field-span='1'>
        <label >Status </label>
            <button class='btn btn-danger'>Open</button>
        </div>

    </div>
</fieldset>
    <fieldset>
        <div data-row-span='9'>
            <div data-field-span='4'>
                <div class="widget widget-stats bg-gradient-orange">
                  <div class="stats-icon stats-icon-lg"><i class="fa fa-globe fa-fw"></i></div>
                    <div class="stats-content">
                        <!-- <div class="stats-title" class='text-align:right;font-size:25px'>G R A N D    T O T A L</div> -->
                        <div style='font-size:40px;text-align:center' class="stats-number">7,842,900</div>
                        <div class="stats-progress progress" style="margin-top:-13px">
                            <div class="progress-bar" style="width: 100%;"></div>
                        </div>
                        <!-- <div class="stats-desc" style='text-align:center'>
                            <?php //echo "G R A N D   T O T A L"; ?>
                        </div> -->
                    </div>
                </div>
            </div>

            <?php
                    $addDetail = array(
                                    array("jenis"=>"paket","gambar"=>"paket.jpg","text"=>"Paket <label style='font-size:14px;color:white'>(Alt+P)</label>","icon"=>"fa fa-music fa-3x text-yellow","id"=>"addpaket"),
                                    array("jenis"=>"room","gambar"=>"room.jpg","text"=>"Room <label style='font-size:14px;color:white'>(Alt+R)</label)","icon"=>"fa fa-window-restore fa-3x text-pink","id"=>"addroom"),
                                    array("jenis"=>"itemcafe","gambar"=>"cafe.jpg","text"=>"Cafe <label style='font-size:14px;color:white'>(Alt+C)</label)","icon"=>"fa fa-coffee fa-3x text-orange","id"=>"addcafe"),
                                    array("jenis"=>"itemkitchen","gambar"=>"kitchen.jpg","text"=>"Kitchen <label style='font-size:14px;color:white'>(Alt+K)</label>","icon"=>"fa fa-utensils fa-3x text-lime","id"=>"addkitchen"),
                                    array("jenis"=>"itemlc","gambar"=>"girl.jpg","text"=>"LC <label style='font-size:14px;color:white'>(Alt+L)</label>","icon"=>"fa fa-utensils fa-3x text-lime","id"=>"addkitchen"),
                                    
                    ); 

                    foreach($addDetail as $a){
                        $jenis = $a["jenis"];
                        $gambar = $a["gambar"];
                        $icon = $a["icon"];
                        $text = $a["text"];
                        $id = $a["id"];
                        $link = base_url()."assets/images";
                        $act  = $action;

                        echo "<div data-field-span='1'>
                                <a href='javascript:void(0)' class='widget-card widget-card-rounded m-b-20 addDetailJual'
                                    data-jenis='$jenis' data-action='$act' data-id='widget' id='$id'>
                                    <div class='widget-card-cover' style='background-image: url($link/$gambar)'></div>
                                    <div class='widget-card-content bottom' style='text-align:right'>
                                        <i class='$icon'></i>
                                        <h4 class='text-white m-t-10'><b>$text</b></h4>
                                    </div>
                                </a>
                            </div>";

                    }
            ?>

        </div>
    </fieldset>
    <fieldset>
    <div data-row-span='1'>
        <div data-field-span='1'>
        </div>
    </div>

    </fieldset>
</div>


<div class="row" style="margin-top:-30px">
    <div class="col-md-12">
        <input type="hidden" name="action" id="action" value="<?php echo $action; ?>" />
        <input type="hidden" name="temp_id" id="temp_id" value="<?php echo $temp_id; ?>" />
        <div class="input-group" id="">
            <input id="inputqr" placeholder="Input Kode/QR Code (Alt+Q)" type="text" class="form-control">
            <div class="input-group-addon">
                <i class="fa fa-search"></i>
            </div>
            <div class="input-group-addon">
                <i class="fa fa-camera"></i>
            </div>
        </div>
    
    </div>
</div>

<div class="row" style='margin-top:20px'>
    <div class="col-md-8"> <!-- for Tabel -->
    <div class="panel panel-<?php echo getPanelColorTheme(); ?>">
            <!-- begin panel-heading -->
           
            <!-- end panel-heading -->
            <!-- begin panel-body -->
            <div class="panel-body">
            <table id="<?php echo $master['idTabelDet'];?>" class="table table-striped table-bordered" style="width: 100%">
                <thead>
                        <tr>
                                <?php 
                                        foreach ($master['tampilkolom'] as $k) {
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
    <div class="col-md-4">
        Other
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

    if (charCode == 44) {
        allow = "ya";
    }

    if (allow == "tidak") {
        return false;
    }
    return true;
}
</script>