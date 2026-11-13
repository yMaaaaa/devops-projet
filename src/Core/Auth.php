<?php

declare(strict_types=1);

namespace App\Core;

use App\Model\Enum\Role;
use App\Model\User;

/**
 * Gère l'utilisateur connecté (stocké en session).
 */
final class Auth
{
    private const SESSION_KEY = 'auth_user';

    public static function login(User $user): void
    {
        Session::regenerate();
        Session::set(self::SESSION_KEY, [
            'id'   => $user->getId(),
            'name' => $user->getFullName(),
            'role'   => $user->getRole()->value,
            'projet' => $user->getProjetId(),
        ]);
    }

    public static function logout(): void
    {
        Session::destroy();
    }

    public static function check(): bool
    {
        return Session::get(self::SESSION_KEY) !== null;
    }

    public static function id(): ?int
    {
        return Session::get(self::SESSION_KEY)['id'] ?? null;
    }

    public static function name(): ?string
    {
        return Session::get(self::SESSION_KEY)['name'] ?? null;
    }

    /** Projet de l'utilisateur connecté (sert de valeur par défaut à la création d'un post). */
    public static function projetId(): ?int
    {
        return Session::get(self::SESSION_KEY)['projet'] ?? null;
    }

    public static function role(): ?Role
    {
        $role = Session::get(self::SESSION_KEY)['role'] ?? null;

        return $role === null ? null : Role::from($role);
    }

    public static function hasRole(Role ...$roles): bool
    {
        return in_array(self::role(), $roles, true);
    }

    /** Le gérant peut modérer (posts et commentaires des autres). */
    public static function canModerate(): bool
    {
        return self::role()?->canModerate() === true;
    }
}
