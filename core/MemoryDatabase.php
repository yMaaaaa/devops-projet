<?php
// core/MemoryDatabase.php
// Fausse base de données en mémoire (imite PDO) : utilisée si DB_DRIVER = 'memory'
// ou si l'extension pdo_sqlite n'est pas disponible. Les données sont perdues
// à chaque requête : c'est uniquement un mode démo.

declare(strict_types=1);

namespace App\Core;

final class MemoryStatement
{
    private array $bindings = [];
    private array $result = [];
    private bool $executed = false;

    public function __construct(private readonly MemoryPDO $pdo, private readonly string $sql)
    {
    }

    public function bindValue(string|int $parameter, mixed $value, int $type = \PDO::PARAM_STR): bool
    {
        $this->bindings[(string) $parameter] = $value;

        return true;
    }

    public function execute(array $parameters = []): bool
    {
        $merged = $this->bindings;
        foreach ($parameters as $key => $value) {
            $merged[(string) $key] = $value;
        }

        $this->result = $this->pdo->handleStatement($this->sql, $this->normalizeParameters($merged));
        $this->executed = true;

        return true;
    }

    public function fetch(int $mode = \PDO::FETCH_ASSOC): ?array
    {
        if (!$this->executed) {
            return null;
        }

        return array_shift($this->result) ?: null;
    }

    public function fetchAll(int $mode = \PDO::FETCH_ASSOC): array
    {
        if (!$this->executed) {
            return [];
        }

        return $this->result;
    }

    public function fetchColumn(): mixed
    {
        if (!$this->executed) {
            return null;
        }

        $row = $this->result[0] ?? null;
        if (!$row) {
            return null;
        }

        $values = array_values($row);

        return $values[0] ?? null;
    }

    private function normalizeParameters(array $parameters): array
    {
        $normalized = [];
        foreach ($parameters as $key => $value) {
            $normalized[ltrim((string) $key, ':')] = $value;
        }

        return $normalized;
    }
}

final class MemoryPDO
{
    private array $users = [];
    private array $posts = [];
    private array $comments = [];
    private int $lastInsertId = 1; // prochain identifiant libre
    private int $insertedId = 0;   // dernier identifiant inséré

    public function __construct()
    {
        $this->seedDemoData();
    }

    public function setAttribute(int $attribute, mixed $value): bool
    {
        return true;
    }

    public function prepare(string $sql): MemoryStatement
    {
        return new MemoryStatement($this, $sql);
    }

    public function query(string $sql): MemoryStatement
    {
        $statement = new MemoryStatement($this, $sql);
        $statement->execute();

        return $statement;
    }

    public function exec(string $sql): int
    {
        return 0;
    }

    public function lastInsertId(): string
    {
        return (string) $this->insertedId;
    }

