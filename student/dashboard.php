<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');

$studentId = $_SESSION['user_id'];

$reservations = $pdo->prepare("SELECT r.*, p.title, p.location, p.monthly_rent, p.verification_status
                                FROM reservations r JOIN properties p ON p.id = r.property_id
                                WHERE r.student_id = ? ORDER BY r.reservation_date DESC");
$reservations->execute([$studentId]);
$reservations = $reservations->fetchAll();

$counts = ['Pending'=>0,'Confirmed'=>0,'Cancelled'=>0,'Completed'=>0];
foreach ($reservations as $r) { $counts[$r['status']]++; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Dashboard — EasyFind</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="dash-shell">
  <aside class="dash-sidebar">
    <div class="side-title">Student Menu</div>
    <a href="dashboard.php" class="active">Dashboard</a>
    <a href="search.php">Search Houses</a>
    <a href="reservation.php">My Reservations</a>
    <a href="profile.php">Profile</a>
  </aside>

  <main class="dash-main">
    <h1>Welcome, <?= e($_SESSION['full_name']) ?></h1>
    <p class="text-muted">Here's an overview of your accommodation search.</p>

    <div class="stat-grid">
      <div class="stat-card"><div class="num"><?= $counts['Pending'] ?></div><div class="label">Pending Reservations</div></div>
      <div class="stat-card"><div class="num"><?= $counts['Confirmed'] ?></div><div class="label">Confirmed</div></div>
      <div class="stat-card"><div class="num"><?= $counts['Completed'] ?></div><div class="label">Completed</div></div>
      <div class="stat-card"><div class="num"><?= count($reservations) ?></div><div class="label">Total Reservations</div></div>
    </div>

    <div class="panel">
      <div class="flex justify-between items-center" style="margin-bottom:14px;">
        <h3 class="mb-0">Recent Reservations</h3>
        <a href="search.php" class="btn btn-primary btn-sm">+ Find a House</a>
      </div>

      <?php if (!$reservations): ?>
        <p class="text-muted">You haven't made any reservations yet. <a href="search.php">Start searching</a>.</p>
      <?php else: ?>
        <table>
          <tr><th>Property</th><th>Location</th><th>Rent</th><th>Move-in</th><th>Status</th></tr>
          <?php foreach (array_slice($reservations,0,5) as $r): ?>
            <tr>
              <td><?= e($r['title']) ?></td>
              <td><?= e($r['location']) ?></td>
              <td>KSh <?= number_format($r['monthly_rent']) ?></td>
              <td><?= e($r['move_in_date'] ?? '—') ?></td>
              <td><span class="badge <?= $r['status']==='Confirmed' ? 'badge-verified' : ($r['status']==='Cancelled' ? 'badge-rejected' : 'badge-pending') ?>"><?= e($r['status']) ?></span></td>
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
