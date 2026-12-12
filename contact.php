<?php $title='Aloqa'; include 'includes/header.php'; ?>
<section class="page-head"><div class="container"><h1 class="fw-bold">Aloqa va ro‘yxatdan o‘tish</h1></div></section>
<section class="py-5"><div class="container"><div class="row g-4">
<div class="col-lg-6 reveal"><div class="glass-card p-4 mb-4"><p><i class="bi bi-telephone"></i> <?= e(setting('phone')) ?></p><p><i class="bi bi-geo-alt"></i> <?= e(setting('address')) ?></p><p class="mb-0"><i class="bi bi-clock"></i> <?= e(setting('work_hours')) ?></p></div>
<iframe class="map" loading="lazy" src="https://www.openstreetmap.org/export/embed.html?bbox=69.17%2C41.26%2C69.30%2C41.34&layer=mapnik" title="Xarita"></iframe></div>
<div class="col-lg-6 reveal"><div class="glass-card p-4 p-md-5"><h4 class="fw-bold mb-4">Kursga yozilish</h4><?php $formId='contactForm'; include 'includes/enroll_form.php'; ?></div></div></div></div></section>
<?php include 'includes/footer.php'; ?>
