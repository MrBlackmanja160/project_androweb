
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

<?php 
     echo ieItemJsScript($items,$master,$modal,$firstcolumn);
  ?>

 

</script>


