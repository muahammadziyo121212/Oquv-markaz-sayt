<div class="col-md-6 col-lg-4 course-item reveal" data-cat="<?= (int)$c['category_id'] ?>">
 <div class="glass-card course-card h-100 tilt">
  <div class="course-img" <?= !empty($c['image'])?'style="background-image:url('.e($c['image']).')"':'' ?>><span class="badge-soft"><?= e($c['cat'] ?? '') ?></span></div>
  <div class="p-4"><h5 class="fw-bold"><?= e($c['title']) ?></h5><p class="text-muted small"><?= e($c['short_desc']) ?></p>
   <div class="d-flex justify-content-between align-items-center"><b class="text-grad"><?= money($c['price']) ?></b><small><i class="bi bi-clock"></i> <?= e($c['duration']) ?></small></div>
   <a href="/course-detail.php?id=<?= $c['id'] ?>" class="btn btn-outline-dark w-100 mt-3 ripple">Batafsil</a></div></div></div>
