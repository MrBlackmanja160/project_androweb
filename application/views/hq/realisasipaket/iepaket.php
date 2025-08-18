
<?php
$act                   = $this->input->post("action");
$id                    = ($act=="edit")? $this->input->post("id"):"";
$iddetail              = ($act=="edit")? $this->input->post("id"):"";
$master['id_item']     = $id;

$master["act"]         = $act;
$firstcolumn           = $act=="edit" ? "xx" : $items[0]['nm'];
$master['firstcolumn'] = $firstcolumn;
$modal = $master["modal"];

$tabeldet = $master["tabel"];
$controller = $master["controller"];

//$showie = iemaster($master,$items,"1","7"); // ie($master,$items);
$showie = ierealisasi($master,$items,"1","7",$idpaket,"pluspajak"); 
// echo "<input type='hidden' id='harga' value=''\>";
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
    if($jenis=="combocustomquery" || $jenis=="combocustomquery"){
      echo "$('#$id').combobox();";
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

$(document).on("keyup","#volume",function(e){
    hitungTotal();
  })
$(document).on("keyup","#harga",function(e){
   hitungTotal();
})

function hitungTotal(){
  var total = 0;
  var harga = $("#harga").val();
  var volume = $("#volume").val();
  if(harga!="" && volume!=""){
      harga = harga.replace(".","");
      volume = volume.replace(".","");
      total = harga * volume;
      
  }

  $("#total").val(total.toFixed(0));
}


$("#<?php echo $modal; ?>").on("shown.bs.modal", function() {
		setTimeout(function() {
			$("#<?php echo $firstcolumn; ?>").focus();
		}, 200);
	});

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





$(".datetanggal").datepicker({
		todayHighlight: true,
        autoclose: true,
        orientation : "bottom",
		format: "dd/mm/yyyy"
    });






</script>


