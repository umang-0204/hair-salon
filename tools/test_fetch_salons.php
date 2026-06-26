<?php
require_once __DIR__ . '/../includes/config.php';

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $stmt = $pdo->prepare("SELECT * FROM salons WHERE status = 'active' LIMIT 3");
    $stmt->execute();
    $salons = $stmt->fetchAll();

    echo "Found " . count($salons) . " active salon(s):\n";
    foreach ($salons as $s) {
        echo "- [{$s['id']}] {$s['name']} ({$s['address']})\n";
    }

} catch (PDOException $e) {
    echo "PDO error: " . $e->getMessage() . "\n";
}

?>
