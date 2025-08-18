var getTabel = function(base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller =  String(Master.controller);

        moment.locale('id');
        var start = moment();//moment().subtract(30, 'days');
        var end = moment();
        function cb(start, end) {
          $('#reportrange span').html(start.format('D MMMM, YYYY') + ' - ' + end.format('D MMMM, YYYY'));
          }
        $('#reportrange').daterangepicker({
            startDate: start,
            endDate: end,
            ranges: {
              'Hari Ini': [moment(), moment()],
              'Kemarin': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
              '7 Hari Terakhir': [moment().subtract(6, 'days'), moment()],
              '30 Hari Terakhir': [moment().subtract(29, 'days'), moment()],
               'Bulan ini': [moment().startOf('month'), moment().endOf('month')],
               'Bulan Kemarin': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
           },
               'locale': {
                     'format': 'DD-MM-YYYY',
                     'separator': ' - ',
                     'applyLabel': 'OK',
                     'cancelLabel': 'Batal',
                     'fromLabel': 'Dari',
                     'toLabel': 'Sampai',
                     'customRangeLabel': 'Custom',
                     'daysOfWeek': [
                          'Mg',
                          'Sn',
                          'Sl',
                          'Rb',
                          'Km',
                          'Jm',
                          'Sa'
                     ],
                     'monthNames': [
                          'Januari',
                          'Februari',
                          'Maret',
                          'April',
                          'Mei',
                          'Juni',
                          'Juli',
                          'Augustus',
                          'September',
                          'Oktober',
                          'November',
                          'Desember'
                     ],
                     'firstDay': 1
               }
                 }, cb);
          cb(start, end);

    idTabel = String(Master.idTabel);
    gopreview();
    $(document).ready(function() {
        $('#divisi').select2();
    });
    $(document).on("change", "#divisi", function(e) {
		var divisi = $('#divisi').val();
        gopreview(divisi);
	});
    $(document).on("click","#gocek",function(e){
        var divisi = $('#divisi').val();
        if (divisi != "ALL"){
        gopreview(divisi);
        }else{
        gopreview("ALL");
        }
        
    })

    function gopreview(divisi){
        var tgl=$('#reportrange').data('daterangepicker').startDate;
        var tgl2=$('#reportrange').data('daterangepicker').endDate;
        var tglawal=moment(tgl).format('YYYY-MM-DD');
        var tglakhir=moment(tgl2).format('YYYY-MM-DD');

        if ($.fn.DataTable.isDataTable("#" + idTabel)) {
            $("#" + idTabel).DataTable().destroy();
        }


	if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
		var table = $("#" + idTabel).DataTable({
            "paging": false,
            dom: yAdd == "Y" ? '<"#add">Bfrtip' : 'frtip' ,
            buttons: [
                { extend: 'copy', className: 'btn-sm' },
                { extend: 'csv', className: 'btn-sm' },
                { extend: 'excel', className: 'btn-sm' },
                { extend: 'pdf', className: 'btn-sm' },
                { extend: 'print', className: 'btn-sm' }
            ],
            // responsive: true,
            autoFill: true,
            colReorder: false,
            keys: false,
            rowReorder: false,
            select: true,
			columnDefs: [
				{
					targets: [0], // your case first column
					className: "text-right"
                },
                {
					targets: [1], // your case first column
					className: "text-center"
				},
                 {
                    render: function (data, type, full, meta) {
                        return "<div class=' width-200'>" + data + "</div>";
                    },
                    targets: 4
                },
			],
			processing: true, //Feature control the processing indicator.
			serverSide: true, //Feature control DataTables' server-side processing mode.
			order: [], //Initial no order.

			// Load data for the table's content from an Ajax source
			ajax: {
				url: base_url + scope + "/" + controller  +"/ajax_list",
                type: "POST",
                data:{tglawal:tglawal,tglakhir:tglakhir,divisi:divisi},
                cache: true,
                
            },
            "initComplete":function(settings,json){
                /*
                 "tunai" => $tunai,
                "kredit" => $kredit,
                "edc" => $edc,
                "dp" => $dp,
                "totalpenjualan" => $totalpenjualan,
                "ppnpenjualan" => $ppnpenjualan,
                "ongkoskirim" => $ongkoskirim,
                "ongkospotong" => $ongkospotong,
                "grandakhir" => $grandakhir,
                */

                var tunai = json.tunai;
                var kredit = json.kredit;
                var edc = json.edc;
                var dp = json.dp;
                var totalpenjualan = json.totalpenjualan;
                var ppnpenjualan = json.ppnpenjualan;
                var ongkoskirim = json.ongkoskirim;
                var ongkospotong = json.ongkospotong;
                var grandakhir = json.grandakhir;
                
                $("#totalpenjualan").html(totalpenjualan);
                $("#tunai").html("T : &nbsp&nbsp&nbsp&nbsp<b>"+tunai+"</b>");
                $("#kredit").html("K : &nbsp&nbsp&nbsp&nbsp<b>"+kredit+"</b>");
                $("#edc").html("E : &nbsp&nbsp&nbsp&nbsp<b>"+edc+"</b>");
            }
        });
    }
    }

   

    $(document).on("click", "#goexcel", function(e) {
		goExcel();
	});


    function goExcel(){
		 var form = $("#formcinta");
		 var tgl=$('#reportrange').data('daterangepicker').startDate;
        var tgl2=$('#reportrange').data('daterangepicker').endDate;
        var tglawal=moment(tgl).format('YYYY-MM-DD');
        var tglakhir=moment(tgl2).format('YYYY-MM-DD');
        var divisi= $('#divisi').val();

        	$("<input />")
			.attr("type", "hidden")
			.attr("name", "tglawal")
			.attr("value", tglawal)
            .appendTo(form);
            
            $("<input />")
			.attr("type", "hidden")
			.attr("name", "tglakhir")
			.attr("value", tglakhir)
        	.appendTo(form);

            $("<input />")
			.attr("type", "hidden")
			.attr("name", "divisi")
			.attr("value", divisi)
        	.appendTo(form);

        var bulan = $("#bulan").val();
		form.attr("action", base_url + scope + "/" + controller+ "/printData");
		form.attr("method", "POST");
		form.submit();
	}
    
    
    

    function showloading(action){
        $.LoadingOverlay(action, {
            image       : "",
            fontawesome : "fa fa-cog fa-spin"
        });
    }

  


}



    var Tabel = function () {
        "use strict";
        return {
            //main function
            init: function (base_url) {
                getTabel(base_url);
            }
        };
    }();