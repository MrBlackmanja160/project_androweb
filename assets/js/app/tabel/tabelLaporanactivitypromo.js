var getTabel = function (base_url) {
  var yAdd = String(Master.yAdd);
  var scope = String(Master.scope);
  var controller = String(Master.controller);
  var awal = "ya";

  idTabel = String(Master.idTabel);

  $("#bulan").datepicker().datepicker("setDate", new Date());

  $(document).ready(function () {
    $("#idsales_asdivisi").select2();
  });
  $(document).on("change", "#idsales_asdivisi", function (e) {
    var idsales_asdivisi = $("#idsales_asdivisi").val();
    gotabel(idsales_asdivisi);
  });

  // $(document).on("click", "#labarugi", function() {
  //     awal = "tidak";
  //     labarugi();
  // });

  $(document).ready(function () {
    FilterRing.on("click", function() {
      if(this.checked) {
        FilterRing.val("Y");
        filter();
      } else {
        FilterRing.val("");
        filter();
      }
    });
  });

  function gotabel(filter) {
    awal = "tidak";
    $.LoadingOverlay("show");

    if ($.fn.DataTable.isDataTable("#" + idTabel)) {
      $("#" + idTabel)
        .DataTable()
        .destroy();
    }

    if (!$.fn.DataTable.isDataTable("#" + idTabel)) {
      var table = $("#" + idTabel).DataTable({
        searchDelay: 500,
        dom: yAdd == "Y" ? "Bfrtip" : "Bfrtip",
        paging: true,
        buttons: [
          { extend: "copy", className: "btn-sm" },
          { extend: "csv", className: "btn-sm" },
          { extend: "excel", className: "btn-sm" },
          { extend: "pdf", className: "btn-sm" },
          { extend: "print", className: "btn-sm" },
        ],
        pageLength: 100,
        responsive: false,
        autoFill: true,
        colReorder: false,
        keys: false,
        rowReorder: false,
        select: true,
        // columnDefs: [
        //     {
        //         targets: [9, 10], // your case first column
        //         className: "text-right"
        //     },
        //     {
        //         targets: [0, 5, 6, 7, 8], // your case first column
        //         className: "text-center"
        //     }
        // ],
        processing: true, //Feature control the processing indicator.
        serverSide: true, //Feature control DataTables' server-side processing mode.
        order: [], //Initial no order.

        // Load data for the table's content from an Ajax source
        ajax: {
          url: base_url + scope + "/" + controller + "/ajax_list",
          type: "POST",
          cache: true,
          data: filter,
        },
        initComplete: function (settings, json) {
          $.LoadingOverlay("hide");
          // call your function here
        },
      });
    }
  }

  function goExcel() {
    var form = $("#formcinta");
    form.attr("action", base_url + scope + "/" + controller + "/printData/");
    form.attr("method", "POST");

    // Clear all hidden inputs
    form.html("");

    // Append hidden inputs (filters)
    let filter = {
      datefrom: $("#date-from").val(),
      dateto: $("#date-to").val(),
      idregional: FilterRegional.val(),
      idarea: FilterArea.val(),
      idteamleader: FilterTeamLeader.val(),
      idsales: FilterSales.val(),
      idpelanggan: FilterToko.val(),
      idpromo: FilterVarian.val(),
      opsitampil: OpsiTampil,
      idprovinsi: FilterProvinsi.val(),
      idkabupaten: FilterKabupaten.val(),
      idkecamatan: FilterKecamatan.val(),
      idkelurahan: FilterKelurahan.val(),
      // idjenisphoto: FilterJenisPhoto.val(),
      excelfoto: $("#excel-foto").is(":checked"),
      //   tambahakan akun dc chanel
      idaccount: FilterAccount.val(),
      iddc: FilterDc.val(),
      idchanel: FilterChanel.val(),
      idring: FilterRing.val(),
    };

    form.submit(function (eventObj) {
      // Clear all
      form.html("");

      // Append filters
      for (var key in filter) {
        $("<input />")
          .attr("type", "hidden")
          .attr("name", key)
          .attr("value", filter[key])
          .appendTo(form);
      }

      return true;
    });

    form.submit();
  }

  $(document).on("click", "#goexcel", function (e) {
    goExcel();
  });

  function showloading(action) {
    $.LoadingOverlay(action, {
      image: "",
      fontawesome: "fa fa-cog fa-spin",
    });
  }

  // ------------------
  // BOKI
  // ------------------
  // Get DOMs
  let dateInitialized = false;

  let FilterDateFrom = $("#date-from");
  let FilterDateTo = $("#date-to");

  let FilterRegional = $("#regional");
  let FilterArea = $("#area");
  let FilterTeamLeader = $("#team-leader");
  let FilterSales = $("#sales");
  let FilterToko = $("#toko");
  let FilterVarian = $("#varian");

  let FilterProvinsi = $("#idprovinsi");
  let FilterKabupaten = $("#idkabupaten");
  let FilterKecamatan = $("#idkecamatan");
  let FilterKelurahan = $("#idkelurahan");
  let OpsiTampil = "team";
  let FilterRing = $("#ring");
  // menambahkan filter
  let FilterAccount = $("#idaccount");
  let FilterDc = $("#iddc");
  let FilterChanel = $("#idchanel");

  // Datepickers
  FilterDateFrom.datepicker({
    todayHighlight: true,
    autoclose: true,
    format: "yyyy-mm-dd",
  }).on("changeDate", function (e) {
    if (!dateInitialized) {
      return;
    }
    // FilterRegional.empty();
    // FilterArea.empty();
    // FilterTeamLeader.empty();
    // FilterSales.empty();
    filter();
  });

  FilterDateTo.datepicker({
    todayHighlight: true,
    autoclose: true,
    format: "yyyy-mm-dd",
  }).on("changeDate", function (e) {
    if (!dateInitialized) {
      return;
    }
    // FilterRegional.empty();
    // FilterArea.empty();
    // FilterTeamLeader.empty();
    // FilterSales.empty();
    filter();
  });

  $(function () {
    $('input:radio[name="opsitampil"]').change(function () {
      // if ($(this).val() == '1') {
      //     $("#contentTeam").css("visibility","visible");
      //     $("#contentWilayah").css("visibility","hidden");
      // } else {
      //     $("#contentTeam").css("visibility","hidden");
      //     $("#contentWilayah").css("visibility","visible");
      // }
      if ($(this).val() == "1") {
        $("#contentTeam").css("display", "flex");
        $("#contentWilayah").css("display", "none");
      } else {
        $("#contentTeam").css("display", "none");
        $("#contentWilayah").css("display", "flex");
      }
    });
  });
  let initialDateFrom = new Date();
  initialDateFrom.setMonth(initialDateFrom.getMonth());
  initialDateFrom.setDate("1");

  FilterDateFrom.datepicker("setDate", initialDateFrom);
  FilterDateTo.datepicker("setDate", new Date());
  dateInitialized = true;

  // Select2
  FilterRegional.select2({
    width: "100%",
    ajax: {
      method: "POST",
      url: base_url + scope + "/" + controller + "/getRegional",
      dataType: "json",
      delay: 250,
      data: function (params) {
        var query = {
          q: params.term,
          datefrom: FilterDateFrom.val(),
          dateto: FilterDateTo.val(),
        };

        // Query parameters will be ?search=[term]&type=public
        return query;
      },
    },
    placeholder: "Cari Regional",
    allowClear: true,
  }).change(function () {
    OpsiTampil = "team";
    FilterArea.empty();
    FilterTeamLeader.empty();
    FilterSales.empty();
    FilterToko.empty();
    FilterVarian.empty();
    filter();
  });

  FilterArea.select2({
    width: "100%",
    ajax: {
      method: "POST",
      url: base_url + scope + "/" + controller + "/getArea",
      dataType: "json",
      delay: 250,
      data: function (params) {
        var query = {
          q: params.term,
          datefrom: FilterDateFrom.val(),
          dateto: FilterDateTo.val(),
          idregional: FilterRegional.val() ? FilterRegional.val() : "none",
        };

        // Query parameters will be ?search=[term]&type=public
        return query;
      },
    },
    placeholder: "Cari Area",
    allowClear: true,
  }).change(function () {
    OpsiTampil = "team";
    FilterTeamLeader.empty();
    FilterSales.empty();
    FilterToko.empty();
    FilterVarian.empty();
    filter();
  });

  FilterTeamLeader.select2({
    width: "100%",
    ajax: {
      method: "POST",
      url: base_url + scope + "/" + controller + "/getTeamLeader",
      dataType: "json",
      delay: 250,
      data: function (params) {
        var query = {
          q: params.term,
          datefrom: FilterDateFrom.val(),
          dateto: FilterDateTo.val(),
          idarea: FilterArea.val() ? FilterArea.val() : "none",
        };

        // Query parameters will be ?search=[term]&type=public
        return query;
      },
    },
    placeholder: "Cari Team Leader",
    allowClear: true,
  }).change(function () {
    OpsiTampil = "team";
    FilterSales.empty();
    FilterToko.empty();
    FilterVarian.empty();
    filter();
  });

  FilterSales.select2({
    width: "100%",
    ajax: {
      method: "POST",
      url: base_url + scope + "/" + controller + "/getSales",
      dataType: "json",
      delay: 250,
      data: function (params) {
        var query = {
          q: params.term,
          datefrom: FilterDateFrom.val(),
          dateto: FilterDateTo.val(),
          idteamleader: FilterTeamLeader.val() ? FilterTeamLeader.val() : "none",
        };

        // Query parameters will be ?search=[term]&type=public
        return query;
      },
    },
    placeholder: "Cari Sales",
    allowClear: true,
  }).change(function () {
    OpsiTampil = "team";
    filter();
  });
  
  FilterToko.select2({
    width: "100%",
    ajax: {
      method: "POST",
      url: base_url + scope + "/" + controller + "/getToko",
      dataType: "json",
      delay: 250,
      data: function (params) {
        var query = {
          q: params.term,
          datefrom: FilterDateFrom.val(),
          dateto: FilterDateTo.val(),
          idaccount: FilterAccount.val(),
          idchanel: FilterChanel.val(),
          idring: FilterRing.val(),
        };

        // Query parameters will be ?search=[term]&type=public
        return query;
      },
    },
    placeholder: "Cari Toko",
    allowClear: true,
  }).change(function () {
    OpsiTampil = "team";
    FilterRing.val();
    filter();
  });
  
  FilterVarian.select2({
    width: "100%",
    ajax: {
      method: "POST",
      url: base_url + scope + "/" + controller + "/getVarian",
      dataType: "json",
      delay: 250,
      data: function (params) {
        var query = {
          q: params.term,
          datefrom: FilterDateFrom.val(),
          dateto: FilterDateTo.val(),
          idaccount: FilterAccount.val(),
        };

        // Query parameters will be ?search=[term]&type=public
        return query;
      },
    },
    placeholder: "Cari Varian",
    allowClear: true,
  }).change(function () {
    OpsiTampil = "team";
    filter();
  });

  FilterProvinsi.select2({
    width: "100%",
    ajax: {
      method: "POST",
      url: base_url + "Tools" + "/getProvinsi",
      dataType: "json",
      delay: 250,
      data: function (params) {
        var query = {
          q: params.term,
        };
        // Query parameters will be ?search=[term]&type=public
        return query;
      },
    },
    placeholder: "Cari Provinsi",
    allowClear: true,
  }).change(function () {
    OpsiTampil = "wilayah";
    FilterKabupaten.empty();
    FilterKecamatan.empty();
    FilterKelurahan.empty();
    // alert("here");
    filter();
  });

  FilterKabupaten.select2({
    width: "100%",
    ajax: {
      method: "POST",
      url: base_url + "Tools" + "/getKabupaten",
      dataType: "json",
      delay: 250,
      data: function (params) {
        var query = {
          q: params.term,
          idprovinsi: FilterProvinsi.val() ? FilterProvinsi.val() : "none",
        };

        // Query parameters will be ?search=[term]&type=public
        return query;
      },
    },
    placeholder: "Cari Kabupaten",
    allowClear: true,
  }).change(function () {
    OpsiTampil = "wilayah";
    FilterKecamatan.empty();
    FilterKelurahan.empty();
    filter();
  });

  FilterKecamatan.select2({
    width: "100%",
    ajax: {
      method: "POST",
      url: base_url + "Tools" + "/getKecamatan",
      dataType: "json",
      delay: 250,
      data: function (params) {
        var query = {
          q: params.term,
          idkabupaten: FilterKabupaten.val() ? FilterKabupaten.val() : "none",
        };

        // Query parameters will be ?search=[term]&type=public
        return query;
      },
    },
    placeholder: "Cari Kecamatan",
    allowClear: true,
  }).change(function () {
    OpsiTampil = "wilayah";
    FilterKelurahan.empty();
    filter();
  });

  FilterKelurahan.select2({
    width: "100%",
    ajax: {
      method: "POST",
      url: base_url + "Tools" + "/getKelurahan",
      dataType: "json",
      delay: 250,
      data: function (params) {
        var query = {
          q: params.term,
          idkecamatan: FilterKecamatan.val() ? FilterKecamatan.val() : "none",
        };

        // Query parameters will be ?search=[term]&type=public
        return query;
      },
    },
    placeholder: "Cari Kecamatan",
    allowClear: true,
  }).change(function () {
    OpsiTampil = "wilayah";
    FilterKelurahan.empty();
    filter();
  });


  //   menambahkan filter
  FilterAccount.select2({
    width: "100%",
    ajax: {
      method: "POST",
      url: base_url + scope + "/" + controller + "/getAccount",
      dataType: "json",
      delay: 250,
      data: function (params) {
        var query = {
          q: params.term,
          idchanel: FilterChanel.val()
        };

        return query;
      },
    },
    placeholder: "Pilih Account",
    allowClear: true,
  }).change(function () {
    OpsiTampil = "team";
    filter();
  });

  FilterDc.select2({
    width: "100%",
    ajax: {
      method: "POST",
      url: base_url + scope + "/" + controller + "/getDc",
      dataType: "json",
      delay: 250,
      data: function (params) {
        var query = {
          q: params.term,
        };

        return query;
      },
    },
    placeholder: "Pilih DC",
    allowClear: true,
  }).change(function () {
    OpsiTampil = "team";
    filter();
  });

  FilterChanel.select2({
    width: "100%",
    ajax: {
      method: "POST",
      url: base_url + scope + "/" + controller + "/getChanel",
      dataType: "json",
      delay: 250,
      data: function (params) {
        //   console.log('jalan')
        var query = {
          q: params.term,
        };

        return query;
      },
    },
    placeholder: "Pilih Chanel",
    allowClear: true,
  }).change(function () {
    OpsiTampil = "team";
    filter();
  });

  // Initial load
  gotabel({
    datefrom: $("#date-from").val(),
    dateto: $("#date-to").val(),
    idregional: FilterRegional.val(),
    idarea: FilterArea.val(),
    idteamleader: FilterTeamLeader.val(),
    idsales: FilterSales.val(),
    idpelanggan: FilterToko.val(),
    idpromo: FilterVarian.val(),
    //   tambahakan akun dc chanel
    idaccount: FilterAccount.val(),
    iddc: FilterDc.val(),
    idchanel: FilterChanel.val(),
    idring: FilterRing.val(),
  });

  // Resolve filters
  function filter() {
    // alert("masuk sini");
    let filter = {
      datefrom: $("#date-from").val(),
      dateto: $("#date-to").val(),
      idregional: FilterRegional.val(),
      idarea: FilterArea.val(),
      idteamleader: FilterTeamLeader.val(),
      idsales: FilterSales.val(),
      idpelanggan: FilterToko.val(),
      idpromo: FilterVarian.val(),
      opsitampil: OpsiTampil,
      idprovinsi: FilterProvinsi.val(),
      idkabupaten: FilterKabupaten.val(),
      idkecamatan: FilterKecamatan.val(),
      idkelurahan: FilterKelurahan.val(),
      //   tambahakan akun dc chanel
      idaccount: FilterAccount.val(),
      iddc: FilterDc.val(),
      idchanel: FilterChanel.val(),
      idring: FilterRing.val(),
    };

    console.log(filter);
    gotabel(filter);
  }
};

var Tabel = (function () {
  "use strict";
  return {
    //main function
    init: function (base_url) {
      getTabel(base_url);
    },
  };
})();
