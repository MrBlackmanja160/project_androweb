<link href="<?php echo base_url();?>assets/plugins/select2/dist/css/select2.min.css" rel="stylesheet" />
<?php 
//cek Saldo Awal/ A
$idlevel = $this->session->userdata("idlevel");
$iddivisi = $this->session->userdata("iddivisi");
$infodivisi = infodivisi($iddivisiDet);

if($mode=="awal"){
//   echo "ini idlevel $idlevel";
   $akunshow = akunshow($idlevel);
  // print_r($akunshow);
   $idakun   = $akunshow[0]["id"];
}




$divisi = $infodivisi["name"];
// echo "ini idakun $iddivisiDet";


        if($bulan==""){
            $bl = date("m");
            $th = date("Y");
        }else{
            $conv = explode("-",$bulan);
            $th   = $conv[0];
            $bl   = $conv[1];
        }

$tampilkolominfo = $master["tampilkolominfo"];
$tabelinfo = tabelInfoAkun($tampilkolominfo,$idakun,$bl,$th); 
echo $tabelinfo;

$pilihlokasi = getDropdowmLokasi($iddivisiDet);
echo $pilihlokasi;

$show  = infoAkunPusat($idakun,$divisi,$bl,$th,$iddivisiDet);
echo $show;
$tampilkolom = $master["tampilkolom"];
$idtabel     = $master["idTabel"];

$tabel = tabeldetail3($tampilkolom,$idtabel);
echo $tabel;
 // $show   .= tabeldetail3($tampilkolom,$idtabel,$idtotalkredit,$idtotaldebet);
?>

<input type='hidden' value="<?php echo $idakun ?>" id="idakun">
<input type='hidden' value="<?php echo $iddivisiDet ?>" id="iddivisi">

<script src="<?php echo base_url();?>assets/plugins/select2/dist/js/select2.min.js"></script>
<script src="<?php echo base_url();?>assets/js/app/tabel/tabelDetailbukubesarpusat.js?version=<?php echo $versionjs ?>"></script>
<script src="<?php echo base_url();?>assets/plugins/select2/dist/js/select2.full.min.js"></script>
<script src="<?php echo base_url();?>assets/plugins/bootstrap-combobox/js/bootstrap-combobox.js"></script>

<script>
       
        $(document).ready(function() {
            var base_url = "<?php echo base_url(); ?>";
            $('.combobox2').combobox();
            $('.select2').select2({
                allowClear: true
            });

            function showloading(action){
                $.LoadingOverlay(action, {
                    image       : "",
                    fontawesome : "fa fa-cog fa-spin"
                });
            }


                $("#getlokasi").on("change",function(e){
                var iddivisi = $(this).val();
                    if(iddivisi!=""){
                        var bulan = $("#bulan").val();
                        var idakun = $("#getbukubesarpusat").val();
                        if(iddivisi!=""){
                            // alert(idakun+ " "+bulan+" "+iddivisi);
                            loaddetailbukubesarpusat("cari",idakun,bulan,iddivisi);
                        }
                    }
                })

                function loaddetailbukubesarpusat(mode,idakun,bulan,iddivisi){
                    showloading("show");
                $.ajax({
                    url: base_url + "hq/Detailbukubesarpusat/loaddata/"+bulan,
                    cache: false,
                    type: "post",
                    data: { mode: mode, idakun: idakun, bulan:bulan, iddivisi:iddivisi},
                    success: function (msg) { 
                        showloading("hide");
                        $("#infobukubesarpusat").html(msg);

                        if ($.fn.DataTable.isDataTable("#data-table")) {
                        $("#data-table").DataTable().destroy();
                        }

                        console.log(idTabel);
                        if (!$.fn.DataTable.isDataTable("#data-table")) {
                            var table = $("#data-table").DataTable({
                                dom:  'frtip' ,
                                paging : false,
                                buttons: [
                                    { extend: 'copy', className: 'btn-sm' },
                                    { extend: 'csv', className: 'btn-sm' },
                                    { extend: 'excel', className: 'btn-sm' },
                                    { extend: 'excel', className: 'btn-sm',exportOptions:{columns:[0,2,3,4,5,6]} },
                                    { extend: 'pdf', className: 'btn-sm' },
                                    { extend: 'print', className: 'btn-sm' }
                                ],
                                responsive: true,
                                autoFill: true,
                                colReorder: false,
                                keys: false,
                                rowReorder: false,
                                select: true,
                                columnDefs: [
                                    {
                                        targets: [1,3], // your case first column
                                        className: "text-center"
                                    },
                                    {
                                        targets: [4,5], // your case first column
                                        className: "text-right"
                                    }
                                ],
                                processing: true, //Feature control the processing indicator.
                                serverSide: true, //Feature control DataTables' server-side processing mode.
                                order: [], //Initial no order.
                    
                                // Load data for the table's content from an Ajax source
                                ajax: {
                                    url: base_url + "hq/Detailbukubesarpusat/ajax_list/"+idakun+"/"+bulan,
                                    type: "POST",
                                    data :{iddivisi:iddivisi},
                                    cache: true
                                },
                            });

                            showloading("hide");
                        }
                    }})
                }
        });
    </script>
