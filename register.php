<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';
    $role      = $_POST['role'] ?? 'student';
    $nationalId = trim($_POST['national_id'] ?? '');

    if ($full_name === '' || $email === '' || $password === '') $errors[] = 'Please fill in all required fields.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';
    if (!in_array($role, ['student', 'landlord'], true)) $errors[] = 'Invalid role.';

    if (!$errors) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'An account with that email already exists.';
        }
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        // Landlords require admin approval before they can log in.
        $status = $role === 'landlord' ? 'pending' : 'active';

       $stmt = $pdo->prepare("
INSERT INTO users
(full_name, email, password, phone, role, status, national_id)
VALUES (?,?,?,?,?,?,?)
");
       $stmt->execute([
    $full_name,
    $email,
    $hash,
    $phone,
    $role,
    $status,
    $role === 'landlord' ? $nationalId : null,
]);
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register — EasyFind</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="auth-shell">
  <div class="auth-card" style="max-width:520px;">
    <h2>Create your account</h2>
    <p class="text-muted" style="margin-top:-8px;">Join EasyFind as a student or list your property as a landlord.</p>

    <?php if ($success): ?>

<?php if ($_POST['role'] === 'landlord'): ?>

<?php
$message = urlencode(
"Hello Admin,

I have just registered as a landlord on EasyFind.

Name: " . $full_name . "
Email: " . $email . "
Phone: " . $phone . "

Kindly review and approve my landlord account.

Thank you."
);
?>

<div class="alert alert-success">
    <h3>Registration Successful 🎉</h3>

    <p>
        Your landlord account has been created successfully and is currently
        <strong>pending administrator approval.</strong>
    </p>

    <p>
        To speed up the approval process or ask any questions,
        please contact the EasyFind administrator on WhatsApp.
    </p>

    <a
        href="https://wa.me/254759642128?text=<?= $message ?>"
        target="_blank"
        class="btn btn-success"
        style="margin-top:15px;">
        📱 Contact Admin on WhatsApp
    </a>

</div>

<?php else: ?>

<div class="alert alert-success">
    Account created successfully!
    You can now <a href="login.php">log in →</a>
</div>

<?php endif; ?>

<?php else: ?>
      <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>

      <form method="post" id="regForm">
        <div class="form-group">
          <label>I am a</label>
          <select name="role" id="roleSelect" onchange="toggleFields()">
            <option value="student" <?= ($_POST['role'] ?? '') === 'student' ? 'selected' : '' ?>>Student</option>
            <option value="landlord" <?= ($_POST['role'] ?? '') === 'landlord' ? 'selected' : '' ?>>Landlord</option>
          </select>
        </div>

        <div class="form-group">
          <label>Full Name</label>
          <input type="text" name="full_name" value="<?= e($_POST['full_name'] ?? '') ?>" required>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" value="<?= e($_POST['phone'] ?? '') ?>">
          </div>
        </div>


        <div id="landlordFields" style="display:none;">
          <div class="form-group">
            <label>National ID Number</label>
            <input type="text" name="national_id" value="<?= e($_POST['national_id'] ?? '') ?>">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required minlength="6">
          </div>
          <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required minlength="6">
          </div>
        </div>

        <button class="btn btn-primary btn-block" type="submit">Create Account</button>
        <p class="text-muted" style="text-align:center;margin-top:14px;">Already have an account? <a href="login.php">Log in</a></p>
      </form>
    <?php endif; ?>
  </div>
</div>

<script>
function toggleFields() {
    const role = document.getElementById('roleSelect').value;

    document.getElementById('landlordFields').style.display =
        role === 'landlord' ? 'block' : 'none';
}

toggleFields();
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
