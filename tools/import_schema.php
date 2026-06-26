<?php
require_once __DIR__ . '/../includes/config.php';

try {
    // Connect without selecting a specific database so CREATE DATABASE works
    $dsn = "mysql:host=" . DB_HOST . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $sql = file_get_contents(__DIR__ . '/../database/schema.sql');
    if ($sql === false) {
        throw new Exception('Could not read database/schema.sql');
    }

    // Remove single-line comments starting with -- and empty lines
    $lines = preg_split('/\r\n|\n|\r/', $sql);
    $clean = '';
    foreach ($lines as $line) {
        if (preg_match('/^\s*--/', $line)) continue;
        $clean .= $line . "\n";
    }

    // Split on semicolons to get individual statements
    $statements = array_filter(array_map('trim', explode(';', $clean)));

    foreach ($statements as $statement) {
        if ($statement === '') continue;
        $pdo->exec($statement);
    }

    echo "Database schema imported successfully.<br/><a href=\"../index.php\">Open site</a>";
} catch (PDOException $e) {
    echo "PDO error: " . htmlspecialchars($e->getMessage());
} catch (Exception $e) {
    echo "Error: " . htmlspecialchars($e->getMessage());
}

?>
