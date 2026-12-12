<?php require_once __DIR__.'/_layout.php';
$statuses=['new'=>'Yangi','called'=>'Qo‘ng‘iroq qilindi','enrolled'=>'Kursga yozildi','cancelled'=>'Bekor qilindi'];
if ($_SERVER['REQUEST_METHOD']==='POST') { if (!csrf_check($_POST['csrf'] ?? '')) die('CSRF');
  if (($_POST['do'] ?? '')==='delete') db()->prepare('DELETE FROM leads WHERE id=?')->execute([(int)$_POST['id']]);
  elseif (isset($statuses[$_POST['status'] ?? ''])) db()->prepare('UPDATE leads SET status=? WHERE id=?')->execute([$_POST['status'],(int)$_POST['id']]);
  header('Location: leads.php'); exit; }
$rows=db()->query('SELECT l.*,c.title FROM leads l LEFT JOIN courses c ON c.id=l.course_id ORDER BY l.id DESC')->fetchAll();
admin_head('Kelib tushgan arizalar'); ?>
<div class="mb-3"><a class="btn btn-success" href="export.php?fmt=csv"><i class="bi bi-filetype-csv"></i> CSV</a> <a class="btn btn-outline-success" href="export.php?fmt=xlsx"><i class="bi bi-file-earmark-excel"></i> Excel</a></div>
<div class="card-a p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>#</th><th>Ism</th><th>Telefon</th><th>Kurs</th><th>Vaqt</th><th>Holat</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><?= $r['id'] ?></td><td><?= e($r['full_name']) ?></td><td><a href="tel:<?= e($r['phone']) ?>"><?= e($r['phone']) ?></a></td><td><?= e($r['title']) ?></td><td class="small"><?= e($r['created_at']) ?></td>
<td><form method="post"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="id" value="<?= $r['id'] ?>"><select name="status" class="form-select form-select-sm status-sel st-<?= $r['status'] ?>"><?php foreach ($statuses as $k=>$l): ?><option value="<?= $k ?>" <?= $r['status']===$k?'selected':'' ?>><?= $l ?></option><?php endforeach; ?></select></form></td>
<td><form method="post" class="js-confirm"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button></form></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php admin_foot();
