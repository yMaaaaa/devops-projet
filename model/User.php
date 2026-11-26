<?php

enum Role: string {
    case ADMINISTRATEUR              = 'Administrateur';
    case UTILISATEUR                 = 'Utilisateur';
    case GERANT                      = 'Gérant';
    case CYBERSECURITE               = 'Cybersécurité';
    case CONSULTANT_JURIDIQUE        = 'Consultant Juridique';
    case RESPONSABLE_PRODUIT         = 'Responsable Produit';
    case RESPONSABLE_EXPERIMENTATION = 'Responsable Expérimentation';
    case RESPONSABLE_TECHNIQUE       = 'Responsable Technique';
}

class User {
    // Attributs
    private ?int $id;       // null tant que l'utilisateur n'est pas enregistré en base
    private string $nom;
    private string $prenom;
    private string $email;
    private string $mdp;    // hash du mot de passe (password_hash), jamais le mot de passe en clair
    private Role $role;

    // Constructeur
    public function __construct(
        ?int $id,
        string $nom,
        string $prenom,
        string $email,
        string $mdp,
        Role|string $role = Role::UTILISATEUR,
    ) {
        $this->id = $id;
        $this->setNom($nom);
        $this->setPrenom($prenom);
        $this->setEmail($email);
        $this->setMdp($mdp);
        $this->setRole($role);
    }

    // Getters
    public function getId(): ?int {
        return $this->id;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getPrenom(): string {
        return $this->prenom;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getMdp(): string {
        return $this->mdp;
    }

    public function getRole(): Role {
        return $this->role;
    }

    // Identifiant de connexion : nom.prenom
    public function getIdentifiant(): string {
        return $this->nom . '.' . $this->prenom;
    }

    // Setters
    public function setId(int $id): void {
        if ($id <= 0) {
            throw new InvalidArgumentException("L'id doit être un entier positif.");
        }
        $this->id = $id;
    }

    public function setNom(string $nom): void {
        $this->nom = self::verifierNom($nom, 'nom');
    }

    public function setPrenom(string $prenom): void {
        $this->prenom = self::verifierNom($prenom, 'prénom');
    }

    public function setEmail(string $email): void {
        $email = trim($email);
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException("L'adresse email n'est pas valide.");
        }
        if (mb_strlen($email) > 100) {
            throw new InvalidArgumentException("L'adresse email ne doit pas dépasser 100 caractères.");
        }
        $this->email = $email;
    }

    // Reçoit le HASH du mot de passe (fait avec password_hash dans le contrôleur)
    public function setMdp(string $mdp): void {
        if ($mdp === '' || mb_strlen($mdp) > 255) {
            throw new InvalidArgumentException("Mot de passe invalide.");
        }
        $this->mdp = $mdp;
    }

    // Accepte un Role ou sa valeur texte (ex : 'Gérant' venant de la base)
    public function setRole(Role|string $role): void {
        if (is_string($role)) {
            $roleEnum = Role::tryFrom($role);
            if ($roleEnum === null) {
                throw new InvalidArgumentException("Rôle inconnu : $role");
            }
            $role = $roleEnum;
        }
        $this->role = $role;
    }

    // Vérifie un nom ou un prénom (obligatoire, 30 caractères max, sans point
    // car le point sépare le nom et le prénom dans l'identifiant de connexion)
    private static function verifierNom(string $valeur, string $champ): string {
        $valeur = trim($valeur);
        if ($valeur === '') {
            throw new InvalidArgumentException("Le $champ est obligatoire.");
        }
        if (mb_strlen($valeur) > 30) {
            throw new InvalidArgumentException("Le $champ ne doit pas dépasser 30 caractères.");
        }
        if (str_contains($valeur, '.')) {
            throw new InvalidArgumentException("Le $champ ne doit pas contenir de point.");
        }
        return $valeur;
    }
}