    public function handleStatement(string $sql, array $parameters): array
    {
        $normalizedSql = strtolower(trim($sql));

        if (str_contains($normalizedSql, 'select p.*, u.username') && str_contains($normalizedSql, 'from posts p')) {
            $limit = isset($parameters['limit']) ? (int) $parameters['limit'] : 20;
            // Le DAO envoie '%mot%' (syntaxe LIKE) : on retire les jokers pour stripos
            $query = isset($parameters['q1']) ? trim((string) $parameters['q1'], '%') : '';
            $rows = [];

            foreach ($this->posts as $post) {
                $user = $this->users[$post['user_id']] ?? null;
                if (!$user) {
                    continue;
                }

                $matchesQuery = $query === '' || stripos($post['title'], $query) !== false || stripos($post['content'], $query) !== false || stripos($user['username'], $query) !== false;
                if ($query !== '' && !$matchesQuery) {
                    continue;
                }

                $rows[] = [
                    'id' => $post['id'],
                    'user_id' => $post['user_id'],
                    'title' => $post['title'],
                    'content' => $post['content'],
                    'created_at' => $post['created_at'],
                    'username' => $user['username'],
                    'comments_count' => $this->countCommentsForPost($post['id']),
                ];
            }

            usort($rows, fn ($a, $b) => strcmp($b['created_at'], $a['created_at']));

            return array_slice($rows, 0, $limit);
        }

        if (str_contains($normalizedSql, 'select count(*) from users')) {
            if (str_contains($normalizedSql, 'where username =')) {
                $username = (string) ($parameters['username'] ?? '');
                return [[ 'COUNT(*)' => $this->countUsersByUsername($username) ]];
            }

            return [[ 'COUNT(*)' => count($this->users) ]];
        }

        if (str_contains($normalizedSql, 'select count(*) from posts')) {
            return [[ 'COUNT(*)' => count($this->posts) ]];
        }

        if (str_contains($normalizedSql, 'select count(*) from comments')) {
            return [[ 'COUNT(*)' => count($this->comments) ]];
        }

        if (str_contains($normalizedSql, 'select * from users where username = :username limit 1')) {
            $username = (string) ($parameters['username'] ?? '');
            $user = $this->usersByUsername($username);

            return $user ? [$user] : [];
        }

        if (str_contains($normalizedSql, 'select * from users where id = :id limit 1')) {
            $id = (int) ($parameters['id'] ?? 0);
            $user = $this->users[$id] ?? null;

            return $user ? [$user] : [];
        }

        if (str_contains($normalizedSql, 'update users set bio = :bio, website = :website where id = :id')) {
            $id = (int) ($parameters['id'] ?? 0);
            $this->users[$id]['bio'] = (string) ($parameters['bio'] ?? '');
            $this->users[$id]['website'] = (string) ($parameters['website'] ?? '');

            return [];
        }

        if (str_contains($normalizedSql, 'insert into posts')) {
            $title = (string) ($parameters['title'] ?? '');
            $content = (string) ($parameters['content'] ?? '');
            $userId = (int) ($parameters['user_id'] ?? 0);
            $createdAt = (string) ($parameters['created_at'] ?? gmdate('Y-m-d H:i:s'));
            $this->posts[$this->lastInsertId] = [
                'id' => $this->lastInsertId,
                'user_id' => $userId,
                'title' => $title,
                'content' => $content,
                'created_at' => $createdAt,
            ];
            $this->insertedId = $this->lastInsertId++;

            return [];
        }

        if (str_contains($normalizedSql, 'insert into comments')) {
            $postId = (int) ($parameters['post_id'] ?? 0);
            $userId = (int) ($parameters['user_id'] ?? 0);
            $content = (string) ($parameters['content'] ?? '');
            $createdAt = (string) ($parameters['created_at'] ?? gmdate('Y-m-d H:i:s'));
            $commentId = $this->lastInsertId;
            $this->comments[$commentId] = [
                'id' => $commentId,
                'post_id' => $postId,
                'user_id' => $userId,
                'content' => $content,
                'created_at' => $createdAt,
            ];
            $this->insertedId = $this->lastInsertId++;

            return [];
        }

        if (str_contains($normalizedSql, 'select c.*, u.username') && str_contains($normalizedSql, 'from comments c')) {
            $postId = (int) ($parameters['post_id'] ?? 0);
            $rows = [];

            foreach ($this->comments as $comment) {
                if ((int) $comment['post_id'] !== $postId) {
                    continue;
                }

                $user = $this->users[$comment['user_id']] ?? null;
                if (!$user) {
                    continue;
                }

                $rows[] = [
                    'id' => $comment['id'],
                    'post_id' => $comment['post_id'],
                    'user_id' => $comment['user_id'],
                    'content' => $comment['content'],
                    'created_at' => $comment['created_at'],
                    'username' => $user['username'],
                ];
            }

            usort($rows, fn ($a, $b) => strcmp($a['created_at'], $b['created_at']));

            return $rows;
        }

        if (str_contains($normalizedSql, 'union all')) {
            $limit = isset($parameters['limit']) ? (int) $parameters['limit'] : 15;
            $rows = [];

            foreach ($this->posts as $post) {
                $user = $this->users[$post['user_id']] ?? null;
                if ($user) {
                    $rows[] = [
                        'id' => $post['id'],
                        'created_at' => $post['created_at'],
                        'label' => $post['title'],
                        'content' => $post['content'],
                        'username' => $user['username'],
                        'type' => 'post',
                        'post_id' => $post['id'],
                    ];
                }
            }

            foreach ($this->comments as $comment) {
                $user = $this->users[$comment['user_id']] ?? null;
                if ($user) {
                    $rows[] = [
                        'id' => $comment['id'],
                        'created_at' => $comment['created_at'],
                        'label' => null,
                        'content' => $comment['content'],
                        'username' => $user['username'],
                        'type' => 'comment',
                        'post_id' => $comment['post_id'],
                    ];
                }
            }

            usort($rows, fn ($a, $b) => strcmp($b['created_at'], $a['created_at']));

            return array_slice($rows, 0, $limit);
        }

        return [];
    }

    private function seedDemoData(): void
    {
        $this->users = [
            1 => [
                'id' => 1,
                'username' => 'demo',
                'email' => 'demo@ludik-serious.local',
                'password_hash' => password_hash('demo123', PASSWORD_DEFAULT),
                'avatar' => 'default.png',
                'bio' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
                'website' => 'https://example.com',
                'created_at' => gmdate('Y-m-d H:i:s'),
            ],
        ];

        $this->posts = [
            1 => [
                'id' => 1,
                'user_id' => 1,
                'title' => 'Lorem ipsum : première publication',
                'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer et arcu sed risus tristique rutrum sed nec nisl. Suspendisse potenti.',
                'created_at' => gmdate('Y-m-d H:i:s'),
            ],
        ];

        $this->comments = [
            1 => [
                'id' => 1,
                'post_id' => 1,
                'user_id' => 1,
                'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc eros magna, volutpat quis laoreet in, iaculis in tortor.',
                'created_at' => gmdate('Y-m-d H:i:s'),
            ],
        ];

        $this->lastInsertId = 2;
    }

    private function usersByUsername(string $username): ?array
    {
        foreach ($this->users as $user) {
            if ($user['username'] === $username) {
                return $user;
            }
        }

        return null;
    }

    private function countUsersByUsername(string $username): int
    {
        return $this->usersByUsername($username) ? 1 : 0;
    }

    private function countCommentsForPost(int $postId): int
    {
        $count = 0;
        foreach ($this->comments as $comment) {
            if ((int) $comment['post_id'] === $postId) {
                $count++;
            }
        }

        return $count;
    }
}
