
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
<?php
 $ieItemJsScript = ieItemJsScript($items,$master,$modal,$firstcolumn);
 echo $ieItemJsScript;
?>

</script>


