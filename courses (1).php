<?php $title='Kurslar'; include 'includes/header.php';
$courses=db()->query('SELECT c.*,k.name cat FROM courses c LEFT JOIN categories k ON k.id=c.category_id')->fetchAll(); ?>
<section class="page-head"><div class="container"><h1 class="fw-bold">Kurslarimiz</h1></div></section>
<section class="py-5"><div class="container">
<div class="filters mb-4"><button class="btn btn-sm btn-grad filter-btn" data-filter="all" id="f-all">Barchasi</button>
<?php foreach ($cats as $c): ?><button class="btn btn-sm btn-outline-dark filter-btn" data-filter="<?= $c['id'] ?>"><?= e($c['name']) ?></button><?php endforeach; ?></div>
<div class="row g-4" id="courseGrid" data-initial="<?= (int)($_GET['cat'] ?? 0) ?>"><?php foreach ($courses as $c) include 'includes/course_card.php'; ?></div></div></section>
<?php include 'includes/footer.php'; ?>
