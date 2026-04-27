<?php
$pageTitle = 'الفصول الدراسية';
include __DIR__ . '/../layout/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0"><i class="bi bi-calendar3 me-2"></i>الفصول الدراسية</h2>
        <p class="text-muted mb-0">إدارة الفصول الدراسية والسنوات الجامعية</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#semModal">
        <i class="bi bi-plus-lg me-1"></i>فصل جديد
    </button>
</div>

<div class="card-glass">
    <div class="table-responsive">
        <table class="table table-dark-custom mb-0">
            <thead>
                <tr>
                    <th>#</th><th>الرمز</th><th>السنة الجامعية</th><th>الحالة</th><th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($semesters as $s): ?>
                <tr>
                    <td><?= $s['id'] ?></td>
                    <td><span class="fw-bold"><?= e($s['label']) ?></span></td>
                    <td><?= e($s['academic_year']) ?></td>
                    <td>
                        <?php if ($s['is_active']): ?>
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>نشط</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">غير نشط</span>
                        <?php endif; ?>
                    </td>
                    <td class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-warning"
                            onclick="editSem(<?= $s['id'] ?>, '<?= e($s['label']) ?>', '<?= e($s['academic_year']) ?>')">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <?php if (!$s['is_active']): ?>
                        <form method="POST" action="?page=admin.toggle_semester" class="d-inline">
                            <input type="hidden" name="id" value="<?= $s['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-success" title="تفعيل">
                                <i class="bi bi-toggle-on"></i>
                            </button>
                        </form>
                        <?php endif; ?>
                        <form method="POST" action="?page=admin.delete_semester" class="d-inline"
                              onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                            <input type="hidden" name="id" value="<?= $s['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($semesters)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">لا توجد فصول دراسية</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="semModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="?page=admin.save_semester">
        <div class="modal-content modal-dark">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="semModalTitle">فصل دراسي جديد</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="semId">
                <div class="mb-3">
                    <label class="form-label">الرمز (مثال: S1، S2)</label>
                    <input type="text" name="label" id="semLabel" class="form-control form-dark" required placeholder="S1">
                </div>
                <div class="mb-3">
                    <label class="form-label">السنة الجامعية (مثال: 2024/2025)</label>
                    <input type="text" name="academic_year" id="semYear" class="form-control form-dark" required placeholder="2024/2025">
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
function editSem(id, label, year) {
    document.getElementById('semId').value = id;
    document.getElementById('semLabel').value = label;
    document.getElementById('semYear').value = year;
    document.getElementById('semModalTitle').textContent = 'تعديل فصل دراسي';
    new bootstrap.Modal(document.getElementById('semModal')).show();
}
</script>
<?php include __DIR__ . '/../layout/footer.php'; ?>
