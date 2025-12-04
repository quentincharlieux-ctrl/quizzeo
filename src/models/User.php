<?php
namespace App\Models;
require_once __DIR__ . '/../lib/Database.php';
use App\Lib\Database;
use PDO;

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getPDO();
    }

    // --- LA FONCTION QUI MANQUAIT ---
    public function login($email, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    // Inscription
    public function register($pseudo, $email, $password) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        // On force le rôle 'user' par défaut
        $stmt = $this->db->prepare("INSERT INTO users (pseudo, email, password, role, requested_role) VALUES (?, ?, ?, 'user', 'none')");
        return $stmt->execute([$pseudo, $email, $hash]);
    }

    // Admin : Voir les demandes
    public function getPendingRequests() {
        $stmt = $this->db->query("SELECT * FROM users WHERE requested_role != 'none'");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Admin : Traiter une demande
    public function processRequest($userId, $decision) {
        if ($decision === 'accept') {
            $stmt = $this->db->prepare("SELECT requested_role FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $req = $stmt->fetch();
            if ($req) {
                $sql = "UPDATE users SET role = ?, requested_role = 'none' WHERE id = ?";
                $this->db->prepare($sql)->execute([$req['requested_role'], $userId]);
            }
        } else {
            $this->db->prepare("UPDATE users SET requested_role = 'none' WHERE id = ?")->execute([$userId]);
        }
    }

    // User : Demander un rôle
    public function requestRole(int $userId, string $role, string $reason): bool
    {
        $role = strtolower(trim($role));
        $reason = trim($reason);
        $stmt = $this->db->prepare("UPDATE users SET requested_role = ?, request_reason = ? WHERE id = ?");
        return $stmt->execute([$role, $reason, $userId]);
    }
}