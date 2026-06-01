<?php
class DB
{
    private static ?PDO $connection = null;

    public static function connect(): PDO
    {
        if (self::$connection === null) {
            $host = 'localhost';
            $dbName = 'game_mvc';
            $username = 'root';
            $password = '';

            try {
                self::$connection = new PDO(
                    "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
                    $username,
                    $password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
            } catch (PDOException $e) {
                die('Chyba pripojenia k databáze: ' . $e->getMessage());
            }
        }

        return self::$connection;
    }
}
