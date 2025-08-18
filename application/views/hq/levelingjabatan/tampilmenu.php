<?php

$first = $this->db->query("select a.*,b.icon as ikon,c.aplikasi from menu a 
                           left join icons b on a.icon = b.id
                           left join jenisaplikasi c on a.idkategoriaplikasi=c.id
                           where a.level=1 and a.scope='$scope' 
                           and a.isdeleted=0 order by a.urutlev1 asc");
$show = "";
$no = 0;
$scope = "hq";
foreach ($first->result() as $k) {
    $id = $k->id;
    $punyaSub = $k->punyaSub;
    $parent = $k->parent;
    $level = $k->level;
    $menu = $k->menu;

    $punyaSub = $k->punyaSub;
    $anc = $k->anc;
    $icon = "fa " . $k->ikon;
    $urutlev1 = $k->urutlev1;
    $urutlev2 = $k->urutlev2;
    $urutlev3 = $k->urutlev3;
    $aplikasi = $k->aplikasi;


    if ($punyaSub == "Y") {
        $addsub = "<button  data-level='2' data-urutlev1='$urutlev1' data-urutlev2='$urutlev2' data-urutlev3='$urutlev3'  data-urutparent='$urutlev1'  data-idparent='$id' data-scope='$scope' data-toggle='tooltip' title='Add Sub'
                        class='btn btn-warning btn-xs addmenu'>
                        <i class='fa fa-plus fa-md'></i> Lv 2
                        </button>";
    } else {
        $addsub = "";
    }

    $action = "<div class='btn-group' >
                <button data-level='$level' data-urutlev1='$urutlev1' data-urutlev2='$urutlev2' data-urutlev3='$urutlev3'  data-urutparent='$urutlev1' data-scope='$scope' data-idparent='$parent'  data-id='$id' data-toggle='tooltip' title='Edit'
                class='btn btn-primary btn-xs editmenu' data-scope='$scope'>
                <i class='fa fa-edit fa-md'></i>
                </button>

                <button   data-id='$id' data-item='$menu' data-toggle='tooltip' title='Hapus'
                class='btn btn-danger btn-xs hpsmenu'>
                <i class='fa fa-trash fa-md'></i>
                $addsub
                </button>
            </div>";

    $no++;

    

    $show .= "<tr>
              <td>$no</td>
              <td>$action</td>
              <td style='width:200px'><b>$menu</b></td>
              <td style='text-align:center'>$level</td>
              <td style='text-align:center'>$punyaSub</td>
              <td>$anc</td>
              <td style='text-align:left;width:200px'><i class='$icon fa-2x'></i>&nbsp;&nbsp&nbsp;&nbsp $k->ikon</td>
              <td>$urutlev1</td>
              <td>$urutlev2</td>
              <td>$urutlev3</td>
             </tr>";

    if ($punyaSub == "Y") {
        $second = $this->db->query("select a.*,b.icon as ikon,c.aplikasi
                                  from menu a 
                                  left join icons b on a.icon = b.id
                                  left join jenisaplikasi c on a.idkategoriaplikasi=c.id
                                  where a.level=2 and a.scope='$scope' and a.parent='$id' and a.isdeleted=0 order by a.urutlev2 asc");

        foreach ($second->result() as $k2) {
            $id2 = $k2->id;
            $level2 = $k2->level;
            $parent2 = $k2->parent;
            $menu2 = $k2->menu;
            $punyaSub2 = $k2->punyaSub;

            $anc2 = $k2->anc;
            $icon2 = "fa " . $k2->ikon;
            $urutlev12 = $k2->urutlev1;
            $urutlev22 = $k2->urutlev2;
            $urutlev32 = $k2->urutlev3;
            $aplikasi = $k2->aplikasi;


            if ($punyaSub2 == "Y") {
                $addsub2 = "<button  data-level='3' data-urutlev1='$urutlev12' data-urutlev2='$urutlev22' data-urutlev3='$urutlev32'  data-urutparent='$urutlev22'  data-idparent='$id2' data-scope='$scope' data-toggle='tooltip' title='Add Sub'
                            class='btn btn-success btn-xs addmenu'>
                            <i class='fa fa-plus fa-md'></i> Lv 3
                            </button>";
            } else {
                $addsub2 = "";
            }


            $action2 = "<div class='btn-group' style='margin-left:25px' >
                    <button data-scope='$scope' data-urutlev1='$urutlev12' data-urutlev2='$urutlev22' data-urutlev3='$urutlev32'  data-urutparent='$urutlev22' data-level='$level2' data-idparent='$parent2'  data-id='$id2' data-toggle='tooltip' title='Edit'
                    class='btn btn-primary btn-xs editmenu'>
                    <i class='fa fa-edit fa-md'></i>
                    </button>


                    <button   data-id='$id2' data-item='$menu2' data-toggle='tooltip' title='Hapus'
                    class='btn btn-danger btn-xs hpsmenu'>
                    <i class='fa fa-trash fa-md'></i>
                    </button>

                    $addsub2
                </div>";

            $no++;

            

            $show .= "<tr>
                  <td>$no</td>
                  <td>$action2</td>
                  <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;$menu2</td>
                  <td style='text-align:center'>$level2</td>
                  <td style='text-align:center'>$punyaSub2</td>
                  <td>$anc2</td>
                  <td style='text-align:center'></td>
                  <td style='text-align:center'>$urutlev12</td>
                  <td style='text-align:center'>$urutlev22</td>
                  <td style='text-align:center'>$urutlev32</td>
                 </tr>";

            if ($punyaSub2 == "Y") {

                $three = $this->db->query("select a.*,b.icon as ikon,c.aplikasi
                                        from menu a 
                                        left join icons b on a.icon = b.id
                                        left join jenisaplikasi c on a.idkategoriaplikasi=c.id
                                        where a.level=3 and a.scope='$scope' and a.parent='$id2' and a.isdeleted=0 order by a.urutlev3 asc");

                foreach ($three->result() as $k3) {
                    $id3 = $k3->id;
                    $level3 = $k3->level;
                    $parent3 = $k3->parent;
                    $menu3 = $k3->menu;
                    $anc3 = $k3->anc;

                    $punyaSub3 = $k3->punyaSub;
                    $urutlev13 = $k3->urutlev1;
                    $urutlev23 = $k3->urutlev2;
                    $urutlev33 = $k3->urutlev3;
                    $aplikasi  = $k3->aplikasi;

                    $action3 = "<div class='btn-group' style='margin-left:50px' >
                                <button data-scope='$scope'  data-urutlev1='$urutlev13' data-urutlev2='$urutlev23' data-urutlev3='$urutlev33'  data-level='$level3' data-idparent='$parent3' 
                                  data-id='$id3' data-toggle='tooltip' title='Edit'
                                  class='btn btn-primary btn-xs editmenu'>
                                  <i class='fa fa-edit fa-md'></i>
                                </button>

                                <button   data-id='$id3' data-item='$menu3' data-toggle='tooltip' title='Hapus'
                                    class='btn btn-danger btn-xs hpsmenu'>
                                    <i class='fa fa-trash fa-md'></i>
                                </button>
                                </div>";

                    $show .= "<tr>
                                <td>$no</td>
                                <td>$action3</td>
                                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;$menu3</td>
                                <td style='text-align:center'>$level3</td>
                                <td style='text-align:center'>$punyaSub3</td>
                                <td>$anc3</td>
                                <td style='text-align:center'></td>
                                <td style='text-align:center'>$urutlev12</td>
                                <td style='text-align:center'>$urutlev22</td>
                                <td style='text-align:center'>$urutlev32</td>
                             </tr>";
                }
            }
        }
    }
}

echo $show;
