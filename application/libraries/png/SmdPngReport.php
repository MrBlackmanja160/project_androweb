<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Library: SmdPngReport (Optimized + Disk Thumb Cache + Print-safe + PNG pHYs)
 * - Visual sama dengan versi lama (layout & warna tidak diubah).
 * - Performa: cache text/metrics, thumb LRU + DISK cache, fast loader.
 * - Paging: table.ROWS_PER_PAGE (default 11).
 * - Print: PRINT_SAFE_MM, embed pHYs (DPI) setelah save.
 */

if (!function_exists('str_ends_with')) {
    function str_ends_with($haystack,$needle){$len=strlen($needle);return $len===0?true:substr($haystack,-$len)===$needle;}
}

/** Dependency: normalize_rak_multiline() di helper png_helper.php */
if (!function_exists('normalize_rak_multiline')) {
    if (function_exists('get_instance')) {
        $CI = get_instance();
        if ($CI && method_exists($CI, 'load')) { $CI->load->helper('png'); }
    }
}

/* ====================== ENV ====================== */
class _SmdPngEnv {
    public $opt,$im,$S,$W,$H,$FONT_TITLE,$FONT_HEAD,$FONT_BODY,$col=[],$rgb=[];
    private $tw_cache = []; private $tm_cache = []; private $fontId = [];

    public function __construct(array $opt){
        $this->opt=$opt; $dpi=(int)$opt['page']['DPI'];
        $mm2px=function($mm)use($dpi){return (int)round($mm/25.4*$dpi);};
        $portrait=($opt['page']['ORIENT']==='portrait');
        $this->W=$portrait?$mm2px(210):$mm2px(297);
        $this->H=$portrait?$mm2px(297):$mm2px(210);
        $this->S=max(0.5,min(2.5,$this->W/1920));

        // ==== Font resolve ====
        $fontsDir=isset($opt['fonts_dir'])&&is_string($opt['fonts_dir'])?rtrim($opt['fonts_dir'],'/'):__DIR__.'/fonts';
        $findFont=function($name)use($fontsDir){foreach([$fontsDir.'/'.$name,$fontsDir.'/dejavu-fonts-ttf-2.37/ttf/'.$name,$fontsDir.'/dejavu-fonts-ttf-2.37/'.$name] as $p){if(is_string($p)&&file_exists($p))return $p;}return null;};
        $ttfReg=$findFont('OpenSans-Regular.ttf')?:$findFont('DejaVuSans.ttf');
        $ttfSemi=$findFont('OpenSans-Semibold.ttf')?:$findFont('DejaVuSans-Bold.ttf');
        $ttfBold=$findFont('OpenSans-Bold.ttf')?:$findFont('DejaVuSans-Bold.ttf');
        if(!$ttfReg&&!$ttfSemi&&!$ttfBold)throw new \RuntimeException('Font TTF tidak ditemukan di: '.$fontsDir);
        $this->FONT_TITLE=$ttfReg?:$ttfSemi?:$ttfBold; $this->FONT_HEAD=($ttfBold?:$ttfSemi)?:$ttfReg; $this->FONT_BODY=($ttfSemi?:$ttfBold)?:$ttfReg;

        $this->fontId[$this->FONT_TITLE]='T';
        $this->fontId[$this->FONT_HEAD]='H';
        $this->fontId[$this->FONT_BODY]='B';

        // ==== Canvas ====
        $this->im=imagecreatetruecolor($this->W,$this->H);
        imagealphablending($this->im,true);
        imagesavealpha($this->im,true);

        // ==== Colors ====
        $C=$opt['colors'];
        [$pbR,$pbG,$pbB]=$this->hex2rgb($C['PAPER_BG']); [$cR,$cG,$cB]=$this->hex2rgb($C['CARD_BG']); [$hR,$hG,$hB]=$this->hex2rgb($C['HEAD_BG']); [$hFR,$hFG,$hFB]=$this->hex2rgb($C['HEAD_FG']);
        [$gR,$gG,$gB]=$this->hex2rgb($C['GRID']); [$tR,$tG,$tB]=$this->hex2rgb($C['TEXT']); [$mR,$mG,$mB]=$this->hex2rgb($C['MUTED']);
        $this->rgb['head']=[$hR,$hG,$hB];

        $this->col['paper']=imagecolorallocate($this->im,$pbR,$pbG,$pbB);
        $this->col['card']=imagecolorallocate($this->im,$cR,$cG,$cB);
        $this->col['head']=imagecolorallocate($this->im,$hR,$hG,$hB);
        $this->col['headfg']=imagecolorallocate($this->im,$hFR,$hFG,$hFB);
        $this->col['grid']=imagecolorallocate($this->im,$gR,$gG,$gB);
        $this->col['text']=imagecolorallocate($this->im,$tR,$tG,$tB);
        $this->col['muted']=imagecolorallocate($this->im,$mR,$mG,$mB);
        $this->col['headsep']=imagecolorallocate($this->im,255,255,255);

        // ==== Paper fill ====
        imagefilledrectangle($this->im,0,0,$this->W,$this->H,$this->col['paper']);
    }

    public function mm2px($mm){return (int)round($mm/25.4*(int)$this->opt['page']['DPI']);}
    public function hex2rgb($h){$h=ltrim($h,'#'); if(strlen($h)===3)$h=$h[0].$h[0].$h[1].$h[1].$h[2].$h[2]; return [hexdec(substr($h,0,2)),hexdec(substr($h,2,2)),hexdec(substr($h,4,2))];}

    // ==== Cache-aware text width ====
    public function textWidth($size,$font,$text){
        $text=(string)$text;
        $k = (int)$size.'|'.($this->fontId[$font]??$font).'|'.$text;
        if(isset($this->tw_cache[$k])) return $this->tw_cache[$k];
        $b=imagettfbbox($size,0,$font,$text); $w=$b[2]-$b[0];
        if(count($this->tw_cache)>12000) $this->tw_cache=array_slice($this->tw_cache,-8000,true);
        return $this->tw_cache[$k]=$w;
    }
    public function textMetrics($size,$font){
        $k = (int)$size.'|'.($this->fontId[$font]??$font);
        if(isset($this->tm_cache[$k])) return $this->tm_cache[$k];
        $b=imagettfbbox($size,0,$font,'Ag'); $h=abs($b[1]-$b[5]); $asc=-$b[5];
        if(count($this->tm_cache)>256) $this->tm_cache=array_slice($this->tm_cache,-192,true);
        return $this->tm_cache[$k]=[$h,$asc];
    }

    // ==== Text fitting & wrapping ====
    public function fitEllipsis($t,$max,$sz,$f){
        $t=(string)$t; if($t===''||$this->textWidth($sz,$f,$t)<=$max)return $t;
        $lo=1;$hi=mb_strlen($t,'UTF-8');$best='';
        while($lo<=$hi){$mid=($lo+$hi)>>1;$sub=mb_substr($t,0,$mid,'UTF-8').'…'; if($this->textWidth($sz,$f,$sub)<=$max){$best=$sub;$lo=$mid+1;}else{$hi=$mid-1;}}
        return $best?:mb_substr($t,0,1,'UTF-8').'…';
    }
    public function wrapHead2($label,$max,$sz,$font,$maxLines=2){
        $t=trim((string)$label); if($t==='')return [''];
        $words=preg_split('/\s+/u',$t) ?: [''];
        $lines=['']; foreach($words as $w){
            $try=($lines[count($lines)-1]==='')?$w:($lines[count($lines)-1].' '.$w);
            if($this->textWidth($sz,$font,$try)<=$max){$lines[count($lines)-1]=$try;}
            else{ if(count($lines)===$maxLines){$lines[$maxLines-1]=$this->fitEllipsis($lines[$maxLines-1],$max,$sz,$font); return $lines;}
                  $lines[]=$w; }
        }
        if(count($lines)>$maxLines)$lines=array_slice($lines,0,$maxLines);
        if(count($lines)===1 && strpos($t,' ')!==false){
            $p=preg_split('/\s+/u',$t,2) ?: [$t,''];
            $lines=[$this->fitEllipsis($p[0],$max,$sz,$font),$this->fitEllipsis($p[1],$max,$sz,$font)];
        }
        return $lines;
    }
    /** Body wrapper (dinamis, berdasarkan maxLines) — hormati newline. */
    public function wrapBody2($t,$max,$sz,$font,$maxLines=2){
        $t = trim((string)$t); if($t==='') return [''];
        $maxLines = max(1,(int)$maxLines);

        // Kalau ada newline eksplisit, pecah per-baris dulu
        if (preg_match("/\r\n|\r|\n/u",$t)) {
            $parts  = preg_split("/\r\n|\r|\n/u",$t);
            $out    = [];
            $remain = $maxLines;

            foreach ($parts as $p) {
                $p = trim($p);
                if ($p==='') continue;
                if ($remain <= 0) break;

                $chunkLines = $this->wrapBody2_noNl($p,$max,$sz,$font,$remain);
                foreach ($chunkLines as $ln) {
                    $out[] = $ln;
                    $remain--;
                    if ($remain <= 0) break 2;
                }
            }

            if (!empty($out)) return $out;
            // kalau hasil pecahan newline kosong, lanjut ke algoritma umum
        }

        // Tidak ada newline → bungkus biasa
        return $this->wrapBody2_noNl($t,$max,$sz,$font,$maxLines);
    }

    // Helper internal: bungkus teks TANPA newline, maksimal $maxLines baris.
    private function wrapBody2_noNl($t,$max,$sz,$font,$maxLines=2){
        $t = trim((string)$t); 
        if($t==='') return [''];
        $maxLines = max(1,(int)$maxLines);

        // Kasus tanpa spasi sama sekali → pecah per karakter
        if (!preg_match('/\s/u',$t)) {
            $lines = [''];
            $line  = 0;
            $chars = preg_split('//u',$t,-1,PREG_SPLIT_NO_EMPTY);

            foreach ($chars as $ch) {
                $try = $lines[$line].$ch;
                if ($this->textWidth($sz,$font,$try) <= $max) {
                    $lines[$line] = $try;
                } else {
                    if ($line < $maxLines-1) {
                        $line++;
                        $lines[$line] = $ch;
                        // satu karakter saja sudah terlalu lebar
                        if ($this->textWidth($sz,$font,$lines[$line]) > $max) {
                            $lines[$line] = $this->fitEllipsis($ch,$max,$sz,$font);
                            break;
                        }
                    } else {
                        // baris terakhir → gabungkan sisa + ellipsis
                        $rest         = $lines[$line].$ch;
                        $lines[$line] = $this->fitEllipsis($rest,$max,$sz,$font);
                        break;
                    }
                }
            }

            return array_slice($lines,0,$maxLines);
        }

        // ==== Ada spasi → bungkus per kata ====
        $words = preg_split('/\s+/u',$t) ?: [];
        $lines = [''];
        $line  = 0;

        foreach ($words as $w) {
            $w = trim($w);
            if ($w==='') continue;

            $candidate = ($lines[$line]==='') ? $w : $lines[$line].' '.$w;

            // masih muat di baris saat ini
            if ($this->textWidth($sz,$font,$candidate) <= $max) {
                $lines[$line] = $candidate;
                continue;
            }

            // tidak muat → coba pindah baris
            if ($line < $maxLines-1) {
                $line++;
                $lines[$line] = $w;

                // satu kata saja sudah kepanjangan
                if ($this->textWidth($sz,$font,$lines[$line]) > $max) {
                    $lines[$line] = $this->fitEllipsis($w,$max,$sz,$font);
                    break;
                }
            } else {
                // sudah baris terakhir → gabungkan sisa + ellipsis
                $rest         = ($lines[$line]==='') ? $w : $lines[$line].' '.$w;
                $lines[$line] = $this->fitEllipsis($rest,$max,$sz,$font);
                break;
            }
        }

        // batasi jumlah baris ke maxLines dulu
        $lines = array_slice($lines, 0, $maxLines);

        // ==== PAKSA MINIMAL 2 BARIS (PROPORSIONAL) UNTUK TEKS BERSPASI ====
        // Kasus: semua kata sebenarnya muat 1 baris → pecah jadi 2 baris yang seimbang
        if ($maxLines >= 2 && count($lines) === 1 && strpos($t, ' ') !== false) {
            $bestLeft  = null;
            $bestRight = null;
            $bestMaxW  = PHP_INT_MAX;

            $n = count($words);
            for ($i = 1; $i < $n; $i++) {
                $left  = implode(' ', array_slice($words, 0, $i));
                $right = implode(' ', array_slice($words, $i));

                $wL = $this->textWidth($sz, $font, $left);
                $wR = $this->textWidth($sz, $font, $right);

                // kedua baris harus muat di lebar kolom
                if ($wL <= $max && $wR <= $max) {
                    $maxLineW = max($wL, $wR);
                    // pilih kombinasi yang paling seimbang (maks paling kecil)
                    if ($maxLineW < $bestMaxW) {
                        $bestMaxW  = $maxLineW;
                        $bestLeft  = $left;
                        $bestRight = $right;
                    }
                }
            }

            if ($bestLeft === null || $bestRight === null) {
                // fallback: kalau tidak ketemu split yang pas, pakai teks penuh
                $bestLeft  = $t;
                $bestRight = '';
            }

            // jaga supaya tiap baris tetap tidak melewati lebar kolom (pakai ellipsis kalau perlu)
            $line1 = $this->fitEllipsis($bestLeft,  $max, $sz, $font);
            $line2 = $bestRight !== '' ? $this->fitEllipsis($bestRight, $max, $sz, $font) : '';

            $lines = [$line1, $line2];
        }

        return $lines;
    }

