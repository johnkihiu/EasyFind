<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireRole('landlord');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $pdo->prepare("DELETE FROM properties WHERE id = ? AND user_id = ?")->execute([$id, $_SESSION['user_id']]);
}
header('Location: dashboard.php?deleted=1');
exit;
