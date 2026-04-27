<?php
$pageTitle = 'الأساتذة';
include __DIR__ . '/../layout/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0"><i class="bi bi-person-workspace me-2"></i>الأساتذة</h2>
        <p class="text-muted mb-0">إدارة حسابات الأساتذة وتعيين المقاييس</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#profModal">
        <i class="bi bi-plus-lg me-1"></i>أستاذ جديد
    </button>
</div>

<div class="row g-4">
    <!-- Professors list -->
    <div class="col-lg-7">
        <div class="card-glass">
            <h6 class="fw-bold mb-3 px-1"><i class="bi bi-list-ul me-2 text-accent"></i>قائمة الأساتذة</h6>
            <div class="table-responsive">
                <table class="table table-dark-custom mb-0">
                    <thead><tr><th>الاسم</th><th>البريد</th><th>الإجراءات</th></tr></thead>
                    <tbody>
                        <?php foreach ($professors as $p): ?>
                        <tr>
                            <td class="fw-medium"><?= e($p['name']) ?></td>
                            <td class="text-muted small"><?= e($p['email']) ?></td>
                            <td class="d-flex gap-2">
                                <button class="btn btn-sm btn-outline-warning"
                                    onclick="editProf(<?= $p['id'] ?>,'<?= e($p['name']) ?>','<?= e($p['email']) ?>')">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" action="?page=admin.delete_professor" onsubmit="return confirm('هل أنت متأكد؟')">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($professors)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">لا يوجد أساتذة</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Assignments -->
    <div class="col-lg-5">
        <div class="card-glass mb-4">
            <h6 class="fw-bold mb-3 px-1"><i class="bi bi-link-45deg me-2 text-accent"></i>تعيين مقياس لأستاذ</h6>
            <form method="POST" action="?page=admin.save_assignment">
                <div class="mb-2">
                    <select name="professor_id" class="form-select form-dark form-select-sm" required>
                        <option value="">-- الأستاذ --</option>
                        <?php foreach ($professors as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= e($p['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <select name="semester_id" class="form-select form-dark form-select-sm" required>
                        <option value="">-- الفصل --</option>
                        <?php foreach ($semesters as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= e($s['label']) ?> — <?= e($s['academic_year']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <select name="course_id" class="form-select form-dark form-select-sm" required>
                        <option value="">-- المقياس --</option>
                        <?php foreach ($courses as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= e($c['name']) ?> (<?= e($c['semester_label']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-check-lg me-1"></i>تعيين
                </button>
            </form>
        </div>

        <div class="card-glass">
            <h6 class="fw-bold mb-3 px-1"><i class="bi bi-table me-2 text-accent"></i>التعيينات الحالية</h6>
            <div style="max-height:300px;overflow-y:auto">
            <?php foreach ($assignments as $a): ?>
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="border-color:rgba(255,255,255,.07)!important">
                <div>
                    <div class="fw-medium small"><?= e($a['course_name']) ?></div>
                    <div class="text-muted" style="font-size:.75rem"><?= e($a['professor_name']) ?> · <?= e($a['semester_label']) ?></div>
                </div>
                <form method="POST" action="?page=admin.delete_assignment">
                    <input type="hidden" name="id" value="<?= $a['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-1"><i class="bi bi-x-lg"></i></button>
                </form>
            </div>
            <?php endforeach; ?>
            <?php if (empty($assignments)): ?>
            <p class="text-muted text-center small py-2">لا توجد تعيينات</p>
            <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="profModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="?page=admin.save_professor">
        <div class="modal-content modal-dark">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="profModalTitle">أستاذ جديد</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="profId">
                <div class="mb-3"><label class="form-label">الاسم الكامل</label>
                    <input type="text" name="name" id="profName" class="form-control form-dark" required></div>
                <div class="mb-3"><label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" id="profEmail" class="form-control form-dark" required></div>
                <div class="mb-3"><label class="form-label">كلمة المرور <small class="text-muted">(اتركها فارغة للإبقاء عليها)</small></label>
                    <input type="password" name="password" id="profPass" class="form-control form-dark"></div>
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
function editProf(id, name, email) {
    document.getElementById('profId').value = id;
    document.getElementById('profName').value = name;
    document.getElementById('profEmail').value = email;
    document.getElementById('profPass').value = '';
    document.getElementById('profModalTitle').textContent = 'تعديل أستاذ';
    new bootstrap.Modal(document.getElementById('profModal')).show();
}
</script>
<?php include __DIR__ . '/../layout/footer.php'; ?>
