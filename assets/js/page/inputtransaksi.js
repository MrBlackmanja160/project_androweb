var aGoOnySeven = function(action, unik, base_url) {
	var addbtn = String(Master.addbtn);
	var edtbtn = String(Master.edtbtn);
	var hpsbtn = String(Master.hpsbtn);
	var tbl = String(Master.tbl);
	var controller = String(Master.controller);
	var control2 = String(Master.control2);
	var body = String(Master.body);
	var modal = String(Master.modal);
	var btnSubmitID = String(Master.btnSubmitID);
	var firstcolumn = String(Master.firstcolumn);
	var modal = String(Master.modal);
	var id_form = String(Master.id_form);
	var con_save = String(Master.con_save);
	var judul = String(Master.judul);
	var con_hapus = String(Master.con_hapus);
	var con_detail = String(Master.con_detail);
	var con_det_ajax = String(Master.con_det_ajax);
	var use_map = String(Master.use_map);
	var panelBody = String(Master.panelBody);

	var yAdd = String(Master.yAdd);
	var yEdit = String(Master.yEdit);
	var yDelete = String(Master.yDelete);
	var yPrint = String(Master.yPrint);

	var onIe = false;
	var onData = true;

	
	getdate();

	function getdate(){
		var today = new Date();
		var h = today.getHours();
		var m = today.getMinutes();
		var s = today.getSeconds();

		if(s<10){
			s = "0"+s;
		}
		if (m < 10) {
			m = "0" + m;
		}

	$("#jam").html(h+" : "+m+" : "+s);
	 setTimeout(function(){getdate()}, 500);
	}
	$(".select2").select2();
	$(".phone").mask("999 9999 9999 99");
	$(".number").mask("00000000000000", { reverse: true });
	$(".money").mask("000,000,000,000,000", { reverse: true });
	$(".date").datepicker({
		todayHighlight: true,
		autoclose: true,
		format: "dd/mm/yyyy"
	});
	$(".noenter").keydown(function(e) {
		if (e.keyCode == 13 && !e.shiftKey) {
			return false;
		}
	});
	function isNumber(evt) {
		var theEvent = evt || window.event;

		// Handle paste
		if (theEvent.type === "paste") {
			key = event.clipboardData.getData("text/plain");
		} else {
			// Handle key press
			var key = theEvent.keyCode || theEvent.which;
			key = String.fromCharCode(key);
		}
		var regex = /[0-9]|\./;
		if (!regex.test(key)) {
			theEvent.returnValue = false;
			if (theEvent.preventDefault) theEvent.preventDefault();
		}
	}
	function naikturun(tabindex, aksi) {
		if (aksi == "turun") {
			console.log("enter masuki turun");
			var $next = $("[tabIndex=" + (+tabindex + 1) + "]");
		} else if (aksi == "naik") {
			var $next = $("[tabIndex=" + (+tabindex - 1) + "]");
		}
		
		if (!$next.length) {
			$next = $("[tabIndex=1]");
		}
		$next.first().focus();
	}
	/*
	$(document).on("keypress", ".go", function(e) {

		if (e.which == 13) {
			e.preventDefault();
			var akhir = $(this).data("akhir");
			if (akhir === "T") {
				naikturun(this.tabIndex, "turun");
			} else if (akhir === "Y") {
				$("#" + btnSubmitID).trigger("click");
			}
		}
	});
	*/
	$(document).on("keydown", ".go", function(e) {
		
		if (e.which == 38) {
			naikturun(this.tabIndex, "naik");
		} else if (e.which == 40) {
			naikturun(this.tabIndex, "turun");
		} else if(e.which == 13){
			var akhir = $(this).data("akhir");
			console.log(akhir);
			if(akhir==="T"){
				naikturun(this.tabIndex, "turun");
			}else{
				console.log("gosimpan");
			}
			//console.log("enter masuki");
			
		}
	});

	$(document).on("select2:select",".select2",function(e){
		console.log("masukkah disini gess");
		var tabIndex = $(this).data("urtab");
		naikturun(tabIndex, "turun");
		/*
		var akhir = $(this).data("akhir");
		if (akhir == "T") {
			var tabIndex = $(this).data("urtab");
			naikturun(tabIndex, "turun");
		} else if (akhir == "Y") {
			$("#" + btnSubmitID).trigger("click");
		}
		*/
	});



	$(document)
		.unbind("keypress")
		.bind("keydown", "f1", function(e) {
			e.stopImmediatePropagation();
			if (!onIe) {
				addM7();
				onIe = true;
				onData = false;
			}

			return false;
		});

	$(document)
		.unbind("keypress")
		.bind("keydown", "esc", function(e) {
			e.stopImmediatePropagation();
			if (!onData) {
				backmenu();
			}

			return false;
		});

	$(document)
		.unbind("keypress")
		.bind("keydown", "f2", function(e) {
			e.stopImmediatePropagation();
			if (!onData) {
				//1406
				$("#" + btnSubmitID).trigger("click");
				//$("#"+id_form).submit();
				onIe = false;
				onData = true;
			}

			return false;
		});

	function doc_keyUp(e) {
		// this would test for whichever key is 40 and the ctrl key at the same time
		if (e.altKey && e.keyCode == 65) {
			// call your function to do the thing
			$("#" + addbtn).trigger("click");
		}
	}
	document.addEventListener("keyup", doc_keyUp, false);
	//for more details, visit http://keycode.info/

	if(controller=="Inputsa"){
		$(document).on('change','#idpelanggan',function(e){
			$("#alamatpengirim").html("");
		    $("#notelppengirim").html("");
			var idpelanggan = $(this).val();
			$.ajax({
			   url    : base_url+""+controller+"/getdatapengirim",
			   type   : "POST",
			   data   : {id:idpelanggan},
			   success: function(msg){
				   var alamat = msg.alamat;
				   var notelp = msg.notelp;
				   console.log(notelp);
				   
				   $("#alamatpengirim").html("Almt : <b>"+alamat+"</b>");
				   $("#notelppengirim").html("Telp : <b>"+notelp+"</b>");
			   }

			});
	  });
	}
};

var OnySeven = (function() {
	"use strict";
	return {
		init: function(action, unik, base_url) {
			aGoOnySeven(action, unik, base_url);
		}
	};
})();
