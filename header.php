<?php require_once __DIR__.'/functions.php';
$cats = db()->query('SELECT * FROM categories')->fetchAll();
$page = basename($_SERVER['PHP_SELF']);
$nav = ['index.php'=>'Bosh sahifa','courses.php'=>'Kurslar','about.php'=>'Biz haqimizda','blog.php'=>'Yangiliklar','contact.php'=>'Aloqa'];
?><!DOCTYPE html>
<html lang="uz"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? setting('site_name')) ?> — <?= e(setting('site_name')) ?></title>
<link rel="icon" href="<?= e(logo_url()) ?>">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="/assets/css/style.css" rel="stylesheet">
</head><body data-csrf="<?= csrf_token() ?>">
<div id="preloader"><img src="<?= e(logo_url()) ?>" alt="" width="64"><div class="pl-bar"></div></div>
<nav class="navbar navbar-expand-lg glass-nav fixed-top"><div class="container">
  <a class="navbar-brand d-flex align-items-center gap-2" href="/index.php"><img src="<?= e(logo_url()) ?>" width="38" alt=""><b><?= e(setting('site_name')) ?></b></a>
  <button class="navbar-toggler border-0" data-bs-toggle="offcanvas" data-bs-target="#mobMenu"><i class="bi bi-list fs-1"></i></button>
  <div class="collapse navbar-collapse justify-content-end d-none d-lg-flex">
    <ul class="navbar-nav align-items-lg-center gap-lg-2">
    <?php foreach ($nav as $f=>$n): ?><li class="nav-item"><a class="nav-link <?= $page===$f?'active':'' ?>" href="/<?= $f ?>"><?= $n ?></a></li><?php endforeach; ?>
    <li><button class="btn btn-grad ripple" data-enroll>Kursga yozilish</button></li></ul>
  </div></div></nav>
<div class="offcanvas offcanvas-end" id="mobMenu"><div class="offcanvas-header"><b><?= e(setting('site_name')) ?></b><button class="btn-close" data-bs-dismiss="offcanvas"></button></div>
<div class="offcanvas-body d-flex flex-column gap-2">
<?php foreach ($nav as $f=>$n): ?><a class="mob-link" href="/<?= $f ?>"><?= $n ?></a><?php endforeach; ?>
<button class="btn btn-grad ripple mt-3" data-enroll>Kursga yozilish</button></div></div>
<main>
