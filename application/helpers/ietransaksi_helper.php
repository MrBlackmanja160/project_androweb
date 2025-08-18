<?php 
function transaksiinfo($m){
    $mnota = "";
    $CI = & get_instance();

        $addon = [];
        $background    = $m["background"];
        $icon          = $m["icon"];
        $items         = $m["items"];
        $typem         = $m["type"];
        $tabel         = $m["tabel"];
        $idreg         = $m["idreg"];
        $temp_id       = $m["temp_id"];
        $kodetransaksi = $m["kodetransaksi"];
        $addon = array("tabel"=>$tabel,"idreg"=>$idreg,"kodetransaksi"=>$kodetransaksi,"typem"=>$typem);
        $action = $CI->session->userdata("action");

        if($typem=="widget"){
            $mnota .= "<div style='z-index:1' class='widget widget-stats $background m-b-10'>
                    <div class='stats-icon stats-icon-lg'><i class='$icon'></i></div>
                    <div class='stats-content'>";
           
            $mnota .= contentItem($items,$addon);        
            $mnota .= "</div>
                      </div>";        
        }elseif($typem=="form"){
            $title      = $m["title"];
            $title      = $m["title"];
            $mnota     .= headform($title);

            $addon["temp_id"]= $temp_id;
            $mnota .= contentItem($items,$addon);

            //detail items
            
            $mnota .= footerform();
        }
    return $mnota;
}
function contentItem($items,$addon){
    $CI = & get_instance();
    $mnota = "";
    $tabindex = 0;
    $tabel = $addon["tabel"];
    $idreg = $addon["idreg"];
    $kodetransaksi = $addon["kodetransaksi"];
    $typem = $addon["typem"];
    $temp_id = $addon["temp_id"];
    $action = $CI->session->userdata("action");

    foreach($items as $is){
        $tabindex++;
        $type = $is["type"];
        $is["tabindex"] = $tabindex;
        $is["tabel"] = $tabel;
        $is["temp_id"] = $temp_id;
        $is["action"] = $action;
        if($typem=="widget"){

             if($type=="text"){
                 $mnota .= textwidget($is);
             }

        }elseif($typem=="form"){
            $label   = $is["label"];
            $type = $is["type"];
            $mnota .= ($type=="temp_id" || $type=="action") ? "" : formheadrow($label);
                
                if($type=="action"){
                    $mnota .=showaction($action);
                }elseif($type=="temp_id"){
                    $mnota .= showtempid($temp_id);
                }elseif($type=="invoice"){
                    $is["kodetransaksi"]=$kodetransaksi;
                    $is["idreg"]=$idreg;
                    $mnota .=showinvoice($is);
                }elseif($type=="selectpicker"){
                    $mnota .= selectpickerform($is);
                }elseif($type=="text"){
                    $mnota .= showinputtext($is,"text");
                }elseif($type=="textarea"){
                  //  print_r($is);
                    $mnota .= showtextarea($is);
                }elseif($type=="number"){
                    $mnota .= showinputtext($is,"number");
                }

            $mnota .= ($type=="temp_id" || $type=="action") ? "" : formfootrow();
        }

    }
    return $mnota;

}
function getTempId($kodetransaksi,$idcabang){
    $CI = & get_instance();
    $dt = $CI->db->query("select $kodetransaksi+1 as hasil from temp_id where idcabang=$idcabang")->row_array();
    $hasil = $dt["hasil"];
    $CI->db->query("update temp_id set $kodetransaksi= $hasil where idcabang=$idcabang");
    return $hasil;
}
function showaction($action){
    return "<input type='hidden' value='$action' id='action' name='action'>";
}
function showtempid($temp_id){
    return "<input type='hidden' value='$temp_id' id='temp_id' name='temp_id'>";
}
function textwidget($is){
    $title   = $is["title"];
    $content = $is["content"];
    return " <div class='stats-title'>$title</div>
                <div class='stats-number' style='font-size:15px' >$content </div>";
}
function selectpickerform($is){
    $mnota   = "";
    $mnota .=selectpickerdata($is);
    $addhtml = isset($is["addhtml"]) ? $is["addhtml"] : "";
    $mnota .= $addhtml; //tambahan html
    return $mnota;

}

