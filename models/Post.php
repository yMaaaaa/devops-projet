<?php
// models/Post.php
// Entité « post » : une publication + quelques infos jointes (auteur, nb de commentaires).

declare(strict_types=1);

namespace App\Models;

class Post
{
    private ?int $id;
    private int $userId;
    private string $title;
    private string $content;
    private string $createdAt;
    private string $username;
    private int $commentsCount;

    /** @var Comment[] */
    private array $comments = [];

    public function __construct(
        int $userId,
        string $title,
        string $content,
        ?int $id = null,
        string $createdAt = '',
        string $username = '',
        int $commentsCount = 0
    ) {
        $this->id = $id;
        $this->userId = $userId;
        $this->title = $title;
        $this->content = $content;
        $this->createdAt = $createdAt !== '' ? $createdAt : gmdate('Y-m-d H:i:s');
        $this->username = $username;
        $this->commentsCount = $commentsCount;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getCommentsCount(): int
    {
        return $this->commentsCount;
    }

    /** @return Comment[] */
    public function getComments(): array
    {
        return $this->comments;
    }

    /** @param Comment[] $comments */
    public function setComments(array $comments): void
    {
        $this->comments = $comments;
    }
}
