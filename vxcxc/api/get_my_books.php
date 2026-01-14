<?php
require_once 'config.php';

$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : null;

if (!$user_id) {
    sendResponse(false, "Missing User ID");
}

try {
    // 1. Get Borrowed Books
    $stmt = $pdo->prepare("
        SELECT b.*, br.borrow_date, br.return_date as due_date, br.status as borrow_status, br.id as borrow_id, 'borrow' as type
        FROM borrows br
        JOIN books b ON br.book_id = b.id
        WHERE br.user_id = ? AND br.status != 'returned'
    ");
    $stmt->execute([$user_id]);
    $borrows = $stmt->fetchAll();

    // 2. Get Purchased Books
    $stmt = $pdo->prepare("
        SELECT b.*, t.transaction_date, t.status as transaction_status, t.id as transaction_id, 'buy' as type
        FROM transactions t
        JOIN books b ON t.book_id = b.id
        WHERE t.user_id = ? AND t.status = 'paid'
    ");
    $stmt->execute([$user_id]);
    $purchases = $stmt->fetchAll();

    $all_my_books = array_merge($borrows, $purchases);

    sendResponse(true, "Data fetched", $all_my_books);
} catch (Exception $e) {
    sendResponse(false, "Error: " . $e->getMessage());
}
