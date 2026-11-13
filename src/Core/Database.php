<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

/**
 * Fournit une connexion PDO unique (pattern Singleton) à la couche DAO.
 * La connexion n'est ouverte qu'au premier appel de getConnection().
 */
final class Database
{
    private static ?PDO $connection = null;

    /** @var array{host:string,port:int,name:string,user:string,password:string,charset:string} */
    private static array $config;

    private function __construct()
    {
    }

    public static function configure(array $config): void
    {
        self::$config = $config;
        self::$connection = null;
    }

    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $c = self::$config;
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                $c['host'],
                $c['port'],
                $c['name'],
                $c['charset'],
            );

            self::$connection = new PDO($dsn, $c['user'], $c['password'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }

        return self::$connection;
    }
}
