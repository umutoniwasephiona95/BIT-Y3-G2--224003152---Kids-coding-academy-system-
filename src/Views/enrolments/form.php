<?php use App\Support\Csrf; ?>
<section class="card narrow">
  <h1><?= e($title) ?></h1>
  <form method="post" action="<?= e(url('enrolment-save')) ?>" data-validate>
    <?= Csrf::field() ?>
    <?php if ($id): ?>
      <input type="hidden" name="enrolment_id" value="<?= e($id) ?>">
      <p><strong><?= e($enrolment['student_name']) ?></strong> in <strong><?= e($enrolment['course_title']) ?></strong></p>
    <?php else: ?>
      <div class="field">
        <label for="course_id">Course</label>
        <select id="course_id" name="course_id" required>
          <option value="">Choose...</option>
          <?php foreach ($courses as $c): ?>
            <option value="<?= e($c['course_id']) ?>" <?= (string) ($input['course_id'] ?? '') === (string) $c['course_id'] ? 'selected' : '' ?>><?= e($c['title']) ?></option>
          <?php endforeach; ?>
        </select>
        <p class="field-error"><?= e($errors['course_id'] ?? '') ?></p>
      </div>
      <div class="field">
        <label for="student_id">Student</label>
        <select id="student_id" name="student_id" required>
          <option value="">Choose...</option>
          <?php foreach ($students as $s): ?>
            <option value="<?= e($s['student_id']) ?>" <?= (string) ($input['student_id'] ?? '') === (string) $s['student_id'] ? 'selected' : '' ?>><?= e($s['full_name']) ?></option>
          <?php endforeach; ?>
        </select>
        <p class="field-error"><?= e($errors['student_id'] ?? '') ?></p>
        <p class="muted">Child not in the list? <a href="<?= e(url('student-form')) ?>">Add a new student first</a>.</p>
      </div>
    <?php endif; ?>
    <div class="field">
      <label for="progress_pct">Progress (%)</label>
      <input id="progress_pct" name="progress_pct" type="number" min="0" max="100" step="1" required value="<?= old($input, 'progress_pct', '0') ?>">
      <p class="field-error"><?= e($errors['progress_pct'] ?? '') ?></p>
    </div>
    <button class="btn" type="submit">Save</button>
    <a class="btn btn-ghost" href="<?= e(url('enrolments')) ?>">Cancel</a>
  </form>
</section>