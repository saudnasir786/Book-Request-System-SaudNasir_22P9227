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

// Handle password reset
if (isset($_POST['reset_id'])) {
    $reset_id = (int)$_POST['reset_id'];
    $new_pass = password_hash('newpassword123', PASSWORD_DEFAULT);
    try {
        $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
        $stmt->execute([$new_pass, $reset_id]);
    } catch (PDOException $e) {}
}
// Handle delete
if (isset($_POST['delete_id'])) {
    $delete_id = (int)$_POST['delete_id'];
    try {
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$delete_id]);
    } catch (PDOException $e) {}
}

// Fetch all users
try {
    $stmt = $pdo->query('SELECT id, username, email FROM users');
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    $users = [];
}
?>
<div class="container">
    <h2>Manage Users</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>Username</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?php echo htmlspecialchars($user['username']); ?></td>
            <td><?php echo htmlspecialchars($user['email']); ?></td>
            <td>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="reset_id" value="<?php echo $user['id']; ?>">
                    <button type="submit" onclick="return confirm('Reset password to newpassword123?')">Reset Password</button>
                </form>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="delete_id" value="<?php echo $user['id']; ?>">
                    <button type="submit" onclick="return confirm('Delete this user?')">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <a href="dashboard.php">Back to Dashboard</a>
</div>
<?php require_once '../includes/footer.php'; ?>
