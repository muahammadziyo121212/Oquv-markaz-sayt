<?php $title='Yangiliklar'; include 'includes/header.php'; $posts=db()->query('SELECT * FROM posts ORDER BY id DESC')->fetchAll(); ?>
<section class="page-head"><div class="container"><h1 class="fw-bold">Yangiliklar va blog</h1></div></section>
<section class="py-5"><div class="container"><div class="row g-4"><?php foreach ($posts as $p): ?><div class="col-md-6 col-lg-4 reveal"><article class="glass-card h-100 tilt">
<div class="course-img" <?= $p['image']?'style="background-image:url('.e($p['image']).')"':'' ?>></div><div class="p-4"><small class="text-muted"><?= e(substr($p['created_at'],0,10)) ?></small><h5 class="fw-bold mt-1"><?= e($p['title']) ?></h5><p class="text-muted"><?= e(mb_strimwidth($p['body'],0,160,'…')) ?></p></div></article></div><?php endforeach; ?></div></div></section>
<?php include 'includes/footer.php'; ?>
