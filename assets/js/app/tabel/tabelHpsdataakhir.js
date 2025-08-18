var getTabel = function(base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller =  String(Master.controller);
    var status =  String(Master.status);
    var yAdd =  String(Master.yAdd);
    var idproyek =  String(Master.idproyek);
    var yEdit =  String(Master.yEdit);
    var yDelete =  String(Master.yDelete);
    var yPrint =  String(Master.yPrint);
    var yApprove =  String(Master.yApprove);
    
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
            pageLength : 500,
            responsive: true,
            autoFill: true,
            colReorder: false,
            keys: false,
            rowReorder: false,
            select: true,
			columnDefs: [
				{
					targets: [2,3,7,8,9], // your case first column
					className: "text-center"
				},
                {
					targets: [4,5,6], // your case first column
					className: "text-right"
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

    var href =  base_url + scope + "/" + controller  + "/downloadTemplate";
    var href2 =  base_url + scope + "/" + controller  + "/downloaddata";
    var href3 =  base_url + scope + "/Ccohps";
    var href4 =  base_url + scope + "/Hpsdata";

    enableAdd = "disabled";
    enableDownloadTemplate = "disabled";
    enableUpload = "disabled";
    enableDownload = "disabled";
    enableApproved = "disabled";
    enablePreview  = "disabled";

    btsendtoboss = "danger";
    btapproveboss = "danger";

    if(yPrint=="Y"){
        enablePreview = "";
    }

    if(status!="O"){
        enableDownloadTemplate = "disabled";
    }

    if(status=="A" && yAdd=="Y"){
        enableAdd = "enabled";
        enableUpload = "enabled";
        enableDownload = "enabled";
        // $enableAdd = "enabled";
    }else if(status=="I" && yAdd=="Y"){
        // enableApproved = "";
        enableAdd = "disabled";
        
    }

    if(status!="O"){
        btsendtoboss = "success";
    }

    if(status=="A"){
        btapproveboss = "info";
    }else if(status=="C"){
        btapproveboss = "success";
    }

    if(status=="I" && yApprove=="Y"){
        enableApproved = "";
    }


    $("#add").append(
        "<div class='btn-group'>"+
            "<button data-toggle='tooltip' title='Tambah SPK CCO' "+enableAdd+" id='addPekerjaan' type='button'  class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i></button>" +
            "<button data-toggle='tooltip' title='Preview PDF' "+enablePreview+" type='button' data-idproyek='"+idproyek+"' id='cetakhps' class='btn btn-success btn-md'><i class='fa fa-print'></i> </button>"+
            "<a "+enableDownload+" href='"+href3+"'  class='btn btn-info btn-md'>CCO</a>" +
            "<a "+enableDownload+" href='"+href4+"'  class='btn btn-info btn-md'>HPS Awal</a>" +
        "</div>"
    );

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