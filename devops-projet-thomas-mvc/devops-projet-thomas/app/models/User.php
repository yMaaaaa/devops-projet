<?php
declare(strict_types=1);

final class User
{
    public function __construct(
        public readonly int $id,
        public readonly string $username,
        public readonly string $email,
        public readonly string $avatar,
        public readonly ?string $bio = null,
        public readonly ?string $website = null,
        public readonly ?string $createdAt = null
    ) {
    }
}
