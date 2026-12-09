<?php use App\Support\Curriculum; ?>
<div class="row-between"><h1><?= e($student['full_name']) ?></h1>
  <a class="btn btn-sm" href="<?= e(url('student-form', ['id' => $student['student_id']])) ?>">Edit</a></div>
<section class="card">
  <p><strong>Age:</strong> <?= e($age) ?> (born <?= e($student['dob']) ?>) &middot; <strong>Parent phone:</strong> <?= e($student['parent_phone']) ?></p>
</section>
<section class="card">
  <div class="row-between"><h2>Learning journey</h2><a class="btn btn-sm" href="<?= e(url('enrolment-form', ['student_id' => $student['student_id']])) ?>">Enrol in a course</a></div>
  <?php if (!$enrolments): ?><p class="empty">Not enrolled in any course.</p><?php else: ?>
  <div class="table-wrap"><table><thead><tr><th>Course</th><th>Ages</th><th>Now studying</th><th>Progress</th></tr></thead><tbody>
  <?php foreach ($enrolments as $r): ?>
    <?php $plan = Curriculum::for(['title' => $r['course_title'], 'age_group' => $r['age_group']]); $total = count($plan['lessons']);
          [$n, $done] = Curriculum::position((int) $r['progress_pct'], $total); ?>
    <tr><td><a href="<?= e(url('course-show', ['id' => $r['course_id']])) ?>"><?= e($r['course_title']) ?></a></td><td><?= e($r['age_group']) ?></td>
        <td><?= $done ? 'Course completed' : e('Lesson ' . $n . ' of ' . $total . ': ' . $plan['lessons'][$n - 1][0]) ?></td>
        <td><progress max="100" value="<?= e($r['progress_pct']) ?>"></progress> <?= e($r['progress_pct']) ?>%</td></tr>
  <?php endforeach; ?></tbody></table></div>
  <?php endif; ?>
</section>