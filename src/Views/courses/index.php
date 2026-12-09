<?php use App\Support\Csrf; ?>
<div class="row-between"><h1>Courses</h1><a class="btn" href="<?= e(url('course-form')) ?>">+ New course</a></div>
<form class="search" method="get" action="index.php" role="search">
  <input type="hidden" name="route" value="courses">
  <label class="sr-only" for="q">Search courses</label>
  <input id="q" name="q" type="search" placeholder="Search title, age group, instructor..." value="<?= e($q) ?>"
         data-live data-endpoint="api-courses" data-render="courses" data-target="#results">
  <button class="btn btn-sm" type="submit">Search</button>
</form>
<p id="live-status" class="status" aria-live="polite"></p>
<div class="table-wrap"><table>
  <thead><tr><th>Title</th><th>Ages</th><th>Instructor</th><th>Enrolled</th><th>Actions</th></tr></thead>
  <tbody id="results">
  <?php foreach ($courses as $c): ?>
    <tr>
      <td><a href="<?= e(url('course-show', ['id' => $c['course_id']])) ?>"><?= e($c['title']) ?></a></td>
      <td><?= e($c['age_group']) ?></td><td><?= e($c['instructor']) ?></td><td><?= e($c['enrolled']) ?></td>
      <td class="actions">
        <a class="btn btn-sm btn-ghost" href="<?= e(url('course-show', ['id' => $c['course_id']])) ?>">View</a>
        <?php if ($c['can_edit']): ?>
          <a class="btn btn-sm btn-ghost" href="<?= e(url('course-form', ['id' => $c['course_id']])) ?>">Edit</a>
          <form class="inline" method="post" action="<?= e(url('course-delete')) ?>" data-confirm="Delete this course and its enrolments?">
            <?= Csrf::field() ?><input type="hidden" name="course_id" value="<?= e($c['course_id']) ?>">
            <button class="btn btn-sm btn-danger" type="submit">Delete</button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$courses): ?><tr><td colspan="5" class="empty">No courses found.</td></tr><?php endif; ?>
  </tbody>
</table></div>