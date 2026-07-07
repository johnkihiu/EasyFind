<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('agent');

$agentId = $_SESSION['user_id'];

// Handle verify/reject submission for a single property
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $propertyId = (int)$_POST['property_id'];
    $decision = $_POST['decision']; // Verified | Rejected
    $remarks = trim($_POST['remarks'] ?? '');

    $pdo->prepare("UPDATE properties SET verification_status = ?, agent_id = ? WHERE id = ?")
        ->execute([$decision, $agentId, $propertyId]);

    $pdo->prepare("INSERT INTO verification_reports (property_id, agent_id, status, remarks) VALUES (?,?,?,?)")
        ->execute([$propertyId, $agentId, $decision, $remarks]);

    header('Location: verify.php?done=1');
    exit;
}

// Single property review view
if (!empty($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT p.*, u.full_name AS landlord_name, u.phone AS landlord_phone FROM properties p JOIN users u ON u.id=p.user_id WHERE p.id=?");
    $stmt->execute([$id]);
    $property = $stmt->fetch();
    if (!$property) die('Property not found.');

    $imgStmt = $pdo->prepare("SELECT image_path FROM property_images WHERE property_id=?");
    $imgStmt->execute([$id]);
    $images = $imgStmt->fetchAll(PDO::FETCH_COLUMN);
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Review Property — EasyFind</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>
<div class="dash-shell">
  <aside class="dash-sidebar">
    <div class="side-title">Agent Menu</div>
    <a href="dashboard.php">Dashboard</a>
    <a href="verify.php" class="active">Pending Verification</a>
    <a href="verify.php?status=Verified">Verified Houses</a>
    <a href="reports.php">My Reports</a>
  </aside>
  <main class="dash-main">
    <h1><?= e($property['title']) ?></h1>
    <p class="text-muted">Landlord: <?= e($property['landlord_name']) ?> &middot; <?= e($property['landlord_phone']) ?></p>

    <?php if ($images): ?>
      <div class="grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:18px;">
        <?php foreach ($images as $img): ?><div class="card-img" style="height:140px;background-image:url('../<?= e($img) ?>');"></div><?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="panel">
      <p><?= nl2br(e($property['description'])) ?></p>
      <p><?= e($property['room_type']) ?> &middot; <?= e($property['location']) ?> &middot; <?= e($property['distance']) ?> KM from MUT</p>
      <p>Water: <?= e($property['water_supply']) ?> &middot; Electricity: <?= e($property['electricity']) ?> &middot; Internet: <?= e($property['internet']) ?> &middot; Parking: <?= e($property['parking']) ?></p>
      <p>Security: <?= $property['security_guard']?'Guard ':'' ?><?= $property['security_cctv']?'CCTV ':'' ?><?= $property['security_fence']?'Fence':'' ?></p>
      <p>Current status: <span class="badge <?= $property['verification_status']==='Verified'?'badge-verified':($property['verification_status']==='Rejected'?'badge-rejected':'badge-pending') ?>"><?= e($property['verification_status']) ?></span></p>
    </div>

    <form method="post" class="panel">
      <input type="hidden" name="property_id" value="<?= (int)$property['id'] ?>">
      <div class="form-group">
        <label>Verification Notes</label>
        <textarea name="remarks" rows="3" placeholder="Inspection notes, issues found, condition of the property..."></textarea>
      </div>
      <div class="flex gap-12">
        <button class="btn btn-primary" type="submit" name="decision" value="Verified">&#10003; Verify Property</button>
        <button class="btn btn-danger" type="submit" name="decision" value="Rejected">&times; Reject Property</button>
      </div>
    </form>
  </main>
</div>
<?php include '../includes/footer.php'; ?>
</body>
</html>
<?php
    exit;
}

// List view
$status = $_GET['status'] ?? 'Pending';
$stmt = $pdo->prepare("SELECT p.*, u.full_name AS landlord_name FROM properties p JOIN users u ON u.id = p.user_id
                        WHERE p.verification_status = ? ORDER BY p.created_at ASC");
$stmt->execute([$status]);
$properties = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verification Queue — EasyFind</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="dash-shell">
  <aside class="dash-sidebar">
    <div class="side-title">Agent Menu</div>
    <a href="dashboard.php">Dashboard</a>
    <a href="verify.php" class="<?= $status==='Pending'?'active':'' ?>">Pending Verification</a>
    <a href="verify.php?status=Verified" class="<?= $status==='Verified'?'active':'' ?>">Verified Houses</a>
    <a href="reports.php">My Reports</a>
  </aside>

  <main class="dash-main">
    <h1><?= e($status) ?> Properties</h1>
    <?php if (isset($_GET['done'])): ?><div class="alert alert-success">Decision recorded.</div><?php endif; ?>

    <div class="panel">
      <?php if (!$properties): ?>
        <p class="text-muted">No <?= strtolower(e($status)) ?> properties right now.</p>
      <?php else: ?>
        <table>
          <tr><th>Property</th><th>Landlord</th><th>Location</th><th>Room Type</th><th></th></tr>
          <?php foreach ($properties as $p): ?>
            <tr>
              <td><?= e($p['title']) ?></td>
              <td><?= e($p['landlord_name']) ?></td>
              <td><?= e($p['location']) ?></td>
              <td><?= e($p['room_type']) ?></td>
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
