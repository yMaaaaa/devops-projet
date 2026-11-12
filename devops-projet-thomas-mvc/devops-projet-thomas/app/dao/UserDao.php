<?php
declare(strict_types=1);

final class UserDao
{
    public function __construct(private readonly object $pdo)
    {
    }

    public function findByUsername(string $username): ?array
    {
        $statement = $this->pdo->prepare('SELECT * FROM users WHERE username = :username LIMIT 1');
        $statement->execute(['username' => $username]);

        $user = $statement->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);

        $user = $statement->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public function updateProfile(int $userId, string $bio, string $website): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE users SET bio = :bio, website = :website WHERE id = :id'
        );

        $statement->execute([
            'bio' => trim($bio),
            'website' => trim($website),
            'id' => $userId,
        ]);
    }
}
