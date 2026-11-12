<?php
// dao/PostDAO.php
// Accès à la table posts.

declare(strict_types=1);

namespace App\Dao;

use App\Models\Post;

require_once __DIR__ . '/DAO.php';
require_once __DIR__ . '/../models/Post.php';

class PostDAO extends DAO
{
    /**
     * Les posts les plus récents (avec auteur et nombre de commentaires).
     *
     * @return Post[]
     */
    public function findRecent(int $limit = 8): array
    {
        $reqPrepa = $this->db->prepare(
            'SELECT p.*, u.username,
                    (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) AS comments_count
             FROM posts p
             INNER JOIN users u ON u.id = p.user_id
             ORDER BY p.created_at DESC, p.id DESC
             LIMIT :limit'
        );
        $reqPrepa->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $reqPrepa->execute();

        return $this->hydrateAll($reqPrepa->fetchAll());
    }

    /**
     * Recherche dans le titre, le contenu ou le nom de l'auteur.
     *
     * @return Post[]
     */
    public function search(string $query): array
    {
        $motCle = '%' . $query . '%';
        $reqPrepa = $this->db->prepare(
            'SELECT p.*, u.username,
                    (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) AS comments_count
             FROM posts p
             INNER JOIN users u ON u.id = p.user_id
             WHERE p.title LIKE :q1 OR p.content LIKE :q2 OR u.username LIKE :q3
             ORDER BY p.created_at DESC, p.id DESC'
        );
        $reqPrepa->bindValue(':q1', $motCle, \PDO::PARAM_STR);
        $reqPrepa->bindValue(':q2', $motCle, \PDO::PARAM_STR);
        $reqPrepa->bindValue(':q3', $motCle, \PDO::PARAM_STR);
        $reqPrepa->execute();

        return $this->hydrateAll($reqPrepa->fetchAll());
    }

    /**
     * Insère un nouveau post et renvoie son identifiant.
     */
    public function insert(Post $post): int
    {
        $reqPrepa = $this->db->prepare(
            'INSERT INTO posts (user_id, title, content, created_at)
             VALUES (:user_id, :title, :content, :created_at)'
        );
        $reqPrepa->bindValue(':user_id', $post->getUserId(), \PDO::PARAM_INT);
        $reqPrepa->bindValue(':title', $post->getTitle(), \PDO::PARAM_STR);
        $reqPrepa->bindValue(':content', $post->getContent(), \PDO::PARAM_STR);
        $reqPrepa->bindValue(':created_at', $post->getCreatedAt(), \PDO::PARAM_STR);
        $reqPrepa->execute();

        return (int) $this->db->lastInsertId();
    }

    public function count(): int
    {
        return $this->countRows('posts');
    }

    /**
     * @return Post[]
     */
    private function hydrateAll(array $lignes): array
    {
        $posts = [];
        foreach ($lignes as $ligne) {
            $posts[] = new Post(
                (int) $ligne['user_id'],
                (string) $ligne['title'],
                (string) $ligne['content'],
                (int) $ligne['id'],
                (string) $ligne['created_at'],
                (string) $ligne['username'],
                (int) $ligne['comments_count']
            );
        }

        return $posts;
    }
}
