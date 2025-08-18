
<?php
$act                   = $this->input->post("action");
$id                    = ($act=="edit")? $this->input->post("id"):"";

$master['id_item']     = $id;
$master["act"]         = $act;
$firstcolumn           = $act=="edit" ? "xx" : $items[0]['nm'];
$master['firstcolumn'] = $firstcolumn;
$modal = $master["modal"];


$master["tabel"]    = "t_inputpricefacingdet";
// $master["tabeldet"]    = "t_buatsketsadetrow";
// $master["tabelsimpan"]    = "t_buatsketsadetrow";
$master["sub"]          = (isset($sub)) ? $sub : "";

//$showie = iemaster($master,$items,"1","7"); // ie($master,$items);
$showie = iedetailSub2($master,$items,1,10); // ie($master,$items);
echo $showie;
?>

<script>
<?php
 $ieItemJsScript = ieItemJsScript($items,$master,$modal,$firstcolumn);
 echo $ieItemJsScript;
?>

</script>


