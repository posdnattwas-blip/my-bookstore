<?php
require_once 'config.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->user_id) || !isset($data->book_id)) {
    sendResponse(false, "Missing user or book information");
}

try {
    $pdo->beginTransaction();

    // 1. Check Stock
    $stmt = $pdo->prepare("SELECT price, stock FROM books WHERE id = ? FOR UPDATE");
    $stmt->execute([$data->book_id]);
    $book = $stmt->fetch();

    if (!$book) {
        throw new Exception("Book not found");
    }

    if ($book['stock'] < 1) {
        throw new Exception("Out of stock");
    }

    // 2. Create Transaction
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, book_id, amount) VALUES (?, ?, ?)");
    $stmt->execute([$data->user_id, $data->book_id, $book['price']]);

    // 3. Update Stock
    $stmt = $pdo->prepare("UPDATE books SET stock = stock - 1 WHERE id = ?");
    $stmt->execute([$data->book_id]);

    $pdo->commit();
    sendResponse(true, "Purchase successful");

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    sendResponse(false, $e->getMessage());
}
?>