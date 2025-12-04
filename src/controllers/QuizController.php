<?php
declare(strict_types=1);

// Session
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

require_once __DIR__ . '/../lib/Database.php';
require_once __DIR__ . '/../models/Quiz.php';
require_once __DIR__ . '/../models/Answer.php';

$db = \App\Lib\Database::getPDO();
$quizModel = new \App\Models\Quiz($db);
$answerModel = new \App\Models\Answer($db);

$action = $_GET['action'] ?? 'list';

switch ($action) {
	case 'list':
		// Liste publique de tous les quiz
		$quizzes = $quizModel->getAll();
		require __DIR__ . '/../views/quiz/list.php';
		exit;

	case 'new':
		// Création réservée aux pros (role != 'user')
		if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? 'user') === 'user') {
			header('Location: /Quizzeo/src/controllers/QuizController.php?action=list');
			exit;
		}
		require __DIR__ . '/../views/quiz/create.php';
		exit;

	case 'create':
		if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
			header('Location: /Quizzeo/src/controllers/QuizController.php?action=new');
			exit;
		}
		if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? 'user') === 'user') {
			header('Location: /Quizzeo/src/controllers/QuizController.php?action=list');
			exit;
		}

		$titre = trim((string)($_POST['titre'] ?? ''));
		$questionsData = (array)($_POST['questions'] ?? []);
		$type = (string)($_POST['type'] ?? 'eval');
		if ($type !== 'eval' && $type !== 'sondage') { $type = 'eval'; }

		$userId   = (int)($_SESSION['user']['id'] ?? 0);
		$userRole = (string)($_SESSION['user']['role'] ?? 'user');

		if ($titre === '' || $userId <= 0) {
			$message = 'Titre manquant ou session invalide.';
			$isError = true;
			require __DIR__ . '/../views/quiz/create.php';
			exit;
		}

		$ok = $quizModel->create($titre, $userId, $userRole, $questionsData, $type);
		header('Location: /Quizzeo/src/controllers/QuizController.php?action=list');
		exit;

	case 'show':
		// Afficher un quiz pour jouer (réservé aux users)
		$quizId = (int)($_GET['id'] ?? 0);
		if ($quizId <= 0) {
			header('Location: /Quizzeo/src/controllers/QuizController.php?action=list');
			exit;
		}

		// Si role != user, les pros/admin voient les résultats
		if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? 'user') !== 'user') {
			header('Location: /Quizzeo/src/controllers/QuizController.php?action=results&id=' . $quizId);
			exit;
		}

		$userId = (int)($_SESSION['user']['id'] ?? 0);
		if ($userId > 0 && $answerModel->hasUserAnswered($userId, $quizId)) {
			echo "<script>alert('⚠️ Vous avez déjà répondu à ce quiz.'); window.location.href='/Quizzeo/src/controllers/QuizController.php?action=list';</script>";
			exit;
		}

		$quiz = $quizModel->getQuizWithQuestions($quizId);
		if (empty($quiz)) {
			header('Location: /Quizzeo/src/controllers/QuizController.php?action=list');
			exit;
		}
		require __DIR__ . '/../views/quiz/show.php';
		exit;

	case 'submit':
		// Enregistrer les réponses
		if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
			header('Location: /Quizzeo/src/controllers/QuizController.php?action=list');
			exit;
		}
		if (empty($_SESSION['user'])) {
			header('Location: /Quizzeo/src/controllers/AuthController.php?action=login');
			exit;
		}

		$userId = (int)($_SESSION['user']['id'] ?? 0);
		$quizId = (int)($_POST['quiz_id'] ?? 0);
		$answers = (array)($_POST['answers'] ?? []);
		foreach ($answers as $questionId => $choiceId) {
			$answerModel->save($userId, $quizId, (int)$questionId, is_numeric($choiceId) ? (int)$choiceId : null);
		}
		header('Location: /Quizzeo/public/index.php');
		exit;

	case 'results':
		// Affichage des résultats d'un quiz
		$quizId = (int)($_GET['id'] ?? 0);
		if ($quizId <= 0) {
			header('Location: /Quizzeo/src/controllers/QuizController.php?action=list');
			exit;
		}

		// Stats et meta
		if (method_exists($quizModel, 'getStats')) {
			$stats = $quizModel->getStats($quizId);
		} else {
			$stats = [];
		}
		$quizMetaStmt = $db->prepare('SELECT id, titre FROM quizzes WHERE id = :id LIMIT 1');
		$quizMetaStmt->execute([':id' => $quizId]);
		$quizMeta = $quizMetaStmt->fetch(\PDO::FETCH_ASSOC) ?: ['id' => $quizId, 'titre' => 'Quiz'];

		require __DIR__ . '/../views/quiz/results.php';
		exit;

	default:
		header('Location: /Quizzeo/src/controllers/QuizController.php?action=list');
		exit;
}

?>
