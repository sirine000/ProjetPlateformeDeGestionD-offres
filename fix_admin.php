<?php
$host = '127.0.0.1';
$port = 3306;
$db   = 'stage_ete_2025';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("DB Error: " . $e->getMessage() . "\n");
}

$password = 'ProLink2024!';
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 13]);

// Update admin user
$stmt = $pdo->prepare("UPDATE user SET password = ?, roles = '[\"ROLE_ADMIN\"]', is_active = 1, discr = 'user' WHERE email = 'admin@prolink.com'");
$affected = $stmt->execute([$hash]);
$rowCount = $stmt->rowCount();

if ($rowCount === 0) {
    // Insert new admin
    $stmt = $pdo->prepare(
        "INSERT INTO user (email, roles, password, nom_et_prenom, date_de_creation, is_active, discr)
         VALUES ('admin@prolink.com', '[\"ROLE_ADMIN\"]', ?, 'Administrateur ProLink', NOW(), 1, 'user')"
    );
    $stmt->execute([$hash]);
    echo "Admin CREATED. ID: " . $pdo->lastInsertId() . "\n";
} else {
    echo "Admin UPDATED. Rows affected: $rowCount\n";
}

$verify = password_verify($password, $hash);
echo "Password: $password\n";
echo "Hash: $hash\n";
echo "Verify: " . ($verify ? 'YES - OK' : 'NO - PROBLEM') . "\n";
