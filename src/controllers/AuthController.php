<?php
declare(strict_types=1);

// Session
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

// Imports
require_once __DIR__ . '/../lib/Database.php';
require_once __DIR__ . '/../models/user.php';

// Helper: génère un captcha arithmétique et stocke question + résultat
function generateCaptcha(): void
{
	$a = random_int(1, 9);
	$b = random_int(1, 9);
	$_SESSION['captcha_result']   = $a + $b;
	$_SESSION['captcha_question'] = $a . ' + ' . $b;
}

$db   = \App\Lib\Database::getPDO();
$user = new \App\Models\User($db);

$action  = $_GET['action'] ?? 'register';
$message = null;
$isError = false;

switch ($action) {
	case 'register':
		if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
			// Vérification Captcha au tout début
			$captchaInput = trim((string)($_POST['captcha'] ?? ''));
			$captchaRes   = (int)($_SESSION['captcha_result'] ?? 0);
			if ($captchaInput === '' || (int)$captchaInput !== $captchaRes) {
				echo "<script>alert('Calcul incorrect'); window.history.back();</script>";
				exit;
			}
			// Nettoie le captcha utilisé
			unset($_SESSION['captcha_result'], $_SESSION['captcha_question']);

			$pseudo   = trim((string)($_POST['pseudo'] ?? ''));
			$email    = trim((string)($_POST['email'] ?? ''));
			$password = (string)($_POST['password'] ?? '');

			$insertId = $user->register($pseudo, $email, $password, 'user');
			if ($insertId === false) {
				$message = 'Cet email est déjà utilisé.';
				$isError = true;
				generateCaptcha();
				require __DIR__ . '/../views/auth/register.php';
				exit;
			}

			header('Location: ' . basename(__FILE__) . '?action=login');
			exit;
		} else {
			generateCaptcha();
			require __DIR__ . '/../views/auth/register.php';
			exit;
		}

	case 'login':
		if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
			// Vérification Captcha au tout début
			$captchaInput = trim((string)($_POST['captcha'] ?? ''));
			$captchaRes   = (int)($_SESSION['captcha_result'] ?? 0);
			if ($captchaInput === '' || (int)$captchaInput !== $captchaRes) {
				echo "<script>alert('Calcul incorrect'); window.history.back();</script>";
				exit;
			}
			// Nettoie le captcha utilisé
			unset($_SESSION['captcha_result'], $_SESSION['captcha_question']);

			$email    = trim((string)($_POST['email'] ?? ''));
			$password = (string)($_POST['password'] ?? '');

			$auth = $user->login($email, $password);
			if ($auth) {
				$_SESSION['user'] = [
					'id'             => $auth['id'],
					'pseudo'         => $auth['pseudo'],
					'email'          => $auth['email'],
					'role'           => $auth['role'],
					'requested_role' => $auth['requested_role'] ?? 'none',
				];
				header('Location: ../../public/index.php');
				exit;
			} else {
				$message = 'Identifiants incorrects';
				$isError = true;
				generateCaptcha();
				require __DIR__ . '/../views/auth/login.php';
				exit;
			}
		} else {
			generateCaptcha();
			require __DIR__ . '/../views/auth/login.php';
			exit;
		}

	case 'logout':
		session_unset();
		session_destroy();
		header('Location: ' . basename(__FILE__) . '?action=login');
		exit;

	case 'admin_requests':
		// Afficher la page de gestion des demandes pour l'admin
		if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
			header('Location: ../../public/index.php');
			exit;
		}
		$pendingUsers = $user->getPendingRequests();
		require __DIR__ . '/../views/admin/requests.php';
		exit;

	case 'manage_request':
		// Accepter/Refuser une demande
		if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
			header('Location: ../../public/index.php');
			exit;
		}
		$userId   = (int)($_GET['id'] ?? 0);
		$decision = strtolower(trim((string)($_GET['decision'] ?? '')));
		if ($userId <= 0 || ($decision !== 'accept' && $decision !== 'reject')) {
			header('Location: ' . basename(__FILE__) . '?action=admin_requests');
			exit;
		}
		$user->processRequest($userId, $decision);
		// Revenir à la liste admin pour traiter à la chaîne
		header('Location: ' . basename(__FILE__) . '?action=admin_requests');
		exit;

	case 'ask_role_form':
		if (!isset($_SESSION['user'])) {
			header('Location: ../../public/index.php');
			exit;
		}
		require __DIR__ . '/../views/auth/ask_role.php';
		exit;

	case 'submit_role_request':
		if (!isset($_SESSION['user'])) {
			header('Location: ../../public/index.php');
			exit;
		}
		if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
			header('Location: ../../public/index.php');
			exit;
		}
		$roleRequested = trim((string)($_POST['role'] ?? ''));
		$reason        = trim((string)($_POST['reason'] ?? ''));
		if ($roleRequested !== 'ecole' && $roleRequested !== 'entreprise') {
			header('Location: ../../public/index.php');
			exit;
		}
		$user->requestRole((int)$_SESSION['user']['id'], $roleRequested, $reason);
		$_SESSION['user']['requested_role'] = $roleRequested;
		header('Location: ../../public/index.php');
		exit;

	case 'request_role':
		if (!isset($_SESSION['user'])) {
			header('Location: ../../public/index.php');
			exit;
		}
		$roleRequested = trim((string)($_GET['role'] ?? ''));
		if ($roleRequested !== 'ecole' && $roleRequested !== 'entreprise') {
			header('Location: ../../public/index.php');
			exit;
		}
		$user->requestRole((int)$_SESSION['user']['id'], $roleRequested);
		$_SESSION['user']['requested_role'] = $roleRequested;
		header('Location: ../../public/index.php');
		exit;

	case 'approve_role':
		if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
			header('Location: ../../public/index.php');
			exit;
		}
		$targetUserId = (int)($_GET['user_id'] ?? 0);
		$newRole      = trim((string)($_GET['role'] ?? ''));
		if ($targetUserId <= 0 || ($newRole !== 'ecole' && $newRole !== 'entreprise' && $newRole !== 'user' && $newRole !== 'admin')) {
			header('Location: ../../public/index.php');
			exit;
		}
		$user->updateRole($targetUserId, $newRole);
		header('Location: ../../public/index.php');
		exit;

	case 'reject_role':
		if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
			header('Location: ../../public/index.php');
			exit;
		}
		$targetUserId = (int)($_GET['user_id'] ?? 0);
		if ($targetUserId <= 0) {
			header('Location: ../../public/index.php');
			exit;
		}
		// Reset pending request to 'none', keep current role unchanged
		$user->requestRole($targetUserId, 'none');
		header('Location: ../../public/index.php');
		exit;

	default:
		header('Location: ' . basename(__FILE__) . '?action=register');
		exit;
}

?>
