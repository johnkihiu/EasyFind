<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('landlord');

$landlordId = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM properties WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$landlordId]);
$properties = $stmt->fetchAll();

$stats = ['total'=>count($properties), 'verified'=>0, 'occupied'=>0, 'reservations'=>0];
foreach ($properties as $p) {
    if ($p['verification_status']==='Verified') $stats['verified']++;
    if ($p['availability']==='Occupied') $stats['occupied']++;
}
if ($properties) {
    $ids = array_column($properties, 'id');
    $in = implode(',', array_fill(0, count($ids), '?'));
    $rStmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE property_id IN ($in)");
    $rStmt->execute($ids);
    $stats['reservations'] = (int)$rStmt->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Landlord Dashboard — EasyFind</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="dash-shell">
  <aside class="dash-sidebar">
    <div class="side-title">Landlord Menu</div>
    <a href="dashboard.php" class="active">My Listings</a>
    <a href="add_property.php">Add Property</a>
    <a href="reservations.php">Reservations</a>
    <a href="analytics.php">Analytics</a>
  </aside>

  <main class="dash-main">
    <div class="flex justify-between items-center">
      <h1 class="mb-0">My Listings</h1>
      <a href="add_property.php" class="btn btn-primary">+ Add Property</a>
    </div>

    <div class="stat-grid">
      <div class="stat-card"><div class="num"><?= $stats['total'] ?></div><div class="label">Total Listings</div></div>
      <div class="stat-card"><div class="num"><?= $stats['verified'] ?></div><div class="label">Verified</div></div>
      <div class="stat-card"><div class="num"><?= $stats['occupied'] ?></div><div class="label">Occupied Rooms</div></div>
      <div class="stat-card"><div class="num"><?= $stats['reservations'] ?></div><div class="label">Total Reservations</div></div>
    </div>

    <div class="panel">
      <?php if (!$properties): ?>
        <p class="text-muted">You haven't listed any property yet. <a href="add_property.php">Add your first listing</a>.</p>
      <?php else: ?>
        <table>
          <tr><th>Property</th><th>Type</th><th>Rent</th><th>Verification</th><th>Availability</th><th></th></tr>
          <?php foreach ($properties as $p): ?>
            <tr>
              <td><?= e($p['title']) ?></td>
              <td><?= e($p['room_type']) ?></td>
              <td>KSh <?= number_format($p['monthly_rent']) ?></td>
              <td><span class="badge <?= $p['verification_status']==='Verified'?'badge-verified':($p['verification_status']==='Rejected'?'badge-rejected':'badge-pending') ?>"><?= e($p['verification_status']) ?></span></td>
              <td><?= e($p['availability']) ?></td>
              <td class="flex gap-8">
                <a href="edit_property.php?id=<?= (int)$p['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                <form method="post" action="delete_property.php" onsubmit="return confirm('Delete this property?');">
                  <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                  <button class="btn btn-danger btn-sm" type="submit">Delete</button>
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
