<nav class="navbar navbar-expand-lg bg-white border-bottom mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= APP_URL ?>/">Entrepreneur Tutor</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/">Home</a></li>
        <?php if (is_logged_in()): ?>
          <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/pages/dashboard_student.php">My Dashboard</a></li>
          <?php if (is_admin()): ?>
            <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/pages/dashboard_admin.php">Admin</a></li>
          <?php endif; ?>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav">
        <?php if (!is_logged_in()): ?>
          <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/auth/login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-primary ms-2" href="<?= APP_URL ?>/auth/register.php">Sign up</a></li>
        <?php else: ?>
          <li class="nav-item me-2"><span class="nav-link">Hi, <?= e($_SESSION['user']['name']) ?></span></li>
          <li class="nav-item"><a class="btn btn-outline-danger" href="<?= APP_URL ?>/auth/logout.php">Logout</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container mb-5">
