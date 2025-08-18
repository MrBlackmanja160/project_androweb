<link href="<?php echo base_url();?>assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.css" rel="stylesheet" />
<?php
$act                   = $this->input->post("action");
$id                    = ($act=="edit")? $this->input->post("id"):"";
$master['id_item']     = $id;
$master["act"]         = $act;
$firstcolumn           = $act=="edit" ? "xx" : $items[0]['nm'];
$master['firstcolumn'] = $firstcolumn;
$modal = $master["modal"];

$showie = iemaster($master,$items,"3","10"); // ie($master,$items);
echo $showie;

?>
<script>
$.fn.modal.Constructor.prototype._enforceFocus = function() {};
$('.formatmoney').divide({
        delimiter:'.',
        divideThousand:true,
        delimiterRegExp: /[\.\,\s]/g
      });

      $('.datetanggal').datepicker({
        todayHighlight: true,
        autoclose: true,
        format: 'dd/mm/yyyy'
       });

$("#idjenistanaman").on("change",function(e){
  var idjenistanaman = $(this).val();
  $.LoadingOverlay("show");
  $.ajax({
    url  : "<?php echo base_url().'hq/Inputcetakbenih/getVarietas'; ?>",
    type : "POST",
    data : {idjenistanaman:idjenistanaman},
    success : function(msg){
      var source = JSON.parse(msg);
      console.log(source);
      $.LoadingOverlay("hide");
      $('#idvarietas').html('').select2({data: [{id: '', text: ''}]});
      $("#idvarietas").html('').select2({
        data: source,
        dropdownParent: $('#modalM7'),
        allowClear: true
      });
    }
  })
})

 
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
$("#<?php echo $modal; ?>").on("shown.bs.modal", function() {
		setTimeout(function() {
			$("#<?php echo $firstcolumn; ?>").focus();
		}, 200);
	});

  $('.selectpicker').selectpicker();
  $('.selectpicker').on( 'hide.bs.select', function ( ) {
    $(this).trigger("focusout");
  });
  
  
   $("#dividprodusen_ujicoba").css("display","none");
   
  var idbenih = $("#idbenih").val();
  if(idbenih==4 || idbenih==10 || idbenih==11 || idbenih==14){
            $("#dividbenih_ujicoba").css("display","block");
  }
 
    $(document).on("change","#idbenih",function(e){
        var idbenih = $(this).val();
        
        if(idbenih==4 || idbenih==10 || idbenih==11 || idbenih==14){
            $("#dividprodusen_ujicoba").css("display","block");
        }
    })
    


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
    if(charCode==45 || charCode==46){
        allow = "ya";
    }

    if(allow=="tidak"){
      return false;
    }
    return true;
}
</script>