    // ==== Draw text helpers ====
    public function drawHeaderText($size,$x,$y,$txt){
        if($this->FONT_HEAD!==$this->FONT_TITLE){imagettftext($this->im,$size,0,$x,$y,$this->col['headfg'],$this->FONT_HEAD,$txt);}
        else{$soft=imagecolorallocatealpha($this->im,255,255,255,10);
             foreach([[1,0],[-1,0],[0,1],[0,-1],[2,0],[-2,0],[0,2],[0,-2]] as $o) imagettftext($this->im,$size,0,$x+$o[0],$y+$o[1],$soft,$this->FONT_TITLE,$txt);
             imagettftext($this->im,$size,0,$x,$y,$this->col['headfg'],$this->FONT_TITLE,$txt);}
    }
    public function drawBodyText($size,$x,$y,$txt){
        if($this->FONT_BODY!==$this->FONT_TITLE){imagettftext($this->im,$size,0,$x,$y,$this->col['text'],$this->FONT_BODY,$txt);}
        else{$soft=imagecolorallocatealpha($this->im,15,23,42,100);
             foreach([[1,0],[-1,0],[0,1],[0,-1]] as $o) imagettftext($this->im,$size,0,$x+$o[0],$y+$o[1],$soft,$this->FONT_TITLE,$txt);
             imagettftext($this->im,$size,0,$x,$y,$this->col['text'],$this->FONT_TITLE,$txt);}
    }

    // ==== Image loader ====
    private function loadImage($path) {
        if($path===''||$path===null) return null;
        if (is_file($path)) {
            $ext=strtolower(pathinfo($path, PATHINFO_EXTENSION));
            if ($ext==='jpg'||$ext==='jpeg') return @imagecreatefromjpeg($path);
            if ($ext==='png')  return @imagecreatefrompng($path);
            if ($ext==='gif')  return @imagecreatefromgif($path);
            $data=@file_get_contents($path); if($data===false)return null;
            return @imagecreatefromstring($data)?:null;
        }
        $ctx=stream_context_create(['http'=>['timeout'=>2.5],'https'=>['timeout'=>2.5]]);
        $data=@file_get_contents($path,false,$ctx);
        if($data===false) return null;
        return @imagecreatefromstring($data)?:null;
    }
    public function imgFrom($pathOrUrl){ return $this->loadImage($pathOrUrl); }
}

/* ====================== RENDERER ====================== */
class _SmdPngRenderer {
    private $env,$list,$filter;

    // cache thumb in-memory (LRU sederhana)
    private $thumbMem = [];    // key => GD
    private $thumbOrder = [];  // queue
    private $thumbMemLimit = 64; // simpan max 64 thumb per render

    // tambahan cache
    private $pathCache = [];           // resolvePath()
    private $noImgThumbCache = [];     // key "{$w}x{$h}|{$fit}"

    // ➕ offset/total untuk penomoran global
    private $startIndex = 0;   // offset nomor (0-based) untuk halaman ini
    private $globalTotal = 0;  // total baris seluruh data

    public function __construct(_SmdPngEnv $env,array $list,array $filter, int $startIndex = 0, int $globalTotal = 0){
        $this->env=$env; $this->list=$list; $this->filter=$filter;
        $this->startIndex = max(0, $startIndex);
        $this->globalTotal = $globalTotal > 0 ? $globalTotal : (is_array($list)?count($list):0);
    }

    /**
     * Ambil nilai string untuk sebuah kolom dari $row (object/array aman).
     * Dipakai saat pengukuran dan render body teks.
     */
    private function getVal($row, array $col): string
    {
        $key = isset($col['key']) ? (string)$col['key'] : '';
        if ($key === '') return '';

        // Object / array access + fallback lower-case
        $val = null;
        if (is_array($row)) {
            if (array_key_exists($key, $row))                 $val = $row[$key];
            elseif (array_key_exists(strtolower($key), $row)) $val = $row[strtolower($key)];
        } else {
            if (isset($row->$key))                            $val = $row->$key;
            elseif (isset($row->{strtolower($key)}))          $val = $row->{strtolower($key)};
        }
        if ($val === null) return '';

        // Normalisasi ringan untuk tanggal
        $lk = strtolower($key);
        if (strpos($lk, 'tgl') === 0 || strpos($lk, 'tanggal') !== false) {
            if (is_numeric($val)) {
                $ts = (int)$val;
                if ($ts > 0) return date('Y-m-d', $ts);
            }
            $ts = @strtotime((string)$val);
            if ($ts) return date('Y-m-d', $ts);
        }

        if (is_scalar($val)) return trim((string)$val);
        if (is_object($val) || is_array($val)) return '';
        return trim((string)$val);
    }

    /**
     * IZIN FOTO:
     * - Kalau teks kosong  => izinkan (TRUE).
     * - Kalau mengandung kata negatif (tidak ada, tdk, no, none, null, dsb) => FALSE.
     * - Selain itu => TRUE.
     */
    private function allowImage($row):bool{
        $src = '';
        if (isset($row->rak))               $src = (string)$row->rak;
        elseif (isset($row->RAK))           $src = (string)$row->RAK;
        elseif (isset($row->ket_rak_before))$src = (string)$row->ket_rak_before;

        $s = mb_strtolower(trim(preg_replace('/\s+/u',' ', $src)), 'UTF-8');

        // kalau kosong: jangan batasi pakai teks, tetap izinkan
        if ($s === '') return true;

        // jika ada penolakan eksplisit => jangan tampilkan foto
        if (preg_match('/\b(tidak ada|tidak|tdk|tak|no|ga|gak|nggak|bukan|none|null)\b/u', $s)) {
            return false;
        }

        // default: izinkan
        return true;
    }

