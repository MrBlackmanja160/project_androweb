<div class="row">
    <div class="col-md-12" style="padding:30px">
        <?php

           $master["ubahpassword"] = "Ya";
            
            $ie = iemaster($master, $ie_items, 1, 100);
            echo $ie;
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