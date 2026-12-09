<?php
namespace App\Support;

use PDO;

/** Single shared PDO connection. All SQL elsewhere uses prepared statements. */
final class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo) {
            return self::$pdo;
        }
        $c = Config::get('db');
        $opts = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        if ($c['driver'] === 'sqlite') {
            self::$pdo = new PDO('sqlite:' . $c['sqlite_path'], null, null, $opts);
            self::$pdo->exec('PRAGMA foreign_keys = ON');
        } else {
            $dsn = "mysql:host={$c['host']};port={$c['port']};dbname={$c['name']};charset=utf8mb4";
            self::$pdo = new PDO($dsn, $c['user'], $c['pass'], $opts);
        }
        return self::$pdo;
    }
}