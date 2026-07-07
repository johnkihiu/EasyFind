<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    [$ok, $message] = attemptLogin($pdo, $email, $password);

    if ($ok) {
        $redirects = [
            'student'  => 'student/dashboard.php',
            'landlord' => 'landlord/dashboard.php',
            'agent'    => 'agent/dashboard.php',
            'admin'    => 'admin/dashboard.php',
        ];
        header('Location: ' . $redirects[currentRole()]);
        exit;
    }
    $error = $message;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — EasyFind</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="auth-shell">
  <div class="auth-card">
    <h2>Welcome back</h2>
    <p class="text-muted" style="margin-top:-8px;">Log in to continue to EasyFind.</p>

    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

    <form method="post">
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>
      <button class="btn btn-primary btn-block" type="submit">Login</button>
      <p class="text-muted" style="text-align:center;margin-top:14px;">Don't have an account? <a href="register.php">Register</a></p>
    </form>

    <div class="panel" style="margin-top:18px;background:var(--green-100);border:none;">
      <strong>Your Trusted Student Housing Platform</strong>
      <p class="text-muted" style="margin:6px 0 0;font-size:.82rem;">
        Find verified student accommodation around Murang'a University with ease. Sign in to access your personalized dashboard, saved listings, and account features.
      </p>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
