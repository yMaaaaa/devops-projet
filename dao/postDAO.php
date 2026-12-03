<?php
require_once __DIR__ . '/../config/Connexion.php';
require_once __DIR__ . '/../model/post.php';
require_once __DIR__ . '/UserDAO.php';
require_once __DIR__ . '/ProjetDAO.php';

class PostDAO {

    private PDO $pdo;
    private UserDAO $userDAO;
    private ProjetDAO $projetDAO;

    public function __construct() {
        $this->pdo     = Connexion::getPdo();
        $this->userDAO   = new UserDAO($this->pdo);
        $this->projetDAO = new ProjetDAO($this->pdo);
    }

    /**
     * Récupère tous les posts, du plus récent au plus ancien.
     * Retourne un tableau d'objets Post.
     */
    public function findAll(): array {
        $sql = "SELECT id, titre, description, dateDePublication, user, projet
                FROM post
                ORDER BY dateDePublication DESC, id DESC";

        return $this->creerPosts($this->pdo->query($sql));
    }

    /**
     * Récupère les posts publiés par un utilisateur, du plus récent au plus ancien.
     * Retourne un tableau d'objets Post.
     */
    public function findByUser(int $userId): array {
        $sql = "SELECT id, titre, description, dateDePublication, user, projet
                FROM post
                WHERE user = :user
                ORDER BY dateDePublication DESC, id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':user', $userId, PDO::PARAM_INT);
        $stmt->execute();

        return $this->creerPosts($stmt);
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
        $stmt->bindValue(':projet', $post->getProjet()->getId(), PDO::PARAM_INT);

        $stmt->execute();

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Met à jour le titre, la description et le projet d'un post existant.
     * L'auteur et la date de publication ne changent pas.
     * Retourne true si la requête s'est bien exécutée.
     */
    public function modifier(Post $post): bool {
        $sql = "UPDATE post
                SET titre = :titre, description = :description, projet = :projet
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':titre', $post->getTitre(), PDO::PARAM_STR);
        $stmt->bindValue(
            ':description',
            $post->getDescription(),
            $post->getDescription() === null ? PDO::PARAM_NULL : PDO::PARAM_STR
        );
        $stmt->bindValue(':projet', $post->getProjet()->getId(), PDO::PARAM_INT);
        $stmt->bindValue(':id', $post->getId(), PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * Supprime un post par son id.
     * Retourne true si un post a bien été supprimé.
     */
    public function supprimer(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM post WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    // Transforme toutes les lignes d'un résultat en objets Post
    private function creerPosts(PDOStatement $stmt): array {
        $posts = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $post = $this->creerPost($row);
            if ($post !== null) {
                $posts[] = $post;
            }
        }
        return $posts;
    }

    /**
     * Transforme une ligne de la base en objet Post.
     * Les FK user et projet sont transformées en objets User et Projet grâce aux DAO.
     * Retourne null si l'auteur ou le projet n'existe plus (ne devrait pas arriver grâce aux FK).
     */
    private function creerPost(array $row): ?Post {
        $user   = $this->userDAO->findById((int) $row['user']);
        $projet = $this->projetDAO->findById((int) $row['projet']);
        if ($user === null || $projet === null) {
            return null;
        }

        return new Post(
            titre: $row['titre'],
            user: $user,
            projet: $projet,
            description: $row['description'],
            dateDePublication: new DateTimeImmutable($row['dateDePublication']),
            id: (int) $row['id'],
        );
    }
}
