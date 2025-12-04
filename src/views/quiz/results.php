<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Résultats du Quiz - Quizzeo</title>
  <link rel="stylesheet" href="/Quiz/public/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    .progress-track { background: rgba(255,255,255,0.15); border-radius: 999px; height: 10px; width: 100%; overflow: hidden; }
    .progress-bar { background: linear-gradient(90deg, #6C63FF, #8B78FF); height: 100%; border-radius: 999px; }
    .choice-row { display:flex; align-items:center; gap:12px; }
    .choice-meta { min-width: 120px; }
  </style>
</head>
<body>
  <?php
  // Harmonise la variable d'entrée (results/stats)
  $results = isset($results) ? $results : ($stats ?? []);
  $title = $quizMeta['titre'] ?? ($results['quiz']['titre'] ?? 'Résultats');
  ?>
  <div class="glass-container fade-in" style="max-width: 1000px; margin: 40px auto;">
    <h1 style="text-align:center; margin-bottom: 18px;">
      <?= htmlspecialchars((string)$title) ?>
    </h1>

    <?php foreach (($results['questions'] ?? []) as $q): ?>
      <div class="card" style="padding:16px; margin-bottom:12px;">
        <h3 style="margin-top:0;">
          <?= htmlspecialchars((string)($q['text'] ?? 'Question')) ?>
          <?php if (isset($q['total'])): ?>
            <span class="badge" style="margin-left:8px;">Total: <?= (int)$q['total'] ?></span>
          <?php endif; ?>
        </h3>

        <div style="display:flex; flex-direction:column; gap:10px;">
          <?php foreach (($q['choices'] ?? []) as $c): ?>
            <?php $percent = (float)($c['percent'] ?? 0); ?>
            <div class="choice-row">
              <div class="choice-meta">
                <div><strong><?= htmlspecialchars((string)($c['text'] ?? 'Choix')) ?></strong></div>
                <div style="opacity:0.85; font-size:0.92em;">Votes: <?= (int)($c['votes'] ?? 0) ?> (<?= $percent ?>%)</div>
              </div>
              <div class="progress-track" aria-label="<?= htmlspecialchars((string)($c['text'] ?? '')) ?>">
                <div class="progress-bar" style="width: <?= max(0, min(100, $percent)) ?>%"></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>

    <div style="text-align:center; margin-top: 16px;">
      <a href="/Quizzeo/src/controllers/QuizController.php?action=list" class="btn btn-secondary">
        <i class="fa fa-arrow-left"></i> Retour
      </a>
    </div>
  </div>

    <script src="/Quiz/public/js/animations.js"></script>
</body>
</html>
