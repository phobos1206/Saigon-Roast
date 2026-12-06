<?php

/** One shared PDO connection (MySQL in XAMPP). All queries use prepared statements. */
final class Database
{
    private static $pdo = null;

    public static function connection(): PDO
    {
        if (self::$pdo === null) {
            self::$pdo = new PDO(
                Config::get('db.dsn'),
                Config::get('db.user'),
                Config::get('db.pass'),
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        }
        return self::$pdo;
    }

    /** Lets the tests plug in an in-memory database. */
    public static function use(PDO $pdo): void
    {
        self::$pdo = $pdo;
    }
}
