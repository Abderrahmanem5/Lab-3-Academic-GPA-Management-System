<?php
$pageTitle = 'الفصل الحالي';
include __DIR__ . '/../layout/header.php';
?>
<div class="mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-house me-2"></i>الفصل الدراسي الحالي</h2>
    <p class="text-muted mb-0">درجاتك ومعدلك في الفصل النشط</p>
</div>

<div id="dashboardContent">
    <div class="text-center py-5">
        <div class="spinner-border text-accent" role="status"><span class="visually-hidden">تحميل...</span></div>
        <p class="text-muted mt-3">جاري تحميل البيانات...</p>
    </div>
</div>

<script>
$(function() {
    $.get('api/gpa.php', { action: 'current' }, function(data) {
        if (data.error) {
            $('#dashboardContent').html(`
                <div class="card-glass text-center py-5">
                    <i class="bi bi-exclamation-circle" style="font-size:3rem;color:var(--text-muted);opacity:.4"></i>
                    <p class="text-muted mt-3">${data.error}</p>
                </div>`);
            return;
        }

        let gpaClass = 'alert-danger', gpaLabel = 'راسب';
        if (data.gpa >= 3.7) { gpaClass = 'alert-success'; gpaLabel = 'امتياز'; }
        else if (data.gpa >= 3.0) { gpaClass = 'alert-info'; gpaLabel = 'جيد جداً'; }
        else if (data.gpa >= 2.0) { gpaClass = 'alert-warning'; gpaLabel = 'مقبول'; }

        let rows = '';
        data.courses.forEach(function(c, i) {
            const g = c.grade !== null ? c.grade : null;
            const badge = g === null ? '<span class="badge bg-secondary">في الانتظار</span>'
                : `<span class="fw-bold grade-${g >= 3 ? 'a' : g >= 2 ? 'b' : g >= 1 ? 'c' : 'f'}">${g.toFixed(1)}</span>`;
            rows += `<tr>
                <td>${i+1}</td>
                <td class="fw-medium">${c.name}</td>
                <td><span class="badge bg-info text-dark">${c.credits}</span></td>
                <td>${badge}</td>
                <td>${c.grade !== null ? (c.grade * c.credits).toFixed(1) : '—'}</td>
            </tr>`;
        });

        $('#dashboardContent').html(`
            <div class="row g-4 mb-4">
                <div class="col-md-8">
                    <div class="card-glass">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-calendar3 me-2 text-accent"></i>
                            الفصل: ${data.semester.label} — ${data.semester.academic_year}
                        </h6>
                        <div class="table-responsive">
                            <table class="table table-dark-custom mb-0">
                                <thead><tr><th>#</th><th>المقياس</th><th>الرصيد</th><th>الدرجة</th><th>نقاط</th></tr></thead>
                                <tbody>${rows}</tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-glass text-center gpa-card">
                        <div class="gpa-label">المعدل التراكمي</div>
                        <div class="gpa-value ${gpaClass.replace('alert-','')}">
                            ${data.gpa !== null ? parseFloat(data.gpa).toFixed(2) : 'N/A'}
                        </div>
                        <div class="alert ${gpaClass} py-2 px-3 mt-2 mb-0 fw-bold">${gpaLabel}</div>
                        <div class="text-muted small mt-3">من 4.00</div>
                    </div>
                </div>
            </div>`);
    }, 'json').fail(function() {
        $('#dashboardContent').html('<div class="alert alert-danger">حدث خطأ أثناء التحميل.</div>');
    });
});
</script>
<?php include __DIR__ . '/../layout/footer.php'; ?>
