<?php
// config.php - Database connection and helpers

define('DB_HOST', 'localhost');
define('DB_NAME', 'gpa_system');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

function getPDO(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die(json_encode(['error' => 'Database connection failed']));
        }
    }
    return $pdo;
}

function requireRole(string $expected): void {
    if (!isset($_SESSION['role']) || !isset($_SESSION['last_activity'])) {
        session_destroy();
        header('Location: ?page=login');
        exit;
    }
    if (time() - $_SESSION['last_activity'] > 1800) {
        session_destroy();
        header('Location: ?page=login');
        exit;
    }
    if ($_SESSION['role'] !== $expected) {
        http_response_code(403);
        include __DIR__ . '/views/403.php';
        exit;
    }
    $_SESSION['last_activity'] = time();
}

function flash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function e(string $val): string {
    return htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
}

function redirect(string $page): void {
    header('Location: ?page=' . $page);
    exit;
}

function sanitize(string $val): string {
    return trim(strip_tags($val));
}
