-- Book Request Management System SQL Schema

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    is_super TINYINT(1) NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    category VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS book_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS api_calls (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    called_at DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert a default superadmin (change password after first login) default password is admin123
INSERT INTO admins (username, password, is_super) VALUES (
    'superadmin',
    '$2y$10$fGT0GdS0B.QZKPiaI5ea/.lB62ykSyLeAEvTSO7TLKkf7TGdR0sLy',
    1
) ON DUPLICATE KEY UPDATE username=username;

-- Example admin (change password after first login)  default password is admin123
INSERT INTO admins (username, password, is_super) VALUES (
    'admin',
    '$2y$10$fGT0GdS0B.QZKPiaI5ea/.lB62ykSyLeAEvTSO7TLKkf7TGdR0sLy',
    0
) ON DUPLICATE KEY UPDATE username=username;
