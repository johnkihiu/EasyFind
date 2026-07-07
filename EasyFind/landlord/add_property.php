<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('landlord');

$errors = [];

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

    if ($title === '' || $monthly_rent <= 0) $errors[] = 'Title and monthly rent are required.';

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO properties
            (user_id, title, description, room_type, location, distance, monthly_rent, semester_rent, deposit,
             water_supply, electricity, internet, parking, security_guard, security_cctv, security_fence,
             verification_status, availability)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?, 'Pending', 'Vacant')");
        $stmt->execute([
            $_SESSION['user_id'], $title, $description, $room_type, $location, $distance,
            $monthly_rent, $semester_rent, $deposit, $water_supply, $electricity, $internet, $parking,
            $guard, $cctv, $fence,
        ]);
        $propertyId = $pdo->lastInsertId();

        // Handle image uploads
        if (!$errors && !empty($_FILES['images']['name'][0])) {
            $uploadDir = __DIR__ . '/../uploads/property_images/';
            if (count($_FILES['images']['name']) > 5) {

    $errors[] = "Maximum 5 images allowed.";

}
            foreach ($_FILES['images']['tmp_name'] as $i => $tmpName) {
                if ($_FILES['images']['error'][$i] !== UPLOAD_ERR_OK) continue;
                $ext = strtolower(pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg','jpeg','png','webp'], true)) continue;
                $filename = 'prop_' . $propertyId . '_' . uniqid() . '.' . $ext;
                if ($_FILES['images']['size'][$i] > 10 * 1024 * 1024) {
                 $errors[] = "Each image must be less than 10 MB.";
                 break;
           }
                if (move_uploaded_file($tmpName, $uploadDir . $filename)) {
                    $relPath = 'uploads/property_images/' . $filename;
                    $pdo->prepare("INSERT INTO property_images (property_id, image_path) VALUES (?,?)")
                        ->execute([$propertyId, $relPath]);
                }
            }
        }

        header('Location: dashboard.php?added=1');
        exit;
    }
      }
     ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Property — EasyFind</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="dash-shell">
  <aside class="dash-sidebar">
    <div class="side-title">Landlord Menu</div>
    <a href="dashboard.php">My Listings</a>
    <a href="add_property.php" class="active">Add Property</a>
    <a href="reservations.php">Reservations</a>
    <a href="analytics.php">Analytics</a>
  </aside>

  <main class="dash-main">
    <h1>Add New Property</h1>
    <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>

    <form method="post" enctype="multipart/form-data" class="panel">
      <h3>Basic Information</h3>
      <div class="form-group"><label>Property Name</label><input type="text" name="title" required></div>
      <div class="form-group"><label>Description</label><textarea name="description" rows="3"></textarea></div>
      <div class="form-row">
        <div class="form-group">
          <label>Room Type</label>
          <select name="room_type" required>
            <?php foreach (['Single Room','Bedsitter','One Bedroom','Two Bedroom'] as $rt): ?><option><?= $rt ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Location</label>
          <select name="location" required>
            <?php foreach (['Mwangaza','catho','Katiba','Mukuyu','Town','VM','Mumbi'] as $loc): ?><option><?= $loc ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-group"><label>Distance from MUT (KM)</label><input type="number" step="0.1" name="distance" required></div>

      <h3>Pricing</h3>
      <div class="form-row">
        <div class="form-group"><label>Monthly Rent (KSh)</label><input type="number" name="monthly_rent" required></div>
        <div class="form-group"><label>Semester Rent (KSh)</label><input type="number" name="semester_rent"></div>
      </div>
      <div class="form-group"><label>Refundable Deposit (KSh)</label><input type="number" name="deposit"></div>

      <h3>Utilities</h3>
      <div class="form-row">
        <div class="form-group">
          <label>Water Supply</label>
          <select name="water_supply" required>
            <?php foreach (['Borehole','Council Water','MUWASCO','Rent Inclusive'] as $w): ?><option><?= $w ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Electricity</label>
          <select name="electricity" required>
            <?php foreach (['Shared Meter','Individual Token Meter','Rent Inclusive'] as $el): ?><option><?= $el ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Internet</label>
          <select name="internet"><option>Available</option><option>Not Available</option></select>
        </div>
        <div class="form-group">
          <label>Parking</label>
          <select name="parking"><option>No</option><option>Yes</option></select>
        </div>
      </div>

      <h3>Security</h3>
      <div class="checkbox-row">
        <label class="checkbox-group"><input type="checkbox" name="guard"> Guard</label>
        <label class="checkbox-group"><input type="checkbox" name="cctv"> CCTV</label>
        <label class="checkbox-group"><input type="checkbox" name="fence"> Fence</label>
      </div>

      <h3 style="margin-top:18px;">Room Photos</h3>
      <div class="form-group">
    <label>Upload Property Photos</label>

    <input
        type="file"
        id="images"
        name="images[]"
        accept=".jpg,.jpeg,.png,.webp,image/*"
        multiple
        required>

    <small class="text-muted">
        Select between 1 and 5 photos (JPG, PNG or WEBP).
    </small>
</div>

      <button class="btn btn-primary" type="submit">Submit for Verification</button>
      <p class="text-muted" style="margin-top:8px;">New listings start as <strong>Pending</strong> until a verification agent reviews them.</p>
    </form>
  </main>
</div>

<script>
document.getElementById("images").addEventListener("change", function () {

    if (this.files.length > 5) {

        alert("You can upload a maximum of 5 photos.");

        this.value = "";
    }

});
</script>
<?php include '../includes/footer.php'; ?>
</body>
</html>
