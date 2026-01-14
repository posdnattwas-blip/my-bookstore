<?php
require_once 'config.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->user_id) || !isset($data->book_id)) {
    sendResponse(false, "Missing user or book information");
}

try {
    // Check if already borrowed and not returned
    $stmt = $pdo->prepare("SELECT id FROM borrows WHERE user_id = ? AND book_id = ? AND status = 'borrowed'");
    $stmt->execute([$data->user_id, $data->book_id]);

    if ($stmt->fetch()) {
        sendResponse(false, "You have already borrowed this book.");
    }

    // Insert Borrow Record
    // Default return date is 14 days from now
    $stmt = $pdo->prepare("INSERT INTO borrows (user_id, book_id, return_date, status) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 14 DAY), 'borrowed')");
    $success = $stmt->execute([$data->user_id, $data->book_id]);

    if ($success) {
        sendResponse(true, "Book borrowed successfully. Return by " . date('Y-m-d', strtotime('+14 days')));
    } else {
        sendResponse(false, "Failed to borrow book");
    }

} catch (PDOException $e) {
    sendResponse(false, "Database error: " . $e->getMessage());
}
?>