<?php
// models/Enrollment.php

require_once __DIR__ . '/../config.php';

class Enrollment {
    public static function getSemesterIds(int $studentId): array {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT semester_id FROM enrollments WHERE student_id = ?');
        $stmt->execute([$studentId]);
        return array_column($stmt->fetchAll(), 'semester_id');
    }

    public static function getSemestersByStudent(int $studentId): array {
        $pdo = getPDO();
        $stmt = $pdo->prepare(
            'SELECT s.* FROM semesters s
             JOIN enrollments e ON e.semester_id = s.id
             WHERE e.student_id = ?
             ORDER BY s.academic_year, s.label'
        );
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }

    public static function getStudentsBySemester(int $semId): array {
        $pdo = getPDO();
        $stmt = $pdo->prepare(
            'SELECT u.id, u.name, u.email FROM users u
             JOIN enrollments e ON e.student_id = u.id
             WHERE e.semester_id = ? AND u.role = "student"
             ORDER BY u.name'
        );
        $stmt->execute([$semId]);
        return $stmt->fetchAll();
    }

    public static function create(int $studentId, int $semId): void {
        $pdo = getPDO();
        $stmt = $pdo->prepare('INSERT IGNORE INTO enrollments (student_id, semester_id) VALUES (?, ?)');
        $stmt->execute([$studentId, $semId]);
    }

    public static function delete(int $studentId, int $semId): void {
        $pdo = getPDO();
        $stmt = $pdo->prepare('DELETE FROM enrollments WHERE student_id = ? AND semester_id = ?');
        $stmt->execute([$studentId, $semId]);
    }

    public static function deleteByStudent(int $studentId): void {
        $pdo = getPDO();
        $stmt = $pdo->prepare('DELETE FROM enrollments WHERE student_id = ?');
        $stmt->execute([$studentId]);
    }

    public static function exists(int $studentId, int $semId): bool {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT id FROM enrollments WHERE student_id = ? AND semester_id = ?');
        $stmt->execute([$studentId, $semId]);
        return $stmt->fetch() !== false;
    }
}
