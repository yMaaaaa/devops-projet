<?php
// dao/CommentDAO.php
// Accès à la table comments.

declare(strict_types=1);

namespace App\Dao;

use App\Models\Comment;

require_once __DIR__ . '/DAO.php';
require_once __DIR__ . '/../models/Comment.php';

class CommentDAO extends DAO
{
    /**
     * Commentaires d'un post, du plus ancien au plus récent.
     *
     * @return Comment[]
     */
    public function findByPost(int $postId): array
    {
        $reqPrepa = $this->db->prepare(
            'SELECT c.*, u.username
             FROM comments c
             INNER JOIN users u ON u.id = c.user_id
             WHERE c.post_id = :post_id
             ORDER BY c.created_at ASC, c.id ASC'
        );
        $reqPrepa->bindValue(':post_id', $postId, \PDO::PARAM_INT);
        $reqPrepa->execute();

        $comments = [];
        foreach ($reqPrepa->fetchAll() as $ligne) {
            $comments[] = new Comment(
                (int) $ligne['post_id'],
                (int) $ligne['user_id'],
                (string) $ligne['content'],
                (int) $ligne['id'],
                (string) $ligne['created_at'],
                (string) $ligne['username']
            );
        }

        return $comments;
    }

    /**
     * Insère un commentaire et renvoie son identifiant.
     */
    public function insert(Comment $comment): int
    {
        $reqPrepa = $this->db->prepare(
            'INSERT INTO comments (post_id, user_id, content, created_at)
             VALUES (:post_id, :user_id, :content, :created_at)'
        );
        $reqPrepa->bindValue(':post_id', $comment->getPostId(), \PDO::PARAM_INT);
        $reqPrepa->bindValue(':user_id', $comment->getUserId(), \PDO::PARAM_INT);
        $reqPrepa->bindValue(':content', $comment->getContent(), \PDO::PARAM_STR);
        $reqPrepa->bindValue(':created_at', $comment->getCreatedAt(), \PDO::PARAM_STR);
        $reqPrepa->execute();

        return (int) $this->db->lastInsertId();
    }

    public function count(): int
    {
        return $this->countRows('comments');
    }
}
