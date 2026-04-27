<?php
// models/GPA.php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/Grade.php';

class GPA {
    public static function recompute(int $studentId, int $semId): void {
        $rows = Grade::getAllWithCredits($studentId, $semId);
        $totalPoints  = 0;
        $totalCredits = 0;
        foreach ($rows as $row) {
            $totalPoints  += $row['grade'] * $row['credits'];
            $totalCredits += $row['credits'];
        }
        if ($totalCredits > 0) {
            $gpa = round($totalPoints / $totalCredits, 2);
            self::upsert($studentId, $semId, $gpa);
        }
    }

    public static function upsert(int $studentId, int $semId, float $gpa): void {
        $pdo = getPDO();
        $stmt = $pdo->prepare(
            'INSERT INTO gpa_records (student_id, semester_id, gpa)
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE gpa = VALUES(gpa)'
        );
        $stmt->execute([$studentId, $semId, $gpa]);
    }

    public static function get(int $studentId, int $semId): ?array {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT * FROM gpa_records WHERE student_id = ? AND semester_id = ?');
        $stmt->execute([$studentId, $semId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function deleteByStudent(int $studentId): void {
        $pdo = getPDO();
        $stmt = $pdo->prepare('DELETE FROM gpa_records WHERE student_id = ?');
        $stmt->execute([$studentId]);
    }
}
