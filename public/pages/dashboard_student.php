<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../../middleware/auth.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<?php
$enrolls = $pdo->prepare("SELECT c.* FROM enrollments e JOIN courses c ON c.id=e.course_id WHERE e.user_id=?");
$enrolls->execute([$_SESSION['user']['id']]);
$courses = $enrolls->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="card shadow-sm">
  <div class="card-body">
    <h1 class="h4 mb-3">My Courses</h1>
    <?php if (!$courses): ?>
      <p>You are not enrolled in any course yet.</p>
    <?php else: ?>
      <div class="list-group">
        <?php foreach ($courses as $c): ?>
          <a class="list-group-item list-group-item-action d-flex justify-content-between"
             href="course.php?id=<?= $c['id'] ?>">
            <span><?= e($c['title']) ?></span>
            <span class="small text-muted">&rarr;</span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
