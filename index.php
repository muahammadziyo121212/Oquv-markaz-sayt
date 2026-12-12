<?php $title='Bosh sahifa'; include 'includes/header.php';
$courses=db()->query('SELECT c.*,k.name cat FROM courses c LEFT JOIN categories k ON k.id=c.category_id')->fetchAll();
$teachers=db()->query('SELECT * FROM teachers')->fetchAll(); ?>
<section class="hero"><div class="shape s1"></div><div class="shape s2"></div><div class="shape s3"></div>
<div class="container position-relative"><div class="row align-items-center g-5 min-vh-100 pt-5">
 <div class="col-lg-7"><span class="badge-soft hero-anim">🚀 <?= e(setting('slogan')) ?></span>
  <h1 class="display-3 fw-extrabold my-3 hero-anim"><?= e(setting('hero_title')) ?></h1>
  <p class="lead text-muted hero-anim"><?= e(setting('hero_text')) ?></p>
  <div class="d-flex gap-3 hero-anim"><button class="btn btn-grad btn-lg ripple" data-enroll>Kursga yozilish</button><a href="/courses.php" class="btn btn-outline-dark btn-lg ripple">Kurslar</a></div></div>
 <div class="col-lg-5 d-none d-lg-block"><div class="hero-cards">
  <?php foreach (array_slice($courses,0,3) as $i=>$c): ?><div class="glass-card float-card fc<?= $i ?> tilt"><small class="text-muted"><?= e($c['cat']) ?></small><h6 class="fw-bold mb-0"><?= e($c['title']) ?></h6></div><?php endforeach; ?></div></div>
</div></div></section>

<section class="py-5"><div class="container"><div class="text-center mb-5"><h2 class="fw-bold">Nega aynan biz?</h2></div><div class="row g-4">
<?php foreach ([['bi-person-workspace','Tajribali ustozlar','Amaliyotchi mutaxassislar'],['bi-laptop','Amaliy darslar','Real loyihalar ustida ishlash'],['bi-award','Sertifikat','Bitiruvda rasmiy sertifikat'],['bi-briefcase','Ish bilan ta’minlash','Karyera yo‘nalishi bo‘yicha yordam']] as $f): ?>
<div class="col-md-6 col-lg-3 reveal"><div class="glass-card p-4 h-100 tilt"><i class="bi <?= $f[0] ?> feat-ic"></i><h5 class="fw-bold mt-3"><?= $f[1] ?></h5><p class="text-muted mb-0"><?= $f[2] ?></p></div></div><?php endforeach; ?></div></div></section>

<section class="py-5 bg-soft"><div class="container"><div class="d-flex justify-content-between align-items-end mb-4"><h2 class="fw-bold mb-0">Mashhur kurslar</h2><a href="/courses.php">Barchasi →</a></div>
<div id="courseCarousel" class="carousel slide" data-bs-ride="carousel"><div class="carousel-inner">
<?php foreach (array_chunk($courses,3) as $k=>$chunk): ?><div class="carousel-item <?= $k?'':'active' ?>"><div class="row g-4 px-1">
 <?php foreach ($chunk as $c) include 'includes/course_card.php'; ?></div></div><?php endforeach; ?></div>
<div class="text-center mt-4"><button class="btn btn-sm btn-outline-dark me-2" data-bs-target="#courseCarousel" data-bs-slide="prev">‹</button><button class="btn btn-sm btn-outline-dark" data-bs-target="#courseCarousel" data-bs-slide="next">›</button></div></div></div></section>

<section class="py-5 stats"><div class="container"><div class="row text-center g-4">
<?php foreach ([['stat_students','bitiruvchi'],['stat_courses','kurs'],['stat_teachers','o‘qituvchi'],['stat_years','yillik tajriba']] as $s): ?>
<div class="col-6 col-md-3"><div class="stat-num"><span class="counter" data-target="<?= (int)setting($s[0]) ?>">0</span>+</div><div><?= $s[1] ?></div></div><?php endforeach; ?></div></div></section>

<section class="py-5"><div class="container"><h2 class="fw-bold text-center mb-5">O‘qituvchilar jamoasi</h2><div class="row g-4">
<?php foreach ($teachers as $t): ?><div class="col-6 col-lg-3 reveal"><div class="glass-card text-center p-4 tilt"><div class="avatar"><?= e(mb_substr($t['name'],0,1)) ?></div><h6 class="fw-bold mt-3 mb-1"><?= e($t['name']) ?></h6><small class="text-muted"><?= e($t['subject']) ?></small></div></div><?php endforeach; ?></div></div></section>

<section class="py-5 bg-soft"><div class="container"><div class="row justify-content-center"><div class="col-lg-6"><div class="glass-card p-4 p-md-5 reveal"><h3 class="fw-bold text-center mb-4">Tezkor ro‘yxatdan o‘tish</h3><?php $formId='homeForm'; include 'includes/enroll_form.php'; ?></div></div></div></div></section>
<?php include 'includes/footer.php'; ?>
