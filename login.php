<?php require_once __DIR__.'/../includes/functions.php';
$err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  if (!csrf_check($_POST['csrf'] ?? '')) $err='Sessiya xatosi';
  else { $st=db()->prepare('SELECT * FROM admins WHERE username=?'); $st->execute([trim($_POST['username'] ?? '')]); $a=$st->fetch();
    if ($a && password_verify($_POST['password'] ?? '', $a['password'])) { session_regenerate_id(true); $_SESSION['admin']=$a['id']; header('Location: /admin/dashboard.php'); exit; }
    $err='Login yoki parol noto‘g‘ri'; } }
?><!DOCTYPE html><html lang="uz"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin kirish</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="/assets/css/style.css" rel="stylesheet"></head>
<body class="d-flex align-items-center justify-content-center min-vh-100 bg-soft"><div class="glass-card p-4 p-md-5" style="width:380px;max-width:92%">
<div class="text-center mb-4"><img src="<?= e(logo_url()) ?>" width="56" alt=""><h4 class="fw-bold mt-2">Admin panel</h4></div>
<?php if ($err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input class="form-control form-control-lg mb-3" name="username" placeholder="Login" required>
<input class="form-control form-control-lg mb-3" type="password" name="password" placeholder="Parol" required><button class="btn btn-grad btn-lg w-100">Kirish</button></form></div></body></html>
