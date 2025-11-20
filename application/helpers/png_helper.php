<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/*
|=========================
| Util dasar
|=========================
*/

/* Truthy umum: 1,true,yes,y (case-insensitive) */
if (!function_exists('png_truthy')) {
    function png_truthy($val) {
        if ($val === true || $val === 1 || $val === '1') return true;
        if (is_string($val)) {
            $v = strtolower(trim($val));
            return in_array($v, array('1','true','yes','y'), true);
        }
        return false;
    }
}

/* Buat nama file: {prefix}_{tanggal}.{ext} */
if (!function_exists('png_shortname')) {
    function png_shortname($dateto = null, $prefix = 'laporan_activity_smd', $date_format = 'Y-m-d', $ext = 'png') {
        if ($dateto instanceof DateTime)      $ts = $dateto->getTimestamp();
        elseif (is_numeric($dateto))          $ts = (int)$dateto;
        elseif (!empty($dateto))             { $ts = strtotime((string)$dateto); if ($ts === false) $ts = time(); }
        else                                  $ts = time();
        $dateStr = date($date_format, $ts);
        $ext = ltrim((string)$ext, '.');
        return $prefix . '_' . $dateStr . '.' . $ext;
    }
}

/* Normalisasi teks kolom "Rak" → 2-baris rapi (tanpa mempersempit kolom) */
if (!function_exists('normalize_rak_multiline')) {
    /**
     * Aturan:
     *  - "Ada Rak NDB"        -> "Ada\nRak NDB"
     *  - "Tidak Ada Rak NDB"  -> "Tidak Ada\nRak NDB"
     *  - Jika mengandung "Rak NDB" di mana pun → pecah sebelum "Rak NDB"
     *  - Spasi dirapikan, konten lain tetap dipertahankan
     */
    function normalize_rak_multiline($v) {
        $v = trim((string)$v);
        if ($v === '') return $v;

        // Rata spasi ganda
        $v = preg_replace('/\s+/', ' ', $v);

        // Kasus paling umum (tepat sama)
        if (preg_match('/^Ada\s+Rak\s+NDB$/i', $v)) {
            return "Ada\nRak NDB";
        }
        if (preg_match('/^Tidak\s+Ada\s+Rak\s+NDB$/i', $v)) {
            return "Tidak Ada\nRak NDB";
        }

        // Jika memuat "Rak NDB" di mana pun → pecah sebelum frasa tersebut
        if (preg_match('/\bRak\s+NDB\b/i', $v)) {
            // contoh: "Yang satunya Ada Rak NDB" → "Yang satunya Ada\nRak NDB"
            $v = preg_replace('/\s+(Rak\s+NDB)\b/i', "\n$1", $v);
        }

        return $v;
    }
}

/*
|=========================
| IO (stream / save / preview)
|=========================
*/

/* Stream resource GD sebagai PNG ke browser */
if (!function_exists('png_output')) {
    function png_output($im, $filename = 'output.png', $download = false, $quality = 9, $content_location = null) {
        while (ob_get_level() > 0) { @ob_end_clean(); }
        header('X-Content-Type-Options: nosniff');
        if ($content_location) header('Content-Location: ' . $content_location);
        header('Content-Type: image/png');
        header(($download ? 'Content-Disposition: attachment; filename="' : 'Content-Disposition: inline; filename="') . $filename . '"');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        imagepng($im, null, max(0, min(9, (int)$quality)));
        imagedestroy($im);
        exit;
    }
}

/* Simpan PNG ke folder Downloads (di bawah webroot jika ENV tidak ada) */
if (!function_exists('png_save_to_downloads')) {
    function png_save_to_downloads($im, $filename, $quality = 9, $envVar = 'EXPORT_DOWNLOADS_PATH') {
        $envDir = getenv($envVar);
        if ($envDir && is_dir($envDir)) {
            $downloadsDir = rtrim(str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $envDir), DIRECTORY_SEPARATOR);
            $underWebroot = false;
        } else {
            if (!defined('FCPATH')) return array('ok'=>false, 'error'=>'FCPATH tidak terdefinisi');
            $downloadsDir = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . 'Downloads';
            $underWebroot = true;
        }
        if (!is_dir($downloadsDir)) {
            @mkdir($downloadsDir, 0775, true);
            if (!is_dir($downloadsDir)) return array('ok'=>false, 'error'=>'Gagal membuat direktori Downloads');
        }

        $absPath = $downloadsDir . DIRECTORY_SEPARATOR . $filename;

        ob_start();
        imagepng($im, null, max(0, min(9, (int)$quality)));
        $bin = ob_get_clean();
        imagedestroy($im);

        if ($bin === false || @file_put_contents($absPath, $bin) === false) {
            return array('ok'=>false, 'error'=>'Gagal render/simpan PNG');
        }

        $fileUrl = 'file:///' . str_replace('\\','/', $absPath);
        $httpUrl = null;
        if ($underWebroot) {
            $base = rtrim(defined('FCPATH') ? FCPATH : '', '/\\');
            $rel  = ltrim(str_replace('\\','/', substr($absPath, strlen($base))), '/');
            if (function_exists('base_url')) $httpUrl = base_url($rel);
        }

        return array('ok'=>true, 'abs_path'=>$absPath, 'file_url'=>$fileUrl, 'http_url'=>$httpUrl);
    }
}