function showinputtext($is,$jenis){
   $type   = $is["type"];
   $idname = $is["idname"];
   $maxlength = $is["maxlength"];
   $readonly = $is["readonly"];
   $required = $is["required"];
   $placeholder = $is["placeholder"];
   $tabindex = $is["tabindex"];

   $action = $is["action"];
    $tabel  = $is["tabel"];
    $temp_id = $is["temp_id"];
    $value = getData($action,$temp_id,$tabel,$idname);

    $number = $jenis=="number" ? "number" :  "";



   $mnota = "<input data-akhir='T' maxlength='$maxlength' value='$value' tabindex='$tabindex' $readonly $required type='text' class='form-control go $number' id='$idname' name='$idname' placeholder='$placeholder' >";
   return $mnota;          
}

function showphone($is){
    $type        = $is["type"];
    $idname      = $is["idname"];
    $maxlength   = $is["maxlength"];
    $readonly    = $is["readonly"];
    $required    = $is["required"];
    $placeholder = $is["placeholder"];
    $tabindex    = $is["tabindex"];

    $action      = $is["action"];
    $tabel       = $is["tabel"];
    $temp_id     = $is["temp_id"];
    $value       = getData($action,$temp_id,$tabel,$idname);

    $mnota = "<input data-akhir='T' value='$value' tabindex='$tabindex' $readonly $required type='text' class='form-control go phone' id='$idname' name='$idname' placeholder='$placeholder' >";
    return $mnota;          
 }

function showtextarea($is){
    $type        = $is["type"];
    $idname      = $is["idname"];
    $maxlength   = $is["maxlength"];
    $readonly    = $is["readonly"];
    $required    = $is["required"];
    $placeholder = $is["placeholder"];
    $tabindex    = $is["tabindex"];

    $action      = $is["action"];
    $tabel       = $is["tabel"];
    $temp_id     = $is["temp_id"];
    $value       = getData($action,$temp_id,$tabel,$idname);

    $mnota       = "<textarea data-akhir='T' tabindex='$tabindex' $readonly $required type='text' class='form-control go noenter' id='$idname' name='$idname' placeholder='$placeholder' >$value</textarea>";
    return $mnota;          
 }

function showinvoice($is){
    
    $CI = & get_instance();
    $hasil = "";
    $idname = $is["idname"];
    $action = $is["action"];
    $tabel  = $is["tabel"];
    $temp_id = $is["temp_id"];

    if($action=="edit"){

        $temp_id = $CI->session->temp_id();
        $invoice = "xx";
        $invoice = getData($action,$temp_id,$tabel,$idname);

    }elseif($action=="add"){

        $kodetransaksi = $is["kodetransaksi"];
        $idreg         = $is["idreg"];
        $invoice       = $kodetransaksi."".$idreg." -"; 

    }
    $hasil         = "<label style='margin-top:13px'>$invoice</label>";
    return $hasil;
}

function getData($action,$temp_id,$tabel,$idname){
     $CI = & get_instance();
     if($action=="add"){
        $value = "";
     }elseif($action=="edit"){
        $dt = $CI->db->query("select $idname as kolom from $tabel where temp_id=$temp_id")->row_array();
        $value = $dt["kolom"];
     }

     return $value;
}

function selectpickerdata($is){
    $idname = $is["idname"];
    $data   = $is["data"];
    $placeholder = $is["placeholder"];
    $color = $is["color"];
    $readonly = $is["readonly"];
    $required = $is["required"];
    $mnota = "";

    $action = $is["action"];
    $tabel  = $is["tabel"];
    $temp_id = $is["temp_id"];
    $value = getData($action,$temp_id,$tabel,$idname);

    $mnota .= "<select data-akhir='T' $required $readonly id='$idname' name='$idname' class='form-control selectpicker' data-size='10' data-live-search='true' data-style='$color'>";
                                        $mnota .= "<option value=''>$placeholder</option>";
                                        foreach($data as $dt){
                                                $id   = $dt["id"];
                                                $nama = $dt["nama"];
                                                $selected = ($value==$id) ? "selected" : "";

                                                $mnota .= "<option value='$id' $selected >$nama</option>";
                                        }
                                $mnota .= "</select>";
 return $mnota;
}
function formfootrow(){
    return "</div>
    </div>";
}
function formheadrow($label){
    return "<div class='row' style='line-height:0px;margin-left:5px;margin-right:5px;margin-bottom:5px'>
    <label class='col-md-4 col-form-label'>$label</label>
    <div class='col-md-8' style='line-height:5px'>";
}

