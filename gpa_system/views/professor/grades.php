<?php
$pageTitle = 'إدخال الدرجات';
include __DIR__ . '/../layout/header.php';
?>
<div class="mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2"></i>إدخال الدرجات</h2>
    <p class="text-muted mb-0">اختر الفصل والمقياس لإدخال درجات الطلاب</p>
</div>

<div class="card-glass mb-4">
    <div class="row g-3">
        <div class="col-md-5">
            <label class="form-label fw-medium">الفصل الدراسي</label>
            <select id="semesterSelect" class="form-select form-dark">
                <option value="">-- اختر الفصل --</option>
                <?php foreach ($semesters as $s): ?>
                <option value="<?= $s['id'] ?>"><?= e($s['label']) ?> — <?= e($s['academic_year']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-5">
            <label class="form-label fw-medium">المقياس</label>
            <select id="courseSelect" class="form-select form-dark" disabled>
                <option value="">-- اختر المقياس --</option>
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button id="saveBtn" class="btn btn-success w-100" disabled>
                <i class="bi bi-save me-1"></i>حفظ
            </button>
        </div>
    </div>
</div>

<div id="feedback" class="mb-3"></div>

<div class="card-glass" id="gradeTableWrapper" style="display:none">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-table me-2 text-accent"></i>درجات الطلاب</h5>
        <span class="badge bg-secondary" id="studentCount"></span>
    </div>
    <div class="table-responsive">
        <table class="table table-dark-custom" id="gradeTable">
            <thead>
                <tr><th>#</th><th>اسم الطالب</th><th>المعرف</th><th>الدرجة</th></tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<script src="public/js/professor.js"></script>
<?php include __DIR__ . '/../layout/footer.php'; ?>
