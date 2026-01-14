<?php
require 'api/config.php';
try {
    // Check if column exists
    $cols = $pdo->query("SHOW COLUMNS FROM transactions LIKE 'status'")->fetchAll();
    if (empty($cols)) {
        $pdo->exec("ALTER TABLE transactions ADD COLUMN status ENUM('paid', 'refunded') DEFAULT 'paid'");
        echo "Database migrated successfully.";
    } else {
        echo "Column already exists.";
    }
} catch (PDOException $e) {
    echo "Migration failed: " . $e->getMessage();
}
