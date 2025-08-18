<?php
$idlevel = $this->input->post("id");
$company_id = COMPANY_ID;
$dapp = $this->db->query("select id from m_otoritasaplikasi where aplikasi='$company_id'")->row_array();
$idaplikasi = $dapp["id"];
$dt = $this->db->query("select * from m_level where id='$idlevel'")->row_array();
?>

<style>
    #tabelakses {
        font-size: 12px;
    }

    #tabelakses tr,
    .table td {
        height: 10px;
    }

    #tabelakses>tbody>tr>td,
    #tabelaksestbody>tr>th,
    #tabelaksestfoot>tr>td,
    #tabelaksestfoot>tr>th,
    #tabelaksesthead>tr>td,
    #tabelaksesthead>tr>th {
        padding: 4px;
    }
</style>
<div class="panel panel-<?php echo getPanelColorTheme(); ?>" data-sortable-id="table-basic-8">
    <!-- begin panel-heading -->
    <div class="panel-heading ui-sortable-handle">
        <div class="panel-heading-btn">
            <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
            <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
            <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
            <a id="closeit" href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-dismiss="modal" data-click="panel-remove"><i class="fa fa-times"></i></a>
        </div>
        <?php
        $akses = $this->input->post("akses");
        if ($akses == "hq") {
            $namascope = "HEAD QUARTER";
        } elseif ($akses == "hs") {
            $namascope = "HEAD STORE";
        } elseif ($akses == "store") {
            $namascope = "STORE";
        }

        ?>
        <h4 class="panel-title"><?php echo "Akses Menu ( " . $namascope . " ) untuk Level : " . $dt["level"]; ?></span></h4>
    </div>
    <!-- end panel-heading -->
    <!-- begin panel-body -->
    <div class="panel-body">
        <?php
        $attr = array('class' => 'form-horizontal', 'id' => "formaksesmenu", 'autocomplete' => 'off', 'style' => 'color:black');
        $form_open       = form_open('', $attr);
        echo $form_open;

        ?>
        <!-- begin table-responsive -->
        <input type="hidden" name="idlevel" value="<?php echo $idlevel ?>">
        <input type="hidden" name="scope" value="<?php echo $akses ?>">
        <div class="table-responsive">
            <table class="table table-striped m-b-0" id="tabelakses">
                <thead>
                    <tr>
                        <th>No </th>
                        <?php echo checkitboxlone("checkallotoritas", "t", "All Menu", ""); ?>
                        <?php echo checkitboxlone("checkallotoritasadd", "t", "Add", ""); ?>
                        <?php echo checkitboxlone("checkallotoritasedit", "t", "Edit", ""); ?>
                        <?php echo checkitboxlone("checkallotoritasdelete", "t", "Hapus", ""); ?>
                        <?php echo checkitboxlone("checkallotoritascetak", "t", "Cetak", ""); ?>
                        <?php echo checkitboxlone("checkallotoritasapprove", "t", "Approve", ""); ?>

                    </tr>
                </thead>
                <tbody>
                    <?php

                    $lev1 = $this->db->query("select a.* from menu a 
                                             left join detailaksesmenu b on a.id=b.idmenu 
                                             where 
                                             a.level=1 and 
                                             a.scope='$akses' and 
                                             a.isdeleted=0 and 
                                             b.idaplikasi = '$idaplikasi' and b.akses = 'Y'
                                             order by urutlev1 asc")->result_array();
                    //  echo $this->db->last_query();
                    $no = 0;
                    foreach ($lev1 as $l) {
                        $no++;
                        $menu = $l["menu"];
                        $idmenu = $l["id"];
                        $urutlev1 = $l["urutlev1"];

                        $d = infomenu($idmenu, $idlevel);

                        $show = "<tr style='padding:0px'>";
                        $show .= "<td style='text-align:center'>$no</td>";
                        $show .= checkitbox($menu, "akses_" . $idmenu, $d["akses"], "main","0");
                        $show .= "<td></td>";
                        $show .= "<td></td>";
                        $show .= "<td></td>";
                        $show .= "<td></td>";
                        $show .= "<td></td>";
                        $show .= "</tr>";

                        echo $show;
                        $lev2 = $this->db->query("select a.* from menu a 
                                                 left join detailaksesmenu b on a.id=b.idmenu 
                                                 where a.level=2 and a.parent='$idmenu'
                                                 and a.scope='$akses' and a.isdeleted=0 and 
                                                 b.idaplikasi = '$idaplikasi' and b.akses = 'Y'
                                                 order by a.urutlev2 asc")->result_array();
                        foreach ($lev2 as $le) {
                            $menu2 = $le["menu"];
                            $idmenu2 = $le["id"];

                            $de = infomenu($idmenu2, $idlevel);
                            $show2 = "<tr>";
                            $show2 .= "<td></td>";
                            $show2 .= checkitbox($menu2, "akses_" . $idmenu2, $de["akses"], "sub","30");
                            $show2 .= checkitboxlone("add_" . $idmenu2, $de["add"], "&nbsp", "add_");
                            $show2 .= checkitboxlone("edit_" . $idmenu2, $de["edit"], "&nbsp", "edit_");
                            $show2 .= checkitboxlone("delete_" . $idmenu2, $de["delete"], "&nbsp", "delete_");
                            $show2 .= checkitboxlone("print_" . $idmenu2, $de["print"], "&nbsp", "print_");
                            $show2 .= checkitboxlone("approve_" . $idmenu2, $de["approve"], "&nbsp", "approve_");
                            $show2 .= "</tr>";

                            echo $show2;

                            //start level 3
                            $lev3 = $this->db->query("select a.* from menu a 
                            left join detailaksesmenu b on a.id=b.idmenu 
                            where a.level=3 and a.parent='$idmenu2'
                            and a.scope='$akses' and a.isdeleted=0 and 
                            b.idaplikasi = '$idaplikasi' and b.akses = 'Y'
                            order by a.urutlev3 asc")->result_array();
                            foreach ($lev3 as $le3) {
                                $menu3 = $le3["menu"];
                                $idmenu3 = $le3["id"];

                                $de = infomenu($idmenu3, $idlevel);
                                $show3 = "<tr>";
                                $show3 .= "<td></td>";
                                $show3 .= checkitbox($menu3, "akses_" . $idmenu3, $de["akses"], "sub","60");
                                $show3 .= checkitboxlone("add_" . $idmenu3, $de["add"], "&nbsp", "add_");
                                $show3 .= checkitboxlone("edit_" . $idmenu3, $de["edit"], "&nbsp", "edit_");
                                $show3 .= checkitboxlone("delete_" . $idmenu3, $de["delete"], "&nbsp", "delete_");
                                $show3 .= checkitboxlone("print_" . $idmenu3, $de["print"], "&nbsp", "print_");
                                $show3 .= checkitboxlone("approve_" . $idmenu3, $de["approve"], "&nbsp", "approve_");
                                $show3 .= "</tr>";

                                echo $show3;
                            }
                            //end level 3
                        }
                    }
                    ?>

                </tbody>
            </table>
        </div>
        <br>
        <!-- end table-responsive -->
        <button class='pull-right btn btn-primary btn-md' id='simpanaksesmenu' type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
        <button style='margin-left:20px;margin-right:20px' class='pull-right btn btn-danger btn-md' data-dismiss="modal" type='button'><i class='ion-arrow-right-b'></i>[Esc] Batal</button>
        <?php
        echo  form_close();
        ?>
    </div>
    <!-- end panel-body -->

</div>

<script src="<?php echo base_url(); ?>assets/plugins/highlight/highlight.common.js"></script>
<script src="<?php echo base_url(); ?>assets/js/demo/render.highlight.js"></script>
<script>
    $(document).ready(function() {

        Highlight.init();
    });
</script>