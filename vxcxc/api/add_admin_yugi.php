<?php
require_once 'config.php';
header('Content-Type: application/json');

try {
    $username = 'yugi';
    $password = '12345678';
    $fullname = 'Admin Yugi';
    $role = 'admin';

    // check if exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        // update
        $stmt = $pdo->prepare("UPDATE users SET password = ?, role = ?, fullname = ? WHERE username = ?");
        $stmt->execute([$password, $role, $fullname, $username]);
        echo json_encode(['success' => true, 'message' => 'User updated successfully']);
    } else {
        // insert
        $stmt = $pdo->prepare("INSERT INTO users (fullname, username, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$fullname, $username, $password, $role]);
        echo json_encode(['success' => true, 'message' => 'User created successfully']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>