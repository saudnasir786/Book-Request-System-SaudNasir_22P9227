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

// Add admin
$msg = '';
if (isset($_POST['add_username'], $_POST['add_password'])) {
    $add_username = trim($_POST['add_username']);
    $add_password = $_POST['add_password'];
    if ($add_username && $add_password) {
        try {
            $stmt = $pdo->prepare('SELECT id FROM admins WHERE username = ?');
            $stmt->execute([$add_username]);
            if ($stmt->fetch()) {
                $msg = 'Admin username already exists.';
            } else {
                $hash = password_hash($add_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('INSERT INTO admins (username, password, is_super) VALUES (?, ?, 0)');
                $stmt->execute([$add_username, $hash]);
                $msg = 'Admin added.';
            }
        } catch (PDOException $e) {
            $msg = 'Failed to add admin.';
        }
    }
}
// Delete admin
if (isset($_POST['delete_id'])) {
    $delete_id = (int)$_POST['delete_id'];
    // Prevent deleting superadmin
    $stmt = $pdo->prepare('SELECT is_super FROM admins WHERE id = ?');
    $stmt->execute([$delete_id]);
    $row = $stmt->fetch();
    if ($row && !$row['is_super']) {
        try {
            $stmt = $pdo->prepare('DELETE FROM admins WHERE id = ?');
            $stmt->execute([$delete_id]);
        } catch (PDOException $e) {}
    }
}
// Fetch all admins
try {
    $stmt = $pdo->query('SELECT id, username, is_super FROM admins');
    $admins = $stmt->fetchAll();
} catch (PDOException $e) {
    $admins = [];
}
?>
<div class="container">
    <h2>Manage Admins</h2>
    <?php if ($msg) echo '<p>' . htmlspecialchars($msg) . '</p>'; ?>
    <form method="post">
        <label>Username:</label>
        <input type="text" name="add_username" required>
        <label>Password:</label>
        <input type="password" name="add_password" required>
        <button type="submit">Add Admin</button>
    </form>
    <br>
    <table border="1" cellpadding="8">
        <tr>
            <th>Username</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($admins as $admin): ?>
        <tr>
            <td><?php echo htmlspecialchars($admin['username']); ?></td>
            <td><?php echo $admin['is_super'] ? 'Super Admin' : 'Admin'; ?></td>
            <td>
                <?php if (!$admin['is_super']): ?>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="delete_id" value="<?php echo $admin['id']; ?>">
                    <button type="submit" onclick="return confirm('Delete this admin?')">Delete</button>
                </form>
                <?php else: ?>
                -
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <a href="dashboard.php">Back to Dashboard</a>
</div>
<?php require_once '../includes/footer.php'; ?>
