<?php 
 $idlevel = $this->input->post("id");
 $dt = $this->db->query("select * from m_level where id='$idlevel'")->row_array();

?>
<style>
#tabelakses {
  font-size: 12px;
}

#tabelakses tr,.table td {
   height: 10px;
}

#tabelakses>tbody>tr>td, #tabelaksestbody>tr>th, #tabelaksestfoot>tr>td, #tabelaksestfoot>tr>th, #tabelaksesthead>tr>td, #tabelaksesthead>tr>th
{
  padding:4px; 
}
</style>
<div class="panel panel-<?php echo getPanelColorTheme(); ?>" data-sortable-id="table-basic-8">
    <!-- begin panel-heading -->
    <div class="panel-heading ui-sortable-handle">
        <div class="panel-heading-btn">
            <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i
                    class="fa fa-expand"></i></a>
            <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i
                    class="fa fa-redo"></i></a>
            <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i
                    class="fa fa-minus"></i></a>
            <a id="closeit" href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-dismiss="modal" data-click="panel-remove"><i
                    class="fa fa-times"></i></a>
        </div>
        
        <h4 class="panel-title"><?php echo "Akses Buku Besar ".$rc['noakun']; ?></span></h4>
    </div>
    <!-- end panel-heading -->
    <!-- begin panel-body -->
    <div class="panel-body">
    <?php 
     $attr = array('class'=>'form-horizontal','id'=>"formdisableaksesbb",'autocomplete'=>'off','style'=>'color:black');					 
     $form_open       = form_open('',$attr);
     echo $form_open;
    
    ?>
        <!-- begin table-responsive -->
        <input type="hidden" name="idlevel" value="<?php echo $idlevel ?>" >
        <input type="hidden" name="idakun" value="<?php echo $idakun ?>" >
        <input type="hidden" name="namaakun" value="<?php echo $rc['noakun']; ?>" >
        
        <div class="table-responsive">
            <table class="table table-striped m-b-0" id="tabelakses">
                <thead>
                    <tr>
                        <th >No </th>
                        <th >Level</th>
                        <th >Disable View</th>
                    </tr>
                </thead>
                <tbody>
                <?php 

                $dtlevel = $this->db->query("select * from m_level where isdeleted=0")->result_array();

                $no = 0;
                foreach($dtlevel as $d){
                    $no++;
                    $namalevel = $d["level"];
                    $idlevel = $d["id"];
                    $show = "<tr style='padding:0px'>";
                    $show .= "<td style='text-align:center'>$no</td>";
                    $show .= "<td style='text-align:left'>$namalevel</td>";

                    $d = infodisaksesbb($idakun,$idlevel);


                    $show .= checkitbox("","aksesbb_".$idlevel,$d["centang"],"main");

                    $show .= "</tr>";

                    echo $show;

                }
                /*
                  
                   $lev1 = $this->db->query("select * from menu where level=1 and scope='$akses' and isdeleted=0 order by urutlev1 asc")->result_array();
                   $no = 0;
                   foreach($lev1 as $l){
                       $no++;
                       $menu = $l["menu"];
                       $idmenu = $l["id"];
                       $urutlev1 = $l["urutlev1"];

                       $d = infomenu($idmenu,$idlevel);
                           
                       $show = "<tr style='padding:0px'>";
                       $show .= "<td style='text-align:center'>$no</td>";
                       $show .= checkitbox($menu,"akses_".$idmenu,$d["akses"],"main");
                       $show .= checkitboxlone("add_".$idmenu,$d["add"]);
                       $show .= checkitboxlone("edit_".$idmenu,$d["edit"]);
                       $show .= checkitboxlone("delete_".$idmenu,$d["delete"]);
                       $show .= checkitboxlone("print_".$idmenu,$d["print"]);
                       $show .= "</tr>";

                       echo $show;
                       $lev2 = $this->db->query("select * from menu where level=2 and parent='$idmenu' and scope='$akses' and isdeleted=0 order by urutlev2 asc")->result_array();
                         foreach($lev2 as $le){
                            $menu2 = $le["menu"];
                            $idmenu2 = $le["id"];

                            $de = infomenu($idmenu2,$idlevel);
                            $show2 = "<tr>";
                            $show2 .= "<td></td>";
                            $show2 .= checkitbox($menu2,"akses_".$idmenu2,$de["akses"],"sub");
                            $show2 .= checkitboxlone("add_".$idmenu2,$de["add"]);
                            $show2 .= checkitboxlone("edit_".$idmenu2,$de["edit"]);
                            $show2 .= checkitboxlone("delete_".$idmenu2,$de["delete"]);
                            $show2 .= checkitboxlone("print_".$idmenu2,$de["print"]);
                            $show2 .= "</tr>";

                            echo $show2;

                         }

                       
                   }
                   */
                ?>

                </tbody>
            </table>
        </div>
        <br>
        <!-- end table-responsive -->
        <button class='pull-right btn btn-primary btn-md' id='simpanaksesmenu'  type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
        <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md' data-dismiss="modal"  type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>
        <?php 
         echo  form_close();
        ?>
    </div>
    <!-- end panel-body -->
    
</div>

<script src="<?php echo base_url();?>assets/plugins/highlight/highlight.common.js"></script>
<script src="<?php echo base_url();?>assets/js/demo/render.highlight.js"></script>
<script>
		$(document).ready(function() {
			
			Highlight.init();
		});
	</script>