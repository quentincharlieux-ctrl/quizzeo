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

// Fonction pour générer le captcha
function generateCaptcha(): void {
    $a = random_int(1, 9);
    $b = random_int(1, 9);
    $_SESSION['captcha_result'] = $a + $b;
    $_SESSION['captcha_question'] = $a . ' + ' . $b;
}

// === ACTIONS D'AUTHENTIFICATION ===
if ($action === 'login') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Vérification du captcha
        $captchaInput = (int)($_POST['captcha'] ?? 0);
        $captchaResult = (int)($_SESSION['captcha_result'] ?? 0);
        
        if ($captchaInput !== $captchaResult) {
            $message = 'Captcha incorrect';
            $isError = true;
            generateCaptcha();
            require __DIR__ . '/../src/views/auth/login.php';
            exit;
        }
        
        unset($_SESSION['captcha_result'], $_SESSION['captcha_question']);
        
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
            generateCaptcha();
            require __DIR__ . '/../src/views/auth/login.php';
            exit;
        }
    }
    generateCaptcha();
    require __DIR__ . '/../src/views/auth/login.php';
    exit;
}

if ($action === 'register') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Vérification du captcha
        $captchaInput = (int)($_POST['captcha'] ?? 0);
        $captchaResult = (int)($_SESSION['captcha_result'] ?? 0);
        
        if ($captchaInput !== $captchaResult) {
            $message = 'Captcha incorrect';
            $isError = true;
            generateCaptcha();
            require __DIR__ . '/../src/views/auth/register.php';
            exit;
        }
        
        unset($_SESSION['captcha_result'], $_SESSION['captcha_question']);
        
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
            generateCaptcha();
            require __DIR__ . '/../src/views/auth/register.php';
            exit;
        }
    }
    generateCaptcha();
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

if ($action === 'create') {
    // Afficher le formulaire de création
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] === 'user') {
        header('Location: /Quiz/public/index.php');
        exit;
    }
    require __DIR__ . '/../src/views/quiz/create.php';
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
    
    // Vérifier que l'utilisateur n'est pas un user simple
    if ($_SESSION['user']['role'] === 'user') {
        header('Location: /Quiz/public/index.php');
        exit;
    }
    
    $userId = $_SESSION['user']['id'];
    $title = trim($_POST['title'] ?? '');
    $type = trim($_POST['type'] ?? 'eval');
    $answers = $_POST['answers'] ?? [];
    
    if (empty($title)) {
        header('Location: /Quiz/public/index.php?action=create');
        exit;
    }
    
    $quiz = new Quiz($db);
    $userRole = $_SESSION['user']['role'];
    
    // Créer le quiz
    $quizId = $quiz->create($title, $type, $userId);
    
    if ($quizId) {
        // Ajouter les questions si existantes
        if (!empty($_POST['questions']) && is_array($_POST['questions'])) {
            foreach ($_POST['questions'] as $q) {
                $questionText = trim($q['text'] ?? '');
                if (!empty($questionText)) {
                    $qId = $quiz->addQuestion($quizId, $questionText);
                    // Ajouter les choix
                    if (!empty($q['choices']) && is_array($q['choices'])) {
                        foreach ($q['choices'] as $choice) {
                            $choiceText = trim($choice);
                            if (!empty($choiceText)) {
                                $quiz->addChoice($qId, $choiceText);
                            }
                        }
                    }
                }
            }
        }
    }
    
    header('Location: /Quiz/public/index.php?action=list');
    exit;
}

if ($action === 'answers_submit') {
    // Ancienne action pour répondre aux questions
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

// === ACTIONS ADMIN ===
if ($action === 'admin_requests') {
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
        header('Location: /Quiz/public/index.php');
        exit;
    }
    $user = new User();
    $pendingUsers = $user->getPendingRequests();
    require __DIR__ . '/../src/views/admin/requests.php';
    exit;
}

if ($action === 'manage_request') {
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
        header('Location: /Quiz/public/index.php');
        exit;
    }
    $userId = (int)($_GET['id'] ?? 0);
    $decision = strtolower($_GET['decision'] ?? '');
    
    if ($userId <= 0 || ($decision !== 'accept' && $decision !== 'reject')) {
        header('Location: /Quiz/public/index.php?action=admin_requests');
        exit;
    }
    
    $user = new User();
    $user->processRequest($userId, $decision);
    header('Location: /Quiz/public/index.php?action=admin_requests');
    exit;
}

// === ACTIONS RÔLES ===
if ($action === 'ask_role') {
    if (!isset($_SESSION['user'])) {
        header('Location: /Quiz/public/index.php?action=login');
        exit;
    }
    require __DIR__ . '/../src/views/auth/ask_role.php';
    exit;
}

if ($action === 'submit_role') {
    if (!isset($_SESSION['user']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: /Quiz/public/index.php');
        exit;
    }
    
    $roleRequested = trim($_POST['role'] ?? '');
    $reason = trim($_POST['reason'] ?? '');
    
    if ($roleRequested !== 'ecole' && $roleRequested !== 'entreprise') {
        header('Location: /Quiz/public/index.php');
        exit;
    }
    
    $user = new User();
    $user->requestRole($_SESSION['user']['id'], $roleRequested, $reason);
    $_SESSION['user']['requested_role'] = $roleRequested;
    header('Location: /Quiz/public/index.php');
    exit;
}

// === PAGE D'ACCUEIL/DASHBOARD ===
if ($action === 'home' || $action === '') {
    // Dashboard
    $pendingCount = 0;
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
        $userModel = new User();
        $requests = $userModel->getPendingRequests();
        $pendingCount = count($requests);
    }
    require __DIR__ . '/dashboard.php';
    exit;
}

// Par défaut
header('Location: /Quiz/public/index.php');
exit;
?>