    /** Resolver path relatif → absolut (FCPATH/APPPATH) atau URL, dengan cache */
    private function resolvePath(string $p): string {
        $p = trim($p);
        if ($p === '') return '';
        if (isset($this->pathCache[$p])) return $this->pathCache[$p];

        if (preg_match('~^https?://~i', $p)) return $this->pathCache[$p] = $p;
        if (DIRECTORY_SEPARATOR === '\\') {
            if (preg_match('~^[A-Za-z]:[\\/\\\\]~', $p)) return $this->pathCache[$p] = $p;
        } else {
            if (substr($p, 0, 1) === '/') return $this->pathCache[$p] = $p;
        }
        $root = defined('FCPATH') ? rtrim(FCPATH, '/\\') : rtrim($_SERVER['DOCUMENT_ROOT'] ?? '.', '/\\');
        $cand1 = $root . DIRECTORY_SEPARATOR . ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $p), DIRECTORY_SEPARATOR);
        if (is_file($cand1)) return $this->pathCache[$p] = $cand1;
        if (defined('APPPATH')) {
            $cand2 = rtrim(APPPATH, '/\\') . DIRECTORY_SEPARATOR . ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $p), DIRECTORY_SEPARATOR);
            if (is_file($cand2)) return $this->pathCache[$p] = $cand2;
        }
        return $this->pathCache[$p] = $p;
    }

    // ==== Disk thumbnail cache helpers ====
    private function thumbsDir(): string {
        $opt = $this->env->opt['images'];
        $sub = isset($opt['THUMBS_DIR']) && is_string($opt['THUMBS_DIR'])
            ? trim($opt['THUMBS_DIR'])
            : 'downloads/thumbs';

        // Absolute path? (Linux/Windows)
        if (preg_match('~^([A-Za-z]:[\\\\/]|/|\\\\)~', $sub)) {
            $dir = $sub;
        }
        // app://... → APPPATH/<...>  (non-public)
        elseif (strpos($sub, 'app://') === 0) {
            $rel  = ltrim(substr($sub, 6), '/\\');
            $base = defined('APPPATH') ? rtrim(APPPATH, '/\\') : __DIR__;
            $dir  = $base . DIRECTORY_SEPARATOR . $rel;
        }
        // default: relatif terhadap web root (FCPATH)
        else {
            $root = defined('FCPATH') ? FCPATH : rtrim($_SERVER['DOCUMENT_ROOT'] ?? '.', '/').'/';
            $dir  = rtrim($root,'/\\') . DIRECTORY_SEPARATOR . ltrim($sub, '/\\');
        }

        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        return $dir;
    }
    private function diskThumbKey($srcPath,$w,$h,$fit): string { return md5($srcPath.'|'.$w.'|'.$h.'|'.$fit); }
    private function diskThumbPath($srcPath,$w,$h,$fit): string { return $this->thumbsDir().'/'.$this->diskThumbKey($srcPath,$w,$h,$fit).'.jpg'; }
    private function loadDiskThumb($srcPath,$w,$h,$fit) { $p=$this->diskThumbPath($srcPath,$w,$h,$fit); if (is_file($p)) return @imagecreatefromjpeg($p) ?: null; return null; }
    private function saveDiskThumb($gd,$srcPath,$w,$h,$fit,$quality=78) { $p=$this->diskThumbPath($srcPath,$w,$h,$fit); @imagejpeg($gd,$p,$quality); return $p; }

    private function memGet($key){ if(isset($this->thumbMem[$key])){return $this->thumbMem[$key];} return null; }
    private function memPut($key,$gd){
        // LRU sederhana
        $this->thumbMem[$key]=$gd; $this->thumbOrder[]=$key;
        if(count($this->thumbOrder)>$this->thumbMemLimit){
            $old=array_shift($this->thumbOrder);
            if(isset($this->thumbMem[$old]) && (is_resource($this->thumbMem[$old]) || $this->thumbMem[$old] instanceof \GdImage)){
                @imagedestroy($this->thumbMem[$old]);
            }
            unset($this->thumbMem[$old]);
        }
    }

    private function getThumb($srcPath,$w,$h,$fit){
        if(!$srcPath) return null;
        $key=$this->diskThumbKey($srcPath,$w,$h,$fit);

        // 1) in-memory
        $mem=$this->memGet($key);
        if($mem) return $mem;

        // 2) disk
        if(!empty($this->env->opt['images']['DISK_THUMB'])){
            $d=$this->loadDiskThumb($srcPath,$w,$h,$fit);
            if($d){ $this->memPut($key,$d); return $d; }
        }

        // 3) generate
        $src=$this->env->imgFrom($srcPath); if(!$src) return null;
        $sw=imagesx($src); $sh=imagesy($src);
        if($sw<=0 || $sh<=0){ imagedestroy($src); return null; }
        $scale=($fit==='contain')?min($w/$sw,$h/$sh):max($w/$sw,$h/$sh);
        $tw=max(1,(int)floor($sw*$scale)); $th=max(1,(int)floor($sh*$scale));
        $thumb=imagecreatetruecolor($tw,$th);
        imagealphablending($thumb,true); imagesavealpha($thumb,true);

        $fast = !empty($this->env->opt['images']['FAST_SCALE']);
        if($fast){ imagecopyresized($thumb,$src,0,0,0,0,$tw,$th,$sw,$sh); }
        else    { imagecopyresampled($thumb,$src,0,0,0,0,$tw,$th,$sw,$sh); }
        imagedestroy($src);

        // simpan disk (jpeg) jika aktif
        if(!empty($this->env->opt['images']['DISK_THUMB'])){
            $q = (int)($this->env->opt['images']['THUMB_JPEG_QUALITY'] ?? 78);
            $this->saveDiskThumb($thumb,$srcPath,$w,$h,$fit,$q);
        }

        // masukkan cache mem (LRU)
        $this->memPut($key,$thumb);
        return $thumb;
    }

    /** Ubah pixel "hampir putih" jadi transparan agar placeholder menyatu. */
    private function stripBgNearWhiteToAlpha($img, int $thr = 18) {
        if (!$img) return $img;
        imagealphablending($img, false);
        imagesavealpha($img, true);

        $w = imagesx($img); $h = imagesy($img);
        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                $rgba = imagecolorat($img, $x, $y);
                $r = ($rgba >> 16) & 0xFF; $g = ($rgba >> 8) & 0xFF; $b = $rgba & 0xFF;
                if ($r >= 255-$thr && $g >= 255-$thr && $b >= 255-$thr) {
                    $col = imagecolorallocatealpha($img, $r, $g, $b, 127);
                    imagesetpixel($img, $x, $y, $col);
                }
            }
        }
        imagealphablending($img, true);
        return $img;
    }

    /** Thumb khusus untuk NO_IMAGE_PATH: dengan cache in-memory agar cepat */
    private function getNoImageThumb(int $w, int $h, string $fit) {
        $k = $w.'x'.$h.'|'.$fit;
        if (isset($this->noImgThumbCache[$k])) return $this->noImgThumbCache[$k];

        $IMG = $this->env->opt['images'];
        $srcPath = isset($IMG['NO_IMAGE_PATH']) ? (string)$IMG['NO_IMAGE_PATH'] : '';
        if ($srcPath === '') return null;

        $resolved = $this->resolvePath($srcPath);
        $src = $this->env->imgFrom($resolved);
        if (!$src) return null;

        $sw = imagesx($src); $sh = imagesy($src);
        if ($sw <= 0 || $sh <= 0) { imagedestroy($src); return null; }

        $scale = ($fit === 'contain') ? min($w/$sw, $h/$sh) : max($w/$sw, $h/$sh);
        $tw = max(1, (int)floor($sw * $scale));
        $th = max(1, (int)floor($sh * $scale));

        $thumb = imagecreatetruecolor($tw, $th);
        imagealphablending($thumb, false);
        imagesavealpha($thumb, true);

        if (!empty($IMG['FAST_SCALE'])) imagecopyresized($thumb,$src,0,0,0,0,$tw,$th,$sw,$sh);
        else                            imagecopyresampled($thumb,$src,0,0,0,0,$tw,$th,$sw,$sh);
        imagedestroy($src);

        if (!empty($IMG['NO_IMAGE_STRIP_BG'])) {
            $thr = (int)($IMG['NO_IMAGE_STRIP_THRESH'] ?? 18);
            $this->stripBgNearWhiteToAlpha($thumb, $thr);
        }

        return $this->noImgThumbCache[$k] = $thumb;
    }

    private function headMaxLinesFor(string $label, string $key): int {
        $lbl=strtolower(trim($label)); $k=strtolower(trim($key));
        if ($k==='ket_rak_before' || $lbl==='keterangan rak ndb before') return 3;
        return 2;
    }

    /** Fallback box jika placeholder tak ditemukan */
    private function drawFallbackBox($im, $x, $y, $w, $h) {
        $bg  = imagecolorallocatealpha($im, 226, 232, 240, 0);   // gray-200
        $bd  = imagecolorallocate($im, 203, 213, 225);           // gray-300
        $tx  = imagecolorallocate($im, 100, 116, 139);           // gray-500
        imagefilledrectangle($im, $x, $y, $x+$w, $y+$h, $bg);
        imagerectangle($im, $x, $y, $x+$w, $y+$h, $bd);
        imageline($im, $x+4, $y+4, $x+$w-4, $y+$h-4, $bd);
        imageline($im, $x+$w-4, $y+4, $x+4, $y+$h-4, $bd);
        $msg = 'no image';
        $fsize = 10;
        $bbox = imagettfbbox($fsize, 0, $this->env->FONT_BODY, $msg);
        $tw = $bbox[2]-$bbox[0]; $th = ($bbox[1]-$bbox[5]);
        $tx0 = $x + (int)(($w - $tw)/2);
        $ty0 = $y + (int)(($h - $th)/2) + $th;
        @imagettftext($im, $fsize, 0, $tx0, $ty0, $tx, $this->env->FONT_BODY, $msg);
    }

    // ==== Render utama ====
    public function render(){
        $opt=$this->env->opt; $S=$this->env->S; $im=$this->env->im;
        $IMG=$opt['images']; $TYPE=$opt['typography']; $SPC=$opt['spacing']; $TBL=$opt['table']; $COLORS=$opt['colors']; $LAY=$opt['layout'];

        // Per kolom override dimensi foto (jika ada)
        $perCol = isset($IMG['PER_COL']) && is_array($IMG['PER_COL']) ? $IMG['PER_COL'] : [];
        $getDimForKey = function(string $key) use ($perCol) {
            $wmm = isset($perCol[$key]['W_MM']) ? (float)$perCol[$key]['W_MM'] : null;
            $ratio = isset($perCol[$key]['RATIO']) ? (float)$perCol[$key]['RATIO'] : null;
            return [$wmm,$ratio];
        };

        // ==== Siapkan daftar kolom ====
        $COLUMNS=array_values(array_filter(array_map(function($col) use ($IMG){
            $key=strtolower($col['key']); $label=strtolower($col['label']); $flags=$col['flags'];
            $isImgKey=preg_match('/\bfoto\b|_path$|(^|_)img(\b|_)/',$key);
            $isImgLbl=preg_match('/\bfoto\b|\bgambar\b/',$label);
            if($isImgKey||$isImgLbl){
                if(!(bool)$IMG['IMG_ON']) $flags[]='drop';
                else { $flags[]='image'; $flags[]='fixed'; $flags[]='wide'; }
            }
            if($key==='no')$flags[]='compact';
            if(!in_array('image',$flags,true)&&$key!=='no')$flags[]='multiline';
            if($key==='ket_rak_before'||$label==='keterangan rak ndb before'){ $flags[]='multiline'; $flags[]='flex'; $flags[]='wide'; }
            return ['label'=>$col['label'],'key'=>$col['key'],'flags'=>array_values(array_unique(array_map('strval',$flags)))];
        },$opt['columns']),function($c){return !in_array('drop',$c['flags'],true);} ));

        // ==== Geometry dasar ====
        $SAFE = $this->env->mm2px((float)($opt['page']['PRINT_SAFE_MM'] ?? 10));
        $useSafe = !$LAY['FULL_BLEED'];
        $LM = $useSafe ? $SAFE : 0;
        $RM = $LM;
        $TM = $useSafe ? $SAFE : (int)round($this->env->opt['page']['TM_BASE']*$S);
        $BM = $useSafe ? $SAFE : (int)round(28*$S);

        $cardX1=$LM; $cardY1=$TM; $cardX2=$this->env->W-$RM; $cardY2=$this->env->H-$BM;
        if(!empty($LAY['SHOW_CARD'])) imagefilledrectangle($im,$cardX1,$cardY1,$cardX2,$cardY2,$this->env->col['card']);

        // ==== Judul ====
        $judulTanggal=!empty($this->filter['dateto'])?date('d m Y',strtotime($this->filter['dateto'])):date('d m Y');
        $title='Laporan Activity SMD Tanggal '.$judulTanggal;
        $titleSize=(int)round($TYPE['TITLE_SIZE']*$S*$TYPE['FONT_SCALE']);
        $titleW=$this->env->textWidth($titleSize,$this->env->FONT_TITLE,$title); [$titleLineH,$titleAsc]=$this->env->textMetrics($titleSize,$this->env->FONT_TITLE);
        $extraTitleShift=(int)round(((int)($this->env->opt['page']['TITLE_LINES']??0))*$titleLineH*1.2);
        $titleX=(int)(($this->env->W-$titleW)/2); $titleY=$cardY1+(int)round($this->env->opt['page']['TITLE_DY']*$S)+$extraTitleShift+$titleAsc;
        imagettftext($im,$titleSize,0,$titleX,$titleY,$this->env->col['text'],$this->env->FONT_TITLE,$title);

        // ==== Area tabel ====
        $x=$cardX1+(int)round($SPC['INNER_PAD']*$S);
        $gapPx=(int)round(($opt['page']['GAP_TITLE_TABLE']??30)*$S); $minGap=(int)round(max(16,$titleLineH*0.95));
        $y=$titleY+max($gapPx,$minGap); $headerTopY=$y;
        $tableW=(($cardX2-(int)round($SPC['INNER_PAD']*$S))-$x)-(int)round($SPC['TABLE_SAFE']*$S);

        // ==== Zebra ====
        [$cR,$cG,$cB]=$this->env->hex2rgb($COLORS['CARD_BG']); $delta=(int)round(14+$TBL['ZEBRA_LEVEL']*70);
        $zebra=imagecolorallocate($im,max(0,$cR-$delta),max(0,$cG-$delta),max(0,$cB-$delta));

        // ==== Data & sample ====
        $rows=is_array($this->list)?array_values($this->list):[];
        $sample=array_slice($rows,0,min(80,count($rows)));
        $total=count($rows);

        // ==== Padding & perkiraan kebutuhan kolom ====
        $getPads=function($flags,$factor)use($S,$SPC){
            $isCompact=in_array('compact',$flags,true);
            $baseL=$isCompact?$SPC['PAD_L_COMPACT']:$SPC['PAD_L'];
            $baseR=$isCompact?$SPC['PAD_R_COMPACT']:$SPC['PAD_R'];
            return ['L'=>(int)round($baseL*$factor*$S),'R'=>(int)round($baseR*$factor*$S)];
        };
        $estimateTwo=function($label,$sz,$font){
            $E=$this->env; $t=trim((string)$label); if($t==='')return 0;
            $words=preg_split('/\s+/u',$t) ?: [''];
            if(count($words)<2)return $E->textWidth($sz,$font,$t);
            $best=PHP_INT_MAX; for($i=1,$n=count($words);$i<$n;$i++){
                $left=implode(' ',array_slice($words,0,$i)); $right=implode(' ',array_slice($words,$i));
                $w=max($E->textWidth($sz,$font,$left),$E->textWidth($sz,$font,$right)); if($w<$best)$best=$w;
            } return (int)ceil($best*1.02);
        };

        $padFactor=1.0;
        $headSize=(int)round($TYPE['HEAD_SIZE']*$S*$TYPE['FONT_SCALE']);

        // === BODY TEXT size: base + (LEVEL_STEP_PX * BODY_LEVEL_BOOST)
        $cellBase = (int)round($TYPE['CELL_SIZE']*$S*$TYPE['FONT_SCALE']*$TYPE['BODY_SIZE_SCALE']);
        $cellBump = (int)round(($TYPE['LEVEL_STEP_PX'] ?? 2) * ($TYPE['BODY_LEVEL_BOOST'] ?? 0));
        $cellSize = $cellBase + $cellBump;

        // ==== Langkah ukur awal (cacheable) ====
        $measure=function($headSz,$cellSz,$padFactor)use($COLUMNS,$sample,$getPads,$estimateTwo){
            static $mem = [];
            $mk = $headSz.'|'.$cellSz.'|'.sprintf('%.3f',$padFactor);
            if(isset($mem[$mk])) return $mem[$mk];
            $needs=[]; $headerN=[]; $bodyN=[]; $E=$this->env;
            foreach($COLUMNS as $i=>$col){
                $pads=$getPads($col['flags'],$padFactor); $isImage=in_array('image',$col['flags'],true);
                $hNeed=min(max(1,$E->textWidth($headSz,$E->FONT_HEAD,$col['label'])),max(1,$estimateTwo($col['label'],$headSz,$E->FONT_HEAD)));
                if ($col['key']==='no') {
                    // === FIT kolom No berdasarkan jumlah digit maksimal ===
                    $digits = strlen((string)max($this->globalTotal, 9));
                    $probe  = str_repeat('8', $digits);
                    $bNeed  = (int)ceil($E->textWidth($cellSz, $E->FONT_BODY, $probe)) + (int)round(4 * $E->S);
                }
                elseif($isImage)$bNeed=1;
                else{$bNeed=1; foreach($sample as $s)$bNeed=max($bNeed,$E->textWidth($cellSz,$E->FONT_BODY,$this->getVal($s,$col))); }
                $needCore=max($hNeed,$bNeed); $labelLen=mb_strlen((string)$col['label'],'UTF-8');
                $headExtra=($labelLen>=16?(int)round(10*$E->S):0)+(in_array('wide',$col['flags'],true)?(int)round(8*$E->S):0);
                $headerN[$i]=$hNeed; $bodyN[$i]=$needCore; $needs[$i]=(int)ceil($needCore+$pads['L']+$pads['R']+$headExtra);
            }
            return $mem[$mk]=[$needs,array_sum($needs),$headerN,$bodyN];
        };

        [$widths,$sum,$headerN,$bodyN]=$measure($headSize,$cellSize,$padFactor);

        // ==== Minimum khusus kolom keterangan ====
        foreach($COLUMNS as $i=>$c){
            $key=strtolower($c['key']); $lbl=strtolower($c['label']);
            if($key==='ket_rak_before' || $lbl==='keterangan rak ndb before'){
                $pads=$getPads($c['flags'],$padFactor);
                $minHeadW = (int)ceil($headerN[$i]) + $pads['L'] + $pads['R'] + 14;
                if($widths[$i] < $minHeadW) $widths[$i] = $minHeadW;
            }
        }
        $sum=array_sum($widths);

        // ==== Dimensi gambar (global & per kolom) ====
        $globalWpx = $this->env->mm2px((float)($IMG['THUMB_W_MM'] ?? 14));
        $globalRatio = (float)($IMG['THUMB_RATIO'] ?? 1.35);
        $perImgPxW = []; $perImgPxH = [];
        foreach($COLUMNS as $i=>$c){
            if(in_array('image',$c['flags'],true)){
                [$wmm,$ratio] = $getDimForKey($c['key']);
                $W = $wmm !== null ? $this->env->mm2px($wmm) : $globalWpx;
                $R = $ratio ?? $globalRatio;
                $perImgPxW[$i] = $W;
                $perImgPxH[$i] = (int)round($W / max(0.01,$R));
            }
        }
        foreach($COLUMNS as $i=>$c){
            if(in_array('image',$c['flags'],true)){
                $pads=$getPads($c['flags'],$padFactor);
                $minW = isset($perImgPxW[$i]) ? $perImgPxW[$i] : $globalWpx;
                $widths[$i]=max($widths[$i],$minW+$pads['L']+$pads['R']);
            }
        }
        $sum=array_sum($widths);

        // ==== Shrink jika melebihi lebar tabel ====
        $origHead=$headSize; $origCell=$cellBase;
        for($iter=0;$sum>$tableW && $iter<6;$iter++){
            $target=max(0.7,min(0.98,$tableW/$sum));
            $headSize=(int)max(12,round($headSize*$target));
            $cellSize=(int)max(11,round($cellSize*$target));
            $padFactor=max(0.6,$padFactor*0.92);
            [$widths,$um,$headerN,$bodyN]=$measure($headSize,$cellSize,$padFactor);
            foreach($COLUMNS as $i=>$c){
                $key=strtolower($c['key']); $lbl=strtolower($c['label']);
                if($key==='ket_rak_before' || $lbl==='keterangan rak ndb before'){
                    $pads=$getPads($c['flags'],$padFactor);
                    $minHeadW = (int)ceil($headerN[$i]) + $pads['L'] + $pads['R'] + 14;
                    if($widths[$i] < $minHeadW) $widths[$i] = $minHeadW;
                }
                if(in_array('image',$c['flags'],true)){
                    $pads=$getPads($c['flags'],$padFactor);
                    $minW = isset($perImgPxW[$i]) ? $perImgPxW[$i] : $globalWpx;
                    $widths[$i]=max($widths[$i],$minW+$pads['L']+$pads['R']);
                }
            }
            $sum=array_sum($widths);
        }

        $cellScale=($origCell>0)?($cellSize/$origCell):1.0; 
        $headScale=($origHead>0)?($headSize/$origHead):1.0;

        // ==== Hitung baris header per kolom ====
        $colHeadSize = []; $colHeadLines = []; $colBlockH = [];
        $computeLines = function($label,$maxW,$baseSize,$maxLines) {
            $size = $baseSize; $minSize = max(11, (int)round($baseSize*0.72));
            while ($size >= $minSize) {
                $lines = $this->env->wrapHead2($label,$maxW,$size,$this->env->FONT_HEAD,$maxLines);
                [$lh,] = $this->env->textMetrics($size,$this->env->FONT_HEAD);
                $gap = max(2,(int)round($this->env->opt['typography']['LINE_GAP']*$this->env->S*($size/max(1,$this->env->opt['typography']['HEAD_SIZE']))));
                $ok = true;
                foreach ($lines as $ln) {
                    if ($this->env->textWidth($size,$this->env->FONT_HEAD,$ln) > $maxW) { $ok=false; break; }
                }
                if ($ok) { $blockH = ($lh*count($lines))+($gap*max(0,count($lines)-1)); return [$lines,$size,$blockH,$lh,$gap]; }
                $size -= 1;
            }
            $size = $minSize;
            $lines = $this->env->wrapHead2($label,$maxW,$size,$this->env->FONT_HEAD);
            [$lh,] = $this->env->textMetrics($size,$this->env->FONT_HEAD);
            $gap = max(2,(int)round($this->env->opt['typography']['LINE_GAP']*$this->env->S*($size/max(1,$this->env->opt['typography']['HEAD_SIZE']))));
            $blockH = ($lh*count($lines))+($gap*max(0,count($lines)-1));
            return [$lines,$size,$blockH,$lh,$gap];
        };

        // ==== Cari tinggi header maksimum ====
        $maxNeededHead = 0;
        $padsArr=[];$maxWArr=[];$isImg=[];$isFixed=[];
        foreach($COLUMNS as $i=>$col){
            $padsArr[$i]=$getPads($col['flags'],$padFactor);
            $maxWArr[$i]=max(10,$widths[$i]-$padsArr[$i]['L']-$padsArr[$i]['R']);
            $isImg[$i]=in_array('image',$col['flags'],true);
            // === 'no' tidak fixed agar ikut rebalancing ===
            $isFixed[$i]=$isImg[$i];
            $maxLn=$this->headMaxLinesFor($col['label'],$col['key']);
            [$lines,$hsize,$blockH] = $computeLines($col['label'],$maxWArr[$i],$headSize,$maxLn);
            $colHeadSize[$i]=$hsize; $colHeadLines[$i]=$lines; $colBlockH[$i]=$blockH;
            $need=$blockH + (int)round(($SPC['HEAD_VPAD_TOP']+$SPC['HEAD_VPAD_BOTTOM'])*$S);
            if($need>$maxNeededHead) $maxNeededHead=$need;
        }

        /* ===== Dorong minimum lebar berdasarkan hasil wrap
           khusus kolom "Keterangan Rak NDB Before" ===== */
        foreach ($COLUMNS as $i => $col) {
            $lbl = strtolower(trim($col['label']));
            $key = strtolower(trim($col['key']));
            if ($key === 'ket_rak_before' || $lbl === 'keterangan rak ndb before') {
                $pads = $padsArr[$i];
                $worst = 0;
                foreach ($colHeadLines[$i] as $ln) {
                    $worst = max($worst, $this->env->textWidth($colHeadSize[$i], $this->env->FONT_HEAD, $ln));
                }
                $need = $worst + $pads['L'] + $pads['R'] + (int)round(8 * $S);
                if ($widths[$i] < $need) {
                    $delta = $need - $widths[$i];
                    $widths[$i] += $delta;
                    $maxWArr[$i] = max(10, $widths[$i] - $pads['L'] - $pads['R']);
                }
            }
        }

        // ==== Pastikan tidak kurang dari minimum & rebalance jika overflow ====
        $minColW = [];
        foreach($COLUMNS as $i=>$c){
            if ($c['key'] === 'no') {
                $minColW[$i] = max(
                    $padsArr[$i]['L'] + $padsArr[$i]['R'] + (int)ceil($bodyN[$i] ?? 0),
                    $padsArr[$i]['L'] + $padsArr[$i]['R'] + 14
                );
            } else {
                $minColW[$i] = max(
                    $padsArr[$i]['L']+$padsArr[$i]['R']+24,
                    $isImg[$i] ? ($perImgPxW[$i]??0)+$padsArr[$i]['L']+$padsArr[$i]['R'] : 0
                );
            }
        }
        $tries=0; $changed=true;
        while($changed && $tries<40){
            $tries++; $changed=false;
            $overflowIdx=-1; $overflowAmt=0;
            foreach($COLUMNS as $i=>$col){
                $lines=$colHeadLines[$i]; $hsize=$colHeadSize[$i];
                $worst=0;
                foreach($lines as $ln){
                    $w=$this->env->textWidth($hsize,$this->env->FONT_HEAD,$ln);
                    $over=$w-$maxWArr[$i]; if($over>$worst)$worst=$over;
                }
                if($worst>0 && $worst>$overflowAmt){ $overflowAmt=$worst; $overflowIdx=$i; }
            }
            if($overflowIdx<0) break;

            // Cari donor kolom yang bisa dikurangi
            $donor=-1; $donorSlack=0;
            foreach($COLUMNS as $j=>$col){
                if($j===$overflowIdx) continue;
                if($isFixed[$j]) continue;
                $slack = ($widths[$j]-$minColW[$j]);
                if($slack>=$overflowAmt && $slack>$donorSlack){ $donor=$j; $donorSlack=$slack; }
            }
            if($donor>=0){
                $take=(int)ceil($overflowAmt);
                $give=min($take,$widths[$donor]-$minColW[$donor]);
                if($give>0){
                    $widths[$donor]        -= $give;
                    $widths[$overflowIdx]  += $give;

                    $maxWArr[$donor]       = max(10, $widths[$donor]       - $padsArr[$donor]['L']       - $padsArr[$donor]['R']);
                    $maxWArr[$overflowIdx] = max(10, $widths[$overflowIdx] - $padsArr[$overflowIdx]['L'] - $padsArr[$overflowIdx]['R']);

                    $maxLn=$this->headMaxLinesFor($COLUMNS[$overflowIdx]['label'],$COLUMNS[$overflowIdx]['key']);
                    [$lines,$hsize,$blockH] = $computeLines($COLUMNS[$overflowIdx]['label'],$maxWArr[$overflowIdx],$colHeadSize[$overflowIdx],$maxLn);
                    $colHeadLines[$overflowIdx]=$lines; $colHeadSize[$overflowIdx]=$hsize; $colBlockH[$overflowIdx]=$blockH;

                    $maxLn2=$this->headMaxLinesFor($COLUMNS[$donor]['label'],$COLUMNS[$donor]['key']);
                    [$lines2,$hsize2,$blockH2] = $computeLines($COLUMNS[$donor]['label'],$maxWArr[$donor],$colHeadSize[$donor],$maxLn2);
                    $colHeadLines[$donor]=$lines2; $colHeadSize[$donor]=$hsize2; $colBlockH[$donor]=$blockH2;
                    $changed=true;
                }
            } else {
                $newSize=max(10,$colHeadSize[$overflowIdx]-1);
                if($newSize<$colHeadSize[$overflowIdx]){
                    $colHeadSize[$overflowIdx]=$newSize;
                    $maxLn=$this->headMaxLinesFor($COLUMNS[$overflowIdx]['label'],$COLUMNS[$overflowIdx]['key']);
                    [$lines,$hsize,$blockH] = $computeLines($COLUMNS[$overflowIdx]['label'],$maxWArr[$overflowIdx],$newSize,$maxLn);
                    $colHeadLines[$overflowIdx]=$lines; $colBlockH[$overflowIdx]=$blockH;
                    $changed=true;
                }
            }
        }
        foreach($COLUMNS as $i=>$col){
            $need=$colBlockH[$i] + (int)round(($SPC['HEAD_VPAD_TOP']+$SPC['HEAD_VPAD_BOTTOM'])*$S);
            if($need>$maxNeededHead) $maxNeededHead=$need;
        }
        $headRowH = max(
            (int)round($TBL['HEAD_ROW_BASE']*$S*$headScale) + (int)round(($SPC['HEAD_VPAD_TOP']+$SPC['HEAD_VPAD_BOTTOM'])*$S),
            (int)round($maxNeededHead*1.04)
        );

                $tries=0; $changed=true;
        while($changed && $tries<40){
            $tries++; $changed=false;
            $overflowIdx=-1; $overflowAmt=0;
            foreach($COLUMNS as $i=>$col){
                $lines=$colHeadLines[$i]; $hsize=$colHeadSize[$i];
                $worst=0;
                foreach($lines as $ln){
                    $w=$this->env->textWidth($hsize,$this->env->FONT_HEAD,$ln);
                    $over=$w-$maxWArr[$i]; if($over>$worst)$worst=$over;
                }
                if($worst>0 && $worst>$overflowAmt){ $overflowAmt=$worst; $overflowIdx=$i; }
            }
            if($overflowIdx<0) break;

            // Cari donor kolom yang bisa dikurangi
            $donor=-1; $donorSlack=0;
            foreach($COLUMNS as $j=>$col){
                if($j===$overflowIdx) continue;
                if($isFixed[$j]) continue;
                $slack = ($widths[$j]-$minColW[$j]);
                if($slack>=$overflowAmt && $slack>$donorSlack){ $donor=$j; $donorSlack=$slack; }
            }
            if($donor>=0){
                $take=(int)ceil($overflowAmt);
                $give=min($take,$widths[$donor]-$minColW[$donor]);
                if($give>0){
                    $widths[$donor]        -= $give;
                    $widths[$overflowIdx]  += $give;

                    $maxWArr[$donor]       = max(10, $widths[$donor]       - $padsArr[$donor]['L']       - $padsArr[$donor]['R']);
                    $maxWArr[$overflowIdx] = max(10, $widths[$overflowIdx] - $padsArr[$overflowIdx]['L'] - $padsArr[$overflowIdx]['R']);

                    $maxLn=$this->headMaxLinesFor($COLUMNS[$overflowIdx]['label'],$COLUMNS[$overflowIdx]['key']);
                    [$lines,$hsize,$blockH] = $computeLines($COLUMNS[$overflowIdx]['label'],$maxWArr[$overflowIdx],$colHeadSize[$overflowIdx],$maxLn);
                    $colHeadLines[$overflowIdx]=$lines; $colHeadSize[$overflowIdx]=$hsize; $colBlockH[$overflowIdx]=$blockH;

                    $maxLn2=$this->headMaxLinesFor($COLUMNS[$donor]['label'],$COLUMNS[$donor]['key']);
                    [$lines2,$hsize2,$blockH2] = $computeLines($COLUMNS[$donor]['label'],$maxWArr[$donor],$colHeadSize[$donor],$maxLn2);
                    $colHeadLines[$donor]=$lines2; $colHeadSize[$donor]=$hsize2; $colBlockH[$donor]=$blockH2;
                    $changed=true;
                }
            } else {
                $newSize=max(10,$colHeadSize[$overflowIdx]-1);
                if($newSize<$colHeadSize[$overflowIdx]){
                    $colHeadSize[$overflowIdx]=$newSize;
                    $maxLn=$this->headMaxLinesFor($COLUMNS[$overflowIdx]['label'],$COLUMNS[$overflowIdx]['key']);
                    [$lines,$hsize,$blockH] = $computeLines($COLUMNS[$overflowIdx]['label'],$maxWArr[$overflowIdx],$newSize,$maxLn);
                    $colHeadLines[$overflowIdx]=$lines; $colBlockH[$overflowIdx]=$blockH;
                    $changed=true;
                }
            }
        }

        // ==== FIT DINAMIS DENGAN DROP KOLOM BOCOR ====
        $sum = array_sum($widths);
        if ($sum > $tableW) {
            $cumulative = 0;
            $keepCount  = 0;
            $n          = count($COLUMNS);

            // tentukan sampai kolom ke berapa yang masih muat penuh di $tableW
            for ($i = 0; $i < $n; $i++) {
                $w = $widths[$i];
                if ($cumulative + $w > $tableW) {
                    break;
                }
                $cumulative += $w;
                $keepCount++;
            }

            if ($keepCount > 0 && $keepCount < $n) {

                // GLOBAL RULE:
                // - kalau yang ke-drop cuma 1 kolom paling kanan (keepCount == n-1),
                //   jangan drop apa-apa (biarkan sedikit overflow).
                // - kalau yang ke-drop 2 kolom atau lebih (keepCount <= n-2),
                //   baru kita potong supaya layout tetap rapi.
                if ($keepCount <= $n - 2) {
                    // potong semua struktur terkait kolom agar tetap sinkron
                    $COLUMNS      = array_slice($COLUMNS,      0, $keepCount);
                    $widths       = array_slice($widths,       0, $keepCount);
                    $padsArr      = array_slice($padsArr,      0, $keepCount, true);
                    $maxWArr      = array_slice($maxWArr,      0, $keepCount, true);
                    $isImg        = array_slice($isImg,        0, $keepCount, true);
                    $isFixed      = array_slice($isFixed,      0, $keepCount, true);
                    $minColW      = array_slice($minColW,      0, $keepCount, true);
                    $headerN      = array_slice($headerN,      0, $keepCount, true);
                    $bodyN        = array_slice($bodyN,        0, $keepCount, true);
                    $colHeadSize  = array_slice($colHeadSize,  0, $keepCount, true);
                    $colHeadLines = array_slice($colHeadLines, 0, $keepCount, true);
                    $colBlockH    = array_slice($colBlockH,    0, $keepCount, true);
                    $perImgPxW    = array_slice($perImgPxW,    0, $keepCount, true);
                    $perImgPxH    = array_slice($perImgPxH,    0, $keepCount, true);
                }
            }
        }
        // ==== END FIT DINAMIS DROP KOLOM ====

        foreach($COLUMNS as $i=>$col){
            $need=$colBlockH[$i] + (int)round(($SPC['HEAD_VPAD_TOP']+$SPC['HEAD_VPAD_BOTTOM'])*$S);
            if($need>$maxNeededHead) $maxNeededHead=$need;
        }
        $headRowH = max(
            (int)round($TBL['HEAD_ROW_BASE']*$S*$headScale) + (int)round(($SPC['HEAD_VPAD_TOP']+$SPC['HEAD_VPAD_BOTTOM'])*$S),
            (int)round($maxNeededHead*1.04)
        );


        // ==== Tinggi baris body (sinkron dgn tinggi foto & minimal 2 baris teks) ====
        $vpadTopPx = (int)round($SPC['BODY_VPAD_TOP']*$S);
        $vpadBotPx = (int)round($SPC['BODY_VPAD_BOTTOM']*$S);

        // tinggi dasar dari konfigurasi
        $rowH = (int)round($TBL['ROW_BASE']*$S*max(0.9,$TYPE['FONT_SCALE'])*$TYPE['BODY_SIZE_SCALE']*$cellScale)
               + $vpadTopPx + $vpadBotPx;

        // jaga supaya tidak lebih pendek dari tinggi foto
        $perImgPxH = isset($perImgPxH) ? $perImgPxH : [];
        $maxImgH = 0;
        foreach ($perImgPxH as $hPx) {
            $maxImgH = max($maxImgH, $hPx);
        }
        $minRowImg = $maxImgH + $vpadTopPx + $vpadBotPx;
        if ($rowH < $minRowImg) {
            $rowH = $minRowImg;
        }

        // ==== Maksimal baris body berdasarkan tinggi sel ====
        [$vhBody,] = $this->env->textMetrics($cellSize,$this->env->FONT_BODY);
        $gapBody   = (int)round($TYPE['LINE_GAP']*$S);

        // pastikan tinggi row minimal cukup untuk 2 baris teks
        $twoLinesNeed = 2 * $vhBody + $gapBody;              // tinggi 2 baris + 1 gap
        $minRowText   = $twoLinesNeed + $vpadTopPx + $vpadBotPx;
        if ($rowH < $minRowText) {
            $rowH = $minRowText;
        }

        // tinggi yang benar-benar bisa dipakai teks
        $availBodyH = $rowH - ($vpadTopPx + $vpadBotPx);

        // Berapa baris maksimal yang SECARA FISIK muat di tinggi sel
        $maxFitLines = max(
            1,
            (int)floor(($availBodyH + $gapBody) / max(1, $vhBody + $gapBody))
        );

        // Default: minimal 2 baris, maksimal 3 baris
        $maxBodyLines = min(3, max(2, $maxFitLines));

        // ==== Gambar header ====
        imagefilledrectangle($im,$x,$headerTopY,$x+$tableW,$headerTopY+$headRowH,$this->env->col['head']);
        imagesetthickness($im,2);
        $cx=$x; $y=$headerTopY;
        foreach($COLUMNS as $i=>$col){
            $w=$widths[$i];
            if($i>0 && empty($LAY['LIGHT_GRID'])) imageline($im,$cx,$y,$cx,$y+$headRowH,$this->env->col['headsep']);
            $pads=$padsArr[$i]; $maxW=$maxWArr[$i];
            $lines=$colHeadLines[$i]; $hsize=$colHeadSize[$i];
            [$lh,$ascH]=$this->env->textMetrics($hsize,$this->env->FONT_HEAD);
            $gap=max(2,(int)round($TYPE['LINE_GAP']*$this->env->S*($hsize/max(1,$TYPE['HEAD_SIZE']))));
            $blockH=$colBlockH[$i];
            $availH=$headRowH-(int)round(($SPC['HEAD_VPAD_TOP']+$SPC['HEAD_VPAD_BOTTOM'])*$this->env->S);
            $baseY=(int)round($y+(int)round($SPC['HEAD_VPAD_TOP']*$this->env->S)+(($availH-$blockH)/2)+$ascH);
            foreach($lines as $li=>$txt){
                $wTxt=$this->env->textWidth($hsize,$this->env->FONT_HEAD,$txt);
                $hx=$cx+$pads['L']+(int)((max(0,$maxW-$wTxt))/2);
                $hy=$baseY+($li*($lh+$gap));
                $this->env->drawHeaderText($hsize,$hx,$hy,$txt);
            }
            $cx+=$w;
        }
        if (empty($LAY['LIGHT_GRID'])) imageline($im,$x+$tableW,$y,$x+$tableW,$y+$headRowH,$this->env->col['headsep']);
        imagesetthickness($im,1); $y+=$headRowH;

        // ==== Render body ====
        $maxRows=(int)floor(($cardY2-(int)round($SPC['INNER_PAD']*$S)-$y)/$rowH);
        $outRows=min($total,$maxRows);

        for($ri=0;$ri<$outRows;$ri++){
            $dt=$rows[$ri]; if($ri%2==0)imagefilledrectangle($im,$x,$y,$x+$tableW,$y+$rowH,$zebra); $cx=$x;
            foreach($COLUMNS as $ci=>$col){
                $w=$widths[$ci]; $pads=$padsArr[$ci]; $maxPx=$w-$pads['L']-$pads['R'];
                $val=($col['key']==='no')?(string)($this->startIndex + $ri + 1):$this->getVal($dt,$col); // ← nomor global
                $isImage=in_array('image',$col['flags'],true);

                if($isImage){
                    $Wbox = isset($perImgPxW[$ci]) ? $perImgPxW[$ci] : 0;
                    $Hbox = isset($perImgPxH[$ci]) ? $perImgPxH[$ci] : 0;
                    $Wbox=min($Wbox,$maxPx);
                    $vx=$cx+$pads['L']; $vy=$y+(int)round($SPC['BODY_VPAD_TOP']*$S);

                    $drawn = false;
                    $usedRealPhoto = false;
                    $allowed = $this->allowImage($dt);

                    // 1) render foto asli bila allowed & path ada
                    if ($allowed && $val!==''){
                        $src = $this->resolvePath($val);
                        $thumb = $this->getThumb($src,$Wbox,$Hbox,(string)$IMG['IMG_FIT']);
                        if($thumb){
                            $tw=imagesx($thumb); $th=imagesy($thumb);
                            $tx=$vx+(int)floor(($Wbox-$tw)/2); $ty=$vy+(int)floor(($Hbox-$th)/2);
                            imagecopy($im,$thumb,$tx,$ty,0,0,$tw,$th);
                            $drawn = true;
                            $usedRealPhoto = true;
                        }
                    }

                    // 2) jika belum tergambar, pakai placeholder NO_IMAGE_PATH
                    if(!$drawn){
                        $fitNo = (string)($IMG['NO_IMAGE_FIT'] ?? $IMG['IMG_FIT'] ?? 'contain');
                        $thumb = $this->getNoImageThumb($Wbox, $Hbox, $fitNo);
                        if($thumb){
                            $tw=imagesx($thumb); $th=imagesy($thumb);
                            $tx=$vx+(int)floor(($Wbox-$tw)/2); $ty=$vy+(int)floor(($Hbox-$th)/2);
                            imagecopy($im,$thumb,$tx,$ty,0,0,$tw,$th);
                            $drawn = true;
                        } else {
                            $Wbox = max(12, $Wbox); $Hbox = max(12, $Hbox);
                            $this->drawFallbackBox($im, $vx, $vy, $Wbox, $Hbox);
                            $drawn = true;
                        }
                    }

                    // 3) frame opsional — HANYA untuk foto asli
                    if ((bool)$IMG['IMG_FRAME'] && $usedRealPhoto) {
                        [$bdR,$bdG,$bdB]=$this->env->hex2rgb('#CBD5E1');
                        imagerectangle($im,$vx,$vy,$vx+$Wbox,$vy+$Hbox,imagecolorallocate($im,$bdR,$bdG,$bdB));
                    }
                } else {
                    $isMulti = in_array('multiline',$col['flags'],true);
                    if($isMulti){
                        $lines=$this->env->wrapBody2($val,$maxPx,$cellSize,$this->env->FONT_BODY,$maxBodyLines); [$vh,$asc]=$this->env->textMetrics($cellSize,$this->env->FONT_BODY);
                        $gap=(int)round($TYPE['LINE_GAP']*$S); $blockH=($vh*count($lines))+($gap*max(0,count($lines)-1));
                        $availH=$rowH-(int)round(($SPC['BODY_VPAD_TOP']+$SPC['BODY_VPAD_BOTTOM'])*$S);
                        $baseY=(int)round($y+(int)round($SPC['BODY_VPAD_TOP']*$S)+(($availH-$blockH)/2)+$asc);
                        foreach($lines as $li=>$txt){$this->env->drawBodyText($cellSize,$cx+$pads['L'],$baseY+($li*($vh+$gap)),$txt);}
                    } else {
                        $val=$this->env->fitEllipsis($val,$maxPx,$cellSize,$this->env->FONT_BODY); [$vh,$asc]=$this->env->textMetrics($cellSize,$this->env->FONT_BODY);
                        $vy2=(int)round($y+(int)round($SPC['BODY_VPAD_TOP']*$S)+((( $rowH-(int)round(($SPC['BODY_VPAD_TOP']+$SPC['BODY_VPAD_BOTTOM'])*$S) )-$vh)/2)+$asc);
                        $this->env->drawBodyText($cellSize,$cx+$pads['L'],$vy2,$val);
                    }
                }

                if (empty($LAY['LIGHT_GRID'])) {
                    imageline($im,$cx+$w,$y,$cx+$w,$y+$rowH,$this->env->col['grid']);
                }
                $cx+=$w;
            }
            // garis bawah
            if (empty($LAY['LIGHT_GRID']) || ($ri % 2 == 1)) {
                imageline($im,$x,$y+$rowH,$x+$tableW,$y+$rowH,$this->env->col['grid']);
            }
            $y+=$rowH;
        }

        return ['im'=>$im,'W'=>$this->env->W,'H'=>$this->env->H,'outRows'=>$outRows,'total'=>$total];
    }
}

