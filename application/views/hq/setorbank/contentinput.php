<style>

.typeahead{
  z-index : 20000;
}
</style>
<div class="row">
    <div class="col-md-12" style="padding:10px">
 <?php
  //  $iemasterdetail = iemasterdetail($action, $master, $ie_master, $ie_detail, "2", "4", $temp_id,"pluspajak");
  //  echo $iemasterdetail;

   $iemasterdetail = iesetorkasoutlet($action, $master, $ie_master, $ie_detail, "2", "3", $temp_id);
   echo $iemasterdetail;
?>
</div>
</div>
    </div>
</div>


