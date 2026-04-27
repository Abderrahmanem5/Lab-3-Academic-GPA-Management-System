<?php
// models/Assignment.php

require_once __DIR__ . '/../config.php';

class Assignment {
    public static function getAll(): array {
        $pdo = getPDO();
        return $pdo->query(
            'SELECT a.*, u.name AS professor_name, c.name AS course_name,
                    s.label AS semester_label, s.academic_year
             FROM assignments a
             JOIN users u ON u.id = a.professor_id
             JOIN courses c ON c.id = a.course_id
             JOIN semesters s ON s.id = a.semester_id
             ORDER BY s.academic_year DESC, s.label, c.name'
        )->fetchAll();
    }

    public static function getByProfessorAndSemester(int $profId, int $semId): array {
        $pdo = getPDO();
        $stmt = $pdo->prepare(
            'SELECT c.id, c.name, c.credits FROM assignments a
             JOIN courses c ON c.id = a.course_id
             WHERE a.professor_id = ? AND a.semester_id = ?
             ORDER BY c.name'
        );
        $stmt->execute([$profId, $semId]);
        return $stmt->fetchAll();
    }

    public static function getSemestersByProfessor(int $profId): array {
        $pdo = getPDO();
        $stmt = $pdo->prepare(
            'SELECT DISTINCT s.* FROM semesters s
             JOIN assignments a ON a.semester_id = s.id
             WHERE a.professor_id = ?
             ORDER BY s.academic_year DESC, s.label'
        );
        $stmt->execute([$profId]);
        return $stmt->fetchAll();
    }

    public static function courseAlreadyAssigned(int $courseId, int $semId): bool {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT id FROM assignments WHERE course_id = ? AND semester_id = ?');
        $stmt->execute([$courseId, $semId]);
        return $stmt->fetch() !== false;
    }

    public static function exists(int $profId, int $courseId, int $semId): bool {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT id FROM assignments WHERE professor_id = ? AND course_id = ? AND semester_id = ?');
        $stmt->execute([$profId, $courseId, $semId]);
        return $stmt->fetch() !== false;
    }

    public static function create(int $profId, int $courseId, int $semId): void {
        $pdo = getPDO();
        $stmt = $pdo->prepare('INSERT INTO assignments (professor_id, course_id, semester_id) VALUES (?, ?, ?)');
        $stmt->execute([$profId, $courseId, $semId]);
    }

    public static function delete(int $id): void {
        $pdo = getPDO();
        $stmt = $pdo->prepare('DELETE FROM assignments WHERE id = ?');
        $stmt->execute([$id]);
    }
}
