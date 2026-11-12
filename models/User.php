<?php
// models/User.php
// Entité « utilisateur » : représente une ligne de la table users.
// Elle ne contient AUCUNE requête SQL (c'est le rôle de dao/UserDAO.php).

declare(strict_types=1);

namespace App\Models;

class User
{
    private ?int $id;
    private string $username;
    private string $email;
    private string $passwordHash;
    private string $avatar;
    private string $bio;
    private string $website;
    private ?string $createdAt;

    public function __construct(
        string $username,
        string $email,
        string $passwordHash,
        string $avatar = 'default.png',
        string $bio = '',
        string $website = '',
        ?int $id = null,
        ?string $createdAt = null
    ) {
        $this->id = $id;
        $this->username = $username;
        $this->email = $email;
        $this->passwordHash = $passwordHash;
        $this->avatar = $avatar;
        $this->bio = $bio;
        $this->website = $website;
        $this->createdAt = $createdAt;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function getAvatar(): string
    {
        return $this->avatar;
    }

    public function getBio(): string
    {
        return $this->bio;
    }

    public function getWebsite(): string
    {
        return $this->website;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function setBio(string $bio): void
    {
        $this->bio = $bio;
    }

    public function setWebsite(string $website): void
    {
        $this->website = $website;
    }

    /**
     * Vérifie un mot de passe saisi contre le hash stocké.
     */
    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }
}
