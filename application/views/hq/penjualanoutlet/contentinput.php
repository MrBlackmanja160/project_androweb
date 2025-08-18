<style>

.typeahead{
  z-index : 20000;
}



@media only screen and (max-width: 700px) {
    #divtrans {
        margin-top: 50px
    }
    #forjenispel {
        margin-top: 10px
    }
    #foredc {
        margin-top: 10px
    }
    #forstatus {
        margin-top: 10px
    }
    #fortglinvoice {
        margin-top: 10px
    }
    #fortglvaluta {
        margin-top: 10px
    }
}

.grid-form [data-row-span]{
    /* border: 1px!important; */
    border-color: #2980b9!important;
}

.grid-form [data-row-span] [data-field-span]{
    /* border: 1px!important; */
    border-color: #2980b9!important;
}

</style>
<div class="row">
    <div class='col-md-12' style='padding:10px'>
    
 <?php



//  echo $today." - ".$jam;

   $iemasterdetail = iemasterdetailpenjualanbarangjasa($action, $master, $ie_master, $ie_detail, "3", "3", $temp_id,"pluspajak");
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

// setTimeout(function() {
//     $("#idpelanggan").select2("open");
//  }, 200);
        
</script>
