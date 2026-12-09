<?php use App\Support\Csrf; use App\Services\Validator; ?>
<section class="card narrow">
  <h1><?= e($title) ?></h1>
  <form method="post" action="<?= e(url('course-save')) ?>" data-validate>
    <?= Csrf::field() ?>
    <?php if ($id): ?><input type="hidden" name="course_id" value="<?= e($id) ?>"><?php endif; ?>
    <div class="field">
      <label for="title">Title</label>
      <input id="title" name="title" required minlength="3" maxlength="120" value="<?= old($input, 'title') ?>">
      <p class="field-error"><?= e($errors['title'] ?? '') ?></p>
    </div>
    <div class="field">
      <label for="age_group">Age group</label>
      <select id="age_group" name="age_group" required>
        <option value="">Choose...</option>
        <?php foreach (Validator::AGE_GROUPS as $g): ?>
          <option value="<?= e($g) ?>" <?= ($input['age_group'] ?? '') === $g ? 'selected' : '' ?>><?= e($g) ?> years</option>
        <?php endforeach; ?>
      </select>
      <p class="field-error"><?= e($errors['age_group'] ?? '') ?></p>
    </div>
    <div class="field">
      <label for="description">Description</label>
      <textarea id="description" name="description" rows="5" required minlength="10" maxlength="1000"><?= old($input, 'description') ?></textarea>
      <p class="field-error"><?= e($errors['description'] ?? '') ?></p>
    </div>
    <?php if ($instructors): ?>
    <div class="field">
      <label for="instructor_id">Instructor</label>
      <select id="instructor_id" name="instructor_id" required>
        <?php foreach ($instructors as $i): ?>
          <option value="<?= e($i['user_id']) ?>" <?= (string) ($input['instructor_id'] ?? '') === (string) $i['user_id'] ? 'selected' : '' ?>><?= e($i['username']) ?></option>
        <?php endforeach; ?>
      </select>
      <p class="field-error"><?= e($errors['instructor_id'] ?? '') ?></p>
    </div>
    <?php endif; ?>
    <button class="btn" type="submit">Save course</button>
    <a class="btn btn-ghost" href="<?= e(url('courses')) ?>">Cancel</a>
  </form>
</section>