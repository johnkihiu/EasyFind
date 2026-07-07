<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT p.*, u.full_name AS landlord_name, u.phone AS landlord_phone
                        FROM properties p JOIN users u ON u.id = p.user_id WHERE p.id = ?");
$stmt->execute([$id]);
$property = $stmt->fetch();

if (!$property) { http_response_code(404); die('Property not found.'); }

$imgStmt = $pdo->prepare("SELECT image_path FROM property_images WHERE property_id = ?");
$imgStmt->execute([$id]);
$images = $imgStmt->fetchAll(PDO::FETCH_COLUMN);

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reserve'])) {
    requireRole('student');
    if ($property['availability'] !== 'Vacant') {
        $message = 'This property is no longer available.';
    } else {
        $ins = $pdo->prepare("INSERT INTO reservations (student_id, property_id, move_in_date, status) VALUES (?,?,?,?)");
        $ins->execute([$_SESSION['user_id'], $id, $_POST['move_in_date'] ?: null, 'Pending']);
        $pdo->prepare("UPDATE properties SET availability='Reserved' WHERE id=?")->execute([$id]);
        header('Location: ../student/reservation.php?reserved=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($property['title']) ?> — EasyFind</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="container" style="padding:32px 24px;max-width:900px;">
  <?php if ($message): ?><div class="alert alert-error"><?= e($message) ?></div><?php endif; ?>

  <div class="card-img" style="height:320px;border-radius:var(--radius-md);background-image:url('<?= e($images[0] ?? '../assets/images/placeholder.jpg') ?>');margin-bottom:20px;"></div>

  <div class="flex justify-between items-center">
    <h1 class="mb-0"><?= e($property['title']) ?></h1>
    <span class="badge <?= $property['verification_status']==='Verified'?'badge-verified':($property['verification_status']==='Rejected'?'badge-rejected':'badge-pending') ?>">
      <?= e($property['verification_status']) ?>
    </span>
  </div>
  <p class="text-muted"><?= e($property['room_type']) ?> &middot; <?= e($property['location']) ?> &middot; <?= e($property['distance']) ?> KM from MUT</p>
  <p><?= nl2br(e($property['description'])) ?></p>

  <div class="panel">
    <h3>Pricing</h3>
    <p>Monthly Rent: <strong>KSh <?= number_format($property['monthly_rent']) ?></strong></p>
    <p>Semester Rent: <strong>KSh <?= number_format($property['semester_rent']) ?></strong></p>
    <p>Refundable Deposit: <strong>KSh <?= number_format($property['deposit']) ?></strong></p>
  </div>

  <div class="panel">
    <h3>Utilities & Amenities</h3>
    <div class="checkbox-row">
      <span class="badge badge-verified">Water: <?= e($property['water_supply']) ?></span>
      <span class="badge badge-verified">Electricity: <?= e($property['electricity']) ?></span>
      <span class="badge <?= $property['internet']==='Available'?'badge-verified':'badge-pending' ?>">Internet: <?= e($property['internet']) ?></span>
      <span class="badge <?= $property['parking']==='Yes'?'badge-verified':'badge-pending' ?>">Parking: <?= e($property['parking']) ?></span>
      <?php if ($property['security_guard']): ?><span class="badge badge-verified">Guard</span><?php endif; ?>
      <?php if ($property['security_cctv']): ?><span class="badge badge-verified">CCTV</span><?php endif; ?>
      <?php if ($property['security_fence']): ?><span class="badge badge-verified">Fence</span><?php endif; ?>
    </div>
  </div>

  <div class="panel">
    <h3>Landlord</h3>
    <p><?= e($property['landlord_name']) ?> &middot; <?= e($property['landlord_phone']) ?></p>
  </div>

  <div class="panel">
    <h3>Availability: <?= e($property['availability']) ?></h3>
    <?php if (!isLoggedIn()): ?>
      <p class="text-muted">Please <a href="../login.php">log in</a> as a student to reserve this room.</p>
    <?php elseif (currentRole() !== 'student'): ?>
      <p class="text-muted">Only students can reserve rooms.</p>
    <?php elseif ($property['availability'] !== 'Vacant'): ?>
      <p class="text-muted">This property is currently <?= e($property['availability']) ?> and cannot be reserved.</p>
    <?php else: ?>
      <form method="post">
        <div class="form-group">
          <label>Preferred Move-in Date</label>
          <input type="date" name="move_in_date">
        </div>
        <button class="btn btn-primary" type="submit" name="reserve" value="1">Reserve This Room</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
