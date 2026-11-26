<?php

class Projet {

    public function __construct(
        private string $titre,
        private ?int $id = null,   // null tant que le projet n'est pas enregistré en base
    ) {
        $this->setTitre($titre);
    }

    // --- Getters ---
    public function getId(): ?int { return $this->id; }
    public function getTitre(): string { return $this->titre; }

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
            throw new InvalidArgumentException("Le titre du projet est obligatoire.");
        }
        if (mb_strlen($titre) > 50) {
            throw new InvalidArgumentException("Le titre du projet ne doit pas dépasser 50 caractères.");
        }
        $this->titre = $titre;
    }
}
