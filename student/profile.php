<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');

$studentId = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    
    $pdo->prepare("UPDATE users SET full_name=?, phone=? WHERE id=?")
    ->execute([$full_name, $phone, $studentId]);
    $_SESSION['full_name'] = $full_name;

    if (!empty($_POST['new_password'])) {
        $pdo->prepare("UPDATE users SET password=? WHERE id=?")
            ->execute([password_hash($_POST['new_password'], PASSWORD_DEFAULT), $studentId]);
    }

    $message = 'Profile updated successfully.';
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$studentId]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile — EasyFind</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="dash-shell">
  <aside class="dash-sidebar">
    <div class="side-title">Student Menu</div>
    <a href="dashboard.php">Dashboard</a>
    <a href="search.php">Search Houses</a>
    <a href="reservation.php">My Reservations</a>
    <a href="profile.php" class="active">Profile</a>
  </aside>

  <main class="dash-main">
    <h1>My Profile</h1>
    <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>

    <div class="panel" style="max-width:520px;">
      <form method="post">
        <div class="form-group"><label>Full Name</label><input type="text" name="full_name" value="<?= e($user['full_name']) ?>" required></div>
        <div class="form-group"><label>Email (cannot be changed)</label><input type="email" value="<?= e($user['email']) ?>" disabled></div>
        <div class="form-group"><label>Phone</label><input type="text" name="phone" value="<?= e($user['phone']) ?>"></div>
       
        <div class="form-group"><label>New Password (leave blank to keep current)</label><input type="password" name="new_password" minlength="6"></div>
        <button class="btn btn-primary" type="submit">Save Changes</button>
      </form>
    </div>
  </main>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
