var getTabel = function(base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller =  String(Master.controller);
    
    idTabel = String(Master.idTabel);

    function gotabel(filter) {
        $.LoadingOverlay("show");
        if ($.fn.DataTable.isDataTable("#" + idTabel)) {
            $("#" + idTabel).DataTable().destroy();
        }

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
                responsive: false,
                autoFill: true,
                colReorder: false,
                keys: false,
                rowReorder: false,
                select: true,
                columnDefs: [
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
                    cache: true,
                    data: filter,
                },
                "initComplete": function (settings, json) {
                    $.LoadingOverlay("hide");
                    // call your function here
                }
            });
        }

        var href =  base_url + scope + "/" + controller  + "/downloadTemplate";

        $("#add").append(
            "<div class='btn-group'>" +
            "<button id='addM7' type='button' class='btn btn-success btn-md'><i class='fa fa-plus-circle'></i></button>"+
            "<a  href='"+href+"'  class='btn btn-success btn-md'><i class='fa fa-download'></i> Download Template</a>" +
            "<input type='file' style='display:none' data-input='false' data-buttonText='Upload Jadwal Toko' id='uploadexcel' name='uploadexcel'>"+
            "<button  type='button' id='klikupload' class='btn btn-warning btn-md'><i class='fa fa-upload'></i> Upload Excel</button>" +
            "</div>"
        );
    }
   

    function showloading(action) {
        $.LoadingOverlay(action, {
            image: "",
            fontawesome: "fa fa-cog fa-spin"
        });
    }


    // let dateInitialized = false;
   
    let FilterBulan = $("#bulan");
    let FilterTanggal = $("#tgljadwal");
    let FilterSales = $("#sales");


   
    FilterBulan.datepicker({
        todayHighlight: true,
        autoclose: true,
        format: "mm-yyyy",
        viewMode: "months", 
        minViewMode: "months",
    }).on("change", function (e) {
        filter();
    });;

    $(".month").datepicker().datepicker("setDate", new Date());

    $("#tgljadwal").on("change",function(e){
        filter();
    });

    $("#sales").on("change",function(e){
        filter();
    })

    // FilterTanggal.select2({
    //     ajax: {
    //         method: "POST",
    //         url: base_url + scope + "/" + controller + "/getRegional",
    //         dataType: "json",
    //         delay: 250,
    //         data: function (params) {
    //             var query = {
    //                 q: params.term,
    //                 datefrom: FilterDateFrom.val(),
    //                 dateto: FilterDateTo.val(),
    //             }

    //             return query;
    //         }
    //     },
    //     placeholder: "Cari Regional",
    //     allowClear: true
    // }).change(function () {
    //     // OpsiTampil = "team";
    //     // FilterArea.empty();
    //     // FilterTeamLeader.empty();
    //     // FilterSales.empty();
    //     filter();
    // });

    filter();
    function filter() {
        // alert("masuk sini");
        let filter = {
            bulan: $("#bulan").val(),
            tanggal: FilterTanggal.val(),
            idsales: FilterSales.val(),
           
        };

        console.log(filter);
        gotabel(filter);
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