/* ====================== PUBLIC ====================== */
class SmdPngReport {
    private const DEFAULTS = [
        'page' => [
            'ORIENT'=>'portrait','DPI'=>300,'TM_BASE'=>28,'HEADER_H'=>120,
            'TITLE_DY'=>40,'TITLE_LINES'=>1,'GAP_TITLE_TABLE'=>30,
            'PRINT_SAFE_MM'=>10,
        ],
        'typography' => [
            'FONT_SCALE'=>1.35,
            'BODY_SIZE_SCALE'=>1.25,
            'TITLE_SIZE'=>40,
            'HEAD_SIZE'=>66,
            'CELL_SIZE'=>52,
            'TITLE_TABLE_GAP_FACTOR'=>1.0,
            'LINE_GAP'=>8,
            'LEVEL_STEP_PX'=>2,
            'BODY_LEVEL_BOOST'=>2,
        ],
        'colors' => ['PAPER_BG'=>'#F7F8FA','CARD_BG'=>'#FFFFFF','HEAD_BG'=>'#234457','HEAD_FG'=>'#FFFFFF','GRID'=>'#EDF2F7','TEXT'=>'#0F172A','MUTED'=>'#64748B'],
        'spacing' => ['PAD_L'=>22,'PAD_R'=>22,'PAD_L_COMPACT'=>12,'PAD_R_COMPACT'=>12,'INNER_PAD'=>18,'TABLE_SAFE'=>10,'BODY_VPAD_TOP'=>14,'BODY_VPAD_BOTTOM'=>14,'HEAD_VPAD_TOP'=>14,'HEAD_VPAD_BOTTOM'=>14],
        'table'  => ['ROW_BASE'=>120,'HEAD_ROW_BASE'=>140,'ZEBRA_LEVEL'=>0.25,'ROWS_PER_PAGE'=>11],
        'images' => [
            'IMG_ON'=>true,
            'IMG_FIT'=>'contain',
            'IMG_FRAME'=>false,
            'THUMB_W_MM'=>15,'THUMB_H_MM'=>15,'THUMB_RATIO'=>1.35,
            'DISK_THUMB'=>true,
            'THUMBS_DIR'=>'app://cache/png_thumbs',
            'THUMB_JPEG_QUALITY'=>78,
            'FAST_SCALE'=>true,
            'NO_IMAGE_PATH' => 'libraries/png/assets/no-images1.jpeg',
            'NO_IMAGE_STRIP_BG'     => true,
            'NO_IMAGE_STRIP_THRESH' => 18,
            'NO_IMAGE_FIT' => 'contain',
            'PER_COL' => [
                'foto_before_path' => ['W_MM' => 13, 'RATIO' => 0.82],
                'foto_after_path'  => ['W_MM' => 13, 'RATIO' => 0.82],
            ],
        ],
        'layout' => [
            'SHOW_CARD'=>false,
            'SHOW_TABLE_OUTLINE'=>false,
            'FULL_BLEED'=>true,
            'HEAD_EDGE_LINES'=>false,
            'SHOW_TABLE_OUTLINE_NOTE'=>false,
            'LIGHT_GRID'=>false,
        ],
        'columns'=>[
            '#'                         => 'no',
            'Tanggal'                   => 'tglinvoice',
            'Regional'                  => 'regional',
            'Area'                      => 'area',
            'Team Leader'               => 'teamleader',
            'Sales'                     => 'nama',
            'Jabatan'                   => 'jabatan',
            'Kode Toko'                 => 'kodetoko',
            'Toko'                      => 'toko',
            'Lokasi Display'            => 'lokasidisp',
            'Rak'                       => 'rak',
            'Foto Rak NDB Before'       => 'foto_before_path',
            'Foto Rak NDB After'        => 'foto_after_path',
            'Keterangan Rak NDB Before' => 'ket_rak_before',
        ],
    ];
    private const THEMES=[
        'default'=>[],
        'slate'=>['colors'=>['HEAD_BG'=>'#1F2937','HEAD_FG'=>'#FFFFFF','GRID'=>'#E5E7EB','TEXT'=>'#111827','MUTED'=>'#6B7280']],
        'emerald'=>['colors'=>['HEAD_BG'=>'#065F46','HEAD_FG'=>'#ECFDF5','GRID'=>'#D1FAE5','TEXT'=>'#064E3B','MUTED'=>'#10B981']]
    ];
    protected $opt=[],$list=[],$filter=[],$theme='default';

