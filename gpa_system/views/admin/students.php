<?php
$pageTitle = 'الطلاب';
include __DIR__ . '/../layout/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0"><i class="bi bi-people me-2"></i>الطلاب</h2>
        <p class="text-muted mb-0">إدارة حسابات الطلاب</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#stdModal">
        <i class="bi bi-plus-lg me-1"></i>طالب جديد
    </button>
</div>

<div class="card-glass">
    <div class="table-responsive">
        <table class="table table-dark-custom mb-0">
            <thead>
                <tr><th>#</th><th>الاسم</th><th>البريد الإلكتروني</th><th>تاريخ الإنشاء</th><th>الإجراءات</th></tr>
            </thead>
            <tbody>
                <?php foreach ($students as $s): ?>
                <tr>
                    <td><?= $s['id'] ?></td>
                    <td class="fw-medium"><?= e($s['name']) ?></td>
                    <td class="text-muted"><?= e($s['email']) ?></td>
                    <td class="text-muted small"><?= date('Y-m-d', strtotime($s['created_at'])) ?></td>
                    <td class="d-flex gap-2">
                        <a href="?page=admin.enrollments&student_id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-info" title="إدارة التسجيلات">
                            <i class="bi bi-card-checklist"></i>
                        </a>
                        <button class="btn btn-sm btn-outline-warning"
                            onclick="editStd(<?= $s['id'] ?>,'<?= e($s['name']) ?>','<?= e($s['email']) ?>')">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form method="POST" action="?page=admin.delete_student"
                              onsubmit="return confirm('سيتم حذف جميع درجات وسجلات الطالب. هل أنت متأكد؟')">
                            <input type="hidden" name="id" value="<?= $s['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($students)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">لا يوجد طلاب مسجلون</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="stdModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="?page=admin.save_student">
        <div class="modal-content modal-dark">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="stdModalTitle">طالب جديد</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="stdId">
                <div class="mb-3"><label class="form-label">الاسم الكامل</label>
                    <input type="text" name="name" id="stdName" class="form-control form-dark" required></div>
                <div class="mb-3"><label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" id="stdEmail" class="form-control form-dark" required></div>
                <div class="mb-3"><label class="form-label">كلمة المرور</label>
                    <input type="password" name="password" id="stdPass" class="form-control form-dark"></div>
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
function editStd(id, name, email) {
    document.getElementById('stdId').value = id;
    document.getElementById('stdName').value = name;
    document.getElementById('stdEmail').value = email;
    document.getElementById('stdPass').value = '';
    document.getElementById('stdModalTitle').textContent = 'تعديل طالب';
    new bootstrap.Modal(document.getElementById('stdModal')).show();
}
</script>
<?php include __DIR__ . '/../layout/footer.php'; ?>
