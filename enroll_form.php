<form class="enroll-form" id="<?= $formId ?>" novalidate>
 <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
 <div class="mb-3"><input class="form-control form-control-lg" name="full_name" placeholder="Ism va familiya" required></div>
 <div class="mb-3"><input class="form-control form-control-lg phone-mask" name="phone" placeholder="+998 __ ___ __ __" inputmode="tel" required></div>
 <div class="mb-3"><select class="form-select form-select-lg" name="course_id" required>
  <option value="">Kursni tanlang</option>
  <?php foreach (db()->query('SELECT id,title FROM courses ORDER BY title') as $c): ?><option value="<?= $c['id'] ?>" <?= (isset($preCourse)&&$preCourse==$c['id'])?'selected':'' ?>><?= e($c['title']) ?></option><?php endforeach; ?></select></div>
 <button class="btn btn-grad btn-lg w-100 ripple" type="submit">Yuborish</button>
 <div class="form-msg mt-3"></div>
</form>
