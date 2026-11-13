<?php

declare(strict_types=1);

namespace App\DAO;

use App\Model\Entity;
use App\Model\Projet;

/**
 * @extends AbstractDAO<Projet>
 * @method Projet|null findById(int $id)
 */
class ProjetDAO extends AbstractDAO
{
    protected function getTable(): string
    {
        return 'projet';
    }

    protected function getEntityClass(): string
    {
        return Projet::class;
    }

    /** @return list<Projet> */
    public function findAll(): array
    {
        return $this->fetchAll('SELECT * FROM projet ORDER BY titre');
    }

    protected function hydrate(array $row): Projet
    {
        return (new Projet())
            ->setId((int) $row['id'])
            ->setTitre($row['titre'])
            ->setDescription($row['description'])
            ->setEquipe($row['equipe'])
            ->setNbMembres((int) $row['nbMembres']);
    }

    /** @param Projet $entity */
    protected function insert(Entity $entity): Projet
    {
        $id = $this->executeInsert(
            'INSERT INTO projet (titre, description, equipe, nbMembres)
             VALUES (:titre, :description, :equipe, :nbMembres)',
            $this->toRow($entity),
        );

        return $entity->setId($id);
    }

    /** @param Projet $entity */
    protected function update(Entity $entity): Projet
    {
        $this->execute(
            'UPDATE projet SET titre = :titre, description = :description, equipe = :equipe, nbMembres = :nbMembres
              WHERE id = :id',
            $this->toRow($entity) + ['id' => $entity->getId()],
        );

        return $entity;
    }

    private function toRow(Projet $projet): array
    {
        return [
            'titre'       => $projet->getTitre(),
            'description' => $projet->getDescription(),
            'equipe'      => $projet->getEquipe(),
            'nbMembres'   => $projet->getNbMembres(),
        ];
    }
}
