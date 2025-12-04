<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../src/models/User.php';
use App\Models\User;

// Logique : Si Admin, on compte juste les demandes pour la notif
$pendingCount = 0;
if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
    $userModel = new User();
    $requests = $userModel->getPendingRequests();
    $pendingCount = count($requests);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quizzeo - Dashboard</title>
    <link rel="stylesheet" href="/Quiz/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <?php if (isset($_SESSION['user'])): ?>
        
        <div class="glass-container fade-in">
            <header style="text-align:center; margin-bottom:40px;">
                <h1>Bonjour <span style="color:#6C63FF;"><?= htmlspecialchars($_SESSION['user']['pseudo']) ?></span> !</h1>
                <span class="badge"><?= ucfirst($_SESSION['user']['role']) ?></span>
            </header>

            <div class="dashboard-grid">
                
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <div class="card">
                        <h3><i class="fas fa-user-shield"></i> Administration</h3>
                        <p>Vous avez <strong style="color: #ff6b6b;"><?= $pendingCount ?></strong> demande(s) de partenariat en attente.</p>
                        <a href="/Quiz/public/index.php?action=admin_requests" class="btn btn-primary full-width">
                            Gérer les demandes
                        </a>
                    </div>
                <?php endif; ?>

                <?php if ($_SESSION['user']['role'] !== 'admin'): ?>
                    <div class="card">
                        <h3><i class="fas fa-gamepad"></i> Espace Jeu</h3>
                        <p>Découvrez les quiz et sondages de la communauté.</p>
                        <a href="/Quiz/public/index.php?action=list" class="btn btn-secondary full-width">
                            Voir les Quiz
                        </a>
                    </div>
                <?php endif; ?>

                <?php if ($_SESSION['user']['role'] === 'ecole'): ?>
                    <div class="card highlight">
                        <h3><i class="fas fa-graduation-cap"></i> Espace École</h3>
                        <p>Créez des évaluations notées pour vos élèves.</p>
                        <a href="/Quiz/public/index.php?action=create" class="btn btn-primary full-width">
                            Créer une Évaluation
                        </a>
                    </div>
                <?php elseif ($_SESSION['user']['role'] === 'entreprise'): ?>
                    <div class="card highlight">
                        <h3><i class="fas fa-chart-pie"></i> Espace Entreprise</h3>
                        <p>Lancez des sondages pour recueillir des avis.</p>
                        <a href="/Quiz/public/index.php?action=create" class="btn btn-primary full-width">
                            Créer un Sondage
                        </a>
                    </div>
                <?php endif; ?>

                <?php if ($_SESSION['user']['role'] === 'user'): ?>
                    <div class="card">
                        <h3><i class="fas fa-handshake"></i> Devenir Partenaire</h3>
                        <?php if ($_SESSION['user']['requested_role'] === 'none'): ?>
                            <p>Vous souhaitez créer du contenu ?</p>
                            <a href="/Quiz/public/index.php?action=ask_role" class="btn btn-outline full-width">
                                Faire une demande
                            </a>
                        <?php else: ?>
                            <div class="alert-box">
                                ⏳ Demande <strong><?= strtoupper($_SESSION['user']['requested_role']) ?></strong> en cours.
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            </div>

            <div style="margin-top: 40px; text-align: center;">
                <a href="/Quiz/public/index.php?action=logout" class="btn btn-danger">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </a>
            </div>
        </div>

    <?php else: ?>
        <div class="welcome-container fade-in">
            <h1 class="glow-text">Quizzeo</h1>
            <p class="subtitle">La plateforme nouvelle génération.</p>
            <div class="welcome-buttons">
                <a href="/Quiz/public/index.php?action=login" class="btn btn-primary btn-lg">Connexion</a>
                <a href="/Quiz/public/index.php?action=register" class="btn btn-secondary btn-lg">Inscription</a>
            </div>
        </div>
    <?php endif; ?>

    <script src="/Quiz/public/js/animations.js"></script>
</body>
</html>
