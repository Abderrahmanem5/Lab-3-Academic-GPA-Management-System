<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول — نظام GPA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="public/css/style.css" rel="stylesheet">
    <style>
        body { background: var(--bg-dark); display:flex; align-items:center; justify-content:center; min-height:100vh; }
        .login-card { background:var(--card-bg); border:1px solid var(--border); border-radius:1.2rem; padding:2.5rem; width:100%; max-width:420px; box-shadow: 0 20px 60px rgba(0,0,0,.4); }
        .login-logo { font-size:3rem; color:var(--accent); margin-bottom:.5rem; }
        .form-control { background: var(--input-bg); border-color: var(--border); color:var(--text); }
        .form-control:focus { background:var(--input-bg); color:var(--text); border-color:var(--accent); box-shadow:0 0 0 .2rem rgba(99,102,241,.25); }
        .form-label { color: var(--text-muted); }
    </style>
</head>
<body>
<?php $flash = getFlash(); ?>
<div class="login-card text-center">
    <div class="login-logo"><i class="bi bi-mortarboard-fill"></i></div>
    <h4 class="fw-bold mb-1" style="color:var(--text)">نظام إدارة المعدل التراكمي</h4>
    <p class="mb-4" style="color:var(--text-muted); font-size:.9rem">Academic GPA Management System</p>

    <?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?> text-start">
        <?= e($flash['msg']) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="?page=login">
        <div class="mb-3 text-start">
            <label class="form-label fw-medium">البريد الإلكتروني</label>
            <div class="input-group">
                <span class="input-group-text" style="background:var(--input-bg);border-color:var(--border);color:var(--text-muted)"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" class="form-control" placeholder="example@university.edu" required>
            </div>
        </div>
        <div class="mb-4 text-start">
            <label class="form-label fw-medium">كلمة المرور</label>
            <div class="input-group">
                <span class="input-group-text" style="background:var(--input-bg);border-color:var(--border);color:var(--text-muted)"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
            <i class="bi bi-box-arrow-in-right me-2"></i>دخول
        </button>
    </form>
    <p class="mt-3 mb-0" style="color:var(--text-muted);font-size:.8rem">
        نظام أكاديمي للطلاب والأساتذة والإدارة
    </p>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