    public function __construct(array $options=[],string $theme='default'){
        if(!function_exists('imagecreatetruecolor'))throw new \RuntimeException('Ekstensi GD tidak aktif.');
        $this->theme=$theme?:'default'; $merged=$this->deepMerge(self::DEFAULTS,self::THEMES[$this->theme]??[],$options); $this->opt=$this->normalize($merged);
    }

    public function setData(array $list){$this->list=$list; return $this;}
    public function setFilter(array $filter){$this->filter=$filter; return $this;}

    // ==== Info baris & probe kapasitas ====
    public function getRowCount(): int { return is_array($this->list) ? count($this->list) : 0; }
    public function hasMoreThanRows(int $n = 10): bool { return $this->getRowCount() > $n; }
    public function rowsInfo(int $threshold = 10): array {
        $total = $this->getRowCount();
        return ['total'=>$total,'threshold'=>$threshold,'is_over'=>($total>$threshold)];
    }
    public function pageCapacityProbe(): int {
        $rows = is_array($this->list)?array_values($this->list):[];
        $envA = new _SmdPngEnv($this->opt);
        $probe = (new _SmdPngRenderer($envA,$rows,$this->filter,0,count($rows)))->render();
        $cap = max(1,(int)($probe['outRows'] ?? 1));
        if(!empty($probe['im'])) imagedestroy($probe['im']);
        return $cap; // ← kapasitas aktual (tidak dipotong RPP)
    }

