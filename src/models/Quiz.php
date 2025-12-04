<?php
declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

class Quiz
{
	private PDO $pdo;

	public function __construct(PDO $pdo)
	{
		$this->pdo = $pdo;
	}

	/**
	 * Retourne tous les quizzes triés par date de création (DESC).
	 */
	public function getAll(): array
	{
		$stmt = $this->pdo->prepare('SELECT * FROM quizzes ORDER BY created_at DESC');
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
	}

	/**
	 * Crée un quiz simple.
	 */
	public function create($title, $type, $creatorId): bool
	{
		try {
			$stmt = $this->pdo->prepare(
				'INSERT INTO quizzes (titre, type, createur_id, created_at) VALUES (:titre, :type, :cid, NOW())'
			);
			$stmt->execute([
				':titre' => (string)$title,
				':type'  => (string)$type,
				':cid'   => (int)$creatorId,
			]);
			return true;
		} catch (PDOException $e) {
			return false;
		}
	}

	/**
	 * Ajoute une question (utilise la colonne question_text).
	 */
	public function addQuestion($quizId, $text): bool
	{
		try {
			$stmt = $this->pdo->prepare(
				'INSERT INTO questions (quiz_id, question_text) VALUES (:qid, :text)'
			);
			$stmt->execute([
				':qid'  => (int)$quizId,
				':text' => (string)$text,
			]);
			return true;
		} catch (PDOException $e) {
			return false;
		}
	}

	/**
	 * Ajoute un choix (utilise la colonne choice_text).
	 */
	public function addChoice($questionId, $text): bool
	{
		try {
			$stmt = $this->pdo->prepare(
				'INSERT INTO choices (question_id, choice_text) VALUES (:qid, :text)'
			);
			$stmt->execute([
				':qid'  => (int)$questionId,
				':text' => (string)$text,
			]);
			return true;
		} catch (PDOException $e) {
			return false;
		}
	}

	/**
	 * Récupère un quiz avec ses questions et leurs choix.
	 * Standardise les clés question_text et choice_text pour éviter les Undefined index.
	 */
	public function getQuizWithQuestions($id): array
	{
		$id = (int)$id;

		// Quiz
		$qStmt = $this->pdo->prepare('SELECT * FROM quizzes WHERE id = :id LIMIT 1');
		$qStmt->execute([':id' => $id]);
		$quiz = $qStmt->fetch(PDO::FETCH_ASSOC);
		if (!$quiz) {
			return [];
		}

		// Questions
		$qsStmt = $this->pdo->prepare('SELECT * FROM questions WHERE quiz_id = :id ORDER BY id ASC');
		$qsStmt->execute([':id' => $id]);
		$questions = $qsStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

		// Choices prepared stmt
		$cStmt = $this->pdo->prepare('SELECT * FROM choices WHERE question_id = :qid ORDER BY id ASC');

		foreach ($questions as &$q) {
			// Standardiser question_text
			$q['question_text'] = $q['question_text'] ?? ($q['text'] ?? 'Question inconnue');

			// Récupérer les choix
			$cStmt->execute([':qid' => (int)$q['id']]);
			$choices = $cStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

			// Standardiser choice_text
			foreach ($choices as &$c) {
				$c['choice_text'] = $c['choice_text'] ?? ($c['text'] ?? '');
			}
			unset($c);

			$q['choices'] = $choices;
		}
		unset($q);

		return [
			'quiz' => $quiz,
			'questions' => $questions,
		];
	}

	/**
	 * Statistiques: total réponses par question et votes/percent par choix.
	 * Utilise les clés standardisées question_text et choice_text.
	 */
	public function getStats($quizId): array
	{
		$quizId = (int)$quizId;
		$full = $this->getQuizWithQuestions($quizId);
		if (empty($full)) {
			return [];
		}

		$stats = [
			'quiz' => [
				'id' => (int)($full['quiz']['id'] ?? $quizId),
				'titre' => (string)($full['quiz']['titre'] ?? ($full['quiz']['title'] ?? '')),
			],
			'questions' => [],
		];

		$totalStmt = $this->pdo->prepare('SELECT COUNT(*) AS cnt FROM user_answers WHERE question_id = :qid');
		$choiceStmt = $this->pdo->prepare('SELECT COUNT(*) AS cnt FROM user_answers WHERE question_id = :qid AND choice_id = :cid');

		foreach ($full['questions'] as $q) {
			$qid = (int)$q['id'];
			$totalStmt->execute([':qid' => $qid]);
			$totalRow = $totalStmt->fetch(PDO::FETCH_ASSOC);
			$total = (int)($totalRow['cnt'] ?? 0);

			$entry = [
				'id' => $qid,
				'text' => (string)($q['question_text'] ?? 'Question inconnue'),
				'total' => $total,
				'choices' => [],
			];

			foreach ((array)($q['choices'] ?? []) as $c) {
				$cid = (int)($c['id'] ?? 0);
				$choiceStmt->execute([':qid' => $qid, ':cid' => $cid]);
				$cRow = $choiceStmt->fetch(PDO::FETCH_ASSOC);
				$votes = (int)($cRow['cnt'] ?? 0);
				$percent = $total > 0 ? round(($votes / $total) * 100, 2) : 0.0;

				$entry['choices'][] = [
					'id' => $cid,
					'text' => (string)($c['choice_text'] ?? ''),
					'votes' => $votes,
					'percent' => $percent,
				];
			}

			$stats['questions'][] = $entry;
		}

		return $stats;
	}
}

?>