function headform($judul){
    $hasil = "<div class='panel panel-inverse'  data-sortable-id='form-plugins-7'>
    <!-- begin panel-heading -->
    <div class='panel-heading ui-sortable-handle'>
        <div class='panel-heading-btn'>
            <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-default' data-click='panel-expand'><i class='fa fa-expand'></i></a>
            <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-success' data-click='panel-reload'><i class='fa fa-redo'></i></a>
            <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-warning' data-click='panel-collapse'><i class='fa fa-minus'></i></a>
            <a href='javascript:;' class='btn btn-xs btn-icon btn-circle btn-danger' data-click='panel-remove'><i class='fa fa-times'></i></a>
        </div>
        <h4 class='panel-title'>$judul</h4>
    </div>
    <!-- end panel-heading -->
    <!-- begin panel-body -->
    <div class='panel-body panel-form '>
    <div class='form-horizontal form-bordered'>";
    return $hasil;
}

function footerform(){
  return "</div>
          </div>
  <!-- end panel-body -->
</div>";
}


function tampilcss($cssjs){
    $hasil = "";
   foreach($cssjs as $css){
    $hasil .= "<link href='".getCSS($css)."' rel='stylesheet' />";   
   }
   return $hasil;
}

function tampiljs($cssjs){
    $hasil = "";
   foreach($cssjs as $js){
    if($js=="datatable"){
     $hasil .=  "<script src='".base_url()."assets/plugins/DataTables/media/js/jquery.dataTables.js'></script>
       <script src='".base_url()."assets/plugins/DataTables/media/js/dataTables.bootstrap.min.js'></script>
       <script src='".base_url()."assets/plugins/DataTables/extensions/Buttons/js/dataTables.buttons.min.js'>
       </script>
       <script src='".base_url()."assets/plugins/DataTables/extensions/Buttons/js/buttons.bootstrap.min.js'>
       </script>
       <script src='".base_url()."assets/plugins/DataTables/extensions/Buttons/js/buttons.flash.min.js'></script>
       <script src='".base_url()."assets/plugins/DataTables/extensions/Buttons/js/jszip.min.js'></script>
       <script src='".base_url()."assets/plugins/DataTables/extensions/Buttons/js/pdfmake.min.js'></script>
       <script src='".base_url()."assets/plugins/DataTables/extensions/Buttons/js/vfs_fonts.min.js'></script>
       <script src='".base_url()."assets/plugins/DataTables/extensions/Buttons/js/buttons.html5.min.js'></script>
       <script src='".base_url()."assets/plugins/DataTables/extensions/Buttons/js/buttons.print.min.js'></script>
       <script src='".base_url()."assets/plugins/DataTables/extensions/Responsive/js/dataTables.responsive.min.js'>
       </script>
       <script src='".base_url()."assets/js/demo/table-manage-buttons.demo.min.js'></script>";
    }else{
        $hasil .= "<script src='".getJS($js)."'></script>";
    }
    
   }
   return $hasil;
}

function getJS($js){
    $hasil = "";
    if($js=="bootstrapselect"){
        $hasil = base_url()."assets/plugins/bootstrap-select/bootstrap-select.min.js";
    }else if($js=="masked"){
        $hasil = base_url()."assets/plugins/masked-input/masked-input.min.js";
    }
    return $hasil;
}

function getCSS($css){
    $hasil = "";
    if($css=="bootstrapselect"){
       $hasil = base_url()."assets/plugins/bootstrap-select/bootstrap-select.min.css";
    }
    return $hasil;
}