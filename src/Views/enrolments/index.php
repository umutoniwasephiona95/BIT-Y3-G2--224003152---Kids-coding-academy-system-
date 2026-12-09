<?php use App\Support\Csrf; ?>
<div class="row-between"><h1>Enrolments</h1><a class="btn" href="<?= e(url('enrolment-form')) ?>">+ Enrol student</a></div>
<form class="search" method="get" action="index.php" role="search">
  <input type="hidden" name="route" value="enrolments">
  <label class="sr-only" for="q">Search enrolments</label>
  <input id="q" name="q" type="search" placeholder="Search by student or course..." value="<?= e($q) ?>"
         data-live data-endpoint="api-enrolments" data-render="enrolments" data-target="#results">
  <button class="btn btn-sm" type="submit">Search</button>
</form>
<p id="live-status" class="status" aria-live="polite"></p>
<div class="table-wrap"><table>
  <thead><tr><th>Student</th><th>Course</th><th>Enrolled</th><th>Progress</th><th>Actions</th></tr></thead>
  <tbody id="results">
  <?php foreach ($enrolments as $r): ?>
    <tr>
      <td><a href="<?= e(url('student-show', ['id' => $r['student_id']])) ?>"><?= e($r['student_name']) ?></a></td>
      <td><a href="<?= e(url('course-show', ['id' => $r['course_id']])) ?>"><?= e($r['course_title']) ?></a></td>
      <td><?= e(substr($r['enrolled_at'], 0, 10)) ?></td>
      <td><label class="sr-only" for="p<?= e($r['enrolment_id']) ?>">Progress</label>
        <input id="p<?= e($r['enrolment_id']) ?>" class="progress-range" type="range" min="0" max="100" step="5" value="<?= e($r['progress_pct']) ?>" data-id="<?= e($r['enrolment_id']) ?>" data-saved="<?= e($r['progress_pct']) ?>" <?= $r['can_manage'] ? '' : 'disabled' ?>>
        <output><?= e($r['progress_pct']) ?>%</output></td>
      <td class="actions">
        <?php if ($r['can_manage']): ?>
        <a class="btn btn-sm btn-ghost" href="<?= e(url('enrolment-form', ['id' => $r['enrolment_id']])) ?>">Edit</a>
        <form class="inline" method="post" action="<?= e(url('enrolment-delete')) ?>" data-confirm="Remove this enrolment?">
          <?= Csrf::field() ?><input type="hidden" name="enrolment_id" value="<?= e($r['enrolment_id']) ?>">
          <button class="btn btn-sm btn-danger" type="submit">Remove</button>
        </form>
        <?php else: ?><span class="muted">View only</span><?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$enrolments): ?><tr><td colspan="5" class="empty">No enrolments found.</td></tr><?php endif; ?>
  </tbody>
</table></div>