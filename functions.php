<?php
require_once __DIR__ . '/db.php';
function setting(string $k, string $d=''): string {
    static $all=null;
    if ($all===null) $all=db()->query('SELECT k,v FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);
    return $all[$k] ?? $d;
}
function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function money($n): string { return number_format((int)$n,0,'',' ') . ' so‘m'; }
function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrf_check(string $t): bool { return hash_equals($_SESSION['csrf'] ?? '', $t); }
function upload(string $field): ?string {
    if (empty($_FILES[$field]['name']) || $_FILES[$field]['error']!==0) return null;
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext,['jpg','jpeg','png','webp','svg','gif'])) return null;
    $name = bin2hex(random_bytes(8)).'.'.$ext;
    return move_uploaded_file($_FILES[$field]['tmp_name'], UPLOAD_DIR.$name) ? UPLOAD_URL.$name : null;
}
function logo_url(): string { return setting('logo') ?: '/assets/img/logo.svg'; }
