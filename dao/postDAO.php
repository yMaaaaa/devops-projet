<?php
require_once __DIR__ . '/../config/Connexion.php';
require_once __DIR__ . '/../model/post.php';
require_once __DIR__ . '/UserDAO.php';    // à adapter selon l'emplacement réel

class PostDAO {

    private PDO $pdo;
    private UserDAO $userDAO;

    public function __construct() {
        $this->pdo     = Connexion::getPdo();
        $this->userDAO = new UserDAO();
    }

    /**
     * Récupère tous les posts de la base de données.
     * Retourne un tableau d'objets Post.
     */
    public function findAll(): array {
        $sql = "SELECT id, titre, description, dateDePublication, user, projet
                FROM post
                ORDER BY dateDePublication DESC";

        $stmt = $this->pdo->query($sql);
        $posts = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Récupération de l'objet User associé grâce au UserDAO
            $user = $this->userDAO->findById((int) $row['user']);

            if ($user !== null) {
                $posts[] = new Post(
                    titre: $row['titre'],
                    user: $user,
                    projet: $row['projet'],
                    description: $row['description'],
                    dateDePublication: new DateTimeImmutable($row['dateDePublication']),
                    id: (int) $row['id']
                );
            }
        }

        return $posts;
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
        if ($row === false) {
            return null;
        }

        // La FK user est transformée en objet User grâce au UserDAO
        $user = $this->userDAO->findById((int) $row['user']);

        if ($user === null) {
            return null; // données incohérentes (ne devrait pas arriver grâce à la FK)
        }

        return new Post(
            titre: $row['titre'],
            user: $user,
            projet: $row['projet'],   // simple nom de projet (string) en v1
            description: $row['description'],
            dateDePublication: new DateTimeImmutable($row['dateDePublication']),
            id: (int) $row['id'],
        );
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