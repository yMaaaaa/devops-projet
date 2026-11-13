<?php

declare(strict_types=1);

namespace App\DAO;

use App\Model\Entity;
use App\Model\Post;
use Throwable;

/**
 * @extends AbstractDAO<Post>
 */
class PostDAO extends AbstractDAO
{
    /** Requête de base : post + auteur + projet du post + nombre de commentaires. */
    private const SELECT_DETAILS = <<<'SQL'
        SELECT p.*,
               CONCAT(u.prenom, ' ', u.nom) AS auteur,
               pr.titre AS projet_titre,
               (SELECT COUNT(*) FROM commentaire c WHERE c.post = p.id) AS nb_commentaires
          FROM post p
          JOIN `user` u  ON u.id = p.user
          JOIN projet pr ON pr.id = p.projet
        SQL;

    /** Tris autorisés (liste blanche pour éviter toute injection SQL). */
    private const SORTS = [
        'recent'     => 'p.dateDePublication DESC, p.id DESC',
        'oldest'     => 'p.dateDePublication ASC, p.id ASC',
        'commentes'  => 'nb_commentaires DESC, p.dateDePublication DESC',
    ];

    protected function getTable(): string
    {
        return 'post';
    }

    protected function getEntityClass(): string
    {
        return Post::class;
    }

    public function findById(int $id): ?Post
    {
        return $this->fetchOne(self::SELECT_DETAILS . ' WHERE p.id = :id', ['id' => $id]);
    }

    /** @return list<Post> */
    public function findAll(): array
    {
        return $this->search();
    }

    /**
     * Recherche multicritère.
     *
     * @return list<Post>
     */
    public function search(
        ?string $keyword = null,
        ?int $projetId = null,
        string $sort = 'recent',
        ?int $limit = null,
    ): array {
        $where = [];
        $params = [];

        if ($keyword !== null && $keyword !== '') {
            $where[] = '(p.titre LIKE :kw1 OR p.description LIKE :kw2)';
            $params['kw1'] = $params['kw2'] = '%' . $keyword . '%';
        }
        if ($projetId !== null) {
            $where[] = 'p.projet = :projet';
            $params['projet'] = $projetId;
        }

        $sql = self::SELECT_DETAILS
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY ' . (self::SORTS[$sort] ?? self::SORTS['recent'])
            . ($limit !== null ? ' LIMIT ' . max(1, $limit) : '');

        return $this->fetchAll($sql, $params);
    }

    /** @return list<Post> */
    public function findByUser(int $userId): array
    {
        return $this->fetchAll(
            self::SELECT_DETAILS . ' WHERE p.user = :user ORDER BY p.dateDePublication DESC',
            ['user' => $userId],
        );
    }

    /** @return array<int, int> nombre de posts par projet (clé = id du projet) */
    public function countByProjet(): array
    {
        $rows = $this->db()->query('SELECT projet, COUNT(*) AS total FROM post GROUP BY projet')->fetchAll();

        return array_column(
            array_map(static fn (array $r) => ['id' => (int) $r['projet'], 'total' => (int) $r['total']], $rows),
            'total',
            'id',
        );
    }

    /**
     * Supprime le post ET ses commentaires (les clés étrangères n'ont pas de ON DELETE CASCADE).
     */
    public function delete(int $id): bool
    {
        $db = $this->db();
        $db->beginTransaction();
        try {
            $this->execute('DELETE FROM commentaire WHERE post = :id', ['id' => $id]);
            $deleted = $this->execute('DELETE FROM post WHERE id = :id', ['id' => $id]) > 0;
            $db->commit();

            return $deleted;
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    protected function hydrate(array $row): Post
    {
        return (new Post())
            ->setId((int) $row['id'])
            ->setTitre($row['titre'])
            ->setDescription($row['description'])
            ->setDateDePublication(self::toDate($row['dateDePublication']))
            ->setUserId((int) $row['user'])
            ->setAuteur($row['auteur'] ?? null)
            ->setProjetId((int) $row['projet'])
            ->setProjetTitre($row['projet_titre'] ?? null)
            ->setNbCommentaires((int) ($row['nb_commentaires'] ?? 0));
    }

    /** @param Post $entity */
    protected function insert(Entity $entity): Post
    {
        $id = $this->executeInsert(
            'INSERT INTO post (titre, description, user, projet) VALUES (:titre, :description, :user, :projet)',
            $this->toRow($entity),
        );

        return $this->findById($id);
    }

    /** @param Post $entity */
    protected function update(Entity $entity): Post
    {
        $this->execute(
            'UPDATE post SET titre = :titre, description = :description, user = :user, projet = :projet WHERE id = :id',
            $this->toRow($entity) + ['id' => $entity->getId()],
        );

        return $this->findById($entity->getId());
    }

    private function toRow(Post $post): array
    {
        return [
            'titre'       => $post->getTitre(),
            'description' => $post->getDescription(),
            'user'        => $post->getUserId(),
            'projet'      => $post->getProjetId(),
        ];
    }
}
