<?php
// models/Course.php

require_once __DIR__ . '/../config.php';

class Course {
    public static function getAll(): array {
        $pdo = getPDO();
        return $pdo->query(
            'SELECT c.*, s.label AS semester_label, s.academic_year
             FROM courses c
             JOIN semesters s ON s.id = c.semester_id
             ORDER BY s.academic_year DESC, s.label, c.name'
        )->fetchAll();
    }

    public static function getById(int $id): ?array {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT * FROM courses WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function getBySemester(int $semId): array {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT * FROM courses WHERE semester_id = ? ORDER BY name');
        $stmt->execute([$semId]);
        return $stmt->fetchAll();
    }

    public static function create(string $name, int $credits, int $semId): void {
        $pdo = getPDO();
        $stmt = $pdo->prepare('INSERT INTO courses (name, credits, semester_id) VALUES (?, ?, ?)');
        $stmt->execute([$name, $credits, $semId]);
    }

    public static function update(int $id, string $name, int $credits, int $semId): void {
        $pdo = getPDO();
        $stmt = $pdo->prepare('UPDATE courses SET name = ?, credits = ?, semester_id = ? WHERE id = ?');
        $stmt->execute([$name, $credits, $semId, $id]);
    }

    public static function delete(int $id): void {
        $pdo = getPDO();
        $stmt = $pdo->prepare('DELETE FROM courses WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function countBySemester(int $semId): int {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM courses WHERE semester_id = ?');
        $stmt->execute([$semId]);
        return (int)$stmt->fetchColumn();
    }
}
