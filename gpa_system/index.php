<?php
// index.php - Front Controller

session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/controllers/ProfessorController.php';
require_once __DIR__ . '/controllers/StudentController.php';

$page = $_GET['page'] ?? 'login';

if ($page === 'login' || $page === 'logout') {
    $controller = new AuthController();
    if ($page === 'login') {
        $controller->login();
    } else {
        $controller->logout();
    }
} elseif (str_starts_with($page, 'admin.')) {
    requireRole('admin');
    $controller = new AdminController();
    $action = substr($page, 6); // remove 'admin.'
    match($action) {
        'dashboard'   => $controller->dashboard(),
        'semesters'   => $controller->semesters(),
        'save_semester'    => $controller->saveSemester(),
        'delete_semester'  => $controller->deleteSemester(),
        'toggle_semester'  => $controller->toggleSemester(),
        'courses'     => $controller->courses(),
        'save_course'      => $controller->saveCourse(),
        'delete_course'    => $controller->deleteCourse(),
        'professors'  => $controller->professors(),
        'save_professor'   => $controller->saveProfessor(),
        'delete_professor' => $controller->deleteProfessor(),
        'save_assignment'  => $controller->saveAssignment(),
        'delete_assignment'=> $controller->deleteAssignment(),
        'students'    => $controller->students(),
        'save_student'     => $controller->saveStudent(),
        'delete_student'   => $controller->deleteStudent(),
        'enrollments'      => $controller->enrollments(),
        'save_enrollments' => $controller->saveEnrollments(),
        default       => redirect('admin.dashboard'),
    };
} elseif (str_starts_with($page, 'professor.')) {
    requireRole('professor');
    $controller = new ProfessorController();
    $action = substr($page, 10);
    match($action) {
        'grades' => $controller->grades(),
        default  => redirect('professor.grades'),
    };
} elseif (str_starts_with($page, 'student.')) {
    requireRole('student');
    $controller = new StudentController();
    $action = substr($page, 8);
    match($action) {
        'dashboard' => $controller->dashboard(),
        'history'   => $controller->history(),
        default     => redirect('student.dashboard'),
    };
} else {
    redirect('login');
}
