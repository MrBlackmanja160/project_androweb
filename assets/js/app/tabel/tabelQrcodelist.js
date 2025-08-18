var getTabel = function(base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller =  String(Master.controller);
    
    idTabel = String(Master.idTabel);
    console.log(idTabel);
	if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
		var table = $("#" + idTabel).DataTable({
            dom: yAdd == "Y" ? '<"#add">frtip' : 'frtip' ,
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
         //   "paging": false,
           // select: true,
           'select': {
            'style': 'multi'
           },
			columnDefs: [
                {
                    'targets': 1,
                    'checkboxes': {
                       'selectRow': true
                    }
                 },
				{
					targets: [4], // your case first column
					className: "text-center"
                },
                {
					targets: [0,1], // your case first column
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
    $("#add").append(
        "<button id='cetakqrcode' type='submit' class='btn btn-success btn-md'>Cetak Qr Code</button>"
    );

    $(document).on("submit","#cetakqrcode",function(e){
        e.preventDefault();
        var form = this;

       var rows_selected = table.column(1).checkboxes.selected();

      // Iterate over all selected checkboxes
        $.each(rows_selected, function(index, rowId){
            // Create a hidden element
            $(form).append(
                $('<input>')
                    .attr('type', 'hidden')
                    .attr('name', 'id[]')
                    .val(rowId)
            );
        });


		var datanya = $("#cetakqrcode").serialize();
        console.log(datanya);
        showloading("show");
		$.ajax({
            type: "POST",
            url: base_url + "" + scope + "/Qrcodelist/cetakQrCode/session",
			data: datanya,
			success: function(msg) {
                var link = base_url+ "" + scope + "/Qrcodelist/cetakQrCode/tampil" ;
                // alert(id);
              
                
                $("#bodyM8").html(
                    '<iframe src="' +
                        link +
                        '" frameborder="no" width="100%" height="500"></iframe>'
                );
                $("#modalM8").modal("show");
                showloading("hide");
			}
		});

		return false;

    });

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