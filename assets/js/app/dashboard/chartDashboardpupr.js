var getDashboard = function(base_url) {
    $('#searchunit').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#listunit li').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
        });
    
        $('#searchprogram').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#listbidang li').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
        });
    
        $('#searchkegiatan').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#listkegiatan li').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
        });
    
   
    
      $(document).on("click",".godashboard",function(e){
        showloading("show");
        var id = $(this).data("id");
        var group = $(this).data("group");
        $.ajax({
          type: "POST",
          url: base_url + "hq/Dashboarddpupr/createChart",
          data: {id:id,group:group},
          success: function(msg) {
              $("#createchart").html(msg);
          }
        });

      })
       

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

    var Dashboard = function () {
        "use strict";
        return {
            //main function
            init: function (base_url) {
                getDashboard(base_url);
            }
        };
    }();