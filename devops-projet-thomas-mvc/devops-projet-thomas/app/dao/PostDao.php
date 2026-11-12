<?php
declare(strict_types=1);

final class PostDao
{
    public function __construct(private readonly object $pdo)
    {
    }

    public function listRecent(int $limit = 8): array
    {
        $statement = $this->pdo->prepare(
            'SELECT p.*, u.username,
                    (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) AS comments_count
             FROM posts p
             INNER JOIN users u ON u.id = p.user_id
             ORDER BY p.created_at DESC
             LIMIT :limit'
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function search(string $query): array
    {
        $searchTerm = '%' . trim($query) . '%';
        $statement = $this->pdo->prepare(
            'SELECT p.*, u.username,
                    (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) AS comments_count
             FROM posts p
             INNER JOIN users u ON u.id = p.user_id
             WHERE p.title LIKE :query OR p.content LIKE :query OR u.username LIKE :query
             ORDER BY p.created_at DESC'
        );
        $statement->execute(['query' => $searchTerm]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(int $userId, string $title, string $content): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO posts (user_id, title, content, created_at)
             VALUES (:user_id, :title, :content, :created_at)'
        );

        $statement->execute([
            'user_id' => $userId,
            'title' => trim($title),
            'content' => trim($content),
            'created_at' => gmdate('Y-m-d H:i:s'),
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function addComment(int $postId, int $userId, string $content): void
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO comments (post_id, user_id, content, created_at)
             VALUES (:post_id, :user_id, :content, :created_at)'
        );

        $statement->execute([
            'post_id' => $postId,
            'user_id' => $userId,
            'content' => trim($content),
            'created_at' => gmdate('Y-m-d H:i:s'),
        ]);
    }

    public function getComments(int $postId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT c.*, u.username
             FROM comments c
             INNER JOIN users u ON u.id = c.user_id
             WHERE c.post_id = :post_id
             ORDER BY c.created_at ASC'
        );
        $statement->execute(['post_id' => $postId]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLatestHistory(int $limit = 15): array
    {
        $statement = $this->pdo->prepare(
            'SELECT * FROM (
                SELECT p.id, p.created_at, p.title AS label, p.content, u.username, "post" AS type
                FROM posts p
                INNER JOIN users u ON u.id = p.user_id
                UNION ALL
                SELECT c.id, c.created_at, CONCAT("Commentaire sur le post #", c.post_id), c.content, u.username, "comment" AS type
                FROM comments c
                INNER JOIN users u ON u.id = c.user_id
            ) timeline
            ORDER BY created_at DESC
            LIMIT :limit'
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}
