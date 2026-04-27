<?php
// api/grades.php

session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/Assignment.php';
require_once __DIR__ . '/../models/Enrollment.php';
require_once __DIR__ . '/../models/Grade.php';
require_once __DIR__ . '/../models/GPA.php';
require_once __DIR__ . '/../models/Course.php';

header('Content-Type: application/json; charset=utf-8');
requireRole('professor');

$action = $_REQUEST['action'] ?? '';
$profId = (int)$_SESSION['user_id'];

switch ($action) {

    case 'courses':
        $semId = (int)($_GET['semester_id'] ?? 0);
        $courses = Assignment::getByProfessorAndSemester($profId, $semId);
        echo json_encode($courses);
        break;

    case 'students':
        $semId    = (int)($_GET['semester_id'] ?? 0);
        $courseId = (int)($_GET['course_id'] ?? 0);
        if (!Assignment::exists($profId, $courseId, $semId)) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            exit;
        }
        $students = Enrollment::getStudentsBySemester($semId);
        foreach ($students as &$s) {
            $s['grade'] = Grade::get($s['id'], $courseId, $semId);
        }
        echo json_encode($students);
        break;

    case 'save':
        $semId    = (int)($_POST['semester_id'] ?? 0);
        $courseId = (int)($_POST['course_id'] ?? 0);
        $entries  = $_POST['grades'] ?? [];
        if (!Assignment::exists($profId, $courseId, $semId)) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            exit;
        }
        $validGrades = [0.0, 1.0, 2.0, 3.0, 4.0];
        $saved = 0;
        foreach ($entries as $entry) {
            $grade     = (float)$entry['grade'];
            $studentId = (int)$entry['student_id'];
            if (!in_array($grade, $validGrades)) continue;
            Grade::upsert($studentId, $courseId, $semId, $profId, $grade);
            GPA::recompute($studentId, $semId);
            $saved++;
        }
        echo json_encode(['success' => true, 'saved' => $saved]);
        break;

    default:
        http_response_code(400);
        echo json_encode(['error' => 'Unknown action']);
}
