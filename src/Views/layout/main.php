<?php use App\Support\{Auth, Csrf, Flash}; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= e(Csrf::token()) ?>">
  <title><?= e($title) ?> | Kids Coding Academy</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/app.js" defer></script>
</head>
<body>
<header class="site-header">
  <a class="brand" href="<?= e(url('dashboard')) ?>"><span class="logo" aria-hidden="true">&lt;/&gt;</span> Kids Coding Academy</a>
  <?php if (Auth::check()): ?>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-nav">Menu</button>
    <nav id="main-nav" class="main-nav" aria-label="Main">
      <a href="<?= e(url('dashboard')) ?>">Dashboard</a>
      <a href="<?= e(url('courses')) ?>">Courses</a>
      <a href="<?= e(url('students')) ?>">Students</a>
      <a href="<?= e(url('enrolments')) ?>">Enrolments</a>
      <?php if (Auth::isAdmin()): ?><a href="<?= e(url('users')) ?>">Users</a><?php endif; ?>
      <form method="post" action="<?= e(url('logout')) ?>" class="inline">
        <?= Csrf::field() ?>
        <button class="btn btn-ghost" type="submit">Log out (<?= e(Auth::user()['username']) ?>)</button>
      </form>
    </nav>
  <?php else: ?>
    <nav class="main-nav open-always" aria-label="Main">
      <a href="<?= e(url('login')) ?>">Log in</a>
      <a href="<?= e(url('register')) ?>">Register</a>
    </nav>
  <?php endif; ?>
</header>
<main class="container">
  <?php foreach (Flash::pull() as $f): ?>
    <div class="alert alert-<?= e($f['type']) ?>" role="status"><?= e($f['message']) ?></div>
  <?php endforeach; ?>
  <?= $content ?>
</main>
<footer class="site-footer">Kids Coding Academy &middot; Web Programming project</footer>
</body>
</html>