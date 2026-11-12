<?php
// models/HistoryEntry.php
// Une ligne de l'historique : soit un post, soit un commentaire.

declare(strict_types=1);

namespace App\Models;

class HistoryEntry
{
    public const TYPE_POST = 'post';
    public const TYPE_COMMENT = 'comment';

    private string $type;
    private int $id;
    private string $label;
    private string $content;
    private string $username;
    private string $createdAt;

    public function __construct(
        string $type,
        int $id,
        string $label,
        string $content,
        string $username,
        string $createdAt
    ) {
        $this->type = $type;
        $this->id = $id;
        $this->label = $label;
        $this->content = $content;
        $this->username = $username;
        $this->createdAt = $createdAt;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function isPost(): bool
    {
        return $this->type === self::TYPE_POST;
    }

    /**
     * Libellé lisible du type : « Post » ou « Commentaire ».
     */
    public function getTypeLabel(): string
    {
        return $this->isPost() ? 'Post' : 'Commentaire';
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
}
