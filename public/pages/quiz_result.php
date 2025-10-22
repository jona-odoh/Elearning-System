<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../../middleware/auth.php'; ?>

<?php
$attempt_id = (int)($_GET['id'] ?? 0);
$a = $pdo->prepare("SELECT qa.*, q.title, q.pass_mark FROM quiz_attempts qa JOIN quizzes q ON q.id=qa.quiz_id WHERE qa.id=? AND qa.user_id=?");
$a->execute([$attempt_id, $_SESSION['user']['id']]);
$attempt = $a->fetch(PDO::FETCH_ASSOC);
if (!$attempt){ require __DIR__ . '/../partials/navbar.php'; echo "<div class='alert alert-danger'>Result not found.</div>"; require __DIR__ . '/../partials/footer.php'; exit; }
$passed = $attempt['score'] >= $attempt['pass_mark'];
?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<div class="card shadow-sm">
  <div class="card-body">
    <h1 class="h4"><?= e($attempt['title']) ?> - Result</h1>
    <p class="mb-1">Score: <strong><?= (int)$attempt['score'] ?>%</strong></p>
    <p class="<?= $passed ? 'text-success' : 'text-danger' ?> fw-semibold">
      <?= $passed ? 'Congratulations! You passed.' : 'You did not meet the pass mark.' ?>
    </p>
    <a class="btn btn-secondary" href="course.php?id=<?= (int)$attempt['quiz_id'] ?>">Back to Course</a>
  </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
