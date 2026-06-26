<?php
require_once __DIR__ . '/../includes/db.php';

$queries = [
    "ALTER TABLE bookings MODIFY service_id INT NULL",
    "ALTER TABLE bookings ADD COLUMN end_time TIME NULL AFTER start_time",
    "ALTER TABLE bookings ADD COLUMN total_duration INT NULL AFTER end_time",
    "ALTER TABLE bookings ADD COLUMN total_price INT NULL AFTER total_duration",
    "CREATE TABLE IF NOT EXISTS booking_services (
        id INT AUTO_INCREMENT PRIMARY KEY,
        booking_id INT NOT NULL,
        service_id INT NOT NULL,
        FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
        FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
    ) ENGINE=InnoDB"
];

foreach ($queries as $q) {
    try {
        $pdo->exec($q);
        echo "Success: " . strtok($q, "\n") . "\n";
    } catch (PDOException $e) {
        echo "Skipped/Failed: " . $e->getMessage() . "\n";
    }
}

// Data migration
try {
    $stmt = $pdo->prepare("SELECT id, service_id FROM bookings WHERE service_id IS NOT NULL AND id NOT IN (SELECT booking_id FROM booking_services)");
    $stmt->execute();
    $existing = $stmt->fetchAll();
    foreach ($existing as $b) {
        $pdo->exec("INSERT INTO booking_services (booking_id, service_id) VALUES ({$b['id']}, {$b['service_id']})");
    }
    echo "Migrated existing bookings.\n";
} catch (PDOException $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
}
