<?php
$act                   = $this->input->post("action");
$id                    = ($act=="edit")? $this->input->post("id"):"";
$master['id_item']     = $id;
$master["act"]         = $act;
$master["jenisitem"]   = $jenisitem;
$firstcolumn           = $act=="edit" ? "xx" : $items[0]['nm'];
$firstjenis            = $act=="edit" ? "xx" : $items[0]['jns'];
$master['firstcolumn'] = $firstcolumn;
$modal = $master["modal"];

//$showie = iemaster($master,$items,"1","7"); // ie($master,$items);
$showie = iedetailbarangjasa($master,$items,"1","7",$temp_id,"pluspajak"); 
echo "<input type='hidden' id='harga' value=''\>";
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
    if($jenis=="combocustomquery" || $jenis=="combocustomquery"){
      echo "$('#$id').combobox();";
    }
  } 

?>

<?php
  foreach($items as $i){
    $jenis = $i["jns"];
    $label = $i["label"];
    $id    = $i["nm"];
    if($jenis=="select2" || $jenis=="selcustomquery"){
      
      echo "$('#$id').select2({
              placeholder: 'Pilih $label',
              dropdownParent: $('#modalM7'),
              allowClear: true
          });
          
          $('#$id').on('select2:select', function (e) {
              var urtab = $(this).data('urtab');
              var \$next = $('[tabIndex=' + (+urtab + 1) + ']');
              \$next.select();
          });
          
          ";

    }
  } 

?>

<?php
  if($act == "add" && $firstjenis=="selcustomquery"){
      ?>
      $("#<?php echo $modal; ?>").on("shown.bs.modal", function() {
        setTimeout(function() {
          $("#<?php echo $firstcolumn; ?>").select2("open"); 
        }, 200);
      });
      <?php
  } 

?>

<?php
  if($act == "edit" ){
      ?>
      $("#<?php echo $modal; ?>").on("shown.bs.modal", function() {
        setTimeout(function() {
          $("#qty").select(); 
        }, 200);
      });
      <?php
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


