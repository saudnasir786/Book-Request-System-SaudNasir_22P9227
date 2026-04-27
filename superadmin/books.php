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

// Handle delete
if (isset($_POST['delete_id'])) {
    $delete_id = (int)$_POST['delete_id'];
    try {
        $stmt = $pdo->prepare('DELETE FROM books WHERE id = ?');
        $stmt->execute([$delete_id]);
    } catch (PDOException $e) {}
}

// Fetch all books
try {
    $stmt = $pdo->query('SELECT id, title, author, category FROM books ORDER BY id DESC');
    $books = $stmt->fetchAll();
} catch (PDOException $e) {
    $books = [];
}
?>
<div class="container">
    <h2>Manage Books</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Category</th>
            <th>Action</th>
        </tr>
        <?php foreach ($books as $book): ?>
        <tr>
            <td><?php echo htmlspecialchars($book['title']); ?></td>
            <td><?php echo htmlspecialchars($book['author']); ?></td>
            <td><?php echo htmlspecialchars($book['category']); ?></td>
            <td>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="delete_id" value="<?php echo $book['id']; ?>">
                    <button type="submit" onclick="return confirm('Delete this book?')">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <a href="dashboard.php">Back to Dashboard</a>
</div>
<?php require_once '../includes/footer.php'; ?>
