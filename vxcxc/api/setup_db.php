<?php
// We define config variables manually here to avoid connecting to the DB immediately
// which would fail if the DB doesn't exist yet.
$host = '127.0.0.1';
$user = 'root';
$pass = '12345678'; // Matches user's setting
$charset = 'utf8mb4';

try {
    // 1. Connect without Database Name
    $pdo = new PDO("mysql:host=$host;charset=$charset", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected to MySQL server successfully.<br>";

    // 2. Read SQL file
    $sql = file_get_contents(__DIR__ . '/init.sql');

    // 3. Execute SQL (Contains CREATE DATABASE and USE statements)
    $pdo->exec($sql);

    echo "Database structure and data imported successfully.<br>";

} catch (PDOException $e) {
    die("Setup Failed: " . $e->getMessage());
}
?>