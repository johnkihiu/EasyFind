<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('landlord');

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$property = $stmt->fetch();
if (!$property) { die('Property not found or access denied.'); }

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $room_type = $_POST['room_type'];
    $location = $_POST['location'];
    $distance = (float)$_POST['distance'];
    $monthly_rent = (float)$_POST['monthly_rent'];
    $semester_rent = $_POST['semester_rent'] !== '' ? (float)$_POST['semester_rent'] : null;
    $deposit = $_POST['deposit'] !== '' ? (float)$_POST['deposit'] : null;
    $water_supply = $_POST['water_supply'];
    $electricity = $_POST['electricity'];
    $internet = $_POST['internet'];
    $parking = $_POST['parking'];
    $guard = isset($_POST['guard']) ? 1 : 0;
    $cctv = isset($_POST['cctv']) ? 1 : 0;
    $fence = isset($_POST['fence']) ? 1 : 0;
    $availability = $_POST['availability'];

    $pdo->prepare("UPDATE properties SET title=?, description=?, room_type=?, location=?, distance=?, monthly_rent=?,
                   semester_rent=?, deposit=?, water_supply=?, electricity=?, internet=?, parking=?,
                   security_guard=?, security_cctv=?, security_fence=?, availability=? WHERE id=? AND user_id=?")
        ->execute([$title, $description, $room_type, $location, $distance, $monthly_rent, $semester_rent, $deposit,
                   $water_supply, $electricity, $internet, $parking, $guard, $cctv, $fence, $availability,
                   $id, $_SESSION['user_id']]);

    if (!empty($_FILES['images']['name'][0])) {
        $uploadDir = __DIR__ . '/../uploads/property_images/';
        foreach ($_FILES['images']['tmp_name'] as $i => $tmpName) {
            if ($_FILES['images']['error'][$i] !== UPLOAD_ERR_OK) continue;
            $ext = strtolower(pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg','jpeg','png','webp'], true)) continue;
            $filename = 'prop_' . $id . '_' . uniqid() . '.' . $ext;
            if (move_uploaded_file($tmpName, $uploadDir . $filename)) {
                $pdo->prepare("INSERT INTO property_images (property_id, image_path) VALUES (?,?)")
                    ->execute([$id, 'uploads/property_images/' . $filename]);
            }
        }
    }

    $message = 'Property updated successfully.';
    $stmt->execute([$id, $_SESSION['user_id']]);
    $property = $stmt->fetch();
}

$imgStmt = $pdo->prepare("SELECT * FROM property_images WHERE property_id = ?");
$imgStmt->execute([$id]);
$images = $imgStmt->fetchAll();

function sel($a, $b) { return $a === $b ? 'selected' : ''; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Property — EasyFind</title>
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
    <a href="analytics.php">Analytics</a>
  </aside>

  <main class="dash-main">
    <h1>Edit Property</h1>
    <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="panel">
      <div class="form-group"><label>Property Name</label><input type="text" name="title" value="<?= e($property['title']) ?>" required></div>
      <div class="form-group"><label>Description</label><textarea name="description" rows="3"><?= e($property['description']) ?></textarea></div>
      <div class="form-row">
        <div class="form-group">
          <label>Room Type</label>
          <select name="room_type">
            <?php foreach (['Single Room','Bedsitter','One Bedroom','Two Bedroom'] as $rt): ?><option <?= sel($rt,$property['room_type']) ?>><?= $rt ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Location</label>
          <select name="location">
            <?php foreach (['Maji Mazuri','Behind MUT','Jua Kali','Mukuyu','Town'] as $loc): ?><option <?= sel($loc,$property['location']) ?>><?= $loc ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-group"><label>Distance from MUT (KM)</label><input type="number" step="0.1" name="distance" value="<?= e($property['distance']) ?>"></div>

      <div class="form-row">
        <div class="form-group"><label>Monthly Rent</label><input type="number" name="monthly_rent" value="<?= e($property['monthly_rent']) ?>"></div>
        <div class="form-group"><label>Semester Rent</label><input type="number" name="semester_rent" value="<?= e($property['semester_rent']) ?>"></div>
      </div>
      <div class="form-group"><label>Deposit</label><input type="number" name="deposit" value="<?= e($property['deposit']) ?>"></div>

      <div class="form-row">
        <div class="form-group">
          <label>Water Supply</label>
          <select name="water_supply">
            <?php foreach (['Borehole','Council Water','Both'] as $w): ?><option <?= sel($w,$property['water_supply']) ?>><?= $w ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Electricity</label>
          <select name="electricity">
            <?php foreach (['Shared Meter','Individual Token Meter'] as $el): ?><option <?= sel($el,$property['electricity']) ?>><?= $el ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Internet</label>
          <select name="internet"><option <?= sel('Available',$property['internet']) ?>>Available</option><option <?= sel('Not Available',$property['internet']) ?>>Not Available</option></select>
        </div>
        <div class="form-group">
          <label>Parking</label>
          <select name="parking"><option <?= sel('No',$property['parking']) ?>>No</option><option <?= sel('Yes',$property['parking']) ?>>Yes</option></select>
        </div>
      </div>

      <div class="checkbox-row">
        <label class="checkbox-group"><input type="checkbox" name="guard" <?= $property['security_guard']?'checked':'' ?>> Guard</label>
        <label class="checkbox-group"><input type="checkbox" name="cctv" <?= $property['security_cctv']?'checked':'' ?>> CCTV</label>
        <label class="checkbox-group"><input type="checkbox" name="fence" <?= $property['security_fence']?'checked':'' ?>> Fence</label>
      </div>

      <div class="form-group">
        <label>Availability (mark room as occupied)</label>
        <select name="availability">
          <?php foreach (['Vacant','Reserved','Occupied'] as $a): ?><option <?= sel($a,$property['availability']) ?>><?= $a ?></option><?php endforeach; ?>
        </select>
      </div>

      <?php if ($images): ?>
        <h3>Current Photos</h3>
        <div class="grid" style="grid-template-columns:repeat(4,1fr);">
          <?php foreach ($images as $img): ?>
            <div class="card-img" style="height:90px;background-image:url('../<?= e($img['image_path']) ?>');"></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <div class="form-group" style="margin-top:14px;"><label>Add More Photos</label><input type="file" name="images[]" accept="image/*" multiple></div>

      <button class="btn btn-primary" type="submit">Save Changes</button>
      <p class="text-muted" style="margin-top:8px;">Verification status: <strong><?= e($property['verification_status']) ?></strong> (set by verification agents)</p>
    </form>
  </main>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