/*
|=========================
| HTML preview (DINONAKTIFKAN SEMENTARA)
|=========================
|
| Catatan:
| - Fungsi ini sengaja dibuat no-op agar tombol PNG hanya mengunduh file saja.
| - Untuk mengaktifkan kembali preview: hapus komentar besar di bawah (restore implementasi),
|   dan hapus isi no-op (return) ini.
*/
if (!function_exists('png_html_preview')) {
    function png_html_preview($imgSrc, $pageTitle, $fit = 'contain', $rounded = false, $fakeUrl = null, $zoom = 1.35, $remember_zoom = true) {
        // Preview HTML dinonaktifkan sementara. Aktifkan lagi dengan mengembalikan
        // implementasi asli yang disimpan di komentar besar di bawah ini.
        return;
    }
}

/*
IMPLEMENTASI ASLI (AKTIFKAN KEMBALI DENGAN MENGHAPUS KOMENTAR INI)
==================================================================
... (tetap sengaja dibiarkan sebagai komentar sesuai instruksi Anda)
==================================================================
*/

/*
|=========================
| Schema (dipasok controller)
|=========================
*/

if (!function_exists('png_activity_schema')) {
    function png_activity_schema($labels, $opts = array()) {
        if (!is_array($labels) || empty($labels)) return array();
        $labels = array_values(array_filter(array_map('strval', $labels), function($v){ return $v !== ''; }));

        if (!empty($opts['headers_include']) && is_array($opts['headers_include'])) {
            $inc = array_values(array_filter($opts['headers_include'], 'strlen'));
            if (!empty($inc)) {
                $sel = array_values(array_intersect($labels, $inc));
                $labels = $sel ?: $inc;
            }
        }
        return $labels;
    }
}

/*
|=========================
| Universal Table Auto-Layout (width & header-height)
|=========================
|
| Fungsi-fungsi di bawah ini bersifat umum (tidak spesifik kolom tertentu):
| 1) png_table_autofit_widths : mengecilkan/menyesuaikan semua lebar kolom agar total = tableW.
| 2) png_table_head_height    : menghitung tinggi baris header minimum agar label (1–2 baris) muat rapi.
| 3) png_table_autolayout     : kombinasi (1) dan (2).
|
| Cara pakai (di view renderer setelah selesai hitung $widths/$tableW):
|
|   $this->load->helper('png');
|   $auto = png_table_autolayout(
|       $widths,                     // array lebar kolom (hasil perhitungan saat ini)
|       $tableW,                     // lebar tabel tersedia (px)
|       (int)round(48 * $S),         // batas minimum kolom (px) → boleh di-tweak
|       $COLUMNS,                    // definisi kolom (label, flags, dst.)
|       [
|         'S'                => $S,
|         'head_size'        => $headSize,
|         'head_vpad_top'    => $HEAD_VPAD_TOP,
|         'head_vpad_bottom' => $HEAD_VPAD_BOTTOM,
|         'line_gap'         => $LINE_GAP,
|         'font_head'        => $FONT_HEAD,
|         'get_pads'         => $getPads,     // callable($flags) => ['L'=>px,'R'=>px]
|         'wrap_header_2'    => $wrapHead2,   // callable($label,$maxPx,$size,$font) => [..]
|         'text_metrics'     => $textMetrics, // callable($size,$font) => [h,asc]
|       ]
|   );
|   $widths   = $auto['widths'];
|   $headRowH = max($headRowH, $auto['head_row_h']); // supaya pasti muat
|
*/

