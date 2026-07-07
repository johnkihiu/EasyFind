<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');

$byLocation = $pdo->query("SELECT location, COUNT(*) AS total FROM properties GROUP BY location")->fetchAll();
$byRoomType = $pdo->query("SELECT room_type, COUNT(*) AS total FROM properties GROUP BY room_type")->fetchAll();
$reservationsByStatus = $pdo->query("SELECT status, COUNT(*) AS total FROM reservations GROUP BY status")->fetchAll();
$verificationReports = $pdo->query("SELECT vr.*, p.title, u.full_name AS agent_name FROM verification_reports vr
                                     JOIN properties p ON p.id=vr.property_id JOIN users u ON u.id=vr.agent_id
                                     ORDER BY vr.verification_date DESC LIMIT 10")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reports — EasyFind</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="dash-shell">
  <aside class="dash-sidebar">
    <div class="side-title">Admin Menu</div>
    <a href="dashboard.php">Dashboard</a>
    <a href="users.php?role=student">Manage Students</a>
    <a href="users.php?role=landlord">Manage Landlords</a>
    <a href="users.php?role=agent">Manage Agents</a>
    <a href="properties.php">Manage Houses</a>
    <a href="reports.php" class="active">Reports</a>
  </aside>

  <main class="dash-main">
    <h1>Platform Reports</h1>

    <div class="panel">
      <h3>Listings by Location</h3>
      <table>
        <tr><th>Location</th><th>Listings</th></tr>
        <?php foreach ($byLocation as $row): ?><tr><td><?= e($row['location']) ?></td><td><?= (int)$row['total'] ?></td></tr><?php endforeach; ?>
      </table>
    </div>

    <div class="panel">
      <h3>Listings by Room Type</h3>
      <table>
        <tr><th>Room Type</th><th>Listings</th></tr>
        <?php foreach ($byRoomType as $row): ?><tr><td><?= e($row['room_type']) ?></td><td><?= (int)$row['total'] ?></td></tr><?php endforeach; ?>
      </table>
    </div>

    <div class="panel">
      <h3>Reservations by Status</h3>
      <table>
        <tr><th>Status</th><th>Count</th></tr>
        <?php foreach ($reservationsByStatus as $row): ?><tr><td><?= e($row['status']) ?></td><td><?= (int)$row['total'] ?></td></tr><?php endforeach; ?>
      </table>
    </div>

    <div class="panel">
      <h3>Recent Verification Activity</h3>
      <table>
        <tr><th>Property</th><th>Agent</th><th>Decision</th><th>Date</th></tr>
        <?php foreach ($verificationReports as $r): ?>
          <tr>
            <td><?= e($r['title']) ?></td>
            <td><?= e($r['agent_name']) ?></td>
            <td><span class="badge <?= $r['status']==='Verified'?'badge-verified':'badge-rejected' ?>"><?= e($r['status']) ?></span></td>
            <td><?= e($r['verification_date']) ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </main>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
