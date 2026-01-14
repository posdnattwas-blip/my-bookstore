<?php
require_once 'config.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->transaction_id)) {
    sendResponse(false, "Missing Transaction ID");
}

try {
    $pdo->beginTransaction();

    // 1. Get book_id from transaction
    $stmt = $pdo->prepare("SELECT book_id FROM transactions WHERE id = ?");
    $stmt->execute([$data->transaction_id]);
    $trans = $stmt->fetch();

    if (!$trans) {
        throw new Exception("Transaction not found");
    }

    // 2. Update Transaction Status
    $stmt = $pdo->prepare("UPDATE transactions SET status = 'refunded' WHERE id = ?");
    $stmt->execute([$data->transaction_id]);

    // 3. Increment Stock
    $stmt = $pdo->prepare("UPDATE books SET stock = stock + 1 WHERE id = ?");
    $stmt->execute([$trans['book_id']]);

    $pdo->commit();
    sendResponse(true, "Refund processed successfully");
} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    sendResponse(false, $e->getMessage());
}
