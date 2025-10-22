<?php require_once __DIR__ . '/partials/header.php'; ?>
<?php require_once __DIR__ . '/partials/navbar.php'; ?>
<?php require_once __DIR__ . '/../helpers.php'; ?>

<?php
require_once __DIR__ . '/../config/db.php';

// Simple home feed with the Entrepreneurship course
$courses = $pdo->query("SELECT * FROM courses WHERE is_published=1 ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="row">
  <div class="col-12 mb-3">
    <div class="p-4 bg-white border rounded shadow-sm">
      <h1 class="h3">Learn Entrepreneurship Basics</h1>
      <p class="mb-0">Enroll, study bite-sized lessons, and test yourself with a quick quiz.</p>
    </div>
  </div>

  <?php foreach ($courses as $c): ?>
    <div class="col-md-6">
      <div class="card shadow-sm mb-3">
        <div class="card-body">
          <h2 class="h5"><?= e($c['title']) ?></h2>
          <p><?= nl2br(e($c['description'])) ?></p>
          <?php if (is_logged_in()): ?>
            <?php
              $en = $pdo->prepare("SELECT id FROM enrollments WHERE user_id=? AND course_id=?");
              $en->execute([$_SESSION['user']['id'], $c['id']]);
              $enrolled = $en->fetch();
            ?>
            <?php if (!$enrolled): ?>
              <form method="post" action="pages/course.php">
                <input type="hidden" name="action" value="enroll">
                <input type="hidden" name="course_id" value="<?= $c['id'] ?>">
                <button class="btn btn-primary">Enroll</button>
              </form>
            <?php else: ?>
              <a class="btn btn-success" href="pages/course.php?id=<?= $c['id'] ?>">Continue learning</a>
            <?php endif; ?>
          <?php else: ?>
            <a class="btn btn-outline-primary" href="auth/login.php">Login to enroll</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
