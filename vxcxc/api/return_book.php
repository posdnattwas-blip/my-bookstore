<?php
require_once 'config.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->borrow_id)) {
    sendResponse(false, "Missing Borrow ID");
}

try {
    $pdo->beginTransaction();

    // 1. Get book_id from borrow
    $stmt = $pdo->prepare("SELECT book_id FROM borrows WHERE id = ?");
    $stmt->execute([$data->borrow_id]);
    $borrow = $stmt->fetch();

    if (!$borrow) {
        throw new Exception("Borrow record not found");
    }

    // 2. Update Borrow Status
    $stmt = $pdo->prepare("UPDATE borrows SET status = 'returned', return_date = NOW() WHERE id = ?");
    $stmt->execute([$data->borrow_id]);

    // 3. Increment Stock
    $stmt = $pdo->prepare("UPDATE books SET stock = stock + 1 WHERE id = ?");
    $stmt->execute([$borrow['book_id']]);

    $pdo->commit();
    sendResponse(true, "Book returned successfully");
} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    sendResponse(false, $e->getMessage());
}
