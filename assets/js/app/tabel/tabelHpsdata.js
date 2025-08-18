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
					targets: [3,4], // your case first column
					className: "text-center"
				},
                {
					targets: [0,5,6,7], // your case first column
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
    var href4 =  base_url + scope + "/Hpsdataakhir";

    enableAdd = "disabled";
    enableDownloadTemplate = "disabled";
    enableUpload = "disabled";
    enableDownload = "disabled";
    enableApproved = "disabled";
    enablePreview  = "disabled";
    enableDelete  = "disabled";

    btsendtoboss = "danger";
    btapproveboss = "danger";

    if(yPrint=="Y"){
        enablePreview = "";
    }

    if(status!="O"){
        enableDownloadTemplate = "disabled";
    }

    if(status=="O" && yAdd=="Y"){
        enableAdd = "enabled";
        enableUpload = "enabled";
        enableDownload = "enabled";
        enableDelete = "enabled";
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
            "<button data-toggle='tooltip' title='Tambah SPK' "+enableAdd+" id='addPekerjaan' type='button'  class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i></button>" +
            "<a  data-toggle='tooltip' title='Download Template Excel' "+enableDownloadTemplate+" href='"+href+"'  class='btn btn-success btn-md'><i class='fa fa-download'></i></a>" +
            "<input type='file' style='display:none' data-input='false' data-buttonText='Upload CSV PNS' id='uploadexcel' name='uploadexcel'>"+
            "<button data-toggle='tooltip' title='Upload Data Excel' "+enableUpload+" type='button' id='klikupload' class='btn btn-success btn-md'><i class='fa fa-upload'></i> Upload</button>"+
            "<button data-toggle='tooltip' title='Hapus Detail' "+enableDelete+" type='button' data-idproyek='"+idproyek+"' id='hapusAllDetailHPS' class='btn btn-danger btn-md'><i class='fa fa-trash'></i> </button>"+
            "<button data-toggle='tooltip' title='Preview PDF' "+enablePreview+" type='button' data-idproyek='"+idproyek+"' id='cetakhps' class='btn btn-success btn-md'><i class='fa fa-print'></i> </button>"+
            "<button data-toggle='tooltip' title='Ajukan' "+enableAdd+" type='button' id='ajukanhps' class='btn btn-"+btsendtoboss+" btn-md'><i class='fa fa-plane'></i> Send To Boss </button>"+
            "<button data-toggle='tooltip' title='Approve By Boss' "+enableApproved+" type='button' id='approvehps' class='btn btn-"+btapproveboss+" btn-md'><i class='fa fa-check'></i> Approve </button>"+
            "<a "+enableDownload+" href='"+href2+"'  class='btn btn-success btn-md'><i class='fa fa-download'></i> Data</a>" +
            "<a "+enableDownload+" href='"+href3+"'  class='btn btn-success btn-md'>Data CCO</a>" +
            "<a "+enableDownload+" href='"+href4+"'  class='btn btn-success btn-md'>HPS Akhir</a>" +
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