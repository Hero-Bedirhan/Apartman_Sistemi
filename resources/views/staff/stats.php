<?php
$pageTitle = 'Performans İstatistiklerim';
ob_start();
?>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h3 class="mb-0"><?= $stats['total_tickets'] ?? 0 ?></h3>
                <small>Toplam Atanan</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h3 class="mb-0"><?= $stats['closed_tickets'] ?? 0 ?></h3>
                <small>Kapattığım</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h3 class="mb-0"><?= number_format($stats['avg_resolution_hours'] ?? 0, 1) ?></h3>
                <small>Ort. Çözüm Süresi (Saat)</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h3 class="mb-0"><?= number_format($stats['avg_satisfaction'] ?? 0, 1) ?>/5</h3>
                <small>Memnuniyet Puanı</small>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-chart-line me-2"></i>Son 30 Günlük Performans
    </div>
    <div class="card-body">
        <canvas id="performanceChart" height="300"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dailyStats = <?= json_encode($dailyStats ?? []) ?>;
    
    if (dailyStats.length > 0) {
        new Chart(document.getElementById('performanceChart'), {
            type: 'bar',
            data: {
                labels: dailyStats.map(d => d.date),
                datasets: [{
                    label: 'Kapatılan Talep',
                    data: dailyStats.map(d => d.count),
                    backgroundColor: '#198754',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    }
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
