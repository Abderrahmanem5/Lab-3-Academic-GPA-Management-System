<?php
// controllers/AdminController.php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Semester.php';
require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../models/Enrollment.php';
require_once __DIR__ . '/../models/Assignment.php';
require_once __DIR__ . '/../models/Grade.php';
require_once __DIR__ . '/../models/GPA.php';

class AdminController {

    // ─── Dashboard ───────────────────────────────────────────────────────────
    public function dashboard(): void {
        $data = [
            'students'   => User::countByRole('student'),
            'professors' => User::countByRole('professor'),
            'semesters'  => Semester::count(),
            'active'     => Semester::getActive(),
            'chartData'  => Semester::getAverageGPAPerSemester(),
        ];
        include __DIR__ . '/../views/admin/dashboard.php';
    }

    // ─── Semesters ────────────────────────────────────────────────────────────
    public function semesters(): void {
        $semesters = Semester::getAll();
        include __DIR__ . '/../views/admin/semesters.php';
    }

    public function saveSemester(): void {
        $label = sanitize($_POST['label'] ?? '');
        $year  = sanitize($_POST['academic_year'] ?? '');
        $id    = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        if (!$label || !$year) {
            flash('danger', 'يرجى ملء جميع الحقول.');
            redirect('admin.semesters'); 
        }
        $id ? Semester::update($id, $label, $year) : Semester::create($label, $year);
        flash('success', 'تم حفظ الفصل الدراسي بنجاح.');
        redirect('admin.semesters');
    }

    public function deleteSemester(): void {
        $id = (int)($_POST['id'] ?? 0);
        if (Course::countBySemester($id) > 0) {
            flash('danger', 'لا يمكن الحذف: يوجد مقاييس مرتبطة بهذا الفصل.');
            redirect('admin.semesters');
        }
        Semester::delete($id);
        flash('success', 'تم حذف الفصل الدراسي.');
        redirect('admin.semesters');
    }

    public function toggleSemester(): void {
        $id = (int)($_POST['id'] ?? 0);
        Semester::setAllInactive();
        Semester::setActive($id);
        flash('success', 'تم تفعيل الفصل الدراسي.');
        redirect('admin.semesters');
    }

    // ─── Courses ─────────────────────────────────────────────────────────────
    public function courses(): void {
        $courses   = Course::getAll();
        $semesters = Semester::getAll();
        include __DIR__ . '/../views/admin/courses.php';
    }

    public function saveCourse(): void {
        $name    = sanitize($_POST['name'] ?? '');
        $credits = (int)($_POST['credits'] ?? 0);
        $semId   = (int)($_POST['semester_id'] ?? 0);
        $id      = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        if ($credits <= 0) {
            flash('danger', 'عدد الأرصدة يجب أن يكون أكبر من صفر.');
            redirect('admin.courses');
        }
        $id ? Course::update($id, $name, $credits, $semId) : Course::create($name, $credits, $semId);
        flash('success', 'تم حفظ المقياس بنجاح.');
        redirect('admin.courses');
    }

    public function deleteCourse(): void {
        $id = (int)($_POST['id'] ?? 0);
        if (Grade::countByCourse($id) > 0) {
            flash('danger', 'لا يمكن الحذف: توجد درجات مرتبطة بهذا المقياس.');
            redirect('admin.courses');
        }
        Course::delete($id);
        flash('success', 'تم حذف المقياس.');
        redirect('admin.courses');
    }

    // ─── Professors ───────────────────────────────────────────────────────────
    public function professors(): void {
        $professors  = User::getAllByRole('professor');
        $semesters   = Semester::getAll();
        $courses     = Course::getAll();
        $assignments = Assignment::getAll();
        include __DIR__ . '/../views/admin/professors.php';
    }

    public function saveProfessor(): void {
        $name  = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';
        $id    = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        if (User::emailExists($email, $id)) {
            flash('danger', 'البريد الإلكتروني مستخدم مسبقاً.');
            redirect('admin.professors');
        }
        if ($id) {
            User::update($id, $name, $email);
            if (!empty($pass)) User::updatePassword($id, password_hash($pass, PASSWORD_BCRYPT));
        } else {
            if (empty($pass)) { flash('danger', 'كلمة المرور مطلوبة.'); redirect('admin.professors'); }
            User::create($name, $email, password_hash($pass, PASSWORD_BCRYPT), 'professor');
        }
        flash('success', 'تم حفظ حساب الأستاذ بنجاح.');
        redirect('admin.professors');
    }