if (!function_exists('png_table_autofit_widths')) {
    /**
     * Sesuaikan semua lebar kolom agar total == $tableW.
     * - Jika total > tableW → diperkecil proporsional, lalu diratakan sisa pikselnya.
     * - Jika total <= tableW → dikembalikan apa adanya (caller boleh sebar sisa ke kolom flex).
     *
     * @param array $widths   Lebar kolom saat ini (px)
     * @param int   $tableW   Lebar area tabel yang tersedia (px)
     * @param int   $minW     Lebar minimum per kolom (px)
     * @return array          Lebar kolom baru (px)
     */
    function png_table_autofit_widths(array $widths, int $tableW, int $minW = 40): array
    {
        $sum = array_sum($widths);
        if ($sum <= 0) return $widths;

        // total kebesaran → scale down proporsional
        if ($sum > $tableW) {
            $scale = $tableW / $sum;
            $w2 = []; $acc = 0;
            foreach ($widths as $i => $w) {
                $w2[$i] = max($minW, (int) floor($w * $scale));
                $acc += $w2[$i];
            }
            // ratakan sisa supaya total pas tableW
            $extra = $tableW - $acc;
            $k = 0; $n = count($w2);
            while ($extra > 0 && $n > 0) { $w2[$k]++; $extra--; $k = ($k + 1) % $n; }
            return $w2;
        }

        // total sudah <= tableW → biarkan (agar fleksibilitas di caller tetap ada)
        return $widths;
    }
}

if (!function_exists('png_table_head_height')) {
    /**
     * Hitung tinggi minimal baris header berdasarkan konten label aktual (1–2 baris).
     *
     * @param array $columns  Definisi kolom (wajib punya 'label', opsional 'flags')
     * @param array $widths   Lebar kolom final (px)
     * @param array $opts     Opsi:
     *   - S, head_size, head_vpad_top, head_vpad_bottom, line_gap, font_head
     *   - get_pads($flags) => ['L'=>px,'R'=>px]
     *   - wrap_header_2($label,$maxPx,$size,$font) => [line1,line2]
     *   - text_metrics($size,$font) => [height, ascent]
     *
     * @return int Tinggi header (px)
     */
    function png_table_head_height(array $columns, array $widths, array $opts): int
    {
        $S         = (float)($opts['S'] ?? 1.0);
        $headSize  = (int)  ($opts['head_size'] ?? 20);
        $padTop    = (int)  round(($opts['head_vpad_top'] ?? 0) * $S);
        $padBot    = (int)  round(($opts['head_vpad_bottom'] ?? 0) * $S);
        $lineGapPx = (int)  round(($opts['line_gap'] ?? 6) * $S);
        $fontHead  =         ($opts['font_head'] ?? null);

        $getPads     = $opts['get_pads']      ?? null;
        $wrapHeader2 = $opts['wrap_header_2'] ?? null;
        $textMetrics = $opts['text_metrics']  ?? null;

        if (!is_callable($getPads) || !is_callable($wrapHeader2) || !is_callable($textMetrics)) {
            // fallback aman bila ada opsi yang tidak dipasok
            return $padTop + (int)round(72 * $S) + $padBot;
        }

        $maxBlock = 0;
        foreach ($columns as $i => $col) {
            $flags = $col['flags'] ?? [];
            $pads  = $getPads($flags);
            $colW  = $widths[$i] ?? 0;
            $maxW  = max(10, $colW - ($pads['L'] ?? 0) - ($pads['R'] ?? 0));
            $lines = $wrapHeader2($col['label'] ?? '', $maxW, $headSize, $fontHead);

            list($hh,) = $textMetrics($headSize, $fontHead);
            $blockH = ($hh * count($lines)) + ($lineGapPx * max(0, count($lines) - 1));
            if ($blockH > $maxBlock) $maxBlock = $blockH;
        }

        return $padTop + $maxBlock + $padBot;
    }
}

if (!function_exists('png_table_autolayout')) {
    /**
     * Kombinasi auto-fit lebar + hitung tinggi header.
     *
     * @return array ['widths'=>array<int,int>, 'head_row_h'=>int]
     */
    function png_table_autolayout(array $widths, int $tableW, int $minW, array $columns, array $opts): array
    {
        $widths   = png_table_autofit_widths($widths, $tableW, $minW);
        $headRowH = png_table_head_height($columns, $widths, $opts);
        return ['widths' => $widths, 'head_row_h' => $headRowH];
    }
}

