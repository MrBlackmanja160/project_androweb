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

$showie = iemastermenuwebsite($master,$items,"1","18"); // ie($master,$items);
echo $showie;

?>
<script>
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


