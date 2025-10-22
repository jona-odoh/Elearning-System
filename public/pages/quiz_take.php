<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../../middleware/auth.php'; ?>

<?php
$quiz_id = (int)($_GET['id'] ?? 0);
$qz = $pdo->prepare("SELECT * FROM quizzes WHERE id=?");
$qz->execute([$quiz_id]);
$quiz = $qz->fetch(PDO::FETCH_ASSOC);
if (!$quiz){ require __DIR__ . '/../partials/navbar.php'; echo "<div class='alert alert-danger'>Quiz not found.</div>"; require __DIR__ . '/../partials/footer.php'; exit; }

$questions = $pdo->prepare("SELECT * FROM questions WHERE quiz_id=?");
$questions->execute([$quiz_id]);
$questions = $questions->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD']==='POST'){
  // compute score
  $total = count($questions);
  $correct = 0;
  $answers = [];
  foreach ($questions as $q){
    $sel = (int)($_POST['q_'.$q['id']] ?? 0);
    if ($sel){
      $is = $pdo->prepare("SELECT is_correct FROM options WHERE id=? AND question_id=?");
      $is->execute([$sel, $q['id']]);
      $row = $is->fetch(PDO::FETCH_ASSOC);
      if ($row && (int)$row['is_correct']===1) $correct++;
      $answers[] = ['question_id'=>$q['id'],'option_id'=>$sel];
    }
  }
  $score = $total ? round(100*$correct/$total) : 0;
  $pdo->prepare("INSERT INTO quiz_attempts (quiz_id,user_id,score) VALUES (?,?,?)")
      ->execute([$quiz_id, $_SESSION['user']['id'], $score]);
  $attempt_id = $pdo->lastInsertId();
  $ins = $pdo->prepare("INSERT INTO attempt_answers (attempt_id,question_id,option_id) VALUES (?,?,?)");
  foreach ($answers as $a) $ins->execute([$attempt_id,$a['question_id'],$a['option_id']]);
  header("Location: quiz_result.php?id=".$attempt_id);
  exit;
}
?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<div class="card shadow-sm">
  <div class="card-body">
    <h1 class="h4 mb-3"><?= e($quiz['title']) ?></h1>
    <form method="post">
      <?php foreach ($questions as $idx=>$q): 
        $opts = $pdo->prepare("SELECT * FROM options WHERE question_id=? ORDER BY id ASC");
        $opts->execute([$q['id']]);
        $opts = $opts->fetchAll(PDO::FETCH_ASSOC);
      ?>
        <div class="mb-3">
          <div class="fw-semibold"><?= ($idx+1) . '. ' . e($q['body']) ?></div>
          <?php foreach ($opts as $o): ?>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="q_<?= $q['id'] ?>" value="<?= $o['id'] ?>" id="o<?= $o['id'] ?>">
              <label class="form-check-label" for="o<?= $o['id'] ?>"><?= e($o['body']) ?></label>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
      <button class="btn btn-primary">Submit</button>
    </form>
  </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
