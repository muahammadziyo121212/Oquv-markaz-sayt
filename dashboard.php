<?php require_once __DIR__.'/_layout.php'; $d=db();
$n=fn($q)=>(int)$d->query($q)->fetchColumn();
$cards=[['Jami arizalar',$n('SELECT COUNT(*) FROM leads'),'people','#6366f1'],['Yangi arizalar',$n("SELECT COUNT(*) FROM leads WHERE status='new'"),'bell','#ec4899'],['Kurslar',$n('SELECT COUNT(*) FROM courses'),'book','#22c55e'],['Kategoriyalar',$n('SELECT COUNT(*) FROM categories'),'tags','#f59e0b']];
$byCourse=$d->query('SELECT COALESCE(c.title,"—") t,COUNT(*) n FROM leads l LEFT JOIN courses c ON c.id=l.course_id GROUP BY t')->fetchAll();
$byDay=$d->query("SELECT substr(created_at,1,10) d,COUNT(*) n FROM leads GROUP BY d ORDER BY d DESC LIMIT 14")->fetchAll(); $byDay=array_reverse($byDay);
admin_head('Dashboard'); ?>
<div class="row g-3 mb-4"><?php foreach ($cards as $c): ?><div class="col-6 col-xl-3"><div class="card-a p-3 d-flex align-items-center gap-3"><div class="ic" style="background:<?= $c[3] ?>"><i class="bi bi-<?= $c[2] ?>"></i></div><div><div class="fs-3 fw-bold"><?= $c[1] ?></div><small class="text-muted"><?= $c[0] ?></small></div></div></div><?php endforeach; ?></div>
<div class="row g-3"><div class="col-lg-7"><div class="card-a p-3"><h6 class="fw-bold">Kunlik arizalar</h6><canvas id="chartDay" data-labels='<?= json_encode(array_column($byDay,'d')) ?>' data-values='<?= json_encode(array_map("intval",array_column($byDay,'n'))) ?>'></canvas></div></div>
<div class="col-lg-5"><div class="card-a p-3"><h6 class="fw-bold">Kurslar bo‘yicha</h6><canvas id="chartCourse" data-labels='<?= json_encode(array_column($byCourse,'t')) ?>' data-values='<?= json_encode(array_map("intval",array_column($byCourse,'n'))) ?>'></canvas></div></div></div>
<?php admin_foot();
