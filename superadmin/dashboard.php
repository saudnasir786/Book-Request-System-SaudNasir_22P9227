<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/header.php';

error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

session_start();
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'superadmin') {
    header('Location: login.php');
    exit();
}

try {
    $stmt = $pdo->query('SELECT COUNT(DISTINCT user_id) AS total_users FROM book_requests');
    $total_users = $stmt->fetchColumn();
    $stmt = $pdo->query('SELECT COUNT(*) AS total_requests FROM book_requests');
    $total_requests = $stmt->fetchColumn();
    $stmt = $pdo->query("SELECT COUNT(*) FROM book_requests WHERE status = 'in_progress'");
    $in_progress = $stmt->fetchColumn();
    $stmt = $pdo->query("SELECT COUNT(*) FROM book_requests WHERE status = 'completed'");
    $completed = $stmt->fetchColumn();
} catch (PDOException $e) {
    $total_users = $total_requests = $in_progress = $completed = 0;
}
?>
<div class="container">
    <h2>Super Admin Dashboard</h2>
    <ul>
        <li>Total Unique Users: <?php echo $total_users; ?></li>
        <li>Total Book Requests: <?php echo $total_requests; ?></li>
        <li>Requests In Progress: <?php echo $in_progress; ?></li>
        <li>Completed Requests: <?php echo $completed; ?></li>
    </ul>
    <a href="manage_requests.php">Manage Requests</a> |
    <a href="manage_users.php">Manage Users</a> |
    <a href="manage_admins.php">Manage Admins</a> |
    <a href="books.php">Manage Books</a> |
    <a href="../logout.php">Logout</a>
</div>
<?php require_once '../includes/footer.php'; ?>
