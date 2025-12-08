<?php 
$pageTitle = 'Raporlar ve Analiz';
ob_start(); 
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-filter me-2"></i>Rapor Filtresi</span>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Başlangıç Tarihi</label>
                        <input type="date" class="form-control" name="start_date" value="<?= $filters['start_date'] ?? date('Y-m-01') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Bitiş Tarihi</label>
                        <input type="date" class="form-control" name="end_date" value="<?= $filters['end_date'] ?? date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Blok</label>
                        <select class="form-select" name="block_id">
                            <option value="">Tümü</option>
                            <?php foreach ($blocks ?? [] as $block): ?>
                            <option value="<?= $block->id ?>" <?= ($filters['block_id'] ?? '') == $block->id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($block->name ?? 'N/A') ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Kategori</label>
                        <select class="form-select" name="category_id">
                            <option value="">Tümü</option>
                            <?php foreach ($categories ?? [] as $cat): ?>
                            <option value="<?= $cat->id ?>" <?= ($filters['category_id'] ?? '') == $cat->id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat->category_name) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-1"></i>Filtrele
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Özet İstatistikler -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0"><?= $stats['total_tickets'] ?? 0 ?></h4>
                        <small>Toplam Talep</small>
                    </div>
                    <i class="fas fa-ticket-alt fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0"><?= $stats['resolved_tickets'] ?? 0 ?></h4>
                        <small>Çözülen</small>
                    </div>
                    <i class="fas fa-check-circle fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0"><?= number_format($stats['avg_resolution_hours'] ?? 0, 1) ?></h4>
                        <small>Ort. Çözüm Süresi (Saat)</small>
                    </div>
                    <i class="fas fa-clock fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0"><?= number_format($stats['avg_satisfaction'] ?? 0, 1) ?>/5</h4>
                        <small>Memnuniyet</small>
                    </div>
                    <i class="fas fa-star fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <!-- Kategori Dağılımı -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <i class="fas fa-chart-pie me-2"></i>Kategori Dağılımı
            </div>
            <div class="card-body">
                <canvas id="categoryChart" height="250"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Durum Dağılımı -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <i class="fas fa-chart-doughnut me-2"></i>Durum Dağılımı
            </div>
            <div class="card-body">
                <canvas id="statusChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <!-- Zaman İçinde Talepler -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-line me-2"></i>Günlük Talep Trendi
            </div>
            <div class="card-body">
                <canvas id="trendChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <!-- Blok Performansı -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <i class="fas fa-building me-2"></i>Blok Bazlı Analiz
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Blok</th>
                                <th>Talep</th>
                                <th>Açık</th>
                                <th>Çözüm Oranı</th>
                                <th>Ort. Süre</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($blockStats ?? [] as $block): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($block->block_name) ?></strong></td>
                                <td><?= $block->total_tickets ?></td>
                                <td>
                                    <?php if ($block->open_tickets > 0): ?>
                                    <span class="badge bg-warning"><?= $block->open_tickets ?></span>
                                    <?php else: ?>
                                    <span class="text-success">0</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    $rate = $block->total_tickets > 0 ? ($block->resolved_tickets / $block->total_tickets * 100) : 0;
                                    ?>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-success" style="width: <?= $rate ?>%">
                                            <?= number_format($rate, 0) ?>%
                                        </div>
                                    </div>
                                </td>
                                <td><?= number_format($block->avg_hours ?? 0, 1) ?>s</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Personel Performansı -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <i class="fas fa-users me-2"></i>Personel Performansı
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Personel</th>
                                <th>Atanan</th>
                                <th>Çözülen</th>
                                <th>Ort. Süre</th>
                                <th>Puan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($staffStats ?? [] as $staff): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($staff->full_name) ?></strong>
                                    <br><small class="text-muted"><?= htmlspecialchars($staff->email) ?></small>
                                </td>
                                <td><?= $staff->assigned_tickets ?></td>
                                <td>
                                    <?= $staff->resolved_tickets ?>
                                    <?php if ($staff->assigned_tickets > 0): ?>
                                    <small class="text-muted">(<?= number_format($staff->resolved_tickets / $staff->assigned_tickets * 100, 0) ?>%)</small>
                                    <?php endif; ?>
                                </td>
                                <td><?= number_format($staff->avg_resolution_hours ?? 0, 1) ?>s</td>
                                <td>
                                    <?php if ($staff->avg_rating): ?>
                                    <span class="text-warning">
                                        <i class="fas fa-star"></i> <?= number_format($staff->avg_rating, 1) ?>
                                    </span>
                                    <?php else: ?>
                                    <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SLA Analizi -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-clock me-2"></i>SLA Performansı
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center border-end">
                        <h2 class="text-success mb-0"><?= $slaStats['within_sla'] ?? 0 ?></h2>
                        <p class="text-muted mb-0">SLA İçinde</p>
                        <small class="text-success">
                            <?php 
                            $slaTotal = ($slaStats['within_sla'] ?? 0) + ($slaStats['breached_sla'] ?? 0);
                            echo $slaTotal > 0 ? number_format(($slaStats['within_sla'] ?? 0) / $slaTotal * 100, 1) : 0;
                            ?>%
                        </small>
                    </div>
                    <div class="col-md-4 text-center border-end">
                        <h2 class="text-danger mb-0"><?= $slaStats['breached_sla'] ?? 0 ?></h2>
                        <p class="text-muted mb-0">SLA Aşımı</p>
                        <small class="text-danger">
                            <?= $slaTotal > 0 ? number_format(($slaStats['breached_sla'] ?? 0) / $slaTotal * 100, 1) : 0 ?>%
                        </small>
                    </div>
                    <div class="col-md-4 text-center">
                        <h2 class="text-warning mb-0"><?= $slaStats['at_risk'] ?? 0 ?></h2>
                        <p class="text-muted mb-0">Risk Altında</p>
                        <small class="text-muted">SLA'ya yaklaşan açık talepler</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Heatmap -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-fire me-2"></i>Talep Yoğunluğu Haritası (Saat/Gün)
            </div>
            <div class="card-body">
                <div id="heatmap" class="table-responsive">
                    <table class="table table-sm table-bordered text-center mb-0">
                        <thead>
                            <tr>
                                <th></th>
                                <?php for($h = 0; $h < 24; $h++): ?>
                                <th class="small"><?= str_pad($h, 2, '0', STR_PAD_LEFT) ?></th>
                                <?php endfor; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $days = ['Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi', 'Pazar'];
                            $heatmapData = $heatmapData ?? [];
                            $maxVal = max(array_map('max', $heatmapData) ?: [1]);
                            ?>
                            <?php foreach ($days as $dayIndex => $dayName): ?>
                            <tr>
                                <td class="fw-bold small"><?= $dayName ?></td>
                                <?php for($h = 0; $h < 24; $h++): ?>
                                <?php 
                                $val = $heatmapData[$dayIndex][$h] ?? 0;
                                $intensity = $maxVal > 0 ? ($val / $maxVal) : 0;
                                $bgColor = $intensity > 0 ? sprintf('rgba(220, 53, 69, %.2f)', $intensity) : 'transparent';
                                ?>
                                <td style="background-color: <?= $bgColor ?>; color: <?= $intensity > 0.5 ? 'white' : 'inherit' ?>" 
                                    title="<?= $dayName ?> <?= $h ?>:00 - <?= $val ?> talep">
                                    <?= $val ?: '' ?>
                                </td>
                                <?php endfor; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Export Buttons -->
