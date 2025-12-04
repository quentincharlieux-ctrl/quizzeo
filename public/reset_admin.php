<?php
// On affiche les erreurs pour être sûr
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../src/lib/Database.php';
use App\Lib\Database;

try {
    $db = Database::getPDO();
    echo "<h1>🛠️ Réparation du Compte Admin</h1>";

    // 1. On supprime l'ancien compte admin (pour éviter les doublons)
    $db->exec("DELETE FROM users WHERE email = 'admin@quizzeo.com'");
    echo "<p>✅ Ancien compte Admin supprimé (s'il existait).</p>";

    // 2. On calcule le VRAI hash pour 'admin123'
    // C'est l'étape clé : c'est ton propre serveur qui génère la clé
    $passwordClean = "admin123";
    $passwordHash = password_hash($passwordClean, PASSWORD_BCRYPT);

    // 3. On insère le nouvel Admin
    $sql = "INSERT INTO users (pseudo, email, password, role, requested_role) 
            VALUES ('SuperAdmin', 'admin@quizzeo.com', ?, 'admin', 'none')";
    
    $stmt = $db->prepare($sql);
    $stmt->execute([$passwordHash]);

    echo "<h2 style='color:green'>🎉 SUCCÈS !</h2>";
    echo "<p>Le compte est prêt.</p>";
    echo "<ul>";
    echo "<li><strong>Email :</strong> admin@quizzeo.com</li>";
    echo "<li><strong>Mot de passe :</strong> admin123</li>";
    echo "</ul>";
    echo "<br><a href='/Quizzeo/src/controllers/AuthController.php?action=login' style='font-size:20px; font-weight:bold'>👉 CLIQUES ICI POUR TE CONNECTER</a>";

} catch (Exception $e) {
    echo "<h2 style='color:red'>Erreur : " . $e->getMessage() . "</h2>";
}
?>