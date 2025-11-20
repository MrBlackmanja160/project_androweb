/*!
 * pdf_smd_header_fix.js
 * Suntik pengaturan pdfMake untuk header tabel supaya tinggi & alignment rapi
 * tanpa perlu mengubah file DataTables per modul.
 *
 * Cara kerja:
 * - Meng-override default pdfHtml5 `customize` jika belum ada
 * - Jika sudah ada `customize`, helper akan membungkus (wrap) dan apply fix di akhir
 * - Berlaku global untuk semua tombol 'pdfHtml5', bisa di-skip per-table pakai data attribute
 */
(function (w, $) {
  if (!w || !$ || !$.fn || !$.fn.dataTable) return;

  // ---- fungsi fix yang kita butuhkan ----
  function applyPdfFix(doc) {
    try {
      // ukuran font
      doc.defaultStyle = doc.defaultStyle || {};
      doc.styles = doc.styles || {};
      doc.defaultStyle.fontSize = 9;
      if (!doc.styles.tableHeader) doc.styles.tableHeader = {};
      doc.styles.tableHeader.fontSize = 9;

      // center judul & margin bawah kecil
      if (doc.content && doc.content.length > 0) {
        var titleBlock = doc.content[0];
        if (titleBlock && typeof titleBlock === 'object') {
          titleBlock.alignment = 'center';
          titleBlock.margin = [0, 0, 0, 8];
        }
      }

      // pastikan ada table di doc.content[1]
      if (!doc.content || !doc.content[1] || !doc.content[1].table) return;

      var table = doc.content[1].table;
      var body  = table.body;
      if (!body || !body.length) return;

      var head  = body[0];
      var nCol  = head.length;

      // warna header: tetap #234457, teks putih
      for (var i = 0; i < nCol; i++) {
        if (typeof head[i] !== 'object') head[i] = { text: head[i] };
        head[i].fillColor = '#234457';
        head[i].color = '#FFFFFF';
        head[i].bold = true;
      }

      // layout & padding agar header tidak terlalu tinggi
      doc.content[1].layout = {
        hLineWidth: function(){ return 0.5; },
        vLineWidth: function(){ return 0.5; },
        hLineColor: function(){ return '#E5EAF0'; },
        vLineColor: function(){ return '#E5EAF0'; },
        paddingLeft:  function(){ return 4; },
        paddingRight: function(){ return 4; },
        paddingTop:   function(i, node){
          var headerRows = (node && node.table && node.table.headerRows) || 1;
          return (i < headerRows) ? 3 : 2;
        },
        paddingBottom:function(i, node){
          var headerRows = (node && node.table && node.table.headerRows) || 1;
          return (i < headerRows) ? 3 : 2;
        }
      };

      // Alignment header diikuti body
      var isCenter = function(t){ return /^(#)$/.test(t) || /tgl|tanggal|kode|id/i.test(String(t)); };
      var isRight  = function(t){ return /qty|jumlah|total|nilai|nominal|persen|%/i.test(String(t)); };

      for (var c = 0; c < nCol; c++) {
        var lbl = (head[c].text != null ? head[c].text : head[c]);
        if (isCenter(lbl)) head[c].alignment = 'center';
        else if (isRight(lbl)) head[c].alignment = 'right';
        else head[c].alignment = 'left';
      }
      for (var r = 1; r < body.length; r++) {
        for (var c2 = 0; c2 < nCol; c2++) {
          if (typeof body[r][c2] !== 'object') body[r][c2] = { text: body[r][c2] };
          body[r][c2].alignment = head[c2].alignment || 'left';
        }
      }

      // set lebar kolom
      var widths = [];
      for (var i = 0; i < nCol; i++) widths.push('*');
      if (nCol > 0) widths[0] = 18; // kolom '#'
      for (var i = 0; i < nCol; i++) {
        var lbl = (head[i].text != null ? head[i].text : head[i]);
        if (/tgl|tanggal|kode|dc|tipe|type/i.test(String(lbl))) widths[i] = 'auto';
      }
      table.widths = widths;

      // zebra row halus
      for (var r = 1; r < body.length; r++) {
        if (r % 2 === 1) {
          for (var c3 = 0; c3 < nCol; c3++) {
            if (!body[r][c3].fillColor) body[r][c3].fillColor = '#F7F9FC';
          }
        }
      }
    } catch (e) {
      // swallow; jangan sampai export gagal hanya karena kosmetik
      if (window.console && console.warn) console.warn('pdf_smd_header_fix warning:', e);
    }
  }

  // ---- wrapper customize: jalankan customize lama, lalu kita timpa ----
  function wrapCustomize(oldCustomize) {
    return function (doc) {
      try {
        if (typeof oldCustomize === 'function') oldCustomize(doc);
      } finally {
        applyPdfFix(doc);
      }
    };
  }

  // ---- patch Buttons: pdfHtml5 global ----
  var btns = $.fn.dataTable.ext.buttons;
  if (!btns || !btns.pdfHtml5) return;

  // Jika button pdfHtml5 punya customize → bungkus; jika tidak → isi dengan kita
  if (btns.pdfHtml5.customize) {
    btns.pdfHtml5.customize = wrapCustomize(btns.pdfHtml5.customize);
  } else {
    btns.pdfHtml5.customize = applyPdfFix;
  }z

  // ---- opsional: bisa skip per-table dengan data attribute data-pdf-fix="0" ----
  // (Kalau perlu, kamu bisa perluas: cek on('buttons-action') dan batalkan)
})(window, window.jQuery);
