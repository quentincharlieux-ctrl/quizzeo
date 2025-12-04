<?php

declare(strict_types=1);

namespace App\Lib;

use PDO;
use PDOException;

class Database
{
    /**
     * Retourne une instance PDO connectée à la base de données (singleton).
     * Paramètres par défaut adaptés à XAMPP local.
     */
    public static function getConnection(): PDO
    {
        static $pdo = null;

        if ($pdo instanceof PDO) {
            return $pdo;
        }

        // Defaults for local XAMPP
        $host = '127.0.0.1';
        $port = '3306';
        $name = 'quizzeo';
        $user = 'root';
        $pass = '';

        // Allow overrides via environment variables if present
        $host = $_ENV['DB_HOST'] ?? $host;
        $port = $_ENV['DB_PORT'] ?? $port;
        $name = $_ENV['DB_NAME'] ?? $name;
        $user = $_ENV['DB_USER'] ?? $user;
        $pass = $_ENV['DB_PASS'] ?? $pass;

        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

        try {
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            // Message explicite pour l'erreur SQLSTATE[HY000] [2002]
            // Ne pas interrompre brutalement en production; ici on jette l'exception
            throw new PDOException('Erreur de connexion PDO: ' . $e->getMessage(), (int)$e->getCode());
        }

        return $pdo;
    }

    /**
     * Compatibilité: alias de getConnection() pour anciens appels.
     */
    public static function getPDO(): PDO
    {
        return self::getConnection();
    }
}
?>