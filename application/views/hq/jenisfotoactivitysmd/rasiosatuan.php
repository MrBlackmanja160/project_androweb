  <!-- begin panel -->
  <style>
  #addM8{
    margin-right:0px;
  }
  </style>
  <style>
#setsatuanjual11 {
  font-size: 12px;
}

#setsatuanjual11 tr,.table td {
   height: 10px;
}

#setsatuanjual11>tbody>tr>td, #setsatuanjual11>tbody>tr>th, #setsatuanjual11>tfoot>tr>td, #setsatuanjual11>tfoot>tr>th, #setsatuanjual11>thead>tr>td, #setsatuanjual11>thead>tr>th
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
          <h4 class="panel-title">Setting Satuan Jual untuk Barang : <span style='font-size:12px' class="label label-success"><?php echo $rec["kode"]." - ".$rec["nama"] ?></span> </h4>
      </div>
      <!-- end panel-heading -->
      <!-- begin panel-body -->
      <div class="panel-body">
         <?php 
$attr            = array('class'=>'form-horizontal','id'=>"formRasioSatuan",'autocomplete'=>'off','style'=>'color:black');					 
$form_open       = form_open('',$attr);
echo $form_open;

         ?>
          <input type="hidden" name="idbarang" value="<?php echo $idbarang; ?>" >
          <input type="hidden" name="idsatuandefault" value="<?php echo $idsatuan; ?>" >
          <table id="setsatuanjual11" class="table table-striped table-bordered" style="width: 100%">
                    <thead>
                        <tr>
                        <th style='vertical-align:middle;text-align:center'>No</th>
                        <th style='vertical-align:middle;text-align:center'>Rasio</th>
                        <th style='vertical-align:middle;text-align:center'>Harga Ecer Jual per <?php echo $satuan;  ?></th>
                        
                        <th style='vertical-align:middle;text-align:center'>Harga Jual  </th>
                           
                        </tr>
                    </thead>
                    <tbody>
                     <?php 

                     $k = $this->db->query("select * from m_satuanbarang where isdeleted=0 and id<>'$idsatuan' order by num asc")->result_array();
                     $no = 0;
                     
                     foreach($k as $ku){
                       $no++;
                       $idsatuanconvert = $ku["id"];
                       $satuanconvert   = $ku["satuan"];
                       $pjsatuan = strlen($satuanconvert);
                       if($pjsatuan<20){
                           $sisaspasi = 20-$pjsatuan;
                       }else{
                         $sisaspasi = 0;
                       }

                       for ($i=0; $i < $sisaspasi; $i++) { 
                         $satuanconvert .= "&nbsp";
                       }
                       $cekharga = $this->db->query("select * from satuanjual where idbarang='$idbarang' and idsatuandefault='$idsatuan' and idsatuanconvert='$idsatuanconvert' ");
                       if($cekharga->num_rows()==0){
                         $rasio = "";
                         $hargajual = "";
                       }else{
                         $xx = $cekharga->row_array();
                         $rasio = $xx["rasio"] ;
                         $hargajual = $xx["hargajual"];
                       }

                       $show = "<tr>
                               ";
                       $show .="<td style='vertical-align:middle;text-align:center'>$no</td>
                               ";
                       $show .="<td style='vertical-align:middle'>
                               ";
                      
                       $show .= "
                                  <div class='input-group m-b-10'>
                                    <div class='input-group-prepend'><span class='input-group-text'>1 $satuanconvert = </span></div>
                                    <input onkeypress='return isNumber(event)'  maxlength='20' id='satuan_$idsatuanconvert' name='satuan_$idsatuanconvert' 
                                  value='$rasio' type='text' class='form-control'  />
                                    <div class='input-group-append'><span class='input-group-text'>$satuan</span></div>
                                  </div>
                                   
                                </td>
                                ";

                       // harga jual eceran per satuan default
                       $y = $this->db->query("select harga from hargajualbarang where idtypeharga=3 and idbarang='$idbarang'")->row_array();
                       $hargapersatuan = $y["harga"];
                       $show .="<td style='vertical-align:middle;text-align:center'>$hargapersatuan</td>";
                       $show .="<td style='vertical-align:middle;text-align:center'>
                                <input onkeypress='return isNumber(event)'  maxlength='20' id='hargajual_$idsatuanconvert' name='hargajual_$idsatuanconvert' 
                                value='$hargajual' type='text' class='form-control'  />
                                </td>"; 
                       $show .="</tr>
                       ";     

                       echo $show;
                     }
                     
                   

                     ?>
                    </tbody>
                </table>
                <button type='submit' class='btn btn-success btn-md pull-right'><i class='fa fa-save'></i> Simpan</button>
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
function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    var allow = "ya";
    console.log(charCode);
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        allow = "tidak";
    }

    if(charCode==46){
        allow = "ya";
    }

    if(allow=="tidak"){
      return false;
    }
    return true;
}

$('.formatmoney').divide({
        delimiter:'.',
        divideThousand:true,
        delimiterRegExp: /[\.\,\s]/g
      });



  
  </script>