<div class="row mt-4">
    <div class="col-12 text-end">
        <a href="/admin/reports/export?format=excel&<?= http_build_query($filters ?? []) ?>" class="btn btn-success">
            <i class="fas fa-file-excel me-1"></i>Excel İndir
        </a>
        <a href="/admin/reports/export?format=pdf&<?= http_build_query($filters ?? []) ?>" class="btn btn-danger">
            <i class="fas fa-file-pdf me-1"></i>PDF İndir
        </a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Kategori Chart
    const categoryData = <?= json_encode($categoryStats ?? []) ?>;
    if (categoryData.length > 0) {
        new Chart(document.getElementById('categoryChart'), {
            type: 'pie',
            data: {
                labels: categoryData.map(c => c.category_name),
                datasets: [{
                    data: categoryData.map(c => c.count),
                    backgroundColor: categoryData.map(c => c.color || '#6c757d')
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });
    }
    
    // Status Chart
    const statusData = <?= json_encode($statusStats ?? []) ?>;
    const statusColors = {
        'new': '#0d6efd',
        'assigned': '#6f42c1',
        'in_progress': '#fd7e14',
        'waiting': '#ffc107',
        'resolved': '#198754',
        'closed': '#6c757d'
    };
    const statusLabels = {
        'new': 'Yeni',
        'assigned': 'Atandı',
        'in_progress': 'İşlemde',
        'waiting': 'Bekliyor',
        'resolved': 'Çözüldü',
        'closed': 'Kapatıldı'
    };
    
    if (Object.keys(statusData).length > 0) {
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: Object.keys(statusData).map(s => statusLabels[s] || s),
                datasets: [{
                    data: Object.values(statusData),
                    backgroundColor: Object.keys(statusData).map(s => statusColors[s] || '#6c757d')
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });
    }
    
    // Trend Chart
    const trendData = <?= json_encode($trendData ?? []) ?>;
    if (trendData.length > 0) {
        new Chart(document.getElementById('trendChart'), {
            type: 'line',
            data: {
                labels: trendData.map(t => t.date),
                datasets: [{
                    label: 'Oluşturulan',
                    data: trendData.map(t => t.created),
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    fill: true
                }, {
                    label: 'Çözülen',
                    data: trendData.map(t => t.resolved),
                    borderColor: '#198754',
                    backgroundColor: 'rgba(25, 135, 84, 0.1)',
                    fill: true
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
});
</script>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
?>
