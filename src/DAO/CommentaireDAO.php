<?php

declare(strict_types=1);

namespace App\DAO;

use App\Model\Commentaire;
use App\Model\Entity;

/**
 * @extends AbstractDAO<Commentaire>
 * @method Commentaire|null findById(int $id)
 */
class CommentaireDAO extends AbstractDAO
{
    protected function getTable(): string
    {
        return 'commentaire';
    }

    protected function getEntityClass(): string
    {
        return Commentaire::class;
    }

    /** @return list<Commentaire> commentaires d'un post, du plus ancien au plus récent */
    public function findByPost(int $postId): array
    {
        return $this->fetchAll(
            "SELECT c.*, CONCAT(u.prenom, ' ', u.nom) AS auteur
               FROM commentaire c
               JOIN `user` u ON u.id = c.user
              WHERE c.post = :post
              ORDER BY c.dateDePublication ASC, c.id ASC",
            ['post' => $postId],
        );
    }

    protected function hydrate(array $row): Commentaire
    {
        return (new Commentaire())
            ->setId((int) $row['id'])
            ->setContenu($row['contenu'])
            ->setDateDePublication(self::toDate($row['dateDePublication']))
            ->setUserId((int) $row['user'])
            ->setPostId((int) $row['post'])
            ->setAuteur($row['auteur'] ?? null);
    }

    /** @param Commentaire $entity */
    protected function insert(Entity $entity): Commentaire
    {
        $id = $this->executeInsert(
            'INSERT INTO commentaire (contenu, user, post) VALUES (:contenu, :user, :post)',
            [
                'contenu' => $entity->getContenu(),
                'user'    => $entity->getUserId(),
                'post'    => $entity->getPostId(),
            ],
        );

        return $entity->setId($id);
    }

    /** @param Commentaire $entity */
    protected function update(Entity $entity): Commentaire
    {
        $this->execute('UPDATE commentaire SET contenu = :contenu WHERE id = :id', [
            'contenu' => $entity->getContenu(),
            'id'      => $entity->getId(),
        ]);

        return $entity;
    }
}
