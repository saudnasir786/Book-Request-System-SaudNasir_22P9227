<?php
require_once '../config/db.php';

error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

session_start();
header('Content-Type: application/json; charset=utf-8');
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user_id'];
$category = $_POST['category'] ?? '';
$category_map = [
    'App Development' => 'web+development',
    'Mobile Development' => 'mobile+development',
    'AI' => 'artificial+intelligence',
];

if (!isset($category_map[$category])) {
    echo json_encode(['error' => 'Invalid category']);
    exit();
}

// Rate limit: max 5 API calls per user per 24 hours
try {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM api_calls WHERE user_id = ? AND called_at > (NOW() - INTERVAL 1 DAY)');
    $stmt->execute([$user_id]);
    $count = $stmt->fetchColumn();
    if ($count >= 5) {
        echo json_encode(['error' => 'API rate limit exceeded. Try again later.']);
        exit();
    }
    // Log this API call
    $stmt = $pdo->prepare('INSERT INTO api_calls (user_id, called_at) VALUES (?, NOW())');
    $stmt->execute([$user_id]);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Server error.']);
    exit();
}

$query = $category_map[$category];
$url = "https://www.googleapis.com/books/v1/volumes?q=$query";
$response = @file_get_contents($url);
if ($response === false) {
    echo json_encode(['error' => 'Failed to fetch books from API.']);
    exit();
}
$data = json_decode($response, true);
$inserted = 0;
if (!empty($data['items'])) {
    foreach ($data['items'] as $item) {
        $title = trim($item['volumeInfo']['title'] ?? '');
        $authors = trim($item['volumeInfo']['authors'][0] ?? 'Unknown');
        if ($title) {
            // Insert if not already present
            $stmt = $pdo->prepare('SELECT id FROM books WHERE title = ? AND author = ? AND category = ?');
            $stmt->execute([$title, $authors, $category]);
            if (!$stmt->fetch()) {
                $stmt = $pdo->prepare('INSERT INTO books (title, author, category) VALUES (?, ?, ?)');
                $stmt->execute([$title, $authors, $category]);
                $inserted++;
            }
        }
    }
}

// Return current books for this category
try {
    $stmt = $pdo->prepare('SELECT id, title FROM books WHERE category = ? ORDER BY id DESC');
    $stmt->execute([$category]);
    $books = $stmt->fetchAll();
} catch (PDOException $e) {
    $books = [];
}

echo json_encode(['success' => true, 'inserted' => $inserted, 'books' => $books]);
