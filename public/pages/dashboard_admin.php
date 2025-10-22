<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php if (!is_admin()) { redirect('auth/login.php'); } ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<div class="row g-3">
  <div class="col-md-3">
    <div class="card shadow-sm"><div class="card-body">
      <div class="fw-bold mb-2">Manage</div>
      <div class="list-group">
        <a class="list-group-item list-group-item-action" href="../admin/courses.php">Courses</a>
        <a class="list-group-item list-group-item-action" href="../admin/lessons.php">Lessons</a>
        <a class="list-group-item list-group-item-action" href="../admin/quizzes.php">Quizzes</a>
        <a class="list-group-item list-group-item-action" href="../admin/users.php">Users</a>
      </div>
    </div></div>
  </div>
  <div class="col-md-9">
    <div class="card shadow-sm"><div class="card-body">
      <h1 class="h5">Admin Dashboard</h1>
      <p>Quick links to manage content and users.</p>
    </div></div>
  </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
