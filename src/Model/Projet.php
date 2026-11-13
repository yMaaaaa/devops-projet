<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Projet (table `projet`), auquel sont rattachés des utilisateurs.
 */
class Projet extends Entity
{
    private string $titre = '';
    private ?string $description = null;
    private ?string $equipe = null;
    private int $nbMembres = 0;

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

    public function getEquipe(): ?string
    {
        return $this->equipe;
    }

    public function setEquipe(?string $equipe): static
    {
        $this->equipe = $equipe ?: null;

        return $this;
    }

    public function getNbMembres(): int
    {
        return $this->nbMembres;
    }

    public function setNbMembres(int $nbMembres): static
    {
        $this->nbMembres = $nbMembres;

        return $this;
    }
}
