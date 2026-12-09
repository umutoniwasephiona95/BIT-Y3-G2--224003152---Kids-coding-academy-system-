<?php use App\Support\Csrf; ?>
<section class="card narrow">
  <h1>Log in</h1>
  <?php if (!empty($errors['form'])): ?><div class="alert alert-error" role="alert"><?= e($errors['form']) ?></div><?php endif; ?>
  <form method="post" action="<?= e(url('login-post')) ?>" data-validate>
    <?= Csrf::field() ?>
    <div class="field">
      <label for="username">Username or email</label>
      <input id="username" name="username" required maxlength="120" autocomplete="username" value="<?= old($input, 'username') ?>">
      <p class="field-error"><?= e($errors['username'] ?? '') ?></p>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input id="password" name="password" type="password" required autocomplete="current-password">
      <p class="field-error"><?= e($errors['password'] ?? '') ?></p>
    </div>
    <button class="btn" type="submit">Log in</button>
  </form>
  <p class="muted">New instructor? <a href="<?= e(url('register')) ?>">Create an account</a>.</p>
</section>