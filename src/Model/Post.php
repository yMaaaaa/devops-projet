<?php

declare(strict_types=1);

namespace App\Model;

use App\Model\Enum\Role;
use DateTimeImmutable;

/**
 * Post / idée publiée par un utilisateur (table `post`).
 */
class Post extends Entity
{
    public const TITRE_MAX = 50;
    public const DESCRIPTION_MAX = 100;

    private string $titre = '';
    private ?string $description = null;
    private ?DateTimeImmutable $dateDePublication = null;
    private int $userId = 0;
    private ?int $projetId = null;   // projet auquel le post est rattaché (obligatoire en base)

    // --- Données d'affichage calculées par le DAO (jointures), non persistées ---
    private ?string $auteur = null;
    private ?string $projetTitre = null;
    private int $nbCommentaires = 0;

    /** Règle métier : l'auteur ou le gérant peut modifier/supprimer le post. */
    public function isEditableBy(?int $userId, ?Role $role): bool
    {
        return $userId !== null && ($userId === $this->userId || $role?->canModerate() === true);
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description ?: null;

        return $this;
    }

    public function getDateDePublication(): ?DateTimeImmutable
    {
        return $this->dateDePublication;
    }

    public function setDateDePublication(?DateTimeImmutable $date): static
    {
        $this->dateDePublication = $date;

        return $this;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function setUserId(int $userId): static
    {
        $this->userId = $userId;

        return $this;
    }

    public function getAuteur(): ?string
    {
        return $this->auteur;
    }

    public function setAuteur(?string $auteur): static
    {
        $this->auteur = $auteur;

        return $this;
    }

    public function getProjetId(): ?int
    {
        return $this->projetId;
    }

    public function setProjetId(?int $projetId): static
    {
        $this->projetId = $projetId;

        return $this;
    }

    public function getProjetTitre(): ?string
    {
        return $this->projetTitre;
    }

    public function setProjetTitre(?string $projetTitre): static
    {
        $this->projetTitre = $projetTitre;

        return $this;
    }

    public function getNbCommentaires(): int
    {
        return $this->nbCommentaires;
    }

    public function setNbCommentaires(int $nb): static
    {
        $this->nbCommentaires = $nb;

        return $this;
    }
}
