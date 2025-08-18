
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

  $cropscript = "";

  $crop_ie    = "";
 
  $ix = 0;
  foreach($items as $ik){
  $ix++;
      $jenis = $ik["jns"];
      $label = $ik["label"];
      $id    = $ik["nm"];
    if($jenis=="croppie"){
      echo "//masuk
      ";
        
          $detail = $ik["croppie"];
          $cropscript = cropScript($ik);
          $image_id = $detail["data"]["image_id"];
          $modal_id = $detail["data"]["modal_id"];
          $crop_ie .="
          $(document).on('click','#$image_id',function(e){
             
              $('#$modal_id').modal({
                  backdrop: 'static',
                  keyboard: false  // to prevent closing with Esc button (if you want this too)
                })
          })

         

          $(document).on('shown.bs.modal','#$modal_id',function(e){
             $cropscript
          })
          
          ";
      }
  }

  echo $crop_ie;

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


// getType();
// getBarang();
$(document).on("change","#idkategori",function(e){
  e.preventDefault();
  e.stopImmediatePropagation();
  var idkategori = $(this).val();
  getType(idkategori);
})
$(document).on("change","#idtype",function(e){
  e.preventDefault();
  e.stopImmediatePropagation();
  var idtype = $(this).val();
  var idkategori = $("#idkategori").val();
  getBarang(idtype,idkategori);
})



function getType(idkategori){
 
 if(idkategori!=""){
   $.ajax({
   url  : '<?php echo base_url()."hq/$controller/getType"; ?>',
   type : "POST",
   data : {idkategori:idkategori},
   success : function(msg){
     var source = JSON.parse(msg);
     console.log(source);
    // $("#idtype").select2('data', null)
     $('#idtype').html('').select2({data: [{id: '', text: ''}]});

     $("#idtype").html('').select2({
       data: source,
       dropdownParent: $('#modalM7'),
       allowClear: true
     });

     if(source.length==1){
         var typebaru = source[0].id;
         var idkategori = $("#idkategori").val();
         getBarang(typebaru,idkategori);
     }

    
    
   }

 })
 }
}

function getBarang(idtype,idkategori){
  var idbarang=$("#idbarang").val();
  if(idtype!="" || idbarang!='kosong'){
    $.ajax({
    url  : '<?php echo base_url()."hq/$controller/getBarang"; ?>',
    type : "POST",
    data : {idtype:idtype,idkategori:idkategori},
    success : function(msg){
      var source = JSON.parse(msg);
      console.log(source);
     // $("#idtype").select2('data', null)
      $('#idbarang').html('').select2({data: [{id: '', text: ''}]});

      $("#idbarang").html('').select2({
        data: source,
        dropdownParent: $('#modalM7'),
        allowClear: true
      });

      
     
    }

  })
  }
}

$(document).on("change","#idbarang",function(e){
  e.preventDefault();
  e.stopImmediatePropagation();
  var idkategori = $("#idkategori").val();
  var idbarang   = $(this).val();
  
  if(idbarang!="kosong"){
    $.ajax({
    url  : '<?php echo base_url()."hq/$controller/getHargaJualBarang"; ?>',
    type : "POST",
    data : {idbarang:idbarang,idkategori:idkategori},
    success : function(msg){
      var source = JSON.parse(msg);
      var harga = source.harga;
      console.log(harga);
      $("#harga").val(harga);
     
    }

  })

  }else{
   
    $("#harga").val("Belum diset");
  }

  
})


</script>


