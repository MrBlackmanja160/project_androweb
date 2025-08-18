<?php
$idaplikasi = $this->input->post("id");
$dt = $this->db->query("select * from m_otoritasaplikasi where id='$idaplikasi'")->row_array();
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

        <h4 class="panel-title"><?php echo "Akses Menu untuk Aplikasi : " . $dt["aplikasi"]; ?></span></h4>
    </div>
    <!-- end panel-heading -->
    <!-- begin panel-body -->
    <div class="panel-body">
        <?php
        $attr = array('class' => 'form-horizontal', 'id' => "formaksesmenuscope", 'autocomplete' => 'off', 'style' => 'color:black');
        $form_open       = form_open('', $attr);
        echo $form_open;

        ?>
        <!-- begin table-responsive -->
        <input type="hidden" name="idaplikasi" value="<?php echo $idaplikasi ?>">
        <input type="hidden" name="scope" value="<?php echo $akses ?>">
        <div class="table-responsive">
            <table class="table table-striped m-b-0" id="tabelakses">
                <thead>
                    <tr>
                        <td style='text-align:center'>No </td>
                        <?php echo checkitboxlone("checkallotoritas", "t", "All Menu", ""); ?>
                        <!-- <th >Tambah</th>
                        <th >Edit</th>
                        <th >Hapus</th>
                        <th >Cetak</th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php

                    $lev1 = $this->db->query("select * from menu where level=1 and scope='$akses' and isdeleted=0 order by urutlev1 asc")->result_array();
                    $no = 0;
                    foreach ($lev1 as $l) {
                        $no++;
                        $menu = $l["menu"];
                        $idmenu = $l["id"];
                        $urutlev1 = $l["urutlev1"];

                        $d = infomenuakses($idmenu, $idaplikasi);

                        $show = "<tr style='padding:0px'>";
                        $show .= "<td style='text-align:center'>$no</td>";
                        $show .= checkitbox($menu, "akses_" . $idmenu, $d["akses"], "main","0");
                        //    $show .= checkitboxlone("add_".$idmenu,$d["add"]);
                        //    $show .= checkitboxlone("edit_".$idmenu,$d["edit"]);
                        //    $show .= checkitboxlone("delete_".$idmenu,$d["delete"]);
                        //    $show .= checkitboxlone("print_".$idmenu,$d["print"]);
                        $show .= "</tr>";

                        echo $show;
                        $lev2 = $this->db->query("select * from menu where level=2 and parent='$idmenu' and scope='$akses' and isdeleted=0 order by urutlev2 asc")->result_array();
                        foreach ($lev2 as $le) {
                            $menu2 = $le["menu"];
                            $idmenu2 = $le["id"];

                            $de = infomenuakses($idmenu2, $idaplikasi);
                            $show2 = "<tr>";
                            $show2 .= "<td></td>";
                            $show2 .= checkitbox($menu2, "akses_" . $idmenu2, $de["akses"], "sub","30");
                            // $show2 .= checkitboxlone("add_".$idmenu2,$de["add"]);
                            // $show2 .= checkitboxlone("edit_".$idmenu2,$de["edit"]);
                            // $show2 .= checkitboxlone("delete_".$idmenu2,$de["delete"]);
                            // $show2 .= checkitboxlone("print_".$idmenu2,$de["print"]);
                            $show2 .= "</tr>";

                            echo $show2;

                            //start lev3
                            $lev3 = $this->db->query("select * from menu where level=3 and parent='$idmenu2' and scope='$akses' and isdeleted=0 order by urutlev3 asc")->result_array();
                            // if($menu2 == "Coba Level 2"){
                            //     echo $this->db->last_query();
                            // }
                            foreach ($lev3 as $le3) {
                                $menu3 = $le3["menu"];
                                $idmenu3 = $le3["id"];

                                $de = infomenuakses($idmenu3, $idaplikasi);
                                $show3 = "<tr>";
                                $show3 .= "<td></td>";
                                $show3 .= checkitbox($menu3, "akses_" . $idmenu3, $de["akses"], "sub","60");
                                // $show3 .= checkitboxlone("add_".$idmenu3,$de["add"]);
                                // $show3 .= checkitboxlone("edit_".$idmenu3,$de["edit"]);
                                // $show3 .= checkitboxlone("delete_".$idmenu3,$de["delete"]);
                                // $show3 .= checkitboxlone("print_".$idmenu3,$de["print"]);
                                $show3 .= "</tr>";

                                echo $show3;
                            }
                            //end lev3

                        }
                    }
                    ?>

                </tbody>
            </table>
        </div>
        <br>
        <!-- end table-responsive -->
        <button class='pull-right btn btn-primary btn-md' id='simpanaksesmenuscope' type='submit'><i class='ion-arrow-right-b'></i>[F2] Simpan</button>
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