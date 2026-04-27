<?php
// api/gpa.php

session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/Semester.php';
require_once __DIR__ . '/../models/Enrollment.php';
require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../models/Grade.php';
require_once __DIR__ . '/../models/GPA.php';

$action = $_GET['action'] ?? '';

if ($action === 'export') {
    requireRole('student');
    $studentId = (int)$_SESSION['user_id'];
    $rows = Grade::getAllWithDetailsByStudent($studentId);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="gpa_history.csv"');
    $out = fopen('php://output', 'w');
    // BOM for Arabic UTF-8 in Excel
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['الفصل', 'السنة الجامعية', 'المقياس', 'الرصيد', 'الدرجة', 'النقاط']);
    foreach ($rows as $row) {
        fputcsv($out, [
            $row['semester_label'],
            $row['academic_year'],
            $row['course_name'],
            $row['credits'],
            $row['grade'],
            $row['grade'] * $row['credits'],
        ]);
    }
    fclose($out);
    exit;
}

// Auth check before any output headers
requireRole('student');
header('Content-Type: application/json; charset=utf-8');
$studentId = (int)$_SESSION['user_id'];

switch ($action) {

    case 'current':
        $semester = Semester::getActive();
        if (!$semester) { echo json_encode(['error' => 'لا يوجد فصل دراسي نشط']); exit; }
        if (!Enrollment::exists($studentId, $semester['id'])) {
            echo json_encode(['error' => 'أنت غير مسجل في الفصل النشط']); exit;
        }
        $courses = Course::getBySemester($semester['id']);
        foreach ($courses as &$c) {
            $c['grade'] = Grade::get($studentId, $c['id'], $semester['id']);
            $c['grade_points'] = ($c['grade'] ?? 0) * $c['credits'];
        }
        $gpaRec = GPA::get($studentId, $semester['id']);
        echo json_encode(['semester' => $semester, 'courses' => $courses, 'gpa' => $gpaRec ? $gpaRec['gpa'] : null]);
        break;

    case 'history':
        $semesters = Enrollment::getSemestersByStudent($studentId);
        foreach ($semesters as &$sem) {
            $sem['courses'] = Course::getBySemester($sem['id']);
            foreach ($sem['courses'] as &$c) {
                $c['grade'] = Grade::get($studentId, $c['id'], $sem['id']);
                $c['grade_points'] = ($c['grade'] ?? 0) * $c['credits'];
            }
            $gpaRec = GPA::get($studentId, $sem['id']);
            $sem['gpa'] = $gpaRec ? $gpaRec['gpa'] : null;
        }
        echo json_encode($semesters);
        break;

    default:
        http_response_code(400);
        echo json_encode(['error' => 'Unknown action']);
}
