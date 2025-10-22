<?php require_once __DIR__ . '/../partials/header.php'; if (!is_admin()) redirect('../auth/login.php'); ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action'] ?? '')==='create'){
  $course_id=(int)($_POST['course_id'] ?? 0);
  $title=trim($_POST['title'] ?? '');
  $content=trim($_POST['content'] ?? '');
  $position=(int)($_POST['position'] ?? 1);
  $pdo->prepare("INSERT INTO lessons (course_id,title,content,position) VALUES (?,?,?,?)")
      ->execute([$course_id,$title,$content,$position]);
}
if (($_GET['delete'] ?? '')){
  $id=(int)$_GET['delete']; $pdo->prepare("DELETE FROM lessons WHERE id=?")->execute([$id]);
}
$courses = $pdo->query("SELECT id,title FROM courses ORDER BY title")->fetchAll(PDO::FETCH_ASSOC);
$lessons = $pdo->query("SELECT l.*, c.title as course FROM lessons l JOIN courses c ON c.id=l.course_id ORDER BY c.title, l.position")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="card shadow-sm">
  <div class="card-body">
    <h1 class="h5">Lessons</h1>
    <form method="post" class="row g-2 mb-3">
      <input type="hidden" name="action" value="create">
      <div class="col-md-3">
        <select name="course_id" class="form-select">
          <?php foreach ($courses as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['title']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3"><input name="title" class="form-control" placeholder="Lesson title" required></div>
      <div class="col-md-2"><input name="position" class="form-control" type="number" min="1" value="1"></div>
      <div class="col-md-12"><textarea name="content" class="form-control" placeholder="Lesson content..." rows="4" required></textarea></div>
      <div class="col-md-12"><button class="btn btn-primary">Add Lesson</button></div>
    </form>

    <table class="table table-sm align-middle">
      <thead><tr><th>Course</th><th>Pos</th><th>Title</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($lessons as $l): ?>
          <tr>
            <td><?= e($l['course']) ?></td>
            <td><?= (int)$l['position'] ?></td>
            <td><?= e($l['title']) ?></td>
            <td><a class="btn btn-danger btn-sm" href="?delete=<?= $l['id'] ?>" onclick="return confirm('Delete lesson?')">Delete</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
