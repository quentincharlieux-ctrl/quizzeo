<?php
/**
 * Routeur central - gère toutes les actions
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Imports
require_once __DIR__ . '/../src/lib/Database.php';
require_once __DIR__ . '/../src/models/User.php';
require_once __DIR__ . '/../src/models/Quiz.php';
require_once __DIR__ . '/../src/models/Answer.php';
require_once __DIR__ . '/../src/models/Stats.php';

use App\Lib\Database;
use App\Models\User;
use App\Models\Quiz;
use App\Models\Answer;
use App\Models\Stats;

$action = $_GET['action'] ?? 'home';
$db = Database::getPDO();

// === ACTIONS D'AUTHENTIFICATION ===
if ($action === 'login') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $user = new User();
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        $auth = $user->login($email, $password);
        if ($auth) {
            $_SESSION['user'] = [
                'id'             => $auth['id'],
                'pseudo'         => $auth['pseudo'],
                'email'          => $auth['email'],
                'role'           => $auth['role'],
                'requested_role' => $auth['requested_role'] ?? 'none',
            ];
            header('Location: /Quiz/public/index.php');
            exit;
        } else {
            $message = 'Identifiants incorrects';
            $isError = true;
        }
    }
    require __DIR__ . '/../src/views/auth/login.php';
    exit;
}

if ($action === 'register') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $user = new User();
        $pseudo = trim($_POST['pseudo'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if ($user->register($pseudo, $email, $password)) {
            header('Location: /Quiz/public/index.php?action=login');
            exit;
        } else {
            $message = 'Cet email est déjà utilisé';
            $isError = true;
        }
    }
    require __DIR__ . '/../src/views/auth/register.php';
    exit;
}

if ($action === 'logout') {
    session_unset();
    session_destroy();
    header('Location: /Quiz/public/index.php?action=login');
    exit;
}

// === ACTIONS QUIZ ===
if ($action === 'list') {
    $quiz = new Quiz($db);
    $quizzes = $quiz->getAll();
    require __DIR__ . '/../src/views/quiz/list.php';
    exit;
}

if ($action === 'show') {
    if (!isset($_SESSION['user'])) {
        header('Location: /Quiz/public/index.php?action=login');
        exit;
    }
    
    $quizId = (int)($_GET['id'] ?? 0);
    $quiz = new Quiz($db);
    $answer = new Answer($db);
    
    if ($answer->hasUserAnswered($_SESSION['user']['id'], $quizId)) {
        header('Location: /Quiz/public/index.php?action=list');
        exit;
    }
    
    $quizData = $quiz->getQuizWithQuestions($quizId);
    require __DIR__ . '/../src/views/quiz/show.php';
    exit;
}

if ($action === 'submit') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user'])) {
        header('Location: /Quiz/public/index.php?action=list');
        exit;
    }
    
    $userId = $_SESSION['user']['id'];
    $quizId = (int)($_POST['quiz_id'] ?? 0);
    $answers = $_POST['answers'] ?? [];
    
    $answer = new Answer($db);
    $answer->saveUserAnswers($userId, $_SESSION['user']['role'], $quizId, $answers);
    
    header('Location: /Quiz/public/index.php?action=list');
    exit;
}

if ($action === 'results') {
    $quizId = (int)($_GET['id'] ?? 0);
    $stats = new Stats($db);
    $results = $stats->getQuizResults($quizId);
    require __DIR__ . '/../src/views/quiz/results.php';
    exit;
}

// === PAGE D'ACCUEIL/DASHBOARD ===
if ($action === 'home' || $action === '') {
    require __DIR__ . '/index.php';
    exit;
}

// Par défaut
header('Location: /Quiz/public/index.php');
exit;
?>
