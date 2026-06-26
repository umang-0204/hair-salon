<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

try {
    // 1. Drop foreign key for staff_id in bookings if it exists
    $stmt = $pdo->query("SELECT CONSTRAINT_NAME
        FROM information_schema.KEY_COLUMN_USAGE
        WHERE TABLE_NAME = 'bookings' AND COLUMN_NAME = 'staff_id' AND TABLE_SCHEMA = 'hairsalon_db'");
    $fk = $stmt->fetchColumn();
    
    if ($fk) {
        $pdo->exec("ALTER TABLE bookings DROP FOREIGN KEY `$fk`");
    }

    // 2. Drop staff_id column if it exists
    $stmt = $pdo->query("SHOW COLUMNS FROM bookings LIKE 'staff_id'");
    if ($stmt->rowCount() > 0) {
        $pdo->exec("ALTER TABLE bookings DROP COLUMN staff_id");
    }

    // 3. Drop staff table
    $pdo->exec("DROP TABLE IF EXISTS staff");

    // 4. Create salon_images table
    $pdo->exec("CREATE TABLE IF NOT EXISTS salon_images (
        id INT AUTO_INCREMENT PRIMARY KEY,
        salon_id INT NOT NULL,
        image_path VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (salon_id) REFERENCES salons(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;");

    echo "Database updated successfully.\n";
} catch (PDOException $e) {
    echo "Error updating database: " . $e->getMessage() . "\n";
}
