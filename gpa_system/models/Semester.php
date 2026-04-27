<?php
// models/Semester.php

require_once __DIR__ . '/../config.php';

class Semester {
    public static function getAll(): array {
        $pdo = getPDO();
        return $pdo->query('SELECT * FROM semesters ORDER BY academic_year DESC, label ASC')->fetchAll();
    }

    public static function getById(int $id): ?array {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT * FROM semesters WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function getActive(): ?array {
        $pdo = getPDO();
        $stmt = $pdo->query('SELECT * FROM semesters WHERE is_active = 1 LIMIT 1');
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $label, string $year): void {
        $pdo = getPDO();
        $stmt = $pdo->prepare('INSERT INTO semesters (label, academic_year) VALUES (?, ?)');
        $stmt->execute([$label, $year]);
    }

    public static function update(int $id, string $label, string $year): void {
        $pdo = getPDO();
        $stmt = $pdo->prepare('UPDATE semesters SET label = ?, academic_year = ? WHERE id = ?');
        $stmt->execute([$label, $year, $id]);
    }

    public static function delete(int $id): void {
        $pdo = getPDO();
        $stmt = $pdo->prepare('DELETE FROM semesters WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function setAllInactive(): void {
        getPDO()->query('UPDATE semesters SET is_active = 0');
    }

    public static function setActive(int $id): void {
        $pdo = getPDO();
        $stmt = $pdo->prepare('UPDATE semesters SET is_active = 1 WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function count(): int {
        return (int)getPDO()->query('SELECT COUNT(*) FROM semesters')->fetchColumn();
    }

    public static function getAverageGPAPerSemester(): array {
        $pdo = getPDO();
        $stmt = $pdo->query(
            'SELECT s.label, s.academic_year, ROUND(AVG(g.gpa), 2) as avg_gpa
             FROM gpa_records g
             JOIN semesters s ON s.id = g.semester_id
             GROUP BY g.semester_id
             ORDER BY s.academic_year, s.label'
        );
        return $stmt->fetchAll();
    }
}
