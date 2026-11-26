<?php
require_once __DIR__ . '/../config/Connexion.php';
require_once __DIR__ . '/../model/post.php';
require_once __DIR__ . '/UserDAO.php';

class PostDAO {

    private PDO $pdo;
    private UserDAO $userDAO;

    public function __construct() {
        $this->pdo     = Connexion::getPdo();
        $this->userDAO = new UserDAO();
    }

    /**
     * Récupère un post par son id.
     * Retourne un objet Post, ou null si aucun post ne correspond.
     */
    public function findById(int $id): ?Post {
        $sql = "SELECT id, titre, description, dateDePublication, user, projet
                FROM post
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $this->creerPost($row);
    }

    /**
     * Insère un nouveau post en base.
     * Retourne l'id généré par la base.
     */
    public function creatPost(Post $post): int {
        $sql = "INSERT INTO post (titre, description, dateDePublication, user, projet)
                VALUES (:titre, :description, :dateDePublication, :user, :projet)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':titre', $post->getTitre(), PDO::PARAM_STR);
        $stmt->bindValue(
            ':description',
            $post->getDescription(),
            $post->getDescription() === null ? PDO::PARAM_NULL : PDO::PARAM_STR
        );
        $stmt->bindValue(':dateDePublication', $post->getDateDePublication()->format('Y-m-d H:i:s'), PDO::PARAM_STR);
        $stmt->bindValue(':user', $post->getUser()->getId(), PDO::PARAM_INT);
        $stmt->bindValue(':projet', $post->getProjet(), PDO::PARAM_STR);

        $stmt->execute();

        return (int) $this->pdo->lastInsertId();
    }
}