    // ==== Parsing query sederhana ====
    public static function truthy($v):bool{$v=strtolower((string)$v);return in_array($v,['1','true','yes','y','on',''],true);}
    public static function parseRequest(array $q):array{
        $opt=[
            'images'=>[
                'IMG_ON'=>isset($q['img'])?self::truthy($q['img']):true,
                'IMG_FIT'=>isset($q['img_fit'])&&in_array(strtolower($q['img_fit']),['contain','cover'],true)?strtolower($q['img_fit']):'contain',
                'IMG_FRAME'=>isset($q['img_frame'])?self::truthy($q['img_frame']):false,
                'THUMB_RATIO'=>isset($q['thumb_ratio'])?(float)$q['thumb_ratio']:1.35,
                'DISK_THUMB'=>isset($q['disk_thumb'])?self::truthy($q['disk_thumb']):null,
                'THUMBS_DIR'=>isset($q['thumbs_dir'])?(string)$q['thumbs_dir']:null,
                'THUMB_JPEG_QUALITY'=>isset($q['thumb_q'])?max(30,min(95,(int)$q['thumb_q'])):null,
                'FAST_SCALE'=>isset($q['fast'])?self::truthy($q['fast']):null,
                'NO_IMAGE_FIT'=>isset($q['no_image_fit'])&&in_array(strtolower($q['no_image_fit']),['contain','cover'],true)?strtolower($q['no_image_fit']):null,
            ],
            'typography'=>[
                'FONT_SCALE'=>isset($q['font_scale'])?max(0.7,min(3.0,(float)$q['font_scale'])):1.35,
                'BODY_SIZE_SCALE'=>isset($q['body_size_scale'])?max(0.7,min(3.0,(float)$q['body_size_scale'])):1.25,
                'LINE_GAP'=>isset($q['line_gap'])?(int)$q['line_gap']:8,
                'LEVEL_STEP_PX'=> isset($q['level_step']) ? max(1,min(6,(int)$q['level_step'])) : 2,
                'BODY_LEVEL_BOOST'=> isset($q['body_boost']) ? max(0,min(6,(int)$q['body_boost'])) : 2,
            ],
            'page'=>[
                'DPI'=>isset($q['dpi'])?max(72,min(1200,(int)$q['dpi'])):300,
                'ORIENT'=>isset($q['orient'])&&in_array(strtolower($q['orient']),['portrait','landscape'],true)?strtolower($q['orient']):'portrait',
                'HEADER_H'=>isset($q['header_h'])?(int)$q['header_h']:(self::DEFAULTS['page']['HEADER_H']??120),
                'TITLE_DY'=>isset($q['title_dy'])?(int)$q['title_dy']:(self::DEFAULTS['page']['TITLE_DY']??40),
                'TITLE_LINES'=>isset($q['title_lines'])?max(0,min(5,(int)$q['title_lines'])):(self::DEFAULTS['page']['TITLE_LINES']??1),
                'GAP_TITLE_TABLE'=>isset($q['gap_title_table'])?(int)$q['gap_title_table']:(self::DEFAULTS['page']['GAP_TITLE_TABLE']??30),
                'PRINT_SAFE_MM'=>isset($q['print_safe_mm'])?max(0,min(30,(int)$q['print_safe_mm'])):null,
            ],
            'layout'=>[
                'SHOW_CARD'=>isset($q['card'])?self::truthy($q['card']):false,
                'SHOW_TABLE_OUTLINE'=>isset($q['outline'])?self::truthy($q['outline']):false,
                'FULL_BLEED'=>isset($q['full_bleed'])?self::truthy($q['full_bleed']):true,
                'HEAD_EDGE_LINES' => isset($q['head_edge_lines']) ? self::truthy($q['head_edge_lines']) : false,
                'LIGHT_GRID'=>isset($q['light_grid'])?self::truthy($q['light_grid']):null,
            ],
            'table'=>[
                'ROWS_PER_PAGE'=>isset($q['rpp'])?max(1,min(200,(int)$q['rpp'])):null,
            ],
        ];
        if(isset($q['img_mm'])){$mm=max(8,min(200,(float)$q['img_mm'])); $opt['images']['THUMB_W_MM']=$mm; $opt['images']['THUMB_H_MM']=$mm;}
        else{ if(isset($q['thumb_w']))$opt['images']['THUMB_W_MM']=max(8,min(200,(float)$q['thumb_w'])); if(isset($q['thumb_h']))$opt['images']['THUMB_H_MM']=max(8,min(200,(float)$q['thumb_h']));}
        if(!empty($q['fonts_dir']))$opt['fonts_dir']=(string)$q['fonts_dir'];

        // Override dimensi per kolom via query
        if (!isset($opt['images']['PER_COL'])) $opt['images']['PER_COL'] = [];
        if (isset($q['photo_mm'])) { $mm = max(8, min(200, (float)$q['photo_mm'])); $opt['images']['PER_COL']['foto_before_path']['W_MM']=$mm; $opt['images']['PER_COL']['foto_after_path']['W_MM']=$mm; }
        if (isset($q['before_mm'])) { $mm = max(8, min(200, (float)$q['before_mm'])); $opt['images']['PER_COL']['foto_before_path']['W_MM']=$mm; }
        if (isset($q['after_mm']))  { $mm = max(8, min(200, (float)$q['after_mm']));  $opt['images']['PER_COL']['foto_after_path']['W_MM']=$mm; }
        if (isset($q['before_ratio'])) { $r = max(0.6, min(3.0, (float)$q['before_ratio'])); $opt['images']['PER_COL']['foto_before_path']['RATIO']=$r; }
        if (isset($q['after_ratio']))  { $r = max(0.6, min(3.0, (float)$q['after_ratio']));  $opt['images']['PER_COL']['foto_after_path']['RATIO']=$r; }

        $theme=isset($q['theme'])?(string)$q['theme']:'default'; $mode=isset($q['mode'])?strtolower((string)$q['mode']):''; $filename=trim((string)($q['filename']??''));
        return [$opt,$theme,$filename,$mode];
    }

