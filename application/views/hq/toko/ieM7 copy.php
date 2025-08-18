
<?php
$act                   = $this->input->post("action");
$id                    = ($act=="edit")? $this->input->post("id"):"";
$master['id_item']     = $id;
$master["act"]         = $act;
$firstcolumn           = $act=="edit" ? "xx" : $items[0]['nm'];
$master['firstcolumn'] = $firstcolumn;
$modal = $master["modal"];

$showie = iemaster($master,$items,$master["jmlkolom"],$master["jmlbaris"]); // ie($master,$items);
echo $showie;

?>
<script>
$.fn.modal.Constructor.prototype._enforceFocus = function() {};
$('.formatmoney').divide({
        delimiter:'.',
        divideThousand:true,
        delimiterRegExp: /[\.\,\s]/g
      });


      $("#idkelurahan").select2({
        ajax: {
            url: "<?php echo base_url()."Tools/getSelectAjax"; ?>",
            dataType: 'json',
            delay: 250,
        },
        placeholder: 'Cari kabupaten',
        allowClear: true,
        dropdownParent: $('#modalM7'),
    });
 
<?php




  foreach($items as $i){
    $jenis = $i["jns"];
    $label = $i["label"];
    $id    = $i["nm"];
    $idparentcustomquery    = $i["idparentcustomquery"];
    $kolom_tabelparent    = $i["kolom_tabelparent"];
    $customquery    = $i["customquery"];
    // echo $customquery;
  
    if($jenis=="select2" || $jenis=="selcustomquery"){
      
      echo "$('#$id').select2({
              placeholder: 'Pilih $label',
              dropdownParent: $('#modalM7'),
              allowClear: true
          });
          ";

    }elseif($jenis=="croppie"){
      $detail = $i["croppie"];
      $cropscript = cropScript($i);
      $image_id = $detail["data"]["image_id"];
      $modal_id = $detail["data"]["modal_id"];
      echo "
      $(document).on('click','#$image_id',function(e){
          // alert('$image_id');
          $('#$modal_id').modal({
              backdrop: 'static',
              keyboard: false  // to prevent closing with Esc button (if you want this too)
            })
      })

    

      $(document).on('shown.bs.modal','#$modal_id',function(e){
        
        $cropscript
      })
      
      ";
}elseif($jenis=="selcustomqueryAjax"){

    $query = $i["customquery"];
    $base_kolom = $i["base_kolom"];
    $base_tabel = $i["base_tabel"];
    $source_kolom = $i["source_kolom"];

    $link = base_url()."Tools/getSelectAjax";

  echo "  $('#$id').select2({
      ajax: {
          url: '$link',
          dataType: 'json',
          delay: 250,
          data: function(params){
            var query = {
              q: params.term,
              source_kol: '$source_kol',
              query : \"$query\"
          }

          // Query parameters will be ?search=[term]&type=public
          return query;
          }
      },
      placeholder: 'Cari $label',
      allowClear: true,
      dropdownParent: $('#modalM7'),
  });";

  /*
  $("#filter-kelurahan").select2({
    ajax: {
        url: controllerURL + "/searchKelurahan",
        dataType: 'json',
        delay: 250,
        data: function (params) {
            var query = {
                q: params.term,
                idkecamatan: $("#filter-kecamatan").val() ? $("#filter-kecamatan").val() : "0"
            }

            // Query parameters will be ?search=[term]&type=public
            return query;
        }
    },
    placeholder: 'Cari kelurahan',
    allowClear: true
});

  */




//     echo "
//     $('#$id').select2({
//       // minimumInputLength: 2,
//       allowClear: true,
//       // cache : true,
//       placeholder: 'Pilih $label',
//       dropdownParent: $('#modalM7'),
//       ajax: {
//          dataType: 'json',
//          type : 'POST',
//          url: '$link',
//          delay : 250,
//          data: {query:\"$query\",source_kolom:\"$source_kolom\"}
         
//      }
//  });
//  ";
//     echo "
//     $('#$id').select2({
//       minimumInputLength: 2,
//       allowClear: true,
//       // cache : true,
//       placeholder: 'Pilih $label',
//       dropdownParent: $('#modalM7'),
//       ajax: {
//          dataType: 'json',
//          type : 'POST',
//          url: '$link',
//          delay : 250,
//          data: function(params) {
//            return {
//              search: params.term,
//              query : \"$query\",
//              source_kolom : \"$source_kolom\"
//            }
//          },
//          processResults: function (data, page) {
//          return {
//            results: data
//          };
//        },
//      }
//  });
//  ";

  }

    if($idparentcustomquery!="" && $idparentcustomquery!="0" && $jenis=="selcustomquery"){
        $onc = $this->db->query("select * from t_buatformdetrow where temp_id=$temp_id_tabel and id=$idparentcustomquery")->row_array();
        // print_r($onc);
        $nmparent = $onc["nm"];
        $base_tabel = $onc["base_tabel"];
        // $customquery = $onc["customquery"];
        $link = base_url().$master["scope"]."/".$master["controller"]."/getSubData";
        //url  : '<?php echo base_url().'hq/Inputcetakbenih/getVarietas';

        echo "$('#$nmparent').on('change',function(e){
              var iditem = $(this).val();
              $.LoadingOverlay('show');
              $.ajax({
                url  : '$link',
                type : 'POST',
                data : {iditem:iditem,customquery:'$customquery',kolom_tabelparent:'$kolom_tabelparent'},
                success : function(msg){
                  var source = JSON.parse(msg);
                  console.log(source);
                  $.LoadingOverlay('hide');
                  $('#$id').html('').select2({data: [{id: '', text: ''}]});
                  $('#$id').html('').select2({
                    data: source,
                    dropdownParent: $('#modalM7'),
                    allowClear: true
                  });
                }
              })
            })
            ";
    }
  } 

?>

$(".datetanggal").datepicker({
		todayHighlight: true,
        autoclose: true,
        orientation : "bottom",
		format: "dd/mm/yyyy"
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


