<?php
require_once 'config.php';

try {
    // 1. Total Revenue (sum of amounts in transactions)
    $stmt = $pdo->query("SELECT SUM(amount) as total_revenue FROM transactions");
    $revenue = $stmt->fetch(PDO::FETCH_ASSOC)['total_revenue'] ?? 0;

    // 2. Books Out (currently borrowed)
    // Assuming 'borrowed' status means it's out. 
    // If 'sold' books also exist (from buy_book.php), we should count them too if we want "Books Out" vs "Stock".
    // But stock is decremented on buy/borrow. So "Stock" is what's IN. 
    // "Books Out" is implicitly Total Original Stock - Current Stock.
    // However, since we populate books with random stock, we don't track "Original".
    // So distinct "Books Out" can be count of active borrows + sold items.

    // Let's count active borrows
    $stmt = $pdo->query("SELECT COUNT(*) as borrowed_count FROM borrows WHERE status = 'borrowed'");
    $borrowed = $stmt->fetch(PDO::FETCH_ASSOC)['borrowed_count'] ?? 0;

    // 3. Current Stock (Books In)
    $stmt = $pdo->query("SELECT SUM(stock) as current_stock FROM books");
    $stock = $stmt->fetch(PDO::FETCH_ASSOC)['current_stock'] ?? 0;

    // 4. Total Users
    $stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users WHERE role = 'user'");
    $users = $stmt->fetch(PDO::FETCH_ASSOC)['total_users'] ?? 0;

    // 5. Total Expenses (Simulated: Cost of acquiring books)
    // 5. Total Expenses (Simulated: Cost of acquiring books)
    // We'll assume each book in the system (Stock + Out) represents an investment.
    // Let's get total books quantity ever added.
    $stmt = $pdo->query("SELECT SUM(stock) as total_qty FROM books");
    $total_books = $stmt->fetch(PDO::FETCH_ASSOC)['total_qty'] ?? 0;

    // We also need to count books that were "sold" (gone from stock)
    // Assuming all transactions are sales since we have no type column
    $stmt = $pdo->query("SELECT COUNT(*) as sold_qty FROM transactions");
    $sold_books = $stmt->fetch(PDO::FETCH_ASSOC)['sold_qty'] ?? 0;

    $expense_per_book = 3.50; // Lowered cost to ensure profit for demo
    $total_expenses = ($total_books + $sold_books) * $expense_per_book;

    // 6. Net Profit
    $net_profit = $revenue - $total_expenses;

    sendResponse(true, "Stats fetched", [
        'income_total' => (float) $revenue,
        'expense_total' => (float) $total_expenses,
        'profit_total' => (float) $net_profit,
        'revenue_monthly' => 0, // Placeholder
        'books_out' => (int) $borrowed,
        'books_in_stock' => (int) $stock,
        'total_active_users' => (int) $users
    ]);
} catch (Exception $e) {
    sendResponse(false, "Error fetching stats: " . $e->getMessage());
}
