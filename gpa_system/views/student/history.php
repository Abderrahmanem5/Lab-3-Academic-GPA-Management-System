<?php
$pageTitle = 'السجل الكامل';
include __DIR__ . '/../layout/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0"><i class="bi bi-clock-history me-2"></i>السجل الكامل</h2>
        <p class="text-muted mb-0">جميع درجاتك ومعدلاتك عبر الفصول</p>
    </div>
    <a href="api/gpa.php?action=export" class="btn btn-outline-success">
        <i class="bi bi-download me-1"></i>تصدير CSV
    </a>
</div>

<div id="historyContent">
    <div class="text-center py-5">
        <div class="spinner-border text-accent" role="status"></div>
        <p class="text-muted mt-3">جاري تحميل البيانات...</p>
    </div>
</div>

<script>
$(function() {
    $.get('api/gpa.php', { action: 'history' }, function(semesters) {
        if (!semesters.length) {
            $('#historyContent').html('<div class="card-glass text-center py-5 text-muted">لا توجد بيانات مسجلة.</div>');
            return;
        }

        let html = '';
        const chartLabels = [];
        const chartData = [];

        semesters.forEach(function(sem) {
            if (sem.gpa !== null) {
                chartLabels.push(sem.label + ' ' + sem.academic_year);
                chartData.push(parseFloat(sem.gpa));
            }

            let gpaClass = 'danger', gpaLabel = 'راسب';
            if (sem.gpa >= 3.7) { gpaClass = 'success'; gpaLabel = 'امتياز'; }
            else if (sem.gpa >= 3.0) { gpaClass = 'info'; gpaLabel = 'جيد جداً'; }
            else if (sem.gpa >= 2.0) { gpaClass = 'warning'; gpaLabel = 'مقبول'; }

            let rows = '';
            sem.courses.forEach(function(c, i) {
                const g = c.grade;
                rows += `<tr>
                    <td>${i+1}</td>
                    <td>${c.name}</td>
                    <td>${c.credits}</td>
                    <td>${g !== null ? parseFloat(g).toFixed(1) : '<span class="text-muted">—</span>'}</td>
                    <td>${g !== null ? (g * c.credits).toFixed(1) : '—'}</td>
                </tr>`;
            });

            html += `
            <div class="card-glass mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-calendar3 me-2 text-accent"></i>
                        ${sem.label} — ${sem.academic_year}
                    </h5>
                    ${sem.gpa !== null ? `<span class="badge bg-${gpaClass} fs-6 px-3 py-2">
                        GPA: ${parseFloat(sem.gpa).toFixed(2)} — ${gpaLabel}
                    </span>` : '<span class="badge bg-secondary">لم يُحسب</span>'}
                </div>
                <div class="table-responsive">
                    <table class="table table-dark-custom mb-0">
                        <thead><tr><th>#</th><th>المقياس</th><th>الرصيد</th><th>الدرجة</th><th>النقاط</th></tr></thead>
                        <tbody>${rows}</tbody>
                    </table>
                </div>
            </div>`;
        });

        // Add chart
        if (chartLabels.length > 1) {
            html = `<div class="card-glass mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-graph-up me-2 text-accent"></i>تطور المعدل عبر الفصول</h5>
                <canvas id="gpaLineChart" height="80"></canvas>
            </div>` + html;
        }

        $('#historyContent').html(html);

        if (chartLabels.length > 1) {
            const ctx = document.getElementById('gpaLineChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartLabels,
                    datasets: [{
                        label: 'المعدل التراكمي',
                        data: chartData,
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99,102,241,.15)',
                        tension: .4, fill: true, pointRadius: 6,
                        pointBackgroundColor: '#6366f1', pointBorderColor: '#fff', pointBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { min: 0, max: 4, ticks: { color:'#94a3b8' }, grid: { color:'rgba(255,255,255,.05)' } },
                        x: { ticks: { color:'#94a3b8' }, grid: { display:false } }
                    },
                    plugins: { legend: { labels: { color:'#94a3b8' } } }
                }
            });
        }
    }, 'json');
});
</script>
<?php include __DIR__ . '/../layout/footer.php'; ?>
