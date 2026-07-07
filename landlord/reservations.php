<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('landlord');

$landlordId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rid = (int)$_POST['reservation_id'];
    $action = $_POST['action'];

    // Make sure this reservation belongs to one of this landlord's properties
    $check = $pdo->prepare("SELECT r.id, r.property_id FROM reservations r
                             JOIN properties p ON p.id = r.property_id
                             WHERE r.id = ? AND p.user_id = ?");
    $check->execute([$rid, $landlordId]);
    if ($row = $check->fetch()) {
        if ($action === 'confirm') {
            $pdo->prepare("UPDATE reservations SET status='Confirmed' WHERE id=?")->execute([$rid]);
        } elseif ($action === 'occupy') {
            $pdo->prepare("UPDATE reservations SET status='Completed' WHERE id=?")->execute([$rid]);
            $pdo->prepare("UPDATE properties SET availability='Occupied' WHERE id=?")->execute([$row['property_id']]);
        } elseif ($action === 'cancel') {
            $pdo->prepare("UPDATE reservations SET status='Cancelled' WHERE id=?")->execute([$rid]);
            $pdo->prepare("UPDATE properties SET availability='Vacant' WHERE id=? AND availability='Reserved'")->execute([$row['property_id']]);
        }
    }
    header('Location: reservations.php');
    exit;
}

$stmt = $pdo->prepare("SELECT r.*, p.title, u.full_name AS student_name, u.phone AS student_phone
                        FROM reservations r
                        JOIN properties p ON p.id = r.property_id
                        JOIN users u ON u.id = r.student_id
                        WHERE p.user_id = ? ORDER BY r.reservation_date DESC");
$stmt->execute([$landlordId]);
$reservations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reservations — EasyFind</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="dash-shell">
  <aside class="dash-sidebar">
    <div class="side-title">Landlord Menu</div>
    <a href="dashboard.php">My Listings</a>
    <a href="add_property.php">Add Property</a>
    <a href="reservations.php" class="active">Reservations</a>
    <a href="analytics.php">Analytics</a>
  </aside>

  <main class="dash-main">
    <h1>Reservations</h1>
    <div class="panel">
      <?php if (!$reservations): ?>
        <p class="text-muted">No reservations on your properties yet.</p>
      <?php else: ?>
        <table>
          <tr><th>Property</th><th>Student</th><th>Contact</th><th>Move-in</th><th>Status</th><th>Actions</th></tr>
          <?php foreach ($reservations as $r): ?>
            <tr>
              <td><?= e($r['title']) ?></td>
              <td><?= e($r['student_name']) ?></td>
              <td><?= e($r['student_phone']) ?></td>
              <td><?= e($r['move_in_date'] ?? '—') ?></td>
              <td><span class="badge <?= $r['status']==='Confirmed'||$r['status']==='Completed' ? 'badge-verified' : ($r['status']==='Cancelled' ? 'badge-rejected' : 'badge-pending') ?>"><?= e($r['status']) ?></span></td>
              <td class="flex gap-8">
                <?php if ($r['status']==='Pending'): ?>
                  <form method="post"><input type="hidden" name="reservation_id" value="<?= (int)$r['id'] ?>"><button class="btn btn-primary btn-sm" name="action" value="confirm">Confirm</button></form>
                  <form method="post"><input type="hidden" name="reservation_id" value="<?= (int)$r['id'] ?>"><button class="btn btn-danger btn-sm" name="action" value="cancel">Decline</button></form>
                <?php elseif ($r['status']==='Confirmed'): ?>
                  <form method="post"><input type="hidden" name="reservation_id" value="<?= (int)$r['id'] ?>"><button class="btn btn-outline btn-sm" name="action" value="occupy">Mark Occupied</button></form>
                <?php endif; ?>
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
