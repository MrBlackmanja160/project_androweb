
<?php
$act                   = $this->input->post("action");
$id                    = ($act=="edit")? $this->input->post("id"):"";
$iddetail              = ($act=="edit")? $this->input->post("id"):"";
$master['id_item']     = $id;

$master["act"]         = $act;
$firstcolumn           = $act=="edit" ? "xx" : $items[0]['nm'];
$master['firstcolumn'] = $firstcolumn;
$modal = $master["modal"];

$tabeldet = $master["tabeldet"];
$controller = $master["controller"];

//$showie = iemaster($master,$items,"1","7"); // ie($master,$items);
$showie = iedetail($master,$items,"1","7",$temp_id,"pluspajak"); 
// echo "<input type='hidden' id='harga' value=''\>";
echo $showie;

?>

<script>
$.fn.modal.Constructor.prototype._enforceFocus = function() {};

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
    }elseif($jenis=="selcustomqueryAjax"){

      $query = $i["customquery"];
      $base_kolom = $i["base_kolom"];
      $base_tabel = $i["base_tabel"];
      $source_kolom = $i["source_kolom"];

      $link = base_url()."Tools/getSelectAjax";

      echo "
          $('#$id').select2({
            minimumInputLength: 2,
            allowClear: true,
            cache : true,
            placeholder: 'Pilih $label',
            dropdownParent: $('#modalM7'),
            ajax: {
              dataType: 'json',
              type : 'POST',
              url: '$link',
              data: function(params) {
                return {
                  search: params.term,
                  query : \"$query\",
                  source_kolom : \"$source_kolom\"
                }
              },
              processResults: function (data, page) {
              return {
                results: data
              };
            },
          }
      });
      ";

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

</script>


