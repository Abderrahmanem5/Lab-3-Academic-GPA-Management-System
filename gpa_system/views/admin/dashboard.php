<?php
$pageTitle = 'لوحة التحكم';
include __DIR__ . '/../layout/header.php';
$chartLabels = array_map(fn($r) => $r['label'].' '.$r['academic_year'], $data['chartData']);
$chartValues = array_column($data['chartData'], 'avg_gpa');
?>
<div class="page-header mb-4">
    <h2 class="fw-bold"><i class="bi bi-speedometer2 me-2"></i>لوحة التحكم</h2>
    <p class="text-muted mb-0">نظرة عامة على الإحصائيات الأكاديمية</p>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card stat-blue">
            <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            <div class="stat-value"><?= $data['students'] ?></div>
            <div class="stat-label">طالب مسجل</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-purple">
            <div class="stat-icon"><i class="bi bi-person-workspace"></i></div>
            <div class="stat-value"><?= $data['professors'] ?></div>
            <div class="stat-label">أستاذ</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-orange">
            <div class="stat-icon"><i class="bi bi-calendar3"></i></div>
            <div class="stat-value"><?= $data['semesters'] ?></div>
            <div class="stat-label">فصل دراسي</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-green">
            <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
            <div class="stat-value"><?= $data['active'] ? e($data['active']['label']) : 'لا يوجد' ?></div>
            <div class="stat-label">الفصل النشط</div>
        </div>
    </div>
</div>

<!-- Chart -->
<div class="card-glass p-4">
    <h5 class="fw-bold mb-3"><i class="bi bi-bar-chart-fill me-2 text-accent"></i>متوسط المعدل التراكمي لكل فصل</h5>
    <?php if (!empty($data['chartData'])): ?>
    <canvas id="gpaChart" height="100"></canvas>
    <?php else: ?>
    <div class="text-center py-5 text-muted">
        <i class="bi bi-bar-chart" style="font-size:3rem;opacity:.3"></i>
        <p class="mt-2">لا توجد بيانات كافية لعرض الرسم البياني</p>
    </div>
    <?php endif; ?>
</div>

<script>
<?php if (!empty($data['chartData'])): ?>
const ctx = document.getElementById('gpaChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($chartLabels, JSON_UNESCAPED_UNICODE) ?>,
        datasets: [{
            label: 'متوسط المعدل',
            data: <?= json_encode($chartValues) ?>,
            backgroundColor: 'rgba(99,102,241,.7)',
            borderColor: 'rgba(99,102,241,1)',
            borderWidth: 2,
            borderRadius: 8,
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
<?php endif; ?>
</script>
<?php include __DIR__ . '/../layout/footer.php'; ?>
