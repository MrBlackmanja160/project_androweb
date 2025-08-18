<?php
$act                   = $this->input->post("action");
$id                    = ($act=="edit")? $this->input->post("id"):"";
$master['id_item']     = $id;
$master["act"]         = $act;
$firstcolumn           = $act=="edit" ? "xx" : $items[0]['nm'];
$master['firstcolumn'] = $firstcolumn;
$modal = $master["modal"];

$showie = iemaster($master,$items,"1","7"); // ie($master,$items);
echo $showie;

?>
<script>
$.fn.modal.Constructor.prototype._enforceFocus = function() {};
$('.formatmoney').divide({
        delimiter:'.',
        divideThousand:true,
        delimiterRegExp: /[\.\,\s]/g
      });
   

      $('.datetanggalnext').datepicker({
        todayHighlight: true,
        autoclose: true,
        format: 'dd/mm/yyyy'
        });
        
    // var d = new Date();
    //   blnsekarang = d.getMonth()+1;
    //   bulankemarin = d.getMonth();
    //   day = d.getDate()+1;
    //   year = d.getFullYear();
    // var mulaitanggal = new Date(year+"-"+blnsekarang+"-"+day);
    // console.log(mulaitanggal);
    // $(".datetanggalnext").datepicker().datepicker('setStartDate', mulaitanggal);
 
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
          });";

    }
  } 

?>

$("#idsales_asdivisi").on("change",function(e){
  var idsales = $(this).val();
  $.LoadingOverlay("show");
  $.ajax({
    url  : "<?php echo base_url().'hq/Pjpharian/getKodeSales'; ?>",
    type : "POST",
    data : {idsales:idsales},
    success : function(msg){
      var kodesales = msg.kodesales;
      console.log(kodesales);
      $.LoadingOverlay("hide");
      $('#kodesales').val(kodesales);
    }
  })
});

$("#idtoko").on("change",function(e){
  var idtoko = $(this).val();
  $.LoadingOverlay("show");
  $.ajax({
    url  : "<?php echo base_url().'hq/Pjpharian/getKodeToko'; ?>",
    type : "POST",
    data : {idtoko:idtoko},
    success : function(msg){
      var kodetoko = msg.kodetoko;
      console.log(kodetoko);
      $.LoadingOverlay("hide");
      $('#kodetoko').val(kodetoko);
    }
  })
});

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
</script>


