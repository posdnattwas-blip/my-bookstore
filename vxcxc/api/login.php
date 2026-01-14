<?php
require_once 'config.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->username) || !isset($data->password)) {
    sendResponse(false, "Missing credentials");
}

$stmt = $pdo->prepare("SELECT id, fullname, username, role, password FROM users WHERE username = ?");
$stmt->execute([$data->username]);
$user = $stmt->fetch();

if ($user && $data->password === $user['password']) {
    // In a real app, use password_verify and don't store plain text
    unset($user['password']);
    sendResponse(true, "Login successful", $user);
} else {
    sendResponse(false, "Invalid username or password");
}
?>
