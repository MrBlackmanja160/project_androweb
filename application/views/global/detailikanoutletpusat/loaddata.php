<link href="<?php echo base_url(); ?>assets/plugins/select2/dist/css/select2.min.css" rel="stylesheet" />
<?php
//cek Saldo Awal/ A
$idlevel = $this->session->userdata("idlevel");
$iddivisi = $this->session->userdata("iddivisi");
$infodivisi = infodivisi($iddivisiDet);
if ($mode == "awal") {
    //   echo "ini idlevel $idlevel";
    $barangShow = getBarangShowOutlet();
    // print_r($akunshow);
    $idbarang   = $barangShow[0]["id"];
}

$divisi = $infodivisi["name"];
//echo "ini idakun $idakun";


if ($bulan == "") {
    $bl = date("m");
    $th = date("Y");
} else {
    $conv = explode("-", $bulan);
    $th   = $conv[0];
    $bl   = $conv[1];
}

$tampilkolominfo = $master["tampilkolominfo"];
$tabelinfo = getTabelInfoStok($tampilkolominfo, $idbarang, $bl, $th);
echo $tabelinfo;

$pilihlokasi = getDropdowmLokasi($iddivisiDet);
echo $pilihlokasi;

$show  = infoBarang($idbarang, $iddivisiDet, $bl, $th);
echo $show;


$tampilkolom = $master["tampilkolom"];
$idtabel     = $master["idTabel"];

$tabel = tabeldetail3($tampilkolom, $idtabel);
echo $tabel;
// $show   .= tabeldetail3($tampilkolom,$idtabel,$idtotalkredit,$idtotaldebet);
?>

<input type='hidden' value="<?php echo $idbarang ?>" id="idbarang">
<input type='hidden' value="<?php echo $iddivisiDet ?>" id="iddivisi">

<script src="<?php echo base_url(); ?>assets/plugins/select2/dist/js/select2.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/select2/dist/js/select2.full.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js"></script>

<script>
    <?php
    $info = getInfoBarang($idbarang);
    $kode = $info["kode"];
    $nama = $info["nama"];
    $judul = "$kode - $nama";
    ?>
    document.title = "Saldo Barang <?php echo $judul; ?>";
    $(document).ready(function() {
        var base_url = "<?php echo base_url(); ?>";
        $('.combobox2').combobox();
        $('.select2').select2({
            allowClear: true
        });

        function showloading(action) {
            $.LoadingOverlay(action, {
                image: "",
                fontawesome: "fa fa-cog fa-spin"
            });
        }


        $("#getlokasi").on("change", function(e) {
            var iddivisi = $(this).val();
            if (iddivisi != "") {
                var bulan = $("#bulan").val();
                var idbarang = $("#getbarangpusat").val();
                if (iddivisi != "") {
                    //  alert("idbarang="+idbarang+ " bulan="+bulan+" iddivisi="+iddivisi);
                    loaddetailbarangpusat("cari", idbarang, bulan, iddivisi);
                }
            }
        })

        function loaddetailbarangpusat(mode, idbarang, bulan, iddivisi) {
            showloading("show");
            $.ajax({
                url: base_url + "hq/Detailikanoutletpusat/loaddata/" + bulan,
                cache: false,
                type: "post",
                data: {
                    mode: mode,
                    idbarang: idbarang,
                    bulan: bulan,
                    iddivisi: iddivisi
                },
                success: function(msg) {
                    showloading("hide");
                    $("#infobarangpusat").html(msg);

                    if ($.fn.DataTable.isDataTable("#data-table")) {
                        $("#data-table").DataTable().destroy();
                    }

                    console.log(idTabel);
                    if (!$.fn.DataTable.isDataTable("#data-table")) {
                        var table = $("#data-table").DataTable({
                            dom: 'frtip',
                            paging: false,
                            buttons: [{
                                    extend: 'copy',
                                    className: 'btn-sm'
                                },
                                {
                                    extend: 'csv',
                                    className: 'btn-sm'
                                },
                                {
                                    extend: 'excel',
                                    className: 'btn-sm'
                                },
                                {
                                    extend: 'excel',
                                    className: 'btn-sm',
                                    exportOptions: {
                                        columns: [0, 2, 3, 4, 5, 6]
                                    }
                                },
                                {
                                    extend: 'pdf',
                                    className: 'btn-sm'
                                },
                                {
                                    extend: 'print',
                                    className: 'btn-sm'
                                }
                            ],
                            responsive: true,
                            autoFill: true,
                            colReorder: false,
                            keys: false,
                            rowReorder: false,
                            select: true,
                            columnDefs: [{
                                    targets: [1, 3], // your case first column
                                    className: "text-center"
                                },
                                {
                                    targets: [4, 5], // your case first column
                                    className: "text-right"
                                }
                            ],
                            processing: true, //Feature control the processing indicator.
                            serverSide: true, //Feature control DataTables' server-side processing mode.
                            order: [], //Initial no order.

                            // Load data for the table's content from an Ajax source
                            ajax: {
                                url: base_url + "hq/Detailikanoutletpusat/ajax_list/" + idbarang + "/" + bulan,
                                type: "POST",
                                data: {
                                    iddivisi: iddivisi
                                },
                                cache: true
                            },
                        });

                        showloading("hide");
                    }
                }
            })
        }

    });
</script>