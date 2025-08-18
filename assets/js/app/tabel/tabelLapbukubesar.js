var getTabel = function(base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller =  String(Master.controller);
    
    idTabel = String(Master.idTabel);
    console.log(idTabel);
	if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
		var table = $("#" + idTabel).DataTable({
            dom: yAdd == "Y" ? 'Bfrtip' : 'frtip' ,
            "paging" : false,
            buttons: [
                { extend: 'copy', className: 'btn-sm' },
                { extend: 'csv', className: 'btn-sm' },
                { extend: 'excel', className: 'btn-sm' },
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
					targets: [0], // your case first column
					className: "text-right"
                },
                {
					targets: [0,1,8,9,10,11], // your case first column
					className: "text-center"
				}
			],
			processing: true, //Feature control the processing indicator.
			serverSide: true, //Feature control DataTables' server-side processing mode.
			order: [], //Initial no order.

			// Load data for the table's content from an Ajax source
			ajax: {
				url: base_url + scope + "/" + controller  +"/ajax_list",
				type: "POST",
				cache: true
			},
        });
    }

    loaddata();

   
	$(document).on("click", "#gotampil", function(e) {
		loaddata()
	});



	$(document).on("click", "#goexcel", function(e) {
		   var tgl = $('#reportrange').data('daterangepicker').startDate;
			var tgl2 = $('#reportrange').data('daterangepicker').endDate;
			var tglawal = moment(tgl).format('YYYY-MM-DD');
			var tglakhir = moment(tgl2).format('YYYY-MM-DD');
			var idcabang = $("#idcabang").val();
			var idakun   = $("#pilihakun").val();

		var form = $("#formcinta");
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
			.attr("name", "idcabang")
			.attr("value", idcabang)
			.appendTo(form);
			$("<input />")
			.attr("type", "hidden")
			.attr("name", "idakun")
			.attr("value", idakun)
			.appendTo(form);
			

	
		form.attr("action", base_url + "hq/" + controller + "/printData");
		form.attr("method", "POST");
		form.submit();
	});

	function loaddata() {
			$.LoadingOverlay("show");
			var tgl = $('#reportrange').data('daterangepicker').startDate;
			var tgl2 = $('#reportrange').data('daterangepicker').endDate;
			var tglawal = moment(tgl).format('YYYY-MM-DD');
			var tglakhir = moment(tgl2).format('YYYY-MM-DD');
			var idcabang = $("#idcabang").val();
			var idakun   = $("#pilihakun").val();
		
			console.log(tglawal);
			
			$.ajax({
				url: base_url + "hq/" + controller + "/showData",
				type: "POST",
				data: { tglawal:tglawal,tglakhir:tglakhir,idcabang:idcabang,idakun:idakun},
				success: function(msg) {
					$("#isilap").html(msg);
					$.LoadingOverlay("hide");
				
				}
			});
			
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