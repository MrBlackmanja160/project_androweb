<style>

.typeahead{
  z-index : 20000;
}
</style>
<div class="row" style='margin-left:0px'>
    <div class="col-md-12" style="padding:10px">
 <?php
   $iebudgeting = iebudgeting($action, $master, $ie_master, $ie_detail, "3", "2", $temp_id,"pluspajak");
   echo $iebudgeting;
?>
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
