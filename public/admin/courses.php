<?php require_once __DIR__ . '/../partials/header.php'; if (!is_admin()) redirect('../auth/login.php'); ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<?php
// Create
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action'] ?? '')==='create'){
  $title = trim($_POST['title'] ?? '');
  $desc = trim($_POST['description'] ?? '');
  if ($title !== ''){
    $pdo->prepare("INSERT INTO courses (title, description) VALUES (?,?)")->execute([$title,$desc]);
  }
}
// Publish toggle / delete
if (($_GET['toggle'] ?? '')){
  $id=(int)$_GET['toggle']; $pdo->query("UPDATE courses SET is_published=1-is_published WHERE id=".$id);
}
if (($_GET['delete'] ?? '')){
  $id=(int)$_GET['delete']; $pdo->prepare("DELETE FROM courses WHERE id=?")->execute([$id]);
}

$courses = $pdo->query("SELECT * FROM courses ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="card shadow-sm">
  <div class="card-body">
    <h1 class="h5">Courses</h1>
    <form method="post" class="row g-2 mb-3">
      <input type="hidden" name="action" value="create">
      <div class="col-md-4"><input name="title" class="form-control" placeholder="Title" required></div>
      <div class="col-md-6"><input name="description" class="form-control" placeholder="Short description"></div>
      <div class="col-md-2"><button class="btn btn-primary w-100">Add</button></div>
    </form>
    <table class="table table-sm align-middle">
      <thead><tr><th>Title</th><th>Published</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($courses as $c): ?>
          <tr>
            <td><?= e($c['title']) ?></td>
            <td><?= $c['is_published'] ? 'Yes' : 'No' ?></td>
            <td>
              <a class="btn btn-outline-secondary btn-sm" href="?toggle=<?= $c['id'] ?>">Toggle Publish</a>
              <a class="btn btn-danger btn-sm" href="?delete=<?= $c['id'] ?>" onclick="return confirm('Delete course?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
