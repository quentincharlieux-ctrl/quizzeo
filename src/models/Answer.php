<?php
declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

class Answer
{
	private PDO $pdo;

	public function __construct(PDO $pdo)
	{
		$this->pdo = $pdo;
	}

	/**
	 * Sauvegarde les réponses d'un utilisateur pour un quiz, en une seule transaction.
	 *
	 * @param int|string $userId
	 * @param string     $userRole
	 * @param int|string $quizId
	 * @param array      $answersData  Tableau associatif: question_id => réponse
	 *                                 - Si la réponse est un ID (numérique), on insère en tant que choice_id
	 *                                 - Si la réponse est une chaîne, on insère en tant que text_answer
	 */
	public function saveUserAnswers($userId, $userRole, $quizId, array $answersData): bool
	{
		try {
			$this->pdo->beginTransaction();

			$stmt = $this->pdo->prepare(
				'INSERT INTO user_answers (user_id, user_role, quiz_id, question_id, choice_id, text_answer)
				 VALUES (:uid, :urole, :qid, :question_id, :choice_id, :text_answer)'
			);

			foreach ($answersData as $questionId => $answer) {
				$questionId = (int) $questionId;

				$choiceId = null;
				$textAnswer = null;

				if (is_array($answer)) {
					if (isset($answer['choice_id']) && is_numeric($answer['choice_id'])) {
						$choiceId = (int) $answer['choice_id'];
					} elseif (isset($answer['text'])) {
						$textAnswer = (string) $answer['text'];
					}
				} elseif (is_numeric($answer)) {
					$choiceId = (int) $answer;
				} else {
					$textAnswer = (string) $answer;
				}

				$stmt->execute([
					':uid'         => (int) $userId,
					':urole'       => (string) $userRole,
					':qid'         => (int) $quizId,
					':question_id' => $questionId,
					':choice_id'   => $choiceId,
					':text_answer' => $textAnswer,
				]);
			}

			$this->pdo->commit();
			return true;
		} catch (PDOException $e) {
			$this->pdo->rollBack();
			return false;
		} catch (\Throwable $e) {
			$this->pdo->rollBack();
			return false;
		}
	}

	/**
	 * Sauvegarde une réponse unique (choix) pour une question donnée.
	 * Insère dans la table user_answers avec les clés de base.
	 *
	 * @param int|string $userId
	 * @param int|string $quizId
	 * @param int|string $questionId
	 * @param int|string|null $choiceId
	 * @return bool
	 */
	public function save($userId, $quizId, $questionId, $choiceId): bool
	{
		try {
			$stmt = $this->pdo->prepare(
				'INSERT INTO user_answers (user_id, quiz_id, question_id, choice_id) VALUES (:uid, :qid, :question_id, :choice_id)'
			);
			$stmt->execute([
				':uid'         => (int)$userId,
				':qid'         => (int)$quizId,
				':question_id' => (int)$questionId,
				':choice_id'   => $choiceId !== null ? (int)$choiceId : null,
			]);
			return true;
		} catch (PDOException $e) {
			return false;
		}
	}

	/**
	 * Vérifie si un utilisateur a déjà répondu à un quiz donné.
	 */
	public function hasUserAnswered($userId, $quizId): bool
	{
		$stmt = $this->pdo->prepare(
			'SELECT COUNT(*) AS cnt FROM user_answers WHERE user_id = :uid AND quiz_id = :qid'
		);
		$stmt->execute([
			':uid' => (int)$userId,
			':qid' => (int)$quizId,
		]);
		$row = $stmt->fetch(PDO::FETCH_ASSOC);
		return ((int)($row['cnt'] ?? 0)) > 0;
	}
}

?>
