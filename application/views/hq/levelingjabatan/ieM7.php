<?php
$act                   = $this->input->post("action");
$id                    = ($act=="edit")? $this->input->post("id"):"";
$master['id_item']     = $id;
$master["act"]         = $act;
$firstcolumn           = $act=="edit" ? "xx" : $items[0]['nm'];
$master['firstcolumn'] = $firstcolumn;
$modal = $master["modal"];
$master["scope"]       = $scope;

// if($act=="add"){
//    array_pop($items);
// }

$level    = $this->input->post("level");
$urutlev1 = $this->input->post("urutlev1");
$urutlev2 = $this->input->post("urutlev2");
$urutlev3 = $this->input->post("urutlev3");

if($level=="2"){
    $urutlev1 = $this->input->post("parent");
}

$showie = iemastermenu($master,$items,"2","8"); // ie($master,$items);
echo $showie;

?>
<script>

<?php
   if($act=="add"){
    if($level=="1"){
      $c = $this->db->query("select * from menu where level=1 and isdeleted=0")->num_rows();
      $urutlev1 = $c + 1;
    ?>
    var urutlev1 = "<?php echo $urutlev1; ?>";
    $("#urutlev1").val(urutlev1);
    $("#urutlev2").val("0");
    $("#urutlev3").val("0");
  <?php

   }elseif($level=="2"){
        $parent = $this->input->post("parent");
        $c = $this->db->query("select * from menu where level=2 and parent='$parent' and isdeleted=0")->num_rows();
        $urutlev2 = $c + 1;
      ?>
      var urutlev1 = "<?php echo $this->input->post('urutlev1'); ?>";
      var urutlev2 = "<?php echo $urutlev2 ?>";
      $("#urutlev1").val(urutlev1);
      $("#urutlev2").val(urutlev2);
      $("#urutlev3").val("0");
    <?php

     }elseif($level=="3"){
      $parent = $this->input->post("parent");
      $c = $this->db->query("select * from menu where level=3 and parent='$parent' and isdeleted=0")->num_rows();
      $urutlev3 = $c + 1;
      ?>
      var urutlev1 = "<?php echo $this->input->post('urutlev1'); ?>";
      var urutlev2 = "<?php echo $this->input->post('urutlev2'); ?>";
      var urutlev3 = "<?php echo $urutlev3 ?>";
      $("#urutlev1").val(urutlev1);
      $("#urutlev2").val(urutlev2);
      $("#urutlev3").val(urutlev3);
    <?php

     }
   }

?>

$.fn.modal.Constructor.prototype._enforceFocus = function() {};
$('.formatmoney').divide({
        delimiter:'.',
        divideThousand:true,
        delimiterRegExp: /[\.\,\s]/g
      });
  $('.select2').select2({
              dropdownParent: $('#modalM7'),
              allowClear: true
          });


$("#icon").select2({
    dropdownParent: $('#modalM7'),
    templateResult: formatState,
    templateSelection: formatState
});

function formatState (opt) {
  

    var optimage = $(opt.element).attr('data-image'); 
    console.log(optimage)
    var $opt = $(
           "<span><i class='"+optimage+"'></i> " + opt.text + "</span>"
        );
        return $opt;
};


  $('.selectpicker').selectpicker();
  $('.selectpicker').on( 'hide.bs.select', function ( ) {
    $(this).trigger("focusout");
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


