<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SmdPngColLayout
{
    /**
     * Engine minimum lebar kolom.
     *
     * @param array $columns   Daftar kolom (label,key,flags)
     * @param array $padsArr   Padding L/R per kolom ['L'=>px, 'R'=>px]
     * @param array $bodyN     Kebutuhan lebar konten inti (px) hasil measure()
     * @param array $perImgPxW Lebar thumbnail untuk kolom gambar (px)
     * @param array $isImg     Flag kolom gambar
     * @return array           Array min width per kolom (px)
     */
    public static function computeMinColWidths(
        array $columns,
        array $padsArr,
        array $bodyN,
        array $perImgPxW,
        array $isImg
    ): array {
        $minColW = [];

        foreach ($columns as $i => $c) {
            $key   = isset($c['key']) ? (string)$c['key'] : '';
            $padL  = isset($padsArr[$i]['L']) ? (int)$padsArr[$i]['L'] : 0;
            $padR  = isset($padsArr[$i]['R']) ? (int)$padsArr[$i]['R'] : 0;
            $basePad = $padL + $padR;

            $coreNeed = isset($bodyN[$i]) ? (int)ceil($bodyN[$i]) : 1;
            if ($coreNeed <= 0) $coreNeed = 1;

            if ($key === 'no') {
                // kolom nomor: beri ruang lebih agar tak nempel grid
                $minCore = max(16, (int)ceil($coreNeed * 0.90));
                $minColW[$i] = $basePad + $minCore;

            } elseif (!empty($isImg[$i])) {
                // kolom gambar: minimal sama dgn thumbnail (tanpa pad)
                $imgMin  = isset($perImgPxW[$i]) ? (int)$perImgPxW[$i] : 0;
                $minCore = max($coreNeed, $imgMin);
                $minColW[$i] = $basePad + $minCore;

            } else {
                // kolom teks: jangan diperkecil berlebihan
                //  - minimal 90% dari kebutuhan inti
                //  - punya dasar minimal 18px agar tidak kolaps
                $minCore = max(18, (int)ceil($coreNeed * 0.90));
                $minColW[$i] = $basePad + $minCore;
            }
        }

        return $minColW;
    }
}
