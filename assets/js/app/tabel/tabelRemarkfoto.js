var getTabel = function(base_url) {
    var yAdd = String(Master.yAdd);
    var yAdd       = String(Master.yAdd);
	var yEdit      = String(Master.yEdit);
	var yDelete    = String(Master.yDelete);
    var yPrint     = String(Master.yPrint);
    var aligns_left     =  Master.aligns_left;
    var aligns_center     = Master.aligns_center;
    var aligns_right     = Master.aligns_right;

    console.log("ini left");
    console.log(aligns_left);
    console.log("ini center");
    console.log(aligns_center);
    console.log("ini right");
    console.log(aligns_right);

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
            pageLength : 50,
            responsive: true,
            autoFill: true,
            colReorder: false,
            keys: false,
            rowReorder: false,
           
			columnDefs: [
                {
					targets: aligns_left, // your case first column
					className: "text-left"
				},
                
				{
					targets: aligns_center, // your case first column
					className: "text-center"
				},
                {
					targets: aligns_right, // your case first column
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

        var addDis = (yAdd == "Y" ) ? "" : "disabled";
		var addDetDis = (yAdd == "Y" ) ? "" : "disabled";
		var editDis = (yEdit == "Y" ) ? "" : "disabled";
		var deleteDis = (yDelete == "Y" ) ? "" : "disabled";
		var printDis = yPrint == "Y" ? "" : "disabled";

    $("#add").append(
        "<button " + addDis + " id='addM7' type='button' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i></button>" +
        // "<a " + addDis + " href='"+href+"'  class='btn btn-success btn-md'><i class='fa fa-download'></i> Download Template</a>" +
        // "<input type='file' style='display:none' data-input='false' data-buttonText='Upload CSV PNS' id='uploadexcel' name='uploadexcel'>"+
        // "<button  " + addDis + " type='button' id='klikupload' class='btn btn-warning btn-md'><i class='fa fa-upload'></i> Upload Excel</button>"+
        "<a " + addDis + " href='"+href2+"'  class='btn btn-success btn-md'><i class='fa fa-download'></i> Download Data</a>" 
        // "<button " + printDis + " type='button'  data-xray='simpan' id='printcentang' class='btn btn-danger btn-md'><i class='fa fa-print'></i> Print Selected</button>" 
    );

    $(document).on("click","#printcentang",function(e){
        e.preventDefault();
        $("#formprint").submit();
    });

    $(document).on("submit","#formprint",function(e){
        var form = $("#formprint");
        var rows_selected = table.column(0).checkboxes.selected();
        console.log(rows_selected);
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
 
 
         var datanya = $(form).serialize();
         console.log(datanya);
         
         $.LoadingOverlay("show");
         $.ajax({
             type: "POST",
             url: base_url + scope + "/" + controller  + "/printcentang",
             data: datanya,
             success: function(msg) {
                 var goes = msg.Hasil;

                 var link = base_url + "" + scope + "/Detailpekerjaan/cetakdata/"+goes;
        
                //  $.LoadingOverlay("show");
                 $("#myModalLabel").html("Cetak");
                 $("#MyModalBody").html(
                     '<iframe src="' +
                         link +
                         '" frameborder="no" width="100%" height="500"></iframe>'
                 );
                 $("#dialog-popup").modal("show");
                 $.LoadingOverlay("hide");

                // showloading("hide");
               
             }
         });
 
         return false;
    })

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