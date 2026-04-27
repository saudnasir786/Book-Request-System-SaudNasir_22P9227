<?php
require_once '../config/db.php';
require_once '../includes/auth.php';

error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

check_auth('user');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_id'])) {
    $request_id = (int)$_POST['request_id'];
    $user_id = $_SESSION['user_id'];
    try {
        $stmt = $pdo->prepare('UPDATE book_requests SET status = ? WHERE id = ? AND user_id = ? AND status = ?');
        $stmt->execute(['cancelled', $request_id, $user_id, 'pending']);
    } catch (PDOException $e) {
        // Log error, but do not show details to user
    }
}
header('Location: dashboard.php');
exit();
