<?php
require_once __DIR__ . '/../includes/config.php';

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // Insert a sample user if not exists
    $email = 'owner@example.test';
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        $pw = password_hash('password', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (email, password, name, role) VALUES (?, ?, ?, ?)');
        $stmt->execute([$email, $pw, 'Sample Owner', 'salon_admin']);
        $owner_id = $pdo->lastInsertId();
        echo "Inserted sample user with id: $owner_id\n";
    } else {
        $owner_id = $user['id'];
        echo "Sample user already exists with id: $owner_id\n";
    }

    // Insert a sample salon if not exists
    $salonName = 'The Luxe Test Salon';
    $stmt = $pdo->prepare('SELECT id FROM salons WHERE name = ?');
    $stmt->execute([$salonName]);
    $salon = $stmt->fetch();

    if (!$salon) {
        $stmt = $pdo->prepare('INSERT INTO salons (owner_id, name, description, address, status) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$owner_id, $salonName, 'A premium test salon entry.', '123 Test St', 'active']);
        $salon_id = $pdo->lastInsertId();
        echo "Inserted sample salon with id: $salon_id\n";
    } else {
        $salon_id = $salon['id'];
        echo "Sample salon already exists with id: $salon_id\n";
    }

    echo "Seeding complete.\n";

} catch (PDOException $e) {
    echo "PDO error: " . $e->getMessage() . "\n";
}

?>
