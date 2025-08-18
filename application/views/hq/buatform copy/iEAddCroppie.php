
<?php
$act                   = $this->input->post("action");
$id                    = ($act=="edit")? $this->input->post("id"):"";

$master['id_item']     = $id;
$master["act"]         = $act;
$firstcolumn           = $act=="edit" ? "xx" : $items[0]['nm'];
$master['firstcolumn'] = $firstcolumn;
$modal = $master["modal"];
if($act=="add"){
  $master["idparent"]    = $idparent;
}

$master["tabeldet"]    = "t_buatformdetrow";
$master["tabelsimpan"]    = "t_buatformdetrow";
$master["sub"]          = (isset($sub)) ? $sub : "";

//$showie = iemaster($master,$items,"1","7"); // ie($master,$items);
$showie = iedetailform($master,$items,"2","10",$temp_id,"pluspajak","iedetailformcroppie"); 
echo $showie;
?>

<script>
var base_url = "<?php echo base_url(); ?>";

$(document).on("change","#jns",function(e){
    var jenisinput = $(this).val();
    $.ajax({
      url    : base_url + "hq/Buatform/getTypeData",
      type   : "POST",
      data   : {jenisinput:jenisinput},
      success : function(msg){
           
            var typedata = msg.typedata;
            var maxlength = msg.maxlength;
            $('#typedata').val(typedata).trigger('change');
            $("#length").val(maxlength);
            $("#jmlkolom").focus();
      }
    })
})
$(document).on("change","#customquery",function(e){
    var customquery = $(this).val();
    var temp_id = $("#temp_id").val();
    $.ajax({
      url    : base_url + "hq/Buatform/getBaseAndAlias",
      type   : "POST",
      data   : {customquery:customquery,temp_id:temp_id},
      success : function(msg){
           
            var base_kolom = msg.base_kolom;
            var alias = msg.alias;
            $('#base_kolom').val(base_kolom);
            $("#aliastabel").val(alias);
            $("#labeldepan").focus();
      }
    })
})

// $.fn.modal.Constructor.prototype._enforceFocus = function() {};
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


