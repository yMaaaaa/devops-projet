<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!extension_loaded('pdo_sqlite')) {
    require_once __DIR__ . '/app/MemoryDatabase.php';
    $pdo = new MemoryPDO();
    return;
}

$dbDirectory = __DIR__ . '/storage';
if (!is_dir($dbDirectory)) {
    mkdir($dbDirectory, 0777, true);
}

$dbPath = $dbDirectory . '/ludik_serious.sqlite';
$pdo = new PDO('sqlite:' . $dbPath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT NOT NULL UNIQUE,
        email TEXT NOT NULL UNIQUE,
        password_hash TEXT NOT NULL,
        avatar TEXT DEFAULT "default.png",
        bio TEXT DEFAULT "",
        website TEXT DEFAULT "",
        created_at TEXT DEFAULT CURRENT_TIMESTAMP
    )'
);

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS posts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        title TEXT NOT NULL,
        content TEXT NOT NULL,
        created_at TEXT DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
    )'
);

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS comments (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        post_id INTEGER NOT NULL,
        user_id INTEGER NOT NULL,
        content TEXT NOT NULL,
        created_at TEXT DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY(post_id) REFERENCES posts(id) ON DELETE CASCADE,
        FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
    )'
);

$userCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE username = 'demo'")->fetchColumn();
if ($userCount === 0) {
    $pdo->prepare(
        'INSERT INTO users (username, email, password_hash, avatar, bio, website) VALUES (?, ?, ?, ?, ?, ?)'
    )->execute([
        'demo',
        'demo@ludik-serious.local',
        password_hash('demo123', PASSWORD_DEFAULT),
        'default.png',
        'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus at eleifend nulla.',
        'https://example.com'
    ]);
}

$postCount = (int) $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
if ($postCount === 0) {
    $demoUser = $pdo->query("SELECT id FROM users WHERE username = 'demo'")->fetch();
    $demoUserId = (int) ($demoUser['id'] ?? 0);

    if ($demoUserId > 0) {
        $pdo->prepare('INSERT INTO posts (user_id, title, content, created_at) VALUES (?, ?, ?, ?)')->execute([
            $demoUserId,
            'Lorem ipsum : première publication',
            'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer et arcu sed risus tristique rutrum sed nec nisl. Suspendisse potenti.',
            gmdate('Y-m-d H:i:s')
        ]);

        $postId = (int) $pdo->lastInsertId();
        $pdo->prepare('INSERT INTO comments (post_id, user_id, content, created_at) VALUES (?, ?, ?, ?)')->execute([
            $postId,
            $demoUserId,
            'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc eros magna, volutpat quis laoreet in, iaculis in tortor.',
            gmdate('Y-m-d H:i:s')
        ]);
    }
}

