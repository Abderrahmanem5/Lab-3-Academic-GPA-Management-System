<?php
// controllers/AuthController.php

require_once __DIR__ . '/../models/User.php';

class AuthController {
    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $user = User::findByEmail($email);
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id']       = $user['id'];
                $_SESSION['role']          = $user['role'];
                $_SESSION['name']          = $user['name'];
                $_SESSION['last_activity'] = time();
                match($user['role']) {
                    'admin'     => redirect('admin.dashboard'),
                    'professor' => redirect('professor.grades'),
                    'student'   => redirect('student.dashboard'),
                };
            } else {
                flash('danger', 'البريد الإلكتروني أو كلمة المرور غير صحيحة.');
                redirect('login');
            }
        } else {
            include __DIR__ . '/../views/login.php';
        }
    }

    public function logout(): void {
        session_destroy();
        redirect('login');
    }
}
