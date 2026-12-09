<?php use App\Support\{Auth, Csrf}; ?>
<div class="row-between"><h1>Users</h1><a class="btn" href="<?= e(url('user-form')) ?>">+ New user</a></div>
<div class="table-wrap"><table>
  <thead><tr><th>Username</th><th>Email</th><th>Role</th><th>Courses</th><th>Joined</th><th>Actions</th></tr></thead><tbody>
  <?php foreach ($users as $u): ?>
    <tr><td><?= e($u['username']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role']) ?></td><td><?= e($u['course_count']) ?></td><td><?= e(substr($u['created_at'], 0, 10)) ?></td>
      <td class="actions">
        <a class="btn btn-sm btn-ghost" href="<?= e(url('user-form', ['id' => $u['user_id']])) ?>">Edit</a>
        <?php if ((int) $u['user_id'] !== Auth::id()): ?>
        <form class="inline" method="post" action="<?= e(url('user-delete')) ?>" data-confirm="Delete this user?">
          <?= Csrf::field() ?><input type="hidden" name="user_id" value="<?= e($u['user_id']) ?>">
          <button class="btn btn-sm btn-danger" type="submit">Delete</button>
        </form>
        <?php endif; ?>
      </td></tr>
  <?php endforeach; ?></tbody></table></div>