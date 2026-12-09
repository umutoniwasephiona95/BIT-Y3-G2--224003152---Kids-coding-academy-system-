<?php use App\Support\Csrf; ?>
<div class="row-between"><h1>Students</h1><a class="btn" href="<?= e(url('student-form')) ?>">+ New student</a></div>
<form class="search" method="get" action="index.php" role="search">
  <input type="hidden" name="route" value="students">
  <label class="sr-only" for="q">Search students</label>
  <input id="q" name="q" type="search" placeholder="Search by name or parent phone..." value="<?= e($q) ?>"
         data-live data-endpoint="api-students" data-render="students" data-target="#results">
  <button class="btn btn-sm" type="submit">Search</button>
</form>
<p id="live-status" class="status" aria-live="polite"></p>
<div class="table-wrap"><table>
  <thead><tr><th>Name</th><th>Date of birth</th><th>Parent phone</th><th>Courses</th><th>Actions</th></tr></thead>
  <tbody id="results">
  <?php foreach ($students as $s): ?>
    <tr>
      <td><a href="<?= e(url('student-show', ['id' => $s['student_id']])) ?>"><?= e($s['full_name']) ?></a></td>
      <td><?= e($s['dob']) ?></td><td><?= e($s['parent_phone']) ?></td><td><?= e($s['enrolled']) ?></td>
      <td class="actions">
        <a class="btn btn-sm btn-ghost" href="<?= e(url('student-form', ['id' => $s['student_id']])) ?>">Edit</a>
        <?php if ($isAdmin): ?>
          <form class="inline" method="post" action="<?= e(url('student-delete')) ?>" data-confirm="Delete this student and their enrolments?">
            <?= Csrf::field() ?><input type="hidden" name="student_id" value="<?= e($s['student_id']) ?>">
            <button class="btn btn-sm btn-danger" type="submit">Delete</button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$students): ?><tr><td colspan="5" class="empty">No students found.</td></tr><?php endif; ?>
  </tbody>
</table></div>