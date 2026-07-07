<?php
/**
 * Run this ONCE after importing database/easyfind.sql to create demo
 * accounts with properly hashed passwords.
 *
 * CLI:     php database/seed.php
 * Browser: http://localhost/EasyFind/database/seed.php
 */
require_once __DIR__ . '/../includes/db.php';

$demoPassword = 'Password123'; // all demo accounts share this password
$hash = password_hash($demoPassword, PASSWORD_DEFAULT);

$accounts = [
    ['full_name' => 'System Admin',  'email' => 'admin@easyfind.mut',        'phone' => '0700000000', 'role' => 'admin',    'extra' => []],
    ['full_name' => 'John Kamau',    'email' => 'john.kamau@example.com',    'phone' => '0712345678', 'role' => 'landlord', 'extra' => ['national_id' => '23456789']],
    ['full_name' => 'Mary Wanjiru',  'email' => 'mary.agent@easyfind.mut',   'phone' => '0723456789', 'role' => 'agent',    'extra' => []],
    ['full_name' => 'Alice Wambui',  'email' => 'alice.student@example.com', 'phone' => '0734567890', 'role' => 'student',  'extra' => ['course' => 'BSc. Information Technology', 'year_of_study' => 3]],
];

foreach ($accounts as $acc) {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$acc['email']]);
    if ($stmt->fetch()) {
        echo "Skipping {$acc['email']} (already exists)\n";
        continue;
    }

    $columns = ['full_name', 'email', 'password', 'phone', 'role', 'status'];
    $values  = [$acc['full_name'], $acc['email'], $hash, $acc['phone'], $acc['role'], 'active'];

    foreach ($acc['extra'] as $col => $val) {
        $columns[] = $col;
        $values[]  = $val;
    }

    $placeholders = implode(',', array_fill(0, count($columns), '?'));
    $sql = "INSERT INTO users (" . implode(',', $columns) . ") VALUES ($placeholders)";
    $pdo->prepare($sql)->execute($values);

    echo "Created {$acc['role']}: {$acc['email']} / $demoPassword\n";
}

echo "\nDone. Use the password \"$demoPassword\" to log in to any demo account.\n";
