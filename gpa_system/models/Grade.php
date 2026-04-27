<?php
// models/Grade.php

require_once __DIR__ . '/../config.php';

class Grade {
    public static function get(int $studentId, int $courseId, int $semId): ?float {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT grade FROM grades WHERE student_id = ? AND course_id = ? AND semester_id = ?');
        $stmt->execute([$studentId, $courseId, $semId]);
        $row = $stmt->fetch();
        return $row ? (float)$row['grade'] : null;
    }

    public static function upsert(int $studentId, int $courseId, int $semId, int $profId, float $grade): void {
        $pdo = getPDO();
        $stmt = $pdo->prepare(
            'INSERT INTO grades (student_id, course_id, semester_id, professor_id, grade)
             VALUES (?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE grade = VALUES(grade), professor_id = VALUES(professor_id)'
        );
        $stmt->execute([$studentId, $courseId, $semId, $profId, $grade]);
    }

    public static function getAllWithCredits(int $studentId, int $semId): array {
        $pdo = getPDO();
        $stmt = $pdo->prepare(
            'SELECT g.grade, c.credits FROM grades g
             JOIN courses c ON c.id = g.course_id
             WHERE g.student_id = ? AND g.semester_id = ?'
        );
        $stmt->execute([$studentId, $semId]);
        return $stmt->fetchAll();
    }

    public static function countByCourse(int $courseId): int {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM grades WHERE course_id = ?');
        $stmt->execute([$courseId]);
        return (int)$stmt->fetchColumn();
    }

    public static function countByStudentSemester(int $studentId, int $semId): int {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM grades WHERE student_id = ? AND semester_id = ?');
        $stmt->execute([$studentId, $semId]);
        return (int)$stmt->fetchColumn();
    }

    public static function deleteByStudent(int $studentId): void {
        $pdo = getPDO();
        $stmt = $pdo->prepare('DELETE FROM grades WHERE student_id = ?');
        $stmt->execute([$studentId]);
    }

    public static function getAllWithDetailsByStudent(int $studentId): array {
        $pdo = getPDO();
        $stmt = $pdo->prepare(
            'SELECT s.label AS semester_label, s.academic_year,
                    c.name AS course_name, c.credits, g.grade
             FROM grades g
             JOIN courses c ON c.id = g.course_id
             JOIN semesters s ON s.id = g.semester_id
             WHERE g.student_id = ?
             ORDER BY s.academic_year, s.label, c.name'
        );
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }
}
