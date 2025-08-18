var getTabel = function(base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller =  String(Master.controller);
    var rightkolom =  Master.rightkolom;
    console.log(rightkolom);
    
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
            pageLength : 1000,
            responsive: true,
            autoFill: true,
            colReorder: false,
            keys: false,
            rowReorder: false,
            select: true,
			columnDefs: [
				{
					targets: rightkolom, // your case first column
					className: "text-center"
                },
                {
					targets: [0,4], // your case first column
					className: "text-center"
				},
                // {
				// 	targets: [9,10,11,12,13,14,15,16], // your case first column
				// 	className: "text-right"
				// }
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
    
    var href =  base_url + scope + "/" + controller  + "/downloadTemplate";
    var href2 =  base_url + scope + "/" + controller  + "/downloaddata";
    
    // $("#add").append(
    //     "<button id='addM7' type='button' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i></button>" +
    //     "<a  href='"+href+"'  class='btn btn-success btn-md'><i class='fa fa-download'></i> Download Template</a>" +
    //     "<input type='file' style='display:none' data-input='false' data-buttonText='Upload CSV PNS' id='uploadexcel' name='uploadexcel'>"+
    //     "<button  type='button' id='klikupload' class='btn btn-warning btn-md'><i class='fa fa-upload'></i> Upload Excel</button>"
       
    // );

    /*
     "<input type='file' style='display:none' data-input='false' data-buttonText='Upload CSV PNS' id='uploadkategori' name='uploadkategori'>"+
        "<button  type='button' id='klikuploadkategori' class='btn btn-warning btn-md'><i class='fa fa-upload'></i> Upload</button>"

    */

    function showloading(action){
        $.LoadingOverlay(action, {
            image       : "",
            fontawesome : "fa fa-cog fa-spin"
        });
    }

    $(document).on("click", "#goexcel", function(e) {
		goExcel();
	});

    function goExcel(){
		var  iddivisi = $("#divisi").val();
		 var form = $("#formcinta");
			$("<input />")
			.attr("type", "hidden")
			.attr("name", "iddivisi")
			.attr("value", iddivisi)
        	.appendTo(form);

        // var bulan = $("#bulan").val();
		form.attr("action", base_url + scope + "/" + controller+ "/printData/");
		form.attr("method", "POST");
		form.submit();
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