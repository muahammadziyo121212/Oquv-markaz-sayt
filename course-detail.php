<?php include 'includes/functions.php';
$st=db()->prepare('SELECT c.*,k.name cat,t.name tname,t.subject tsub FROM courses c LEFT JOIN categories k ON k.id=c.category_id LEFT JOIN teachers t ON t.id=c.teacher_id WHERE c.id=?');
$st->execute([(int)($_GET["id"] ?? 0)]); $c=$st->fetch();
if (!$c) { http_response_code(404); header('Location: /courses.php'); exit; }
$title=$c['title']; $preCourse=$c['id']; include 'includes/header.php';
$modules=array_filter(explode('|',$c['program'] ?? '')); ?>
<section class="page-head"><div class="container"><span class="badge-soft"><?= e($c['cat']) ?></span><h1 class="fw-bold mt-2"><?= e($c['title']) ?></h1><p class="text-muted"><?= e($c['short_desc']) ?></p></div></section>
<section class="py-5"><div class="container"><div class="row g-5">
<div class="col-lg-8"><h4 class="fw-bold mb-3">Kurs dasturi</h4>
<div class="accordion" id="prog"><?php $i=0; foreach ($modules as $m): $i++; ?>
<div class="accordion-item glass-card mb-2"><h2 class="accordion-header"><button class="accordion-button <?= $i>1?'collapsed':'' ?>" data-bs-toggle="collapse" data-bs-target="#m<?= $i ?>"><b><?= $i ?>-modul:</b>&nbsp;<?= e(trim($m)) ?></button></h2>
<div id="m<?= $i ?>" class="accordion-collapse collapse <?= $i==1?'show':'' ?>" data-bs-parent="#prog"><div class="accordion-body text-muted">“<?= e(trim($m)) ?>” bo‘yicha nazariy va amaliy darslar.</div></div></div><?php endforeach; ?></div></div>
<div class="col-lg-4"><div class="glass-card p-4 sticky-top" style="top:100px"><h3 class="text-grad fw-bold"><?= money($c['price']) ?></h3>
<ul class="list-unstyled my-3"><li class="mb-2"><i class="bi bi-clock"></i> Davomiyligi: <b><?= e($c['duration']) ?></b></li><li class="mb-2"><i class="bi bi-person"></i> O‘qituvchi: <b><?= e($c['tname']) ?></b></li><li class="mb-2"><i class="bi bi-calendar"></i> Jadval: <b><?= e($c['schedule']) ?></b></li></ul>
<button class="btn btn-grad btn-lg w-100 ripple" data-enroll data-course="<?= $c['id'] ?>">Kursga yozilish</button></div></div>
</div></div></section>
<?php include 'includes/footer.php'; ?>
