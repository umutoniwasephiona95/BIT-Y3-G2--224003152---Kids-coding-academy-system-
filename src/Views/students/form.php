<?php use App\Support\Csrf; ?>
<section class="card narrow">
  <h1><?= e($title) ?></h1>
  <form method="post" action="<?= e(url('student-save')) ?>" data-validate>
    <?= Csrf::field() ?>
    <?php if ($id): ?><input type="hidden" name="student_id" value="<?= e($id) ?>"><?php endif; ?>
    <div class="field">
      <label for="full_name">Full name</label>
      <input id="full_name" name="full_name" required minlength="2" maxlength="100" value="<?= old($input, 'full_name') ?>">
      <p class="field-error"><?= e($errors['full_name'] ?? '') ?></p>
    </div>
    <div class="field">
      <label for="dob">Date of birth</label>
      <input id="dob" name="dob" type="date" required max="<?= e(date('Y-m-d')) ?>" value="<?= old($input, 'dob') ?>">
      <p class="field-error"><?= e($errors['dob'] ?? '') ?></p>
    </div>
    <div class="field">
      <label for="parent_phone">Parent phone</label>
      <input id="parent_phone" name="parent_phone" type="tel" required pattern="\+?[0-9 \-()]{9,20}" title="9-15 digits, optional +" value="<?= old($input, 'parent_phone') ?>">
      <p class="field-error"><?= e($errors['parent_phone'] ?? '') ?></p>
    </div>
    <button class="btn" type="submit">Save student</button>
    <a class="btn btn-ghost" href="<?= e(url('students')) ?>">Cancel</a>
  </form>
</section>