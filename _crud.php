<?php require_once __DIR__.'/_layout.php';
/** Universal CRUD. $fields: name=>[label,type(text|textarea|number|select|file),options?] */
function crud(string $table, string $title, array $fields, string $listSql, array $cols): void {
  $pdo=db();
  if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) die('CSRF xatosi');
    if (($_POST['do'] ?? '')==='delete') $pdo->prepare("DELETE FROM $table WHERE id=?")->execute([(int)$_POST['id']]);
    else { $v=[]; foreach ($fields as $n=>$f) { if ($f[1]==='file') { $u=upload($n); if ($u) $v[$n]=$u; } else $v[$n]=trim($_POST[$n] ?? ''); }
      $id=(int)($_POST['id'] ?? 0);
      if ($id) $pdo->prepare("UPDATE $table SET ".implode(',',array_map(fn($k)=>"$k=?",array_keys($v)))." WHERE id=?")->execute([...array_values($v),$id]);
      else $pdo->prepare("INSERT INTO $table(".implode(',',array_keys($v)).") VALUES(".implode(',',array_fill(0,count($v),'?')).")")->execute(array_values($v)); }
    header('Location: '.basename($_SERVER['PHP_SELF'])); exit; }
  $edit=null; if (!empty($_GET['edit'])) { $s=$pdo->prepare("SELECT * FROM $table WHERE id=?"); $s->execute([(int)$_GET['edit']]); $edit=$s->fetch(); }
  $rows=$pdo->query($listSql)->fetchAll();
  admin_head($title); ?>
<div class="row g-4"><div class="col-xl-4"><div class="card-a p-3"><h6 class="fw-bold"><?= $edit?'Tahrirlash':'Yangi qo‘shish' ?></h6>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
<?php foreach ($fields as $n=>$f): $val=$edit[$n] ?? ''; ?><div class="mb-3"><label class="form-label small"><?= e($f[0]) ?></label>
<?php if ($f[1]==='textarea'): ?><textarea class="form-control" rows="4" name="<?= $n ?>"><?= e($val) ?></textarea>
<?php elseif ($f[1]==='select'): ?><select class="form-select" name="<?= $n ?>"><option value="">—</option><?php foreach ($f[2] as $k=>$l): ?><option value="<?= $k ?>" <?= (string)$val===(string)$k?'selected':'' ?>><?= e($l) ?></option><?php endforeach; ?></select>
<?php elseif ($f[1]==='file'): ?><input class="form-control" type="file" name="<?= $n ?>" accept="image/*">
<?php else: ?><input class="form-control" type="<?= $f[1] ?>" name="<?= $n ?>" value="<?= e((string)$val) ?>"><?php endif; ?></div><?php endforeach; ?>
<button class="btn btn-primary">Saqlash</button><?php if ($edit): ?> <a class="btn btn-light" href="<?= basename($_SERVER['PHP_SELF']) ?>">Bekor</a><?php endif; ?></form></div></div>
<div class="col-xl-8"><div class="card-a p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><?php foreach ($cols as $c): ?><th><?= e($c) ?></th><?php endforeach; ?><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><?php foreach (array_keys($cols) as $k): ?><td><?= e(mb_strimwidth((string)$r[$k],0,60,'…')) ?></td><?php endforeach; ?>
<td class="text-nowrap"><a class="btn btn-sm btn-light" href="?edit=<?= $r['id'] ?>"><i class="bi bi-pencil"></i></a>
<form method="post" class="d-inline js-confirm"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button></form></td></tr><?php endforeach; ?>
</tbody></table></div></div></div></div>
<?php admin_foot(); }
