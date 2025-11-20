<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Library: SmdPngReportLandscape
 */

if (!function_exists('str_ends_with')) {
    function str_ends_with($haystack,$needle){
        $len=strlen($needle);
        return $len===0?true:substr($haystack,-$len)===$needle;
    }
}

/** Dependency: normalize_rak_multiline() di helper png_helper.php */
if (!function_exists('normalize_rak_multiline')) {
    if (function_exists('get_instance')) {
        $CI = get_instance();
        if ($CI && method_exists($CI, 'load')) { $CI->load->helper('png'); }
    }
}

/* ====================== ENV (LANDSCAPE) ====================== */
class _SmdPngEnvL {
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
        $findFont=function($name)use($fontsDir){
            foreach([
                $fontsDir.'/'.$name,
                $fontsDir.'/dejavu-fonts-ttf-2.37/ttf/'.$name,
                $fontsDir.'/dejavu-fonts-ttf-2.37/'.$name
            ] as $p){
                if(is_string($p)&&file_exists($p))return $p;
            }
            return null;
        };
        $ttfReg =$findFont('OpenSans-Regular.ttf')?:$findFont('DejaVuSans.ttf');
        $ttfSemi=$findFont('OpenSans-Semibold.ttf')?:$findFont('DejaVuSans-Bold.ttf');
        $ttfBold=$findFont('OpenSans-Bold.ttf')?:$findFont('DejaVuSans-Bold.ttf');
        if(!$ttfReg&&!$ttfSemi&&!$ttfBold)throw new \RuntimeException('Font TTF tidak ditemukan di: '.$fontsDir);
        $this->FONT_TITLE=$ttfReg?:$ttfSemi?:$ttfBold;
        $this->FONT_HEAD =($ttfBold?:$ttfSemi)?:$ttfReg;
        $this->FONT_BODY =($ttfSemi?:$ttfBold)?:$ttfReg;

        $this->fontId[$this->FONT_TITLE]='T';
        $this->fontId[$this->FONT_HEAD] ='H';
        $this->fontId[$this->FONT_BODY] ='B';

        // ==== Canvas ====
        $this->im=imagecreatetruecolor($this->W,$this->H);
        imagealphablending($this->im,true);
        imagesavealpha($this->im,true);

        // ==== Colors ====
        $C=$opt['colors'];
        [$pbR,$pbG,$pbB]=$this->hex2rgb($C['PAPER_BG']);
        [$cR,$cG,$cB]=$this->hex2rgb($C['CARD_BG']);
        [$hR,$hG,$hB]=$this->hex2rgb($C['HEAD_BG']);
        [$hFR,$hFG,$hFB]=$this->hex2rgb($C['HEAD_FG']);
        [$gR,$gG,$gB]=$this->hex2rgb($C['GRID']);
        [$tR,$tG,$tB]=$this->hex2rgb($C['TEXT']);
        [$mR,$mG,$mB]=$this->hex2rgb($C['MUTED']);
        $this->rgb['head']=[$hR,$hG,$hB];

        $this->col['paper']  = imagecolorallocate($this->im,$pbR,$pbG,$pbB);
        $this->col['card']   = imagecolorallocate($this->im,$cR,$cG,$cB);
        $this->col['head']   = imagecolorallocate($this->im,$hR,$hG,$hB);
        $this->col['headfg'] = imagecolorallocate($this->im,$hFR,$hFG,$hFB);
        $this->col['grid']   = imagecolorallocate($this->im,$gR,$gG,$gB);
        $this->col['text']   = imagecolorallocate($this->im,$tR,$tG,$tB);
        $this->col['muted']  = imagecolorallocate($this->im,$mR,$mG,$mB);
        $this->col['headsep']= imagecolorallocate($this->im,255,255,255);

