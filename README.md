# Book Request Management System

## Setup Instructions

1. **Requirements:**
   - XAMPP/WAMP (with PHP 7.4+ and MySQL)

2. **Database Setup:**
   - Create a new database (e.g., `book_request_db`).
   - Import the provided `schema.sql` file (to be created) into your database using phpMyAdmin or MySQL CLI.

3. **Configuration:**
   - Edit `config/db.php` and set your MySQL username, password, and database name.

4. **Running the Project:**
   - Place the `book-request-system` folder in your XAMPP/WAMP `htdocs` or `www` directory.
   - Start Apache and MySQL from XAMPP/WAMP control panel.
   - Open your browser and go to `http://localhost/book-request-system/`

5. **Default Accounts:**
   - Register a user from the user registration page.
   - Insert an admin and a superadmin manually into the `admins` table (see schema.sql for details).

6. **Google Books API:**
   - No API key required for basic usage.

7. **Security:**
   - Passwords are hashed.
   - All database operations use PDO with prepared statements.
   - Role-based access enforced on all protected pages.

---

## Folder Structure

- `config/` - Database connection
- `includes/` - Common header, footer, and auth helpers
- `user/` - User registration, login, dashboard, book request, cancel request
- `admin/` - Admin login and dashboard (default password=admin123)
- `superadmin/` - Super admin login, dashboard, manage requests, users, admins (default password=admin123)
- `api/` - Google Books API handler
- `index.php` - Redirects to user login
- `logout.php` - Logs out any user/admin

---

## Notes
- For security, change all default passwords after first login.
