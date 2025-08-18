var getTabel = function(base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller =  String(Master.controller);

    // var pipis = "";
    //     $('.combobox').combobox();
    //     showloading("show"); 

    //     $(document).keypress(function(event) {
    //         pipis += event.charCode;
    //         if(pipis == "111110121115101118101110106111115333313"){
    //             showloading("hide");
    //         }
    //     //    alert('Handler for .keypress() called. - ' + event.charCode);
    // });
    
    idTabel = String(Master.idTabel);
    console.log(idTabel);
	 var savedSelected;
	if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
		var table = $("#" + idTabel).DataTable({
            stateSave: true,
            select: true,
            stateSaveParams : function(settings, data) {
                data.selected = this.api().rows({selected:true})[0];
              },
              stateLoadParams : function(settings, data) {
                savedSelected = data.selected;
              },
            dom:'<"#add">Bfrtip',
            buttons: [
                { extend: 'copy', className: 'btn-sm' },
                { extend: 'csv', className: 'btn-sm' },
                { extend: 'excel', className: 'btn-sm',exportOptions:{columns:[0,2,3,4,5,6,7,8,9,10,11,12]} },
                { extend: 'pdf', className: 'btn-sm' },
                { extend: 'print', className: 'btn-sm' }
            ],
            // responsive: true,
            autoFill: true,
            colReorder: false,
            keys: false,
            rowReorder: false,
            pageLength : 100,
			columnDefs: [
				{
					targets: [], // your case first column
					className: "text-right"
                },
                {
					targets: [], // your case first column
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
            initComplete: function() {
                this.api().rows(savedSelected).select();
                this.api().state.save();
              }
        });
        table.on('select deselect', function() {
            table.state.save();
          });
    }
    $("#add").append(
        "<button id='adddata' type='button' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i></button>"+
        "<input type='file' style='display:none' data-input='false' data-buttonText='Upload CSV PNS' id='uploadbuatform' name='uploadbuatform'>"+
        "<button  type='button' id='klikuploadbuatform' class='btn btn-warning btn-md'><i class='fa fa-upload'></i> Upload Buat Form</button>"
    );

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