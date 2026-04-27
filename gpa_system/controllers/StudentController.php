<?php
// controllers/StudentController.php

require_once __DIR__ . '/../models/Semester.php';
require_once __DIR__ . '/../models/Enrollment.php';

class StudentController {
    public function dashboard(): void {
        include __DIR__ . '/../views/student/dashboard.php';
    }

    public function history(): void {
        include __DIR__ . '/../views/student/history.php';
    }
}
