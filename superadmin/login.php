<?php
require_once '../config/db.php';
require_once '../includes/header.php';

error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

session_start();
$username = $password = $msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    if ($username && $password) {
        try {
            $stmt = $pdo->prepare('SELECT id, username, password FROM admins WHERE username = ? AND is_super = 1');
            $stmt->execute([$username]);
            $admin = $stmt->fetch();
            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['role'] = 'superadmin';
                header('Location: dashboard.php');
                exit();
            } else {
                $msg = 'Invalid credentials.';
            }
        } catch (PDOException $e) {
            $msg = 'Login failed. Please try again.';
        }
    } else {
        $msg = 'All fields are required.';
    }
}
?>
<div class="container">
    <h2>Super Admin Login</h2>
    <?php if ($msg) echo '<p>' . htmlspecialchars($msg) . '</p>'; ?>
    <form method="post">
        <label>Username:</label><br>
        <input type="text" name="username" required><br>
        <label>Password:</label><br>
        <input type="password" name="password" required><br>
        <button type="submit">Login</button>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>
