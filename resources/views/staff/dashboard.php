<?php 
$pageTitle = 'Personel Paneli';
ob_start(); 
?>

<!-- İstatistik Kartları -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0"><?= $stats['assigned'] ?? 0 ?></h3>
                        <small>Atanan Talepler</small>
                    </div>
                    <i class="fas fa-tasks fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0"><?= $stats['in_progress'] ?? 0 ?></h3>
                        <small>İşlemdeki</small>
                    </div>
                    <i class="fas fa-spinner fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0"><?= $stats['resolved_today'] ?? 0 ?></h3>
                        <small>Bugün Çözülen</small>
                    </div>
                    <i class="fas fa-check-circle fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0"><?= $stats['urgent'] ?? 0 ?></h3>
                        <small>Acil Talepler</small>
                    </div>
                    <i class="fas fa-exclamation-circle fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Öncelikli Talepler -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-fire me-2"></i>Öncelikli Talepler</span>
                <a href="/staff/tickets" class="btn btn-sm btn-outline-primary">Tümünü Gör</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($priorityTickets)): ?>
                <div class="text-center py-4">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <p class="text-muted">Öncelikli talep yok!</p>
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Talep</th>
                                <th>Konum</th>
                                <th>Durum</th>
                                <th>Öncelik</th>
                                <th>SLA</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($priorityTickets as $ticket): ?>
                            <?php
                            $statusBadge = [
                                'new' => 'bg-primary',
                                'assigned' => 'bg-info',
                                'in_progress' => 'bg-warning',
                                'waiting' => 'bg-secondary',
                                'resolved' => 'bg-success',
                                'closed' => 'bg-dark'
                            ];
                            $priorityBadge = [
                                'low' => 'bg-secondary',
                                'medium' => 'bg-info',
                                'high' => 'bg-warning',
                                'urgent' => 'bg-danger'
                            ];
                            ?>
                            <tr>
                                <td>
                                    <a href="/staff/tickets/<?= $ticket->id ?>" class="text-decoration-none">
                                        <strong>#<?= $ticket->id ?></strong>
                                    </a>
                                    <br>
                                    <small class="text-muted"><?= htmlspecialchars(mb_substr($ticket->subject, 0, 40)) ?>...</small>
                                </td>
                                <td>
                                    <small><?= htmlspecialchars($ticket->block_name ?? '-') ?></small>
                                    <br>
                                    <small class="text-muted">Daire: <?= htmlspecialchars($ticket->apartment_number ?? '-') ?></small>
                                </td>
                                <td><span class="badge <?= $statusBadge[$ticket->status] ?? 'bg-secondary' ?>"><?= $ticket->status ?></span></td>
                                <td><span class="badge <?= $priorityBadge[$ticket->priority] ?? 'bg-secondary' ?>"><?= $ticket->priority ?></span></td>
                                <td>
                                    <?php if ($ticket->sla_remaining_hours !== null): ?>
                                        <?php if ($ticket->sla_remaining_hours < 0): ?>
                                        <span class="text-danger fw-bold">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            Aşıldı!
                                        </span>
                                        <?php elseif ($ticket->sla_remaining_hours < 4): ?>
                                        <span class="text-warning fw-bold"><?= number_format($ticket->sla_remaining_hours, 1) ?>s</span>
                                        <?php else: ?>
                                        <span class="text-success"><?= number_format($ticket->sla_remaining_hours, 1) ?>s</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                    <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="/staff/tickets/<?= $ticket->id ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Son Aktiviteler -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-history me-2"></i>Son Aktivitelerim
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentActivities)): ?>
                <div class="text-center py-4">
                    <i class="fas fa-clipboard fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Henüz aktivite yok</p>
                </div>
                <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($recentActivities as $activity): ?>
                    <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                            <div>
                                <i class="fas fa-<?= $activity->action_type == 'status_change' ? 'exchange-alt' : ($activity->action_type == 'comment' ? 'comment' : 'edit') ?> text-primary me-2"></i>
                                <strong>#<?= $activity->ticket_id ?></strong>
                                - <?= htmlspecialchars($activity->action_details ?? $activity->action_type) ?>
                            </div>
                            <small class="text-muted"><?= date('d.m H:i', strtotime($activity->created_at)) ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Sağ Panel -->
    <div class="col-lg-4">
        <!-- Performans -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-bar me-2"></i>Bu Ayki Performansım
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small>Çözülen Talepler</small>
                        <small><?= $performance['resolved'] ?? 0 ?> / <?= $performance['total'] ?? 0 ?></small>
                    </div>
                    <div class="progress">
                        <?php $resolveRate = ($performance['total'] ?? 0) > 0 ? (($performance['resolved'] ?? 0) / ($performance['total'] ?? 1) * 100) : 0; ?>
                        <div class="progress-bar bg-success" style="width: <?= $resolveRate ?>%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small>Ortalama Çözüm Süresi</small>
                        <small><?= number_format($performance['avg_hours'] ?? 0, 1) ?> saat</small>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small>Ortalama Puan</small>
                        <small class="text-warning">
                            <i class="fas fa-star"></i>
                            <?= number_format($performance['avg_rating'] ?? 0, 1) ?> / 5
                        </small>
                    </div>
                </div>
                <div>
                    <div class="d-flex justify-content-between mb-1">
                        <small>SLA Uyumu</small>
                        <small><?= number_format($performance['sla_compliance'] ?? 0, 1) ?>%</small>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: <?= $performance['sla_compliance'] ?? 0 ?>%"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Kategori Dağılımı -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-tags me-2"></i>Kategori Dağılımı
            </div>
            <div class="card-body">
                <?php if (!empty($categoryStats)): ?>
                <canvas id="categoryChart" height="200"></canvas>
                <?php else: ?>
                <p class="text-muted text-center">Veri yok</p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Duyurular -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-bullhorn me-2"></i>Son Duyurular
            </div>
            <div class="card-body p-0">
                <?php if (empty($announcements)): ?>
                <div class="text-center py-4">
                    <p class="text-muted mb-0">Duyuru yok</p>
                </div>
                <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($announcements as $ann): ?>
                    <div class="list-group-item">
                        <h6 class="mb-1">
                            <?php if ($ann->is_pinned): ?>
                            <i class="fas fa-thumbtack text-primary me-1"></i>
                            <?php endif; ?>
                            <?= htmlspecialchars($ann->title) ?>
                        </h6>
                        <small class="text-muted"><?= date('d.m.Y', strtotime($ann->created_at)) ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($categoryStats)): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const categoryData = <?= json_encode($categoryStats) ?>;
    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: categoryData.map(c => c.category_name),
            datasets: [{
                data: categoryData.map(c => c.count),
                backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3545', '#6c757d', '#0dcaf0']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { boxWidth: 12 }
                }
            }
        }
    });
});
</script>
<?php endif; ?>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
?>
