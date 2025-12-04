<!doctype html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<title>Créer un nouveau Sondage</title>
	<link rel="stylesheet" href="../../public/css/style.css">
	<style>
		.container{max-width:820px;margin:2rem auto;padding:1rem}
		.actions{display:flex;gap:.75rem;flex-wrap:wrap}
		.btn{display:inline-block;padding:.5rem .9rem;border:1px solid #333;border-radius:6px;text-decoration:none}
		.form-group{margin:.5rem 0}
	</style>
	</head>
<body>
	<main class="container">
		<h1>Créer un nouveau Sondage</h1>

		<?php if (!empty($message)) : ?>
			<p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
		<?php endif; ?>

		<form method="post" action="/Quizzeo/src/controllers/QuizController.php?action=create">
			<input type="hidden" name="type" value="sondage">
			<div class="form-group">
				<label for="titre">Titre du sondage</label>
				<input type="text" id="titre" name="titre" class="form-control" required>
			</div>

			<section id="sondage-questions-container"></section>

			<div class="actions" style="margin-top:1rem;">
				<button type="button" id="btn-add-sondage-question" class="btn btn-success">Ajouter une question</button>
				<button type="submit" class="btn btn-primary">Enregistrer le Sondage</button>
			</div>
		</form>
	</main>

	<script src="/Quizzeo/public/js/sondage.js"></script>
	</body>
</html>

            