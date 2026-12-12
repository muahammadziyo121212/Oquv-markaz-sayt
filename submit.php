<?php
require_once __DIR__.'/includes/functions.php';
header('Content-Type: application/json; charset=utf-8');
$name = trim($_POST['full_name'] ?? ''); $phone = preg_replace('/[\s\-()]/','',$_POST['phone'] ?? ''); $cid = (int)($_POST['course_id'] ?? 0);
if (!csrf_check($_POST['csrf'] ?? '')) { http_response_code(400); echo json_encode(['ok'=>false,'error'=>'Sessiya xatosi, sahifani yangilang']); exit; }
if (mb_strlen($name)<3) { echo json_encode(['ok'=>false,'error'=>'Ism va familiyani kiriting']); exit; }
if (!preg_match('/^\+998\d{9}$/',$phone)) { echo json_encode(['ok'=>false,'error'=>'Telefon raqami noto‘g‘ri (+998XXXXXXXXX)']); exit; }
if (!$cid) { echo json_encode(['ok'=>false,'error'=>'Kursni tanlang']); exit; }
db()->prepare('INSERT INTO leads(full_name,phone,course_id) VALUES(?,?,?)')->execute([$name,$phone,$cid]);
echo json_encode(['ok'=>true]);
