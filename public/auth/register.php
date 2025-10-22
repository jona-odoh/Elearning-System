<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../../config/db.php'; ?>

<?php
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $pass = $_POST['password'] ?? '';
  $pass2 = $_POST['password_confirmation'] ?? '';

  if ($name === '' || $email === '' || $pass === '') $errors[] = 'All fields are required.';
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email.';
  if ($pass !== $pass2) $errors[] = 'Passwords do not match.';

  if (!$errors) {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email=?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) $errors[] = 'Email already registered.';
    else {
      $hash = password_hash($pass, PASSWORD_BCRYPT);
      $pdo->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?, 'student')")
          ->execute([$name,$email,$hash]);
      $_SESSION['user'] = [
        'id' => $pdo->lastInsertId(),
        'name' => $name, 'email' => $email, 'role' => 'student'
      ];
      redirect('');
    }
  }
}
?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h1 class="h4 mb-3">Create your account</h1>
        <?php if ($errors): ?>
          <div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div>
        <?php endif; ?>
        <form method="post">
          <div class="mb-3"><label class="form-label">Full Name</label><input name="name" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
          <button class="btn btn-primary w-100">Sign up</button>
        </form>
        <p class="mt-3 mb-0">Already have an account? <a href="<?= APP_URL ?>/auth/login.php">Login</a></p>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
