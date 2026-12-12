<?php require_once __DIR__.'/auth.php';
function admin_head(string $title): void { $p=basename($_SERVER['PHP_SELF']);
 $menu=['dashboard.php'=>['speedometer2','Dashboard'],'leads.php'=>['people','Arizalar'],'categories.php'=>['tags','Kategoriyalar'],'courses.php'=>['book','Kurslar'],'teachers.php'=>['person-video3','O‘qituvchilar'],'posts.php'=>['newspaper','Yangiliklar'],'settings.php'=>['gear','Sozlamalar']]; ?>
<!DOCTYPE html><html lang="uz" data-bs-theme="light"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($title) ?> — Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="/assets/css/admin.css" rel="stylesheet"></head><body data-csrf="<?= csrf_token() ?>">
<aside id="sidebar"><div class="brand"><img src="<?= e(logo_url()) ?>" width="34" alt=""> <b><?= e(setting('site_name')) ?></b></div>
<?php foreach ($menu as $f=>$m): ?><a class="<?= $p===$f?'active':'' ?>" href="/admin/<?= $f ?>"><i class="bi bi-<?= $m[0] ?>"></i> <?= $m[1] ?></a><?php endforeach; ?>
<a href="/index.php" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Saytni ko‘rish</a><a href="/admin/logout.php"><i class="bi bi-door-open"></i> Chiqish</a></aside>
<div id="backdrop"></div>
<div id="content"><header class="topbar"><button class="btn btn-light d-lg-none" id="menuBtn"><i class="bi bi-list fs-4"></i></button><h4 class="fw-bold mb-0"><?= e($title) ?></h4>
<button class="btn btn-light ms-auto" id="themeBtn"><i class="bi bi-moon-stars"></i></button></header><div class="p-3 p-md-4">
<?php }
function admin_foot(): void { ?></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="/assets/js/admin.js"></script></body></html>
<?php }
