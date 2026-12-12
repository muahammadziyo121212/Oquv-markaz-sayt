</main>
<?php $courses = db()->query('SELECT id,title FROM courses ORDER BY title')->fetchAll(); ?>
<footer class="footer"><div class="container"><div class="row g-4">
 <div class="col-lg-4"><div class="d-flex align-items-center gap-2 mb-3"><img src="<?= e(logo_url()) ?>" width="42" alt=""><b class="fs-5"><?= e(setting('site_name')) ?></b></div>
  <p class="text-white-50"><?= e(setting('slogan')) ?></p>
  <div class="d-flex gap-2"><a class="soc" href="<?= e(setting('telegram')) ?>"><i class="bi bi-telegram"></i></a><a class="soc" href="<?= e(setting('instagram')) ?>"><i class="bi bi-instagram"></i></a></div></div>
 <div class="col-6 col-lg-2"><h6>Havolalar</h6><ul class="list-unstyled"><li><a href="/index.php">Bosh sahifa</a></li><li><a href="/courses.php">Kurslar</a></li><li><a href="/about.php">Biz haqimizda</a></li><li><a href="/blog.php">Yangiliklar</a></li><li><a href="/contact.php">Aloqa</a></li></ul></div>
 <div class="col-6 col-lg-2"><h6>Kategoriyalar</h6><ul class="list-unstyled"><?php foreach ($cats as $c): ?><li><a href="/courses.php?cat=<?= $c['id'] ?>"><?= e($c['name']) ?></a></li><?php endforeach; ?></ul></div>
 <div class="col-lg-4"><h6>Aloqa</h6><ul class="list-unstyled text-white-50">
  <li><i class="bi bi-telephone"></i> <?= e(setting('phone')) ?></li><li><i class="bi bi-geo-alt"></i> <?= e(setting('address')) ?></li><li><i class="bi bi-clock"></i> <?= e(setting('work_hours')) ?></li></ul></div>
</div><hr class="border-secondary"><p class="text-center text-white-50 mb-0">© <?= date('Y') ?> <?= e(setting('site_name')) ?>. Barcha huquqlar himoyalangan.</p></div></footer>

<div class="modal fade" id="enrollModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content glass-card">
 <div class="modal-header border-0"><h5 class="fw-bold">Kursga yozilish</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
 <div class="modal-body"><?php $formId='modalForm'; include __DIR__.'/enroll_form.php'; ?></div></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="/assets/js/main.js"></script>
<script src="/assets/js/animations.js"></script>
</body></html>
