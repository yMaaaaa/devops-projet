<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Classe mère des entités (Modèle) : un objet métier identifié par un id.
 * Les entités ne connaissent PAS la base de données : c'est le rôle des DAO.
 */
abstract class Entity
{
    protected ?int $id = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }
}
