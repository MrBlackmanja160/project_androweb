<table id="menuwebsite" class="table table-striped table-bordered" style="width: 100%">
                    <thead>
                        <tr>
                           
                           <td>#</td>
                           <td>Action</td>
                           <td>Menu</td>
                           <td>Level</td>
                           <td>Sub</td>
                           <td>Jenis Halaman</td>
                         </tr>
                    </thead>
                    <tbody >
                    <?php 

$first = $this->db->query("select a.*,b.nama as jenishalaman from menuwebsite a 
                           left join m_jenishalaman b on a.idjenishalaman=b.id
                           where a.level=1 
                           and a.isdeleted=0 order by a.urutlev1 asc");
$show = "";
$no = 0;
foreach($first->result() as $k){
    $id = $k->id;
    $punyaSub = $k->punyaSub;
    $parent = $k->parent;
    $level = $k->level;
    $menuwebsite = $k->menuwebsite;
    $scope = $k->scope;

    if($punyaSub=="Y"){
        $addsub = "<button  data-level='2'  data-idparent='$id' data-toggle='tooltip' title='Add Sub Level 2'
                        class='btn btn-warning btn-xs addmenu'>
                        <i class='fa fa-plus fa-md'></i>
                        </button>";
    }else{
        $addsub="";
    }
    $action = "<div class='btn-group' >
                 <button data-toggle='tooltip' title='Level 1'
                    class='btn btn-danger btn-xs '>
                    LEV 1
                </button>

                <button data-level='1' data-scope='$scope' data-idparent='$parent'  data-id='$id' data-toggle='tooltip' title='Edit'
                class='btn btn-primary btn-xs editmenuwebsite'>
                <i class='fa fa-edit fa-md'></i>
                </button>

                <button   data-id='$id' data-item='$menuwebsite' data-toggle='tooltip' title='Hapus'
                class='btn btn-danger btn-xs hpsmenuwebsite'>
                <i class='fa fa-trash fa-md'></i>
                $addsub
                </button>
            </div>";
    
    $no++;
    
    $level = $k->level;
    $punyaSub = $k->punyaSub;
    $anc = $k->anc;
    $urutlev1 = $k->urutlev1;
    $urutlev2 = $k->urutlev2;
    $urutlev3 = $k->urutlev3;
    $jenishalaman = $k->jenishalaman;

    // "tampilkolom" => array("#","Action" ,"Menu","Level","Sub","Jenis Halaman","UrutLev1","UrutLev2","UrutLev3"),
    $show .= "<tr>
              <td>$no</td>
              <td style='text-align:right'>$action</td>
              <td style='width:300px'>$urutlev1. $menuwebsite</td>
              <td style='text-align:center'>$level</td>
              <td style='text-align:center'>$punyaSub</td>
              <td>$jenishalaman</td>
            
             </tr>";

   if($punyaSub=="Y"){
            $second = $this->db->query("select a.*,b.nama as jenishalaman from menuwebsite a 
                                        left join m_jenishalaman b on a.idjenishalaman=b.id
                                        where a.level=2 
                                        and a.isdeleted=0 and a.parent='$id' and a.isdeleted=0 order by a.urutlev2 asc");

            

            foreach($second->result() as $k2){
                $id2 = $k2->id;
                $punyaSub2 = $k2->punyaSub;
                $parent2 = $k2->parent;
                $level2 = $k2->level;
                $menuwebsite2 = $k2->menuwebsite;

                if($punyaSub2=="Y"){
                    $addsub2 = "<button  data-level='3'  data-idparent='$id2' data-toggle='tooltip' title='Add Sub Level 3'
                                    class='btn btn-warning btn-xs addmenu'>
                                    <i class='fa fa-plus fa-md'></i>
                                    </button>";
                }else{
                    $addsub2="";
                }
                $action2 = "<div class='btn-group' >

                            <div class='btn-group' >
                            <button data-toggle='tooltip' title='Level 1'
                                class='btn btn-warning btn-xs '>
                                LEV 2
                            </button>


                            <button data-level='2'  data-idparent='$parent2'  data-id='$id2' data-toggle='tooltip' title='Edit'
                            class='btn btn-primary btn-xs editmenuwebsite'>
                            <i class='fa fa-edit fa-md'></i>
                            </button>

                            <button   data-id='$id2' data-item='$menuwebsite2' data-toggle='tooltip' title='Hapus'
                            class='btn btn-danger btn-xs hpsmenuwebsite'>
                            <i class='fa fa-trash fa-md'></i>
                            $addsub2
                            </button>
                        </div>";
                
                $no++;
                
                $level2 = $k2->level;
                $urutlev12 = $k2->urutlev1;
                $urutlev22 = $k2->urutlev2;
                $urutlev32 = $k2->urutlev3;
                $jenishalaman2 = $k2->jenishalaman;

                // "tampilkolom" => array("#","Action" ,"Menu","Level","Sub","Jenis Halaman","UrutLev1","UrutLev2","UrutLev3"),
                $show .= "<tr>
                        <td>$no</td>
                        <td  style='text-align:right'>$action2</td>
                        <td> &nbsp&nbsp&nbsp&nbsp$urutlev1.$urutlev22. $menuwebsite2</td>
                        <td style='text-align:center'>$level2</td>
                        <td style='text-align:center'>$punyaSub2</td>
                        <td>$jenishalaman2</td>
                        
                        </tr>";
            }

   }            

}

echo $show;

?>  

                    </tbody>
                </table>

               
