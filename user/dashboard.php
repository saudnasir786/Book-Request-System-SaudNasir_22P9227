<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/header.php';

error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

check_auth('user');
$user_id = $_SESSION['user_id'];
$msg = '';

// Notification for status change
session_start();
if (!isset($_SESSION['last_statuses'])) {
    $_SESSION['last_statuses'] = [];
}

try {
    $stmt = $pdo->prepare('SELECT br.id, b.title, b.category, br.status FROM book_requests br JOIN books b ON br.book_id = b.id WHERE br.user_id = ? ORDER BY br.id DESC');
    $stmt->execute([$user_id]);
    $requests = $stmt->fetchAll();
    $notifications = [];
    foreach ($requests as $req) {
        $rid = $req['id'];
        $status = $req['status'];
        if (isset($_SESSION['last_statuses'][$rid]) && $_SESSION['last_statuses'][$rid] !== $status) {
            $notifications[] = "Your request for '" . htmlspecialchars($req['title']) . "' is now " . htmlspecialchars($status) . ".";
        }
        $_SESSION['last_statuses'][$rid] = $status;
    }
} catch (PDOException $e) {
    $msg = 'Failed to load requests.';
    $requests = [];
    $notifications = [];
}
?>
<div class="container">
    <h2>My Book Requests</h2>
    <?php if ($msg) echo '<p>' . htmlspecialchars($msg) . '</p>'; ?>
    <?php if (!empty($notifications)) {
        foreach ($notifications as $note) {
            echo '<div style="background:#d4edda;color:#155724;padding:10px;margin-bottom:10px;border-radius:4px;">' . $note . '</div>';
        }
    } ?>
    <table border="1" cellpadding="8">
        <tr>
            <th>Book Title</th>
            <th>Category</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php foreach ($requests as $req): ?>
        <tr>
            <td><?php echo htmlspecialchars($req['title']); ?></td>
            <td><?php echo htmlspecialchars($req['category']); ?></td>
            <td><?php echo htmlspecialchars(ucfirst($req['status'])); ?></td>
            <td>
                <?php if ($req['status'] === 'pending'): ?>
                    <form method="post" action="cancel_request.php" style="display:inline;">
                        <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                        <button type="submit">Cancel</button>
                    </form>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <a href="request_book.php">Request a Book</a> |
    <a href="../logout.php">Logout</a>
</div>
<?php require_once '../includes/footer.php'; ?>
