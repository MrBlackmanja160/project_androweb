var SetMenuBos = function(base_url) {

    $(document).on("click", ".setmenu", function(e) {
        var idmenu = $(this).data("id");
        var level = $(this).data("level");
        var href = $(this).data("href");
        var cfd   = $(this).data("cfd");
    
        $.ajax({
            url: base_url + "Auth/setMenu",
            type: "POST",
            data: { idmenu: idmenu, level: level ,cfd:cfd,action:"add"},
            success: function(msg) {
                location.href = href;
            }
        });
    });

}


var SetMenu = (function() {
	"use strict";
	return {
		//main function
		init: function(base_url) {
			SetMenuBos(base_url);
		}
	};
})();