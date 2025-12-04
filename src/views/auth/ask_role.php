<?php
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Demande de Partenariat</title>
	<link rel="stylesheet" href="/Quiz/public/css/style.css" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
	<div class="glass-container fade-in" style="max-width:720px; margin:40px auto;">
		<h1 style="text-align:center; margin-bottom: 18px;">Devenir Partenaire</h1>
		<p style="text-align:center; opacity:.85; margin-bottom: 22px;">Remplissez ce formulaire pour demander le rôle partenaire.</p>

		<form method="POST" action="/Quiz/public/index.php?action=submit_role" style="display:flex; flex-direction:column; gap:14px;">
			<div>
				<label for="role" style="display:block; margin-bottom:6px;">Type de Partenariat</label>
				<select id="role" name="role" class="form-control" required>
					<option value="ecole">École</option>
					<option value="entreprise">Entreprise</option>
				</select>
			</div>

			<div>
				<label for="reason" style="display:block; margin-bottom:6px;">Motivation</label>
				<textarea id="reason" name="reason" class="form-control" rows="5" placeholder="Expliquez votre demande..." required></textarea>
			</div>

			<div style="display:flex; gap:10px; justify-content:flex-end; margin-top:8px;">
				<button type="submit" class="btn btn-primary"><i class="fa fa-paper-plane"></i> Envoyer</button>
				<a href="/Quiz/public/index.php" class="btn btn-outline-danger"><i class="fa fa-times"></i> Annuler</a>
			</div>
		</form>
	</div>
</body>
</html>
