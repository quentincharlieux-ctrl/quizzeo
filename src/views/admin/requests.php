<?php
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Gestion des Demandes</title>
	<link rel="stylesheet" href="/Quiz/public/css/style.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<style>
		.request-card {
			background: rgba(255,255,255,0.75);
			border: 1px solid rgba(255,255,255,0.35);
			border-radius: 16px;
			padding: 16px;
			margin-bottom: 14px;
			box-shadow: 0 8px 24px rgba(0,0,0,0.08);
		}
		.request-card h3 { margin: 0 0 6px; }
		.request-card .meta { opacity: .8; margin-bottom: 10px; }
		.request-card .motivation {
			background: rgba(0,0,0,0.06);
			padding: 12px;
			border-radius: 10px;
			margin: 8px 0 12px;
		}
		.actions { display:flex; gap:10px; justify-content:flex-end; }
	</style>
</head>
<body>
	<div class="glass-container fade-in" style="max-width: 900px; margin: 40px auto;">
		<h1 style="text-align:center; margin-bottom: 18px;">Demandes de Partenariat en attente</h1>

		<?php if (empty($pendingUsers ?? [])): ?>
			<p style="text-align:center; opacity:.8;">Aucune demande</p>
		<?php else: ?>
			<?php foreach (($pendingUsers ?? []) as $req): ?>
				<div class="request-card">
					<h3><?= htmlspecialchars((string)($req['pseudo'] ?? '')) ?></h3>
					<div class="meta">Email: <?= htmlspecialchars((string)($req['email'] ?? '')) ?></div>
					<div><strong>Rôle demandé:</strong> <?= htmlspecialchars((string)($req['requested_role'] ?? '')) ?></div>
					<div class="motivation">
						<?= nl2br(htmlspecialchars((string)($req['request_reason'] ?? ''))) ?>
					</div>
					<div class="actions">
						<a class="btn btn-success" href="/Quiz/public/index.php?action=manage_request&amp;id=<?= urlencode((string)($req['id'] ?? '0')) ?>&amp;decision=accept">
							<i class="fa fa-check"></i> Accepter
						</a>
						<a class="btn btn-danger" href="/Quiz/public/index.php?action=manage_request&amp;id=<?= urlencode((string)($req['id'] ?? '0')) ?>&amp;decision=reject">
							<i class="fa fa-times"></i> Refuser
						</a>
					</div>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>

		<div style="text-align:center; margin-top: 20px;">
			<a class="btn" href="/Quiz/public/index.php"><i class="fa fa-home"></i> Retour au Dashboard</a>
		</div>
	</div>
</body>
</html>
