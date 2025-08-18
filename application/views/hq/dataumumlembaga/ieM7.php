
<?php

$id                    = ($act=="edit")? $this->session->userdata("idperusahaan"):"";
$master['id_item']     = $id;
$master["act"]         = $act;
$firstcolumn           = $act=="edit" ? "xx" : $items[0]['nm'];
$master['firstcolumn'] = $firstcolumn;
$modal = $master["modal"];

// echo "inii act $act";

$showie = iemaster($master,$items,"1","19"); // ie($master,$items);
echo $showie;