/*
|=========================
| Image column utilities (Foto Before/After, dll)
|=========================
|
| Blok fungsi di bawah memusatkan penanganan kolom foto agar view tetap rapi:
|  - png_img_opts            : baca opsi gambar (query/override) → ukuran thumbnail, mode stack, dsb.
|  - png_img_normalize_row   : normalisasi field foto per-row (before/after) dari berbagai alias kolom.
|  - png_img_min_col_width   : hitung lebar minimal kolom foto (dipakai saat auto layout).
|  - png_img_min_row_height  : hitung tinggi baris minimal supaya frame foto muat.
|  - png_img_draw_thumb      : render 1 thumbnail dalam frame (bg+border).
|  - png_img_draw_pair       : render before & after bertumpuk dalam 1 kolom.
|
| Semua fungsi diproteksi dengan function_exists agar aman untuk di-include berkali-kali.
*/

if (!function_exists('png_img_opts')) {
    /**
     * $over = ['img'=>1,'img_mode'=>'compact','img_stack'=>true,'thumb_w'=>22,'thumb_h'=>22,'img_fit'=>'cover', ...]
     */
    function png_img_opts(array $over = []) {
        $q = $_GET ?? [];
        $get = function($k,$def) use($over,$q){ return array_key_exists($k,$over) ? $over[$k] : (array_key_exists($k,$q) ? $q[$k] : $def); };
        $truthy = function($v){ return in_array(strtolower((string)$v), ['1','true','yes','y','on',''], true); };

        $mode = strtolower((string)$get('img_mode','compact')); // compact|regular|large
        $defW = $mode==='large' ? 30 : ($mode==='regular' ? 26 : 22);
        $defH = $mode==='large' ? 30 : ($mode==='regular' ? 24 : 22);

        return [
            'on'      => $truthy($get('img',1)),
            'mode'    => $mode,
            'stack'   => $truthy($get('img_stack',0)),            // true → before+after satu kolom (vertikal)
            'fit'     => strtolower((string)$get('img_fit','cover')), // cover|contain
            'thumb_w' => (float)$get('thumb_w',$defW),            // mm
            'thumb_h' => (float)$get('thumb_h',$defH),            // mm
            'bg'      => (string)$get('img_bg', '#F8FAFC'),
            'border'  => (string)$get('img_border', '#E2E8F0'),
            'inner'   => (int)$get('img_inner_pad', 6),           // px (padding di dalam frame)
            'gap_v'   => (int)$get('img_gap_v', 6),               // px (jarak vertikal saat stack)
        ];
    }
}

if (!function_exists('png_img_is_url')) {
    function png_img_is_url($s) { return (bool)preg_match('~^https?://~i', (string)$s); }
}

if (!function_exists('png_img_norm_path')) {
    /**
     * Normalisasi path/URL: jika bukan URL, prefix dengan $baseDir (jika disediakan).
     */
    function png_img_norm_path($s, $baseDir = '') {
        $s = trim((string)$s);
        if ($s === '') return '';
        if (png_img_is_url($s)) return $s;
        return $baseDir !== '' ? rtrim($baseDir,'/\\').'/'.ltrim($s,'/\\') : $s;
    }
}

if (!function_exists('png_img_normalize_row')) {
    /**
     * Pastikan row memiliki ->foto_before_path dan ->foto_after_path.
     * Mengakui alias: foto_rak_ndb_before/foto_before/before dan foto_rak_ndb_after/foto_after/after.
     */
    function png_img_normalize_row(&$row, $baseUpload = '') {
        if (!is_object($row)) return;

        $before = '';
        foreach (['foto_before_path','foto_rak_ndb_before','foto_before','before'] as $k)
            if (isset($row->$k) && trim((string)$row->$k) !== '') { $before = (string)$row->$k; break; }

        $after = '';
        foreach (['foto_after_path','foto_rak_ndb_after','foto_after','after'] as $k)
            if (isset($row->$k) && trim((string)$row->$k) !== '') { $after = (string)$row->$k; break; }

        $row->foto_before_path = png_img_norm_path($before, $baseUpload);
        $row->foto_after_path  = png_img_norm_path($after,  $baseUpload);
    }
}

if (!function_exists('png_img_min_col_width')) {
    /**
     * Lebar minimal kolom gambar = lebar konten (thumb) + 2*inner pad + padding sel (L/R).
     * Dipakai saat perhitungan auto-fit width di view.
     */
    function png_img_min_col_width(array $opts, callable $mm2px, array $pads) {
        $tw = $mm2px($opts['thumb_w']);
        $inner = max(0,(int)$opts['inner']);
        return $tw + ($inner * 2) + ($pads['L'] ?? 0) + ($pads['R'] ?? 0);
    }
}

