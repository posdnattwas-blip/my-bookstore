<?php
require_once 'config.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->user_id) || !isset($data->books) || empty($data->books)) {
    sendResponse(false, "Invalid checkout data");
}

$userId = $data->user_id;
$bookIds = $data->books; // Array of book IDs
$days = isset($data->days) ? intval($data->days) : 7;
$returnDate = date('Y-m-d H:i:s', strtotime("+$days days"));

try {
    $pdo->beginTransaction();

    foreach ($bookIds as $bookId) {
        // Check stock
        $stmt = $pdo->prepare("SELECT stock, price, title FROM books WHERE id = ?");
        $stmt->execute([$bookId]);
        $book = $stmt->fetch();

        if (!$book || $book['stock'] <= 0) {
            throw new Exception("Book '{$book['title']}' is out of stock.");
        }

        // Create transaction (Mock payment/deposit)
        $transStmt = $pdo->prepare("INSERT INTO transactions (user_id, book_id, amount) VALUES (?, ?, ?)");
        $transStmt->execute([$userId, $bookId, $book['price']]);

        // Create borrow record
        $borrowStmt = $pdo->prepare("INSERT INTO borrows (user_id, book_id, return_date, status) VALUES (?, ?, ?, 'borrowed')");
        $borrowStmt->execute([$userId, $bookId, $returnDate]);

        // Decrement stock
        $updateStmt = $pdo->prepare("UPDATE books SET stock = stock - 1 WHERE id = ?");
        $updateStmt->execute([$bookId]);
    }

    $pdo->commit();
    sendResponse(true, "Successfully borrowed " . count($bookIds) . " books. Return by $returnDate");

} catch (Exception $e) {
    $pdo->rollBack();
    sendResponse(false, "Checkout failed: " . $e->getMessage());
}
?>