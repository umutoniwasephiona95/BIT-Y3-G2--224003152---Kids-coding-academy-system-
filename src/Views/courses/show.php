<?php use App\Support\Curriculum; ?>
<?php $plan = Curriculum::for($course); $total = count($plan['lessons']); ?>
<div class="row-between">
  <h1><?= e($course['title']) ?></h1>
  <?php if ($canEdit): ?><a class="btn btn-sm" href="<?= e(url('course-form', ['id' => $course['course_id']])) ?>">Edit</a><?php endif; ?>
</div>
<section class="card">
  <p><span class="pill">Ages <?= e($course['age_group']) ?></span> <span class="pill pill-alt"><?= e($plan['label']) ?></span>
     <span class="pill pill-alt"><?= e($total) ?> lessons</span></p>
  <p><strong>Instructor:</strong> <?= e($course['instructor']) ?></p>
  <p><?= nl2br(e($course['description'])) ?></p>
</section>

<section class="card">
  <h2>What kids will learn</h2>
  <ol class="lessons">
    <?php foreach ($plan['lessons'] as $i => $l): ?>
      <li>
        <details>
          <summary><span class="lesson-no"><?= e($i + 1) ?></span> <?= e($l[0]) ?></summary>
          <p><?= e($l[1]) ?></p>
          <p class="project"><strong>Mini project:</strong> <?= e($l[2]) ?></p>
          <p><a class="btn btn-sm" href="<?= e(url('lesson', ['course_id' => $course['course_id'], 'n' => $i + 1])) ?>">Open lesson notes</a></p>
        </details>
      </li>
    <?php endforeach; ?>
  </ol>
</section>

<section class="card">
  <div class="row-between"><h2>Enrolled students (<?= count($enrolments) ?>)</h2>
    <?php if ($canEdit): ?><a class="btn btn-sm" href="<?= e(url('enrolment-form', ['course_id' => $course['course_id']])) ?>">Enrol a student</a><?php endif; ?></div>
  <?php if (!$enrolments): ?><p class="empty">Nobody is enrolled yet.</p><?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Student</th><th>Enrolled</th><th>Now studying</th><th>Progress</th></tr></thead><tbody>
    <?php foreach ($enrolments as $r): ?>
      <?php [$n, $done] = Curriculum::position((int) $r['progress_pct'], $total); ?>
      <tr><td><a href="<?= e(url('student-show', ['id' => $r['student_id']])) ?>"><?= e($r['student_name']) ?></a></td>
          <td><?= e(substr($r['enrolled_at'], 0, 10)) ?></td>
          <td><?= $done ? 'All lessons done' : e($n . '. ' . $plan['lessons'][$n - 1][0]) ?></td>
          <td><progress max="100" value="<?= e($r['progress_pct']) ?>"></progress> <?= e($r['progress_pct']) ?>%</td></tr>
    <?php endforeach; ?></tbody></table></div>
  <?php endif; ?>
</section>