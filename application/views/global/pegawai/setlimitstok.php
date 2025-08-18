  <!-- begin panel -->
  <style>
  #addM8{
    margin-right:0px;
  }
  </style>
  <style>
#sethargajual11 {
  font-size: 12px;
}

#sethargajual11 tr,.table td {
   height: 10px;
}

#sethargajual11>tbody>tr>td, #sethargajual11>tbody>tr>th, #sethargajual11>tfoot>tr>td, #sethargajual11>tfoot>tr>th, #sethargajual11>thead>tr>td, #sethargajual11>thead>tr>th
{
  padding:4px; 
}
</style>
  <div class="panel panel-<?php echo getPanelColorTheme(); ?>" data-sortable-id="form-stuff-5">
      <!-- begin panel-heading -->
      <div class="panel-heading">
          <div class="panel-heading-btn">
              <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i
                      class="fa fa-expand"></i></a>
              <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i
                      class="fa fa-redo"></i></a>
              <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i
                      class="fa fa-minus"></i></a>
              <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-dismiss='modal' data-click="panel-remove"><i
                      class="fa fa-times"></i></a>
          </div>
          <h4 class="panel-title">Setting Limit Stok : <span style='font-size:12px' class="label label-success"><?php echo $rec["kode"]." - ".$rec["nama"] ?></span> </h4>
      </div>
      <!-- end panel-heading -->
      <!-- begin panel-body -->
      <div class="panel-body">
         <?php 
$attr = array('class'=>'form-horizontal','id'=>"formSetLimit",'autocomplete'=>'off','style'=>'color:black');					 
$form_open       = form_open('',$attr);
echo $form_open;

         ?>
        <input type="hidden" name="idbarang" value="<?php echo $idbarang; ?>" >
        <?php 
         $iddivisi = $this->session->userdata("iddivisi");
         $dtakum = getAkumBarang($idbarang,$iddivisi);
         $hargabelirata2 = convMoney($dtakum["hargaperpcs"]);
         $hargabeli = $dtakum["hargaperpcs"];

         $infobarang = barangShowOne($idbarang);
         $satuandefault = $infobarang["satuan"];
         
        ?>
        <input type="hidden" name="hargabeli" value="<?php echo $hargabeli; ?>" >
          <table id="sethargajual11" class="table table-striped table-bordered" style="width: 100%">
                    <thead>
                        <tr>
                        <th style='vertical-align:middle;text-align:center'>No</th>
                        <th style='vertical-align:middle;text-align:center'>Lokasi</th>
                        <th style='vertical-align:middle;text-align:center'>Limit Stok <?php echo $rec["nama"]; ?></th>
                           
                        </tr>
                    </thead>
                    <tbody>
                     <?php 
                     $k = $this->db->query("select * from divisi where isdeleted=0 order by num asc")->result_array();
                     $no = 0;
                     $show = "";
                     foreach($k as $ku){
                       $no++;
                       $divisi = $ku["name"];
                       $iddivisi = $ku["id"];

                       $cek = $this->db->query("select * from limitstok where idbarang='$idbarang' and iddivisi='$iddivisi'");
                       if($cek->num_rows()==0){
                         $limit = 0;
                       }else{
                         $cek2 = $cek->row_array();
                         $limit = convMoneyCustom($cek2["limit"],0);
                       }

                       $show .="<tr>";
                       $show .= "<td  style='vertical-align:middle;text-align:center'>$no</td>";
                       $show .= "<td  style='vertical-align:middle;text-align:left'>$divisi</td>";

                       $show .= "<td style='vertical-align:middle'>
                                  <input onkeypress='return isNumber(event)'  maxlength='5' id='limitstok_$iddivisi' name='limitstok_$iddivisi' 
                                   value='$limit' type='text' class='form-control formatmoney' />
                                </td>
                                ";

                       $show .="</tr>";
                     }
                     echo $show;
                     ?>
                    </tbody>
                </table>
                <button type='submit' class='btn btn-danger btn-md pull-right'><i class='fa fa-save'></i> Simpan</button>
                </form>
      </div>
      <!-- end panel-body -->
     
  </div>

<script src="<?php echo base_url();?>assets/plugins/highlight/highlight.common.js"></script>
<script src="<?php echo base_url();?>assets/js/demo/render.highlight.js"></script>
<script>
		$(document).ready(function() {
			Highlight.init();
		});
	</script>

  <script>
  $('.formatmoney').divide({
        delimiter:'.',
        divideThousand:true,
        delimiterRegExp: /[\.\,\s]/g
      });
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