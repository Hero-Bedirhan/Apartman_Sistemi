<?php 
$pageTitle = 'Yönetici Paneli';
ob_start(); 
?>

<!-- İstatistik Kartları -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Toplam Talep</div>
                    <div class="stat-value"><?= number_format($stats['total'] ?? 0) ?></div>
                </div>
                <div class="stat-icon"><i class="fas fa-ticket-alt"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Yeni / Bekleyen</div>
                    <div class="stat-value"><?= number_format(($stats['new_count'] ?? 0) + ($stats['pending_count'] ?? 0)) ?></div>
                </div>
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card info">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">İşlemde</div>
                    <div class="stat-value"><?= number_format($stats['in_progress_count'] ?? 0) ?></div>
                </div>
                <div class="stat-icon"><i class="fas fa-spinner"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Çözüldü</div>
                    <div class="stat-value"><?= number_format($stats['resolved_count'] ?? 0) ?></div>
                </div>
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- İkinci Satır İstatistikler -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card danger">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Acil Talepler</div>
                    <div class="stat-value"><?= number_format($stats['urgent_count'] ?? 0) ?></div>
                </div>
                <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card info">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Ort. Çözüm Süresi</div>
                    <div class="stat-value"><?= number_format($stats['avg_resolution_hours'] ?? 0, 1) ?> <small>saat</small></div>
                </div>
                <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Memnuniyet</div>
                    <div class="stat-value"><?= number_format($stats['avg_satisfaction'] ?? 0, 1) ?> <small>/ 5</small></div>
                </div>
                <div class="stat-icon"><i class="fas fa-star"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Aktif Personel</div>
                    <div class="stat-value"><?= count($staffPerformance) ?></div>
                </div>
                <div class="stat-icon"><i class="fas fa-user-tie"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Günlük Talep Grafiği -->
    <div class="col-xl-8 col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-chart-area me-2"></i>Son 30 Günlük Talep Trendi</span>
            </div>
            <div class="card-body">
                <canvas id="dailyChart" height="100"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Kategori Dağılımı -->
    <div class="col-xl-4 col-lg-5">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-pie me-2"></i>Kategori Dağılımı
            </div>
            <div class="card-body">
                <canvas id="categoryChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Blok Isı Haritası -->
    <div class="col-xl-4 col-lg-5">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-fire me-2"></i>Blok Talep Dağılımı (Isı Haritası)
            </div>
            <div class="card-body">
                <div class="row">
                    <?php 
                    $maxTickets = !empty($blockHeatmap) ? max(array_column($blockHeatmap, 'ticket_count')) : 1;
                    $maxTickets = $maxTickets ?: 1;
                    foreach ($blockHeatmap as $block): 
                        $ratio = ($block['ticket_count'] ?? 0) / $maxTickets;
                        if ($ratio > 0.75) $heatClass = 'heat-critical';
                        elseif ($ratio > 0.5) $heatClass = 'heat-high';
                        elseif ($ratio > 0.25) $heatClass = 'heat-medium';
                        else $heatClass = 'heat-low';
                    ?>
                    <div class="col-6 mb-2">
                        <div class="heatmap-cell <?= $heatClass ?>">
                            <strong><?= htmlspecialchars($block['block_name'] ?? '') ?></strong>
                            <span><?= $block['ticket_count'] ?? 0 ?> talep</span>
                            <small><?= $block['open_count'] ?? 0 ?> açık</small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Personel Performansı -->
    <div class="col-xl-4 col-lg-7">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-users me-2"></i>Personel Performansı
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Personel</th>
                                <th class="text-center">Çözülen</th>
                                <th class="text-center">Ort. Süre</th>
                                <th class="text-center">Puan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($staffPerformance as $perf): ?>
                            <tr>
                                <td><?= htmlspecialchars($perf['user']->full_name ?? '') ?></td>
                                <td class="text-center"><?= $perf['stats']['closed_tickets'] ?? 0 ?></td>
                                <td class="text-center"><?= number_format($perf['stats']['avg_resolution_hours'] ?? 0, 1) ?>s</td>
                                <td class="text-center">
                                    <?php if (isset($perf['stats']['avg_satisfaction']) && $perf['stats']['avg_satisfaction']): ?>
                                    <span class="text-warning"><i class="fas fa-star"></i></span>
                                    <?= number_format($perf['stats']['avg_satisfaction'], 1) ?>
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
    
    <!-- Acil Talepler -->
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <i class="fas fa-exclamation-circle me-2"></i>Acil Talepler
            </div>
            <div class="card-body p-0">
                <?php if (empty($urgentTickets)): ?>
                <div class="p-3 text-center text-muted">
                    <i class="fas fa-check-circle fa-2x mb-2"></i><br>
                    Acil talep bulunmuyor
                </div>
                <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($urgentTickets as $ticket): ?>
                    <a href="/admin/tickets/<?= $ticket['id'] ?? '' ?>" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between">
                            <strong><?= htmlspecialchars($ticket['title'] ?? '') ?></strong>
                            <small class="text-danger"><?= $ticket['ticket_number'] ?? '' ?></small>
                        </div>
                        <small class="text-muted">
                            <?= htmlspecialchars($ticket['block_name'] ?? '') ?> - <?= htmlspecialchars($ticket['user_name'] ?? '') ?>
                        </small>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Son Talepler -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-list me-2"></i>Son Talepler</span>
                <a href="/admin/tickets" class="btn btn-sm btn-primary">Tümünü Gör</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Talep No</th>
                                <th>Başlık</th>
                                <th>Kategori</th>
                                <th>Konum</th>
                                <th>Öncelik</th>
                                <th>Durum</th>
                                <th>Tarih</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentTickets as $ticket): ?>
                            <tr style="cursor: pointer" onclick="window.location='/admin/tickets/<?= $ticket['id'] ?? '' ?>'">
                                <td><code><?= $ticket['ticket_number'] ?? '' ?></code></td>
                                <td><?= htmlspecialchars(mb_substr($ticket['title'] ?? '', 0, 40)) ?><?= mb_strlen($ticket['title'] ?? '') > 40 ? '...' : '' ?></td>
                                <td>
                                    <span style="color: <?= $ticket['category_color'] ?? '#000' ?>">
                                        <i class="<?= $ticket['category_icon'] ?? 'fas fa-ticket-alt' ?> me-1"></i>
                                    </span>
                                    <?= htmlspecialchars($ticket['category_name'] ?? '') ?>
                                </td>
                                <td><?= htmlspecialchars(($ticket['block_name'] ?? '') . (isset($ticket['door_number']) && $ticket['door_number'] ? ' / ' . $ticket['door_number'] : '')) ?></td>
                                <td><span class="badge priority-<?= $ticket['priority'] ?? 'normal' ?>"><?= ucfirst($ticket['priority'] ?? 'normal') ?></span></td>
                                <td><span class="badge status-<?= $ticket['status'] ?? 'yeni' ?>"><?= ucfirst(str_replace('_', ' ', $ticket['status'] ?? 'yeni')) ?></span></td>
                                <td><?= isset($ticket['created_at']) ? date('d.m.Y H:i', strtotime($ticket['created_at'])) : '' ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();

// Scripts
ob_start();
?>
<script>
// Günlük Talep Grafiği
const dailyData = <?= json_encode($dailyStats) ?>;
new Chart(document.getElementById('dailyChart'), {
    type: 'line',
    data: {
        labels: dailyData.map(d => d.date),
        datasets: [{
            label: 'Toplam Talep',
            data: dailyData.map(d => d.total),
            borderColor: '#4e73df',
            backgroundColor: 'rgba(78, 115, 223, 0.1)',
            fill: true,
            tension: 0.3
        }, {
            label: 'Çözülen',
            data: dailyData.map(d => d.resolved),
            borderColor: '#1cc88a',
            backgroundColor: 'rgba(28, 200, 138, 0.1)',
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});

// Kategori Dağılımı
const categoryData = <?= json_encode($topCategories) ?>;
new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
        labels: categoryData.map(c => c.name),
        datasets: [{
            data: categoryData.map(c => c.ticket_count),
            backgroundColor: categoryData.map(c => c.color)
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});
</script>
<?php
$scripts = ob_get_clean();

require __DIR__ . '/../layouts/app.php';
?>
