<?php
header("Content-Type: application/json");
require_once 'config.php';

$data = json_decode(file_get_contents("php://input"), true);
$username = $data['username'] ?? '';
$new_password = $data['new_password'] ?? '';

if (empty($username) || empty($new_password)) {
    echo json_encode(["success" => false, "message" => "Missing fields"]);
    exit;
}

// In a real app we would hash the password. Here we store plaintext as per existing design.
$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
if ($stmt->execute([$new_password, $username])) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Database error"]);
}
?>