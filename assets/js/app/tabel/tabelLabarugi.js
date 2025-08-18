var getTabel = function(base_url) {
    var yAdd = String(Master.yAdd);
    var scope = String(Master.scope);
    var controller =  String(Master.controller);
    var awal = "ya";

    $("#bulan").datepicker({
		todayHighlight: true,
		autoclose: true,
        format: "yyyy-mm",
        viewMode: "months", 
        orientation : "bottom",
        minViewMode: "months",
        onSelect : function(dateText){

           
        }
    }).on("change", function() {
        var bulan = $("#bulan").val();
        if(awal=="tidak"){
            //labarugi();
        }
        
    });;

    $("#bulan").datepicker().datepicker("setDate", new Date());

    $(document).on("click","#labarugi",function(e){
        e.preventDefault();
        var bulan = $("#bulan").val();
        var lokasi = $("#lokasinya").val();
		
        var link = base_url + "" + scope + "/" + controller + "/labarugi/"+bulan+"/"+lokasi;
		$("#myModalLabel").html("Cetak Laporan Laba Rugi");
		$.LoadingOverlay("show");
		$("#MyModalBody").html(
			'<iframe src="' +link+'" frameborder="no" width="100%" height="500"></iframe>'
		);
		$("#dialog-popup").modal("show");
		$.LoadingOverlay("hide");
    })

    
    

    function labarugi(){
        var bulan = $("#bulan").val();
        var lokasi = $("#lokasinya").val();
		
		var link = base_url + "" + scope + "/" + controller + "/labarugi/"+bulan;
        
		// alert(id);
		$("#myModalLabel").html("Cetak Laporan Laba Rugi");
		$.LoadingOverlay("show");
		$("#MyModalBody").html(
			'<iframe src="' +link+'" frameborder="no" width="100%" height="500"></iframe>'
		);
		$("#dialog-popup").modal("show");
		$.LoadingOverlay("hide");

    }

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