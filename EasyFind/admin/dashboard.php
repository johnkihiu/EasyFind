<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');

$counts = [];
$counts['students'] = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
$counts['landlords'] = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='landlord'")->fetchColumn();
$counts['agents'] = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='agent'")->fetchColumn();
$counts['properties'] = (int)$pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
$counts['pending_landlords'] = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='landlord' AND status='pending'")->fetchColumn();
$counts['pending_properties'] = (int)$pdo->query("SELECT COUNT(*) FROM properties WHERE verification_status='Pending'")->fetchColumn();
$counts['reservations'] = (int)$pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn();

$recentProperties = $pdo->query("SELECT p.*, u.full_name AS landlord_name FROM properties p JOIN users u ON u.id=p.user_id ORDER BY p.created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard — EasyFind</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="dash-shell">
  <aside class="dash-sidebar">
    <div class="side-title">Admin Menu</div>
    <a href="dashboard.php" class="active">Dashboard</a>
    <a href="users.php?role=student">Manage Students</a>
    <a href="users.php?role=landlord">Manage Landlords</a>
    <a href="users.php?role=agent">Manage Agents</a>
    <a href="properties.php">Manage Houses</a>
    <a href="reports.php">Reports</a>
  </aside>

  <main class="dash-main">
    <h1>Admin Overview</h1>

    <div class="stat-grid">
      <div class="stat-card"><div class="num"><?= $counts['students'] ?></div><div class="label">Students</div></div>
      <div class="stat-card"><div class="num"><?= $counts['landlords'] ?></div><div class="label">Landlords</div></div>
      <div class="stat-card"><div class="num"><?= $counts['agents'] ?></div><div class="label">Agents</div></div>
      <div class="stat-card"><div class="num"><?= $counts['properties'] ?></div><div class="label">Listings</div></div>
      <div class="stat-card"><div class="num"><?= $counts['pending_landlords'] ?></div><div class="label">Landlords Awaiting Approval</div></div>
      <div class="stat-card"><div class="num"><?= $counts['pending_properties'] ?></div><div class="label">Houses Pending Verification</div></div>
      <div class="stat-card"><div class="num"><?= $counts['reservations'] ?></div><div class="label">Total Reservations</div></div>
    </div>

    <?php if ($counts['pending_landlords'] > 0): ?>
      <div class="alert" style="background:#fff4dc;color:#946200;border:1px solid #ffe2a3;">
        <?= $counts['pending_landlords'] ?> landlord account(s) awaiting approval. <a href="users.php?role=landlord">Review now</a>.
      </div>
    <?php endif; ?>

    <div class="panel">
      <h3>Recently Listed Properties</h3>
      <table>
        <tr><th>Property</th><th>Landlord</th><th>Status</th><th>Listed</th></tr>
        <?php foreach ($recentProperties as $p): ?>
          <tr>
            <td><?= e($p['title']) ?></td>
            <td><?= e($p['landlord_name']) ?></td>
            <td><span class="badge <?= $p['verification_status']==='Verified'?'badge-verified':($p['verification_status']==='Rejected'?'badge-rejected':'badge-pending') ?>"><?= e($p['verification_status']) ?></span></td>
            <td><?= e($p['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </main>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
