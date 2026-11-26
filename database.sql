CREATE DATABASE IF NOT EXISTS foliolog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE foliolog;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE journal_entries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    media_type ENUM('film','book','article','music','photo','video','drawing') NOT NULL,
    title VARCHAR(200) NOT NULL,
    reflection TEXT NOT NULL,
    mood VARCHAR(60) DEFAULT NULL,
    media_path VARCHAR(255) DEFAULT NULL,
    meta_json JSON DEFAULT NULL,
    linked_entry_id INT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (linked_entry_id) REFERENCES journal_entries(id) ON DELETE SET NULL
);

-- Akun awal (password keduanya: password123)
INSERT INTO users (name, email, password_hash, role) VALUES
('Admin FolioLog', 'admin@foliolog.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Demo Kreator', 'user@foliolog.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');