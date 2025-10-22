<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../../middleware/auth.php'; ?>
<?php
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT l.*, c.title as course_title FROM lessons l JOIN courses c ON c.id=l.course_id WHERE l.id=?");
$stmt->execute([$id]);
$lesson = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$lesson){ require __DIR__ . '/../partials/navbar.php'; echo "<div class='alert alert-danger'>Lesson not found.</div>"; require __DIR__ . '/../partials/footer.php'; exit; }

// mark progress if user clicks Complete
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action'] ?? '')==='complete') {
  $pdo->prepare("INSERT INTO lesson_progress (user_id, lesson_id, completed) VALUES (?,?,1)
                 ON DUPLICATE KEY UPDATE completed=1")
      ->execute([$_SESSION['user']['id'], $id]);
  header("Location: course.php?id=".$lesson['course_id']);
  exit;
}
?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<div class="card shadow-sm">
  <div class="card-body">
    <a href="course.php?id=<?= $lesson['course_id'] ?>" class="small text-decoration-none">&larr; Back to course</a>
    <h1 class="h4 mt-2"><?= e($lesson['title']) ?></h1>
    <?php if ($lesson['video_url']): ?>
      <div class="ratio ratio-16x9 mb-3">
        <iframe src="<?= e($lesson['video_url']) ?>" allowfullscreen></iframe>
      </div>
    <?php endif; ?>
    <div class="mb-3"><?= nl2br(e($lesson['content'])) ?></div>
    <form method="post">
      <input type="hidden" name="action" value="complete">
      <button class="btn btn-success">Mark as Completed</button>
    </form>
  </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
