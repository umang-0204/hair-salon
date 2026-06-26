<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

$email = 'admin@hairsalon.com';
$password = 'admin123';
$hashed = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    $stmt = $pdo->prepare("UPDATE users SET password = ?, role = 'super_admin' WHERE email = ?");
    $stmt->execute([$hashed, $email]);
    echo "Updated existing user admin@hairsalon.com password to 'admin123'.";
} else {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute(['Super Admin', $email, $hashed, 'super_admin']);
    echo "Created new user admin@hairsalon.com with password 'admin123'.";
}
?>
