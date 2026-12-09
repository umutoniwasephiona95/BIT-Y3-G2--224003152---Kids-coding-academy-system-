<?php use App\Support\Materials; ?>
<?php $total = count($plan['lessons']); $lesson = $plan['lessons'][$n - 1]; [$resName, $resUrl] = Materials::resource($plan['key']); ?>
<p class="crumbs"><a href="<?= e(url('courses')) ?>">Courses</a> &rsaquo;
  <a href="<?= e(url('course-show', ['id' => $course['course_id']])) ?>"><?= e($course['title']) ?></a> &rsaquo; Lesson <?= e($n) ?></p>

<section class="card">
  <p><span class="pill">Lesson <?= e($n) ?> of <?= e($total) ?></span> <span class="pill pill-alt"><?= e($plan['label']) ?></span></p>
  <h1><?= e($lesson[0]) ?></h1>
  <p class="lead"><?= e($lesson[1]) ?></p>
</section>

<?php if ($material): ?>
<section class="card">
  <h2>&#128214; Notes</h2>
  <?php foreach ($material['notes'] as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
</section>

<?php if ($material['code']): ?>
<section class="card">
  <h2>&#128187; Example</h2>
  <pre class="code"><code><?= e($material['code']) ?></code></pre>
</section>
<?php endif; ?>

<section class="card">
  <h2>&#127919; Try it yourself</h2>
  <ol class="practice"><?php foreach ($material['practice'] as $t): ?><li><?= e($t) ?></li><?php endforeach; ?></ol>
  <p class="project"><strong>Mini project:</strong> <?= e($lesson[2]) ?></p>
</section>

<section class="card">
  <h2>&#10067; Quick check</h2>
  <p><?= e($material['quiz'][0]) ?></p>
  <details class="answer"><summary>Show the answer</summary><p><?= e($material['quiz'][1]) ?></p></details>
</section>
<?php else: ?>
<section class="card"><p class="empty">Notes for this lesson are not written yet. Mini project: <?= e($lesson[2]) ?></p></section>
<?php endif; ?>

<section class="card">
  <p>More to read: <a href="<?= e($resUrl) ?>" target="_blank" rel="noopener noreferrer"><?= e($resName) ?></a></p>
  <div class="row-between">
    <?php if ($n > 1): ?><a class="btn btn-ghost" href="<?= e(url('lesson', ['course_id' => $course['course_id'], 'n' => $n - 1])) ?>">&larr; Previous lesson</a><?php else: ?><span></span><?php endif; ?>
    <?php if ($n < $total): ?><a class="btn" href="<?= e(url('lesson', ['course_id' => $course['course_id'], 'n' => $n + 1])) ?>">Next lesson &rarr;</a>
    <?php else: ?><a class="btn" href="<?= e(url('course-show', ['id' => $course['course_id']])) ?>">Back to course</a><?php endif; ?>
  </div>
</section>