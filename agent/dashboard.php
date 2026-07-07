<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('agent');

$agentId = $_SESSION['user_id'];

$pending = $pdo->prepare("SELECT COUNT(*) FROM properties WHERE verification_status='Pending' AND (agent_id = ? OR agent_id IS NULL)");
$pending->execute([$agentId]);
$pendingCount = (int)$pending->fetchColumn();

$verified = $pdo->prepare("SELECT COUNT(*) FROM properties WHERE verification_status='Verified' AND agent_id = ?");
$verified->execute([$agentId]);
$verifiedCount = (int)$verified->fetchColumn();

$rejected = $pdo->prepare("SELECT COUNT(*) FROM properties WHERE verification_status='Rejected' AND agent_id = ?");
$rejected->execute([$agentId]);
$rejectedCount = (int)$rejected->fetchColumn();

$recent = $pdo->prepare("SELECT p.*, u.full_name AS landlord_name FROM properties p JOIN users u ON u.id=p.user_id
                          WHERE p.verification_status='Pending' AND (p.agent_id = ? OR p.agent_id IS NULL)
                          ORDER BY p.created_at ASC LIMIT 5");
$recent->execute([$agentId]);
$recent = $recent->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Agent Dashboard — EasyFind</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="dash-shell">
  <aside class="dash-sidebar">
    <div class="side-title">Agent Menu</div>
    <a href="dashboard.php" class="active">Dashboard</a>
    <a href="verify.php">Pending Verification</a>
    <a href="verify.php?status=Verified">Verified Houses</a>
    <a href="reports.php">My Reports</a>
  </aside>

  <main class="dash-main">
    <h1>Welcome, <?= e($_SESSION['full_name']) ?></h1>

    <div class="stat-grid">
      <div class="stat-card"><div class="num"><?= $pendingCount ?></div><div class="label">Pending Verification</div></div>
      <div class="stat-card"><div class="num"><?= $verifiedCount ?></div><div class="label">Verified by You</div></div>
      <div class="stat-card"><div class="num"><?= $rejectedCount ?></div><div class="label">Rejected by You</div></div>
    </div>

    <div class="panel">
      <div class="flex justify-between items-center" style="margin-bottom:14px;">
        <h3 class="mb-0">Properties Awaiting Verification</h3>
        <a href="verify.php" class="btn btn-primary btn-sm">View All</a>
      </div>
      <?php if (!$recent): ?>
        <p class="text-muted">No pending properties right now.</p>
      <?php else: ?>
        <table>
          <tr><th>Property</th><th>Landlord</th><th>Location</th><th></th></tr>
          <?php foreach ($recent as $p): ?>
            <tr>
              <td><?= e($p['title']) ?></td>
              <td><?= e($p['landlord_name']) ?></td>
              <td><?= e($p['location']) ?></td>
              <td><a href="verify.php?id=<?= (int)$p['id'] ?>" class="btn btn-outline btn-sm">Review</a></td>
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
