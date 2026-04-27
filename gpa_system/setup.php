<?php
// setup.php - One-time database initializer
// Visit http://localhost:8000/setup.php to create all tables and the admin account

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gpa_system');

$steps = [];
$errors = [];

try {
    // Connect without selecting a DB first
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";charset=utf8mb4",
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $steps[] = '✅ Connected to MySQL successfully.';

    // Create DB
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $steps[] = '✅ Database <strong>' . DB_NAME . '</strong> created (or already exists).';

    $pdo->exec("USE `" . DB_NAME . "`");

    // Create tables
    $tables = [
        'users' => "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('admin','professor','student') NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB",

        'semesters' => "CREATE TABLE IF NOT EXISTS semesters (
            id INT AUTO_INCREMENT PRIMARY KEY,
            label VARCHAR(20) NOT NULL,
            academic_year VARCHAR(20) NOT NULL,
            is_active BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB",

        'courses' => "CREATE TABLE IF NOT EXISTS courses (
            id INT AUTO_INCREMENT PRIMARY KEY,
            semester_id INT NOT NULL,
            name VARCHAR(150) NOT NULL,
            credits INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (semester_id) REFERENCES semesters(id)
        ) ENGINE=InnoDB",

        'enrollments' => "CREATE TABLE IF NOT EXISTS enrollments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT NOT NULL,
            semester_id INT NOT NULL,
            enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_enroll (student_id, semester_id),
            FOREIGN KEY (student_id) REFERENCES users(id),
            FOREIGN KEY (semester_id) REFERENCES semesters(id)
        ) ENGINE=InnoDB",

        'assignments' => "CREATE TABLE IF NOT EXISTS assignments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            professor_id INT NOT NULL,
            course_id INT NOT NULL,
            semester_id INT NOT NULL,
            assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_assign (professor_id, course_id, semester_id),
            FOREIGN KEY (professor_id) REFERENCES users(id),
            FOREIGN KEY (course_id) REFERENCES courses(id),
            FOREIGN KEY (semester_id) REFERENCES semesters(id)
        ) ENGINE=InnoDB",

        'grades' => "CREATE TABLE IF NOT EXISTS grades (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT NOT NULL,
            course_id INT NOT NULL,
            semester_id INT NOT NULL,
            professor_id INT NOT NULL,
            grade DECIMAL(3,1) NOT NULL,
            entered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uq_grade (student_id, course_id, semester_id),
            FOREIGN KEY (student_id) REFERENCES users(id),
            FOREIGN KEY (course_id) REFERENCES courses(id),
            FOREIGN KEY (semester_id) REFERENCES semesters(id),
            FOREIGN KEY (professor_id) REFERENCES users(id)
        ) ENGINE=InnoDB",

        'gpa_records' => "CREATE TABLE IF NOT EXISTS gpa_records (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT NOT NULL,
            semester_id INT NOT NULL,
            gpa DECIMAL(4,2) NOT NULL,
            computed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uq_gpa (student_id, semester_id),
            FOREIGN KEY (student_id) REFERENCES users(id),
            FOREIGN KEY (semester_id) REFERENCES semesters(id)
        ) ENGINE=InnoDB",
    ];

    foreach ($tables as $name => $sql) {
        $pdo->exec($sql);
        $steps[] = "✅ Table <strong>{$name}</strong> ready.";
    }

    // Insert default admin (password = "password")
    $stmt = $pdo->prepare("INSERT IGNORE INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
    $hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'; // = "password"
    $stmt->execute(['Administrator', 'admin@university.edu', $hash]);
    $steps[] = '✅ Default admin account ready.';

} catch (PDOException $e) {
    $errors[] = '❌ Database error: ' . htmlspecialchars($e->getMessage());
    // Check if it's a connection error
    if (str_contains($e->getMessage(), 'Connection refused') || str_contains($e->getMessage(), 'No connection')) {
        $errors[] = '⚠️ MySQL is not running. Please start your MySQL/MariaDB service.';
    }
    if (str_contains($e->getMessage(), 'Access denied')) {
        $errors[] = '⚠️ Wrong MySQL credentials. Edit config.php and update DB_USER / DB_PASS.';
    }
}

$success = empty($errors);
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GPA System — Database Setup</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background:#0d1117; color:#e2e8f0; font-family:'Segoe UI',sans-serif; min-height:100vh; display:flex; align-items:center; justify-content:center; }
    .setup-card { background:#1c2230; border:1px solid rgba(255,255,255,.08); border-radius:1.2rem; padding:2rem; max-width:600px; width:100%; box-shadow:0 20px 60px rgba(0,0,0,.5); }
    .step-item { padding:.4rem .8rem; border-radius:.4rem; margin:.3rem 0; background:rgba(255,255,255,.04); font-size:.95rem; }
    .error-item { padding:.4rem .8rem; border-radius:.4rem; margin:.3rem 0; background:rgba(239,68,68,.1); border:1px solid rgba(239,68,68,.3); font-size:.95rem; color:#fca5a5; }
    h2 { color:#6366f1; }
    .btn-go { background:#6366f1; border:none; color:#fff; padding:.7rem 2rem; border-radius:.7rem; font-size:1.1rem; text-decoration:none; display:inline-block; margin-top:1rem; }
    .btn-go:hover { background:#4f46e5; color:#fff; }
    .credentials { background:rgba(99,102,241,.1); border:1px solid rgba(99,102,241,.3); border-radius:.6rem; padding:1rem; margin:1rem 0; font-family:monospace; }
</style>
</head>
<body>
<div class="setup-card">
    <div class="text-center mb-4">
        <div style="font-size:3rem">🎓</div>
        <h2 class="fw-bold mt-2">GPA System — Database Setup</h2>
    </div>

    <?php if (!empty($steps)): ?>
    <h6 class="text-muted mb-2">Setup Steps:</h6>
    <?php foreach ($steps as $s): ?>
        <div class="step-item"><?= $s ?></div>
    <?php endforeach; ?>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
    <h6 class="text-danger mt-3 mb-2">Errors:</h6>
    <?php foreach ($errors as $e): ?>
        <div class="error-item"><?= $e ?></div>
    <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($success): ?>
    <div class="credentials mt-3">
        <strong>Admin Login Credentials:</strong><br>
        📧 Email: <code>admin@university.edu</code><br>
        🔑 Password: <code>password</code>
    </div>
    <div class="text-center">
        <a href="/" class="btn-go">🚀 Launch the App</a>
    </div>
    <?php else: ?>
    <div class="mt-3 text-muted small">
        <strong>Troubleshooting:</strong>
        <ul class="mt-1">
            <li>Make sure MySQL/MariaDB is running</li>
            <li>Check your DB credentials in <code>config.php</code></li>
            <li>Default: host=localhost, user=root, password=(empty)</li>
        </ul>
    </div>
    <div class="text-center mt-2">
        <a href="/setup.php" class="btn-go" style="background:#374151">🔄 Try Again</a>
    </div>
    <?php endif; ?>
</div>
</body>
</html>
