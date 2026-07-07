<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');

$studentId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_id'])) {
    $rid = (int)$_POST['cancel_id'];
    $stmt = $pdo->prepare("SELECT property_id FROM reservations WHERE id = ? AND student_id = ?");
    $stmt->execute([$rid, $studentId]);
    if ($row = $stmt->fetch()) {
        $pdo->prepare("UPDATE reservations SET status='Cancelled' WHERE id=?")->execute([$rid]);
        $pdo->prepare("UPDATE properties SET availability='Vacant' WHERE id=? AND availability='Reserved'")->execute([$row['property_id']]);
    }
    header('Location: reservation.php?cancelled=1');
    exit;
}

$stmt = $pdo->prepare("SELECT r.*, p.title, p.location, p.monthly_rent
                        FROM reservations r JOIN properties p ON p.id = r.property_id
                        WHERE r.student_id = ? ORDER BY r.reservation_date DESC");
$stmt->execute([$studentId]);
$reservations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Reservations — EasyFind</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="dash-shell">
  <aside class="dash-sidebar">
    <div class="side-title">Student Menu</div>
    <a href="dashboard.php">Dashboard</a>
    <a href="search.php">Search Houses</a>
    <a href="reservation.php" class="active">My Reservations</a>
    <a href="profile.php">Profile</a>
  </aside>

  <main class="dash-main">
    <h1>My Reservations</h1>

    <?php if (isset($_GET['reserved'])): ?><div class="alert alert-success">Room reserved successfully — awaiting landlord confirmation.</div><?php endif; ?>
    <?php if (isset($_GET['cancelled'])): ?><div class="alert alert-success">Reservation cancelled.</div><?php endif; ?>

    <div class="panel">
      <?php if (!$reservations): ?>
        <p class="text-muted">No reservations yet. <a href="search.php">Browse houses</a> to get started.</p>
      <?php else: ?>
        <table>
          <tr><th>Property</th><th>Location</th><th>Rent</th><th>Move-in</th><th>Status</th><th></th></tr>
          <?php foreach ($reservations as $r): ?>
            <tr>
              <td><?= e($r['title']) ?></td>
              <td><?= e($r['location']) ?></td>
              <td>KSh <?= number_format($r['monthly_rent']) ?></td>
              <td><?= e($r['move_in_date'] ?? '—') ?></td>
              <td><span class="badge <?= $r['status']==='Confirmed' ? 'badge-verified' : ($r['status']==='Cancelled' ? 'badge-rejected' : 'badge-pending') ?>"><?= e($r['status']) ?></span></td>
              <td>
                <?php if ($r['status']==='Pending' || $r['status']==='Confirmed'): ?>
                  <form method="post" onsubmit="return confirm('Cancel this reservation?');">
                    <input type="hidden" name="cancel_id" value="<?= (int)$r['id'] ?>">
                    <button class="btn btn-danger btn-sm" type="submit">Cancel</button>
                  </form>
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
