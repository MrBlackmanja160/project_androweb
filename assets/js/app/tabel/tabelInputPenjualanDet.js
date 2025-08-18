var getTabel = function(base_url,temp_id) {
    var yAdd             = String(Master.yAdd);
    var scope            = String(Master.scope);
    var controller       = String(Master.controller);
    var yAdd             = String(Master.yAdd);
	var yEdit            = String(Master.yEdit);
	var yDelete          = String(Master.yDelete);
    var yPrint           = String(Master.yPrint);
    var status           = String(Master.status);
    var modal            = String(Master.modal);
    var body             = String(Master.body);
    var statusadddetail  = String(Master.statusadddetail);
    var disablemaster = Master.disablemaster;
    // disableOnLoad(disablemaster);

   
      
      $('body').on('keydown', { keys: 'alt-p' }, event => { 
           $("#addpaket").click();  
      });

      $('body').on('keydown', { keys: 'alt-r' }, event => { 
        $("#addroom").click();  
      });

      $('body').on('keydown', { keys: 'alt-c' }, event => { 
        $("#addcafe").click();  
      });

      $('body').on('keydown', { keys: 'alt-k' }, event => { 
        $("#addkitchen").click();  
      });

      $('body').on('keydown', { keys: 'alt-q' }, event => { 
         setTimeout(function() {
			$("#inputqr").focus();
		}, 100);
      });

     



   
    
   

        var addDis = (yAdd == "Y" && status == "O") ? "" : "disabled";
		var addDetDis = (yAdd == "Y" && statusadddetail == "Y") ? "" : "disabled";
		var editDis = (yEdit == "Y" && status == "O") ? "" : "disabled";
		var deleteDis = (yDelete == "Y" && status == "O") ? "" : "disabled";
        var printDis = yPrint == "Y" ? "" : "disabled";
        var idTabelDet = String(Master.idTabelDet);
        // if (!$.fn.DataTable.isDataTable("#" + idTabelDet)) {
        //     var table = $("#" + idTabelDet).DataTable({
        //         dom: yAdd == "Y" ? '<"#divbuttondetail">frt' : 'frt' ,
        //         "searching": false,
        //         "paging": false,
        //         buttons: [
        //             { extend: 'copy', className: 'btn-sm' },
        //             { extend: 'csv', className: 'btn-sm' },
        //             { extend: 'excel', className: 'btn-sm' },
        //             { extend: 'pdf', className: 'btn-sm' },
        //             { extend: 'print', className: 'btn-sm' }
        //         ],
        //         responsive: true,
        //         autoFill: true,
        //         colReorder: false,
        //         keys: false,
        //         rowReorder: false,
        //         select: true,
        //         columnDefs: [
        //             {
        //                 targets: [4,6], // your case first column
        //                 className: "text-right"
        //             },
        //             {
        //                 targets: [0,1,3,5], // your case first column
        //                 className: "text-center"
        //             }
        //         ],
        //         processing: true, //Feature control the processing indicator.
        //         serverSide: true, //Feature control DataTables' server-side processing mode.
        //         order: [], //Initial no order.
    
        //         // Load data for the table's content from an Ajax source
        //         ajax: {
        //             url: base_url + scope + "/" + controller  +"/ajax_listDet/" +temp_id,
        //             type: "POST",
        //             cache: true
        //         },
        //     });
        // }

      
      
        function showloading(action){
            $.LoadingOverlay(action, {
                image       : "",
                fontawesome : "fa fa-cog fa-spin"
            });
        }
        
        function tampilpesan(text,style){
            swal({
                title: 'Information',
                text: text,
                icon: style
            });
        }

       

}







    var Tabel = function () {
        "use strict";
        return {
            //main function
            init: function (base_url,temp_id) {
                getTabel(base_url,temp_id);
            }
        };
    }();