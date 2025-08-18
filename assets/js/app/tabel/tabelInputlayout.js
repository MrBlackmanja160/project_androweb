var getTabel = function(base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller =  String(Master.controller);
    
    idTabel = String(Master.idTabel);
    console.log(idTabel);

    var temp_idlayout = 0;
    loadlayout(temp_idlayout);

    $(document).on("change","#jenislayout",function(e){
        var temp_idlayout = $(this).val();
        loadlayout(temp_idlayout);
    })

    function loadlayout(temp_idlayout){

        if ($.fn.DataTable.isDataTable("#" + idTabel)) {
            $("#" + idTabel).DataTable().destroy();
          }

        idTabel = String(Master.idTabel);
        console.log(idTabel);
        if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
            var table = $("#" + idTabel).DataTable({
                dom: yAdd == "Y" ? '<"#add">Bfrtip' : 'frtip' ,
                paging : false,
                buttons: [
                    { extend: 'copy', className: 'btn-sm' },
                    { extend: 'csv', className: 'btn-sm' },
                    { extend: 'excel', className: 'btn-sm' },
                    { extend: 'excel', className: 'btn-sm',exportOptions:{columns:[0,2,3,4,5,6]} },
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
                        targets: [1,3], // your case first column
                        className: "text-center"
                    },
                    {
                        targets: [4,5], // your case first column
                        className: "text-right"
                    }
                ],
                processing: true, //Feature control the processing indicator.
                serverSide: true, //Feature control DataTables' server-side processing mode.
                order: [], //Initial no order.
    
                // Load data for the table's content from an Ajax source
                ajax: {
                    url: base_url + scope + "/" + controller  +"/ajax_list/"+temp_idlayout,
                    type: "POST",
                    cache: true
                },
            });
        }
               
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