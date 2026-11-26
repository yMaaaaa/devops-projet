<?php

require_once __DIR__ . '/../config/Connexion.php';
require_once __DIR__ . '/../model/User.php';

class UserDAO
{
    private PDO $pdo;

    // Le PDO est optionnel : sans paramètre, on utilise la connexion commune
    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Connexion::getPdo();
    }

    // Créer un utilisateur (l'id généré est ensuite mis dans l'objet User)
    public function ajouter(User $user): bool
    {
        $sql = "INSERT INTO `user` (nom, prenom, email, mdp, role)
                VALUES (:nom, :prenom, :email, :mdp, :role)";

        $stmt = $this->pdo->prepare($sql);

        $ok = $stmt->execute([
            'nom'    => $user->getNom(),
            'prenom' => $user->getPrenom(),
            'email'  => $user->getEmail(),
            'mdp'    => $user->getMdp(),
            'role'   => $user->getRole()->value,
        ]);

        if ($ok) {
            $user->setId((int) $this->pdo->lastInsertId());
        }
        return $ok;
    }

    // Trouver un utilisateur par son id
    public function findById(int $id): ?User
    {
        $stmt = $this->pdo->prepare("SELECT * FROM `user` WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $donnees = $stmt->fetch(PDO::FETCH_ASSOC);

        return $donnees === false ? null : $this->creerUser($donnees);
    }

    public function findByNomAndPrenom(string $nom, string $prenom): ?User
    {
        $sql = "SELECT * FROM `user` WHERE nom = :nom AND prenom = :prenom";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom
        ]);
        $donnees = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($donnees === false) {
            return null;
        }

        // Utilisation de la structure de création d'objet présente dans getAll()
        return new User(
            (int) $donnees['id'],
            $donnees['nom'],
            $donnees['prenom'],
            $donnees['email'],
            $donnees['mdp'],
            $donnees['role'],
            $donnees['projet'] !== null ? (int) $donnees['projet'] : 0
        );
    }

    // Trouver un utilisateur par son identifiant de connexion (nom + prénom)
    public function findByNomAndPrenom(string $nom, string $prenom): ?User
    {
        $stmt = $this->pdo->prepare("SELECT * FROM `user` WHERE nom = :nom AND prenom = :prenom");
        $stmt->execute(['nom' => $nom, 'prenom' => $prenom]);
        $donnees = $stmt->fetch(PDO::FETCH_ASSOC);

        return $donnees === false ? null : $this->creerUser($donnees);
    }

    // Vérifier si un email est déjà utilisé
    public function emailExiste(string $email): bool
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM `user` WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return (int) $stmt->fetchColumn() > 0;
    }

    // Voir tous les utilisateurs
    public function getAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM `user` ORDER BY nom, prenom");

        $utilisateurs = [];
        while ($donnees = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $utilisateurs[] = $this->creerUser($donnees);
        }
        return $utilisateurs;
    }

    // Modifier un utilisateur
    public function modifier(User $user): bool
    {
        $sql = "UPDATE `user`
                SET nom = :nom,
                    prenom = :prenom,
                    email = :email,
                    mdp = :mdp,
                    role = :role
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'nom'    => $user->getNom(),
            'prenom' => $user->getPrenom(),
            'email'  => $user->getEmail(),
            'mdp'    => $user->getMdp(),
            'role'   => $user->getRole()->value,
            'id'     => $user->getId(),
        ]);
    }

    // Supprimer un utilisateur
    // Attention : échoue si l'utilisateur a encore des posts (clé étrangère post.user)
    public function supprimer(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM `user` WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // Transforme une ligne de la base en objet User
    private function creerUser(array $donnees): User
    {
        return new User(
            (int) $donnees['id'],
            $donnees['nom'],
            $donnees['prenom'],
            $donnees['email'],
            $donnees['mdp'],
            $donnees['role'],
        );
    }
}
