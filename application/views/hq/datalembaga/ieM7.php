
<?php
$act                   = $this->input->post("action");
$id                    = ($act=="edit")? $this->input->post("id"):"";
$master['id_item']     = $id;
$master["act"]         = $act;
$firstcolumn           = $act=="edit" ? "xx" : $items[0]['nm'];
$master['firstcolumn'] = $firstcolumn;
$modal = $master["modal"];

$showie = iemaster($master,$items,"1","20"); // ie($master,$items);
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
  
  $('body').on('shown.bs.modal', "#<?php echo $modal; ?>", function() {
      $(this).find('.select2').each(function() {
        $(this).select2({ dropdownParent: $("#<?php echo $modal; ?>") });
      });
});


  $('.selectpicker').selectpicker();
  $('.selectpicker').on( 'hide.bs.select', function ( ) {
    $(this).trigger("focusout");
  });

  $("#idkecamatan").on("change",function(e){
        var idkecamatan = $(this).val();
        $.LoadingOverlay("show");
        var base_url = "<?php echo base_url() ?>";
        $.ajax({
          url  : base_url+'hq/Inputrental/getKelurahan',
          type : "POST",
          data : {idkecamatan:idkecamatan},
          success : function(msg){
            $.LoadingOverlay("hide");
            var source = JSON.parse(msg);
            console.log(source);
           // $("#idtype").select2('data', null)
            $('#idkelurahan').html('').select2({data: [{id: '', text: ''}]});
      
            $("#idkelurahan").html('').select2({
              data: source,
              dropdownParent: $("#modalM7") ,
              
              // allowClear: true
            });

           

            $('#modalM7').on('scroll', function (event) {
                $(this).find(".select2").each(function () {
                  $(this).select2({ dropdownParent: $("#modalM7") });
                });
              });
           
          }
      
        })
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

    if(allow=="tidak"){
      return false;
    }
    return true;
}
</script>


