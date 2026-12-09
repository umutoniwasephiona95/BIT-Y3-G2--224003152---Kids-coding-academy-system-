<?php use App\Support\Csrf; ?>
<section class="card narrow">
  <h1>Instructor registration</h1>
  <p class="muted">This creates a <strong>staff (instructor) account</strong>. Children are added after you log in, under <strong>Students &rarr; New student</strong>.</p>
  <form method="post" action="<?= e(url('register-post')) ?>" data-validate>
    <?= Csrf::field() ?>
    <div class="field">
      <label for="username">Username</label>
      <input id="username" name="username" required pattern="[A-Za-z0-9_]{3,30}" title="3-30 letters, digits or underscores" autocomplete="username" value="<?= old($input, 'username') ?>">
      <p class="field-error"><?= e($errors['username'] ?? '') ?></p>
    </div>
    <div class="field">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" required maxlength="120" autocomplete="email" value="<?= old($input, 'email') ?>">
      <p class="field-error"><?= e($errors['email'] ?? '') ?></p>
    </div>
    <div class="field">
      <label for="password">Password <small>(8+ characters, letters and digits)</small></label>
      <input id="password" name="password" type="password" required minlength="8" maxlength="72" autocomplete="new-password">
      <p class="field-error"><?= e($errors['password'] ?? '') ?></p>
    </div>
    <div class="field">
      <label for="password_confirm">Confirm password</label>
      <input id="password_confirm" name="password_confirm" type="password" required autocomplete="new-password" data-match="password">
      <p class="field-error"><?= e($errors['password_confirm'] ?? '') ?></p>
    </div>
    <button class="btn" type="submit">Create account</button>
  </form>
  <p class="muted">Already registered? <a href="<?= e(url('login')) ?>">Log in</a>.</p>
</section>