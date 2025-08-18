var getTabel = function (base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller = String(Master.controller);
    var awal = "ya";

    idTabel = String(Master.idTabel);

    $("#bulan").datepicker().datepicker("setDate", new Date());

    $(document).ready(function () {
        $('#idsales_asdivisi').select2();
    });
    $(document).on("change", "#idsales_asdivisi", function (e) {
        var idsales_asdivisi = $('#idsales_asdivisi').val();
        gotabel(idsales_asdivisi);
    });

 


    function goExcel() {
        // var idcabang = $("#pilihcabang").val();
        var form = $("#formcinta");
        // 	$("<input />")
        // 	.attr("type", "hidden")
        // 	.attr("name", "idcabang")
        // 	.attr("value", idcabang)
        // 	.appendTo(form);
        var bulan = $("#bulan").val();
        form.attr("action", base_url + scope + "/" + controller + "/printData/" + bulan);
        form.attr("method", "POST");
        form.submit();
    }


    $(document).on("click", "#goexcel", function (e) {
        goExcel();
    });


    function showloading(action) {
        $.LoadingOverlay(action, {
            image: "",
            fontawesome: "fa fa-cog fa-spin"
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