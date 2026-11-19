
<?php

require_once __DIR__ . '/../model/User.php';

class UserDAO
{
    private PDO $pdo;

public function __construct(?PDO $pdo = null)
    {
        // Si aucun pdo n'est fourni, on récupère celui du singleton Connexion
        $this->pdo = $pdo ?? Connexion::getPdo();
    }

    // Créer un utilisateur
    public function ajouter(User $user): bool
    {
        $sql = "INSERT INTO `user` (nom, prenom, email, mdp, role, projet)
                VALUES (:nom, :prenom, :email, :mdp, :role, :projet)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'nom' => $user->getNom(),
            'prenom' => $user->getPrenom(),
            'email' => $user->getEmail(),
            'mdp' => $user->getMdp(),
            'role' => $user->getRole(),
            'projet' => $user->getProjet()
        ]);
    }

public function findById(int $id): ?User
    {
        $stmt = $this->pdo->prepare("SELECT * FROM `user` WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $donnees = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($donnees === false) {
            return null;
        }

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

    // Voir tous les utilisateurs
    public function getAll(): array
    {
        $sql = "SELECT * FROM `user`";

        $stmt = $this->pdo->query($sql);

        $utilisateurs = [];

        while ($donnees = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $utilisateurs[] = new User(
                (int) $donnees['id'],
                $donnees['nom'],
                $donnees['prenom'],
                $donnees['email'],
                $donnees['mdp'],
                $donnees['role'],
                $donnees['projet'] !== null
                    ? (int) $donnees['projet']
                    : null
            );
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
                    role = :role,
                    projet = :projet
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'nom' => $user->getNom(),
            'prenom' => $user->getPrenom(),
            'email' => $user->getEmail(),
            'mdp' => $user->getMdp(),
            'role' => $user->getRole(),
            'projet' => $user->getProjet(),
            'id' => $user->getId()
        ]);
    }

    // Supprimer un utilisateur
    public function supprimer(int $id): bool
    {
        $sql = "DELETE FROM `user` WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }
}
