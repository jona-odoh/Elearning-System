<?php require_once __DIR__ . '/../partials/header.php'; if (!is_admin()) redirect('../auth/login.php'); ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<?php
// Create quiz
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action'] ?? '')==='create_quiz'){
  $pdo->prepare("INSERT INTO quizzes (course_id,title,pass_mark) VALUES (?,?,?)")
      ->execute([(int)$_POST['course_id'], trim($_POST['title']), (int)$_POST['pass_mark']]);
}
// Add Q & options
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action'] ?? '')==='add_q'){
  $pdo->prepare("INSERT INTO questions (quiz_id,body) VALUES (?,?)")->execute([(int)$_POST['quiz_id'], trim($_POST['body'])]);
  $qid = $pdo->lastInsertId();
  foreach ($_POST['opt'] as $i=>$body){
    $is = isset($_POST['correct']) && (int)$_POST['correct']===$i ? 1 : 0;
    $pdo->prepare("INSERT INTO options (question_id,body,is_correct) VALUES (?,?,?)")->execute([$qid, trim($body), $is]);
  }
}
if (($_GET['delete_q'] ?? '')){
  $pdo->prepare("DELETE FROM questions WHERE id=?")->execute([(int)$_GET['delete_q']]);
}

$courses = $pdo->query("SELECT id,title FROM courses")->fetchAll(PDO::FETCH_ASSOC);
$quizzes = $pdo->query("SELECT q.*, c.title as course FROM quizzes q JOIN courses c ON c.id=q.course_id ORDER BY q.id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="card shadow-sm">
  <div class="card-body">
    <h1 class="h5">Quizzes</h1>
    <form method="post" class="row g-2 mb-4">
      <input type="hidden" name="action" value="create_quiz">
      <div class="col-md-3">
        <select name="course_id" class="form-select"><?php foreach ($courses as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['title']) ?></option><?php endforeach; ?></select>
      </div>
      <div class="col-md-4"><input name="title" class="form-control" placeholder="Quiz title" required></div>
      <div class="col-md-2"><input type="number" name="pass_mark" class="form-control" placeholder="Pass %" value="60" min="1" max="100"></div>
      <div class="col-md-2"><button class="btn btn-primary w-100">Create</button></div>
    </form>

    <?php foreach ($quizzes as $q): 
      $qs = $pdo->query("SELECT * FROM questions WHERE quiz_id=". (int)$q['id'])->fetchAll(PDO::FETCH_ASSOC);
    ?>
      <div class="border rounded p-3 mb-3">
        <div class="d-flex justify-content-between">
          <div><strong><?= e($q['title']) ?></strong> <span class="text-muted">/ <?= e($q['course']) ?></span> (Pass: <?= (int)$q['pass_mark'] ?>%)</div>
        </div>
        <ol class="mt-2">
          <?php foreach ($qs as $qq):
            $ops = $pdo->query("SELECT * FROM options WHERE question_id=". (int)$qq['id'])->fetchAll(PDO::FETCH_ASSOC);
          ?>
            <li class="mb-2">
              <?= e($qq['body']) ?>
              <ul class="mb-1">
                <?php foreach ($ops as $op): ?>
                  <li><?= e($op['body']) ?> <?= $op['is_correct'] ? '<span class="badge bg-success">correct</span>' : '' ?></li>
                <?php endforeach; ?>
              </ul>
              <a class="btn btn-sm btn-outline-danger" href="?delete_q=<?= $qq['id'] ?>" onclick="return confirm('Delete question?')">Delete question</a>
            </li>
          <?php endforeach; ?>
        </ol>
        <form method="post" class="mt-3">
          <input type="hidden" name="action" value="add_q">
          <input type="hidden" name="quiz_id" value="<?= $q['id'] ?>">
          <div class="mb-2"><input class="form-control" name="body" placeholder="New question..." required></div>
          <?php for ($i=0;$i<4;$i++): ?>
            <div class="input-group mb-2">
              <span class="input-group-text"><?= $i+1 ?></span>
              <input class="form-control" name="opt[]" placeholder="Option text" required>
              <div class="input-group-text"><input class="form-check-input mt-0" type="radio" name="correct" value="<?= $i ?>" title="Correct answer?"></div>
            </div>
          <?php endfor; ?>
          <button class="btn btn-secondary">Add Question</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
