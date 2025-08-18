<style>

.typeahead{
  z-index : 20000;
}

#potonganpembelian {
  text-align:right;
}

.foto-preview {
  width: 150px;
  height: 150px;
  max-width: 150px;
  max-height: 150px;
  object-fit: cover;
}



  td.details-control {
      background: url("<?php echo base_url(); ?>assets/images/details_open.png") no-repeat center center !important;
      cursor: pointer;

  }

  tr.shown td.details-control {
      background: url("<?php echo base_url(); ?>assets/images/details_close.png") no-repeat center center !important;
  }

  .sembunyi {
    display: none;
  }

</style></style>
<div class="row">
    <div class="col-md-12" style="padding:10px">
 <?php
   $iemasterdetail = iemasterdetailpengembalianproduk($action, $master, $ie_master, $ie_detail, "1", "10", $temp_id,"pluspajak");
   echo $iemasterdetail;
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
