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
   $iemasterdetail = iekegiatan($action, $master, $ie_master, $ie_detail, "1", "10", $temp_id,"pluspajak");
   echo $iemasterdetail;
?>
</div>
</div>
    </div>
</div>

<form id="formhapus" action="" method="POST">
   
</form>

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
