<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Répondre au Quiz</title>
  <link rel="stylesheet" href="../../../public/css/style.css">
</head>
<body>
  <main class="container">
    <?php $quizInfo = $quizData['quiz'] ?? []; $questions = $quizData['questions'] ?? []; ?>
    <h1><?php echo htmlspecialchars($quizInfo['titre'] ?? 'Quiz', ENT_QUOTES, 'UTF-8'); ?></h1>

    <?php if (!empty($message)): ?>
      <div class="alert <?php echo !empty($isError) ? 'alert-error' : 'alert-success'; ?>">
        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
      </div>
    <?php endif; ?>

    <form method="post" action="../../controllers/QuizController.php?action=submit">
      <input type="hidden" name="quiz_id" value="<?php echo (int)($quizInfo['id'] ?? 0); ?>">

      <?php foreach ($questions as $q): ?>
        <section style="margin:1rem 0;padding:1rem;border:1px solid #ddd;border-radius:8px;">
          <h2 style="margin:0 0 .5rem 0;">
            <?php echo htmlspecialchars($q['text'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
            <small style="font-weight:normal;color:#666;">(<?php echo htmlspecialchars($q['type'] ?? 'libre', ENT_QUOTES, 'UTF-8'); ?>, <?php echo (int)($q['points'] ?? 0); ?> pts)</small>
          </h2>

          <?php if (($q['type'] ?? 'libre') === 'qcm' && !empty($q['choices'])): ?>
            <?php foreach ($q['choices'] as $choice): ?>
              <label style="display:block;margin:.35rem 0;">
                <input type="radio" name="reponses[<?php echo (int)$q['id']; ?>]" value="<?php echo (int)$choice['id']; ?>">
                <?php echo htmlspecialchars($choice['text'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
              </label>
            <?php endforeach; ?>
          <?php else: ?>
            <textarea name="reponses[<?php echo (int)$q['id']; ?>]" rows="3" style="width:100%;"></textarea>
          <?php endif; ?>
        </section>
      <?php endforeach; ?>

      <button type="submit">Envoyer mes réponses</button>
    </form>
  </main>
</body>
</html>
