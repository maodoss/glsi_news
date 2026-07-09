<?php

class Database {
    private static $pdo = null;

    public static function getConnection() {
        if (self::$pdo === null) {
            require __DIR__ . '/../config.php';
            self::$pdo = $pdo;
        }
        return self::$pdo;
    }
}
