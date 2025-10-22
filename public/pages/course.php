<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../../middleware/auth.php'; ?>
<?php require_once __DIR__ . '/../../config/db.php'; ?>
<?php require_once __DIR__ . '/../../helpers.php'; ?>

<?php
// Handle enroll
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action'] ?? '')==='enroll'){
  $cid = (int)($_POST['course_id'] ?? 0);
  if ($cid){
    $stmt = $pdo->prepare("INSERT IGNORE INTO enrollments (user_id, course_id) VALUES (?,?)");
    $stmt->execute([$_SESSION['user']['id'], $cid]);
    redirect("pages/course.php?id=".$cid);
  }
}

$cid = (int)($_GET['id'] ?? 0);
$c = $pdo->prepare("SELECT * FROM courses WHERE id=? AND is_published=1");
$c->execute([$cid]);
$course = $c->fetch(PDO::FETCH_ASSOC);
if (!$course){ echo "<div class='alert alert-danger'>Course not found.</div>"; require __DIR__ . '/../partials/footer.php'; exit; }

$lessons = $pdo->prepare("SELECT * FROM lessons WHERE course_id=? ORDER BY position ASC");
$lessons->execute([$cid]);
$lessons = $lessons->fetchAll(PDO::FETCH_ASSOC);

$quiz = $pdo->prepare("SELECT * FROM quizzes WHERE course_id=? LIMIT 1");
$quiz->execute([$cid]);
$quiz = $quiz->fetch(PDO::FETCH_ASSOC);
?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<div class="row">
  <div class="col-md-8">
    <div class="card shadow-sm mb-3">
      <div class="card-body">
        <h1 class="h4 mb-2"><?= e($course['title']) ?></h1>
        <p><?= nl2br(e($course['description'])) ?></p>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <h2 class="h5 mb-3">Lessons</h2>
        <ol class="list-group list-group-numbered">
          <?php foreach ($lessons as $l): 
            $p = $pdo->prepare("SELECT completed FROM lesson_progress WHERE user_id=? AND lesson_id=?");
            $p->execute([$_SESSION['user']['id'], $l['id']]);
            $progress = $p->fetch(PDO::FETCH_ASSOC);
          ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <a href="lesson.php?id=<?= $l['id'] ?>" class="text-decoration-none"><?= e($l['title']) ?></a>
              <?php if ($progress && $progress['completed']): ?>
                <span class="badge bg-success">Done</span>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>
    </div>

    <?php if ($quiz): ?>
      <div class="card shadow-sm mt-3">
        <div class="card-body">
          <h2 class="h5">Final Quiz</h2>
          <p>Pass mark: <?= (int)$quiz['pass_mark'] ?>%</p>
          <a class="btn btn-primary" href="quiz_take.php?id=<?= $quiz['id'] ?>">Start Quiz</a>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h2 class="h6">Your Progress</h2>
        <?php
          $total = count($lessons);
          $done = $pdo->prepare("SELECT COUNT(*) FROM lesson_progress WHERE user_id=? AND completed=1 AND lesson_id IN (SELECT id FROM lessons WHERE course_id=?)");
          $done->execute([$_SESSION['user']['id'], $cid]);
          $completed = (int)$done->fetchColumn();
          $pct = $total ? round(100 * $completed / $total) : 0;
        ?>
        <div class="progress mb-2"><div class="progress-bar" style="width:<?= $pct ?>%"><?= $pct ?>%</div></div>
        <small><?= $completed ?>/<?= $total ?> lessons completed</small>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
