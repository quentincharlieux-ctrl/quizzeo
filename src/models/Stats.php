<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class Stats
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Retourne les statistiques d'un quiz structuré par questions.
     * - Récupère toutes les questions du quiz
     * - Compte le total des réponses par question
     * - Pour les QCM, compte les votes par choix et calcule les pourcentages
     *
     * Structure retournée:
     * [
     *   'quiz_id' => int,
     *   'questions' => [
     *      [
     *        'id' => int,
     *        'text' => string,
     *        'type' => 'qcm'|'libre',
     *        'total_answers' => int,
     *        'choices' => [
     *            ['id'=>int,'text'=>string,'votes'=>int,'percent'=>float], ...
     *        ]
     *      ], ...
     *   ]
     * ]
     */
    public function getQuizResults($quizId): array
    {
        $quizId = (int) $quizId;

        // 1) Récupérer les questions (supporte question_text|text)
        $qStmt = $this->pdo->prepare(
            'SELECT id, question_text, `text`, type FROM questions WHERE quiz_id = :qid ORDER BY id ASC'
        );
        $qStmt->execute([':qid' => $quizId]);
        $questions = $qStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $results = [
            'quiz_id' => $quizId,
            'questions' => [],
        ];

        if (!$questions) {
            return $results;
        }

        // Prepared statements reused per question
        $countTotalStmt = $this->pdo->prepare(
            'SELECT COUNT(*) AS total FROM user_answers WHERE quiz_id = :qid AND question_id = :question_id'
        );
        $choicesStmt = $this->pdo->prepare(
            'SELECT id, choice_text, `text` FROM choices WHERE question_id = :question_id ORDER BY id ASC'
        );
        $votesStmt = $this->pdo->prepare(
            'SELECT choice_id, COUNT(*) AS votes
             FROM user_answers
             WHERE quiz_id = :qid AND question_id = :question_id AND choice_id IS NOT NULL
             GROUP BY choice_id'
        );

        foreach ($questions as $q) {
            $questionId = (int) $q['id'];
            $qText = isset($q['question_text']) && $q['question_text'] !== null && $q['question_text'] !== ''
                ? (string)$q['question_text']
                : (string)($q['text'] ?? '');
            $qType = (string)($q['type'] ?? 'libre');

            // Total réponses
            $countTotalStmt->execute([
                ':qid' => $quizId,
                ':question_id' => $questionId,
            ]);
            $totalRow = $countTotalStmt->fetch(PDO::FETCH_ASSOC);
            $total = (int)($totalRow['total'] ?? 0);

            $entry = [
                'id' => $questionId,
                'text' => $qText,
                'type' => $qType,
                'total_answers' => $total,
            ];

            if ($qType === 'qcm') {
                // Récupérer tous les choix
                $choicesStmt->execute([':question_id' => $questionId]);
                $choicesRows = $choicesStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

                // Votes par choice_id
                $votesStmt->execute([
                    ':qid' => $quizId,
                    ':question_id' => $questionId,
                ]);
                $votesRows = $votesStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
                $votesMap = [];
                foreach ($votesRows as $vr) {
                    $votesMap[(int)$vr['choice_id']] = (int)$vr['votes'];
                }

                $choicesOut = [];
                foreach ($choicesRows as $c) {
                    $cid = (int)$c['id'];
                    $cText = isset($c['choice_text']) && $c['choice_text'] !== null && $c['choice_text'] !== ''
                        ? (string)$c['choice_text']
                        : (string)($c['text'] ?? '');
                    $votes = (int)($votesMap[$cid] ?? 0);
                    $percent = $total > 0 ? round(($votes / $total) * 100, 2) : 0.0;
                    $choicesOut[] = [
                        'id' => $cid,
                        'text' => $cText,
                        'votes' => $votes,
                        'percent' => $percent,
                    ];
                }

                $entry['choices'] = $choicesOut;
            }

            $results['questions'][] = $entry;
        }

        return $results;
    }
}

?>
