<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Répondre au Quiz - Quizzeo</title>
	<link rel="stylesheet" href="/Quiz/public/css/style.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
	<div class="glass-container fade-in" style="max-width: 900px; margin: 40px auto;">
		<h1 style="text-align:center; margin-bottom: 18px;">
			<?= htmlspecialchars((string)($quiz['quiz']['titre'] ?? ($quiz['quiz']['title'] ?? 'Quiz'))) ?>
		</h1>

		<form method="POST" action="/Quiz/public/index.php?action=answers_submit" style="display:flex; flex-direction:column; gap:14px;">
			<input type="hidden" name="quiz_id" value="<?= (int)($quiz['quiz']['id'] ?? 0) ?>">

			<?php foreach ((array)($quiz['questions'] ?? []) as $question): ?>
				<div class="card" style="padding:16px;">
					<h3 style="margin-top:0;">
						<?= htmlspecialchars((string)($question['question_text'] ?? 'Question')) ?>
					</h3>

					<div style="display:flex; flex-direction:column; gap:10px;">
						<?php foreach ((array)($question['choices'] ?? []) as $choice): ?>
							<label class="card" style="padding:10px; display:flex; align-items:center; gap:10px;">
								<input type="radio"
									   name="answers[<?= (int)($question['id'] ?? 0) ?>]"
									   value="<?= (int)($choice['id'] ?? 0) ?>"
									   required>
								<span><?= htmlspecialchars((string)($choice['choice_text'] ?? '')) ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>

			<button type="submit" class="btn btn-primary" style="margin-top:8px;">
				<i class="fa fa-paper-plane"></i> Valider mes réponses
			</button>
		</form>
	</div>

	<script src="/Quiz/public/js/animations.js"></script>
</body>
</html>
