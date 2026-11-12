<?php
// core/Database.php
// Fournit UNE connexion à la base (singleton). Seuls les DAO l'utilisent.

declare(strict_types=1);

namespace App\Core;

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/MemoryDatabase.php';

class Database
{
    private static \PDO|MemoryPDO|null $instance = null;

    public static function getConnection(): \PDO|MemoryPDO
    {
        if (self::$instance === null) {
            self::$instance = match ($_ENV['DB_DRIVER']) {
                'mysql'  => self::connectMysql(),
                'memory' => new MemoryPDO(),
                default  => self::connectSqlite(),
            };
        }

        return self::$instance;
    }

    private static function options(): array
    {
        return [
            \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        ];
    }

    private static function connectMysql(): \PDO
    {
        $dsn = "mysql:host={$_ENV['SERVEUR_BD']};dbname={$_ENV['NOM_BD']};charset={$_ENV['CHARSET']}";

        try {
            return new \PDO($dsn, $_ENV['USER'], $_ENV['MDP'], self::options());
        } catch (\PDOException $e) {
            die('Erreur de connexion à la base de données : ' . $e->getMessage());
        }
    }

    /**
     * SQLite : crée le fichier, les tables et les données de démo si besoin.
     * Si l'extension pdo_sqlite est absente, on bascule sur la base en mémoire.
     */
    private static function connectSqlite(): \PDO|MemoryPDO
    {
        if (!extension_loaded('pdo_sqlite')) {
            return new MemoryPDO();
        }

        $directory = dirname($_ENV['SQLITE_PATH']);
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        $pdo = new \PDO('sqlite:' . $_ENV['SQLITE_PATH'], null, null, self::options());
        $pdo->exec('PRAGMA foreign_keys = ON');

        self::createSqliteSchema($pdo);
        self::seedDemoData($pdo);

        return $pdo;
    }

    private static function createSqliteSchema(\PDO $pdo): void
    {
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT NOT NULL UNIQUE,
                email TEXT NOT NULL UNIQUE,
                password_hash TEXT NOT NULL,
                avatar TEXT DEFAULT 'default.png',
                bio TEXT DEFAULT '',
                website TEXT DEFAULT '',
                created_at TEXT DEFAULT CURRENT_TIMESTAMP
            )"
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
    }

    private static function seedDemoData(\PDO $pdo): void
    {
        $demoExists = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE username = 'demo'")->fetchColumn();
        if ($demoExists === 0) {
            $pdo->prepare(
                'INSERT INTO users (username, email, password_hash, avatar, bio, website) VALUES (?, ?, ?, ?, ?, ?)'
            )->execute([
                'demo',
                'demo@ludik-serious.local',
                password_hash('demo123', PASSWORD_DEFAULT),
                'default.png',
                'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus at eleifend nulla.',
                'https://example.com',
            ]);
        }

        $postCount = (int) $pdo->query('SELECT COUNT(*) FROM posts')->fetchColumn();
        if ($postCount > 0) {
            return;
        }

        $demoUserId = (int) $pdo->query("SELECT id FROM users WHERE username = 'demo'")->fetchColumn();
        if ($demoUserId === 0) {
            return;
        }

        $now = gmdate('Y-m-d H:i:s');
        $pdo->prepare('INSERT INTO posts (user_id, title, content, created_at) VALUES (?, ?, ?, ?)')->execute([
            $demoUserId,
            'Lorem ipsum : première publication',
            'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer et arcu sed risus tristique rutrum sed nec nisl. Suspendisse potenti.',
            $now,
        ]);

        $postId = (int) $pdo->lastInsertId();
        $pdo->prepare('INSERT INTO comments (post_id, user_id, content, created_at) VALUES (?, ?, ?, ?)')->execute([
            $postId,
            $demoUserId,
            'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc eros magna, volutpat quis laoreet in, iaculis in tortor.',
            $now,
        ]);
    }
}
