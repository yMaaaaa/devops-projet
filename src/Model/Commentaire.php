<?php

declare(strict_types=1);

namespace App\Model;

use App\Model\Enum\Role;
use DateTimeImmutable;

/**
 * Commentaire d'un utilisateur sur un post (table `commentaire`).
 */
class Commentaire extends Entity
{
    public const CONTENU_MAX = 2000;

    private string $contenu = '';
    private ?DateTimeImmutable $dateDePublication = null;
    private int $userId = 0;
    private int $postId = 0;

    // Donnée d'affichage (jointure), non persistée
    private ?string $auteur = null;

    public function isDeletableBy(?int $userId, ?Role $role): bool
    {
        return $userId !== null && ($userId === $this->userId || $role?->canModerate() === true);
    }

    public function getContenu(): string
    {
        return $this->contenu;
    }

    public function setContenu(string $contenu): static
    {
        $this->contenu = $contenu;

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

    public function getPostId(): int
    {
        return $this->postId;
    }

    public function setPostId(int $postId): static
    {
        $this->postId = $postId;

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
}
