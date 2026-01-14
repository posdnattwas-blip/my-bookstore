<?php
require_once 'config.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->title) || !isset($data->author) || !isset($data->category) || !isset($data->price)) {
    sendResponse(false, "Missing required book information");
}

$stmt = $pdo->prepare("INSERT INTO books (title, author, category, price, stock, icon, image, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$success = $stmt->execute([
    $data->title,
    $data->author,
    $data->category,
    $data->price,
    isset($data->stock) ? (int) $data->stock : 1,
    isset($data->icon) ? $data->icon : 'fa-book',
    isset($data->image) ? $data->image : null,
    isset($data->description) ? $data->description : ''
]);

if ($success) {
    sendResponse(true, "Book listed successfully");
} else {
    sendResponse(false, "Failed to list book");
}
