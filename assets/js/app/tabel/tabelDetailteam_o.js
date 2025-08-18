var getTabel = function(base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller =  String(Master.controller);
    var status =  String(Master.status);
    console.log("ini statusparent "+status);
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
					targets: [], // your case first column
					className: "text-center"
				},
                {
					targets: [], // your case first column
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
    enableUpload   = "disabled";
    enableDownload = "disabled";
    enableApproved = "disabled";
    enablePreview  = "disabled";
    enableSave     = "disabled";
    enablePost     = "disabled";

    btsendtoboss = "danger";
    btapproveboss = "danger";

    if(yPrint=="Y"){
        enablePreview = "";
    }

    if(yAdd=="Y" && status=="O"){
        enableAdd = "enabled";
        enableUpload = "enabled";
        enableSave = "enabled";
        enablePost = "enabled";
        
    }

    if(yAdd=="Y"){
        enableDownload = "enabled";
    }

    $("#add").append(
        "<div class='btn-group'>"+
            "<button data-toggle='tooltip' title='Tambah' "+enableAdd+" id='addPekerjaan' type='button'  class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i></button>" +
            "<a  data-toggle='tooltip' title='Download Template Excel' "+enableDownloadTemplate+" href='"+href+"'  class='btn btn-success btn-md'><i class='fa fa-download'></i></a>" +
            "<input type='file' style='display:none' data-input='false' data-buttonText='Upload CSV PNS' id='uploadexcel' name='uploadexcel'>"+
            "<button data-toggle='tooltip' title='Upload Data Excel' "+enableUpload+" type='button' id='klikupload' class='btn btn-success btn-md'><i class='fa fa-upload'></i> Upload</button>"+
            "<button data-toggle='tooltip' title='Preview PDF' "+enablePreview+" type='button' id='cetakdata' class='btn btn-success btn-md'><i class='fa fa-print'></i> </button>"+
            "<button data-toggle='tooltip' title='Hapus All Detail' "+enablePreview+" type='button' data-idproyek='"+idproyek+"' id='hapusalldetail' class='btn btn-danger btn-md'><i class='fa fa-trash'></i> </button>"+
            "<button  " + enableSave + " type='submit' id='simpan' data-xray='simpan' class='btn btn-info btn-md'><i class='fa fa-save'></i> Save</button>" +
			"<button  " + enablePost + " type='submit' id='posting' data-xray='posting' class='btn btn-danger btn-md'>Post</button>" +
            // "<input type='file' style='display:none' data-input='false' data-buttonText='Upload CSV PNS' id='uploadexcelAll' name='uploadexcelAll'>"+
            // "<button data-toggle='tooltip' title='Upload ALL Data Excel' "+enableUpload+" type='button' id='klikuploadAll' class='btn btn-success btn-md'><i class='fa fa-upload'></i> Upload</button>"+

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