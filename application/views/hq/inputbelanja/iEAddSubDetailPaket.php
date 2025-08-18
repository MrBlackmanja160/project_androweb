
<?php
$act                   = $this->input->post("action");
$id                    = ($act=="edit")? $this->input->post("id"):"";
$master['id_item']     = $id;
$master["act"]         = $act;
$master["form_detail"] = "savesubdetail";
$master["idparent"]    = $this->input->post("idparent");
$firstcolumn           = $act=="edit" ? "xx" : $items[0]['nm']."undefined";
$master['firstcolumn'] = $firstcolumn;
$modal = $master["modal"];

//$showie = iemaster($master,$items,"1","7"); // ie($master,$items);
$showie = iedetail($master,$items,"2","10",$temp_id,"pluspajak"); 
echo $showie;

?>
<script>

$.fn.modal.Constructor.prototype._enforceFocus = function() {};
$('.formatmoney').divide({
        delimiter:'.',
        divideThousand:true,
        delimiterRegExp: /[\.\,\s]/g
  });
<?php
  foreach($items as $i){
    $jenis = $i["jns"];
    $id    = $i["nm"];
    $label    = $i["label"];
    if($jenis=="combocustomquery"){
      echo "$('#$id').combobox();";
      $idnya = $id."undefined";
      echo "$('#$idnya').attr('autocomplete', 'off');";
   }

   if($jenis=="select2" || $jenis=="selcustomquery"){
    echo "$('#$id').select2({
      placeholder: 'Pilih $label',
      dropdownParent: $('#modalM7'),
      allowClear: true
  });";
  }
    
  } 

?>
$("#<?php echo $modal; ?>").on("shown.bs.modal", function() {
		setTimeout(function() {
			$("#<?php echo $firstcolumn; ?>").focus();
		}, 200);
	});

  $('.selectpicker').selectpicker();
  $('.selectpicker').on( 'hide.bs.select', function ( ) {
    $(this).trigger("focusout");
  });

  $(document).on("keyup","#volume",function(e){
    // alert("woy");
    var vol = $(this).val();
    var harga = document.getElementsByName("harga")[0].value;//  $("#harga").val();

    console.log('dari volume - ini harga '+harga+', ini volume '+vol);

    hitungTotalGo(harga,vol);
  })
$(document).on("keyup","#harga",function(e){
   var harga = $(this).val();
  
    var vol = $("#volume").val();
    console.log('dari harga - ini harga '+harga+', ini volume '+vol);;

    hitungTotalGo(harga,vol);
})

function hitungTotalGo(harga,volume){
  var total = 0;

  harga = harga.replace(".","");
  volume = volume.replace(".","");

  

  total = harga * volume;
  
  $("#total").val(total.toFixed(0));


}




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

function hitungTotal(){
  var harga = $("#harga").val();
}
</script>