    public function deleteProfessor(): void {
        $id = (int)($_POST['id'] ?? 0);
        User::delete($id);
        flash('success', 'تم حذف حساب الأستاذ.');
        redirect('admin.professors');
    }

    public function saveAssignment(): void {
        $profId   = (int)($_POST['professor_id'] ?? 0);
        $courseId = (int)($_POST['course_id'] ?? 0);
        $semId    = (int)($_POST['semester_id'] ?? 0);
        if (Assignment::courseAlreadyAssigned($courseId, $semId)) {
            flash('danger', 'هذا المقياس مُعيَّن لأستاذ آخر في هذا الفصل.');
            redirect('admin.professors');
        }
        Assignment::create($profId, $courseId, $semId);
        flash('success', 'تم تعيين المقياس للأستاذ.');
        redirect('admin.professors');
    }

    public function deleteAssignment(): void {
        $id = (int)($_POST['id'] ?? 0);
        Assignment::delete($id);
        flash('success', 'تم حذف التعيين.');
        redirect('admin.professors');
    }

    // ─── Students ─────────────────────────────────────────────────────────────
    public function students(): void {
        $students = User::getAllByRole('student');
        include __DIR__ . '/../views/admin/students.php';
    }

    public function saveStudent(): void {
        $name  = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';
        $id    = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        if (User::emailExists($email, $id)) {
            flash('danger', 'البريد الإلكتروني مستخدم مسبقاً.');
            redirect('admin.students');
        }
        if ($id) {
            User::update($id, $name, $email);
            if (!empty($pass)) User::updatePassword($id, password_hash($pass, PASSWORD_BCRYPT));
        } else {
            if (empty($pass)) { flash('danger', 'كلمة المرور مطلوبة.'); redirect('admin.students'); }
            User::create($name, $email, password_hash($pass, PASSWORD_BCRYPT), 'student');
        }
        flash('success', 'تم حفظ حساب الطالب بنجاح.');
        redirect('admin.students');
    }

    public function deleteStudent(): void {
        $id = (int)($_POST['id'] ?? 0);
        GPA::deleteByStudent($id);
        Grade::deleteByStudent($id);
        Enrollment::deleteByStudent($id);
        User::delete($id);
        flash('success', 'تم حذف حساب الطالب.');
        redirect('admin.students');
    }

    // ─── Enrollments ──────────────────────────────────────────────────────────
    public function enrollments(): void {
        $studentId = (int)($_GET['student_id'] ?? 0);
        $student   = $studentId ? User::findById($studentId) : null;
        $students  = User::getAllByRole('student');
        $semesters = Semester::getAll();
        $enrolled  = $studentId ? Enrollment::getSemesterIds($studentId) : [];
        include __DIR__ . '/../views/admin/enrollments.php';
    }

    public function saveEnrollments(): void {
        $studentId = (int)($_POST['student_id'] ?? 0);
        $newIds    = array_map('intval', $_POST['semester_ids'] ?? []);
        $currentIds = Enrollment::getSemesterIds($studentId);
        $toAdd    = array_diff($newIds, $currentIds);
        $toRemove = array_diff($currentIds, $newIds);
        $warnings = [];
        foreach ($toAdd as $semId) Enrollment::create($studentId, $semId);
        foreach ($toRemove as $semId) {
            if (Grade::countByStudentSemester($studentId, $semId) > 0) {
                $warnings[] = "تعذر إلغاء تسجيل الطالب في الفصل #{$semId} (توجد درجات).";
            } else {
                Enrollment::delete($studentId, $semId);
            }
        }
        $msg = 'تم حفظ التسجيلات.';
        if ($warnings) $msg .= ' تحذير: ' . implode(' ', $warnings);
        flash($warnings ? 'warning' : 'success', $msg);
        redirect('admin.enrollments&student_id=' . $studentId);
    }
}
