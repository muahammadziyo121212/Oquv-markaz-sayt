<?php require_once __DIR__.'/_layout.php';
$keys=['site_name'=>'Markaz nomi','slogan'=>'Shior','phone'=>'Telefon','address'=>'Manzil','work_hours'=>'Ish vaqti','telegram'=>'Telegram havolasi','instagram'=>'Instagram havolasi',
'hero_title'=>'Bosh sahifa sarlavhasi','hero_text'=>'Bosh sahifa matni','about_text'=>'Biz haqimizda (tarix)','mission'=>'Missiya','stat_students'=>'Bitiruvchilar soni','stat_courses'=>'Kurslar soni','stat_teachers'=>'O‘qituvchilar soni','stat_years'=>'Yillik tajriba'];
if ($_SERVER['REQUEST_METHOD']==='POST') { if (!csrf_check($_POST['csrf'] ?? '')) die('CSRF');
  $st=db()->prepare('INSERT INTO settings(k,v) VALUES(?,?) ON CONFLICT(k) DO UPDATE SET v=excluded.v');
  foreach ($keys as $k=>$l) $st->execute([$k,trim($_POST[$k] ?? '')]);
  if ($u=upload('logo')) $st->execute(['logo',$u]);
  if (!empty($_POST['new_pass']) && strlen($_POST['new_pass'])>=6) db()->prepare('UPDATE admins SET password=? WHERE id=?')->execute([password_hash($_POST['new_pass'],PASSWORD_DEFAULT),$_SESSION['admin']]);
  header('Location: settings.php?saved=1'); exit; }
admin_head('Sayt sozlamalari'); ?>
<?php if (isset($_GET['saved'])): ?><div class="alert alert-success">Saqlandi!</div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="card-a p-4"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><div class="row g-3">
<?php foreach ($keys as $k=>$l): ?><div class="col-md-6"><label class="form-label small"><?= $l ?></label>
<?php if (in_array($k,['hero_text','about_text','mission'])): ?><textarea class="form-control" rows="3" name="<?= $k ?>"><?= e(setting($k)) ?></textarea><?php else: ?><input class="form-control" name="<?= $k ?>" value="<?= e(setting($k)) ?>"><?php endif; ?></div><?php endforeach; ?>
<div class="col-md-6"><label class="form-label small">Logotip (rasm)</label><input type="file" class="form-control" name="logo" accept="image/*"></div>
<div class="col-md-6"><label class="form-label small">Yangi admin paroli (ixtiyoriy, kamida 6 belgi)</label><input type="password" class="form-control" name="new_pass" autocomplete="new-password"></div></div>
<button class="btn btn-primary mt-4">Saqlash</button></form>
<?php admin_foot();
