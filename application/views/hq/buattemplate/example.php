<?php 

$temp_idtemplate = getTemplate();
$layout = $this->db->query("select * from t_buattemplatedet where temp_id=$temp_idtemplate and isdeleted=0 order by urut asc")->result_array();
$content = "";
foreach($layout as $c){
    $idkomponen = $c["id"];
    $source_code = $c["sourcecode"].".sevensmarts";
    $content .= file_get_contents("sevencode/$source_code");
}

$getContent = getContent($content);
echo html_entity_decode($getContent);
?>