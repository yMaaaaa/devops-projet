<?php

declare(strict_types=1);

namespace App\DAO;

use App\Model\Entity;

/**
 * Contrat commun à tous les DAO (Data Access Object) :
 * les opérations CRUD de base sur une entité.
 *
 * @template T of Entity
 */
interface DAOInterface
{
    /** @return T|null */
    public function findById(int $id): ?Entity;

    /** @return list<T> */
    public function findAll(): array;

    /**
     * Insère l'entité si elle n'a pas d'id, sinon la met à jour.
     *
     * @param T $entity
     * @return T
     */
    public function save(Entity $entity): Entity;

    public function delete(int $id): bool;
}
