
<br>
<h1 class="panel-title">Periode <?php echo tglXIndonesia($tglawal)." s/d ".tglXIndonesia($tglakhir); ?></h1>
<br>
<table  class="table table-striped table-bordered table-hover " id="gpunyamantan" style="width:100%">
    <thead>
        <tr>
        <td style="text-align:center">#</td>
        <td>Tanggal</td>
        <td style="text-align:center">Nobukti</td>
        <td style="text-align:center">Akun</td>
        <td style="text-align:center">Cabang</td>
        <td style="text-align:center">Debet</td>
        <td style="text-align:center">Kredit</td>
        <td style="text-align:center">Dibuat</td>
        <td style="text-align:center">Uraian</td>
        </tr>
    </thead>
    <tbody>
     <?php


$show = "";
$no = 0;
$totdb = 0;
$totkr = 0;
foreach ($record->result() as $d) {
    $no++;
   
    $dk = $d->dk;
    if($dk=="1"){
        $debet = $d->nominal;
        $kredit = 0;

        $totdb +=$d->nominal;
    }else{
        $debet = 0;
        $kredit = $d->nominal;

        $totkr += $d->nominal;
    }

   

    $show .= "<tr>";
    $show .= "<td style='text-align:center' >$no</td>";
    $show .= "<td nowrap>".tglXIndonesia($d->tglposting)."</td>";
    $show .= "<td nowrap style='text-align:center'>$d->nobukti</td>";
    $show .= "<td nowrap style='text-align:left'>$d->akunnya</td>";
    $show .= "<td nowrap style='text-align:center'>$d->name</td>";

    $show .= "<td nowrap style='text-align:right'>".number_format($debet,2,",",".")."</td>";
    $show .= "<td nowrap style='text-align:right'>".number_format($kredit,2,",",".")."</td>";


    $show .= "<td nowrap style='text-align:center'>$d->user</td>";
    $show .= "<td nowrap style='text-align:left'>$d->uraian</td>";

    $show .= "</tr>";

}

$saldo = $totdb - $totkr;

/*
$show .=       "<tr>
                    <td colspan='6' style='text-align:right;font-weight:bold'>Total</td>
                    <td style='font-weight:bold;text-align:right'>".number_format($totdb,2,",",".")."</td>
                    <td style='font-weight:bold;text-align:right'>".number_format($totkr,2,",",".")."</td>
                    <td colspan='4' style='text-align:right;font-weight:bold'></td>
                </tr>";
$show .=       "<tr>
                <td colspan='6' style='text-align:right;font-weight:bold'>Saldo</td>
                <td colspan='2' style='font-weight:bold;text-align:right'>".number_format($saldo,2,",",".")."</td>
                <td colspan='4' style='text-align:right;font-weight:bold'></td>
            </tr>";                
            */
                

echo $show;

?>
    </tbody>
    <tfoot>
      <tr>
       <td></td>
       <td></td>
       <td></td>
       <td></td>
       <td></td>
       <td><?php echo "<b>".number_format($totdb,2,",",".")."</b>"; ?></td>
       <td><?php echo "<b>".number_format($totkr,2,",",".")."</b>"; ?></td>
       <td></td>
       <td></td>
      </tr>
    </tfoot>
</table>

<script>
$(".select2").select2();
var tabelbb = "gpunyamantan";
	if (!$.fn.DataTable.isDataTable("#" + tabelbb)) {
		var table = $("#" + tabelbb).DataTable({
			paging: false,
			info: false,
			ordering: false,
			responsive: true,
            dom: 'Bfrt',
            buttons: [
				{ extend: "copy", className: "btn-sm" },
				{ extend: "csv", className: "btn-sm" },
				{ extend: "excel", className: "btn-sm" },
				{ extend: "pdf", className: "btn-sm" },
				{ extend: "print", className: "btn-sm" }
			],
			columnDefs: [
				{
					targets: [5,6], // your case first column
					className: "text-right"
				},
				{
					targets: [4], // your case first column
					className: "text-center"
				}
			],
			// Load data for the table's content from an Ajax source
			
        });
    };
</script>