        // ==== Paper fill ====
        imagefilledrectangle($this->im,0,0,$this->W,$this->H,$this->col['paper']);
    }

    public function mm2px($mm){return (int)round($mm/25.4*(int)$this->opt['page']['DPI']);}
    public function hex2rgb($h){
        $h=ltrim($h,'#');
        if(strlen($h)===3)$h=$h[0].$h[0].$h[1].$h[1].$h[2].$h[2];
        return [hexdec(substr($h,0,2)),hexdec(substr($h,2,2)),hexdec(substr($h,4,2))];
    }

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
        $t=(string)$t;
        if($t===''||$this->textWidth($sz,$f,$t)<=$max)return $t;
        $lo=1;$hi=mb_strlen($t,'UTF-8');$best='';
        while($lo<=$hi){
            $mid=($lo+$hi)>>1;
            $sub=mb_substr($t,0,$mid,'UTF-8').'…';
            if($this->textWidth($sz,$f,$sub)<=$max){$best=$sub;$lo=$mid+1;}
            else{$hi=$mid-1;}
        }
        return $best?:mb_substr($t,0,1,'UTF-8').'…';
    }

    // HEADER GLOBAL: maksimal 2 baris (2 kata pertama di baris 1, sisanya di baris 2)
    public function wrapHead2($label,$max,$sz,$font,$maxLines=2){
        $t = trim((string)$label);
        if ($t === '') return [''];

        $maxLines = max(1, (int)$maxLines);
        if ($maxLines === 1) {
            return [$this->fitEllipsis($t, $max, $sz, $font)];
        }

        $t = preg_replace('/\s+/u', ' ', $t);
        $words = preg_split('/\s+/u', $t) ?: [];
        $wc = count($words);

        if ($wc <= 1) {
            return [$this->fitEllipsis($t, $max, $sz, $font)];
        }
        if ($wc === 2) {
            return [
                $this->fitEllipsis($words[0], $max, $sz, $font),
                $this->fitEllipsis($words[1], $max, $sz, $font),
            ];
        }
        $line1 = $words[0].' '.$words[1];
        $line2 = implode(' ', array_slice($words, 2));

        $out = [
            $this->fitEllipsis($line1, $max, $sz, $font),
            $this->fitEllipsis($line2, $max, $sz, $font),
        ];
        return array_slice($out, 0, $maxLines);
    }

    /** Body wrapper (maks 2 baris) — hormati newline untuk kolom Rak. */
    public function wrapBody2($t,$max,$sz,$font){
        $t = trim((string)$t); if ($t === '') return [''];
        if (strpos($t, "\n") !== false || strpos($t, "\r") !== false) {
            $parts = preg_split("/\r\n|\r|\n/", $t); $out=[];
            foreach ($parts as $p) {
                $p=trim($p); if ($p==='') continue;
                $out[]=$this->fitEllipsis($p,$max,$sz,$font);
                if (count($out)>=2) break;
            }
            if (!empty($out)) return $out;
        }
        if (strpos($t,' ') !== false) {
            $p = preg_split('/\s+/u', $t, 2) ?: [$t,''];
            return [
                $this->fitEllipsis($p[0],$max,$sz,$font),
                $this->fitEllipsis($p[1],$max,$sz,$font)
            ];
        }
        $out=[''];
        foreach (preg_split('//u', $t, -1, PREG_SPLIT_NO_EMPTY) as $ch) {
            $try=$out[count($out)-1].$ch;
            if ($this->textWidth($sz,$f=$this->FONT_BODY,$try) <= $max) $out[count($out)-1]=$try;
            else {
                if (count($out) === 2) {
                    $out[1]=$this->fitEllipsis($out[1],$max,$sz,$f);
                    return $out;
                }
                $out[]=$ch;
            }
        }
        return $out;
    }

    /**
     * Wrapper teks fleksibel (dipakai untuk Keterangan Rak NDB dan kolom teks panjang lain).
     *
     * - Bungkus berdasarkan lebar pixel ($max)
     * - Hormati $maxLines (diturunkan dari tinggi baris)
     * - Hanya baris terakhir yang diberi ellipsis kalau masih kepanjangan
     */
    public function wrapRakKet2($t, $max, $sz, $font, $maxLines = 4)
    {
        // Normalisasi isi
        $t = trim((string)$t);
        if ($t === '') return [''];

        // Hilangkan newline → jadi satu baris, dan rapikan spasi
        $t = preg_replace("/[\r\n]+/u", " ", $t);
        $t = preg_replace("/\s+/u", " ", $t);

        $words = preg_split('/\s+/u', $t) ?: [];
        if (count($words) === 0) return [''];

        // Pastikan minimal 1 baris
        $maxLines = max(1, (int)$maxLines);

        $lines   = [''];   // array baris
        $lineIdx = 0;      // index baris aktif

        foreach ($words as $w) {
            $w = trim($w);
            if ($w === '') continue;

            // Coba tambah kata ke baris sekarang
            $candidate = ($lines[$lineIdx] === '') ? $w : $lines[$lineIdx] . ' ' . $w;

            // Kalau masih muat, simpan ke baris aktif
            if ($this->textWidth($sz, $font, $candidate) <= $max) {
                $lines[$lineIdx] = $candidate;
                continue;
            }

            // Tidak muat di baris aktif
            if ($lineIdx + 1 >= $maxLines) {
                // Sudah di baris terakhir → paksa fit dengan ellipsis
                $lines[$lineIdx] = $this->fitEllipsis($candidate, $max, $sz, $font);
                break;
            }

            // Pindah ke baris baru
            $lineIdx++;
            $lines[$lineIdx] = $w;
        }

        // Pastikan semua elemen string
        foreach ($lines as &$ln) {
            $ln = (string)$ln;
        }
        unset($ln);

        return $lines;
    }

    // ==== Draw text helpers ====
    public function drawHeaderText($size,$x,$y,$txt){
        if($this->FONT_HEAD!==$this->FONT_TITLE){
            imagettftext($this->im,$size,0,$x,$y,$this->col['headfg'],$this->FONT_HEAD,$txt);
        } else {
            $soft=imagecolorallocatealpha($this->im,255,255,255,10);
            foreach([[1,0],[-1,0],[0,1],[0,-1],[2,0],[-2,0],[0,2],[-0,2]] as $o)
                imagettftext($this->im,$size,0,$x+$o[0],$y+$o[1],$soft,$this->FONT_TITLE,$txt);
            imagettftext($this->im,$size,0,$x,$y,$this->col['headfg'],$this->FONT_TITLE,$txt);
        }
    }
    public function drawBodyText($size,$x,$y,$txt){
        if($this->FONT_BODY!==$this->FONT_TITLE){
            imagettftext($this->im,$size,0,$x,$y,$this->col['text'],$this->FONT_BODY,$txt);
        } else {
            $soft=imagecolorallocatealpha($this->im,15,23,42,100);
            foreach([[1,0],[-1,0],[0,1],[0,-1]] as $o)
                imagettftext($this->im,$size,0,$x+$o[0],$y+$o[1],$soft,$this->FONT_TITLE,$txt);
            imagettftext($this->im,$size,0,$x,$y,$this->col['text'],$this->FONT_TITLE,$txt);
        }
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

/* ====================== RENDERER (LANDSCAPE) ====================== */
class _SmdPngRendererL {
    private $env,$list,$filter;

    private $thumbMem = [];
    private $thumbOrder = [];
    private $thumbMemLimit = 64;

    private $pathCache = [];
    private $noImgThumbCache = [];

    private $startIndex = 0;
    private $globalTotal = 0;

    public function __construct(_SmdPngEnvL $env,array $list,array $filter, int $startIndex = 0, int $globalTotal = 0){
        $this->env=$env; $this->list=$list; $this->filter=$filter;
        $this->startIndex = max(0, $startIndex);
        $this->globalTotal = $globalTotal > 0 ? $globalTotal : (is_array($list)?count($list):0);
    }

    /**
     * Ambil nilai string untuk sebuah kolom dari $row (object/array aman).
     */
    private function getVal($row, array $col): string{
        $key = isset($col['key']) ? (string)$col['key'] : '';
        if ($key === '') return '';

        $val = null;
        if (is_array($row)) {
            if (array_key_exists($key, $row))                 $val = $row[$key];
            elseif (array_key_exists(strtolower($key), $row)) $val = $row[strtolower($key)];
        } else {
            if (isset($row->$key))                            $val = $row->$key;
            elseif (isset($row->{strtolower($key)}))          $val = $row->{strtolower($key)};        }
        if ($val === null) return '';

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

    /** Hanya izinkan gambar rak NDB jika teks rak menyatakan "Ada" dan "Rak NDB" */
    private function allowImage($row):bool{
        $src = '';

        if (is_object($row)) {
            if (isset($row->rak))               $src = (string)$row->rak;
            elseif (isset($row->RAK))           $src = (string)$row->RAK;
            elseif (isset($row->ket_rak_before))$src = (string)$row->ket_rak_before;
        } elseif (is_array($row)) {
            if (isset($row['rak']))               $src = (string)$row['rak'];
            elseif (isset($row['RAK']))           $src = (string)$row['RAK'];
            elseif (isset($row['ket_rak_before']))$src = (string)$row['ket_rak_before'];
        }

        $s = mb_strtolower(trim(preg_replace('/\s+/u',' ', $src)), 'UTF-8');
        if ($s === '') return false;

        if (preg_match('/\b(tidak ada|tidak|tdk|tak|no|ga|gak|nggak|bukan|none|null)\b/u', $s)) return false;

        $hasAda = preg_match('/\bada\b/u', $s);
        $hasNdb = preg_match('/\b(rak\s*ndb|ndb)\b/u', $s);
        return (bool)($hasAda && $hasNdb);
    }

    /** Pecah nilai tanggal jadi 2 bagian: [YYYY-MM-, DD] */
    private function splitDateParts(string $val): array
    {
        $val = trim($val);
        if ($val === '') return [];

        $ts = @strtotime($val);
        if ($ts) {
            $y = date('Y', $ts);
            $m = date('m', $ts);
            $d = date('d', $ts);
            return [$y . '-' . $m . '-', $d];
        }

        if (preg_match('~^(\d{4})-(\d{1,2})-(\d{1,2})$~', $val, $m)) {
            $y  = $m[1];
            $mm = sprintf('%02d', $m[2]);
            $dd = sprintf('%02d', $m[3]);
            return ["{$y}-{$mm}-", $dd];
        }

        if (strpos($val, '-') !== false) {
            $pos  = strrpos($val, '-');
            $head = substr($val, 0, $pos + 1);
            $tail = substr($val, $pos + 1);
            return [trim($head), trim($tail)];
        }

        return [$val];
    }

    /** Deteksi apakah kolom ini kolom tanggal */
    private function isDateColumn(array $col): bool
    {
        $k   = strtolower($col['key'] ?? '');
        $lbl = strtolower($col['label'] ?? '');

        if ($k === 'tglinvoice') return true;
        if ($k !== '' && (strpos($k, 'tgl') === 0 || strpos($k, 'tanggal') !== false)) return true;
        if ($lbl !== '' && (strpos($lbl, 'tgl') === 0 || strpos($lbl, 'tanggal') !== false)) return true;

        return false;
    }

    /** Format isi tanggal jadi 2 baris */
    private function formatDateLines(string $val, int $maxPx, int $fontSize): array
    {
        $parts = $this->splitDateParts($val);
        if (empty($parts)) return [''];

        $out = [];
        foreach ($parts as $p) {
            $out[] = $this->env->fitEllipsis($p, $maxPx, $fontSize, $this->env->FONT_BODY);
        }
        return $out;
    }

    /** Resolver path relatif/URL → absolut (dengan cache) */
    private function resolvePath(string $p): string {
        $p = trim($p);
        if ($p === '') return '';
        if (isset($this->pathCache[$p])) return $this->pathCache[$p];

        if (preg_match('~^https?://~i', $p)) {
            $urlParts = @parse_url($p);
            $host = $urlParts['host'] ?? '';
            $path = $urlParts['path'] ?? '';

            $baseHost = '';
            if (function_exists('get_instance')) {
                $ci = @get_instance();
                if ($ci && isset($ci->config)) {
                    $b = rtrim((string)$ci->config->item('base_url'), '/');
                    if ($b !== '') {
                        $bp = @parse_url($b);
                        if (!empty($bp['host'])) $baseHost = $bp['host'];
                    }
                }
            }
            $serverHost = $_SERVER['HTTP_HOST'] ?? '';

            $sameHost = ($host === '' ||
                         $host === $serverHost ||
                         ($baseHost !== '' && $host === $baseHost));

            if ($sameHost && $path !== '') {
                $root = defined('FCPATH')
                    ? rtrim(FCPATH, '/\\')
                    : rtrim($_SERVER['DOCUMENT_ROOT'] ?? '.', '/\\');

                $relPath = ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path), DIRECTORY_SEPARATOR);
                $cand = $root . DIRECTORY_SEPARATOR . $relPath;

                if (is_file($cand)) {
                    return $this->pathCache[$p] = $cand;
                }
            }

            return $this->pathCache[$p] = $p;
        }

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
        $sub = isset($opt['THUMBS_DIR']) && is_string($opt['THUMBS_DIR']) ? trim($opt['THUMBS_DIR']) : 'downloads/thumbs';

        if (preg_match('~^([A-Za-z]:[\\\\/]|/|\\\\)~', $sub)) {
            $dir = $sub;
        } elseif (strpos($sub, 'app://') === 0) {
            $rel  = ltrim(substr($sub, 6), '/\\');
            $base = defined('APPPATH') ? rtrim(APPPATH, '/\\') : __DIR__ ;
            $dir  = $base . DIRECTORY_SEPARATOR . $rel;
        } else {
            $root = defined('FCPATH') ? FCPATH : rtrim($_SERVER['DOCUMENT_ROOT'] ?? '.', '/').'/';
            $dir  = rtrim($root,'/\\') . DIRECTORY_SEPARATOR . ltrim($sub, '/\\');
        }

        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        return $dir;
    }
    private function diskThumbKey($srcPath,$w,$h,$fit): string { return md5($srcPath.'|'.$w.'|'.$h.'|'.$fit); }
    private function diskThumbPath($srcPath,$w,$h,$fit): string { return $this->thumbsDir().'/'.$this->diskThumbKey($srcPath,$w,$h,$fit).'.jpg'; }
    private function loadDiskThumb($srcPath,$w,$h,$fit) {
        $p=$this->diskThumbPath($srcPath,$w,$h,$fit);
        if (is_file($p)) return @imagecreatefromjpeg($p) ?: null;
        return null;
    }
    private function saveDiskThumb($gd,$srcPath,$w,$h,$fit,$quality=78) {
        $p=$this->diskThumbPath($srcPath,$w,$h,$fit);
        @imagejpeg($gd,$p,$quality);
        return $p;
    }

    private function memGet($key){
        if(isset($this->thumbMem[$key]))return $this->thumbMem[$key];
        return null;
    }
    private function memPut($key,$gd){
        $this->thumbMem[$key]=$gd; $this->thumbOrder[]=$key;
        if(count($this->thumbOrder)>$this->thumbMemLimit){
            $old=array_shift($this->thumbOrder);
            if(isset($this->thumbMem[$old]) && (is_resource($this->thumbMem[$old]) || $this->thumbMem[$old] instanceof \GdImage)){
                @imagedestroy($this->thumbMem[$old]);
            }
            unset($this->thumbMem[$old]);
        }
    }

    /** Ambil nilai path gambar (bisa key alternatif) */
    private function getImageVal($row, array $col): string
    {
        $val = $this->getVal($row, $col);
        if (trim($val) !== '') return trim($val);
        return trim($val);
    }

    private function getThumb($srcPath,$w,$h,$fit){
        if(!$srcPath) return null;
        $key=$this->diskThumbKey($srcPath,$w,$h,$fit);

        $mem=$this->memGet($key);
        if($mem) return $mem;

        if(!empty($this->env->opt['images']['DISK_THUMB'])){
            $d=$this->loadDiskThumb($srcPath,$w,$h,$fit);
            if($d){ $this->memPut($key,$d); return $d; }
        }

        $src=$this->env->imgFrom($srcPath); if(!$src) return null;
        $sw=imagesx($src); $sh=imagesy($src);
        if($sw<=0 || $sh<=0){ imagedestroy($src); return null; }
        $scale=($fit==='contain')?min($w/$sw,$h/$sh):max($w/$sw,$h/$sh);
        $tw=max(1,(int)floor($sw*$scale)); $th=max(1,(int)floor($sh*$scale));
        $thumb=imagecreatetruecolor($tw,$th);
        imagealphablending($thumb,true); imagesavealpha($thumb,true);

        $fast = !empty($this->env->opt['images']['FAST_SCALE']);
        if($fast){ imagecopyresized($thumb,$src,0,0,0,0,$tw,$th,$sw,$sh); }
        else     { imagecopyresampled($thumb,$src,0,0,0,0,$tw,$th,$sw,$sh); }
        imagedestroy($src);

        if(!empty($this->env->opt['images']['DISK_THUMB'])){
            $q = (int)($this->env->opt['images']['THUMB_JPEG_QUALITY'] ?? 78);
            $this->saveDiskThumb($thumb,$srcPath,$w,$h,$fit,$q);
        }

        $this->memPut($key,$thumb);
        return $thumb;
    }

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
        return 2;
    }

    private function drawFallbackBox($im, $x, $y, $w, $h) {
        $bg  = imagecolorallocatealpha($im, 226, 232, 240, 0);
        $bd  = imagecolorallocate($im, 203, 213, 225);
        $tx  = imagecolorallocate($im, 100, 116, 139);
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
            // perlakuan khusus untuk ket_rak_before/after dihapus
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
        $titleW=$this->env->textWidth($titleSize,$this->env->FONT_TITLE,$title);
        [$titleLineH,$titleAsc]=$this->env->textMetrics($titleSize,$this->env->FONT_TITLE);
        $extraTitleShift=(int)round(((int)($this->env->opt['page']['TITLE_LINES']??0))*$titleLineH*1.2);
        $titleX=(int)(($this->env->W-$titleW)/2);
        $titleY=$cardY1+(int)round($this->env->opt['page']['TITLE_DY']*$S)+$extraTitleShift+$titleAsc;
        imagettftext($im,$titleSize,0,$titleX,$titleY,$this->env->col['text'],$this->env->FONT_TITLE,$title);

        // ==== Area tabel ====
        $innerPadPx  = (int)round($SPC['INNER_PAD'] * $S);
        $tableSafePx = (int)round($SPC['TABLE_SAFE'] * $S);

        $gapPx  = (int)round(($opt['page']['GAP_TITLE_TABLE'] ?? 30) * $S);
        $minGap = (int)round(max(16, $titleLineH * 0.95));
        $y = $titleY + max($gapPx, $minGap);
        $headerTopY = $y;

        // batas area tabel di dalam card
        $outerLeft  = $cardX1 + $innerPadPx;
        $outerRight = $cardX2 - $innerPadPx - $tableSafePx;

        // posisi awal tabel (sementara mulai dari kiri area tabel)
        $x = $outerLeft;

        // lebar maksimum tabel di dalam card
        $tableMaxW = $outerRight - $outerLeft;
        // akan di-set ulang setelah hitung kolom
        $tableW = $tableMaxW;

        // ==== Zebra ====
        [$cR,$cG,$cB]=$this->env->hex2rgb($COLORS['CARD_BG']);
        $delta=(int)round(14+$TBL['ZEBRA_LEVEL']*70);
        $zebra=imagecolorallocate($im,max(0,$cR-$delta),max(0,$cG-$delta),max(0,$cB-$delta));

        // ==== Data & sample ====
        $rows=is_array($this->list)?array_values($this->list):[];
        $sample=array_slice($rows,0,min(80,count($rows)));
        $total=count($rows);

        // flag: data sedikit → tabel boleh compact (tidak dipaksa full lebar)
        $isFewRows = !empty($LAY['COMPACT_WHEN_FEW_ROWS'])
            && ($total <= (int)($LAY['FEW_ROWS_THRESHOLD'] ?? 10));

        // ==== Padding & perkiraan kebutuhan kolom ====
        $getPads=function($flags,$factor)use($S,$SPC){
            $isCompact=in_array('compact',$flags,true);
            $baseL=$isCompact?$SPC['PAD_L_COMPACT']:$SPC['PAD_L'];
            $baseR=$isCompact?$SPC['PAD_R_COMPACT']:$SPC['PAD_R'];
            return [
                'L'=>(int)round($baseL*$factor*$S),
                'R'=>(int)round($baseR*$factor*$S)
            ];
        };
        $estimateTwo=function($label,$sz,$font){
            $E=$this->env; $t=trim((string)$label); if($t==='')return 0;
            $words=preg_split('/\s+/u',$t) ?: [''];
            if(count($words)<2)return $E->textWidth($sz,$font,$t);
            $best=PHP_INT_MAX;
            for($i=1,$n=count($words);$i<$n;$i++){
                $left =implode(' ',array_slice($words,0,$i));
                $right=implode(' ',array_slice($words,$i));
                $w=max($E->textWidth($sz,$font,$left),$E->textWidth($sz,$font,$right));
                if($w<$best)$best=$w;
            }
            return (int)ceil($best*1.02);
        };

        $padFactor=1.0;
        $headSize=(int)round($TYPE['HEAD_SIZE']*$S*$TYPE['FONT_SCALE']);

        $cellBase = (int)round($TYPE['CELL_SIZE']*$S*$TYPE['FONT_SCALE']*$TYPE['BODY_SIZE_SCALE']);
        $cellBump = (int)round(($TYPE['LEVEL_STEP_PX'] ?? 2) * ($TYPE['BODY_LEVEL_BOOST'] ?? 0));
        $cellSize = $cellBase + $cellBump;

        // ==== PERKIRAAN LEBAR KOL0M ====
        $measure=function($headSz,$cellSz,$padFactor)use($COLUMNS,$sample,$getPads,$estimateTwo){
            static $mem = [];
            $mk = $headSz.'|'.$cellSz.'|'.sprintf('%.3f',$padFactor);
            if(isset($mem[$mk])) return $mem[$mk];
            $needs=[]; $headerN=[]; $bodyN=[]; $E=$this->env;
            foreach($COLUMNS as $i=>$col){
                $pads   = $getPads($col['flags'],$padFactor);
                $isImage= in_array('image',$col['flags'],true);
                $isDate = $this->isDateColumn($col);
                $hNeed=min(
                    max(1,$E->textWidth($headSz,$E->FONT_HEAD,$col['label'])),
                    max(1,$estimateTwo($col['label'],$headSz,$E->FONT_HEAD))
                );
                if ($col['key']==='no') {
                    $digits = strlen((string)max($this->globalTotal, 9));
                    $probe  = str_repeat('8', $digits);
                    $bNeed  = (int)ceil($E->textWidth($cellSz, $E->FONT_BODY, $probe)) + (int)round(4 * $E->S);
                } elseif($isImage) {
                    $bNeed=1;
                } else {
                    $bNeed = 1;
                    $isFlex = (!$isImage && ($col['key'] !== 'no'));

                    foreach($sample as $s){
                        $txt = $this->getVal($s,$col);
                        if ($txt === '') continue;

                        if ($isDate) {
                            $parts = $this->splitDateParts($txt);
                            if (empty($parts)) $parts = [$txt];
                            foreach ($parts as $p) {
                                $w = $E->textWidth($cellSz, $E->FONT_BODY, $p);
                                if ($w > $bNeed) $bNeed = $w;
                            }
                        } elseif ($isFlex) {
                            $txt   = preg_replace('/\s+/u',' ', trim($txt));
                            $words = preg_split('/\s+/u', $txt) ?: [];
                            $wc    = count($words);

                            if ($wc === 1) {
                                $w = $E->textWidth($cellSz, $E->FONT_BODY, $words[0]);
                                if ($w > $bNeed) $bNeed = $w;
                            } elseif ($wc === 2) {
                                $w1 = $E->textWidth($cellSz, $E->FONT_BODY, $words[0]);
                                $w2 = $E->textWidth($cellSz, $E->FONT_BODY, $words[1]);
                                $maxW = max($w1, $w2);
                                if ($maxW > $bNeed) $bNeed = $maxW;
                            } else {
                                $line1 = implode(' ', array_slice($words, 0, 2));
                                $line2 = implode(' ', array_slice($words, 2));
                                $w1 = $E->textWidth($cellSz, $E->FONT_BODY, $line1);
                                $w2 = $E->textWidth($cellSz, $E->FONT_BODY, $line2);
                                $maxW = max($w1, $w2);
                                if ($maxW > $bNeed) $bNeed = $maxW;
                            }
                        } else {
                            $w = $E->textWidth($cellSz, $E->FONT_BODY, $txt);
                            if ($w > $bNeed) $bNeed = $w;
                        }
                    }
                }
                $needCore=max($hNeed,$bNeed);

                $headerN[$i]=$hNeed; $bodyN[$i]=$needCore;
                $needs[$i]=(int)ceil($needCore+$pads['L']+$pads['R']);
            }
            return $mem[$mk]=[$needs,array_sum($needs),$headerN,$bodyN];
        };

        [$widths,$sum,$headerN,$bodyN]=$measure($headSize,$cellSize,$padFactor);
        $sum=array_sum($widths);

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

        $origHead=$headSize; $origCell=$cellBase;

        // MIN (jika preset 12pt aktif, nilai ini terisi)
        $minHeadPx = (int)($TYPE['MIN_HEAD_PX'] ?? 12);
        $minCellPx = (int)($TYPE['MIN_CELL_PX'] ?? 12);

        // (Auto-shrink font & padding dimatikan)

        $cellScale=($origCell>0)?($cellSize/$origCell):1.0;
        $headScale=($origHead>0)?($headSize/$origHead):1.0;

        $colHeadSize = []; $colHeadLines = []; $colBlockH = [];
        $computeLines = function($label,$maxW,$baseSize,$maxLines) use ($minHeadPx) {
            $size = $baseSize; $minSize = max($minHeadPx, (int)round($baseSize*0.72));
            while ($size >= $minSize) {
                $lines = $this->env->wrapHead2($label,$maxW,$size,$this->env->FONT_HEAD,$maxLines);
                [$lh,] = $this->env->textMetrics($size,$this->env->FONT_HEAD);
                $gap = max(2,(int)round($this->env->opt['typography']['LINE_GAP']*$this->env->S*($size/max(1,$this->env->opt['typography']['HEAD_SIZE']))));
                $ok = true;
                foreach ($lines as $ln) {
                    if ($this->env->textWidth($size,$this->env->FONT_HEAD,$ln) > $maxW) { $ok=false; break; }
                }
                if ($ok) {
                    $blockH = ($lh*count($lines))+($gap*max(0,count($lines)-1));
                    return [$lines,$size,$blockH,$lh,$gap];
                }
                $size -= 1;
            }
            $size = $minSize;
            $lines = $this->env->wrapHead2($label,$maxW,$size,$this->env->FONT_HEAD,$maxLines);
            [$lh,] = $this->env->textMetrics($size,$this->env->FONT_HEAD);
            $gap = max(2,(int)round($this->env->opt['typography']['LINE_GAP']*$this->env->S*($size/max(1,$this->env->opt['typography']['HEAD_SIZE']))));
            $blockH = ($lh*count($lines))+($gap*max(0,count($lines)-1));
            return [$lines,$size,$blockH,$lh,$gap];
        };

        $maxNeededHead = 0;
        $padsArr=[];$maxWArr=[];$isImg=[];$isFixed=[];
        foreach($COLUMNS as $i=>$col){
            $padsArr[$i]=$getPads($col['flags'],$padFactor);
            $maxWArr[$i]=max(10,$widths[$i]-$padsArr[$i]['L']-$padsArr[$i]['R']);
            $isImg[$i]=in_array('image',$col['flags'],true);
            $isFixed[$i]=$isImg[$i];
            $maxLn=$this->headMaxLinesFor($col['label'],$col['key']);
            [$lines,$hsize,$blockH] = $computeLines($col['label'],$maxWArr[$i],$headSize,$maxLn);
            $colHeadSize[$i]=$hsize; $colHeadLines[$i]=$lines; $colBlockH[$i]=$blockH;
            $need=$blockH + (int)round(($SPC['HEAD_VPAD_TOP']+$SPC['HEAD_VPAD_BOTTOM'])*$S);
            if($need>$maxNeededHead) $maxNeededHead=$need;
        }

        // batas minimal lebar kolom (guard) – pastikan header & isi tetap terbaca
        $minColW = [];
        foreach ($COLUMNS as $i => $c) {
            $pads = $padsArr[$i];

            // kebutuhan minimal dari header & body (tanpa dipaksa ellipsis)
            $needHeader = isset($headerN[$i]) ? (int)$headerN[$i] : 0;
            $needBody   = isset($bodyN[$i])   ? (int)$bodyN[$i]   : 0;
            $coreMin    = max($needHeader, $needBody, 0);

            // base minimum: padding + sedikit buffer
            $baseMin = $pads['L'] + $pads['R'] + 8;

            // kolom nomor butuh sedikit ekstra
            if (($c['key'] ?? '') === 'no') {
                $baseMin = max($baseMin, $pads['L'] + $pads['R'] + 14);
            }

            // kolom gambar: minimal selebar thumbnail
            if (!empty($isImg[$i]) && isset($perImgPxW[$i])) {
                $baseMin = max($baseMin, $pads['L'] + $pads['R'] + $perImgPxW[$i]);
            }

            // lebar minimal kolom = max(base, kebutuhan header/body + padding)
            $minColW[$i] = max($baseMin, $coreMin + $pads['L'] + $pads['R']);
        }

        // ==== FIT DINAMIS: shrink wajar dulu, kalau masih overflow baru slice (maks 18 kolom) ====
        $sum = array_sum($widths);
        if ($sum > $tableMaxW) {
            $need = $sum - $tableMaxW;

            // batas shrink wajar: minimal 85% dari lebar sekarang,
            // tapi TIDAK BOLEH di bawah minColW (supaya header tidak jadi ".....")
            $shrinkLimitFactor = 0.85;
            $targetMin = [];

            foreach ($widths as $i => $w) {
                $minByRatio    = (int)round($w * $shrinkLimitFactor);
                $targetMin[$i] = max($minColW[$i] ?? 0, $minByRatio);
            }

            // Hitung total ruang yang bisa dikurangi tanpa melewati batas wajar
            $totalShrinkable = 0;
            foreach ($widths as $i => $w) {
                $room = max(0, $w - $targetMin[$i]);
                $totalShrinkable += $room;
            }

            if ($totalShrinkable > 0) {
                $needShrink = min($need, $totalShrinkable);

                // distribusikan pengurangan proporsional
                foreach ($widths as $i => $w) {
                    $room = max(0, $w - $targetMin[$i]);
                    if ($room <= 0) continue;

                    $share  = $room / $totalShrinkable;
                    $reduce = (int)floor($needShrink * $share);
                    if ($reduce <= 0) continue;

                    $widths[$i] = max($targetMin[$i], $w - $reduce);
                }

                // kalau masih ada selisih kecil karena pembulatan, kurangi 1px per kolom
                $sumAfter = array_sum($widths);
                if ($sumAfter > $tableMaxW) {
                    $overflow = $sumAfter - $tableMaxW;
                    while ($overflow > 0) {
                        $changed = false;
                        foreach ($widths as $i => $w) {
                            if ($widths[$i] > $targetMin[$i]) {
                                $widths[$i]--;
                                $overflow--;
                                $changed = true;
                                if ($overflow <= 0) break;
                            }
                        }
                        if (!$changed) break; // sudah mentok ke targetMin
                    }
                }
            }

            // cek lagi: kalau setelah shrink wajar masih overflow → slice kolom dari kanan
            $sumAfter = array_sum($widths);
            if ($sumAfter > $tableMaxW) {
                $maxColsLocal = 18;

                $keepCount  = 0;
                $cumulative = 0;
                $n          = count($COLUMNS);

                for ($i = 0; $i < $n; $i++) {
                    if ($maxColsLocal > 0 && $keepCount >= $maxColsLocal) break;

                    // gunakan target minimum (supaya header utuh) sebagai basis cek
                    $wMin = $targetMin[$i] ?? max($minColW[$i] ?? 0, $widths[$i]);
                    if ($cumulative + $wMin > $tableMaxW) break;

                    $cumulative += $wMin;
                    $keepCount++;
                }

                if ($keepCount <= 0) $keepCount = 1;

                if ($keepCount < $n) {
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
        // ==== END FIT DINAMIS ====

        // Setelah kolom fix: tentukan lebar tabel final
        $sum = array_sum($widths);
        if ($isFewRows && $sum < $tableMaxW) {
            // data sedikit → tabel boleh compact (tidak dipaksa full card)
            $tableW = $sum;
        } else {
            // normal → batasi ke lebar maksimum card
            $tableW = min($sum, $tableMaxW);
        }

        // Center-kan tabel di dalam area [outerLeft .. outerRight]
        if ($tableW < $tableMaxW) {
            // ada sisa lebar → bagi dua kiri–kanan
            $x = $outerLeft + (int)floor(($tableMaxW - $tableW) / 2);
        } else {
            // kalau sudah mentok, pakai batas kiri area tabel
            $x = $outerLeft;
        }

        // hitung ulang tinggi header berdasarkan lebar final
        $maxNeededHead = 0;
        foreach($COLUMNS as $i=>$col){
            $pads = $padsArr[$i];
            $maxWArr[$i] = max(10,$widths[$i]-$pads['L']-$pads['R']);

            $maxLn=$this->headMaxLinesFor($col['label'],$col['key']);
            $baseSize = $colHeadSize[$i];
            [$lines,$hsize,$blockH] = $computeLines($col['label'],$maxWArr[$i],$baseSize,$maxLn);
            $colHeadLines[$i]=$lines; $colHeadSize[$i]=$hsize; $colBlockH[$i]=$blockH;

            $need = $blockH + (int)round(($SPC['HEAD_VPAD_TOP']+$SPC['HEAD_VPAD_BOTTOM'])*$S);
            if($need>$maxNeededHead) $maxNeededHead=$need;
        }

        $headRowH = max(
            (int)round($TBL['HEAD_ROW_BASE']*$S*$headScale) +
            (int)round(($SPC['HEAD_VPAD_TOP']+$SPC['HEAD_VPAD_BOTTOM'])*$S),
            (int)round($maxNeededHead*1.04)
        );

        $rowH=(int)round($TBL['ROW_BASE']*$S*max(0.9,$TYPE['FONT_SCALE'])*$TYPE['BODY_SIZE_SCALE']*$cellScale)
              +(int)round($SPC['BODY_VPAD_TOP']*$S)+(int)round($SPC['BODY_VPAD_BOTTOM']*$S);
        $maxImgH = 0; foreach($perImgPxH as $hPx) $maxImgH=max($maxImgH,$hPx);
        $minRow = $maxImgH + (int)round(($SPC['BODY_VPAD_TOP']+$SPC['BODY_VPAD_BOTTOM'])*$S);
        if($rowH<$minRow) $rowH=$minRow;

        imagefilledrectangle($im,$x,$headerTopY,$x+$tableW,$headerTopY+$headRowH,$this->env->col['head']);
        imagesetthickness($im,2);
        $cx=$x; $y=$headerTopY;
        foreach($COLUMNS as $i=>$col){
            $w=$widths[$i];
            if($i>0 && empty($LAY['LIGHT_GRID']))
                imageline($im,$cx,$y,$cx,$y+$headRowH,$this->env->col['headsep']);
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
        if (empty($LAY['LIGHT_GRID']))
            imageline($im,$x+$tableW,$y,$x+$tableW,$y+$headRowH,$this->env->col['headsep']);
        imagesetthickness($im,1); $y+=$headRowH;

        // ==========================
        // BATAS BARIS PER HALAMAN
        // ==========================
        $maxRows = (int)floor(($cardY2-(int)round($SPC['INNER_PAD']*$S)-$y)/$rowH);

        // Hormati ROWS_PER_PAGE dari config (kalau >0)
        $rpp = (int)($TBL['ROWS_PER_PAGE'] ?? 0);
        if ($rpp > 0) {
            $maxRows = min($maxRows, $rpp);
        }
        // Batas keras: maksimal 18 baris per halaman agar tidak dijejelin
        $maxRows = min($maxRows, 18);

        $outRows = min($total, $maxRows);
        // ==========================

        for($ri=0;$ri<$outRows;$ri++){
            $dt=$rows[$ri];
            if($ri%2==0)imagefilledrectangle($im,$x,$y,$x+$tableW,$y+$rowH,$zebra);
            $cx=$x;
            foreach($COLUMNS as $ci=>$col){
                $w=$widths[$ci]; $pads=$padsArr[$ci]; $maxPx=$w-$pads['L']-$pads['R'];
                $isImage=in_array('image',$col['flags'],true);

                if($isImage){
                    $val = $this->getImageVal($dt, $col);

                    $Wbox = isset($perImgPxW[$ci]) ? $perImgPxW[$ci] : 0;
                    $Hbox = isset($perImgPxH[$ci]) ? $perImgPxH[$ci] : 0;
                    $Wbox=min($Wbox,$maxPx);
                    $vx=$cx+$pads['L']; $vy=$y+(int)round($SPC['BODY_VPAD_TOP']*$S);

                    $drawn = false;
                    $usedRealPhoto = false;

                    $isRakImg = in_array($col['key'], ['foto_rak_before_path','foto_rak_after_path'], true);
                    $allowed = $isRakImg ? $this->allowImage($dt) : true;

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

                    if ((bool)$IMG['IMG_FRAME'] && $usedRealPhoto) {
                        [$bdR,$bdG,$bdB]=$this->env->hex2rgb('#CBD5E1');
                        imagerectangle($im,$vx,$vy,$vx+$Wbox,$vy+$Hbox,imagecolorallocate($im,$bdR,$bdG,$bdB));
                    }
                } else {
                    $val=($col['key']==='no')
                        ? (string)($this->startIndex + $ri + 1)
                        : $this->getVal($dt,$col);

                    $isMulti = in_array('multiline',$col['flags'],true);
                    if($isMulti){
                        $isDate = $this->isDateColumn($col);

                        [$vh,$asc]=$this->env->textMetrics($cellSize,$this->env->FONT_BODY);
                        $gap=(int)round($TYPE['LINE_GAP']*$S);
                        $availH=$rowH-(int)round(($SPC['BODY_VPAD_TOP']+$SPC['BODY_VPAD_BOTTOM'])*$S);

                        if ($isDate) {
                            $lines = $this->formatDateLines($val, $maxPx, $cellSize);
                        } else {
                            $maxLinesByHeight = max(
                                2,
                                min(6, (int)floor( ($availH + $gap) / max(1,$vh + $gap) ))
                            );

                            $lines = $this->env->wrapRakKet2(
                                $val,
                                $maxPx,
                                $cellSize,
                                $this->env->FONT_BODY,
                                $maxLinesByHeight
                            );
                        }

                        $blockH=($vh*count($lines))+($gap*max(0,count($lines)-1));
                        $baseY=(int)round($y+(int)round($SPC['BODY_VPAD_TOP']*$S)+(($availH-$blockH)/2)+$asc);
                        foreach($lines as $li=>$txt){
                            $this->env->drawBodyText($cellSize,$cx+$pads['L'],$baseY+($li*($vh+$gap)),$txt);
                        }
                    } else {
                        $val=$this->env->fitEllipsis($val,$maxPx,$cellSize,$this->env->FONT_BODY);
                        [$vh,$asc]=$this->env->textMetrics($cellSize,$this->env->FONT_BODY);
                        $vy2=(int)round(
                            $y+(int)round($SPC['BODY_VPAD_TOP']*$S)
                            +((( $rowH-(int)round(($SPC['BODY_VPAD_TOP']+$SPC['BODY_VPAD_BOTTOM'])*$S) )-$vh)/2)
                            +$asc
                        );
                        $this->env->drawBodyText($cellSize,$cx+$pads['L'],$vy2,$val);
                    }
                }

                if (empty($LAY['LIGHT_GRID'])) {
                    imageline($im,$cx+$w,$y,$cx+$w,$y+$rowH,$this->env->col['grid']);
                }
                $cx+=$w;
            }
            if (empty($LAY['LIGHT_GRID']) || ($ri % 2 == 1)) {
                imageline($im,$x,$y+$rowH,$x+$tableW,$y+$rowH,$this->env->col['grid']);
            }
            $y+=$rowH;
        }

        return ['im'=>$im,'W'=>$this->env->W,'H'=>$this->env->H,'outRows'=>$outRows,'total'=>$total];
    }

}

/* ====================== PUBLIC (LANDSCAPE) ====================== */
class SmdPngReportLandscape {
    private const DEFAULTS = [
        'page' => [
            'ORIENT'=>'landscape',
            'DPI'=>300,'TM_BASE'=>28,'HEADER_H'=>120,
            'TITLE_DY'=>40,'TITLE_LINES'=>1,'GAP_TITLE_TABLE'=>30,
            'PRINT_SAFE_MM'=>10,
        ],
        'typography' => [
            'FONT_SCALE'       => 1.15,
            'BODY_SIZE_SCALE'  => 1.68,
            'TITLE_SIZE'       => 34,
            'HEAD_SIZE'        => 10,
            'CELL_SIZE'        => 10,
            'TITLE_TABLE_GAP_FACTOR'=>1.0,
            'LINE_GAP'         => 6,
            'LEVEL_STEP_PX'    => 2,
            'BODY_LEVEL_BOOST' => 1,
            'MIN_HEAD_PX'      => null,
            'MIN_CELL_PX'      => null,
            'MAX_FLEX_FRAC'    => 0.18,
        ],
        'colors' => [
            'PAPER_BG'=>'#F7F8FA','CARD_BG'=>'#FFFFFF','HEAD_BG'=>'#234457',
            'HEAD_FG'=>'#FFFFFF','GRID'=>'#EDF2F7','TEXT'=>'#0F172A','MUTED'=>'#64748B'
        ],
        'spacing' => [
            'PAD_L'            => 16,
            'PAD_R'            => 16,
            'PAD_L_COMPACT'    => 10,
            'PAD_R_COMPACT'    => 10,
            'INNER_PAD'        => 14,
            'TABLE_SAFE'       => 8,
            'BODY_VPAD_TOP'    => 8,
            'BODY_VPAD_BOTTOM' => 8,
            'HEAD_VPAD_TOP'    => 6,
            'HEAD_VPAD_BOTTOM' => 6,
        ],
        'table'  => [
            'ROW_BASE'=>110,
            'HEAD_ROW_BASE'=>90,
            'ZEBRA_LEVEL'=>0.25,
            'ROWS_PER_PAGE'=>18
        ],
        'images' => [
            'IMG_ON'=>true,
            'IMG_FIT'=>'contain',
            'IMG_FRAME'=>false,
            'THUMB_W_MM'=>12,'THUMB_H_MM'=>12,'THUMB_RATIO'=>1.25,
            'DISK_THUMB'=>false, // default: TIDAK pakai disk thumbnail
            'THUMBS_DIR'=>'app://cache/png_thumbs',
            'THUMB_JPEG_QUALITY'=>78,
            'FAST_SCALE'=>true,
            'NO_IMAGE_PATH' => 'libraries/png/assets/no-images1.jpeg',
            'NO_IMAGE_STRIP_BG'     => true,
            'NO_IMAGE_STRIP_THRESH' => 18,
            'NO_IMAGE_FIT' => 'contain',
            'PER_COL' => [
                'foto_rak_before_path' => ['W_MM' => 16, 'RATIO' => 0.82],
                'foto_rak_after_path'  => ['W_MM' => 16, 'RATIO' => 0.82],
                'FotoBefore'           => ['W_MM' => 16, 'RATIO' => 0.82],
                'FotoAfter'            => ['W_MM' => 16, 'RATIO' => 0.82],
            ],
        ],
        'layout' => [
            'SHOW_CARD'=>false,
            'SHOW_TABLE_OUTLINE'=>false,
            'FULL_BLEED'=>true,
            'HEAD_EDGE_LINES'=>false,
            'SHOW_TABLE_OUTLINE_NOTE'=>false,
            'LIGHT_GRID'=>false,

            // baru: tabel tidak dipaksa full kalau baris sedikit
            'COMPACT_WHEN_FEW_ROWS' => true,
            'FEW_ROWS_THRESHOLD'    => 10,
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
            'Group Toko'                => 'grouptoko',
            'DC Toko'                   => 'dctoko',
            'Type Toko'                 => 'typetoko',
            'Kelurahan'                 => 'kelurahan',
            // 'Kecamatan'              => 'kecamatan',
            // 'Kabupaten'              => 'kabupaten',
            // 'Provinsi'               => 'provinsi',
            'Lokasi Display'            => 'lokasidisp',
            'Rak'                       => 'rak',
            'Foto Rak NDB Before'       => 'foto_rak_before_path',
            'Foto Rak NDB After'        => 'foto_rak_after_path',
            'Keterangan Rak NDB Before' => 'ket_rak_before',
            'Keterangan Rak NDB After'  => 'ket_rak_after',
            'Brand'                     => 'brand',
            'Produk'                    => 'produk',
            'Foto Before'               => 'FotoBefore',
            'Foto After'                => 'FotoAfter',
            'Stok Before'               => 'stok_before_fmt',
            'Stok After'                => 'stok_after_fmt',
            'Growth'                    => 'growth_fmt',
        ],
        'preset' => [
            'screen12' => true,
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
        $this->theme=$theme?:'default';
        $merged=$this->deepMerge(self::DEFAULTS,self::THEMES[$this->theme]??[],$options);

        if (!empty($merged['preset']['screen12'])) {
            $merged = $this->applyScreen12Preset($merged);
        }

        $this->opt=$this->normalize($merged);
    }

    public function setData(array $list){$this->list=$list; return $this;}
    public function setFilter(array $filter){$this->filter=$filter; return $this;}

    public function getRowCount(): int { return is_array($this->list) ? count($this->list) : 0; }
    public function hasMoreThanRows(int $n = 10): bool { return $this->getRowCount() > $n; }
    public function rowsInfo(int $threshold = 10): array {
        $total = $this->getRowCount();
        return ['total'=>$total,'threshold'=>$threshold,'is_over'=>($total>$threshold)];
    }
    public function pageCapacityProbe(): int {
        $rows = is_array($this->list)?array_values($this->list):[];
        $envA = new _SmdPngEnvL($this->opt);
        $probe = (new _SmdPngRendererL($envA,$rows,$this->filter,0,count($rows)))->render();
        $cap = max(1,(int)($probe['outRows'] ?? 1));
        if(!empty($probe['im'])) imagedestroy($probe['im']);
        return $cap;
    }

    public static function truthy($v):bool{
        $v=strtolower((string)$v);
        return in_array($v,['1','true','yes','y','on',''],true);
    }
    public static function parseRequest(array $q):array{
        $opt=[
            'images'=>[
                'IMG_ON'=>isset($q['img'])?self::truthy($q['img']):true,
                'IMG_FIT'=>isset($q['img_fit'])&&in_array(strtolower($q['img_fit']),['contain','cover'],true)?strtolower($q['img_fit']):'contain',
                'IMG_FRAME'=>isset($q['img_frame'])?self::truthy($q['img_frame']):false,
                'THUMB_RATIO'=>isset($q['thumb_ratio'])?(float)$q['thumb_ratio']:1.25,
                'DISK_THUMB'=>isset($q['disk_thumb'])?self::truthy($q['disk_thumb']):null,
                'THUMBS_DIR'=>isset($q['thumbs_dir'])?(string)$q['thumbs_dir']:null,
                'THUMB_JPEG_QUALITY'=>isset($q['thumb_q'])?max(30,min(95,(int)$q['thumb_q'])):null,
                'FAST_SCALE'=>isset($q['fast'])?self::truthy($q['fast']):null,
                'NO_IMAGE_FIT'=>isset($q['no_image_fit'])&&in_array(strtolower($q['no_image_fit']),['contain','cover'],true)?strtolower($q['no_image_fit']):null,
            ],
            'typography'=>[
                'FONT_SCALE'=>isset($q['font_scale'])?max(0.7,min(3.0,(float)$q['font_scale'])):1.05,
                'BODY_SIZE_SCALE'=>isset($q['body_size_scale'])?max(0.7,min(3.0,(float)$q['body_size_scale'])):1.05,
                'LINE_GAP'=>isset($q['line_gap'])?(int)$q['line_gap']:6,
                'LEVEL_STEP_PX'=> isset($q['level_step']) ? max(1,min(6,(int)$q['level_step'])) : 2,
                'BODY_LEVEL_BOOST'=> isset($q['body_boost']) ? max(0,min(6,(int)$q['body_boost'])) : 1,
            ],
            'page'=>[
                'DPI'=>isset($q['dpi'])?max(72,min(1200,(int)$q['dpi'])):300,
                'ORIENT'=>isset($q['orient'])&&in_array(strtolower($q['orient']),['portrait','landscape'],true)?strtolower($q['orient']):'landscape',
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
            'preset'=>[
                'screen12'=> isset($q['screen12']) ? self::truthy($q['screen12']) : false,
            ],
        ];
        if(isset($q['img_mm'])){
            $mm=max(8,min(200,(float)$q['img_mm']));
            $opt['images']['THUMB_W_MM']=$mm; $opt['images']['THUMB_H_MM']=$mm;
        } else {
            if(isset($q['thumb_w']))$opt['images']['THUMB_W_MM']=max(8,min(200,(float)$q['thumb_w']));
            if(isset($q['thumb_h']))$opt['images']['THUMB_H_MM']=max(8,min(200,(float)$q['thumb_h']));
        }
        if(!empty($q['fonts_dir']))$opt['fonts_dir']=(string)$q['fonts_dir'];

        if (!isset($opt['images']['PER_COL'])) $opt['images']['PER_COL'] = [];
        if (isset($q['photo_mm'])) {
            $mm = max(8, min(200, (float)$q['photo_mm']));
            $opt['images']['PER_COL']['FotoBefore']['W_MM']=$mm;
            $opt['images']['PER_COL']['FotoAfter']['W_MM']=$mm;
            $opt['images']['PER_COL']['foto_before_path']['W_MM']=$mm;
            $opt['images']['PER_COL']['foto_after_path']['W_MM']=$mm;
        }
        if (isset($q['before_mm'])) {
            $mm = max(8, min(200, (float)$q['before_mm']));
            $opt['images']['PER_COL']['FotoBefore']['W_MM']=$mm;
            $opt['images']['PER_COL']['foto_before_path']['W_MM']=$mm;
        }
        if (isset($q['after_mm']))  {
            $mm = max(8, min(200, (float)$q['after_mm']));
            $opt['images']['PER_COL']['FotoAfter']['W_MM']=$mm;
            $opt['images']['PER_COL']['foto_after_path']['W_MM']=$mm;
        }
        if (isset($q['before_ratio'])) {
            $r = max(0.6, min(3.0, (float)$q['before_ratio']));
            $opt['images']['PER_COL']['FotoBefore']['RATIO']=$r;
            $opt['images']['PER_COL']['foto_before_path']['RATIO']=$r;
        }
        if (isset($q['after_ratio']))  {
            $r = max(0.6, min(3.0, (float)$q['after_ratio']));
            $opt['images']['PER_COL']['FotoAfter']['RATIO']=$r;
            $opt['images']['PER_COL']['foto_after_path']['RATIO']=$r;
        }

        $theme=isset($q['theme'])?(string)$q['theme']:'default';
        $mode=isset($q['mode'])?strtolower((string)$q['mode']):'';
        $filename=trim((string)($q['filename']??''));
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
        $env=new _SmdPngEnvL($this->opt);
        $rpp = (int)($this->opt['table']['ROWS_PER_PAGE'] ?? 11);
        $all = is_array($this->list)?array_values($this->list):[];
        $slice = array_slice($all, 0, $rpp);
        $res=(new _SmdPngRendererL($env,$slice,$this->filter,0,count($all)))->render();
        return ['im'=>$res['im'],'W'=>$res['W'],'H'=>$res['H'],'outRows'=>$res['outRows']??null,'total'=>$res['total']??null];
    }

    private function renderAllPages(): array {
        $pages=[]; $offset=0;
        $rows = is_array($this->list)?array_values($this->list):[];
        $N = count($rows); $loopCounter=0;

        while($offset < $N && $loopCounter < 100){
            $loopCounter++;
            $env  = new _SmdPngEnvL($this->opt);
            $slice= array_slice($rows,$offset);
            $page = (new _SmdPngRendererL($env,$slice,$this->filter,$offset,$N))->render();
            $pages[] = $page;

            $drawn = max(1,(int)($page['outRows'] ?? 1));
            $offset += $drawn;
        }
        return $pages;
    }

    public function renderAllPagesBase64(int $quality = 6): array {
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

    public function getDownloadFilename(): string
    {
        // pakai tanggal filter kalau ada, kalau tidak pakai hari ini
        $date = !empty($this->filter['dateto'])
            ? date('Y-m-d', strtotime($this->filter['dateto']))
            : date('Y-m-d');

        return 'laporan_fotoactivity_smd_landscape-' . $date;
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

    private function setPngDPI(string $file, int $dpi = 300): void {
        $data = @file_get_contents($file);
        if ($data === false) return;
        if (strpos($data, "pHYs") !== false) return;

        $ppm = (int) round($dpi / 0.0254);
        $ppmb = pack("N", $ppm) . pack("N", $ppm) . "\x01";
        $chunkData = "pHYs" . $ppmb;
        $len  = pack("N", strlen($ppmb));
        $crc  = pack("N", crc32($chunkData));
        $chunk = $len . $chunkData . $crc;

        $sig = "\x89PNG\x0D\x0A\x1A\x0A";
        if (substr($data, 0, 8) !== $sig) return;
        $ihdr_len = unpack("N", substr($data, 8, 4))[1];
        $ihdr_total = 12 + $ihdr_len;
        $insert_at = 8 + $ihdr_total;

        $new = substr($data, 0, $insert_at) . $chunk . substr($data,  $insert_at);
        @file_put_contents($file, $new);
    }

    public function outputPng($gdIm,int $quality=6):void{
        if(!is_resource($gdIm)&&!($gdIm instanceof \GdImage))throw new \InvalidArgumentException('Bukan image GD.');
        while(ob_get_level()>0){@ob_end_clean();}
        header('X-Content-Type-Options: nosniff');
        header('Content-Type: image/png');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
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
        $capacity   = $this->pageCapacityProbe();
        $pages      = $this->renderAllPages();
        $totalPages = count($pages);

        $root=defined('FCPATH')?FCPATH:rtrim($_SERVER['DOCUMENT_ROOT']??'.','/').'/';
        $dir=rtrim($root,'/').'/downloads/png';
        if(!is_dir($dir))@mkdir($dir,0775,true);

        $ci=function_exists('get_instance')?get_instance():null;
        if($ci&&method_exists($ci,'config')){
            $base=rtrim((string)$ci->config->item('base_url'),'/');
        } else {
            $scheme=(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off')?'https':'http';
            $host=$_SERVER['HTTP_HOST']??'localhost';
            $base=$scheme.'://'.$host;
        }

        if($totalPages<=0) return ['ok'=>false,'error'=>'Tidak ada halaman untuk disimpan'];

        $pageSuffixes = [];
        if ($totalPages > 1)
            for ($i = 1; $i <= $totalPages; $i++)
                $pageSuffixes[] = $this->pageSuffix_of($i, $totalPages);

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

    private function applyScreen12Preset(array $opt): array
    {
        $dpi = (int)($opt['page']['DPI'] ?? 300);
        $pt2px = function($pt) use ($dpi) { return (int)round($pt * $dpi / 72); };

        $bodyPx  = $pt2px(12);
        $headPx  = $pt2px(12);
        $titlePx = max($pt2px(22), (int)round($bodyPx * 2.0));

        // 12pt real, tapi row & header dibuat lebih rapat supaya baris yang muat
        // bisa mendekati versi lama (±17–18 row) dan tidak terasa "terlalu lebar".
        $opt['typography']['FONT_SCALE']       = 1.0;
        $opt['typography']['BODY_SIZE_SCALE']  = 1.0;
        $opt['typography']['CELL_SIZE']        = $bodyPx;
        $opt['typography']['HEAD_SIZE']        = $headPx;
        $opt['typography']['TITLE_SIZE']       = $titlePx;
        $opt['typography']['LINE_GAP']         = 6;

        $opt['typography']['MIN_HEAD_PX']      = $headPx;
        $opt['typography']['MIN_CELL_PX']      = $bodyPx;

        // row dibuat lebih ramping dibanding versi sebelumnya
        $opt['table']['ROW_BASE']              = max(95,  (int)round($bodyPx * 2.3));
        $opt['table']['HEAD_ROW_BASE']         = max(110, (int)round($headPx * 2.4));

        // BATAS DEFAULT: maksimal 18 baris per halaman untuk preset 12pt
        $opt['table']['ROWS_PER_PAGE']         = 18;

        // foto sedikit diperkecil biar sel tidak mendominasi
        $opt['images']['THUMB_W_MM']           = 9;
        $opt['images']['THUMB_RATIO']          = 1.00;

        // padding vertikal lebih kecil supaya lebih banyak baris yang muat
        $opt['spacing']['BODY_VPAD_TOP']       = 8;
        $opt['spacing']['BODY_VPAD_BOTTOM']    = 8;
        $opt['spacing']['HEAD_VPAD_TOP']       = 8;
        $opt['spacing']['HEAD_VPAD_BOTTOM']    = 8;

        // batasi kolom teks panjang supaya tidak terlalu mendominasi lebar tabel (sedikit lebih longgar)
        $opt['typography']['MAX_FLEX_FRAC']    = 0.24;

        return $opt;
    }

    // ==== Utils ====
    private function deepMerge(...$arrays){
        $out=[];
        foreach($arrays as $arr)
            foreach($arr as $k=>$v){
                if($k==='columns'){$out[$k]=$v;continue;}
                $out[$k]=(is_array($v)&&isset($out[$k])&&is_array($out[$k]))
                    ?$this->deepMerge($out[$k],$v):$v;
            }
        return $out;
    }
    private function clamp($v,$min,$max){return max($min,min($max,$v));}
    private function isAssocArray(array $a):bool{ if($a===[])return false; return array_keys($a)!==range(0,count($a)-1);}
    private function labelFromKey(string $key):string{
        $key=trim($key); if($key==='')return '';
        if(strtolower($key)==='no')return '#';
        $key=preg_replace('/(?<!^)[A-Z]/',' $0',$key);
        $key=str_replace(['_','-'],' ',$key);
        $key=preg_replace('/\s+/',' ',$key);
        return ucwords(strtolower($key));
    }
    private function normalizeColumnsFlexible($cols):array{
        if(!is_array($cols)||empty($cols))return $this->normalizeColumnsFlexible(self::DEFAULTS['columns']);
        $out=[];
        if($this->isAssocArray($cols)){
            foreach($cols as $k=>$v){
                if(is_string($k)&&is_string($v)){
                    $label=trim((string)$k);
                    $key  =trim((string)$v);
                    $flags=($key==='no')?['compact']:[];

                    if($label===''&&$key!=='')$label=$this->labelFromKey($key);
                    $out[]=['label'=>$label,'key'=>$key,'flags'=>$flags];
                    continue;
                }
                if(is_string($k)&&is_array($v)){
                    $key  =trim($k);
                    $label=(isset($v['label'])&&is_string($v['label']))
                        ? trim($v['label'])
                        : $this->labelFromKey($key);
                    $flags=[];
                    if(isset($v['flags'])){
                        if (is_array($v['flags'])) {
                            $flags=$v['flags'];
                        } elseif (is_string($v['flags'])) {
                            $flags=array_filter(
                                array_map('trim', explode('|', $v['flags'])),
                                'strlen'
                            );
                        }
                    }
                    if($key==='no'&&empty($flags))$flags=['compact'];
                    $out[]=['label'=>$label,'key'=>$key,'flags'=>$flags];
                    continue;
                }
                if(is_array($v)&&isset($v['label'],$v['key'])){
                    $out[]=[
                        'label'=>(string)$v['label'],
                        'key'  =>(string)$v['key'],
                        'flags'=>isset($v['flags'])&&is_array($v['flags'])?$v['flags']:[]
                    ];
                }
            }
        } else {
            foreach($cols as $it){
                if(is_array($it)&&isset($it['label'],$it['key'])){
                    $out[]=[
                        'label'=>(string)$it['label'],
                        'key'  =>(string)$it['key'],
                        'flags'=>isset($it['flags'])&&is_array($it['flags'])?$it['flags']:[]
                    ];
                } elseif(is_array($it)&&count($it)>=2&&isset($it[0],$it[1])){
                    $out[]=[
                        'label'=>(string)$it[0],
                        'key'  =>(string)$it[1],
                        'flags'=>isset($it[2])&&is_array($it[2])?$it[2]:[]
                    ];
                }
            }
        }

        if(empty($out))return $this->normalizeColumnsFlexible(self::DEFAULTS['columns']);

        foreach($out as &$c){
            if(!isset($c['flags'])||!is_array($c['flags']))$c['flags']=[]; 
            $c['flags']=array_values(array_unique(array_map('strval',$c['flags'])));
        } unset($c);

        return $out;
    }

    private function normalize(array $options):array{
        $options['page']['ORIENT']=in_array($options['page']['ORIENT'],['portrait','landscape'],true)
            ?$options['page']['ORIENT']:'landscape';
        $options['page']['DPI']=$this->clamp((int)$options['page']['DPI'],72,1200);
        foreach(['TM_BASE','HEADER_H','TITLE_DY','TITLE_LINES','GAP_TITLE_TABLE','PRINT_SAFE_MM'] as $k)
            $options['page'][$k]=(int)$options['page'][$k];
        $options['page']['TITLE_LINES']=(int)$this->clamp($options['page']['TITLE_LINES'],0,5);
        $options['page']['GAP_TITLE_TABLE']=(int)$this->clamp($options['page']['GAP_TITLE_TABLE'],0,300);
        $options['page']['PRINT_SAFE_MM']=(int)$this->clamp((int)($options['page']['PRINT_SAFE_MM'] ?? 10),0,50);

        $options['typography']['FONT_SCALE']=$this->clamp((float)$options['typography']['FONT_SCALE'],0.7,3.0);
        $options['typography']['BODY_SIZE_SCALE']=$this->clamp((float)$options['typography']['BODY_SIZE_SCALE'],0.7,3.0);
        foreach(['TITLE_SIZE','HEAD_SIZE','CELL_SIZE'] as $k)
            $options['typography'][$k]=$this->clamp((int)$options['typography'][$k],8,200);
        $options['typography']['TITLE_TABLE_GAP_FACTOR']=$this->clamp((float)$options['typography']['TITLE_TABLE_GAP_FACTOR'],0.0,4.0);
        $options['typography']['LINE_GAP']=(int)$this->clamp((int)$options['typography']['LINE_GAP'],0,64);
        $options['typography']['LEVEL_STEP_PX']    = (int)$this->clamp((int)($options['typography']['LEVEL_STEP_PX'] ?? 2), 1, 12);
        $options['typography']['BODY_LEVEL_BOOST'] = (int)$this->clamp((int)($options['typography']['BODY_LEVEL_BOOST'] ?? 0), 0, 12);

        if (!isset($options['typography']['MAX_FLEX_FRAC']) || $options['typography']['MAX_FLEX_FRAC'] === null) {
            $options['typography']['MAX_FLEX_FRAC'] = 0.18;
        }
        $options['typography']['MAX_FLEX_FRAC'] =
            (float)$this->clamp((float)$options['typography']['MAX_FLEX_FRAC'],0.05,0.5);

        foreach(['PAD_L','PAD_R','PAD_L_COMPACT','PAD_R_COMPACT','INNER_PAD','TABLE_SAFE','BODY_VPAD_TOP','BODY_VPAD_BOTTOM','HEAD_VPAD_TOP','HEAD_VPAD_BOTTOM'] as $k)
            $options['spacing'][$k]=(int)$this->clamp((int)$options['spacing'][$k],0,300);
        $options['table']['ROW_BASE']=(int)$this->clamp((int)$options['table']['ROW_BASE'],24,600);
        $options['table']['HEAD_ROW_BASE']=(int)$this->clamp((int)$options['table']['HEAD_ROW_BASE'],24,600);
        $options['table']['ZEBRA_LEVEL']=(float)$this->clamp((float)$options['table']['ZEBRA_LEVEL'],0.0,1.0);
        $options['table']['ROWS_PER_PAGE']=(int)$this->clamp((int)($options['table']['ROWS_PER_PAGE'] ?? 11),1,200);

        $options['images']['IMG_ON']=(bool)$options['images']['IMG_ON'];
        $options['images']['IMG_FIT']=in_array($options['images']['IMG_FIT'],['contain','cover'],true)?$options['images']['IMG_FIT']:'contain';
        $options['images']['IMG_FRAME']=(bool)$options['images']['IMG_FRAME'];

        // normalisasi DISK_THUMB -> bool, default false (tidak pakai disk cache)
        if (!array_key_exists('DISK_THUMB', $options['images']) ||
            $options['images']['DISK_THUMB'] === null) {
            $options['images']['DISK_THUMB'] = false;
        } else {
            $options['images']['DISK_THUMB'] = (bool)$options['images']['DISK_THUMB'];
        }

        if(!isset($options['images']['THUMBS_DIR']) || !is_string($options['images']['THUMBS_DIR']))
            $options['images']['THUMBS_DIR']='app://cache/png_thumbs';
        $options['images']['THUMB_JPEG_QUALITY']=isset($options['images']['THUMB_JPEG_QUALITY'])
            ?max(30,min(95,(int)$options['images']['THUMB_JPEG_QUALITY'])):78;
        $options['images']['FAST_SCALE']=isset($options['images']['FAST_SCALE'])
            ?(bool)$options['images']['FAST_SCALE']:true;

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

        $options['columns']=(!isset($options['columns'])||!is_array($options['columns'])||empty($options['columns']))
            ?$this->normalizeColumnsFlexible(self::DEFAULTS['columns'])
            :$this->normalizeColumnsFlexible($options['columns']);
        return $options;
    }
}
