<?php
require_once 'config.php';

// In a real app, verify session/admin role here
$stmt = $pdo->query("SELECT id, fullname, username, role FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

sendResponse(true, "Users fetched successfully", $users);
