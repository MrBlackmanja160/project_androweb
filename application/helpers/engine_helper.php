<?php 

function kosongiTabel($tabel){
    $CI = & get_instance();
    $CI->db->query("truncate $tabel");
    echo "Berhasil Kosongi data $tabel <br>";
}

function getIdMenu($controller,$hs){
    $CI = & get_instance();
    $z  = $CI->db->query("select id from menu where anc='$controller' and scope='$hs' and isdeleted=0")->row_array();
    return $z["id"];
}

function getInfoMenu($idmenu){
    $CI    =  & get_instance();
    $hasil =  $CI->db->query("select a.parent,a.scope,a.controller,
                               a.menu,
                               b.id,
                               b.menu as menuparent
                               from menu a
                               left join menu b
                               on a.parent=b.id
                               where a.id='$idmenu'")->row_array();
    return $hasil;                           
}

function getAkses($idmenu){
    $CI = & get_instance();
    $idlevel = $CI->session->userdata("idlevel");
    $query2  = "select a.add,a.edit,a.delete,a.print from detailakses a 
                   where a.idmenu='$idmenu' and a.idlevel='$idlevel'";
    $akses   = $CI->db->query($query2)->row_array();
    return $akses;
}

?>