<?php
require_once 'config.php';

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$query = "SELECT * FROM books WHERE 1=1";
$params = [];

if ($filter !== 'all') {
    $query .= " AND category = ?";
    $params[] = $filter;
}

if ($search !== '') {
    $query .= " AND (title LIKE ? OR author LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$books = $stmt->fetchAll();

sendResponse(true, "Books fetched successfully", $books);
