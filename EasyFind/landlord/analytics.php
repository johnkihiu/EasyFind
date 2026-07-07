<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('landlord');

$landlordId = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM properties WHERE user_id = ?");
$stmt->execute([$landlordId]);
$properties = $stmt->fetchAll();

$totalRevenuePotential = array_sum(array_column($properties, 'monthly_rent'));
$byStatus = ['Vacant'=>0,'Reserved'=>0,'Occupied'=>0];
foreach ($properties as $p) { $byStatus[$p['availability']]++; }

$ids = array_column($properties, 'id');
$totalReservations = 0;
if ($ids) {
    $in = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE property_id IN ($in)");
    $stmt->execute($ids);
    $totalReservations = (int)$stmt->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Analytics — EasyFind</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="dash-shell">
  <aside class="dash-sidebar">
    <div class="side-title">Landlord Menu</div>
    <a href="dashboard.php">My Listings</a>
    <a href="add_property.php">Add Property</a>
    <a href="reservations.php">Reservations</a>
    <a href="analytics.php" class="active">Analytics</a>
  </aside>

  <main class="dash-main">
    <h1>Analytics</h1>

    <div class="stat-grid">
      <div class="stat-card"><div class="num">KSh <?= number_format($totalRevenuePotential) ?></div><div class="label">Potential Monthly Revenue</div></div>
      <div class="stat-card"><div class="num"><?= $byStatus['Vacant'] ?></div><div class="label">Vacant Rooms</div></div>
      <div class="stat-card"><div class="num"><?= $byStatus['Occupied'] ?></div><div class="label">Occupied Rooms</div></div>
      <div class="stat-card"><div class="num"><?= $totalReservations ?></div><div class="label">Total Reservations</div></div>
    </div>

    <div class="panel">
      <h3>Occupancy by Property</h3>
      <table>
        <tr><th>Property</th><th>Availability</th><th>Monthly Rent</th></tr>
        <?php foreach ($properties as $p): ?>
          <tr><td><?= e($p['title']) ?></td><td><?= e($p['availability']) ?></td><td>KSh <?= number_format($p['monthly_rent']) ?></td></tr>
        <?php endforeach; ?>
      </table>
    </div>
  </main>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
