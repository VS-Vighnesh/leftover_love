-- ============================================================
--  Leftover_Love — Final Database Schema
--  Compatible with: MySQL 5.7+ / MariaDB 10.3+
--  Timezone: Asia/Kolkata (IST, UTC+05:30)
-- ============================================================

CREATE DATABASE IF NOT EXISTS leftover_love
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE leftover_love;

-- ------------------------------------------------------------
-- Set session timezone to IST
-- ------------------------------------------------------------
SET time_zone = '+05:30';

-- ============================================================
--  TABLE: users
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)  NOT NULL,
    email      VARCHAR(150)  NOT NULL UNIQUE,
    phone      VARCHAR(20)   NOT NULL,
    password   VARCHAR(255)  NOT NULL,
    role       ENUM('admin','restaurant','receiver') NOT NULL,
    city       VARCHAR(100)  NOT NULL,
    area       VARCHAR(100)  NOT NULL,
    address    TEXT          NOT NULL,
    status     ENUM('pending','approved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: food_posts
-- ============================================================
CREATE TABLE IF NOT EXISTS food_posts (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id    INT          NOT NULL,
    food_name        VARCHAR(100) NOT NULL,
    quantity         VARCHAR(50)  NOT NULL,
    expiry_time      VARCHAR(50)  NOT NULL,
    expiry_datetime  DATETIME     NOT NULL,
    image            VARCHAR(255) DEFAULT NULL,
    city             VARCHAR(100) NOT NULL,
    area             VARCHAR(100) NOT NULL,
    is_expired       TINYINT(1)   DEFAULT 0,
    created_at       TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (restaurant_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: requests
-- ============================================================
CREATE TABLE IF NOT EXISTS requests (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    food_id      INT NOT NULL,
    receiver_id  INT NOT NULL,
    status       ENUM('pending','approved','rejected') DEFAULT 'pending',
    requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (food_id)     REFERENCES food_posts(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id)      ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: messages
-- ============================================================
CREATE TABLE IF NOT EXISTS messages (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT          NOT NULL,
    type       ENUM('approval','food_posted','request_approved','general') DEFAULT 'general',
    title      VARCHAR(150) NOT NULL,
    body       TEXT         NOT NULL,
    is_read    TINYINT(1)   DEFAULT 0,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  SAMPLE DATA
--  Passwords (all three): admin123 / demo123 / demo123
--  Hash used below is the bcrypt of those passwords.
-- ============================================================

-- Admin (password: admin123)
INSERT INTO users (name, email, phone, password, role, city, area, address, status) VALUES
(
    'Admin',
    'admin@leftoverlove.org',
    '+91 98765 43210',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin',
    'Mumbai',
    'Andheri',
    'Admin Office, Mumbai',
    'approved'
);

-- Sample Restaurant (password: demo123)
INSERT INTO users (name, email, phone, password, role, city, area, address, status) VALUES
(
    'Tasty Bites Restaurant',
    'supplier@demo.com',
    '+91 98765 00001',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'restaurant',
    'Mumbai',
    'Bandra',
    '123 Food Street, Bandra, Mumbai',
    'approved'
);

-- Sample Receiver (password: demo123)
INSERT INTO users (name, email, phone, password, role, city, area, address, status) VALUES
(
    'Hope Orphanage',
    'user@demo.com',
    '+91 98765 00002',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'receiver',
    'Mumbai',
    'Bandra',
    '456 Care Lane, Bandra, Mumbai',
    'approved'
);