    public function setOptions(array $options){
        $this->opt = $this->normalize($this->deepMerge($this->opt, $options));
        return $this;
    }

    private function pageSuffix_of($pageIndex1, int $total): string {
        $digits = strlen((string)$total);
        return '_' . sprintf('%0'.$digits.'d_of_%0'.$digits.'d', (int)$pageIndex1, $total);
    }

    public function renderImage():array{
        $env=new _SmdPngEnv($this->opt);
        $rpp = (int)($this->opt['table']['ROWS_PER_PAGE'] ?? 11);
        $all = is_array($this->list)?array_values($this->list):[];
        $slice = array_slice($all, 0, $rpp);
        $res=(new _SmdPngRenderer($env,$slice,$this->filter,0,count($all)))->render();
        return ['im'=>$res['im'],'W'=>$res['W'],'H'=>$res['H'],'outRows'=>$res['outRows']??null,'total'=>$res['total']??null];
    }

    // === render semua halaman (paged) — FIX: offset += outRows ===
    private function renderAllPages(): array {
        $pages=[]; $offset=0;
        $rows = is_array($this->list)?array_values($this->list):[];
        $N = count($rows); $loopCounter=0;

        while($offset < $N && $loopCounter < 100){
            $loopCounter++;
            $env  = new _SmdPngEnv($this->opt);
            $slice= array_slice($rows,$offset);
            $page = (new _SmdPngRenderer($env,$slice,$this->filter,$offset,$N))->render(); // ← teruskan offset & total
            $pages[] = $page;

            // KUNCI: maju sejumlah baris yang benar-benar tergambar
            $drawn = max(1,(int)($page['outRows'] ?? 1));
            $offset += $drawn;
        }
        return $pages;
    }

    // === render semua halaman → base64 (untuk mode json) ===
    public function renderAllPagesBase64(int $quality = 6): array
    {
        $pages = $this->renderAllPages();
        $out   = [];
        $index = 0;

        foreach ($pages as $pg) {
            $im = $pg['im'] ?? null;
            if (!is_resource($im) && !($im instanceof \GdImage)) {
                continue;
            }

            ob_start();
            imagepng($im, null, $quality);
            $pngData = ob_get_clean();
            imagedestroy($im);

            $out[] = [
                'index'  => $index,
                'base64' => base64_encode($pngData),
                'width'  => $pg['W'] ?? null,
                'height' => $pg['H'] ?? null,
            ];
            $index++;
        }

        return $out;
    }

    public function getDownloadFilename():string{
        $date=!empty($this->filter['dateto'])?date('Y-m-d',strtotime($this->filter['dateto'])):date('Y-m-d');
        return "Laporan_Activity_Smd_Tanggal_".str_replace('-','',$date).".png";
    }

    private function buildPngName(string $base, string $pageSuffix = '', int $dupIndex = 0): string {
        $name = $base . $pageSuffix;
        if ($dupIndex > 0) $name .= ' (' . $dupIndex . ')';
        return $name . '.png';
    }
    private function findUniqueNames(string $dir, string $base, array $pageSuffixes): array {
        $dup = 0;
        while (true) {
            $candidates = []; $conflict=false;
            $suffixes = empty($pageSuffixes) ? [''] : $pageSuffixes;
            foreach ($suffixes as $suf) {
                $fn=$this->buildPngName($base,$suf,$dup);
                $abs=rtrim($dir,'/').'/'.$fn;
                $candidates[] = $fn;
                if (file_exists($abs)) { $conflict = true; break; }
            }
            if (!$conflict) return [$dup, $candidates];
            $dup++; if ($dup > 9999) { return [$dup, $candidates]; }
        }
    }

    // ===== Embed pHYs (DPI) ke file PNG =====
    private function setPngDPI(string $file, int $dpi = 300): void {
        $data = @file_get_contents($file);
        if ($data === false) return;

        if (strpos($data, "pHYs") !== false) return;

        $ppm = (int) round($dpi / 0.0254);
        $ppmb = pack("N", $ppm) . pack("N", $ppm) . "\x01"; // unit meter
        $chunkData = "pHYs" . $ppmb;
        $len  = pack("N", strlen($ppmb));
        $crc  = pack("N", crc32($chunkData));
        $chunk = $len . $chunkData . $crc;

        $sig = "\x89PNG\x0D\x0A\x1A\x0A";
        if (substr($data, 0, 8) !== $sig) return;
        $ihdr_len = unpack("N", substr($data, 8, 4))[1];
        $ihdr_total = 12 + $ihdr_len; // len+type+data+crc
        $insert_at = 8 + $ihdr_total;

        $new = substr($data, 0, $insert_at) . $chunk . substr($data, $insert_at);
        @file_put_contents($file, $new);
    }

    // ==== Output/save helpers ====
    public function outputPng($gdIm,int $quality=6):void{
        if(!is_resource($gdIm)&&!($gdIm instanceof \GdImage))throw new \InvalidArgumentException('Bukan image GD.');
        while(ob_get_level()>0){@ob_end_clean();}
        header('X-Content-Type-Options: nosniff'); header('Content-Type: image/png');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0'); header('Pragma: no-cache');
        imagepng($gdIm,null,$quality); imagedestroy($gdIm); exit;
    }

    public function saveToFile($gdIm,string $absPath,int $quality=6):array{
        if(!is_resource($gdIm)&&!($gdIm instanceof \GdImage))return ['ok'=>false,'error'=>'Bukan image GD'];
        $dir=dirname($absPath); if(!is_dir($dir))@mkdir($dir,0775,true);
        $ok=imagepng($gdIm,$absPath,$quality); imagedestroy($gdIm);
        if ($ok) { $this->setPngDPI($absPath, (int)($this->opt['page']['DPI'] ?? 300)); }
        return $ok?['ok'=>true,'abs_path'=>$absPath]:['ok'=>false,'error'=>'Gagal menulis file'];
    }

