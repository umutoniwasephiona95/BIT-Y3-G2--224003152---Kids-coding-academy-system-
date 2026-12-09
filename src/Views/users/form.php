<?php use App\Support\Csrf; use App\Services\Validator; ?>
<section class="card narrow">
  <h1><?= e($title) ?></h1>
  <form method="post" action="<?= e(url('user-save')) ?>" data-validate>
    <?= Csrf::field() ?>
    <?php if ($id): ?><input type="hidden" name="user_id" value="<?= e($id) ?>"><?php endif; ?>
    <div class="field">
      <label for="username">Username</label>
      <input id="username" name="username" required pattern="[A-Za-z0-9_]{3,30}" title="3-30 letters, digits or underscores" value="<?= old($input, 'username') ?>">
      <p class="field-error"><?= e($errors['username'] ?? '') ?></p>
    </div>
    <div class="field">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" required maxlength="120" value="<?= old($input, 'email') ?>">
      <p class="field-error"><?= e($errors['email'] ?? '') ?></p>
    </div>
    <div class="field">
      <label for="role">Role</label>
      <select id="role" name="role" required>
        <?php foreach (Validator::ROLES as $r): ?>
          <option value="<?= e($r) ?>" <?= ($input['role'] ?? '') === $r ? 'selected' : '' ?>><?= e($r) ?></option>
        <?php endforeach; ?>
      </select>
      <p class="field-error"><?= e($errors['role'] ?? '') ?></p>
    </div>
    <div class="field">
      <label for="password">Password <?= $id ? '<small>(leave blank to keep current)</small>' : '' ?></label>
      <input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" <?= $id ? '' : 'required' ?>>
      <p class="field-error"><?= e($errors['password'] ?? '') ?></p>
    </div>
    <button class="btn" type="submit">Save user</button>
    <a class="btn btn-ghost" href="<?= e(url('users')) ?>">Cancel</a>
  </form>
</section>