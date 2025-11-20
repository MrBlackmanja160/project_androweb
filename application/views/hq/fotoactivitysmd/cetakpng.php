<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * View: hq/fotoactivitysmd/cetakpng.php
 * Output: image/png (atau JSON/redirect bila diminta), tanpa HTML/JS.
 * - Controller hanya mengirim $list dan $filter.
 * - View membaca query GET → parse via SmdPngReport::parseRequest()
 * - View merender PNG/menyimpan ke /downloads/png via library SmdPngReport.
 */

$CI =& get_instance();
$CI->load->library('png/SmdPngReport');

// Data dari controller
$list   = isset($list)   && is_array($list)   ? $list   : [];
$filter = isset($filter) && is_array($filter) ? $filter : [];

// Parse opsi dari querystring (tanpa HTML/JS)
list($options, $theme, $filename, $mode) = SmdPngReport::parseRequest($CI->input->get());

// Siapkan report
$rep = new SmdPngReport($options, $theme);
$rep->setData($list)->setFilter($filter);

// Mode JSON / Redirect (untuk skenario JS atau direct link)
if ($mode === 'json' || $mode === 'redirect') {
    if ($filename === '') $filename = $rep->getDownloadFilename();
    if (!preg_match('/\.png$/i', $filename)) $filename .= '.png';

    $saved = $rep->saveToDownloads($filename, 9);
    if (!$saved['ok']) {
        while (ob_get_level() > 0) { @ob_end_clean(); }
        header('X-Content-Type-Options: nosniff');
        header('Content-Type: application/json');
        echo json_encode(['ok'=>false, 'error'=>$saved['error'] ?? 'Gagal menyimpan PNG'], JSON_UNESCAPED_SLASHES);
        exit;
    }

    if ($mode === 'redirect') {
        redirect($saved['http_url'] ?: $saved['file_url'], 'location', 302);
        exit;
    }

    while (ob_get_level() > 0) { @ob_end_clean(); }
    header('X-Content-Type-Options: nosniff');
    header('Content-Type: application/json');
    echo json_encode(['ok'=>true] + $saved, JSON_UNESCAPED_SLASHES);
    exit;
}

// Default: stream PNG langsung (tanpa UI). Support ?download=1
$download = SmdPngReport::truthy($CI->input->get('download'));
if ($download) {
    $fname = $filename !== '' ? $filename : $rep->getDownloadFilename();
    if (!preg_match('/\.png$/i', $fname)) $fname .= '.png';
    while (ob_get_level() > 0) { @ob_end_clean(); }
    header('X-Content-Type-Options: nosniff');
    header('Content-Disposition: attachment; filename="'.$fname.'"');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
}

// Render & keluarkan PNG
$out = $rep->renderImage();
$rep->outputPng($out['im'], 9); // method ini akan exit
