<?php
declare(strict_types=1);

final class Post
{
    public function __construct(
        public readonly int $id,
        public readonly int $userId,
        public readonly string $title,
        public readonly string $content,
        public readonly string $username,
        public readonly string $createdAt,
        public readonly ?int $commentsCount = 0
    ) {
    }
}
