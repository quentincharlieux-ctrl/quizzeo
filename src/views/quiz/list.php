<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Liste des Quiz - Quizzeo</title>
	<link rel="stylesheet" href="/Quiz/public/css/style.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
	<div class="glass-container fade-in" style="max-width: 1000px; margin: 40px auto;">
		<h1 style="text-align:center; margin-bottom: 18px;">Tous les Quiz</h1>

		<?php
		// Sécurité: Assurer formats
		$role = (string)($_SESSION['user']['role'] ?? 'user');

		// On peut avoir besoin de AnswerModel pour savoir si déjà répondu
		// Import léger si variable non passée
		if (!isset($answerModel)) {
			require_once __DIR__ . '/../../lib/Database.php';
			require_once __DIR__ . '/../../models/Answer.php';
			$dbTmp = \App\Lib\Database::getPDO();
			$answerModel = new \App\Models\Answer($dbTmp);
		}
		?>

		<div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap:14px;">
			<?php foreach (($quizzes ?? []) as $q): ?>
				<?php $title = $q['title'] ?? $q['titre'] ?? 'Quiz sans titre'; ?>
				<div class="card" style="padding:16px; display:flex; flex-direction:column; gap:8px;">
					<h3 style="margin:0;"><?= htmlspecialchars((string)$title) ?></h3>
					<div style="opacity:0.8; font-size:0.95em;">
						ID: <?= (int)($q['id'] ?? 0) ?> • Créateur: <?= htmlspecialchars((string)($q['createur_role'] ?? '')) ?>
					</div>

					<div style="margin-top:auto; display:flex; gap:8px; align-items:center;">
						<?php if ($role === 'user'): ?>
							<?php
								$already = false;
								if (!empty($_SESSION['user']['id'] ?? 0) && !empty($q['id'])) {
									$already = $answerModel->hasUserAnswered((int)$_SESSION['user']['id'], (int)$q['id']);
								}
							?>
							<?php if ($already): ?>
								<a class="btn btn-secondary" style="cursor:not-allowed; opacity:0.7;" href="#" onclick="return false;">
									<i class="fa fa-check"></i> Déjà fait
								</a>
							<?php else: ?>
								<a class="btn btn-primary" href="/Quizzeo/src/controllers/QuizController.php?action=show&id=<?= (int)$q['id'] ?>">
									<i class="fa fa-play"></i> Commencer
								</a>
							<?php endif; ?>
						<?php else: ?>
							<a class="btn btn-secondary" href="/Quizzeo/src/controllers/QuizController.php?action=results&id=<?= (int)$q['id'] ?>">
								<i class="fa fa-chart-bar"></i> Voir les Résultats
							</a>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>

	<script src="/Quiz/public/js/animations.js"></script>
</body>
</html>
