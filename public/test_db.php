<?php

require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Lib\Database;

// Charger le fichier .env (qui est à la racine du projet)
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

try {
    $pdo = Database::getPDO();
    echo "<h2>Connexion successful </h2>";
} catch (Exception $e) {
    echo "<h2>Connexion fail </h2>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}
?>