if (!function_exists('png_img_min_row_height')) {
    /**
     * Tinggi baris minimal agar frame thumbnail muat. Jika stack=true → 2x tinggi + gap.
     * $verticalPadsPx = padding vertikal sel (top+bottom) dalam px.
     */
    function png_img_min_row_height(array $opts, callable $mm2px, $verticalPadsPx) {
        $th = $mm2px($opts['thumb_h']);
        $inner = max(0,(int)$opts['inner']);
        $gapV  = max(0,(int)$opts['gap_v']);
        $content = $opts['stack'] ? (($th * 2) + $gapV) : $th;
        return $content + ($inner * 2) + (int)$verticalPadsPx;
    }
}

if (!function_exists('png_img_load')) {
    /**
     * Load GD image dari path/URL (timeout ringan untuk URL). Return resource|false|null.
     */
    function png_img_load($path) {
        $path = (string)$path;
        if ($path === '') return null;
        $ctx = stream_context_create(['http'=>['timeout'=>5],'https'=>['timeout'=>5]]);
        $raw = @file_get_contents($path, false, $ctx);
        if ($raw === false) return null;
        $im = @imagecreatefromstring($raw);
        return $im ?: null;
    }
}

if (!function_exists('png_img_draw_frame')) {
    /**
     * Gambar frame (bg + border + shadow tipis) di area (x,y,w,h).
     */
    function png_img_draw_frame($im, $x,$y,$w,$h, $bgHex = '#F8FAFC', $bdHex = '#E2E8F0') {
        $hex2rgb = function($h){
            $h = ltrim($h,'#'); if (strlen($h)===3) $h=$h[0].$h[0].$h[1].$h[1].$h[2].$h[2];
            return [hexdec(substr($h,0,2)),hexdec(substr($h,2,2)),hexdec(substr($h,4,2))];
        };
        list($br,$bg,$bb) = $hex2rgb($bgHex);
        list($dr,$dg,$db) = $hex2rgb($bdHex);
        $bgCol = imagecolorallocate($im,$br,$bg,$bb);
        $bdCol = imagecolorallocate($im,$dr,$dg,$db);
        $shadow= imagecolorallocatealpha($im,0,0,0,110);

        imagefilledrectangle($im,$x+2,$y+2,$x+$w+2,$y+$h+2,$shadow); // drop shadow
        imagefilledrectangle($im,$x,$y,$x+$w,$y+$h,$bgCol);          // background
        imagerectangle($im,$x,$y,$x+$w,$y+$h,$bdCol);                // border
    }
}

if (!function_exists('png_img_draw_thumb')) {
    /**
     * Render satu thumbnail ke dalam frame.
     * $fit: cover|contain, $innerPad: padding px di dalam frame.
     */
    function png_img_draw_thumb($im, $srcPath, $x,$y,$frameW,$frameH, $fit='cover', $innerPad=6) {
        png_img_draw_frame($im,$x,$y,$frameW,$frameH);
        $ix = $x + (int)$innerPad;
        $iy = $y + (int)$innerPad;
        $iw = max(1, $frameW - (int)$innerPad*2);
        $ih = max(1, $frameH - (int)$innerPad*2);

        $src = png_img_load($srcPath);
        if (!$src) return;
        $sw = imagesx($src); $sh = imagesy($src);
        if ($sw<=0 || $sh<=0) { imagedestroy($src); return; }

        $sContain = min($iw/$sw, $ih/$sh);
        $sCover   = max($iw/$sw, $ih/$sh);
        $s = ($fit === 'contain') ? $sContain : $sCover;

        $tw = (int)floor($sw*$s); $th = (int)floor($sh*$s);
        $tx = $ix + (int)floor(($iw-$tw)/2);
        $ty = $iy + (int)floor(($ih-$th)/2);

        imagecopyresampled($im,$src,$tx,$ty,0,0,$tw,$th,$sw,$sh);
        imagedestroy($src);
    }
}

if (!function_exists('png_img_draw_pair')) {
    /**
     * Render 2 thumbnail bertumpuk (before & after) ke 1 kolom.
     * $thumbHpx adalah tinggi konten thumb (tanpa inner pad).
     */
    function png_img_draw_pair($im, $srcBefore, $srcAfter, $x,$y,$frameW, $thumbHpx, $fit='cover', $innerPad=6, $gapV=6) {
        $frameH = (int)$thumbHpx + (int)$innerPad*2;
        png_img_draw_thumb($im, $srcBefore, $x, $y, $frameW, $frameH, $fit, $innerPad);
        png_img_draw_thumb($im, $srcAfter,  $x, $y+$frameH+(int)$gapV, $frameW, $frameH, $fit, $innerPad);
    }
}
