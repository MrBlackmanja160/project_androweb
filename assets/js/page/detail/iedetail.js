//next way -> buat add baris, langsung ke komponen.
//simpan baru..!!
//setelah simpan baru -> update data-id , dll
// semangaat!!!

var GoIESA = function(datarow, dataie, akses, base_url, controller, idparent) {
	var yAdd = akses["yAdd"];
	var yEdit = akses["yEdit"];
	var yDelete = akses["yDelete"];
	var yPrint = akses["yPrint"];
	var nobaris = 0;
	var tabindex = 0;

	var tabel = $(".datatable").DataTable({
		dom: '<"#add">frtp',
		paging: false,
		"searching": false,
		bSort: false
	})
	console.log("ini yadd "+yAdd);
	if(yAdd=="Y"){
	/*	$("#add").append(
			"<button id='addrow' type='button' class='btn btn-primary btn-md'>Tambah</button>"
		);
		*/
	}
	

	var edtdis = yEdit == "T" ? "disabled" : "";
	var simpandis = yAdd == "T" ? "disabled" : "";
	var hpsdis = yDelete == "T" ? "disabled" : "";

	


	$(document).on("click", "#addrow", function(msg) {
		nobaris++;
		var rowdata = [];
		var nokolom = 0;
		//cek berdasarkan dataie
		for (var j = 0; j < dataie.length; j++) {
			nokolom++;
			var hidden = dataie[j]["hidden"];
			var dataiekolom = dataie[j];

			var kirimdata = [];
			//iddata, datakolom, nilaibaris, nobaris, nokolom,action
			kirimdata["iddata"] = "";
			kirimdata["datakolom"] = dataiekolom;
			kirimdata["nilaibaris"] = "";
			kirimdata["nobaris"] = nobaris;
			kirimdata["nokolom"] = nokolom;
			kirimdata["action"] = "add";

			var komponen = convertColumText(kirimdata);

			if (!hidden) {
				//  console.log(komponen);
				rowdata.push(komponen);
			}
		}
		//console.log(rowdata);
		tabel.row.add(rowdata).draw(false);

		var baris = "baris_" + nobaris;
		var iddata = "";

		ubahjadikomponenAddEdit(baris, nobaris, iddata, "add");

		var objkursor = $("#id_"+nobaris+"_2");
		objkursor.focus();
		//id_nobaris_2

		
	});

	loaddata(datarow, dataie);

	function loaddata(datarow, dataie) {
		//skenario
		//1. Jika datarow kosong maka, -> Menampilkan komponen input.(Save/Hapus)
		//2. Jika datarow isi -> Maka menampilkan data dan tombol action (Edit/Save/Hapus)
		//3. Saat Klik Edit -> Maka kolom data berubah menjadi kolom Komponen sehingga bisa diedit.
		//4. Saat Klik Simpan -> Simpan Data -> Hasil -> jika Y -> Komponen berubah menjadi data.
		//   jika T -> Muncul Pesan.

		//  console.log(datarow);
		// console.log(dataie);
		var value;
		var show;

		for (var i = 0; i < datarow.length; i++) {
			var rowdata = [];
			nobaris++;
			var nokolom = 0;
			var iddata = datarow[i]["id"];
			var nilaibaris = datarow[i];

			//perulangan per komponen
			for (var j = 0; j < dataie.length; j++) {
				nokolom++;
				var hidden = dataie[j]["hidden"];
				var dataiekolom = dataie[j];

				var kirimdata = [];
				//iddata, datakolom, nilaibaris, nobaris, nokolom,action
				kirimdata["iddata"] = iddata;
				kirimdata["datakolom"] = dataiekolom;
				kirimdata["nilaibaris"] = nilaibaris;
				kirimdata["nobaris"] = nobaris;
				kirimdata["nokolom"] = nokolom;
				kirimdata["action"] = "edit";

				var komponen = convertColumText(kirimdata);

				if (!hidden) {
					//  console.log(komponen);
					rowdata.push(komponen);
				}
			}
			//console.log(rowdata);
			tabel.row.add(rowdata).draw(false);
		}
		//$('.money').simpleMoneyFormat();
	}

	function convertColumText(kirimdata) {
		//iddata, datakolom, nilaibaris, nobaris, nokolom,action
		var iddata = kirimdata["iddata"];
		var datakolom = kirimdata["datakolom"];
		var nilaibaris = kirimdata["nilaibaris"];
		var nobaris = kirimdata["nobaris"];
		var nokolom = kirimdata["nokolom"];
		var action = kirimdata["action"];

		var kolom = datakolom["kolom"];
		var type = datakolom["type"];
		var unik = datakolom["unik"];
		var required = datakolom["required"];
		var label = datakolom["label"];
		var bariskolom = nobaris + "_" + nokolom;
		
		var maxlength = "";
		var placeholder = "";
		var source = "";
		var idselect = "";
		var alias = "";
		var tabelacuan = "";
		var value = "";
		var width = "";
		var akhir = datakolom["akhir"];

		if (type == "select") {
			alias = action == "edit" ? kolom + "X" : "";
			value = action == "edit" ? nilaibaris[alias] : "";
			idselect = action == "edit" ? nilaibaris[kolom] : "";
			source = JSON.stringify(datakolom["source"]);
			tabelacuan = datakolom["tabelacuan"];
		} else if (type == "money") {
			maxlength = datakolom["maxlength"];
			var X = action == "edit" ? kolom + "X" : "";
			alias = action == "edit" ? nilaibaris[X] : "";
			value = action == "edit" ? nilaibaris[kolom] : "";
			width    = datakolom["width"];
		}else if (type == "text" || type=="number" || type=="textarea") {
			maxlength = datakolom["maxlength"];
			placeholder = datakolom["placeholder"];
			width    = datakolom["width"];
		    value = action == "edit" ? nilaibaris[kolom] : "";
		} else {
			var value = action == "edit" ? nilaibaris[kolom] : "";
		}
		//    console.log(value);
		//type,value,iddata,nobaris,bariskolom,alias,source,unik,kolom,idselect
		arrdiv = [];
		arrdiv["type"] = type;
		arrdiv["value"] = value;
		arrdiv["iddata"] = iddata;
		arrdiv["nobaris"] = nobaris;
		arrdiv["bariskolom"] = bariskolom;
		arrdiv["alias"] = alias;
		arrdiv["source"] = source;
		arrdiv["unik"] = unik;
		arrdiv["kolom"] = kolom;
		arrdiv["idselect"] = idselect;
		arrdiv["tabelacuan"] = tabelacuan;
		arrdiv["required"] = required;
		arrdiv["label"] = label;

		arrdiv["maxlength"] = maxlength;
		arrdiv["placeholder"]= placeholder;
		arrdiv["width"]= width;
		arrdiv["akhir"]=akhir;


		komponen = divkomponen(arrdiv);

		return komponen;
	}

	function divkomponen(arrdiv) {
		var type = arrdiv["type"];
		var value = arrdiv["value"];
		var iddata = arrdiv["iddata"];
		var nobaris = arrdiv["nobaris"];
		var bariskolom = arrdiv["bariskolom"];
		var alias = arrdiv["alias"];
		var source = arrdiv["source"];
		var unik = arrdiv["unik"];
		var kolom = arrdiv["kolom"];
		var idselect = arrdiv["idselect"];
		var tabelacuan = arrdiv["tabelacuan"];
		var required = arrdiv["required"];
		var label = arrdiv["label"];

		var placeholder = arrdiv["placeholder"];
		var maxlength   = arrdiv["maxlength"];
		var width = arrdiv["width"];
		var akhir = arrdiv["akhir"];

		if (type == "button") {
			var content = buttonEditHapus(iddata, nobaris);
			var komponen =
				"<div class='btn-group' id='div" +
				nobaris +
				"' > " +
				content +
				"</div>";
		} else if (type == "money") {
			tabindex++;
			komponen =
				"<div data-akhir='"+akhir+"' data-tabindex='"+tabindex+"' data-maxlength='"+maxlength+"' data-width='"+width+"' data-label='" +
				label +
				"' data-required='" +
				required +
				"' data-unik='" +
				unik +
				"' data-nobaris='" +
				nobaris +
				"' data-kolom='" +
				kolom +
				"' data-bariskolom='" +
				bariskolom +
				"' id='" +
				bariskolom +
				"' data-alias='" +
				alias +
				"' data-value='" +
				value +
				"' data-type='" +
				type +
				"' " +
				"class='baris_" +
				nobaris +
				" money'>" +
				value +
				"</div>";
		} else if (type == "select") {
			tabindex++;
			komponen =
				"<div  data-akhir='"+akhir+"' data-tabindex='"+tabindex+"'  data-label='" +
				label +
				"'  data-required='" +
				required +
				"' data-tabelacuan='" +
				tabelacuan +
				"' data-unik='" +
				unik +
				"' data-nobaris='" +
				nobaris +
				"' data-kolom='" +
				kolom +
				"' data-bariskolom='" +
				bariskolom +
				"' id='" +
				bariskolom +
				"' data-source='" +
				source +
				"' data-idselect='" +
				idselect +
				"' " +
				"data-value='" +
				value +
				"' data-type='" +
				type +
				"' class='baris_" +
				nobaris +
				"'>" +
				value +
				"</div>";
		} else if(type=="text" || type=="number" || type=="textarea"){
			tabindex++;
			komponen =
			"<div data-nobaris='"+nobaris+"' data-akhir='"+akhir+"' data-tabindex='"+tabindex+"' data-width='"+width+"' data-placeholder = '"+placeholder+"' data-maxlength='"+maxlength+"'  data-label='" +label +"'  data-required='" +	required +"' data-unik='" +
			unik +"' data-kolom='" +kolom +"' data-bariskolom='" +bariskolom +"' id='" +
			bariskolom +"' data-value='" +value +"' data-type='" +type +"' class='baris_" +
			nobaris +"'>" +	value +	"</div>";
		} else {
			komponen =
				"<div data-nobaris='"+nobaris+"' data-akhir='"+akhir+"' data-label='" +label +"'  data-required='" +	required +"' data-unik='" +
				unik +"' data-kolom='" +kolom +"' data-bariskolom='" +bariskolom +"' id='" +
				bariskolom +"' data-value='" +value +"' data-type='" +type +"' class='baris_" +
				nobaris +"'>" +	value +	"</div>";
		}

		return komponen;
	}

	function buttonEditHapus(iddata, nobaris) {
		komponen =
			"<button " +
			edtdis +
			" data-id='" +
			iddata +
			"' data-nobaris='" +
			nobaris +
			"'  data-baris='baris_" +
			nobaris +
			"' data-toggle='tooltip' title='Edit' " +
			" class='btn btn-primary btn-md ierowedit'> " +
			"<i class='fa fa-edit fa-md'></i> " +
			"</button> " +
			"<button " +
			hpsdis +
			" data-item='Data' data-id='" +
			iddata +
			"' data-toggle='tooltip' title='Hapus' " +
			"class='btn btn-danger btn-md ierowhapus'> " +
			"<i class='fa fa-trash fa-md'></i> " +
			"</button> ";
		return komponen;
	}

	function buttonBatalSimpan(iddata, nobaris, action) {
		komponen =
			"<button type='button' " +
			" data-id='" +
			iddata +
			"' data-nobaris='" +
			nobaris +
			"'  data-baris='baris_" +
			nobaris +
			"' " +
			"data-toggle='tooltip' title='Batal' class='btn btn-danger btn-md iebatal'> <i class='fa fa-times fa-md'></i> " +
			"</button> " +
			"<button type='button' " +
			simpandis +
			" data-item='Data' data-id='" +
			iddata +
			"' data-nobaris='" +
			nobaris +
			"' " +
			" data-baris='baris_" +
			nobaris +
			"' data-toggle='tooltip' title='Simpan' data-action='" +
			action +
			"' class='btn btn-success btn-md iesimpan' id='simpanbaris_"+nobaris+"'> " +
			"<i class='fa fa-save fa-md'></i> " +
			"</button> ";
		return komponen;
	}

	$(document).on("click", ".ierowhapus", function(e) {
		var id = $(this).data("id");
		e.preventDefault();

		swal({
			title: "Anda Yakin?",
			text: "Hapus Data ?!",
			icon: "warning",
			buttons: true,
			dangerMode: true
		}).then(willDelete => {
			var rowhapus = tabel.row($(this).parents("tr"));
			if (willDelete) {
				$.ajax({
					url: base_url + "" + controller + "/hapusrow",
					data: { id: id, tabel: "m_ongkoskirim" },
					type: "POST",
					success: function(msg) {
						var sukses = msg.Sukses;
						var pesan = msg.Pesan;
						swal("Info", "Hapus Berhasil", "success");
						if (sukses == "Y") {
							rowhapus.remove().draw(false);
						}
					}
				});
			} else {
				swal("Data Anda Aman");
			}
		});
	});

	$(document).on("click", ".iebatal", function(e) {
		console.log("button batal");
		var baris = $(this).data("baris");

		$("." + baris).each(function(i, obj) {
			var bariskolom = $(this).data("bariskolom");
			var value = $(this).data("value");
			var type = $(this).data("type");
			if (type == "money") {
				var value = $(this).data("alias");
			}
			$("#" + bariskolom).html(value);
		});

		var iddata = $(this).data("id");
		var nobaris = $(this).data("nobaris");
		var content = buttonEditHapus(iddata, nobaris);
		$("#div" + nobaris).html(content);

		//kembalikan ke action.
	});

	$(document).on("click", ".iesimpan", function(e) {
		$(this).html("<i class='fas fa-spinner fa-pulse'></i>");
		var baris = $(this).data("baris");
		var nobaris = $(this).data("nobaris");
		var iddata = $(this).data("id");
		var action = $(this).data("action");
		var alldata = [];
		var allupdate = []; //digunakan untuk update data setelah berhasil simpan.
		var lanjut = true;
		var pesan = "";

		$("." + baris).each(function(i, obj) {
			var arrdata = {};
			var arrupdate = {};
			var bariskolom = $(this).data("bariskolom");
			var nilaikolom = $("#id_" + bariskolom).val();
			var kolom = $(this).data("kolom");
			var type = $(this).data("type");
			var unik = $(this).data("unik");
			var required = $(this).data("required");
			var label = $(this).data("label");

			if (required === "Y" && nilaikolom === "") {
				lanjut = false;
				pesan = "Data " + label + " masih kosong";
				return false;
			}

			arrdata["kolom"] = kolom;
			arrdata["nilaikolom"] = nilaikolom;
			arrdata["type"] = type;
			arrdata["unik"] = unik;
			arrdata["label"] = label;
			arrdata["tabelacuan"] = $(this).data("tabelacuan");
			alldata.push(arrdata);

			if (type == "select") {
				arrupdate["idselect"] = nilaikolom;
				arrupdate["value"] = $("#id_" + bariskolom).select2("data")[0]["text"];
			} else if (type == "money") {
				arrupdate["alias"] = nilaikolom;
				arrupdate["value"] = nilaikolom.replace(",", "");
			} else {
				arrupdate["value"] = nilaikolom;
			}
			allupdate.push(arrupdate);
		});

		
		if (lanjut) {
			$.ajax({
				url: base_url + "" + controller + "/simpanrow",
				data: {
					action: action,
					idparent: idparent,
					id: iddata,
					data: alldata,
					tabel: "m_ongkoskirim"
				},
				type: "POST",
				success: function(msg) {
					var sukses = msg.Sukses;
					pesan = msg.Pesan;

					if (sukses == "Y") {
						var x = -1;
						$("." + baris).each(function(i, obj) {
							x++;
							var du = allupdate[x];
							var type = $(this).data("type");
							$(this).data("value", du["value"]);

							if (type == "select") {
								$(this).data("idselect", du["idselect"]);
								$(this).html(du["value"]);
							} else if (type == "money") {
								$(this).data("alias", du["alias"]);
								$(this).html(du["alias"]);
							}
						});
						var content = buttonEditHapus(iddata, nobaris);
						$("#div" + nobaris).html(content);
					} else if (sukses === "T") {
						//jika tidak sukses
						$(".iesimpan").html("<i class='fas fa-save fa-md'></i>");
						console.log("masuk sini");
						swal("Gagal", pesan, "warning");
					}
				}
			});
		} else {
			//fa-save fa-md
			$(".iesimpan").html("<i class='fas fa-save fa-md'></i>");
			swal("Gagal", pesan, "warning");
		}
	});

	$(document).on("click", ".ierowedit", function(e) {
		e.preventDefault();
		var baris = $(this).data("baris");
		var nobaris = $(this).data("nobaris");
		var iddata = $(this).data("id");

		ubahjadikomponenAddEdit(baris, nobaris, iddata, "edit");
	});



	function ubahjadikomponenAddEdit(baris, nobaris, iddata, action) {
		$("." + baris).each(function(i, obj) {
			var type = $(this).data("type");
			var bariskolom = $(this).data("bariskolom");
			var idkomponen = "id_" + bariskolom;

			if (type == "select") {
				var source = $(this).data("source");
				var idselect = $(this).data("idselect");
				var tabindex = $(this).data("tabindex");
				var komponen = selectdata(idkomponen, nobaris, tabindex);
				

				$("#" + bariskolom).html(komponen);
				initializeSelect2($("#" + idkomponen), source);
				$("#" + idkomponen)
					.val(idselect)
					.trigger("change");

				// console.log(bariskolom);
			} else if (type == "money") {
				var value = $(this).data("value");
				var width = $(this).data("width");
				var maxlength = $(this).data("maxlength");
				var tabindex = $(this).data("tabindex");
				var akhir    = $(this).data("akhir");
				var komponen = inputmoney(idkomponen, value, nobaris,width,maxlength,tabindex,akhir);
				$("#" + bariskolom).html(komponen);
				$(".money").mask("000,000,000,000,000", { reverse: true });
				
			} else if (type == "text" || type=="number"){
				var value = $(this).data("value");
				var maxlength = $(this).data("maxlength");
				var placeholder = $(this).data("placeholder");
				var width = $(this).data("width");
				var tabindex = $(this).data("tabindex");
				var akhir    = $(this).data("akhir");
				var komponen = inputtext(idkomponen, value, nobaris,maxlength,placeholder,type,width,tabindex,akhir);
				$("#" + bariskolom).html(komponen);
				if(type=="number"){
					$(".number").mask("00000000000000", { reverse: true });
				}
				
			}
			//	$('.money').simpleMoneyFormat();

			//  converttoEdit(obj);
		});

		//ganti tombol action --> batal dan simpan.
		//nama div id nya = div+nobaris
		//isikan batal dan simpan.
		var btbatalsimpan = buttonBatalSimpan(iddata, nobaris, action);

		$("#div" + nobaris).html(btbatalsimpan);
	}

	function inputmoney(idkomponen, value, nobaris,width,maxlength,tabindex,akhir) {
		return (
			"<input data-akhir='"+akhir+"' tabindex='"+tabindex+"' maxlength="+maxlength+" style='width:"+width+"' type='text' value='" +
			value +
			"' class='form-control go money inputbaris" +
			nobaris +
			"'  id='" +
			idkomponen +
			"' >"
		);
	}
	function inputtext(idkomponen, value, nobaris,maxlength,placeholder,type,width,tabindex,akhir) {
       var number = type=="number" ? "number" :  "";

		return (
			"<input data-akhir='"+akhir+"' tabindex='"+tabindex+"' style='width:"+width+"' "+number+" maxlength="+maxlength+" placeholder='"+placeholder+"' type='text' value='" +
			value +
			"' class='form-control go "+number+" inputbaris" +
			nobaris +
			"'  id='" +
			idkomponen +
			"' >"
		);
	}
	function selectdata(idkomponen, nobaris,tabindex) {
		console.log("select2 tabindex "+tabindex);
		return (
			"<select data-urtab='"+tabindex+"' tabindex='"+tabindex+"' data-dataid=''  id='" +
			idkomponen +
			"' class='select2 go inputbaris" +
			nobaris +
			"' ></select> "
		);
	}

	function initializeSelect2(selectElementObj, tabel) {
		selectElementObj.select2({
			width: "80%",
		//	tags: true,
			data: tabel
		});
	}

	
};

var IESA = (function() {
	"use strict";
	return {
		//main function
		init: function(datarow, dataie, akses, base_url, controller, idparent) {
			GoIESA(datarow, dataie, akses, base_url, controller, idparent);
		}
	};
})();
