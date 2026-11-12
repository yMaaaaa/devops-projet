<?php
// models/Comment.php
// Entité « commentaire » rattachée à un post.

declare(strict_types=1);

namespace App\Models;

class Comment
{
    private ?int $id;
    private int $postId;
    private int $userId;
    private string $content;
    private string $createdAt;
    private string $username;

    public function __construct(
        int $postId,
        int $userId,
        string $content,
        ?int $id = null,
        string $createdAt = '',
        string $username = ''
    ) {
        $this->id = $id;
        $this->postId = $postId;
        $this->userId = $userId;
        $this->content = $content;
        $this->createdAt = $createdAt !== '' ? $createdAt : gmdate('Y-m-d H:i:s');
        $this->username = $username;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPostId(): int
    {
        return $this->postId;
    }

    public function getUserId(): int
    {
        return $this->userId;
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
}
