<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Connexion - Quizzeo</title>
	<link rel="stylesheet" href="/Quiz/public/css/style.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
	<div class="glass-container fade-in" style="max-width: 520px; margin: 60px auto;">
		<h1 style="text-align:center; margin-bottom: 16px;">Se connecter</h1>
		<?php if (!empty($message ?? '') && !empty($isError ?? false)): ?>
			<div style="background:#fff3cd; color:#856404; padding:10px 12px; border-radius:10px; margin-bottom:12px;">
				<?= htmlspecialchars($message) ?>
			</div>
		<?php endif; ?>

		<form method="POST" action="/Quiz/public/index.php?action=login" style="display:flex; flex-direction:column; gap:12px;">
			<div class="input-group">
				<input type="email" name="email" id="email" class="form-control" placeholder=" " required autocomplete="email">
				<label for="email"><i class="fa fa-envelope"></i> Email</label>
			</div>
			<div class="input-group">
				<input type="password" name="password" id="password" class="form-control" placeholder=" " required autocomplete="current-password">
				<label for="password"><i class="fa fa-lock"></i> Mot de passe</label>
			</div>

			<!-- Captcha mathématique -->
			<div class="input-group">
				<input type="number" name="captcha" id="captcha" class="form-control" placeholder=" " required autocomplete="off" min="0" step="1">
				<label for="captcha"><i class="fa fa-calculator"></i> Combien font <?= htmlspecialchars((string)($_SESSION['captcha_question'] ?? '')) ?> ?</label>
			</div>

			<button type="submit" class="btn btn-primary btn-welcome"><i class="fa fa-sign-in-alt"></i> Connexion</button>
		</form>

		<p style="text-align:center; margin-top: 12px;">
			Pas de compte ? <a href="/Quiz/public/index.php?action=register" class="btn btn-secondary" style="padding:6px 10px;">S'inscrire</a>
		</p>
	</div>

	<script src="/Quiz/public/js/animations.js"></script>
</body>
</html>
