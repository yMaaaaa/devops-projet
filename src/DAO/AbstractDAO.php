<?php

declare(strict_types=1);

namespace App\DAO;

use App\Core\Database;
use App\Model\Entity;
use DateTimeImmutable;
use InvalidArgumentException;
use PDO;

/**
 * Implémentation commune des DAO : toute la logique SQL générique est ici,
 * chaque DAO concret ne décrit que sa table, son mapping et ses requêtes spécifiques.
 *
 * @template T of Entity
 * @implements DAOInterface<T>
 */
abstract class AbstractDAO implements DAOInterface
{
    /**
     * La connexion peut être injectée (tests) ; sinon elle est obtenue
     * paresseusement au premier accès à la base.
     */
    public function __construct(private ?PDO $pdo = null)
    {
    }

    /** Nom de la table SQL gérée par ce DAO. */
    abstract protected function getTable(): string;

    /** @return class-string<T> Classe de l'entité gérée. */
    abstract protected function getEntityClass(): string;

    /**
     * Transforme une ligne SQL en objet entité (mapping relationnel -> objet).
     *
     * @return T
     */
    abstract protected function hydrate(array $row): Entity;

    /** @param T $entity @return T */
    abstract protected function insert(Entity $entity): Entity;

    /** @param T $entity @return T */
    abstract protected function update(Entity $entity): Entity;

    protected function db(): PDO
    {
        return $this->pdo ??= Database::getConnection();
    }

    public function findById(int $id): ?Entity
    {
        return $this->fetchOne("SELECT * FROM `{$this->getTable()}` WHERE id = :id", ['id' => $id]);
    }

    public function findAll(): array
    {
        return $this->fetchAll("SELECT * FROM `{$this->getTable()}` ORDER BY id");
    }

    public function save(Entity $entity): Entity
    {
        $class = $this->getEntityClass();
        if (!$entity instanceof $class) {
            throw new InvalidArgumentException(sprintf('%s attend une instance de %s.', static::class, $class));
        }

        return $entity->getId() === null ? $this->insert($entity) : $this->update($entity);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db()->prepare("DELETE FROM `{$this->getTable()}` WHERE id = :id");
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    public function count(): int
    {
        return (int) $this->db()->query("SELECT COUNT(*) FROM `{$this->getTable()}`")->fetchColumn();
    }

    // ------------------------------------------------------------------
    //  Helpers pour les DAO concrets
    // ------------------------------------------------------------------

    /** @return list<T> */
    protected function fetchAll(string $sql, array $params = []): array
    {
        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);

        return array_map(fn (array $row) => $this->hydrate($row), $stmt->fetchAll());
    }

    /** @return T|null */
    protected function fetchOne(string $sql, array $params = []): ?Entity
    {
        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();

        return $row === false ? null : $this->hydrate($row);
    }

    /** Exécute un INSERT et retourne l'id généré. */
    protected function executeInsert(string $sql, array $params): int
    {
        $this->db()->prepare($sql)->execute($params);

        return (int) $this->db()->lastInsertId();
    }

    protected function execute(string $sql, array $params = []): int
    {
        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);

        return $stmt->rowCount();
    }

    protected static function toDate(?string $value): ?DateTimeImmutable
    {
        return $value === null ? null : new DateTimeImmutable($value);
    }
}
