<?php
$pageTitle = 'التسجيلات';
include __DIR__ . '/../layout/header.php';
?>
<div class="mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-card-checklist me-2"></i>إدارة التسجيلات</h2>
    <p class="text-muted mb-0">تسجيل الطلاب في الفصول الدراسية</p>
</div>

<!-- Student selector -->
<div class="card-glass mb-4">
    <form method="GET" action="" class="row g-3 align-items-end">
        <input type="hidden" name="page" value="admin.enrollments">
        <div class="col-md-8">
            <label class="form-label fw-medium">اختر الطالب</label>
            <select name="student_id" class="form-select form-dark" required>
                <option value="">-- اختر طالباً --</option>
                <?php foreach ($students as $s): ?>
                <option value="<?= $s['id'] ?>" <?= $student && $student['id'] == $s['id'] ? 'selected' : '' ?>>
                    <?= e($s['name']) ?> (<?= e($s['email']) ?>)
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-search me-1"></i>عرض التسجيلات
            </button>
        </div>
    </form>
</div>

<?php if ($student): ?>
<div class="card-glass">
    <h5 class="fw-bold mb-1">
        <i class="bi bi-person-circle me-2 text-accent"></i><?= e($student['name']) ?>
    </h5>
    <p class="text-muted small mb-3"><?= e($student['email']) ?></p>

    <form method="POST" action="?page=admin.save_enrollments">
        <input type="hidden" name="student_id" value="<?= $student['id'] ?>">
        <div class="row g-2 mb-3">
            <?php foreach ($semesters as $sem): ?>
            <div class="col-md-4">
                <div class="semester-check <?= in_array($sem['id'], $enrolled) ? 'checked' : '' ?>">
                    <input type="checkbox" name="semester_ids[]" value="<?= $sem['id'] ?>"
                           id="sem_<?= $sem['id'] ?>"
                           <?= in_array($sem['id'], $enrolled) ? 'checked' : '' ?>
                           class="form-check-input me-2">
                    <label for="sem_<?= $sem['id'] ?>" class="fw-medium mb-0" style="cursor:pointer">
                        <?= e($sem['label']) ?> — <?= e($sem['academic_year']) ?>
                        <?php if ($sem['is_active']): ?>
                        <span class="badge bg-success ms-1" style="font-size:.65rem">نشط</span>
                        <?php endif; ?>
                    </label>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <button type="submit" class="btn btn-success">
            <i class="bi bi-save me-1"></i>حفظ التسجيلات
        </button>
    </form>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>
