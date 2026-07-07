<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

// Build dynamic filter query
$where = ['1=1'];
$params = [];

if (!empty($_GET['room_type'])) { $where[] = 'room_type = ?'; $params[] = $_GET['room_type']; }
if (!empty($_GET['location']))  { $where[] = 'location = ?';  $params[] = $_GET['location']; }
if (!empty($_GET['max_rent']))  { $where[] = 'monthly_rent <= ?'; $params[] = (float)$_GET['max_rent']; }
if (!empty($_GET['max_distance'])) { $where[] = 'distance <= ?'; $params[] = (float)$_GET['max_distance']; }
if (!empty($_GET['water_supply'])) { $where[] = 'water_supply = ?'; $params[] = $_GET['water_supply']; }
if (!empty($_GET['electricity'])) { $where[] = 'electricity = ?'; $params[] = $_GET['electricity']; }
if (!empty($_GET['availability'])) { $where[] = 'availability = ?'; $params[] = $_GET['availability']; }
if (!empty($_GET['verified_only'])) { $where[] = "verification_status = 'Verified'"; }

$sql = "SELECT p.*, (SELECT image_path FROM property_images pi WHERE pi.property_id = p.id LIMIT 1) AS image
        FROM properties p WHERE " . implode(' AND ', $where) . " ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Search Houses — EasyFind</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="container" style="padding:32px 24px;">
  <h1>Find your accommodation</h1>

  <form method="get" class="panel" style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;align-items:end;">
    <div class="form-group mb-0">
      <label>Room Type</label>
      <select name="room_type">
        <option value="">Any</option>
        <?php foreach (['Single Room','Bedsitter','One Bedroom','Two Bedroom'] as $rt): ?>
          <option <?= ($_GET['room_type'] ?? '')===$rt?'selected':'' ?>><?= $rt ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group mb-0">
      <label>Location</label>
      <select name="location">
        <option value="">Any</option>
        <?php foreach (['Mwangaza','catho','Katiba','Mukuyu','Town','VM','Mumbi'] as $loc): ?>
          <option <?= ($_GET['location'] ?? '')===$loc?'selected':'' ?>><?= $loc ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group mb-0">
      <label>Max Rent (KSh)</label>
      <input type="number" name="max_rent" value="<?= e($_GET['max_rent'] ?? '') ?>">
    </div>
    <div class="form-group mb-0">
      <label>Max Distance (KM)</label>
      <input type="number" step="0.1" name="max_distance" value="<?= e($_GET['max_distance'] ?? '') ?>">
    </div>
    <div class="form-group mb-0">
      <label>Water Supply</label>
      <select name="water_supply">
        <option value="">Any</option>
        <?php foreach (['Borehole','Council Water','MUWASCO','Rent Inclusive'] as $w): ?>
          <option <?= ($_GET['water_supply'] ?? '')===$w?'selected':'' ?>><?= $w ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group mb-0">
      <label>Electricity</label>
      <select name="electricity">
        <option value="">Any</option>
        <?php foreach (['Shared Meter','Individual Token Meter','Rent Inclusive'] as $el): ?>
          <option <?= ($_GET['electricity'] ?? '')===$el?'selected':'' ?>><?= $el ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group mb-0">
      <label>Availability</label>
      <select name="availability">
        <option value="">Any</option>
        <?php foreach (['Vacant','Reserved','Occupied'] as $a): ?>
          <option <?= ($_GET['availability'] ?? '')===$a?'selected':'' ?>><?= $a ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="checkbox-group">
      <input type="checkbox" name="verified_only" value="1" <?= !empty($_GET['verified_only'])?'checked':'' ?>>
      <label class="mb-0">Verified houses only</label>
    </div>
    <button class="btn btn-primary" type="submit">Apply Filters</button>
    <a href="search.php" class="btn btn-outline">Reset</a>
  </form>

  <p class="text-muted" style="margin:20px 0;"><?= count($results) ?> result(s) found</p>

  <div class="grid">
    <?php foreach ($results as $p): ?>
      <div class="card">
        <div class="card-img" style="background-image:url('<?= e($p['image'] ?: '../assets/images/placeholder.jpg') ?>');">
          <?php if ($p['verification_status']==='Verified'): ?>
            <span class="badge badge-verified badge-position">&#10003; Verified</span>
          <?php endif; ?>
        </div>
        <div class="card-body">
          <h3><?= e($p['title']) ?></h3>
          <div class="meta"><?= e($p['room_type']) ?> &middot; <?= e($p['location']) ?> &middot; <?= e($p['distance']) ?> KM from MUT</div>
          <div class="meta">Status: <strong><?= e($p['availability']) ?></strong></div>
          <div class="price">KSh <?= number_format($p['monthly_rent']) ?>/mo</div>
          <a href="property.php?id=<?= (int)$p['id'] ?>" class="btn btn-outline btn-sm" style="margin-top:10px;">View Details</a>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (!$results): ?><p class="text-muted">No properties match your filters. Try widening your search.</p><?php endif; ?>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
