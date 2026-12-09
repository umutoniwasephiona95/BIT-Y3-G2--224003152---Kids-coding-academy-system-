<?php use App\Support\Auth; ?>
<section class="hero">
  <h1>Hello, <?= e(Auth::user()['username']) ?>! &#128075;</h1>
  <p>Teach kids to code, one lesson at a time. Pick a course, enrol a student and watch their progress grow.</p>
  <p>
    <a class="btn btn-accent" href="<?= e(url('courses')) ?>">Browse courses</a>
    <a class="btn btn-light" href="<?= e(url('enrolment-form')) ?>">Enrol a student</a>
  </p>
</section>
<div class="stats">
  <div class="stat"><span class="num"><?= e($courses) ?></span><span>Courses</span></div>
  <div class="stat"><span class="num"><?= e($students) ?></span><span>Students</span></div>
  <div class="stat"><span class="num"><?= e($stats['total']) ?></span><span>Enrolments</span></div>
  <div class="stat"><span class="num"><?= e(round((float) $stats['avg_progress'])) ?>%</span><span>Average progress</span></div>
  <div class="stat"><span class="num"><?= e($stats['completed']) ?></span><span>Completed</span></div>
</div>
<section class="card">
  <div class="row-between"><h2>Recent enrolments</h2><a class="btn btn-sm" href="<?= e(url('enrolments')) ?>">See all</a></div>
  <?php if (!$recent): ?>
    <p class="empty">No enrolments yet.</p>
  <?php else: ?>
    <div class="table-wrap"><table>
      <thead><tr><th>Student</th><th>Course</th><th>Progress</th></tr></thead>
      <tbody>
      <?php foreach ($recent as $r): ?>
        <tr><td><?= e($r['student_name']) ?></td><td><?= e($r['course_title']) ?></td>
            <td><progress max="100" value="<?= e($r['progress_pct']) ?>"></progress> <?= e($r['progress_pct']) ?>%</td></tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
</section>