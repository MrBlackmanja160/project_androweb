
<?php
$act                   = $this->input->post("action");
$id                    = ($act=="edit")? $this->input->post("id"):"";
$master['id_item']     = $id;
$master["act"]         = $act;
$firstcolumn           = $act=="edit" ? "xx" : $items[0]['nm'];
$jenisfirst            = $act=="edit" ? "xx" : $items[0]['jns'];
$master['firstcolumn'] = $firstcolumn;
$modal = $master["modal"];
                              //1,7 = artinya 1 kolom di isi 7 baris
                              //2,4 = 2 kolom , 4 baris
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

$('.datetanggal').datepicker({
        todayHighlight: true,
        autoclose: true,
        format: 'dd/mm/yyyy'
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
          });";

    }
  } 

?>

$("#idkelompok").on("change",function(e){
  var idkelompok = $(this).val();
  $.LoadingOverlay("show");
  $.ajax({
    url  : "<?php echo base_url().'hq/Barang/getType'; ?>",
    type : "POST",
    data : {idkelompok:idkelompok},
    success : function(msg){
      $.LoadingOverlay("hide");
      var source = JSON.parse(msg);
      console.log(source);
     // $("#idtype").select2('data', null)
      $('#idtype').html('').select2({data: [{id: '', text: ''}]});

      $("#idtype").html('').select2({
        data: source,
        dropdownParent: $('#modalM7'),
        allowClear: true
      });
     
    }

  })
})


$("#<?php echo $modal; ?>").on("shown.bs.modal", function() {
  var jenisfirst = "<?php echo $jenisfirst; ?>";
  if(jenisfirst!="select2" || jenisfirst!="selcustomquery"){
    setTimeout(function() {
			$("#<?php echo $firstcolumn; ?>").focus();
		}, 200);
  }
		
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


