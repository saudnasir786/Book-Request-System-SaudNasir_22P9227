<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/header.php';

error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

check_auth('user');

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$email = $_SESSION['email'];
$category = $book_id = $msg = '';

// Fetch categories
$categories = ['App Development', 'Mobile Development', 'AI'];

// Books list will be provided by API call via JS; server only handles final request submission
$books = [];
// Handle book request submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_id']) && $_POST['book_id']) {
    $book_id = (int)$_POST['book_id'];
    try {
        $stmt = $pdo->prepare('INSERT INTO book_requests (user_id, book_id, status) VALUES (?, ?, ?)');
        $stmt->execute([$user_id, $book_id, 'pending']);
        $msg = 'Book request submitted!';
    } catch (PDOException $e) {
        $msg = 'Failed to submit request.';
    }
}
?>
<div class="container">
    <h2>Request a Book</h2>
    <?php if ($msg) echo '<p>' . htmlspecialchars($msg) . '</p>'; ?>
    <form method="post" id="requestForm">
        <label>Username:</label><br>
        <input type="text" value="<?php echo htmlspecialchars($username); ?>" readonly><br>
        <label>Email:</label><br>
        <input type="text" value="<?php echo htmlspecialchars($email); ?>" readonly><br>
        <label>Category:</label><br>
        <select name="category" id="categorySelect" required>
            <option value="">Select Category</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat; ?>"><?php echo $cat; ?></option>
            <?php endforeach; ?>
        </select><br>
        <div id="booksContainer" style="display:none;">
            <label>Book Title:</label><br>
            <select name="book_id" id="bookSelect" required>
                <option value="">Select Book</option>
            </select><br>
            <button type="submit">Request Book</button>
        </div>
    </form>
    <div id="apiMsg"></div>
    <script>
    document.getElementById('categorySelect').addEventListener('change', function() {
        const category = this.value;
        document.getElementById('apiMsg').textContent = '';
        if (!category) {
            document.getElementById('booksContainer').style.display = 'none';
            return;
        }
        const formData = new FormData();
        formData.append('category', category);
        fetch('../api/fetch_books.php', { method: 'POST', body: formData, credentials: 'same-origin' })
            .then(r => r.json())
            .then(data => {
                if (data.error) {
                    document.getElementById('apiMsg').textContent = data.error;
                    return;
                }
                const bookSelect = document.getElementById('bookSelect');
                bookSelect.innerHTML = '<option value="">Select Book</option>';
                if (Array.isArray(data.books) && data.books.length) {
                    data.books.forEach(b => {
                        const opt = document.createElement('option');
                        opt.value = b.id;
                        opt.textContent = b.title;
                        bookSelect.appendChild(opt);
                    });
                    document.getElementById('booksContainer').style.display = 'block';
                    if (data.inserted) {
                        document.getElementById('apiMsg').textContent = data.inserted + ' new books added.';
                    }
                } else {
                    document.getElementById('apiMsg').textContent = 'No books available for this category.';
                    document.getElementById('booksContainer').style.display = 'none';
                }
            }).catch(err => {
                document.getElementById('apiMsg').textContent = 'Failed to fetch books.';
            });
    });
    </script>
    <br>
    <a href="dashboard.php">Back to Dashboard</a>
</div>
<?php require_once '../includes/footer.php'; ?>
