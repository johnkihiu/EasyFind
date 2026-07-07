<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');

$agents = $pdo->query("SELECT id, full_name FROM users WHERE role='agent'")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $propertyId = (int)$_POST['property_id'];
    $action = $_POST['action'];

    if ($action === 'assign_agent') {
        $agentId = (int)$_POST['agent_id'];
        $pdo->prepare("UPDATE properties SET agent_id = ? WHERE id = ?")->execute([$agentId, $propertyId]);
    } elseif ($action === 'remove') {
        $pdo->prepare("DELETE FROM properties WHERE id = ?")->execute([$propertyId]);
    }
    header('Location: properties.php');
    exit;
}

$filter = $_GET['status'] ?? '';
$sql = "SELECT p.*, u.full_name AS landlord_name, a.full_name AS agent_name FROM properties p
        JOIN users u ON u.id = p.user_id LEFT JOIN users a ON a.id = p.agent_id";
$params = [];
if ($filter) { $sql .= " WHERE p.verification_status = ?"; $params[] = $filter; }
$sql .= " ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$properties = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Houses — EasyFind</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="dash-shell">
  <aside class="dash-sidebar">
    <div class="side-title">Admin Menu</div>
    <a href="dashboard.php">Dashboard</a>
    <a href="users.php?role=student">Manage Students</a>
    <a href="users.php?role=landlord">Manage Landlords</a>
    <a href="users.php?role=agent">Manage Agents</a>
    <a href="properties.php" class="active">Manage Houses</a>
    <a href="reports.php">Reports</a>
  </aside>

  <main class="dash-main">
    <h1>Manage Houses</h1>

    <div class="flex gap-12" style="margin-bottom:18px;">
      <a href="properties.php" class="btn <?= $filter===''?'btn-primary':'btn-outline' ?> btn-sm">All</a>
      <a href="properties.php?status=Pending" class="btn <?= $filter==='Pending'?'btn-primary':'btn-outline' ?> btn-sm">Pending</a>
      <a href="properties.php?status=Verified" class="btn <?= $filter==='Verified'?'btn-primary':'btn-outline' ?> btn-sm">Verified</a>
      <a href="properties.php?status=Rejected" class="btn <?= $filter==='Rejected'?'btn-primary':'btn-outline' ?> btn-sm">Rejected</a>
    </div>

    <div class="panel">
      <table>
        <tr><th>Property</th><th>Landlord</th><th>Status</th><th>Agent</th><th>Actions</th></tr>
        <?php foreach ($properties as $p): ?>
          <tr>
            <td><?= e($p['title']) ?></td>
            <td><?= e($p['landlord_name']) ?></td>
            <td><span class="badge <?= $p['verification_status']==='Verified'?'badge-verified':($p['verification_status']==='Rejected'?'badge-rejected':'badge-pending') ?>"><?= e($p['verification_status']) ?></span></td>
            <td>
              <form method="post" class="flex gap-8">
                <input type="hidden" name="property_id" value="<?= (int)$p['id'] ?>">
                <select name="agent_id">
                  <option value="">Unassigned</option>
                  <?php foreach ($agents as $a): ?>
                    <option value="<?= (int)$a['id'] ?>" <?= $p['agent_id']==$a['id']?'selected':'' ?>><?= e($a['full_name']) ?></option>
                  <?php endforeach; ?>
                </select>
                <button class="btn btn-outline btn-sm" type="submit" name="action" value="assign_agent">Assign</button>
              </form>
            </td>
            <td>
              <form method="post" onsubmit="return confirm('Remove this listing? This cannot be undone.');">
                <input type="hidden" name="property_id" value="<?= (int)$p['id'] ?>">
                <button class="btn btn-danger btn-sm" type="submit" name="action" value="remove">Remove Listing</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </main>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
