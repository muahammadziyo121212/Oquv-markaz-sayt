<?php require_once __DIR__.'/auth.php';
$fmt = ($_GET['fmt'] ?? 'csv')==='xlsx' ? 'xlsx' : 'csv';
$cmd = escapeshellarg(PYTHON_BIN).' '.escapeshellarg(__DIR__.'/../api/api.py').' export '.$fmt.' '.escapeshellarg(DB_PATH);
$out = shell_exec($cmd);
if (!$out) { http_response_code(500); die('Eksport xatosi (Python/openpyxl o‘rnatilganini tekshiring)'); }
header($fmt==='xlsx' ? 'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' : 'Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="arizalar_'.date('Ymd').'.'.$fmt.'"');
echo $out;
