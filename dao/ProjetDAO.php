<?php
require_once __DIR__ . '/../config/Connexion.php';
require_once __DIR__ . '/../model/Projet.php';

class ProjetDAO {

    private PDO $pdo;

    public function __construct(?PDO $pdo = null) {
        $this->pdo = $pdo ?? Connexion::getPdo();
    }

    // Créer un projet (l'id généré est ensuite mis dans l'objet Projet)
    public function ajouter(Projet $projet): bool {
        $stmt = $this->pdo->prepare("INSERT INTO projet (titre) VALUES (:titre)");
        $ok = $stmt->execute(['titre' => $projet->getTitre()]);

        if ($ok) {
            $projet->setId((int) $this->pdo->lastInsertId());
        }
        return $ok;
    }

    // Trouver un projet par son id
    public function findById(int $id): ?Projet {
        $stmt = $this->pdo->prepare("SELECT id, titre FROM projet WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $donnees = $stmt->fetch(PDO::FETCH_ASSOC);

        return $donnees === false ? null : new Projet($donnees['titre'], (int) $donnees['id']);
    }

    // Vérifier si un projet porte déjà ce titre
    public function titreExiste(string $titre): bool {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM projet WHERE titre = :titre");
        $stmt->execute(['titre' => $titre]);
        return (int) $stmt->fetchColumn() > 0;
    }

    // Voir tous les projets
    public function getAll(): array {
        $stmt = $this->pdo->query("SELECT id, titre FROM projet ORDER BY titre");

        $projets = [];
        while ($donnees = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $projets[] = new Projet($donnees['titre'], (int) $donnees['id']);
        }
        return $projets;
    }
}
