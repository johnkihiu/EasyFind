<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('agent');

$stmt = $pdo->prepare("SELECT vr.*, p.title FROM verification_reports vr JOIN properties p ON p.id = vr.property_id
                        WHERE vr.agent_id = ? ORDER BY vr.verification_date DESC");
$stmt->execute([$_SESSION['user_id']]);
$reports = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Reports — EasyFind</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="dash-shell">
  <aside class="dash-sidebar">
    <div class="side-title">Agent Menu</div>
    <a href="dashboard.php">Dashboard</a>
    <a href="verify.php">Pending Verification</a>
    <a href="verify.php?status=Verified">Verified Houses</a>
    <a href="reports.php" class="active">My Reports</a>
  </aside>

  <main class="dash-main">
    <h1>My Verification Reports</h1>
    <div class="panel">
      <?php if (!$reports): ?>
        <p class="text-muted">You haven't submitted any verification reports yet.</p>
      <?php else: ?>
        <table>
          <tr><th>Property</th><th>Decision</th><th>Remarks</th><th>Date</th></tr>
          <?php foreach ($reports as $r): ?>
            <tr>
              <td><?= e($r['title']) ?></td>
              <td><span class="badge <?= $r['status']==='Verified'?'badge-verified':'badge-rejected' ?>"><?= e($r['status']) ?></span></td>
              <td><?= e($r['remarks']) ?: '—' ?></td>
              <td><?= e($r['verification_date']) ?></td>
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
