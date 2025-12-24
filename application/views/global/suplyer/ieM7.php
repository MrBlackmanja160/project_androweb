<?php
$act                   = $this->input->post("action");
$id                    = ($act=="edit")? $this->input->post("id"):"";
$master['id_item']     = $id;
$master["act"]         = $act;
$firstcolumn           = $act=="edit" ? "xx" : $items[0]['nm'];
$jenisfirst            = $act=="edit" ? "xx" : $items[0]['jns'];
$master['firstcolumn'] = $firstcolumn;
$modal                 = $master["modal"];
                              //1,7 = artinya 1 kolom di isi 7 baris
                              //2,4 = 2 kolom , 4 baris
$showie = iemaster($master,$items,"2","6"); // ie($master,$items);
echo $showie;
?>
<script>
$.fn.modal.Constructor.prototype._enforceFocus = function() {};

$('.formatmoney').divide({
    delimiter:'.',
    divideThousand:true,
    delimiterRegExp: /[\.\,\s]/g
});

$('.datetanggal').datepicker({
    todayHighlight: true,
    autoclose: true,
    format: 'dd/mm/yyyy'
});

<?php
// combobox
foreach($items as $i){
    $jenis = $i["jns"];
    $id    = $i["nm"];
    if($jenis=="combocustomquery" || $jenis=="combocustomquery"){
        echo "$('#$id').combobox();";
    }
}
?>

<?php
// select2 (termasuk selcustomquery => idkategori & idsubkategori)
foreach($items as $i){
    $jenis = $i["jns"];
    $label = $i["label"];
    $id    = $i["nm"];
    if($jenis=="select2" || $jenis=="selcustomquery"){
        echo "$('#$id').select2({
                placeholder: 'Pilih $label',
                dropdownParent: $('#modalM7'),
                allowClear: true
            });";
    }
}
?>

// focus ke kolom pertama (kalau bukan select2)
$("#<?php echo $modal; ?>").on("shown.bs.modal", function() {
    var jenisfirst = "<?php echo $jenisfirst; ?>";
    // perbaikan logika: harus AND supaya hanya fokus jika bukan select2 & bukan selcustomquery
    if(jenisfirst!="select2" && jenisfirst!="selcustomquery"){
        setTimeout(function() {
            $("#<?php echo $firstcolumn; ?>").focus();
        }, 200);
    }
});

$('.selectpicker').selectpicker();
$('.selectpicker').on('hide.bs.select', function () {
    $(this).trigger("focusout");
});

function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    var allow = "ya";
    console.log(charCode);
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        allow = "tidak";
    }

    if(charCode==44){
        allow = "ya";
    }

    if(allow=="tidak"){
        return false;
    }
    return true;
}

/* ==========================================================
 * DEPENDENT DROPDOWN: SUB KATEGORI BERDASARKAN KATEGORI
 * - #idkategori   : Kategori (master m_kategori_suplyer)
 * - #idsubkategori: Sub Kategori (master m_subkategori_suplyer)
 *   di-load via AJAX ke Suplyer/get_subkategori_suplyer
 * ========================================================== */
(function() {
    var $modal       = $('#<?php echo $modal; ?>');   // contoh: #modalM7
    var $kategori    = $('#idkategori');
    var $subkategori = $('#idsubkategori');

    // kalau elemen tidak ada, tidak usah lanjut
    if (!$kategori.length || !$subkategori.length) {
        return;
    }

    function loadSubKategori(idkat, selectedId) {
        console.log('loadSubKategori, idkategori =', idkat); // DEBUG

        // kosongkan dulu
        $subkategori.prop('disabled', true);
        $subkategori.empty().append(
            $('<option></option>').val('').text('-- Pilih Sub Kategori --')
        );

        // kalau belum pilih kategori, langsung enable dan selesai
        if (!idkat) {
            $subkategori.prop('disabled', false);
            // refresh select2 kalau sudah inisialisasi
            if ($subkategori.data('select2')) {
                $subkategori.trigger('change');
            }
            return;
        }

        $.getJSON(
            '<?php echo base_url().$master["scope"]."/".$master["controller"]."/get_subkategori_suplyer";?>',
            { idkategori: idkat }
        )
        .done(function(res) {
            console.log('RESP SUBKATEGORI =', res); // DEBUG

            $.each(res, function(i, r) {
                var $opt = $('<option></option>').val(r.id).text(r.text);
                if (selectedId && selectedId == r.id) {
                    $opt.prop('selected', true);
                }
                $subkategori.append($opt);
            });

            $subkategori.prop('disabled', false);

            // trigger supaya select2 update tampilan
            if ($subkategori.data('select2')) {
                $subkategori.trigger('change');
            }
        })
        .fail(function(xhr, status, error) {
            console.log('ERROR get_subkategori_suplyer:', status, error);
            console.log('RESPONSE:', xhr.responseText);
            $subkategori.prop('disabled', false);
        });
    }

    // saat modal dibuka (Add/Edit), kalau Kategori sudah terisi (mode Edit),
    // langsung load sub kategori dan set selected sesuai nilai lama.
    $modal.on('shown.bs.modal.subkat', function() {
        var initialKat = $kategori.val();
        var initialSub = $subkategori.val(); // nilai lama yang diisi iemaster

        console.log('MODAL SHOWN, initialKat =', initialKat, ', initialSub =', initialSub); // DEBUG

        if (initialKat) {
            loadSubKategori(initialKat, initialSub);
        }
    });

    // setiap kali Kategori berubah, reload Sub Kategori
    $kategori.off('change.subkat').on('change.subkat', function() {
        var idkat = $(this).val();
        console.log('Kategori change =>', idkat); // DEBUG
        loadSubKategori(idkat, null);
    });
})();
</script>
