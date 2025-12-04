<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un Quiz - Quizzeo</title>
    <link rel="stylesheet" href="/Quiz/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="glass-container fade-in" style="max-width: 800px;">
        <div style="text-align: center; margin-bottom: 30px;">
            <h1>Créer un nouveau <?= ucfirst($_GET['type'] ?? 'Quiz') ?></h1>
            <p style="opacity: 0.8;">Configurez votre contenu</p>
        </div>

        <form action="/Quiz/public/index.php?action=submit" method="POST" id="quizForm">
            <input type="hidden" name="type" value="<?= htmlspecialchars($_GET['type'] ?? 'eval') ?>">

            <div class="card" style="margin-bottom: 30px;">
                <h3>Informations Générales</h3>
                <div class="input-group" style="margin-top: 20px;">
                    <input type="text" name="title" id="title" required placeholder=" ">
                    <label for="title"><i class="fas fa-heading"></i> Titre du sujet</label>
                </div>
            </div>

            <div id="questions-container">
                </div>

            <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-top: 30px;">
                <button type="button" id="add-question-btn" class="btn btn-secondary" style="flex: 1;">
                    <i class="fas fa-plus-circle"></i> Ajouter une Question
                </button>
                
                <button type="submit" class="btn btn-primary" style="flex: 2;">
                    <i class="fas fa-save"></i> Enregistrer et Publier
                </button>
            </div>
            
            <br>
            <div style="text-align: center;">
                <a href="/Quiz/public/index.php" style="color: white; opacity: 0.7;">Annuler</a>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('add-question-btn').addEventListener('click', function() {
            const container = document.getElementById('questions-container');
            const index = container.children.length;
            
            const questionHTML = `
                <div class="card fade-in" style="margin-bottom: 20px; border-left: 4px solid var(--primary);">
                    <h4 style="margin-bottom: 15px;">Question ${index + 1}</h4>
                    
                    <div class="input-group">
                        <input type="text" name="questions[${index}][text]" required placeholder=" ">
                        <label>Intitulé de la question</label>
                    </div>

                    <div style="margin-left: 20px;">
                        <p style="font-size: 0.9rem; opacity: 0.7; margin-bottom: 10px;">Choix de réponse :</p>
                        ${[1, 2].map(i => `
                            <div class="input-group" style="margin-bottom: 10px;">
                                <input type="text" name="questions[${index}][choices][]" required placeholder=" ">
                                <label>Choix ${i}</label>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', questionHTML);
        });
    </script>
    <script src="/Quiz/public/js/animations.js"></script>
</body>
</html>