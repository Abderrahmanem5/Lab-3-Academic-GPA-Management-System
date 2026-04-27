<?php
// views/layout/header.php
$flash = getFlash();
$roleName = match($_SESSION['role'] ?? '') {
    'admin'     => 'مدير النظام',
    'professor' => 'أستاذ',
    'student'   => 'طالب',
    default     => ''
};
$roleColor = match($_SESSION['role'] ?? '') {
    'admin'     => '#ef4444',
    'professor' => '#3b82f6',
    'student'   => '#10b981',
    default     => '#6b7280'
};
$homeLink = match($_SESSION['role'] ?? '') {
    'admin'     => '?page=admin.dashboard',
    'professor' => '?page=professor.grades',
    'student'   => '?page=student.dashboard',
    default     => '?page=login'
};
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'نظام إدارة المعدل التراكمي' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="public/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="<?= $homeLink ?>">
            <i class="bi bi-mortarboard-fill me-2"></i>نظام GPA
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                <li class="nav-item"><a class="nav-link" href="?page=admin.dashboard"><i class="bi bi-speedometer2 me-1"></i>لوحة التحكم</a></li>
                <li class="nav-item"><a class="nav-link" href="?page=admin.semesters"><i class="bi bi-calendar3 me-1"></i>الفصول</a></li>
                <li class="nav-item"><a class="nav-link" href="?page=admin.courses"><i class="bi bi-book me-1"></i>المقاييس</a></li>
                <li class="nav-item"><a class="nav-link" href="?page=admin.professors"><i class="bi bi-person-workspace me-1"></i>الأساتذة</a></li>
                <li class="nav-item"><a class="nav-link" href="?page=admin.students"><i class="bi bi-people me-1"></i>الطلاب</a></li>
                <li class="nav-item"><a class="nav-link" href="?page=admin.enrollments"><i class="bi bi-card-checklist me-1"></i>التسجيلات</a></li>
                <?php elseif (($_SESSION['role'] ?? '') === 'professor'): ?>
                <li class="nav-item"><a class="nav-link" href="?page=professor.grades"><i class="bi bi-pencil-square me-1"></i>إدخال الدرجات</a></li>
                <?php elseif (($_SESSION['role'] ?? '') === 'student'): ?>
                <li class="nav-item"><a class="nav-link" href="?page=student.dashboard"><i class="bi bi-house me-1"></i>الفصل الحالي</a></li>
                <li class="nav-item"><a class="nav-link" href="?page=student.history"><i class="bi bi-clock-history me-1"></i>السجل الكامل</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <span class="badge" style="background:<?= $roleColor ?>; font-size:.8rem; padding:.4rem .8rem">
                    <?= $roleName ?>
                </span>
                <span class="text-white-50"><?= e($_SESSION['name'] ?? '') ?></span>
                <a href="?page=logout" class="btn btn-sm btn-outline-light">
                    <i class="bi bi-box-arrow-right me-1"></i>خروج
                </a>
            </div>
        </div>
    </div>
</nav>
<div class="container-fluid px-4 py-4">
<?php if ($flash): ?>
<div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
    <i class="bi bi-<?= $flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'danger' ? 'exclamation-triangle' : 'info-circle') ?> me-2"></i>
    <?= e($flash['msg']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>
