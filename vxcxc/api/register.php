<?php
require_once 'config.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->username) || !isset($data->password) || !isset($data->fullname)) {
    sendResponse(false, "Missing required fields");
}

// Check if username exists
$check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$check->execute([$data->username]);
if ($check->fetch()) {
    sendResponse(false, "Username already taken");
}

$stmt = $pdo->prepare("INSERT INTO users (fullname, username, password, role) VALUES (?, ?, ?, 'user')");
if ($stmt->execute([$data->fullname, $data->username, $data->password])) {
    sendResponse(true, "Registration successful");
} else {
    sendResponse(false, "Registration failed");
}
?>