    public function saveToDownloads(string $filename,int $quality=6):array{
        if(str_ends_with(strtolower($filename),'.png')) $filename=substr($filename,0,-4);
        $filename=preg_replace('/[^\w\-.]+/','_',$filename);

        $rowsInfo   = $this->rowsInfo();
        $capacity   = $this->pageCapacityProbe(); // informatif
        $pages      = $this->renderAllPages();
        $totalPages = count($pages);

        $root=defined('FCPATH')?FCPATH:rtrim($_SERVER['DOCUMENT_ROOT']??'.','/').'/';
        $dir=rtrim($root,'/').'/downloads/png';
        if(!is_dir($dir))@mkdir($dir,0775,true);

        $ci=function_exists('get_instance')?get_instance():null;
        if($ci&&method_exists($ci,'config')){$base=rtrim((string)$ci->config->item('base_url'),'/');}
        else{$scheme=(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off')?'https':'http'; $host=$_SERVER['HTTP_HOST']??'localhost'; $base=$scheme.'://'.$host;}

        if($totalPages<=0) return ['ok'=>false,'error'=>'Tidak ada halaman untuk disimpan'];

        $pageSuffixes = [];
        if ($totalPages > 1) for ($i = 1; $i <= $totalPages; $i++) $pageSuffixes[] = $this->pageSuffix_of($i, $totalPages);

        list($dupIndex, $uniqueNames) = $this->findUniqueNames($dir, $filename, $pageSuffixes);

        if($totalPages===1){
            $finalName = $uniqueNames[0];
            $abs=$dir.'/'.$finalName;
            $res=$this->saveToFile($pages[0]['im'],$abs,$quality); 
            if(!$res['ok']) return $res;
            $url=$base.'/downloads/png/'.$finalName;
            return [
                'ok'=>true,'abs_path'=>$abs,'file_url'=>$url,'http_url'=>$url,
                'rows_info'=>$rowsInfo,'page_capacity'=>$capacity,'pages'=>1,'dup_index'=>$dupIndex
            ];
        }

        $saved=[]; $urls=[];
        for($i=0;$i<$totalPages;$i++){
            $finalName = $uniqueNames[$i];
            $abs=$dir.'/'.$finalName;
            $res=$this->saveToFile($pages[$i]['im'],$abs,$quality); 
            if(!$res['ok']) return $res;
            $url=$base.'/downloads/png/'.$finalName;
            $saved[]=$abs; $urls[]=$url;
        }
        return [
            'ok'=>true,
            'abs_paths'=>$saved,'file_urls'=>$urls,'http_urls'=>$urls,
            'file_url'=>$urls[0],'http_url'=>$urls[0],
            'pages'=>$totalPages,'rows_info'=>$rowsInfo,'page_capacity'=>$capacity,'dup_index'=>$dupIndex
        ];
    }

    // ==== Utils ====
    private function deepMerge(...$arrays){$out=[]; foreach($arrays as $arr)foreach($arr as $k=>$v){ if($k==='columns'){$out[$k]=$v;continue;} $out[$k]=(is_array($v)&&isset($out[$k])&&is_array($out[$k]))?$this->deepMerge($out[$k],$v):$v;} return $out;}
    private function clamp($v,$min,$max){return max($min,min($max,$v));}
    private function isAssocArray(array $a):bool{ if($a===[])return false; return array_keys($a)!==range(0,count($a)-1);}
    private function labelFromKey(string $key):string{$key=trim($key); if($key==='')return ''; if(strtolower($key)==='no')return '#';
        $key=preg_replace('/(?<!^)[A-Z]/',' $0',$key); $key=str_replace(['_','-'],' ',$key); $key=preg_replace('/\s+/',' ',$key); return ucwords(strtolower($key));}
    private function normalizeColumnsFlexible($cols):array{
        if(!is_array($cols)||empty($cols))return $this->normalizeColumnsFlexible(self::DEFAULTS['columns']); $out=[];
        if($this->isAssocArray($cols)){
            foreach($cols as $k=>$v){
                if(is_string($k)&&is_string($v)){ $label=trim((string)$k); $key=trim((string)$v); $flags=($key==='no')?['compact']:[];
                    if($label===''&&$key!=='')$label=$this->labelFromKey($key); $out[]=['label'=>$label,'key'=>$key,'flags'=>$flags]; continue; }
                if(is_string($k)&&is_array($v)){ $key=trim($k);
                    $label=(isset($v['label'])&&is_string($v['label']))?trim($v['label']):$this->labelFromKey($key);
                    $flags=[]; if(isset($v['flags'])){$flags=is_array($v['flags'])?$v['flags']:(is_string($v['flags'])?array_filter(array_map('trim',explode('|',$v['flags'])),'strlen'):[]);}
                    if($key==='no'&&empty($flags))$flags=['compact']; $out[]=['label'=>$label,'key'=>$key,'flags'=>$flags]; continue; }
                if(is_array($v)&&isset($v['label'],$v['key'])){$out[]=['label'=>(string)$v['label'],'key'=>(string)$v['key'],'flags'=>isset($v['flags'])&&is_array($v['flags'])?$v['flags']:[]];}
            }
        } else {
            foreach($cols as $it){
                if(is_array($it)&&isset($it['label'],$it['key'])){$out[]=['label'=>(string)$it['label'],'key'=>(string)$it['key'],'flags'=>isset($it['flags'])&&is_array($it['flags'])?$it['flags']:[]];}
                elseif(is_array($it)&&count($it)>=2&&isset($it[0],$it[1])){$out[]=['label'=>(string)$it[0],'key'=>(string)$it[1],'flags'=>isset($it[2])&&is_array($it[2])?$it[2]:[]];}
            }
        }
        if(empty($out))return $this->normalizeColumnsFlexible(self::DEFAULTS['columns']);
        foreach($out as &$c){if(!isset($c['flags'])||!is_array($c['flags']))$c['flags']=[]; $c['flags']=array_values(array_unique(array_map('strval',$c['flags'])));} unset($c);
        return $out;
    }
    private function normalize(array $options):array{
        $options['page']['ORIENT']=in_array($options['page']['ORIENT'],['portrait','landscape'],true)?$options['page']['ORIENT']:'portrait';
        $options['page']['DPI']=$this->clamp((int)$options['page']['DPI'],72,1200);
        foreach(['TM_BASE','HEADER_H','TITLE_DY','TITLE_LINES','GAP_TITLE_TABLE','PRINT_SAFE_MM'] as $k)$options['page'][$k]=(int)$options['page'][$k];
        $options['page']['TITLE_LINES']=(int)$this->clamp($options['page']['TITLE_LINES'],0,5);
        $options['page']['GAP_TITLE_TABLE']=(int)$this->clamp($options['page']['GAP_TITLE_TABLE'],0,300);
        $options['page']['PRINT_SAFE_MM']=(int)$this->clamp((int)($options['page']['PRINT_SAFE_MM'] ?? 10),0,50);

        $options['typography']['FONT_SCALE']=$this->clamp((float)$options['typography']['FONT_SCALE'],0.7,3.0);
        $options['typography']['BODY_SIZE_SCALE']=$this->clamp((float)$options['typography']['BODY_SIZE_SCALE'],0.7,3.0);
        foreach(['TITLE_SIZE','HEAD_SIZE','CELL_SIZE'] as $k)$options['typography'][$k]=$this->clamp((int)$options['typography'][$k],8,200);
        $options['typography']['TITLE_TABLE_GAP_FACTOR']=$this->clamp((float)$options['typography']['TITLE_TABLE_GAP_FACTOR'],0.0,4.0);
        $options['typography']['LINE_GAP']=(int)$this->clamp((int)$options['typography']['LINE_GAP'],0,64);
        $options['typography']['LEVEL_STEP_PX']    = (int)$this->clamp((int)($options['typography']['LEVEL_STEP_PX'] ?? 2), 1, 12);
        $options['typography']['BODY_LEVEL_BOOST'] = (int)$this->clamp((int)($options['typography']['BODY_LEVEL_BOOST'] ?? 0), 0, 12);

        foreach(['PAD_L','PAD_R','PAD_L_COMPACT','PAD_R_COMPACT','INNER_PAD','TABLE_SAFE','BODY_VPAD_TOP','BODY_VPAD_BOTTOM','HEAD_VPAD_TOP','HEAD_VPAD_BOTTOM'] as $k)$options['spacing'][$k]=(int)$this->clamp((int)$options['spacing'][$k],0,300);
        $options['table']['ROW_BASE']=(int)$this->clamp((int)$options['table']['ROW_BASE'],24,600);
        $options['table']['HEAD_ROW_BASE']=(int)$this->clamp((int)$options['table']['HEAD_ROW_BASE'],24,600);
        $options['table']['ZEBRA_LEVEL']=(float)$this->clamp((float)$options['table']['ZEBRA_LEVEL'],0.0,1.0);
        $options['table']['ROWS_PER_PAGE']=(int)$this->clamp((int)($options['table']['ROWS_PER_PAGE'] ?? 11),1,200);

        $options['images']['IMG_ON']=(bool)$options['images']['IMG_ON'];
        $options['images']['IMG_FIT']=in_array($options['images']['IMG_FIT'],['contain','cover'],true)?$options['images']['IMG_FIT']:'contain';
        $options['images']['IMG_FRAME']=(bool)$options['images']['IMG_FRAME'];
        if(isset($options['images']['DISK_THUMB']) && $options['images']['DISK_THUMB']===null) unset($options['images']['DISK_THUMB']);
        if(!isset($options['images']['THUMBS_DIR']) || !is_string($options['images']['THUMBS_DIR'])) $options['images']['THUMBS_DIR']='app://cache/png_thumbs';
        $options['images']['THUMB_JPEG_QUALITY']=isset($options['images']['THUMB_JPEG_QUALITY'])?max(30,min(95,(int)$options['images']['THUMB_JPEG_QUALITY'])):78;
        $options['images']['FAST_SCALE']=isset($options['images']['FAST_SCALE'])?(bool)$options['images']['FAST_SCALE']:true;

        // clamp dimensi & ratio
        $options['images']['THUMB_W_MM']=(float)$this->clamp((float)$options['images']['THUMB_W_MM'],8,200);
        $options['images']['THUMB_H_MM']=(float)$this->clamp((float)$options['images']['THUMB_H_MM'],8,200);
        $options['images']['THUMB_RATIO']=(float)$this->clamp((float)$options['images']['THUMB_RATIO'],0.8,3.0);
        if(isset($options['images']['PER_COL']) && is_array($options['images']['PER_COL'])){
            foreach($options['images']['PER_COL'] as $k=>&$v){
                if(isset($v['W_MM'])) $v['W_MM']=(float)$this->clamp((float)$v['W_MM'],8,200);
                if(isset($v['RATIO'])) $v['RATIO']=(float)$this->clamp((float)$v['RATIO'],0.6,3.0);
            } unset($v);
        }

        $options['layout']['SHOW_CARD']=isset($options['layout']['SHOW_CARD'])?(bool)$options['layout']['SHOW_CARD']:false;
        $options['layout']['SHOW_TABLE_OUTLINE']=isset($options['layout']['SHOW_TABLE_OUTLINE'])?(bool)$options['layout']['SHOW_TABLE_OUTLINE']:false;
        $options['layout']['FULL_BLEED']=isset($options['layout']['FULL_BLEED'])?(bool)$options['layout']['FULL_BLEED']:true;
        $options['layout']['HEAD_EDGE_LINES']=isset($options['layout']['HEAD_EDGE_LINES'])?(bool)$options['layout']['HEAD_EDGE_LINES']:false;
        $options['layout']['LIGHT_GRID']=isset($options['layout']['LIGHT_GRID'])?(bool)$options['layout']['LIGHT_GRID']:false;

        if(!$options['layout']['SHOW_CARD'])$options['colors']['CARD_BG']=$options['colors']['PAPER_BG'];

        $options['columns']=(!isset($options['columns'])||!is_array($options['columns'])||empty($options['columns']))?$this->normalizeColumnsFlexible(self::DEFAULTS['columns']):$this->normalizeColumnsFlexible($options['columns']);
        return $options;
    }
}
