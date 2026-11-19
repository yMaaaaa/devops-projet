<?php
class Post {

    public function __construct(
        private string $titre,
        private User $user,                   // FK user   -> objet User
        private string $projet,               // nom du projet saisi par l'utilisateur (v1, sans FK)
        private ?string $description = null,
        private DateTimeImmutable $dateDePublication = new DateTimeImmutable(),
        private ?int $id = null,
    ) {
        $this->setTitre($titre);
        $this->setDescription($description);
        $this->setProjet($projet);
    }

    // --- Getters ---
    public function getId(): ?int { return $this->id; }
    public function getTitre(): string { return $this->titre; }
    public function getDescription(): ?string { return $this->description; }
    public function getDateDePublication(): DateTimeImmutable { return $this->dateDePublication; }
    public function getUser(): User { return $this->user; }
    public function getProjet(): string { return $this->projet; }

    // --- Setters ---
    public function setId(int $id): void {
        if ($id <= 0) {
            throw new InvalidArgumentException("L'id doit être un entier positif.");
        }
        $this->id = $id;
    }

    public function setTitre(string $titre): void {
        $titre = trim($titre);
        if ($titre === '') {
            throw new InvalidArgumentException("Le titre est obligatoire.");
        }
        if (mb_strlen($titre) > 50) {
            throw new InvalidArgumentException("Le titre ne doit pas dépasser 50 caractères.");
        }
        $this->titre = $titre;
    }

    public function setDescription(?string $description): void {
        if ($description !== null) {
            $description = trim($description);
            if ($description === '') {
                $description = null; // une description vide est stockée comme NULL
            } elseif (mb_strlen($description) > 100) {
                throw new InvalidArgumentException("La description ne doit pas dépasser 100 caractères.");
            }
        }
        $this->description = $description;
    }

    public function setDateDePublication(DateTimeImmutable $dateDePublication): void {
        $this->dateDePublication = $dateDePublication;
    }

    public function setUser(User $user): void {
        $this->user = $user;
    }

    public function setProjet(string $projet): void {
        $projet = trim($projet);
        if ($projet === '') {
            throw new InvalidArgumentException("Le nom du projet est obligatoire.");
        }
        if (mb_strlen($projet) > 50) {
            throw new InvalidArgumentException("Le nom du projet ne doit pas dépasser 50 caractères.");
        }
        $this->projet = $projet;
    }
}