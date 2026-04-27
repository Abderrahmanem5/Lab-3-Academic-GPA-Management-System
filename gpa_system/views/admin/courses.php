<?php
$pageTitle = 'المقاييس';
include __DIR__ . '/../layout/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0"><i class="bi bi-book me-2"></i>المقاييس</h2>
        <p class="text-muted mb-0">إدارة المقاييس وربطها بالفصول الدراسية</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#courseModal">
        <i class="bi bi-plus-lg me-1"></i>مقياس جديد
    </button>
</div>

<div class="card-glass">
    <div class="table-responsive">
        <table class="table table-dark-custom mb-0">
            <thead>
                <tr><th>#</th><th>اسم المقياس</th><th>الفصل</th><th>السنة</th><th>الرصيد</th><th>الإجراءات</th></tr>
            </thead>
            <tbody>
                <?php foreach ($courses as $c): ?>
                <tr>
                    <td><?= $c['id'] ?></td>
                    <td class="fw-medium"><?= e($c['name']) ?></td>
                    <td><?= e($c['semester_label']) ?></td>
                    <td><?= e($c['academic_year']) ?></td>
                    <td><span class="badge bg-info text-dark"><?= $c['credits'] ?></span></td>
                    <td class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-warning"
                            onclick="editCourse(<?= $c['id'] ?>, '<?= e($c['name']) ?>', <?= $c['credits'] ?>, <?= $c['semester_id'] ?>)">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form method="POST" action="?page=admin.delete_course" onsubmit="return confirm('هل أنت متأكد؟')">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($courses)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">لا توجد مقاييس</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="courseModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="?page=admin.save_course">
        <div class="modal-content modal-dark">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="courseModalTitle">مقياس جديد</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="courseId">
                <div class="mb-3">
                    <label class="form-label">اسم المقياس</label>
                    <input type="text" name="name" id="courseName" class="form-control form-dark" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">الرصيد (Credits)</label>
                    <input type="number" name="credits" id="courseCredits" class="form-control form-dark" required min="1" max="10">
                </div>
                <div class="mb-3">
                    <label class="form-label">الفصل الدراسي</label>
                    <select name="semester_id" id="courseSem" class="form-select form-dark" required>
                        <option value="">-- اختر الفصل --</option>
                        <?php foreach ($semesters as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= e($s['label']) ?> — <?= e($s['academic_year']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-primary">حفظ</button>
            </div>
        </div>
        </form>
    </div>
</div>

<script>
function editCourse(id, name, credits, semId) {
    document.getElementById('courseId').value = id;
    document.getElementById('courseName').value = name;
    document.getElementById('courseCredits').value = credits;
    document.getElementById('courseSem').value = semId;
    document.getElementById('courseModalTitle').textContent = 'تعديل مقياس';
    new bootstrap.Modal(document.getElementById('courseModal')).show();
}
</script>
<?php include __DIR__ . '/../layout/footer.php'; ?>
