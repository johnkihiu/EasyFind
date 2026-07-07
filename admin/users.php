<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');

$role = $_GET['role'] ?? 'student';
if (!in_array($role, ['student','landlord','agent'], true)) $role = 'student';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = (int)$_POST['user_id'];
    $action = $_POST['action'];

    if ($action === 'approve') {
        $pdo->prepare("UPDATE users SET status='active' WHERE id=?")->execute([$userId]);
    } elseif ($action === 'suspend') {
        $pdo->prepare("UPDATE users SET status='suspended' WHERE id=?")->execute([$userId]);
    } elseif ($action === 'reactivate') {
        $pdo->prepare("UPDATE users SET status='active' WHERE id=?")->execute([$userId]);
    } elseif ($action === 'remove') {
        $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$userId]);
    }
    header("Location: users.php?role=$role");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE role = ? ORDER BY created_at DESC");
$stmt->execute([$role]);
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage <?= ucfirst($role) ?>s — EasyFind</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="dash-shell">
  <aside class="dash-sidebar">
    <div class="side-title">Admin Menu</div>
    <a href="dashboard.php">Dashboard</a>
    <a href="users.php?role=student" class="<?= $role==='student'?'active':'' ?>">Manage Students</a>
    <a href="users.php?role=landlord" class="<?= $role==='landlord'?'active':'' ?>">Manage Landlords</a>
    <a href="users.php?role=agent" class="<?= $role==='agent'?'active':'' ?>">Manage Agents</a>
    <a href="properties.php">Manage Houses</a>
    <a href="reports.php">Reports</a>
  </aside>

  <main class="dash-main">
    <h1>Manage <?= ucfirst(e($role)) ?>s</h1>

    <div class="panel">
      <?php if (!$users): ?>
        <p class="text-muted">No <?= $role ?>s registered yet.</p>
      <?php else: ?>
        <table>
          <tr><th>Name</th><th>Email</th><th>Phone</th><?= $role==='landlord' ? '<th>National ID</th>' : '' ?><th>Status</th><th>Joined</th><th>Actions</th></tr>
          <?php foreach ($users as $u): ?>
            <tr>
              <td><?= e($u['full_name']) ?></td>
              <td><?= e($u['email']) ?></td>
              <td><?= e($u['phone']) ?></td>
              <?php if ($role==='landlord'): ?><td><?= e($u['national_id']) ?></td><?php endif; ?>
              <td><span class="badge <?= $u['status']==='active'?'badge-verified':($u['status']==='suspended'?'badge-rejected':'badge-pending') ?>"><?= e($u['status']) ?></span></td>
              <td><?= e($u['created_at']) ?></td>
              <td class="flex gap-8">
                <?php if ($u['status']==='pending'): ?>
                  <form method="post"><input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>"><button class="btn btn-primary btn-sm" name="action" value="approve">Approve</button></form>
                <?php elseif ($u['status']==='active'): ?>
                  <form method="post"><input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>"><button class="btn btn-outline btn-sm" name="action" value="suspend">Suspend</button></form>
                <?php elseif ($u['status']==='suspended'): ?>
                  <form method="post"><input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>"><button class="btn btn-primary btn-sm" name="action" value="reactivate">Reactivate</button></form>
                <?php endif; ?>
                <form method="post" onsubmit="return confirm('Permanently remove this account?');">
                  <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                  <button class="btn btn-danger btn-sm" name="action" value="remove">Remove</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </table>
      <?php endif; ?>
    </div>
  </main>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
