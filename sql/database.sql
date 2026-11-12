-- ============================================================
--  Ludik & Serious - base MySQL / MariaDB (WampServer)
--  À utiliser avec DB_DRIVER = 'mysql' dans config/env.php
--  (en SQLite, les tables sont créées automatiquement)
-- ============================================================

CREATE DATABASE IF NOT EXISTS ludik_serious CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ludik_serious;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    avatar VARCHAR(255) NOT NULL DEFAULT 'default.png',
    bio TEXT NULL,
    website VARCHAR(255) NOT NULL DEFAULT '',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(120) NOT NULL,
    content TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_posts_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_comments_post FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    CONSTRAINT fk_comments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Données de démo (mot de passe : demo123). Les dates sont stockées en UTC.
INSERT INTO users (id, username, email, password_hash, avatar, bio, website) VALUES
(1, 'demo', 'demo@ludik-serious.local',
 '$2y$10$6Ohj6G4aFL3lERHYClVWj.q6yxbiXGyF7k5z1oU/2TUIxCVWC2DBO',
 'default.png',
 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus at eleifend nulla.',
 'https://example.com');

INSERT INTO posts (id, user_id, title, content, created_at) VALUES
(1, 1, 'Lorem ipsum : première publication',
 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer et arcu sed risus tristique rutrum sed nec nisl. Suspendisse potenti.',
 UTC_TIMESTAMP());

INSERT INTO comments (post_id, user_id, content, created_at) VALUES
(1, 1, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc eros magna, volutpat quis laoreet in, iaculis in tortor.',
 UTC_TIMESTAMP());
