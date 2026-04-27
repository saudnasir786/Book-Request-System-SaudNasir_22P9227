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

// Handle status update
if (isset($_POST['update_id'], $_POST['status'])) {
    $update_id = (int)$_POST['update_id'];
    $status = $_POST['status'];
    if (in_array($status, ['pending', 'in_progress', 'completed', 'rejected'])) {
        try {
            $stmt = $pdo->prepare('UPDATE book_requests SET status = ? WHERE id = ?');
            $stmt->execute([$status, $update_id]);
        } catch (PDOException $e) {}
    }
}
// Handle delete
if (isset($_POST['delete_id'])) {
    $delete_id = (int)$_POST['delete_id'];
    try {
        $stmt = $pdo->prepare('DELETE FROM book_requests WHERE id = ?');
        $stmt->execute([$delete_id]);
    } catch (PDOException $e) {}
}

// Fetch all requests
try {
    $stmt = $pdo->query('SELECT br.id, u.username, b.title, b.category, br.status FROM book_requests br JOIN users u ON br.user_id = u.id JOIN books b ON br.book_id = b.id ORDER BY br.id DESC');
    $requests = $stmt->fetchAll();
} catch (PDOException $e) {
    $requests = [];
}
?>
<div class="container">
    <h2>Manage Book Requests</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>User</th>
            <th>Book Title</th>
            <th>Category</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($requests as $req): ?>
        <tr>
            <td><?php echo htmlspecialchars($req['username']); ?></td>
            <td><?php echo htmlspecialchars($req['title']); ?></td>
            <td><?php echo htmlspecialchars($req['category']); ?></td>
            <td><?php echo htmlspecialchars(ucfirst($req['status'])); ?></td>
            <td>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="update_id" value="<?php echo $req['id']; ?>">
                    <select name="status">
                        <option value="pending" <?php if ($req['status']==='pending') echo 'selected'; ?>>Pending</option>
                        <option value="in_progress" <?php if ($req['status']==='in_progress') echo 'selected'; ?>>In Progress</option>
                        <option value="completed" <?php if ($req['status']==='completed') echo 'selected'; ?>>Completed</option>
                        <option value="rejected" <?php if ($req['status']==='rejected') echo 'selected'; ?>>Rejected</option>
                    </select>
                    <button type="submit">Update</button>
                </form>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="delete_id" value="<?php echo $req['id']; ?>">
                    <button type="submit" onclick="return confirm('Delete this request?')">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <a href="dashboard.php">Back to Dashboard</a>
</div>
<?php require_once '../includes/footer.php'; ?>
